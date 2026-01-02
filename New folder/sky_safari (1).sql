-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 06:34 AM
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
-- Database: `sky_safari`
--

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plane_id` int(11) NOT NULL,
  `route_from` varchar(100) NOT NULL,
  `route_to` varchar(100) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','confirmed','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `persons` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `planes`
--

CREATE TABLE `planes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `capacity` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `planes`
--

INSERT INTO `planes` (`id`, `name`, `category`, `capacity`, `description`, `image`) VALUES
(1, 'Cessna Citation XLS+', 'Light Jet', 8, 'A comfortable light jet ideal for short business trips.', 'jet1.jpg'),
(2, 'Learjet 75', 'Light Jet', 9, 'Compact and luxurious for quick private flights.', 'jet2.jpg'),
(3, 'HondaJet Elite', 'Light Jet', 6, 'Efficient and elegant light aircraft for executive travel.', 'jet3.jpg'),
(4, 'Pilatus PC-24', 'Light Jet', 8, 'Swiss-made jet combining performance and comfort.', 'jet4.jpg'),
(5, 'Embraer Phenom 300', 'Light Jet', 7, 'Top performance and elegant interior for business flyers.', 'jet5.jpg'),
(6, 'Gulfstream G500', 'Private Jet', 18, 'Luxury and range combined for international travel.', 'pjet1.jpg'),
(7, 'Dassault Falcon 900LX', 'Private Jet', 14, 'Premium cabin with exceptional comfort.', 'pjet2.jpg'),
(8, 'Bombardier Global 6000', 'Private Jet', 17, 'Ultra-long range and ultimate style for business executives.', 'pjet3.jpg'),
(9, 'Embraer Legacy 650', 'Private Jet', 13, 'Reliable long-range private jet with stylish design.', 'pjet4.jpg'),
(10, 'Cessna Citation X+', 'Private Jet', 12, 'One of the fastest business jets ever built.', 'pjet5.jpg'),
(11, 'ATR 72', 'Regional Turboprop', 70, 'Reliable regional aircraft for short-haul group travel.', 'tprop1.jpg'),
(12, 'Dash 8 Q400', 'Regional Turboprop', 74, 'Modern twin-engine turboprop for regional routes.', 'tprop2.jpg'),
(13, 'Saab 340B', 'Regional Turboprop', 34, 'Efficient and dependable aircraft for smaller groups.', 'tprop3.jpg'),
(14, 'Beechcraft 1900D', 'Regional Turboprop', 19, 'Compact aircraft for regional and charter flights.', 'tprop4.jpg'),
(15, 'Jetstream 41', 'Regional Turboprop', 29, 'Economical and reliable aircraft for short-distance flights.', 'tprop5.jpg'),
(16, 'Bell 429', 'Helicopter', 6, 'Luxury twin-engine helicopter for quick air transfers.', 'heli1.jpg'),
(17, 'Airbus H145', 'Helicopter', 8, 'Powerful helicopter ideal for business or scenic travel.', 'heli2.jpg'),
(18, 'AgustaWestland AW109', 'Helicopter', 7, 'Fast and elegant helicopter for VIP travel.', 'heli3.jpg'),
(19, 'Robinson R66', 'Helicopter', 5, 'Efficient and lightweight helicopter for short routes.', 'heli4.jpg'),
(21, '20th', 'Helicopter', 5, 'asd', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(2, 'test', 'test@gmail.com', '$2y$10$r.bhrP8Hr3xUfOa9w0hI6eXn16G6zA58jAWeY5YScUCG0YGjHnKkO', 'user', '2025-10-12 20:45:41'),
(3, 'Admin', 'admin@skysafari.com', '$2y$10$9H7D9TQ4O2A5tKZ1GlvN/.n83DMe8Z5D9lLoaSff36r4qYhvOZ5CS', 'admin', '2025-10-12 21:24:55'),
(4, 'test1', 'test1@gmail.com', '$2y$10$6hEC0tGvWASHJ3CFDMy.yuMxgTkWayv9sXYzEG/AEkTjA39xB4.BW', 'user', '2025-10-12 21:56:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plane_id` (`plane_id`);

--
-- Indexes for table `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `planes`
--
ALTER TABLE `planes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inquiries_ibfk_2` FOREIGN KEY (`plane_id`) REFERENCES `planes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
