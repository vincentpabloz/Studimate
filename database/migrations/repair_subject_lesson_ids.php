<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

function hasAutoIncrementId(PDO $pdo, string $table): bool
{
    $column = $pdo->query("SHOW COLUMNS FROM `$table` LIKE 'id'")->fetch(PDO::FETCH_ASSOC);
    return $column && strpos(strtolower((string)$column['Extra']), 'auto_increment') !== false;
}

function hasPrimaryKey(PDO $pdo, string $table): bool
{
    $query = $pdo->query("SHOW INDEX FROM `$table` WHERE Key_name='PRIMARY'");
    return (bool)$query->fetch();
}

function ensureAutoIncrementId(PDO $pdo, string $table): void
{
    if (!hasPrimaryKey($pdo, $table)) {
        $duplicates = $pdo->query(
            "SELECT COUNT(*) FROM (
                SELECT id FROM `$table` GROUP BY id HAVING COUNT(*) > 1
            ) duplicate_ids"
        )->fetchColumn();
        if ((int)$duplicates > 0) {
            throw new RuntimeException("Cannot safely add the primary key to `$table`: duplicate IDs exist.");
        }
        $pdo->exec("ALTER TABLE `$table` ADD PRIMARY KEY (id)");
    }

    if (!hasAutoIncrementId($pdo, $table)) {
        $pdo->exec("ALTER TABLE `$table` MODIFY id INT NOT NULL AUTO_INCREMENT");
    }
}

$zeroIdCount = (int)$pdo->query('SELECT COUNT(*) FROM subjects WHERE id=0')->fetchColumn();
$duplicateNonzeroIds = (int)$pdo->query(
    'SELECT COUNT(*) FROM (
        SELECT id FROM subjects WHERE id<>0 GROUP BY id HAVING COUNT(*)>1
    ) duplicate_ids'
)->fetchColumn();
if ($duplicateNonzeroIds > 0) {
    throw new RuntimeException('Cannot safely repair subjects: duplicate non-zero subject IDs exist.');
}

$zeroIdReferences = (int)$pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM lessons WHERE subject_id=0) +
        (SELECT COUNT(*) FROM documents WHERE subject_id=0)'
)->fetchColumn();
if ($zeroIdCount > 1 && $zeroIdReferences > 0) {
    throw new RuntimeException('Cannot safely map records referencing subject ID 0 because multiple subjects have that ID.');
}
if ($zeroIdCount === 0 && $zeroIdReferences > 0) {
    throw new RuntimeException('Cannot safely repair orphaned records referencing subject ID 0.');
}

if ($zeroIdCount > 0) {
    $nextId = (int)$pdo->query('SELECT COALESCE(MAX(id),0)+1 FROM subjects')->fetchColumn();
    $subjects = $pdo->query(
        'SELECT user_id,subject_name FROM subjects WHERE id=0 ORDER BY user_id,created_at,subject_name'
    )->fetchAll(PDO::FETCH_ASSOC);

    $pdo->beginTransaction();
    try {
        if ($zeroIdCount === 1 && $zeroIdReferences > 0) {
            $pdo->prepare('UPDATE lessons SET subject_id=? WHERE subject_id=0')->execute([$nextId]);
            $pdo->prepare('UPDATE documents SET subject_id=? WHERE subject_id=0')->execute([$nextId]);
        }

        $update = $pdo->prepare(
            'UPDATE subjects SET id=? WHERE id=0 AND user_id=? AND subject_name=? LIMIT 1'
        );
        foreach ($subjects as $subject) {
            $update->execute([$nextId, $subject['user_id'], $subject['subject_name']]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('A zero-ID subject changed during repair; no subject IDs were updated.');
            }
            $nextId++;
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

foreach (['subjects', 'lessons', 'documents', 'knowledge_chunks', 'lesson_chunks', 'document_chunks', 'lesson_embeddings'] as $table) {
    ensureAutoIncrementId($pdo, $table);
}

echo "Subject and lesson-related IDs are repaired.\n";
