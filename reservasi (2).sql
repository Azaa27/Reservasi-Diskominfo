-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Nov 2025 pada 04.26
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

--
-- Dumping data untuk tabel `attendance_logs`
--

INSERT INTO `attendance_logs` (`id`, `guest_id`, `reservation_id`, `waktu_checkin`, `waktu_checkout`, `foto_wajah`, `status`, `created_at`, `updated_at`) VALUES
(14, 16, 39, '2025-11-13 09:16:52', '2025-11-13 09:38:38', NULL, 'pulang', '2025-11-13 02:16:52', '2025-11-13 02:38:38'),
(15, 17, 40, '2025-11-16 22:33:07', '2025-11-16 22:34:30', NULL, 'pulang', '2025-11-16 15:33:07', '2025-11-16 15:34:30');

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
(6, 16, NULL, 'Contoh 1', 5, '2025-11-13 02:38:13', '2025-11-13 02:38:13'),
(7, 17, NULL, 'Josss', 5, '2025-11-16 15:34:06', '2025-11-16 15:34:06');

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
  `ticket_number` varchar(50) NOT NULL,
  `barcode` varchar(255) NOT NULL,
  `foto_wajah` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guests`
--

INSERT INTO `guests` (`id`, `nama`, `email`, `no_hp`, `instansi`, `keperluan`, `tanggal`, `jam`, `ticket_number`, `barcode`, `foto_wajah`, `created_at`, `updated_at`) VALUES
(16, 'Contoh 1', 'contoh1@gmail.com', '1234567890', 'Contoh 1', 'Contoh 1', '2025-11-13', '09:16:52', 'TKT-O7GKSHDA', 'RSV-UD9JXA7I', NULL, '2025-11-13 02:16:52', '2025-11-13 02:16:52'),
(17, 'Contoh 2', 'contoh2@gmail.com', '1234567890', 'Contoh 2', 'Contoh 2', '2025-11-16', '22:33:07', 'TKT-BBJVPGPW', 'RSV-YIXIQ683', NULL, '2025-11-16 15:33:07', '2025-11-16 15:33:07');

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
(24, '2025_08_08_085115_add_letter_file_to_reservations_table', 3),
(25, '2025_09_02_092647_add_tanggal_kunjungan_to_reservations_table', 4),
(26, '2025_09_05_112717_alter_reservations_add_status_gagal', 4),
(27, '2025_09_10_084520_add_feedback_to_reservations_table', 4),
(28, '2025_09_10_132307_create_pinjaman_table', 5),
(29, '2025_09_10_133133_add_type_to_reservations_table', 6),
(30, '2025_09_10_134246_create_pinjamen_table', 7),
(31, '2025_09_11_081821_create_pinjamen_table', 8);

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
(2, 'Irfan Nugraha, S.Gpt.', 'Anggota', '0882002125311', 0, '2025-08-08 07:42:31', '2025-08-15 07:20:34', 'APTIKA'),
(4, 'Aldi Awaludin, S.Gpt.', 'Anggota', '0882002125311', 0, '2025-08-11 07:53:28', '2025-08-15 07:20:17', 'APTIKA'),
(5, 'Daffa Luthfianza, S.Gpt.', 'Anggota', '0882002125311', 0, '2025-08-11 07:54:32', '2025-08-15 07:20:28', 'APTIKA'),
(6, 'Gianetha Zettira Suhendar, S.Gpt.', 'Anggota', '0882002125311', 0, '2025-08-15 07:19:54', '2025-08-15 07:19:54', 'APTIKA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nomor_pinjaman` varchar(255) NOT NULL,
  `nama_peminjam` varchar(255) NOT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `barang` varchar(255) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `item_quantity` int(11) DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `keperluan` text NOT NULL,
  `dokumen` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `nomor_pinjaman`, `nama_peminjam`, `instansi`, `barang`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `email`, `whatsapp`, `item_name`, `item_quantity`, `borrow_date`, `return_date`, `keperluan`, `dokumen`, `status`, `created_at`, `updated_at`) VALUES
(4, 'PNJ-473514-227', 'Peminjam 1', 'Peminjam 1', NULL, NULL, NULL, NULL, 'peminjam1@gmail.com', '1234567890', 'Kamera', 5, '2025-11-14', '2025-11-15', 'Peminjam 1', NULL, 'pending', '2025-11-14 07:10:41', '2025-11-14 07:10:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('kunjungan','pinjaman') NOT NULL DEFAULT 'kunjungan',
  `name` varchar(255) NOT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `purpose` text NOT NULL,
  `surat_dinas` varchar(255) DEFAULT NULL,
  `file_pinjaman` varchar(255) DEFAULT NULL,
  `letter_file` varchar(255) DEFAULT NULL,
  `to_meet` varchar(255) DEFAULT NULL,
  `tanggal_kunjungan` date DEFAULT NULL,
  `date_confirmed` date DEFAULT NULL,
  `time_confirmed` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status` enum('pending','approved','rejected','gagal') NOT NULL DEFAULT 'pending',
  `ticket_pdf` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `checked_in` tinyint(1) NOT NULL DEFAULT 0,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `ticket_number` varchar(255) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `rating` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reservations`
--

INSERT INTO `reservations` (`id`, `type`, `name`, `instansi`, `email`, `purpose`, `surat_dinas`, `file_pinjaman`, `letter_file`, `to_meet`, `tanggal_kunjungan`, `date_confirmed`, `time_confirmed`, `jam_selesai`, `status`, `ticket_pdf`, `created_at`, `updated_at`, `checked_in`, `checked_in_at`, `whatsapp_number`, `ticket_number`, `feedback`, `rating`) VALUES
(39, 'kunjungan', 'Contoh 1', 'Contoh 1', 'contoh1@gmail.com', 'Contoh 1', 'surat_dinas/BipkkTIiWrJWN7yp0UbKcms1xs4fSxnUcyyPRQN8.pdf', NULL, NULL, 'Contoh 1', NULL, '2025-11-13', '09:13:00', '10:13:00', 'approved', NULL, '2025-11-13 01:49:36', '2025-11-13 02:16:52', 1, '2025-11-13 02:16:52', '1234567890', 'RSV-UD9JXA7I', NULL, NULL),
(40, 'kunjungan', 'Contoh 2', 'Contoh 2', 'contoh2@gmail.com', 'Contoh 2', NULL, NULL, NULL, 'Tatang', NULL, '2025-11-16', '22:31:00', '23:31:00', 'approved', NULL, '2025-11-13 02:01:57', '2025-11-16 15:33:07', 1, '2025-11-16 15:33:07', '1234567890', 'RSV-YIXIQ683', NULL, NULL),
(41, 'kunjungan', 'Contoh 3', 'Contoh 3', 'contoh3@gmail.com', 'Contoh 3', 'surat_dinas/31VOJsMtmvXP95Qy3Dirh6Td9Snh984Ivog4gqkL.pdf', NULL, NULL, 'Dadan', NULL, '2025-11-19', '12:00:00', '13:00:00', 'gagal', NULL, '2025-11-13 02:02:48', '2025-11-20 02:14:49', 0, NULL, '1234567890', 'RSV-LZSA6V94', NULL, NULL),
(42, 'kunjungan', 'Gingin', 'LP2Q', 'gingin@gmail.com', 'Yapping', 'surat_dinas/uqoD7EkMrpr7oNA9893Fv72Q5UbeZbhJ9vPGzzkv.pdf', NULL, NULL, 'Upa', NULL, '2025-11-25', '12:00:00', '13:00:00', 'approved', NULL, '2025-11-18 04:48:39', '2025-11-18 04:49:41', 0, NULL, '0987654321', 'RSV-MBOBAG1V', NULL, NULL),
(43, 'kunjungan', 'Ahmad', 'ABC', 'ahmad@gmail.com', 'Abcde', 'surat_dinas/m0EJKsjgdjeoBaS2kGzCWLxxvn7iSgDHbSsE9CGj.pdf', NULL, NULL, 'Upa', NULL, '2025-11-21', '12:30:00', '13:30:00', 'approved', NULL, '2025-11-18 05:26:44', '2025-11-18 05:28:06', 0, NULL, '0987654321', 'RSV-ZFTP3UKD', NULL, NULL),
(44, 'kunjungan', 'DAFA', 'KOMINFO', 'Dafa@gmail.com', 'adaa', 'surat_dinas/IcCbIoXUo4zHFdVDyeK4TSXpsJysVJN29SLdwLru.pdf', NULL, NULL, 'irfan', NULL, '2025-11-20', '17:46:00', '18:46:00', 'approved', NULL, '2025-11-18 05:45:05', '2025-11-18 05:46:33', 0, NULL, '09876523', 'RSV-OH2I56IK', NULL, NULL),
(45, 'kunjungan', 'LETA NURDATILAH', 'STMIK INDONESIA', 'letinur96@gmail.com', 'Magang', 'surat_dinas/kjgOUSnvYuXDQf16Dg2gcNlzUiyHFs0qwMnHTFd0.pdf', NULL, NULL, 'LETA', NULL, '2025-11-21', '09:18:00', '15:19:00', 'approved', NULL, '2025-11-20 02:08:13', '2025-11-20 02:14:25', 0, NULL, '09876543567', 'RSV-8Y4G5SPM', NULL, NULL),
(46, 'kunjungan', 'LETO', 'STMIK', 'letinur96@gmail.com', 'TIDAK', 'surat_dinas/Oz1lBifNWFUIaLchcjOmAyxR2ZQbWwg6oRl76N9k.pdf', NULL, NULL, 'NHGD', NULL, '2025-11-22', '09:24:00', '09:24:00', 'approved', NULL, '2025-11-20 02:17:27', '2025-11-20 02:18:09', 0, NULL, '09876543', 'RSV-NJP1UDAD', NULL, NULL),
(47, 'kunjungan', 'ASA', 'ads', 'letinur96@gmail.com', 'ada', 'surat_dinas/PrcYYPNKOyTVCNSlhoTBMC8yIgpqGcs7zfa30zV9.pdf', NULL, NULL, 'ada', NULL, '2025-11-22', '09:45:00', '15:46:00', 'approved', NULL, '2025-11-20 02:39:34', '2025-11-20 02:40:22', 0, NULL, '8765', 'RSV-XXCPPNPW', NULL, NULL),
(48, 'kunjungan', 'Difa', 'STMIK', 'letinur96@gmail.com', 'Magang', 'surat_dinas/VtMMGIffasYWxlJrcePfX08veCysbxi1FycSAPj0.pdf', NULL, NULL, 'Dafi', NULL, '2025-11-22', '14:00:00', '15:00:00', 'approved', NULL, '2025-11-20 02:53:53', '2025-11-20 02:54:36', 0, NULL, '089876535432', 'RSV-XZX1LD4W', NULL, NULL);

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
('AIO4OiwxEnUgyohmZNy9QtXtxLgri6Af7KCZktf9', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYWNQcVMzTUVQZ0VEUzVKVXVxVE52dDl1RTQ5VFBOWGtCTndxSm44ciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9hZ2VuZGFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Nzt9', 1763607294);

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
(7, 'Administartor', 'admin@gmail.com', NULL, '$2y$12$GVcz.VUYWuEq1WBEyhcfDuiOOemv0BwrKY3sNHd36zPWXCTo7W.yC', NULL, '2025-11-13 01:45:56', '2025-11-13 01:45:56');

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
-- Indeks untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pinjaman_nomor_pinjaman_unique` (`nomor_pinjaman`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `guests`
--
ALTER TABLE `guests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `pegawais`
--
ALTER TABLE `pegawais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
