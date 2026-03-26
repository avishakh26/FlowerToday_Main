-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 11:33 AM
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
-- Database: `flowershop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `user_id` int(11) NOT NULL,
  `flower_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flower`
--

CREATE TABLE `flower` (
  `flower_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flower`
--

INSERT INTO `flower` (`flower_id`, `name`, `description`, `price`, `image`, `stock`) VALUES
(1, 'Rose', 'A popular garden flower known for its layered petals and pleasant fragrance.', 50.00, 'rose.jpg', 0),
(2, 'Tulip', 'Colorful spring flower known for its elegant cup shape.', 80.00, 'tulip.jpg', 0),
(3, 'Daisies', 'Bright white petals with a yellow center, symbolizing purity.', 60.00, 'daisies.jpg', 80),
(4, 'Sunflowers', 'Large vibrant yellow flowers that follow the sun.', 300.00, 'sunflowers.jpg', 70),
(5, 'Marigold', 'Golden-orange flower often used in decorations and festivals.', 90.00, 'marigold.jpg', 120),
(6, 'Carnations', 'Fragrant ruffled flowers available in many colors.', 140.00, 'carnations.jpg', 80);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `delivery_address` varchar(255) NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `delivery_address`, `delivery_date`, `total_price`, `user_id`, `order_status`) VALUES
(9, 'RAMISA', '2026-12-15', 1620.00, 123, 'Pending'),
(10, 'KdramaLand', '1234-12-03', 1150.00, 123, 'Pending'),
(11, 'KdramaLand', '2026-03-24', 170.00, 123, 'Pending'),
(12, 'KdramaLand', '2026-03-24', 170.00, 123, 'Pending'),
(13, 'KdramaLand', '2026-03-10', 50.00, 123, 'Pending'),
(14, 'KdramaLand', '2026-03-10', 50.00, 123, 'Pending'),
(15, 'jk', '2026-03-03', 80.00, 123, 'Pending'),
(16, 'jk', '2026-03-03', 0.00, 123, 'Pending'),
(17, 'jk', '2026-03-03', 0.00, 123, 'Pending'),
(18, 'j', '2026-03-02', 50.00, 123, 'Pending'),
(19, 'jk', '2026-04-01', 2350.00, 123, 'Pending'),
(20, 'y', '2026-03-31', 130.00, 123, 'Pending'),
(21, 'Oppa', '2026-02-09', 740.00, 123, 'Pending'),
(22, 'KdramaLand', '2026-03-11', 50.00, 123, 'Pending'),
(23, 'l', '2026-03-04', 80.00, 123, 'Pending'),
(24, 'Houstan', '2026-03-01', 80.00, 123, 'Pending'),
(25, 'jk', '2026-03-03', 60.00, 123, 'Pending'),
(26, 'm', '2026-03-01', 0.00, 123, 'CONFIRMED'),
(27, 'Houstan', '2026-03-16', 300.00, 123, 'CONFIRMED'),
(28, '1', '2026-03-03', 80.00, 123, 'CONFIRMED'),
(29, 'KdramaLand', '2026-03-03', 80.00, 123, 'CONFIRMED'),
(30, 'KdramaLand', '2026-03-03', 130.00, 123, 'CONFIRMED'),
(31, 'KdramaLand', '2026-03-03', 80.00, 123, 'CONFIRMED'),
(32, 'jk', '2026-03-03', 5440.00, 123, 'CONFIRMED'),
(33, 'j', '2026-03-12', 360.00, 769, 'CONFIRMED'),
(34, 'KdramaLand', '2026-03-03', 60.00, 769, 'CONFIRMED'),
(35, 'uttara sector 5', '2026-03-28', 120.00, 123, 'Pending'),
(36, 'uttara sector 5', '2026-03-28', 230.00, 123, 'Pending'),
(37, 'uttara sector 5', '2026-03-28', 150.00, 123, 'Pending'),
(38, 'uttara sector 5', '2026-03-27', 150.00, 769, 'Pending'),
(39, 'uttara sector 5', '2026-03-27', 150.00, 769, 'CONFIRMED'),
(40, 'uttara sector 5', '2026-03-28', 840.00, 769, 'CONFIRMED');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `order_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `price` decimal(8,2) NOT NULL,
  `order_id` int(11) NOT NULL,
  `flower_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_item`
--

INSERT INTO `order_item` (`order_item_id`, `quantity`, `price`, `order_id`, `flower_id`) VALUES
(5, 30, 50.00, 9, 1),
(6, 2, 60.00, 9, 3),
(7, 23, 50.00, 10, 1),
(8, 1, 90.00, 11, 5),
(9, 1, 80.00, 11, 2),
(10, 1, 50.00, 13, 1),
(11, 1, 80.00, 15, 2),
(12, 1, 50.00, 18, 1),
(13, 34, 50.00, 19, 1),
(14, 13, 50.00, 19, 1),
(15, 1, 50.00, 20, 1),
(16, 1, 80.00, 20, 2),
(17, 2, 90.00, 21, 5),
(18, 4, 140.00, 21, 6),
(19, 1, 50.00, 22, 1),
(20, 1, 80.00, 23, 2),
(21, 1, 80.00, 24, 2),
(22, 1, 60.00, 25, 3),
(23, 1, 300.00, 27, 4),
(24, 1, 80.00, 28, 2),
(25, 1, 80.00, 29, 2),
(26, 1, 50.00, 30, 1),
(27, 1, 80.00, 30, 2),
(28, 1, 80.00, 31, 2),
(29, 68, 80.00, 32, 2),
(30, 1, 60.00, 33, 3),
(31, 1, 300.00, 33, 4),
(32, 1, 60.00, 34, 3),
(33, 2, 60.00, 35, 3),
(34, 1, 90.00, 36, 5),
(35, 1, 140.00, 36, 6),
(36, 1, 60.00, 37, 3),
(37, 1, 90.00, 37, 5),
(38, 1, 60.00, 38, 3),
(39, 1, 90.00, 38, 5),
(40, 1, 60.00, 39, 3),
(41, 1, 90.00, 39, 5),
(42, 3, 140.00, 40, 6),
(43, 2, 60.00, 40, 3),
(44, 1, 300.00, 40, 4);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `order_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `payment_method`, `payment_date`, `payment_status`, `order_id`) VALUES
(5, 'Cash', '2026-03-16', 'COMPLETED', 26),
(6, 'Cash', '2026-03-16', 'COMPLETED', 27),
(9, 'Cash', '2026-03-16', 'COMPLETED', 28),
(11, 'Cash', '2026-03-16', 'PENDING', 29),
(12, 'Mobile Payment', '2026-03-16', 'COMPLETED', 30),
(13, 'Cash', '2026-03-16', 'PENDING', 31),
(14, 'Card', '2026-03-17', 'COMPLETED', 32),
(15, 'Card', '2026-03-17', 'COMPLETED', 33),
(16, 'Cash', '2026-03-17', 'PENDING', 34),
(18, 'Cash', '2026-03-18', 'PENDING', 39),
(19, 'Cash', '2026-03-19', 'PENDING', 40);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`) VALUES
(123, 'Maham Rahman', 'maham.rahman@gmail.com', 'hashed_password', '012345678910'),
(769, 'Mahin', 'mahin@gmail.com', 'M123', '78946137483');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flower_id` (`flower_id`);

--
-- Indexes for table `flower`
--
ALTER TABLE `flower`
  ADD PRIMARY KEY (`flower_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `flower_id` (`flower_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `flower`
--
ALTER TABLE `flower`
  MODIFY `flower_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=770;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`flower_id`) REFERENCES `flower` (`flower_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `order_item_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_item_ibfk_2` FOREIGN KEY (`flower_id`) REFERENCES `flower` (`flower_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
