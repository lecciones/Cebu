<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
header('Content-Type: application/json; charset=utf-8');

function forgot_reply(bool $success, string $message, int $status = 200): never {
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') forgot_reply(false, 'Invalid request method.', 405);
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    forgot_reply(false, 'Your session expired. Refresh the page and try again.', 419);
}
$action = $_POST['action'] ?? '';
$email = strtolower(trim($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    forgot_reply(false, 'Enter a valid email address.', 422);
}

try {
    if ($action === 'request') {
        // A short session-level throttle protects the mail endpoint from repeated clicks.
        $lastRequest = (int)($_SESSION['pw_reset_last_request'] ?? 0);
        if (time() - $lastRequest < 30) {
            forgot_reply(true, 'If that email is registered, a verification code has been sent. Please wait before requesting another code.');
        }
        $_SESSION['pw_reset_last_request'] = time();

        $q = $pdo->prepare('SELECT user_id, full_name FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $q->execute([$email]);
        $user = $q->fetch();
        if (!$user) {
            // Do not reveal whether an email address is registered.
            forgot_reply(true, 'If that email is registered, a verification code has been sent.');
        }

        $code = (string)random_int(100000, 999999);
        $codeHash = password_hash($code, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', time() + 600);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['user_id']]);
        $insert = $pdo->prepare('INSERT INTO password_resets (user_id, code_hash, expires_at, attempts, created_at) VALUES (?, ?, ?, 0, NOW())');
        $insert->execute([$user['user_id'], $codeHash, $expiresAt]);

        try {
            require_once dirname(__DIR__) . '/includes/send-reset-email.php';
            send_password_reset_code($email, (string)$user['full_name'], $code);
        } catch (Throwable $mailError) {
            error_log('STN password reset email failed: ' . $mailError->getMessage());
            $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['user_id']]);
            forgot_reply(false, 'We could not send the verification email. Please check the Gmail SMTP setup and try again.', 503);
        }
        forgot_reply(true, 'If that email is registered, a 6-digit verification code has been sent. Check your inbox and spam folder.');
    }

    if ($action === 'verify') {
        $code = trim($_POST['code'] ?? '');
        if (!preg_match('/^[0-9]{6}$/', $code)) forgot_reply(false, 'Enter the 6-digit verification code.', 422);
        $q = $pdo->prepare('SELECT pr.reset_id, pr.user_id, pr.code_hash, pr.expires_at, pr.attempts FROM password_resets pr INNER JOIN users u ON u.user_id = pr.user_id WHERE u.email = ? AND u.is_active = 1 LIMIT 1');
        $q->execute([$email]);
        $reset = $q->fetch();
        if (!$reset || strtotime($reset['expires_at']) < time() || (int)$reset['attempts'] >= 5 || !password_verify($code, $reset['code_hash'])) {
            if ($reset) $pdo->prepare('UPDATE password_resets SET attempts = attempts + 1 WHERE reset_id = ?')->execute([$reset['reset_id']]);
            forgot_reply(false, 'The code is invalid or expired. Request a new code and try again.', 422);
        }
        $pdo->prepare('UPDATE password_resets SET verified_at = NOW() WHERE reset_id = ?')->execute([$reset['reset_id']]);
        $_SESSION['pw_reset_verified_email'] = $email;
        $_SESSION['pw_reset_verified_at'] = time();
        forgot_reply(true, 'Your email has been verified.');
    }

    if ($action === 'reset') {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        if (strlen($password) < 8) forgot_reply(false, 'Your new password must be at least 8 characters.', 422);
        if ($password !== $confirm) forgot_reply(false, 'Your passwords do not match.', 422);
        if (($_SESSION['pw_reset_verified_email'] ?? '') !== $email || time() - (int)($_SESSION['pw_reset_verified_at'] ?? 0) > 600) {
            forgot_reply(false, 'Please verify your email again before changing your password.', 403);
        }
        $q = $pdo->prepare('SELECT pr.reset_id, pr.user_id FROM password_resets pr INNER JOIN users u ON u.user_id = pr.user_id WHERE u.email = ? AND pr.verified_at IS NOT NULL AND pr.expires_at >= NOW() LIMIT 1');
        $q->execute([$email]);
        $reset = $q->fetch();
        if (!$reset) forgot_reply(false, 'Your verification has expired. Request a new code.', 403);
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $reset['user_id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$reset['user_id']]);
        $pdo->commit();
        unset($_SESSION['pw_reset_verified_email'], $_SESSION['pw_reset_verified_at'], $_SESSION['pw_reset_last_request']);
        forgot_reply(true, 'Your password has been updated successfully.');
    }
    forgot_reply(false, 'Unknown password reset action.', 400);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('STN password reset database error: ' . $e->getMessage());
    forgot_reply(false, 'A database error occurred. Please try again later.', 500);
}
