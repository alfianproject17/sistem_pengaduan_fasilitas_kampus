<?php
session_start();
include '../koneksi.php';

// Ambil ID dari URL
$id_pengaduan = $_GET['id'];

// Ambil data pengaduan berdasarkan ID
$query = "SELECT * FROM data_pengaduan WHERE id_pengaduan = '$id_pengaduan'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    die("Data pengaduan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pengaduan - Admin</title>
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
            <a href="admin.html" class="btn-akun">Kembali ke Daftar</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

        <!-- KONTEN FORM VERIFIKASI -->
    <section class="admin-page">
        <div class="admin-card verifikasi-card">
            <h1><i class="fas fa-file-signature"></i> Verifikasi Pengaduan</h1>
            <p class="subtitle">Nomor Pengaduan: <strong>PGD-2026-<?= str_pad($data['id_pengaduan'], 4, "0", STR_PAD_LEFT) ?></strong></p>

            <!-- KITA BAGI MENJADI 2 KOLOM DI SINI -->
            <div class="verifikasi-layout">
                
                <!-- KOLOM KIRI: DETAIL LAPORAN -->
                <div class="detail-box">
                    <h3 style="color: #333; margin-bottom: 15px; font-size: 16px;">Detail Laporan</h3>
                    <div class="detail-row">
                        <span class="label">Nama Pelapor</span>
                        <span class="value">Pelapor ID: <?= $data['id_pelapor'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Fasilitas</span>
                        <span class="value"><?= $data['kategori_kerusakan'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Lokasi</span>
                       <span class="value"><?= $data['lokasi_fasilitas'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Deskripsi</span>
                        <span class="value"><?= $data['deskripsi'] ?></span>
                    </div>
                </div>

                <!-- KOLOM KANAN: KEPUTUSAN ADMIN -->
                <div class="decision-box">
                    <form class="form-verifikasi" action="proses_verifikasi.php" method="POST">
                        <h3>Keputusan Admin</h3>
                        <input type="hidden" name="id_pengaduan" value="<?= $data['id_pengaduan'] ?>">

                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="keputusan" value="terima" id="radioTerima" checked>
                                <span>Terima Laporan</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="keputusan" value="tolak" id="radioTolak">
                                <span>Tolak Laporan</span>
                            </label>
                        </div>

                        <div class="action-box" id="boxTerima">
                            <label>Pilih Teknisi:</label>
                          <select id="pilihTeknisi" name="pilihTeknisi" required>
                            <option value="" disabled selected>-- Pilih Teknisi --</option>
                            <option value="3">Teknisi Joko (Elektronik)</option>
                            <option value="4">Teknisi Rudi (Furniture)</option>
                            <option value="5">Teknisi Andi (Umum)</option>
                        </select>
                        </div>

                        <div class="action-box" id="boxTolak" style="display: none;">
                            <label>Alasan Penolakan:</label>
                            <textarea id="alasanTolak" name="alasanTolak" placeholder="Tulis alasan..."></textarea>
                        </div>

                        <div class="form-action" style="margin-top: 20px;">
                            <button type="submit" class="btn-submit-laporan">Simpan Keputusan</button>
                        </div>
                    </form>
                </div>

            </div>
            <!-- AKHIR DARI 2 KOLOM -->

        </div>
    </section>

    <!-- TAMBAHKAN GARIS BAWAH INI -->
    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>


    <script src="../script.js"></script>

     <script>
        const radioTerima = document.getElementById('radioTerima');
        const radioTolak  = document.getElementById('radioTolak');
        const boxTerima   = document.getElementById('boxTerima');
        const boxTolak    = document.getElementById('boxTolak');
        const alasanTolak = document.getElementById('alasanTolak');

        radioTerima.addEventListener('change', function () {
            if (this.checked) {
                boxTerima.style.display = 'block';
                boxTolak.style.display = 'none';
                alasanTolak.required = false;
            }
        });

        radioTolak.addEventListener('change', function () {
            if (this.checked) {
                boxTerima.style.display = 'none';
                boxTolak.style.display = 'block';
                alasanTolak.required = true;
            }
        });
    </script>
</body>
</html>