-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Jul 2026 pada 08.44
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kosta`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `jk` varchar(15) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `nama`, `no_hp`, `jk`, `username`, `password`, `role_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nama Lengkap', '08952313', 'Laki-laki', 'admin', '$2y$10$WcZUxokMMfHBNpiPLiQDNufD2sKZ0sYwRugQEy815YXmw52.xDiYC', 1, 1, '2026-02-08 10:18:50', '2026-07-22 06:42:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kamar`
--

CREATE TABLE `kamar` (
  `id` int(11) UNSIGNED NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `fasilitas` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `jumlah` varchar(10) NOT NULL,
  `sisa` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kamar`
--

INSERT INTO `kamar` (`id`, `tipe`, `fasilitas`, `harga`, `deskripsi`, `jumlah`, `sisa`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Tempat Tidur (160x200), Kamar Mandi, Kulkas, AC, Lemari Pakaian, Meja Dan Kursi', 1450000, 'Max untuk 2 orang, Kamar Mandi Dalam Yang Bersih, Termasuk AC, Meja, Kursi, Listrik', '5', 5, '1770642468_31a400c34734db2897ab.jpg', '2026-02-10 15:06:06', '2026-02-14 16:23:43'),
(2, 'B', 'Tempat Tidur (120x200), Kamar Mandi, AC, Lemari Pakaian, Meja Dan Kursi', 1000000, 'Max 1 orang, Kamar Mandi Dalam Yang Bersih, Termasuk Listrik', '5', 5, '1770488172_95a557d8b2a0d4728ebf.jpg', '2026-02-07 18:16:12', '2026-02-14 16:24:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-02-07-160559', 'App\\Database\\Migrations\\Kamar', 'default', 'App', 1770480870, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewa`
--

CREATE TABLE `penyewa` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `jk` varchar(15) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyewa`
--

INSERT INTO `penyewa` (`id`, `nama`, `no_hp`, `jk`, `alamat`, `username`, `password`, `role_id`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'Nama Lengkap', '089539993231', 'Laki-laki', 'Jalan Raya No 24 RT 03 RW 04, Limo, Kota Depok, Jawa Barat', 'username', '$2y$10$n.VrqC9X7W02kYQDzcXuQOhVaKot8.RGvE.ecHXsPr3.gcns0Dcqy', 1, 1, '2026-02-07 16:38:13', '2026-07-22 06:41:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `id_penyewa` int(11) NOT NULL,
  `id_kamar` int(11) NOT NULL,
  `no_transaksi` varchar(255) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `tgl_keluar` date NOT NULL,
  `durasi_sewa` varchar(20) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `status_pembayaran` enum('Menunggu Pembayaran','Menunggu Konfirmasi','Lunas','Dibatalkan') NOT NULL,
  `tgl_pembayaran` date NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Selesai','Dibatalkan','') NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_penyewa`, `id_kamar`, `no_transaksi`, `tgl_masuk`, `tgl_keluar`, `durasi_sewa`, `total_harga`, `metode_pembayaran`, `status_pembayaran`, `tgl_pembayaran`, `bukti_pembayaran`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '698F41CD54F0A', '2026-02-08', '2026-03-08', '1 Bulan', 1450000, 'Tunai', 'Dibatalkan', '2026-02-10', 'bukti-1.jpeg', 'Dibatalkan', '2026-02-08 11:36:13', '2026-02-14 16:22:55'),
(9, 6, 2, '698F41CD54F0B', '2026-02-10', '2027-02-10', '12', 12000000, '2', 'Dibatalkan', '2026-02-10', NULL, 'Dibatalkan', '2026-02-10 15:11:06', '2026-02-14 16:23:10'),
(10, 6, 1, '698F41CD54F0C', '2026-02-11', '2026-04-11', '2', 2900000, 'Tunai', 'Lunas', '2026-02-10', '1770738816_3275ba69cf8d09e95db5.jpeg', 'Selesai', '2026-02-10 15:27:01', '2026-02-14 16:23:14'),
(11, 6, 2, '698F41CD54F0F', '2026-02-13', '2027-02-13', '12', 12000000, 'Transfer', 'Lunas', '2026-02-10', NULL, 'Selesai', '2026-02-13 15:22:53', '2026-02-14 16:23:27'),
(12, 6, 1, '698F422251310', '2026-02-06', '2026-03-06', '1', 1450000, 'Transfer', 'Lunas', '2026-03-09', NULL, 'Selesai', '2026-02-13 15:24:18', '2026-02-14 16:23:33'),
(13, 6, 1, '698F44D7988AB', '2026-02-13', '2026-03-13', '1', 1450000, 'Tunai', 'Dibatalkan', '2026-03-09', NULL, 'Dibatalkan', '2026-02-13 15:35:51', '2026-02-14 16:23:43'),
(14, 6, 2, '698F45DC18A27', '2026-02-13', '2026-04-13', '2', 2000000, 'Tunai', 'Lunas', '2026-03-09', NULL, 'Selesai', '2026-02-13 15:40:12', '2026-02-14 16:23:50'),
(15, 6, 2, '698F465EABE31', '2026-02-13', '2026-04-13', '2', 2000000, 'Transfer', 'Lunas', '2026-03-09', NULL, 'Selesai', '2026-02-13 15:42:22', '2026-02-14 16:24:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `role` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `role`) VALUES
(1, 'Administartor'),
(2, 'Penyewa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_penyewa` (`id_penyewa`),
  ADD KEY `id_kamar` (`id_kamar`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
