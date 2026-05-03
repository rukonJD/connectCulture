-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 09:38 PM
-- Server version: 8.0.40
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `culture_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$8v4smlhs6jVDcvevvXgzbuOHdaORB2T3uLbcWnJivs/dxr45Ki2La', '2026-04-14 02:17:13'),
(2, 'admin', 'a@gmail.com', '112233', '2026-04-21 23:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
  `id` int NOT NULL,
  `area_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `areas`
--

INSERT INTO `areas` (`id`, `area_name`, `created_at`) VALUES
(1, 'Hatfield', '2026-04-15 06:35:31'),
(2, 'St Albans', '2026-04-15 06:35:31'),
(3, 'Luton', '2026-04-15 06:35:31'),
(4, 'london', '2026-04-15 06:51:36'),
(5, 'Essex', '2026-04-15 07:06:12'),
(6, 'manchester', '2026-04-19 05:59:34'),
(7, 'Enfield', '2026-04-23 13:05:06');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int NOT NULL,
  `category_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `category_name`, `created_at`) VALUES
(1, 'Original Artwork', '2026-04-24 03:51:27'),
(2, 'Books and Magazines', '2026-04-24 03:51:27'),
(3, 'Handmade Craft', '2026-04-24 03:51:27'),
(4, 'Artisan goods', '2026-04-24 03:51:27');

-- --------------------------------------------------------

--
-- Table structure for table `product_votes`
--

CREATE TABLE `product_votes` (
  `id` int NOT NULL,
  `resident_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `vote_type` enum('up','down') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'up',
  `service_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_votes`
--

INSERT INTO `product_votes` (`id`, `resident_id`, `product_id`, `created_at`, `vote_type`, `service_id`) VALUES
(46, 12, 12, '2026-04-24 14:59:58', 'up', NULL),
(47, 12, 11, '2026-04-24 15:00:03', 'up', NULL),
(48, 12, 10, '2026-04-24 15:00:05', 'down', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `area` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `profile_photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `full_name`, `email`, `password`, `phone`, `area`, `postal_code`, `created_at`, `profile_photo`) VALUES
(10, 'Niyam Rahman', 'niyam@gmail.com', '$2y$10$3Xyf.h6GuRxGXYWACTGzLeY.SfY3c9u9MjAI0999WdhhHDcfwhLTG', '01833195927', 'Luton', 'LU15ZA', '2026-04-24 03:03:31', '1776999811_niyam passport pic.JPG'),
(11, 'Rukon', 'rukon@gmail.com', '$2y$10$URq90XEHztltJfROxcwpDOMLR0AzBVK8FJWng5A1SNfTT.kgUei2S', '123456789', 'london', 'LD5 1GD', '2026-04-24 05:18:43', '1777007923_cr.jpg'),
(12, 'আল মামুন', 'm@gmail.com', '$2y$10$duaQ7ghLXB4oNRYfpgj1m.VR7zd9dYekV1owzpwL0/mAuRX39ceLq', '01571272327', 'Essex', '1206', '2026-04-24 14:41:08', '1777041668_mamun photo.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int NOT NULL,
  `category_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `category_name`, `created_at`) VALUES
(1, 'Art Classes', '2026-04-24 03:51:27'),
(2, 'Live Theatre', '2026-04-24 03:51:27'),
(3, 'Guided Cultural Tours', '2026-04-24 03:51:27'),
(4, 'Museum & Gallery Programme', '2026-04-24 03:51:27'),
(5, 'Photography & Videography', '2026-04-24 03:51:27');

-- --------------------------------------------------------

--
-- Table structure for table `service_votes`
--

CREATE TABLE `service_votes` (
  `id` int NOT NULL,
  `service_id` int DEFAULT NULL,
  `resident_id` int DEFAULT NULL,
  `vote_type` enum('up','down') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_votes`
--

INSERT INTO `service_votes` (`id`, `service_id`, `resident_id`, `vote_type`, `created_at`) VALUES
(1, 1, 6, 'up', '2026-04-23 10:56:41'),
(2, 1, 8, 'down', '2026-04-23 12:09:33'),
(3, 2, 6, 'up', '2026-04-23 16:43:19'),
(5, 3, 9, 'up', '2026-04-23 21:00:28'),
(7, 4, 11, 'up', '2026-04-24 05:20:36'),
(8, 5, NULL, 'up', '2026-04-24 09:41:25'),
(9, 5, NULL, 'down', '2026-04-24 09:41:27'),
(10, 5, NULL, 'down', '2026-04-24 09:41:28'),
(11, 5, NULL, 'up', '2026-04-24 09:41:30'),
(12, 4, NULL, 'down', '2026-04-24 09:41:34'),
(13, 4, NULL, 'up', '2026-04-24 09:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `smes`
--

CREATE TABLE `smes` (
  `id` int NOT NULL,
  `company_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `area` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sme_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `service_types` text COLLATE utf8mb4_general_ci,
  `product_types` text COLLATE utf8mb4_general_ci,
  `description` text COLLATE utf8mb4_general_ci,
  `company_photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smes`
--

INSERT INTO `smes` (`id`, `company_name`, `email`, `password`, `phone`, `area`, `postal_code`, `sme_type`, `service_types`, `product_types`, `description`, `company_photo`) VALUES
(10, 'cinnamon', 'cinnamon@gmail.com', '$2y$10$RqDq/ahu7tP.rHFBp.S4oO4EUBGkblc74xl3NcTb983ADw/zQseJy', '0123456789', 'Hatfield', 'AL109BU', 'Cultural Product', '', 'Artisan goods', 'this is Artisan goods store. here you can get All kinds off products.', '1776999939_set-menu.jpg'),
(11, 'Herts Photography Company', 'herts@gmail.com', '$2y$10$9WXxyPN9vyAgzGwYusCCvODZs5N4cKO78rAPL7bKXjrXbzcEXwske', '0123456789', 'Hatfield', 'AL6LKH', 'Cultural Service', '', '', 'WE ARE A VERY OLD PHOTOGRAPHY COMPANY.', '1777001111_images.jpg'),
(12, 'peri', 'peri@gmail.com', '$2y$10$UyqU1QGHzRueiSCvzrF.j.omBRVEodgJBgRtUEwpANJFQcfjPXrdC', '123456789', 'manchester', 'mn25aav', 'Cultural Service', '', '', 'this is a new company', '1777021672_cr7.jpg'),
(13, 'Art studio', 'art@gmail.com', '$2y$10$8tJm32Ij/M9ja19KsoEl1OxefbLJhbfKgniQU50Fp7c46IRHlGik2', '07888444', 'Enfield', 'we3rt', 'Cultural Service', '', '', 'we', '1777040486_Bus booking logo.png'),
(14, 'Rhythm Roots Academy', 'rhythm@gmail.com', '$2y$10$GbXdK5OjmxroPMu8shyQMuVbHL18wMpdeVmX/GkWFRq/uKHgt.vDK', '07222333444', 'Enfield', 'E8 1LL', 'Cultural Service', '', '', 'A music academy providing lessons, live shows, and cultural music events for all age groups.', '1777057142_music_sme.jpg'),
(15, 'London Street Theatre', 'london@gmail.com', '$2y$10$D8K9IEbol4hdDohve852HuBmCJ87G38vpyRs4z8ejt3FHhYDDWyde', '07333444555', 'london', 'SW1A 1AA', 'Cultural Service', '', '', 'A community-based theatre group delivering engaging live performances and acting training.', '1777057231_Live_Theatre.jpg'),
(16, 'Heritage Walks UK', 'heritage@gmail.com', '$2y$10$6MqQ4wa9uzujAYenpdZDiet.cTSmkzD6ZCMIQBdkNs74pPH50IeUW', '07444555666', 'Luton', 'SE10 9NF', 'Cultural Service', '', '', 'Offering guided tours exploring historical landmarks and cultural heritage across the city.', '1777057340_tour.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `sme_products`
--

CREATE TABLE `sme_products` (
  `id` int NOT NULL,
  `sme_id` int NOT NULL,
  `product_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_details` text COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `product_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sme_products`
--

INSERT INTO `sme_products` (`id`, `sme_id`, `product_name`, `price`, `product_details`, `category`, `created_at`, `product_image`) VALUES
(10, 10, 'Cup', 100.00, 'its a ciramic cup . its belogs to nigerian culture', 'Artisan goods', '2026-04-24 04:09:40', '1777003780_images (1).jpg'),
(11, 10, 'test', 34.00, 'this is testing', 'Artisan goods', '2026-04-24 13:40:46', '1777038046_Screenshot 2026-04-18 012242.jpg'),
(12, 13, 'Sunset Over Thames Painting', 40.00, 'need details', 'Original Artwork', '2026-04-24 14:38:40', '1777041520_Bus booking logo.png'),
(13, 13, 'Abstract Canvas Painting', 35.00, 'A vibrant abstract painting created using acrylic colors, perfect for modern home decor.', 'Original Artwork', '2026-04-24 15:37:16', '1777045036_orginal_artwork.jpeg'),
(14, 16, 'Wooden Handcrafted Sculpture', 33.99, 'A unique wooden sculpture carved by skilled artisans showcasing cultural craftsmanship.', 'Handmade Craft', '2026-04-24 19:05:42', '1777057542_handcraft.jpeg'),
(15, 14, 'Cultural Festival Poster', 19.99, 'A beautifully designed poster celebrating cultural events and artistic expression.', 'Original Artwork', '2026-04-24 19:10:46', '1777057846_poster.jpeg'),
(16, 15, 'Abstract Canvas Painting', 219.99, 'A vibrant abstract painting created using acrylic colors, perfect for modern home decor.', 'Original Artwork', '2026-04-24 19:13:58', '1777058038_OriginalArtwork.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `sme_services`
--

CREATE TABLE `sme_services` (
  `id` int NOT NULL,
  `sme_id` int NOT NULL,
  `service_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `service_details` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `service_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sme_services`
--

INSERT INTO `sme_services` (`id`, `sme_id`, `service_name`, `service_details`, `price`, `category`, `service_image`, `created_at`) VALUES
(4, 11, 'Photography event', 'we are creating a new event on photography. it will be open for all. per day unlimited photo you can take and its cots only 100 GBP per person. If it is group photo then extra charge will be applied', 100.00, 'Photography', '1777001278_AdobeStock_150026021.jpeg', '2026-04-24 03:27:58'),
(5, 12, 'guided tour org', 'ghjdhtyglhkjh/kll', 300.00, 'Guided Cultural Tours', '', '2026-04-24 09:08:48'),
(6, 13, 'Heritag Art Studio', 'fhfhhfhfh', 449.00, 'Art Classes', '1777041443_Screenshot 2024-11-17 191934.png', '2026-04-24 14:37:23'),
(7, 13, 'Guitar Lessons for Beginners', 'Learn basic chords, strumming patterns, and simple songs with guided lessons suitable for all ages.', 45.00, 'Music Lessons', '1777044868_music_sme.jpg', '2026-04-24 15:34:28'),
(8, 16, 'Historical City Walking Tour', 'Explore the rich cultural history of the city with a guided walking tour covering landmarks and hidden stories.', 56.00, 'Design', '1777057436_tour.jpeg', '2026-04-24 19:03:56'),
(9, 14, 'Weekly Open Mic Night', 'A platform for local artists, poets, and musicians to perform and share their creativity with the community.', 105.00, 'Music Lessons', '1777058604_mic.jpeg', '2026-04-24 19:09:06'),
(10, 15, 'Community Theatre Show', 'Enjoy a live cultural performance featuring local actors showcasing modern and traditional storytelling.', 88.00, 'Theatre', '1777057958_theater_show.jpeg', '2026-04-24 19:12:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`) VALUES
(1, 'niyam rahm', 'niyam01833@gmail.com'),
(3, 'google', 'niyam0183@gmail.com'),
(4, 'jhjgfjghf', 'niyam018@gmail.com'),
(5, 'joyed', 'niyam01@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `area_name` (`area_name`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `product_votes`
--
ALTER TABLE `product_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vote` (`resident_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `service_votes`
--
ALTER TABLE `service_votes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smes`
--
ALTER TABLE `smes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `sme_products`
--
ALTER TABLE `sme_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sme_id` (`sme_id`);

--
-- Indexes for table `sme_services`
--
ALTER TABLE `sme_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sme_id` (`sme_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_votes`
--
ALTER TABLE `product_votes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service_votes`
--
ALTER TABLE `service_votes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `smes`
--
ALTER TABLE `smes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sme_products`
--
ALTER TABLE `sme_products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sme_services`
--
ALTER TABLE `sme_services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_votes`
--
ALTER TABLE `product_votes`
  ADD CONSTRAINT `product_votes_ibfk_1` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_votes_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `sme_products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sme_products`
--
ALTER TABLE `sme_products`
  ADD CONSTRAINT `sme_products_ibfk_1` FOREIGN KEY (`sme_id`) REFERENCES `smes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sme_services`
--
ALTER TABLE `sme_services`
  ADD CONSTRAINT `sme_services_ibfk_1` FOREIGN KEY (`sme_id`) REFERENCES `smes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
