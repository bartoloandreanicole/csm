-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 07:02 PM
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
-- Database: `crad_sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `curriculum`
--

CREATE TABLE `curriculum` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `semester` int(11) DEFAULT 1,
  `year_level` int(11) DEFAULT 1,
  `is_required` tinyint(1) DEFAULT 1,
  `status` enum('active','inactive','deleted') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `strand_course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `curriculum`
--

INSERT INTO `curriculum` (`id`, `program_id`, `subject_id`, `academic_year`, `semester`, `year_level`, `is_required`, `status`, `created_at`, `updated_at`, `strand_course_id`) VALUES
(14, 7, 11, '2025-2025', 1, 1, 1, 'active', '2025-09-24 16:57:01', NULL, 27);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_code` varchar(20) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `department_head` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_code`, `department_name`, `department_head`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CCS', 'College of Computer Studies', 'Dr. Maria Santos', 'Information Technology and Computer Science programs', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35'),
(2, 'CBA', 'College of Business Administration', 'Prof. Juan Cruz', 'Business and Accounting programs', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35'),
(3, 'COE', 'College of Education', 'Dr. Ana Garcia', 'Education and Teaching programs', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35'),
(4, 'CON', 'College of Nursing', 'Dr. Rosa Martinez', 'Nursing and Health Sciences programs', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35'),
(5, 'SHS', 'Senior High School', 'Mr. Pedro Reyes', 'Grade 11-12 Academic and Technical Strands', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35'),
(6, 'TESDA', 'Technical Education Department', 'Ms. Linda Torres', 'Technical and Vocational Programs', 'active', '2025-09-24 16:08:35', '2025-09-24 16:08:35');

-- --------------------------------------------------------

--
-- Table structure for table `elective_categories`
--

CREATE TABLE `elective_categories` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive','deleted') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `elective_categories`
--

INSERT INTO `elective_categories` (`id`, `program_id`, `category_name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(6, 7, 'computer science', 'ddsas', 'active', '2025-09-24 16:59:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `grade_components`
--

CREATE TABLE `grade_components` (
  `id` int(11) NOT NULL,
  `component_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade_components`
--

INSERT INTO `grade_components` (`id`, `component_name`, `description`, `subject_id`, `is_default`, `created_at`, `updated_at`) VALUES
(10, 'tour', 'Custom component: tour', NULL, 0, '2025-09-21 03:00:00', '2025-09-21 03:00:00'),
(15, 'tour', 'Custom component: tour', 11, 0, '2025-09-24 16:58:33', '2025-09-24 16:58:33'),
(16, 'seminar', 'Custom component: seminar', 11, 0, '2025-09-24 16:58:38', '2025-09-24 16:58:38'),
(17, 'recitation', 'Custom component: recitation', 11, 0, '2025-09-24 16:58:45', '2025-09-24 16:58:45');

-- --------------------------------------------------------

--
-- Table structure for table `grade_weightings`
--

CREATE TABLE `grade_weightings` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `component_id` int(11) NOT NULL,
  `weight_percentage` decimal(5,2) NOT NULL CHECK (`weight_percentage` >= 0 and `weight_percentage` <= 100),
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `created_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade_weightings`
--

INSERT INTO `grade_weightings` (`id`, `program_id`, `subject_id`, `component_id`, `weight_percentage`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(27, 7, 11, 15, 30.00, 'published', 'admin', '2025-09-24 16:58:58', '2025-09-24 16:58:59'),
(28, 7, 11, 16, 30.00, 'published', 'admin', '2025-09-24 16:58:58', '2025-09-24 16:58:59'),
(29, 7, 11, 17, 40.00, 'published', 'admin', '2025-09-24 16:58:59', '2025-09-24 16:58:59');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int(11) NOT NULL,
  `instructor_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `instructor_name`, `email`, `phone`, `department`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Mr. Recant', 'recant@school.edu', NULL, 'Information Technology', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(2, 'Ms. Garcia', 'garcia@school.edu', NULL, 'Computer Science', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(3, 'Dr. Santos', 'santos@school.edu', NULL, 'Mathematics', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(4, 'Prof. Cruz', 'cruz@school.edu', NULL, 'English', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(5, 'Coach Martinez', 'martinez@school.edu', NULL, 'Physical Education', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `prerequisites`
--

CREATE TABLE `prerequisites` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `prerequisite_subject_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `program_code`, `program_name`, `description`, `status`, `created_at`, `updated_at`, `department_id`) VALUES
(7, 'HOTDOG', 'hotdog', 'Program for hotdog', 'active', '2025-09-24 16:57:01', '2025-09-24 16:57:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `program_subjects`
--

CREATE TABLE `program_subjects` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `year_level` int(11) NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `is_required` tinyint(1) DEFAULT 1,
  `prerequisite_subject_id` int(11) DEFAULT NULL,
  `units` int(11) DEFAULT 3,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `room_name` varchar(100) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `room_type` enum('classroom','laboratory','auditorium','other') DEFAULT 'classroom',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_code`, `room_name`, `capacity`, `room_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'B02', 'Building B Room 02', 40, 'classroom', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(2, 'LAB01', 'Computer Laboratory 1', 30, 'laboratory', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(3, 'LAB02', 'Computer Laboratory 2', 30, 'laboratory', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(4, 'A101', 'Building A Room 101', 45, 'classroom', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(5, 'GYM', 'Gymnasium', 100, 'other', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `strands_courses`
--

CREATE TABLE `strands_courses` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('strand','course','program') NOT NULL DEFAULT 'course',
  `department` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `duration_years` decimal(2,1) DEFAULT 4.0,
  `total_units` int(11) DEFAULT 120,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `strands_courses`
--

INSERT INTO `strands_courses` (`id`, `code`, `name`, `type`, `department`, `description`, `duration_years`, `total_units`, `status`, `created_at`, `updated_at`) VALUES
(27, 'engineering', 'engineering', 'course', NULL, NULL, 4.0, 120, 'active', '2025-09-24 16:57:01', '2025-09-24 16:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_title` varchar(255) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `credits` int(11) DEFAULT 3,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_title`, `subject_name`, `program_id`, `credits`, `description`, `status`, `created_at`, `updated_at`) VALUES
(11, 'hot101', 'hotdog ni juan', 'hotdog ni juan', 7, 3, 'das', 'active', '2025-09-24 16:57:01', '2025-09-24 16:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `subject_offerings`
--

CREATE TABLE `subject_offerings` (
  `id` int(11) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `semester` enum('1st Semester','2nd Semester','Summer') NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `subject_id` int(11) NOT NULL,
  `section` varchar(20) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `time_slot_id` int(11) DEFAULT NULL,
  `max_students` int(11) DEFAULT 40,
  `enrolled_students` int(11) DEFAULT 0,
  `status` enum('active','inactive','cancelled') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` int(11) NOT NULL,
  `time_code` varchar(20) NOT NULL,
  `time_description` varchar(100) NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `days` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`id`, `time_code`, `time_description`, `start_time`, `end_time`, `days`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TTh 1:00', 'Tuesday Thursday 1:00 PM', '13:00:00', '14:30:00', 'TTh', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(2, 'MWF 8:00', 'Monday Wednesday Friday 8:00 AM', '08:00:00', '09:00:00', 'MWF', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(3, 'MWF 10:00', 'Monday Wednesday Friday 10:00 AM', '10:00:00', '11:00:00', 'MWF', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(4, 'TTh 3:00', 'Tuesday Thursday 3:00 PM', '15:00:00', '16:30:00', 'TTh', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13'),
(5, 'MW 2:00', 'Monday Wednesday 2:00 PM', '14:00:00', '15:30:00', 'MW', 'active', '2025-09-24 15:51:13', '2025-09-24 15:51:13');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_active_strands_courses`
-- (See below for the actual view)
--
CREATE TABLE `v_active_strands_courses` (
`id` int(11)
,`code` varchar(20)
,`name` varchar(255)
,`type` enum('strand','course','program')
,`department` varchar(100)
,`description` text
,`duration_years` decimal(2,1)
,`total_units` int(11)
,`display_name` varchar(288)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_curriculum_details`
-- (See below for the actual view)
--
CREATE TABLE `v_curriculum_details` (
`curriculum_id` int(11)
,`program_id` int(11)
,`subject_id` int(11)
,`strand_course_id` int(11)
,`academic_year` varchar(20)
,`semester` int(11)
,`year_level` int(11)
,`is_required` tinyint(1)
,`curriculum_status` enum('active','inactive','deleted')
,`curriculum_created_at` timestamp
,`program_name` varchar(100)
,`subject_code` varchar(20)
,`subject_name` varchar(100)
,`subject_description` text
,`strand_course_code` varchar(20)
,`strand_course_name` varchar(255)
,`strand_course_type` enum('strand','course','program')
,`strand_course_department` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_elective_categories_details`
-- (See below for the actual view)
--
CREATE TABLE `v_elective_categories_details` (
`category_id` int(11)
,`program_id` int(11)
,`category_name` varchar(255)
,`description` text
,`category_status` enum('active','inactive','deleted')
,`category_created_at` timestamp
,`category_updated_at` timestamp
,`program_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Structure for view `v_active_strands_courses`
--
DROP TABLE IF EXISTS `v_active_strands_courses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_active_strands_courses`  AS SELECT `strands_courses`.`id` AS `id`, `strands_courses`.`code` AS `code`, `strands_courses`.`name` AS `name`, `strands_courses`.`type` AS `type`, `strands_courses`.`department` AS `department`, `strands_courses`.`description` AS `description`, `strands_courses`.`duration_years` AS `duration_years`, `strands_courses`.`total_units` AS `total_units`, CASE WHEN `strands_courses`.`type` = 'strand' THEN concat(`strands_courses`.`code`,' - ',`strands_courses`.`name`,' (Strand)') WHEN `strands_courses`.`type` = 'course' THEN concat(`strands_courses`.`code`,' - ',`strands_courses`.`name`,' (Course)') ELSE concat(`strands_courses`.`code`,' - ',`strands_courses`.`name`,' (Program)') END AS `display_name` FROM `strands_courses` WHERE `strands_courses`.`status` = 'active' ORDER BY `strands_courses`.`type` ASC, `strands_courses`.`name` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `v_curriculum_details`
--
DROP TABLE IF EXISTS `v_curriculum_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_curriculum_details`  AS SELECT `c`.`id` AS `curriculum_id`, `c`.`program_id` AS `program_id`, `c`.`subject_id` AS `subject_id`, `c`.`strand_course_id` AS `strand_course_id`, `c`.`academic_year` AS `academic_year`, `c`.`semester` AS `semester`, `c`.`year_level` AS `year_level`, `c`.`is_required` AS `is_required`, `c`.`status` AS `curriculum_status`, `c`.`created_at` AS `curriculum_created_at`, `p`.`program_name` AS `program_name`, `s`.`subject_code` AS `subject_code`, `s`.`subject_name` AS `subject_name`, `s`.`description` AS `subject_description`, `sc`.`code` AS `strand_course_code`, `sc`.`name` AS `strand_course_name`, `sc`.`type` AS `strand_course_type`, `sc`.`department` AS `strand_course_department` FROM (((`curriculum` `c` left join `programs` `p` on(`c`.`program_id` = `p`.`id`)) left join `subjects` `s` on(`c`.`subject_id` = `s`.`id`)) left join `strands_courses` `sc` on(`c`.`strand_course_id` = `sc`.`id`)) WHERE `c`.`status` = 'active' AND (`p`.`status` = 'active' OR `p`.`status` is null) AND `s`.`status` = 'active' AND (`sc`.`status` = 'active' OR `sc`.`status` is null) ;

-- --------------------------------------------------------

--
-- Structure for view `v_elective_categories_details`
--
DROP TABLE IF EXISTS `v_elective_categories_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_elective_categories_details`  AS SELECT `ec`.`id` AS `category_id`, `ec`.`program_id` AS `program_id`, `ec`.`category_name` AS `category_name`, `ec`.`description` AS `description`, `ec`.`status` AS `category_status`, `ec`.`created_at` AS `category_created_at`, `ec`.`updated_at` AS `category_updated_at`, `p`.`program_name` AS `program_name` FROM (`elective_categories` `ec` left join `programs` `p` on(`ec`.`program_id` = `p`.`id`)) WHERE `ec`.`status` = 'active' AND `p`.`status` = 'active' ORDER BY `p`.`program_name` ASC, `ec`.`category_name` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `curriculum`
--
ALTER TABLE `curriculum`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_program_subject` (`program_id`,`subject_id`),
  ADD KEY `idx_program_id` (`program_id`),
  ADD KEY `idx_subject_id` (`subject_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_academic_year` (`academic_year`),
  ADD KEY `idx_semester_year` (`semester`,`year_level`),
  ADD KEY `idx_curriculum_program_status` (`program_id`,`status`),
  ADD KEY `idx_curriculum_subject_status` (`subject_id`,`status`),
  ADD KEY `idx_curriculum_strand_course` (`strand_course_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_code` (`department_code`);

--
-- Indexes for table `elective_categories`
--
ALTER TABLE `elective_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_program_category` (`program_id`,`category_name`),
  ADD KEY `idx_program_id` (`program_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_category_name` (`category_name`),
  ADD KEY `idx_elective_categories_program_status` (`program_id`,`status`);

--
-- Indexes for table `grade_components`
--
ALTER TABLE `grade_components`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_component_per_subject` (`component_name`,`subject_id`),
  ADD KEY `idx_grade_components_subject` (`subject_id`);

--
-- Indexes for table `grade_weightings`
--
ALTER TABLE `grade_weightings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_weighting` (`program_id`,`subject_id`,`component_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `component_id` (`component_id`),
  ADD KEY `idx_grade_weightings_program_subject` (`program_id`,`subject_id`),
  ADD KEY `idx_grade_weightings_status` (`status`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prerequisites`
--
ALTER TABLE `prerequisites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_prerequisite` (`subject_id`,`prerequisite_subject_id`),
  ADD KEY `idx_prerequisites_subject` (`subject_id`),
  ADD KEY `idx_prerequisites_prerequisite` (`prerequisite_subject_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_code` (`program_code`),
  ADD KEY `fk_programs_department` (`department_id`);

--
-- Indexes for table `program_subjects`
--
ALTER TABLE `program_subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_program_subject` (`program_id`,`subject_id`,`year_level`,`semester`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `prerequisite_subject_id` (`prerequisite_subject_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_code` (`room_code`);

--
-- Indexes for table `strands_courses`
--
ALTER TABLE `strands_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_strands_courses_type` (`type`),
  ADD KEY `idx_strands_courses_status` (`status`),
  ADD KEY `idx_strands_courses_code` (`code`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`),
  ADD KEY `idx_subjects_program` (`program_id`);

--
-- Indexes for table `subject_offerings`
--
ALTER TABLE `subject_offerings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_offering` (`academic_year`,`semester`,`subject_id`,`section`),
  ADD KEY `program_id` (`program_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `instructor_id` (`instructor_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `time_slot_id` (`time_slot_id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `time_code` (`time_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `curriculum`
--
ALTER TABLE `curriculum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `elective_categories`
--
ALTER TABLE `elective_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `grade_components`
--
ALTER TABLE `grade_components`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `grade_weightings`
--
ALTER TABLE `grade_weightings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `prerequisites`
--
ALTER TABLE `prerequisites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `program_subjects`
--
ALTER TABLE `program_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `strands_courses`
--
ALTER TABLE `strands_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `subject_offerings`
--
ALTER TABLE `subject_offerings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `curriculum`
--
ALTER TABLE `curriculum`
  ADD CONSTRAINT `fk_curriculum_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_curriculum_strand_course` FOREIGN KEY (`strand_course_id`) REFERENCES `strands_courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_curriculum_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `elective_categories`
--
ALTER TABLE `elective_categories`
  ADD CONSTRAINT `fk_elective_categories_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `grade_components`
--
ALTER TABLE `grade_components`
  ADD CONSTRAINT `fk_grade_components_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grade_weightings`
--
ALTER TABLE `grade_weightings`
  ADD CONSTRAINT `grade_weightings_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_weightings_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_weightings_ibfk_3` FOREIGN KEY (`component_id`) REFERENCES `grade_components` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prerequisites`
--
ALTER TABLE `prerequisites`
  ADD CONSTRAINT `prerequisites_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prerequisites_ibfk_2` FOREIGN KEY (`prerequisite_subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `fk_programs_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `program_subjects`
--
ALTER TABLE `program_subjects`
  ADD CONSTRAINT `program_subjects_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `program_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `program_subjects_ibfk_3` FOREIGN KEY (`prerequisite_subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subject_offerings`
--
ALTER TABLE `subject_offerings`
  ADD CONSTRAINT `subject_offerings_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subject_offerings_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subject_offerings_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subject_offerings_ibfk_4` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subject_offerings_ibfk_5` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
