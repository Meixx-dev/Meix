-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 03:49 PM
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
(11, 29, 'joash  Sadiang-abay', '09685511138', 'jeanfordmain@gmail.com', '2025-11-20', '15:13:00', 'Edison', 'Pending', '2025-11-18 13:13:37', NULL),
(12, 29, 'joash  Sadiang-abay', '09685511138', 'jeanfordmain@gmail.com', '2025-11-19', '08:19:00', '', 'Accepted', '2025-11-18 13:27:17', NULL),
(13, 29, 'joash  Sadiang-abay', '09685511138', 'jeanfordmain@gmail.com', '2025-11-18', '08:00:00', '', 'Accepted', '2025-11-18 13:27:57', NULL),
(14, 29, 'Elijah T. Beronio', '09685511138', 'jeanfordmain@gmail.com', '2025-11-18', '06:38:00', '', 'Pending', '2025-11-18 14:38:51', NULL);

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
(132, '09639738555', '518061', '2025-11-07 08:52:39', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_announcement`
--

CREATE TABLE `tbl_announcement` (
  `Announcement_ID` int(11) NOT NULL,
  `Announcement` text NOT NULL,
  `Date` varchar(70) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_announcement`
--

INSERT INTO `tbl_announcement` (`Announcement_ID`, `Announcement`, `Date`, `title`) VALUES
(12, 'The Barangay Council invites all residents to join our Monthly Clean-Up Drive this coming Saturday, November 9, 2025, from 6:00 AM to 10:00 AM. \r\n\r\n Let’s keep our surroundings clean and safe! Please bring cleaning materials (walis, dustpan, garbage bags) and gather at the Barangay Hall. Participation certificates will be given to active volunteers. \r\n\r\n “Malinis na Barangay, Ligtas na Pamayanan!”', 'November 18, 2025 - 8:52 pm', 'Monthly Clean-Up Drive'),
(13, 'The Barangay Waterworks Association will conduct maintenance work on the main pipeline on Tuesday, November 5, 2025, from 8:00 AM to 5:00 PM.  \r\n\r\nAffected areas include Purok Santol, 13, and 14. Please store enough water for your household needs before the interruption.  Thank you for your understanding and cooperation. \r\n\r\n– Barangay Mandalagan Waterworks Committee', 'November 18, 2025 - 8:51 pm', 'WATER ISSUE'),
(14, '\r\nIpinapaalala po ng Sangguniang Barangay na mahigpit na ipinatutupad ang curfew hours para sa mga menor de edad (18 pababa) mula alas-10:00 ng gabi hanggang alas-4:00 ng madaling araw.  Ang mga kabataan ay hindi pinapayagang gumala o tumambay sa labas ng bahay sa nasabing oras. Ang mga magulang o tagapag-alaga ay inaasahang managot at pangalagaan ang kanilang mga anak. \r\n\r\n Ang sinumang lalabag ay maaaring ipatawag sa Barangay Hall at maatasan ng community service alinsunod sa Barangay Ordinance No. 04-2022.  👉 Layunin po nito na mapanatili ang kapayapaan, kaligtasan, at kaayusan sa ating komunidad.  Maraming salamat po sa inyong pakikiisa!  \r\n\r\n🕙 “Disiplina sa kabataan, kaayusan sa pamayanan!”', 'November 18, 2025 - 8:51 pm', 'Curfew Update'),
(15, 'Mandalagan Barangay Update:\r\n\r\nATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n', 'November 18, 2025 - 10:36 pm', 'TEST');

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
(43, 20, 20, 'test', '2025-11-18 13:06:36');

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
(5, 15, '2025-11-07 16:53:18', 'need kinanglan kay uhon ang poste nga na tumba', 'Pending'),
(6, 29, '2025-11-18 21:25:13', 'Test', 'Pending');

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
(100, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 5, 30),
(101, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 3, 20),
(102, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 6, 20),
(103, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 7, 15),
(104, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 8, 20),
(105, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 4, 20),
(106, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 2, 10),
(107, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:28:53', 1, 15),
(108, 13, 29, 'joash Sadiang-abay', '09685511138', '2025-11-18', '2025-11-18 05:29:05', 4, 10);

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
(11, 104, 13, 'cocolumber', 20);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_emergency`
--

CREATE TABLE `tbl_emergency` (
  `Emergency_ID` int(11) NOT NULL,
  `Emergency_Location` text NOT NULL,
  `Emergency_Type` text NOT NULL,
  `Emergency_Description` varchar(1000) DEFAULT NULL,
  `Date` varchar(70) NOT NULL,
  `Emergency_Status` varchar(70) NOT NULL,
  `photo` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_emergency`
--

INSERT INTO `tbl_emergency` (`Emergency_ID`, `Emergency_Location`, `Emergency_Type`, `Emergency_Description`, `Date`, `Emergency_Status`, `photo`) VALUES
(33, 'CARVIC', 'Natural Disaster', 'Fallen Tree, Road impassable', 'November 5, 2025 - 11:55 am', 'Ongoing', 'upload/earthquake_1762314944.jpg'),
(34, 'Luhod luhod', 'Fire', 'Fire last night 8 PM at purok Luhod2', 'November 18, 2025 - 9:08pm', 'Ongoing', 'upload/images_1763471312.jpg'),
(35, 'Mercy', 'Medical', 'test', 'November 18, 2025 - 9:20 pm', 'Ongoing', 'upload/images (1)_1763472022.jpg');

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
(24, 33, NULL, 7, 1, '2025-11-05 04:33:01'),
(25, 33, NULL, 7, 3, '2025-11-18 12:55:25'),
(26, 34, NULL, 6, 20, '2025-11-18 13:29:37'),
(27, 34, NULL, 8, 10, '2025-11-18 13:29:37');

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
(1, 'Soap', 15, 'pcs', NULL),
(2, 'Shampoo', 10, 'bottles', NULL),
(3, 'Clothes', 20, 'pcs', NULL),
(4, 'Rice', 30, 'kg', NULL),
(5, 'Canned Goods', 30, 'cans', NULL),
(6, 'Goods', 0, 'packs', NULL),
(7, 'Medical Kits', 15, 'sets', NULL),
(8, 'Others', 10, NULL, 'Put description if others');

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
(49, 20, 20);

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
(5, '2025-11-08', 'after typhoon medical mission', 'Upcoming'),
(6, '2025-12-01', 'Good news for Barangay Mandalagan residents! We\'re hosting a free medical mission on December 1, 2023, organized by the barangay in collaboration with the Bacolod City Health Department and volunteer medical professionals. This event is designed to bring essential healthcare services directly to our community, promoting wellness and early detection of health issues. Held at the barangay hall from 8:00 AM to 4:00 PM, it\'s a chance for everyone to access care without leaving the neighborhood.\r\n\r\nServices will include routine check-ups, blood pressure and glucose testing, vaccinations, dental consultations, and distribution of free medicines. Our dedicated team of doctors, nurses, and barangay health workers will be available to provide personalized advice and referrals if needed. Last year\'s mission served hundreds of families, and we\'re aiming for even more participation this time. All residents are welcome—bring your barangay ID and any existing medical records for better assistance.\r\n\r\nDon\'t miss out on this vital health initiative! December 1 is your day to prioritize your well-being and that of your loved ones. If you have questions or need transportation help, reach out to the barangay office. Let\'s make Barangay Mandalagan a healthier place together. Share this update and invite your neighbors! #BarangayMandalagan #MedicalMission #CommunityHealth #Bacolod', 'Upcoming');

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
(65, 'Announcement', 'Announcement - The Barangay Council invites all residents to join our Monthly Clean-Up Drive this coming Saturday, November 9, 2025, from 6:00 AM to 10:00 AM.  Let’s keep our surroundings clean and safe! Please bring cleaning materials (walis, dustpan, garbage bags) and gather at the Barangay Hall. Participation certificates will be given to active volunteers.  “Malinis na Barangay, Ligtas na Pamayanan!”', 'November 3, 2025 - 9:20 pm', 0, NULL, NULL),
(66, 'Announcement', 'Announcement - The Barangay Waterworks Association will conduct maintenance work on the main pipeline on Tuesday, November 5, 2025, from 8:00 AM to 5:00 PM.  Affected areas include Purok Santol, 13, and 14. Please store enough water for your household needs before the interruption.  Thank you for your understanding and cooperation. – Barangay Mandalagan Waterworks Committee', 'November 3, 2025 - 9:21 pm', 0, NULL, NULL),
(67, 'Announcement', 'Announcement - Ipinapaalala po ng Sangguniang Barangay na mahigpit na ipinatutupad ang curfew hours para sa mga menor de edad (18 pababa) mula alas-10:00 ng gabi hanggang alas-4:00 ng madaling araw.  Ang mga kabataan ay hindi pinapayagang gumala o tumambay sa labas ng bahay sa nasabing oras. Ang mga magulang o tagapag-alaga ay inaasahang managot at pangalagaan ang kanilang mga anak.  Ang sinumang lalabag ay maaaring ipatawag sa Barangay Hall at maatasan ng community service alinsunod sa Barangay Ordinance No. 04-2022.  👉 Layunin po nito na mapanatili ang kapayapaan, kaligtasan, at kaayusan sa ating komunidad.  Maraming salamat po sa inyong pakikiisa!  🕙 “Disiplina sa kabataan, kaayusan sa pamayanan!”', 'November 3, 2025 - 9:22 pm', 0, NULL, NULL),
(68, 'Natural Disaster', 'Natural Disaster at  - Fallen Tree, Road impassable', 'November 5, 2025 - 11:55 am', 0, NULL, NULL),
(69, 'Fire', 'Fire at -Luhod luhod', 'November 18, 2025 - 9:12 pm', 0, NULL, NULL),
(70, 'Medical', 'Medical at  - Accident today 3pm on Purok.Mercy.', 'November 18, 2025 - 9:20 pm', 0, NULL, NULL),
(71, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(72, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(73, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(74, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(75, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(76, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(77, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(78, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:28:53', 0, 13, 29),
(79, 'Donation', 'Hello joash Sadiang-abay, you have donated at MANDACARES. Tap to view details of donations.', '2025-11-18 21:29:05', 0, 13, 29),
(80, 'Medical', 'Medical at  - qeqweqweqweqw', 'November 18, 2025 - 10:11 pm', 0, NULL, NULL),
(81, 'Natural Disaster', 'Natural Disaster at  - rwerwerwerwe', 'November 18, 2025 - 10:11 pm', 0, NULL, NULL),
(82, 'Other', 'Other at  - qweqweqweqweqw', 'November 18, 2025 - 10:11 pm', 0, NULL, NULL),
(83, 'Natural Disaster', 'Natural Disaster at  - test', 'November 18, 2025 - 10:13 pm', 0, NULL, NULL),
(84, 'Natural Disaster', 'Natural Disaster at  - ATTENTION: Barangay Mandalagan Residents\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\n\r\n', 'November 18, 2025 - 10:18 pm', 0, NULL, NULL),
(85, 'Natural Disaster', 'Natural Disaster at -Mercy', 'November 18, 2025 - 10:22 pm', 0, NULL, NULL),
(86, 'Natural Disaster', 'Natural Disaster at VILLA LUCASAN - Mandalagan Barangay Update:\r\n\r\nATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n', 'November 18, 2025 - 10:32 pm', 0, NULL, NULL),
(87, 'Natural Disaster', 'Natural Disaster at VILLA LUCASAN - Mandalagan Barangay Update:\r\n\r\nATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n', 'November 18, 2025 - 10:33 pm', 0, NULL, NULL),
(88, 'Natural Disaster', 'Natural Disaster at Mercy - Mandalagan Barangay Update:\r\n\r\nATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n', 'November 18, 2025 - 10:33 pm', 0, NULL, NULL),
(89, 'Announcement', 'Announcement - Mandalagan Barangay Update:\r\n\r\nATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n', 'November 18, 2025 - 10:36 pm', 0, NULL, NULL),
(90, 'Medical', 'Medical at  - 29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n29099999\r\n\r\n', 'November 18, 2025 - 10:44 pm', 0, NULL, NULL),
(91, 'Medical', 'Medical at  - Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3Accident today 3pm on Purok.Mercy.3', 'November 18, 2025 - 10:46 pm', 0, NULL, NULL);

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
(55, 67, 15, 1, '2025-11-03 21:23:38'),
(56, 66, 15, 1, '2025-11-03 21:23:41'),
(57, 65, 15, 1, '2025-11-03 21:23:49'),
(58, 68, 15, 1, '2025-11-07 16:53:12'),
(59, 68, 20, 1, '2025-11-18 04:52:26'),
(60, 67, 20, 1, '2025-11-18 04:52:31'),
(61, 66, 20, 1, '2025-11-18 04:52:32'),
(62, 69, 29, 1, '2025-11-18 05:14:02'),
(63, 79, 29, 1, '2025-11-18 05:39:28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post`
--

CREATE TABLE `tbl_post` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_post`
--

INSERT INTO `tbl_post` (`post_id`, `user_id`, `content`, `created_at`) VALUES
(19, 11, 'Magandang araw po sa lahat! Nais pong hingin ng Barangay San Isidro ang inyong opinyon tungkol sa dumaraming mga asong pagala-gala sa ating lugar. Marami pong residente ang nagrereklamo dahil sa kagat, kalat, at ingay tuwing gabi. Plano po ng Barangay Council na magsagawa ng libreng catching at vaccination program, ngunit gusto po naming marinig muna ang inyong mga suhestiyon at saloobin bago ito ipatupad. Paki-komento po sa ibaba kung sang-ayon kayo sa programang ito o kung may iba kayong mungkahi para sa kaligtasan at kaayusan ng ating barangay. Maraming salamat po sa inyong pakikiisa! 🙏', '2025-11-03 13:30:09'),
(20, 20, 'Paragraph 1:\r\nI want to take a moment to express my heartfelt appreciation for the vibrant community of Barangay Mandalagan in Bacolod City. Living here has been an absolute joy, filled with the warmth of neighbors who always greet you with a smile and a wave. From the lush greenery that lines the streets to the peaceful atmosphere that makes every day feel like a fresh start, Mandalagan embodies the true spirit of Filipino hospitality. It\'s not just a place to live—it\'s a home where traditions are cherished, and everyone looks out for one another, creating a sense of belonging that\'s truly special.\r\n\r\nWhat stands out most about Barangay Mandalagan is its commitment to community events and initiatives that bring people together. Whether it\'s the lively fiestas celebrating local saints, the clean-up drives that keep our barangay spotless, or the support for local businesses and farmers, there\'s always something happening that fosters unity and pride. The barangay officials and volunteers work tirelessly to ensure safety, cleanliness, and progress, from maintaining the roads to organizing health programs. Their dedication inspires us all to contribute, making Mandalagan a model of how a small community can achieve big things through collaboration and care.\r\n\r\nTo the residents, leaders, and everyone who makes Barangay Mandalagan what it is, thank you from the bottom of my heart. Your kindness, resilience, and shared values have made this barangay a beacon of positivity in our city. Let\'s continue to celebrate and support one another—whether through attending events, volunteering, or simply spreading good vibes. Mandalagan, you\'re not just appreciated; you\'re loved! #BarangayMandalagan #BacolodPride #CommunityLove', '2025-11-18 13:06:27');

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
(15, 29, 'Ravadilla', 'Natural Disaster', 'ATTENTION: Barangay Mandalagan Residents\r\n\r\nThis is to inform everyone that Barangay Mandalagan is currently OPEN and providing services.\r\n\r\nWe urge everyone to stay safe and indoors as Typhoon Tino continues to affect our area.\r\n\r\nIf you need assistance or have any concerns, please don\'t hesitate to reach out to us.\r\n\r\nStay dry and stay safe, Mandalagan!\r\n\r\nBarangay Mandalagan Hall is open to provide support and assistance.\r\n\r\nPlease stay tuned for further updates.', 'November 18, 2025 - 10:06pm', 'Pending Verification', NULL, 'upload/q_1763474810.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `street` varchar(255) NOT NULL,
  `purok` varchar(100) NOT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `mother_citizenship` varchar(100) DEFAULT 'Filipino',
  `mother_religion` varchar(100) DEFAULT NULL,
  `mother_occupation` varchar(100) DEFAULT NULL,
  `mother_age` int(11) DEFAULT NULL,
  `mother_residence` varchar(255) DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `father_citizenship` varchar(100) DEFAULT 'Filipino',
  `father_religion` varchar(100) DEFAULT NULL,
  `father_occupation` varchar(100) DEFAULT NULL,
  `father_age` int(11) DEFAULT NULL,
  `father_residence` varchar(255) DEFAULT NULL,
  `marriage_date` date DEFAULT NULL,
  `marriage_place` varchar(255) DEFAULT NULL,
  `registry_no` varchar(50) DEFAULT NULL,
  `date_registered` date DEFAULT NULL,
  `registrar_name` varchar(150) DEFAULT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(50) NOT NULL,
  `birth` date NOT NULL,
  `birthplace` varchar(255) DEFAULT NULL,
  `birth_order` int(11) DEFAULT NULL,
  `citizenship` varchar(100) NOT NULL,
  `religion` varchar(100) NOT NULL,
  `employment` varchar(50) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `Phone` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` int(11) NOT NULL,
  `active_status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `firstname`, `middlename`, `lastname`, `street`, `purok`, `mother_name`, `mother_citizenship`, `mother_religion`, `mother_occupation`, `mother_age`, `mother_residence`, `father_name`, `father_citizenship`, `father_religion`, `father_occupation`, `father_age`, `father_residence`, `marriage_date`, `marriage_place`, `registry_no`, `date_registered`, `registrar_name`, `age`, `sex`, `birth`, `birthplace`, `birth_order`, `citizenship`, `religion`, `employment`, `barangay`, `city`, `province`, `email`, `Phone`, `password`, `user_type`, `active_status`, `created_at`) VALUES
(11, 'jai ', 'tenerife', 'beronio', 'Golden Street', 'santol', 'jaijai Berroca Beronio', 'Filipino', 'Roman Catholic', 'N/A', 55, 'Mandalagan', 'jaijai Berroca Beronio', 'Filipino', 'Roman Catholic', 'COUNCILOR', 45, 'Mandalagan', '2025-10-10', 'Bacolod City', '23', '2025-09-24', 'Jai', 19, 'Male', '0000-00-00', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'jaijai@gmail.com', '09639738556', '$2y$10$AJz2Jor96d9YhEuiu4g85ukjzwoJhh4/f8opPC.DCbwQ8yOOL.2wm', 1, 'Active', '2025-09-26 05:39:46'),
(12, 'Analyn', '', 'Ligna', 'Golden Street', 'santol', 'joash1', 'Filipino', 'Roman Catholic', 'N/A', 45, 'Mandalagan', 'joash2', 'Filipino', 'Roman Catholic', 'COUNCILOR', 50, 'Mandalagan', '2025-09-26', 'Bacolod City', '23', '2025-09-26', 'Jai', 23, 'Male', '2025-10-25', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'BHW1@gmail.com', '09639738557', '$2y$10$TxbK1BBkOgQGzF6b6s5CZuxX6/pVE7vmBuBTrVVuqM..d/bh4.TYO', 3, 'Active', '2025-09-26 05:48:44'),
(15, 'Ginalyn', 'Beronio', 'Tenerife', 'Golden Street', 'Santol', 'Gelyn1', 'Filipino', 'Roman Catholic', 'N/A', 24, 'Mandalagan', 'Gelyn2', 'Filipino', 'Roman Catholic', 'COUNCILOR', 55, 'Mandalagan', '2025-09-26', 'Bacolod City', '23', '2025-09-26', 'gelyn', 22, 'Female', '2025-10-25', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'gelyn@gmail.com', '09639738555', '$2y$10$ni2fUxm68mP8pSWV2oA7F.BrlErgtcFI3fGP9kU.XWA7U6ln6CFla', 2, 'Active', '2025-09-26 05:54:03'),
(16, 'Gelyn', 'F', 'Arquio', 'Golden Street', 'santol', 'JENAH', 'Filipino', 'Roman Catholic', 'N/A', 44, 'Mandalagan', 'gelyn22', 'Filipino', 'Roman Catholic', 'COUNCILOR', 24, 'Mandalagan', '2002-02-02', 'Bacolod City', '23', '2002-02-22', 'gelyn', 24, 'Female', '2025-11-18', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'gelyn2@gmail.com', '09639738559', '$2y$10$QfI27XuE.8xknW/z8uglLuLUffflfRtp2W9WbSjC5B11EVPrBcjf6', 2, 'Active', '2025-10-01 14:20:33'),
(20, 'Johndel ', 'J.', 'Jagolino', 'Golden Street', 'santol', 'jaijai Berroca Beronio1', 'Filipino', 'Roman Catholic', 'N/A', 55, 'Mandalagan', 'Gelyn22', 'Filipino', 'Roman Catholic', 'COUNCILOR', 60, 'Mandalagan', '2025-10-09', 'Bacolod City', '23', '2025-10-09', 'gelyn', 21, 'Male', '2025-11-18', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'Jhondel@gmail.com', '09639738553', '$2y$10$dbXCuSZxgeQ82K/N8q8.a.QJEgm6w0TX/jOKuE/8httLjivlP2nRG', 2, 'Active', '2025-10-09 14:08:03'),
(23, 'Sue ann', 'Tenerife', 'Ramirez', 'Golden Street', 'santol', 'jaijai Berroca Beronio1', 'Filipino', 'Roman Catholic', 'N/A', 57, 'Mandalagan', 'EDWARD', 'Filipino', 'Roman Catholic', 'COUNCILOR', 56, 'Mandalagan', '2025-10-24', 'Bacolod City', '', '2025-10-09', 'gelyn', 23, 'Male', '2025-11-20', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'BHW2@gmail.com', '09639738550', '$2y$10$MaCG0k3Wl0EvMujFaBs2lu6ZDcmD.1kg/IDnhgWHDwGJLs5gGgzTG', 3, 'Active', '2025-10-25 16:24:08'),
(25, 'Chubz', '', 'Marquez', 'Golden Street', 'Santol', 'gelyn1', 'Filipino', 'Roman Catholic', 'N/A', 22, 'Mandalagan', 'jaijai Berroca Beronio', 'Filipino', 'Roman Catholic', 'COUNCILOR', 55, 'Mandalagan', '2222-02-22', 'Bacolod City', '23', '0002-02-22', 'Jai', 232, 'Male', '2222-02-22', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'BHW3@gmail.com', '09639738551', '$2y$10$Oubl8HLD5bicj5InXKbSd.PH7jK5RIMKAvvTy5NaypnskxM6qaZv2', 3, 'Active', '2025-10-25 16:28:28'),
(27, 'Elvin', 'Dave ', 'Tayo', 'Golden Street', 'santol', 'gelyn1', 'Filipino', 'Roman Catholic', 'N/A', 33, 'Mandalagan', 'jaijai Berroca Beronio', 'Filipino', 'Roman Catholic', 'COUNCILOR', 22, 'Mandalagan', '2025-10-26', 'Bacolod City', '23', '2025-10-26', '32', 22, 'Male', '3222-02-23', 'Bacolod City Negros Occidental', 22, 'Filipino', 'Roman Catholic', 'N/A', 'Mandalagan', 'Bacolod', 'Negros Occidental', 'Elvintayo@gmail.com', '09639738552', '$2y$10$TSDGRR7.B2pcOOEhdgN4i.jPvvhaHv/US/AFfWQW2x0olVXmCoDrO', 2, 'Active', '2025-10-25 16:30:33'),
(29, 'Elijah', 'T.', 'Beronio', 'Charito heights', 'n/a', '', 'Filipino', '', '', 0, '', '', 'Filipino', '', '', 0, '', '0000-00-00', '', '', '0000-00-00', '', 21, 'Male', '2004-07-07', '', 0, 'Filipino', 'christian', 'N/A', 'Granada', 'Bacolod', 'Negros Occidental', 'jeanfordmain@gmail.com', '09685511138', '$2y$10$ulSShvHib0d/6Ij/KA4W2u1G8UE7D2M8uPW5DgiHaZ7NwMNzD70nS', 2, 'Active', '2025-11-13 05:05:04'),
(30, 'Jean Elijah', 'Tenerife', 'Beronio', 'Block 3 Lot 7', 'santol', 'dasdas', 'Filipino', 'd', 'a', 2, 'ew', 'w', 'Filipino', 'w', 'w', 2, '3dsds', '0000-00-00', '', '', '0000-00-00', '', 2, 'Male', '2025-11-02', 'bcd', 1, '1', '1', '1', '1', 'Bacolod city', 'Negros Occidental', 'jeanbhw@gmail.com', '09334223456', '$2y$10$aJlZwscjxT0omyrC8TWGzeT9t2Grxf..QM.aI31jjqP19yi0GZXAy', 3, 'Active', '2025-11-18 13:18:38'),
(31, 'Edison', 'T.', 'Tenacio', 'Block 3 Lot 7', 'sambag', 'test', 'Filipino', 'test', 'test', 22, 'test', 'test', 'Filipino', 'test', 'test', 232, 'test', '0000-00-00', '', '', '0000-00-00', '', 22, 'Male', '2025-11-18', 'bcd', 1, 'f', '23', '1', 'Mandalagan', 'Bacolod city', 'Negros Occidental', 'edisontenacio24@gmail.com', '09554453337', '$2y$10$oDxi6iOYF7PdhPw01oKVHOzxWTOkGoJQ8QpUASJoAK1vcMHnggpz2', 2, 'Active', '2025-11-18 13:41:14');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  MODIFY `Announcement_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_donations`
--
ALTER TABLE `tbl_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `tbl_donation_others`
--
ALTER TABLE `tbl_donation_others`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_emergency`
--
ALTER TABLE `tbl_emergency`
  MODIFY `Emergency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `tbl_emergency_donations`
--
ALTER TABLE `tbl_emergency_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_likes`
--
ALTER TABLE `tbl_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tbl_medical_mission`
--
ALTER TABLE `tbl_medical_mission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `Notf_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `tbl_notification_read`
--
ALTER TABLE `tbl_notification_read`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_post`
--
ALTER TABLE `tbl_post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_res_emergency`
--
ALTER TABLE `tbl_res_emergency`
  MODIFY `Emergency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
