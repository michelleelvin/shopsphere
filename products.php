<?php
require_once '../php/config.php';
if(!isAdmin()) redirect(SITE_URL.'/login.php');
$db=getDB(); $cats=$db->query("SELECT * FROM categories")->fetchAll(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['add'])){ $db->prepare("INSERT INTO products (name,description,price,original_price,category_id,brand,stock,featured) VALUES (?,?,?,?,?,?,?,?)")->execute([$_POST['name'],$_POST['desc'],$_POST['price'],$_POST['oprice'],$_POST['cat'],$_POST['brand'],$_POST['stock'],isset($_POST['feat'])?1:0]); $msg='Added!'; }
    elseif(isset($_POST['edit'])){ $db->prepare("UPDATE products SET name=?,description=?,price=?,original_price=?,category_id=?,brand=?,stock=?,featured=? WHERE id=?")->execute([$_POST['name'],$_POST['desc'],$_POST['price'],$_POST['oprice'],$_POST['cat'],$_POST['brand'],$_POST['stock'],isset($_POST['feat'])?1:0,$_POST['pid']]); $msg='Updated!'; }
    elseif(isset($_POST['del'])){ $db->prepare("DELETE FROM products WHERE id=?")->execute([$_POST['pid']]); $msg='Deleted.'; }
}
$ep=null; if(isset($_GET['edit'])){ $q=$db->prepare("SELECT * FROM products WHERE id=?"); $q->execute([$_GET['edit']]); $ep=$q->fetch(); }
$prods=$db->query("SELECT p.*,c.name as cn FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC")->fetchAll();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Products-Admin</title><link rel="stylesheet" href="<?=SITE_URL?>/css/style.css"><link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet"></head><body>
<div class="admin-layout">
<aside class="admin-sidebar"><div class="admin-brand">Admin Panel</div><nav class="admin-nav">
  <a href="index.php">Dashboard</a><a href="products.php" class="active">Products</a>
  <a href="orders.php">Orders</a><a href="users.php">Users</a><a href="coupons.php">Coupons</a>
  <hr style="border-color:var(--border);margin:.75rem 0"><a href="<?=SITE_URL?>/index.php">View Store</a>
  <a href="<?=SITE_URL?>/php/logout.php" style="color:var(--danger)">Logout</a>
</nav></aside>
<main class="admin-main">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">Products</h1>
  <?php if($msg):?><div style="background:rgba(34,197,94,.1);border:1px solid var(--success);border-radius:10px;padding:.75rem 1rem;color:var(--success);margin-bottom:1rem"><?=$msg?></div><?php endif;?>
  <div class="profile-card" style="margin-bottom:2rem">
    <h3 style="font-family:Syne,sans-serif;margin-bottom:1rem"><?=$ep?'Edit':'Add'?> Product</h3>
    <form method="POST"><div class="form-grid">
      <?php if($ep):?><input type="hidden" name="pid" value="<?=$ep['id']?>"><?php endif;?>
      <div class="form-group full"><label>Name</label><input type="text" name="name" required value="<?=htmlspecialchars($ep['name']??'')?>"></div>
      <div class="form-group full"><label>Description</label><textarea name="desc" rows="2"><?=htmlspecialchars($ep['description']??'')?></textarea></div>
      <div class="form-group"><label>Price</label><input type="number" name="price" step="0.01" required value="<?=$ep['price']??''?>"></div>
      <div class="form-group"><label>Original Price</label><input type="number" name="oprice" step="0.01" value="<?=$ep['original_price']??''?>"></div>
      <div class="form-group"><label>Category</label><select name="cat" required><?php foreach($cats as $c):?><option value="<?=$c['id']?>" <?=($ep['category_id']??0)==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select></div>
      <div class="form-group"><label>Brand</label><input type="text" name="brand" required value="<?=htmlspecialchars($ep['brand']??'')?>"></div>
      <div class="form-group"><label>Stock</label><input type="number" name="stock" required value="<?=$ep['stock']??0?>"></div>
      <div class="form-group" style="padding-top:1.5rem"><label style="display:flex;align-items:center;gap:.5rem;cursor:pointer"><input type="checkbox" name="feat" <?=($ep['featured']??0)?'checked':''?>> Featured</label></div>
    </div>
    <?php if($ep):?><button type="submit" name="edit" value="1" class="btn btn-primary" style="margin-top:1rem">Update</button> <a href="products.php" class="btn btn-outline" style="margin-top:1rem">Cancel</a>
    <?php else:?><button type="submit" name="add" value="1" class="btn btn-primary" style="margin-top:1rem">Add Product</button><?php endif;?>
    </form>
  </div>
  <div class="table-wrap"><table class="admin-table">
    <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody><?php foreach($prods as $p):?><tr>
      <td>#<?=$p['id']?></td><td><?=htmlspecialchars(mb_substr($p['name'],0,28))?></td>
      <td><?=htmlspecialchars($p['cn'])?></td><td>&#8377;<?=number_format($p['price'],0)?></td>
      <td style="color:<?=$p['stock']>5?'var(--success)':'var(--danger)'"><?=$p['stock']?></td>
      <td style="display:flex;gap:.3rem">
        <a href="?edit=<?=$p['id']?>" class="btn btn-outline btn-sm">Edit</a>
        <form method="POST" style="display:inline"><input type="hidden" name="pid" value="<?=$p['id']?>"><button type="submit" name="del" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Del</button></form>
      </td>
    </tr><?php endforeach;?></tbody>
  </table></div>
</main></div><script src="<?=SITE_URL?>/js/main.js"></script></body></html>
