<?php
$pageTitle='My Profile';
require_once 'php/header.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$db=getDB(); $uid=getCurrentUserId();
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['save_profile'])){ $db->prepare("UPDATE users SET name=?,phone=? WHERE id=?")->execute([$_POST['name'],$_POST['phone'],$uid]); $_SESSION['user_name']=$_POST['name']; redirect(SITE_URL.'/profile.php?msg=saved'); }
    elseif(isset($_POST['add_addr'])){ $db->prepare("INSERT INTO addresses (user_id,label,full_name,phone,street,city,state,pincode) VALUES (?,?,?,?,?,?,?,?)")->execute([$uid,$_POST['label'],$_POST['fname'],$_POST['aphone'],$_POST['street'],$_POST['city'],$_POST['state'],$_POST['pincode']]); redirect(SITE_URL.'/profile.php?msg=addr'); }
    elseif(isset($_POST['del_addr'])){ $db->prepare("DELETE FROM addresses WHERE id=? AND user_id=?")->execute([$_POST['aid'],$uid]); redirect(SITE_URL.'/profile.php'); }
}
$user=$db->prepare("SELECT * FROM users WHERE id=?"); $user->execute([$uid]); $user=$user->fetch();
$addrs=$db->prepare("SELECT * FROM addresses WHERE user_id=?"); $addrs->execute([$uid]); $addrs=$addrs->fetchAll();
$msg=$_GET['msg']??'';
?>
<div class="profile-layout">
  <nav class="profile-nav">
    <a href="profile.php" class="active">My Profile</a>
    <a href="orders.php">My Orders</a>
    <a href="wishlist.php">Wishlist</a>
    <a href="php/logout.php" style="color:var(--danger)">Logout</a>
  </nav>
  <div>
    <?php if($msg):?><div style="background:rgba(34,197,94,.1);border:1px solid var(--success);border-radius:10px;padding:.75rem 1rem;color:var(--success);margin-bottom:1.5rem">Saved successfully!</div><?php endif;?>
    <div class="profile-card" style="margin-bottom:1.5rem">
      <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem">
        <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:#fff"><?=strtoupper(substr($user['name'],0,1))?></div>
        <div><div style="font-family:Syne,sans-serif;font-weight:800;font-size:1.5rem"><?=htmlspecialchars($user['name'])?></div>
        <div style="color:var(--muted)"><?=htmlspecialchars($user['email'])?></div></div>
      </div>
      <form method="POST"><div class="form-grid">
        <div class="form-group"><label>Full Name</label><input type="text" name="name" value="<?=htmlspecialchars($user['name'])?>" required></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?=htmlspecialchars($user['phone']??'')?>"></div>
        <div class="form-group full"><label>Email (cannot change)</label><input type="email" value="<?=htmlspecialchars($user['email'])?>" disabled style="opacity:.6"></div>
      </div><button type="submit" name="save_profile" value="1" class="btn btn-primary" style="margin-top:1rem">Save Changes</button></form>
    </div>
    <div class="profile-card">
      <h3 style="font-family:Syne,sans-serif;font-weight:700;margin-bottom:1.5rem">Saved Addresses</h3>
      <?php foreach($addrs as $addr):?>
      <div style="background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:1rem;margin-bottom:1rem;display:flex;justify-content:space-between;align-items:flex-start">
        <div><span style="background:var(--primary);color:#fff;font-size:.7rem;padding:2px 8px;border-radius:6px;font-weight:700"><?=htmlspecialchars($addr['label'])?></span>
        <div style="margin-top:.5rem;font-weight:600"><?=htmlspecialchars($addr['full_name']??'')?></div>
        <div style="color:var(--muted);font-size:.9rem"><?=htmlspecialchars(($addr['street']??'').', '.($addr['city']??'').', '.($addr['state']??''))?></div></div>
        <form method="POST"><input type="hidden" name="aid" value="<?=$addr['id']?>"><button type="submit" name="del_addr" value="1" style="background:none;color:var(--danger);border:1px solid var(--danger);border-radius:6px;padding:.3rem .6rem;cursor:pointer">Delete</button></form>
      </div>
      <?php endforeach;?>
      <h4 style="margin:1.5rem 0 1rem">Add New Address</h4>
      <form method="POST"><div class="form-grid">
        <div class="form-group"><label>Label</label><select name="label"><option>Home</option><option>Work</option><option>Other</option></select></div>
        <div class="form-group"><label>Full Name</label><input type="text" name="fname"></div>
        <div class="form-group"><label>Phone</label><input type="tel" name="aphone"></div>
        <div class="form-group full"><label>Street</label><input type="text" name="street"></div>
        <div class="form-group"><label>City</label><input type="text" name="city"></div>
        <div class="form-group"><label>State</label><input type="text" name="state"></div>
        <div class="form-group"><label>Pincode</label><input type="text" name="pincode" maxlength="6"></div>
      </div><button type="submit" name="add_addr" value="1" class="btn btn-outline" style="margin-top:1rem">Add Address</button></form>
    </div>
  </div>
</div>
<?php require_once 'php/footer.php';?>
