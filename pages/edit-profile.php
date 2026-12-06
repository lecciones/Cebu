<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_login();

$u = current_user();
$userId = (int)$u['user_id'];
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    $name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $city = trim($_POST['current_city'] ?? '');
    $about = trim($_POST['about_you'] ?? '');

    if (empty($name) || empty($username)) {
        $error = 'Name and Username are required.';
    } elseif (mb_strlen($about) > 160) {
        $error = 'About you must be 160 characters or less.';
    } else {
        // Check if username is taken by someone else
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE username = ? AND user_id != ?');
        $stmt->execute([$username, $userId]);
        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // Update database
            try {
                $stmt = $pdo->prepare('UPDATE users SET full_name = ?, username = ?, current_city = ?, about_you = ? WHERE user_id = ?');
                $stmt->execute([$name, $username, $city, $about, $userId]);
                $success = 'Profile updated successfully!';
                
                // Refresh user data
                $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ?');
                $stmt->execute([$userId]);
                $u = $stmt->fetch(); 
            } catch (Throwable $e) {
                $error = 'Could not save changes. Please try again.';
            }
        }
    }
}

$pageTitle = 'Edit Profile';
require dirname(__DIR__) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard">
  <div class="profile-layout-new">
    
    <!-- Left Sidebar (Matches your exact layout) -->
    <aside class="profile-sidebar">
      <div class="profile-user-card">
        <div class="public-avatar" style="width: 42px; height: 42px; font-size: 18px; margin: 0;">
           <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
        </div>
        <strong><?= e($u['full_name']) ?></strong>
      </div>
      
      <nav class="profile-nav">
        <a href="/Cebu/pages/profile.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v10.5h-6v-6h-5v6h-6z"/></svg><span>Home</span></a>
        <a href="/Cebu/pages/profile.php?tab=activity"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r=".8"/><circle cx="4.5" cy="12" r=".8"/><circle cx="4.5" cy="18" r=".8"/></svg><span>Activity Feed</span></a>
        <a href="/Cebu/pages/account/saves.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5h12v16l-6-3.8-6 3.8z"/></svg><span>Your saves</span></a>
        <hr>
        <a href="/Cebu/pages/edit-profile.php" class="active"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16.8-.8 4 4-.8L19 8.2 15.8 5z"/><path d="m14.8 6 3.2 3.2"/></svg><span>Edit Profile</span></a>
        <a href="/Cebu/pages/profile.php?tab=public"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.5 12h17M12 3c2.3 2.5 3.4 5.5 3.4 9s-1.1 6.5-3.4 9c-2.3-2.5-3.4-5.5-3.4-9S9.7 3 12 3z"/></svg><span>Public View</span></a>
      </nav>
    </aside>

    <!-- Right Main Content (Edit Form) -->
    <main class="profile-main">
      <div class="dash-panel" style="padding: 40px;">
        
        <h1 style="font-size: 32px; color: #0f4d3a; margin-top: 0; margin-bottom: 12px;">Edit Profile</h1>
        <p style="color: #475569; font-size: 15px; margin-bottom: 40px;">
          Only your first name, last initial, and current city appear alongside your contributions — all of which help give other travelers helpful context.
        </p>

        <?php if ($error): ?>
          <div class="stn-alert stn-alert-error" style="margin-bottom: 24px;"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="stn-alert stn-alert-success" style="margin-bottom: 24px;"><?= e($success) ?></div>
        <?php endif; ?>

        <form method="post" class="edit-profile-form">
          <?= csrf_field() ?>
          
          <div class="edit-profile-layout">
            <!-- Avatar Column -->
            <div class="edit-avatar-col">
              <div class="public-avatar" style="width: 110px; height: 110px; font-size: 48px;">
                 <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
              </div>
            </div>

            <!-- Form Fields Column -->
            <div class="edit-fields-col">
              
              <div class="form-group">
                <label>Name</label>
                <input type="text" name="full_name" value="<?= e($u['full_name']) ?>" required class="edit-input">
              </div>

              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= e($u['username']) ?>" required class="edit-input">
              </div>

              <div class="form-group" style="margin-top: 10px;">
                <button type="button" class="stn-btn stn-btn-secondary" style="border-radius: 99px; padding: 10px 24px; border: 1px solid #102f40; background: transparent; color: #102f40;">Change profile photo</button>
              </div>

              <div class="form-group" style="margin-top: 20px;">
                <label>Current city</label>
                <div class="input-with-icon">
                  <span class="icon">⌕</span>
                  <input type="text" name="current_city" placeholder="Current city" value="<?= e($u['current_city'] ?? '') ?>" class="edit-input" style="border-radius: 99px; padding-left: 40px;">
                </div>
              </div>

              <div class="form-group" style="margin-top: 20px;">
                <label>About you</label>
                <textarea name="about_you" id="aboutYouInput" maxlength="160" class="edit-input" style="height: 140px; border-radius: 8px; resize: none;"><?= e($u['about_you'] ?? '') ?></textarea>
                <div class="char-counter"><span id="charCount"><?= mb_strlen($u['about_you'] ?? '') ?></span>/160 max characters</div>
              </div>

              <!-- Action Buttons -->
              <div class="edit-actions">
                <button type="reset" class="btn-reset">Reset</button>
                <button type="submit" class="btn-save">Save Changes</button>
              </div>

            </div>
          </div>
        </form>

      </div>
    </main>
  </div>
</section>

<script>
  // Character counter for the About You field
  const aboutInput = document.getElementById('aboutYouInput');
  const charCount = document.getElementById('charCount');
  
  if (aboutInput && charCount) {
    aboutInput.addEventListener('input', function() {
      charCount.textContent = this.value.length;
    });
  }
</script>

<?php require dirname(__DIR__) . '/includes/page-end.php'; ?>