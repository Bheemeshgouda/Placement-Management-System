-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 09:28 PM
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
-- Database: `placement-project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(100) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `department_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `admin_name`, `department_name`, `email`, `password`, `profile_picture`) VALUES
(1, '', 'Admin', 'CSE', 'admin@gmail.com', '$2y$10$Nyg2d0AuF7kV9U.B/L9PtOOPqq9.Brf3Svsbt8s/6A2hqtJsggBGu', 'uploads/my.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `company_id` int(11) NOT NULL,
  `application_status` enum('Applied','Interview Scheduled','Selected','Rejected') NOT NULL,
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`application_id`, `student_id`, `company_id`, `application_status`, `applied_on`) VALUES
(1, '2VX23MC031', 1, 'Selected', '2025-04-28 18:30:00'),
(2, '2VX23MC031', 2, 'Selected', '2025-04-28 18:30:00'),
(3, '2VX23MC031', 3, 'Applied', '2025-04-28 18:30:00'),
(4, '2VX23MC032', 1, 'Applied', '2025-04-28 18:30:00'),
(5, '2VX23MC031', 4, 'Applied', '2025-04-29 18:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `admin_id` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `company_id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `package` decimal(10,2) NOT NULL,
  `min_cgpa` decimal(3,2) NOT NULL,
  `last_date` date NOT NULL,
  `website` varchar(255) NOT NULL,
  `ctype` enum('IT','BPO') NOT NULL,
  `status` enum('Active','Inactive') NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`company_id`, `company_name`, `role`, `package`, `min_cgpa`, `last_date`, `website`, `ctype`, `status`, `telephone`, `address`) VALUES
(1, 'Google', 'Fullstack', 9.00, 7.50, '2025-05-09', 'Google', 'IT', 'Active', '9660455789', 'NewYork'),
(2, 'Accenture', 'Frontend', 5.00, 5.60, '2025-05-03', 'Accenture', 'IT', 'Active', '8440677895', 'Pune'),
(3, 'Infosis', 'Backend Dev', 25.00, 7.50, '0000-00-00', 'infosis', 'IT', 'Active', '9662844568', 'America'),
(4, 'SBI', 'Customer Service', 3.00, 5.50, '0000-00-00', 'www.SBI.com', 'BPO', 'Active', '7995844659', 'Bengalore'),
(5, 'Indian Bank', 'customer executive', 3.50, 6.00, '0000-00-00', 'www.indianback.com', 'BPO', 'Active', '7996588956', 'Raichur');

-- --------------------------------------------------------

--
-- Table structure for table `feed`
--

CREATE TABLE `feed` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feed`
--

INSERT INTO `feed` (`id`, `admin_id`, `message`, `date`, `time`) VALUES
(1, '', '', '2025-04-27', '22:53:38'),
(2, '', '', '2025-04-28', '09:18:55'),
(3, '', 'This is from CSE department admin ', '2025-04-28', '09:24:07');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `student_id` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `read_status` enum('0','1') DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `application_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `student_id`, `message`, `read_status`, `created_at`, `application_id`) VALUES
(1, '2VX23MC031', 'Your application status has been updated to: Selected', '', '2025-04-29 18:02:55', NULL),
(2, '2VX23MC031', 'Your application status has been updated to: Selected', '', '2025-04-29 18:13:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `s_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `department` varchar(50) NOT NULL,
  `cgpa` decimal(3,2) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `resume_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Selected','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`s_id`, `name`, `email`, `password`, `student_id`, `department`, `cgpa`, `phone`, `resume_path`, `created_at`, `status`) VALUES
(7, 'Bheemesh Gouda', 'bheemeshgouda@gmail.com', '$2y$10$Xg1qlGhgD2b/TiFXF01hN.ekvWkFnd.3HPi9OPoBX.T.sBUjOs74C', '2VX23MC031', 'CSE', 8.90, '8660844868', 'uploads/680fa1d470513.pdf', '2025-04-28 15:42:12', 'Pending'),
(8, 'Shankar', 'shankargowda@gmail.com', '$2y$10$QkdJGkB7Xik7GEylEXX3GOxb/D/5KbLMcLsqb5NqIO6oSpVqBMrAO', '2VX23MC032', 'ECE', 9.70, '7669844568', 'uploads/6811302323d79.pdf', '2025-04-29 20:01:39', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `feed`
--
ALTER TABLE `feed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `s_id` (`s_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feed`
--
ALTER TABLE `feed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `feed` (`id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
