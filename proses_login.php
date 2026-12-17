<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Cari user berdasarkan email
$query = "SELECT * FROM data_pengguna WHERE email = '$email'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

// Cek apakah email ditemukan dan password-nya cocok
if ($user && password_verify($password, $user['password'])) {
    
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['peran'] = $user['peran'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

       // Arahkan sesuai peran
    if ($user['peran'] == 'Admin') {
        header("Location: admin/index.php");
        exit();
    } elseif ($user['peran'] == 'Mahasiswa') {
        header("Location: mahasiswa/dashboard.html");
        exit();
    } elseif ($user['peran'] == 'Teknisi') {
        header("Location: teknisi/dashboard.php");
        exit();
    } elseif ($user['peran'] == 'Koordinator Fasilitas') {
        header("Location: kordinator/dashboard.php");
        exit();
    } else {
        header("Location: login.php");
        exit();
    }

} else {
    // Jika email/password salah
    header("Location: login.php?error=1");
    exit();
}
?>

