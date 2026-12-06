<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_login();

$u = current_user();
$userId = (int)$u['user_id'];
$activeTab = $_GET['tab'] ?? 'home';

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
    SELECT d.name, d.location, d.detail_url, sd.created_at 
    FROM saved_destinations sd 
    JOIN destinations d ON d.destination_id = sd.destination_id 
    WHERE sd.user_id = ? 
    ORDER BY sd.created_at DESC LIMIT 3
');
$stmt->execute([$userId]);
$recentSaves = $stmt->fetchAll();

// 4. User Reviews (Contributions)
$hasReviews = false;
$userReviews = [];
$totalContributions = 0;

try {
    $checkTable = $pdo->query("SHOW TABLES LIKE 'website_reviews'");
    if ($checkTable->rowCount() > 0) {
        $hasReviews = true;
        
        // Total count
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM website_reviews WHERE user_id = ?');
        $stmt->execute([$userId]);
        $totalContributions = (int)$stmt->fetchColumn();

        // Recent
        $stmt = $pdo->prepare('SELECT overall_rating as rating, comment as review_text, created_at FROM website_reviews WHERE user_id = ? ORDER BY created_at DESC LIMIT 3');
        $stmt->execute([$userId]);
        $userReviews = $stmt->fetchAll();
    }
} catch (Throwable $e) { /* Ignore */ }

// 5. Compile Activity Feed
$activities = [];
if ($activeTab === 'activity' || $activeTab === 'public') {
    // Fetch all saves
    $stmt = $pdo->prepare('SELECT d.name, sd.created_at FROM saved_destinations sd JOIN destinations d ON d.destination_id = sd.destination_id WHERE sd.user_id = ?');
    $stmt->execute([$userId]);
    foreach($stmt->fetchAll() as $row) {
        $activities[] = ['type' => 'save', 'title' => 'Saved a destination', 'desc' => $row['name'], 'date' => $row['created_at']];
    }

    // Fetch all trips
    $stmt = $pdo->prepare('SELECT trip_name, created_at FROM trip_plans WHERE user_id = ?');
    $stmt->execute([$userId]);
    foreach($stmt->fetchAll() as $row) {
        $activities[] = ['type' => 'trip', 'title' => 'Created a trip plan', 'desc' => $row['trip_name'], 'date' => $row['created_at']];
    }

    // Fetch all reviews
    if ($hasReviews) {
        $stmt = $pdo->prepare('SELECT comment, created_at FROM website_reviews WHERE user_id = ?');
        $stmt->execute([$userId]);
        foreach($stmt->fetchAll() as $row) {
            $activities[] = ['type' => 'review', 'title' => 'Submitted a website review', 'desc' => substr($row['comment'], 0, 50) . '...', 'date' => $row['created_at']];
        }
    }

    // Sort all activities by date descending
    usort($activities, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
}

$pageTitle = 'My Profile';
require dirname(__DIR__) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard">
  
  <div class="profile-layout-new">
    
    <!-- LEFT SIDEBAR -->
    <aside class="profile-sidebar">
      
      <?php if ($activeTab === 'public'): ?>
        <!-- PUBLIC VIEW SIDEBAR (Matches Screenshot) -->
        <div class="public-profile-card">
          <div class="public-avatar">
             <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
          </div>
          <h2><?= e($u['full_name']) ?></h2>
          <p class="public-username">@<?= e($u['username']) ?></p>
          
          <div class="public-stats">
            <span>📅 Joined in <?= date('M Y', strtotime($u['created_at'] ?? 'now')) ?></span>
            <span>✏️ <?= $totalContributions ?> contribution<?= $totalContributions === 1 ? '' : 's' ?></span>
          </div>
        </div>
        
        <!-- Public Navigation -->
        <nav class="profile-nav" style="margin-top: 20px;">
          <a href="/Cebu/pages/profile.php?tab=public" class="active"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5h16v13H4z"/><path d="M8 9h8M8 13h5"/></svg><span>Activity Feed</span></a>
          <hr>
          <a href="/Cebu/pages/profile.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.7 1.7-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5v.2h-2.4v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1L8 17l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H6.7v-2.4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L8 8.6l1.7-1.7.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5v-.2h2.4v.2a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.7 1.7-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1h.2V14h-.2a1.7 1.7 0 0 0-1.5 1z"/></svg><span>Owner View</span></a>
        </nav>

      <?php else: ?>
        <!-- PRIVATE / OWNER SIDEBAR -->
        <div class="profile-user-card">
          <div class="dash-avatar"><?= strtoupper(substr($u['full_name'], 0, 1)) ?></div>
          <strong><?= e($u['full_name']) ?></strong>
        </div>
        
        <nav class="profile-nav">
          <a href="/Cebu/pages/profile.php" class="<?= $activeTab === 'home' ? 'active' : '' ?>"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v10.5h-6v-6h-5v6h-6z"/></svg><span>Home</span></a>
          <a href="/Cebu/pages/profile.php?tab=activity" class="<?= $activeTab === 'activity' ? 'active' : '' ?>"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r=".8"/><circle cx="4.5" cy="12" r=".8"/><circle cx="4.5" cy="18" r=".8"/></svg><span>Activity Feed</span></a>
          <a href="/Cebu/pages/account/saves.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5h12v16l-6-3.8-6 3.8z"/></svg><span>Your saves</span></a>
          <hr>
          <a href="/Cebu/pages/edit-profile.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16.8-.8 4 4-.8L19 8.2 15.8 5z"/><path d="m14.8 6 3.2 3.2"/></svg><span>Edit Profile</span></a>
          <a href="/Cebu/pages/profile.php?tab=public"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.5 12h17M12 3c2.3 2.5 3.4 5.5 3.4 9s-1.1 6.5-3.4 9c-2.3-2.5-3.4-5.5-3.4-9S9.7 5.5 12 3z"/></svg><span>Public View</span></a>
        </nav>
      <?php endif; ?>

    </aside>

    <!-- RIGHT MAIN CONTENT -->
    <main class="profile-main">
      
      <?php if ($activeTab === 'activity' || $activeTab === 'public'): ?>
        <!-- ============================== -->
        <!-- ACTIVITY FEED VIEW             -->
        <!-- ============================== -->
        <div class="dash-panel" style="min-height: 400px;">
          <h2 style="font-size: 24px; margin-bottom: 30px;">Activity Feed</h2>
          
          <?php if (empty($activities)): ?>
            <div style="text-align: center; padding: 40px 20px;">
              <h3 style="color: #102f40; margin-bottom: 8px;">No activity yet</h3>
              <p style="color: #657786;">Ready to share your expertise? Guide millions of travelers and track all of your contributions right here.</p>
            </div>
          <?php else: ?>
            <div class="activity-timeline">
              <?php foreach ($activities as $act): 
                $icon = '📝';
                if ($act['type'] === 'save') $icon = '❤️';
                if ($act['type'] === 'trip') $icon = '✈️';
              ?>
                <div class="activity-item">
                  <div class="activity-icon"><?= $icon ?></div>
                  <div class="activity-content">
                    <strong><?= e($act['title']) ?></strong>
                    <p><?= e($act['desc']) ?></p>
                    <small><?= date('M j, Y \a\t g:i a', strtotime($act['date'])) ?></small>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

      <?php else: ?>
        <!-- ============================== -->
        <!-- HOME DASHBOARD VIEW            -->
        <!-- ============================== -->
        
        <!-- 1. Your Contributions -->
        <div class="dash-panel" style="margin-bottom: 24px;">
          <h2 style="margin-bottom: 20px;">Your contributions</h2>
          <?php if ($hasReviews && count($userReviews) > 0): ?>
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

        <!-- 4. Recent Saves & Quick Actions -->
        <div class="dash-layout" style="grid-template-columns: 1fr 1fr;">
          <div class="dash-panel">
            <h2>Recent saves <a href="/Cebu/pages/account/saves.php">View all →</a></h2>
            <?php if ($recentSaves): ?>
              <div class="mini-saves">
                <?php foreach ($recentSaves as $save): 
                  $imgName = 'kawasan-falls.jpg';
                  if (strpos($save['detail_url'], 'bantayan') !== false) $imgName = 'bantayan.jpg';
                  elseif (strpos($save['detail_url'], 'temple') !== false) $imgName = 'temple.jpg';
                  elseif (strpos($save['detail_url'], 'oslob') !== false) $imgName = 'oslob.jpg';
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
      <?php endif; ?>

    </main>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/page-end.php'; ?>