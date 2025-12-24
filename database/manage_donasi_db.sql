-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2024 at 01:15 PM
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
-- Database: `manage_donasi_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin@donasi.com', '$2y$10$QsWM1kW.NvPFKWGjwdXFlu9z3QP90YO0hMU5FEzSC3NpZrH2n8kCO');

-- --------------------------------------------------------

--
-- 
--
-- Table structure for table `donations`
--
-- --------------------------------------------------------

--
-- Table structure for table `program_donasi`
CREATE TABLE `program_donasi` (
  `id_program` int(11) NOT NULL,
  `nama_program` varchar(255) NOT NULL,
  `keterangan` text NOT NULL,
  `tanggal_dibuat` date NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `virtual_account` varchar(20) NOT NULL,
  `nominal_goals` decimal(15,2) NOT NULL,
  `total_terkumpul` decimal(15,2) DEFAULT 0.00,
  `status` enum('aktif','selesai') DEFAULT 'aktif',
  `is_visible` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_donasi`
--
INSERT INTO `program_donasi` (`id_program`, `nama_program`, `keterangan`, `tanggal_dibuat`, `tanggal_mulai`, `tanggal_selesai`, `virtual_account`, `nominal_goals`, `total_terkumpul`, `status`, `is_visible`) VALUES
(1, 'test', 'yahaha\r\n', '2024-11-29', '2024-11-29', '2025-01-01', '00000000000', 10000.00, 0.00, 'aktif', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `phone`, `password`, `registration_date`) VALUES
(1, 'ipang', 'ipang123@gmail.com', '', '$2y$10$om92gi7Oce.wxk1I1DhFveL4cWYLiy25qZf2V.zh41jEGKWiYT5.S', '2024-11-29'),
(3, '', 'root', '', '', '2024-11-29'),
(4, 'raihan219', 'raihan219@gmail.com', '', '$2y$10$O6XYx2nuwo4XX5EyBWYcdeeNHRXoK4bN/nSuj3aqLiFwMlivP.Tpy', '2024-11-29'),
(5, '', 'hfauihifuhu', '', '$2y$10$b2P2w5s9CMAofsucmgcaT.tfGp4xfZnRt3RvuIjwlk414qQ64vgri', '2024-11-29'),
(6, 'fikrihafidz213', 'fikrihafidz213@gmail.com', '', '$2y$10$iD0B9oNEwoP4KQMk5sB3Ie0VHmO2vK9rD72xjKUL/XN/vaHf9ru3W', '2024-11-29'),
(7, 'ahmad123', 'ahmad123@gmail.com', '', '$2y$10$DeRCGxFEEDYtcQxLu3kFc.lw1xA1YH/DKEtqru72JAcjwHmL6/xXa', '2024-11-29'),
(8, 'ahmadmay123', 'ahmadmayiludin@gmail.com', '', '$2y$10$8nPaGIQupVQlYR1oHr8eRO.UmjLp9evf0S9N50Tmsgm3TgVzPV62G', '2024-11-29'),
(9, 'sani1234', 'sani1234@gmail.com', '081807069915', '$2y$10$9MwJH6Xcn6XkdIt3PjbmVu8u1FVSnOlYhzgQkSFvpg0P.g5HdDkYS', '2024-11-29'),
(10, 'sani', 'yfyfkyuj', '098765432356', '$2y$10$ScwmStjhTenE13eYAPT5I.S02sgFbjvtiAx16G5ps6nz79i3CaGZq', '2024-11-29'),
(11, 'qqqqq', 'hhhhh@gmail.com', '08179182979217', '$2y$10$3KuknXTElA3PmGDh0gfiDOmqnM3otItGbhFjp0ZPvrU0qpRvyHHDC', '2024-11-29'),
(12, 'hafidz213', 'hafidz213@gmail.com', '08112233445566', '$2y$10$A0M5gQsxXikse6723bV8.ehqcz7uuZ3yV7AkBP9qZf0pTQkNVaJ1a', '2024-11-29'),
(13, 'hafidz9915', 'hafidz9915@gmail.com', '08123456789190', '$2y$10$jQbxdFSGdUAHPYYv5v2nxOWDzMaZkMQzPpNnv640o7UC5P4cIWt8m', '2024-11-29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_donasi`
--
ALTER TABLE `program_donasi`
  ADD PRIMARY KEY (`id_program`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `program_donasi`
--
ALTER TABLE `program_donasi`
  MODIFY `id_program` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
