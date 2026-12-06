<?php
require_once __DIR__ . '/bootstrap.php';
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) {
        flash('error', 'Please log in to continue.');
        redirect_to('/Cebu/index.php?signin=1');
    }
}
function require_admin(): void {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403); exit('Administrator access is required.');
    }
}
function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id'=>(int)$user['user_id'],
        'username'=>$user['username'],
        'full_name'=>$user['full_name'],
        'email'=>$user['email'],
        'role'=>$user['role']
    ];
}
