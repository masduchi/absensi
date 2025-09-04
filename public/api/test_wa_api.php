<?php
date_default_timezone_set('Asia/Jakarta');
// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "absensi"); // ganti jika nama database Anda berbeda
if ($mysqli->connect_errno) {
    die("Gagal koneksi MySQL: " . $mysqli->connect_error);
}
// Ambil pesan custom dari tabel settings
$wa_msg_datang = '';
$wa_msg_pulang = '';
$stmt = $mysqli->prepare("SELECT name, value FROM settings WHERE name IN ('wa_msg_datang','wa_msg_pulang')");
$stmt->execute();
$stmt->bind_result($name, $value);
while ($stmt->fetch()) {
    if ($name === 'wa_msg_datang') $wa_msg_datang = $value;
    if ($name === 'wa_msg_pulang') $wa_msg_pulang = $value;
}
$stmt->close();
if (!$wa_msg_datang) $wa_msg_datang = 'Terima kasih {nama}, Anda telah absen datang pada {waktu}.';
if (!$wa_msg_pulang) $wa_msg_pulang = 'Terima kasih {nama}, Anda telah absen pulang pada {waktu}.';
// Ambil semua user dan nomor HP
$result = $mysqli->query("SELECT nama, nomor_hp FROM users WHERE nomor_hp IS NOT NULL AND nomor_hp != ''");
while ($row = $result->fetch_assoc()) {
    $nama = $row['nama'];
    $nomor_hp = preg_replace('/[^0-9]/', '', $row['nomor_hp']);
    if (substr($nomor_hp, 0, 2) !== '08') continue; // hanya kirim jika format 08xxxxxxxxxx
    // Kirim pesan datang
    $msg_datang = str_replace(['{nama}', '{waktu}'], [$nama, date('H:i')], $wa_msg_datang);
    $url = 'http://wa.smalista.sch.id/send-message';
    $data = [
        'number' => $nomor_hp,
        'message' => $msg_datang
    ];
    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data),
            'timeout' => 5
        ]
    ];
    $context  = stream_context_create($options);
    $resultSend = @file_get_contents($url, false, $context);
    if ($resultSend === FALSE) {
        echo "Gagal kirim pesan datang ke $nomor_hp<br>";
    } else {
        echo "Respon API datang ke $nomor_hp: $resultSend<br>";
    }
    // Kirim pesan pulang
    $msg_pulang = str_replace(['{nama}', '{waktu}'], [$nama, date('H:i')], $wa_msg_pulang);
    $data['message'] = $msg_pulang;
    $options['http']['content'] = http_build_query($data);
    $context  = stream_context_create($options);
    $resultSend = @file_get_contents($url, false, $context);
    if ($resultSend === FALSE) {
        echo "Gagal kirim pesan pulang ke $nomor_hp<br>";
    } else {
        echo "Respon API pulang ke $nomor_hp: $resultSend<br>";
    }
}
$mysqli->close();
