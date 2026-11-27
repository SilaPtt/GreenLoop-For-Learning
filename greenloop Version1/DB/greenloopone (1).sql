-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2026 at 12:29 PM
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
(1, 4, 'สมาชิกใหม่', 'Silaa สมัครสมาชิก', 0, '2026-11-23 07:31:05'),
(2, 4, 'สมาชิกใหม่', 'dd สมัครสมาชิก', 0, '2026-11-22 17:04:54'),
(3, 4, 'สมาชิกใหม่', 'ee สมัครสมาชิก', 0, '2026-11-22 17:06:20'),
(4, 4, 'สมาชิกใหม่', 'admin2 สมัครสมาชิก', 0, '2026-11-22 17:11:46');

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
(18, '261122718', 8, 0, 0, 0, '', 'pending', '', '2026-11-22 17:56:38'),
(19, '261122764', 8, 0, 0, 0, '', 'pending', '', '2026-11-22 17:57:47'),
(20, '261122208', 8, 0, 0, 0, '', 'pending', '', '2026-11-22 18:01:32'),
(22, '261122314', 8, 0, 0, 0, '', 'pending', '', '2026-11-22 18:13:27'),
(23, '261122930', 8, 0, 0, 0, '', 'approved', '', '2026-11-22 18:16:31');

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
(19, 23, 1, 'PSU 650w', 0, 950, 'ประหยัดไฟ');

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
(1, 'PSU 650w', 950, 29, 1, 'พาวเวอร์ซัพพลาย 650w', '', 'ประหยัดไฟ', '2026-11-22 17:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `recycles`
--

CREATE TABLE `recycles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `delivery_type` enum('self','pickup','','') NOT NULL,
  `address` varchar(200) NOT NULL,
  `status` enum('done','pending','rejected','') NOT NULL,
  `co2_kg` int(11) NOT NULL,
  `weight_kg` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `points` int(11) NOT NULL,
  `item_name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recycles`
--

INSERT INTO `recycles` (`id`, `user_id`, `delivery_type`, `address`, `status`, `co2_kg`, `weight_kg`, `category_id`, `points`, `item_name`, `image`) VALUES
(1, 1, 'pickup', 'tcc', 'done', 0, 1, 9, 0, 'จอทีวี', ''),
(2, 8, 'pickup', 'zaxs', 'done', 0, 2, 9, 0, 'จอทีวี', '');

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
(1, 'Silaa', 's@gmail.coms', '0627984403', '$2y$10$4bV6ayxJkh37pJbxy9jfYuPDH5KqbMg1UbOqXw2/a2RNxeKp1k82e', 'สัตว์เลี้ยง', '$2y$10$R.h2os5WZJZ2Lv2KHBv0..CuVVFoSZXnVhGP8eXtGkng5mdgzP6Z2', 'active', 'user', 0),
(3, 'aaa', 'a@gmail.com', '0932461284', '$2y$10$qk.lLpPaaoDmW8wBJluKi.VfPNTNJlALUuG9i8OjUKmCeCMF.scQy', 'สัตว์เลี้ยง', '$2y$10$mSOQyYfhWzKnyQE9QaxvBOF41HIwDjvfOYeg18paUWbLo.yzx1r0a', 'active', 'user', 0),
(4, 'admin', 'admin@gmail.com', '0932461284', '$2y$10$PM9olL9QOfHiLQfBfuaE3.zcXGC3YVVoBCAPLMULTLOXQABkKdrmi', 'สัตว์เลี้ยง', '$2y$10$yqJhuVmc31lS65RgAb/hr.P5j2c9jJq7PQM8oBup.NSt6wxEv2D6y', 'active', 'admin', 0),
(5, 'Silaa', 'sila@gmail.com', '0627984402', '$2y$10$t/hEmWseI6lQbdEtFhAUCu02cibpeyrwGBTbZoS6pZHQ/O8xcUX9K', 'สัตว์เลี้ยง', '$2y$10$HCdSJjIGGxz2Vb.Atq3OAeT4ULogRmHUCrAZ6CZd7sS.rIQFhoaEG', 'active', 'user', 0),
(6, 'dd', 'dd@gmail.com', '0627984402', '$2y$10$iQwxw.UihP14ngHgBSr5kelDgAvlGGewavV739.4k.wqEhID/gmeu', '', '$2y$10$xe.qroeBfcRLu/Ty4EURgeXPS6ASeyBXxVifWHFxkmjCxSfJucCpW', 'active', 'user', 0),
(8, 'ee', 'ee@gmail.com', '0627984402', '$2y$10$Av66net.zRiq2rBsqw7ovudGjcJ9VbKJjNV74vQX.yp.oZTbIDIFS', 'สัตว์เลี้ยง', '$2y$10$1yCMy6J0JJGkAx6mc1FsFOSRbt4EVkfVtygi31yhuMgP8k9pkQ5lS', 'active', 'user', 0),
(10, 'admin2', 'admin2@gmail.com', '0623502849', '$2y$10$.utdSPPrmgorYNBedIIzneCHvx1rjv./gafIpuaW.HH7iO6Hzm3wy', 'สัตว์เลี้ยง', '$2y$10$WZfffX5.u37IHXIfw/FmgexGOpHWVAs62Lk0QQNbhrvpIE5rDSQwO', 'active', 'admin', 0);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orders_items`
--
ALTER TABLE `orders_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `recycles`
--
ALTER TABLE `recycles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
