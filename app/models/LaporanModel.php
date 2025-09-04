<?php
class LaporanModel
{

    // Mengembalikan koneksi database (untuk kebutuhan khusus di controller)
    public function getDb()
    {
        return $this->db;
    }

    // Mengambil seluruh data absensi untuk keperluan export
    public function getAll()
    {
        $data = [];
        $sql = "SELECT uid, nama, waktu, status FROM absensi ORDER BY waktu DESC";
        $result = $this->db->query($sql);
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
    private $db;
    public function __construct()
    {
        // Use core Database class (MVC)
    require_once dirname(__DIR__) . '/core/Database.php';
    $this->db = (new Database())->getConnection();
    }
    public function getSiswa()
    {
        $data = [];
        $sql = "SELECT uid, nama FROM siswa ORDER BY nama ASC";
        $result = $this->db->query($sql);
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getLaporan($tanggal, $uidFilter = '')
    {
        $data = [];
        if ($uidFilter !== '') {
            $stmt = $this->db->prepare("SELECT uid, nama, status_datang, waktu_datang, status_pulang, waktu_pulang, alasan FROM absensi WHERE uid = ? AND tanggal = ? LIMIT 1");
            $stmt->bind_param('ss', $uidFilter, $tanggal);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $data[] = [
                    'uid' => $row['uid'],
                    'nama' => $row['nama'],
                    'datang_waktu' => $row['waktu_datang'],
                    'datang_status' => $row['status_datang'],
                    'pulang_waktu' => $row['waktu_pulang'],
                    'pulang_status' => $row['status_pulang'],
                    'alasan' => $row['alasan'],
                ];
            }
            $stmt->close();
        } else {
            $stmt = $this->db->prepare("SELECT uid, nama, status_datang, waktu_datang, status_pulang, waktu_pulang, alasan FROM absensi WHERE tanggal = ? ORDER BY nama ASC");
            $stmt->bind_param('s', $tanggal);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $data[] = [
                    'uid' => $row['uid'],
                    'nama' => $row['nama'],
                    'datang_waktu' => $row['waktu_datang'],
                    'datang_status' => $row['status_datang'],
                    'pulang_waktu' => $row['waktu_pulang'],
                    'pulang_status' => $row['status_pulang'],
                    'alasan' => $row['alasan'],
                ];
            }
            $stmt->close();
        }
        return $data;
    }
}
