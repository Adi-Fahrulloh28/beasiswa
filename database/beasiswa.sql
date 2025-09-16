-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Sep 2025 pada 19.51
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
-- Database: `beasiswa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fuzzy_mamdani`
--

CREATE TABLE `fuzzy_mamdani` (
  `id_fuzzy` bigint(20) UNSIGNED NOT NULL,
  `id_sosial_ekonomi` bigint(20) UNSIGNED NOT NULL,
  `nilai_penghasilan` double NOT NULL,
  `nilai_tanggungan` double NOT NULL,
  `nilai_tempat_tinggal` double NOT NULL,
  `nilai_aset` double NOT NULL,
  `nilai_prioritas` double NOT NULL,
  `hasil_fuzzy` double NOT NULL,
  `status` enum('layak','tidak_layak') NOT NULL,
  `tgl_proses` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(7, '0001_01_01_000000_create_users_table', 1),
(8, '0001_01_01_000001_create_cache_table', 1),
(9, '0001_01_01_000002_create_jobs_table', 1),
(10, '2025_08_09_193757_create_siswa_table', 1),
(11, '2025_08_11_193646_create_sosial_ekonomi_table', 1),
(12, '2025_08_13_172817_create_fuzzy_mamdani_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('iRKW0OAgu4Ibq93GsYYe0DXG4yYBQ5S4oMRnNGUN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzlhb1VsUk4xV3RKa1F6R1MzZzRLd3NHanpGdnpidmU4QlBwaEtacSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fX0=', 1758029148),
('mtAoQPPQnzvFeeEly2wnC3toc7fv2ycXjZ6ssPIn', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZnNlVFNUTVJFd2RBTDltYlZNSTBjdGgxVXFySFdJT2U3UEZ1aXoxNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXN3YSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1758045084);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `nisn` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `nama_ayah` varchar(50) NOT NULL,
  `nama_ibu` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`nisn`, `nama`, `kelas`, `tgl_lahir`, `nama_ayah`, `nama_ibu`, `alamat`, `no_hp`, `created_at`, `updated_at`) VALUES
('0074993217', 'Sansan Mochamad Putra', 'TPM 4', '2007-12-28', 'Asep Supriatna', 'Nyanyas Rosmiati', 'Majalaya, Kabupaten Bandung', '085991364001', '2025-09-16 12:11:00', '2025-09-16 17:34:51'),
('0076054654', 'Kaka Rizdan Al-Ghifari', 'BCP 1', '2007-10-22', 'Kusmara Hadi', 'Lilis Nurhayati', 'Majalaya, Kabupaten Bandung', '081178466022', '2025-09-16 17:31:32', '2025-09-16 17:31:32'),
('0076514723', 'Asbi Astian', 'TKR 3', '2007-06-01', '-', 'Entin Martini', 'Majalaya, Kabupaten Bandung', '089967123199', '2025-09-16 12:26:54', '2025-09-16 17:35:10'),
('0077249561', 'Riky Firdaus', 'TPM 3', '2007-06-29', 'Jaju', 'Siti Aisyah', 'Majalaya, Kabupaten Bandung', '089513344518', '2025-09-16 12:52:09', '2025-09-16 17:35:39'),
('0081119602', 'GIngin Indral Kurniawan', 'TPM 3', '2008-05-31', 'Dadan', 'Nurhayati', 'Majalaya, Kabupaten Bandung', '088122534399', '2025-09-16 12:13:34', '2025-09-16 17:51:24'),
('0081554726', 'Fahri Abdul Zaelani', 'TPM 3', '2008-05-07', 'Tedi Purwadi', 'Kokom Komariah', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:24:37', '2025-09-16 12:24:37'),
('0082132891', 'Nanang Suhendi', 'TPM 4', '2007-11-11', 'Ayi Wahidin', 'Atik Lediawati', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:57:05', '2025-09-16 12:57:05'),
('0082172779', 'Shifa Nurhasanah', 'BCP 2', '2008-05-08', '-', 'Nia Kurniasih', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:53:44', '2025-09-16 12:53:44'),
('0083613619', 'Ryan Hidayat', 'TO 3', '2008-04-07', 'Deden Sarip Hidayat', 'Eneng Fitriani', 'Majalaya, Kabupaten Bandung', '089771375009', '2025-09-16 17:30:28', '2025-09-16 17:30:28'),
('0085497026', 'Hena Nuraeni', 'BCP 1', '2008-09-12', 'Iman Rismana', 'Ening Aningsih', 'Majalaya, Kabupaten Bandung', '089671153090', '2025-09-16 12:22:38', '2025-09-16 17:35:51'),
('0087179445', 'Denis Eka Putra', 'TPM 2', '2008-05-30', 'BUdi Ruswandi', 'Iis Sumarni', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:18:12', '2025-09-16 12:18:12'),
('0089512198', 'Ropi Haerul Anam', 'TPM 1', '2008-12-11', 'Aman', 'Beti Rostati', 'Majalaya, Kabupaten Bandung', '083853535484', '2025-09-16 17:34:13', '2025-09-16 17:34:13'),
('0091208659', 'Wawan Wahyudin', 'TPM 3', '2009-03-07', 'Parman', 'Kartini', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 13:17:38', '2025-09-16 13:17:38'),
('0091880048', 'Azahra Nur Jamilah', 'DKV 1', '2009-09-26', 'Soni Jaya Rohimat (Alm)', 'Susilawati', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:06:31', '2025-09-16 12:06:31'),
('0093292841', 'Rimba Raya Rinjani', 'TO 4', '2009-05-08', 'A. Alviana Kurnia S', 'Dini Mulyani', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:55:40', '2025-09-16 12:55:40'),
('0094491411', 'Ahmad Maulana', 'TO 3', '2009-03-03', 'Kasim', 'Eti', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:39:13', '2025-09-16 12:39:13'),
('0095332763', 'Nadira Naya Agnidya', 'DKV 2', '2009-08-03', 'Heriyanto', 'Neng Maesaroh', 'Majalaya, Kabupaten Bandung', '0822119866534', '2025-09-16 17:29:01', '2025-09-16 17:29:01'),
('0096270079', 'Adittia Cahya Alamsyah', 'TO 3', '2009-03-03', 'Robandi', 'Nuri Nurhayati', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:09:06', '2025-09-16 12:09:06'),
('3081243611', 'Yusuf Ali Yudha', 'TO 3', '2008-12-28', '-', 'Ratna Yuningrat', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:34:36', '2025-09-16 12:34:36'),
('3084299020', 'Danury Nugraha', 'TPM 2', '2008-11-05', '-', 'Lilis Fitriyani', 'Majalaya, Kabupaten Bandung', '0', '2025-09-16 12:07:50', '2025-09-16 12:07:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sosial_ekonomi`
--

CREATE TABLE `sosial_ekonomi` (
  `id_sosial_ekonomi` bigint(20) UNSIGNED NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `jml_penghasilan` varchar(10) NOT NULL,
  `slip_gaji` varchar(225) NOT NULL,
  `tanggungan` varchar(10) NOT NULL,
  `fc_kk` varchar(225) NOT NULL,
  `tempat_tinggal` enum('milik','kontrak','numpang') NOT NULL,
  `rumah` varchar(225) NOT NULL,
  `aset` enum('motor','mobil','emas','tanah','sepeda','tidak_ada') NOT NULL,
  `pkh` varchar(225) DEFAULT NULL,
  `dtks` varchar(225) DEFAULT NULL,
  `sktm` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('operator','walas') NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Adi Fahrulloh', 'operator@gmail.com', 'operator', NULL, '$2y$12$.m785id974fSjAUN8eWasOFv6uKRCf9Ak/Ngj3lBzdSY377VMUlcG', NULL, '2025-09-16 11:51:32', '2025-09-16 11:51:32'),
(2, 'Deris Firmansyah', 'walas@gmail.com', 'walas', NULL, '$2y$12$10VRk5THZfFV6AO7h8dtW.q/K7aHcKvI2dGEkgQ/FeN7MUH538fV6', NULL, '2025-09-16 11:51:37', '2025-09-16 11:51:37');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `fuzzy_mamdani`
--
ALTER TABLE `fuzzy_mamdani`
  ADD PRIMARY KEY (`id_fuzzy`),
  ADD KEY `fuzzy_mamdani_id_sosial_ekonomi_index` (`id_sosial_ekonomi`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nisn`);

--
-- Indeks untuk tabel `sosial_ekonomi`
--
ALTER TABLE `sosial_ekonomi`
  ADD PRIMARY KEY (`id_sosial_ekonomi`),
  ADD UNIQUE KEY `sosial_ekonomi_nisn_unique` (`nisn`),
  ADD KEY `sosial_ekonomi_nisn_index` (`nisn`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `fuzzy_mamdani`
--
ALTER TABLE `fuzzy_mamdani`
  MODIFY `id_fuzzy` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `sosial_ekonomi`
--
ALTER TABLE `sosial_ekonomi`
  MODIFY `id_sosial_ekonomi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `fuzzy_mamdani`
--
ALTER TABLE `fuzzy_mamdani`
  ADD CONSTRAINT `fuzzy_mamdani_id_sosial_ekonomi_foreign` FOREIGN KEY (`id_sosial_ekonomi`) REFERENCES `sosial_ekonomi` (`id_sosial_ekonomi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sosial_ekonomi`
--
ALTER TABLE `sosial_ekonomi`
  ADD CONSTRAINT `sosial_ekonomi_nisn_foreign` FOREIGN KEY (`nisn`) REFERENCES `siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
