<?php
if (!isset($siswa)) $siswa = [];
$pageTitle = 'Daftar Siswa';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">
    <?php include __DIR__.'/../layouts/sidebar.php'; ?>
    <div class="main-panel">
        <?php include __DIR__.'/../layouts/navbar.php'; ?>
        <div class="container">
            <div class="page-inner">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h2 class="card-title mb-0">Daftar Siswa</h2>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="/rfid/public/index.php?url=siswa/tambah" class="btn btn-primary fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Siswa</a>
                                    <a href="/rfid/public/index.php?url=siswa/import" class="btn btn-success fw-bold"><i class="fas fa-file-import me-2"></i>Impor</a>
                                    <button type="submit" form="formHapusMassal" class="btn btn-danger fw-bold" onclick="return confirm('Hapus semua siswa yang dipilih?')"><i class="fas fa-trash me-1"></i>Hapus Massal</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <form method="get" action="" class="row g-2 align-items-center mb-3">
                                    <input type="hidden" name="url" value="siswa">
                                    <div class="col-md-3">
                                        <select name="kelas" class="form-select">
                                            <option value="">Semua Kelas</option>
                                            <?php
                                            $daftarKelas = array_unique(array_filter(array_map(function($u){ return $u['kelas'] ?? ''; }, $siswa)));
                                            sort($daftarKelas);
                                            foreach($daftarKelas as $kls):
                                                $selected = (isset($_GET['kelas']) && $_GET['kelas'] == $kls) ? 'selected' : '';
                                            ?>
                                                <option value="<?= htmlspecialchars($kls) ?>" <?= $selected ?>><?= htmlspecialchars($kls) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="perPage" class="form-select" onchange="this.form.submit()">
                                            <?php
                                            $perPageOptions = [10, 25, 50, 100, 'all'];
                                            $selectedPerPage = $_GET['perPage'] ?? 10;
                                            foreach ($perPageOptions as $opt) {
                                                $label = $opt === 'all' ? 'Tampilkan Semua' : $opt;
                                                $selected = ($selectedPerPage == $opt) ? 'selected' : '';
                                                echo "<option value=\"$opt\" $selected>$label</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Cari nama/NISN..." class="form-control" />
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i>Filter</button>
                                    </div>
                                </form>
                                <form method="post" action="/rfid/public/index.php?url=siswa/delete_massal" id="formHapusMassal">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th><input type="checkbox" id="checkAll" onclick="document.querySelectorAll('.checkItem').forEach(cb=>cb.checked=this.checked)"></th>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>NISN</th>
                                                <th>Kelas</th>
                                                <th>Nomor HP</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $filteredSiswa = $siswa;
                                            if (!empty($_GET['kelas'])) {
                                                $filteredSiswa = array_filter($filteredSiswa, function($u) {
                                                    return isset($u['kelas']) && $u['kelas'] == $_GET['kelas'];
                                                });
                                            }
                                            if (!empty($_GET['q'])) {
                                                $q = strtolower($_GET['q']);
                                                $filteredSiswa = array_filter($filteredSiswa, function($u) use ($q) {
                                                    return (strpos(strtolower($u['nama']), $q) !== false) || (isset($u['nisn']) && strpos(strtolower($u['nisn']), $q) !== false);
                                                });
                                            }
                                            // Pagination setup
                                            $perPage = isset($_GET['perPage']) ? ($_GET['perPage'] === 'all' ? count($filteredSiswa) : intval($_GET['perPage'])) : 10;
                                            $filteredSiswa = array_values($filteredSiswa); // reindex
                                            $total = count($filteredSiswa);
                                            $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                                            $start = ($page - 1) * $perPage;
                                            $siswaPage = array_slice($filteredSiswa, $start, $perPage);
                                            $totalPages = $perPage >= $total ? 1 : ceil($total / $perPage);
                                            foreach($siswaPage as $i => $u): ?>
                                            <tr>
                                                <td class="text-center"><input type="checkbox" class="checkItem" name="ids[]" value="<?= htmlspecialchars($u['id']) ?>"></td>
                                                <td class="text-center"><?= ($start + $i + 1) ?></td>
                                                <td><?= htmlspecialchars($u['nama']) ?></td>
                                                <td><?= htmlspecialchars($u['nisn'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($u['kelas'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($u['nomor_hp'] ?? '') ?></td>
                                                <td class="text-center">
                                                    <a href="/rfid/public/index.php?url=siswa/edit/<?= urlencode($u['id']) ?>" class="btn btn-warning btn-sm fw-bold me-1"><i class="fas fa-edit me-1"></i>Edit</a>
                                                    <a href="/rfid/public/index.php?url=siswa/delete/<?= urlencode($u['id']) ?>" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Hapus siswa ini?')"><i class="fas fa-trash me-1"></i>Hapus</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                </form>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include __DIR__ . '/../layouts/footer.php'; ?>
    </div>
</div>
