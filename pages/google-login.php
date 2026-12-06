
<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

function google_response(bool $success, string $message, string $redirect = ''): never {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'redirect' => $redirect
    ]);
    exit;
}

// Accept POST requests only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    google_response(false, 'Invalid request method.');
}

// Verify the session CSRF token.
if (!hash_equals(
    $_SESSION['csrf_token'] ?? '',
    $_POST['csrf_token'] ?? ''
)) {
    http_response_code(419);
    google_response(false, 'Your session expired. Please refresh the page.');
}

// Check the Google Client ID.
if (!defined('GOOGLE_CLIENT_ID') || GOOGLE_CLIENT_ID === '') {
    http_response_code(500);
    google_response(false, 'Google Sign-In is not configured.');
}

$credential = $_POST['credential'] ?? '';

if ($credential === '' || strlen($credential) > 10000) {
    http_response_code(400);
    google_response(false, 'Missing or invalid Google credential.');
}

// Verify the credential directly with Google.
$ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential));

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $status !== 200) {
    http_response_code(401);
    google_response(false, 'Google could not verify your account. Please try again.');
}

$google = json_decode($response, true);

if (!is_array($google)) {
    http_response_code(401);
    google_response(false, 'Invalid Google response.');
}

// Validate important Google token claims.
$issuer = $google['iss'] ?? '';
$audience = $google['aud'] ?? '';
$expires = (int)($google['exp'] ?? 0);
$emailVerified = ($google['email_verified'] ?? '') === 'true';

if (
    !in_array($issuer, ['accounts.google.com', 'https://accounts.google.com'], true) ||
    !hash_equals(GOOGLE_CLIENT_ID, $audience) ||
    $expires <= time() ||
    !$emailVerified ||
    empty($google['sub']) ||
    empty($google['email'])
) {
    http_response_code(401);
    google_response(false, 'Your Google account could not be verified.');
}

$googleSub = $google['sub'];
$email = strtolower(trim($google['email']));
$name = trim($google['name'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    http_response_code(400);
    google_response(false, 'Google returned an invalid email address.');
}

if ($name === '') {
    $name = explode('@', $email)[0];
}

$name = mb_substr($name, 0, 120);

try {
    // First, look for an account already linked to this Google identity.
    $q = $pdo->prepare(
        'SELECT user_id, username, email, full_name, role, is_active
         FROM users WHERE google_sub = ? LIMIT 1'
    );
    $q->execute([$googleSub]);
    $user = $q->fetch();

    if ($user) {
        if ((int)$user['is_active'] !== 1) {
            google_response(false, 'This account is inactive. Please contact the administrator.');
        }

        login_user($user);

        google_response(
            true,
            'Google login successful.',
            '/Cebu/index.php'
        );
    }

    // Do not automatically link a Google account to an existing
    // email/password account.
    $q = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
    $q->execute([$email]);

    if ($q->fetch()) {
        google_response(
            false,
            'An account already uses this email. Please log in using your existing password first.'
        );
    }

    // Generate a unique username.
    $base = strtolower(explode('@', $email)[0]);
    $base = preg_replace('/[^a-z0-9_.-]/', '', $base);
    $base = substr($base, 0, 30);

    if ($base === '') {
        $base = 'googleuser';
    }

    do {
        $username = $base . '_' . bin2hex(random_bytes(4));

        $q = $pdo->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
        $q->execute([$username]);

    } while ($q->fetch());

    // The user will use Google to sign in, so generate a random
    // password hash to satisfy the existing database requirement.
    $randomPassword = bin2hex(random_bytes(32));
    $passwordHash = password_hash($randomPassword, PASSWORD_DEFAULT);

    $q = $pdo->prepare(
        'INSERT INTO users
         (username, email, google_sub, password_hash, full_name, role, is_active)
         VALUES (?, ?, ?, ?, ?, ?, 1)'
    );

    $q->execute([
        $username,
        $email,
        $googleSub,
        $passwordHash,
        $name,
        'tourist'
    ]);

    $newUser = [
        'user_id' => $pdo->lastInsertId(),
        'username' => $username,
        'email' => $email,
        'full_name' => $name,
        'role' => 'tourist'
    ];

    login_user($newUser);

    google_response(
        true,
        'Your Google account has been created successfully.',
        '/Cebu/index.php'
    );

} catch (PDOException $e) {
    error_log('Google login database error: ' . $e->getMessage());

    http_response_code(500);
    google_response(false, 'A database error occurred. Please try again.');
}
