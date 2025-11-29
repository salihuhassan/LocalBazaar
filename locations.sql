-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 05:44 PM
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
(1, 'Nigeria', 'Cross River', 'Abi', 5.87310000, 8.00410000, '2025-11-12 16:42:37'),
(2, 'Nigeria', 'Cross River', 'Akamkpa', 5.31260000, 8.35060000, '2025-11-12 16:42:37'),
(3, 'Nigeria', 'Cross River', 'Akpabuyo', 4.92120000, 8.52920000, '2025-11-12 16:42:37'),
(4, 'Nigeria', 'Cross River', 'Bakassi', 4.69040000, 8.53780000, '2025-11-12 16:42:37'),
(5, 'Nigeria', 'Cross River', 'Bekwarra', 6.63970000, 8.79550000, '2025-11-12 16:42:37'),
(6, 'Nigeria', 'Cross River', 'Biase', 5.53210000, 8.05330000, '2025-11-12 16:42:37'),
(7, 'Nigeria', 'Cross River', 'Boki', 6.36140000, 9.01320000, '2025-11-12 16:42:37'),
(8, 'Nigeria', 'Cross River', 'Calabar Municipality', 4.95890000, 8.33440000, '2025-11-12 16:42:37'),
(9, 'Nigeria', 'Cross River', 'Calabar South', 4.91580000, 8.32500000, '2025-11-12 16:42:37'),
(10, 'Nigeria', 'Cross River', 'Etung', 5.88980000, 8.89770000, '2025-11-12 16:42:37'),
(11, 'Nigeria', 'Cross River', 'Ikom', 5.96310000, 8.70640000, '2025-11-12 16:42:37'),
(12, 'Nigeria', 'Cross River', 'Obanliku', 6.70080000, 9.38360000, '2025-11-12 16:42:37'),
(13, 'Nigeria', 'Cross River', 'Obubra', 6.06640000, 8.33370000, '2025-11-12 16:42:37'),
(14, 'Nigeria', 'Cross River', 'Obudu', 6.67040000, 9.16690000, '2025-11-12 16:42:37'),
(15, 'Nigeria', 'Cross River', 'Odukpani', 5.17240000, 8.33740000, '2025-11-12 16:42:37'),
(16, 'Nigeria', 'Cross River', 'Ogoja', 6.65300000, 8.79750000, '2025-11-12 16:42:37'),
(17, 'Nigeria', 'Cross River', 'Yakuur', 5.96000000, 8.35000000, '2025-11-12 16:42:37'),
(18, 'Nigeria', 'Cross River', 'Yala', 6.68330000, 8.68330000, '2025-11-12 16:42:37'),
(19, 'Nigeria', 'Cross River', 'Abi', NULL, NULL, '2025-11-12 16:42:47'),
(20, 'Nigeria', 'Cross River', 'Akamkpa', NULL, NULL, '2025-11-12 16:42:47'),
(21, 'Nigeria', 'Cross River', 'Akpabuyo', NULL, NULL, '2025-11-12 16:42:47'),
(22, 'Nigeria', 'Cross River', 'Bakassi', NULL, NULL, '2025-11-12 16:42:48'),
(23, 'Nigeria', 'Cross River', 'Bekwarra', NULL, NULL, '2025-11-12 16:42:48'),
(24, 'Nigeria', 'Cross River', 'Biase', NULL, NULL, '2025-11-12 16:42:48'),
(25, 'Nigeria', 'Cross River', 'Boki', NULL, NULL, '2025-11-12 16:42:48'),
(26, 'Nigeria', 'Cross River', 'Calabar Municipal', NULL, NULL, '2025-11-12 16:42:48'),
(27, 'Nigeria', 'Cross River', 'Calabar South', NULL, NULL, '2025-11-12 16:42:48'),
(28, 'Nigeria', 'Cross River', 'Etung', NULL, NULL, '2025-11-12 16:42:48'),
(29, 'Nigeria', 'Cross River', 'Ikom', NULL, NULL, '2025-11-12 16:42:48'),
(30, 'Nigeria', 'Cross River', 'Obanliku', NULL, NULL, '2025-11-12 16:42:48'),
(31, 'Nigeria', 'Cross River', 'Obubra', NULL, NULL, '2025-11-12 16:42:48'),
(32, 'Nigeria', 'Cross River', 'Obudu', NULL, NULL, '2025-11-12 16:42:48'),
(33, 'Nigeria', 'Cross River', 'Odukpani', NULL, NULL, '2025-11-12 16:42:48'),
(34, 'Nigeria', 'Cross River', 'Ogoja', NULL, NULL, '2025-11-12 16:42:48'),
(35, 'Nigeria', 'Cross River', 'Yakuur', NULL, NULL, '2025-11-12 16:42:49'),
(36, 'Nigeria', 'Cross River', 'Yala', NULL, NULL, '2025-11-12 16:42:49'),
(37, 'Nigeria', 'Cross River', 'Abi', NULL, NULL, '2025-11-12 16:43:06'),
(38, 'Nigeria', 'Cross River', 'Akamkpa', NULL, NULL, '2025-11-12 16:43:06'),
(39, 'Nigeria', 'Cross River', 'Akpabuyo', NULL, NULL, '2025-11-12 16:43:06'),
(40, 'Nigeria', 'Cross River', 'Bakassi', NULL, NULL, '2025-11-12 16:43:06'),
(41, 'Nigeria', 'Cross River', 'Bekwarra', NULL, NULL, '2025-11-12 16:43:06'),
(42, 'Nigeria', 'Cross River', 'Biase', NULL, NULL, '2025-11-12 16:43:06'),
(43, 'Nigeria', 'Cross River', 'Boki', NULL, NULL, '2025-11-12 16:43:06'),
(44, 'Nigeria', 'Cross River', 'Calabar Municipal', NULL, NULL, '2025-11-12 16:43:06'),
(45, 'Nigeria', 'Cross River', 'Calabar South', NULL, NULL, '2025-11-12 16:43:06'),
(46, 'Nigeria', 'Cross River', 'Etung', NULL, NULL, '2025-11-12 16:43:06'),
(47, 'Nigeria', 'Cross River', 'Ikom', NULL, NULL, '2025-11-12 16:43:06'),
(48, 'Nigeria', 'Cross River', 'Obanliku', NULL, NULL, '2025-11-12 16:43:06'),
(49, 'Nigeria', 'Cross River', 'Obubra', NULL, NULL, '2025-11-12 16:43:06'),
(50, 'Nigeria', 'Cross River', 'Obudu', NULL, NULL, '2025-11-12 16:43:06'),
(51, 'Nigeria', 'Cross River', 'Odukpani', NULL, NULL, '2025-11-12 16:43:07'),
(52, 'Nigeria', 'Cross River', 'Ogoja', NULL, NULL, '2025-11-12 16:43:07'),
(53, 'Nigeria', 'Cross River', 'Yakuur', NULL, NULL, '2025-11-12 16:43:07'),
(54, 'Nigeria', 'Cross River', 'Yala', NULL, NULL, '2025-11-12 16:43:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
