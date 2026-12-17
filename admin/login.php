<?php
require_once __DIR__.'/../config.php';
if(admin_logged_in())redirect('admin/dashboard.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$email=trim($_POST['email']??'');$password=$_POST['password']??'';
 $stmt=db()->prepare('SELECT id,name,email,password_hash FROM admins WHERE email=? LIMIT 1');$stmt->execute([$email]);$admin=$stmt->fetch();
 if($admin&&password_verify($password,$admin['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_name']=$admin['name'];redirect('admin/dashboard.php');}
 flash('error','Invalid email address or password.');
}
$pageTitle='Admin login';require __DIR__.'/../includes/header.php';
?>
<div class="login-wrap"><div class="login-card"><img src="<?= e(url('assets/images/university-logo.png')) ?>" alt="University of Peradeniya"><h1>Administrator login</h1><p class="hint" style="text-align:center">Sign in to manage presentation schedules and group bookings.</p><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Email address</label><input type="email" name="email" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="submit">Sign in</button></form></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
