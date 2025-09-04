<?php
$pageTitle = 'Generate QR Code';
include __DIR__.'/../layouts/header.php';
include __DIR__.'/../layouts/sidebar.php';
// Pagination setup
$perPage = 10;
$total = count($siswa);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $perPage;
$siswaPage = array_slice($siswa, $start, $perPage);
$totalPages = ceil($total / $perPage);
?>
<div class="wrapper">
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h2 class="card-title mb-0">Generate QR Code Pengguna</h2>
                                <a href="/rfid/public/index.php?url=qr/generate" class="btn btn-success fw-bold"><i class="fas fa-download me-2"></i>Download Massal (ZIP)</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>NISN</th>
                                                <th>Nama</th>
                                                <th>Kelas</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($siswaPage as $i => $u): ?>
                                            <tr>
                                                <td class="text-center"><?= ($start + $i + 1) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($u['nisn']) ?></td>
                                                <td><?= htmlspecialchars($u['nama']) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($u['kelas']) ?></td>
                                                <td class="text-center">
                                                      <a href="/rfid/public/index.php?url=qr/generate&nisn=<?= urlencode($u['nisn']) ?>&download=1&page=<?= $page ?>" class="btn btn-primary btn-sm fw-bold" download><i class="fas fa-qrcode me-1"></i>Download</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Pagination -->
                                <?php if ($totalPages > 1): ?>
                                <div class="d-flex justify-content-center mt-4 gap-1">
                                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                                            <a href="/rfid/public/index.php?url=qr&page=<?= $p ?>" class="btn <?= $p == $page ? 'btn-primary text-white' : 'btn-outline-primary' ?> btn-sm fw-bold">
                                                                <?= $p ?>
                                                            </a>
                                    <?php endfor; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include __DIR__.'/../layouts/footer.php'; ?>
    </div>
</div>
