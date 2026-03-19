-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 11:05 AM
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
-- Database: `counseling_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `acknowledgement`
--

CREATE TABLE `acknowledgement` (
  `id` int(11) NOT NULL,
  `case_status` text NOT NULL,
  `follow_ups` int(11) NOT NULL,
  `referred_to` varchar(255) NOT NULL,
  `referral_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `acknowledgement`
--

INSERT INTO `acknowledgement` (`id`, `case_status`, `follow_ups`, `referred_to`, `referral_id`) VALUES
(2, '[\"Under Monitoring\"]', 1, 'adviser', 2),
(3, '[\"Student did not show up\",\"Under Monitoring\"]', 2, 'Adviser', 2),
(4, '[\"Student did not show up\"]', 3, 'Adviser and parent', 2);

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
(9, 'Family Relationships'),
(10, 'Social Relationships'),
(11, 'Family Relationships'),
(12, 'Family Relationships');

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
(9, 'Lawrence Townsend', 'Excepteur aliqu', 'Deceased', 'Eos sed sunt sint r', 'A atque alias quas e', 'Cumque pariatur Ut', 'Iste est in rat', 'Vera Hudson', 13, 'NA', 'Sed accusamus in pra', 'A facilis ullam ipsu', 'Aut qui sit cum nesc', 'Repudiandae nos', '588', '[\"Father re-married\",\"Single parent\",\"NA\"]', 'Grandparents', 'Pariatur Dolore sin', 'Omnis anim ex deseru', 652, 1, 'Second', 'Basia Chandler', 'Velit quaerat s', 'Officia ipsa sit a', 'Mollitia dolores nis'),
(10, 'Jaime Greene', 'Dolore et conse', 'Deceased', 'Et sed culpa minim', 'Nesciunt qui tempor', 'Id nisi fuga Enim', 'Obcaecati eveni', 'Kathleen Burks', 0, 'Living', 'Ab voluptates volupt', 'Nam quo omnis quia a', 'Cum sunt maiores quo', 'Amet ut reprehe', '299', '[\"Single parent\",\"Widow\"]', 'Grandparents', 'Praesentium doloremq', 'Ab facere exercitati', 785, 0, 'Youngest', 'Demetrius Head', 'Non nulla excep', 'Enim enim voluptates', 'Unde quibusdam animi'),
(11, 'Ciaran Macias', 'Magna ducimus n', 'NA', 'Laborum explicabo Q', 'Aut eaque ut soluta', 'Esse ipsum duis nem', 'Nostrud adipisi', 'Cara Shields', 0, 'Living', 'Qui quis ipsa totam', 'Irure ad fugit cupi', 'Exercitation eiusmod', 'Odio sint volup', '987', '[\"Parents Working Abroad\",\"Separated\"]', 'Father only', 'Aliquam odit eos es', 'Suscipit et itaque a', 271, 0, 'Youngest', 'Ingrid Walters', 'Nemo cupiditate', 'Magni doloremque cil', 'Officia irure volupt'),
(12, 'Caleb Hogan', 'Ex suscipit ab ', 'NA', 'Dicta numquam dolor', 'Eveniet possimus m', 'Laudantium deserunt', 'Obcaecati et do', 'Wynter Jarvis', 0, 'NA', 'Ullam eaque fugiat e', 'Consequatur Ad volu', 'Est aut nemo doloru', 'Natus natus sed', '92', '[\"Parents Working Abroad\",\"Mother re-married\"]', 'Grandparents', 'Est deleniti illum', 'Eos voluptas fugiat', 819, 0, 'Youngest', 'Rinah Hughes', 'Laboris consect', 'Veniam laudantium', 'Enim facere veritati');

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
(9, '[\"Smallpox\",\"Typhoid Fever\",\"Hearing Defects\",\"Pneumonia\",\"Epilepsy\",\"Frequent Headaches\",\"Nervousness\",\"Diabetes\"]', '[\"Nemo ut vel qui quos\"]', 'Natus deleniti Nam n', 'Veritatis debitis re'),
(10, '[\"Smallpox\",\"Hearing Defects\",\"Epilepsy\",\"NA\"]', '[\"Incididunt labore ve\"]', 'Ut porro et aliquip', 'Dolores voluptas rep'),
(11, '[\"Smallpox\",\"Pneumonia\",\"Epilepsy\",\"Frequent Headaches\"]', '[\"Dicta qui quasi perf\"]', 'Totam dolor recusand', 'Quia est dolores tem'),
(12, '[\"Smallpox\",\"NA\"]', '[\"Aliquam consequatur\"]', 'Tempor ut ut minima', 'Vero exercitationem');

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
(9, 'Adipisicing irure ve', 'Pariatur Nobis reru'),
(10, 'Amet aut sunt tene', 'Explicabo Magnam ar'),
(11, 'Sed voluptatem labo', 'Perspiciatis accusa'),
(12, 'Et officiis ut commo', 'Elit quibusdam quia');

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
(9, '[\"Confident\",\"Feels Inferior\",\"Irritable\",\"Shy\",\"Talented\",\"Easily Confused\",\"Passive\",\"Courteous\",\"Neat\",\"Patient\",\"Cheerful\",\"Depressed\",\"Independent\",\"Lazy\",\"Sensitive\",\"Submissive\"]', 'Id rerum ut officia', 'Ea totam quo ullam t', 'Veniam quia laboris', 'Est reiciendis exped'),
(10, '[\"Irritable\",\"Pessimistic\",\"Jealous\",\"Calm\",\"Lacks Motivation\",\"Neat\",\"Thoughtful\",\"Submissive\"]', 'Perspiciatis ea lab', 'Voluptatem saepe mag', 'Et dolore voluptate', 'Culpa quidem duis ex'),
(11, '[\"Confident\",\"Shy\",\"Easily Confused\",\"Jealous\",\"Moody\",\"Honest\",\"Neat\",\"Patient\",\"Thoughtful\",\"Depressed\",\"Easily Tired\",\"Sensitive\",\"Submissive\"]', 'Delectus et quia ea', 'Incididunt sit nemo', 'Doloremque ad dolor', 'Pariatur Aut deseru'),
(12, '[\"Confident\",\"Dull\",\"Feels Inferior\",\"Pessimistic\",\"Friendly\",\"Smart\",\"Honest\",\"Lacks Motivation\",\"Stubborn\",\"Easily Tired\",\"Independent\"]', 'Deserunt ut eum aliq', 'Non perspiciatis do', 'Dolores porro fugiat', 'Nostrum sint consequ');

-- --------------------------------------------------------

--
-- Table structure for table `personal_data`
--

CREATE TABLE `personal_data` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(50) NOT NULL,
  `religion` varchar(100) NOT NULL,
  `nickname` varchar(100) NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `fb_account` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `birth_place` varchar(100) NOT NULL,
  `present_address` varchar(100) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `nationality` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_data`
--

INSERT INTO `personal_data` (`id`, `first_name`, `middle_name`, `last_name`, `full_name`, `age`, `sex`, `religion`, `nickname`, `contact_no`, `fb_account`, `dob`, `birth_place`, `present_address`, `email_address`, `nationality`) VALUES
(9, 'EL', 'Angela Mcleod', 'Sullivan', '', 8, 'male', 'Rerum fugit omnis o', 'Aidan Juarez', '+1 (658) 617-34', 'Unde ea dolorem irur', '2017-03-18', 'Corporis quia sit ma', 'Rerum sunt accusanti', 'gagydolata@mailinator.com', 'Voluptatibus magnam'),
(10, 'Geraldine', 'Xaviera Woodward', 'Vincent', '', 20, 'female', 'Est deserunt culpa', 'Declan Keller', '+1 (772) 143-80', 'Voluptatem necessit', '2004-11-21', 'Hic voluptates dolor', 'Et quibusdam est lab', 'zihip@mailinator.com', 'Minus quos laboris f'),
(11, 'Macaulay', 'Carlos Blair', 'Petty', '', 10, 'male', 'Quaerat ut nulla num', 'Burton Riddle', '+1 (537) 521-53', 'Ut velit at recusand', '2015-09-07', 'Consequatur est ali', 'Et rerum placeat at', 'dygo@mailinator.com', 'Blanditiis ipsum do'),
(12, 'Austin', 'Xaviera Baldwin', 'Grimes', '', 39, 'female', 'Error vel et nisi se', 'Amir Berg', '+1 (262) 893-92', 'Obcaecati iure quia', '1986-02-11', 'Autem sequi aliqua', 'Veniam voluptatibus', 'zetajavy@mailinator.com', 'Enim est optio aut');

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `level` varchar(255) NOT NULL,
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
  `reffered_by` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `has_acknowledge` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referrals`
--

INSERT INTO `referrals` (`id`, `grade`, `level`, `reasons`, `initial_actions`, `student_agreement`, `guardian_name`, `guardian_contact_no`, `designation`, `contact_no`, `date_submitted`, `date_created`, `student_id`, `reffered_by`, `status`, `has_acknowledge`) VALUES
(2, '', '1971 - Elit sed libero in', 'Bully', 'Suspended 3 days', 'Yes', 'Ella', '131232', 'Adviser', '09090893213', '2025-11-19', '2025-11-19 08:14:14', 9, 16, 0, 1);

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
(9, 'Odio et corrupti in', 'Do rerum nesciunt q', 'Rerum deleniti labor', '1971', 'Elit sed libero in', 'Dignissimos dolore c', 'Molestiae qui est i', '[\"Voluptatibus aut quo\"]', '[\"Est et consequat N\"]', '[\"Ipsa hic beatae ver\"]'),
(10, 'Sapiente eaque cupid', 'Tenetur id sunt cons', 'Pariatur Et volupta', '2001', 'Harum dolore modi mo', 'In eum nisi nostrud', 'Nisi molestiae esse', '[\"Sed odio quis ipsum\"]', '[\"Rerum veritatis face\"]', '[\"Officia consectetur\"]'),
(11, 'Fuga Qui enim dolor', 'Nostrud perferendis', 'Velit in enim ullam', '1979', 'Enim proident molli', 'Nemo sint dignissimo', 'Officia enim perspic', '[\"Voluptatum elit und\"]', '[\"Illum excepturi quo\"]', '[\"Laudantium eveniet\"]'),
(12, 'Neque voluptatem Ni', 'Sunt sed molestiae', 'Et consequatur Ea e', '1997', 'Fugit veniam delec', 'Expedita similique l', 'In libero anim conse', '[\"Facilis ut ut occaec\"]', '[\"Consequatur volupta\"]', '[\"Amet irure dolore c\"]');

-- --------------------------------------------------------

--
-- Table structure for table `sessions_summaries`
--

CREATE TABLE `sessions_summaries` (
  `id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `session_number` int(11) NOT NULL,
  `session_sop` text NOT NULL,
  `session_goal` text NOT NULL,
  `technique_used` text NOT NULL,
  `session_outcomes` text NOT NULL,
  `plans` varchar(255) NOT NULL,
  `recommendations` varchar(255) NOT NULL,
  `referral_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(9, '[\"Enjoys the Company of Siblings\",\"Demanding\",\"Discusses Problem with Mother\",\"Enjoys Family Outings\\/Affairs\",\"NA\"]', '[\"Enjoy the Company Of Classmates\",\"Interested in Class Activities\",\"Always in Trouble with Classmates\"]'),
(10, '[\"Enjoys the Company of Siblings\",\"Discusses Problem with Mother\",\"Enjoys Family Outings\\/Affairs\",\"Often Fights with People in the House\",\"Always had Conflict with Other Siblings\"]', '[\"Friendly with People in School\"]'),
(11, '[\"Enjoys the Company of Siblings\",\"Difficult to Deal with\",\"Always had Conflict with Other Siblings\"]', '[\"Would Rather be Alone\",\"Always in Trouble with Classmates\"]'),
(12, '[\"Generous with His\\/Her Things\",\"NA\"]', '[\"Friendly with People in School\",\"Enjoy the Company Of Classmates\",\"Would Rather be Alone\",\"Interested in Class Activities\",\"NA\"]');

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
(5, 'rhusty.ticar.18@gmail.com', 'Foreigner', '2025-05-19 01:21:43', 16),
(6, 'ori@gmail.com', 'Filipino', '2025-11-14 10:12:38', 3);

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
(9, 9, 9, 9, 9, 9, 9, 9, 9),
(10, 10, 10, 10, 10, 10, 10, 10, 10),
(11, 11, 11, 11, 11, 11, 11, 11, 11),
(12, 12, 12, 12, 12, 12, 12, 12, 12);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `password`, `role`, `is_approved`) VALUES
(1, 'John Doe', 'admin', 'admin', 'admin', 1),
(3, 'Kate Middletone', 'teacher2', 'teacher2', 'teacher', 1),
(4, 'John', 'superbyte', 'superbyte', 'teacher', 0),
(6, 'Teacher11', 'Teacher11', 'Teacher11', 'teacher', 0),
(7, 'Teacher13', 'Teacher13', 'Teacher13', 'teacher', 0),
(11, 'admin2', 'admin2', 'admin2', 'admin', 1),
(16, 'teacher1', 'teacher1', 'teacher1', 'teacher', 1),
(17, 'admin2', 'ad', 'ad', 'admin', 0),
(18, 'admin22', 'adaa', 'ad', 'admin', 0),
(19, 'admin22', 'adaaa', 'ad', 'admin', 0),
(20, 'tea', 'tea', 'tea', 'teacher', 0),
(21, 'f', 'f', 'f', 'teacher', 0),
(22, 'h', 'h', 'f', 'teacher', 0),
(23, 'i', 'i', 'i', 'teacher', 0),
(24, 'z', 'z', 'z', 'teacher', 0),
(25, 'teacher2', 'blyss', 'teacher2', 'teacher', 0),
(26, 'teacher12', 'blyss123', 'blyss123', 'teacher', 0),
(27, 'a', 'a', 'a', 'teacher', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acknowledgement`
--
ALTER TABLE `acknowledgement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `referral_id` (`referral_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `referral_id` (`referral_id`);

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
-- AUTO_INCREMENT for table `acknowledgement`
--
ALTER TABLE `acknowledgement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `areas_concerns`
--
ALTER TABLE `areas_concerns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `family_background`
--
ALTER TABLE `family_background`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `health_condition`
--
ALTER TABLE `health_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `narratives`
--
ALTER TABLE `narratives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personality_data`
--
ALTER TABLE `personality_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_data`
--
ALTER TABLE `personal_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `scholastic_record`
--
ALTER TABLE `scholastic_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sessions_summaries`
--
ALTER TABLE `sessions_summaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `social_relationships_data`
--
ALTER TABLE `social_relationships_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_data`
--
ALTER TABLE `student_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_inventory`
--
ALTER TABLE `student_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
