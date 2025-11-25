-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 25, 2025 at 05:15 AM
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
-- Database: `hotel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `guests` int(11) NOT NULL,
  `room` varchar(50) NOT NULL,
  `breakfast` varchar(20) NOT NULL,
  `payment` varchar(50) NOT NULL,
  `status_payment` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `room_id` int(11) DEFAULT NULL,
  `status` enum('booked','checkedout') DEFAULT 'booked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `checkin`, `checkout`, `guests`, `room`, `breakfast`, `payment`, `status_payment`, `created_at`, `room_id`, `status`) VALUES
(1, 'Althof', 'adwadd@gmail.com', '081123131', '2025-09-02', '2025-09-26', 5, 'Executive One-Bedroom Suite', '', 'Transfer Bank', '', '2025-09-02 07:42:54', 1, 'booked'),
(2, 'Franz', 'sfhaih@gmail.com', '08123123321', '2025-05-21', '2025-05-26', 8, 'Executive One-Bedroom Suite', '', 'Transfer Bank', '', '2025-09-23 03:44:38', 1, 'booked'),
(3, 'portugal', 'portugal@gmail.com', '12331123', '2220-02-22', '2220-02-24', 2, 'Executive One-Bedroom Suite', '', 'Transfer Bank', '', '2025-09-24 00:24:45', 1, 'booked'),
(4, 'juara', 'juara@email.com', '08123123321', '2025-02-02', '2025-02-04', 3, 'Executive One-Bedroom Suite', '', 'Transfer Bank', '', '2025-09-24 03:35:12', 1, 'booked'),
(5, 'Kuala', 'awdwad@gmail.com', '08123123321', '2025-01-01', '2025-01-03', 2, 'Premier Room', '', 'E-Wallet', '', '2025-09-24 03:43:49', 2, 'booked'),
(6, 'juara', 'juara1@email.com', '08123123321', '2025-03-23', '2025-03-26', 2, 'Premier Room', '', 'Transfer Bank', '', '2025-09-24 03:54:25', 2, 'booked'),
(7, 'ujang', 'cibai@email', '08123123321', '2025-05-12', '2025-05-13', 1, 'Premier Room', '', 'E-Wallet', '', '2025-09-25 01:45:47', 2, 'booked'),
(8, 'ujang', 'adwawd@gmail.com', '1233200222', '2200-02-23', '3123-02-23', 3, 'Premier Room', '', 'Transfer Bank', '', '2025-11-10 07:43:18', NULL, 'booked'),
(9, 'ujang', 'william@example', '080808080808', '2025-11-24', '2025-11-25', 4, 'Grand Deluxe Room', '', 'Transfer Bank', '', '2025-11-24 12:27:59', NULL, 'booked'),
(10, 'william', 'william@example', '080808080808', '2025-12-01', '2025-12-03', 2, 'Executive One-Bedroom Suite', 'With BreakFast', 'E-Wallet', '', '2025-11-24 13:52:29', NULL, 'booked'),
(11, 'william', 'william@example', '080808080808', '2025-12-01', '2025-12-03', 2, 'Executive One-Bedroom Suite', 'With BreakFast', 'E-Wallet', '', '2025-11-24 13:53:08', NULL, 'booked'),
(12, 'william', 'william@example', '080808080808', '2025-12-01', '2025-12-03', 2, 'Executive One-Bedroom Suite', 'With BreakFast', 'E-Wallet', '', '2025-11-24 13:54:46', NULL, 'booked'),
(13, 'william', 'william@example', '080808080808', '2025-12-01', '2025-12-03', 2, 'Executive One-Bedroom Suite', 'With BreakFast', 'E-Wallet', '', '2025-11-24 13:55:10', NULL, 'booked'),
(14, 'william', 'william@example', '080808080808', '2025-12-01', '2025-12-03', 2, 'Executive One-Bedroom Suite', 'With BreakFast', 'E-Wallet', 'pending', '2025-11-24 13:55:40', NULL, 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `booking_id`, `user_id`, `invoice_number`, `total`, `status`, `created_at`) VALUES
(1, 5, 5, 'INV-20250924-0005', 1000000.00, 'pending', '2025-09-24 03:43:49'),
(2, 6, 5, 'INV-20250924-0006', 1000000.00, 'pending', '2025-09-24 03:54:25'),
(3, 7, 4, 'INV-20250925-0007', 1000000.00, 'pending', '2025-09-25 01:45:47'),
(4, 8, 4, 'INV-20251110-0008', 1000000.00, 'pending', '2025-11-10 07:43:18'),
(5, 9, 4, 'INV-20251124-0009', 2500000.00, 'pending', '2025-11-24 12:27:59'),
(6, 10, 1, 'INV-20251124-0010', 1700000.00, 'pending', '2025-11-24 13:52:29'),
(7, 11, 1, 'INV-20251124-0011', 1700000.00, 'pending', '2025-11-24 13:53:08'),
(8, 12, 1, 'INV-20251124-0012', 1700000.00, 'pending', '2025-11-24 13:54:46'),
(9, 13, 1, 'INV-20251124-0013', 1700000.00, 'pending', '2025-11-24 13:55:10'),
(10, 14, 1, 'INV-20251124-0014', 1700000.00, 'pending', '2025-11-24 13:55:40');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `type`, `price`, `stock`) VALUES
(1, 'Executive One-Bedroom Suite', 'Executive', 1500000, 34),
(2, 'Premier Room', 'Premier', 1800000, 67),
(3, 'Grand Deluxe Room', 'Grand Deluxe', 2500000, 45);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('Admin','Resepsionis','User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'william', '123', 'Admin'),
(2, 'franz', '123', 'Resepsionis'),
(3, 'andre', 'juna', 'Resepsionis'),
(4, 'ujang', '123', 'User'),
(5, 'kursi', '123', 'User'),
(6, 'juna', '123', 'Resepsionis'),
(7, 'pola', 'admin123', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_booking` (`booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
