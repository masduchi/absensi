<?php
$pageTitle = 'Tambah User';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title mb-0">Tambah User</h2>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="?url=users/simpan">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text" name="nama" class="form-control" required>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
                                        <a href="?url=users" class="btn btn-secondary fw-bold">Batal</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
