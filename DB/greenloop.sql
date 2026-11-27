-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 12:20 PM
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
-- Database: `greenloopone`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `co2_per_kg` decimal(10,0) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `co2_per_kg`, `created_at`) VALUES
(1, 'โทรศัพท์', 14, '2026-11-23 05:50:54'),
(2, 'แท็บเล็ต', 12, '2026-11-23 05:55:18'),
(3, 'โน้ตบุ๊ค', 10, '2026-11-23 05:55:49'),
(4, 'คอมพิวเตอร์ (PC)', 8, '2026-11-23 05:56:18'),
(7, 'สายไฟ', 5, '2026-11-23 06:05:27'),
(9, 'จอมินิเตอร์', 7, '2026-11-23 06:06:02');

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` varchar(200) NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`id`, `title`, `body`, `start_at`, `end_at`, `user_id`) VALUES
(2, 'ssasas', 'asasasas', '2026-11-23 17:50:00', '2026-11-24 17:49:00', 4),
(3, 'asasasas', 'asasasasssss', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 4),
(4, 'zaxaa', 'zaxx', '2026-11-25 12:45:00', '2026-11-25 12:46:00', 4),
(6, 'asasas1111', ' asasasasa111', '2026-11-27 15:38:00', '2026-11-27 15:40:00', 12);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` varchar(200) NOT NULL,
  `is_read` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 4, 'สมาชิกใหม่', 'Silaa สมัครสมาชิก', 1, '2026-11-23 07:31:05'),
(2, 4, 'สมาชิกใหม่', 'dd สมัครสมาชิก', 1, '2026-11-22 17:04:54'),
(3, 4, 'สมาชิกใหม่', 'ee สมัครสมาชิก', 1, '2026-11-22 17:06:20'),
(4, 4, 'สมาชิกใหม่', 'admin2 สมัครสมาชิก', 1, '2026-11-22 17:11:46'),
(5, 4, 'สมาชิกใหม่', 'asdasd สมัครสมาชิก', 1, '2026-11-24 09:04:26'),
(6, 10, 'สมาชิกใหม่', 'asdasd สมัครสมาชิก', 1, '2026-11-24 09:04:26'),
(7, 4, 'สมาชิกใหม่', '$nameHash สมัครสมาชิกแล้ว', 1, '2026-11-24 15:50:21'),
(8, 10, 'สมาชิกใหม่', '$nameHash สมัครสมาชิกแล้ว', 1, '2026-11-24 15:50:21'),
(9, 4, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:27:02'),
(10, 10, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:27:02'),
(11, 12, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 1, '2026-11-27 17:27:02'),
(12, 4, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 0, '2026-11-27 17:27:27'),
(13, 10, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 0, '2026-11-27 17:27:27'),
(14, 12, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 1, '2026-11-27 17:27:27'),
(15, 4, 'สมาชิกใหม่', 'asdasd สมัครสมาชิก', 0, '2026-11-27 17:28:34'),
(16, 10, 'สมาชิกใหม่', 'asdasd สมัครสมาชิก', 0, '2026-11-27 17:28:34'),
(17, 12, 'สมาชิกใหม่', 'asdasd สมัครสมาชิก', 1, '2026-11-27 17:28:34'),
(18, 4, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 0, '2026-11-27 17:30:16'),
(19, 10, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 0, '2026-11-27 17:30:16'),
(20, 12, 'สมาชิกใหม่', 'น้ํายา ถูพื้น สมัครสมาชิก', 0, '2026-11-27 17:30:16'),
(21, 4, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:01'),
(22, 10, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:01'),
(23, 12, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:01'),
(24, 4, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:21'),
(25, 10, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:21'),
(26, 12, 'สมาชิกใหม่', 'asdasdasd สมัครสมาชิก', 0, '2026-11-27 17:32:21'),
(27, 4, 'สมาชิกใหม่', 'asasasas สมัครสมาชิกแล้ว', 0, '2026-11-27 17:33:53'),
(28, 10, 'สมาชิกใหม่', 'asasasas สมัครสมาชิกแล้ว', 0, '2026-11-27 17:33:53'),
(29, 12, 'สมาชิกใหม่', 'asasasas สมัครสมาชิกแล้ว', 0, '2026-11-27 17:33:53'),
(30, 4, 'สมาชิกใหม่', 'rr สมัครสมาชิกแล้ว', 0, '2026-11-27 17:35:20'),
(31, 10, 'สมาชิกใหม่', 'rr สมัครสมาชิกแล้ว', 0, '2026-11-27 17:35:20'),
(32, 12, 'สมาชิกใหม่', 'rr สมัครสมาชิกแล้ว', 0, '2026-11-27 17:35:20'),
(33, 4, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:36:27'),
(34, 10, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:36:27'),
(35, 12, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:36:27'),
(36, 4, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:38:12'),
(37, 10, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:38:12'),
(38, 12, 'สมาชิกใหม่', 'xx สมัครสมาชิก', 0, '2026-11-27 17:38:12'),
(39, 4, 'สมาชิกใหม่', 'asasasas สมัครสมาชิก', 0, '2026-11-27 17:40:28'),
(40, 10, 'สมาชิกใหม่', 'asasasas สมัครสมาชิก', 0, '2026-11-27 17:40:28'),
(41, 12, 'สมาชิกใหม่', 'asasasas สมัครสมาชิก', 0, '2026-11-27 17:40:28');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subtotal` decimal(10,0) NOT NULL,
  `points_used` int(11) NOT NULL,
  `discount_amount` decimal(10,0) NOT NULL,
  `shipping_address` varchar(200) NOT NULL,
  `status` enum('pending','approved','','') NOT NULL DEFAULT 'pending',
  `payment_slip_path` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `subtotal`, `points_used`, `discount_amount`, `shipping_address`, `status`, `payment_slip_path`, `created_at`) VALUES
(18, '261122718', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 17:56:38'),
(19, '261122764', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 17:57:47'),
(20, '261122208', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 18:01:32'),
(22, '261122314', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 18:13:27'),
(23, '261122930', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 18:16:31'),
(24, '261123679', 8, 950, 0, 0, '', 'approved', '', '2026-11-23 14:52:48'),
(25, '261123748', 8, 950, 0, 0, 'asasasa', 'approved', '', '2026-11-23 15:18:55'),
(26, '261123290', 8, 950, 0, 0, 'zazazaz', 'approved', '', '2026-11-23 15:22:53'),
(27, '261123989', 8, 950, 10, 1, 'sdadas', 'approved', '', '2026-11-23 15:24:10'),
(28, '261123340', 8, 950, 0, 0, 'aasasas', 'approved', '', '2026-11-23 15:32:56'),
(29, '261123896', 8, 950, 0, 0, 'zazazaza', 'approved', '', '2026-11-23 15:37:04'),
(30, '261123801', 8, 950, 0, 0, 'adasdasdas', 'approved', '', '2026-11-23 15:41:52'),
(31, '261123305', 8, 950, 0, 0, 'AASASAS', 'approved', 'upload/', '2026-11-23 15:43:40'),
(32, '261123521', 8, 950, 0, 0, 'ADASDSADA', 'approved', 'upload/', '2026-11-23 15:47:09'),
(33, '261123145', 8, 950, 0, 0, 'sasasas', 'approved', 'upload/', '2026-11-23 15:49:03'),
(34, '261123996', 8, 950, 0, 0, 'dafaf', 'approved', 'upload/', '2026-11-23 16:57:02'),
(35, '261123186', 8, 11, 0, 0, 'asasasas', 'approved', '/upload', '2026-11-23 16:58:06'),
(36, '261123414', 8, 950, 0, 0, 'aaaaa', 'approved', '../upload/', '2026-11-23 17:00:23'),
(37, '261123793', 8, 4, 0, 0, 'sssssss', 'approved', 'upload/82115515ececc81ead368c42be9ad9cd2e706e67', '2026-11-23 17:29:32'),
(38, '261123793', 8, 39, 0, 0, 'asadadad', 'approved', '', '2026-11-23 17:31:58'),
(39, '261123770', 8, 12, 0, 0, 'aasaqqqqqqq', '', '', '2026-11-23 17:33:24'),
(40, '261123933', 8, 11, 0, 0, 'sdsssdsd', 'approved', 'upload/7efde3fdade6a50a2e8cb4e811d5e11e2e706e67', '2026-11-23 17:34:45'),
(41, '261123368', 8, 2, 0, 0, 'asasasasa', '', 'upload/c7b581f95e125502d4283a257c137ab82e706e67', '2026-11-23 17:36:32'),
(42, '20261125722', 8, 2, 0, 0, 'asasasa', 'approved', 'upload/', '2026-11-25 13:21:48'),
(43, '20261125278', 8, 10, 0, 0, 'sdsdsdsds', 'approved', 'upload/', '2026-11-25 13:30:30'),
(44, '20261125832', 8, 10, 0, 0, 'sdsdsdsdsd', 'approved', 'upload/', '2026-11-25 13:33:14'),
(45, '20261125506', 8, 10, 0, 0, 'sdsdsdsdsd', 'approved', 'upload/', '2026-11-25 13:33:36'),
(46, '20261125787', 8, 11, 100, 10, 'wdwdwdwd', 'approved', 'upload/', '2026-11-25 13:53:39'),
(47, '20261125560', 8, 4, 10, 1, 'zaxsxaax', 'approved', 'upload/', '2026-11-25 13:56:24'),
(48, '20261125337', 8, 1, 20, 2, 'sdsdsdsd', 'approved', 'upload/', '2026-11-25 13:57:37'),
(50, '261127676', 8, 11, 50, 5, 'sdsdsd', 'pending', 'upload/8595c802b8ae2a793e792716fe0c00302e706e67', '2026-11-27 17:04:32'),
(51, '261127190', 8, 1, 20, 2, 'sqsqs', 'pending', 'upload/daf26a8f63d703e3f6d3981233a92c172e706e67', '2026-11-27 17:06:00'),
(52, '261127488', 8, 1, 50, 5, 'ssdsdsds', 'pending', 'upload/073c01cf7e38c2a44f7b7809f2995ae22e706e67', '2026-11-27 17:08:13'),
(53, '261127604', 8, 1, 10, 1, 'sasasas', 'pending', 'upload/f8216b62eb10d6faab8c93b277aac5832e706e67', '2026-11-27 17:11:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders_items`
--

CREATE TABLE `orders_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,0) NOT NULL,
  `eco_impact` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders_items`
--

INSERT INTO `orders_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `unit_price`, `eco_impact`) VALUES
(15, 18, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ'),
(16, 19, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ'),
(17, 20, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ'),
(18, 22, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ'),
(19, 23, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ'),
(20, 24, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(21, 25, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(22, 26, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(23, 27, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(24, 28, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(25, 29, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(26, 30, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(27, 31, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(28, 32, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(29, 33, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(30, 34, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(31, 35, 1, 'PSU 650w', 12, 950, 'ประหยัดไฟ'),
(32, 36, 1, 'PSU 650w', 1, 950, 'ประหยัดไฟ'),
(33, 37, 1, 'PSU 650w', 5, 950, 'ประหยัดไฟ'),
(34, 38, 1, 'PSU 650w', 42, 950, 'ประหยัดไฟ'),
(35, 39, 1, 'PSU 650w', 13, 950, 'ประหยัดไฟ'),
(36, 40, 1, 'PSU 650w', 12, 950, 'ประหยัดไฟ'),
(37, 41, 1, 'PSU 650w', 3, 950, 'ประหยัดไฟ'),
(38, 42, 1, 'PSU 650w', 3, 950, ' ประหยัดไฟ'),
(39, 43, 1, 'PSU 650w', 11, 950, ' ประหยัดไฟ'),
(40, 44, 1, 'PSU 650w', 11, 950, ' ประหยัดไฟ'),
(41, 45, 1, 'PSU 650w', 11, 950, ' ประหยัดไฟ'),
(42, 46, 1, 'PSU 650w', 12, 950, ' ประหยัดไฟ'),
(43, 47, 1, 'PSU 650w', 5, 950, ' ประหยัดไฟ'),
(44, 48, 1, 'PSU 650w', 2, 950, ' ประหยัดไฟ'),
(46, 50, 1, 'PSU 650w', 12, 950, 'ประหยัดไฟ'),
(47, 51, 1, 'PSU 650w', 2, 950, 'ประหยัดไฟ'),
(48, 52, 1, 'PSU 650w', 2, 950, 'ประหยัดไฟ'),
(49, 53, 1, 'PSU 650w', 2, 950, 'ประหยัดไฟ');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price_thb` decimal(10,0) NOT NULL,
  `stock` int(11) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `description` text NOT NULL,
  `image_path` text NOT NULL,
  `eco_impact` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price_thb`, `stock`, `is_active`, `description`, `image_path`, `eco_impact`, `created_at`) VALUES
(1, 'PSU 650w', 950, 43, 1, 'พาวเวอร์ซัพพลาย 650w', '', 'ประหยัดไฟ', '2026-11-22 17:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `recycles`
--

CREATE TABLE `recycles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `delivery_type` enum('self','pickup','','') NOT NULL,
  `address` varchar(200) NOT NULL,
  `status` enum('done','pending','rejected','') NOT NULL DEFAULT 'pending',
  `co2_kg` int(11) NOT NULL,
  `weight_kg` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `points` int(11) NOT NULL,
  `item_name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recycles`
--

INSERT INTO `recycles` (`id`, `user_id`, `delivery_type`, `address`, `status`, `co2_kg`, `weight_kg`, `category_id`, `points`, `item_name`, `image`, `created_at`) VALUES
(1, 1, 'pickup', 'tcc', 'rejected', 7, 1, 9, 20, 'จอทีวี', '', '2026-11-24 09:46:45'),
(2, 8, 'pickup', 'zaxs', 'rejected', 14, 2, 9, 40, 'จอทีวี', '', '2026-11-24 09:46:45'),
(3, 8, 'pickup', 'sasasa', 'rejected', 0, 3, 7, 0, 'asasas', '', '2026-11-24 09:46:45'),
(4, 8, 'pickup', 'qqsqsqsq', 'rejected', 0, 1, 7, 0, 'จอทีวี', '', '2026-11-24 09:46:45'),
(5, 8, 'pickup', 'sdadad', 'rejected', 0, 1, 9, 0, 'sdada', '', '2026-11-24 09:46:45'),
(6, 8, 'pickup', 'zaxaxa', 'rejected', 0, 1, 9, 0, 'ewew', '', '2026-11-24 09:46:45'),
(7, 8, 'pickup', 'ererer', 'rejected', 0, 2, 7, 0, 'dff', '', '2026-11-24 09:46:45'),
(8, 8, 'pickup', 'wddw', 'rejected', 0, 233, 7, 0, 'adad', '', '2026-11-24 09:46:45'),
(9, 8, 'pickup', 'ddddd', 'rejected', 0, 112, 9, 0, 'dww', 'dbd963c4cfc2cc2b310a14a2e763850e2e706e67', '2026-11-24 09:46:45'),
(10, 3, 'pickup', 'asdasdasd', 'rejected', 10000, 2000, 7, 40000, 'asdasdasd', '255e6225b8fcdb0475968cc453c267f72e706e67', '2026-11-24 09:51:36'),
(11, 8, 'pickup', 'aaaaa', 'done', 854, 122, 9, 2440, 'จอทีวี', '', '2026-11-25 12:52:21'),
(12, 8, 'pickup', 'dsdsd', 'rejected', 77, 11, 9, 220, 'หหหห', 'f6b8e4cfe20ba0b793fcffb0e22ee49f2e706e67', '2026-11-25 13:01:25'),
(13, 8, '', '', 'done', 0, 0, 3, 0, '', '20177e8c9a9c379b1cd17d0b6fc2ab672e706e67', '2026-11-27 17:14:55'),
(14, 8, 'self', 'wwwwwww', 'done', 10, 2, 7, 40, 'cord', 'b7c6b820b446f901701fe0f57808d1492e706e67', '2026-11-27 17:19:42'),
(15, 3, 'pickup', 'asdasdasdasd', 'done', 133, 19, 9, 380, 'asdasdasda', 'b1815d1c4d0a8d4053c7ed6bc6a49a132e706e67', '2026-11-27 17:22:32'),
(16, 3, 'self', 'ฟหกฟหกฟก', 'done', 95, 19, 7, 380, 'ฟหกฟหกฟก', '5124ad71684c456fd9a06c4ba479f8c62e706e67', '2026-11-27 17:26:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `password` varchar(200) NOT NULL,
  `question` varchar(200) NOT NULL,
  `answer` varchar(200) NOT NULL,
  `status` enum('active','suspended','','') NOT NULL,
  `role` enum('user','admin','','') NOT NULL,
  `points` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `question`, `answer`, `status`, `role`, `points`) VALUES
(1, 'Silaa', 's@gmail.coms', '0627984403', '$2y$10$4bV6ayxJkh37pJbxy9jfYuPDH5KqbMg1UbOqXw2/a2RNxeKp1k82e', 'สัตว์เลี้ยง', '$2y$10$R.h2os5WZJZ2Lv2KHBv0..CuVVFoSZXnVhGP8eXtGkng5mdgzP6Z2', 'active', 'user', 20),
(3, 'aaa', 'a@gmail.com', '0932461284', '$2y$10$qk.lLpPaaoDmW8wBJluKi.VfPNTNJlALUuG9i8OjUKmCeCMF.scQy', 'สัตว์เลี้ยง', '$2y$10$mSOQyYfhWzKnyQE9QaxvBOF41HIwDjvfOYeg18paUWbLo.yzx1r0a', 'active', 'user', 40760),
(4, 'admin', 'admin@gmail.com', '0932461284', '$2y$10$PM9olL9QOfHiLQfBfuaE3.zcXGC3YVVoBCAPLMULTLOXQABkKdrmi', 'สัตว์เลี้ยง', '$2y$10$yqJhuVmc31lS65RgAb/hr.P5j2c9jJq7PQM8oBup.NSt6wxEv2D6y', 'active', 'admin', 0),
(5, 'Silaa', 'sila@gmail.com', '0627984402', '$2y$10$t/hEmWseI6lQbdEtFhAUCu02cibpeyrwGBTbZoS6pZHQ/O8xcUX9K', 'สัตว์เลี้ยง', '$2y$10$HCdSJjIGGxz2Vb.Atq3OAeT4ULogRmHUCrAZ6CZd7sS.rIQFhoaEG', 'active', 'user', 0),
(6, 'dd', 'dd@gmail.com', '0627984402', '$2y$10$iQwxw.UihP14ngHgBSr5kelDgAvlGGewavV739.4k.wqEhID/gmeu', '', '$2y$10$xe.qroeBfcRLu/Ty4EURgeXPS6ASeyBXxVifWHFxkmjCxSfJucCpW', 'active', 'user', 0),
(8, 'eeaaww', 'ee@gmail.com', '0627984402', '$2y$10$Lnb7/PBSPIPW5WzcMqtevejkecykdloJK5AV.FjINFMPUzpjky0nu', 'สัตว์เลี้ยง', '$2y$10$oaAbTY09Y/ltXenG2aBxtO3TcmXJKmgFMG7VCmmyzAZgIKbMbJSHq', 'active', 'user', 25520),
(10, 'admin2', 'admin2@gmail.com', '0623502849', '$2y$10$.utdSPPrmgorYNBedIIzneCHvx1rjv./gafIpuaW.HH7iO6Hzm3wy', 'สัตว์เลี้ยง', '$2y$10$WZfffX5.u37IHXIfw/FmgexGOpHWVAs62Lk0QQNbhrvpIE5rDSQwO', 'active', 'admin', 0),
(11, 'asdasd', 'asdasd@gmail.com', '0623502847', '$2y$10$zUvDH7RQ3G.1We0FxsypUO3/mfQhchFnmZwoxeMLyddWer2dxwTeC', 'สัตว์เลี้ยง', '$2y$10$QVxXu0OYdd49XeKdwnSloe9q21KyofI/7XWTyD8FVzeyWDLX13CQu', 'active', 'user', 0),
(12, 'nm', 'nm@gmail.com', '0932461284', '$2y$10$PCMYJDgme0stpDcTLR/R2O57/5MHGtCWMDYuQp/cJqsxYfy0h4Hom', 'สัตว์เลี้ยง', '$2y$10$/TkCCwausyhKsQ.35sXrTORnZEmCbedwYM6dTgLJhqvQSXTV0ljRi', 'active', 'admin', 0),
(15, 'asdasdasd', 'asdasdasd@gmail.com', '0624895432', '$2y$10$gOA0aoXd/yJuh7DDh5gT/eDmuXuolW5bIH/lsAhUV/U7KjIZ9kGrm', 'สัตว์เลี้ยง', '$2y$10$bIpDFGu7EnLB0PPKtp4k.eq9ZwQixkQourRZaJagl4VTGH6J5rThu', 'active', 'user', 0),
(16, 'น้ํายา ถูพื้น', 'thuphunnaya@gmail.com', '0932461284', '$2y$10$BQB4vIDuUwzHg/s5klR7A.1wsXT.OoDS2Vyv.ynz1PuV80vqiQ.eO', 'สัตว์เลี้ยง', '$2y$10$BK.v0WEs6BmJ4j8xvlC81ut1OnHwqeQtsinGBmilgYWpqcXezWXtC', 'active', 'user', 0),
(18, 'asdasd', 'asdf@gmail.com', '0623502849', '$2y$10$olUGJ74JIRM1D4q9BF4XFOUpTv4ckPUaPeWy/dj0C46BpwxZkps7q', 'สัตว์เลี้ยง', '$2y$10$CD8OreXoAQ8Pg38i7cIdXuPtnnCHhWAaI9xMWVi8VyE7YzcUETtza', 'active', 'user', 0),
(19, 'น้ํายา ถูพื้น', 'asdfg@gmail.com', '0654879741', '$2y$10$YJo5wa/WyEkI6NjdZmkOUe2AzMWg5FBFw2O5BkvlMrt6c0OuH9ixi', 'สัตว์เลี้ยง', '$2y$10$54TXVwz1eqKnYOfUTWXqbeN3EsGtrmgUFUU1w5.YKgKoSW0397eQu', 'active', 'user', 0),
(20, 'asdasdasd', 'zxczxczxc@gmail.com', '0623514879', '$2y$10$yATTXwCI8r6YSYodoD4l6uSTmLguLP13/kPwNjsqH0jFi5kZCYopy', 'สัตว์เลี้ยง', '$2y$10$pL2IYnI34w/HJ6Y0q2pj0u6uW9SMMqA4yYCxkiKy6rxcLUH1Bq13y', 'active', 'user', 0),
(22, 'asdasdasd', '84651sadasd@gmail.com', '0623514879', '$2y$10$UkqvRfNNvH.RJ.O.dy7nEOHQ0V8F/80b2Xe6GO8cTXD0y3DuS2Lf2', 'สัตว์เลี้ยง', '$2y$10$1pMzxTs2rFxj2luYENrP2e.ZhGQXbv660ea4W0ud214/p5gSjf9Nq', 'active', 'user', 0),
(23, 'asasasas', 'qq@gmail.com', '0627984402', '$2y$10$BwDxDgJJC0YS8SBiIxPvTOd/mBXp9W3I4pjip3YxMa4YEEmIbmrUS', 'สัตว์เลี้ยง', '$2y$10$UoX.jx7Syc/PCVt2vgjQFeLEbd1tnp5yXsFf2gQzpac1w0.YZfoh6', 'active', 'user', 0),
(24, 'rr', 'rr@gmail.com', '0627984402', '$2y$10$gxEyqAFmo3WSDVw4EU9AxuN.NUBZeYq.vjrQtkW34G00ztX3071RC', 'สัตว์เลี้ยง', '$2y$10$f.jiPhbjiXsXwD0V.IXJMetjs0I3VGf8DcQDEG7zsTvTqUmFWU/5e', 'active', 'user', 0),
(25, 'xx', 'xx@gmail.com', '0627984402', '$2y$10$eeJfmawu6ikz1eNJyFvwO.Exb7.uWH3G/wiUb2vQosX5pe/Q803SC', 'สัตว์เลี้ยง', '$2y$10$9gpGgLARlO5xpGFhdB4J7.bk3TQQvYckAxa6UOZnf.OcJ5UyyK3ge', 'active', 'user', 0),
(26, 'xx', 'cc@gmail.com', '0627984402', '$2y$10$MVaZs9OVW29IW2QPyHM.yOAcPTCXHqkvPXavujRZ5J5JNBkPbl8OO', 'สัตว์เลี้ยง', '$2y$10$LsH5SnfGH8VzSd4ah3ZgF.p3W21IQSo30QtzXeFNeyJ7/ICoHq7fm', 'active', 'user', 0),
(27, 'asasasas', 'bb@gmail.com', '0627984402', '$2y$10$5LWA8QdnVv1.AaNHAsEQZu0DpQG8r6MrYDvboew5QVoe4bxAp.jxa', 'สัตว์เลี้ยง', '$2y$10$XvUmB.xHtXqYKlGZchYSQek4yDNxRoqNXN7LZEYItNuJ3014d0Zi6', 'active', 'user', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders_items`
--
ALTER TABLE `orders_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recycles`
--
ALTER TABLE `recycles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `orders_items`
--
ALTER TABLE `orders_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `recycles`
--
ALTER TABLE `recycles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contents`
--
ALTER TABLE `contents`
  ADD CONSTRAINT `contents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders_items`
--
ALTER TABLE `orders_items`
  ADD CONSTRAINT `orders_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `orders_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `recycles`
--
ALTER TABLE `recycles`
  ADD CONSTRAINT `recycles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
