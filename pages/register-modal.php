<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

function register_modal_reply(bool $success, string $message, string $redirect = '', int $status = 200): never {
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message, 'redirect' => $redirect]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    register_modal_reply(false, 'Invalid request method.', '', 405);
}
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    register_modal_reply(false, 'Your session expired. Refresh the page and try again.', '', 419);
}
if (current_user()) {
    register_modal_reply(true, 'You are already signed in.', '/Cebu/index.php');
}

$name = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';

if ($name === '' || mb_strlen($name) > 120) {
    register_modal_reply(false, 'Enter your full name (up to 120 characters).', '', 422);
}
if (!preg_match('/^[A-Za-z0-9_.-]{3,40}$/', $username)) {
    register_modal_reply(false, 'Username must be 3–40 characters and use letters, numbers, dots, dashes, or underscores.', '', 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    register_modal_reply(false, 'Enter a valid email address.', '', 422);
}
if (strlen($password) < 8) {
    register_modal_reply(false, 'Your password must be at least 8 characters.', '', 422);
}
if ($password !== $passwordConfirm) {
    register_modal_reply(false, 'Your passwords do not match.', '', 422);
}

try {
    $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $check->execute([$email, $username]);
    if ($check->fetch()) {
        register_modal_reply(false, 'That email address or username is already registered. Try signing in instead.', '', 409);
    }

    $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)');
    $insert->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $name]);

    $user = [
        'user_id' => (int)$pdo->lastInsertId(),
        'username' => $username,
        'email' => $email,
        'full_name' => $name,
        'role' => 'tourist'
    ];
    login_user($user);
    register_modal_reply(true, 'Your account has been created.', '/Cebu/index.php');
} catch (PDOException $e) {
    error_log('STN modal registration failed: ' . $e->getMessage());
    if ($e->getCode() === '23000') {
        register_modal_reply(false, 'That email address or username is already registered.', '', 409);
    }
    register_modal_reply(false, 'We could not create your account right now. Please try again.', '', 500);
}
