<?php
session_start();
include '../koneksi.php';

$id   = $_POST['id_pengaduan'];
$aksi = $_POST['aksi'];
$waktu = date('Y-m-d H:i:s');

if ($aksi == 'kerjakan') {
    mysqli_query($koneksi, "UPDATE data_penanganan 
                            SET status_penanganan = 'diproses', tanggal_mulai = '$waktu' 
                            WHERE id_pengaduan = '$id'");
    mysqli_query($koneksi, "UPDATE data_pengaduan 
                            SET status_pengaduan = 'diproses' 
                            WHERE id_pengaduan = '$id'");

} elseif ($aksi == 'selesai') {
    $hasil = mysqli_real_escape_string($koneksi, $_POST['hasil_penanganan']);

    mysqli_query($koneksi, "UPDATE data_penanganan 
                            SET status_penanganan = 'selesai', 
                                tanggal_selesai = '$waktu', 
                                hasil_penanganan = '$hasil' 
                            WHERE id_pengaduan = '$id'");
    mysqli_query($koneksi, "UPDATE data_pengaduan 
                            SET status_pengaduan = 'selesai' 
                            WHERE id_pengaduan = '$id'");
}

header("Location: detail.php?id=$id");
exit();
?>