<?php
class Admin extends Controller {
    public function dashboard() {
        // Pastikan koneksi database tersedia
    require_once __DIR__ . '/../core/database.php';
    // Inisialisasi koneksi database
    $db = new Database();
    $conn = $db->getConnection();
        $totalTerlambatHariIni = 0;
        // Hitung siswa terlambat hari ini
        $today = date('Y-m-d');
        $absenTanggalField = 'tanggal';
        $res4 = $conn->query("SHOW COLUMNS FROM absensi LIKE 'tanggal'");
        if (!$res4 || $res4->num_rows == 0) {
            $absenTanggalField = 'created_at';
        }
        $res4 = $conn->query("SELECT COUNT(DISTINCT nisn) as total FROM absensi WHERE DATE($absenTanggalField) = '$today' AND status_datang = 'Terlambat'");
        if ($res4 && ($row4 = $res4->fetch_assoc())) {
            $totalTerlambatHariIni = $row4['total'];
        }
        Auth::require_admin();
        require_once __DIR__ . '/../core/Database.php';
        $db = new Database();
        $conn = $db->getConnection();
    $totalPengguna = 0;
    $totalRegistrasi = 0;
    $totalHadirHariIni = 0;
        $res = $conn->query('SELECT COUNT(*) as total FROM siswa');
        if ($res && ($row = $res->fetch_assoc())) {
            $totalPengguna = $row['total'];
        }
        $res2 = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE uid IS NOT NULL AND uid != ''");
        if ($res2 && ($row2 = $res2->fetch_assoc())) {
            $totalRegistrasi = $row2['total'];
        }
        // Hitung siswa yang hadir hari ini
        $today = date('Y-m-d');
        // Ganti 'waktu' dengan kolom tanggal yang benar, misal 'tanggal' atau 'created_at'
        $absenTanggalField = 'tanggal';
        $res3 = $conn->query("SHOW COLUMNS FROM absensi LIKE 'tanggal'");
        if (!$res3 || $res3->num_rows == 0) {
            $absenTanggalField = 'created_at';
        }
        $res3 = $conn->query("SELECT COUNT(DISTINCT nisn) as total FROM absensi WHERE DATE($absenTanggalField) = '$today' AND status_datang = 'Hadir' OR status_datang = 'datang' OR status_datang = 'terlambat'");
        if ($res3 && ($row3 = $res3->fetch_assoc())) {
            $totalHadirHariIni = $row3['total'];
        }
        // Ambil 10 aktivitas absen terbaru (datang & pulang)
        $aktivitas = [];
        $resAkt = $conn->query('SELECT nama, waktu_datang AS waktu, status_datang AS status, tanggal FROM absensi WHERE waktu_datang IS NOT NULL
            UNION ALL
            SELECT nama, waktu_pulang AS waktu, status_pulang AS status, tanggal FROM absensi WHERE waktu_pulang IS NOT NULL
            ORDER BY waktu DESC LIMIT 10');
        if ($resAkt) {
            while ($row = $resAkt->fetch_assoc()) {
                $aktivitas[] = $row;
            }
            $resAkt->close();
        }
        $this->view('admin/dashboard', [
            'totalPengguna' => $totalPengguna,
            'totalRegistrasi' => $totalRegistrasi,
            'totalHadirHariIni' => $totalHadirHariIni,
            'totalTerlambatHariIni' => $totalTerlambatHariIni,
            'aktivitas' => $aktivitas
        ]);
    }

    // Default method to prevent error if called without method
    public function index() {
        $this->dashboard();
    }
}

