-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 15 Nov 2025 pada 16.42
-- Versi server: 8.4.3
-- Versi PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `cv_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `summary` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `biodata`
--

INSERT INTO `biodata` (`id`, `full_name`, `phone`, `email`, `location`, `summary`, `created_at`) VALUES
(1, 'Muhammad Fakhri Fauzi', '083870879765', 'fakhrifauzi112@gmail.com', 'Sukabumi, Indonesia', 'Saya adalah lulusan S1 Teknik Informatika Universitas Muhammadiyah Sukabumi yang memiliki kemampuan administrasi perkantoran serta keterampilan di bidang IT seperti troubleshooting dasar, instalasi software, pengelolaan data, dan pemeliharaan perangkat. Saya berpengalaman langsung dalam pelayanan publik saat PKL di Kecamatan, dan juga telah melakukan kerja praktik sebagai bagian dari tim IT di perusahaan. Saya siap bekerja secara profesional, teliti, dan mampu beradaptasi di lingkungan kerja yang dinamis.', '2025-11-14 14:53:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `education`
--

CREATE TABLE `education` (
  `id` int NOT NULL,
  `institution` varchar(250) NOT NULL,
  `study_program` varchar(200) DEFAULT NULL,
  `year_graduated` varchar(50) DEFAULT NULL,
  `description` text,
  `order_index` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `education`
--

INSERT INTO `education` (`id`, `institution`, `study_program`, `year_graduated`, `description`, `order_index`) VALUES
(1, 'Universitas Muhammadiyah Sukabumi', 'Teknik Informatika', '2023 - 2027', NULL, 1),
(2, 'SMK Pasim  plus ', 'Rekayasa Perangkat Lunak ', '2020 - 2023', NULL, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `experience`
--

CREATE TABLE `experience` (
  `id` int NOT NULL,
  `title` varchar(250) NOT NULL,
  `company` varchar(200) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `start_date` varchar(50) DEFAULT NULL,
  `end_date` varchar(50) DEFAULT NULL,
  `description` text,
  `order_index` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `experience`
--

INSERT INTO `experience` (`id`, `title`, `company`, `location`, `start_date`, `end_date`, `description`, `order_index`) VALUES
(1, 'Staf Administrasi', 'Kecamatan Cisaat', 'Sukabumi', 'Juni 2022', 'Agustus 2022', 'Mengelola surat masuk & keluar, menyusun serta mengarsipkan dokumen, membantu penginputan data kependudukan, memeriksa kelengkapan berkas, mendukung pelayanan masyarakat seperti pembuatan surat pengantar dan legalisir, menyusun rekap data bulanan & pencatatan kegiatan harian staf.', 1),
(2, 'Team IT', 'PT Sarana Bani Medika', 'Sukabumi', 'Desember 2025', 'Juli 2026', 'Maintenance perangkat komputer, instalasi software, pengecekan jaringan, troubleshooting error, perbaikan koneksi internet dan printer, pengelolaan data dan backup file.', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int NOT NULL,
  `title` varchar(250) NOT NULL,
  `description` text,
  `link` varchar(300) DEFAULT NULL,
  `year` varchar(20) DEFAULT NULL,
  `order_index` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `portfolio`
--

INSERT INTO `portfolio` (`id`, `title`, `description`, `link`, `year`, `order_index`) VALUES
(1, 'projek warung', 'saya mengerjakan projek ini untuk mempermudah setiap warung untuk menjadikan pembukuan seperti jumlah barang,stok barang dan harga barang', 'https://github.com/fakhri113/projek.git', '2022', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `skills`
--

CREATE TABLE `skills` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` enum('Hard','Soft') DEFAULT 'Hard',
  `level` int DEFAULT '0',
  `order_index` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `skills`
--

INSERT INTO `skills` (`id`, `name`, `category`, `level`, `order_index`) VALUES
(1, 'Komunikasi', 'Soft', 80, 1),
(2, 'PHP', 'Hard', 75, 2),
(3, 'Mysql', 'Hard', 70, 3),
(4, 'Python', 'Hard', 80, 4),
(5, 'HTML & CSS', 'Hard', 75, 5),
(6, 'Manajemen waktu', 'Soft', 100, 6);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `experience`
--
ALTER TABLE `experience`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `education`
--
ALTER TABLE `education`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `experience`
--
ALTER TABLE `experience`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
