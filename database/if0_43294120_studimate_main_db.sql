-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql111.infinityfree.com
-- Generation Time: Dec 19, 2026 at 11:49 PM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43294120_studimate_main_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kind` varchar(30) NOT NULL,
  `source` varchar(10) NOT NULL,
  `status` enum('ok','error') NOT NULL DEFAULT 'ok',
  `message` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `kind`, `source`, `status`, `message`, `created_at`) VALUES
(1, 4, 'admin_action', 'admin', 'ok', 'deactivate user #3', '2026-10-19 00:45:49'),
(2, 4, 'admin_action', 'admin', 'ok', 'activate user #3', '2026-10-19 00:45:52'),
(3, 4, 'admin_action', 'admin', 'ok', 'deactivate user #3', '2026-10-19 01:53:45'),
(4, 4, 'admin_action', 'admin', 'ok', 'activate user #3', '2026-10-19 01:53:51'),
(5, 4, 'admin_action', 'admin', 'ok', 'deactivate user #1', '2026-10-19 01:53:54'),
(6, 4, 'admin_action', 'admin', 'ok', 'activate user #1', '2026-10-19 01:54:00'),
(7, 4, 'admin_action', 'admin', 'ok', 'reset link user #1', '2026-10-19 01:54:13'),
(8, 1, 'quiz', 'ai', 'ok', NULL, '2026-10-19 15:02:43'),
(9, 1, 'flashcard', 'ai', 'ok', NULL, '2026-10-19 15:02:51'),
(10, 1, 'explanation', 'ai', 'ok', NULL, '2026-10-19 15:03:00'),
(11, 7, 'explanation', 'ai', 'ok', NULL, '2026-11-30 14:25:44'),
(12, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-06 19:59:33'),
(13, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-06 19:59:46'),
(14, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-06 19:59:58'),
(15, 7, 'quiz', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-06 20:00:01'),
(16, 7, 'flashcard', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-06 20:00:02'),
(17, 7, 'explanation', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-06 20:01:12'),
(18, 7, 'quiz', 'ai', 'ok', NULL, '2026-12-06 20:01:18'),
(19, 7, 'flashcard', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-06 20:01:19'),
(20, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-06 20:01:50'),
(21, 7, 'quiz', 'ai', 'ok', NULL, '2026-12-06 20:01:55'),
(22, 7, 'flashcard', 'ai', 'ok', NULL, '2026-12-06 20:01:57'),
(23, 7, 'microlearning', 'ai', 'ok', NULL, '2026-12-06 20:13:48'),
(24, 7, 'microlearning', 'ai', 'ok', NULL, '2026-12-15 01:32:09'),
(25, 7, 'microlearning', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:43:44'),
(26, 7, 'explanation', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:50:01'),
(27, 7, 'quiz', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:50:01'),
(28, 7, 'flashcard', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:50:02'),
(29, 7, 'microlearning', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:50:03'),
(30, 7, 'explanation', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:51:42'),
(31, 7, 'quiz', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:51:42'),
(32, 7, 'flashcard', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:51:42'),
(33, 7, 'microlearning', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 01:51:59'),
(34, 7, 'explanation', 'ai', 'error', 'Gemini is temporarily unavailable. Try again shortly.', '2026-12-15 02:07:42'),
(35, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-15 02:15:02'),
(36, 7, 'quiz', 'ai', 'ok', NULL, '2026-12-15 02:15:02'),
(37, 7, 'flashcard', 'ai', 'ok', NULL, '2026-12-15 02:15:02'),
(38, 7, 'microlearning', 'ai', 'ok', NULL, '2026-12-15 02:15:15'),
(39, 7, 'explanation', 'ai', 'ok', NULL, '2026-12-16 02:33:28'),
(40, 7, 'quiz', 'ai', 'ok', NULL, '2026-12-16 02:33:28'),
(41, 7, 'flashcard', 'ai', 'ok', NULL, '2026-12-16 02:33:28'),
(42, 7, 'microlearning', 'ai', 'ok', NULL, '2026-12-16 02:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `combined_study_tools`
--

CREATE TABLE `combined_study_tools` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cache_key` char(64) NOT NULL,
  `type` enum('explanation','quiz','flashcard') NOT NULL,
  `source_manifest` longtext NOT NULL,
  `content` longtext NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `content_embedding_cache`
--

CREATE TABLE `content_embedding_cache` (
  `source_hash` char(64) NOT NULL,
  `model` varchar(100) NOT NULL,
  `embedding_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `content_reuse_log`
--

CREATE TABLE `content_reuse_log` (
  `id` int(11) NOT NULL,
  `topic_group_id` int(11) DEFAULT NULL,
  `content_hash` char(64) NOT NULL,
  `tool_type` enum('explanation','quiz','flashcard','microlearning','mixed') NOT NULL,
  `original_lesson_id` int(11) DEFAULT NULL,
  `original_user_id` int(11) DEFAULT NULL,
  `reusing_lesson_id` int(11) DEFAULT NULL,
  `reusing_user_id` int(11) NOT NULL,
  `match_type` enum('same','similar','unique','mixed') NOT NULL,
  `similarity` decimal(6,5) DEFAULT NULL,
  `event` enum('generated','reused') NOT NULL,
  `combined_tool_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_reuse_log`
--

INSERT INTO `content_reuse_log` (`id`, `topic_group_id`, `content_hash`, `tool_type`, `original_lesson_id`, `original_user_id`, `reusing_lesson_id`, `reusing_user_id`, `match_type`, `similarity`, `event`, `combined_tool_id`, `created_at`) VALUES
(1, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 19:36:57'),
(2, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 19:38:27'),
(3, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 19:59:33'),
(4, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 19:59:47'),
(5, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 19:59:58'),
(6, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'quiz', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 20:01:18'),
(7, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'explanation', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 20:01:50'),
(8, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'quiz', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 20:01:55'),
(9, 8, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 'flashcard', 13, 7, 13, 7, 'unique', NULL, 'generated', NULL, '2026-12-06 20:01:57'),
(10, 5, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 'microlearning', 11, 8, 10, 7, 'same', 1.00000, 'generated', NULL, '2026-12-06 20:13:48'),
(11, 4, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 'microlearning', 9, 7, 9, 7, 'unique', NULL, 'generated', NULL, '2026-12-15 01:32:09'),
(12, 9, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 'explanation', 15, 7, 15, 7, 'unique', NULL, 'generated', NULL, '2026-12-15 02:15:02'),
(13, 9, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 'quiz', 15, 7, 15, 7, 'unique', NULL, 'generated', NULL, '2026-12-15 02:15:02'),
(14, 9, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 'flashcard', 15, 7, 15, 7, 'unique', NULL, 'generated', NULL, '2026-12-15 02:15:02'),
(15, 9, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 'microlearning', 15, 7, 15, 7, 'unique', NULL, 'generated', NULL, '2026-12-15 02:15:15'),
(16, 10, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 'explanation', 16, 7, 16, 7, 'unique', NULL, 'generated', NULL, '2026-12-16 02:33:28'),
(17, 10, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 'quiz', 16, 7, 16, 7, 'unique', NULL, 'generated', NULL, '2026-12-16 02:33:28'),
(18, 10, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 'flashcard', 16, 7, 16, 7, 'unique', NULL, 'generated', NULL, '2026-12-16 02:33:28'),
(19, 10, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 'microlearning', 16, 7, 16, 7, 'unique', NULL, 'generated', NULL, '2026-12-16 02:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `content_reuse_sources`
--

CREATE TABLE `content_reuse_sources` (
  `id` int(11) NOT NULL,
  `reuse_log_id` int(11) NOT NULL,
  `source_lesson_id` int(11) DEFAULT NULL,
  `topic_group_id` int(11) DEFAULT NULL,
  `similarity` decimal(6,5) DEFAULT NULL,
  `share_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `source_status` enum('reused','similar','new') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `content_topic_groups`
--

CREATE TABLE `content_topic_groups` (
  `id` int(11) NOT NULL,
  `original_lesson_id` int(11) DEFAULT NULL,
  `original_user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_topic_groups`
--

INSERT INTO `content_topic_groups` (`id`, `original_lesson_id`, `original_user_id`, `title`, `created_at`) VALUES
(1, 2, 1, 'Law', '2026-12-06 10:54:08'),
(2, 3, 1, 'Fil', '2026-12-06 10:54:08'),
(3, 5, 1, 'Industry Theory', '2026-12-06 10:54:08'),
(4, 9, 7, 'CYCERSECURITY', '2026-12-06 10:54:08'),
(5, 10, 7, 'INTRO TO ERP', '2026-12-06 10:54:08'),
(8, 13, 7, 'intro to photosyn', '2026-12-06 11:36:40'),
(9, 15, 7, 'understanding networking security', '2026-12-14 17:48:55'),
(10, 16, 7, 'Linear Equations in One Variable', '2026-12-15 18:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `course_material_cache`
--

CREATE TABLE `course_material_cache` (
  `id` bigint(20) NOT NULL,
  `course_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `program_key` char(64) NOT NULL DEFAULT '',
  `material_type` varchar(32) NOT NULL,
  `content_key` char(64) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `source_version` int(11) NOT NULL DEFAULT 1,
  `content` longtext NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_material_cache`
--

INSERT INTO `course_material_cache` (`id`, `course_id`, `topic_id`, `program_key`, `material_type`, `content_key`, `source_hash`, `source_version`, `content`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', '95159dec1100e5c37cc3fe1739de3c71771c3246965e94749ba6563bb7ec638d', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '{\"topic\":\"Linear Equations in One Variable\",\"overview\":\"A linear equation in one variable contains an unknown value with a highest exponent of 1 and an equal sign. The goal of solving these equations is to find the value of the unknown variable that makes the statement true.\",\"sections\":[{\"heading\":\"Introduction\",\"content\":\"A linear equation in one variable contains an unknown value represented by a letter and features a highest exponent of 1.\",\"source\":\"document\"},{\"heading\":\"Basic Properties of Equality\",\"content\":\"Performing the same addition, subtraction, multiplication, or division operation on both sides maintains the equality of the equation.\",\"source\":\"document\"},{\"heading\":\"Steps in Solving Linear Equations\",\"content\":\"Equations are solved by simplifying, moving variables and constants to opposite sides, isolating the variable, and checking the answer.\",\"source\":\"document\"}],\"related_background\":[],\"takeaways\":[\"The highest exponent of the variable in a linear equation is 1.\",\"The same operation must be performed on both sides to maintain equality.\",\"Solutions can be verified by substituting the value back into the original equation.\",\"Linear equations are applied in shopping, budgeting, transportation, education, and business.\"]}', '2026-12-16 02:43:28', '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(2, 22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '348fe10ebfe518e7bd65c1fda95d1e7161ccd915706677380c3e398680e61b66', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '{\"topic\":\"Linear Equations in One Variable\",\"questions\":[{\"question\":\"What is the highest exponent of the variable in a linear equation?\",\"options\":{\"A\":\"0\",\"B\":\"1\",\"C\":\"2\",\"D\":\"3\"},\"answer\":\"B\",\"explanation\":\"The highest exponent of the variable in a linear equation is 1.\",\"source\":\"document\"},{\"question\":\"What is the goal of solving a linear equation?\",\"options\":{\"A\":\"To find the value of the unknown variable that makes the equation true\",\"B\":\"To eliminate the equal sign\",\"C\":\"To find the highest exponent\",\"D\":\"To create a variable on both sides\"},\"answer\":\"A\",\"explanation\":\"The goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\",\"source\":\"document\"},{\"question\":\"Which property states that adding the same number to both sides of an equation does not change its equality?\",\"options\":{\"A\":\"Subtraction Property\",\"B\":\"Multiplication Property\",\"C\":\"Addition Property\",\"D\":\"Division Property\"},\"answer\":\"C\",\"explanation\":\"Adding the same number to both sides of an equation is the addition property.\",\"source\":\"document\"},{\"question\":\"Solve for x: x - 4 = 10\",\"options\":{\"A\":\"x = 6\",\"B\":\"x = 10\",\"C\":\"x = 14\",\"D\":\"x = 40\"},\"answer\":\"C\",\"explanation\":\"Adding 4 to both sides yields x = 14.\",\"source\":\"document\"},{\"question\":\"Solve for x: x + 7 = 15\",\"options\":{\"A\":\"x = 8\",\"B\":\"x = 22\",\"C\":\"x = 7\",\"D\":\"x = 15\"},\"answer\":\"A\",\"explanation\":\"Subtracting 7 from both sides gives x = 8.\",\"source\":\"document\"},{\"question\":\"Solve for x: x / 3 = 6\",\"options\":{\"A\":\"x = 2\",\"B\":\"x = 9\",\"C\":\"x = 18\",\"D\":\"x = 36\"},\"answer\":\"C\",\"explanation\":\"Multiplying both sides by 3 yields x = 18.\",\"source\":\"document\"},{\"question\":\"Solve for x: 4x = 20\",\"options\":{\"A\":\"x = 4\",\"B\":\"x = 5\",\"C\":\"x = 16\",\"D\":\"x = 80\"},\"answer\":\"B\",\"explanation\":\"Dividing both sides by 4 gives x = 5.\",\"source\":\"document\"},{\"question\":\"What is the first step in solving a linear equation if necessary?\",\"options\":{\"A\":\"Check the answer\",\"B\":\"Simplify both sides by combining like terms\",\"C\":\"Multiply by the highest exponent\",\"D\":\"Isolate the variable immediately\"},\"answer\":\"B\",\"explanation\":\"Step 1 in solving linear equations is to simplify both sides by combining like terms.\",\"source\":\"document\"},{\"question\":\"Solve: 2x + 5 = 17\",\"options\":{\"A\":\"x = 6\",\"B\":\"x = 11\",\"C\":\"x = 12\",\"D\":\"x = 22\"},\"answer\":\"A\",\"explanation\":\"Subtracting 5 gives 2x = 12, and dividing by 2 gives x = 6.\",\"source\":\"document\"},{\"question\":\"Solve: 5x + 3 = 2x + 15\",\"options\":{\"A\":\"x = 3\",\"B\":\"x = 4\",\"C\":\"x = 6\",\"D\":\"x = 12\"},\"answer\":\"B\",\"explanation\":\"Subtracting 2x and 3 yields 3x = 12, so x = 4.\",\"source\":\"document\"},{\"question\":\"Solve: 3(x + 2) = 18\",\"options\":{\"A\":\"x = 2\",\"B\":\"x = 4\",\"C\":\"x = 6\",\"D\":\"x = 8\"},\"answer\":\"B\",\"explanation\":\"Distributing gives 3x + 6 = 18, 3x = 12, so x = 4.\",\"source\":\"document\"},{\"question\":\"How can a solution to a linear equation be verified?\",\"options\":{\"A\":\"By substituting the value into the original equation\",\"B\":\"By graphing the equation on a coordinate plane\",\"C\":\"By multiplying both sides by zero\",\"D\":\"By ignoring the constant terms\"},\"answer\":\"A\",\"explanation\":\"A solution can be verified by substituting the value of the variable into the original equation.\",\"source\":\"document\"},{\"question\":\"Which of the following is a real-life application of linear equations mentioned in the lesson?\",\"options\":{\"A\":\"Photosynthesis\",\"B\":\"Shopping\",\"C\":\"Chemical bonding\",\"D\":\"Plate tectonics\"},\"answer\":\"B\",\"explanation\":\"Shopping is listed as a real-life application of linear equations.\",\"source\":\"document\"},{\"question\":\"A student buys 3 identical notebooks for ₱90. How much does each notebook cost?\",\"options\":{\"A\":\"₱15\",\"B\":\"₱30\",\"C\":\"₱45\",\"D\":\"₱90\"},\"answer\":\"B\",\"explanation\":\"Dividing ₱90 by 3 gives ₱30.\",\"source\":\"document\"},{\"question\":\"What type of number must the divisor be when using the Division Property of Equality?\",\"options\":{\"A\":\"A negative number\",\"B\":\"A nonzero number\",\"C\":\"A fraction\",\"D\":\"An even number\"},\"answer\":\"B\",\"explanation\":\"The division property requires dividing both sides by the same nonzero number.\",\"source\":\"document\"}]}', '2026-12-16 02:43:28', '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(3, 22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '2818a64a4cf0f1c5790c0c10f7796b5f69a21861c5e54235d2a56fc56dc53867', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '{\"topic\":\"Linear Equations in One Variable\",\"flashcards\":[{\"front\":\"Linear Equation\",\"back\":\"A mathematical statement containing an unknown value represented by a letter, an equal sign, and a highest variable exponent of 1.\",\"source\":\"document\"},{\"front\":\"Addition Property\",\"back\":\"Adding the same number to both sides of an equation does not change its equality.\",\"source\":\"document\"},{\"front\":\"Subtraction Property\",\"back\":\"Subtracting the same number from both sides of an equation maintains its equality.\",\"source\":\"document\"},{\"front\":\"Multiplication Property\",\"back\":\"Multiplying both sides of an equation by the same number maintains its equality.\",\"source\":\"document\"},{\"front\":\"Division Property\",\"back\":\"Dividing both sides of an equation by the same nonzero number maintains its equality.\",\"source\":\"document\"},{\"front\":\"Checking the Solution\",\"back\":\"The process of verifying a solution by substituting the variable value back into the original equation.\",\"source\":\"document\"}]}', '2026-12-16 02:43:28', '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(4, 22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', 'd4799f73a8e4ab5ceb036361c3aba5ff69699883fd689e3f88bbb2d253019ba6', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '[{\"title\":\"Introduction to Linear Equations\",\"content\":\"A linear equation in one variable contains an unknown value represented by a letter and has an equal sign.\",\"takeaway\":\"Linear equations feature an unknown value and an equal sign.\",\"question\":\"What sign must a linear equation contain?\",\"options\":[\"An equal sign\",\"A division sign only\",\"An inequality sign\",\"A radical sign\"],\"answer\":0},{\"title\":\"Highest Exponent\",\"content\":\"The highest exponent of the variable in a linear equation is 1.\",\"takeaway\":\"The highest exponent in a linear equation is always 1.\",\"question\":\"What is the highest exponent of the variable in a linear equation?\",\"options\":[\"0\",\"1\",\"2\",\"3\"],\"answer\":1},{\"title\":\"Goal of Solving\",\"content\":\"The goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\",\"takeaway\":\"Solving finds the value that makes the equation true.\",\"question\":\"What is the primary goal of solving a linear equation?\",\"options\":[\"To eliminate variables\",\"To find the unknown variable value that makes it true\",\"To find the highest exponent\",\"To remove the equal sign\"],\"answer\":1},{\"title\":\"Addition Property\",\"content\":\"Adding the same number to both sides of an equation does not change its equality.\",\"takeaway\":\"Addition keeps equality balanced if applied to both sides.\",\"question\":\"What happens when you add the same number to both sides of an equation?\",\"options\":[\"Equality is maintained\",\"Equality is destroyed\",\"The variable disappears\",\"The equation becomes false\"],\"answer\":0},{\"title\":\"Subtraction Property\",\"content\":\"Subtracting the same number from both sides maintains equality.\",\"takeaway\":\"Subtraction maintains equality when applied to both sides.\",\"question\":\"Subtracting the same number from both sides does what to an equation?\",\"options\":[\"Changes the solution\",\"Maintains equality\",\"Multiplies the variable\",\"Undoes addition only\"],\"answer\":1},{\"title\":\"Multiplication Property\",\"content\":\"Multiplying both sides by the same number maintains equality.\",\"takeaway\":\"Multiplication on both sides keeps the equation balanced.\",\"question\":\"Multiplying both sides of an equation by the same number maintains what?\",\"options\":[\"Inequality\",\"Equality\",\"Fractional form\",\"Negative values\"],\"answer\":1},{\"title\":\"Division Property\",\"content\":\"Dividing both sides by the same nonzero number maintains equality.\",\"takeaway\":\"Division by a nonzero number preserves equality on both sides.\",\"question\":\"Division of both sides must be done by what kind of number?\",\"options\":[\"Zero\",\"A nonzero number\",\"A negative fraction\",\"An unknown number\"],\"answer\":1},{\"title\":\"Step 1: Simplify\",\"content\":\"Simplify both sides by combining like terms, if necessary, as the first step in solving.\",\"takeaway\":\"Always simplify by combining like terms first if needed.\",\"question\":\"What is the first recommended step when solving a linear equation?\",\"options\":[\"Divide by the constant\",\"Simplify both sides by combining like terms\",\"Substitute the final answer\",\"Move constants to the left\"],\"answer\":1},{\"title\":\"Step 2: Variable Terms\",\"content\":\"Move variable terms to one side of the equation during the solving process.\",\"takeaway\":\"Variable terms should be grouped on one side.\",\"question\":\"Where should variable terms be moved during solving?\",\"options\":[\"To one side of the equation\",\"To both sides equally\",\"To the exponent position\",\"Outside the equation\"],\"answer\":0},{\"title\":\"Step 3: Constant Terms\",\"content\":\"Move constant terms to the opposite side of the equation away from the variables.\",\"takeaway\":\"Constant terms are moved to the opposite side.\",\"question\":\"Where should constant terms be moved?\",\"options\":[\"To the side with the variables\",\"To the opposite side\",\"To the denominator\",\"They are eliminated\"],\"answer\":1},{\"title\":\"Step 4: Isolate Variable\",\"content\":\"Divide or multiply to isolate the variable completely.\",\"takeaway\":\"Multiplication or division isolates the variable.\",\"question\":\"What operation is used to finally isolate the variable?\",\"options\":[\"Addition or subtraction\",\"Multiplication or division\",\"Squaring or cubing\",\"Distributing\"],\"answer\":1},{\"title\":\"Step 5: Check Answer\",\"content\":\"Check the answer by substituting the value back into the original equation.\",\"takeaway\":\"Always check answers by substitution.\",\"question\":\"How do you check your answer in a linear equation?\",\"options\":[\"By guessing\",\"By substituting the value into the original equation\",\"By adding the coefficients\",\"By rewriting the equation\"],\"answer\":1},{\"title\":\"Solving Example 1\",\"content\":\"For 2x + 5 = 17, subtract 5 from both sides to get 2x = 12, then divide by 2 to find x = 6.\",\"takeaway\":\"Isolating x in 2x + 5 = 17 results in 6.\",\"question\":\"What is the solution to 2x + 5 = 17?\",\"options\":[\"x = 5\",\"x = 6\",\"x = 12\",\"x = 17\"],\"answer\":1},{\"title\":\"Variables on Both Sides\",\"content\":\"For 5x + 3 = 2x + 15, subtract 2x from both sides to get 3x + 3 = 15, leading to x = 4.\",\"takeaway\":\"Equations with variables on both sides are solved by gathering variables together.\",\"question\":\"What is the solution to 5x + 3 = 2x + 15?\",\"options\":[\"x = 3\",\"x = 4\",\"x = 5\",\"x = 6\"],\"answer\":1},{\"title\":\"Equation with Parentheses\",\"content\":\"For 3(x + 2) = 18, apply the distributive property first to get 3x + 6 = 18.\",\"takeaway\":\"Parentheses are handled using the distributive property.\",\"question\":\"What property is used first to solve 3(x + 2) = 18?\",\"options\":[\"Distributive property\",\"Commutative property\",\"Associative property\",\"Identity property\"],\"answer\":0},{\"title\":\"Solving Parentheses Example\",\"content\":\"Solving 3(x + 2) = 18 results in 3x + 6 = 18, which simplifies to 3x = 12, giving x = 4.\",\"takeaway\":\"Distributing 3 into (x + 2) helps lead to x = 4.\",\"question\":\"What is the final answer for 3(x + 2) = 18?\",\"options\":[\"x = 2\",\"x = 4\",\"x = 6\",\"x = 18\"],\"answer\":1},{\"title\":\"Verifying Solutions\",\"content\":\"Substituting x = 6 into 2x + 5 = 17 results in 12 + 5 = 17, confirming both sides are equal.\",\"takeaway\":\"Substitution confirms correctness when both sides match.\",\"question\":\"When checking 2x + 5 = 17 with x = 6, what does the left side evaluate to?\",\"options\":[\"12\",\"17\",\"22\",\"5\"],\"answer\":1},{\"title\":\"Real-Life Application: Shopping\",\"content\":\"Linear equations are used in shopping to calculate the price of items when the total cost is known.\",\"takeaway\":\"Shopping applications help calculate item prices from totals.\",\"question\":\"How are linear equations used in shopping?\",\"options\":[\"To calculate item prices when total cost is known\",\"To measure distance traveled\",\"To determine profit margins\",\"To solve geometry proofs\"],\"answer\":0},{\"title\":\"Real-Life Application: Budgeting\",\"content\":\"Linear equations help determine how much money remains after expenses during budgeting.\",\"takeaway\":\"Budgeting uses linear equations to track remaining money.\",\"question\":\"What does budgeting use linear equations to determine?\",\"options\":[\"Travel fees\",\"Money remaining after expenses\",\"Notebook costs\",\"Unknown exponents\"],\"answer\":1},{\"title\":\"Real-Life Application: Transportation\",\"content\":\"Transportation applications calculate travel costs based on distance or fixed fees.\",\"takeaway\":\"Transportation costs can be modeled using distance and fees.\",\"question\":\"What do transportation linear equations calculate?\",\"options\":[\"Travel costs based on distance or fixed fees\",\"Store inventories\",\"Total school enrollment\",\"Shopping discounts\"],\"answer\":0},{\"title\":\"Real-Life Application: Business\",\"content\":\"Businesses use linear equations to determine costs, revenue, and basic profit calculations.\",\"takeaway\":\"Business calculations involve costs, revenue, and profit.\",\"question\":\"Which of the following does business application include?\",\"options\":[\"Costs, revenue, and basic profit calculations\",\"Travel distances\",\"Notebook purchases only\",\"Exponents and radicals\"],\"answer\":0},{\"title\":\"Notebook Word Problem\",\"content\":\"Buying 3 identical notebooks for ₱90 is represented by 3x = 90, where x is the price of one notebook.\",\"takeaway\":\"Word problems translate into equations like 3x = 90.\",\"question\":\"In the notebook problem, what does x represent?\",\"options\":[\"The total price\",\"The price of one notebook\",\"The number of notebooks\",\"The change received\"],\"answer\":1},{\"title\":\"Notebook Cost Solution\",\"content\":\"Solving 3x = 90 by dividing both sides by 3 gives x = 30.\",\"takeaway\":\"Each notebook costs ₱30.\",\"question\":\"What is the cost of each notebook when 3 notebooks cost ₱90?\",\"options\":[\"₱15\",\"₱30\",\"₱45\",\"₱90\"],\"answer\":1},{\"title\":\"Summary Purpose\",\"content\":\"The main purpose of a linear equation is to determine the unknown value that makes the equation true.\",\"takeaway\":\"The equation\'s purpose is finding the true unknown value.\",\"question\":\"What is the main purpose of a linear equation according to the summary?\",\"options\":[\"To determine the unknown value making the equation true\",\"To practice multiplication tables\",\"To create complex exponents\",\"To graph curves\"],\"answer\":0},{\"title\":\"Foundation for Advanced Math\",\"content\":\"Understanding linear equations provides a foundation for algebra, functions, and problem-solving applications.\",\"takeaway\":\"Linear equations build the foundation for future math topics.\",\"question\":\"What do linear equations provide a foundation for?\",\"options\":[\"Advanced mathematical topics like algebra and functions\",\"Basic arithmetic only\",\"History and literature\",\"Physics formulas exclusively\"],\"answer\":0}]', '2026-12-16 02:43:28', '2026-12-15 18:33:28', '2026-12-15 18:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `course_material_index`
--

CREATE TABLE `course_material_index` (
  `course_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `program_key` char(64) NOT NULL DEFAULT '',
  `material_type` varchar(32) NOT NULL,
  `content_key` char(64) NOT NULL,
  `storage_table` enum('study_tools','micro_units','course_material_cache') NOT NULL,
  `material_id` bigint(20) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `source_version` int(11) NOT NULL DEFAULT 1,
  `variant_key` char(64) NOT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_material_index`
--

INSERT INTO `course_material_index` (`course_id`, `topic_id`, `program_key`, `material_type`, `content_key`, `storage_table`, `material_id`, `source_hash`, `source_version`, `variant_key`, `version`, `created_at`, `updated_at`) VALUES
(1, 2, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '015ad558d6b66150cb59af00a5f157ebf832404753ac933211d193b622208422', 'study_tools', 7, '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 2, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '45f8145210ddd9c5ea8fae09a41f3bdc035b74d61abd5a1e5dbc088abe863d96', 'study_tools', 6, '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 3, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', '6923a62dbc4968c28a565e23689de5d1341f85dce10786c6319d31b31e0df45f', 'micro_units', 1, '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, 'ffcd2c7a6cac2b199c2451745738dced525705fb5f66298f8126df05b724c42c', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 3, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '700aba155ed4dadcd4adbfa563981a59202a7c5f104e2d4b8399f1438edc5a51', 'study_tools', 9, '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 3, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'c00358c76a33c90713fe8232348e28ec7fec5e0b8be6615c74e3813d9e4f51e3', 'study_tools', 8, '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 2, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'c5fc68499eb7112edf6b3b72396c8b5a6c7469875b2b25a3d23479dd155c8098', 'study_tools', 5, '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 2, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', 'caa57e77a5f92f8d86cc9b9823807c87fb43dcb0710b0b1578cd111ea5599fac', 'micro_units', 2, '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, 'ffcd2c7a6cac2b199c2451745738dced525705fb5f66298f8126df05b724c42c', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(1, 3, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', 'd1f78428a8736db609339667dc4466eb4f01961e029ce4c4d2b8e12fa443552c', 'study_tools', 10, '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(4, 5, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '1f46d95111379fa459205cf8d23a3477cefbd99a24b4fc3c71a70114cf366f60', 'study_tools', 22, '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(4, 5, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', '38597df84486459b33588bc7506aacf8a3619d2b16ed9124a2d48282372cf4a5', 'micro_units', 4, '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, 'ffcd2c7a6cac2b199c2451745738dced525705fb5f66298f8126df05b724c42c', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(4, 5, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'b454ade25b58396b5fbf1b1e91c98484136afea3c89918ddbbfa0f3fbf13064e', 'study_tools', 24, '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(4, 5, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', 'f2794639327dcce1a578239f9f6f78064445221c09181e24b2c121d6438384fe', 'study_tools', 23, '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(9, 9, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', '62d0162af8fb4c40c062dd0d95a48079d387738820c9118a610bf8f71cfffac7', 'micro_units', 5, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, 'ffcd2c7a6cac2b199c2451745738dced525705fb5f66298f8126df05b724c42c', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(9, 9, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '635dd469868ca5b6a00e8b82500ae437ff32931753268855e4193591bfa5999d', 'study_tools', 26, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(9, 9, 'f850f10e90e924611bf978875cca03c044021ce86d4834dc72ba1b56d110a0af', 'microlearning', '6ebaa2f23228d50be7bdfbfb554125dd3a4de5c8d9a84956382a9e27d6ebb2df', 'micro_units', 10, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-18 16:23:20', '2026-12-18 16:23:20'),
(9, 9, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', 'a2bfd4ea28949644bfc9228e32765cbb52cd3c320c3e3a82e0683657a2e72ba4', 'micro_units', 10, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(9, 9, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'b651903167c0d08762481f2b5e596f851cc8bbf538bb7ac3405179a30992d74a', 'study_tools', 25, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(9, 9, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', 'efb46a4d36a557e489d0297900c199afb78df7355015d8f340a39e0cc9b74527', 'study_tools', 27, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(10, 10, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', '117c28f65f2a52db3274160d4996ad230bc847d7b0c27795b2ede229cf7a0cdc', 'micro_units', 9, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(10, 10, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', '39deb4cb6c3a71449d00cee6fe6255e77a6e1d1cca96a3825d4a2214246d4272', 'study_tools', 28, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(10, 10, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '603dbb52a15764c9c9f38369ea891f211bc68c630c7d8cbd99ebfb4287ade2c0', 'study_tools', 29, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(10, 10, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '7f95d4005dcc72f91210fed315ff55a82ff3ace5943dd9045b6206af0c2c909b', 'study_tools', 30, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(10, 10, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', 'ce6b51fa4e67fdfa19867cc3e44b3bc824858afafd40288b02b2b3cefc13b6f8', 'micro_units', 6, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 'ffcd2c7a6cac2b199c2451745738dced525705fb5f66298f8126df05b724c42c', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(13, 13, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '3b83d6b78cc5bdcc2f635640636da46f12455af98e42ef144314cf120f7d2f57', 'study_tools', 37, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(13, 13, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '5aca7c8a6376763220c78d2a950f73a136d6b5445ce8bba21080aa4ba1a2654f', 'study_tools', 38, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(13, 13, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'd85a02c63e753baed7d44cd502b3935602335abcb3bcfe516ec0a8c8599c8d10', 'study_tools', 36, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(13, 13, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', 'f538f78358c0e8feaa244430a5c8d798035ef530aa0ee47878060e4bfb8195d4', 'study_tools', 35, '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(21, 15, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '29ddbce9bc7624fa8afb4b603dbf804fc4262ff344861469854607784d36a66c', 'study_tools', 40, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(21, 15, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '486d0449d2d4aed1b1407d7ab9884a75e6fd04c842b059c94d15f5efd12eb93f', 'study_tools', 41, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(21, 15, 'f850f10e90e924611bf978875cca03c044021ce86d4834dc72ba1b56d110a0af', 'microlearning', '4ad1914d25752eaa3d65672b1f9b82ade39ea953bbc80739f606c7750d23b72b', 'micro_units', 11, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-19 18:22:57', '2026-12-19 18:22:57'),
(21, 15, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', '75ab8a79c3766c6095a66a3887c5c4dcdb5326114a643f12e00ef13d3bfedd6b', 'micro_units', 11, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(21, 15, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', 'f99e21fd247744bced8d2e836b3455404dccdcf82a86a9f4956dd139b1f3cc10', 'study_tools', 39, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 1, '2026-12-15 16:08:28', '2026-12-15 16:08:28'),
(22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'flashcards', '2818a64a4cf0f1c5790c0c10f7796b5f69a21861c5e54235d2a56fc56dc53867', 'study_tools', 44, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 2, '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(22, 16, 'f850f10e90e924611bf978875cca03c044021ce86d4834dc72ba1b56d110a0af', 'microlearning', '317b14542919598c4e4996cd34e6f05e26126597f632c9ad56e42a9dc400dae0', 'micro_units', 12, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 1, '2026-12-18 16:38:18', '2026-12-18 16:38:18'),
(22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'quiz', '348fe10ebfe518e7bd65c1fda95d1e7161ccd915706677380c3e398680e61b66', 'study_tools', 43, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 2, '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'summary', '95159dec1100e5c37cc3fe1739de3c71771c3246965e94749ba6563bb7ec638d', 'study_tools', 42, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 2, '2026-12-15 18:33:28', '2026-12-15 18:33:28'),
(22, 16, 'd9298a10d1b0735837dc4bd85dac641b0f3cef27a47e5d53a54f2f3f5b2fcffa', 'microlearning', 'd4799f73a8e4ab5ceb036361c3aba5ff69699883fd689e3f88bbb2d253019ba6', 'micro_units', 12, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '1c398ac878cb5f9e5cc1d69da49bd10dcbcf56be4569bf81282707b23ab85ce5', 2, '2026-12-15 18:33:28', '2026-12-15 18:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `original_filename` varchar(255) NOT NULL,
  `storage_path` varchar(500) NOT NULL,
  `file_type` varchar(20) NOT NULL,
  `file_mime` varchar(150) NOT NULL,
  `file_hash` char(64) NOT NULL,
  `extracted_content_hash` char(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `subject_id`, `lesson_id`, `original_filename`, `storage_path`, `file_type`, `file_mime`, `file_hash`, `extracted_content_hash`, `created_at`) VALUES
(1, 1, 1, 2, 'Chapter3_Natural_Law_Aquinas.pptx', 'C:\\xampp\\studimate-private-storage\\859265090ab6086f562b67c887c84c2dd8fe30246972b56e.pptx', 'pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', '008b95fe2f1e681618825955fd8e41cd1d2f3cbaeaa55a4995179de3869e9e3a', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', '2026-10-12 05:02:40'),
(2, 1, 1, 3, 'fil 2.pptx', 'C:\\xampp\\studimate-private-storage\\98893af2076e3d0f4040fb1b40652fd665a5e2ae7a948e47.pptx', 'pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', '3fa3df1dbb0029e057a3cdbd2e76a03e4b1fe5a0ef240bb5455539f45bb77f65', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', '2026-10-12 05:07:50'),
(3, 3, 3, 4, 'fil 2.pptx', 'C:\\xampp\\studimate-private-storage\\dbbd7044e48fa38e16502f8f5b796e1a0e7712def789022e.pptx', 'pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', '3fa3df1dbb0029e057a3cdbd2e76a03e4b1fe5a0ef240bb5455539f45bb77f65', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', '2026-10-17 07:19:43'),
(4, 1, 4, 5, 'Culture Industry Theory.pdf', 'C:\\xampp\\studimate-private-storage\\5629f53d4c20f970c0405d618becc9a7e94925832bc47cc1.pdf', 'pdf', 'application/pdf', 'f9ea46c0c449ed124da4b4750515f3cc62301066fba4108fd5484d4440c0fab8', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', '2026-10-17 16:42:20'),
(5, 7, 9, 9, 'Studimate_Sample_Lesson_Cybersecurity.pdf', 'C:\\xampp\\htdocs\\studimate-main\\uploads\\337d0a071dda39aaf44b51f76aeb9a8d3e820dfb0ad7f2ea.pdf', 'pdf', 'application/pdf', 'a619b4f0e827fb6d765fbba2a8677f3822df905affa6905585d934bce0868a3e', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', '2026-11-30 06:25:16'),
(6, 7, 10, 10, 'WEEK 11 - UNDERSTANDING ERP SYSTEM1.pdf', 'C:\\xampp\\htdocs\\studimate-main\\uploads\\a98280a652f5a67efdad58d561d14840abea5661e34ef875.pdf', 'pdf', 'application/pdf', 'daeef4dc0facdc37aeb913347b9ac747adf19d8bf8cccf38ae6c2f5efc33c1a8', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', '2026-11-30 08:10:18'),
(7, 8, 12, 11, 'WEEK 11 - UNDERSTANDING ERP SYSTEM1.pdf', 'C:\\xampp\\htdocs\\studimate-main\\uploads\\32eddf173661b9cc3597e726ad88c4e46787112b0a966964.pdf', 'pdf', 'application/pdf', 'daeef4dc0facdc37aeb913347b9ac747adf19d8bf8cccf38ae6c2f5efc33c1a8', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', '2026-11-30 16:36:47'),
(8, 7, 13, 13, 'sample_lesson_photosynthesis.pdf', 'C:\\xampp\\htdocs\\studimate-main\\uploads\\c357d71c0d1fe48ffa9007c3dbb042f39e2360d99d95a2c3.pdf', 'pdf', 'application/pdf', 'ff87a03db87672e996b3fc62794bd76b3b9047cabfe857b1816aee4932a04b91', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', '2026-12-06 11:36:40');

-- --------------------------------------------------------

--
-- Table structure for table `document_chunks`
--

CREATE TABLE `document_chunks` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `chunk_index` int(11) NOT NULL,
  `page_number` int(11) DEFAULT NULL,
  `slide_number` int(11) DEFAULT NULL,
  `is_novel` tinyint(1) NOT NULL DEFAULT 1,
  `knowledge_chunk_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document_chunks`
--

INSERT INTO `document_chunks` (`id`, `document_id`, `chunk_index`, `page_number`, `slide_number`, `is_novel`, `knowledge_chunk_id`) VALUES
(1, 1, 0, NULL, 1, 1, 2),
(2, 1, 1, NULL, 2, 1, 3),
(3, 1, 2, NULL, 3, 1, 4),
(4, 1, 3, NULL, 4, 1, 5),
(5, 1, 4, NULL, 5, 1, 6),
(6, 1, 5, NULL, 6, 1, 7),
(7, 1, 6, NULL, 7, 1, 8),
(8, 1, 7, NULL, 8, 1, 9),
(9, 1, 8, NULL, 9, 1, 10),
(10, 1, 9, NULL, 10, 1, 11),
(11, 1, 10, NULL, 11, 1, 12),
(12, 1, 11, NULL, 12, 1, 13),
(13, 1, 12, NULL, 13, 1, 14),
(14, 1, 13, NULL, 14, 1, 15),
(15, 1, 14, NULL, 15, 1, 16),
(16, 1, 15, NULL, 16, 1, 17),
(17, 2, 0, NULL, 1, 1, 18),
(18, 2, 1, NULL, 2, 1, 19),
(19, 2, 2, NULL, 3, 1, 20),
(20, 2, 3, NULL, 4, 1, 21),
(21, 2, 4, NULL, 5, 1, 22),
(22, 2, 5, NULL, 6, 1, 23),
(23, 2, 6, NULL, 7, 1, 24),
(24, 2, 7, NULL, 8, 1, 25),
(25, 2, 8, NULL, 9, 1, 26),
(26, 2, 9, NULL, 10, 1, 27),
(27, 2, 10, NULL, 11, 1, 28),
(28, 2, 11, NULL, 12, 1, 29),
(29, 2, 12, NULL, 13, 1, 30),
(30, 2, 13, NULL, 14, 1, 31),
(31, 2, 14, NULL, 15, 1, 32),
(32, 2, 15, NULL, 16, 1, 33),
(33, 2, 16, NULL, 17, 1, 34),
(34, 2, 17, NULL, 18, 1, 35),
(35, 2, 18, NULL, 19, 1, 36),
(36, 2, 19, NULL, 20, 1, 37),
(37, 2, 20, NULL, 21, 1, 38),
(38, 2, 21, NULL, 22, 1, 39),
(39, 2, 22, NULL, 23, 1, 40),
(40, 2, 23, NULL, 24, 1, 41),
(41, 2, 24, NULL, 25, 1, 42),
(42, 2, 25, NULL, 26, 1, 43),
(43, 2, 26, NULL, 27, 1, 44),
(44, 2, 27, NULL, 28, 1, 45),
(45, 2, 28, NULL, 29, 1, 46),
(46, 2, 29, NULL, 30, 1, 47),
(47, 2, 30, NULL, 31, 1, 48),
(48, 2, 31, NULL, 32, 1, 49),
(49, 2, 32, NULL, 33, 1, 50),
(50, 2, 33, NULL, 34, 1, 51),
(51, 2, 34, NULL, 35, 1, 52),
(52, 2, 35, NULL, 36, 1, 53),
(53, 2, 36, NULL, 37, 1, 54),
(54, 2, 37, NULL, 38, 1, 55),
(55, 2, 38, NULL, 39, 1, 56),
(56, 2, 39, NULL, 40, 1, 57),
(57, 3, 0, NULL, 1, 1, 58),
(58, 3, 1, NULL, 2, 1, 59),
(59, 3, 2, NULL, 3, 1, 60),
(60, 3, 3, NULL, 4, 1, 61),
(61, 3, 4, NULL, 5, 1, 62),
(62, 3, 5, NULL, 6, 1, 63),
(63, 3, 6, NULL, 7, 1, 64),
(64, 3, 7, NULL, 8, 1, 65),
(65, 3, 8, NULL, 9, 1, 66),
(66, 3, 9, NULL, 10, 1, 67),
(67, 3, 10, NULL, 11, 1, 68),
(68, 3, 11, NULL, 12, 1, 69),
(69, 3, 12, NULL, 13, 1, 70),
(70, 3, 13, NULL, 14, 1, 71),
(71, 3, 14, NULL, 15, 1, 72),
(72, 3, 15, NULL, 16, 1, 73),
(73, 3, 16, NULL, 17, 1, 74),
(74, 3, 17, NULL, 18, 1, 75),
(75, 3, 18, NULL, 19, 1, 76),
(76, 3, 19, NULL, 20, 1, 77),
(77, 3, 20, NULL, 21, 1, 78),
(78, 3, 21, NULL, 22, 1, 79),
(79, 3, 22, NULL, 23, 1, 80),
(80, 3, 23, NULL, 24, 1, 81),
(81, 3, 24, NULL, 25, 1, 82),
(82, 3, 25, NULL, 26, 1, 83),
(83, 3, 26, NULL, 27, 1, 84),
(84, 3, 27, NULL, 28, 1, 85),
(85, 3, 28, NULL, 29, 1, 86),
(86, 3, 29, NULL, 30, 1, 87),
(87, 3, 30, NULL, 31, 1, 88),
(88, 3, 31, NULL, 32, 1, 89),
(89, 3, 32, NULL, 33, 1, 90),
(90, 3, 33, NULL, 34, 1, 91),
(91, 3, 34, NULL, 35, 1, 92),
(92, 3, 35, NULL, 36, 1, 93),
(93, 3, 36, NULL, 37, 1, 94),
(94, 3, 37, NULL, 38, 1, 95),
(95, 3, 38, NULL, 39, 1, 96),
(96, 3, 39, NULL, 40, 1, 97),
(97, 4, 0, 1, NULL, 1, 98),
(98, 4, 1, 2, NULL, 1, 99),
(99, 4, 2, 3, NULL, 1, 100),
(100, 4, 3, 4, NULL, 1, 101),
(101, 4, 4, 5, NULL, 1, 102),
(102, 4, 5, 6, NULL, 1, 103),
(103, 4, 6, 7, NULL, 1, 104),
(104, 4, 7, 8, NULL, 1, 105),
(105, 4, 8, 9, NULL, 1, 106),
(106, 4, 9, 10, NULL, 1, 107),
(107, 4, 10, 11, NULL, 1, 108),
(108, 4, 11, 12, NULL, 1, 109),
(109, 4, 12, 13, NULL, 1, 110),
(110, 4, 13, 14, NULL, 1, 111),
(111, 4, 14, 15, NULL, 1, 112),
(112, 4, 15, 16, NULL, 1, 113),
(113, 4, 16, 17, NULL, 1, 114),
(114, 4, 17, 18, NULL, 1, 115),
(115, 4, 18, 19, NULL, 1, 116),
(116, 4, 19, 20, NULL, 1, 117),
(117, 4, 20, 21, NULL, 1, 118),
(118, 5, 0, 1, NULL, 1, 122),
(119, 6, 0, 1, NULL, 1, 123),
(120, 6, 1, 2, NULL, 1, 124),
(121, 6, 2, 3, NULL, 1, 125),
(122, 6, 3, 4, NULL, 1, 126),
(123, 6, 4, 5, NULL, 1, 127),
(124, 6, 5, 6, NULL, 1, 128),
(125, 6, 6, 7, NULL, 1, 129),
(126, 6, 7, 8, NULL, 1, 130),
(127, 6, 8, 9, NULL, 1, 131),
(128, 6, 9, 10, NULL, 1, 132),
(129, 6, 10, 11, NULL, 1, 133),
(130, 6, 11, 12, NULL, 1, 134),
(131, 6, 12, 13, NULL, 1, 135),
(132, 6, 13, 14, NULL, 1, 136),
(133, 6, 14, 15, NULL, 1, 137),
(134, 6, 15, 16, NULL, 1, 138),
(135, 6, 16, 18, NULL, 1, 139),
(136, 6, 17, 19, NULL, 1, 140),
(137, 6, 18, 20, NULL, 1, 141),
(138, 6, 19, 21, NULL, 1, 142),
(139, 6, 20, 22, NULL, 1, 143),
(140, 6, 21, 23, NULL, 1, 144),
(141, 6, 22, 24, NULL, 1, 145),
(142, 6, 23, 25, NULL, 1, 146),
(143, 6, 24, 26, NULL, 1, 147),
(144, 6, 25, 27, NULL, 1, 148),
(145, 6, 26, 28, NULL, 1, 149),
(146, 6, 27, 29, NULL, 1, 150),
(147, 6, 28, 30, NULL, 1, 151),
(148, 6, 29, 31, NULL, 1, 152),
(149, 6, 30, 32, NULL, 1, 153),
(150, 6, 31, 33, NULL, 1, 154),
(151, 6, 32, 34, NULL, 1, 155),
(152, 6, 33, 35, NULL, 1, 156),
(153, 6, 34, 36, NULL, 1, 157),
(154, 6, 35, 37, NULL, 1, 158),
(155, 6, 36, 38, NULL, 1, 159),
(156, 6, 37, 39, NULL, 1, 160),
(157, 6, 38, 40, NULL, 1, 161),
(158, 6, 39, 41, NULL, 1, 162),
(159, 7, 0, 1, NULL, 1, 163),
(160, 7, 1, 2, NULL, 1, 164),
(161, 7, 2, 3, NULL, 1, 165),
(162, 7, 3, 4, NULL, 1, 166),
(163, 7, 4, 5, NULL, 1, 167),
(164, 7, 5, 6, NULL, 1, 168),
(165, 7, 6, 7, NULL, 1, 169),
(166, 7, 7, 8, NULL, 1, 170),
(167, 7, 8, 9, NULL, 1, 171),
(168, 7, 9, 10, NULL, 1, 172),
(169, 7, 10, 11, NULL, 1, 173),
(170, 7, 11, 12, NULL, 1, 174),
(171, 7, 12, 13, NULL, 1, 175),
(172, 7, 13, 14, NULL, 1, 176),
(173, 7, 14, 15, NULL, 1, 177),
(174, 7, 15, 16, NULL, 1, 178),
(175, 7, 16, 18, NULL, 1, 179),
(176, 7, 17, 19, NULL, 1, 180),
(177, 7, 18, 20, NULL, 1, 181),
(178, 7, 19, 21, NULL, 1, 182),
(179, 7, 20, 22, NULL, 1, 183),
(180, 7, 21, 23, NULL, 1, 184),
(181, 7, 22, 24, NULL, 1, 185),
(182, 7, 23, 25, NULL, 1, 186),
(183, 7, 24, 26, NULL, 1, 187),
(184, 7, 25, 27, NULL, 1, 188),
(185, 7, 26, 28, NULL, 1, 189),
(186, 7, 27, 29, NULL, 1, 190),
(187, 7, 28, 30, NULL, 1, 191),
(188, 7, 29, 31, NULL, 1, 192),
(189, 7, 30, 32, NULL, 1, 193),
(190, 7, 31, 33, NULL, 1, 194),
(191, 7, 32, 34, NULL, 1, 195),
(192, 7, 33, 35, NULL, 1, 196),
(193, 7, 34, 36, NULL, 1, 197),
(194, 7, 35, 37, NULL, 1, 198),
(195, 7, 36, 38, NULL, 1, 199),
(196, 7, 37, 39, NULL, 1, 200),
(197, 7, 38, 40, NULL, 1, 201),
(198, 7, 39, 41, NULL, 1, 202),
(199, 8, 0, 1, NULL, 1, 203),
(200, 8, 1, 2, NULL, 1, 204),
(201, 8, 2, 3, NULL, 1, 205);

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `respondent_type` enum('student','expert') NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_scores`
--

CREATE TABLE `evaluation_scores` (
  `evaluation_id` int(11) NOT NULL,
  `item_key` varchar(10) NOT NULL,
  `characteristic` varchar(40) NOT NULL,
  `score` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `category` enum('bug','suggestion','complaint','content_issue','other') NOT NULL,
  `related_subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `status` enum('new','read','resolved') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `knowledge_chunks`
--

CREATE TABLE `knowledge_chunks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_hash` char(64) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `knowledge_chunks`
--

INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(1, 1, 'cdfc434763e799c95d618fa37e3bb52a340ebd3722455a0709ad84cbe1944d5c', 'ABOUT LAW', '2026-10-12 04:14:48'),
(2, 1, 'f6c76612acce91937c89abbcf5be707d7461d334d26c6885f5d916b67511f90a', 'Slide 1:\nETHICS · FOUNDATIONS OF MORAL VALUATION\nChapter Three\nNATURAL LAW\nThomas Aquinas · The Greek Heritage · The Essence and Varieties of Law\nBased on Summa Theologiae, I–II, Questions 90–94', '2026-10-12 05:02:40'),
(3, 1, '8f045baf0c9eab314138df2102474068e085b69fa804629abe63f48e643c009b', 'Slide 2:\nWhat You Will Learn in This Chapter\nChapter 3 · Natural Law\n2\nThree learning outcomes guide this chapter.\n01\nTrace the synthesis:\nhow Aquinas fused Christian faith with Greek philosophy into a rational ethics.\n02\nDistinguish four laws:\nEternal, Natural, Human, and Divine — and how each relates to the others.\n03\nApply the precepts:\nuse natural-law reasoning to judge concrete moral and legal issues.', '2026-10-12 05:02:40'),
(4, 1, 'a772abea6966c10d20e0ccdab9419e34ce90214ed8b28e74379755a822590e38', 'Slide 3:\nWhat Does “Natural” Actually Mean?\nChapter 3 · Natural Law\n3\nBefore Aquinas, we must clear up a word we use too loosely.\nEveryday appeals to “nature”\n•\n“It’s only natural”\n— used to excuse or accept behavior.\n•\n“That’s unnatural”\n— used to condemn it.\n•\nConfused meanings:\nraw instinct, animal behavior, cultural habit, or whatever feels spontaneous.\n•\nProblem:\nif “natural” just means “what happens,” it cannot tell us what is right.\nAquinas’s answer\n“Natural” does not mean “whatever occurs.” It means\nwhat fulfills the kind of being we are\n— rational creatures ordered toward a proper end. Morality follows from our nature, not against it.', '2026-10-12 05:02:40'),
(5, 1, 'a9c6f2004dfd14b872bec763bf33068b311104eb459a241a478d44cd4382d23d', 'Slide 4:\nThomas Aquinas: Faith Meets Reason\nChapter 3 · Natural Law\n4\n1225 – 1274\nDominican friar, theologian, and philosopher. Called the “Doctor of the Church.” His masterwork is the\nSumma Theologiae\n.\nHis core vision\n•\nWe are created by God\nand ordered to return to God.\n•\nEthics is not blind obedience\n— it follows from reason built into our nature.\n•\nHe synthesized\nChristian revelation with Greek philosophy, especially Plato and Aristotle.\n•\nBecause God designed human nature,\nacting morally means acting in accord with who we truly are.', '2026-10-12 05:02:40'),
(6, 1, '6ef8727f31260ad2914001b3eef4c9a15a657106eea97653fe6dee59bc465ad1', 'Slide 5:\nThe Greek Heritage I: Plato and the Good\nChapter 3 · Natural Law\n5\nFor Plato, all reality flows from and returns to the Good.\nPlato’s Republic:\nthe Form of the Good is the source of all truth and being.\nNeoplatonists:\nthe One flows into all reality.\nAquinas adapts it:\nGod is the Good itself — source and goal of every creature. Every being has a built-in purpose.\nThe Good\n(God)\nAll beings exist\nReflect God’s goodness\nStrive toward their end', '2026-10-12 05:02:40'),
(7, 1, '7ad84bc115bd7de400db5bbadf117fa7eff8a04c53a2c52d716ffd554d9c2f57', 'Slide 6:\nThe Greek Heritage II: Aristotle’s Four Causes\nChapter 3 · Natural Law\n6\nTo understand a thing fully, ask four questions about it.\nCause\nQuestion it answers\nExample: an acorn\nMaterial\nWhat is it made of?\nWoody tissue, water, nutrients\nFormal\nWhat is its nature or essence?\nThe structure of an oak seed\nEfficient\nWhat brought it about?\nThe parent oak tree\nFinal\nWhat is its end or purpose?\nTo grow into a mature oak\nPotency and Act:\nthings develop toward fulfilling their nature. For Aquinas, God is both the First Cause (source) and the Final Cause (goal) of all. Our final end is happiness, ultimately found in God.', '2026-10-12 05:02:40'),
(8, 1, '74565f856f1560a40efca3e1ba273ab2c4755c10f861ef0f75b7a3bd294a51fb', 'Slide 7:\nThe Synthesis: Creation Is Ordered\nChapter 3 · Natural Law\n7\nPlato’s Good + Aristotle’s purpose + Christian creation = a moral universe.\nGod creates\nout of love\nEach being has a\ndeterminate nature\nHumans are\nrational beings\nReturn\nto God\n•\nAll things are good by participation\nin God’s goodness.\n•\nOur uniqueness:\nwe reach fulfillment through knowing and loving God, freely and rationally.\n•\nDivine Providence\nguides all things toward their proper end — including us.', '2026-10-12 05:02:40'),
(9, 1, '0d75e1937a0515ecbb53807862046ba7243ae54284b7dd4a6b7eb1a264a72ea6', 'Slide 8:\nThe Essence of Law: Four Marks\nChapter 3 · Natural Law\n8\n“An ordinance of reason for the common good, made by authority, and promulgated.”\n1\nOrdinance of reason.\nLaw is rational, not the arbitrary will of the powerful.\n2\nFor the common good.\nIt serves the flourishing of the whole community, not private interest.\n3\nMade by legitimate authority.\nOnly those charged with care of the community may make law.\n4\nPromulgated.\nIt must be made known; a secret rule cannot bind anyone.', '2026-10-12 05:02:40'),
(10, 1, '5349e0d933514a869b7ee16b42663726c5fa7cc24362686b415052a8a0abc20a', 'Slide 9:\nFour Kinds of Law, in Order\nChapter 3 · Natural Law\n9\nAll law shares the same essence; they differ in source and scope.\nType of Law\nSource\nScope and Character\nEternal Law\nGod’s divine wisdom\nGoverns all creation; fully known only to God\nNatural Law\nRational participation in Eternal Law\nUniversal; accessible to all through reason\nHuman Law\nLegitimate human authority\nSpecific rules for a community; must be just\nDivine Law\nGod’s revelation in Scripture\nGuides us to our supernatural end; complements reason', '2026-10-12 05:02:40'),
(11, 1, 'bdc3f23fd6c2dba443cad1977bc5c748a6a93dedc6a3deccaa24ad14697aaf27', 'Slide 10:\nEternal Law: God’s Plan for All Things\nChapter 3 · Natural Law\n10\n•\nThe divine wisdom\nordering all reality toward its end.\n•\nFully known only to God.\n•\nEvery being follows it\n— stones by gravity, animals by instinct.\n•\nHuman beings are unique:\nwe understand and freely choose our path, rather than being pushed by nature alone.\n•\nThat rational, free participation\nis the door to Natural Law.\nDivine\nWisdom', '2026-10-12 05:02:40'),
(12, 1, 'c31bbf1dee5e2d4a8c0962c402f5d92627f8d7e95f2ad2a91522fa1e2d8e8cac', 'Slide 11:\nNatural Law: Written in Our Nature\nChapter 3 · Natural Law\n11\n“Participation in eternal law by rational creatures.” Universal — no faith required.\n1 · Preserve Life\nTo exist and protect oneself. Shared by all substances.\n2 · Reproduce & Nurture\nTo have and raise children. Shared with the animals.\n3 · Truth & Community\nTo know truth, especially about God, and live in society. Uniquely human.\nReason governs all:\nlower inclinations never simply “rule.” Reason orders them toward the human good.', '2026-10-12 05:02:40'),
(13, 1, '36e7a8ff347b2d32264de7a83bd628644a97a9edef4d1518ee11ee4987c62625', 'Slide 12:\nApplying the Precepts\nChapter 3 · Natural Law\n12\nFrom general principle to concrete judgment.\nPrecept\nActs that support it\nActs that violate it\nPreserve life\nHealth care, self-defense, aid to the vulnerable\nMurder, suicide, reckless harm\nReproduce & nurture\nFamily life, care and education of children\nActs that deliberately frustrate or reject this good\nSeek truth & community\nEducation, honesty, justice, friendship, citizenship\nDeception, fraud, isolation, contempt for others', '2026-10-12 05:02:40'),
(14, 1, 'bf47a04ee13aeb1e07529f18e1ec97d8f92ea25388e9f43fe8ff6cf069bfce7d', 'Slide 13:\nHuman Law: Rules for a Concrete Community\nChapter 3 · Natural Law\n13\n•\nDerives from Natural Law\n— it makes general principles concrete.\n•\nExamples:\ntraffic rules, property laws, contract standards, criminal codes.\n•\nPurpose:\nmaintain order and enable shared flourishing.\n•\nValid only if just:\naligned with the common good and with Natural Law.\n•\n“An unjust law is no law at all”\n— it binds in conscience only to avoid greater scandal.\nTest of a true law\nDoes it serve the common good?\nDoes it come from legitimate authority?\nDoes it exceed that authority’s power?\nIs it promulgated and knowable?', '2026-10-12 05:02:40'),
(15, 1, 'f0582dc331f2736b838fec7a1cab2656d34c3e7a7c574314943b5d9aa61ac2dc', 'Slide 14:\nDivine Law: Our Supernatural End\nChapter 3 · Natural Law\n14\nGiven through revelation — beyond what reason alone can reach.\nWhat it adds\n•\nGuides us to eternal happiness\nwith God — our final, supernatural goal.\n•\nExamples:\nthe Ten Commandments, the teachings of Christ.\n•\nRequires faith and revelation,\nnot reason alone.\nHow it relates to Natural Law\n•\nComplements, never contradicts,\nNatural Law.\n•\nNatural law:\naccessible to all people, all times.\n•\nDivine law:\nlifts reason higher, toward union with God.', '2026-10-12 05:02:40'),
(16, 1, '6f5fd52317c333d2bf1342f5508ac35e1bad8f526b04990eace6289d373e1599', 'Slide 15:\nWhy Natural Law Matters Today\nChapter 3 · Natural Law\n15\nA universal foundation.\nShared human nature means shared moral standards across cultures.\nAn objective basis.\nMorality is not just preference, culture, or power.\nA critique of injustice.\nEven a government’s laws can be judged against what is truly human.\nA bridge for dialogue.\nBelievers and non-believers can reason together.\nKey takeaways\n•\nAquinas fuses\nGreek philosophy and Christian faith into a rational ethics.\n•\nFour levels of law:\nEternal → Natural → Human; Divine complements.\n•\nNatural Law =\nuniversal principles known through reason.\n•\nThree core inclinations:\nlife, reproduction, truth & community.\n•\nUnjust human laws\nlack moral authority.', '2026-10-12 05:02:40'),
(17, 1, 'bf2cbd5b063de369109d8e6d3309e0a361991ed3b42487868bd2da021aa82ee2', 'Slide 16:\nDiscussion Questions\n1.\nCan “natural” be defined without reference to God? Why or why not?\n2.\nGive one human law that supports Natural Law — and one that contradicts it.\n3.\nIs preserving life always the highest priority? Explain your reasoning.\n4.\nHow does “reason rules the inclinations” apply to a personal choice you face?\n5.\nCan Natural Law resolve moral disagreements between cultures? How?\nThank you. Next: Chapter 4 — Deontology.\nReference: Summa Theologiae, I–II, Questions 90–94 · Ethics: Foundations of Moral Valuation', '2026-10-12 05:02:40'),
(18, 1, 'cb593cbe2100f21aa5c5105db31303f163c94262bf1186acbb69de48ea576920', 'Slide 1:\nPAGPAPAHAYAG SA TEKNIKAL-PROPESYONAL NA LARANG\nPANGKAT LIMA', '2026-10-12 05:07:50'),
(19, 1, '51582a5eac1e1d018fe415b4260328192633f4c5a9865ac7852a332c8e6957b3', 'Slide 2:\nLearning Competencies\n1.\nNaipaliliwanag\nang\nmga\nelemento\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n2.\nNasusuri\nang\nmga\nsalik\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n.', '2026-10-12 05:07:50'),
(20, 1, 'b2e3c09707b89d10c98367db1ed92a78740506327f23f725d00cb31d3028cf9a', 'Slide 3:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n1.\nKalinawan\nKahulugan\n:\nAng\nkalinawan\nay\nnangangahulugang\nang\nmensahe\nay\nmadaling\nmaintindihan\nng target\nna\nmambabasa\no\ntagapakinig\n.\nKahalagahan\n:\n•\nNaiiwasan\nang\nkalituhan\nat\nmaling\ninterpretasyon\n.\n•Mas\nmadaling\nnauunawaan\nang\nimpormasyon\n.', '2026-10-12 05:07:50'),
(21, 1, 'e29385cf869b3162cb02a841be6f35c78c3911743477d4cd295d88797c47f837', 'Slide 4:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Gumamit ng simpleng salita.\n•Iwasan ang malabo o hindi direktang pahayag.\n•Gumamit ng konkretong halimbawa.\nHalimbawa:\nSa halip na “Ipasa mo agad,” sabihin ang “Ipasa ang report bago mag-3:00 PM.”', '2026-10-12 05:07:50'),
(22, 1, 'dbbb7fbb73f146a34d6b672f26fb870e0e7a4c58720e2519ce184bcac6126651', 'Slide 5:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n2. Organisasyon\nKahulugan:\nAng organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\nKahalagahan:\n•Mas madaling nasusundan ang mensahe.\n•Nagiging maayos ang daloy ng mga ideya.', '2026-10-12 05:07:50'),
(23, 1, '10479a4c6daf6f126e77054292fca230d6bf57f715dc64ef512acc3d7b039ee1', 'Slide 6:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod.\n•Gumamit ng malinaw na simula, katawan, at konklusyon.\nHalimbawa:\nSa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.', '2026-10-12 05:07:50'),
(24, 1, 'db2bb1aaf920edf028eaebe623d5afce7100993ab3363fd416e64455eec1dd25', 'Slide 7:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n3. Tiwala sa Sarili\nKahulugan:\nAng tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nKahalagahan:\n•Nagiging mas kapani-paniwala ang tagapagsalita.\n•Nakakatulong upang maipahayag nang maayos ang kaalaman.', '2026-10-12 05:07:50'),
(25, 1, '78d1044ce8e2cae929f07b368b1b8a78fa236cde37d973a3a57ccff725183d87', 'Slide 8:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Magkaroon ng sapat na kaalaman sa paksa.\n•Maghanda bago magsalita.\n•Magsanay sa pagpapahayag.\nHalimbawa:\nSa job interview, kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.', '2026-10-12 05:07:50'),
(26, 1, '9b77cea58efd486fab66c63b53528a4b6db141feb84672511f6c59233adf7ab0', 'Slide 9:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n4. Target Awdyens\nKahulugan:\nAng target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\nKahalagahan:\n•Nagiging mas angkop ang paraan ng pagpapahayag.\n•Mas madaling nauunawaan ng awdyens ang mensahe.', '2026-10-12 05:07:50'),
(27, 1, '561f2cd29cf3378b045ad2e5f3e67c0ae513448a7864da5d1b0f45337e335341', 'Slide 10:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Alamin kung sino ang iyong awdyens.\n•Iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman.\nHalimbawa:\nSa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.', '2026-10-12 05:07:50'),
(28, 1, 'e9d313fc273e96fafc11caffd984e0153281f6fdbecd24545ba7e01127d940cf', 'Slide 11:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n5. Teknikal na Katumpakan\nKahulugan:\nAng teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\nKahalagahan:\n•Pinapanatili ang kredibilidad ng tagapagsalita.\n•Naiiwasan ang maling impormasyon.\n•Nagiging mapagkakatiwalaan ang presentasyon.', '2026-10-12 05:07:50'),
(29, 1, '5b84b0af49aad20d788046024de899fe882ab266f460611ac972f18c1a8ef42e', 'Slide 12:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Suriin ang mga datos at impormasyon bago gamitin.\n•Gumamit ng tamang terminolohiya.\n•Tiyaking walang maling detalye.\nHalimbawa:\nSa isang business proposal, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.', '2026-10-12 05:07:50'),
(30, 1, '4d3a2219f96e430262634ab88cfa1d6a55edb5e9248fb99fbab873b58de1fc50', 'Slide 13:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMga Salik\nsa\nPagpapahayag\nsa\nTeknikal-Propesyonal\nna\nLarang\nKabilang\nsa\nmga\nsitwasyong\nnangangailangan\nng\nepektibong\nteknikal-propesyonal\nna\npagpapahayag\nang:\n•Elevator Pitch\n•\nPagpapakilala\nng\nSarili\nsa\nPanayam\n•\nPagsasalitang\nPampubliko\n•\nNegosasyon\n•\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\n•\nWastong\nFeedback\n•\nKonstruktibong\nKritika\n•\nPresentasyon\nng\nProdukto\no Proposal\n•Call to Action', '2026-10-12 05:07:50'),
(31, 1, 'a6ccc01fe7a55bd6539094769b65a18a5de8f8a3e34ed236883898675f569385', 'Slide 14:\nMGA SALIK SA PAGPAPAHAYAG\n.\nElevator Pitch\nKahulugan\n:\nAng elevator pitch ay\nisang\nmaikling\npagpapakilala\nng\nsarili\n,\nprodukto\n,\nserbisyo\n, o\nideya\nna\nnaglalayong\nmakuha\nagad\nang\natensyon\nng\nkausap\n.\nMahahalagang\nBahagi\n:\n•Hook –\nnakakakuha\nng\natensyon\n.\n•\nPagpapakilala\n–\nipinapakilala\nang\nsarili\no\nideya\n.', '2026-10-12 05:07:50'),
(32, 1, 'c4b026245924d6bc1ecc38242a9a621fa0312a8be2c33e4ef8140115393618ce', 'Slide 15:\nMGA SALIK SA PAGPAPAHAYAG\n.\n•Mensahe – ipinapaliwanag ang mahalagang punto.\n•Call to Action – nagsasabi kung ano ang susunod na hakbang.\nHalimbawa:\nIsang estudyante ang maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.', '2026-10-12 05:07:50'),
(33, 1, '9e6be426ada0ef43984aed709bb78c7efadc979d0f44b6e2b79a2c8b647b4912', 'Slide 16:\nMGA SALIK SA PAGPAPAHAYAG\n.\nPagpapakilala ng Sarili sa Panayam\nKahulugan:\nIto ay propesyonal na pagpapakilala ng aplikante sa isang job interview.\nMaaaring banggitin:\n•Pangalan\n•Edukasyon\n•Kasanayan\n•Karanasan\n•Motibasyon', '2026-10-12 05:07:50'),
(34, 1, 'a4c966a8c20f5d372821d58f19fad83ce4d3625ec04e9ff2e2c780d245d7f2a6', 'Slide 17:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMahalaga:\nAng mga impormasyong ibabahagi ay dapat may kaugnayan sa posisyong inaaplayan.\nHalimbawa:\nIpinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.', '2026-10-12 05:07:50'),
(35, 1, 'f4d45cb6f02217a6149c36de3354edd04ffd4c6a5c4dcd87ecfa5f803043dbcb', 'Slide 18:\nPAGSASALITANG PAMPUBLIKO\n.\nPagsasalitang Pampubliko\nKahulugan:\nIto ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\nKabilang dito ang:\n•Talumpati\n•Presentasyon\n•Pormal na talakayan\n•Para maging epektibo:', '2026-10-12 05:07:50'),
(36, 1, 'e7619ad1213e6831cab091787de9b7db493d8452557eb83fa12996d84ef186c4', 'Slide 19:\nPAGSASALITANG PAMPUBLIKO\n.\n•Malinaw ang mensahe.\n•Maayos ang organisasyon.\n•Kumpiyansa ang tagapagsalita.\n•Angkop sa target awdyens.\n•Tama ang impormasyon.\nHalimbawa:\nPagbibigay ng teknikal na presentasyon tungkol sa isang produkto o proposal.', '2026-10-12 05:07:50'),
(37, 1, 'a0f38c42c35ee571ee252a57d6cd095142c73fb30bf928f6cc836cda60120147', 'Slide 20:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig', '2026-10-12 05:07:50'),
(38, 1, 'e8611ff9401465bb0d8c8d6cf7f0c8f878f5168e854b82854880d2f27c22bf0e', 'Slide 21:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig', '2026-10-12 05:07:50'),
(39, 1, 'c36b8ffcf48c72d3805be1e9788e4718b48cf541eff71d887c6ceae37169317a', 'Slide 22:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nPakikipag-usap\nng\nisang\nnegosyo\nsa\nsupplier\ntungkol\nsa\npresyo\n,\ndami\n, at\nkondisyon\nng\nprodukto\n.', '2026-10-12 05:07:50'),
(40, 1, '66602e405665f354a1ad1a5a29549508fec8a38f46a082174884d7c23e3a5ee6', 'Slide 23:\nPAGSASALITANG PAMPUBLIKO\n.\nEpektibong\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\nKahulugan\n:\nIto ay\nmaayos\nat\npropesyonal\nna\npagpapalitan\nng\nimpormasyon\nsa\nloob\nng workplace.\nMahalaga\nang:\n•\nMalinaw\nna\npagpaparating\nng\nmensahe\n•\nAktibong\npakikinig\n•\nSensitibidad\nsa\npangangailangan\nng\nkausap\n•\nMagalang\nat\npropesyonal\nna\npakikitungo', '2026-10-12 05:07:50'),
(41, 1, '5aff7eabb5966966fc018c459becbb82065441fdee1e86ed61de09730432ae59', 'Slide 24:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nMaayos\nna\nipinapaliwanag\nng\nempleyado\nsa\nkliyente\nang\nproseso\nng\nisang\nserbisyo\nat\nsinasagot\nang\nkaniyang\nmga\nkatanungan\n.', '2026-10-12 05:07:50');
INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(42, 1, '2eeba9bd3945b2b2bfd3f73e707911754e7546d8899dd6afc1819768304c9af6', 'Slide 25:\nPAGSASALITANG PAMPUBLIKO\n.\nWastong\nFeedback Gamit ang SBI Framework\nKahulugan\n:\nAng feedback ay\npagbibigay\nng\nkomento\no\nobserbasyon\nupang\nmatulungan\nang\nisang\ntao\nna\nmapabuti\nang\nkaniyang\ngawain\no\npagganap\n.\nSBI Framework\n•S – Situation\nTukuyin\nang\neksaktong\nsitwasyon\no\nokasyon\n.\n•B – Behavior\nIlarawan\nang\ntiyak\nna\nkilos\nna\nnapansin\n.\n•I – Impact\nIpaliwanag\nang\nnaging\nepekto\nng kilos\nsa\ntrabaho\no\ngrupo\n.', '2026-10-12 05:07:50'),
(43, 1, 'efe4b20d6f690a4b96d980b4d4c7537727b8cff5e65505d59cdceeac22a1192c', 'Slide 26:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nSa\nhalip\nna\nsabihing\n“Hindi ka\nmaayos\nmagtrabaho\n,”\ntukuyin\nkung\nanong\nkilos ang\nkailangang\nbaguhin\nat\nipaliwanag\nkung\nano\nang\nnaging\nepekto\nnito\n.', '2026-10-12 05:07:50'),
(44, 1, '9af2303feac4967fa05155b6aa34199bf587f4a64f431227983d8b65426d9123', 'Slide 27:\nPAGSASALITANG PAMPUBLIKO\n.\nKonstruktibong Kritik\nKahulugan:\nIto ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\nDapat itong:\n•Tiyak\n•Napapanahon\n•Nakatuon sa kilos o resulta\n•May mungkahing makatutulong', '2026-10-12 05:07:50'),
(45, 1, '54ab0adfb7b61c8c42b76f7cc2c30710d06c3bfdf86ab81b1933252a4187290f', 'Slide 28:\nPAGSASALITANG PAMPUBLIKO\n.\nDapat iwasan:\nAng personal na pag-atake o pagpuna sa pagkatao ng isang tao.\nHalimbawa:\nSa halip na sabihing “Pangit ang presentation mo,” maaaring sabihin kung anong bahagi ang kailangang ayusin at magbigay ng mungkahi kung paano ito mapapabuti.', '2026-10-12 05:07:50'),
(46, 1, 'b584f1c1879526e85f55b133b5a47ad4e2b7d183781a60f63f91999a2e5a64e1', 'Slide 29:\nPAGSASALITANG PAMPUBLIKO\n.\nPresentasyon ng Produkto o Proposal\nLayunin:\nMaipaliwanag ang produkto o proposal nang malinaw at kapani-paniwala sa target na awdyens.\nDapat taglayin ang:\n•Malinaw na mensahe\n•Maayos na organisasyon\n•Kumpiyansa\n•Pag-unawa sa awdyens\n•Teknikal na katumpakan', '2026-10-12 05:07:50'),
(47, 1, 'f4e5fed9bcadfda2c1d15b59575d6e836565821b3820a556c4c5c80d857023f6', 'Slide 30:\nPAGSASALITANG PAMPUBLIKO\n.\nEstruktura:\nSimula → Katawan → Konklusyon\nHalimbawa:\nSa product presentation, ipakilala muna ang produkto, ipaliwanag ang mga katangian at benepisyo nito, at pagkatapos ay magbigay ng konklusyon o call to action.', '2026-10-12 05:07:50'),
(48, 1, '4814b0218ff10f1681cd40c76c320526ec11f88702fc22044685acaccdcc21c3', 'Slide 31:\nPAGSASALITANG PAMPUBLIKO\n.\nCall to Action\nKahulugan:\nAng call to action ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\nDapat itong:\n•Tiyak\n•Angkop sa sitwasyon', '2026-10-12 05:07:50'),
(49, 1, 'cf4db3b14da79ab0ed6241cfd86e14c5738c28c0d9f4ab8a537a2d819e2e5f56', 'Slide 32:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa:\nSa isang product presentation, maaaring hikayatin ang awdyens na subukan ang produkto, bumili, o makipag-ugnayan para sa karagdagang impormasyon.', '2026-10-12 05:07:50'),
(50, 1, '358af0b52ee54f9ddd059b3ee8c858ede4a68b75c207485c4616223f7bc83c82', 'Slide 33:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng mga Elemento at Salik\nSa Job Interview:\nGinagamit ang kalinawan, tiwala sa sarili, at target awdyens sa pagpapakilala ng sarili.\nSa Public Speaking:\nMahalaga ang organisasyon, kalinawan, at teknikal na katumpakan.', '2026-10-12 05:07:50'),
(51, 1, '2bf39bbc976059158dc329bf85cbe37e2939238c4fcd2455b6f30d2027f17d78', 'Slide 34:\nPAGSASALITANG PAMPUBLIKO\n.\nSa Negosasyon:\nKailangan ang kalinawan, aktibong pakikinig, at pag-unawa sa kabilang panig.\nSa Product Presentation:\nPinagsasama ang limang elemento upang maging malinaw at kapani-paniwala ang presentasyon.', '2026-10-12 05:07:50'),
(52, 1, '67d7bca8cc18b2c90e64bcbaeebe7296074b2d19d5f5c5b160ad4545e4ff428e', 'Slide 35:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng Lahat ng Elemento\nSa isang propesyonal na sitwasyon, maaaring gamitin nang sabay-sabay ang limang elemento:\n•Kalinawan — madaling maintindihan ang mensahe.\n•Organisasyon — maayos ang daloy ng impormasyon.\n•Tiwala sa Sarili — kumpiyansa sa pagpapahayag.', '2026-10-12 05:07:50'),
(53, 1, '82072daece537f3684a4b2fe13a2fb5010d8fb5b92e6e37631926d729fb91223', 'Slide 36:\nPAGSASALITANG PAMPUBLIKO\n.\n•Target Awdyens — angkop sa tagapakinig.\n•Teknikal na Katumpakan — tama at maaasahan ang impormasyon.\nHalimbawa:\nSa isang proposal presentation, kailangang malinaw ang mensahe, maayos ang pagkakasunod-sunod ng ideya, kumpiyansa ang presenter, angkop sa awdyens, at tama ang mga datos.', '2026-10-12 05:07:50'),
(54, 1, 'dca6bd0a87b28b98a5c1188e3124b1b8276f90993eea65ad820c5acd336c4a15', 'Slide 37:\nBUOD\n.\nAng\nepektibong\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\nay\nnakasalalay\nsa\nlimang\npangunahing\nelemento\n:\nKalinawan\n•\nOrganisasyon\n•\nTiwala\nsa\nSarili\n• Target\nAwdyens\n•\nTeknikal\nna\nKatumpakan', '2026-10-12 05:07:50'),
(55, 1, 'e71ad42f7d98cca9d02ff56ee51fd6b15478846d374a399f74b23cb4374b38c7', 'Slide 38:\nBUOD\n.\nTandaan na ginagamit ang mga ito sa iba\'t ibang sitwasyon tulad ng:\nElevator Pitch\n• Job Interview\n• Public Speaking\n• Negosasyon\n• Pakikipag-usap\n• Feedback\n• Kritika\n• Proposal Presentation\n• Call to Action', '2026-10-12 05:07:50'),
(56, 1, 'e0335a21fb25b8f5dbad440846128bba728e4d696940b6fe15ec4f77159a37d9', 'Slide 39:\nBUOD\n.\nAng\nisang\nmahusay\nna\npropesyonal\nna\ntagapagsalita\nay\ndapat\nmalinaw\n,\norganisado\n,\nkumpiyansa\n,\nangkop\nsa\nawdyens\n, at\ntama\nang\nimpormasyong\nipinapahayag\n.', '2026-10-12 05:07:50'),
(57, 1, '16f2d86fc6396b0f42f2f0d52cb6e640c7427ca3447ac5088dcddf8fa5f52e99', 'Slide 40:\nThank you', '2026-10-12 05:07:50'),
(58, 3, 'cb593cbe2100f21aa5c5105db31303f163c94262bf1186acbb69de48ea576920', 'Slide 1:\nPAGPAPAHAYAG SA TEKNIKAL-PROPESYONAL NA LARANG\nPANGKAT LIMA', '2026-10-17 07:19:43'),
(59, 3, '51582a5eac1e1d018fe415b4260328192633f4c5a9865ac7852a332c8e6957b3', 'Slide 2:\nLearning Competencies\n1.\nNaipaliliwanag\nang\nmga\nelemento\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n2.\nNasusuri\nang\nmga\nsalik\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n.', '2026-10-17 07:19:43'),
(60, 3, 'b2e3c09707b89d10c98367db1ed92a78740506327f23f725d00cb31d3028cf9a', 'Slide 3:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n1.\nKalinawan\nKahulugan\n:\nAng\nkalinawan\nay\nnangangahulugang\nang\nmensahe\nay\nmadaling\nmaintindihan\nng target\nna\nmambabasa\no\ntagapakinig\n.\nKahalagahan\n:\n•\nNaiiwasan\nang\nkalituhan\nat\nmaling\ninterpretasyon\n.\n•Mas\nmadaling\nnauunawaan\nang\nimpormasyon\n.', '2026-10-17 07:19:43'),
(61, 3, 'e29385cf869b3162cb02a841be6f35c78c3911743477d4cd295d88797c47f837', 'Slide 4:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Gumamit ng simpleng salita.\n•Iwasan ang malabo o hindi direktang pahayag.\n•Gumamit ng konkretong halimbawa.\nHalimbawa:\nSa halip na “Ipasa mo agad,” sabihin ang “Ipasa ang report bago mag-3:00 PM.”', '2026-10-17 07:19:43'),
(62, 3, 'dbbb7fbb73f146a34d6b672f26fb870e0e7a4c58720e2519ce184bcac6126651', 'Slide 5:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n2. Organisasyon\nKahulugan:\nAng organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\nKahalagahan:\n•Mas madaling nasusundan ang mensahe.\n•Nagiging maayos ang daloy ng mga ideya.', '2026-10-17 07:19:43'),
(63, 3, '10479a4c6daf6f126e77054292fca230d6bf57f715dc64ef512acc3d7b039ee1', 'Slide 6:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod.\n•Gumamit ng malinaw na simula, katawan, at konklusyon.\nHalimbawa:\nSa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.', '2026-10-17 07:19:43'),
(64, 3, 'db2bb1aaf920edf028eaebe623d5afce7100993ab3363fd416e64455eec1dd25', 'Slide 7:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n3. Tiwala sa Sarili\nKahulugan:\nAng tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nKahalagahan:\n•Nagiging mas kapani-paniwala ang tagapagsalita.\n•Nakakatulong upang maipahayag nang maayos ang kaalaman.', '2026-10-17 07:19:43'),
(65, 3, '78d1044ce8e2cae929f07b368b1b8a78fa236cde37d973a3a57ccff725183d87', 'Slide 8:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Magkaroon ng sapat na kaalaman sa paksa.\n•Maghanda bago magsalita.\n•Magsanay sa pagpapahayag.\nHalimbawa:\nSa job interview, kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.', '2026-10-17 07:19:43'),
(66, 3, '9b77cea58efd486fab66c63b53528a4b6db141feb84672511f6c59233adf7ab0', 'Slide 9:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n4. Target Awdyens\nKahulugan:\nAng target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\nKahalagahan:\n•Nagiging mas angkop ang paraan ng pagpapahayag.\n•Mas madaling nauunawaan ng awdyens ang mensahe.', '2026-10-17 07:19:43'),
(67, 3, '561f2cd29cf3378b045ad2e5f3e67c0ae513448a7864da5d1b0f45337e335341', 'Slide 10:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Alamin kung sino ang iyong awdyens.\n•Iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman.\nHalimbawa:\nSa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.', '2026-10-17 07:19:43'),
(68, 3, 'e9d313fc273e96fafc11caffd984e0153281f6fdbecd24545ba7e01127d940cf', 'Slide 11:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n5. Teknikal na Katumpakan\nKahulugan:\nAng teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\nKahalagahan:\n•Pinapanatili ang kredibilidad ng tagapagsalita.\n•Naiiwasan ang maling impormasyon.\n•Nagiging mapagkakatiwalaan ang presentasyon.', '2026-10-17 07:19:43'),
(69, 3, '5b84b0af49aad20d788046024de899fe882ab266f460611ac972f18c1a8ef42e', 'Slide 12:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Suriin ang mga datos at impormasyon bago gamitin.\n•Gumamit ng tamang terminolohiya.\n•Tiyaking walang maling detalye.\nHalimbawa:\nSa isang business proposal, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.', '2026-10-17 07:19:43'),
(70, 3, '4d3a2219f96e430262634ab88cfa1d6a55edb5e9248fb99fbab873b58de1fc50', 'Slide 13:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMga Salik\nsa\nPagpapahayag\nsa\nTeknikal-Propesyonal\nna\nLarang\nKabilang\nsa\nmga\nsitwasyong\nnangangailangan\nng\nepektibong\nteknikal-propesyonal\nna\npagpapahayag\nang:\n•Elevator Pitch\n•\nPagpapakilala\nng\nSarili\nsa\nPanayam\n•\nPagsasalitang\nPampubliko\n•\nNegosasyon\n•\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\n•\nWastong\nFeedback\n•\nKonstruktibong\nKritika\n•\nPresentasyon\nng\nProdukto\no Proposal\n•Call to Action', '2026-10-17 07:19:43'),
(71, 3, 'a6ccc01fe7a55bd6539094769b65a18a5de8f8a3e34ed236883898675f569385', 'Slide 14:\nMGA SALIK SA PAGPAPAHAYAG\n.\nElevator Pitch\nKahulugan\n:\nAng elevator pitch ay\nisang\nmaikling\npagpapakilala\nng\nsarili\n,\nprodukto\n,\nserbisyo\n, o\nideya\nna\nnaglalayong\nmakuha\nagad\nang\natensyon\nng\nkausap\n.\nMahahalagang\nBahagi\n:\n•Hook –\nnakakakuha\nng\natensyon\n.\n•\nPagpapakilala\n–\nipinapakilala\nang\nsarili\no\nideya\n.', '2026-10-17 07:19:43'),
(72, 3, 'c4b026245924d6bc1ecc38242a9a621fa0312a8be2c33e4ef8140115393618ce', 'Slide 15:\nMGA SALIK SA PAGPAPAHAYAG\n.\n•Mensahe – ipinapaliwanag ang mahalagang punto.\n•Call to Action – nagsasabi kung ano ang susunod na hakbang.\nHalimbawa:\nIsang estudyante ang maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.', '2026-10-17 07:19:43'),
(73, 3, '9e6be426ada0ef43984aed709bb78c7efadc979d0f44b6e2b79a2c8b647b4912', 'Slide 16:\nMGA SALIK SA PAGPAPAHAYAG\n.\nPagpapakilala ng Sarili sa Panayam\nKahulugan:\nIto ay propesyonal na pagpapakilala ng aplikante sa isang job interview.\nMaaaring banggitin:\n•Pangalan\n•Edukasyon\n•Kasanayan\n•Karanasan\n•Motibasyon', '2026-10-17 07:19:43'),
(74, 3, 'a4c966a8c20f5d372821d58f19fad83ce4d3625ec04e9ff2e2c780d245d7f2a6', 'Slide 17:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMahalaga:\nAng mga impormasyong ibabahagi ay dapat may kaugnayan sa posisyong inaaplayan.\nHalimbawa:\nIpinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.', '2026-10-17 07:19:43'),
(75, 3, 'f4d45cb6f02217a6149c36de3354edd04ffd4c6a5c4dcd87ecfa5f803043dbcb', 'Slide 18:\nPAGSASALITANG PAMPUBLIKO\n.\nPagsasalitang Pampubliko\nKahulugan:\nIto ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\nKabilang dito ang:\n•Talumpati\n•Presentasyon\n•Pormal na talakayan\n•Para maging epektibo:', '2026-10-17 07:19:43'),
(76, 3, 'e7619ad1213e6831cab091787de9b7db493d8452557eb83fa12996d84ef186c4', 'Slide 19:\nPAGSASALITANG PAMPUBLIKO\n.\n•Malinaw ang mensahe.\n•Maayos ang organisasyon.\n•Kumpiyansa ang tagapagsalita.\n•Angkop sa target awdyens.\n•Tama ang impormasyon.\nHalimbawa:\nPagbibigay ng teknikal na presentasyon tungkol sa isang produkto o proposal.', '2026-10-17 07:19:43'),
(77, 3, 'a0f38c42c35ee571ee252a57d6cd095142c73fb30bf928f6cc836cda60120147', 'Slide 20:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig', '2026-10-17 07:19:43'),
(78, 3, 'e8611ff9401465bb0d8c8d6cf7f0c8f878f5168e854b82854880d2f27c22bf0e', 'Slide 21:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig', '2026-10-17 07:19:43'),
(79, 3, 'c36b8ffcf48c72d3805be1e9788e4718b48cf541eff71d887c6ceae37169317a', 'Slide 22:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nPakikipag-usap\nng\nisang\nnegosyo\nsa\nsupplier\ntungkol\nsa\npresyo\n,\ndami\n, at\nkondisyon\nng\nprodukto\n.', '2026-10-17 07:19:43'),
(80, 3, '66602e405665f354a1ad1a5a29549508fec8a38f46a082174884d7c23e3a5ee6', 'Slide 23:\nPAGSASALITANG PAMPUBLIKO\n.\nEpektibong\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\nKahulugan\n:\nIto ay\nmaayos\nat\npropesyonal\nna\npagpapalitan\nng\nimpormasyon\nsa\nloob\nng workplace.\nMahalaga\nang:\n•\nMalinaw\nna\npagpaparating\nng\nmensahe\n•\nAktibong\npakikinig\n•\nSensitibidad\nsa\npangangailangan\nng\nkausap\n•\nMagalang\nat\npropesyonal\nna\npakikitungo', '2026-10-17 07:19:43'),
(81, 3, '5aff7eabb5966966fc018c459becbb82065441fdee1e86ed61de09730432ae59', 'Slide 24:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nMaayos\nna\nipinapaliwanag\nng\nempleyado\nsa\nkliyente\nang\nproseso\nng\nisang\nserbisyo\nat\nsinasagot\nang\nkaniyang\nmga\nkatanungan\n.', '2026-10-17 07:19:43'),
(82, 3, '2eeba9bd3945b2b2bfd3f73e707911754e7546d8899dd6afc1819768304c9af6', 'Slide 25:\nPAGSASALITANG PAMPUBLIKO\n.\nWastong\nFeedback Gamit ang SBI Framework\nKahulugan\n:\nAng feedback ay\npagbibigay\nng\nkomento\no\nobserbasyon\nupang\nmatulungan\nang\nisang\ntao\nna\nmapabuti\nang\nkaniyang\ngawain\no\npagganap\n.\nSBI Framework\n•S – Situation\nTukuyin\nang\neksaktong\nsitwasyon\no\nokasyon\n.\n•B – Behavior\nIlarawan\nang\ntiyak\nna\nkilos\nna\nnapansin\n.\n•I – Impact\nIpaliwanag\nang\nnaging\nepekto\nng kilos\nsa\ntrabaho\no\ngrupo\n.', '2026-10-17 07:19:43'),
(83, 3, 'efe4b20d6f690a4b96d980b4d4c7537727b8cff5e65505d59cdceeac22a1192c', 'Slide 26:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nSa\nhalip\nna\nsabihing\n“Hindi ka\nmaayos\nmagtrabaho\n,”\ntukuyin\nkung\nanong\nkilos ang\nkailangang\nbaguhin\nat\nipaliwanag\nkung\nano\nang\nnaging\nepekto\nnito\n.', '2026-10-17 07:19:43'),
(84, 3, '9af2303feac4967fa05155b6aa34199bf587f4a64f431227983d8b65426d9123', 'Slide 27:\nPAGSASALITANG PAMPUBLIKO\n.\nKonstruktibong Kritik\nKahulugan:\nIto ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\nDapat itong:\n•Tiyak\n•Napapanahon\n•Nakatuon sa kilos o resulta\n•May mungkahing makatutulong', '2026-10-17 07:19:43'),
(85, 3, '54ab0adfb7b61c8c42b76f7cc2c30710d06c3bfdf86ab81b1933252a4187290f', 'Slide 28:\nPAGSASALITANG PAMPUBLIKO\n.\nDapat iwasan:\nAng personal na pag-atake o pagpuna sa pagkatao ng isang tao.\nHalimbawa:\nSa halip na sabihing “Pangit ang presentation mo,” maaaring sabihin kung anong bahagi ang kailangang ayusin at magbigay ng mungkahi kung paano ito mapapabuti.', '2026-10-17 07:19:43'),
(86, 3, 'b584f1c1879526e85f55b133b5a47ad4e2b7d183781a60f63f91999a2e5a64e1', 'Slide 29:\nPAGSASALITANG PAMPUBLIKO\n.\nPresentasyon ng Produkto o Proposal\nLayunin:\nMaipaliwanag ang produkto o proposal nang malinaw at kapani-paniwala sa target na awdyens.\nDapat taglayin ang:\n•Malinaw na mensahe\n•Maayos na organisasyon\n•Kumpiyansa\n•Pag-unawa sa awdyens\n•Teknikal na katumpakan', '2026-10-17 07:19:43'),
(87, 3, 'f4e5fed9bcadfda2c1d15b59575d6e836565821b3820a556c4c5c80d857023f6', 'Slide 30:\nPAGSASALITANG PAMPUBLIKO\n.\nEstruktura:\nSimula → Katawan → Konklusyon\nHalimbawa:\nSa product presentation, ipakilala muna ang produkto, ipaliwanag ang mga katangian at benepisyo nito, at pagkatapos ay magbigay ng konklusyon o call to action.', '2026-10-17 07:19:43'),
(88, 3, '4814b0218ff10f1681cd40c76c320526ec11f88702fc22044685acaccdcc21c3', 'Slide 31:\nPAGSASALITANG PAMPUBLIKO\n.\nCall to Action\nKahulugan:\nAng call to action ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\nDapat itong:\n•Tiyak\n•Angkop sa sitwasyon', '2026-10-17 07:19:43'),
(89, 3, 'cf4db3b14da79ab0ed6241cfd86e14c5738c28c0d9f4ab8a537a2d819e2e5f56', 'Slide 32:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa:\nSa isang product presentation, maaaring hikayatin ang awdyens na subukan ang produkto, bumili, o makipag-ugnayan para sa karagdagang impormasyon.', '2026-10-17 07:19:43'),
(90, 3, '358af0b52ee54f9ddd059b3ee8c858ede4a68b75c207485c4616223f7bc83c82', 'Slide 33:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng mga Elemento at Salik\nSa Job Interview:\nGinagamit ang kalinawan, tiwala sa sarili, at target awdyens sa pagpapakilala ng sarili.\nSa Public Speaking:\nMahalaga ang organisasyon, kalinawan, at teknikal na katumpakan.', '2026-10-17 07:19:43'),
(91, 3, '2bf39bbc976059158dc329bf85cbe37e2939238c4fcd2455b6f30d2027f17d78', 'Slide 34:\nPAGSASALITANG PAMPUBLIKO\n.\nSa Negosasyon:\nKailangan ang kalinawan, aktibong pakikinig, at pag-unawa sa kabilang panig.\nSa Product Presentation:\nPinagsasama ang limang elemento upang maging malinaw at kapani-paniwala ang presentasyon.', '2026-10-17 07:19:43'),
(92, 3, '67d7bca8cc18b2c90e64bcbaeebe7296074b2d19d5f5c5b160ad4545e4ff428e', 'Slide 35:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng Lahat ng Elemento\nSa isang propesyonal na sitwasyon, maaaring gamitin nang sabay-sabay ang limang elemento:\n•Kalinawan — madaling maintindihan ang mensahe.\n•Organisasyon — maayos ang daloy ng impormasyon.\n•Tiwala sa Sarili — kumpiyansa sa pagpapahayag.', '2026-10-17 07:19:43'),
(93, 3, '82072daece537f3684a4b2fe13a2fb5010d8fb5b92e6e37631926d729fb91223', 'Slide 36:\nPAGSASALITANG PAMPUBLIKO\n.\n•Target Awdyens — angkop sa tagapakinig.\n•Teknikal na Katumpakan — tama at maaasahan ang impormasyon.\nHalimbawa:\nSa isang proposal presentation, kailangang malinaw ang mensahe, maayos ang pagkakasunod-sunod ng ideya, kumpiyansa ang presenter, angkop sa awdyens, at tama ang mga datos.', '2026-10-17 07:19:43');
INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(94, 3, 'dca6bd0a87b28b98a5c1188e3124b1b8276f90993eea65ad820c5acd336c4a15', 'Slide 37:\nBUOD\n.\nAng\nepektibong\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\nay\nnakasalalay\nsa\nlimang\npangunahing\nelemento\n:\nKalinawan\n•\nOrganisasyon\n•\nTiwala\nsa\nSarili\n• Target\nAwdyens\n•\nTeknikal\nna\nKatumpakan', '2026-10-17 07:19:43'),
(95, 3, 'e71ad42f7d98cca9d02ff56ee51fd6b15478846d374a399f74b23cb4374b38c7', 'Slide 38:\nBUOD\n.\nTandaan na ginagamit ang mga ito sa iba\'t ibang sitwasyon tulad ng:\nElevator Pitch\n• Job Interview\n• Public Speaking\n• Negosasyon\n• Pakikipag-usap\n• Feedback\n• Kritika\n• Proposal Presentation\n• Call to Action', '2026-10-17 07:19:43'),
(96, 3, 'e0335a21fb25b8f5dbad440846128bba728e4d696940b6fe15ec4f77159a37d9', 'Slide 39:\nBUOD\n.\nAng\nisang\nmahusay\nna\npropesyonal\nna\ntagapagsalita\nay\ndapat\nmalinaw\n,\norganisado\n,\nkumpiyansa\n,\nangkop\nsa\nawdyens\n, at\ntama\nang\nimpormasyong\nipinapahayag\n.', '2026-10-17 07:19:43'),
(97, 3, '16f2d86fc6396b0f42f2f0d52cb6e640c7427ca3447ac5088dcddf8fa5f52e99', 'Slide 40:\nThank you', '2026-10-17 07:19:43'),
(98, 1, '8f9131cea5dbf590755013cefce0ec80eae7236e23512fe29ecf725d4a1cb0c0', 'Page 1:\nGroup 5 • WEEK 7\nPopular Culture in the Philippines\nthrough a Theoretical Lens', '2026-10-17 16:42:20'),
(99, 1, '74436204d9f5b0dd2dd63f0acb887c93d4f4cfd1e62ed31ad0771a595fb5cb84', 'Page 2:\nWhat is Culture Industry Theory?\nCoined by Theodor Adorno and Max Horkheimer(Frankfurt School), the\ntheory argues that mass culture: movies, music, food, fashion —is produced\nlike any other factory good: standardized, profit-driven, and designed to be\neasily consumed.\nInstead of art or tradition rising organically from a community, the “culture\nindustry” manufactures it, then sells it back to us as entertainment,\nidentity, even comfort food.\nThe core idea\nCulture becomes a product.\nMeaning becomes a market.\nTradition becomes a template.\nIn the Philippine setting, this plays out vividly in food,\nshowbiz, and fashion the focus of today\'s report.\n2', '2026-10-17 16:42:20'),
(100, 1, 'c5328db17bce5e5247da9e39f5fca9b065ca4d44c6925607335fdc6711e31add', 'Page 3:\nThree Concepts to Keep in Mind\nStandardization Pseudo-Individuality Commodification\nProducts follow a repeatable\nformula; the same taste, look, or\nplot so audiences always know what\nthey\'re getting.\nProducts are dressed up as\n“unique” or “personal,” even\nthough they\'re mass- produced\nfrom the same mold.\nCulture, emotion, and identity are\nturned into things that can be\nbought, sold, and marketed for\nprofit.\n3', '2026-10-17 16:42:20'),
(101, 1, 'e1144a2bcad66143cbfa08679571664203043a3388a437dbece5b80e8b5c2a1a', 'Page 4:\nJollibee began as a small ice cream parlor in 1978 and grew into the Philippines\' biggest fast-food\nchain, outselling even global giants like McDonald\'s on home turf.\nThe question this report explores: is Jollibee simply serving Filipino food or is it packaging “Filipino-ness”\nitself as a product to be sold, again and again?\n1978\nJollibee: The Culture Industry\nIn a Fast-Food Uniform\nFounded as an ice\ncream parlor in Cubao\n4', '2026-10-17 16:42:20'),
(102, 1, 'f9931f822e110c6564fdd897ad0d594c73e7b00e7c2f64eff1298ae1b8c7c200', 'Page 5:\nCommodifying Filipino Values\nCulture industries don\'t just sell products, they sell feelings that Filipinos already hold dear.\nPagpapahalaga sa pamilya\nJollibee ads center on family reunions and reconciliations, turning a meal into a stand-in for “kwentuhan” and closeness.\nBayanihan spirit\nMalasakit at pakikisama\nStore service scripts and mascot appearances mimic warmth and hospitality, care packaged into brand experience.\nCommunity-themed campaigns (fiestas, town celebrations) borrow collective Filipino traditions to build brand loyalty.\n5', '2026-10-17 16:42:20'),
(103, 1, 'b3865b0bfc9a53c64f4770b2412b688a7d84e47e7d53a37671179d4ca2dee233', 'Page 6:\nCommodifying Filipino Taste\nMenu items are engineered around a shared Filipino palate; sweet, salty, and nostalgic, then standardized so every branch tastesexactly the same.\nJolly Spaghetti Yumburger / Champ Chickenjoy\nSweet-style sauce with hotdog bits, mirrors\nhome-cooked Filipinospaghetti,not the\nItalian original.\nA “Filipinized” burger recipe, positioned\nagainstWesternfast foodasthetastethat\n“gets” Pinoys.\nMarketed with “langhap-sarap,” turning a\nfried-chicken craving into a branded,\nownable feeling.\n6', '2026-10-17 16:42:20'),
(104, 1, 'f3746f344f55d943e59277d6880964aafbe82fc96416f942594c7c33e8a39898', 'Page 7:\nCommodifying Emotion as Entertainment\nJollibee\'s ad campaigns functionless like commercials and more like shortfilms; built to be shared, criedover, and replayed.\nKwentong Jollibee\nViral holiday ads\nLong-running ad series turning\neveryday family moments into\ntearjerker mini- stories.\nCasting popular showbiz love teams\nlinks the brand to the entertainment\nindustry\'s own fandoms\nChristmas and reunion-themed videos\nare timed for peak shareability on social\nmedia\nIn-store performances turn a meal into\na live, family-friendly entertainment\nevent.\nLove team tie-ins Jollibee mascot shows\n7', '2026-10-17 16:42:20'),
(105, 1, 'a37b05489523f86e34d8d9339f654a89d99c6cecaa61765b35a402b0199ed964', 'Page 8:\nCommodifying a Filipino Look\nBeyond food, the brand\'s visual identity borrows and repackages Filipino aesthetics—worn, sold, and photographed as “on-brand”culture.\nCrew uniforms Merchandise lines\nBright, festive uniform colors evoke fiesta and\nsunshine, an aesthetic tied to “Filipino cheerfulness.”\nBarong-and terno-inspired styling appears in ad\nshoots, linking the brand to Filipiniana heritage\nfashion.\nInteriors mix modern fast-food design with local\nmotifs, aestheticizing “Filipino-ness” as ambiance.\nPlush mascots and apparel let customers “wear”\nbrand affiliation as a lifestyle choice, not just a meal\nchoice.\nSeasonal campaigns Store aesthetics\n8', '2026-10-17 16:42:20'),
(106, 1, '9face1ac03451bd099111f821c4b1622e5305844b16cbb44d1b14800d5577aeb', 'Page 9:\nGuillermo\'s Critical Lens\n“\nIn Pop Culture in the Philippines: A Critical Reader, Alice Guillermo (2014)\nexamines how local industries: food, entertainment, and fashion take Filipino\nvalues and aesthetics and repackage them into consumable, marketable\nproducts.\nHer reading pushes us to ask a harder question: when culture is sold this successfully,\ndoes it stay authentic, or does the industry quietly redefine what “Filipino” is allowed\nto look, taste, and feel like?\nThe tension\nCulture industries make Filipino identity\nvisible and profitable, but also flatten it into\nwhatever sells best.\n9', '2026-10-17 16:42:20'),
(107, 1, '22d15e3fa04e38e09d58ae5a4b783f93e0723e481ddc80a56b6b1a28edc72883', 'Page 10:\nSo, What Does This Tell Us?\n1\nThis isn\'t necessarily villainous, it also builds pride and visibility, but Guillermo (2014) reminds us to stay critical of who\nprofits when culture becomes product.\nJollibee is a textbook example of the culture industry: it standardizes Filipino taste, feeling, and identity into a\nrepeatable,sellable formula.\nFood, entertainment, and fashion work together, the same brand sells a burger, a tearjerker ad, and a fiesta-colored\nuniform, all as “Filipino-ness.”\n2\n3\n10', '2026-10-17 16:42:20'),
(108, 1, 'fdc645424e8f03fb9bf147bf8b8b24ec387f4e1a8644bc92f620152c3d582c3b', 'Page 11:\n1. What is the main idea of Culture Industry Theory?\nA. Culture should never be commercialized\nB. Culture is produced and sold like a product\nC. Culture only comes from traditions\nD. Culture is completely independent from business', '2026-10-17 16:42:20'),
(109, 1, '7ab56887950f8971f5bd1fecdebca54c7dcae96cff0ec8662ccbe8ea5b9d276c', 'Page 12:\n1. What is the main idea of Culture Industry Theory?\nB', '2026-10-17 16:42:20'),
(110, 1, '5b67cf2af35beb3daee9e9ed6339cff8715e3b34ec3d8f7e3f8df401949fafaf', 'Page 13:\n2. Which concept refers to products being produced\nusing the same repeatable formula?\nA. Commodification\nB. Pseudo-Individuality\nC. Standardization\nD. Cultural Identity', '2026-10-17 16:42:20'),
(111, 1, '8e6288b98634c99b4fab08f163a051ee074d8b0b4259d48898d4035950ab9c7b', 'Page 14:\n2. Which concept refers to products being produced\nusing the same repeatable formula?\nC', '2026-10-17 16:42:20'),
(112, 1, '970db5779d864831cbd5d771f0fd37ec5bc94b6783098c4ab752fbbff6d9b4ad', 'Page 15:\n3. How does Jollibee commodify Filipino values?\nA. By removing Filipino traditions from its advertisements\nB. By using family, malasakit, pakikisama, and bayanihan in its branding\nC. By selling only traditional Filipino dishes\nD. By avoiding emotional advertisements', '2026-10-17 16:42:20'),
(113, 1, '4a8da0c668c3ad6e6f73421ad5438f6f93d57df10f7a36d9995663e49caf58a2', 'Page 16:\n3. How does Jollibee commodify Filipino values?\nB', '2026-10-17 16:42:20'),
(114, 1, '9b73777e79ab353b1de4484db4ec84dddec931b35f11f351586decb209d25278', 'Page 17:\n4. Which Jollibee product is an example of a “Filipinized”\ntaste?\nA. Jolly Spaghetti\nB. French Fries\nC. Ice Cream Cone\nD. Coffee', '2026-10-17 16:42:20'),
(115, 1, '6a6cd4b9b93d760e5c1ad2745121b0d15d6cab1564e1cee6aaf646ef4bfbc617', 'Page 18:\n4. Which Jollibee product is an example of a “Filipinized”\ntaste?\nA', '2026-10-17 16:42:20'),
(116, 1, 'd563512c7c1b9ddd202e26bc134bd025450ef927fa8c08ed1ef3c2352fea254e', 'Page 19:\n5. According to Alice Guillermo\'s critical lens, what is one\nconcern when culture becomes a product?\nA. Culture becomes completely invisible\nB. Culture becomes less popular\nC. Filipino identity may be flattened into whatever sells best\nD. Businesses stop using Filipino culture', '2026-10-17 16:42:20'),
(117, 1, 'fc8b2fe1456988bf5647892e6b1f7176becb691e5baf03557c3fd1d2e7ec657e', 'Page 20:\n5. According to Alice Guillermo\'s critical lens, what is one\nconcern when culture becomes a product?\nC', '2026-10-17 16:42:20'),
(118, 1, '6c9029500f7ee1e0a61f8237ad260148062254b287b3cfdda77260e7844815d1', 'Page 21:\nSalamat po!\n11', '2026-10-17 16:42:20'),
(122, 7, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 'Page 1:\nStudimate Sample Lesson\nTitle: Introduction to Cybersecurity\nSubject: Information Technology\nChapter: Chapter 1\nTopic: Fundamentals of Cybersecurity\nDescription: An introduction to cybersecurity, including its purpose, common threats, and basic security\npractices.\nLesson Content\nCybersecurity is the practice of protecting computers, networks, applications, and data from unauthorized\naccess, attacks, damage, or disruption.\nThe three basic goals of cybersecurity are commonly known as the CIA Triad: Confidentiality, Integrity, and\nAvailability.\nConfidentiality means protecting information from people who are not authorized to access it. For example,\npasswords and access controls can help keep private information confidential.\nIntegrity means ensuring that information remains accurate, complete, and has not been changed without\nauthorization. Hashing and digital signatures can help verify data integrity.\nAvailability means ensuring that authorized users can access systems and information when they need them.\nBackups, redundant systems, and protection against denial-of-service attacks can help maintain availability.\nCommon cybersecurity threats include phishing, malware, ransomware, and unauthorized access. Phishing\nattempts often use fake messages or websites to trick users into revealing sensitive information.\nGood cybersecurity practices include using strong passwords, enabling multi-factor authentication, keeping\nsoftware updated, avoiding suspicious links and attachments, and regularly backing up important data.\nCybersecurity is not only a technical responsibility. Users also play an important role because careless actions,\nsuch as sharing passwords or opening suspicious attachments, can create security risks.', '2026-11-30 06:25:16'),
(123, 7, '7806cc806536d6fa11b623155c57c389cd372542304bdbd2f2ebb0f631388476', 'Page 1:\nERP AS THE SOURCES O\nF\nBUSINESS INTELLIGENC\nE\nTopics\n\n• Overview of Organization\nW/O ERP Systems – Information Islands\n• Problems with Non-ERP Systems\n• Traditional IS Model\nClosed Database Architecture\n• What is ERP?\n• Major Reasons for Adopting ERP\n• Historical Evolution of ERP Systems\n• Basic Modules of ERP System\n• Characteristics of ERP systems\n• Features of ERP Services\n• ERP Implementation Approaches\n• Major ERP Vendors\n• ERP Market Share\n• How Much Does an ERP Package Cost?\n• What return can be expected from an\nERP investment?', '2026-11-30 08:10:18'),
(124, 7, 'f2578b3b093ed3137497fc474134a2e1299fff9ed67dcdc7ba8026d7e1ca0e3d', 'Page 2:\nP R O F . J O E Y N . A R E L L A N O , M S C S - C A R , M A E D , M I T , D H U M S ( HC ) , D P E D - I T E , ( HC )\nINFORMATION ISLANDS\nPROBLEMS WITH NON-ERP SYSTEMS\n• In-house design limits connectivity outside the\ncompany\n• Tendency toward separate IS’s within firm\n– lack of integration limits communication within the\ncompany\n• Strategic decision-making not supported\n• Long-term maintenance costs high', '2026-11-30 08:10:18'),
(125, 7, '3e92bdcd607e450a31092fc2b7b31eae73af91410c734f09138031a7663de990', 'Page 3:\n• Limits ability to engage in process reengineering\n3\nTRADITIONAL IS MODEL:\nCLOSED DATABASE ARCHITECTURE\n• Similar in concept to flat-file approach\n– data remains the property of the application\n• Existence of numerous distinct and independent\ndatabases – redundancy and anomaly problems', '2026-11-30 08:10:18'),
(126, 7, '44f3da96d6f873a8b9b214dde4fee7d6e0ec7b0d18a64667075c6231ace3636f', 'Page 4:\n• Paper-based\n– requires multiple entry of data\n4\nProducts\nOrder Entry\nBusiness Enterprise\nManufacturing\nand\nMaterials\nProcurement\nOrders\nPurchases\nCustomer\nSupplier\nSystem\nCustomer\nSales\nAccount Rec\nDistributio\nn System\nProduction\nSchedulin\ng Shipping\nSystem\nVendor\nAccts\nPay', '2026-11-30 08:10:18'),
(127, 7, '061cffd096227bbd42d7de8a697af639cf1286cb5326dc923cad66d055eb33cf', 'Page 5:\nInventory\nCustomer Database\nManufacturing Database\nProcurement Database\nTraditional Information System with Closed\nDatabase Architecture\nWHAT IS ERP?\n• An ERP system is an\nattempt to integrate all functions across a\ncompany to a single\ncomputer system that', '2026-11-30 08:10:18'),
(128, 7, 'b0a0ede0d41ea29315c61c24c680164141d7a98af9600972add381adb9fde119', 'Page 6:\ncan serve all those functions’ specific\nneeds.\n• “Integration” is the key word for\nERP implementation.\nWHAT IS ERP?\n• It may also integrate key customers and suppliers as part of the enterprise’s operation.\n• It provides integrated database and custom-designed report systems. •\nIt adopts a set of “best practices” for carrying out all business processes', '2026-11-30 08:10:18'),
(129, 7, '7d48e9f206ba6354d2b0c44b1392fa9dbdd1a2e4018bc78729fe06824f632734', 'Page 7:\nWHAT IS ERP?\n• revolve around its role as an integrated software system that centralizes and automates key business processes to improve efficiency and data\naccuracy across an organization.\n• ERP records an organization’s day-to-day transactions across\ndepartments\nMAJOR REASONS FOR ADOPTING ERP\n• It records an organization’s day-to-day transactions across', '2026-11-30 08:10:18'),
(130, 7, '8275412c17afd71c59e4c0733d0dbf854268325a3e7f502c6c9e59bd1d401661', 'Page 8:\ndepartments • Integrate financial information\n• Integrate customer order information\n• Standardize and speed up operations processes\n• Reduce inventory\n• Standardize Human Resources information\n• Enterprise Resource Planning (ERP) is one of the major sources of data\nfor Business Intelligence (BI). ERP systems integrate data from different\nbusiness functions into a centralized or interconnected system, making\nthe data useful for reporting, analysis, and decision-making.\nCHARACTERISTICS OF ERP SYSTEMS\n• An integrated system', '2026-11-30 08:10:18'),
(131, 7, '2dc7d11f3072f2151f44f46c179fce5192aef6e4ff64240354e7cec154eb5b34', 'Page 9:\n• Operates in real time (or next to real time), without relying on periodic\nupdates.\n• A common database, which supports all applications.\n• A consistent look and feel throughout each module.\nADVANTAGES OF ERP FOR BUSINESSES\n• Enhanced business insight from reports’ real-time information. •\nReduce operating costs by streamlining business procedures and\nimplementing best practices.\n• Increased data sharing across users in contracts, requisitions, and\npurchase orders.\n• Improved efficiency and increased productivity because of standardized', '2026-11-30 08:10:18'),
(132, 7, 'ec8d455600356171ddb0e50dcd2c1b56279cc107c58012aacd49d65384bde5ca', 'Page 10:\nuser interfaces across various business operations and well-defined\nbusiness processes\n• Improve user adoption rates due to standardized user experience and\ndesign\n• Greater information quality and financial controls\n• Using standardized and integrated systems will help to reduce\nmanagement and operational costs.\nERP PROVIDES DATA FOR BUSINESS\nINTELLIGENCE\nERP SYSTEM BUSINESS DATA\nDATA INTEGRATION AND\nPREPARATION\nBUSINESS\nINTELLIGECNE TOOLS\nINSIGHT AND DECISION\n- SAP\n- Oracle ERP\n- Microsoft Dynamics\n365\n- Sales\n- Finance\n- Inventor\n- HR\n- Procurement -\nProduction\n- ETL/ELT\n- Data cleaning - Data\nwarehouse\n- Microsoft Power BI\n- Tableau\n- Other analytics\nplatforms', '2026-11-30 08:10:18'),
(133, 7, '355b3cb64de954f4b1b8d8753cb31dad3a64bb86a5df816c100a46a5ee3f608e', 'Page 11:\n- Dashboards - KPIs - Forecasts · - Business performance analysis\nERP VERSUS BI\nAspect\nMain purpose\nERP\nRuns and records business\noperations\nBusiness Intelligence\nAnalyzes data to support decisions\nKey question What transaction happened What does the transaction\ndata mean?\nTypical users Accountants, sales staff,\npurchasing staff, warehouse\npersonnel, HR staff\nManagers, analysts,\nexecutives, department\nheads\nOutput Invoices, purchase orders,\ninventory records, payroll\nrecords, journal entries\nDashboards, KPI reports,\ntrends, forecasts, exception\nreports', '2026-11-30 08:10:18'),
(134, 7, '8e37014e4eb3bff3e9ae9572e023e458075e550193e46fad70e0a61b31812043', 'Page 12:\nData focus Mainly current operational\nand transactional data\nHistorical, current, and\nsometimes predictive data from\nmultiple sources\n\nERP AS A BI SOURCE\nERP module\nFinance and\naccounting\nData supplied to BI\nGeneral ledger, revenues, expenses,\naccounts receivable, accounts\npayable, budgets, cash balances\nExample BI question\n-Which department exceeded\nits budget?\n- Profitability and financial analysis\nSales and Marketing Sales transactions, orders,\ninvoices, returns, customers,\nsales\nrepresentatives, discounts\n- Which product line has the\nhighest monthly revenue?\n- Sales performance dashboard\nInventory\nmanagement\nStock on hand, reorder points,\ninventory movements,\nwarehouse balances\n-Which items are at risk of\nstock out?\n- Inventory optimization', '2026-11-30 08:10:18'),
(135, 7, '7783e5d75e3e31afeaa04b4187382f501c58d1019e47ce6140ca682972c09bfd', 'Page 13:\nProcurement\nand purchasing\nSuppliers costs, purchase\norders, purchase prices,\ndelivery dates, receiving\nrecords\n-Which supplier has the\nlongest delivery delay?\n- Supplier performance analysis\n\nERP module\nProduction/man\nu facturing\nData supplied to BI\nMaterials used, production\noutput, work orders,\nmachine time, production\ncosts\nExample BI question\n- What is the cost and efficiency\nof each production run?\n- Operational efficiency analysis\nHuman\nresources/payroll\nEmployee records,\nattendance, salaries,\novertime, turnover\nWhich department has\nhigh overtime costs or\nemployee turnover?\nProjects Project budgets, costs,\ntimelines, labor hours,\ncompletion status\nIs the project likely to\nexceed budget?', '2026-11-30 08:10:18');
INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(136, 7, 'f64dd2a14e59b8e01bc9488641e6433f20f0c04785316576514dc4ec57466948', 'Page 14:\nOTHER SOURCES OF DATA BESIDES ERP\nFiles Option\n• Excel workbooks (.xlsx, .xlsm)\n• CSV and text files\n• XML and JSON\n• PDF (extracts tables)\n• Folders (combine many files at once)\n• SharePoint folders\nRelational databases', '2026-11-30 08:10:18'),
(137, 7, '0f5712c37c96d91e1d9420359bbee23535b54b218ddbc31eb8edd6e5a20fcd93', 'Page 15:\n• SQL Server and Azure SQL\nDatabase • Oracle, MySQL,\nPostgreSQL • IBM Db2, Teradata, SAP\nHANA • Amazon Redshift, Google\nBigQuery • Snowflake, Databricks\nCloud and big data platforms\n• Azure Synapse Analytics, Azure Data Lake Storage, Azure\nBlob Storage\n• Azure Cosmos DB\n• Amazon S3 (through connectors)\n• Microsoft Fabric (Lakehouses, Warehouses,\nOneLake) • Hadoop/HDFS, Apache Spark\nOnline services and business', '2026-11-30 08:10:18'),
(138, 7, '121aefc78831936baf5115e14e15357cf4cb307d8be325a720e843069e6ee157', 'Page 16:\napps • Salesforce, Dynamics 365,\nSAP\n• Google Analytics, Adobe Analytics •\nSharePoint Online lists, Microsoft Exchange\n• GitHub, Zendesk, Mailchimp, QuickBooks •\nMicrosoft Planner, Azure DevOps\nWeb and API sources\n• Web pages (scraping HTML tables)\n• OData feeds\n• REST APIs (via the Web connector, often with Power Query M code)\nHISTORICAL EVOLUTION OF ERP SYSTEMS', '2026-11-30 08:10:18'),
(139, 7, '0c12eeccd4b815aa8798b4fb0394b7d461e20a36b6f08efe6f7c0d83cd34288f', 'Page 18:\nHISTORICAL EVOLUTION OF ERP SYSTEMS', '2026-11-30 08:10:18'),
(140, 7, '814740ed3031e87f831e06477687a31e6366b01bf04adc18c68a21bf02ea9a5e', 'Page 19:\nBASIC MODULES OF ERP SYSTEM', '2026-11-30 08:10:18'),
(141, 7, 'd7113bba2a1e00baf0da36e9875a7d6d1ac9d88256ca0f231d0111d223e7d013', 'Page 20:\nHUMAN RESOURCE MODULE(HR)', '2026-11-30 08:10:18'),
(142, 7, '4caae1a518ecdf24137209b5e97d27cf60acb067fc859a951b5b71408ada4fed', 'Page 21:\n• helps the HR team for efficient management of human\nresources:\n– Personnel Administration\n– manage employee information, track employee records like performance reviews, learning\ndesignations, job descriptions, skill matrix, time & attendance tracking.\n– manage salaries, payment repots etc\n– Compensation and Benefits\n– Travel Expenses & Reimbursement tracking.\n– Employee Training Tracking\nINVENTORY AND WAREHOUSE MODULE\n• track the stock of items\n• Prevent over stacking', '2026-11-30 08:10:18'),
(143, 7, 'f6c1a9a643bbb7a46c88a68012b4a137cb99a4a44d3bd384d03f2f3692f599d6', 'Page 22:\n• Faster Order Processing for customer satisfaction\n• Manages warehouse operations such as storage, picking, packing, and\nshipping. • keep track of item and trace its current location in organization. •\nincludes functionalities like inventory control, master units , stock utilization\nreporting etc.\n• Demand Forecasting\n• Identify Trends\n• Enhance Operational Efficiency and Improved Accuracy\nSALES AND DISTRIBUTION MODULE\n• Customer management\n• Sales queries, enquiry analysis & handling,\n• quotation drafting, accepting sales orders,', '2026-11-30 08:10:18'),
(144, 7, 'e4118bcf25ab68a5c52435f52cb0e8c671a72eb66a1cdf47ebc0dcc3af15d835', 'Page 23:\n• dispatch/Shipment of material or service,\n• tracking pending sales order/order fulfillment coordination . •\nBilling and reporting - drafting sales invoices with proper taxation\nPROCUREMENT AND PURCHASE MODULE\n• Purchase Requisition (PR) Management\n• Automatic Indent Generation\n• take care of all the processes that are part of procurement of items or\nraw materials that are required for organization.\n• Invoice matching and contract management\n– supplier/vendor listing, supplier & item linking, sending quotation request to vendors,', '2026-11-30 08:10:18'),
(145, 7, 'df39103f0e3ccf5fd8e6f209ba1398cb4a3d4f9a4349de090af81900047c02f4', 'Page 24:\nreceiving & recording quotations, analysis of quotations, preparing purchase orders,\ntracking the purchase items, preparing GRNs(Good Receipt Notes) & updating stocks &\nvarious reports .\nFINANCE & ACCOUNTING MODULE\n• General Ledger (GL) Management\n• Responsible for the whole inflow & outflow of money/capital • keeps track\nof all account related transactions like expenditures, accounts payable,\naccounts receivable, Balance sheet, account ledgers, budgeting, bank\nstatements ,payment receipts,\n• Tax Management\nCUSTOMER RELATIONSHIP', '2026-11-30 08:10:18'),
(146, 7, 'ac99294f836aa1b529f999c4d5bd0f3239467afba59ebc1312f1f602d3f031b3', 'Page 25:\nMANAGEMENT (CRM) MODULE\n• helps to boost the sales performance through better customer service &\nestablishing the healthy relationship with customers\n• helps to manage & track detailed information of the customer like\ncommunication history ,calls, meetings, details of purchases made by\ncustomer, contract duration etc.\n• Marketing campaigns and customer history\nENGINEERING / MANUFACTURING /\nPRODUCTION MODULE\n• help for manufacturing industry for delivering product. •', '2026-11-30 08:10:18'),
(147, 7, 'd7d88815e5b94cb6486cd2630db7a69b0a9a816086510dbe53560886118e6005', 'Page 26:\nFunctionalities includes production planning and scheduling, machine\nscheduling, raw material usage,(Bill of material)preparation, track daily\nproduction progress production forecasting & actual production\nreporting.\n• Quality control\nSUPPLY CHAIN MANAGEMENT (SCM)\n• manages the flow of product items or goods from manufacturer to consumer & consumer to manufacturer.\n• Common roles involved are manufacturer, Super Stockiest,\nStockiest, distributors, retailers etc\n• involves demand & supply management , sales returns & replacing', '2026-11-30 08:10:18'),
(148, 7, 'aec03e8746ccb0594738dce9bc7b9f7e76137a055dcc2148751394c254d23cc3', 'Page 27:\nprocess, shipping/logistics & transportation tracking etc. • Supplier\ncollaboration\nQUALITY MANAGEMENT MODULE\n- ensures that products, materials, and processes meet defined quality standards\nand regulatory requirements, and it ties quality data directly into purchasing,\nproduction, inventory, and sales.\nCore Purpose:\n• Quality Planning\n• Quality Inspections and controls, audits, and compliance\ntracking • Supplier quality management\n• Non-conformance and defect management\n• Corrective and preventive action management\n• Batch and lot traceability', '2026-11-30 08:10:18'),
(149, 7, 'a9ef775e38efdccc1b41b0d522d6c519a3841e3f42fb52caa2f8bded123ffe11', 'Page 28:\nPLANT / ASSET MAINTENANCE MODULE\n- keeps a company’s physical equipment and facilities running reliably and cost-effectively, by\nplanning, scheduling, executing, and recording all maintenance work within the same system that\nhandles purchasing, inventory, finance, and production.\nCore Purpose:\n• Asset and equipment registry\n• Preventive and corrective maintenance\n• Corrective and breakdown maintenance\n• Predictive and condition-based maintenance\n• Work order management\n• Equipment history, Spare parts and materials management\n• Labor and resource planning\n• Cost tracking\n• Compliance and safety', '2026-11-30 08:10:18'),
(150, 7, '0a83932cc08e3a880c15d67e8e96286227158b815bd19ed952cf11cfe93ae4a1', 'Page 29:\nFEATURES OF ERP SERVICES\n• Helps in streamlining Business Process and\nWorkflows • Provides better customer support and\nservices\n• Gain real time data from various departments allowing quick and\npowerful decision making\n• Reduce paper work, duplication of entries and manual entries.\nERP IMPLEMENTATION APPROACHES\n1. The Big Bang – install a single ERP system across the entire organization, All\nmodules, all departments, and all locations go live on a single cutover date,', '2026-11-30 08:10:18'),
(151, 7, '0084d5b95a8690330c6af11f09f047bd4b09ec1251ba576d579d9306173c26b3', 'Page 30:\nand the old systems are retired.\n2. Franchising – Independent ERP systems are installed in different units linked\nby common processes, e.g., bookkeeping.\n3. Slam Dunk – install one or several ERP modules for phased implementation\nof key business processes.\nMAJOR ERP VENDORS', '2026-11-30 08:10:18'),
(152, 7, 'bbd7428da3fde1cba1e77d61ed1c70cbe6b0ed78140d0b74176d7f2f6191cab4', 'Page 31:\nOTHER ERP VENDORS', '2026-11-30 08:10:18'),
(153, 7, '3962d4c8b0dcce34778b4655f3642f6fbf741ea44f811429a8fb185f5af9e3f7', 'Page 32:\n• Infor\n• Sage Intacct\n• Epicor\n• Odoo Enterprise\n• Acumatica\n• ITG Philippines Inc.\n• Fasttrack Solutions Inc.\n• Delaware Consulting Philippines\n• CloudTech Philippines & Hooman Design Corporation\nINDUSTRY-SPECIFIC ERP SYSTEMS', '2026-11-30 08:10:18'),
(154, 7, '910b63df880e331cf58e8ac557918d6f45dd9da26f551babe06d15d506808753', 'Page 33:\n• Plex Systems (Manufacturing)\n• IFS (Aerospace, Defense, Field Service)\n• Syspro (Industrial & manufacturing)\n• JD Edwards (Oracle) (Construction,\nmanufacturing) • Deltek (Project-based\norganizations)\nERP PROVIDER IN THE PHILIPPINES\n• HashMicro\n• Tech One Global (Philippines)', '2026-11-30 08:10:18'),
(155, 7, '00069d72c0a8f024b2edf4cf26a70499d97fdab777e6ff8eb77457780338b99f', 'Page 34:\n• QNE Software Philippines, Inc.\n• JSI (JSI ERIC ERP)\n• Yokogawa Philippines\nERP MARKET SHARE', '2026-11-30 08:10:18'),
(156, 7, 'b0ce81987d4dfd354af342c49a3c9946bf8d2fe41312628d96f52a401b43d3ca', 'Page 35:\nSource : http://www.businessnsoftware.com', '2026-11-30 08:10:18'),
(157, 7, '89a12459033beb7e028721596ea733154e6e7be3565dcd30e693ca46ac271067', 'Page 36:\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\nBusiness Tier\nSmall Business (1–50 users)\nAverage Total\nInvestment Range\n$25,000 – $150,000\nCommon System Examples\nOdoo, ERPNext, SAP Business\nOne\nMid-Market (51–500 users) $150,000 – $750,000 NetSuite, MS Dynamics 365\nBusiness Central, Acumatica\nEnterprise (500+ users) $1,000,000 – $10,000,000+ SAP S/4HANA, Oracle Cloud ERP\n\nHOW MUCH DOES AN ERP PACKAGE\nCOST?', '2026-11-30 08:10:18'),
(158, 7, '3d6caaeb88bcdb324ad8d7a731ac9d6cc3e18bba7bfff7e2ac0a4c4bd29fe650', 'Page 37:\n• Cost includes several factors\no ERP software\no New Hardware and infrastructure\no Vendor tier\no Software licensing and subscription\no Consultants’ and analysts’ fees\no Time for Implementation and Heavy Customization\no Integration, data migration\no Project complexity and scope\no On-going maintenance and support\no Training and change management\nWHAT RETURN CAN BE EXPECTED\nFROM AN ERP INVESTMENT?\n• Lower operating costs - less manual work, fewer spreadsheets, and less', '2026-11-30 08:10:18'),
(159, 7, '7e380096238586e06ac0b02109659e518c090b4e4cd1db1176ef9692add78429', 'Page 38:\nduplicated data entry\n• Savings in operations expense\n– One study indicated that 33% of companies say costs savings in sales order management, and\n34% of companies said their ERP systems significantly reduced their personnel needs\n• More sales can be generated every month\n• Competitive advantage\n• Save personnel, suppliers, distributors, and customers much frustration •\nBetter collaboration - every department working from the same data • Faster\ndecision making because of the major source of business intelligence\nKEY TAKEAWAYS\n• Enterprise Resource Planning (ERP) is an integrated information system\nthat enables organizations to manage and coordinate their major\nbusiness processes through interconnected modules and shared data.', '2026-11-30 08:10:18'),
(160, 7, '408d5f89ffad5be1db298ea2c18cbf49bcfb7fa103d71d2435563744b0e2cac1', 'Page 39:\n• Remember that Business Intelligence does not begin with charts, graphs,\nor dashboards. It begins with understanding the data, where it originates,\nhow it is collected, and what it represents.\n• ERP systems provide an important foundation by integrating data from\ndifferent business functions.\nEND OF LESSON\nQUIZ NO. 1\n1. An inventory module keep tracks on the stack of items and ___________\n2. Functionalities includes production planning, machine scheduling, raw\nmaterial usage,(Bill of material)preparation, track daily production progress\nproduction forecasting & actual production reporting.\n3. Popular ERP system for aerospace, defense and field service. 4. A system', '2026-11-30 08:10:18'),
(161, 7, 'a6d9a758912e21d011c55cfb16f213540b93449a77c9f56453bd95e1ec816163', 'Page 40:\nin 1970 that focuses on manufacturing of products in inventory system.\n5-7) 3 Examples of Specific ERP System\n8-9) Give at least two ERP Provider in the Philippines\n10) Give one reason why ERP is too expensive\nANSWER KEY\n1. Inventory Module\n2. Production / eng module\n3. ERP\n4. Purchase Module\n5. The big bang\n6. Franchising\n7. Slam dunk\n8. MS', '2026-11-30 08:10:18'),
(162, 7, '6c450ba34f7d5383b5d1f95797395f8c842d3951f13004a9a42297e6ed554ccd', 'Page 41:\n9. Sap\n10', '2026-11-30 08:10:18'),
(163, 8, '7806cc806536d6fa11b623155c57c389cd372542304bdbd2f2ebb0f631388476', 'Page 1:\nERP AS THE SOURCES O\nF\nBUSINESS INTELLIGENC\nE\nTopics\n\n• Overview of Organization\nW/O ERP Systems – Information Islands\n• Problems with Non-ERP Systems\n• Traditional IS Model\nClosed Database Architecture\n• What is ERP?\n• Major Reasons for Adopting ERP\n• Historical Evolution of ERP Systems\n• Basic Modules of ERP System\n• Characteristics of ERP systems\n• Features of ERP Services\n• ERP Implementation Approaches\n• Major ERP Vendors\n• ERP Market Share\n• How Much Does an ERP Package Cost?\n• What return can be expected from an\nERP investment?', '2026-11-30 16:36:47'),
(164, 8, 'f2578b3b093ed3137497fc474134a2e1299fff9ed67dcdc7ba8026d7e1ca0e3d', 'Page 2:\nP R O F . J O E Y N . A R E L L A N O , M S C S - C A R , M A E D , M I T , D H U M S ( HC ) , D P E D - I T E , ( HC )\nINFORMATION ISLANDS\nPROBLEMS WITH NON-ERP SYSTEMS\n• In-house design limits connectivity outside the\ncompany\n• Tendency toward separate IS’s within firm\n– lack of integration limits communication within the\ncompany\n• Strategic decision-making not supported\n• Long-term maintenance costs high', '2026-11-30 16:36:47'),
(165, 8, '3e92bdcd607e450a31092fc2b7b31eae73af91410c734f09138031a7663de990', 'Page 3:\n• Limits ability to engage in process reengineering\n3\nTRADITIONAL IS MODEL:\nCLOSED DATABASE ARCHITECTURE\n• Similar in concept to flat-file approach\n– data remains the property of the application\n• Existence of numerous distinct and independent\ndatabases – redundancy and anomaly problems', '2026-11-30 16:36:47'),
(166, 8, '44f3da96d6f873a8b9b214dde4fee7d6e0ec7b0d18a64667075c6231ace3636f', 'Page 4:\n• Paper-based\n– requires multiple entry of data\n4\nProducts\nOrder Entry\nBusiness Enterprise\nManufacturing\nand\nMaterials\nProcurement\nOrders\nPurchases\nCustomer\nSupplier\nSystem\nCustomer\nSales\nAccount Rec\nDistributio\nn System\nProduction\nSchedulin\ng Shipping\nSystem\nVendor\nAccts\nPay', '2026-11-30 16:36:47'),
(167, 8, '061cffd096227bbd42d7de8a697af639cf1286cb5326dc923cad66d055eb33cf', 'Page 5:\nInventory\nCustomer Database\nManufacturing Database\nProcurement Database\nTraditional Information System with Closed\nDatabase Architecture\nWHAT IS ERP?\n• An ERP system is an\nattempt to integrate all functions across a\ncompany to a single\ncomputer system that', '2026-11-30 16:36:47'),
(168, 8, 'b0a0ede0d41ea29315c61c24c680164141d7a98af9600972add381adb9fde119', 'Page 6:\ncan serve all those functions’ specific\nneeds.\n• “Integration” is the key word for\nERP implementation.\nWHAT IS ERP?\n• It may also integrate key customers and suppliers as part of the enterprise’s operation.\n• It provides integrated database and custom-designed report systems. •\nIt adopts a set of “best practices” for carrying out all business processes', '2026-11-30 16:36:47'),
(169, 8, '7d48e9f206ba6354d2b0c44b1392fa9dbdd1a2e4018bc78729fe06824f632734', 'Page 7:\nWHAT IS ERP?\n• revolve around its role as an integrated software system that centralizes and automates key business processes to improve efficiency and data\naccuracy across an organization.\n• ERP records an organization’s day-to-day transactions across\ndepartments\nMAJOR REASONS FOR ADOPTING ERP\n• It records an organization’s day-to-day transactions across', '2026-11-30 16:36:47'),
(170, 8, '8275412c17afd71c59e4c0733d0dbf854268325a3e7f502c6c9e59bd1d401661', 'Page 8:\ndepartments • Integrate financial information\n• Integrate customer order information\n• Standardize and speed up operations processes\n• Reduce inventory\n• Standardize Human Resources information\n• Enterprise Resource Planning (ERP) is one of the major sources of data\nfor Business Intelligence (BI). ERP systems integrate data from different\nbusiness functions into a centralized or interconnected system, making\nthe data useful for reporting, analysis, and decision-making.\nCHARACTERISTICS OF ERP SYSTEMS\n• An integrated system', '2026-11-30 16:36:47'),
(171, 8, '2dc7d11f3072f2151f44f46c179fce5192aef6e4ff64240354e7cec154eb5b34', 'Page 9:\n• Operates in real time (or next to real time), without relying on periodic\nupdates.\n• A common database, which supports all applications.\n• A consistent look and feel throughout each module.\nADVANTAGES OF ERP FOR BUSINESSES\n• Enhanced business insight from reports’ real-time information. •\nReduce operating costs by streamlining business procedures and\nimplementing best practices.\n• Increased data sharing across users in contracts, requisitions, and\npurchase orders.\n• Improved efficiency and increased productivity because of standardized', '2026-11-30 16:36:47'),
(172, 8, 'ec8d455600356171ddb0e50dcd2c1b56279cc107c58012aacd49d65384bde5ca', 'Page 10:\nuser interfaces across various business operations and well-defined\nbusiness processes\n• Improve user adoption rates due to standardized user experience and\ndesign\n• Greater information quality and financial controls\n• Using standardized and integrated systems will help to reduce\nmanagement and operational costs.\nERP PROVIDES DATA FOR BUSINESS\nINTELLIGENCE\nERP SYSTEM BUSINESS DATA\nDATA INTEGRATION AND\nPREPARATION\nBUSINESS\nINTELLIGECNE TOOLS\nINSIGHT AND DECISION\n- SAP\n- Oracle ERP\n- Microsoft Dynamics\n365\n- Sales\n- Finance\n- Inventor\n- HR\n- Procurement -\nProduction\n- ETL/ELT\n- Data cleaning - Data\nwarehouse\n- Microsoft Power BI\n- Tableau\n- Other analytics\nplatforms', '2026-11-30 16:36:47'),
(173, 8, '355b3cb64de954f4b1b8d8753cb31dad3a64bb86a5df816c100a46a5ee3f608e', 'Page 11:\n- Dashboards - KPIs - Forecasts · - Business performance analysis\nERP VERSUS BI\nAspect\nMain purpose\nERP\nRuns and records business\noperations\nBusiness Intelligence\nAnalyzes data to support decisions\nKey question What transaction happened What does the transaction\ndata mean?\nTypical users Accountants, sales staff,\npurchasing staff, warehouse\npersonnel, HR staff\nManagers, analysts,\nexecutives, department\nheads\nOutput Invoices, purchase orders,\ninventory records, payroll\nrecords, journal entries\nDashboards, KPI reports,\ntrends, forecasts, exception\nreports', '2026-11-30 16:36:47'),
(174, 8, '8e37014e4eb3bff3e9ae9572e023e458075e550193e46fad70e0a61b31812043', 'Page 12:\nData focus Mainly current operational\nand transactional data\nHistorical, current, and\nsometimes predictive data from\nmultiple sources\n\nERP AS A BI SOURCE\nERP module\nFinance and\naccounting\nData supplied to BI\nGeneral ledger, revenues, expenses,\naccounts receivable, accounts\npayable, budgets, cash balances\nExample BI question\n-Which department exceeded\nits budget?\n- Profitability and financial analysis\nSales and Marketing Sales transactions, orders,\ninvoices, returns, customers,\nsales\nrepresentatives, discounts\n- Which product line has the\nhighest monthly revenue?\n- Sales performance dashboard\nInventory\nmanagement\nStock on hand, reorder points,\ninventory movements,\nwarehouse balances\n-Which items are at risk of\nstock out?\n- Inventory optimization', '2026-11-30 16:36:47');
INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(175, 8, '7783e5d75e3e31afeaa04b4187382f501c58d1019e47ce6140ca682972c09bfd', 'Page 13:\nProcurement\nand purchasing\nSuppliers costs, purchase\norders, purchase prices,\ndelivery dates, receiving\nrecords\n-Which supplier has the\nlongest delivery delay?\n- Supplier performance analysis\n\nERP module\nProduction/man\nu facturing\nData supplied to BI\nMaterials used, production\noutput, work orders,\nmachine time, production\ncosts\nExample BI question\n- What is the cost and efficiency\nof each production run?\n- Operational efficiency analysis\nHuman\nresources/payroll\nEmployee records,\nattendance, salaries,\novertime, turnover\nWhich department has\nhigh overtime costs or\nemployee turnover?\nProjects Project budgets, costs,\ntimelines, labor hours,\ncompletion status\nIs the project likely to\nexceed budget?', '2026-11-30 16:36:47'),
(176, 8, 'f64dd2a14e59b8e01bc9488641e6433f20f0c04785316576514dc4ec57466948', 'Page 14:\nOTHER SOURCES OF DATA BESIDES ERP\nFiles Option\n• Excel workbooks (.xlsx, .xlsm)\n• CSV and text files\n• XML and JSON\n• PDF (extracts tables)\n• Folders (combine many files at once)\n• SharePoint folders\nRelational databases', '2026-11-30 16:36:47'),
(177, 8, '0f5712c37c96d91e1d9420359bbee23535b54b218ddbc31eb8edd6e5a20fcd93', 'Page 15:\n• SQL Server and Azure SQL\nDatabase • Oracle, MySQL,\nPostgreSQL • IBM Db2, Teradata, SAP\nHANA • Amazon Redshift, Google\nBigQuery • Snowflake, Databricks\nCloud and big data platforms\n• Azure Synapse Analytics, Azure Data Lake Storage, Azure\nBlob Storage\n• Azure Cosmos DB\n• Amazon S3 (through connectors)\n• Microsoft Fabric (Lakehouses, Warehouses,\nOneLake) • Hadoop/HDFS, Apache Spark\nOnline services and business', '2026-11-30 16:36:47'),
(178, 8, '121aefc78831936baf5115e14e15357cf4cb307d8be325a720e843069e6ee157', 'Page 16:\napps • Salesforce, Dynamics 365,\nSAP\n• Google Analytics, Adobe Analytics •\nSharePoint Online lists, Microsoft Exchange\n• GitHub, Zendesk, Mailchimp, QuickBooks •\nMicrosoft Planner, Azure DevOps\nWeb and API sources\n• Web pages (scraping HTML tables)\n• OData feeds\n• REST APIs (via the Web connector, often with Power Query M code)\nHISTORICAL EVOLUTION OF ERP SYSTEMS', '2026-11-30 16:36:47'),
(179, 8, '0c12eeccd4b815aa8798b4fb0394b7d461e20a36b6f08efe6f7c0d83cd34288f', 'Page 18:\nHISTORICAL EVOLUTION OF ERP SYSTEMS', '2026-11-30 16:36:47'),
(180, 8, '814740ed3031e87f831e06477687a31e6366b01bf04adc18c68a21bf02ea9a5e', 'Page 19:\nBASIC MODULES OF ERP SYSTEM', '2026-11-30 16:36:47'),
(181, 8, 'd7113bba2a1e00baf0da36e9875a7d6d1ac9d88256ca0f231d0111d223e7d013', 'Page 20:\nHUMAN RESOURCE MODULE(HR)', '2026-11-30 16:36:47'),
(182, 8, '4caae1a518ecdf24137209b5e97d27cf60acb067fc859a951b5b71408ada4fed', 'Page 21:\n• helps the HR team for efficient management of human\nresources:\n– Personnel Administration\n– manage employee information, track employee records like performance reviews, learning\ndesignations, job descriptions, skill matrix, time & attendance tracking.\n– manage salaries, payment repots etc\n– Compensation and Benefits\n– Travel Expenses & Reimbursement tracking.\n– Employee Training Tracking\nINVENTORY AND WAREHOUSE MODULE\n• track the stock of items\n• Prevent over stacking', '2026-11-30 16:36:47'),
(183, 8, 'f6c1a9a643bbb7a46c88a68012b4a137cb99a4a44d3bd384d03f2f3692f599d6', 'Page 22:\n• Faster Order Processing for customer satisfaction\n• Manages warehouse operations such as storage, picking, packing, and\nshipping. • keep track of item and trace its current location in organization. •\nincludes functionalities like inventory control, master units , stock utilization\nreporting etc.\n• Demand Forecasting\n• Identify Trends\n• Enhance Operational Efficiency and Improved Accuracy\nSALES AND DISTRIBUTION MODULE\n• Customer management\n• Sales queries, enquiry analysis & handling,\n• quotation drafting, accepting sales orders,', '2026-11-30 16:36:47'),
(184, 8, 'e4118bcf25ab68a5c52435f52cb0e8c671a72eb66a1cdf47ebc0dcc3af15d835', 'Page 23:\n• dispatch/Shipment of material or service,\n• tracking pending sales order/order fulfillment coordination . •\nBilling and reporting - drafting sales invoices with proper taxation\nPROCUREMENT AND PURCHASE MODULE\n• Purchase Requisition (PR) Management\n• Automatic Indent Generation\n• take care of all the processes that are part of procurement of items or\nraw materials that are required for organization.\n• Invoice matching and contract management\n– supplier/vendor listing, supplier & item linking, sending quotation request to vendors,', '2026-11-30 16:36:47'),
(185, 8, 'df39103f0e3ccf5fd8e6f209ba1398cb4a3d4f9a4349de090af81900047c02f4', 'Page 24:\nreceiving & recording quotations, analysis of quotations, preparing purchase orders,\ntracking the purchase items, preparing GRNs(Good Receipt Notes) & updating stocks &\nvarious reports .\nFINANCE & ACCOUNTING MODULE\n• General Ledger (GL) Management\n• Responsible for the whole inflow & outflow of money/capital • keeps track\nof all account related transactions like expenditures, accounts payable,\naccounts receivable, Balance sheet, account ledgers, budgeting, bank\nstatements ,payment receipts,\n• Tax Management\nCUSTOMER RELATIONSHIP', '2026-11-30 16:36:47'),
(186, 8, 'ac99294f836aa1b529f999c4d5bd0f3239467afba59ebc1312f1f602d3f031b3', 'Page 25:\nMANAGEMENT (CRM) MODULE\n• helps to boost the sales performance through better customer service &\nestablishing the healthy relationship with customers\n• helps to manage & track detailed information of the customer like\ncommunication history ,calls, meetings, details of purchases made by\ncustomer, contract duration etc.\n• Marketing campaigns and customer history\nENGINEERING / MANUFACTURING /\nPRODUCTION MODULE\n• help for manufacturing industry for delivering product. •', '2026-11-30 16:36:47'),
(187, 8, 'd7d88815e5b94cb6486cd2630db7a69b0a9a816086510dbe53560886118e6005', 'Page 26:\nFunctionalities includes production planning and scheduling, machine\nscheduling, raw material usage,(Bill of material)preparation, track daily\nproduction progress production forecasting & actual production\nreporting.\n• Quality control\nSUPPLY CHAIN MANAGEMENT (SCM)\n• manages the flow of product items or goods from manufacturer to consumer & consumer to manufacturer.\n• Common roles involved are manufacturer, Super Stockiest,\nStockiest, distributors, retailers etc\n• involves demand & supply management , sales returns & replacing', '2026-11-30 16:36:47'),
(188, 8, 'aec03e8746ccb0594738dce9bc7b9f7e76137a055dcc2148751394c254d23cc3', 'Page 27:\nprocess, shipping/logistics & transportation tracking etc. • Supplier\ncollaboration\nQUALITY MANAGEMENT MODULE\n- ensures that products, materials, and processes meet defined quality standards\nand regulatory requirements, and it ties quality data directly into purchasing,\nproduction, inventory, and sales.\nCore Purpose:\n• Quality Planning\n• Quality Inspections and controls, audits, and compliance\ntracking • Supplier quality management\n• Non-conformance and defect management\n• Corrective and preventive action management\n• Batch and lot traceability', '2026-11-30 16:36:47'),
(189, 8, 'a9ef775e38efdccc1b41b0d522d6c519a3841e3f42fb52caa2f8bded123ffe11', 'Page 28:\nPLANT / ASSET MAINTENANCE MODULE\n- keeps a company’s physical equipment and facilities running reliably and cost-effectively, by\nplanning, scheduling, executing, and recording all maintenance work within the same system that\nhandles purchasing, inventory, finance, and production.\nCore Purpose:\n• Asset and equipment registry\n• Preventive and corrective maintenance\n• Corrective and breakdown maintenance\n• Predictive and condition-based maintenance\n• Work order management\n• Equipment history, Spare parts and materials management\n• Labor and resource planning\n• Cost tracking\n• Compliance and safety', '2026-11-30 16:36:47'),
(190, 8, '0a83932cc08e3a880c15d67e8e96286227158b815bd19ed952cf11cfe93ae4a1', 'Page 29:\nFEATURES OF ERP SERVICES\n• Helps in streamlining Business Process and\nWorkflows • Provides better customer support and\nservices\n• Gain real time data from various departments allowing quick and\npowerful decision making\n• Reduce paper work, duplication of entries and manual entries.\nERP IMPLEMENTATION APPROACHES\n1. The Big Bang – install a single ERP system across the entire organization, All\nmodules, all departments, and all locations go live on a single cutover date,', '2026-11-30 16:36:47'),
(191, 8, '0084d5b95a8690330c6af11f09f047bd4b09ec1251ba576d579d9306173c26b3', 'Page 30:\nand the old systems are retired.\n2. Franchising – Independent ERP systems are installed in different units linked\nby common processes, e.g., bookkeeping.\n3. Slam Dunk – install one or several ERP modules for phased implementation\nof key business processes.\nMAJOR ERP VENDORS', '2026-11-30 16:36:47'),
(192, 8, 'bbd7428da3fde1cba1e77d61ed1c70cbe6b0ed78140d0b74176d7f2f6191cab4', 'Page 31:\nOTHER ERP VENDORS', '2026-11-30 16:36:47'),
(193, 8, '3962d4c8b0dcce34778b4655f3642f6fbf741ea44f811429a8fb185f5af9e3f7', 'Page 32:\n• Infor\n• Sage Intacct\n• Epicor\n• Odoo Enterprise\n• Acumatica\n• ITG Philippines Inc.\n• Fasttrack Solutions Inc.\n• Delaware Consulting Philippines\n• CloudTech Philippines & Hooman Design Corporation\nINDUSTRY-SPECIFIC ERP SYSTEMS', '2026-11-30 16:36:47'),
(194, 8, '910b63df880e331cf58e8ac557918d6f45dd9da26f551babe06d15d506808753', 'Page 33:\n• Plex Systems (Manufacturing)\n• IFS (Aerospace, Defense, Field Service)\n• Syspro (Industrial & manufacturing)\n• JD Edwards (Oracle) (Construction,\nmanufacturing) • Deltek (Project-based\norganizations)\nERP PROVIDER IN THE PHILIPPINES\n• HashMicro\n• Tech One Global (Philippines)', '2026-11-30 16:36:47'),
(195, 8, '00069d72c0a8f024b2edf4cf26a70499d97fdab777e6ff8eb77457780338b99f', 'Page 34:\n• QNE Software Philippines, Inc.\n• JSI (JSI ERIC ERP)\n• Yokogawa Philippines\nERP MARKET SHARE', '2026-11-30 16:36:47'),
(196, 8, 'b0ce81987d4dfd354af342c49a3c9946bf8d2fe41312628d96f52a401b43d3ca', 'Page 35:\nSource : http://www.businessnsoftware.com', '2026-11-30 16:36:47'),
(197, 8, '89a12459033beb7e028721596ea733154e6e7be3565dcd30e693ca46ac271067', 'Page 36:\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\nBusiness Tier\nSmall Business (1–50 users)\nAverage Total\nInvestment Range\n$25,000 – $150,000\nCommon System Examples\nOdoo, ERPNext, SAP Business\nOne\nMid-Market (51–500 users) $150,000 – $750,000 NetSuite, MS Dynamics 365\nBusiness Central, Acumatica\nEnterprise (500+ users) $1,000,000 – $10,000,000+ SAP S/4HANA, Oracle Cloud ERP\n\nHOW MUCH DOES AN ERP PACKAGE\nCOST?', '2026-11-30 16:36:47'),
(198, 8, '3d6caaeb88bcdb324ad8d7a731ac9d6cc3e18bba7bfff7e2ac0a4c4bd29fe650', 'Page 37:\n• Cost includes several factors\no ERP software\no New Hardware and infrastructure\no Vendor tier\no Software licensing and subscription\no Consultants’ and analysts’ fees\no Time for Implementation and Heavy Customization\no Integration, data migration\no Project complexity and scope\no On-going maintenance and support\no Training and change management\nWHAT RETURN CAN BE EXPECTED\nFROM AN ERP INVESTMENT?\n• Lower operating costs - less manual work, fewer spreadsheets, and less', '2026-11-30 16:36:47'),
(199, 8, '7e380096238586e06ac0b02109659e518c090b4e4cd1db1176ef9692add78429', 'Page 38:\nduplicated data entry\n• Savings in operations expense\n– One study indicated that 33% of companies say costs savings in sales order management, and\n34% of companies said their ERP systems significantly reduced their personnel needs\n• More sales can be generated every month\n• Competitive advantage\n• Save personnel, suppliers, distributors, and customers much frustration •\nBetter collaboration - every department working from the same data • Faster\ndecision making because of the major source of business intelligence\nKEY TAKEAWAYS\n• Enterprise Resource Planning (ERP) is an integrated information system\nthat enables organizations to manage and coordinate their major\nbusiness processes through interconnected modules and shared data.', '2026-11-30 16:36:47'),
(200, 8, '408d5f89ffad5be1db298ea2c18cbf49bcfb7fa103d71d2435563744b0e2cac1', 'Page 39:\n• Remember that Business Intelligence does not begin with charts, graphs,\nor dashboards. It begins with understanding the data, where it originates,\nhow it is collected, and what it represents.\n• ERP systems provide an important foundation by integrating data from\ndifferent business functions.\nEND OF LESSON\nQUIZ NO. 1\n1. An inventory module keep tracks on the stack of items and ___________\n2. Functionalities includes production planning, machine scheduling, raw\nmaterial usage,(Bill of material)preparation, track daily production progress\nproduction forecasting & actual production reporting.\n3. Popular ERP system for aerospace, defense and field service. 4. A system', '2026-11-30 16:36:47'),
(201, 8, 'a6d9a758912e21d011c55cfb16f213540b93449a77c9f56453bd95e1ec816163', 'Page 40:\nin 1970 that focuses on manufacturing of products in inventory system.\n5-7) 3 Examples of Specific ERP System\n8-9) Give at least two ERP Provider in the Philippines\n10) Give one reason why ERP is too expensive\nANSWER KEY\n1. Inventory Module\n2. Production / eng module\n3. ERP\n4. Purchase Module\n5. The big bang\n6. Franchising\n7. Slam dunk\n8. MS', '2026-11-30 16:36:48'),
(202, 8, '6c450ba34f7d5383b5d1f95797395f8c842d3951f13004a9a42297e6ed554ccd', 'Page 41:\n9. Sap\n10', '2026-11-30 16:36:48'),
(203, 7, 'ee09e21c5fe6d1c89718f5b890bb1af49196f6d88e8c4179b5832932812095b2', 'Page 1:\nSample Lesson: Photosynthesis | Page 1\nPhotosynthesis: How Plants Make Food\nGrade 7 Science | Sample Lesson | Estimated time: 45 minutes\nLearning Objectives\nBy the end of this lesson, students will be able to:\n Define photosynthesis and explain why it is important.\n Identify the inputs and outputs of photosynthesis.\n Describe the role of chloroplasts and chlorophyll.\n Write the word equation for photosynthesis.\n1. What Is Photosynthesis?\nPhotosynthesis is the process by which green plants, algae, and some bacteria use sunlight to turn\nwater and carbon dioxide into glucose (a sugar) and oxygen. The word comes from the Greek\nphoto (light) and synthesis (putting together).\nAlmost all life on Earth depends on photosynthesis. It provides the oxygen we breathe and forms\nthe base of nearly every food chain.\n2. Key Vocabulary\nTerm Meaning\nChlorophyll The green pigment that absorbs sunlight\nChloroplast The part of a plant cell where photosynthesis happens\nGlucose A simple sugar the plant uses for energy\nStomata Tiny pores on leaves that let gases in and out\nProducer An organism that makes its own food', '2026-12-06 11:36:40'),
(204, 7, '671c83e49b0a62adc424434dc2530efc8f315509cfd36ccd755ff67446703a1c', 'Page 2:\nSample Lesson: Photosynthesis | Page 2\n3. The Photosynthesis Equation\nWord equation:\nCarbon dioxide + Water + Light energy ® Glucose + Oxygen\nChemical equation:\n6CO2 + 6H2O + light ® C6H12O6 + 6O2\n4. How It Works\nPhotosynthesis happens in a few simple steps:\n1 Roots absorb water from the soil and send it up to the leaves.\n2 Stomata let carbon dioxide enter the leaf from the air.\n3 Chlorophyll in the chloroplasts captures sunlight.\n4 The plant uses that energy to convert water and carbon dioxide into glucose.\n5 Oxygen is released into the air through the stomata.\n5. Factors That Affect Photosynthesis\n Light intensity: more light usually means faster photosynthesis, up to a limit.\n Carbon dioxide level: more CO2 can increase the rate.\n Temperature: enzymes work best at moderate temperatures; extreme heat slows the process.\n Water supply: a shortage causes stomata to close, reducing CO2 intake.', '2026-12-06 11:36:40'),
(205, 7, '19aa9587b96e541a30e5026ec4b3d3750261cfc8e7a01c4a7dc2305fb480fc1d', 'Page 3:\nSample Lesson: Photosynthesis | Page 3\nQuick Check Quiz\n1. What gas do plants take in for photosynthesis?\n_______________________________________________\n2. Which pigment makes leaves green?\n_______________________________________________\n3. Where in the cell does photosynthesis occur?\n_______________________________________________\n4. What are the two products of photosynthesis?\n_______________________________________________\n5. Name one factor that affects the rate of photosynthesis.\n_______________________________________________\nAnswer Key\n1. Carbon dioxide\n2. Chlorophyll\n3. Chloroplasts\n4. Glucose and oxygen\n5. Light, CO2, temperature, or water\nSummary\nPhotosynthesis lets plants convert light energy into chemical energy stored in glucose, releasing\noxygen as a by-product. It depends on sunlight, water, carbon dioxide, and chlorophyll, and it\nsupports almost all life on Earth.', '2026-12-06 11:36:40');
INSERT INTO `knowledge_chunks` (`id`, `user_id`, `content_hash`, `content`, `created_at`) VALUES
(206, 7, '00108e5666a25007aaee8427660b45d8e2139388bfb0c9564ebb53908872b5eb', '# Lesson: Understanding Network Security\n\n**Subject:** Information Technology\n**Topic:** Network Security Fundamentals\n**Lesson Level:** Beginner\n\n## 1. Introduction to Network Security\n\nNetwork security refers to the practices, technologies, and policies used to protect computer networks from unauthorized access, misuse, modification, and destruction. It aims to maintain the confidentiality, integrity, and availability of information transmitted across a network.\n\nOrganizations rely on network security to protect sensitive information, prevent cyberattacks, and ensure that their computer systems remain operational. Without proper security measures, attackers may gain access to private data, disrupt services, or use compromised devices to attack other systems.\n\n## 2. Objectives of Network Security\n\nNetwork security focuses on three major objectives:\n\n### 2.1 Confidentiality\n\nConfidentiality ensures that information is accessible only to authorized individuals or systems. It prevents unauthorized users from viewing sensitive information.\n\nFor example, a university uses passwords and access permissions to ensure that only authorized personnel can view student records.\n\n### 2.2 Integrity\n\nIntegrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person.\n\nFor example, a banking system must protect transaction records from unauthorized modification to maintain accurate account balances.\n\n### 2.3 Availability\n\nAvailability ensures that network resources and information remain accessible to authorized users whenever needed.\n\nFor example, an online learning platform must remain accessible to students and instructors during scheduled classes and examinations.\n\nThese three objectives are commonly known as the CIA Triad: Confidentiality, Integrity, and Availability.\n\n## 3. Common Network Security Threats\n\nA network security threat is any potential danger that may compromise a network or its information.\n\n### 3.1 Malware\n\nMalware is malicious software designed to damage, disrupt, or gain unauthorized access to computer systems. Common types include viruses, worms, ransomware, and spyware.\n\nA virus attaches itself to legitimate files or programs and may spread when the infected file is executed. A worm can independently replicate and spread across networks. Ransomware encrypts a victim\'s files and demands payment for their recovery. Spyware secretly collects information about a user\'s activities.\n\n### 3.2 Phishing\n\nPhishing is a social engineering technique in which attackers impersonate trusted individuals or organizations to trick users into revealing confidential information.\n\nA phishing message may contain a fake login page that looks similar to a legitimate website. When a user enters their credentials, the attacker may capture the information.\n\n### 3.3 Denial-of-Service Attack\n\nA Denial-of-Service (DoS) attack attempts to make a network service or computer system unavailable by overwhelming it with excessive requests or traffic.\n\nA Distributed Denial-of-Service (DDoS) attack uses multiple compromised devices to send traffic toward a target simultaneously.\n\n### 3.4 Man-in-the-Middle Attack\n\nA Man-in-the-Middle (MitM) attack occurs when an attacker secretly intercepts or potentially modifies communication between two parties.\n\nFor example, an attacker may exploit an unsecured public Wi-Fi connection to intercept information exchanged between a user and a website.\n\n## 4. Network Security Devices and Technologies\n\nSeveral devices and technologies help protect computer networks.\n\n### 4.1 Firewall\n\nA firewall is a security system that monitors and controls incoming and outgoing network traffic based on predefined security rules.\n\nIt can block unauthorized connections while allowing legitimate communication. Firewalls may be implemented as hardware devices, software applications, or cloud-based services.\n\n### 4.2 Antivirus Software\n\nAntivirus software detects, prevents, and removes malicious software. It commonly uses signature-based detection, behavioral analysis, and other techniques to identify potential threats.\n\nRegular updates are important because new malware variants appear continuously.\n\n### 4.3 Intrusion Detection System (IDS)\n\nAn Intrusion Detection System monitors network or system activities to identify suspicious behavior or possible security violations.\n\nAn IDS primarily detects and alerts administrators about potential threats. It does not necessarily block the detected activity.\n\n### 4.4 Intrusion Prevention System (IPS)\n\nAn Intrusion Prevention System monitors network traffic and can automatically take action to prevent detected threats.\n\nUnlike an IDS, which focuses on detection and alerts, an IPS can block malicious traffic or terminate suspicious connections.\n\n## 5. Network Security Practices\n\nOrganizations and individual users can reduce security risks by following proper network security practices.\n\n**Use strong passwords.** Passwords should be difficult to guess and should not be reused across multiple accounts. Multi-factor authentication provides an additional layer of protection.\n\n**Keep software updated.** Operating systems, applications, and network devices should receive security updates to address known vulnerabilities.\n\n**Use encryption.** Encryption converts readable information into an encoded format that can only be understood by authorized parties with the appropriate decryption key.\n\n**Secure wireless networks.** Wi-Fi networks should use modern security protocols, strong passwords, and appropriate access restrictions.\n\n**Perform regular backups.** Backups help restore important information when files are lost, damaged, or encrypted by ransomware.\n\n**Monitor network activity.** Regular monitoring can help administrators identify unusual traffic patterns and suspicious connections.\n\n## 6. Importance of Network Security', '2026-12-14 17:48:55'),
(207, 7, 'edec30a7071457a3f71598c0289e669da3b9e080293c0b47fbd031b6ad69802b', 'Network security is important because modern organizations depend on digital communication and information systems. A security incident can result in financial losses, privacy violations, operational disruptions, and damage to an organization\'s reputation.\n\nEducational institutions use network security to protect student information and learning platforms. Businesses use it to secure customer records, financial transactions, and internal communications. Government agencies use it to protect sensitive public information and essential services.\n\nEffective network security requires a combination of technology, security policies, user awareness, and continuous monitoring.\n\n## 7. Conclusion\n\nNetwork security protects computer networks and the information transmitted through them. Its primary objectives are confidentiality, integrity, and availability. Threats such as malware, phishing, DoS attacks, and MitM attacks can compromise network resources. Firewalls, antivirus software, IDS, and IPS help detect and prevent these threats.\n\nBy applying strong authentication, software updates, encryption, secure wireless configurations, and regular backups, individuals and organizations can reduce security risks and maintain safer network environments.\n\n## References for Further Reading\n\n- National Institute of Standards and Technology (NIST): Cybersecurity Framework.\n- Cybersecurity and Infrastructure Security Agency (CISA): Cybersecurity Best Practices.\n- Cisco Networking Academy: Introduction to Cybersecurity.', '2026-12-14 17:48:55'),
(208, 7, 'c2781c6b1b376ae7c48786273064a6bf47f5299b0728ca9341f12a4f6dcd68b2', '# **MATHEMATICS LESSON**\n\n## **Topic: Linear Equations in One Variable**\n\n### **1. Introduction**\n\nA linear equation in one variable is a mathematical statement that contains an unknown value, usually represented by a letter such as \\\\(x\\\\), and has an equal sign.\n\nThe highest exponent of the variable in a linear equation is 1.\n\nExamples:\n\n- \\\\(x + 5 = 12\\\\)\n- \\\\(2x = 16\\\\)\n- \\\\(3x - 4 = 11\\\\)\n- \\\\(5x + 2 = 22\\\\)\n\nThe goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\n\n### **2. Basic Properties of Equality**\n\nWhen solving equations, the same operation must be performed on both sides to maintain equality.\n\n**Addition Property**\n\nAdding the same number to both sides of an equation does not change its equality.\n\nExample:\n\n\\\\[ x - 4 = 10 \\\\]\n\nAdd 4 to both sides:\n\n\\\\[ x - 4 + 4 = 10 + 4 \\\\]\n\n\\\\[ x = 14 \\\\]\n\n**Subtraction Property**\n\nSubtracting the same number from both sides maintains equality.\n\nExample:\n\n\\\\[ x + 7 = 15 \\\\]\n\nSubtract 7 from both sides:\n\n\\\\[ x + 7 - 7 = 15 - 7 \\\\]\n\n\\\\[ x = 8 \\\\]\n\n**Multiplication Property**\n\nMultiplying both sides by the same number maintains equality.\n\nExample:\n\n\\\\[ \\frac{x}{3} = 6 \\\\]\n\nMultiply both sides by 3:\n\n\\\\[ x = 6(3) \\\\]\n\n\\\\[ x = 18 \\\\]\n\n**Division Property**\n\nDividing both sides by the same nonzero number maintains equality.\n\nExample:\n\n\\\\[ 4x = 20 \\\\]\n\nDivide both sides by 4:\n\n\\\\[ \\frac{4x}{4} = \\frac{20}{4} \\\\]\n\n\\\\[ x = 5 \\\\]\n\n### **3. Steps in Solving Linear Equations**\n\nFollow these steps when solving a linear equation:\n\n1. Simplify both sides by combining like terms, if necessary.\n2. Move variable terms to one side of the equation.\n3. Move constant terms to the opposite side.\n4. Divide or multiply to isolate the variable.\n5. Check the answer by substituting the value into the original equation.\n\n### **4. Solving Linear Equations with Examples**\n\n**Example 1: Basic Linear Equation**\n\nSolve:\n\n\\\\[ 2x + 5 = 17 \\\\]\n\nStep 1: Subtract 5 from both sides.\n\n\\\\[ 2x = 17 - 5 \\\\]\n\nStep 2: Simplify.\n\n\\\\[ 2x = 12 \\\\]\n\nStep 3: Divide both sides by 2.\n\n\\\\[ x = \\frac{12}{2} \\\\]\n\nFinal Answer:\n\n\\\\[ \\boxed{x = 6} \\\\]\n\n**Example 2: Equation with Variables on Both Sides**\n\nSolve:\n\n\\\\[ 5x + 3 = 2x + 15 \\\\]\n\nStep 1: Subtract \\\\(2x\\\\) from both sides.\n\n\\\\[ 5x - 2x + 3 = 15 \\\\]\n\nStep 2: Simplify.\n\n\\\\[ 3x + 3 = 15 \\\\]\n\nStep 3: Subtract 3 from both sides.\n\n\\\\[ 3x = 12 \\\\]\n\nStep 4: Divide both sides by 3.\n\n\\\\[ x = 4 \\\\]\n\nFinal Answer:\n\n\\\\[ \\boxed{x = 4} \\\\]\n\n**Example 3: Equation with Parentheses**\n\nSolve:\n\n\\\\[ 3(x + 2) = 18 \\\\]\n\nStep 1: Apply the distributive property.\n\n\\\\[ 3x + 6 = 18 \\\\]\n\nStep 2: Subtract 6 from both sides.\n\n\\\\[ 3x = 12 \\\\]\n\nStep 3: Divide both sides by 3.\n\n\\\\[ x = 4 \\\\]\n\nFinal Answer:\n\n\\\\[ \\boxed{x = 4} \\\\]\n\n### **5. Checking the Solution**\n\nA solution can be verified by substituting the value of the variable into the original equation.\n\nGiven:\n\n\\\\[ 2x + 5 = 17 \\\\]\n\nSubstitute \\\\(x = 6\\\\):\n\n\\\\[ 2(6) + 5 = 17 \\\\]\n\n\\\\[ 12 + 5 = 17 \\\\]\n\n\\\\[ 17 = 17 \\\\]\n\nSince both sides are equal, the solution is correct.\n\n### **6. Applications of Linear Equations in Real Life**\n\nLinear equations are used in different real-life situations, including:\n\n- **Shopping:** Calculating the price of items when the total cost is known.\n- **Budgeting:** Determining how much money remains after expenses.\n- **Transportation:** Calculating travel costs based on distance or fixed fees.\n- **Education:** Solving mathematical problems involving unknown quantities.\n- **Business:** Determining costs, revenue, and basic profit calculations.\n\n**Example:**\n\nA student buys 3 identical notebooks for ₱90. How much does each notebook cost?\n\nLet \\\\(x\\\\) represent the price of one notebook.\n\n\\\\[ 3x = 90 \\\\]\n\nDivide both sides by 3:\n\n\\\\[ x = 30 \\\\]\n\nTherefore, each notebook costs ₱30.\n\n### **7. Summary**\n\nA linear equation in one variable is an equation whose variable has a highest exponent of 1. Its main purpose is to determine the unknown value that makes the equation true.\n\nThe properties of equality allow mathematical operations to be performed on both sides without changing the equation\'s balance. By applying addition, subtraction, multiplication, and division correctly, linear equations can be solved systematically.\n\nUnderstanding linear equations provides a foundation for more advanced mathematical topics, including algebra, functions, and problem-solving applications.', '2026-12-15 18:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `raw_text` longtext DEFAULT NULL,
  `content_hash` char(64) DEFAULT NULL,
  `normalized_content_hash` char(64) DEFAULT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `topic_group_id` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(2, 1, 'Law', 'Slide 1:\nETHICS · FOUNDATIONS OF MORAL VALUATION\nChapter Three\nNATURAL LAW\nThomas Aquinas · The Greek Heritage · The Essence and Varieties of Law\nBased on Summa Theologiae, I–II, Questions 90–94\n\nSlide 2:\nWhat You Will Learn in This Chapter\nChapter 3 · Natural Law\n2\nThree learning outcomes guide this chapter.\n01\nTrace the synthesis:\nhow Aquinas fused Christian faith with Greek philosophy into a rational ethics.\n02\nDistinguish four laws:\nEternal, Natural, Human, and Divine — and how each relates to the others.\n03\nApply the precepts:\nuse natural-law reasoning to judge concrete moral and legal issues.\n\nSlide 3:\nWhat Does “Natural” Actually Mean?\nChapter 3 · Natural Law\n3\nBefore Aquinas, we must clear up a word we use too loosely.\nEveryday appeals to “nature”\n•\n“It’s only natural”\n— used to excuse or accept behavior.\n•\n“That’s unnatural”\n— used to condemn it.\n•\nConfused meanings:\nraw instinct, animal behavior, cultural habit, or whatever feels spontaneous.\n•\nProblem:\nif “natural” just means “what happens,” it cannot tell us what is right.\nAquinas’s answer\n“Natural” does not mean “whatever occurs.” It means\nwhat fulfills the kind of being we are\n— rational creatures ordered toward a proper end. Morality follows from our nature, not against it.\n\nSlide 4:\nThomas Aquinas: Faith Meets Reason\nChapter 3 · Natural Law\n4\n1225 – 1274\nDominican friar, theologian, and philosopher. Called the “Doctor of the Church.” His masterwork is the\nSumma Theologiae\n.\nHis core vision\n•\nWe are created by God\nand ordered to return to God.\n•\nEthics is not blind obedience\n— it follows from reason built into our nature.\n•\nHe synthesized\nChristian revelation with Greek philosophy, especially Plato and Aristotle.\n•\nBecause God designed human nature,\nacting morally means acting in accord with who we truly are.\n\nSlide 5:\nThe Greek Heritage I: Plato and the Good\nChapter 3 · Natural Law\n5\nFor Plato, all reality flows from and returns to the Good.\nPlato’s Republic:\nthe Form of the Good is the source of all truth and being.\nNeoplatonists:\nthe One flows into all reality.\nAquinas adapts it:\nGod is the Good itself — source and goal of every creature. Every being has a built-in purpose.\nThe Good\n(God)\nAll beings exist\nReflect God’s goodness\nStrive toward their end\n\nSlide 6:\nThe Greek Heritage II: Aristotle’s Four Causes\nChapter 3 · Natural Law\n6\nTo understand a thing fully, ask four questions about it.\nCause\nQuestion it answers\nExample: an acorn\nMaterial\nWhat is it made of?\nWoody tissue, water, nutrients\nFormal\nWhat is its nature or essence?\nThe structure of an oak seed\nEfficient\nWhat brought it about?\nThe parent oak tree\nFinal\nWhat is its end or purpose?\nTo grow into a mature oak\nPotency and Act:\nthings develop toward fulfilling their nature. For Aquinas, God is both the First Cause (source) and the Final Cause (goal) of all. Our final end is happiness, ultimately found in God.\n\nSlide 7:\nThe Synthesis: Creation Is Ordered\nChapter 3 · Natural Law\n7\nPlato’s Good + Aristotle’s purpose + Christian creation = a moral universe.\nGod creates\nout of love\nEach being has a\ndeterminate nature\nHumans are\nrational beings\nReturn\nto God\n•\nAll things are good by participation\nin God’s goodness.\n•\nOur uniqueness:\nwe reach fulfillment through knowing and loving God, freely and rationally.\n•\nDivine Providence\nguides all things toward their proper end — including us.\n\nSlide 8:\nThe Essence of Law: Four Marks\nChapter 3 · Natural Law\n8\n“An ordinance of reason for the common good, made by authority, and promulgated.”\n1\nOrdinance of reason.\nLaw is rational, not the arbitrary will of the powerful.\n2\nFor the common good.\nIt serves the flourishing of the whole community, not private interest.\n3\nMade by legitimate authority.\nOnly those charged with care of the community may make law.\n4\nPromulgated.\nIt must be made known; a secret rule cannot bind anyone.\n\nSlide 9:\nFour Kinds of Law, in Order\nChapter 3 · Natural Law\n9\nAll law shares the same essence; they differ in source and scope.\nType of Law\nSource\nScope and Character\nEternal Law\nGod’s divine wisdom\nGoverns all creation; fully known only to God\nNatural Law\nRational participation in Eternal Law\nUniversal; accessible to all through reason\nHuman Law\nLegitimate human authority\nSpecific rules for a community; must be just\nDivine Law\nGod’s revelation in Scripture\nGuides us to our supernatural end; complements reason\n\nSlide 10:\nEternal Law: God’s Plan for All Things\nChapter 3 · Natural Law\n10\n•\nThe divine wisdom\nordering all reality toward its end.\n•\nFully known only to God.\n•\nEvery being follows it\n— stones by gravity, animals by instinct.\n•\nHuman beings are unique:\nwe understand and freely choose our path, rather than being pushed by nature alone.\n•\nThat rational, free participation\nis the door to Natural Law.\nDivine\nWisdom\n\nSlide 11:\nNatural Law: Written in Our Nature\nChapter 3 · Natural Law\n11\n“Participation in eternal law by rational creatures.” Universal — no faith required.\n1 · Preserve Life\nTo exist and protect oneself. Shared by all substances.\n2 · Reproduce & Nurture\nTo have and raise children. Shared with the animals.\n3 · Truth & Community\nTo know truth, especially about God, and live in society. Uniquely human.\nReason governs all:\nlower inclinations never simply “rule.” Reason orders them toward the human good.\n\nSlide 12:\nApplying the Precepts\nChapter 3 · Natural Law\n12\nFrom general principle to concrete judgment.\nPrecept\nActs that support it\nActs that violate it\nPreserve life\nHealth care, self-defense, aid to the vulnerable\nMurder, suicide, reckless harm\nReproduce & nurture\nFamily life, care and education of children\nActs that deliberately frustrate or reject this good\nSeek truth & community\nEducation, honesty, justice, friendship, citizenship\nDeception, fraud, isolation, contempt for others\n\nSlide 13:\nHuman Law: Rules for a Concrete Community\nChapter 3 · Natural Law\n13\n•\nDerives from Natural Law\n— it makes general principles concrete.\n•\nExamples:\ntraffic rules, property laws, contract standards, criminal codes.\n•\nPurpose:\nmaintain order and enable shared flourishing.\n•\nValid only if just:\naligned with the common good and with Natural Law.\n•\n“An unjust law is no law at all”\n— it binds in conscience only to avoid greater scandal.\nTest of a true law\nDoes it serve the common good?\nDoes it come from legitimate authority?\nDoes it exceed that authority’s power?\nIs it promulgated and knowable?\n\nSlide 14:\nDivine Law: Our Supernatural End\nChapter 3 · Natural Law\n14\nGiven through revelation — beyond what reason alone can reach.\nWhat it adds\n•\nGuides us to eternal happiness\nwith God — our final, supernatural goal.\n•\nExamples:\nthe Ten Commandments, the teachings of Christ.\n•\nRequires faith and revelation,\nnot reason alone.\nHow it relates to Natural Law\n•\nComplements, never contradicts,\nNatural Law.\n•\nNatural law:\naccessible to all people, all times.\n•\nDivine law:\nlifts reason higher, toward union with God.\n\nSlide 15:\nWhy Natural Law Matters Today\nChapter 3 · Natural Law\n15\nA universal foundation.\nShared human nature means shared moral standards across cultures.\nAn objective basis.\nMorality is not just preference, culture, or power.\nA critique of injustice.\nEven a government’s laws can be judged against what is truly human.\nA bridge for dialogue.\nBelievers and non-believers can reason together.\nKey takeaways\n•\nAquinas fuses\nGreek philosophy and Christian faith into a rational ethics.\n•\nFour levels of law:\nEternal → Natural → Human; Divine complements.\n•\nNatural Law =\nuniversal principles known through reason.\n•\nThree core inclinations:\nlife, reproduction, truth & community.\n•\nUnjust human laws\nlack moral authority.\n\nSlide 16:\nDiscussion Questions\n1.\nCan “natural” be defined without reference to God? Why or why not?\n2.\nGive one human law that supports Natural Law — and one that contradicts it.\n3.\nIs preserving life always the highest priority? Explain your reasoning.\n4.\nHow does “reason rules the inclinations” apply to a personal choice you face?\n5.\nCan Natural Law resolve moral disagreements between cultures? How?\nThank you. Next: Chapter 4 — Deontology.\nReference: Summa Theologiae, I–II, Questions 90–94 · Ethics: Foundations of Moral Valuation', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, 1, '2026-10-12 05:02:40');
INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(3, 1, 'Fil', 'Slide 1:\nPAGPAPAHAYAG SA TEKNIKAL-PROPESYONAL NA LARANG\nPANGKAT LIMA\n\nSlide 2:\nLearning Competencies\n1.\nNaipaliliwanag\nang\nmga\nelemento\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n2.\nNasusuri\nang\nmga\nsalik\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n.\n\nSlide 3:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n1.\nKalinawan\nKahulugan\n:\nAng\nkalinawan\nay\nnangangahulugang\nang\nmensahe\nay\nmadaling\nmaintindihan\nng target\nna\nmambabasa\no\ntagapakinig\n.\nKahalagahan\n:\n•\nNaiiwasan\nang\nkalituhan\nat\nmaling\ninterpretasyon\n.\n•Mas\nmadaling\nnauunawaan\nang\nimpormasyon\n.\n\nSlide 4:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Gumamit ng simpleng salita.\n•Iwasan ang malabo o hindi direktang pahayag.\n•Gumamit ng konkretong halimbawa.\nHalimbawa:\nSa halip na “Ipasa mo agad,” sabihin ang “Ipasa ang report bago mag-3:00 PM.”\n\nSlide 5:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n2. Organisasyon\nKahulugan:\nAng organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\nKahalagahan:\n•Mas madaling nasusundan ang mensahe.\n•Nagiging maayos ang daloy ng mga ideya.\n\nSlide 6:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod.\n•Gumamit ng malinaw na simula, katawan, at konklusyon.\nHalimbawa:\nSa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.\n\nSlide 7:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n3. Tiwala sa Sarili\nKahulugan:\nAng tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nKahalagahan:\n•Nagiging mas kapani-paniwala ang tagapagsalita.\n•Nakakatulong upang maipahayag nang maayos ang kaalaman.\n\nSlide 8:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Magkaroon ng sapat na kaalaman sa paksa.\n•Maghanda bago magsalita.\n•Magsanay sa pagpapahayag.\nHalimbawa:\nSa job interview, kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.\n\nSlide 9:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n4. Target Awdyens\nKahulugan:\nAng target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\nKahalagahan:\n•Nagiging mas angkop ang paraan ng pagpapahayag.\n•Mas madaling nauunawaan ng awdyens ang mensahe.\n\nSlide 10:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Alamin kung sino ang iyong awdyens.\n•Iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman.\nHalimbawa:\nSa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.\n\nSlide 11:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n5. Teknikal na Katumpakan\nKahulugan:\nAng teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\nKahalagahan:\n•Pinapanatili ang kredibilidad ng tagapagsalita.\n•Naiiwasan ang maling impormasyon.\n•Nagiging mapagkakatiwalaan ang presentasyon.\n\nSlide 12:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Suriin ang mga datos at impormasyon bago gamitin.\n•Gumamit ng tamang terminolohiya.\n•Tiyaking walang maling detalye.\nHalimbawa:\nSa isang business proposal, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.\n\nSlide 13:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMga Salik\nsa\nPagpapahayag\nsa\nTeknikal-Propesyonal\nna\nLarang\nKabilang\nsa\nmga\nsitwasyong\nnangangailangan\nng\nepektibong\nteknikal-propesyonal\nna\npagpapahayag\nang:\n•Elevator Pitch\n•\nPagpapakilala\nng\nSarili\nsa\nPanayam\n•\nPagsasalitang\nPampubliko\n•\nNegosasyon\n•\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\n•\nWastong\nFeedback\n•\nKonstruktibong\nKritika\n•\nPresentasyon\nng\nProdukto\no Proposal\n•Call to Action\n\nSlide 14:\nMGA SALIK SA PAGPAPAHAYAG\n.\nElevator Pitch\nKahulugan\n:\nAng elevator pitch ay\nisang\nmaikling\npagpapakilala\nng\nsarili\n,\nprodukto\n,\nserbisyo\n, o\nideya\nna\nnaglalayong\nmakuha\nagad\nang\natensyon\nng\nkausap\n.\nMahahalagang\nBahagi\n:\n•Hook –\nnakakakuha\nng\natensyon\n.\n•\nPagpapakilala\n–\nipinapakilala\nang\nsarili\no\nideya\n.\n\nSlide 15:\nMGA SALIK SA PAGPAPAHAYAG\n.\n•Mensahe – ipinapaliwanag ang mahalagang punto.\n•Call to Action – nagsasabi kung ano ang susunod na hakbang.\nHalimbawa:\nIsang estudyante ang maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.\n\nSlide 16:\nMGA SALIK SA PAGPAPAHAYAG\n.\nPagpapakilala ng Sarili sa Panayam\nKahulugan:\nIto ay propesyonal na pagpapakilala ng aplikante sa isang job interview.\nMaaaring banggitin:\n•Pangalan\n•Edukasyon\n•Kasanayan\n•Karanasan\n•Motibasyon\n\nSlide 17:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMahalaga:\nAng mga impormasyong ibabahagi ay dapat may kaugnayan sa posisyong inaaplayan.\nHalimbawa:\nIpinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.\n\nSlide 18:\nPAGSASALITANG PAMPUBLIKO\n.\nPagsasalitang Pampubliko\nKahulugan:\nIto ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\nKabilang dito ang:\n•Talumpati\n•Presentasyon\n•Pormal na talakayan\n•Para maging epektibo:\n\nSlide 19:\nPAGSASALITANG PAMPUBLIKO\n.\n•Malinaw ang mensahe.\n•Maayos ang organisasyon.\n•Kumpiyansa ang tagapagsalita.\n•Angkop sa target awdyens.\n•Tama ang impormasyon.\nHalimbawa:\nPagbibigay ng teknikal na presentasyon tungkol sa isang produkto o proposal.\n\nSlide 20:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig\n\nSlide 21:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig\n\nSlide 22:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nPakikipag-usap\nng\nisang\nnegosyo\nsa\nsupplier\ntungkol\nsa\npresyo\n,\ndami\n, at\nkondisyon\nng\nprodukto\n.\n\nSlide 23:\nPAGSASALITANG PAMPUBLIKO\n.\nEpektibong\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\nKahulugan\n:\nIto ay\nmaayos\nat\npropesyonal\nna\npagpapalitan\nng\nimpormasyon\nsa\nloob\nng workplace.\nMahalaga\nang:\n•\nMalinaw\nna\npagpaparating\nng\nmensahe\n•\nAktibong\npakikinig\n•\nSensitibidad\nsa\npangangailangan\nng\nkausap\n•\nMagalang\nat\npropesyonal\nna\npakikitungo\n\nSlide 24:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nMaayos\nna\nipinapaliwanag\nng\nempleyado\nsa\nkliyente\nang\nproseso\nng\nisang\nserbisyo\nat\nsinasagot\nang\nkaniyang\nmga\nkatanungan\n.\n\nSlide 25:\nPAGSASALITANG PAMPUBLIKO\n.\nWastong\nFeedback Gamit ang SBI Framework\nKahulugan\n:\nAng feedback ay\npagbibigay\nng\nkomento\no\nobserbasyon\nupang\nmatulungan\nang\nisang\ntao\nna\nmapabuti\nang\nkaniyang\ngawain\no\npagganap\n.\nSBI Framework\n•S – Situation\nTukuyin\nang\neksaktong\nsitwasyon\no\nokasyon\n.\n•B – Behavior\nIlarawan\nang\ntiyak\nna\nkilos\nna\nnapansin\n.\n•I – Impact\nIpaliwanag\nang\nnaging\nepekto\nng kilos\nsa\ntrabaho\no\ngrupo\n.\n\nSlide 26:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nSa\nhalip\nna\nsabihing\n“Hindi ka\nmaayos\nmagtrabaho\n,”\ntukuyin\nkung\nanong\nkilos ang\nkailangang\nbaguhin\nat\nipaliwanag\nkung\nano\nang\nnaging\nepekto\nnito\n.\n\nSlide 27:\nPAGSASALITANG PAMPUBLIKO\n.\nKonstruktibong Kritik\nKahulugan:\nIto ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\nDapat itong:\n•Tiyak\n•Napapanahon\n•Nakatuon sa kilos o resulta\n•May mungkahing makatutulong\n\nSlide 28:\nPAGSASALITANG PAMPUBLIKO\n.\nDapat iwasan:\nAng personal na pag-atake o pagpuna sa pagkatao ng isang tao.\nHalimbawa:\nSa halip na sabihing “Pangit ang presentation mo,” maaaring sabihin kung anong bahagi ang kailangang ayusin at magbigay ng mungkahi kung paano ito mapapabuti.\n\nSlide 29:\nPAGSASALITANG PAMPUBLIKO\n.\nPresentasyon ng Produkto o Proposal\nLayunin:\nMaipaliwanag ang produkto o proposal nang malinaw at kapani-paniwala sa target na awdyens.\nDapat taglayin ang:\n•Malinaw na mensahe\n•Maayos na organisasyon\n•Kumpiyansa\n•Pag-unawa sa awdyens\n•Teknikal na katumpakan\n\nSlide 30:\nPAGSASALITANG PAMPUBLIKO\n.\nEstruktura:\nSimula → Katawan → Konklusyon\nHalimbawa:\nSa product presentation, ipakilala muna ang produkto, ipaliwanag ang mga katangian at benepisyo nito, at pagkatapos ay magbigay ng konklusyon o call to action.\n\nSlide 31:\nPAGSASALITANG PAMPUBLIKO\n.\nCall to Action\nKahulugan:\nAng call to action ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\nDapat itong:\n•Tiyak\n•Angkop sa sitwasyon\n\nSlide 32:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa:\nSa isang product presentation, maaaring hikayatin ang awdyens na subukan ang produkto, bumili, o makipag-ugnayan para sa karagdagang impormasyon.\n\nSlide 33:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng mga Elemento at Salik\nSa Job Interview:\nGinagamit ang kalinawan, tiwala sa sarili, at target awdyens sa pagpapakilala ng sarili.\nSa Public Speaking:\nMahalaga ang organisasyon, kalinawan, at teknikal na katumpakan.\n\nSlide 34:\nPAGSASALITANG PAMPUBLIKO\n.\nSa Negosasyon:\nKailangan ang kalinawan, aktibong pakikinig, at pag-unawa sa kabilang panig.\nSa Product Presentation:\nPinagsasama ang limang elemento upang maging malinaw at kapani-paniwala ang presentasyon.\n\nSlide 35:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng Lahat ng Elemento\nSa isang propesyonal na sitwasyon, maaaring gamitin nang sabay-sabay ang limang elemento:\n•Kalinawan — madaling maintindihan ang mensahe.\n•Organisasyon — maayos ang daloy ng impormasyon.\n•Tiwala sa Sarili — kumpiyansa sa pagpapahayag.\n\nSlide 36:\nPAGSASALITANG PAMPUBLIKO\n.\n•Target Awdyens — angkop sa tagapakinig.\n•Teknikal na Katumpakan — tama at maaasahan ang impormasyon.\nHalimbawa:\nSa isang proposal presentation, kailangang malinaw ang mensahe, maayos ang pagkakasunod-sunod ng ideya, kumpiyansa ang presenter, angkop sa awdyens, at tama ang mga datos.\n\nSlide 37:\nBUOD\n.\nAng\nepektibong\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\nay\nnakasalalay\nsa\nlimang\npangunahing\nelemento\n:\nKalinawan\n•\nOrganisasyon\n•\nTiwala\nsa\nSarili\n• Target\nAwdyens\n•\nTeknikal\nna\nKatumpakan\n\nSlide 38:\nBUOD\n.\nTandaan na ginagamit ang mga ito sa iba\'t ibang sitwasyon tulad ng:\nElevator Pitch\n• Job Interview\n• Public Speaking\n• Negosasyon\n• Pakikipag-usap\n• Feedback\n• Kritika\n• Proposal Presentation\n• Call to Action\n\nSlide 39:\nBUOD\n.\nAng\nisang\nmahusay\nna\npropesyonal\nna\ntagapagsalita\nay\ndapat\nmalinaw\n,\norganisado\n,\nkumpiyansa\n,\nangkop\nsa\nawdyens\n, at\ntama\nang\nimpormasyong\nipinapahayag\n.\n\nSlide 40:\nThank you', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, 2, '2026-10-12 05:07:50');
INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(4, 3, 'Fil', 'Slide 1:\nPAGPAPAHAYAG SA TEKNIKAL-PROPESYONAL NA LARANG\nPANGKAT LIMA\n\nSlide 2:\nLearning Competencies\n1.\nNaipaliliwanag\nang\nmga\nelemento\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n2.\nNasusuri\nang\nmga\nsalik\nsa\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\n.\n.\n\nSlide 3:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n1.\nKalinawan\nKahulugan\n:\nAng\nkalinawan\nay\nnangangahulugang\nang\nmensahe\nay\nmadaling\nmaintindihan\nng target\nna\nmambabasa\no\ntagapakinig\n.\nKahalagahan\n:\n•\nNaiiwasan\nang\nkalituhan\nat\nmaling\ninterpretasyon\n.\n•Mas\nmadaling\nnauunawaan\nang\nimpormasyon\n.\n\nSlide 4:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Gumamit ng simpleng salita.\n•Iwasan ang malabo o hindi direktang pahayag.\n•Gumamit ng konkretong halimbawa.\nHalimbawa:\nSa halip na “Ipasa mo agad,” sabihin ang “Ipasa ang report bago mag-3:00 PM.”\n\nSlide 5:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n2. Organisasyon\nKahulugan:\nAng organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\nKahalagahan:\n•Mas madaling nasusundan ang mensahe.\n•Nagiging maayos ang daloy ng mga ideya.\n\nSlide 6:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod.\n•Gumamit ng malinaw na simula, katawan, at konklusyon.\nHalimbawa:\nSa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.\n\nSlide 7:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n3. Tiwala sa Sarili\nKahulugan:\nAng tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nKahalagahan:\n•Nagiging mas kapani-paniwala ang tagapagsalita.\n•Nakakatulong upang maipahayag nang maayos ang kaalaman.\n\nSlide 8:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Magkaroon ng sapat na kaalaman sa paksa.\n•Maghanda bago magsalita.\n•Magsanay sa pagpapahayag.\nHalimbawa:\nSa job interview, kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.\n\nSlide 9:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n4. Target Awdyens\nKahulugan:\nAng target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\nKahalagahan:\n•Nagiging mas angkop ang paraan ng pagpapahayag.\n•Mas madaling nauunawaan ng awdyens ang mensahe.\n\nSlide 10:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Alamin kung sino ang iyong awdyens.\n•Iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman.\nHalimbawa:\nSa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.\n\nSlide 11:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\n5. Teknikal na Katumpakan\nKahulugan:\nAng teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\nKahalagahan:\n•Pinapanatili ang kredibilidad ng tagapagsalita.\n•Naiiwasan ang maling impormasyon.\n•Nagiging mapagkakatiwalaan ang presentasyon.\n\nSlide 12:\nMGA ELEMENTO NG PAGPAPAHAYAG\n.\nPaano makamit:\n•Suriin ang mga datos at impormasyon bago gamitin.\n•Gumamit ng tamang terminolohiya.\n•Tiyaking walang maling detalye.\nHalimbawa:\nSa isang business proposal, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.\n\nSlide 13:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMga Salik\nsa\nPagpapahayag\nsa\nTeknikal-Propesyonal\nna\nLarang\nKabilang\nsa\nmga\nsitwasyong\nnangangailangan\nng\nepektibong\nteknikal-propesyonal\nna\npagpapahayag\nang:\n•Elevator Pitch\n•\nPagpapakilala\nng\nSarili\nsa\nPanayam\n•\nPagsasalitang\nPampubliko\n•\nNegosasyon\n•\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\n•\nWastong\nFeedback\n•\nKonstruktibong\nKritika\n•\nPresentasyon\nng\nProdukto\no Proposal\n•Call to Action\n\nSlide 14:\nMGA SALIK SA PAGPAPAHAYAG\n.\nElevator Pitch\nKahulugan\n:\nAng elevator pitch ay\nisang\nmaikling\npagpapakilala\nng\nsarili\n,\nprodukto\n,\nserbisyo\n, o\nideya\nna\nnaglalayong\nmakuha\nagad\nang\natensyon\nng\nkausap\n.\nMahahalagang\nBahagi\n:\n•Hook –\nnakakakuha\nng\natensyon\n.\n•\nPagpapakilala\n–\nipinapakilala\nang\nsarili\no\nideya\n.\n\nSlide 15:\nMGA SALIK SA PAGPAPAHAYAG\n.\n•Mensahe – ipinapaliwanag ang mahalagang punto.\n•Call to Action – nagsasabi kung ano ang susunod na hakbang.\nHalimbawa:\nIsang estudyante ang maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.\n\nSlide 16:\nMGA SALIK SA PAGPAPAHAYAG\n.\nPagpapakilala ng Sarili sa Panayam\nKahulugan:\nIto ay propesyonal na pagpapakilala ng aplikante sa isang job interview.\nMaaaring banggitin:\n•Pangalan\n•Edukasyon\n•Kasanayan\n•Karanasan\n•Motibasyon\n\nSlide 17:\nMGA SALIK SA PAGPAPAHAYAG\n.\nMahalaga:\nAng mga impormasyong ibabahagi ay dapat may kaugnayan sa posisyong inaaplayan.\nHalimbawa:\nIpinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.\n\nSlide 18:\nPAGSASALITANG PAMPUBLIKO\n.\nPagsasalitang Pampubliko\nKahulugan:\nIto ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\nKabilang dito ang:\n•Talumpati\n•Presentasyon\n•Pormal na talakayan\n•Para maging epektibo:\n\nSlide 19:\nPAGSASALITANG PAMPUBLIKO\n.\n•Malinaw ang mensahe.\n•Maayos ang organisasyon.\n•Kumpiyansa ang tagapagsalita.\n•Angkop sa target awdyens.\n•Tama ang impormasyon.\nHalimbawa:\nPagbibigay ng teknikal na presentasyon tungkol sa isang produkto o proposal.\n\nSlide 20:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig\n\nSlide 21:\nPAGSASALITANG PAMPUBLIKO\n.\nNegosasyon\nsa\nPropesyonal\nna\nKapaligiran\nKahulugan\n:\nAng\nnegosasyon\nay\nproseso\nng\npakikipag-usap\nupang\nmakamit\nang\nisang\nkasunduang\nkapaki-pakinabang\npara\nsa\nlahat ng\npartido\n.\nMahalagang\nkasanayan\n:\n•\nMalinaw\nna\npagpapahayag\n•\nAktibong\npakikinig\n•\nKatatagan\nsa\npakikipag-usap\n•Pag-\nunawa\nsa\npangangailangan\nng\nkabilang\npanig\n\nSlide 22:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nPakikipag-usap\nng\nisang\nnegosyo\nsa\nsupplier\ntungkol\nsa\npresyo\n,\ndami\n, at\nkondisyon\nng\nprodukto\n.\n\nSlide 23:\nPAGSASALITANG PAMPUBLIKO\n.\nEpektibong\nPakikipag-usap\nsa\nKliyente\nat\nKatrabaho\nKahulugan\n:\nIto ay\nmaayos\nat\npropesyonal\nna\npagpapalitan\nng\nimpormasyon\nsa\nloob\nng workplace.\nMahalaga\nang:\n•\nMalinaw\nna\npagpaparating\nng\nmensahe\n•\nAktibong\npakikinig\n•\nSensitibidad\nsa\npangangailangan\nng\nkausap\n•\nMagalang\nat\npropesyonal\nna\npakikitungo\n\nSlide 24:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nMaayos\nna\nipinapaliwanag\nng\nempleyado\nsa\nkliyente\nang\nproseso\nng\nisang\nserbisyo\nat\nsinasagot\nang\nkaniyang\nmga\nkatanungan\n.\n\nSlide 25:\nPAGSASALITANG PAMPUBLIKO\n.\nWastong\nFeedback Gamit ang SBI Framework\nKahulugan\n:\nAng feedback ay\npagbibigay\nng\nkomento\no\nobserbasyon\nupang\nmatulungan\nang\nisang\ntao\nna\nmapabuti\nang\nkaniyang\ngawain\no\npagganap\n.\nSBI Framework\n•S – Situation\nTukuyin\nang\neksaktong\nsitwasyon\no\nokasyon\n.\n•B – Behavior\nIlarawan\nang\ntiyak\nna\nkilos\nna\nnapansin\n.\n•I – Impact\nIpaliwanag\nang\nnaging\nepekto\nng kilos\nsa\ntrabaho\no\ngrupo\n.\n\nSlide 26:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa\n:\nSa\nhalip\nna\nsabihing\n“Hindi ka\nmaayos\nmagtrabaho\n,”\ntukuyin\nkung\nanong\nkilos ang\nkailangang\nbaguhin\nat\nipaliwanag\nkung\nano\nang\nnaging\nepekto\nnito\n.\n\nSlide 27:\nPAGSASALITANG PAMPUBLIKO\n.\nKonstruktibong Kritik\nKahulugan:\nIto ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\nDapat itong:\n•Tiyak\n•Napapanahon\n•Nakatuon sa kilos o resulta\n•May mungkahing makatutulong\n\nSlide 28:\nPAGSASALITANG PAMPUBLIKO\n.\nDapat iwasan:\nAng personal na pag-atake o pagpuna sa pagkatao ng isang tao.\nHalimbawa:\nSa halip na sabihing “Pangit ang presentation mo,” maaaring sabihin kung anong bahagi ang kailangang ayusin at magbigay ng mungkahi kung paano ito mapapabuti.\n\nSlide 29:\nPAGSASALITANG PAMPUBLIKO\n.\nPresentasyon ng Produkto o Proposal\nLayunin:\nMaipaliwanag ang produkto o proposal nang malinaw at kapani-paniwala sa target na awdyens.\nDapat taglayin ang:\n•Malinaw na mensahe\n•Maayos na organisasyon\n•Kumpiyansa\n•Pag-unawa sa awdyens\n•Teknikal na katumpakan\n\nSlide 30:\nPAGSASALITANG PAMPUBLIKO\n.\nEstruktura:\nSimula → Katawan → Konklusyon\nHalimbawa:\nSa product presentation, ipakilala muna ang produkto, ipaliwanag ang mga katangian at benepisyo nito, at pagkatapos ay magbigay ng konklusyon o call to action.\n\nSlide 31:\nPAGSASALITANG PAMPUBLIKO\n.\nCall to Action\nKahulugan:\nAng call to action ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\nDapat itong:\n•Tiyak\n•Angkop sa sitwasyon\n\nSlide 32:\nPAGSASALITANG PAMPUBLIKO\n.\nHalimbawa:\nSa isang product presentation, maaaring hikayatin ang awdyens na subukan ang produkto, bumili, o makipag-ugnayan para sa karagdagang impormasyon.\n\nSlide 33:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng mga Elemento at Salik\nSa Job Interview:\nGinagamit ang kalinawan, tiwala sa sarili, at target awdyens sa pagpapakilala ng sarili.\nSa Public Speaking:\nMahalaga ang organisasyon, kalinawan, at teknikal na katumpakan.\n\nSlide 34:\nPAGSASALITANG PAMPUBLIKO\n.\nSa Negosasyon:\nKailangan ang kalinawan, aktibong pakikinig, at pag-unawa sa kabilang panig.\nSa Product Presentation:\nPinagsasama ang limang elemento upang maging malinaw at kapani-paniwala ang presentasyon.\n\nSlide 35:\nPAGSASALITANG PAMPUBLIKO\n.\nPaglalapat ng Lahat ng Elemento\nSa isang propesyonal na sitwasyon, maaaring gamitin nang sabay-sabay ang limang elemento:\n•Kalinawan — madaling maintindihan ang mensahe.\n•Organisasyon — maayos ang daloy ng impormasyon.\n•Tiwala sa Sarili — kumpiyansa sa pagpapahayag.\n\nSlide 36:\nPAGSASALITANG PAMPUBLIKO\n.\n•Target Awdyens — angkop sa tagapakinig.\n•Teknikal na Katumpakan — tama at maaasahan ang impormasyon.\nHalimbawa:\nSa isang proposal presentation, kailangang malinaw ang mensahe, maayos ang pagkakasunod-sunod ng ideya, kumpiyansa ang presenter, angkop sa awdyens, at tama ang mga datos.\n\nSlide 37:\nBUOD\n.\nAng\nepektibong\npagpapahayag\nsa\nteknikal-propesyonal\nna\nlarang\nay\nnakasalalay\nsa\nlimang\npangunahing\nelemento\n:\nKalinawan\n•\nOrganisasyon\n•\nTiwala\nsa\nSarili\n• Target\nAwdyens\n•\nTeknikal\nna\nKatumpakan\n\nSlide 38:\nBUOD\n.\nTandaan na ginagamit ang mga ito sa iba\'t ibang sitwasyon tulad ng:\nElevator Pitch\n• Job Interview\n• Public Speaking\n• Negosasyon\n• Pakikipag-usap\n• Feedback\n• Kritika\n• Proposal Presentation\n• Call to Action\n\nSlide 39:\nBUOD\n.\nAng\nisang\nmahusay\nna\npropesyonal\nna\ntagapagsalita\nay\ndapat\nmalinaw\n,\norganisado\n,\nkumpiyansa\n,\nangkop\nsa\nawdyens\n, at\ntama\nang\nimpormasyong\nipinapahayag\n.\n\nSlide 40:\nThank you', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, 2, '2026-10-17 07:19:43'),
(5, 4, 'Industry Theory', 'Page 1:\nGroup 5 • WEEK 7\nPopular Culture in the Philippines\nthrough a Theoretical Lens\n\nPage 2:\nWhat is Culture Industry Theory?\nCoined by Theodor Adorno and Max Horkheimer(Frankfurt School), the\ntheory argues that mass culture: movies, music, food, fashion —is produced\nlike any other factory good: standardized, profit-driven, and designed to be\neasily consumed.\nInstead of art or tradition rising organically from a community, the “culture\nindustry” manufactures it, then sells it back to us as entertainment,\nidentity, even comfort food.\nThe core idea\nCulture becomes a product.\nMeaning becomes a market.\nTradition becomes a template.\nIn the Philippine setting, this plays out vividly in food,\nshowbiz, and fashion the focus of today\'s report.\n2\n\nPage 3:\nThree Concepts to Keep in Mind\nStandardization Pseudo-Individuality Commodification\nProducts follow a repeatable\nformula; the same taste, look, or\nplot so audiences always know what\nthey\'re getting.\nProducts are dressed up as\n“unique” or “personal,” even\nthough they\'re mass- produced\nfrom the same mold.\nCulture, emotion, and identity are\nturned into things that can be\nbought, sold, and marketed for\nprofit.\n3\n\nPage 4:\nJollibee began as a small ice cream parlor in 1978 and grew into the Philippines\' biggest fast-food\nchain, outselling even global giants like McDonald\'s on home turf.\nThe question this report explores: is Jollibee simply serving Filipino food or is it packaging “Filipino-ness”\nitself as a product to be sold, again and again?\n1978\nJollibee: The Culture Industry\nIn a Fast-Food Uniform\nFounded as an ice\ncream parlor in Cubao\n4\n\nPage 5:\nCommodifying Filipino Values\nCulture industries don\'t just sell products, they sell feelings that Filipinos already hold dear.\nPagpapahalaga sa pamilya\nJollibee ads center on family reunions and reconciliations, turning a meal into a stand-in for “kwentuhan” and closeness.\nBayanihan spirit\nMalasakit at pakikisama\nStore service scripts and mascot appearances mimic warmth and hospitality, care packaged into brand experience.\nCommunity-themed campaigns (fiestas, town celebrations) borrow collective Filipino traditions to build brand loyalty.\n5\n\nPage 6:\nCommodifying Filipino Taste\nMenu items are engineered around a shared Filipino palate; sweet, salty, and nostalgic, then standardized so every branch tastesexactly the same.\nJolly Spaghetti Yumburger / Champ Chickenjoy\nSweet-style sauce with hotdog bits, mirrors\nhome-cooked Filipinospaghetti,not the\nItalian original.\nA “Filipinized” burger recipe, positioned\nagainstWesternfast foodasthetastethat\n“gets” Pinoys.\nMarketed with “langhap-sarap,” turning a\nfried-chicken craving into a branded,\nownable feeling.\n6\n\nPage 7:\nCommodifying Emotion as Entertainment\nJollibee\'s ad campaigns functionless like commercials and more like shortfilms; built to be shared, criedover, and replayed.\nKwentong Jollibee\nViral holiday ads\nLong-running ad series turning\neveryday family moments into\ntearjerker mini- stories.\nCasting popular showbiz love teams\nlinks the brand to the entertainment\nindustry\'s own fandoms\nChristmas and reunion-themed videos\nare timed for peak shareability on social\nmedia\nIn-store performances turn a meal into\na live, family-friendly entertainment\nevent.\nLove team tie-ins Jollibee mascot shows\n7\n\nPage 8:\nCommodifying a Filipino Look\nBeyond food, the brand\'s visual identity borrows and repackages Filipino aesthetics—worn, sold, and photographed as “on-brand”culture.\nCrew uniforms Merchandise lines\nBright, festive uniform colors evoke fiesta and\nsunshine, an aesthetic tied to “Filipino cheerfulness.”\nBarong-and terno-inspired styling appears in ad\nshoots, linking the brand to Filipiniana heritage\nfashion.\nInteriors mix modern fast-food design with local\nmotifs, aestheticizing “Filipino-ness” as ambiance.\nPlush mascots and apparel let customers “wear”\nbrand affiliation as a lifestyle choice, not just a meal\nchoice.\nSeasonal campaigns Store aesthetics\n8\n\nPage 9:\nGuillermo\'s Critical Lens\n“\nIn Pop Culture in the Philippines: A Critical Reader, Alice Guillermo (2014)\nexamines how local industries: food, entertainment, and fashion take Filipino\nvalues and aesthetics and repackage them into consumable, marketable\nproducts.\nHer reading pushes us to ask a harder question: when culture is sold this successfully,\ndoes it stay authentic, or does the industry quietly redefine what “Filipino” is allowed\nto look, taste, and feel like?\nThe tension\nCulture industries make Filipino identity\nvisible and profitable, but also flatten it into\nwhatever sells best.\n9\n\nPage 10:\nSo, What Does This Tell Us?\n1\nThis isn\'t necessarily villainous, it also builds pride and visibility, but Guillermo (2014) reminds us to stay critical of who\nprofits when culture becomes product.\nJollibee is a textbook example of the culture industry: it standardizes Filipino taste, feeling, and identity into a\nrepeatable,sellable formula.\nFood, entertainment, and fashion work together, the same brand sells a burger, a tearjerker ad, and a fiesta-colored\nuniform, all as “Filipino-ness.”\n2\n3\n10\n\nPage 11:\n1. What is the main idea of Culture Industry Theory?\nA. Culture should never be commercialized\nB. Culture is produced and sold like a product\nC. Culture only comes from traditions\nD. Culture is completely independent from business\n\nPage 12:\n1. What is the main idea of Culture Industry Theory?\nB\n\nPage 13:\n2. Which concept refers to products being produced\nusing the same repeatable formula?\nA. Commodification\nB. Pseudo-Individuality\nC. Standardization\nD. Cultural Identity\n\nPage 14:\n2. Which concept refers to products being produced\nusing the same repeatable formula?\nC\n\nPage 15:\n3. How does Jollibee commodify Filipino values?\nA. By removing Filipino traditions from its advertisements\nB. By using family, malasakit, pakikisama, and bayanihan in its branding\nC. By selling only traditional Filipino dishes\nD. By avoiding emotional advertisements\n\nPage 16:\n3. How does Jollibee commodify Filipino values?\nB\n\nPage 17:\n4. Which Jollibee product is an example of a “Filipinized”\ntaste?\nA. Jolly Spaghetti\nB. French Fries\nC. Ice Cream Cone\nD. Coffee\n\nPage 18:\n4. Which Jollibee product is an example of a “Filipinized”\ntaste?\nA\n\nPage 19:\n5. According to Alice Guillermo\'s critical lens, what is one\nconcern when culture becomes a product?\nA. Culture becomes completely invisible\nB. Culture becomes less popular\nC. Filipino identity may be flattened into whatever sells best\nD. Businesses stop using Filipino culture\n\nPage 20:\n5. According to Alice Guillermo\'s critical lens, what is one\nconcern when culture becomes a product?\nC\n\nPage 21:\nSalamat po!\n11', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, 3, '2026-10-17 16:42:20');
INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(9, 9, 'CYCERSECURITY', 'Page 1:\nStudimate Sample Lesson\nTitle: Introduction to Cybersecurity\nSubject: Information Technology\nChapter: Chapter 1\nTopic: Fundamentals of Cybersecurity\nDescription: An introduction to cybersecurity, including its purpose, common threats, and basic security\npractices.\nLesson Content\nCybersecurity is the practice of protecting computers, networks, applications, and data from unauthorized\naccess, attacks, damage, or disruption.\nThe three basic goals of cybersecurity are commonly known as the CIA Triad: Confidentiality, Integrity, and\nAvailability.\nConfidentiality means protecting information from people who are not authorized to access it. For example,\npasswords and access controls can help keep private information confidential.\nIntegrity means ensuring that information remains accurate, complete, and has not been changed without\nauthorization. Hashing and digital signatures can help verify data integrity.\nAvailability means ensuring that authorized users can access systems and information when they need them.\nBackups, redundant systems, and protection against denial-of-service attacks can help maintain availability.\nCommon cybersecurity threats include phishing, malware, ransomware, and unauthorized access. Phishing\nattempts often use fake messages or websites to trick users into revealing sensitive information.\nGood cybersecurity practices include using strong passwords, enabling multi-factor authentication, keeping\nsoftware updated, avoiding suspicious links and attachments, and regularly backing up important data.\nCybersecurity is not only a technical responsibility. Users also play an important role because careless actions,\nsuch as sharing passwords or opening suspicious attachments, can create security risks.', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, 4, '2026-11-30 06:25:16'),
(10, 10, 'INTRO TO ERP', 'Page 1:\nERP AS THE SOURCES O\nF\nBUSINESS INTELLIGENC\nE\nTopics\n\n• Overview of Organization\nW/O ERP Systems – Information Islands\n• Problems with Non-ERP Systems\n• Traditional IS Model\nClosed Database Architecture\n• What is ERP?\n• Major Reasons for Adopting ERP\n• Historical Evolution of ERP Systems\n• Basic Modules of ERP System\n• Characteristics of ERP systems\n• Features of ERP Services\n• ERP Implementation Approaches\n• Major ERP Vendors\n• ERP Market Share\n• How Much Does an ERP Package Cost?\n• What return can be expected from an\nERP investment?\n\nPage 2:\nP R O F . J O E Y N . A R E L L A N O , M S C S - C A R , M A E D , M I T , D H U M S ( HC ) , D P E D - I T E , ( HC )\nINFORMATION ISLANDS\nPROBLEMS WITH NON-ERP SYSTEMS\n• In-house design limits connectivity outside the\ncompany\n• Tendency toward separate IS’s within firm\n– lack of integration limits communication within the\ncompany\n• Strategic decision-making not supported\n• Long-term maintenance costs high\n\nPage 3:\n• Limits ability to engage in process reengineering\n3\nTRADITIONAL IS MODEL:\nCLOSED DATABASE ARCHITECTURE\n• Similar in concept to flat-file approach\n– data remains the property of the application\n• Existence of numerous distinct and independent\ndatabases – redundancy and anomaly problems\n\nPage 4:\n• Paper-based\n– requires multiple entry of data\n4\nProducts\nOrder Entry\nBusiness Enterprise\nManufacturing\nand\nMaterials\nProcurement\nOrders\nPurchases\nCustomer\nSupplier\nSystem\nCustomer\nSales\nAccount Rec\nDistributio\nn System\nProduction\nSchedulin\ng Shipping\nSystem\nVendor\nAccts\nPay\n\nPage 5:\nInventory\nCustomer Database\nManufacturing Database\nProcurement Database\nTraditional Information System with Closed\nDatabase Architecture\nWHAT IS ERP?\n• An ERP system is an\nattempt to integrate all functions across a\ncompany to a single\ncomputer system that\n\nPage 6:\ncan serve all those functions’ specific\nneeds.\n• “Integration” is the key word for\nERP implementation.\nWHAT IS ERP?\n• It may also integrate key customers and suppliers as part of the enterprise’s operation.\n• It provides integrated database and custom-designed report systems. •\nIt adopts a set of “best practices” for carrying out all business processes\n\nPage 7:\nWHAT IS ERP?\n• revolve around its role as an integrated software system that centralizes and automates key business processes to improve efficiency and data\naccuracy across an organization.\n• ERP records an organization’s day-to-day transactions across\ndepartments\nMAJOR REASONS FOR ADOPTING ERP\n• It records an organization’s day-to-day transactions across\n\nPage 8:\ndepartments • Integrate financial information\n• Integrate customer order information\n• Standardize and speed up operations processes\n• Reduce inventory\n• Standardize Human Resources information\n• Enterprise Resource Planning (ERP) is one of the major sources of data\nfor Business Intelligence (BI). ERP systems integrate data from different\nbusiness functions into a centralized or interconnected system, making\nthe data useful for reporting, analysis, and decision-making.\nCHARACTERISTICS OF ERP SYSTEMS\n• An integrated system\n\nPage 9:\n• Operates in real time (or next to real time), without relying on periodic\nupdates.\n• A common database, which supports all applications.\n• A consistent look and feel throughout each module.\nADVANTAGES OF ERP FOR BUSINESSES\n• Enhanced business insight from reports’ real-time information. •\nReduce operating costs by streamlining business procedures and\nimplementing best practices.\n• Increased data sharing across users in contracts, requisitions, and\npurchase orders.\n• Improved efficiency and increased productivity because of standardized\n\nPage 10:\nuser interfaces across various business operations and well-defined\nbusiness processes\n• Improve user adoption rates due to standardized user experience and\ndesign\n• Greater information quality and financial controls\n• Using standardized and integrated systems will help to reduce\nmanagement and operational costs.\nERP PROVIDES DATA FOR BUSINESS\nINTELLIGENCE\nERP SYSTEM BUSINESS DATA\nDATA INTEGRATION AND\nPREPARATION\nBUSINESS\nINTELLIGECNE TOOLS\nINSIGHT AND DECISION\n- SAP\n- Oracle ERP\n- Microsoft Dynamics\n365\n- Sales\n- Finance\n- Inventor\n- HR\n- Procurement -\nProduction\n- ETL/ELT\n- Data cleaning - Data\nwarehouse\n- Microsoft Power BI\n- Tableau\n- Other analytics\nplatforms\n\nPage 11:\n- Dashboards - KPIs - Forecasts · - Business performance analysis\nERP VERSUS BI\nAspect\nMain purpose\nERP\nRuns and records business\noperations\nBusiness Intelligence\nAnalyzes data to support decisions\nKey question What transaction happened What does the transaction\ndata mean?\nTypical users Accountants, sales staff,\npurchasing staff, warehouse\npersonnel, HR staff\nManagers, analysts,\nexecutives, department\nheads\nOutput Invoices, purchase orders,\ninventory records, payroll\nrecords, journal entries\nDashboards, KPI reports,\ntrends, forecasts, exception\nreports\n\nPage 12:\nData focus Mainly current operational\nand transactional data\nHistorical, current, and\nsometimes predictive data from\nmultiple sources\n\nERP AS A BI SOURCE\nERP module\nFinance and\naccounting\nData supplied to BI\nGeneral ledger, revenues, expenses,\naccounts receivable, accounts\npayable, budgets, cash balances\nExample BI question\n-Which department exceeded\nits budget?\n- Profitability and financial analysis\nSales and Marketing Sales transactions, orders,\ninvoices, returns, customers,\nsales\nrepresentatives, discounts\n- Which product line has the\nhighest monthly revenue?\n- Sales performance dashboard\nInventory\nmanagement\nStock on hand, reorder points,\ninventory movements,\nwarehouse balances\n-Which items are at risk of\nstock out?\n- Inventory optimization\n\nPage 13:\nProcurement\nand purchasing\nSuppliers costs, purchase\norders, purchase prices,\ndelivery dates, receiving\nrecords\n-Which supplier has the\nlongest delivery delay?\n- Supplier performance analysis\n\nERP module\nProduction/man\nu facturing\nData supplied to BI\nMaterials used, production\noutput, work orders,\nmachine time, production\ncosts\nExample BI question\n- What is the cost and efficiency\nof each production run?\n- Operational efficiency analysis\nHuman\nresources/payroll\nEmployee records,\nattendance, salaries,\novertime, turnover\nWhich department has\nhigh overtime costs or\nemployee turnover?\nProjects Project budgets, costs,\ntimelines, labor hours,\ncompletion status\nIs the project likely to\nexceed budget?\n\nPage 14:\nOTHER SOURCES OF DATA BESIDES ERP\nFiles Option\n• Excel workbooks (.xlsx, .xlsm)\n• CSV and text files\n• XML and JSON\n• PDF (extracts tables)\n• Folders (combine many files at once)\n• SharePoint folders\nRelational databases\n\nPage 15:\n• SQL Server and Azure SQL\nDatabase • Oracle, MySQL,\nPostgreSQL • IBM Db2, Teradata, SAP\nHANA • Amazon Redshift, Google\nBigQuery • Snowflake, Databricks\nCloud and big data platforms\n• Azure Synapse Analytics, Azure Data Lake Storage, Azure\nBlob Storage\n• Azure Cosmos DB\n• Amazon S3 (through connectors)\n• Microsoft Fabric (Lakehouses, Warehouses,\nOneLake) • Hadoop/HDFS, Apache Spark\nOnline services and business\n\nPage 16:\napps • Salesforce, Dynamics 365,\nSAP\n• Google Analytics, Adobe Analytics •\nSharePoint Online lists, Microsoft Exchange\n• GitHub, Zendesk, Mailchimp, QuickBooks •\nMicrosoft Planner, Azure DevOps\nWeb and API sources\n• Web pages (scraping HTML tables)\n• OData feeds\n• REST APIs (via the Web connector, often with Power Query M code)\nHISTORICAL EVOLUTION OF ERP SYSTEMS\n\nPage 18:\nHISTORICAL EVOLUTION OF ERP SYSTEMS\n\nPage 19:\nBASIC MODULES OF ERP SYSTEM\n\nPage 20:\nHUMAN RESOURCE MODULE(HR)\n\nPage 21:\n• helps the HR team for efficient management of human\nresources:\n– Personnel Administration\n– manage employee information, track employee records like performance reviews, learning\ndesignations, job descriptions, skill matrix, time & attendance tracking.\n– manage salaries, payment repots etc\n– Compensation and Benefits\n– Travel Expenses & Reimbursement tracking.\n– Employee Training Tracking\nINVENTORY AND WAREHOUSE MODULE\n• track the stock of items\n• Prevent over stacking\n\nPage 22:\n• Faster Order Processing for customer satisfaction\n• Manages warehouse operations such as storage, picking, packing, and\nshipping. • keep track of item and trace its current location in organization. •\nincludes functionalities like inventory control, master units , stock utilization\nreporting etc.\n• Demand Forecasting\n• Identify Trends\n• Enhance Operational Efficiency and Improved Accuracy\nSALES AND DISTRIBUTION MODULE\n• Customer management\n• Sales queries, enquiry analysis & handling,\n• quotation drafting, accepting sales orders,\n\nPage 23:\n• dispatch/Shipment of material or service,\n• tracking pending sales order/order fulfillment coordination . •\nBilling and reporting - drafting sales invoices with proper taxation\nPROCUREMENT AND PURCHASE MODULE\n• Purchase Requisition (PR) Management\n• Automatic Indent Generation\n• take care of all the processes that are part of procurement of items or\nraw materials that are required for organization.\n• Invoice matching and contract management\n– supplier/vendor listing, supplier & item linking, sending quotation request to vendors,\n\nPage 24:\nreceiving & recording quotations, analysis of quotations, preparing purchase orders,\ntracking the purchase items, preparing GRNs(Good Receipt Notes) & updating stocks &\nvarious reports .\nFINANCE & ACCOUNTING MODULE\n• General Ledger (GL) Management\n• Responsible for the whole inflow & outflow of money/capital • keeps track\nof all account related transactions like expenditures, accounts payable,\naccounts receivable, Balance sheet, account ledgers, budgeting, bank\nstatements ,payment receipts,\n• Tax Management\nCUSTOMER RELATIONSHIP\n\nPage 25:\nMANAGEMENT (CRM) MODULE\n• helps to boost the sales performance through better customer service &\nestablishing the healthy relationship with customers\n• helps to manage & track detailed information of the customer like\ncommunication history ,calls, meetings, details of purchases made by\ncustomer, contract duration etc.\n• Marketing campaigns and customer history\nENGINEERING / MANUFACTURING /\nPRODUCTION MODULE\n• help for manufacturing industry for delivering product. •\n\nPage 26:\nFunctionalities includes production planning and scheduling, machine\nscheduling, raw material usage,(Bill of material)preparation, track daily\nproduction progress production forecasting & actual production\nreporting.\n• Quality control\nSUPPLY CHAIN MANAGEMENT (SCM)\n• manages the flow of product items or goods from manufacturer to consumer & consumer to manufacturer.\n• Common roles involved are manufacturer, Super Stockiest,\nStockiest, distributors, retailers etc\n• involves demand & supply management , sales returns & replacing\n\nPage 27:\nprocess, shipping/logistics & transportation tracking etc. • Supplier\ncollaboration\nQUALITY MANAGEMENT MODULE\n- ensures that products, materials, and processes meet defined quality standards\nand regulatory requirements, and it ties quality data directly into purchasing,\nproduction, inventory, and sales.\nCore Purpose:\n• Quality Planning\n• Quality Inspections and controls, audits, and compliance\ntracking • Supplier quality management\n• Non-conformance and defect management\n• Corrective and preventive action management\n• Batch and lot traceability\n\nPage 28:\nPLANT / ASSET MAINTENANCE MODULE\n- keeps a company’s physical equipment and facilities running reliably and cost-effectively, by\nplanning, scheduling, executing, and recording all maintenance work within the same system that\nhandles purchasing, inventory, finance, and production.\nCore Purpose:\n• Asset and equipment registry\n• Preventive and corrective maintenance\n• Corrective and breakdown maintenance\n• Predictive and condition-based maintenance\n• Work order management\n• Equipment history, Spare parts and materials management\n• Labor and resource planning\n• Cost tracking\n• Compliance and safety\n\nPage 29:\nFEATURES OF ERP SERVICES\n• Helps in streamlining Business Process and\nWorkflows • Provides better customer support and\nservices\n• Gain real time data from various departments allowing quick and\npowerful decision making\n• Reduce paper work, duplication of entries and manual entries.\nERP IMPLEMENTATION APPROACHES\n1. The Big Bang – install a single ERP system across the entire organization, All\nmodules, all departments, and all locations go live on a single cutover date,\n\nPage 30:\nand the old systems are retired.\n2. Franchising – Independent ERP systems are installed in different units linked\nby common processes, e.g., bookkeeping.\n3. Slam Dunk – install one or several ERP modules for phased implementation\nof key business processes.\nMAJOR ERP VENDORS\n\nPage 31:\nOTHER ERP VENDORS\n\nPage 32:\n• Infor\n• Sage Intacct\n• Epicor\n• Odoo Enterprise\n• Acumatica\n• ITG Philippines Inc.\n• Fasttrack Solutions Inc.\n• Delaware Consulting Philippines\n• CloudTech Philippines & Hooman Design Corporation\nINDUSTRY-SPECIFIC ERP SYSTEMS\n\nPage 33:\n• Plex Systems (Manufacturing)\n• IFS (Aerospace, Defense, Field Service)\n• Syspro (Industrial & manufacturing)\n• JD Edwards (Oracle) (Construction,\nmanufacturing) • Deltek (Project-based\norganizations)\nERP PROVIDER IN THE PHILIPPINES\n• HashMicro\n• Tech One Global (Philippines)\n\nPage 34:\n• QNE Software Philippines, Inc.\n• JSI (JSI ERIC ERP)\n• Yokogawa Philippines\nERP MARKET SHARE\n\nPage 35:\nSource : http://www.businessnsoftware.com\n\nPage 36:\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\nBusiness Tier\nSmall Business (1–50 users)\nAverage Total\nInvestment Range\n$25,000 – $150,000\nCommon System Examples\nOdoo, ERPNext, SAP Business\nOne\nMid-Market (51–500 users) $150,000 – $750,000 NetSuite, MS Dynamics 365\nBusiness Central, Acumatica\nEnterprise (500+ users) $1,000,000 – $10,000,000+ SAP S/4HANA, Oracle Cloud ERP\n\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\n\nPage 37:\n• Cost includes several factors\no ERP software\no New Hardware and infrastructure\no Vendor tier\no Software licensing and subscription\no Consultants’ and analysts’ fees\no Time for Implementation and Heavy Customization\no Integration, data migration\no Project complexity and scope\no On-going maintenance and support\no Training and change management\nWHAT RETURN CAN BE EXPECTED\nFROM AN ERP INVESTMENT?\n• Lower operating costs - less manual work, fewer spreadsheets, and less\n\nPage 38:\nduplicated data entry\n• Savings in operations expense\n– One study indicated that 33% of companies say costs savings in sales order management, and\n34% of companies said their ERP systems significantly reduced their personnel needs\n• More sales can be generated every month\n• Competitive advantage\n• Save personnel, suppliers, distributors, and customers much frustration •\nBetter collaboration - every department working from the same data • Faster\ndecision making because of the major source of business intelligence\nKEY TAKEAWAYS\n• Enterprise Resource Planning (ERP) is an integrated information system\nthat enables organizations to manage and coordinate their major\nbusiness processes through interconnected modules and shared data.\n\nPage 39:\n• Remember that Business Intelligence does not begin with charts, graphs,\nor dashboards. It begins with understanding the data, where it originates,\nhow it is collected, and what it represents.\n• ERP systems provide an important foundation by integrating data from\ndifferent business functions.\nEND OF LESSON\nQUIZ NO. 1\n1. An inventory module keep tracks on the stack of items and ___________\n2. Functionalities includes production planning, machine scheduling, raw\nmaterial usage,(Bill of material)preparation, track daily production progress\nproduction forecasting & actual production reporting.\n3. Popular ERP system for aerospace, defense and field service. 4. A system\n\nPage 40:\nin 1970 that focuses on manufacturing of products in inventory system.\n5-7) 3 Examples of Specific ERP System\n8-9) Give at least two ERP Provider in the Philippines\n10) Give one reason why ERP is too expensive\nANSWER KEY\n1. Inventory Module\n2. Production / eng module\n3. ERP\n4. Purchase Module\n5. The big bang\n6. Franchising\n7. Slam dunk\n8. MS\n\nPage 41:\n9. Sap\n10', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 5, '2026-11-30 08:10:18');
INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(11, 12, 'intro ro erp', 'Page 1:\nERP AS THE SOURCES O\nF\nBUSINESS INTELLIGENC\nE\nTopics\n\n• Overview of Organization\nW/O ERP Systems – Information Islands\n• Problems with Non-ERP Systems\n• Traditional IS Model\nClosed Database Architecture\n• What is ERP?\n• Major Reasons for Adopting ERP\n• Historical Evolution of ERP Systems\n• Basic Modules of ERP System\n• Characteristics of ERP systems\n• Features of ERP Services\n• ERP Implementation Approaches\n• Major ERP Vendors\n• ERP Market Share\n• How Much Does an ERP Package Cost?\n• What return can be expected from an\nERP investment?\n\nPage 2:\nP R O F . J O E Y N . A R E L L A N O , M S C S - C A R , M A E D , M I T , D H U M S ( HC ) , D P E D - I T E , ( HC )\nINFORMATION ISLANDS\nPROBLEMS WITH NON-ERP SYSTEMS\n• In-house design limits connectivity outside the\ncompany\n• Tendency toward separate IS’s within firm\n– lack of integration limits communication within the\ncompany\n• Strategic decision-making not supported\n• Long-term maintenance costs high\n\nPage 3:\n• Limits ability to engage in process reengineering\n3\nTRADITIONAL IS MODEL:\nCLOSED DATABASE ARCHITECTURE\n• Similar in concept to flat-file approach\n– data remains the property of the application\n• Existence of numerous distinct and independent\ndatabases – redundancy and anomaly problems\n\nPage 4:\n• Paper-based\n– requires multiple entry of data\n4\nProducts\nOrder Entry\nBusiness Enterprise\nManufacturing\nand\nMaterials\nProcurement\nOrders\nPurchases\nCustomer\nSupplier\nSystem\nCustomer\nSales\nAccount Rec\nDistributio\nn System\nProduction\nSchedulin\ng Shipping\nSystem\nVendor\nAccts\nPay\n\nPage 5:\nInventory\nCustomer Database\nManufacturing Database\nProcurement Database\nTraditional Information System with Closed\nDatabase Architecture\nWHAT IS ERP?\n• An ERP system is an\nattempt to integrate all functions across a\ncompany to a single\ncomputer system that\n\nPage 6:\ncan serve all those functions’ specific\nneeds.\n• “Integration” is the key word for\nERP implementation.\nWHAT IS ERP?\n• It may also integrate key customers and suppliers as part of the enterprise’s operation.\n• It provides integrated database and custom-designed report systems. •\nIt adopts a set of “best practices” for carrying out all business processes\n\nPage 7:\nWHAT IS ERP?\n• revolve around its role as an integrated software system that centralizes and automates key business processes to improve efficiency and data\naccuracy across an organization.\n• ERP records an organization’s day-to-day transactions across\ndepartments\nMAJOR REASONS FOR ADOPTING ERP\n• It records an organization’s day-to-day transactions across\n\nPage 8:\ndepartments • Integrate financial information\n• Integrate customer order information\n• Standardize and speed up operations processes\n• Reduce inventory\n• Standardize Human Resources information\n• Enterprise Resource Planning (ERP) is one of the major sources of data\nfor Business Intelligence (BI). ERP systems integrate data from different\nbusiness functions into a centralized or interconnected system, making\nthe data useful for reporting, analysis, and decision-making.\nCHARACTERISTICS OF ERP SYSTEMS\n• An integrated system\n\nPage 9:\n• Operates in real time (or next to real time), without relying on periodic\nupdates.\n• A common database, which supports all applications.\n• A consistent look and feel throughout each module.\nADVANTAGES OF ERP FOR BUSINESSES\n• Enhanced business insight from reports’ real-time information. •\nReduce operating costs by streamlining business procedures and\nimplementing best practices.\n• Increased data sharing across users in contracts, requisitions, and\npurchase orders.\n• Improved efficiency and increased productivity because of standardized\n\nPage 10:\nuser interfaces across various business operations and well-defined\nbusiness processes\n• Improve user adoption rates due to standardized user experience and\ndesign\n• Greater information quality and financial controls\n• Using standardized and integrated systems will help to reduce\nmanagement and operational costs.\nERP PROVIDES DATA FOR BUSINESS\nINTELLIGENCE\nERP SYSTEM BUSINESS DATA\nDATA INTEGRATION AND\nPREPARATION\nBUSINESS\nINTELLIGECNE TOOLS\nINSIGHT AND DECISION\n- SAP\n- Oracle ERP\n- Microsoft Dynamics\n365\n- Sales\n- Finance\n- Inventor\n- HR\n- Procurement -\nProduction\n- ETL/ELT\n- Data cleaning - Data\nwarehouse\n- Microsoft Power BI\n- Tableau\n- Other analytics\nplatforms\n\nPage 11:\n- Dashboards - KPIs - Forecasts · - Business performance analysis\nERP VERSUS BI\nAspect\nMain purpose\nERP\nRuns and records business\noperations\nBusiness Intelligence\nAnalyzes data to support decisions\nKey question What transaction happened What does the transaction\ndata mean?\nTypical users Accountants, sales staff,\npurchasing staff, warehouse\npersonnel, HR staff\nManagers, analysts,\nexecutives, department\nheads\nOutput Invoices, purchase orders,\ninventory records, payroll\nrecords, journal entries\nDashboards, KPI reports,\ntrends, forecasts, exception\nreports\n\nPage 12:\nData focus Mainly current operational\nand transactional data\nHistorical, current, and\nsometimes predictive data from\nmultiple sources\n\nERP AS A BI SOURCE\nERP module\nFinance and\naccounting\nData supplied to BI\nGeneral ledger, revenues, expenses,\naccounts receivable, accounts\npayable, budgets, cash balances\nExample BI question\n-Which department exceeded\nits budget?\n- Profitability and financial analysis\nSales and Marketing Sales transactions, orders,\ninvoices, returns, customers,\nsales\nrepresentatives, discounts\n- Which product line has the\nhighest monthly revenue?\n- Sales performance dashboard\nInventory\nmanagement\nStock on hand, reorder points,\ninventory movements,\nwarehouse balances\n-Which items are at risk of\nstock out?\n- Inventory optimization\n\nPage 13:\nProcurement\nand purchasing\nSuppliers costs, purchase\norders, purchase prices,\ndelivery dates, receiving\nrecords\n-Which supplier has the\nlongest delivery delay?\n- Supplier performance analysis\n\nERP module\nProduction/man\nu facturing\nData supplied to BI\nMaterials used, production\noutput, work orders,\nmachine time, production\ncosts\nExample BI question\n- What is the cost and efficiency\nof each production run?\n- Operational efficiency analysis\nHuman\nresources/payroll\nEmployee records,\nattendance, salaries,\novertime, turnover\nWhich department has\nhigh overtime costs or\nemployee turnover?\nProjects Project budgets, costs,\ntimelines, labor hours,\ncompletion status\nIs the project likely to\nexceed budget?\n\nPage 14:\nOTHER SOURCES OF DATA BESIDES ERP\nFiles Option\n• Excel workbooks (.xlsx, .xlsm)\n• CSV and text files\n• XML and JSON\n• PDF (extracts tables)\n• Folders (combine many files at once)\n• SharePoint folders\nRelational databases\n\nPage 15:\n• SQL Server and Azure SQL\nDatabase • Oracle, MySQL,\nPostgreSQL • IBM Db2, Teradata, SAP\nHANA • Amazon Redshift, Google\nBigQuery • Snowflake, Databricks\nCloud and big data platforms\n• Azure Synapse Analytics, Azure Data Lake Storage, Azure\nBlob Storage\n• Azure Cosmos DB\n• Amazon S3 (through connectors)\n• Microsoft Fabric (Lakehouses, Warehouses,\nOneLake) • Hadoop/HDFS, Apache Spark\nOnline services and business\n\nPage 16:\napps • Salesforce, Dynamics 365,\nSAP\n• Google Analytics, Adobe Analytics •\nSharePoint Online lists, Microsoft Exchange\n• GitHub, Zendesk, Mailchimp, QuickBooks •\nMicrosoft Planner, Azure DevOps\nWeb and API sources\n• Web pages (scraping HTML tables)\n• OData feeds\n• REST APIs (via the Web connector, often with Power Query M code)\nHISTORICAL EVOLUTION OF ERP SYSTEMS\n\nPage 18:\nHISTORICAL EVOLUTION OF ERP SYSTEMS\n\nPage 19:\nBASIC MODULES OF ERP SYSTEM\n\nPage 20:\nHUMAN RESOURCE MODULE(HR)\n\nPage 21:\n• helps the HR team for efficient management of human\nresources:\n– Personnel Administration\n– manage employee information, track employee records like performance reviews, learning\ndesignations, job descriptions, skill matrix, time & attendance tracking.\n– manage salaries, payment repots etc\n– Compensation and Benefits\n– Travel Expenses & Reimbursement tracking.\n– Employee Training Tracking\nINVENTORY AND WAREHOUSE MODULE\n• track the stock of items\n• Prevent over stacking\n\nPage 22:\n• Faster Order Processing for customer satisfaction\n• Manages warehouse operations such as storage, picking, packing, and\nshipping. • keep track of item and trace its current location in organization. •\nincludes functionalities like inventory control, master units , stock utilization\nreporting etc.\n• Demand Forecasting\n• Identify Trends\n• Enhance Operational Efficiency and Improved Accuracy\nSALES AND DISTRIBUTION MODULE\n• Customer management\n• Sales queries, enquiry analysis & handling,\n• quotation drafting, accepting sales orders,\n\nPage 23:\n• dispatch/Shipment of material or service,\n• tracking pending sales order/order fulfillment coordination . •\nBilling and reporting - drafting sales invoices with proper taxation\nPROCUREMENT AND PURCHASE MODULE\n• Purchase Requisition (PR) Management\n• Automatic Indent Generation\n• take care of all the processes that are part of procurement of items or\nraw materials that are required for organization.\n• Invoice matching and contract management\n– supplier/vendor listing, supplier & item linking, sending quotation request to vendors,\n\nPage 24:\nreceiving & recording quotations, analysis of quotations, preparing purchase orders,\ntracking the purchase items, preparing GRNs(Good Receipt Notes) & updating stocks &\nvarious reports .\nFINANCE & ACCOUNTING MODULE\n• General Ledger (GL) Management\n• Responsible for the whole inflow & outflow of money/capital • keeps track\nof all account related transactions like expenditures, accounts payable,\naccounts receivable, Balance sheet, account ledgers, budgeting, bank\nstatements ,payment receipts,\n• Tax Management\nCUSTOMER RELATIONSHIP\n\nPage 25:\nMANAGEMENT (CRM) MODULE\n• helps to boost the sales performance through better customer service &\nestablishing the healthy relationship with customers\n• helps to manage & track detailed information of the customer like\ncommunication history ,calls, meetings, details of purchases made by\ncustomer, contract duration etc.\n• Marketing campaigns and customer history\nENGINEERING / MANUFACTURING /\nPRODUCTION MODULE\n• help for manufacturing industry for delivering product. •\n\nPage 26:\nFunctionalities includes production planning and scheduling, machine\nscheduling, raw material usage,(Bill of material)preparation, track daily\nproduction progress production forecasting & actual production\nreporting.\n• Quality control\nSUPPLY CHAIN MANAGEMENT (SCM)\n• manages the flow of product items or goods from manufacturer to consumer & consumer to manufacturer.\n• Common roles involved are manufacturer, Super Stockiest,\nStockiest, distributors, retailers etc\n• involves demand & supply management , sales returns & replacing\n\nPage 27:\nprocess, shipping/logistics & transportation tracking etc. • Supplier\ncollaboration\nQUALITY MANAGEMENT MODULE\n- ensures that products, materials, and processes meet defined quality standards\nand regulatory requirements, and it ties quality data directly into purchasing,\nproduction, inventory, and sales.\nCore Purpose:\n• Quality Planning\n• Quality Inspections and controls, audits, and compliance\ntracking • Supplier quality management\n• Non-conformance and defect management\n• Corrective and preventive action management\n• Batch and lot traceability\n\nPage 28:\nPLANT / ASSET MAINTENANCE MODULE\n- keeps a company’s physical equipment and facilities running reliably and cost-effectively, by\nplanning, scheduling, executing, and recording all maintenance work within the same system that\nhandles purchasing, inventory, finance, and production.\nCore Purpose:\n• Asset and equipment registry\n• Preventive and corrective maintenance\n• Corrective and breakdown maintenance\n• Predictive and condition-based maintenance\n• Work order management\n• Equipment history, Spare parts and materials management\n• Labor and resource planning\n• Cost tracking\n• Compliance and safety\n\nPage 29:\nFEATURES OF ERP SERVICES\n• Helps in streamlining Business Process and\nWorkflows • Provides better customer support and\nservices\n• Gain real time data from various departments allowing quick and\npowerful decision making\n• Reduce paper work, duplication of entries and manual entries.\nERP IMPLEMENTATION APPROACHES\n1. The Big Bang – install a single ERP system across the entire organization, All\nmodules, all departments, and all locations go live on a single cutover date,\n\nPage 30:\nand the old systems are retired.\n2. Franchising – Independent ERP systems are installed in different units linked\nby common processes, e.g., bookkeeping.\n3. Slam Dunk – install one or several ERP modules for phased implementation\nof key business processes.\nMAJOR ERP VENDORS\n\nPage 31:\nOTHER ERP VENDORS\n\nPage 32:\n• Infor\n• Sage Intacct\n• Epicor\n• Odoo Enterprise\n• Acumatica\n• ITG Philippines Inc.\n• Fasttrack Solutions Inc.\n• Delaware Consulting Philippines\n• CloudTech Philippines & Hooman Design Corporation\nINDUSTRY-SPECIFIC ERP SYSTEMS\n\nPage 33:\n• Plex Systems (Manufacturing)\n• IFS (Aerospace, Defense, Field Service)\n• Syspro (Industrial & manufacturing)\n• JD Edwards (Oracle) (Construction,\nmanufacturing) • Deltek (Project-based\norganizations)\nERP PROVIDER IN THE PHILIPPINES\n• HashMicro\n• Tech One Global (Philippines)\n\nPage 34:\n• QNE Software Philippines, Inc.\n• JSI (JSI ERIC ERP)\n• Yokogawa Philippines\nERP MARKET SHARE\n\nPage 35:\nSource : http://www.businessnsoftware.com\n\nPage 36:\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\nBusiness Tier\nSmall Business (1–50 users)\nAverage Total\nInvestment Range\n$25,000 – $150,000\nCommon System Examples\nOdoo, ERPNext, SAP Business\nOne\nMid-Market (51–500 users) $150,000 – $750,000 NetSuite, MS Dynamics 365\nBusiness Central, Acumatica\nEnterprise (500+ users) $1,000,000 – $10,000,000+ SAP S/4HANA, Oracle Cloud ERP\n\nHOW MUCH DOES AN ERP PACKAGE\nCOST?\n\nPage 37:\n• Cost includes several factors\no ERP software\no New Hardware and infrastructure\no Vendor tier\no Software licensing and subscription\no Consultants’ and analysts’ fees\no Time for Implementation and Heavy Customization\no Integration, data migration\no Project complexity and scope\no On-going maintenance and support\no Training and change management\nWHAT RETURN CAN BE EXPECTED\nFROM AN ERP INVESTMENT?\n• Lower operating costs - less manual work, fewer spreadsheets, and less\n\nPage 38:\nduplicated data entry\n• Savings in operations expense\n– One study indicated that 33% of companies say costs savings in sales order management, and\n34% of companies said their ERP systems significantly reduced their personnel needs\n• More sales can be generated every month\n• Competitive advantage\n• Save personnel, suppliers, distributors, and customers much frustration •\nBetter collaboration - every department working from the same data • Faster\ndecision making because of the major source of business intelligence\nKEY TAKEAWAYS\n• Enterprise Resource Planning (ERP) is an integrated information system\nthat enables organizations to manage and coordinate their major\nbusiness processes through interconnected modules and shared data.\n\nPage 39:\n• Remember that Business Intelligence does not begin with charts, graphs,\nor dashboards. It begins with understanding the data, where it originates,\nhow it is collected, and what it represents.\n• ERP systems provide an important foundation by integrating data from\ndifferent business functions.\nEND OF LESSON\nQUIZ NO. 1\n1. An inventory module keep tracks on the stack of items and ___________\n2. Functionalities includes production planning, machine scheduling, raw\nmaterial usage,(Bill of material)preparation, track daily production progress\nproduction forecasting & actual production reporting.\n3. Popular ERP system for aerospace, defense and field service. 4. A system\n\nPage 40:\nin 1970 that focuses on manufacturing of products in inventory system.\n5-7) 3 Examples of Specific ERP System\n8-9) Give at least two ERP Provider in the Philippines\n10) Give one reason why ERP is too expensive\nANSWER KEY\n1. Inventory Module\n2. Production / eng module\n3. ERP\n4. Purchase Module\n5. The big bang\n6. Franchising\n7. Slam dunk\n8. MS\n\nPage 41:\n9. Sap\n10', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 5, '2026-11-30 16:36:47');
INSERT INTO `lessons` (`id`, `subject_id`, `title`, `raw_text`, `content_hash`, `normalized_content_hash`, `version`, `topic_group_id`, `uploaded_at`) VALUES
(13, 13, 'intro to photosyn', 'Page 1:\nSample Lesson: Photosynthesis | Page 1\nPhotosynthesis: How Plants Make Food\nGrade 7 Science | Sample Lesson | Estimated time: 45 minutes\nLearning Objectives\nBy the end of this lesson, students will be able to:\n Define photosynthesis and explain why it is important.\n Identify the inputs and outputs of photosynthesis.\n Describe the role of chloroplasts and chlorophyll.\n Write the word equation for photosynthesis.\n1. What Is Photosynthesis?\nPhotosynthesis is the process by which green plants, algae, and some bacteria use sunlight to turn\nwater and carbon dioxide into glucose (a sugar) and oxygen. The word comes from the Greek\nphoto (light) and synthesis (putting together).\nAlmost all life on Earth depends on photosynthesis. It provides the oxygen we breathe and forms\nthe base of nearly every food chain.\n2. Key Vocabulary\nTerm Meaning\nChlorophyll The green pigment that absorbs sunlight\nChloroplast The part of a plant cell where photosynthesis happens\nGlucose A simple sugar the plant uses for energy\nStomata Tiny pores on leaves that let gases in and out\nProducer An organism that makes its own food\n\nPage 2:\nSample Lesson: Photosynthesis | Page 2\n3. The Photosynthesis Equation\nWord equation:\nCarbon dioxide + Water + Light energy ® Glucose + Oxygen\nChemical equation:\n6CO2 + 6H2O + light ® C6H12O6 + 6O2\n4. How It Works\nPhotosynthesis happens in a few simple steps:\n1 Roots absorb water from the soil and send it up to the leaves.\n2 Stomata let carbon dioxide enter the leaf from the air.\n3 Chlorophyll in the chloroplasts captures sunlight.\n4 The plant uses that energy to convert water and carbon dioxide into glucose.\n5 Oxygen is released into the air through the stomata.\n5. Factors That Affect Photosynthesis\n Light intensity: more light usually means faster photosynthesis, up to a limit.\n Carbon dioxide level: more CO2 can increase the rate.\n Temperature: enzymes work best at moderate temperatures; extreme heat slows the process.\n Water supply: a shortage causes stomata to close, reducing CO2 intake.\n\nPage 3:\nSample Lesson: Photosynthesis | Page 3\nQuick Check Quiz\n1. What gas do plants take in for photosynthesis?\n_______________________________________________\n2. Which pigment makes leaves green?\n_______________________________________________\n3. Where in the cell does photosynthesis occur?\n_______________________________________________\n4. What are the two products of photosynthesis?\n_______________________________________________\n5. Name one factor that affects the rate of photosynthesis.\n_______________________________________________\nAnswer Key\n1. Carbon dioxide\n2. Chlorophyll\n3. Chloroplasts\n4. Glucose and oxygen\n5. Light, CO2, temperature, or water\nSummary\nPhotosynthesis lets plants convert light energy into chemical energy stored in glucose, releasing\noxygen as a by-product. It depends on sunlight, water, carbon dioxide, and chlorophyll, and it\nsupports almost all life on Earth.', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, 8, '2026-12-06 11:36:40'),
(15, 21, 'understanding networking security', '# Lesson: Understanding Network Security\r\n\r\n**Subject:** Information Technology  \r\n**Topic:** Network Security Fundamentals  \r\n**Lesson Level:** Beginner\r\n\r\n## 1. Introduction to Network Security\r\n\r\nNetwork security refers to the practices, technologies, and policies used to protect computer networks from unauthorized access, misuse, modification, and destruction. It aims to maintain the confidentiality, integrity, and availability of information transmitted across a network.\r\n\r\nOrganizations rely on network security to protect sensitive information, prevent cyberattacks, and ensure that their computer systems remain operational. Without proper security measures, attackers may gain access to private data, disrupt services, or use compromised devices to attack other systems.\r\n\r\n## 2. Objectives of Network Security\r\n\r\nNetwork security focuses on three major objectives:\r\n\r\n### 2.1 Confidentiality\r\n\r\nConfidentiality ensures that information is accessible only to authorized individuals or systems. It prevents unauthorized users from viewing sensitive information.\r\n\r\nFor example, a university uses passwords and access permissions to ensure that only authorized personnel can view student records.\r\n\r\n### 2.2 Integrity\r\n\r\nIntegrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person.\r\n\r\nFor example, a banking system must protect transaction records from unauthorized modification to maintain accurate account balances.\r\n\r\n### 2.3 Availability\r\n\r\nAvailability ensures that network resources and information remain accessible to authorized users whenever needed.\r\n\r\nFor example, an online learning platform must remain accessible to students and instructors during scheduled classes and examinations.\r\n\r\nThese three objectives are commonly known as the CIA Triad: Confidentiality, Integrity, and Availability.\r\n\r\n## 3. Common Network Security Threats\r\n\r\nA network security threat is any potential danger that may compromise a network or its information.\r\n\r\n### 3.1 Malware\r\n\r\nMalware is malicious software designed to damage, disrupt, or gain unauthorized access to computer systems. Common types include viruses, worms, ransomware, and spyware.\r\n\r\nA virus attaches itself to legitimate files or programs and may spread when the infected file is executed. A worm can independently replicate and spread across networks. Ransomware encrypts a victim\'s files and demands payment for their recovery. Spyware secretly collects information about a user\'s activities.\r\n\r\n### 3.2 Phishing\r\n\r\nPhishing is a social engineering technique in which attackers impersonate trusted individuals or organizations to trick users into revealing confidential information.\r\n\r\nA phishing message may contain a fake login page that looks similar to a legitimate website. When a user enters their credentials, the attacker may capture the information.\r\n\r\n### 3.3 Denial-of-Service Attack\r\n\r\nA Denial-of-Service (DoS) attack attempts to make a network service or computer system unavailable by overwhelming it with excessive requests or traffic.\r\n\r\nA Distributed Denial-of-Service (DDoS) attack uses multiple compromised devices to send traffic toward a target simultaneously.\r\n\r\n### 3.4 Man-in-the-Middle Attack\r\n\r\nA Man-in-the-Middle (MitM) attack occurs when an attacker secretly intercepts or potentially modifies communication between two parties.\r\n\r\nFor example, an attacker may exploit an unsecured public Wi-Fi connection to intercept information exchanged between a user and a website.\r\n\r\n## 4. Network Security Devices and Technologies\r\n\r\nSeveral devices and technologies help protect computer networks.\r\n\r\n### 4.1 Firewall\r\n\r\nA firewall is a security system that monitors and controls incoming and outgoing network traffic based on predefined security rules.\r\n\r\nIt can block unauthorized connections while allowing legitimate communication. Firewalls may be implemented as hardware devices, software applications, or cloud-based services.\r\n\r\n### 4.2 Antivirus Software\r\n\r\nAntivirus software detects, prevents, and removes malicious software. It commonly uses signature-based detection, behavioral analysis, and other techniques to identify potential threats.\r\n\r\nRegular updates are important because new malware variants appear continuously.\r\n\r\n### 4.3 Intrusion Detection System (IDS)\r\n\r\nAn Intrusion Detection System monitors network or system activities to identify suspicious behavior or possible security violations.\r\n\r\nAn IDS primarily detects and alerts administrators about potential threats. It does not necessarily block the detected activity.\r\n\r\n### 4.4 Intrusion Prevention System (IPS)\r\n\r\nAn Intrusion Prevention System monitors network traffic and can automatically take action to prevent detected threats.\r\n\r\nUnlike an IDS, which focuses on detection and alerts, an IPS can block malicious traffic or terminate suspicious connections.\r\n\r\n## 5. Network Security Practices\r\n\r\nOrganizations and individual users can reduce security risks by following proper network security practices.\r\n\r\n**Use strong passwords.** Passwords should be difficult to guess and should not be reused across multiple accounts. Multi-factor authentication provides an additional layer of protection.\r\n\r\n**Keep software updated.** Operating systems, applications, and network devices should receive security updates to address known vulnerabilities.\r\n\r\n**Use encryption.** Encryption converts readable information into an encoded format that can only be understood by authorized parties with the appropriate decryption key.\r\n\r\n**Secure wireless networks.** Wi-Fi networks should use modern security protocols, strong passwords, and appropriate access restrictions.\r\n\r\n**Perform regular backups.** Backups help restore important information when files are lost, damaged, or encrypted by ransomware.\r\n\r\n**Monitor network activity.** Regular monitoring can help administrators identify unusual traffic patterns and suspicious connections.\r\n\r\n## 6. Importance of Network Security\r\n\r\nNetwork security is important because modern organizations depend on digital communication and information systems. A security incident can result in financial losses, privacy violations, operational disruptions, and damage to an organization\'s reputation.\r\n\r\nEducational institutions use network security to protect student information and learning platforms. Businesses use it to secure customer records, financial transactions, and internal communications. Government agencies use it to protect sensitive public information and essential services.\r\n\r\nEffective network security requires a combination of technology, security policies, user awareness, and continuous monitoring.\r\n\r\n## 7. Conclusion\r\n\r\nNetwork security protects computer networks and the information transmitted through them. Its primary objectives are confidentiality, integrity, and availability. Threats such as malware, phishing, DoS attacks, and MitM attacks can compromise network resources. Firewalls, antivirus software, IDS, and IPS help detect and prevent these threats.\r\n\r\nBy applying strong authentication, software updates, encryption, secure wireless configurations, and regular backups, individuals and organizations can reduce security risks and maintain safer network environments.\r\n\r\n## References for Further Reading\r\n\r\n- National Institute of Standards and Technology (NIST): Cybersecurity Framework.\r\n- Cybersecurity and Infrastructure Security Agency (CISA): Cybersecurity Best Practices.\r\n- Cisco Networking Academy: Introduction to Cybersecurity.', '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', '6603acf0535fc0f40dbbb8531cec0898760ed321b429b09a7c691febb0f4ecc2', 1, 9, '2026-12-14 17:48:55'),
(16, 22, 'Linear Equations in One Variable', '# **MATHEMATICS LESSON**\r\n\r\n## **Topic: Linear Equations in One Variable**\r\n\r\n### **1. Introduction**\r\n\r\nA linear equation in one variable is a mathematical statement that contains an unknown value, usually represented by a letter such as \\\\(x\\\\), and has an equal sign.\r\n\r\nThe highest exponent of the variable in a linear equation is 1.\r\n\r\nExamples:\r\n\r\n- \\\\(x + 5 = 12\\\\)\r\n- \\\\(2x = 16\\\\)\r\n- \\\\(3x - 4 = 11\\\\)\r\n- \\\\(5x + 2 = 22\\\\)\r\n\r\nThe goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\r\n\r\n### **2. Basic Properties of Equality**\r\n\r\nWhen solving equations, the same operation must be performed on both sides to maintain equality.\r\n\r\n**Addition Property**\r\n\r\nAdding the same number to both sides of an equation does not change its equality.\r\n\r\nExample:\r\n\r\n\\\\[ x - 4 = 10 \\\\]\r\n\r\nAdd 4 to both sides:\r\n\r\n\\\\[ x - 4 + 4 = 10 + 4 \\\\]\r\n\r\n\\\\[ x = 14 \\\\]\r\n\r\n**Subtraction Property**\r\n\r\nSubtracting the same number from both sides maintains equality.\r\n\r\nExample:\r\n\r\n\\\\[ x + 7 = 15 \\\\]\r\n\r\nSubtract 7 from both sides:\r\n\r\n\\\\[ x + 7 - 7 = 15 - 7 \\\\]\r\n\r\n\\\\[ x = 8 \\\\]\r\n\r\n**Multiplication Property**\r\n\r\nMultiplying both sides by the same number maintains equality.\r\n\r\nExample:\r\n\r\n\\\\[ \\frac{x}{3} = 6 \\\\]\r\n\r\nMultiply both sides by 3:\r\n\r\n\\\\[ x = 6(3) \\\\]\r\n\r\n\\\\[ x = 18 \\\\]\r\n\r\n**Division Property**\r\n\r\nDividing both sides by the same nonzero number maintains equality.\r\n\r\nExample:\r\n\r\n\\\\[ 4x = 20 \\\\]\r\n\r\nDivide both sides by 4:\r\n\r\n\\\\[ \\frac{4x}{4} = \\frac{20}{4} \\\\]\r\n\r\n\\\\[ x = 5 \\\\]\r\n\r\n### **3. Steps in Solving Linear Equations**\r\n\r\nFollow these steps when solving a linear equation:\r\n\r\n1. Simplify both sides by combining like terms, if necessary.\r\n2. Move variable terms to one side of the equation.\r\n3. Move constant terms to the opposite side.\r\n4. Divide or multiply to isolate the variable.\r\n5. Check the answer by substituting the value into the original equation.\r\n\r\n### **4. Solving Linear Equations with Examples**\r\n\r\n**Example 1: Basic Linear Equation**\r\n\r\nSolve:\r\n\r\n\\\\[ 2x + 5 = 17 \\\\]\r\n\r\nStep 1: Subtract 5 from both sides.\r\n\r\n\\\\[ 2x = 17 - 5 \\\\]\r\n\r\nStep 2: Simplify.\r\n\r\n\\\\[ 2x = 12 \\\\]\r\n\r\nStep 3: Divide both sides by 2.\r\n\r\n\\\\[ x = \\frac{12}{2} \\\\]\r\n\r\nFinal Answer:\r\n\r\n\\\\[ \\boxed{x = 6} \\\\]\r\n\r\n**Example 2: Equation with Variables on Both Sides**\r\n\r\nSolve:\r\n\r\n\\\\[ 5x + 3 = 2x + 15 \\\\]\r\n\r\nStep 1: Subtract \\\\(2x\\\\) from both sides.\r\n\r\n\\\\[ 5x - 2x + 3 = 15 \\\\]\r\n\r\nStep 2: Simplify.\r\n\r\n\\\\[ 3x + 3 = 15 \\\\]\r\n\r\nStep 3: Subtract 3 from both sides.\r\n\r\n\\\\[ 3x = 12 \\\\]\r\n\r\nStep 4: Divide both sides by 3.\r\n\r\n\\\\[ x = 4 \\\\]\r\n\r\nFinal Answer:\r\n\r\n\\\\[ \\boxed{x = 4} \\\\]\r\n\r\n**Example 3: Equation with Parentheses**\r\n\r\nSolve:\r\n\r\n\\\\[ 3(x + 2) = 18 \\\\]\r\n\r\nStep 1: Apply the distributive property.\r\n\r\n\\\\[ 3x + 6 = 18 \\\\]\r\n\r\nStep 2: Subtract 6 from both sides.\r\n\r\n\\\\[ 3x = 12 \\\\]\r\n\r\nStep 3: Divide both sides by 3.\r\n\r\n\\\\[ x = 4 \\\\]\r\n\r\nFinal Answer:\r\n\r\n\\\\[ \\boxed{x = 4} \\\\]\r\n\r\n### **5. Checking the Solution**\r\n\r\nA solution can be verified by substituting the value of the variable into the original equation.\r\n\r\nGiven:\r\n\r\n\\\\[ 2x + 5 = 17 \\\\]\r\n\r\nSubstitute \\\\(x = 6\\\\):\r\n\r\n\\\\[ 2(6) + 5 = 17 \\\\]\r\n\r\n\\\\[ 12 + 5 = 17 \\\\]\r\n\r\n\\\\[ 17 = 17 \\\\]\r\n\r\nSince both sides are equal, the solution is correct.\r\n\r\n### **6. Applications of Linear Equations in Real Life**\r\n\r\nLinear equations are used in different real-life situations, including:\r\n\r\n- **Shopping:** Calculating the price of items when the total cost is known.\r\n- **Budgeting:** Determining how much money remains after expenses.\r\n- **Transportation:** Calculating travel costs based on distance or fixed fees.\r\n- **Education:** Solving mathematical problems involving unknown quantities.\r\n- **Business:** Determining costs, revenue, and basic profit calculations.\r\n\r\n**Example:**\r\n\r\nA student buys 3 identical notebooks for ₱90. How much does each notebook cost?\r\n\r\nLet \\\\(x\\\\) represent the price of one notebook.\r\n\r\n\\\\[ 3x = 90 \\\\]\r\n\r\nDivide both sides by 3:\r\n\r\n\\\\[ x = 30 \\\\]\r\n\r\nTherefore, each notebook costs ₱30.\r\n\r\n### **7. Summary**\r\n\r\nA linear equation in one variable is an equation whose variable has a highest exponent of 1. Its main purpose is to determine the unknown value that makes the equation true.\r\n\r\nThe properties of equality allow mathematical operations to be performed on both sides without changing the equation\'s balance. By applying addition, subtraction, multiplication, and division correctly, linear equations can be solved systematically.\r\n\r\nUnderstanding linear equations provides a foundation for more advanced mathematical topics, including algebra, functions, and problem-solving applications.', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 'c2781c6b1b376ae7c48786273064a6bf47f5299b0728ca9341f12a4f6dcd68b2', 1, 10, '2026-12-15 18:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_chunks`
--

CREATE TABLE `lesson_chunks` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_version` int(11) NOT NULL,
  `chunk_index` int(11) NOT NULL,
  `knowledge_chunk_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lesson_chunks`
--

INSERT INTO `lesson_chunks` (`id`, `lesson_id`, `source_version`, `chunk_index`, `knowledge_chunk_id`) VALUES
(2, 2, 1, 0, 2),
(3, 2, 1, 1, 3),
(4, 2, 1, 2, 4),
(5, 2, 1, 3, 5),
(6, 2, 1, 4, 6),
(7, 2, 1, 5, 7),
(8, 2, 1, 6, 8),
(9, 2, 1, 7, 9),
(10, 2, 1, 8, 10),
(11, 2, 1, 9, 11),
(12, 2, 1, 10, 12),
(13, 2, 1, 11, 13),
(14, 2, 1, 12, 14),
(15, 2, 1, 13, 15),
(16, 2, 1, 14, 16),
(17, 2, 1, 15, 17),
(18, 3, 1, 0, 18),
(19, 3, 1, 1, 19),
(20, 3, 1, 2, 20),
(21, 3, 1, 3, 21),
(22, 3, 1, 4, 22),
(23, 3, 1, 5, 23),
(24, 3, 1, 6, 24),
(25, 3, 1, 7, 25),
(26, 3, 1, 8, 26),
(27, 3, 1, 9, 27),
(28, 3, 1, 10, 28),
(29, 3, 1, 11, 29),
(30, 3, 1, 12, 30),
(31, 3, 1, 13, 31),
(32, 3, 1, 14, 32),
(33, 3, 1, 15, 33),
(34, 3, 1, 16, 34),
(35, 3, 1, 17, 35),
(36, 3, 1, 18, 36),
(37, 3, 1, 19, 37),
(38, 3, 1, 20, 38),
(39, 3, 1, 21, 39),
(40, 3, 1, 22, 40),
(41, 3, 1, 23, 41),
(42, 3, 1, 24, 42),
(43, 3, 1, 25, 43),
(44, 3, 1, 26, 44),
(45, 3, 1, 27, 45),
(46, 3, 1, 28, 46),
(47, 3, 1, 29, 47),
(48, 3, 1, 30, 48),
(49, 3, 1, 31, 49),
(50, 3, 1, 32, 50),
(51, 3, 1, 33, 51),
(52, 3, 1, 34, 52),
(53, 3, 1, 35, 53),
(54, 3, 1, 36, 54),
(55, 3, 1, 37, 55),
(56, 3, 1, 38, 56),
(57, 3, 1, 39, 57),
(58, 4, 1, 0, 58),
(59, 4, 1, 1, 59),
(60, 4, 1, 2, 60),
(61, 4, 1, 3, 61),
(62, 4, 1, 4, 62),
(63, 4, 1, 5, 63),
(64, 4, 1, 6, 64),
(65, 4, 1, 7, 65),
(66, 4, 1, 8, 66),
(67, 4, 1, 9, 67),
(68, 4, 1, 10, 68),
(69, 4, 1, 11, 69),
(70, 4, 1, 12, 70),
(71, 4, 1, 13, 71),
(72, 4, 1, 14, 72),
(73, 4, 1, 15, 73),
(74, 4, 1, 16, 74),
(75, 4, 1, 17, 75),
(76, 4, 1, 18, 76),
(77, 4, 1, 19, 77),
(78, 4, 1, 20, 78),
(79, 4, 1, 21, 79),
(80, 4, 1, 22, 80),
(81, 4, 1, 23, 81),
(82, 4, 1, 24, 82),
(83, 4, 1, 25, 83),
(84, 4, 1, 26, 84),
(85, 4, 1, 27, 85),
(86, 4, 1, 28, 86),
(87, 4, 1, 29, 87),
(88, 4, 1, 30, 88),
(89, 4, 1, 31, 89),
(90, 4, 1, 32, 90),
(91, 4, 1, 33, 91),
(92, 4, 1, 34, 92),
(93, 4, 1, 35, 93),
(94, 4, 1, 36, 94),
(95, 4, 1, 37, 95),
(96, 4, 1, 38, 96),
(97, 4, 1, 39, 97),
(98, 5, 1, 0, 98),
(99, 5, 1, 1, 99),
(100, 5, 1, 2, 100),
(101, 5, 1, 3, 101),
(102, 5, 1, 4, 102),
(103, 5, 1, 5, 103),
(104, 5, 1, 6, 104),
(105, 5, 1, 7, 105),
(106, 5, 1, 8, 106),
(107, 5, 1, 9, 107),
(108, 5, 1, 10, 108),
(109, 5, 1, 11, 109),
(110, 5, 1, 12, 110),
(111, 5, 1, 13, 111),
(112, 5, 1, 14, 112),
(113, 5, 1, 15, 113),
(114, 5, 1, 16, 114),
(115, 5, 1, 17, 115),
(116, 5, 1, 18, 116),
(117, 5, 1, 19, 117),
(118, 5, 1, 20, 118),
(122, 9, 1, 0, 122),
(123, 10, 1, 0, 123),
(124, 10, 1, 1, 124),
(125, 10, 1, 2, 125),
(126, 10, 1, 3, 126),
(127, 10, 1, 4, 127),
(128, 10, 1, 5, 128),
(129, 10, 1, 6, 129),
(130, 10, 1, 7, 130),
(131, 10, 1, 8, 131),
(132, 10, 1, 9, 132),
(133, 10, 1, 10, 133),
(134, 10, 1, 11, 134),
(135, 10, 1, 12, 135),
(136, 10, 1, 13, 136),
(137, 10, 1, 14, 137),
(138, 10, 1, 15, 138),
(139, 10, 1, 16, 139),
(140, 10, 1, 17, 140),
(141, 10, 1, 18, 141),
(142, 10, 1, 19, 142),
(143, 10, 1, 20, 143),
(144, 10, 1, 21, 144),
(145, 10, 1, 22, 145),
(146, 10, 1, 23, 146),
(147, 10, 1, 24, 147),
(148, 10, 1, 25, 148),
(149, 10, 1, 26, 149),
(150, 10, 1, 27, 150),
(151, 10, 1, 28, 151),
(152, 10, 1, 29, 152),
(153, 10, 1, 30, 153),
(154, 10, 1, 31, 154),
(155, 10, 1, 32, 155),
(156, 10, 1, 33, 156),
(157, 10, 1, 34, 157),
(158, 10, 1, 35, 158),
(159, 10, 1, 36, 159),
(160, 10, 1, 37, 160),
(161, 10, 1, 38, 161),
(162, 10, 1, 39, 162),
(163, 11, 1, 0, 163),
(164, 11, 1, 1, 164),
(165, 11, 1, 2, 165),
(166, 11, 1, 3, 166),
(167, 11, 1, 4, 167),
(168, 11, 1, 5, 168),
(169, 11, 1, 6, 169),
(170, 11, 1, 7, 170),
(171, 11, 1, 8, 171),
(172, 11, 1, 9, 172),
(173, 11, 1, 10, 173),
(174, 11, 1, 11, 174),
(175, 11, 1, 12, 175),
(176, 11, 1, 13, 176),
(177, 11, 1, 14, 177),
(178, 11, 1, 15, 178),
(179, 11, 1, 16, 179),
(180, 11, 1, 17, 180),
(181, 11, 1, 18, 181),
(182, 11, 1, 19, 182),
(183, 11, 1, 20, 183),
(184, 11, 1, 21, 184),
(185, 11, 1, 22, 185),
(186, 11, 1, 23, 186),
(187, 11, 1, 24, 187),
(188, 11, 1, 25, 188),
(189, 11, 1, 26, 189),
(190, 11, 1, 27, 190),
(191, 11, 1, 28, 191),
(192, 11, 1, 29, 192),
(193, 11, 1, 30, 193),
(194, 11, 1, 31, 194),
(195, 11, 1, 32, 195),
(196, 11, 1, 33, 196),
(197, 11, 1, 34, 197),
(198, 11, 1, 35, 198),
(199, 11, 1, 36, 199),
(200, 11, 1, 37, 200),
(201, 11, 1, 38, 201),
(202, 11, 1, 39, 202),
(203, 13, 1, 0, 203),
(204, 13, 1, 1, 204),
(205, 13, 1, 2, 205),
(206, 15, 1, 0, 206),
(207, 15, 1, 1, 207),
(208, 16, 1, 0, 208);

-- --------------------------------------------------------

--
-- Table structure for table `lesson_embeddings`
--

CREATE TABLE `lesson_embeddings` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_hash` char(64) NOT NULL,
  `model` varchar(100) NOT NULL,
  `embedding_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `micro_progress`
--

CREATE TABLE `micro_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_version` int(11) NOT NULL,
  `count_mode` enum('auto','fixed') NOT NULL DEFAULT 'fixed',
  `unit_count` int(11) NOT NULL DEFAULT 10,
  `unit_index` int(11) NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `attempts` int(11) NOT NULL DEFAULT 1,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `micro_progress`
--

INSERT INTO `micro_progress` (`id`, `user_id`, `lesson_id`, `source_version`, `count_mode`, `unit_count`, `unit_index`, `is_correct`, `attempts`, `completed_at`) VALUES
(6, 1, 2, 1, 'fixed', 10, 0, 0, 1, '2026-10-17 15:02:36'),
(7, 1, 2, 1, 'fixed', 10, 1, 0, 1, '2026-10-17 15:02:37'),
(8, 1, 2, 1, 'fixed', 10, 2, 1, 1, '2026-10-17 15:02:52'),
(9, 1, 2, 1, 'fixed', 10, 3, 0, 1, '2026-10-17 15:02:55'),
(10, 1, 2, 1, 'fixed', 10, 4, 0, 1, '2026-10-17 15:02:56'),
(11, 1, 2, 1, 'fixed', 10, 5, 0, 1, '2026-10-17 15:02:57'),
(12, 1, 2, 1, 'fixed', 10, 6, 0, 1, '2026-10-17 15:02:59'),
(13, 1, 2, 1, 'fixed', 10, 7, 0, 1, '2026-10-17 15:03:00'),
(14, 1, 2, 1, 'fixed', 10, 8, 0, 1, '2026-10-17 15:03:02'),
(15, 1, 2, 1, 'fixed', 10, 9, 0, 1, '2026-10-17 15:03:05'),
(21, 1, 3, 1, 'fixed', 10, 0, 0, 1, '2026-10-17 16:10:26'),
(22, 7, 10, 1, 'fixed', 10, 0, 1, 2, '2026-12-06 12:13:48'),
(23, 7, 10, 1, 'fixed', 10, 1, 0, 1, '2026-12-02 08:01:27'),
(24, 7, 10, 1, 'fixed', 10, 2, 0, 1, '2026-12-02 08:01:33'),
(25, 7, 10, 1, 'fixed', 10, 3, 0, 1, '2026-12-02 08:01:35'),
(26, 7, 10, 1, 'fixed', 10, 4, 0, 1, '2026-12-02 08:01:38'),
(27, 7, 10, 1, 'fixed', 10, 5, 0, 1, '2026-12-02 08:01:40'),
(28, 7, 10, 1, 'fixed', 10, 6, 0, 1, '2026-12-02 08:01:42'),
(29, 7, 10, 1, 'fixed', 10, 7, 1, 1, '2026-12-02 08:01:44'),
(30, 7, 10, 1, 'fixed', 10, 8, 1, 1, '2026-12-02 08:01:49'),
(31, 7, 10, 1, 'fixed', 10, 9, 1, 1, '2026-12-02 08:01:52'),
(32, 7, 9, 1, 'fixed', 10, 0, 1, 1, '2026-12-02 17:02:15'),
(33, 7, 9, 1, 'fixed', 10, 1, 1, 1, '2026-12-02 17:02:19'),
(34, 7, 9, 1, 'fixed', 10, 2, 1, 1, '2026-12-02 17:02:22'),
(35, 7, 9, 1, 'fixed', 10, 3, 0, 1, '2026-12-02 17:02:27'),
(36, 7, 9, 1, 'fixed', 10, 4, 1, 1, '2026-12-02 17:02:30'),
(37, 7, 9, 1, 'fixed', 10, 5, 0, 1, '2026-12-02 17:02:33'),
(38, 7, 9, 1, 'fixed', 10, 6, 1, 1, '2026-12-02 17:02:35'),
(39, 7, 9, 1, 'fixed', 10, 7, 1, 1, '2026-12-02 17:02:41'),
(40, 7, 9, 1, 'fixed', 10, 8, 1, 1, '2026-12-02 17:02:44'),
(41, 7, 9, 1, 'fixed', 10, 9, 1, 1, '2026-12-02 17:02:50'),
(43, 7, 10, 1, 'auto', 25, 0, 0, 1, '2026-12-06 12:13:51'),
(44, 7, 10, 1, 'auto', 25, 1, 1, 1, '2026-12-06 12:13:55'),
(45, 7, 10, 1, 'auto', 25, 2, 1, 1, '2026-12-06 12:13:58'),
(46, 7, 10, 1, 'auto', 25, 3, 0, 1, '2026-12-14 17:22:29'),
(47, 7, 10, 1, 'auto', 25, 4, 1, 1, '2026-12-14 17:22:32'),
(48, 7, 10, 1, 'auto', 25, 5, 1, 1, '2026-12-14 17:22:34'),
(49, 7, 15, 1, 'auto', 25, 0, 1, 1, '2026-12-15 16:43:24'),
(50, 7, 15, 1, 'auto', 25, 1, 0, 1, '2026-12-15 16:43:27'),
(51, 7, 15, 1, 'auto', 25, 2, 1, 1, '2026-12-15 16:43:30'),
(52, 7, 15, 1, 'auto', 25, 3, 1, 1, '2026-12-15 16:43:33'),
(53, 7, 15, 1, 'auto', 25, 5, 1, 1, '2026-12-15 16:43:35'),
(54, 7, 15, 1, 'auto', 25, 6, 0, 1, '2026-12-15 16:43:36'),
(55, 7, 15, 1, 'auto', 25, 7, 1, 1, '2026-12-15 16:43:40'),
(56, 7, 15, 1, 'auto', 25, 9, 0, 1, '2026-12-15 16:43:45'),
(57, 7, 15, 1, 'auto', 25, 10, 1, 1, '2026-12-15 16:43:48'),
(58, 7, 15, 1, 'auto', 25, 11, 1, 1, '2026-12-15 16:43:50'),
(59, 7, 15, 1, 'auto', 25, 12, 1, 1, '2026-12-15 16:43:52'),
(60, 7, 15, 1, 'auto', 25, 13, 1, 1, '2026-12-15 16:43:53'),
(61, 7, 15, 1, 'auto', 25, 14, 1, 1, '2026-12-15 16:43:58'),
(62, 7, 15, 1, 'auto', 25, 15, 0, 1, '2026-12-15 16:44:00'),
(63, 7, 15, 1, 'auto', 25, 16, 0, 1, '2026-12-15 16:44:01'),
(64, 7, 15, 1, 'auto', 25, 17, 1, 1, '2026-12-15 16:44:02'),
(65, 7, 15, 1, 'auto', 25, 18, 1, 1, '2026-12-15 16:44:04'),
(66, 7, 15, 1, 'auto', 25, 19, 1, 1, '2026-12-15 16:44:05'),
(67, 7, 15, 1, 'auto', 25, 20, 1, 1, '2026-12-15 16:44:07'),
(68, 7, 15, 1, 'auto', 25, 21, 0, 1, '2026-12-15 16:44:09'),
(69, 7, 15, 1, 'auto', 25, 22, 1, 1, '2026-12-15 16:44:10'),
(70, 7, 15, 1, 'auto', 25, 23, 0, 1, '2026-12-15 16:44:12'),
(71, 7, 15, 1, 'auto', 25, 24, 1, 1, '2026-12-15 16:44:13');

-- --------------------------------------------------------

--
-- Table structure for table `micro_units`
--

CREATE TABLE `micro_units` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_hash` char(64) DEFAULT NULL,
  `source_version` int(11) NOT NULL,
  `count_mode` enum('auto','fixed') NOT NULL DEFAULT 'fixed',
  `unit_count` int(11) NOT NULL DEFAULT 10,
  `units` longtext NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `micro_units`
--

INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(1, 3, '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, 'fixed', 10, '[{\"title\":\"Kalinawan sa Pagpapahayag\",\"content\":\"Ang kalinawan ay nangangahulugang ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig. Mahalaga ito upang maiwasan ang kalituhan at maling interpretasyon, at mas madaling maunawaan ang impormasyon. Upang makamit ito, gumamit ng simpleng salita, iwasan ang malabo o hindi direktang pahayag, at gumamit ng konkretong halimbawa tulad ng pagsasabing Ipasa ang report bago mag-3:00 PM sa halip na Ipasa mo agad.\",\"takeaway\":\"Ang kalinawan ay nag-iwas sa kalituhan sa pamamagitan ng paggamit ng mga simpleng salita at konkretong halimbawa.\",\"question\":\"Ano ang pangunahing kahalagahan ng kalinawan sa pagpapahayag?\",\"options\":[\"Naiiwasan ang kalituhan at maling interpretasyon\",\"Gumagamit ito ng maraming teknikal na termino\",\"Pinapahaba nito ang mensahe\",\"Nagiging kumplikado ang daloy ng ideya\"],\"answer\":0},{\"title\":\"Organisasyon ng Impormasyon\",\"content\":\"Ang organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon. Mahalaga ito dahil mas madaling nasusundan ang mensahe at nagiging maayos ang daloy ng mga ideya. Upang makamit ito, ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod at gumamit ng malinaw na simula, katawan, at konklusyon. Halimbawa sa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.\",\"takeaway\":\"Ang organisasyon ay nagbibigay ng maayos at lohikal na pagkakasunod-sunod ng mga ideya.\",\"question\":\"Paano makakamit ang tamang organisasyon sa isang presentasyon?\",\"options\":[\"Pag-unahin ang konklusyon bago ang paksa\",\"Gumamit ng malinaw na simula, katawan, at konklusyon\",\"Huwag sundin ang lohikal na pagkakasunod-sunod\",\"Ilagay ang lahat ng impormasyon sa huling bahagi\"],\"answer\":1},{\"title\":\"Tiwala sa Sarili\",\"content\":\"Ang tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad. Nagiging mas kapani-paniwala ang tagapagsalita at nakakatulong ito upang maipahayag nang maayos ang kaalaman. Upang makamit ito, kinakailangang magkaroon ng sapat na kaalaman sa paksa, maghanda bago magsalita, at magsanay sa pagpapahayag. Isang halimbawa nito ay sa job interview, kung saan kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.\",\"takeaway\":\"Ang tiwala sa sarili ay nagbibigay ng kumpiyansa at awtoridad upang maging mas kapani-paniwala ang tagapagsalita.\",\"question\":\"Ano ang dapat gawin upang makamit ang tiwala sa sarili sa pagpapahayag?\",\"options\":[\"Magkaroon ng sapat na kaalaman at maghanda bago magsalita\",\"Huwag nang magsanay at umasa sa tyansa\",\"Iwasan ang pag-alam sa paksa\",\"Magsalita nang mabilis nang walang kahandaan\"],\"answer\":0},{\"title\":\"Target Awdyens\",\"content\":\"Ang target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe. Dahil dito, nagiging mas angkop ang paraan ng pagpapahayag at mas madaling nauunawaan ng awdyens ang mensahe. Upang makamit ito, alamin kung sino ang iyong awdyens at iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman. Halimbawa, sa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.\",\"takeaway\":\"Ang pagkilala sa target awdyens ay tumutulong upang maiangkop ang wika at nilalaman sa kanilang antas ng kaalaman.\",\"question\":\"Bakit mahalagang alamin ang target awdyens?\",\"options\":[\"Para magamit ang pinakamahirap na teknikal na termino\",\"Para maging angkop ang paraan ng pagpapahayag sa kanilang pangangailangan\",\"Para maiwasan ang pakikinig sa kanila\",\"Para hindi na kailanganin ang wika at nilalaman\"],\"answer\":1},{\"title\":\"Teknikal na Katumpakan\",\"content\":\"Ang teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit. Pinapanatili nito ang kredibilidad ng tagapagsalita, naiiwasan ang maling impormasyon, at nagiging mapagkakatiwalaan ang presentasyon. Upang makamit ito, suriin ang mga datos at impormasyon bago gamitin, gumamit ng tamang terminolohiya, at tiyaking walang maling detalye. Halimbawa, sa isang business proposal, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.\",\"takeaway\":\"Ang teknikal na katumpakan ay nagpapanatili ng kredibilidad sa pamamagitan ng paggamit ng mga tamang datos at impormasyon.\",\"question\":\"Ano ang epekto ng teknikal na katumpakan sa isang presentasyon?\",\"options\":[\"Nagiging mapagkakatiwalaan at pinapanatili ang kredibilidad\",\"Nagiging dahilan ng maling impormasyon\",\"Nawawala ang tiwala ng tagapakinig sa mga datos\",\"Binabalewala ang tamang terminolohiya\"],\"answer\":0},{\"title\":\"Elevator Pitch\",\"content\":\"Ang elevator pitch ay isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap. Binubuo ito ng mahalagang bahagi tulad ng Hook na nakakakuha ng atensyon, Pagpapakilala na ipinapakilala ang sarili o ideya, Mensahe na ipinapaliwanag ang mahalagang punto, at Call to Action na nagsasabi kung ano ang susunod na hakbang. Isang halimbawa nito ay ang isang estudyante na maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.\",\"takeaway\":\"Ang elevator pitch ay isang maikling pagpapakilala upang makuha agad ang atensyon gamit ang hook, mensahe, at call to action.\",\"question\":\"Ano ang layunin ng hook sa isang elevator pitch?\",\"options\":[\"Tapusin ang buong usapan\",\"Magbigay ng mahabang paliwanag\",\"Makuha agad ang atensyon ng kausap\",\"Magpalit ng paksa\"],\"answer\":2},{\"title\":\"Pagpapakilala ng Sarili sa Panayam\",\"content\":\"Ang pagpapakilala ng sarili sa panayam ay propesyonal na pagpapakilala ng aplikante sa isang job interview. Maaaring banggitin dito ang pangalan, edukasyon, kasanayan, karanasan, at motibasyon. Mahalaga na ang mga impormasyong ibabahagi ay may kaugnayan sa posisyong inaaplayan. Halimbawa, ipinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.\",\"takeaway\":\"Sa panayam, ang pagpapakilala ng sarili ay dapat nakatuon sa mga impormasyong may kaugnayan sa inaaplapang posisyon.\",\"question\":\"Alin sa mga sumusunod ang HINDI karaniwang binabanggit sa propesyonal na pagpapakilala sa panayam?\",\"options\":[\"Edukasyon at kasanayan\",\"Paboritong kulay at pagkain\",\"Karanasan at motibasyon\",\"Pangalan\"],\"answer\":1},{\"title\":\"Pagsasalitang Pampubliko at Negosasyon\",\"content\":\"Ang pagsasalitang pampubliko ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe tulad ng talumpati at presentasyon. Samantala, ang negosasyon sa propesyonal na kapaligiran ay proseso ng pakikipag-usap upang makamit ang isang kasunduang kapaki-pakinabang para sa lahat ng partido. Kabilang sa mahahalagang kasanayan dito ang malinaw na pagpapahayag, aktibong pakikinig, katatagan sa pakikipag-usap, at pag-unawa sa pangangailangan ng kabilang panig.\",\"takeaway\":\"Ang negosasyon at pagsasalitang pampubliko ay nangangailangan ng malinaw na pagpapahayag at pag-unawa sa mga kasama.\",\"question\":\"Ano ang pangunahing layunin ng negosasyon sa propesyonal na kapaligiran?\",\"options\":[\"Makipagtalo sa kabilang panig\",\"Makamit ang isang kasunduang kapaki-pakinabang para sa lahat\",\"Magbigay ng mahabang talumpati sa madla\",\"Mag-isa sa pagdesisyon ng mga patakaran\"],\"answer\":1},{\"title\":\"Wastong Feedback Gamit ang SBI Framework\",\"content\":\"Ang feedback ay pagbibigay ng komento o obserbasyon upang matulungan ang isang tao na mapabuti ang kaniyang gawain o pagganap. Ginagamit dito ang SBI Framework na binubuo ng Situation kung saan tinutukoy ang eksaktong sitwasyon o okasyon, Behavior na inilalarawan ang tiyak na kilos na napansin, at Impact na nagpapaliwanag ng naging epekto ng kilos sa trabaho o grupo. Halimbawa, sa halip na sabihing Hindi ka maayos magtrabaho, tinutukoy kung anong kilos ang kailangang baguhin at ipinapaliwanag ang naging epekto nito.\",\"takeaway\":\"Ang SBI Framework sa pagbibigay ng feedback ay nakatuon sa sitwasyon, tiyak na kilos, at epekto nito.\",\"question\":\"Ano ang kinakatawan ng titik B sa SBI Framework ng pagbibigay ng feedback?\",\"options\":[\"Behavior o ang paglalarawan sa tiyak na kilos\",\"Business o ang takbo ng negosasyon\",\"Background o ang edukasyon ng tao\",\"Brief o ang maikling panimula\"],\"answer\":0},{\"title\":\"Konstruktibong Kritika at Call to Action\",\"content\":\"Ang konstruktibong kritika ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta, kung saan dapat itong tiyak, napapanahon, nakatuon sa kilos o resulta, at may mungkahing makatutulong habang iniinwasan ang personal na pag-atake. Ang call to action naman ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang, tulad ng paghikayat sa kanila na subukan ang produkto o bumili.\",\"takeaway\":\"Ang konstruktibong kritika ay naglalayong magpapabuti nang walang personal na pag-atake, samantalang ang call to action ay nagbibigay ng panawagan sa susunod na hakbang.\",\"question\":\"Alin ang dapat iwasan sa pagbibigay ng konstruktibong kritika?\",\"options\":[\"Pagbibigay ng mungkahi\",\"Personal na pag-atake o pagpuna sa pagkatao\",\"Pagiging tiyak sa kilos\",\"Pagtutok sa resulta\"],\"answer\":1}]', '2026-10-17 16:08:19'),
(2, 2, '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, 'fixed', 10, '[{\"title\":\"Introduction to Natural Law and Chapter Overview\",\"content\":\"This chapter covers Thomas Aquinas, the Greek heritage, and the essence and varieties of law based on the Summa Theologiae. The three learning outcomes guide us to trace the synthesis of Christian faith with Greek philosophy, distinguish the four laws which are Eternal, Natural, Human, and Divine, and apply natural-law reasoning to judge moral and legal issues.\",\"takeaway\":\"The chapter explores natural law by examining Aquinas, Greek philosophy, four types of law, and practical applications.\",\"question\":\"How many learning outcomes guide this chapter on Natural Law?\",\"options\":[\"Two\",\"Three\",\"Four\",\"Five\"],\"answer\":1},{\"title\":\"Defining Natural in Ethics\",\"content\":\"Everyday appeals to nature often use the word loosely to excuse or condemn behavior, pointing to raw instinct, animal behavior, cultural habit, or spontaneous feelings. However, if natural simply means what happens, it cannot tell us what is right. Aquinas answers that natural does not mean whatever occurs, but rather what fulfills the kind of being we are as rational creatures ordered toward a proper end.\",\"takeaway\":\"For Aquinas, natural means what fulfills our nature as rational creatures, not just whatever occurs.\",\"question\":\"According to Aquinas, what does the term natural mean in ethics?\",\"options\":[\"Raw instinct and animal behavior\",\"Whatever happens spontaneously\",\"What fulfills the kind of being we are as rational creatures\",\"Cultural habits shared by a community\"],\"answer\":2},{\"title\":\"Thomas Aquinas and His Core Vision\",\"content\":\"Thomas Aquinas lived from 1225 to 1274 and was a Dominican friar, theologian, philosopher, and Doctor of the Church whose masterwork is the Summa Theologiae. His core vision holds that we are created by God and ordered to return to God. Ethics is not blind obedience but follows from reason built into our nature. He synthesized Christian revelation with Greek philosophy from thinkers like Plato and Aristotle.\",\"takeaway\":\"Aquinas synthesized Christian revelation with Greek philosophy, teaching that ethics follows from reason built into our nature.\",\"question\":\"What is the name of Aquinas\'s masterwork mentioned in the text?\",\"options\":[\"Summa Theologiae\",\"The Republic\",\"Nicomachean Ethics\",\"City of God\"],\"answer\":0},{\"title\":\"The Greek Heritage: Plato and the Good\",\"content\":\"For Plato, all reality flows from and returns to the Good, with the Republic identifying the Form of the Good as the source of all truth and being. Neoplatonists viewed the One as flowing into all reality. Aquinas adapts this tradition by viewing God as the Good itself, serving as the source and goal of every creature so that every being exists, reflects God\'s goodness, and strives toward its end.\",\"takeaway\":\"Aquinas adapts Plato\'s Form of the Good by viewing God as the source and goal of every creature.\",\"question\":\"In Plato\'s Republic, what is described as the source of all truth and being?\",\"options\":[\"The First Cause\",\"The Form of the Good\",\"Eternal Law\",\"Divine Wisdom\"],\"answer\":1},{\"title\":\"Aristotle\'s Four Causes\",\"content\":\"To understand a thing fully, Aristotle uses four causes: the material cause asking what it is made of, the formal cause asking its nature or essence, the efficient cause asking what brought it about, and the final cause asking its end or purpose. Things develop in potency and act toward fulfilling their nature. For Aquinas, God is both the First Cause and the Final Cause of all, with human happiness ultimately found in God.\",\"takeaway\":\"Aristotle\'s four causes explain a thing\'s material, form, origin, and purpose, with God serving as the First and Final Cause.\",\"question\":\"Which cause answers the question regarding a thing\'s end or purpose?\",\"options\":[\"Material cause\",\"Formal cause\",\"Efficient cause\",\"Final cause\"],\"answer\":3},{\"title\":\"The Synthesis: Creation Is Ordered\",\"content\":\"Combining Plato\'s Good, Aristotle\'s purpose, and Christian creation results in a moral universe where God creates out of love. Each being has a determinate nature, and humans are unique rational beings who reach fulfillment through knowing and loving God freely and rationally. Divine Providence guides all things toward their proper end.\",\"takeaway\":\"God creates a moral universe where humans reach fulfillment through knowing and loving God rationally.\",\"question\":\"What makes human beings unique in the created order according to the text?\",\"options\":[\"They are the only physical creatures\",\"They reach fulfillment through knowing and loving God freely and rationally\",\"They are exempt from divine providence\",\"They create their own eternal laws\"],\"answer\":1},{\"title\":\"The Essence of Law: Four Marks\",\"content\":\"Law is defined as an ordinance of reason for the common good, made by authority, and promulgated. It has four marks. First, it is an ordinance of reason, meaning law is rational rather than the arbitrary will of the powerful. Second, it is for the common good, serving community flourishing. Third, it is made by legitimate authority. Fourth, it must be promulgated and made known.\",\"takeaway\":\"Law is defined as a rational ordinance for the common good, made by legitimate authority and promulgated.\",\"question\":\"Which of the following is NOT one of the four marks of law?\",\"options\":[\"Ordinance of reason\",\"For the common good\",\"Based on raw instinct\",\"Promulgated\"],\"answer\":2},{\"title\":\"Four Kinds of Law, in Order\",\"content\":\"All law shares the same essence, but they differ in source and scope. The four types of law are Eternal Law originating from God\'s divine wisdom and governing all creation, Natural Law coming from rational participation in Eternal Law and accessible to all through reason, Human Law originating from legitimate human authority for a community, and Divine Law coming from God\'s revelation in Scripture.\",\"takeaway\":\"The four kinds of law are Eternal, Natural, Human, and Divine, which differ in their source and scope.\",\"question\":\"What is the source of Natural Law?\",\"options\":[\"God\'s revelation in Scripture\",\"Rational participation in Eternal Law\",\"Legitimate human authority\",\"The arbitrary will of the powerful\"],\"answer\":1},{\"title\":\"Eternal Law and Natural Law\",\"content\":\"Eternal law is the divine wisdom ordering all reality toward its end and is fully known only to God. Stones follow it by gravity and animals by instinct, but human beings uniquely understand and freely choose our path. That rational, free participation is the door to Natural Law, which is universal and requires no faith. Its core inclinations are preserving life, reproducing and nurturing, and seeking truth and community.\",\"takeaway\":\"Eternal law governs all reality, and human rational participation in it constitutes Natural Law.\",\"question\":\"Which inclination is shared uniquely by humans rather than with other animals or substances?\",\"options\":[\"Preserving life\",\"Protecting oneself\",\"Reproducing and nurturing\",\"Truth and community\"],\"answer\":3},{\"title\":\"Human Law and Divine Law\",\"content\":\"Human law derives from Natural Law to make general principles concrete in a community through traffic rules, property laws, and criminal codes. It is valid only if just and aligned with the common good, leading to the principle that an unjust law is no law at all. Meanwhile, Divine Law is given through revelation, such as the Ten Commandments, to guide us to our supernatural end of eternal happiness with God.\",\"takeaway\":\"Human laws must align with natural law to be just, while divine law guides us to our supernatural end through revelation.\",\"question\":\"What is required for a human law to be considered valid and truly a law?\",\"options\":[\"It must be based purely on personal preference\",\"It must be aligned with the common good and Natural Law\",\"It must contradict Natural Law\",\"It must be kept secret from the community\"],\"answer\":1}]', '2026-10-17 15:02:28');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(4, 5, '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, 'fixed', 10, '[{\"title\":\"Culture Industry Theory\",\"content\":\"The Culture Industry Theory was coined by Theodor Adorno and Max Horkheimer from the Frankfurt School. The theory argues that mass culture, such as movies, music, food, and fashion, is produced like any other factory good. It is standardized, profit-driven, and designed to be easily consumed. Instead of art or tradition rising organically from a community, the culture industry manufactures it and sells it back to us as entertainment, identity, or comfort food. Culture becomes a product, meaning becomes a market, and tradition becomes a template.\",\"takeaway\":\"The culture industry manufactures mass culture like a factory good to be sold for profit.\",\"question\":\"Who coined the Culture Industry Theory?\",\"options\":[\"Alice Guillermo\",\"Theodor Adorno and Max Horkheimer\",\"Jollibee founders\",\"Community leaders\"],\"answer\":1},{\"title\":\"Three Key Concepts\",\"content\":\"There are three core concepts to keep in mind regarding the culture industry. Standardization means products follow a repeatable formula with the same taste, look, or plot so audiences always know what they are getting. Pseudo-Individuality means products are dressed up as unique or personal, even though they are mass-produced from the same mold. Commodification means culture, emotion, and identity are turned into things that can be bought, sold, and marketed for profit. In the Philippine setting, this plays out vividly in food, showbiz, and fashion.\",\"takeaway\":\"Standardization, pseudo-individuality, and commodification explain how culture is turned into a market product.\",\"question\":\"Which concept describes products dressed up as unique even though they are mass-produced from the same mold?\",\"options\":[\"Standardization\",\"Commodification\",\"Pseudo-Individuality\",\"Tradition\"],\"answer\":2},{\"title\":\"Jollibee\'s Rise\",\"content\":\"Jollibee began as a small ice cream parlor in 1978 in Cubao and grew into the Philippines\' biggest fast-food chain. It even outsells global giants like McDonald\'s on home turf. The central question regarding this phenomenon is whether Jollibee is simply serving Filipino food or if it is packaging Filipino-ness itself as a product to be sold, again and again.\",\"takeaway\":\"Jollibee grew from a small 1978 ice cream parlor into the Philippines\' biggest fast-food chain.\",\"question\":\"In what year did Jollibee begin as a small ice cream parlor?\",\"options\":[\"1978\",\"1985\",\"1965\",\"1990\"],\"answer\":0},{\"title\":\"Commodifying Filipino Values\",\"content\":\"Culture industries do not just sell products; they sell feelings that Filipinos already hold dear. Jollibee advertisements center on family reunions and reconciliations, turning a meal into a stand-in for kwentuhan and closeness, referencing pagpapahalaga sa pamilya. Store service scripts and mascot appearances mimic warmth, hospitality, and malasakit at pakikisama. Furthermore, community-themed campaigns like fiestas and town celebrations borrow collective Filipino traditions to build brand loyalty, showcasing the bayanihan spirit.\",\"takeaway\":\"Jollibee incorporates cherished Filipino values like family and malasakit into its brand experience.\",\"question\":\"How does Jollibee incorporate the value of pagpapahalaga sa pamilya in its marketing?\",\"options\":[\"By focusing ads on family reunions and reconciliations\",\"By selling only family-sized portions\",\"By offering discounts to large families\",\"By avoiding any emotional messaging\"],\"answer\":0},{\"title\":\"Commodifying Filipino Taste\",\"content\":\"Jollibee menu items are engineered around a shared Filipino palate that is sweet, salty, and nostalgic, then standardized so every branch tastes exactly the same. The Jolly Spaghetti features a sweet-style sauce with hotdog bits, mirroring home-cooked Filipino spaghetti rather than the Italian original. The Yumburger and Champ serve as Filipinized burger recipes positioned against Western fast food as the taste that gets Pinoys. Fried chicken is marketed with langhap-sarap, turning a craving into an ownable feeling.\",\"takeaway\":\"Jollibee engineers its menu items around a standardized, shared Filipino palate.\",\"question\":\"What characteristic defines the Jolly Spaghetti sauce?\",\"options\":[\"Spicy Italian original style\",\"Sweet-style sauce with hotdog bits\",\"Salty white cream sauce\",\"Sour citrus flavor\"],\"answer\":1},{\"title\":\"Commodifying Emotion as Entertainment\",\"content\":\"Jollibee ad campaigns function less like commercials and more like short films built to be shared, cried over, and replayed. Kwentong Jollibee is a long-running ad series turning everyday family moments into tearjerker mini-stories. Viral holiday ads and Christmas reunion-themed videos are timed for peak shareability on social media. Additionally, love team tie-ins cast popular showbiz love teams to link the brand to entertainment fandoms, and in-store mascot shows turn a meal into a live entertainment event.\",\"takeaway\":\"Jollibee uses tearjerker mini-stories and love teams to commodify emotion as entertainment.\",\"question\":\"What is Kwentong Jollibee?\",\"options\":[\"A cookbook series\",\"A long-running ad series turning everyday family moments into tearjerker mini-stories\",\"A children\'s storybook sold in stores\",\"A comedy stage play\"],\"answer\":1},{\"title\":\"Commodifying a Filipino Look\",\"content\":\"Beyond food, Jollibee\'s visual identity borrows and repackages Filipino aesthetics, which are worn, sold, and photographed as on-brand culture. Bright, festive crew uniform colors evoke fiesta and sunshine, an aesthetic tied to Filipino cheerfulness. Barong and terno-inspired styling appears in ad shoots to link the brand to Filipiniana heritage fashion. Store aesthetics mix modern fast-food design with local motifs, aestheticizing Filipino-ness as ambiance, while seasonal merchandise lets customers wear brand affiliation.\",\"takeaway\":\"Jollibee repackages local aesthetics and Filipiniana styling into its uniforms, ads, and store interiors.\",\"question\":\"What do the bright crew uniform colors evoke according to the text?\",\"options\":[\"Corporate minimalism\",\"Fiesta and sunshine tied to Filipino cheerfulness\",\"Traditional Italian culture\",\"Global uniformity\"],\"answer\":1},{\"title\":\"Guillermo\'s Critical Lens\",\"content\":\"In Pop Culture in the Philippines: A Critical Reader, Alice Guillermo examines how local industries like food, entertainment, and fashion take Filipino values and aesthetics and repackage them into consumable, marketable products. Her reading pushes us to ask a harder question: when culture is sold this successfully, does it stay authentic, or does the industry quietly redefine what Filipino is allowed to look, taste, and feel like? The core tension is that culture industries make Filipino identity visible and profitable, but also flatten it into whatever sells best.\",\"takeaway\":\"Alice Guillermo questions whether commercialized culture stays authentic or gets flattened by industry profit.\",\"question\":\"According to Alice Guillermo, what is a key tension of the culture industry?\",\"options\":[\"It makes Filipino identity visible and profitable, but also flattens it into whatever sells best.\",\"It completely destroys local businesses and eliminates all traditions.\",\"It makes food taste worse than international brands.\",\"It stops people from buying local merchandise.\"],\"answer\":0},{\"title\":\"Critical Reflection on the Culture Industry\",\"content\":\"Recognizing the culture industry at work is not necessarily villainous, as it also builds national pride and visibility. However, Alice Guillermo reminds us to stay critical of who profits when culture becomes a product. Jollibee serves as a textbook example of the culture industry because it standardizes Filipino taste, feeling, and identity into a repeatable, sellable formula. Different sectors like food, entertainment, and fashion work together under the same brand.\",\"takeaway\":\"While building pride, the culture industry requires us to critically evaluate who profits from selling culture.\",\"question\":\"Why does the text describe Jollibee as a textbook example of the culture industry?\",\"options\":[\"It standardizes Filipino taste, feeling, and identity into a repeatable formula.\",\"It is owned by international conglomerates.\",\"It refuses to use local ingredients.\",\"It avoids emotional and community-themed marketing.\"],\"answer\":0},{\"title\":\"Food, Entertainment, and Fashion Together\",\"content\":\"Food, entertainment, and fashion work together seamlessly within the culture industry framework. The exact same brand successfully sells a burger, a tearjerker ad, and a fiesta-colored uniform, packaging all of these distinct elements under the unified banner of Filipino-ness. Through this comprehensive approach, everyday experiences and national identity are transformed into a cohesive, marketable lifestyle choice for consumers.\",\"takeaway\":\"Food, entertainment, and fashion combine under one brand to sell a unified version of Filipino-ness.\",\"question\":\"Which three areas work together to sell \'Filipino-ness\' as a branded experience?\",\"options\":[\"Food, entertainment, and fashion\",\"Technology, agriculture, and mining\",\"Education, politics, and sports\",\"Architecture, literature, and transport\"],\"answer\":0}]', '2026-10-17 16:44:54'),
(5, 9, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, 'fixed', 10, '[{\"title\":\"Introduction to Cybersecurity\",\"content\":\"Cybersecurity is the practice of protecting computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption. This field forms a core part of information technology, focusing on the fundamentals of securing digital assets against various threats and maintaining overall system safety for individual and organizational users.\",\"takeaway\":\"Cybersecurity protects computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption.\",\"question\":\"What is the primary practice of cybersecurity?\",\"options\":[\"Protecting computers, networks, applications, and data from unauthorized access\",\"Designing faster computer microchips\",\"Writing operating system installation manuals\",\"Fixing broken hardware components\"],\"answer\":0},{\"title\":\"The CIA Triad\",\"content\":\"The three basic goals of cybersecurity are commonly known as the CIA Triad. These three foundational elements consist of Confidentiality, Integrity, and Availability. Together, they provide the core framework for understanding and implementing effective security measures across different types of information technology systems and networks.\",\"takeaway\":\"The three basic goals of cybersecurity are known as the CIA Triad.\",\"question\":\"What does the acronym CIA stand for in the context of cybersecurity?\",\"options\":[\"Computer, Internet, and Access\",\"Confidentiality, Integrity, and Availability\",\"Control, Information, and Authentication\",\"Centralized Intelligence Agency\"],\"answer\":1},{\"title\":\"Confidentiality\",\"content\":\"Confidentiality means protecting information from people who are not authorized to access it. For example, passwords and access controls can help keep private information confidential. Ensuring this goal prevents sensitive data from falling into the wrong hands and maintains privacy across applications and networks.\",\"takeaway\":\"Confidentiality means protecting information from people who are not authorized to access it using tools like passwords.\",\"question\":\"Which of the following helps keep private information confidential?\",\"options\":[\"Public networks\",\"Passwords and access controls\",\"Disabling backups\",\"Sharing attachments openly\"],\"answer\":1},{\"title\":\"Integrity\",\"content\":\"Integrity means ensuring that information remains accurate, complete, and has not been changed without authorization. Hashing and digital signatures can help verify data integrity. This ensures that data is trustworthy and has not been maliciously or accidentally altered during storage or transmission.\",\"takeaway\":\"Integrity ensures information is accurate, complete, and unchanged without authorization, verified using hashing and digital signatures.\",\"question\":\"Which methods help verify data integrity?\",\"options\":[\"Phishing and ransomware\",\"Hashing and digital signatures\",\"Passwords and access controls\",\"Backups and redundant systems\"],\"answer\":1},{\"title\":\"Availability\",\"content\":\"Availability means ensuring that authorized users can access systems and information when they need them. Backups, redundant systems, and protection against denial-of-service attacks can help maintain availability. This goal ensures that critical services remain operational and accessible to the right people without unexpected downtime.\",\"takeaway\":\"Availability ensures authorized users can access systems and information when needed, maintained through backups and redundant systems.\",\"question\":\"What is the purpose of maintaining availability in cybersecurity?\",\"options\":[\"Ensuring authorized users can access systems and information when needed\",\"Preventing anyone from logging into a computer\",\"Encrypting passwords so nobody can read them\",\"Changing data without authorization\"],\"answer\":0},{\"title\":\"Common Cybersecurity Threats\",\"content\":\"Common cybersecurity threats include phishing, malware, ransomware, and unauthorized access. These threats pose significant risks to computers, networks, applications, and data by attempting to disrupt operations, steal sensitive information, or gain illegal entry into restricted digital environments.\",\"takeaway\":\"Common cybersecurity threats include phishing, malware, ransomware, and unauthorized access.\",\"question\":\"Which of the following is listed as a common cybersecurity threat?\",\"options\":[\"Digital signatures\",\"Phishing\",\"Access controls\",\"Hashing\"],\"answer\":1},{\"title\":\"Understanding Phishing\",\"content\":\"Phishing attempts often use fake messages or websites to trick users into revealing sensitive information. This deceptive threat targets human vulnerabilities rather than technical system flaws, often leading to compromised passwords or unauthorized access to personal and organizational accounts.\",\"takeaway\":\"Phishing attempts use fake messages or websites to trick users into revealing sensitive information.\",\"question\":\"How do phishing attempts typically trick users?\",\"options\":[\"By using fake messages or websites to reveal sensitive information\",\"By physically stealing computer hardware\",\"By creating redundant backup systems\",\"By applying hashing and digital signatures\"],\"answer\":0},{\"title\":\"Good Cybersecurity Practices\",\"content\":\"Good cybersecurity practices include using strong passwords, enabling multi-factor authentication, keeping software updated, avoiding suspicious links and attachments, and regularly backing up important data. Following these routines helps defend against common threats and maintains the security of information technology systems.\",\"takeaway\":\"Good practices include strong passwords, multi-factor authentication, updated software, avoiding suspicious links, and regular backups.\",\"question\":\"Which of the following is a recommended cybersecurity practice?\",\"options\":[\"Opening all suspicious attachments\",\"Using weak passwords\",\"Enabling multi-factor authentication\",\"Ignoring software updates\"],\"answer\":2},{\"title\":\"User Responsibility\",\"content\":\"Cybersecurity is not only a technical responsibility. Users also play an important role because careless actions, such as sharing passwords or opening suspicious attachments, can create security risks. Human behavior directly impacts the overall security posture of any network or application.\",\"takeaway\":\"Users play an important role in cybersecurity because careless actions can create security risks.\",\"question\":\"Why do users play an important role in cybersecurity?\",\"options\":[\"Because careless actions like sharing passwords can create security risks\",\"Because users write all the hashing algorithms\",\"Because users build the physical network cables\",\"Because users manage the denial-of-service servers\"],\"answer\":0},{\"title\":\"Summary of Fundamentals\",\"content\":\"The fundamentals of cybersecurity cover protecting data using the CIA Triad of confidentiality, integrity, and availability. By understanding common threats like phishing and malware, and following good practices such as using strong passwords, updating software, and recognizing that users play a vital role, individuals can help prevent unauthorized access and security risks.\",\"takeaway\":\"Cybersecurity fundamentals involve the CIA Triad, threat awareness, good practices, and user responsibility.\",\"question\":\"What does the foundational study of cybersecurity encompass?\",\"options\":[\"Only physical hardware repairs\",\"Purpose, common threats, and basic security practices\",\"Writing computer operating systems from scratch\",\"Exclusively designing web browser graphics\"],\"answer\":1}]', '2026-11-30 15:57:22');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(6, 10, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 'fixed', 10, '[{\"title\":\"Problems with Non-ERP Systems\",\"content\":\"Non-ERP systems often suffer from in-house designs that limit connectivity outside the company. There is a tendency toward separate information systems within a firm, leading to a lack of integration that limits communication. Strategic decision-making is not supported, long-term maintenance costs are high, and the ability to engage in process reengineering is limited. Traditional IS models use a closed database architecture similar to flat-file approaches where data remains the property of the application, resulting in numerous distinct and independent databases with redundancy, anomaly, and paper-based multi-entry problems.\",\"takeaway\":\"Non-ERP systems use closed database architectures that lead to isolated information islands, high maintenance costs, and data redundancy.\",\"question\":\"What is a major problem associated with non-ERP systems?\",\"options\":[\"High integration across departments\",\"Lack of integration and high maintenance costs\",\"Real-time centralized data reporting\",\"Automated business intelligence generation\"],\"answer\":1},{\"title\":\"What is ERP?\",\"content\":\"An Enterprise Resource Planning (ERP) system is an attempt to integrate all functions across a company into a single computer system that serves all those functions\' specific needs. Integration is the key word for ERP implementation. It may also integrate key customers and suppliers as part of the enterprise operation, providing an integrated database and custom-designed report systems. ERP adopts a set of best practices for carrying out business processes, centralizing and automating key processes to improve efficiency and data accuracy while recording day-to-day transactions.\",\"takeaway\":\"ERP systems integrate and automate key business functions and processes into a single centralized system.\",\"question\":\"What is the key word associated with ERP implementation?\",\"options\":[\"Isolation\",\"Redundancy\",\"Integration\",\"Fragmentation\"],\"answer\":2},{\"title\":\"Characteristics and Advantages of ERP\",\"content\":\"ERP systems are integrated, operate in real time or near real time without relying on periodic updates, use a common database supporting all applications, and maintain a consistent look and feel throughout each module. Advantages for businesses include enhanced business insight from real-time information, reduced operating costs by streamlining procedures, increased data sharing across users, improved efficiency, standardized user experiences, greater information quality, and better financial controls.\",\"takeaway\":\"ERP systems operate in real time using a common database to enhance business insight and reduce operating costs.\",\"question\":\"Which of the following describes a core characteristic of an ERP system?\",\"options\":[\"Operates using independent flat files\",\"Operates in real time with a common database\",\"Relies entirely on periodic batch updates\",\"Maintains isolated databases for each department\"],\"answer\":1},{\"title\":\"ERP Versus Business Intelligence\",\"content\":\"Enterprise Resource Planning is one of the major sources of data for Business Intelligence. While ERP focuses on running and recording daily business operations and transactional data across departments, Business Intelligence analyzes data to support decisions. ERP answers what transactions happened through outputs like invoices, purchase orders, and payroll records, whereas BI answers what transaction data means using tools like dashboards, KPI reports, trends, and forecasts from multiple data sources.\",\"takeaway\":\"ERP records day-to-day business transactions, while Business Intelligence analyzes that data to support decision-making.\",\"question\":\"What is the main purpose of an ERP system compared to Business Intelligence?\",\"options\":[\"ERP analyzes data for predictions, while BI records transactions\",\"ERP runs and records business operations, while BI analyzes data to support decisions\",\"ERP creates dashboards, while BI generates invoices\",\"ERP focuses exclusively on historical data, while BI focuses on current logs\"],\"answer\":1},{\"title\":\"Basic Modules of ERP Systems\",\"content\":\"ERP systems comprise various basic modules that handle specific operational areas. The Human Resource module manages employee information, payroll, and training. The Inventory and Warehouse module tracks stock, prevents over stacking, and manages warehouse operations. The Sales and Distribution module handles customer management, quotes, orders, and billing. The Procurement and Purchase module manages purchase requisitions and supplier linkages. Other modules include Finance and Accounting, CRM, Engineering and Manufacturing, Supply Chain Management, and Quality Management.\",\"takeaway\":\"ERP systems utilize specialized modules such as HR, inventory, sales, procurement, and finance to manage specific operational areas.\",\"question\":\"Which ERP module is responsible for tracking stock, preventing over stacking, and managing warehouse operations?\",\"options\":[\"Human Resource module\",\"Inventory and Warehouse module\",\"Finance and Accounting module\",\"Quality Management module\"],\"answer\":1},{\"title\":\"Plant and Asset Maintenance Module\",\"content\":\"The plant and asset maintenance module keeps a company physical equipment and facilities running reliably and cost effectively. It achieves this by planning, scheduling, executing, and recording all maintenance work within the same system that handles purchasing, inventory, finance, and production. Its core purposes include asset and equipment registry, preventive and corrective maintenance, predictive and condition based maintenance, work order management, equipment history, spare parts and materials management, labor and resource planning, cost tracking, and compliance and safety.\",\"takeaway\":\"The plant and asset maintenance module manages equipment reliability and maintenance work within the main ERP system.\",\"question\":\"What is a core purpose of the plant and asset maintenance module?\",\"options\":[\"Asset and equipment registry\",\"Employee payroll tax calculation\",\"Social media marketing automation\",\"External website hosting\"],\"answer\":0},{\"title\":\"ERP Features and Implementation Approaches\",\"content\":\"ERP services help streamline business processes and workflows, provide better customer support and services, and gain real time data from various departments allowing quick and powerful decision making. They also reduce paper work, duplication of entries, and manual entries. When implementing ERP, organizations can choose from three main approaches. The Big Bang installs a single ERP system across the entire organization where all modules, departments, and locations go live on a single cutover date. Franchising installs independent ERP systems in different units linked by common processes like bookkeeping. Slam Dunk installs one or several ERP modules for phased implementation of key business processes.\",\"takeaway\":\"ERP systems streamline workflows and can be implemented using the Big Bang, Franchising, or Slam Dunk approaches.\",\"question\":\"Which ERP implementation approach installs a single ERP system across the entire organization on a single cutover date?\",\"options\":[\"Franchising\",\"Slam Dunk\",\"The Big Bang\",\"Phased Rollout\"],\"answer\":2},{\"title\":\"ERP Vendors and Industry Specific Systems\",\"content\":\"There are many major and other ERP vendors in the market, including Infor, Sage Intacct, Epicor, Odoo Enterprise, Acumatica, ITG Philippines Inc., Fasttrack Solutions Inc., Delaware Consulting Philippines, and CloudTech Philippines and Hooman Design Corporation. In addition, some ERP systems are industry specific. Examples include Plex Systems for manufacturing, IFS for aerospace, defense, and field service, Syspro for industrial and manufacturing, JD Edwards by Oracle for construction and manufacturing, and Deltek for project based organizations. ERP providers in the Philippines include HashMicro, Tech One Global, QNE Software, JSI ERIC ERP, and Yokogawa Philippines.\",\"takeaway\":\"ERP vendors vary widely, with some offering industry-specific systems for manufacturing, aerospace, and construction.\",\"question\":\"Which ERP system is specifically used for aerospace, defense, and field service?\",\"options\":[\"Plex Systems\",\"IFS\",\"Syspro\",\"Deltek\"],\"answer\":1},{\"title\":\"ERP Package Costs\",\"content\":\"ERP package costs depend on the business tier. Small businesses with 1 to 50 users have an average total investment range of 25,000 to 150,000 dollars, with examples like Odoo, ERPNext, and SAP Business One. Mid-market companies with 51 to 500 users range from 150,000 to 750,000 dollars, with systems like NetSuite, MS Dynamics 365 Business Central, and Acumatica. Enterprise organizations with 500 plus users range from 1,000,000 to 10,000,000 plus dollars, using SAP S\\/4HANA or Oracle Cloud ERP. Total costs include software, hardware, vendor tier, licensing, consultant fees, implementation time, customization, integration, maintenance, and training.\",\"takeaway\":\"ERP package costs scale with business tier and include software, hardware, customization, and implementation expenses.\",\"question\":\"What is the average investment range for a mid-market business with 51 to 500 users?\",\"options\":[\"25,000 to 150,000 dollars\",\"150,000 to 750,000 dollars\",\"1,000,000 to 10,000,000 plus dollars\",\"10,000 to 50,000 dollars\"],\"answer\":1},{\"title\":\"Returns and Key Takeaways of ERP Investments\",\"content\":\"Returns from an ERP investment include lower operating costs from less manual work and fewer spreadsheets, savings in operations expense where studies show reduced personnel needs and cost savings in sales order management, and increased monthly sales. It creates competitive advantage, reduces frustration, improves collaboration by letting every department work from the same data, and enables faster decision making through business intelligence. Enterprise Resource Planning is an integrated information system that enables organizations to manage and coordinate major business processes through interconnected modules. Business intelligence begins with understanding data, where it originates, how it is collected, and what it represents.\",\"takeaway\":\"ERP investments provide lower operating costs, better collaboration, and faster decision-making through integrated data.\",\"question\":\"What is one expected return from an ERP investment?\",\"options\":[\"Increased paper work and manual entries\",\"Lower operating costs and fewer spreadsheets\",\"Higher employee turnover rates\",\"Isolated departmental data\"],\"answer\":1}]', '2026-11-30 15:58:19');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(7, 11, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 'fixed', 10, '[{\"title\":\"Problems with Non-ERP Systems\",\"content\":\"Non-ERP systems often suffer from in-house designs that limit connectivity outside the company. There is a tendency toward separate information systems within a firm, leading to a lack of integration that limits communication. Strategic decision-making is not supported, long-term maintenance costs are high, and the ability to engage in process reengineering is limited. Traditional IS models use a closed database architecture similar to flat-file approaches where data remains the property of the application, resulting in numerous distinct and independent databases with redundancy, anomaly, and paper-based multi-entry problems.\",\"takeaway\":\"Non-ERP systems use closed database architectures that lead to isolated information islands, high maintenance costs, and data redundancy.\",\"question\":\"What is a major problem associated with non-ERP systems?\",\"options\":[\"High integration across departments\",\"Lack of integration and high maintenance costs\",\"Real-time centralized data reporting\",\"Automated business intelligence generation\"],\"answer\":1},{\"title\":\"What is ERP?\",\"content\":\"An Enterprise Resource Planning (ERP) system is an attempt to integrate all functions across a company into a single computer system that serves all those functions\' specific needs. Integration is the key word for ERP implementation. It may also integrate key customers and suppliers as part of the enterprise operation, providing an integrated database and custom-designed report systems. ERP adopts a set of best practices for carrying out business processes, centralizing and automating key processes to improve efficiency and data accuracy while recording day-to-day transactions.\",\"takeaway\":\"ERP systems integrate and automate key business functions and processes into a single centralized system.\",\"question\":\"What is the key word associated with ERP implementation?\",\"options\":[\"Isolation\",\"Redundancy\",\"Integration\",\"Fragmentation\"],\"answer\":2},{\"title\":\"Characteristics and Advantages of ERP\",\"content\":\"ERP systems are integrated, operate in real time or near real time without relying on periodic updates, use a common database supporting all applications, and maintain a consistent look and feel throughout each module. Advantages for businesses include enhanced business insight from real-time information, reduced operating costs by streamlining procedures, increased data sharing across users, improved efficiency, standardized user experiences, greater information quality, and better financial controls.\",\"takeaway\":\"ERP systems operate in real time using a common database to enhance business insight and reduce operating costs.\",\"question\":\"Which of the following describes a core characteristic of an ERP system?\",\"options\":[\"Operates using independent flat files\",\"Operates in real time with a common database\",\"Relies entirely on periodic batch updates\",\"Maintains isolated databases for each department\"],\"answer\":1},{\"title\":\"ERP Versus Business Intelligence\",\"content\":\"Enterprise Resource Planning is one of the major sources of data for Business Intelligence. While ERP focuses on running and recording daily business operations and transactional data across departments, Business Intelligence analyzes data to support decisions. ERP answers what transactions happened through outputs like invoices, purchase orders, and payroll records, whereas BI answers what transaction data means using tools like dashboards, KPI reports, trends, and forecasts from multiple data sources.\",\"takeaway\":\"ERP records day-to-day business transactions, while Business Intelligence analyzes that data to support decision-making.\",\"question\":\"What is the main purpose of an ERP system compared to Business Intelligence?\",\"options\":[\"ERP analyzes data for predictions, while BI records transactions\",\"ERP runs and records business operations, while BI analyzes data to support decisions\",\"ERP creates dashboards, while BI generates invoices\",\"ERP focuses exclusively on historical data, while BI focuses on current logs\"],\"answer\":1},{\"title\":\"Basic Modules of ERP Systems\",\"content\":\"ERP systems comprise various basic modules that handle specific operational areas. The Human Resource module manages employee information, payroll, and training. The Inventory and Warehouse module tracks stock, prevents over stacking, and manages warehouse operations. The Sales and Distribution module handles customer management, quotes, orders, and billing. The Procurement and Purchase module manages purchase requisitions and supplier linkages. Other modules include Finance and Accounting, CRM, Engineering and Manufacturing, Supply Chain Management, and Quality Management.\",\"takeaway\":\"ERP systems utilize specialized modules such as HR, inventory, sales, procurement, and finance to manage specific operational areas.\",\"question\":\"Which ERP module is responsible for tracking stock, preventing over stacking, and managing warehouse operations?\",\"options\":[\"Human Resource module\",\"Inventory and Warehouse module\",\"Finance and Accounting module\",\"Quality Management module\"],\"answer\":1},{\"title\":\"Plant and Asset Maintenance Module\",\"content\":\"The plant and asset maintenance module keeps a company physical equipment and facilities running reliably and cost effectively. It achieves this by planning, scheduling, executing, and recording all maintenance work within the same system that handles purchasing, inventory, finance, and production. Its core purposes include asset and equipment registry, preventive and corrective maintenance, predictive and condition based maintenance, work order management, equipment history, spare parts and materials management, labor and resource planning, cost tracking, and compliance and safety.\",\"takeaway\":\"The plant and asset maintenance module manages equipment reliability and maintenance work within the main ERP system.\",\"question\":\"What is a core purpose of the plant and asset maintenance module?\",\"options\":[\"Asset and equipment registry\",\"Employee payroll tax calculation\",\"Social media marketing automation\",\"External website hosting\"],\"answer\":0},{\"title\":\"ERP Features and Implementation Approaches\",\"content\":\"ERP services help streamline business processes and workflows, provide better customer support and services, and gain real time data from various departments allowing quick and powerful decision making. They also reduce paper work, duplication of entries, and manual entries. When implementing ERP, organizations can choose from three main approaches. The Big Bang installs a single ERP system across the entire organization where all modules, departments, and locations go live on a single cutover date. Franchising installs independent ERP systems in different units linked by common processes like bookkeeping. Slam Dunk installs one or several ERP modules for phased implementation of key business processes.\",\"takeaway\":\"ERP systems streamline workflows and can be implemented using the Big Bang, Franchising, or Slam Dunk approaches.\",\"question\":\"Which ERP implementation approach installs a single ERP system across the entire organization on a single cutover date?\",\"options\":[\"Franchising\",\"Slam Dunk\",\"The Big Bang\",\"Phased Rollout\"],\"answer\":2},{\"title\":\"ERP Vendors and Industry Specific Systems\",\"content\":\"There are many major and other ERP vendors in the market, including Infor, Sage Intacct, Epicor, Odoo Enterprise, Acumatica, ITG Philippines Inc., Fasttrack Solutions Inc., Delaware Consulting Philippines, and CloudTech Philippines and Hooman Design Corporation. In addition, some ERP systems are industry specific. Examples include Plex Systems for manufacturing, IFS for aerospace, defense, and field service, Syspro for industrial and manufacturing, JD Edwards by Oracle for construction and manufacturing, and Deltek for project based organizations. ERP providers in the Philippines include HashMicro, Tech One Global, QNE Software, JSI ERIC ERP, and Yokogawa Philippines.\",\"takeaway\":\"ERP vendors vary widely, with some offering industry-specific systems for manufacturing, aerospace, and construction.\",\"question\":\"Which ERP system is specifically used for aerospace, defense, and field service?\",\"options\":[\"Plex Systems\",\"IFS\",\"Syspro\",\"Deltek\"],\"answer\":1},{\"title\":\"ERP Package Costs\",\"content\":\"ERP package costs depend on the business tier. Small businesses with 1 to 50 users have an average total investment range of 25,000 to 150,000 dollars, with examples like Odoo, ERPNext, and SAP Business One. Mid-market companies with 51 to 500 users range from 150,000 to 750,000 dollars, with systems like NetSuite, MS Dynamics 365 Business Central, and Acumatica. Enterprise organizations with 500 plus users range from 1,000,000 to 10,000,000 plus dollars, using SAP S\\/4HANA or Oracle Cloud ERP. Total costs include software, hardware, vendor tier, licensing, consultant fees, implementation time, customization, integration, maintenance, and training.\",\"takeaway\":\"ERP package costs scale with business tier and include software, hardware, customization, and implementation expenses.\",\"question\":\"What is the average investment range for a mid-market business with 51 to 500 users?\",\"options\":[\"25,000 to 150,000 dollars\",\"150,000 to 750,000 dollars\",\"1,000,000 to 10,000,000 plus dollars\",\"10,000 to 50,000 dollars\"],\"answer\":1},{\"title\":\"Returns and Key Takeaways of ERP Investments\",\"content\":\"Returns from an ERP investment include lower operating costs from less manual work and fewer spreadsheets, savings in operations expense where studies show reduced personnel needs and cost savings in sales order management, and increased monthly sales. It creates competitive advantage, reduces frustration, improves collaboration by letting every department work from the same data, and enables faster decision making through business intelligence. Enterprise Resource Planning is an integrated information system that enables organizations to manage and coordinate major business processes through interconnected modules. Business intelligence begins with understanding data, where it originates, how it is collected, and what it represents.\",\"takeaway\":\"ERP investments provide lower operating costs, better collaboration, and faster decision-making through integrated data.\",\"question\":\"What is one expected return from an ERP investment?\",\"options\":[\"Increased paper work and manual entries\",\"Lower operating costs and fewer spreadsheets\",\"Higher employee turnover rates\",\"Isolated departmental data\"],\"answer\":1}]', '2026-11-30 16:44:28');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(9, 10, '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, 'auto', 25, '[{\"title\":\"Problems with Non-ERP Systems\",\"content\":\"In-house design limits connectivity outside the company, and there is a tendency toward separate information systems within a firm. A lack of integration limits communication within the company, strategic decision-making is not supported, long-term maintenance costs are high, and it limits the ability to engage in process reengineering.\",\"takeaway\":\"Non-ERP systems suffer from a lack of integration, high maintenance costs, and poor support for strategic decisions.\",\"question\":\"What is a major problem with non-ERP systems according to the text?\",\"options\":[\"Strategic decision-making is not supported\",\"They are always completely paperless\",\"They provide real-time updates across all departments\",\"Maintenance costs are extremely low\"],\"answer\":0},{\"title\":\"Traditional IS Model and Closed Database Architecture\",\"content\":\"The traditional information system model features a closed database architecture that is similar in concept to the flat-file approach, where data remains the property of the application. This involves numerous distinct and independent databases that lead to redundancy and anomaly problems, and it is paper-based, requiring multiple entry of data.\",\"takeaway\":\"Traditional IS models use a closed database architecture with independent databases that cause data redundancy.\",\"question\":\"What architectural feature defines the traditional IS model mentioned in the text?\",\"options\":[\"Closed database architecture with independent databases\",\"Fully integrated cloud storage\",\"Single centralized real-time repository\",\"Automated voice-activated data entry\"],\"answer\":0},{\"title\":\"What is an ERP System?\",\"content\":\"An ERP system is an attempt to integrate all functions across a company into a single computer system that can serve all those functions’ specific needs. Integration is the key word for ERP implementation. It may also integrate key customers and suppliers, provide an integrated database and custom-designed report systems, and adopt a set of best practices for carrying out all business processes.\",\"takeaway\":\"ERP systems integrate all company functions and key external partners into a single system using best practices.\",\"question\":\"What is considered the key word for ERP implementation?\",\"options\":[\"Integration\",\"Redundancy\",\"Isolation\",\"Paperwork\"],\"answer\":0},{\"title\":\"Major Reasons for Adopting ERP\",\"content\":\"Organizations adopt ERP to record day-to-day transactions across departments, integrate financial information, integrate customer order information, standardize and speed up operations processes, reduce inventory, and standardize Human Resources information. Enterprise Resource Planning is also a major source of data for Business Intelligence.\",\"takeaway\":\"Companies adopt ERP to integrate data, standardize operations, reduce inventory, and feed Business Intelligence tools.\",\"question\":\"Which of the following is a major reason for adopting ERP?\",\"options\":[\"Reduce inventory\",\"Increase data redundancy\",\"Eliminate customer interaction\",\"Promote closed databases\"],\"answer\":0},{\"title\":\"Characteristics of ERP Systems\",\"content\":\"An ERP system is an integrated system that operates in real time or next to real time without relying on periodic updates. It utilizes a common database that supports all applications and maintains a consistent look and feel throughout each module.\",\"takeaway\":\"ERP systems feature real-time operation, a common database, and a consistent look and feel across modules.\",\"question\":\"How do ERP systems operate regarding timing?\",\"options\":[\"In real time or next to real time\",\"Only through monthly periodic updates\",\"Exclusively via overnight batch processing\",\"Manually once a week\"],\"answer\":0},{\"title\":\"ERP Versus Business Intelligence\",\"content\":\"ERP runs and records business operations, deals mainly with current operational and transactional data, and answers what transaction happened. In contrast, Business Intelligence analyzes data to support decisions, answers what the transaction data mean, and uses historical, current, and predictive data from multiple sources.\",\"takeaway\":\"ERP records business operations and current transactions, while Business Intelligence analyzes data for decision support.\",\"question\":\"What is the primary purpose of Business Intelligence compared to ERP?\",\"options\":[\"Analyze data to support decisions\",\"Record daily payroll entries\",\"Generate purchase orders\",\"Manage physical warehouse inventory\"],\"answer\":0},{\"title\":\"ERP as a BI Source across Modules\",\"content\":\"ERP modules supply vital data to Business Intelligence systems. Finance and accounting supply general ledger and budgeting data; Sales and marketing supply orders and customer details; Inventory management supplies stock levels and reorder points; Procurement supplies supplier costs and delivery dates; Production supplies material usage and output; Human resources supplies employee and turnover records; and Projects supply budgets and timelines.\",\"takeaway\":\"Every functional ERP module provides specific operational data that answers targeted business questions in BI.\",\"question\":\"What type of data does the Inventory management module supply to BI?\",\"options\":[\"Stock on hand, reorder points, and warehouse balances\",\"Employee attendance and salaries\",\"General ledger and cash balances\",\"Project budgets and timelines\"],\"answer\":0},{\"title\":\"Human Resource Module in ERP\",\"content\":\"The Human Resource module helps the HR team for efficient management of human resources. It handles personnel administration to manage employee information, track employee records like performance reviews, job descriptions, skill matrices, and time and attendance. It also manages salaries, payment reports, compensation and benefits, travel expenses and reimbursement tracking, and employee training tracking.\",\"takeaway\":\"The HR module manages employee records, attendance, compensation, benefits, and training tracking.\",\"question\":\"Which task is managed by the ERP Human Resource module?\",\"options\":[\"Employee training tracking\",\"Supplier quality audits\",\"Machine production scheduling\",\"General ledger management\"],\"answer\":0},{\"title\":\"Inventory and Warehouse Module\",\"content\":\"The inventory and warehouse module tracks the stock of items, prevents over stacking, enables faster order processing for customer satisfaction, and manages warehouse operations such as storage, picking, packing, and shipping. It keeps track of item locations, includes inventory control and stock utilization reporting, and assists with demand forecasting and identifying trends.\",\"takeaway\":\"The inventory and warehouse module tracks stock locations, controls warehouse operations, and aids demand forecasting.\",\"question\":\"What is one function of the inventory and warehouse module?\",\"options\":[\"Manage warehouse operations like picking and packing\",\"Draft sales invoices with proper taxation\",\"Manage employee performance reviews\",\"Prepare the general ledger\"],\"answer\":0},{\"title\":\"Sales, Distribution, Procurement, and Finance Modules\",\"content\":\"The sales and distribution module handles customer management, sales queries, quotations, sales orders, dispatch, billing, and invoicing. The procurement module manages purchase requisitions, automatic indent generation, invoice matching, vendor listing, and goods receipt notes. The finance and accounting module manages the general ledger, expenditures, accounts payable and receivable, balance sheets, budgeting, and tax management.\",\"takeaway\":\"These core modules handle customer sales, purchasing and vendor relations, and overall financial accounting.\",\"question\":\"Which module is responsible for general ledger management and tax management?\",\"options\":[\"Finance and accounting module\",\"Sales and distribution module\",\"Procurement and purchase module\",\"Inventory and warehouse module\"],\"answer\":0},{\"title\":\"CRM and Manufacturing ERP Modules\",\"content\":\"The Customer Relationship Management module boosts sales performance through better customer service, managing communication history, calls, meetings, purchase details, contract duration, and marketing campaigns. The engineering, manufacturing, or production module assists with production planning and scheduling, machine scheduling, bill of material preparation, daily production tracking, production forecasting, and quality control.\",\"takeaway\":\"CRM manages customer history and relationships, while the manufacturing module plans and tracks production processes.\",\"question\":\"What does the Customer Relationship Management module help manage?\",\"options\":[\"Detailed information of the customer like communication history and purchases\",\"Machine scheduling and raw material bills of material\",\"General ledger inflows and outflows of capital\",\"Supplier delivery delays and purchase orders\"],\"answer\":0},{\"title\":\"Supply Chain Management Module\",\"content\":\"The Supply Chain Management module manages the flow of product items or goods from manufacturer to consumer and consumer to manufacturer involving roles like super stockists, distributors, and retailers. It covers demand and supply management, sales returns and replacement processes, shipping and logistics tracking, and supplier collaboration.\",\"takeaway\":\"SCM manages the complete flow of goods between manufacturers, intermediaries, and consumers.\",\"question\":\"What does the Supply Chain Management module manage?\",\"options\":[\"The flow of product items from manufacturer to consumer\",\"Employee salaries and travel reimbursements\",\"General ledger tax management\",\"Customer service call history\"],\"answer\":0},{\"title\":\"Quality Management Module\",\"content\":\"The quality management module ensures that products, materials, and processes meet defined quality standards and regulatory requirements, tying quality data directly into purchasing, production, inventory, and sales. Its core purposes include quality planning, inspections, audits, compliance tracking, supplier quality management, non-conformance and defect management, corrective and preventive action management, and batch and lot traceability.\",\"takeaway\":\"The quality management module ensures compliance, inspections, and traceability across products and processes.\",\"question\":\"What is a core purpose of the quality management module?\",\"options\":[\"Batch and lot traceability\",\"Drafting sales invoices\",\"Tracking employee attendance\",\"Managing general ledger accounts\"],\"answer\":0},{\"title\":\"Plant and Asset Maintenance Module\",\"content\":\"The plant and asset maintenance module keeps a company physical equipment and facilities running reliably and cost effectively by planning scheduling executing and recording all maintenance work within the same system that handles purchasing inventory finance and production. Its core purpose includes asset and equipment registry preventive corrective breakdown and predictive maintenance work order management equipment history spare parts and materials management labor and resource planning cost tracking and compliance and safety.\",\"takeaway\":\"The plant and asset maintenance module manages and records all equipment and facility maintenance within the core ERP system.\",\"question\":\"What is a core purpose of the plant and asset maintenance module?\",\"options\":[\"Asset and equipment registry\",\"Designing new marketing campaigns\",\"Hiring external consultants\",\"Managing social media accounts\"],\"answer\":0},{\"title\":\"Features of ERP Services\",\"content\":\"ERP services provide several key features. They help in streamlining business processes and workflows and provide better customer support and services. They allow organizations to gain real time data from various departments allowing quick and powerful decision making. Additionally ERP services help reduce paper work duplication of entries and manual entries.\",\"takeaway\":\"ERP services streamline workflows and reduce manual paperwork while providing real time data for decision making.\",\"question\":\"Which of the following is a feature of ERP services?\",\"options\":[\"Increasing paperwork and manual entries\",\"Streamlining business processes and workflows\",\"Eliminating the need for any customer support\",\"Isolating department data\"],\"answer\":1},{\"title\":\"ERP Implementation Approaches\",\"content\":\"There are three main ERP implementation approaches. The Big Bang installs a single ERP system across the entire organization where all modules departments and locations go live on a single cutover date and old systems are retired. Franchising involves independent ERP systems installed in different units linked by common processes like bookkeeping. Slam Dunk involves installing one or several ERP modules for phased implementation of key business processes.\",\"takeaway\":\"The three ERP implementation approaches are The Big Bang, Franchising, and Slam Dunk.\",\"question\":\"What happens during a Big Bang ERP implementation?\",\"options\":[\"Different units use independent systems\",\"Only one minor module is installed\",\"All modules and locations go live on a single cutover date\",\"Implementation is done over a ten year period\"],\"answer\":2},{\"title\":\"Major and Other ERP Vendors\",\"content\":\"Various software vendors provide ERP solutions. Other ERP vendors include Infor, Sage Intacct, Epicor, Odoo Enterprise, and Acumatica. Additionally, there are consulting and technology firms such as ITG Philippines Inc., Fasttrack Solutions Inc., Delaware Consulting Philippines, and CloudTech Philippines and Hooman Design Corporation.\",\"takeaway\":\"The ERP market includes numerous software vendors and technology consulting firms.\",\"question\":\"Which of the following is listed as an ERP vendor?\",\"options\":[\"Epicor\",\"Microsoft Word\",\"Adobe Photoshop\",\"Google Workspace\"],\"answer\":0},{\"title\":\"Industry-Specific ERP Systems\",\"content\":\"Certain ERP systems are designed for specific industries. Plex Systems focuses on manufacturing. IFS serves aerospace defense and field service. Syspro focuses on industrial and manufacturing. JD Edwards by Oracle is used for construction and manufacturing. Deltek is designed for project-based organizations.\",\"takeaway\":\"Industry-specific ERP systems tailor their functions to sectors like manufacturing, aerospace, and construction.\",\"question\":\"Which industry does Plex Systems specialize in?\",\"options\":[\"Aerospace\",\"Manufacturing\",\"Project-based organizations\",\"Construction\"],\"answer\":1},{\"title\":\"ERP Providers in the Philippines\",\"content\":\"Several ERP providers and software companies operate in the Philippines. These include HashMicro, Tech One Global Philippines, QNE Software Philippines Inc., JSI JSI ERIC ERP, and Yokogawa Philippines.\",\"takeaway\":\"Multiple ERP providers offer services within the Philippines.\",\"question\":\"Which of the following is an ERP provider in the Philippines?\",\"options\":[\"HashMicro\",\"Oracle Cloud\",\"NetSuite\",\"SAP S\\/4HANA\"],\"answer\":0},{\"title\":\"ERP Package Costs by Business Tier\",\"content\":\"ERP package costs vary by business tier based on the number of users. Small businesses with 1 to 50 users have an average total investment range of 25,000 to 150,000 dollars, with systems like Odoo, ERPNext, and SAP Business One. Mid-market businesses with 51 to 500 users range from 150,000 to 750,000 dollars, using NetSuite, MS Dynamics 365 Business Central, and Acumatica. Enterprises with over 500 users range from 1,000,000 to 10,000,000 plus dollars, using SAP S\\/4HANA and Oracle Cloud ERP.\",\"takeaway\":\"ERP costs scale from small business packages up to multi-million dollar enterprise deployments.\",\"question\":\"What is the average total investment range for a mid-market ERP package?\",\"options\":[\"25,000 to 150,000 dollars\",\"150,000 to 750,000 dollars\",\"1,000,000 to 10,000,000 dollars\",\"5,000 to 10,000 dollars\"],\"answer\":1},{\"title\":\"Factors Determining ERP Cost\",\"content\":\"The cost of an ERP package includes several factors. These consist of the ERP software itself, new hardware and infrastructure, vendor tier, software licensing and subscription, consultants and analysts fees, time for implementation and heavy customization, integration and data migration, project complexity and scope, ongoing maintenance and support, and training and change management.\",\"takeaway\":\"Many components including software, hardware, customization, and training contribute to total ERP costs.\",\"question\":\"Which of the following is a factor that contributes to ERP cost?\",\"options\":[\"Daily employee coffee budgets\",\"Hardware and infrastructure\",\"Office rent and utilities\",\"Personal employee travel expenses\"],\"answer\":1},{\"title\":\"Expected Return from ERP Investment\",\"content\":\"An ERP investment provides multiple returns. These include lower operating costs through less manual work fewer spreadsheets and less duplicated data entry. Companies experience savings in operations expense, with one study indicating 33 percent of companies saw cost savings in sales order management and 34 percent significantly reduced their personnel needs. Additional benefits include generating more sales every month, gaining a competitive advantage, saving personnel suppliers distributors and customers much frustration, better collaboration from a shared data source, and faster decision making from business intelligence.\",\"takeaway\":\"ERP investments reduce operating costs, decrease manual work, improve collaboration, and speed up decision making.\",\"question\":\"According to the study mentioned, what percentage of companies said ERP systems significantly reduced their personnel needs?\",\"options\":[\"33 percent\",\"34 percent\",\"50 percent\",\"10 percent\"],\"answer\":1},{\"title\":\"Enterprise Resource Planning Key Takeaway\",\"content\":\"Enterprise Resource Planning or ERP is an integrated information system that enables organizations to manage and coordinate their major business processes through interconnected modules and shared data.\",\"takeaway\":\"ERP is an integrated information system that coordinates major business processes using shared data.\",\"question\":\"What is Enterprise Resource Planning?\",\"options\":[\"An isolated spreadsheet program for financial accounting only\",\"An integrated information system that manages business processes through shared data\",\"A manual filing system for paper documents\",\"A customer-facing social media platform\"],\"answer\":1},{\"title\":\"Foundations of Business Intelligence\",\"content\":\"Business Intelligence does not begin with charts graphs or dashboards. It begins with understanding the data, where it originates, how it is collected, and what it represents.\",\"takeaway\":\"Business Intelligence starts with understanding data origins and representation rather than visual dashboards.\",\"question\":\"Where does Business Intelligence begin according to the material?\",\"options\":[\"With understanding the data, its origin, collection, and representation\",\"With creating complex colored charts and graphs\",\"With purchasing expensive display monitors\",\"With designing executive dashboards\"],\"answer\":0},{\"title\":\"ERP Data Integration Foundation\",\"content\":\"ERP systems provide an important foundation by integrating data from different business functions, allowing organizations to maintain centralized control and visibility across all operational departments.\",\"takeaway\":\"ERP systems provide a crucial foundation by integrating data across all different business functions.\",\"question\":\"What crucial foundation do ERP systems provide?\",\"options\":[\"Integrating data from different business functions\",\"Replacing all company hardware every year\",\"Eliminating the need for employee training\",\"Managing physical warehouse security guards\"],\"answer\":0}]', '2026-12-06 12:13:48');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(10, 9, '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, 'auto', 8, '[{\"title\":\"Introduction to Cybersecurity\",\"content\":\"Cybersecurity is the practice of protecting computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption. It is an essential field in information technology that helps safeguard digital assets against various modern threats and disruptions.\",\"takeaway\":\"Cybersecurity protects computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption.\",\"question\":\"What is the primary purpose of cybersecurity?\",\"options\":[\"Protecting computers, networks, applications, and data from unauthorized access and attacks\",\"Designing faster computer processors and memory chips\",\"Writing operating systems for mobile phones\",\"Increasing internet connection speeds for home users\"],\"answer\":0},{\"title\":\"The CIA Triad\",\"content\":\"The three basic goals of cybersecurity are commonly known as the CIA Triad. These three core pillars guide professionals in establishing robust security postures to defend information systems against a wide variety of digital threats.\",\"takeaway\":\"The three basic goals of cybersecurity are known as the CIA Triad.\",\"question\":\"What does the acronym CIA stand for in the context of the basic goals of cybersecurity?\",\"options\":[\"Computer Information Architecture\",\"Confidentiality, Integrity, and Availability\",\"Central Intelligence Agency\",\"Control, Inspection, and Access\"],\"answer\":1},{\"title\":\"Confidentiality\",\"content\":\"Confidentiality means protecting information from people who are not authorized to access it. For example, passwords and access controls can help keep private information confidential and prevent unauthorized data exposure.\",\"takeaway\":\"Confidentiality means protecting information from people who are not authorized to access it.\",\"question\":\"Which of the following helps keep private information confidential?\",\"options\":[\"Public network shares\",\"Passwords and access controls\",\"Disabling software updates\",\"Removing data backups\"],\"answer\":1},{\"title\":\"Integrity\",\"content\":\"Integrity means ensuring that information remains accurate, complete, and has not been changed without authorization. Hashing and digital signatures can help verify data integrity and confirm that information has not been tampered with.\",\"takeaway\":\"Integrity ensures information remains accurate, complete, and unchanged without authorization.\",\"question\":\"Which tools can help verify data integrity?\",\"options\":[\"Phishing and malware\",\"Hashing and digital signatures\",\"Denial-of-service attacks\",\"Suspicious links and attachments\"],\"answer\":1},{\"title\":\"Availability\",\"content\":\"Availability means ensuring that authorized users can access systems and information when they need them. Backups, redundant systems, and protection against denial-of-service attacks can help maintain availability.\",\"takeaway\":\"Availability ensures authorized users can access systems and information when needed.\",\"question\":\"What helps maintain system availability?\",\"options\":[\"Sharing passwords with others\",\"Opening suspicious attachments\",\"Backups, redundant systems, and protection against denial-of-service attacks\",\"Using weak passwords\"],\"answer\":2},{\"title\":\"Common Cybersecurity Threats\",\"content\":\"Common cybersecurity threats include phishing, malware, ransomware, and unauthorized access. Phishing attempts often use fake messages or websites to trick users into revealing sensitive information.\",\"takeaway\":\"Common threats include phishing, malware, ransomware, and unauthorized access.\",\"question\":\"How do phishing attempts often trick users into revealing sensitive information?\",\"options\":[\"By using fake messages or websites\",\"By installing automatic software updates\",\"By creating strong passwords\",\"By backing up important data regularly\"],\"answer\":0},{\"title\":\"Good Cybersecurity Practices\",\"content\":\"Good cybersecurity practices include using strong passwords, enabling multi-factor authentication, keeping software updated, avoiding suspicious links and attachments, and regularly backing up important data to ensure resilience against attacks.\",\"takeaway\":\"Good practices include strong passwords, multi-factor authentication, updated software, and backups.\",\"question\":\"Which of the following is considered a good cybersecurity practice?\",\"options\":[\"Enabling multi-factor authentication\",\"Opening all suspicious attachments\",\"Sharing your password with friends\",\"Ignoring software updates\"],\"answer\":0},{\"title\":\"The Role of Users\",\"content\":\"Cybersecurity is not only a technical responsibility. Users also play an important role because careless actions, such as sharing passwords or opening suspicious attachments, can create security risks for organizations and individuals.\",\"takeaway\":\"Users play an important role because careless actions can create security risks.\",\"question\":\"Why do users play an important role in cybersecurity?\",\"options\":[\"Careless actions like sharing passwords or opening suspicious attachments can create security risks\",\"Users are solely responsible for writing network code\",\"Users manufacture hardware components\",\"Users design the core operating systems\"],\"answer\":0}]', '2026-12-14 17:32:09');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(11, 15, '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, 'auto', 25, '[{\"title\":\"Introduction to Network Security\",\"content\":\"Network security refers to the practices, technologies, and policies used to protect computer networks from unauthorized access, misuse, modification, and destruction. It aims to maintain the confidentiality, integrity, and availability of information transmitted across a network. Organizations rely on network security to protect sensitive information, prevent cyberattacks, and ensure that their computer systems remain operational. Without proper security measures, attackers may gain access to private data, disrupt services, or use compromised devices to attack other systems.\",\"takeaway\":\"Network security protects computer networks from unauthorized access while maintaining confidentiality, integrity, and availability.\",\"question\":\"What is one of the primary goals of network security?\",\"options\":[\"To maintain confidentiality, integrity, and availability\",\"To increase internet browsing speed\",\"To eliminate the need for computer hardware\",\"To make all files accessible to the public\"],\"answer\":0},{\"title\":\"Objectives of Network Security\",\"content\":\"Network security focuses on three major objectives known as the CIA Triad: Confidentiality, Integrity, and Availability. These three pillars work together to ensure information is properly secured, accurate, and accessible only to those who are authorized. Understanding these core objectives provides a foundation for implementing effective defense strategies in any organization.\",\"takeaway\":\"The three major objectives of network security are Confidentiality, Integrity, and Availability, known as the CIA Triad.\",\"question\":\"What does the acronym CIA stand for in network security objectives?\",\"options\":[\"Computer Intelligence Agency\",\"Confidentiality, Integrity, Availability\",\"Central Information Access\",\"Control, Inspection, Automation\"],\"answer\":1},{\"title\":\"Confidentiality\",\"content\":\"Confidentiality ensures that information is accessible only to authorized individuals or systems. It prevents unauthorized users from viewing sensitive information. For example, a university uses passwords and access permissions to ensure that only authorized personnel can view student records.\",\"takeaway\":\"Confidentiality ensures that information is only accessible to authorized individuals or systems.\",\"question\":\"Which example best illustrates confidentiality in a university setting?\",\"options\":[\"Using passwords to ensure only authorized personnel view student records\",\"Backing up transaction records daily\",\"Keeping online learning platforms accessible during exams\",\"Using an intrusion prevention system to block malware\"],\"answer\":0},{\"title\":\"Integrity\",\"content\":\"Integrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person. For example, a banking system must protect transaction records from unauthorized modification to maintain accurate account balances.\",\"takeaway\":\"Integrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person.\",\"question\":\"Why must a banking system protect transaction records?\",\"options\":[\"To keep transactions hidden from all users\",\"To maintain accurate account balances by ensuring information integrity\",\"To ensure the website remains accessible during high traffic\",\"To prevent viruses from spreading across networks\"],\"answer\":1},{\"title\":\"Availability\",\"content\":\"Availability ensures that network resources and information remain accessible to authorized users whenever needed. For example, an online learning platform must remain accessible to students and instructors during scheduled classes and examinations.\",\"takeaway\":\"Availability ensures network resources and information remain accessible to authorized users whenever needed.\",\"question\":\"What does the availability objective guarantee for an online learning platform?\",\"options\":[\"That only instructors can view student records\",\"That transaction records remain accurate and unchanged\",\"That the platform remains accessible to students and instructors during classes\",\"That spyware cannot secretly collect user activities\"],\"answer\":2},{\"title\":\"Common Network Security Threats\",\"content\":\"A network security threat is any potential danger that may compromise a network or its information. Understanding these threats is critical for organizations to defend their computer systems against malicious actors and unexpected disruptions.\",\"takeaway\":\"A network security threat is any potential danger that may compromise a network or its information.\",\"question\":\"What is a network security threat defined as?\",\"options\":[\"A device used to monitor network traffic\",\"Any potential danger that may compromise a network or its information\",\"A software update for operating systems\",\"An authorized protocol for wireless networks\"],\"answer\":1},{\"title\":\"Malware Overview\",\"content\":\"Malware is malicious software designed to damage, disrupt, or gain unauthorized access to computer systems. Common types include viruses, worms, ransomware, and spyware. A virus attaches itself to legitimate files or programs and may spread when the infected file is executed. A worm can independently replicate and spread across networks. Ransomware encrypts a victim\'s files and demands payment for their recovery. Spyware secretly collects information about a user\'s activities.\",\"takeaway\":\"Malware is malicious software like viruses, worms, ransomware, and spyware designed to disrupt or damage systems.\",\"question\":\"Which type of malware encrypts a victim\'s files and demands payment?\",\"options\":[\"Spyware\",\"Virus\",\"Ransomware\",\"Worm\"],\"answer\":2},{\"title\":\"Phishing\",\"content\":\"Phishing is a social engineering technique in which attackers impersonate trusted individuals or organizations to trick users into revealing confidential information. A phishing message may contain a fake login page that looks similar to a legitimate website. When a user enters their credentials, the attacker may capture the information.\",\"takeaway\":\"Phishing uses social engineering and fake login pages to trick users into revealing confidential information.\",\"question\":\"How do attackers typically capture credentials during a phishing attack?\",\"options\":[\"By using an intrusion detection system\",\"By deploying a worm that replicates across networks\",\"By using a fake login page that mimics a legitimate website\",\"By overloading the server with excessive traffic\"],\"answer\":2},{\"title\":\"Denial-of-Service Attack\",\"content\":\"A Denial-of-Service (DoS) attack attempts to make a network service or computer system unavailable by overwhelming it with excessive requests or traffic. A Distributed Denial-of-Service (DDoS) attack uses multiple compromised devices to send traffic toward a target simultaneously.\",\"takeaway\":\"DoS and DDoS attacks overwhelm network services with excessive traffic to make them unavailable.\",\"question\":\"What distinguishes a DDoS attack from a standard DoS attack?\",\"options\":[\"A DDoS attack uses multiple compromised devices to send traffic simultaneously\",\"A DDoS attack encrypts files and demands payment\",\"A DDoS attack only targets unsecured public Wi-Fi\",\"A DDoS attack is a defensive security practice\"],\"answer\":0},{\"title\":\"Man-in-the-Middle Attack\",\"content\":\"A Man-in-the-Middle (MitM) attack occurs when an attacker secretly intercepts or potentially modifies communication between two parties. For example, an attacker may exploit an unsecured public Wi-Fi connection to intercept information exchanged between a user and a website.\",\"takeaway\":\"MitM attacks involve secretly intercepting or modifying communication between two parties.\",\"question\":\"What is a common way an attacker might execute a Man-in-the-Middle attack?\",\"options\":[\"By updating operating systems with security patches\",\"By exploiting an unsecured public Wi-Fi connection\",\"By sending ransomware via email\",\"By using multi-factor authentication\"],\"answer\":1},{\"title\":\"Firewall\",\"content\":\"A firewall is a security system that monitors and controls incoming and outgoing network traffic based on predefined security rules. It can block unauthorized connections while allowing legitimate communication. Firewalls may be implemented as hardware devices, software applications, or cloud-based services.\",\"takeaway\":\"Firewalls monitor and control incoming and outgoing network traffic based on predefined security rules.\",\"question\":\"In what forms can firewalls be implemented?\",\"options\":[\"Only as physical hardware devices\",\"Only as cloud-based services\",\"As hardware devices, software applications, or cloud-based services\",\"As physical cables and wireless routers\"],\"answer\":2},{\"title\":\"Antivirus Software\",\"content\":\"Antivirus software detects, prevents, and removes malicious software. It commonly uses signature-based detection, behavioral analysis, and other techniques to identify potential threats. Regular updates are important because new malware variants appear continuously.\",\"takeaway\":\"Antivirus software detects and removes malware using techniques like signature-based detection and regular updates.\",\"question\":\"Why are regular updates important for antivirus software?\",\"options\":[\"Because new malware variants appear continuously\",\"To prevent Denial-of-Service attacks\",\"To increase network speed and bandwidth\",\"To back up important transaction files\"],\"answer\":0},{\"title\":\"Intrusion Detection System\",\"content\":\"An Intrusion Detection System monitors network or system activities to identify suspicious behavior or possible security violations. An IDS primarily detects and alerts administrators about potential threats. It does not necessarily block the detected activity.\",\"takeaway\":\"An IDS monitors network activities to identify and alert administrators about suspicious behavior.\",\"question\":\"What is the primary function of an Intrusion Detection System (IDS)?\",\"options\":[\"To automatically block all malicious traffic\",\"To encrypt files to prevent ransomware\",\"To monitor activities and alert administrators about potential threats\",\"To serve as a hardware firewall\"],\"answer\":2},{\"title\":\"Intrusion Prevention System\",\"content\":\"An Intrusion Prevention System monitors network traffic and can automatically take action to prevent detected threats. Unlike an IDS, which focuses on detection and alerts, an IPS can block malicious traffic or terminate suspicious connections.\",\"takeaway\":\"An IPS monitors traffic and can automatically take action to block detected threats or terminate connections.\",\"question\":\"How does an IPS differ from an IDS?\",\"options\":[\"An IPS focuses only on alerts while an IDS blocks traffic\",\"An IPS can automatically block malicious traffic or terminate suspicious connections\",\"An IPS is only used for software updates\",\"An IDS works on hardware while an IPS works only in the cloud\"],\"answer\":1},{\"title\":\"Strong Passwords and Authentication\",\"content\":\"Organizations and individual users can reduce security risks by using strong passwords. Passwords should be difficult to guess and should not be reused across multiple accounts. Multi-factor authentication provides an additional layer of protection.\",\"takeaway\":\"Using difficult, un-reused passwords and multi-factor authentication reduces security risks.\",\"question\":\"What provides an additional layer of protection alongside strong passwords?\",\"options\":[\"Multi-factor authentication\",\"Unsecured public Wi-Fi\",\"Phishing messages\",\"Disabling software updates\"],\"answer\":0},{\"title\":\"Keeping Software Updated\",\"content\":\"Operating systems, applications, and network devices should receive security updates to address known vulnerabilities. Keeping software updated is a vital practice for organizations and individuals to reduce security risks.\",\"takeaway\":\"Operating systems, applications, and devices should receive security updates to address known vulnerabilities.\",\"question\":\"What is the main purpose of applying security updates to software?\",\"options\":[\"To address known vulnerabilities\",\"To execute viruses and worms\",\"To simulate a Man-in-the-Middle attack\",\"To collect spyware data\"],\"answer\":0},{\"title\":\"Using Encryption\",\"content\":\"Encryption converts readable information into an encoded format that can only be understood by authorized parties with the appropriate decryption key. This practice protects data confidentiality as it moves across networks or rests on devices.\",\"takeaway\":\"Encryption converts readable information into an encoded format readable only with a decryption key.\",\"question\":\"What is required to understand information that has been encrypted?\",\"options\":[\"A phishing link\",\"An appropriate decryption key\",\"A high-speed public Wi-Fi connection\",\"An intrusion detection alert\"],\"answer\":1},{\"title\":\"Securing Wireless Networks\",\"content\":\"Wireless networks require proper configuration to maintain security. Wi-Fi networks should use modern security protocols, strong passwords, and appropriate access restrictions to prevent unauthorized access and protect transmitted data.\",\"takeaway\":\"Wi-Fi networks should use modern security protocols, strong passwords, and appropriate access restrictions.\",\"question\":\"What should Wi-Fi networks use to ensure security?\",\"options\":[\"Outdated protocols and shared passwords\",\"Modern security protocols, strong passwords, and access restrictions\",\"Open access points with no authentication\",\"Unencrypted communication channels\"],\"answer\":1},{\"title\":\"Performing Regular Backups\",\"content\":\"Performing regular backups helps restore important information when files are lost, damaged, or encrypted by ransomware. Backups are an essential part of an organization\'s network security practices to ensure business continuity.\",\"takeaway\":\"Regular backups help restore important information when files are lost, damaged, or encrypted.\",\"question\":\"How do regular backups assist during a security incident like ransomware?\",\"options\":[\"By automatically blocking malicious IP addresses\",\"By helping restore important information when files are encrypted\",\"By preventing phishing attempts\",\"By monitoring network activity for unusual patterns\"],\"answer\":1},{\"title\":\"Monitoring Network Activity\",\"content\":\"Monitoring network activity is a key security practice. Regular monitoring can help administrators identify unusual traffic patterns and suspicious connections before they turn into major security incidents.\",\"takeaway\":\"Regular network monitoring helps administrators identify unusual traffic patterns and suspicious connections.\",\"question\":\"What is a primary benefit of monitoring network activity?\",\"options\":[\"Identifying unusual traffic patterns and suspicious connections\",\"Automatically creating decryption keys\",\"Generating phishing emails to test users\",\"Replacing the need for firewalls\"],\"answer\":0},{\"title\":\"Importance of Network Security\",\"content\":\"Network security is important because modern organizations depend on digital communication and information systems. A security incident can result in financial losses, privacy violations, operational disruptions, and damage to an organization\'s reputation.\",\"takeaway\":\"Security incidents can cause financial losses, privacy violations, operational disruptions, and reputation damage.\",\"question\":\"What is a potential consequence of a network security incident?\",\"options\":[\"Increased operational efficiency\",\"Enhanced data confidentiality\",\"Financial losses and reputation damage\",\"Automatic software updates\"],\"answer\":2},{\"title\":\"Security Across Different Sectors\",\"content\":\"Educational institutions use network security to protect student information and learning platforms. Businesses use it to secure customer records, financial transactions, and internal communications. Government agencies use it to protect sensitive public information and essential services.\",\"takeaway\":\"Educational institutions, businesses, and government agencies all rely on network security to protect sensitive data and services.\",\"question\":\"How do educational institutions typically use network security?\",\"options\":[\"To secure financial transactions and customer records\",\"To protect student information and learning platforms\",\"To protect sensitive public information and essential services\",\"To monitor public Wi-Fi connections exclusively\"],\"answer\":1},{\"title\":\"Components of Effective Security\",\"content\":\"Effective network security requires a combination of technology, security policies, user awareness, and continuous monitoring. Relying on technology alone is not enough to protect an organization from evolving threats.\",\"takeaway\":\"Effective security requires technology, security policies, user awareness, and continuous monitoring.\",\"question\":\"What does effective network security require in addition to technology?\",\"options\":[\"Security policies, user awareness, and continuous monitoring\",\"Unsecured wireless networks and weak passwords\",\"DDoS attacks and malware variants\",\"Exclusively hardware-based firewalls\"],\"answer\":0},{\"title\":\"Conclusion and Summary\",\"content\":\"Network security protects computer networks and the information transmitted through them. Its primary objectives are confidentiality, integrity, and availability. Threats such as malware, phishing, DoS attacks, and MitM attacks can compromise network resources. Firewalls, antivirus software, IDS, and IPS help detect and prevent these threats.\",\"takeaway\":\"Network security uses objectives, threat awareness, and devices like firewalls and IPS to protect resources.\",\"question\":\"Which tools help detect and prevent network security threats?\",\"options\":[\"Phishing pages and spyware\",\"Firewalls, antivirus software, IDS, and IPS\",\"Weak passwords and public Wi-Fi\",\"Unencrypted files and data losses\"],\"answer\":1},{\"title\":\"Reducing Security Risks\",\"content\":\"By applying strong authentication, software updates, encryption, secure wireless configurations, and regular backups, individuals and organizations can reduce security risks and maintain safer network environments. These measures form the backbone of a robust cybersecurity posture.\",\"takeaway\":\"Applying strong authentication, updates, encryption, and backups helps reduce security risks.\",\"question\":\"Which combination of practices helps reduce security risks?\",\"options\":[\"Strong authentication, software updates, encryption, and regular backups\",\"Disabling backups, sharing passwords, and ignoring updates\",\"Using unsecured Wi-Fi and opening phishing links\",\"Removing firewalls and antivirus software\"],\"answer\":0}]', '2026-12-14 18:15:15');
INSERT INTO `micro_units` (`id`, `lesson_id`, `source_hash`, `source_version`, `count_mode`, `unit_count`, `units`, `generated_at`) VALUES
(12, 16, 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, 'auto', 25, '[{\"title\":\"Introduction to Linear Equations\",\"content\":\"A linear equation in one variable contains an unknown value represented by a letter and has an equal sign.\",\"takeaway\":\"Linear equations feature an unknown value and an equal sign.\",\"question\":\"What sign must a linear equation contain?\",\"options\":[\"An equal sign\",\"A division sign only\",\"An inequality sign\",\"A radical sign\"],\"answer\":0},{\"title\":\"Highest Exponent\",\"content\":\"The highest exponent of the variable in a linear equation is 1.\",\"takeaway\":\"The highest exponent in a linear equation is always 1.\",\"question\":\"What is the highest exponent of the variable in a linear equation?\",\"options\":[\"0\",\"1\",\"2\",\"3\"],\"answer\":1},{\"title\":\"Goal of Solving\",\"content\":\"The goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\",\"takeaway\":\"Solving finds the value that makes the equation true.\",\"question\":\"What is the primary goal of solving a linear equation?\",\"options\":[\"To eliminate variables\",\"To find the unknown variable value that makes it true\",\"To find the highest exponent\",\"To remove the equal sign\"],\"answer\":1},{\"title\":\"Addition Property\",\"content\":\"Adding the same number to both sides of an equation does not change its equality.\",\"takeaway\":\"Addition keeps equality balanced if applied to both sides.\",\"question\":\"What happens when you add the same number to both sides of an equation?\",\"options\":[\"Equality is maintained\",\"Equality is destroyed\",\"The variable disappears\",\"The equation becomes false\"],\"answer\":0},{\"title\":\"Subtraction Property\",\"content\":\"Subtracting the same number from both sides maintains equality.\",\"takeaway\":\"Subtraction maintains equality when applied to both sides.\",\"question\":\"Subtracting the same number from both sides does what to an equation?\",\"options\":[\"Changes the solution\",\"Maintains equality\",\"Multiplies the variable\",\"Undoes addition only\"],\"answer\":1},{\"title\":\"Multiplication Property\",\"content\":\"Multiplying both sides by the same number maintains equality.\",\"takeaway\":\"Multiplication on both sides keeps the equation balanced.\",\"question\":\"Multiplying both sides of an equation by the same number maintains what?\",\"options\":[\"Inequality\",\"Equality\",\"Fractional form\",\"Negative values\"],\"answer\":1},{\"title\":\"Division Property\",\"content\":\"Dividing both sides by the same nonzero number maintains equality.\",\"takeaway\":\"Division by a nonzero number preserves equality on both sides.\",\"question\":\"Division of both sides must be done by what kind of number?\",\"options\":[\"Zero\",\"A nonzero number\",\"A negative fraction\",\"An unknown number\"],\"answer\":1},{\"title\":\"Step 1: Simplify\",\"content\":\"Simplify both sides by combining like terms, if necessary, as the first step in solving.\",\"takeaway\":\"Always simplify by combining like terms first if needed.\",\"question\":\"What is the first recommended step when solving a linear equation?\",\"options\":[\"Divide by the constant\",\"Simplify both sides by combining like terms\",\"Substitute the final answer\",\"Move constants to the left\"],\"answer\":1},{\"title\":\"Step 2: Variable Terms\",\"content\":\"Move variable terms to one side of the equation during the solving process.\",\"takeaway\":\"Variable terms should be grouped on one side.\",\"question\":\"Where should variable terms be moved during solving?\",\"options\":[\"To one side of the equation\",\"To both sides equally\",\"To the exponent position\",\"Outside the equation\"],\"answer\":0},{\"title\":\"Step 3: Constant Terms\",\"content\":\"Move constant terms to the opposite side of the equation away from the variables.\",\"takeaway\":\"Constant terms are moved to the opposite side.\",\"question\":\"Where should constant terms be moved?\",\"options\":[\"To the side with the variables\",\"To the opposite side\",\"To the denominator\",\"They are eliminated\"],\"answer\":1},{\"title\":\"Step 4: Isolate Variable\",\"content\":\"Divide or multiply to isolate the variable completely.\",\"takeaway\":\"Multiplication or division isolates the variable.\",\"question\":\"What operation is used to finally isolate the variable?\",\"options\":[\"Addition or subtraction\",\"Multiplication or division\",\"Squaring or cubing\",\"Distributing\"],\"answer\":1},{\"title\":\"Step 5: Check Answer\",\"content\":\"Check the answer by substituting the value back into the original equation.\",\"takeaway\":\"Always check answers by substitution.\",\"question\":\"How do you check your answer in a linear equation?\",\"options\":[\"By guessing\",\"By substituting the value into the original equation\",\"By adding the coefficients\",\"By rewriting the equation\"],\"answer\":1},{\"title\":\"Solving Example 1\",\"content\":\"For 2x + 5 = 17, subtract 5 from both sides to get 2x = 12, then divide by 2 to find x = 6.\",\"takeaway\":\"Isolating x in 2x + 5 = 17 results in 6.\",\"question\":\"What is the solution to 2x + 5 = 17?\",\"options\":[\"x = 5\",\"x = 6\",\"x = 12\",\"x = 17\"],\"answer\":1},{\"title\":\"Variables on Both Sides\",\"content\":\"For 5x + 3 = 2x + 15, subtract 2x from both sides to get 3x + 3 = 15, leading to x = 4.\",\"takeaway\":\"Equations with variables on both sides are solved by gathering variables together.\",\"question\":\"What is the solution to 5x + 3 = 2x + 15?\",\"options\":[\"x = 3\",\"x = 4\",\"x = 5\",\"x = 6\"],\"answer\":1},{\"title\":\"Equation with Parentheses\",\"content\":\"For 3(x + 2) = 18, apply the distributive property first to get 3x + 6 = 18.\",\"takeaway\":\"Parentheses are handled using the distributive property.\",\"question\":\"What property is used first to solve 3(x + 2) = 18?\",\"options\":[\"Distributive property\",\"Commutative property\",\"Associative property\",\"Identity property\"],\"answer\":0},{\"title\":\"Solving Parentheses Example\",\"content\":\"Solving 3(x + 2) = 18 results in 3x + 6 = 18, which simplifies to 3x = 12, giving x = 4.\",\"takeaway\":\"Distributing 3 into (x + 2) helps lead to x = 4.\",\"question\":\"What is the final answer for 3(x + 2) = 18?\",\"options\":[\"x = 2\",\"x = 4\",\"x = 6\",\"x = 18\"],\"answer\":1},{\"title\":\"Verifying Solutions\",\"content\":\"Substituting x = 6 into 2x + 5 = 17 results in 12 + 5 = 17, confirming both sides are equal.\",\"takeaway\":\"Substitution confirms correctness when both sides match.\",\"question\":\"When checking 2x + 5 = 17 with x = 6, what does the left side evaluate to?\",\"options\":[\"12\",\"17\",\"22\",\"5\"],\"answer\":1},{\"title\":\"Real-Life Application: Shopping\",\"content\":\"Linear equations are used in shopping to calculate the price of items when the total cost is known.\",\"takeaway\":\"Shopping applications help calculate item prices from totals.\",\"question\":\"How are linear equations used in shopping?\",\"options\":[\"To calculate item prices when total cost is known\",\"To measure distance traveled\",\"To determine profit margins\",\"To solve geometry proofs\"],\"answer\":0},{\"title\":\"Real-Life Application: Budgeting\",\"content\":\"Linear equations help determine how much money remains after expenses during budgeting.\",\"takeaway\":\"Budgeting uses linear equations to track remaining money.\",\"question\":\"What does budgeting use linear equations to determine?\",\"options\":[\"Travel fees\",\"Money remaining after expenses\",\"Notebook costs\",\"Unknown exponents\"],\"answer\":1},{\"title\":\"Real-Life Application: Transportation\",\"content\":\"Transportation applications calculate travel costs based on distance or fixed fees.\",\"takeaway\":\"Transportation costs can be modeled using distance and fees.\",\"question\":\"What do transportation linear equations calculate?\",\"options\":[\"Travel costs based on distance or fixed fees\",\"Store inventories\",\"Total school enrollment\",\"Shopping discounts\"],\"answer\":0},{\"title\":\"Real-Life Application: Business\",\"content\":\"Businesses use linear equations to determine costs, revenue, and basic profit calculations.\",\"takeaway\":\"Business calculations involve costs, revenue, and profit.\",\"question\":\"Which of the following does business application include?\",\"options\":[\"Costs, revenue, and basic profit calculations\",\"Travel distances\",\"Notebook purchases only\",\"Exponents and radicals\"],\"answer\":0},{\"title\":\"Notebook Word Problem\",\"content\":\"Buying 3 identical notebooks for ₱90 is represented by 3x = 90, where x is the price of one notebook.\",\"takeaway\":\"Word problems translate into equations like 3x = 90.\",\"question\":\"In the notebook problem, what does x represent?\",\"options\":[\"The total price\",\"The price of one notebook\",\"The number of notebooks\",\"The change received\"],\"answer\":1},{\"title\":\"Notebook Cost Solution\",\"content\":\"Solving 3x = 90 by dividing both sides by 3 gives x = 30.\",\"takeaway\":\"Each notebook costs ₱30.\",\"question\":\"What is the cost of each notebook when 3 notebooks cost ₱90?\",\"options\":[\"₱15\",\"₱30\",\"₱45\",\"₱90\"],\"answer\":1},{\"title\":\"Summary Purpose\",\"content\":\"The main purpose of a linear equation is to determine the unknown value that makes the equation true.\",\"takeaway\":\"The equation\'s purpose is finding the true unknown value.\",\"question\":\"What is the main purpose of a linear equation according to the summary?\",\"options\":[\"To determine the unknown value making the equation true\",\"To practice multiplication tables\",\"To create complex exponents\",\"To graph curves\"],\"answer\":0},{\"title\":\"Foundation for Advanced Math\",\"content\":\"Understanding linear equations provides a foundation for algebra, functions, and problem-solving applications.\",\"takeaway\":\"Linear equations build the foundation for future math topics.\",\"question\":\"What do linear equations provide a foundation for?\",\"options\":[\"Advanced mathematical topics like algebra and functions\",\"Basic arithmetic only\",\"History and literature\",\"Physics formulas exclusively\"],\"answer\":0}]', '2026-12-15 18:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(2, 1, '6f0253730f489d4961386b4fb362292e92b80f56f307b30f7dd4a0e8ca483b2a', '2026-10-19 02:24:06', NULL, '2026-10-19 01:54:06');

-- --------------------------------------------------------

--
-- Table structure for table `program_material_library`
--

CREATE TABLE `program_material_library` (
  `program_key` char(64) NOT NULL,
  `content_key` char(64) NOT NULL,
  `material_type` varchar(32) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `variant_key` char(64) NOT NULL,
  `content` longtext NOT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `source_words` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_results`
--

CREATE TABLE `quiz_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `taken_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `completed_at` datetime NOT NULL,
  `next_retake_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_results`
--

INSERT INTO `quiz_results` (`id`, `user_id`, `lesson_id`, `score`, `total`, `taken_at`, `percentage`, `completed_at`, `next_retake_at`) VALUES
(1, 1, 2, 0, 5, '2026-10-12 05:06:47', 0.00, '2026-10-12 13:06:47', '2026-10-13 00:00:00'),
(2, 1, 3, 0, 5, '2026-10-12 05:08:41', 0.00, '2026-10-12 13:08:41', '2026-10-13 00:00:00'),
(3, 1, 2, 0, 5, '2026-10-13 01:06:02', 0.00, '2026-10-13 09:06:02', '2026-10-14 00:00:00'),
(4, 1, 3, 2, 5, '2026-10-13 01:06:20', 40.00, '2026-10-13 09:06:20', '2026-10-14 00:00:00'),
(5, 1, 3, 2, 5, '2026-10-16 07:44:39', 40.00, '2026-10-16 15:44:39', '2026-10-17 00:00:00'),
(6, 3, 4, 2, 5, '2026-10-17 07:22:23', 40.00, '2026-10-17 15:22:23', '2026-10-18 00:00:00'),
(7, 1, 2, 4, 15, '2026-10-17 13:56:22', 26.67, '2026-10-17 21:56:22', '2026-10-18 00:00:00'),
(8, 1, 3, 2, 5, '2026-10-17 13:57:01', 40.00, '2026-10-17 21:57:01', '2026-10-18 00:00:00'),
(9, 1, 3, 4, 15, '2026-10-19 06:27:23', 26.67, '2026-10-19 14:27:23', '2026-10-20 00:00:00'),
(10, 1, 2, 5, 15, '2026-10-19 06:27:53', 33.33, '2026-10-19 14:27:53', '2026-10-20 00:00:00'),
(11, 1, 5, 4, 15, '2026-10-19 07:24:56', 26.67, '2026-10-19 15:24:56', '2026-10-20 00:00:00'),
(12, 7, 9, 8, 15, '2026-11-30 07:49:44', 53.33, '2026-11-30 15:49:44', '2026-12-03 00:00:00'),
(13, 7, 10, 5, 15, '2026-11-30 08:17:03', 33.33, '2026-11-30 16:17:03', '2026-12-01 00:00:00'),
(14, 7, 10, 7, 15, '2026-12-02 07:39:11', 46.67, '2026-12-02 15:39:11', '2026-12-03 00:00:00'),
(15, 7, 13, 11, 18, '2026-12-06 12:03:29', 61.11, '2026-12-06 20:03:29', '2026-12-09 00:00:00'),
(16, 7, 16, 6, 15, '2026-12-15 18:34:48', 40.00, '2026-12-16 02:34:48', '2026-12-17 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `priority` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recommendations`
--

INSERT INTO `recommendations` (`id`, `user_id`, `lesson_id`, `reason`, `priority`, `created_at`) VALUES
(1, 1, 2, 'Low quiz score – urgent review needed', 3, '2026-10-19 06:27:53'),
(2, 1, 3, 'Low quiz score – urgent review needed', 3, '2026-10-19 06:27:23'),
(6, 3, 4, 'Below target – needs review', 2, '2026-10-17 07:22:23'),
(11, 1, 5, 'Low quiz score – urgent review needed', 3, '2026-10-19 07:24:56'),
(12, 7, 9, 'Below target – needs review', 2, '2026-11-30 07:49:44'),
(13, 7, 10, 'Below target – needs review', 2, '2026-12-02 07:39:11'),
(14, 7, 16, 'Below target – needs review', 2, '2026-12-15 18:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `review_schedule`
--

CREATE TABLE `review_schedule` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `next_review_date` date NOT NULL,
  `interval_days` int(11) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_reminded_on` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_schedule`
--

INSERT INTO `review_schedule` (`id`, `user_id`, `lesson_id`, `next_review_date`, `interval_days`, `updated_at`, `last_reminded_on`) VALUES
(1, 1, 2, '2026-10-20', 1, '2026-10-19 06:27:53', '2026-10-18'),
(2, 1, 3, '2026-10-20', 1, '2026-10-19 06:27:23', '2026-10-18'),
(6, 3, 4, '2026-10-18', 1, '2026-10-18 11:53:45', '2026-10-18'),
(11, 1, 5, '2026-10-20', 1, '2026-10-19 07:24:56', NULL),
(12, 7, 9, '2026-12-03', 3, '2026-12-06 11:56:16', NULL),
(13, 7, 10, '2026-12-03', 1, '2026-12-06 11:56:16', NULL),
(14, 7, 13, '2026-12-09', 3, '2026-12-06 12:03:29', NULL),
(15, 7, 16, '2026-12-17', 1, '2026-12-15 18:34:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `study_tools`
--

CREATE TABLE `study_tools` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `type` enum('explanation','quiz','flashcard') NOT NULL,
  `content` longtext NOT NULL,
  `source_hash` char(64) DEFAULT NULL,
  `source_version` int(11) DEFAULT NULL,
  `generation_key` char(64) NOT NULL DEFAULT '',
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_tools`
--

INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(5, 2, 'explanation', 'Based on the provided source material, here is a clear explanation of Thomas Aquinas\'s theory of Natural Law for a college student:\n\n### 1. Who Was Thomas Aquinas and What Is His Core Vision?\nThomas Aquinas (1225–1274) was a Dominican friar, theologian, philosopher, and \"Doctor of the Church\" whose masterwork is the *Summa Theologiae*. His core ethical vision synthesizes Christian revelation with Greek philosophy (specifically Plato and Aristotle). \n\nAquinas argued that we are created by God and ordered to return to God. Because God designed human nature, ethics is not a matter of blind obedience or arbitrary power; rather, morality follows logically from our built-in nature as rational creatures. Acting morally means acting in accord with who we truly are.\n\n### 2. Defining \"Natural\"\nEveryday language often uses \"natural\" too loosely to mean raw instinct, animal behavior, cultural habits, or whatever feels spontaneous (using \"it\'s only natural\" to excuse behavior or \"that\'s unnatural\" to condemn it). Aquinas rejects the idea that \"natural\" simply means \"what happens.\" Instead, he defines it as **what fulfills the kind of being we are**—rational creatures ordered toward a proper end. \n\n### 3. The Greek Heritage\nAquinas adapted ideas from Greek philosophy:\n*   **Plato:** Plato taught that all reality flows from and returns to the Good (the Form of the Good is the source of all truth and being). Aquinas adapts this by identifying God as the Good itself—the source and goal of every creature, meaning every being has a built-in purpose.\n*   **Aristotle:** Aristotle\'s \"Four Causes\" explain a thing fully: *Material* (what it\'s made of), *Formal* (its nature or essence), *Efficient* (what brought it about), and *Final* (its end or purpose). Aquinas uses this framework to show that things develop toward fulfilling their nature, with God acting as both the First Cause (source) and Final Cause (goal) of all things.\n\n### 4. The Essence of Law\nAccording to Aquinas, a true law has four marks:\n1.  **Ordinance of reason:** It is rational, not the arbitrary will of the powerful.\n2.  **For the common good:** It serves the flourishing of the whole community, not private interests.\n3.  **Made by legitimate authority:** Only those charged with the care of the community may make it.\n4.  **Promulgated:** It must be made known; a secret rule cannot bind anyone.\n\n### 5. The Four Kinds of Law\nAquinas breaks law down into four interconnected types based on their source and scope:\n*   **Eternal Law:** God’s divine wisdom ordering all reality toward its end. It governs all creation and is fully known only to God. \n*   **Natural Law:** A rational creature\'s participation in the Eternal Law. It is universal and accessible to all people through reason, requiring no faith.\n*   **Human Law:** Specific rules for a community derived from legitimate human authority to maintain order and enable shared flourishing. Human laws must be just (aligned with the common good and Natural Law). *Note: The source text states that \"an unjust law is no law at all\" and binds in conscience only to avoid greater scandal.*\n*   **Divine Law:** Given through God\'s revelation in Scripture (such as the Ten Commandments or teachings of Christ). It requires faith and revelation rather than reason alone, and its purpose is to guide humans to their supernatural end (eternal happiness with God). It complements and never contradicts Natural Law.\n\n### 6. Natural Law: Precepts and Inclinations\nNatural Law is characterized by three core inclinations, governed by reason so that lower inclinations are ordered toward the human good:\n1.  **Preserve Life:** To exist and protect oneself (shared by all substances). Supporting acts include health care, self-defense, and aid to the vulnerable; violating acts include murder, suicide, and reckless harm.\n2.  **Reproduce & Nurture:** To have and raise children (shared with animals). Supporting acts include family life and the care/education of children; violating acts deliberately frustrate or reject this good.\n3.  **Truth & Community:** To know truth (especially about God) and live in society (uniquely human). Supporting acts include education, honesty, justice, friendship, and citizenship; violating acts include deception, fraud, isolation, and contempt for others.\n\n### 7. Why Natural Law Matters Today\nThe source material highlights that Natural Law provides:\n*   A universal foundation and objective basis for morality (meaning moral standards are shared across cultures and are not just mere preferences, culture, or power).\n*   A tool to critique injustice (evaluating whether a government\'s laws are truly human).\n*   A bridge for dialogue, allowing believers and non-believers to reason together.\n\n*(Note: The source material does not provide sufficient information to answer whether preserving life is always the highest priority, how reason ruling the inclinations applies to specific personal choices, or whether Natural Law can resolve moral disagreements between cultures; these are listed in the text only as open discussion questions.)*', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '', '2026-10-12 05:02:48'),
(6, 2, 'flashcard', 'FRONT: What does \"natural\" mean in Thomas Aquinas\'s philosophy?\nBACK: What fulfills the kind of being we are, specifically as rational creatures ordered toward a proper end.\n\nFRONT: What are the four marks that define the essence of law according to the source material?\nBACK: An ordinance of reason, for the common good, made by legitimate authority, and promulgated.\n\nFRONT: What is Eternal Law?\nBACK: God\'s divine wisdom ordering all reality toward its end, which governs all creation and is fully known only to God.\n\nFRONT: What is Natural Law defined as?\nBACK: Rational participation in Eternal Law by rational creatures, which is universal and accessible to all through reason.\n\nFRONT: What are the three core inclinations associated with Natural Law?\nBACK: Preserve life, reproduce and nurture, and truth and community.\n\nFRONT: How does Divine Law relate to Natural Law?\nBACK: Divine law complements and never contradicts Natural Law, guiding us to our supernatural end and requiring faith and revelation.', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '', '2026-10-13 01:07:29'),
(7, 2, 'quiz', 'Q: What is the title of Chapter Three in the source material?\nA: Natural Law\nB: Eternal Law\nC: Human Law\nD: Divine Law\nANSWER: A\n\nQ: According to Thomas Aquinas, what does “natural” mean?\nA: Whatever occurs spontaneously or as raw instinct\nB: Whatever fulfills the kind of being we are, as rational creatures ordered toward a proper end\nC: Whatever animal behavior shows us without cultural influence\nD: Whatever feelings happen to arise in the moment\nANSWER: B\n\nQ: In Aristotle\'s Four Causes, which cause answers the question \"What is its end or purpose?\"\nA: Material cause\nB: Formal cause\nC: Efficient cause\nD: Final cause\nANSWER: D\n\nQ: Which of the following is NOT one of the four marks that define the essence of law?\nA: Ordinance of reason\nB: For the common good\nC: Made by legitimate authority\nD: Based on majority vote\nANSWER: D\n\nQ: What is the source of Eternal Law?\nA: Legitimate human authority\nB: God’s divine wisdom\nC: Scripture alone\nD: Rational participation by humans\nANSWER: B\n\nQ: How is Natural Law defined in relation to Eternal Law?\nA: It is God\'s revelation in Scripture\nB: It is rational participation in Eternal Law by rational creatures\nC: It is the divine wisdom ordering all reality\nD: It is the specific rules made by a community\nANSWER: B\n\nQ: Which of the following is listed as the third core natural law inclination (Truth & Community)?\nA: To have and raise children\nB: To exist and protect oneself\nC: To know truth, especially about God, and live in society\nD: To acquire property and wealth\nANSWER: C\n\nQ: Which of the following acts is listed as a violation of the \"Preserve life\" precept?\nA: Health care\nB: Suicide\nC: Education\nD: Friendship\nANSWER: B\n\nQ: From what source does Human Law derive?\nA: Divine revelation\nB: Eternal Law directly without reason\nC: Natural Law\nD: Pure instinct\nANSWER: C\n\nQ: Complete the quote attributed to an unjust law: \"An unjust law is...\"\nA: ...just a suggestion.\nB: ...no law at all.\nC: ...binding in all conscience.\nD: ...valid if promulgated.\nANSWER: B\n\nQ: How is Divine Law given?\nA: Through human reason alone\nB: Through revelation in Scripture\nC: Through cultural tradition\nD: Through scientific observation\nANSWER: B\n\nQ: Which of the following best describes how Divine Law relates to Natural Law?\nA: It contradicts Natural Law\nB: It replaces Natural Law\nC: It complements and never contradicts Natural Law\nD: It has no relation to Natural Law\nANSWER: C\n\nQ: What is the masterwork of Thomas Aquinas referenced in the material?\nA: Republic\nB: Summa Theologiae\nC: Nicomachean Ethics\nD: Physics\nANSWER: B\n\nQ: Which thinkers are specifically mentioned as part of the Greek heritage that Aquinas synthesized with Christian revelation?\nA: Socrates and Pythagoras\nB: Plato and Aristotle\nC: Epicurus and Zeno\nD: Heraclitus and Parmenides\nANSWER: B\n\nQ: Which of the following is listed as a key takeaway regarding Natural Law?\nA: It requires faith to be understood\nB: It is known through universal principles known through reason\nC: It changes depending on cultural preferences\nD: It is created solely by legitimate human authority\nANSWER: B', '79dd5d52cf81019067c781cef57c52d514433636549b01746ea85baa0ce5f6c1', 1, '', '2026-10-17 13:56:26');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(8, 3, 'explanation', '## Pagpapahayag sa Teknikal-Propesyonal na Larang Pangkat Lima\n- Ang pamagat ng presentasyon ay **PAGPAPAHAYAG SA TEKNIKAL-PROPESYONAL NA LARANG** mula sa **PANGKAT LIMA**.\n\n## Learning Competencies\n- Naipaliliwanag ang mga elemento sa pagpapahayag sa teknikal-propesyonal na larang.\n- Nasusuri ang mga salik sa pagpapahayag sa teknikal-propesyonal na larang.\n\n## Mga Elemento ng Pagpapahayag - Kalinawan\n- Ang kahulugan ng **Kalinawan** ay nangangahulugang ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig.\n- Ang kahalagahan nito ay naiiwasan ang kalituhan at maling interpretasyon, at mas madaling nauunawaan ang impormasyon.\n\n## Paano Makamit ang Kalinawan\n- Gumamit ng simpleng salita.\n- Iwasan ang malabo o hindi direktang pahayag.\n- Gumamit ng konkretong halimbawa.\n- Ang ibinigay na halimbawa ay sa halip na **\"Ipasa mo agad,\"** sabihin ang **\"Ipasa ang report bago mag-3:00 PM.\"**\n\n## Mga Elemento ng Pagpapahayag - Organisasyon\n- Ang kahulugan ng **Organisasyon** ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\n- Ang kahalagahan nito ay mas madaling nasusundan ang mensahe at nagiging maayos ang daloy ng mga ideya.\n\n## Paano Makamit ang Organisasyon\n- Ayusin ang mga ideya ayon sa tamang pagkakasunod-sunod.\n- Gumamit ng malinaw na **simula**, **katawan**, at **konklusyon**.\n- Ang halimbawa ay sa isang presentasyon, unahin ang paksa, pagkatapos ang mahahalagang impormasyon, at sa huli ang konklusyon.\n\n## Mga Elemento ng Pagpapahayag - Tiwala sa Sarili\n- Ang kahulugan ng **Tiwala sa Sarili** ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\n- Ang kahalagahan nito ay nagiging mas kapani-paniwala ang tagapagsalita at nakakatulong upang maipahayag nang maayos ang kaalaman.\n\n## Paano Makamit ang Tiwala sa Sarili\n- Magkaroon ng sapat na kaalaman sa paksa.\n- Maghanda bago magsalita.\n- Magsanay sa pagpapahayag.\n- Ang halimbawa ay sa **job interview**, kumpiyansang ipinapaliwanag ng aplikante ang kaniyang mga kasanayan at karanasan.\n\n## Mga Elemento ng Pagpapahayag - Target Awdyens\n- Ang kahulugan ng **Target Awdyens** ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\n- Ang kahalagahan nito ay nagiging mas angkop ang paraan ng pagpapahayag at mas madaling nauunawaan ng awdyens ang mensahe.\n\n## Paano Makamit ang Kaangkupan sa Target Awdyens\n- Alamin kung sino ang iyong awdyens.\n- Iangkop ang wika, nilalaman, at istilo sa kanilang pangangailangan at antas ng kaalaman.\n- Ang halimbawa ay sa pagpapaliwanag sa mga estudyante, gumagamit ng mga salitang madaling maintindihan kaysa sa mga teknikal na terminong ginagamit ng mga eksperto.\n\n## Mga Elemento ng Pagpapahayag - Teknikal na Katumpakan\n- Ang kahulugan ng **Teknikal na Katumpakan** ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\n- Ang kahalagahan nito ay pinapanatili ang kredibilidad ng tagapagsalita, naiiwasan ang maling impormasyon, at nagiging mapagkakatiwalaan ang presentasyon.\n\n## Paano Makamit ang Teknikal na Katumpakan\n- Suriin ang mga datos at impormasyon bago gamitin.\n- Gumamit ng tamang terminolohiya.\n- Tiyaking walang maling detalye.\n- Ang halimbawa ay sa isang **business proposal**, kailangang tama ang mga presyo, bilang ng produkto, at iba pang datos.\n\n## Mga Salik sa Pagpapahayag sa Teknikal-Propesyonal na Larang\n- Kabilang sa mga sitwasyong nangangailangan ng epektibong teknikal-propesyonal na pagpapahayag ang **Elevator Pitch**, **Pagpapakilala ng Sarili sa Panayam**, **Pagsasalitang Pampubliko**, **Negosasyon**, **Pakikipag-usap sa Kliyente at Katrabaho**, **Wastong Feedback**, **Konstruktibong Kritika**, **Presentasyon ng Produkto o Proposal**, at **Call to Action**.\n\n## Elevator Pitch\n- Ang kahulugan ng **Elevator Pitch** ay isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap.\n- Ang mahahalagang bahagi ay **Hook** na nakakakuha ng atensyon, at **Pagpapakilala** na ipinapakilala ang sarili o ideya.\n- Kasama rin ang **Mensahe** na ipinapaliwanag ang mahalagang punto, at **Call to Action** na nagsasabi kung ano ang susunod na hakbang.\n- Ang halimbawa ay isang estudyante ang maikling nagpapakilala ng kaniyang business idea sa isang potential customer o investor.\n\n## Pagpapakilala ng Sarili sa Panayam\n- Ang kahulugan nito ay propesyonal na pagpapakilala ng aplikante sa isang **job interview**.\n- Maaaring banggitin ang **Pangalan**, **Edukasyon**, **Kasanayan**, **Karanasan**, at **Motibasyon**.\n- Mahalaga na ang mga impormasyong ibabahagi ay dapat may kaugnayan sa posisyong inaaplayan.\n- Ang halimbawa ay ipinapakilala ng aplikante ang kaniyang educational background at skills na makatutulong sa trabahong inaaplayan.\n\n## Pagsasalitang Pampubliko\n- Ang kahulugan ng **Pagsasalitang Pampubliko** ay ito ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\n- Kabilang dito ang **Talumpati**, **Presentasyon**, at **Pormal na talakayan**.\n- Para maging epektibo, dapat malinaw ang mensahe, maayos ang organisasyon, kumpiyansa ang tagapagsalita, angkop sa target awdyens, at tama ang impormasyon.\n- Ang halimbawa ay pagbibigay ng teknikal na presentasyon tungkol sa isang produkto o proposal.\n\n## Negosasyon sa Propesyonal na Kapaligiran\n- Ang kahulugan ng negosasyon ay proseso ng pakikipag-usap upang makamit ang isang kasunduang kapaki-pakinabang para sa lahat ng partido.\n- Ang mahahalagang kasanayan ay malinaw na pagpapahayag, aktibong pakikinig, katatagan sa pakikipag-usap, at pag-unawa sa pangangailangan ng kabilang panig.\n- Ang halimbawa ay pakikipag-usap ng isang negosyo sa supplier tungkol sa presyo, dami, at kondisyon ng produkto.\n\n## Epektibong Pakikipag-usap sa Kliyente at Katrabaho\n- Ang kahulugan nito ay maayos at propesyonal na pagpapalitan ng impormasyon sa loob ng **workplace**.\n- Mahalaga ang malinaw na pagpaparating ng mensahe, aktibong pakikinig, sensitibidad sa pangangailangan ng kausap, at magalang at propesyonal na pakikitungo.\n- Ang halimbawa ay maayos na ipinapaliwanag ng empleyado sa kliyente ang proseso ng isang serbisyo at sinasagot ang kaniyang mga katanungan.\n\n## Wastong Feedback Gamit ang SBI Framework\n- Ang kahulugan ng feedback ay pagbibigay ng komento o obserbasyon upang matulungan ang isang tao na mapabuti ang kaniyang gawain o pagganap.\n- Binubuo ito ng **SBI Framework** kung saan ang **S** ay **Situation** upang tukuyin ang eksaktong sitwasyon o okasyon.\n- Ang **B** ay **Behavior** upang ilarawan ang tiyak na kilos na napansin.\n- Ang **I** ay **Impact** upang ipaliwanag ang naging epekto ng kilos sa trabaho o grupo.\n- Ang halimbawa ay sa halip na sabihing **\"Hindi ka maayos magtrabaho,\"** tukuyin kung anong kilos ang kailangang baguhin at ipaliwanag kung ano ang naging epekto nito.\n\n## Konstruktibong Kritika\n- Ang kahulugan ng **Konstruktibong Kritika** ay ito ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\n- Dapat itong tiyak, napapanahon, nakatuon sa kilos o resulta, at may mungkahing makatutulong.\n- Dapat iwasan ang personal na pag-atake o pagpuna sa pagkatao ng isang tao.\n- Ang halimbawa ay sa halip na sabihing **\"Pangit ang presentation mo,\"** maaaring sabihin kung anong bahagi ang kailangang ayusin at magbigay ng mungkahi kung paano ito mapapabuti.\n\n## Presentasyon ng Produkto o Proposal\n- Ang layunin ay maipaliwanag ang produkto o proposal nang malinaw at kapani-paniwala sa target na awdyens.\n- Dapat taglayin ang malinaw na mensahe, maayos na organisasyon, kumpiyansa, pag-unawa sa awdyens, at teknikal na katumpakan.\n- Ang estruktura ay **Simula** patungo sa **Katawan** patungo sa **Konklusyon**.\n- Ang halimbawa ay sa product presentation, ipakilala muna ang produkto, ipaliwanag ang mga katangian at benepisyo nito, at pagkatapos ay magbigay ng konklusyon o call to action.\n\n## Call to Action\n- Ang kahulugan ng **Call to Action** ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\n- Dapat itong tiyak at angkop sa sitwasyon.\n- Ang halimbawa ay sa isang product presentation, maaaring hikayatin ang awdyens na subukan ang produkto, bumili, o makipag-ugnayan para sa karagdagang impormasyon.\n\n## Paglalapat ng mga Elemento at Salik\n- Sa **Job Interview**, ginagamit ang kalinawan, tiwala sa sarili, at target awdyens sa pagpapakilala ng sarili.\n- Sa **Public Speaking**, mahalaga ang organisasyon, kalinawan, at teknikal na katumpakan.\n- Sa **Negosasyon**, kailangan ang kalinawan, aktibong pakikinig, at pag-unawa sa kabilang panig.\n- Sa **Product Presentation**, pinagsasama ang limang elemento upang maging malinaw at kapani-paniwala ang presentasyon.\n\n## Paglalapat ng Lahat ng Elemento\n- Sa isang propesyonal na sitwasyon, maaaring gamitin nang sabay-sabay ang limang elemento na binubuo ng kalinawan na madaling maintindihan ang mensahe, organisasyon na maayos ang daloy ng impormasyon, at tiwala sa sarili na kumpiyansa sa pagpapahayag.\n- Kasama rin ang target awdyens na angkop sa tagapakinig, at teknikal na katumpakan na tama at maaasahan ang impormasyon.\n- Ang halimbawa ay sa isang proposal presentation, kailangang malinaw ang mensahe, maayos ang pagkakasunod-sunod ng ideya, kumpiyansa ang presenter, angkop sa awdyens, at tama ang mga datos.\n\n## Buod ng Epektibong Pagpapahayag\n- Ang epektibong pagpapahayag sa teknikal-propesyonal na larang ay nakasalalay sa limang pangunahing elemento: Kalinawan, Organisasyon, Tiwala sa Sarili, Target Awdyens, at Teknikal na Katumpakan.\n- Tandaan na ginagamit ang mga ito sa iba\'t ibang sitwasyon tulad ng Elevator Pitch, Job Interview, Public Speaking, Negosasyon, Pakikipag-usap, Feedback, Kritika, Proposal Presentation, at Call to Action.\n- Ang isang mahusay na propesyonal na tagapagsalita ay dapat malinaw, organisado, kumpiyansa, angkop sa awdyens, at tama ang impormasyong ipinapahayag.\n- Ang dulo ng materyal ay naglalaman ng pahayag na **Thank you**.\n\n## Key takeaways\n- Ang epektibong komunikasyon sa teknikal-propesyonal na larang ay nakasalalay sa limang pangunahing elemento: kalinawan, organisasyon, tiwala sa sarili, target awdyens, at teknikal na katumpakan.\n- Ang kaalaman sa iba\'t ibang sitwasyon tulad ng elevator pitch, job interview, negosasyon, at public speaking ay nangangailangan ng angkop na paglalapat ng mga natalakay na elemento.\n- Ang paggamit ng **SBI Framework** ay tumutulong sa pagbibigay ng wastong feedback sa pamamagitan ng pagtukoy sa situation, behavior, at impact.\n- Ang mga konstruktibong kritika at presentasyon ng produkto ay dapat nakatuon sa pagpapabuti ng gawain nang walang personal na pag-atake sa kapwa.', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 14:19:25'),
(9, 3, 'flashcard', 'FRONT: Ano ang kahulugan ng kalinawan bilang elemento ng pagpapahayag?\nBACK: Ang kalinawan ay nangangahulugang ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig.\n\nFRONT: Ano ang kahulugan ng organisasyon bilang elemento ng pagpapahayag?\nBACK: Ang organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\n\nFRONT: Ano ang kahulugan ng tiwala sa sarili sa konteksto ng pagpapahayag?\nBACK: Ang tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\n\nFRONT: Ano ang kahulugan ng target awdyens?\nBACK: Ang target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\n\nFRONT: Ano ang ibig sabihin ng teknikal na katumpakan?\nBACK: Ang teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\n\nFRONT: Ano ang kahulugan ng elevator pitch?\nBACK: Ang elevator pitch ay isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap.\n\nFRONT: Ano-ano ang mahahalagang bahagi ng isang elevator pitch?\nBACK: Hook, Pagpapakilala, Mensahe, at Call to Action.\n\nFRONT: Ano ang kahulugan ng pagsasalitang pampubliko?\nBACK: Ito ay pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\n\nFRONT: Ano ang kahulugan ng negosasyon sa propesyonal na kapaligiran?\nBACK: Ang negosasyon ay proseso ng pakikipag-usap upang makamit ang isang kasunduang kapaki-pakinabang para sa lahat ng partido.\n\nFRONT: Ano ang kahulugan ng epektibong pakikipag-usap sa kliyente at katrabaho?\nBACK: Ito ay maayos at propesyonal na pagpapalitan ng impormasyon sa loob ng workplace.\n\nFRONT: Ano ang kahulugan ng feedback?\nBACK: Ang feedback ay pagbibigay ng komento o obserbasyon upang matulungan ang isang tao na mapabuti ang kaniyang gawain o pagganap.\n\nFRONT: Ano ang ibinibigay ng bawat titik sa SBI Framework?\nBACK: S – Situation (Tukuyin ang eksaktong sitwasyon o okasyon), B – Behavior (Ilarawan ang tiyak na kilos na napansin), at I – Impact (Ipaliwanag ang naging epekto ng kilos sa trabaho o grupo).\n\nFRONT: Ano ang kahulugan ng konstruktibong kritik?\nBACK: Ito ay pagbibigay ng puna na may layuning makatulong sa pagpapabuti ng isang gawain o resulta.\n\nFRONT: Ano ang estruktura ng isang presentasyon ng produkto o proposal?\nBACK: Simula → Katawan → Konklusyon.\n\nFRONT: Ano ang kahulugan ng call to action?\nBACK: Ang call to action ay isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 13:57:37'),
(10, 3, 'quiz', 'Q: Ano ang kahulugan ng kalinawan ayon sa mga elemento ng pagpapahayag?\nA: Ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig.\nB: Ang mensahe ay may mahabang estruktura at teknikal na mga salita.\nC: Ang mensahe ay nakatuon lamang sa mga eksperto at tagapagsalita.\nD: Ang mensahe ay ginagamitan ng malabo o hindi direktang pahayag.\nANSWER: A\n\nQ: Alin sa mga sumusunod ang tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon?\nA: Kalinawan\nB: Organisasyon\nC: Tiwala sa Sarili\nD: Target Awdyens\nANSWER: B\n\nQ: Ano ang kahulugan ng tiwala sa sarili bilang elemento ng pagpapahayag?\nA: Ang kakayahang magsalita nang mabilis nang walang preparasyon.\nB: Ang kakayahang itago ang impormasyon sa awdyens.\nC: Ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nD: Ang kakayahang baguhin ang datos habang nagsasalita.\nANSWER: C\n\nQ: Sino ang tinutukoy ng \"target awdyens\" sa konteksto ng pagpapahayag?\nA: Ang mga taong gumagawa ng business proposal.\nB: Ang mga taong tatanggap, babasa, o makikinig sa mensahe.\nC: Ang mga taong nagbibigay ng konstruktibong kritika.\nD: Ang mga taong sumusuri sa teknikal na katumpakan.\nANSWER: B\n\nQ: Ano ang ibig sabihin ng teknikal na katumpakan?\nA: Ang paggamit ng mahihirap na terminolohiya sa pagpapahayag.\nB: Ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\nC: Ang pagsasalita sa harap ng maraming tao nang may kumpiyansa.\nD: Ang pagsunod sa simula, katawan, at konklusyon ng presentasyon.\nANSWER: B\n\nQ: Ano ang tawag sa isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap?\nA: Job Interview\nB: Elevator Pitch\nC: Call to Action\nD: Konstruktibong Kritika\nANSWER: B\n\nQ: Alin sa mga sumusunod ang hindi kabilang sa mga maaaring banggitin sa pagpapakilala ng sarili sa panayam?\nA: Pangalan\nB: Edukasyon\nC: Presyo ng produkto\nD: Kasanayan\nANSWER: C\n\nQ: Ano ang kahulugan ng Pagsasalitang Pampubliko?\nA: Pagsasalita sa harap ng isang grupo o madla upang magbigay ng impormasyon, ideya, o mensahe.\nB: Pakikipag-usap ng isang negosyo sa supplier tungkol sa presyo.\nC: Pagbibigay ng personal na pag-atake sa pagkatao ng isang tao.\nD: Pagpasa ng report bago mag-3:00 PM.\nANSWER: A\n\nQ: Ano ang proseso ng pakikipag-usap upang makamit ang isang kasunduang kapaki-pakinabang para sa lahat ng partido?\nA: Elevator Pitch\nB: Negosasyon\nC: Call to Action\nD: Feedback\nANSWER: B\n\nQ: Sa SBI Framework para sa wastong feedback, ano ang kinakatawan ng titik \"S\"?\nA: Simula\nB: Sitwasyon (Situation)\nC: Salik\nD: Sarili\nANSWER: B\n\nQ: Ano ang kinakatawan ng titik \"B\" sa SBI Framework?\nA: Bahagi ng presentasyon\nB: Batayan ng datos\nC: Kilos (Behavior)\nD: Benepisyo ng produkto\nANSWER: C\n\nQ: Ano ang dapat iwasan sa pagbibigay ng konstruktibong kritika?\nA: Ang pagbibigay ng mungkahi\nB: Ang personal na pag-atake o pagpuna sa pagkatao ng isang tao\nC: Ang pagtuon sa kilos o resulta\nD: Ang pagiging napapanahon ng puna\nANSWER: B\n\nQ: Ano ang ibig sabihin ng Call to Action?\nA: Isang malinaw na kahilingan o panawagan sa awdyens tungkol sa susunod na hakbang.\nB: Ang pagpapakilala ng produkto sa mga eksperto.\nC: Ang pagbibigay ng marka sa job interview.\nD: Ang pagsusuri sa teknikal na katumpakan ng datos.\nANSWER: A\n\nQ: Alin sa mga sumusunod ang estruktura na binanggit para sa presentasyon ng produkto o proposal?\nA: Hook → Mensahe → Call to Action\nB: Sitwasyon → Kilos → Epekto\nC: Simula → Katawan → Konklusyon\nD: Pangalan → Edukasyon → Karanasan\nANSWER: C\n\nQ: Ilang pangunahing elemento ang pinag-uusapan na pinag-aabutan ng epektibong pagpapahayag sa teknikal-propesyonal na larang?\nA: Tatlo\nB: Apat\nC: Lima\nD: Anim\nANSWER: C', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 13:58:17');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(15, 4, 'explanation', 'Based on the provided source material, here is a clear explanation tailored for a college student regarding effective communication in the technical-professional field (*pagpapahayag sa teknikal-propesyonal na larang*).\n\nThe source material outlines two core components of technical-professional communication: **Limang Elemento ng Pagpapahayag** (Five Elements of Expression) and **Mga Salik sa Pagpapahayag** (Factors or Situations requiring communication). \n\n---\n\n### Part 1: The Five Elements of Expression (*Mga Elemento ng Pagpapahayag*)\n\nTo communicate effectively in a professional setting, you must apply five key elements:\n\n1. **Kalinawan (Clarity)**\n   * **Definition:** Ensuring the message is easily understood by the target reader or listener, avoiding confusion and misinterpretation.\n   * **How to achieve it:** Use simple words, avoid vague or indirect statements, and use concrete examples (e.g., instead of \"Submit it immediately,\" say \"Submit the report before 3:00 PM\").\n\n2. **Organisasyon (Organization)**\n   * **Definition:** A logical, orderly sequence of information that makes the flow of ideas easy to follow.\n   * **How to achieve it:** Arrange ideas properly using a clear beginning (simula), body (katawan), and conclusion (konklusyon).\n\n3. **Tiwala sa Sarili (Self-Confidence)**\n   * **Definition:** The ability to express a message with confidence and authority, making the speaker more credible.\n   * **How to achieve it:** Have sufficient knowledge of the topic, prepare beforehand, and practice.\n\n4. **Target Awdyens (Target Audience)**\n   * **Definition:** Tailoring your communication to the specific people receiving, reading, or listening to the message.\n   * **How to achieve it:** Know your audience and adapt your language, content, and style to fit their needs and level of knowledge (e.g., using simpler terms for students rather than heavy technical jargon meant for experts).\n\n5. **Teknikal na Katumpakan (Technical Accuracy)**\n   * **Definition:** Ensuring that all data, information, and terminology used are correct, reliable, and free of errors to maintain credibility.\n   * **How to achieve it:** Review data and information before use, use correct terminology, and check that details (like prices or quantities in a business proposal) are completely accurate.\n\n---\n\n### Part 2: Contexts and Factors of Professional Communication (*Mga Salik / Sitwasyon*)\n\nThese elements are applied across various professional situations and frameworks:\n\n* **Elevator Pitch:** A short introduction of yourself, a product, service, or idea meant to quickly grab attention. It includes a **Hook**, **Introduction**, **Message**, and **Call to Action**.\n* **Pagpapakilala ng Sarili sa Panayam (Job Interview Self-Introduction):** A professional introduction where an applicant shares relevant name, education, skills, experience, and motivation related to the position.\n* **Pagsasalitang Pampubliko (Public Speaking):** Speaking before a group or audience (such as in speeches, presentations, or formal discussions) using clear messages, organization, confidence, the right audience adaptation, and accurate information.\n* **Negosasyon (Negotiation):** A talk aimed at reaching a mutually beneficial agreement. Key skills include clear expression, active listening, firmness, and understanding the other side\'s needs.\n* **Pakikipag-usap sa Kliyente at Katrabaho (Client and Coworker Communication):** Professional workplace exchange that requires clear messaging, active listening, sensitivity to the listener\'s needs, and polite behavior.\n* **Wastong Feedback Gamit ang SBI Framework (Correct Feedback):** Giving observations to help someone improve. The **SBI Framework** stands for:\n  * **S**ituation (Identify the exact context)\n  * **B**ehavior (Describe the specific action noticed)\n  * **I**mpact (Explain how that action affected the work or group)\n* **Konstruktibong Kritika (Constructive Critique):** Giving feedback meant to improve a task without making personal attacks. It should be specific, timely, focused on actions/results, and accompanied by helpful suggestions.\n* **Presentasyon ng Produkto o Proposal (Product or Proposal Presentation):** Explaining a product or proposal clearly and persuasively by following a Beginning → Body → Conclusion structure.\n* **Call to Action:** A clear request or appeal to the audience regarding the next steps (such as trying a product or buying it).\n\n*(Note: The source text does not contain any additional background facts outside of these definitions, structures, and examples.)*', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 07:20:03'),
(16, 4, 'quiz', 'Q: Ano ang kahulugan ng kalinawan sa mga elemento ng pagpapahayag?\nA: Ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig.\nB: Ang maayos at lohikal na pagkakasunod-sunod ng impormasyon.\nC: Ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\nD: Ang pagtiyak na tama at maaasahan ang impormasyon at datos.\nANSWER: A\n\nQ: Alin sa mga sumusunod ang tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon?\nA: Kalinawan\nB: Organisasyon\nC: Tiwala sa Sarili\nD: Target Awdyens\nANSWER: B\n\nQ: Ano ang tawag sa isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap?\nA: Pagsasalitang Pampubliko\nB: Negosasyon\nC: Elevator Pitch\nD: Konstruktibong Kritik\nANSWER: C\n\nQ: Sa SBI Framework para sa wastong feedback, ano ang kinakatawan ng titik B?\nA: Situation\nB: Behavior\nC: Impact\nD: Brand\nANSWER: B\n\nQ: Ilang pangunahing elemento ang pinagbabatayan ng epektibong pagpapahayag sa teknikal-propesyonal na larang?\nA: Tatlo\nB: Apat\nC: Lima\nD: Anim\nANSWER: C', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 07:20:16'),
(17, 4, 'flashcard', 'FRONT: Ano ang kahulugan ng kalinawan bilang elemento ng pagpapahayag?\nBACK: Ang kalinawan ay nangangahulugang ang mensahe ay madaling maintindihan ng target na mambabasa o tagapakinig.\n\nFRONT: Ano ang kahulugan ng organisasyon sa mga elemento ng pagpapahayag?\nBACK: Ang organisasyon ay tumutukoy sa maayos at lohikal na pagkakasunod-sunod ng impormasyon.\n\nFRONT: Ano ang ibig sabihin ng tiwala sa sarili?\nBACK: Ang tiwala sa sarili ay ang kakayahang maipahayag ang mensahe nang may kumpiyansa at awtoridad.\n\nFRONT: Ano ang kahulugan ng target awdyens?\nBACK: Ang target awdyens ay tumutukoy sa mga taong tatanggap, babasa, o makikinig sa mensahe.\n\nFRONT: Ano ang ibig sabihin ng teknikal na katumpakan?\nBACK: Ang teknikal na katumpakan ay ang pagtiyak na tama at maaasahan ang impormasyon, datos, at terminolohiyang ginagamit.\n\nFRONT: Ano ang kahulugan ng elevator pitch?\nBACK: Ang elevator pitch ay isang maikling pagpapakilala ng sarili, produkto, serbisyo, o ideya na naglalayong makuha agad ang atensyon ng kausap.', '1a6ab6e06deb55c5cce0d1415e89030d64c2d0b6844421157effca20c8983f87', 1, '', '2026-10-17 07:21:01'),
(22, 5, 'quiz', 'Q: Who coined the Culture Industry Theory?\nA: Theodor Adorno and Max Horkheimer\nB: Alice Guillermo\nC: Jollibee founders\nD: Group 5 researchers\nANSWER: A\n\nQ: According to Culture Industry Theory, mass culture is produced like what?\nA: A community tradition\nB: Organic art\nC: Any other factory good\nD: A personal emotion\nANSWER: C\n\nQ: Which concept means that products are dressed up as \"unique\" or \"personal\" even though they are mass-produced from the same mold?\nA: Standardization\nB: Commodification\nC: Cultural identity\nD: Pseudo-Individuality\nANSWER: D\n\nQ: What does the concept of Commodification mean according to the text?\nA: Products follow a repeatable formula\nB: Culture, emotion, and identity are turned into things that can be bought, sold, and marketed for profit\nC: Products are personalized for each buyer\nD: Art rises organically from a community\nANSWER: B\n\nQ: In what year did Jollibee begin as a small ice cream parlor?\nA: 1970\nB: 1978\nC: 1980\nD: 1990\nANSWER: B\n\nQ: Where was Jollibee originally founded as an ice cream parlor?\nA: Cubao\nB: Manila\nC: Cebu\nD: Davao\nANSWER: A\n\nQ: How do Jollibee ads center on \"pagpapahalaga sa pamilya\"?\nA: By focusing on family reunions and reconciliations\nB: By featuring solo diners exclusively\nC: By promoting international travel\nD: By avoiding emotional stories\nANSWER: A\n\nQ: Which menu item features a sweet-style sauce with hotdog bits that mirrors home-cooked Filipino spaghetti?\nA: Yumburger\nB: Champ\nC: Chickenjoy\nD: Jolly Spaghetti\nANSWER: D\n\nQ: What slogan is used to market Chickenjoy, turning a fried-chicken craving into a branded, ownable feeling?\nA: Langhap-sarap\nB: Sarap-linamnam\nC: Pamilyang Pilipino\nD: Kwentong Pinoy\nANSWER: A\n\nQ: What function do Kwentong Jollibee ad campaigns serve?\nA: They function less like commercials and more like short films built to be shared, cried over, and replayed\nB: They serve as instructional cooking guides\nC: They provide daily news updates\nD: They advertise real estate properties\nANSWER: A\n\nQ: What do bright, festive crew uniform colors evoke in Jollibee\'s visual identity?\nA: Professional corporate identity\nB: Fiesta and sunshine, tied to \"Filipino cheerfulness\"\nC: Western fast-food standards\nD: Italian culinary heritage\nANSWER: B\n\nQ: In which book does Alice Guillermo examine how local industries take Filipino values and aesthetics and repackage them into marketable products?\nA: Industry Theory and Mass Culture\nB: Pop Culture in the Philippines: A Critical Reader\nC: The Frankfurt School in Asia\nD: Philippine Fast-Food History\nANSWER: B\n\nQ: What year is cited for Alice Guillermo\'s work in the text?\nA: 2000\nB: 2010\nC: 2014\nD: 2021\nANSWER: C\n\nQ: According to Alice Guillermo\'s critical lens, what does the culture industry do to Filipino identity?\nA: It makes it completely invisible\nB: It destroys it entirely without a trace\nC: It flattens it into whatever sells best\nD: It preserves every traditional nuance accurately\nANSWER: C\n\nQ: Which of the following is noted as a dual outcome of the culture industry according to the final page?\nA: It builds pride and visibility while standardizing taste, feeling, and identity into a sellable formula\nB: It completely eliminates local traditions and replaces them with foreign ones\nC: It stops businesses from making a profit\nD: It ensures art rises organically from communities\nANSWER: A', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '', '2026-10-19 07:02:45'),
(23, 5, 'flashcard', 'FRONT: Who coined the Culture Industry Theory?\nBACK: Theodor Adorno and Max Horkheimer (Frankfurt School)\n\nFRONT: What is Culture Industry Theory?\nBACK: The theory that mass culture (movies, music, food, fashion) is produced like any other factory good: standardized, profit-driven, and designed to be easily consumed.\n\nFRONT: What is the core idea regarding culture in the Culture Industry Theory?\nBACK: Culture becomes a product, meaning becomes a market, and tradition becomes a template.\n\nFRONT: What three concepts are central to keep in mind regarding the culture industry?\nBACK: Standardization, Pseudo-Individuality, and Commodification.\n\nFRONT: What is Standardization in the context of the culture industry?\nBACK: Products follow a repeatable formula; the same taste, look, or plot so audiences always know what they are getting.\n\nFRONT: What is Pseudo-Individuality?\nBACK: Products are dressed up as unique or personal, even though they are mass-produced from the same mold.\n\nFRONT: What is Commodification?\nBACK: Culture, emotion, and identity are turned into things that can be bought, sold, and marketed for profit.\n\nFRONT: When and where did Jollibee begin as a small ice cream parlor?\nBACK: 1978 in Cubao.\n\nFRONT: How does Jollibee commodify the value of pagpapahalaga sa pamilya?\nBACK: Ads center on family reunions and reconciliations, turning a meal into a stand-in for kwentuhan and closeness.\n\nFRONT: Which menu item features a sweet-style sauce with hotdog bits mirroring home-cooked Filipino spaghetti?\nBACK: Jolly Spaghetti.\n\nFRONT: What phrase is used to market Chickenjoy, turning a fried-chicken craving into a branded, ownable feeling?\nBACK: Langhap-sarap.\n\nFRONT: What is the long-running ad series by Jollibee that turns everyday family moments into tearjerker mini-stories?\nBACK: Kwentong Jollibee.\n\nFRONT: How do Jollibee\'s bright, festive crew uniform colors connect to visual identity?\nBACK: They evoke fiesta and sunshine, an aesthetic tied to Filipino cheerfulness.\n\nFRONT: According to Alice Guillermo\'s 2014 critical reader, what happens when culture is sold successfully?\nBACK: Filipino identity may be flattened into whatever sells best.\n\nFRONT: What is Jollibee an example of according to the report\'s conclusion?\nBACK: A textbook example of the culture industry that standardizes Filipino taste, feeling, and identity into a repeatable, sellable formula.', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '', '2026-10-19 07:02:53'),
(24, 5, 'explanation', '## Culture Industry Theory Basics\n- **Culture Industry Theory** was coined by **Theodor Adorno** and **Max Horkheimer** from the **Frankfurt School**.\n- It argues that mass culture like movies, music, food, and fashion is manufactured like a factory good.\n- Culture becomes a product, meaning becomes a market, and tradition becomes a template.\n\n## Three Core Concepts\n- **Standardization** means products follow a repeatable formula so audiences know what they get.\n- **Pseudo-Individuality** dresses up mass-produced items as unique or personal from the same mold.\n- **Commodification** turns culture, emotion, and identity into marketable things for profit.\n\n## Jollibee and Values Commodification\n- Founded as an ice cream parlor in **1978** in **Cubao**, **Jollibee** grew into the Philippines\' biggest fast-food chain.\n- Ads center on **pagpapahalaga sa pamilya**, **bayanihan spirit**, and **malasakit at pakikisama** to build brand loyalty.\n- Service scripts and mascot appearances mimic warmth, hospitality, and community-themed fiesta campaigns.\n\n## Taste, Emotion, and Look\n- Menu items like **Jolly Spaghetti**, **Yumburger / Champ**, and **Chickenjoy** are engineered around a shared sweet, salty, and nostalgic palate.\n- **Kwentong Jollibee**, viral holiday ads, love team tie-ins, and mascot shows commodify emotion as entertainment.\n- Crew uniforms, merchandise lines, seasonal campaigns, and store aesthetics repackage Filipino aesthetics into a lifestyle choice.\n\n## Guillermo\'s Critical Lens\n- Alice **Guillermo** examined in **2014** how local industries repackage Filipino values and aesthetics into consumable products.\n- This creates tension by making identity visible and profitable while flattening it into whatever sells best.\n\n## Key takeaways\n- **Jollibee** is a textbook example of the culture industry standardizing taste and identity into a sellable formula.\n- Food, entertainment, and fashion work together to sell a repeatable brand of **Filipino-ness**.\n- We must stay critical of who profits when culture becomes a product.', '1a3808047ddad9e7d350e8b66c118e215772d0a466f87f61f9e73272f4ca26be', 1, '', '2026-10-19 07:03:03'),
(25, 9, 'explanation', '## Cybersecurity Fundamentals and Goals\n- **Cybersecurity** is the practice of protecting computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption.\n- The three basic goals of cybersecurity are the **CIA Triad**, which consists of **Confidentiality**, **Integrity**, and **Availability**.\n- Confidentiality protects private information, integrity ensures data accuracy, and availability ensures authorized users can access systems when needed.\n\n## Threats and Best Practices\n- Common cybersecurity threats include **phishing**, **malware**, **ransomware**, and **unauthorized access**.\n- Good cybersecurity practices include using strong passwords, enabling **multi-factor authentication**, keeping software updated, and regularly backing up data.\n- Users play an important role because careless actions like sharing passwords can create security risks.\n\n## Key takeaways\n- Cybersecurity protects digital assets from unauthorized access and disruption.\n- The **CIA Triad** defines the core goals of confidentiality, integrity, and availability.\n- Users must practice good security habits to prevent common threats.', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '', '2026-11-30 06:25:53');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(26, 9, 'quiz', 'Q: What is cybersecurity defined as the practice of protecting?\nA: Only physical computer hardware and server rooms\nB: Computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption\nC: Marketing materials and public company financial data\nD: Only home wireless routers and personal smart phones\nANSWER: B\n\nQ: What are the three basic goals of cybersecurity commonly known as?\nA: The CIA Triad\nB: The Security Triangle\nC: The Access Control Matrix\nD: The Data Protection Standard\nANSWER: A\n\nQ: Which of the following components makes up the CIA Triad?\nA: Control, Integrity, and Access\nB: Confidentiality, Integrity, and Availability\nC: Confidentiality, Identification, and Authentication\nD: Consistency, Interoperability, and Availability\nANSWER: B\n\nQ: What does confidentiality mean in the context of cybersecurity?\nA: Ensuring information remains accurate and complete\nB: Ensuring that authorized users can access systems when needed\nC: Protecting information from people who are not authorized to access it\nD: Backing up important data on a regular schedule\nANSWER: C\n\nQ: Which tools can help keep private information confidential?\nA: Hashing and digital signatures\nB: Backups and redundant systems\nC: Passwords and access controls\nD: Phishing and malware\nANSWER: C\n\nQ: What does integrity mean in cybersecurity?\nA: Ensuring that information remains accurate, complete, and has not been changed without authorization\nB: Protecting information from people who are not authorized to access it\nC: Ensuring authorized users can access systems whenever they need them\nD: Preventing denial-of-service attacks\nANSWER: A\n\nQ: Which methods can help verify data integrity?\nA: Passwords and access controls\nB: Hashing and digital signatures\nC: Redundant systems and backups\nD: Fake messages and websites\nANSWER: B\n\nQ: What does availability mean in the context of cybersecurity?\nA: Ensuring that authorized users can access systems and information when they need them\nB: Preventing unauthorized people from reading private messages\nC: Ensuring information is completely hidden from everyone\nD: Making sure software updates are downloaded automatically\nANSWER: A\n\nQ: Which practices can help maintain availability?\nA: Passwords and access controls\nB: Hashing and digital signatures\nC: Phishing and ransomware\nD: Backups, redundant systems, and protection against denial-of-service attacks\nANSWER: D\n\nQ: Which of the following are listed as common cybersecurity threats?\nA: Passwords, backups, and digital signatures\nB: Phishing, malware, ransomware, and unauthorized access\nC: Multi-factor authentication and software updates\nD: Confidentiality, integrity, and availability\nANSWER: B\n\nQ: What do phishing attempts often use to trick users into revealing sensitive information?\nA: Strong passwords and access controls\nB: Fake messages or websites\nC: Digital signatures and hashing\nD: Redundant systems and backups\nANSWER: B\n\nQ: Which of the following is listed as a good cybersecurity practice?\nA: Sharing passwords with coworkers\nB: Opening suspicious links and attachments\nC: Enabling multi-factor authentication\nD: Disabling software updates\nANSWER: C\n\nQ: Besides enabling multi-factor authentication, which action is also a good cybersecurity practice?\nA: Avoiding suspicious links and attachments\nB: Ignoring software update notifications\nC: Using simple and easy-to-remember passwords\nD: Stopping regular data backups\nANSWER: A\n\nQ: According to the lesson, who besides technical staff plays an important role in cybersecurity?\nA: Only system administrators\nB: Users\nC: Software developers exclusively\nD: External hardware manufacturers\nANSWER: B\n\nQ: What can careless actions by users, such as sharing passwords or opening suspicious attachments, create?\nA: Improved system availability\nB: Better data integrity\nC: Security risks\nD: Stronger encryption\nANSWER: C', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '', '2026-11-30 06:25:53'),
(27, 9, 'flashcard', 'FRONT: What is the title of the sample lesson?\nBACK: Introduction to Cybersecurity\n\nFRONT: What is the subject of the sample lesson?\nBACK: Information Technology\n\nFRONT: What chapter does the sample lesson belong to?\nBACK: Chapter 1\n\nFRONT: What is the topic of the sample lesson?\nBACK: Fundamentals of Cybersecurity\n\nFRONT: What is cybersecurity?\nBACK: The practice of protecting computers, networks, applications, and data from unauthorized access, attacks, damage, or disruption.\n\nFRONT: What are the three basic goals of cybersecurity commonly known as?\nBACK: The CIA Triad\n\nFRONT: What are the three components of the CIA Triad?\nBACK: Confidentiality, Integrity, and Availability\n\nFRONT: What does confidentiality mean in cybersecurity?\nBACK: Protecting information from people who are not authorized to access it.\n\nFRONT: What examples are given to help keep private information confidential?\nBACK: Passwords and access controls\n\nFRONT: What does integrity mean in cybersecurity?\nBACK: Ensuring that information remains accurate, complete, and has not been changed without authorization.\n\nFRONT: What tools can help verify data integrity?\nBACK: Hashing and digital signatures\n\nFRONT: What does availability mean in cybersecurity?\nBACK: Ensuring that authorized users can access systems and information when they need them.\n\nFRONT: What methods can help maintain availability?\nBACK: Backups, redundant systems, and protection against denial-of-service attacks\n\nFRONT: What are some common cybersecurity threats listed in the text?\nBACK: Phishing, malware, ransomware, and unauthorized access\n\nFRONT: Why do users play an important role in cybersecurity?\nBACK: Because careless actions, such as sharing passwords or opening suspicious attachments, can create security risks.', '30a12b5456b5ad0d1d9a4ca14a02eb7fc2ef48cbfc8a438bc84dfe1410ceb577', 1, '', '2026-11-30 06:25:53'),
(28, 10, 'explanation', '## Information Islands and Traditional IS\n- Non-ERP systems feature in-house designs that limit outside connectivity and create separate information systems that hinder communication.\n- The **traditional IS model** relies on a closed database architecture where data remains the property of individual applications.\n- This creates numerous independent databases leading to redundancy, anomaly problems, and paper-based processes requiring multiple data entries.\n\n## What is ERP and Reasons for Adoption\n- An **ERP** system integrates all functions across a company into a single computer system serving specific departmental needs.\n- **Enterprise Resource Planning** centralizes and automates key business processes to record day-to-day transactions and improve data accuracy.\n- Major reasons for adoption include integrating financial and order information, standardizing operations, and reducing inventory.\n\n## Characteristics and Advantages\n- **Characteristics of ERP systems** include operating in real time with an integrated common database and a consistent look and feel.\n- Advantages include enhanced business insight, reduced operating costs through best practices, and increased data sharing.\n- Standardized user interfaces improve efficiency, user adoption rates, financial controls, and overall productivity.\n\n## ERP as a BI Source and Comparison\n- **ERP systems** act as major data sources for **Business Intelligence** by supplying operational data for reporting, analysis, and decision-making.\n- The ERP module supplies data like general ledgers and revenues for finance, sales transactions, stock on hand, and supplier costs.\n- While ERP runs and records business operations using current transactional data, **Business Intelligence** analyzes data to support decisions.\n\n## Other Data Sources and Basic Modules\n- Additional data sources include Excel files, relational databases, cloud platforms, online services, and web APIs.\n- The **Human Resource module** manages employee information, performance reviews, attendance, salaries, and training tracking.\n- The **Inventory and Warehouse module** tracks stock, prevents over-stacking, and manages storage, picking, packing, and shipping operations.\n\n## Sales, Procurement, and Finance Modules\n- The **Sales and Distribution module** handles customer management, sales queries, quotations, order fulfillment, and billing.\n- The **Procurement and Purchase module** manages purchase requisitions, automatic indent generation, invoice matching, and contracts.\n- The **Finance and Accounting module** handles general ledger management, money inflows and outflows, expenditures, and tax management.\n\n## CRM, Manufacturing, SCM, and Quality Modules\n- The **Customer Relationship Management module** boosts sales performance by tracking customer communication history, purchases, and marketing campaigns.\n- The **Engineering / Manufacturing / Production module** handles production planning, machine scheduling, and daily production progress.\n- **Supply Chain Management** manages product flow, demand and supply management, and logistics, while the **Quality Management module** ensures regulatory compliance and batch traceability.\n\n## Plant Maintenance and ERP Features\n- The **Plant / Asset Maintenance Module** keeps physical equipment running cost-effectively by planning and recording work within the same system handling purchasing and finance.\n- ERP services streamline workflows, improve customer support, provide **real-time data** for decision-making, and reduce paperwork and manual entry.\n- Implementation approaches include **The Big Bang** for a single cutover date, **Franchising** for linked independent units, and **Slam Dunk** for phased module implementation.\n\n## Vendors, Costs, and Returns\n- Major and other ERP vendors include **Infor**, **Sage Intacct**, **Epicor**, **Odoo Enterprise**, **Acumatica**, and several Philippine companies like **ITG Philippines Inc.** and **Fasttrack Solutions Inc.**\n- Industry-specific systems include **Plex Systems** for manufacturing, **IFS** for aerospace, and **Deltek** for project-based organizations, while Philippine providers include **HashMicro** and **Tech One Global**.\n- Small businesses (**1–50 users**) average **$25,000 – $150,000**, mid-market (**51–500 users**) average **$150,000 – $750,000**, and enterprise (**500+ users**) range from **$1,000,000 – $10,000,000+**.\n- Costs involve software, hardware, licensing, consultants, and training, while returns include **lower operating costs**, reduced personnel needs for **34%** of companies, and better collaboration.', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 08:11:28'),
(29, 10, 'quiz', 'Q: What is a problem associated with non-ERP systems regarding in-house design?\nA: It limits connectivity outside the company\nB: It provides an integrated database across all functions\nC: It completely eliminates redundancy and anomaly problems\nD: It fully supports strategic decision-making\nANSWER: A\n\nQ: In the traditional IS model with closed database architecture, what is data ownership similar to?\nA: The enterprise resource planning approach\nB: The flat-file approach\nC: The centralized business intelligence approach\nD: The real-time reporting approach\nANSWER: B\n\nQ: What is highlighted as the key word for ERP implementation?\nA: Reengineering\nB: Decentralization\nC: Integration\nD: Customization\nANSWER: C\n\nQ: Which of the following is a characteristic of ERP systems?\nA: It relies strictly on periodic batch updates\nB: It uses separate databases for every independent application\nC: It has a consistent look and feel throughout each module\nD: It depends entirely on paper-based data entry\nANSWER: C\n\nQ: What is the main purpose of a Business Intelligence (BI) system compared to an ERP system?\nA: Runs and records daily business operations\nB: Analyzes data to support decisions\nC: Generates paper invoices and purchase orders\nD: Tracks current transactional data exclusively\nANSWER: B\n\nQ: In the inventory and warehouse module, what helps prevent over stacking while providing faster order processing?\nA: Tracking the stock of items\nB: Managing human resource performance reviews\nC: Handling purchase requisition management\nD: Issuing general ledger management\nANSWER: A\n\nQ: Which ERP module is responsible for handling sales queries, quotation drafting, and accepting sales orders?\nA: Human Resource Module (HR)\nB: Finance & Accounting Module\nC: Sales and Distribution Module\nD: Quality Management Module\nANSWER: C\n\nQ: What does the Quality Management Module tie directly into purchasing, production, inventory, and sales?\nA: Employee salaries and travel expenses\nB: Quality data\nC: Customer communication history\nD: General ledger expenditures\nANSWER: B\n\nQ: What is a core purpose of the Plant / Asset Maintenance Module?\nA: Asset and equipment registry\nB: Sales order management\nC: Financial bookkeeping and payroll\nD: Customer support and services\nANSWER: A\n\nQ: Which ERP implementation approach involves installing a single ERP system across the entire organization where all modules, departments, and locations go live on a single cutover date?\nA: Franchising\nB: Slam Dunk\nC: The Big Bang\nD: Phased rollout\nANSWER: C\n\nQ: Which industry-specific ERP system is listed for Aerospace, Defense, and Field Service?\nA: Plex Systems\nB: IFS\nC: Syspro\nD: Deltek\nANSWER: B\n\nQ: What is the average total investment range for a Small Business ERP package with 1 to 50 users?\nA: $10,000 – $50,000\nB: $25,000 – $150,000\nC: $150,000 – $750,000\nD: $1,000,000 – $10,000,000+\nANSWER: B\n\nQ: Which of the following is listed as an ERP provider in the Philippines?\nA: Odoo Enterprise\nB: HashMicro\nC: Infor\nD: Epicor\nANSWER: B\n\nQ: According to the study cited in the material regarding operations expense savings, what percentage of companies stated that their ERP systems significantly reduced their personnel needs?\nA: 25%\nB: 33%\nC: 34%\nD: 50%\nANSWER: C\n\nQ: According to the key takeaways, where does Business Intelligence begin?\nA: With charts, graphs, or dashboards\nB: With understanding the data, where it originates, how it is collected, and what it represents\nC: With the installation of a single ERP system across the entire organization\nD: With software licensing, subscription, and vendor tier selection\nANSWER: B', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 08:11:28'),
(30, 10, 'flashcard', 'FRONT: What are the main problems with non-ERP systems regarding company connectivity?\nBACK: In-house design limits connectivity outside the company, and a tendency toward separate IS\'s within the firm lacks integration, which limits communication within the company.\n\nFRONT: What is the main characteristic of the traditional IS model\'s closed database architecture?\nBACK: It is similar in concept to the flat-file approach where data remains the property of the application, featuring numerous distinct and independent databases that lead to redundancy and anomaly problems.\n\nFRONT: What is the key word for ERP implementation and what does an ERP system attempt to do?\nBACK: \"Integration\" is the key word; an ERP system attempts to integrate all functions across a company to a single computer system that can serve all those functions\' specific needs.\n\nFRONT: What are some major reasons for adopting an ERP system?\nBACK: To integrate financial information, integrate customer order information, standardize and speed up operations processes, reduce inventory, and standardize Human Resources information.\n\nFRONT: What are the core characteristics of ERP systems?\nBACK: It is an integrated system, operates in real time (or next to real time) without relying on periodic updates, uses a common database to support all applications, and has a consistent look and feel throughout each module.\n\nFRONT: What is the main purpose of an ERP versus Business Intelligence (BI)?\nBACK: ERP runs and records business operations (answering what transaction happened), while Business Intelligence analyzes data to support decisions (answering what the transaction data means).\n\nFRONT: What specific functions does the Inventory and Warehouse module manage?\nBACK: It tracks the stock of items, prevents over stacking, enables faster order processing, manages warehouse operations (storage, picking, packing, and shipping), keeps track of item locations, and includes functionalities like inventory control and demand forecasting.\n\nFRONT: What is the core purpose and function of the Quality Management Module?\nBACK: It ensures products, materials, and processes meet defined quality standards and regulatory requirements by tying quality data directly into purchasing, production, inventory, and sales, with core purposes including quality planning, inspections, audits, compliance tracking, and defect management.\n\nFRONT: What is the core purpose of the Plant / Asset Maintenance Module?\nBACK: To keep a company’s physical equipment and facilities running reliably and cost-effectively by planning, scheduling, executing, and recording all maintenance work.\n\nFRONT: What ERP implementation approach involves installing a single ERP system across the entire organization where all modules, departments, and locations go live on a single cutover date?\nBACK: The Big Bang\n\nFRONT: Which industry-specific ERP system is associated with Plex Systems?\nBACK: Manufacturing\n\nFRONT: What is the average total investment range for a mid-market business tier (51–500 users) ERP package?\nBACK: $150,000 – $750,000\n\nFRONT: According to a study mentioned regarding returns on ERP investments, what percentage of companies stated that their ERP systems significantly reduced their personnel needs?\nBACK: 34%\n\nFRONT: What are two ERP providers in the Philippines listed in the source material?\nBACK: HashMicro and Tech One Global (Philippines)\n\nFRONT: What is Enterprise Resource Planning (ERP) defined as in the key takeaways?\nBACK: An integrated information system that enables organizations to manage and coordinate their major business processes through interconnected modules and shared data.', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 08:11:28');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(31, 11, 'explanation', '## ERP Overview and Non-ERP Problems\n- Non-ERP systems use **in-house design** that limits outside connectivity and feature separate **information islands** that lack integration.\n- The **traditional IS model** features a **closed database architecture** with redundant, paper-based data and independent databases.\n- **Enterprise Resource Planning (ERP)** is an integrated software system that centralizes and automates key business processes and records day-to-day transactions.\n\n## ERP Characteristics and BI Sources\n- **ERP systems** operate in real time using a **common database** and a consistent look and feel across modules.\n- They act as a major source of data for **Business Intelligence (BI)** by integrating functional data into a centralized system for reporting and analysis.\n- Other data sources besides ERP include **files**, **relational databases**, **cloud and big data platforms**, **online services**, and **web and API sources**.\n\n## ERP Versus BI and Data Sources\n- **ERP** runs and records daily business operations for users like accountants and sales staff, generating outputs like **invoices** and **purchase orders**.\n- **Business Intelligence** analyzes data to support decisions for managers and analysts, generating outputs like **dashboards** and **KPI reports**.\n- The source material notes that details on the **historical evolution of ERP systems** and **basic modules** are mentioned on later pages.\n\n## Human Resource and Inventory Modules\n- The **Human Resource Module (HR)** handles personnel administration, compensation and benefits, travel expenses, and **employee training tracking**.\n- The **Inventory and Warehouse Module** tracks item stock, prevents over stacking, and manages warehouse operations like **storage, picking, packing, and shipping**.\n- It includes demand forecasting and **operational efficiency** to enhance accuracy and identify trends.\n\n## Sales, Procurement, and Finance Modules\n- The **Sales and Distribution Module** handles customer management, sales orders, **dispatch/shipment**, and billing with proper taxation.\n- The **Procurement and Purchase Module** manages purchase requisitions, automatic indent generation, **invoice matching**, and **Good Receipt Notes (GRNs)**.\n- The **Finance and Accounting Module** manages the **General Ledger (GL)**, tracks capital inflows and outflows, and handles **tax management**.\n\n## CRM, Manufacturing, SCM, and Quality Modules\n- The **Customer Relationship Management (CRM)** module tracks customer communication history, purchases, contracts, and **marketing campaigns**.\n- The **Engineering / Manufacturing / Production Module** covers production planning, machine scheduling, **Bill of Material preparation**, and quality control.\n- **Supply Chain Management (SCM)** manages product flow and supplier collaboration, while the **Quality Management Module** handles inspections, audits, and **batch and lot traceability**.\n\n## Plant Maintenance and ERP Features\n- The **Plant / Asset Maintenance Module** keeps physical equipment running reliably by handling maintenance work within the same system.\n- ERP services streamline **Business Processes**, provide better customer support, and gain **real time data** for decisions.\n- **The Big Bang** installs a single ERP system across the entire organization on a single cutover date.\n\n## ERP Approaches and Vendors\n- **Franchising** installs independent ERP systems in different units linked by common processes like bookkeeping.\n- **Slam Dunk** installs one or several ERP modules for phased implementation of key business processes.\n- Major and other vendors include **Infor**, **Sage Intacct**, **Epicor**, **Odoo Enterprise**, **Acumatica**, and local companies like **ITG Philippines Inc.**\n\n## Industry Systems and Costs\n- **Plex Systems** serves manufacturing, **IFS** serves aerospace and defense, and **HashMicro** is a provider in the Philippines.\n- **Small Business** tiers cost **$25,000 – $150,000**, **Mid-Market** costs **$150,000 – $750,000**, and **Enterprise** costs **$1,000,000 – $10,000,000+**.\n- Costs include **ERP software**, **New Hardware**, **Vendor tier**, and **consultants’ fees**.\n\n## ROI and Key Takeaways\n- Returns include lower operating costs, savings in operations, and better **collaboration** from shared data.\n- **Enterprise Resource Planning (ERP)** is an integrated information system managing major business processes.\n- **Business Intelligence** begins with understanding data origins, collection, and representation.', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 16:38:43'),
(32, 11, 'quiz', 'Q: What problem is associated with the traditional IS model\'s closed database architecture due to numerous distinct and independent databases?\nA: Redundancy and anomaly problems\nB: In-house design limits connectivity outside the company\nC: Strategic decision-making not supported\nD: Long-term maintenance costs high\nANSWER: A\n\nQ: What is noted as the key word for an ERP implementation?\nA: Centralization\nB: Integration\nC: Automation\nD: Standardization\nANSWER: B\n\nQ: Which of the following is a characteristic of ERP systems?\nA: Relies on periodic batch updates\nB: Uses separate databases for each module\nC: Operates in real time (or next to real time)\nD: Maintains a different look and feel for each module\nANSWER: C\n\nQ: What is the main purpose of a Business Intelligence (BI) system according to the ERP versus BI comparison?\nA: Runs and records business operations\nB: Analyzes data to support decisions\nC: Generates day-to-day invoices and payroll records\nD: Focuses mainly on current operational and transactional data\nANSWER: B\n\nQ: In the ERP module data breakdown, which module supplies data regarding stock on hand, reorder points, and warehouse balances?\nA: Finance and accounting\nB: Procurement and purchasing\nC: Inventory management\nD: Sales and Marketing\nANSWER: C\n\nQ: Which HR module feature manages salaries, payment reports, compensation, benefits, and travel expenses?\nA: Personnel Administration\nB: Compensation and Benefits, and Travel Expenses & Reimbursement tracking\nC: Skill matrix and time & attendance tracking\nD: Job descriptions and performance reviews\nANSWER: B\n\nQ: What specific module functionality includes drafting sales invoices with proper taxation?\nA: Procurement and purchase module\nB: Finance & accounting module\nC: Sales and distribution module\nD: Customer Relationship Management (CRM) module\nANSWER: C\n\nQ: What is a core purpose of the Quality Management module?\nA: Demand forecasting and inventory control\nB: General Ledger (GL) management and tax management\nC: Quality Planning, Inspections, and controls, audits, and compliance tracking\nD: Marketing campaigns and customer history tracking\nANSWER: C\n\nQ: What is the core purpose of the Plant / Asset Maintenance module?\nA: Streamlining business processes and workflows\nB: Asset and equipment registry\nC: Providing better customer support\nD: Managing sales order processing\nANSWER: B\n\nQ: Which ERP implementation approach involves installing independent ERP systems in different units that are linked by common processes like bookkeeping?\nA: The Big Bang\nB: Slam Dunk\nC: Franchising\nD: Phased Rollout\nANSWER: C\n\nQ: Which industry-specific ERP system is associated with Plex Systems?\nA: Aerospace\nB: Construction\nC: Manufacturing\nD: Project-based organizations\nANSWER: C\n\nQ: What is the average total investment range for an Enterprise business tier (500+ users)?\nA: $25,000 – $150,000\nB: $150,000 – $750,000\nC: $1,000,000 – $10,000,000+\nD: $10,000,000 – $50,000,000\nANSWER: C\n\nQ: According to a study mentioned in the material, what percentage of companies stated that their ERP systems significantly reduced their personnel needs?\nA: 25%\nB: 33%\nC: 34%\nD: 50%\nANSWER: C\n\nQ: What does Business Intelligence begin with, according to the key takeaways?\nA: Charts, graphs, or dashboards\nB: Understanding the data, where it originates, how it is collected, and what it represents\nC: Advanced financial auditing and automated reporting\nD: Executive decision-making software\nANSWER: B\n\nQ: Which of the following is listed as an ERP vendor?\nA: HashMicro\nB: Infor\nC: Plex Systems\nD: Deltek\nANSWER: B', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 16:38:43'),
(33, 11, 'flashcard', 'FRONT: What problem is associated with the closed database architecture in a traditional IS model?\nBACK: Existence of numerous distinct and independent databases causing redundancy and anomaly problems.\n\nFRONT: What is the key word for ERP implementation?\nBACK: Integration\n\nFRONT: What are the main characteristics of ERP systems?\nBACK: An integrated system, operates in real time (or next to real time) without periodic updates, a common database supporting all applications, and a consistent look and feel throughout each module.\n\nFRONT: What is the main purpose of an ERP system compared to Business Intelligence (BI)?\nBACK: ERP runs and records business operations, whereas BI analyzes data to support decisions.\n\nFRONT: What data does the Inventory Management module supply to BI?\nBACK: Stock on hand, reorder points, inventory movements, and warehouse balances.\n\nFRONT: What are some examples of files listed as other sources of data besides ERP?\nBACK: Excel workbooks (.xlsx, .xlsm), CSV and text files, XML and JSON, PDF (extracts tables), and folders (combine many files at once) or SharePoint folders.\n\nFRONT: What functionalities are included in the Inventory and Warehouse Module?\nBACK: Storage, picking, packing, shipping, inventory control, master units, stock utilization reporting, and demand forecasting.\n\nFRONT: What is the core purpose of the Quality Management module?\nBACK: Quality planning, quality inspections and controls, audits and compliance tracking, supplier quality management, non-conformance and defect management, corrective and preventive action management, and batch and lot traceability.\n\nFRONT: What is the core purpose of the Plant / Asset Maintenance Module?\nBACK: Asset and equipment registry; Preventive and corrective maintenance; Corrective and breakdown maintenance; Predictive and condition-based maintenance; Work order management; Equipment history, Spare parts and materials management; Labor and resource planning; Cost tracking; Compliance and safety.\n\nFRONT: What is the ERP implementation approach known as \"The Big Bang\"?\nBACK: Installing a single ERP system across the entire organization where all modules, all departments, and all locations go live on a single cutover date, and the old systems are retired.\n\nFRONT: Which industry-specific ERP system is associated with Plex Systems?\nBACK: Manufacturing.\n\nFRONT: What are two ERP providers in the Philippines listed in the text?\nBACK: HashMicro and Tech One Global (Philippines).\n\nFRONT: What is the average total investment range for an Enterprise business (500+ users)?\nBACK: $1,000,000 – $10,000,000+.\n\nFRONT: What are two factors that influence the cost of an ERP package?\nBACK: ERP software and New Hardware and infrastructure (Note: Other valid factors include vendor tier, software licensing/subscription, consultants\' and analysts\' fees, time for implementation and heavy customization, integration/data migration, project complexity and scope, on-going maintenance and support, and training and change management).\n\nFRONT: According to the key takeaways, what is Enterprise Resource Planning (ERP)?\nBACK: An integrated information system that enables organizations to manage and coordinate their major business processes through interconnected modules and shared data.', '79ba96c10f5ae64bf4261d1f7794579314440ad86e9082ef096725506f401122', 1, '', '2026-11-30 16:38:43'),
(35, 13, 'quiz', '{\"topic\":\"Photosynthesis\",\"questions\":[{\"question\":\"What is the primary definition of photosynthesis?\",\"options\":{\"A\":\"The process by which plants use sunlight to turn water and carbon dioxide into glucose and oxygen\",\"B\":\"The method plants use to absorb nutrients exclusively from the soil through their roots\",\"C\":\"The chemical reaction where plants break down glucose to release stored energy\",\"D\":\"The way plants release excess water vapor into the atmosphere through their roots\"},\"answer\":\"A\",\"explanation\":\"Photosynthesis is the process by which green plants, algae, and some bacteria use sunlight to turn water and carbon dioxide into glucose and oxygen.\",\"source\":\"document\"},{\"question\":\"Which Greek roots form the word photosynthesis?\",\"options\":{\"A\":\"Photo meaning plant and synthesis meaning growing\",\"B\":\"Photo meaning light and synthesis meaning putting together\",\"C\":\"Photo meaning green and synthesis meaning energy\",\"D\":\"Photo meaning sun and synthesis meaning food\"},\"answer\":\"B\",\"explanation\":\"The word photosynthesis comes from the Greek photo meaning light and synthesis meaning putting together.\",\"source\":\"document\"},{\"question\":\"What is the specific green pigment responsible for absorbing sunlight in plants?\",\"options\":{\"A\":\"Glucose\",\"B\":\"Chloroplast\",\"C\":\"Chlorophyll\",\"D\":\"Stomata\"},\"answer\":\"C\",\"explanation\":\"Chlorophyll is the green pigment that absorbs sunlight during photosynthesis.\",\"source\":\"document\"},{\"question\":\"In which part of a plant cell does photosynthesis take place?\",\"options\":{\"A\":\"Chloroplast\",\"B\":\"Nucleus\",\"C\":\"Root hair\",\"D\":\"Cell wall\"},\"answer\":\"A\",\"explanation\":\"The chloroplast is the specific part of a plant cell where photosynthesis happens.\",\"source\":\"document\"},{\"question\":\"What is the primary function of stomata on plant leaves?\",\"options\":{\"A\":\"To absorb water directly from falling rain\",\"B\":\"To anchor the leaf securely to the stem\",\"C\":\"To let gases in and out of the leaf\",\"D\":\"To store excess glucose for nighttime energy\"},\"answer\":\"C\",\"explanation\":\"Stomata are tiny pores on leaves that let gases in and out.\",\"source\":\"document\"},{\"question\":\"How are organisms that make their own food classified?\",\"options\":{\"A\":\"Consumers\",\"B\":\"Producers\",\"C\":\"Decomposers\",\"D\":\"Carnivores\"},\"answer\":\"B\",\"explanation\":\"A producer is defined as an organism that makes its own food.\",\"source\":\"document\"},{\"question\":\"What are the two outputs of photosynthesis according to the word equation?\",\"options\":{\"A\":\"Carbon dioxide and water\",\"B\":\"Glucose and oxygen\",\"C\":\"Sunlight and chlorophyll\",\"D\":\"Nitrogen and hydrogen\"},\"answer\":\"B\",\"explanation\":\"The word equation shows that glucose and oxygen are produced during photosynthesis.\",\"source\":\"document\"},{\"question\":\"How do plants acquire the water needed for photosynthesis?\",\"options\":{\"A\":\"Stomata absorb moisture directly from the surrounding air\",\"B\":\"Leaves capture dew collected on their surfaces\",\"C\":\"Roots absorb water from the soil and send it up to the leaves\",\"D\":\"Green stems absorb water via specialized surface cells\"},\"answer\":\"C\",\"explanation\":\"Roots absorb water from the soil and send it up to the leaves as the first step of the process.\",\"source\":\"document\"},{\"question\":\"What happens to the rate of photosynthesis when light intensity increases, up to a certain limit?\",\"options\":{\"A\":\"It becomes faster\",\"B\":\"It stops completely\",\"C\":\"It remains entirely unchanged\",\"D\":\"It reverses the reaction direction\"},\"answer\":\"A\",\"explanation\":\"More light intensity usually leads to faster photosynthesis, up to a limit.\",\"source\":\"document\"},{\"question\":\"How does extreme heat affect the process of photosynthesis?\",\"options\":{\"A\":\"It accelerates the enzyme activity to maximum speed\",\"B\":\"It slows the process down because enzymes work best at moderate temperatures\",\"C\":\"It forces the plant to produce extra glucose instantly\",\"D\":\"It causes stomata to open wider to release excess heat\"},\"answer\":\"B\",\"explanation\":\"Enzymes work best at moderate temperatures, and extreme heat slows the process.\",\"source\":\"document\"},{\"question\":\"What is the direct consequence of a water shortage on a plant\'s stomata?\",\"options\":{\"A\":\"Stomata open wider to catch remaining humidity\",\"B\":\"Stomata close, which reduces carbon dioxide intake\",\"C\":\"Stomata multiply rapidly across the leaf surface\",\"D\":\"Stomata begin releasing glucose instead of oxygen\"},\"answer\":\"B\",\"explanation\":\"A water shortage causes stomata to close, which reduces carbon dioxide intake.\",\"source\":\"document\"},{\"question\":\"If a plant is placed in an environment with increased carbon dioxide levels, what is the most likely effect?\",\"options\":{\"A\":\"The rate of photosynthesis can increase\",\"B\":\"Chlorophyll production will permanently halt\",\"C\":\"The plant will stop absorbing water entirely\",\"D\":\"Oxygen release will drop to zero\"},\"answer\":\"A\",\"explanation\":\"More carbon dioxide levels can increase the rate of photosynthesis.\",\"source\":\"document\"},{\"question\":\"A student sets up an experiment to measure gas production in an aquatic plant exposed to bright light. Which gas would you expect the plant to release into the surrounding water?\",\"options\":{\"A\":\"Carbon dioxide\",\"B\":\"Oxygen\",\"C\":\"Nitrogen\",\"D\":\"Hydrogen\"},\"answer\":\"B\",\"explanation\":\"Oxygen is released as a by-product of photosynthesis into the air or surrounding environment.\",\"source\":\"document\"},{\"question\":\"During a drought, a researcher notices that a potted plant\'s rate of photosynthesis drops significantly. Based on the lesson, what is the most direct cause of this reduction?\",\"options\":{\"A\":\"The shortage of water causes stomata to close, limiting carbon dioxide intake\",\"B\":\"The lack of water instantly destroys all chlorophyll molecules in the leaves\",\"C\":\"The roots stop sending sunlight up to the chloroplasts\",\"D\":\"The plant converts all stored glucose back into water\"},\"answer\":\"A\",\"explanation\":\"A water supply shortage causes stomata to close, reducing carbon dioxide intake and thereby slowing photosynthesis.\",\"source\":\"document\"},{\"question\":\"Why is photosynthesis considered foundational to nearly every food chain on Earth?\",\"options\":{\"A\":\"It converts light energy into usable chemical energy in glucose and releases oxygen\",\"B\":\"It directly provides warmth to animals living in cold climates\",\"C\":\"It removes excess oxygen from the atmosphere to stabilize weather\",\"D\":\"It transforms soil minerals directly into animal protein\"},\"answer\":\"A\",\"explanation\":\"Photosynthesis lets plants convert light energy into chemical energy stored in glucose while releasing oxygen, forming the base of nearly every food chain.\",\"source\":\"document\"}]}', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '761a6a3c2052170fb4ec998159e8752784184d7d7b69c08db5e7633885806b0d', '2026-12-06 12:01:29');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(36, 13, 'explanation', '{\"topic\":\"Photosynthesis\",\"overview\":\"Photosynthesis is the essential biological process by which green plants, algae, and certain bacteria convert sunlight, water, and carbon dioxide into glucose and oxygen. This mechanism forms the foundational base of nearly every food chain and supplies the oxygen required by almost all life on Earth.\",\"sections\":[{\"heading\":\"Definition and Importance\",\"content\":\"Derived from Greek roots meaning light and putting together, photosynthesis enables organisms to transform light energy into chemical energy stored in sugar. It sustains global life by generating atmospheric oxygen and supporting virtually all food chains.\",\"source\":\"document\"},{\"heading\":\"Essential Vocabulary\",\"content\":\"Key terms include chlorophyll as the green pigment absorbing sunlight, chloroplasts as the cellular sites of the process, and glucose as the energy sugar. Additional terms feature stomata for gas exchange pores and producers as food-making organisms.\",\"source\":\"document\"},{\"heading\":\"The Process Equation\",\"content\":\"The word equation combines carbon dioxide, water, and light energy to produce glucose and oxygen. The chemical representation balances six molecules of carbon dioxide and six of water with light to yield one glucose molecule and six oxygen molecules.\",\"source\":\"document\"},{\"heading\":\"How the Mechanism Works\",\"content\":\"Roots supply water while stomata absorb carbon dioxide from the surrounding air into the leaves. Chlorophyll within the chloroplasts captures sunlight energy to convert these raw materials into glucose, subsequently releasing oxygen back into the atmosphere.\",\"source\":\"document\"},{\"heading\":\"Environmental Factors\",\"content\":\"The speed of the process is influenced by varying levels of light intensity, carbon dioxide availability, and water supply. Furthermore, moderate temperatures optimize enzyme function, whereas extreme heat inhibits the reaction.\",\"source\":\"document\"}],\"related_background\":[{\"point\":\"Chlorophyll absorbs wavelengths primarily in the blue and red regions of the visible light spectrum while reflecting green light.\",\"source\":\"extended\"},{\"point\":\"The chemical equation for photosynthesis is the reverse of cellular respiration, which breaks down glucose for energy.\",\"source\":\"extended\"}],\"takeaways\":[\"Photosynthesis converts light energy into chemical energy in the form of glucose.\",\"The required inputs are carbon dioxide, water, and sunlight, while the outputs are glucose and oxygen.\",\"Chlorophyll inside the chloroplasts captures the necessary light energy for the reaction.\",\"Stomata regulate the entry of carbon dioxide and the release of oxygen through tiny leaf pores.\"]}', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '1be9876c0e0ace558ce1cd59ed72193124a0a698c3a48c3fdd3cae7be060cdad', '2026-12-06 12:02:08'),
(37, 13, 'quiz', '{\"topic\":\"Photosynthesis\",\"questions\":[{\"question\":\"What is photosynthesis?\",\"options\":{\"A\":\"The process by which plants use sunlight to turn water and carbon dioxide into glucose and oxygen\",\"B\":\"The process by which plants break down sugar to release energy in the dark\",\"C\":\"The method by which roots absorb minerals and nutrients from the soil\",\"D\":\"The way plants release excess water vapor through their stems\"},\"answer\":\"A\",\"explanation\":\"Photosynthesis is the specific process where green plants, algae, and some bacteria use sunlight to convert water and carbon dioxide into glucose and oxygen.\",\"source\":\"document\"},{\"question\":\"Which two terms make up the word photosynthesis based on Greek roots?\",\"options\":{\"A\":\"Photo meaning plant and synthesis meaning growing\",\"B\":\"Photo meaning light and synthesis meaning putting together\",\"C\":\"Photo meaning green and synthesis meaning energy\",\"D\":\"Photo meaning solar and synthesis meaning food\"},\"answer\":\"B\",\"explanation\":\"The word photosynthesis comes from the Greek words photo, meaning light, and synthesis, meaning putting together.\",\"source\":\"document\"},{\"question\":\"Why is photosynthesis important for nearly all life on Earth?\",\"options\":{\"A\":\"It cools the planet by absorbing extra heat from the sun\",\"B\":\"It provides the oxygen we breathe and forms the base of nearly every food chain\",\"C\":\"It prevents soil erosion by anchoring plants firmly in the ground\",\"D\":\"It produces large amounts of fresh water for animals to drink\"},\"answer\":\"B\",\"explanation\":\"Photosynthesis provides the oxygen necessary for breathing and forms the base of nearly every food chain on Earth.\",\"source\":\"document\"},{\"question\":\"What is the role of chlorophyll in plant cells?\",\"options\":{\"A\":\"It acts as a storage vessel for excess glucose produced overnight\",\"B\":\"It is the green pigment that absorbs sunlight\",\"C\":\"It pumps water upward from the roots to the leaves\",\"D\":\"It opens and closes the stomata to regulate gas exchange\"},\"answer\":\"B\",\"explanation\":\"Chlorophyll is the green pigment located in plant cells that is responsible for absorbing sunlight.\",\"source\":\"document\"},{\"question\":\"Where inside a plant cell does photosynthesis take place?\",\"options\":{\"A\":\"In the nucleus\",\"B\":\"In the cell wall\",\"C\":\"In the chloroplast\",\"D\":\"In the vacuole\"},\"answer\":\"C\",\"explanation\":\"Photosynthesis takes place specifically inside the chloroplasts of plant cells.\",\"source\":\"document\"},{\"question\":\"What is glucose in the context of plant biology?\",\"options\":{\"A\":\"A complex starch used for rigid structural support\",\"B\":\"A toxic waste product that the plant must expel quickly\",\"C\":\"A simple sugar that the plant uses for energy\",\"D\":\"A mineral absorbed from the soil by the roots\"},\"answer\":\"C\",\"explanation\":\"Glucose is a simple sugar produced during photosynthesis that the plant uses for energy.\",\"source\":\"document\"},{\"question\":\"What are stomata on plant leaves?\",\"options\":{\"A\":\"Tiny pores that let gases in and out\",\"B\":\"Large veins that transport liquid water\",\"C\":\"Thick outer layers that protect against insects\",\"D\":\"Brightly colored cells that attract pollinators\"},\"answer\":\"A\",\"explanation\":\"Stomata are tiny pores located on leaves that allow gases to enter and exit.\",\"source\":\"document\"},{\"question\":\"How are producers defined in an ecosystem?\",\"options\":{\"A\":\"Organisms that consume other living things for food\",\"B\":\"Organisms that break down dead material and waste\",\"C\":\"Organisms that make their own food\",\"D\":\"Organisms that rely entirely on stored energy\"},\"answer\":\"C\",\"explanation\":\"A producer is an organism that is capable of making its own food.\",\"source\":\"document\"},{\"question\":\"What are the inputs required for photosynthesis according to the word equation?\",\"options\":{\"A\":\"Glucose, oxygen, and light energy\",\"B\":\"Carbon dioxide, water, and light energy\",\"C\":\"Nitrogen, soil minerals, and water\",\"D\":\"Oxygen, chlorophyll, and carbon dioxide\"},\"answer\":\"B\",\"explanation\":\"The word equation shows that carbon dioxide, water, and light energy are the inputs for photosynthesis.\",\"source\":\"document\"},{\"question\":\"What are the outputs of photosynthesis?\",\"options\":{\"A\":\"Carbon dioxide and water\",\"B\":\"Nitrogen and oxygen\",\"C\":\"Glucose and oxygen\",\"D\":\"Starch and chlorophyll\"},\"answer\":\"C\",\"explanation\":\"Photosynthesis produces glucose and oxygen as its outputs.\",\"source\":\"document\"},{\"question\":\"How does water initially reach the leaves for photosynthesis?\",\"options\":{\"A\":\"Rain falls directly onto the leaf surface and is absorbed through the veins\",\"B\":\"Roots absorb water from the soil and send it up to the leaves\",\"C\":\"Stomata pull moisture directly from the surrounding air\",\"D\":\"Chloroplasts generate water internally during daylight hours\"},\"answer\":\"B\",\"explanation\":\"Roots absorb water from the soil and transport it upward to the leaves where photosynthesis occurs.\",\"source\":\"document\"},{\"question\":\"What function do the stomata serve regarding oxygen?\",\"options\":{\"A\":\"They absorb oxygen from the air to fuel the chloroplasts\",\"B\":\"They store excess oxygen inside the roots for winter\",\"C\":\"They release oxygen into the air as a by-product\",\"D\":\"They convert oxygen into carbon dioxide in the dark\"},\"answer\":\"C\",\"explanation\":\"Oxygen produced during photosynthesis is released into the air through the stomata.\",\"source\":\"document\"},{\"question\":\"How does an increase in light intensity typically affect the rate of photosynthesis?\",\"options\":{\"A\":\"It causes photosynthesis to stop completely\",\"B\":\"It usually makes photosynthesis faster, up to a limit\",\"C\":\"It has no effect on the speed of the process\",\"D\":\"It causes the plant to consume its own glucose\"},\"answer\":\"B\",\"explanation\":\"Higher light intensity usually results in a faster rate of photosynthesis, up to a certain limit.\",\"source\":\"document\"},{\"question\":\"What happens to the rate of photosynthesis if a plant experiences a severe water shortage?\",\"options\":{\"A\":\"Stomata close, which reduces carbon dioxide intake and slows the process\",\"B\":\"The plant absorbs more water vapor directly through its petals\",\"C\":\"Chlorophyll multiplies rapidly to compensate for the dryness\",\"D\":\"The plant starts producing excess oxygen instead of glucose\"},\"answer\":\"A\",\"explanation\":\"A water shortage causes the plant\'s stomata to close, which reduces carbon dioxide intake and slows photosynthesis.\",\"source\":\"document\"},{\"question\":\"Why do extreme temperatures slow down photosynthesis?\",\"options\":{\"A\":\"Extreme heat causes chloroplasts to dissolve instantly\",\"B\":\"Enzymes involved in the process work best at moderate temperatures\",\"C\":\"High heat permanently destroys all chlorophyll pigments\",\"D\":\"Hot temperatures freeze the water inside the leaf cells\"},\"answer\":\"B\",\"explanation\":\"Enzymes function best at moderate temperatures, so extreme heat slows down the overall rate of photosynthesis.\",\"source\":\"document\"},{\"question\":\"If a greenhouse grower increases the carbon dioxide level around their crops, what is the likely result?\",\"options\":{\"A\":\"The rate of photosynthesis can increase\",\"B\":\"The plants will stop producing oxygen\",\"C\":\"The chloroplasts will turn blue\",\"D\":\"The roots will stop absorbing water\"},\"answer\":\"A\",\"explanation\":\"Increasing the carbon dioxide level can increase the rate at which photosynthesis occurs.\",\"source\":\"document\"},{\"question\":\"Which energy transformation takes place during photosynthesis?\",\"options\":{\"A\":\"Chemical energy is converted into light energy\",\"B\":\"Light energy is converted into chemical energy stored in glucose\",\"C\":\"Thermal energy is converted into mechanical energy\",\"D\":\"Solar energy is converted directly into kinetic movement\"},\"answer\":\"B\",\"explanation\":\"Photosynthesis allows plants to convert light energy into chemical energy stored in glucose.\",\"source\":\"document\"},{\"question\":\"Which organism group is specifically mentioned as using photosynthesis?\",\"options\":{\"A\":\"Fungi and mushrooms\",\"B\":\"Insects and spiders\",\"C\":\"Green plants, algae, and some bacteria\",\"D\":\"Mammals and birds\"},\"answer\":\"C\",\"explanation\":\"Green plants, algae, and some bacteria are the specific organisms identified as performing photosynthesis.\",\"source\":\"document\"}]}', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '359be6a0a43bbda12b3bf8d7b79d0438417447e77f49d75dd247a3aaf81ac758', '2026-12-06 12:02:08'),
(38, 13, 'flashcard', '{\"topic\":\"Photosynthesis\",\"flashcards\":[{\"front\":\"Photosynthesis\",\"back\":\"The process by which green plants, algae, and some bacteria use sunlight to turn water and carbon dioxide into glucose and oxygen.\",\"source\":\"document\"},{\"front\":\"Chlorophyll\",\"back\":\"The green pigment found in chloroplasts that absorbs sunlight during the photosynthesis process.\",\"source\":\"document\"},{\"front\":\"Chloroplast\",\"back\":\"The specific part of a plant cell where photosynthesis takes place.\",\"source\":\"document\"},{\"front\":\"Glucose\",\"back\":\"A simple sugar produced during photosynthesis that the plant uses for energy.\",\"source\":\"document\"},{\"front\":\"Stomata\",\"back\":\"Tiny pores on plant leaves that let gases in and out during the exchange of carbon dioxide and oxygen.\",\"source\":\"document\"},{\"front\":\"Producer\",\"back\":\"An organism that makes its own food, forming the base of nearly every food chain.\",\"source\":\"document\"},{\"front\":\"Photosynthesis Word Equation\",\"back\":\"Carbon dioxide plus water plus light energy yields glucose plus oxygen.\",\"source\":\"document\"},{\"front\":\"Photosynthesis Chemical Equation\",\"back\":\"6CO2 plus 6H2O plus light yields C6H12O6 plus 6O2.\",\"source\":\"extended\"},{\"front\":\"Water Absorption in Plants\",\"back\":\"Roots absorb water from the soil and send it up to the leaves to be used in photosynthesis.\",\"source\":\"document\"},{\"front\":\"Light Intensity Effect\",\"back\":\"More light usually results in a faster rate of photosynthesis, up to a certain limit.\",\"source\":\"document\"},{\"front\":\"Carbon Dioxide Level Effect\",\"back\":\"An increase in carbon dioxide levels can increase the rate at which photosynthesis occurs.\",\"source\":\"document\"},{\"front\":\"Temperature Effect on Photosynthesis\",\"back\":\"Enzymes work best at moderate temperatures, while extreme heat slows the photosynthetic process.\",\"source\":\"document\"},{\"front\":\"Water Supply Effect\",\"back\":\"A water shortage causes stomata to close, which reduces carbon dioxide intake and slows photosynthesis.\",\"source\":\"document\"}]}', '5e226a1c445e3cbbb66015afc474cb7bbb2ab441281e0c2eb34b5631ace3259f', 1, '0b2e4d1cda51d87c526899c3e6973568a1ab31513890f097d22af779f2721b13', '2026-12-06 12:02:08'),
(39, 15, 'explanation', '{\"topic\":\"Network Security Fundamentals\",\"overview\":\"Network security involves technologies, policies, and practices designed to protect computer networks and information from unauthorized access, misuse, or destruction. Its core framework relies on the CIA Triad: confidentiality, integrity, and availability. Organizations implement various defensive tools, devices, and risk-reduction procedures to defend against common digital threats.\",\"sections\":[{\"heading\":\"Objectives of Network Security\",\"content\":\"The primary goals of network security are confidentiality, integrity, and availability, collectively known as the CIA Triad. Confidentiality ensures that only authorized individuals can view sensitive data, integrity keeps information accurate and unchanged, and availability ensures resources remain accessible to authorized users when needed.\",\"source\":\"document\"},{\"heading\":\"Common Network Security Threats\",\"content\":\"Networks face multiple dangers, including malware designed to disrupt systems, and phishing techniques that use social deception to steal credentials. Additional risks include Denial-of-Service attacks that overwhelm systems with traffic, and Man-in-the-Middle attacks that secretly intercept communications.\",\"source\":\"document\"},{\"heading\":\"Security Devices and Technologies\",\"content\":\"Defensive infrastructure includes firewalls that control network traffic based on rules, and antivirus software that detects and removes malicious programs. Furthermore, Intrusion Detection Systems alert administrators to suspicious activity, while Intrusion Prevention Systems can actively block detected threats.\",\"source\":\"document\"},{\"heading\":\"Network Security Practices\",\"content\":\"Risk reduction strategies involve using strong passwords and multi-factor authentication, keeping software updated, and applying encryption to secure data. Additional safeguards include securing wireless networks, performing regular data backups, and continuously monitoring network traffic for unusual patterns.\",\"source\":\"document\"},{\"heading\":\"Importance of Network Security\",\"content\":\"Effective network security is crucial for safeguarding sensitive data across educational, business, and governmental organizations. Implementing proper security measures prevents financial losses, privacy violations, and operational disruptions.\",\"source\":\"document\"}],\"related_background\":[],\"takeaways\":[\"Network security protects systems and data through confidentiality, integrity, and availability.\",\"Common threats include malware, phishing, Denial-of-Service, and Man-in-the-Middle attacks.\",\"Firewalls, antivirus software, and intrusion systems help detect and block network attacks.\",\"Practicing strong passwords, software updates, encryption, and backups significantly reduces security risks.\"]}', '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, 'd776d2c85a4199955e162bba227c9e19c4e4b688f4b4e8ca0ae2111b1edc1c97', '2026-12-14 18:15:18');
INSERT INTO `study_tools` (`id`, `lesson_id`, `type`, `content`, `source_hash`, `source_version`, `generation_key`, `generated_at`) VALUES
(40, 15, 'quiz', '{\"topic\":\"Network Security Fundamentals\",\"questions\":[{\"question\":\"What is the primary goal of network security?\",\"options\":{\"A\":\"To accelerate data transmission speeds across public networks\",\"B\":\"To protect computer networks from unauthorized access, misuse, modification, and destruction\",\"C\":\"To eliminate the need for software updates on operating systems\",\"D\":\"To reduce the financial cost of purchasing hardware infrastructure\"},\"answer\":\"B\",\"explanation\":\"Network security uses practices, technologies, and policies specifically to protect computer networks from unauthorized access, misuse, modification, and destruction.\",\"source\":\"document\"},{\"question\":\"Which component of the CIA Triad ensures that information is accessible only to authorized individuals?\",\"options\":{\"A\":\"Confidentiality\",\"B\":\"Integrity\",\"C\":\"Availability\",\"D\":\"Authentication\"},\"answer\":\"A\",\"explanation\":\"Confidentiality ensures that information is accessible only to authorized individuals or systems, preventing unauthorized users from viewing sensitive data.\",\"source\":\"document\"},{\"question\":\"What is the main purpose of information integrity in a network environment?\",\"options\":{\"A\":\"Ensuring network resources remain accessible whenever needed\",\"B\":\"Keeping information accurate, complete, and unchanged unless modified by an authorized person\",\"C\":\"Converting readable information into an encoded format\",\"D\":\"Impersonating trusted organizations to test user awareness\"},\"answer\":\"B\",\"explanation\":\"Integrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person.\",\"source\":\"document\"},{\"question\":\"Which malicious software independently replicates and spreads across networks?\",\"options\":{\"A\":\"Virus\",\"B\":\"Worm\",\"C\":\"Spyware\",\"D\":\"Ransomware\"},\"answer\":\"B\",\"explanation\":\"A worm is a type of malware that can independently replicate and spread across networks.\",\"source\":\"document\"},{\"question\":\"What characterizes a phishing attack?\",\"options\":{\"A\":\"Overwhelming a server with excessive traffic requests\",\"B\":\"Encrypting a victim\'s files and demanding payment for recovery\",\"C\":\"Impersonating trusted individuals or organizations to trick users into revealing confidential information\",\"D\":\"Secretly intercepting communication between two parties on public Wi-Fi\"},\"answer\":\"C\",\"explanation\":\"Phishing is a social engineering technique where attackers impersonate trusted entities to trick users into revealing confidential information.\",\"source\":\"document\"},{\"question\":\"How does a Denial-of-Service attack affect a computer system?\",\"options\":{\"A\":\"It steals user login credentials through fake web pages\",\"B\":\"It makes a network service unavailable by overwhelming it with excessive requests\",\"C\":\"It secretly collects information about user activities in the background\",\"D\":\"It attaches itself to legitimate files to spread across systems\"},\"answer\":\"B\",\"explanation\":\"A DoS attack attempts to make a network service or computer system unavailable by overwhelming it with excessive requests or traffic.\",\"source\":\"document\"},{\"question\":\"What is the main functional difference between an Intrusion Detection System and an Intrusion Prevention System?\",\"options\":{\"A\":\"An IDS monitors traffic while an IPS only monitors storage drives\",\"B\":\"An IDS primarily detects and alerts administrators, whereas an IPS can automatically take action to block malicious traffic\",\"C\":\"An IPS only detects threats without blocking them, while an IDS terminates connections\",\"D\":\"An IDS functions as a hardware firewall, whereas an IPS functions as antivirus software\"},\"answer\":\"B\",\"explanation\":\"An IDS primarily detects and alerts about potential threats without necessarily blocking activity, while an IPS can automatically block malicious traffic or terminate connections.\",\"source\":\"document\"},{\"question\":\"What role does a firewall play in network security?\",\"options\":{\"A\":\"It monitors and controls incoming and outgoing network traffic based on predefined security rules\",\"B\":\"It automatically generates decrypted keys for encrypted data packets\",\"C\":\"It replaces the need for user passwords and multi-factor authentication\",\"D\":\"It permanently removes spyware from operating system files\"},\"answer\":\"A\",\"explanation\":\"A firewall is a security system that monitors and controls incoming and outgoing network traffic based on predefined security rules.\",\"source\":\"document\"},{\"question\":\"Why are regular software updates important for maintaining network security?\",\"options\":{\"A\":\"They increase the maximum bandwidth capacity of wireless routers\",\"B\":\"They address known vulnerabilities in operating systems and applications\",\"C\":\"They prevent users from using weak passwords on corporate accounts\",\"D\":\"They eliminate the need to perform regular data backups\"},\"answer\":\"B\",\"explanation\":\"Operating systems, applications, and network devices should receive security updates to address known vulnerabilities.\",\"source\":\"document\"},{\"question\":\"A university wants to ensure that only authorized personnel can view student records. Which network security objective is being prioritized?\",\"options\":{\"A\":\"Confidentiality\",\"B\":\"Integrity\",\"C\":\"Availability\",\"D\":\"Redundancy\"},\"answer\":\"A\",\"explanation\":\"Confidentiality ensures that information is accessible only to authorized individuals, such as personnel viewing student records using passwords and access permissions.\",\"source\":\"document\"},{\"question\":\"An online learning platform must remain accessible to students during scheduled examinations. Which security objective does this scenario illustrate?\",\"options\":{\"A\":\"Confidentiality\",\"B\":\"Integrity\",\"C\":\"Availability\",\"D\":\"Encryption\"},\"answer\":\"C\",\"explanation\":\"Availability ensures that network resources and information remain accessible to authorized users whenever needed, such as during classes and exams.\",\"source\":\"document\"},{\"question\":\"A banking system protects transaction records from unauthorized modification to maintain accurate account balances. Which security objective is demonstrated here?\",\"options\":{\"A\":\"Confidentiality\",\"B\":\"Integrity\",\"C\":\"Availability\",\"D\":\"Phishing prevention\"},\"answer\":\"B\",\"explanation\":\"Integrity ensures that information remains accurate, complete, and unchanged unless modified by an authorized person.\",\"source\":\"document\"},{\"question\":\"An attacker uses an unsecured public Wi-Fi connection to secretly intercept information exchanged between a user and a website. What type of attack is taking place?\",\"options\":{\"A\":\"Man-in-the-Middle attack\",\"B\":\"Distributed Denial-of-Service attack\",\"C\":\"Ransomware infection\",\"D\":\"Phishing campaign\"},\"answer\":\"A\",\"explanation\":\"A Man-in-the-Middle attack occurs when an attacker secretly intercepts or potentially modifies communication between two parties, such as on unsecured public Wi-Fi.\",\"source\":\"document\"},{\"question\":\"What is the function of encryption in network security practices?\",\"options\":{\"A\":\"It automatically blocks incoming traffic from unauthorized IP addresses\",\"B\":\"It converts readable information into an encoded format that only authorized parties can understand\",\"C\":\"It replicates legitimate files to test network bandwidth limits\",\"D\":\"It deletes malicious software attachments from infected email messages\"},\"answer\":\"B\",\"explanation\":\"Encryption converts readable information into an encoded format that can only be understood by authorized parties with the appropriate decryption key.\",\"source\":\"document\"},{\"question\":\"An organization experiences a ransomware attack that encrypts its critical files and demands payment. Which practice would best help the organization recover its files without paying the ransom?\",\"options\":{\"A\":\"Performing regular backups\",\"B\":\"Installing an Intrusion Detection System\",\"C\":\"Connecting to an unsecured public Wi-Fi\",\"D\":\"Disabling multi-factor authentication\"},\"answer\":\"A\",\"explanation\":\"Backups help restore important information when files are lost, damaged, or encrypted by ransomware.\",\"source\":\"document\"}]}', '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '4872367d554535bad51018c8693fd0f9826ade2f5342e7f5307d1058c77ad676', '2026-12-14 18:15:18'),
(41, 15, 'flashcard', '{\"topic\":\"Network Security Fundamentals\",\"flashcards\":[{\"front\":\"Network Security\",\"back\":\"Network security refers to the practices, technologies, and policies used to protect computer networks from unauthorized access, misuse, modification, and destruction. It aims to maintain the confidentiality, integrity, and availability of information transmitted across a network.\",\"source\":\"document\"},{\"front\":\"CIA Triad\",\"back\":\"The CIA Triad consists of three major objectives of network security: Confidentiality, Integrity, and Availability. Confidentiality ensures information is accessible only to authorized individuals, integrity ensures data remains accurate and unchanged, and availability ensures resources remain accessible to authorized users.\",\"source\":\"document\"},{\"front\":\"Malware\",\"back\":\"Malware is malicious software designed to damage, disrupt, or gain unauthorized access to computer systems. Common types include viruses, worms, ransomware, and spyware.\",\"source\":\"document\"},{\"front\":\"Phishing\",\"back\":\"Phishing is a social engineering technique where attackers impersonate trusted individuals or organizations to trick users into revealing confidential information. It often involves fake login pages designed to capture user credentials.\",\"source\":\"document\"},{\"front\":\"Denial-of-Service Attack\",\"back\":\"A Denial-of-Service attack attempts to make a network service or computer system unavailable by overwhelming it with excessive requests or traffic. A Distributed Denial-of-Service attack uses multiple compromised devices to send traffic simultaneously.\",\"source\":\"document\"},{\"front\":\"Man-in-the-Middle Attack\",\"back\":\"A Man-in-the-Middle attack occurs when an attacker secretly intercepts or potentially modifies communication between two parties. An example includes exploiting unsecured public Wi-Fi connections.\",\"source\":\"document\"},{\"front\":\"Firewall\",\"back\":\"A firewall is a security system that monitors and controls incoming and outgoing network traffic based on predefined security rules. It blocks unauthorized connections while allowing legitimate communication and can be implemented as hardware, software, or a cloud service.\",\"source\":\"document\"},{\"front\":\"Intrusion Detection and Prevention Systems\",\"back\":\"An Intrusion Detection System monitors network activities to identify and alert administrators about suspicious behavior or potential violations without necessarily blocking them. Conversely, an Intrusion Prevention System can automatically take action to block malicious traffic or terminate suspicious connections.\",\"source\":\"document\"}]}', '6934f6b9f6a5ae1368db8561950df8b4a6ff09b261bc3b5963af1e9598417baa', 1, '04ceb73fb710b6ad40d8af2e084bb432c7aa778fef0ec7e949b0379c713298d1', '2026-12-14 18:15:18'),
(42, 16, 'explanation', '{\"topic\":\"Linear Equations in One Variable\",\"overview\":\"A linear equation in one variable contains an unknown value with a highest exponent of 1 and an equal sign. The goal of solving these equations is to find the value of the unknown variable that makes the statement true.\",\"sections\":[{\"heading\":\"Introduction\",\"content\":\"A linear equation in one variable contains an unknown value represented by a letter and features a highest exponent of 1.\",\"source\":\"document\"},{\"heading\":\"Basic Properties of Equality\",\"content\":\"Performing the same addition, subtraction, multiplication, or division operation on both sides maintains the equality of the equation.\",\"source\":\"document\"},{\"heading\":\"Steps in Solving Linear Equations\",\"content\":\"Equations are solved by simplifying, moving variables and constants to opposite sides, isolating the variable, and checking the answer.\",\"source\":\"document\"}],\"related_background\":[],\"takeaways\":[\"The highest exponent of the variable in a linear equation is 1.\",\"The same operation must be performed on both sides to maintain equality.\",\"Solutions can be verified by substituting the value back into the original equation.\",\"Linear equations are applied in shopping, budgeting, transportation, education, and business.\"]}', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, 'd776d2c85a4199955e162bba227c9e19c4e4b688f4b4e8ca0ae2111b1edc1c97', '2026-12-15 18:33:28'),
(43, 16, 'quiz', '{\"topic\":\"Linear Equations in One Variable\",\"questions\":[{\"question\":\"What is the highest exponent of the variable in a linear equation?\",\"options\":{\"A\":\"0\",\"B\":\"1\",\"C\":\"2\",\"D\":\"3\"},\"answer\":\"B\",\"explanation\":\"The highest exponent of the variable in a linear equation is 1.\",\"source\":\"document\"},{\"question\":\"What is the goal of solving a linear equation?\",\"options\":{\"A\":\"To find the value of the unknown variable that makes the equation true\",\"B\":\"To eliminate the equal sign\",\"C\":\"To find the highest exponent\",\"D\":\"To create a variable on both sides\"},\"answer\":\"A\",\"explanation\":\"The goal of solving a linear equation is to find the value of the unknown variable that makes the equation true.\",\"source\":\"document\"},{\"question\":\"Which property states that adding the same number to both sides of an equation does not change its equality?\",\"options\":{\"A\":\"Subtraction Property\",\"B\":\"Multiplication Property\",\"C\":\"Addition Property\",\"D\":\"Division Property\"},\"answer\":\"C\",\"explanation\":\"Adding the same number to both sides of an equation is the addition property.\",\"source\":\"document\"},{\"question\":\"Solve for x: x - 4 = 10\",\"options\":{\"A\":\"x = 6\",\"B\":\"x = 10\",\"C\":\"x = 14\",\"D\":\"x = 40\"},\"answer\":\"C\",\"explanation\":\"Adding 4 to both sides yields x = 14.\",\"source\":\"document\"},{\"question\":\"Solve for x: x + 7 = 15\",\"options\":{\"A\":\"x = 8\",\"B\":\"x = 22\",\"C\":\"x = 7\",\"D\":\"x = 15\"},\"answer\":\"A\",\"explanation\":\"Subtracting 7 from both sides gives x = 8.\",\"source\":\"document\"},{\"question\":\"Solve for x: x / 3 = 6\",\"options\":{\"A\":\"x = 2\",\"B\":\"x = 9\",\"C\":\"x = 18\",\"D\":\"x = 36\"},\"answer\":\"C\",\"explanation\":\"Multiplying both sides by 3 yields x = 18.\",\"source\":\"document\"},{\"question\":\"Solve for x: 4x = 20\",\"options\":{\"A\":\"x = 4\",\"B\":\"x = 5\",\"C\":\"x = 16\",\"D\":\"x = 80\"},\"answer\":\"B\",\"explanation\":\"Dividing both sides by 4 gives x = 5.\",\"source\":\"document\"},{\"question\":\"What is the first step in solving a linear equation if necessary?\",\"options\":{\"A\":\"Check the answer\",\"B\":\"Simplify both sides by combining like terms\",\"C\":\"Multiply by the highest exponent\",\"D\":\"Isolate the variable immediately\"},\"answer\":\"B\",\"explanation\":\"Step 1 in solving linear equations is to simplify both sides by combining like terms.\",\"source\":\"document\"},{\"question\":\"Solve: 2x + 5 = 17\",\"options\":{\"A\":\"x = 6\",\"B\":\"x = 11\",\"C\":\"x = 12\",\"D\":\"x = 22\"},\"answer\":\"A\",\"explanation\":\"Subtracting 5 gives 2x = 12, and dividing by 2 gives x = 6.\",\"source\":\"document\"},{\"question\":\"Solve: 5x + 3 = 2x + 15\",\"options\":{\"A\":\"x = 3\",\"B\":\"x = 4\",\"C\":\"x = 6\",\"D\":\"x = 12\"},\"answer\":\"B\",\"explanation\":\"Subtracting 2x and 3 yields 3x = 12, so x = 4.\",\"source\":\"document\"},{\"question\":\"Solve: 3(x + 2) = 18\",\"options\":{\"A\":\"x = 2\",\"B\":\"x = 4\",\"C\":\"x = 6\",\"D\":\"x = 8\"},\"answer\":\"B\",\"explanation\":\"Distributing gives 3x + 6 = 18, 3x = 12, so x = 4.\",\"source\":\"document\"},{\"question\":\"How can a solution to a linear equation be verified?\",\"options\":{\"A\":\"By substituting the value into the original equation\",\"B\":\"By graphing the equation on a coordinate plane\",\"C\":\"By multiplying both sides by zero\",\"D\":\"By ignoring the constant terms\"},\"answer\":\"A\",\"explanation\":\"A solution can be verified by substituting the value of the variable into the original equation.\",\"source\":\"document\"},{\"question\":\"Which of the following is a real-life application of linear equations mentioned in the lesson?\",\"options\":{\"A\":\"Photosynthesis\",\"B\":\"Shopping\",\"C\":\"Chemical bonding\",\"D\":\"Plate tectonics\"},\"answer\":\"B\",\"explanation\":\"Shopping is listed as a real-life application of linear equations.\",\"source\":\"document\"},{\"question\":\"A student buys 3 identical notebooks for ₱90. How much does each notebook cost?\",\"options\":{\"A\":\"₱15\",\"B\":\"₱30\",\"C\":\"₱45\",\"D\":\"₱90\"},\"answer\":\"B\",\"explanation\":\"Dividing ₱90 by 3 gives ₱30.\",\"source\":\"document\"},{\"question\":\"What type of number must the divisor be when using the Division Property of Equality?\",\"options\":{\"A\":\"A negative number\",\"B\":\"A nonzero number\",\"C\":\"A fraction\",\"D\":\"An even number\"},\"answer\":\"B\",\"explanation\":\"The division property requires dividing both sides by the same nonzero number.\",\"source\":\"document\"}]}', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '4872367d554535bad51018c8693fd0f9826ade2f5342e7f5307d1058c77ad676', '2026-12-15 18:33:28'),
(44, 16, 'flashcard', '{\"topic\":\"Linear Equations in One Variable\",\"flashcards\":[{\"front\":\"Linear Equation\",\"back\":\"A mathematical statement containing an unknown value represented by a letter, an equal sign, and a highest variable exponent of 1.\",\"source\":\"document\"},{\"front\":\"Addition Property\",\"back\":\"Adding the same number to both sides of an equation does not change its equality.\",\"source\":\"document\"},{\"front\":\"Subtraction Property\",\"back\":\"Subtracting the same number from both sides of an equation maintains its equality.\",\"source\":\"document\"},{\"front\":\"Multiplication Property\",\"back\":\"Multiplying both sides of an equation by the same number maintains its equality.\",\"source\":\"document\"},{\"front\":\"Division Property\",\"back\":\"Dividing both sides of an equation by the same nonzero number maintains its equality.\",\"source\":\"document\"},{\"front\":\"Checking the Solution\",\"back\":\"The process of verifying a solution by substituting the variable value back into the original equation.\",\"source\":\"document\"}]}', 'bb89809828a510548cf08a86abae466f0d35dcc561508e27de5fde12387626f9', 1, '04ceb73fb710b6ad40d8af2e084bb432c7aa778fef0ec7e949b0379c713298d1', '2026-12-15 18:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `study_tool_reports`
--

CREATE TABLE `study_tool_reports` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `tool_type` enum('quiz','flashcard') NOT NULL,
  `item_index` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_tool_reports`
--

INSERT INTO `study_tool_reports` (`id`, `user_id`, `lesson_id`, `tool_type`, `item_index`, `created_at`) VALUES
(1, 7, 13, 'flashcard', 13, '2026-12-06 12:04:19'),
(2, 7, 13, 'flashcard', 2, '2026-12-15 16:40:33');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `subject_code` varchar(50) DEFAULT '',
  `color` varchar(7) DEFAULT '#5B5FDE',
  `icon` varchar(10) DEFAULT '?',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `user_id`, `subject_name`, `subject_code`, `color`, `icon`, `created_at`) VALUES
(1, 1, 'ETHICS', '', '#5B5FDE', '📘', '2026-10-12 04:13:20'),
(3, 3, 'FIl', '', '#5B5FDE', '📘', '2026-10-17 07:18:57'),
(4, 1, 'New Math', '', '#5B5FDE', '📘', '2026-10-17 16:40:41'),
(5, 5, 'English', '', '#34D399', '📘', '2026-11-04 07:26:49'),
(6, 6, 'Quality Implementation', '101', '#60A5FA', '📊', '2026-11-22 14:16:51'),
(9, 7, 'SDDSS', '', '#60A5FA', '📘', '2026-11-30 05:52:13'),
(10, 7, 'ERP', '', '#FB923C', '📘', '2026-11-30 08:09:46'),
(12, 8, 'sddsdsd', '', '#60A5FA', '📘', '2026-11-30 16:36:20'),
(13, 7, 'PHOTHOSYSNTEHIS', '', '#60A5FA', '📘', '2026-12-06 11:08:34'),
(21, 7, 'Networking', '', '#60A5FA', '📘', '2026-12-14 17:48:21'),
(22, 7, 'Math', '', '#A78BFA', '📐', '2026-12-15 18:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `temporary_password_hash` char(64) DEFAULT NULL,
  `temporary_password_expires_at` datetime DEFAULT NULL,
  `university` varchar(150) DEFAULT '',
  `major` varchar(150) DEFAULT '',
  `course` varchar(80) NOT NULL DEFAULT 'Other',
  `course_other` varchar(150) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `notif_reviews` tinyint(1) DEFAULT 1,
  `notif_quizzes` tinyint(1) DEFAULT 0,
  `unsubscribe_token` char(64) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `nickname` varchar(50) DEFAULT NULL,
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `profile_completed` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `must_change_password`, `temporary_password_hash`, `temporary_password_expires_at`, `university`, `major`, `course`, `course_other`, `role`, `notif_reviews`, `notif_quizzes`, `unsubscribe_token`, `is_active`, `last_login_at`, `created_at`, `nickname`, `age`, `profile_completed`) VALUES
(1, 'Justin', 'Jusmarrodrigo@gmail.com', '$2y$10$AkcSzgEmGQPCa7.Mqh0ydu.NTm9AqDPcjxqQs7bYqqZKTVveU3cfi', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 1, 'd2e7bb7a630d45dbb069a60f09e0230fe4cac350da2729bf9605e48dd7a4b423', 1, '2026-11-06 13:24:22', '2026-10-12 04:11:44', NULL, NULL, 1),
(3, 'Maryrose', 'maryrosecorino@gmail.com', '$2y$10$Nnd3038E70ssDe6FCftNoevXAAoE6K7QdNj7TMjMxMKvUmjuWLEXG', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, 'e03822468314aa0e8afdb0095e16be66d3b8b537cec35daf6396e6555c73eccc', 1, NULL, '2026-10-17 07:15:25', NULL, NULL, 1),
(4, 'Administrator', 'studimatecaps@gmail.com', '$2y$10$UUbQvfU1TqMQeEsmgM/huu3UtvVGs3idM.oXzwWVqvDNBuwsziMRK', 0, NULL, NULL, '', '', 'Other', NULL, 'admin', 1, 0, NULL, 1, '2026-12-16 03:35:08', '2026-10-18 16:25:15', NULL, NULL, 1),
(5, 'Renz', 'renzrenanlloyd@gmail.com', '$2y$12$gQggq4.3sBggS6Ymntgsku8lSMBl/Cl3EebbSVwrRYzchnEjNQZdW', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-11-04 01:41:35', '2026-11-03 17:41:17', NULL, NULL, 1),
(6, 'Ian Vincent Delos Reyes', 'vincentdelosreyes0912@gmail.com', '$2y$12$7hXqkyuq.dvE075eiTed1OxqZBmoeMu1kTm0VWCb9xpZqg/wMUocu', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-11-22 22:35:49', '2026-11-22 14:15:23', NULL, NULL, 1),
(7, 'vincent pablo', 'vincentpablo436@gmail.com', '$2y$10$OHCCnuw.M2iwABDLMrvAxOa/BH2oH5KBH9vJRM1ZRaXcFHZ/2s366', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 1, '9198ccf99d510ac04ad30f2095ef803f9064f04e3ad098b68cca85d8a91a226c', 1, '2026-12-20 12:48:49', '2026-11-30 04:43:57', NULL, NULL, 1),
(8, 'vincent pablo 2', 'delosreyesianvincent_bsit@plmun.ph', '$2y$10$Gv1Q62san7j1novc1GdBY.OOpbW6H4YLS8.eE0cAmSbLP1epH485a', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-12-01 00:32:00', '2026-11-30 16:31:48', NULL, NULL, 1),
(9, 'sample', 'vincentpablo223@gmail.com', '$2y$10$Y6dRpznRVZ6OXMRh1ndmcuFkMpkXVuP/YaDOsuaALNraDe5IGk/Qy', 0, NULL, NULL, 'PLMun', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-12-02 16:21:18', '2026-12-02 08:20:56', 'vincent', 22, 1),
(10, 'nuna', 'vindelosreyes47@yahoo.com', '$2y$10$gFM3xgWXRjiOyAq87MYFRuNCF90piFakfKARxFpYnWfDZ0J0gc4Ou', 0, NULL, NULL, 'PLMun', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-12-02 16:34:20', '2026-12-02 08:34:08', 'nana', 45, 1),
(11, 'sample', 'eviedelosreyes01@gmail.com', '$2y$12$/yj1P1K5QUoD1Kl3YjqyuONrBZdhgQA6WI7RCE8YorKSf7cF9/y1a', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, NULL, 1, NULL, '2026-12-03 00:36:40', NULL, NULL, 0),
(12, 'sample', 'ianvincentdelosreyes12@gmail.com', '$2y$12$qMD3gQ65c14FGAJQ1yfHgOtCp9SSWt4twqMNj2YZkYkTHtU8.kztm', 0, NULL, NULL, '', '', 'Other', NULL, 'student', 1, 0, NULL, 1, '2026-12-03 08:39:47', '2026-12-03 00:39:24', NULL, NULL, 0),
(13, 'Renz', 'arcillarenzrenanlloyd_bist@plmun.edu.ph', '$2y$12$FfH3X8QRYiDNEb8yEGBO2ueD2HhT16p6BWZanRG.cEYUS3NSR5adq', 0, NULL, NULL, 'PLMUN', '', 'Criminology', NULL, 'student', 1, 0, NULL, 1, '2026-12-16 15:53:53', '2026-12-16 07:49:51', 'renz', 22, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_activity_days`
--

CREATE TABLE `user_activity_days` (
  `user_id` int(11) NOT NULL,
  `activity_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_activity_days`
--

INSERT INTO `user_activity_days` (`user_id`, `activity_date`) VALUES
(1, '2026-11-06'),
(4, '2026-12-02'),
(5, '2026-11-04'),
(6, '2026-11-22'),
(7, '2026-12-02'),
(7, '2026-12-03'),
(7, '2026-12-06'),
(8, '2026-12-01'),
(9, '2026-12-02'),
(10, '2026-12-02'),
(12, '2026-12-03'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(4, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-06'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-14'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-15'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16');
INSERT INTO `user_activity_days` (`user_id`, `activity_date`) VALUES
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(7, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(4, '2026-12-16'),
(7, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(13, '2026-12-16'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-17'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-18'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-19'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20'),
(7, '2026-12-20');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity_history`
--

CREATE TABLE `user_activity_history` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(48) NOT NULL,
  `entity_type` varchar(32) NOT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `summary` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_kind` (`kind`,`created_at`),
  ADD KEY `idx_activity_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `combined_study_tools`
--
ALTER TABLE `combined_study_tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_combined_tool` (`user_id`,`cache_key`,`type`);

--
-- Indexes for table `content_embedding_cache`
--
ALTER TABLE `content_embedding_cache`
  ADD PRIMARY KEY (`source_hash`,`model`);

--
-- Indexes for table `content_reuse_log`
--
ALTER TABLE `content_reuse_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reuse_event_date` (`event`,`created_at`),
  ADD KEY `idx_reuse_topic_event` (`topic_group_id`,`event`),
  ADD KEY `idx_reuse_filters` (`tool_type`,`match_type`,`created_at`),
  ADD KEY `idx_reuse_user_date` (`reusing_user_id`,`created_at`);

--
-- Indexes for table `content_reuse_sources`
--
ALTER TABLE `content_reuse_sources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reuse_source_log` (`reuse_log_id`),
  ADD KEY `idx_reuse_source_topic_status` (`topic_group_id`,`source_status`);

--
-- Indexes for table `content_topic_groups`
--
ALTER TABLE `content_topic_groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_content_topic_original_user` (`original_user_id`);

--
-- Indexes for table `course_material_cache`
--
ALTER TABLE `course_material_cache`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_course_material_cache` (`course_id`,`content_key`),
  ADD UNIQUE KEY `unique_program_material_cache` (`program_key`,`content_key`),
  ADD KEY `idx_course_material_cache_lru` (`course_id`,`updated_at`,`id`),
  ADD KEY `idx_course_material_cache_expiry` (`expires_at`),
  ADD KEY `fk_course_material_cache_topic` (`topic_id`),
  ADD KEY `idx_program_material_cache_lru` (`program_key`,`updated_at`,`id`);

--
-- Indexes for table `course_material_index`
--
ALTER TABLE `course_material_index`
  ADD PRIMARY KEY (`course_id`,`content_key`),
  ADD UNIQUE KEY `unique_program_material_content` (`program_key`,`content_key`),
  ADD KEY `idx_course_topic_type_key` (`course_id`,`topic_id`,`material_type`,`content_key`),
  ADD KEY `idx_course_topic_type_version` (`course_id`,`topic_id`,`material_type`,`source_hash`,`source_version`,`variant_key`),
  ADD KEY `idx_course_material_ref` (`storage_table`,`material_id`),
  ADD KEY `fk_course_material_topic` (`topic_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_user_content` (`user_id`,`extracted_content_hash`),
  ADD KEY `fk_documents_subject` (`subject_id`),
  ADD KEY `fk_documents_lesson` (`lesson_id`);

--
-- Indexes for table `document_chunks`
--
ALTER TABLE `document_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_document_chunk` (`document_id`,`chunk_index`),
  ADD KEY `document_knowledge_chunk` (`knowledge_chunk_id`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_evaluation_user` (`user_id`);

--
-- Indexes for table `evaluation_scores`
--
ALTER TABLE `evaluation_scores`
  ADD PRIMARY KEY (`evaluation_id`,`item_key`),
  ADD KEY `fk_evaluation_scores_evaluation` (`evaluation_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `knowledge_chunks`
--
ALTER TABLE `knowledge_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_knowledge_chunk` (`user_id`,`content_hash`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lesson_topic_group` (`topic_group_id`),
  ADD KEY `fk_lessons_subject` (`subject_id`),
  ADD KEY `idx_lessons_subject_title` (`subject_id`,`title`);

--
-- Indexes for table `lesson_chunks`
--
ALTER TABLE `lesson_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_lesson_version_chunk` (`lesson_id`,`source_version`,`chunk_index`),
  ADD KEY `lesson_knowledge_chunk` (`knowledge_chunk_id`);

--
-- Indexes for table `lesson_embeddings`
--
ALTER TABLE `lesson_embeddings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_lesson_embedding` (`lesson_id`,`source_hash`,`model`),
  ADD KEY `idx_lesson_embedding_model_source` (`model`,`source_hash`);

--
-- Indexes for table `micro_progress`
--
ALTER TABLE `micro_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_micro_progress_count` (`user_id`,`lesson_id`,`source_version`,`count_mode`,`unit_count`,`unit_index`),
  ADD KEY `idx_micro_lesson_completed` (`lesson_id`,`source_version`,`count_mode`,`unit_count`,`completed_at`);

--
-- Indexes for table `micro_units`
--
ALTER TABLE `micro_units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_micro_lesson_version_count` (`lesson_id`,`source_version`,`count_mode`,`unit_count`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_material_library`
--
ALTER TABLE `program_material_library`
  ADD PRIMARY KEY (`program_key`,`content_key`),
  ADD KEY `idx_program_material_library_lookup` (`program_key`,`material_type`,`source_hash`,`variant_key`);

--
-- Indexes for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_retake_lookup` (`user_id`,`lesson_id`,`completed_at`),
  ADD KEY `idx_quiz_lesson_completed` (`lesson_id`,`completed_at`,`id`);

--
-- Indexes for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rec` (`user_id`,`lesson_id`),
  ADD KEY `fk_recommendations_lesson` (`lesson_id`),
  ADD KEY `idx_recommendations_user_priority` (`user_id`,`priority`);

--
-- Indexes for table `review_schedule`
--
ALTER TABLE `review_schedule`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_schedule` (`user_id`,`lesson_id`),
  ADD KEY `fk_review_schedule_lesson` (`lesson_id`),
  ADD KEY `idx_review_due_user` (`next_review_date`,`user_id`);

--
-- Indexes for table `study_tools`
--
ALTER TABLE `study_tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_study_tool_generation` (`lesson_id`,`type`,`source_version`,`generation_key`),
  ADD KEY `lesson_id_idx` (`lesson_id`);

--
-- Indexes for table `study_tool_reports`
--
ALTER TABLE `study_tool_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_study_tool_report` (`user_id`,`lesson_id`,`tool_type`,`item_index`),
  ADD KEY `study_tool_report_lesson` (`lesson_id`,`tool_type`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_subjects_user` (`user_id`),
  ADD KEY `idx_subjects_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_unsubscribe_token` (`unsubscribe_token`),
  ADD KEY `idx_users_course_created` (`course`,`created_at`);

--
-- Indexes for table `user_activity_history`
--
ALTER TABLE `user_activity_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_activity_history` (`user_id`,`created_at`,`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `combined_study_tools`
--
ALTER TABLE `combined_study_tools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `content_reuse_log`
--
ALTER TABLE `content_reuse_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `content_reuse_sources`
--
ALTER TABLE `content_reuse_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `content_topic_groups`
--
ALTER TABLE `content_topic_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `course_material_cache`
--
ALTER TABLE `course_material_cache`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `document_chunks`
--
ALTER TABLE `document_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=202;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `knowledge_chunks`
--
ALTER TABLE `knowledge_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `lesson_chunks`
--
ALTER TABLE `lesson_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `lesson_embeddings`
--
ALTER TABLE `lesson_embeddings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `micro_progress`
--
ALTER TABLE `micro_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `micro_units`
--
ALTER TABLE `micro_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quiz_results`
--
ALTER TABLE `quiz_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `review_schedule`
--
ALTER TABLE `review_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `study_tools`
--
ALTER TABLE `study_tools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `study_tool_reports`
--
ALTER TABLE `study_tool_reports`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_activity_history`
--
ALTER TABLE `user_activity_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `combined_study_tools`
--
ALTER TABLE `combined_study_tools`
  ADD CONSTRAINT `fk_combined_study_tools_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_material_cache`
--
ALTER TABLE `course_material_cache`
  ADD CONSTRAINT `fk_course_material_cache_course` FOREIGN KEY (`course_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_course_material_cache_topic` FOREIGN KEY (`topic_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_material_index`
--
ALTER TABLE `course_material_index`
  ADD CONSTRAINT `fk_course_material_course` FOREIGN KEY (`course_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_course_material_topic` FOREIGN KEY (`topic_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_documents_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_documents_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_documents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_chunks`
--
ALTER TABLE `document_chunks`
  ADD CONSTRAINT `fk_document_chunks_document` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_document_chunks_knowledge` FOREIGN KEY (`knowledge_chunk_id`) REFERENCES `knowledge_chunks` (`id`);

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `fk_evaluations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluation_scores`
--
ALTER TABLE `evaluation_scores`
  ADD CONSTRAINT `fk_evaluation_scores_evaluation` FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `knowledge_chunks`
--
ALTER TABLE `knowledge_chunks`
  ADD CONSTRAINT `fk_knowledge_chunks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lessons_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lessons_topic_group` FOREIGN KEY (`topic_group_id`) REFERENCES `content_topic_groups` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lesson_chunks`
--
ALTER TABLE `lesson_chunks`
  ADD CONSTRAINT `fk_lesson_chunks_knowledge` FOREIGN KEY (`knowledge_chunk_id`) REFERENCES `knowledge_chunks` (`id`),
  ADD CONSTRAINT `fk_lesson_chunks_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lesson_embeddings`
--
ALTER TABLE `lesson_embeddings`
  ADD CONSTRAINT `fk_lesson_embeddings_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `micro_progress`
--
ALTER TABLE `micro_progress`
  ADD CONSTRAINT `fk_micro_progress_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_micro_progress_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `micro_units`
--
ALTER TABLE `micro_units`
  ADD CONSTRAINT `fk_micro_units_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD CONSTRAINT `fk_quiz_results_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_quiz_results_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD CONSTRAINT `fk_recommendations_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_recommendations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review_schedule`
--
ALTER TABLE `review_schedule`
  ADD CONSTRAINT `fk_review_schedule_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_schedule_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `study_tools`
--
ALTER TABLE `study_tools`
  ADD CONSTRAINT `fk_study_tools_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `study_tool_reports`
--
ALTER TABLE `study_tool_reports`
  ADD CONSTRAINT `fk_study_tool_reports_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_study_tool_reports_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `fk_subjects_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_activity_history`
--
ALTER TABLE `user_activity_history`
  ADD CONSTRAINT `user_activity_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
