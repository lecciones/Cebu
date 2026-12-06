<?php
require_once __DIR__.'/bootstrap.php'; require_once __DIR__.'/db.php';

// Fetch approved reviews
$q = $pdo->query("SELECT w.overall_rating, w.comment, w.created_at, u.full_name 
                  FROM website_reviews w 
                  JOIN users u ON u.user_id = w.user_id 
                  WHERE w.status = 'approved' 
                  ORDER BY w.created_at DESC LIMIT 20");
$siteReviews = $q->fetchAll();

// Fetch average rating
$avg = $pdo->query("SELECT AVG(overall_rating) avg_rating, COUNT(*) total 
                    FROM website_reviews 
                    WHERE status = 'approved'")->fetch();
?>

<section class="website-review-builder" style="padding: 40px 0;">
  
  <div class="section-heading" style="text-align: center; margin-bottom: 30px;">
    <h2>Traveler <em>Experiences</em></h2>
    <p>See what others are saying about their trips to Cebu.</p>
    <p class="review-summary" style="margin-top: 10px; font-size: 14px; color: #657786;">
      <strong><?= $avg['total'] ? number_format((float)$avg['avg_rating'], 1).'/5' : 'No ratings yet' ?></strong> 
      · <?= (int)$avg['total'] ?> approved reviews
    </p>
  </div>

  <div class="stn-review-controls" style="justify-content: flex-end; margin-bottom: 12px; padding-right: 20px;">
    <button type="button" data-site-prev aria-label="Previous reviews">‹</button>
    <button type="button" data-site-next aria-label="Next reviews">›</button>
  </div>

  <div class="stn-review-track" data-site-track>
    <?php if ($siteReviews): ?>
      <?php foreach ($siteReviews as $r): ?>
        <article class="stn-review-card">
          <div class="stn-stars"><?= str_repeat('★', (int)$r['overall_rating']) . str_repeat('☆', 5 - (int)$r['overall_rating']) ?></div>
          <p style="margin: 12px 0; color: #183044; font-size: 14px; line-height: 1.5;">
            "<?= nl2br(e($r['comment'])) ?>"
          </p>
          <div class="stn-review-head" style="margin-top: auto; padding-top: 16px;">
            <div class="stn-avatar"><?= strtoupper(substr($r['full_name'], 0, 1)) ?></div>
            <div>
              <strong style="display: block; font-size: 14px; color: #102f40;"><?= e($r['full_name']) ?></strong>
              <small class="stn-muted" style="font-size: 11px;"><?= e(date('M j, Y', strtotime($r['created_at']))) ?></small>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="stn-muted" style="width: 100%; text-align: center;">No approved reviews yet. Be the first to share your experience!</p>
    <?php endif; ?>
  </div>

</section>

<script>
// Carousel scroll controls
document.querySelectorAll('[data-site-track]').forEach(t => {
  const n = () => Math.max(260, t.clientWidth * 0.8);
  t.parentElement.querySelector('[data-site-prev]')?.addEventListener('click', () => t.scrollBy({left: -n(), behavior: 'smooth'}));
  t.parentElement.querySelector('[data-site-next]')?.addEventListener('click', () => t.scrollBy({left: n(), behavior: 'smooth'}));
});
</script>