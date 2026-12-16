<?php
require_once __DIR__.'/includes/bootstrap.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8){$error='Enter a name, valid email and password (at least 8 characters).';}
 else{
  try{$q=db()->prepare('INSERT INTO users(name,email,password_hash,trial_started_at) VALUES(?,?,?,NOW())');$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);$id=(int)db()->lastInsertId();$token=bin2hex(random_bytes(32));db()->prepare('UPDATE users SET session_token=? WHERE id=?')->execute([$token,$id]);$_SESSION['login_token']=$token;$s=db()->prepare('SELECT id,name,email,role,trial_started_at,premium_until FROM users WHERE id=?');$s->execute([$id]);$_SESSION['user']=$s->fetch();header('Location: '.BASE_URL.'/index.php');exit;}
  catch(PDOException $e){$error='That email may already be registered.';}
 }
}
$pageTitle='Create account';require __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow">JOIN THE SOUND</span><h1>Create your account</h1><p>Get 7 days of free online listening.</p><?php if($error):?><div class="error"><?=e($error)?></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Your name<input name="name" required maxlength="100"></label><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn btn-primary full">Create account</button><p class="muted">Already registered? <a href="<?=BASE_URL?>/login.php">Log in</a></p></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
