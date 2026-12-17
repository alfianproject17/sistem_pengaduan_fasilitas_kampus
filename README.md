# Sistem Pengaduan Fasilitas Kampus

Sistem informasi berbasis web untuk pengaduan dan penanganan kerusakan fasilitas kampus. Proyek ini dibangun menggunakan pendekatan terstruktur (DFD & ERD) untuk memenuhi tugas mata kuliah **Rekayasa Perangkat Lunak (RPL)**.

---


## Latar Belakang & Tujuan

Kerusakan fasilitas kampus (ruang kelas, laboratorium, toilet, dll.) sering sulit ditindaklanjuti karena pelaporan masih tersebar dan tidak terpantau. Sistem ini dibuat untuk:

- Menyediakan satu alur pengaduan yang terstruktur dari mahasiswa hingga selesai ditangani teknisi.
- Mencatat riwayat verifikasi admin, penugasan teknisi, dan hasil perbaikan.
- Memberikan transparansi status pengaduan kepada mahasiswa dan laporan penanganan kepada koordinator fasilitas.

---

## Fitur Utama

### Mahasiswa
- Registrasi dan login akun.
- Membuat laporan pengaduan kerusakan fasilitas.
- Melihat daftar laporan pribadi.
- Memantau status penanganan secara bertahap (Dikirim → Pengecekan Admin → Penanganan Teknisi).
- Melihat alasan apabila laporan ditolak.

### Admin
- Melihat daftar pengaduan masuk.
- Input laporan pengaduan (termasuk dari data Google Form/Spreadsheet).
- Memverifikasi laporan: menerima dan menugaskan teknisi, atau menolak dengan alasan.

### Teknisi
- Melihat daftar tugas penanganan yang ditugaskan admin.
- Memulai penanganan (status menjadi `diproses` dan mencatat `tanggal_mulai`).
- Mengisi hasil perbaikan (`hasil_penanganan`) dan menyelesaikan tugas (status menjadi `selesai` serta mencatat `tanggal_selesai`).

### Koordinator Fasilitas
- Memantau laporan pengaduan yang telah selesai ditangani teknisi.
- Melihat ringkasan penanganan lengkap dengan nama teknisi, tanggal mulai, tanggal selesai, dan hasil penanganan.

---

## Alur Utama Sistem

```text
Mahasiswa lapor → Admin verifikasi & tugaskan → Teknisi kerjakan → Koordinator terima laporan selesai
