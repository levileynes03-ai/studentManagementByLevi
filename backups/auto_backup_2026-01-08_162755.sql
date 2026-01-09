-- Auto Backup Before Clear
-- Generated: 2026-01-08 16:27:55

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `date_of_birth`, `created_at`) VALUES ('1', 'Alice', 'Anderson', 'alice@example.com', '2000-01-10', '2026-01-08 23:03:28');
INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `date_of_birth`, `created_at`) VALUES ('2', 'Bob', 'Brown', 'bob@example.com', '1999-05-22', '2026-01-08 23:03:28');
INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `date_of_birth`, `created_at`) VALUES ('3', 'Carol', 'Clark', 'carol@example.com', '2001-09-15', '2026-01-08 23:03:28');
INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `date_of_birth`, `created_at`) VALUES ('4', 'rowell', 'tan', 'email@email.com', '2025-12-31', '2026-01-08 23:03:39');
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_name` varchar(100) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_code` (`course_code`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`id`, `course_name`, `course_code`) VALUES ('1', 'Introduction to Databases', 'DB101');
INSERT INTO `courses` (`id`, `course_name`, `course_code`) VALUES ('2', 'Web Development Basics', 'WEB100');
INSERT INTO `courses` (`id`, `course_name`, `course_code`) VALUES ('3', 'Data Structures', 'CS201');
INSERT INTO `courses` (`id`, `course_name`, `course_code`) VALUES ('4', 'dwsadafd', 'ADAS');
DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_date` date DEFAULT curdate(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`,`course_id`),
  KEY `idx_student` (`student_id`),
  KEY `idx_course` (`course_id`),
  CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `enrollment_date`) VALUES ('1', '1', '1', '2026-01-08');
INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `enrollment_date`) VALUES ('2', '1', '2', '2026-01-08');
INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `enrollment_date`) VALUES ('3', '2', '3', '2026-01-08');
INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `enrollment_date`) VALUES ('4', '3', '2', '2026-01-08');
DROP TABLE IF EXISTS `grades`;
CREATE TABLE `grades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `enrollment_id` int(11) NOT NULL,
  `grade` enum('A+','A','A-','B+','B','B-','C+','C','C-','D+','D','F') NOT NULL,
  `graded_date` date DEFAULT curdate(),
  PRIMARY KEY (`id`),
  KEY `idx_enrollment` (`enrollment_id`),
  CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('1', '1', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('2', '2', 'B+', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('3', '3', 'A-', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('4', '4', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('5', '1', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('6', '2', 'B+', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('7', '3', 'A-', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('8', '4', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('9', '1', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('10', '2', 'B+', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('11', '3', 'A-', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('12', '4', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('13', '1', 'A', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('14', '2', 'B+', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('15', '3', 'A-', '2026-01-08');
INSERT INTO `grades` (`id`, `enrollment_id`, `grade`, `graded_date`) VALUES ('16', '4', 'A', '2026-01-08');

SET FOREIGN_KEY_CHECKS=1;
