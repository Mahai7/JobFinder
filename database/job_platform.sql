-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 04 ديسمبر 2025 الساعة 21:09
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `job_platform`
--

-- --------------------------------------------------------

--
-- بنية الجدول `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `status` enum('Under review','Accepted','Rejected') DEFAULT 'Under review',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `student_id`, `cv_path`, `status`, `applied_at`) VALUES
(1, 7, 2, 'C:\\xampp\\htdocs\\job_platform\\includes/../uploads/cvs/2_1763659715.pdf', 'Under review', '2025-11-20 17:40:00');

-- --------------------------------------------------------

--
-- بنية الجدول `cvs`
--

CREATE TABLE `cvs` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cvs`
--

INSERT INTO `cvs` (`id`, `student_id`, `file_path`, `uploaded_at`) VALUES
(1, 2, 'C:\\xampp\\htdocs\\job_platform\\includes/../uploads/cvs/2_1763659715.pdf', '2025-11-20 17:28:35');

-- --------------------------------------------------------

--
-- بنية الجدول `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `type` enum('Full-time','Part-time','Internship','Contract') DEFAULT 'Full-time',
  `company_logo` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `company` text NOT NULL DEFAULT 'Unknown'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `description`, `requirements`, `salary`, `location`, `type`, `company_logo`, `created_by`, `created_at`, `company`) VALUES
(1, 'Full-Stack Developer', 'We are looking for a passionate Full-Stack Developer to join our team and work on web applications from front-end to back-end.', 'Bachelor\'s degree in Computer Science; Proficiency in PHP, JavaScript, CSS; Knowledge of SQL; Experience with frameworks.', 'SAR 8,000 - 12,000 / month', 'HAFR AL-BATIN', 'Full-time', 'logos/innovate.png', 1, '2025-11-20 17:13:41', 'Unknown'),
(2, 'Data Analyst Intern', 'Assist in analyzing datasets and preparing reports for management.', 'Studying Statistics, Data Science, or related field; Knowledge of Excel and SQL; Attention to detail.', 'SAR 3,000 / month', 'HAFR AL-BATIN', 'Part-time', 'logos/datacorp.png', 1, '2025-11-20 17:13:41', 'Unknown'),
(4, 'UI/UX Designer', 'Design user-friendly interfaces and improve user experience across web and mobile apps.', 'Experience with Figma or Adobe XD; Understanding of UX principles; Creativity and problem-solving skills.', 'SAR 7,000 - 10,000 / month', 'HAFR AL-BATIN', 'Full-time', 'logos/designstudio.png', 1, '2025-11-20 17:13:41', 'Unknown'),
(5, 'Software QA Tester', 'Test software products, report bugs, and collaborate with developers to ensure quality.', 'Attention to detail; Knowledge of QA tools; Understanding of software development lifecycle.', 'SAR 5,000 - 7,000 / month', 'HAFR AL-BATIN', 'Full-time', 'logos/techsolutions.png', 1, '2025-11-20 17:13:41', 'Unknown'),
(6, 'Intern – Mobile App Development', 'Support our mobile app team in development and testing of Android/iOS applications.', 'Currently studying Computer Science; Knowledge of Java/Kotlin/Swift; Willingness to learn.', 'SAR 2,500 / month', 'HAFR AL-BATIN', 'Internship', 'logos/mobilecorp.png', 1, '2025-11-20 17:13:41', 'Unknown'),
(7, 'Frontend Developer', 'Build web interfaces.', 'HTML,CSS,JS', '5000', 'HAFR AL-BATIN', 'Full-time', NULL, 1, '2025-11-20 17:27:57', 'Unknown');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `phone` varchar(50) DEFAULT NULL,
  `major` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `phone`, `major`, `created_at`, `profile_pic`) VALUES
(1, 'Admin User', 'admin@platform.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'admin', NULL, NULL, '2025-11-20 15:39:01', NULL),
(2, 'ِAhmed Mohammed', 'ahmed@example.com', '$2y$10$MMLAZbpqjrZhEGifJRJI.OcNuSmqF2fjgbU5CFc9.7UrNPFCvzaxy', 'student', '5555555555555', 'software', '2025-11-20 16:18:00', 'profile_691f599379e869.49918063.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_application` (`job_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `cvs`
--
ALTER TABLE `cvs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cvs`
--
ALTER TABLE `cvs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `cvs`
--
ALTER TABLE `cvs`
  ADD CONSTRAINT `cvs_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
