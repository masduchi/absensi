
    <footer class="footer">
        <div class="container-fluid d-flex flex-column align-items-center justify-content-center py-2">
            <div class="copyright text-center w-100">
                <?php
                if (!empty($app_settings['app_name'])) {
                    echo '<span class="fw-bold">' . htmlspecialchars($app_settings['app_name']) . '</span>';
                } else {
                    // fallback jika $app_settings belum tersedia
                    require_once dirname(__DIR__, 2) . '/models/PengaturanModel.php';
                    $pengaturanModel = new PengaturanModel();
                    $appName = $pengaturanModel->get('app_name', 'RFID Absensi');
                    echo '<span class="fw-bold">' . htmlspecialchars($appName) . '</span>';
                }
                ?>
                &nbsp;&copy; <?php echo date('Y'); ?>
            </div>
        </div>
    </footer>
    <!-- Core JS Files -->
        <script src="/rfid/public/assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="/rfid/public/assets/js/core/popper.min.js"></script>
        <script src="/rfid/public/assets/js/core/bootstrap.min.js"></script>
        <script src="/rfid/public/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
        <script src="/rfid/public/assets/js/kaiadmin.min.js"></script>
        <script src="/rfid/public/assets/js/main.js"></script>
    </body>
    </html>
