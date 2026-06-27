-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Jun 2026 pada 08.29
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ujianlab_febriadha_013_2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_jabatan_febriadha`
--

CREATE TABLE `tbl_jabatan_febriadha` (
  `id_jabatan` varchar(11) NOT NULL,
  `nama_jabatan` varchar(50) NOT NULL,
  `gaji_pokok` int(11) NOT NULL,
  `tunjangan_jabatan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_jabatan_febriadha`
--

INSERT INTO `tbl_jabatan_febriadha` (`id_jabatan`, `nama_jabatan`, `gaji_pokok`, `tunjangan_jabatan`) VALUES
('1', 'Manager IT', 8500000, 850000),
('1122', 'cleaning service', 1500000, 400000),
('2837', 'pegawai magang', 1000000, 250000),
('3', 'Manager Pemasaran', 8000000, 800000),
('4', 'Staff IT', 4500000, 450000),
('5', 'Staff Keuangan', 5000000, 500000),
('6', 'Staff Pemasaran', 4750000, 475000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_karyawan_febriadha`
--

CREATE TABLE `tbl_karyawan_febriadha` (
  `id_karyawan` varchar(11) NOT NULL,
  `nama` varchar(35) NOT NULL,
  `id_jabatan` varchar(11) NOT NULL,
  `status` enum('Kawin','Belum Kawin') NOT NULL,
  `jumlah_anak` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_karyawan_febriadha`
--

INSERT INTO `tbl_karyawan_febriadha` (`id_karyawan`, `nama`, `id_jabatan`, `status`, `jumlah_anak`) VALUES
('33444', 'andi', '1', 'Kawin', 2),
('38484', 'budi', '1122', 'Kawin', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transaksi_febriadha`
--

CREATE TABLE `tbl_transaksi_febriadha` (
  `id_transaksi` varchar(11) NOT NULL,
  `tanggal` date NOT NULL,
  `id_karyawan` varchar(11) NOT NULL,
  `tunjangan_anak` int(11) NOT NULL,
  `bpjs` int(11) NOT NULL,
  `total_pendapatan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_transaksi_febriadha`
--

INSERT INTO `tbl_transaksi_febriadha` (`id_transaksi`, `tanggal`, `id_karyawan`, `tunjangan_anak`, `bpjs`, `total_pendapatan`) VALUES
('TRS01', '2026-06-26', '33444', 1700000, 340000, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user_febriadha`
--

CREATE TABLE `tbl_user_febriadha` (
  `Id_user` varchar(11) NOT NULL,
  `user_name` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_user_febriadha`
--

INSERT INTO `tbl_user_febriadha` (`Id_user`, `user_name`, `email`, `password`) VALUES
('1', 'admin', 'admin@yahoo.com', 'Admin123'),
('11', 'ani', 'ani@mail.com', 'ani'),
('2', 'Operator', 'op@yahoo.com', 'Op123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_jabatan_febriadha`
--
ALTER TABLE `tbl_jabatan_febriadha`
  ADD PRIMARY KEY (`id_jabatan`);

--
-- Indeks untuk tabel `tbl_karyawan_febriadha`
--
ALTER TABLE `tbl_karyawan_febriadha`
  ADD PRIMARY KEY (`id_karyawan`),
  ADD KEY `fk_jabatan` (`id_jabatan`);

--
-- Indeks untuk tabel `tbl_transaksi_febriadha`
--
ALTER TABLE `tbl_transaksi_febriadha`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_karyawan` (`id_karyawan`);

--
-- Indeks untuk tabel `tbl_user_febriadha`
--
ALTER TABLE `tbl_user_febriadha`
  ADD PRIMARY KEY (`Id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_karyawan_febriadha`
--
ALTER TABLE `tbl_karyawan_febriadha`
  ADD CONSTRAINT `fk_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `tbl_jabatan_febriadha` (`id_jabatan`);

--
-- Ketidakleluasaan untuk tabel `tbl_transaksi_febriadha`
--
ALTER TABLE `tbl_transaksi_febriadha`
  ADD CONSTRAINT `fk_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `tbl_karyawan_febriadha` (`id_karyawan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
