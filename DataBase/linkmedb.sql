-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 09:02 PM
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
-- Database: `linkmedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_views`
--

CREATE TABLE `portfolio_views` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `viewer_ip` varchar(45) NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio_views`
--

INSERT INTO `portfolio_views` (`id`, `user_id`, `viewer_ip`, `viewed_at`) VALUES
(1, 2, '::1', '2026-05-08 19:46:28'),
(2, 2, '::1', '2026-05-08 19:47:33'),
(3, 1, '::1', '2026-05-08 19:48:03'),
(4, 1, '::1', '2026-05-08 19:52:18'),
(5, 2, '::1', '2026-05-08 20:53:55'),
(6, 1, '::1', '2026-05-08 20:55:26'),
(7, 1, '::1', '2026-05-08 20:57:56'),
(8, 1, '::1', '2026-05-08 20:58:39'),
(9, 1, '::1', '2026-05-08 21:06:57'),
(10, 1, '::1', '2026-05-08 21:07:23'),
(11, 1, '::1', '2026-05-09 12:15:25'),
(12, 1, '::1', '2026-05-09 12:16:27'),
(13, 1, '::1', '2026-05-09 12:16:28'),
(14, 1, '::1', '2026-05-09 12:16:28'),
(15, 1, '::1', '2026-05-09 12:16:28'),
(16, 1, '::1', '2026-05-09 12:16:28'),
(17, 1, '::1', '2026-05-09 12:16:34'),
(18, 1, '::1', '2026-05-09 12:16:34'),
(19, 1, '::1', '2026-05-09 12:16:34'),
(20, 1, '::1', '2026-05-09 12:16:34'),
(21, 1, '::1', '2026-05-09 12:16:46'),
(22, 1, '::1', '2026-05-09 12:17:12'),
(23, 1, '::1', '2026-05-09 12:19:54'),
(24, 1, '::1', '2026-05-09 12:25:01'),
(25, 1, '::1', '2026-05-09 12:29:29'),
(26, 1, '::1', '2026-05-09 12:36:48'),
(27, 1, '::1', '2026-05-09 12:40:33'),
(28, 1, '::1', '2026-05-09 12:40:34'),
(29, 1, '::1', '2026-05-09 12:40:34'),
(30, 1, '::1', '2026-05-09 12:40:35'),
(31, 1, '::1', '2026-05-09 12:41:01'),
(32, 1, '::1', '2026-05-09 12:41:18'),
(33, 1, '::1', '2026-05-09 12:41:58'),
(34, 1, '::1', '2026-05-09 12:42:02'),
(35, 1, '::1', '2026-05-09 12:42:03'),
(36, 1, '::1', '2026-05-09 12:42:03'),
(37, 1, '::1', '2026-05-09 12:42:04'),
(38, 1, '::1', '2026-05-09 12:42:04'),
(39, 1, '::1', '2026-05-09 12:42:04'),
(40, 1, '::1', '2026-05-09 12:42:04'),
(41, 1, '::1', '2026-05-09 12:42:13'),
(42, 1, '::1', '2026-05-09 12:42:20'),
(43, 1, '::1', '2026-05-09 12:42:58'),
(44, 1, '::1', '2026-05-09 12:43:17'),
(45, 1, '::1', '2026-05-09 12:43:18'),
(46, 1, '::1', '2026-05-09 12:43:18'),
(47, 1, '::1', '2026-05-09 12:43:18'),
(48, 1, '::1', '2026-05-09 12:43:25'),
(49, 1, '::1', '2026-05-09 12:52:46'),
(50, 1, '::1', '2026-05-09 12:54:20'),
(51, 1, '::1', '2026-05-09 12:56:06'),
(52, 1, '::1', '2026-05-09 13:00:03'),
(53, 1, '::1', '2026-05-09 13:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `public_email` varchar(225) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `full_name`, `job_title`, `bio`, `location`, `public_email`, `phone`, `website`, `avatar`) VALUES
(1, 1, 'Mohamed Ayman EL-Hady', 'Data Engineering Student', 'I\'m a passionate Data Engineering student specializing in Microsoft tools for data management and processing. My expertise includes SQL, Microsoft Azure platform, and DevOps practices.\r\n\r\nI\'m currently enhancing my skills through the Microsoft Data Engineer program, learning how to design and implement effective data solutions using the Microsoft ecosystem.', 'fakous', 'm.ayman91989909@gmail.com', '01116151468', 'http://localhost/Link_Me/html/dashboard.php', '/Link_Me/images/avatars/user_1/avatar_1_1778245807.jpeg'),
(2, 5, 'mohamed kamel', 'Data Science', 'I am a motivated  Data Science and Data Analysis student  with a strong interest in turning data into meaningful insights that help organizations make better decisions. I have experience working with data preprocessing, data cleaning, and exploratory data analysis using tools such as Python, SQL, and Excel.\r\n\r\nCurrently, I am expanding my skills in data analysis, machine learning, and business intelligence while working on practical projects to strengthen my problem-solving and analytical abilities. I enjoy discovering patterns in data and transforming raw information into clear and actionable insights.\r\n\r\nMy goal is to contribute to organizations by helping them understand their data, improve performance, and support data-driven decision-making. I am always eager to learn new technologies and collaborate on real-world data projects', 'fakous', 'm.aly4311@su.edu.eg', '01091027290', '', '/Link_Me/images/avatars/user_5/avatar_5_1778345039.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `tags` varchar(255) NOT NULL,
  `project_url` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `title`, `description`, `tags`, `project_url`, `image`, `is_featured`, `created_at`) VALUES
(1, 1, 'LinkMe-Portfolio Builder', 'It I a website that Generate Portfolio Web Page for every user', 'php , mysql , html , css ,java', 'https://m0hamed00ayman.github.io/', '/Link_Me/images/projects/user_1/project_17782591951305.png', 1, '2026-05-08 16:43:03'),
(3, 1, 'Titanic Data Visualization Dashboard', 'An interactive dashboard built with Dash, Plotly, and Pandas to visualize insights from the Titanic dataset. The project demonstrates data analysis and visualization skills through multiple charts, including bar charts, heatmaps, scatter plots, box plots, and histograms.\r\n\r\n', 'Python,Dash,Plotly,Pandas,Data Visualization', 'https://github.com/m0hamed00ayman/titanic-data-visualization', '', 0, '2026-05-09 12:19:50'),
(4, 1, 'Course-Scheduler', 'A robust web application that leverages a Utility-Based AI Agent and Greedy Interval Scheduling algorithm to detect time conflicts and automatically generate optimal, conflict-free academic schedules.', 'Python , Flask , Html , CSS , Java Script', 'https://github.com/m0hamed00ayman/Course-Scheduler-', '/Link_Me/images/projects/user_1/project_17783294948922.png', 1, '2026-05-09 12:24:54'),
(6, 5, 'LinkMe-Portfolio Builder', 'It I a website that Generate Portfolio Web Page for every user', 'php,mysql,html,css,java', '', '', 1, '2026-05-09 16:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `user_id`, `skill_name`) VALUES
(2, 1, 'php'),
(3, 1, 'html'),
(4, 1, 'css'),
(5, 1, 'java script'),
(6, 1, 'Flask'),
(7, 1, 'mySQL'),
(8, 1, 'NoSQL'),
(9, 1, 'Python'),
(10, 1, 'Pandas'),
(11, 1, 'Numpy'),
(12, 1, 'Matplotlib'),
(13, 5, 'Python'),
(14, 5, 'Pandas'),
(15, 5, 'Numpy'),
(16, 5, 'Seaborn'),
(17, 5, 'plottly'),
(20, 5, 'Scikit-learn'),
(21, 5, 'Deep Learning'),
(22, 5, 'Machine Learning');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `platform` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `user_id`, `platform`, `url`) VALUES
(19, 2, 'github', 'https://m0hamed00ayman.github.io/'),
(26, 5, 'github ', 'https://github.com/moha2005920'),
(27, 5, 'linkedin', 'https://www.linkedin.com/in/mohammed-kamel-8591142a0/'),
(30, 1, 'github', 'https://github.com/moha2005920'),
(31, 1, 'linkedin', 'https://www.linkedin.com/in/mohammed-kamel-8591142a0/');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` int(30) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'mohamed ayman', 'm.ayman91989909@gmail.com', '$2y$10$fAfmbSHph8FTPWf8g3pmWOJz01qVLMruO72gKu37ZLGxnyW4s6/je', 2147483647),
(2, 'Mohamed Ayman Mohamed Abdelkader', 'm.abdelkader4330@su.edu.eg', '$2y$10$yVYCwLygFS6YzMj2bvSmxeZg4QwjWZZCnYW.qfdy2R5EerQ2uT90K', 2147483647),
(3, 'Osama Omar', 'osamaomar981@gmail.com', '$2y$10$6HhsOg.jb38TL73df720ze98WyLvvCGb0uKc/5A2ykEB9Po7WU.oy', 2147483647),
(4, 'mohamed ayman', 'mohamed.ayman.freelance@gmail.com', '$2y$10$J5GOSPwSJ6UHUsIee4ZuE.gv/J.7ZwnrlKgUMBuLW8YY40uZhYfLe', 2147483647),
(5, 'mohamed kamel', 'm.aly4311@su.edu.eg', '$2y$10$441KmnFE93G9iaKQNi81f.l5BzwT4mdsWdU8EikmwJwgpJaH6KN1y', 2147483647);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `portfolio_views`
--
ALTER TABLE `portfolio_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `portfolio_views`
--
ALTER TABLE `portfolio_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `portfolio_views`
--
ALTER TABLE `portfolio_views`
  ADD CONSTRAINT `portfolio_views_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
