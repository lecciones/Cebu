<?php
require_once dirname(__DIR__).'/includes/auth.php';require_once dirname(__DIR__).'/includes/db.php';require_login();
$id=(int)($_GET['id']??$_POST['trip_id']??0);$q=$pdo->prepare('SELECT * FROM trip_plans WHERE trip_id=? AND user_id=?');$q->execute([$id,current_user()['user_id']]);$trip=$q->fetch();if(!$trip){http_response_code(404);exit('Trip not found.');}
$all=$pdo->query('SELECT destination_id,name,category_name FROM destinations ORDER BY category_name,name')->fetchAll();
$q=$pdo->prepare('SELECT destination_id FROM trip_plan_destinations WHERE trip_id=? ORDER BY day_number,visit_order');$q->execute([$id]);$selected=array_map('intval',array_column($q->fetchAll(),'destination_id'));$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['trip_name']??'');$start=$_POST['start_date']??'';$end=$_POST['end_date']??'';$description=trim($_POST['description']??'');$ids=array_values(array_unique(array_filter(array_map('intval',$_POST['destinations']??[]))));$a=DateTime::createFromFormat('Y-m-d',$start);$b=DateTime::createFromFormat('Y-m-d',$end);
 if($name===''||mb_strlen($name)>160)$errors[]='Enter a trip name up to 160 characters.';
 if(!$a||!$b||$a->format('Y-m-d')!==$start||$b->format('Y-m-d')!==$end||$end<$start)$errors[]='Choose a valid date range.';
 if(!$ids)$errors[]='Select at least one destination.';
 if(!$errors){$pdo->beginTransaction();try{$q=$pdo->prepare('UPDATE trip_plans SET trip_name=?,start_date=?,end_date=?,description=? WHERE trip_id=? AND user_id=?');$q->execute([$name,$start,$end,$description,$id,current_user()['user_id']]);$q=$pdo->prepare('DELETE FROM trip_plan_destinations WHERE trip_id=?');$q->execute([$id]);$ins=$pdo->prepare('INSERT INTO trip_plan_destinations(trip_id,destination_id,day_number,visit_order) VALUES(?,?,?,?)');$maxDays=max(1,(int)$a->diff($b)->days+1);foreach($ids as $i=>$destId){$ins->execute([$id,$destId,min($i+1,$maxDays),$i+1]);}$pdo->commit();flash('success','Trip updated.');redirect_to('/Cebu/pages/my-trips.php');}catch(Throwable $e){$pdo->rollBack();error_log($e->getMessage());$errors[]='Unable to update this trip.';}}
}
$pageTitle='Edit Trip';require dirname(__DIR__).'/includes/page-shell.php';?>
<section class="stn-panel"><h1>Edit trip</h1><?php foreach($errors as $x): ?><div class="stn-alert stn-alert-error"><?= e($x) ?></div><?php endforeach; ?>
<form class="stn-form" method="post"><?= csrf_field() ?><input type="hidden" name="trip_id" value="<?= (int)$id ?>">
<label>Trip name<input name="trip_name" maxlength="160" required value="<?= e($_POST['trip_name']??$trip['trip_name']) ?>"></label>
<div class="stn-grid"><label>Start date<input type="date" name="start_date" required value="<?= e($_POST['start_date']??$trip['start_date']) ?>"></label><label>End date<input type="date" name="end_date" required value="<?= e($_POST['end_date']??$trip['end_date']) ?>"></label></div>
<label>Description / notes<textarea name="description" maxlength="3000"><?= e($_POST['description']??$trip['description']) ?></textarea></label>
<label>Destinations (hold Ctrl to select multiple)<select name="destinations[]" multiple size="14" required><?php foreach($all as $d): ?><option value="<?= (int)$d['destination_id'] ?>" <?= in_array((int)$d['destination_id'],$selected,true)?'selected':'' ?>><?= e($d['category_name'].' — '.$d['name']) ?></option><?php endforeach; ?></select></label>
<p class="stn-muted">Destinations are assigned in the order shown in the list. Re-select them in the desired order when editing.</p><button class="stn-btn">Save changes</button><a href="/Cebu/pages/my-trips.php">Cancel</a></form></section>
<?php require dirname(__DIR__).'/includes/page-end.php'; ?>
