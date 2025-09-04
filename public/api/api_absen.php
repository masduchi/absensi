<?php
// API absen untuk ESP8266 - proses tap kartu dan simpan status datang/pulang/terlambat/pulang lebih awal
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/../../app/controllers/ApiAbsen.php';
$uid = isset($_POST['uid']) ? trim($_POST['uid']) : (isset($_GET['uid']) ? trim($_GET['uid']) : '');
if ($uid === '') {
    echo json_encode(["status" => "fail", "msg" => "UID tidak diterima"]);
    exit;
}
$result = ApiAbsen::prosesAbsen($uid);
echo json_encode($result);
exit;
