-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2025 at 08:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pr`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `booking_date` datetime DEFAULT NULL,
  `status` enum('Pending','Confirmed','Completed','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `contact_number` varchar(20) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_id`, `service_id`, `vendor_id`, `booking_date`, `status`, `created_at`, `contact_number`, `address`) VALUES
(9, 9, 1, 18, '2025-08-08 02:33:00', 'Completed', '2025-08-08 01:33:49', '2222222222', 'lncbs'),
(10, 9, 2, 18, '2025-08-09 10:00:00', 'Completed', '2025-08-09 09:00:59', '2222222222', 'jjom'),
(12, 9, 2, 18, '2025-08-29 10:58:00', 'Completed', '2025-08-12 09:58:38', '2222222222', 'tfcctcc'),
(13, 9, 1, 18, '2025-08-29 07:52:00', 'Completed', '2025-08-13 06:52:23', '9049815641', 'earth');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'omkar', '1@gmail.com', 'need improvement', 'jnfrcnj', '2025-08-18 06:47:17');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(3, 'gref', 'demonmarvelmem2322e@gmail.com', '$2y$10$PMlQ73UvivzBXcqG0Z5Q7u7TRXj7mSmhx9MlP4kn4.S37qqi0Zh.K', '2025-07-21 02:51:09'),
(4, 'kk', '1237867@gmail.com', '$2y$10$AVf0tR4CqiMlR2j8dkOSieXToTr4njXl7S/WRHCFjk1aVcfoPMsJa', '2025-07-21 03:26:16'),
(5, 'omkar', '3@gmail.com', '$2y$10$EyU1E8JKHZp5HtFnM0PiXeHk1PdYBejOy3G3zCmm9cNPzf.xXUW6y', '2025-07-21 04:22:51'),
(6, 'omksr', '123k73489d69j67@gmail.com', '$2y$10$YnkJy0oHiUR7iXrjKiOT1OYOyF3./irAFrzU6dPUyEAhmPzhwmuA2', '2025-07-21 04:58:29'),
(7, 'omkar', 'ok@gmail.com', '$2y$10$6fP5kPgmeppU8s.cw7gt..XGCADkmFtKoR29a1gBHb.QojWv8kXP2', '2025-07-21 06:40:31'),
(8, 'omkar', 'okok@gmail.com', '$2y$10$LfA4BGX.rQXMkLcWIw6ezenCNt4fsq7Ft7Ajnsh69j1xAmoD5BTNi', '2025-07-21 06:42:57'),
(9, '1', '1@gmail.com', '$2y$10$erbGB9cK6KiTmJCF0b6yAO1i6M.5325Jf7yzvvDtdjbwa1gN1b1r6', '2025-07-21 09:23:36');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `icon`, `title`, `subtitle`, `status`) VALUES
(1, 'bi-truck', 'Home Service', 'Convenient at your doorstep', 1),
(2, 'bi-cash-coin', 'Money-back', 'If not up to mark', 1),
(3, 'bi-lock-fill', 'Secure Payments', 'Secured by Stripe', 1),
(4, 'bi-telephone-forward-fill', '24/7 Support', 'Phone and Email support', 1);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `booking_id`, `customer_id`, `service_id`, `rating`, `comment`, `created_at`) VALUES
(1, 0, 9, 1, 5, 'hhxhsn', '2025-08-07 22:30:38'),
(2, 0, 9, 2, 5, 'nujb', '2025-08-08 00:46:54'),
(3, 9, 9, 1, 5, 'ullbb', '2025-08-08 01:35:25'),
(4, 8, 9, 1, 4, 'nvjnrdw wc', '2025-08-08 01:51:55'),
(5, 10, 9, 2, 5, 'hbuhb hb', '2025-08-09 09:02:35'),
(6, 12, 9, 2, 3, 'jnjkn jn', '2025-08-12 09:59:55'),
(7, 13, 9, 1, 5, 'goood serviec', '2025-08-13 06:54:12');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `vendor_id`, `category_id`, `service_name`, `description`, `price`, `duration`, `image`, `status`, `created_at`) VALUES
(1, 18, 5, 'House Cleaning', 'Complete house cleaning including dusting, mopping, and sanitizing..', 799.00, '4', 'house-cleaning.png', 1, '2025-08-01 11:58:19'),
(2, 18, 6, 'Car Automation Setup', 'Smart automation and security system installation for your car..', 1599.00, '3 hours', 'car-automation.png', 1, '2025-08-01 11:58:19');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `category_name`, `icon`, `status`, `created_at`) VALUES
(2, 'Plumber', 'c2.png', 1, '2025-07-26 05:59:15'),
(3, 'Cleaning', 'c3.png', 1, '2025-07-26 05:59:15'),
(4, 'Pest control', 'c4.png', 1, '2025-07-26 05:59:15'),
(5, 'Home services', 'c5.png', 1, '2025-07-28 23:22:45'),
(6, 'Automation services', 'c6.png', 1, '2025-07-28 23:22:45'),
(7, 'Personal care', 'c7.png', 1, '2025-07-28 23:22:45'),
(11, 'Electrians', '1755499745_c1.png', 1, '2025-08-14 14:36:34');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `password`, `service_type`, `created_at`) VALUES
(5, 'kk', '123@gmail.com', '$2y$10$2m/2pwgXVk36o04BJr1J2.GrG7afhjBeAmWHSgO/Znwkd0Z3Z4yb2', NULL, '2025-07-21 03:19:48'),
(7, 'kk', '1237867@gmail.com', '$2y$10$tJtRWSo8KNE3u2W6/AjztuUXM6KI3Lf/LzpBtRMs.DCjDUbxnSAO6', NULL, '2025-07-21 03:20:02'),
(8, 'kkk', '123789967@gmail.com', '$2y$10$/puUr7AcIgWC/tFqlF4Q/uwpPVxe1ADjC/ZaU6ScbwDdqOARq5ZyW', NULL, '2025-07-21 03:44:09'),
(10, 'kkk', '12373489967@gmail.com', '$2y$10$9RRjanA5OKLkGfYZiqDgGe4RaaUIgE/rEVi3uJh3q7SXXSJ1Cr5T2', NULL, '2025-07-21 03:44:40'),
(11, 'kkkh', '123734896967@gmail.com', '$2y$10$f/DKjigsO7yJUcjWMgpKB.7emPJ9ae12GmVhzLLrl3uRm07nlBHEu', NULL, '2025-07-21 03:55:28'),
(12, 'kkkhj', '1237348969j67@gmail.com', '$2y$10$iFevzgcq.Gz2V7zgvREl1e3tuTpnxFPyAELVyhP8VYPp2dkt29zlC', NULL, '2025-07-21 03:58:24'),
(13, 'kkkhj', '123k7348969j67@gmail.com', '$2y$10$FZufSUhkD.qeu7PBl.3mq.uF/eXwuzngw4jYwkoV4UBNiEItB7H0C', NULL, '2025-07-21 04:03:04'),
(14, 'omkar', '3@gmail.com', '$2y$10$9TRwToEI11GZoRJCtH3LHe3rVW.xXx0XmF7GI28gtMrdyMdBmaVge', NULL, '2025-07-21 04:22:43'),
(15, 'omksr', '123k73489d69j67@gmail.com', '$2y$10$XFqjRSZ8E1WF22Fg1qX9m.EjQqf75//gGJV2Uic3ovQh1.lfcBVbm', NULL, '2025-07-21 04:57:36'),
(17, 'omksr', '12kj3k73489d69j67@gmail.com', '$2y$10$tktUrfwOYg2nJ8ApBCdWPeSeLTMR5OOmD03HQYEWA0UejpLiIVbu6', NULL, '2025-07-21 05:07:25'),
(18, '2', '2@gmail.com', '$2y$10$Cf1dAX0eufCmGzP/.B/fHuaqFQw6c3WEO4AmjyhOdNzsJyXMkjhDK', NULL, '2025-07-21 09:23:53'),
(19, 'omkar', '123k7348wdsx969j67@gmail.com', '$2y$10$u50fQCjZvdWOBpDPnmxVbOtYKTT.Hcp5xDdoFTvjKWkZ8dBpUIlpG', NULL, '2025-07-21 10:13:22'),
(20, 'rehan', 'rehan@gmail.com', '$2y$10$HKHXC.0MGOIdgeRJ9ApI8eAH3w6kqDauiub47HOy3ufsigLewvdSG', NULL, '2025-07-22 21:08:43'),
(21, 'dccdc', 'ah@gmail.com', '$2y$10$M79dgEJL3qi1fyW3jcfD5.qjX4VMyk4JIlgv05J1Nawn33FrLD7/S', NULL, '2025-07-22 22:04:25'),
(22, 'kunal', 'k@gmail', '$2y$10$xoMDOiijLtdbvbHCrmmhcuHLbxyCfP.k9HKLsCcn/RTQx5E7j/qOm', NULL, '2025-07-23 23:39:24'),
(24, 'kunal', 'k4@gmail', '$2y$10$mzCdb6KWpkQJR0CHtp4LlOjv1KW8UHDNWFtjpp3aNF/AFTXfK5sZS', NULL, '2025-07-23 23:40:21'),
(25, 'kunal', 'k84@gmail', '$2y$10$l.BgiwrrV9kKoYAO/2.BnupXCFUxCjIDCdzY3VWW/xUG9JkeamyR6', NULL, '2025-07-23 23:40:58'),
(26, '2', '123k734896kgm9j67@gmail.com', '$2y$10$lN1aZjfCC7cdbOUivclwuuRSD2lkz4NKxpUdqZR7ecTd4cVpfo1HO', NULL, '2025-08-13 16:05:14');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_requests`
--

CREATE TABLE `vendor_requests` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_requests`
--

INSERT INTO `vendor_requests` (`id`, `vendor_id`, `business_name`, `contact`, `status`, `created_at`) VALUES
(1, 18, 'cctv ', '2222222222', 'Approved', '2025-08-13 16:47:00'),
(2, 26, 'colgate', '9049815641', 'Approved', '2025-08-13 17:05:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vendor_requests`
--
ALTER TABLE `vendor_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `vendor_requests`
--
ALTER TABLE `vendor_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`),
  ADD CONSTRAINT `services_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
