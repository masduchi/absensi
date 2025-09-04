<?php
// Alias controller User ke User (manajemen user)
class Users extends Controller {
    public function index() {
        Auth::require_admin();
        $db = $this->model('UsersModel');
        $users = $db->getAll();
        $message = $_GET['msg'] ?? '';
        $this->view('users/index', ['users' => $users, 'message' => $message]);
    }
    public function tambah() {
        Auth::require_admin();
        $this->view('users/tambah');
    }
    public function simpan() {
        Auth::require_admin();
        $db = $this->model('UsersModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $role = trim($_POST['role'] ?? 'admin');
            $msg = $db->tambah($username, $password, $nama, $role);
            header('Location: ?url=users&msg=' . urlencode($msg));
            exit;
        }
        header('Location: ?url=users');
        exit;
    }
    public function edit($id) {
        Auth::require_admin();
        $db = $this->model('UsersModel');
        $user = $db->getById($id);
        $this->view('users/edit', ['user' => $user]);
    }
    public function update($id) {
        Auth::require_admin();
        $db = $this->model('UsersModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $role = trim($_POST['role'] ?? 'admin');
            $msg = $db->update($id, $username, $password, $nama, $role);
            header('Location: ?url=users&msg=' . urlencode($msg));
            exit;
        }
        header('Location: ?url=users');
        exit;
    }
    public function hapus($id) {
        Auth::require_admin();
        $db = $this->model('UsersModel');
        $msg = $db->hapus($id);
        header('Location: ?url=users&msg=' . urlencode($msg));
        exit;
    }
}
