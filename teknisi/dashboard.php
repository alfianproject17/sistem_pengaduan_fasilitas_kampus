<?php
session_start();
include '../koneksi.php';

// Pastikan yang buka adalah Teknisi
if (!isset($_SESSION['id_user']) || $_SESSION['peran'] != 'Teknisi') {
    header("Location: ../login.php");
    exit();
}

$id_teknisi = $_SESSION['id_user'];

$query = "SELECT p.*, t.status_penanganan 
          FROM data_pengaduan p 
          JOIN data_penanganan t ON p.id_pengaduan = t.id_pengaduan 
          WHERE t.id_teknisi = '$id_teknisi' 
          ORDER BY p.id_pengaduan DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Teknisi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

    <nav class="navbar">
        <div class="logo-container">
            <img src="../img/logo-telu.jpg" class="logo-img">
        </div>
        <div class="nav-actions">
           <a href="../login.php" class="btn-akun">Logout</a>
        </div>
    </nav>

    <section class="admin-page">
        <div class="admin-card">
            <h1><i class="fas fa-tools"></i> Laporan Masuk</h1>
            <table class="table-pengaduan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor PGD</th>
                        <th>Fasilitas</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>PGD-2026-<?= str_pad($row['id_pengaduan'], 4, "0", STR_PAD_LEFT); ?></td>
                        <td><?= $row['kategori_kerusakan']; ?></td>
                        <td><?= $row['lokasi_fasilitas']; ?></td>
                        <td><span class="badge badge-warning"><?= $row['status_penanganan']; ?></span></td>
                        <td>
                            <a href="detail.php?id=<?= $row['id_pengaduan']; ?>" class="btn-verifikasi">Lihat Laporan</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
 <!-- GARIS BAWAH -->
    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>

    <script src="../script.js"></script>
</body>
</html>