<?php
class ApiAbsenModel {
    // Kirim pesan WhatsApp via API eksternal
    private function sendWaMessage($number, $message) {
        // Ambil URL WA dari settings
        $db = $this->db;
        $url = $this->get_setting($db, 'wa_url', 'http://wa.smalista.sch.id/send-message');
        $data = [
            'number' => $number,
            'message' => $message
        ];
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'timeout' => 5
            ]
        ];
        $context  = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        if ($result === FALSE) {
            $error = error_get_last();
            file_put_contents(__DIR__.'/wa_error.log', date('Y-m-d H:i:s')." [API] Gagal kirim ke $number: ".print_r($error, true)."\n", FILE_APPEND);
        } else {
            file_put_contents(__DIR__.'/wa_error.log', date('Y-m-d H:i:s')." [API] Sukses kirim ke $number: ".$result."\n", FILE_APPEND);
        }
    }
    private $db;
    public function __construct() {
        require_once __DIR__ . '/../core/Database.php';
        $this->db = (new Database())->getConnection();
    }
    public function prosesAbsen($uid) {
        // Set header agar response selalu JSON
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }
        date_default_timezone_set('Asia/Jakarta');
        $db = $this->db;
        // Helper: cek tabel settings
        $hasSettings = $this->table_exists($db, 'settings');
        $SHIFT_START       = $hasSettings ? $this->get_setting($db, 'shift_start', '08:00:00') : '08:00:00';
        $SHIFT_END         = $hasSettings ? $this->get_setting($db, 'shift_end', '17:00:00') : '17:00:00';
        $TOL_MIN           = (int)($hasSettings ? $this->get_setting($db, 'tol_min', '5') : '5');
        $MAX_LATE_TIME     = $hasSettings ? $this->get_setting($db, 'max_late_time', '08:00:00') : '08:00:00';
        $EARLIEST_OUT_TIME = $hasSettings ? $this->get_setting($db, 'earliest_out_time', '15:00:00') : '15:00:00';

        // Pastikan kolom 'status' ada pada tabel absensi (opsional, legacy)
        $colCheck = $db->query("SHOW COLUMNS FROM absensi LIKE 'status'");
        if ($colCheck && $colCheck->num_rows === 0) {
            $db->query("ALTER TABLE absensi ADD COLUMN status VARCHAR(30) NULL AFTER nama");
        }
        if ($colCheck) { $colCheck->close(); }

        if ($uid === '') {
            echo json_encode(["status" => "fail", "msg" => "UID tidak diterima"]);
            exit;
        }

        $stmtUser = $db->prepare("SELECT nama, nomor_hp, kelas FROM siswa WHERE uid = ? LIMIT 1");
        $stmtUser->bind_param("s", $uid);
        $stmtUser->execute();
        $stmtUser->store_result();
        $nama = '';
        $nomor_hp = '';
        $kelas = '';
        if ($stmtUser->num_rows > 0) {
            $stmtUser->bind_result($nama, $nomor_hp, $kelas);
            $stmtUser->fetch();
            $stmtUser->close();
            // Ambil template pesan WA dari settings
            $wa_msg_datang = $this->get_setting($db, 'wa_msg_datang', 'Terima kasih {nama}, Anda telah absen datang pada {waktu}.');
            $wa_msg_pulang = $this->get_setting($db, 'wa_msg_pulang', 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.');
            // Pastikan nomor HP format 08xxxxxxxxxx
            $nomor_hp = preg_replace('/[^0-9]/', '', $nomor_hp);
            if (substr($nomor_hp, 0, 2) !== '08') {
                $nomor_hp = '';
            }

            $today = date('Y-m-d');
            $now   = date('H:i:00');
            $tolSeconds = $TOL_MIN * 60;
            $nowTs   = strtotime($today.' '.$now);
            $startTs = strtotime($today.' '.$SHIFT_START) + $tolSeconds;
            $endTs   = strtotime($today.' '.$SHIFT_END) - $tolSeconds;
            $lateMaxTs = strtotime($today.' '.$MAX_LATE_TIME);
            $earliestOutTs = strtotime($today.' '.$EARLIEST_OUT_TIME);

            // Cek apakah sudah ada baris absensi hari ini untuk user ini
            $stmtCek = $db->prepare("SELECT id FROM absensi WHERE uid = ? AND tanggal = ? LIMIT 1");
            $stmtCek->bind_param("ss", $uid, $today);
            $stmtCek->execute();
            $stmtCek->bind_result($absenId);
            $ada = $stmtCek->fetch();
            $stmtCek->close();

            if ($nowTs <= $lateMaxTs) {
                $statusAbs = ($nowTs > $startTs) ? 'terlambat' : 'datang';
                if ($ada) {
                    // Update status_datang dan waktu_datang
                    $stmtUp = $db->prepare("UPDATE absensi SET status_datang = ?, waktu_datang = NOW(), nama = ? WHERE id = ?");
                    $stmtUp->bind_param("ssi", $statusAbs, $nama, $absenId);
                    $ok = $stmtUp->execute();
                    $stmtUp->close();
                    $mode = 'update';
                } else {
                    // Insert baris baru
                    $stmtIns = $db->prepare("INSERT INTO absensi (uid, nama, tanggal, status_datang, waktu_datang) VALUES (?, ?, ?, ?, NOW())");
                    $stmtIns->bind_param("ssss", $uid, $nama, $today, $statusAbs);
                    $ok = $stmtIns->execute();
                    $stmtIns->close();
                    $mode = 'insert';
                }
                // Kirim WA jika absensi datang (statusAbs === 'datang')
                if ($statusAbs === 'datang' && $nomor_hp) {
                    $msg_datang = str_replace(['{nama}','{waktu}','{kelas}'], [$nama, date('H:i'), $kelas], $wa_msg_datang);
                    $this->sendWaMessage($nomor_hp, $msg_datang);
                }
                echo json_encode($ok
                    ? ["status" => "ok", "nama" => $nama, "event" => $statusAbs, "mode" => $mode]
                    : ["status" => "fail", "msg" => "Gagal menyimpan absensi"]);
                exit;
            } elseif ($nowTs < $earliestOutTs) {
                echo json_encode(["status" => "fail", "msg" => "Absen tidak diterima di jam kerja (".$MAX_LATE_TIME." - ".$EARLIEST_OUT_TIME.")", "nama" => $nama]);
                exit;
            } else {
                $statusAbs = ($nowTs < $endTs) ? 'pulang lebih awal' : 'pulang';
                if ($ada) {
                    // Update status_pulang dan waktu_pulang
                    $stmtUp = $db->prepare("UPDATE absensi SET status_pulang = ?, waktu_pulang = NOW(), nama = ? WHERE id = ?");
                    $stmtUp->bind_param("ssi", $statusAbs, $nama, $absenId);
                    $ok = $stmtUp->execute();
                    $stmtUp->close();
                    $mode = 'update';
                } else {
                    // Insert baris baru (jika belum ada, walau jarang terjadi)
                    $stmtIns = $db->prepare("INSERT INTO absensi (uid, nama, tanggal, status_pulang, waktu_pulang) VALUES (?, ?, ?, ?, NOW())");
                    $stmtIns->bind_param("ssss", $uid, $nama, $today, $statusAbs);
                    $ok = $stmtIns->execute();
                    $stmtIns->close();
                    $mode = 'insert';
                }
                // Kirim WA jika absensi pulang (statusAbs === 'pulang' atau 'pulang lebih awal')
                if (($statusAbs === 'pulang' || $statusAbs === 'pulang lebih awal') && $nomor_hp) {
                    $msg_pulang = str_replace(['{nama}','{waktu}','{kelas}'], [$nama, date('H:i'), $kelas], $wa_msg_pulang);
                    $this->sendWaMessage($nomor_hp, $msg_pulang);
                }
                echo json_encode($ok
                    ? ["status" => "ok", "nama" => $nama, "event" => $statusAbs, "mode" => $mode]
                    : ["status" => "fail", "msg" => "Gagal menyimpan absensi"]);
                exit;
            }
        } else {
            $stmtUser->close();
            echo json_encode(["status" => "fail", "msg" => "UID belum terdaftar"]);
            exit;
        }
    }

    // Helper: cek tabel
    private function table_exists($db, $table) {
        $dbRes = $db->query('SELECT DATABASE() AS db');
        $dbName = ($dbRes && ($r = $dbRes->fetch_assoc())) ? $r['db'] : null;
        if ($dbRes) { $dbRes->close(); }
        if (!$dbName) return false;
        $stmt = $db->prepare("SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ? LIMIT 1");
        if (!$stmt) return false;
        $stmt->bind_param('ss', $dbName, $table);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }
    // Helper: get setting
    private function get_setting($db, $name, $default) {
        $stmt = $db->prepare("SELECT value FROM settings WHERE name = ? LIMIT 1");
        if (!$stmt) return $default;
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->bind_result($val);
        if ($stmt->fetch()) {
            $stmt->close();
            return $val;
        }
        $stmt->close();
        return $default;
    }
    public function getDb() { return $this->db; }
}
