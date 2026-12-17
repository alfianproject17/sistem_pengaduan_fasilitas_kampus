<?php
include 'koneksi.php';

$email        = $_POST['email'];
$password     = $_POST['password'];
$peran        = $_POST['peran'];
$nama_lengkap = $_POST['nama_lengkap'];

// Enkripsi password
$password_aman = password_hash($password, PASSWORD_DEFAULT);

// Tanggal daftar otomatis (format Y-m-d untuk kolom DATE)
$tanggal_daftar = date('Y-m-d');

// Escape agar aman dari tanda kutip
$email_aman = mysqli_real_escape_string($koneksi, $email);
$nama_aman  = mysqli_real_escape_string($koneksi, $nama_lengkap);
$peran_aman = mysqli_real_escape_string($koneksi, $peran);

$query = "INSERT INTO data_pengguna 
          (email, password, nama_lengkap, peran, tanggal_daftar) 
          VALUES 
          ('$email_aman', '$password_aman', '$nama_aman', '$peran_aman', '$tanggal_daftar')";

if (mysqli_query($koneksi, $query)) {
    header("Location: login.php");
    exit();
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>