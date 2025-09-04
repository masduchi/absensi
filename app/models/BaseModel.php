<?php
require_once __DIR__ . '/../core/Database.php';

class BaseModel {
    protected $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Tambahkan getter public untuk akses db
    public function getDb() {
        return $this->db;
    }
}
