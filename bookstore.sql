-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 06:41 PM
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
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(3) NOT NULL,
  `email` varchar(200) NOT NULL,
  `adminname` varchar(200) NOT NULL,
  `mypassword` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `adminname`, `mypassword`, `created_at`) VALUES
(3, 'taha@gmail.com', 'taha', '$2y$10$t3GuCX3s.2YAr8Bbtq1Oe.4NCBUeP9eAVjQxK4KmbwoboR73hSFbi', '2025-12-13 20:27:54'),
(4, 'jad@gmail.com', 'jad', '$2y$10$3Ze2txwKGqVGBBMluctA2..sO83s8kNoQfth/Tmi0BFoMGYtAWHQm', '2025-12-14 07:33:03'),
(5, 'toufik@gmail.com', 'toufik', '$2y$10$F.DVp3UJ.aYngc4iXCBI3e9t2G6ewSeN92eKww1xL7YKCbPOdGaRu', '2025-12-14 07:33:38'),
(6, 'mhmd@gmail.com', 'mhmd', '$2y$10$IE.KjjcAAFmrk.0C8oRT..DGyB3kQYvmfKGxmpeZ.Omk9adCEz.Cy', '2025-12-14 07:34:02');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(3) NOT NULL,
  `pro_id` int(3) NOT NULL,
  `pro_name` varchar(200) NOT NULL,
  `pro_image` varchar(200) NOT NULL,
  `pro_price` int(3) NOT NULL,
  `pro_amount` int(3) NOT NULL,
  `pro_file` varchar(200) NOT NULL,
  `user_id` int(3) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `pro_id`, `pro_name`, `pro_image`, `pro_price`, `pro_amount`, `pro_file`, `user_id`, `create_at`) VALUES
(184, 1, 'Node Basics', 'node.png ', 20, 1, 'node.pdf', 6, '2025-12-17 07:26:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(3) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`) VALUES
(1, 'Design', 'Assertively embrace best-of-breed markets through stand-alone value. Credibly promote adaptive \"outside the box\" thinkin', 'web-design.jpg', '2022-11-24 11:02:32'),
(3, 'Programming', 'Assertively embrace best-of-breed markets through stand-alone value. Credibly promote adaptive \"outside the box\" thinkin', 'images.jpg', '2022-11-24 11:02:32');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(3) NOT NULL,
  `email` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `lname` varchar(200) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `zip_code` varchar(20) NOT NULL,
  `price` varchar(20) NOT NULL,
  `user_id` int(3) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `email`, `username`, `fname`, `lname`, `address`, `city`, `zip_code`, `price`, `user_id`, `create_at`) VALUES
(66, 'taha@gmail.com', 'taha', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '100.00', 6, '2025-12-15 16:31:08'),
(67, 'taha@gmail.com', 'taha', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '20.00', 6, '2025-12-15 18:09:38'),
(68, 'taha@gmail.com', 'firstuser', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '60.00', 9, '2025-12-17 06:58:53'),
(69, 'taha@gmail.com', 'firstuser', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '60.00', 9, '2025-12-17 07:00:58'),
(70, 'taha@gmail.com', 'firstuser', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '60.00', 9, '2025-12-17 07:01:06'),
(71, 'taha@gmail.com', 'firstuser', 'taha', 'sammoury', 'afaf', 'khaldeh', '1234', '60.00', 9, '2025-12-17 07:02:02');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(3) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `price` int(3) NOT NULL,
  `file` text NOT NULL,
  `description` text NOT NULL,
  `status` int(1) NOT NULL DEFAULT 1,
  `category_id` int(3) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `price`, `file`, `description`, `status`, `category_id`, `created_at`) VALUES
(1, 'Node Basics', 'node.png', 20, 'node.pdf', 'Completely reintermediate cost effective scenarios for global web-readiness. Globally syndicate go forward potentialities for integrated leadership. Distinctively deliver excellent outsourcing before next-generation convergence. Enthusiastically ', 1, 3, '2022-11-21 11:14:13'),
(2, 'Django Basics', 'django.png', 10, 'django.pdf', 'Uniquely impact quality best practices without plug-and-play e-business. Assertively promote interoperable niches via multidisciplinary manufactured products. Assertively plagiarize team building processes with unique experiences. ', 1, 3, '2022-11-21 11:14:13'),
(4, 'web design basics', 'image.png', 20, 'file.pdf', 'Assertively embrace best-of-breed markets through stand-alone value. Credibly promote adaptive \"outside the box\" thinking after value-added expertise. Efficiently reinvent performance based ', 1, 1, '2022-11-24 12:34:00'),
(7, 'Flutter', 'flutter.webp', 20, 'PHP_Chapter8_Eng_Files.pdf', 'learn mobile developement with fluter', 1, 3, '2025-12-13 16:49:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(3) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mypassword` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `mypassword`, `created_at`) VALUES
(6, 'taha', 'taha@gmail.com', '$2y$10$1QBkbxVN4xTd2mXqRKS7Ju1y3P.AUA.jnZzrCyYTmMmuUbOOM0Pfi', '2025-12-14 08:10:52'),
(7, 'jad@gmail.com', 'jad@gmail.com', '$2y$10$bohC9O8FaOjUNZd0If0tu.Sag5tzjVWBIiz/p6wpWZsORH6MjERLK', '2025-12-14 08:11:14'),
(8, 'mhmd@gmail.com', 'mhmd@gmail.com', '$2y$10$xfrH1d2A16tzspzLnOV8eevEmgiq8E1fm/w9J8vFC2mfZAmLo5uzC', '2025-12-14 08:11:37'),
(9, 'toufik@gmail.com', 'toufik@gmail.com', '$2y$10$nQqJEOnb./lS3f6YXym3uOjAScZBq3ezGHWEcuhzqJ1HINuV/3yMO', '2025-12-14 08:11:57');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(3) NOT NULL,
  `pro_id` int(3) NOT NULL,
  `pro_name` varchar(200) NOT NULL,
  `pro_image` varchar(200) NOT NULL,
  `pro_price` int(3) NOT NULL,
  `user_id` int(3) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
