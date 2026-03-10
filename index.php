<?php
require_once '../php/config.php';
if(!isAdmin()) redirect(SITE_URL.'/login.php');
$db=getDB();
$s=['users'=>$db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),'products'=>$db->query("SELECT COUNT(*) FROM products")->fetchColumn(),'orders'=>$db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),'revenue'=>$db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status!='cancelled'")->fetchColumn()];
$recent=$db->query("SELECT o.*,u.name as un FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin</title><link rel="stylesheet" href="<?=SITE_URL?>/css/style.css"><link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"></head><body>
<div class="admin-layout">
<aside class="admin-sidebar"><div class="admin-brand">Admin Panel</div><nav class="admin-nav">
  <a href="index.php" class="active">Dashboard</a><a href="products.php">Products</a>
  <a href="orders.php">Orders</a><a href="users.php">Users</a><a href="coupons.php">Coupons</a>
  <hr style="border-color:var(--border);margin:.75rem 0">
  <a href="<?=SITE_URL?>/index.php">View Store</a>
  <a href="<?=SITE_URL?>/php/logout.php" style="color:var(--danger)">Logout</a>
</nav></aside>
<main class="admin-main">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">Dashboard</h1>
  <div class="stat-cards">
    <div class="stat-card"><div class="stat-val" style="color:var(--primary)"><?=$s['users']?></div><div class="stat-label">Total Users</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--accent)"><?=$s['products']?></div><div class="stat-label">Products</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--success)"><?=$s['orders']?></div><div class="stat-label">Orders</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--warning)">&#8377;<?=number_format($s['revenue'],0)?></div><div class="stat-label">Revenue</div></div>
  </div>
  <h2 style="font-family:Syne,sans-serif;font-weight:700;margin-bottom:1rem">Recent Orders</h2>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody><?php $sc=['pending'=>'status-pending','confirmed'=>'status-confirmed','shipped'=>'status-shipped','delivered'=>'status-delivered','cancelled'=>'status-cancelled'];
    foreach($recent as $o):?><tr>
      <td><strong>#<?=$o['id']?></strong></td><td><?=htmlspecialchars($o['un'])?></td>
      <td>&#8377;<?=number_format($o['total'],0)?></td>
      <td><span class="order-status <?=$sc[$o['status']]??''?>"><?=ucfirst($o['status'])?></span></td>
      <td style="font-size:.8rem;color:var(--muted)"><?=date('d M Y',strtotime($o['created_at']))?></td>
    </tr><?php endforeach;?></tbody>
  </table></div>
</main></div>
<script src="<?=SITE_URL?>/js/main.js"></script></body></html>
