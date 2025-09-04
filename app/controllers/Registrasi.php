<?php
class Registrasi extends Controller
{
    public function __construct() {
        Auth::require_admin();
    }
    public function index()
    {
        $db = $this->model('RegistrasiModel');
        $siswa = $db->getSiswa();
        $message = $_GET['msg'] ?? '';
        $this->view('registrasi/index', ['siswa' => $siswa, 'message' => $message]);
    }

    public function simpan()
    {
        $db = $this->model('RegistrasiModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uid  = isset($_POST['uid']) ? trim($_POST['uid']) : '';
            $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
            $msg = $db->registerCard($uid, $nama);
            header('Location: ?url=registrasi&msg=' . urlencode($msg));
            exit;
        }
        header('Location: ?url=registrasi');
        exit;
    }
}
