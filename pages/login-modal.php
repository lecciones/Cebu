<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';
header('Content-Type: application/json; charset=utf-8');
function modal_login_reply(bool $success, string $message, string $redirect = ''): never {
    echo json_encode(['success'=>$success,'message'=>$message,'redirect'=>$redirect]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); modal_login_reply(false, 'Invalid request method.'); }
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) { http_response_code(419); modal_login_reply(false, 'Your session expired. Refresh the page and try again.'); }
$identity = trim($_POST['identity'] ?? '');
$password = $_POST['password'] ?? '';
if ($identity === '' || $password === '') { http_response_code(422); modal_login_reply(false, 'Enter your email or username and password.'); }
$q = $pdo->prepare('SELECT user_id, username, email, password_hash, full_name, role, is_active FROM users WHERE email = ? OR username = ? LIMIT 1');
$q->execute([$identity, $identity]);
$user = $q->fetch();
if (!$user || (int)$user['is_active'] !== 1 || !password_verify($password, $user['password_hash'])) {
    http_response_code(401); modal_login_reply(false, 'The email/username or password is incorrect, or the account is inactive.');
}
login_user($user);
modal_login_reply(true, 'Signed in successfully.', '/Cebu/index.php');
