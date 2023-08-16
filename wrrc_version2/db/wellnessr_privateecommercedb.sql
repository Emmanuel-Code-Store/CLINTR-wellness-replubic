-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2023 at 03:23 PM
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
-- Database: `privateecommercedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_role_tab`
--

CREATE TABLE `adm_role_tab` (
  `sn` int(11) NOT NULL,
  `role_id` varchar(225) NOT NULL,
  `role_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adm_role_tab`
--

INSERT INTO `adm_role_tab` (`sn`, `role_id`, `role_name`) VALUES
(1, 'adm', 'Admin'),
(2, 'stf', 'Staff');

-- --------------------------------------------------------

--
-- Table structure for table `alert_tab`
--

CREATE TABLE `alert_tab` (
  `sn` int(11) NOT NULL,
  `alert_id` varchar(225) NOT NULL,
  `alert_title_id` varchar(225) NOT NULL,
  `alert_details` varchar(225) NOT NULL,
  `staff_id` varchar(225) NOT NULL,
  `post_id` varchar(225) NOT NULL,
  `date_done` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `alert_tab`
--

INSERT INTO `alert_tab` (`sn`, `alert_id`, `alert_title_id`, `alert_details`, `staff_id`, `post_id`, `date_done`) VALUES
(125, 'ALT_221112100943', 'ALT5', '(push001) Profile was Updated  By retgrefsdfafsd dsfsdffsfsdf sffsfsssd ()', '', '', '2022-11-12 22:09:43'),
(126, 'ALT_221112101014', 'ALT4', 'The Loan Sum of  was Disbursed by retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) to ', '', '', '2022-11-12 22:10:14'),
(127, 'ALT_221116094623', 'ALT5', '(push001) Profile was Updated  By retgrefsdfafsd dsfsdffsfsdf sffsfsssd ()', 'push001', '$post_id', '2022-11-16 21:46:23'),
(128, 'ALT_221116094905', 'ALT5', '(push001) Profile was Updated  By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2022-11-16 21:49:05'),
(129, 'ALT_221116102400', 'ALT2', '(simao_groups/POST_INSERT/22/7) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/7', '2022-11-16 22:24:00'),
(130, 'ALT_221116102400', 'ALT2', '(simao_groups/POST_INSERT/22/8) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/8', '2022-11-16 22:24:00'),
(131, 'ALT_221116102452', 'ALT2', '(simao_groups/POST_INSERT/22/9) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/9', '2022-11-16 22:24:52'),
(132, 'ALT_221116104030', 'ALT2', '(simao_groups/POST_INSERT/22/10) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/10', '2022-11-16 22:40:30'),
(133, 'ALT_221116111657', 'ALT2', '(simao_groups/POST_INSERT/22/12) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/12', '2022-11-16 23:16:57'),
(134, 'ALT_221116112810', 'ALT2', '(simao_groups/POST_INSERT/22/13) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/13', '2022-11-16 23:28:10'),
(135, 'ALT_221117122001', 'ALT2', '(simao_groups/POST_INSERT/22/14) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/14', '2022-11-17 00:20:01'),
(136, 'ALT_221117122228', 'ALT2', '(simao_groups/POST_INSERT/22/15) was uploaded By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin) ', 'push001', 'simao_groups/POST_INSERT/22/15', '2022-11-17 00:22:28'),
(137, 'ALT_230319083038', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-03-19 20:30:38'),
(138, 'ALT_230319083359', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-03-19 20:33:59'),
(139, 'ALT_230320104131', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-03-20 10:41:31'),
(140, 'ALT_230403024922', 'ALT5', '(push001) Profile was Updated  By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-04-03 01:49:22'),
(141, 'ALT_230403025056', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-04-03 01:50:56'),
(142, 'ALT_230403025117', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-04-03 01:51:17'),
(143, 'ALT_230403025152', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-04-03 01:51:52'),
(144, 'ALT_230403034412', 'ALT3', ' () Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', '', '2023-04-03 02:44:12'),
(145, 'ALT_230403035314', 'ALT3', ' (simao_groups/POST_INSERT/22/12) Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', 'simao_groups/POST_INSERT/22/12', '2023-04-03 02:53:14'),
(146, 'ALT_230403012101', 'ALT3', ' (simao_groups/POST_INSERT/22/12) Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', 'simao_groups/POST_INSERT/22/12', '2023-04-03 12:21:01'),
(147, 'ALT_230403012200', 'ALT3', ' (simao_groups/POST_INSERT/22/1558) Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', 'simao_groups/POST_INSERT/22/1558', '2023-04-03 12:22:00'),
(148, 'ALT_230404093415', 'ALT3', ' (simao_groups/POST_INSERT/22/12) Post was Updated By retgrefsdfafsd dsfsdffsfsdf sffsfsssd (Admin)', 'push001', 'simao_groups/POST_INSERT/22/12', '2023-04-04 20:34:15'),
(149, 'ALT_230405124407', 'ALT1', 'Reset Password Done By retgrefsdfafsddsfsdffsfsdfsffsfsssd ()', 'wrrc001', '', '2023-04-05 11:44:07');

-- --------------------------------------------------------

--
-- Table structure for table `alert_title_tab`
--

CREATE TABLE `alert_title_tab` (
  `sn` int(11) NOT NULL,
  `alert_title_id` varchar(225) NOT NULL,
  `alert_title_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `alert_title_tab`
--

INSERT INTO `alert_title_tab` (`sn`, `alert_title_id`, `alert_title_name`) VALUES
(1, 'ALT1', 'RESET PASSWORD'),
(2, 'ALT2', 'UPLOAD POST'),
(3, 'ALT3', 'UPDATE POST'),
(4, 'ALT4', 'DELETE POST'),
(17, 'ALT5', 'ADMIN UPDATE');

-- --------------------------------------------------------

--
-- Table structure for table `counter_tab`
--

CREATE TABLE `counter_tab` (
  `sn` int(11) NOT NULL,
  `counter_id` varchar(225) NOT NULL,
  `counter_description` varchar(225) NOT NULL,
  `counter_value` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `counter_tab`
--

INSERT INTO `counter_tab` (`sn`, `counter_id`, `counter_description`, `counter_value`) VALUES
(2, 'cstf', 'Counts number of Staff', '0'),
(6, 'cactstf', 'Counts number of active staff', '0'),
(7, 'cinvst', 'Counts number of investors', '0'),
(9, 'cadm', 'Counts number of Admin', '0'),
(11, 'sld', 'Counts Sold Products', '0'),
(12, 'currnt', 'Counts Current Post', '15'),
(13, 'availb', 'Counts Available Products', '0');

-- --------------------------------------------------------

--
-- Table structure for table `gender_tab`
--

CREATE TABLE `gender_tab` (
  `sn` int(11) NOT NULL,
  `gender_id` varchar(225) NOT NULL,
  `gender_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gender_tab`
--

INSERT INTO `gender_tab` (`sn`, `gender_id`, `gender_name`) VALUES
(1, 'm', 'Male'),
(2, 'f', 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `marital_status_tab`
--

CREATE TABLE `marital_status_tab` (
  `sn` int(11) NOT NULL,
  `marital_status_id` varchar(225) NOT NULL,
  `marital_status_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `marital_status_tab`
--

INSERT INTO `marital_status_tab` (`sn`, `marital_status_id`, `marital_status_name`) VALUES
(1, 'sngl', 'Single'),
(2, 'marrd', 'Married'),
(3, 'dvrcd', 'Divorced');

-- --------------------------------------------------------

--
-- Table structure for table `offer_category_tab`
--

CREATE TABLE `offer_category_tab` (
  `sn` int(11) NOT NULL,
  `offer_category_id` varchar(225) NOT NULL,
  `offer_category_name` varchar(225) NOT NULL,
  `date_done` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `offer_category_tab`
--

INSERT INTO `offer_category_tab` (`sn`, `offer_category_id`, `offer_category_name`, `date_done`) VALUES
(1, 'spoffr', 'Special Offer', '0000-00-00 00:00:00'),
(2, 'normloffr', 'Normal Offer', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `post_status_tab`
--

CREATE TABLE `post_status_tab` (
  `sn` int(11) NOT NULL,
  `post_status_id` varchar(225) NOT NULL,
  `post_status_value` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `post_status_tab`
--

INSERT INTO `post_status_tab` (`sn`, `post_status_id`, `post_status_value`) VALUES
(1, 'avlbe', 'Available'),
(2, 'sld', 'Sold'),
(3, 'currnt', 'Current');

-- --------------------------------------------------------

--
-- Table structure for table `post_tab`
--

CREATE TABLE `post_tab` (
  `sn` int(11) NOT NULL,
  `post_id` varchar(225) NOT NULL,
  `post_title` varchar(225) NOT NULL,
  `post_product_address` varchar(225) NOT NULL,
  `post_content` varchar(225) NOT NULL,
  `quantity` varchar(225) NOT NULL,
  `real_price` varchar(225) NOT NULL,
  `product_category_id` varchar(225) NOT NULL,
  `offer_category_id` varchar(225) NOT NULL,
  `post_pics1` varchar(225) NOT NULL,
  `post_pics2` varchar(225) NOT NULL,
  `post_pics3` varchar(225) NOT NULL,
  `post_pics4` varchar(225) NOT NULL,
  `post_status_id` varchar(225) NOT NULL,
  `post_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `post_tab`
--

INSERT INTO `post_tab` (`sn`, `post_id`, `post_title`, `post_product_address`, `post_content`, `quantity`, `real_price`, `product_category_id`, `offer_category_id`, `post_pics1`, `post_pics2`, `post_pics3`, `post_pics4`, `post_status_id`, `post_date`) VALUES
(11, 'simao_groups/POST_INSERT/22/12', 'thermometerbkb,b', '', 'new car', '100656785', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '2.jpg', '4.jpg', '6.jpg', 'avlbe', '2022-11-16 23:16:57'),
(12, 'simao_groups/POST_INSERT/22/13', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '9.jpg', '12.jpg', '2.jpg', 'avlbe', '2022-11-16 23:28:10'),
(13, 'simao_groups/POST_INSERT/22/14', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '17.jpg', '16.jpg', '11.jpg', 'avlbe', '2022-11-17 00:20:01'),
(14, 'simao_groups/POST_INSERT/22/15', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '2.jpg', '8.jpg', '9.jpg', 'avlbe', '2022-11-17 00:22:28'),
(15, 'simao_groups/POST_INSERT/22/17', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '8.jpg', '5.jpg', '2.jpg', 'avlbe', '2022-11-16 23:16:57'),
(16, 'simao_groups/POST_INSERT/22/133', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '13.jpg', '8.jpg', '1.jpg', 'avlbe', '2022-11-16 23:28:10'),
(17, 'simao_groups/POST_INSERT/22/144', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '2.jpg', '16.jpg', '8.jpg', 'avlbe', '2022-11-17 00:20:01'),
(18, 'simao_groups/POST_INSERT/22/155', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '12.jpg', '8.jpg', '2.jpg', 'avlbe', '2022-11-17 00:22:28'),
(19, 'simao_groups/POST_INSERT/22/122', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '2.jpg', '11.jpg', '1.jpg', 'avlbe', '2022-11-16 23:16:57'),
(20, 'simao_groups/POST_INSERT/22/131', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '5.jpg', '7.jpg', '2.jpg', 'avlbe', '2022-11-16 23:28:10'),
(21, 'simao_groups/POST_INSERT/22/141', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '13.jpg', '2.jpg', '1.jpg', 'avlbe', '2022-11-17 00:20:01'),
(22, 'simao_groups/POST_INSERT/22/156', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '10.jpg', '13.jpg', '2.jpg', 'avlbe', '2022-11-17 00:22:28'),
(23, 'simao_groups/POST_INSERT/22/178', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '13.jpg', '2.jpg', '12.jpg', 'avlbe', '2022-11-16 23:16:57'),
(24, 'simao_groups/POST_INSERT/22/1330', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '4.jpg', '16.jpg', '2.jpg', 'avlbe', '2022-11-16 23:28:10'),
(25, 'simao_groups/POST_INSERT/22/1444', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'spoffr', '20230403025152_Screenshot (24).png', '6.jpg', '2.jpg', '9.jpg', 'avlbe', '2022-11-17 00:20:01'),
(26, 'simao_groups/POST_INSERT/22/1558', 'thermometer', '', 'new car', '100', '1000000', 'autmbl', 'normloffr', '20230403025152_Screenshot (24).png', '7.jpg', '3.jpg', '10.jpg', 'avlbe', '2022-11-17 00:22:28');

-- --------------------------------------------------------

--
-- Table structure for table `product_category_tab`
--

CREATE TABLE `product_category_tab` (
  `sn` int(11) NOT NULL,
  `product_category_id` varchar(225) NOT NULL,
  `product_category_name` varchar(225) NOT NULL,
  `date_done` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_category_tab`
--

INSERT INTO `product_category_tab` (`sn`, `product_category_id`, `product_category_name`, `date_done`) VALUES
(1, 'rlest', 'Real Estate', '0000-00-00 00:00:00'),
(2, 'autmbl', 'Automobile', '0000-00-00 00:00:00'),
(3, 'hmaccsrs', 'Home Accessories', '0000-00-00 00:00:00'),
(4, 'eletrncs', 'Electronics', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `role_tab`
--

CREATE TABLE `role_tab` (
  `sn` int(11) NOT NULL,
  `role_id` varchar(225) NOT NULL,
  `role_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `role_tab`
--

INSERT INTO `role_tab` (`sn`, `role_id`, `role_name`) VALUES
(1, 'adm', 'Admin'),
(2, 'stf', 'Staff');

-- --------------------------------------------------------

--
-- Table structure for table `staff_tab`
--

CREATE TABLE `staff_tab` (
  `sn` int(11) NOT NULL,
  `staff_id` varchar(225) NOT NULL,
  `firstname` varchar(225) NOT NULL,
  `middlename` varchar(225) NOT NULL,
  `lastname` varchar(225) NOT NULL,
  `address` varchar(225) NOT NULL,
  `role_id` varchar(225) NOT NULL,
  `stf_status_id` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `phone_number` varchar(225) NOT NULL,
  `picture` varchar(225) NOT NULL,
  `createpassword` varchar(225) NOT NULL,
  `otp` varchar(225) NOT NULL,
  `date` datetime NOT NULL,
  `last_login_date` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_tab`
--

INSERT INTO `staff_tab` (`sn`, `staff_id`, `firstname`, `middlename`, `lastname`, `address`, `role_id`, `stf_status_id`, `email`, `phone_number`, `picture`, `createpassword`, `otp`, `date`, `last_login_date`) VALUES
(6, 'wrrc001', 'retgrefsdfafsd', 'dsfsdffsfsdf', 'sffsfsssd', 'sdfsdfsfsdfsfs', 'adm', 'ACT', 'adebimpe@gmail.com', '23132321321', '20230403024921_createvieminds4.png', 'test', '95780', '0000-00-00 00:00:00', '2023-04-05 14:16:50'),
(7, 'wrrc002', 'Feranmi', 'adeniyi', 'moyosore', 'london', 'adm', 'ACT', 'moyosore@gmail.com', '09012231233', '20220727011043_AGE.jpg', 'y', '', '2022-07-22 03:01:01', '2022-07-27 04:45:24'),
(8, 'wrrc003', 'iayanu', 'adedayo', 'ibuknu', 'Abuja', 'clntoffr', 'ACT', 'adedayo@gmail.com', '07030607455', '20220722010258_chicago.jpg', 'p', '', '0000-00-00 00:00:00', '2022-08-03 23:56:30'),
(9, 'wrrc004', 'pelosi', 'adeniyi', 'Nancy', 'london', 'clntoffr', 'ACT', 'pelosi@gmail.com', '09012231233', '20220727011043_AGE.jpg', 'y', '', '2022-07-22 03:01:01', '2022-07-27 04:45:24');

-- --------------------------------------------------------

--
-- Table structure for table `status_tab`
--

CREATE TABLE `status_tab` (
  `sn` int(11) NOT NULL,
  `status_id` varchar(225) NOT NULL,
  `status_name` varchar(225) NOT NULL,
  `status_description` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `status_tab`
--

INSERT INTO `status_tab` (`sn`, `status_id`, `status_name`, `status_description`) VALUES
(1, 'ACT', 'Active', 'Active Personality'),
(2, 'SUSP', 'Suspended', 'Suspended Personality');

-- --------------------------------------------------------

--
-- Table structure for table `subscribertab`
--

CREATE TABLE `subscribertab` (
  `sn` int(11) NOT NULL,
  `subcriberEmail` varchar(225) NOT NULL,
  `datedone` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subscribertab`
--

INSERT INTO `subscribertab` (`sn`, `subcriberEmail`, `datedone`) VALUES
(1, '', '2023-04-04 14:54:18'),
(2, '', '2023-04-04 15:24:24'),
(3, '', '2023-04-04 15:27:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_role_tab`
--
ALTER TABLE `adm_role_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `alert_tab`
--
ALTER TABLE `alert_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `alert_title_tab`
--
ALTER TABLE `alert_title_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `counter_tab`
--
ALTER TABLE `counter_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `gender_tab`
--
ALTER TABLE `gender_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `marital_status_tab`
--
ALTER TABLE `marital_status_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `offer_category_tab`
--
ALTER TABLE `offer_category_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `post_status_tab`
--
ALTER TABLE `post_status_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `post_tab`
--
ALTER TABLE `post_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `product_category_tab`
--
ALTER TABLE `product_category_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `role_tab`
--
ALTER TABLE `role_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `staff_tab`
--
ALTER TABLE `staff_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `status_tab`
--
ALTER TABLE `status_tab`
  ADD PRIMARY KEY (`sn`);

--
-- Indexes for table `subscribertab`
--
ALTER TABLE `subscribertab`
  ADD PRIMARY KEY (`sn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_role_tab`
--
ALTER TABLE `adm_role_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `alert_tab`
--
ALTER TABLE `alert_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `alert_title_tab`
--
ALTER TABLE `alert_title_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `counter_tab`
--
ALTER TABLE `counter_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `gender_tab`
--
ALTER TABLE `gender_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `marital_status_tab`
--
ALTER TABLE `marital_status_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `offer_category_tab`
--
ALTER TABLE `offer_category_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `post_status_tab`
--
ALTER TABLE `post_status_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `post_tab`
--
ALTER TABLE `post_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product_category_tab`
--
ALTER TABLE `product_category_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role_tab`
--
ALTER TABLE `role_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staff_tab`
--
ALTER TABLE `staff_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `status_tab`
--
ALTER TABLE `status_tab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscribertab`
--
ALTER TABLE `subscribertab`
  MODIFY `sn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
