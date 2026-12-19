-- StudiMate clean schema preset with the existing administrator account only.
-- All learner, course, lesson, activity, and generated-material rows were removed.
-- Select the target database in phpMyAdmin before importing this file.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kind` varchar(30) NOT NULL,
  `source` varchar(10) NOT NULL,
  `status` enum('ok','error') NOT NULL DEFAULT 'ok',
  `message` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `combined_study_tools` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cache_key` char(64) NOT NULL,
  `type` enum('explanation','quiz','flashcard') NOT NULL,
  `source_manifest` longtext NOT NULL,
  `content` longtext NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `document_chunks` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `chunk_index` int(11) NOT NULL,
  `page_number` int(11) DEFAULT NULL,
  `slide_number` int(11) DEFAULT NULL,
  `is_novel` tinyint(1) NOT NULL DEFAULT 1,
  `knowledge_chunk_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `respondent_type` enum('student','expert') NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `evaluation_scores` (
  `evaluation_id` int(11) NOT NULL,
  `item_key` varchar(10) NOT NULL,
  `characteristic` varchar(40) NOT NULL,
  `score` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `knowledge_chunks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_hash` char(64) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `content_topic_groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `original_lesson_id` int(11) DEFAULT NULL,
  `original_user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `raw_text` longtext DEFAULT NULL,
  `content_hash` char(64) DEFAULT NULL,
  `normalized_content_hash` char(64) DEFAULT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `topic_group_id` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `lesson_chunks` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_version` int(11) NOT NULL,
  `chunk_index` int(11) NOT NULL,
  `knowledge_chunk_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `lesson_embeddings` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `source_hash` char(64) NOT NULL,
  `model` varchar(100) NOT NULL,
  `embedding_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `content_embedding_cache` (
  `source_hash` char(64) NOT NULL,
  `model` varchar(100) NOT NULL,
  `embedding_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `content_reuse_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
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

CREATE TABLE `content_reuse_sources` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `reuse_log_id` int(11) NOT NULL,
  `source_lesson_id` int(11) DEFAULT NULL,
  `topic_group_id` int(11) DEFAULT NULL,
  `similarity` decimal(6,5) DEFAULT NULL,
  `share_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `source_status` enum('reused','similar','new') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `priority` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `review_schedule` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `next_review_date` date NOT NULL,
  `interval_days` int(11) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_reminded_on` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `study_tool_reports` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `tool_type` enum('quiz','flashcard') NOT NULL,
  `item_index` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `subject_code` varchar(50) DEFAULT '',
  `color` varchar(7) DEFAULT '#5B5FDE',
  `icon` varchar(10) DEFAULT '?',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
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

CREATE TABLE `user_activity_days` (
  `user_id` int(11) NOT NULL,
  `activity_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `course_material_index` (
  `course_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `program_key` char(64) NOT NULL,
  `material_type` varchar(32) NOT NULL,
  `content_key` char(64) NOT NULL,
  `storage_table` enum('study_tools','micro_units','course_material_cache') NOT NULL,
  `material_id` bigint(20) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `source_version` int(11) NOT NULL DEFAULT 1,
  `variant_key` char(64) NOT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`course_id`,`content_key`),
  UNIQUE KEY `unique_program_material_content` (`program_key`,`content_key`),
  KEY `idx_course_topic_type_key` (`course_id`,`topic_id`,`material_type`,`content_key`),
  KEY `idx_course_topic_type_version` (`course_id`,`topic_id`,`material_type`,`source_hash`,`source_version`,`variant_key`),
  KEY `idx_course_material_ref` (`storage_table`,`material_id`),
  CONSTRAINT `fk_course_material_course` FOREIGN KEY (`course_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_course_material_topic` FOREIGN KEY (`topic_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `course_material_cache` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `program_key` char(64) NOT NULL,
  `material_type` varchar(32) NOT NULL,
  `content_key` char(64) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `source_version` int(11) NOT NULL DEFAULT 1,
  `content` longtext NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_program_material_cache` (`program_key`,`content_key`),
  KEY `idx_program_material_cache_lru` (`program_key`,`updated_at`,`id`),
  KEY `idx_course_material_cache_expiry` (`expires_at`),
  CONSTRAINT `fk_course_material_cache_course` FOREIGN KEY (`course_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_course_material_cache_topic` FOREIGN KEY (`topic_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `program_material_library` (
  `program_key` char(64) NOT NULL,
  `content_key` char(64) NOT NULL,
  `material_type` varchar(32) NOT NULL,
  `source_hash` char(64) NOT NULL DEFAULT '',
  `variant_key` char(64) NOT NULL,
  `content` longtext NOT NULL,
  `version` int(11) NOT NULL DEFAULT 1,
  `source_words` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`program_key`,`content_key`),
  KEY `idx_program_material_library_lookup` (`program_key`,`material_type`,`source_hash`,`variant_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_kind` (`kind`,`created_at`);

ALTER TABLE `content_topic_groups`
  ADD KEY `idx_content_topic_original_user` (`original_user_id`);

ALTER TABLE `content_embedding_cache`
  ADD PRIMARY KEY (`source_hash`,`model`);

ALTER TABLE `content_reuse_log`
  ADD KEY `idx_reuse_event_date` (`event`,`created_at`),
  ADD KEY `idx_reuse_topic_event` (`topic_group_id`,`event`),
  ADD KEY `idx_reuse_filters` (`tool_type`,`match_type`,`created_at`),
  ADD KEY `idx_reuse_user_date` (`reusing_user_id`,`created_at`);

ALTER TABLE `content_reuse_sources`
  ADD KEY `idx_reuse_source_log` (`reuse_log_id`),
  ADD KEY `idx_reuse_source_topic_status` (`topic_group_id`,`source_status`);

ALTER TABLE `study_tools`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id_idx` (`lesson_id`),
  ADD UNIQUE KEY `unique_study_tool_generation` (`lesson_id`,`type`,`source_version`,`generation_key`);

ALTER TABLE `combined_study_tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_combined_tool` (`user_id`,`cache_key`,`type`);

ALTER TABLE `study_tool_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_study_tool_report` (`user_id`,`lesson_id`,`tool_type`,`item_index`),
  ADD KEY `study_tool_report_lesson` (`lesson_id`,`tool_type`);

ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_user_content` (`user_id`,`extracted_content_hash`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `lesson_id` (`lesson_id`);

ALTER TABLE `document_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_document_chunk` (`document_id`,`chunk_index`),
  ADD KEY `document_knowledge_chunk` (`knowledge_chunk_id`);

ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_evaluation_user` (`user_id`);

ALTER TABLE `evaluation_scores`
  ADD PRIMARY KEY (`evaluation_id`,`item_key`);

ALTER TABLE `knowledge_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_knowledge_chunk` (`user_id`,`content_hash`);

ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `idx_lesson_topic_group` (`topic_group_id`);

ALTER TABLE `lesson_chunks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_lesson_version_chunk` (`lesson_id`,`source_version`,`chunk_index`),
  ADD KEY `lesson_knowledge_chunk` (`knowledge_chunk_id`);

ALTER TABLE `lesson_embeddings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_lesson_embedding` (`lesson_id`,`source_hash`,`model`),
  ADD KEY `idx_lesson_embedding_model_source` (`model`,`source_hash`);

ALTER TABLE `micro_progress`
  ADD UNIQUE KEY `unique_micro_progress_count` (`user_id`,`lesson_id`,`source_version`,`count_mode`,`unit_count`,`unit_index`),
  ADD KEY `idx_micro_lesson_completed` (`lesson_id`,`source_version`,`count_mode`,`unit_count`,`completed_at`);

ALTER TABLE `micro_units`
  ADD UNIQUE KEY `unique_micro_lesson_version_count` (`lesson_id`,`source_version`,`count_mode`,`unit_count`);

ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `quiz_results`
  ADD KEY `idx_quiz_lesson_completed` (`lesson_id`,`completed_at`,`id`);

ALTER TABLE `feedback`
  ADD KEY `idx_feedback_user_created` (`user_id`,`created_at`),
  ADD KEY `idx_feedback_status_created` (`status`,`created_at`),
  ADD KEY `idx_feedback_category_created` (`category`,`created_at`),
  ADD KEY `idx_feedback_related_subject` (`related_subject`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_unsubscribe_token` (`unsubscribe_token`),
  ADD KEY `idx_users_course_created` (`course`,`created_at`);

ALTER TABLE `user_activity_days`
  ADD PRIMARY KEY (`user_id`,`activity_date`);

ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lesson_topic_group`
    FOREIGN KEY (`topic_group_id`) REFERENCES `content_topic_groups` (`id`) ON DELETE SET NULL;

ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `study_tool_reports`
  ADD CONSTRAINT `fk_study_tool_report_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_study_tool_report_lesson`
    FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

ALTER TABLE `study_tools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `study_tool_reports`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

ALTER TABLE `content_topic_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `content_reuse_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `content_reuse_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `document_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `knowledge_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `lesson_chunks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `lesson_embeddings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `must_change_password`, `temporary_password_hash`, `temporary_password_expires_at`, `university`, `major`, `role`, `notif_reviews`, `notif_quizzes`, `unsubscribe_token`, `is_active`, `last_login_at`, `created_at`, `nickname`, `age`, `profile_completed`) VALUES
(4, 'Administrator', 'studimatecaps@gmail.com', '$2y$10$vKMMq5PcRyHxEqsF2pshXeC2TpFvUwitujgs9uTnBlif05b6syM9.', 0, NULL, NULL, '', '', 'admin', 1, 0, NULL, 1, '2026-12-02 14:20:22', '2026-10-18 16:25:15', NULL, NULL, 1);

COMMIT;
