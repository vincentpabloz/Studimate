<?php

require_once __DIR__ . '/embedding_helpers.php';

const COURSE_MATERIAL_CACHE_TTL = 600;
const COURSE_MATERIAL_CACHE_MAX_ITEMS = 24;
const COURSE_MATERIAL_LOCK_TIMEOUT = 600;
const COURSE_MATERIAL_SEMANTIC_THRESHOLD = 0.95;

function courseMaterialProgramKey(string $major): string
{
    $normalized = mb_strtolower(preg_replace('/\s+/u', ' ', trim($major)) ?? '');
    if ($normalized === '') {
        $normalized = 'not specified';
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
        SELECT u.major
        FROM subjects s
        JOIN users u ON u.id=s.user_id
        WHERE s.id=?
    ');
    $query->execute([$subjectId]);
    $profile = $query->fetch();
    if (!$profile) {
        throw new RuntimeException('Could not resolve the subject program.');
    }
    $programKeys[$subjectId] = courseMaterialProgramKey((string)$profile['major']);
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
        throw new InvalidArgumentException('Unsupported subject material type.');
    }
    return $types[$type];
}

function courseMaterialContentKey(int $courseId, int $topicId, string $type, array $options): string
{
    if ($courseId < 1 || $topicId < 1) {
        throw new InvalidArgumentException('Subject and topic IDs must be positive.');
    }
    return courseMaterialContentIdentityKey($type, $options);
}

function courseMaterialContentIdentityKey(string $type, array $options): string
{
    $programKey = (string)($options['program_key'] ?? '');
    if (!preg_match('/^[a-f0-9]{64}$/i', $programKey)) {
        throw new InvalidArgumentException('A valid program key is required to build a material key.');
    }
    $materialOptions = $options;
    unset($materialOptions['source_hash'], $materialOptions['source_version'], $materialOptions['source_words'], $materialOptions['variant'], $materialOptions['program_key']);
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

function courseMaterialSectionLengthCompatible(int $leftWords, int $rightWords): bool
{
    return $leftWords > 0
        && $rightWords > 0
        && min($leftWords, $rightWords) / max($leftWords, $rightWords) >= 0.85;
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

function courseMaterialLibraryStore(PDO $pdo, string $programKey, string $contentKey, string $type, array $options, string $content, int $version = 1): void
{
    $query = $pdo->prepare('
        INSERT INTO program_material_library
            (program_key,content_key,material_type,source_hash,variant_key,content,version,source_words)
        VALUES (?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
            material_type=VALUES(material_type),
            source_hash=VALUES(source_hash),
            variant_key=VALUES(variant_key),
            content=VALUES(content),
            version=GREATEST(version,VALUES(version)),
            source_words=VALUES(source_words),
            updated_at=CURRENT_TIMESTAMP
    ');
    $query->execute([
        $programKey,
        $contentKey,
        courseMaterialType($type),
        (string)($options['source_hash'] ?? ''),
        courseMaterialVariantKey($options),
        $content,
        max(1, $version),
        max(0, (int)($options['source_words'] ?? 0)),
    ]);
    courseMaterialInvalidate($programKey);
}

function courseMaterialLibraryFind(PDO $pdo, string $programKey, string $contentKey): ?array
{
    $query = $pdo->prepare('
        SELECT content,version
        FROM program_material_library
        WHERE program_key=? AND content_key=?
        LIMIT 1
    ');
    $query->execute([$programKey, $contentKey]);
    $material = $query->fetch();
    return $material ?: null;
}

function courseMaterialFindSemanticLibraryMatch(PDO $pdo, string $type, array $options): ?array
{
    if (!in_array($options['material_scope'] ?? 'whole', ['whole', 'section'], true)) {
        return null;
    }
    $programKey = (string)($options['program_key'] ?? '');
    $sourceHash = (string)($options['source_hash'] ?? '');
    $sourceWords = (int)($options['source_words'] ?? 0);
    if ($sourceHash === '' || $sourceWords < 1) {
        return null;
    }

    $model = getenv('STUDIMATE_EMBEDDING_MODEL') ?: ($_ENV['STUDIMATE_EMBEDDING_MODEL'] ?? 'nomic-embed-text');
    $sourceQuery = $pdo->prepare('SELECT embedding_json FROM content_embedding_cache WHERE source_hash=? AND model=?');
    $sourceQuery->execute([$sourceHash, $model]);
    $sourceJson = $sourceQuery->fetchColumn();
    if ($sourceJson === false) {
        return null;
    }
    $sourceVector = json_decode((string)$sourceJson, true);
    if (!is_array($sourceVector) || count($sourceVector) < 32 || count($sourceVector) > 8192) {
        return null;
    }
    foreach ($sourceVector as $value) {
        if (!is_numeric($value) || !is_finite((float)$value)) {
            return null;
        }
    }
    $sourceVector = array_map('floatval', $sourceVector);

    $type = courseMaterialType($type);
    $variantKey = courseMaterialVariantKey($options);
    $candidatesQuery = $pdo->prepare('
        SELECT material.content_key,material.source_hash,material.source_words,embedding.embedding_json
        FROM program_material_library material
        JOIN content_embedding_cache embedding ON embedding.source_hash=material.source_hash AND embedding.model=?
        WHERE material.program_key=?
          AND material.material_type=?
          AND material.variant_key=?
          AND material.source_hash<>?
        ORDER BY material.updated_at DESC
        LIMIT 3000
    ');
    $candidatesQuery->execute([$model, $programKey, $type, $variantKey, $sourceHash]);
    $best = null;
    foreach ($candidatesQuery->fetchAll(PDO::FETCH_ASSOC) as $candidate) {
        $candidateWords = (int)$candidate['source_words'];
        if (!courseMaterialSectionLengthCompatible($sourceWords, $candidateWords)) {
            continue;
        }
        $candidateOptions = $options;
        $candidateOptions['source_hash'] = (string)$candidate['source_hash'];
        $candidateKey = courseMaterialContentIdentityKey($type, $candidateOptions);
        if (!hash_equals($candidateKey, (string)$candidate['content_key'])) {
            continue;
        }
        $candidateVector = json_decode((string)$candidate['embedding_json'], true);
        if (!is_array($candidateVector) || !vectorsAreCompatible($sourceVector, $candidateVector)) {
            continue;
        }
        foreach ($candidateVector as $value) {
            if (!is_numeric($value) || !is_finite((float)$value)) {
                continue 2;
            }
        }
        $similarity = embeddingCosineSimilarity($sourceVector, array_map('floatval', $candidateVector));
        if ($similarity >= COURSE_MATERIAL_SEMANTIC_THRESHOLD
            && ($best === null || $similarity > $best['similarity'])) {
            $best = ['content_key' => $candidateKey, 'similarity' => $similarity];
        }
    }
    if ($best === null) {
        return null;
    }

    $material = courseMaterialLibraryFind($pdo, $programKey, $best['content_key']);
    if (!$material) {
        return null;
    }
    $contentKey = courseMaterialContentIdentityKey($type, $options);
    return [
        'id' => 0,
        'content' => (string)$material['content'],
        'version' => max(1, (int)$material['version']),
        'content_key' => $contentKey,
        'storage_table' => 'program_material_library',
        'course_id' => 0,
        'topic_id' => 0,
        'match_type' => 'similar',
        'similarity' => (float)$best['similarity'],
        'original_lesson_id' => 0,
        'original_user_id' => 0,
    ];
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
        throw new InvalidArgumentException('Invalid subject material storage reference.');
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
    $versionQuery = $pdo->prepare('SELECT version FROM course_material_index WHERE program_key=? AND content_key=?');
    $versionQuery->execute([$programKey, $contentKey]);
    $materialVersion = max(1, (int)$versionQuery->fetchColumn());
    $content = courseMaterialLoadIndexedContent($pdo, [
        'storage_table' => $storageTable,
        'material_id' => $materialId,
        'topic_id' => $topicId,
        'source_hash' => $sourceHash,
        'source_version' => $sourceVersion,
        'material_type' => $type,
        'course_id' => $courseId,
    ]);
    if ($content !== null) {
        courseMaterialLibraryStore($pdo, $programKey, $contentKey, $type, $options, $content, $materialVersion);
    }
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

    $libraryMaterial = courseMaterialLibraryFind($pdo, $programKey, $contentKey);
    if ($libraryMaterial) {
        $result = [
            'id' => 0,
            'content' => (string)$libraryMaterial['content'],
            'version' => max(1, (int)$libraryMaterial['version']),
            'content_key' => $contentKey,
            'storage_table' => 'program_material_library',
            'course_id' => 0,
            'topic_id' => 0,
        ];
        courseMaterialCacheBucketPut($cacheKey, $contentKey, $result, COURSE_MATERIAL_CACHE_MAX_ITEMS);
        return $result;
    }

    $semanticMaterial = courseMaterialFindSemanticLibraryMatch($pdo, $type, $options);
    if ($semanticMaterial) {
        return $semanticMaterial;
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
    $libraryQuery = $pdo->prepare('
        SELECT content_key,content,version
        FROM program_material_library
        WHERE program_key=? AND material_type=? AND source_hash=? AND variant_key=?
        ORDER BY updated_at DESC,version DESC
        LIMIT 1
    ');
    $libraryQuery->execute([$programKey, $type, $sourceHash, $variantKey]);
    $libraryMaterial = $libraryQuery->fetch();
    if ($libraryMaterial) {
        $contentKey = (string)$libraryMaterial['content_key'];
        $result = [
            'id' => 0,
            'content' => (string)$libraryMaterial['content'],
            'version' => max(1, (int)$libraryMaterial['version']),
            'content_key' => $contentKey,
            'storage_table' => 'program_material_library',
            'course_id' => 0,
            'topic_id' => 0,
        ];
        courseMaterialCacheBucketPut('materials:program:' . $programKey, $contentKey, $result, COURSE_MATERIAL_CACHE_MAX_ITEMS);
        return $result;
    }
    $semanticMaterial = courseMaterialFindSemanticLibraryMatch($pdo, $type, $options);
    if ($semanticMaterial) {
        return $semanticMaterial;
    }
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

function courseMaterialPersistSemanticReuse(array $cached, string $type, callable $saveGenerated): void
{
    if (($cached['match_type'] ?? '') !== 'similar') {
        return;
    }
    $content = $cached['content'];
    if (courseMaterialType($type) === 'microlearning') {
        $content = json_decode((string)$content, true);
        if (!is_array($content) || !$content) {
            throw new RuntimeException('Semantically matched microlearning material has an invalid format.');
        }
    }
    $saved = $saveGenerated($content);
    if (!is_array($saved) || empty($saved['storage_table']) || empty($saved['material_id'])) {
        throw new RuntimeException('Semantically reused material could not be saved to subject storage.');
    }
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
            courseMaterialPersistSemanticReuse($cached, $type, $saveGenerated);
            return [
                'content' => $cached['content'],
                'cached' => true,
                'version' => $cached['version'],
                'match_type' => (string)($cached['match_type'] ?? 'same'),
                'similarity' => (float)($cached['similarity'] ?? 1.0),
            ];
        }
    }

    $lockName = courseMaterialAcquireLock($pdo, $contentKey);
    try {
        if (!$forceRegenerate) {
            $cached = courseMaterialFind($pdo, $courseId, $topicId, $type, $options);
            if ($cached) {
                courseMaterialPersistSemanticReuse($cached, $type, $saveGenerated);
                return [
                    'content' => $cached['content'],
                    'cached' => true,
                    'version' => $cached['version'],
                    'match_type' => (string)($cached['match_type'] ?? 'same'),
                    'similarity' => (float)($cached['similarity'] ?? 1.0),
                ];
            }
        }
        $content = $generator();
        if ($content === null || $content === false || $content === '') {
            return ['content' => null, 'cached' => false, 'version' => 0];
        }
        $saved = $saveGenerated($content);
        if (!is_array($saved) || empty($saved['storage_table']) || empty($saved['material_id'])) {
            throw new RuntimeException('Generated material could not be saved to subject storage.');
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
