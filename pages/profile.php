<?php
require_once dirname(__DIR__).'/includes/auth.php'; require_once dirname(__DIR__).'/includes/db.php'; require_login();
$u=current_user();
$q=$pdo->prepare('SELECT request_code,transportation_type,pickup_location,dropoff_location,travel_date,status FROM transportation_requests WHERE user_id=? ORDER BY created_at DESC LIMIT 5');$q->execute([$u['user_id']]);$requests=$q->fetchAll();
$q=$pdo->prepare('SELECT trip_id,trip_name,start_date,end_date FROM trip_plans WHERE user_id=? ORDER BY created_at DESC LIMIT 5');$q->execute([$u['user_id']]);$trips=$q->fetchAll();
$pageTitle='My Profile';require dirname(__DIR__).'/includes/page-shell.php';
?>
<section class="stn-panel"><h1>Hello, <?= e($u['full_name']) ?></h1><p class="stn-muted"><?= e($u['email']) ?> · @<?= e($u['username']) ?> · <?= e(ucfirst($u['role'])) ?></p>
<div class="stn-grid"><a class="stn-btn" href="/Cebu/pages/plan-trip.php">Plan a trip</a><a class="stn-btn" href="/Cebu/pages/my-trips.php">My trips</a><a class="stn-btn" href="/Cebu/pages/transportation-request.php">Request transportation</a><a class="stn-btn" href="/Cebu/pages/my-requests.php">My requests</a><?php if($u['role']==='admin'): ?><a class="stn-btn" href="/Cebu/admin/dashboard.php">Admin dashboard</a><?php endif; ?><a class="stn-btn stn-btn-secondary" href="/Cebu/pages/logout.php">Log out</a></div></section>
<section class="stn-panel"><h2>Recent trip plans</h2><?php if(!$trips): ?><p class="stn-muted">No saved trips yet.</p><?php else: foreach($trips as $t): ?><p><strong><?= e($t['trip_name']) ?></strong> · <?= e($t['start_date']) ?> to <?= e($t['end_date']) ?></p><?php endforeach; endif; ?></section>
<section class="stn-panel"><h2>Recent transportation requests</h2><?php if(!$requests): ?><p class="stn-muted">No requests yet.</p><?php else: foreach($requests as $r): ?><p><strong><?= e($r['request_code']) ?></strong> · <?= e($r['status']) ?> — <?= e($r['pickup_location']) ?> to <?= e($r['dropoff_location']) ?></p><?php endforeach; endif; ?></section>
<?php require dirname(__DIR__).'/includes/page-end.php'; ?>
