-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Agu 2025 pada 02.27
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
-- Database: `reservasi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `agendas`
--

CREATE TABLE `agendas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `end_date` timestamp NULL DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bidang` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `agendas`
--

INSERT INTO `agendas` (`id`, `title`, `description`, `start_date`, `end_date`, `location`, `created_at`, `updated_at`, `bidang`, `deskripsi`, `lokasi`) VALUES
(1, 'Rapat Koordinasi', 'Rapat koordinasi bulanan untuk mengevaluasi program kerja', '2025-07-14 17:00:00', '2025-07-14 17:00:00', 'Ruang Rapat Utama', '2025-07-18 13:13:46', '2025-07-18 13:13:46', NULL, NULL, NULL),
(2, 'Pelatihan Staff', 'Pelatihan penggunaan aplikasi baru untuk staff', '2025-07-15 17:00:00', '2025-07-15 17:00:00', 'Ruang Pelatihan', '2025-07-18 13:13:47', '2025-08-07 06:41:29', '-', NULL, 'Ruang Pelatihan'),
(3, 'Sosialisasi Aplikasi', 'Sosialisasi aplikasi sistem informasi terbaru', '2025-07-17 17:00:00', '2025-07-17 17:00:00', 'Aula Utama', '2025-07-18 13:13:47', '2025-07-18 13:13:47', NULL, NULL, NULL),
(4, 'Apel Pagi', 'Apel pagi rutin pegawai', '2025-07-20 00:30:00', '2025-07-20 01:00:00', 'Lapangan Upacara', '2025-07-18 13:13:47', '2025-08-12 02:25:05', '-', NULL, 'Halaman'),
(5, 'Rapat Anggaran', 'Pembahasan anggaran kegiatan triwulan', '2025-07-21 17:00:00', '2025-07-21 17:00:00', 'Ruang Rapat Kecil', '2025-07-18 13:13:47', '2025-07-18 13:13:47', NULL, NULL, NULL),
(6, 'Evaluasi Program', 'Evaluasi program kerja semester pertama', '2025-07-22 17:00:00', '2025-07-22 17:00:00', 'Ruang Rapat Utama', '2025-07-18 13:13:47', '2025-08-07 06:40:09', '-', NULL, 'Ruang Rapat'),
(7, 'Workshop Teknologi', 'Workshop tentang teknologi terbaru di bidang komunikasi', '2025-07-24 17:00:00', '2025-07-24 17:00:00', 'Ruang Pelatihan', '2025-07-18 13:13:47', '2025-07-18 13:13:47', NULL, NULL, NULL),
(8, 'Kunjungan Tamu', 'Kunjungan dari instansi terkait', '2025-07-26 02:00:00', '2025-07-26 07:00:00', 'Ruang Tamu', '2025-07-18 13:13:47', '2025-08-12 02:31:53', '-', NULL, 'Ruang Tamu'),
(9, 'Monitoring Program', 'Monitoring program kerja bulanan', '2025-07-27 17:00:00', '2025-07-27 17:00:00', 'Ruang Rapat Kecil', '2025-07-18 13:13:47', '2025-08-07 06:40:54', '-', NULL, 'Ruang Rapat Kecil'),
(10, 'Rapat Pimpinan', 'Rapat pimpinan untuk evaluasi kinerja', '2025-07-29 17:00:00', '2025-07-29 17:00:00', 'Ruang Pimpinan', '2025-07-18 13:13:47', '2025-07-18 13:13:47', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `agenda_pegawai`
--

CREATE TABLE `agenda_pegawai` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `agenda_id` bigint(20) UNSIGNED NOT NULL,
  `pegawai_id` bigint(20) UNSIGNED NOT NULL,
  `ditugaskan_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `attendance_logs`
--

CREATE TABLE `attendance_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guest_id` bigint(20) UNSIGNED NOT NULL,
  `reservation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `waktu_checkin` datetime NOT NULL,
  `waktu_checkout` datetime DEFAULT NULL,
  `foto_wajah` longtext DEFAULT NULL,
  `status` enum('hadir','pulang') NOT NULL DEFAULT 'hadir',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Struktur dari tabel `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guest_id` bigint(20) UNSIGNED NOT NULL,
  `reservation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `feedback_text` text NOT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `feedback`
--

INSERT INTO `feedback` (`id`, `guest_id`, `reservation_id`, `feedback_text`, `rating`, `created_at`, `updated_at`) VALUES
(2, 2, NULL, 'MAGANG', 4, '2025-07-18 13:56:47', '2025-07-18 13:56:47'),
(4, 5, NULL, 'Jos', 4, '2025-07-20 01:23:42', '2025-07-20 01:23:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guests`
--

CREATE TABLE `guests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` time DEFAULT NULL,
  `barcode` varchar(255) NOT NULL,
  `foto_wajah` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guests`
--

INSERT INTO `guests` (`id`, `nama`, `email`, `no_hp`, `instansi`, `keperluan`, `tanggal`, `jam`, `barcode`, `foto_wajah`, `created_at`, `updated_at`) VALUES
(1, 'grrwgw', 'Hercoars54@zohomail.com', '621234588890', 'rwgw', 'aerhgerhe', '2025-07-23', '20:52:00', 'RSV-JLPSWOYV', 'photos/guest_2_1752846874.jpeg', '2025-07-18 13:54:21', '2025-07-18 13:54:35'),
(2, 'test', 'admin@ciamiskab.go.id', '082147684328', 'test', 'magang', '2025-07-18', '20:56:24', 'WLK-MD8VU4F9-2DWN9', 'data:image/jpeg;base64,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', '2025-07-18 13:56:24', '2025-07-18 13:56:28'),
(3, 'Naufal Akramziyad P.H', 'naufalakramziyad53@gmail.com', '6282147684328', 'UNY', 'Magang', '2025-07-22', '08:00:00', 'RSV-9GTOZXKX', 'photos/guest_4_1752973879.jpeg', '2025-07-20 01:09:32', '2025-07-20 01:11:20'),
(4, 'Naufal Akramziyad Putra Heryadi', 'naufalakramziyad53@gmail.com', '6282147684328', 'UNY', NULL, NULL, NULL, 'WLK-MDAZINSG-3WSGA', NULL, '2025-07-20 01:15:00', '2025-07-20 01:15:00'),
(5, 'Naufal Akramziyad Putra Heryadi', 'naufalakramziyad53@gmail.com', '6282147684328', 'UNY', 'Magang', '2025-07-20', '08:15:18', 'WLK-MDAZJ243-GOM2B', 'data:image/jpeg;base64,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', '2025-07-20 01:15:18', '2025-07-20 01:16:11');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_02_040158_create_reservations_table', 2),
(5, '2025_06_02_043854_add_checkin_fields_to_reservations_table', 2),
(6, '2025_06_04_002013_create_agendas_table', 2),
(7, '2025_06_05_165430_add_whatsapp_number_to_reservations_table', 2),
(8, '2025_06_05_185725_create_pegawais_table', 2),
(9, '2025_06_05_190242_add_bidang_to_pegawai_table', 2),
(10, '2025_06_05_192623_update_agendas_table_add_bidang_lokasi_deskripsi', 2),
(11, '2025_06_05_192658_create_agenda_pegawai_table', 2),
(12, '2025_06_08_153030_create_whatsapp_sessions_table', 2),
(13, '2025_06_10_084146_add_ditugaskan_oleh_to_agenda_pegawai_table', 2),
(14, '2025_06_10_091500_add_timestamps_to_agenda_pegawai', 2),
(15, '2025_06_26_000001_create_guests_table', 2),
(16, '2025_06_26_000002_create_feedback_table', 2),
(17, '2025_06_26_000003_create_attendance_logs_table', 2),
(18, '2025_07_01_133002_add_ticket_number_to_reservations_table', 2),
(19, '2025_07_03_205927_modify_foto_wajah_column_in_guests_table', 2),
(20, '2025_07_12_000001_add_jam_selesai_to_reservations_table', 2),
(21, '2025_07_14_000001_add_keperluan_tanggal_jam_to_guests_table', 2),
(22, '2025_07_16_162658_modify_foto_wajah_column_in_attendance_logs_table', 2),
(23, '2025_07_18_204204_create_sessions_table', 3),
(24, '2025_08_08_085115_add_letter_file_to_reservations_table', 3);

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
-- Struktur dari tabel `pegawais`
--

CREATE TABLE `pegawais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `no_whatsapp` varchar(255) NOT NULL,
  `is_kepala_bidang` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bidang` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pegawais`
--

INSERT INTO `pegawais` (`id`, `nama`, `jabatan`, `no_whatsapp`, `is_kepala_bidang`, `created_at`, `updated_at`, `bidang`) VALUES
(2, 'Irfan Nugraha, S.Gpt', 'Anggota', '0882002125311', 0, '2025-08-08 07:42:31', '2025-08-11 07:54:03', 'APTIKA'),
(4, 'Aldi Awaludin, S.Gpt', 'Anggota', '0882002125311', 0, '2025-08-11 07:53:28', '2025-08-11 07:53:55', 'APTIKA'),
(5, 'Daffa Luthfianza, S.Gpt', 'Anggota', '0882002125311', 0, '2025-08-11 07:54:32', '2025-08-11 07:54:32', 'APTIKA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `purpose` text NOT NULL,
  `surat_dinas` varchar(255) NOT NULL,
  `letter_file` varchar(255) DEFAULT NULL,
  `to_meet` varchar(255) DEFAULT NULL,
  `date_confirmed` date DEFAULT NULL,
  `time_confirmed` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `ticket_pdf` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `checked_in` tinyint(1) NOT NULL DEFAULT 0,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `ticket_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reservations`
--

INSERT INTO `reservations` (`id`, `name`, `instansi`, `email`, `purpose`, `surat_dinas`, `letter_file`, `to_meet`, `date_confirmed`, `time_confirmed`, `jam_selesai`, `status`, `ticket_pdf`, `created_at`, `updated_at`, `checked_in`, `checked_in_at`, `whatsapp_number`, `ticket_number`) VALUES
(13, 'Irfan Nugraha', 'Ciamis', 'irfan@gmail.com', 'Tidak ada', 'surat_dinas/EYF8qau7NfNz6fMiugeDvNXJ3Bm8FthE4MTLYpfe.pdf', NULL, 'Tatang', '2025-08-12', '14:44:00', '15:44:00', 'pending', NULL, '2025-08-08 06:44:29', '2025-08-12 07:53:58', 0, NULL, '0882002125311', 'RSV-6PV53UKF'),
(14, 'GinGon', 'XTC', 'gingon@gmail.com', 'Data Touring', 'surat_dinas/lBVm9ujR1IbYjwNCTUXkt1pVWJxPUogIKGSHE4vd.pdf', NULL, 'Daffa', '2025-08-12', '09:50:00', '10:50:00', 'approved', NULL, '2025-08-10 11:56:14', '2025-08-11 01:51:20', 0, NULL, '0882002125311', 'RSV-WXA0ZTFU'),
(15, 'Aang', 'Quantum', 'angangang@gmail.com', 'Nagih KIP', 'surat_dinas/M8PugqFfzRjnMvEuIRPzpyd4GIZdZ4JaQxGWnV5f.pdf', NULL, 'Tatang', '2025-08-11', '10:01:00', '11:01:00', 'rejected', NULL, '2025-08-10 11:57:55', '2025-08-11 07:49:59', 0, NULL, '0882002125311', 'RSV-PPYT7JHZ'),
(16, 'Ela', 'Quantum', 'ela.quantum@gmail.com', 'Nagih  KIP', 'surat_dinas/7VkDe2oCBPkGsvNL6eFilOImsi7duD3K5XncP9Us.pdf', NULL, 'Irfan', '2025-08-11', '09:09:00', '10:09:00', 'rejected', NULL, '2025-08-11 02:07:29', '2025-08-11 03:15:10', 0, NULL, '62234567890567', 'RSV-NJIPLBMW'),
(17, 'Daffa Tiktok', 'Quatum', 'daffa@gmail.com', 'Magang', 'surat_dinas/4XhKed01NxkVXSbEYn0hR6jpxIvM2h4vFFNnozSj.pdf', NULL, 'AANG', '2025-08-12', '14:16:00', '15:16:00', 'approved', NULL, '2025-08-11 02:52:49', '2025-08-11 06:16:41', 0, NULL, '6285532545678', 'RSV-HLHF4N2D'),
(18, 'kjfgd', 'dfgh', 'iug@gmail.com', 'oiuyhfg', 'surat_dinas/LpsX8fLdP6l3w9PA223oUCbM9jbvGccbO87OaXyw.pdf', NULL, 'Tatang', '2025-08-12', '14:34:00', '15:34:00', 'pending', NULL, '2025-08-11 06:28:54', '2025-08-12 07:53:37', 0, NULL, '626576890', 'RSV-AJGOXWI1');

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
('16fGkfN62B3Wnjo3r8nJKHJmZaOOHXErn7aeo1Zs', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVDBpdFlvMzZCRGFlaWZGaVFXWlpISmtYQUlJS0J1bk05S0JZMFgxVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1754962397),
('aYSfcNCNjQhRsA1NggpLNXlGLcQR5se0g24FEs5U', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicW5SdndxcVBnZ1BEQldYZ0tKczF6dGJVTjRRZzQ0OXRSTE44cExpYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9yZXNlcnZhc2kvbGloYXQtdGlrZXQvMTciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754980078),
('B7U4j8P4MqNxlMRWNqRetTaIZri4natm2uDTzk7a', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWFkb3Q0OG1KWms4Rk1RRUFBYUxybHZmMGJyV2licXVyUVM2bG4wOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9yZXNlcnZhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754984699),
('BqG8zQKViJOLHanmfZAyuHHE0W9AtZOBE0NFLx1M', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1k5Sk4xaklYU1ZIblpCRnRTc3UzTlhtdXJCSU9ENmhvZEZrYmttTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9idWt1LXRhbXUvc3RhdGlzdGlrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754963348),
('gV7SDsar6gw4mnWAgxBD3wP6Eh2nUi1tJCC3QnLM', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUk1rMVY5b1luT0hObVNHdzFsM21Fck85QWh4QU1CVmgxNnpJU2V0cCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9idWt1LXRhbXUvc3RhdGlzdGlrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754962063),
('IUY2cnssFSFuvjilVH48JTYS5lY20brjKd8m2B53', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZjcyQXpFZ2twZmpWVDNCZWlOOGdlQzB2eks0WUVBRTNPM3pRMnk3MiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9idWt1LXRhbXUvNSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO319', 1754983347),
('NPfhjMfr1SLYjiPhocKHpPWlEUWIJ5GXLNUSeztn', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaHp2VzdrRVhvNWlscXNISDFPVzdxdnFHYVMwQ2lBeGdObW1XaFBTciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9yZXNlcnZhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754985241),
('PvALQj24gVZglXxKhli7rO1O7QqmDCK4tRQ8Mk5l', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRUR0NWltdnJKVHVVT3B5aU5tajZidDNvcDNjbWkzeXdKUEVPZXFMViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754980252),
('Tc59smgTzjbdspC8cU6R0aUWuFa9vkhFG2GMnJra', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ0hCa1ZTWjVnU0dGSnVlUUo0OGdZVzBINXBYSUpwOUNSNDVJamQxWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTE3OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2FnZW5kYS1ldmVudHM/ZW5kPTIwMjUtMDktMDdUMDAlM0EwMCUzQTAwJTJCMDclM0EwMCZzdGFydD0yMDI1LTA3LTI3VDAwJTNBMDAlM0EwMCUyQjA3JTNBMDAiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM3OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vYnVrdS10YW11Ijt9fQ==', 1754970336),
('ZzLXkTV7z3zMOsrJcGVfcO4A99rGf8CHeyaoZUmo', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVEpTdzc4VDVZNloxTWdQMmltUjhjWWt5NUxSMzI4eHVPYUZRVHVFSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9yZXNlcnZhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1754984066);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@diskominfo.com', NULL, '$2y$12$0RJSB4xlJwCW4MI5zFvuGOxL.qxQ2WoQl5Wv9UNHZl4I0n74j5iFS', NULL, '2025-07-18 13:13:46', '2025-07-18 13:13:46'),
(6, 'Administartor', 'admin@gmail.com', NULL, '$2y$12$Xbb.HkKn1ln8MK/u79uYteCkS9OKNzwpQAO2fj.yrRaDk1R/C5Otq', NULL, '2025-08-13 00:26:54', '2025-08-13 00:26:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `whatsapp_sessions`
--

CREATE TABLE `whatsapp_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wa_number` varchar(255) NOT NULL,
  `agenda_id` bigint(20) UNSIGNED NOT NULL,
  `last_interaction` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `agenda_pegawai`
--
ALTER TABLE `agenda_pegawai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agenda_pegawai_agenda_id_foreign` (`agenda_id`),
  ADD KEY `agenda_pegawai_pegawai_id_foreign` (`pegawai_id`);

--
-- Indeks untuk tabel `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_logs_guest_id_foreign` (`guest_id`),
  ADD KEY `attendance_logs_reservation_id_foreign` (`reservation_id`);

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
-- Indeks untuk tabel `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedback_guest_id_foreign` (`guest_id`),
  ADD KEY `feedback_reservation_id_foreign` (`reservation_id`);

--
-- Indeks untuk tabel `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guests_barcode_unique` (`barcode`);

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
-- Indeks untuk tabel `pegawais`
--
ALTER TABLE `pegawais`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservations_ticket_number_unique` (`ticket_number`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `whatsapp_sessions`
--
ALTER TABLE `whatsapp_sessions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `agendas`
--
ALTER TABLE `agendas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `agenda_pegawai`
--
ALTER TABLE `agenda_pegawai`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `attendance_logs`
--
ALTER TABLE `attendance_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `guests`
--
ALTER TABLE `guests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `pegawais`
--
ALTER TABLE `pegawais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `whatsapp_sessions`
--
ALTER TABLE `whatsapp_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `agenda_pegawai`
--
ALTER TABLE `agenda_pegawai`
  ADD CONSTRAINT `agenda_pegawai_agenda_id_foreign` FOREIGN KEY (`agenda_id`) REFERENCES `agendas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `agenda_pegawai_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawais` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD CONSTRAINT `attendance_logs_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_logs_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
