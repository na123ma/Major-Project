-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2025 at 06:10 AM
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
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `booking_date` date NOT NULL,
  `return_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'Paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `car_id`, `name`, `email`, `phone`, `booking_date`, `return_date`, `created_at`, `amount`, `user_id`, `address`, `status`) VALUES
(46, 66, 'Sai Krishna', 'vsaikrishna2468@gmail.com', '08523873185', '2024-12-13', '2024-12-15', '2024-12-13 09:01:02', 800.00, '66705', 'Karimnagar, Makamma thota, Makamma thota', 'Paid'),
(47, 66, 'sadha', 'sadhana@gmail.com', '8523873185', '2024-12-14', '2024-12-28', '2024-12-13 09:27:29', 5600.00, '66705', 'Karimnagar, Makamma thota, Makamma thota', 'Paid'),
(48, 67, 'Sai Krishna', 'vsaikrishna2468@gmail.com', '08523873185', '2025-01-22', '2025-01-25', '2025-01-22 04:18:01', 1200.00, '678', 'Karimnagar, Makamma thota, Makamma thota', 'Paid'),
(49, 66, 'rajini', 'rajini@gmail.com', '8523873184', '2025-04-21', '2025-04-23', '2025-04-21 03:45:21', 800.00, '6805', 'Ramnagar', 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `image` blob NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `city` varchar(255) NOT NULL,
  `availability` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `fuelType` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `fuel_type` varchar(50) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `image`, `name`, `price`, `city`, `availability`, `brand`, `fuelType`, `description`, `fuel_type`) VALUES
(66, 0x424d57312e6a7067, 'BMW', 400.00, 'Hyderabad ', 'yes', 'BMW X1', NULL, 'BMW', 'Diesel'),
(67, 0x46726f6e742072696768742e6a7067, 'Maruti Dzire 2024 ', 400.00, 'karimnagar', 'yes', 'Mahindra', NULL, 'hello', 'Petrol'),
(68, 0x63726574612d6578746572696f722d72696768742d66726f6e742d74687265652d717561727465722d352e6a7067, 'Hyundai Creta', 600.00, 'Hyderabad', 'yes', 'Hyundai Creta', NULL, 'This mid-size SUV looks premium with consistent quality. Its cabin is spacious and gets modern equipment as well. It drives well whether one chooses the petrol or diesel engine powertrain with smooth gearboxes.', 'Diesel');

-- --------------------------------------------------------

--
-- Table structure for table `rental_registrations`
--

CREATE TABLE `rental_registrations` (
  `username` varchar(50) NOT NULL,
  `phone` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(350) NOT NULL,
  `user_id` varchar(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_registrations`
--

INSERT INTO `rental_registrations` (`username`, `phone`, `email`, `password`, `user_id`) VALUES
('saikrishna', 1234567890, 'vsaikrishna2468@gmail.com', 'saikrishna', ''),
('saikrishna', 1234567890, 'vsaikrishna2468@gmail.com', 'hello', ''),
('saikrishna', 2147483647, 'vsaikrishna2468@gmail.com', 'never', '666aca2a34583'),
('ever', 2147483647, 'ever@gmail.com', 'ever', '666acad025ffa'),
('hello', 2147483647, 'vsaikrishna2468@gmail.com', 'sai', '6670286258f00'),
('hai', 2147483647, 'hai@gmail.com', 'hai', '66705f4d1a4a4'),
('krishna', 2147483647, 'krishna@gmail.com', 'kittu', '66705fae04840'),
('kittu', 2147483647, 'kittu@gmail.com', 'kittu', '66710a42c9340'),
('rbl', 2145637536, 'rgl@gmail.com', 'rbl', '66711a33d39de'),
('evernever', 1324542212, 'evernever@gmail.com', 'evernever', '6671268daaff4'),
('vinay', 987654321, 'vinay@gmail.com', 'vinay', '678a72a3dafa2'),
('aa', 2147483647, 'aa@gmail.com', 'aa', '67c17d61297b2'),
('rajini', 2147483647, 'rajini@gmail.com', 'rajini', '6805bebb88c0e');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `review` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `review`, `rating`, `created_at`) VALUES
(3, 'evernever', 'evernever', 3, '2024-06-18 06:25:10'),
(4, 'rajini', 'good service', 4, '2025-04-21 03:50:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
