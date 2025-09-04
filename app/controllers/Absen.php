<?php
class Absen extends Controller {
    public function index() {
        Auth::require_admin();
        $model = $this->model('AbsenModel');
        $siswa = $model->getSiswaBelumAbsen();
        // Ambil koneksi database dari model agar bisa dipakai di view
        $db = null;
        if (property_exists($model, 'db')) {
            $db = $model->db;
        }
        $message = $_GET['msg'] ?? '';
        $this->view('absen/index', [
            'siswa' => $siswa,
            'message' => $message,
            'db' => $db
        ]);
    }
    public function simpan() {
        Auth::require_admin();
        $db = $this->model('AbsenModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uid = trim($_POST['uid'] ?? '');
            $nisn = trim($_POST['nisn'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $status = trim($_POST['status'] ?? '');
            $alasan = trim($_POST['alasan'] ?? '');
            if ($uid && $status) {
                $msg = $db->absenManual($uid, $status, $alasan, $nisn, $kelas);
            } else {
                $msg = "<div class='alert alert-err' style='margin-top:12px'>Nama dan status wajib diisi.</div>";
            }
            header('Location: ?url=absen&msg=' . urlencode($msg));
            exit;
        }
        header('Location: ?url=absen');
        exit;
    }
}
