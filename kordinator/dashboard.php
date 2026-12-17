<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['peran'] != 'Koordinator Fasilitas') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT p.*, t.id_teknisi, t.hasil_penanganan, t.tanggal_mulai, t.tanggal_selesai, u.nama_lengkap
          FROM data_pengaduan p
          INNER JOIN data_penanganan t ON p.id_pengaduan = t.id_pengaduan
          LEFT JOIN data_pengguna u ON t.id_teknisi = u.id_user
          WHERE p.status_pengaduan = 'selesai'
          GROUP BY p.id_pengaduan
          ORDER BY p.id_pengaduan DESC";
          

$result = mysqli_query($koneksi, $query);

$total_selesai = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Koordinator - E-Complaint</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

    <nav class="navbar">
        <div class="logo-container">
            <img src="../img/logo-telu.jpg" alt="Logo Telkom" class="logo-img">
        </div>
        <div class="nav-actions">
            <a href="../login.php" class="btn-akun">Logout</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

    <section class="admin-page">
        <div class="admin-card">
            <h1><i class="fas fa-clipboard-check"></i> Laporan Penanganan Selesai</h1>
            <p style="color:#666; margin-bottom:20px;">
                Ringkasan laporan pengaduan yang telah selesai ditangani teknisi (Total: <strong><?= $total_selesai; ?></strong>).
            </p>

            <div class="table-responsive">
                <table class="table-pengaduan">
                   <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor PGD</th>
                            <th>Fasilitas</th>
                            <th>Lokasi</th>
                            <th>Teknisi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Hasil Penanganan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; if ($total_selesai > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong>PGD-2026-<?= str_pad($row['id_pengaduan'], 4, "0", STR_PAD_LEFT); ?></strong></td>
                                <td><?= htmlspecialchars($row['kategori_kerusakan']); ?></td>
                                <td><?= htmlspecialchars($row['lokasi_fasilitas']); ?></td>
                                <td><?= htmlspecialchars($row['nama_lengkap'] ? $row['nama_lengkap'] : 'Teknisi ID: ' . $row['id_teknisi']); ?></td>
                                <td><?= $row['tanggal_mulai'] && $row['tanggal_mulai'] != '0000-00-00 00:00:00' ? $row['tanggal_mulai'] : '-'; ?></td>
                                <td><?= $row['tanggal_selesai'] && $row['tanggal_selesai'] != '0000-00-00 00:00:00' ? $row['tanggal_selesai'] : '-'; ?></td>
                                <td><?= $row['hasil_penanganan'] ? nl2br(htmlspecialchars($row['hasil_penanganan'])) : '-'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align:center; padding:25px; color:#888;">
                                    Belum ada laporan yang selesai ditangani teknisi.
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
    <script src="../script.js"></script>
</body>
</html>