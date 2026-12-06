<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/course_helpers.php';

function userCourseColumnExists(PDO $pdo, string $column): bool
{
    $query = $pdo->prepare('SHOW COLUMNS FROM users LIKE ?');
    $query->execute([$column]);
    return (bool)$query->fetch();
}

$courseAdded = !userCourseColumnExists($pdo, 'course');
if ($courseAdded) {
    $pdo->exec("ALTER TABLE users ADD COLUMN course VARCHAR(80) NOT NULL DEFAULT 'Other'");
}
$courseOtherAdded = !userCourseColumnExists($pdo, 'course_other');
if ($courseOtherAdded) {
    $pdo->exec('ALTER TABLE users ADD COLUMN course_other VARCHAR(150) DEFAULT NULL');
}

$index = $pdo->query("SHOW INDEX FROM users WHERE Key_name='idx_users_course_created'");
if (!$index->fetch()) {
    $pdo->exec('ALTER TABLE users ADD INDEX idx_users_course_created (course,created_at)');
}

$mapped = 0;
if ($courseAdded || $courseOtherAdded) {
    $users = $pdo->query("SELECT id,major FROM users
        WHERE course='Other' AND course_other IS NULL AND major IS NOT NULL AND major<>'' ORDER BY id")->fetchAll();
    $update = $pdo->prepare('UPDATE users SET course=?,course_other=? WHERE id=?');
    foreach ($users as $user) {
        [$course, $courseOther] = mapLegacyMajorToCourse((string)($user['major'] ?? ''));
        $update->execute([$course, $courseOther, (int)$user['id']]);
        $mapped++;
    }
}

echo 'User course fields ready. ' . $mapped . " existing major values mapped.\n";
