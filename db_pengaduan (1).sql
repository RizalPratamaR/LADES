-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Jun 2026 pada 13.09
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
-- Database: `db_pengaduan`
--
CREATE DATABASE IF NOT EXISTS `db_pengaduan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_pengaduan`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaduan`
--

DROP TABLE IF EXISTS `pengaduan`;
CREATE TABLE `pengaduan` (
  `id_pengaduan` int(11) NOT NULL,
  `namaPelapor` varchar(100) NOT NULL,
  `noHp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `isiLaporan` text NOT NULL,
  `lokasiKejadian` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggalKejadian` datetime NOT NULL,
  `status` enum('Belum Ditanggapi','Valid','Tidak Valid','Proses','Pengerjaan','Selesai') DEFAULT 'Belum Ditanggapi',
  `tanggapan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaduan`
--

INSERT INTO `pengaduan` (`id_pengaduan`, `namaPelapor`, `noHp`, `alamat`, `isiLaporan`, `lokasiKejadian`, `gambar`, `tanggalKejadian`, `status`, `tanggapan`) VALUES
(5, 'd', '00', 'jj', 'j', 'jjj', 'uploadPengguna/6a3cf227b1b83_pp wa.png', '2026-06-25 11:17:27', 'Valid', 'Iya sekarang akan ditindak lanjuti 3-7 hari');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

DROP TABLE IF EXISTS `saran`;
CREATE TABLE `saran` (
  `id_saran` int(11) NOT NULL,
  `namaPengirim` varchar(100) NOT NULL,
  `noHp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `isiSaran` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Belum Ditanggapi',
  `tanggapan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id_saran`, `namaPengirim`, `noHp`, `alamat`, `isiSaran`, `tanggal`, `status`, `tanggapan`) VALUES
(1, 'r', '9999', 'hh', 'hh', '2026-06-25 11:59:30', 'Belum Ditanggapi', ''),
(2, 'RIZAL ROCMADANI', '09899', 'pisang', 'Tambah lampu jalan', '2026-06-25 12:16:19', 'Belum Ditanggapi', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`);

--
-- Indeks untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id_saran`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id_pengaduan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `saran`
--
ALTER TABLE `saran`
  MODIFY `id_saran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
