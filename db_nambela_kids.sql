-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 09:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_nambela_kids`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `size` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Setelan Anak Harian', 'setelan-anak-harian', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(2, 'Atasan & Kemeja Anak', 'atasan-kemeja-anak', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(3, 'Bawahan & Celana Anak', 'bawahan-celana-anak', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(4, 'Dress & Gaun Anak', 'dress-gaun-anak', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(5, 'Pakaian Bayi (0-2 Tahun)', 'pakaian-bayi-0-2-tahun', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(6, 'Baju Muslim & Jilbab Anak', 'baju-muslim-jilbab-anak', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(7, 'Piyama & Baju Tidur', 'piyama-baju-tidur', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(8, 'Jaket & Sweater Anak', 'jaket-sweater-anak', '2026-12-15 04:33:29', '2026-12-15 04:33:29'),
(9, 'Sepatu & Sandal Anak', 'sepatu-sandal-anak', '2026-12-15 04:33:29', '2026-12-15 04:33:29'),
(10, 'Tas & Aksesoris Anak', 'tas-aksesoris-anak', '2026-12-15 04:33:29', '2026-12-15 04:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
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
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_16_035201_create_categories_table', 1),
(5, '2026_11_16_035228_create_products_table', 1),
(6, '2026_11_16_035239_create_carts_table', 1),
(7, '2026_11_16_035248_create_orders_table', 1),
(8, '2026_11_16_035256_create_order_items_table', 1),
(9, '2026_11_17_022340_add_dosen_features_to_tables', 1),
(10, '2026_11_17_022400_create_reviews_table', 1),
(11, '2026_11_17_030752_add_extra_images_to_products_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `total_price` bigint(20) UNSIGNED NOT NULL,
  `shipping_address` text NOT NULL,
  `region` enum('dalam_pulau','luar_pulau') NOT NULL DEFAULT 'dalam_pulau',
  `shipping_cost` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `discount_amount` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `payment_method` varchar(50) NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','paid','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `invoice_number`, `total_price`, `shipping_address`, `region`, `shipping_cost`, `discount_amount`, `payment_method`, `payment_proof`, `status`, `created_at`, `updated_at`) VALUES
(1, 12, 'INV-20260824-TCP3K', 211000, '[Kurir REGULER] Jl. Pagurawan No. 11, Kec. Medang Deras, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 15000, 0, 'ewallet', NULL, 'completed', '2026-08-24 11:33:29', '2026-08-24 11:33:29'),
(2, 13, 'INV-20260918-HBM8M', 119800, '[Kurir REGULER] Jl. Tebet Raya No. 10, Kec. Tebet, Jakarta Selatan, Prov. DKI Jakarta', 'luar_pulau', 45000, 13200, 'cod', NULL, 'completed', '2026-09-18 10:33:29', '2026-09-18 10:33:29'),
(3, 14, 'INV-20261025-XI9A4', 130000, '[Kurir KARGO] Jl. Sei Balai No. 7, Kec. Sei Balai, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'transfer', NULL, 'completed', '2026-10-25 02:33:29', '2026-10-25 02:33:29'),
(4, 15, 'INV-20260724-XOIGJ', 127000, '[Kurir LOKAL] Jl. Setia Budi No. 88, Kec. Medan Sunggal, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 8000, 21000, 'ewallet', NULL, 'completed', '2026-07-24 10:33:29', '2026-07-24 10:33:29'),
(5, 16, 'INV-20260904-NHIQA', 169500, '[Kurir KARGO] Jl. Dago No. 32, Kec. Coblong, Kota Bandung, Prov. Jawa Barat', 'luar_pulau', 32000, 0, 'cod', NULL, 'completed', '2026-09-04 02:33:29', '2026-09-04 02:33:29'),
(6, 17, 'INV-20261002-OA3WC', 228000, '[Kurir EXPRESS] Jl. Merdeka Simpang Dolok, Kec. Datuk Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'transfer', NULL, 'completed', '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(7, 11, 'INV-20261007-NISCD', 114000, '[Kurir KARGO] Jl. Jenderal Sudirman, Kec. Datuk Bandar, Kota Tanjungbalai, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'ewallet', NULL, 'completed', '2026-10-07 11:33:29', '2026-10-07 11:33:29'),
(8, 12, 'INV-20260729-4IWSR', 218000, '[Kurir LOKAL] Jl. Pagurawan No. 11, Kec. Medang Deras, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 0, 'cod', NULL, 'completed', '2026-07-29 01:33:29', '2026-07-29 01:33:29'),
(9, 13, 'INV-20261002-MLFRN', 204975, '[Kurir KARGO] Jl. Tebet Raya No. 10, Kec. Tebet, Jakarta Selatan, Prov. DKI Jakarta', 'luar_pulau', 32000, 30525, 'transfer', NULL, 'completed', '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(10, 14, 'INV-20260921-ZVRVY', 158000, '[Kurir EXPRESS] Jl. Sei Balai No. 7, Kec. Sei Balai, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'ewallet', NULL, 'completed', '2026-09-21 11:33:29', '2026-09-21 11:33:29'),
(11, 15, 'INV-20260822-IJOE8', 182000, '[Kurir KARGO] Jl. Setia Budi No. 88, Kec. Medan Sunggal, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 12000, 30000, 'cod', NULL, 'completed', '2026-08-22 10:33:29', '2026-08-22 10:33:29'),
(12, 16, 'INV-20261105-WLCC0', 193500, '[Kurir REGULER] Jl. Dago No. 32, Kec. Coblong, Kota Bandung, Prov. Jawa Barat', 'luar_pulau', 45000, 0, 'transfer', NULL, 'completed', '2026-11-05 11:33:29', '2026-11-05 11:33:29'),
(13, 17, 'INV-20260727-SGTBL', 60000, '[Kurir REGULER] Jl. Merdeka Simpang Dolok, Kec. Datuk Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 15000, 0, 'ewallet', NULL, 'completed', '2026-07-26 22:33:29', '2026-07-26 22:33:29'),
(14, 11, 'INV-20260904-DMFTD', 108000, '[Kurir EXPRESS] Jl. Jenderal Sudirman, Kec. Datuk Bandar, Kota Tanjungbalai, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'cod', NULL, 'completed', '2026-09-04 12:33:29', '2026-09-04 12:33:29'),
(15, 12, 'INV-20261019-F31MX', 54000, '[Kurir KARGO] Jl. Pagurawan No. 11, Kec. Medang Deras, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'transfer', NULL, 'completed', '2026-10-19 16:33:29', '2026-10-19 16:33:29'),
(16, 13, 'INV-20260731-SCG9R', 87075, '[Kurir REGULER] Jl. Tebet Raya No. 10, Kec. Tebet, Jakarta Selatan, Prov. DKI Jakarta', 'luar_pulau', 45000, 7425, 'ewallet', NULL, 'completed', '2026-07-31 16:33:29', '2026-07-31 16:33:29'),
(17, 14, 'INV-20260730-M1CA5', 50000, '[Kurir REGULER] Jl. Sei Balai No. 7, Kec. Sei Balai, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 15000, 0, 'cod', NULL, 'completed', '2026-07-29 23:33:29', '2026-07-29 23:33:29'),
(18, 15, 'INV-20260728-8IGY4', 203100, '[Kurir EXPRESS] Jl. Setia Budi No. 88, Kec. Medan Sunggal, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 28000, 30900, 'transfer', NULL, 'completed', '2026-07-28 11:33:29', '2026-07-28 11:33:29'),
(19, 6, 'INV-20261121-63KD7', 96000, '[Kurir KARGO] Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'ewallet', NULL, 'completed', '2026-11-21 08:33:29', '2026-11-21 08:33:29'),
(20, 7, 'INV-20261205-C7NNW', 118500, '[Kurir LOKAL] Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 19500, 'cod', NULL, 'completed', '2026-12-04 18:33:29', '2026-12-04 18:33:29'),
(21, 8, 'INV-20261123-QMGEY', 91500, '[Kurir REGULER] Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 13500, 'transfer', NULL, 'completed', '2026-11-22 20:33:29', '2026-11-22 20:33:29'),
(22, 9, 'INV-20261202-KMULP', 258000, '[Kurir EXPRESS] Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'ewallet', NULL, 'completed', '2026-12-02 03:33:29', '2026-12-02 03:33:29'),
(23, 10, 'INV-20261129-ZV5JH', 71500, '[Kurir KARGO] Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 10500, 'cod', NULL, 'completed', '2026-11-28 18:33:29', '2026-11-28 18:33:29'),
(24, 3, 'INV-20261127-E41QT', 119000, '[Kurir LOKAL] Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 0, 'transfer', NULL, 'completed', '2026-11-27 12:33:29', '2026-11-27 12:33:29'),
(25, 4, 'INV-20261118-YP0X7', 154400, '[Kurir REGULER] Jl. Imam Bonjol No. 21, Kec. Kota Kisaran Timur, Kabupaten Asahan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 24600, 'ewallet', NULL, 'completed', '2026-11-18 13:33:29', '2026-11-18 13:33:29'),
(26, 5, 'INV-20261129-1WCFC', 113000, '[Kurir EXPRESS] Jl. Pelabuhan No. 4, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 15000, 'cod', NULL, 'completed', '2026-11-28 22:33:29', '2026-11-28 22:33:29'),
(27, 6, 'INV-20261213-901J3', 102000, '[Kurir KARGO] Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'transfer', NULL, 'completed', '2026-12-13 10:33:29', '2026-12-13 10:33:29'),
(28, 7, 'INV-20261128-DMVON', 139750, '[Kurir LOKAL] Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 23250, 'ewallet', NULL, 'completed', '2026-11-28 16:33:29', '2026-11-28 16:33:29'),
(29, 8, 'INV-20261118-DHQ9W', 134000, '[Kurir REGULER] Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 21000, 'cod', NULL, 'completed', '2026-11-18 12:33:29', '2026-11-18 12:33:29'),
(30, 9, 'INV-20261121-BHU7J', 148000, '[Kurir EXPRESS] Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'transfer', NULL, 'completed', '2026-11-21 16:33:29', '2026-11-21 16:33:29'),
(31, 10, 'INV-20261119-0PEE1', 71500, '[Kurir KARGO] Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 10500, 'ewallet', NULL, 'completed', '2026-11-19 02:33:29', '2026-11-19 02:33:29'),
(32, 3, 'INV-20261202-3SQOY', 92000, '[Kurir LOKAL] Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 0, 'cod', NULL, 'completed', '2026-12-02 03:33:29', '2026-12-02 03:33:29'),
(33, 4, 'INV-20261201-7WOUY', 86400, '[Kurir REGULER] Jl. Imam Bonjol No. 21, Kec. Kota Kisaran Timur, Kabupaten Asahan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 12600, 'transfer', NULL, 'completed', '2026-12-01 08:33:29', '2026-12-01 08:33:29'),
(34, 5, 'INV-20261122-OZDWH', 147000, '[Kurir EXPRESS] Jl. Pelabuhan No. 4, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 21000, 'ewallet', NULL, 'completed', '2026-11-22 10:33:29', '2026-11-22 10:33:29'),
(35, 6, 'INV-20261124-PSZSZ', 85000, '[Kurir KARGO] Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'cod', NULL, 'completed', '2026-11-23 18:33:29', '2026-11-23 18:33:29'),
(36, 7, 'INV-20261202-NN46X', 37750, '[Kurir LOKAL] Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 5250, 'transfer', NULL, 'completed', '2026-12-02 09:33:29', '2026-12-02 09:33:29'),
(37, 8, 'INV-20261206-US6YL', 74500, '[Kurir REGULER] Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 10500, 'ewallet', NULL, 'completed', '2026-12-06 12:33:29', '2026-12-06 12:33:29'),
(38, 9, 'INV-20261130-APTC0', 103000, '[Kurir EXPRESS] Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'cod', NULL, 'completed', '2026-11-30 15:33:29', '2026-11-30 15:33:29'),
(39, 10, 'INV-20261121-UJ5X2', 44300, '[Kurir KARGO] Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 5700, 'transfer', NULL, 'completed', '2026-11-21 10:33:29', '2026-11-21 10:33:29'),
(40, 3, 'INV-20261127-OWCG5', 228000, '[Kurir LOKAL] Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 0, 'ewallet', NULL, 'completed', '2026-11-26 22:33:29', '2026-11-26 22:33:29'),
(41, 4, 'INV-20261116-AGPBA', 66000, '[Kurir REGULER] Jl. Imam Bonjol No. 21, Kec. Kota Kisaran Timur, Kabupaten Asahan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 9000, 'cod', NULL, 'completed', '2026-11-16 08:33:29', '2026-11-16 08:33:29'),
(42, 5, 'INV-20261212-VQVR2', 138500, '[Kurir EXPRESS] Jl. Pelabuhan No. 4, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 19500, 'transfer', NULL, 'completed', '2026-12-12 12:33:29', '2026-12-12 12:33:29'),
(43, 6, 'INV-20261123-ALJS3', 47000, '[Kurir KARGO] Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 0, 'ewallet', NULL, 'completed', '2026-11-22 21:33:29', '2026-11-22 21:33:29'),
(44, 7, 'INV-20261210-2BF2X', 84500, '[Kurir LOKAL] Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 13500, 'cod', NULL, 'completed', '2026-12-10 10:33:29', '2026-12-10 10:33:29'),
(45, 8, 'INV-20261211-AWW2B', 176500, '[Kurir REGULER] Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'dalam_pulau', 15000, 28500, 'transfer', NULL, 'completed', '2026-12-11 13:33:29', '2026-12-11 13:33:29'),
(46, 9, 'INV-20261206-UV310', 136000, '[Kurir EXPRESS] Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 28000, 0, 'ewallet', NULL, 'completed', '2026-12-06 13:33:29', '2026-12-06 13:33:29'),
(47, 10, 'INV-20261128-YWUUN', 114000, '[Kurir KARGO] Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 12000, 18000, 'cod', NULL, 'completed', '2026-11-27 17:33:29', '2026-11-27 17:33:29'),
(48, 3, 'INV-20261207-8UMWE', 162000, '[Kurir LOKAL] Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'dalam_pulau', 8000, 0, 'transfer', NULL, 'shipped', '2026-12-07 00:33:29', '2026-12-07 00:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `size` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `size`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'XL', 2, 38000, '2026-08-24 11:33:29', '2026-08-24 11:33:29'),
(2, 1, 9, 'XL', 2, 60000, '2026-08-24 11:33:29', '2026-08-24 11:33:29'),
(3, 2, 3, 'S', 1, 46200, '2026-09-18 10:33:29', '2026-09-18 10:33:29'),
(4, 2, 7, 'S', 1, 41800, '2026-09-18 10:33:29', '2026-09-18 10:33:29'),
(5, 3, 3, 'XL', 1, 42000, '2026-10-25 02:33:29', '2026-10-25 02:33:29'),
(6, 3, 7, 'M', 2, 38000, '2026-10-25 02:33:29', '2026-10-25 02:33:29'),
(7, 4, 1, 'XL', 2, 35000, '2026-07-24 10:33:29', '2026-07-24 10:33:29'),
(8, 4, 5, 'M', 2, 35000, '2026-07-24 10:33:29', '2026-07-24 10:33:29'),
(9, 5, 2, 'L', 1, 71500, '2026-09-04 02:33:29', '2026-09-04 02:33:29'),
(10, 5, 9, 'M', 1, 66000, '2026-09-04 02:33:29', '2026-09-04 02:33:29'),
(11, 6, 8, 'L', 2, 70000, '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(12, 6, 9, 'S', 1, 60000, '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(13, 7, 3, 'L', 1, 42000, '2026-10-07 11:33:29', '2026-10-07 11:33:29'),
(14, 7, 9, 'M', 1, 60000, '2026-10-07 11:33:29', '2026-10-07 11:33:29'),
(15, 8, 9, 'M', 2, 60000, '2026-07-29 01:33:29', '2026-07-29 01:33:29'),
(16, 8, 10, 'M', 2, 45000, '2026-07-29 01:33:29', '2026-07-29 01:33:29'),
(17, 9, 8, 'XL', 2, 77000, '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(18, 9, 10, 'L', 1, 49500, '2026-10-02 10:33:29', '2026-10-02 10:33:29'),
(19, 10, 2, 'L', 2, 65000, '2026-09-21 11:33:29', '2026-09-21 11:33:29'),
(20, 11, 6, 'L', 1, 80000, '2026-08-22 10:33:29', '2026-08-22 10:33:29'),
(21, 11, 9, 'M', 2, 60000, '2026-08-22 10:33:29', '2026-08-22 10:33:29'),
(22, 12, 2, 'L', 1, 71500, '2026-11-05 11:33:29', '2026-11-05 11:33:29'),
(23, 12, 8, 'XL', 1, 77000, '2026-11-05 11:33:29', '2026-11-05 11:33:29'),
(24, 13, 10, 'L', 1, 45000, '2026-07-26 22:33:29', '2026-07-26 22:33:29'),
(25, 14, 6, 'M', 1, 80000, '2026-09-04 12:33:29', '2026-09-04 12:33:29'),
(26, 15, 3, 'XL', 1, 42000, '2026-10-19 16:33:29', '2026-10-19 16:33:29'),
(27, 16, 10, 'M', 1, 49500, '2026-07-31 16:33:29', '2026-07-31 16:33:29'),
(28, 17, 5, 'S', 1, 35000, '2026-07-29 23:33:29', '2026-07-29 23:33:29'),
(29, 18, 2, 'L', 2, 65000, '2026-07-28 11:33:29', '2026-07-28 11:33:29'),
(30, 18, 7, 'XL', 2, 38000, '2026-07-28 11:33:29', '2026-07-28 11:33:29'),
(31, 19, 3, 'M', 2, 42000, '2026-11-21 08:33:29', '2026-11-21 08:33:29'),
(32, 20, 2, 'XL', 2, 65000, '2026-12-04 18:33:29', '2026-12-04 18:33:29'),
(33, 21, 10, 'XL', 2, 45000, '2026-11-22 20:33:29', '2026-11-22 20:33:29'),
(34, 22, 4, 'XL', 2, 75000, '2026-12-02 03:33:29', '2026-12-02 03:33:29'),
(35, 22, 6, 'XL', 1, 80000, '2026-12-02 03:33:29', '2026-12-02 03:33:29'),
(36, 23, 5, 'L', 2, 35000, '2026-11-28 18:33:29', '2026-11-28 18:33:29'),
(37, 24, 1, 'M', 1, 35000, '2026-11-27 12:33:29', '2026-11-27 12:33:29'),
(38, 24, 7, 'M', 2, 38000, '2026-11-27 12:33:29', '2026-11-27 12:33:29'),
(39, 25, 3, 'L', 2, 42000, '2026-11-18 13:33:29', '2026-11-18 13:33:29'),
(40, 25, 6, 'L', 1, 80000, '2026-11-18 13:33:29', '2026-11-18 13:33:29'),
(41, 26, 2, 'S', 1, 65000, '2026-11-28 22:33:29', '2026-11-28 22:33:29'),
(42, 26, 5, 'M', 1, 35000, '2026-11-28 22:33:29', '2026-11-28 22:33:29'),
(43, 27, 10, 'L', 2, 45000, '2026-12-13 10:33:29', '2026-12-13 10:33:29'),
(44, 28, 5, 'S', 1, 35000, '2026-11-28 16:33:29', '2026-11-28 16:33:29'),
(45, 28, 9, 'L', 2, 60000, '2026-11-28 16:33:29', '2026-11-28 16:33:29'),
(46, 29, 8, 'M', 2, 70000, '2026-11-18 12:33:29', '2026-11-18 12:33:29'),
(47, 30, 9, 'M', 2, 60000, '2026-11-21 16:33:29', '2026-11-21 16:33:29'),
(48, 31, 8, 'S', 1, 70000, '2026-11-19 02:33:29', '2026-11-19 02:33:29'),
(49, 32, 3, 'M', 2, 42000, '2026-12-02 03:33:29', '2026-12-02 03:33:29'),
(50, 33, 3, 'M', 2, 42000, '2026-12-01 08:33:29', '2026-12-01 08:33:29'),
(51, 34, 8, 'S', 2, 70000, '2026-11-22 10:33:29', '2026-11-22 10:33:29'),
(52, 35, 1, 'M', 1, 35000, '2026-11-23 18:33:29', '2026-11-23 18:33:29'),
(53, 35, 7, 'S', 1, 38000, '2026-11-23 18:33:29', '2026-11-23 18:33:29'),
(54, 36, 5, 'S', 1, 35000, '2026-12-02 09:33:29', '2026-12-02 09:33:29'),
(55, 37, 8, 'L', 1, 70000, '2026-12-06 12:33:29', '2026-12-06 12:33:29'),
(56, 38, 4, 'M', 1, 75000, '2026-11-30 15:33:29', '2026-11-30 15:33:29'),
(57, 39, 7, 'S', 1, 38000, '2026-11-21 10:33:29', '2026-11-21 10:33:29'),
(58, 40, 6, 'L', 2, 80000, '2026-11-26 22:33:29', '2026-11-26 22:33:29'),
(59, 40, 9, 'L', 1, 60000, '2026-11-26 22:33:29', '2026-11-26 22:33:29'),
(60, 41, 9, 'M', 1, 60000, '2026-11-16 08:33:29', '2026-11-16 08:33:29'),
(61, 42, 1, 'L', 2, 35000, '2026-12-12 12:33:29', '2026-12-12 12:33:29'),
(62, 42, 9, 'S', 1, 60000, '2026-12-12 12:33:29', '2026-12-12 12:33:29'),
(63, 43, 1, 'M', 1, 35000, '2026-11-22 21:33:29', '2026-11-22 21:33:29'),
(64, 44, 10, 'L', 2, 45000, '2026-12-10 10:33:29', '2026-12-10 10:33:29'),
(65, 45, 2, 'M', 2, 65000, '2026-12-11 13:33:29', '2026-12-11 13:33:29'),
(66, 45, 9, 'L', 1, 60000, '2026-12-11 13:33:29', '2026-12-11 13:33:29'),
(67, 46, 7, 'XL', 1, 38000, '2026-12-06 13:33:29', '2026-12-06 13:33:29'),
(68, 46, 8, 'M', 1, 70000, '2026-12-06 13:33:29', '2026-12-06 13:33:29'),
(69, 47, 9, 'M', 2, 60000, '2026-11-27 17:33:29', '2026-11-27 17:33:29'),
(70, 48, 1, 'L', 2, 35000, '2026-12-07 00:33:29', '2026-12-07 00:33:29'),
(71, 48, 3, 'L', 2, 42000, '2026-12-07 00:33:29', '2026-12-07 00:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` bigint(20) UNSIGNED NOT NULL,
  `cost_price` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sizes` varchar(255) NOT NULL DEFAULT 'S, M, L, XL',
  `image` varchar(255) DEFAULT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `image_3` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `cost_price`, `stock`, `sizes`, `image`, `image_2`, `image_3`, `created_at`, `updated_at`) VALUES
(1, 1, 'Setelan Baju & Celana Anak Harian', 'setelan-baju-celana-anak-harian-7iBV', 'Setelan kaos dan celana harian anak bahan katun adem menyerap keringat.', 35000, 23000, 50, 'S, M, L, XL', 'products/setelan-1-1.jpg', 'products/setelan-1-2.jpg', 'products/setelan-1-3.jpg', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(2, 2, 'Kemeja Casual Anak Motif Lucu', 'kemeja-casual-anak-motif-lucu-EhQq', 'Kemeja anak bahan katun oxford lembut, cocok untuk acara santai maupun pesta.', 65000, 45000, 50, 'S, M, L, XL', 'products/HcvSlkX2OebSglFzFsLlwQRs6EywpaTbdjUXCHUb.jpg', 'products/atasan-1-2.jpg', 'products/atasan-1-3.jpg', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(3, 3, 'Celana Panjang & Jogger Anak', 'celana-panjang-jogger-anak-MFmP', 'Celana anak pinggang karet elastis yang nyaman dan tidak mudah melar.', 42000, 28000, 50, 'S, M, L, XL', 'products/bawahan-1-1.jpg', 'products/bawahan-1-2.jpg', NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(4, 4, 'Dress Pesta & Santai Anak Perempuan', 'dress-pesta-santai-anak-perempuan-S51x', 'Gaun cantik anak perempuan dengan kombinasi kain lembut dan motif menawan.', 75000, 50000, 50, 'S, M, L, XL', 'products/dress-1-1.jpg', 'products/dress-1-2.jpg', 'products/dress-1-3.jpg', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(5, 5, 'Jumper & Setelan Bayi Lembut', 'jumper-setelan-bayi-lembut-TFLw', 'Pakaian khusus bayi usia 0-2 tahun dengan bahan hypoallergenic aman untuk kulit sensitif.', 35000, 22000, 50, 'S, M, L', 'products/bayi-1-1.jpg', 'products/bayi-1-2.jpg', 'products/bayi-1-3.jpg', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(6, 6, 'Setelan Gamis & Hijab Instan Anak', 'setelan-gamis-hijab-instan-anak-hMdP', 'Busana muslim anak perempuan lengkap dengan jilbab instan syari yang adem.', 80000, 55000, 50, 'S, M, L, XL', 'products/muslim-1-1.jpg', 'products/muslim-1-2.jpg', 'products/muslim-1-3.jpg', '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(7, 7, 'Piyama Tidur Anak Lengan Panjang', 'piyama-tidur-anak-lengan-panjang-J9Vd', 'Baju tidur anak bahan kaos lembut agar tidur si kecil lebih nyenyak.', 38000, 25000, 50, 'S, M, L, XL', 'products/piyama-1-1.jpg', 'products/piyama-1-2.jpg', NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(8, 8, 'Jaket Hoodie & Sweater Hangat Anak', 'jaket-hoodie-sweater-hangat-anak-IJJu', 'Jaket anak bahan fleece lembut untuk melindungi anak saat cuaca dingin atau bepergian.', 70000, 48000, 50, 'M, L, XL', 'products/jaket-1-1.jpg', 'products/jaket-1-2.jpg', NULL, '2026-12-15 04:33:29', '2026-12-15 04:33:29'),
(9, 9, 'Sepatu Sneakers & Sandal Karakter Anak', 'sepatu-sneakers-sandal-karakter-anak-MRL2', 'Alas kaki anak ringan dengan sol anti-slip yang aman untuk anak aktif.', 60000, 40000, 50, 'S, M, L, XL', 'products/sepatu-1-1.jpg', 'products/sepatu-1-2.jpg', NULL, '2026-12-15 04:33:29', '2026-12-15 04:33:29'),
(10, 10, 'Tas Ransel Sekolah & Topi Anak', 'tas-ransel-sekolah-topi-anak-hDsa', 'Tas ransel anak TK/SD dengan desain ceria dan bahan tahan percikan air.', 45000, 30000, 50, 'All Size', 'products/tas-1-1.jpg', 'products/tas-1-2.jpg', NULL, '2026-12-15 04:33:29', '2026-12-15 04:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('AlfwxihqCe6ePiEHRhA1ALvDDL9vhJ6l2XzF5xi4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieGNFYlFiT21ySXBPNDU5MmFSdDhBajhXR2VPTXlDSWxpQTJmNWVNOCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1797311526),
('b3ayGolrjbOsEFiyQNcPVUHBIkJT4mJv3wAwXGfS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGdyWDVZSjY2WFdkd3hramlDQ2FteGVmMmdJR2hpbnlBRUUwYnVKSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1797311091);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','owner','customer') NOT NULL DEFAULT 'customer',
  `is_member` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `address`, `role`, `is_member`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Toko Nambela Kids', 'admin@nambelakids.com', NULL, '$2y$12$RRUKkJ7DjIDHD/oJAtWSOugCFOh3Iom1./uNwtEszeIb/rjReiZcW', '081260000001', 'Jl. Merdeka No. 15, Kec. Tanjung Tiram, Kab. Batu Bara', 'admin', 0, NULL, '2026-12-15 04:33:25', '2026-12-15 04:33:25'),
(2, 'Pemilik Toko Nambela Kids', 'owner@nambelakids.com', NULL, '$2y$12$pr9SqUsL2Q4KaxbAMcu.Re0qBOMpAfzijVYtod9GPZZEZ76V84dCi', '081370001111', 'Jl. Merdeka No. 15, Kec. Tanjung Tiram, Kab. Batu Bara', 'owner', 0, NULL, '2026-12-15 04:33:25', '2026-12-15 04:33:25'),
(3, 'Budi Santoso', 'customer@gmail.com', NULL, '$2y$12$neh6ZG/gVHGVzIzMJRsVFOYgfIK3SrCfb3hDIbqqoopGnRdPMRtQW', '082160000002', 'Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:25', '2026-12-15 04:33:25'),
(4, 'Siti Aminah (Member)', 'member@gmail.com', NULL, '$2y$12$HXkwqse0GqYTWL6FKVIVautETG2MuGc8KB2yex2hw0f7dvii8tWRO', '085261112222', 'Jl. Imam Bonjol No. 21, Kec. Kota Kisaran Timur, Kabupaten Asahan, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:26', '2026-12-15 04:33:26'),
(5, 'Rina Marlina', 'rina.marlina@gmail.com', NULL, '$2y$12$Ml0FvrG9dEgT1PC.YuYHQuG6NI.q5hgf9DaVcbdogOJwoE0mYWu12', '081362110003', 'Jl. Pelabuhan No. 4, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:26', '2026-12-15 04:33:26'),
(6, 'Hendra Gunawan', 'hendra.g@gmail.com', NULL, '$2y$12$diszcbd1B/qqAaF20zjix.cLyQG99VJPkov91XY.4le6qe/kJn7em', '082274110004', 'Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:26', '2026-12-15 04:33:26'),
(7, 'Nurul Hidayah', 'nurul.hidayah@gmail.com', NULL, '$2y$12$5erJjd6pHIY4cOz1kMv.Gua8upBkJy6Tgznu.lNG/LrvudV7f5xrW', '085370110005', 'Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:26', '2026-12-15 04:33:26'),
(8, 'Fajar Pratama', 'fajar.pratama@gmail.com', NULL, '$2y$12$8u17UkaF0VOBxJ2S63aod.1S8IKdpmtVgTk1C59MOXSJeHDP5.dQ2', '081265110006', 'Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:26', '2026-12-15 04:33:26'),
(9, 'Dewi Sartika', 'dewi.sartika@gmail.com', NULL, '$2y$12$12143G9pR6BYl494CHbOPuTkQl7vTxgAcUbegDfYHpRjzMdsS88fm', '082168110007', 'Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:27', '2026-12-15 04:33:27'),
(10, 'Rizky Ananda', 'rizky.ananda@gmail.com', NULL, '$2y$12$hKqv0Fz/slPN7YtqpM25GOtKrta5aii5BtbBqUFUY7k5ZiiRDmPm2', '081375110008', 'Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:27', '2026-12-15 04:33:27'),
(11, 'Maya Sari', 'maya.sari@gmail.com', NULL, '$2y$12$OeZl5ZI8U..XN9dCmFJ5ouZuos9ghxfOC9OSp3.3QBkynqiODbvbK', '085269110009', 'Jl. Jenderal Sudirman, Kec. Datuk Bandar, Kota Tanjungbalai, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:27', '2026-12-15 04:33:27'),
(12, 'Andi Saputra', 'andi.saputra@gmail.com', NULL, '$2y$12$d9HdowWWJlinyeUmglBwfO6A624kOGHIumJO2IfrqqXhJbksNh4ne', '082277110010', 'Jl. Pagurawan No. 11, Kec. Medang Deras, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:27', '2026-12-15 04:33:27'),
(13, 'Putri Rahmadani', 'putri.rahma@gmail.com', NULL, '$2y$12$hlCz6gA7RUCdCUhFLGKxR.QMUyYtuiXHkz0p5fbb24iiLr9iozZ.G', '081280110011', 'Jl. Tebet Raya No. 10, Kec. Tebet, Jakarta Selatan, Prov. DKI Jakarta', 'customer', 1, NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(14, 'Dedi Kurniawan', 'dedi.kurniawan@gmail.com', NULL, '$2y$12$sXrFPG36gS2hM43ETyy9uemmqYd18/8FE/aDLHkozsJR8k5blvQEW', '085361110012', 'Jl. Sei Balai No. 7, Kec. Sei Balai, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(15, 'Fitriani Lubis', 'fitriani.lubis@gmail.com', NULL, '$2y$12$R5tWs2KVq4CPKQSyqBKRheXVZlwntV5Oaf/JCa2OqFE3Z6RIcDQZG', '082163110013', 'Jl. Setia Budi No. 88, Kec. Medan Sunggal, Kota Medan, Prov. Sumatera Utara', 'customer', 1, NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(16, 'Ahmad Fauzi', 'ahmad.fauzi@gmail.com', NULL, '$2y$12$x4CgWNlnbGEJYBpD678yLePKUkCq75Evb.ffdsqKJTPD4.eE6p4Ni', '081360110014', 'Jl. Dago No. 32, Kec. Coblong, Kota Bandung, Prov. Jawa Barat', 'customer', 0, NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28'),
(17, 'Laila Majnun', 'laila.majnun@gmail.com', NULL, '$2y$12$0deUV5iIw1IHEO5o9gqay.lWh3vdXKML2N/XxvfEb6ZJ4.xN8Ln4i', '085270110015', 'Jl. Merdeka Simpang Dolok, Kec. Datuk Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'customer', 0, NULL, '2026-12-15 04:33:28', '2026-12-15 04:33:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_invoice_number_unique` (`invoice_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
