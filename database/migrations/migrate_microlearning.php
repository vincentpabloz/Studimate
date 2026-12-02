<?php
// Run once from the project root:  php database/migrations/migrate_microlearning.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../../config/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS micro_units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    source_hash CHAR(64) DEFAULT NULL,
    source_version INT NOT NULL,
    units LONGTEXT NOT NULL,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_micro_lesson_version (lesson_id, source_version),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
)");
echo "micro_units ready\n";

$pdo->exec("
    DELETE stale
    FROM micro_units AS stale
    INNER JOIN micro_units AS latest
      ON latest.lesson_id=stale.lesson_id
     AND latest.source_version=stale.source_version
     AND (
       COALESCE(latest.generated_at,'1000-01-01 00:00:00') > COALESCE(stale.generated_at,'1000-01-01 00:00:00')
       OR (
         COALESCE(latest.generated_at,'1000-01-01 00:00:00') = COALESCE(stale.generated_at,'1000-01-01 00:00:00')
         AND latest.id>stale.id
       )
     )
");
$microUnitsIndex = $pdo->prepare('SHOW INDEX FROM micro_units WHERE Key_name=?');
$microUnitsIndex->execute(['unique_micro_lesson_version']);
if (!$microUnitsIndex->fetch()) {
    $pdo->exec('ALTER TABLE micro_units ADD UNIQUE KEY unique_micro_lesson_version (lesson_id,source_version)');
}
echo "micro_units uniqueness ready\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS micro_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    source_version INT NOT NULL,
    unit_index INT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    attempts INT NOT NULL DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_micro_progress (user_id, lesson_id, source_version, unit_index),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
)");
echo "micro_progress ready\n";
echo "Microlearning migration complete.\n";
