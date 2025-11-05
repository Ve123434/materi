-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 12:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Buat database baru
CREATE DATABASE `db_arsitektur` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Gunakan database
USE `itkm`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_arsitektur`
--

-- --------------------------------------------------------

--
-- Table structure for table `klien`
--

CREATE TABLE `klien` (
  `id` int(11) NOT NULL,
  `nama_klien` varchar(255) NOT NULL,
  `perusahaan` varchar(255) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klien`
--

INSERT INTO `klien` (`id`, `nama_klien`, `perusahaan`, `telepon`) VALUES
(1, 'Budi Siregar', 'PT Properti Jaya', '081234567890'),
(2, 'Citra Lestari', 'Yayasan Seni Bangsa', '081122334455'),
(3, 'Andi Purnomo', 'Pemerintah Kota', '085566778855'),
(4, 'Wisnu Utama', 'Yayasan Dermaga Indah', '02189992564');

-- --------------------------------------------------------

--
-- Table structure for table `proyek_arsitektur`
--

CREATE TABLE `proyek_arsitektur` (
  `id` int(11) NOT NULL,
  `id_klien` int(11) NOT NULL,
  `nama_proyek` varchar(255) NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `status` enum('Perencanaan','Desain','Konstruksi','Selesai') NOT NULL DEFAULT 'Perencanaan',
  `tanggal_mulai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proyek_arsitektur`
--

INSERT INTO `proyek_arsitektur` (`id`, `id_klien`, `nama_proyek`, `lokasi`, `status`, `tanggal_mulai`) VALUES
(1, 2, 'Museum Seni Modern', 'Jakarta', 'Desain', '2025-01-15'),
(2, 1, 'Perumahan Green Valley', 'Bogor', 'Konstruksi', '2024-06-01'),
(3, 3, 'Restorasi Gedung Tua', 'Semarang', 'Selesai', '2023-03-20'),
(4, 1, 'Apartemen Sky Tower', 'Surabaya', 'Perencanaan', '2025-05-01'),
(5, 3, 'Perumahan Green Valo', 'Muara Jawa', 'Perencanaan', '2025-12-11'),
(6, 1, 'Museum China', 'Muara Jawa', 'Desain', '2023-12-11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `klien`
--
ALTER TABLE `klien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proyek_arsitektur`
--
ALTER TABLE `proyek_arsitektur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_klien` (`id_klien`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `klien`
--
ALTER TABLE `klien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `proyek_arsitektur`
--
ALTER TABLE `proyek_arsitektur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `proyek_arsitektur`
--
ALTER TABLE `proyek_arsitektur`
  ADD CONSTRAINT `fk_klien` FOREIGN KEY (`id_klien`) REFERENCES `klien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
