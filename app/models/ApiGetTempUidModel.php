<?php
class ApiGetTempUidModel {
    private $db;
    public function __construct() {
        require_once __DIR__ . '/../core/Database.php';
        $this->db = (new Database())->getConnection();
    }
    public function getLastUid() {
        $res = $this->db->query("SELECT uid FROM temp_uid ORDER BY uid DESC LIMIT 1");
        if ($row = $res->fetch_assoc()) {
            return $row['uid'];
        } else {
            return '';
        }
    }
    public function getDb() { return $this->db; }
}
