<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pengaduan_kampus";

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);


if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>