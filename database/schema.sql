CREATE DATABASE IF NOT EXISTS studimate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE studimate_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    temporary_password_hash CHAR(64) DEFAULT NULL,
    temporary_password_expires_at DATETIME DEFAULT NULL,
    university VARCHAR(150) DEFAULT '',
    major VARCHAR(150) DEFAULT '',
    course VARCHAR(80) NOT NULL DEFAULT 'Other',
    course_other VARCHAR(150) DEFAULT NULL,
    nickname VARCHAR(50) DEFAULT NULL,
    age TINYINT UNSIGNED DEFAULT NULL,
    profile_completed TINYINT(1) NOT NULL DEFAULT 1,
    role ENUM('student','admin') DEFAULT 'student',
    notif_reviews TINYINT(1) DEFAULT 1,
    notif_quizzes TINYINT(1) DEFAULT 0,
    unsubscribe_token CHAR(64) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_unsubscribe_token (unsubscribe_token),
    KEY idx_users_course_created (course, created_at)
);

INSERT INTO `users` (
    `id`, `name`, `email`, `password`, `must_change_password`,
    `temporary_password_hash`, `temporary_password_expires_at`,
    `university`, `major`, `role`, `notif_reviews`, `notif_quizzes`,
    `unsubscribe_token`, `is_active`, `last_login_at`, `created_at`,
    `nickname`, `age`, `profile_completed`
) VALUES (
    1, 'Administrator', 'studimatecaps@gmail.com',
    '$2y$10$yeWVTvjPOtP0K7xe5.fWAeO6wah8N2D7kJxPExNui54VCOFVLFFf.',
    0, NULL, NULL, '', '', 'admin', 1, 0, NULL, 1,
    '2026-12-02 14:20:22', '2026-10-18 16:25:15', NULL, NULL, 1
);

CREATE TABLE IF NOT EXISTS user_activity_days (
    user_id INT NOT NULL,
    activity_date DATE NOT NULL,
    PRIMARY KEY (user_id, activity_date)
);

CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject_name VARCHAR(150) NOT NULL,
    subject_code VARCHAR(50) DEFAULT '',
    color VARCHAR(7) DEFAULT '#5B5FDE',
    icon VARCHAR(10) DEFAULT '📘',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    archived_at DATETIME DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS content_topic_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    original_lesson_id INT DEFAULT NULL,
    original_user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_content_topic_original_user (original_user_id)
);

CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    raw_text LONGTEXT,
    content_hash CHAR(64) DEFAULT NULL,
    normalized_content_hash CHAR(64) DEFAULT NULL,
    version INT NOT NULL DEFAULT 1,
    topic_group_id INT DEFAULT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    archived_at DATETIME DEFAULT NULL,
    KEY idx_lesson_topic_group (topic_group_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    CONSTRAINT fk_lesson_topic_group FOREIGN KEY (topic_group_id) REFERENCES content_topic_groups(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS content_embedding_cache (
    source_hash CHAR(64) NOT NULL,
    model VARCHAR(100) NOT NULL,
    embedding_json LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (source_hash, model)
);

CREATE TABLE IF NOT EXISTS lesson_embeddings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    source_hash CHAR(64) NOT NULL,
    model VARCHAR(100) NOT NULL,
    embedding_json LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_lesson_embedding (lesson_id, source_hash, model),
    KEY idx_lesson_embedding_model_source (model, source_hash),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS content_reuse_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic_group_id INT DEFAULT NULL,
    content_hash CHAR(64) NOT NULL,
    tool_type ENUM('explanation','quiz','flashcard','microlearning','mixed') NOT NULL,
    original_lesson_id INT DEFAULT NULL,
    original_user_id INT DEFAULT NULL,
    reusing_lesson_id INT DEFAULT NULL,
    reusing_user_id INT NOT NULL,
    match_type ENUM('same','similar','unique','mixed') NOT NULL,
    similarity DECIMAL(6,5) DEFAULT NULL,
    `event` ENUM('generated','reused') NOT NULL,
    combined_tool_id INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_reuse_event_date (`event`, created_at),
    KEY idx_reuse_topic_event (topic_group_id, `event`),
    KEY idx_reuse_filters (tool_type, match_type, created_at),
    KEY idx_reuse_user_date (reusing_user_id, created_at)
);

CREATE TABLE IF NOT EXISTS content_reuse_sources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reuse_log_id INT NOT NULL,
    source_lesson_id INT DEFAULT NULL,
    topic_group_id INT DEFAULT NULL,
    similarity DECIMAL(6,5) DEFAULT NULL,
    share_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
    source_status ENUM('reused','similar','new') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_reuse_source_log (reuse_log_id),
    KEY idx_reuse_source_topic_status (topic_group_id, source_status)
);

CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject_id INT NOT NULL,
    lesson_id INT DEFAULT NULL,
    original_filename VARCHAR(255) NOT NULL,
    storage_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(20) NOT NULL,
    file_mime VARCHAR(150) NOT NULL,
    file_hash CHAR(64) NOT NULL,
    extracted_content_hash CHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY document_user_content (user_id, extracted_content_hash),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS knowledge_chunks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_hash CHAR(64) NOT NULL,
    content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_knowledge_chunk (user_id, content_hash),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lesson_chunks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    source_version INT NOT NULL,
    chunk_index INT NOT NULL,
    knowledge_chunk_id INT NOT NULL,
    UNIQUE KEY unique_lesson_version_chunk (lesson_id, source_version, chunk_index),
    KEY lesson_knowledge_chunk (knowledge_chunk_id),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (knowledge_chunk_id) REFERENCES knowledge_chunks(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS document_chunks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_id INT NOT NULL,
    chunk_index INT NOT NULL,
    page_number INT DEFAULT NULL,
    slide_number INT DEFAULT NULL,
    is_novel TINYINT(1) NOT NULL DEFAULT 1,
    knowledge_chunk_id INT NOT NULL,
    UNIQUE KEY unique_document_chunk (document_id, chunk_index),
    KEY document_knowledge_chunk (knowledge_chunk_id),
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE,
    FOREIGN KEY (knowledge_chunk_id) REFERENCES knowledge_chunks(id) ON DELETE RESTRICT
);

-- UNIQUE prevents duplicate Gemini API calls.
CREATE TABLE IF NOT EXISTS study_tools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    type ENUM('explanation','quiz','flashcard') NOT NULL,
    content LONGTEXT NOT NULL,
    source_hash CHAR(64) DEFAULT NULL,
    source_version INT DEFAULT NULL,
    generation_key CHAR(64) NOT NULL DEFAULT '',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY lesson_id_idx (lesson_id),
    UNIQUE KEY unique_study_tool_generation (lesson_id, type, source_version, generation_key),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS study_tool_reports (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    tool_type ENUM('quiz','flashcard') NOT NULL,
    item_index INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_study_tool_report (user_id, lesson_id, tool_type, item_index),
    KEY study_tool_report_lesson (lesson_id, tool_type),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS combined_study_tools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cache_key CHAR(64) NOT NULL,
    type ENUM('explanation','quiz','flashcard') NOT NULL,
    source_manifest LONGTEXT NOT NULL,
    content LONGTEXT NOT NULL,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_combined_tool (user_id, cache_key, type),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    score INT NOT NULL,
    total INT NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    completed_at DATETIME NOT NULL,
    next_retake_at DATETIME NOT NULL,
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY quiz_retake_lookup (user_id, lesson_id, completed_at),
    KEY idx_quiz_lesson_completed (lesson_id, completed_at, id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- UNIQUE prevents duplicate schedule rows per user+lesson
CREATE TABLE IF NOT EXISTS review_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    next_review_date DATE NOT NULL,
    interval_days INT NOT NULL DEFAULT 1,
    last_reminded_on DATE DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_schedule (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    reason VARCHAR(255),
    priority INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_rec (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- Microlearning: short lesson units with a quick check question (generated once, then reused)
CREATE TABLE IF NOT EXISTS micro_units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    source_hash CHAR(64) DEFAULT NULL,
    source_version INT NOT NULL,
    count_mode ENUM('auto','fixed') NOT NULL DEFAULT 'fixed',
    unit_count INT NOT NULL DEFAULT 10,
    units LONGTEXT NOT NULL,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_micro_lesson_version_count (lesson_id, source_version, count_mode, unit_count),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS program_material_library (
    program_key CHAR(64) NOT NULL,
    content_key CHAR(64) NOT NULL,
    material_type VARCHAR(32) NOT NULL,
    source_hash CHAR(64) NOT NULL DEFAULT '',
    variant_key CHAR(64) NOT NULL,
    content LONGTEXT NOT NULL,
    version INT NOT NULL DEFAULT 1,
    source_words INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (program_key, content_key),
    KEY idx_program_material_library_lookup (program_key, material_type, source_hash, variant_key)
);

CREATE TABLE IF NOT EXISTS micro_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    source_version INT NOT NULL,
    count_mode ENUM('auto','fixed') NOT NULL DEFAULT 'fixed',
    unit_count INT NOT NULL DEFAULT 10,
    unit_index INT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    attempts INT NOT NULL DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_micro_progress_count (user_id, lesson_id, source_version, count_mode, unit_count, unit_index),
    KEY idx_micro_lesson_completed (lesson_id, source_version, count_mode, unit_count, completed_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- Administrator dashboard: activity log and evaluation (ISO/IEC 25010) ratings
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    kind VARCHAR(30) NOT NULL,
    source VARCHAR(10) NOT NULL,
    status ENUM('ok','error') NOT NULL DEFAULT 'ok',
    message VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_activity_kind (kind, created_at)
);

CREATE TABLE IF NOT EXISTS user_activity_history (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(48) NOT NULL,
    entity_type VARCHAR(32) NOT NULL,
    entity_id INT DEFAULT NULL,
    summary VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_user_activity_history (user_id, created_at, id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    respondent_type ENUM('student','expert') NOT NULL,
    comments TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_evaluation_user (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS evaluation_scores (
    evaluation_id INT NOT NULL,
    item_key VARCHAR(10) NOT NULL,
    characteristic VARCHAR(40) NOT NULL,
    score TINYINT NOT NULL,
    PRIMARY KEY (evaluation_id, item_key),
    FOREIGN KEY (evaluation_id) REFERENCES evaluations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    `subject` VARCHAR(150) NOT NULL,
    category ENUM('bug','suggestion','complaint','content_issue','other') NOT NULL,
    related_subject VARCHAR(150) DEFAULT NULL,
    message TEXT NOT NULL,
    rating TINYINT UNSIGNED DEFAULT NULL,
    status ENUM('new','read','resolved') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_feedback_user_created (user_id, created_at),
    KEY idx_feedback_status_created (status, created_at),
    KEY idx_feedback_category_created (category, created_at),
    KEY idx_feedback_related_subject (related_subject),
    CONSTRAINT fk_feedback_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
