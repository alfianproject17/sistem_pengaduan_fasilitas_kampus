<?php
session_start();
// Panggil koneksi (ingat, file koneksi.php ada di luar folder admin, jadi pakai ../)
include '../koneksi.php';

// Ambil data pengaduan dari database
$query = "SELECT * FROM data_pengaduan";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - E-Complaint</title>
    <!-- Panggil FontAwesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo-container">
            <img src="../img/logo-telu.jpg" alt="Logo Telkom" class="logo-img">
        </div>
        <div class="nav-actions">
            <div class="profile-dropdown">
                <div class="profile-icon" id="btnProfil">👤</div>
                <div class="dropdown-menu" id="menuProfil">
                    <a href="#">👤 <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['email']); ?></a>
                    <a href="../login.php" style="color: red;">🚪 Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA ADMIN -->
    <section class="admin-page">
        <div class="admin-card">
            <h1><i class="fas fa-clipboard-list"></i> Daftar Pengaduan Masuk</h1>
            <div style="margin-bottom: 20px;">
                <a href="input_laporan.php" class="btn-verifikasi" style="background-color: #28a745;">
                    <i class="fas fa-plus"></i> Input Laporan dari G-Form
                </a>
            </div>
           
            <!-- TABEL PENGADUAN -->
            <div class="table-responsive">
                <table class="table-pengaduan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor PGD</th>
                            <th>Pelapor</th>
                            <th>Fasilitas</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                   <tbody>
                        <?php 
                        $no = 1;
                        // Lakukan perulangan untuk setiap data yang ada di database
                        while($row = mysqli_fetch_assoc($result)) : 
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong>PGD-2026-<?= str_pad($row['id_pengaduan'], 4, "0", STR_PAD_LEFT); ?></strong></td>
                                <td>Pelapor ID: <?= $row['id_pelapor']; ?></td>
                                <td><?= $row['kategori_kerusakan']; ?></td>
                                <td><?= $row['lokasi_fasilitas']; ?></td>
                                <td><span class="badge badge-warning"><?= $row['status_pengaduan']; ?></span></td>
                                <td>
                                    <a href="verifikasi.php?id=<?= $row['id_pengaduan']; ?>" class="btn-verifikasi"><i class="fas fa-search"></i> Verifikasi</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
          
        </div>
    </section>

       </section> <!-- Penutup admin-page -->

    <!-- TAMBAHKAN GARIS BAWAH INI -->
    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>


    <script src="../script.js"></script>
</body>
</html>