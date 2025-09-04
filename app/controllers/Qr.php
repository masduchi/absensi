<?php
require_once __DIR__ . '/../models/QrModel.php';
require_once __DIR__ . '/../models/ScanQrAbsenModel.php';

class Qr extends Controller
{
    // Endpoint AJAX gabungan: scan absen dari QR (POST NISN)
    public function scan_absen() {
        header('Content-Type: application/json');
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['nisn'])) {
                echo json_encode(['status' => 'fail', 'msg' => 'NISN tidak dikirim']);
                exit;
            }
            $nisn = trim($_POST['nisn']);
            $db = $this->model('QrModel');
            $user = $db->getUserByNisn($nisn);
            if (!$user) {
                echo json_encode(['status' => 'fail', 'msg' => 'NISN tidak ditemukan']);
                exit;
            }
            $absenModel = new \ScanQrAbsenModel();
            // Ambil setting jam pulang
            $dbConn = $absenModel->getDb();
            $EARLIEST_OUT_TIME = $absenModel->getSetting($dbConn, 'earliest_out_time', '15:00:00');
            $today = date('Y-m-d');
            $now = date('H:i:00');
            $nowTs = strtotime($today.' '.$now);
            $earliestOutTs = strtotime($today.' '.$EARLIEST_OUT_TIME);
            // Jika sudah lewat jam pulang, proses absen pulang
            if ($nowTs >= $earliestOutTs) {
                $result = $absenModel->absenPulangByUid($user['nisn']);
            } else {
                $result = $absenModel->absenByNisn($user['nisn']);
            }
            echo json_encode($result);
            exit;
        } catch (Throwable $e) {
            echo json_encode(['status' => 'fail', 'msg' => 'Server error: ' . $e->getMessage()]);
            exit;
        }
    }
    public function index()
    {
        $db = $this->model('QrModel');
        $siswa = $db->getSiswa();
        $this->view('qr/index', ['siswa' => $siswa]);
    }

    public function generate($id = null)
    {
        $db = $this->model('QrModel');
        // Ambil NISN dari GET (bukan id)
        $nisn = isset($_GET['nisn']) ? $_GET['nisn'] : null;
        if ($nisn) {
            $user = $db->getUserByNisn($nisn);
            if (!$user) {
                http_response_code(404);
                echo 'User tidak ditemukan';
                exit;
            }
            // Jika ?download=1, download PNG QR code (dengan label)
            if (isset($_GET['download']) && $_GET['download'] == '1') {
                $data = 'NISN: '.$user['nisn']."\nNama: ".$user['nama']."\nKelas: ".$user['kelas'];
                $qr = new \Endroid\QrCode\QrCode($data);
                $writer = new \Endroid\QrCode\Writer\PngWriter();
                $qrResult = $writer->write($qr);
                $qrImg = imagecreatefromstring($qrResult->getString());
                $label = $user['nama'] . "\n" . $user['kelas'];
                $lines = explode("\n", $label);
                $fontFile = __DIR__ . '/../..//assets/css/arial.ttf';
                if (!file_exists($fontFile)) {
                    $fontFile = __DIR__ . '/../../vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf';
                }
                $fontSize = 16;
                $margin = 10;
                $qrWidth = imagesx($qrImg);
                $qrHeight = imagesy($qrImg);
                $labelHeight = count($lines) * ($fontSize + 2) + $margin;
                $totalHeight = $qrHeight + $labelHeight;
                $finalImg = imagecreatetruecolor($qrWidth, $totalHeight);
                $white = imagecolorallocate($finalImg, 255, 255, 255);
                imagefill($finalImg, 0, 0, $white);
                imagecopy($finalImg, $qrImg, 0, 0, 0, 0, $qrWidth, $qrHeight);
                $black = imagecolorallocate($finalImg, 0, 0, 0);
                $y = $qrHeight + $fontSize + 2;
                foreach ($lines as $line) {
                    $bbox = imagettfbbox($fontSize, 0, $fontFile, $line);
                    $textWidth = $bbox[2] - $bbox[0];
                    $x = ($qrWidth - $textWidth) / 2;
                    imagettftext($finalImg, $fontSize, 0, $x, $y, $black, $fontFile, $line);
                    $y += $fontSize + 2;
                }
                ob_start();
                imagepng($finalImg);
                $imgData = ob_get_clean();
                imagedestroy($qrImg);
                imagedestroy($finalImg);
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="qr-'.preg_replace('/[^a-zA-Z0-9]/','_',$user['nisn']).'.png"');
                echo $imgData;
                exit;
            } else {
                // Tampilkan QR code + nama + kelas dalam HTML (bisa di-print atau save as PDF/PNG)
                $qr = $db->generateQr($user);
                echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>QR '.$user['nama'].'</title></head><body style="text-align:center;font-family:sans-serif">';
                echo '<div style="display:inline-block;padding:24px;border:1px solid #ccc;border-radius:12px">';
                echo '<img src="data:image/png;base64,'.base64_encode($qr).'" style="width:220px;height:220px;display:block;margin:auto">';
                echo '<div style="margin-top:16px;font-size:18px;font-weight:bold">'.htmlspecialchars($user['nama']).'</div>';
                echo '<div style="font-size:16px;color:#555">Kelas: '.htmlspecialchars($user['kelas']).'</div>';
                echo '</div>';
                echo '</body></html>';
                exit;
            }
        } else {
            // Jika tidak ada nisn, baru download massal
            $siswa = $db->getSiswa();
            $zip = $db->generateQrZip($siswa);
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="qr-massal.zip"');
            echo $zip;
            exit;
        }
    }
}
