-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 15, 2026 at 02:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_finance_pro`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `account_name` varchar(50) DEFAULT NULL,
  `type` enum('Cash','Bank','Mobile Wallet') NOT NULL,
  `balance` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `user_id`, `account_name`, `type`, `balance`) VALUES
(1, 1, 'Main Cash', 'Cash', 12800.00),
(2, 1, 'bKash Wallet', 'Mobile Wallet', 0.00),
(8, 1, 'BBL', 'Bank', 300000.00);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Sami Al Hasan Simanto', 'simantomorul@gmail.com', 'hjjjjjjjjjjjjj', '2026-05-09 18:00:00'),
(2, 'Sami Al Hasan Simanto', 'simantomorul@gmail.com', 'jkhbbbbb', '2026-05-14 18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `goals_todo`
--

CREATE TABLE `goals_todo` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `type` enum('Goal','To-Do') NOT NULL,
  `target_amount` decimal(15,2) DEFAULT 0.00,
  `deadline` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `goals_todo`
--

INSERT INTO `goals_todo` (`id`, `user_id`, `title`, `type`, `target_amount`, `deadline`, `status`) VALUES
(1, 1, 'Save Money for Laptop Service', 'Goal', 3000.00, '2026-05-15', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `content`, `created_at`) VALUES
(4, 1, 'Lokhnath dhar 310 (will back on tuesday)', '2026-05-15 11:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `type` enum('Income','Expense','To Pay','To Receive') NOT NULL,
  `amount` decimal(15,2) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` enum('Pending','Paid') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `account_id`, `type`, `amount`, `category`, `description`, `date`, `status`) VALUES
(1, 1, 1, 'Expense', 20000.00, 'Salary', 'From my company', '2026-05-05', 'Pending'),
(2, 1, 1, 'Income', 10000.00, 'Salary', 'From my company', '2026-05-05', 'Pending'),
(3, 1, 1, 'Income', 30000.00, 'Salary', 'From my company', '2026-05-05', 'Pending'),
(4, 1, 1, 'To Receive', 250.00, 'Chad Mama Store', 'Bazar Due', '2026-05-05', 'Paid'),
(5, 1, 1, 'To Pay', 500.00, 'Chad Mama Store', 'Bazar Due', '2026-05-05', 'Paid'),
(6, 1, 1, 'Expense', 10.00, 'chocolate', '', '2026-05-05', 'Pending'),
(7, 1, 1, 'Expense', 15000.00, 'Rent and Family', '', '2026-05-10', 'Pending'),
(8, 1, 1, 'Expense', 140.00, 'Chad Mama Store', '', '2026-05-15', 'Pending'),
(9, 1, 1, 'To Receive', 250.00, 'Paona', '', '2026-05-15', 'Paid'),
(10, 1, 1, 'To Pay', 350.00, 'baki', '', '2026-05-15', 'Pending'),
(11, 1, 1, 'To Receive', 600.00, 'mama', '', '2026-05-15', 'Paid'),
(12, 1, 1, 'To Pay', 600.00, 'mama', '', '2026-05-15', 'Pending'),
(13, 1, 1, 'To Pay', 200.00, 'food', '', '2026-05-15', 'Paid'),
(14, 1, 1, 'Income', 8500.00, 'bonus', '', '2026-05-15', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profession` enum('Student','Job Holder','Business Man','Housewife','Farmer') NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL,
  `profile_pic` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `profession`, `google_id`, `facebook_id`, `profile_pic`) VALUES
(1, 'simanto', 'simantomorul@gmail.com', '$2y$10$RnZJ8Q2xgzJlhuphSTs0deKWhz1XyxOnbW52Y3xJtwsVk914rNUtO', 'Student', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `goals_todo`
--
ALTER TABLE `goals_todo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `account_id` (`account_id`);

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
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `goals_todo`
--
ALTER TABLE `goals_todo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `goals_todo`
--
ALTER TABLE `goals_todo`
  ADD CONSTRAINT `goals_todo_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
