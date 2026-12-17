<?php
include '../koneksi.php';

$id_pengaduan = $_POST['id_pengaduan'];
$keputusan = $_POST['keputusan'];

if ($keputusan == 'terima') {
    $teknisi = $_POST['pilihTeknisi'];
    
    // 1. Update status pengaduan
    $query = "UPDATE data_pengaduan SET status_pengaduan = 'ditugaskan' WHERE id_pengaduan = '$id_pengaduan'";
    $eksekusi = mysqli_query($koneksi, $query);
    
    // Jika gagal, tampilkan error
    if (!$eksekusi) {
        die("Gagal update status: " . mysqli_error($koneksi));
    }
    
    // 2. Insert ke tabel penanganan
   $cek = mysqli_query($koneksi, "SELECT id_penanganan FROM data_penanganan WHERE id_pengaduan = '$id_pengaduan'");
    if (mysqli_num_rows($cek) > 0) {
        $query_penanganan = "UPDATE data_penanganan 
                            SET id_teknisi = '$teknisi', status_penanganan = 'ditugaskan' 
                            WHERE id_pengaduan = '$id_pengaduan'";
    } else {
        $query_penanganan = "INSERT INTO data_penanganan (id_pengaduan, id_teknisi, status_penanganan) 
                            VALUES ('$id_pengaduan', '$teknisi', 'ditugaskan')";
    }
    $eksekusi2 = mysqli_query($koneksi, $query_penanganan);
} else {
    // Jika ditolak, ubah status jadi 'ditolak' dan simpan alasannya
    $alasan = mysqli_real_escape_string($koneksi, $_POST['alasanTolak']);

    $query = "UPDATE data_pengaduan 
              SET status_pengaduan = 'ditolak', alasan_penolakan = '$alasan' 
              WHERE id_pengaduan = '$id_pengaduan'";
    mysqli_query($koneksi, $query);
}
// Kembali ke halaman admin
header("Location: index.php");
exit();
?>