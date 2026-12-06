<?php
// Repair the remaining legacy tables that were imported without primary keys,
// AUTO_INCREMENT, unique keys, or foreign keys.
// Run once from the project root:  php database/migrations/repair_remaining_ids.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

function tableExists(PDO $pdo, string $table): bool
{
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?'
    );
    $query->execute([$table]);
    return (int)$query->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.columns
         WHERE table_schema=DATABASE() AND table_name=? AND column_name=?'
    );
    $query->execute([$table, $column]);
    return (int)$query->fetchColumn() > 0;
}

function columnType(PDO $pdo, string $table, string $column): string
{
    $query = $pdo->prepare(
        'SELECT column_type FROM information_schema.columns
         WHERE table_schema=DATABASE() AND table_name=? AND column_name=?'
    );
    $query->execute([$table, $column]);
    return (string)$query->fetchColumn();
}

function hasPrimaryKey(PDO $pdo, string $table): bool
{
    $query = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.statistics
         WHERE table_schema=DATABASE() AND table_name=? AND index_name='PRIMARY'"
    );
    $query->execute([$table]);
    return (int)$query->fetchColumn() > 0;
}

function hasAutoIncrementId(PDO $pdo, string $table): bool
{
    $query = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.columns
         WHERE table_schema=DATABASE() AND table_name=? AND column_name='id'
         AND extra LIKE '%auto_increment%'"
    );
    $query->execute([$table]);
    return (int)$query->fetchColumn() > 0;
}

function hasIndex(PDO $pdo, string $table, string $indexName): bool
{
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.statistics
         WHERE table_schema=DATABASE() AND table_name=? AND index_name=?'
    );
    $query->execute([$table, $indexName]);
    return (int)$query->fetchColumn() > 0;
}

function hasForeignKey(PDO $pdo, string $table, string $constraint): bool
{
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.referential_constraints
         WHERE constraint_schema=DATABASE() AND table_name=? AND constraint_name=?'
    );
    $query->execute([$table, $constraint]);
    return (int)$query->fetchColumn() > 0;
}

function dedupeByKeys(PDO $pdo, string $table, array $keys, string $orderBy): int
{
    if (!tableExists($pdo, $table) || !$keys) {
        return 0;
    }
    $keyList = implode(', ', array_map(static function ($key) {
        return "`$key`";
    }, $keys));
    $groups = $pdo->query(
        "SELECT $keyList, COUNT(*) AS duplicate_count
         FROM `$table` GROUP BY $keyList HAVING duplicate_count > 1"
    )->fetchAll(PDO::FETCH_ASSOC);
    $removed = 0;
    foreach ($groups as $group) {
        $conditions = [];
        $params = [];
        foreach ($keys as $key) {
            $conditions[] = "`$key` <=> ?";
            $params[] = $group[$key];
        }
        $where = implode(' AND ', $conditions);
        $select = $pdo->prepare("SELECT * FROM `$table` WHERE $where ORDER BY $orderBy");
        $select->execute($params);
        $rows = $select->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) < 2) {
            continue;
        }
        $winner = $rows[0];
        $signature = [];
        $signatureParams = [];
        foreach ($winner as $column => $value) {
            $signature[] = "`$column` <=> ?";
            $signatureParams[] = $value;
        }
        $delete = $pdo->prepare(
            "DELETE FROM `$table` WHERE $where AND NOT (" . implode(' AND ', $signature) . ')'
        );
        $delete->execute(array_merge($params, $signatureParams));
        $removed += $delete->rowCount();
    }
    return $removed;
}

function reassignBrokenIds(PDO $pdo, string $table): int
{
    if (!tableExists($pdo, $table) || !columnExists($pdo, $table, 'id')) {
        return 0;
    }
    $zeroCount = (int)$pdo->query("SELECT COUNT(*) FROM `$table` WHERE id=0")->fetchColumn();
    $duplicates = $pdo->query(
        "SELECT id, COUNT(*) AS duplicate_count
         FROM `$table` WHERE id<>0 GROUP BY id HAVING duplicate_count > 1"
    )->fetchAll(PDO::FETCH_ASSOC);
    if ($zeroCount === 0 && !$duplicates) {
        return 0;
    }
    $nextId = (int)$pdo->query("SELECT COALESCE(MAX(id),0)+1 FROM `$table`")->fetchColumn();
    $changed = 0;
    for ($i = 0; $i < $zeroCount; $i++) {
        $update = $pdo->prepare("UPDATE `$table` SET id=? WHERE id=0 LIMIT 1");
        $update->execute([$nextId]);
        $changed += $update->rowCount();
        $nextId++;
    }
    foreach ($duplicates as $duplicate) {
        $count = (int)$duplicate['duplicate_count'];
        for ($i = 1; $i < $count; $i++) {
            $update = $pdo->prepare("UPDATE `$table` SET id=? WHERE id=? LIMIT 1");
            $update->execute([$nextId, $duplicate['id']]);
            $changed += $update->rowCount();
            $nextId++;
        }
    }
    return $changed;
}

function ensureIdPrimaryKey(PDO $pdo, string $table): string
{
    if (!tableExists($pdo, $table) || !columnExists($pdo, $table, 'id')) {
        return '';
    }
    $changes = [];
    if (!hasPrimaryKey($pdo, $table)) {
        $pdo->exec("ALTER TABLE `$table` ADD PRIMARY KEY (id)");
        $changes[] = 'primary key';
    }
    if (!hasAutoIncrementId($pdo, $table)) {
        $type = strtoupper(columnType($pdo, $table, 'id')) ?: 'INT';
        $pdo->exec("ALTER TABLE `$table` MODIFY id $type NOT NULL AUTO_INCREMENT");
        $changes[] = 'auto_increment';
    }
    return $changes ? "$table: " . implode(', ', $changes) : '';
}

function ensureIndex(PDO $pdo, string $table, string $indexName, string $definition): ?string
{
    if (!tableExists($pdo, $table) || hasIndex($pdo, $table, $indexName)) {
        return null;
    }
    $pdo->exec("ALTER TABLE `$table` ADD $definition");
    return "$table.$indexName";
}

function ensureForeignKey(PDO $pdo, string $table, string $constraint, string $definition): ?string
{
    if (!tableExists($pdo, $table) || hasForeignKey($pdo, $table, $constraint)) {
        return null;
    }
    $pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `$constraint` $definition");
    return "$table.$constraint";
}

$actions = [];

// Collapse duplicate accounts. Keep the highest ID, which is the row the app
// currently authenticates against (Studimate's admin account is id 4).
$removed = dedupeByKeys($pdo, 'users', ['email'], 'id DESC');
if ($removed) {
    $actions[] = "users: removed $removed duplicate account(s)";
}

// Prepare every table before its unique key is created.
$uniqueKeys = [
    ['knowledge_chunks', ['user_id', 'content_hash'], 'id DESC'],
    ['lesson_chunks', ['lesson_id', 'source_version', 'chunk_index'], 'id DESC'],
    ['document_chunks', ['document_id', 'chunk_index'], 'id DESC'],
    ['lesson_embeddings', ['lesson_id', 'source_hash', 'model'], 'id DESC'],
    ['study_tools', ['lesson_id', 'type', 'source_version', 'generation_key'], 'generated_at DESC, id DESC'],
    ['study_tool_reports', ['user_id', 'lesson_id', 'tool_type', 'item_index'], 'created_at DESC, id DESC'],
    ['review_schedule', ['user_id', 'lesson_id'], 'updated_at DESC, id DESC'],
    ['recommendations', ['user_id', 'lesson_id'], 'created_at DESC, id DESC'],
    ['micro_units', ['lesson_id', 'source_version', 'count_mode', 'unit_count'], 'generated_at DESC, id DESC'],
    ['micro_progress', ['user_id', 'lesson_id', 'source_version', 'count_mode', 'unit_count', 'unit_index'], 'is_correct DESC, attempts DESC, completed_at DESC, id DESC'],
    ['evaluations', ['user_id'], 'updated_at DESC, id DESC'],
];
foreach ($uniqueKeys as $entry) {
    $removed = dedupeByKeys($pdo, $entry[0], $entry[1], $entry[2]);
    if ($removed) {
        $actions[] = "{$entry[0]}: removed $removed duplicate row(s)";
    }
}

// Give every surrogate id a unique, non-zero value before keys are added.
$idTables = $pdo->query(
    "SELECT table_name FROM information_schema.columns
     WHERE table_schema=DATABASE() AND column_name='id'
     ORDER BY table_name"
)->fetchAll(PDO::FETCH_COLUMN);
foreach ($idTables as $table) {
    $changed = reassignBrokenIds($pdo, $table);
    if ($changed) {
        $actions[] = "$table: reassigned $changed broken id(s)";
    }
}

foreach ($idTables as $table) {
    $change = ensureIdPrimaryKey($pdo, $table);
    if ($change !== '') {
        $actions[] = $change;
    }
}

$indexes = [
    ['users', 'email', 'UNIQUE KEY `email` (`email`)'],
    ['users', 'unique_unsubscribe_token', 'UNIQUE KEY `unique_unsubscribe_token` (`unsubscribe_token`)'],
    ['users', 'idx_users_course_created', 'KEY `idx_users_course_created` (`course`, `created_at`)'],
    ['documents', 'document_user_content', 'KEY `document_user_content` (`user_id`, `extracted_content_hash`)'],
    ['knowledge_chunks', 'unique_user_knowledge_chunk', 'UNIQUE KEY `unique_user_knowledge_chunk` (`user_id`, `content_hash`)'],
    ['lesson_chunks', 'unique_lesson_version_chunk', 'UNIQUE KEY `unique_lesson_version_chunk` (`lesson_id`, `source_version`, `chunk_index`)'],
    ['lesson_chunks', 'lesson_knowledge_chunk', 'KEY `lesson_knowledge_chunk` (`knowledge_chunk_id`)'],
    ['document_chunks', 'unique_document_chunk', 'UNIQUE KEY `unique_document_chunk` (`document_id`, `chunk_index`)'],
    ['document_chunks', 'document_knowledge_chunk', 'KEY `document_knowledge_chunk` (`knowledge_chunk_id`)'],
    ['lesson_embeddings', 'unique_lesson_embedding', 'UNIQUE KEY `unique_lesson_embedding` (`lesson_id`, `source_hash`, `model`)'],
    ['lesson_embeddings', 'idx_lesson_embedding_model_source', 'KEY `idx_lesson_embedding_model_source` (`model`, `source_hash`)'],
    ['lessons', 'idx_lesson_topic_group', 'KEY `idx_lesson_topic_group` (`topic_group_id`)'],
    ['study_tools', 'lesson_id_idx', 'KEY `lesson_id_idx` (`lesson_id`)'],
    ['study_tools', 'unique_study_tool_generation', 'UNIQUE KEY `unique_study_tool_generation` (`lesson_id`, `type`, `source_version`, `generation_key`)'],
    ['study_tool_reports', 'unique_study_tool_report', 'UNIQUE KEY `unique_study_tool_report` (`user_id`, `lesson_id`, `tool_type`, `item_index`)'],
    ['study_tool_reports', 'study_tool_report_lesson', 'KEY `study_tool_report_lesson` (`lesson_id`, `tool_type`)'],
    ['quiz_results', 'quiz_retake_lookup', 'KEY `quiz_retake_lookup` (`user_id`, `lesson_id`, `completed_at`)'],
    ['quiz_results', 'idx_quiz_lesson_completed', 'KEY `idx_quiz_lesson_completed` (`lesson_id`, `completed_at`, `id`)'],
    ['review_schedule', 'unique_schedule', 'UNIQUE KEY `unique_schedule` (`user_id`, `lesson_id`)'],
    ['recommendations', 'unique_rec', 'UNIQUE KEY `unique_rec` (`user_id`, `lesson_id`)'],
    ['micro_units', 'unique_micro_lesson_version_count', 'UNIQUE KEY `unique_micro_lesson_version_count` (`lesson_id`, `source_version`, `count_mode`, `unit_count`)'],
    ['micro_progress', 'unique_micro_progress_count', 'UNIQUE KEY `unique_micro_progress_count` (`user_id`, `lesson_id`, `source_version`, `count_mode`, `unit_count`, `unit_index`)'],
    ['micro_progress', 'idx_micro_lesson_completed', 'KEY `idx_micro_lesson_completed` (`lesson_id`, `source_version`, `count_mode`, `unit_count`, `completed_at`)'],
    ['evaluations', 'unique_evaluation_user', 'UNIQUE KEY `unique_evaluation_user` (`user_id`)'],
];
foreach ($indexes as $index) {
    try {
        $added = ensureIndex($pdo, $index[0], $index[1], $index[2]);
        if ($added !== null) {
            $actions[] = "index: $added";
        }
    } catch (Throwable $error) {
        $actions[] = "index FAILED: {$index[0]}.{$index[1]} - " . $error->getMessage();
    }
}

$foreignKeys = [
    ['subjects', 'fk_subjects_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['lessons', 'fk_lessons_subject', 'FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE'],
    ['lessons', 'fk_lessons_topic_group', 'FOREIGN KEY (`topic_group_id`) REFERENCES `content_topic_groups`(`id`) ON DELETE SET NULL'],
    ['documents', 'fk_documents_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['documents', 'fk_documents_subject', 'FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE'],
    ['documents', 'fk_documents_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE SET NULL'],
    ['knowledge_chunks', 'fk_knowledge_chunks_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['lesson_chunks', 'fk_lesson_chunks_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['lesson_chunks', 'fk_lesson_chunks_knowledge', 'FOREIGN KEY (`knowledge_chunk_id`) REFERENCES `knowledge_chunks`(`id`) ON DELETE RESTRICT'],
    ['document_chunks', 'fk_document_chunks_document', 'FOREIGN KEY (`document_id`) REFERENCES `documents`(`id`) ON DELETE CASCADE'],
    ['document_chunks', 'fk_document_chunks_knowledge', 'FOREIGN KEY (`knowledge_chunk_id`) REFERENCES `knowledge_chunks`(`id`) ON DELETE RESTRICT'],
    ['lesson_embeddings', 'fk_lesson_embeddings_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['study_tools', 'fk_study_tools_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['study_tool_reports', 'fk_study_tool_reports_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['study_tool_reports', 'fk_study_tool_reports_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['combined_study_tools', 'fk_combined_study_tools_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['quiz_results', 'fk_quiz_results_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['quiz_results', 'fk_quiz_results_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['review_schedule', 'fk_review_schedule_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['review_schedule', 'fk_review_schedule_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['recommendations', 'fk_recommendations_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['recommendations', 'fk_recommendations_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['micro_units', 'fk_micro_units_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['micro_progress', 'fk_micro_progress_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['micro_progress', 'fk_micro_progress_lesson', 'FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE'],
    ['evaluations', 'fk_evaluations_user', 'FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE'],
    ['evaluation_scores', 'fk_evaluation_scores_evaluation', 'FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations`(`id`) ON DELETE CASCADE'],
];
foreach ($foreignKeys as $foreignKey) {
    try {
        $added = ensureForeignKey($pdo, $foreignKey[0], $foreignKey[1], $foreignKey[2]);
        if ($added !== null) {
            $actions[] = "foreign key: $added";
        }
    } catch (Throwable $error) {
        $actions[] = "foreign key FAILED: {$foreignKey[0]}.{$foreignKey[1]} - " . $error->getMessage();
    }
}

echo "Remaining database ID/schema repair complete.\n";
foreach ($actions as $action) {
    echo " - $action\n";
}
