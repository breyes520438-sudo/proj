-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 16, 2026 at 05:05 AM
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
-- Database: `study_sessions`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `user_email` varchar(255) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `created_at`, `user_email`, `room_id`, `action_type`) VALUES
(78, 10, 'Created appointment for bas, Room 101', '2025-06-19 08:35:29', NULL, NULL, NULL),
(79, 10, 'Created appointment for levi, Room 102', '2025-06-19 08:35:59', NULL, NULL, NULL),
(80, 10, 'Created appointment for bas, Room 101', '2025-06-19 08:46:06', NULL, NULL, NULL),
(81, 10, 'Created appointment for levi, Room 102', '2025-06-19 08:46:37', NULL, NULL, NULL),
(82, 10, 'Created appointment for bas, Room 101', '2025-06-19 08:55:02', NULL, NULL, NULL),
(83, 10, 'Created appointment for levi, Room 102', '2025-06-19 08:55:47', NULL, NULL, NULL),
(84, 10, 'Created appointment for bas, Room 101', '2025-06-19 09:22:43', NULL, NULL, NULL),
(85, 10, 'Created appointment for levi, Room 102', '2025-06-19 09:23:07', NULL, NULL, NULL),
(86, 10, 'Created appointment for bas, Room 101', '2025-06-19 09:40:58', NULL, NULL, NULL),
(87, 10, 'Created appointment for levi, Room 102', '2025-06-19 09:41:27', NULL, NULL, NULL),
(88, 10, 'Created appointment for bas, Room 101', '2025-06-19 09:46:24', NULL, NULL, NULL),
(89, 10, 'Created appointment for clark, Room 102', '2025-06-19 09:47:22', NULL, NULL, NULL),
(90, 10, 'Created appointment for bas, Room 101', '2025-06-19 10:03:09', NULL, NULL, NULL),
(91, 10, 'Created appointment for levi, Room 102', '2025-06-19 10:03:50', NULL, NULL, NULL),
(92, 10, 'Created appointment for bas, Room 101', '2025-06-19 10:06:55', NULL, NULL, NULL),
(93, 10, 'Created appointment for basILIO, Room 102', '2025-06-19 10:07:38', NULL, NULL, NULL),
(94, 10, 'Created appointment for bas, Room 101', '2025-06-19 10:11:04', NULL, NULL, NULL),
(95, 10, 'Created appointment for levi, Room 102', '2025-06-19 10:11:53', NULL, NULL, NULL),
(96, 10, 'Created appointment for bas, Room 101', '2025-06-19 11:01:19', NULL, NULL, NULL),
(97, 10, 'Ended appointment early for bas, Room 101', '2025-06-19 11:02:12', NULL, NULL, NULL),
(98, 10, 'Ended appointment early for basILIO, Room 102', '2025-06-19 11:02:14', NULL, NULL, NULL),
(99, 10, 'Ended appointment early for bas\"], Room 104', '2025-06-19 11:02:17', NULL, NULL, NULL),
(100, 10, 'Created appointment for bas, Room 104', '2025-06-19 11:03:17', NULL, NULL, NULL),
(101, 10, 'Created appointment for levi, Room 102', '2025-06-19 11:03:56', NULL, NULL, NULL),
(102, 10, 'Created appointment for bas, Room 105', '2025-06-19 11:04:52', NULL, NULL, NULL),
(103, 10, 'Created appointment for bas, Room 101', '2025-06-19 12:12:20', NULL, NULL, NULL),
(104, 10, 'Created appointment for levi, Room 102', '2025-06-19 12:12:50', NULL, NULL, NULL),
(105, 10, 'Created appointment for bas, Room 105', '2025-06-19 12:14:15', NULL, NULL, NULL),
(106, 10, 'Created appointment for bas, Room 104', '2025-06-19 12:17:51', NULL, NULL, NULL),
(107, 10, 'Created appointment for levi, Room 105', '2025-06-19 12:18:38', NULL, NULL, NULL),
(108, 10, 'Created appointment for bas, Room 104', '2025-06-19 12:22:56', NULL, NULL, NULL),
(109, 10, 'Created appointment for levi, Room 105', '2025-06-19 12:23:29', NULL, NULL, NULL),
(110, 10, 'Created appointment for bas, Room 101', '2025-06-19 12:24:21', NULL, NULL, NULL),
(111, 10, 'Created appointment for levi, Room 102', '2025-06-19 12:25:29', NULL, NULL, NULL),
(112, 10, 'Created appointment for bas, Room 104', '2025-06-19 12:28:08', NULL, NULL, NULL),
(113, 10, 'Created appointment for bas, Room 101', '2025-06-19 12:34:24', NULL, NULL, NULL),
(114, 10, 'Created appointment for levi, Room 102', '2025-06-19 12:34:46', NULL, NULL, NULL),
(115, 10, 'Created appointment for basILIO, Room 104', '2025-06-19 13:02:46', NULL, NULL, NULL),
(116, 10, 'Created appointment for bas, Room 101', '2025-06-19 13:06:41', NULL, NULL, NULL),
(117, 10, 'Created appointment for levi, Room 102', '2025-06-19 13:07:03', NULL, NULL, NULL),
(118, 10, 'Matched session created for [\"bas\"] and [\"levi\"]', '2025-06-19 13:08:15', 'jadequilisadio@gmail.com', 105, 'Session Merge'),
(119, 10, 'Created appointment for bas, Room 107', '2025-06-19 13:39:07', NULL, NULL, NULL),
(120, 10, 'Created appointment for bas, Room 101', '2025-06-19 18:20:58', NULL, NULL, NULL),
(121, 10, 'Created appointment for levi, Room 102', '2025-06-19 18:21:30', NULL, NULL, NULL),
(122, 10, 'Matched session for bas and levi', '2025-06-19 19:19:39', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 105, 'Session Merge'),
(123, 10, 'Created appointment for bas, Room 101', '2025-06-19 19:22:21', NULL, NULL, NULL),
(124, 10, 'Created appointment for bas, Room 101', '2025-06-19 19:23:49', NULL, NULL, NULL),
(125, 10, 'Created appointment for bas, Room 101', '2025-06-19 19:39:51', NULL, NULL, NULL),
(126, 10, 'Created appointment for bas, Room 102', '2025-06-19 19:43:36', NULL, NULL, NULL),
(127, 10, 'Created appointment for bas, Room 101', '2025-06-19 19:52:33', NULL, NULL, NULL),
(128, 10, 'Created appointment for bas, Room 101', '2025-06-19 19:55:01', NULL, NULL, NULL),
(129, 10, 'Created appointment for bas, Room 101', '2025-06-19 20:34:48', NULL, NULL, NULL),
(130, 10, 'Created appointment for bas, Room 101', '2025-06-19 20:36:48', NULL, NULL, NULL),
(131, 10, 'Created appointment for bas, Room 101', '2025-06-19 20:46:14', NULL, NULL, NULL),
(132, 10, 'Created appointment for NEW, Room 101', '2025-06-19 20:49:19', NULL, NULL, NULL),
(133, 10, 'Created appointment for JESIE, Room 103', '2025-06-19 20:50:43', NULL, NULL, NULL),
(134, 10, 'Matched session for NEW and JESIE', '2025-06-19 20:53:38', 'shitzu301@gmail.com / b.reyes.520438@umindanao.edu.ph', 104, 'Session Merge'),
(135, 10, 'Created appointment for mark, Room 105', '2025-06-19 20:57:10', NULL, NULL, NULL),
(136, 10, 'Created appointment for bas, Room 106', '2025-06-19 21:03:11', NULL, NULL, NULL),
(137, 10, 'Created appointment for bas, Room 101', '2025-06-19 21:12:40', NULL, NULL, NULL),
(138, 10, 'Created appointment for levi, Room 102', '2025-06-19 21:13:05', NULL, NULL, NULL),
(139, 10, 'Created appointment for clark, Room 103', '2025-06-19 21:13:26', NULL, NULL, NULL),
(140, 10, 'Matched session for levi , clark, Room 104', '2025-06-19 21:15:30', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 104, 'Session Merge'),
(141, 10, 'Created appointment for bas, Room 101', '2025-06-19 21:45:48', NULL, NULL, NULL),
(142, 10, 'Created appointment for levi, Room 102', '2025-06-19 21:46:12', NULL, NULL, NULL),
(143, 10, 'Matched session for bas, levi, Room 105', '2025-06-19 21:46:36', 'shitzureyes13@gmail.com / jadequilisadio@gmail.com', 105, 'Session Merge'),
(144, 10, 'Created appointment for eman, Room 104', '2025-06-19 22:16:27', NULL, NULL, NULL),
(145, 10, 'Matched session for basILIO POGI, eman\",\"oke, Room 107', '2025-06-19 22:16:58', 'shitzureyes13@gmail.com / jadequilisadio@gmail.com / b.reyes.520438@umindanao.edu.ph', 107, 'Session Merge'),
(146, 10, 'Created appointment for bas, Room 104', '2025-06-19 22:23:22', NULL, NULL, NULL),
(147, 10, 'Created appointment for levi, Room 105', '2025-06-19 22:23:48', NULL, NULL, NULL),
(148, 10, 'Matched session for bas\",\"jeje, levi\",\"clark, Room 108', '2025-06-19 22:24:13', 'jadequilisadio@gmail.com / b.reyes.520438@umindanao.edu.ph', 108, 'Session Merge'),
(149, 10, 'Created appointment for bas, Room 101', '2025-06-19 22:35:39', NULL, NULL, NULL),
(150, 10, 'Created appointment for levi, Room 102', '2025-06-19 22:35:58', NULL, NULL, NULL),
(151, 10, 'Matched session for bas, levi, Room 105', '2025-06-19 22:36:11', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 105, 'Session Merge'),
(152, 10, 'Created appointment for mark, Room 104', '2025-06-19 22:36:38', NULL, NULL, NULL),
(153, 10, 'Matched session for bas, levi, mark\",\"masyada, Room 108', '2025-06-19 22:36:58', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com / shitzureyes13@gmail.com', 108, 'Session Merge'),
(154, 10, 'Created appointment for bas, Room 105', '2025-06-19 22:46:28', NULL, NULL, NULL),
(155, 10, 'Created appointment for eman, Room 104', '2025-06-19 22:52:53', NULL, NULL, NULL),
(156, 10, 'Matched session for bas\",\"wew, eman\",\"oke, Room 107', '2025-06-19 22:53:10', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 107, 'Session Merge'),
(157, 10, 'Created appointment for bas, Room 101', '2025-06-19 22:59:13', NULL, NULL, NULL),
(158, 10, 'Created appointment for levi, Room 102', '2025-06-19 22:59:31', NULL, NULL, NULL),
(159, 10, 'Matched session for  bas, levi, Room 105', '2025-06-19 22:59:43', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 105, 'Session Merge'),
(160, 10, 'Created appointment for jessica, Room 104', '2025-06-20 08:36:00', NULL, NULL, NULL),
(161, 10, 'Created appointment for anthony, Room 105', '2025-06-20 08:37:33', NULL, NULL, NULL),
(162, 10, 'Matched session for  jessica\",\"basilio, anthony\",\"alexis, Room 107', '2025-06-20 08:42:01', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 107, 'Session Merge'),
(163, 10, 'Created appointment for basilio, Room 108', '2025-06-20 08:47:39', NULL, NULL, NULL),
(164, 10, 'Created appointment for basilio, Room 105', '2025-06-20 08:51:21', NULL, NULL, NULL),
(165, 10, 'Created appointment for dave, Room 104', '2025-06-20 08:52:05', NULL, NULL, NULL),
(166, 10, 'Created appointment for basilio, Room 101', '2025-06-20 09:05:14', NULL, NULL, NULL),
(167, 10, 'Created appointment for levi, Room 102', '2025-06-20 09:05:45', NULL, NULL, NULL),
(168, 10, 'Matched session for  basilio, levi, Room 104', '2025-06-20 09:05:59', 'shitzu301@gmail.com / b.reyes.520438@umindanao.edu.ph', 104, 'Session Merge'),
(169, 10, 'Created appointment for basilio, Room 107', '2025-06-20 09:14:31', NULL, NULL, NULL),
(170, 10, 'Created appointment for levi, Room 101', '2025-06-20 10:42:48', NULL, NULL, NULL),
(171, 10, 'Created appointment for bas, Room 102', '2025-06-20 10:43:37', NULL, NULL, NULL),
(172, 10, 'Matched session for  levi, bas, Room 105', '2025-06-20 10:44:12', 'b.reyes.520438@umindanao.edu.ph', 105, 'Session Merge'),
(173, 10, 'Ended appointment early for basilio, Room 107', '2025-06-20 10:45:57', NULL, NULL, NULL),
(174, 10, 'Updated profile picture', '2025-06-20 10:46:25', NULL, NULL, NULL),
(175, 11, 'Created appointment for Levi, Room 103', '2025-06-20 10:49:59', NULL, NULL, NULL),
(176, 11, 'Updated profile picture', '2025-06-20 10:51:56', NULL, NULL, NULL),
(177, 11, 'Created appointment for Clark, Room 101', '2025-06-20 11:33:06', NULL, NULL, NULL),
(178, 11, 'Created appointment for basilio, Room 102', '2025-06-20 11:34:20', NULL, NULL, NULL),
(179, 11, 'Matched session for  Clark Sastrellas, basilio, Room 104', '2025-06-20 11:35:09', 'sastrellasclark@gmail.com / b.reyes.520438@umindanao.edu.ph', 104, 'Session Merge'),
(180, 11, 'Created appointment for bas, Room 101', '2025-06-20 13:21:33', NULL, NULL, NULL),
(181, 11, 'Created appointment for basilio, Room 101', '2025-06-20 13:44:21', NULL, NULL, NULL),
(182, 11, 'Created appointment for levi, Room 102', '2025-06-20 13:45:13', NULL, NULL, NULL),
(183, 10, 'Created appointment for bas, Room 104', '2025-06-25 03:12:55', NULL, NULL, NULL),
(184, 10, 'Created appointment for bas, Room 101', '2025-06-25 03:15:21', NULL, NULL, NULL),
(185, 10, 'Ended appointment early for bas, Room 104', '2025-06-25 03:25:26', NULL, NULL, NULL),
(186, 10, 'Ended appointment early for bas, Room 101', '2025-06-25 03:25:30', NULL, NULL, NULL),
(187, 10, 'Created appointment for basilio, Room 101', '2025-06-25 12:53:34', NULL, NULL, NULL),
(188, 10, 'Created appointment for basilio, Room 117', '2025-06-25 12:54:14', NULL, NULL, NULL),
(189, 10, 'Ended appointment early for basilio, Room 101', '2025-06-25 12:54:45', NULL, NULL, NULL),
(190, 10, 'Created appointment for basilio, Room 101', '2025-06-25 12:56:06', NULL, NULL, NULL),
(191, 10, 'Created appointment for levi, Room 102', '2025-06-25 12:56:35', NULL, NULL, NULL),
(192, 10, 'Created appointment for bas, Room 101', '2025-07-02 22:55:57', NULL, NULL, NULL),
(193, 10, 'Created appointment for levi, Room 102', '2025-07-02 22:56:52', NULL, NULL, NULL),
(194, 10, 'Created appointment for levi, Room 101', '2025-07-02 23:24:52', NULL, NULL, NULL),
(195, 10, 'Created appointment for levi, Room 101', '2025-07-02 23:52:40', NULL, NULL, NULL),
(196, 10, 'Created appointment for basilio, Room 102', '2025-07-02 23:53:10', NULL, NULL, NULL),
(197, 10, 'Created appointment for bas, Room 101', '2025-07-03 00:01:37', NULL, NULL, NULL),
(198, 10, 'Created appointment for levi, Room 102', '2025-07-03 00:02:05', NULL, NULL, NULL),
(199, 10, 'Created appointment for basilio, Room 101', '2025-07-19 12:40:41', NULL, NULL, NULL),
(200, 10, 'Created appointment for levi, Room 102', '2025-07-19 12:41:11', NULL, NULL, NULL),
(201, 10, 'Created appointment for bas, Room 101', '2025-07-19 12:54:09', NULL, NULL, NULL),
(202, 10, 'Created appointment for levi, Room 102', '2025-07-19 12:54:38', NULL, NULL, NULL),
(203, 10, 'Created appointment for bas, Room 101', '2025-07-19 12:57:31', NULL, NULL, NULL),
(204, 10, 'Created appointment for bas, Room 102', '2025-07-19 12:57:59', NULL, NULL, NULL),
(205, 10, 'Created appointment for bas, Room 101', '2025-07-19 12:58:58', NULL, NULL, NULL),
(206, 10, 'Created appointment for levi, Room 102', '2025-07-19 12:59:25', NULL, NULL, NULL),
(207, 10, 'Created appointment for bas, Room 101', '2025-07-19 13:03:47', NULL, NULL, NULL),
(208, 10, 'Created appointment for levi, Room 102', '2025-07-19 13:04:22', NULL, NULL, NULL),
(209, 10, 'Created appointment for bas, Room 101', '2025-07-19 13:05:47', NULL, NULL, NULL),
(210, 10, 'Created appointment for levi, Room 102', '2025-07-19 13:06:10', NULL, NULL, NULL),
(211, 10, 'Created appointment for bas, Room 101', '2025-07-19 13:08:22', NULL, NULL, NULL),
(212, 10, 'Created appointment for basilio, Room 102', '2025-07-19 13:08:55', NULL, NULL, NULL),
(213, 10, 'Created appointment for bas, Room 101', '2025-07-19 21:02:39', NULL, NULL, NULL),
(214, 10, 'Created appointment for levi, Room 102', '2025-07-19 21:03:10', NULL, NULL, NULL),
(215, 10, 'Created appointment for bas, Room 101', '2025-07-19 21:12:11', NULL, NULL, NULL),
(216, 10, 'Created appointment for levi, Room 102', '2025-07-19 21:12:35', NULL, NULL, NULL),
(217, 10, 'Created appointment for bas, Room 101', '2025-07-19 21:13:59', NULL, NULL, NULL),
(218, 10, 'Created appointment for levi, Room 102', '2025-07-19 21:14:19', NULL, NULL, NULL),
(219, 10, 'Created appointment for bas, Room 101', '2025-07-19 21:17:01', NULL, NULL, NULL),
(220, 10, 'Created appointment for levi, Room 102', '2025-07-19 21:17:28', NULL, NULL, NULL),
(221, 10, 'Updated profile picture', '2025-07-29 02:06:54', NULL, NULL, NULL),
(222, 10, 'Created appointment for basilio, Room 101', '2025-07-29 02:35:36', NULL, NULL, NULL),
(223, 10, 'Created appointment for levi, Room 102', '2025-07-29 02:36:02', NULL, NULL, NULL),
(224, 10, 'Created appointment for bas, Room 101', '2025-07-29 02:37:48', NULL, NULL, NULL),
(225, 10, 'Created appointment for bas, Room ', '2025-07-29 04:22:38', NULL, NULL, NULL),
(226, 10, 'Created appointment for levi, Room ', '2025-07-29 04:23:29', NULL, NULL, NULL),
(227, 10, 'Created appointment for bas, Room 101', '2025-07-29 05:10:49', NULL, NULL, NULL),
(228, 10, 'Created appointment for basilio, Room 106', '2025-07-29 05:16:55', NULL, NULL, NULL),
(229, 10, 'Created appointment for basilio, Room 110', '2025-07-29 12:32:36', NULL, NULL, NULL),
(230, 10, 'Created appointment for bas, Room 101', '2025-07-29 12:33:38', NULL, NULL, NULL),
(231, 10, 'Created appointment for bse, Room 105', '2025-07-29 12:41:56', NULL, NULL, NULL),
(232, 10, 'Created appointment for bas, Room 101', '2025-09-24 12:55:06', NULL, NULL, NULL),
(233, 10, 'Created appointment for basILIO, Room 102', '2025-09-24 12:55:46', NULL, NULL, NULL),
(234, 10, 'Created appointment for bas, Room 115', '2025-09-24 12:57:05', NULL, NULL, NULL),
(235, 10, 'Created appointment for bas, Room 101', '2025-09-24 13:08:16', NULL, NULL, NULL),
(236, 10, 'Created appointment for levi, Room 103', '2025-09-24 13:08:51', NULL, NULL, NULL),
(237, 10, 'Created appointment for bas, Room 101', '2025-09-24 13:11:45', NULL, NULL, NULL),
(238, 10, 'Created appointment for levi, Room 109', '2025-09-24 13:12:17', NULL, NULL, NULL),
(239, 10, 'Created appointment for bas, Room 101', '2025-09-24 13:14:08', NULL, NULL, NULL),
(240, 10, 'Created appointment for basilio, Room 112', '2025-09-24 13:14:38', NULL, NULL, NULL),
(241, 10, 'Created appointment for bas, Room 101', '2025-09-24 13:18:00', NULL, NULL, NULL),
(242, 10, 'Created appointment for basilio, Room 112', '2025-09-24 13:18:30', NULL, NULL, NULL),
(243, 10, 'Created appointment for basILIO, Room 109', '2025-09-24 13:19:52', NULL, NULL, NULL),
(244, 10, 'Updated profile picture', '2025-09-24 13:24:07', NULL, NULL, NULL),
(245, 10, 'Created appointment for bas, Room 101', '2025-09-24 13:50:06', NULL, NULL, NULL),
(246, 10, 'Created appointment for levi, Room 116', '2025-09-24 13:50:45', NULL, NULL, NULL),
(247, 10, 'Created appointment for bas, Room 107', '2025-10-03 01:57:29', NULL, NULL, NULL),
(248, 10, 'Created appointment for basilio, Room 101', '2025-11-03 12:31:39', NULL, NULL, NULL),
(249, 10, 'Created appointment for levi, Room 102', '2025-11-03 12:32:00', NULL, NULL, NULL),
(250, 10, 'Created appointment for bas, Room 101', '2025-11-04 12:55:38', NULL, NULL, NULL),
(251, 10, 'Created appointment for levi, Room 102', '2025-11-04 12:56:00', NULL, NULL, NULL),
(252, 10, 'Created appointment for bas, Room 101', '2025-11-04 13:00:30', NULL, NULL, NULL),
(253, 10, 'Created appointment for levi, Room 102', '2025-11-04 13:01:00', NULL, NULL, NULL),
(254, 10, 'Created appointment for bas, Room 101', '2025-11-09 18:46:48', NULL, NULL, NULL),
(255, 10, 'Created appointment for levi, Room 102', '2025-11-09 18:47:19', NULL, NULL, NULL),
(256, 10, 'Payment completed for bas, Room 101 (GCash)', '2025-11-11 03:23:59', NULL, NULL, NULL),
(257, 10, 'Payment completed for basilio, Room 112 (Pay on Site)', '2025-11-11 03:24:50', NULL, NULL, NULL),
(258, 10, 'Payment completed for basilio, Room 114 (GCash)', '2025-11-11 03:37:13', NULL, NULL, NULL),
(259, 10, 'Payment completed for basilio, Room 117 (GCash)', '2025-11-11 03:37:57', NULL, NULL, NULL),
(260, 10, 'Payment completed for basilio, Room 101 (GCash)', '2025-11-11 03:39:11', NULL, NULL, NULL),
(261, 10, 'Payment completed for basILIO, Room 101 (GCash)', '2025-11-11 03:40:14', NULL, NULL, NULL),
(262, 10, 'Payment completed for basilio, Room 107 (GCash)', '2025-11-11 03:41:21', NULL, NULL, NULL),
(263, 10, 'Payment completed for e, Room 135 (GCash)', '2025-11-11 03:42:21', NULL, NULL, NULL),
(264, 10, 'Created appointment for basilio, Room 118', '2025-11-11 04:09:18', NULL, NULL, NULL),
(265, 10, 'Created appointment for basILIO, Room 109', '2025-11-11 04:10:16', NULL, NULL, NULL),
(266, 10, 'Created appointment for bas, Room 101', '2025-11-17 03:37:46', NULL, NULL, NULL),
(267, 10, 'Created appointment for bas, Room 101', '2025-11-17 03:44:25', NULL, NULL, NULL),
(268, 10, 'Created appointment for bas, Room 113', '2025-11-17 03:47:44', NULL, NULL, NULL),
(269, 10, 'Created appointment for levi, Room 109', '2025-11-17 03:51:14', NULL, NULL, NULL),
(270, 10, 'Created appointment for levi, Room 101', '2025-11-17 04:05:03', NULL, NULL, NULL),
(271, 10, 'Created appointment for basilio, Room 114', '2025-11-17 04:18:38', NULL, NULL, NULL),
(272, 10, 'Created appointment for levi, Room 104', '2025-11-17 04:21:38', NULL, NULL, NULL),
(273, 10, 'Created appointment for bas, Room 102', '2025-11-17 04:26:34', NULL, NULL, NULL),
(274, 10, 'Created appointment for basILIO, Room 113', '2025-11-17 04:28:13', NULL, NULL, NULL),
(275, 10, 'Created appointment for bas, Room 115', '2025-11-17 04:29:09', NULL, NULL, NULL),
(276, 10, 'Created appointment for bas, Room 119', '2025-11-17 04:30:33', NULL, NULL, NULL),
(277, 10, 'Created appointment for bas, Room 101', '2025-11-17 04:40:18', NULL, NULL, NULL),
(278, 10, 'Created appointment for baseeennn, Room 113', '2025-11-17 04:40:49', NULL, NULL, NULL),
(279, 10, 'Created appointment for levi, Room 107', '2025-11-17 04:46:51', NULL, NULL, NULL),
(280, 10, 'Created appointment for basILIO, Room 116', '2025-11-17 04:47:28', NULL, NULL, NULL),
(281, 10, 'Created appointment for bas, Room 101', '2025-11-17 05:24:20', NULL, NULL, NULL),
(282, 10, 'Created appointment for weqw, Room 102', '2025-11-17 05:24:46', NULL, NULL, NULL),
(283, 10, 'Created appointment for levi, Room 101', '2025-11-17 05:27:35', NULL, NULL, NULL),
(284, 10, 'Created appointment for levi, Room 102', '2025-11-17 05:28:04', NULL, NULL, NULL),
(285, 10, 'Created appointment for bas, Room 116', '2025-11-17 05:31:45', NULL, NULL, NULL),
(286, 10, 'Created appointment for weqw, Room 118', '2025-11-17 05:32:10', NULL, NULL, NULL),
(287, 10, 'Created appointment for bas, Room 101', '2025-11-17 05:35:19', NULL, NULL, NULL),
(288, 10, 'Created appointment for levi, Room 102', '2025-11-17 05:35:45', NULL, NULL, NULL),
(289, 10, 'Created appointment for bas, Room 116', '2025-11-17 05:47:33', NULL, NULL, NULL),
(290, 10, 'Created appointment for levi, Room 104', '2025-11-17 05:47:57', NULL, NULL, NULL),
(291, 10, 'Created appointment for bas, Room 116', '2025-11-17 05:53:57', NULL, NULL, NULL),
(292, 10, 'Created appointment for levi, Room 112', '2025-11-17 06:03:03', NULL, NULL, NULL),
(293, 10, 'Created appointment for bas, Room 101', '2025-11-17 06:04:13', NULL, NULL, NULL),
(294, 10, 'Created appointment for levi, Room 111', '2025-11-17 06:06:16', NULL, NULL, NULL),
(295, 10, 'Created appointment for bas, Room 113', '2025-11-17 06:11:39', NULL, NULL, NULL),
(296, 10, 'Created appointment for levi, Room 117', '2025-11-17 06:12:27', NULL, NULL, NULL),
(297, 10, 'Created appointment for levi, Room 111', '2025-11-17 06:13:16', NULL, NULL, NULL),
(298, 10, 'Created appointment for basILIO, Room 108', '2025-11-17 06:14:18', NULL, NULL, NULL),
(299, 10, 'Created appointment for bas, Room 107', '2025-11-17 06:15:09', NULL, NULL, NULL),
(300, 10, 'Created appointment for levi, Room 118', '2025-11-17 06:15:36', NULL, NULL, NULL),
(301, 10, 'Created appointment for bas, Room 117', '2025-11-17 06:21:33', NULL, NULL, NULL),
(302, 10, 'Created appointment for levi, Room 119', '2025-11-17 06:22:06', NULL, NULL, NULL),
(303, 10, 'Created appointment for bas, Room 102', '2025-11-17 06:26:32', NULL, NULL, NULL),
(304, 10, 'Created appointment for basILIO, Room 108', '2025-11-17 06:38:05', NULL, NULL, NULL),
(305, 10, 'Created appointment for bas, Room 113', '2025-11-17 06:41:08', NULL, NULL, NULL),
(306, 10, 'Created appointment for bas, Room 101', '2025-11-17 06:41:52', NULL, NULL, NULL),
(307, 10, 'Created appointment for levi, Room 117', '2025-11-17 06:42:18', NULL, NULL, NULL),
(308, 10, 'Created appointment for bas, Room 101', '2025-11-17 06:50:40', NULL, NULL, NULL),
(309, 10, 'Created appointment for lev, Room 104', '2025-11-17 06:51:05', NULL, NULL, NULL),
(310, 10, 'Created appointment for bas, Room 101', '2025-11-17 07:00:39', NULL, NULL, NULL),
(311, 10, 'Ended appointment early for bas, Room 101', '2025-11-17 07:11:11', NULL, NULL, NULL),
(312, 10, 'Created appointment for levi, Room 101', '2025-11-17 07:12:52', NULL, NULL, NULL),
(313, 10, 'Created appointment for basilio, Room 101', '2025-11-20 13:28:06', NULL, NULL, NULL),
(314, 10, 'Ended appointment early for basilio, Room 101', '2025-11-20 13:46:59', NULL, NULL, NULL),
(315, 10, 'Created appointment for levi, Room 101', '2025-11-20 14:19:16', NULL, NULL, NULL),
(316, 10, 'Created appointment for ELMIE, Room 140', '2025-11-20 14:29:27', NULL, NULL, NULL),
(317, 10, 'Created appointment for basILIO, Room 101', '2025-11-22 14:29:57', NULL, NULL, NULL),
(318, 10, 'Created appointment for bas, Room 102', '2025-11-22 14:30:56', NULL, NULL, NULL),
(319, 10, 'Ended appointment early for basILIO, Room 101', '2025-11-22 14:32:49', NULL, NULL, NULL),
(320, 10, 'Created appointment for bas, Room 101', '2025-11-22 14:33:51', NULL, NULL, NULL),
(321, 10, 'Created appointment for levi, Room 102', '2025-11-22 14:34:28', NULL, NULL, NULL),
(322, 10, 'Matched session for  bas, levi, Room 104', '2025-11-22 14:34:45', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 104, 'Session Merge'),
(323, 10, 'Created appointment for bas, Room 101', '2025-11-22 14:43:57', NULL, NULL, NULL),
(324, 10, 'Created appointment for levi, Room 102', '2025-11-22 14:44:23', NULL, NULL, NULL),
(325, 10, 'Created appointment for bas, Room 101', '2025-11-22 14:44:59', NULL, NULL, NULL),
(326, 10, 'Created appointment for weqw, Room 102', '2025-11-22 14:45:25', NULL, NULL, NULL),
(327, 10, 'Created appointment for e, Room 107', '2025-11-22 14:46:53', NULL, NULL, NULL),
(328, 10, 'Created appointment for levi, Room 101', '2025-11-22 14:50:49', NULL, NULL, NULL),
(329, 10, 'Created appointment for bas, Room 103', '2025-11-22 14:51:19', NULL, NULL, NULL),
(330, 10, 'Created appointment for weqw, Room 112', '2025-11-22 14:54:05', NULL, NULL, NULL),
(331, 10, 'Created appointment for basilio, Room 101', '2025-11-23 02:25:04', NULL, NULL, NULL),
(332, 10, 'Created appointment for levi, Room 102', '2025-11-23 02:25:39', NULL, NULL, NULL),
(333, 10, 'Created appointment for levi, Room 101', '2025-11-23 02:27:11', NULL, NULL, NULL),
(334, 10, 'Created appointment for weqw, Room 102', '2025-11-23 02:27:43', NULL, NULL, NULL),
(335, 10, 'Created appointment for bas, Room 116', '2025-11-23 02:31:18', NULL, NULL, NULL),
(336, 10, 'Created appointment for bas, Room 101', '2025-11-23 02:44:28', NULL, NULL, NULL),
(337, 10, 'Created appointment for levi, Room 108', '2025-11-23 02:45:00', NULL, NULL, NULL),
(338, 10, 'Created appointment for bas, Room 101', '2025-11-23 02:54:43', NULL, NULL, NULL),
(339, 10, 'Created appointment for levi, Room 102', '2025-11-23 02:55:23', NULL, NULL, NULL),
(340, 10, 'Created appointment for bas, Room 101', '2025-11-23 12:09:02', NULL, NULL, NULL),
(341, 10, 'Created appointment for levi, Room 102', '2025-11-23 12:09:31', NULL, NULL, NULL),
(342, 10, 'Matched session for  bas, levi, Room 121', '2025-11-23 12:11:57', 'b.reyes.520438@umindanao.edu.ph', 121, 'Session Merge'),
(343, 10, 'Created appointment for bas, Room 101', '2025-11-23 12:12:51', NULL, NULL, NULL),
(344, 10, 'Created appointment for levi, Room 102', '2025-11-23 12:13:27', NULL, NULL, NULL),
(345, 10, 'Created appointment for levi, Room 116', '2025-11-23 13:37:35', NULL, NULL, NULL),
(346, 10, 'Created appointment for levi, Room 108', '2025-11-23 13:42:42', NULL, NULL, NULL),
(347, 10, 'Created appointment for wew, Room 158', '2025-11-25 03:46:21', NULL, NULL, NULL),
(348, 10, 'Created appointment for basILIO, Room 138', '2025-11-25 03:47:41', NULL, NULL, NULL),
(349, 10, 'Created appointment for bas, Room 111', '2025-12-05 14:55:42', NULL, NULL, NULL),
(350, 10, 'Created appointment for levi, Room 102', '2025-12-05 14:56:37', NULL, NULL, NULL),
(351, 10, 'Matched session for  bas, levi, Room 122', '2025-12-05 14:57:38', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 122, 'Session Merge'),
(352, 10, 'Created appointment for bas, Room 102', '2025-12-05 14:58:23', NULL, NULL, NULL),
(353, 10, 'Created appointment for levi, Room 107', '2025-12-05 14:58:55', NULL, NULL, NULL),
(354, 10, 'Ended appointment early for bas, Room 121', '2025-12-05 15:02:32', NULL, NULL, NULL),
(355, 10, 'Updated profile picture', '2025-12-05 15:03:02', NULL, NULL, NULL),
(356, 10, 'Ended appointment early for bas, Room 122', '2025-12-05 15:03:42', NULL, NULL, NULL),
(357, 12, 'Created appointment for Joshua, Room 101', '2025-12-07 13:35:10', NULL, NULL, NULL),
(358, 13, 'Created appointment for Claudine, Room 107', '2025-12-07 13:36:45', NULL, NULL, NULL),
(359, 10, 'Matched session for  Joshua Padlan, Claudine Morales, Room 127', '2025-12-07 13:37:41', 'joshuanpadlan@gmail.com / claudinemorales@gmail.com', 127, 'Session Merge'),
(360, 13, 'Created appointment for Claudine, Room 102', '2025-12-07 13:39:12', NULL, NULL, NULL),
(361, 12, 'Created appointment for Joshua, Room 115', '2025-12-07 13:40:22', NULL, NULL, NULL),
(362, 10, 'Matched session for  Claudine Morales, Joshua Padlan, Room 121', '2025-12-07 13:42:10', 'claudinemorales@gmail.com / joshuanpadlan@gmail.com', 121, 'Session Merge'),
(363, 13, '2FA Enabled', '2025-12-08 20:07:12', NULL, NULL, NULL),
(364, 13, '2FA Enabled', '2025-12-08 20:07:49', NULL, NULL, NULL),
(365, 13, '2FA Enabled', '2025-12-08 20:12:49', NULL, NULL, NULL),
(366, 13, '2FA Disabled', '2025-12-08 20:12:50', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `canceled_sessions`
--

CREATE TABLE `canceled_sessions` (
  `id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `room` int(11) DEFAULT NULL,
  `session_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `session_type` varchar(50) DEFAULT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `canceled_reason` text DEFAULT NULL,
  `canceled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `canceled_sessions`
--

INSERT INTO `canceled_sessions` (`id`, `session_id`, `room`, `session_date`, `start_time`, `end_time`, `session_type`, `topic`, `email`, `cost`, `canceled_reason`, `canceled_at`) VALUES
(1, 27, 101, '2025-06-20', '02:01:00', '05:02:00', 'Solo', 'asdsa', 'q.jessica719@gmail.com', 300.00, 'wew', '2025-06-12 05:06:20'),
(2, 28, 101, '2025-06-21', '05:00:00', '07:00:00', 'Solo', 'bas', 'jadequilisadio@gmail.com', 200.00, 'way wawart ', '2025-06-12 05:13:53'),
(3, 32, 101, '2025-06-12', '13:00:00', '13:30:54', 'Solo', 'matthhh', 'shitzureyes13@gmail.com', 100.00, 'h', '2025-06-12 05:32:21'),
(4, 34, 102, '2025-06-12', '13:00:00', '13:45:23', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'w', '2025-06-12 05:53:08'),
(5, 35, 101, '2025-06-12', '13:00:00', '14:00:00', 'Solo', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 100.00, '2', '2025-06-12 05:53:13'),
(6, 33, 101, '2025-06-12', '14:00:00', '15:00:00', 'Solo', 'matulog', 'shitzureyes13@gmail.com', 100.00, '2', '2025-06-12 05:53:16'),
(7, 36, 101, '2025-06-12', '13:00:00', '13:55:59', 'Solo', 'matthhh', 'b.reyes.520438@umindanao.edu.ph', 400.00, 'we', '2025-06-12 06:05:58'),
(8, 37, 102, '2025-06-12', '13:00:00', '13:58:40', 'Solo', 'matulog', 'shitzureyes13@gmail.com', 400.00, 'wew', '2025-06-12 06:06:01'),
(9, 38, 103, '2025-06-12', '13:00:00', '14:02:09', 'Solo', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 400.00, 'wew', '2025-06-12 06:06:03'),
(10, 42, 101, '2025-06-13', '14:00:00', '15:00:00', 'Solo', 'wewe', 'b.reyes.520438@umindanao.edu.ph', 100.00, '2', '2025-06-12 06:32:21'),
(11, 1001, 101, '2025-06-13', '14:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 300.00, '232', '2025-06-12 06:45:56'),
(12, 1003, NULL, '2025-06-12', '14:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 300.00, '23', '2025-06-12 06:48:51'),
(13, 1005, 101, '2025-06-13', '14:00:00', '17:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 300.00, '22ewew', '2025-06-12 06:50:56'),
(14, 1006, 101, '2025-06-13', '14:00:00', '17:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 300.00, 'way money', '2025-06-12 06:53:49'),
(15, 1008, 101, '2025-06-12', '14:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 300.00, '232', '2025-06-12 06:58:42'),
(16, 1007, 101, '2025-06-13', '14:00:00', '17:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 300.00, '232', '2025-06-12 06:58:44'),
(17, 1010, 101, '2025-06-13', '00:00:00', '01:00:00', 'Solo', 'matulog', 'shitzu301@gmail.com', 100.00, '232', '2025-06-12 16:49:04'),
(18, 1011, 101, '2025-06-13', '01:00:00', '01:30:00', 'Solo', 'bas', 'shitzu301@gmail.com', 60.00, 'weww', '2025-06-12 16:54:19'),
(19, 1009, 101, '2025-06-13', '02:00:00', '04:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wewe', '2025-06-12 17:07:37'),
(20, 1015, 101, '2025-06-13', '00:00:00', '02:00:00', 'Solo', 'NOW', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-06-12 17:11:21'),
(21, 1016, 101, '2025-06-13', '00:00:00', '02:00:00', 'Solo', 'NOW', 'shitzureyes13@gmail.com', 200.00, 'WE', '2025-06-12 17:14:35'),
(22, 1017, 101, '2025-06-13', '00:00:00', '02:00:00', 'Solo', 'bembangan', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-06-12 17:19:01'),
(23, 1018, 101, '2025-06-13', '00:00:00', '02:00:00', 'Solo', 'now', 'q.jessica719@gmail.com', 200.00, 'wewe', '2025-06-12 17:23:08'),
(24, 1019, 101, '2025-06-13', '00:00:00', '02:00:00', 'Solo', 'now', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-12 17:24:41'),
(25, 1023, 101, '2025-06-13', '01:01:00', '02:30:00', 'Solo', 'self love', 'shitzureyes13@gmail.com', 100.00, 'wew', '2025-06-12 17:32:25'),
(26, 1024, 101, '2025-06-13', '01:00:00', '02:00:00', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-06-12 17:34:26'),
(27, 1025, 101, '2025-06-13', '01:00:00', '02:00:00', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'qwq', '2025-06-13 01:14:00'),
(28, 1033, 101, '2025-06-14', '17:00:00', '19:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-13 01:56:36'),
(29, 1031, 101, '2025-06-14', '17:00:00', '19:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-13 01:56:39'),
(30, 1032, 101, '2025-06-14', '17:00:00', '19:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-13 01:56:41'),
(31, 1038, 101, '2025-06-13', '10:00:00', '11:30:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 160.00, 'wew', '2025-06-13 02:41:39'),
(32, 1, 101, '2025-06-11', '13:00:00', '15:00:00', 'Solo', 'math', 'shitzureyes13@gmail.com', 200.00, 'katuogn ko', '2025-06-13 03:21:41'),
(33, 1045, 101, '2025-06-26', '10:00:00', '11:30:00', 'Solo', 'matthhh', 'b.reyes.520438@umindanao.edu.ph', 160.00, 'wew', '2025-06-13 03:22:11'),
(34, 7, 102, '2025-06-11', '14:02:00', '14:50:00', 'Solo', 'bas', 'shitzureyes13@gmail.com', 60.00, 'wew', '2025-06-13 03:22:14'),
(35, 3, 101, '2025-06-11', '15:00:00', '15:21:55', 'Solo', 'math', 'shitzureyes13@gmail.com', 200.00, 'ew', '2025-06-13 03:22:16'),
(36, 4, 102, '2025-06-11', '15:00:00', '15:21:33', 'Solo', 'math', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-13 03:22:18'),
(37, 5, 101, '2025-06-11', '15:00:00', '15:25:36', 'Solo', 'matthhh', 'shitzureyes13@gmail.com', 100.00, 'wew', '2025-06-13 03:22:20'),
(38, 6, 101, '2025-06-11', '15:00:00', '15:27:50', 'Solo', 'bas', 'shitzureyes13@gmail.com', 100.00, 'wew', '2025-06-13 03:22:21'),
(39, 8, 101, '2025-06-11', '15:20:00', '15:34:19', 'Solo', 'math', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-13 03:22:24'),
(40, 10, 102, '2025-06-12', '02:00:00', '02:20:54', 'Solo', 'self love', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-13 03:22:26'),
(41, 9, 101, '2025-06-12', '02:13:00', '02:20:51', 'Solo', 'basss', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-13 03:22:29'),
(42, 1050, 101, '2025-06-15', '14:00:00', '19:00:00', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 500.00, 'wew', '2025-06-13 03:22:31'),
(43, 1039, 101, '2025-06-13', '14:00:00', '17:00:00', 'Solo', 'bas', 'wqewqqw@gmai1.com', 300.00, 'waa uy', '2025-06-13 03:42:23'),
(44, 1056, 101, '2025-06-13', '13:00:00', '14:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 100.00, 'wew', '2025-06-13 03:54:18'),
(45, 1058, 101, '2025-06-13', '14:00:00', '16:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'libang', '2025-06-13 04:14:54'),
(46, 1060, 102, '2025-06-14', '10:00:00', '11:00:00', 'Solo', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'libang', '2025-06-13 04:14:57'),
(47, 1057, 101, '2025-06-18', '14:00:00', '16:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'libang', '2025-06-13 04:14:59'),
(48, 1059, 101, '2025-06-19', '14:00:00', '16:00:00', 'Solo', 'bembangan', 'jadequilisadio@gmail.com', 200.00, 'libang', '2025-06-13 04:15:01'),
(49, 1062, 101, '2025-08-21', '14:00:00', '17:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 300.00, 'libang', '2025-06-13 04:15:05'),
(50, 1068, 101, '2025-06-20', '14:00:00', '16:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'way kwarta', '2025-06-13 04:58:26'),
(51, 1071, 101, '2025-06-14', '17:00:00', '21:00:00', 'Solo', 'matulog', 'shitzureyes13@gmail.com', 400.00, 'www', '2025-06-13 05:13:28'),
(52, 1064, 101, '2025-06-28', '14:00:00', '15:00:00', 'Solo', 'self love', 'jadequilisadio@gmail.com', 100.00, 'wq', '2025-06-13 05:13:31'),
(53, 1074, 101, '2025-06-15', '14:00:00', '14:40:00', 'Solo', 'self love', 'jadequilisadio@gmail.com', 60.00, 'ww', '2025-06-15 05:13:11'),
(54, 1075, 102, '2025-06-15', '14:00:00', '17:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 300.00, 'wew', '2025-06-15 05:13:13'),
(55, 1076, 102, '2025-06-15', '14:00:00', '17:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 300.00, 'wew', '2025-06-15 05:13:15'),
(56, 1077, 102, '2025-06-15', '14:00:00', '17:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 300.00, 'wew', '2025-06-15 05:13:18'),
(57, 1078, 102, '2025-06-15', '14:00:00', '17:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 300.00, 'wew', '2025-06-15 05:13:20'),
(58, 1079, 102, '2025-06-15', '14:00:00', '17:00:00', 'Solo', 'matulog', 'jadequilisadio@gmail.com', 300.00, 'wew', '2025-06-15 05:13:23'),
(59, 1080, 101, '2025-06-15', '16:00:00', '18:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-15 05:13:25'),
(60, 1085, 101, '2025-06-15', '16:00:00', '18:00:00', 'Solo', 'solo', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'ewew', '2025-06-15 05:51:21'),
(61, 1092, 101, '2025-06-15', '16:00:00', '16:40:00', 'Solo', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 60.00, 'wew', '2025-06-15 06:05:18'),
(62, 1104, 104, '2025-06-19', '00:00:00', '01:00:00', 'Partner', 'chissmis', 'b.reyes.520438@umindanao.edu.ph', 140.00, 'way kwarrtaa', '2025-06-18 11:04:18'),
(63, 1121, 104, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'shitzureyes13@gmail.com', 400.00, 'wew', '2025-06-19 00:45:29'),
(64, 104, NULL, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'ere', '2025-06-19 00:52:23'),
(65, 1124, 105, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'ere', '2025-06-19 00:52:31'),
(66, 1125, 101, '2025-06-19', '10:00:00', '12:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-19 01:21:53'),
(67, 1126, 102, '2025-06-19', '10:00:00', '12:00:00', 'Solo', 'math', 'q.jessica719@gmail.com', 200.00, 'wew', '2025-06-19 01:21:56'),
(68, 1127, 104, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'wew', '2025-06-19 01:21:59'),
(69, 1128, 105, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'wwew', '2025-06-19 01:22:03'),
(70, 1129, 106, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 280.00, 'wew', '2025-06-19 01:22:05'),
(71, 1130, 107, '2025-06-19', '10:00:00', '12:00:00', 'Collab', 'math', 'b.reyes.520438@umindanao.edu.ph / b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 400.00, 'wew', '2025-06-19 01:22:08'),
(72, 105, NULL, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'jadequilisadio@gmail.com / shitzureyes13@gmail.com', 280.00, 'wew', '2025-06-19 01:25:29'),
(73, 1133, 104, '2025-06-19', '10:00:00', '12:00:00', 'Partner', 'math', 'jadequilisadio@gmail.com / shitzureyes13@gmail.com', 280.00, 'wew', '2025-06-19 01:41:34'),
(74, 104, NULL, '2025-06-19', '11:00:00', '12:00:00', 'Partner', 'math / bembangan', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 80.00, 'wew', '2025-06-19 01:45:23'),
(75, 1138, 105, '2025-06-19', '11:00:00', '12:00:00', 'Partner', 'math / matulog', 'b.reyes.520438@umindanao.edu.ph', 80.00, 'WEW', '2025-06-19 02:02:30'),
(76, 1146, 105, '2025-06-20', '10:00:00', '12:00:00', 'Partner', 'Discrete mathematics, Algebra, Equations / algebra, matematika, equations', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 280.00, 'wew', '2025-06-19 03:02:42'),
(77, 1153, 108, '2025-06-20', '10:00:00', '12:00:00', 'Partner', 'math', 'sadie.btch719@gmail.com / b.reyes.520438@umindanao.edu.ph / b.reyes.520438@umindanao.edu.ph', 280.00, 'ewew', '2025-06-19 04:11:12'),
(78, 1158, 108, '2025-06-20', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com / q.jessica719@gmail.com', 280.00, 'wewew', '2025-06-19 04:17:16'),
(79, 1161, 108, '2025-06-20', '10:00:00', '12:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'wew', '2025-06-19 04:22:28'),
(80, 1174, 107, '2025-06-20', '10:00:00', '12:00:00', 'Partner', 'math / self love', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com / b.reyes.520438@umindanao.edu.ph', 280.00, 'wew', '2025-06-19 05:05:39'),
(81, 1164, 108, '2025-06-20', '10:00:00', '12:00:00', 'Collab', 'math', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 400.00, 'wew', '2025-06-19 05:05:42'),
(82, 1178, 107, '2025-06-20', '14:00:00', '17:00:00', 'Collab', 'matulog', 'shitzureyes13@gmail.com', 600.00, 'tama na', '2025-06-19 10:21:42'),
(83, 1177, 105, '2025-06-20', '14:20:00', '16:20:00', 'Partner', 'bas', 'jadequilisadio@gmail.com', 280.00, 'wew', '2025-06-19 10:21:56'),
(84, 1181, 105, '2025-06-20', '14:00:00', '16:00:00', 'Partner', 'math / mathematicssss', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'no moeny po kami', '2025-06-19 11:20:08'),
(85, 1182, 101, '2025-06-21', '14:30:00', '16:30:00', 'Solo', 'bembangan', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-06-19 11:22:27'),
(86, 1183, 101, '2025-06-20', '20:00:00', '22:00:00', 'Solo', 'self love', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-19 11:29:04'),
(87, 1184, 101, '2025-06-20', '14:00:00', '17:00:00', 'Solo', 'matthhh', 'shitzu301@gmail.com', 300.00, 'ww', '2025-06-19 11:39:58'),
(88, 1185, 102, '2025-06-19', '20:00:00', '22:00:00', 'Solo', 'matthhh', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-06-19 11:44:42'),
(89, 1186, 101, '2025-06-20', '12:00:00', '13:00:00', 'Solo', 'bembangan', 'jadequilisadio@gmail.com', 100.00, 'wew', '2025-06-19 11:52:38'),
(90, 1187, 101, '2025-06-20', '13:00:00', '15:00:00', 'Solo', 'matulog', 'shitzureyes13@gmail.com', 200.00, 'www', '2025-06-19 11:55:41'),
(91, 1188, 101, '2025-06-20', '15:00:00', '17:00:00', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wat', '2025-06-19 12:34:54'),
(92, 1189, 101, '2025-06-20', '15:00:00', '17:00:00', 'Solo', 'matulog', 'shitzureyes13@gmail.com', 200.00, 'eww', '2025-06-19 12:39:02'),
(93, 1190, 101, '2025-06-19', '21:50:00', '22:50:00', 'Solo', 'bembangan', 'shitzureyes13@gmail.com', 100.00, 'wewew', '2025-06-19 12:46:23'),
(94, 1193, 104, '2025-06-20', '14:00:00', '15:00:00', 'Partner', 'matthhh / math', 'shitzu301@gmail.com / b.reyes.520438@umindanao.edu.ph', 80.00, 'wew', '2025-06-19 13:05:15'),
(95, 1194, 105, '2025-06-20', '14:00:00', '15:00:00', 'Partner', 'self love', 'b.reyes.520438@umindanao.edu.ph', 140.00, 'wew', '2025-06-19 13:05:19'),
(96, 1195, 106, '2025-06-20', '14:00:00', '15:00:00', 'Partner', 'self love', 'jadequilisadio@gmail.com', 140.00, 'wew', '2025-06-19 13:05:22'),
(97, 1196, 101, '2025-06-20', '13:00:00', '14:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'w', '2025-06-19 13:45:20'),
(98, 1199, 104, '2025-06-20', '13:00:00', '14:00:00', 'Partner', 'bembangan / matulog', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 80.00, 'w', '2025-06-19 13:45:24'),
(99, 1204, 107, '2025-06-20', '13:00:00', '14:00:00', 'Partner', 'bembangan', 'shitzureyes13@gmail.com / jadequilisadio@gmail.com / b.reyes.520438@umindanao.edu.ph', 140.00, 'wew', '2025-06-19 14:22:57'),
(100, 1207, 108, '2025-06-20', '13:00:00', '14:00:00', 'Partner', 'bas', 'jadequilisadio@gmail.com / b.reyes.520438@umindanao.edu.ph', 140.00, 'we', '2025-06-19 14:35:13'),
(101, 1212, 108, '2025-06-20', '13:00:00', '14:00:00', 'Collab', 'self love', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com / shitzureyes13@gmail.com', 200.00, 'tama na', '2025-06-20 00:36:12'),
(102, 1218, 105, '2025-06-20', '13:00:00', '14:00:00', 'Partner', 'self love', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 140.00, 'wew', '2025-06-20 00:36:27'),
(103, 1215, 107, '2025-06-20', '17:00:00', '19:00:00', 'Collab', 'qwe / matulog', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 400.00, 'wew', '2025-06-20 00:36:34'),
(104, 1222, 108, '2025-06-20', '13:00:00', '15:00:00', 'Collab', 'bas', 'shitzureyes13@gmail.com', 400.00, 'test', '2025-06-20 00:50:19'),
(105, 1221, 107, '2025-06-20', '13:00:00', '15:00:00', 'Collab', 'math', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 400.00, 'test ', '2025-06-20 00:50:26'),
(106, 1225, 107, '2025-06-20', '13:00:00', '15:00:00', 'Collab', 'math', 'shitzureyes13@gmail.com / jadequilisadio@gmail.com', 400.00, 'way kearta', '2025-06-20 02:45:12'),
(107, 1228, 104, '2025-06-20', '13:00:00', '15:00:00', 'Partner', 'self love', 'shitzu301@gmail.com / b.reyes.520438@umindanao.edu.ph', 280.00, 'way money', '2025-06-20 02:45:18'),
(108, 1306, 101, '2025-06-25', '15:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-06-25 05:48:06'),
(109, 1308, 101, '2025-07-03', '00:54:00', '02:00:00', 'Solo', 'test', 'jadequilisadio@gmail.com', 100.00, 'wew', '2025-07-02 15:25:09'),
(110, 1309, 102, '2025-07-03', '00:54:00', '02:00:00', 'Solo', 'test', 'shitzureyes13@gmail.com', 100.00, 'wew', '2025-07-02 15:25:12'),
(111, 1310, 101, '2025-07-03', '11:40:00', '16:00:00', 'Solo', 'self love', 'b.reyes.520438@umindanao.edu.ph', 400.00, 'wew', '2025-07-02 15:25:13'),
(112, 1336, 121, '2025-07-19', '22:00:00', '23:00:00', 'Partner', 'math', '', 140.00, 'wew', '2025-07-19 13:11:33'),
(113, 1341, 121, '2025-07-19', '22:00:00', '23:00:00', 'Partner', 'math', '', 140.00, 'wew', '2025-07-19 13:16:37'),
(114, 1345, 101, '2025-07-29', '04:00:00', '06:00:00', 'Solo', 'wew', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-07-28 18:37:23'),
(115, 1346, 102, '2025-07-29', '04:00:00', '06:01:00', 'Solo', 'wew', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-07-28 18:37:25'),
(116, 1361, 121, '2025-09-24', '13:55:00', '14:55:00', 'Partner', 'math', '', 140.00, 'wew', '2025-09-24 05:16:56'),
(117, 1365, 122, '2025-09-24', '14:00:00', '15:00:00', 'Partner', 'wew', 'Array', 140.00, 'wew', '2025-09-24 05:17:04'),
(118, 1368, 123, '2025-09-24', '14:00:00', '15:00:00', 'Partner', 'math', '[null]', 140.00, 'wew', '2025-09-24 05:17:11'),
(119, 1373, 112, '2025-09-24', '14:00:00', '15:00:00', 'Solo', 'bas', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-09-24 05:21:37'),
(120, 1375, 121, '2025-09-24', '14:00:00', '15:00:00', 'Partner', 'math', '', 140.00, 'wew', '2025-09-24 05:21:43'),
(121, 1371, 124, '2025-09-24', '17:00:00', '19:00:00', 'Partner', 'bas', '', 280.00, 'wew', '2025-09-24 05:21:49'),
(122, 1385, 121, '2025-11-04', '15:00:00', '17:00:00', 'Partner', 'math', '', 280.00, 'wew', '2025-11-04 05:00:04'),
(123, 1394, 121, '2025-11-11', '05:00:00', '07:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph', 280.00, 'wew', '2025-11-10 19:35:27'),
(124, 1397, 122, '2025-11-11', '05:00:00', '06:00:00', 'Partner', 'bas', 'shitzu301@gmail.com', 140.00, 'wew', '2025-11-10 19:35:29'),
(125, 1400, 121, '2025-11-11', '05:00:00', '08:00:00', 'Partner', 'self love', 'b.reyes.520438@umindanao.edu.ph', 420.00, 'wew', '2025-11-10 19:38:33'),
(126, 1403, 122, '2025-11-11', '05:00:00', '08:00:00', 'Partner', 'math', 'jadequilisadio@gmail.com', 420.00, 'wew', '2025-11-10 19:38:35'),
(127, 1418, 101, '2025-11-17', '15:00:00', '16:00:00', 'Solo', 'self love', 'jadequilisadio@gmail.com', 100.00, 'wew', '2025-11-16 19:43:46'),
(128, 1419, 101, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-11-16 19:47:24'),
(129, 1420, 113, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-11-16 19:50:27'),
(130, 1421, 109, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-11-16 20:04:41'),
(131, 1422, 101, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-11-16 20:17:57'),
(132, 1423, 114, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 200.00, 'wew', '2025-11-16 20:21:13'),
(133, 1424, 104, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'bembangan', 'shitzureyes13@gmail.com', 200.00, 'wew', '2025-11-16 20:26:14'),
(134, 1426, 113, '2025-11-17', '14:00:00', '14:30:00', 'Solo', 'bembangan', 'shitzureyes13@gmail.com', 60.00, 'wew', '2025-11-16 20:39:41'),
(135, 1427, 115, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'math', 'q.jessica719@gmail.com', 200.00, 'wew', '2025-11-16 20:39:46'),
(136, 1429, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'math', 'jadequilisadio@gmail.com / q.jessica719@gmail.com', 280.00, 'wew', '2025-11-16 20:39:53'),
(137, 1432, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph', 280.00, 'wew', '2025-11-16 20:46:31'),
(138, 1435, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / sadie.btch719@gmail.com', 280.00, 'wew', '2025-11-16 21:23:59'),
(139, 1438, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph', 280.00, 'wew', '2025-11-16 21:27:10'),
(140, 1441, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / shitzu321@gmail.com', 280.00, 'wew', '2025-11-16 21:31:23'),
(141, 1444, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'q.jessica719@gmail.com / b.reyes.520438@umindanao.edu.ph', 280.00, 'wew', '2025-11-16 21:34:49'),
(142, 1447, 121, '2025-11-17', '14:00:00', '17:00:00', 'Partner', 'math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 420.00, 'wew', '2025-11-16 21:47:12'),
(143, 1450, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 280.00, 'wew', '2025-11-16 21:53:38'),
(144, 1453, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 280.00, 'wew', '2025-11-16 22:03:50'),
(145, 1456, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / sadie.btch719@gmail.com', 280.00, 'WEW', '2025-11-16 22:11:19'),
(146, 1460, 111, '2025-11-17', '14:00:00', '22:00:00', 'Solo', 'wew', 'b.reyes.520438@umindanao.edu.ph', 800.00, 'wew', '2025-11-16 22:14:34'),
(147, 1459, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'wew', '2025-11-16 22:14:40'),
(148, 1461, 118, '2025-11-17', '15:00:00', '22:01:00', 'Solo', 'wew', 'b.reyes.520438@umindanao.edu.ph', 700.00, 'wew', '2025-11-16 22:14:43'),
(149, 1462, 108, '2025-11-17', '15:00:00', '19:00:00', 'Solo', 'wew', 'b.reyes.520438@umindanao.edu.ph', 400.00, 'wew', '2025-11-16 22:14:45'),
(150, 1465, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'wew', '2025-11-16 22:21:12'),
(151, 1468, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'wew\r\n', '2025-11-16 22:26:06'),
(152, 1470, 108, '2025-11-17', '15:00:00', '18:00:00', 'Solo', 'wew', 'b.reyes.520438@umindanao.edu.ph', 300.00, 'wew', '2025-11-16 22:41:30'),
(153, 1472, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph', 280.00, 'wwe', '2025-11-16 22:41:32'),
(154, 1480, NULL, '2025-11-17', '15:00:00', '17:00:00', 'Solo', 'wew', 'jadequilisadio@gmail.com', 200.00, 'wew', '2025-11-16 22:50:00'),
(155, 1479, 141, '2025-11-17', '15:00:00', '17:00:00', 'Collab', 'wew', 'jadequilisadio@gmail.com', 400.00, 'wew', '2025-11-16 22:50:10'),
(156, 1475, 121, '2025-11-17', '15:00:00', '17:00:00', 'Partner', 'wew', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 280.00, 'wew', '2025-11-16 22:50:12'),
(157, 1490, 102, '2025-11-22', '17:00:00', '18:00:00', 'Solo', 'bembangan', 'shitzureyes13@gmail.com', 100.00, 'ta', '2025-11-22 06:33:19'),
(158, 1499, 107, '2025-11-22', '17:00:00', '18:00:00', 'Solo', 'qqw', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-11-22 06:49:29'),
(159, 1498, 102, '2025-11-22', '17:00:00', '18:00:00', 'Solo', 'qqw', 'jadequilisadio@gmail.com', 100.00, 'wew', '2025-11-22 06:49:34'),
(160, 1497, 101, '2025-11-22', '17:00:00', '18:00:00', 'Solo', 'qqq', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-11-22 06:50:07'),
(161, 1496, 121, '2025-11-22', '17:00:00', '18:00:00', 'Partner', 'qqq', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'wew', '2025-11-22 06:50:11'),
(162, 1493, 104, '2025-11-22', '17:00:00', '18:00:00', 'Partner', 'qqq / www', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 140.00, 'wewe', '2025-11-22 06:50:16'),
(163, 1503, 101, '2025-11-23', '05:00:00', '06:00:00', 'Solo', 'mathematics', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-11-22 18:26:44'),
(164, 1504, 102, '2025-11-23', '05:00:00', '06:00:00', 'Solo', 'mathematics', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wewe', '2025-11-22 18:26:46'),
(165, 1506, 102, '2025-11-23', '05:00:00', '06:00:00', 'Solo', 'mathematics', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-11-22 18:30:29'),
(166, 1508, 121, '2025-11-23', '05:00:00', '06:00:00', 'Partner', 'mathematics', '', 140.00, 'wew', '2025-11-22 18:53:41'),
(167, 1511, 122, '2025-11-23', '05:00:00', '06:00:00', 'Partner', 'solve math problems + study mathematics', '', 140.00, 'wew', '2025-11-22 18:53:46'),
(168, 1517, 121, '2025-11-23', '13:00:00', '14:00:00', 'Partner', 'math / science', 'b.reyes.520438@umindanao.edu.ph', 140.00, 'wew', '2025-11-23 04:12:03'),
(169, 1521, 116, '2025-11-23', '14:00:00', '15:00:00', 'Solo', 'math', 'b.reyes.520438@umindanao.edu.ph', 100.00, 'wew', '2025-11-23 05:42:24'),
(170, 1533, 127, '2025-12-07', '14:00:00', '15:00:00', 'Partner', 'Computer Science: Programming (Python, Java, C++)', 'joshuanpadlan@gmail.com / claudinemorales@gmail.com', 140.00, 'quit', '2025-12-07 05:38:24');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `otp`, `is_used`, `created_at`, `expires_at`) VALUES
(11, 11, '575817', 0, '2025-06-20 02:52:19', '2025-06-20 05:02:19');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `screenshot_file` varchar(255) DEFAULT NULL,
  `card_last4` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `session_id`, `payment_method`, `amount`, `status`, `created_at`, `screenshot_file`, `card_last4`) VALUES
(50, 1484, 'Cash', 100, 'Paid', '2025-11-16 23:00:39', NULL, NULL),
(51, 1485, 'Cash', 100, 'Paid', '2025-11-16 23:12:52', NULL, NULL),
(52, 1486, 'Cash', 100, 'Paid', '2025-11-20 05:28:06', NULL, NULL),
(53, 1487, 'Cash', 100, 'Paid', '2025-11-20 06:19:16', NULL, NULL),
(54, 1488, 'Cash', 360, 'Paid', '2025-11-20 06:29:27', NULL, NULL),
(55, 1489, 'Cash', 400, 'Paid', '2025-11-22 06:29:57', NULL, NULL),
(64, 1500, 'Cash', 100, 'Paid', '2025-11-22 06:50:49', NULL, NULL),
(65, 1501, 'Cash', 100, 'Paid', '2025-11-22 06:51:19', NULL, NULL),
(66, 1502, 'Cash', 100, 'Paid', '2025-11-22 06:54:05', NULL, NULL),
(81, 1522, 'Cash', 100, 'Paid', '2025-11-23 05:42:42', NULL, NULL),
(82, 1523, 'Cash', 1200, 'Paid', '2025-11-24 19:46:21', NULL, NULL),
(83, 1524, 'Cash', 1120, 'Paid', '2025-11-24 19:47:41', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `total_users` int(11) NOT NULL DEFAULT 0,
  `personal_sessions` int(11) NOT NULL DEFAULT 0,
  `partner_sessions` int(11) NOT NULL DEFAULT 0,
  `collab_sessions` int(11) NOT NULL DEFAULT 0,
  `matching_sessions` int(11) NOT NULL DEFAULT 0,
  `weekly_sales` int(11) NOT NULL DEFAULT 0,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `total_users`, `personal_sessions`, `partner_sessions`, `collab_sessions`, `matching_sessions`, `weekly_sales`, `generated_at`) VALUES
(38, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:38:48'),
(39, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:38:53'),
(40, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:38:54'),
(41, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:39:55'),
(42, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:40:00'),
(43, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:40:05'),
(44, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:40:53'),
(45, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:40:53'),
(46, 2, 81, 4, 0, 0, 2120, '2025-11-23 06:40:57'),
(54, 2, 81, 4, 0, 0, 2120, '2025-11-23 07:24:31'),
(55, 2, 81, 4, 0, 0, 2120, '2025-11-23 07:30:56'),
(56, 2, 81, 4, 0, 0, 2120, '2025-11-23 07:30:56'),
(57, 2, 81, 0, 0, 0, 0, '2025-11-23 16:54:14'),
(58, 2, 81, 0, 0, 0, 0, '2025-11-24 17:31:33'),
(59, 2, 81, 0, 0, 0, 0, '2025-11-24 17:37:02'),
(60, 2, 81, 0, 0, 0, 0, '2025-11-24 17:37:22'),
(61, 2, 81, 0, 0, 0, 0, '2025-11-24 17:37:24'),
(62, 2, 81, 0, 0, 0, 0, '2025-11-24 17:38:03'),
(63, 2, 81, 0, 0, 0, 0, '2025-11-24 17:38:55'),
(64, 2, 81, 0, 0, 0, 0, '2025-11-24 17:40:01'),
(65, 2, 0, 0, 0, 0, 0, '2025-11-24 17:45:55'),
(66, 2, 0, 0, 0, 0, 0, '2025-11-24 19:42:09'),
(67, 2, 0, 2, 0, 0, 280, '2025-12-05 07:04:49');

-- --------------------------------------------------------

--
-- Table structure for table `room_sessions`
--

CREATE TABLE `room_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` varchar(50) NOT NULL,
  `start_time` datetime DEFAULT current_timestamp(),
  `end_time` datetime DEFAULT NULL,
  `status` enum('active','ended') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `room_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `session_type` enum('Solo','Partner','Collab') NOT NULL,
  `participants` text NOT NULL,
  `topic` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `study_goal` text NOT NULL,
  `room` int(50) DEFAULT NULL,
  `cost` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `session_status` enum('Scheduled','Ongoing','Ended Early','Ended') DEFAULT 'Scheduled',
  `wants_partnered` tinyint(1) DEFAULT 0,
  `wants_collaboration` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`room_id`, `session_date`, `start_time`, `end_time`, `session_type`, `participants`, `topic`, `email`, `study_goal`, `room`, `cost`, `created_at`, `session_status`, `wants_partnered`, `wants_collaboration`) VALUES
(39, '2025-06-12', '13:00:00', '14:06:48', 'Solo', '[\"weqw\"]', 'matthhh', 'shitzureyes13@gmail.com', '23', 101, 400, '2025-06-12 06:06:27', 'Ended', 0, 0),
(41, '2025-06-12', '14:00:00', '14:24:52', 'Solo', '[\"bas\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-06-12 06:21:47', 'Ended', 0, 0),
(44, '2025-06-12', '14:00:00', '14:41:20', 'Solo', '[\"e\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 300, '2025-06-12 06:32:42', 'Ended', 0, 0),
(1000, '2025-06-12', '14:00:00', '14:46:02', 'Solo', '[\"weqw\"]', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 300, '2025-06-12 06:41:45', 'Ended', 0, 0),
(1002, '2025-06-12', '14:00:00', '14:48:08', 'Solo', '[\"e\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-06-12 06:46:41', 'Ended', 0, 0),
(1004, '2025-06-12', '14:00:00', '14:51:16', 'Solo', '[\"bas\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', '2323', 101, 300, '2025-06-12 06:49:40', 'Ended', 0, 0),
(1013, '2025-06-13', '00:00:00', '01:08:06', 'Solo', '[\"e\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'we', 101, 160, '2025-06-12 17:05:04', 'Ended', 0, 0),
(1028, '2025-06-13', '09:00:00', '09:25:14', 'Solo', '[\"levi\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-06-13 01:19:31', 'Ended', 0, 0),
(1035, '2025-06-13', '08:00:00', '10:03:38', 'Solo', '[\"bas\"]', 'matulog', 'b.reyes.520438@umindanao.edu.ph', 'wwew', 102, 300, '2025-06-13 01:58:25', 'Ended', 0, 0),
(1036, '2025-06-13', '09:00:00', '10:04:57', 'Solo', '[\"bas\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'learn', 103, 200, '2025-06-13 02:04:49', 'Ended', 0, 0),
(1040, '2025-06-13', '09:00:00', '10:51:03', 'Solo', '[\"we\"]', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 'malingaw', 101, 200, '2025-06-13 02:43:26', 'Ended', 0, 0),
(1043, '2025-06-13', '10:00:00', '11:09:44', 'Solo', '[\"eewe\"]', 'matulog', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 160, '2025-06-13 02:57:28', 'Ended', 0, 0),
(1044, '2025-06-13', '10:00:00', '11:17:13', 'Solo', '[\"e\"]', 'math', 'jadequilisadio@gmail.com', 'learn', 101, 160, '2025-06-13 03:10:12', 'Ended', 0, 0),
(1048, '2025-06-13', '11:00:00', '11:21:30', 'Solo', '[\"e\"]', 'self love', 'jadequilisadio@gmail.com', 'learn', 102, 60, '2025-06-13 03:16:27', 'Ended', 0, 0),
(1049, '2025-06-13', '11:00:00', '11:21:28', 'Solo', '[\"wew\"]', 'bas', 'jadequilisadio@gmail.com', 'learn', 101, 60, '2025-06-13 03:18:20', 'Ended', 0, 0),
(1051, '2025-06-13', '11:00:00', '11:43:43', 'Solo', '[\"basILIO POGI\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 60, '2025-06-13 03:23:03', 'Ended', 0, 0),
(1052, '2025-06-13', '11:25:00', '11:52:05', 'Solo', '[\"bas\"]', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 'learn', 102, 60, '2025-06-13 03:23:51', 'Ended', 0, 0),
(1053, '2025-06-13', '11:42:00', '11:52:02', 'Solo', '[\"bas\"]', 'self love', 'jadequilisadio@gmail.com', 'malingaw', 103, 0, '2025-06-13 03:40:23', 'Ended', 0, 0),
(1054, '2025-06-13', '11:00:00', '11:46:00', 'Partner', '[\"wew\",\"wew\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', 104, 80, '2025-06-13 03:44:36', 'Ended', 0, 0),
(1055, '2025-06-13', '11:00:00', '11:53:00', 'Partner', '[\"weqw\",\"reyes\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'wew', 105, 80, '2025-06-13 03:51:32', 'Ended', 0, 0),
(1063, '2025-06-13', '12:00:00', '12:26:28', 'Solo', '[\"bas\"]', 'self love', 'shitzureyes13@gmail.com', 'wew', 101, 160, '2025-06-13 04:25:22', 'Ended', 0, 0),
(1065, '2025-06-13', '12:29:00', '12:30:00', 'Solo', '[\"e\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 0, '2025-06-13 04:28:36', 'Ended', 0, 0),
(1066, '2025-06-13', '12:20:00', '12:45:50', 'Solo', '[\"basilio\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 200, '2025-06-13 04:45:30', 'Ended', 0, 0),
(1067, '2025-06-13', '12:20:00', '12:53:12', 'Solo', '[\"basILIO POGI\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 260, '2025-06-13 04:52:57', 'Ended', 0, 0),
(1069, '2025-06-13', '12:30:00', '12:57:58', 'Solo', '[\"bas\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 160, '2025-06-13 04:57:22', 'Ended', 0, 0),
(1070, '2025-06-13', '07:00:00', '17:03:00', 'Solo', '[\"bas\"]', 'self love', 'jadequilisadio@gmail.com', 'malingaw', 101, 1000, '2025-06-13 05:08:37', 'Ended', 0, 0),
(1072, '2025-06-14', '12:00:00', '17:00:00', 'Solo', '[\"levi\"]', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 500, '2025-06-14 04:12:07', 'Ended', 0, 0),
(1073, '2025-06-14', '19:00:00', '21:00:00', 'Solo', '[\"e\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'malingaw', 101, 200, '2025-06-14 04:14:20', 'Ended', 0, 0),
(1081, '2025-06-15', '12:55:00', '13:04:54', 'Solo', '[\"levi\"]', 'bas', 'jadequilisadio@gmail.com', 'wew', 103, 200, '2025-06-15 05:03:57', 'Ended', 0, 0),
(1082, '2025-06-15', '12:55:00', '13:04:54', 'Solo', '[\"levi\"]', 'bas', 'jadequilisadio@gmail.com', 'wew', 103, 200, '2025-06-15 05:04:12', 'Ended', 0, 0),
(1083, '2025-06-15', '12:55:00', '13:04:54', 'Solo', '[\"levi\"]', 'bas', 'jadequilisadio@gmail.com', 'wew', 103, 200, '2025-06-15 05:04:26', 'Ended', 0, 0),
(1084, '2025-06-15', '12:40:00', '13:33:46', 'Solo', '[\"basilio\"]', 'self love', 'jadequilisadio@gmail.com', 'learn', 101, 100, '2025-06-15 05:06:13', 'Ended', 0, 0),
(1086, '2025-06-15', '12:40:00', '13:48:43', 'Partner', '[\"basilio\",\"levi\"]', 'bas', 'q.jessica719@gmail.com', 'malingaw', 104, 140, '2025-06-15 05:18:45', 'Ended', 0, 0),
(1087, '2025-06-15', '12:50:00', '13:50:03', 'Solo', '[\"qwerty\"]', 'bas', 'jadequilisadio@gmail.com', 'wew', 101, 100, '2025-06-15 05:49:48', 'Ended', 0, 0),
(1088, '2025-06-15', '12:40:00', '13:52:13', 'Solo', '[\"basILIO POGI\"]', 'bas', 'jadequilisadio@gmail.com', 'wew', 101, 100, '2025-06-15 05:51:52', 'Ended', 0, 0),
(1089, '2025-06-15', '12:30:00', '13:57:55', 'Solo', '[\"ASD\"]', 'self love', 'jadequilisadio@gmail.com', 'WEW', 101, 360, '2025-06-15 05:56:25', 'Ended', 0, 0),
(1090, '2025-06-15', '12:40:00', '13:00:00', 'Solo', '[\"levi\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 0, '2025-06-15 06:01:44', 'Ended', 0, 0),
(1091, '2025-06-15', '12:40:00', '14:02:39', 'Solo', '[\"levi\"]', 'matthhh', 'jadequilisadio@gmail.com', 'wew', 101, 200, '2025-06-15 06:02:22', 'Ended', 0, 0),
(1093, '2025-06-15', '13:00:00', '14:05:56', 'Solo', '[\"bas\"]', 'bembangan', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 300, '2025-06-15 06:05:46', 'Ended', 0, 0),
(1094, '2025-06-15', '12:30:00', '14:07:31', 'Solo', '[\"levi\"]', 'bembangan', 'shitzureyes13@gmail.com', 'wew', 103, 260, '2025-06-15 06:07:20', 'Ended', 0, 0),
(1095, '2025-06-15', '12:20:00', '14:12:26', 'Solo', '[\"JESSIE\"]', 'bembangan', 'jadequilisadio@gmail.com', 'malingaw', 101, 260, '2025-06-15 06:11:47', 'Ended', 0, 0),
(1096, '2025-06-15', '13:00:00', '14:15:57', 'Solo', '[\"basilio\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 200, '2025-06-15 06:15:32', 'Ended', 0, 0),
(1097, '2025-06-15', '12:30:00', '14:17:58', 'Solo', '[\"weqw\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 260, '2025-06-15 06:17:43', 'Ended', 0, 0),
(1098, '2025-06-16', '01:00:00', '02:12:12', 'Solo', '[\"Clark Sastrellas\"]', 'bas', 'jadequilisadio@gmail.com', 'learn', 101, 300, '2025-06-15 17:55:26', 'Ended', 0, 0),
(1099, '2025-06-16', '02:00:00', '02:12:15', 'Solo', '[\"Basilio Reyes\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'tulog', 102, 200, '2025-06-15 17:56:37', 'Ended', 0, 0),
(1100, '2025-06-16', '04:00:00', '06:00:00', 'Solo', '[\"levi\"]', 'bembang', 'shitzureyes13@gmail.com', 'wew', 101, 200, '2025-06-15 17:58:22', 'Ended', 0, 0),
(1102, '2025-06-16', '02:00:00', '02:14:27', 'Solo', '[\"basILIO POGI\"]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 200, '2025-06-15 18:14:15', 'Ended', 0, 0),
(1103, '2025-06-18', '00:00:00', '01:00:00', 'Partner', '[\"Jove\",\"Jessica\"]', 'chismis', 'b.reyes.520438@umindanao.edu.ph', 'ma libak ang mga tae', 104, 140, '2025-06-18 10:58:02', 'Ended', 0, 0),
(1105, '2025-06-18', '18:00:00', '19:03:26', 'Solo', '[\"Jessica\"]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 200, '2025-06-18 11:00:35', 'Ended', 0, 0),
(1141, '2025-06-19', '11:00:00', '11:02:17', 'Partner', '[\"bas\"] / [\"levi\"]', 'math / matthhh', 'jadequilisadio@gmail.com / q.jessica719@gmail.com', 'wew / learn', 104, 140, '2025-06-19 02:04:10', 'Ended', 0, 0),
(1287, '2025-06-21', '10:00:00', '11:00:00', 'Solo', '[\"Nathan\"]', 'Algebra', 'sastrellasclark@gmail.com', 'Solving equations', 101, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1288, '2025-06-21', '10:00:00', '11:00:00', 'Solo', '[\"Olivia\"]', 'Algebra Basics', 'sastrellasclark@gmail.com', 'Practice basic variables', 102, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1289, '2025-06-21', '10:00:00', '11:00:00', 'Solo', '[\"Lucas\"]', 'Math Fundamentals', 'sastrellasclark@gmail.com', 'Understand expressions', 103, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1290, '2025-06-22', '14:00:00', '15:00:00', 'Partner', '[\"Ella\", \"Jacob\"]', 'Biology', 'sastrellasclark@gmail.com', 'Cell structure and function', 104, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1291, '2025-06-22', '14:00:00', '15:00:00', 'Partner', '[\"Chloe\", \"Noah\"]', 'Plant Biology', 'sastrellasclark@gmail.com', 'Learn about plant parts', 105, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1293, '2025-06-23', '09:00:00', '10:00:00', 'Solo', '[\"Aiden\"]', 'Physics', 'sastrellasclark@gmail.com', 'Forces and motion', 101, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1294, '2025-06-23', '09:00:00', '10:00:00', 'Solo', '[\"Leah\"]', 'Basic Physics', 'sastrellasclark@gmail.com', 'Newton’s Laws intro', 102, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1295, '2025-06-23', '09:00:00', '10:00:00', 'Solo', '[\"Mason\"]', 'Physical Science', 'sastrellasclark@gmail.com', 'Understanding motion', 103, 140, '2025-06-20 04:11:47', 'Ended', 0, 0),
(1296, '2025-06-24', '13:00:00', '14:00:00', 'Solo', '[\"John Doe\"]', 'Python Programming', 'sastrellasclark@gmail.com', 'Learn basic Python syntax', 101, 140, '2025-06-20 04:14:23', 'Ended', 0, 0),
(1297, '2025-06-24', '13:00:00', '14:00:00', 'Solo', '[\"Jane Smith\"]', 'Python Programming', 'sastrellasclark@gmail.com', 'Learn basic Python syntax', 102, 140, '2025-06-20 04:14:23', 'Ended', 0, 0),
(1298, '2025-06-20', '13:00:00', '15:00:00', 'Solo', '[\"bas\"]', 'math', 'jadequilisadio@gmail.com', 'hello', 101, 200, '2025-06-20 05:21:33', 'Ended', 0, 0),
(1299, '2025-06-20', '15:00:00', '17:00:00', 'Solo', '[\"basilio\"]', 'math, algebra', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 200, '2025-06-20 05:44:21', 'Ended', 0, 0),
(1300, '2025-06-20', '15:00:00', '17:00:00', 'Solo', '[\"levi\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'learn', 102, 200, '2025-06-20 05:45:13', 'Ended', 0, 0),
(1301, '2025-06-25', '01:49:00', '02:49:00', 'Solo', '[]', 'bas', 'b.reyes.520438@umindanao.edu.ph', 'wew', NULL, 100, '2025-06-24 18:51:51', 'Ended', 1, 0),
(1302, '2025-06-25', '03:11:00', '03:25:26', 'Solo', '[\"bas\"]', 'bas', 'shitzureyes13@gmail.com', 'malingaw', 104, 100, '2025-06-24 19:12:55', 'Ended', 1, 0),
(1303, '2025-06-25', '03:14:00', '03:25:30', 'Solo', '[\"bas\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-06-24 19:15:21', 'Ended', 1, 1),
(1304, '2025-06-25', '12:53:00', '12:54:45', 'Solo', '[\"basilio\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 0, '2025-06-25 04:53:34', 'Ended', 1, 0),
(1307, '2025-06-25', '15:00:00', '17:00:00', 'Solo', '[\"levi\"]', 'math', 'shitzureyes13@gmail.com', 'learn', 102, 200, '2025-06-25 04:56:35', 'Ended', 1, 0),
(1313, '2025-07-03', '10:00:00', '11:30:00', 'Partner', '[\"levi\",\"basilio\"]', 'math', '', 'math', 121, 220, '2025-07-02 15:56:37', 'Ended', 0, 0),
(1316, '2025-07-04', '17:00:00', '19:00:00', 'Partner', '[\"bas\",\"levi\"]', 'math', '', 'math', 122, 220, '2025-07-02 16:02:06', 'Ended', 0, 0),
(1319, '2025-07-19', '17:00:00', '19:00:00', 'Partner', '{\"0\":\"basilio\",\"2\":\"levi\"}', 'math', '', 'math', 121, 280, '2025-07-19 04:41:12', 'Ended', 0, 0),
(1330, '2025-07-19', '17:00:00', '19:00:00', 'Partner', '{\"0\":\"bas\",\"2\":\"levi\"}', 'pe', '', 'pe', 122, 280, '2025-07-19 05:06:11', 'Ended', 0, 0),
(1333, '2025-07-19', '17:00:00', '19:00:00', 'Partner', '{\"0\":\"bas\",\"2\":\"basilio\"}', 'math', '', 'math', 123, 280, '2025-07-19 05:08:57', 'Ended', 0, 0),
(1344, '2025-07-19', '22:00:00', '23:00:00', 'Partner', '[\"bas\",\"levi\"]', 'bas', '', 'bas', 121, 140, '2025-07-19 13:17:29', 'Ended', 0, 0),
(1350, '2025-07-29', '05:00:00', '06:00:00', 'Partner', '[\"bas\",\"levi\"]', 'math', '', 'learn', 121, 140, '2025-07-28 20:23:30', 'Ended', 0, 0),
(1351, '2025-07-29', '07:00:00', '08:00:00', 'Solo', '[\"bas\"]', 'bas', 'jadequilisadio@gmail.com', 'learn', 101, 100, '2025-07-28 21:10:49', 'Ended', 0, 0),
(1352, '2025-07-29', '05:00:00', '06:00:00', 'Solo', '[\"basilio\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'learn', 106, 100, '2025-07-28 21:16:55', 'Ended', 0, 0),
(1353, '2025-07-29', '05:15:00', '06:00:00', 'Solo', '[]', 'self love', 'jadequilisadio@gmail.com', 'learn', 110, 60, '2025-07-28 21:19:52', 'Ended', 0, 0),
(1354, '2025-07-29', '05:00:00', '06:00:00', 'Solo', '[]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'malingaw', 112, 100, '2025-07-28 21:22:24', 'Ended', 0, 0),
(1355, '2025-07-29', '06:25:00', '07:36:00', 'Solo', '[]', 'self love', 'b.reyes.520438@umindanao.edu.ph', 'learn', 120, 100, '2025-07-28 21:26:01', 'Ended', 0, 0),
(1356, '2025-07-29', '13:40:00', '14:40:00', 'Solo', '[\"basilio\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 110, 100, '2025-07-29 04:32:36', 'Ended', 0, 0),
(1357, '2025-07-29', '13:40:00', '14:40:00', 'Solo', '[\"bas\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-07-29 04:33:38', 'Ended', 0, 0),
(1358, '2025-07-29', '17:00:00', '18:00:00', 'Solo', '[\"bse\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 105, 100, '2025-07-29 04:41:56', 'Ended', 1, 0),
(1378, '2025-09-24', '14:00:00', '15:00:00', 'Partner', '[\"bas\",\"levi\"]', 'math', '', 'LEARN', 121, 140, '2025-09-24 05:50:47', 'Ended', 0, 0),
(1379, '2025-10-03', '03:00:00', '05:00:00', 'Solo', '[\"bas\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 107, 200, '2025-10-02 17:57:29', 'Ended', 0, 0),
(1382, '2025-11-03', '15:00:00', '17:00:00', 'Partner', '[\"basilio\",\"levi\"]', 'math', '', 'qwe', 121, 280, '2025-11-03 04:32:01', 'Ended', 0, 0),
(1388, '2025-11-04', '17:00:00', '19:00:00', 'Partner', '[\"bas\",\"levi\"]', 'math', 'jadequilisadio@gmail.com / q.jessica719@gmail.com', 'math', 121, 280, '2025-11-04 05:01:01', 'Ended', 0, 0),
(1391, '2025-11-09', '19:00:00', '20:00:00', 'Partner', '[\"bas\",\"levi\"]', 'math', 'shitzureyes13@gmail.com / shitzu301@gmail.com', 'math', 121, 140, '2025-11-09 10:47:20', 'Ended', 0, 0),
(1406, '2025-11-11', '05:00:00', '07:00:00', 'Partner', '[\"basilio\"]', 'bas', 'jadequilisadio@gmail.com', 'learn', 121, 280, '2025-11-10 19:39:12', 'Ended', 0, 0),
(1409, '2025-11-11', '04:04:00', '05:04:00', 'Partner', '[\"basILIO POGI\"]', 'math', 'shitzu301@gmail.com', 'tulog', 122, 140, '2025-11-10 19:40:16', 'Ended', 0, 0),
(1412, '2025-11-11', '05:00:00', '09:00:00', 'Partner', '[\"basilio\"]', 'math', 'q.jessica719@gmail.com', 'tulog', 123, 560, '2025-11-10 19:41:22', 'Ended', 0, 0),
(1415, '2025-11-11', '14:00:00', '17:00:00', 'Partner', '[\"e\",\"w\"]', 'math', 'shitzureyes13@gmail.com', 'malingaw', 124, 420, '2025-11-10 19:42:22', 'Ended', 0, 0),
(1416, '2025-11-11', '05:00:00', '07:00:00', 'Solo', '[\"basilio\"]', 'math', 'q.jessica719@gmail.com', 'tulog', 118, 200, '2025-11-10 20:09:18', 'Ended', 1, 0),
(1417, '2025-11-11', '05:00:00', '07:00:00', 'Solo', '[\"basILIO POGI\"]', 'math', 'shitzureyes13@gmail.com', 'qwe', 109, 200, '2025-11-10 20:10:16', 'Ended', 1, 0),
(1483, '2025-11-17', '15:00:00', '17:00:00', 'Partner', '[\"bas\",\"lev\"]', 'wew', 'b.reyes.520438@umindanao.edu.ph / jadequilisadio@gmail.com', 'wew', 121, 280, '2025-11-16 22:51:06', 'Ended', 0, 0),
(1484, '2025-11-17', '07:00:00', '07:11:11', 'Solo', '[\"bas\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-11-16 23:00:39', 'Ended', 1, 0),
(1485, '2025-11-17', '07:13:00', '08:40:00', 'Solo', '[\"levi\"]', 'wew', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-11-16 23:12:52', 'Ended', 1, 0),
(1486, '2025-11-20', '13:30:00', '13:46:59', 'Solo', '[\"basilio\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-11-20 05:28:06', 'Ended', 1, 0),
(1487, '2025-11-20', '14:20:00', '15:20:00', 'Solo', '[\"levi\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 101, 100, '2025-11-20 06:19:16', 'Ended', 1, 0),
(1488, '2025-11-20', '14:30:00', '17:00:00', 'Partner', '[\"ELMIE\",\"ANONYMOUS\"]', 'BIBLE STUDY', 'b.reyes.520438@umindanao.edu.ph', 'MAKA BUILD ', 140, 360, '2025-11-20 06:29:27', 'Ended', 1, 0),
(1489, '2025-11-22', '14:31:00', '14:32:49', 'Solo', '[\"basILIO POGI\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'learn', 101, 400, '2025-11-22 06:29:57', 'Ended', 1, 0),
(1500, '2025-11-22', '17:00:00', '18:00:00', 'Solo', '[\"levi\"]', 'qqq', 'b.reyes.520438@umindanao.edu.ph', 'qqq', 101, 100, '2025-11-22 06:50:49', 'Ended', 1, 0),
(1501, '2025-11-22', '17:00:00', '18:00:00', 'Solo', '[\"bas\"]', 'qqq', 'shitzureyes13@gmail.com', 'qqw', 103, 100, '2025-11-22 06:51:19', 'Ended', 1, 0),
(1502, '2025-11-22', '17:00:00', '18:00:00', 'Solo', '[\"weqw\"]', 'qqq', 'sasdas@1231ss', 'qqqw', 112, 100, '2025-11-22 06:54:05', 'Ended', 1, 0),
(1514, '2025-11-23', '05:00:00', '06:00:00', 'Partner', '[\"bas\",\"levi\"]', 'mathematics + math', 'b.reyes.520438@umindanao.edu.ph / q.jessica719@gmail.com', 'learn algebra + learn mathematics', 121, 140, '2025-11-22 18:55:25', 'Ended', 0, 0),
(1520, '2025-11-23', '12:15:00', '13:30:00', 'Partner', '[\"bas\",\"levi\"]', 'math', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 'math', 121, 140, '2025-11-23 04:13:27', 'Ended', 0, 0),
(1522, '2025-11-23', '14:00:00', '15:00:00', 'Solo', '[\"levi\"]', 'math', 'b.reyes.520438@umindanao.edu.ph', 'wew', 108, 100, '2025-11-23 05:42:42', 'Ended', 1, 0),
(1523, '2025-11-25', '04:00:00', '10:00:00', 'Collab', '[\"wew\",\"ewew\",\"wew\"]', 'matulog', 'shitzureyes13@gmail.com', 'learn', 158, 1200, '2025-11-24 19:46:21', 'Ended', 1, 0),
(1524, '2025-11-25', '05:00:00', '13:00:00', 'Partner', '[\"basILIO POGI\",\"jeje\"]', 'bembangan', 'shitzureyes13@gmail.com', 'wew', 138, 1120, '2025-11-24 19:47:41', 'Ended', 1, 0),
(1527, '2025-12-05', '15:00:00', '15:03:42', 'Partner', '[\"bas\",\"levi\"]', 'math,algebra physics / physics, mathematics', 'b.reyes.520438@umindanao.edu.ph / shitzureyes13@gmail.com', 'learn / learn basic math', 122, 140, '2025-12-05 06:57:38', 'Ended', 0, 0),
(1530, '2025-12-05', '15:00:00', '15:02:32', 'Partner', '[\"bas\",\"levi\"]', 'learn basic math / learn mathematics', 'b.reyes.520438@umindanao.edu.ph', 'learn / learn ', 121, 140, '2025-12-05 06:58:58', 'Ended', 0, 0),
(1536, '2025-12-07', '14:00:00', '15:00:00', 'Partner', '[\"Claudine Morales\",\"Joshua Padlan\"]', 'Mathematics: Discrete Mathematics / Mathematics: Statistics and Probability', 'claudinemorales@gmail.com / joshuanpadlan@gmail.com', 'learn / learn numbers', 121, 140, '2025-12-07 05:42:10', 'Ended', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `enable_2fa` tinyint(1) DEFAULT 0,
  `two_factor_enabled` tinyint(1) DEFAULT 0,
  `birthday` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `address`, `gender`, `created_at`, `last_login`, `profile_pic`, `enable_2fa`, `two_factor_enabled`, `birthday`) VALUES
(10, 'shitzureyes13@gmail.com', '$2y$10$sw5rL7estn8bip4g.i7lhOD085Vi9W0wqPlo/7d.2kDOmhB0VFbTS', 'Jessica Quilisadio', 'Salindatu St., Cabantian, Davao City, Philippines, 8000', 'Male', '2025-06-19 00:30:50', NULL, 'uploads/693283a6be0a0_bandicam 2025-01-19 14-34-24-530.jpg', 0, 0, '2001-12-31'),
(11, 'laleviilolu@gmail.com', '$2y$10$FNaSyjOX.chopy1qjvlyFuUKsynhMKxPU3geMg8UFxsC7KOIw/CZq', 'Levi Morales', 'Dona Vicenta Davao City', 'Male', '2025-06-20 02:48:05', NULL, 'uploads/6854ccccb36c5___Screenshot 2024-08-29 115829.jpg', 0, 0, '2025-06-20'),
(12, 'joshuanpadlan@gmail.com', '$2y$10$q0e7EF5nUMFy50Nw.bbCWuMvqWfiABygPYuZ8SR3JhI3D8s.aodyi', 'Joshua Padlan', 'Tagum City', 'Male', '2025-12-05 09:10:00', NULL, NULL, 0, 0, '2001-07-18'),
(13, 'claudinemorales@gmail.com', '$2y$10$SF4RvD722W7v3m9YJbb.nussDX/mnzHfrOk6Jum66Ho8kEvHTiqri', 'Claudine Morales', 'Dona Vicenta Davao City', 'Female', '2025-12-05 11:07:27', NULL, NULL, 0, 0, '2001-08-09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `canceled_sessions`
--
ALTER TABLE `canceled_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `room_sessions`
--
ALTER TABLE `room_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`room_id`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=367;

--
-- AUTO_INCREMENT for table `canceled_sessions`
--
ALTER TABLE `canceled_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `room_sessions`
--
ALTER TABLE `room_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1537;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`room_id`) ON DELETE CASCADE;

--
-- Constraints for table `room_sessions`
--
ALTER TABLE `room_sessions`
  ADD CONSTRAINT `room_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
