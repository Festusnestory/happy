-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 27, 2026 at 03:22 AM
-- Server version: 8.0.39-cll-lve
-- PHP Version: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trademo2_pre_site`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'Graphic Design', 'Creative visual content solutions including logos, branding, brochures, and marketing materials tailored to your business identity.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00'),
(4, 'Photography', 'Professional photography services capturing moments with precision for events, products, portraits, and more.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00'),
(5, 'Videography', 'High-quality video production services for events, promotions, interviews, and storytelling with a cinematic touch.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00'),
(6, 'Printing', 'Reliable and vibrant printing services for flyers, posters, business cards, banners, and branded materials.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00'),
(7, 'Web Design', 'Modern and responsive website designs that blend aesthetics with user experience for online presence and engagement.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00'),
(8, 'Social Media Management', 'Strategic planning, content creation, and audience engagement to grow and manage your brand across social platforms.', '2025-05-19 09:38:49', '2025-05-19 09:38:49', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `designers`
--

CREATE TABLE `designers` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `years_of_experience` int DEFAULT '0',
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `designers`
--

INSERT INTO `designers` (`id`, `name`, `profile_picture`, `years_of_experience`, `email`, `phone_number`, `created_at`) VALUES
(1, 'Nestory Festus', 'uploads/Theme (1).png', 5, 'festusnestory36@gmail.com', '0814126568', '2025-04-27 14:04:38'),
(2, 'Matheus Nangeni', 'uploads/WhatsApp Image 2025-03-04 at 08.59.03.jpeg', 9, 'nangeni@gmail.com', '0815306569', '2025-04-29 14:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `email_clicks`
--

CREATE TABLE `email_clicks` (
  `id` int NOT NULL,
  `designer_id` int NOT NULL,
  `clicked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `email_clicks`
--

INSERT INTO `email_clicks` (`id`, `designer_id`, `clicked_at`, `ip_address`) VALUES
(1, 1, '2025-05-09 14:01:42', '::1'),
(2, 1, '2025-06-05 07:35:59', '160.242.114.84');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `organizer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `name`, `description`, `event_date`, `event_time`, `location`, `organizer`, `created_at`, `updated_at`) VALUES
(1, 'Pitching event', 'Any one can have an optunity to shout their business idea', '2025-05-14', '05:58:00', 'Windhoek West', 'Nestor Festus', '2025-05-14 16:04:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int NOT NULL,
  `media_id` int NOT NULL,
  `designer_id` int DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `liked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `media_id`, `designer_id`, `ip_address`, `liked_at`) VALUES
(1, 1, NULL, '::1', '2025-05-15 11:42:41'),
(2, 3, NULL, '41.182.122.58', '2025-05-16 13:11:41'),
(3, 2, NULL, '41.182.122.58', '2025-05-16 15:09:07'),
(4, 1, NULL, '41.182.122.58', '2025-05-16 15:09:11'),
(5, 3, NULL, '160.242.109.72', '2025-05-18 09:40:43'),
(6, 3, NULL, '105.232.144.11', '2025-05-18 12:33:41'),
(7, 2, NULL, '105.232.144.11', '2025-05-18 12:33:43'),
(8, 3, NULL, '197.188.134.2', '2025-05-18 16:55:51'),
(9, 1, 1, '41.182.18.151', '2025-06-21 11:20:14'),
(10, 3, 2, '41.182.18.151', '2025-06-21 11:54:40'),
(11, 2, 1, '160.242.109.72', '2025-06-21 11:58:42');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int NOT NULL,
  `designer_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `subcategory_id` int DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` enum('image','video') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `designer_id`, `category_id`, `subcategory_id`, `file_path`, `file_type`, `title`, `description`, `uploaded_at`) VALUES
(1, 1, 3, 0, 'images/Theme (1).png', 'image', 'Logo', 'This is a test for the medial uploading on the site.', '2025-04-27 14:36:14'),
(2, 1, 4, 0, 'images/Brown Minimalist Home Interior Design Flyer.png', 'image', 'Flyer design', 'We deliver the best than being the best and more intelligent.', '2025-04-29 14:12:48'),
(3, 2, 6, 0, 'images/Navy Modern Illustrated Job Vacancy Flyer A4 (1).png', 'image', 'Web Design', 'Your Business growth maturity', '2025-04-29 14:18:07');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `email`, `subscribed_at`) VALUES
(0, 'lucasmartin958@gmail.com', '2025-06-05 07:37:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone_number`, `created_at`, `updated_at`) VALUES
(1, 'nestor@happymedia.com', 'nestor@happymedia.com', '$2y$10$0DwBI.LB4MSLYSVPzFPLl.8Gxomy15a25hbrJMvPo6lPYooS0MlwC', 'Festus Nestory', '0814126568', '2025-04-27 10:14:33', '2025-04-27 12:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `viewers`
--

CREATE TABLE `viewers` (
  `id` int NOT NULL,
  `media_id` int NOT NULL,
  `designer_id` int DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `viewers`
--

INSERT INTO `viewers` (`id`, `media_id`, `designer_id`, `ip_address`, `viewed_at`) VALUES
(1, 1, 1, '::1', '2025-05-15 11:43:17'),
(2, 2, 1, '41.182.122.58', '2025-05-16 13:10:29'),
(3, 3, 1, '41.182.122.58', '2025-05-16 15:09:24'),
(4, 2, 1, '160.242.109.72', '2025-05-18 09:36:32'),
(5, 3, 1, '160.242.109.72', '2025-05-18 09:40:16'),
(6, 3, 1, '105.232.144.11', '2025-05-18 12:19:41'),
(7, 2, 1, '105.232.144.11', '2025-05-18 12:31:15'),
(8, 2, 1, '105.232.176.27', '2025-05-31 12:02:16'),
(9, 3, 1, '105.232.176.27', '2025-05-31 12:03:09'),
(10, 3, 1, '160.242.114.84', '2025-06-05 07:42:17'),
(11, 1, 1, '160.242.114.84', '2025-06-05 07:42:48'),
(14, 2, 1, '41.182.18.151', '2025-06-21 11:23:29'),
(16, 3, 1, '41.182.18.151', '2025-06-21 11:37:04'),
(17, 1, 1, '41.182.18.151', '2025-06-21 11:53:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `designers`
--
ALTER TABLE `designers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_clicks`
--
ALTER TABLE `email_clicks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_ip_designer_click` (`ip_address`,`designer_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_id` (`media_id`),
  ADD KEY `designer_id` (`designer_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `designer_id` (`designer_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `viewers`
--
ALTER TABLE `viewers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_id` (`media_id`),
  ADD KEY `designer_id` (`designer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `designers`
--
ALTER TABLE `designers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `email_clicks`
--
ALTER TABLE `email_clicks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `viewers`
--
ALTER TABLE `viewers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `designers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`designer_id`) REFERENCES `designers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `viewers`
--
ALTER TABLE `viewers`
  ADD CONSTRAINT `viewers_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `viewers_ibfk_2` FOREIGN KEY (`designer_id`) REFERENCES `designers` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
