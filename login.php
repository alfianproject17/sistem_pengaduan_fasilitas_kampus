<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Complaint Telkom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo-container">
            <img src="img/logo-telu.jpg" alt="Logo Telkom" class="logo-img">
        </div>
        
    
    </nav>

    <!-- KONTEN UTAMA MERAH -->
    <section class="login-hero">
        
        
        <div class="hero-text">
            <!-- 1. TAMPILAN AWAL -->
            <div id="tampilanAwal">
                <h1>layanan<br>pengaduan<br>fasilitas<br>kampus</h1>
                <div class="hero-buttons">
                    <button id="btnDaftar" class="btn-outline">Daftar</button>
                    <button id="btnMasuk" class="btn-solid">Masuk</button>
                </div>
            </div>

            <!-- 2. TAMPILAN FORM  -->
            <div id="tampilanForm" class="form-container" style="display: none;">
                 <span id="btnTutupForm" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #888;">&times;</span>
    
                <h2 id="judulForm">Masuk ke Akun</h2>
                <?php if(isset($_GET['error'])): ?>
                    <p style="color: red; text-align: center; margin-bottom: 10px; font-size: 14px;">Email atau Password salah!</p>
                <?php endif; ?>
                <form id="formIsian" action="" method="POST">

                    <!-- INPUT NAMA LENGKAP (muncul saat Daftar) -->
                    <div class="input-group" id="groupNama" style="display: none;">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email kampus" required>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    </div>

                    <!-- Pilihan Peran -->
                    <div class="input-group" id="groupPeran">
                        <label for="peran">Daftar Sebagai</label>
                        <select id="peran" name="peran" required>
                            <option value="" disabled selected>-- Pilih Peran --</option>
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Teknisi">Teknisi</option>
                            <option value="Admin">Admin</option>
                            <option value="Koordinator Fasilitas">Koordinator Fasilitas</option>
                        </select>
                    </div>

                    <button type="submit" id="btnSubmitForm" class="btn-submit">Masuk</button>
                    <button type="button" id="btnBatal" class="btn-batal">Batal</button>
                </form>
            </div>
        </div>
        
        <!-- SISI KANAN: Gambar Ilustrasi -->
        <div id="gambarIlustrasi" class="hero-image">
            <img src="img/ilustrasi-login.png" alt="Ilustrasi Layanan" class="login-img">
        </div>

    </section>

    <!-- GARIS BAWAH -->
    <div class="bottom-slider">
        <div class="line black"></div>
        <div class="line red"></div>
        <div class="line black"></div>
    </div>

    <script src="script.js"></script>
</body>
</html>