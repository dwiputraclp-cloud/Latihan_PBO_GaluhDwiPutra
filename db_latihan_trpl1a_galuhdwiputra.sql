-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 12, 2026 at 03:03 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_latihan_trpl1a_galuhdwiputra`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tiket`
--

CREATE TABLE `tabel_tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(100) NOT NULL,
  `jadwal_tayang` datetime NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` decimal(10,2) NOT NULL,
  `jenis_studio` enum('Reguler','IMAX','Velvet') NOT NULL,
  `tipe_audio` varchar(50) DEFAULT NULL,
  `lokasi_baris` varchar(10) DEFAULT NULL,
  `kacamata_3d_id` varchar(30) DEFAULT NULL,
  `efek_gerak_fitur` tinyint(1) DEFAULT NULL,
  `bantal_selimut_pack` varchar(50) DEFAULT NULL,
  `layanan_butler` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_tiket`
--

INSERT INTO `tabel_tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(1, 'Avengers: Secret Wars', '2026-06-15 13:00:00', 2, 45000.00, 'Reguler', 'Dolby Stereo', 'A5', NULL, NULL, NULL, NULL),
(2, 'Spider-Man: Beyond', '2026-06-15 15:30:00', 3, 45000.00, 'Reguler', 'Dolby Stereo', 'B7', NULL, NULL, NULL, NULL),
(3, 'Inside Out 3', '2026-06-16 11:00:00', 4, 40000.00, 'Reguler', 'Standard Audio', 'C3', NULL, NULL, NULL, NULL),
(4, 'Jumbo Adventure', '2026-06-16 14:00:00', 2, 42000.00, 'Reguler', 'Standard Audio', 'D6', NULL, NULL, NULL, NULL),
(5, 'The Last Kingdom', '2026-06-17 18:30:00', 5, 50000.00, 'Reguler', 'Dolby Stereo', 'E8', NULL, NULL, NULL, NULL),
(6, 'Komang: The Movie', '2026-06-18 19:00:00', 2, 48000.00, 'Reguler', 'Dolby Stereo', 'F4', NULL, NULL, NULL, NULL),
(7, 'Petualangan Sherina 3', '2026-06-19 12:30:00', 3, 43000.00, 'Reguler', 'Standard Audio', 'G2', NULL, NULL, NULL, NULL),
(8, 'Avatar: Fire and Ash', '2026-06-15 16:00:00', 2, 85000.00, 'IMAX', 'IMAX Laser Audio', 'H5', 'IMAX3D-001', 1, NULL, NULL),
(9, 'Jurassic World Reborn', '2026-06-15 20:00:00', 4, 90000.00, 'IMAX', 'IMAX Surround', 'I6', 'IMAX3D-002', 1, NULL, NULL),
(10, 'Godzilla x Kong 2', '2026-06-16 21:00:00', 3, 88000.00, 'IMAX', 'IMAX Surround', 'J4', 'IMAX3D-003', 1, NULL, NULL),
(11, 'Interstellar: Re-Release', '2026-06-17 19:30:00', 2, 95000.00, 'IMAX', 'IMAX Laser Audio', 'K7', 'IMAX3D-004', 0, NULL, NULL),
(12, 'Mission Impossible Final', '2026-06-18 20:30:00', 5, 92000.00, 'IMAX', 'IMAX Surround', 'L3', 'IMAX3D-005', 1, NULL, NULL),
(13, 'Dune: Messiah', '2026-06-19 17:00:00', 2, 97000.00, 'IMAX', 'IMAX Laser Audio', 'M2', 'IMAX3D-006', 1, NULL, NULL),
(14, 'Fast Saga X2', '2026-06-20 22:00:00', 4, 89000.00, 'IMAX', 'IMAX Surround', 'N8', 'IMAX3D-007', 1, NULL, NULL),
(15, 'The Conjuring: Last Rites', '2026-06-15 21:30:00', 2, 120000.00, 'Velvet', 'Dolby Atmos', 'V1', NULL, NULL, 'Premium Pack', 1),
(16, 'Romansa Senja', '2026-06-16 19:00:00', 2, 115000.00, 'Velvet', 'Dolby Atmos', 'V2', NULL, NULL, 'Couple Pack', 1),
(17, 'Habibie & Ainun 4', '2026-06-17 16:30:00', 3, 110000.00, 'Velvet', 'Dolby Atmos', 'V3', NULL, NULL, 'Premium Pack', 1),
(18, 'Siksa Kubur 2', '2026-06-18 22:00:00', 2, 125000.00, 'Velvet', 'Dolby Atmos', 'V4', NULL, NULL, 'Luxury Pack', 1),
(19, 'Cinta di Ujung Jalan', '2026-06-19 18:00:00', 4, 118000.00, 'Velvet', 'Dolby Atmos', 'V5', NULL, NULL, 'Couple Pack', 1),
(20, 'Keluarga Cemara 3', '2026-06-20 13:30:00', 2, 112000.00, 'Velvet', 'Dolby Atmos', 'V6', NULL, NULL, 'Premium Pack', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
