-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 06:30 PM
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
-- Database: `enrollment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `name`, `email`, `contact`, `username`, `password`, `security_question`, `security_answer`) VALUES
(12, 'Client Cahayag', '', '', 'admin', '$2y$10$Q16jlS1sHIaSi1I9C4Q0feqwrxpcNRnFQ1L5qQzVnddxw8bYmblly', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `approved_students`
--

CREATE TABLE `approved_students` (
  `id` int(11) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `email_address` varchar(150) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `guardian_contact` varchar(20) DEFAULT NULL,
  `form138` varchar(255) DEFAULT NULL,
  `valid_id` varchar(255) DEFAULT NULL,
  `good_moral` varchar(255) DEFAULT NULL,
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approved_students`
--

INSERT INTO `approved_students` (`id`, `application_id`, `lastname`, `firstname`, `middlename`, `gender`, `birthdate`, `email_address`, `contact_no`, `course`, `year_level`, `previous_school`, `school_year`, `guardian_name`, `relationship`, `guardian_contact`, `form138`, `valid_id`, `good_moral`, `approved_at`) VALUES
(1, 2, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 13:23:34'),
(2, 2, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 13:57:40'),
(3, 2, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 13:57:53'),
(4, 1, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 13:58:14'),
(5, 1, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 14:27:21'),
(6, 4, 'Cahayag', 'Client', 'Gae', 'Male', '2025-09-30', 'dawdwadw@gmail.com', '09223334444', 'ABM', 'Grade 11', 'PONRSHS', '2024-2025', 'daw', 'dada', 'da', 'uploads/Screenshot_11.png', 'uploads/Screenshot_15.png', 'uploads/Screenshot_9.png', '2025-10-22 16:18:18'),
(7, 3, 'Reyes', 'RYOTA', 'Alaba', 'Male', '2000-09-08', 'dawdwadw@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_17.png', '2025-10-22 16:28:01');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `tuition_fee` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `description`, `tuition_fee`) VALUES
(10, 'BSCRIM', 'Bachelor of Science in Criminology', '', 0.00),
(13, 'BSIT', 'Bachelor of Science in Information Technology', '', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `school_year` varchar(9) NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `year_level` enum('1st Year','2nd Year','3rd Year','4th Year') DEFAULT NULL,
  `date_enrolled` date NOT NULL,
  `status` enum('Pending','Approved','Completed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `student_id`, `course_id`, `section_id`, `school_year`, `semester`, `year_level`, `date_enrolled`, `status`) VALUES
(15, 3, 10, 14, '2025-2026', '1st Semester', '2nd Year', '2025-10-16', 'Pending'),
(20, 6, 13, 14, '2025-2026', '1st Semester', '1st Year', '2025-10-16', 'Pending'),
(21, 1, 13, 19, '2025-2026', '2nd Semester', '3rd Year', '2025-10-16', 'Pending'),
(22, 1, 13, 14, '2025-2026', '1st Semester', '1st Year', '2025-10-20', 'Approved'),
(23, 12, 13, 15, '2025-2026', '1st Semester', '3rd Year', '2025-10-23', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_application`
--

CREATE TABLE `enrollment_application` (
  `id` int(11) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(11) DEFAULT NULL,
  `email_address` varchar(150) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `course` varchar(100) NOT NULL,
  `year_level` varchar(50) NOT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `school_year` varchar(50) DEFAULT NULL,
  `guardian_name` varchar(150) NOT NULL,
  `guardian_contact` varchar(20) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `form138` varchar(255) NOT NULL,
  `valid_id` varchar(255) NOT NULL,
  `good_moral` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `updated_at` datetime DEFAULT NULL,
  `date_submitted` timestamp NOT NULL DEFAULT current_timestamp(),
  `student_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_application`
--

INSERT INTO `enrollment_application` (`id`, `lastname`, `firstname`, `middlename`, `gender`, `birthdate`, `age`, `email_address`, `contact_no`, `address`, `course`, `year_level`, `previous_school`, `school_year`, `guardian_name`, `guardian_contact`, `relationship`, `form138`, `valid_id`, `good_moral`, `status`, `updated_at`, `date_submitted`, `student_no`) VALUES
(1, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 25, 'dawdwad@gmail.com', '09232325232', 'Zone 10 Calaanan Basketball Court', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', '520545000254100', 'DAWDWADA', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', 'Rejected', NULL, '2025-10-21 09:07:56', '02-2526-00001'),
(2, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 25, 'dawdwad@gmail.com', '09232325232', 'Zone 10 Calaanan Basketball Court', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', '520545000254100', 'DAWDWADA', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', 'Rejected', NULL, '2025-10-21 10:18:48', NULL),
(3, 'Reyes', 'RYOTA', 'Alaba', 'Male', '2000-09-08', 25, 'dawdwadw@gmail.com', '09232325232', 'Zone 10 Calaanan Basketball Court', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', '520545000254100', 'DAWDWADA', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_17.png', 'Complete', NULL, '2025-10-21 10:23:15', '02-2526-00003'),
(4, 'Cahayag', 'Client', 'Gae', 'Male', '2025-09-30', 25, 'dawdwadw@gmail.com', '09223334444', 'Osaki 3-18-2', 'ABM', 'Grade 11', 'PONRSHS', '2024-2025', 'daw', 'da', 'dada', 'uploads/Screenshot_11.png', 'uploads/Screenshot_15.png', 'uploads/Screenshot_9.png', 'Complete', NULL, '2025-10-22 16:17:51', '02-2526-00002');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_schedules`
--

CREATE TABLE `enrollment_schedules` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_schedules`
--

INSERT INTO `enrollment_schedules` (`id`, `enrollment_id`, `schedule_id`) VALUES
(1, 20, 21),
(2, 20, 16),
(3, 20, 7),
(4, 20, 30),
(5, 20, 17),
(6, 20, 24),
(7, 20, 32),
(8, 21, 13),
(9, 21, 16),
(10, 21, 7),
(11, 21, 30),
(12, 21, 17),
(13, 21, 24),
(14, 21, 32),
(15, 23, 21),
(16, 23, 16),
(17, 23, 8),
(18, 23, 31),
(19, 23, 20),
(20, 23, 25),
(21, 23, 27),
(22, 23, 32);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_subjects`
--

CREATE TABLE `enrollment_subjects` (
  `enrollment_subject_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `grade` decimal(4,2) NOT NULL,
  `remarks` enum('Passed','Failed','Incomplete') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_subjects`
--

INSERT INTO `enrollment_subjects` (`enrollment_subject_id`, `enrollment_id`, `subject_id`, `grade`, `remarks`) VALUES
(40, 20, 13, 0.00, 'Passed'),
(41, 20, 14, 0.00, 'Passed'),
(42, 20, 15, 0.00, 'Passed'),
(43, 20, 16, 0.00, 'Passed'),
(44, 20, 17, 0.00, 'Passed'),
(45, 20, 18, 0.00, 'Passed'),
(46, 20, 19, 0.00, 'Passed'),
(47, 20, 20, 0.00, 'Passed'),
(48, 21, 47, 0.00, 'Passed'),
(49, 21, 48, 0.00, 'Passed'),
(50, 21, 49, 0.00, 'Passed'),
(51, 21, 50, 0.00, 'Passed'),
(52, 21, 51, 0.00, 'Passed'),
(53, 21, 52, 0.00, 'Passed'),
(54, 21, 53, 0.00, 'Passed'),
(55, 22, 47, 0.00, 'Passed'),
(56, 22, 48, 0.00, 'Passed'),
(57, 22, 49, 0.00, 'Passed'),
(58, 22, 50, 0.00, 'Passed'),
(59, 22, 51, 0.00, 'Passed'),
(60, 22, 52, 0.00, 'Passed'),
(61, 22, 53, 0.00, 'Passed'),
(62, 23, 48, 0.00, 'Passed'),
(63, 23, 49, 0.00, 'Passed'),
(64, 23, 50, 0.00, 'Passed'),
(65, 23, 51, 0.00, 'Passed'),
(66, 23, 52, 0.00, 'Passed'),
(67, 23, 53, 0.00, 'Passed');

-- --------------------------------------------------------

--
-- Table structure for table `rejected_students`
--

CREATE TABLE `rejected_students` (
  `id` int(11) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `email_address` varchar(150) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `guardian_contact` varchar(20) DEFAULT NULL,
  `form138` varchar(255) DEFAULT NULL,
  `valid_id` varchar(255) DEFAULT NULL,
  `good_moral` varchar(255) DEFAULT NULL,
  `rejected_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rejected_students`
--

INSERT INTO `rejected_students` (`id`, `application_id`, `lastname`, `firstname`, `middlename`, `gender`, `birthdate`, `email_address`, `contact_no`, `course`, `year_level`, `previous_school`, `school_year`, `guardian_name`, `relationship`, `guardian_contact`, `form138`, `valid_id`, `good_moral`, `rejected_at`) VALUES
(1, 1, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 13:59:49'),
(2, 2, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 14:37:07'),
(3, 1, 'Cahayag', 'Client', 'Alaba', 'Male', '2000-04-17', 'dawdwad@gmail.com', '09232325232', 'BSIT', '1ST', 'PONRSHS', '2024-2025', 'DWADWA', 'DAWDWADA', '520545000254100', 'uploads/Screenshot_11.png', 'uploads/Screenshot_16.png', 'uploads/Screenshot_18.png', '2025-10-22 14:38:05');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `day` varchar(20) NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `room` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `subject_id`, `teacher_id`, `section_id`, `day`, `time_start`, `time_end`, `room`) VALUES
(7, 49, 9, 14, 'M/W', '07:30:00', '09:00:00', 'PH-310'),
(8, 49, 9, 15, 'M/W', '09:00:00', '10:30:00', 'PH-210'),
(9, 49, 9, 16, 'M/W', '10:30:00', '12:00:00', 'PH-200'),
(10, 49, 9, 17, 'M/W', '13:30:00', '15:00:00', 'MS-214'),
(11, 49, 9, 18, 'M/W', '15:00:00', '16:30:00', 'MS-315'),
(12, 49, 9, 19, 'M/W', '16:30:00', '18:00:00', 'MS-420'),
(13, 52, 10, 19, 'F/S', '09:00:00', '10:30:00', 'CL5'),
(14, 52, 10, 18, 'F/S', '10:30:00', '12:00:00', 'CL2'),
(15, 47, 10, 14, 'F/S', '18:00:00', '19:30:00', 'CL1'),
(16, 47, 10, 15, 'F/S', '19:30:00', '21:00:00', 'CL1'),
(17, 50, 11, 19, 'F/S', '15:00:00', '16:30:00', 'CL5'),
(18, 50, 11, 14, 'F/S', '07:30:00', '09:00:00', 'CL5'),
(19, 50, 11, 15, 'F/S', '09:00:00', '10:30:00', 'CL1'),
(20, 50, 11, 16, 'F/S', '10:30:00', '00:00:00', 'CL1'),
(21, 52, 10, 17, 'F/S', '13:30:00', '15:00:00', 'CL2'),
(22, 50, 11, 17, 'F/S', '13:30:00', '15:00:00', 'CL1'),
(23, 50, 11, 18, 'F/S', '16:30:00', '18:00:00', 'CL5'),
(24, 48, 12, 19, 'M/W', '16:30:00', '18:00:00', 'PH-310'),
(25, 48, 12, 14, 'M/W', '07:30:00', '09:00:00', 'PH-210'),
(26, 48, 12, 15, 'M/W', '09:00:00', '10:30:00', 'MS-210'),
(27, 48, 12, 16, 'M/W', '22:30:00', '12:00:00', 'PH-411'),
(28, 48, 12, 17, 'M-W', '13:30:00', '15:00:00', 'MW-212'),
(29, 48, 12, 18, 'M/W', '15:00:00', '16:30:00', 'MN-515'),
(30, 51, 13, 19, 'F/S', '16:30:00', '18:00:00', 'CL1'),
(31, 51, 11, 18, 'F/S', '15:00:00', '16:30:00', 'CL1'),
(32, 53, 14, 19, 'M', '10:30:00', '11:50:00', 'MW-310');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `section_id` int(11) NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  `year_level` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`section_id`, `section_name`, `course_id`, `year_level`) VALUES
(14, 'BSIT-01', 13, ''),
(15, 'BSIT-02', 13, ''),
(16, 'BSIT-03', 13, ''),
(17, 'BSIT-04', 13, ''),
(18, 'BSIT-05', 13, ''),
(19, 'BSIT-06', 13, '');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `student_no` varchar(20) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `middlename` varchar(50) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `birthdate` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_no` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `student_no`, `lastname`, `firstname`, `middlename`, `gender`, `birthdate`, `address`, `contact_no`) VALUES
(1, '02-1819-07163', 'Cahayag', 'Client', 'Alaba', 'Male', '2001-04-17', '0', '0'),
(3, '02-1819-07162', 'Bruce', 'Harley', 'C.', 'Male', '2025-06-18', 'Osaki 3-18-2', '09232325232'),
(6, '02-1819-07167', 'TAKEMOTO', 'RYOTA', '', 'Male', '1999-11-11', 'Osaki 3-18-2', '09232325237'),
(12, '02-2526-00002', 'Cahayag', 'Client', 'Gae', 'Male', '2232-12-22', 'Osaki 3-18-2', '09232325233');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_code` varchar(50) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `units` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_code`, `subject_name`, `units`, `course_id`, `year_level`, `semester`) VALUES
(13, 'GEN 001', 'PURPOSIVE COMMUNICATION', 3, 13, '1st Year', '1st Semester'),
(14, 'GEN 002', 'UNDERSTANDING THE SELF', 3, 13, '1st Year', '1st Semester'),
(15, 'GEN 006', 'ETHICS', 3, 13, '1st Year', '1st Semester'),
(16, 'ITE 260', 'COMPUTER PROGRAMMING 1', 3, 13, '1st Year', '1st Semester'),
(17, 'ITE 366', 'INTRODUCTION TO COMPUTING (INCLUDING IT FUNDAMENTALS)', 3, 13, '1st Year', '1st Semester'),
(18, 'MAT 152', 'MATHEMATICS IN THE MODERN WORLD', 3, 13, '1st Year', '1st Semester'),
(19, 'NST 021', 'NATIONAL SERVICE TRAINING PROGRAM 1', 3, 13, '1st Year', '1st Semester'),
(20, 'PED 030', 'PHYSICAL ACTIVITIES TOWARD HEALTH AND FITNESS (PATHFIT 1)', 2, 13, '1st Year', '1st Semester'),
(21, 'ART 002', 'ART APPRECIATION', 3, 13, '1st Year', '2nd Semester'),
(22, 'GEN 005', 'THE CONTEMPORARY WORLD', 3, 13, '1st Year', '2nd Semester'),
(23, 'GEN 008', 'LIVING IN THE IT ERA', 3, 13, '1st Year', '2nd Semester'),
(24, 'ITE 048', 'DISCRETE STRUCTURES', 3, 13, '1st Year', '2nd Semester'),
(25, 'ITE 186', 'COMPUTER PROGRAMMING 2', 3, 13, '1st Year', '2nd Semester'),
(26, 'ITE 399', 'HUMAN COMPUTER INTERACTION', 3, 13, '1st Year', '2nd Semester'),
(27, 'NST 022', 'NATIONAL SERVICE TRAINING PROGRAM 2', 3, 13, '1st Year', '2nd Semester'),
(28, 'PED 031', 'PHYSICAL ACTIVITIES TOWARD HEALTH AND FITNESS (PATHFIT 2)', 2, 13, '2nd Year', '2nd Semester'),
(29, 'GEN 003', 'SCIENCE, TECHNOLOGY AND SOCIETY', 3, 13, '2nd Year', '1st Semester'),
(30, 'HIS 007', 'LIFE AND WORKS OF RIZAL', 3, 13, '2nd Year', '1st Semester'),
(31, 'ITE 031', 'DATA STRUCTURE & ALGORITHMS', 3, 13, '2nd Year', '1st Semester'),
(32, 'ITE 083', 'IT PROJECT MANAGEMENT', 3, 13, '2nd Year', '1st Semester'),
(33, 'ITE 292', 'NETWORKING 1', 3, 13, '2nd Year', '1st Semester'),
(34, 'ITE 298', 'INFORMATION MANAGEMENT', 3, 13, '2nd Year', '1st Semester'),
(35, 'ITE 300', 'OBJECT ORIENTED PROGRAMMING', 3, 13, '2nd Year', '1st Semester'),
(36, 'PED 032', 'PHYSICAL ACTIVITIES TOWARD HEALTH AND FITNESS (PATHFIT 3)', 2, 13, '2nd Year', '1st Semester'),
(37, 'SSP 005', 'STUDENT SUCCESS PROGRAM 1', 1, 13, '2nd Year', '1st Semester'),
(38, 'GEN 004', 'READINGS IN PHILIPPINE HISTORY', 3, 13, '2nd Year', '2nd Semester'),
(39, 'GEN 009', 'THE ENTREPRENEURIAL MIND', 3, 13, '2nd Year', '2nd Semester'),
(40, 'GEN 013', 'PEOPLE AND THE EARTH\'S ECOSYSTEMS', 3, 13, '2nd Year', '2nd Semester'),
(41, 'ITE 308', 'WEB SYSTEM AND TECHNOLOGIES', 3, 13, '2nd Year', '2nd Semester'),
(42, 'ITE 380', 'HUMAN COMPUTER INTERACTION 2', 3, 13, '2nd Year', '2nd Semester'),
(43, 'ITE 393', 'APPLICATIONS DEVELOPMENT AND EMERGING TECHNOLOGIES', 3, 13, '2nd Year', '2nd Semester'),
(44, 'ITE 400', 'SYSTEMS INTEGRATION AND ARCHITECTURE', 3, 13, '2nd Year', '2nd Semester'),
(45, 'PED 033', 'PHYSICAL ACTIVITIES TOWARD HEALTH AND FITNESS', 2, 13, '2nd Year', '2nd Semester'),
(46, 'SSP 006', 'STUDENT SUCCESS PROGRAM 2', 1, 13, '2nd Year', '2nd Semester'),
(47, 'BAM 285', 'BUSINESS ANALYSIS FOR IT', 3, 13, '3rd Year', '1st Semester'),
(48, 'ITE 307', 'QUANTITATIVE METHODS', 3, 13, '3rd Year', '1st Semester'),
(49, 'ITE 353', 'DATA SCALABILITY & ANALYTICS', 3, 13, '3rd Year', '1st Semester'),
(50, 'ITE 359', 'NETWORKING 2', 3, 13, '3rd Year', '1st Semester'),
(51, 'ITE 369', 'INFORMATION ASSURANCE AND SECURITY 1', 3, 13, '3rd Year', '1st Semester'),
(52, 'ITE 397', 'ADVANCED DATABASE SYSTEMS', 3, 13, '3rd Year', '1st Semester'),
(53, 'SSP 007', 'STUDENT SUCCESS PROGRAM 3', 1, 13, '3rd Year', '1st Semester');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `middlename` varchar(50) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `lastname`, `firstname`, `middlename`, `specialization`, `contact_no`, `email`) VALUES
(9, 'DOLLERA', 'FAITH EVANGELINE', '', 'DATA SCALABILITY & ANALYTICS', '09232325232', 'faith.dollera@example.com'),
(10, 'SIMO', 'JEREMIAH', '', 'ADVANCED DATABASE SYSTEMS - BAM', '09223334444', 'simo.jeremiah@example.com'),
(11, 'ESTROGA', 'JOHNBERT', 'NGOHO', 'NETWORKING 2', '09232325237', 'estroga.johnbert@example.com'),
(12, 'LAROSA', 'ALEXIS', 'VIADOR', 'QUANTITATIVE METHODS', '09232325237', 'larosa.alexis@example.com'),
(13, 'GORDO', 'REMBRANDT', 'MADRIAGA', 'INFORMATION ASSURANCE AND SECURITY 1', '09232325221', 'gordo.rembrandt@example.com'),
(14, 'CASICAS', 'RENEE FE', 'A.', 'SSP', '09232325239', 'casicas.renee@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `approved_students`
--
ALTER TABLE `approved_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `student_id` (`student_id`) USING BTREE;

--
-- Indexes for table `enrollment_application`
--
ALTER TABLE `enrollment_application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollment_schedules`
--
ALTER TABLE `enrollment_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_enrollment` (`enrollment_id`),
  ADD KEY `fk_schedule` (`schedule_id`);

--
-- Indexes for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD PRIMARY KEY (`enrollment_subject_id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `rejected_students`
--
ALTER TABLE `rejected_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD UNIQUE KEY `day` (`day`,`time_start`,`time_end`,`room`),
  ADD KEY `fk_subject` (`subject_id`),
  ADD KEY `fk_teacher` (`teacher_id`),
  ADD KEY `fk_section` (`section_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`section_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `unique_student_no` (`student_no`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`) USING BTREE,
  ADD KEY `course_id_2` (`course_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `specialization` (`specialization`,`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `approved_students`
--
ALTER TABLE `approved_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `enrollment_application`
--
ALTER TABLE `enrollment_application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `enrollment_schedules`
--
ALTER TABLE `enrollment_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  MODIFY `enrollment_subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `rejected_students`
--
ALTER TABLE `rejected_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `enrollment_schedules`
--
ALTER TABLE `enrollment_schedules`
  ADD CONSTRAINT `fk_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`enrollment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD CONSTRAINT `enrollment_subjects_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`enrollment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enrollment_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `fk_section` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_3` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
