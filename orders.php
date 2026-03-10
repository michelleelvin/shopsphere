<?php
$pageTitle='My Orders';
require_once 'php/header.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$db=getDB(); $uid=getCurrentUserId();
if(isset($_GET['success'])) echo '<div style="background:rgba(34,197,94,.1);border:1px solid var(--success);border-radius:12px;padding:1.2rem 1.5rem;max-width:700px;margin:1.5rem auto;color:var(--success)"><strong>Order #'.(int)$_GET['success'].' placed successfully! Thank you!</strong></div>';
if(isset($_POST['cancel_order'])) $db->prepare("UPDATE orders SET status=\'cancelled\' WHERE id=? AND user_id=?")->execute([$_POST['oid'],$uid]);
$ords=$db->prepare("SELECT o.*,a.city,a.state FROM orders o LEFT JOIN addresses a ON o.address_id=a.id WHERE o.user_id=? ORDER BY o.created_at DESC");
$ords->execute([$uid]); $ords=$ords->fetchAll();
?>
<div class="profile-layout">
  <nav class="profile-nav">
    <a href="profile.php">My Profile</a>
    <a href="orders.php" class="active">My Orders</a>
    <a href="wishlist.php">Wishlist</a>
    <a href="php/logout.php" style="color:var(--danger)">Logout</a>
  </nav>
  <div>
    <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">My Orders</h1>
    <?php if(empty($ords)):?>
    <div class="empty-state"><div class="icon">&#128230;</div><h3>No orders yet</h3><a href="products.php" class="btn btn-primary" style="margin-top:1rem">Start Shopping</a></div>
    <?php else:?>
    <?php $sc=['pending'=>'status-pending','confirmed'=>'status-confirmed','shipped'=>'status-shipped','delivered'=>'status-delivered','cancelled'=>'status-cancelled'];
    foreach($ords as $ord):
      $oi=$db->prepare("SELECT oi.*,p.name,p.category_id as cat_id FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
      $oi->execute([$ord['id']]); $oi=$oi->fetchAll();
    ?>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:1.5rem;overflow:hidden">
      <div class="order-row" style="background:var(--card2)">
        <div><strong>#<?=$ord['id']?></strong></div>
        <div style="font-size:.85rem;color:var(--muted)"><?=date('d M Y',strtotime($ord['created_at']))?></div>
        <span class="order-status <?=$sc[$ord['status']]??''?>"><?=ucfirst($ord['status'])?></span>
        <div style="font-weight:700;color:var(--primary)"><?=formatPrice($ord['total'])?></div>
        <?php if($ord['status']==='pending'):?>
        <form method="POST"><input type="hidden" name="oid" value="<?=$ord['id']?>">
        <button type="submit" name="cancel_order" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Cancel?')">Cancel</button></form>
        <?php endif;?>
        <a href="php/invoice.php?id=<?=$ord['id']?>" class="btn btn-outline btn-sm" target="_blank">Invoice</a>
      </div>
      <div style="padding:1rem 1.5rem">
        <?php foreach($oi as $item):?>
        <div style="display:flex;align-items:center;gap:1rem;padding:.5rem 0;border-bottom:1px solid var(--border)">
          <span style="font-size:1.5rem"><?=productEmoji($item['cat_id'])?></span>
          <div style="flex:1"><div style="font-weight:500"><?=htmlspecialchars($item['name'])?></div>
          <div style="color:var(--muted);font-size:.85rem">Qty: <?=$item['quantity']?> x <?=formatPrice($item['price'])?></div></div>
          <div style="font-weight:600"><?=formatPrice($item['price']*$item['quantity'])?></div>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php endforeach;?>
    <?php endif;?>
  </div>
</div>
<?php require_once 'php/footer.php';?>
