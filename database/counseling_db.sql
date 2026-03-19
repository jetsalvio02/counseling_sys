-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 06:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `counseling_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `areas_concerns`
--

CREATE TABLE `areas_concerns` (
  `id` int(11) NOT NULL,
  `areas_concerns` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `areas_concerns`
--

INSERT INTO `areas_concerns` (`id`, `areas_concerns`) VALUES
(1, 'Personality Development'),
(2, 'Personality Development');

-- --------------------------------------------------------

--
-- Table structure for table `family_background`
--

CREATE TABLE `family_background` (
  `id` int(11) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `father_age` varchar(15) NOT NULL,
  `father_status` varchar(50) NOT NULL,
  `father_occupation` varchar(50) NOT NULL,
  `father_workplace` varchar(100) NOT NULL,
  `father_edu_att` varchar(100) NOT NULL,
  `father_contact_no` varchar(15) NOT NULL,
  `mother_name` varchar(100) NOT NULL,
  `mother_age` int(11) NOT NULL,
  `mother_status` varchar(50) NOT NULL,
  `mother_occupation` varchar(100) NOT NULL,
  `mother_workplace` varchar(50) NOT NULL,
  `mother_edu_att` varchar(100) NOT NULL,
  `mother_contact_no` varchar(15) NOT NULL,
  `monthly_income` varchar(100) NOT NULL,
  `parent_status` text NOT NULL,
  `living_with` varchar(100) NOT NULL,
  `father_attitude_values` text NOT NULL,
  `mother_attitude_values` text NOT NULL,
  `family_members` int(11) NOT NULL,
  `studying_members` int(11) NOT NULL,
  `birth_order` varchar(100) NOT NULL,
  `guardian_name` varchar(100) NOT NULL,
  `guardian_contact_no` varchar(15) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `family_background`
--

INSERT INTO `family_background` (`id`, `father_name`, `father_age`, `father_status`, `father_occupation`, `father_workplace`, `father_edu_att`, `father_contact_no`, `mother_name`, `mother_age`, `mother_status`, `mother_occupation`, `mother_workplace`, `mother_edu_att`, `mother_contact_no`, `monthly_income`, `parent_status`, `living_with`, `father_attitude_values`, `mother_attitude_values`, `family_members`, `studying_members`, `birth_order`, `guardian_name`, `guardian_contact_no`, `relationship`, `address`) VALUES
(1, 'Ethan D. Cruz', '50', 'Living', 'NA', 'NA', 'Tertiary', '09399003995', 'Ella M. Cruz', 48, 'Living', 'NA', 'NA', 'Tertiary', '09355004559', 'NA', '[\"Parents living together\",\"Parents Working Abroad\"]', 'Mother only', 'My father is caring', 'My mother is loving', 2, 2, 'Eldest', 'Ella M. Cruz', '09355004559', 'Mother', 'Kabankalan City Negros Occidental'),
(2, 'Ethan D. Cruz', '50', 'Living', 'NA', 'NA', 'Tertiary', '09399003995', 'Ella M. Cruz', 48, 'Living', 'NA', 'NA', 'Tertiary', '09355004559', 'NA', '[\"Parents living together\",\"Parents Working Abroad\"]', 'Mother only', 'My father is supported', 'My mother is caring and loving', 2, 2, 'Youngest', 'Ella M. Cruz', '09355004559', 'Mother', 'Kabankalan City Negros Occidental');

-- --------------------------------------------------------

--
-- Table structure for table `health_condition`
--

CREATE TABLE `health_condition` (
  `id` int(11) NOT NULL,
  `illnesses` text NOT NULL,
  `allergies` text NOT NULL,
  `concerns` varchar(255) NOT NULL,
  `accidental` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_condition`
--

INSERT INTO `health_condition` (`id`, `illnesses`, `allergies`, `concerns`, `accidental`) VALUES
(1, '[\"Asthma\",\"Eye Defects\"]', '[\"Shrimp\",\"Crabs\"]', 'NA', 'NA'),
(2, '[\"NA\"]', '[\"NA\"]', 'NA', 'NA');

-- --------------------------------------------------------

--
-- Table structure for table `narratives`
--

CREATE TABLE `narratives` (
  `id` int(11) NOT NULL,
  `plans` text NOT NULL,
  `future` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `narratives`
--

INSERT INTO `narratives` (`id`, `plans`, `future`) VALUES
(1, 'NA', 'NA'),
(2, 'NA', 'NA');

-- --------------------------------------------------------

--
-- Table structure for table `personality_data`
--

CREATE TABLE `personality_data` (
  `id` int(11) NOT NULL,
  `personality` text NOT NULL,
  `things_like` varchar(255) NOT NULL,
  `things_hate` varchar(255) NOT NULL,
  `free_time` varchar(255) NOT NULL,
  `talent_skills` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personality_data`
--

INSERT INTO `personality_data` (`id`, `personality`, `things_like`, `things_hate`, `free_time`, `talent_skills`) VALUES
(1, '[\"Friendly\",\"Patient\"]', 'NA', 'NA', 'NA', 'NA'),
(2, '[\"Talented\",\"Friendly\"]', 'NA', 'NA', 'NA', 'I can sing and dance');

-- --------------------------------------------------------

--
-- Table structure for table `personal_data`
--

CREATE TABLE `personal_data` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(50) NOT NULL,
  `religion` varchar(100) NOT NULL,
  `nickname` varchar(100) NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `fb_account` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `birth_place` varchar(100) NOT NULL,
  `present_address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_data`
--

INSERT INTO `personal_data` (`id`, `full_name`, `age`, `sex`, `religion`, `nickname`, `contact_no`, `fb_account`, `dob`, `birth_place`, `present_address`) VALUES
(1, 'John M. Cruz', 25, 'male', 'Roman  Catholic', 'John', '009388002559', 'John Doe', '2000-01-05', 'Kabankalan City Negros Occidental', 'Kabankalan City Negros Occidental'),
(2, 'Jane M. Cruz', 24, 'male', 'Roman Catholic', 'Jane', '09344998002', 'Jane Cruz', '2001-06-05', 'Kabankalan City Negros Occidental', 'Kabankalan City Negros Occidental');

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `level` int(11) NOT NULL,
  `reasons` text NOT NULL,
  `initial_actions` text NOT NULL,
  `student_agreement` varchar(50) NOT NULL,
  `guardian_name` varchar(100) NOT NULL,
  `guardian_contact_no` varchar(100) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `contact_no` varchar(50) NOT NULL,
  `date_submitted` date NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `student_id` int(11) NOT NULL,
  `reffered_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referrals`
--

INSERT INTO `referrals` (`id`, `grade`, `level`, `reasons`, `initial_actions`, `student_agreement`, `guardian_name`, `guardian_contact_no`, `designation`, `contact_no`, `date_submitted`, `date_created`, `student_id`, `reffered_by`) VALUES
(1, 'Grade', 7, 'Bully', 'NA', 'No', 'Ella Cruz', '09355008009', 'NA', '09355008009', '2025-10-24', '2025-10-24 06:16:22', 1, 2),
(2, 'Grade', 8, 'Bullying', 'NA', 'No', 'Ella Cruz', '09899003996', 'NA', '09899003996', '2025-10-24', '2025-10-24 06:18:27', 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `scholastic_record`
--

CREATE TABLE `scholastic_record` (
  `id` int(11) NOT NULL,
  `grade_six` varchar(100) NOT NULL,
  `school_address` varchar(100) NOT NULL,
  `current_school_address` varchar(100) NOT NULL,
  `current_year` varchar(100) NOT NULL,
  `section` varchar(100) NOT NULL,
  `school_last_att` varchar(100) NOT NULL,
  `school_last_address` varchar(100) NOT NULL,
  `prev_honor_award` text NOT NULL,
  `best_subjects` text NOT NULL,
  `least_subjects` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholastic_record`
--

INSERT INTO `scholastic_record` (`id`, `grade_six`, `school_address`, `current_school_address`, `current_year`, `section`, `school_last_att`, `school_last_address`, `prev_honor_award`, `best_subjects`, `least_subjects`) VALUES
(1, 'Kabankalan Catholic College', 'Kabankalan City Negros Occidental', 'Kabankalan City Negros Occidental', '8', 'A', 'NA', 'NA', '[\"With Honors\"]', '[\"Mathematics\",\"English\"]', '[\"Filipino\",\"Science\"]'),
(2, 'Kabankalan Catholic College', 'Kabankalan City Negros Occidental', 'Kabankalan City Negros Occidental', '7', 'A', 'NA', 'NA', '[\"Honors\"]', '[\"Science\",\"Mathematics\",\"English\"]', '[\"Filipino\"]');

-- --------------------------------------------------------

--
-- Table structure for table `sessions_summaries`
--

CREATE TABLE `sessions_summaries` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `year_section` varchar(50) NOT NULL,
  `session_number` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `problem_statement` text NOT NULL,
  `goal` text NOT NULL,
  `technique` text NOT NULL,
  `outcomes` text NOT NULL,
  `plans` text NOT NULL,
  `recommendations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `session_summaries`
--

CREATE TABLE `session_summaries` (
  `id` int(11) NOT NULL,
  `session_summary` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`session_summary`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `session_summaries`
--

INSERT INTO `session_summaries` (`id`, `session_summary`) VALUES
(5, '{\"studentName\":\"karl obado\",\"yearSection\":\"Grade 10- A\",\"sessionNumber\":\"1\",\"date\":\"2025-12-21\",\"problemStatement\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"goal\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"technique\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"outcomes\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"plans\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"recommendations\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\"}'),
(6, '{\"studentName\":\"Jethro Fuentes\",\"yearSection\":\"Grade 10- A\",\"sessionNumber\":\"1\",\"date\":\"2025-03-15\",\"problemStatement\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"goal\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"technique\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"outcomes\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"plans\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\",\"recommendations\":\"Lorem ipsum dolor sit, amet consectetur adipisicing elit.\\r\\n Sunt, suscipit officiis aliquid adipisci quisquam nostrum magnam odio illum,\\r\\n  iusto voluptatibus magni assumenda! Rem enim consequuntur sint, voluptates sed ipsa! Iusto.\"}'),
(9, '{\"studentName\":\"John Tolog\",\"yearSection\":\"Grade 11-Daisy\",\"sessionNumber\":\"12\",\"date\":\"2025-04-22\",\"problemStatement\":\"jjsagggaguuxu\",\"goal\":\"wuydgyewfgdyweicig\",\"technique\":\"bhwdlbwldwecbilwc\",\"outcomes\":\"dwjbdiwijbcijbwibcj\",\"plans\":\"vwuvcyuvewobycibw\",\"recommendations\":\"dhwueuiduwicuh\"}'),
(10, '{\"studentName\":\"Ray\",\"yearSection\":\"Grade 9-Dove\",\"sessionNumber\":\"2\",\"date\":\"2025-04-22\",\"problemStatement\":\"xsac\",\"goal\":\"ada\",\"technique\":\"asdsa\",\"outcomes\":\"ada\",\"plans\":\"asd\",\"recommendations\":\"ads\"}');

-- --------------------------------------------------------

--
-- Table structure for table `social_relationships_data`
--

CREATE TABLE `social_relationships_data` (
  `id` int(11) NOT NULL,
  `home_terms` text NOT NULL,
  `school_terms` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_relationships_data`
--

INSERT INTO `social_relationships_data` (`id`, `home_terms`, `school_terms`) VALUES
(1, '[\"Enjoys the Company of Siblings\",\"Discusses Problem with Mother\"]', '[\"Friendly with People in School\",\"Enjoy the Company Of Classmates\"]'),
(2, '[\"Enjoys the Company of Siblings\"]', '[\"Friendly with People in School\",\"Interested in Class Activities\"]');

-- --------------------------------------------------------

--
-- Table structure for table `student_data`
--

CREATE TABLE `student_data` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nationality` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_data`
--

INSERT INTO `student_data` (`id`, `email`, `nationality`, `created_at`, `student_id`) VALUES
(3, 'obado@gmail.com', 'Filipino', '2025-05-19 00:59:57', 14),
(4, 'john@gmail.com', 'Foreigner', '2025-05-19 01:16:24', 15),
(5, 'rhusty.ticar.18@gmail.com', 'Foreigner', '2025-05-19 01:21:43', 16);

-- --------------------------------------------------------

--
-- Table structure for table `student_inventory`
--

CREATE TABLE `student_inventory` (
  `id` int(11) NOT NULL,
  `personal_id` int(11) DEFAULT NULL,
  `family_background_id` int(11) DEFAULT NULL,
  `scholastic_id` int(11) DEFAULT NULL,
  `health_condition_id` int(11) DEFAULT NULL,
  `personality_id` int(11) DEFAULT NULL,
  `social_relationships_id` int(11) DEFAULT NULL,
  `areas_concerns_id` int(11) DEFAULT NULL,
  `narratives_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_inventory`
--

INSERT INTO `student_inventory` (`id`, `personal_id`, `family_background_id`, `scholastic_id`, `health_condition_id`, `personality_id`, `social_relationships_id`, `areas_concerns_id`, `narratives_id`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 2, 2, 2, 2, 2, 2, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `password`, `role`) VALUES
(1, 'John Doe', 'admin', 'admin', 'admin'),
(2, 'Jane Dee', 'teacher1', 'teacher1', 'teacher'),
(3, 'Kate Middletone', 'teacher2', 'teacher2', 'teacher');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `areas_concerns`
--
ALTER TABLE `areas_concerns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `family_background`
--
ALTER TABLE `family_background`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_condition`
--
ALTER TABLE `health_condition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `narratives`
--
ALTER TABLE `narratives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personality_data`
--
ALTER TABLE `personality_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_data`
--
ALTER TABLE `personal_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `reffered_by` (`reffered_by`);

--
-- Indexes for table `scholastic_record`
--
ALTER TABLE `scholastic_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions_summaries`
--
ALTER TABLE `sessions_summaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session_summaries`
--
ALTER TABLE `session_summaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_relationships_data`
--
ALTER TABLE `social_relationships_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_data`
--
ALTER TABLE `student_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_inventory`
--
ALTER TABLE `student_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personal_id` (`personal_id`),
  ADD KEY `family_background_id` (`family_background_id`),
  ADD KEY `scholastic_id` (`scholastic_id`),
  ADD KEY `health_condition_id` (`health_condition_id`),
  ADD KEY `personality_id` (`personality_id`),
  ADD KEY `social_relationships_id` (`social_relationships_id`),
  ADD KEY `areas_concerns_id` (`areas_concerns_id`),
  ADD KEY `narratives_id` (`narratives_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `areas_concerns`
--
ALTER TABLE `areas_concerns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `family_background`
--
ALTER TABLE `family_background`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `health_condition`
--
ALTER TABLE `health_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `narratives`
--
ALTER TABLE `narratives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personality_data`
--
ALTER TABLE `personality_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_data`
--
ALTER TABLE `personal_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `scholastic_record`
--
ALTER TABLE `scholastic_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sessions_summaries`
--
ALTER TABLE `sessions_summaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_summaries`
--
ALTER TABLE `session_summaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `social_relationships_data`
--
ALTER TABLE `social_relationships_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_data`
--
ALTER TABLE `student_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student_inventory`
--
ALTER TABLE `student_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
