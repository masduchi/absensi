<?php
class AbsenModel {
    public $db;
    public function __construct() {
        require_once dirname(__DIR__) . '/core/Database.php';
        $this->db = (new Database())->getConnection();
    }
    // Ambil user yang belum absen hari ini, pakai NISN dan nama saja
    public function getSiswaBelumAbsen() {
        $data = [];
        $today = date('Y-m-d');
        // Filter user yang NISN-nya belum ada di absensi hari ini
        $sql = "SELECT uid, nama, nisn, kelas FROM siswa WHERE nisn NOT IN (SELECT nisn FROM absensi WHERE tanggal = ?) ORDER BY nama ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $today);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
    // Absensi manual: insert uid, nisn, kelas ke kolom masing-masing
    public function absenManual($uid, $status, $alasan, $nisn, $kelas) {
        date_default_timezone_set('Asia/Jakarta');
        if ($nisn === '' || $status === '') {
            return "<div class='alert alert-err' style='margin-top:12px'>Nama dan status wajib diisi.</div>";
        }
        $status = trim($status);
        // Ambil data user by NISN
        $nama = '';
        $stmt = $this->db->prepare("SELECT nama, uid, kelas FROM siswa WHERE nisn = ? LIMIT 1");
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $stmt->bind_result($namaDb, $uidDb, $kelasDb);
        if (!$stmt->fetch()) {
            $stmt->close();
            return "<div class='alert alert-err' style='margin-top:12px'>User tidak ditemukan.</div>";
        }
        $stmt->close();
        // Gunakan data dari database agar konsisten
        $nama = $namaDb;
        $uid = !empty($uidDb) ? $uidDb : '';
        $kelas = $kelasDb;
        $today = date('Y-m-d');
        $now = date('Y-m-d H:i:s');
        // Cek apakah sudah ada absen dengan nisn di tanggal yang sama
        $stmtCek = $this->db->prepare("SELECT id FROM absensi WHERE nisn = ? AND tanggal = ? LIMIT 1");
        $stmtCek->bind_param('ss', $nisn, $today);
        $stmtCek->execute();
        $stmtCek->bind_result($absenId);
        $ada = $stmtCek->fetch();
        $stmtCek->close();
        if ($ada) {
            return "<div class='alert alert-err' style='margin-top:12px'>Sudah ada absen untuk NISN ini di tanggal hari ini.</div>";
        } else {
            // Insert absen baru, pastikan kolom nisn dan kelas juga diisi
            $stmtIns = $this->db->prepare("INSERT INTO absensi (uid, nisn, kelas, nama, tanggal, status_datang, waktu_datang, alasan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmtIns->bind_param('ssssssss', $uid, $nisn, $kelas, $nama, $today, $status, $now, $alasan);
            $ok = $stmtIns->execute();
            $stmtIns->close();
        }
        if ($ok) {
            return "<div class='alert alert-ok' style='margin-top:12px'>Absensi berhasil disimpan.</div>";
        } else {
            return "<div class='alert alert-err' style='margin-top:12px'>Gagal menyimpan absensi.</div>";
        }
    }
}
?>
