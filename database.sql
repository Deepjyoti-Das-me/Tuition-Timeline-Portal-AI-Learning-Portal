-- =======================================================
-- Tuition Timeline & AI Learning Portal - Database Schema
-- Database: `tuition_timeline`
-- =======================================================

CREATE DATABASE IF NOT EXISTS `tuition_timeline` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tuition_timeline`;

-- -------------------------------------------------------
-- 1. Table structure for table `users` (Admin Authentication)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Admin User (Username: admin, Password: admin123)
INSERT INTO `users` (`username`, `password`) 
SELECT 'admin', '$2y$10$wE99Y57L19nZpD1eLpG9IuI1tG4i8jGvR6FkY1.6QZtK07D6W9v3S'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'admin');

-- -------------------------------------------------------
-- 2. Table structure for table `settings` (Config & Dynamic Subjects)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(50) PRIMARY KEY,
    `setting_value` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Settings (Subjects & AI Configuration)
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('subject_1', '8085 Microprocessor'),
('subject_2', 'C Programming & DSA'),
('subject_3', 'Database Management'),
('subject_4', 'Theory of Computation'),
('gemini_api_key', '');

-- -------------------------------------------------------
-- 3. Table structure for table `timeline` (Class Lectures & Notes)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `timeline` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tuition_date` DATE NOT NULL,
    `subject` VARCHAR(100) NOT NULL,
    `class_type` VARCHAR(20) DEFAULT 'Theory',
    `notes_link` VARCHAR(255) DEFAULT NULL,
    `practical_link` VARCHAR(255) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `note` TEXT DEFAULT NULL,
    `keywords` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Timeline Entries
INSERT INTO `timeline` (`tuition_date`, `subject`, `class_type`, `notes_link`, `practical_link`, `description`, `note`, `keywords`) VALUES
(CURDATE(), '8085 Microprocessor', 'Theory', 'https://drive.google.com', '', 'Pin configuration, Demultiplexing of Address/Data Bus (AD0-AD7) using 74LS373 latch and ALE signal.', 'Revise bus timing diagram for next quiz.', '8085, ALE, Demultiplexing, Latch, Bus Timing'),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'C Programming & DSA', 'Practical', 'https://github.com', 'https://onlinegdb.com', 'Implementation of Singly and Doubly Linked List with insertion, deletion, and reverse operations.', 'Practical assignment submitted by batch.', 'Linked List, Pointers, Memory Allocation, C'),
(DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Database Management', 'Theory', 'https://drive.google.com', '', 'Relational Algebra operations: Selection, Projection, Cartesian Product, Join, and Division with SQL mapping.', 'Complete exercises 4.1 to 4.5.', 'DBMS, Relational Algebra, SQL, Joins'),
(DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Theory of Computation', 'Theory', 'https://drive.google.com', '', 'Deterministic Finite Automata (DFA) construction for string ending with 01 and substring containing 101.', 'Practice state minimization techniques.', 'TOC, DFA, Automata, State Diagram');

-- -------------------------------------------------------
-- 4. Table structure for table `profiles` (Teachers & Student Showcase)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `profiles` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `role` ENUM('teacher', 'student') NOT NULL DEFAULT 'student',
    `name` VARCHAR(100) NOT NULL,
    `designation_or_batch` VARCHAR(150) NOT NULL,
    `subject_or_target` VARCHAR(150) NOT NULL,
    `bio` TEXT DEFAULT NULL,
    `emoji` VARCHAR(20) DEFAULT '🎓',
    `image_url` VARCHAR(255) DEFAULT NULL,
    `badge` VARCHAR(100) DEFAULT NULL,
    `skills_or_achievements` VARCHAR(255) DEFAULT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `phone_or_social` VARCHAR(100) DEFAULT NULL,
    `attendance_pct` INT DEFAULT 95,
    `display_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Seed Profiles
INSERT INTO `profiles` (`role`, `name`, `designation_or_batch`, `subject_or_target`, `bio`, `emoji`, `badge`, `skills_or_achievements`, `email`, `phone_or_social`, `attendance_pct`, `display_order`) VALUES
('teacher', 'BKP Sir', 'Lead CS & Microprocessor Educator', '8085 Architecture, C, C++, Data Structures', 'Passionate computer science mentor with 10+ years of teaching experience. Specializing in 8085 Microprocessor assembly, hardware interfacing, and core programming paradigms.', '👨‍🏫', 'Founder & Master Instructor', '8085 Microprocessor, C, C++, DBMS, System Architecture', 'bkpsir@tuition.edu', '+91 98765 43210', 100, 1),
('teacher', 'Assistant Faculty', 'Senior Technical Mentor', 'Database Systems & Networking', 'Expert in SQL database design and network fundamentals. Guiding students with hands-on coding and lab demonstrations.', '💻', 'Database Specialist', 'MySQL, Computer Networks, Linux, Lab Demonstrations', 'tech@tuition.edu', 'tech_mentor', 100, 2),
('student', 'Rahul Sharma', 'Batch 2025-26 (Sem 4)', 'B.Tech CS / WBUT', 'Top performing student scoring 98% in Microprocessor assembly lab exams. Solved 100+ 8085 programming challenges!', '⚡', 'Star Student 🌟', '98% in Assembly Lab, 8085 Master, 1st Rank in Quiz', 'rahul@student.edu', '@rahul_cs', 98, 1),
('student', 'Priya Roy', 'Batch 2025-26 (Sem 4)', 'BCA / Computer Applications', 'Dedicated learner with outstanding performance in Database Management Systems and algorithm optimizations.', '🌟', 'Top Ranker 🏆', 'DBMS Topper, Perfect Attendance, Project Excellence', 'priya@student.edu', '@priya_roy', 96, 2);

-- -------------------------------------------------------
-- 5. Table structure for table `ai_knowledge` (Admin AI Training Base)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ai_knowledge` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `question` TEXT NOT NULL,
    `answer` TEXT NOT NULL,
    `category` VARCHAR(50) DEFAULT 'General',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample AI Knowledge Entries
INSERT INTO `ai_knowledge` (`question`, `answer`, `category`) VALUES
('When are the tuition classes held?', 'Tuition classes are held on scheduled weekdays and weekend batches as posted in the tuition timeline announcements.', 'Schedule'),
('Where can I download class notes and code files?', 'Every session on the timeline has a direct download link for lecture notes and practical code snippets.', 'Materials'),
('How can I contact BKP Sir for doubt clearing?', 'You can reach out during batch doubt sessions or contact via email at bkpsir@tuition.edu or the registered batch phone group.', 'Contact');

-- -------------------------------------------------------
-- 6. Table structure for table `ai_interactions` (AI Chat Logs & Feedback)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ai_interactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_query` TEXT NOT NULL,
    `bot_response` TEXT NOT NULL,
    `is_helpful` TINYINT DEFAULT NULL,
    `admin_correction` TEXT DEFAULT NULL,
    `admin_approved` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
