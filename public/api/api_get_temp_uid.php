<?php
// API untuk mengambil UID terakhir dari temp_uid (untuk frontend registrasi)
header('Content-Type: text/plain');
require_once __DIR__ . '/../../app/controllers/ApiGetTempUid.php';
echo ApiGetTempUid::getLastUid();
