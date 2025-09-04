<?php
$pageTitle = 'Manajemen User';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h2 class="card-title mb-0">Manajemen User</h2>
                                <a href="?url=users/tambah" class="btn btn-primary fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah User</a>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Username</th>
                                                <th>Nama</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no=1; foreach ($users as $u): ?>
                                            <tr>
                                                <td class="text-center"><?= $no++ ?></td>
                                                <td class="fw-semibold"><?= htmlspecialchars($u['username']) ?></td>
                                                <td class="fw-semibold"><?= htmlspecialchars($u['nama']) ?></td>
                                                <td class="text-center">
                                                    <a href="?url=users/edit/<?= $u['id'] ?>" class="btn btn-warning btn-sm fw-bold me-1"><i class="fas fa-edit me-1"></i>Edit</a>
                                                    <a href="?url=users/hapus/<?= $u['id'] ?>" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Hapus user ini?')"><i class="fas fa-trash me-1"></i>Hapus</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include __DIR__.'/../layouts/footer.php'; ?>
    </div>
</div>
