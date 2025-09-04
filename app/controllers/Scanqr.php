<?php
require_once __DIR__ . '/../models/ApiAbsenModel.php';

class Scanqr extends Controller
{
    public function index()
    {
        $this->view('scanqr/index');
    }

    public function proses()
    {
        // Ambil NISN dari POST JSON
        $input = json_decode(file_get_contents('php://input'), true);
        $nisn = isset($input['nisn']) ? $input['nisn'] : '';
        if (!$nisn) {
            header('Content-Type: application/json');
            echo json_encode(["status" => "fail", "msg" => "NISN tidak ditemukan pada QR"]);
            exit;
        }
        // Cari UID berdasarkan NISN
        $db = (new ApiAbsenModel())->getDb();
        $stmt = $db->prepare('SELECT uid FROM siswa WHERE nisn = ? LIMIT 1');
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $stmt->bind_result($uid);
        if ($stmt->fetch() && $uid) {
            $stmt->close();
            // Proses absen seperti API
            $api = new ApiAbsenModel();
            $api->prosesAbsen($uid);
        } else {
            $stmt->close();
            header('Content-Type: application/json');
            echo json_encode(["status" => "fail", "msg" => "NISN tidak terdaftar"]);
            exit;
        }
    }
}
