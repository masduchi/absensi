<?php
class Siswa extends Controller {
    public function index() {
        Auth::require_admin();
        $siswaModel = $this->model('SiswaModel');
        $siswa = $siswaModel->getAll();
        $this->view('siswa/index', ['siswa' => $siswa]);
    }
    public function edit($id = 0) {
        Auth::require_admin();
        $id = intval($id);
        if ($id <= 0) { header('Location: /rfid/public/index.php?url=siswa'); exit; }
        $siswaModel = $this->model('SiswaModel');
        $s = $siswaModel->getById($id);
        if (!$s) { header('Location: /rfid/public/index.php?url=siswa'); exit; }
        $saved = false; $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $nisn = trim($_POST['nisn'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $nomor_hp = trim($_POST['nomor_hp'] ?? '');
            if ($nama === '' || $nisn === '' || $kelas === '' || $nomor_hp === '') {
                $error = 'Nama, NISN, Kelas, dan Nomor HP wajib diisi';
            } else {
                if ($siswaModel->update($id, $nama, $nisn, $kelas, $nomor_hp)) {
                    $saved = true;
                    $s = $siswaModel->getById($id);
                } else {
                    $error = 'Gagal menyimpan perubahan';
                }
            }
        }
        $this->view('siswa/edit', ['siswa' => $s, 'saved' => $saved, 'error' => $error]);
    }
    public function delete($id = 0) {
        Auth::require_admin();
        $id = intval($id);
        if ($id > 0) {
            $siswaModel = $this->model('SiswaModel');
            $siswaModel->delete($id);
        }
        header('Location: /rfid/public/index.php?url=siswa');
        exit;
    }
    public function import() {
        Auth::require_admin();
        $resultMsg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['file']['tmp_name'];
                $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
                $siswaModel = $this->model('SiswaModel');
                $count = 0; $skipped = 0;
                if ($ext === 'xls' || $ext === 'xlsx') {
                    require_once __DIR__ . '/PHPExcelHelper.php';
                    $rows = PHPExcelHelper::readXLS($tmp);
                    $firstLine = $rows[0];
                    $hasHeader = stripos(implode(',', $firstLine), 'nama') !== false && stripos(implode(',', $firstLine), 'nisn') !== false && stripos(implode(',', $firstLine), 'kelas') !== false && stripos(implode(',', $firstLine), 'nomor_hp') !== false;
                    $startIdx = $hasHeader ? 1 : 0;
                    for ($i = $startIdx; $i < count($rows); $i++) {
                        $data = $rows[$i];
                        $nama = isset($data[0]) ? $data[0] : '';
                        $nisn = isset($data[1]) ? $data[1] : '';
                        $kelas = isset($data[2]) ? $data[2] : '';
                        $nomor_hp = isset($data[3]) ? $data[3] : '';
                        if ($nama === '' || $nisn === '' || $kelas === '') { $skipped++; continue; }
                        if ($siswaModel->existsByNisn($nisn)) {
                            if ($siswaModel->updateByNisn($nisn, $nama, $kelas, $nomor_hp)) {
                                $count++;
                            } else {
                                $skipped++;
                            }
                        } else {
                            if ($siswaModel->add($nama, $nisn, $kelas, $nomor_hp)) {
                                $count++;
                            } else {
                                $skipped++;
                            }
                        }
                    }
                } else {
                    // fallback ke csv
                    $fh = fopen($tmp, 'r');
                    if ($fh) {
                        $firstLine = fgets($fh);
                        $hasHeader = stripos($firstLine, 'nama') !== false && stripos($firstLine, 'nisn') !== false && stripos($firstLine, 'kelas') !== false && stripos($firstLine, 'nomor_hp') !== false;
                        if (!$hasHeader) { rewind($fh); }
                        while (($data = fgetcsv($fh, 0, ",", '"')) !== false) {
                            $data = array_map('trim', $data);
                            $nama = isset($data[0]) ? $data[0] : '';
                            $nisn = isset($data[1]) ? $data[1] : '';
                            $kelas = isset($data[2]) ? $data[2] : '';
                            $nomor_hp = isset($data[3]) ? $data[3] : '';
                            if ($nama === '' || $nisn === '' || $kelas === '') { $skipped++; continue; }
                            if ($siswaModel->existsByNisn($nisn)) {
                                if ($siswaModel->updateByNisn($nisn, $nama, $kelas, $nomor_hp)) {
                                    $count++;
                                } else {
                                    $skipped++;
                                }
                            } else {
                                if ($siswaModel->add($nama, $nisn, $kelas, $nomor_hp)) {
                                    $count++;
                                } else {
                                    $skipped++;
                                }
                            }
                        }
                        fclose($fh);
                    } else {
                        $resultMsg = 'Tidak bisa membaca file';
                    }
                }
                $resultMsg = "Impor selesai. Berhasil: $count, Dilewati/Gagal: $skipped";
            } else {
                $resultMsg = 'Upload gagal';
            }
        }
        $this->view('siswa/import', ['resultMsg' => $resultMsg]);
    }
    public function tambah() {
        $saved = false;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $nisn = trim($_POST['nisn'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $nomor_hp = trim($_POST['nomor_hp'] ?? '');
            if ($nama === '' || $nisn === '' || $kelas === '' || $nomor_hp === '') {
                $error = 'Nama, NISN, Kelas, dan Nomor HP wajib diisi';
            } else {
                $siswaModel = $this->model('SiswaModel');
                if ($siswaModel->existsByNisn($nisn)) {
                    $error = 'NISN sama atau data sudah ada';
                } else {
                    $siswaModel->add($nama, $nisn, $kelas, $nomor_hp);
                    $saved = true;
                }
            }
        }
        $this->view('siswa/tambah', ['saved' => $saved, 'error' => $error]);
    }
    public function template() {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="template_siswa.csv"');
        echo "nama,nisn,kelas,nomor_hp\n";
        echo "Ahmad,1234567890,10A,081234567890\n";
        echo "Budi,1234567891,10B,081234567891\n";
        exit;
    }
    public function download_template() {
        Auth::require_admin();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="template_import_siswa.xls"');
        echo "Nama\tNISN\tKelas\tNomor_HP\n";
        echo "Contoh Nama\t1234567890\tContoh Kelas\t08123456789\n";
        exit;
    }
    public function delete_massal() {
        Auth::require_admin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids']) && is_array($_POST['ids'])) {
            $siswaModel = $this->model('SiswaModel');
            foreach ($_POST['ids'] as $id) {
                $siswaModel->delete(intval($id));
            }
        }
        header('Location: /rfid/public/index.php?url=siswa');
        exit;
    }
}
