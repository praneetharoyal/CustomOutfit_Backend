-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 09:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `customoutfit`
--

-- --------------------------------------------------------

--
-- Table structure for table `book_clothes`
--

CREATE TABLE `book_clothes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cloth_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `price` varchar(50) NOT NULL,
  `status` enum('Pending','Confirmed','Delivered','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_clothes`
--

INSERT INTO `book_clothes` (`id`, `user_id`, `cloth_id`, `quantity`, `size`, `color`, `price`, `status`, `created_at`, `address`) VALUES
(4, 1, 3, 2, 'xs,s,m,l,xl,xxl,xxxlxxxxl', 'black,pink', '699', 'Confirmed', '2025-12-06 05:18:05', NULL),
(5, 1, 3, 2, 'xs,s,m,l,xl,xxl,xxxlxxxxl', 'black,pink', '699', 'Pending', '2025-12-08 08:23:10', '5/154, janakampalli.anantapur,andhrapradesh, 515144.');

-- --------------------------------------------------------

--
-- Table structure for table `clothes`
--

CREATE TABLE `clothes` (
  `id` int(11) NOT NULL,
  `cloth_name` varchar(100) NOT NULL,
  `cloth_color` varchar(50) NOT NULL,
  `cloth_material` varchar(100) NOT NULL,
  `price` varchar(50) NOT NULL,
  `size` varchar(50) NOT NULL,
  `cloth_category` varchar(100) NOT NULL,
  `cloth_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clothes`
--

INSERT INTO `clothes` (`id`, `cloth_name`, `cloth_color`, `cloth_material`, `price`, `size`, `cloth_category`, `cloth_image`, `created_at`) VALUES
(3, 'Kurti', 'black, white, pink', 'cotton', '799', 'xs,s,m,l,xl,xxl,xxxl,xxxxl', 'long', '1764998228_app pic 1.jpeg', '2025-12-06 05:17:08');

-- --------------------------------------------------------

--
-- Table structure for table `custom_orders`
--

CREATE TABLE `custom_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fabric_id` int(11) NOT NULL,
  `measurements` text NOT NULL,
  `front_neck_image` varchar(255) DEFAULT NULL,
  `back_neck_image` varchar(255) DEFAULT NULL,
  `sleeves_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `skin_tone` varchar(100) DEFAULT NULL,
  `sleeve_type` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `custom_orders`
--

INSERT INTO `custom_orders` (`id`, `user_id`, `fabric_id`, `measurements`, `front_neck_image`, `back_neck_image`, `sleeves_image`, `quantity`, `size`, `color`, `skin_tone`, `sleeve_type`, `price`, `created_at`, `address`) VALUES
(2, 2, 1, 'height,weight,burst,waist,hand,shoulder', NULL, NULL, NULL, 2, 'xs,s,m,l,xl,xxl,xxxl,xxxxl', 'red, green', NULL, 'sleeveless,half sleeves,3/4 sleeves, 3/6 sleeves, full sleeves', 566.00, '2025-12-06 04:34:09', NULL),
(3, 2, 1, 'height,weight,burst,waist,hand,shoulder', NULL, NULL, NULL, 2, 'xs,s,m,l,xl,xxl,xxxl,xxxxl', 'red, green', NULL, 'sleeveless,half sleeves,3/4 sleeves, 3/6 sleeves, full sleeves', 566.00, '2025-12-06 04:35:00', NULL),
(7, 2, 1, 'height,weight,burst,waist,hand,shoulder', '1764997283_6933b8a3ba0e6.jpg', '1764997283_6933b8a3ba9c7.pdf', '1764997283_6933b8a3baf04.pdf', 2, 'xs,s,m,l,xl,xxl,xxxl,xxxxl', 'red, green', 'white,brown', 'sleeveless,half sleeves,3/4 sleeves, 3/6 sleeves, full sleeves', 566.00, '2025-12-06 05:01:23', NULL),
(8, 2, 1, 'height,weight,burst,waist,hand,shoulder', NULL, NULL, NULL, 2, 'xs,s,m,l,xl,xxl,xxxl,xxxxl', 'red, green', 'white,brown', 'sleeveless,half sleeves,3/4 sleeves, 3/6 sleeves, full sleeves', 566.00, '2025-12-08 08:21:59', 'no-5/1 puttaparthi, andhra pradesh'),
(9, 8, 4, 'Standard Size: M', NULL, NULL, NULL, 1, 'M', 'Default', 'Dark', 'Regular', 3690.00, '2026-01-07 03:53:17', 'User Address Placeholder'),
(10, 8, 1, 'Bust: , Waist: , Hip: ', NULL, NULL, NULL, 1, 'M', 'Default', 'Natural', 'Regular', 3690.00, '2026-01-08 08:30:02', 'User Address Placeholder');

-- --------------------------------------------------------

--
-- Table structure for table `design_assets`
--

CREATE TABLE `design_assets` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `design_type` varchar(100) DEFAULT NULL,
  `sleeve_info` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT '',
  `image_url` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `colors` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `design_assets`
--

INSERT INTO `design_assets` (`id`, `category`, `design_type`, `sleeve_info`, `name`, `image_url`, `price`, `description`, `colors`, `created_at`) VALUES
(4, 'front_neck', NULL, NULL, '', '1768973178_temp_design_1768973151767.jpg', 0.00, '', '', '2026-01-21 05:26:18'),
(5, 'front_neck', NULL, NULL, '', '1768973180_temp_design_1768973156640.jpg', 0.00, '', '', '2026-01-21 05:26:20'),
(6, 'front_neck', NULL, NULL, '', '1768973193_temp_design_1768973174408.jpg', 0.00, '', '', '2026-01-21 05:26:33'),
(7, 'front_neck', NULL, NULL, '', '1768973194_temp_design_1768973176680.jpg', 0.00, '', '', '2026-01-21 05:26:34'),
(8, 'back_neck', 'round', '', '', '1769069172_temp_design_1769068596775.jpg', 0.00, NULL, '', '2026-01-22 08:06:12'),
(9, 'back_neck', 'round', '', '', '1769069197_temp_design_1769068595877.jpg', 0.00, NULL, '', '2026-01-22 08:06:37');

-- --------------------------------------------------------

--
-- Table structure for table `fabrics`
--

CREATE TABLE `fabrics` (
  `id` int(11) NOT NULL,
  `fabric_name` varchar(255) NOT NULL,
  `fabric_color` varchar(255) NOT NULL,
  `price` varchar(50) NOT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `description` varchar(255) NOT NULL,
  `fabric_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fabrics`
--

INSERT INTO `fabrics` (`id`, `fabric_name`, `fabric_color`, `price`, `discount`, `description`, `fabric_image`, `created_at`) VALUES
(2, 'kalankari', 'black', '399', 0.00, 'cotton', '1766686163_app pic 1.jpeg', '2025-12-25 18:09:23'),
(3, 'silk cotton', 'red, blue', '300', 0.00, 'very soft', '1768911530_temp_image_1768911527246.jpg', '2026-01-20 12:18:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phone`, `address`, `password`, `user_type`, `created_at`) VALUES
(1, 'Praneetha', 'praneetha123@gmail.com', '9089123456', NULL, '135', 'admin', '2025-11-29 03:10:31'),
(2, 'Sandra', 'sandra@gmail.com', '9089123445', 'chennai 72', '123', 'user', '2025-12-01 04:30:58'),
(3, 'Dhatchu', 'dhatchu@gmail.com', '9089123445', 'no:3/2 sample street,chennai-62', '123', 'user', '2025-12-08 08:10:28'),
(4, 'dhatchu', 'dak@gmail.comcom', '9876543210', 'chennau', '123', 'user', '2025-12-16 09:09:09'),
(5, 'akash', 'akashjesus14@gmail.com', '9867317063', '0 308 kg centre point ', 'Akash123', 'user', '2025-12-16 09:13:31'),
(6, 'abc', 'abc@gmail.com', '9618617095', 'Andhra Pradesh ', '123', 'user', '2025-12-25 17:03:14'),
(7, 'abc', 'abe@gmail.com', '9618617095', 'Andhra Pradesh ', '123', 'user', '2025-12-25 17:03:33'),
(8, 'abcc', 'abcc@gmail.com', '8916485461', 'aabbcc', '12345', 'user', '2025-12-25 17:11:08'),
(9, 'abccc', 'abccc@gmail.com', '9876543210', 'abcccd', '10', 'user', '2025-12-25 17:23:37'),
(10, 'Shaik', 'shaik@gmail.com', '6301025550', 'kg centre point', '12345678', 'user', '2026-01-05 16:05:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_custom_designs`
--

CREATE TABLE `user_custom_designs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fabric_name` varchar(255) DEFAULT NULL,
  `fabric_image` varchar(255) DEFAULT NULL,
  `front_neck_name` varchar(255) DEFAULT NULL,
  `front_neck_image` varchar(255) DEFAULT NULL,
  `back_neck_name` varchar(255) DEFAULT NULL,
  `back_neck_image` varchar(255) DEFAULT NULL,
  `sleeves_name` varchar(255) DEFAULT NULL,
  `sleeves_image` varchar(255) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'In Cart',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book_clothes`
--
ALTER TABLE `book_clothes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cloth_id` (`cloth_id`);

--
-- Indexes for table `clothes`
--
ALTER TABLE `clothes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `design_assets`
--
ALTER TABLE `design_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fabrics`
--
ALTER TABLE `fabrics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_custom_designs`
--
ALTER TABLE `user_custom_designs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book_clothes`
--
ALTER TABLE `book_clothes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `clothes`
--
ALTER TABLE `clothes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `custom_orders`
--
ALTER TABLE `custom_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `design_assets`
--
ALTER TABLE `design_assets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `fabrics`
--
ALTER TABLE `fabrics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_custom_designs`
--
ALTER TABLE `user_custom_designs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book_clothes`
--
ALTER TABLE `book_clothes`
  ADD CONSTRAINT `book_clothes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `book_clothes_ibfk_2` FOREIGN KEY (`cloth_id`) REFERENCES `clothes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
