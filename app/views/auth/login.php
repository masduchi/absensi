<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RFID Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/rfid/public/assets/css/style.css">
</head>
<body class="min-h-screen bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding & Illustration -->
        <div class="hidden lg:flex lg:w-1/2 gradient-bg relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 w-20 h-20 border border-white rounded-full"></div>
                <div class="absolute top-32 right-20 w-16 h-16 border border-white rounded-full"></div>
                <div class="absolute bottom-20 left-20 w-12 h-12 border border-white rounded-full"></div>
                <div class="absolute bottom-40 right-10 w-24 h-24 border border-white rounded-full"></div>
            </div>
            <div class="flex flex-col justify-center items-center w-full p-12 relative z-10">
                <!-- Logo -->
                <div class="text-center mb-12 fade-in">
                    <?php
                    // Ambil pengaturan aplikasi
                    if (!isset($app_settings)) {
                        if (file_exists(__DIR__ . '/../../models/PengaturanModel.php')) {
                            require_once __DIR__ . '/../../models/PengaturanModel.php';
                            $pengaturanModel = new PengaturanModel();
                            $app_settings = $pengaturanModel->getAll();
                        } else {
                            $app_settings = [];
                        }
                    }
                    ?>
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-4 rounded-2xl mb-6 inline-block">
                        <?php if (!empty($app_settings['app_logo'])): ?>
                            <?php
                            $logoPath = $app_settings['app_logo'];
                            if (strpos($logoPath, 'http://') !== 0 && strpos($logoPath, 'https://') !== 0) {
                                if (strpos($logoPath, '/rfid/') !== 0) {
                                    $logoPath = '/rfid/' . ltrim($logoPath, '/');
                                }
                            }
                            ?>
                            <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" style="max-height:48px;max-width:100px;">
                        <?php else: ?>
                            <i class="fas fa-id-card text-white text-4xl"></i>
                        <?php endif; ?>
                    </div>
                    <h1 class="text-4xl font-bold text-white mb-2"><?php echo !empty($app_settings['app_name']) ? htmlspecialchars($app_settings['app_name']) : 'RFID Attendance'; ?></h1>
                    <p class="text-blue-100 text-lg"><?php echo !empty($app_settings['app_subtitle']) ? htmlspecialchars($app_settings['app_subtitle']) : 'Smart Attendance System'; ?></p>
                </div>
                <!-- Illustration -->
                <div class="floating mb-12">
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-2xl p-8 max-w-sm">
                        <div class="text-center">
                            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 w-24 h-16 rounded-lg mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-credit-card text-white text-2xl"></i>
                            </div>
                            <h3 class="text-white font-semibold mb-2">Tap & Go</h3>
                            <p class="text-blue-100 text-sm mb-4">Absen mudah dengan kartu RFID</p>
                            <!-- Demo Activity -->
                            <div class="space-y-2">
                                <div class="bg-white bg-opacity-20 rounded-lg p-2 flex items-center">
                                    <div class="w-2 h-2 bg-green-400 rounded-full mr-2 pulse-slow"></div>
                                    <span class="text-white text-xs">John - 08:00 WIB</span>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-2 flex items-center">
                                    <div class="w-2 h-2 bg-blue-400 rounded-full mr-2 pulse-slow"></div>
                                    <span class="text-white text-xs">Jane - 08:15 WIB</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-8 text-center text-white">
                    <div>
                        <div class="text-2xl font-bold">99.9%</div>
                        <div class="text-blue-100 text-sm">Akurasi</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">500+</div>
                        <div class="text-blue-100 text-sm">Perusahaan</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold">&lt;2s</div>
                        <div class="text-blue-100 text-sm">Respon</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-3 rounded-2xl inline-block mb-4">
                        <i class="fas fa-id-card text-white text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800">RFID Attendance</h1>
                    <p class="text-gray-600">Smart Attendance System</p>
                </div>
                <!-- Login Card -->
                <div class="bg-white rounded-2xl shadow-2xl p-8 fade-in">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
                        <p class="text-gray-600">Masuk ke dashboard admin Anda</p>
                    </div>
                    <!-- Login Form -->
                    <form class="space-y-6" method="post" autocomplete="off">
                        <?php if (!empty($data['err'])): ?>
                        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($data['err']); ?>
                        </div>
                        <?php endif; ?>
                        <!-- Email/Username Input -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user mr-2 text-gray-400"></i>Email atau Username
                            </label>
                            <input 
                                type="text" 
                                id="username" name="username"
                                class="input-focus w-full p-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" 
                                placeholder="Masukkan email atau username"
                                required
                                autofocus
                            >
                        </div>
                        <!-- Password Input -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock mr-2 text-gray-400"></i>Password
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password" name="password"
                                    class="input-focus w-full p-4 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" 
                                    placeholder="Masukkan password"
                                    required
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword()"
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                >
                                    <i id="password-icon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" onclick="showForgotPassword()" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                                Lupa password?
                            </a>
                        </div>
                        <!-- Login Button -->
                        <button 
                            type="submit"
                            id="login-btn"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Dashboard
                        </button>
                        <!-- Divider -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">atau</span>
                            </div>
                        </div>
                        <!-- Register Link -->
                        <div class="text-center">
                            <p class="text-gray-600">
                                Belum punya akun? 
                                <a href="#" onclick="showRegister()" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    Daftar sekarang
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
                <!-- Footer -->
                <div class="text-center mt-8 text-gray-500 text-sm">
                    <p>&copy; 2024 RFID Attendance. All rights reserved.</p>
                    <div class="flex justify-center space-x-4 mt-2">
                        <a href="#" class="hover:text-blue-600 transition-colors">Privacy Policy</a>
                        <span>•</span>
                        <a href="#" class="hover:text-blue-600 transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/rfid/public/assets/js/main.js"></script>
</body>
</html>
