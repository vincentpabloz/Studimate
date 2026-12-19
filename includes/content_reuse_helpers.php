<?php

require_once __DIR__ . '/content_helpers.php';
require_once __DIR__ . '/embedding_helpers.php';

function contentReuseThresholds(): array
{
    $same = getenv('CONTENT_REUSE_SAME_THRESHOLD');
    $similar = getenv('CONTENT_REUSE_SIMILAR_THRESHOLD');
    if ($same === false || $same === '') {
        $same = $_ENV['CONTENT_REUSE_SAME_THRESHOLD'] ?? $same;
    }
    if ($similar === false || $similar === '') {
        $similar = $_ENV['CONTENT_REUSE_SIMILAR_THRESHOLD'] ?? $similar;
    }
    if (($same !== false && $same !== '' && !is_numeric($same)) || ($similar !== false && $similar !== '' && !is_numeric($similar))) {
        throw new InvalidArgumentException('Content reuse thresholds must be numeric.');
    }
    $same = $same === false || $same === '' ? 0.90 : (float)$same;
    $similar = $similar === false || $similar === '' ? 0.75 : (float)$similar;
    if (!is_finite($same) || !is_finite($similar) || $similar < 0 || $same > 1 || $similar > $same) {
        throw new InvalidArgumentException('Content reuse thresholds must satisfy 0 <= similar <= same <= 1.');
    }
    return ['same' => $same, 'similar' => $similar];
}

function contentReuseFindBestMatch(PDO $pdo, array $lesson, ?int $courseId = null): ?array
{
    $lessonId = (int)$lesson['id'];
    $normalizedHash = (string)($lesson['normalized_content_hash'] ?? '');
    $contentHash = (string)($lesson['content_hash'] ?? '');
    if ($normalizedHash !== '' || $contentHash !== '') {
        $courseCondition = $courseId !== null ? ' AND s.id=?' : '';
        $query = $pdo->prepare('
            SELECT l.id,l.title,l.topic_group_id,l.content_hash,l.normalized_content_hash,s.user_id,s.id AS subject_id
            FROM lessons l
            JOIN subjects s ON s.id=l.subject_id
            WHERE l.id<>?
              AND ((?<>? AND l.normalized_content_hash=?) OR (?<>? AND l.content_hash=?))
              ' . $courseCondition . '
            ORDER BY l.id ASC
            LIMIT 1
        ');
        $params = [$lessonId, $normalizedHash, '', $normalizedHash, $contentHash, '', $contentHash];
        if ($courseId !== null) {
            $params[] = $courseId;
        }
        $query->execute($params);
        $exact = $query->fetch();
        if ($exact) {
            $exact['similarity'] = 1.0;
            $exact['match_type'] = 'same';
            return $exact;
        }
    }

    $embeddingQuery = $pdo->prepare('SELECT model,embedding_json FROM lesson_embeddings WHERE lesson_id=? AND source_hash=? ORDER BY id DESC LIMIT 1');
    $embeddingQuery->execute([$lessonId, $contentHash]);
    $embedding = $embeddingQuery->fetch();
    if (!$embedding) {
        return null;
    }
    $vector = json_decode((string)$embedding['embedding_json'], true);
    if (!is_array($vector) || count($vector) < 32 || count($vector) > 8192) {
        return null;
    }
    $vector = array_map('floatval', $vector);
    $courseCondition = $courseId !== null ? ' AND s.id=?' : '';
    $candidateQuery = $pdo->prepare('
        SELECT l.id,l.title,l.topic_group_id,l.content_hash,l.normalized_content_hash,s.user_id,s.id AS subject_id,e.embedding_json
        FROM lesson_embeddings e
        JOIN lessons l ON l.id=e.lesson_id
        JOIN subjects s ON s.id=l.subject_id
        WHERE l.id<>?
          AND e.model=?
          AND e.source_hash=l.content_hash
          AND l.normalized_content_hash<>?
          ' . $courseCondition . '
        ORDER BY (s.id=?) DESC,e.id DESC
        LIMIT 3000
    ');
    $params = [$lessonId, (string)$embedding['model'], $normalizedHash];
    if ($courseId !== null) {
        $params[] = $courseId;
    }
    $params[] = (int)($lesson['subject_id'] ?? 0);
    $candidateQuery->execute($params);
    $best = null;
    foreach ($candidateQuery->fetchAll() as $candidate) {
        $candidateVector = json_decode((string)$candidate['embedding_json'], true);
        if (!is_array($candidateVector) || !vectorsAreCompatible($vector, $candidateVector)) {
            continue;
        }
        $score = embeddingCosineSimilarity($vector, array_map('floatval', $candidateVector));
        if ($best === null || $score > $best['similarity']) {
            $candidate['similarity'] = $score;
            $best = $candidate;
        }
    }
    if ($best === null) {
        return null;
    }

    $thresholds = contentReuseThresholds();
    $best['match_type'] = $best['similarity'] >= $thresholds['same']
        ? 'same'
        : ($best['similarity'] >= $thresholds['similar'] ? 'similar' : 'unique');
    return $best;
}

function contentReuseCreateTopicGroup(PDO $pdo, int $lessonId, int $userId, string $title): int
{
    $insert = $pdo->prepare('INSERT INTO content_topic_groups (original_lesson_id,original_user_id,title) VALUES (?,?,?)');
    $insert->execute([$lessonId, $userId, mb_substr($title, 0, 200)]);
    return (int)$pdo->lastInsertId();
}

function contentReuseEnsureTopicGroup(PDO $pdo, int $lessonId, ?int $courseId = null): array
{
    $query = $pdo->prepare('SELECT l.id,l.title,l.topic_group_id,l.content_hash,l.normalized_content_hash,l.subject_id,s.user_id FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=?');
    $query->execute([$lessonId]);
    $lesson = $query->fetch();
    if (!$lesson) {
        throw new RuntimeException('Cannot assign a topic group to a lesson that does not exist.');
    }

    $match = contentReuseFindBestMatch($pdo, $lesson, $courseId);
    $groupId = (int)($lesson['topic_group_id'] ?? 0);
    if ($match && $match['match_type'] !== 'unique') {
        $groupId = (int)($match['topic_group_id'] ?? 0);
        if ($groupId < 1) {
            $groupId = contentReuseCreateTopicGroup($pdo, (int)$match['id'], (int)$match['user_id'], (string)$match['title']);
            $pdo->prepare('UPDATE lessons SET topic_group_id=? WHERE id=? AND topic_group_id IS NULL')->execute([$groupId, (int)$match['id']]);
        }
        if ($groupId !== (int)($lesson['topic_group_id'] ?? 0)) {
            $pdo->prepare('UPDATE lessons SET topic_group_id=? WHERE id=?')->execute([$groupId, $lessonId]);
        }
    } elseif ($groupId < 1) {
        $groupId = contentReuseCreateTopicGroup($pdo, $lessonId, (int)$lesson['user_id'], (string)$lesson['title']);
        $pdo->prepare('UPDATE lessons SET topic_group_id=? WHERE id=? AND topic_group_id IS NULL')->execute([$groupId, $lessonId]);
    }

    if ($groupId < 1) {
        $groupQuery = $pdo->prepare('SELECT topic_group_id FROM lessons WHERE id=?');
        $groupQuery->execute([$lessonId]);
        $groupId = (int)$groupQuery->fetchColumn();
    }
    if ($groupId < 1) {
        throw new RuntimeException('The topic group could not be saved.');
    }

    return [
        'topic_group_id' => $groupId,
        'match' => $match,
        'match_type' => $match['match_type'] ?? 'unique',
        'similarity' => $match['similarity'] ?? null,
        'original_lesson_id' => $match && $match['match_type'] !== 'unique' ? (int)$match['id'] : $lessonId,
        'original_user_id' => $match && $match['match_type'] !== 'unique' ? (int)$match['user_id'] : (int)$lesson['user_id'],
    ];
}

function contentReuseFindReusableOutput(PDO $pdo, array $lesson, string $type, ?int $want = null, ?string $generationKey = null, bool $allowExtended = true, ?int $courseId = null): ?array
{
    $courseId = $courseId ?? (isset($lesson['subject_id']) ? (int)$lesson['subject_id'] : null);
    $match = contentReuseFindBestMatch($pdo, $lesson, $courseId);
    if (!$match || !in_array($match['match_type'], ['same', 'similar'], true)) {
        return null;
    }
    $topic = contentReuseEnsureTopicGroup($pdo, (int)$lesson['id'], $courseId);
    if ($match['match_type'] === 'similar') {
        $novelSource = contentReuseNovelLessonSource($pdo, $lesson, (int)$topic['topic_group_id']);
        if (trim($novelSource) !== '') {
            return null;
        }
    }
    $courseCondition = $courseId !== null ? ' AND source_subject.id=?' : '';
    $query = $pdo->prepare('
        SELECT st.content,source_lesson.id AS source_lesson_id,source_user.id AS source_user_id
        FROM study_tools st
        JOIN lessons source_lesson ON source_lesson.id=st.lesson_id
        JOIN subjects source_subject ON source_subject.id=source_lesson.subject_id
        JOIN users source_user ON source_user.id=source_subject.user_id
        WHERE source_lesson.id<>?
          AND source_lesson.topic_group_id=?
          AND st.type=?
          AND st.generation_key=?
          AND st.source_hash=source_lesson.content_hash
          AND st.source_version=source_lesson.version
          ' . $courseCondition . '
        ORDER BY (source_lesson.normalized_content_hash=?) DESC,st.generated_at ASC,st.id ASC
        LIMIT 100
    ');
    $params = [(int)$lesson['id'], $topic['topic_group_id'], $type, (string)$generationKey];
    if ($courseId !== null) {
        $params[] = $courseId;
    }
    $params[] = (string)$lesson['normalized_content_hash'];
    $query->execute($params);
    foreach ($query->fetchAll() as $candidate) {
        $content = (string)$candidate['content'];
        $validationError = null;
        if (function_exists('validateStudyOutput')
            && validateStudyOutput($type, $content, $want ?? 15, $allowExtended, $validationError, null, studyOutputHasChunkedMarker($content)) === null) {
            continue;
        }
        return [
            'content' => $content,
            'original_lesson_id' => (int)$candidate['source_lesson_id'],
            'original_user_id' => (int)$candidate['source_user_id'],
            'match_type' => (string)$match['match_type'],
            'similarity' => (float)$match['similarity'],
        ];
    }
    return null;
}

function contentReuseRecordLessonEvent(PDO $pdo, array $lesson, string $toolType, string $event, ?array $reuse = null): void
{
    $topic = contentReuseEnsureTopicGroup($pdo, (int)$lesson['id'], isset($lesson['subject_id']) ? (int)$lesson['subject_id'] : null);
    $currentUserId = (int)($lesson['user_id'] ?? 0);
    if ($currentUserId < 1) {
        $userQuery = $pdo->prepare('SELECT user_id FROM subjects WHERE id=?');
        $userQuery->execute([(int)$lesson['subject_id']]);
        $currentUserId = (int)$userQuery->fetchColumn();
    }
    $match = $reuse ?? $topic['match'];
    $matchType = $match['match_type'] ?? 'unique';
    if (!in_array($matchType, ['same', 'similar', 'unique'], true)) {
        $matchType = 'unique';
    }
    $originalLessonId = (int)($reuse['original_lesson_id'] ?? $topic['original_lesson_id']);
    $originalUserId = (int)($reuse['original_user_id'] ?? $topic['original_user_id']);
    $similarity = isset($reuse['similarity']) ? (float)$reuse['similarity'] : ($topic['similarity'] !== null ? (float)$topic['similarity'] : null);
    $insert = $pdo->prepare('
        INSERT INTO content_reuse_log
            (topic_group_id,content_hash,tool_type,original_lesson_id,original_user_id,reusing_lesson_id,reusing_user_id,match_type,similarity,event)
        VALUES (?,?,?,?,?,?,?,?,?,?)
    ');
    $insert->execute([
        $topic['topic_group_id'],
        (string)$lesson['content_hash'],
        $toolType,
        $originalLessonId,
        $originalUserId,
        (int)$lesson['id'],
        $currentUserId,
        $matchType,
        $similarity,
        $event === 'reused' ? 'reused' : 'generated',
    ]);
}

function contentReuseRecordMixedEvent(PDO $pdo, int $userId, array $lessons, array $sourceEvents, ?int $combinedToolId = null): void
{
    if ($combinedToolId !== null) {
        $manifestQuery = $pdo->prepare('SELECT source_manifest FROM combined_study_tools WHERE id=? AND user_id=?');
        $manifestQuery->execute([$combinedToolId, $userId]);
        $manifestJson = $manifestQuery->fetchColumn();
        if ($manifestJson === false) {
            throw new RuntimeException('The combined study-tool source manifest could not be found.');
        }
        $storedManifest = json_decode((string)$manifestJson, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($storedManifest)) {
            throw new RuntimeException('The combined study-tool source manifest is invalid.');
        }
        $lessonsById = [];
        foreach ($lessons as $lesson) {
            $lessonsById[(int)$lesson['id']] = $lesson;
        }
        $eventsById = [];
        foreach ($sourceEvents as $sourceEvent) {
            if (isset($sourceEvent['lesson']['id'])) {
                $eventsById[(int)$sourceEvent['lesson']['id']] = $sourceEvent;
            }
        }
        $orderedLessons = [];
        $orderedEvents = [];
        foreach ($storedManifest as $source) {
            $sourceId = (int)($source['id'] ?? 0);
            $lesson = $lessonsById[$sourceId] ?? null;
            if (!$lesson
                || (int)($lesson['version'] ?? 1) !== (int)($source['version'] ?? 0)
                || !hash_equals((string)$lesson['content_hash'], (string)($source['content_hash'] ?? ''))) {
                throw new RuntimeException('The combined study-tool manifest does not match the selected source lessons.');
            }
            $orderedLessons[] = $lesson;
            $orderedEvents[] = $eventsById[$sourceId] ?? [];
        }
        if (count($orderedLessons) !== count($lessons)) {
            throw new RuntimeException('The combined study-tool manifest is incomplete.');
        }
        $lessons = $orderedLessons;
        $sourceEvents = $orderedEvents;
    }

    $manifest = [];
    foreach ($lessons as $lesson) {
        $manifest[] = [
            'id' => (int)$lesson['id'],
            'version' => (int)($lesson['version'] ?? 1),
            'content_hash' => (string)$lesson['content_hash'],
        ];
    }
    $event = 'reused';
    foreach ($sourceEvents as $sourceEvent) {
        if (($sourceEvent['event'] ?? '') === 'generated') {
            $event = 'generated';
            break;
        }
    }
    $log = $pdo->prepare('
        INSERT INTO content_reuse_log
            (content_hash,tool_type,reusing_user_id,match_type,`event`,combined_tool_id)
        VALUES (?,?,?,?,?,?)
    ');
    $log->execute([
        hash('sha256', json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)),
        'mixed',
        $userId,
        'mixed',
        $event,
        $combinedToolId,
    ]);
    $logId = (int)$pdo->lastInsertId();

    $weights = [];
    $total = 0;
    foreach ($lessons as $index => $lesson) {
        $weight = max(0, mb_strlen((string)($lesson['raw_text'] ?? ''), 'UTF-8'));
        $weights[$index] = $weight;
        $total += $weight;
    }
    $sourceInsert = $pdo->prepare('
        INSERT INTO content_reuse_sources
            (reuse_log_id,source_lesson_id,topic_group_id,similarity,share_percent,source_status)
        VALUES (?,?,?,?,?,?)
    ');
    foreach ($lessons as $index => $lesson) {
        $topic = contentReuseEnsureTopicGroup($pdo, (int)$lesson['id']);
        $sourceEvent = $sourceEvents[$index] ?? [];
        $eventMatch = $sourceEvent['match'] ?? $topic['match'];
        $sourceStatus = ($sourceEvent['event'] ?? '') === 'reused'
            ? 'reused'
            : (($eventMatch['match_type'] ?? 'unique') === 'similar' ? 'similar' : 'new');
        $similarity = isset($eventMatch['similarity']) ? (float)$eventMatch['similarity'] : null;
        $share = $total > 0 ? round($weights[$index] * 100 / $total, 2) : 0.0;
        $sourceInsert->execute([
            (int)$logId,
            (int)$lesson['id'],
            $topic['topic_group_id'],
            $similarity,
            $share,
            $sourceStatus,
        ]);
    }
}

function contentReuseNovelLessonSource(PDO $pdo, array $lesson, int $topicGroupId): string
{
    $currentQuery = $pdo->prepare('
        SELECT kc.content
        FROM lesson_chunks lc
        JOIN knowledge_chunks kc ON kc.id=lc.knowledge_chunk_id
        WHERE lc.lesson_id=? AND lc.source_version=?
        ORDER BY lc.chunk_index
    ');
    $currentQuery->execute([(int)$lesson['id'], (int)($lesson['version'] ?? 1)]);
    $current = $currentQuery->fetchAll();
    if (!$current) {
        return (string)$lesson['raw_text'];
    }

    $existingQuery = $pdo->prepare('
        SELECT kc.content
        FROM lessons other_lesson
        JOIN lesson_chunks lc ON lc.lesson_id=other_lesson.id AND lc.source_version=other_lesson.version
        JOIN knowledge_chunks kc ON kc.id=lc.knowledge_chunk_id
        WHERE other_lesson.topic_group_id=? AND other_lesson.id<>?
    ');
    $existingQuery->execute([$topicGroupId, (int)$lesson['id']]);
    $known = [];
    foreach ($existingQuery->fetchAll() as $row) {
        $known[hash('sha256', normalizeLessonContent((string)$row['content']))] = true;
    }
    $novel = [];
    foreach ($current as $row) {
        $content = (string)$row['content'];
        $hash = hash('sha256', normalizeLessonContent($content));
        if (!isset($known[$hash])) {
            $novel[] = $content;
        }
    }
    return $novel ? implode("\n\n", $novel) : '';
}
