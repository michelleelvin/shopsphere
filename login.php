<?php
$pageTitle='Login';
require_once 'php/header.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $db=getDB();
    $s=$db->prepare("SELECT * FROM users WHERE email=?");
    $s->execute([trim($_POST['email'])]);
    $u=$s->fetch();
    if($u && password_verify($_POST['password'],$u['password'])){
        $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['role']=$u['role'];
        redirect(SITE_URL.'/index.php');
    } else { $error='Invalid email or password.'; }
}
?>
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem">
<div style="width:100%;max-width:420px">
  <div style="text-align:center;margin-bottom:2rem">
    <div style="font-size:3rem">&#128272;</div>
    <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:2rem">Welcome Back</h1>
    <p style="color:var(--muted)">Sign in to your account</p>
  </div>
  <div class="checkout-form">
    <?php if($error):?><div style="background:rgba(239,68,68,.1);border:1px solid #ef4444;border-radius:10px;padding:.75rem 1rem;color:#ef4444;margin-bottom:1.2rem">&#9888; <?=$error?></div><?php endif;?>
    <form method="POST">
      <div class="form-group" style="margin-bottom:1rem"><label>Email</label><input type="email" name="email" required placeholder="you@example.com"></div>
      <div class="form-group" style="margin-bottom:1.5rem"><label>Password</label><input type="password" name="password" required placeholder="Password"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Sign In</button>
    </form>
    <p style="text-align:center;margin-top:1.5rem;color:var(--muted);font-size:.9rem">No account? <a href="register.php" style="color:var(--primary);font-weight:600">Register</a></p>
    <p style="text-align:center;margin-top:.5rem;font-size:.8rem;color:var(--muted)">Admin: admin@shopsphere.com / admin123</p>
  </div>
</div>
</div>
<?php require_once 'php/footer.php';?>
