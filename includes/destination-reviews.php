<?php
// Include from a destination detail page. $destinationSlug is derived from its filename.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
$destinationSlug = $destinationSlug ?? pathinfo($_SERVER['SCRIPT_NAME'] ?? '', PATHINFO_FILENAME);
$destQ=$pdo->prepare('SELECT destination_id,name FROM destinations WHERE slug=? LIMIT 1');
$destQ->execute([$destinationSlug]); $reviewDestination=$destQ->fetch();
if ($reviewDestination):
 $reviewsQ=$pdo->prepare("SELECT r.rating,r.comment,r.created_at,u.full_name,u.profile_image FROM destination_reviews r JOIN users u ON u.user_id=r.user_id WHERE r.destination_id=? AND r.status='approved' ORDER BY r.created_at DESC LIMIT 20");
 $reviewsQ->execute([$reviewDestination['destination_id']]); $publicReviews=$reviewsQ->fetchAll();
 $avgQ=$pdo->prepare("SELECT AVG(rating) avg_rating,COUNT(*) total FROM destination_reviews WHERE destination_id=? AND status='approved'");$avgQ->execute([$reviewDestination['destination_id']]);$reviewStats=$avgQ->fetch();
?>
<section class="stn-panel trip-builder review-builder stn-destination-reviews" aria-label="Destination reviews"><?php show_flash(); ?>
 <div class="trip-heading"><span class="eyebrow">TRAVELER FEEDBACK</span><h2>Visitor experiences at <em><?= e($reviewDestination['name']) ?></em></h2><p>Read and share experiences from fellow travelers.</p></div>
 <p><strong><?= $reviewStats['total'] ? number_format((float)$reviewStats['avg_rating'],1).'/5' : 'No ratings yet' ?></strong> · <?= (int)$reviewStats['total'] ?> approved reviews</p>
 <div class="stn-review-controls"><button type="button" data-review-prev aria-label="Previous reviews">‹</button><button type="button" data-review-next aria-label="Next reviews">›</button></div>
 <div class="stn-review-track" data-review-track>
 <?php foreach($publicReviews as $review): ?><article class="stn-review-card"><div class="stn-review-head"><span class="stn-avatar"><?= e(mb_strtoupper(mb_substr($review['full_name'],0,1))) ?></span><div><strong><?= e($review['full_name']) ?></strong><div class="stn-stars"><?= str_repeat('★',(int)$review['rating']).str_repeat('☆',5-(int)$review['rating']) ?></div></div></div><p><?= nl2br(e($review['comment'])) ?></p><small class="stn-muted"><?= e(date('M j, Y',strtotime($review['created_at']))) ?></small></article><?php endforeach; ?>
 <?php if(!$publicReviews): ?><p class="stn-muted">No approved reviews yet. Be the first to share your experience.</p><?php endif; ?>
 </div>
 <?php if(!empty($_SESSION['user'])): ?><form class="stn-form" method="post" action="/Cebu/pages/submit-review.php" enctype="multipart/form-data"><h3>Share your experience</h3><?= csrf_field() ?><input type="hidden" name="destination_id" value="<?= (int)$reviewDestination['destination_id'] ?>">
 <label>Rating<select name="rating" required><option value="">Choose a rating</option><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> star<?= $i>1?'s':'' ?></option><?php endfor; ?></select></label>
 <label>Your review<textarea name="comment" minlength="5" maxlength="2000" required></textarea></label>
 <label>Visit photo (optional)<input type="file" name="visit_photo" accept="image/jpeg,image/png,image/webp"></label><button class="stn-btn">Submit review for approval</button></form>
 <?php else: ?><p><a href="/Cebu/pages/login.php">Log in</a> to submit a review.</p><?php endif; ?>
</section>
<script>
document.querySelectorAll('[data-review-track]').forEach(track=>{const step=()=>Math.max(260,track.clientWidth*.8);track.parentElement.querySelector('[data-review-prev]')?.addEventListener('click',()=>track.scrollBy({left:-step(),behavior:'smooth'}));track.parentElement.querySelector('[data-review-next]')?.addEventListener('click',()=>track.scrollBy({left:step(),behavior:'smooth'}));});
</script>
<?php endif; ?>
