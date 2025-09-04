<?php
$pageTitle = 'Laporan';
include __DIR__ . '/../layouts/header.php';


// Helper badge Bootstrap
if (!function_exists('badge')) {
    function badge($s) {
        $s = strtolower((string)$s);
        $map = [
            'datang' => 'badge bg-success',
            'terlambat' => 'badge bg-warning text-dark',
            'pulang' => 'badge bg-primary',
            'pulang lebih awal' => 'badge bg-danger',
        ];
        $cls = isset($map[$s]) ? $map[$s] : 'badge bg-secondary';
        return '<span class="' . $cls . ' text-capitalize px-2 py-1" style="font-size:0.95em">' . htmlspecialchars($s ?: '-') . '</span>';
    }
}

// Helper durasi
if (!function_exists('durasi')) {
    function durasi($start, $end) {
        if (!$start || !$end) return '-';
        try {
            $dtStart = new DateTime($start);
            $dtEnd   = new DateTime($end);
            if ($dtEnd < $dtStart) return '-';
            $diff = $dtStart->diff($dtEnd);
            $hours = $diff->days * 24 + $diff->h;
            $mins  = $diff->i;
            return sprintf('%02d:%02d', $hours, $mins);
        } catch (Exception $e) {
            return '-';
        }
    }
}

$tanggal = $tanggal ?? date('Y-m-d');
$uidFilter = $uidFilter ?? '';
$siswa = $siswa ?? [];
$rows = $rows ?? [];

// Pagination setup
$perPage = 10;
$total = count($rows);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $perPage;
$rowsPage = array_slice($rows, $start, $perPage);
$totalPages = ceil($total / $perPage);
$bulanNow = (int)date('m');
$tahunNow = (int)date('Y');
$bulanSel = isset($bulanSel) ? (int)$bulanSel : $bulanNow;
$tahunSel = isset($tahunSel) ? (int)$tahunSel : $tahunNow;

?>

<div class="wrapper">
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title mb-0">Laporan Harian Absensi</h2>
                            </div>
                            <div class="card-body">
                                <form id="formFilter" class="row g-3 align-items-end mb-4" method="GET" action="">
                                    <input type="hidden" name="url" value="laporan">
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal</label>
                                        <input class="form-control" type="date" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Karyawan</label>
                                        <select class="form-select" name="uid" id="uid">
                                            <option value="">— Semua —</option>
                                            <?php foreach ($siswa as $u): ?>
                                                <option value="<?= htmlspecialchars($u['uid']) ?>" <?= ($uidFilter === $u['uid'] ? 'selected' : '') ?>><?= htmlspecialchars($u['nama']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Bulan</label>
                                        <select name="bulan" class="form-select">
                                            <?php for ($b=1;$b<=12;$b++): ?>
                                                <option value="<?=$b?>" <?=($bulanSel===$b?'selected':'')?>><?=sprintf('%02d',$b)?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Tahun</label>
                                        <select name="tahun" class="form-select">
                                            <?php for ($y=$tahunNow-3;$y<=$tahunNow+1;$y++): ?>
                                                <option value="<?=$y?>" <?=($tahunSel===$y?'selected':'')?>><?=$y?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">Terapkan</button>
                                        <?php if ($uidFilter !== ''): ?>
                                            <button type="button" class="btn btn-secondary" id="btnTampilkanSemua">Tampilkan Semua</button>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                                        <a href="?url=laporan/export&amp;tanggal=<?=htmlspecialchars($tanggal)?>&amp;uid=<?=htmlspecialchars($uidFilter)?>&amp;format=excel" class="btn btn-success">Export Excel</a>
                                        <a href="?url=laporan/export&amp;tanggal=<?=htmlspecialchars($tanggal)?>&amp;uid=<?=htmlspecialchars($uidFilter)?>&amp;format=pdf" class="btn btn-primary">Export PDF</a>
                                        <a href="?url=laporan/export_bulanan&amp;bulan=<?=$bulanSel?>&amp;tahun=<?=$tahunSel?>" class="btn btn-warning text-dark">Download Laporan Bulanan</a>
                                        <a href="?url=laporan/export_rekap_terlambat&amp;bulan=<?=$bulanSel?>&amp;tahun=<?=$tahunSel?>" class="btn btn-danger">Download Rekap Terlambat</a>
                                    </div>
                                </form>
                                <?php if (empty($rows)): ?>
                                    <div class="alert alert-info mb-0">Tidak ada data untuk tanggal ini.</div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Datang</th>
                                                    <th>Status Datang</th>
                                                    <th>Pulang</th>
                                                    <th>Status Pulang</th>
                                                    <th>Durasi (Jam:Menit)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($rowsPage as $i => $r): ?>
                                                    <?php
                                                        $datang = $r['datang_waktu'] ?? null;
                                                        $pulang = $r['pulang_waktu'] ?? null;
                                                        $dur = durasi($datang, $pulang);
                                                        $sd = strtolower((string)($r['datang_status'] ?? ''));
                                                        $sp = strtolower((string)($r['pulang_status'] ?? ''));
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?= ($start + $i + 1) ?></td>
                                                        <td><?= htmlspecialchars($r['nama'] ?? '-') ?></td>
                                                        <td><?= $datang ? htmlspecialchars(date('H:i', strtotime($datang))) : '<span class="text-muted">-</span>' ?></td>
                                                        <td><?= $sd ? badge($sd) : '<span class="badge bg-secondary">-</span>' ?></td>
                                                        <td><?= $pulang ? htmlspecialchars(date('H:i', strtotime($pulang))) : '<span class="text-muted">-</span>' ?></td>
                                                        <td><?= $sp ? badge($sp) : '<span class="badge bg-secondary">-</span>' ?></td>
                                                        <td><?= htmlspecialchars($dur) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Pagination -->
                                    <?php if ($totalPages > 1): ?>
                                    <div class="d-flex justify-content-center mt-4 gap-1">
                                        <?php
                                        // Build query string except page
                                        $query = $_GET;
                                        unset($query['page']);
                                        $baseUrl = strtok($_SERVER['REQUEST_URI'], '?');
                                        for ($p = 1; $p <= $totalPages; $p++):
                                            $query['page'] = $p;
                                            $url = $baseUrl . '?' . http_build_query($query);
                                        ?>
                                            <a href="<?= htmlspecialchars($url) ?>" class="btn <?= $p == $page ? 'btn-primary text-white' : 'btn-outline-primary' ?> btn-sm fw-bold">
                                                <?= $p ?>
                                            </a>
                                        <?php endfor; ?>
                                    </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include __DIR__ . '/../layouts/footer.php'; ?>
    </div>
</div>
<script src="/rfid/public/assets/js/main.js"></script>

