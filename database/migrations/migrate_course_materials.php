<?php
// Run once from the project root: php database/migrations/migrate_course_materials.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/course_materials.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS course_material_index (
    course_id INT NOT NULL,
    topic_id INT NOT NULL,
    program_key CHAR(64) NOT NULL,
    material_type VARCHAR(32) NOT NULL,
    content_key CHAR(64) NOT NULL,
    storage_table ENUM('study_tools','micro_units','course_material_cache') NOT NULL,
    material_id BIGINT NOT NULL,
    source_hash CHAR(64) NOT NULL DEFAULT '',
    source_version INT NOT NULL DEFAULT 1,
    variant_key CHAR(64) NOT NULL,
    version INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (course_id,content_key),
    UNIQUE KEY unique_program_material_content (program_key,content_key),
    KEY idx_course_topic_type_key (course_id,topic_id,material_type,content_key),
    KEY idx_course_topic_type_version (course_id,topic_id,material_type,source_hash,source_version,variant_key),
    KEY idx_course_material_ref (storage_table,material_id),
    CONSTRAINT fk_course_material_course FOREIGN KEY (course_id) REFERENCES subjects(id) ON DELETE CASCADE,
    CONSTRAINT fk_course_material_topic FOREIGN KEY (topic_id) REFERENCES lessons(id) ON DELETE CASCADE
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS course_material_cache (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    topic_id INT NOT NULL,
    program_key CHAR(64) NOT NULL,
    material_type VARCHAR(32) NOT NULL,
    content_key CHAR(64) NOT NULL,
    source_hash CHAR(64) NOT NULL DEFAULT '',
    source_version INT NOT NULL DEFAULT 1,
    content LONGTEXT NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_program_material_cache (program_key,content_key),
    KEY idx_program_material_cache_lru (program_key,updated_at,id),
    KEY idx_course_material_cache_expiry (expires_at),
    CONSTRAINT fk_course_material_cache_course FOREIGN KEY (course_id) REFERENCES subjects(id) ON DELETE CASCADE,
    CONSTRAINT fk_course_material_cache_topic FOREIGN KEY (topic_id) REFERENCES lessons(id) ON DELETE CASCADE
)");

$pdo->exec("UPDATE study_tools st
    JOIN lessons l ON l.id=st.lesson_id
    SET st.source_hash=COALESCE(NULLIF(st.source_hash,''),l.content_hash),
        st.source_version=COALESCE(st.source_version,l.version)
    WHERE st.source_hash IS NULL OR st.source_hash='' OR st.source_version IS NULL OR st.source_version<1");
$pdo->exec("UPDATE micro_units mu
    JOIN lessons l ON l.id=mu.lesson_id
    SET mu.source_hash=COALESCE(NULLIF(mu.source_hash,''),l.content_hash)
    WHERE mu.source_hash IS NULL OR mu.source_hash=''");

$studyRows = $pdo->query("
    SELECT st.id,st.type,st.generation_key,st.source_hash,st.source_version,
           l.id AS topic_id,l.version AS lesson_version,l.content_hash,
           s.id AS course_id,u.course,u.course_other
    FROM study_tools st
    JOIN lessons l ON l.id=st.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
")->fetchAll();
$insert = $pdo->prepare('
    INSERT IGNORE INTO course_material_index
        (course_id,topic_id,program_key,material_type,content_key,storage_table,material_id,source_hash,source_version,variant_key,version)
    VALUES (?,?,?,?,?,?,?,?,?,?,1)
');
foreach ($studyRows as $row) {
    $options = [
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => (int)($row['source_version'] ?: $row['lesson_version']),
        'generation_key' => (string)$row['generation_key'],
        'language' => 'auto',
        'program_key' => courseMaterialProgramKey((string)$row['course'], $row['course_other']),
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
")->fetchAll();
foreach ($microRows as $row) {
    $options = [
        'source_hash' => (string)($row['source_hash'] ?: $row['content_hash']),
        'source_version' => (int)($row['source_version'] ?: $row['lesson_version']),
        'variant' => ['count_mode' => (string)$row['count_mode']],
        'program_key' => courseMaterialProgramKey((string)$row['course'], $row['course_other']),
    ];
    $type = 'microlearning';
    $insert->execute([
        (int)$row['course_id'],
        (int)$row['topic_id'],
        $options['program_key'],
        $type,
        courseMaterialContentKey((int)$row['course_id'], (int)$row['topic_id'], $type, $options),
        'micro_units',
        (int)$row['id'],
        $options['source_hash'],
        $options['source_version'],
        courseMaterialVariantKey($options),
    ]);
}

echo 'Course material index ready (' . count($studyRows) . ' study outputs, ' . count($microRows) . " microlearning sets indexed).\n";
