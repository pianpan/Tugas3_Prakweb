-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 04:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bimbelbabarsari`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `paket` varchar(50) NOT NULL,
  `fasilitas` text NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `catatan` text NOT NULL,
  `price1` int(11) NOT NULL,
  `price2` int(11) NOT NULL,
  `price3` int(11) NOT NULL,
  `price4` int(11) NOT NULL,
  `tax` int(11) NOT NULL,
  `taxes` int(11) NOT NULL,
  `total_biaya` int(11) NOT NULL,
  `tanggal_pendaftar` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `nama`, `email`, `paket`, `fasilitas`, `lokasi`, `metode_pembayaran`, `catatan`, `price1`, `price2`, `price3`, `price4`, `tax`, `taxes`, `total_biaya`, `tanggal_pendaftar`) VALUES
(5, 'padang123', 'padangjaya@gmail.com', 'Paket Reguler', '', 'Yogyakarta', 'Transfer Bank', 'jaya padang selalu', 750000, 80000, 100000, 3000, 10, 93000, 1026000, '0000-00-00 00:00:00'),
(6, 'timothy', 'timothy@gmail.com', 'Paket Supercamp SBMPTN', 'Video Rekaman Kelas', 'Yogyakarta', 'Transfer Bank', 'timot timot timot timo demit', 1000000, 80000, 100000, 3000, 10, 118000, 1301000, '0000-00-00 00:00:00'),
(8, 'KING', 'KING@gmail.com', 'Paket Supercamp SBMPTN', 'Modul Cetak Lengkap, Modul PDF, Video Rekaman Kelas, Grup Diskusi', 'Aceh', 'Tunai', 'KING BARCA', 1000000, 120000, 190000, 0, 10, 131000, 1441000, '0000-00-00 00:00:00'),
(10, 'xx', 'aaa@gmail.com', 'Paket Intensif SBMPTN', 'Modul PDF', 'Jakarta Pusat', 'Transfer Bank', 'sjgus', 50000, 100000, 25000, 3000, 10, 17500, 195500, '2025-11-05 14:48:15'),
(11, 'lll', 'lll@gmail.com', 'Paket Supercamp SBMPTN', 'Modul PDF, Grup Diskusi', 'Jakarta Pusat', 'Transfer Bank', '', 1000000, 100000, 65000, 3000, 10, 116500, 1284500, '2025-11-05 21:03:09'),
(12, 'binto oto', 'dekbin@gmail.com', 'Paket Reguler', 'Modul Cetak Lengkap, Modul PDF, Video Rekaman Kelas, Grup Diskusi', 'Jakarta Pusat', 'Transfer Bank', '', 750000, 100000, 190000, 3000, 10, 104000, 1147000, '2025-11-05 21:35:01'),
(13, 'padang', 'dekbin@gmail.com', 'Paket Reguler', 'Modul PDF, Video Rekaman Kelas', 'Surabaya', 'Transfer Bank', 'fdfd', 750000, 150000, 100000, 3000, 10, 100000, 1103000, '2025-11-05 21:48:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftar`
--
ALTER TABLE `pendaftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
