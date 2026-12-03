-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 02:39 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbsimatic`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahasa`
--

CREATE TABLE `bahasa` (
  `id_bahasa` int(11) NOT NULL,
  `nama_bahasa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahasa`
--

INSERT INTO `bahasa` (`id_bahasa`, `nama_bahasa`) VALUES
(1, 'Bahasa Indonesia'),
(2, 'Bahasa Jepang'),
(3, 'Bahasa Arab'),
(4, 'Bahasa Mandarin'),
(5, 'Bahasa Hindi'),
(6, 'Bahasa Korea'),
(7, 'Bahasa Thai'),
(8, 'Bahasa Melayu'),
(9, 'Bahasa Filipino'),
(10, 'Bahasa Vietnam');

-- --------------------------------------------------------

--
-- Table structure for table `bentuk_pemerintahan`
--

CREATE TABLE `bentuk_pemerintahan` (
  `id_bentuk` int(11) NOT NULL,
  `nama_bentuk` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bentuk_pemerintahan`
--

INSERT INTO `bentuk_pemerintahan` (`id_bentuk`, `nama_bentuk`) VALUES
(1, 'Republik'),
(2, 'Kerajaan');

-- --------------------------------------------------------

--
-- Table structure for table `benua`
--

CREATE TABLE `benua` (
  `id_benua` int(11) NOT NULL,
  `nama_benua` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `benua`
--

INSERT INTO `benua` (`id_benua`, `nama_benua`) VALUES
(1, 'Asia');

-- --------------------------------------------------------

--
-- Table structure for table `mata_uang`
--

CREATE TABLE `mata_uang` (
  `id_mata_uang` int(11) NOT NULL,
  `nama_mata_uang` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_uang`
--

INSERT INTO `mata_uang` (`id_mata_uang`, `nama_mata_uang`) VALUES
(1, 'Rupiah'),
(2, 'Yen'),
(3, 'Riyal Saudi'),
(4, 'Yuan'),
(5, 'Rupee India'),
(6, 'Won Korea Selatan'),
(7, 'Baht Thailand'),
(8, 'Ringgit Malaysia'),
(9, 'Peso Filipina'),
(10, 'Dong Vietnam');

-- --------------------------------------------------------

--
-- Table structure for table `negara`
--

CREATE TABLE `negara` (
  `id_negara` int(11) NOT NULL,
  `nama_negara` varchar(100) NOT NULL,
  `nama_resmi` varchar(150) NOT NULL,
  `ibu_kota` varchar(100) NOT NULL,
  `jumlah_penduduk` bigint(20) NOT NULL,
  `luas_wilayah` double NOT NULL,
  `id_benua` int(11) NOT NULL,
  `id_bentuk` int(11) NOT NULL,
  `id_bahasa` int(11) NOT NULL,
  `id_mata_uang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `negara`
--

INSERT INTO `negara` (`id_negara`, `nama_negara`, `nama_resmi`, `ibu_kota`, `jumlah_penduduk`, `luas_wilayah`, `id_benua`, `id_bentuk`, `id_bahasa`, `id_mata_uang`) VALUES
(1, 'Indonesia', 'Republik Indonesia', 'Jakarta', 275000000, 1904569, 1, 1, 1, 1),
(2, 'Jepang', 'Negara Jepang', 'Tokyo', 125000000, 377975, 1, 2, 2, 2),
(3, 'Arab Saudi', 'Kerajaan Arab Saudi', 'Riyadh', 35000000, 2149690, 1, 2, 3, 3),
(4, 'Tiongkok', 'Republik Rakyat Tiongkok', 'Beijing', 1410000000, 9596961, 1, 1, 4, 4),
(5, 'India', 'Republik India', 'New Delhi', 1420000000, 3287263, 1, 1, 5, 5),
(6, 'Korea Selatan', 'Republik Korea', 'Seoul', 51700000, 100210, 1, 1, 6, 6),
(7, 'Thailand', 'Kerajaan Thailand', 'Bangkok', 71600000, 513120, 1, 2, 7, 7),
(8, 'Malaysia', 'Malaysia', 'Kuala Lumpur', 33900000, 330803, 1, 2, 8, 8),
(9, 'Filipina', 'Republik Filipina', 'Manila', 114000000, 300000, 1, 1, 9, 9),
(10, 'Vietnam', 'Republik Sosialis Vietnam', 'Hanoi', 98000000, 331212, 1, 1, 10, 10);

-- --------------------------------------------------------

--
-- Table structure for table `negara_berbatasan`
--

CREATE TABLE `negara_berbatasan` (
  `id_negara_1` int(11) NOT NULL,
  `id_negara_2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `negara_berbatasan`
--

INSERT INTO `negara_berbatasan` (`id_negara_1`, `id_negara_2`) VALUES
(1, 8),
(5, 4),
(8, 7),
(10, 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahasa`
--
ALTER TABLE `bahasa`
  ADD PRIMARY KEY (`id_bahasa`);

--
-- Indexes for table `bentuk_pemerintahan`
--
ALTER TABLE `bentuk_pemerintahan`
  ADD PRIMARY KEY (`id_bentuk`);

--
-- Indexes for table `benua`
--
ALTER TABLE `benua`
  ADD PRIMARY KEY (`id_benua`);

--
-- Indexes for table `mata_uang`
--
ALTER TABLE `mata_uang`
  ADD PRIMARY KEY (`id_mata_uang`);

--
-- Indexes for table `negara`
--
ALTER TABLE `negara`
  ADD PRIMARY KEY (`id_negara`),
  ADD KEY `id_benua` (`id_benua`),
  ADD KEY `id_bentuk` (`id_bentuk`),
  ADD KEY `id_bahasa` (`id_bahasa`),
  ADD KEY `id_mata_uang` (`id_mata_uang`);

--
-- Indexes for table `negara_berbatasan`
--
ALTER TABLE `negara_berbatasan`
  ADD PRIMARY KEY (`id_negara_1`,`id_negara_2`),
  ADD KEY `id_negara_2` (`id_negara_2`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahasa`
--
ALTER TABLE `bahasa`
  MODIFY `id_bahasa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bentuk_pemerintahan`
--
ALTER TABLE `bentuk_pemerintahan`
  MODIFY `id_bentuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `benua`
--
ALTER TABLE `benua`
  MODIFY `id_benua` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mata_uang`
--
ALTER TABLE `mata_uang`
  MODIFY `id_mata_uang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `negara`
--
ALTER TABLE `negara`
  MODIFY `id_negara` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `negara`
--
ALTER TABLE `negara`
  ADD CONSTRAINT `negara_ibfk_1` FOREIGN KEY (`id_benua`) REFERENCES `benua` (`id_benua`),
  ADD CONSTRAINT `negara_ibfk_2` FOREIGN KEY (`id_bentuk`) REFERENCES `bentuk_pemerintahan` (`id_bentuk`),
  ADD CONSTRAINT `negara_ibfk_3` FOREIGN KEY (`id_bahasa`) REFERENCES `bahasa` (`id_bahasa`),
  ADD CONSTRAINT `negara_ibfk_4` FOREIGN KEY (`id_mata_uang`) REFERENCES `mata_uang` (`id_mata_uang`);

--
-- Constraints for table `negara_berbatasan`
--
ALTER TABLE `negara_berbatasan`
  ADD CONSTRAINT `negara_berbatasan_ibfk_1` FOREIGN KEY (`id_negara_1`) REFERENCES `negara` (`id_negara`) ON DELETE CASCADE,
  ADD CONSTRAINT `negara_berbatasan_ibfk_2` FOREIGN KEY (`id_negara_2`) REFERENCES `negara` (`id_negara`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
