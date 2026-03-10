<?php
require_once '../php/config.php';
if(!isAdmin()) redirect(SITE_URL.'/login.php');
$db=getDB(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['upd'])){ $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$_POST['status'],$_POST['oid']]); $msg='Updated!'; }
$f=$_GET['f']??'all';
$sql="SELECT o.*,u.name as un FROM orders o JOIN users u ON o.user_id=u.id".($f!=='all'?" WHERE o.status=".getDB()->quote($f):'')." ORDER BY o.created_at DESC";
$ords=$db->query($sql)->fetchAll();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Orders-Admin</title><link rel="stylesheet" href="<?=SITE_URL?>/css/style.css"><link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"></head><body>
<div class="admin-layout">
<aside class="admin-sidebar"><div class="admin-brand">Admin Panel</div><nav class="admin-nav">
  <a href="index.php">Dashboard</a><a href="products.php">Products</a>
  <a href="orders.php" class="active">Orders</a><a href="users.php">Users</a><a href="coupons.php">Coupons</a>
  <hr style="border-color:var(--border);margin:.75rem 0"><a href="<?=SITE_URL?>/index.php">View Store</a>
  <a href="<?=SITE_URL?>/php/logout.php" style="color:var(--danger)">Logout</a>
</nav></aside>
<main class="admin-main">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">Orders</h1>
  <?php if($msg):?><div style="background:rgba(34,197,94,.1);border:1px solid var(--success);border-radius:10px;padding:.75rem 1rem;color:var(--success);margin-bottom:1rem"><?=$msg?></div><?php endif;?>
  <div style="display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap">
    <?php foreach(['all','pending','confirmed','shipped','delivered','cancelled'] as $st):?>
    <a href="?f=<?=$st?>" class="btn <?=$f===$st?'btn-primary':'btn-outline'?> btn-sm"><?=ucfirst($st)?></a>
    <?php endforeach;?>
  </div>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Date</th><th>Status</th><th>Update</th></tr></thead>
    <tbody><?php $sc=['pending'=>'status-pending','confirmed'=>'status-confirmed','shipped'=>'status-shipped','delivered'=>'status-delivered','cancelled'=>'status-cancelled'];
    foreach($ords as $o):?><tr>
      <td><strong>#<?=$o['id']?></strong></td><td><?=htmlspecialchars($o['un'])?></td>
      <td>&#8377;<?=number_format($o['total'],0)?></td>
      <td style="font-size:.8rem;color:var(--muted)"><?=date('d M Y',strtotime($o['created_at']))?></td>
      <td><span class="order-status <?=$sc[$o['status']]??''?>"><?=ucfirst($o['status'])?></span></td>
      <td><form method="POST" style="display:flex;gap:.3rem">
        <input type="hidden" name="oid" value="<?=$o['id']?>">
        <select name="status" style="background:var(--bg);border:1px solid var(--border);border-radius:6px;padding:.3rem;color:var(--text);font-size:.8rem">
          <?php foreach(['pending','confirmed','shipped','delivered','cancelled'] as $st):?><option value="<?=$st?>" <?=$o['status']===$st?'selected':''?>><?=ucfirst($st)?></option><?php endforeach;?>
        </select>
        <button type="submit" name="upd" value="1" class="btn btn-primary btn-sm">OK</button>
      </form></td>
    </tr><?php endforeach;?></tbody>
  </table></div>
</main></div><script src="<?=SITE_URL?>/js/main.js"></script></body></html>
