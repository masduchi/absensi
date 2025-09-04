<?php
    class Laporan extends Controller
    {
        public function export_rekap_terlambat()
        {
            // Ambil parameter bulan & tahun
            $bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
            $tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
            if ($bulan < 1 || $bulan > 12) $bulan = (int)date('m');
            if ($tahun < 2000 || $tahun > 2100) $tahun = (int)date('Y');

        $db = $this->model('LaporanModel');
        $siswa = $db->getSiswa();
        // Ambil semua hari di bulan tsb
        $days = [];
        $lastDay = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        for ($d = 1; $d <= $lastDay; $d++) {
            $days[] = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
        }

        // Ambil absensi per user per hari (khusus status_datang = 'Terlambat')
        $data = [];
        foreach ($siswa as $u) {
            $uid = $u['uid'];
            $nama = $u['nama'];
            $totalTerlambat = 0;
            foreach ($days as $tgl) {
                $stmt = $db->getDb()->prepare("SELECT status_datang, waktu_datang FROM absensi WHERE uid = ? AND tanggal = ? LIMIT 1");
                $stmt->bind_param('ss', $uid, $tgl);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                $status = strtolower(trim($row['status_datang'] ?? ''));
                if ($status === 'terlambat') {
                    $data[$uid][$tgl] = 'Terlambat';
                    $totalTerlambat++;
                } else {
                    $data[$uid][$tgl] = '';
                }
            }
            $data[$uid]['total'] = $totalTerlambat;
        }

        // Output Excel (1 kolom per tanggal, isinya "Terlambat" jika ada, dan total)
        $namaBulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="rekap-terlambat-'.$bulan.'-'.$tahun.'.xls"');
        echo "<table border=1>";
        // Judul tabel
        echo '<tr><th colspan="'.(count($days)+2).'">Rekap Keterlambatan - '.($namaBulan[$bulan]??$bulan).' '.$tahun.'</th></tr>';
        // Header tanggal (1,2,3,...)
        echo "<tr><th>Nama</th>";
        foreach ($days as $tgl) {
            echo '<th>'.((int)date('j', strtotime($tgl))).'</th>';
        }
        echo '<th>Total Terlambat</th>';
        echo "</tr>\n";
        // Data
        foreach ($siswa as $u) {
            $uid = $u['uid'];
            $nama = $u['nama'];
            echo '<tr>';
            echo '<td>'.htmlspecialchars($nama, ENT_QUOTES, 'UTF-8').'</td>';
            foreach ($days as $tgl) {
                $val = isset($data[$uid][$tgl]) ? $data[$uid][$tgl] : '';
                echo '<td>'.($val ? $val : '-').'</td>';
            }
            echo '<td>'.(isset($data[$uid]['total']) ? $data[$uid]['total'] : 0).'</td>';
            echo '</tr>';
        }
        echo "</table>";
        exit;
    }
    public function __construct() {
        Auth::require_admin();
    }
    public function index()
    {
        $db = $this->model('LaporanModel');
        // Ambil parameter GET seperti di laporan.php
        $tanggal = isset($_GET['tanggal']) && $_GET['tanggal'] !== '' ? $_GET['tanggal'] : date('Y-m-d');
        $uidFilter = isset($_GET['uid']) ? trim($_GET['uid']) : '';
        $bulanNow = (int)date('m');
        $tahunNow = (int)date('Y');
        $bulanSel = isset($_GET['bulan']) ? (int)$_GET['bulan'] : $bulanNow;
        $tahunSel = isset($_GET['tahun']) ? (int)$_GET['tahun'] : $tahunNow;

        $siswa = $db->getSiswa();
        $rows = $db->getLaporan($tanggal, $uidFilter);

        $this->view('laporan/index', [
            'tanggal' => $tanggal,
            'uidFilter' => $uidFilter,
            'bulanNow' => $bulanNow,
            'tahunNow' => $tahunNow,
            'bulanSel' => $bulanSel,
            'tahunSel' => $tahunSel,
            'siswa' => $siswa,
            'rows' => $rows
        ]);
    }

    public function export()
    {
        $db = $this->model('LaporanModel');
        $tanggal = isset($_GET['tanggal']) && $_GET['tanggal'] !== '' ? $_GET['tanggal'] : date('Y-m-d');
        $uidFilter = isset($_GET['uid']) ? trim($_GET['uid']) : '';
        $format = isset($_GET['format']) && $_GET['format'] === 'pdf' ? 'pdf' : 'excel';

        // Ambil data absensi, merger per nama, hadir/tidak hadir, alasan, status terlambat
        $rows = [];
        $stmt = $db->getDb()->prepare("SELECT uid, nama, status_datang, waktu_datang, status_pulang, waktu_pulang, alasan FROM absensi WHERE tanggal = ? ORDER BY nama ASC");
        $stmt->bind_param('s', $tanggal);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $datangStatus = strtolower(trim($r['status_datang'] ?? '-'));
            $alasan = $r['alasan'] ?? '-';
            $hadir = '-';
            if (in_array($datangStatus, ['datang','terlambat','hadir'])) {
                $hadir = 'Hadir';
            } elseif (in_array($datangStatus, ['sakit','izin','alpa'])) {
                $hadir = 'Tidak Hadir';
            }
            $terlambat = ($datangStatus === 'terlambat') ? 'Terlambat' : 'Tidak';
            $rows[] = [
                'nama' => $r['nama'],
                'datang_waktu' => $r['waktu_datang'],
                'datang_status' => $r['status_datang'],
                'pulang_waktu' => $r['waktu_pulang'],
                'pulang_status' => $r['status_pulang'] ?? '-',
                'hadir' => $hadir,
                'alasan' => $alasan,
                'terlambat' => $terlambat
            ];
        }
        $stmt->close();

        // Fungsi durasi
        $durasi = function($start, $end) {
            if (!$start || !$end) return '-';
            try {
                $dtStart = new \DateTime($start);
                $dtEnd   = new \DateTime($end);
                if ($dtEnd < $dtStart) return '-';
                $diff = $dtStart->diff($dtEnd);
                $hours = $diff->days * 24 + $diff->h;
                $mins  = $diff->i;
                return sprintf('%02d:%02d', $hours, $mins);
            } catch (\Exception $e) {
                return '-';
            }
        };

        if ($format === 'excel') {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="laporan-absensi-'.htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8').'.xls"');
            echo "<table border=1><tr><th>Nama</th><th>Datang</th><th>Status Datang</th><th>Pulang</th><th>Status Pulang</th><th>Durasi (Jam:Menit)</th><th>Kehadiran</th><th>Keterangan</th><th>Status Terlambat</th></tr>";
            foreach ($rows as $r) {
                $datang = $r['datang_waktu'];
                $pulang = $r['pulang_waktu'];
                $dur = $durasi($datang, $pulang);
                echo '<tr>';
                echo '<td>'.htmlspecialchars($r['nama'], ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.($datang ? htmlspecialchars(date('H:i', strtotime($datang)), ENT_QUOTES, 'UTF-8') : '-').'</td>';
                echo '<td>'.htmlspecialchars($r['datang_status'] ?? '-', ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.($pulang ? htmlspecialchars(date('H:i', strtotime($pulang)), ENT_QUOTES, 'UTF-8') : '-').'</td>';
                echo '<td>'.htmlspecialchars($r['pulang_status'] ?? '-', ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.htmlspecialchars($dur, ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.htmlspecialchars($r['hadir'], ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.htmlspecialchars($r['alasan'], ENT_QUOTES, 'UTF-8').'</td>';
                echo '<td>'.htmlspecialchars($r['terlambat'], ENT_QUOTES, 'UTF-8').'</td>';
                echo '</tr>';
            }
            echo "</table>";
            exit;
        }

        // PDF: butuh dompdf
        if ($format === 'pdf') {
            if (!file_exists(__DIR__.'/../../public/vendor/autoload.php')) {
                echo "<b>dompdf belum terpasang.</b>\n<br>Pastikan folder <code>vendor</code> ada di dalam <code>public/</code> dan sudah install dompdf.";
                exit;
            }
            require_once __DIR__.'/../../public/vendor/autoload.php';
            if (!class_exists('Dompdf\\Dompdf')) {
                echo "<b>dompdf tidak ditemukan di autoload.</b>";
                exit;
            }
            $html = '<h3>Laporan Absensi '.htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8').'</h3>';
            $html .= "<table border=1 cellpadding=4 cellspacing=0><tr><th>Nama</th><th>Datang</th><th>Status Datang</th><th>Pulang</th><th>Status Pulang</th><th>Durasi (Jam:Menit)</th><th>Kehadiran</th><th>Keterangan</th><th>Status Terlambat</th></tr>";
            foreach ($rows as $r) {
                $datang = $r['datang_waktu'];
                $pulang = $r['pulang_waktu'];
                $dur = $durasi($datang, $pulang);
                $html .= '<tr>';
                $html .= '<td>'.htmlspecialchars($r['nama'], ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.($datang ? htmlspecialchars(date('H:i', strtotime($datang)), ENT_QUOTES, 'UTF-8') : '-').'</td>';
                $html .= '<td>'.htmlspecialchars($r['datang_status'] ?? '-', ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.($pulang ? htmlspecialchars(date('H:i', strtotime($pulang)), ENT_QUOTES, 'UTF-8') : '-').'</td>';
                $html .= '<td>'.htmlspecialchars($r['pulang_status'] ?? '-', ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.htmlspecialchars($dur, ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.htmlspecialchars($r['hadir'], ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.htmlspecialchars($r['alasan'], ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '<td>'.htmlspecialchars($r['terlambat'], ENT_QUOTES, 'UTF-8').'</td>';
                $html .= '</tr>';
            }
            $html .= "</table>";
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream('laporan-absensi-'.htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8').'.pdf', ['Attachment' => 1]);
            exit;
        }
    }

    public function export_bulanan()
    {
        // Ambil parameter bulan & tahun
        $bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
        $tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
        if ($bulan < 1 || $bulan > 12) $bulan = (int)date('m');
        if ($tahun < 2000 || $tahun > 2100) $tahun = (int)date('Y');

        $db = $this->model('LaporanModel');
        $siswa = $db->getSiswa();
        // Ambil semua hari di bulan tsb
        $days = [];
        $lastDay = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        for ($d = 1; $d <= $lastDay; $d++) {
            $days[] = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
        }

        // Ambil absensi per user per hari (struktur baru)
        $data = [];
        foreach ($siswa as $u) {
            $uid = $u['uid'];
            $nama = $u['nama'];
            foreach ($days as $tgl) {
                $stmt = $db->getDb()->prepare("SELECT status_datang, waktu_datang, status_pulang, waktu_pulang, alasan FROM absensi WHERE uid = ? AND tanggal = ? LIMIT 1");
                $stmt->bind_param('ss', $uid, $tgl);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                $datang = $row['waktu_datang'] ?? '';
                $datang_status = $row['status_datang'] ?? '';
                $pulang = $row['waktu_pulang'] ?? '';
                $pulang_status = $row['status_pulang'] ?? '';
                $alasan = $row['alasan'] ?? '';
                $dur = '-';
                if (!empty($datang) && !empty($pulang)) {
                    try {
                        $dtStart = new \DateTime($datang);
                        $dtEnd   = new \DateTime($pulang);
                        if ($dtEnd >= $dtStart) {
                            $diff = $dtStart->diff($dtEnd);
                            $hours = $diff->days * 24 + $diff->h;
                            $mins  = $diff->i;
                            $dur = sprintf('%02d:%02d', $hours, $mins);
                        }
                    } catch (\Exception $e) {}
                }
                $data[$uid][$tgl] = [
                    'datang' => $datang,
                    'datang_status' => $datang_status,
                    'pulang' => $pulang,
                    'pulang_status' => $pulang_status,
                    'alasan' => $alasan,
                    'durasi' => $dur
                ];
            }
        }

        // Output Excel (1 kolom per tanggal, isinya keterangan hadir/tidak hadir/sakit/izin, Minggu libur)
        $namaBulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan-bulanan-'.$bulan.'-'.$tahun.'.xls"');
        echo "<table border=1>";
        // Judul tabel
        echo '<tr><th colspan="'.(count($days)+5).'">Laporan Absensi Bulanan - '.($namaBulan[$bulan]??$bulan).' '.$tahun.'</th></tr>';
        // Header tanggal (1,2,3,...)
        echo "<tr><th>Nama</th>";
        foreach ($days as $tgl) {
            echo '<th>'.((int)date('j', strtotime($tgl))).'</th>';
        }
        echo '<th>Hadir</th><th>Tidak Hadir</th><th>Sakit</th><th>Izin</th>';
        echo "</tr>\n";
        // Header hari (Senin, Selasa, ...)
        echo "<tr><th></th>";
        $hariIndo = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        foreach ($days as $tgl) {
            $hari = $hariIndo[(int)date('w', strtotime($tgl))];
            echo '<th>'.$hari.'</th>';
        }
        echo '<th colspan="4"></th></tr>';
        // Data
        foreach ($siswa as $u) {
            $uid = $u['uid'];
            $nama = $u['nama'];
            $rekap = [
                'hadir' => 0,
                'tidak_hadir' => 0,
                'sakit' => 0,
                'izin' => 0
            ];
            echo '<tr>';
            echo '<td>'.htmlspecialchars($nama, ENT_QUOTES, 'UTF-8').'</td>';
            foreach ($days as $tgl) {
                $hariIdx = (int)date('w', strtotime($tgl));
                if ($hariIdx === 0) { // Minggu
                    echo '<td style="background:#eee">Libur</td>';
                    continue;
                }
                $row = $data[$uid][$tgl] ?? ['datang'=>'','datang_status'=>'','pulang'=>'','pulang_status'=>'','alasan'=>'','durasi'=>'-'];
                $status = strtolower(trim($row['datang_status']));
                if (in_array($status, ['datang','terlambat','hadir'])) {
                    echo '<td>Hadir</td>';
                    $rekap['hadir']++;
                } elseif ($status === 'sakit') {
                    echo '<td>Sakit</td>';
                    $rekap['sakit']++;
                } elseif ($status === 'izin') {
                    echo '<td>Izin</td>';
                    $rekap['izin']++;
                } else {
                    echo '<td>Tidak Hadir</td>';
                    $rekap['tidak_hadir']++;
                }
            }
            echo '<td>'.$rekap['hadir'].'</td><td>'.$rekap['tidak_hadir'].'</td><td>'.$rekap['sakit'].'</td><td>'.$rekap['izin'].'</td>';
            echo '</tr>';
        }
        echo "</table>";
        exit;
    }
}
