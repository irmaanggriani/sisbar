-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_stockify
CREATE DATABASE IF NOT EXISTS `db_stockify` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_stockify`;

-- Dumping structure for table db_stockify.activities
CREATE TABLE IF NOT EXISTS `activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `activity_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activity_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activities_user_id_foreign` (`user_id`),
  CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=239 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.activities: ~208 rows (approximately)
INSERT INTO `activities` (`id`, `user_id`, `activity_type`, `activity_description`, `created_at`, `updated_at`) VALUES
	(3, 3, 'login', 'User logged in', '2025-09-26 06:26:02', '2025-09-26 06:26:02'),
	(4, 3, 'logout', 'User logged out', '2025-09-26 06:26:29', '2025-09-26 06:26:29'),
	(5, 2, 'login', 'User logged in', '2025-09-26 06:26:42', '2025-09-26 06:26:42'),
	(6, 2, 'logout', 'User logged out', '2025-09-26 06:28:13', '2025-09-26 06:28:13'),
	(9, 3, 'login', 'User logged in', '2025-09-26 06:29:37', '2025-09-26 06:29:37'),
	(10, 3, 'login', 'User logged in', '2025-09-26 06:29:41', '2025-09-26 06:29:41'),
	(11, 3, 'logout', 'User logged out', '2025-09-26 06:31:19', '2025-09-26 06:31:19'),
	(14, 3, 'login', 'User logged in', '2025-09-26 06:33:23', '2025-09-26 06:33:23'),
	(15, 3, 'logout', 'User logged out', '2025-09-26 06:41:14', '2025-09-26 06:41:14'),
	(17, 3, 'login', 'User logged in', '2025-10-07 18:21:14', '2025-10-07 18:21:14'),
	(18, 3, 'login', 'User logged in', '2025-10-07 18:21:18', '2025-10-07 18:21:18'),
	(27, 3, 'login', 'User logged in', '2025-11-23 22:09:17', '2025-11-23 22:09:17'),
	(28, 3, 'logout', 'User logged out', '2025-11-24 00:04:26', '2025-11-24 00:04:26'),
	(29, 2, 'login', 'User logged in', '2025-11-24 00:04:38', '2025-11-24 00:04:38'),
	(30, 2, 'login', 'User logged in', '2025-11-24 00:06:26', '2025-11-24 00:06:26'),
	(31, 2, 'logout', 'User logged out', '2025-11-24 01:06:47', '2025-11-24 01:06:47'),
	(34, 3, 'login', 'User logged in', '2025-11-24 01:07:12', '2025-11-24 01:07:12'),
	(35, 3, 'logout', 'User logged out', '2025-11-24 01:08:28', '2025-11-24 01:08:28'),
	(40, 2, 'login', 'User logged in', '2025-11-24 01:10:01', '2025-11-24 01:10:01'),
	(41, 2, 'login', 'User logged in', '2025-11-24 01:10:34', '2025-11-24 01:10:34'),
	(42, 2, 'login', 'User logged in', '2025-11-24 03:22:15', '2025-11-24 03:22:15'),
	(43, 2, 'logout', 'User logged out', '2025-11-24 03:28:14', '2025-11-24 03:28:14'),
	(46, 3, 'login', 'User logged in', '2025-11-24 03:35:05', '2025-11-24 03:35:05'),
	(47, 3, 'logout', 'User logged out', '2025-11-24 04:05:35', '2025-11-24 04:05:35'),
	(50, 3, 'login', 'User logged in', '2025-11-24 04:40:30', '2025-11-24 04:40:30'),
	(52, 3, 'login', 'User logged in', '2025-11-24 16:14:27', '2025-11-24 16:14:27'),
	(53, 3, 'login', 'User logged in', '2025-11-24 16:15:18', '2025-11-24 16:15:18'),
	(54, 3, 'login', 'User logged in', '2025-11-24 16:19:31', '2025-11-24 16:19:31'),
	(55, 3, 'login', 'User logged in', '2025-11-24 16:20:32', '2025-11-24 16:20:32'),
	(56, 3, 'login', 'User logged in', '2025-11-24 16:20:54', '2025-11-24 16:20:54'),
	(57, 3, 'logout', 'User logged out', '2025-11-24 16:51:14', '2025-11-24 16:51:14'),
	(61, 3, 'login', 'User logged in', '2025-11-24 16:59:31', '2025-11-24 16:59:31'),
	(62, 3, 'logout', 'User logged out', '2025-11-25 02:32:40', '2025-11-25 02:32:40'),
	(64, 10, 'login', 'User logged in', '2025-11-25 02:54:43', '2025-11-25 02:54:43'),
	(65, 10, 'logout', 'User logged out', '2025-11-25 05:07:27', '2025-11-25 05:07:27'),
	(66, 3, 'login', 'User logged in', '2025-11-25 05:15:19', '2025-11-25 05:15:19'),
	(67, 3, 'logout', 'User logged out', '2025-11-25 05:15:38', '2025-11-25 05:15:38'),
	(68, 10, 'login', 'User logged in', '2025-11-25 05:15:49', '2025-11-25 05:15:49'),
	(69, 10, 'logout', 'User logged out', '2025-11-25 06:29:41', '2025-11-25 06:29:41'),
	(70, 2, 'login', 'User logged in', '2025-11-25 06:29:55', '2025-11-25 06:29:55'),
	(71, 2, 'logout', 'User logged out', '2025-11-25 06:36:48', '2025-11-25 06:36:48'),
	(72, 2, 'login', 'User logged in', '2025-11-25 06:36:56', '2025-11-25 06:36:56'),
	(73, 2, 'login', 'User logged in', '2025-11-25 06:50:46', '2025-11-25 06:50:46'),
	(74, 2, 'logout', 'User logged out', '2025-11-25 07:32:44', '2025-11-25 07:32:44'),
	(75, 3, 'login', 'User logged in', '2025-11-25 07:32:54', '2025-11-25 07:32:54'),
	(76, 3, 'logout', 'User logged out', '2025-11-25 07:34:02', '2025-11-25 07:34:02'),
	(77, 2, 'login', 'User logged in', '2025-11-25 07:34:10', '2025-11-25 07:34:10'),
	(78, 2, 'logout', 'User logged out', '2025-11-25 07:46:33', '2025-11-25 07:46:33'),
	(79, 10, 'login', 'User logged in', '2025-11-25 07:46:39', '2025-11-25 07:46:39'),
	(80, 10, 'logout', 'User logged out', '2025-11-25 07:48:08', '2025-11-25 07:48:08'),
	(81, 2, 'login', 'User logged in', '2025-11-25 15:07:50', '2025-11-25 15:07:50'),
	(82, 2, 'logout', 'User logged out', '2025-11-25 15:26:36', '2025-11-25 15:26:36'),
	(83, 3, 'login', 'User logged in', '2025-11-25 15:26:59', '2025-11-25 15:26:59'),
	(84, 3, 'logout', 'User logged out', '2025-11-25 15:36:28', '2025-11-25 15:36:28'),
	(85, 2, 'login', 'User logged in', '2025-11-25 15:36:35', '2025-11-25 15:36:35'),
	(86, 2, 'logout', 'User logged out', '2025-11-25 15:45:25', '2025-11-25 15:45:25'),
	(87, 10, 'login', 'User logged in', '2025-11-25 15:46:25', '2025-11-25 15:46:25'),
	(88, 10, 'logout', 'User logged out', '2025-11-25 15:47:23', '2025-11-25 15:47:23'),
	(89, 2, 'login', 'User logged in', '2025-11-25 15:47:28', '2025-11-25 15:47:28'),
	(90, 2, 'login', 'User logged in', '2025-11-27 03:38:42', '2025-11-27 03:38:42'),
	(91, 2, 'logout', 'User logged out', '2025-11-27 03:38:57', '2025-11-27 03:38:57'),
	(92, 10, 'login', 'User logged in', '2025-11-27 03:39:04', '2025-11-27 03:39:04'),
	(93, 10, 'login', 'User logged in', '2025-11-27 07:30:09', '2025-11-27 07:30:09'),
	(94, 3, 'login', 'User logged in', '2025-11-27 07:51:18', '2025-11-27 07:51:18'),
	(95, 3, 'login', 'User logged in', '2025-11-27 12:31:19', '2025-11-27 12:31:19'),
	(96, 10, 'login', 'User logged in', '2025-11-28 00:48:20', '2025-11-28 00:48:20'),
	(97, 10, 'logout', 'User logged out', '2025-11-28 01:01:07', '2025-11-28 01:01:07'),
	(98, 3, 'login', 'User logged in', '2025-11-28 01:01:13', '2025-11-28 01:01:13'),
	(99, 3, 'login', 'User logged in', '2025-11-29 01:36:26', '2025-11-29 01:36:26'),
	(100, 3, 'logout', 'User logged out', '2025-11-29 01:48:55', '2025-11-29 01:48:55'),
	(101, 3, 'login', 'User logged in', '2025-11-29 01:49:49', '2025-11-29 01:49:49'),
	(102, 3, 'logout', 'User logged out', '2025-11-29 01:57:25', '2025-11-29 01:57:25'),
	(103, 3, 'login', 'User logged in', '2025-11-29 01:57:30', '2025-11-29 01:57:30'),
	(104, 3, 'logout', 'User logged out', '2025-11-29 01:59:29', '2025-11-29 01:59:29'),
	(105, 2, 'login', 'User logged in', '2025-11-29 01:59:36', '2025-11-29 01:59:36'),
	(106, 2, 'logout', 'User logged out', '2025-11-29 02:00:35', '2025-11-29 02:00:35'),
	(107, 10, 'login', 'User logged in', '2025-11-29 02:00:42', '2025-11-29 02:00:42'),
	(108, 10, 'login', 'User logged in', '2025-11-29 06:22:59', '2025-11-29 06:22:59'),
	(109, 8, 'login', 'User logged in', '2025-11-29 07:28:23', '2025-11-29 07:28:23'),
	(110, 8, 'logout', 'User logged out', '2025-11-29 07:42:35', '2025-11-29 07:42:35'),
	(111, 10, 'login', 'User logged in', '2025-11-29 07:42:42', '2025-11-29 07:42:42'),
	(112, 10, 'logout', 'User logged out', '2025-11-29 07:43:00', '2025-11-29 07:43:00'),
	(113, 8, 'login', 'User logged in', '2025-11-29 07:43:13', '2025-11-29 07:43:13'),
	(114, 8, 'login', 'User logged in', '2025-11-29 12:09:48', '2025-11-29 12:09:48'),
	(115, 8, 'logout', 'User logged out', '2025-11-29 12:24:31', '2025-11-29 12:24:31'),
	(116, 10, 'login', 'User logged in', '2025-11-29 12:24:38', '2025-11-29 12:24:38'),
	(117, 10, 'logout', 'User logged out', '2025-11-29 12:47:26', '2025-11-29 12:47:26'),
	(118, 8, 'login', 'User logged in', '2025-11-29 12:47:32', '2025-11-29 12:47:32'),
	(119, 8, 'logout', 'User logged out', '2025-11-29 12:51:54', '2025-11-29 12:51:54'),
	(120, 10, 'login', 'User logged in', '2025-11-29 12:52:17', '2025-11-29 12:52:17'),
	(121, 10, 'login', 'User logged in', '2025-11-29 12:52:21', '2025-11-29 12:52:21'),
	(122, 10, 'logout', 'User logged out', '2025-11-29 12:52:41', '2025-11-29 12:52:41'),
	(123, 8, 'login', 'User logged in', '2025-11-29 12:52:47', '2025-11-29 12:52:47'),
	(124, 8, 'login', 'User logged in', '2025-11-30 15:57:33', '2025-11-30 15:57:33'),
	(125, 8, 'logout', 'User logged out', '2025-11-30 16:02:07', '2025-11-30 16:02:07'),
	(126, 10, 'login', 'User logged in', '2025-11-30 16:02:12', '2025-11-30 16:02:12'),
	(127, 10, 'login', 'User logged in', '2025-12-01 00:02:09', '2025-12-01 00:02:09'),
	(128, 10, 'logout', 'User logged out', '2025-12-01 00:29:53', '2025-12-01 00:29:53'),
	(129, 8, 'login', 'User logged in', '2025-12-01 00:29:59', '2025-12-01 00:29:59'),
	(130, 8, 'logout', 'User logged out', '2025-12-01 00:32:31', '2025-12-01 00:32:31'),
	(131, 2, 'login', 'User logged in', '2025-12-01 00:32:36', '2025-12-01 00:32:36'),
	(132, 2, 'logout', 'User logged out', '2025-12-01 01:16:50', '2025-12-01 01:16:50'),
	(133, 10, 'login', 'User logged in', '2025-12-01 01:16:56', '2025-12-01 01:16:56'),
	(134, 10, 'logout', 'User logged out', '2025-12-01 01:29:13', '2025-12-01 01:29:13'),
	(135, 3, 'login', 'User logged in', '2025-09-26 06:26:02', '2025-09-26 06:26:02'),
	(136, 3, 'logout', 'User logged out', '2025-09-26 06:26:29', '2025-09-26 06:26:29'),
	(137, 2, 'login', 'User logged in', '2025-09-26 06:26:42', '2025-09-26 06:26:42'),
	(138, 2, 'logout', 'User logged out', '2025-09-26 06:28:13', '2025-09-26 06:28:13'),
	(139, 3, 'login', 'User logged in', '2025-09-26 06:29:37', '2025-09-26 06:29:37'),
	(140, 3, 'login', 'User logged in', '2025-09-26 06:29:41', '2025-09-26 06:29:41'),
	(141, 3, 'logout', 'User logged out', '2025-09-26 06:31:19', '2025-09-26 06:31:19'),
	(142, 3, 'login', 'User logged in', '2025-09-26 06:33:23', '2025-09-26 06:33:23'),
	(143, 3, 'logout', 'User logged out', '2025-09-26 06:41:14', '2025-09-26 06:41:14'),
	(144, 3, 'login', 'User logged in', '2025-10-07 18:21:14', '2025-10-07 18:21:14'),
	(145, 3, 'login', 'User logged in', '2025-10-07 18:21:18', '2025-10-07 18:21:18'),
	(146, 3, 'login', 'User logged in', '2025-11-23 22:09:17', '2025-11-23 22:09:17'),
	(147, 3, 'logout', 'User logged out', '2025-11-24 00:04:26', '2025-11-24 00:04:26'),
	(148, 2, 'login', 'User logged in', '2025-11-24 00:04:38', '2025-11-24 00:04:38'),
	(149, 2, 'login', 'User logged in', '2025-11-24 00:06:26', '2025-11-24 00:06:26'),
	(150, 2, 'logout', 'User logged out', '2025-11-24 01:06:47', '2025-11-24 01:06:47'),
	(151, 3, 'login', 'User logged in', '2025-11-24 01:07:12', '2025-11-24 01:07:12'),
	(152, 3, 'logout', 'User logged out', '2025-11-24 01:08:28', '2025-11-24 01:08:28'),
	(153, 2, 'login', 'User logged in', '2025-11-24 01:10:01', '2025-11-24 01:10:01'),
	(154, 2, 'login', 'User logged in', '2025-11-24 01:10:34', '2025-11-24 01:10:34'),
	(155, 2, 'login', 'User logged in', '2025-11-24 03:22:15', '2025-11-24 03:22:15'),
	(156, 2, 'logout', 'User logged out', '2025-11-24 03:28:14', '2025-11-24 03:28:14'),
	(157, 3, 'login', 'User logged in', '2025-11-24 03:35:05', '2025-11-24 03:35:05'),
	(158, 3, 'logout', 'User logged out', '2025-11-24 04:05:35', '2025-11-24 04:05:35'),
	(159, 3, 'login', 'User logged in', '2025-11-24 04:40:30', '2025-11-24 04:40:30'),
	(160, 3, 'login', 'User logged in', '2025-11-24 16:14:27', '2025-11-24 16:14:27'),
	(161, 3, 'login', 'User logged in', '2025-11-24 16:15:18', '2025-11-24 16:15:18'),
	(162, 3, 'login', 'User logged in', '2025-11-24 16:19:31', '2025-11-24 16:19:31'),
	(163, 3, 'login', 'User logged in', '2025-11-24 16:20:32', '2025-11-24 16:20:32'),
	(164, 3, 'login', 'User logged in', '2025-11-24 16:20:54', '2025-11-24 16:20:54'),
	(165, 3, 'logout', 'User logged out', '2025-11-24 16:51:14', '2025-11-24 16:51:14'),
	(166, 3, 'login', 'User logged in', '2025-11-24 16:59:31', '2025-11-24 16:59:31'),
	(167, 3, 'logout', 'User logged out', '2025-11-25 02:32:40', '2025-11-25 02:32:40'),
	(168, 10, 'login', 'User logged in', '2025-11-25 02:54:43', '2025-11-25 02:54:43'),
	(169, 10, 'logout', 'User logged out', '2025-11-25 05:07:27', '2025-11-25 05:07:27'),
	(170, 3, 'login', 'User logged in', '2025-11-25 05:15:19', '2025-11-25 05:15:19'),
	(171, 3, 'logout', 'User logged out', '2025-11-25 05:15:38', '2025-11-25 05:15:38'),
	(172, 10, 'login', 'User logged in', '2025-11-25 05:15:49', '2025-11-25 05:15:49'),
	(173, 10, 'logout', 'User logged out', '2025-11-25 06:29:41', '2025-11-25 06:29:41'),
	(174, 2, 'login', 'User logged in', '2025-11-25 06:29:55', '2025-11-25 06:29:55'),
	(175, 2, 'logout', 'User logged out', '2025-11-25 06:36:48', '2025-11-25 06:36:48'),
	(176, 2, 'login', 'User logged in', '2025-11-25 06:36:56', '2025-11-25 06:36:56'),
	(177, 2, 'login', 'User logged in', '2025-11-25 06:50:46', '2025-11-25 06:50:46'),
	(178, 2, 'logout', 'User logged out', '2025-11-25 07:32:44', '2025-11-25 07:32:44'),
	(179, 3, 'login', 'User logged in', '2025-11-25 07:32:54', '2025-11-25 07:32:54'),
	(180, 3, 'logout', 'User logged out', '2025-11-25 07:34:02', '2025-11-25 07:34:02'),
	(181, 2, 'login', 'User logged in', '2025-11-25 07:34:10', '2025-11-25 07:34:10'),
	(182, 2, 'logout', 'User logged out', '2025-11-25 07:46:33', '2025-11-25 07:46:33'),
	(183, 10, 'login', 'User logged in', '2025-11-25 07:46:39', '2025-11-25 07:46:39'),
	(184, 10, 'logout', 'User logged out', '2025-11-25 07:48:08', '2025-11-25 07:48:08'),
	(185, 2, 'login', 'User logged in', '2025-11-25 15:07:50', '2025-11-25 15:07:50'),
	(186, 2, 'logout', 'User logged out', '2025-11-25 15:26:36', '2025-11-25 15:26:36'),
	(187, 3, 'login', 'User logged in', '2025-11-25 15:26:59', '2025-11-25 15:26:59'),
	(188, 3, 'logout', 'User logged out', '2025-11-25 15:36:28', '2025-11-25 15:36:28'),
	(189, 2, 'login', 'User logged in', '2025-11-25 15:36:35', '2025-11-25 15:36:35'),
	(190, 2, 'logout', 'User logged out', '2025-11-25 15:45:25', '2025-11-25 15:45:25'),
	(191, 10, 'login', 'User logged in', '2025-11-25 15:46:25', '2025-11-25 15:46:25'),
	(192, 10, 'logout', 'User logged out', '2025-11-25 15:47:23', '2025-11-25 15:47:23'),
	(193, 2, 'login', 'User logged in', '2025-11-25 15:47:28', '2025-11-25 15:47:28'),
	(194, 2, 'login', 'User logged in', '2025-11-27 03:38:42', '2025-11-27 03:38:42'),
	(195, 2, 'logout', 'User logged out', '2025-11-27 03:38:57', '2025-11-27 03:38:57'),
	(196, 10, 'login', 'User logged in', '2025-11-27 03:39:04', '2025-11-27 03:39:04'),
	(197, 10, 'login', 'User logged in', '2025-11-27 07:30:09', '2025-11-27 07:30:09'),
	(198, 3, 'login', 'User logged in', '2025-11-27 07:51:18', '2025-11-27 07:51:18'),
	(199, 3, 'login', 'User logged in', '2025-11-27 12:31:19', '2025-11-27 12:31:19'),
	(200, 10, 'login', 'User logged in', '2025-11-28 00:48:20', '2025-11-28 00:48:20'),
	(201, 10, 'logout', 'User logged out', '2025-11-28 01:01:07', '2025-11-28 01:01:07'),
	(202, 3, 'login', 'User logged in', '2025-11-28 01:01:13', '2025-11-28 01:01:13'),
	(203, 3, 'login', 'User logged in', '2025-11-29 01:36:26', '2025-11-29 01:36:26'),
	(204, 3, 'logout', 'User logged out', '2025-11-29 01:48:55', '2025-11-29 01:48:55'),
	(205, 3, 'login', 'User logged in', '2025-11-29 01:49:49', '2025-11-29 01:49:49'),
	(206, 3, 'logout', 'User logged out', '2025-11-29 01:57:25', '2025-11-29 01:57:25'),
	(207, 3, 'login', 'User logged in', '2025-11-29 01:57:30', '2025-11-29 01:57:30'),
	(208, 3, 'logout', 'User logged out', '2025-11-29 01:59:29', '2025-11-29 01:59:29'),
	(209, 2, 'login', 'User logged in', '2025-11-29 01:59:36', '2025-11-29 01:59:36'),
	(210, 2, 'logout', 'User logged out', '2025-11-29 02:00:35', '2025-11-29 02:00:35'),
	(211, 10, 'login', 'User logged in', '2025-11-29 02:00:42', '2025-11-29 02:00:42'),
	(212, 10, 'login', 'User logged in', '2025-11-29 06:22:59', '2025-11-29 06:22:59'),
	(213, 8, 'login', 'User logged in', '2025-11-29 07:28:23', '2025-11-29 07:28:23'),
	(214, 8, 'logout', 'User logged out', '2025-11-29 07:42:35', '2025-11-29 07:42:35'),
	(215, 10, 'login', 'User logged in', '2025-11-29 07:42:42', '2025-11-29 07:42:42'),
	(216, 10, 'logout', 'User logged out', '2025-11-29 07:43:00', '2025-11-29 07:43:00'),
	(217, 8, 'login', 'User logged in', '2025-11-29 07:43:13', '2025-11-29 07:43:13'),
	(218, 8, 'login', 'User logged in', '2025-11-29 12:09:48', '2025-11-29 12:09:48'),
	(219, 8, 'logout', 'User logged out', '2025-11-29 12:24:31', '2025-11-29 12:24:31'),
	(220, 10, 'login', 'User logged in', '2025-11-29 12:24:38', '2025-11-29 12:24:38'),
	(221, 10, 'logout', 'User logged out', '2025-11-29 12:47:26', '2025-11-29 12:47:26'),
	(222, 8, 'login', 'User logged in', '2025-11-29 12:47:32', '2025-11-29 12:47:32'),
	(223, 8, 'logout', 'User logged out', '2025-11-29 12:51:54', '2025-11-29 12:51:54'),
	(224, 10, 'login', 'User logged in', '2025-11-29 12:52:17', '2025-11-29 12:52:17'),
	(225, 10, 'login', 'User logged in', '2025-11-29 12:52:21', '2025-11-29 12:52:21'),
	(226, 10, 'logout', 'User logged out', '2025-11-29 12:52:41', '2025-11-29 12:52:41'),
	(227, 8, 'login', 'User logged in', '2025-11-29 12:52:47', '2025-11-29 12:52:47'),
	(228, 8, 'login', 'User logged in', '2025-11-30 15:57:33', '2025-11-30 15:57:33'),
	(229, 8, 'logout', 'User logged out', '2025-11-30 16:02:07', '2025-11-30 16:02:07'),
	(230, 10, 'login', 'User logged in', '2025-11-30 16:02:12', '2025-11-30 16:02:12'),
	(231, 10, 'login', 'User logged in', '2025-12-01 00:02:09', '2025-12-01 00:02:09'),
	(232, 10, 'logout', 'User logged out', '2025-12-01 00:29:53', '2025-12-01 00:29:53'),
	(233, 8, 'login', 'User logged in', '2025-12-01 00:29:59', '2025-12-01 00:29:59'),
	(234, 8, 'logout', 'User logged out', '2025-12-01 00:32:31', '2025-12-01 00:32:31'),
	(235, 2, 'login', 'User logged in', '2025-12-01 00:32:36', '2025-12-01 00:32:36'),
	(236, 2, 'logout', 'User logged out', '2025-12-01 01:16:50', '2025-12-01 01:16:50'),
	(237, 10, 'login', 'User logged in', '2025-12-01 01:16:56', '2025-12-01 01:16:56'),
	(238, 10, 'logout', 'User logged out', '2025-12-01 01:29:13', '2025-12-01 01:29:13');

-- Dumping structure for table db_stockify.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `activity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.activity_logs: ~0 rows (approximately)

-- Dumping structure for table db_stockify.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.categories: ~10 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	(2, 'ALAT TULIS GAMBAR', NULL, '2025-11-24 03:35:40', '2025-11-24 03:38:53'),
	(3, 'BUKU DAN CATATAN', NULL, '2025-11-24 03:36:42', '2025-11-24 03:36:42'),
	(4, 'CLIPBOARD DAN ALAT TULIS MEJA', NULL, '2025-11-24 03:37:04', '2025-11-24 03:37:04'),
	(5, 'KERTAS DAN FORMULIR', NULL, '2025-11-24 03:37:15', '2025-11-24 03:37:15'),
	(6, 'KLIP JEPIT IKAT', NULL, '2025-11-24 03:37:26', '2025-11-24 03:37:26'),
	(7, 'KOREKSI DAN POTONG', NULL, '2025-11-24 03:37:42', '2025-11-24 03:37:42'),
	(8, 'PENYIMPAN DAN ARSIP', NULL, '2025-11-24 03:37:56', '2025-11-24 03:37:56'),
	(9, 'PEREKAT DAN PENEMPEL', NULL, '2025-11-24 03:38:08', '2025-11-24 03:38:08'),
	(10, 'SURAT DAN PENGIRIMAN', NULL, '2025-11-24 03:38:21', '2025-11-24 03:38:21'),
	(15, 'TINTA DAN CAP', NULL, '2025-11-24 16:35:42', '2025-11-24 16:35:42');

-- Dumping structure for table db_stockify.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_stockify.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.migrations: ~27 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2024_10_30_081445_create_users_table', 2),
	(6, '2024_10_31_040759_create_categories_table', 2),
	(7, '2024_10_31_040845_create_suppliers_table', 2),
	(8, '2024_10_31_040925_create_products_table', 2),
	(9, '2024_10_31_040955_create_product_attributes_table', 2),
	(10, '2024_10_31_041031_create_stock_transactions_table', 2),
	(11, '2024_11_04_100003_create_settings_table', 2),
	(12, '2024_11_13_091123_create_activities_table', 2),
	(13, '2024_11_13_100102_add_stock_recorded_to_products_table', 2),
	(14, '2024_11_13_130615_add_stok_minimum_to_products_table', 2),
	(15, '2024_11_20_075952_add_is_checked_to_stock_transactions', 2),
	(16, '2024_11_22_095649_add_size_and_color_to_product_attributes', 2),
	(20, '2024_11_23_084122_create_activity_logs_table', 3),
	(21, '2025_11_24_065617_update_role_enum_in_users_table', 3),
	(22, '2025_11_24_104608_add_excel_columns_to_products_table', 4),
	(23, '2025_11_24_144636_remove_old_columns_from_products_table', 5),
	(24, '2025_11_24_145305_remove_category_code_from_products_table', 6),
	(25, '2025_11_24_151901_remove_kategori_from_products_table', 7),
	(26, '2025_11_24_153057_remove_supplier_id_from_products_table', 8),
	(27, '2025_11_24_223148_create_requests_table', 9),
	(28, '2025_11_24_224624_update_roles_in_users_table', 10),
	(29, '2025_11_25_090805_alter_stock_transactions_change_date_column', 11),
	(30, '2025_11_27_194348_create_permintaan_table', 12);

-- Dumping structure for table db_stockify.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_stockify.permintaan
CREATE TABLE IF NOT EXISTS `permintaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `keperluan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('menunggu','disetujui','ditolak','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permintaan_user_id_foreign` (`user_id`),
  KEY `permintaan_produk_id_foreign` (`produk_id`),
  CONSTRAINT `permintaan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permintaan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.permintaan: ~4 rows (approximately)
INSERT INTO `permintaan` (`id`, `user_id`, `produk_id`, `jumlah`, `keperluan`, `status`, `created_at`, `updated_at`) VALUES
	(12, 3, 6, 50, '-', 'selesai', '2025-11-27 15:11:06', '2025-11-29 12:52:57'),
	(13, 3, 6, 100, '-', 'ditolak', '2025-11-28 04:07:24', '2025-11-29 12:52:32'),
	(14, 3, 7, 100, 'stok menipis', 'selesai', '2025-11-29 01:58:09', '2025-11-29 12:48:35'),
	(15, 8, 7, 5, 'stok menipis', 'menunggu', '2025-11-30 16:02:02', '2025-11-30 16:02:02');

-- Dumping structure for table db_stockify.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table db_stockify.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_produk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `merk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spesifikasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `harga` decimal(10,2) DEFAULT NULL,
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_jenis` int DEFAULT NULL,
  `jenis_produk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock_recorded` int NOT NULL DEFAULT '0',
  `stok_minimum` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.products: ~3 rows (approximately)
INSERT INTO `products` (`id`, `kode_produk`, `category_id`, `merk`, `spesifikasi`, `ukuran`, `warna`, `specification`, `quantity`, `harga`, `sku`, `no_jenis`, `jenis_produk`, `kode`, `image`, `created_at`, `updated_at`, `stock_recorded`, `stok_minimum`) VALUES
	(5, '111', 10, 'gg', 'q', '4', 'gtg', NULL, 100, 50000.00, '11ggggg', 2, 'C', '2', 'products/6M2zWoqV5Iblh2lhJCpq9UudqMM2DZRGBabvDTa4.jpg', '2025-11-24 16:27:13', '2025-11-29 02:01:27', 0, 10),
	(6, 'TG340', 2, 'TIZO', 'PEN', '1.0 mm', 'HITAM', NULL, 210, 3000.00, 'ATTIZO-7', 7, 'BULPOIN', 'AT', NULL, '2025-11-27 15:10:50', '2025-11-29 02:01:27', 0, 10),
	(7, 'PPL HC 100 QUARTO', 3, 'PAPER', '100', '0.7 mm', 'HITAM', NULL, 100, 5000.00, 'BCPAPE-8', 8, 'HARD COVER BOOK', 'BC', NULL, '2025-11-29 01:38:59', '2025-11-29 02:01:27', 0, 10);

-- Dumping structure for table db_stockify.product_attributes
CREATE TABLE IF NOT EXISTS `product_attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `size` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_attributes_product_id_foreign` (`product_id`),
  CONSTRAINT `product_attributes_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.product_attributes: ~0 rows (approximately)

-- Dumping structure for table db_stockify.requests
CREATE TABLE IF NOT EXISTS `requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `manager_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `requests_user_id_foreign` (`user_id`),
  KEY `requests_product_id_foreign` (`product_id`),
  CONSTRAINT `requests_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.requests: ~0 rows (approximately)

-- Dumping structure for table db_stockify.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `app_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `app_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.settings: ~1 rows (approximately)
INSERT INTO `settings` (`id`, `app_name`, `app_logo`, `created_at`, `updated_at`) VALUES
	(1, 'SISBAR', 'logos/y0S2wd9jg2voO6LTTzCJFWq6XS2KbAvBVteSgDx4.jpg', '2025-11-25 05:07:17', '2025-11-25 15:46:54');

-- Dumping structure for table db_stockify.stock_transactions
CREATE TABLE IF NOT EXISTS `stock_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `type` enum('masuk','keluar') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_checked` tinyint(1) NOT NULL DEFAULT '0',
  `quantity` int NOT NULL,
  `date` datetime NOT NULL,
  `status` enum('pending','diterima','ditolak','dikeluarkan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_transactions_product_id_foreign` (`product_id`),
  KEY `stock_transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `stock_transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.stock_transactions: ~6 rows (approximately)
INSERT INTO `stock_transactions` (`id`, `product_id`, `user_id`, `type`, `is_checked`, `quantity`, `date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
	(4, 5, 3, 'masuk', 0, 100, '2025-11-25 00:00:00', 'pending', NULL, '2025-11-24 17:38:35', '2025-11-24 17:38:35'),
	(14, 6, 3, 'masuk', 0, 100, '2025-11-28 09:14:46', 'pending', NULL, '2025-11-28 02:14:46', '2025-11-28 02:14:46'),
	(16, 6, 3, 'keluar', 0, 90, '2025-11-28 09:22:38', 'dikeluarkan', NULL, '2025-11-28 02:22:38', '2025-11-28 02:22:38'),
	(17, 6, 3, 'masuk', 0, 100, '2025-11-29 08:51:38', 'pending', NULL, '2025-11-29 01:51:38', '2025-11-29 01:51:38'),
	(18, 6, 3, 'masuk', 0, 100, '2025-11-29 08:52:11', 'pending', NULL, '2025-11-29 01:52:11', '2025-11-29 01:52:11'),
	(19, 7, 3, 'masuk', 0, 100, '2025-11-29 08:52:56', 'pending', NULL, '2025-11-29 01:52:56', '2025-11-29 01:52:56');

-- Dumping structure for table db_stockify.suppliers
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.suppliers: ~1 rows (approximately)
INSERT INTO `suppliers` (`id`, `name`, `address`, `phone`, `email`, `created_at`, `updated_at`) VALUES
	(1, 'PT. Fashion Sejati', 'Jalan Cemara', '084444444443', 'fashionsejati@gmial.com', '2025-09-26 06:32:58', '2025-11-25 04:11:07');

-- Dumping structure for table db_stockify.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Direktur','Manajer','Karyawan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_stockify.users: ~5 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `role`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(2, 'Direktur', 'direktur@gmail.com', 'Direktur', '$2y$12$HkQC5X.uPwhqEagxksgNn.wBasxDQJcEcv9va/P4P6h4d8JmBI8fa', NULL, '2025-05-05 23:06:31', '2025-11-24 01:09:51'),
	(3, 'Irma Anggriani', 'irma@gmail.com', 'Karyawan', '$2y$12$3hEyxt4z//3b/MNkDRKnUeqlGN0EjnVL5hoVzPwpVw25Wx.T7p1Ce', NULL, '2025-05-05 23:06:31', '2025-12-01 01:24:12'),
	(8, 'Kania Bella Nastiti', 'karyawan@gmail.com', 'Karyawan', '$2y$12$3aqOZxpnzUpHX53YDMbfmOaVnBcB9LcQWmhn.SbP0NSx3IL4hugxa', NULL, '2025-11-25 02:47:56', '2025-12-01 01:24:30'),
	(10, 'Manajer', 'manajer@gmail.com', 'Manajer', '$2y$12$lNlFIJCtnn/ALiSUkGu2MeDNIMqTphVOqUhX8a1ubx0Z6OOJTAPru', NULL, '2025-11-25 02:53:44', '2025-12-01 01:24:47'),
	(13, 'Selviana Dwi Sari Arsanti', 'selviana@gmail.com', 'Karyawan', '$2y$12$6yn8pJ93H/I/Ru3hdSSfluEHGMWO.9Bx045ohjtYbgHwdfJ0c5YiK', NULL, '2025-12-01 01:26:26', '2025-12-01 01:26:26');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
