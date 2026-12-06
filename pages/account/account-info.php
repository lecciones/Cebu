<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();

$u = current_user();
$userId = (int)$u['user_id'];
$error = '';
$success = '';

// Split full_name into first and last for the form
$nameParts = explode(' ', $u['full_name'], 2);
$firstName = $nameParts[0] ?? '';
$lastName = $nameParts[1] ?? '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    // --- HANDLE ACCOUNT INFO UPDATE ---
    if (isset($_POST['action']) && $_POST['action'] === 'update_info') {
        $fName = trim($_POST['first_name'] ?? '');
        $lName = trim($_POST['last_name'] ?? '');
        $airport = trim($_POST['home_airport'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($fName) || empty($email)) {
            $error = 'First name and Email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $fullName = trim($fName . ' ' . $lName);
            try {
                // Check if email is taken by another user
                $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND user_id != ?');
                $stmt->execute([$email, $userId]);
                if ($stmt->fetch()) {
                    $error = 'That email address is already in use.';
                } else {
                    $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, home_airport = ? WHERE user_id = ?');
                    $stmt->execute([$fullName, $email, $airport, $userId]);
                    $success = 'Account information updated successfully!';
                    
                    // Refresh user data
                    $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ?');
                    $stmt->execute([$userId]);
                    $u = $stmt->fetch(); 
                    
                    // Update local variables for display
                    $firstName = $fName;
                    $lastName = $lName;
                }
            } catch (Throwable $e) {
                $error = 'Could not save changes. Please try again.';
            }
        }
    }
    
    // --- HANDLE PASSWORD UPDATE ---
    if (isset($_POST['action']) && $_POST['action'] === 'update_password') {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';
        
        // Note: Assuming your auth system uses password_verify. Adjust if needed.
        if (!password_verify($currentPass, $u['password_hash'])) {
            $error = 'Your current password is incorrect.';
        } elseif ($newPass !== $confirmPass) {
            $error = 'New passwords do not match.';
        } elseif (strlen($newPass) < 8) {
            $error = 'New password must be at least 8 characters.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?');
            $stmt->execute([$newHash, $userId]);
            $success = 'Password updated successfully!';
        }
    }
}

$pageTitle = 'Account Info';
require dirname(__DIR__, 2) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard">
  
  <?php if ($error): ?>
    <div class="stn-alert stn-alert-error"><?= e($error) ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="stn-alert stn-alert-success"><?= e($success) ?></div>
  <?php endif; ?>

  <!-- ACCOUNT INFO PANEL -->
  <div class="stn-panel">
    <!-- Green underline title -->
    <h2 style="font-family: 'DM Sans', sans-serif; border-bottom: 2px solid #0f4d3a; padding-bottom: 10px; margin-bottom: 24px; color: #102f40; font-size: 22px;">Account Info</h2>

    <form method="post" class="stn-form">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="update_info">
      
      <!-- Two-column layout for names -->
      <div class="stn-grid" style="grid-template-columns: 1fr 1fr;">
        <label>First name *
          <input type="text" name="first_name" value="<?= e($firstName) ?>" required>
        </label>
        <label>Last name *
          <input type="text" name="last_name" value="<?= e($lastName) ?>" required>
        </label>
      </div>

      <label>Home airport
        <input type="text" name="home_airport" value="<?= e($u['home_airport'] ?? 'Cebu, Philippines - Cebu Intl (CEB)') ?>">
      </label>

      <label>E-mail *
        <div style="display: flex; align-items: center; gap: 12px;">
          <input type="email" name="email" value="<?= e($u['email']) ?>" required style="flex: 1;">
          <span class="stn-muted" style="font-size: 13px;">(primary)</span>
        </div>
      </label>

      <div>
        <a href="#" style="color: #0077b6; font-size: 13px; font-weight: 600; text-decoration: none;">+ Add an e-mail address</a>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
        <a href="/Cebu/pages/profile.php" class="stn-btn stn-btn-secondary">Cancel</a>
        <button type="submit" class="stn-btn">Save Changes</button>
      </div>
    </form>
  </div>

  <!-- CHANGE PASSWORD PANEL -->
  <div class="stn-panel">
    <h2 style="font-family: 'DM Sans', sans-serif; border-bottom: 2px solid #0f4d3a; padding-bottom: 10px; margin-bottom: 24px; color: #102f40; font-size: 22px;">Change Password</h2>

    <form method="post" class="stn-form">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="update_password">
      
      <label>Current Password
        <input type="password" name="current_password" required>
      </label>
      
      <div class="stn-grid" style="grid-template-columns: 1fr 1fr;">
        <label>New Password
          <input type="password" name="new_password" required minlength="8">
        </label>
        <label>Confirm New Password
          <input type="password" name="confirm_password" required minlength="8">
        </label>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
        <button type="submit" class="stn-btn">Update Password</button>
      </div>
    </form>
  </div>

</section>

<?php require dirname(__DIR__, 2) . '/includes/page-end.php'; ?>