<?php
// ScanQrAbsenModel.php
// Model untuk proses absen via scan QR dan kirim notifikasi WA

require_once __DIR__ . '/BaseModel.php';

class ScanQrAbsenModel extends BaseModel {
    public function absenByNisn($nisn) {
        $db = $this->db;
        date_default_timezone_set('Asia/Jakarta');
        // Cari user by NISN
        $stmt = $db->prepare('SELECT * FROM siswa WHERE nisn = ? LIMIT 1');
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        if (!$user) {
            return ['status' => 'fail', 'msg' => 'NISN tidak ditemukan'];
        }
        $nama = $user['nama'];
        $no_hp = isset($user['nomor_hp']) ? $user['nomor_hp'] : '';
        $kelas = isset($user['kelas']) ? $user['kelas'] : '';
        $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
        if (substr($no_hp, 0, 2) !== '08') {
            $no_hp = '';
        }

        // Ambil settings
        $SHIFT_START = $this->getSetting($db, 'shift_start', '08:00:00');
        $SHIFT_END = $this->getSetting($db, 'shift_end', '17:00:00');
        $TOL_MIN = (int)$this->getSetting($db, 'tol_min', '5');
        $MAX_LATE_TIME = $this->getSetting($db, 'max_late_time', '08:00:00');
        $EARLIEST_OUT_TIME = $this->getSetting($db, 'earliest_out_time', '15:00:00');
        $wa_msg_datang = $this->getSetting($db, 'wa_msg_datang', 'Terima kasih {nama}, Anda telah absen datang pada {waktu}.');
        $wa_msg_pulang = $this->getSetting($db, 'wa_msg_pulang', 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.');

        $today = date('Y-m-d');
        $now = date('H:i:00');
        $tolSeconds = $TOL_MIN * 60;
        $nowTs = strtotime($today.' '.$now);
        $startTs = strtotime($today.' '.$SHIFT_START) + $tolSeconds;
        $endTs = strtotime($today.' '.$SHIFT_END) - $tolSeconds;
        $lateMaxTs = strtotime($today.' '.$MAX_LATE_TIME);
        $earliestOutTs = strtotime($today.' '.$EARLIEST_OUT_TIME);

        // Cek absensi hari ini
        $stmtCek = $db->prepare('SELECT id FROM absensi WHERE nisn = ? AND tanggal = ? LIMIT 1');
        $stmtCek->bind_param('ss', $nisn, $today);
        $stmtCek->execute();
        $resCek = $stmtCek->get_result();
        $absen = $resCek->fetch_assoc();

        // Logika status dan pengiriman WA
        if ($nowTs <= $lateMaxTs) {
            $statusAbs = ($nowTs > $startTs) ? 'terlambat' : 'datang';
            if ($absen) {
                $stmtUp = $db->prepare('UPDATE absensi SET status_datang = ?, waktu_datang = NOW(), nama = ? WHERE id = ?');
                $stmtUp->bind_param('ssi', $statusAbs, $nama, $absen['id']);
                $stmtUp->execute();
                $event = $statusAbs;
            } else {
                $stmtIns = $db->prepare('INSERT INTO absensi (nisn, nama, kelas, tanggal, status_datang, waktu_datang) VALUES (?, ?, ?, ?, ?, NOW())');
                $stmtIns->bind_param('sssss', $nisn, $nama, $kelas, $today, $statusAbs);
                $stmtIns->execute();
                $event = $statusAbs;
            }
            if ($no_hp) {
                $msg_datang = str_replace(['{nama}','{waktu}','{kelas}'], [$nama, date('H:i'), $kelas], $wa_msg_datang);
                $this->sendWaNotif($no_hp, $msg_datang);
            }
            return ['status' => 'ok', 'nama' => $nama, 'event' => $event];
        } elseif ($nowTs < $earliestOutTs) {
            return ['status' => 'fail', 'msg' => 'Absen tidak diterima di jam kerja ('.$MAX_LATE_TIME.' - '.$EARLIEST_OUT_TIME.')', 'nama' => $nama];
        } else {
            $statusAbs = ($nowTs < $endTs) ? 'pulang lebih awal' : 'pulang';
            if ($absen) {
                $stmtUp = $db->prepare('UPDATE absensi SET status_pulang = ?, waktu_pulang = NOW(), nama = ? WHERE id = ?');
                $stmtUp->bind_param('ssi', $statusAbs, $nama, $absen['id']);
                $stmtUp->execute();
                $event = $statusAbs;
            } else {
                $stmtIns = $db->prepare('INSERT INTO absensi (nisn, nama, kelas, tanggal, status_pulang, waktu_pulang) VALUES (?, ?, ?, ?, ?, NOW())');
                $stmtIns->bind_param('sssss', $nisn, $nama, $kelas, $today, $statusAbs);
                $stmtIns->execute();
                $event = $statusAbs;
            }
            if ($no_hp) {
                $msg_pulang = str_replace(['{nama}','{waktu}','{kelas}'], [$nama, date('H:i'), $kelas], $wa_msg_pulang);
                $this->sendWaNotif($no_hp, $msg_pulang);
            }
            return ['status' => 'ok', 'nama' => $nama, 'event' => $statusAbs];
        }
    }

    public function getSetting($db, $key, $default = null) {
        try {
            $stmt = $db->prepare('SELECT value FROM settings WHERE `name` = ? LIMIT 1');
            $stmt->bind_param('s', $key);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row ? $row['value'] : $default;
        } catch (Exception $e) {
            return $default;
        }
    }

    private function sendWaNotif($no_hp, $msg) {
        // Ambil URL WA dari settings, fallback ke default jika tidak ada
        $db = $this->db;
        $url = $this->getSetting($db, 'wa_url', 'http://localhost:8000/send_wa');
        $data = [
            'number' => $no_hp,
            'message' => $msg
        ];
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'timeout' => 5
            ]
        ];
        $maxRetry = 3;
        $success = false;
        $error = null;
        for ($i = 1; $i <= $maxRetry; $i++) {
            $context  = stream_context_create($options);
            $result = @file_get_contents($url, false, $context);
            if ($result !== FALSE) {
                file_put_contents(__DIR__.'/wa_error.log', date('Y-m-d H:i:s')." [SCANQR] Sukses kirim ke $no_hp percobaan $i: ".$result."\n", FILE_APPEND);
                $success = true;
                break;
            } else {
                $error = error_get_last();
                file_put_contents(__DIR__.'/wa_error.log', date('Y-m-d H:i:s')." [SCANQR] Gagal kirim ke $no_hp percobaan $i: ".print_r($error, true)."\n", FILE_APPEND);
                // Jeda 1 detik sebelum retry berikutnya
                sleep(1);
            }
        }
        // Jika tetap gagal setelah retry
        if (!$success) {
            file_put_contents(__DIR__.'/wa_error.log', date('Y-m-d H:i:s')." [SCANQR] Gagal total kirim ke $no_hp setelah $maxRetry percobaan.\n", FILE_APPEND);
        }
    }
    // Fungsi absen pulang dengan batas waktu minimal earliest_out_time
    public function absenPulangByUid($uid) {
        $db = $this->db;
        date_default_timezone_set('Asia/Jakarta');
        // Cari user by NISN jika UID numerik, atau by ID jika bukan
        $user = null;
        if (is_numeric($uid)) {
            // Cek NISN
            $stmt = $db->prepare('SELECT * FROM siswa WHERE nisn = ? LIMIT 1');
            $stmt->bind_param('s', $uid);
            $stmt->execute();
            $res = $stmt->get_result();
            $user = $res->fetch_assoc();
            if (!$user) {
                // fallback ke ID
                $stmt = $db->prepare('SELECT * FROM siswa WHERE id = ? LIMIT 1');
                $stmt->bind_param('i', $uid);
                $stmt->execute();
                $res = $stmt->get_result();
                $user = $res->fetch_assoc();
            }
        }
        // Jika UID kosong (string kosong), tetap coba cari user by NISN
        if (!$user && empty($uid)) {
            if (isset($_POST['nisn']) && $_POST['nisn']) {
                $nisnInput = $_POST['nisn'];
                $stmt = $db->prepare('SELECT * FROM siswa WHERE nisn = ? LIMIT 1');
                $stmt->bind_param('s', $nisnInput);
                $stmt->execute();
                $res = $stmt->get_result();
                $user = $res->fetch_assoc();
                $uid = $nisnInput; // treat as NISN for absen
            }
        }
        if (!$user) {
            return ['status' => 'fail', 'msg' => 'User tidak ditemukan'];
        }
        $nisn = isset($user['nisn']) ? $user['nisn'] : null;
        $nama = $user['nama'];
        $no_hp = isset($user['nomor_hp']) ? $user['nomor_hp'] : '';
        $kelas = isset($user['kelas']) ? $user['kelas'] : '';

        // Ambil settings
        $EARLIEST_OUT_TIME = $this->getSetting($db, 'earliest_out_time', '15:00:00');
        $wa_msg_pulang = $this->getSetting($db, 'wa_msg_pulang', 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.');

        $today = date('Y-m-d');
        $now = date('H:i:00');
        $nowTs = strtotime($today.' '.$now);
        $earliestOutTs = strtotime($today.' '.$EARLIEST_OUT_TIME);

        // Cek absensi hari ini (by UID atau NISN)
        if (!empty($uid)) {
            $stmtCek = $db->prepare('SELECT id, waktu_pulang, status_pulang FROM absensi WHERE uid = ? AND tanggal = ? LIMIT 1');
            $stmtCek->bind_param('ss', $uid, $today);
        } else {
            $stmtCek = $db->prepare('SELECT id, waktu_pulang, status_pulang FROM absensi WHERE nisn = ? AND tanggal = ? LIMIT 1');
            $stmtCek->bind_param('ss', $nisn, $today);
        }
        $stmtCek->execute();
        $resCek = $stmtCek->get_result();
        $absen = $resCek->fetch_assoc();

        if ($nowTs < $earliestOutTs) {
            return ['status' => 'fail', 'msg' => 'Belum waktunya absen pulang', 'nama' => $nama];
        }

        if ($absen && $absen['waktu_pulang']) {
            return ['status' => 'fail', 'msg' => 'Sudah absen pulang hari ini', 'nama' => $nama];
        }

        if ($absen) {
            // Update status_pulang dan waktu_pulang
            $stmtUp = $db->prepare('UPDATE absensi SET status_pulang = ?, waktu_pulang = NOW(), nama = ? WHERE id = ?');
            $statusPulang = 'pulang';
            $stmtUp->bind_param('ssi', $statusPulang, $nama, $absen['id']);
            $stmtUp->execute();
            $event = $statusPulang;
        } else {
            // Insert baris baru (jika belum absen datang, kasus khusus)
            $stmtIns = $db->prepare('INSERT INTO absensi (uid, nisn, nama, kelas, tanggal, status_pulang, waktu_pulang) VALUES (?, ?, ?, ?, ?, ?, NOW())');
            $statusPulang = 'pulang';
            $stmtIns->bind_param('ssssss', $uid, $nisn, $nama, $kelas, $today, $statusPulang);
            $stmtIns->execute();
            $event = $statusPulang;
        }
        // Kirim WA jika absen pulang (meskipun UID kosong, selama user ditemukan)
        if ($no_hp) {
            $msg_pulang = str_replace(['{nama}','{waktu}','{kelas}'], [$nama, date('H:i'), $kelas], $wa_msg_pulang);
            $this->sendWaNotif($no_hp, $msg_pulang);
        }
        return ['status' => 'ok', 'nama' => $nama, 'event' => $event];
    }
}
