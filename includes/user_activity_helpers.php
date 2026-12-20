<?php

function recordUserActivity(
    PDO $pdo,
    int $userId,
    string $action,
    string $entityType,
    ?int $entityId,
    string $summary
): void {
    $statement = $pdo->prepare('
        INSERT INTO user_activity_history (user_id, action, entity_type, entity_id, summary)
        VALUES (?, ?, ?, ?, ?)
    ');
    $statement->execute([
        $userId,
        $action,
        $entityType,
        $entityId,
        mb_substr($summary, 0, 255, 'UTF-8'),
    ]);
}
