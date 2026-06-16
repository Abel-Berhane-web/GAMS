-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 05, 2026 at 09:53 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gams_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` int DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=463 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:24:00'),
(2, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:24:14'),
(3, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:25:54'),
(4, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:26:01'),
(5, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:26:51'),
(6, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:41:28'),
(7, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:42:31'),
(8, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:42:38'),
(9, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:42:53'),
(10, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:42:58'),
(11, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:43:26'),
(12, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:43:43'),
(13, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:44:58'),
(14, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:45:18'),
(15, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 10:48:56'),
(16, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 12:19:09'),
(17, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 12:37:22'),
(18, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 12:57:19'),
(19, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:09:15'),
(20, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:10:21'),
(21, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:12:35'),
(22, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:12:48'),
(23, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:34:25'),
(24, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:34:46'),
(25, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:36:23'),
(26, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:40:03'),
(27, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:44:46'),
(28, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:56:27'),
(29, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 13:59:59'),
(30, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:32:48'),
(31, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:34:30'),
(32, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:35:57'),
(33, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:38:17'),
(34, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:38:29'),
(35, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:42:07'),
(36, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 14:42:25'),
(37, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:29:44'),
(38, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:30:11'),
(39, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:42:41'),
(40, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:42:56'),
(41, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:46:28'),
(42, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 15:46:36'),
(43, 13, 'deposit_simulated', 'wallet', 13, 'Amount: 1000 ETB, Ref: DEP-6A0747CF46A41', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:20:32'),
(44, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:26:23'),
(45, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:28:22'),
(46, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:33:20'),
(47, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:33:52'),
(48, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:41:11'),
(49, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 16:41:45'),
(50, 13, 'deposit_simulated', 'wallet', 13, 'Amount: 100 ETB, Ref: DEP-6A0755389D582', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 17:17:48'),
(51, 13, 'deposit_completed', 'wallet', NULL, 'Amount: 500.00, Ref: DEP-6A075AA772D6C', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 17:41:42'),
(52, 13, 'deposit_completed', 'wallet', NULL, 'Amount: 1000.00, Ref: DEP-6A075CA6E4D30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 17:49:40'),
(53, 13, 'withdrawal_automated', 'wallet', 13, 'Amount: 500, Ref: WDR-6A075FDB3E134, Bank: 855', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:03:09'),
(54, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:07:07'),
(55, NULL, 'login_failed', 'user', NULL, 'Failed login for: officehead@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:07:32'),
(56, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:07:50'),
(57, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:14:10'),
(58, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:14:31'),
(59, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:14:49'),
(60, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:15:20'),
(61, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:21:35'),
(62, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:21:57'),
(63, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:51:49'),
(64, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 18:52:06'),
(65, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:16:15'),
(66, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:16:25'),
(67, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:17:25'),
(68, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:17:46'),
(69, 2, 'txn_manually_approved', 'transaction', 21, 'Approved by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:17:59'),
(70, 2, 'txn_manually_rejected', 'transaction', 17, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:07'),
(71, 2, 'txn_manually_rejected', 'transaction', 16, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:13'),
(72, 2, 'txn_manually_rejected', 'transaction', 14, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:19'),
(73, 2, 'txn_manually_rejected', 'transaction', 15, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:26'),
(74, 2, 'txn_manually_rejected', 'transaction', 13, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:34'),
(75, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:44'),
(76, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:18:55'),
(77, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:24:42'),
(78, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:24:55'),
(79, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:26:03'),
(80, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:26:19'),
(81, 13, 'withdrawal_automated', 'wallet', 13, 'Amount: 20000, Ref: WDR-6A07737B9EC4E, Bank: 855', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:26:53'),
(82, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:27:07'),
(83, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:27:22'),
(84, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:31:38'),
(85, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 19:35:18'),
(86, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:05:55'),
(87, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:06:10'),
(88, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:10:50'),
(89, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:11:15'),
(90, 3, 'withdrawal_automated', 'wallet', 3, 'Amount: 3000, Ref: WDR-6A077E4ABE46A, Bank: 128', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:13:00'),
(91, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:18:56'),
(92, NULL, 'login_failed', 'user', NULL, 'Failed login for: officer@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:20:07'),
(93, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:21:31'),
(94, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:45:08'),
(95, NULL, 'login_failed', 'user', NULL, 'Failed login for: buyer1@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:46:33'),
(96, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:47:40'),
(97, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:56:23'),
(98, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 20:56:36'),
(99, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 21:04:27'),
(100, NULL, 'login_failed', 'user', NULL, 'Failed login for: office@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:05:16'),
(101, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:05:52'),
(102, 2, 'txn_manually_rejected', 'transaction', 10, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:06:25'),
(103, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:08:05'),
(104, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 21:08:19'),
(105, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 21:08:47'),
(106, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 21:08:59'),
(107, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 21:12:00'),
(108, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:13:10'),
(109, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:13:47'),
(110, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:14:00'),
(111, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:15:13'),
(112, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:15:24'),
(113, 2, 'txn_manually_rejected', 'transaction', 12, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:15:55'),
(114, 2, 'txn_manually_rejected', 'transaction', 11, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:19:34'),
(115, 2, 'txn_manually_rejected', 'transaction', 6, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:19:41'),
(116, 2, 'txn_manually_rejected', 'transaction', 9, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:21:10'),
(117, 2, 'txn_manually_approved', 'transaction', 8, 'Approved by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:21:40'),
(118, 2, 'txn_manually_rejected', 'transaction', 7, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:25:38'),
(119, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:40:46'),
(120, NULL, 'buyer_registered', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:41:42'),
(121, 23, 'logout', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:45:08'),
(122, NULL, 'password_reset_sent', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:45:31'),
(123, 23, 'login_success', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:46:20'),
(124, 23, 'password_changed', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:46:42'),
(125, 23, 'deposit_completed', 'wallet', NULL, 'Amount: 20000.00, Ref: DEP-6A0795335E4A9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:51:22'),
(126, 23, 'logout', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:57:17'),
(127, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:57:38'),
(128, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:59:23'),
(129, 23, 'login_success', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 21:59:33'),
(130, 23, 'logout', 'user', 23, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:01:58'),
(131, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:02:34'),
(132, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:03:40'),
(133, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:03:56'),
(134, 2, 'txn_manually_rejected', 'transaction', 5, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:15:06'),
(135, 2, 'txn_manually_rejected', 'transaction', 3, 'Rejected by: Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-15 22:15:20'),
(136, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:25:58'),
(137, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:26:10'),
(138, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:26:41'),
(139, 13, 'deposit_completed', 'wallet', NULL, 'Amount: 5000.00, Ref: DEP-6A15E5FBA9CCD', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:27:38'),
(140, 13, 'withdrawal_automated', 'wallet', 13, 'Amount: 2000, Ref: WDR-6A15E6B69E634, Bank: 855', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:30:20'),
(141, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:31:26'),
(142, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:31:37'),
(143, 2, 'txn_auto_verified', 'transaction', 45, 'Auto-verified by Chapa ping from Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:32:02'),
(144, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-26 18:32:26'),
(145, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 08:19:58'),
(146, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:06:35'),
(147, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:08:14'),
(148, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:18:11'),
(149, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:18:39'),
(150, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:29:44'),
(151, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:29:53'),
(152, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:30:19'),
(153, NULL, 'login_failed', 'user', NULL, 'Failed login for: buyer1@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:31:07'),
(154, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:31:19'),
(155, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:39:29'),
(156, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:39:45'),
(157, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:41:06'),
(158, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 09:47:59'),
(159, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:02:15'),
(160, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:02:59'),
(161, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:06:40'),
(162, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:06:51'),
(163, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:09:26'),
(164, NULL, 'buyer_registered', 'user', 24, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:10:37'),
(165, NULL, 'logout', 'user', 24, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:12:09'),
(166, NULL, 'farmer_registered', 'user', 25, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:13:34'),
(167, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:21:09'),
(168, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:23:26'),
(169, NULL, 'farmer_registered', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:24:44'),
(170, 26, 'logout', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:25:57'),
(171, 26, 'login_success', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:26:04'),
(172, 26, 'logout', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:26:13'),
(173, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:26:37'),
(174, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:26:53'),
(175, NULL, 'login_failed', 'user', NULL, 'Failed login for: office@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:27:09'),
(176, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:27:29'),
(177, 2, 'farmer_approved', 'user', 26, 'you can sell you product now congradulation', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:28:10'),
(178, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:28:48'),
(179, 26, 'login_success', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:29:27'),
(180, 26, 'add_product', 'product', 22, 'Added product: milk (200 ETB/liter)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:36:26'),
(181, 26, 'logout', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:39:59'),
(182, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:40:17'),
(183, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:53:53'),
(184, 26, 'login_success', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:54:13'),
(185, 26, 'confirm_order', 'order', 11, 'Confirmed Order #ORD-35D143A6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:54:33'),
(186, 26, 'mark_delivered', 'order', 11, 'Marked Order #ORD-35D143A6 as delivered', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:55:02'),
(187, 26, 'logout', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:55:25'),
(188, NULL, 'login_failed', 'user', NULL, 'Failed login for: buyer1@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:57:16'),
(189, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 10:57:29'),
(190, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:21:32'),
(191, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:21:45'),
(192, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:23:53'),
(193, NULL, 'login_failed', 'user', NULL, 'Failed login for: officer1@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:24:09'),
(194, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:24:22'),
(195, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:25:48'),
(196, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:26:02'),
(197, 13, 'refund_requested', 'order', 15, 'Amount: 206.00 ETB', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:28:23'),
(198, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:28:31'),
(199, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:28:52'),
(200, 2, 'refund_approved', 'refund', 1, 'Order: ORD-84469D23, Amount: 206.00 ETB', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:29:07'),
(201, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:29:43'),
(202, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:30:02'),
(203, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:31:13'),
(204, NULL, 'login_failed', 'user', NULL, 'Failed login for: eregud42@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:31:29'),
(205, 26, 'login_success', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 11:31:41'),
(206, 26, 'logout', 'user', 26, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 12:40:33'),
(207, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:04:51'),
(208, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:19:43'),
(209, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:19:55'),
(210, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:44:58'),
(211, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:45:14'),
(212, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:50:10'),
(213, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:50:25'),
(214, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:53:24'),
(215, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:53:33'),
(216, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 19:55:32'),
(217, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 20:02:43'),
(218, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 20:03:37'),
(219, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-29 20:03:49'),
(220, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 08:54:47'),
(221, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:17:51'),
(222, NULL, 'buyer_registered', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:20:11'),
(223, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:21:30'),
(224, NULL, 'farmer_registered', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:22:52'),
(225, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:23:36'),
(226, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:23:57'),
(227, 2, 'farmer_approved', 'user', 28, '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:24:38'),
(228, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:24:54'),
(229, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:25:12'),
(230, 28, 'add_product', 'product', 23, 'Added product: teff (100 ETB/kg)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:27:28'),
(231, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:28:52'),
(232, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:29:05'),
(233, 27, 'deposit_completed', 'wallet', NULL, 'Amount: 2000.00, Ref: DEP-6A1AAE5B7F9CF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:31:46'),
(234, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:36:40'),
(235, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:36:54'),
(236, 28, 'confirm_order', 'order', 18, 'Confirmed Order #ORD-4534FAEE and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:37:35'),
(237, 28, 'mark_delivered', 'order', 18, 'Marked Order #ORD-4534FAEE as delivered', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:38:07'),
(238, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:38:24'),
(239, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:38:51'),
(240, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:41:57'),
(241, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:42:09'),
(242, 2, 'txn_auto_verified', 'transaction', 75, 'Auto-verified by Chapa ping from Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:43:12'),
(243, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:43:37'),
(244, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:43:48'),
(245, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:44:29'),
(246, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:44:39'),
(247, 2, 'txn_auto_verified', 'transaction', 76, 'Auto-verified by Chapa ping from Dr. Abebe Kebede', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:44:53'),
(248, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:45:39'),
(249, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:45:57');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(250, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:48:20'),
(251, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:48:46'),
(252, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:53:19'),
(253, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:55:19'),
(254, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 09:56:42'),
(255, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:01:22'),
(256, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:01:54'),
(257, 27, 'login_success', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:05:41'),
(258, 27, 'logout', 'user', 27, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:11:36'),
(259, NULL, 'password_reset_sent', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:12:02'),
(260, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:12:35'),
(261, 28, 'password_changed', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:12:58'),
(262, 28, 'withdrawal_automated', 'wallet', 28, 'Amount: 1400, Ref: WDR-6A1AB970052C5, Bank: 855', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 10:18:30'),
(263, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 19:09:07'),
(264, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 19:15:39'),
(265, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 19:22:47'),
(266, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 19:36:23'),
(267, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 19:37:14'),
(268, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 19:45:55'),
(269, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 20:04:58'),
(270, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-30 20:12:10'),
(271, 13, 'deposit_failed', 'wallet', NULL, 'Chapa status: failed/cancelled, Ref: DEP-6A1B4549BF29E', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:15:19'),
(272, 13, 'deposit_failed', 'wallet', NULL, 'Chapa status: failed/cancelled, Ref: DEP-6A1B474C7E4B8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:23:55'),
(273, 13, 'deposit_failed', 'wallet', NULL, 'Chapa status: failed/cancelled, Ref: DEP-6A1B48E6EC68D', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:30:45'),
(274, 13, 'deposit_failed', 'wallet', NULL, 'Chapa API Status: success, Ref: DEP-6A1B49E010907', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:34:54'),
(275, 13, 'deposit_completed', 'wallet', NULL, 'Amount: 500.00, Ref: DEP-6A1B49FAE8DA6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:35:19'),
(276, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:43:38'),
(277, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:43:48'),
(278, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:49:36'),
(279, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:49:58'),
(280, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:50:45'),
(281, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:50:59'),
(282, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:52:18'),
(283, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:52:26'),
(284, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:58:15'),
(285, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-30 20:58:41'),
(286, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:24:56'),
(287, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:26:14'),
(288, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:27:11'),
(289, 28, 'confirm_order', 'order', 20, 'Confirmed Order #ORD-C70FE109 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:27:35'),
(290, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:27:43'),
(291, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:27:51'),
(292, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:28:03'),
(293, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:28:13'),
(294, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:38:41'),
(295, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:38:53'),
(296, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:44:41'),
(297, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:46:11'),
(298, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-31 11:49:52'),
(299, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 11:54:13'),
(300, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:03:39'),
(301, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:09'),
(302, 28, 'confirm_order', 'order', 21, 'Confirmed Order #ORD-A1DFDE25 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:19'),
(303, 28, 'mark_delivered', 'order', 21, 'Marked Order #ORD-A1DFDE25 as ready for self-pickup', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:31'),
(304, 28, 'edit_product', 'product', 23, 'Updated product: teff', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:48'),
(305, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:04:55'),
(306, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-31 12:05:04'),
(307, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:27:51'),
(308, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:33:35'),
(309, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:33:54'),
(310, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:35:51'),
(311, 11, 'login_success', 'user', 11, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:36:04'),
(312, 11, 'confirm_order', 'order', 22, 'Confirmed Order #ORD-576329C0 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:36:24'),
(313, 11, 'logout', 'user', 11, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:36:33'),
(314, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:36:42'),
(315, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:42:50'),
(316, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 14:43:24'),
(317, 2, 'platform_delivered', 'order', 22, 'Order #ORD-576329C0 marked as delivered by platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:04:44'),
(318, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:05:14'),
(319, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:05:23'),
(320, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:05:50'),
(321, NULL, 'login_failed', 'user', NULL, 'Failed login for: officer1@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:06:12'),
(322, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 15:06:23'),
(323, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 16:02:15'),
(324, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:12:07'),
(325, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:13:00'),
(326, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:13:12'),
(327, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:13:51'),
(328, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:14:03'),
(329, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:14:41'),
(330, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:14:50'),
(331, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:15:43'),
(332, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:16:00'),
(333, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:21:02'),
(334, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:21:13'),
(335, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:21:16'),
(336, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:21:25'),
(337, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:30:29'),
(338, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:30:39'),
(339, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:54:26'),
(340, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 18:54:34'),
(341, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-01 19:12:04'),
(342, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:01:38'),
(343, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:15:28'),
(344, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:17:14'),
(345, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:29:30'),
(346, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:29:40'),
(347, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:32:03'),
(348, 3, 'login_success', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:32:16'),
(349, 3, 'edit_product', 'product', 24, 'Updated product: teff', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:34:05'),
(350, 3, 'confirm_order', 'order', 14, 'Confirmed Order #ORD-E68F4602 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:35:01'),
(351, 3, 'mark_delivered', 'order', 14, 'Marked Order #ORD-E68F4602 as ready for self-pickup', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:35:18'),
(352, 3, 'withdrawal_automated', 'wallet', 3, 'Amount: 3000, Ref: WDR-6A21395352A61, Bank: 855', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:37:46'),
(353, 3, 'logout', 'user', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:39:07'),
(354, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:39:21'),
(355, 13, 'deposit_completed', 'wallet', NULL, 'Amount: 300.00, Ref: DEP-6A213B0803BDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:45:48'),
(356, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:50:23'),
(357, NULL, 'farmer_registered', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:55:41'),
(358, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:58:15'),
(359, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:59:00'),
(360, 2, 'farmer_approved', 'user', 29, '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:59:21'),
(361, 2, 'farmer_approved', 'user', 29, '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:59:26'),
(362, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:00:24'),
(363, NULL, 'login_failed', 'user', NULL, 'Failed login for: atsedemariamnigussie@gmail.com123456', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:01:01'),
(364, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:02:17'),
(365, 29, 'add_product', 'product', 25, 'Added product: milk (80 ETB/liter)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:05:39'),
(366, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:06:10'),
(367, NULL, 'buyer_registered', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:10:01'),
(368, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:10:36'),
(369, 30, 'deposit_completed', 'wallet', NULL, 'Amount: 10000.00, Ref: DEP-6A214127DA9E8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:11:33'),
(370, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:13:04'),
(371, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:13:24'),
(372, 29, 'confirm_order', 'order', 23, 'Confirmed Order #ORD-B7D57122 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:13:48'),
(373, 29, 'mark_delivered', 'order', 23, 'Marked Order #ORD-B7D57122 as ready for self-pickup', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:14:13'),
(374, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:14:31'),
(375, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:15:09'),
(376, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:16:55'),
(377, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 18:32:42'),
(378, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 18:34:00'),
(379, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 18:35:02'),
(380, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 19:55:02'),
(381, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 19:55:12'),
(382, 1, 'user_created', 'user', 31, 'Role: farmer, Created by Admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 19:56:30'),
(383, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 19:56:42'),
(384, 31, 'login_success', 'user', 31, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 19:58:07'),
(385, 31, 'logout', 'user', 31, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:02:25'),
(386, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:02:50'),
(387, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:02:58'),
(388, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:03:11'),
(389, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:03:35'),
(390, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:14:50'),
(391, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 20:18:10'),
(392, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:17:53'),
(393, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:21:47'),
(394, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:22:28'),
(395, 29, 'deposit_completed', 'wallet', NULL, 'Amount: 1000.00, Ref: DEP-6A228864B7B8C', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:29:19'),
(396, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:29:57'),
(397, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:31:01'),
(398, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:35:11'),
(399, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:35:28'),
(400, 29, 'confirm_order', 'order', 24, 'Confirmed Order #ORD-5A647D9E and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:35:55'),
(401, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:36:22'),
(402, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:36:35'),
(403, 2, 'platform_delivered', 'order', 24, 'Order #ORD-5A647D9E marked as delivered by platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:37:05'),
(404, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:37:10'),
(405, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:37:32'),
(406, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:38:11'),
(407, 28, 'login_success', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:38:21'),
(408, 28, 'confirm_order', 'order', 26, 'Confirmed Order #ORD-280CA037 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:38:55'),
(409, 28, 'logout', 'user', 28, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:39:06'),
(410, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:39:24'),
(411, 2, 'platform_delivered', 'order', 26, 'Order #ORD-280CA037 marked as delivered by platform', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:39:48'),
(412, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:39:56'),
(413, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:40:12'),
(414, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:47:46'),
(415, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:47:56'),
(416, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:48:04'),
(417, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:48:16'),
(418, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:52:30'),
(419, 13, 'login_success', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:52:40'),
(420, 13, 'logout', 'user', 13, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:53:13'),
(421, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:53:36'),
(422, 30, 'refund_requested', 'order', 25, 'Amount: 140.27 ETB', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:55:23'),
(423, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:55:29'),
(424, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:55:44'),
(425, 2, 'refund_approved', 'refund', 2, 'Order: ORD-223997B4, Refunded to Buyer: 136.67 ETB', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:56:41'),
(426, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:57:45'),
(427, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:57:55'),
(428, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:59:10'),
(429, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 08:59:36'),
(430, 29, 'add_product', 'product', 26, 'Added product: orange (300 ETB/kg)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:02:24'),
(431, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:02:41'),
(432, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:03:02'),
(433, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:05:39'),
(434, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:05:55'),
(435, 29, 'confirm_order', 'order', 27, 'Confirmed Order #ORD-D35F9D15 and deducted commission', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:06:18'),
(436, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:06:31'),
(437, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:06:46'),
(438, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:09:12'),
(439, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:09:30'),
(440, 29, 'mark_delivered', 'order', 27, 'Marked Order #ORD-D35F9D15 as ready for self-pickup', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:09:47'),
(441, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:11:03'),
(442, 1, 'login_success', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:11:21'),
(443, 1, 'logout', 'user', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:13:45'),
(444, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:14:04'),
(445, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:15:14'),
(446, 31, 'login_success', 'user', 31, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:15:40'),
(447, 31, 'logout', 'user', 31, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:15:59'),
(448, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:16:26'),
(449, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:19:36'),
(450, NULL, 'login_failed', 'user', NULL, 'Failed login for: officer@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:20:09'),
(451, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:20:29'),
(452, 2, 'logout', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:24:21'),
(453, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:27:59'),
(454, 29, 'logout', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:29:22'),
(455, NULL, 'login_failed', 'user', NULL, 'Failed login for: etsegnetfeleke387@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:30:06'),
(456, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:31:06'),
(457, 30, 'deposit_completed', 'wallet', NULL, 'Amount: 2000.00, Ref: DEP-6A22976915C61', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:31:47'),
(458, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:32:05'),
(459, 30, 'login_success', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:32:35'),
(460, 30, 'logout', 'user', 30, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:34:28'),
(461, 29, 'login_success', 'user', 29, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:35:17'),
(462, 2, 'login_success', 'user', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-05 09:35:49');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `is_active`, `created_at`) VALUES
(1, 'Grains & Cereals', NULL, 1, '2026-05-15 10:01:10'),
(2, 'Vegetables', NULL, 1, '2026-05-15 10:01:10'),
(3, 'Fruits', NULL, 1, '2026-05-15 10:01:10'),
(4, 'Pulses & Legumes', NULL, 1, '2026-05-15 10:01:10'),
(5, 'Oilseeds', NULL, 1, '2026-05-15 10:01:10'),
(6, 'Spices', NULL, 1, '2026-05-15 10:01:10'),
(7, 'Dairy & Animal Products', NULL, 1, '2026-05-15 10:01:10'),
(8, 'Honey & Beverages', NULL, 1, '2026-05-15 10:01:10');

-- --------------------------------------------------------

--
-- Table structure for table `chapa_payments`
--

DROP TABLE IF EXISTS `chapa_payments`;
CREATE TABLE IF NOT EXISTS `chapa_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `tx_ref` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT 'ETB',
  `payment_type` enum('deposit','withdrawal') COLLATE utf8mb4_unicode_ci DEFAULT 'deposit',
  `status` enum('pending','success','failed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `chapa_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tx_ref` (`tx_ref`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chapa_payments`
--

INSERT INTO `chapa_payments` (`id`, `user_id`, `tx_ref`, `amount`, `currency`, `payment_type`, `status`, `chapa_reference`, `payment_method`, `completed_at`, `created_at`) VALUES
(1, 13, 'DEP-6A0747CF46A41', 1000.00, 'ETB', 'deposit', 'success', NULL, NULL, NULL, '2026-05-15 16:20:31'),
(2, 13, 'DEP-6A0755389D582', 100.00, 'ETB', 'deposit', 'success', NULL, NULL, NULL, '2026-05-15 17:17:44'),
(3, 13, 'DEP-6A0755C513CE7', 100.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:20:05'),
(7, 13, 'DEP-6A07565A2365C', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:22:34'),
(9, 13, 'DEP-6A0756C71EE0A', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:24:23'),
(11, 13, 'DEP-6A0757A0EAC0A', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:28:00'),
(13, 13, 'DEP-6A0759801DC17', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:36:00'),
(14, 13, 'DEP-6A0759C7D9060', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:37:11'),
(15, 13, 'DEP-6A0759FC31419', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:38:04'),
(16, 13, 'DEP-6A075A3F54805', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:39:11'),
(17, 13, 'DEP-6A075A7060F56', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-15 17:40:00'),
(18, 13, 'DEP-6A075AA772D6C', 500.00, 'ETB', 'deposit', 'success', 'APYk2fDm0Q40a', NULL, '2026-05-15 20:41:42', '2026-05-15 17:40:55'),
(19, 13, 'DEP-6A075CA6E4D30', 1000.00, 'ETB', 'deposit', 'success', 'APPSYqcAD0NSi', NULL, '2026-05-15 20:49:40', '2026-05-15 17:49:26'),
(20, 13, 'DEP-6A0760960C88E', 40000.00, 'ETB', 'deposit', 'success', NULL, NULL, '2026-05-15 22:17:59', '2026-05-15 18:06:14'),
(21, 23, 'DEP-6A0795335E4A9', 20000.00, 'ETB', 'deposit', 'success', 'APGFZFzR5XtBM', NULL, '2026-05-16 00:51:17', '2026-05-15 21:50:43'),
(22, 13, 'DEP-6A15E5FBA9CCD', 5000.00, 'ETB', 'deposit', 'success', 'APgvlI6r0vxEU', NULL, '2026-05-26 21:27:34', '2026-05-26 18:27:07'),
(23, 13, 'DEP-6A15E6DD30003', 3000.00, 'ETB', 'deposit', 'success', NULL, NULL, '2026-05-26 21:32:02', '2026-05-26 18:30:53'),
(24, 27, 'DEP-6A1AAE5B7F9CF', 2000.00, 'ETB', 'deposit', 'success', 'APw5ruxQ54sSB', NULL, '2026-05-30 12:31:41', '2026-05-30 09:31:07'),
(25, 27, 'DEP-6A1AB0AFA6587', 3000.00, 'ETB', 'deposit', 'success', NULL, NULL, '2026-05-30 12:43:12', '2026-05-30 09:41:03'),
(26, 27, 'DEP-6A1AB15DB886B', 2000.00, 'ETB', 'deposit', 'success', NULL, NULL, '2026-05-30 12:44:53', '2026-05-30 09:43:57'),
(27, 13, 'DEP-6A1B451C4911E', 1000.00, 'ETB', 'deposit', 'failed', NULL, NULL, NULL, '2026-05-30 20:14:20'),
(28, 13, 'DEP-6A1B4549BF29E', 1000.00, 'ETB', 'deposit', 'failed', NULL, NULL, '2026-05-30 23:15:19', '2026-05-30 20:15:05'),
(29, 13, 'DEP-6A1B474C7E4B8', 1050.00, 'ETB', 'deposit', 'failed', NULL, NULL, '2026-05-30 23:23:55', '2026-05-30 20:23:40'),
(30, 13, 'DEP-6A1B48E6EC68D', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, '2026-05-30 23:30:45', '2026-05-30 20:30:30'),
(31, 13, 'DEP-6A1B49E010907', 500.00, 'ETB', 'deposit', 'failed', NULL, NULL, '2026-05-30 23:34:54', '2026-05-30 20:34:40'),
(32, 13, 'DEP-6A1B49FAE8DA6', 500.00, 'ETB', 'deposit', 'success', 'APLK1wknhmlO7', NULL, '2026-05-30 23:35:15', '2026-05-30 20:35:06'),
(33, 13, 'DEP-6A213A9B0C3AC', 3000.00, 'ETB', 'deposit', 'pending', NULL, NULL, NULL, '2026-06-04 08:43:07'),
(34, 13, 'DEP-6A213B0803BDF', 300.00, 'ETB', 'deposit', 'success', 'APIrJAE93P2sj', NULL, '2026-06-04 11:45:44', '2026-06-04 08:44:56'),
(35, 30, 'DEP-6A214127DA9E8', 10000.00, 'ETB', 'deposit', 'success', 'APq1pbPcGKPst', NULL, '2026-06-04 12:11:27', '2026-06-04 09:11:03'),
(36, 29, 'DEP-6A228864B7B8C', 1000.00, 'ETB', 'deposit', 'success', 'AP0nmYui73fny', NULL, '2026-06-05 11:29:14', '2026-06-05 08:27:16'),
(37, 30, 'DEP-6A22976915C61', 2000.00, 'ETB', 'deposit', 'success', 'AP7207GTuWBGp', NULL, '2026-06-05 12:31:42', '2026-06-05 09:31:21');

-- --------------------------------------------------------

--
-- Table structure for table `checkout_sessions`
--

DROP TABLE IF EXISTS `checkout_sessions`;
CREATE TABLE IF NOT EXISTS `checkout_sessions` (
  `tx_ref` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int DEFAULT NULL,
  `cart_data` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(14,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tx_ref`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checkout_sessions`
--

INSERT INTO `checkout_sessions` (`tx_ref`, `user_id`, `cart_data`, `total_amount`, `status`, `created_at`) VALUES
('CART-13-1778878075-c127', 13, '[{\"product\":{\"id\":10,\"farmer_id\":7,\"category_id\":4,\"name\":\"Soybean\",\"description\":\"High-protein soybean for processing.\",\"quantity\":\"500.00\",\"unit\":\"kg\",\"price\":\"65.00\",\"min_order\":\"20.00\",\"location\":\"Lay Armachiho\",\"is_organic\":0,\"image\":null,\"status\":\"active\",\"views_count\":0,\"created_at\":\"2026-05-15 13:01:10\",\"updated_at\":\"2026-05-15 15:42:59\",\"sold_count\":138,\"rating\":\"4.5\",\"reviews_count\":101,\"is_group_buy\":1},\"qty\":20,\"subtotal\":1300,\"buyer_comm\":39,\"farmer_comm\":39}]', 1339.00, 'pending', '2026-05-15 20:47:55');

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

DROP TABLE IF EXISTS `commissions`;
CREATE TABLE IF NOT EXISTS `commissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `buyer_commission` decimal(12,2) DEFAULT '0.00',
  `farmer_commission` decimal(12,2) DEFAULT '0.00',
  `total_commission` decimal(12,2) DEFAULT '0.00',
  `buyer_rate` decimal(5,2) DEFAULT '3.00',
  `farmer_rate` decimal(5,2) DEFAULT '3.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commissions`
--

INSERT INTO `commissions` (`id`, `order_id`, `buyer_commission`, `farmer_commission`, `total_commission`, `buyer_rate`, `farmer_rate`, `created_at`) VALUES
(1, 1, 127.50, 127.50, 255.00, 3.00, 3.00, '2026-05-15 10:01:10'),
(2, 2, 67.50, 67.50, 135.00, 3.00, 3.00, '2026-05-15 10:01:10'),
(3, 3, 90.00, 90.00, 180.00, 3.00, 3.00, '2026-05-15 10:01:10'),
(4, 4, 52.50, 52.50, 105.00, 3.00, 3.00, '2026-05-15 10:01:10'),
(5, 5, 54.00, 54.00, 108.00, 3.00, 3.00, '2026-05-15 10:01:10'),
(6, 6, 2.55, 2.55, 5.10, 3.00, 3.00, '2026-05-15 21:05:55'),
(7, 7, 6.00, 6.00, 12.00, 3.00, 3.00, '2026-05-15 21:13:21'),
(8, 8, 63.75, 63.75, 127.50, 3.00, 3.00, '2026-05-15 21:54:29'),
(9, 9, 6.00, 6.00, 12.00, 3.00, 3.00, '2026-05-26 18:28:32'),
(10, 10, 25.50, 25.50, 51.00, 3.00, 3.00, '2026-05-26 18:28:36'),
(11, 11, 30.00, 30.00, 60.00, 3.00, 3.00, '2026-05-29 10:53:14'),
(12, 12, 6.00, 6.00, 12.00, 3.00, 3.00, '2026-05-29 10:58:24'),
(13, 13, 6.00, 6.00, 12.00, 3.00, 3.00, '2026-05-29 11:10:11'),
(14, 14, 25.50, 25.50, 51.00, 3.00, 3.00, '2026-05-29 11:14:17'),
(15, 15, 6.00, 6.00, 12.00, 3.00, 3.00, '2026-05-29 11:18:45'),
(16, 16, 39.00, 39.00, 78.00, 3.00, 3.00, '2026-05-29 19:07:08'),
(17, 17, 18.00, 18.00, 36.00, 3.00, 3.00, '2026-05-29 19:07:12'),
(18, 18, 45.00, 45.00, 90.00, 3.00, 3.00, '2026-05-30 09:33:32'),
(19, 19, 30.00, 30.00, 60.00, 3.00, 3.00, '2026-05-30 19:36:09'),
(20, 20, 60.00, 60.00, 120.00, 3.00, 3.00, '2026-05-31 11:25:55'),
(21, 21, 30.00, 30.00, 60.00, 3.00, 3.00, '2026-05-31 12:02:59'),
(22, 22, 12.00, 12.00, 24.00, 3.00, 3.00, '2026-06-01 14:34:41'),
(23, 23, 2.40, 2.40, 4.80, 3.00, 3.00, '2026-06-04 09:12:36'),
(24, 24, 7.20, 7.20, 14.40, 3.00, 3.00, '2026-06-05 08:34:05'),
(25, 25, 3.60, 3.60, 7.20, 3.00, 3.00, '2026-06-05 08:34:10'),
(26, 26, 30.00, 30.00, 60.00, 3.00, 3.00, '2026-06-05 08:34:14'),
(27, 27, 9.00, 9.00, 18.00, 3.00, 3.00, '2026-06-05 09:05:22'),
(28, 28, 60.00, 60.00, 120.00, 3.00, 3.00, '2026-06-05 09:34:01'),
(29, 29, 9.00, 9.00, 18.00, 3.00, 3.00, '2026-06-05 09:34:06'),
(30, 30, 2.40, 2.40, 4.80, 3.00, 3.00, '2026-06-05 09:34:10');

-- --------------------------------------------------------

--
-- Table structure for table `daily_prices`
--

DROP TABLE IF EXISTS `daily_prices`;
CREATE TABLE IF NOT EXISTS `daily_prices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `commodity_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'kg',
  `price_date` date NOT NULL,
  `uploaded_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `uploaded_by` (`uploaded_by`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `daily_prices`
--

INSERT INTO `daily_prices` (`id`, `commodity_name`, `category_id`, `price`, `unit`, `price_date`, `uploaded_by`, `created_at`) VALUES
(1, 'Teff (White)', 1, 85.00, 'kg', '2026-05-15', 2, '2026-06-01 18:29:31'),
(2, 'Teff (Red)', 1, 70.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(3, 'Wheat', 1, 60.00, 'kg', '2026-06-01', 2, '2026-06-01 09:49:39'),
(4, 'Barley', 1, 48.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(5, 'Chickpea', 4, 75.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(6, 'Tomato', 2, 40.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(7, 'Onion', 2, 35.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(8, 'Honey', 8, 350.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(9, 'fxghgv', 1, 200.00, 'kg', '2026-05-15', 2, '2026-06-01 09:49:39'),
(10, 'mango', 3, 100.00, 'kg', '2026-05-30', 2, '2026-06-01 09:49:39'),
(11, 'teff', 1, 120.00, 'kg', '2026-06-04', 2, '2026-06-01 00:22:56'),
(12, 'Teff (White)', 1, 110.00, 'kg', '2026-06-01', 2, '2026-06-01 18:24:30'),
(13, 'aewr', 3, 50.00, 'kg', '2026-06-01', 2, '2026-06-01 18:58:58'),
(14, 'meat', 7, 300.00, 'kg', '2026-06-04', 2, '2026-06-04 08:18:12'),
(15, 'fish', 7, 250.00, 'piece', '2026-06-04', 2, '2026-06-04 08:19:24');

-- --------------------------------------------------------

--
-- Table structure for table `farmer_details`
--

DROP TABLE IF EXISTS `farmer_details`;
CREATE TABLE IF NOT EXISTS `farmer_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `national_id_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `farm_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kebele` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `woreda` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_types` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `verified_by` int DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `verified_by` (`verified_by`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farmer_details`
--

INSERT INTO `farmer_details` (`id`, `user_id`, `national_id_image`, `farm_location`, `kebele`, `woreda`, `product_types`, `verification_status`, `verified_by`, `verified_at`, `verification_notes`, `created_at`) VALUES
(1, 3, NULL, 'Azezo area', 'Kebele 05', 'Central Gondar', 'Teff, Wheat', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(2, 4, NULL, 'Maksegnit', 'Kebele 08', 'Central Gondar', 'Barley, Chickpea', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(3, 5, NULL, 'Gondar Zuria', 'Kebele 12', 'Central Gondar', 'Maize, Sorghum', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(4, 6, NULL, 'Debark', 'Kebele 03', 'North Gondar', 'Wheat, Barley', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(5, 7, NULL, 'Lay Armachiho', 'Kebele 07', 'West Gondar', 'Sesame, Soybean', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(6, 8, NULL, 'Dembia', 'Kebele 11', 'Central Gondar', 'Teff, Lentils', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(7, 9, NULL, 'Wegera', 'Kebele 02', 'Central Gondar', 'Potato, Onion', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(8, 10, NULL, 'Alefa', 'Kebele 09', 'West Gondar', 'Honey, Pepper', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(9, 11, NULL, 'Takusa', 'Kebele 06', 'Central Gondar', 'Rice, Niger seed', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(10, 12, NULL, 'Chilga', 'Kebele 04', 'Central Gondar', 'Tomato, Pepper', 'approved', 2, '2026-05-15 13:01:10', NULL, '2026-05-15 10:01:10'),
(12, 26, 'gams_6a196968141191.99656865.png', '', '05', 'hamusit', 'Teff', 'approved', 2, '2026-05-29 13:28:05', 'you can sell you product now congradulation', '2026-05-29 10:24:40'),
(13, 28, 'gams_6a1aac67bdee15.79027720.jpg', '', 'azezo', 'gondar', 'teff', 'approved', 2, '2026-05-30 12:24:30', '', '2026-05-30 09:22:47'),
(14, 29, 'gams_6a213d8902dff5.47697196.png', '', '02', 'tkldngay', 'milk', 'approved', 2, '2026-06-04 11:59:21', '', '2026-06-04 08:55:37'),
(15, 31, 'gams_6a21d86e7aadd5.90642909.png', 'gamot', '09', 'gamot', 'barley', 'pending', NULL, NULL, NULL, '2026-06-04 19:56:30');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'info',
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 'Order Received', 'You received order #ORD-10000001 for 50kg Teff.', 'order', '/farmer/orders', 0, '2026-05-15 10:01:10'),
(2, 4, 'Order Received', 'You received order #ORD-10000002 for 30kg Chickpea.', 'order', '/farmer/orders', 0, '2026-05-15 10:01:10'),
(3, 13, 'Order Completed', 'Your order #ORD-10000001 has been delivered.', 'success', '/buyer/orders', 1, '2026-05-15 10:01:10'),
(4, 14, 'Order Completed', 'Your order #ORD-10000002 has been delivered.', 'success', '/buyer/orders', 0, '2026-05-15 10:01:10'),
(5, 2, 'Commission Earned', 'Total commission of 783.00 ETB from 5 orders.', 'info', '/staff/commission', 1, '2026-05-15 10:01:10'),
(6, 3, 'New Order!', 'Order #ORD-981A770B received.', 'order', '/farmer/orders', 0, '2026-05-15 21:05:55'),
(7, 12, 'New Order!', 'Order #ORD-DE148F3A received.', 'order', '/farmer/orders', 0, '2026-05-15 21:13:21'),
(8, 3, 'New Order!', 'Order #ORD-5604C39E received.', 'order', '/farmer/orders', 1, '2026-05-15 21:54:29'),
(9, 23, 'Order Confirmed', 'Order #ORD-5604C39E confirmed.', 'success', '/buyer/orders', 1, '2026-05-15 21:58:51'),
(10, 23, 'Order Delivered', 'Order #ORD-5604C39E delivered.', 'info', '/buyer/orders', 0, '2026-05-15 21:59:11'),
(11, 3, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-5604C39E.', 'success', NULL, 0, '2026-05-15 21:59:50'),
(12, 1, 'New Order!', 'Order #ORD-56C81DE4 received.', 'order', '/farmer/orders', 1, '2026-05-26 18:28:32'),
(13, 3, 'New Order!', 'Order #ORD-47304F7C received.', 'order', '/farmer/orders', 0, '2026-05-26 18:28:36'),
(14, 2, 'New Farmer Registration', 'yab gzachew has registered and needs verification.', 'warning', '/staff/verify-farmers', 1, '2026-05-29 10:13:34'),
(15, 2, 'New Farmer Registration', 'yab gzachew has registered and needs verification.', 'warning', '/staff/verify-farmers', 1, '2026-05-29 10:24:44'),
(16, 26, 'Account Approved', 'Your farmer account has been approved!', 'success', '/farmer/dashboard', 1, '2026-05-29 10:28:09'),
(17, 26, 'New Order!', 'Order #ORD-35D143A6 received.', 'order', '/farmer/orders', 0, '2026-05-29 10:53:14'),
(18, 13, 'Order Confirmed', 'Order #ORD-35D143A6 confirmed.', 'success', '/buyer/orders', 0, '2026-05-29 10:54:33'),
(19, 13, 'Order Delivered', 'Order #ORD-35D143A6 delivered.', 'info', '/buyer/orders', 0, '2026-05-29 10:55:02'),
(20, 26, 'New Order!', 'Order #ORD-4F45B536 received.', 'order', '/farmer/orders', 0, '2026-05-29 10:58:24'),
(21, 12, 'New Order!', 'Order #ORD-ABA97E70 received.', 'order', '/farmer/orders', 0, '2026-05-29 11:10:11'),
(22, 3, 'New Order!', 'Order #ORD-E68F4602 received.', 'order', '/farmer/orders', 0, '2026-05-29 11:14:17'),
(23, 26, 'New Order!', 'Order #ORD-84469D23 received.', 'order', '/farmer/orders', 0, '2026-05-29 11:18:45'),
(24, 2, 'Refund Request', 'Refund requested for Order #ORD-84469D23.', 'warning', '/staff/issues?tab=refunds', 1, '2026-05-29 11:28:23'),
(25, 13, 'Refund Approved', 'Your refund of 206.00 ETB for Order #ORD-84469D23 has been approved.', 'success', '/buyer/orders', 0, '2026-05-29 11:29:03'),
(26, 7, 'New Order!', 'Order #ORD-D07C8CB5 received.', 'order', '/farmer/orders', 0, '2026-05-29 19:07:08'),
(27, 1, 'New Order!', 'Order #ORD-2ECE5F36 received.', 'order', '/farmer/orders', 0, '2026-05-29 19:07:12'),
(28, 26, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-35D143A6.', 'success', NULL, 0, '2026-05-29 19:07:38'),
(29, 2, 'New Farmer Registration', 'esubalew alemu has registered and needs verification.', 'warning', '/staff/verify-farmers', 1, '2026-05-30 09:22:52'),
(30, 28, 'Account Approved', 'Your farmer account has been approved!', 'success', '/farmer/dashboard', 0, '2026-05-30 09:24:38'),
(31, 28, 'New Order!', 'Order #ORD-4534FAEE received.', 'order', '/farmer/orders', 0, '2026-05-30 09:33:32'),
(32, 27, 'Order Confirmed', 'Order #ORD-4534FAEE confirmed.', 'success', '/buyer/orders', 1, '2026-05-30 09:37:35'),
(33, 27, 'Order Delivered', 'Order #ORD-4534FAEE delivered.', 'info', '/buyer/orders', 0, '2026-05-30 09:38:07'),
(34, 28, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-4534FAEE.', 'success', NULL, 0, '2026-05-30 09:39:50'),
(35, 28, 'New Order!', 'Order #ORD-F4CB4229 received.', 'order', '/farmer/orders', 0, '2026-05-30 19:36:09'),
(36, 28, 'New Order!', 'Order #ORD-C70FE109 received.', 'order', '/farmer/orders', 0, '2026-05-31 11:25:55'),
(37, 13, 'Order Confirmed', 'Order #ORD-C70FE109 confirmed.', 'success', '/buyer/orders', 0, '2026-05-31 11:27:35'),
(38, 28, 'New Order!', 'Order #ORD-A1DFDE25 received.', 'order', '/farmer/orders', 0, '2026-05-31 12:02:59'),
(39, 13, 'Order Confirmed', 'Order #ORD-A1DFDE25 confirmed.', 'success', '/buyer/orders', 0, '2026-05-31 12:04:19'),
(40, 13, 'Order Ready', 'Your order #ORD-A1DFDE25 is ready for pickup.', 'info', '/buyer/orders', 0, '2026-05-31 12:04:31'),
(41, 28, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-A1DFDE25.', 'success', NULL, 0, '2026-05-31 12:05:13'),
(42, 11, 'New Order!', 'Order #ORD-576329C0 received.', 'order', '/farmer/orders', 0, '2026-06-01 14:34:41'),
(43, 13, 'Order Confirmed', 'Order #ORD-576329C0 confirmed.', 'success', '/buyer/orders', 0, '2026-06-01 14:36:24'),
(44, 13, 'Order Delivered', 'Your order #ORD-576329C0 has been delivered by GAMS. Please confirm receipt.', 'info', '/buyer/orders', 0, '2026-06-01 15:04:44'),
(45, 11, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-576329C0.', 'success', NULL, 0, '2026-06-01 15:05:29'),
(46, 13, 'Order Confirmed', 'Order #ORD-E68F4602 confirmed.', 'success', '/buyer/orders', 0, '2026-06-04 08:35:01'),
(47, 13, 'Order Ready', 'Your order #ORD-E68F4602 is ready for pickup.', 'info', '/buyer/orders', 0, '2026-06-04 08:35:18'),
(48, 2, 'New Farmer Registration', 'atsedemariam nigussie has registered and needs verification.', 'warning', '/staff/verify-farmers', 0, '2026-06-04 08:55:41'),
(49, 29, 'Account Approved', 'Your farmer account has been approved!', 'success', '/farmer/dashboard', 0, '2026-06-04 08:59:21'),
(50, 29, 'Account Approved', 'Your farmer account has been approved!', 'success', '/farmer/dashboard', 0, '2026-06-04 08:59:26'),
(51, 29, 'New Order!', 'Order #ORD-B7D57122 received.', 'order', '/farmer/orders', 0, '2026-06-04 09:12:36'),
(52, 30, 'Order Confirmed', 'Order #ORD-B7D57122 confirmed.', 'success', '/buyer/orders', 0, '2026-06-04 09:13:48'),
(53, 30, 'Order Ready', 'Your order #ORD-B7D57122 is ready for pickup.', 'info', '/buyer/orders', 0, '2026-06-04 09:14:13'),
(54, 29, 'New Order!', 'Order #ORD-5A647D9E received.', 'order', '/farmer/orders', 0, '2026-06-05 08:34:05'),
(55, 3, 'New Order!', 'Order #ORD-223997B4 received.', 'order', '/farmer/orders', 0, '2026-06-05 08:34:10'),
(56, 28, 'New Order!', 'Order #ORD-280CA037 received.', 'order', '/farmer/orders', 0, '2026-06-05 08:34:14'),
(57, 30, 'Order Confirmed', 'Order #ORD-5A647D9E confirmed.', 'success', '/buyer/orders', 0, '2026-06-05 08:35:55'),
(58, 30, 'Order Delivered', 'Your order #ORD-5A647D9E has been delivered by GAMS. Please confirm receipt.', 'info', '/buyer/orders', 0, '2026-06-05 08:37:05'),
(59, 29, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-5A647D9E.', 'success', NULL, 0, '2026-06-05 08:37:52'),
(60, 30, 'Order Confirmed', 'Order #ORD-280CA037 confirmed.', 'success', '/buyer/orders', 0, '2026-06-05 08:38:55'),
(61, 30, 'Order Delivered', 'Your order #ORD-280CA037 has been delivered by GAMS. Please confirm receipt.', 'info', '/buyer/orders', 0, '2026-06-05 08:39:48'),
(62, 28, 'Receipt Confirmed', 'Buyer confirmed receipt for #ORD-280CA037.', 'success', NULL, 0, '2026-06-05 08:40:21'),
(63, 2, 'Refund Request', 'Refund requested for Order #ORD-223997B4.', 'warning', '/staff/issues?tab=refunds', 0, '2026-06-05 08:55:23'),
(64, 30, 'Refund Approved', 'Your refund of 136.67 ETB for Order #ORD-223997B4 has been approved.', 'success', '/buyer/orders', 0, '2026-06-05 08:56:33'),
(65, 29, 'New Order!', 'Order #ORD-D35F9D15 received.', 'order', '/farmer/orders', 0, '2026-06-05 09:05:22'),
(66, 30, 'Order Confirmed', 'Order #ORD-D35F9D15 confirmed.', 'success', '/buyer/orders', 0, '2026-06-05 09:06:18'),
(67, 30, 'Order Ready', 'Your order #ORD-D35F9D15 is ready for pickup.', 'info', '/buyer/orders', 0, '2026-06-05 09:09:47'),
(68, 28, 'New Order!', 'Order #ORD-9E2673CB received.', 'order', '/farmer/orders', 0, '2026-06-05 09:34:01'),
(69, 29, 'New Order!', 'Order #ORD-1CBD8DBC received.', 'order', '/farmer/orders', 0, '2026-06-05 09:34:06'),
(70, 29, 'New Order!', 'Order #ORD-499C40A2 received.', 'order', '/farmer/orders', 0, '2026-06-05 09:34:10');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_id` int NOT NULL,
  `farmer_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` decimal(12,2) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `buyer_commission` decimal(12,2) DEFAULT '0.00',
  `farmer_commission` decimal(12,2) DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL,
  `farmer_net` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','delivered','received','cancelled','disputed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `confirmed_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `shipping_fee` decimal(12,2) DEFAULT '0.00',
  `delivery_method` enum('self_pickup','platform_delivery','farmer_delivery') COLLATE utf8mb4_unicode_ci DEFAULT 'self_pickup',
  `shipping_zone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buyer_lat` decimal(10,7) DEFAULT NULL,
  `buyer_lng` decimal(10,7) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `buyer_id` (`buyer_id`),
  KEY `farmer_id` (`farmer_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `buyer_id`, `farmer_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `buyer_commission`, `farmer_commission`, `total_amount`, `farmer_net`, `status`, `delivery_address`, `confirmed_at`, `delivered_at`, `received_at`, `cancelled_at`, `created_at`, `updated_at`, `shipping_fee`, `delivery_method`, `shipping_zone`, `buyer_lat`, `buyer_lng`) VALUES
(1, 'ORD-10000001', 13, 3, 1, 50.00, 85.00, 4250.00, 127.50, 127.50, 4377.50, 4122.50, 'received', NULL, '2026-05-15 13:01:10', '2026-05-15 13:01:10', '2026-05-15 13:01:10', NULL, '2026-05-10 10:01:10', '2026-05-15 10:01:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(2, 'ORD-10000002', 14, 4, 4, 30.00, 75.00, 2250.00, 67.50, 67.50, 2317.50, 2182.50, 'received', NULL, '2026-05-15 13:01:10', '2026-05-15 13:01:10', '2026-05-15 13:01:10', NULL, '2026-05-11 10:01:10', '2026-05-15 10:01:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(3, 'ORD-10000003', 15, 5, 5, 100.00, 30.00, 3000.00, 90.00, 90.00, 3090.00, 2910.00, 'received', NULL, '2026-05-15 13:01:10', '2026-05-15 13:01:10', '2026-05-15 13:01:10', NULL, '2026-05-12 10:01:10', '2026-05-15 10:01:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(4, 'ORD-10000004', 16, 10, 15, 5.00, 350.00, 1750.00, 52.50, 52.50, 1802.50, 1697.50, 'received', NULL, '2026-05-15 13:01:10', '2026-05-15 13:01:10', '2026-05-15 13:01:10', NULL, '2026-05-13 10:01:10', '2026-05-15 10:01:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(5, 'ORD-10000005', 17, 8, 12, 20.00, 90.00, 1800.00, 54.00, 54.00, 1854.00, 1746.00, 'received', NULL, '2026-05-15 13:01:10', '2026-05-15 13:01:10', '2026-05-15 13:01:10', NULL, '2026-05-14 10:01:10', '2026-05-15 10:01:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(6, 'ORD-981A770B', 13, 3, 1, 1.00, 85.00, 85.00, 2.55, 2.55, 87.55, 82.45, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-15 21:05:55', '2026-05-15 21:05:55', 0.00, 'self_pickup', NULL, NULL, NULL),
(7, 'ORD-DE148F3A', 13, 12, 19, 5.00, 40.00, 200.00, 6.00, 6.00, 206.00, 194.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-15 21:13:21', '2026-05-15 21:13:21', 0.00, 'self_pickup', NULL, NULL, NULL),
(8, 'ORD-5604C39E', 23, 3, 1, 25.00, 85.00, 2125.00, 63.75, 63.75, 2188.75, 2061.25, 'received', NULL, '2026-05-16 00:58:48', '2026-05-16 00:59:07', '2026-05-16 00:59:50', NULL, '2026-05-15 21:54:29', '2026-05-15 21:59:50', 0.00, 'self_pickup', NULL, NULL, NULL),
(9, 'ORD-56C81DE4', 13, 1, 21, 2.00, 100.00, 200.00, 6.00, 6.00, 206.00, 194.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-26 18:28:32', '2026-05-26 18:28:32', 0.00, 'self_pickup', NULL, NULL, NULL),
(10, 'ORD-47304F7C', 13, 3, 1, 10.00, 85.00, 850.00, 25.50, 25.50, 875.50, 824.50, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-26 18:28:36', '2026-05-26 18:28:36', 0.00, 'self_pickup', NULL, NULL, NULL),
(11, 'ORD-35D143A6', 13, 26, 22, 5.00, 200.00, 1000.00, 30.00, 30.00, 1030.00, 970.00, 'received', NULL, '2026-05-29 13:54:28', '2026-05-29 13:54:54', '2026-05-29 22:07:38', NULL, '2026-05-29 10:53:14', '2026-05-29 19:07:38', 0.00, 'self_pickup', NULL, NULL, NULL),
(12, 'ORD-4F45B536', 13, 26, 22, 1.00, 200.00, 200.00, 6.00, 6.00, 206.00, 194.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-29 10:58:24', '2026-05-29 10:58:24', 0.00, 'self_pickup', NULL, NULL, NULL),
(13, 'ORD-ABA97E70', 13, 12, 19, 5.00, 40.00, 200.00, 6.00, 6.00, 206.00, 194.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-05-29 11:10:11', '2026-05-29 11:10:11', 0.00, 'self_pickup', NULL, NULL, NULL),
(14, 'ORD-E68F4602', 13, 3, 1, 10.00, 85.00, 850.00, 25.50, 25.50, 875.50, 824.50, 'delivered', NULL, '2026-06-04 11:34:56', '2026-06-04 11:35:10', NULL, NULL, '2026-05-29 11:14:17', '2026-06-04 08:35:10', 0.00, 'self_pickup', NULL, NULL, NULL),
(15, 'ORD-84469D23', 13, 26, 22, 1.00, 200.00, 200.00, 6.00, 6.00, 206.00, 194.00, 'cancelled', NULL, NULL, NULL, NULL, '2026-05-29 14:29:03', '2026-05-29 11:18:45', '2026-05-29 11:29:03', 0.00, 'self_pickup', NULL, NULL, NULL),
(16, 'ORD-D07C8CB5', 13, 7, 10, 20.00, 65.00, 1300.00, 39.00, 39.00, 1364.00, 1261.00, 'pending', 'arada kebele 04', NULL, NULL, NULL, NULL, '2026-05-29 19:07:08', '2026-05-29 19:07:08', 25.00, 'platform_delivery', 'Gondar City', NULL, NULL),
(17, 'ORD-2ECE5F36', 13, 1, 21, 6.00, 100.00, 600.00, 18.00, 18.00, 643.00, 582.00, 'pending', 'arada kebele 04', NULL, NULL, NULL, NULL, '2026-05-29 19:07:12', '2026-05-29 19:07:12', 25.00, 'platform_delivery', 'Gondar City', NULL, NULL),
(18, 'ORD-4534FAEE', 27, 28, 23, 15.00, 100.00, 1500.00, 45.00, 45.00, 1595.00, 1455.00, 'received', 'piyassa', '2026-05-30 12:37:30', '2026-05-30 12:38:02', '2026-05-30 12:39:50', NULL, '2026-05-30 09:33:32', '2026-05-30 09:39:50', 50.00, 'platform_delivery', 'Gondar City', 12.5882149, 37.4417967),
(19, 'ORD-F4CB4229', 13, 28, 23, 10.00, 100.00, 1000.00, 30.00, 30.00, 1030.00, 970.00, 'pending', 'piyassa, gondar', NULL, NULL, NULL, NULL, '2026-05-30 19:36:09', '2026-06-01 14:54:12', 0.00, 'platform_delivery', NULL, NULL, NULL),
(20, 'ORD-C70FE109', 13, 28, 23, 20.00, 100.00, 2000.00, 60.00, 60.00, 2410.00, 1940.00, 'confirmed', 'debark,05', '2026-05-31 14:27:30', NULL, NULL, NULL, '2026-05-31 11:25:55', '2026-05-31 11:27:30', 350.00, 'platform_delivery', 'Far Woredas', 7.2100000, 38.6100000),
(21, 'ORD-A1DFDE25', 13, 28, 23, 10.00, 100.00, 1000.00, 30.00, 30.00, 1030.00, 970.00, 'received', NULL, '2026-05-31 15:04:14', '2026-05-31 15:04:25', '2026-05-31 15:05:13', NULL, '2026-05-31 12:02:59', '2026-05-31 12:05:13', 0.00, 'self_pickup', NULL, NULL, NULL),
(22, 'ORD-576329C0', 13, 11, 18, 5.00, 80.00, 400.00, 12.00, 12.00, 762.00, 388.00, 'received', 'metema, 09', '2026-06-01 17:36:13', '2026-06-01 18:04:40', '2026-06-01 18:05:29', NULL, '2026-06-01 14:34:41', '2026-06-01 15:05:29', 350.00, 'platform_delivery', 'Far Woredas', NULL, NULL),
(23, 'ORD-B7D57122', 30, 29, 25, 1.00, 80.00, 80.00, 2.40, 2.40, 82.40, 77.60, 'delivered', NULL, '2026-06-04 12:13:42', '2026-06-04 12:14:05', NULL, NULL, '2026-06-04 09:12:36', '2026-06-04 09:14:05', 0.00, 'self_pickup', NULL, NULL, NULL),
(24, 'ORD-5A647D9E', 30, 29, 25, 3.00, 80.00, 240.00, 7.20, 7.20, 263.87, 232.80, 'received', 'piasa', '2026-06-05 11:35:51', '2026-06-05 11:37:01', '2026-06-05 11:37:52', NULL, '2026-06-05 08:34:05', '2026-06-05 08:37:52', 16.67, 'platform_delivery', 'Gondar City', NULL, NULL),
(25, 'ORD-223997B4', 30, 3, 24, 1.00, 120.00, 120.00, 3.60, 3.60, 140.27, 116.40, 'cancelled', 'piasa', NULL, NULL, NULL, '2026-06-05 11:56:33', '2026-06-05 08:34:10', '2026-06-05 08:56:33', 16.67, 'platform_delivery', 'Gondar City', NULL, NULL),
(26, 'ORD-280CA037', 30, 28, 23, 10.00, 100.00, 1000.00, 30.00, 30.00, 1046.67, 970.00, 'received', 'piasa', '2026-06-05 11:38:39', '2026-06-05 11:39:43', '2026-06-05 11:40:21', NULL, '2026-06-05 08:34:14', '2026-06-05 08:40:21', 16.67, 'platform_delivery', 'Gondar City', NULL, NULL),
(27, 'ORD-D35F9D15', 30, 29, 26, 1.00, 300.00, 300.00, 9.00, 9.00, 309.00, 291.00, 'delivered', NULL, '2026-06-05 12:06:13', '2026-06-05 12:09:43', NULL, NULL, '2026-06-05 09:05:22', '2026-06-05 09:09:43', 0.00, 'self_pickup', NULL, NULL, NULL),
(28, 'ORD-9E2673CB', 30, 28, 23, 20.00, 100.00, 2000.00, 60.00, 60.00, 2060.00, 1940.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-06-05 09:34:01', '2026-06-05 09:34:01', 0.00, 'self_pickup', NULL, NULL, NULL),
(29, 'ORD-1CBD8DBC', 30, 29, 26, 1.00, 300.00, 300.00, 9.00, 9.00, 309.00, 291.00, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-06-05 09:34:06', '2026-06-05 09:34:06', 0.00, 'self_pickup', NULL, NULL, NULL),
(30, 'ORD-499C40A2', 30, 29, 25, 1.00, 80.00, 80.00, 2.40, 2.40, 82.40, 77.60, 'pending', NULL, NULL, NULL, NULL, NULL, '2026-06-05 09:34:10', '2026-06-05 09:34:10', 0.00, 'self_pickup', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

DROP TABLE IF EXISTS `otp_codes`;
CREATE TABLE IF NOT EXISTS `otp_codes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` enum('registration','password_reset','verification') COLLATE utf8mb4_unicode_ci DEFAULT 'registration',
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `email`, `code`, `purpose`, `expires_at`, `used_at`, `created_at`) VALUES
(3, 'berhaneabel53@gmail.com', '921020', 'registration', '2026-05-29 13:23:30', NULL, '2026-05-29 10:13:30'),
(4, 'eregud42@gmail.com', '549652', 'registration', '2026-05-29 13:34:40', '2026-05-29 13:25:45', '2026-05-29 10:24:40'),
(5, 'belgawnetsanet10@gmail.com', '277468', 'registration', '2026-05-30 12:30:05', '2026-05-30 12:21:16', '2026-05-30 09:20:05'),
(6, 'esubalewalemnew03@gmail.com', '457567', 'registration', '2026-05-30 12:32:47', '2026-05-30 12:23:28', '2026-05-30 09:22:47'),
(7, 'atsedemariamnigussie@gmail.com', '145061', 'registration', '2026-06-04 12:05:37', '2026-06-04 11:57:46', '2026-06-04 08:55:37'),
(8, 'etsegenetfeleke387@gmail.com', '370218', 'registration', '2026-06-04 12:19:56', NULL, '2026-06-04 09:09:56');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `farmer_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `quantity` decimal(12,2) DEFAULT '0.00',
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'kg',
  `price` decimal(12,2) NOT NULL,
  `min_order` decimal(12,2) DEFAULT '1.00',
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_organic` tinyint(1) DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive','sold_out') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `views_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `sold_count` int DEFAULT '24',
  `rating` decimal(3,1) DEFAULT '4.8',
  `reviews_count` int DEFAULT '12',
  `is_group_buy` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `farmer_id` (`farmer_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `farmer_id`, `category_id`, `name`, `description`, `quantity`, `unit`, `price`, `min_order`, `location`, `is_organic`, `image`, `status`, `views_count`, `created_at`, `updated_at`, `sold_count`, `rating`, `reviews_count`, `is_group_buy`) VALUES
(1, 3, 1, 'Premium White Teff', 'High-quality white teff, clean and sorted.', 404.00, 'kg', 85.00, 10.00, 'Azezo', 1, NULL, 'active', 2, '2026-05-15 10:01:10', '2026-05-29 11:14:17', 367, 4.1, 20, 1),
(2, 3, 1, 'Red Wheat Grain', 'Locally grown red wheat for bread and injera.', 800.00, 'kg', 55.00, 25.00, 'Azezo', 0, NULL, 'active', 1, '2026-05-15 10:01:10', '2026-05-15 15:18:24', 94, 4.1, 45, 1),
(3, 4, 1, 'Highland Barley', 'Premium barley from Maksegnit highlands.', 600.00, 'kg', 48.00, 20.00, 'Maksegnit', 0, NULL, 'active', 1, '2026-05-15 10:01:10', '2026-05-29 19:57:13', 259, 4.0, 94, 1),
(4, 4, 4, 'Organic Chickpea', 'Chemical-free chickpeas, rich in protein.', 270.00, 'kg', 75.00, 10.00, 'Maksegnit', 1, NULL, 'active', 1, '2026-05-15 10:01:10', '2026-05-15 13:31:43', 124, 4.2, 76, 1),
(5, 5, 1, 'Yellow Maize', 'Sun-dried maize, animal feed grade.', 900.00, 'kg', 30.00, 50.00, 'Gondar Zuria', 0, NULL, 'active', 1, '2026-05-15 10:01:10', '2026-05-15 15:18:31', 370, 4.2, 28, 1),
(6, 5, 1, 'White Sorghum', 'Clean sorghum grain for local beer and food.', 400.00, 'kg', 35.00, 20.00, 'Gondar Zuria', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 185, 4.8, 26, 1),
(7, 6, 1, 'Durum Wheat', 'Bread wheat from Debark highlands.', 700.00, 'kg', 60.00, 25.00, 'Debark', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 258, 4.6, 85, 1),
(8, 6, 1, 'Black Barley', 'Traditional highland barley variety.', 350.00, 'kg', 52.00, 15.00, 'Debark', 1, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 531, 4.6, 99, 1),
(9, 7, 5, 'White Sesame', 'Export-quality white sesame seeds.', 200.00, 'kg', 120.00, 10.00, 'Lay Armachiho', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 457, 4.4, 56, 1),
(10, 7, 4, 'Soybean', 'High-protein soybean for processing.', 480.00, 'kg', 65.00, 20.00, 'Lay Armachiho', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-29 19:07:08', 158, 4.5, 101, 1),
(11, 8, 1, 'Mixed Teff', 'Red and white teff blend.', 450.00, 'kg', 72.00, 15.00, 'Dembia', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 107, 4.8, 87, 1),
(12, 8, 4, 'Red Lentils', 'Small red lentils, fast cooking.', 230.00, 'kg', 90.00, 5.00, 'Dembia', 1, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 243, 4.6, 104, 1),
(13, 9, 2, 'Fresh Potatoes', 'Freshly harvested potatoes.', 800.00, 'kg', 25.00, 20.00, 'Wegera', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 474, 4.4, 64, 1),
(14, 9, 2, 'Red Onions', 'Large red onions, well cured.', 600.00, 'kg', 35.00, 10.00, 'Wegera', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 277, 4.6, 97, 1),
(15, 10, 8, 'Pure Forest Honey', 'Raw unprocessed honey from Alefa.', 45.00, 'kg', 350.00, 1.00, 'Alefa', 1, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 266, 4.5, 50, 1),
(16, 10, 6, 'Ground Berbere', 'Traditional berbere spice blend.', 80.00, 'kg', 250.00, 1.00, 'Alefa', 0, NULL, 'active', 3, '2026-05-15 10:01:10', '2026-05-31 11:13:13', 255, 4.8, 103, 1),
(17, 11, 1, 'Upland Rice', 'Locally grown paddy rice.', 300.00, 'kg', 45.00, 20.00, 'Takusa', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-15 12:42:59', 137, 4.1, 92, 1),
(18, 11, 5, 'Niger Seed', 'Black niger seed for oil extraction.', 145.00, 'kg', 80.00, 5.00, 'Takusa', 0, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-06-01 14:34:41', 512, 4.1, 84, 1),
(19, 12, 2, 'Fresh Tomatoes', 'Vine-ripened tomatoes.', 190.00, 'kg', 40.00, 5.00, 'Chilga', 1, NULL, 'active', 0, '2026-05-15 10:01:10', '2026-05-29 11:10:11', 272, 4.9, 31, 1),
(20, 12, 6, 'Hot Green Pepper', 'Fresh green chili peppers.', 100.00, 'kg', 60.00, 3.00, 'Chilga', 0, NULL, 'active', 1, '2026-05-15 10:01:10', '2026-05-31 11:12:22', 238, 4.2, 17, 1),
(21, 1, NULL, 'Test', 'Desc', 2.00, 'kg', 100.00, 1.00, 'loc', 1, NULL, 'active', 0, '2026-05-15 20:29:15', '2026-05-29 19:07:12', 32, 4.8, 12, 1),
(22, 26, 7, 'milk', 'very good quality milk', 43.00, 'liter', 200.00, 1.00, 'hamusit', 1, 'gams_6a196c2ae1ad00.21031925.png', 'active', 3, '2026-05-29 10:36:26', '2026-05-30 09:18:19', 31, 4.8, 12, 1),
(23, 28, 1, 'teff', 'quality teff organic', 170.00, 'kg', 100.00, 10.00, 'gondar, azezo', 1, 'gams_6a1aad80a6a1b0.03434932.png', 'active', 1, '2026-05-30 09:27:28', '2026-06-05 09:34:01', 109, 4.8, 12, 1),
(24, 3, NULL, 'teff', '', 149.00, 'kg', 120.00, 1.00, '', 1, NULL, 'active', 0, '2026-06-04 08:01:07', '2026-06-05 08:34:10', 25, 4.8, 12, 1),
(25, 29, 7, 'milk', '', 4.99, 'liter', 80.00, 1.00, 'tkldngay', 0, NULL, 'active', 0, '2026-06-04 09:05:39', '2026-06-05 09:34:10', 29, 4.8, 12, 1),
(26, 29, 3, 'orange', '', 48.00, 'kg', 300.00, 1.00, 'tkldngay', 1, 'gams_6a2290a0488c07.51177116.png', 'active', 0, '2026-06-05 09:02:24', '2026-06-05 09:34:06', 26, 4.8, 12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `refund_requests`
--

DROP TABLE IF EXISTS `refund_requests`;
CREATE TABLE IF NOT EXISTS `refund_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `buyer_id` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `processed_by` int DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `buyer_id` (`buyer_id`),
  KEY `processed_by` (`processed_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `refund_requests`
--

INSERT INTO `refund_requests` (`id`, `order_id`, `buyer_id`, `reason`, `amount`, `status`, `admin_notes`, `processed_by`, `processed_at`, `created_at`) VALUES
(1, 15, 13, 'i dont want the product', 206.00, 'approved', NULL, 2, '2026-05-29 14:29:03', '2026-05-29 11:28:23'),
(2, 25, 30, 'not deliverd', 140.27, 'approved', NULL, 2, '2026-06-05 11:56:33', '2026-06-05 08:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'buyer_commission_rate', '3', 'Commission rate charged to buyers (%)', NULL, '2026-05-15 10:01:10'),
(2, 'farmer_commission_rate', '3', 'Commission rate deducted from farmers (%)', NULL, '2026-05-15 10:01:10'),
(3, 'cashout_fee_rate', '3', 'Fee for wallet withdrawals (%)', NULL, '2026-05-15 10:01:10'),
(4, 'min_withdrawal_amount', '300', 'Minimum withdrawal amount in ETB', NULL, '2026-05-15 10:01:10');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_zones`
--

DROP TABLE IF EXISTS `shipping_zones`;
CREATE TABLE IF NOT EXISTS `shipping_zones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `zone_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_distance_km` decimal(8,2) DEFAULT '0.00',
  `max_distance_km` decimal(8,2) DEFAULT '0.00',
  `flat_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_zones`
--

INSERT INTO `shipping_zones` (`id`, `zone_name`, `min_distance_km`, `max_distance_km`, `flat_fee`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Self-Pickup', 0.00, 0.00, 0.00, 1, '2026-05-29 19:00:27', '2026-05-29 19:00:27'),
(2, 'Gondar City', 0.00, 10.00, 50.00, 1, '2026-05-29 19:00:27', '2026-05-29 19:00:27'),
(3, 'Nearby Woredas', 10.00, 30.00, 100.00, 1, '2026-05-29 19:00:27', '2026-05-29 19:00:27'),
(4, 'Medium Distance', 30.00, 80.00, 200.00, 1, '2026-05-29 19:00:27', '2026-05-29 19:00:27'),
(5, 'Far Woredas', 80.00, 999.00, 350.00, 1, '2026-05-29 19:00:27', '2026-05-29 19:00:27'),
(6, 'bahir dar', 300.00, 400.00, 500.00, 1, '2026-06-04 08:26:49', '2026-06-04 08:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','office_head','farmer','buyer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','active','suspended','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `language` enum('en','am') COLLATE utf8mb4_unicode_ci DEFAULT 'en',
  `email_verified_at` datetime DEFAULT NULL,
  `must_change_password` tinyint(1) DEFAULT '0',
  `temp_password_flag` tinyint(1) DEFAULT '0',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `woreda` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kebele` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `status`, `language`, `email_verified_at`, `must_change_password`, `temp_password_flag`, `last_login`, `created_at`, `updated_at`, `latitude`, `longitude`, `woreda`, `kebele`) VALUES
(1, 'System Admin', 'admin@gmail.com', '0911000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 'en', '2026-05-15 13:01:10', 0, 0, '2026-06-05 12:11:21', '2026-05-15 10:01:10', '2026-06-05 09:11:21', NULL, NULL, NULL, NULL),
(2, 'Dr. Abebe Kebede', 'officer@gmail.com', '0911000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'office_head', 'active', 'en', '2026-05-15 13:01:10', 0, 0, '2026-06-05 12:35:49', '2026-05-15 10:01:10', '2026-06-05 09:35:49', NULL, NULL, NULL, NULL),
(3, 'Bekele Tadesse', 'farmer1@gmail.com', '0912000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, '2026-06-04 11:32:16', '2026-05-15 10:01:10', '2026-06-04 08:32:16', NULL, NULL, NULL, NULL),
(4, 'Almaz Worku', 'farmer2@gmail.com', '0912000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:44:18', NULL, NULL, NULL, NULL),
(5, 'Tesfaye Girma', 'farmer3@gmail.com', '0912000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:44:34', NULL, NULL, NULL, NULL),
(6, 'Hana Mulugeta', 'farmer4@gmail.com', '0912000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:44:45', NULL, NULL, NULL, NULL),
(7, 'Dereje Asefa', 'farmer5@gmail.com', '0912000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:44:51', NULL, NULL, NULL, NULL),
(8, 'Meseret Yohannes', 'farmer6@gmail.com', '0912000006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:44:58', NULL, NULL, NULL, NULL),
(9, 'Abdi Hussien', 'farmer7@gmail.com', '0912000007', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:03', NULL, NULL, NULL, NULL),
(10, 'Fatuma Ahmed', 'farmer8@gmail.com', '0912000008', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:08', NULL, NULL, NULL, NULL),
(11, 'Kebede Alemu', 'farmer9@gmail.com', '0912000009', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, '2026-06-01 17:36:04', '2026-05-15 10:01:10', '2026-06-01 14:36:04', NULL, NULL, NULL, NULL),
(12, 'Tigist Demeke', 'farmer10@gmail.com', '0912000010', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:18', NULL, NULL, NULL, NULL),
(13, 'Sara Mohammed', 'buyer1@gmail.com', '0913000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, '2026-06-05 11:52:40', '2026-05-15 10:01:10', '2026-06-05 08:52:40', 12.6127275, 37.4679850, '', ''),
(14, 'Yohannes Gebre', 'buyer2@gmail.com', '0913000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:44', NULL, NULL, NULL, NULL),
(15, 'Meron Tadesse', 'buyer3@gmail.com', '0913000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:49', NULL, NULL, NULL, NULL),
(16, 'Abel Berhane', 'buyer4@gmail.com', '0913000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:45:54', NULL, NULL, NULL, NULL),
(17, 'Selam Fikre', 'buyer5@gmail.com', '0913000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:08', NULL, NULL, NULL, NULL),
(18, 'Daniel Haile', 'buyer6@gmail.com', '0913000006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:13', NULL, NULL, NULL, NULL),
(19, 'Rahel Tekle', 'buyer7@gmail.com', '0913000007', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:23', NULL, NULL, NULL, NULL),
(20, 'Muhammed Ali', 'buyer8@gmail.com', '0913000008', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:28', NULL, NULL, NULL, NULL),
(21, 'Helen Abera', 'buyer9@gmail.com', '0913000009', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:47', NULL, NULL, NULL, NULL),
(22, 'Biruk Getachew', 'buyer10@gmail.com', '0913000010', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', 'en', '2026-05-15 13:01:10', 0, 0, NULL, '2026-05-15 10:01:10', '2026-05-15 17:46:42', NULL, NULL, NULL, NULL),
(23, 'abel berhane', 'abelabelberhane1993@gmail.com', '0965342290', '$2y$10$Bm9esdWnjoZqYMTAbI6nWeXAdVVtcwt9FgUYH4R77XofZ4kq75CMq', 'buyer', 'active', 'en', '2026-05-16 00:42:39', 0, 0, '2026-05-16 00:59:33', '2026-05-15 21:41:39', '2026-05-15 21:59:33', NULL, NULL, NULL, NULL),
(26, 'yab gzachew', 'eregud42@gmail.com', '0988522633', '$2y$10$UUNnQzn2jtHRInrRf71U5OsWerbyjPmjcUN14IaA6SVoJ.pdqaXQy', 'farmer', 'active', 'en', '2026-05-29 13:25:45', 0, 0, '2026-05-29 14:31:41', '2026-05-29 10:24:40', '2026-05-29 11:31:41', NULL, NULL, NULL, NULL),
(27, 'netsanet belgaw', 'belgawnetsanet10@gmail.com', '0987654321', '$2y$10$FZgJv6js76iBTvGiYN.cIu8q/.Smy9Vuho2TpXpPZl0Hc5Cio0Cc2', 'buyer', 'active', 'en', '2026-05-30 12:21:16', 0, 0, '2026-05-30 13:05:41', '2026-05-30 09:20:05', '2026-05-30 10:05:41', NULL, NULL, NULL, NULL),
(28, 'esubalew alemu', 'esubalewalemnew03@gmail.com', '0987654321', '$2y$10$w73pX8LYPrjAYzD3ts9lje8z8EasB3mcpKrcKdz7roKtnUTahmfNS', 'farmer', 'active', 'en', '2026-05-30 12:23:28', 0, 0, '2026-06-05 11:38:21', '2026-05-30 09:22:47', '2026-06-05 08:38:21', NULL, NULL, NULL, NULL),
(29, 'atsedemariam nigussie', 'atsedemariamnigussie@gmail.com', '0906761707', '$2y$10$WNLelGS5qj3E8da5KZdOduwAUol2uZIW2hkqL6fTWnledd2lPPDPq', 'farmer', 'active', 'en', '2026-06-04 11:57:46', 0, 0, '2026-06-05 12:35:17', '2026-06-04 08:55:37', '2026-06-05 09:35:17', NULL, NULL, NULL, NULL),
(30, 'etsegent  feleke', 'etsegenetfeleke387@gmail.com', '0960208287', '$2y$10$6msX0FPHVss1a6kA4cG.9unf3xlJ2jb9kxnqTAljTsU3NOJKP.x9a', 'buyer', 'pending', 'en', NULL, 0, 0, '2026-06-05 12:32:35', '2026-06-04 09:09:56', '2026-06-05 09:32:35', NULL, NULL, NULL, NULL),
(31, 'lala mamo', 'lala@gmail.com', '0934567322', '$2y$10$hFKmKRJD70.71xnFO9oVaOAnZh92hHMXyN6INcxd6RCAn0lXdRaBK', 'farmer', 'active', 'en', NULL, 0, 0, '2026-06-05 12:15:40', '2026-06-04 19:56:30', '2026-06-05 09:15:40', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_reports`
--

DROP TABLE IF EXISTS `user_reports`;
CREATE TABLE IF NOT EXISTS `user_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('transaction_issue','product_issue','refund_request','fraud','other') COLLATE utf8mb4_unicode_ci DEFAULT 'other',
  `related_order_id` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('open','in_progress','resolved','closed') COLLATE utf8mb4_unicode_ci DEFAULT 'open',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_by` int DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `related_order_id` (`related_order_id`),
  KEY `resolved_by` (`resolved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ussd_sessions`
--

DROP TABLE IF EXISTS `ussd_sessions`;
CREATE TABLE IF NOT EXISTS `ussd_sessions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_state` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `language` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT 'en',
  `temp_data` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_id` (`session_id`),
  KEY `session_id_2` (`session_id`),
  KEY `phone_number` (`phone_number`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ussd_sessions`
--

INSERT INTO `ussd_sessions` (`id`, `session_id`, `phone_number`, `current_state`, `language`, `temp_data`, `created_at`, `updated_at`) VALUES
(2, 'GAMS_1ASLD98I3', '0912000000', 'REG_NAME', 'en', '[]', '2026-05-26 21:43:37', '2026-05-26 21:43:49'),
(3, 'SIM_1780438440795_vyxzey', '+251912000000', 'PRICES_VIEW', 'en', '{\"category_id\":1}', '2026-06-02 22:14:00', '2026-06-02 22:14:14'),
(4, 'SIM_1780438512795_45mubk', '0911000002', 'WALLET', 'en', '[]', '2026-06-02 22:15:12', '2026-06-02 22:15:25'),
(5, 'SIM_1780438571297_nwsc5e', '0987654321', 'MAIN_MENU', 'en', '[]', '2026-06-02 22:16:11', '2026-06-02 22:16:11'),
(6, 'SIM_1780559878587_y4bzuu', '+251912000000', 'MAIN_MENU', 'en', '[]', '2026-06-04 07:57:58', '2026-06-04 07:57:58'),
(7, 'SIM_1780559944994_q72o0c', '0912000001', 'SELL_DONE', 'en', '{\"result\":\"confirmed\"}', '2026-06-04 07:59:05', '2026-06-04 08:01:07'),
(8, 'SIM_1780560162989_n7f5xb', '+251903385237', 'PRICES_VIEW', 'en', '{\"category_id\":1}', '2026-06-04 08:02:43', '2026-06-04 08:03:26'),
(9, 'SIM_1780608316877_hea3zz', '+251912000000', 'MAIN_MENU', 'en', '[]', '2026-06-04 21:25:16', '2026-06-04 21:25:16');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

DROP TABLE IF EXISTS `wallets`;
CREATE TABLE IF NOT EXISTS `wallets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `balance` decimal(14,2) DEFAULT '0.00',
  `total_earned` decimal(14,2) DEFAULT '0.00',
  `total_spent` decimal(14,2) DEFAULT '0.00',
  `total_withdrawn` decimal(14,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `total_earned`, `total_spent`, `total_withdrawn`, `created_at`, `updated_at`) VALUES
(1, 1, 794.00, 794.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-29 19:07:12'),
(2, 2, 2584.63, 1716.30, 0.00, 0.00, '2026-05-15 10:01:10', '2026-06-05 09:34:10'),
(3, 3, 6709.70, 8035.20, 0.00, 6000.00, '2026-05-15 10:01:10', '2026-06-05 08:56:33'),
(4, 4, 5182.50, 2182.50, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(5, 5, 7410.00, 2910.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(6, 6, 2000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(7, 7, 7300.00, 1300.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-29 19:07:08'),
(8, 8, 5246.00, 1746.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(9, 9, 4000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(10, 10, 4197.50, 1697.50, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(11, 11, 5888.00, 400.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-06-01 14:36:13'),
(12, 12, 1888.00, 388.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-29 11:10:11'),
(13, 13, 24165.95, 0.00, 14765.05, 22500.00, '2026-05-15 10:01:10', '2026-06-04 08:45:44'),
(14, 14, 5682.50, 0.00, 2317.50, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(15, 15, 11910.00, 0.00, 3090.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(16, 16, 10197.50, 0.00, 1802.50, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(17, 17, 5146.00, 0.00, 1854.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(18, 18, 9000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(19, 19, 11000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(20, 20, 6000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(21, 21, 13000.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(22, 22, 8500.00, 0.00, 0.00, 0.00, '2026-05-15 10:01:10', '2026-05-15 10:01:10'),
(23, 23, 17811.25, 0.00, 2188.75, 0.00, '2026-05-15 21:41:39', '2026-05-15 21:54:29'),
(26, 26, 1164.00, 1358.00, 0.00, 0.00, '2026-05-29 10:24:40', '2026-05-29 11:29:03'),
(27, 27, 5455.00, 0.00, 1545.00, 0.00, '2026-05-30 09:20:05', '2026-05-30 09:44:53'),
(28, 28, 6893.00, 8500.00, 0.00, 1400.00, '2026-05-30 09:22:47', '2026-06-05 09:34:01'),
(29, 29, 1981.40, 1000.00, 0.00, 0.00, '2026-06-04 08:55:37', '2026-06-05 09:34:10'),
(30, 30, 7893.07, 0.00, 4243.60, 0.00, '2026-06-04 09:09:56', '2026-06-05 09:34:10'),
(31, 31, 0.00, 0.00, 0.00, 0.00, '2026-06-04 19:56:30', '2026-06-04 19:56:30');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

DROP TABLE IF EXISTS `wallet_transactions`;
CREATE TABLE IF NOT EXISTS `wallet_transactions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `wallet_id` int NOT NULL,
  `user_id` int NOT NULL,
  `type` enum('deposit','withdrawal','payment','earning','refund','commission') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `fee` decimal(12,2) DEFAULT '0.00',
  `balance_before` decimal(14,2) DEFAULT '0.00',
  `balance_after` decimal(14,2) DEFAULT '0.00',
  `reference` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_order_id` int DEFAULT NULL,
  `status` enum('pending','completed','failed') COLLATE utf8mb4_unicode_ci DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `wallet_id` (`wallet_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=146 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `wallet_id`, `user_id`, `type`, `amount`, `fee`, `balance_before`, `balance_after`, `reference`, `description`, `related_order_id`, `status`, `created_at`) VALUES
(1, 13, 13, 'deposit', 1000.00, 0.00, 5622.50, 6622.50, 'DEP-6A0747CF46A41', 'Chapa deposit', NULL, 'completed', '2026-05-15 16:20:31'),
(2, 13, 13, 'deposit', 100.00, 0.00, 6622.50, 6722.50, 'DEP-6A0755389D582', 'Chapa deposit', NULL, 'completed', '2026-05-15 17:17:44'),
(3, 13, 13, 'deposit', 100.00, 0.00, 6722.50, 6722.50, 'DEP-6A0755C513CE7', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:20:05'),
(4, 13, 13, 'deposit', 100.00, 0.00, 6722.50, 6722.50, 'DEP-6A0755D3C4A20', 'Abandoned', NULL, 'failed', '2026-05-15 17:20:19'),
(5, 13, 13, 'deposit', 100.00, 0.00, 6722.50, 6722.50, 'DEP-6A0755DAD6DA5', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:20:26'),
(6, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0755F0C6A4A', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:20:48'),
(7, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A07565A2365C', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:22:34'),
(8, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 27313.95, 'DEP-6A0756A3EF468', 'Chapa deposit', NULL, 'completed', '2026-05-15 17:23:47'),
(9, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0756C71EE0A', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:24:23'),
(10, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A07575FC8CA4', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:26:55'),
(11, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0757A0EAC0A', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:28:00'),
(12, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0757E2988EE', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:29:06'),
(13, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0759801DC17', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:36:00'),
(14, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0759C7D9060', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:37:11'),
(15, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A0759FC31419', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:38:04'),
(16, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A075A3F54805', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:39:11'),
(17, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 6722.50, 'DEP-6A075A7060F56', 'Chapa deposit', NULL, 'failed', '2026-05-15 17:40:00'),
(18, 13, 13, 'deposit', 500.00, 0.00, 6722.50, 7222.50, 'DEP-6A075AA772D6C', 'Chapa deposit', NULL, 'completed', '2026-05-15 17:40:55'),
(19, 13, 13, 'deposit', 1000.00, 0.00, 7222.50, 8222.50, 'DEP-6A075CA6E4D30', 'Chapa deposit', NULL, 'completed', '2026-05-15 17:49:26'),
(20, 13, 13, 'withdrawal', 500.00, 15.00, 8222.50, 7707.50, 'WDR-6A075FDB3E134', 'Automated Withdrawal to abebe (0900123456)', NULL, 'completed', '2026-05-15 18:03:09'),
(21, 13, 13, 'deposit', 40000.00, 0.00, 7707.50, 47707.50, 'DEP-6A0760960C88E', 'Chapa deposit', NULL, 'completed', '2026-05-15 18:06:14'),
(22, 13, 13, 'withdrawal', 20000.00, 600.00, 47707.50, 27107.50, 'WDR-6A07737B9EC4E', 'Automated Withdrawal to sara (0900123456)', NULL, 'completed', '2026-05-15 19:26:53'),
(23, 2, 2, 'deposit', 600.00, 0.00, 798.00, 1398.00, 'FEE-WDR-6A07737B9EC4E', 'Withdrawal Fee from User #13', NULL, 'completed', '2026-05-15 19:26:53'),
(24, 3, 3, 'withdrawal', 3000.00, 90.00, 9122.50, 6032.50, 'WDR-6A077E4ABE46A', 'Automated Withdrawal to bekele (0900123456)', NULL, 'completed', '2026-05-15 20:13:00'),
(25, 2, 2, 'deposit', 90.00, 0.00, 1398.00, 1488.00, 'FEE-WDR-6A077E4ABE46A', 'Withdrawal Fee from User #3', NULL, 'completed', '2026-05-15 20:13:00'),
(26, 13, 13, 'payment', 87.55, 0.00, 27107.50, 27019.95, 'ORD-981A770B', 'Order ORD-981A770B', 6, 'completed', '2026-05-15 21:05:55'),
(27, 3, 3, 'earning', 82.45, 0.00, 6032.50, 6114.95, 'ORD-981A770B', 'Sale ORD-981A770B', 6, 'completed', '2026-05-15 21:05:55'),
(28, 2, 2, 'commission', 5.10, 0.00, 1488.00, 1493.10, 'COM-ORD-981A770B', 'Commission from Order ORD-981A770B', 6, 'completed', '2026-05-15 21:05:55'),
(29, 13, 13, 'payment', 206.00, 0.00, 27019.95, 26813.95, 'ORD-DE148F3A', 'Order ORD-DE148F3A', 7, 'completed', '2026-05-15 21:13:21'),
(30, 12, 12, 'earning', 194.00, 0.00, 1500.00, 1694.00, 'ORD-DE148F3A', 'Sale ORD-DE148F3A', 7, 'completed', '2026-05-15 21:13:21'),
(31, 2, 2, 'commission', 12.00, 0.00, 1493.10, 1505.10, 'COM-ORD-DE148F3A', 'Commission from Order ORD-DE148F3A', 7, 'completed', '2026-05-15 21:13:21'),
(32, 23, 23, 'deposit', 20000.00, 0.00, 0.00, 20000.00, 'DEP-6A0795335E4A9', 'Chapa deposit', NULL, 'completed', '2026-05-15 21:50:43'),
(33, 23, 23, 'payment', 2188.75, 0.00, 20000.00, 17811.25, 'ORD-5604C39E', 'Order ORD-5604C39E', 8, 'completed', '2026-05-15 21:54:29'),
(34, 3, 3, 'earning', 2061.25, 0.00, 6114.95, 8176.20, 'ORD-5604C39E', 'Sale ORD-5604C39E', 8, 'completed', '2026-05-15 21:54:29'),
(35, 2, 2, 'commission', 127.50, 0.00, 1505.10, 1632.60, 'COM-ORD-5604C39E', 'Commission from Order ORD-5604C39E', 8, 'completed', '2026-05-15 21:54:29'),
(36, 13, 13, 'deposit', 5000.00, 0.00, 27313.95, 32313.95, 'DEP-6A15E5FBA9CCD', 'Chapa deposit', NULL, 'completed', '2026-05-26 18:27:07'),
(37, 13, 13, 'payment', 206.00, 0.00, 32313.95, 32107.95, 'ORD-56C81DE4', 'Order ORD-56C81DE4', 9, 'completed', '2026-05-26 18:28:32'),
(38, 1, 1, 'earning', 194.00, 0.00, 0.00, 194.00, 'ORD-56C81DE4', 'Sale ORD-56C81DE4', 9, 'completed', '2026-05-26 18:28:32'),
(39, 2, 2, 'commission', 12.00, 0.00, 1632.60, 1644.60, 'COM-ORD-56C81DE4', 'Commission from Order ORD-56C81DE4', 9, 'completed', '2026-05-26 18:28:32'),
(40, 13, 13, 'payment', 875.50, 0.00, 32313.95, 31232.45, 'ORD-47304F7C', 'Order ORD-47304F7C', 10, 'completed', '2026-05-26 18:28:36'),
(41, 3, 3, 'earning', 824.50, 0.00, 8176.20, 9000.70, 'ORD-47304F7C', 'Sale ORD-47304F7C', 10, 'completed', '2026-05-26 18:28:36'),
(42, 2, 2, 'commission', 51.00, 0.00, 1644.60, 1695.60, 'COM-ORD-47304F7C', 'Commission from Order ORD-47304F7C', 10, 'completed', '2026-05-26 18:28:36'),
(43, 13, 13, 'withdrawal', 2000.00, 60.00, 31232.45, 29172.45, 'WDR-6A15E6B69E634', 'Automated Withdrawal to abebe (090123456)', NULL, 'completed', '2026-05-26 18:30:15'),
(44, 2, 2, 'deposit', 60.00, 0.00, 1695.60, 1755.60, 'FEE-WDR-6A15E6B69E634', 'Withdrawal Fee from User #13', NULL, 'completed', '2026-05-26 18:30:15'),
(45, 13, 13, 'deposit', 3000.00, 0.00, 29172.45, 32172.45, 'DEP-6A15E6DD30003', 'Chapa deposit', NULL, 'completed', '2026-05-26 18:30:53'),
(46, 13, 13, 'payment', 1030.00, 0.00, 32172.45, 31142.45, 'ORD-35D143A6', 'Order ORD-35D143A6', 11, 'completed', '2026-05-29 10:53:14'),
(47, 26, 26, 'earning', 970.00, 0.00, 0.00, 970.00, 'ORD-35D143A6', 'Sale ORD-35D143A6', 11, 'completed', '2026-05-29 10:53:14'),
(48, 2, 2, 'commission', 60.00, 0.00, 1755.60, 1815.60, 'COM-ORD-35D143A6', 'Commission from Order ORD-35D143A6', 11, 'completed', '2026-05-29 10:53:14'),
(49, 13, 13, 'payment', 206.00, 0.00, 31142.45, 30936.45, 'ORD-4F45B536', 'Order ORD-4F45B536', 12, 'completed', '2026-05-29 10:58:24'),
(50, 26, 26, 'earning', 194.00, 0.00, 970.00, 1164.00, 'ORD-4F45B536', 'Sale ORD-4F45B536', 12, 'completed', '2026-05-29 10:58:24'),
(51, 2, 2, 'commission', 12.00, 0.00, 1815.60, 1827.60, 'COM-ORD-4F45B536', 'Commission from Order ORD-4F45B536', 12, 'completed', '2026-05-29 10:58:24'),
(52, 13, 13, 'payment', 206.00, 0.00, 30936.45, 30730.45, 'ORD-ABA97E70', 'Order ORD-ABA97E70', 13, 'completed', '2026-05-29 11:10:11'),
(53, 12, 12, 'earning', 194.00, 0.00, 1694.00, 1888.00, 'ORD-ABA97E70', 'Sale ORD-ABA97E70 (net after 3% commission)', 13, 'completed', '2026-05-29 11:10:11'),
(54, 2, 2, 'commission', 12.00, 0.00, 1827.60, 1839.60, 'COM-ORD-ABA97E70', 'Commission from Order ORD-ABA97E70', 13, 'completed', '2026-05-29 11:10:11'),
(55, 13, 13, 'payment', 875.50, 0.00, 30730.45, 29854.95, 'ORD-E68F4602', 'Order ORD-E68F4602', 14, 'completed', '2026-05-29 11:14:17'),
(56, 3, 3, 'earning', 824.50, 0.00, 9000.70, 9825.20, 'ORD-E68F4602', 'Sale ORD-E68F4602 (net after 3% commission)', 14, 'completed', '2026-05-29 11:14:17'),
(57, 2, 2, 'commission', 51.00, 0.00, 1839.60, 1890.60, 'COM-ORD-E68F4602', 'Commission from Order ORD-E68F4602', 14, 'completed', '2026-05-29 11:14:17'),
(58, 13, 13, 'payment', 206.00, 0.00, 29854.95, 29648.95, 'ORD-84469D23', 'Order ORD-84469D23', 15, 'completed', '2026-05-29 11:18:45'),
(59, 26, 26, 'earning', 194.00, 0.00, 1164.00, 1358.00, 'ORD-84469D23', 'Sale ORD-84469D23 (net after 3% commission)', 15, 'completed', '2026-05-29 11:18:45'),
(60, 2, 2, 'commission', 12.00, 0.00, 1890.60, 1902.60, 'COM-ORD-84469D23', 'Commission from Order ORD-84469D23', 15, 'completed', '2026-05-29 11:18:45'),
(61, 13, 13, 'refund', 206.00, 0.00, 29648.95, 29854.95, 'REF-ORD-84469D23', 'Refund for Order #ORD-84469D23', 15, 'completed', '2026-05-29 11:29:03'),
(62, 26, 26, 'refund', 194.00, 0.00, 1358.00, 1164.00, 'REF-ORD-84469D23', 'Refund deduction for Order #ORD-84469D23', 15, 'completed', '2026-05-29 11:29:03'),
(63, 13, 13, 'payment', 1300.00, 39.00, 29854.95, 28515.95, 'ORD-D07C8CB5', 'Order ORD-D07C8CB5', 16, 'completed', '2026-05-29 19:07:08'),
(64, 7, 7, 'earning', 1300.00, 0.00, 6000.00, 7300.00, 'ORD-D07C8CB5', 'Sale ORD-D07C8CB5 (Fee deferred until confirmation)', 16, 'completed', '2026-05-29 19:07:08'),
(65, 2, 2, 'commission', 39.00, 0.00, 1890.60, 1929.60, 'COM-ORD-D07C8CB5', 'Buyer Commission from Order ORD-D07C8CB5', 16, 'completed', '2026-05-29 19:07:08'),
(66, 13, 13, 'payment', 600.00, 18.00, 28515.95, 27897.95, 'ORD-2ECE5F36', 'Order ORD-2ECE5F36', 17, 'completed', '2026-05-29 19:07:12'),
(67, 1, 1, 'earning', 600.00, 0.00, 194.00, 794.00, 'ORD-2ECE5F36', 'Sale ORD-2ECE5F36 (Fee deferred until confirmation)', 17, 'completed', '2026-05-29 19:07:12'),
(68, 2, 2, 'commission', 18.00, 0.00, 1929.60, 1947.60, 'COM-ORD-2ECE5F36', 'Buyer Commission from Order ORD-2ECE5F36', 17, 'completed', '2026-05-29 19:07:12'),
(69, 27, 27, 'deposit', 2000.00, 0.00, 0.00, 2000.00, 'DEP-6A1AAE5B7F9CF', 'Chapa deposit', NULL, 'completed', '2026-05-30 09:31:07'),
(70, 27, 27, 'payment', 1500.00, 45.00, 2000.00, 455.00, 'ORD-4534FAEE', 'Order ORD-4534FAEE', 18, 'completed', '2026-05-30 09:33:32'),
(71, 28, 28, 'earning', 1500.00, 0.00, 0.00, 1500.00, 'ORD-4534FAEE', 'Sale ORD-4534FAEE (Fee deferred until confirmation)', 18, 'completed', '2026-05-30 09:33:32'),
(72, 2, 2, 'commission', 45.00, 0.00, 1947.60, 1992.60, 'COM-ORD-4534FAEE', 'Buyer Commission from Order ORD-4534FAEE', 18, 'completed', '2026-05-30 09:33:32'),
(73, 28, 28, 'commission', 45.00, 0.00, 1500.00, 1455.00, 'COM-ORD-4534FAEE', 'Commission Fee for Order ORD-4534FAEE', 18, 'completed', '2026-05-30 09:37:30'),
(74, 2, 2, 'commission', 45.00, 0.00, 1992.60, 2037.60, 'COM-ORD-4534FAEE', 'Farmer Commission from Order ORD-4534FAEE', 18, 'completed', '2026-05-30 09:37:30'),
(75, 27, 27, 'deposit', 3000.00, 0.00, 455.00, 3455.00, 'DEP-6A1AB0AFA6587', 'Chapa deposit', NULL, 'pending', '2026-05-30 09:41:03'),
(76, 27, 27, 'deposit', 2000.00, 0.00, 3455.00, 5455.00, 'DEP-6A1AB15DB886B', 'Chapa deposit', NULL, 'pending', '2026-05-30 09:43:57'),
(77, 28, 28, 'withdrawal', 1400.00, 42.00, 1455.00, 13.00, 'WDR-6A1AB970052C5', 'Automated Withdrawal to esubalew alemu (0987654321)', NULL, 'completed', '2026-05-30 10:18:25'),
(78, 2, 2, 'deposit', 42.00, 0.00, 2037.60, 2079.60, 'FEE-WDR-6A1AB970052C5', 'Withdrawal Fee from User #28', NULL, 'completed', '2026-05-30 10:18:25'),
(79, 13, 13, 'payment', 1000.00, 30.00, 27897.95, 26867.95, 'ORD-F4CB4229', 'Order ORD-F4CB4229', 19, 'completed', '2026-05-30 19:36:09'),
(80, 28, 28, 'earning', 1000.00, 0.00, 13.00, 1013.00, 'ORD-F4CB4229', 'Sale ORD-F4CB4229 (Fee deferred until confirmation)', 19, 'completed', '2026-05-30 19:36:09'),
(81, 2, 2, 'commission', 30.00, 0.00, 2079.60, 2109.60, 'COM-ORD-F4CB4229', 'Buyer Commission from Order ORD-F4CB4229', 19, 'completed', '2026-05-30 19:36:09'),
(82, 13, 13, 'deposit', 1000.00, 0.00, 26867.95, 26867.95, 'DEP-6A1B451C4911E', 'Abandoned (started new deposit)', NULL, 'failed', '2026-05-30 20:14:20'),
(83, 13, 13, 'deposit', 1000.00, 0.00, 26867.95, 26867.95, 'DEP-6A1B4549BF29E', 'Abandoned (started new deposit)', NULL, 'failed', '2026-05-30 20:15:05'),
(84, 13, 13, 'deposit', 1050.00, 0.00, 26867.95, 26867.95, 'DEP-6A1B474C7E4B8', 'Chapa: Payment details fetched successfully', NULL, 'failed', '2026-05-30 20:23:40'),
(85, 13, 13, 'deposit', 500.00, 0.00, 26867.95, 26867.95, 'DEP-6A1B48E6EC68D', 'Chapa: Payment details fetched successfully', NULL, 'failed', '2026-05-30 20:30:30'),
(86, 13, 13, 'deposit', 500.00, 0.00, 26867.95, 26867.95, 'DEP-6A1B49E010907', 'Chapa: Payment details fetched successfully', NULL, 'failed', '2026-05-30 20:34:40'),
(87, 13, 13, 'deposit', 500.00, 0.00, 26867.95, 27367.95, 'DEP-6A1B49FAE8DA6', 'Chapa deposit', NULL, 'completed', '2026-05-30 20:35:06'),
(88, 13, 13, 'payment', 2000.00, 60.00, 27367.95, 25307.95, 'ORD-C70FE109', 'Order ORD-C70FE109', 20, 'completed', '2026-05-31 11:25:55'),
(89, 28, 28, 'earning', 2000.00, 0.00, 1013.00, 3013.00, 'ORD-C70FE109', 'Sale ORD-C70FE109 (Fee deferred until confirmation)', 20, 'completed', '2026-05-31 11:25:55'),
(90, 2, 2, 'commission', 60.00, 0.00, 2109.60, 2169.60, 'COM-ORD-C70FE109', 'Buyer Commission from Order ORD-C70FE109', 20, 'completed', '2026-05-31 11:25:55'),
(91, 28, 28, 'commission', 60.00, 0.00, 3013.00, 2953.00, 'COM-ORD-C70FE109', 'Commission Fee for Order ORD-C70FE109', 20, 'completed', '2026-05-31 11:27:30'),
(92, 2, 2, 'commission', 60.00, 0.00, 2169.60, 2229.60, 'COM-ORD-C70FE109', 'Farmer Commission from Order ORD-C70FE109', 20, 'completed', '2026-05-31 11:27:30'),
(93, 13, 13, 'payment', 1000.00, 30.00, 25307.95, 24277.95, 'ORD-A1DFDE25', 'Order ORD-A1DFDE25', 21, 'completed', '2026-05-31 12:02:59'),
(94, 28, 28, 'earning', 1000.00, 0.00, 2953.00, 3953.00, 'ORD-A1DFDE25', 'Sale ORD-A1DFDE25 (Fee deferred until confirmation)', 21, 'completed', '2026-05-31 12:02:59'),
(95, 2, 2, 'commission', 30.00, 0.00, 2229.60, 2259.60, 'COM-ORD-A1DFDE25', 'Buyer Commission from Order ORD-A1DFDE25', 21, 'completed', '2026-05-31 12:02:59'),
(96, 28, 28, 'commission', 30.00, 0.00, 3953.00, 3923.00, 'COM-ORD-A1DFDE25', 'Commission Fee for Order ORD-A1DFDE25', 21, 'completed', '2026-05-31 12:04:14'),
(97, 2, 2, 'commission', 30.00, 0.00, 2259.60, 2289.60, 'COM-ORD-A1DFDE25', 'Farmer Commission from Order ORD-A1DFDE25', 21, 'completed', '2026-05-31 12:04:14'),
(98, 13, 13, 'payment', 400.00, 12.00, 24277.95, 23865.95, 'ORD-576329C0', 'Order ORD-576329C0', 22, 'completed', '2026-06-01 14:34:41'),
(99, 11, 11, 'earning', 400.00, 0.00, 5500.00, 5900.00, 'ORD-576329C0', 'Sale ORD-576329C0 (Fee deferred until confirmation)', 22, 'completed', '2026-06-01 14:34:41'),
(100, 2, 2, 'commission', 12.00, 0.00, 2289.60, 2301.60, 'COM-ORD-576329C0', 'Buyer Commission from Order ORD-576329C0', 22, 'completed', '2026-06-01 14:34:41'),
(101, 11, 11, 'commission', 12.00, 0.00, 5900.00, 5888.00, 'COM-ORD-576329C0', 'Commission Fee for Order ORD-576329C0', 22, 'completed', '2026-06-01 14:36:13'),
(102, 2, 2, 'commission', 12.00, 0.00, 2301.60, 2313.60, 'COM-ORD-576329C0', 'Farmer Commission from Order ORD-576329C0', 22, 'completed', '2026-06-01 14:36:13'),
(103, 3, 3, 'commission', 25.50, 0.00, 9825.20, 9799.70, 'COM-ORD-E68F4602', 'Commission Fee for Order ORD-E68F4602', 14, 'completed', '2026-06-04 08:34:56'),
(104, 2, 2, 'commission', 25.50, 0.00, 2313.60, 2339.10, 'COM-ORD-E68F4602', 'Farmer Commission from Order ORD-E68F4602', 14, 'completed', '2026-06-04 08:34:56'),
(105, 3, 3, 'withdrawal', 3000.00, 90.00, 9799.70, 6709.70, 'WDR-6A21395352A61', 'Automated Withdrawal to Bekele tadesse (0987654321)', NULL, 'completed', '2026-06-04 08:37:40'),
(106, 2, 2, 'deposit', 90.00, 0.00, 2339.10, 2429.10, 'FEE-WDR-6A21395352A61', 'Withdrawal Fee from User #3', NULL, 'completed', '2026-06-04 08:37:40'),
(107, 13, 13, 'deposit', 3000.00, 0.00, 23865.95, 23865.95, 'DEP-6A213A9B0C3AC', 'Chapa deposit', NULL, 'pending', '2026-06-04 08:43:07'),
(108, 13, 13, 'deposit', 300.00, 0.00, 23865.95, 24165.95, 'DEP-6A213B0803BDF', 'Chapa deposit', NULL, 'completed', '2026-06-04 08:44:56'),
(109, 30, 30, 'deposit', 10000.00, 0.00, 0.00, 10000.00, 'DEP-6A214127DA9E8', 'Chapa deposit', NULL, 'completed', '2026-06-04 09:11:03'),
(110, 30, 30, 'payment', 80.00, 2.40, 10000.00, 9917.60, 'ORD-B7D57122', 'Order ORD-B7D57122', 23, 'completed', '2026-06-04 09:12:36'),
(111, 29, 29, 'earning', 80.00, 0.00, 0.00, 80.00, 'ORD-B7D57122', 'Sale ORD-B7D57122 (Fee deferred until confirmation)', 23, 'completed', '2026-06-04 09:12:36'),
(112, 2, 2, 'commission', 2.40, 0.00, 2429.10, 2431.50, 'COM-ORD-B7D57122', 'Buyer Commission from Order ORD-B7D57122', 23, 'completed', '2026-06-04 09:12:36'),
(113, 29, 29, 'commission', 2.40, 0.00, 80.00, 77.60, 'COM-ORD-B7D57122', 'Commission Fee for Order ORD-B7D57122', 23, 'completed', '2026-06-04 09:13:42'),
(114, 2, 2, 'commission', 2.40, 0.00, 2431.50, 2433.90, 'COM-ORD-B7D57122', 'Farmer Commission from Order ORD-B7D57122', 23, 'completed', '2026-06-04 09:13:42'),
(115, 29, 29, 'deposit', 1000.00, 0.00, 77.60, 1077.60, 'DEP-6A228864B7B8C', 'Chapa deposit', NULL, 'completed', '2026-06-05 08:27:16'),
(116, 30, 30, 'payment', 240.00, 7.20, 9917.60, 9670.40, 'ORD-5A647D9E', 'Order ORD-5A647D9E', 24, 'completed', '2026-06-05 08:34:05'),
(117, 29, 29, 'earning', 240.00, 0.00, 1077.60, 1317.60, 'ORD-5A647D9E', 'Sale ORD-5A647D9E (Fee deferred until confirmation)', 24, 'completed', '2026-06-05 08:34:05'),
(118, 2, 2, 'commission', 7.20, 0.00, 2433.90, 2441.10, 'COM-ORD-5A647D9E', 'Buyer Commission from Order ORD-5A647D9E', 24, 'completed', '2026-06-05 08:34:05'),
(119, 30, 30, 'payment', 120.00, 3.60, 9670.40, 9546.80, 'ORD-223997B4', 'Order ORD-223997B4', 25, 'completed', '2026-06-05 08:34:10'),
(120, 3, 3, 'earning', 120.00, 0.00, 6709.70, 6829.70, 'ORD-223997B4', 'Sale ORD-223997B4 (Fee deferred until confirmation)', 25, 'completed', '2026-06-05 08:34:10'),
(121, 2, 2, 'commission', 3.60, 0.00, 2441.10, 2444.70, 'COM-ORD-223997B4', 'Buyer Commission from Order ORD-223997B4', 25, 'completed', '2026-06-05 08:34:10'),
(122, 30, 30, 'payment', 1000.00, 30.00, 9546.80, 8516.80, 'ORD-280CA037', 'Order ORD-280CA037', 26, 'completed', '2026-06-05 08:34:14'),
(123, 28, 28, 'earning', 1000.00, 0.00, 3923.00, 4923.00, 'ORD-280CA037', 'Sale ORD-280CA037 (Fee deferred until confirmation)', 26, 'completed', '2026-06-05 08:34:14'),
(124, 2, 2, 'commission', 30.00, 0.00, 2444.70, 2474.70, 'COM-ORD-280CA037', 'Buyer Commission from Order ORD-280CA037', 26, 'completed', '2026-06-05 08:34:14'),
(125, 29, 29, 'commission', 7.20, 0.00, 1317.60, 1310.40, 'COM-ORD-5A647D9E', 'Commission Fee for Order ORD-5A647D9E', 24, 'completed', '2026-06-05 08:35:51'),
(126, 2, 2, 'commission', 7.20, 0.00, 2474.70, 2481.90, 'COM-ORD-5A647D9E', 'Farmer Commission from Order ORD-5A647D9E', 24, 'completed', '2026-06-05 08:35:51'),
(127, 28, 28, 'commission', 30.00, 0.00, 4923.00, 4893.00, 'COM-ORD-280CA037', 'Commission Fee for Order ORD-280CA037', 26, 'completed', '2026-06-05 08:38:39'),
(128, 2, 2, 'commission', 30.00, 0.00, 2481.90, 2511.90, 'COM-ORD-280CA037', 'Farmer Commission from Order ORD-280CA037', 26, 'completed', '2026-06-05 08:38:39'),
(129, 30, 30, 'refund', 136.67, 0.00, 8516.80, 8653.47, 'REF-ORD-223997B4', 'Refund for Order #ORD-223997B4 (incl. Shipping, Commission Non-Refundable)', 25, 'completed', '2026-06-05 08:56:33'),
(130, 3, 3, 'refund', 120.00, 0.00, 6829.70, 6709.70, 'REF-ORD-223997B4', 'Refund deduction for Order #ORD-223997B4', 25, 'completed', '2026-06-05 08:56:33'),
(131, 30, 30, 'payment', 300.00, 9.00, 8653.47, 8344.47, 'ORD-D35F9D15', 'Order ORD-D35F9D15', 27, 'completed', '2026-06-05 09:05:22'),
(132, 29, 29, 'earning', 300.00, 0.00, 1310.40, 1610.40, 'ORD-D35F9D15', 'Sale ORD-D35F9D15 (Fee deferred until confirmation)', 27, 'completed', '2026-06-05 09:05:22'),
(133, 2, 2, 'commission', 9.00, 0.00, 2495.23, 2504.23, 'COM-ORD-D35F9D15', 'Buyer Commission from Order ORD-D35F9D15', 27, 'completed', '2026-06-05 09:05:22'),
(134, 29, 29, 'commission', 9.00, 0.00, 1610.40, 1601.40, 'COM-ORD-D35F9D15', 'Commission Fee for Order ORD-D35F9D15', 27, 'completed', '2026-06-05 09:06:13'),
(135, 2, 2, 'commission', 9.00, 0.00, 2504.23, 2513.23, 'COM-ORD-D35F9D15', 'Farmer Commission from Order ORD-D35F9D15', 27, 'completed', '2026-06-05 09:06:13'),
(136, 30, 30, 'deposit', 2000.00, 0.00, 8344.47, 10344.47, 'DEP-6A22976915C61', 'Chapa deposit', NULL, 'completed', '2026-06-05 09:31:21'),
(137, 30, 30, 'payment', 2000.00, 60.00, 10344.47, 8284.47, 'ORD-9E2673CB', 'Order ORD-9E2673CB', 28, 'completed', '2026-06-05 09:34:01'),
(138, 28, 28, 'earning', 2000.00, 0.00, 4893.00, 6893.00, 'ORD-9E2673CB', 'Sale ORD-9E2673CB (Fee deferred until confirmation)', 28, 'completed', '2026-06-05 09:34:01'),
(139, 2, 2, 'commission', 60.00, 0.00, 2513.23, 2573.23, 'COM-ORD-9E2673CB', 'Buyer Commission from Order ORD-9E2673CB', 28, 'completed', '2026-06-05 09:34:01'),
(140, 30, 30, 'payment', 300.00, 9.00, 8284.47, 7975.47, 'ORD-1CBD8DBC', 'Order ORD-1CBD8DBC', 29, 'completed', '2026-06-05 09:34:06'),
(141, 29, 29, 'earning', 300.00, 0.00, 1601.40, 1901.40, 'ORD-1CBD8DBC', 'Sale ORD-1CBD8DBC (Fee deferred until confirmation)', 29, 'completed', '2026-06-05 09:34:06'),
(142, 2, 2, 'commission', 9.00, 0.00, 2573.23, 2582.23, 'COM-ORD-1CBD8DBC', 'Buyer Commission from Order ORD-1CBD8DBC', 29, 'completed', '2026-06-05 09:34:06'),
(143, 30, 30, 'payment', 80.00, 2.40, 7975.47, 7893.07, 'ORD-499C40A2', 'Order ORD-499C40A2', 30, 'completed', '2026-06-05 09:34:10'),
(144, 29, 29, 'earning', 80.00, 0.00, 1901.40, 1981.40, 'ORD-499C40A2', 'Sale ORD-499C40A2 (Fee deferred until confirmation)', 30, 'completed', '2026-06-05 09:34:10'),
(145, 2, 2, 'commission', 2.40, 0.00, 2582.23, 2584.63, 'COM-ORD-499C40A2', 'Buyer Commission from Order ORD-499C40A2', 30, 'completed', '2026-06-05 09:34:10');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chapa_payments`
--
ALTER TABLE `chapa_payments`
  ADD CONSTRAINT `chapa_payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `commissions`
--
ALTER TABLE `commissions`
  ADD CONSTRAINT `commissions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `daily_prices`
--
ALTER TABLE `daily_prices`
  ADD CONSTRAINT `daily_prices_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `daily_prices_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `farmer_details`
--
ALTER TABLE `farmer_details`
  ADD CONSTRAINT `farmer_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `farmer_details_ibfk_2` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`farmer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `refund_requests`
--
ALTER TABLE `refund_requests`
  ADD CONSTRAINT `refund_requests_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refund_requests_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refund_requests_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_reports`
--
ALTER TABLE `user_reports`
  ADD CONSTRAINT `user_reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_reports_ibfk_2` FOREIGN KEY (`related_order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_reports_ibfk_3` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `wallets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_ibfk_1` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wallet_transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
