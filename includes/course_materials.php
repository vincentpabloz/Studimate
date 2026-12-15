<?php

require_once __DIR__ . '/course_helpers.php';

const COURSE_MATERIAL_CACHE_TTL = 600;
const COURSE_MATERIAL_CACHE_MAX_ITEMS = 24;
const COURSE_MATERIAL_LOCK_TIMEOUT = 600;

function courseMaterialProgramKey(string $course, ?string $courseOther = null): string
{
    $normalizedCourse = mb_strtolower(preg_replace('/\s+/u', ' ', trim($course)) ?? '');
    $canonicalCourse = null;
    foreach (STUDIMATE_COURSES as $courseOption) {
        if (mb_strtolower($courseOption) === $normalizedCourse) {
            $canonicalCourse = $courseOption;
            break;
        }
    }
    $label = preg_replace('/\s+/u', ' ', trim(studimateCourseLabel($canonicalCourse ?? $course, $courseOther)));
    $normalized = mb_strtolower($label ?? '');
    if ($normalized === '') {
        throw new InvalidArgumentException('A program must be selected before storing study materials.');
    }
    return hash('sha256', $normalized);
}

function courseMaterialProgramKeyForSubject(PDO $pdo, int $subjectId): string
{
    static $programKeys = [];
    if ($subjectId < 1) {
        throw new InvalidArgumentException('A valid subject is required to resolve the student program.');
    }
    if (isset($programKeys[$subjectId])) {
        return $programKeys[$subjectId];
    }
    $query = $pdo->prepare('
        SELECT u.course,u.course_other
        FROM subjects s
        JOIN users u ON u.id=s.user_id
        WHERE s.id=?
    ');
    $query->execute([$subjectId]);
    $profile = $query->fetch();
    if (!$profile) {
        throw new RuntimeException('Could not resolve the program for this course.');
    }
    $programKeys[$subjectId] = courseMaterialProgramKey((string)$profile['course'], $profile['course_other']);
    return $programKeys[$subjectId];
}

function courseMaterialOptionsForSubject(PDO $pdo, int $subjectId, array $options): array
{
    $options['program_key'] = courseMaterialProgramKeyForSubject($pdo, $subjectId);
    return $options;
}

function courseMaterialType(string $type): string
{
    $types = [
        'reviewer' => 'reviewer',
        'summary' => 'summary',
        'explanation' => 'summary',
        'quiz' => 'quiz',
        'flashcards' => 'flashcards',
        'flashcard' => 'flashcards',
        'microlearning' => 'microlearning',
    ];
    if (!isset($types[$type])) {
        throw new InvalidArgumentException('Unsupported course material type.');
    }
    return $types[$type];
}

function courseMaterialContentKey(int $courseId, int $topicId, string $type, array $options): string
{
    if ($courseId < 1 || $topicId < 1) {
        throw new InvalidArgumentException('Course and topic IDs must be positive.');
    }
    $programKey = (string)($options['program_key'] ?? '');
    if (!preg_match('/^[a-f0-9]{64}$/i', $programKey)) {
        throw new InvalidArgumentException('A valid program key is required to build a material key.');
    }
    $materialOptions = $options;
    unset($materialOptions['source_hash'], $materialOptions['source_version'], $materialOptions['variant'], $materialOptions['program_key']);
    $identity = [
        'program_key' => $programKey,
        'type' => courseMaterialType($type),
        'source_hash' => (string)($options['source_hash'] ?? ''),
        'difficulty' => (string)($options['difficulty'] ?? 'standard'),
        'language' => (string)($options['language'] ?? 'auto'),
        'variant' => $options['variant'] ?? [],
        'options' => $materialOptions,
    ];
    return hash('sha256', json_encode($identity, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
}

function courseMaterialVariantKey(array $options): string
{
    return hash('sha256', json_encode($options['variant'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
}

function courseMaterialCacheAvailable(): bool
{
    return function_exists('apcu_fetch') && function_exists('apcu_store') && function_exists('apcu_delete')
        && (!function_exists('apcu_enabled') || apcu_enabled());
}

function courseMaterialCacheRead(string $key): mixed
{
    if (!courseMaterialCacheAvailable()) {
        return null;
    }
    $success = false;
    $value = apcu_fetch($key, $success);
    return $success ? $value : null;
}

function courseMaterialCacheWrite(string $key, mixed $value): void
{
    if (courseMaterialCacheAvailable()) {
        apcu_store($key, $value, COURSE_MATERIAL_CACHE_TTL);
    }
}

function courseMaterialCacheBucketPut(string $key, string $itemKey, array $value, int $limit): void
{
    $bucket = courseMaterialCacheRead($key);
    if (!is_array($bucket)) {
        $bucket = [];
    }
    unset($bucket[$itemKey]);
    $bucket[$itemKey] = $value;
    if (count($bucket) > $limit) {
        $bucket = array_slice($bucket, -$limit, null, true);
    }
    courseMaterialCacheWrite($key, $bucket);
}

function courseMaterialInvalidate(string $programKey): void
{
    if (!preg_match('/^[a-f0-9]{64}$/i', $programKey) || !courseMaterialCacheAvailable()) {
        return;
    }
    apcu_delete('materials:program:' . $programKey);
    apcu_delete('materials:index:program:' . $programKey);
}

function courseMaterialCacheStore(PDO $pdo, int $courseId, int $topicId, string $type, array $options, string $content, int $version = 1): void
{
    $options = courseMaterialOptionsForSubject($pdo, $courseId, $options);
    $programKey = $options['program_key'];
    $contentKey = courseMaterialContentKey($courseId, $topicId, $type, $options);
    $cache = $pdo->prepare('
        INSERT INTO course_material_cache (course_id,topic_id,program_key,material_type,content_key,source_hash,source_version,content,expires_at)
        VALUES (?,?,?,?,?,?,?,?,DATE_ADD(CURRENT_TIMESTAMP,INTERVAL ? SECOND))
        ON DUPLICATE KEY UPDATE
            course_id=VALUES(course_id),
            topic_id=VALUES(topic_id),
            program_key=VALUES(program_key),
            material_type=VALUES(material_type),
            source_hash=VALUES(source_hash),
            source_version=VALUES(source_version),
            content=VALUES(content),
            expires_at=VALUES(expires_at),
            updated_at=CURRENT_TIMESTAMP
    ');
    $cache->execute([
        $courseId,
        $topicId,
        $programKey,
        courseMaterialType($type),
        $contentKey,
        (string)($options['source_hash'] ?? ''),
        max(1, (int)($options['source_version'] ?? 1)),
        $content,
        COURSE_MATERIAL_CACHE_TTL,
    ]);
    $idQuery = $pdo->prepare('SELECT id FROM course_material_cache WHERE program_key=? AND content_key=?');
    $idQuery->execute([$programKey, $contentKey]);
    $materialId = (int)$idQuery->fetchColumn();
    courseMaterialRegister($pdo, $courseId, $topicId, $type, $options, 'course_material_cache', $materialId, $version);
    $versionQuery = $pdo->prepare('SELECT version FROM course_material_index WHERE program_key=? AND content_key=?');
    $versionQuery->execute([$programKey, $contentKey]);
    $version = max(1, (int)$versionQuery->fetchColumn());

    $pdo->exec("DELETE idx
        FROM course_material_index idx
        LEFT JOIN course_material_cache cache ON cache.id=idx.material_id AND cache.course_id=idx.course_id
        WHERE idx.storage_table='course_material_cache'
          AND (cache.id IS NULL OR cache.expires_at<=CURRENT_TIMESTAMP)");
    $pdo->exec('DELETE FROM course_material_cache WHERE expires_at<=CURRENT_TIMESTAMP');
    $recent = $pdo->prepare('SELECT id FROM course_material_cache WHERE program_key=? ORDER BY updated_at DESC,id DESC');
    $recent->execute([$programKey]);
    $ids = array_map('intval', $recent->fetchAll(PDO::FETCH_COLUMN));
    if (count($ids) > COURSE_MATERIAL_CACHE_MAX_ITEMS) {
        $keep = array_slice($ids, 0, COURSE_MATERIAL_CACHE_MAX_ITEMS);
        $placeholders = implode(',', array_fill(0, count($keep), '?'));
        $deleteIndex = $pdo->prepare('DELETE FROM course_material_index WHERE program_key=? AND storage_table=? AND material_id NOT IN (' . $placeholders . ')');
        $deleteIndex->execute(array_merge([$programKey, 'course_material_cache'], $keep));
        $delete = $pdo->prepare('DELETE FROM course_material_cache WHERE program_key=? AND id NOT IN (' . $placeholders . ')');
        $delete->execute(array_merge([$programKey], $keep));
    }
    courseMaterialCacheBucketPut('materials:program:' . $programKey, $contentKey, [
        'id' => $materialId,
        'content' => $content,
        'version' => $version,
        'content_key' => $contentKey,
        'storage_table' => 'course_material_cache',
        'course_id' => $courseId,
        'topic_id' => $topicId,
    ], COURSE_MATERIAL_CACHE_MAX_ITEMS);
}

function courseMaterialAcquireLock(PDO $pdo, string $contentKey): string
{
    $lockName = 'studimate-material-' . substr($contentKey, 0, 40);
    $lock = $pdo->prepare('SELECT GET_LOCK(?,?)');
    $lock->execute([$lockName, COURSE_MATERIAL_LOCK_TIMEOUT]);
    if ((int)$lock->fetchColumn() !== 1) {
        throw new RuntimeException('This material is being generated by another request. Please try again.');
    }
    return $lockName;
}

function courseMaterialReleaseLock(PDO $pdo, string $lockName): void
{
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
}

function courseMaterialRegister(
    PDO $pdo,
    int $courseId,
    int $topicId,
    string $type,
    array $options,
    string $storageTable,
    int $materialId,
    int $version = 1
): string {
    if (!in_array($storageTable, ['study_tools', 'micro_units', 'course_material_cache'], true) || $materialId < 1) {
        throw new InvalidArgumentException('Invalid course material storage reference.');
    }
    $options = courseMaterialOptionsForSubject($pdo, $courseId, $options);
    $programKey = $options['program_key'];
    $type = courseMaterialType($type);
    $contentKey = courseMaterialContentKey($courseId, $topicId, $type, $options);
    $sourceHash = (string)($options['source_hash'] ?? '');
    $sourceVersion = max(1, (int)($options['source_version'] ?? 1));
    $variantKey = courseMaterialVariantKey($options);
    $query = $pdo->prepare("
        INSERT INTO course_material_index
            (course_id,topic_id,program_key,material_type,content_key,storage_table,material_id,source_hash,source_version,variant_key,version)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
            course_id=VALUES(course_id),
            topic_id=VALUES(topic_id),
            program_key=VALUES(program_key),
            storage_table=VALUES(storage_table),
            material_id=VALUES(material_id),
            source_hash=VALUES(source_hash),
            source_version=VALUES(source_version),
            variant_key=VALUES(variant_key),
            version=CASE
                WHEN course_material_index.storage_table='course_material_cache'
                    AND VALUES(storage_table) IN ('study_tools','micro_units')
                THEN course_material_index.version
                ELSE course_material_index.version+1
            END,
            updated_at=CURRENT_TIMESTAMP
    ");
    $query->execute([$courseId, $topicId, $programKey, $type, $contentKey, $storageTable, $materialId, $sourceHash, $sourceVersion, $variantKey, max(1, $version)]);
    courseMaterialInvalidate($programKey);
    return $contentKey;
}

function courseMaterialLoadIndexedContent(PDO $pdo, array $entry): ?string
{
    $table = (string)($entry['storage_table'] ?? '');
    $materialId = (int)($entry['material_id'] ?? 0);
    $topicId = (int)($entry['topic_id'] ?? 0);
    $sourceHash = (string)($entry['source_hash'] ?? '');
    $sourceVersion = (int)($entry['source_version'] ?? 0);
    if ($materialId < 1 || $topicId < 1 || !in_array($table, ['study_tools', 'micro_units', 'course_material_cache'], true)) {
        return null;
    }
    if ($table === 'study_tools') {
        $query = $pdo->prepare('SELECT st.content FROM study_tools st JOIN lessons l ON l.id=st.lesson_id WHERE st.id=? AND st.lesson_id=? AND l.subject_id=? AND st.source_hash=? AND st.source_version=?');
        $query->execute([$materialId, $topicId, (int)($entry['course_id'] ?? 0), $sourceHash, $sourceVersion]);
        $content = $query->fetchColumn();
        return $content === false ? null : (string)$content;
    }
    if ($table === 'course_material_cache') {
        $query = $pdo->prepare('SELECT content FROM course_material_cache WHERE id=? AND course_id=? AND topic_id=? AND material_type=? AND source_hash=? AND source_version=? AND expires_at>CURRENT_TIMESTAMP');
        $query->execute([$materialId, (int)($entry['course_id'] ?? 0), $topicId, (string)$entry['material_type'], $sourceHash, $sourceVersion]);
        $content = $query->fetchColumn();
        if ($content !== false) {
            $touch = $pdo->prepare('UPDATE course_material_cache SET updated_at=CURRENT_TIMESTAMP WHERE id=? AND course_id=?');
            $touch->execute([$materialId, (int)($entry['course_id'] ?? 0)]);
        }
        return $content === false ? null : (string)$content;
    }
    $query = $pdo->prepare('SELECT mu.units FROM micro_units mu JOIN lessons l ON l.id=mu.lesson_id WHERE mu.id=? AND mu.lesson_id=? AND l.subject_id=? AND mu.source_hash=? AND mu.source_version=?');
    $query->execute([$materialId, $topicId, (int)($entry['course_id'] ?? 0), $sourceHash, $sourceVersion]);
    $content = $query->fetchColumn();
    return $content === false ? null : (string)$content;
}

function courseMaterialFind(
    PDO $pdo,
    int $courseId,
    int $topicId,
    string $type,
    array $options
): ?array {
    $options = courseMaterialOptionsForSubject($pdo, $courseId, $options);
    $programKey = $options['program_key'];
    $type = courseMaterialType($type);
    $contentKey = courseMaterialContentKey($courseId, $topicId, $type, $options);
    $cacheKey = 'materials:program:' . $programKey;
    $cachedMaterials = courseMaterialCacheRead($cacheKey);
    if (is_array($cachedMaterials) && isset($cachedMaterials[$contentKey])) {
        courseMaterialCacheBucketPut($cacheKey, $contentKey, $cachedMaterials[$contentKey], COURSE_MATERIAL_CACHE_MAX_ITEMS);
        return $cachedMaterials[$contentKey];
    }

    $cachedIndex = courseMaterialCacheRead('materials:index:program:' . $programKey);
    $entry = is_array($cachedIndex) ? ($cachedIndex[$contentKey] ?? null) : null;
    if (!is_array($entry)) {
        $query = $pdo->prepare('
            SELECT course_id,topic_id,program_key,material_type,content_key,storage_table,material_id,source_hash,source_version,version,created_at,updated_at
            FROM course_material_index
            WHERE program_key=? AND material_type=? AND content_key=?
            LIMIT 1
        ');
        $query->execute([$programKey, $type, $contentKey]);
        $entry = $query->fetch() ?: null;
        if ($entry) {
            courseMaterialCacheBucketPut('materials:index:program:' . $programKey, $contentKey, $entry, 256);
        }
    }
    if (!$entry) {
        return null;
    }
    $content = courseMaterialLoadIndexedContent($pdo, $entry);
    if ($content === null) {
        return null;
    }
    $result = [
        'id' => (int)$entry['material_id'],
        'content' => $content,
        'version' => (int)$entry['version'],
        'content_key' => $contentKey,
        'storage_table' => (string)$entry['storage_table'],
        'course_id' => (int)$entry['course_id'],
        'topic_id' => (int)$entry['topic_id'],
    ];
    courseMaterialCacheBucketPut($cacheKey, $contentKey, $result, COURSE_MATERIAL_CACHE_MAX_ITEMS);
    return $result;
}

function courseMaterialFindLatest(
    PDO $pdo,
    int $courseId,
    string $type,
    string $sourceHash,
    array $variant
): ?array {
    $options = courseMaterialOptionsForSubject($pdo, $courseId, ['source_hash' => $sourceHash, 'variant' => $variant]);
    $programKey = $options['program_key'];
    $type = courseMaterialType($type);
    $variantKey = courseMaterialVariantKey(['variant' => $variant]);
    $query = $pdo->prepare('
        SELECT course_id,topic_id,program_key,material_type,content_key,storage_table,material_id,source_hash,source_version,version,created_at,updated_at
        FROM course_material_index
        WHERE program_key=? AND material_type=? AND source_hash=? AND variant_key=?
        ORDER BY updated_at DESC,material_id DESC
        LIMIT 1
    ');
    $query->execute([$programKey, $type, $sourceHash, $variantKey]);
    $entry = $query->fetch();
    if (!$entry) {
        return null;
    }
    $contentKey = (string)$entry['content_key'];
    $cachedMaterials = courseMaterialCacheRead('materials:program:' . $programKey);
    if (is_array($cachedMaterials) && isset($cachedMaterials[$contentKey])) {
        courseMaterialCacheBucketPut('materials:program:' . $programKey, $contentKey, $cachedMaterials[$contentKey], COURSE_MATERIAL_CACHE_MAX_ITEMS);
        return $cachedMaterials[$contentKey];
    }
    $content = courseMaterialLoadIndexedContent($pdo, $entry);
    if ($content === null) {
        return null;
    }
    $result = [
        'id' => (int)$entry['material_id'],
        'content' => $content,
        'version' => (int)$entry['version'],
        'content_key' => $contentKey,
        'storage_table' => (string)$entry['storage_table'],
        'course_id' => (int)$entry['course_id'],
        'topic_id' => (int)$entry['topic_id'],
    ];
    courseMaterialCacheBucketPut('materials:program:' . $programKey, $contentKey, $result, COURSE_MATERIAL_CACHE_MAX_ITEMS);
    courseMaterialCacheBucketPut('materials:index:program:' . $programKey, $contentKey, $entry, 256);
    return $result;
}

function getOrGenerateMaterial(
    PDO $pdo,
    int $courseId,
    int $topicId,
    string $type,
    array $options,
    callable $generator,
    callable $saveGenerated,
    bool $forceRegenerate = false
): array {
    $options = courseMaterialOptionsForSubject($pdo, $courseId, $options);
    $type = courseMaterialType($type);
    $contentKey = courseMaterialContentKey($courseId, $topicId, $type, $options);
    if (!$forceRegenerate) {
        $cached = courseMaterialFind($pdo, $courseId, $topicId, $type, $options);
        if ($cached) {
            return ['content' => $cached['content'], 'cached' => true, 'version' => $cached['version']];
        }
    }

    $lockName = courseMaterialAcquireLock($pdo, $contentKey);
    try {
        if (!$forceRegenerate) {
            $cached = courseMaterialFind($pdo, $courseId, $topicId, $type, $options);
            if ($cached) {
                return ['content' => $cached['content'], 'cached' => true, 'version' => $cached['version']];
            }
        }
        $content = $generator();
        if ($content === null || $content === false || $content === '') {
            return ['content' => null, 'cached' => false, 'version' => 0];
        }
        $saved = $saveGenerated($content);
        if (!is_array($saved) || empty($saved['storage_table']) || empty($saved['material_id'])) {
            throw new RuntimeException('Generated material could not be saved to course storage.');
        }
        if (empty($saved['already_registered'])) {
            courseMaterialRegister(
                $pdo,
                $courseId,
                $topicId,
                $type,
                $options,
                (string)$saved['storage_table'],
                (int)$saved['material_id'],
                (int)($saved['version'] ?? 1)
            );
        }
        $versionQuery = $pdo->prepare('SELECT version FROM course_material_index WHERE program_key=? AND material_type=? AND content_key=?');
        $versionQuery->execute([$options['program_key'], $type, $contentKey]);
        $materialVersion = (int)$versionQuery->fetchColumn();
        if ($materialVersion < 1) {
            throw new RuntimeException('The generated material index entry could not be verified.');
        }
        $savedResult = [
            'id' => (int)$saved['material_id'],
            'content' => $content,
            'version' => $materialVersion,
            'content_key' => $contentKey,
        ];
        courseMaterialCacheBucketPut('materials:program:' . $options['program_key'], $contentKey, $savedResult, COURSE_MATERIAL_CACHE_MAX_ITEMS);
        return ['content' => $content, 'cached' => false, 'version' => $savedResult['version']];
    } finally {
        courseMaterialReleaseLock($pdo, $lockName);
    }
}
