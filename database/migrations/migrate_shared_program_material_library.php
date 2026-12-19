<?php
// Run once from the project root: php database/migrations/migrate_shared_program_material_library.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/course_materials.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS program_material_library (
    program_key CHAR(64) NOT NULL,
    content_key CHAR(64) NOT NULL,
    material_type VARCHAR(32) NOT NULL,
    source_hash CHAR(64) NOT NULL DEFAULT '',
    variant_key CHAR(64) NOT NULL,
    content LONGTEXT NOT NULL,
    version INT NOT NULL DEFAULT 1,
    source_words INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (program_key,content_key),
    KEY idx_program_material_library_lookup (program_key,material_type,source_hash,variant_key)
)");

$insert = $pdo->prepare('
    INSERT IGNORE INTO program_material_library
        (program_key,content_key,material_type,source_hash,variant_key,content,version)
    VALUES (?,?,?,?,?,?,?)
');
$copied = 0;

$studyRows = $pdo->query("
    SELECT st.id,st.type,st.content,st.generation_key,st.source_hash,st.source_version,st.generated_at,
           l.id AS topic_id,l.version AS lesson_version,l.content_hash,
           s.id AS course_id,u.major
    FROM study_tools st
    JOIN lessons l ON l.id=st.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
    ORDER BY st.generated_at DESC,st.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($studyRows as $row) {
    $options = [
        'program_key' => courseMaterialProgramKey((string)$row['major']),
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => max(1, (int)($row['source_version'] ?: $row['lesson_version'])),
        'generation_key' => (string)$row['generation_key'],
        'language' => 'auto',
    ];
    $type = courseMaterialType((string)$row['type']);
    $insert->execute([
        $options['program_key'],
        courseMaterialContentKey((int)$row['course_id'], (int)$row['topic_id'], $type, $options),
        $type,
        $options['source_hash'],
        courseMaterialVariantKey($options),
        (string)$row['content'],
        1,
    ]);
    $copied += $insert->rowCount();
}

$microRows = $pdo->query("
    SELECT mu.id,mu.units,mu.source_hash,mu.source_version,mu.count_mode,mu.generated_at,
           l.id AS topic_id,l.version AS lesson_version,l.content_hash,
           s.id AS course_id,u.major
    FROM micro_units mu
    JOIN lessons l ON l.id=mu.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
    ORDER BY mu.generated_at DESC,mu.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($microRows as $row) {
    $options = [
        'program_key' => courseMaterialProgramKey((string)$row['major']),
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => max(1, (int)($row['source_version'] ?: $row['lesson_version'])),
        'variant' => ['count_mode' => (string)$row['count_mode']],
    ];
    $type = 'microlearning';
    $insert->execute([
        $options['program_key'],
        courseMaterialContentKey((int)$row['course_id'], (int)$row['topic_id'], $type, $options),
        $type,
        $options['source_hash'],
        courseMaterialVariantKey($options),
        (string)$row['units'],
        1,
    ]);
    $copied += $insert->rowCount();
}

$cacheRows = $pdo->query("
    SELECT cache.program_key,cache.content_key,cache.material_type,cache.source_hash,cache.content,
           idx.variant_key,idx.version AS material_version,users.major
    FROM course_material_cache cache
    JOIN course_material_index idx
      ON idx.storage_table='course_material_cache'
     AND idx.course_id=cache.course_id
     AND idx.topic_id=cache.topic_id
     AND idx.material_id=cache.id
     AND idx.program_key=cache.program_key
     AND idx.content_key=cache.content_key
    JOIN subjects ON subjects.id=cache.course_id
    JOIN users ON users.id=subjects.user_id
    WHERE cache.expires_at>CURRENT_TIMESTAMP
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($cacheRows as $row) {
    $programKey = courseMaterialProgramKey((string)$row['major']);
    if (!hash_equals($programKey, (string)$row['program_key'])) {
        continue;
    }
    $insert->execute([
        $programKey,
        (string)$row['content_key'],
        courseMaterialType((string)$row['material_type']),
        (string)$row['source_hash'],
        (string)$row['variant_key'],
        (string)$row['content'],
        max(1, (int)$row['material_version']),
    ]);
    $copied += $insert->rowCount();
}

echo 'Shared program material library ready (' . $copied . " existing materials copied).\n";
