-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Apr 2026 pada 16.16
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bakenorder`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) DEFAULT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp(),
  `metode_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `metode`, `status`, `bukti_transfer`, `tanggal_bayar`, `metode_pembayaran`) VALUES
(1, 1, 'Transfer', 'Menunggu', '1776124973_Screenshot 2025-07-29 191101.png', '2026-04-14 00:02:53', NULL),
(2, 2, NULL, 'Menunggu', '1776179170_Screenshot 2025-07-29 092949.png', '2026-04-14 15:06:10', 'Transfer'),
(3, 3, NULL, 'Menunggu', '1776179428_WhatsApp Image 2026-04-08 at 11.20.01.jpeg', '2026-04-14 15:10:28', 'Transfer'),
(4, 4, NULL, 'Menunggu', '1776179462_download.jpg', '2026-04-14 15:11:02', 'Transfer'),
(5, 5, NULL, 'Menunggu', '1776179989_WhatsApp Image 2026-04-08 at 11.20.01.jpeg', '2026-04-14 15:19:49', 'Transfer'),
(6, 6, NULL, 'Menunggu', '', '2026-04-15 12:44:35', 'COD'),
(7, 7, NULL, 'Menunggu', '1776326931_billie eilish.jpg', '2026-04-16 08:08:51', 'Transfer');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `tanggal_jadi` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `foto`, `deskripsi`, `created_at`) VALUES
(1, 'Bolen Coklat', 2500, 'bolen_coklat.jpeg', '', '2026-02-16 08:31:45'),
(2, 'Roti Pisang', 2500, 'cake_pisang.jpeg', '', '2026-02-16 08:32:07'),
(3, 'Ketan Hitam', 3000, 'ketanhitam.jpeg', '', '2026-02-16 08:32:27'),
(5, 'Pie', 2500, 'pie.jpeg', '', '2026-02-16 08:33:22'),
(6, 'Pisang Coklat', 2500, 'pisang_coklat.jpeg', '', '2026-02-16 08:36:33'),
(7, 'Prol Tape', 2500, 'proltape.jpeg', '', '2026-02-16 08:36:55'),
(8, 'Pukis', 2500, 'pukis.jpeg', '', '2026-02-16 08:37:10'),
(9, 'Cuncum', 2500, 'cuncum.jpeg', '', '2026-02-16 08:39:44'),
(10, 'Roti Coklat', 3000, '1776178378_WhatsApp Image 2026-04-13 at 14.02.40.jpeg', '', '2026-02-17 03:06:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'raka', 'raka_mukti_ts8_26@student.smktelkom-sda.sch.id', '$2y$10$sT9nUl5cmSYqwSd22jq5OuZ.uLxA8G/I.6IDHY12L2DxK2z0ASdx6', 'user'),
(2, 'raka satriyo mukti', 'raka.satriamukti@gmail.com', '$2y$10$xs8bwfY80SzgtPQgoR3iReWlHDPlkQN7Y5EFISbArslBambGoAgiq', 'user'),
(3, 'fafa', 'fafa@gmail.com', '$2y$10$ZIEsLT2Kj2WASAHKtB9z5OjZ9HA2eUhJNa6Xb67X0zfzx2lxBsRAC', 'user'),
(4, 'revan', 'revan@gmail.com', '$2y$10$oilxZmTFGuFPSxTkMjUoWuRLMZMqXE82.yfhfFcXXxDyy2OLDSk8y', 'user'),
(5, 'kirana', 'kirana@gmail.com', '$2y$10$VAKe4VjmBVPKxKrWTFZk5OF7Q8ApnudxcL7VImW9Gvfs8d.84CWCG', 'user'),
(6, 'rakaruan', 'rakaruan@gmail.com', '$2y$10$HNPsGUd4itHI6kYtawrAJOFe0tv5hRCbjJG9j8bZcwHPpQ9b1BaQm', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
