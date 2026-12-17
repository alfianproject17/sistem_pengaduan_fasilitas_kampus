<?php
session_start();
include '../koneksi.php';

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;

$query = "SELECT * FROM data_pengaduan WHERE id_pelapor = '$id_user' ORDER BY id_pengaduan DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Laporan Saya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

    <nav class="navbar">
        <div class="logo-container">
            <img src="../img/logo-telu.jpg" alt="Logo Telkom" class="logo-img">
        </div>
        <div class="nav-actions">
            <a href="dashboard.html" class="btn-akun">Kembali</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

    <section class="admin-page">
        <div class="admin-card">
            <h1><i class="fas fa-list"></i> Daftar Laporan Anda</h1>
            <p style="color:#666; margin-bottom:15px;">Pilih laporan untuk melihat status penanganannya.</p>

            <div class="table-responsive">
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
                        <?php $no = 1; if (mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong>PGD-2026-<?= str_pad($row['id_pengaduan'], 4, "0", STR_PAD_LEFT); ?></strong></td>
                                <td><?= $row['kategori_kerusakan']; ?></td>
                                <td><?= $row['lokasi_fasilitas']; ?></td>
                                <td><span class="badge badge-warning"><?= $row['status_pengaduan']; ?></span></td>
                                <td>
                                    <a href="cek-status.php?id=<?= $row['id_pengaduan']; ?>" class="btn-verifikasi">
                                        <i class="fas fa-search"></i> Cek Status
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding:25px; color:#888;">
                                    Anda belum membuat laporan pengaduan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>
</body>
</html>