-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2026 at 07:30 AM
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
-- Database: `chapter4`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `isAdmin` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `isAdmin`, `created_at`) VALUES
(4, 'syafiqqq', 'syafiqputra007@gmail.com', '$2y$10$KKDGLLmsEXPJIU9Tusd/kevPOy8fSuvh6nAfc8cnWXgfPm9zE/uTu', 0, '2026-04-15 01:54:42'),
(14, 'nursyafiqputra', 'syafiqputra007@gmail.com', '$2y$10$TgUyzdOknPDc/OrX.eleIuSVdt5em8j5BR6NFW5lTC9PeuJlhvqt6', 0, '2026-04-15 02:06:55'),
(15, 'sapik2', 'sapik@gmail', '$2y$10$O6R940kjWpkRC7Hr0m6/w.1JJzam0WTRIplABIk/rSoFhUJxIunxa', 0, '2026-04-19 05:25:25'),
(16, 'balqis', 'balqis@gm', '$2y$10$v7eSl/kRWDFy0ZUVZs5u7ua/HidMK/5xYdvThK8HMc39om1dtr66q', 0, '2026-04-19 03:55:57'),
(19, 'admin', 'admin@gmail.com', '$2y$10$Ckugz0fH4gNdfjKhGeUZ6.oXNFCvf0ZkTwBTWrExpWanekGmFXglq', 1, '2026-04-19 04:49:55'),
(20, 'balqis2', 'balqis@gmail.com', '$2y$10$dUIkdc7T38TfvYAx35MgAeozIv6im63oJ7AKbqTzpcYvdsC1z4iHS', 1, '2026-04-19 05:26:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
