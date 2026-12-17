<?php
session_start();
include '../koneksi.php';

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 1;
$id_pengaduan = (int)$_GET['id'];

$query = "SELECT * FROM data_pengaduan 
          WHERE id_pengaduan = '$id_pengaduan' AND id_pelapor = '$id_user'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

$status = $data ? $data['status_pengaduan'] : 'belum_ada';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - E-Complaint</title>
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
            <a href="dashboard.html" class="btn-akun">Kembali</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
        <section class="status-page">
        <div class="status-card">
            <h1>Status Laporan Anda</h1>
            
            <?php if ($status == "belum_ada"): ?>
                <!-- Tampilan jika belum ada laporan -->
                <p style="text-align: center; color: #666; margin-top: 20px;">
                    Anda belum membuat laporan pengaduan.
                </p>
            <?php else: ?>
                <!-- Tampilan jika laporan ada -->
                <p class="subtitle">Nomor Pengaduan: <strong>PGD-2026-<?= str_pad($data['id_pengaduan'], 4, "0", STR_PAD_LEFT) ?></strong></p>
                    <?php if ($status == 'ditolak'): ?>
                        <div style="background:#ffe6e6; border:1px solid #dc3545; color:#b30000; padding:12px; border-radius:8px; margin-bottom:15px;">
                            <strong>Laporan Ditolak</strong><br>
                            Alasan: <?= htmlspecialchars($data['alasan_penolakan'] ? $data['alasan_penolakan'] : '-'); ?>
                        </div>
                    <?php endif; ?>
                <div class="tracking-container">
                    
                    <!-- FASE 1: Laporan Dikirim (Selalu Ceklis Hijau) -->
                    <div class="track-step completed">
                        <div class="step-icon"><i class="fas fa-check"></i></div>
                        <div class="step-text">
                            <h3>Laporan Dikirim</h3>
                            <p>Laporan berhasil masuk ke sistem.</p>
                        </div>
                    </div>

                    <!-- Garis Penghubung 1 -->
                    <div class="track-line <?= ($status == 'ditugaskan' || $status == 'selesai') ? 'active' : '' ?>"></div>

                    <!-- FASE 2: Pengecekan Admin -->
                    <!-- Cek status: Jika masih 'menunggu verifikasi', tampil biru. Jika sudah ditugaskan, tampil hijau -->
                    <div class="track-step <?= ($status == 'menunggu verifikasi') ? 'active' : (($status == 'ditugaskan' || $status == 'selesai') ? 'completed' : 'pending') ?>">
                        <div class="step-icon">
                            <?php if ($status == 'menunggu verifikasi'): ?>
                                <i class="fas fa-hourglass-half"></i>
                            <?php elseif ($status == 'ditolak'): ?>
                                <i class="fas fa-times"></i>
                            <?php else: ?>
                                <i class="fas fa-check"></i>
                            <?php endif; ?>
                        </div>
                        <div class="step-text">
                            <h3>Pengecekan Admin</h3>
                            <p>
                                <?php 
                                    if ($status == 'menunggu verifikasi') echo "Admin sedang memverifikasi laporan Anda.";
                                    elseif ($status == 'ditugaskan') echo "Laporan diterima dan telah ditugaskan ke teknisi.";
                                    elseif ($status == 'ditolak') echo "Laporan Anda ditolak oleh Admin. Alasan: " . htmlspecialchars($data['alasan_penolakan']);
                                    else echo "Selesai.";
                                ?>
                            </p>
                        </div>
                    </div>

                    <!-- Garis Penghubung 2 -->
                    <div class="track-line <?= ($status == 'selesai') ? 'active' : '' ?>"></div>

                    <!-- FASE 3: Penanganan Teknisi -->
                    <div class="track-step <?= ($status == 'selesai') ? 'completed' : 'pending' ?>">
                        <div class="step-icon">
                            <?php if ($status == 'selesai'): ?>
                                <i class="fas fa-check"></i>
                            <?php else: ?>
                                <i class="fas fa-lock"></i>
                            <?php endif; ?>
                        </div>
                        <div class="step-text">
                            <h3>Penanganan Teknisi</h3>
                            <p>
                                <?php 
                                    if ($status == 'selesai') echo "Perbaikan fasilitas telah selesai.";
                                    else echo "Menunggu penugasan teknisi.";
                                ?>
                            </p>
                        </div>
                    </div>

                </div>
            <?php endif; ?>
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