-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 10:03 AM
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
-- Database: `resort_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `guests` int(11) NOT NULL,
  `room` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `checkin`, `checkout`, `guests`, `room`, `created_at`) VALUES
(1, 'abdul manap', 'm-10506824@moe-dl.edu.my', '0178989823', '2025-08-04', '2025-08-21', 423, 'Deluxe Ocean View', '2025-08-13 03:31:54'),
(2, 'JH', 'm-10506824@moe-dl.edu.my', '0178989823', '2025-08-08', '2025-08-30', 10, 'Deluxe Ocean View', '2025-08-13 03:49:26'),
(3, 'abdul manap', 'm-10506824@moe-dl.edu.my', '0178989823', '2025-08-11', '2025-08-27', 200, 'Deluxe Ocean View', '2025-08-13 04:11:23'),
(4, 'abdul manap', 'm-10506824@moe-dl.edu.my', '0178989823', '2025-08-20', '2025-08-30', 324, 'Deluxe Ocean View', '2025-08-13 04:39:16'),
(5, 'abdul manap', 'm-10506824@moe-dl.edu.my', '0178989823', '2025-08-13', '2025-08-30', 234234, 'Deluxe Ocean View', '2025-08-13 05:54:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
