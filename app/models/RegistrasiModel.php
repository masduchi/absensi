<?php
class RegistrasiModel
{
    private $db;
    public function __construct()
    {
        require_once dirname(__DIR__) . '/core/Database.php';
        $this->db = (new Database())->getConnection();
    }
    public function getSiswa()
    {
        $data = [];
        $sql = "SELECT nama, uid, nisn, kelas FROM siswa ORDER BY nama ASC";
        $result = $this->db->query($sql);
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    public function registerCard($uid, $nama)
    {
        if ($uid === '' || $nama === '') {
            return "<div class='alert alert-err' style='margin-top:12px'>UID dan Nama wajib diisi.</div>";
        }
        // Cegah UID ganda dipakai user lain
        $stmtCek = $this->db->prepare("SELECT nama FROM siswa WHERE uid = ? AND nama <> ? LIMIT 1");
        $stmtCek->bind_param("ss", $uid, $nama);
        $stmtCek->execute();
        $stmtCek->store_result();
        if ($stmtCek->num_rows > 0) {
            $stmtCek->close();
            return "<div class='alert alert-err' style='margin-top:12px'>UID sudah digunakan oleh pengguna lain.</div>";
        }
        $stmtCek->close();
        // Update UID untuk nama yang dipilih
        $stmt = $this->db->prepare("UPDATE siswa SET uid = ? WHERE nama = ?");
        $stmt->bind_param("ss", $uid, $nama);
        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            // hapus UID sementara
            $this->db->query("DELETE FROM temp_uid");
            $stmt->close();
            return "<div class='alert alert-ok' style='margin-top:12px'>Kartu berhasil diregistrasikan untuk ".htmlspecialchars($nama)."</div>";
        } else {
            $stmt->close();
            return "<div class='alert alert-err' style='margin-top:12px'>Gagal menyimpan perubahan.</div>";
        }
    }
}
