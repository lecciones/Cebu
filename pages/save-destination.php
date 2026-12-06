<?php
require_once dirname(__DIR__) . '/includes/auth.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'error'=>'Method not allowed.']); exit; }
$user = current_user();
if (!$user) { echo json_encode(['success'=>false,'login_required'=>true]); exit; }
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$token = (string)($input['csrf_token'] ?? '');
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) { http_response_code(419); echo json_encode(['success'=>false,'error'=>'Your session expired. Refresh the page and try again.']); exit; }
$slug = trim((string)($input['slug'] ?? ''));
if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) { http_response_code(400); echo json_encode(['success'=>false,'error'=>'Invalid destination.']); exit; }
require_once dirname(__DIR__) . '/includes/db.php';
try {
  $find = $pdo->prepare('SELECT destination_id FROM destinations WHERE slug = ? LIMIT 1');
  $find->execute([$slug]);
  $destinationId = $find->fetchColumn();
  if (!$destinationId) { http_response_code(404); echo json_encode(['success'=>false,'error'=>'Destination was not found in the database.']); exit; }
  $check = $pdo->prepare('SELECT 1 FROM saved_destinations WHERE user_id = ? AND destination_id = ?');
  $check->execute([$user['user_id'], $destinationId]);
  $saved = (bool)$check->fetchColumn();
  if ($saved) {
    $remove = $pdo->prepare('DELETE FROM saved_destinations WHERE user_id = ? AND destination_id = ?');
    $remove->execute([$user['user_id'], $destinationId]);
    $saved = false;
  } else {
    $add = $pdo->prepare('INSERT IGNORE INTO saved_destinations (user_id, destination_id) VALUES (?, ?)');
    $add->execute([$user['user_id'], $destinationId]);
    $saved = true;
  }
  echo json_encode(['success'=>true,'saved'=>$saved]);
} catch (Throwable $e) {
  error_log('Destination save toggle failed: ' . $e->getMessage());
  http_response_code(500); echo json_encode(['success'=>false,'error'=>'Saving is unavailable. Check that the saved destinations migration has been applied.']);
}
