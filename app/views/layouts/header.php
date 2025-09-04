
<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php
        // Ambil pengaturan aplikasi
        if (!function_exists('get_app_settings')) {
                function get_app_settings() {
                        $settings = [];
                        if (file_exists(__DIR__ . '/../../../models/PengaturanModel.php')) {
                                require_once __DIR__ . '/../../../models/PengaturanModel.php';
                                $model = new PengaturanModel();
                                $settings = $model->getAll();
                        }
                        return $settings;
                }
        }
        $app_settings = get_app_settings();
        ?>
        <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : ($app_settings['app_name'] ?? 'Admin Dashboard') ?></title>
        <?php if (!empty($app_settings['app_favicon'])): ?>
        <link rel="icon" type="image/x-icon" href="<?= htmlspecialchars($app_settings['app_favicon']) ?>">
        <?php endif; ?>
        <link rel="stylesheet" href="/rfid/public/assets/vendor/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="/rfid/public/assets/vendor/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="/rfid/public/assets/vendor/kaiadmin/kaiadmin.min.css">
        <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
  <link rel="stylesheet" href="/rfid/public/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/rfid/public/assets/css/plugins.min.css" />
  <link rel="stylesheet" href="/rfid/public/assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="/rfid/public/assets/css/demo.css" />
    </head>
<body>
  <!-- Main Header -->
  <!-- (Logo-header dan tombol toggle dipindah ke sidebar) -->
