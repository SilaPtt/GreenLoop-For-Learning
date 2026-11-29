-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 12:34 PM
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
-- Database: `greenloop`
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
(1, 'โทรศัพท์', 14, '2026-11-29 14:27:16'),
(2, 'โน้ตบุ๊ค', 10, '2026-11-29 14:27:16'),
(3, 'สายไฟ', 7, '2026-11-29 14:27:18'),
(4, 'ขยะอิเล็กทรอนิกส์', 15, '2026-11-29 14:27:18');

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
(14, 'tccc', 'tccc', '2026-11-29 14:56:00', '2026-11-29 14:58:00', 1),
(15, '11111', 'tccc', '2026-11-29 14:57:00', '2026-11-29 14:58:00', 1),
(16, 'zzzzz', 'tccc', '2026-11-29 14:58:00', '2026-11-29 14:59:00', 1),
(17, 'dssdsd', 'sdsdsd', '2026-11-29 14:59:00', '2026-11-29 14:00:00', 1),
(18, 'dssdsdsdasda', 'sdsdsd', '2026-11-29 14:59:00', '2026-11-29 14:03:00', 1),
(20, 'c', 'tccc', '2026-11-29 15:01:00', '2026-11-29 15:03:00', 1),
(22, 'tcc', 'tcchappy', '2026-11-29 18:20:00', '2026-11-29 18:23:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_read` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `message`, `user_id`, `is_read`, `created_at`) VALUES
(1, 'สมาชิกใหม่', 'Sila สมัครสมาชิก', 1, 1, '2026-11-29 14:18:51'),
(2, 'สมาชิกใหม่', 'qq สมัครสมาชิก', 1, 1, '2026-11-29 14:23:22'),
(3, 'สมาชิกใหม่', 'aaa สมัครสมาชิก', 1, 1, '2026-11-29 14:43:25'),
(4, 'สมาชิกใหม่', 'admin2 สมัครสมาชิก', 1, 1, '2026-11-29 16:47:11'),
(5, 'สมาชิกใหม่', 'Sila สมัครสมาชิก', 1, 1, '2026-11-29 18:12:08'),
(6, 'สมาชิกใหม่', 'Sila สมัครสมาชิก', 4, 0, '2026-11-29 18:12:08');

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
  `discount` int(11) NOT NULL,
  `shipping_address` varchar(200) NOT NULL,
  `status` enum('pending','approved','','') NOT NULL DEFAULT 'pending',
  `payment_slip_path` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `subtotal`, `points_used`, `discount`, `shipping_address`, `status`, `payment_slip_path`, `created_at`) VALUES
(1, '20261129466', 2, 950, 10, 9, '', 'approved', 'upload/c6616878437e50a8773e7f024069e9542e6a7067', '2026-11-29 15:37:54'),
(2, '20261129921', 2, 950, 10, 9, 'dfdfdfdfdfdf', 'approved', 'upload/992a2201805299687b904c9dbbd3d40b2e6a7067', '2026-11-29 15:42:49'),
(3, '20261129872', 2, 950, 10, 9, 'dfdfdfdfdfdf', 'approved', 'upload/9e61cb76b83ee3e150f18d9cd5fadf9e2e6a7067', '2026-11-29 15:43:17'),
(4, '20261129611', 2, 950, 10, 1, 'asasas', 'approved', 'upload/151f5a17a6e60dc7f5cb4cb85713c4dd2e6a7067', '2026-11-29 15:46:19'),
(5, '20261129727', 3, 949, 0, 0, 'asdasdasdasd', 'approved', 'upload/21bbb0e5a175523be30f6d48522455b42e706e67', '2026-11-29 15:50:15'),
(6, '20261129119', 3, 949, 0, 0, 'asdasdad', 'approved', 'upload/d78fb0bd37394dc71d675bda1973d1a72e706e67', '2026-11-29 15:58:24'),
(7, '20261129258', 3, 68, 0, 0, 'sadasd', 'approved', 'upload/4d72d616192d4cc08b307b7e2b1709512e706e67', '2026-11-29 15:58:52'),
(8, '20261129639', 3, 95, 0, 0, 'asdasda', 'approved', 'upload/8a15eaf81d5b1b7b693edff8745bccf22e706e67', '2026-11-29 15:59:15'),
(9, '20261129388', 3, 95, 0, 0, 'asdasdasd', 'approved', 'upload/8203fa3543f92098a06db1ce33efc1152e706e67', '2026-11-29 16:02:01'),
(10, '20261129213', 2, 95, 0, 0, 'qwqw', 'approved', 'upload/25ec35e33b913682fd8ff387057204da2e6a7067', '2026-11-29 16:02:20'),
(11, '20261129921', 2, 950, 40, 4, 'dfsfs', 'approved', 'upload/ec44731087807c8a262b4d453075c6ba2e6a7067', '2026-11-29 16:04:25'),
(12, '20261129165', 3, 94, 399970, 39, 'asdasdasdasd', 'approved', 'upload/e8d8f99d975a4e5ced2a6cc5eef981a12e706e67', '2026-11-29 17:01:31'),
(13, '20261129308', 3, 950, 200, 20, 'asdasd', 'approved', 'upload/7641380f79473993d1e040c1f6c6aeb72e706e67', '2026-11-29 17:06:31'),
(14, '20261129338', 3, 94, 3830, 383, 'asdasdasd', 'approved', 'upload/92bd62af14f0d9fc090c3cd8ae63257f2e706e67', '2026-11-29 17:07:20'),
(15, '20261129316', 3, 9, 20, 2, '512', 'approved', 'upload/c5cfdb8d38f3902f62148a93f09013b12e706e67', '2026-11-29 17:12:07'),
(16, '20261129476', 5, 11, 0, 0, 'tcc', 'approved', 'upload/2afee8944c49278c4c0fd5464d07cf742e6a7067', '2026-11-29 18:14:32'),
(17, '20261129869', 5, 1, 40, 4, 'tcc', 'approved', 'upload/8e3a24e95cf4ab8b212d6285c0cfcb4c2e6a7067', '2026-11-29 18:21:17');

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
  `eco_impact` varchar(200) NOT NULL,
  `unit_price` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders_items`
--

INSERT INTO `orders_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `eco_impact`, `unit_price`) VALUES
(1, 1, 2, 'PSU 650W', 10, '', 950),
(2, 2, 2, 'PSU 650W', 2, '', 950),
(3, 3, 2, 'PSU 650W', 2, '', 950),
(4, 4, 2, 'PSU 650W', 12, '', 950),
(5, 5, 2, 'PSU 650W', 100, '', 950),
(6, 6, 2, 'PSU 650W', 100, '', 950),
(7, 7, 2, 'PSU 650W', 72, '', 950),
(8, 8, 2, 'PSU 650W', 100, '', 950),
(9, 9, 2, 'PSU 650W', 100, '', 950),
(10, 10, 2, 'PSU 650W', 100, '', 950),
(11, 11, 2, 'PSU 650W', 1, '', 950),
(12, 12, 1, 'PSU 650W', 99, '', 950),
(13, 13, 2, 'PSU 650W', 1, '', 950),
(14, 14, 2, 'PSU 650W', 99, '', 950),
(15, 15, 2, 'PSU 650W', 10, '', 950),
(16, 16, 2, 'PSU 650W', 12, '', 950),
(17, 17, 2, 'PSU 650W', 2, '', 950);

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
  `description` varchar(200) NOT NULL,
  `image` text NOT NULL,
  `eco_imapact` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price_thb`, `stock`, `is_active`, `description`, `image`, `eco_imapact`, `created_at`) VALUES
(1, 'PSU 650W', 950, 1000, 1, 'พาวเวอร์ซัพพลาย 650 วัตต์', '', 'ประหยัดไฟ', '2026-11-29 15:27:17'),
(2, 'PSU 650W', 950, 876, 1, 'พาวเวอร์ซัพพลาย 650 วัตต์', '', 'ประหยัดไฟ', '2026-11-29 15:27:18');

-- --------------------------------------------------------

--
-- Table structure for table `recycles`
--

CREATE TABLE `recycles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(200) NOT NULL,
  `category_id` int(11) NOT NULL,
  `delivery_type` enum('pickup','self','','') NOT NULL,
  `address` varchar(200) NOT NULL,
  `weight_kg` int(11) NOT NULL,
  `co2_kg` decimal(10,0) NOT NULL,
  `image` varchar(220) NOT NULL,
  `status` enum('pending','done','rejected','') NOT NULL,
  `points` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recycles`
--

INSERT INTO `recycles` (`id`, `user_id`, `item_name`, `category_id`, `delivery_type`, `address`, `weight_kg`, `co2_kg`, `image`, `status`, `points`, `created_at`) VALUES
(1, 2, 'แรม', 4, 'pickup', 'ะแแ', 2, 30, '856a9a1f9c61debdfc39d3f1b5f58b572e6a7067', 'done', 40, '2026-11-29 14:31:16'),
(2, 3, 'สายแลนด์ สภาพดี', 3, 'self', '40/50 บางใหญ่ นนทบุรี 11140', 200, 1400, '5156c71f2b0885728de5f4be4eac9ec02e706e67', 'done', 4000, '2026-11-29 16:49:57'),
(3, 3, 'สายแลนด์ สภาพดี', 3, 'self', '40/50 TCC', 20000, 140000, '15d7b618c8bda31fc149120849b8ef3f2e706e67', 'done', 400000, '2026-11-29 16:54:21'),
(4, 3, '1234', 3, 'self', '321321', 198, 1386, '9aaa4d15dacdb4420df0bfd1a6fd301a2e706e67', 'done', 3960, '2026-11-29 17:11:33'),
(5, 5, 'iphone 18', 1, 'pickup', 'tcc', 2, 28, '780ac1b48638c54f8816f3ec9f61f3d02e6a7067', 'done', 40, '2026-11-29 18:13:35');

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
  `role` enum('admin','user','','') NOT NULL DEFAULT 'user',
  `points` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `question`, `answer`, `status`, `role`, `points`) VALUES
(1, 'Sila', 'Sila@gmail.com', '0932461284', '$2y$10$p7hDFG1y6v4PwwzbQc9DdeRhWKwYSiYZ7EFl9fFQ9pP3HThy3hxp2', 'สัตว์เลี้ยง', '$2y$10$q6/IkkyvaPYgPP7SzaLYSe/a/6e4SCOYo61MRfIauFcCYWozY0MHa', 'active', 'admin', 0),
(2, 'qqasasa', 'qq@gmail.com', '', '$2y$10$F1QnYuC/5stgUJVEn0lbSu7JcTv95gBbf.0alTbQoyCZFGKAxkrOa', 'สัตว์เลี้ยง', '$2y$10$3xzGe0WquYNIgRudc3ZfbOfYjFzM5u13/V6Rh/nL8LwDIjxbOYzye', 'active', 'user', 0),
(3, 'aaa', 'a@gmail.com', '0932461284', '$2y$10$wVzCbfgy5l1DnhoTWkU2pelyDWE49YVkoP.tGD.jYvZt.dtfbP1x2', 'สัตว์เลี้ยง', '$2y$10$.pVIte/Jz7y/1lWA9DNmzunSOV9qkpOZEIx/WJESLW2pxmaqKKDuW', 'active', 'user', 3940),
(4, 'admin2', 'admin2@gmail.com', '0932461284', '$2y$10$Ux.SLP2PrOALWVEZk2EhUOeSGIn/m0B.8uPXElxTduD2d4gRHkzEa', 'สัตว์เลี้ยง', '$2y$10$pcLnV/qRcSD4ARNqjm4CwuocyKrMyQfLKaKdTcA2hoq9Or5m0TQ3G', 'active', 'admin', 0),
(5, 'Silazaza', 'Sila122@gmail.com', '', '$2y$10$8F8FOoKP352HXoJ2d/MFTu4HgbkYXM.y9b6IqZTylJUR3RR58rUsq', 'สัตว์เลี้ยง', '$2y$10$fY5.jf5nlnj6D4GHVuA40u7WpibxDfC13jzvan2DWb641Wl8PG/Ja', 'active', 'user', 0);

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
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders_items`
--
ALTER TABLE `orders_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `recycles`
--
ALTER TABLE `recycles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
