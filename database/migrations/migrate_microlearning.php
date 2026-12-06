<?php
// Run once from the project root:  php database/migrations/migrate_microlearning.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../../config/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS micro_units (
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
)");
echo "micro_units ready\n";

$microUnitColumns = $pdo->query('SHOW COLUMNS FROM micro_units')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('count_mode', $microUnitColumns, true)) {
    $pdo->exec("ALTER TABLE micro_units ADD COLUMN count_mode ENUM('auto','fixed') NOT NULL DEFAULT 'fixed' AFTER source_version");
}
if (!in_array('unit_count', $microUnitColumns, true)) {
    $pdo->exec('ALTER TABLE micro_units ADD COLUMN unit_count INT NOT NULL DEFAULT 10 AFTER count_mode');
}

$pdo->exec("
    DELETE stale
    FROM micro_units AS stale
    INNER JOIN micro_units AS latest
      ON latest.lesson_id=stale.lesson_id
     AND latest.source_version=stale.source_version
      AND latest.count_mode=stale.count_mode
      AND latest.unit_count=stale.unit_count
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
if ($microUnitsIndex->fetch()) {
    $pdo->exec('ALTER TABLE micro_units DROP INDEX unique_micro_lesson_version');
}
$microUnitsIndex->execute(['unique_micro_lesson_version_count']);
if (!$microUnitsIndex->fetch()) {
    $pdo->exec('ALTER TABLE micro_units ADD UNIQUE KEY unique_micro_lesson_version_count (lesson_id,source_version,count_mode,unit_count)');
}
echo "micro_units count variants ready\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS micro_progress (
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
)");
$microProgressColumns = $pdo->query('SHOW COLUMNS FROM micro_progress')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('count_mode', $microProgressColumns, true)) {
    $pdo->exec("ALTER TABLE micro_progress ADD COLUMN count_mode ENUM('auto','fixed') NOT NULL DEFAULT 'fixed' AFTER source_version");
}
if (!in_array('unit_count', $microProgressColumns, true)) {
    $pdo->exec('ALTER TABLE micro_progress ADD COLUMN unit_count INT NOT NULL DEFAULT 10 AFTER count_mode');
}
$microProgressIndex = $pdo->prepare('SHOW INDEX FROM micro_progress WHERE Key_name=?');
$microProgressIndex->execute(['unique_micro_progress']);
if ($microProgressIndex->fetch()) {
    $pdo->exec('ALTER TABLE micro_progress DROP INDEX unique_micro_progress');
}
$microProgressIndex->execute(['unique_micro_progress_count']);
if (!$microProgressIndex->fetch()) {
    $pdo->exec('ALTER TABLE micro_progress ADD UNIQUE KEY unique_micro_progress_count (user_id,lesson_id,source_version,count_mode,unit_count,unit_index)');
}
echo "micro_progress count variants ready\n";
echo "Microlearning migration complete.\n";
