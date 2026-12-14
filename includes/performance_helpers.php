<?php

function performanceIndexExists(PDO $pdo, string $table, string $index): bool
{
    $safeTable = str_replace('`', '``', $table);
    $query = $pdo->prepare('SHOW INDEX FROM `' . $safeTable . '` WHERE Key_name=?');
    $query->execute([$index]);
    return (bool)$query->fetch();
}

function ensureStudiMatePerformanceIndexes(PDO $pdo): void
{
    $indexes = [
        'subjects' => ['idx_subjects_user' => '(user_id)'],
        'lessons' => ['idx_lessons_subject_title' => '(subject_id, title)'],
        'review_schedule' => ['idx_review_due_user' => '(next_review_date, user_id)'],
        'recommendations' => ['idx_recommendations_user_priority' => '(user_id, priority)'],
        'activity_log' => ['idx_activity_user_created' => '(user_id, created_at)'],
    ];

    foreach ($indexes as $table => $tableIndexes) {
        foreach ($tableIndexes as $index => $columns) {
            if (!performanceIndexExists($pdo, $table, $index)) {
                $safeTable = str_replace('`', '``', $table);
                $safeIndex = str_replace('`', '``', $index);
                $pdo->exec("ALTER TABLE `$safeTable` ADD INDEX `$safeIndex` $columns");
            }
        }
    }
}
