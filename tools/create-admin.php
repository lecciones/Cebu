<?php
/**
 * Run only from a terminal: php tools/create-admin.php
 * Creates the first administrator interactively; no public default password exists.
 */
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/includes/db.php';
echo "Create Smart Tourist Navigator administrator\nUsername: ";$username=trim(fgets(STDIN));
echo "Email: ";$email=trim(fgets(STDIN));
echo "Full name: ";$name=trim(fgets(STDIN));
echo "Password (minimum 12 characters): ";$password=trim(fgets(STDIN));
if(!preg_match('/^[A-Za-z0-9_.-]{3,40}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)||$name===''||strlen($password)<12){fwrite(STDERR,"Invalid details. Password must be at least 12 characters.\n");exit(1);}
$q=$pdo->prepare('SELECT user_id FROM users WHERE username=? OR email=?');$q->execute([$username,$email]);if($q->fetch()){fwrite(STDERR,"Username or email already exists.\n");exit(1);}
$pdo->beginTransaction();try{$q=$pdo->prepare("INSERT INTO users(username,email,password_hash,full_name,role) VALUES(?,?,?,?, 'admin')");$q->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$name]);$id=$pdo->lastInsertId();$q=$pdo->prepare('INSERT INTO admin(user_id) VALUES(?)');$q->execute([$id]);$pdo->commit();echo "Administrator created successfully.\n";}catch(Throwable $e){$pdo->rollBack();fwrite(STDERR,"Could not create administrator.\n");exit(1);}
