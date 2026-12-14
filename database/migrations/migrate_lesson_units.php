<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS lesson_units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    source_hash CHAR(64) NOT NULL,
    source_version INT NOT NULL,
    unit_index INT NOT NULL,
    source_text LONGTEXT NOT NULL,
    summary_json LONGTEXT DEFAULT NULL,
    flashcards_json LONGTEXT DEFAULT NULL,
    quiz_json LONGTEXT DEFAULT NULL,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_lesson_unit (lesson_id, source_version, unit_index),
    KEY lesson_unit_source (lesson_id, source_hash),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
)");

echo "Lesson units migration complete.\n";
