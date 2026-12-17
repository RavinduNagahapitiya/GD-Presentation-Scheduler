<?php
require_once __DIR__.'/config.php';
$pdo=db();
$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message='';
if($count>0){$message='An administrator account already exists. For security, setup is disabled. Delete setup.php from your server.';}
elseif($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<10){$message='Enter a name, valid email and password with at least 10 characters.';}
 else{$st=$pdo->prepare('INSERT INTO admins (name,email,password_hash,created_at) VALUES (?,?,?,NOW())');$st->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);$message='Administrator created. Delete setup.php now, then sign in.';}
}
$pageTitle='Initial administrator setup';require __DIR__.'/includes/header.php';
?>
<div class="login-wrap"><div class="login-card"><img src="<?= e(url('assets/images/university-logo.png')) ?>" alt=""><h1>Initial admin setup</h1><p class="hint">Create the first administrator account. This page disables itself once an admin exists.</p><?php if($message):?><div class="flash success"><?= e($message) ?></div><?php endif;?><?php if($count===0):?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Administrator name</label><input name="name" required></div><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Password (minimum 10 characters)</label><input type="password" name="password" minlength="10" required></div><button class="submit">Create administrator</button></form><?php endif;?></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
