-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 17, 2025 at 01:21 PM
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
-- Database: `student_result`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2025-07-17 05:38:22');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `class_code` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `section` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `class_code`, `created_at`, `section`) VALUES
(8, '1 A', '1 A-A-762', '2025-07-17 08:27:49', 'A'),
(9, '1 B', '1 B-B-394', '2025-07-17 08:27:59', 'B'),
(10, '2 A', '2 A-A-419', '2025-07-17 08:28:32', 'A'),
(11, '3 A', '3 A-A-580', '2025-07-17 08:28:46', 'A'),
(12, '4 A', '4 A-A-215', '2025-07-17 08:28:52', 'A'),
(13, '5 A', '5 A-A-853', '2025-07-17 08:28:58', 'A'),
(14, '6 A', '6 A-A-334', '2025-07-17 08:29:02', 'A'),
(15, '7 A', '7 A-A-631', '2025-07-17 08:29:09', 'A'),
(16, '8 A', '8 A-A-652', '2025-07-17 08:29:14', 'A'),
(17, '9 A', '9 A-A-257', '2025-07-17 08:29:19', 'A'),
(18, '10 A', '10 -A-128', '2025-07-17 08:29:26', 'A'),
(19, '11 GROUP 1', '11 -GRO-733', '2025-07-17 08:29:42', 'GROUP 1'),
(21, '11 GROUP 2', '11 -GRO-429', '2025-07-17 08:30:48', 'GROUP 2'),
(22, '11 GROUP 3', '11 -GRO-139', '2025-07-17 08:30:56', 'GROUP 3'),
(23, '12 GROUP 1', '12 -GRO-419', '2025-07-17 08:31:03', 'GROUP 1'),
(24, '12 GROUP 2', '12 -GRO-887', '2025-07-17 08:31:13', 'GROUP 2'),
(25, '12 GROUP 3', '12 -GRO-147', '2025-07-17 08:31:25', 'GROUP 3');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `marks` int(11) NOT NULL,
  `exam_date` date DEFAULT NULL,
  `exam_type` varchar(20) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `subject_id`, `marks`, `exam_date`, `exam_type`, `uploaded_at`, `created_at`) VALUES
(12, 17, 20, 80, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01'),
(13, 17, 32, 90, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01'),
(14, 17, 44, 98, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01'),
(15, 17, 46, 76, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01'),
(16, 17, 48, 65, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01'),
(17, 17, 50, 74, '2025-07-10', 'Quarterly', '2025-07-17 08:50:01', '2025-07-17 08:50:01');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_no` varchar(50) NOT NULL,
  `class_id` int(11) NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `roll_no`, `class_id`, `gender`, `dob`, `created_at`, `profile_pic`) VALUES
(15, 'Ali', '1', 19, 'Male', '2003-03-11', '2025-07-17 08:43:15', NULL),
(16, 'Max', '2', 19, 'Male', '2004-03-04', '2025-07-17 08:43:40', NULL),
(17, 'Zoe', '3', 19, 'Female', '2004-02-07', '2025-07-17 08:44:16', NULL),
(18, 'Sam', '4', 19, 'Male', '2004-11-18', '2025-07-17 08:44:44', NULL),
(19, 'Leo', '5', 19, 'Male', '2003-12-12', '2025-07-17 08:45:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_code` varchar(255) DEFAULT NULL,
  `class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `subject_code`, `class_id`) VALUES
(7, 'TAMIL', '', 8),
(10, 'TAMIL', NULL, 9),
(11, 'TAMIL', NULL, 10),
(12, 'TAMIL', NULL, 11),
(13, 'TAMIL', NULL, 12),
(14, 'TAMIL', NULL, 13),
(15, 'TAMIL', NULL, 14),
(16, 'TAMIL', NULL, 15),
(17, 'TAMIL', NULL, 16),
(18, 'TAMIL', NULL, 17),
(19, 'TAMIL', NULL, 18),
(20, 'TAMIL', NULL, 19),
(21, 'TAMIL', NULL, 23),
(22, 'ENGLISH', NULL, 8),
(23, 'ENGLISH', NULL, 10),
(24, 'ENGLISH', NULL, 11),
(25, 'ENGLISH', NULL, 12),
(26, 'ENGLISH', NULL, 13),
(27, 'ENGLISH', NULL, 14),
(28, 'ENGLISH', NULL, 15),
(29, 'ENGLISH', NULL, 16),
(30, 'ENGLISH', NULL, 17),
(31, 'ENGLISH', NULL, 18),
(32, 'ENGLISH', NULL, 19),
(33, 'ENGLISH', NULL, 23),
(34, 'SCIENCE', NULL, 8),
(35, 'SCIENCE', NULL, 10),
(36, 'SCIENCE', NULL, 11),
(37, 'SCIENCE', NULL, 12),
(38, 'SCIENCE', NULL, 13),
(39, 'SCIENCE', NULL, 14),
(40, 'SCIENCE', NULL, 15),
(41, 'SCIENCE', NULL, 16),
(42, 'SCIENCE', NULL, 17),
(43, 'SCIENCE', NULL, 18),
(44, 'COMPUTER', NULL, 19),
(45, 'COMPUTER', NULL, 23),
(46, 'PHYSICS', NULL, 19),
(47, 'PHYSICS', NULL, 23),
(48, 'MATHS', NULL, 19),
(49, 'MATHS', NULL, 23),
(50, 'CHEM', NULL, 19),
(51, 'CHEM', NULL, 23),
(52, 'SOCIAL', NULL, 8),
(53, 'SOCIAL', NULL, 10),
(54, 'SOCIAL', NULL, 11),
(55, 'SOCIAL', NULL, 12),
(56, 'SOCIAL', NULL, 13),
(57, 'SOCIAL', NULL, 14),
(58, 'SOCIAL', NULL, 15),
(59, 'SOCIAL', NULL, 16),
(60, 'SOCIAL', NULL, 17),
(61, 'SOCIAL', NULL, 18),
(62, 'COMPUTER', NULL, 8),
(63, 'COMPUTER', NULL, 10),
(64, 'COMPUTER', NULL, 11),
(65, 'COMPUTER', NULL, 12),
(66, 'COMPUTER', NULL, 13),
(67, 'COMPUTER', NULL, 14),
(68, 'COMPUTER', NULL, 15),
(69, 'COMPUTER', NULL, 16),
(70, 'COMPUTER', NULL, 17),
(71, 'COMPUTER', NULL, 18);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_code` (`class_code`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roll_no` (`roll_no`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`),
  ADD KEY `class_id` (`class_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
