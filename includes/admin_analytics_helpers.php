<?php

require_once __DIR__ . '/admin_helpers.php';
require_once __DIR__ . '/course_helpers.php';

function adminAnalyticsValidDate(string $value): ?string
{
    if ($value === '') {
        return null;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if (!$date || ($errors && ($errors['warning_count'] || $errors['error_count'])) || $date->format('Y-m-d') !== $value) {
        return null;
    }
    return $value;
}

function adminAnalyticsDateConditions(string $alias, ?string $from, ?string $to): array
{
    $conditions = [];
    $params = [];
    if ($from !== null) {
        $conditions[] = $alias . '.created_at >= ?';
        $params[] = $from . ' 00:00:00';
    }
    if ($to !== null) {
        $conditions[] = $alias . '.created_at < DATE_ADD(?, INTERVAL 1 DAY)';
        $params[] = $to . ' 00:00:00';
    }
    return [$conditions, $params];
}

function adminReuseReport(PDO $pdo, array $filters, int $topicPage = 1, int $mixedPage = 1, int $perPage = 20): array
{
    $conditions = [];
    $params = [];
    [$dateConditions, $dateParams] = adminAnalyticsDateConditions('l', $filters['from'] ?? null, $filters['to'] ?? null);
    $conditions = array_merge($conditions, $dateConditions);
    $params = array_merge($params, $dateParams);
    $toolType = (string)($filters['tool_type'] ?? '');
    if ($toolType !== '') {
        $conditions[] = 'l.tool_type=?';
        $params[] = $toolType;
    } else {
        $conditions[] = "l.tool_type<>'mixed'";
    }
    $matchType = (string)($filters['match_type'] ?? '');
    if ($matchType !== '' && $toolType !== 'mixed') {
        $conditions[] = 'l.match_type=?';
        $params[] = $matchType;
    }
    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    if ($toolType === 'mixed') {
        $mixedConditions = $dateConditions;
        $mixedParams = $dateParams;
        $mixedConditions[] = "l.tool_type='mixed'";
        $mixedStatus = ['same' => 'reused', 'similar' => 'similar', 'unique' => 'new'][$matchType] ?? '';
        if ($mixedStatus !== '') {
            $mixedConditions[] = 'rs.source_status=?';
            $mixedParams[] = $mixedStatus;
        }
        $mixedWhere = 'WHERE ' . implode(' AND ', $mixedConditions);
        $summaryQuery = $pdo->prepare("SELECT
            COUNT(DISTINCT CASE WHEN l.`event`='generated' THEN l.id END) AS generated,
            COUNT(DISTINCT CASE WHEN l.`event`='reused' THEN l.id END) AS reused,
            COUNT(DISTINCT rs.topic_group_id) AS unique_topics
            FROM content_reuse_log l
            JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            $mixedWhere");
        $summaryQuery->execute($mixedParams);
    } else {
        $summaryQuery = $pdo->prepare("SELECT
            COALESCE(SUM(l.`event`='generated'),0) AS generated,
            COALESCE(SUM(l.`event`='reused'),0) AS reused,
            COUNT(DISTINCT l.topic_group_id) AS unique_topics
            FROM content_reuse_log l $where");
        $summaryQuery->execute($params);
    }
    $summary = $summaryQuery->fetch() ?: ['generated' => 0, 'reused' => 0, 'unique_topics' => 0];
    $generated = (int)$summary['generated'];
    $reused = (int)$summary['reused'];
    $total = $generated + $reused;
    $summary = [
        'generated' => $generated,
        'reused' => $reused,
        'rate' => $total > 0 ? round($reused * 100 / $total, 1) : null,
        'unique_topics' => (int)$summary['unique_topics'],
    ];

    if ($toolType === 'mixed') {
        $neverQuery = $pdo->prepare("SELECT COUNT(*) FROM (
            SELECT rs.topic_group_id
            FROM content_reuse_log l JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            $mixedWhere AND rs.topic_group_id IS NOT NULL
            GROUP BY rs.topic_group_id
            HAVING SUM(l.`event`='generated')>0 AND SUM(rs.source_status='reused')=0
        ) AS never_reused");
        $neverQueryParams = $mixedParams;
    } else {
        $neverQuery = $pdo->prepare("SELECT COUNT(*) FROM (
            SELECT l.topic_group_id
            FROM content_reuse_log l
            $where
            AND l.topic_group_id IS NOT NULL
            GROUP BY l.topic_group_id
            HAVING SUM(l.`event`='generated')>0 AND SUM(l.`event`='reused')=0
        ) AS never_reused");
        $neverQueryParams = $params;
    }
    $neverQuery->execute($neverQueryParams);
    $neverReused = (int)$neverQuery->fetchColumn();

    $offset = (max(1, $topicPage) - 1) * $perPage;
    if ($toolType === 'mixed') {
        $topicCountSql = "SELECT COUNT(*) FROM (
            SELECT rs.topic_group_id
            FROM content_reuse_log l JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            $mixedWhere AND rs.topic_group_id IS NOT NULL AND rs.source_status='reused'
            GROUP BY rs.topic_group_id
        ) AS reused_topics";
        $topicRowsSql = "SELECT g.id AS topic_group_id,g.title,g.original_user_id,
            COUNT(DISTINCT CASE WHEN l.`event`='reused' THEN l.id END) AS reuse_count,
            COUNT(DISTINCT l.reusing_user_id) AS users_count,
            GROUP_CONCAT(DISTINCT rs.source_status ORDER BY rs.source_status SEPARATOR ', ') AS match_types,
            MIN(l.created_at) AS first_reused_at,MAX(l.created_at) AS last_reused_at
            FROM content_reuse_log l
            JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            JOIN content_topic_groups g ON g.id=rs.topic_group_id
            $mixedWhere AND rs.source_status='reused'
            GROUP BY g.id,g.title,g.original_user_id
            ORDER BY reuse_count DESC,g.id ASC LIMIT $offset,$perPage";
    } else {
        $topicCountSql = "SELECT COUNT(*) FROM (
            SELECT l.topic_group_id
            FROM content_reuse_log l
            $where AND l.topic_group_id IS NOT NULL
            GROUP BY l.topic_group_id
            HAVING SUM(l.`event`='reused')>0
        ) AS reused_topics";
        $topicRowsSql = "SELECT g.id AS topic_group_id,g.title,g.original_user_id,
            SUM(l.`event`='reused') AS reuse_count,
            COUNT(DISTINCT CASE WHEN l.`event`='reused' THEN l.reusing_user_id END) AS users_count,
            GROUP_CONCAT(DISTINCT CASE WHEN l.`event`='reused' THEN l.match_type END ORDER BY l.match_type SEPARATOR ', ') AS match_types,
            MIN(CASE WHEN l.`event`='reused' THEN l.created_at END) AS first_reused_at,
            MAX(CASE WHEN l.`event`='reused' THEN l.created_at END) AS last_reused_at
            FROM content_reuse_log l
            JOIN content_topic_groups g ON g.id=l.topic_group_id
            $where
            GROUP BY g.id,g.title,g.original_user_id
            HAVING SUM(l.`event`='reused')>0
            ORDER BY reuse_count DESC,g.id ASC LIMIT $offset,$perPage";
    }
    $topicCountQuery = $pdo->prepare($topicCountSql);
    $topicCountQuery->execute($toolType === 'mixed' ? $mixedParams : $params);
    $topicCount = (int)$topicCountQuery->fetchColumn();
    $topicRowsQuery = $pdo->prepare($topicRowsSql);
    $topicRowsQuery->execute($toolType === 'mixed' ? $mixedParams : $params);
    $topics = $topicRowsQuery->fetchAll();

    $mixedRows = [];
    $mixedCount = 0;
    if ($toolType === '' || $toolType === 'mixed') {
        if ($toolType === '') {
            $mixedConditions = $dateConditions;
            $mixedParams = $dateParams;
            $mixedConditions[] = "l.tool_type='mixed'";
            $mixedStatus = ['same' => 'reused', 'similar' => 'similar', 'unique' => 'new'][$matchType] ?? '';
            if ($mixedStatus !== '') {
                $mixedConditions[] = 'rs.source_status=?';
                $mixedParams[] = $mixedStatus;
            }
            $mixedWhere = 'WHERE ' . implode(' AND ', $mixedConditions);
        }
        $mixedCountQuery = $pdo->prepare("SELECT COUNT(*) FROM content_reuse_log l
            JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id $mixedWhere");
        $mixedCountQuery->execute($mixedParams);
        $mixedCount = (int)$mixedCountQuery->fetchColumn();
        $mixedOffset = (max(1, $mixedPage) - 1) * $perPage;
        $mixedQuery = $pdo->prepare("
            SELECT l.id AS reuse_log_id,l.created_at,l.`event`,l.reusing_user_id,
                g.title AS topic_title,rs.source_status,rs.share_percent,rs.similarity
            FROM content_reuse_log l
            JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            LEFT JOIN content_topic_groups g ON g.id=rs.topic_group_id
            $mixedWhere
            ORDER BY l.created_at DESC,l.id DESC,rs.id ASC
            LIMIT $mixedOffset,$perPage
        ");
        $mixedQuery->execute($mixedParams);
        $mixedRows = $mixedQuery->fetchAll();
    }

    if ($toolType === 'mixed') {
        $chartQuery = $pdo->prepare("SELECT DATE(l.created_at) AS day,
            COUNT(DISTINCT CASE WHEN l.`event`='generated' THEN l.id END) AS generated,
            COUNT(DISTINCT CASE WHEN l.`event`='reused' THEN l.id END) AS reused
            FROM content_reuse_log l
            JOIN content_reuse_sources rs ON rs.reuse_log_id=l.id
            $mixedWhere GROUP BY DATE(l.created_at) ORDER BY day");
        $chartQuery->execute($mixedParams);
    } else {
        $chartQuery = $pdo->prepare("SELECT DATE(l.created_at) AS day,
            SUM(l.`event`='generated') AS generated,SUM(l.`event`='reused') AS reused
            FROM content_reuse_log l $where
            GROUP BY DATE(l.created_at) ORDER BY day");
        $chartQuery->execute($params);
    }
    $chartRows = $chartQuery->fetchAll();

    return [
        'stats' => $summary + ['never_reused' => $neverReused],
        'topics' => $topics,
        'topic_pagination' => ['page' => max(1, $topicPage), 'pages' => max(1, (int)ceil($topicCount / $perPage)), 'total' => $topicCount],
        'mixed' => $mixedRows,
        'mixed_pagination' => ['page' => max(1, $mixedPage), 'pages' => max(1, (int)ceil($mixedCount / $perPage)), 'total' => $mixedCount],
        'chart' => [
            'labels' => array_map(static fn($row) => (string)$row['day'], $chartRows),
            'generated' => array_map('intval', array_column($chartRows, 'generated')),
            'reused' => array_map('intval', array_column($chartRows, 'reused')),
        ],
    ];
}

function adminCourseProgressReport(PDO $pdo, array $filters, int $topicPage = 1, int $perPage = 20): array
{
    $courseFilter = (string)($filters['course'] ?? '');
    $courseCondition = '';
    $courseParams = [];
    if ($courseFilter !== '') {
        $courseCondition = ' AND u.course=?';
        $courseParams[] = $courseFilter;
    }

    $studentQuery = $pdo->prepare("SELECT u.course,COUNT(*) AS students
        FROM users u WHERE u.role='student' AND u.is_active=1" . ($courseFilter !== '' ? ' AND u.course=?' : '') . "
        GROUP BY u.course");
    $studentQuery->execute($courseFilter !== '' ? [$courseFilter] : []);
    $students = [];
    foreach ($studentQuery->fetchAll() as $row) {
        $students[(string)$row['course']] = (int)$row['students'];
    }

    $lessonCountQuery = $pdo->prepare("SELECT u.course,COUNT(l.id) AS lesson_count
        FROM users u
        LEFT JOIN subjects s ON s.user_id=u.id
        LEFT JOIN lessons l ON l.subject_id=s.id
        WHERE u.role='student' AND u.is_active=1" . ($courseFilter !== '' ? ' AND u.course=?' : '') . "
        GROUP BY u.course");
    $lessonCountQuery->execute($courseFilter !== '' ? [$courseFilter] : []);
    $expectedLessons = [];
    foreach ($lessonCountQuery->fetchAll() as $row) {
        $expectedLessons[(string)$row['course']] = (int)$row['lesson_count'];
    }

    $dateConditions = [];
    $dateParams = [];
    if (!empty($filters['from'])) {
        $dateConditions[] = 'qr.completed_at>=?';
        $dateParams[] = $filters['from'] . ' 00:00:00';
    }
    if (!empty($filters['to'])) {
        $dateConditions[] = 'qr.completed_at<DATE_ADD(?,INTERVAL 1 DAY)';
        $dateParams[] = $filters['to'] . ' 00:00:00';
    }
    $quizWhere = $dateConditions ? ' AND ' . implode(' AND ', $dateConditions) : '';
    $quizQuery = $pdo->prepare("SELECT u.course,COUNT(*) AS attempts,AVG(qr.percentage) AS average_pct,
        COUNT(DISTINCT qr.user_id) AS active_students,
        COUNT(DISTINCT CONCAT(qr.user_id,':',qr.lesson_id)) AS completed_lessons
        FROM quiz_results qr JOIN users u ON u.id=qr.user_id
        WHERE qr.total>0 AND u.role='student' AND u.is_active=1$courseCondition$quizWhere
        GROUP BY u.course");
    $quizQuery->execute(array_merge($courseParams, $dateParams));
    $quizByCourse = [];
    foreach ($quizQuery->fetchAll() as $row) {
        $quizByCourse[(string)$row['course']] = $row;
    }

    $microRowsQuery = $pdo->prepare("SELECT u.course,u.id AS user_id,l.id AS lesson_id,mu.units,mu.count_mode,mu.unit_count
        FROM users u
        JOIN subjects s ON s.user_id=u.id
        JOIN lessons l ON l.subject_id=s.id
        JOIN micro_units mu ON mu.lesson_id=l.id AND mu.source_version=l.version AND mu.source_hash=l.content_hash
          AND mu.id=(SELECT latest.id FROM micro_units latest
            WHERE latest.lesson_id=l.id AND latest.source_version=l.version AND latest.source_hash=l.content_hash
            ORDER BY latest.generated_at DESC,latest.id DESC LIMIT 1)
        WHERE u.role='student' AND u.is_active=1$courseCondition");
    $microRowsQuery->execute($courseParams);
    $availableMicro = [];
    $microPossible = [];
    foreach ($microRowsQuery->fetchAll() as $row) {
        $units = json_decode((string)$row['units'], true);
        $count = is_array($units) ? count($units) : 0;
        if ($count < 1) {
            continue;
        }
        $course = (string)$row['course'];
        $key = $course . ':' . (int)$row['user_id'] . ':' . (int)$row['lesson_id'] . ':' . $row['count_mode'] . ':' . (int)$row['unit_count'];
        $availableMicro[$key] = $count;
        $microPossible[$course] = ($microPossible[$course] ?? 0) + $count;
    }
    $progressConditions = [];
    $progressParams = [];
    if (!empty($filters['from'])) {
        $progressConditions[] = 'mp.completed_at>=?';
        $progressParams[] = $filters['from'] . ' 00:00:00';
    }
    if (!empty($filters['to'])) {
        $progressConditions[] = 'mp.completed_at<DATE_ADD(?,INTERVAL 1 DAY)';
        $progressParams[] = $filters['to'] . ' 00:00:00';
    }
    $progressWhere = $progressConditions ? ' AND ' . implode(' AND ', $progressConditions) : '';
    $microProgressQuery = $pdo->prepare("SELECT u.course,mp.user_id,mp.lesson_id,mp.unit_index,mp.count_mode,mp.unit_count
        FROM micro_progress mp
        JOIN users u ON u.id=mp.user_id
        JOIN lessons l ON l.id=mp.lesson_id AND l.version=mp.source_version
        JOIN micro_units mu ON mu.lesson_id=l.id AND mu.source_version=l.version AND mu.source_hash=l.content_hash
          AND mu.count_mode=mp.count_mode AND mu.unit_count=mp.unit_count
          AND mu.id=(SELECT latest.id FROM micro_units latest
            WHERE latest.lesson_id=l.id AND latest.source_version=l.version AND latest.source_hash=l.content_hash
            ORDER BY latest.generated_at DESC,latest.id DESC LIMIT 1)
        WHERE u.role='student' AND u.is_active=1$courseCondition$progressWhere");
    $microProgressQuery->execute(array_merge($courseParams, $progressParams));
    $microDone = [];
    $microCompleted = [];
    foreach ($microProgressQuery->fetchAll() as $row) {
        $course = (string)$row['course'];
        $lessonKey = $course . ':' . (int)$row['user_id'] . ':' . (int)$row['lesson_id'] . ':' . $row['count_mode'] . ':' . (int)$row['unit_count'];
        if (!isset($availableMicro[$lessonKey]) || (int)$row['unit_index'] >= $availableMicro[$lessonKey]) {
            continue;
        }
        $key = $lessonKey . ':' . (int)$row['unit_index'];
        if (!isset($microDone[$key])) {
            $microDone[$key] = true;
            $microCompleted[$course] = ($microCompleted[$course] ?? 0) + 1;
        }
    }

    $topicConditions = ['qr.total>0', "u.role='student'", 'u.is_active=1'];
    $topicParams = [];
    if ($courseFilter !== '') {
        $topicConditions[] = 'u.course=?';
        $topicParams[] = $courseFilter;
    }
    if (!empty($filters['from'])) {
        $topicConditions[] = 'qr.completed_at>=?';
        $topicParams[] = $filters['from'] . ' 00:00:00';
    }
    if (!empty($filters['to'])) {
        $topicConditions[] = 'qr.completed_at<DATE_ADD(?,INTERVAL 1 DAY)';
        $topicParams[] = $filters['to'] . ' 00:00:00';
    }
    $topicWhere = 'WHERE ' . implode(' AND ', $topicConditions);
    $topicQuery = $pdo->prepare("SELECT u.course,COALESCE(l.topic_group_id,l.id) AS topic_id,
        COALESCE(g.title,l.title) AS topic_title,COUNT(*) AS attempts,
        AVG(qr.percentage) AS average_pct,COUNT(DISTINCT qr.user_id) AS students
        FROM quiz_results qr
        JOIN users u ON u.id=qr.user_id
        JOIN lessons l ON l.id=qr.lesson_id
        LEFT JOIN content_topic_groups g ON g.id=l.topic_group_id
        $topicWhere
        GROUP BY u.course,COALESCE(l.topic_group_id,l.id),COALESCE(g.title,l.title)
        HAVING COUNT(*)>=3
        ORDER BY u.course,average_pct DESC,topic_title");
    $topicQuery->execute($topicParams);
    $topics = $topicQuery->fetchAll();

    $courses = [];
    foreach (STUDIMATE_COURSES as $course) {
        if ($courseFilter !== '' && $course !== $courseFilter) {
            continue;
        }
        $quiz = $quizByCourse[$course] ?? null;
        $studentCount = $students[$course] ?? 0;
        $lessonCount = $expectedLessons[$course] ?? 0;
        $completedLessons = (int)($quiz['completed_lessons'] ?? 0);
        $courseTopics = array_values(array_filter($topics, static fn($topic) => (string)$topic['course'] === $course));
        $courses[$course] = [
            'students' => $studentCount,
            'average_pct' => $quiz ? round((float)$quiz['average_pct'], 1) : null,
            'quiz_attempts' => (int)($quiz['attempts'] ?? 0),
            'completion_pct' => $lessonCount > 0 ? round($completedLessons * 100 / $lessonCount, 1) : null,
            'micro_pct' => ($microPossible[$course] ?? 0) > 0
                ? round(($microCompleted[$course] ?? 0) * 100 / $microPossible[$course], 1)
                : null,
            'micro_completed' => (int)($microCompleted[$course] ?? 0),
            'micro_possible' => (int)($microPossible[$course] ?? 0),
            'top_topics' => array_slice($courseTopics, 0, 3),
            'weak_topics' => array_slice(array_reverse($courseTopics), 0, 3),
        ];
    }

    $fullCourseTopics = $courseFilter === ''
        ? $topics
        : array_values(array_filter($topics, static fn($topic) => (string)$topic['course'] === $courseFilter));
    $topicCount = count($fullCourseTopics);
    $offset = (max(1, $topicPage) - 1) * $perPage;
    $pageTopics = array_slice($fullCourseTopics, $offset, $perPage);

    $chartCourses = [];
    foreach ($courses as $course => $metrics) {
        if ($metrics['average_pct'] !== null) {
            $chartCourses[] = ['course' => $course, 'average_pct' => $metrics['average_pct']];
        }
    }

    return [
        'courses' => $courses,
        'topics' => $pageTopics,
        'topic_pagination' => ['page' => max(1, $topicPage), 'pages' => max(1, (int)ceil($topicCount / $perPage)), 'total' => $topicCount],
        'chart' => [
            'labels' => array_column($chartCourses, 'course'),
            'averages' => array_map('floatval', array_column($chartCourses, 'average_pct')),
        ],
    ];
}

function adminAttemptProgressReport(PDO $pdo, array $filters): array
{
    $where = ['qr.total>0', "u.role='student'", 'u.is_active=1'];
    $params = [];
    $courseFilter = (string)($filters['course'] ?? '');
    $lessonFilter = (int)($filters['lesson_id'] ?? 0);
    if ($courseFilter !== '') {
        $where[] = 'u.course=?';
        $params[] = $courseFilter;
    }
    if ($lessonFilter > 0) {
        $where[] = 'l.id=?';
        $params[] = $lessonFilter;
    }
    $innerWhere = implode(' AND ', $where);
    $rankedSql = "SELECT ranked.* FROM (
        SELECT qr.id,qr.user_id,qr.lesson_id,u.course,l.title AS lesson_title,
            COALESCE(qr.percentage,qr.score*100/NULLIF(qr.total,0)) AS percentage,
            qr.completed_at,
            ROW_NUMBER() OVER (PARTITION BY qr.user_id,qr.lesson_id ORDER BY qr.completed_at,qr.id) AS attempt_number
        FROM quiz_results qr
        JOIN users u ON u.id=qr.user_id
        JOIN lessons l ON l.id=qr.lesson_id
        WHERE $innerWhere
    ) AS ranked";
    $outerConditions = [];
    $outerParams = $params;
    if (!empty($filters['from'])) {
        $outerConditions[] = 'ranked.completed_at>=?';
        $outerParams[] = $filters['from'] . ' 00:00:00';
    }
    if (!empty($filters['to'])) {
        $outerConditions[] = 'ranked.completed_at<DATE_ADD(?,INTERVAL 1 DAY)';
        $outerParams[] = $filters['to'] . ' 00:00:00';
    }
    $sql = $rankedSql . ($outerConditions ? ' WHERE ' . implode(' AND ', $outerConditions) : '') . '
        ORDER BY ranked.course,ranked.user_id,ranked.lesson_id,ranked.attempt_number';
    $rows = [];
    try {
        $query = $pdo->prepare($sql);
        $query->execute($outerParams);
        $rows = $query->fetchAll();
    } catch (PDOException $error) {
        $driverCode = (int)($error->errorInfo[1] ?? 0);
        if (!in_array($driverCode, [1064, 1305], true) && stripos($error->getMessage(), 'row_number') === false) {
            throw $error;
        }
        $fallback = $pdo->prepare("SELECT qr.id,qr.user_id,qr.lesson_id,u.course,l.title AS lesson_title,
            COALESCE(qr.percentage,qr.score*100/NULLIF(qr.total,0)) AS percentage,qr.completed_at
            FROM quiz_results qr
            JOIN users u ON u.id=qr.user_id
            JOIN lessons l ON l.id=qr.lesson_id
            WHERE $innerWhere
            ORDER BY qr.user_id,qr.lesson_id,qr.completed_at,qr.id");
        $fallback->execute($params);
        $counts = [];
        foreach ($fallback->fetchAll() as $row) {
            $key = (int)$row['user_id'] . ':' . (int)$row['lesson_id'];
            $counts[$key] = ($counts[$key] ?? 0) + 1;
            $row['attempt_number'] = $counts[$key];
            if (!empty($filters['from']) && substr((string)$row['completed_at'], 0, 10) < $filters['from']) {
                continue;
            }
            if (!empty($filters['to']) && substr((string)$row['completed_at'], 0, 10) > $filters['to']) {
                continue;
            }
            $rows[] = $row;
        }
    }

    $buckets = ['1st' => [], '2nd' => [], '3rd' => [], '4th' => [], '5th+' => []];
    $byCourse = [];
    $byUserLesson = [];
    foreach ($rows as $row) {
        $course = (string)$row['course'];
        $attemptNumber = (int)$row['attempt_number'];
        $bucket = $attemptNumber >= 5 ? '5th+' : [1 => '1st', 2 => '2nd', 3 => '3rd', 4 => '4th'][$attemptNumber];
        $percentage = (float)$row['percentage'];
        $byCourse[$course][$bucket][] = $percentage;
        $buckets[$bucket][] = $percentage;
        $byUserLesson[$course][(int)$row['user_id']][(int)$row['lesson_id']][$attemptNumber] = $percentage;
    }

    $makeBucketStats = static function (array $bucketRows): array {
        $stats = [];
        foreach (['1st', '2nd', '3rd', '4th', '5th+'] as $label) {
            $values = $bucketRows[$label] ?? [];
            $stats[$label] = [
                'count' => count($values),
                'average' => $values ? round(array_sum($values) / count($values), 1) : null,
                'high' => $values ? round(max($values), 1) : null,
                'low' => $values ? round(min($values), 1) : null,
            ];
        }
        return $stats;
    };
    $makeImprovements = static function (array $users): array {
        $firstSecond = [];
        $firstLatest = [];
        $studentPairs = [];
        foreach ($users as $userId => $lessons) {
            $firstScores = [];
            $latestScores = [];
            foreach ($lessons as $attempts) {
                if (!isset($attempts[1]) || count($attempts) < 2) {
                    continue;
                }
                ksort($attempts);
                $first = (float)$attempts[1];
                $latest = (float)end($attempts);
                $firstScores[] = $first;
                $latestScores[] = $latest;
                if (isset($attempts[2])) {
                    $firstSecond[] = (float)$attempts[2] - $first;
                }
                $firstLatest[] = $latest - $first;
            }
            if ($firstScores) {
                $studentPairs[] = [
                    'user_id' => (int)$userId,
                    'improved' => array_sum($latestScores) / count($latestScores) > array_sum($firstScores) / count($firstScores),
                ];
            }
        }
        $studentCount = count($studentPairs);
        $improvedCount = count(array_filter($studentPairs, static fn($row) => $row['improved']));
        return [
            'first_to_second' => $firstSecond ? round(array_sum($firstSecond) / count($firstSecond), 1) : null,
            'first_to_latest' => $firstLatest ? round(array_sum($firstLatest) / count($firstLatest), 1) : null,
            'improved_pct' => $studentCount > 0 ? round($improvedCount * 100 / $studentCount, 1) : null,
            'improved_students' => $improvedCount,
            'students_with_repeats' => $studentCount,
        ];
    };

    $courseNames = $courseFilter !== '' ? [$courseFilter] : STUDIMATE_COURSES;
    $courseStats = [];
    foreach ($courseNames as $course) {
        $courseStats[$course] = [
            'attempts' => $makeBucketStats($byCourse[$course] ?? []),
            'improvement' => $makeImprovements($byUserLesson[$course] ?? []),
        ];
    }
    $allUsers = [];
    foreach ($byUserLesson as $course => $users) {
        foreach ($users as $userId => $lessons) {
            $allUsers[$userId] = ($allUsers[$userId] ?? []) + $lessons;
        }
    }
    $courseStats['All courses'] = [
        'attempts' => $makeBucketStats($buckets),
        'improvement' => $makeImprovements($allUsers),
    ];

    $chartCourses = $courseFilter !== '' ? [$courseFilter] : STUDIMATE_COURSES;
    $chart = ['labels' => ['1st', '2nd', '3rd', '4th', '5th+'], 'datasets' => []];
    foreach ($chartCourses as $course) {
        if (empty($byCourse[$course])) {
            continue;
        }
        $stats = $makeBucketStats($byCourse[$course]);
        $chart['datasets'][] = [
            'label' => $course,
            'data' => array_map(static fn($label) => $stats[$label]['average'], $chart['labels']),
        ];
    }

    $tableRows = [];
    foreach ($courseStats as $course => $stats) {
        foreach ($stats['attempts'] as $attempt => $values) {
            if ($values['count'] > 0) {
                $tableRows[] = ['course' => $course, 'attempt' => $attempt] + $values;
            }
        }
    }

    return ['courses' => $courseStats, 'chart' => $chart, 'table' => $tableRows, 'attempt_count' => count($rows)];
}
