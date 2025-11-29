-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 01:04 PM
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

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
