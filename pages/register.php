<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';
if (current_user()) redirect_to('/Cebu/pages/profile.php');
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['full_name']??''); $username=trim($_POST['username']??'');
 $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
 if ($name==='' || mb_strlen($name)>120) $errors[]='Enter your name (up to 120 characters).';
 if (!preg_match('/^[A-Za-z0-9_.-]{3,40}$/',$username)) $errors[]='Username must be 3–40 characters and use letters, numbers, dots, dashes, or underscores.';
 if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) $errors[]='Enter a valid email address.';
 if (strlen($password)<8) $errors[]='Password must be at least 8 characters.';
 if (!$errors) {
  $q=$pdo->prepare('SELECT user_id FROM users WHERE email=? OR username=? LIMIT 1'); $q->execute([$email,$username]);
  if ($q->fetch()) $errors[]='That email or username is already registered.';
  else {
   $q=$pdo->prepare("INSERT INTO users(username,email,password_hash,full_name) VALUES(?,?,?,?)");
   $q->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$name]);
   login_user(['user_id'=>$pdo->lastInsertId(),'username'=>$username,'full_name'=>$name,'email'=>$email,'role'=>'tourist']);
   flash('success','Your tourist account has been created. Welcome!');
   redirect_to('/Cebu/pages/profile.php');
  }
 }
}
$pageTitle='Create Tourist Account'; require dirname(__DIR__).'/includes/page-shell.php';
?>
<section class="stn-panel stn-narrow"><h1>Create your account</h1><p class="stn-muted">Save trip plans, submit destination reviews, and manage transportation requests.</p>
<?php foreach($errors as $err): ?><div class="stn-alert stn-alert-error"><?= e($err) ?></div><?php endforeach; ?>
<form class="stn-form" method="post"><?= csrf_field() ?>
<label>Full name<input name="full_name" maxlength="120" required value="<?= e($_POST['full_name']??'') ?>"></label>
<label>Username<input name="username" minlength="3" maxlength="40" required value="<?= e($_POST['username']??'') ?>"></label>
<label>Email<input type="email" name="email" maxlength="190" required value="<?= e($_POST['email']??'') ?>"></label>
<label>Password<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
<button class="stn-btn">Register</button></form><p>Already registered? <a href="/Cebu/pages/login.php">Log in</a>.</p></section>
<?php require dirname(__DIR__).'/includes/page-end.php'; ?>
