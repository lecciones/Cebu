<?php
require_once dirname(__DIR__).'/includes/auth.php';require_once dirname(__DIR__).'/includes/db.php';require_login();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$type=trim($_POST['transportation_type']??'');$pickup=trim($_POST['pickup_location']??'');$drop=trim($_POST['dropoff_location']??'');$date=$_POST['travel_date']??'';$time=$_POST['preferred_time']??'';$pass=(int)($_POST['passengers']??0);$notes=trim($_POST['special_requests']??'');
 if(!in_array($type,['Private car','Van','Taxi','Motorcycle','Other'],true))$errors[]='Choose a valid transportation type.';
 if($pickup===''||mb_strlen($pickup)>255||$drop===''||mb_strlen($drop)>255)$errors[]='Enter valid pickup and drop-off locations.';
 $dt=DateTime::createFromFormat('Y-m-d',$date);if(!$dt||$dt->format('Y-m-d')!==$date||$date<date('Y-m-d'))$errors[]='Choose a valid future travel date.';
 if(!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$time))$errors[]='Choose a valid preferred time.';
 if($pass<1||$pass>20)$errors[]='Passenger count must be between 1 and 20.';
 if(mb_strlen($notes)>1500)$errors[]='Special requests must be 1,500 characters or fewer.';
 if(!$errors){$code='STN-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));$q=$pdo->prepare("INSERT INTO transportation_requests(request_code,user_id,transportation_type,pickup_location,dropoff_location,travel_date,preferred_time,passengers,special_requests) VALUES(?,?,?,?,?,?,?,?,?)");$q->execute([$code,current_user()['user_id'],$type,$pickup,$drop,$date,$time.':00',$pass,$notes]);flash('success','Request submitted. Reference: '.$code.'. This is a request only; a provider has not yet confirmed a vehicle or driver.');redirect_to('/Cebu/pages/my-requests.php');}
}
$pageTitle='Request Transportation';require dirname(__DIR__).'/includes/page-shell.php';
?>
<section class="stn-panel stn-narrow"><h1>Request transportation</h1><p class="stn-muted">Submit a request for administrator review. A vehicle or driver is not confirmed until your request status changes to Confirmed.</p>
<?php foreach($errors as $x): ?><div class="stn-alert stn-alert-error"><?= e($x) ?></div><?php endforeach; ?>
<form class="stn-form" method="post"><?= csrf_field() ?>
<label>Transportation type<select name="transportation_type" required><option value="">Select type</option><?php foreach(['Private car','Van','Taxi','Motorcycle','Other'] as $t): ?><option><?= e($t) ?></option><?php endforeach; ?></select></label>
<label>Pickup location<input name="pickup_location" maxlength="255" required></label><label>Destination / drop-off<input name="dropoff_location" maxlength="255" required></label>
<label>Travel date<input type="date" name="travel_date" min="<?= date('Y-m-d') ?>" required></label><label>Preferred time<input type="time" name="preferred_time" required></label>
<label>Number of passengers<input type="number" name="passengers" min="1" max="20" value="1" required></label><label>Special requests (optional)<textarea name="special_requests" maxlength="1500"></textarea></label>
<button class="stn-btn">Submit request</button></form></section>
<?php require dirname(__DIR__).'/includes/page-end.php'; ?>
