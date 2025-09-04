<?php
class ApiUidModel {
    private $db;
    public function __construct() {
        require_once __DIR__ . '/../core/Database.php';
        $this->db = (new Database())->getConnection();
    }
    public function simpanUid($uid) {
        $uid = strtoupper(trim($uid));
        $this->db->query("DELETE FROM temp_uid");
        $stmt = $this->db->prepare("INSERT INTO temp_uid (uid) VALUES (?)");
        $stmt->bind_param("s", $uid);
        $stmt->execute();
        $stmt->close();
        return ['status' => 'ok', 'message' => 'UID diterima', 'uid' => $uid];
    }
    public function getDb() { return $this->db; }
}
