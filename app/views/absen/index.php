<?php
$pageTitle = 'Absensi Manual';
include __DIR__.'/../layouts/header.php';
?>
<div class="wrapper">
	<?php include __DIR__.'/../layouts/sidebar.php'; ?>
	<div class="main-panel">
		<?php include __DIR__.'/../layouts/navbar.php'; ?>
		<div class="container">
			<div class="page-inner">
				<div class="row justify-content-center">
					<div class="col-lg-7 col-md-10">
						<div class="card card-round">
							<div class="card-header">
								<h3 class="fw-bold mb-0">Absensi Manual</h3>
							</div>
							<div class="card-body">
								<?php if (!empty($message)) echo $message; ?>
								<form method="POST" action="?url=absen/simpan">
									<div class="mb-3">
										<label class="form-label fw-semibold">Nama (hanya yang belum absen hari ini)</label>
										<?php
										// Filter siswa yang belum absen hari ini (by NISN)
										$today = date('Y-m-d');
										$siswaBelumAbsen = [];
										// Pastikan variabel $db sudah dikirim dari controller ke view
										if (!empty($siswa) && isset($db) && $db instanceof mysqli) {
											$nisnSudahAbsen = [];
											$q = $db->query("SELECT nisn FROM absensi WHERE tanggal = '".$db->real_escape_string($today)."'");
											while ($row = $q->fetch_assoc()) {
												if (!empty($row['nisn'])) $nisnSudahAbsen[] = $row['nisn'];
											}
											foreach ($siswa as $u) {
												if (!in_array($u['nisn'], $nisnSudahAbsen)) {
													$siswaBelumAbsen[] = $u;
												}
											}
										} elseif (!empty($siswa) && (!isset($db) || !$db instanceof mysqli)) {
											echo '<div class="alert alert-danger">Koneksi database tidak tersedia. Pastikan variabel <b>$db</b> dikirim dari controller ke view.</div>';
										}
										?>
										<select name="uid" id="uidSelect" class="form-select" required>
											<?php if (empty($siswaBelumAbsen)): ?>
												<option value="">-- Semua user sudah absen hari ini --</option>
											<?php else: ?>
												<option value="">-- Pilih Nama --</option>
												<?php foreach ($siswaBelumAbsen as $u): ?>
													<option value="<?= htmlspecialchars($u['nisn']) ?>" data-nisn="<?= htmlspecialchars($u['nisn'] ?? '') ?>" data-kelas="<?= htmlspecialchars($u['kelas'] ?? '') ?>" data-nama="<?= htmlspecialchars($u['nama'] ?? '') ?>">
														<?= htmlspecialchars($u['nama']) ?>
													</option>
												<?php endforeach; ?>
											<?php endif; ?>
										</select>
									</div>
									<div class="mb-3">
										<label class="form-label fw-semibold">NISN</label>
										<input type="text" id="nisnInput" class="form-control bg-light" readonly>
										<input type="hidden" name="nisn" id="nisnHidden">
									</div>
									<div class="mb-3">
										<label class="form-label fw-semibold">Kelas</label>
										<input type="text" name="kelas" id="kelasInput" class="form-control bg-light" readonly>
									</div>
									<div class="mb-3">
										<label class="form-label fw-semibold">Status Kehadiran</label>
										<select name="status" class="form-select" required>
											<option value="Hadir">Hadir</option>
											<option value="Sakit">Sakit</option>
											<option value="Izin">Izin</option>
											<option value="Tidak Hadir">Tidak Hadir (Tanpa Keterangan)</option>
										</select>
									</div>
									<div class="mb-3">
										<label class="form-label fw-semibold">Alasan (jika tidak hadir)</label>
										<input type="text" name="alasan" class="form-control" placeholder="Alasan sakit/izin (opsional)">
									</div>
									<div class="mb-3">
										<button type="submit" class="btn btn-primary fw-bold w-100"<?= empty($siswa) ? ' disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
											<i class="fas fa-save me-2"></i>Simpan Absensi
										</button>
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
