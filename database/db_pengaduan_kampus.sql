-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 06:08 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pengaduan_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_penanganan`
--

CREATE TABLE `data_penanganan` (
  `id_penanganan` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_teknisi` int(11) NOT NULL,
  `status_penanganan` varchar(50) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tangal_selesai` date NOT NULL,
  `hasil_penanganan` text NOT NULL,
  `tanggal_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_penanganan`
--

INSERT INTO `data_penanganan` (`id_penanganan`, `id_pengaduan`, `id_teknisi`, `status_penanganan`, `tanggal_mulai`, `tangal_selesai`, `hasil_penanganan`, `tanggal_selesai`) VALUES
(1, 3, 1, 'ditugaskan', '0000-00-00', '0000-00-00', '', NULL),
(4, 4, 3, 'selesai', '0000-00-00', '0000-00-00', '', NULL),
(8, 5, 3, 'selesai', '0000-00-00', '0000-00-00', '', NULL),
(11, 7, 4, 'selesai', '2026-12-17', '0000-00-00', 'meja sudah di betulkan dgn rapih,dan siap dipakai kembali', '2026-12-17 04:53:21');

-- --------------------------------------------------------

--
-- Table structure for table `data_pengaduan`
--

CREATE TABLE `data_pengaduan` (
  `id_pengaduan` int(11) NOT NULL,
  `id_pelapor` int(11) NOT NULL,
  `lokasi_fasilitas` varchar(100) NOT NULL,
  `kategori_kerusakan` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `status_pengaduan` varchar(50) NOT NULL,
  `alasan_penolakan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_pengaduan`
--

INSERT INTO `data_pengaduan` (`id_pengaduan`, `id_pelapor`, `lokasi_fasilitas`, `kategori_kerusakan`, `deskripsi`, `tanggal_laporan`, `status_pengaduan`, `alasan_penolakan`) VALUES
(4, 1, 'toilet lantai 2', 'Sipil', 'keran air tidak menyala', '2026-12-06', 'selesai', ''),
(5, 1, 'lab komputer', 'Elektronik', 'komputer tidak meyala', '2026-12-17', 'selesai', ''),
(6, 8, '303', 'Elektronik', 'ac tidak menyala', '2026-12-17', 'ditolak', 'mhon maaf kampus masih belum membetulakn ac tersebut'),
(7, 8, '401', 'Furniture', 'meja copot', '2026-12-17', 'selesai', '');

-- --------------------------------------------------------

--
-- Table structure for table `data_pengguna`
--

CREATE TABLE `data_pengguna` (
  `id_user` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `peran` varchar(50) NOT NULL,
  `tanggal_daftar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_pengguna`
--

INSERT INTO `data_pengguna` (`id_user`, `email`, `password`, `nama_lengkap`, `peran`, `tanggal_daftar`) VALUES
(1, 'alfianyudhiarta3@gmail.com', '$2y$12$GaVtGBcKne9pGKjQoP1BnuiFgxgbPOEmyJheqmktJXreuxGtwPmaO', 'alfian', 'Mahasiswa', '0000-00-00'),
(2, 'admin@123', '$2y$12$D1cHcgawEOApNH6k6JgGnuq.7XjAOKwCM1v9nQ.myq0UfelifW1qS', '', 'Admin', '0000-00-00'),
(3, 'jokokampus@123', '$2y$12$L5jSEb9e/2djEAsxecTKzO8n313BjXKTY5dhgAy8x1v6edOdoKkM6', 'joko elektronik', 'Teknisi', '0000-00-00'),
(4, 'rudikampus@123', '$2y$12$eMZO1gJMMl1aTnOZHPI9ZedVnanAEssIhYWAgZ8CsROOHHmxpF5HG', 'rudi furniture', 'Teknisi', '0000-00-00'),
(5, 'andikampus@123', '$2y$12$csLg3sgWbecmEpRFdWUCXeq7Y1DZnqkOR1yxg2vhkkENyGiwN8Pde', 'andi umum', 'Teknisi', '0000-00-00'),
(7, 'kordinator@123', '$2y$12$fd1clXE0lmxp8nter/B4oeyOPeZaOauXJLij80rHy0ABOvS4XdwyG', '', 'Koordinator Fasilitas', '0000-00-00'),
(8, 'yudimahasiswa@123', '$2y$12$ewJl5K62TkVs7L48P0feluO9X0SXEdZXIcekI2mF.WfC6l.vTjeB6', 'yudi', 'Mahasiswa', '2026-12-17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_penanganan`
--
ALTER TABLE `data_penanganan`
  ADD PRIMARY KEY (`id_penanganan`);

--
-- Indexes for table `data_pengaduan`
--
ALTER TABLE `data_pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`);

--
-- Indexes for table `data_pengguna`
--
ALTER TABLE `data_pengguna`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_penanganan`
--
ALTER TABLE `data_penanganan`
  MODIFY `id_penanganan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `data_pengaduan`
--
ALTER TABLE `data_pengaduan`
  MODIFY `id_pengaduan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `data_pengguna`
--
ALTER TABLE `data_pengguna`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
