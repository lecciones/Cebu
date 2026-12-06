<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();
$u = current_user();
$q=$pdo->prepare('SELECT request_code,transportation_type,pickup_location,dropoff_location,travel_date,preferred_time,passengers,status,created_at FROM transportation_requests WHERE user_id=? ORDER BY created_at DESC');$q->execute([$u['user_id']]);$requests=$q->fetchAll();
$q=$pdo->prepare('SELECT trip_id,trip_name,start_date,end_date FROM trip_plans WHERE user_id=? ORDER BY created_at DESC');$q->execute([$u['user_id']]);$trips=$q->fetchAll();
$pageTitle='Bookings';require dirname(__DIR__,2).'/includes/page-shell.php';?>
<section class="stn-panel"><h1>Bookings & requests</h1><p class="stn-muted">Track your transportation requests and planned trips.</p>
<h2>Transportation requests</h2><?php if(!$requests):?><p>No transportation requests yet.</p><a class="stn-btn" href="/Cebu/pages/transportation-request.php">Request transportation</a><?php else: foreach($requests as $r):?><article class="stn-panel"><strong><?=e($r['request_code'])?></strong> · <?=e($r['status'])?><p><?=e($r['pickup_location'])?> → <?=e($r['dropoff_location'])?></p><small><?=e($r['travel_date'])?> at <?=e($r['preferred_time'])?> · <?=e($r['passengers'])?> passenger(s)</small></article><?php endforeach;endif;?>
<h2>Your trip plans</h2><?php if(!$trips):?><p>No trip plans yet.</p><?php else:foreach($trips as $t):?><p><a href="/Cebu/pages/my-trips.php"><?=e($t['trip_name'])?></a> · <?=e($t['start_date'])?> to <?=e($t['end_date'])?></p><?php endforeach;endif;?></section>
<?php require dirname(__DIR__,2).'/includes/page-end.php';?>
