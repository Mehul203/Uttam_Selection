-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 11:50 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uttam_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(3, 'Admin', '$2y$10$ppNJxbTE.Li0cJdK1iAoQO1Xu1pJuFrvEo7yB7ux6zOAGhyNpSSlu', '2025-07-01 15:42:49');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `author` varchar(100) DEFAULT 'Admin',
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `caption`) VALUES
(9, 'Boys', '1757595852_boys category.jpg', 'Spring -2025'),
(10, 'Girls', '1757596075_girl-with-brown-hair-looking-camera.jpg', 'Spring -2025');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `blog_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `comment` text NOT NULL,
  `status` enum('pending','approved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `message`, `is_read`, `created_at`) VALUES
(1, 'New project has been added!', 1, '2025-09-12 09:25:44'),
(2, 'New project has been added!', 1, '2025-09-12 09:25:46'),
(3, 'New project has been added!', 1, '2025-09-12 09:25:48'),
(4, 'New project has been added!', 1, '2025-09-12 09:25:57'),
(5, 'New project has been added!', 1, '2025-09-12 09:26:20'),
(6, 'New project has been added!', 1, '2025-09-12 09:27:10'),
(7, 'New project has been added!', 1, '2025-09-12 09:29:16'),
(8, 'New project has been added!', 1, '2025-09-12 09:29:29'),
(9, 'New project has been added!', 1, '2025-09-12 09:29:29'),
(10, 'New project has been added!', 1, '2025-09-12 09:29:30'),
(11, 'New project has been added!', 1, '2025-09-12 09:29:30'),
(12, 'New project has been added!', 1, '2025-09-12 09:29:31'),
(13, 'New project has been added!', 1, '2025-09-12 09:29:31'),
(14, 'New project has been added!', 1, '2025-09-12 09:29:31'),
(15, 'New project has been added!', 1, '2025-09-12 09:29:31'),
(16, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(17, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(18, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(19, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(20, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(21, 'New project has been added!', 1, '2025-09-12 09:29:32'),
(22, 'New project has been added!', 1, '2025-09-12 09:29:33'),
(23, 'New project has been added!', 1, '2025-09-12 09:30:33'),
(24, 'New project has been added!', 1, '2025-09-12 09:30:35'),
(25, 'New project has been added!', 1, '2025-09-12 09:30:44'),
(26, 'New project has been added!', 1, '2025-09-12 09:34:42'),
(27, 'New project has been added!', 1, '2025-09-12 09:34:44'),
(28, 'New project has been added!', 1, '2025-09-12 09:34:54'),
(29, 'New project has been added!', 1, '2025-09-12 09:36:27'),
(30, 'New project has been added!', 1, '2025-09-12 09:36:29'),
(31, 'New project has been added!', 1, '2025-09-12 09:37:03'),
(32, 'New project has been added!', 1, '2025-09-12 09:37:04'),
(33, 'New project has been added!', 1, '2025-09-12 09:40:45'),
(34, 'New project has been added!', 1, '2025-09-12 09:41:18'),
(35, 'New project has been added!', 1, '2025-09-12 09:42:40'),
(36, 'New project has been added!', 1, '2025-09-12 09:42:42'),
(37, 'New project has been added!', 1, '2025-09-12 09:42:55'),
(38, 'New project has been added!', 1, '2025-09-12 09:42:55'),
(39, 'New project has been added!', 1, '2025-09-12 09:42:56'),
(40, 'New project has been added!', 1, '2025-09-12 09:42:56'),
(41, 'New project has been added!', 1, '2025-09-12 09:43:37'),
(42, 'New project has been added!', 1, '2025-09-12 09:45:24'),
(43, 'New project has been added!', 1, '2025-09-12 09:45:26'),
(44, 'New project has been added!', 1, '2025-09-12 09:45:27'),
(45, 'New project has been added!', 1, '2025-09-12 09:45:27'),
(46, 'New project has been added!', 1, '2025-09-12 09:45:45'),
(47, 'New project has been added!', 1, '2025-09-13 12:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` varchar(32) NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `order_name`
--

CREATE TABLE `order_name` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` varchar(32) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(120) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(30) NOT NULL,
  `payment_status` varchar(50) NOT NULL,
  `order_status` varchar(30) NOT NULL DEFAULT 'Placed',
  `return_status` varchar(50) DEFAULT NULL,
  `return_reason` varchar(255) DEFAULT NULL,
  `return_admin_note` varchar(255) DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_name`
--

INSERT INTO `order_name` (`id`, `order_id`, `name`, `phone`, `address`, `city`, `pincode`, `total`, `payment_method`, `payment_status`, `order_status`, `return_status`, `return_reason`, `return_admin_note`, `cancel_reason`, `created_at`) VALUES
(7, 'ORD20250911124024', 'Solanki Mehul', '9512149013', 'Pipardi-2 palitana', '', '364270', '10.00', 'cod', 'Cancelled', 'Placed', NULL, NULL, NULL, 'Ordered by mistake', '2025-09-11 10:40:24'),
(8, 'ORD20251113121102', 'Solanki Mehul', '9512149013', 'Pipardi-2 palitana', '', '364270', '300.00', 'cod', 'Cash on Delivery', 'Placed', NULL, NULL, NULL, NULL, '2025-11-13 11:11:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_returns`
--

CREATE TABLE `order_returns` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` varchar(64) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock_status` enum('In Stock','Out of Stock') DEFAULT 'In Stock',
  `stock_quantity` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `image`, `description`, `size`, `price`, `color`, `category_id`, `stock_status`, `stock_quantity`) VALUES
(37, 'Solanki mehul', '1759812659_IMG-20241018-WA0047.jpg', '67g', 'ojovcy', '300.00', 'vcy', 9, 'In Stock', 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`) VALUES
(65, 37, '1759812659_IMG-20241018-WA0047.jpg'),
(66, 37, '1759812659_Logo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `avatar_path`, `phone`, `address`, `pincode`, `password`) VALUES
(2, 'Solanki Mehul', 'smehul54321@gmail.com', 'uploads/avatars/avatar_2.jpg', '9512149013', 'Pipardi-2 palitana', '364270', '$2y$10$PFrhm7AEKO53ES0FEE29U.Wtz57DzMe329hGsVsv/wFjqcqc.wk5m'),
(6, 'hadik', 'royalchauhanhardik@gmail.com', NULL, NULL, NULL, NULL, '$2y$10$8pkA2EB/90msZQgBakCM/Ozfm9uyJRzlOrGSQ64yltRtdrx0vSwC6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_id` (`blog_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`);

--
-- Indexes for table `order_name`
--
ALTER TABLE `order_name`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_phone` (`phone`);

--
-- Indexes for table `order_returns`
--
ALTER TABLE `order_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_name`
--
ALTER TABLE `order_name`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_returns`
--
ALTER TABLE `order_returns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
