# Absensi RFID

Aplikasi Absensi RFID adalah sistem absensi berbasis web yang menggunakan teknologi RFID dan QR Code untuk pencatatan kehadiran siswa. Sistem ini dilengkapi dengan fitur manajemen pengguna, laporan absensi, dan integrasi API WhatsApp.

## Fitur Utama

- Absensi menggunakan RFID dan QR Code
- Manajemen data siswa dan pengguna
- Laporan absensi harian/bulanan
- Pengaturan sistem dan monitoring
- Integrasi API WhatsApp untuk notifikasi
- Import data siswa dan pengguna via file
- Export laporan ke Excel

## Struktur Folder

```
app/
  controllers/      # Logika aplikasi (MVC Controller)
  models/           # Model database
  views/            # Tampilan web (HTML/PHP)
  core/             # File inti framework
public/
  index.php         # Entry point aplikasi
  api/              # Endpoint API absensi & WhatsApp
  assets/           # CSS, JS, gambar, font
vendor/             # Library pihak ketiga (Composer)
```

## Instalasi

1. **Clone repository** ke folder web server Anda (misal: `htdocs` untuk XAMPP).
2. **Import database** dari file `absensi.sql` ke MySQL.
3. **Install dependencies** dengan Composer:
   ```powershell
   composer install
   ```
4. **Konfigurasi koneksi database** di file `app/core/Database.php`.
5. **Jalankan aplikasi** melalui browser:
   ```
   http://localhost/rfid/public/
   ```

## Penggunaan

- **Login** sebagai admin atau user.
- **Scan RFID/QR** untuk absensi.
- **Kelola data siswa dan pengguna** melalui menu admin.
- **Lihat laporan absensi** dan export ke Excel.
- **Pengaturan sistem** tersedia di menu pengaturan.

## API

- Endpoint API tersedia di folder `public/api/`:
  - `api_absen.php`
  - `api_get_temp_uid.php`
  - `api_uid.php`
  - `test_wa_api.php`

## Kontribusi

Silakan buat pull request atau issue untuk perbaikan dan pengembangan fitur.

## Lisensi

Aplikasi ini menggunakan lisensi open source sesuai library yang digunakan.
