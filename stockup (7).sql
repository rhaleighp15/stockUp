-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2024 at 09:56 AM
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
-- Database: `stockup`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_ID` int(11) NOT NULL,
  `customerName` varchar(255) NOT NULL,
  `customerEmail` varchar(255) NOT NULL,
  `userId` int(11) NOT NULL,
  `prod_ID` int(11) NOT NULL,
  `prod_name` varchar(255) NOT NULL,
  `order_quantity` int(11) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `order_stocks` int(11) NOT NULL,
  `total_amount` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_ID`, `customerName`, `customerEmail`, `userId`, `prod_ID`, `prod_name`, `order_quantity`, `selling_price`, `order_stocks`, `total_amount`, `created_at`) VALUES
(74, 'shawn', 'ajfa@gmail.com', 9, 39, 'Flawless Concealer Stick', 5, 17.99, 50, 89.95, '2024-11-17 10:40:15'),
(75, 'shawn', 'ajfa@gmail.com', 9, 40, 'Nourishing Lip Balm', 5, 9.99, 45, 49.95, '2024-11-17 10:40:15'),
(76, 'rhaleigh', 'rhaleigh@gmail.com', 9, 36, 'Silk Finish Eyeshadow Quad', 10, 22.99, 35, 114.95, '2024-11-17 10:40:32'),
(85, 'bruce wayne', 'bruce@gmail.com', 11, 31, 'Batmobile', 1, 232.00, 7, 232, '2024-11-17 11:04:33'),
(86, 'rhaleigh', 'rhaleigh@gmail.com', 9, 32, 'Motor', 5, 2500.00, 10, 12500, '2024-11-18 06:32:50'),
(87, 'rhaleigh', 'rhaleighp@gmail.com', 9, 37, 'Hydrating Face Mist', 5, 15.99, 45, 79.95, '2024-11-18 08:10:20');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `detail_id` int(11) NOT NULL,
  `po_id` int(11) NOT NULL,
  `prod_ID` int(11) NOT NULL,
  `quantity_ordered` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `prod_ID` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `prod_name` varchar(255) NOT NULL,
  `prod_price` decimal(10,2) NOT NULL,
  `prod_quantity` int(11) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `available_stocks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`prod_ID`, `userId`, `prod_name`, `prod_price`, `prod_quantity`, `cost_price`, `selling_price`, `available_stocks`) VALUES
(31, 11, 'Batmobile', 2500.00, 7, 22.00, 232.00, 0),
(32, 11, 'Motor', 0.00, 10, 100.00, 2500.00, 4),
(33, 9, 'Radiant Glow Foundation', 0.00, 0, 15.00, 29.00, 45),
(34, 9, 'Velvet Matte Lipstick', 0.00, 20, 10.00, 19.99, 10),
(35, 9, 'Luminous Highlighter Palette', 0.00, 20, 12.00, 24.99, 15),
(36, 9, 'Silk Finish Eyeshadow Quad', 0.00, 35, 11.00, 22.99, 30),
(37, 9, 'Hydrating Face Mist', 0.00, 50, 8.00, 15.99, 40),
(38, 9, 'Long-Lasting Eyeliner Pen', 0.00, 50, 6.00, 12.99, 45),
(39, 9, 'Flawless Concealer Stick', 0.00, 50, 9.00, 17.99, 45),
(40, 9, 'Nourishing Lip Balm', 0.00, 45, 5.00, 9.99, 40),
(41, 9, 'Ultimate Brow Gel', 0.00, 40, 7.00, 14.99, 40),
(42, 9, 'Refreshing Makeup Remover Wipes', 0.00, -19, 4.00, 8.00, 25),
(43, 9, 'afasf', 0.00, 50, 150.00, 200.00, 50),
(44, 9, 'SFA', 0.00, 5, 51.00, 231.00, 5),
(45, 9, 'DFSF', 0.00, 21, 51.00, 241.00, 21),
(46, 9, 'Radiant Glow Foundation', 0.00, 50, 15.00, 29.99, 50),
(47, 9, 'Velvet Matte Lipstick', 0.00, 50, 10.00, 19.99, 50),
(48, 9, 'Luminous Highlighter Palette', 0.00, 50, 12.00, 24.99, 50),
(49, 9, 'Silk Finish Eyeshadow Quad', 0.00, 50, 11.00, 22.99, 50),
(50, 9, 'Hydrating Face Mist', 0.00, 50, 8.00, 15.99, 50),
(51, 9, 'Long-Lasting Eyeliner Pen', 0.00, 50, 6.00, 12.99, 50),
(52, 9, 'Refreshing Makeup Remover Wipes', 0.00, 50, 4.00, 8.99, 50);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `po_id` int(11) NOT NULL,
  `prod_ID` int(11) NOT NULL,
  `prod_name` varchar(255) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `quantity_ordered` int(11) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `Status` enum('pending','submitted','confirmed','rejected') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`po_id`, `prod_ID`, `prod_name`, `cost_price`, `supplier_id`, `quantity_ordered`, `total_cost`, `Status`) VALUES
(5, 41, 'Ultimate Brow Gel', 7.00, 1, 3, 21.00, 'pending'),
(6, 42, 'Refreshing Makeup Remover Wipes', 4.00, 1, 3, 12.00, 'pending'),
(8, 49, 'Silk Finish Eyeshadow Quad', 11.00, 1, 3, 33.00, 'pending'),
(9, 52, 'Refreshing Makeup Remover Wipes', 4.00, 1, 5, 20.00, 'pending'),
(10, 52, 'Refreshing Makeup Remover Wipes', 4.00, 1, 5, 20.00, 'pending'),
(11, 52, 'Refreshing Makeup Remover Wipes', 4.00, 1, 5, 20.00, 'pending'),
(12, 44, 'SFA', 51.00, 1, 2, 102.00, 'pending'),
(13, 44, 'SFA', 51.00, 1, 2, 102.00, 'pending'),
(14, 36, 'Silk Finish Eyeshadow Quad', 11.00, 1, 2, 22.00, 'pending'),
(15, 37, 'Hydrating Face Mist', 8.00, 1, 1, 8.00, 'pending'),
(16, 37, 'Hydrating Face Mist', 8.00, 1, 1, 8.00, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_address` varchar(255) NOT NULL,
  `supplier_contact_no` varchar(255) NOT NULL,
  `supplier_email` varchar(255) NOT NULL,
  `confirmation` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `supplier_address`, `supplier_contact_no`, `supplier_email`, `confirmation`) VALUES
(1, 'Local Supply', '2345 Roxas Boulevard, Malate, Manila, 1004', '09171234567', 'LocalSupply@gmail.com', 'Confirmed'),
(2, 'Stock It', '1234 Taft Avenue, Ermita, Manila, 1000', '09229876543', 'StockIT@gmail.com', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `first_name`, `last_name`, `username`, `email`, `password`) VALUES
(4, 'raley', 'paradero', 'raleyp', 'raleyp@gmail.com', '$2y$10$733/K4HSzSxQWRirXWwlN.SYmAcRPrciKTgi1LzSE/7GoGEtUtaOy'),
(5, 'maya', 'hehe', 'mayahe', 'maya@xo.com', '$2y$10$f2fFAdpYTM4NNhROkQuRu.1KpV0Fue5N9uzW1q9EEqeHallXwv4CS'),
(6, 'shea', 'butter', 'sheab', 'sheab@gmail.com', '$2y$10$dRaC3k4kg.OPq/mi.2rRyemiHZd0bS1c7mJW3t/wIyuQD1eERJmf.'),
(7, 'iso', 'pro', 'isopro', 'iso@gmail.com', '$2y$10$qqoeSzYbe3tidUcRAjHc2erIKx6FGJ65n/z51sjrpEHhP.KBQeneO'),
(8, 'Marianne', 'Paradero', 'mparadero', 'mparadero@gmail.com', '$2y$10$59AjGqbyYkf8q8WKIcRWHenxLxmFMYxQa/U5jhq8aJWToPm986qMq'),
(9, 'nyaw', 'naverist', 'nyawit', 'nyawit@gmail.com', '$2y$10$LgUUtFym6/u6tuyRPzpknujY1PVeHFkB6H4p0oMRs0toZb91cBP/2'),
(10, 'joy', 'broncano', 'joyjoy', 'joyjoy@gmail.com', '$2y$10$isekF7m3OK05fleev2QoQOqIH2Tl7jW/Rv8lUNsFHVkbhrDHRJrAu'),
(11, 'Vince Michael', 'Dela Vega', '22', '1234@gmail.com', '$2y$10$yGTwGYh6SkBUTZi9W9xzduT2a7r.YdJvCjhH.1TMX0wK8xedVu5Jm'),
(12, 'Marianne', 'Paradero', 'mrparadero', 'mrparadero@gmail.com', '$2y$10$JsUb0gZgKWEOqEkLMK9vsefjNR77mOPMA.GyGvpVwOhZxL9jBUCnu'),
(13, 'Shawn', 'Miguel', 'shawnmiguel', 'shawnm@gmail.com', '$2y$10$L298L6elZD0pXi6VjwAYceYbza6NWCXBatx8Tr.pu14NMIMHgRqhu'),
(14, 'hayhay', 'miguel', 'hayley', 'hayley@gmail.com', '$2y$10$pr71gONBAUK8KvnplkhkU.z/oV.xL/znt2DGYJYdvgpbhwOXxe/oG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_ID`),
  ADD KEY `userId` (`userId`),
  ADD KEY `prod_ID` (`prod_ID`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `po_id` (`po_id`),
  ADD KEY `prod_ID` (`prod_ID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`prod_ID`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`po_id`),
  ADD KEY `prod_ID` (`prod_ID`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `ID` (`ID`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username_2` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `prod_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `po_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`prod_ID`) REFERENCES `products` (`prod_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`po_id`) REFERENCES `purchase_orders` (`po_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`prod_ID`) REFERENCES `products` (`prod_ID`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `fk_purchase_orders_products` FOREIGN KEY (`prod_ID`) REFERENCES `products` (`prod_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_purchase_orders_suppliers` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
