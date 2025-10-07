-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2025 at 06:40 AM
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
-- Database: `logedin_users`
--

-- --------------------------------------------------------

--
-- Table structure for table `cost`
--

CREATE TABLE `cost` (
  `sr no` int(11) NOT NULL,
  `amount` int(10) NOT NULL,
  `place` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_list`
--

CREATE TABLE `users_list` (
  `sr No` int(1) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Pasword` text NOT NULL,
  `ref_code` varchar(8) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `images` varchar(50) NOT NULL,
  `plan` varchar(10) NOT NULL,
  `trxtID` varchar(30) NOT NULL,
  `Statefordeposit` text NOT NULL,
  `last_update` datetime DEFAULT NULL,
  `next_update` datetime DEFAULT NULL,
  `joiningcode` varchar(6) NOT NULL,
  `btnstatus` varchar(20) DEFAULT NULL,
  `validtill` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_list`
--

INSERT INTO `users_list` (`sr No`, `Name`, `Email`, `Pasword`, `ref_code`, `balance`, `images`, `plan`, `trxtID`, `Statefordeposit`, `last_update`, `next_update`, `joiningcode`, `btnstatus`, `validtill`) VALUES
(64, 'awang', 'zh6511358@gmail.com', '1234', '', 30.00, 'images/WebIntoApp - Author.url', 'plane1', '23423423', 'pending', NULL, NULL, '93GY5', ' ', '2025-09-15 11:29:31');

-- --------------------------------------------------------

--
-- Table structure for table `viptable`
--

CREATE TABLE `viptable` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `vip_level` varchar(50) NOT NULL,
  `total_team_investment` decimal(12,2) NOT NULL,
  `own_investment` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `viptable`
--

INSERT INTO `viptable` (`id`, `username`, `vip_level`, `total_team_investment`, `own_investment`, `created_at`) VALUES
(2227, 'marage malik', 'vip 5', 4000000.00, 6400.00, '2025-09-15 13:59:14');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `ID` int(11) NOT NULL,
  `User_Name` text NOT NULL,
  `Withdraw amount` int(10) NOT NULL,
  `Account NO` varchar(15) NOT NULL,
  `Account type` text NOT NULL,
  `State` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdraw`
--

INSERT INTO `withdraw` (`ID`, `User_Name`, `Withdraw amount`, `Account NO`, `Account type`, `State`) VALUES
(5, 'marage malik', 400, '03087221646', 'Easypaisa', 'approved'),
(6, 'marage malik', 100, '03087221646', 'JazzCash', 'approved'),
(8, 'zohang', 234, '03087221646', 'JazzCash', 'approved'),
(9, 'Zeeshan Jameel', 543, '03087221646', 'JazzCash', 'approved'),
(13, 'imran', 1500, '03087221646', 'JazzCash', 'approved'),
(14, 'shanig10', 200, '03087221646', 'JazzCash', 'approved'),
(16, 'ZeeshanJameel', 500, '03087221646', 'JazzCash', 'approved'),
(17, 'tester1', 354, '`112313123213', 'JazzCash', 'pending'),
(18, 'tester1', 343, '`112313123213', 'JazzCash', 'pending'),
(19, 'zeshu', 1100, '03087221646', 'Easypaisa', 'pending'),
(30, 'awang2', 232, '03087221646', 'JazzCash', 'pending'),
(31, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(32, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(33, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(34, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(35, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(36, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(37, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(38, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(39, 'awang2', 94, '03087221646', 'JazzCash', 'pending'),
(40, 'awang2', 95, '03087221646', 'JazzCash', 'pending'),
(41, 'awang2', 95, '03087221646', 'JazzCash', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cost`
--
ALTER TABLE `cost`
  ADD PRIMARY KEY (`sr no`);

--
-- Indexes for table `users_list`
--
ALTER TABLE `users_list`
  ADD PRIMARY KEY (`sr No`);

--
-- Indexes for table `viptable`
--
ALTER TABLE `viptable`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cost`
--
ALTER TABLE `cost`
  MODIFY `sr no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users_list`
--
ALTER TABLE `users_list`
  MODIFY `sr No` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `viptable`
--
ALTER TABLE `viptable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2228;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
