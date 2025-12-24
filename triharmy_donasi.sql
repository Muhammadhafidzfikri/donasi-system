-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 17, 2025 at 05:42 PM
-- Server version: 10.11.10-MariaDB
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `triharmy_donasi`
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
(1, 'admin.sukarno01@donasi.com', '$2b$12$deZEhGTZAeq/FgrFeJMthOF77A31mGfKECT.0LwT45VGDFbLqAMpy');

-- --------------------------------------------------------

--
-- Table structure for table `donasi`
--

CREATE TABLE `donasi` (
  `id_donasi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_program` int(11) NOT NULL,
  `nominal_donasi` decimal(15,2) NOT NULL,
  `bank_tujuan` varchar(255) NOT NULL,
  `bukti_transaksi` varchar(255) NOT NULL,
  `metode_pembayaran` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_donasi` date NOT NULL DEFAULT CURRENT_DATE,
  `status_donasi` enum('pending','disetujui','ditolak','perbaiki_diajukan') DEFAULT 'pending',
  `komentar_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donasi`
--

INSERT INTO `donasi` (`id_donasi`, `id_user`, `id_program`, `nominal_donasi`, `bank_tujuan`, `bukti_transaksi`, `metode_pembayaran`, `keterangan`, `tanggal_donasi`, `status_donasi`, `komentar_admin`) VALUES
(1, 1, 1, 55000.00, '081807069915 - Dana', 'bukti_677a081406b5f1.20423906.jpg', 'dana', 'semoga berkah', '2025-01-05', 'disetujui', 'Berhasil!'),
(2, 1, 1, 5000.00, '081807069915 - Dana', '677a58a25a372_6327757102696744934.jpg', 'dana', '', '2025-01-05', 'disetujui', 'Berhasil!'),
(3, 5, 1, 50000.00, '081807069915 - Dana', 'bukti_678647d4cdfcd4.13065752.png', 'dana', 'salam dari ubp', '2025-01-14', 'disetujui', 'Berhasil!'),
(4, 5, 2, 50000.00, '9876543212567', 'bukti_6787dd9b19be00.64883297.png', 'gopay', '', '2025-01-15', 'pending', NULL),
(5, 5, 6, 10000.00, '085694352247-DANA', 'bukti_6787ed953f7dd6.84757347.png', 'dana', 'amin', '2025-01-15', 'pending', NULL),
(6, 5, 6, 5000.00, '085694352247-DANA', 'bukti_6787ee1e937c46.79661423.png', 'dana', 'amin', '2025-01-15', 'disetujui', 'Berhasil!'),
(7, 5, 6, 5000.00, '085694352247-DANA', 'bukti_67880d230334a3.38764754.jpg', 'dana', 'amin', '2025-01-15', 'pending', NULL),
(8, 5, 6, 25000.00, '085694352247-DANA', 'bukti_67880d833554f8.17996009.jpg', 'dana', 'amin', '2025-01-15', 'disetujui', 'Berhasil!');

-- --------------------------------------------------------

--
-- Table structure for table `program_donasi`
--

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
  `is_visible` tinyint(1) DEFAULT 1,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_donasi`
--

INSERT INTO `program_donasi` (`id_program`, `nama_program`, `keterangan`, `tanggal_dibuat`, `tanggal_mulai`, `tanggal_selesai`, `virtual_account`, `nominal_goals`, `total_terkumpul`, `status`, `is_visible`, `foto`) VALUES
(1, 'Bantuan Pendidikan untuk Anak Yatim dan Dhuafa 2025', 'Program ini bertujuan untuk memberikan akses pendidikan yang layak bagi anak-anak yatim piatu dan dhuafa, termasuk bantuan biaya sekolah, buku, seragam, dan kebutuhan lainnya.', '2025-01-05', '2025-01-05', '2025-01-31', '081807069915 - Dana', 5000000.00, 110000.00, 'aktif', 1, 'dokumyayasan.png'),
(6, 'Zakat', 'untuk zakat', '2025-01-15', '2025-01-16', '2025-01-31', '085694352247-DANA', 1500000.00, 30000.00, 'aktif', 1, 'rumahalzha.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` date NOT NULL DEFAULT CURRENT_DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `phone`, `password`, `registration_date`) VALUES
(1, 'Muhammad Hafidz Fikri', 'fikrihafidz294@gmail.com', 'fikrihafidz294@gmail.com', '081807069915', '$2y$10$pogkynFnMGtRYHiJcQYlUuAjx40G6xNEYJFj0Frb9Mo6FaFR1a5k.', '2025-01-05'),
(2, 'kamen rider', 'udin@gmail.com', 'udin@gmail.com', '086969696969', '$2y$10$nUPwD7V8gZQpjrMa1kmJ9ep/QZ7U.mpMaz0EqEBhu8hjuyI4NesDW', '2025-01-05'),
(3, 'Ahmad Mayiludin', 'ahmadmayiludin26@gmail.com', 'ahmadmayiludin26@gmail.com', '089876543210', '$2y$10$z4ZCeSiTkdtNE7rvk1BsLuqvnAJ0cJagDkO/fuWxb.s0wKUe3umty', '2025-01-05'),
(4, 'surya', 'narahmagans12@gmail.com', 'ahmadmayiludin123@gmail.com', '085213818334', '$2y$10$8npMvnCJTF0cPS7YxpGdL.DtL76Yg1kbtJdsG5O3GLcrJxSMrOOO.', '2025-01-06'),
(5, 'Ahmad Mayiludin12', 'ahmadmayiludin21@gmail.com', 'ahmadmayiludin21@gmail.com', '085694352241', '$2y$10$hxw/d4D5wE54ysdcV34mSu87s9K5DiEEC3FXtF/btx.sZiujTBx4S', '2025-01-14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donasi`
--
ALTER TABLE `donasi`
  ADD PRIMARY KEY (`id_donasi`);

--
-- Indexes for table `program_donasi`
--
ALTER TABLE `program_donasi`
  ADD PRIMARY KEY (`id_program`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `donasi`
--
ALTER TABLE `donasi`
  MODIFY `id_donasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `program_donasi`
--
ALTER TABLE `program_donasi`
  MODIFY `id_program` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
