<?php
require_once '../php/config.php';
if(!isAdmin()) redirect(SITE_URL.'/login.php');
$db=getDB(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['add'])){ $db->prepare("INSERT INTO coupons (code,discount_pct,max_uses,expiry,active) VALUES (?,?,?,?,1)")->execute([strtoupper($_POST['code']),$_POST['pct'],$_POST['max'],$_POST['expiry']]); $msg='Added!'; }
    elseif(isset($_POST['tog'])){ $db->prepare("UPDATE coupons SET active=1-active WHERE id=?")->execute([$_POST['cid']]); }
    elseif(isset($_POST['del'])){ $db->prepare("DELETE FROM coupons WHERE id=?")->execute([$_POST['cid']]); $msg='Deleted.'; }
}
$coups=$db->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Coupons-Admin</title><link rel="stylesheet" href="<?=SITE_URL?>/css/style.css"><link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"></head><body>
<div class="admin-layout">
<aside class="admin-sidebar"><div class="admin-brand">Admin Panel</div><nav class="admin-nav">
  <a href="index.php">Dashboard</a><a href="products.php">Products</a>
  <a href="orders.php">Orders</a><a href="users.php">Users</a><a href="coupons.php" class="active">Coupons</a>
  <hr style="border-color:var(--border);margin:.75rem 0"><a href="<?=SITE_URL?>/index.php">View Store</a>
  <a href="<?=SITE_URL?>/php/logout.php" style="color:var(--danger)">Logout</a>
</nav></aside>
<main class="admin-main">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">Coupons</h1>
  <?php if($msg):?><div style="background:rgba(34,197,94,.1);border:1px solid var(--success);border-radius:10px;padding:.75rem 1rem;color:var(--success);margin-bottom:1rem"><?=$msg?></div><?php endif;?>
  <div class="profile-card" style="margin-bottom:2rem"><h3 style="font-family:Syne,sans-serif;margin-bottom:1rem">Add Coupon</h3>
  <form method="POST"><div class="form-grid">
    <div class="form-group"><label>Code</label><input type="text" name="code" required placeholder="SUMMER25" style="text-transform:uppercase"></div>
    <div class="form-group"><label>Discount %</label><input type="number" name="pct" min="1" max="100" required value="10"></div>
    <div class="form-group"><label>Max Uses</label><input type="number" name="max" value="100"></div>
    <div class="form-group"><label>Expiry</label><input type="date" name="expiry" required></div>
  </div><button type="submit" name="add" value="1" class="btn btn-primary" style="margin-top:1rem">Add Coupon</button></form></div>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>Code</th><th>Discount</th><th>Used/Max</th><th>Expiry</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody><?php foreach($coups as $c):?><tr>
      <td><strong style="color:var(--primary)"><?=htmlspecialchars($c['code'])?></strong></td>
      <td><?=$c['discount_pct']?>% off</td><td><?=$c['used_count']?>/<?=$c['max_uses']?></td><td><?=$c['expiry']?></td>
      <td><span class="order-status <?=$c['active']?'status-delivered':'status-cancelled'?>"><?=$c['active']?'Active':'Off'?></span></td>
      <td style="display:flex;gap:.3rem">
        <form method="POST" style="display:inline"><input type="hidden" name="cid" value="<?=$c['id']?>"><button type="submit" name="tog" value="1" class="btn btn-outline btn-sm"><?=$c['active']?'Disable':'Enable'?></button></form>
        <form method="POST" style="display:inline"><input type="hidden" name="cid" value="<?=$c['id']?>"><button type="submit" name="del" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Del</button></form>
      </td>
    </tr><?php endforeach;?></tbody>
  </table></div>
</main></div><script src="<?=SITE_URL?>/js/main.js"></script></body></html>
