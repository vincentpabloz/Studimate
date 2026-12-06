<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/content_reuse_helpers.php';

function analyticsColumnExists(PDO $pdo, string $table, string $column): bool
{
    $query = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $query->execute([$column]);
    return (bool)$query->fetch();
}

function analyticsIndexExists(PDO $pdo, string $table, string $index): bool
{
    $query = $pdo->prepare("SHOW INDEX FROM `$table` WHERE Key_name=?");
    $query->execute([$index]);
    return (bool)$query->fetch();
}

$pdo->exec("CREATE TABLE IF NOT EXISTS content_topic_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    original_lesson_id INT DEFAULT NULL,
    original_user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_content_topic_original_user (original_user_id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS content_embedding_cache (
    source_hash CHAR(64) NOT NULL,
    model VARCHAR(100) NOT NULL,
    embedding_json LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (source_hash, model)
)");

if (!analyticsColumnExists($pdo, 'lessons', 'topic_group_id')) {
    $pdo->exec('ALTER TABLE lessons ADD COLUMN topic_group_id INT DEFAULT NULL');
}
if (!analyticsIndexExists($pdo, 'lessons', 'idx_lesson_topic_group')) {
    $pdo->exec('ALTER TABLE lessons ADD INDEX idx_lesson_topic_group (topic_group_id)');
}
$topicForeignKey = $pdo->prepare("SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='lessons' AND COLUMN_NAME='topic_group_id'
      AND REFERENCED_TABLE_NAME='content_topic_groups' LIMIT 1");
$topicForeignKey->execute();
if (!$topicForeignKey->fetchColumn()) {
    $pdo->exec('ALTER TABLE lessons ADD CONSTRAINT fk_lesson_topic_group FOREIGN KEY (topic_group_id) REFERENCES content_topic_groups(id) ON DELETE SET NULL');
}

$pdo->exec("CREATE TABLE IF NOT EXISTS content_reuse_log (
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
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS content_reuse_sources (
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
)");

if (!analyticsIndexExists($pdo, 'lesson_embeddings', 'idx_lesson_embedding_model_source')) {
    $pdo->exec('ALTER TABLE lesson_embeddings ADD INDEX idx_lesson_embedding_model_source (model, source_hash)');
}
if (!analyticsIndexExists($pdo, 'quiz_results', 'idx_quiz_lesson_completed')) {
    $pdo->exec('ALTER TABLE quiz_results ADD INDEX idx_quiz_lesson_completed (lesson_id, completed_at, id)');
}
if (!analyticsIndexExists($pdo, 'micro_progress', 'idx_micro_lesson_completed')) {
    $pdo->exec('ALTER TABLE micro_progress ADD INDEX idx_micro_lesson_completed (lesson_id, source_version, completed_at)');
}

$groupsByHash = [];
$assigned = $pdo->query("SELECT l.normalized_content_hash,l.content_hash,l.topic_group_id
    FROM lessons l WHERE l.topic_group_id IS NOT NULL ORDER BY l.id")->fetchAll();
foreach ($assigned as $row) {
    $normalizedHash = (string)($row['normalized_content_hash'] ?? '');
    $contentHash = (string)($row['content_hash'] ?? '');
    $groupKey = $normalizedHash !== '' ? 'normalized:' . $normalizedHash : ($contentHash !== '' ? 'content:' . $contentHash : '');
    if ($groupKey !== '' && !isset($groupsByHash[$groupKey])) {
        $groupsByHash[$groupKey] = (int)$row['topic_group_id'];
    }
}

$lessons = $pdo->query("SELECT l.id,l.title,l.content_hash,l.normalized_content_hash,s.user_id
    FROM lessons l JOIN subjects s ON s.id=l.subject_id
    WHERE l.topic_group_id IS NULL ORDER BY l.id")->fetchAll();
$insertGroup = $pdo->prepare('INSERT INTO content_topic_groups (original_lesson_id,original_user_id,title) VALUES (?,?,?)');
$assignLesson = $pdo->prepare('UPDATE lessons SET topic_group_id=? WHERE id=? AND topic_group_id IS NULL');
foreach ($lessons as $lesson) {
    $normalizedHash = (string)($lesson['normalized_content_hash'] ?? '');
    $contentHash = (string)($lesson['content_hash'] ?? '');
    $groupKey = $normalizedHash !== '' ? 'normalized:' . $normalizedHash : ($contentHash !== '' ? 'content:' . $contentHash : 'lesson:' . (int)$lesson['id']);
    if (!isset($groupsByHash[$groupKey])) {
        $insertGroup->execute([(int)$lesson['id'], (int)$lesson['user_id'], mb_substr((string)$lesson['title'], 0, 200)]);
        $groupsByHash[$groupKey] = (int)$pdo->lastInsertId();
    }
    $assignLesson->execute([$groupsByHash[$groupKey], (int)$lesson['id']]);
}

$allLessonIds = $pdo->query('SELECT id FROM lessons ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
foreach ($allLessonIds as $lessonId) {
    contentReuseEnsureTopicGroup($pdo, (int)$lessonId);
}

echo 'Admin analytics schema ready. Topic groups checked for ' . count($allLessonIds) . " existing lessons.\n";
