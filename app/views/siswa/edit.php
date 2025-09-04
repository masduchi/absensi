<?php
$pageTitle = 'Edit Siswa';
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
                                <h2 class="card-title mb-0">Edit Siswa</h2>
                            </div>
                            <div class="card-body">
                                <?php if ($saved): ?>
                                    <div class="alert alert-success mb-4">Perubahan disimpan.</div>
                                    <a href="?url=siswa" class="btn btn-success mb-4">&laquo; Kembali ke daftar siswa</a>
                                <?php endif; ?>
                                <?php if ($error): ?><div class="alert alert-danger mb-4"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                                <form method="post">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama</label>
                                        <input class="form-control" type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">NISN</label>
                                        <input class="form-control" type="text" name="nisn" value="<?= htmlspecialchars($siswa['nisn'] ?? '') ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kelas</label>
                                        <input class="form-control" type="text" name="kelas" value="<?= htmlspecialchars($siswa['kelas'] ?? '') ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nomor HP</label>
                                        <input class="form-control" type="text" name="nomor_hp" value="<?= htmlspecialchars($siswa['nomor_hp'] ?? '') ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary fw-bold w-100">Simpan</button>
                                    </div>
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
