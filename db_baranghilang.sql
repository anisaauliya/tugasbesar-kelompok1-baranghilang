-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 08:27 AM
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
-- Database: `db_baranghilang`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_hilang`
--

CREATE TABLE `barang_hilang` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_barang` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi_hilang` varchar(200) DEFAULT NULL,
  `tanggal_hilang` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('mencari','ditemukan') DEFAULT 'mencari',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_hilang`
--

INSERT INTO `barang_hilang` (`id`, `user_id`, `nama_barang`, `deskripsi`, `lokasi_hilang`, `tanggal_hilang`, `foto`, `status`, `created_at`) VALUES
(1, 4, 'pensil', 'berwarna kuning merk 2b', 'kampus', '2026-05-21', '6a1532abe53bd.jpg', 'ditemukan', '2026-05-26 05:42:03'),
(2, 3, 'dompet', 'berwarna pink', 'perpustakaan', '2026-03-15', '6a1534f1b1534.jpeg', 'ditemukan', '2026-05-26 05:51:45'),
(3, 5, 'kalung', 'berwarna gold', 'kampus', '2026-02-10', '6a153582e3f68.webp', 'ditemukan', '2026-05-26 05:54:10'),
(4, 5, 'gelang', 'berwarna gold serut', 'kampus', '2026-01-05', '6a1535e4187a0.jpeg', 'ditemukan', '2026-05-26 05:55:48');

-- --------------------------------------------------------

--
-- Table structure for table `barang_temuan`
--

CREATE TABLE `barang_temuan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_barang` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi_temuan` varchar(200) DEFAULT NULL,
  `tanggal_temuan` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('belum_diambil','sudah_diambil') DEFAULT 'belum_diambil',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_temuan`
--

INSERT INTO `barang_temuan` (`id`, `user_id`, `nama_barang`, `deskripsi`, `lokasi_temuan`, `tanggal_temuan`, `foto`, `status`, `created_at`) VALUES
(1, 5, 'pensil', 'berwarna kuning merk 2b', 'kampus', '2026-05-25', '6a1532e1cecc5.jpg', '', '2026-05-26 05:42:57'),
(2, 4, 'gelang', 'serut berwarna gold', 'kantin kampus', '2026-06-06', '6a153623efe35.jpeg', '', '2026-05-26 05:56:51'),
(3, 4, 'dompet', 'berwarna pink', 'perpustakaan', '2026-06-03', '6a1536516cbab.jpeg', '', '2026-05-26 05:57:37'),
(4, 3, 'kalung', 'berwarna gold', 'perpustakaan', '2026-07-02', '6a1536af8ca4c.webp', '', '2026-05-26 05:59:11');

-- --------------------------------------------------------

--
-- Table structure for table `konfirmasi`
--

CREATE TABLE `konfirmasi` (
  `id` int(11) NOT NULL,
  `barang_temuan_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konfirmasi`
--

INSERT INTO `konfirmasi` (`id`, `barang_temuan_id`, `user_id`, `keterangan`, `status`, `created_at`) VALUES
(1, 1, 4, 'ini barang saya', '', '2026-05-26 05:43:41'),
(2, 3, 3, 'ini barang saya', '', '2026-05-26 05:59:44'),
(3, 4, 5, 'ini barang saya', '', '2026-05-26 06:00:16'),
(4, 2, 5, 'ini barang saya', '', '2026-05-26 06:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mahasiswa','dosen_tendik') DEFAULT 'mahasiswa',
  `prodi` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `prodi`, `created_at`) VALUES
(1, 'Admin', 'admin@kampus.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '2026-05-26 05:29:36'),
(2, 'angel', 'angellica@gmail.com', '$2y$10$y92mo9B/K0sibULVIff9XeYWu2R8mUbouvx9BWafupBuDgBhjjxLm', 'admin', NULL, '2026-05-26 05:34:19'),
(3, 'anisa', 'anisa@gmail.com', '$2y$10$ASlSxV1d/hxRDDmUzh484eR3kevjUAJwPOF.t1zCQEwH8w1/dGgEy', 'mahasiswa', NULL, '2026-05-26 05:34:55'),
(4, 'hijr', 'hijrismail@gmail.com', '$2y$10$o6W27f32scT5NTvR6hwrrOr1yKTwaOyX9bkNs9vA.HaolsRaSwLVm', 'dosen_tendik', NULL, '2026-05-26 05:38:48'),
(5, 'alexia', 'alexia@gmail.com', '$2y$10$MgvFelmoQLuj2m1N7RrT3uynO0EhyEt96TrEZQ0.wCRubxjL87iSu', 'mahasiswa', NULL, '2026-05-26 05:39:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_hilang`
--
ALTER TABLE `barang_hilang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `barang_temuan`
--
ALTER TABLE `barang_temuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `konfirmasi`
--
ALTER TABLE `konfirmasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_temuan_id` (`barang_temuan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang_hilang`
--
ALTER TABLE `barang_hilang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `barang_temuan`
--
ALTER TABLE `barang_temuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `konfirmasi`
--
ALTER TABLE `konfirmasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_hilang`
--
ALTER TABLE `barang_hilang`
  ADD CONSTRAINT `barang_hilang_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `barang_temuan`
--
ALTER TABLE `barang_temuan`
  ADD CONSTRAINT `barang_temuan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `konfirmasi`
--
ALTER TABLE `konfirmasi`
  ADD CONSTRAINT `konfirmasi_ibfk_1` FOREIGN KEY (`barang_temuan_id`) REFERENCES `barang_temuan` (`id`),
  ADD CONSTRAINT `konfirmasi_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
