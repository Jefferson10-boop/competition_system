-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2026 at 04:04 PM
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
-- Database: `competition_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `competitions`
--

CREATE TABLE `competitions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `status` enum('upcoming','active','completed') DEFAULT 'upcoming'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `competitions`
--

INSERT INTO `competitions` (`id`, `name`, `category`, `description`, `event_date`, `status`) VALUES
(1, 'Oduduwa Football ', NULL, 'stes', '2026-07-21', 'upcoming'),
(2, 'Science Quiz 2024', NULL, 'Annual science and technology quiz.', '2024-05-15', 'active'),
(3, 'Coding Hackathon', NULL, '24-hour programming challenge.', '2024-06-10', 'upcoming'),
(4, 'Debate Championship', NULL, 'Inter-school debate competition.', '2024-05-20', 'active'),
(5, 'Math Olympiad', NULL, 'Advanced mathematics problem solving.', '2024-07-01', 'upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `comp_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`id`, `comp_id`, `name`, `email`, `phone`) VALUES
(1, 1, 'Azeez Sodiq', 'woltechgs@gmail.com', NULL),
(2, 1, 'Azeez Sodiq', 'woltechgs@gmail.com', NULL),
(3, 2, 'Alice Johnson', 'alice@example.com', NULL),
(4, 2, 'Bob Smith', 'bob@example.com', NULL),
(5, 2, 'Charlie Brown', 'charlie@example.com', NULL),
(6, 3, 'David Miller', 'david@example.com', NULL),
(7, 3, 'Eva Green', 'eva@example.com', NULL),
(8, 3, 'Frank Wright', 'frank@example.com', NULL),
(9, 4, 'Grace Hopper', 'grace@example.com', NULL),
(10, 4, 'Henry Ford', 'henry@example.com', NULL),
(11, 4, 'Ivy Lee', 'ivy@example.com', NULL),
(12, 5, 'Jack Sparrow', 'jack@example.com', NULL),
(13, 5, 'Kelly Clark', 'kelly@example.com', NULL),
(14, 5, 'Liam Neeson', 'liam@example.com', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `participant_id` int(11) DEFAULT NULL,
  `score_value` float NOT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scores`
--

INSERT INTO `scores` (`id`, `participant_id`, `score_value`, `remarks`) VALUES
(1, 3, 95.5, 'Excellent performance'),
(2, 4, 88, 'Very good'),
(3, 5, 72, 'Average'),
(4, 6, 98, 'Top coder'),
(5, 7, 91.5, 'Great logic'),
(6, 8, 85, 'Clean code'),
(7, 9, 79, 'Strong arguments'),
(8, 10, 84.5, 'Good delivery'),
(9, 11, 93, 'Outstanding rebuttal'),
(10, 12, 65, 'Needs improvement'),
(11, 13, 89.5, 'Great math skills'),
(12, 14, 77, 'Solid effort');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','judge') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', NULL, '12345', 'admin'),
(2, 'judge1', NULL, '12345', 'judge'),
(3, 'judge2', NULL, '12345', 'judge'),
(4, 'Azeez', NULL, 'what is this', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `competitions`
--
ALTER TABLE `competitions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comp_id` (`comp_id`);

--
-- Indexes for table `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participant_id` (`participant_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `competitions`
--
ALTER TABLE `competitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`comp_id`) REFERENCES `competitions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
