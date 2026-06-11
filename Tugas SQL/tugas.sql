-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 11 Jun 2026 pada 10.54
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tugas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dosen`
--

CREATE TABLE `dosen` (
  `kd_dosen` varchar(6) NOT NULL,
  `nama_dosen` varchar(40) NOT NULL,
  `alamat` varchar(40) NOT NULL,
  `kd_prodi` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dosen`
--

INSERT INTO `dosen` (`kd_dosen`, `nama_dosen`, `alamat`, `kd_prodi`) VALUES
('000001', 'EKO PURWANTO, M.Kom', 'SUKOHARJ', '01'),
('000002', 'FAULINDA ELU NASTITI, M.Eng', 'SUKOHARJO', '02'),
('000003', 'JONI MAULINDAR, M.Eng', 'SUKOHARJO', '03'),
('000004', 'SRI SUMARLINDA, M.KOM', 'YOGYAKARTA', '04'),
('000005', 'IKE', 'DEPOK', '05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(9) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `alamat` varchar(30) NOT NULL,
  `kd_prodi` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `alamat`, `kd_prodi`) VALUES
('', 'KHANIF', 'BEKASI', '03'),
('100101001', 'WAHYUDI', 'SURAKARTA', '01'),
('100101002', 'SRIYONO', 'KLATEN', '01'),
('100103001', 'MARIYATUN', 'WONOGIRI', '03'),
('100103002', 'EKO WAHYUDI', 'SURAKARTA', '03'),
('100202001', 'RUSTANTO', 'SUKOHARJO', '02'),
('100202002', 'SRI HANDAYANI', 'SRAGEN', '02'),
('100204001', 'HANDAYANI', 'KLATEN', '04'),
('100204002', 'SRI MARIYATUN', 'SURAKARTA', '04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prodi`
--

CREATE TABLE `prodi` (
  `kd_prodi` varchar(2) NOT NULL,
  `nama_prodi` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `prodi`
--

INSERT INTO `prodi` (`kd_prodi`, `nama_prodi`) VALUES
('01', 'SISTEM INFORMASI'),
('02', 'MANAJEMEN INFORMATIKA'),
('03', 'TEKNIK INFORMATIKA'),
('04', 'TEKNIK KOMPUTER'),
('05', 'ILMU KOMUNIKASI');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`kd_dosen`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indeks untuk tabel `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`kd_prodi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
