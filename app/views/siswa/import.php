<?php
$pageTitle = 'Impor Siswa';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title mb-0">Impor Siswa (XLS/XLSX/CSV)</h2>
                            </div>
                            <div class="card-body">
                                <?php if ($resultMsg): ?>
                                    <div class="alert alert-success mb-4"><?= htmlspecialchars($resultMsg) ?></div>
                                    <a href="?url=siswa" class="btn btn-success mb-4">&laquo; Kembali ke daftar siswa</a>
                                <?php endif; ?>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Pilih File (xls/xlsx/csv) - format: nama, nisn, kelas, nomor_hp</label>
                                        <input class="form-control" type="file" name="file" accept=".xls,.xlsx,.csv" required>
                                    </div>
                                    <div class="mb-3 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary fw-bold">Impor</button>
                                        <a href="/rfid/public/index.php?url=siswa/download_template" class="btn btn-secondary">Download Template XLS</a>
                                    </div>
                                    <p class="text-muted small mt-2">
                                        Baris pertama sebagai header bersifat opsional.<br>
                                        Kolom: <b>nama, nisn, kelas, nomor_hp</b><br>
                                        Jika NISN sudah ada, data akan diupdate. Jika belum, data akan ditambah.<br>
                                        <b>Nomor HP</b> boleh kosong.<br>
                                        Contoh:<br>
                                        Ahmad,1234567890,10A,081234567890<br>
                                        Budi,1234567891,10B,<br>
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include __DIR__.'/../layouts/footer.php'; ?>
    </div>
</div>
