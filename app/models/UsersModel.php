<?php
class UsersModel {
    private $db;

    public function __construct() {
        require_once dirname(__DIR__) . '/core/Database.php';
        $this->db = (new Database())->getConnection();
    }

    public function getAllUsers() {
        $sql = "SELECT id, username, nama FROM users ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id, username, nama FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($username, $password_hash, $nama) {
        $stmt = $this->db->prepare("INSERT INTO users (username, password_hash, nama) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $password_hash, $nama]);
    }

    public function updateUser($id, $username, $password_hash, $nama) {
        $stmt = $this->db->prepare("UPDATE users SET username=?, password_hash=?, nama=? WHERE id=?");
        return $stmt->execute([$username, $password_hash, $nama, $id]);
    }

    public function updateUserWithoutPassword($id, $username, $nama) {
        $stmt = $this->db->prepare("UPDATE users SET username=?, nama=? WHERE id=?");
        return $stmt->execute([$username, $nama, $id]);
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        return $this->getAllUsers();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, username, nama FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function hapus($id) {
        if ($this->deleteUser($id)) {
            return 'Data berhasil dihapus';
        } else {
            return 'Gagal menghapus data';
        }
    }

    public function tambah($username, $password, $nama, $role = 'admin') {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password_hash, nama, role) VALUES (?, ?, ?, ?)");
        if ($stmt->bind_param('ssss', $username, $password_hash, $nama, $role) && $stmt->execute()) {
            return 'User berhasil ditambah';
        } else {
            return 'Gagal menambah user';
        }
    }

    public function update($id, $username, $password, $nama, $role = 'admin') {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET username=?, password_hash=?, nama=?, role=? WHERE id=?");
            if ($stmt->bind_param('ssssi', $username, $password_hash, $nama, $role, $id) && $stmt->execute()) {
                return 'User berhasil diupdate';
            } else {
                return 'Gagal update user';
            }
        } else {
            $stmt = $this->db->prepare("UPDATE users SET username=?, nama=?, role=? WHERE id=?");
            if ($stmt->bind_param('sssi', $username, $nama, $role, $id) && $stmt->execute()) {
                return 'User berhasil diupdate';
            } else {
                return 'Gagal update user';
            }
        }
    }
}
?>