-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 05:10 AM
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
(3, 15, '2025-10-05 23:31:57', 'awwaw', 'In Progress');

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
(23, 2, NULL, 2, 5, '2025-10-09 15:51:17');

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

--
-- Dumping data for table `tbl_family_members`
--

INSERT INTO `tbl_family_members` (`id`, `head_id`, `household_id`, `firstname`, `middlename`, `lastname`, `age`, `sex`, `birth`, `address`, `email`, `phone`, `role_in_family`, `photo`) VALUES
(23, 89, 'CARV-H24-HHB', 'jai', 'tenerife', 'Beronio', 24, '', '2001-02-22', '123 24 CARVIC', '', NULL, 'Daughter', NULL),
(24, 90, 'CARV-H25-HHB', 'jaijai', 'Berroca', 'Beronio', 24, '', '2001-02-22', '123 25 CARVIC', '', NULL, 'Son', NULL),
(25, 90, 'CARV-H25-HHB', 'Gelyn', 'Gelyn', 'Beronio', 20, '', '2005-02-22', '123 25 CARVIC', '', NULL, 'Daughter', NULL),
(26, 90, 'CARV-H25-HHB', 'jaijai', 'Berroca', 'Gelyn', 26, '', '1999-01-20', '123', '', NULL, 'Father', NULL),
(27, 90, 'CARV-H25-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 29, '', '1996-02-10', '123', '', NULL, 'Father', NULL),
(28, 94, 'CARV-H26-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 25, '', '2000-02-22', '123 26 CARVIC', '', NULL, 'Son', NULL),
(29, 94, 'CARV-H26-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 25, '', '2000-02-22', '123 26 CARVIC', '', NULL, 'Daughter', NULL),
(30, 94, 'CARV-H26-HHB', 'jaijai', 'Berroca', 'Beronio', 22, '', '2003-02-22', '123 26 CARVIC', '', NULL, 'Mother', NULL),
(31, 94, 'CARV-H26-HHB', 'jaijai', 'Berroca', 'Beronio', 22, '', '2003-02-22', '123 26 CARVIC', '', NULL, 'Father', NULL),
(32, 96, 'CARV-H27-HHB', 'jaijai', 'Berroca', 'Beronio', 25, '', '2000-02-22', '123 27 CARVIC', '', NULL, 'Son', NULL),
(33, 96, 'CARV-H27-HHB', 'jaijai', 'Berroca', 'Beronio', 25, '', '2000-02-22', '123 27 CARVIC', '', NULL, 'Daughter', NULL),
(34, 96, 'CARV-H27-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 20, '', '2005-02-22', '123 27 CARVIC', '', NULL, 'Mother', NULL),
(35, 96, 'CARV-H27-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 20, '', '2005-02-22', '123 27 CARVIC', '', NULL, 'Father', NULL),
(36, 98, 'CARV-H28-HHB', 'jaijai', 'Berroca', 'Beronio', 24, '', '2001-02-22', '123 28 CARVIC', '', '', 'Son', NULL),
(37, 98, 'CARV-H28-HHB', 'jaijai', 'Berroca', 'Beronio', 24, '', '2001-02-22', '123 28 CARVIC', '', '', 'Daughter', NULL),
(38, 98, 'CARV-H28-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 25, '', '2000-02-22', '123 28 CARVIC', '', '', 'Mother', NULL),
(39, 98, 'CARV-H28-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 25, '', '2000-02-22', '123 28 CARVIC', '', '', 'Father', NULL),
(48, 116, 'CARV-H29-HHB', 'jai', 'tenerife', 'Beronio', 20, '', '2005-02-22', '123 29 CARVIC', '', NULL, 'Other', NULL),
(51, 121, 'CARV-H30-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 23, '', '2002-02-22', '123 30 CARVIC', '', NULL, 'Mother', NULL),
(52, 121, 'CARV-H30-HHB', 'jai', 'tenerife', 'beronio', 20, '', '2005-02-22', '123 30 CARVIC', '', NULL, 'Mother', NULL),
(53, 123, 'CARV-H31-HHB', 'jaijai', 'Berroca', 'Beronio', 23, '', '2002-02-22', '123 31 CARVIC', '', NULL, 'Mother', NULL),
(54, 123, 'CARV-H31-HHB', 'jai', 'tenerife', 'Gelyn', 24, '', '2001-02-22', '123 31 CARVIC', '', NULL, 'Grandparent', NULL),
(55, 125, 'CARV-H32-HHB', 'jai', 'tenerife', 'beronio', 24, '', '2001-02-22', '123 32 CARVIC', '', NULL, 'Daughter', NULL),
(56, 125, 'CARV-H32-HHB', 'Gelyn', 'Gelyn', 'Gelyn', 19, '', '2006-02-22', '123 32 CARVIC', '', NULL, 'Grandparent', NULL),
(57, 128, 'FOOD-H2-HHB', 'unauna', '', 'una', 6, '', '2019-06-13', '2 FOODMAN VILLAGE', '', NULL, 'Spouse', NULL),
(58, 129, 'FOOD-H3-HHB', 'uyvucytc', '', 'vyuuyvuyu', 7, '', '2018-05-18', '3 FOODMAN VILLAGE', '', NULL, 'Spouse', NULL),
(59, 129, 'FOOD-H3-HHB', 'yutftuvy', '', '', 3, '', '2022-05-20', '3 FOODMAN VILLAGE', '', NULL, 'Spouse', NULL),
(60, 131, 'FOOD-H44-HHB', 'unaunauanu', '', 'unauna', 5, '', '2020-05-14', '4 FOODMAN VILLAGE', '', NULL, 'Spouse', NULL),
(61, 131, 'FOOD-H44-HHB', 'yutftycrxt', '', 'ycezwzer', 7, '', '2018-05-17', '4 FOODMAN VILLAGE', '', NULL, 'Spouse', NULL);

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
(3, 'Clothes', 2, 'pcs', NULL),
(4, 'Rice', 0, 'kg', NULL),
(5, 'Canned Goods', 2, 'cans', NULL),
(6, 'Goods', 0, 'packs', NULL),
(7, 'Medical Kits', 4, 'sets', NULL),
(8, 'Others', 0, NULL, 'Put description if others');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_likes`
--

CREATE TABLE `tbl_likes` (
  `like_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, '2025-09-20', 'awaw', 'Ongoing');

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
(66, 'Donation', 'Hello Joash Joash, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-25 23:18:56', 0, 11, 55);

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
(79, 64, 61, 1, '2025-11-27 23:17:35'),
(80, 63, 61, 1, '2025-11-27 23:17:37'),
(81, 62, 61, 1, '2025-11-27 23:17:39'),
(82, 61, 61, 1, '2025-11-27 23:17:41'),
(83, 60, 61, 1, '2025-11-27 23:17:43'),
(84, 59, 61, 1, '2025-11-27 23:17:45'),
(85, 58, 61, 1, '2025-11-27 23:17:47'),
(86, 57, 61, 1, '2025-11-27 23:17:49'),
(87, 56, 61, 1, '2025-11-27 23:17:51'),
(88, 55, 61, 1, '2025-11-27 23:17:53'),
(89, 54, 61, 1, '2025-11-27 23:17:55'),
(90, 53, 61, 1, '2025-11-27 23:17:56'),
(91, 52, 61, 1, '2025-11-27 23:17:58'),
(92, 51, 61, 1, '2025-11-27 23:18:00'),
(93, 50, 61, 1, '2025-11-27 23:18:02'),
(94, 48, 61, 1, '2025-11-27 23:18:04'),
(95, 45, 61, 1, '2025-11-27 23:18:06'),
(96, 44, 61, 1, '2025-11-27 23:18:08'),
(97, 43, 61, 1, '2025-11-27 23:18:10'),
(98, 42, 61, 1, '2025-11-27 23:18:11'),
(99, 41, 61, 1, '2025-11-27 23:18:13'),
(100, 40, 61, 1, '2025-11-27 23:18:15'),
(101, 64, 73, 1, '2025-12-10 20:36:12'),
(102, 63, 73, 1, '2025-12-10 20:36:14'),
(103, 62, 73, 1, '2025-12-10 20:36:16'),
(104, 61, 73, 1, '2025-12-10 20:36:19'),
(105, 60, 73, 1, '2025-12-10 20:36:22'),
(106, 59, 73, 1, '2025-12-10 20:36:23'),
(107, 58, 73, 1, '2025-12-10 20:36:25'),
(108, 57, 73, 1, '2025-12-10 20:36:26'),
(109, 56, 73, 1, '2025-12-10 20:36:27'),
(110, 55, 73, 1, '2025-12-10 20:36:28'),
(111, 54, 73, 1, '2025-12-10 20:36:30'),
(112, 53, 73, 1, '2025-12-10 20:36:32'),
(113, 52, 73, 1, '2025-12-10 20:36:33'),
(114, 51, 73, 1, '2025-12-10 20:36:34'),
(115, 50, 73, 1, '2025-12-10 20:36:35'),
(116, 48, 73, 1, '2025-12-10 20:36:38'),
(117, 45, 73, 1, '2025-12-10 20:36:39'),
(118, 44, 73, 1, '2025-12-10 20:36:40'),
(119, 43, 73, 1, '2025-12-10 20:36:42'),
(120, 42, 73, 1, '2025-12-10 20:36:43'),
(121, 41, 73, 1, '2025-12-10 20:36:45'),
(122, 40, 73, 1, '2025-12-10 20:36:46');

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

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post_images`
--

CREATE TABLE `tbl_post_images` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `street` text DEFAULT NULL,
  `house_number` text NOT NULL,
  `purok` text NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `Phone` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` int(11) NOT NULL,
  `active_status` varchar(50) NOT NULL,
  `role_in_family` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `household_id`, `res_passcode`, `firstname`, `middlename`, `lastname`, `age`, `sex`, `birth`, `street`, `house_number`, `purok`, `email`, `photo`, `Phone`, `password`, `user_type`, `active_status`, `role_in_family`, `created_at`) VALUES
(11, '537262', 'MC627038085578', 'jai ', 'tenerife', 'beronio', 19, 'Male', '0000-00-00', '', '', '', 'jaijai@gmail.com', '', '09639738556', '$2y$10$AJz2Jor96d9YhEuiu4g85ukjzwoJhh4/f8opPC.DCbwQ8yOOL.2wm', 1, 'Active', '', '2025-09-26 05:39:46'),
(12, '', '', 'Joash', 'Joash', 'Joash', 23, 'Male', '2025-10-25', '', '', 'FOODMAN VILLAGE', 'joash@gmail.com', '', '09639738557', '$2y$10$TZFOSYuZ2VSdj6h.I83T1edyi5LiV1zYjqawogNLOa5bygYmh8ZsC', 3, 'Active', '', '2025-09-26 05:48:44'),
(15, '', 'MC891497283142', 'Gelyn', 'Gelynnnnn', 'Gelyn', 22, 'Female', '2025-10-25', 'Golden Street22', '23', 'santol', 'gelyn@gmail.com', '', '09639738555', '$2y$10$ni2fUxm68mP8pSWV2oA7F.BrlErgtcFI3fGP9kU.XWA7U6ln6CFla', 2, 'Active', '', '2025-09-26 05:54:03'),
(72, 'CARV-H23-HHB', 'MC740230187032', 'jaijai', 'Berroca', 'Beronio', 2, 'Male', '2023-10-02', 'lcc', '23', 'CARVIC', 'jaijai123@gmail.com', 'uploads/img_6936520888311.png', '+639639738556', '$2y$10$5J2EeZLaHJRTrNaiXTOdsujxRql1JGqlFwVb2XhiN7Y9UA8Y74lrS', 3, 'Active', 'Son', '2025-12-08 04:20:24'),
(73, '-H1-HHB', 'MC379318094285', 'jai', 'tenerife', 'beronio', 24, 'Female', '2001-02-20', 'lcc', '', '', 'jaijai222345@gmail.com', 'uploads/img_6936b1a32961e.png', '+639639738091', '$2y$10$APG6N7Rkk.1NDseLZl4LsucM4/klQtbNntrIhdwkKgq/S/xEV6Ww.', 2, 'Active', 'Son', '2025-12-08 11:08:19'),
(89, 'CARV-H24-HHB', 'MC566071592909', 'jaijai', 'Berroca', 'Beronio', 23, '', '2002-02-22', '123', '24', 'CARVIC', 'jaijai332@gmail.com', NULL, '+639639738775', '$2y$10$QtDNll/wM9i9Fx7JxxxcGuHvj005AOX0E6BiZ380F3B6ShHxJjaSK', 2, 'Active', 'Spouse', '2025-12-10 15:03:08'),
(90, 'CARV-H25-HHB', 'MC698639571287', 'jaijai', 'Berroca', 'Beronio', 24, 'Male', '2001-02-22', '123', '25', 'CARVIC', 'jaijai5586@gmail.com', NULL, '+639639735568', '$2y$10$doH1s89zXEN0WHshvytdceX13xvAwCEseJyty55GQ9gi3c/lAono6', 2, 'Active', 'Spouse', '2025-12-10 15:09:24'),
(91, 'CARV-H25-HHB', 'MC698639571287', 'Gelyn', 'Gelyn', 'Gelyn', 50, 'Male', '1975-02-22', '123', '25', '', 'jaijai5685@gmail.com', NULL, '+639639735685', '$2y$10$FapmnMm.ykry7RRTgWqgxethKUUt/pF0Q9ipnXh39CezJ4ghDoNLC', 2, 'Active', 'Daughter', '2025-12-10 15:09:24'),
(94, 'CARV-H26-HHB', 'MC685586035115', 'Gelyn', 'Gelyn', 'Gelyn', 25, '', '2000-02-22', '123', '26', 'CARVIC', 'jaijai0090@gmail.com', NULL, '+639639730090', '$2y$10$5oxki2zVYHZL16VUCOqSfuhtDlH6ub.YZ24NkZK/n.jkW4yqkQ2Z6', 2, 'Active', 'Spouse', '2025-12-10 15:39:04'),
(95, 'CARV-H26-HHB', 'MC685586035115', 'jaijai', 'Berroca', 'Beronio', 22, 'Male', '2003-02-22', '123', '26', 'CARVIC', 'jaijai5441@gmail.com', NULL, '+639639735441', '$2y$10$X/0FgrYhk7bXiJ9xsJgtCOBGnZOHFutNcTZk0jQgSSfpCKKZR9DNi', 2, 'Active', 'Son', '2025-12-10 15:39:04'),
(96, 'CARV-H27-HHB', 'MC524454635446', 'jaijai', 'Berroca', 'Beronio', 25, 'Male', '2000-02-22', '123', '27', 'CARVIC', 'jaijai2000@gmail.com', NULL, '+639639732000', '$2y$10$N1SaFDJT.ncnM4Rd8q0A4.LaNOhkoTYPWiFU8a6.BpH5I.DbRH/De', 2, 'Active', 'Spouse', '2025-12-10 15:57:19'),
(97, 'CARV-H27-HHB', 'MC524454635446', 'Gelyn', 'Gelyn', 'Gelyn', 20, 'Female', '2005-02-22', '123', '27', 'CARVIC', 'jaijai8761@gmail.com', NULL, '+639639738761', '$2y$10$uTGwAuZMz3uf8jomOEsCz.7QYSdyQbPt.aJy/pUeHMIaB1NGmRLye', 2, 'Active', 'Daughter', '2025-12-10 15:57:20'),
(98, 'CARV-H28-HHB', 'MC873410943633', 'jaijai', 'Berroca', 'Beronio', 24, 'Male', '2001-02-22', '123', '28', 'CARVIC', 'jaijai1112@gmail.com', NULL, '+639639731112', '$2y$10$DBk4MZCjhAKNTE.aCW0Rz.e7Hqy5ZnfSEtESa3HFbILU9KXDky/am', 2, 'Active', 'Spouse', '2025-12-10 16:22:12'),
(99, 'CARV-H28-HHB', 'MC873410943633', 'Gelyn', 'Gelyn', 'Gelyn', 25, 'Female', '2000-02-22', '123', '28', 'CARVIC', 'jaijai140@gmail.com', NULL, '+639639738140', '$2y$10$yytwEL4qGIPOofVyHguSFOM19HNLVyUAVK0b8lP.EYumQPoRoXWnG', 2, 'Active', 'Son', '2025-12-10 16:22:12'),
(116, 'CARV-H29-HHB', 'MC728543285407', 'jaijai', 'Berroca', 'Beronio', 25, 'Male', '2000-02-22', '123', '29', 'CARVIC', 'jaijai8551@gmail.com', NULL, '+639639737677', '$2y$10$wSYEBAYvMHemD0kzRHOLxupQNYZNczMEp.WhI6XZmLYNi2ExTVC.G', 2, 'Active', 'Son', '2025-12-10 16:52:15'),
(121, 'CARV-H30-HHB', 'MC094830010727', 'Gelyn', 'Gelyn', 'Gelyn', 23, '', '2002-02-22', '123', '30', 'CARVIC', 'jaijai1128876@gmail.com', NULL, '+639639730907', '$2y$10$CwM7lWXoSnUSa2uHmBsLEuZpEJggXYo1iFAZq74nBKbIZsXEnbn5y', 2, 'Active', 'Spouse', '2025-12-10 17:12:06'),
(122, 'CARV-H30-HHB', 'MC094830010727', 'jai', 'tenerife', 'beronio', 20, '', '2005-02-22', '123', '30', 'CARVIC', 'jaijai01134@gmail.com', NULL, '+639639730113', '$2y$10$IiNDUEXk.L9XuhwfB1Ny3eZzq932VVhvrQXLLtlFjlhIG4ZT7AqGy', 2, 'Active', 'Spouse', '2025-12-10 17:12:06'),
(123, 'CARV-H31-HHB', 'MC785371978671', 'jaijai', 'Berroca', 'Beronio', 23, '', '2002-02-22', '123', '31', 'CARVIC', 'jaijai991@gmail.com', NULL, '+639639738991', '$2y$10$yEyHBW6yCgyaUEguvThIAeHRbeNjbbHLvBka4h59HQ5MGyoSyLmsS', 2, 'Active', 'Spouse', '2025-12-10 17:15:19'),
(124, 'CARV-H31-HHB', 'MC785371978671', 'Gelyn', 'Gelyn', 'Gelyn', 24, '', '2001-02-22', '123', '31', 'CARVIC', 'jaijai0917@gmail.com', NULL, '+639639730917', '$2y$10$4kgRKqE728FJr4mviMBRUe1A4fcUJyWVWzwUS4DVk3ssFzMaqCm7S', 2, 'Active', 'Spouse', '2025-12-10 17:15:19'),
(125, 'CARV-H32-HHB', 'MC804769808206', 'jai', 'tenerife', 'beronio', 24, '', '2001-02-22', '123', '32', 'CARVIC', 'jaijai636363@gmail.com', NULL, '639289359783', '$2y$10$u37Dkl2xuK/UFHMHj/D0P.gGnRWCVYazwmkrOYp4YieTuUD1myniC', 2, 'Active', 'Spouse', '2025-12-10 17:17:51'),
(126, 'CARV-H32-HHB', 'MC804769808206', 'Gelyn', 'Gelyn', 'Gelyn', 20, '', '2005-02-22', '123', '32', 'CARVIC', 'jaijai0012312@gmail.com', NULL, '09454408912', '$2y$10$O0w30jLm5R0mt9Pz9UBfiO26iPGq3F3eb9FfOZJoyY4foxVb4UI12', 2, 'Active', 'Spouse', '2025-12-10 17:17:51'),
(127, 'FOOD-H1-HHB', 'MC185660461126', 'jvhhvuy', '', 'vuyvyu', 2, 'Male', '2023-07-11', '', '1', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 03:45:14'),
(128, 'FOOD-H2-HHB', 'MC212722875307', 'una', '', 'una', 4, '', '2021-05-13', '', '2', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 03:45:46'),
(129, 'FOOD-H3-HHB', 'MC129872827384', 'ubuyvuy', '', 'vyuuyvuyu', 5, 'Male', '2020-05-20', '', '3', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 03:46:50'),
(130, 'FOOD-H3-HHB', 'MC129872827384', 'buibvyuvtyct', '', 'yvuctcrt', 4, 'Male', '2021-01-15', '', '3', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 03:46:50'),
(131, 'FOOD-H4-HHB', 'MC847247492810', 'una', '', 'unauna', 5, '', '2020-05-20', '', '4', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 04:02:27'),
(132, 'FOOD-H44-HHB', 'MC847247492810', 'yuvvyct', '', 'ycezwzer', 6, 'Male', '2019-06-13', '', '4', 'FOODMAN VILLAGE', NULL, NULL, NULL, NULL, 2, 'Active', 'Head of Family', '2025-12-11 04:02:27');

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
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `PHONE` (`Phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_donations`
--
ALTER TABLE `tbl_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `tbl_donation_others`
--
ALTER TABLE `tbl_donation_others`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_emergency`
--
ALTER TABLE `tbl_emergency`
  MODIFY `Emergency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_emergency_donations`
--
ALTER TABLE `tbl_emergency_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_family_members`
--
ALTER TABLE `tbl_family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_likes`
--
ALTER TABLE `tbl_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=380;

--
-- AUTO_INCREMENT for table `tbl_medical_mission`
--
ALTER TABLE `tbl_medical_mission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `Notf_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `tbl_notification_read`
--
ALTER TABLE `tbl_notification_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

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
