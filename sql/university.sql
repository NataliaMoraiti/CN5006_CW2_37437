-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2026 at 10:59 PM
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
-- Database: `university`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `due_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `course_id`, `title`, `description`, `due_at`, `created_at`) VALUES
(1, 1, 'Assignment 1', 'Φτιάξτε σελίδα με φόρμα και login.', '2026-04-20 23:59:00', '2026-01-12 00:59:07'),
(2, 2, 'Assignment 2', 'Φτιάξτε μια Βάση Δεδομένων για ένα κτηνιατρείο.', '2026-04-25 23:59:00', '2026-01-12 00:59:07'),
(3, 3, 'CW1', '', '2026-01-15 22:00:00', '2026-01-12 16:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(120) NOT NULL,
  `course_code` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `professor_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `course_code`, `description`, `professor_id`, `created_at`) VALUES
(1, 'Web Development', 'WD101', 'HTML/CSS/PHP - Βασικές έννοιες', 2, '2026-01-12 00:54:23'),
(2, 'Database Systems', 'DB201', 'SQL, σχέσεις, constraints', 2, '2026-01-12 00:54:23'),
(3, 'Maths for Computing', 'MTH102', 'Μαθηματικές έννοιες και δεξιότητες', 4, '2026-01-12 16:26:22'),
(4, 'Computer Systems and Networks', 'CS103', 'Αρχιτεκτονική υπολογιστών, hardware, software', 4, '2026-01-12 16:42:38');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `course_id`, `student_id`, `enrolled_at`) VALUES
(1, 1, 1, '2026-01-12 00:55:47'),
(2, 1, 3, '2026-01-12 00:55:47'),
(4, 2, 1, '2026-01-12 00:55:47'),
(5, 2, 3, '2026-01-12 00:55:47'),
(6, 4, 1, '2026-01-13 23:52:56'),
(7, 3, 1, '2026-01-13 23:52:56'),
(8, 4, 3, '2026-01-13 23:52:56'),
(9, 3, 3, '2026-01-13 23:52:56');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `professor_id` int(11) NOT NULL,
  `grade_value` decimal(5,2) NOT NULL,
  `graded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `submission_id`, `professor_id`, `grade_value`, `graded_at`) VALUES
(1, 2, 4, 65.00, '2026-01-14 01:11:16'),
(3, 1, 2, 85.00, '2026-01-15 21:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `submission_text` text DEFAULT NULL,
  `original_filename` varchar(255) NOT NULL,
  `stored_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `assignment_id`, `student_id`, `submission_text`, `original_filename`, `stored_filename`, `file_path`, `mime_type`, `file_size`, `submitted_at`) VALUES
(1, 1, 1, 'Postman test upload', 'test.docx', 'fa21b2f7900c8fc03a0ae9708b840646.docx', 'uploads/submissions/fa21b2f7900c8fc03a0ae9708b840646.docx', 'application/x-empty', 0, '2026-01-15 20:54:49'),
(2, 3, 1, '', 'CW1_MTH102.docx', '36556118d9476003d2ca7c6027175011.docx', 'uploads/submissions/36556118d9476003d2ca7c6027175011.docx', 'application/x-empty', 0, '2026-01-13 23:58:14'),
(3, 2, 1, '', 'ASSIGN2.docx', '521ffce6796652da4cff4ca8407f9193.docx', 'uploads/submissions/521ffce6796652da4cff4ca8407f9193.docx', 'application/x-empty', 0, '2026-01-14 01:36:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','professor') NOT NULL,
  `registered` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `registered`) VALUES
(1, 'Ναταλία Μωραΐτη', 'natalia@moraiti.gr', '$2y$10$V1CUrS6gzyRbJ4TtkQWfBOFO6GFlPl7R29p8F0pfdj.PUjjhElbhq', 'student', '2026-01-06 20:48:51'),
(2, 'Κωνσταντίνος Παπαδόπουλος', 'konst@papadopoulos.gr', '$2y$10$FlW7Wf7RlT4mEldjIo6eCOEuuqJ.FAUlW9lsmF4o25CmdiVDhBToG', 'professor', '2026-01-06 22:42:01'),
(3, 'Μαρία Καμπά', 'maria@kampa.gr', '$2y$10$sE9KZbnNWvG9KUqjEUfgLOYbnyU9Y72fH5.yktyLEhQYMpYDmIQcy', 'student', '2026-01-06 23:13:32'),
(4, 'Άννα Κανάκη', 'anna@kanaki.gr', '$2y$10$oX4.CgNdK40/17H9w32Zv.MLQREk2BWQrwiojYRaqkCFDX6x1LI/a', 'professor', '2026-01-07 21:35:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assign_course` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_course_code` (`course_code`),
  ADD KEY `idx_courses_professor` (`professor_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_course_student` (`course_id`,`student_id`),
  ADD KEY `idx_enroll_student` (`student_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_grade_submission` (`submission_id`),
  ADD KEY `idx_grade_prof` (`professor_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_assignment_student` (`assignment_id`,`student_id`),
  ADD KEY `idx_sub_student` (`student_id`);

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
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `fk_assign_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_professor` FOREIGN KEY (`professor_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enroll_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `fk_grade_professor` FOREIGN KEY (`professor_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_grade_submission` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `fk_sub_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sub_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
