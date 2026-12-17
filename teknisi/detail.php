<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$query = "SELECT p.*, t.status_penanganan 
          FROM data_pengaduan p 
          JOIN data_penanganan t ON p.id_pengaduan = t.id_pengaduan 
          WHERE p.id_pengaduan = '$id'";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">

    <nav class="navbar">
        <div class="logo-container">
            <img src="../img/logo-telu.jpg" class="logo-img">
        </div>
        <div class="nav-actions">
            <a href="dashboard.php" class="btn-akun">Kembali</a>
        </div>
    </nav>

    <section class="admin-page">
        <div class="admin-card">
            <h1>Informasi Laporan dari Admin</h1>
            <p><b>Nomor:</b> PGD-2026-<?= str_pad($data['id_pengaduan'], 4, "0", STR_PAD_LEFT); ?></p>
            <p><b>Fasilitas:</b> <?= $data['kategori_kerusakan']; ?></p>
            <p><b>Lokasi:</b> <?= $data['lokasi_fasilitas']; ?></p>
            <p><b>Deskripsi:</b> <?= $data['deskripsi']; ?></p>
            <p><b>Status Sekarang:</b> <?= $data['status_penanganan']; ?></p>

            <hr style="margin: 20px 0;">

            <!-- Jika masih ditugaskan, tampilkan tombol sedang dikerjakan -->
            <?php if ($data['status_penanganan'] == 'ditugaskan'): ?>
                <form action="proses_status.php" method="POST">
                    <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan']; ?>">
                    <input type="hidden" name="aksi" value="kerjakan">
                    <button type="submit" class="btn-submit">Konfirmasi: Sedang Dikerjakan</button>
                </form>

            <!-- Jika sedang dikerjakan, tampilkan tombol selesai -->
            <?php elseif ($data['status_penanganan'] == 'diproses'): ?>
            <p style="color:#17a2b8; margin-bottom:15px;">
                <i class="fas fa-clock"></i> Sedang diproses.
            </p>

            <form action="proses_status.php" method="POST">
                <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan']; ?>">
                <input type="hidden" name="aksi" value="selesai">

                <div style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Hasil Penanganan (Wajib)</label>
                    <textarea name="hasil_penanganan" rows="4" required 
                            placeholder="Contoh: Keran sudah diganti dan air mengalir normal"
                            style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"></textarea>
                </div>

                <button type="submit" class="btn-submit" style="background-color: green;">
                    Konfirmasi: Selesai Dikerjakan
                </button>
            </form>

            <!-- Jika sudah selesai -->
            <?php else: ?>
                <p style="color: green; font-weight: bold;">✓ Laporan ini sudah selesai dikerjakan.</p>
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