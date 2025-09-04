<?php 
$pageTitle = 'Pengaturan';
include __DIR__ . '/../layouts/header.php'; 
?>

<div class="wrapper">
  <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  <div class="main-panel">
    <?php include __DIR__.'/../layouts/navbar.php'; ?>
    <div class="container">
      <div class="page-inner">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10">
            <div class="card mb-4">
              <div class="card-header">
                <h2 class="card-title mb-0">Pengaturan Aplikasi</h2>
              </div>
              <div class="card-body">
                <?php if (!empty($saved_app) && empty($_GET['upload_error'])): ?>
                  <div class="alert alert-success mb-4">Pengaturan aplikasi berhasil disimpan.</div>
                <?php elseif (!empty($saved_app) && !empty($_GET['upload_error'])): ?>
                  <div class="alert alert-danger mb-4">Pengaturan aplikasi gagal disimpan (upload gambar gagal).</div>
                <?php endif; ?>
                <form method="post" action="?url=pengaturan/simpan_app" enctype="multipart/form-data">
                  <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input class="form-control" type="text" name="app_name" value="<?= htmlspecialchars($app_name) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Logo & Favicon (upload gambar)</label>
                    <input class="form-control" type="file" name="app_img_file" accept="image/*">
                    <?php
                      $showedImage = false;
                      if (!empty($app_logo)) {
                        $logoPath = $app_logo;
                        if (strpos($logoPath, 'http://') !== 0 && strpos($logoPath, 'https://') !== 0) {
                          if (strpos($logoPath, '/rfid/') !== 0) {
                            $logoPath = '/rfid/' . ltrim($logoPath, '/');
                          }
                        }
                        echo '<img src="' . htmlspecialchars($logoPath) . '" alt="Logo" style="height:40px;margin-top:8px;">';
                        echo '<input type="hidden" name="app_logo" value="' . htmlspecialchars($app_logo) . '">';
                        $showedImage = true;
                      }
                      if (!empty($app_favicon) && (!$showedImage || $app_favicon !== $app_logo)) {
                        $faviconPath = $app_favicon;
                        if (strpos($faviconPath, 'http://') !== 0 && strpos($faviconPath, 'https://') !== 0) {
                          if (strpos($faviconPath, '/rfid/') !== 0) {
                            $faviconPath = '/rfid/' . ltrim($faviconPath, '/');
                          }
                        }
                        echo '<img src="' . htmlspecialchars($faviconPath) . '" alt="Favicon" style="height:24px;margin-top:8px;">';
                        echo '<input type="hidden" name="app_favicon" value="' . htmlspecialchars($app_favicon) . '">';
                      }
                    ?>
                  </div>
                  <div class="mb-3">
                    <button type="submit" class="btn btn-primary fw-bold w-100">Simpan Pengaturan Aplikasi</button>
                  </div>
                </form>
              </div>
            </div>
            <div class="card mb-4">
              <div class="card-header">
                <h2 class="card-title mb-0">Pengaturan Absensi</h2>
              </div>
              <div class="card-body">
                <?php if (!empty($saved)): ?>
                  <div class="alert alert-success mb-4">Pengaturan absensi berhasil disimpan.</div>
                <?php elseif (isset($_GET['saved']) && empty($saved)): ?>
                  <div class="alert alert-danger mb-4">Gagal menyimpan pengaturan absensi.</div>
                <?php endif; ?>
                <form method="post" action="?url=pengaturan/simpan">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label">Jam Mulai Kerja (SHIFT_START)</label>
                      <input class="form-control" type="time" name="shift_start" value="<?= htmlspecialchars($shift_start) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Jam Selesai Kerja (SHIFT_END)</label>
                      <input class="form-control" type="time" name="shift_end" value="<?= htmlspecialchars($shift_end) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Toleransi (menit)</label>
                      <input class="form-control" type="number" name="tol_min" min="0" value="<?= htmlspecialchars($tol_min) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Batas Maksimal Datang (MAX_LATE_TIME)</label>
                      <input class="form-control" type="time" name="max_late_time" value="<?= htmlspecialchars($max_late_time) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Batas Awal Pulang (EARLIEST_OUT_TIME)</label>
                      <input class="form-control" type="time" name="earliest_out_time" value="<?= htmlspecialchars($earliest_out_time) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">URL API WhatsApp</label>
                      <input class="form-control" type="text" name="wa_url" value="<?= htmlspecialchars($wa_url ?? '') ?>" placeholder="http://wa.smalista.sch.id/send-message" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Pesan WA Absensi Datang</label>
                      <textarea class="form-control" name="wa_msg_datang" rows="2" placeholder="Pesan untuk absensi datang, gunakan {nama} dan {waktu}"><?= htmlspecialchars($wa_msg_datang ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Pesan WA Absensi Pulang</label>
                      <textarea class="form-control" name="wa_msg_pulang" rows="2" placeholder="Pesan untuk absensi pulang, gunakan {nama} dan {waktu}"><?= htmlspecialchars($wa_msg_pulang ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                      <button type="submit" class="btn btn-primary fw-bold w-100">Simpan Pengaturan Absensi</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include __DIR__ . '/../layouts/footer.php'; ?>
  </div>
</div>

