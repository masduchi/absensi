<?php
class PengaturanModel
{
    private $db;
    public function __construct()
    {
        require_once dirname(__DIR__) . '/core/Database.php';
        $this->db = (new Database())->getConnection();
        // Pastikan tabel settings ada
                $this->db->query("CREATE TABLE IF NOT EXISTS `settings` (
                    `name` VARCHAR(64) NOT NULL,
                    `value` TEXT NOT NULL,
                    PRIMARY KEY (`name`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                // Alter kolom value ke TEXT jika masih VARCHAR
                $col = $this->db->query("SHOW COLUMNS FROM `settings` WHERE Field='value'");
                if ($col && ($row = $col->fetch_assoc()) && stripos($row['Type'], 'varchar') !== false) {
                        $this->db->query("ALTER TABLE `settings` MODIFY COLUMN `value` TEXT NOT NULL");
                }
    }
    public function getAll()
    {
        $settings = [
            'app_name' => $this->get('app_name', 'RFID Absensi'),
            'app_logo' => $this->get('app_logo', ''),
            'app_favicon' => $this->get('app_favicon', ''),
            'shift_start' => $this->get('shift_start', '08:00:00'),
            'shift_end' => $this->get('shift_end', '17:00:00'),
            'tol_min' => $this->get('tol_min', '5'),
            'max_late_time' => $this->get('max_late_time', '08:00:00'),
            'earliest_out_time' => $this->get('earliest_out_time', '15:00:00'),
            'wa_url' => $this->get('wa_url', 'http://wa.smalista.sch.id/send-message'),
            'wa_msg_datang' => $this->get('wa_msg_datang', 'Terima kasih {nama}, Anda telah absen datang pada {waktu}.'),
            'wa_msg_pulang' => $this->get('wa_msg_pulang', 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.'),
        ];
        return $settings;
    }
    public function get($name, $default)
    {
        $stmt = $this->db->prepare("SELECT value FROM settings WHERE name = ? LIMIT 1");
        if(!$stmt) return $default;
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $stmt->bind_result($val);
        if($stmt->fetch()) { $stmt->close(); return $val; }
        $stmt->close();
        return $default;
    }
    // Simpan hanya pengaturan aplikasi
    public function save_app_settings($data)
    {
        $pairs = [
            'app_name' => trim($data['app_name'] ?? 'RFID Absensi'),
            'app_logo' => trim($data['app_logo'] ?? ''),
            'app_favicon' => trim($data['app_favicon'] ?? ''),
        ];
        foreach ($pairs as $k => $v) {
            $stmt = $this->db->prepare("INSERT INTO settings (name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)");
            $stmt->bind_param('ss', $k, $v);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Simpan hanya pengaturan absensi
    public function save_absensi_settings($data)
    {
        // Normalisasi jam ke format HH:MM (tanpa detik)
        $jamFields = ['shift_start', 'shift_end', 'max_late_time', 'earliest_out_time'];
        $pairs = [
            'shift_start' => trim($data['shift_start'] ?? '08:00:00'),
            'shift_end' => trim($data['shift_end'] ?? '17:00:00'),
            'tol_min' => (string)intval($data['tol_min'] ?? '5'),
            'max_late_time' => trim($data['max_late_time'] ?? '08:00:00'),
            'earliest_out_time' => trim($data['earliest_out_time'] ?? '15:00:00'),
            'wa_url' => trim($data['wa_url'] ?? 'http://wa.smalista.sch.id/send-message'),
            'wa_msg_datang' => trim($data['wa_msg_datang'] ?? 'Terima kasih {nama}, Anda telah absen datang pada {waktu}.'),
            'wa_msg_pulang' => trim($data['wa_msg_pulang'] ?? 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.'),
        ];
        foreach ($jamFields as $field) {
            if (isset($pairs[$field])) {
                // Ambil hanya HH:MM
                if (preg_match('/^(\d{1,2}:\d{2})/', $pairs[$field], $m)) {
                    $pairs[$field] = $m[1];
                }
            }
        }
        foreach ($pairs as $k => $v) {
            $stmt = $this->db->prepare("INSERT INTO settings (name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)");
            $stmt->bind_param('ss', $k, $v);
            $stmt->execute();
            $stmt->close();
        }
    }
}
