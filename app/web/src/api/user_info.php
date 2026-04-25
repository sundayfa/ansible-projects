<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/logger.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$u = current_user();
app_log('api.user_info', [
    'qs_id'    => $_GET['id'] ?? null,
    'logged_in' => $u ? $u['username'] : null,
]);

if (!$u) {
    http_response_code(401);
    echo json_encode(['error' => 'not authenticated']);
    exit;
}

// Session-scoped response. The 'id' query parameter is accepted for API
// compatibility but has no effect on the returned record.
echo json_encode([
    'id'       => (int)$u['id'],
    'username' => $u['username'],
    'role'     => $u['role'],
    'bio'      => $u['bio'] ?? null,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
