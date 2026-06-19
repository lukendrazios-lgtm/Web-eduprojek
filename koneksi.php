<?php
// Konfigurasi Database MySQL
$host = "localhost";
$user = "ifummiid_kelasc";
$pass = "pemweb_db_c";
$db   = "ifummiid_kelasc";

// Membuat koneksi ke database menggunakan mysqli
$conn = mysqli_connect($host, $user, $pass, $db);

// Periksa koneksi
if (!$conn) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi ke database gagal: ' . mysqli_connect_error()
    ]);
    exit();
}
?>