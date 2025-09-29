-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 03:24 PM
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
-- Database: `crad_curriculum`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_title` varchar(255) NOT NULL,
  `course_description` text DEFAULT NULL,
  `units` int(11) NOT NULL DEFAULT 3,
  `program_id` int(11) NOT NULL,
  `course_type` enum('Core','Major','Elective','General Education') DEFAULT 'Core',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_title`, `course_description`, `units`, `program_id`, `course_type`, `status`, `created_at`, `updated_at`) VALUES
(10, 'hot101', 'hotdog ni juan', 'asda', 4, 19, 'Major', 'Active', '2025-09-28 12:47:39', '2025-09-28 12:47:39'),
(11, 'saf', 'saf101', 'ada', 3, 19, 'Core', 'Active', '2025-09-28 12:48:42', '2025-09-28 12:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `course_mapping`
--

CREATE TABLE `course_mapping` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `year_level` enum('1st Year','2nd Year','3rd Year','4th Year') NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `is_required` tinyint(1) DEFAULT 1,
  `order_sequence` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_mapping`
--

INSERT INTO `course_mapping` (`id`, `course_id`, `program_id`, `year_level`, `semester`, `is_required`, `order_sequence`, `created_at`, `updated_at`) VALUES
(1, 10, 19, '1st Year', '1st Semester', 1, 0, '2025-09-28 12:47:57', '2025-09-28 12:47:57');

-- --------------------------------------------------------

--
-- Table structure for table `course_prerequisites`
--

CREATE TABLE `course_prerequisites` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `prerequisite_course_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `is_strict` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_prerequisites`
--

INSERT INTO `course_prerequisites` (`id`, `course_id`, `prerequisite_course_id`, `program_id`, `is_strict`, `created_at`) VALUES
(1, 10, 11, 19, 1, '2025-09-28 13:11:10');

-- --------------------------------------------------------

--
-- Table structure for table `course_strand_assignments`
--

CREATE TABLE `course_strand_assignments` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `strand_name` varchar(255) DEFAULT NULL,
  `year_level` enum('1st Year','2nd Year','3rd Year','4th Year') NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `assignment_status` enum('Assigned','Unassigned','Pending') DEFAULT 'Pending',
  `assigned_by` int(11) DEFAULT NULL,
  `assigned_date` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `degree_programs`
--

CREATE TABLE `degree_programs` (
  `id` int(11) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `program_title` varchar(255) NOT NULL,
  `degree_type` enum('Bachelor','Master','Doctorate') NOT NULL,
  `total_units` int(11) NOT NULL DEFAULT 0,
  `effective_year` year(4) NOT NULL,
  `status` enum('Active','Inactive','Draft') DEFAULT 'Draft',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `degree_programs`
--

INSERT INTO `degree_programs` (`id`, `program_code`, `program_title`, `degree_type`, `total_units`, `effective_year`, `status`, `description`, `created_at`, `updated_at`) VALUES
(19, 'bsba', 'business administration', 'Bachelor', 140, '2025', 'Active', 'asdas', '2025-09-28 10:43:52', '2025-09-28 10:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `elective_groups`
--

CREATE TABLE `elective_groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(255) NOT NULL,
  `elective_code` varchar(50) DEFAULT NULL,
  `group_description` text DEFAULT NULL,
  `program_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `year_level` enum('3rd Year','4th Year') NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `min_units_required` int(11) DEFAULT 3,
  `max_units_allowed` int(11) DEFAULT 9,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `elective_group_courses`
--

CREATE TABLE `elective_group_courses` (
  `id` int(11) NOT NULL,
  `elective_group_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_users`
--

CREATE TABLE `system_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('Admin','Coordinator','Faculty') DEFAULT 'Faculty',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_users`
--

INSERT INTO `system_users` (`id`, `username`, `email`, `full_name`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@university.edu', 'System Administrator', 'Admin', 'Active', '2025-09-28 10:07:06', '2025-09-28 10:07:06'),
(2, 'coordinator', 'coordinator@university.edu', 'Academic Coordinator', 'Coordinator', 'Active', '2025-09-28 10:07:06', '2025-09-28 10:07:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `course_mapping`
--
ALTER TABLE `course_mapping`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_course_mapping` (`course_id`,`program_id`,`year_level`,`semester`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_prerequisite` (`course_id`,`prerequisite_course_id`,`program_id`),
  ADD KEY `prerequisite_course_id` (`prerequisite_course_id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `course_strand_assignments`
--
ALTER TABLE `course_strand_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_strand_assignment` (`program_id`,`course_id`,`year_level`,`semester`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `degree_programs`
--
ALTER TABLE `degree_programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_code` (`program_code`);

--
-- Indexes for table `elective_groups`
--
ALTER TABLE `elective_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_elective_code` (`elective_code`),
  ADD KEY `program_id` (`program_id`),
  ADD KEY `idx_elective_code` (`elective_code`),
  ADD KEY `idx_course_id` (`course_id`);

--
-- Indexes for table `elective_group_courses`
--
ALTER TABLE `elective_group_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_elective_course` (`elective_group_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `system_users`
--
ALTER TABLE `system_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `course_mapping`
--
ALTER TABLE `course_mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_strand_assignments`
--
ALTER TABLE `course_strand_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `degree_programs`
--
ALTER TABLE `degree_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `elective_groups`
--
ALTER TABLE `elective_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `elective_group_courses`
--
ALTER TABLE `elective_group_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_users`
--
ALTER TABLE `system_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `degree_programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_mapping`
--
ALTER TABLE `course_mapping`
  ADD CONSTRAINT `course_mapping_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_mapping_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `degree_programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD CONSTRAINT `course_prerequisites_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_prerequisites_ibfk_2` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_prerequisites_ibfk_3` FOREIGN KEY (`program_id`) REFERENCES `degree_programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_strand_assignments`
--
ALTER TABLE `course_strand_assignments`
  ADD CONSTRAINT `course_strand_assignments_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `degree_programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_strand_assignments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `elective_groups`
--
ALTER TABLE `elective_groups`
  ADD CONSTRAINT `elective_groups_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `degree_programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_elective_groups_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `elective_group_courses`
--
ALTER TABLE `elective_group_courses`
  ADD CONSTRAINT `elective_group_courses_ibfk_1` FOREIGN KEY (`elective_group_id`) REFERENCES `elective_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `elective_group_courses_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
