-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 06:57 PM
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
('CommAIRS', 'Committee on Archival Information and Records Security', 'brandCyan', 'fa-folder-tree'),
('CommCREL', 'Committee on Community Relations and External Linkages', 'brandTeal', 'fa-handshake'),
('CommFIMA', 'Committee on Financial Management and Audit', 'brandOrange', 'fa-chart-pie'),
('CommPROL', 'Committee on Procurement and Logistics', 'brandAmber', 'fa-boxes-packing'),
('Executives', 'Higher Executive', 'brandCyan', 'fa-crown');

-- --------------------------------------------------------

--
-- Table structure for table `dtn_requests`
--

CREATE TABLE `dtn_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_code` varchar(32) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `committee_key` varchar(32) NOT NULL,
  `requester_id` bigint(20) UNSIGNED NOT NULL,
  `requester_email` varchar(254) NOT NULL,
  `description` text NOT NULL,
  `submitted_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('submitted','approved','rejected') NOT NULL DEFAULT 'submitted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dtn_sequences`
--

CREATE TABLE `dtn_sequences` (
  `sequence_year` smallint(5) UNSIGNED NOT NULL,
  `next_number` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('attendance.approve', 'Approve or reject attendance entry requests'),
('attendance.submit_any', 'Submit attendance for any directory officer'),
('attendance.submit_self', 'Submit attendance for the signed-in user'),
('attendance.view_all', 'View attendance records across all committees'),
('dtn.submit_any', 'Submit a document tracking request for any requester'),
('dtn.submit_self', 'Submit a document tracking request for the signed-in user'),
('dtn.view_all', 'View document tracking requests'),
('leave.submit_any', 'Submit a leave request for any officer'),
('leave.submit_self', 'Submit a leave request for the signed-in user'),
('leave.view_all', 'View leave requests across all committees'),
('reports.view_all', 'View executive attendance reports');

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
('adviser', 'Faculty Adviser', 1),
('executive', 'Higher Executive', 1),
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
('adviser', 'attendance.submit_any'),
('adviser', 'attendance.submit_self'),
('adviser', 'attendance.view_all'),
('adviser', 'dtn.submit_any'),
('adviser', 'dtn.submit_self'),
('adviser', 'dtn.view_all'),
('adviser', 'leave.submit_any'),
('adviser', 'leave.submit_self'),
('adviser', 'leave.view_all'),
('adviser', 'reports.view_all'),
('executive', 'attendance.approve'),
('executive', 'attendance.submit_any'),
('executive', 'attendance.submit_self'),
('executive', 'attendance.view_all'),
('executive', 'dtn.submit_any'),
('executive', 'dtn.submit_self'),
('executive', 'dtn.view_all'),
('executive', 'leave.submit_any'),
('executive', 'leave.submit_self'),
('executive', 'leave.view_all'),
('executive', 'reports.view_all'),
('officer', 'attendance.submit_self'),
('officer', 'dtn.submit_self'),
('officer', 'leave.submit_self');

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

INSERT INTO `users` (`id`, `seed_key`, `name`, `email`, `role_key`, `position`, `directory_category`, `tag_color`, `icon`, `directory_visible`, `password_hash`, `active`, `created_at`, `updated_at`) VALUES
(1, 'adv_bentir', 'Dr. Dyemnah Inasiah P. Bentir', 'dyemnahinasiah.bentir@g.batstate-u.edu.ph', 'adviser', 'Adviser', 'Adviser', 'brandAmber', 'fa-user-tie', 1, '$2y$12$1zhqq3ghwzvdLI0Zjff8LuyXFx0rsdXpxdWz.pRRPcrzx3AzM8vuO', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(2, 'exec_villacrusis', 'JC Zylene Castillo Villacrusis', '24-71097@g.batstate-u.edu.ph', 'executive', 'President', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$ayVahTeQTfHf7Slle4gfGusvHxAwjpPLf55rndvLGXmz9z2vEq1pu', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(3, 'exec_derain', 'Mark Regan Carandang Derain', '23-70259@g.batstate-u.edu.ph', 'executive', 'Vice President for Internal Affairs', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$gYVazzAi802iVeNTcb4Ytu.saQQRmnmUvDCE4xZJH8E7ad1Je08aG', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(4, 'exec_villafranca', 'Saverah Jhoy H. Villafranca', '23-74736@g.batstate-u.edu.ph', 'executive', 'Vice President for External Affairs', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$G3MoA2y4gqDL8In3AdgQq.wAPh13fFDKSCQAVKcXf2NB/xiXFhg5W', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(5, 'off_balondo', 'Lance Josef Carumba Balondo', '24-73629@g.batstate-u.edu.ph', 'officer', 'Finance Officer', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$6/zExo4Cv6dR3dEpuOLwZOWKnr/5YGczohkmTVzrvmaNVWLpNmXjq', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(6, 'off_salanguit_j', 'Juliana Marie Cabasis Salanguit', '25-70913@g.batstate-u.edu.ph', 'officer', 'Deputy Finance Officer', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$MvvaJXe3ej9IgkF9CyEbFuNsfKN2F0OyHONtp6Z30dDi6lwU/Asmi', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(7, 'off_ferrer', 'Carla Jane Ramos Ferrer', '24-74935@g.batstate-u.edu.ph', 'officer', 'Auditor', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$aIVGNwTArMcqFCN2ujBXmuBntYr88CewbcJDzj.9YDKT5dh0RS5HK', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(8, 'crel_detorres', 'Kristine Panaligan De Torres', '23-74163@g.batstate-u.edu.ph', 'officer', 'CommCREL Head', 'CommCREL', 'brandTeal', 'fa-handshake', 1, '$2y$12$mJ7VbF.86BS.n0fhLfpZ5uMDPkCHa4ed1K3zm0kAuuRmQF2s9IHle', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(9, 'crel_rivera', 'Mica Grace L. Rivera', '24-70272@g.batstate-u.edu.ph', 'officer', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$Up0GiZeAMD2Czo4bziMabu4cFrSxYjobS1L/.gg/beTkg.1as23cy', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(10, 'crel_collarin', 'Alyssa Marie Barrera Collarin', '24-71936@g.batstate-u.edu.ph', 'officer', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$ejc87rKS6HuM4lInwh/HJ.jpWG6umalojxba6qcaB2AWl6aBW.gLC', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(11, 'crel_arada', 'Ma. Katrina Angeline Bautista Arada', '24-77395@g.batstate-u.edu.ph', 'officer', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$XhOojDWXcle2hdPzsUNjE.F1dBmaB6WbAfGPns/WD8mKKb4pXBQB2', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(12, 'airs_pepino', 'Carl Steven Tengco Pepino', '24-79599@g.batstate-u.edu.ph', 'officer', 'Secretary General', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$bg.p8sLC.1Y.1/drIarvUuz2yJfmxmBfqDighGs3s1WHrP6ivy3Gm', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(13, 'airs_binauhan', 'Lhenjamin Pangindian Binauhan', '25-79132@g.batstate-u.edu.ph', 'officer', 'Deputy Secretary General', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$0M2uaLzDegrYWmF7XmnGmOgeqIZ20Lw/VochddwxgzLJ/jI3olG9e', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(14, 'airs_magno', 'Matt Jezrel Pabiran Magno', '25-70745@g.batstate-u.edu.ph', 'officer', 'CommAIRS Head', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$pGqlINQ0vQMpz25Di6no5O7WyEit70kW2Pc0XEWpYu9AfucE2bskK', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(15, 'airs_salanguit_c', 'Cyrene Mae Cabasis Salanguit', '23-77983@g.batstate-u.edu.ph', 'officer', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$Cu.CPULzIeQqSVIq0buLC.a2o7HPf5/3.uUV3oW0VXxUWpM9XTc0C', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(16, 'airs_tams', 'Mira Kristen Mendoza Tams', '25-76881@g.batstate-u.edu.ph', 'officer', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$E8/0GIJfchbKOWgdczs3g.3UZDhiABDUlKsi9oWnbjtgrcZr70WeC', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(17, 'airs_locion', 'Ara Kyla Masongsong Locion', '25-79279@g.batstate-u.edu.ph', 'officer', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$D/P3AoCiGcqpJFCn7ly8ke3U/5rDgStLO2ORPsDRZJNPbMicZQXBW', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(18, 'fima_delossantos', 'Aleah Kyle Gomez Delos Santos', '24-76154@g.batstate-u.edu.ph', 'officer', 'CommFIMA Head', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$65Gnl0/2u74Kyd69oBgudeVzhqnFLS9nS7YUjiTcFDI528J3Nu9aC', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(19, 'fima_esteron', 'Julie Anne Gumela Esteron', '24-73957@g.batstate-u.edu.ph', 'officer', 'CommFIMA Co-Head', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$6aGAQSuxbbnrJtqkj5KN4ekWh6ohjHkIf.QUGGQYUa5QTc1C7KX.i', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(20, 'fima_deroxas', 'Ann Marielle Cabingan De Roxas', '23-78402@g.batstate-u.edu.ph', 'officer', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$PdidkgRBOZS3n/insforRO.uLOjVTtplo.zheAZ8A.vzImIbBy2/S', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(21, 'fima_panoy', 'Dame Andrei Garcia Panoy', '23-79590@g.batstate-u.edu.ph', 'officer', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$MarHlNt/62vt568rEzcwQO95EjbajrVGEc.2FUUeDeGmIKZ3YK9M6', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(22, 'fima_pagcaliwagan', 'Zeth Ramzy Anchorez Pagcaliwagan', '23-78913@g.batstate-u.edu.ph', 'officer', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$e1hR6Z/Y.83Y/TNZiDCcgu3lg/cNpN4jUXR3gw0Wr1JQMRWowhxdq', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(23, 'fima_rivera', 'Roland Flores Rivera', '23-73217@g.batstate-u.edu.ph', 'officer', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$R8jqJgObaLto5t2aJy5b7Ob7fVzFbj6nosbtjE3dByYFjtNOMm7qi', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(24, 'prol_soriano', 'Jescelle Mae Sanchez Soriano', '23-79698@g.batstate-u.edu.ph', 'officer', 'Business Manager', 'CommPROL', 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$mNuVJunG6rhgZ0mkBW8SXepx5vSXn.RrAOgxt5a8TNfGwOy0I6izi', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(25, 'prol_tabiolo', 'Jean Clouie Mendoza Tabiolo', '24-76491@g.batstate-u.edu.ph', 'officer', 'CommPROL Head', 'CommPROL', 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$EebETkVhS5./hZHGdD98.eVKE4l/DpToiU5L/DJO0COoQfsFFsUwC', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(26, 'prol_cabadin', 'Jilleana Gonzaga Cabadin', '25-76248@g.batstate-u.edu.ph', 'officer', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$3qzCpOYwq1WsO9E92ie6WuFqol2BWCIYFH2jZpuc51B2EN1K2WbS6', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(27, 'prol_cables', 'Dorina Reyes Cables', '23-73079@g.batstate-u.edu.ph', 'officer', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$L8QbMWZ9LmR8qQs7ZKwicejMRMlmzR4LBp3n3bydeB5vj4bmds7Tq', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48'),
(28, 'prol_deverla', 'Aldrin Tabuena De Verla', '26-72633@g.batstate-u.edu.ph', 'officer', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$PyehUB/gIFwM39Y8xfvrNu9wj3qvupO.3OKrDIc7cViJQw1Mxkuwu', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:48');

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
(3, 'Executives', 1),
(4, 'CommCREL', 0),
(4, 'Executives', 1),
(5, 'CommCREL', 0),
(5, 'CommFIMA', 1),
(6, 'CommCREL', 0),
(6, 'CommFIMA', 1),
(7, 'CommCREL', 0),
(7, 'CommFIMA', 1),
(8, 'CommCREL', 1),
(9, 'CommCREL', 1),
(10, 'CommCREL', 1),
(11, 'CommCREL', 1),
(12, 'CommAIRS', 1),
(13, 'CommAIRS', 1),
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
(24, 'CommPROL', 1),
(25, 'CommPROL', 1),
(26, 'CommPROL', 1),
(27, 'CommPROL', 1),
(28, 'CommPROL', 1);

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
  ADD KEY `idx_dtn_created` (`created_at`),
  ADD KEY `idx_dtn_committee` (`committee_key`,`created_at`),
  ADD KEY `fk_dtn_requester` (`requester_id`),
  ADD KEY `fk_dtn_submitter` (`submitted_by`);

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
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_leave_status_created` (`status`,`created_at`),
  ADD KEY `fk_leave_officer` (`officer_id`),
  ADD KEY `fk_leave_committee` (`committee_key`),
  ADD KEY `fk_leave_submitter` (`submitted_by`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_attempt_key_time` (`attempt_key`,`attempted_at`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dtn_requests`
--
ALTER TABLE `dtn_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `duty_events`
--
ALTER TABLE `duty_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `duty_event_logs`
--
ALTER TABLE `duty_event_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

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
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `fk_leave_committee` FOREIGN KEY (`committee_key`) REFERENCES `committees` (`committee_key`),
  ADD CONSTRAINT `fk_leave_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`),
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
