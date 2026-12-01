<?php
require_once dirname(__DIR__).'/includes/auth.php'; require_once dirname(__DIR__).'/includes/db.php'; require_login(); verify_csrf();
if ($_SERVER['REQUEST_METHOD']!=='POST') redirect_to('/Cebu/index.php');
$destinationId=(int)($_POST['destination_id']??0);$rating=(int)($_POST['rating']??0);$comment=trim($_POST['comment']??'');
if($destinationId<1 || $rating<1 || $rating>5 || mb_strlen($comment)<5 || mb_strlen($comment)>2000){flash('error','Please provide a destination, a 1–5 star rating, and a review between 5 and 2,000 characters.');redirect_to($_SERVER['HTTP_REFERER']??'/Cebu/pages/destination.php');}
$q=$pdo->prepare('SELECT destination_id FROM destinations WHERE destination_id=?');$q->execute([$destinationId]);if(!$q->fetch()){http_response_code(404);exit('Destination not found.');}
$photoPath=null;
if(isset($_FILES['visit_photo']) && $_FILES['visit_photo']['error']!==UPLOAD_ERR_NO_FILE){
 $f=$_FILES['visit_photo']; if($f['error']!==UPLOAD_ERR_OK || $f['size']>5*1024*1024){flash('error','Photo upload failed or exceeds 5 MB.');redirect_to($_SERVER['HTTP_REFERER']??'/Cebu/pages/destination.php');}
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 if(!isset($allowed[$mime])){flash('error','Only JPG, PNG, and WEBP images are accepted.');redirect_to($_SERVER['HTTP_REFERER']??'/Cebu/pages/destination.php');}
 $dir=dirname(__DIR__).'/uploads/reviews';if(!is_dir($dir))mkdir($dir,0755,true);
 $name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)){flash('error','Could not save your photo.');redirect_to($_SERVER['HTTP_REFERER']??'/Cebu/pages/destination.php');}
 $photoPath='/Cebu/uploads/reviews/'.$name;
}
$q=$pdo->prepare("INSERT INTO destination_reviews(destination_id,user_id,rating,comment,visit_photo,status) VALUES(?,?,?,?,?,'pending')");
$q->execute([$destinationId,current_user()['user_id'],$rating,$comment,$photoPath]);
flash('success','Thanks! Your review was submitted and will appear after administrator approval.');
redirect_to($_SERVER['HTTP_REFERER']??'/Cebu/pages/destination.php');
