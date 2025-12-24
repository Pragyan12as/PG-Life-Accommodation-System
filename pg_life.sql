-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2025 at 01:25 PM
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
-- Database: `pg_life`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `property_id`, `user_id`, `full_name`, `phone`, `booking_date`, `status`) VALUES
(1, 11, 3, 'Swayam Pani', '4567889999', '2025-12-23 16:00:53', 'confirmed'),
(2, 9, 9, 'Mukesh Ambani', '4578988000', '2025-12-23 16:08:35', 'confirmed'),
(3, 12, 12, 'Sai Saswat Panda', '9853245689', '2025-12-24 04:06:25', 'confirmed'),
(4, 13, 6, 'MS Dhoni', '7777777777', '2025-12-24 04:27:42', 'cancelled'),
(5, 12, 1, 'Pragyan Saswat Panda', '9853627280', '2025-12-24 06:32:03', 'confirmed'),
(6, 13, 1, 'Pragyan Saswat Panda', '9853627280', '2025-12-24 06:44:18', 'confirmed'),
(7, 13, 7, 'Hardik Pandiya', '2356789766', '2025-12-24 06:45:41', 'confirmed'),
(8, 10, 1, 'Pragyan Saswat Panda', '9853627280', '2025-12-24 06:51:59', 'cancelled'),
(9, 10, 7, 'Hardik Pandiya', '2356789766', '2025-12-24 06:52:35', 'confirmed'),
(10, 12, 8, 'Rahul Dravid', '6768964367', '2025-12-24 06:54:21', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `state` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `address` text NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `total_beds` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `owner_id`, `title`, `state`, `type`, `price`, `address`, `description`, `image_path`, `created_at`, `image2`, `image3`, `total_beds`) VALUES
(6, 1, 'Jannat Palace', 'Odisha', '2 BHK', 6500.00, 'Patia, Bhubaneswar', 'Parking Space, Pool, Gym', '1766475169_Laxmi.jpg', '2025-12-23 07:32:49', '1766475169_img3.jpg', '1766475169_images2.jpg', 1),
(7, 1, 'Rohini Rooms', 'Maharashtra', 'Single Room', 13000.00, 'Pune', 'parking space', '1766475304_Lalita.jpg', '2025-12-23 07:35:04', '1766475304_images1.jpg', '1766475304_img4.jpg', 1),
(8, 6, 'Paradise Homes', 'Odisha', '2 BHK', 300000.00, 'Maharastra', 'Pool, parking, garden, hellipad, Farmhouse', '1766501071_thala1.jpg', '2025-12-23 14:44:31', '1766501071_thala2.jpg', '1766501071_thala3.jpg', 1),
(9, 7, 'HP Houses', 'Delhi', 'Single Room', 16000.00, 'Ncr', 'wifi, parking', '1766503906_hp1.jpeg', '2025-12-23 15:31:46', '1766503906_hp2.jpeg', '1766503906_hp3.jpeg', 1),
(10, 8, 'RD Houses', 'Odisha', 'Single Room', 15000.00, 'Bangaluru', 'Wifi, 24 hr electricity, parking', '1766504201_rd1.jpg', '2025-12-23 15:36:41', '1766504201_rd2.jpg', '1766504201_rd3.jpg', 1),
(11, 9, 'Antilia', 'Maharashtra', '2 BHK', 45000.00, 'Mumbai', 'ac, fan, wifi, parking', '1766504547_mk1.jpeg', '2025-12-23 15:42:27', '1766504547_mk2.jpeg', '1766504547_mk3.jpeg', 1),
(12, 11, 'Rs Pg', 'Maharashtra', 'Single Room', 3500.00, 'Mumbai', 'wifi, ac, non ac, parking space', 'rd3.jpg', '2025-12-24 04:03:39', NULL, NULL, 10),
(13, 6, 'MS house 2', 'Delhi', '2 BHK', 20000.00, 'Noida', 'wifi, ac, parking', 'ms3.jpeg', '2025-12-24 04:22:38', 'ms1.jpeg', 'ms2.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `property_id`, `user_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 11, 3, 5, 'looks good!!', '2025-12-23 16:00:44'),
(2, 9, 9, 5, 'Good!!', '2025-12-23 16:08:50'),
(3, 12, 12, 4, 'ok', '2025-12-24 04:06:17'),
(4, 12, 1, 3, 'nice\r\n', '2025-12-24 06:31:41'),
(5, 13, 1, 3, 'wow', '2025-12-24 06:44:12'),
(6, 13, 7, 5, 'good', '2025-12-24 06:45:36'),
(7, 10, 1, 5, 'good', '2025-12-24 06:51:54'),
(8, 10, 7, 5, 'nice', '2025-12-24 06:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `role` enum('student','owner') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
(1, 'Pragyan Saswat Panda', 'psp@gmail.com', 'Psp@07', '9853627280', 'owner', '2025-12-23 05:30:49'),
(3, 'Swayam Pani', 'Swayam@gmail.com', 'Sway@18', '4567889999', 'student', '2025-12-23 14:03:20'),
(5, 'Virat Kohli', 'Vk@gmail.com', 'Vk@18', '8888888888', 'student', '2025-12-23 14:35:51'),
(6, 'MS Dhoni', 'Ms@gmail.com', 'Ms@07', '7777777777', 'owner', '2025-12-23 14:40:03'),
(7, 'Hardik Pandiya', 'Hp@gmail.cpm', 'Hp@12', '2356789766', 'owner', '2025-12-23 15:27:54'),
(8, 'Rahul Dravid', 'Rd@gmail.com', 'Rd@12', '6768964367', 'owner', '2025-12-23 15:33:05'),
(9, 'Mukesh Ambani', 'Mk@gmail.com', 'Mk@12', '4578988000', 'owner', '2025-12-23 15:37:54'),
(10, 'Piyush Jena', 'Pj@gmail.com', 'Pj@12', '7687432234', 'student', '2025-12-23 15:44:09'),
(11, 'Rohit Sharma', 'Rs@gmail.com', 'Rs@12', '4545454545', 'owner', '2025-12-24 03:53:02'),
(12, 'Sai Saswat Panda', 'Sai@gmail.com', 'Sai@12', '9853245689', 'student', '2025-12-24 04:05:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`),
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
