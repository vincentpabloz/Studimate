<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

function studyReliabilityColumnExists(PDO $pdo, string $table, string $column): bool
{
    $query = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $query->execute([$column]);
    return (bool)$query->fetch();
}

function studyReliabilityIndexColumns(PDO $pdo, string $table, string $index): array
{
    $query = $pdo->prepare("SHOW INDEX FROM `$table` WHERE Key_name=? ORDER BY Seq_in_index");
    $query->execute([$index]);
    return array_map(static function ($row) {
        return (string)$row['Column_name'];
    }, $query->fetchAll(PDO::FETCH_ASSOC));
}

function studyReliabilityIndexIsUnique(PDO $pdo, string $table, string $index): bool
{
    $query = $pdo->prepare("SHOW INDEX FROM `$table` WHERE Key_name=?");
    $query->execute([$index]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    return $row !== false && (int)$row['Non_unique'] === 0;
}

foreach ([
    'source_hash' => 'CHAR(64) DEFAULT NULL',
    'source_version' => 'INT DEFAULT NULL',
    'generation_key' => "CHAR(64) NOT NULL DEFAULT ''",
] as $column => $definition) {
    if (!studyReliabilityColumnExists($pdo, 'study_tools', $column)) {
        $after = $column === 'generation_key' ? ' AFTER source_version' : '';
        $pdo->exec("ALTER TABLE study_tools ADD COLUMN `$column` $definition$after");
    }
}

if (!studyReliabilityIndexColumns($pdo, 'study_tools', 'lesson_id_idx')) {
    $pdo->exec('ALTER TABLE study_tools ADD INDEX lesson_id_idx (lesson_id)');
}

$desiredIndex = ['lesson_id', 'type', 'source_version', 'generation_key'];
foreach (['unique_tool', 'unique_versioned_tool', 'unique_study_tool_generation'] as $index) {
    $columns = studyReliabilityIndexColumns($pdo, 'study_tools', $index);
    if ($columns && ($index !== 'unique_study_tool_generation' || $columns !== $desiredIndex || !studyReliabilityIndexIsUnique($pdo, 'study_tools', $index))) {
        $pdo->exec("ALTER TABLE study_tools DROP INDEX `$index`");
    }
}
if (studyReliabilityIndexColumns($pdo, 'study_tools', 'unique_study_tool_generation') !== $desiredIndex
    || !studyReliabilityIndexIsUnique($pdo, 'study_tools', 'unique_study_tool_generation')) {
    $pdo->exec('ALTER TABLE study_tools ADD UNIQUE KEY unique_study_tool_generation (lesson_id, type, source_version, generation_key)');
}

$pdo->exec("CREATE TABLE IF NOT EXISTS study_tool_reports (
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
)");

echo "Study output reliability migration complete.\n";
