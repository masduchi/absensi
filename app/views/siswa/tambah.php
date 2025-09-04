<?php
$pageTitle = 'Tambah Siswa';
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
                                <h2 class="card-title mb-0">Tambah Siswa</h2>
                            </div>
                            <div class="card-body">
                                <?php if ($saved): ?>
                                    <div class="alert alert-success mb-4">Berhasil disimpan.</div>
                                    <a href="?url=siswa" class="btn btn-success mb-4">&laquo; Kembali ke daftar siswa</a>
                                <?php else: ?>
                                    <?php if ($error): ?><div class="alert alert-danger mb-4"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                                    <a href="?url=siswa" class="btn btn-success mb-4">&laquo; Kembali ke daftar siswa</a>
                                    <form method="post">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama</label>
                                            <input class="form-control" type="text" name="nama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">NISN</label>
                                            <input class="form-control" type="text" name="nisn" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Kelas</label>
                                            <input class="form-control" type="text" name="kelas" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nomor HP</label>
                                            <input class="form-control" type="text" name="nomor_hp" required>
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary fw-bold w-100">Simpan</button>
                                        </div>
                                    </form>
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
