-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Okt 2025 pada 06.42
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
-- Database: `kasir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id_keluar` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `tanggal_keluar` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_keluar`
--

INSERT INTO `barang_keluar` (`id_keluar`, `produk_id`, `jumlah`, `keterangan`, `tanggal_keluar`) VALUES
(1, 7, 1, 'Penjualan (ID: 20251015033405)', '2025-10-15 08:39:41'),
(2, 9, 15, 'Penjualan (ID: 20251015034024)', '2025-10-15 08:40:35'),
(3, 6, 12, 'Penjualan (ID: 20251015035045)', '2025-10-15 08:50:59'),
(4, 2, 12, 'Penjualan (ID: 20251015035045)', '2025-10-15 08:51:11'),
(5, 6, 4, 'Penjualan (ID: 20251015035620)', '2025-10-15 08:56:30'),
(6, 6, 2, 'Penjualan (ID: 20251015042737)', '2025-10-15 09:34:27'),
(7, 6, 2, 'Penjualan (ID: 20251015042737)', '2025-10-15 09:43:30'),
(8, 2, 1, 'Penjualan (ID: 20251015044549)', '2025-10-15 09:45:58'),
(9, 2, 1, 'Penjualan (ID: 20251015045358)', '2025-10-15 09:54:04'),
(10, 2, 1, 'Penjualan (ID: 20251015062413)', '2025-10-15 11:37:30'),
(11, 6, 2, 'Penjualan (ID: 20251016052847)', '2025-10-16 10:28:54'),
(12, 6, 2, 'Penjualan (ID: 20251016053155)', '2025-10-16 10:31:55'),
(13, 6, 2, 'Penjualan (ID: 20251016055022)', '2025-10-16 10:50:25'),
(14, 6, 1, 'Penjualan (ID: 20251016055058)', '2025-10-16 11:08:06'),
(15, 6, 1, 'Penjualan (ID: 20251016055058)', '2025-10-16 11:11:05'),
(16, 2, 10, 'Penjualan (ID: 20251016061126)', '2025-10-16 11:11:40'),
(17, 10, 10, 'Penjualan (ID: 20251016061256)', '2025-10-16 11:13:07'),
(18, 2, 1, 'Penjualan (ID: 20251016062138)', '2025-10-16 11:22:54'),
(19, 6, 10, 'Penjualan (ID: 20251016062729)', '2025-10-16 11:27:40'),
(20, 6, 12, 'Penjualan (ID: 20251016062943)', '2025-10-16 11:29:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id_masuk` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `tanggal_masuk` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_masuk`
--

INSERT INTO `barang_masuk` (`id_masuk`, `produk_id`, `jumlah`, `keterangan`, `tanggal_masuk`) VALUES
(1, 2, 18, NULL, '2025-10-14 15:49:02'),
(2, 6, 8, NULL, '2025-10-14 18:18:31'),
(3, 2, 10, NULL, '2025-10-14 18:25:09'),
(5, 6, 20, NULL, '2025-10-14 20:37:11'),
(6, 6, 2, NULL, '2025-10-14 20:37:38'),
(7, 7, 4, NULL, '2025-10-14 20:41:17'),
(8, 8, 30, NULL, '2025-10-15 08:45:17'),
(9, 7, 30, NULL, '2025-10-15 08:45:27'),
(10, 10, 30, NULL, '2025-10-15 08:45:37'),
(11, 9, 30, NULL, '2025-10-15 08:45:48'),
(12, 6, 32, NULL, '2025-10-16 11:24:12'),
(13, 2, 66, NULL, '2025-10-16 11:24:26'),
(14, 6, 2, NULL, '2025-10-16 11:30:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kasir`
--

CREATE TABLE `kasir` (
  `id_kasir` int(10) NOT NULL,
  `nama_kasir` varchar(255) NOT NULL,
  `alamat_kasir` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(13) NOT NULL,
  `tgl_penjualan` date NOT NULL,
  `total_harga` text NOT NULL,
  `pelanggan_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `produk_id` int(15) NOT NULL,
  `nama_produk` varchar(15) NOT NULL,
  `harga` int(20) NOT NULL,
  `stok` int(255) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`produk_id`, `nama_produk`, `harga`, `stok`, `tanggal_input`) VALUES
(2, 'miindo', 3500, 80, '2025-10-09 03:39:35'),
(6, 'acua', 3000, 20, '2025-10-14 09:02:36'),
(7, 'padlepup', 5000, 59, '2025-10-14 09:03:32'),
(8, 'naiskape', 8000, 100, '2025-10-14 11:17:57'),
(9, 'susukami', 5000, 105, '2025-10-14 11:25:40'),
(10, 'serponge', 12000, 90, '2025-10-14 13:34:13'),
(11, 'cocokrun', 12000, 100, '2025-10-16 04:31:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pelanggan`
--

CREATE TABLE `tb_pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat_pelanggan` text NOT NULL,
  `no_hp_pelanggan` varchar(20) NOT NULL,
  `create_at_pelanggan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_pelanggan`
--

INSERT INTO `tb_pelanggan` (`id_pelanggan`, `nama_pelanggan`, `alamat_pelanggan`, `no_hp_pelanggan`, `create_at_pelanggan`) VALUES
(23, 'Zidan', 'Jawa', '8481', '2025-10-16 04:23:48'),
(24, 'Arsita', 'jalan jalan', '8481', '2025-10-16 04:29:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_penjualan`
--

CREATE TABLE `transaksi_penjualan` (
  `id` int(11) NOT NULL,
  `id_transaksi` varchar(50) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga` int(11) NOT NULL DEFAULT 0,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_penjualan`
--

INSERT INTO `transaksi_penjualan` (`id`, `id_transaksi`, `nama_barang`, `jumlah`, `tanggal_transaksi`, `harga`, `id_user`) VALUES
(28, '20251014081731', 'indomie rendang', 10, '2025-10-14 06:17:39', 12000, NULL),
(29, '20251014081731', 'Margan', 10, '2025-10-14 06:17:47', 10000, NULL),
(30, '20251014084647', 'acua', 2, '2025-10-14 09:18:40', 3000, 4),
(31, '20251014122922', 'acua', 2, '2025-10-14 10:29:35', 3000, 4),
(32, '20251014122922', 'acua', 2, '2025-10-14 10:32:54', 3000, 4),
(33, '20251014123837', 'acua', 2, '2025-10-14 10:47:08', 3000, 4),
(34, '20251014131639', 'padlepup', 4, '2025-10-14 11:17:06', 5000, 4),
(35, '20251014132435', 'acua', 2, '2025-10-14 11:24:42', 3000, 4),
(36, '20251015023249', 'acua', 2, '2025-10-15 00:33:00', 3000, 4),
(37, '20251015023358', 'acua', 2, '2025-10-15 00:34:15', 3000, 4),
(38, '20251015025016', 'miindo', 2, '2025-10-15 00:50:24', 3500, 4),
(39, '20251015025016', 'miindo', 2, '2025-10-15 00:51:45', 3500, 4),
(40, '20251015025211', 'acua', 9, '2025-10-15 00:52:19', 3000, 4),
(41, '20251015025211', 'acua', 9, '2025-10-15 00:52:24', 3000, 4),
(42, '20251015025725', 'miindo', 2, '2025-10-15 00:57:31', 3500, 4),
(43, '20251015025725', 'miindo', 2, '2025-10-15 00:58:53', 3500, 4),
(44, '20251015025725', 'acua', 2, '2025-10-15 00:59:04', 3000, 4),
(45, '20251015030830', 'acua', 2, '2025-10-15 01:08:37', 3000, 4),
(46, '20251015030830', 'acua', 2, '2025-10-15 01:09:03', 3000, 4),
(47, '20251015031323', 'miindo', 1, '2025-10-15 01:18:42', 3500, 4),
(49, '20251015031859', 'acua', 1, '2025-10-15 01:27:03', 3000, 4),
(50, '20251015032917', 'acua', 4, '2025-10-15 01:29:33', 3000, 4),
(51, '20251015033405', 'padlepup', 1, '2025-10-15 01:39:40', 5000, 4),
(52, '20251015034024', 'susukami', 15, '2025-10-15 01:40:35', 5000, 4),
(53, '20251015035045', 'acua', 12, '2025-10-15 01:50:59', 3000, 4),
(54, '20251015035045', 'miindo', 12, '2025-10-15 01:51:11', 3500, 4),
(55, '20251015035620', 'acua', 4, '2025-10-15 01:56:30', 3000, 4),
(56, '20251015042737', 'acua', 2, '2025-10-15 02:34:27', 3000, 4),
(57, '20251015042737', 'acua', 2, '2025-10-15 02:43:30', 3000, 4),
(58, '20251015044549', 'miindo', 1, '2025-10-15 02:45:58', 3500, 6),
(59, '20251015045358', 'miindo', 1, '2025-10-15 02:54:04', 3500, 4),
(60, '20251015062413', 'miindo', 1, '2025-10-15 04:37:29', 3500, 8),
(61, '20251016052847', 'acua', 2, '2025-10-16 03:28:54', 3000, 4),
(62, '20251016053155', 'acua', 2, '2025-10-16 03:31:55', 3000, 4),
(63, '20251016055022', 'acua', 2, '2025-10-16 03:50:25', 3000, 4),
(64, '20251016055058', 'acua', 1, '2025-10-16 04:08:06', 3000, 4),
(65, '20251016055058', 'acua', 1, '2025-10-16 04:11:05', 3000, 4),
(66, '20251016061126', 'miindo', 10, '2025-10-16 04:11:40', 3500, 4),
(67, '20251016061256', 'serponge', 10, '2025-10-16 04:13:07', 12000, 4),
(68, '20251016062138', 'miindo', 1, '2025-10-16 04:22:54', 3500, 4),
(69, '20251016062729', 'acua', 10, '2025-10-16 04:27:40', 3000, 4),
(70, '20251016062943', 'acua', 12, '2025-10-16 04:29:56', 3000, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(15) NOT NULL,
  `nama_user` varchar(255) NOT NULL,
  `alamat_user` varchar(255) NOT NULL,
  `password_user` varchar(255) NOT NULL,
  `no_hp_user` varchar(13) DEFAULT NULL,
  `role` enum('admin','kasir') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `alamat_user`, `password_user`, `no_hp_user`, `role`) VALUES
(2, 'admin', 'Jl cahaya timur', '123123', '0812', 'admin'),
(3, 'kasir', 'Jl cahaya barat', '123', '0824', 'kasir'),
(4, 'bian', 'jalan jalan', 'bian123', '+1 8481', 'admin'),
(5, 'bian', 'jalan jalan', 'bian123', '+1 8481', 'kasir'),
(6, 'biann', 'jalan jalan', 'bian321', '+1 8481', 'kasir'),
(8, 'ian', 'jalan jalan', '123', '8481', 'kasir');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indeks untuk tabel `kasir`
--
ALTER TABLE `kasir`
  ADD PRIMARY KEY (`id_kasir`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`);

--
-- Indeks untuk tabel `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `kasir`
--
ALTER TABLE `kasir`
  MODIFY `id_kasir` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
