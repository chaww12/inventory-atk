-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 08, 2025 at 12:27 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory_atk`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Kertas A5', '2025-08-07 05:44:20', '2025-08-07 05:44:25'),
(4, 'Kertas A4', '2025-08-07 22:47:40', '2025-08-07 22:47:40');

-- --------------------------------------------------------

--
-- Table structure for table `incoming_goods`
--

CREATE TABLE `incoming_goods` (
  `id` int UNSIGNED NOT NULL,
  `item_id` int UNSIGNED NOT NULL,
  `supplier_id` int UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `admin_id` int UNSIGNED NOT NULL,
  `date` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incoming_goods`
--

INSERT INTO `incoming_goods` (`id`, `item_id`, `supplier_id`, `quantity`, `admin_id`, `date`, `created_at`, `updated_at`) VALUES
(2, 1, 1, 100, 1, '2025-08-07 21:30:29', '2025-08-07 21:30:29', '2025-08-07 21:30:29'),
(4, 3, 1, 12, 1, '2025-08-07 23:06:17', '2025-08-07 23:06:17', '2025-08-07 23:06:17'),
(5, 3, 1, 1000, 1, '2025-08-07 23:15:52', '2025-08-07 23:15:52', '2025-08-07 23:15:52'),
(6, 1, 3, 1000, 1, '2025-08-07 23:16:00', '2025-08-07 23:16:00', '2025-08-07 23:16:00');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `unit_id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `current_stock` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `unit_id`, `category_id`, `current_stock`, `created_at`, `updated_at`) VALUES
(1, 'SIDU A5', 1, 1, 500, '2025-08-07 05:54:48', '2025-08-08 00:26:33'),
(3, 'SIDU A4', 1, 4, 709, '2025-08-07 22:47:54', '2025-08-07 23:20:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-07-08-164121', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1754531756, 1),
(2, '2025-07-08-164750', 'App\\Database\\Migrations\\CreateSuppliersTable', 'default', 'App', 1754531756, 1),
(3, '2025-07-08-164912', 'App\\Database\\Migrations\\CreateUnitsTable', 'default', 'App', 1754531756, 1),
(4, '2025-07-08-165049', 'App\\Database\\Migrations\\CreateCategoriesTable', 'default', 'App', 1754531756, 1),
(5, '2025-07-08-165221', 'App\\Database\\Migrations\\CreateItemsTable', 'default', 'App', 1754531756, 1),
(6, '2025-07-08-165345', 'App\\Database\\Migrations\\CreateIncomingGoodsTable', 'default', 'App', 1754531756, 1),
(7, '2025-07-08-165456', 'App\\Database\\Migrations\\CreateRequestsTable', 'default', 'App', 1754531816, 2),
(8, '2025-07-08-165556', 'App\\Database\\Migrations\\CreateRequestItemsTable', 'default', 'App', 1754531816, 2),
(9, '2025-08-07-212751', 'App\\Database\\Migrations\\AddUpdatedAtToIncomingGoods', 'default', 'App', 1754602100, 3),
(10, '2025-08-07-220623', 'App\\Database\\Migrations\\UpdateRoleInUsersTable', 'default', 'App', 1754604398, 4);

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `request_date` datetime NOT NULL,
  `status` enum('pending','confirmed','rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `admin_id` int UNSIGNED DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `request_date`, `status`, `admin_id`, `confirmed_at`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-08-07 22:46:42', 'confirmed', NULL, '2025-08-07 23:04:59', '2025-08-07 22:46:42', '2025-08-07 23:04:59'),
(2, 2, '2025-08-07 22:48:21', 'rejected', NULL, '2025-08-07 23:02:48', '2025-08-07 22:48:21', '2025-08-07 23:02:48'),
(3, 2, '2025-08-07 23:14:39', 'confirmed', NULL, '2025-08-07 23:15:28', '2025-08-07 23:10:18', '2025-08-07 23:15:28'),
(4, 2, '2025-08-07 23:20:06', 'confirmed', NULL, '2025-08-07 23:20:30', '2025-08-07 23:20:06', '2025-08-07 23:20:30'),
(5, 6, '2025-08-08 00:26:18', 'confirmed', NULL, '2025-08-08 00:26:33', '2025-08-08 00:26:18', '2025-08-08 00:26:33');

-- --------------------------------------------------------

--
-- Table structure for table `request_items`
--

CREATE TABLE `request_items` (
  `id` int UNSIGNED NOT NULL,
  `request_id` int UNSIGNED NOT NULL,
  `item_id` int UNSIGNED NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request_items`
--

INSERT INTO `request_items` (`id`, `request_id`, `item_id`, `quantity`) VALUES
(1, 1, 1, 100),
(2, 2, 3, 22),
(7, 3, 3, 3),
(8, 4, 3, 300),
(9, 5, 1, 500);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int UNSIGNED NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `code`, `name`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'SUP1', 'Supplier 1', '089595959596', 'JL. Supllier 1', '2025-08-07 04:57:41', '2025-08-07 05:02:44'),
(3, 'SUP2', 'Supplier 2', '083244525671', 'JL. Supplier 2', '2025-08-07 05:12:39', '2025-08-07 05:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'pcs', '2025-08-07 05:48:35', '2025-08-07 05:48:35'),
(2, 'lusin', '2025-08-07 05:49:33', '2025-08-07 05:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','pegawai') COLLATE utf8mb4_general_ci DEFAULT 'pegawai',
  `status` enum('active','inactive') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'inactive',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$ueAyse7vkYN.Y2tK/pYKtuNevDHdAQVOfhacCrXykjVRSLKFXP2Nq', 'admin', 'active', '2025-08-07 02:41:43', '2025-08-07 22:00:29'),
(2, 'intan', '$2y$10$DT3L0ca3eJ7ENqnbUyUF8OWvpgpzpIksSJvwZc4Mcq.eWhUsuur4m', 'pegawai', 'active', '2025-08-07 22:04:01', '2025-08-07 22:07:51'),
(5, 'yuda', '$2y$10$RK8fxGDT6yz0qfU0ESPdnOYvNYlaM9wC8ERa3J.JDWR/XolUTlKp.', 'pegawai', 'active', '2025-08-07 23:33:26', '2025-08-07 23:42:19'),
(6, 'testing', '$2y$10$7T7XyOcB1Tj7ePYJF.GShO/t0woC9Irq9YGiN/qLUICE525Ji7uou', 'pegawai', 'active', '2025-08-08 00:25:43', '2025-08-08 00:25:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incoming_goods`
--
ALTER TABLE `incoming_goods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `incoming_goods_item_id_foreign` (`item_id`),
  ADD KEY `incoming_goods_supplier_id_foreign` (`supplier_id`),
  ADD KEY `incoming_goods_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_unit_id_foreign` (`unit_id`),
  ADD KEY `items_category_id_foreign` (`category_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `requests_user_id_foreign` (`user_id`),
  ADD KEY `requests_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `request_items`
--
ALTER TABLE `request_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_items_request_id_foreign` (`request_id`),
  ADD KEY `request_items_item_id_foreign` (`item_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `incoming_goods`
--
ALTER TABLE `incoming_goods`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `request_items`
--
ALTER TABLE `request_items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `incoming_goods`
--
ALTER TABLE `incoming_goods`
  ADD CONSTRAINT `incoming_goods_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `incoming_goods_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `incoming_goods_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `items_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `request_items`
--
ALTER TABLE `request_items`
  ADD CONSTRAINT `request_items_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `request_items_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
