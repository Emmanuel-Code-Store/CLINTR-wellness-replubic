-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2022 at 06:15 PM
-- Server version: 10.1.32-MariaDB
-- PHP Version: 7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wrrc`
--

-- --------------------------------------------------------

--
-- Table structure for table `pad_name`
--

CREATE TABLE `pad_name` (
  `sn` int(11) NOT NULL,
  `host` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password_val` varchar(225) NOT NULL,
  `sitename` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pad_name`
--

INSERT INTO `pad_name` (`sn`, `host`, `username`, `password_val`, `sitename`) VALUES
(1, 'mail.wellnessrepublic.org', 'admin@wellnessrepublic.org', '43r432t34f43t46y5ty443', 'wellnessrepublic.org');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pad_name`
--
ALTER TABLE `pad_name`
  ADD PRIMARY KEY (`sn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pad_name`
--
ALTER TABLE `pad_name`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
