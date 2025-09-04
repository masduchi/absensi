<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFID Attendance - Monitor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/rfid/public/assets/css/style.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                        <?php
                        if (!function_exists('get_app_settings')) {
                            function get_app_settings() {
                                $settings = [];
                                if (file_exists(__DIR__ . '/../../models/PengaturanModel.php')) {
                                    require_once __DIR__ . '/../../models/PengaturanModel.php';
                                    $model = new PengaturanModel();
                                    $settings = $model->getAll();
                                }
                                return $settings;
                            }
                        }
                        $app_settings = get_app_settings();
                        if (!empty($app_settings['app_logo'])) {
                            $logoPath = $app_settings['app_logo'];
                            // If not an absolute URL, prepend base path
                            if (strpos($logoPath, 'http://') !== 0 && strpos($logoPath, 'https://') !== 0) {
                                // Only prepend if not already starting with /rfid/public/
                                if (strpos($logoPath, '/rfid/') !== 0) {
                                    $logoPath = '/rfid/' . ltrim($logoPath, '/');
                                }
                            }
                            echo '<img src="' . htmlspecialchars($logoPath) . '" alt="Logo" style="height:32px; margin-right:14px;">';
                        } else {
                            echo '<i class="fas fa-id-card text-white text-xl" style="margin-right:14px;"></i>';
                        }
                        ?>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">
                            <?php echo !empty($app_settings['app_name']) ? htmlspecialchars($app_settings['app_name']) : 'RFID Attendance'; ?>
                        </h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/rfid/public/index.php?url=scanqr" class="bg-gradient-to-r from-green-600 to-green-500 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 flex items-center">
                        <i class="fas fa-qrcode mr-2"></i><span class="hidden xs:inline">Scan QR</span><span class="inline xs:hidden">QR</span>
                    </a>
                    <a href="/rfid/public/index.php?url=auth/login" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 flex items-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content -->
    <main class="flex-1 p-4 lg:p-8">
        <div class="max-w-7xl mx-auto">
            <!-- Page Title -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Monitor Dashboard</h2>
                <p class="text-gray-600">Pantau aktivitas absensi secara real-time</p>
            </div>
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="card-hover bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Pengguna</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">
                                <?php
                                require_once __DIR__ . '/../../core/database.php';
                                $db = new Database();
                                $conn = $db->getConnection();
                                $res = $conn->query('SELECT COUNT(*) as total FROM siswa');
                                $totalPengguna = ($res && ($row = $res->fetch_assoc())) ? $row['total'] : 0;
                                echo number_format($totalPengguna);
                                ?>
                            </p>
                            <!--
                            <p class="text-green-500 text-sm mt-1">
                                <i class="fas fa-arrow-up mr-1"></i>+12% dari bulan lalu
                            </p>
                            -->
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-users text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                <?php
                // Query statistik absensi hari ini
                $today = date('Y-m-d');
                $absenTanggalField = 'tanggal';
                $resCek = $conn->query("SHOW COLUMNS FROM absensi LIKE 'tanggal'");
                if (!$resCek || $resCek->num_rows == 0) {
                    $absenTanggalField = 'created_at';
                }
                // Hadir hari ini
                $resHadir = $conn->query("SELECT COUNT(DISTINCT nisn) as total FROM absensi WHERE DATE($absenTanggalField) = '$today' AND status_datang = 'Hadir'");
                $totalHadir = ($resHadir && ($row = $resHadir->fetch_assoc())) ? $row['total'] : 0;
                // Terlambat hari ini
                $resTerlambat = $conn->query("SELECT COUNT(DISTINCT nisn) as total FROM absensi WHERE DATE($absenTanggalField) = '$today' AND status_datang = 'Terlambat'");
                $totalTerlambat = ($resTerlambat && ($row = $resTerlambat->fetch_assoc())) ? $row['total'] : 0;
                // Tidak hadir hari ini (dari siswa yang tidak ada absen hadir/terlambat hari ini)
                $resTidakHadir = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE nisn NOT IN (SELECT nisn FROM absensi WHERE DATE($absenTanggalField) = '$today' AND (status_datang = 'Hadir' OR status_datang = 'Terlambat'))");
                $totalTidakHadir = ($resTidakHadir && ($row = $resTidakHadir->fetch_assoc())) ? $row['total'] : 0;
                ?>
                <div class="card-hover bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Hadir Hari Ini</p>
                            <p class="text-3xl font-bold text-green-600 mt-2"><?php echo number_format($totalHadir); ?></p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-user-check text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="card-hover bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Terlambat Hari Ini</p>
                            <p class="text-3xl font-bold text-orange-600 mt-2"><?php echo number_format($totalTerlambat); ?></p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-full">
                            <i class="fas fa-clock text-orange-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="card-hover bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Tidak Hadir Hari Ini</p>
                            <p class="text-3xl font-bold text-red-600 mt-2"><?php echo number_format($totalTidakHadir); ?></p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-user-times text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Activity Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Activity -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Aktivitas Terbaru</h3>
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                        <div id="data" class="space-y-4">Memuat data absensi...</div>
                    </div>
                </div>
                <!-- Quick Stats -->
                <div class="space-y-6">
                    <!-- Today's Summary -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h4 class="font-bold text-gray-800 mb-4">Ringkasan Hari Ini</h4>
                        <div class="space-y-3">
                            <?php
                            // Tingkat kehadiran hari ini
                            $persenKehadiran = $totalPengguna > 0 ? ($totalHadir + $totalTerlambat) / $totalPengguna * 100 : 0;
                            // Cek kolom waktu masuk/pulang yang benar
                            $kolomMasuk = 'jam_masuk';
                            $kolomPulang = 'jam_pulang';
                            $cekMasuk = $conn->query("SHOW COLUMNS FROM absensi LIKE 'jam_masuk'");
                            if (!$cekMasuk || $cekMasuk->num_rows == 0) {
                                $cekMasuk2 = $conn->query("SHOW COLUMNS FROM absensi LIKE 'waktu_masuk'");
                                if ($cekMasuk2 && $cekMasuk2->num_rows > 0) {
                                    $kolomMasuk = 'waktu_masuk';
                                } else {
                                    $kolomMasuk = false;
                                }
                            }
                            $cekPulang = $conn->query("SHOW COLUMNS FROM absensi LIKE 'jam_pulang'");
                            if (!$cekPulang || $cekPulang->num_rows == 0) {
                                $cekPulang2 = $conn->query("SHOW COLUMNS FROM absensi LIKE 'waktu_pulang'");
                                if ($cekPulang2 && $cekPulang2->num_rows > 0) {
                                    $kolomPulang = 'waktu_pulang';
                                } else {
                                    $kolomPulang = false;
                                }
                            }
                            // Rata-rata waktu masuk
                            $avgMasuk = '-';
                            if ($kolomMasuk) {
                                $resAvgMasuk = $conn->query("SELECT AVG(TIME_TO_SEC($kolomMasuk)) as avg_sec FROM absensi WHERE DATE($absenTanggalField) = '$today' AND $kolomMasuk IS NOT NULL");
                                if ($resAvgMasuk && ($row = $resAvgMasuk->fetch_assoc()) && $row['avg_sec'] !== null) {
                                    $sec = (int)$row['avg_sec'];
                                    $h = floor($sec / 3600);
                                    $m = floor(($sec % 3600) / 60);
                                    $avgMasuk = sprintf('%02d:%02d WIB', $h, $m);
                                }
                            }
                            // Rata-rata waktu pulang
                            $avgPulang = '-';
                            if ($kolomPulang) {
                                $resAvgPulang = $conn->query("SELECT AVG(TIME_TO_SEC($kolomPulang)) as avg_sec FROM absensi WHERE DATE($absenTanggalField) = '$today' AND $kolomPulang IS NOT NULL");
                                if ($resAvgPulang && ($row = $resAvgPulang->fetch_assoc()) && $row['avg_sec'] !== null) {
                                    $sec = (int)$row['avg_sec'];
                                    $h = floor($sec / 3600);
                                    $m = floor(($sec % 3600) / 60);
                                    $avgPulang = sprintf('%02d:%02d WIB', $h, $m);
                                }
                            }
                            ?>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tingkat Kehadiran</span>
                                <span class="font-semibold text-green-600"><?php echo number_format($persenKehadiran, 1); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo $persenKehadiran; ?>%"></div>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-gray-600">Rata-rata Masuk</span>
                                <span class="font-semibold text-blue-600"><?php echo $avgMasuk; ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Rata-rata Keluar</span>
                                <span class="font-semibold text-purple-600"><?php echo $avgPulang; ?></span>
                            </div>
                        </div>
                    </div>
                    <!-- Device Status -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h4 class="font-bold text-gray-800 mb-4">Status Perangkat</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700">Reader Utama</span>
                                </div>
                                <span class="text-green-600 text-sm font-medium">Online</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700">Reader Lantai 2</span>
                                </div>
                                <span class="text-green-600 text-sm font-medium">Online</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700">Reader Parkir</span>
                                </div>
                                <span class="text-yellow-600 text-sm font-medium">Maintenance</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4 px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="max-w-screen-md mx-auto flex flex-col items-center justify-center">
                <p class="text-center text-gray-400 text-sm">
                    &copy; <?php echo date('Y'); ?>
                    <?php echo !empty($app_settings['app_name']) ? htmlspecialchars($app_settings['app_name']) : 'RFID Attendance'; ?>.
                    All rights reserved.
                </p>
        </div>
    </footer>
    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 transform transition-all">
            <div class="text-center mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Login ke Dashboard</h2>
                <p class="text-gray-600 mt-2">Masukkan kredensial Anda untuk mengakses sistem</p>
            </div>
            <form class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email atau Username</label>
                    <input type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan email atau username">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan password">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800">Lupa password?</a>
                </div>
                <button type="button" onclick="handleLogin()" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            <button onclick="closeLoginModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
    </div>
    <script src="/rfid/public/assets/js/main.js"></script>
</body>
</html>
