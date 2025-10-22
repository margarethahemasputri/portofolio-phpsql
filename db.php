<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";       // user MySQL
$pass = "";             // password user
$db   = "portofolioreta_php"; // database yang benar

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
