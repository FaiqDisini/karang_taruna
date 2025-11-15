CREATE DATABASE IF NOT EXISTS `db_karangtaruna`;
USE `db_karangtaruna`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','anggota') NOT NULL DEFAULT 'anggota',
  `jabatan` varchar(50) DEFAULT 'Anggota',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `username`, `password`, `role`, `jabatan`, `created_at`) VALUES
(1, 'Faiq', '$2y$10$6y2CZa5KBNzuDpYOj2nUa.jCPUtcq09M2XSnm..IqZkZOpMOCt3vy', 'admin', 'Ketua', '2025-10-22 02:00:24'),
(2, 'Daffa', '$2y$10$ZhHqqVCbtdumbntxpSAqru1E6o/y0zP81sdnRZABlgFA8gaEfeFJm', 'anggota', 'Sekretaris', '2025-10-22 02:02:59'),
(3, 'Ano', '$2y$10$bNGglvkWr6rfCb0G3Pslq.7U6bme4l/IxLnqMnYBOYl97pN.5aVZO', 'anggota', 'Bendahara', '2025-10-22 02:03:34');

-- --------------------------------------------------------
-- Table: anggota
-- --------------------------------------------------------

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nomor_hp` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `anggota_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `anggota` (`id`, `user_id`, `nik`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nomor_hp`) VALUES
(1, 1, '32423423', 'M. Rifqi Faiqul Ichsan', 'TANGGERANG', '2025-10-22', 'L', 'JL. Kebon Jaya Raya No 163', '082136012210'),
(2, 2, '23423454645', 'Daffa Muhammad Shidqii', 'Kota', '2025-10-22', 'L', 'surga', '7812387126'),
(3, 3, '273487236', 'Apriliano ', 'Bandung', '2025-10-22', 'L', 'Neraka', '21783781');

-- --------------------------------------------------------
-- Table: kegiatan
-- --------------------------------------------------------

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(100) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `tempat` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('terencana','berlangsung','selesai','dibatalkan') DEFAULT 'terencana',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kegiatan` (`id`, `nama_kegiatan`, `tanggal_mulai`, `tanggal_selesai`, `tempat`, `deskripsi`, `status`) VALUES
(1, 'Maulid Nabi', '2025-10-22', '2025-10-23', 'Masjid Darrusalam', 'Maulid Nabi Dan Halal Bihalal', 'dibatalkan');

-- --------------------------------------------------------
-- Table: keuangan
-- --------------------------------------------------------

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis_transaksi` enum('masuk','keluar') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `kegiatan_id` int(11) DEFAULT NULL,
  `anggota_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kegiatan_id` (`kegiatan_id`),
  KEY `anggota_id` (`anggota_id`),
  CONSTRAINT `keuangan_ibfk_1` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `keuangan_ibfk_2` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `keuangan` (`id`, `tanggal`, `jenis_transaksi`, `keterangan`, `jumlah`, `kegiatan_id`, `anggota_id`) VALUES
(2, '2025-10-22', 'masuk', 'Iuran', 100000000.00, NULL, NULL),
(5, '2025-10-23', 'masuk', 'Tambahan dari pak rt', 10000000.00, NULL, NULL),
(6, '2025-10-25', 'keluar', 'Beli Barang Maulid Nabi', 50000000.00, 1, NULL);

COMMIT;

SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
