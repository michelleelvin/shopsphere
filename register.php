<?php
$pageTitle='Register';
require_once 'php/header.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $db=getDB();
    $name=trim($_POST['name']); $email=trim($_POST['email']);
    $pass=$_POST['password']; $confirm=$_POST['confirm'];
    if(strlen($pass)<6){ $error='Password must be 6+ characters.'; }
    elseif($pass!==$confirm){ $error='Passwords do not match.'; }
    else {
        $c=$db->prepare("SELECT id FROM users WHERE email=?"); $c->execute([$email]);
        if($c->fetch()){ $error='Email already registered.'; }
        else {
            $db->prepare("INSERT INTO users (name,email,password,phone) VALUES (?,?,?,?)")
               ->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$_POST['phone']??'']);
            $id=$db->lastInsertId();
            $_SESSION['user_id']=$id; $_SESSION['user_name']=$name; $_SESSION['role']='user';
            redirect(SITE_URL.'/index.php');
        }
    }
}
?>
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem">
<div style="width:100%;max-width:460px">
  <div style="text-align:center;margin-bottom:2rem">
    <div style="font-size:3rem">&#10024;</div>
    <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:2rem">Create Account</h1>
  </div>
  <div class="checkout-form">
    <?php if($error):?><div style="background:rgba(239,68,68,.1);border:1px solid #ef4444;border-radius:10px;padding:.75rem 1rem;color:#ef4444;margin-bottom:1.2rem">&#9888; <?=$error?></div><?php endif;?>
    <form method="POST">
      <div class="form-grid">
        <div class="form-group full"><label>Full Name</label><input type="text" name="name" required placeholder="Your name"></div>
        <div class="form-group full"><label>Email</label><input type="email" name="email" required placeholder="you@example.com"></div>
        <div class="form-group full"><label>Phone (optional)</label><input type="tel" name="phone" placeholder="+91 9876543210"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="Min 6 chars"></div>
        <div class="form-group"><label>Confirm Password</label><input type="password" name="confirm" required placeholder="Repeat"></div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:1.5rem">Create Account</button>
    </form>
    <p style="text-align:center;margin-top:1.5rem;color:var(--muted);font-size:.9rem">Have account? <a href="login.php" style="color:var(--primary);font-weight:600">Sign in</a></p>
  </div>
</div>
</div>
<?php require_once 'php/footer.php';?>
