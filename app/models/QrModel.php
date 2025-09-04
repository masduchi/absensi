<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrModel {
    public function getUserByNisn($nisn) {
        $conn = $this->getDb();
        $stmt = $conn->prepare('SELECT * FROM siswa WHERE nisn = ? LIMIT 1');
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        return $user;
    }
    public function getDb() {
    require_once __DIR__ . '/../core/Database.php';
    $db = new Database();
    return $db->getConnection();
    }
    public function getSiswa() {
        $conn = $this->getDb();
        $res = $conn->query('SELECT * FROM siswa');
        $siswa = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $siswa[] = $row;
            }
            $res->close();
        }
        return $siswa;
    }
    // Tidak perlu getUserById, semua proses QR pakai NISN
    public function generateQr($user) {
    $data = 'NISN: '.$user['nisn']."\nNama: ".$user['nama']."\nKelas: ".$user['kelas'];
    $qr = new QrCode($data);
    $writer = new PngWriter();
    $result = $writer->write($qr);
    return $result->getString();
    }
    public function generateQrZip($siswa) {
        $zip = new \ZipArchive();
        $tmp = tempnam(sys_get_temp_dir(), 'qrzip');
        $zip->open($tmp, \ZipArchive::CREATE);
        foreach ($siswa as $s) {
            // Generate QR code image
            $data = 'NISN: '.$s['nisn']."\nNama: ".$s['nama']."\nKelas: ".$s['kelas'];
            $qr = new QrCode($data);
            $writer = new PngWriter();
            $qrResult = $writer->write($qr);
            $qrImg = imagecreatefromstring($qrResult->getString());

            // Prepare label text
            $label = $s['nama'] . "\n" . $s['kelas'];
            $lines = explode("\n", $label);

            // Font settings
            $fontFile = __DIR__ . '/../../assets/css/arial.ttf'; // Make sure this font exists or use another
            if (!file_exists($fontFile)) {
                $fontFile = __DIR__ . '/../../vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf';
            }
            $fontSize = 16;
            $margin = 10;

            $qrWidth = imagesx($qrImg);
            $qrHeight = imagesy($qrImg);
            $labelHeight = count($lines) * ($fontSize + 2) + $margin;
            $totalHeight = $qrHeight + $labelHeight;

            // Create new image with space for label
            $finalImg = imagecreatetruecolor($qrWidth, $totalHeight);
            $white = imagecolorallocate($finalImg, 255, 255, 255);
            imagefill($finalImg, 0, 0, $white);
            imagecopy($finalImg, $qrImg, 0, 0, 0, 0, $qrWidth, $qrHeight);

            // Draw label text
            $black = imagecolorallocate($finalImg, 0, 0, 0);
            $y = $qrHeight + $fontSize + 2;
            foreach ($lines as $line) {
                $bbox = imagettfbbox($fontSize, 0, $fontFile, $line);
                $textWidth = $bbox[2] - $bbox[0];
                $x = ($qrWidth - $textWidth) / 2;
                imagettftext($finalImg, $fontSize, 0, $x, $y, $black, $fontFile, $line);
                $y += $fontSize + 2;
            }

            // Output final image to string
            ob_start();
            imagepng($finalImg);
            $imgData = ob_get_clean();
            imagedestroy($qrImg);
            imagedestroy($finalImg);

            $zip->addFromString('qr-'.$s['nisn'].'.png', $imgData);
        }
        $zip->close();
        $data = file_get_contents($tmp);
        unlink($tmp);
        return $data;
    }
}
