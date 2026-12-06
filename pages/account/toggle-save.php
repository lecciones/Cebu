<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
header('Content-Type: application/json; charset=utf-8');
if (!current_user()) { http_response_code(401); echo json_encode(['ok'=>false,'message'=>'Please log in to save destinations.','login_url'=>'/Cebu/pages/login.php']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'message'=>'Method not allowed.']); exit; }
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) { http_response_code(419); echo json_encode(['ok'=>false,'message'=>'Your session expired. Refresh the page and try again.']); exit; }
$id = filter_input(INPUT_POST, 'destination_id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Invalid destination.']); exit; }
try {
    $check = $pdo->prepare('SELECT destination_id FROM destinations WHERE destination_id = ?'); $check->execute([$id]);
    if (!$check->fetchColumn()) { http_response_code(404); echo json_encode(['ok'=>false,'message'=>'Destination not found.']); exit; }
    $userId = (int)current_user()['user_id'];
    $find = $pdo->prepare('SELECT 1 FROM saved_destinations WHERE user_id = ? AND destination_id = ?'); $find->execute([$userId,$id]);
    if ($find->fetchColumn()) {
        $delete = $pdo->prepare('DELETE FROM saved_destinations WHERE user_id = ? AND destination_id = ?'); $delete->execute([$userId,$id]);
        echo json_encode(['ok'=>true,'saved'=>false,'message'=>'Removed from Your Saves.']);
    } else {
        $insert = $pdo->prepare('INSERT IGNORE INTO saved_destinations (user_id,destination_id) VALUES (?,?)'); $insert->execute([$userId,$id]);
        echo json_encode(['ok'=>true,'saved'=>true,'message'=>'Destination added to Your Saves.']);
    }
} catch (PDOException $e) {
    error_log('Destination save failed: '.$e->getMessage()); http_response_code(503);
    echo json_encode(['ok'=>false,'message'=>'Saving is not available yet. Please install the account-pages database migration.']);
}
