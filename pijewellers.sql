-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 19, 2026 at 06:43 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pijewellers`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@pijewellers.com', '$2b$12$LUR9vDrE.MlkHAXBke1Mvuie1Wn943Bao7UCSGkujJsebw3Qxofm2');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `added_on` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `price` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_on`, `price`) VALUES
(12, 13, 9, 1, '2025-10-11 19:57:05', NULL),
(4, 3, 3, 2, '2025-09-19 08:09:14', NULL),
(5, 3, 2, 1, '2025-09-19 08:09:39', NULL),
(6, 10, 1, 5, '2025-09-19 22:13:09', NULL),
(7, 10, 3, 1, '2025-09-19 22:13:18', NULL),
(8, 11, 1, 1, '2025-09-20 02:36:16', NULL),
(9, 11, 3, 1, '2025-09-20 02:37:26', NULL),
(11, 13, 24, 1, '2025-10-11 19:56:15', NULL),
(13, 14, 8, 1, '2025-10-12 15:50:45', NULL),
(16, 16, 17, 1, '2025-10-12 21:23:40', NULL),
(20, 19, 17, 3, '2025-12-03 02:38:01', 23500.00),
(46, 23, 9, 1, '2026-03-01 20:46:49', NULL),
(144, 26, 48, 1, '2026-04-17 14:58:33', NULL),
(145, 26, 53, 1, '2026-04-17 20:05:46', NULL),
(137, 28, 49, 1, '2026-04-07 14:47:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `sent_on` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `sent_on`) VALUES
(1, 'Riyank', 'ron@gmail.com', 'great work....keep going', '2025-09-19 06:17:15'),
(3, 'monil', 'mn@gmail.com', 'outstanding', '2025-09-21 03:52:17'),
(4, 'ankit patel', 'an@gmail.com', 'nice', '2025-10-12 21:24:33'),
(6, 'kasish', 'kasishkayasth@gmail.com', 'I Visit Your Website. Its Looks Impressive', '2026-04-18 09:42:13'),
(7, 'monil', 'sk3274@gmail.com', 'xct', '2026-04-18 18:59:59'),
(8, 'monil', 'askinfo3131@gmail.com', 'vht', '2026-04-18 19:00:55');

-- --------------------------------------------------------

--
-- Table structure for table `diamond_rates`
--

DROP TABLE IF EXISTS `diamond_rates`;
CREATE TABLE IF NOT EXISTS `diamond_rates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cut` varchar(50) DEFAULT NULL,
  `color` varchar(10) DEFAULT NULL,
  `clarity` varchar(10) DEFAULT NULL,
  `price_per_carat` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `diamond_rates`
--

INSERT INTO `diamond_rates` (`id`, `cut`, `color`, `clarity`, `price_per_carat`) VALUES
(1, 'Excellent', 'D', 'FL', 450000.00),
(2, 'Excellent', 'E', 'FL', 420000.00),
(3, 'Excellent', 'F', 'FL', 400000.00),
(4, 'Very Good', 'G', 'VS1', 180000.00),
(5, 'Very Good', 'H', 'SI1', 90000.00);

-- --------------------------------------------------------

--
-- Table structure for table `metal_rates`
--

DROP TABLE IF EXISTS `metal_rates`;
CREATE TABLE IF NOT EXISTS `metal_rates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `metal_type` varchar(50) NOT NULL,
  `rate_per_gram` decimal(10,2) NOT NULL,
  `source` varchar(50) DEFAULT 'manual',
  `last_api_update` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `metal_type` (`metal_type`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `metal_rates`
--

INSERT INTO `metal_rates` (`id`, `metal_type`, `rate_per_gram`, `source`, `last_api_update`, `created_at`) VALUES
(1, 'gold', 13050.98, 'goldapi', '2026-03-29 19:59:27', '2026-02-24 02:57:46'),
(2, 'platinum', 7655.42, 'goldapi', '2026-03-29 19:59:29', '2026-02-24 02:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `billing_address` text,
  `shipping_address` text,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `shipping_method` varchar(100) DEFAULT 'Standard',
  `shipping_cost` decimal(10,2) DEFAULT '0.00',
  `tax_amount` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'pending',
  `order_status` varchar(50) DEFAULT 'pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `qr_pay_url` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `gold_rate_snapshot` decimal(10,2) DEFAULT NULL,
  `platinum_rate_snapshot` decimal(10,2) DEFAULT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) DEFAULT 'Placed',
  `replace_request` tinyint(1) DEFAULT '0',
  `replace_status` varchar(50) DEFAULT 'none',
  `shipped_at` datetime DEFAULT NULL,
  `out_for_delivery_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `replacement_for` int DEFAULT NULL,
  `replace_approved_at` datetime DEFAULT NULL,
  `pickup_scheduled_at` datetime DEFAULT NULL,
  `picked_up_at` datetime DEFAULT NULL,
  `replace_completed_at` datetime DEFAULT NULL,
  `replace_reason` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `phone`, `billing_address`, `shipping_address`, `city`, `state`, `pincode`, `country`, `shipping_method`, `shipping_cost`, `tax_amount`, `subtotal`, `total`, `payment_method`, `payment_status`, `order_status`, `payment_reference`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `qr_pay_url`, `created_at`, `gold_rate_snapshot`, `platinum_rate_snapshot`, `order_date`, `status`, `replace_request`, `replace_status`, `shipped_at`, `out_for_delivery_at`, `delivered_at`, `replacement_for`, `replace_approved_at`, `pickup_scheduled_at`, `picked_up_at`, `replace_completed_at`, `replace_reason`) VALUES
(85, 30, 'Ronit  Patel', 'sk3974@gmail.com', '09924579309', 'a', 'a', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 2120.13, 70671.06, 72791.19, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 08:53:51', 13050.98, 7655.42, '2026-04-18 14:23:51', 'Placed', 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(87, 31, 'kasish kayasth', 'kasishkayasth@gmail.com', '09924579309', 'aru char rasta', 'aru char rasta', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 2120.13, 70671.06, 72791.19, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 09:42:48', 13050.98, 7655.42, '2026-04-18 15:12:48', 'Replacement Approved', 1, 'completed', '2026-04-18 15:15:19', '2026-04-18 15:15:39', '2026-04-18 15:16:03', NULL, '2026-04-18 15:18:10', '2026-04-18 15:18:28', '2026-04-18 15:18:32', '2026-04-18 15:18:32', 'Size Issue'),
(88, 31, 'kasish kayasth', 'kasishkayasth@gmail.com', '09924579309', 'aru char rasta', 'aru char rasta', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 2120.13, 70671.06, 72791.19, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 09:48:32', NULL, NULL, '2026-04-18 15:18:32', 'Delivered', 0, 'none', '2026-04-18 15:20:02', '2026-04-18 15:20:11', '2026-04-18 15:20:13', 87, NULL, NULL, NULL, NULL, NULL),
(89, 32, 'ask info', 'askinfo3131@gmail.com', '09924579309', 'a', 'a', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 3523.76, 117458.82, 120982.58, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 18:33:17', 13050.98, 7655.42, '2026-04-19 00:03:17', 'Replacement Approved', 1, 'completed', '2026-04-19 00:05:03', '2026-04-19 00:05:16', '2026-04-19 00:05:18', NULL, '2026-04-19 00:06:09', '2026-04-19 00:06:23', '2026-04-19 00:06:25', '2026-04-19 00:06:25', 'Wrong Item Received'),
(90, 32, 'ask info', 'askinfo3131@gmail.com', '09924579309', 'a', 'a', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 3523.76, 117458.82, 120982.58, 'COD', 'pending', 'pending', '', NULL, '', NULL, NULL, '2026-04-18 18:36:25', NULL, NULL, '2026-04-19 00:06:25', 'Delivered', 0, 'none', '2026-04-19 00:06:48', '2026-04-19 00:07:02', '2026-04-19 00:07:04', 89, NULL, NULL, NULL, NULL, NULL),
(91, 32, 'ask info', 'askinfo3131@gmail.com', '09924579309', 'a', 'a', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 3523.76, 117458.82, 120982.58, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 18:49:49', 13050.98, 7655.42, '2026-04-19 00:19:49', 'Replacement Approved', 1, 'completed', '2026-04-19 00:20:31', '2026-04-19 00:20:47', '2026-04-19 00:20:49', NULL, '2026-04-19 00:21:35', '2026-04-19 00:21:46', '2026-04-19 00:21:48', '2026-04-19 00:21:48', 'Damaged Product'),
(92, 32, 'ask info', 'askinfo3131@gmail.com', '09924579309', 'a', 'a', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 3523.76, 117458.82, 120982.58, 'COD', 'pending', 'pending', '', NULL, '', NULL, NULL, '2026-04-18 18:51:48', NULL, NULL, '2026-04-19 00:21:48', 'Delivered', 0, 'none', '2026-04-19 00:25:27', '2026-04-19 00:25:34', '2026-04-19 00:25:35', 91, NULL, NULL, NULL, NULL, NULL),
(93, 32, 'ask info', 'askinfo3131@gmail.com', '09924579309', 'vav', 'vav', 'navsari', 'gujarat', '396040', 'India', 'Standard', 0.00, 1761.36, 58712.10, 60473.46, 'COD', 'pending', 'pending', NULL, NULL, NULL, NULL, NULL, '2026-04-18 19:06:21', 13050.98, 7655.42, '2026-04-19 00:36:21', 'Delivered', 1, 'rejected', '2026-04-19 00:41:35', '2026-04-19 00:41:50', '2026-04-19 00:41:55', NULL, NULL, NULL, NULL, NULL, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `metadata` text,
  `price` decimal(10,2) DEFAULT NULL,
  `diamond_rate_snapshot` decimal(10,2) DEFAULT NULL,
  `metal_price_snapshot` decimal(12,2) DEFAULT NULL,
  `pricing_rules_snapshot` text,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `unit_price`, `quantity`, `subtotal`, `metadata`, `price`, `diamond_rate_snapshot`, `metal_price_snapshot`, `pricing_rules_snapshot`) VALUES
(105, 85, 49, 'eyer Ring', 0.00, 1, 70671.06, NULL, 70671.06, 0.00, NULL, NULL),
(106, 87, 49, 'eyer Ring', 0.00, 1, 70671.06, NULL, 70671.06, 0.00, NULL, NULL),
(107, 88, 49, 'eyer Ring', 0.00, 1, 70671.06, NULL, 70671.06, NULL, NULL, NULL),
(108, 89, 48, 'Bangles', 0.00, 1, 117458.82, NULL, 117458.82, 0.00, NULL, NULL),
(109, 90, 48, 'Bangles', 0.00, 1, 117458.82, NULL, 117458.82, NULL, NULL, NULL),
(110, 91, 48, 'Bangles', 0.00, 1, 117458.82, NULL, 117458.82, 0.00, NULL, NULL),
(111, 92, 48, 'Bangles', 0.00, 1, 117458.82, NULL, 117458.82, NULL, NULL, NULL),
(112, 93, 50, 'Set', 0.00, 1, 58712.10, NULL, 58712.10, 0.00, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `type` enum('gold','diamond','platinum') NOT NULL,
  `karat` tinyint NOT NULL DEFAULT '24',
  `grams` decimal(10,3) NOT NULL DEFAULT '0.000',
  `purity` smallint DEFAULT NULL,
  `carat` decimal(6,3) DEFAULT NULL,
  `cut` varchar(30) DEFAULT NULL,
  `color` varchar(10) DEFAULT NULL,
  `clarity` varchar(20) DEFAULT NULL,
  `dimensions` varchar(64) DEFAULT NULL,
  `custom_making_charge` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `image`, `type`, `karat`, `grams`, `purity`, `carat`, `cut`, `color`, `clarity`, `dimensions`, `custom_making_charge`) VALUES
(49, 'eyer Ring', 'gold', 'gold2.avif', 'gold', 18, 7.220, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Diamond Pendant', '', 'img/diamond2.avif', 'diamond', 24, 0.000, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'Platinum Bracelet', '', 'img/platinum1.avif', 'platinum', 24, 0.000, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Platinum Necklace', '', 'img/platinum2.avif', 'platinum', 24, 0.000, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(51, 'Set', 'platinum', 'plset.jpg', 'gold', 24, 8.000, 900, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 'Set', 'platinum', 'set1.jpg', 'gold', 24, 8.073, 950, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 'Bangles', 'gold', 'dbangles.jpg', 'gold', 24, 9.000, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 'Bangles', 'gold', 'bangles.jpg', 'gold', 24, 9.290, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 'Ring', 'diamond', 'dring.jpg', 'gold', 24, 0.000, NULL, 1.000, 'Excellent', 'D', 'FL', '', NULL),
(53, 'moil', 'diamond', 'bangles.jpg', 'gold', 24, 0.000, NULL, 1.500, 'Excellent', 'E', 'FL', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `PhoneNumber` varchar(20) NOT NULL,
  `country` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `FirstName`, `LastName`, `email`, `PhoneNumber`, `country`, `state`, `password`) VALUES
(3, 'kasish', 'Kayasth', 'kk12@gmail.com', '8780308321', 'Australia', 'Queens Land', 'kk@1234@'),
(2, 'Ronit', 'Patel', 'ronit@example.com', '9876543210', 'India', 'Gujarat', '$2y$10$e7v9Z1GQFv1kQ0lFQd1kheFXj/s0lVYVhG5pzJ5H5uH5c1A1xjG9W'),
(4, 'ronit', 'kasish', 'rk12@gmail.com', '8780308321', 'India', 'Gujarat', 'rkrk@12@'),
(7, 'ahir', 'p', 'akk@gmail.com', '8780308321', 'Australia', 'New South Wales', '$2y$10$.z7JxyZ/CofgnWZjDcnnq.8DTarma/7g7FS3YHMJg2zKqf1qdLg.S'),
(6, 'ankit', 'patel', 'ak@gmail.com', '8780308321', 'Australia', 'South Australia', '$2y$10$11f91r36wEH2x12hF8OKLOTf/8GedGS5W1ZNp27lwPBni0e3hZ5V.'),
(8, 'nikhil', 'patel', 'nik@gmail.com', '0989898989', 'Sri Lanka', 'Galle', '$2y$10$qpardtQ5py3YhzekvmD8cOPQGJsMp2vk4.A6J0zx8vuuY1niuHN8i'),
(9, 't1c', 'oad', 't1@gmail.com', '0989898989', 'Sri Lanka', 'Colombo', '$2y$10$tvfsR/4aR2tIKJBuV7.7ueoMFC8u.1AW4VEA3.6DK1NwXM2Z4brja'),
(10, 't1cc', 'oad', 't11@gmail.com', '0989898989', 'Sri Lanka', 'Kandy', '$2y$10$O0GfiHN/K6MaaX/MDZuH8.r5/fj14UkAwKBuWFvPk79g8xNzwvFjW'),
(11, 'kasish', 'Kayasth', 'kk17@gmail.com', '8780308321', 'Australia', 'South Australia', '$2y$10$9.JrbnMAVRuqJK31yiy8qeU/TAsTVSgpWMxoarjO2Km7tKZ5WQhQm'),
(13, 'kunjan', 'patel', 'kp1@gmail.com', '9924579309', 'India', 'Punjab', '$2y$10$iZWQV68AzgRVgTsdz8vX.Odqgm9gcDAdTO46XYGFNpKEaTn5eA4My'),
(14, 'Sujal', 'Rathod', 'sujal123@gmail.com', '09924579309', 'Canada', 'Quebec', '$2y$10$Ac.jj6j65cA9fl5T9bzK3uySGn3RqYNJ0F9VxmIE0woDGah8UmEoG'),
(15, 't1c', 'patel', 't1c@gmail.com', '09924579309', 'India', 'Punjab', '$2y$10$u4j7i6UjfvGA35wyDxZ3xeM.VRSzWmLAcNxyB/.HXvOEqwUqCaz2u'),
(16, 'ronit ', 'patel', 'rn@gmail.com', '09924579309', 'India', 'Maharashtra', '$2y$10$m4jt/aEDgqBW16kNaKz/9eTZnqiNV5INsDNrCirxnTA7wCNBVT10a'),
(17, 'sumit', 'patel', 'sm', '', '', '', '$2y$10$H9j4TMsKNlfRLlETUrzZZ.umhcV1EQ58pVeBrYm4LRpiHFHFkSVp.'),
(18, 'sumit', 'patel', 'sumit@gmail.com', '3356325654', 'United Kingdom', 'Scotland', '$2y$10$7uOMNbM7LAFsL4Z.NfQBVupsjbCpS/l4AgysEPNnTIKKfUnmQlp6e'),
(19, 'Ronit Patel', '', 'sk3174@gmail.com', '9924579309', 'India', 'Gujarat', '$2y$10$dVGSfS4LRZbrJHxCvmKH2OawiyJXZyVLQb0NRtmhphKp7SxwUFkuW'),
(20, 'Ronit Patel', '', 'sk3274@gmail.com', '9924579309', 'India', 'Gujarat', '$2y$10$9jJhgFABuZpf45zwz3BGwerCCJtzVFjTuseWgvA8sC71.nSqGMGFW'),
(21, 'kevin', 'patel', 'kevin@gmail.com', '9924579309', 'Australia', 'Queens Land', '$2y$10$s7kmQbI5vAU8.p/vHraQGOhmHMldZElhzOh5FCpaZBg3jSSvvT04S'),
(22, 'Ronit', 'patel', 'ronit123@gmail.com', '9929309', 'Sri Lanka', 'Colombo', '$2y$10$hMSsQYTwxygl2BJuR.lK.uAcA9BlyhNP4gk18vpamLPwRx0GJwh7y'),
(23, 'Ronit', 'Patel', 'ronitpatel3074@gmail.com', '09924579309', 'India', 'Gujarat', '$2y$10$UiQW94QDJtY29omj3SX2Iuw4YwIu5HBOt5ehHiZ45yqiRPGnsv8SC'),
(24, 'ayan', 'goli', 'ayan@123gmail.com', '09924579309', 'India', 'Punjab', '$2y$10$jbR3ALeZPI6L1v/e.cfCoeTMBdGN97v30gMzH2XcanrIRSgc8OC8e'),
(25, 'Ronit', 'Patel', 'ronitpatel3174@gmail.com', '09924579309', 'India', 'Gujarat', '$2y$10$9FMmoppN1ms5a9GA2Gha3ekvxasajv4pU48fF3aSNVJ4phBX5Vkz.'),
(26, 'Ronit', 'Patel', 'ronitpatel3374@gmail.com', '09924579309', 'United Kingdom', 'England', '$2y$10$X4sm1UsfrYLUb9vKgZkF1OvNjI90b.t6eS9TpSrn02WHGLnHAwxOq'),
(27, 'Ronit', 'Patel', 'ronitpatel3370@gmail.com', '7698650960', 'United Kingdom', 'England', '$2y$10$UqWFtR5PgthmWkUmFUGBHOreP3T4WZk7/ksNRApWxfmGMLWyx9TNG'),
(28, 'Ronit', 'Patel', 'ronitpatel3371@gmail.com', '7698650960', 'United Kingdom', 'Scotland', '$2y$10$JQlHZzovR0bNxtwgeJ.CiuWVaHcUMULuN3S2ifOfWPwJehoAocI9C'),
(29, '', '', '', '', '', '', '$2y$10$j9urSf4BJXtfoh8aG.iKxerekly5oUF4MYV4gN81HEvK8n.kQYUE2'),
(30, 'Ronit', ' Patel', 'sk3974@gmail.com', '9924579309', 'India', 'Gujarat', '$2y$10$haDuWmV57FW9ceTsiRU9EebKnAw4VGd5qHtlvPTBd87a8K3YZFsCC'),
(31, 'kasish', 'kayasth', 'kasishkayasth@gmail.com', '8780308321', 'India', 'Gujarat', '$2y$10$hJvrPSLLV.Uo/oepuK8o8ueC6F1i3GKm9M9txMdyUe6Wd8smWOkN6'),
(32, 'ask', 'info', 'askinfo3131@gmail.com', '8780308321', 'India', 'Maharashtra', '$2y$10$ekOSf9Mxvs2e4pUXqPTIF.yusBpjXcYDw83QLQohWw38VnARL.ozy');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `added_on` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_on`) VALUES
(1, 26, 53, '2026-04-17 20:05:41'),
(2, 26, 48, '2026-04-17 20:06:50'),
(3, 30, 48, '2026-04-18 08:10:53'),
(4, 31, 53, '2026-03-17 18:28:49'),
(5, 32, 48, '2026-03-17 18:40:38');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
