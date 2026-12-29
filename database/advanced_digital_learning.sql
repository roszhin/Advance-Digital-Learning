-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Oct 11, 2026 at 11:40 AM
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
-- Database: `advanced_digital_learning`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Web Development', '2026-07-11 08:05:08'),
(2, 'Data Science', '2026-07-11 08:05:08'),
(3, 'Digital Marketing', '2026-07-11 08:05:08'),
(4, 'Embedded Systems', '2026-07-22 15:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `certificate_number` varchar(100) NOT NULL,
  `issue_date` datetime NOT NULL,
  `overall_percentage` float DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `student_id`, `course_id`, `certificate_number`, `issue_date`, `overall_percentage`, `file_path`, `created_at`) VALUES
(4, 5, 28, 'ADL-20260921-2395', '2026-09-21 10:18:43', 80, NULL, '2026-09-21 08:18:43'),
(5, 6, 28, 'ADL-20260921-7990', '2026-09-21 10:32:59', 60, NULL, '2026-09-21 08:32:59');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `difficulty` enum('Beginner','Intermediate','Advanced') DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `category_id`, `faculty_id`, `difficulty`, `thumbnail`, `created_at`) VALUES
(1, 'SQL & Database Analytics', 'Learn SQL queries and database concepts for extracting, analyzing, and managing large datasets.', 2, 3, 'Advanced', 'default.jpg', '2026-07-11 09:02:00'),
(2, 'Machine Learning Fundamentals', 'Learn supervised and unsupervised learning algorithms and how to build basic predictive models.', 2, 3, 'Beginner', 'default.jpg', '2026-07-11 09:02:32'),
(3, 'Data Visualization', 'Learn how to represent data using charts and visualizations with tools such as Matplotlib, Seaborn, and Power BI.', 2, 3, 'Intermediate', 'default.jpg', '2026-07-11 09:02:58'),
(4, 'Data Analysis with Pandas', 'Learn to clean, transform, analyze, and organize datasets using Python and Pandas.', 2, 3, 'Advanced', 'default.jpg', '2026-07-11 09:45:04'),
(5, 'Statistics for Data Science', 'Learn probability, statistics, distributions, hypothesis testing, and other mathematical concepts used in data analysis.', 2, 3, 'Intermediate', 'default.jpg', '2026-07-11 09:45:04'),
(8, 'Python for Data Science', 'Learn Python programming and libraries commonly used for data analysis and data science.', 2, 3, 'Beginner', 'default-course.jpg', '2026-07-22 15:43:07'),
(9, 'Google Ads & PPC Marketing', 'Learn how paid advertising works and how to create, manage, and analyze search and display campaigns.', 3, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(10, 'Email Marketing', 'Learn how to create email campaigns, manage subscribers, and use email to engage customers.', 3, 3, 'Beginner', 'default-course.jpg', '2026-07-22 15:43:07'),
(11, 'Content Marketing', 'Learn how to create useful content such as blogs, videos, and social media posts to attract audiences.', 3, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(12, 'Social Media Marketing', 'Learn how to promote brands and products through platforms such as Instagram, Facebook, LinkedIn, and X.', 3, 3, 'Beginner', 'default-course.jpg', '2026-07-22 15:43:07'),
(13, 'Search Engine Optimization (SEO)', 'Learn techniques for improving website visibility and ranking in search engines.', 3, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(14, 'Digital Marketing Fundamentals', 'Learn the basics of online marketing, customer engagement, branding, and digital strategies.', 3, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(15, 'Embedded Systems Design', 'Learn hardware-software integration, communication protocols, real-time concepts, and embedded system architecture.', 4, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(16, 'Embedded Systems with Raspberry Pi', 'Learn Linux-based embedded development and create projects using Raspberry Pi and electronic components.', 4, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(17, 'Arduino Development', 'Learn Arduino programming and build projects using sensors, motors, LEDs, and other components.', 4, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(18, 'Microcontroller Programming', 'Learn how to program microcontrollers, work with GPIO, timers, interrupts, and peripherals.', 4, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(19, 'Embedded C Programming', 'Learn C programming concepts used for developing software for microcontrollers and embedded devices.', 4, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(20, 'Web Development with PHP & MySQL', 'Learn PHP for server-side development and MySQL for storing and managing website data.', 1, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(21, 'Full-Stack Web Development', 'Learn frontend, backend, databases, APIs, authentication, and deployment to build complete web applications.', 1, 3, 'Intermediate', 'default-course.jpg', '2026-07-22 15:43:07'),
(22, 'Backend Development with Node.js', 'Learn server-side programming, APIs, databases, and backend development using Node.js.', 1, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(23, 'Frontend Development with React', 'Learn React.js to build modern, responsive, and reusable user interfaces.', 1, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(24, 'JavaScript Development', 'Learn JavaScript programming, DOM manipulation, events, and interactive web features.', 1, 3, 'Advanced', 'default-course.jpg', '2026-07-22 15:43:07'),
(25, 'HTML & CSS Fundamentals', 'Learn how to create and style the basic structure of websites using HTML and CSS.', 1, 3, 'Intermediate', '1789621553_5078.jpg', '2026-07-22 15:43:07'),
(26, 'Internet of Things', 'Learn how embedded devices communicate with the internet and develop connected IoT applications.', 4, 3, 'Beginner', '1789621503_2568.avif', '2026-07-22 15:43:07'),
(28, 'Cloud Computing', 'About Cloud Computing', 1, 3, 'Beginner', '1789621337_4831.jpg', '2026-09-08 05:45:31');

-- --------------------------------------------------------

--
-- Table structure for table `course_reviews`
--

CREATE TABLE `course_reviews` (
  `review_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `experience` enum('Excellent','Very Good','Good','Average','Poor') NOT NULL,
  `liked_most` text NOT NULL,
  `learning_difficulty` text NOT NULL,
  `improvement_areas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`improvement_areas`)),
  `recommendation` enum('Yes','Maybe','No') NOT NULL DEFAULT 'Maybe',
  `additional_feedback` text DEFAULT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_reviews`
--

INSERT INTO `course_reviews` (`review_id`, `course_id`, `student_id`, `faculty_id`, `rating`, `experience`, `liked_most`, `learning_difficulty`, `improvement_areas`, `recommendation`, `additional_feedback`, `review_date`) VALUES
(2, 28, 5, 3, 4, 'Good', 'Examples, Videos', 'Course duration is very short.', '[\"Course Content\",\"Audio Quality\",\"Need More Practical Sessions\"]', 'Yes', 'Improve course duration', '2026-09-21 08:18:27'),
(3, 28, 6, 3, 3, 'Average', 'Examples, Videos, Clear Explanation\r\nExamples, Videos', 'Audio quality', '[\"Quiz Difficulty\",\"Course Duration\"]', 'Maybe', '', '2026-09-21 08:32:42');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `status` enum('enrolled','completed') DEFAULT 'enrolled',
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `status`, `enrolled_at`, `completed_at`) VALUES
(10, 5, 28, 'completed', '2026-09-21 08:13:36', '2026-09-21 13:48:27'),
(11, 5, 26, 'enrolled', '2026-09-21 08:20:21', NULL),
(12, 6, 28, 'completed', '2026-09-21 08:27:28', '2026-09-21 14:02:42');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `course_rating` int(11) DEFAULT NULL CHECK (`course_rating` between 1 and 5),
  `faculty_rating` int(11) DEFAULT NULL CHECK (`faculty_rating` between 1 and 5),
  `video_quality` enum('Poor','Average','Good','Excellent') DEFAULT NULL,
  `content_quality` enum('Poor','Average','Good','Excellent') DEFAULT NULL,
  `would_recommend` tinyint(1) DEFAULT NULL,
  `suggestions` text DEFAULT NULL,
  `improve` text DEFAULT NULL,
  `remain_same` text DEFAULT NULL,
  `overall_experience` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_verification`
--

CREATE TABLE `otp_verification` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_verification`
--

INSERT INTO `otp_verification` (`id`, `email`, `otp`, `expires_at`, `created_at`) VALUES
(1, 'sherinjclausen@gmail.com', '288118', '2026-07-11 10:44:40', '2026-07-11 08:34:40'),
(2, 'sherinjclasen@gmail.com', '704151', '2026-07-11 10:45:53', '2026-07-11 08:35:53'),
(3, 'sherinjclasen@gmail.com', '846704', '2026-07-11 10:47:08', '2026-07-11 08:37:08'),
(8, 'sherinjclasen@gmail.com', '454964', '2026-07-16 22:39:07', '2026-07-16 16:59:07'),
(9, 'sherinjclasen@gmail.com', '282597', '2026-09-21 13:50:27', '2026-09-21 08:10:27'),
(10, 'sherinjclasen@gmail.com', '108138', '2026-09-21 13:52:42', '2026-09-21 08:12:42'),
(11, 'saranghaemoarmy@gmail.com', '194654', '2026-09-21 14:03:38', '2026-09-21 08:23:38'),
(12, 'beomgyups5@gmail.com', '656507', '2026-09-21 14:06:07', '2026-09-21 08:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` enum('A','B','C','D') NOT NULL,
  `difficulty` enum('Easy','Medium','Hard') DEFAULT 'Medium',
  `explanation` text DEFAULT NULL,
  `marks` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `explanation`, `marks`) VALUES
(1, 1, 'What language is used for the backend?', 'Python', 'PHP', 'Ruby', 'Java', 'B', 'Medium', NULL, 1),
(2, 1, 'Which database are we using?', 'MongoDB', 'PostgreSQL', 'MySQL', 'SQLite', 'C', 'Medium', NULL, 1),
(3, 1, 'What is Glassmorphism?', 'A CSS styling trend', 'A PHP framework', 'A database engine', 'A video format', 'A', 'Medium', NULL, 1),
(4, 2, 'What does PDO stand for?', 'PHP Data Objects', 'Personal Data Output', 'Private Database Object', 'Public Data Overview', 'A', 'Medium', NULL, 1),
(5, 2, 'Which SQL command is used to add data?', 'SELECT', 'UPDATE', 'INSERT', 'DELETE', 'C', 'Medium', NULL, 1),
(6, 3, 'Which villain makes a reappearance?', 'Thanos', 'Doctor Octopus', 'Ultron', 'Hela', 'B', 'Medium', NULL, 1),
(7, 3, 'What is the main theme of this trailer?', 'Time Travel', 'The Multiverse', 'Alien Invasion', 'Robotics', 'B', 'Medium', NULL, 1),
(8, 4, 'What organization captures Loki?', 'SHIELD', 'SWORD', 'TVA', 'HYDRA', 'C', 'Medium', NULL, 1),
(9, 4, 'Who does Loki interact with prominently?', 'Mobius', 'Nick Fury', 'Phil Coulson', 'Maria Hill', 'A', 'Medium', NULL, 1),
(10, 5, 'What is the name of Peter Parker\'s aunt?', 'May', 'Mary', 'Martha', 'Michelle', 'A', 'Medium', NULL, 1),
(11, 5, 'What is the name of Star-Lord\'s primary spaceship?', 'The Milano', 'The Benatar', 'The Bowie', 'The Sovereign', 'A', 'Medium', NULL, 1),
(12, 5, 'What is the true identity of the Winter Soldier?', 'Bucky Barnes', 'Sam Wilson', 'Steve Rogers', 'John Walker', 'A', 'Medium', NULL, 1),
(13, 5, 'Which Avenger is the god of thunder from Asgard?', 'Thor', 'Hulk', 'Captain America', 'Hawkeye', 'A', 'Medium', NULL, 1),
(14, 5, 'Which massive entity ultimately destroyed Asgard to defeat Hela?', 'Hela', 'Surtur', 'Thanos', 'Malekith', 'B', 'Medium', NULL, 1),
(15, 6, 'Which Avenger is the god of thunder from Asgard?', 'Thor', 'Hulk', 'Captain America', 'Hawkeye', 'A', 'Medium', NULL, 1),
(16, 6, 'What indestructible metal is Captain America\'s shield made of?', 'Adamantium', 'Vibranium', 'Promethium', 'Carbonadium', 'B', 'Medium', NULL, 1),
(17, 6, 'How many Infinity Stones are there?', '4', '5', '6', '7', 'C', 'Medium', NULL, 1),
(18, 6, 'Which massive entity ultimately destroyed Asgard to defeat Hela?', 'Hela', 'Surtur', 'Thanos', 'Malekith', 'B', 'Medium', NULL, 1),
(19, 6, 'What is the name of Star-Lord\'s primary spaceship?', 'The Milano', 'The Benatar', 'The Bowie', 'The Sovereign', 'A', 'Medium', NULL, 1),
(20, 1, 'What is the true identity of the Winter Soldier?', 'Bucky Barnes', 'Sam Wilson', 'Steve Rogers', 'John Walker', 'A', 'Medium', NULL, 1),
(21, 1, 'What aggressive alien race attacks New York in the first Avengers movie?', 'Skrulls', 'Kree', 'Chitauri', 'Outriders', 'C', 'Medium', NULL, 1),
(22, 2, 'What is the real name of the Black Panther?', 'T\'Challa', 'N\'Jadaka', 'M\'Baku', 'W\'Kabi', 'A', 'Medium', NULL, 1),
(23, 2, 'What indestructible metal is Captain America\'s shield made of?', 'Adamantium', 'Vibranium', 'Promethium', 'Carbonadium', 'B', 'Medium', NULL, 1),
(24, 2, 'Which massive entity ultimately destroyed Asgard to defeat Hela?', 'Hela', 'Surtur', 'Thanos', 'Malekith', 'B', 'Medium', NULL, 1),
(25, 3, 'What is the true identity of the Winter Soldier?', 'Bucky Barnes', 'Sam Wilson', 'Steve Rogers', 'John Walker', 'A', 'Medium', NULL, 1),
(26, 3, 'What aggressive alien race attacks New York in the first Avengers movie?', 'Skrulls', 'Kree', 'Chitauri', 'Outriders', 'C', 'Medium', NULL, 1),
(27, 3, 'What is the real name of the Black Panther?', 'T\'Challa', 'N\'Jadaka', 'M\'Baku', 'W\'Kabi', 'A', 'Medium', NULL, 1),
(28, 4, 'What is the name of the organization that monitors the Sacred Timeline?', 'TVA', 'SHIELD', 'SWORD', 'ARMOR', 'A', 'Medium', NULL, 1),
(29, 4, 'What is the true identity of the Winter Soldier?', 'Bucky Barnes', 'Sam Wilson', 'Steve Rogers', 'John Walker', 'A', 'Medium', NULL, 1),
(30, 4, 'What is the name of Tony Stark\'s first AI assistant?', 'JARVIS', 'FRIDAY', 'EDITH', 'KAREN', 'A', 'Medium', NULL, 1),
(31, 7, 'Question 1: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(32, 7, 'Question 2: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(33, 7, 'Question 3: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(34, 7, 'Question 4: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(35, 7, 'Question 5: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(36, 7, 'Question 6: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(37, 7, 'Question 7: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(38, 7, 'Question 8: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(39, 7, 'Question 9: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(40, 7, 'Question 10: What is the primary focus of Module 1: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(41, 8, 'Question 1: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(42, 8, 'Question 2: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(43, 8, 'Question 3: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(44, 8, 'Question 4: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(45, 8, 'Question 5: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(46, 8, 'Question 6: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(47, 8, 'Question 7: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(48, 8, 'Question 8: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(49, 8, 'Question 9: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(50, 8, 'Question 10: What is the primary focus of Module 2: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(51, 9, 'Question 1: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(52, 9, 'Question 2: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(53, 9, 'Question 3: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(54, 9, 'Question 4: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(55, 9, 'Question 5: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(56, 9, 'Question 6: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(57, 9, 'Question 7: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(58, 9, 'Question 8: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(59, 9, 'Question 9: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(60, 9, 'Question 10: What is the primary focus of Module 3: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(61, 10, 'Question 1: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(62, 10, 'Question 2: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(63, 10, 'Question 3: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(64, 10, 'Question 4: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(65, 10, 'Question 5: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(66, 10, 'Question 6: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(67, 10, 'Question 7: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(68, 10, 'Question 8: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(69, 10, 'Question 9: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(70, 10, 'Question 10: What is the primary focus of Module 4: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(71, 11, 'Question 1: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(72, 11, 'Question 2: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(73, 11, 'Question 3: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(74, 11, 'Question 4: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(75, 11, 'Question 5: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(76, 11, 'Question 6: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(77, 11, 'Question 7: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(78, 11, 'Question 8: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(79, 11, 'Question 9: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(80, 11, 'Question 10: What is the primary focus of Module 5: Fundamentals of Advanced Web Swinging Physics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Advanced Web Swinging Physics.', 1),
(81, 12, 'Question 1: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(82, 12, 'Question 2: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(83, 12, 'Question 3: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(84, 12, 'Question 4: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(85, 12, 'Question 5: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(86, 12, 'Question 6: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(87, 12, 'Question 7: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(88, 12, 'Question 8: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(89, 12, 'Question 9: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(90, 12, 'Question 10: What is the primary focus of Module 1: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(91, 13, 'Question 1: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(92, 13, 'Question 2: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(93, 13, 'Question 3: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(94, 13, 'Question 4: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(95, 13, 'Question 5: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(96, 13, 'Question 6: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(97, 13, 'Question 7: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(98, 13, 'Question 8: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(99, 13, 'Question 9: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(100, 13, 'Question 10: What is the primary focus of Module 2: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(101, 14, 'Question 1: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(102, 14, 'Question 2: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(103, 14, 'Question 3: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(104, 14, 'Question 4: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(105, 14, 'Question 5: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(106, 14, 'Question 6: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(107, 14, 'Question 7: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(108, 14, 'Question 8: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(109, 14, 'Question 9: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(110, 14, 'Question 10: What is the primary focus of Module 3: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(111, 15, 'Question 1: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(112, 15, 'Question 2: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(113, 15, 'Question 3: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(114, 15, 'Question 4: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(115, 15, 'Question 5: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(116, 15, 'Question 6: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(117, 15, 'Question 7: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(118, 15, 'Question 8: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(119, 15, 'Question 9: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(120, 15, 'Question 10: What is the primary focus of Module 4: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(121, 16, 'Question 1: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(122, 16, 'Question 2: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(123, 16, 'Question 3: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(124, 16, 'Question 4: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(125, 16, 'Question 5: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(126, 16, 'Question 6: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(127, 16, 'Question 7: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(128, 16, 'Question 8: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(129, 16, 'Question 9: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(130, 16, 'Question 10: What is the primary focus of Module 5: Fundamentals of Billionaire Tech Engineering?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Billionaire Tech Engineering.', 1),
(131, 17, 'Question 1: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(132, 17, 'Question 2: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(133, 17, 'Question 3: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(134, 17, 'Question 4: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(135, 17, 'Question 5: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(136, 17, 'Question 6: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(137, 17, 'Question 7: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(138, 17, 'Question 8: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(139, 17, 'Question 9: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(140, 17, 'Question 10: What is the primary focus of Module 1: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(141, 18, 'Question 1: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(142, 18, 'Question 2: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(143, 18, 'Question 3: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(144, 18, 'Question 4: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(145, 18, 'Question 5: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(146, 18, 'Question 6: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(147, 18, 'Question 7: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(148, 18, 'Question 8: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(149, 18, 'Question 9: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(150, 18, 'Question 10: What is the primary focus of Module 2: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(151, 19, 'Question 1: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(152, 19, 'Question 2: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(153, 19, 'Question 3: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(154, 19, 'Question 4: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(155, 19, 'Question 5: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(156, 19, 'Question 6: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(157, 19, 'Question 7: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(158, 19, 'Question 8: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(159, 19, 'Question 9: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(160, 19, 'Question 10: What is the primary focus of Module 3: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(161, 20, 'Question 1: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(162, 20, 'Question 2: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(163, 20, 'Question 3: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(164, 20, 'Question 4: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(165, 20, 'Question 5: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(166, 20, 'Question 6: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(167, 20, 'Question 7: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(168, 20, 'Question 8: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(169, 20, 'Question 9: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(170, 20, 'Question 10: What is the primary focus of Module 4: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(171, 21, 'Question 1: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(172, 21, 'Question 2: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(173, 21, 'Question 3: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(174, 21, 'Question 4: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(175, 21, 'Question 5: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(176, 21, 'Question 6: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(177, 21, 'Question 7: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(178, 21, 'Question 8: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(179, 21, 'Question 9: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(180, 21, 'Question 10: What is the primary focus of Module 5: Fundamentals of Kryptonian Energy Systems?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Medium', 'Because it is the foundation of Kryptonian Energy Systems.', 1),
(181, 22, 'Question 1: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(182, 22, 'Question 2: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(183, 22, 'Question 3: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(184, 22, 'Question 4: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(185, 22, 'Question 5: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(186, 22, 'Question 6: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(187, 22, 'Question 7: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(188, 22, 'Question 8: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(189, 22, 'Question 9: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(190, 22, 'Question 10: What is the primary focus of Module 1: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(191, 23, 'Question 1: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(192, 23, 'Question 2: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(193, 23, 'Question 3: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(194, 23, 'Question 4: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(195, 23, 'Question 5: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(196, 23, 'Question 6: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(197, 23, 'Question 7: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(198, 23, 'Question 8: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(199, 23, 'Question 9: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(200, 23, 'Question 10: What is the primary focus of Module 2: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(201, 24, 'Question 1: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(202, 24, 'Question 2: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(203, 24, 'Question 3: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1);
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `explanation`, `marks`) VALUES
(204, 24, 'Question 4: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(205, 24, 'Question 5: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(206, 24, 'Question 6: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(207, 24, 'Question 7: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(208, 24, 'Question 8: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(209, 24, 'Question 9: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(210, 24, 'Question 10: What is the primary focus of Module 3: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(211, 25, 'Question 1: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(212, 25, 'Question 2: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(213, 25, 'Question 3: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(214, 25, 'Question 4: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(215, 25, 'Question 5: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(216, 25, 'Question 6: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(217, 25, 'Question 7: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(218, 25, 'Question 8: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(219, 25, 'Question 9: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(220, 25, 'Question 10: What is the primary focus of Module 4: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(221, 26, 'Question 1: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(222, 26, 'Question 2: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(223, 26, 'Question 3: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(224, 26, 'Question 4: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(225, 26, 'Question 5: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(226, 26, 'Question 6: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(227, 26, 'Question 7: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(228, 26, 'Question 8: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(229, 26, 'Question 9: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(230, 26, 'Question 10: What is the primary focus of Module 5: Fundamentals of Amazonian Combat Strategy?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Hard', 'Because it is the foundation of Amazonian Combat Strategy.', 1),
(231, 27, 'Question 1: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(232, 27, 'Question 2: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(233, 27, 'Question 3: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(234, 27, 'Question 4: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(235, 27, 'Question 5: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(236, 27, 'Question 6: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(237, 27, 'Question 7: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(238, 27, 'Question 8: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(239, 27, 'Question 9: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(240, 27, 'Question 10: What is the primary focus of Module 1: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(241, 28, 'Question 1: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(242, 28, 'Question 2: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(243, 28, 'Question 3: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(244, 28, 'Question 4: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(245, 28, 'Question 5: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(246, 28, 'Question 6: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(247, 28, 'Question 7: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(248, 28, 'Question 8: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(249, 28, 'Question 9: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(250, 28, 'Question 10: What is the primary focus of Module 2: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(251, 29, 'Question 1: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(252, 29, 'Question 2: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(253, 29, 'Question 3: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(254, 29, 'Question 4: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(255, 29, 'Question 5: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(256, 29, 'Question 6: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(257, 29, 'Question 7: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(258, 29, 'Question 8: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(259, 29, 'Question 9: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(260, 29, 'Question 10: What is the primary focus of Module 3: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(261, 30, 'Question 1: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(262, 30, 'Question 2: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(263, 30, 'Question 3: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(264, 30, 'Question 4: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(265, 30, 'Question 5: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(266, 30, 'Question 6: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(267, 30, 'Question 7: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(268, 30, 'Question 8: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(269, 30, 'Question 9: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(270, 30, 'Question 10: What is the primary focus of Module 4: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(271, 31, 'Question 1: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(272, 31, 'Question 2: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(273, 31, 'Question 3: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(274, 31, 'Question 4: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(275, 31, 'Question 5: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(276, 31, 'Question 6: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(277, 31, 'Question 7: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(278, 31, 'Question 8: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(279, 31, 'Question 9: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(280, 31, 'Question 10: What is the primary focus of Module 5: Fundamentals of Wakandan Vibranium Application?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Wakandan Vibranium Application.', 1),
(281, 32, 'Question 1: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(282, 32, 'Question 2: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(283, 32, 'Question 3: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(284, 32, 'Question 4: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(285, 32, 'Question 5: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(286, 32, 'Question 6: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(287, 32, 'Question 7: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(288, 32, 'Question 8: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(289, 32, 'Question 9: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(290, 32, 'Question 10: What is the primary focus of Module 1: Fundamentals of Asgardian Astrophysics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(291, 33, 'Question 1: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(292, 33, 'Question 2: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(293, 33, 'Question 3: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(294, 33, 'Question 4: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(295, 33, 'Question 5: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(296, 33, 'Question 6: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(297, 33, 'Question 7: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(298, 33, 'Question 8: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(299, 33, 'Question 9: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(300, 33, 'Question 10: What is the primary focus of Module 2: Fundamentals of Asgardian Astrophysics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(301, 34, 'Question 1: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(302, 34, 'Question 2: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(303, 34, 'Question 3: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(304, 34, 'Question 4: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(305, 34, 'Question 5: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(306, 34, 'Question 6: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(307, 34, 'Question 7: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(308, 34, 'Question 8: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(309, 34, 'Question 9: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(310, 34, 'Question 10: What is the primary focus of Module 3: Fundamentals of Asgardian Astrophysics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(311, 35, 'Question 1: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(312, 35, 'Question 2: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(313, 35, 'Question 3: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(314, 35, 'Question 4: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(315, 35, 'Question 5: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(316, 35, 'Question 6: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(317, 35, 'Question 7: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(318, 35, 'Question 8: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(319, 35, 'Question 9: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(320, 35, 'Question 10: What is the primary focus of Module 4: Fundamentals of Asgardian Astrophysics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(321, 36, 'Question 1: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(322, 36, 'Question 2: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(323, 36, 'Question 3: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(324, 36, 'Question 4: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(325, 36, 'Question 5: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(326, 36, 'Question 6: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(327, 36, 'Question 7: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(328, 36, 'Question 8: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(329, 36, 'Question 9: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(330, 36, 'Question 10: What is the primary focus of Module 5: Fundamentals of Asgardian Astrophysics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Asgardian Astrophysics.', 1),
(331, 37, 'Question 1: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(332, 37, 'Question 2: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(333, 37, 'Question 3: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(334, 37, 'Question 4: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(335, 37, 'Question 5: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(336, 37, 'Question 6: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(337, 37, 'Question 7: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(338, 37, 'Question 8: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(339, 37, 'Question 9: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(340, 37, 'Question 10: What is the primary focus of Module 1: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(341, 38, 'Question 1: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(342, 38, 'Question 2: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(343, 38, 'Question 3: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(344, 38, 'Question 4: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(345, 38, 'Question 5: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(346, 38, 'Question 6: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(347, 38, 'Question 7: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(348, 38, 'Question 8: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(349, 38, 'Question 9: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(350, 38, 'Question 10: What is the primary focus of Module 2: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(351, 39, 'Question 1: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(352, 39, 'Question 2: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(353, 39, 'Question 3: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(354, 39, 'Question 4: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(355, 39, 'Question 5: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(356, 39, 'Question 6: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(357, 39, 'Question 7: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(358, 39, 'Question 8: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(359, 39, 'Question 9: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(360, 39, 'Question 10: What is the primary focus of Module 3: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(361, 40, 'Question 1: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(362, 40, 'Question 2: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(363, 40, 'Question 3: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(364, 40, 'Question 4: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(365, 40, 'Question 5: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(366, 40, 'Question 6: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(367, 40, 'Question 7: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(368, 40, 'Question 8: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(369, 40, 'Question 9: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(370, 40, 'Question 10: What is the primary focus of Module 4: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(371, 41, 'Question 1: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(372, 41, 'Question 2: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(373, 41, 'Question 3: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(374, 41, 'Question 4: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(375, 41, 'Question 5: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(376, 41, 'Question 6: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(377, 41, 'Question 7: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(378, 41, 'Question 8: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(379, 41, 'Question 9: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(380, 41, 'Question 10: What is the primary focus of Module 5: Fundamentals of Bat-Gadget Prototyping?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Bat-Gadget Prototyping.', 1),
(381, 42, 'Question 1: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(382, 42, 'Question 2: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(383, 42, 'Question 3: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(384, 42, 'Question 4: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(385, 42, 'Question 5: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(386, 42, 'Question 6: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(387, 42, 'Question 7: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(388, 42, 'Question 8: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(389, 42, 'Question 9: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(390, 42, 'Question 10: What is the primary focus of Module 1: Fundamentals of Gamma Radiation Safety?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(391, 43, 'Question 1: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(392, 43, 'Question 2: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(393, 43, 'Question 3: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(394, 43, 'Question 4: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1);
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `explanation`, `marks`) VALUES
(395, 43, 'Question 5: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(396, 43, 'Question 6: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(397, 43, 'Question 7: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(398, 43, 'Question 8: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(399, 43, 'Question 9: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(400, 43, 'Question 10: What is the primary focus of Module 2: Fundamentals of Gamma Radiation Safety?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(401, 44, 'Question 1: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(402, 44, 'Question 2: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(403, 44, 'Question 3: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(404, 44, 'Question 4: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(405, 44, 'Question 5: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(406, 44, 'Question 6: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(407, 44, 'Question 7: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(408, 44, 'Question 8: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(409, 44, 'Question 9: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(410, 44, 'Question 10: What is the primary focus of Module 3: Fundamentals of Gamma Radiation Safety?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(411, 45, 'Question 1: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(412, 45, 'Question 2: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(413, 45, 'Question 3: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(414, 45, 'Question 4: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(415, 45, 'Question 5: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(416, 45, 'Question 6: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(417, 45, 'Question 7: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(418, 45, 'Question 8: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(419, 45, 'Question 9: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(420, 45, 'Question 10: What is the primary focus of Module 4: Fundamentals of Gamma Radiation Safety?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(421, 46, 'Question 1: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(422, 46, 'Question 2: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(423, 46, 'Question 3: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(424, 46, 'Question 4: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(425, 46, 'Question 5: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(426, 46, 'Question 6: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(427, 46, 'Question 7: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(428, 46, 'Question 8: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(429, 46, 'Question 9: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(430, 46, 'Question 10: What is the primary focus of Module 5: Fundamentals of Gamma Radiation Safety?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Gamma Radiation Safety.', 1),
(431, 47, 'Question 1: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(432, 47, 'Question 2: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(433, 47, 'Question 3: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(434, 47, 'Question 4: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(435, 47, 'Question 5: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(436, 47, 'Question 6: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(437, 47, 'Question 7: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(438, 47, 'Question 8: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(439, 47, 'Question 9: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(440, 47, 'Question 10: What is the primary focus of Module 1: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(441, 48, 'Question 1: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(442, 48, 'Question 2: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(443, 48, 'Question 3: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(444, 48, 'Question 4: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(445, 48, 'Question 5: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(446, 48, 'Question 6: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(447, 48, 'Question 7: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(448, 48, 'Question 8: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(449, 48, 'Question 9: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(450, 48, 'Question 10: What is the primary focus of Module 2: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(451, 49, 'Question 1: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(452, 49, 'Question 2: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(453, 49, 'Question 3: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(454, 49, 'Question 4: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(455, 49, 'Question 5: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(456, 49, 'Question 6: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(457, 49, 'Question 7: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(458, 49, 'Question 8: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(459, 49, 'Question 9: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(460, 49, 'Question 10: What is the primary focus of Module 3: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(461, 50, 'Question 1: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(462, 50, 'Question 2: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(463, 50, 'Question 3: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(464, 50, 'Question 4: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(465, 50, 'Question 5: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(466, 50, 'Question 6: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(467, 50, 'Question 7: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(468, 50, 'Question 8: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(469, 50, 'Question 9: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(470, 50, 'Question 10: What is the primary focus of Module 4: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(471, 51, 'Question 1: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(472, 51, 'Question 2: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(473, 51, 'Question 3: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(474, 51, 'Question 4: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(475, 51, 'Question 5: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Medium', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(476, 51, 'Question 6: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(477, 51, 'Question 7: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(478, 51, 'Question 8: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(479, 51, 'Question 9: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(480, 51, 'Question 10: What is the primary focus of Module 5: Fundamentals of Sorcerer Supreme Mysticism?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Sorcerer Supreme Mysticism.', 1),
(481, 52, 'Question 1: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(482, 52, 'Question 2: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(483, 52, 'Question 3: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(484, 52, 'Question 4: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(485, 52, 'Question 5: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(486, 52, 'Question 6: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(487, 52, 'Question 7: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(488, 52, 'Question 8: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(489, 52, 'Question 9: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(490, 52, 'Question 10: What is the primary focus of Module 1: Fundamentals of Speed Force Mechanics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(491, 53, 'Question 1: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(492, 53, 'Question 2: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(493, 53, 'Question 3: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(494, 53, 'Question 4: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(495, 53, 'Question 5: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(496, 53, 'Question 6: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(497, 53, 'Question 7: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(498, 53, 'Question 8: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(499, 53, 'Question 9: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(500, 53, 'Question 10: What is the primary focus of Module 2: Fundamentals of Speed Force Mechanics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(501, 54, 'Question 1: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(502, 54, 'Question 2: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(503, 54, 'Question 3: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(504, 54, 'Question 4: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(505, 54, 'Question 5: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(506, 54, 'Question 6: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(507, 54, 'Question 7: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(508, 54, 'Question 8: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(509, 54, 'Question 9: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(510, 54, 'Question 10: What is the primary focus of Module 3: Fundamentals of Speed Force Mechanics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(511, 55, 'Question 1: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(512, 55, 'Question 2: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(513, 55, 'Question 3: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(514, 55, 'Question 4: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(515, 55, 'Question 5: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(516, 55, 'Question 6: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(517, 55, 'Question 7: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(518, 55, 'Question 8: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(519, 55, 'Question 9: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(520, 55, 'Question 10: What is the primary focus of Module 4: Fundamentals of Speed Force Mechanics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(521, 56, 'Question 1: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(522, 56, 'Question 2: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(523, 56, 'Question 3: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(524, 56, 'Question 4: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(525, 56, 'Question 5: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(526, 56, 'Question 6: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(527, 56, 'Question 7: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(528, 56, 'Question 8: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Speed Force Mechanics.', 1),
(529, 56, 'Question 9: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of Speed Force Mechanics.', 1),
(530, 56, 'Question 10: What is the primary focus of Module 5: Fundamentals of Speed Force Mechanics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Speed Force Mechanics.', 1),
(531, 57, 'Question 1: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(532, 57, 'Question 2: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(533, 57, 'Question 3: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(534, 57, 'Question 4: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(535, 57, 'Question 5: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(536, 57, 'Question 6: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(537, 57, 'Question 7: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(538, 57, 'Question 8: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(539, 57, 'Question 9: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(540, 57, 'Question 10: What is the primary focus of Module 1: Fundamentals of Atlantean Marine Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(541, 58, 'Question 1: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(542, 58, 'Question 2: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(543, 58, 'Question 3: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(544, 58, 'Question 4: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(545, 58, 'Question 5: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(546, 58, 'Question 6: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(547, 58, 'Question 7: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(548, 58, 'Question 8: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(549, 58, 'Question 9: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(550, 58, 'Question 10: What is the primary focus of Module 2: Fundamentals of Atlantean Marine Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(551, 59, 'Question 1: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(552, 59, 'Question 2: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(553, 59, 'Question 3: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(554, 59, 'Question 4: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(555, 59, 'Question 5: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(556, 59, 'Question 6: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(557, 59, 'Question 7: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(558, 59, 'Question 8: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(559, 59, 'Question 9: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(560, 59, 'Question 10: What is the primary focus of Module 3: Fundamentals of Atlantean Marine Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(561, 60, 'Question 1: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(562, 60, 'Question 2: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(563, 60, 'Question 3: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(564, 60, 'Question 4: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(565, 60, 'Question 5: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(566, 60, 'Question 6: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(567, 60, 'Question 7: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(568, 60, 'Question 8: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(569, 60, 'Question 9: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(570, 60, 'Question 10: What is the primary focus of Module 4: Fundamentals of Atlantean Marine Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(571, 61, 'Question 1: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(572, 61, 'Question 2: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(573, 61, 'Question 3: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(574, 61, 'Question 4: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(575, 61, 'Question 5: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(576, 61, 'Question 6: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(577, 61, 'Question 7: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(578, 61, 'Question 8: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(579, 61, 'Question 9: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(580, 61, 'Question 10: What is the primary focus of Module 5: Fundamentals of Atlantean Marine Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of Atlantean Marine Biology.', 1),
(581, 62, 'Question 1: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(582, 62, 'Question 2: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(583, 62, 'Question 3: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(584, 62, 'Question 4: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(585, 62, 'Question 5: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(586, 62, 'Question 6: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1);
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `explanation`, `marks`) VALUES
(587, 62, 'Question 7: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(588, 62, 'Question 8: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(589, 62, 'Question 9: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(590, 62, 'Question 10: What is the primary focus of Module 1: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(591, 63, 'Question 1: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(592, 63, 'Question 2: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(593, 63, 'Question 3: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(594, 63, 'Question 4: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(595, 63, 'Question 5: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(596, 63, 'Question 6: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(597, 63, 'Question 7: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(598, 63, 'Question 8: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(599, 63, 'Question 9: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(600, 63, 'Question 10: What is the primary focus of Module 2: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(601, 64, 'Question 1: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(602, 64, 'Question 2: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(603, 64, 'Question 3: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(604, 64, 'Question 4: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(605, 64, 'Question 5: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(606, 64, 'Question 6: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(607, 64, 'Question 7: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(608, 64, 'Question 8: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(609, 64, 'Question 9: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(610, 64, 'Question 10: What is the primary focus of Module 3: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(611, 65, 'Question 1: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(612, 65, 'Question 2: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(613, 65, 'Question 3: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(614, 65, 'Question 4: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(615, 65, 'Question 5: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(616, 65, 'Question 6: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(617, 65, 'Question 7: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(618, 65, 'Question 8: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(619, 65, 'Question 9: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(620, 65, 'Question 10: What is the primary focus of Module 4: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(621, 66, 'Question 1: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(622, 66, 'Question 2: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(623, 66, 'Question 3: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(624, 66, 'Question 4: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(625, 66, 'Question 5: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(626, 66, 'Question 6: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(627, 66, 'Question 7: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(628, 66, 'Question 8: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(629, 66, 'Question 9: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(630, 66, 'Question 10: What is the primary focus of Module 5: Fundamentals of Green Lantern Ring Constructs?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Medium', 'Because it is the foundation of Green Lantern Ring Constructs.', 1),
(631, 67, 'Question 1: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(632, 67, 'Question 2: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(633, 67, 'Question 3: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(634, 67, 'Question 4: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(635, 67, 'Question 5: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(636, 67, 'Question 6: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(637, 67, 'Question 7: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(638, 67, 'Question 8: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(639, 67, 'Question 9: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(640, 67, 'Question 10: What is the primary focus of Module 1: Fundamentals of Stark Industries AI Integration?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(641, 68, 'Question 1: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(642, 68, 'Question 2: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(643, 68, 'Question 3: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(644, 68, 'Question 4: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(645, 68, 'Question 5: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(646, 68, 'Question 6: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(647, 68, 'Question 7: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(648, 68, 'Question 8: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(649, 68, 'Question 9: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(650, 68, 'Question 10: What is the primary focus of Module 2: Fundamentals of Stark Industries AI Integration?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(651, 69, 'Question 1: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(652, 69, 'Question 2: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(653, 69, 'Question 3: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(654, 69, 'Question 4: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(655, 69, 'Question 5: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(656, 69, 'Question 6: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(657, 69, 'Question 7: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(658, 69, 'Question 8: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(659, 69, 'Question 9: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(660, 69, 'Question 10: What is the primary focus of Module 3: Fundamentals of Stark Industries AI Integration?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(661, 70, 'Question 1: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(662, 70, 'Question 2: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(663, 70, 'Question 3: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(664, 70, 'Question 4: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(665, 70, 'Question 5: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(666, 70, 'Question 6: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(667, 70, 'Question 7: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(668, 70, 'Question 8: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(669, 70, 'Question 9: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(670, 70, 'Question 10: What is the primary focus of Module 4: Fundamentals of Stark Industries AI Integration?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(671, 71, 'Question 1: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(672, 71, 'Question 2: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(673, 71, 'Question 3: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(674, 71, 'Question 4: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(675, 71, 'Question 5: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(676, 71, 'Question 6: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(677, 71, 'Question 7: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(678, 71, 'Question 8: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(679, 71, 'Question 9: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(680, 71, 'Question 10: What is the primary focus of Module 5: Fundamentals of Stark Industries AI Integration?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Stark Industries AI Integration.', 1),
(681, 72, 'Question 1: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(682, 72, 'Question 2: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(683, 72, 'Question 3: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(684, 72, 'Question 4: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(685, 72, 'Question 5: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(686, 72, 'Question 6: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(687, 72, 'Question 7: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(688, 72, 'Question 8: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(689, 72, 'Question 9: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(690, 72, 'Question 10: What is the primary focus of Module 1: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(691, 73, 'Question 1: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(692, 73, 'Question 2: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(693, 73, 'Question 3: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(694, 73, 'Question 4: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(695, 73, 'Question 5: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(696, 73, 'Question 6: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(697, 73, 'Question 7: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(698, 73, 'Question 8: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(699, 73, 'Question 9: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(700, 73, 'Question 10: What is the primary focus of Module 2: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(701, 74, 'Question 1: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(702, 74, 'Question 2: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(703, 74, 'Question 3: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(704, 74, 'Question 4: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(705, 74, 'Question 5: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(706, 74, 'Question 6: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(707, 74, 'Question 7: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(708, 74, 'Question 8: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(709, 74, 'Question 9: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(710, 74, 'Question 10: What is the primary focus of Module 3: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(711, 75, 'Question 1: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(712, 75, 'Question 2: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(713, 75, 'Question 3: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(714, 75, 'Question 4: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(715, 75, 'Question 5: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(716, 75, 'Question 6: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(717, 75, 'Question 7: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(718, 75, 'Question 8: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(719, 75, 'Question 9: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(720, 75, 'Question 10: What is the primary focus of Module 4: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(721, 76, 'Question 1: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(722, 76, 'Question 2: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(723, 76, 'Question 3: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(724, 76, 'Question 4: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(725, 76, 'Question 5: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(726, 76, 'Question 6: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(727, 76, 'Question 7: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(728, 76, 'Question 8: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(729, 76, 'Question 9: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(730, 76, 'Question 10: What is the primary focus of Module 5: Fundamentals of X-Gene Mutation Analysis?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Hard', 'Because it is the foundation of X-Gene Mutation Analysis.', 1),
(731, 77, 'Question 1: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(732, 77, 'Question 2: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(733, 77, 'Question 3: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(734, 77, 'Question 4: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(735, 77, 'Question 5: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(736, 77, 'Question 6: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(737, 77, 'Question 7: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(738, 77, 'Question 8: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(739, 77, 'Question 9: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(740, 77, 'Question 10: What is the primary focus of Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(741, 78, 'Question 1: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(742, 78, 'Question 2: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(743, 78, 'Question 3: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(744, 78, 'Question 4: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(745, 78, 'Question 5: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(746, 78, 'Question 6: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(747, 78, 'Question 7: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(748, 78, 'Question 8: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(749, 78, 'Question 9: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(750, 78, 'Question 10: What is the primary focus of Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(751, 79, 'Question 1: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(752, 79, 'Question 2: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(753, 79, 'Question 3: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(754, 79, 'Question 4: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'C', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(755, 79, 'Question 5: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(756, 79, 'Question 6: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(757, 79, 'Question 7: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(758, 79, 'Question 8: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(759, 79, 'Question 9: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(760, 79, 'Question 10: What is the primary focus of Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(761, 80, 'Question 1: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(762, 80, 'Question 2: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(763, 80, 'Question 3: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(764, 80, 'Question 4: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(765, 80, 'Question 5: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(766, 80, 'Question 6: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(767, 80, 'Question 7: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(768, 80, 'Question 8: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(769, 80, 'Question 9: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(770, 80, 'Question 10: What is the primary focus of Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(771, 81, 'Question 1: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(772, 81, 'Question 2: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'A', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1);
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`, `explanation`, `marks`) VALUES
(773, 81, 'Question 3: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(774, 81, 'Question 4: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(775, 81, 'Question 5: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(776, 81, 'Question 6: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(777, 81, 'Question 7: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(778, 81, 'Question 8: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(779, 81, 'Question 9: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Medium', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(780, 81, 'Question 10: What is the primary focus of Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Hard', 'Because it is the foundation of S.H.I.E.L.D Espionage Tactics.', 1),
(781, 82, 'Question 1: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(782, 82, 'Question 2: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(783, 82, 'Question 3: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'C', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(784, 82, 'Question 4: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(785, 82, 'Question 5: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(786, 82, 'Question 6: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(787, 82, 'Question 7: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(788, 82, 'Question 8: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(789, 82, 'Question 9: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(790, 82, 'Question 10: What is the primary focus of Module 1: Fundamentals of Quantum Realm Navigation?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(791, 83, 'Question 1: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(792, 83, 'Question 2: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(793, 83, 'Question 3: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(794, 83, 'Question 4: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(795, 83, 'Question 5: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(796, 83, 'Question 6: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(797, 83, 'Question 7: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(798, 83, 'Question 8: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(799, 83, 'Question 9: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(800, 83, 'Question 10: What is the primary focus of Module 2: Fundamentals of Quantum Realm Navigation?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(801, 84, 'Question 1: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(802, 84, 'Question 2: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(803, 84, 'Question 3: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(804, 84, 'Question 4: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(805, 84, 'Question 5: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'C', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(806, 84, 'Question 6: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(807, 84, 'Question 7: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'B', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(808, 84, 'Question 8: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(809, 84, 'Question 9: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(810, 84, 'Question 10: What is the primary focus of Module 3: Fundamentals of Quantum Realm Navigation?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(811, 85, 'Question 1: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(812, 85, 'Question 2: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(813, 85, 'Question 3: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(814, 85, 'Question 4: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(815, 85, 'Question 5: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(816, 85, 'Question 6: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(817, 85, 'Question 7: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(818, 85, 'Question 8: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(819, 85, 'Question 9: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(820, 85, 'Question 10: What is the primary focus of Module 4: Fundamentals of Quantum Realm Navigation?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'A', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(821, 86, 'Question 1: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(822, 86, 'Question 2: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(823, 86, 'Question 3: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(824, 86, 'Question 4: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(825, 86, 'Question 5: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(826, 86, 'Question 6: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(827, 86, 'Question 7: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(828, 86, 'Question 8: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'C', 'Hard', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(829, 86, 'Question 9: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(830, 86, 'Question 10: What is the primary focus of Module 5: Fundamentals of Quantum Realm Navigation?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Quantum Realm Navigation.', 1),
(831, 87, 'Question 1: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(832, 87, 'Question 2: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(833, 87, 'Question 3: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'B', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(834, 87, 'Question 4: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(835, 87, 'Question 5: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(836, 87, 'Question 6: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(837, 87, 'Question 7: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(838, 87, 'Question 8: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(839, 87, 'Question 9: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(840, 87, 'Question 10: What is the primary focus of Module 1: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'C', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(841, 88, 'Question 1: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'A', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(842, 88, 'Question 2: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(843, 88, 'Question 3: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(844, 88, 'Question 4: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'B', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(845, 88, 'Question 5: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(846, 88, 'Question 6: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(847, 88, 'Question 7: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(848, 88, 'Question 8: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'B', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(849, 88, 'Question 9: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'D', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(850, 88, 'Question 10: What is the primary focus of Module 2: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(851, 89, 'Question 1: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(852, 89, 'Question 2: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(853, 89, 'Question 3: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(854, 89, 'Question 4: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(855, 89, 'Question 5: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(856, 89, 'Question 6: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(857, 89, 'Question 7: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(858, 89, 'Question 8: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(859, 89, 'Question 9: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(860, 89, 'Question 10: What is the primary focus of Module 3: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(861, 90, 'Question 1: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'C', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(862, 90, 'Question 2: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'C', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(863, 90, 'Question 3: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(864, 90, 'Question 4: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(865, 90, 'Question 5: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(866, 90, 'Question 6: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(867, 90, 'Question 7: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'C', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(868, 90, 'Question 8: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'A', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(869, 90, 'Question 9: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'C', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(870, 90, 'Question 10: What is the primary focus of Module 4: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(871, 91, 'Question 1: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q1', 'Option B for Q1', 'Option C for Q1', 'Option D for Q1', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(872, 91, 'Question 2: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q2', 'Option B for Q2', 'Option C for Q2', 'Option D for Q2', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(873, 91, 'Question 3: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q3', 'Option B for Q3', 'Option C for Q3', 'Option D for Q3', 'D', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(874, 91, 'Question 4: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q4', 'Option B for Q4', 'Option C for Q4', 'Option D for Q4', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(875, 91, 'Question 5: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q5', 'Option B for Q5', 'Option C for Q5', 'Option D for Q5', 'A', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(876, 91, 'Question 6: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q6', 'Option B for Q6', 'Option C for Q6', 'Option D for Q6', 'B', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(877, 91, 'Question 7: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q7', 'Option B for Q7', 'Option C for Q7', 'Option D for Q7', 'D', 'Medium', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(878, 91, 'Question 8: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q8', 'Option B for Q8', 'Option C for Q8', 'Option D for Q8', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(879, 91, 'Question 9: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q9', 'Option B for Q9', 'Option C for Q9', 'Option D for Q9', 'A', 'Hard', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(880, 91, 'Question 10: What is the primary focus of Module 5: Fundamentals of Symbiote Bonding Biology?', 'Option A for Q10', 'Option B for Q10', 'Option C for Q10', 'Option D for Q10', 'D', 'Easy', 'Because it is the foundation of Symbiote Bonding Biology.', 1),
(1031, 107, 'What is cloud computing?', 'Storing data only on a local computer', 'Using computing services over the Internet', 'Writing computer programs', 'Repairing computers', 'B', 'Medium', NULL, 1),
(1032, 107, 'Which of the following is a cloud storage service?', 'Google Drive', 'Calculator', 'Notepad', 'Paint', 'A', 'Medium', NULL, 1),
(1033, 107, 'What does IaaS stand for?', 'Internet as a Service', 'Infrastructure as a Service', 'Information as a Service', 'Integration as a Service', 'B', 'Medium', NULL, 1),
(1034, 107, 'Which is an example of a cloud computing platform?', 'Windows Calculator', 'MS Paint', 'Notepad', 'Microsoft Azure', 'D', 'Medium', NULL, 1),
(1035, 107, 'Which cloud model is available for use by the general public?', 'Private Cloud', 'Personal Cloud', 'Public Cloud', 'Local Cloud', 'C', 'Medium', NULL, 1),
(1036, 97, 'What does the acronym \"IoT\" stand for?', 'Internet of Technology', 'Integration of Things', 'Internet of Things', 'Interconnection of Terminals', 'C', 'Medium', NULL, 1),
(1037, 97, 'Which of the following is the best example of an IoT device?', 'A standalone calculator', 'A smart thermostat that can be controlled via a smartphone', 'A wired landline telephone', 'A printed book', 'B', 'Medium', NULL, 1),
(1038, 97, 'Which of the following is a key characteristic of IoT devices?', 'They must be used only in industrial settings', 'They always require human intervention to operate', 'They can connect and communicate over a network', 'They cannot share data with other devices', 'C', 'Medium', NULL, 1),
(1039, 97, 'In IoT, what is the role of actuators?', 'To sense changes in the environment', 'To perform an action or control a mechanism based on a command', 'To encrypt data for security', 'To connect the device to the internet', 'B', 'Medium', NULL, 1),
(1040, 97, 'Which of the following is a common communication protocol used in IoT?', 'HTTP', 'MQTT', 'FTP', 'All of the above', 'D', 'Medium', NULL, 1),
(1041, 108, 'What is the Internet of Things (IoT)?', 'A social media platform', 'A network of physical devices connected to the internet that can collect and exchange data', 'A type of computer hardware', 'A programming language', 'B', 'Medium', NULL, 1),
(1042, 108, 'Which of the following is NOT a basic component of an IoT system?', 'Sensors', 'Connectivity', 'Data processing', 'Manual typewriter', 'D', 'Medium', NULL, 1),
(1043, 108, 'What do sensors do in an IoT system?', 'They send commands to devices', 'They store data permanently', 'They detect and measure physical changes in the environment', 'They charge the battery', 'C', 'Medium', NULL, 1),
(1044, 108, 'Which of the following is an example of an IoT application?', 'Smart home lighting system', 'A notebook and pen', 'A standalone offline calculator', 'A wooden chair', 'A', 'Medium', NULL, 1),
(1045, 108, 'What is the role of connectivity in IoT?', 'It makes devices look attractive', 'It allows devices to communicate and share data over a network', 'It increases the weight of the device', 'It replaces the need for sensors', 'B', 'Medium', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `video_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `video_id`, `created_at`) VALUES
(1, 3, '2026-07-11 09:02:58'),
(2, 4, '2026-07-11 09:02:58'),
(3, 5, '2026-07-11 09:45:04'),
(4, 6, '2026-07-11 09:45:04'),
(5, 1, '2026-07-11 10:24:29'),
(6, 2, '2026-07-11 10:24:29'),
(7, 7, '2026-07-22 15:43:07'),
(8, 8, '2026-07-22 15:43:07'),
(9, 9, '2026-07-22 15:43:07'),
(10, 10, '2026-07-22 15:43:07'),
(11, 11, '2026-07-22 15:43:07'),
(12, 12, '2026-07-22 15:43:07'),
(13, 13, '2026-07-22 15:43:07'),
(14, 14, '2026-07-22 15:43:07'),
(15, 15, '2026-07-22 15:43:07'),
(16, 16, '2026-07-22 15:43:07'),
(17, 17, '2026-07-22 15:43:07'),
(18, 18, '2026-07-22 15:43:07'),
(19, 19, '2026-07-22 15:43:07'),
(20, 20, '2026-07-22 15:43:07'),
(21, 21, '2026-07-22 15:43:07'),
(22, 22, '2026-07-22 15:43:07'),
(23, 23, '2026-07-22 15:43:07'),
(24, 24, '2026-07-22 15:43:07'),
(25, 25, '2026-07-22 15:43:07'),
(26, 26, '2026-07-22 15:43:07'),
(27, 27, '2026-07-22 15:43:07'),
(28, 28, '2026-07-22 15:43:07'),
(29, 29, '2026-07-22 15:43:07'),
(30, 30, '2026-07-22 15:43:07'),
(31, 31, '2026-07-22 15:43:07'),
(32, 32, '2026-07-22 15:43:07'),
(33, 33, '2026-07-22 15:43:07'),
(34, 34, '2026-07-22 15:43:07'),
(35, 35, '2026-07-22 15:43:07'),
(36, 36, '2026-07-22 15:43:07'),
(37, 37, '2026-07-22 15:43:07'),
(38, 38, '2026-07-22 15:43:07'),
(39, 39, '2026-07-22 15:43:07'),
(40, 40, '2026-07-22 15:43:07'),
(41, 41, '2026-07-22 15:43:07'),
(42, 42, '2026-07-22 15:43:07'),
(43, 43, '2026-07-22 15:43:07'),
(44, 44, '2026-07-22 15:43:07'),
(45, 45, '2026-07-22 15:43:07'),
(46, 46, '2026-07-22 15:43:07'),
(47, 47, '2026-07-22 15:43:07'),
(48, 48, '2026-07-22 15:43:07'),
(49, 49, '2026-07-22 15:43:07'),
(50, 50, '2026-07-22 15:43:07'),
(51, 51, '2026-07-22 15:43:07'),
(52, 52, '2026-07-22 15:43:07'),
(53, 53, '2026-07-22 15:43:07'),
(54, 54, '2026-07-22 15:43:07'),
(55, 55, '2026-07-22 15:43:07'),
(56, 56, '2026-07-22 15:43:07'),
(57, 57, '2026-07-22 15:43:07'),
(58, 58, '2026-07-22 15:43:07'),
(59, 59, '2026-07-22 15:43:07'),
(60, 60, '2026-07-22 15:43:07'),
(61, 61, '2026-07-22 15:43:07'),
(62, 62, '2026-07-22 15:43:07'),
(63, 63, '2026-07-22 15:43:07'),
(64, 64, '2026-07-22 15:43:07'),
(65, 65, '2026-07-22 15:43:07'),
(66, 66, '2026-07-22 15:43:07'),
(67, 67, '2026-07-22 15:43:07'),
(68, 68, '2026-07-22 15:43:07'),
(69, 69, '2026-07-22 15:43:07'),
(70, 70, '2026-07-22 15:43:07'),
(71, 71, '2026-07-22 15:43:07'),
(72, 72, '2026-07-22 15:43:07'),
(73, 73, '2026-07-22 15:43:07'),
(74, 74, '2026-07-22 15:43:07'),
(75, 75, '2026-07-22 15:43:07'),
(76, 76, '2026-07-22 15:43:07'),
(77, 77, '2026-07-22 15:43:07'),
(78, 78, '2026-07-22 15:43:07'),
(79, 79, '2026-07-22 15:43:07'),
(80, 80, '2026-07-22 15:43:07'),
(81, 81, '2026-07-22 15:43:07'),
(82, 82, '2026-07-22 15:43:07'),
(83, 83, '2026-07-22 15:43:07'),
(84, 84, '2026-07-22 15:43:07'),
(85, 85, '2026-07-22 15:43:07'),
(86, 86, '2026-07-22 15:43:07'),
(87, 87, '2026-07-22 15:43:07'),
(88, 88, '2026-07-22 15:43:07'),
(89, 89, '2026-07-22 15:43:07'),
(90, 90, '2026-07-22 15:43:07'),
(91, 91, '2026-07-22 15:43:07'),
(97, 97, '2026-07-22 15:43:07'),
(107, 107, '2026-09-08 05:55:30'),
(108, 109, '2026-09-17 05:20:44');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_results`
--

CREATE TABLE `quiz_results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `total_questions` int(11) NOT NULL,
  `correct_answers` int(11) NOT NULL,
  `wrong_answers` int(11) NOT NULL,
  `score_percentage` float NOT NULL,
  `is_passed` tinyint(1) DEFAULT 0,
  `attempt_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_results`
--

INSERT INTO `quiz_results` (`id`, `student_id`, `quiz_id`, `total_questions`, `correct_answers`, `wrong_answers`, `score_percentage`, `is_passed`, `attempt_date`) VALUES
(11, 5, 107, 5, 4, 1, 80, 1, '2026-09-21 08:16:59'),
(12, 6, 107, 5, 3, 2, 60, 1, '2026-09-21 08:30:32'),
(13, 5, 97, 5, 3, 2, 60, 1, '2026-10-06 04:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_learning_sessions`
--

CREATE TABLE `student_learning_sessions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `login_time` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `duration_seconds` int(11) DEFAULT 0,
  `active_period` enum('Morning','Afternoon','Evening','Night') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_learning_sessions`
--

INSERT INTO `student_learning_sessions` (`id`, `student_id`, `login_time`, `last_activity`, `duration_seconds`, `active_period`, `created_at`) VALUES
(14, 5, '2026-09-21 10:13:26', '2026-09-21 10:20:26', 420, 'Morning', '2026-09-21 08:13:26'),
(15, 6, '2026-09-21 10:27:15', '2026-09-21 10:32:54', 339, 'Morning', '2026-09-21 08:27:15'),
(16, 5, '2026-09-21 11:18:16', '2026-09-21 11:18:28', 12, 'Morning', '2026-09-21 09:18:16'),
(17, 5, '2026-09-25 07:35:21', '2026-09-25 07:44:57', 576, 'Morning', '2026-09-25 05:35:21'),
(18, 5, '2026-10-05 14:37:45', '2026-10-05 14:37:49', 4, 'Afternoon', '2026-10-05 12:37:45'),
(19, 5, '2026-10-06 06:50:05', '2026-10-06 06:55:56', 351, 'Morning', '2026-10-06 04:50:05'),
(20, 5, '2026-10-06 07:47:05', '2026-10-06 08:16:26', 1761, 'Morning', '2026-10-06 05:47:05');

-- --------------------------------------------------------

--
-- Table structure for table `student_module_progress`
--

CREATE TABLE `student_module_progress` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `module_type` enum('video','quiz') NOT NULL,
  `module_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `duration_seconds` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_module_progress`
--

INSERT INTO `student_module_progress` (`id`, `student_id`, `course_id`, `module_type`, `module_id`, `start_time`, `end_time`, `duration_seconds`) VALUES
(10, 5, 28, 'quiz', 107, '2026-09-21 10:16:22', '2026-09-21 10:16:52', 30),
(11, 6, 28, 'quiz', 107, '2026-09-21 10:30:12', '2026-09-21 10:30:32', 20),
(12, 5, 26, 'quiz', 97, '2026-10-06 06:52:35', '2026-10-06 06:53:25', 50);

-- --------------------------------------------------------

--
-- Table structure for table `student_quiz_analytics`
--

CREATE TABLE `student_quiz_analytics` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `attempt_number` int(11) NOT NULL DEFAULT 1,
  `score_percentage` float NOT NULL,
  `time_taken_seconds` int(11) NOT NULL,
  `questions_correct` int(11) NOT NULL,
  `questions_wrong` int(11) NOT NULL,
  `questions_skipped` int(11) NOT NULL DEFAULT 0,
  `is_passed` tinyint(1) DEFAULT 0,
  `attempt_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_quiz_analytics`
--

INSERT INTO `student_quiz_analytics` (`id`, `student_id`, `quiz_id`, `course_id`, `attempt_number`, `score_percentage`, `time_taken_seconds`, `questions_correct`, `questions_wrong`, `questions_skipped`, `is_passed`, `attempt_date`) VALUES
(5, 5, 107, 28, 1, 80, 36, 4, 1, 0, 1, '2026-09-21 08:16:59'),
(6, 6, 107, 28, 1, 60, 20, 3, 2, 0, 1, '2026-09-21 08:30:32'),
(7, 5, 97, 26, 1, 60, 59, 3, 2, 0, 1, '2026-10-06 04:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `student_video_bookmarks`
--

CREATE TABLE `student_video_bookmarks` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `timestamp_seconds` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_video_bookmarks`
--

INSERT INTO `student_video_bookmarks` (`id`, `student_id`, `video_id`, `timestamp_seconds`, `created_at`) VALUES
(1, 5, 97, 15, '2026-10-06 04:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `student_video_notes`
--

CREATE TABLE `student_video_notes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `timestamp_seconds` int(11) NOT NULL,
  `note_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_video_tracking`
--

CREATE TABLE `student_video_tracking` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `pause_count` int(11) DEFAULT 0,
  `replay_count` int(11) DEFAULT 0,
  `skip_count` int(11) DEFAULT 0,
  `watch_percentage` float DEFAULT 0,
  `started_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('allow_dark_mode', '1', '2026-09-10 06:22:46'),
('allow_downloads', '0', '2026-07-23 05:30:11'),
('allow_playback_speed', '0', '2026-07-23 05:45:01'),
('allow_theme_selection', '1', '2026-09-10 08:09:10'),
('allow_video_skip', '0', '2026-07-22 16:09:58'),
('default_theme', 'light', '2026-09-10 06:35:40'),
('min_watch_percentage', '95', '2026-07-23 05:30:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','faculty','admin') NOT NULL,
  `status` enum('pending','active','suspended') DEFAULT 'active',
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `college` varchar(255) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `bio` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `pin_code` varchar(20) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `office_hours` varchar(100) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `portfolio` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `notif_email` tinyint(1) DEFAULT 1,
  `notif_course` tinyint(1) DEFAULT 1,
  `notif_review` tinyint(1) DEFAULT 1,
  `notif_system` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `last_password_change` timestamp NULL DEFAULT NULL,
  `session_token` varchar(64) DEFAULT NULL,
  `theme` varchar(20) DEFAULT 'system'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `status`, `gender`, `dob`, `department`, `college`, `profile_pic`, `bio`, `address`, `education`, `created_at`, `city`, `state`, `country`, `pin_code`, `designation`, `qualification`, `experience`, `specialization`, `office_hours`, `about_me`, `linkedin`, `github`, `portfolio`, `website`, `notif_email`, `notif_course`, `notif_review`, `notif_system`, `last_login`, `last_password_change`, `session_token`, `theme`) VALUES
(1, 'Admin', 'admin@learning.com', '9876543210', '$2y$10$VD1qiAzmLHdi7KYS.sSXROwfFOepuKgUineyiosFTsMcWS/mZpb0i', 'admin', 'active', 'Male', '1992-12-02', NULL, NULL, 'thumb_1791267978.jpg', 'Digital learning administrator with experience in managing online education platforms, learner engagement, course analytics, and digital training programs. Interested in using data-driven insights to improve learning outcomes and educational experiences.', '42 Maplewood Avenue', NULL, '2026-07-11 08:05:08', 'Manchester', 'Greater Manchester', 'United Kingdom', 'M14 6AB', 'Digital Learning Administrator', NULL, NULL, NULL, NULL, NULL, 'https://www.linkedin.com/in/daniel-morgan-demo', 'https://github.com/daniel-morgan-demo', NULL, 'https://danielmorgan.example.com', 1, 1, 1, 1, '2026-10-06 06:23:54', NULL, '3ab23139dd121bd82e0cda7de8792c462bc27c6be62a38dbbbb4f5879c2fc9e9', 'light'),
(3, 'Prof. Sundar', 'prof@learning.com', '9876543210', '$2y$10$VD1qiAzmLHdi7KYS.sSXROwfFOepuKgUineyiosFTsMcWS/mZpb0i', 'faculty', 'active', 'Male', '1986-09-25', 'Computer Science and Engineering', NULL, 'thumb_1791263549.jpeg', '\"Building intelligent systems that don\'t just compute — they understand, reason, and explain.\"', '18/7, Anna Nagar West Extension, 3rd Main Road', NULL, '2026-07-11 09:02:00', 'Chennai', 'Tamil Nadu', 'India', '600020', 'Prof. & HOD', 'Ph.D. in Computer Science (Specialization in Artificial Intelligence & Machine Learning) — IIT Madra', '12 Years', 'Deep Learning, Natural Language Processing, Computer Vision, and Explainable AI', 'Monday & Wednesday, 2:00 PM - 4:00 PM; Friday, 10:00 AM - 12:00 PM (or by appointment)', 'Dr. Sundar Ramanathan is a Professor and the Head of the Department of Computer Science and Engineering at the Sri Venkateswara Institute of Technology (SVIT), Coimbatore. With 12 years of combined academic and industry experience, he is a recognized authority in Artificial Intelligence, with a particular focus on making machine learning models more interpretable, ethical, and scalable for real-world deployment.\r\n\r\nDr. Sundar completed his Bachelor of Engineering (B.E.) in Computer Science from PSG College of Technology, Coimbatore, graduating at the top of his class. He then earned his Master of Technology (M.Tech.) in Computer Science from IIT Bombay, where his thesis on \"Efficient Graph Algorithms for Social Network Analysis\" won the Best Master\'s Thesis Award. He went on to complete his Ph.D. at IIT Madras, specializing in Deep Learning architectures for multilingual Natural Language Processing, with a focus on low-resource Indian languages such as Tamil, Telugu, and Malayalam.', 'https://www.linkedin.com/in/dr-sundar-ramanathan-cse', 'https://github.com/dr-sundar-ramanathan', 'https://sundarramanathan.dev/', 'https://www.svit.ac.in/faculty/sundar-ramanathan', 1, 1, 1, 1, '2026-10-06 06:18:30', NULL, 'f8169121735ca4826f1c763bcf359a5a05bc78530cfe3f7106c292788c241464', 'light'),
(4, 'Sherin', 'projectmail2906@gmail.com', '9025930737', '$2y$10$bgfxZKbJNmwR2XvHDfwne.8fw91zwC/HWcYE0t1wjBYZkGeeOx3pC', 'student', 'active', 'Female', '2005-02-02', 'Computer Application', 'Manonmaniyam sundaranar ', '1783774152_1561.jpg', NULL, NULL, NULL, '2026-07-11 12:49:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, 'system'),
(5, 'Sherin J', 'sherinjclasen@gmail.com', '9677882051', '$2y$10$Vish5uFUQEYb1JvGveIRSuyC0X1qi4gFKmKeLFVecYBhWPpUlEA0O', 'student', 'active', 'Female', '2005-02-02', 'MCA', 'NMCC', '1789978399_3635.jpg', NULL, NULL, NULL, '2026-09-21 08:13:20', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, '2026-10-06 06:13:13', NULL, 'cfab27f096c80d8bce2f9e7fc4e077bcb273a649209e89e4537bc1aaea7c3e0c', 'light'),
(6, 'Kate', 'beomgyups5@gmail.com', '9677882051', '$2y$10$1WiPwiR72Un/X0kJjKgG8eyPYFjx8lDergd4R4vNfv6BTvl1x/WUG', 'student', 'active', 'Female', '2004-12-11', 'Computer Science and Engineering', 'NKM', 'default.png', NULL, NULL, NULL, '2026-09-21 08:26:35', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, '2026-09-21 08:27:15', NULL, '6e5fae7df9bd83afbc482dd39b947c18bd421b02795a08c882f1ea4e300ab636', 'light');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) DEFAULT 0,
  `video_type` enum('local','external','youtube') DEFAULT 'local',
  `thumbnail` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `video_order` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `course_id`, `title`, `description`, `duration`, `video_type`, `thumbnail`, `file_path`, `video_order`, `created_at`) VALUES
(1, 2, 'Introduction to the Course', 'Overview of what we will build.', 60, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 1, '2026-07-11 09:02:32'),
(2, 2, 'Database Setup', 'Setting up MySQL and PDO.', 120, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 2, '2026-07-11 09:02:32'),
(3, 3, 'Introduction to the Course', 'Overview of what we will build.', 60, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 1, '2026-07-11 09:02:58'),
(4, 3, 'Database Setup', 'Setting up MySQL and PDO.', 120, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 2, '2026-07-11 09:02:58'),
(5, 4, 'No Way Home - Trailer Analysis', 'Breaking down the multiverse reveal.', 180, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 1, '2026-07-11 09:45:04'),
(6, 5, 'Loki - Official Trailer', 'Introduction to the TVA.', 150, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-11 09:45:04'),
(7, 8, 'Module 1: Fundamentals of Advanced Web Swinging Physics', 'Learn the essential theories and practical applications for Module 1.', 347, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(8, 8, 'Module 2: Fundamentals of Advanced Web Swinging Physics', 'Learn the essential theories and practical applications for Module 2.', 409, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(9, 8, 'Module 3: Fundamentals of Advanced Web Swinging Physics', 'Learn the essential theories and practical applications for Module 3.', 633, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 3, '2026-07-22 15:43:07'),
(10, 8, 'Module 4: Fundamentals of Advanced Web Swinging Physics', 'Learn the essential theories and practical applications for Module 4.', 638, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 4, '2026-07-22 15:43:07'),
(11, 8, 'Module 5: Fundamentals of Advanced Web Swinging Physics', 'Learn the essential theories and practical applications for Module 5.', 517, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(12, 9, 'Module 1: Fundamentals of Billionaire Tech Engineering', 'Learn the essential theories and practical applications for Module 1.', 1122, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 1, '2026-07-22 15:43:07'),
(13, 9, 'Module 2: Fundamentals of Billionaire Tech Engineering', 'Learn the essential theories and practical applications for Module 2.', 1094, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(14, 9, 'Module 3: Fundamentals of Billionaire Tech Engineering', 'Learn the essential theories and practical applications for Module 3.', 769, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(15, 9, 'Module 4: Fundamentals of Billionaire Tech Engineering', 'Learn the essential theories and practical applications for Module 4.', 414, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(16, 9, 'Module 5: Fundamentals of Billionaire Tech Engineering', 'Learn the essential theories and practical applications for Module 5.', 1192, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(17, 10, 'Module 1: Fundamentals of Kryptonian Energy Systems', 'Learn the essential theories and practical applications for Module 1.', 347, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(18, 10, 'Module 2: Fundamentals of Kryptonian Energy Systems', 'Learn the essential theories and practical applications for Module 2.', 517, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 2, '2026-07-22 15:43:07'),
(19, 10, 'Module 3: Fundamentals of Kryptonian Energy Systems', 'Learn the essential theories and practical applications for Module 3.', 1142, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(20, 10, 'Module 4: Fundamentals of Kryptonian Energy Systems', 'Learn the essential theories and practical applications for Module 4.', 642, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 4, '2026-07-22 15:43:07'),
(21, 10, 'Module 5: Fundamentals of Kryptonian Energy Systems', 'Learn the essential theories and practical applications for Module 5.', 301, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(22, 11, 'Module 1: Fundamentals of Amazonian Combat Strategy', 'Learn the essential theories and practical applications for Module 1.', 811, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 1, '2026-07-22 15:43:07'),
(23, 11, 'Module 2: Fundamentals of Amazonian Combat Strategy', 'Learn the essential theories and practical applications for Module 2.', 1065, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(24, 11, 'Module 3: Fundamentals of Amazonian Combat Strategy', 'Learn the essential theories and practical applications for Module 3.', 877, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(25, 11, 'Module 4: Fundamentals of Amazonian Combat Strategy', 'Learn the essential theories and practical applications for Module 4.', 915, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 4, '2026-07-22 15:43:07'),
(26, 11, 'Module 5: Fundamentals of Amazonian Combat Strategy', 'Learn the essential theories and practical applications for Module 5.', 528, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 5, '2026-07-22 15:43:07'),
(27, 12, 'Module 1: Fundamentals of Wakandan Vibranium Application', 'Learn the essential theories and practical applications for Module 1.', 637, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(28, 12, 'Module 2: Fundamentals of Wakandan Vibranium Application', 'Learn the essential theories and practical applications for Module 2.', 469, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(29, 12, 'Module 3: Fundamentals of Wakandan Vibranium Application', 'Learn the essential theories and practical applications for Module 3.', 605, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 3, '2026-07-22 15:43:07'),
(30, 12, 'Module 4: Fundamentals of Wakandan Vibranium Application', 'Learn the essential theories and practical applications for Module 4.', 403, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(31, 12, 'Module 5: Fundamentals of Wakandan Vibranium Application', 'Learn the essential theories and practical applications for Module 5.', 746, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 5, '2026-07-22 15:43:07'),
(32, 13, 'Module 1: Fundamentals of Asgardian Astrophysics', 'Learn the essential theories and practical applications for Module 1.', 432, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 1, '2026-07-22 15:43:07'),
(33, 13, 'Module 2: Fundamentals of Asgardian Astrophysics', 'Learn the essential theories and practical applications for Module 2.', 428, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(34, 13, 'Module 3: Fundamentals of Asgardian Astrophysics', 'Learn the essential theories and practical applications for Module 3.', 316, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(35, 13, 'Module 4: Fundamentals of Asgardian Astrophysics', 'Learn the essential theories and practical applications for Module 4.', 840, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(36, 13, 'Module 5: Fundamentals of Asgardian Astrophysics', 'Learn the essential theories and practical applications for Module 5.', 873, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(37, 14, 'Module 1: Fundamentals of Bat-Gadget Prototyping', 'Learn the essential theories and practical applications for Module 1.', 726, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 1, '2026-07-22 15:43:07'),
(38, 14, 'Module 2: Fundamentals of Bat-Gadget Prototyping', 'Learn the essential theories and practical applications for Module 2.', 385, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(39, 14, 'Module 3: Fundamentals of Bat-Gadget Prototyping', 'Learn the essential theories and practical applications for Module 3.', 930, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 3, '2026-07-22 15:43:07'),
(40, 14, 'Module 4: Fundamentals of Bat-Gadget Prototyping', 'Learn the essential theories and practical applications for Module 4.', 868, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(41, 14, 'Module 5: Fundamentals of Bat-Gadget Prototyping', 'Learn the essential theories and practical applications for Module 5.', 1066, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(42, 15, 'Module 1: Fundamentals of Gamma Radiation Safety', 'Learn the essential theories and practical applications for Module 1.', 785, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(43, 15, 'Module 2: Fundamentals of Gamma Radiation Safety', 'Learn the essential theories and practical applications for Module 2.', 807, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(44, 15, 'Module 3: Fundamentals of Gamma Radiation Safety', 'Learn the essential theories and practical applications for Module 3.', 1191, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 3, '2026-07-22 15:43:07'),
(45, 15, 'Module 4: Fundamentals of Gamma Radiation Safety', 'Learn the essential theories and practical applications for Module 4.', 690, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(46, 15, 'Module 5: Fundamentals of Gamma Radiation Safety', 'Learn the essential theories and practical applications for Module 5.', 954, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(47, 16, 'Module 1: Fundamentals of Sorcerer Supreme Mysticism', 'Learn the essential theories and practical applications for Module 1.', 661, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(48, 16, 'Module 2: Fundamentals of Sorcerer Supreme Mysticism', 'Learn the essential theories and practical applications for Module 2.', 546, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(49, 16, 'Module 3: Fundamentals of Sorcerer Supreme Mysticism', 'Learn the essential theories and practical applications for Module 3.', 953, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(50, 16, 'Module 4: Fundamentals of Sorcerer Supreme Mysticism', 'Learn the essential theories and practical applications for Module 4.', 365, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(51, 16, 'Module 5: Fundamentals of Sorcerer Supreme Mysticism', 'Learn the essential theories and practical applications for Module 5.', 572, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 5, '2026-07-22 15:43:07'),
(52, 17, 'Module 1: Fundamentals of Speed Force Mechanics', 'Learn the essential theories and practical applications for Module 1.', 966, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(53, 17, 'Module 2: Fundamentals of Speed Force Mechanics', 'Learn the essential theories and practical applications for Module 2.', 565, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(54, 17, 'Module 3: Fundamentals of Speed Force Mechanics', 'Learn the essential theories and practical applications for Module 3.', 508, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(55, 17, 'Module 4: Fundamentals of Speed Force Mechanics', 'Learn the essential theories and practical applications for Module 4.', 429, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(56, 17, 'Module 5: Fundamentals of Speed Force Mechanics', 'Learn the essential theories and practical applications for Module 5.', 1089, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 5, '2026-07-22 15:43:07'),
(57, 18, 'Module 1: Fundamentals of Atlantean Marine Biology', 'Learn the essential theories and practical applications for Module 1.', 404, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(58, 18, 'Module 2: Fundamentals of Atlantean Marine Biology', 'Learn the essential theories and practical applications for Module 2.', 1040, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(59, 18, 'Module 3: Fundamentals of Atlantean Marine Biology', 'Learn the essential theories and practical applications for Module 3.', 701, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 3, '2026-07-22 15:43:07'),
(60, 18, 'Module 4: Fundamentals of Atlantean Marine Biology', 'Learn the essential theories and practical applications for Module 4.', 1174, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(61, 18, 'Module 5: Fundamentals of Atlantean Marine Biology', 'Learn the essential theories and practical applications for Module 5.', 910, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(62, 19, 'Module 1: Fundamentals of Green Lantern Ring Constructs', 'Learn the essential theories and practical applications for Module 1.', 1128, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 1, '2026-07-22 15:43:07'),
(63, 19, 'Module 2: Fundamentals of Green Lantern Ring Constructs', 'Learn the essential theories and practical applications for Module 2.', 743, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(64, 19, 'Module 3: Fundamentals of Green Lantern Ring Constructs', 'Learn the essential theories and practical applications for Module 3.', 399, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(65, 19, 'Module 4: Fundamentals of Green Lantern Ring Constructs', 'Learn the essential theories and practical applications for Module 4.', 313, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(66, 19, 'Module 5: Fundamentals of Green Lantern Ring Constructs', 'Learn the essential theories and practical applications for Module 5.', 676, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(67, 20, 'Module 1: Fundamentals of Stark Industries AI Integration', 'Learn the essential theories and practical applications for Module 1.', 886, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 1, '2026-07-22 15:43:07'),
(68, 20, 'Module 2: Fundamentals of Stark Industries AI Integration', 'Learn the essential theories and practical applications for Module 2.', 519, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(69, 20, 'Module 3: Fundamentals of Stark Industries AI Integration', 'Learn the essential theories and practical applications for Module 3.', 636, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(70, 20, 'Module 4: Fundamentals of Stark Industries AI Integration', 'Learn the essential theories and practical applications for Module 4.', 637, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 4, '2026-07-22 15:43:07'),
(71, 20, 'Module 5: Fundamentals of Stark Industries AI Integration', 'Learn the essential theories and practical applications for Module 5.', 1073, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(72, 21, 'Module 1: Fundamentals of X-Gene Mutation Analysis', 'Learn the essential theories and practical applications for Module 1.', 685, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(73, 21, 'Module 2: Fundamentals of X-Gene Mutation Analysis', 'Learn the essential theories and practical applications for Module 2.', 935, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(74, 21, 'Module 3: Fundamentals of X-Gene Mutation Analysis', 'Learn the essential theories and practical applications for Module 3.', 840, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 3, '2026-07-22 15:43:07'),
(75, 21, 'Module 4: Fundamentals of X-Gene Mutation Analysis', 'Learn the essential theories and practical applications for Module 4.', 351, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(76, 21, 'Module 5: Fundamentals of X-Gene Mutation Analysis', 'Learn the essential theories and practical applications for Module 5.', 673, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 5, '2026-07-22 15:43:07'),
(77, 22, 'Module 1: Fundamentals of S.H.I.E.L.D Espionage Tactics', 'Learn the essential theories and practical applications for Module 1.', 524, 'external', NULL, 'https://www.w3schools.com/html/mov_bbb.mp4', 1, '2026-07-22 15:43:07'),
(78, 22, 'Module 2: Fundamentals of S.H.I.E.L.D Espionage Tactics', 'Learn the essential theories and practical applications for Module 2.', 346, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(79, 22, 'Module 3: Fundamentals of S.H.I.E.L.D Espionage Tactics', 'Learn the essential theories and practical applications for Module 3.', 436, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(80, 22, 'Module 4: Fundamentals of S.H.I.E.L.D Espionage Tactics', 'Learn the essential theories and practical applications for Module 4.', 1050, 'external', NULL, 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(81, 22, 'Module 5: Fundamentals of S.H.I.E.L.D Espionage Tactics', 'Learn the essential theories and practical applications for Module 5.', 655, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(82, 23, 'Module 1: Fundamentals of Quantum Realm Navigation', 'Learn the essential theories and practical applications for Module 1.', 748, 'external', NULL, 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 1, '2026-07-22 15:43:07'),
(83, 23, 'Module 2: Fundamentals of Quantum Realm Navigation', 'Learn the essential theories and practical applications for Module 2.', 492, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(84, 23, 'Module 3: Fundamentals of Quantum Realm Navigation', 'Learn the essential theories and practical applications for Module 3.', 385, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(85, 23, 'Module 4: Fundamentals of Quantum Realm Navigation', 'Learn the essential theories and practical applications for Module 4.', 911, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(86, 23, 'Module 5: Fundamentals of Quantum Realm Navigation', 'Learn the essential theories and practical applications for Module 5.', 399, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 5, '2026-07-22 15:43:07'),
(87, 24, 'Module 1: Fundamentals of Symbiote Bonding Biology', 'Learn the essential theories and practical applications for Module 1.', 417, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4', 1, '2026-07-22 15:43:07'),
(88, 24, 'Module 2: Fundamentals of Symbiote Bonding Biology', 'Learn the essential theories and practical applications for Module 2.', 766, 'external', NULL, 'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4', 2, '2026-07-22 15:43:07'),
(89, 24, 'Module 3: Fundamentals of Symbiote Bonding Biology', 'Learn the essential theories and practical applications for Module 3.', 652, 'external', NULL, 'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4', 3, '2026-07-22 15:43:07'),
(90, 24, 'Module 4: Fundamentals of Symbiote Bonding Biology', 'Learn the essential theories and practical applications for Module 4.', 984, 'external', NULL, 'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4', 4, '2026-07-22 15:43:07'),
(91, 24, 'Module 5: Fundamentals of Symbiote Bonding Biology', 'Learn the essential theories and practical applications for Module 5.', 668, 'external', NULL, 'https://media.w3.org/2010/05/sintel/trailer.mp4', 5, '2026-07-22 15:43:07'),
(97, 26, 'Introduction to IoT', 'Learn the essential theories and practical applications for Module 1.', 111, 'local', '', '1789621991_8743.mp4', 1, '2026-07-22 15:43:07'),
(107, 28, 'Cloud Computing', '', 162, 'local', '', '1789621598_2107.mp4', 1, '2026-09-08 05:54:59'),
(109, 26, 'Basics of IoT', '', 298, 'local', '', '1789622441_6790.mp4', 2, '2026-09-17 05:20:42'),
(110, 25, 'HTML Basics', '', 126, 'local', '', '1790315864_8876.mp4', 1, '2026-09-25 05:57:44');

-- --------------------------------------------------------

--
-- Table structure for table `video_progress`
--

CREATE TABLE `video_progress` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) DEFAULT NULL,
  `video_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `progress_percent` float DEFAULT 0,
  `is_completed` tinyint(1) DEFAULT 0,
  `last_position` float DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_progress`
--

INSERT INTO `video_progress` (`id`, `enrollment_id`, `video_id`, `student_id`, `progress_percent`, `is_completed`, `last_position`, `updated_at`) VALUES
(22, 10, 107, 5, 95.0858, 1, 153.956, '2026-09-21 08:16:19'),
(23, 11, 97, 5, 95.1311, 1, 105.72, '2026-10-06 04:52:20'),
(24, 11, 109, 5, 8.53828, 0, 25.4485, '2026-10-06 05:49:25'),
(25, 12, 107, 6, 95.0685, 1, 153.928, '2026-09-21 08:30:09');

-- --------------------------------------------------------

--
-- Table structure for table `video_sources`
--

CREATE TABLE `video_sources` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `quality` enum('auto','1080p','720p','480p','360p') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_subtitles`
--

CREATE TABLE `video_subtitles` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `language` varchar(50) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_number` (`certificate_number`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `unique_review` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `video_id` (`video_id`);

--
-- Indexes for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `student_learning_sessions`
--
ALTER TABLE `student_learning_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `student_module_progress`
--
ALTER TABLE `student_module_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `student_quiz_analytics`
--
ALTER TABLE `student_quiz_analytics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `student_video_bookmarks`
--
ALTER TABLE `student_video_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `student_video_notes`
--
ALTER TABLE `student_video_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `student_video_tracking`
--
ALTER TABLE `student_video_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `video_id` (`video_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `video_progress`
--
ALTER TABLE `video_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `video_id` (`video_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `video_sources`
--
ALTER TABLE `video_sources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_id` (`video_id`);

--
-- Indexes for table `video_subtitles`
--
ALTER TABLE `video_subtitles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_id` (`video_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `course_reviews`
--
ALTER TABLE `course_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1046;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `quiz_results`
--
ALTER TABLE `quiz_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_learning_sessions`
--
ALTER TABLE `student_learning_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `student_module_progress`
--
ALTER TABLE `student_module_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_quiz_analytics`
--
ALTER TABLE `student_quiz_analytics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_video_bookmarks`
--
ALTER TABLE `student_video_bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student_video_notes`
--
ALTER TABLE `student_video_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_video_tracking`
--
ALTER TABLE `student_video_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `video_progress`
--
ALTER TABLE `video_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `video_sources`
--
ALTER TABLE `video_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_subtitles`
--
ALTER TABLE `video_subtitles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD CONSTRAINT `course_reviews_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_reviews_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_reviews_ibfk_3` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD CONSTRAINT `quiz_results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_results_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_learning_sessions`
--
ALTER TABLE `student_learning_sessions`
  ADD CONSTRAINT `student_learning_sessions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_module_progress`
--
ALTER TABLE `student_module_progress`
  ADD CONSTRAINT `student_module_progress_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_module_progress_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_quiz_analytics`
--
ALTER TABLE `student_quiz_analytics`
  ADD CONSTRAINT `student_quiz_analytics_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_analytics_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_quiz_analytics_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_video_bookmarks`
--
ALTER TABLE `student_video_bookmarks`
  ADD CONSTRAINT `student_video_bookmarks_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_video_bookmarks_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_video_notes`
--
ALTER TABLE `student_video_notes`
  ADD CONSTRAINT `student_video_notes_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_video_notes_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_video_tracking`
--
ALTER TABLE `student_video_tracking`
  ADD CONSTRAINT `student_video_tracking_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_video_tracking_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_video_tracking_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_progress`
--
ALTER TABLE `video_progress`
  ADD CONSTRAINT `video_progress_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_progress_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_progress_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_sources`
--
ALTER TABLE `video_sources`
  ADD CONSTRAINT `video_sources_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `video_subtitles`
--
ALTER TABLE `video_subtitles`
  ADD CONSTRAINT `video_subtitles_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
