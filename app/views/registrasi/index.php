<?php 
$pageTitle = 'Registrasi Kartu RFID';
include __DIR__ . '/../layouts/header.php'; ?>
<div class="wrapper">
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-7 col-md-10">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title mb-0">Registrasi Kartu RFID</h2>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>
                                <form method="POST" action="?url=registrasi/simpan">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">UID Kartu</label>
                                        <input class="form-control" type="text" id="uid" name="uid" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Pilih Nama dari Database</label>
                                        <select class="form-select" name="nama" id="namaSelect" required>
                                            <option value="">— Pilih Nama —</option>
                                            <?php foreach ($siswa as $u): ?>
                                                <option value="<?= htmlspecialchars($u['nama']) ?>" data-nisn="<?= htmlspecialchars($u['nisn'] ?? '') ?>" data-kelas="<?= htmlspecialchars($u['kelas'] ?? '') ?>">
                                                    <?= htmlspecialchars($u['nama']) ?><?= ($u['uid'] ? ' (memiliki kartu)' : '') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="form-text">Catatan: jika pengguna sudah memiliki kartu, pemindaian ini akan mengganti UID lama dengan UID baru.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">NISN</label>
                                        <input class="form-control bg-light" type="text" id="nisnInput" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kelas</label>
                                        <input class="form-control bg-light" type="text" id="kelasInput" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" name="simpan" class="btn btn-primary fw-bold w-100">
                                            <i class="fas fa-save me-2"></i>Simpan
                                        </button>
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
<script>
    function getUID() {
        fetch("/rfid/public/api/api_get_temp_uid.php")
            .then(res => res.text())
            .then(uid => { if(uid.trim() !== "") document.getElementById("uid").value = uid; });
    }
    setInterval(getUID, 2000);
    document.addEventListener('DOMContentLoaded', function() {
        var select = document.getElementById('namaSelect');
        var nisnInput = document.getElementById('nisnInput');
        var kelasInput = document.getElementById('kelasInput');
        function updateFields() {
            var opt = select.options[select.selectedIndex];
            nisnInput.value = opt.getAttribute('data-nisn') || '';
            kelasInput.value = opt.getAttribute('data-kelas') || '';
        }
        if (select) {
            select.addEventListener('change', updateFields);
            setTimeout(function() {
                if (select.selectedIndex <= 0 && select.options.length > 1) {
                    select.selectedIndex = 1;
                }
                updateFields();
            }, 10);
        }
    });
</script>
