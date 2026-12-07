-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 09:55 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `daluyan_uim`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_entry_requests`
--

CREATE TABLE `attendance_entry_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `officer_id` bigint(20) UNSIGNED NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `venue` varchar(200) NOT NULL,
  `duty_action` enum('check_in','check_out','on_call') NOT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_entry_requests`
--

INSERT INTO `attendance_entry_requests` (`id`, `officer_id`, `event_name`, `venue`, `duty_action`, `submitted_by`, `status`, `reviewed_by`, `created_at`, `reviewed_at`) VALUES
(6, 173, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-09-05 08:43:00', '2026-12-05 20:12:42'),
(7, 188, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-09-05 08:44:00', '2026-12-05 20:12:42'),
(8, 205, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-09-05 08:47:00', '2026-12-05 20:12:42'),
(9, 210, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-09-05 08:49:00', '2026-12-05 20:12:42'),
(10, 211, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-09-05 08:55:00', '2026-12-05 20:12:42'),
(11, 211, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-09-05 12:00:00', '2026-12-05 20:12:42'),
(12, 188, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-09-05 12:08:00', '2026-12-05 20:12:42'),
(13, 210, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-09-05 12:11:00', '2026-12-05 20:12:42'),
(14, 173, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-09-05 12:12:00', '2026-12-05 20:12:42'),
(15, 205, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-09-05 12:14:00', '2026-12-05 20:12:42'),
(16, 177, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:36:00', '2026-12-05 20:12:42'),
(17, 2, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:39:00', '2026-12-05 20:12:42'),
(18, 15, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:41:00', '2026-12-05 20:12:42'),
(19, 7, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:55:00', '2026-12-05 20:12:42'),
(20, 192, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:55:00', '2026-12-05 20:12:42'),
(21, 27, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:57:00', '2026-12-05 20:12:42'),
(22, 178, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 07:59:00', '2026-12-05 20:12:42'),
(23, 13, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 08:24:00', '2026-12-05 20:12:42'),
(24, 200, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-09-12 08:29:00', '2026-12-05 20:12:42'),
(25, 13, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:04:00', '2026-12-05 20:12:42'),
(26, 177, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:07:00', '2026-12-05 20:12:42'),
(27, 200, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:08:00', '2026-12-05 20:12:42'),
(28, 7, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:08:00', '2026-12-05 20:12:42'),
(29, 192, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:08:00', '2026-12-05 20:12:42'),
(30, 27, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:09:00', '2026-12-05 20:12:42'),
(31, 2, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:09:00', '2026-12-05 20:12:42'),
(32, 15, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:13:00', '2026-12-05 20:12:42'),
(33, 178, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-09-12 16:15:00', '2026-12-05 20:12:42'),
(34, 191, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-09-19 12:41:00', '2026-12-05 20:12:42'),
(35, 192, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-09-19 12:46:00', '2026-12-05 20:12:42'),
(36, 10, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-09-19 12:50:00', '2026-12-05 20:12:42'),
(37, 20, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-09-19 12:51:00', '2026-12-05 20:12:42'),
(38, 192, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-09-19 16:02:00', '2026-12-05 20:12:42'),
(39, 191, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-09-19 16:06:00', '2026-12-05 20:12:42'),
(40, 10, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-09-19 16:06:00', '2026-12-05 20:12:42'),
(41, 20, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-09-19 16:09:00', '2026-12-05 20:12:42'),
(42, 195, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:38:00', '2026-12-05 20:12:42'),
(43, 200, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:39:00', '2026-12-05 20:12:42'),
(44, 25, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:40:00', '2026-12-05 20:12:42'),
(45, 194, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:41:00', '2026-12-05 20:12:42'),
(46, 2, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:49:00', '2026-12-05 20:12:42'),
(47, 203, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:51:00', '2026-12-05 20:12:42'),
(48, 4, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:55:00', '2026-12-05 20:12:42'),
(49, 173, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:57:00', '2026-12-05 20:12:42'),
(50, 199, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:57:00', '2026-12-05 20:12:42'),
(51, 171, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_in', 2, 'approved', 2, '2026-09-26 07:58:00', '2026-12-05 20:12:42'),
(52, 4, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:01:00', '2026-12-05 20:12:42'),
(53, 171, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:04:00', '2026-12-05 20:12:42'),
(54, 25, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:05:00', '2026-12-05 20:12:42'),
(55, 200, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:06:00', '2026-12-05 20:12:42'),
(56, 173, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:06:00', '2026-12-05 20:12:42'),
(57, 195, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:06:00', '2026-12-05 20:12:42'),
(58, 203, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:12:00', '2026-12-05 20:12:42'),
(59, 199, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:13:00', '2026-12-05 20:12:42'),
(60, 2, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:13:00', '2026-12-05 20:12:42'),
(61, 194, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'check_out', 2, 'approved', 2, '2026-09-26 17:14:00', '2026-12-05 20:12:42'),
(62, 21, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:37:00', '2026-12-05 20:12:42'),
(63, 186, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:42:00', '2026-12-05 20:12:42'),
(64, 173, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:45:00', '2026-12-05 20:12:42'),
(65, 174, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:47:00', '2026-12-05 20:12:42'),
(66, 200, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:54:00', '2026-12-05 20:12:42'),
(67, 193, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 08:54:00', '2026-12-05 20:12:42'),
(68, 202, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_in', 2, 'approved', 2, '2026-10-03 09:18:00', '2026-12-05 20:12:42'),
(69, 186, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:01:00', '2026-12-05 20:12:42'),
(70, 21, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:04:00', '2026-12-05 20:12:42'),
(71, 173, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:06:00', '2026-12-05 20:12:42'),
(72, 174, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:07:00', '2026-12-05 20:12:42'),
(73, 193, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:09:00', '2026-12-05 20:12:42'),
(74, 202, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:10:00', '2026-12-05 20:12:42'),
(75, 200, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'check_out', 2, 'approved', 2, '2026-10-03 12:15:00', '2026-12-05 20:12:42'),
(76, 194, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 08:11:00', '2026-12-05 20:12:42'),
(77, 193, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 08:14:00', '2026-12-05 20:12:42'),
(78, 207, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 08:23:00', '2026-12-05 20:12:42'),
(79, 28, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 08:27:00', '2026-12-05 20:12:42'),
(80, 172, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 09:04:00', '2026-12-05 20:12:42'),
(81, 16, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_in', 2, 'approved', 2, '2026-10-10 09:13:00', '2026-12-05 20:12:42'),
(82, 16, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:35:00', '2026-12-05 20:12:42'),
(83, 193, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:36:00', '2026-12-05 20:12:42'),
(84, 28, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:36:00', '2026-12-05 20:12:42'),
(85, 172, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:39:00', '2026-12-05 20:12:42'),
(86, 194, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:39:00', '2026-12-05 20:12:42'),
(87, 207, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'check_out', 2, 'approved', 2, '2026-10-10 16:44:00', '2026-12-05 20:12:42'),
(88, 180, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 13:05:00', '2026-12-05 20:12:42'),
(89, 200, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 13:09:00', '2026-12-05 20:12:42'),
(90, 212, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 13:10:00', '2026-12-05 20:12:42'),
(91, 191, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 13:11:00', '2026-12-05 20:12:42'),
(92, 8, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 13:21:00', '2026-12-05 20:12:42'),
(93, 26, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_in', 2, 'approved', 2, '2026-10-17 14:14:00', '2026-12-05 20:12:42'),
(94, 8, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:31:00', '2026-12-05 20:12:42'),
(95, 180, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:31:00', '2026-12-05 20:12:42'),
(96, 191, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:36:00', '2026-12-05 20:12:42'),
(97, 212, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:38:00', '2026-12-05 20:12:42'),
(98, 26, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:42:00', '2026-12-05 20:12:42'),
(99, 200, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'check_out', 2, 'approved', 2, '2026-10-17 16:45:00', '2026-12-05 20:12:42'),
(100, 205, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_in', 2, 'approved', 2, '2026-10-24 06:05:00', '2026-12-05 20:12:42'),
(101, 2, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_in', 2, 'approved', 2, '2026-10-24 06:10:00', '2026-12-05 20:12:42'),
(102, 9, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_in', 2, 'approved', 2, '2026-10-24 06:24:00', '2026-12-05 20:12:42'),
(103, 205, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_out', 2, 'approved', 2, '2026-10-24 11:34:00', '2026-12-05 20:12:42'),
(104, 2, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_out', 2, 'approved', 2, '2026-10-24 11:36:00', '2026-12-05 20:12:42'),
(105, 9, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'check_out', 2, 'approved', 2, '2026-10-24 11:45:00', '2026-12-05 20:12:42');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `officer_id` bigint(20) UNSIGNED NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `venue` varchar(200) NOT NULL,
  `status` enum('checked_in','complete','on_call') NOT NULL,
  `check_in_at` datetime NOT NULL,
  `check_out_at` datetime DEFAULT NULL,
  `hours` decimal(8,2) NOT NULL DEFAULT 0.00,
  `logged_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`id`, `officer_id`, `event_name`, `venue`, `status`, `check_in_at`, `check_out_at`, `hours`, `logged_by`, `created_at`) VALUES
(3, 173, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'complete', '2026-09-05 08:43:00', '2026-09-05 12:12:00', 3.48, 2, '2026-12-05 20:12:42'),
(4, 188, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'complete', '2026-09-05 08:44:00', '2026-09-05 12:08:00', 3.40, 2, '2026-12-05 20:12:42'),
(5, 205, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'complete', '2026-09-05 08:47:00', '2026-09-05 12:14:00', 3.45, 2, '2026-12-05 20:12:42'),
(6, 210, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'complete', '2026-09-05 08:49:00', '2026-09-05 12:11:00', 3.37, 2, '2026-12-05 20:12:42'),
(7, 211, '1st SSC General Assembly & Onboarding', 'Student Center Auditorium', 'complete', '2026-09-05 08:55:00', '2026-09-05 12:00:00', 3.08, 2, '2026-12-05 20:12:42'),
(8, 177, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:36:00', '2026-09-12 16:07:00', 8.52, 2, '2026-12-05 20:12:42'),
(9, 2, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:39:00', '2026-09-12 16:09:00', 8.50, 2, '2026-12-05 20:12:42'),
(10, 15, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:41:00', '2026-09-12 16:13:00', 8.53, 2, '2026-12-05 20:12:42'),
(11, 7, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:55:00', '2026-09-12 16:08:00', 8.22, 2, '2026-12-05 20:12:42'),
(12, 192, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:55:00', '2026-09-12 16:08:00', 8.22, 2, '2026-12-05 20:12:42'),
(13, 27, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:57:00', '2026-09-12 16:09:00', 8.20, 2, '2026-12-05 20:12:42'),
(14, 178, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 07:59:00', '2026-09-12 16:15:00', 8.27, 2, '2026-12-05 20:12:42'),
(15, 13, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 08:24:00', '2026-09-12 16:04:00', 7.67, 2, '2026-12-05 20:12:42'),
(16, 200, 'SINAG 2026: Freshmen Orientation and Campus Tour', 'University Gymnasium', 'complete', '2026-09-12 08:29:00', '2026-09-12 16:08:00', 7.65, 2, '2026-12-05 20:12:42'),
(17, 191, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'complete', '2026-09-19 12:41:00', '2026-09-19 16:06:00', 3.42, 2, '2026-12-05 20:12:42'),
(18, 192, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'complete', '2026-09-19 12:46:00', '2026-09-19 16:02:00', 3.27, 2, '2026-12-05 20:12:42'),
(19, 10, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'complete', '2026-09-19 12:50:00', '2026-09-19 16:06:00', 3.27, 2, '2026-12-05 20:12:42'),
(20, 20, 'September Executive Board & Committee Heads Meeting', 'SSC Office, Student Center', 'complete', '2026-09-19 12:51:00', '2026-09-19 16:09:00', 3.30, 2, '2026-12-05 20:12:42'),
(21, 195, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:38:00', '2026-09-26 17:06:00', 9.47, 2, '2026-12-05 20:12:42'),
(22, 200, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:39:00', '2026-09-26 17:06:00', 9.45, 2, '2026-12-05 20:12:42'),
(23, 25, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:40:00', '2026-09-26 17:05:00', 9.42, 2, '2026-12-05 20:12:42'),
(24, 194, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:41:00', '2026-09-26 17:14:00', 9.55, 2, '2026-12-05 20:12:42'),
(25, 2, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:49:00', '2026-09-26 17:13:00', 9.40, 2, '2026-12-05 20:12:42'),
(26, 203, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:51:00', '2026-09-26 17:12:00', 9.35, 2, '2026-12-05 20:12:42'),
(27, 4, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:55:00', '2026-09-26 17:01:00', 9.10, 2, '2026-12-05 20:12:42'),
(28, 173, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:57:00', '2026-09-26 17:06:00', 9.15, 2, '2026-12-05 20:12:42'),
(29, 199, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:57:00', '2026-09-26 17:13:00', 9.27, 2, '2026-12-05 20:12:42'),
(30, 171, 'SAGISAG 2.0: Leadership Training & Summit', 'Audio-Visual Room (AVR), Main Building', 'complete', '2026-09-26 07:58:00', '2026-09-26 17:04:00', 9.10, 2, '2026-12-05 20:12:42'),
(31, 21, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:37:00', '2026-10-03 12:04:00', 3.45, 2, '2026-12-05 20:12:42'),
(32, 186, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:42:00', '2026-10-03 12:01:00', 3.32, 2, '2026-12-05 20:12:42'),
(33, 173, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:45:00', '2026-10-03 12:06:00', 3.35, 2, '2026-12-05 20:12:42'),
(34, 174, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:47:00', '2026-10-03 12:07:00', 3.33, 2, '2026-12-05 20:12:42'),
(35, 200, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:54:00', '2026-10-03 12:15:00', 3.35, 2, '2026-12-05 20:12:42'),
(36, 193, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 08:54:00', '2026-10-03 12:09:00', 3.25, 2, '2026-12-05 20:12:42'),
(37, 202, 'TULAY: Student Grievance and Academic Consultation Assembly', 'Student Center Auditorium', 'complete', '2026-10-03 09:18:00', '2026-10-03 12:10:00', 2.87, 2, '2026-12-05 20:12:42'),
(38, 194, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 08:11:00', '2026-10-10 16:39:00', 8.47, 2, '2026-12-05 20:12:42'),
(39, 193, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 08:14:00', '2026-10-10 16:36:00', 8.37, 2, '2026-12-05 20:12:42'),
(40, 207, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 08:23:00', '2026-10-10 16:44:00', 8.35, 2, '2026-12-05 20:12:42'),
(41, 28, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 08:27:00', '2026-10-10 16:36:00', 8.15, 2, '2026-12-05 20:12:42'),
(42, 172, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 09:04:00', '2026-10-10 16:39:00', 7.58, 2, '2026-12-05 20:12:42'),
(43, 16, 'HIRAYA: Mental Health Awareness and Peer Support Week (Day 1)', 'University Gymnasium', 'complete', '2026-10-10 09:13:00', '2026-10-10 16:35:00', 7.37, 2, '2026-12-05 20:12:42'),
(44, 180, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 13:05:00', '2026-10-17 16:31:00', 3.43, 2, '2026-12-05 20:12:42'),
(45, 200, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 13:09:00', '2026-10-17 16:45:00', 3.60, 2, '2026-12-05 20:12:42'),
(46, 212, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 13:10:00', '2026-10-17 16:38:00', 3.47, 2, '2026-12-05 20:12:42'),
(47, 191, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 13:11:00', '2026-10-17 16:36:00', 3.42, 2, '2026-12-05 20:12:42'),
(48, 8, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 13:21:00', '2026-10-17 16:31:00', 3.17, 2, '2026-12-05 20:12:42'),
(49, 26, 'October Regular Council Session & Budget Review', 'SSC Office, Student Center', 'complete', '2026-10-17 14:14:00', '2026-10-17 16:42:00', 2.47, 2, '2026-12-05 20:12:42'),
(50, 205, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'complete', '2026-10-24 06:05:00', '2026-10-24 11:34:00', 5.48, 2, '2026-12-05 20:12:42'),
(51, 2, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'complete', '2026-10-24 06:10:00', '2026-10-24 11:36:00', 5.43, 2, '2026-12-05 20:12:42'),
(52, 9, 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Brgy. Bucana Coastal Area / Campus Grounds', 'complete', '2026-10-24 06:24:00', '2026-10-24 11:45:00', 5.35, 2, '2026-12-05 20:12:42');

-- --------------------------------------------------------

--
-- Table structure for table `committees`
--

CREATE TABLE `committees` (
  `committee_key` varchar(32) NOT NULL,
  `full_title` varchar(180) NOT NULL,
  `tag_color` varchar(32) NOT NULL,
  `icon` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committees`
--

INSERT INTO `committees` (`committee_key`, `full_title`, `tag_color`, `icon`) VALUES
('Adviser', 'SSC Faculty Adviser', 'brandAmber', 'fa-user-tie'),
('CommAACE', 'Committee on Academic Affairs, Culture, and Events', 'brandOrange', 'fa-calendar-days'),
('CommAIRS', 'Committee on Archival Information and Records Security', 'brandCyan', 'fa-folder-tree'),
('CommCAP', 'Committee on Creative Arts and Publications', 'brandTeal', 'fa-palette'),
('CommCREL', 'Committee on Community Relations and External Linkages', 'brandTeal', 'fa-handshake'),
('CommDRRM', 'Committee on Disaster Risk Reduction and Management', 'brandOrange', 'fa-shield-halved'),
('CommFIMA', 'Committee on Financial Management and Audit', 'brandOrange', 'fa-chart-pie'),
('CommPROL', 'Committee on Procurement and Logistics', 'brandAmber', 'fa-boxes-packing'),
('CommSDG', 'Committee on Sustainable Development Goals', 'brandTeal', 'fa-seedling'),
('CommSSG', 'Committee on Student Support and Grievances', 'brandAmber', 'fa-hand-holding-heart'),
('CommVIDTO', 'Committee on Video Documentation and Technical Operations', 'brandCyan', 'fa-photo-film'),
('Executives', 'Higher Executive', 'brandCyan', 'fa-crown');

-- --------------------------------------------------------

--
-- Table structure for table `dtn_requests`
--

CREATE TABLE `dtn_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_code` varchar(32) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `committee_key` varchar(32) DEFAULT NULL,
  `requester_id` bigint(20) UNSIGNED NOT NULL,
  `requester_email` varchar(254) NOT NULL,
  `description` text NOT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','released','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `requestor_name` varchar(200) DEFAULT NULL,
  `requestor_classification` varchar(40) DEFAULT NULL,
  `requestor_position` varchar(100) DEFAULT NULL,
  `document_type` varchar(100) DEFAULT NULL,
  `project_title` varchar(255) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 1,
  `assigned_dtn` varchar(32) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `confirmation_sent_at` datetime DEFAULT NULL,
  `release_sent_at` datetime DEFAULT NULL,
  `rejection_sent_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtn_requests`
--

INSERT INTO `dtn_requests` (`id`, `request_code`, `subject`, `committee_key`, `requester_id`, `requester_email`, `description`, `submitted_by`, `status`, `created_at`, `requestor_name`, `requestor_classification`, `requestor_position`, `document_type`, `project_title`, `purpose`, `privacy_consent`, `assigned_dtn`, `remarks`, `reviewed_by`, `reviewed_at`, `confirmation_sent_at`, `release_sent_at`, `rejection_sent_at`) VALUES
(4, 'SSC-REQ-2B45C7BA9C6B', 'BANTALA', 'Executives', 2, '24-71097@g.batstate-u.edu.ph', 'for the COA', 2, 'released', '2026-12-05 18:07:21', 'Villacrusis, JC Zylene, Castillo ', 'Executive Officers', 'President', 'Minutes of the Meeting', 'BANTALA', 'for the COA', 1, 'SSC-UIM-2026-0001', '', 2, '2026-12-05 18:33:54', NULL, NULL, NULL),
(6, 'SSC-REQ-D72F8EBC2362', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommSDG', 213, '25-70362@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Banoy, Danica, Serafica', 'Executive Committee', 'CommSDG Member', 'Copy of the Approved Plan of Activity', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Submission of Approved Plan of Activity for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'SSC-REQ-B3D58320137C', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommCREL', 8, '23-74163@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'De Torres, Kristine, Panaligan', 'Executive Committee', 'CommCREL Head', 'In-Campus Conduct of Activity', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Permit to Conduct In-Campus Event for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'SSC-REQ-6BAD81588A20', 'TULAY: Student Grievance and Academic Consultation Assembly', 'CommSDG', 210, 'myckajulia.corpuz@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of TULAY', 2, 'released', '2026-12-05 19:15:34', 'Corpuz, Mycka Julia, Bendicio', 'Executive Committee', 'CommSDG Co Head', 'Narrative Report', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Post-Event Narrative Documentation of TULAY', 1, 'SSC-UIM-2026-0004', '', 2, '2026-12-05 19:20:04', NULL, NULL, NULL),
(9, 'SSC-REQ-EB0332B1214E', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Executives', 12, '24-79599@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Pepino, Carl Steven, Tengco', 'Executive Officers', 'Secretary General', 'Minutes of the Meeting', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Official Minutes of the Executive Board Meeting regarding LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'SSC-REQ-819D80943F2B', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 5, '24-73629@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for SINAG 2026', 2, 'released', '2026-12-05 19:15:34', 'Balondo, Lance Josef, Carumba', 'Executive Officers', 'Finance Officer', 'In-Campus Conduct of Activity', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Permit to Conduct In-Campus Event for SINAG 2026', 1, 'SSC-UIM-2026-0002', '', 2, '2026-12-05 19:19:58', NULL, NULL, NULL),
(11, 'SSC-REQ-4F05186A22A4', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommAACE', 191, '23-73314@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Dalisay, Zeus Andrei, Ferma', 'Executive Committee', 'CommAACE Head', 'Copy of the Approved Plan of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Submission of Approved Plan of Activity for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'SSC-REQ-929EF7F20FC7', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CommPROL', 28, '26-72633@g.batstate-u.edu.ph', 'CHED Memo No. 63 Compliance Packet for LIKHA', 2, 'released', '2026-12-05 19:15:34', 'De Verla, Aldrin, Tabuena', 'Executive Committee', 'CommPROL Member', 'CHED Memorandum No. 63, Series of 2017 Requirements', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CHED Memo No. 63 Compliance Packet for LIKHA', 1, 'SSC-UIM-2026-0003', '', 2, '2026-12-05 19:20:02', NULL, NULL, NULL),
(13, 'SSC-REQ-4E72AEC105E9', 'ALAB: Intramural Sports and Wellness Festival', 'Executives', 169, '25-76272@g.batstate-u.edu.ph', 'Institutional Endorsement of Student Delegates for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Comia, Zedrick, Aquitania', 'Executive Officers', 'Public Relations Officer', 'Endorsement Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Institutional Endorsement of Student Delegates for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 'SSC-REQ-D72A5F702718', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'CommVIDTO', 187, '23-76133@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for SIGLA', 2, 'released', '2026-12-05 19:15:34', 'Albento, Annielou, S.', 'Executive Committee', 'CommVIDTO Member', 'Evaluation Report', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'Participant Feedback and Impact Assessment Report for SIGLA', 1, 'SSC-UIM-2026-0005', '', 2, '2026-12-05 19:20:06', NULL, NULL, NULL),
(15, 'SSC-REQ-9EF68334050A', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommCAP', 181, '26-73836@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Manaog, Thea Ysabel, Cabog', 'Executive Committee', 'CommCAP Member', 'Off-Campus Conduct of Activity', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Permit to Conduct Off-Campus Activity for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'SSC-REQ-AC07B825E12C', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Executives', 7, '24-74935@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Ferrer, Carla Jane, Ramos', 'Executive Officers', 'Auditor', 'Evaluation Report', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Participant Feedback and Impact Assessment Report for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'SSC-REQ-4FB5AFBC4DC7', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Executives', 3, '23-70259@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 2, 'pending', '2026-12-05 19:15:34', 'Derain, Mark Regan, Carandang', 'Executive Officers', 'VPIA (Vice President for Internal Affairs)', 'Minutes of the Meeting', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'SSC-REQ-E2F845112142', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommSDG', 210, 'myckajulia.corpuz@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for LAKBAY', 2, 'released', '2026-12-05 19:15:34', 'Corpuz, Mycka Julia, Bendicio', 'Executive Committee', 'CommSDG Co Head', 'In-Campus Conduct of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Permit to Conduct In-Campus Event for LAKBAY', 1, 'SSC-UIM-2026-0007', '', 2, '2026-12-05 19:20:10', NULL, NULL, NULL),
(19, 'SSC-REQ-45BBF7705687', 'SIGLA: Disaster Risk Reduction and First Aid Training', NULL, 173, '23-74803@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for SIGLA', 2, 'released', '2026-12-05 19:15:34', 'Falces, Robbie Andrei, Del Valle', 'College Governors', '', 'Memorandum', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'Official Call for Participation and Guidelines for SIGLA', 1, 'SSC-UIM-2026-0006', '', 2, '2026-12-05 19:20:08', NULL, NULL, NULL),
(20, 'SSC-REQ-D7C6D2919EF0', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommCAP', 181, '26-73836@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Manaog, Thea Ysabel, Cabog', 'Executive Committee', 'CommCAP Member', 'Copy of the Approved Plan of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Submission of Approved Plan of Activity for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'SSC-REQ-7F9034B5A164', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommAIRS', 16, '25-76881@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Tams, Mira Kristen, Mendoza', 'Executive Committee', 'CommAIRS Member', 'Narrative Report', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Post-Event Narrative Documentation of SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'SSC-REQ-E2F737E7506E', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommSSG', 198, '25-79659@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 2, 'released', '2026-12-05 19:15:34', 'Adiz, Erich Juvelie, Baral', 'Executive Committee', 'CommSSG Head', 'Request Letter', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 1, 'SSC-UIM-2026-0008', '', 2, '2026-12-05 19:20:13', NULL, NULL, NULL),
(23, 'SSC-REQ-2FA8FD34C5F2', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CommCAP', 177, '24-78776@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Bulasag, Alfea Bernadette, Servandil', 'Executive Committee', 'CommCAP Head', 'Evaluation Report', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Participant Feedback and Impact Assessment Report for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 'SSC-REQ-C236901ED568', 'KALINGA: Community Outreach and Literacy Drive', 'Executives', 24, '23-79698@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Soriano, Jescelle Mae Sanchez', 'Executive Officers', 'Business Manager', 'Off-Campus Conduct of Activity', 'KALINGA: Community Outreach and Literacy Drive', 'Permit to Conduct Off-Campus Activity for KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 'SSC-REQ-E8E39752B581', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommSDG', 211, '24-71384@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Aquino, Kianna Jane, Ramos', 'Executive Committee', 'CommSDG Member', 'In-Campus Conduct of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Permit to Conduct In-Campus Event for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'SSC-REQ-7D5D7094E17B', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommSDG', 209, '25-73335@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'De Paz, Jozea Joy Angeli Salanatin', 'Executive Committee', 'CommSDG Head', 'Evaluation Report', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Participant Feedback and Impact Assessment Report for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, 'SSC-REQ-C4390CB37052', 'SIBOL: Environmental Sustainability and Coastal Cleanup', NULL, 174, '24-78437@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for SIBOL', 2, 'released', '2026-12-05 19:15:34', 'Pulido, Pzyrell Shayne, Bautista', 'College Governors', '', 'Memorandum', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Official Call for Participation and Guidelines for SIBOL', 1, 'SSC-UIM-2026-0009', '', 2, '2026-12-05 19:20:15', NULL, NULL, NULL),
(28, 'SSC-REQ-837FD21EB507', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 5, '24-73629@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for SINAG 2026', 2, 'released', '2026-12-05 19:15:34', 'Balondo, Lance Josef, Carumba', 'Executive Officers', 'Finance Officer', 'In-Campus Conduct of Activity', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Permit to Conduct In-Campus Event for SINAG 2026', 1, 'SSC-UIM-2026-0010', '', 2, '2026-12-05 19:20:17', NULL, NULL, NULL),
(29, 'SSC-REQ-7657E8ED770D', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 2, '24-71097@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Villacrusis, JC Zylene Castillo', 'Executive Officers', 'President', 'Minutes of the Meeting', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(30, 'SSC-REQ-4548976D6A20', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommAACE', 191, '23-73314@g.batstate-u.edu.ph', 'Institutional Endorsement of Student Delegates for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Dalisay, Zeus Andrei, Ferma', 'Executive Committee', 'CommAACE Head', 'Endorsement Letter', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Institutional Endorsement of Student Delegates for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 'SSC-REQ-13F773546CE4', 'ALAB: Intramural Sports and Wellness Festival', 'CommAACE', 191, '23-73314@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Dalisay, Zeus Andrei, Ferma', 'Executive Committee', 'CommAACE Head', 'In-Campus Conduct of Activity', 'ALAB: Intramural Sports and Wellness Festival', 'Permit to Conduct In-Campus Event for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 'SSC-REQ-F1E7EC24417C', 'KALINGA: Community Outreach and Literacy Drive', 'CommAACE', 196, '26-75991@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Lasin, Alexander B.', 'Executive Committee', 'CommAACE Member', 'Evaluation Report', 'KALINGA: Community Outreach and Literacy Drive', 'Participant Feedback and Impact Assessment Report for KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 'SSC-REQ-9FE28D16CD0D', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Executives', 2, '24-71097@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 2, 'pending', '2026-12-05 19:15:34', 'Villacrusis, JC Zylene Castillo', 'Executive Officers', 'President', 'Minutes of the Meeting', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 'SSC-REQ-4E8534422F96', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommFIMA', 22, '23-78913@g.batstate-u.edu.ph', 'CHED Memo No. 63 Compliance Packet for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Pagcaliwagan, Zeth Ramzy, Anchorez', 'Executive Committee', 'CommFIMA Member', 'CHED Memorandum No. 63, Series of 2017 Requirements', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CHED Memo No. 63 Compliance Packet for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(35, 'SSC-REQ-7937D4A0396F', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'CHED Memo No. 63 Compliance Packet for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'CHED Memorandum No. 63, Series of 2017 Requirements', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CHED Memo No. 63 Compliance Packet for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(36, 'SSC-REQ-0E7DF3FBC572', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Executives', 7, '24-74935@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 2, 'pending', '2026-12-05 19:15:34', 'Ferrer, Carla Jane, Ramos', 'Executive Officers', 'Auditor', 'Minutes of the Meeting', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Official Minutes of the Executive Board Meeting regarding HANDOG', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(37, 'SSC-REQ-9E12D42709E4', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommDRRM', 203, '23-71670@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Cargado, Jan Gabriel, Ilao', 'Executive Committee', 'CommDRRM Head', 'Copy of the Approved Plan of Activity', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Submission of Approved Plan of Activity for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 'SSC-REQ-592A3102382B', 'KALINGA: Community Outreach and Literacy Drive', NULL, 176, 'eunice.vidal@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Vidal, Eunice, Villanueva', 'College Governors', '', 'Memorandum', 'KALINGA: Community Outreach and Literacy Drive', 'Official Call for Participation and Guidelines for KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 'SSC-REQ-89549444C38B', 'ALAB: Intramural Sports and Wellness Festival', 'CommAIRS', 14, '25-70745@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Magno, Matt Jezrel, Pabiran', 'Executive Committee', 'CommAIRS Head', 'Off-Campus Conduct of Activity', 'ALAB: Intramural Sports and Wellness Festival', 'Permit to Conduct Off-Campus Activity for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 'SSC-REQ-B436FFE02861', 'KALINGA: Community Outreach and Literacy Drive', 'CommVIDTO', 184, '24-77076@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Javierto, Daniella Emmanuelle, Dela Rama', 'Executive Committee', 'CommVIDTO Head', 'Minutes of the Meeting', 'KALINGA: Community Outreach and Literacy Drive', 'Official Minutes of the Executive Board Meeting regarding KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 'SSC-REQ-2DED6D15CB76', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommVIDTO', 185, '26-77103@g.batstate-u.edu.ph', 'Institutional Endorsement of Student Delegates for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Catapang, Lorenzo Jarhed, Santos', 'Executive Committee', 'CommVIDTO Co-head', 'Endorsement Letter', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Institutional Endorsement of Student Delegates for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 'SSC-REQ-550EA2CEC838', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommSDG', 210, 'myckajulia.corpuz@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Corpuz, Mycka Julia, Bendicio', 'Executive Committee', 'CommSDG Co Head', 'Minutes of the Meeting', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 'SSC-REQ-BED9AE2D85B1', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'Executives', 3, '23-70259@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for HIRAYA', 2, 'pending', '2026-12-05 19:15:34', 'Derain, Mark Regan, Carandang', 'Executive Officers', 'VPIA (Vice President for Internal Affairs)', 'Memorandum', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'Official Call for Participation and Guidelines for HIRAYA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 'SSC-REQ-A0940975D4B4', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommSDG', 209, '25-73335@g.batstate-u.edu.ph', 'CHED Memo No. 63 Compliance Packet for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'De Paz, Jozea Joy Angeli Salanatin', 'Executive Committee', 'CommSDG Head', 'CHED Memorandum No. 63, Series of 2017 Requirements', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CHED Memo No. 63 Compliance Packet for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 'SSC-REQ-87EA997DFA0C', 'ALAB: Intramural Sports and Wellness Festival', 'CommVIDTO', 184, '24-77076@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Javierto, Daniella Emmanuelle, Dela Rama', 'Executive Committee', 'CommVIDTO Head', 'Request Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Request for Venue Reservation and Logistics Support for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(46, 'SSC-REQ-79D6033C7535', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'CommCAP', 178, '23-76101@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Beltran, Stephanie, Rivera', 'Executive Committee', 'CommCAP Co Head', 'Off-Campus Conduct of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Permit to Conduct Off-Campus Activity for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 'SSC-REQ-DEEE919B7B5D', 'KALINGA: Community Outreach and Literacy Drive', 'CommSDG', 210, 'myckajulia.corpuz@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Corpuz, Mycka Julia, Bendicio', 'Executive Committee', 'CommSDG Co Head', 'Narrative Report', 'KALINGA: Community Outreach and Literacy Drive', 'Post-Event Narrative Documentation of KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 'SSC-REQ-37C99261AF7F', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Executives', 5, '24-73629@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Balondo, Lance Josef, Carumba', 'Executive Officers', 'Finance Officer', 'Request Letter', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Request for Venue Reservation and Logistics Support for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 'SSC-REQ-A071FD4808B0', 'TANAW: Student Leaders\' Strategic Planning Summit', 'CommAACE', 191, '23-73314@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for TANAW', 2, 'pending', '2026-12-05 19:15:34', 'Dalisay, Zeus Andrei, Ferma', 'Executive Committee', 'CommAACE Head', 'Copy of the Approved Plan of Activity', 'TANAW: Student Leaders\' Strategic Planning Summit', 'Submission of Approved Plan of Activity for TANAW', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 'SSC-REQ-30D5A3CC4385', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommAACE', 197, '26-75987@g.batstate-u.edu.ph', 'Inter-Council Partnership and Co-Sponsorship for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Bachillar, Carl David Magsino', 'Executive Committee', 'CommAACE Member', 'Joint Resolution', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Inter-Council Partnership and Co-Sponsorship for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(51, 'SSC-REQ-117988B85F1A', 'KALINGA: Community Outreach and Literacy Drive', 'Executives', 3, '23-70259@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding KALINGA', 2, 'pending', '2026-12-05 19:15:34', 'Derain, Mark Regan, Carandang', 'Executive Officers', 'VPIA (Vice President for Internal Affairs)', 'Minutes of the Meeting', 'KALINGA: Community Outreach and Literacy Drive', 'Official Minutes of the Executive Board Meeting regarding KALINGA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 'SSC-REQ-1D7FA3142766', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Executives', 3, '23-70259@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Derain, Mark Regan, Carandang', 'Executive Officers', 'VPIA (Vice President for Internal Affairs)', 'Minutes of the Meeting', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Official Minutes of the Executive Board Meeting regarding SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 'SSC-REQ-6ED43D3EFC37', 'TANAW: Student Leaders\' Strategic Planning Summit', 'CommCAP', 178, '23-76101@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for TANAW', 2, 'pending', '2026-12-05 19:15:34', 'Beltran, Stephanie, Rivera', 'Executive Committee', 'CommCAP Co Head', 'In-Campus Conduct of Activity', 'TANAW: Student Leaders\' Strategic Planning Summit', 'Permit to Conduct In-Campus Event for TANAW', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 'SSC-REQ-C103062E91E5', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommCAP', 181, '26-73836@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Manaog, Thea Ysabel, Cabog', 'Executive Committee', 'CommCAP Member', 'Evaluation Report', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Participant Feedback and Impact Assessment Report for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(55, 'SSC-REQ-DEB2A166197E', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Executives', 13, '25-79132@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Binauhan, Lhenjamin, Pangindian', 'Executive Officers', 'Deputy Secretary General', 'Request Letter', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Request for Venue Reservation and Logistics Support for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(56, 'SSC-REQ-BDE6E05F0B51', 'TULAY: Student Grievance and Academic Consultation Assembly', 'CommDRRM', 204, '23-71012@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Manuel, Yam Ysabelle', 'Executive Committee', 'CommDRRM Co Head', 'Memorandum', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Official Call for Participation and Guidelines for TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(57, 'SSC-REQ-CEE348A5DB6B', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommSSG', 199, '23-77063@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Cortino, Angel Mae, Ramirez', 'Executive Committee', 'CommSSG Member', 'Minutes of the Meeting', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Official Minutes of the Executive Board Meeting regarding SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(58, 'SSC-REQ-6D0A33DB0F1B', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommVIDTO', 185, '26-77103@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Catapang, Lorenzo Jarhed, Santos', 'Executive Committee', 'CommVIDTO Co-head', 'Off-Campus Conduct of Activity', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Permit to Conduct Off-Campus Activity for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(59, 'SSC-REQ-DE5967F745EA', 'ALAB: Intramural Sports and Wellness Festival', NULL, 171, '23-77088@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Alvizo, Angel Mikaila, De Villa', 'College Governors', '', 'Request Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Request for Venue Reservation and Logistics Support for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(60, 'SSC-REQ-7523BE4E83EC', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommCAP', 178, '23-76101@g.batstate-u.edu.ph', 'CHED Memo No. 63 Compliance Packet for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Beltran, Stephanie, Rivera', 'Executive Committee', 'CommCAP Co Head', 'CHED Memorandum No. 63, Series of 2017 Requirements', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CHED Memo No. 63 Compliance Packet for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(61, 'SSC-REQ-F24340AC345A', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', NULL, 170, '25-73244@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Aguinaldo, Immanuel Arman, Lagrisola', 'College Governors', '', 'Memorandum', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Official Call for Participation and Guidelines for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(62, 'SSC-REQ-4618DECE38B8', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CommCAP', 181, '26-73836@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Manaog, Thea Ysabel, Cabog', 'Executive Committee', 'CommCAP Member', 'Memorandum', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Official Call for Participation and Guidelines for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(63, 'SSC-REQ-BF51A8A619A9', 'TANAW: Student Leaders\' Strategic Planning Summit', 'CommAIRS', 14, '25-70745@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for TANAW', 2, 'pending', '2026-12-05 19:15:34', 'Magno, Matt Jezrel, Pabiran', 'Executive Committee', 'CommAIRS Head', 'In-Campus Conduct of Activity', 'TANAW: Student Leaders\' Strategic Planning Summit', 'Permit to Conduct In-Campus Event for TANAW', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(64, 'SSC-REQ-AF646831BC0B', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Executives', 169, '25-76272@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Comia, Zedrick, Aquitania', 'Executive Officers', 'Public Relations Officer', 'Off-Campus Conduct of Activity', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Permit to Conduct Off-Campus Activity for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(65, 'SSC-REQ-0EDBF7ED4AB1', 'TULAY: Student Grievance and Academic Consultation Assembly', 'CommAACE', 193, '25-79153@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Cudiamat, Xyris Andrea, Alicante', 'Executive Committee', 'CommAACE Member', 'Copy of the Approved Plan of Activity', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Submission of Approved Plan of Activity for TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(66, 'SSC-REQ-17D651B0984E', 'KALINGA: Community Outreach and Literacy Drive', 'Executives', 6, '25-70913@g.batstate-u.edu.ph', 'Approval of KALINGA Implementation and Budget Allocation', 2, 'pending', '2026-12-05 19:15:34', 'Salanguit, Juliana Marie Cabasis', 'Executive Officers', 'Deputy Finance Officer', 'Executive/Board Resolution', 'KALINGA: Community Outreach and Literacy Drive', 'Approval of KALINGA Implementation and Budget Allocation', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(67, 'SSC-REQ-93A5415A7A93', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', NULL, 173, '23-74803@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Falces, Robbie Andrei, Del Valle', 'College Governors', '', 'Evaluation Report', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Participant Feedback and Impact Assessment Report for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(68, 'SSC-REQ-A78CB97F8F1C', 'ALAB: Intramural Sports and Wellness Festival', 'Executives', 7, '24-74935@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Ferrer, Carla Jane, Ramos', 'Executive Officers', 'Auditor', 'Minutes of the Meeting', 'ALAB: Intramural Sports and Wellness Festival', 'Official Minutes of the Executive Board Meeting regarding ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(69, 'SSC-REQ-7DCA235C2E2B', 'TANAW: Student Leaders\' Strategic Planning Summit', 'CommVIDTO', 188, '23-72780@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of TANAW', 2, 'pending', '2026-12-05 19:15:34', 'Zambal, Vivian Joy, Gomez', 'Executive Committee', 'CommVIDTO Member', 'Narrative Report', 'TANAW: Student Leaders\' Strategic Planning Summit', 'Post-Event Narrative Documentation of TANAW', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(70, 'SSC-REQ-DE8D88556BE8', 'TULAY: Student Grievance and Academic Consultation Assembly', 'CommVIDTO', 190, '25-75295@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Aquino, Baby James, Masangkay', 'Executive Committee', 'CommVIDTO Member', 'Narrative Report', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Post-Event Narrative Documentation of TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(71, 'SSC-REQ-C23D36B4A6ED', 'ALAB: Intramural Sports and Wellness Festival', 'CommVIDTO', 188, '23-72780@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Zambal, Vivian Joy, Gomez', 'Executive Committee', 'CommVIDTO Member', 'Memorandum', 'ALAB: Intramural Sports and Wellness Festival', 'Official Call for Participation and Guidelines for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(72, 'SSC-REQ-36DDA5DB4B4C', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 12, '24-79599@g.batstate-u.edu.ph', 'Institutional Endorsement of Student Delegates for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Pepino, Carl Steven, Tengco', 'Executive Officers', 'Secretary General', 'Endorsement Letter', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Institutional Endorsement of Student Delegates for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(73, 'SSC-REQ-ACE4E48F7268', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for SIGLA', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'In-Campus Conduct of Activity', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'Permit to Conduct In-Campus Event for SIGLA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(74, 'SSC-REQ-F1BEBE294246', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommAIRS', 15, '23-77983@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Salanguit, Cyrene Mae, Cabasis', 'Executive Committee', 'CommAIRS Member', 'Evaluation Report', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Participant Feedback and Impact Assessment Report for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(75, 'SSC-REQ-16B647B68956', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommVIDTO', 184, '24-77076@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Javierto, Daniella Emmanuelle, Dela Rama', 'Executive Committee', 'CommVIDTO Head', 'Request Letter', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(76, 'SSC-REQ-911512DE5125', 'ALAB: Intramural Sports and Wellness Festival', NULL, 170, '25-73244@g.batstate-u.edu.ph', 'Institutional Endorsement of Student Delegates for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Aguinaldo, Immanuel Arman, Lagrisola', 'College Governors', '', 'Endorsement Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Institutional Endorsement of Student Delegates for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(77, 'SSC-REQ-CA663B130324', 'ALAB: Intramural Sports and Wellness Festival', 'Executives', 24, '23-79698@g.batstate-u.edu.ph', 'Approval of ALAB Implementation and Budget Allocation', 2, 'pending', '2026-12-05 19:15:34', 'Soriano, Jescelle Mae Sanchez', 'Executive Officers', 'Business Manager', 'Executive/Board Resolution', 'ALAB: Intramural Sports and Wellness Festival', 'Approval of ALAB Implementation and Budget Allocation', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(78, 'SSC-REQ-58AEEA841FD5', 'SINAG 2026: Freshmen Orientation and Campus Tour', NULL, 176, 'eunice.vidal@g.batstate-u.edu.ph', 'Approval of SINAG 2026 Implementation and Budget Allocation', 2, 'pending', '2026-12-05 19:15:34', 'Vidal, Eunice, Villanueva', 'College Governors', '', 'Executive/Board Resolution', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Approval of SINAG 2026 Implementation and Budget Allocation', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(79, 'SSC-REQ-6A1E870BB2EB', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 169, '25-76272@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Comia, Zedrick, Aquitania', 'Executive Officers', 'Public Relations Officer', 'Memorandum', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Official Call for Participation and Guidelines for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(80, 'SSC-REQ-4D3CBAAE6A3A', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of HIRAYA', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'Narrative Report', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'Post-Event Narrative Documentation of HIRAYA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(81, 'SSC-REQ-1A7D58AE02DC', 'TULAY: Student Grievance and Academic Consultation Assembly', NULL, 171, '23-77088@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Alvizo, Angel Mikaila, De Villa', 'College Governors', '', 'Minutes of the Meeting', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Official Minutes of the Executive Board Meeting regarding TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(82, 'SSC-REQ-9279AD7058B3', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommAACE', 194, '24-76970@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Zafra, Charlie, Ogerio', 'Executive Committee', 'CommAACE Member', 'Narrative Report', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Post-Event Narrative Documentation of SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(83, 'SSC-REQ-E09BEE84233E', 'LAKBAY: Industry Immersion and Career Readiness Forum', NULL, 171, '23-77088@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for LAKBAY', 2, 'pending', '2026-12-05 19:15:34', 'Alvizo, Angel Mikaila, De Villa', 'College Governors', '', 'Memorandum', 'LAKBAY: Industry Immersion and Career Readiness Forum', 'Official Call for Participation and Guidelines for LAKBAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(84, 'SSC-REQ-562B9027354E', 'SINAG 2026: Freshmen Orientation and Campus Tour', NULL, 176, 'eunice.vidal@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Vidal, Eunice, Villanueva', 'College Governors', '', 'Evaluation Report', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Participant Feedback and Impact Assessment Report for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(85, 'SSC-REQ-D73CC255C1CC', 'TULAY: Student Grievance and Academic Consultation Assembly', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'Off-Campus Conduct of Activity', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Permit to Conduct Off-Campus Activity for TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(86, 'SSC-REQ-B3695302774C', 'ALAB: Intramural Sports and Wellness Festival', 'CommSDG', 212, '25-78436@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Jedrick, Borromeo, Villanueva', 'Executive Committee', 'CommSDG Member', 'Request Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Request for Venue Reservation and Logistics Support for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(87, 'SSC-REQ-39C7624F0267', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'CommSDG', 209, '25-73335@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SIGLA', 2, 'pending', '2026-12-05 19:15:34', 'De Paz, Jozea Joy Angeli Salanatin', 'Executive Committee', 'CommSDG Head', 'Minutes of the Meeting', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'Official Minutes of the Executive Board Meeting regarding SIGLA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(88, 'SSC-REQ-6C237B71D39B', 'ALAB: Intramural Sports and Wellness Festival', 'CommPROL', 28, '26-72633@g.batstate-u.edu.ph', 'Permit to Conduct Off-Campus Activity for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'De Verla, Aldrin, Tabuena', 'Executive Committee', 'CommPROL Member', 'Off-Campus Conduct of Activity', 'ALAB: Intramural Sports and Wellness Festival', 'Permit to Conduct Off-Campus Activity for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(89, 'SSC-REQ-CAC4171DE613', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'Request Letter', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Request for Venue Reservation and Logistics Support for SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(90, 'SSC-REQ-EFF89F8A1AF4', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', NULL, 170, '25-73244@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for HANDOG', 2, 'pending', '2026-12-05 19:15:34', 'Aguinaldo, Immanuel Arman, Lagrisola', 'College Governors', '', 'Request Letter', 'HANDOG: Pamaskong Handog sa Komunidad Gift-Giving Drive', 'Request for Venue Reservation and Logistics Support for HANDOG', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(91, 'SSC-REQ-6745728FA0C0', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'CommDRRM', 205, '24-74254@g.batstate-u.edu.ph', 'Post-Event Narrative Documentation of HIRAYA', 2, 'pending', '2026-12-05 19:15:34', 'Pareja, Niña Patricia , Holgado', 'Executive Committee', 'CommDRRM Member', 'Narrative Report', 'HIRAYA: Mental Health Awareness and Peer Support Week', 'Post-Event Narrative Documentation of HIRAYA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(92, 'SSC-REQ-9AE38268031B', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 7, '24-74935@g.batstate-u.edu.ph', 'Approval of SINAG 2026 Implementation and Budget Allocation', 2, 'pending', '2026-12-05 19:15:34', 'Ferrer, Carla Jane, Ramos', 'Executive Officers', 'Auditor', 'Executive/Board Resolution', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Approval of SINAG 2026 Implementation and Budget Allocation', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(93, 'SSC-REQ-69D147EE079E', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Executives', 5, '24-73629@g.batstate-u.edu.ph', 'Approval of SAGISAG 2.0 Implementation and Budget Allocation', 2, 'pending', '2026-12-05 19:15:34', 'Balondo, Lance Josef, Carumba', 'Executive Officers', 'Finance Officer', 'Executive/Board Resolution', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Approval of SAGISAG 2.0 Implementation and Budget Allocation', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(94, 'SSC-REQ-E5707FA36E12', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Executives', 13, '25-79132@g.batstate-u.edu.ph', 'Official Call for Participation and Guidelines for TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Binauhan, Lhenjamin, Pangindian', 'Executive Officers', 'Deputy Secretary General', 'Memorandum', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Official Call for Participation and Guidelines for TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(95, 'SSC-REQ-0B21BF2FD9F0', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommSDG', 212, '25-78436@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'Jedrick, Borromeo, Villanueva', 'Executive Committee', 'CommSDG Member', 'Request Letter', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Request for Venue Reservation and Logistics Support for SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(96, 'SSC-REQ-E5C3D1022056', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'CommCREL', 8, '23-74163@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SIBOL', 2, 'pending', '2026-12-05 19:15:34', 'De Torres, Kristine, Panaligan', 'Executive Committee', 'CommCREL Head', 'Minutes of the Meeting', 'SIBOL: Environmental Sustainability and Coastal Cleanup', 'Official Minutes of the Executive Board Meeting regarding SIBOL', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(97, 'SSC-REQ-C6B8BDA71078', 'TULAY: Student Grievance and Academic Consultation Assembly', NULL, 174, '24-78437@g.batstate-u.edu.ph', 'Permit to Conduct In-Campus Event for TULAY', 2, 'pending', '2026-12-05 19:15:34', 'Pulido, Pzyrell Shayne, Bautista', 'College Governors', '', 'In-Campus Conduct of Activity', 'TULAY: Student Grievance and Academic Consultation Assembly', 'Permit to Conduct In-Campus Event for TULAY', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(98, 'SSC-REQ-FECCAB2A1C81', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Executives', 7, '24-74935@g.batstate-u.edu.ph', 'Inter-Council Partnership and Co-Sponsorship for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Ferrer, Carla Jane, Ramos', 'Executive Officers', 'Auditor', 'Joint Resolution', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Inter-Council Partnership and Co-Sponsorship for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(99, 'SSC-REQ-212915DE6D3F', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Executives', 3, '23-70259@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Derain, Mark Regan, Carandang', 'Executive Officers', 'VPIA (Vice President for Internal Affairs)', 'Copy of the Approved Plan of Activity', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Submission of Approved Plan of Activity for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(100, 'SSC-REQ-4DDC164DA913', 'ALAB: Intramural Sports and Wellness Festival', 'CommPROL', 25, '24-76491@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Tabiolo, Jean Clouie, Mendoza', 'Executive Committee', 'CommPROL Head', 'Minutes of the Meeting', 'ALAB: Intramural Sports and Wellness Festival', 'Official Minutes of the Executive Board Meeting regarding ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(101, 'SSC-REQ-7169BCD68C64', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'CommAIRS', 14, '25-70745@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for SAGISAG 2.0', 2, 'pending', '2026-12-05 19:15:34', 'Magno, Matt Jezrel, Pabiran', 'Executive Committee', 'CommAIRS Head', 'Request Letter', 'SAGISAG 2.0: Symbolizing Aspirations for Growth, Identity, Service, and Genuine Leadership', 'Request for Venue Reservation and Logistics Support for SAGISAG 2.0', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(102, 'SSC-REQ-324FDD595D5C', 'ALAB: Intramural Sports and Wellness Festival', 'Executives', 24, '23-79698@g.batstate-u.edu.ph', 'Request for Venue Reservation and Logistics Support for ALAB', 2, 'pending', '2026-12-05 19:15:34', 'Soriano, Jescelle Mae Sanchez', 'Executive Officers', 'Business Manager', 'Request Letter', 'ALAB: Intramural Sports and Wellness Festival', 'Request for Venue Reservation and Logistics Support for ALAB', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(103, 'SSC-REQ-4E76DC13F5DF', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Executives', 13, '25-79132@g.batstate-u.edu.ph', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 2, 'pending', '2026-12-05 19:15:34', 'Binauhan, Lhenjamin, Pangindian', 'Executive Officers', 'Deputy Secretary General', 'Minutes of the Meeting', 'SINAG 2026: Freshmen Orientation and Campus Tour', 'Official Minutes of the Executive Board Meeting regarding SINAG 2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `dtn_requests` (`id`, `request_code`, `subject`, `committee_key`, `requester_id`, `requester_email`, `description`, `submitted_by`, `status`, `created_at`, `requestor_name`, `requestor_classification`, `requestor_position`, `document_type`, `project_title`, `purpose`, `privacy_consent`, `assigned_dtn`, `remarks`, `reviewed_by`, `reviewed_at`, `confirmation_sent_at`, `release_sent_at`, `rejection_sent_at`) VALUES
(104, 'SSC-REQ-375615E27A10', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'CommVIDTO', 188, '23-72780@g.batstate-u.edu.ph', 'Participant Feedback and Impact Assessment Report for LIKHA', 2, 'pending', '2026-12-05 19:15:34', 'Zambal, Vivian Joy, Gomez', 'Executive Committee', 'CommVIDTO Member', 'Evaluation Report', 'LIKHA: University-Wide Arts, Culture, and Music Exhibit', 'Participant Feedback and Impact Assessment Report for LIKHA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(105, 'SSC-REQ-8D606212EB14', 'SIGLA: Disaster Risk Reduction and First Aid Training', NULL, 172, '23-77556@g.batstate-u.edu.ph', 'Submission of Approved Plan of Activity for SIGLA', 2, 'pending', '2026-12-05 19:15:34', 'Lundag, Randen, Granados', 'College Governors', '', 'Copy of the Approved Plan of Activity', 'SIGLA: Disaster Risk Reduction and First Aid Training', 'Submission of Approved Plan of Activity for SIGLA', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dtn_sequences`
--

CREATE TABLE `dtn_sequences` (
  `sequence_year` smallint(5) UNSIGNED NOT NULL,
  `next_number` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dtn_sequences`
--

INSERT INTO `dtn_sequences` (`sequence_year`, `next_number`) VALUES
(2026, 11);

-- --------------------------------------------------------

--
-- Table structure for table `duty_events`
--

CREATE TABLE `duty_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `event_date` date NOT NULL,
  `venue` varchar(200) NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `updated_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `duty_events`
--

INSERT INTO `duty_events` (`id`, `event_name`, `event_date`, `venue`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(7, 'HALINA', '2026-09-05', 'University Gymnasium, BatStateU ARASOF-Nasugbu', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(8, 'TANGLAW', '2026-09-08', 'Campus Quadrangle & Audio-Visual Room (AVR)', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(9, 'SIKLAB', '2026-09-10', 'Student Center Function Hall', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(10, 'KALIKASAN', '2026-09-14', 'Nasugbu Bay Coastal Area, Brgy. Wawa', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(11, 'ARASOF CUP', '2026-09-17', 'CICS Computer Laboratory 1 & 2', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(12, 'TINIG', '2026-09-15', 'Campus Amphitheater', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(13, 'BAYANIHAN', '2026-09-18', 'SSC Office & Campus Main Gate Lobby', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(14, 'TECHTALK', '2026-09-21', 'Audio-Visual Room (AVR), Main Building', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(15, 'SINAG', '2026-09-24', 'Zoom / Online Virtual Platform', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(16, 'PAGSIBOL', '2026-09-28', 'Eco-Park & Campus Perimeter Grounds', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(17, 'LAWIN', '2026-09-26', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(18, 'NEGOSYO 101', '2026-09-29', 'Campus Covered Court & Promenade', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(19, 'ALAB', '2026-10-03', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(20, 'HIMIG', '2026-10-05', 'Culture and Arts Studio / AVR', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(21, 'GADGET CLINIC', '2026-10-07', 'CICS Lobby & Tech Hub', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(22, 'GURO KO', '2026-10-05', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(23, 'LAKAN AT LAKAMBINI', '2026-10-09', 'Student Center Multi-Purpose Hall', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(24, 'DUGO MO BUHAY KO', '2026-10-12', 'University Clinic & Covered Court', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(25, 'CODEFEST', '2026-10-15', 'CICS Innovation Hub & Computer Labs', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(26, 'KABABAIHAN', '2026-10-19', 'Audio-Visual Room (AVR)', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(27, 'PALAKASAN', '2026-10-17', 'University Grandstand & Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(28, 'FIRST AID 101', '2026-10-20', 'Campus Covered Court', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(29, 'SINING', '2026-10-24', 'Main Building Lobby & Exhibit Hall', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(30, 'AKLATAN', '2026-10-27', 'Nasugbu East Central School', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(31, 'LIGA', '2026-10-30', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(32, 'TAKOT-SINE', '2026-10-29', 'Audio-Visual Room (AVR)', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(33, 'UNDAS RELIEF', '2026-11-01', 'Nasugbu Public Cemetery & Highway Outpost', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(34, 'SALINLAHI', '2026-11-03', 'Student Center Exhibit Gallery', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(35, 'FINLIT', '2026-11-05', 'CABEIHM Function Room', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(36, 'KAAGAPAY', '2026-11-07', 'University Library Gazebo & Student Lounge', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(37, 'DEBATE CUP', '2026-11-06', 'CAS Lecture Hall & AVR', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(38, 'LAKBAY', '2026-11-08', 'BatStateU Pablo Borbon Campus, Batangas City', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(39, 'SAYAWIT', '2026-11-11', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(40, 'PANANALIKSIK', '2026-11-15', 'Audio-Visual Room (AVR) & Conference Rooms', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(41, 'BANTAY KALIKASAN', '2026-11-18', 'Campus Quadrangle', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(42, 'TULONG-DUNONG', '2026-11-15', 'Brgy. Bucana Community Learning Center', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(43, 'CYBER SAFE', '2026-11-17', 'Audio-Visual Room (AVR)', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(44, 'TINIG NG KABATAAN', '2026-11-21', 'Student Center Function Hall', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(45, 'KUSINA', '2026-11-23', 'CABEIHM Culinary & Hospitality Laboratory', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(46, 'LINGAP', '2026-11-25', 'Brgy. Banilad Covered Court, Nasugbu', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(47, 'PADAYON', '2026-11-22', 'Campus Quadrangle & Wellness Booths', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(48, 'HIBLA', '2026-11-24', 'Main Building Lobby & Exhibit Area', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(49, 'KARERA', '2026-11-28', 'Apacible Blvd. to BatStateU ARASOF Campus Gate', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(50, 'BAGWIS', '2026-11-30', 'Student Publication Office & AVR', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(51, 'SULONG', '2026-12-02', 'Student Center Function Hall (Ground Floor)', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(52, 'LIWANAG', '2026-11-29', 'Campus Quadrangle & Main Gate', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(53, 'AGHAM', '2026-12-01', 'CAS Science Laboratories & Covered Court', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(54, 'PAMASKONG HANDOG', '2026-12-03', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(55, 'TANAW', '2026-12-05', 'Student Center Function Hall', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12'),
(56, 'PASASALAMAT', '2026-12-07', 'University Gymnasium', 2, 2, '2026-12-05 19:45:12', '2026-12-05 19:45:12');

-- --------------------------------------------------------

--
-- Table structure for table `duty_event_logs`
--

CREATE TABLE `duty_event_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(50) NOT NULL COMMENT 'Examples: time_in, time_out, break_start, break_end',
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `event_timestamp` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `duty_event_members`
--

CREATE TABLE `duty_event_members` (
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fund_requests`
--

CREATE TABLE `fund_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_code` varchar(32) NOT NULL,
  `submitter_id` bigint(20) UNSIGNED NOT NULL,
  `submitter_email` varchar(254) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `event_name` varchar(180) NOT NULL,
  `complete_event_name` varchar(255) NOT NULL,
  `project_head_name` varchar(200) NOT NULL,
  `project_head_position` varchar(120) NOT NULL,
  `resolution_file` varchar(255) NOT NULL,
  `esignature_file` varchar(255) NOT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','released','rejected') NOT NULL DEFAULT 'pending',
  `review_remarks` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `confirmation_email_status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `confirmation_sent_at` datetime DEFAULT NULL,
  `notification_email_status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `notification_sent_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fund_requests`
--

INSERT INTO `fund_requests` (`id`, `request_code`, `submitter_id`, `submitter_email`, `total_amount`, `event_name`, `complete_event_name`, `project_head_name`, `project_head_position`, `resolution_file`, `esignature_file`, `privacy_consent`, `status`, `review_remarks`, `reviewed_by`, `reviewed_at`, `confirmation_email_status`, `confirmation_sent_at`, `notification_email_status`, `notification_sent_at`, `created_at`, `updated_at`) VALUES
(54, 'SSC-FRQ-20261205-P6WY', 175, '24-79473@g.batstate-u.edu.ph', 2000.00, 'HALINA', 'HALINA: Harmonizing ARASOFians Through Learning Inclusion and Aspiration', 'Prince Eljohn L. Ayo', 'CTE Governor', 'Reso_001_HALINA.pdf', 'esign_ayo.png', 1, 'released', NULL, 2, '2026-12-06 04:15:52', 'pending', NULL, 'failed', NULL, '2026-09-02 09:14:22', '2026-12-06 04:15:54'),
(55, 'SSC-FRQ-20261205-4Z5J', 194, '24-76970@g.batstate-u.edu.ph', 5500.00, 'TANGLAW', 'TANGLAW: Freshman Orientation and Campus Tour 2026', 'Charlie O. Zafra', 'CommAACE Member', 'Reso_002_TANGLAW.pdf', 'esign_zafra.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-04 14:30:10', '2026-12-06 03:43:03'),
(56, 'SSC-FRQ-20261205-NCO6', 6, '25-70913@g.batstate-u.edu.ph', 8200.50, 'SIKLAB', 'SIKLAB: Annual Student Leadership Training Seminar', 'Juliana Marie Cabasis Salanguit', 'Deputy Finance Officer', 'Reso_003_SIKLAB.pdf', 'esign_salanguit.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-05 11:05:45', '2026-12-06 03:43:03'),
(57, 'SSC-FRQ-20261205-QV0U', 203, '23-71670@g.batstate-u.edu.ph', 3450.00, 'KALIKASAN', 'KALIKASAN: Coastal Clean-Up Drive at Nasugbu Bay', 'Jan Gabriel I. Cargado', 'CommDRRM Head', 'Reso_004_KALIKASAN.pdf', 'esign_cargado.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-08 16:20:01', '2026-12-06 03:43:03'),
(58, 'SSC-FRQ-20261205-21GT', 7, '24-74935@g.batstate-u.edu.ph', 4000.00, 'ARASOF CUP', 'ARASOF CUP: Inter-Departmental Esports Tournament', 'Carla Jane R. Ferrer', 'Auditor', 'Reso_005_ARASOFCUP.pdf', 'esign_ferrer.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-10 10:12:33', '2026-12-06 03:43:03'),
(59, 'SSC-FRQ-20261205-CA9Z', 184, '24-77076@g.batstate-u.edu.ph', 2750.00, 'TINIG', 'TINIG: Open Mic and Acoustic Night for a Cause', 'Daniella Emmanuelle Dela Rama Javierto', 'CommVIDTO Head', 'Reso_006_TINIG.pdf', 'esign_javierto.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-12 13:45:19', '2026-12-06 03:43:03'),
(60, 'SSC-FRQ-20261205-WTEL', 14, '25-70745@g.batstate-u.edu.ph', 6000.00, 'BAYANIHAN', 'BAYANIHAN: Student Community Food Pantry Drive', 'Matt Jezrel P. Magno', 'CommAIRS Head', 'Reso_007_BAYANIHAN.pdf', 'esign_magno.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-14 08:50:40', '2026-12-06 03:43:03'),
(61, 'SSC-FRQ-20261205-YPV9', 178, '23-76101@g.batstate-u.edu.ph', 1800.00, 'TECHTALK', 'TECHTALK: Introduction to AI and Cloud Computing', 'Stephanie R. Beltran', 'CommCAP Co Head', 'Reso_008_TECHTALK.pdf', 'esign_beltran.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-16 15:11:05', '2026-12-06 03:43:03'),
(62, 'SSC-FRQ-20261205-SEQV', 176, 'eunice.vidal@g.batstate-u.edu.ph', 2500.00, 'SINAG', 'SINAG: Mental Health Awareness Webinar Series', 'Eunice V. Vidal', 'Laboratory School Governor', 'Reso_009_SINAG.pdf', 'esign_vidal.png', 1, 'released', NULL, 2, '2026-12-06 04:16:01', 'pending', NULL, 'failed', NULL, '2026-09-18 17:02:55', '2026-12-06 04:16:03'),
(63, 'SSC-FRQ-20261205-POLZ', 5, '24-73629@g.batstate-u.edu.ph', 3100.00, 'PAGSIBOL', 'PAGSIBOL: Campus Tree Planting Activity', 'Lance Josef C. Balondo', 'Finance Officer', 'Reso_010_PAGSIBOL.pdf', 'esign_balondo.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-21 09:33:12', '2026-12-06 03:43:03'),
(64, 'SSC-FRQ-20261205-4H79', 195, '24-77841@g.batstate-u.edu.ph', 4500.00, 'LAWIN', 'LAWIN: Varsity Athletes Send-Off Program', 'Faith B. Bacus', 'CommAACE Member', 'Reso_011_LAWIN.pdf', 'esign_bacus.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-23 11:48:29', '2026-12-06 03:43:03'),
(65, 'SSC-FRQ-20261205-YN0E', 17, '25-79279@g.batstate-u.edu.ph', 7000.00, 'NEGOSYO 101', 'NEGOSYO 101: Student Entrepreneurship Bazaar', 'Ara Kyla M. Locion', 'CommAIRS Member', 'Reso_012_NEGOSYO101.pdf', 'esign_locion.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-25 14:15:00', '2026-12-06 03:43:03'),
(66, 'SSC-FRQ-20261205-DXSG', 13, '25-79132@g.batstate-u.edu.ph', 1500.00, 'ALAB', 'ALAB: Red Spartan Cheerdance Auditions', 'Lhenjamin P. Binauhan', 'Deputy Secretary General', 'Reso_013_ALAB.pdf', 'esign_binauhan.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-28 10:05:18', '2026-12-06 03:43:03'),
(67, 'SSC-FRQ-20261205-GUBZ', 180, '24-78036@g.batstate-u.edu.ph', 3200.00, 'HIMIG', 'HIMIG: Campus Chorale Workshop and Showcase', 'Karyl Faye E. Bragado', 'CommCAP Member', 'Reso_014_HIMIG.pdf', 'esign_bragado.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-29 16:40:44', '2026-12-06 03:43:03'),
(68, 'SSC-FRQ-20261205-FZ01', 204, '23-71012@g.batstate-u.edu.ph', 1250.00, 'GADGET CLINIC', 'GADGET CLINIC: Free Laptop Cleaning and Troubleshooting', 'Yam Ysabelle Manuel', 'CommDRRM Co Head', 'Reso_015_GADGETCLINIC.pdf', 'esign_manuel.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-09-30 12:22:10', '2026-12-06 03:43:03'),
(69, 'SSC-FRQ-20261205-4HN9', 187, '23-76133@g.batstate-u.edu.ph', 6500.00, 'GURO KO', 'GURO KO: World Teachers Day Tribute Program', 'Annielou S. Albento', 'CommVIDTO Member', 'Reso_016_GUROKO.pdf', 'esign_albento.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-02 09:05:31', '2026-12-06 03:43:03'),
(70, 'SSC-FRQ-20261205-J8MR', 191, '23-73314@g.batstate-u.edu.ph', 9500.00, 'LAKAN AT LAKAMBINI', 'LAKAN AT LAKAMBINI: Pageant Screening and Photoshoot', 'Zeus Andrei F. Dalisay', 'CommAACE Head', 'Reso_017_LAKANATLAKAMBINI.pdf', 'esign_dalisay.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-05 13:19:47', '2026-12-06 03:43:04'),
(71, 'SSC-FRQ-20261205-Z9EU', 196, '26-75991@g.batstate-u.edu.ph', 4800.00, 'DUGO MO BUHAY KO', 'DUGO MO BUHAY KO: Campus-Wide Bloodletting Drive', 'Alexander B. Lasin', 'CommAACE Member', 'Reso_018_DUGOMOBUHAYKO.pdf', 'esign_lasin.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-07 15:55:02', '2026-12-06 03:43:04'),
(72, 'SSC-FRQ-20261205-A0M4', 210, 'myckajulia.corpuz@g.batstate-u.edu.ph', 8000.00, 'CODEFEST', 'CODEFEST: 12-Hour Collegiate Hackathon', 'Mycka Julia B. Corpuz', 'CommSDG Co Head', 'Reso_019_CODEFEST.pdf', 'esign_corpuz.png', 1, 'released', NULL, 2, '2026-12-06 04:16:10', 'pending', NULL, 'failed', NULL, '2026-10-09 10:40:15', '2026-12-06 04:16:12'),
(73, 'SSC-FRQ-20261205-SH83', 215, '25-73464@g.batstate-u.edu.ph', 3750.00, 'KABABAIHAN', 'KABABAIHAN: Gender and Development (GAD) Forum', 'Tristan Jaicel S. Garcia', 'CommSDG Member', 'Reso_020_KABABAIHAN.pdf', 'esign_garcia.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-12 11:30:22', '2026-12-06 03:43:04'),
(74, 'SSC-FRQ-20261205-8ZSX', 169, '25-76272@g.batstate-u.edu.ph', 12000.00, 'PALAKASAN', 'PALAKASAN: Intramurals Opening Ceremony', 'Zedrick A. Comia', 'Public Relations Officer', 'Reso_021_PALAKASAN.pdf', 'esign_comia.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-14 14:08:50', '2026-12-06 03:43:04'),
(75, 'SSC-FRQ-20261205-QBIR', 179, '24-70557@g.batstate-u.edu.ph', 4200.00, 'FIRST AID 101', 'FIRST AID 101: Disaster Preparedness and Basic Life Support', 'Kate Gabrielle L. Ferrer', 'CommCAP Member', 'Reso_022_FIRSTAID101.pdf', 'esign_ferrer.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-16 09:45:11', '2026-12-06 03:43:04'),
(76, 'SSC-FRQ-20261205-FWH7', 185, '26-77103@g.batstate-u.edu.ph', 2300.00, 'SINING', 'SINING: Digital Art and Poster Making Contest', 'Lorenzo Jarhed S. Catapang', 'CommVIDTO Co-head', 'Reso_023_SINING.pdf', 'esign_catapang.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-19 16:12:39', '2026-12-06 03:43:04'),
(77, 'SSC-FRQ-20261205-1OG2', 171, '23-77088@g.batstate-u.edu.ph', 2900.00, 'AKLATAN', 'AKLATAN: Book Donation Drive for Partner Elementary Schools', 'Angel Mikaila De Villa Alvizo', 'CAS Governor', 'Reso_024_AKLATAN.pdf', 'esign_alvizo.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-21 10:50:04', '2026-12-06 03:43:04'),
(78, 'SSC-FRQ-20261205-CJ8U', 214, '23-74553@g.batstate-u.edu.ph', 5000.00, 'LIGA', 'LIGA: Inter-College Basketball Tournament Finals', 'Jhon Ernest Radiosa Bituin', 'CommSDG Member', 'Reso_025_LIGA.pdf', 'esign_bituin.png', 1, 'released', NULL, 2, '2026-12-06 04:16:19', 'pending', NULL, 'failed', NULL, '2026-10-23 13:25:48', '2026-12-06 04:16:21'),
(79, 'SSC-FRQ-20261205-IEPM', 213, '25-70362@g.batstate-u.edu.ph', 3600.00, 'TAKOT-SINE', 'TAKOT-SINE: Halloween Short Film Festival', 'Danica S. Banoy', 'CommSDG Member', 'Reso_026_TAKOTSINE.pdf', 'esign_banoy.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-26 15:40:19', '2026-12-06 03:43:04'),
(80, 'SSC-FRQ-20261205-Y1L1', 4, '23-74736@g.batstate-u.edu.ph', 2800.00, 'UNDAS RELIEF', 'UNDAS RELIEF: Oplan Kaluluwa Traffic and First Aid Assistance', 'Saverah Jhoy H. Villafranca', 'Vice President for External Affairs', 'Reso_027_UNDASRELIEF.pdf', 'esign_villafranca.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-28 08:30:55', '2026-12-06 03:43:04'),
(81, 'SSC-FRQ-20261205-R0H7', 12, '24-79599@g.batstate-u.edu.ph', 4100.00, 'SALINLAHI', 'SALINLAHI: Indigenous Peoples Month Cultural Exhibit', 'Carl Steven T. Pepino', 'Secretary General', 'Reso_028_SALINLAHI.pdf', 'esign_pepino.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-29 11:15:30', '2026-12-06 03:43:04'),
(82, 'SSC-FRQ-20261205-PR4S', 27, '23-73079@g.batstate-u.edu.ph', 1950.00, 'FINLIT', 'FINLIT: Financial Literacy and Budgeting for Students', 'Dorina R. Cables', 'CommPROL Member', 'Reso_029_FINLIT.pdf', 'esign_cables.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-30 14:50:12', '2026-12-06 03:43:04'),
(83, 'SSC-FRQ-20261205-EIH3', 186, '24-73616@g.batstate-u.edu.ph', 3500.00, 'KAAGAPAY', 'KAAGAPAY: Midterm Exam Free Coffee and Study Hub', 'Aven Luke Kelly I. Salas', 'CommVIDTO Member', 'Reso_030_KAAGAPAY.pdf', 'esign_salas.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-10-31 16:05:10', '2026-12-06 03:43:04'),
(84, 'SSC-FRQ-20261205-6WVV', 192, '24-77122@g.batstate-u.edu.ph', 4750.00, 'DEBATE CUP', 'DEBATE CUP: ARASOF Parliamentary Debate Championship', 'Alwin B. Macalalad', 'CommAACE Co-Head', 'Reso_031_DEBATECUP.pdf', 'esign_macalalad.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-03 09:20:41', '2026-12-06 03:43:04'),
(85, 'SSC-FRQ-20261205-8JA4', 173, '23-74803@g.batstate-u.edu.ph', 11500.00, 'LAKBAY', 'LAKBAY: Student Leaders Benchmarking Trip', 'Robbie Andrei Del Valle Falces', 'CHS Governor', 'Reso_032_LAKBAY.pdf', 'esign_falces.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-04 13:10:09', '2026-12-06 03:43:04'),
(86, 'SSC-FRQ-20261205-6QY1', 24, '23-79698@g.batstate-u.edu.ph', 7500.00, 'SAYAWIT', 'SAYAWIT: Inter-Departmental Dance and Singing Showdown', 'Jescelle Mae Sanchez Soriano', 'Business Manager', 'Reso_033_SAYAWIT.pdf', 'esign_soriano.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-06 16:05:27', '2026-12-06 03:43:04'),
(87, 'SSC-FRQ-20261205-NQBM', 19, '24-73957@g.batstate-u.edu.ph', 5200.00, 'PANANALIKSIK', 'PANANALIKSIK: Undergraduate Research Colloquium', 'Julie Anne G. Esteron', 'CommFIMA Co-Head', 'Reso_034_PANANALIKSIK.pdf', 'esign_esteron.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-09 10:18:53', '2026-12-06 03:43:04'),
(88, 'SSC-FRQ-20261205-LJF3', 181, '26-73836@g.batstate-u.edu.ph', 2600.00, 'BANTAY KALIKASAN', 'BANTAY KALIKASAN: Zero-Waste Campus Campaign Kickoff', 'Thea Ysabel C. Manaog', 'CommCAP Member', 'Reso_035_BANTAYKALIKASAN.pdf', 'esign_manaog.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-11 14:42:16', '2026-12-06 03:43:04'),
(89, 'SSC-FRQ-20261205-16JI', 189, '23-72777@g.batstate-u.edu.ph', 3300.00, 'TULONG-DUNONG', 'TULONG-DUNONG: Free Tutorial Program for Grade Schoolers', 'Joana Marie S. Hernandez', 'CommVIDTO Member', 'Reso_036_TULONGDUNONG.pdf', 'esign_hernandez.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-12 11:55:00', '2026-12-06 03:43:04'),
(90, 'SSC-FRQ-20261205-HGOG', 170, '25-73244@g.batstate-u.edu.ph', 2100.00, 'CYBER SAFE', 'CYBER SAFE: Data Privacy and Anti-Scam Awareness Seminar', 'Immanuel Arman L. Aguinaldo', 'CABEIHM Governor', 'Reso_037_CYBERSAFE.pdf', 'esign_aguinaldo.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-13 15:30:44', '2026-12-06 03:43:04'),
(91, 'SSC-FRQ-20261205-Z2EO', 2, '24-71097@g.batstate-u.edu.ph', 3000.00, 'TINIG NG KABATAAN', 'TINIG NG KABATAAN: Student Town Hall and Policy Consultation', 'JC Zylene Castillo Villacrusis', 'President', 'Reso_038_TINIGNGKABATAAN.pdf', 'esign_villacrusis.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-16 09:40:12', '2026-12-06 03:43:04'),
(92, 'SSC-FRQ-20261205-30C0', 177, '24-78776@g.batstate-u.edu.ph', 4900.00, 'KUSINA', 'KUSINA: Culinary Arts Demo and Food Safety Workshop', 'Alfea Bernadette S. Bulasag', 'CommCAP Head', 'Reso_039_KUSINA.pdf', 'esign_bulasag.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-17 12:15:38', '2026-12-06 03:43:04'),
(93, 'SSC-FRQ-20261205-T527', 18, '24-76154@g.batstate-u.edu.ph', 6800.00, 'LINGAP', 'LINGAP: Medical and Dental Mission Support', 'Aleah Kyle G. Delos Santos', 'CommFIMA Head', 'Reso_040_LINGAP.pdf', 'esign_delossantos.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-18 16:50:21', '2026-12-06 03:43:04'),
(94, 'SSC-FRQ-20261205-PSF9', 8, '23-74163@g.batstate-u.edu.ph', 3850.00, 'PADAYON', 'PADAYON: Mental Wellness and Stress-Relief Fair', 'Kristine P. De Torres', 'CommCREL Head', 'Reso_041_PADAYON.pdf', 'esign_detorres.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-19 10:05:49', '2026-12-06 03:43:04'),
(95, 'SSC-FRQ-20261205-WT45', 174, '24-78437@g.batstate-u.edu.ph', 2700.00, 'HIBLA', 'HIBLA: Local Weaving and Handicrafts Exhibit', 'Pzyrell Shayne B. Pulido', 'CICS Governor', 'Reso_042_HIBLA.pdf', 'esign_pulido.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-20 14:25:17', '2026-12-06 03:43:04'),
(96, 'SSC-FRQ-20261205-6PQY', 188, '23-72780@g.batstate-u.edu.ph', 8500.00, 'KARERA', 'KARERA: Fun Run for Student Scholarship Fund', 'Vivian Joy G. Zambal', 'CommVIDTO Member', 'Reso_043_KARERA.pdf', 'esign_zambal.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-23 11:10:05', '2026-12-06 03:43:04'),
(97, 'SSC-FRQ-20261205-J2I2', 197, '26-75987@g.batstate-u.edu.ph', 2400.00, 'BAGWIS', 'BAGWIS: Campus Journalism and Layouting Workshop', 'Carl David Magsino Bachillar', 'CommAACE Member', 'Reso_044_BAGWIS.pdf', 'esign_bachillar.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-24 15:00:33', '2026-12-06 03:43:04'),
(98, 'SSC-FRQ-20261205-KM5N', 206, '24-71480@g.batstate-u.edu.ph', 3900.00, 'SULONG', 'SULONG: Persons with Disabilities (PWD) Inclusivity Summit', 'Lovely Jewel P. Civil', 'CommDRRM Member', 'Reso_045_SULONG.pdf', 'esign_civil.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-25 09:55:19', '2026-12-06 03:43:04'),
(99, 'SSC-FRQ-20261205-W0R1', 198, '25-79659@g.batstate-u.edu.ph', 10500.00, 'LIWANAG', 'LIWANAG: Campus Christmas Tree Lighting Preparations', 'Erich Juvelie B. Adiz', 'CommSSG Head', 'Reso_046_LIWANAG.pdf', 'esign_adiz.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-26 13:40:42', '2026-12-06 03:43:04'),
(100, 'SSC-FRQ-20261205-3B03', 209, '25-73335@g.batstate-u.edu.ph', 5600.00, 'AGHAM', 'AGHAM: Science and Innovation Exhibit 2026', 'Jozea Joy Angeli Salanatin De Paz', 'CommSDG Head', 'Reso_047_AGHAM.pdf', 'esign_depaz.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-27 16:15:28', '2026-12-06 03:43:04'),
(101, 'SSC-FRQ-20261205-510H', 172, '23-77556@g.batstate-u.edu.ph', 7200.00, 'PAMASKONG HANDOG', 'PAMASKONG HANDOG: Gift-Giving Drive for Janitorial Staff', 'Randen G. Lundag', 'CCJE Governor', 'Reso_048_PAMASKONGHANDOG.pdf', 'esign_lundag.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-28 10:30:11', '2026-12-06 03:43:04'),
(102, 'SSC-FRQ-20261205-HAUW', 25, '24-76491@g.batstate-u.edu.ph', 4300.00, 'TANAW', 'TANAW: Year-End SSC General Assembly and Evaluation', 'Jean Clouie M. Tabiolo', 'CommPROL Head', 'Reso_049_TANAW.pdf', 'esign_tabiolo.png', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-29 14:05:50', '2026-12-06 03:43:04'),
(103, 'SSC-FRQ-20261205-X0SO', 3, '23-70259@g.batstate-u.edu.ph', 5100.00, 'PASASALAMAT', 'PASASALAMAT: Volunteers Recognition and Thanksgiving Night', 'Mark Regan C. Derain', 'Vice President for Internal Affairs', 'Reso_050_PASASALAMAT.pdf', 'esign_derain.pdf', 1, 'pending', NULL, NULL, NULL, 'pending', NULL, 'pending', NULL, '2026-11-30 16:45:02', '2026-12-06 03:43:04');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `officer_id` bigint(20) UNSIGNED NOT NULL,
  `committee_key` varchar(32) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_remarks` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_key` char(64) NOT NULL,
  `attempted_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `attempt_key`, `attempted_at`) VALUES
(12, '093e26717b6b78c5aed260f249c33f205afbf375d78da5b07b8454887724bd1c', '2026-12-05 19:49:59'),
(13, '093e26717b6b78c5aed260f249c33f205afbf375d78da5b07b8454887724bd1c', '2026-12-05 19:50:03'),
(14, '093e26717b6b78c5aed260f249c33f205afbf375d78da5b07b8454887724bd1c', '2026-12-05 19:50:10'),
(9, '20fb7aa6bc966e88e9dcc3b023ed11522088031cb1dbbd17d89d76820204a2bb', '2026-12-05 19:47:57'),
(10, '20fb7aa6bc966e88e9dcc3b023ed11522088031cb1dbbd17d89d76820204a2bb', '2026-12-05 19:48:02'),
(11, '20fb7aa6bc966e88e9dcc3b023ed11522088031cb1dbbd17d89d76820204a2bb', '2026-12-05 19:48:12'),
(8, '85b34b823aec96ca0a672ec1c632d35021dd2bbba34cd9f8de646a82c80d4a24', '2026-12-05 17:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '20261206000000', 'App\\Database\\Migrations\\AddFundRequests', 'default', 'App', 1796490738, 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `permission_key` varchar(64) NOT NULL,
  `description` varchar(180) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`permission_key`, `description`) VALUES
('attendance.approve', 'Approve or reject attendance entry requests across all committees'),
('attendance.approve_committee', 'Approve or reject attendance entry requests for assigned committees'),
('attendance.manage_events', 'Create and update event schedules and assignments'),
('attendance.submit_any', 'Submit attendance for any directory officer'),
('attendance.submit_committee', 'Submit attendance for officers in assigned committees'),
('attendance.submit_self', 'Submit attendance for the signed-in user'),
('attendance.view_all', 'View attendance records across all committees'),
('attendance.view_committee', 'View attendance records for assigned committees'),
('dtn.review', 'Review and release document tracking number requests'),
('dtn.submit_any', 'Submit a document tracking request for any requester'),
('dtn.submit_committee', 'Submit a document tracking request for assigned committees'),
('dtn.submit_self', 'Submit a document tracking request for the signed-in user'),
('dtn.view_all', 'View all document tracking requests'),
('dtn.view_committee', 'View document tracking requests for assigned committees'),
('leave.review', 'Approve or reject leave requests across all committees'),
('leave.review_committee', 'Approve or reject leave requests filed under assigned committees'),
('leave.submit_any', 'Submit a leave request for any officer'),
('leave.submit_committee', 'Submit a leave request for officers in assigned committees'),
('leave.submit_self', 'Submit a leave request for the signed-in user'),
('leave.view_all', 'View leave requests across all committees'),
('leave.view_committee', 'View leave requests for assigned committees'),
('reports.view_all', 'View executive attendance reports across all committees'),
('reports.view_committee', 'View attendance reports for assigned committees');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_key` varchar(32) NOT NULL,
  `label` varchar(100) NOT NULL,
  `dashboard_access` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_key`, `label`, `dashboard_access`) VALUES
('adviser', 'Adviser', 1),
('committee_co_head', 'Committee Co-Head', 1),
('committee_head', 'Committee Head', 1),
('committee_member', 'Committee Member', 0),
('executive', 'Higher Executive', 1),
('governor', 'Governor', 0),
('higher_executive', 'Higher Executive', 1),
('officer', 'Council Officer', 0);

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_key` varchar(32) NOT NULL,
  `permission_key` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_key`, `permission_key`) VALUES
('adviser', 'attendance.approve'),
('adviser', 'attendance.manage_events'),
('adviser', 'attendance.submit_any'),
('adviser', 'attendance.submit_self'),
('adviser', 'attendance.view_all'),
('adviser', 'dtn.review'),
('adviser', 'dtn.submit_any'),
('adviser', 'dtn.submit_self'),
('adviser', 'dtn.view_all'),
('adviser', 'leave.review'),
('adviser', 'leave.submit_any'),
('adviser', 'leave.submit_self'),
('adviser', 'leave.view_all'),
('adviser', 'reports.view_all'),
('committee_co_head', 'attendance.submit_self'),
('committee_co_head', 'attendance.view_committee'),
('committee_co_head', 'dtn.submit_self'),
('committee_co_head', 'dtn.view_committee'),
('committee_co_head', 'leave.submit_self'),
('committee_co_head', 'leave.view_committee'),
('committee_co_head', 'reports.view_committee'),
('committee_head', 'attendance.submit_self'),
('committee_head', 'attendance.view_committee'),
('committee_head', 'dtn.submit_self'),
('committee_head', 'dtn.view_committee'),
('committee_head', 'leave.submit_self'),
('committee_head', 'leave.view_committee'),
('committee_head', 'reports.view_committee'),
('committee_member', 'attendance.submit_self'),
('committee_member', 'dtn.submit_self'),
('committee_member', 'leave.submit_self'),
('executive', 'attendance.approve_committee'),
('executive', 'attendance.manage_events'),
('executive', 'attendance.submit_committee'),
('executive', 'attendance.submit_self'),
('executive', 'attendance.view_committee'),
('executive', 'dtn.review'),
('executive', 'dtn.submit_committee'),
('executive', 'dtn.submit_self'),
('executive', 'dtn.view_committee'),
('executive', 'leave.review_committee'),
('executive', 'leave.submit_committee'),
('executive', 'leave.submit_self'),
('executive', 'leave.view_committee'),
('executive', 'reports.view_committee'),
('governor', 'attendance.submit_self'),
('governor', 'dtn.submit_self'),
('governor', 'leave.submit_self'),
('higher_executive', 'attendance.approve'),
('higher_executive', 'attendance.manage_events'),
('higher_executive', 'attendance.submit_any'),
('higher_executive', 'attendance.submit_self'),
('higher_executive', 'attendance.view_all'),
('higher_executive', 'dtn.review'),
('higher_executive', 'dtn.submit_any'),
('higher_executive', 'dtn.submit_self'),
('higher_executive', 'dtn.view_all'),
('higher_executive', 'leave.review'),
('higher_executive', 'leave.submit_any'),
('higher_executive', 'leave.submit_self'),
('higher_executive', 'leave.view_all'),
('higher_executive', 'reports.view_all');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seed_key` varchar(64) DEFAULT NULL,
  `name` varchar(160) NOT NULL,
  `email` varchar(254) NOT NULL,
  `role_key` varchar(32) NOT NULL,
  `position` varchar(160) NOT NULL,
  `directory_category` varchar(32) NOT NULL,
  `directory_order` smallint(5) UNSIGNED NOT NULL DEFAULT 32767,
  `tag_color` varchar(32) NOT NULL DEFAULT 'brandCyan',
  `icon` varchar(64) NOT NULL DEFAULT 'fa-user',
  `directory_visible` tinyint(1) NOT NULL DEFAULT 1,
  `password_hash` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `seed_key`, `name`, `email`, `role_key`, `position`, `directory_category`, `directory_order`, `tag_color`, `icon`, `directory_visible`, `password_hash`, `active`, `created_at`, `updated_at`) VALUES
(1, 'adv_bentir', 'Dr. Dyemnah Inasiah P. Bentir', 'dyemnahinasiah.bentir@g.batstate-u.edu.ph', 'adviser', 'Adviser', 'Adviser', 75, 'brandAmber', 'fa-user-tie', 1, '$2y$12$1zhqq3ghwzvdLI0Zjff8LuyXFx0rsdXpxdWz.pRRPcrzx3AzM8vuO', 1, '2026-12-03 14:41:35', '2026-12-05 14:36:42'),
(2, 'profile-2026-27-001', 'JC Zylene Castillo Villacrusis', '24-71097@g.batstate-u.edu.ph', 'higher_executive', 'President', 'Executives', 1, 'brandCyan', 'fa-crown', 1, '$2y$12$ayVahTeQTfHf7Slle4gfGusvHxAwjpPLf55rndvLGXmz9z2vEq1pu', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(3, 'profile-2026-27-002', 'Mark Regan Carandang Derain', '23-70259@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for Internal Affairs', 'Executives', 2, 'brandCyan', 'fa-crown', 1, '$2y$12$gYVazzAi802iVeNTcb4Ytu.saQQRmnmUvDCE4xZJH8E7ad1Je08aG', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(4, 'profile-2026-27-003', 'Saverah Jhoy H. Villafranca', '23-74736@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for External Affairs', 'Executives', 3, 'brandCyan', 'fa-crown', 1, '$2y$12$G3MoA2y4gqDL8In3AdgQq.wAPh13fFDKSCQAVKcXf2NB/xiXFhg5W', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(5, 'profile-2026-27-006', 'Lance Josef Carumba Balondo', '24-73629@g.batstate-u.edu.ph', 'executive', 'Finance Officer', 'Executives', 6, 'brandCyan', 'fa-crown', 1, '$2y$12$6/zExo4Cv6dR3dEpuOLwZOWKnr/5YGczohkmTVzrvmaNVWLpNmXjq', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(6, 'profile-2026-27-007', 'Juliana Marie Cabasis Salanguit', '25-70913@g.batstate-u.edu.ph', 'executive', 'Deputy Finance Officer', 'Executives', 7, 'brandCyan', 'fa-crown', 1, '$2y$12$MvvaJXe3ej9IgkF9CyEbFuNsfKN2F0OyHONtp6Z30dDi6lwU/Asmi', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(7, 'profile-2026-27-008', 'Carla Jane Ramos Ferrer', '24-74935@g.batstate-u.edu.ph', 'executive', 'Auditor', 'Executives', 8, 'brandCyan', 'fa-crown', 1, '$2y$12$aIVGNwTArMcqFCN2ujBXmuBntYr88CewbcJDzj.9YDKT5dh0RS5HK', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(8, 'profile-2026-27-032', 'Kristine Panaligan De Torres', '23-74163@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCREL', 32, 'brandTeal', 'fa-handshake', 1, '$2y$12$mJ7VbF.86BS.n0fhLfpZ5uMDPkCHa4ed1K3zm0kAuuRmQF2s9IHle', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(9, 'profile-2026-27-033', 'Mica Grace L. Rivera', '24-70272@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 33, 'brandTeal', 'fa-handshake', 1, '$2y$12$Up0GiZeAMD2Czo4bziMabu4cFrSxYjobS1L/.gg/beTkg.1as23cy', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(10, 'profile-2026-27-034', 'Alyssa Marie Barrera Collarin', '24-71936@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 34, 'brandTeal', 'fa-handshake', 1, '$2y$12$ejc87rKS6HuM4lInwh/HJ.jpWG6umalojxba6qcaB2AWl6aBW.gLC', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(11, 'profile-2026-27-035', 'Ma. Katrina Angeline Bautista Arada', '24-77395@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 35, 'brandTeal', 'fa-handshake', 1, '$2y$12$XhOojDWXcle2hdPzsUNjE.F1dBmaB6WbAfGPns/WD8mKKb4pXBQB2', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(12, 'profile-2026-27-004', 'Carl Steven Tengco Pepino', '24-79599@g.batstate-u.edu.ph', 'executive', 'Secretary General', 'Executives', 4, 'brandCyan', 'fa-crown', 1, '$2y$12$bg.p8sLC.1Y.1/drIarvUuz2yJfmxmBfqDighGs3s1WHrP6ivy3Gm', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(13, 'profile-2026-27-005', 'Lhenjamin Pangindian Binauhan', '25-79132@g.batstate-u.edu.ph', 'executive', 'Deputy Secretary General', 'Executives', 5, 'brandCyan', 'fa-crown', 1, '$2y$12$0M2uaLzDegrYWmF7XmnGmOgeqIZ20Lw/VochddwxgzLJ/jI3olG9e', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(14, 'profile-2026-27-053', 'Matt Jezrel Pabiran Magno', '25-70745@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAIRS', 53, 'brandCyan', 'fa-folder-tree', 1, '$2y$12$pGqlINQ0vQMpz25Di6no5O7WyEit70kW2Pc0XEWpYu9AfucE2bskK', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(15, 'profile-2026-27-054', 'Cyrene Mae Cabasis Salanguit', '23-77983@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 54, 'brandCyan', 'fa-folder-tree', 1, '$2y$12$Cu.CPULzIeQqSVIq0buLC.a2o7HPf5/3.uUV3oW0VXxUWpM9XTc0C', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(16, 'profile-2026-27-055', 'Mira Kristen Mendoza Tams', '25-76881@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 55, 'brandCyan', 'fa-folder-tree', 1, '$2y$12$E8/0GIJfchbKOWgdczs3g.3UZDhiABDUlKsi9oWnbjtgrcZr70WeC', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(17, 'profile-2026-27-056', 'Ara Kyla Masongsong Locion', '25-79279@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 56, 'brandCyan', 'fa-folder-tree', 1, '$2y$12$D/P3AoCiGcqpJFCn7ly8ke3U/5rDgStLO2ORPsDRZJNPbMicZQXBW', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(18, 'profile-2026-27-047', 'Aleah Kyle Gomez Delos Santos', '24-76154@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommFIMA', 47, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$65Gnl0/2u74Kyd69oBgudeVzhqnFLS9nS7YUjiTcFDI528J3Nu9aC', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(19, 'profile-2026-27-048', 'Julie Anne Gumela Esteron', '24-73957@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommFIMA', 48, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$6aGAQSuxbbnrJtqkj5KN4ekWh6ohjHkIf.QUGGQYUa5QTc1C7KX.i', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(20, 'profile-2026-27-049', 'Ann Marielle Cabingan De Roxas', '23-78402@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 49, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$PdidkgRBOZS3n/insforRO.uLOjVTtplo.zheAZ8A.vzImIbBy2/S', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(21, 'profile-2026-27-050', 'Dame Andrei Garcia Panoy', '23-79590@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 50, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$MarHlNt/62vt568rEzcwQO95EjbajrVGEc.2FUUeDeGmIKZ3YK9M6', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(22, 'profile-2026-27-051', 'Zeth Ramzy Anchorez Pagcaliwagan', '23-78913@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 51, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$e1hR6Z/Y.83Y/TNZiDCcgu3lg/cNpN4jUXR3gw0Wr1JQMRWowhxdq', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(23, 'profile-2026-27-052', 'Roland Flores Rivera', '23-73217@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 52, 'brandOrange', 'fa-chart-pie', 1, '$2y$12$R8jqJgObaLto5t2aJy5b7Ob7fVzFbj6nosbtjE3dByYFjtNOMm7qi', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(24, 'profile-2026-27-010', 'Jescelle Mae Sanchez Soriano', '23-79698@g.batstate-u.edu.ph', 'executive', 'Business Manager', 'Executives', 10, 'brandCyan', 'fa-crown', 1, '$2y$12$mNuVJunG6rhgZ0mkBW8SXepx5vSXn.RrAOgxt5a8TNfGwOy0I6izi', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(25, 'profile-2026-27-043', 'Jean Clouie Mendoza Tabiolo', '24-76491@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommPROL', 43, 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$EebETkVhS5./hZHGdD98.eVKE4l/DpToiU5L/DJO0COoQfsFFsUwC', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(26, 'profile-2026-27-044', 'Jilleana Gonzaga Cabadin', '25-76248@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 44, 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$3qzCpOYwq1WsO9E92ie6WuFqol2BWCIYFH2jZpuc51B2EN1K2WbS6', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(27, 'profile-2026-27-045', 'Dorina Reyes Cables', '23-73079@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 45, 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$L8QbMWZ9LmR8qQs7ZKwicejMRMlmzR4LBp3n3bydeB5vj4bmds7Tq', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(28, 'profile-2026-27-046', 'Aldrin Tabuena De Verla', '26-72633@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 46, 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$PyehUB/gIFwM39Y8xfvrNu9wj3qvupO.3OKrDIc7cViJQw1Mxkuwu', 1, '2026-12-03 14:41:35', '2026-12-05 19:04:48'),
(169, 'profile-2026-27-009', 'Zedrick Aquitania Comia', '25-76272@g.batstate-u.edu.ph', 'executive', 'Public Relations Officer', 'Executives', 9, 'brandCyan', 'fa-crown', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(170, 'profile-2026-27-011', 'Immanuel Arman Lagrisola Aguinaldo', '25-73244@g.batstate-u.edu.ph', 'governor', 'CABEIHM Governor', 'Executives', 11, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(171, 'profile-2026-27-012', 'Angel Mikaila De Villa Alvizo', '23-77088@g.batstate-u.edu.ph', 'governor', 'CAS Governor', 'Executives', 12, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(172, 'profile-2026-27-013', 'Randen Granados Lundag', '23-77556@g.batstate-u.edu.ph', 'governor', 'CCJE Governor', 'Executives', 13, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(173, 'profile-2026-27-014', 'Robbie Andrei Del Valle Falces', '23-74803@g.batstate-u.edu.ph', 'governor', 'CHS Governor', 'Executives', 14, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(174, 'profile-2026-27-015', 'Pzyrell Shayne Bautista Pulido', '24-78437@g.batstate-u.edu.ph', 'governor', 'CICS Governor', 'Executives', 15, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(175, 'profile-2026-27-016', 'Prince Eljohn Lelis Ayo', '24-79473@g.batstate-u.edu.ph', 'governor', 'CTE Governor', 'Executives', 16, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(176, 'profile-2026-27-017', 'Eunice Villanueva Vidal', 'eunice.vidal@g.batstate-u.edu.ph', 'governor', 'Laboratory School Governor', 'Executives', 17, 'brandCyan', 'fa-crown', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(177, 'profile-2026-27-018', 'Alfea Bernadette Servandil Bulasag', '24-78776@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCAP', 18, 'brandTeal', 'fa-palette', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(178, 'profile-2026-27-019', 'Stephanie Rivera Beltran', '23-76101@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommCAP', 19, 'brandTeal', 'fa-palette', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(179, 'profile-2026-27-020', 'Kate Gabrielle Landicho Ferrer', '24-70557@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 20, 'brandTeal', 'fa-palette', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(180, 'profile-2026-27-021', 'Karyl Faye Espiritu Bragado', '24-78036@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 21, 'brandTeal', 'fa-palette', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(181, 'profile-2026-27-022', 'Thea Ysabel Cabog Manaog', '26-73836@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 22, 'brandTeal', 'fa-palette', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(182, 'profile-2026-27-023', 'Faris Sarmiento Ramos', '24-77840@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 23, 'brandTeal', 'fa-palette', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(183, 'profile-2026-27-024', 'Nataniel Mutas Mendoza', '26-77449@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 24, 'brandTeal', 'fa-palette', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(184, 'profile-2026-27-025', 'Daniella Emmanuelle Dela Rama Javierto', '24-77076@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommVIDTO', 25, 'brandCyan', 'fa-photo-film', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(185, 'profile-2026-27-026', 'Lorenzo Jarhed Santos Catapang', '26-77103@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommVIDTO', 26, 'brandCyan', 'fa-photo-film', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(186, 'profile-2026-27-027', 'Aven Luke Kelly Inumerable Salas', '24-73616@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 27, 'brandCyan', 'fa-photo-film', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(187, 'profile-2026-27-028', 'Annielou S. Albento', '23-76133@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 28, 'brandCyan', 'fa-photo-film', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(188, 'profile-2026-27-029', 'Vivian Joy Gomez Zambal', '23-72780@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 29, 'brandCyan', 'fa-photo-film', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(189, 'profile-2026-27-030', 'Joana Marie S. Hernandez', '23-72777@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 30, 'brandCyan', 'fa-photo-film', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(190, 'profile-2026-27-031', 'Baby James Masangkay Aquino', '25-75295@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 31, 'brandCyan', 'fa-photo-film', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(191, 'profile-2026-27-036', 'Zeus Andrei Ferma Dalisay', '23-73314@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAACE', 36, 'brandOrange', 'fa-calendar-days', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(192, 'profile-2026-27-037', 'Alwin B. Macalalad', '24-77122@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommAACE', 37, 'brandOrange', 'fa-calendar-days', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(193, 'profile-2026-27-038', 'Xyris Andrea Alicante Cudiamat', '25-79153@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 38, 'brandOrange', 'fa-calendar-days', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(194, 'profile-2026-27-039', 'Charlie Ogerio Zafra', '24-76970@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 39, 'brandOrange', 'fa-calendar-days', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(195, 'profile-2026-27-040', 'Faith B. Bacus', '24-77841@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 40, 'brandOrange', 'fa-calendar-days', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(196, 'profile-2026-27-041', 'Alexander B. Lasin', '26-75991@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 41, 'brandOrange', 'fa-calendar-days', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 19:04:48'),
(197, 'profile-2026-27-042', 'Carl David Magsino Bachillar', '26-75987@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 42, 'brandOrange', 'fa-calendar-days', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(198, 'profile-2026-27-057', 'Erich Juvelie Baral Adiz', '25-79659@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSSG', 57, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(199, 'profile-2026-27-058', 'Angel Mae Ramirez Cortino', '23-77063@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 58, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(200, 'profile-2026-27-059', 'Kim Nazaren Peru Mendoza', '23-74670@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 59, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(201, 'profile-2026-27-060', 'Jaydric M. Bituin', '23-79903@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 60, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(202, 'profile-2026-27-061', 'Shanaiah Stephanie B. Hernandez', '26-74396@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 61, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(203, 'profile-2026-27-062', 'Jan Gabriel Ilao Cargado', '23-71670@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommDRRM', 62, 'brandOrange', 'fa-shield-halved', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(204, 'profile-2026-27-063', 'Yam Ysabelle Manuel', '23-71012@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommDRRM', 63, 'brandOrange', 'fa-shield-halved', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(205, 'profile-2026-27-064', 'Niña Patricia Holgado Pareja', '24-74254@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 64, 'brandOrange', 'fa-shield-halved', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(206, 'profile-2026-27-065', 'Lovely Jewel Periodico Civil', '24-71480@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 65, 'brandOrange', 'fa-shield-halved', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(207, 'profile-2026-27-066', 'Jonathan Edgar Alvarez Rillo', '25-77092@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 66, 'brandOrange', 'fa-shield-halved', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(208, 'profile-2026-27-067', 'John Arvin Bayungam Perez', '24-71161@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 67, 'brandOrange', 'fa-shield-halved', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(209, 'profile-2026-27-068', 'Jozea Joy Angeli Salanatin De Paz', '25-73335@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSDG', 68, 'brandTeal', 'fa-seedling', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(210, 'profile-2026-27-069', 'Mycka Julia Bendicio Corpuz', 'myckajulia.corpuz@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommSDG', 69, 'brandTeal', 'fa-seedling', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(211, 'profile-2026-27-070', 'Kianna Jane Ramos Aquino', '24-71384@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 70, 'brandTeal', 'fa-seedling', 1, NULL, 1, '2026-12-05 14:36:42', '2026-12-05 20:00:17'),
(212, 'profile-2026-27-071', 'Borromeo Villanueva Jedrick', '25-78436@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 71, 'brandTeal', 'fa-seedling', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(213, 'profile-2026-27-072', 'Danica Serafica Banoy', '25-70362@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 72, 'brandTeal', 'fa-seedling', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(214, 'profile-2026-27-073', 'Jhon Ernest Radiosa Bituin', '23-74553@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 73, 'brandTeal', 'fa-seedling', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42'),
(215, 'profile-2026-27-074', 'Tristan Jaicel S. Garcia', '25-73464@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 74, 'brandTeal', 'fa-seedling', 1, NULL, 0, '2026-12-05 14:36:42', '2026-12-05 14:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_committees`
--

CREATE TABLE `user_committees` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `committee_key` varchar(32) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_committees`
--

INSERT INTO `user_committees` (`user_id`, `committee_key`, `is_primary`) VALUES
(1, 'Adviser', 1),
(2, 'Executives', 1),
(3, 'CommAACE', 0),
(3, 'CommSDG', 0),
(3, 'Executives', 1),
(4, 'CommCREL', 0),
(4, 'CommDRRM', 0),
(4, 'CommSSG', 0),
(4, 'Executives', 1),
(5, 'CommCREL', 0),
(5, 'Executives', 1),
(6, 'CommCREL', 0),
(6, 'Executives', 1),
(7, 'CommCREL', 0),
(7, 'Executives', 1),
(8, 'CommCREL', 1),
(9, 'CommCREL', 1),
(10, 'CommCREL', 1),
(11, 'CommCREL', 1),
(12, 'CommAIRS', 0),
(12, 'Executives', 1),
(13, 'CommAIRS', 0),
(13, 'Executives', 1),
(14, 'CommAIRS', 1),
(15, 'CommAIRS', 1),
(16, 'CommAIRS', 1),
(17, 'CommAIRS', 1),
(18, 'CommFIMA', 1),
(19, 'CommFIMA', 1),
(20, 'CommFIMA', 1),
(21, 'CommFIMA', 1),
(22, 'CommFIMA', 1),
(23, 'CommFIMA', 1),
(24, 'CommPROL', 0),
(24, 'Executives', 1),
(25, 'CommPROL', 1),
(26, 'CommPROL', 1),
(27, 'CommPROL', 1),
(28, 'CommPROL', 1),
(169, 'Executives', 1),
(170, 'Executives', 1),
(171, 'Executives', 1),
(172, 'Executives', 1),
(173, 'Executives', 1),
(174, 'Executives', 1),
(175, 'Executives', 1),
(176, 'Executives', 1),
(177, 'CommCAP', 1),
(178, 'CommCAP', 1),
(179, 'CommCAP', 1),
(180, 'CommCAP', 1),
(181, 'CommCAP', 1),
(182, 'CommCAP', 1),
(183, 'CommCAP', 1),
(184, 'CommVIDTO', 1),
(185, 'CommVIDTO', 1),
(186, 'CommVIDTO', 1),
(187, 'CommVIDTO', 1),
(188, 'CommVIDTO', 1),
(189, 'CommVIDTO', 1),
(190, 'CommVIDTO', 1),
(191, 'CommAACE', 1),
(192, 'CommAACE', 1),
(193, 'CommAACE', 1),
(194, 'CommAACE', 1),
(195, 'CommAACE', 1),
(196, 'CommAACE', 1),
(197, 'CommAACE', 1),
(198, 'CommSSG', 1),
(199, 'CommSSG', 1),
(200, 'CommSSG', 1),
(201, 'CommSSG', 1),
(202, 'CommSSG', 1),
(203, 'CommDRRM', 1),
(204, 'CommDRRM', 1),
(205, 'CommDRRM', 1),
(206, 'CommDRRM', 1),
(207, 'CommDRRM', 1),
(208, 'CommDRRM', 1),
(209, 'CommSDG', 1),
(210, 'CommSDG', 1),
(211, 'CommSDG', 1),
(212, 'CommSDG', 1),
(213, 'CommSDG', 1),
(214, 'CommSDG', 1),
(215, 'CommSDG', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_entry_requests`
--
ALTER TABLE `attendance_entry_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attendance_entry_status` (`status`,`created_at`),
  ADD KEY `idx_attendance_entry_officer` (`officer_id`,`status`,`created_at`),
  ADD KEY `fk_attendance_entry_submitter` (`submitted_by`),
  ADD KEY `fk_attendance_entry_reviewer` (`reviewed_by`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attendance_time` (`check_in_at`),
  ADD KEY `idx_attendance_officer_status` (`officer_id`,`status`,`check_in_at`),
  ADD KEY `idx_attendance_committee_lookup` (`officer_id`,`check_in_at`),
  ADD KEY `fk_attendance_logger` (`logged_by`);

--
-- Indexes for table `committees`
--
ALTER TABLE `committees`
  ADD PRIMARY KEY (`committee_key`);

--
-- Indexes for table `dtn_requests`
--
ALTER TABLE `dtn_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `request_code` (`request_code`),
  ADD UNIQUE KEY `uq_dtn_assigned_number` (`assigned_dtn`),
  ADD KEY `idx_dtn_created` (`created_at`),
  ADD KEY `idx_dtn_committee` (`committee_key`,`created_at`),
  ADD KEY `fk_dtn_requester` (`requester_id`),
  ADD KEY `fk_dtn_submitter` (`submitted_by`),
  ADD KEY `fk_dtn_reviewer` (`reviewed_by`);

--
-- Indexes for table `dtn_sequences`
--
ALTER TABLE `dtn_sequences`
  ADD PRIMARY KEY (`sequence_year`);

--
-- Indexes for table `duty_events`
--
ALTER TABLE `duty_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_name` (`event_name`),
  ADD KEY `idx_duty_events_date` (`event_date`),
  ADD KEY `fk_duty_events_creator` (`created_by`),
  ADD KEY `fk_duty_events_updater` (`updated_by`);

--
-- Indexes for table `duty_event_logs`
--
ALTER TABLE `duty_event_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_duty_event_logs_user_id` (`user_id`),
  ADD KEY `idx_duty_event_logs_event_timestamp` (`event_timestamp`);

--
-- Indexes for table `duty_event_members`
--
ALTER TABLE `duty_event_members`
  ADD PRIMARY KEY (`event_id`,`user_id`),
  ADD KEY `idx_duty_event_members_user` (`user_id`,`event_id`),
  ADD KEY `fk_duty_event_members_assigner` (`assigned_by`);

--
-- Indexes for table `fund_requests`
--
ALTER TABLE `fund_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fund_requests_code` (`request_code`),
  ADD KEY `idx_fund_requests_status_created` (`status`,`created_at`),
  ADD KEY `idx_fund_requests_submitter` (`submitter_id`,`created_at`),
  ADD KEY `idx_fund_requests_reviewer` (`reviewed_by`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_leave_status_created` (`status`,`created_at`),
  ADD KEY `fk_leave_officer` (`officer_id`),
  ADD KEY `fk_leave_committee` (`committee_key`),
  ADD KEY `fk_leave_submitter` (`submitted_by`),
  ADD KEY `idx_leave_reviewer` (`reviewed_by`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_attempt_key_time` (`attempt_key`,`attempted_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_key`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_key`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_key`,`permission_key`),
  ADD KEY `fk_role_permissions_permission` (`permission_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `seed_key` (`seed_key`),
  ADD KEY `fk_users_role` (`role_key`),
  ADD KEY `idx_users_active_role` (`active`,`role_key`),
  ADD KEY `idx_users_category` (`directory_category`);

--
-- Indexes for table `user_committees`
--
ALTER TABLE `user_committees`
  ADD PRIMARY KEY (`user_id`,`committee_key`),
  ADD KEY `idx_user_committees_committee` (`committee_key`,`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_entry_requests`
--
ALTER TABLE `attendance_entry_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `dtn_requests`
--
ALTER TABLE `dtn_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `duty_events`
--
ALTER TABLE `duty_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `duty_event_logs`
--
ALTER TABLE `duty_event_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fund_requests`
--
ALTER TABLE `fund_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=614;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_entry_requests`
--
ALTER TABLE `attendance_entry_requests`
  ADD CONSTRAINT `fk_attendance_entry_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_attendance_entry_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_attendance_entry_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `fk_attendance_logger` FOREIGN KEY (`logged_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_attendance_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `dtn_requests`
--
ALTER TABLE `dtn_requests`
  ADD CONSTRAINT `fk_dtn_committee` FOREIGN KEY (`committee_key`) REFERENCES `committees` (`committee_key`),
  ADD CONSTRAINT `fk_dtn_requester` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_dtn_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_dtn_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `duty_events`
--
ALTER TABLE `duty_events`
  ADD CONSTRAINT `fk_duty_events_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_duty_events_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `duty_event_logs`
--
ALTER TABLE `duty_event_logs`
  ADD CONSTRAINT `fk_duty_event_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `duty_event_members`
--
ALTER TABLE `duty_event_members`
  ADD CONSTRAINT `fk_duty_event_members_assigner` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_duty_event_members_event` FOREIGN KEY (`event_id`) REFERENCES `duty_events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_duty_event_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fund_requests`
--
ALTER TABLE `fund_requests`
  ADD CONSTRAINT `fk_fund_requests_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_fund_requests_submitter` FOREIGN KEY (`submitter_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `fk_leave_committee` FOREIGN KEY (`committee_key`) REFERENCES `committees` (`committee_key`),
  ADD CONSTRAINT `fk_leave_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_leave_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_leave_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_key`) REFERENCES `permissions` (`permission_key`),
  ADD CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_key`) REFERENCES `roles` (`role_key`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_key`) REFERENCES `roles` (`role_key`);

--
-- Constraints for table `user_committees`
--
ALTER TABLE `user_committees`
  ADD CONSTRAINT `fk_user_committees_committee` FOREIGN KEY (`committee_key`) REFERENCES `committees` (`committee_key`),
  ADD CONSTRAINT `fk_user_committees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
