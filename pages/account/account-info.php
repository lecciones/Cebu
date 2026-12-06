<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();
$u = current_user();
$errors=[];$success='';
$q=$pdo->prepare('SELECT username,email,full_name FROM users WHERE user_id=?');$q->execute([$u['user_id']]);$details=$q->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=strtolower(trim($_POST['email']??''));$name=trim($_POST['full_name']??'');
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
 if($name===''||mb_strlen($name)>120)$errors[]='Name is required and must be 120 characters or fewer.';
 if(!$errors){try{$q=$pdo->prepare('UPDATE users SET email=?,full_name=? WHERE user_id=?');$q->execute([$email,$name,$u['user_id']]);$_SESSION['user']['email']=$email;$_SESSION['user']['full_name']=$name;$details['email']=$email;$details['full_name']=$name;$success='Account details updated.';}catch(PDOException $e){$errors[]='That email address may already be in use.';}}
 if(!empty($_POST['new_password'])){if(strlen($_POST['new_password'])<8)$errors[]='New password must be at least 8 characters.';else{$q=$pdo->prepare('SELECT password_hash FROM users WHERE user_id=?');$q->execute([$u['user_id']]);$hash=$q->fetchColumn();if(!password_verify($_POST['current_password']??'',$hash))$errors[]='Current password is incorrect.';else{$q=$pdo->prepare('UPDATE users SET password_hash=? WHERE user_id=?');$q->execute([password_hash($_POST['new_password'],PASSWORD_DEFAULT),$u['user_id']]);$success='Account details and password updated.';}}}
}
$pageTitle='Account Info';require dirname(__DIR__,2).'/includes/page-shell.php';?>
<section class="stn-panel stn-narrow"><h1>Account info</h1><p class="stn-muted">Manage your email, display name and password.</p><?php foreach($errors as $err):?><div class="stn-alert stn-alert-error"><?=e($err)?></div><?php endforeach;?><?php if($success):?><div class="stn-alert stn-alert-success"><?=e($success)?></div><?php endif;?>
<form method="post" class="stn-form"><?=csrf_field()?><label>Full name<input name="full_name" required maxlength="120" value="<?=e($details['full_name'])?>"></label><label>Email address<input type="email" name="email" required value="<?=e($details['email'])?>"></label><hr><h2>Change password</h2><label>Current password<input type="password" name="current_password" autocomplete="current-password"></label><label>New password<input type="password" name="new_password" minlength="8" autocomplete="new-password"></label><button class="stn-btn">Save changes</button></form></section>
<?php require dirname(__DIR__,2).'/includes/page-end.php';?>
