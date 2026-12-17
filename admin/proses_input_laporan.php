<?php
include '../koneksi.php';

// Menangkap data dari form
$id_pelapor = $_POST['id_pelapor'];
$fasilitas = $_POST['fasilitas'];
$lokasi = $_POST['lokasi'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

// Status otomatis diset "Menunggu Verifikasi" saat baru diinput
$status = 'menunggu verifikasi';
$tanggal = date('Y-m-d H:i:s'); // Waktu saat ini

// Query untuk memasukkan data ke database
$query = "INSERT INTO data_pengaduan (id_pelapor, lokasi_fasilitas, kategori_kerusakan, deskripsi, tanggal_laporan, status_pengaduan) 
          VALUES ('$id_pelapor', '$lokasi', '$kategori', '$deskripsi', '$tanggal', '$status')";

if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, kembali ke halaman daftar pengaduan
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>