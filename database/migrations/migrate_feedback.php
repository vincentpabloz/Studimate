<?php
// Run once from the project root: php database/migrations/migrate_feedback.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS feedback (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

echo "Feedback table ready.\n";
