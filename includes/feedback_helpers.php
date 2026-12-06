<?php

const FEEDBACK_CATEGORIES = [
    'bug' => 'Bug',
    'suggestion' => 'Suggestion',
    'complaint' => 'Complaint',
    'content_issue' => 'Content issue',
    'other' => 'Other',
];

const FEEDBACK_STATUSES = [
    'new' => 'New',
    'read' => 'Read',
    'resolved' => 'Resolved',
];

function feedbackValidateSubmission(array $input): array
{
    $subject = is_string($input['subject'] ?? null) ? trim($input['subject']) : '';
    $category = is_string($input['category'] ?? null) ? $input['category'] : '';
    $message = is_string($input['message'] ?? null) ? trim($input['message']) : '';
    $errors = [];

    if ($subject === '') {
        $errors['subject'] = 'Enter a subject.';
    } elseif (mb_strlen($subject) > 150) {
        $errors['subject'] = 'Subject must be 150 characters or fewer.';
    }

    if (!isset(FEEDBACK_CATEGORIES[$category])) {
        $errors['category'] = 'Choose a valid category.';
    }

    if ($message === '') {
        $errors['message'] = 'Enter your feedback message.';
    } elseif (mb_strlen($message) > 5000) {
        $errors['message'] = 'Message must be 5,000 characters or fewer.';
    }

    $rating = null;
    $ratingInput = $input['rating'] ?? '';
    if ($ratingInput !== '' && $ratingInput !== null) {
        $rating = (is_string($ratingInput) || is_int($ratingInput)) ? filter_var($ratingInput, FILTER_VALIDATE_INT) : false;
        if ($rating === false || $rating < 1 || $rating > 5) {
            $errors['rating'] = 'Choose a rating from 1 to 5 stars.';
            $rating = null;
        }
    }

    $relatedSubjectId = null;
    $relatedSubjectInput = $input['related_subject_id'] ?? '';
    if ($relatedSubjectInput !== '' && $relatedSubjectInput !== null) {
        $relatedSubjectId = (is_string($relatedSubjectInput) || is_int($relatedSubjectInput)) ? filter_var($relatedSubjectInput, FILTER_VALIDATE_INT) : false;
        if ($relatedSubjectId === false || $relatedSubjectId < 1) {
            $errors['related_subject_id'] = 'Choose a valid related subject.';
            $relatedSubjectId = null;
        }
    }

    return [
        'errors' => $errors,
        'values' => [
            'subject' => $subject,
            'category' => $category,
            'message' => $message,
            'rating' => $rating,
            'related_subject_id' => $relatedSubjectId,
        ],
    ];
}

function feedbackValidDate($value): ?string
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return null;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if (!$date || ($errors !== false && ($errors['warning_count'] || $errors['error_count'])) || $date->format('Y-m-d') !== $value) {
        return null;
    }
    return $value;
}

function feedbackList(PDO $pdo, ?int $ownerId, array $filters = [], int $page = 1, int $perPage = 20): array
{
    $where = [];
    $params = [];
    if ($ownerId !== null) {
        $where[] = 'f.user_id=?';
        $params[] = $ownerId;
    }

    $query = is_string($filters['q'] ?? null) ? trim($filters['q']) : '';
    if ($query !== '') {
        $like = '%' . addcslashes(mb_substr($query, 0, 200), '%_\\') . '%';
        $where[] = '(f.`subject` LIKE ? OR f.message LIKE ? OR f.related_subject LIKE ? OR u.name LIKE ? OR u.email LIKE ?)';
        array_push($params, $like, $like, $like, $like, $like);
    }

    $category = is_string($filters['category'] ?? null) ? $filters['category'] : '';
    if (isset(FEEDBACK_CATEGORIES[$category])) {
        $where[] = 'f.category=?';
        $params[] = $category;
    }

    $status = is_string($filters['status'] ?? null) ? $filters['status'] : '';
    if (isset(FEEDBACK_STATUSES[$status])) {
        $where[] = 'f.status=?';
        $params[] = $status;
    }

    $relatedSubject = is_string($filters['subject'] ?? null) ? trim($filters['subject']) : '';
    if ($relatedSubject !== '' && mb_strlen($relatedSubject) <= 150) {
        $where[] = 'f.related_subject=?';
        $params[] = $relatedSubject;
    }

    $fromDate = feedbackValidDate($filters['from'] ?? null);
    if ($fromDate !== null) {
        $where[] = 'f.created_at>=?';
        $params[] = $fromDate . ' 00:00:00';
    }

    $toDate = feedbackValidDate($filters['to'] ?? null);
    if ($toDate !== null) {
        $where[] = 'f.created_at<DATE_ADD(?, INTERVAL 1 DAY)';
        $params[] = $toDate . ' 00:00:00';
    }

    $whereSql = $where ? implode(' AND ', $where) : '1=1';
    $count = $pdo->prepare('SELECT COUNT(*) FROM feedback f JOIN users u ON u.id=f.user_id WHERE ' . $whereSql);
    $count->execute($params);
    $total = (int)$count->fetchColumn();

    if ($ownerId !== null) {
        $perPage = max(1, $total);
        $pages = 1;
        $page = 1;
        $offset = 0;
    } else {
        $perPage = max(1, min(100, $perPage));
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;
    }
    $list = $pdo->prepare(
        'SELECT f.id,f.user_id,f.`subject`,f.category,f.related_subject,f.message,f.rating,f.status,f.created_at,f.updated_at,u.name AS sender_name,u.email AS sender_email '
        . 'FROM feedback f JOIN users u ON u.id=f.user_id WHERE ' . $whereSql
        . ' ORDER BY f.created_at DESC,f.id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset
    );
    $list->execute($params);

    return [
        'items' => $list->fetchAll(),
        'pagination' => ['page' => $page, 'pages' => $pages, 'per_page' => $perPage, 'total' => $total],
    ];
}

function feedbackStats(PDO $pdo, ?int $ownerId = null): array
{
    $sql = "SELECT COUNT(*) AS total,
        COALESCE(SUM(status='new'),0) AS new_count,
        COALESCE(SUM(status='resolved'),0) AS resolved_count
        FROM feedback";
    if ($ownerId !== null) {
        $query = $pdo->prepare($sql . ' WHERE user_id=?');
        $query->execute([$ownerId]);
        $stats = $query->fetch();
    } else {
        $stats = $pdo->query($sql)->fetch();
    }
    return [
        'total' => (int)$stats['total'],
        'new' => (int)$stats['new_count'],
        'resolved' => (int)$stats['resolved_count'],
    ];
}
