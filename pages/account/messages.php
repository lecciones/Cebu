<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();
$u = current_user();
if ($_SERVER['REQUEST_METHOD']==='POST') {verify_csrf();$id=(int)($_POST['message_id']??0);$q=$pdo->prepare('UPDATE user_messages SET is_read=1 WHERE message_id=? AND user_id=?');$q->execute([$id,$u['user_id']]);redirect_to('/Cebu/pages/account/messages.php');}
$q=$pdo->prepare('SELECT message_id,subject,message,is_read,created_at FROM user_messages WHERE user_id=? ORDER BY created_at DESC');$q->execute([$u['user_id']]);$items=$q->fetchAll();
$pageTitle='Messages';require dirname(__DIR__,2).'/includes/page-shell.php';?>
<section class="stn-panel"><h1>Messages</h1><p class="stn-muted">Updates and messages related to your account.</p>
<?php if(!$items):?><p>You don't have any messages yet.</p><?php else:foreach($items as $m):?><article class="stn-panel"><div style="display:flex;justify-content:space-between;gap:12px"><h3><?=e($m['subject'])?></h3><?=((int)$m['is_read']===0)?'<span class="stn-badge">New</span>':''?></div><p><?=nl2br(e($m['message']))?></p><small><?=e($m['created_at'])?></small><?php if(!(int)$m['is_read']):?><form method="post"><?=csrf_field()?><input type="hidden" name="message_id" value="<?=$m['message_id']?>"><button class="stn-btn stn-btn-secondary">Mark as read</button></form><?php endif;?></article><?php endforeach;endif;?></section>
<?php require dirname(__DIR__,2).'/includes/page-end.php';?>
