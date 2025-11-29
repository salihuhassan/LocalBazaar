-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 12:07 PM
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
-- Database: `localbazaar`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(100) DEFAULT NULL,
  `target_table` varchar(50) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `parent_id`, `created_at`) VALUES
(1, 'Phones & Tablets', '', NULL, NULL, '2025-11-11 13:20:16'),
(2, 'Electronics', 'electronics', NULL, NULL, '2025-11-11 22:33:15'),
(3, 'Fashion & Beauty', 'fashion-beauty', NULL, NULL, '2025-11-11 22:33:15'),
(4, 'Home & Furniture', 'home-furniture', NULL, NULL, '2025-11-11 22:33:15'),
(5, 'Vehicles', 'vehicles', NULL, NULL, '2025-11-11 22:33:15'),
(6, 'Real Estate', 'real-estate', NULL, NULL, '2025-11-11 22:33:15'),
(7, 'Jobs', 'jobs', NULL, NULL, '2025-11-11 22:33:15'),
(8, 'Computers & Accessories', 'computers-accessories', NULL, NULL, '2025-11-11 22:33:15'),
(9, 'Sports & Fitness', 'sports-fitness', NULL, NULL, '2025-11-11 22:33:15'),
(10, 'Food & Groceries', 'food-groceries', NULL, NULL, '2025-11-11 22:33:15'),
(11, 'iPhone', 'iphone', 'device-mobile', 1, '2025-11-12 12:02:03'),
(12, 'Android', 'android', 'device-mobile', 1, '2025-11-12 12:02:03'),
(13, 'Accessories', 'accessories', 'headphones', 1, '2025-11-12 12:02:03'),
(14, 'TVs', 'tvs', 'tv', 2, '2025-11-12 12:02:04'),
(15, 'Laptops', 'laptops', 'laptop', 2, '2025-11-12 12:02:04'),
(16, 'Cameras', 'cameras', 'camera', 2, '2025-11-12 12:02:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `condition` enum('new','used','refurbished') NOT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_sold` tinyint(1) DEFAULT 0,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `listings`
--

INSERT INTO `listings` (`id`, `user_id`, `category_id`, `title`, `description`, `price`, `condition`, `location_id`, `is_active`, `is_sold`, `views`, `created_at`, `updated_at`) VALUES
(12, 4, 3, 'shoe', 'pink female shoes', 5600.00, 'new', 343, 1, 0, 0, '2025-11-11 22:49:00', '2025-11-11 22:49:00'),
(13, 4, 3, 'cloth', 'male suiter', 3000.00, 'used', 166, 1, 1, 0, '2025-11-11 22:51:22', '2025-11-11 23:49:08'),
(14, 4, 3, 'watch', 'brand new female watch', 23000.00, 'new', 134, 1, 0, 0, '2025-11-12 00:22:49', '2025-11-12 00:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `listing_images`
--

CREATE TABLE `listing_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `path` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `listing_images`
--

INSERT INTO `listing_images` (`id`, `listing_id`, `path`, `sort_order`) VALUES
(6, 12, 'uploads/img_6913bd5c6daae7.29730158.jpg', 0),
(7, 13, 'uploads/img_6913bdeaf3cbe9.95003442.jpg', 0),
(8, 14, 'uploads/img_6913d3594eccc9.29439154.png', 0),
(9, 14, 'uploads/img_6913d35da2f4d2.76334838.png', 1),
(10, 14, 'uploads/img_6913d35ef1b677.93486998.jpg', 2),
(11, 14, 'uploads/img_6913d35f438044.38029939.jpg', 3);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `country`, `state`, `city`, `latitude`, `longitude`, `created_at`) VALUES
(2, 'Nigeria', 'Cross River', 'Akamkpa', NULL, NULL, '2025-11-11 13:20:18'),
(4, 'Nigeria', 'Cross River', 'Bakassi', NULL, NULL, '2025-11-11 13:20:18'),
(5, 'Nigeria', 'Cross River', 'Bekwarra', NULL, NULL, '2025-11-11 13:20:18'),
(6, 'Nigeria', 'Cross River', 'Biase', NULL, NULL, '2025-11-11 13:20:18'),
(7, 'Nigeria', 'Cross River', 'Boki', NULL, NULL, '2025-11-11 13:20:18'),
(8, 'Nigeria', 'Cross River', 'Calabar Municipal', NULL, NULL, '2025-11-11 13:20:18'),
(9, 'Nigeria', 'Cross River', 'Calabar South', NULL, NULL, '2025-11-11 13:20:18'),
(10, 'Nigeria', 'Cross River', 'Etung', NULL, NULL, '2025-11-11 13:20:19'),
(11, 'Nigeria', 'Cross River', 'Ikom', NULL, NULL, '2025-11-11 13:20:19'),
(12, 'Nigeria', 'Cross River', 'Obanliku', NULL, NULL, '2025-11-11 13:20:19'),
(13, 'Nigeria', 'Cross River', 'Obubra', NULL, NULL, '2025-11-11 13:20:19'),
(14, 'Nigeria', 'Cross River', 'Obudu', NULL, NULL, '2025-11-11 13:20:19'),
(15, 'Nigeria', 'Cross River', 'Odukpani', NULL, NULL, '2025-11-11 13:20:19'),
(16, 'Nigeria', 'Cross River', 'Ogoja', NULL, NULL, '2025-11-11 13:20:19'),
(17, 'Nigeria', 'Cross River', 'Yakuur', NULL, NULL, '2025-11-11 13:20:19'),
(18, 'Nigeria', 'Cross River', 'Yala', NULL, NULL, '2025-11-11 13:20:19'),
(19, 'Nigeria', 'Cross River', 'Abi', NULL, NULL, '2025-11-11 13:21:49'),
(20, 'Nigeria', 'Cross River', 'Akamkpa', NULL, NULL, '2025-11-11 13:21:49'),
(21, 'Nigeria', 'Cross River', 'Akpabuyo', NULL, NULL, '2025-11-11 13:21:49'),
(22, 'Nigeria', 'Cross River', 'Bakassi', NULL, NULL, '2025-11-11 13:21:49'),
(23, 'Nigeria', 'Cross River', 'Bekwarra', NULL, NULL, '2025-11-11 13:21:49')

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `thread_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `thread_id`, `sender_id`, `body`, `read_at`, `created_at`) VALUES
(10, 7, 5, 'hello', '2025-11-11 23:00:47', '2025-11-11 23:00:05'),
(11, 7, 4, 'hello', '2025-11-11 23:01:18', '2025-11-11 23:00:55'),
(12, 7, 5, 'how much is the shoe', '2025-11-11 23:01:57', '2025-11-11 23:01:19'),
(13, 7, 4, '3000 k', '2025-11-11 23:05:35', '2025-11-11 23:01:57'),
(14, 8, 5, 'hello', '2025-11-11 23:48:20', '2025-11-11 23:47:53'),
(15, 8, 4, 'how are you', '2025-11-11 23:48:40', '2025-11-11 23:48:21'),
(16, 8, 4, 'how are you', '2025-11-12 07:21:24', '2025-11-12 06:57:24');

-- --------------------------------------------------------

--
-- Table structure for table `message_threads`
--

CREATE TABLE `message_threads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_threads`
--

INSERT INTO `message_threads` (`id`, `listing_id`, `buyer_id`, `seller_id`, `created_at`) VALUES
(7, 12, 5, 4, '2025-11-11 22:59:20'),
(8, 13, 5, 4, '2025-11-11 23:45:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `avatar`, `location_id`, `email_verified_at`, `role`, `created_at`, `updated_at`) VALUES
(4, 'Salihu', 'salihubarup@gmail.com', '$2y$10$YbQAQqjElmwQ8FSoEd3jJ.RxsoDoBojWRGOxSR9Y55soV893InlrO', '+2348066610571', 'uploads/avatars/user_4_6913c586295cc.jpg', NULL, NULL, 'user', '2025-11-11 22:47:41', '2025-11-11 23:23:50'),
(5, 'demeyor', 'demeyor573@gmail.com', '$2y$10$D/RWlgy.L2lnizarvn2rA.ThA8R6p1k7hIntJKhcc331XqMgdiKQ6', '+2348066275365', 'uploads/avatars/user_5_6913c613ead16.jpg', NULL, NULL, 'user', '2025-11-11 22:58:55', '2025-11-11 23:26:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`listing_id`),
  ADD KEY `listing_id` (`listing_id`);

--
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `listing_id` (`listing_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `thread_id` (`thread_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `message_threads`
--
ALTER TABLE `message_threads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_thread` (`listing_id`,`buyer_id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `listing_images`
--
ALTER TABLE `listing_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=577;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `message_threads`
--
ALTER TABLE `message_threads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listings`
--
ALTER TABLE `listings`
  ADD CONSTRAINT `listings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listings_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `listings_ibfk_3` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD CONSTRAINT `listing_images_ibfk_1` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`thread_id`) REFERENCES `message_threads` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_threads`
--
ALTER TABLE `message_threads`
  ADD CONSTRAINT `message_threads_ibfk_1` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_threads_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_threads_ibfk_3` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
