<?php
require __DIR__ . '/_auth.php';
header('Content-Type: application/json; charset=utf-8');
if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Nicht eingeloggt.']);
    exit;
}
require __DIR__ . '/_upload.php';
$type = $_POST['type'] ?? '';
echo json_encode(handle_media_upload($type), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
