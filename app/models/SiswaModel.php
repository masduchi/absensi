<?php
require_once __DIR__ . '/BaseModel.php';
class SiswaModel extends BaseModel {
    public function add($nama, $nisn, $kelas, $nomor_hp = '') {
        $stmt = $this->db->prepare('INSERT INTO siswa (nama, nisn, kelas, nomor_hp) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $nisn, $kelas, $nomor_hp);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function update($id, $nama, $nisn, $kelas, $nomor_hp = '') {
        $stmt = $this->db->prepare('UPDATE siswa SET nama = ?, nisn = ?, kelas = ?, nomor_hp = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $nama, $nisn, $kelas, $nomor_hp, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function updateByNisn($nisn, $nama, $kelas, $nomor_hp = '') {
        $stmt = $this->db->prepare('UPDATE siswa SET nama = ?, kelas = ?, nomor_hp = ? WHERE nisn = ?');
        $stmt->bind_param('ssss', $nama, $kelas, $nomor_hp, $nisn);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function existsByNisn($nisn) {
        $stmt = $this->db->prepare('SELECT id FROM siswa WHERE nisn = ? LIMIT 1');
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }
    public function getById($id) {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $siswa = $res->fetch_assoc();
        $stmt->close();
        return $siswa;
    }
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = ?');
        $stmt->bind_param('i', $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function getAll() {
        $result = $this->db->query('SELECT id, nama, nisn, kelas, nomor_hp FROM siswa ORDER BY nama ASC');
        $siswa = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $siswa[] = $row;
            }
            $result->close();
        }
        return $siswa;
    }
}
