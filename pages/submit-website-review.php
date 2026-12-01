<?php
require_once dirname(__DIR__).'/includes/auth.php';require_once dirname(__DIR__).'/includes/db.php';require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect_to('/Cebu/index.php');
$fields=['overall_rating','navigation_rating','map_rating','ai_rating','transport_rating'];$values=[];
foreach($fields as $f){$v=(int)($_POST[$f]??0);if($v<1||$v>5){flash('error','Please select a 1–5 star rating for every category.');redirect_to('/Cebu/index.php#website-reviews');}$values[]=$v;}
$comment=trim($_POST['comment']??'');if(mb_strlen($comment)<5||mb_strlen($comment)>2000){flash('error','Feedback must be between 5 and 2,000 characters.');redirect_to('/Cebu/index.php#website-reviews');}
$q=$pdo->prepare("INSERT INTO website_reviews(user_id,overall_rating,navigation_rating,map_rating,ai_rating,transport_rating,comment,status) VALUES(?,?,?,?,?,?,?,'pending')");
$q->execute(array_merge([current_user()['user_id']],$values,[$comment]));flash('success','Thank you. Your website feedback is awaiting approval.');redirect_to('/Cebu/index.php#website-reviews');
