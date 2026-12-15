<?php
// Run once from the project root: php database/migrations/migrate_program_materials.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/course_materials.php';

function programMaterialColumnExists(PDO $pdo, string $table, string $column): bool
{
    $query = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $query->execute([$column]);
    return (bool)$query->fetch();
}

function programMaterialIndexColumns(PDO $pdo, string $table, string $index): array
{
    $query = $pdo->prepare('
        SELECT COLUMN_NAME
        FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?
        ORDER BY SEQ_IN_INDEX
    ');
    $query->execute([$table, $index]);
    return array_map(static function (array $row): string {
        return (string)$row['COLUMN_NAME'];
    }, $query->fetchAll(PDO::FETCH_ASSOC));
}

$rebuildIndex = false;
if (!programMaterialColumnExists($pdo, 'course_material_index', 'program_key')) {
    $pdo->exec("ALTER TABLE course_material_index ADD COLUMN program_key CHAR(64) NOT NULL DEFAULT '' AFTER topic_id");
    $rebuildIndex = true;
}
if (!programMaterialIndexColumns($pdo, 'course_material_index', 'unique_program_material_content')) {
    $pdo->exec('ALTER TABLE course_material_index ADD UNIQUE KEY unique_program_material_content (program_key,content_key)');
    $rebuildIndex = true;
}

if (!programMaterialColumnExists($pdo, 'course_material_cache', 'program_key')) {
    $pdo->exec("ALTER TABLE course_material_cache ADD COLUMN program_key CHAR(64) NOT NULL DEFAULT '' AFTER topic_id");
    $rebuildIndex = true;
}
if (!programMaterialIndexColumns($pdo, 'course_material_cache', 'unique_program_material_cache')) {
    $pdo->exec('ALTER TABLE course_material_cache ADD UNIQUE KEY unique_program_material_cache (program_key,content_key)');
    $rebuildIndex = true;
}
if (!programMaterialIndexColumns($pdo, 'course_material_cache', 'idx_program_material_cache_lru')) {
    $pdo->exec('ALTER TABLE course_material_cache ADD KEY idx_program_material_cache_lru (program_key,updated_at,id)');
}

if (!$rebuildIndex) {
    echo "Program-partitioned material index is already ready.\n";
    exit;
}

$pdo->exec('DELETE FROM course_material_index');
$pdo->exec('DELETE FROM course_material_cache');
$pdo->exec("UPDATE study_tools st
    JOIN lessons l ON l.id=st.lesson_id
    SET st.source_hash=COALESCE(NULLIF(st.source_hash,''),l.content_hash),
        st.source_version=COALESCE(st.source_version,l.version)
    WHERE st.source_hash IS NULL OR st.source_hash='' OR st.source_version IS NULL OR st.source_version<1");
$pdo->exec("UPDATE micro_units mu
    JOIN lessons l ON l.id=mu.lesson_id
    SET mu.source_hash=COALESCE(NULLIF(mu.source_hash,''),l.content_hash)
    WHERE mu.source_hash IS NULL OR mu.source_hash=''");

$insert = $pdo->prepare('
    INSERT IGNORE INTO course_material_index
        (course_id,topic_id,program_key,material_type,content_key,storage_table,material_id,source_hash,source_version,variant_key,version)
    VALUES (?,?,?,?,?,?,?,?,?,?,1)
');

$studyRows = $pdo->query("
    SELECT st.id,st.type,st.generation_key,st.source_hash,st.source_version,
           l.id AS topic_id,l.version AS lesson_version,l.content_hash,
           s.id AS course_id,u.course,u.course_other
    FROM study_tools st
    JOIN lessons l ON l.id=st.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
")->fetchAll(PDO::FETCH_ASSOC);
foreach ($studyRows as $row) {
    $options = [
        'program_key' => courseMaterialProgramKey((string)$row['course'], $row['course_other']),
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => (int)($row['source_version'] ?: $row['lesson_version']),
        'generation_key' => (string)$row['generation_key'],
        'language' => 'auto',
    ];
    $type = courseMaterialType((string)$row['type']);
    $insert->execute([
        (int)$row['course_id'],
        (int)$row['topic_id'],
        $options['program_key'],
        $type,
        courseMaterialContentKey((int)$row['course_id'], (int)$row['topic_id'], $type, $options),
        'study_tools',
        (int)$row['id'],
        $options['source_hash'],
        $options['source_version'],
        courseMaterialVariantKey($options),
    ]);
}

$microRows = $pdo->query("
    SELECT mu.id,mu.source_hash,mu.source_version,mu.count_mode,
           l.id AS topic_id,l.version AS lesson_version,l.content_hash,
           s.id AS course_id,u.course,u.course_other
    FROM micro_units mu
    JOIN lessons l ON l.id=mu.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
")->fetchAll(PDO::FETCH_ASSOC);
foreach ($microRows as $row) {
    $options = [
        'program_key' => courseMaterialProgramKey((string)$row['course'], $row['course_other']),
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => (int)($row['source_version'] ?: $row['lesson_version']),
        'variant' => ['count_mode' => (string)$row['count_mode']],
    ];
    $insert->execute([
        (int)$row['course_id'],
        (int)$row['topic_id'],
        $options['program_key'],
        'microlearning',
        courseMaterialContentKey((int)$row['course_id'], (int)$row['topic_id'], 'microlearning', $options),
        'micro_units',
        (int)$row['id'],
        $options['source_hash'],
        $options['source_version'],
        courseMaterialVariantKey($options),
    ]);
}

echo 'Program material index ready (' . count($studyRows) . ' study outputs, ' . count($microRows) . " microlearning sets indexed).\n";
