<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();
$u = current_user();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $id=(int)($_POST['destination_id']??0);
  $action=$_POST['action']??'save';
  if ($id>0) {
    if ($action==='remove') {$q=$pdo->prepare('DELETE FROM saved_destinations WHERE user_id=? AND destination_id=?');$q->execute([$u['user_id'],$id]);}
    else {$q=$pdo->prepare('INSERT IGNORE INTO saved_destinations(user_id,destination_id) VALUES(?,?)');$q->execute([$u['user_id'],$id]);}
  }
  redirect_to('/Cebu/pages/account/saves.php');
}
$q=$pdo->prepare('SELECT d.destination_id,d.name,d.location,d.detail_url,sd.created_at FROM saved_destinations sd JOIN destinations d ON d.destination_id=sd.destination_id WHERE sd.user_id=? ORDER BY sd.created_at DESC');
$q->execute([$u['user_id']]);$items=$q->fetchAll();
$pageTitle='Your Saves';require dirname(__DIR__,2).'/includes/page-shell.php';
?>
<section class="stn-panel"><h1>Your saves</h1><p class="stn-muted">Destinations you've bookmarked for later.</p>
<?php if(!$items): ?><p>You haven't saved any destinations yet. Explore Cebu and save places you want to visit.</p><a class="stn-btn" href="/Cebu/pages/destination.php">Explore destinations</a>
<?php else: ?><div class="stn-grid"><?php foreach($items as $d): ?><article class="stn-panel"><h3><?=e($d['name'])?></h3><p><?=e($d['location'])?></p><a href="<?=e($d['detail_url'])?>">View destination</a><form method="post"><?=csrf_field()?><input type="hidden" name="destination_id" value="<?=$d['destination_id']?>"><input type="hidden" name="action" value="remove"><button class="stn-btn stn-btn-secondary">Remove save</button></form></article><?php endforeach;?></div><?php endif;?></section>
<?php require dirname(__DIR__,2).'/includes/page-end.php'; ?>
