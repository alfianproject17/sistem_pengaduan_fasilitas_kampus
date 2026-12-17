<?php
include '../koneksi.php';
$q_mhs = mysqli_query($koneksi, "SELECT id_user, nama_lengkap, email FROM data_pengguna WHERE peran = 'Mahasiswa'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Laporan - Admin</title>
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
            <a href="index.php" class="btn-akun">Kembali ke Daftar</a>
            <div class="profile-icon">👤</div>
        </div>
    </nav>

    <!-- KONTEN FORM -->
    <section class="admin-page verifikasi-page">
        <div class="admin-card verifikasi-card">
            <h1><i class="fas fa-file-import"></i> Input Laporan Baru</h1>
           <!-- TOMBOL LINK KE SPREADSHEET -->
            <div style="margin-bottom: 20px;">
                <a href="https://docs.google.com/spreadsheets/d/1ONUKIsQz-bMo-DHUHjmr-Y1pEM-2m6MPdK6S2NIy7Rw/edit?resourcekey=&gid=281638664#gid=281638664" target="_blank" style="display: inline-block; background-color: #1a73e8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    <i class="fas fa-external-link-alt"></i> Buka Spreadsheet Google Form
                </a>
            </div>
            <form action="proses_input_laporan.php" method="POST">
                
                <!-- ID Pelapor (Simulasi, karena tabel user belum banyak) -->
               <div class="detail-row" style="display: block; border: none; padding: 0; margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #444;">Pelapor (Mahasiswa)</label>
                    <select name="id_pelapor" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px;">
                        <option value="" disabled selected>-- Pilih Mahasiswa Pelapor --</option>
                        <?php while($mhs = mysqli_fetch_assoc($q_mhs)): ?>
                            <option value="<?= $mhs['id_user']; ?>">
                                <?= htmlspecialchars($mhs['nama_lengkap'] ? $mhs['nama_lengkap'] : $mhs['email']); ?> (ID: <?= $mhs['id_user']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Fasilitas -->
                <div class="detail-row" style="display: block; border: none; padding: 0; margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #444;">Fasilitas yang Rusak</label>
                    <input type="text" name="fasilitas" placeholder="Contoh: AC, Kursi, Proyektor" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <!-- Lokasi -->
                <div class="detail-row" style="display: block; border: none; padding: 0; margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #444;">Lokasi Spesifik</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Lab 1, Gedung A" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <!-- Kategori -->
                <div class="detail-row" style="display: block; border: none; padding: 0; margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #444;">Kategori Kerusakan</label>
                    <select name="kategori" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px;">
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik (AC, Proyektor, Lampu)</option>
                        <option value="Furniture">Furniture (Kursi, Meja, Pintu)</option>
                        <option value="Sipil">Sipil (Bocor, Plafon, Dinding)</option>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="detail-row" style="display: block; border: none; padding: 0; margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #444;">Deskripsi Kerusakan</label>
                    <textarea name="deskripsi" rows="4" placeholder="Tulis detail kerusakan dari Google Form..." required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Poppins', sans-serif;"></textarea>
                </div>

                <div class="form-action" style="text-align: center;">
                    <button type="submit" class="btn-submit-laporan" style="width: 100%;">Simpan Laporan ke Sistem</button>
                </div>
            </form>
        </div>
    </section>

    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>

</body>
</html>