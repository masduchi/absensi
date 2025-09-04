<?php
class Pengaturan extends Controller
{
    public function __construct() {
        Auth::require_admin();
    }
    public function index()
    {
        $db = $this->model('PengaturanModel');
        $settings = $db->getAll();
        $saved = isset($_GET['saved']) ? true : false;
        $saved_app = isset($_GET['saved_app']) ? true : false;
        $this->view('pengaturan/index', array_merge($settings, [
            'wa_url' => $settings['wa_url'] ?? 'http://wa.smalista.sch.id/send-message',
            'wa_msg_datang' => $settings['wa_msg_datang'] ?? '',
            'wa_msg_pulang' => $settings['wa_msg_pulang'] ?? '',
            'saved' => $saved,
            'saved_app' => $saved_app
        ]));
    }

    public function simpan_app()
    {
        $db = $this->model('PengaturanModel');
        $data = $_POST;
        // Handle upload logo & favicon (gabung)
        $upload_error = false;
        if (isset($_FILES['app_img_file']) && $_FILES['app_img_file']['error'] === UPLOAD_ERR_OK) {
            $target_dir = dirname(__DIR__,2) . '/public/assets/img/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . 'logo.png';
            $web_path = '/public/assets/img/logo.png';
            // Paksa simpan sebagai PNG
            $image_info = getimagesize($_FILES['app_img_file']['tmp_name']);
            if ($image_info !== false) {
                $mime = $image_info['mime'];
                $success = false;
                if ($mime === 'image/png') {
                    $success = move_uploaded_file($_FILES['app_img_file']['tmp_name'], $target_file);
                } elseif ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                    $img = imagecreatefromjpeg($_FILES['app_img_file']['tmp_name']);
                    $success = imagepng($img, $target_file);
                    imagedestroy($img);
                } elseif ($mime === 'image/gif') {
                    $img = imagecreatefromgif($_FILES['app_img_file']['tmp_name']);
                    $success = imagepng($img, $target_file);
                    imagedestroy($img);
                } else {
                    // Format lain, tetap paksa move dan rename
                    $success = move_uploaded_file($_FILES['app_img_file']['tmp_name'], $target_file);
                }
                if ($success) {
                    $data['app_logo'] = $web_path;
                    $data['app_favicon'] = $web_path;
                } else {
                    $upload_error = true;
                }
            } else {
                $upload_error = true;
            }
        } elseif (isset($_FILES['app_img_file']) && $_FILES['app_img_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_error = true;
        }
    $db->save_app_settings($data);
        if ($upload_error) {
            header('Location: ?url=pengaturan&saved_app=1&upload_error=1');
        } else {
            header('Location: ?url=pengaturan&saved_app=1');
        }
        exit;
        $db->save($data);
        header('Location: ?url=pengaturan&saved_app=1');
        exit;
    }

    public function simpan()
    {
        $db = $this->model('PengaturanModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db->save_absensi_settings($_POST);
            header('Location: ?url=pengaturan&saved=1');
            exit;
        }
        header('Location: ?url=pengaturan');
        exit;
    }
}
