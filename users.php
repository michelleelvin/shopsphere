<?php
require_once '../php/config.php';
if(!isAdmin()) redirect(SITE_URL.'/login.php');
$db=getDB();
$users=$db->query("SELECT u.*,(SELECT COUNT(*) FROM orders WHERE user_id=u.id) as oc FROM users u ORDER BY u.created_at DESC")->fetchAll();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Users-Admin</title><link rel="stylesheet" href="<?=SITE_URL?>/css/style.css"><link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"></head><body>
<div class="admin-layout">
<aside class="admin-sidebar"><div class="admin-brand">Admin Panel</div><nav class="admin-nav">
  <a href="index.php">Dashboard</a><a href="products.php">Products</a>
  <a href="orders.php">Orders</a><a href="users.php" class="active">Users</a><a href="coupons.php">Coupons</a>
  <hr style="border-color:var(--border);margin:.75rem 0"><a href="<?=SITE_URL?>/index.php">View Store</a>
  <a href="<?=SITE_URL?>/php/logout.php" style="color:var(--danger)">Logout</a>
</nav></aside>
<main class="admin-main">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">Users (<?=count($users)?>)</h1>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th></tr></thead>
    <tbody><?php foreach($users as $u):?><tr>
      <td><?=$u['id']?></td>
      <td><div style="display:flex;align-items:center;gap:.5rem"><div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.75rem"><?=strtoupper(substr($u['name'],0,1))?></div><?=htmlspecialchars($u['name'])?></div></td>
      <td style="font-size:.85rem"><?=htmlspecialchars($u['email'])?></td>
      <td><span class="tag" style="<?=$u['role']==='admin'?'background:rgba(108,61,232,.2);color:var(--primary)':''?>"><?=ucfirst($u['role'])?></span></td>
      <td><?=$u['oc']?></td>
      <td style="color:var(--muted);font-size:.85rem"><?=date('d M Y',strtotime($u['created_at']))?></td>
    </tr><?php endforeach;?></tbody>
  </table></div>
</main></div><script src="<?=SITE_URL?>/js/main.js"></script></body></html>
