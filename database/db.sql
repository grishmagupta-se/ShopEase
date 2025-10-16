-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Aug 12, 2025 at 09:29 AM
-- Server version: 10.11.13-MariaDB-ubu2204-log
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `postcode` varchar(20) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `address_line1`, `address_line2`, `city`, `state`, `country`, `postcode`, `phone`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 6, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 1, '2025-08-05 05:43:50', '2025-08-05 05:43:50'),
(2, 7, 'xyz', '123', 'Bangalore', 'Karnataka', 'India', '562125', '6361234646', 1, '2025-08-11 11:58:13', '2025-08-11 11:58:13'),
(3, 12, 'basd', 'nas', 'Bangalore', 'Karnataka', 'India', '562125', '7213686132', 0, '2025-08-11 12:39:16', '2025-08-11 12:40:38'),
(4, 12, 'basd', 'nas', 'Bangalore', 'Karnataka', 'India', '562125', '7213686132', 1, '2025-08-11 12:40:38', '2025-08-11 12:40:38'),
(5, 13, 'hs', 'jsa', 'Bangalore', 'Karnataka', 'India', '562125', '7213686135', 1, '2025-08-11 12:59:51', '2025-08-11 12:59:51');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subscribed_at` timestamp NULL DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 1 COMMENT '1=subscribed, 0=unsubscribed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `subscribed_at`, `status`) VALUES
(1, 'test@gmail.com', '2025-08-05 05:00:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_name` varchar(100) NOT NULL,
  `shipping_address_id` int(11) DEFAULT NULL,
  `shipping_address_line1` varchar(255) NOT NULL,
  `shipping_address_line2` varchar(255) DEFAULT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_state` varchar(100) NOT NULL,
  `shipping_country` varchar(100) NOT NULL,
  `shipping_postcode` varchar(20) NOT NULL,
  `shipping_phone` varchar(20) NOT NULL,
  `shipping_email` varchar(100) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT 'cod',
  `tracking_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `shipping_name`, `shipping_address_id`, `shipping_address_line1`, `shipping_address_line2`, `shipping_city`, `shipping_state`, `shipping_country`, `shipping_postcode`, `shipping_phone`, `shipping_email`, `shipping_cost`, `tax_amount`, `status`, `payment_method`, `tracking_number`, `notes`, `created_at`, `updated_at`) VALUES
(1, 6, 20.00, ' ', 1, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 'test6@gmail.com', 0.00, 0.00, 'pending', 'cod', '', '', '2025-08-11 10:36:32', '2025-08-11 11:05:38'),
(2, 6, 25.00, ' ', 1, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 'test6@gmail.com', 0.00, 0.00, 'processing', 'cod', NULL, '', '2025-08-11 11:07:41', '2025-08-11 12:00:01'),
(3, 6, 25.00, ' ', 1, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 'test6@gmail.com', 0.00, 0.00, 'cancelled', 'cod', NULL, '', '2025-08-11 11:10:06', '2025-08-11 11:39:06'),
(4, 6, 25.00, 'test6 62', 1, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 'test6@gmail.com', 0.00, 0.00, 'cancelled', 'cod', NULL, '', '2025-08-11 11:12:27', '2025-08-11 11:49:48'),
(5, 6, 25.00, 'test6 62', 1, 'bangalore', '', 'bangalore', 'karnataka', 'india', '562125', '4567891023', 'test6@gmail.com', 0.00, 0.00, 'cancelled', 'cod', '', '', '2025-08-11 11:19:59', '2025-08-11 11:45:50'),
(6, 7, 25.00, 'test7 33', 1, 'xyz', '123', 'Bangalore', 'Karnataka', 'India', '562125', '6361234646', 'test7@gmail.com', 0.00, 0.00, 'delivered', 'cod', '', '', '2025-08-11 11:58:13', '2025-08-11 11:59:33'),
(7, 12, 25.00, 'test22 22', 1, 'basd', 'nas', 'Bangalore', 'Karnataka', 'India', '562125', '7213686132', 'test22@gmail.com', 0.00, 0.00, 'cancelled', 'cod', NULL, '', '2025-08-11 12:39:16', '2025-08-11 12:56:10'),
(8, 12, 25.00, 'test22 22', 1, 'basd', 'nas', 'Bangalore', 'Karnataka', 'India', '562125', '7213686132', 'test22@gmail.com', 0.00, 0.00, 'pending', 'cod', NULL, '', '2025-08-11 12:40:38', '2025-08-11 12:40:38'),
(9, 12, 25.00, 'test22 22', 4, 'basd', 'nas', 'Bangalore', 'Karnataka', 'India', '562125', '7213686132', 'test22@gmail.com', 0.00, 0.00, 'cancelled', 'cod', NULL, '', '2025-08-11 12:55:37', '2025-08-11 12:56:52'),
(10, 13, 135.00, 'test23 23', 1, 'hs', 'jsa', 'Bangalore', 'Karnataka', 'India', '562125', '7213686135', 'test23@gmail.com', 0.00, 0.00, 'delivered', 'cod', '', '', '2025-08-11 12:59:51', '2025-08-11 13:03:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `subtotal`, `created_at`) VALUES
(1, 1, 4, 'lava', 20.00, 1, 20.00, '2025-08-11 10:36:32'),
(2, 2, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 11:07:41'),
(3, 3, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 11:10:06'),
(4, 4, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 11:12:27'),
(5, 5, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 11:19:59'),
(6, 6, 2, 'lap1', 25.00, 1, 25.00, '2025-08-11 11:58:13'),
(7, 7, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 12:39:16'),
(8, 8, 3, 'lap2', 25.00, 1, 25.00, '2025-08-11 12:40:38'),
(9, 9, 2, 'lap1', 25.00, 1, 25.00, '2025-08-11 12:55:37'),
(10, 10, 1, 'mybook', 10.00, 1, 10.00, '2025-08-11 12:59:51'),
(11, 10, 2, 'lap1', 25.00, 3, 75.00, '2025-08-11 12:59:51'),
(12, 10, 3, 'lap2', 25.00, 2, 50.00, '2025-08-11 12:59:51');

-- --------------------------------------------------------

--
-- Table structure for table `productcategories`
--

CREATE TABLE `productcategories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(50) NOT NULL,
  `CategoryDescription` text DEFAULT NULL,
  `CategoryImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productcategories`
--

INSERT INTO `productcategories` (`CategoryID`, `CategoryName`, `CategoryDescription`, `CategoryImage`) VALUES
(1, 'Books', '', 'uploads/categories/6892d99c892b3_1754454428.jpeg'),
(2, 'laptops', '', 'uploads/categories/6892d9af4bc2a_1754454447.jpeg'),
(3, 'Mobiles', 'test', 'uploads/categories/6899954fa6d0a_1754895695.png');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(255) NOT NULL,
  `ProductDescription` text DEFAULT NULL,
  `ProductPrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ProductSalePrice` decimal(10,2) DEFAULT NULL,
  `ProductCategoryID` int(11) DEFAULT NULL,
  `ProductSKU` varchar(50) DEFAULT NULL,
  `ProductStock` int(11) NOT NULL DEFAULT 0,
  `ProductLive` tinyint(1) NOT NULL DEFAULT 1,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `ProductName`, `ProductDescription`, `ProductPrice`, `ProductSalePrice`, `ProductCategoryID`, `ProductSKU`, `ProductStock`, `ProductLive`, `ProductImage`) VALUES
(1, 'mybook', 'xyz', 10.00, NULL, 1, '1', 10, 1, 'uploads/products/6892d9e64d600_1754454502.jpg'),
(2, 'lap1', 'test', 25.00, NULL, 2, '', 5, 1, 'uploads/products/6892d9d308ec0_1754454483.jpeg'),
(3, 'lap2', 'test2', 25.00, NULL, 2, '', 15, 1, 'uploads/products/6892d9c1f3720_1754454465.jpeg'),
(4, 'lava', 'test mobile', 20.00, NULL, 3, '', 10, 1, 'uploads/products/689995a2cd133_1754895778.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `identity_document_path` varchar(255) NOT NULL,
  `verification_token` varchar(64) DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `phone`, `password`, `identity_document_path`, `verification_token`, `email_verified`, `created_at`, `updated_at`) VALUES
(1, 'test', 't', 'test@gmail.com', '9876543210', '$2y$10$9slmPwXcz0Fp7xysTP/6NeF0rrOVCukFzJELZx6BdETjrrHVPPkka', 'uploads/identity-documents/6890aa6ace125_Screenshot from 2025-08-04 16-55-54.png', NULL, 1, '2025-08-04 12:41:14', '2025-08-05 03:47:35'),
(2, 'test1', '1', 'test1@gmail.com', '7896543210', '$2y$10$XG3Dca.A2dAXDnf0XA.zZ.5F8zVboTw.jOmtd/X5k93QRzWDRcqru', 'uploads/identity-documents/6890aada6a62f_Screenshot from 2025-08-04 16-55-54.png', 'c353b8cb4a7011cae59277d2d0e9df6d138b2153216afa47aa8790cb7505976e', 0, '2025-08-04 12:43:06', '2025-08-04 12:43:06'),
(3, 'test', '3', 'test3@gmail.com', '7865441320', '$2y$10$eDE9vau6r7lzBuxvu5CafuYdiXPXa2KJ1v7HO1ff7qMVSdWUpEXdy', 'uploads/identity-documents/6890d8281cc49_Screenshot from 2025-08-04 15-42-35.png', 'b751bfabfc7c5977f7ecf6b98538b13e865220d2328d231a73ba543f85f6c2cf', 0, '2025-08-04 15:56:24', '2025-08-04 15:56:24'),
(4, 'test4', '4', 'test4@gmail.com', '6784623671', '$2y$10$/cdQzqk3BzEbAY9aKN7Rg.DYQdQ9jyDJy2M1KW4xkRy/E0.6KQUeO', 'uploads/identity-documents/6890d9f0ee256_Screenshot from 2025-08-04 16-55-54.png', '3153db8ad71e54729cf4ea2c9fd29d6e3a367cf9a2c68b4335a1b525169ec246', 0, '2025-08-04 16:04:01', '2025-08-04 16:04:01'),
(5, 'test5', '5', 'test5@gmail.com', '4567891023', '$2y$10$K8fZOYHlcUp3rRvj8YqWo.zidqIBsTeMrKsOffaGcz2U9pTV495Pe', 'uploads/identity-documents/6890e03fdf6d1_Screenshot from 2025-08-04 21-34-40.png', 'FmweX1j2Z-CfpzK6w9cyzE747vctiTzUqrgddiJq6dc', 0, '2025-08-04 16:30:56', '2025-08-04 16:30:56'),
(6, 'test6', '62', 'test6@gmail.com', '7829112823', '$2y$10$f/XEhzvSbFffhCuoMHmfH.usF2.Q2SQK3lp0QGEXJ9pm1TDaz5D76', 'uploads/identity-documents/6891952cda988_Screenshot from 2025-08-05 09-50-29.png', NULL, 1, '2025-08-05 05:22:52', '2025-08-07 05:19:17'),
(7, 'test7', '33', 'test7@gmail.com', '6782668233', '$2y$10$/oBa8M57zhjSUUJ9VCF0wO0GK2zxrD1U5v3g6xr4V7E5DHmCpEEne', 'uploads/identity-documents/6892e8a17db16_Screenshot from 2025-08-05 20-59-32.png', NULL, 1, '2025-08-06 05:31:13', '2025-08-06 05:32:53'),
(8, 'test8@gmail.com', 'ss', 'test8@gmail.com', '7812639173', '$2y$10$S.sd/HOMRXtE0NjGHU9YvufALBJ/GneThvP7hM2AnUh0E2mryUb2q', 'uploads/identity-documents/689343ad77c3f_Screenshot from 2025-08-05 20-57-54.png', 'sLiKUBPxVBOPy5wA9R3MTY2cCRZSxHvau2-vlBBn0FM', 0, '2025-08-06 11:59:41', '2025-08-06 11:59:41'),
(9, 'test9', 'ss', 'test9@gmail.com', '1234567890', '$2y$10$WHD0XxGNRoSeASnCWlxraOS9STRRQuDffEUncVdXbD0JS6xsSnLAe', 'uploads/identity-documents/689344938aa25_Screenshot from 2025-08-05 17-50-24.png', 'iFuXKEBbBbUb5l37vXaj0hnFfxWDEJjOGolOsxjrQwI', 0, '2025-08-06 12:03:31', '2025-08-06 12:03:31'),
(10, 'test10', 'ss', 'test10@gmail.com', '6735261789', '$2y$10$ma7trcQr2KOl2Mgf.5ACbuMV8ULuprzDBRhefe2ryE7/wasASlMGW', 'uploads/identity-documents/689345d92ddd1_Screenshot from 2025-08-05 17-57-56.png', NULL, 1, '2025-08-06 12:08:57', '2025-08-06 12:09:09'),
(11, 'test11', 'ss', 'test11@gmail.com', '7829112824', '$2y$10$Oc1R5YEBJT4M7roXukBayee0az2RGMlme6XpjDGIgQcvkeSxbZTQ.', 'uploads/identity-documents/689346b9e6dda_Screenshot from 2025-08-05 17-57-56.png', NULL, 1, '2025-08-06 12:12:42', '2025-08-06 12:13:09'),
(12, 'test22', '22', 'test22@gmail.com', '5621255621', '$2y$10$/sYu3yvC4IhkFbF5l.BULemB0H6Nmhv8YoNgnKeE/Nx4JzLUhbevy', 'uploads/identity-documents/6899dc91f1f3f_Screenshot from 2025-08-08 10-40-08.png', NULL, 1, '2025-08-11 12:05:38', '2025-08-11 12:37:26'),
(13, 'test23', '23', 'test23@gmail.com', '1443243532', '$2y$10$Z5EiURojsCW8CO.Z.AP63ejoobypvtxKJdzYYhezsJN06fO4gjqT6', 'uploads/identity-documents/6899e16ab5913_Screenshot from 2025-08-08 10-40-08.png', NULL, 1, '2025-08-11 12:26:18', '2025-08-11 12:58:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `email_2` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `shipping_address_id` (`shipping_address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `productcategories`
--
ALTER TABLE `productcategories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductID`),
  ADD KEY `idx_product_category` (`ProductCategoryID`);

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
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `productcategories`
--
ALTER TABLE `productcategories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`shipping_address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
