-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 11:19 AM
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
-- Database: `db_mms`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `res_id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Accepted','Declined') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `decline_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `res_id`, `fullname`, `phone`, `email`, `appointment_date`, `appointment_time`, `message`, `status`, `created_at`, `decline_reason`) VALUES
(7, 16, 'Gelyn2 Gelyn2 Gelyn2', '09639738559', 'gelyn2@gmail.com', '2025-10-01', '13:00:00', 'aw', 'Declined', '2025-10-01 14:26:00', 'aswe'),
(8, 15, 'Gelyn Gelyn Gelyn', '09639738555', 'gelyn@gmail.com', '2025-10-01', '17:00:00', 'aw', 'Declined', '2025-10-01 14:58:35', 'bad'),
(9, 15, 'Gelyn Gelyn Gelyn', '09639738555', 'gelyn@gmail.com', '2025-10-31', '16:00:00', '', 'Accepted', '2025-10-05 15:33:39', 'dffd'),
(10, 15, 'Gelyn Gelyn Gelyn', '09639738555', 'gelyn@gmail.com', '2025-10-05', '14:00:00', 'fff', 'Accepted', '2025-10-05 15:37:25', NULL),
(11, 55, 'Joash Joash Joash', '+639639738512', 'adrianblance27@gmail.com', '2025-11-25', '15:30:00', 'awaw', 'Accepted', '2025-11-25 15:18:07', NULL),
(12, 81, 'resident ni sa', '09685511132', '', '2025-11-28', '00:00:00', '', 'Accepted', '2025-11-28 03:12:24', NULL),
(13, 113, 'eleven  eleven', '', '', '2025-12-15', '09:07:00', 'MADONATE KO TNI HABON LIMA', 'Accepted', '2025-12-10 08:07:47', NULL),
(14, 113, 'eleven  eleven', '', '', '2025-12-10', '00:00:00', 'HABON NI SA 5', 'Accepted', '2025-12-10 08:09:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `otp_verification`
--

CREATE TABLE `otp_verification` (
  `id` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_verification`
--

INSERT INTO `otp_verification` (`id`, `phone`, `otp_code`, `created_at`, `is_verified`) VALUES
(121, '09639738559', '729138', '2025-10-23 16:02:00', 1),
(134, '09639738555', '477429', '2025-11-12 02:51:49', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_announcement`
--

CREATE TABLE `tbl_announcement` (
  `Announcement_ID` int(11) NOT NULL,
  `Announcement` text NOT NULL,
  `title` text NOT NULL,
  `Date` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_announcement`
--

INSERT INTO `tbl_announcement` (`Announcement_ID`, `Announcement`, `title`, `Date`) VALUES
(1, 'blablablabla', '', 'April 24, 2025 - 10pm'),
(2, 'HELLO COMMUNITY', '', 'April 24, 2025 - 11pm'),
(3, 'hello Gelyn', '', 'September 20, 2025 - 1pm'),
(4, 'HELLO EVERYONE WE HAVE A MEETING', '', 'September 20, 2025 - 1pm'),
(5, 'HELLO EVERYONE WE HAVE A MEETING', '', 'October 1, 2025 - 10pm'),
(6, 'awawaw', '', 'October 1, 2025 - 11pm'),
(7, 'mewo', '', 'October 1, 2025 - 11pm'),
(8, 'skakshksad', '', 'October 4, 2025 - 4pm'),
(9, 'sdsdsadd', '', 'October 5, 2025 - 11pm'),
(10, 'ffffff', '', '2025-10-05 23:45:21'),
(11, 'ffff', '', 'October 5, 2025 - 11:47 pm');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_comment`
--

CREATE TABLE `tbl_comment` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_comment`
--

INSERT INTO `tbl_comment` (`comment_id`, `post_id`, `user_id`, `comment`, `created_at`) VALUES
(1, 1, 11, 'hey', '2025-10-02 15:55:43'),
(2, 1, 11, 'hey', '2025-10-02 15:55:49'),
(3, 3, 11, 'WHAT?', '2025-10-02 15:59:29'),
(4, 2, 11, 'AW', '2025-10-02 15:59:36'),
(5, 2, 11, 'AW', '2025-10-02 15:59:51'),
(6, 2, 11, 'AW', '2025-10-02 15:59:54'),
(7, 2, 11, 'AW', '2025-10-02 15:59:57'),
(8, 1, 11, 'WHAT?', '2025-10-02 16:00:07'),
(9, 2, 11, 'WHAT?', '2025-10-02 16:00:55'),
(10, 3, 11, 'aw', '2025-10-02 16:02:50'),
(11, 3, 11, 'aw', '2025-10-02 16:03:12'),
(12, 3, 11, 'aw', '2025-10-02 16:06:16'),
(13, 3, 11, 'aw', '2025-10-02 16:07:48'),
(14, 3, 11, 'aw', '2025-10-02 16:07:51'),
(15, 3, 11, 'aw', '2025-10-02 16:07:55'),
(16, 4, 11, 'aw', '2025-10-02 16:09:43'),
(17, 5, 11, 'aw', '2025-10-02 16:19:24'),
(18, 5, 11, 'aw', '2025-10-02 16:19:30'),
(19, 9, 11, 'aw', '2025-10-02 16:22:38'),
(20, 9, 11, 'why?', '2025-10-02 16:22:46'),
(21, 9, 15, 'aw', '2025-10-04 07:13:37'),
(22, 9, 15, 'aw', '2025-10-04 07:13:46'),
(23, 9, 15, 'aw', '2025-10-04 07:17:16'),
(24, 9, 15, 'aw', '2025-10-04 07:19:07'),
(25, 9, 15, 'aw', '2025-10-04 07:19:10'),
(26, 9, 11, 'aw', '2025-10-04 07:21:02'),
(27, 9, 11, 'whut?', '2025-10-04 07:21:44'),
(28, 8, 11, 'aw', '2025-10-04 07:23:01'),
(29, 7, 11, 'WHAT?', '2025-10-04 07:23:21'),
(30, 9, 11, 'wew', '2025-10-04 07:33:28'),
(31, 9, 15, 'mewo', '2025-10-04 07:35:09'),
(32, 9, 15, 'aw', '2025-10-04 07:37:07'),
(33, 10, 15, 'WHAT?', '2025-10-04 07:37:26'),
(34, 10, 11, 'aw', '2025-10-04 07:37:35'),
(35, 14, 11, 'AAW', '2025-10-04 16:00:55'),
(36, 17, 11, 'aw', '2025-10-04 16:08:21'),
(37, 17, 15, 'wew', '2025-10-04 16:09:34'),
(38, 17, 15, 'hi', '2025-10-23 14:41:48'),
(39, 18, 15, 'aw', '2025-10-23 16:18:55'),
(40, 18, 15, 'aw', '2025-10-23 16:18:58'),
(41, 18, 15, 'aw', '2025-10-23 16:19:04'),
(42, 16, 15, 'okay', '2025-11-12 02:39:47'),
(43, 22, 55, 'AW', '2025-11-24 15:11:52'),
(44, 21, 55, '123', '2025-11-24 15:23:02'),
(45, 23, 55, 'aw', '2025-11-24 15:32:25'),
(46, 31, 55, 'aww', '2025-11-24 15:59:38'),
(47, 33, 55, 'sheesh', '2025-11-24 16:28:27'),
(48, 32, 55, 'aw', '2025-11-24 16:36:27'),
(49, 32, 55, 'aw', '2025-11-24 16:36:27'),
(50, 32, 55, 'aw', '2025-11-24 16:36:27'),
(51, 32, 55, 'aw', '2025-11-24 16:36:27'),
(52, 32, 55, 'aw', '2025-11-24 16:36:27'),
(53, 32, 55, 'aw', '2025-11-24 16:36:27'),
(54, 32, 55, 'aw', '2025-11-24 16:36:27'),
(55, 32, 55, 'aw', '2025-11-24 16:36:27'),
(56, 32, 55, 'aw', '2025-11-24 16:36:27'),
(57, 32, 55, 'aw', '2025-11-24 16:36:27'),
(58, 32, 55, 'aw', '2025-11-24 16:36:27'),
(59, 32, 55, 'aw', '2025-11-24 16:36:27'),
(60, 32, 55, 'aw', '2025-11-24 16:36:27'),
(61, 32, 55, 'aw', '2025-11-24 16:36:27'),
(62, 32, 55, 'aw', '2025-11-24 16:36:27'),
(63, 32, 55, 'aw', '2025-11-24 16:36:27'),
(64, 32, 55, 'aw', '2025-11-24 16:36:27'),
(65, 32, 55, 'aw', '2025-11-24 16:36:27'),
(66, 32, 55, 'aw', '2025-11-24 16:36:27'),
(67, 32, 55, 'aw', '2025-11-24 16:36:27'),
(68, 32, 55, 'aw', '2025-11-24 16:36:27'),
(69, 32, 55, 'aw', '2025-11-24 16:36:27'),
(70, 32, 55, 'aw', '2025-11-24 16:36:27'),
(71, 32, 55, 'aw', '2025-11-24 16:36:27'),
(72, 32, 55, 'aw', '2025-11-24 16:36:27'),
(73, 32, 55, 'aw', '2025-11-24 16:36:27'),
(74, 32, 55, 'aw', '2025-11-24 16:36:27'),
(75, 32, 55, 'aw', '2025-11-24 16:36:27'),
(76, 32, 55, 'aw', '2025-11-24 16:36:27'),
(77, 32, 55, 'aw', '2025-11-24 16:36:27'),
(78, 32, 55, 'aw', '2025-11-24 16:36:27'),
(79, 32, 55, 'aw', '2025-11-24 16:36:27'),
(80, 32, 55, 'hey', '2025-11-24 16:36:43'),
(81, 32, 55, 'hey', '2025-11-24 16:36:43'),
(82, 32, 55, 'hey', '2025-11-24 16:36:43'),
(83, 32, 55, 'hey', '2025-11-24 16:36:43'),
(84, 32, 55, 'hey', '2025-11-24 16:36:43'),
(85, 32, 55, 'hey', '2025-11-24 16:36:43'),
(86, 32, 55, 'hey', '2025-11-24 16:36:43'),
(87, 32, 55, 'hey', '2025-11-24 16:36:43'),
(88, 32, 55, 'hey', '2025-11-24 16:36:43'),
(89, 32, 55, 'hey', '2025-11-24 16:36:43'),
(90, 32, 55, 'hey', '2025-11-24 16:36:43'),
(91, 32, 55, 'hey', '2025-11-24 16:36:43'),
(92, 32, 55, 'hey', '2025-11-24 16:36:43'),
(93, 32, 55, 'hey', '2025-11-24 16:36:43'),
(94, 32, 55, 'hey', '2025-11-24 16:36:43'),
(95, 32, 55, 'hey', '2025-11-24 16:36:43'),
(96, 32, 55, 'hey', '2025-11-24 16:36:43'),
(97, 32, 55, 'hey', '2025-11-24 16:36:43'),
(98, 32, 55, 'hey', '2025-11-24 16:36:43'),
(99, 32, 55, 'hey', '2025-11-24 16:36:43'),
(100, 32, 55, 'hey', '2025-11-24 16:36:43'),
(101, 32, 55, 'hey', '2025-11-24 16:36:43'),
(102, 32, 55, 'hey', '2025-11-24 16:36:43'),
(103, 32, 55, 'hey', '2025-11-24 16:36:43'),
(104, 32, 55, 'hey', '2025-11-24 16:36:43'),
(105, 32, 55, 'hey', '2025-11-24 16:36:43'),
(106, 32, 55, 'hey', '2025-11-24 16:36:43'),
(107, 32, 55, 'hey', '2025-11-24 16:36:43'),
(108, 32, 55, 'hey', '2025-11-24 16:36:43'),
(109, 32, 55, 'hey', '2025-11-24 16:36:43'),
(110, 32, 55, 'hey', '2025-11-24 16:36:43'),
(111, 32, 55, 'hey', '2025-11-24 16:36:43'),
(112, 33, 55, 'aw', '2025-11-24 16:42:58'),
(113, 33, 55, 'aw', '2025-11-24 16:42:58'),
(114, 33, 55, 'aw', '2025-11-24 16:42:58'),
(115, 33, 55, 'aw', '2025-11-24 16:42:58'),
(116, 33, 55, 'aw', '2025-11-24 16:42:58'),
(117, 33, 55, 'aw', '2025-11-24 16:42:58'),
(118, 33, 55, 'aw', '2025-11-24 16:42:58'),
(119, 33, 55, 'aw', '2025-11-24 16:42:58'),
(120, 33, 55, 'aw', '2025-11-24 16:42:58'),
(121, 33, 55, 'aw', '2025-11-24 16:42:58'),
(122, 33, 55, 'aw', '2025-11-24 16:42:58'),
(123, 33, 55, 'aw', '2025-11-24 16:42:58'),
(124, 33, 55, 'aw', '2025-11-24 16:42:58'),
(125, 33, 55, 'aw', '2025-11-24 16:42:58'),
(126, 33, 55, 'aw', '2025-11-24 16:42:58'),
(127, 33, 55, 'aw', '2025-11-24 16:42:58'),
(128, 33, 55, 'aw', '2025-11-24 16:42:58'),
(129, 33, 55, 'aw', '2025-11-24 16:42:58'),
(130, 33, 55, 'aw', '2025-11-24 16:42:58'),
(131, 33, 55, 'aw', '2025-11-24 16:42:58'),
(132, 33, 55, 'aw', '2025-11-24 16:42:58'),
(133, 33, 55, 'aw', '2025-11-24 16:42:58'),
(134, 33, 55, 'aw', '2025-11-24 16:42:58'),
(135, 33, 55, 'aw', '2025-11-24 16:42:58'),
(136, 33, 55, 'aw', '2025-11-24 16:42:58'),
(137, 33, 55, 'aw', '2025-11-24 16:42:58'),
(138, 33, 55, 'aw', '2025-11-24 16:42:58'),
(139, 33, 55, 'aw', '2025-11-24 16:42:58'),
(140, 33, 55, 'aw', '2025-11-24 16:42:58'),
(141, 33, 55, 'aw', '2025-11-24 16:42:58'),
(142, 33, 55, 'aw', '2025-11-24 16:42:58'),
(143, 33, 55, 'aw', '2025-11-24 16:42:58'),
(144, 33, 55, 'aw', '2025-11-24 16:42:58'),
(145, 31, 55, 'yo', '2025-11-24 16:45:15'),
(146, 31, 55, 'yo', '2025-11-24 16:45:15'),
(147, 31, 55, 'yo', '2025-11-24 16:45:15'),
(148, 31, 55, 'yo', '2025-11-24 16:45:15'),
(149, 31, 55, 'yo', '2025-11-24 16:45:15'),
(150, 31, 55, 'yo', '2025-11-24 16:45:15'),
(151, 31, 55, 'yo', '2025-11-24 16:45:15'),
(152, 31, 55, 'yo', '2025-11-24 16:45:15'),
(153, 31, 55, 'yo', '2025-11-24 16:45:15'),
(154, 31, 55, 'yo', '2025-11-24 16:45:15'),
(155, 31, 55, 'yo', '2025-11-24 16:45:15'),
(156, 31, 55, 'yo', '2025-11-24 16:45:15'),
(157, 31, 55, 'yo', '2025-11-24 16:45:15'),
(158, 31, 55, 'yo', '2025-11-24 16:45:15'),
(159, 31, 55, 'yo', '2025-11-24 16:45:15'),
(160, 31, 55, 'yo', '2025-11-24 16:45:15'),
(161, 31, 55, 'yo', '2025-11-24 16:45:15'),
(162, 31, 55, 'yo', '2025-11-24 16:45:15'),
(163, 31, 55, 'yo', '2025-11-24 16:45:15'),
(164, 31, 55, 'yo', '2025-11-24 16:45:15'),
(165, 31, 55, 'yo', '2025-11-24 16:45:15'),
(166, 31, 55, 'yo', '2025-11-24 16:45:15'),
(167, 31, 55, 'yo', '2025-11-24 16:45:15'),
(168, 31, 55, 'yo', '2025-11-24 16:45:15'),
(169, 31, 55, 'yo', '2025-11-24 16:45:15'),
(170, 31, 55, 'yo', '2025-11-24 16:45:15'),
(171, 31, 55, 'yo', '2025-11-24 16:45:15'),
(172, 31, 55, 'yo', '2025-11-24 16:45:15'),
(173, 31, 55, 'yo', '2025-11-24 16:45:15'),
(174, 31, 55, 'yo', '2025-11-24 16:45:15'),
(175, 31, 55, 'yo', '2025-11-24 16:45:15'),
(176, 30, 55, 'lala', '2025-11-24 16:53:53'),
(177, 30, 55, 'lala', '2025-11-24 16:53:55'),
(178, 30, 55, 'lala', '2025-11-24 16:53:57'),
(179, 30, 55, 'lala', '2025-11-24 16:53:58'),
(180, 30, 55, 'lala', '2025-11-24 16:53:58'),
(181, 30, 55, 'lala', '2025-11-24 16:53:58'),
(182, 30, 55, 'lala', '2025-11-24 16:53:59'),
(183, 30, 55, 'lala', '2025-11-24 16:54:00'),
(184, 30, 55, 'lala', '2025-11-24 16:54:00'),
(185, 30, 55, 'lala', '2025-11-24 16:54:00'),
(186, 29, 55, 'lala', '2025-11-24 16:54:22'),
(187, 29, 55, 'lala', '2025-11-24 16:54:24'),
(188, 29, 55, 'lala', '2025-11-24 16:54:35'),
(189, 29, 55, 'lala', '2025-11-24 16:54:36'),
(190, 29, 55, 'yow', '2025-11-24 17:02:16'),
(191, 29, 55, 'yow', '2025-11-24 17:02:18'),
(192, 29, 55, 'yow', '2025-11-24 17:02:18'),
(193, 29, 55, 'yow', '2025-11-24 17:02:19'),
(194, 29, 55, 'yow', '2025-11-24 17:02:19'),
(195, 29, 55, 'yow', '2025-11-24 17:02:20'),
(196, 29, 55, 'yow', '2025-11-24 17:02:20'),
(197, 26, 55, 'aw', '2025-11-24 17:04:48'),
(198, 26, 55, 'aw', '2025-11-24 17:08:37'),
(199, 27, 55, 'aw', '2025-11-24 17:09:53'),
(200, 33, 55, 'lala', '2025-11-24 17:10:08'),
(201, 28, 55, 'aw', '2025-11-24 17:17:12'),
(202, 28, 55, 'sheesh', '2025-11-24 17:21:14'),
(203, 45, 55, 'aw', '2025-11-24 17:27:52'),
(204, 56, 55, 'hey', '2025-11-24 17:50:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaints`
--

CREATE TABLE `tbl_complaints` (
  `id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `complain_date` datetime NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaints`
--

INSERT INTO `tbl_complaints` (`id`, `resident_id`, `complain_date`, `description`, `status`) VALUES
(3, 15, '2025-10-05 23:31:57', 'awwaw', 'Pending'),
(4, 85, '2025-12-02 13:02:32', 'hahaahah', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_donations`
--

CREATE TABLE `tbl_donations` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `resident_name` varchar(150) NOT NULL,
  `resident_phone` varchar(20) DEFAULT NULL,
  `donation_date` date NOT NULL,
  `donation_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_donations`
--

INSERT INTO `tbl_donations` (`id`, `appointment_id`, `resident_id`, `resident_name`, `resident_phone`, `donation_date`, `donation_datetime`, `product_id`, `quantity`) VALUES
(98, 10, 15, 'Gelyn Gelyn', '09639738555', '2025-10-05', '2025-10-05 23:37:54', 5, 2),
(99, 10, 15, 'Gelyn Gelyn', '09639738555', '2025-10-05', '2025-10-05 23:37:58', 3, 1),
(100, 11, 55, 'Joash Joash', '+639639738512', '2025-11-25', '2025-11-25 23:18:56', 5, 2),
(101, 11, 55, 'Joash Joash', '+639639738512', '2025-11-25', '2025-11-25 23:18:56', 3, 2),
(102, 12, 81, 'resident sa', '09685511132', '2025-11-28', '2025-11-28 11:13:14', 5, 1),
(103, 12, 81, 'resident sa', '09685511132', '2025-11-28', '2025-11-28 11:13:14', 3, 1),
(104, 12, 81, 'resident sa', '09685511132', '2025-11-28', '2025-11-28 11:13:14', 6, 1),
(105, 12, 81, 'resident sa', '09685511132', '2025-11-28', '2025-11-28 11:13:14', 7, 1),
(106, 12, 81, 'resident sa', '09685511132', '2025-11-28', '2025-11-28 11:13:14', 8, 1),
(107, 14, 113, 'eleven eleven', '', '2025-12-10', '2025-12-10 16:10:36', 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_donation_others`
--

CREATE TABLE `tbl_donation_others` (
  `id` int(11) NOT NULL,
  `donation_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_donation_others`
--

INSERT INTO `tbl_donation_others` (`id`, `donation_id`, `appointment_id`, `description`, `quantity`) VALUES
(11, 106, 12, 'oil', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_emergency`
--

CREATE TABLE `tbl_emergency` (
  `Emergency_ID` int(11) NOT NULL,
  `Emergency_Location` text NOT NULL,
  `Emergency_Type` text NOT NULL,
  `Emergency_Description` text NOT NULL,
  `Date` varchar(70) NOT NULL,
  `Emergency_Status` varchar(70) NOT NULL,
  `photo` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_emergency`
--

INSERT INTO `tbl_emergency` (`Emergency_ID`, `Emergency_Location`, `Emergency_Type`, `Emergency_Description`, `Date`, `Emergency_Status`, `photo`) VALUES
(1, 'Mandalagan', 'fire', 'FIRE AT THE FIRE STATION', 'April 24, 2025 - 10pm', 'Ended', ''),
(2, 'Mandalagan', 'Natural Disaster', 'NATURAL DISASTERNATURAL DISASTERNATURAL DISASTERNATURAL DISASTERNATURAL DISASTER', 'April 24, 2025 - 11pm', 'Ongoing', ''),
(4, 'Mandalagan', 'Fire', 'asdsdas', 'April 24, 2025 - 11pm', 'Ongoing', ''),
(5, 'Mandalagan', 'Other', 'dsadasd', 'April 24, 2025 - 11pm', 'Ongoing', ''),
(6, 'Mandalagan11', 'Fire', '12312', 'April 24, 2025 - 11pm', 'Ongoing', ''),
(7, 'Mandalagan11', 'Fire', '123123123', 'April 24, 2025 - 11pm', 'Ended', 'upload/234870752_orig_1745509045.jpg'),
(8, 'Mercy', 'Fire', 'awaw', 'September 15, 2025 - 1pm', 'Ongoing', 'upload/profile pic_1757913679.jpg'),
(9, 'Mercy', 'Fire', 'awaw', 'October 5, 2025 - 12am', 'Ongoing', 'upload/profile pic_1759595038.jpg'),
(10, 'Luhod luhod', 'Medical', 'MEOW', '2025-10-04 18:27:34', 'Ongoing', '1759595254_profile pic.jpg'),
(11, 'Mercy', 'Fire', 'awwewe', '2025-10-04 18:25:12', 'Ongoing', '1759595112_profile pic.jpg'),
(12, 'Luhod luhod', 'Fire', 'AWAW', '2025-10-04 18:49:39', 'Ongoing', '1759596579_profile pic.jpg'),
(13, 'Luhod luhod', 'Fire', 'hhh', 'October 4, 2025 - 7:17pm', 'Ongoing', '1759598235_524915237_1277537170626248_2616344671636692389_n.png'),
(14, 'SAMBAG', 'Natural Disaster', 'ttt', '2025-10-04 19:08:20', 'Ongoing', '1759597700_523910898_1247404013546790_1312335577752454441_n.png'),
(15, 'Luhod luhod', 'Fire', '123123', 'October 5, 2025 - 4:59pm', 'Ongoing', 'upload/525946290_1769854763964845_2549881863856001481_n_1759676390.png'),
(16, 'SAMBAG', 'Other', 'www', 'October 5, 2025 - 11:05pm', 'Ongoing', 'upload/524915237_1277537170626248_2616344671636692389_n_1759676747.png'),
(17, 'CARVIC', 'Natural Disaster', 'fdsfdsf', 'October 5, 2025 - 5:03pm', 'Ongoing', 'upload/523910898_1247404013546790_1312335577752454441_n_1759676638.png'),
(18, 'OTSO', 'Medical', 'assd', 'October 5, 2025 - 11:28pm', 'Ongoing', 'upload/profile pic_1759678114.jpg'),
(19, 'MT.VIEW PHASE2', 'Medical', 'aw', 'October 9, 2025 - 9:16pm', 'Ongoing', 'upload/524287144_1293348602190374_8550670661962053114_n_1760015774.png'),
(20, 'Luhod luhod', 'Fire', 'firereeee', 'October 23, 2025 - 10pm', 'Ongoing', 'upload/admin_1761230739.png'),
(21, 'FORPERIA', 'Fire', '12323', 'October 23, 2025 - 10pm', 'Ongoing', 'upload/admin_1761230955.png'),
(22, 'Luhod luhod', 'Fire', '223', 'October 23, 2025 - 10pm', 'Ongoing', 'upload/admin_1761231057.png'),
(23, 'Luhod luhod', 'Fire', '3123', 'October 23, 2025 - 10pm', 'Ongoing', 'upload/admin_1761231212.png'),
(24, 'Ravadilla', 'Fire', '21313', 'October 23, 2025 - 10pm', 'Ongoing', 'upload/admin_1761231288.png'),
(25, 'Mercy', 'Medical', '213', 'October 23, 2025 - 11pm', 'Ongoing', 'upload/admin_1761231700.png'),
(26, 'CARVIC', 'Fire', '3232', 'October 23, 2025 - 11pm', 'Ongoing', 'upload/admin_1761233349.png'),
(27, 'CARVIC', 'Medical', '232', 'October 23, 2025 - 11:42 pm', 'Ongoing', 'upload/admin_1761234167.png'),
(28, 'Mercy', 'Medical', '32', 'October 23, 2025 - 11:45pm', 'Ongoing', 'upload/admin_1761234317.png'),
(29, 'MT.VIEW PHASE2', 'Other', '32313', 'October 23, 2025 - 11:59 pm', 'Ongoing', 'upload/admin_1761235148.png'),
(30, 'TUBURAN', 'Natural Disaster', '3132', 'October 24, 2025 - 12:00 am', 'Ongoing', 'upload/admin_1761235203.png'),
(31, 'Ravadilla', 'Medical', '213', 'October 24, 2025 - 12:04 am', 'Ongoing', 'upload/admin_1761235481.png'),
(32, 'TUBURAN', 'Natural Disaster', '232', 'October 24, 2025 - 12:07 am', 'Ongoing', 'upload/admin_1761235666.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_emergency_donations`
--

CREATE TABLE `tbl_emergency_donations` (
  `id` int(11) NOT NULL,
  `emergency_id` int(11) NOT NULL,
  `resident_donation_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `donated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_emergency_donations`
--

INSERT INTO `tbl_emergency_donations` (`id`, `emergency_id`, `resident_donation_id`, `product_id`, `quantity`, `donated_at`) VALUES
(15, 18, NULL, 1, 7, '2025-10-07 09:50:37'),
(16, 2, NULL, 2, 4, '2025-10-09 15:38:48'),
(17, 2, NULL, 3, 5, '2025-10-09 15:39:06'),
(18, 2, NULL, 3, 1, '2025-10-09 15:39:38'),
(19, 2, NULL, 4, 2, '2025-10-09 15:40:00'),
(20, 2, NULL, 5, 11, '2025-10-09 15:40:00'),
(21, 2, NULL, 6, 3, '2025-10-09 15:40:00'),
(22, 2, NULL, 8, 3, '2025-10-09 15:44:23'),
(23, 2, NULL, 2, 5, '2025-10-09 15:51:17'),
(24, 5, NULL, 1, 5, '2025-12-10 08:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_family_members`
--

CREATE TABLE `tbl_family_members` (
  `id` int(11) NOT NULL,
  `head_id` int(11) NOT NULL,
  `household_id` varchar(50) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(50) NOT NULL,
  `birth` date NOT NULL,
  `address` text NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `role_in_family` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory`
--

CREATE TABLE `tbl_inventory` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `available_qty` int(11) DEFAULT 0,
  `unit` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_inventory`
--

INSERT INTO `tbl_inventory` (`id`, `product_name`, `available_qty`, `unit`, `description`) VALUES
(1, 'Soap', 0, 'pcs', NULL),
(2, 'Shampoo', 0, 'bottles', NULL),
(3, 'Clothes', 3, 'pcs', NULL),
(4, 'Rice', 0, 'kg', NULL),
(5, 'Canned Goods', 3, 'cans', NULL),
(6, 'Goods', 1, 'packs', NULL),
(7, 'Medical Kits', 5, 'sets', NULL),
(8, 'Others', 1, NULL, 'Put description if others');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_likes`
--

CREATE TABLE `tbl_likes` (
  `like_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_likes`
--

INSERT INTO `tbl_likes` (`like_id`, `post_id`, `user_id`) VALUES
(5, 2, 11),
(6, 1, 11),
(7, 3, 11),
(8, 4, 11),
(10, 5, 11),
(11, 8, 11),
(12, 7, 11),
(26, 9, 11),
(29, 9, 15),
(30, 10, 15),
(32, 10, 11),
(33, 8, 15),
(34, 14, 11),
(35, 16, 11),
(38, 17, 11),
(39, 12, 15),
(41, 16, 15),
(42, 13, 15),
(45, 18, 15),
(46, 18, 11),
(47, 17, 15),
(48, 19, 15),
(51, 21, 55),
(52, 22, 55),
(53, 23, 55),
(226, 30, 55),
(227, 29, 55),
(229, 26, 55),
(310, 32, 55),
(375, 33, 55),
(377, 28, 55),
(378, 45, 55),
(379, 56, 55);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medical_mission`
--

CREATE TABLE `tbl_medical_mission` (
  `id` int(11) NOT NULL,
  `mission_date` date NOT NULL,
  `mission_description` text NOT NULL,
  `mission_status` enum('Upcoming','Ongoing','Completed') NOT NULL DEFAULT 'Upcoming'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_medical_mission`
--

INSERT INTO `tbl_medical_mission` (`id`, `mission_date`, `mission_description`, `mission_status`) VALUES
(1, '2025-09-20', 'awaw', 'Ongoing'),
(2, '2025-12-24', 'in barangay hall', 'Upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notification`
--

CREATE TABLE `tbl_notification` (
  `Notf_ID` int(11) NOT NULL,
  `Notf_Type` text NOT NULL,
  `Notf_Detail` text NOT NULL,
  `Notf_Date` varchar(70) NOT NULL,
  `Notf_Read` tinyint(1) DEFAULT 0,
  `appointment_id` int(11) DEFAULT NULL,
  `resident_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_notification`
--

INSERT INTO `tbl_notification` (`Notf_ID`, `Notf_Type`, `Notf_Detail`, `Notf_Date`, `Notf_Read`, `appointment_id`, `resident_id`) VALUES
(40, 'Announcement', 'Announcement - HELLO EVERYONE WE HAVE A MEETING', 'October 1, 2025 - 10pm', 1, NULL, NULL),
(41, 'Announcement', 'Announcement - awawaw', 'October 1, 2025 - 11pm', 1, NULL, NULL),
(42, 'Announcement', 'Announcement - mewo', 'October 1, 2025 - 11pm', 1, NULL, NULL),
(43, 'Announcement', 'Announcement - skakshksad', 'October 4, 2025 - 4pm', 1, NULL, NULL),
(44, 'Fire', 'Fire at  - awaw', 'October 5, 2025 - 12am', 1, NULL, NULL),
(45, 'Medical', 'Medical at -OTSO has been verified and moved to main emergency list.', 'October 5, 2025 - 11:28 pm', 1, NULL, NULL),
(46, 'Donation', 'Hello Gelyn Gelyn, you have donated at MANDACARES. Tap to view details of donations.', '2025-10-05 23:37:54', 1, 10, 15),
(47, 'Donation', 'Hello Gelyn Gelyn, you have donated at MANDACARES. Tap to view details of donations.', '2025-10-05 23:37:58', 1, 10, 15),
(48, 'Announcement', 'Announcement - sdsdsadd', 'October 5, 2025 - 11pm', 1, NULL, NULL),
(50, 'Announcement', 'Announcement - ffff', 'October 5, 2025 - 11:47 pm', 1, NULL, NULL),
(51, 'Medical', 'Medical at -MT.VIEW PHASE2', 'October 9, 2025 - 9:16 pm', 1, NULL, NULL),
(52, 'Fire', 'Fire at  - firereeee', 'October 23, 2025 - 10pm', 1, NULL, NULL),
(53, 'Fire', 'Fire at  - 12323', 'October 23, 2025 - 10pm', 1, NULL, NULL),
(54, 'Fire', 'Fire at  - 223', 'October 23, 2025 - 10pm', 1, NULL, NULL),
(55, 'Fire', 'Fire at  - 3123', 'October 23, 2025 - 10pm', 1, NULL, NULL),
(56, 'Fire', 'Fire at  - 21313', 'October 23, 2025 - 10pm', 1, NULL, NULL),
(57, 'Medical', 'Medical at  - 213', 'October 23, 2025 - 11pm', 1, NULL, NULL),
(58, 'Fire', 'Fire at  - 3232', 'October 23, 2025 - 11pm', 1, NULL, NULL),
(59, 'Medical', 'Medical at  - 232', 'October 23, 2025 - 11:42 pm', 1, NULL, NULL),
(60, 'Medical', 'Medical at -Mercy', 'October 23, 2025 - 11:45 pm', 1, NULL, NULL),
(61, 'Other', 'Other at  - 32313', 'October 23, 2025 - 11:59 pm', 1, NULL, NULL),
(62, 'Natural Disaster', 'Natural Disaster at  - 3132', 'October 24, 2025 - 12:00 am', 1, NULL, NULL),
(63, 'Medical', 'Medical at  - 213', 'October 24, 2025 - 12:04 am', 1, NULL, NULL),
(64, 'Natural Disaster', 'Natural Disaster at  - 232', 'October 24, 2025 - 12:07 am', 1, NULL, NULL),
(65, 'Donation', 'Hello Joash Joash, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-25 23:18:56', 0, 11, 55),
(66, 'Donation', 'Hello Joash Joash, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-25 23:18:56', 0, 11, 55),
(67, 'Donation', 'Hello resident sa, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-28 11:13:14', 0, 12, 81),
(68, 'Donation', 'Hello resident sa, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-28 11:13:14', 0, 12, 81),
(69, 'Donation', 'Hello resident sa, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-28 11:13:14', 0, 12, 81),
(70, 'Donation', 'Hello resident sa, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-28 11:13:14', 0, 12, 81),
(71, 'Donation', 'Hello resident sa, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-28 11:13:14', 0, 12, 81),
(72, 'Donation', 'Hello eleven eleven, you have donated at MANDACARES. Tap to view details of donations.', '2025-12-10 16:10:36', 0, 14, 113);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notification_read`
--

CREATE TABLE `tbl_notification_read` (
  `id` int(11) NOT NULL,
  `Notf_ID` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `read_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_notification_read`
--

INSERT INTO `tbl_notification_read` (`id`, `Notf_ID`, `resident_id`, `is_read`, `read_date`) VALUES
(11, 62, 15, 1, '2025-10-24 00:01:32'),
(12, 61, 15, 1, '2025-10-24 00:01:33'),
(13, 60, 15, 1, '2025-10-24 00:01:34'),
(14, 59, 15, 1, '2025-10-24 00:01:36'),
(15, 58, 15, 1, '2025-10-24 00:01:37'),
(16, 57, 15, 1, '2025-10-24 00:01:39'),
(17, 62, 16, 1, '2025-10-24 00:02:07'),
(18, 61, 16, 1, '2025-10-24 00:02:08'),
(19, 60, 16, 1, '2025-10-24 00:02:08'),
(20, 40, 16, 1, '2025-10-24 00:02:25'),
(21, 59, 16, 1, '2025-10-24 00:02:27'),
(22, 58, 16, 1, '2025-10-24 00:02:28'),
(23, 57, 16, 1, '2025-10-24 00:02:29'),
(24, 56, 16, 1, '2025-10-24 00:02:31'),
(25, 55, 16, 1, '2025-10-24 00:02:32'),
(26, 54, 16, 1, '2025-10-24 00:02:34'),
(27, 53, 16, 1, '2025-10-24 00:02:36'),
(28, 41, 16, 1, '2025-10-24 00:02:38'),
(29, 52, 16, 1, '2025-10-24 00:02:40'),
(30, 51, 16, 1, '2025-10-24 00:02:42'),
(31, 50, 16, 1, '2025-10-24 00:02:44'),
(32, 48, 16, 1, '2025-10-24 00:02:45'),
(33, 45, 16, 1, '2025-10-24 00:02:47'),
(34, 44, 16, 1, '2025-10-24 00:02:49'),
(35, 43, 16, 1, '2025-10-24 00:02:51'),
(36, 42, 16, 1, '2025-10-24 00:02:53'),
(37, 56, 15, 1, '2025-10-24 00:03:22'),
(38, 55, 15, 1, '2025-10-24 00:03:24'),
(39, 54, 15, 1, '2025-10-24 00:03:26'),
(40, 53, 15, 1, '2025-10-24 00:03:28'),
(41, 52, 15, 1, '2025-10-24 00:03:40'),
(42, 51, 15, 1, '2025-10-24 00:03:42'),
(43, 50, 15, 1, '2025-10-24 00:03:43'),
(44, 48, 15, 1, '2025-10-24 00:03:46'),
(45, 47, 15, 1, '2025-10-24 00:03:48'),
(46, 46, 15, 1, '2025-10-24 00:03:49'),
(47, 45, 15, 1, '2025-10-24 00:03:51'),
(48, 44, 15, 1, '2025-10-24 00:03:53'),
(49, 43, 15, 1, '2025-10-24 00:03:55'),
(50, 42, 15, 1, '2025-10-24 00:03:57'),
(51, 41, 15, 1, '2025-10-24 00:03:59'),
(52, 40, 15, 1, '2025-10-24 00:04:02'),
(53, 63, 15, 1, '2025-10-24 00:12:06'),
(54, 64, 15, 1, '2025-10-24 00:10:22'),
(55, 64, 55, 1, '2025-11-24 22:50:48'),
(56, 63, 55, 1, '2025-11-24 22:50:50'),
(57, 62, 55, 1, '2025-11-24 22:50:52'),
(58, 61, 55, 1, '2025-11-24 22:50:54'),
(59, 60, 55, 1, '2025-11-24 22:50:55'),
(60, 59, 55, 1, '2025-11-24 22:50:57'),
(61, 58, 55, 1, '2025-11-25 23:07:06'),
(62, 57, 55, 1, '2025-11-25 23:07:09'),
(63, 56, 55, 1, '2025-11-25 23:16:45'),
(64, 55, 55, 1, '2025-11-25 23:16:49'),
(65, 54, 55, 1, '2025-11-25 23:16:51'),
(66, 53, 55, 1, '2025-11-25 23:16:53'),
(67, 52, 55, 1, '2025-11-25 23:16:55'),
(68, 51, 55, 1, '2025-11-25 23:16:57'),
(69, 50, 55, 1, '2025-11-25 23:16:59'),
(70, 48, 55, 1, '2025-11-25 23:17:01'),
(71, 45, 55, 1, '2025-11-25 23:17:03'),
(72, 44, 55, 1, '2025-11-25 23:17:05'),
(73, 43, 55, 1, '2025-11-25 23:17:07'),
(74, 42, 55, 1, '2025-11-25 23:17:10'),
(75, 41, 55, 1, '2025-11-25 23:17:11'),
(76, 40, 55, 1, '2025-11-25 23:17:13'),
(77, 66, 55, 1, '2025-11-25 23:21:09'),
(78, 65, 55, 1, '2025-11-25 23:21:12'),
(79, 64, 81, 1, '2025-11-28 10:51:56'),
(80, 63, 81, 1, '2025-11-28 10:51:58'),
(81, 62, 81, 1, '2025-11-28 10:51:59'),
(82, 61, 81, 1, '2025-11-28 10:52:00'),
(83, 60, 81, 1, '2025-11-28 10:52:01'),
(84, 59, 81, 1, '2025-11-28 10:52:02'),
(85, 58, 81, 1, '2025-11-28 10:52:02'),
(86, 57, 81, 1, '2025-11-28 10:52:03'),
(87, 56, 81, 1, '2025-11-28 10:52:04'),
(88, 54, 81, 1, '2025-11-28 10:52:05'),
(89, 55, 81, 1, '2025-11-28 10:52:07'),
(90, 53, 81, 1, '2025-11-28 10:52:08'),
(91, 52, 81, 1, '2025-11-28 10:52:09'),
(92, 51, 81, 1, '2025-11-28 10:52:10'),
(93, 50, 81, 1, '2025-11-28 10:52:11'),
(94, 48, 81, 1, '2025-11-28 10:52:13'),
(95, 45, 81, 1, '2025-11-28 10:52:14'),
(96, 44, 81, 1, '2025-11-28 10:52:15'),
(97, 43, 81, 1, '2025-11-28 10:52:16'),
(98, 42, 81, 1, '2025-11-28 10:52:17'),
(99, 41, 81, 1, '2025-11-28 10:52:18'),
(100, 40, 81, 1, '2025-11-28 10:52:18'),
(101, 64, 82, 1, '2025-12-01 10:21:09'),
(102, 63, 82, 1, '2025-12-01 10:21:12'),
(103, 62, 82, 1, '2025-12-01 10:21:20'),
(104, 61, 82, 1, '2025-12-01 10:21:22'),
(105, 60, 82, 1, '2025-12-01 10:21:25'),
(106, 59, 82, 1, '2025-12-01 10:21:27'),
(107, 58, 82, 1, '2025-12-01 10:21:29'),
(108, 57, 82, 1, '2025-12-01 10:21:32'),
(109, 56, 82, 1, '2025-12-01 10:21:34'),
(110, 55, 82, 1, '2025-12-01 10:21:37'),
(111, 54, 82, 1, '2025-12-01 10:21:58'),
(112, 53, 82, 1, '2025-12-01 10:22:01'),
(113, 64, 85, 1, '2025-12-02 13:02:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post`
--

CREATE TABLE `tbl_post` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_post`
--

INSERT INTO `tbl_post` (`post_id`, `user_id`, `content`, `image`, `created_at`) VALUES
(1, 11, 'hi', NULL, '2025-10-02 15:55:35'),
(2, 11, 'hey', NULL, '2025-10-02 15:59:04'),
(3, 11, 'HEY BRO', NULL, '2025-10-02 15:59:10'),
(4, 11, 'aw', NULL, '2025-10-02 16:09:33'),
(5, 11, 'hayst', NULL, '2025-10-02 16:14:22'),
(6, 11, 'hello world', NULL, '2025-10-02 16:19:42'),
(7, 11, 'q2', NULL, '2025-10-02 16:19:54'),
(8, 11, 'aw', NULL, '2025-10-02 16:20:18'),
(9, 11, 'bad', NULL, '2025-10-02 16:22:34'),
(10, 15, 'aw', NULL, '2025-10-04 07:37:16'),
(11, 11, 'CSS', NULL, '2025-10-04 15:55:02'),
(12, 11, 'AW', NULL, '2025-10-04 15:56:00'),
(13, 11, 'CSS', NULL, '2025-10-04 15:56:12'),
(14, 11, 'WWWW', NULL, '2025-10-04 15:56:28'),
(15, 11, 'AWW', NULL, '2025-10-04 16:00:48'),
(16, 11, 'DONT TOUCH', NULL, '2025-10-04 16:01:04'),
(17, 11, 'awwwsts', NULL, '2025-10-04 16:08:13'),
(18, 15, 'aww', NULL, '2025-10-23 16:18:49'),
(19, 15, 'sdfds', NULL, '2025-11-12 02:48:41'),
(20, 15, 'awwww2323', NULL, '2025-11-12 02:49:02'),
(21, 15, 'ds', NULL, '2025-11-12 02:49:20'),
(22, 15, 'aw', NULL, '2025-11-12 02:49:38'),
(23, 55, 'aa', NULL, '2025-11-24 15:32:17'),
(24, 55, 'aw', NULL, '2025-11-24 15:37:31'),
(25, 55, 'aw', NULL, '2025-11-24 15:42:00'),
(26, 55, 'awaw', NULL, '2025-11-24 15:42:15'),
(27, 55, 'aw', NULL, '2025-11-24 15:43:43'),
(28, 55, 'aw', NULL, '2025-11-24 15:55:41'),
(29, 55, 'awaw', NULL, '2025-11-24 15:57:19'),
(30, 55, 'awaw', NULL, '2025-11-24 15:57:36'),
(31, 55, 'aww', NULL, '2025-11-24 15:59:17'),
(32, 55, 'awww', NULL, '2025-11-24 16:27:34'),
(33, 55, 'wwww', NULL, '2025-11-24 16:27:58'),
(34, 55, 'www', NULL, '2025-11-24 17:21:58'),
(35, 55, 'www', NULL, '2025-11-24 17:22:00'),
(36, 55, 'www', NULL, '2025-11-24 17:22:01'),
(37, 55, 'www', NULL, '2025-11-24 17:22:02'),
(38, 55, 'www', NULL, '2025-11-24 17:22:02'),
(39, 55, 'www', NULL, '2025-11-24 17:22:03'),
(40, 55, 'www', NULL, '2025-11-24 17:22:03'),
(41, 55, 'www', NULL, '2025-11-24 17:22:21'),
(42, 55, 'www', NULL, '2025-11-24 17:22:21'),
(43, 55, 'www', NULL, '2025-11-24 17:22:21'),
(44, 55, 'www', NULL, '2025-11-24 17:22:22'),
(45, 55, 'www', NULL, '2025-11-24 17:22:22'),
(46, 55, 'aww', NULL, '2025-11-24 17:28:19'),
(47, 55, 'aww', NULL, '2025-11-24 17:28:21'),
(48, 55, 'aww', NULL, '2025-11-24 17:28:22'),
(49, 55, 'aww', NULL, '2025-11-24 17:28:22'),
(50, 55, 'aww', NULL, '2025-11-24 17:28:22'),
(51, 55, 'aww', NULL, '2025-11-24 17:28:22'),
(52, 55, 'aww', NULL, '2025-11-24 17:28:22'),
(53, 55, 'aww', NULL, '2025-11-24 17:35:02'),
(54, 55, 'aww', NULL, '2025-11-24 17:35:04'),
(55, 55, 'aww', NULL, '2025-11-24 17:39:34'),
(56, 55, 'aww', NULL, '2025-11-24 17:50:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post_images`
--

CREATE TABLE `tbl_post_images` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_post_images`
--

INSERT INTO `tbl_post_images` (`id`, `post_id`, `filename`) VALUES
(1, 25, '1763998920_6996_16775700199.png'),
(2, 26, '1763998935_2969_16775700199.png'),
(3, 27, '1763999023_5308_16775700199.png'),
(4, 31, '1763999957_2192_16775700199.png'),
(5, 31, '1763999957_4595_admin.png'),
(7, 32, '1764001654_8194_16775700199.png'),
(8, 32, '1764001654_8599_New Project (1) copy 2 (1).png'),
(9, 32, '1764001654_2009_16775700199.png'),
(10, 33, '1764001678_8974_New Project (8).jpg'),
(11, 33, '1764001678_6506_Title.png'),
(12, 33, '1764001678_3834_16775700199.png'),
(13, 34, '1764004918_8997_16775700199.png'),
(14, 34, '1764004918_4913_admin.png'),
(15, 34, '1764004918_6467_16775700199.png'),
(16, 35, '1764004920_5748_16775700199.png'),
(17, 35, '1764004920_4823_admin.png'),
(18, 35, '1764004920_6018_16775700199.png'),
(19, 36, '1764004921_6262_16775700199.png'),
(20, 36, '1764004921_7554_admin.png'),
(21, 36, '1764004921_2584_16775700199.png'),
(22, 37, '1764004922_7999_16775700199.png'),
(23, 37, '1764004922_8403_admin.png'),
(24, 37, '1764004922_1577_16775700199.png'),
(25, 38, '1764004922_7839_16775700199.png'),
(26, 38, '1764004922_3643_admin.png'),
(27, 38, '1764004922_3403_16775700199.png'),
(28, 39, '1764004923_4256_16775700199.png'),
(29, 39, '1764004923_4554_admin.png'),
(30, 39, '1764004923_9495_16775700199.png'),
(31, 40, '1764004923_9060_16775700199.png'),
(32, 40, '1764004923_4137_admin.png'),
(33, 40, '1764004923_7824_16775700199.png'),
(34, 41, '1764004941_3388_16775700199.png'),
(35, 41, '1764004941_9319_admin.png'),
(36, 41, '1764004941_2549_16775700199.png'),
(37, 42, '1764004941_4611_16775700199.png'),
(38, 42, '1764004941_6555_admin.png'),
(39, 42, '1764004941_6271_16775700199.png'),
(40, 43, '1764004941_3178_16775700199.png'),
(41, 43, '1764004941_4232_admin.png'),
(42, 43, '1764004941_7270_16775700199.png'),
(43, 44, '1764004942_8685_16775700199.png'),
(44, 44, '1764004942_2479_admin.png'),
(45, 44, '1764004942_3044_16775700199.png'),
(46, 45, '1764004942_7799_16775700199.png'),
(47, 45, '1764004942_7064_admin.png'),
(48, 45, '1764004942_5902_16775700199.png'),
(49, 46, '1764005299_5301_16775700199.png'),
(50, 46, '1764005299_7733_admin.png'),
(51, 47, '1764005301_3672_16775700199.png'),
(52, 47, '1764005301_9642_admin.png'),
(53, 48, '1764005302_1509_16775700199.png'),
(54, 48, '1764005302_1686_admin.png'),
(55, 49, '1764005302_6608_16775700199.png'),
(56, 49, '1764005302_1096_admin.png'),
(57, 50, '1764005302_5484_16775700199.png'),
(58, 50, '1764005302_6726_admin.png'),
(59, 51, '1764005302_1343_16775700199.png'),
(60, 51, '1764005302_8965_admin.png'),
(61, 52, '1764005302_6068_16775700199.png'),
(62, 52, '1764005302_9490_admin.png'),
(63, 53, '1764005702_3992_16775700199.png'),
(64, 53, '1764005702_7370_Title.png'),
(65, 54, '1764005704_5882_16775700199.png'),
(66, 54, '1764005704_9084_Title.png'),
(67, 55, '1764005974_8447_Title.png'),
(68, 56, '1764006610_8630_16775700199.png'),
(69, 56, '1764006610_2526_admin.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_res_emergency`
--

CREATE TABLE `tbl_res_emergency` (
  `Emergency_ID` int(11) NOT NULL,
  `Resident_ID` int(11) DEFAULT NULL,
  `Emergency_Location` text NOT NULL,
  `Emergency_Type` text NOT NULL,
  `Emergency_Description` text NOT NULL,
  `Date` varchar(70) NOT NULL,
  `Emergency_Status` varchar(70) NOT NULL DEFAULT 'Pending Verification',
  `Rejection_Reason` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_res_emergency`
--

INSERT INTO `tbl_res_emergency` (`Emergency_ID`, `Resident_ID`, `Emergency_Location`, `Emergency_Type`, `Emergency_Description`, `Date`, `Emergency_Status`, `Rejection_Reason`, `photo`) VALUES
(12, 15, 'FORPERIA', 'Medical', 'awaw', 'October 9, 2025 - 9:17pm', 'Rejected', 'AW', 'upload/523910898_1247404013546790_1312335577752454441_n_1760015823.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `household_id` varchar(50) NOT NULL,
  `res_passcode` varchar(50) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(50) NOT NULL,
  `birth` date NOT NULL,
  `street` text NOT NULL,
  `house_number` text NOT NULL,
  `purok` text NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `Phone` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` int(11) DEFAULT NULL,
  `active_status` varchar(50) NOT NULL,
  `role_in_family` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `household_id`, `res_passcode`, `firstname`, `middlename`, `lastname`, `age`, `sex`, `birth`, `street`, `house_number`, `purok`, `email`, `photo`, `Phone`, `password`, `user_type`, `active_status`, `role_in_family`, `created_at`) VALUES
(132, 'CANA-H-HHB', 'MC003534774993', 'CHARITO', 'AWACAY', 'BUTIONG', 42, 'Female', '1976-09-22', '', '', 'CANAAN', 'bhw1@gmail.com', 'uploads/img_693932a74c881.png', '09685511138', '$2y$10$rS.4A7ufuBm6TE8V.5MCleBzLn1L5QyeO4L37KCCiZo5gNGIWklBO', 3, 'Active', '', '2025-12-10 08:43:19'),
(133, '', '', 'jaijai', NULL, 'beronio', 0, '', '0000-00-00', '', '', '', 'jaijai@gmail.com', NULL, NULL, '123\r\n', 1, '', '', '2025-12-10 09:44:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `res_id` (`res_id`);

--
-- Indexes for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  ADD PRIMARY KEY (`Announcement_ID`);

--
-- Indexes for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `tbl_donations`
--
ALTER TABLE `tbl_donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `tbl_donation_others`
--
ALTER TABLE `tbl_donation_others`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donation_id` (`donation_id`);

--
-- Indexes for table `tbl_emergency`
--
ALTER TABLE `tbl_emergency`
  ADD PRIMARY KEY (`Emergency_ID`);

--
-- Indexes for table `tbl_emergency_donations`
--
ALTER TABLE `tbl_emergency_donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `head_id` (`head_id`);

--
-- Indexes for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_likes`
--
ALTER TABLE `tbl_likes`
  ADD PRIMARY KEY (`like_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_medical_mission`
--
ALTER TABLE `tbl_medical_mission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  ADD PRIMARY KEY (`Notf_ID`);

--
-- Indexes for table `tbl_notification_read`
--
ALTER TABLE `tbl_notification_read`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Notf_ID` (`Notf_ID`);

--
-- Indexes for table `tbl_post`
--
ALTER TABLE `tbl_post`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_post_images`
--
ALTER TABLE `tbl_post_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `tbl_res_emergency`
--
ALTER TABLE `tbl_res_emergency`
  ADD PRIMARY KEY (`Emergency_ID`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `PHONE` (`Phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  MODIFY `Announcement_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_donations`
--
ALTER TABLE `tbl_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `tbl_donation_others`
--
ALTER TABLE `tbl_donation_others`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_emergency`
--
ALTER TABLE `tbl_emergency`
  MODIFY `Emergency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_emergency_donations`
--
ALTER TABLE `tbl_emergency_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_likes`
--
ALTER TABLE `tbl_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=381;

--
-- AUTO_INCREMENT for table `tbl_medical_mission`
--
ALTER TABLE `tbl_medical_mission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `Notf_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `tbl_notification_read`
--
ALTER TABLE `tbl_notification_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `tbl_post`
--
ALTER TABLE `tbl_post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `tbl_post_images`
--
ALTER TABLE `tbl_post_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `tbl_res_emergency`
--
ALTER TABLE `tbl_res_emergency`
  MODIFY `Emergency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`res_id`) REFERENCES `tbl_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  ADD CONSTRAINT `tbl_comment_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `tbl_post` (`post_id`),
  ADD CONSTRAINT `tbl_comment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  ADD CONSTRAINT `tbl_complaints_ibfk_1` FOREIGN KEY (`resident_id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_donations`
--
ALTER TABLE `tbl_donations`
  ADD CONSTRAINT `tbl_donations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `tbl_inventory` (`id`),
  ADD CONSTRAINT `tbl_donations_ibfk_2` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`),
  ADD CONSTRAINT `tbl_donations_ibfk_3` FOREIGN KEY (`resident_id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_donation_others`
--
ALTER TABLE `tbl_donation_others`
  ADD CONSTRAINT `tbl_donation_others_ibfk_1` FOREIGN KEY (`donation_id`) REFERENCES `tbl_donations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_emergency_donations`
--
ALTER TABLE `tbl_emergency_donations`
  ADD CONSTRAINT `tbl_emergency_donations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `tbl_inventory` (`id`);

--
-- Constraints for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  ADD CONSTRAINT `tbl_family_members_ibfk_1` FOREIGN KEY (`head_id`) REFERENCES `tbl_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_likes`
--
ALTER TABLE `tbl_likes`
  ADD CONSTRAINT `tbl_likes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `tbl_post` (`post_id`),
  ADD CONSTRAINT `tbl_likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_notification_read`
--
ALTER TABLE `tbl_notification_read`
  ADD CONSTRAINT `tbl_notification_read_ibfk_1` FOREIGN KEY (`Notf_ID`) REFERENCES `tbl_notification` (`Notf_ID`);

--
-- Constraints for table `tbl_post`
--
ALTER TABLE `tbl_post`
  ADD CONSTRAINT `tbl_post_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_post_images`
--
ALTER TABLE `tbl_post_images`
  ADD CONSTRAINT `tbl_post_images_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `tbl_post` (`post_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
