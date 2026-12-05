-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 02:56 PM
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
('attendance.approve', 'Approve or reject attendance entry requests across all committees'),
('attendance.approve_committee', 'Approve or reject attendance entry requests for assigned committees'),
('attendance.submit_any', 'Submit attendance for any directory officer'),
('attendance.submit_committee', 'Submit attendance for officers in assigned committees'),
('attendance.submit_self', 'Submit attendance for the signed-in user'),
('attendance.view_all', 'View attendance records across all committees'),
('attendance.view_committee', 'View attendance records for assigned committees'),
('dtn.submit_any', 'Submit a document tracking request for any requester'),
('dtn.submit_committee', 'Submit a document tracking request for assigned committees'),
('dtn.submit_self', 'Submit a document tracking request for the signed-in user'),
('dtn.view_all', 'View all document tracking requests'),
('dtn.view_committee', 'View document tracking requests for assigned committees'),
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
('executive', 'Executive', 1),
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
('executive', 'attendance.submit_committee'),
('executive', 'attendance.submit_self'),
('executive', 'attendance.view_committee'),
('executive', 'dtn.submit_committee'),
('executive', 'dtn.submit_self'),
('executive', 'dtn.view_committee'),
('executive', 'leave.submit_committee'),
('executive', 'leave.submit_self'),
('executive', 'leave.view_committee'),
('executive', 'reports.view_committee'),
('governor', 'attendance.submit_self'),
('governor', 'dtn.submit_self'),
('governor', 'leave.submit_self'),
('higher_executive', 'attendance.approve'),
('higher_executive', 'attendance.submit_any'),
('higher_executive', 'attendance.submit_self'),
('higher_executive', 'attendance.view_all'),
('higher_executive', 'dtn.submit_any'),
('higher_executive', 'dtn.submit_self'),
('higher_executive', 'dtn.view_all'),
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

INSERT INTO `users` (`id`, `seed_key`, `name`, `email`, `role_key`, `position`, `directory_category`, `tag_color`, `icon`, `directory_visible`, `password_hash`, `active`, `created_at`, `updated_at`) VALUES
(1, 'adv_bentir', 'Dr. Dyemnah Inasiah P. Bentir', 'dyemnahinasiah.bentir@g.batstate-u.edu.ph', 'adviser', 'Adviser', 'Adviser', 'brandAmber', 'fa-user-tie', 1, '$2y$12$1zhqq3ghwzvdLI0Zjff8LuyXFx0rsdXpxdWz.pRRPcrzx3AzM8vuO', 1, '2026-12-03 14:41:35', '2026-12-03 16:54:47'),
(2, 'exec_villacrusis', 'JC Zylene Castillo Villacrusis', '24-71097@g.batstate-u.edu.ph', 'higher_executive', 'President', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$ayVahTeQTfHf7Slle4gfGusvHxAwjpPLf55rndvLGXmz9z2vEq1pu', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(3, 'exec_derain', 'Mark Regan Carandang Derain', '23-70259@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for Internal Affairs', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$gYVazzAi802iVeNTcb4Ytu.saQQRmnmUvDCE4xZJH8E7ad1Je08aG', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(4, 'exec_villafranca', 'Saverah Jhoy H. Villafranca', '23-74736@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for External Affairs', 'Executives', 'brandCyan', 'fa-crown', 1, '$2y$12$G3MoA2y4gqDL8In3AdgQq.wAPh13fFDKSCQAVKcXf2NB/xiXFhg5W', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(5, 'off_balondo', 'Lance Josef Carumba Balondo', '24-73629@g.batstate-u.edu.ph', 'executive', 'Finance Officer', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$6/zExo4Cv6dR3dEpuOLwZOWKnr/5YGczohkmTVzrvmaNVWLpNmXjq', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(6, 'off_salanguit_j', 'Juliana Marie Cabasis Salanguit', '25-70913@g.batstate-u.edu.ph', 'executive', 'Deputy Finance Officer', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$MvvaJXe3ej9IgkF9CyEbFuNsfKN2F0OyHONtp6Z30dDi6lwU/Asmi', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(7, 'off_ferrer', 'Carla Jane Ramos Ferrer', '24-74935@g.batstate-u.edu.ph', 'executive', 'Auditor', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$aIVGNwTArMcqFCN2ujBXmuBntYr88CewbcJDzj.9YDKT5dh0RS5HK', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(8, 'crel_detorres', 'Kristine Panaligan De Torres', '23-74163@g.batstate-u.edu.ph', 'committee_head', 'CommCREL Head', 'CommCREL', 'brandTeal', 'fa-handshake', 1, '$2y$12$mJ7VbF.86BS.n0fhLfpZ5uMDPkCHa4ed1K3zm0kAuuRmQF2s9IHle', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(9, 'crel_rivera', 'Mica Grace L. Rivera', '24-70272@g.batstate-u.edu.ph', 'committee_member', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$Up0GiZeAMD2Czo4bziMabu4cFrSxYjobS1L/.gg/beTkg.1as23cy', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(10, 'crel_collarin', 'Alyssa Marie Barrera Collarin', '24-71936@g.batstate-u.edu.ph', 'committee_member', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$ejc87rKS6HuM4lInwh/HJ.jpWG6umalojxba6qcaB2AWl6aBW.gLC', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(11, 'crel_arada', 'Ma. Katrina Angeline Bautista Arada', '24-77395@g.batstate-u.edu.ph', 'committee_member', 'CommCREL Member', 'CommCREL', 'brandTeal', 'fa-user', 1, '$2y$12$XhOojDWXcle2hdPzsUNjE.F1dBmaB6WbAfGPns/WD8mKKb4pXBQB2', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(12, 'airs_pepino', 'Carl Steven Tengco Pepino', '24-79599@g.batstate-u.edu.ph', 'executive', 'Secretary General', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$bg.p8sLC.1Y.1/drIarvUuz2yJfmxmBfqDighGs3s1WHrP6ivy3Gm', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(13, 'airs_binauhan', 'Lhenjamin Pangindian Binauhan', '25-79132@g.batstate-u.edu.ph', 'executive', 'Deputy Secretary General', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$0M2uaLzDegrYWmF7XmnGmOgeqIZ20Lw/VochddwxgzLJ/jI3olG9e', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(14, 'airs_magno', 'Matt Jezrel Pabiran Magno', '25-70745@g.batstate-u.edu.ph', 'committee_head', 'CommAIRS Head', 'CommAIRS', 'brandCyan', 'fa-folder-tree', 1, '$2y$12$pGqlINQ0vQMpz25Di6no5O7WyEit70kW2Pc0XEWpYu9AfucE2bskK', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(15, 'airs_salanguit_c', 'Cyrene Mae Cabasis Salanguit', '23-77983@g.batstate-u.edu.ph', 'committee_member', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$Cu.CPULzIeQqSVIq0buLC.a2o7HPf5/3.uUV3oW0VXxUWpM9XTc0C', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(16, 'airs_tams', 'Mira Kristen Mendoza Tams', '25-76881@g.batstate-u.edu.ph', 'committee_member', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$E8/0GIJfchbKOWgdczs3g.3UZDhiABDUlKsi9oWnbjtgrcZr70WeC', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(17, 'airs_locion', 'Ara Kyla Masongsong Locion', '25-79279@g.batstate-u.edu.ph', 'committee_member', 'CommAIRS Member', 'CommAIRS', 'brandCyan', 'fa-user', 1, '$2y$12$D/P3AoCiGcqpJFCn7ly8ke3U/5rDgStLO2ORPsDRZJNPbMicZQXBW', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(18, 'fima_delossantos', 'Aleah Kyle Gomez Delos Santos', '24-76154@g.batstate-u.edu.ph', 'committee_head', 'CommFIMA Head', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$65Gnl0/2u74Kyd69oBgudeVzhqnFLS9nS7YUjiTcFDI528J3Nu9aC', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(19, 'fima_esteron', 'Julie Anne Gumela Esteron', '24-73957@g.batstate-u.edu.ph', 'committee_co_head', 'CommFIMA Co-Head', 'CommFIMA', 'brandOrange', 'fa-chart-pie', 1, '$2y$12$6aGAQSuxbbnrJtqkj5KN4ekWh6ohjHkIf.QUGGQYUa5QTc1C7KX.i', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(20, 'fima_deroxas', 'Ann Marielle Cabingan De Roxas', '23-78402@g.batstate-u.edu.ph', 'committee_member', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$PdidkgRBOZS3n/insforRO.uLOjVTtplo.zheAZ8A.vzImIbBy2/S', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(21, 'fima_panoy', 'Dame Andrei Garcia Panoy', '23-79590@g.batstate-u.edu.ph', 'committee_member', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$MarHlNt/62vt568rEzcwQO95EjbajrVGEc.2FUUeDeGmIKZ3YK9M6', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(22, 'fima_pagcaliwagan', 'Zeth Ramzy Anchorez Pagcaliwagan', '23-78913@g.batstate-u.edu.ph', 'committee_member', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$e1hR6Z/Y.83Y/TNZiDCcgu3lg/cNpN4jUXR3gw0Wr1JQMRWowhxdq', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(23, 'fima_rivera', 'Roland Flores Rivera', '23-73217@g.batstate-u.edu.ph', 'committee_member', 'CommFIMA Member', 'CommFIMA', 'brandOrange', 'fa-user', 1, '$2y$12$R8jqJgObaLto5t2aJy5b7Ob7fVzFbj6nosbtjE3dByYFjtNOMm7qi', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(24, 'prol_soriano', 'Jescelle Mae Sanchez Soriano', '23-79698@g.batstate-u.edu.ph', 'executive', 'Business Manager', 'CommPROL', 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$mNuVJunG6rhgZ0mkBW8SXepx5vSXn.RrAOgxt5a8TNfGwOy0I6izi', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(25, 'prol_tabiolo', 'Jean Clouie Mendoza Tabiolo', '24-76491@g.batstate-u.edu.ph', 'committee_head', 'CommPROL Head', 'CommPROL', 'brandAmber', 'fa-boxes-packing', 1, '$2y$12$EebETkVhS5./hZHGdD98.eVKE4l/DpToiU5L/DJO0COoQfsFFsUwC', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(26, 'prol_cabadin', 'Jilleana Gonzaga Cabadin', '25-76248@g.batstate-u.edu.ph', 'committee_member', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$3qzCpOYwq1WsO9E92ie6WuFqol2BWCIYFH2jZpuc51B2EN1K2WbS6', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(27, 'prol_cables', 'Dorina Reyes Cables', '23-73079@g.batstate-u.edu.ph', 'committee_member', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$L8QbMWZ9LmR8qQs7ZKwicejMRMlmzR4LBp3n3bydeB5vj4bmds7Tq', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19'),
(28, 'prol_deverla', 'Aldrin Tabuena De Verla', '26-72633@g.batstate-u.edu.ph', 'committee_member', 'CommPROL Member', 'CommPROL', 'brandAmber', 'fa-user', 1, '$2y$12$PyehUB/gIFwM39Y8xfvrNu9wj3qvupO.3OKrDIc7cViJQw1Mxkuwu', 1, '2026-12-03 14:41:35', '2026-12-05 12:52:19');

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

-- Apply the 2026-2027 directory profile roster.
INSERT INTO roles (role_key, label, dashboard_access) VALUES
('adviser', 'Adviser', 1),
('committee_co_head', 'Committee Co-Head', 1),
('committee_head', 'Committee Head', 1),
('committee_member', 'Committee Member', 0),
('executive', 'Executive', 1),
('governor', 'Governor', 0),
('higher_executive', 'Higher Executive', 1),
('officer', 'Council Officer', 0)
ON DUPLICATE KEY UPDATE label = VALUES(label), dashboard_access = VALUES(dashboard_access);

INSERT INTO committees (committee_key, full_title, tag_color, icon) VALUES
('Executives', 'Higher Executive', 'brandCyan', 'fa-crown'),
('CommCAP', 'Committee on Creative Arts and Publications', 'brandTeal', 'fa-palette'),
('CommVIDTO', 'Committee on Video Documentation and Technical Operations', 'brandCyan', 'fa-photo-film'),
('CommCREL', 'Committee on Community Relations and External Linkages', 'brandTeal', 'fa-handshake'),
('CommAACE', 'Committee on Academic Affairs, Culture, and Events', 'brandOrange', 'fa-calendar-days'),
('CommPROL', 'Committee on Procurement and Logistics', 'brandAmber', 'fa-boxes-packing'),
('CommFIMA', 'Committee on Financial Management and Audit', 'brandOrange', 'fa-chart-pie'),
('CommAIRS', 'Committee on Archival Information and Records Security', 'brandCyan', 'fa-folder-tree'),
('CommSSG', 'Committee on Student Support and Grievances', 'brandAmber', 'fa-hand-holding-heart'),
('CommDRRM', 'Committee on Disaster Risk Reduction and Management', 'brandOrange', 'fa-shield-halved'),
('CommSDG', 'Committee on Sustainable Development Goals', 'brandTeal', 'fa-seedling')
ON DUPLICATE KEY UPDATE full_title = VALUES(full_title), tag_color = VALUES(tag_color), icon = VALUES(icon);

INSERT INTO users (seed_key, name, email, role_key, position, directory_category, directory_order, tag_color, icon, directory_visible, password_hash, active) VALUES
('profile-2026-27-001', 'JC Zylene Castillo Villacrusis', '24-71097@g.batstate-u.edu.ph', 'higher_executive', 'President', 'Executives', 1, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-002', 'Mark Regan Carandang Derain', '23-70259@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for Internal Affairs', 'Executives', 2, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-003', 'Saverah Jhoy H. Villafranca', '23-74736@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for External Affairs', 'Executives', 3, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-004', 'Carl Steven Tengco Pepino', '24-79599@g.batstate-u.edu.ph', 'executive', 'Secretary General', 'Executives', 4, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-005', 'Lhenjamin Pangindian Binauhan', '25-79132@g.batstate-u.edu.ph', 'executive', 'Deputy Secretary General', 'Executives', 5, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-006', 'Lance Josef Carumba Balondo', '24-73629@g.batstate-u.edu.ph', 'executive', 'Finance Officer', 'Executives', 6, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-007', 'Juliana Marie Cabasis Salanguit', '25-70913@g.batstate-u.edu.ph', 'executive', 'Deputy Finance Officer', 'Executives', 7, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-008', 'Carla Jane Ramos Ferrer', '24-74935@g.batstate-u.edu.ph', 'executive', 'Auditor', 'Executives', 8, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-009', 'Zedrick Aquitania Comia', '25-76272@g.batstate-u.edu.ph', 'executive', 'Public Relations Officer', 'Executives', 9, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-010', 'Jescelle Mae Sanchez Soriano', '23-79698@g.batstate-u.edu.ph', 'executive', 'Business Manager', 'Executives', 10, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-011', 'Immanuel Arman Lagrisola Aguinaldo', '25-73244@g.batstate-u.edu.ph', 'governor', 'CABEIHM Governor', 'Executives', 11, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-012', 'Angel Mikaila De Villa Alvizo', '23-77088@g.batstate-u.edu.ph', 'governor', 'CAS Governor', 'Executives', 12, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-013', 'Randen Granados Lundag', '23-77556@g.batstate-u.edu.ph', 'governor', 'CCJE Governor', 'Executives', 13, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-014', 'Robbie Andrei Del Valle Falces', '23-74803@g.batstate-u.edu.ph', 'governor', 'CHS Governor', 'Executives', 14, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-015', 'Pzyrell Shayne Bautista Pulido', '24-78437@g.batstate-u.edu.ph', 'governor', 'CICS Governor', 'Executives', 15, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-016', 'Prince Eljohn Lelis Ayo', '24-79473@g.batstate-u.edu.ph', 'governor', 'CTE Governor', 'Executives', 16, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-017', 'Eunice Villanueva Vidal', 'eunice.vidal@g.batstate-u.edu.ph', 'governor', 'Laboratory School Governor', 'Executives', 17, 'brandCyan', 'fa-crown', 1, NULL, 0),
('profile-2026-27-018', 'Alfea Bernadette Servandil Bulasag', '24-78776@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCAP', 18, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-019', 'Stephanie Rivera Beltran', '23-76101@g.batstate-u.edu.ph', 'committee_co_head', 'Co Head', 'CommCAP', 19, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-020', 'Kate Gabrielle Landicho Ferrer', '24-70557@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 20, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-021', 'Karyl Faye Espiritu Bragado', '24-78036@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 21, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-022', 'Thea Ysabel Cabog Manaog', '26-73836@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 22, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-023', 'Faris Sarmiento Ramos', '24-77840@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 23, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-024', 'Nataniel Mutas Mendoza', '26-77449@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 24, 'brandTeal', 'fa-palette', 1, NULL, 0),
('profile-2026-27-025', 'Daniella Emmanuelle Dela Rama Javierto', '24-77076@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommVIDTO', 25, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-026', 'Lorenzo Jarhed Santos Catapang', '26-77103@g.batstate-u.edu.ph', 'committee_co_head', 'Co-head', 'CommVIDTO', 26, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-027', 'Aven Luke Kelly Inumerable Salas', '24-73616@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 27, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-028', 'Annielou S. Albento', '23-76133@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 28, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-029', 'Vivian Joy Gomez Zambal', '23-72780@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 29, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-030', 'Joana Marie S. Hernandez', '23-72777@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 30, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-031', 'Baby James Masangkay Aquino', '25-75295@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 31, 'brandCyan', 'fa-photo-film', 1, NULL, 0),
('profile-2026-27-032', 'Kristine Panaligan De Torres', '23-74163@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCREL', 32, 'brandTeal', 'fa-handshake', 1, NULL, 0),
('profile-2026-27-033', 'Mica Grace L. Rivera', '24-70272@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 33, 'brandTeal', 'fa-handshake', 1, NULL, 0),
('profile-2026-27-034', 'Alyssa Marie Barrera Collarin', '24-71936@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 34, 'brandTeal', 'fa-handshake', 1, NULL, 0),
('profile-2026-27-035', 'Ma. Katrina Angeline Bautista Arada', '24-77395@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 35, 'brandTeal', 'fa-handshake', 1, NULL, 0),
('profile-2026-27-036', 'Zeus Andrei Ferma Dalisay', '23-73314@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAACE', 36, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-037', 'Alwin B. Macalalad', '24-77122@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommAACE', 37, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-038', 'Xyris Andrea Alicante Cudiamat', '25-79153@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 38, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-039', 'Charlie Ogerio Zafra', '24-76970@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 39, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-040', 'Faith B. Bacus', '24-77841@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 40, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-041', 'Alexander B. Lasin', '26-75991@g.batstat-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 41, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-042', 'Carl David Magsino Bachillar', '26-75987@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 42, 'brandOrange', 'fa-calendar-days', 1, NULL, 0),
('profile-2026-27-043', 'Jean Clouie Mendoza Tabiolo', '24-76491@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommPROL', 43, 'brandAmber', 'fa-boxes-packing', 1, NULL, 0),
('profile-2026-27-044', 'Jilleana Gonzaga Cabadin', '25-76248@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 44, 'brandAmber', 'fa-boxes-packing', 1, NULL, 0),
('profile-2026-27-045', 'Dorina Reyes Cables', '23-73079@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 45, 'brandAmber', 'fa-boxes-packing', 1, NULL, 0),
('profile-2026-27-046', 'Aldrin Tabuena De Verla', '26-72633@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 46, 'brandAmber', 'fa-boxes-packing', 1, NULL, 0),
('profile-2026-27-047', 'Aleah Kyle Gomez Delos Santos', '24-76154@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommFIMA', 47, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-048', 'Julie Anne Gumela Esteron', '24-73957@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommFIMA', 48, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-049', 'Ann Marielle Cabingan De Roxas', '23-78402@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 49, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-050', 'Dame Andrei Garcia Panoy', '23-79590@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 50, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-051', 'Zeth Ramzy Anchorez Pagcaliwagan', '23-78913@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 51, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-052', 'Roland Flores Rivera', '23-73217@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 52, 'brandOrange', 'fa-chart-pie', 1, NULL, 0),
('profile-2026-27-053', 'Matt Jezrel Pabiran Magno', '25-70745@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAIRS', 53, 'brandCyan', 'fa-folder-tree', 1, NULL, 0),
('profile-2026-27-054', 'Cyrene Mae Cabasis Salanguit', '23-77983@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 54, 'brandCyan', 'fa-folder-tree', 1, NULL, 0),
('profile-2026-27-055', 'Mira Kristen Mendoza Tams', '25-76881@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 55, 'brandCyan', 'fa-folder-tree', 1, NULL, 0),
('profile-2026-27-056', 'Ara Kyla Masongsong Locion', '25-79279@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 56, 'brandCyan', 'fa-folder-tree', 1, NULL, 0),
('profile-2026-27-057', 'Erich Juvelie Baral Adiz', '25-79659@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSSG', 57, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0),
('profile-2026-27-058', 'Angel Mae Ramirez Cortino', '23-77063@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 58, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0),
('profile-2026-27-059', 'Kim Nazaren Peru Mendoza', '23-74670@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 59, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0),
('profile-2026-27-060', 'Jaydric M. Bituin', '23-79903@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 60, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0),
('profile-2026-27-061', 'Shanaiah Stephanie B. Hernandez', '26-74396@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 61, 'brandAmber', 'fa-hand-holding-heart', 1, NULL, 0),
('profile-2026-27-062', 'Jan Gabriel Ilao Cargado', '23-71670@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommDRRM', 62, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-063', 'Yam Ysabelle Manuel', '23-71012@g.batstate-u.edu.ph', 'committee_co_head', 'Co Head', 'CommDRRM', 63, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-064', 'Niña Patricia Holgado Pareja', '24-74254@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 64, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-065', 'Lovely Jewel Periodico Civil', '24-71480@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 65, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-066', 'Jonathan Edgar Alvarez Rillo', '25-77092@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 66, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-067', 'John Arvin Bayungam Perez', '24-71161@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 67, 'brandOrange', 'fa-shield-halved', 1, NULL, 0),
('profile-2026-27-068', 'Jozea Joy Angeli Salanatin De Paz', '25-73335@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSDG', 68, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-069', 'Mycka Julia Bendicio Corpuz', 'myckajulia.corpuz@g.batstate-u.edu.ph', 'committee_co_head', 'Co Head', 'CommSDG', 69, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-070', 'Kianna Jane Ramos Aquino', '24-71384@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 70, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-071', 'Borromeo Villanueva Jedrick', '25-78436@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 71, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-072', 'Danica Serafica Banoy', '25-70362@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 72, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-073', 'Jhon Ernest Radiosa Bituin', '23-74553@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 73, 'brandTeal', 'fa-seedling', 1, NULL, 0),
('profile-2026-27-074', 'Tristan Jaicel S. Garcia', '25-73464@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 74, 'brandTeal', 'fa-seedling', 1, NULL, 0)
ON DUPLICATE KEY UPDATE name = VALUES(name), position = VALUES(position), directory_category = VALUES(directory_category), directory_order = VALUES(directory_order), tag_color = VALUES(tag_color), icon = VALUES(icon), directory_visible = 1;

UPDATE users SET directory_order = 75 WHERE email = 'dyemnahinasiah.bentir@g.batstate-u.edu.ph';

DELETE uc FROM user_committees uc JOIN users u ON u.id = uc.user_id WHERE u.email IN ('24-71097@g.batstate-u.edu.ph', '23-70259@g.batstate-u.edu.ph', '23-74736@g.batstate-u.edu.ph', '24-79599@g.batstate-u.edu.ph', '25-79132@g.batstate-u.edu.ph', '24-73629@g.batstate-u.edu.ph', '25-70913@g.batstate-u.edu.ph', '24-74935@g.batstate-u.edu.ph', '25-76272@g.batstate-u.edu.ph', '23-79698@g.batstate-u.edu.ph', '25-73244@g.batstate-u.edu.ph', '23-77088@g.batstate-u.edu.ph', '23-77556@g.batstate-u.edu.ph', '23-74803@g.batstate-u.edu.ph', '24-78437@g.batstate-u.edu.ph', '24-79473@g.batstate-u.edu.ph', 'eunice.vidal@g.batstate-u.edu.ph', '24-78776@g.batstate-u.edu.ph', '23-76101@g.batstate-u.edu.ph', '24-70557@g.batstate-u.edu.ph', '24-78036@g.batstate-u.edu.ph', '26-73836@g.batstate-u.edu.ph', '24-77840@g.batstate-u.edu.ph', '26-77449@g.batstate-u.edu.ph', '24-77076@g.batstate-u.edu.ph', '26-77103@g.batstate-u.edu.ph', '24-73616@g.batstate-u.edu.ph', '23-76133@g.batstate-u.edu.ph', '23-72780@g.batstate-u.edu.ph', '23-72777@g.batstate-u.edu.ph', '25-75295@g.batstate-u.edu.ph', '23-74163@g.batstate-u.edu.ph', '24-70272@g.batstate-u.edu.ph', '24-71936@g.batstate-u.edu.ph', '24-77395@g.batstate-u.edu.ph', '23-73314@g.batstate-u.edu.ph', '24-77122@g.batstate-u.edu.ph', '25-79153@g.batstate-u.edu.ph', '24-76970@g.batstate-u.edu.ph', '24-77841@g.batstate-u.edu.ph', '26-75991@g.batstat-u.edu.ph', '26-75987@g.batstate-u.edu.ph', '24-76491@g.batstate-u.edu.ph', '25-76248@g.batstate-u.edu.ph', '23-73079@g.batstate-u.edu.ph', '26-72633@g.batstate-u.edu.ph', '24-76154@g.batstate-u.edu.ph', '24-73957@g.batstate-u.edu.ph', '23-78402@g.batstate-u.edu.ph', '23-79590@g.batstate-u.edu.ph', '23-78913@g.batstate-u.edu.ph', '23-73217@g.batstate-u.edu.ph', '25-70745@g.batstate-u.edu.ph', '23-77983@g.batstate-u.edu.ph', '25-76881@g.batstate-u.edu.ph', '25-79279@g.batstate-u.edu.ph', '25-79659@g.batstate-u.edu.ph', '23-77063@g.batstate-u.edu.ph', '23-74670@g.batstate-u.edu.ph', '23-79903@g.batstate-u.edu.ph', '26-74396@g.batstate-u.edu.ph', '23-71670@g.batstate-u.edu.ph', '23-71012@g.batstate-u.edu.ph', '24-74254@g.batstate-u.edu.ph', '24-71480@g.batstate-u.edu.ph', '25-77092@g.batstate-u.edu.ph', '24-71161@g.batstate-u.edu.ph', '25-73335@g.batstate-u.edu.ph', 'myckajulia.corpuz@g.batstate-u.edu.ph', '24-71384@g.batstate-u.edu.ph', '25-78436@g.batstate-u.edu.ph', '25-70362@g.batstate-u.edu.ph', '23-74553@g.batstate-u.edu.ph', '25-73464@g.batstate-u.edu.ph');

INSERT INTO user_committees (user_id, committee_key, is_primary)
SELECT u.id, roster.committee_key, roster.is_primary FROM (
  SELECT '24-71097@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-70259@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-70259@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '23-70259@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '23-74736@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-74736@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '23-74736@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '23-74736@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '24-79599@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-79599@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '25-79132@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-79132@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '24-73629@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-73629@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '25-70913@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-70913@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '24-74935@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-74935@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '25-76272@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-79698@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-79698@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key, 0 AS is_primary
  UNION ALL
  SELECT '25-73244@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-77088@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-77556@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-74803@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-78437@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-79473@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT 'eunice.vidal@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-78776@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-76101@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-70557@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-78036@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-73836@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-77840@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-77449@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-77076@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-77103@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-73616@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-76133@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-72780@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-72777@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-75295@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-74163@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-70272@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-71936@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-77395@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-73314@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-77122@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-79153@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-76970@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-77841@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-75991@g.batstat-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-75987@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-76491@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-76248@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-73079@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-72633@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-76154@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-73957@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-78402@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-79590@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-78913@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-73217@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-70745@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-77983@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-76881@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-79279@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-79659@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-77063@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-74670@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-79903@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '26-74396@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-71670@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-71012@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-74254@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-71480@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-77092@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-71161@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-73335@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT 'myckajulia.corpuz@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '24-71384@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-78436@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-70362@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '23-74553@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
  UNION ALL
  SELECT '25-73464@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key, 1 AS is_primary
) AS roster JOIN users u ON u.email = roster.email;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=216;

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
