<?php
$pageTitle = 'Dashboard';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">   
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">       
       <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">            
            <div class="page-inner">
                <div class="row">
                    <div class="col-sm-6 col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Pengguna</p>
                                            <h4 class="card-title"><?php echo isset($totalPengguna) ? number_format($totalPengguna) : '-'; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-success bubble-shadow-small">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Registrasi</p>
                                            <h4 class="card-title"><?php echo isset($totalRegistrasi) ? number_format($totalRegistrasi) : '-'; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-info bubble-shadow-small">
                                            <i class="fas fa-user-check"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Siswa Hadir</p>
                                            <h4 class="card-title"><?php echo isset($totalHadirHariIni) ? number_format($totalHadirHariIni) : '-'; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Terlambat</p>
                                            <h4 class="card-title"><?php echo isset($totalTerlambatHariIni) ? number_format($totalTerlambatHariIni) : '-'; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card card-round">
                            <div class="card-header">
                                <h3 class="fw-bold mb-0">Aktivitas Terbaru</h3>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($aktivitas)): ?>
                                    <?php foreach ($aktivitas as $a): ?>
                                        <div class="d-flex align-items-center p-3 bg-light rounded mb-2">
                                            <i class="fas fa-user-check text-primary me-3"></i>
                                            <span><?= htmlspecialchars($a['nama']) ?> absen: <b><?= htmlspecialchars($a['status']) ?></b></span>
                                            <span class="ms-auto text-sm text-muted"><?= date('d/m H:i', strtotime($a['waktu'])) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <span>Tidak ada aktivitas absen terbaru.</span>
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
