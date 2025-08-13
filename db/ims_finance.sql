-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 09:08 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ims_finance`
--

-- --------------------------------------------------------

--
-- Table structure for table `angsuran`
--

CREATE TABLE `angsuran` (
  `id` int(11) NOT NULL,
  `kontrak_no` varchar(20) NOT NULL,
  `angsuran_ke` int(11) NOT NULL,
  `angsuran_per_bulan` decimal(15,2) NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `angsuran`
--

INSERT INTO `angsuran` (`id`, `kontrak_no`, `angsuran_ke`, `angsuran_per_bulan`, `tanggal_jatuh_tempo`) VALUES
(186, 'AGR00001', 1, 12906666.67, '2024-01-25'),
(187, 'AGR00001', 2, 12906666.67, '2024-02-25'),
(188, 'AGR00001', 3, 12906666.67, '2024-03-25'),
(189, 'AGR00001', 4, 12906666.67, '2024-04-25'),
(190, 'AGR00001', 5, 12906666.67, '2024-05-25'),
(191, 'AGR00001', 6, 12906666.67, '2024-06-25'),
(192, 'AGR00001', 7, 12906666.67, '2024-07-25'),
(193, 'AGR00001', 8, 12906666.67, '2024-08-25'),
(194, 'AGR00001', 9, 12906666.67, '2024-09-25'),
(195, 'AGR00001', 10, 12906666.67, '2024-10-25'),
(196, 'AGR00001', 11, 12906666.67, '2024-11-25'),
(197, 'AGR00001', 12, 12906666.67, '2024-12-25'),
(198, 'AGR00001', 13, 12906666.67, '2025-01-25'),
(199, 'AGR00001', 14, 12906666.67, '2025-02-25'),
(200, 'AGR00001', 15, 12906666.67, '2025-03-25'),
(201, 'AGR00001', 16, 12906666.67, '2025-04-25'),
(202, 'AGR00001', 17, 12906666.67, '2025-05-25'),
(203, 'AGR00001', 18, 12906666.67, '2025-06-25'),
(204, 'AGR00002', 1, 12906666.67, '2024-01-25'),
(205, 'AGR00002', 2, 12906666.67, '2024-02-25'),
(206, 'AGR00002', 3, 12906666.67, '2024-03-25'),
(207, 'AGR00002', 4, 12906666.67, '2024-04-25'),
(208, 'AGR00002', 5, 12906666.67, '2024-05-25'),
(209, 'AGR00002', 6, 12906666.67, '2024-06-25'),
(210, 'AGR00002', 7, 12906666.67, '2024-07-25'),
(211, 'AGR00002', 8, 12906666.67, '2024-08-25'),
(212, 'AGR00002', 9, 12906666.67, '2024-09-25'),
(213, 'AGR00002', 10, 12906666.67, '2024-10-25'),
(214, 'AGR00002', 11, 12906666.67, '2024-11-25'),
(215, 'AGR00002', 12, 12906666.67, '2024-12-25'),
(216, 'AGR00002', 13, 12906666.67, '2025-01-25'),
(217, 'AGR00002', 14, 12906666.67, '2025-02-25'),
(218, 'AGR00002', 15, 12906666.67, '2025-03-25'),
(219, 'AGR00002', 16, 12906666.67, '2025-04-25'),
(220, 'AGR00002', 17, 12906666.67, '2025-05-25'),
(221, 'AGR00002', 18, 12906666.67, '2025-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `kontrak`
--

CREATE TABLE `kontrak` (
  `kontrak_no` varchar(20) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `mobil_name` varchar(100) NOT NULL,
  `otr` decimal(15,2) NOT NULL,
  `dp` decimal(15,2) NOT NULL,
  `pokok_utang` decimal(15,2) NOT NULL,
  `bunga_per_bulan` decimal(15,2) NOT NULL,
  `angsuran_per_bulan` decimal(15,2) NOT NULL,
  `jangka_waktu` int(11) NOT NULL,
  `tanggal_kontrak` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontrak`
--

INSERT INTO `kontrak` (`kontrak_no`, `client_name`, `mobil_name`, `otr`, `dp`, `pokok_utang`, `bunga_per_bulan`, `angsuran_per_bulan`, `jangka_waktu`, `tanggal_kontrak`) VALUES
('AGR00001', 'Sugus', 'Avanza', 240000000.00, 48000000.00, 192000000.00, 2240000.00, 12906666.67, 18, '2025-08-13'),
('AGR00002', 'Sugus', 'Avanza', 240000000.00, 48000000.00, 192000000.00, 2240000.00, 12906666.67, 18, '2025-08-13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kontrak_no` (`kontrak_no`);

--
-- Indexes for table `kontrak`
--
ALTER TABLE `kontrak`
  ADD PRIMARY KEY (`kontrak_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `angsuran`
--
ALTER TABLE `angsuran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=446;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_ibfk_1` FOREIGN KEY (`kontrak_no`) REFERENCES `kontrak` (`kontrak_no`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
