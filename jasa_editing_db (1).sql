-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 08:02 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jasa_editing_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'CapCut'),
(2, 'Alight Motion');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `durasi_hari` int(11) DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `id_kategori`, `nama_layanan`, `deskripsi`, `harga`, `durasi_hari`) VALUES
(1, 1, 'Edit Video TikTok/Reels', 'Potong, transisi, teks, dan musik', 25000, 2),
(2, 1, 'Edit Video Vlog', 'Efek transisi di setiap klip', 30000, 2),
(3, 2, 'Lyric Video', 'Animasi lirik dengan keyframe', 60000, 4),
(4, 2, 'Preset Jedag-Jedug', 'JJ AM Menggunakan preset', 10000, 1),
(5, 2, 'Typography', 'Typography lirik video', 25000, 2),
(6, 2, 'Design', 'Preset Design yang estetik', 10000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `jenis` enum('dp','pelunasan') NOT NULL,
  `nominal` int(11) NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diterima','ditolak') DEFAULT 'menunggu',
  `waktu_bayar` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_pesanan`, `jenis`, `nominal`, `bukti_transfer`, `status`, `waktu_bayar`) VALUES
(1, 1, 'dp', 10000, 'bukti_6b235b8fc58ea7.89222445.jpeg', 'diterima', '2026-12-17 10:48:31'),
(2, 2, 'dp', 10000, 'bukti_6b2370cf36b853.45407808.jpeg', 'diterima', '2026-12-17 12:19:11'),
(3, 3, 'dp', 10000, 'bukti_6b2439771515e3.17278036.jpeg', 'diterima', '2026-12-18 02:35:19');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `catatan_pesanan` varchar(255) DEFAULT NULL,
  `total_harga` int(11) NOT NULL,
  `nominal_dp` int(11) NOT NULL,
  `status_dp` enum('belum dibayar','menunggu verifikasi','lunas') DEFAULT 'belum dibayar',
  `status_pelunasan` enum('belum dibayar','menunggu verifikasi','lunas') DEFAULT 'belum dibayar',
  `revisi_terpakai` int(11) DEFAULT 0,
  `batas_revisi` int(11) DEFAULT 3,
  `status_pesanan` enum('menunggu','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu',
  `waktu_pesan` datetime NOT NULL,
  `hasil_editing` varchar(255) DEFAULT NULL,
  `link_preset` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `id_pelanggan`, `id_layanan`, `catatan_pesanan`, `total_harga`, `nominal_dp`, `status_dp`, `status_pelunasan`, `revisi_terpakai`, `batas_revisi`, `status_pesanan`, `waktu_pesan`, `hasil_editing`, `link_preset`) VALUES
(1, 2, 4, 'Link TikTok preset: https://www.tiktok.com/@yannn5tb/video/7718260521107066133?is_from_webapp=1&sender_device=pc&web_id=7585536000227886610 | Catatan: JJ Preset sesuai link', 10000, 10000, 'lunas', 'lunas', 1, 3, 'dikirim', '2026-12-14 06:51:16', 'hasil_1_20261217112955_1098c659.mp4', NULL),
(2, 2, 6, '', 10000, 10000, 'lunas', 'lunas', 0, 3, 'diproses', '2026-12-17 12:18:29', NULL, NULL),
(3, 3, 6, 'Mau Presetnya ka', 10000, 10000, 'lunas', 'lunas', 0, 3, 'dikirim', '2026-12-18 02:34:33', NULL, 'https://drive.google.com/file/d/1jxs-VKwhkIjf1g2HTkRdfwXy3DOphMC8/view?usp=drivesdk');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `judul` varchar(100) NOT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `id_layanan`, `judul`, `link_video`, `keterangan`) VALUES
(1, 6, 'Design1', 'portofolio_20261213221146_61a7f9e2.png', 'Preset Design Aesthetic'),
(5, 5, 'Edit Typography', 'portofolio_20261213230800_fc574a35.mp4', 'Typography Lirik Video What If I Call'),
(7, 6, 'Design2', 'portofolio_20261213230947_ed23bfc2.png', 'Preset Design Aesthetic'),
(8, 6, 'Design3', 'portofolio_20261213231020_baa7b2cb.png', 'Preset Design Aesthetic'),
(9, 3, 'Edit Lyric Video', 'portofolio_20261213231331_854f5d8b.mp4', 'Lirik Video Bayangkan Jika Kita Tidak Menyerah'),
(12, 2, 'Edit Video Vlog', 'portofolio_20261214060337_def3b329.mp4', 'Video Vlog Dengan Efek Transisi'),
(13, 1, 'Edit Video Tiktok', 'portofolio_20261214060548_55559966.mp4', 'Video Slowmotion Aesthetic'),
(16, 4, 'Preset Jedag-Jedug', 'portofolio_20261214063350_c9471e0e.mp4', 'JJ AM Menggunakan Preset'),
(17, 6, 'Design4', 'portofolio_20261217142823_b7b45636.png', 'Preset Design Aesthetic');

-- --------------------------------------------------------

--
-- Table structure for table `revisi`
--

CREATE TABLE `revisi` (
  `id` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `revisi_ke` int(11) NOT NULL,
  `catatan_revisi` varchar(255) NOT NULL,
  `waktu_revisi` datetime NOT NULL,
  `hasil_revisi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `revisi`
--

INSERT INTO `revisi` (`id`, `id_pesanan`, `revisi_ke`, `catatan_revisi`, `waktu_revisi`, `hasil_revisi`) VALUES
(1, 1, 1, 'tolong di hd kan lagi', '2026-12-17 11:21:53', 'hasil_1_20261217112955_1098c659.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_whatsapp` varchar(20) DEFAULT NULL,
  `role` enum('admin','pelanggan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `nama_lengkap`, `no_whatsapp`, `role`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '(eLL)', '085624214697', 'admin'),
(2, 'reina', '325077d1d7b6fa325b095fb212f3bc42', 'ina', '081234567852', 'pelanggan'),
(3, 'anos', '4996a972a0a563d83e623164e72b8b25', 'anos', '081526783456', 'pelanggan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `revisi`
--
ALTER TABLE `revisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `revisi`
--
ALTER TABLE `revisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `layanan`
--
ALTER TABLE `layanan`
  ADD CONSTRAINT `layanan_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`);

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id`);

--
-- Constraints for table `revisi`
--
ALTER TABLE `revisi`
  ADD CONSTRAINT `revisi_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
