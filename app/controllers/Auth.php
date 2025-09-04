<?php
class Auth extends Controller {
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
    header('Location: /rfid/public/index.php?url=auth/login');
        exit;
    }
    public static function admin_logged_in() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return !empty($_SESSION['admin_id']);
    }
    public static function require_admin() {
        if (!self::admin_logged_in()) {
            header('Location: /rfid/public/index.php?url=auth/login');
            exit;
        }
    }
    public function login() {
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($username && $password) {
                require_once __DIR__ . '/../core/Database.php';
                $db = new Database();
                $conn = $db->getConnection();
                $stmt = $conn->prepare('SELECT id, password_hash, nama FROM users WHERE username = ? LIMIT 1');
                $stmt->bind_param('s', $username);
                $stmt->execute();
                $stmt->bind_result($id, $hash, $nama);
                if ($stmt->fetch() && password_verify($password, $hash)) {
                    $_SESSION['admin_id'] = $id;
                    $_SESSION['admin_nama'] = $nama;
                    header('Location: /rfid/public/index.php?url=admin/dashboard');
                    exit;
                } else {
                    $err = 'Username atau password salah';
                }
                $stmt->close();
            } else {
                $err = 'Isi username dan password';
            }
        }
        $this->view('auth/login', ['err' => $err]);
    }
}
