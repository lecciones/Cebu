<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();

$u = current_user();
$userId = (int)$u['user_id'];

// Fetch messages
$messages = [];
try {
    $checkTable = $pdo->query("SHOW TABLES LIKE 'user_messages'");
    if ($checkTable->rowCount() > 0) {
        $stmt = $pdo->prepare('SELECT id, subject, message, is_read, created_at FROM user_messages WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        $messages = $stmt->fetchAll();
    }
} catch (Throwable $e) { /* Ignore */ }

$pageTitle = 'Inbox';
require dirname(__DIR__, 2) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard" style="max-width: 100%; padding-top: 20px;">
  
  <!-- The Inbox Panel (Full Width) -->
  <div style="background: #fff; border: 1px solid #e3ebf0; border-radius: 8px; box-shadow: 0 4px 12px rgba(16,47,64,.04); overflow: hidden;">
    
    <!-- Header -->
    <div style="text-align: center; padding: 24px 0 20px; border-bottom: 1px solid #edf1f3;">
      <h1 style="margin: 0; font-size: 22px; font-weight: 700; color: #102f40; font-family: 'DM Sans', sans-serif;">Inbox</h1>
    </div>

    <!-- Toolbar -->
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 24px; border-bottom: 1px solid #edf1f3;">
      
      <!-- Filters -->
      <div style="display: flex; align-items: center; gap: 20px;">
        <span style="font-size: 13px; color: #64748b; font-family: 'DM Sans', sans-serif;">Sort by:</span>
        
        <!-- Active Tab (Newest) -->
        <button style="background: transparent; border: none; padding: 16px 0; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 700; color: #102f40; cursor: pointer; border-bottom: 3px solid #102f40; margin-bottom: -1px;">
          Newest
        </button>
        
        <!-- Inactive Tab (Unread) -->
        <button style="background: transparent; border: none; padding: 16px 0; font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 600; color: #64748b; cursor: pointer;">
          Unread
        </button>
      </div>

      <!-- Archive Link ONLY (No Settings or FAQs) -->
      <div>
        <a href="#" style="font-size: 14px; color: #0077b6; text-decoration: none; font-family: 'DM Sans', sans-serif; font-weight: 500;">Archive</a>
      </div>
    </div>

    <!-- Body -->
    <div style="min-height: 350px; padding: 40px 20px; display: flex; justify-content: center;">
      <?php if (empty($messages)): ?>
        
        <!-- Empty State -->
        <p style="color: #475569; font-size: 15px; font-family: 'DM Sans', sans-serif; margin-top: 40px;">
          No alerts or messages at this time
        </p>

      <?php else: ?>
        
        <!-- Message List -->
        <div style="width: 100%; max-width: 900px; display: flex; flex-direction: column;">
          <?php foreach ($messages as $msg): 
            $unreadStyle = !$msg['is_read'] ? 'background: #f0fdf4;' : '';
          ?>
            <div style="display: flex; justify-content: space-between; padding: 16px; border-bottom: 1px solid #edf1f3; <?= $unreadStyle ?>">
              <div style="font-family: 'DM Sans', sans-serif;">
                <strong style="display: block; font-size: 15px; color: #102f40; margin-bottom: 4px;"><?= e($msg['subject']) ?></strong>
                <p style="margin: 0; font-size: 14px; color: #64748b; line-height: 1.4;"><?= e(substr($msg['message'], 0, 100)) ?>...</p>
              </div>
              <div style="font-size: 12px; color: #94a3b8; font-family: 'DM Sans', sans-serif; white-space: nowrap; margin-left: 20px;">
                <?= date('M j, Y', strtotime($msg['created_at'])) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      <?php endif; ?>
    </div>

  </div>

</section>

<?php require dirname(__DIR__, 2) . '/includes/page-end.php'; ?>