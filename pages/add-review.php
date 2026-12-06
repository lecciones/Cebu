<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_login();

$u = current_user();
$userId = (int)$u['user_id'];

// 1. Dashboard Stats
$stmt = $pdo->prepare('SELECT COUNT(*) FROM saved_destinations WHERE user_id = ?');
$stmt->execute([$userId]);
$statSaves = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM trip_plans WHERE user_id = ?');
$stmt->execute([$userId]);
$statTrips = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM trip_plans WHERE user_id = ? AND start_date >= CURDATE()');
$stmt->execute([$userId]);
$statUpcoming = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM transportation_requests WHERE user_id = ?');
$stmt->execute([$userId]);
$statRequests = (int)$stmt->fetchColumn();

// 2. Next Upcoming Trip
$stmt = $pdo->prepare('SELECT trip_id, trip_name, start_date, end_date, traveler_count FROM trip_plans WHERE user_id = ? AND start_date >= CURDATE() ORDER BY start_date ASC LIMIT 1');
$stmt->execute([$userId]);
$nextTrip = $stmt->fetch();

$nextTripDays = 0;
$nextTripStops = 0;
if ($nextTrip) {
    $start = new DateTime($nextTrip['start_date']);
    $today = new DateTime(date('Y-m-d'));
    $nextTripDays = max(0, $today->diff($start)->days);
    
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM trip_plan_destinations WHERE trip_id = ?');
    $stmt->execute([$nextTrip['trip_id']]);
    $nextTripStops = (int)$stmt->fetchColumn();
}

// 3. Recent Saves (Max 3)
$stmt = $pdo->prepare('
    SELECT d.name, d.location, d.detail_url 
    FROM saved_destinations sd 
    JOIN destinations d ON d.destination_id = sd.destination_id 
    WHERE sd.user_id = ? 
    ORDER BY sd.created_at DESC LIMIT 3
');
$stmt->execute([$userId]);
$recentSaves = $stmt->fetchAll();

// 4. Recent Trips (Max 3)
$stmt = $pdo->prepare('SELECT trip_id, trip_name, start_date, end_date FROM trip_plans WHERE user_id = ? ORDER BY created_at DESC LIMIT 3');
$stmt->execute([$userId]);
$recentTrips = $stmt->fetchAll();

// 5. Recent Requests (Max 3)
$stmt = $pdo->prepare('SELECT request_code, status, pickup_location, dropoff_location FROM transportation_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 3');
$stmt->execute([$userId]);
$recentRequests = $stmt->fetchAll();

// 6. User Reviews / Contributions (Safely check table)
$hasReviews = false;
$userReviews = [];
try {
    $checkTable = $pdo->query("SHOW TABLES LIKE 'reviews'");
    if ($checkTable->rowCount() > 0) {
        $hasReviews = true;
        $stmt = $pdo->prepare('SELECT rating, review_text, created_at FROM reviews WHERE user_id = ? ORDER BY created_at DESC LIMIT 3');
        $stmt->execute([$userId]);
        $userReviews = $stmt->fetchAll();
    }
} catch (Throwable $e) { /* Ignore */ }

$pageTitle = 'My Profile';
require dirname(__DIR__) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard">
  
  <div class="profile-layout-new">
    
    <!-- LEFT SIDEBAR (Matches Screenshot 1) -->
    <aside class="profile-sidebar">
      <div class="profile-user-card">
        <div class="dash-avatar"><?= strtoupper(substr($u['full_name'], 0, 1)) ?></div>
        <strong><?= e($u['full_name']) ?></strong>
      </div>
      
      <nav class="profile-nav">
        <a href="/Cebu/pages/profile.php" class="active">🏠 Home</a>
        <a href="#">📋 Activity Feed</a>
        <a href="/Cebu/pages/account/saves.php">🛍 Your saves</a>
        <hr>
        <a href="/Cebu/pages/edit-profile.php">✏ Edit Profile</a>
        <a href="#">🌐 Public View</a>
      </nav>
    </aside>

    <!-- RIGHT MAIN CONTENT -->
    <main class="profile-main">
      
      <!-- 1. Your Contributions (Matches Screenshot 1) -->
      <div class="dash-panel" style="margin-bottom: 24px;">
        <h2 style="margin-bottom: 20px;">Your contributions</h2>
        
        <?php if ($hasReviews && count($userReviews) > 0): ?>
          <!-- Display their actual reviews -->
          <div class="dash-list" style="margin-bottom: 16px;">
            <?php foreach($userReviews as $rev): ?>
              <div class="dash-list-item">
                <div class="dash-list-info">
                  <strong style="color: #b58900; font-size: 16px;"><?= str_repeat('★', (int)$rev['rating']) ?></strong>
                  <span style="display: block; margin-top: 4px; color: #102f40;"><?= e(substr($rev['review_text'], 0, 80)) ?>...</span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <a href="/Cebu/pages/add-review.php" class="stn-btn stn-btn-secondary">Add another review</a>
        <?php else: ?>
          <!-- Empty State per screenshot -->
          <div class="contributions-empty">
            <div class="cont-icon">📝</div>
            <p>No contributions yet. Start sharing your experiences!</p>
            <a href="/Cebu/pages/add-review.php" class="stn-btn" style="background: #0f4d3a; color: #fff; border-radius: 99px;">Add review</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- 2. Stats Row -->
      <div class="dash-stats">
        <a href="/Cebu/pages/account/saves.php" class="stat-card">
          <span class="stat-label">Saved</span>
          <span class="stat-value"><?= $statSaves ?></span>
        </a>
        <a href="/Cebu/pages/my-trips.php" class="stat-card stat-gold">
          <span class="stat-label">Upcoming</span>
          <span class="stat-value"><?= $statUpcoming ?></span>
        </a>
        <a href="/Cebu/pages/my-trips.php" class="stat-card">
          <span class="stat-label">Total Trips</span>
          <span class="stat-value"><?= $statTrips ?></span>
        </a>
        <a href="/Cebu/pages/my-requests.php" class="stat-card">
          <span class="stat-label">Requests</span>
          <span class="stat-value"><?= $statRequests ?></span>
        </a>
      </div>

      <!-- 3. Next Trip Highlight -->
      <div class="dash-panel">
        <h2>Your next trip</h2>
        <?php if ($nextTrip): ?>
          <div class="next-trip-card">
            <div class="next-trip-badge">
              <?= $nextTripDays === 0 ? 'Starts Today!' : 'In ' . $nextTripDays . ' day' . ($nextTripDays === 1 ? '' : 's') ?>
            </div>
            <h3><?= e($nextTrip['trip_name']) ?></h3>
            <div class="next-trip-meta">
              <span>📅 <?= e($nextTrip['start_date']) ?> to <?= e($nextTrip['end_date']) ?></span>
              <span>👥 <?= e($nextTrip['traveler_count']) ?> traveler<?= $nextTrip['traveler_count'] == 1 ? '' : 's' ?></span>
              <span>📍 <?= $nextTripStops ?> stops</span>
            </div>
            <div class="next-trip-actions">
              <a href="/Cebu/pages/my-trips.php" class="stn-btn">View Trip Details</a>
            </div>
          </div>
        <?php else: ?>
          <div class="empty-dash">
            <p>You don't have any upcoming trips planned.</p>
            <a href="/Cebu/pages/account/saves.php" class="stn-btn">Plan a trip now →</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- 4. Recent Saves & Quick Actions (Side by Side Grid) -->
      <div class="dash-layout" style="grid-template-columns: 1fr 1fr;">
        <!-- Recent Saves -->
        <div class="dash-panel">
          <h2>Recent saves <a href="/Cebu/pages/account/saves.php">View all →</a></h2>
          <?php if ($recentSaves): ?>
            <div class="mini-saves">
              <?php foreach ($recentSaves as $save): 
                $imgName = 'kawasan-falls.jpg';
                if (strpos($save['detail_url'], 'bantayan') !== false) $imgName = 'bantayan.jpg';
                elseif (strpos($save['detail_url'], 'temple') !== false) $imgName = 'temple.jpg';
                elseif (strpos($save['detail_url'], 'oslob') !== false) $imgName = 'oslob.jpg';
                elseif (strpos($save['detail_url'], 'moalboal') !== false) $imgName = 'moalboal.jpg';
              ?>
                <a href="<?= e($save['detail_url']) ?>" class="mini-save-card">
                  <div class="mini-save-img" style="background-image: url('/Cebu/assets/images/destination/<?= htmlspecialchars($imgName) ?>');"></div>
                  <strong><?= e($save['name']) ?></strong>
                  <span><?= e($save['location']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="stn-muted" style="margin:0;">No saved destinations yet.</p>
          <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="dash-panel">
          <h2>Quick Actions</h2>
          <div class="quick-actions">
            <a href="/Cebu/pages/account/saves.php">Your Saves <span class="arrow">→</span></a>
            <a href="/Cebu/pages/account/saves.php">Plan a trip <span class="arrow">→</span></a>
            <a href="/Cebu/pages/transportation-request.php">Request transport <span class="arrow">→</span></a>
            <a href="#" onclick="document.querySelector('.ai-chat-toggle')?.click(); return false;">AI Assistant <span class="arrow">↗</span></a>
          </div>
        </div>
      </div>

      <!-- 5. Recent Trips & Transport Requests -->
      <div class="dash-layout" style="grid-template-columns: 1fr 1fr;">
        <div class="dash-panel">
          <h2>Recent trips <a href="/Cebu/pages/my-trips.php">View all →</a></h2>
          <?php if ($recentTrips): ?>
            <div class="dash-list">
              <?php foreach ($recentTrips as $trip): ?>
                <div class="dash-list-item">
                  <div class="dash-list-info">
                    <strong><?= e($trip['trip_name']) ?></strong>
                    <span><?= e($trip['start_date']) ?> to <?= e($trip['end_date']) ?></span>
                  </div>
                  <a href="/Cebu/pages/my-trips.php" class="dash-list-meta">View</a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="stn-muted" style="margin:0;">No saved trips yet.</p>
          <?php endif; ?>
        </div>

        <div class="dash-panel">
          <h2>Recent requests <a href="/Cebu/pages/my-requests.php">View all →</a></h2>
          <?php if ($recentRequests): ?>
            <div class="dash-list">
              <?php foreach ($recentRequests as $req): 
                $statusClass = strtolower($req['status']) === 'approved' ? 'approved' : 'pending';
              ?>
                <div class="dash-list-item">
                  <div class="dash-list-info">
                    <strong><?= e($req['request_code']) ?> <span class="badge-status <?= $statusClass ?>"><?= e($req['status']) ?></span></strong>
                    <span><?= e($req['pickup_location']) ?> → <?= e($req['dropoff_location']) ?></span>
                  </div>
                  <a href="/Cebu/pages/my-requests.php" class="dash-list-meta">View</a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="stn-muted" style="margin:0;">No transport requests yet.</p>
          <?php endif; ?>
        </div>
      </div>

    </main>
  </div>

</section>

<?php require dirname(__DIR__) . '/includes/page-end.php'; ?>