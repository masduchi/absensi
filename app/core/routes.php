<?php
// Format: 'route' => ['Controller', 'method']
return [
    'scanqr' => ['Scanqr', 'index'],
    'scanqr/proses' => ['Scanqr', 'proses'],
    // Admin User CRUD (pakai users)
    'users' => ['Users', 'index'],
    'users/tambah' => ['Users', 'tambah'],
    'users/simpan' => ['Users', 'simpan'],
    'users/edit/([0-9]+)' => ['Users', 'edit'],
    'users/update/([0-9]+)' => ['Users', 'update'],
    'users/hapus/([0-9]+)' => ['Users', 'hapus'],
    'registrasi' => ['Registrasi', 'index'],
    'registrasi/simpan' => ['Registrasi', 'simpan'],
    'pengaturan' => ['Pengaturan', 'index'],
    'pengaturan/simpan' => ['Pengaturan', 'simpan'],
    // Laporan routes
    'laporan' => ['Laporan', 'index'],
    'laporan/export' => ['Laporan', 'export'],
    'laporan/export_bulanan' => ['Laporan', 'export_bulanan'],
    '' => ['Home', 'index'], // default route
    'home' => ['Home', 'index'],
    'auth/login' => ['Auth', 'login'],
    'auth/logout' => ['Auth', 'logout'],
    'admin/dashboard' => ['Admin', 'dashboard'],
    'monitor/data' => ['Monitor', 'data'],
    'siswa' => ['Siswa', 'index'],
    'siswa/tambah' => ['Siswa', 'tambah'],
    'siswa/edit' => ['Siswa', 'edit'],
    'siswa/edit/([0-9]+)' => ['Siswa', 'edit'],
    'siswa/delete' => ['Siswa', 'delete'],
    'siswa/delete/([0-9]+)' => ['Siswa', 'delete'],
    'siswa/import' => ['Siswa', 'import'],
    'siswa/template' => ['Siswa', 'template'],
    'siswa/download_template' => ['Siswa', 'download_template'],
    'siswa/delete_massal' => ['Siswa', 'delete_massal'],
    // Absensi manual
    'absen' => ['Absen', 'index'],
    'absen/simpan' => ['Absen', 'simpan'],
    // QR routes
    'qr' => ['Qr', 'index'],
    'qr/generate' => ['Qr', 'generate'],
    // Tambahkan route lain di sini
];
