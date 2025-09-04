<?php
// API untuk menerima UID dari device ESP8266
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../app/controllers/ApiUid.php';
$uid = isset($_POST['uid']) ? $_POST['uid'] : null;
if ($uid) {
    $result = ApiUid::simpanUid($uid);
    echo json_encode($result);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No UID']);
}
