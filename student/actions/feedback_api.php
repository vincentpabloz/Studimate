<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/feedback_helpers.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function feedbackApiRespond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (empty($_SESSION['user_id'])) {
    feedbackApiRespond(401, ['success' => false, 'message' => 'Sign in to access feedback.']);
}

$userId = (int)$_SESSION['user_id'];
$accountQuery = $pdo->prepare('SELECT role,is_active FROM users WHERE id=?');
$accountQuery->execute([$userId]);
$account = $accountQuery->fetch();
if (!$account || !(int)$account['is_active']) {
    feedbackApiRespond(401, ['success' => false, 'message' => 'Your account is not available.']);
}
$isAdmin = $account['role'] === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $scope = is_string($_GET['scope'] ?? null) ? $_GET['scope'] : '';
    if ($scope === '') {
        $scope = 'own';
    }
    if (!in_array($scope, ['own', 'admin'], true)) {
        feedbackApiRespond(400, ['success' => false, 'message' => 'Choose a valid feedback scope.']);
    }
    if ($scope === 'admin' && !$isAdmin) {
        feedbackApiRespond(403, ['success' => false, 'message' => 'Administrator access is required.']);
    }

    $pageValue = $_GET['page'] ?? 1;
    $pageInput = (is_string($pageValue) || is_int($pageValue)) ? filter_var($pageValue, FILTER_VALIDATE_INT) : false;
    $page = max(1, $pageInput === false ? 1 : $pageInput);
    $perPageValue = $_GET['per_page'] ?? 20;
    $perPageInput = (is_string($perPageValue) || is_int($perPageValue)) ? filter_var($perPageValue, FILTER_VALIDATE_INT) : false;
    $perPage = min(100, max(1, $perPageInput === false ? 20 : $perPageInput));
    $result = feedbackList(
        $pdo,
        $scope === 'own' ? $userId : null,
        [
            'q' => $_GET['q'] ?? '',
            'category' => $_GET['category'] ?? '',
            'status' => $_GET['status'] ?? '',
            'subject' => $_GET['subject'] ?? '',
            'from' => $_GET['from'] ?? '',
            'to' => $_GET['to'] ?? '',
        ],
        $page,
        $scope === 'own' ? 100 : $perPage
    );
    feedbackApiRespond(200, [
        'success' => true,
        'items' => $result['items'],
        'pagination' => $result['pagination'],
        'stats' => feedbackStats($pdo, $scope === 'own' ? $userId : null),
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    feedbackApiRespond(405, ['success' => false, 'message' => 'This request method is not supported.']);
}

$input = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($input)) {
    feedbackApiRespond(400, ['success' => false, 'message' => 'The request could not be read.']);
}

$csrfToken = $_SESSION['csrf_token'] ?? '';
$submittedToken = is_string($input['csrf_token'] ?? null) ? $input['csrf_token'] : '';
if (!is_string($csrfToken) || $csrfToken === '' || !hash_equals($csrfToken, $submittedToken)) {
    feedbackApiRespond(403, ['success' => false, 'message' => 'Your session expired. Reload the page and try again.']);
}

$action = is_string($input['action'] ?? null) ? $input['action'] : '';
if ($action === 'submit') {
    $validation = feedbackValidateSubmission($input);
    if ($validation['errors']) {
        feedbackApiRespond(422, ['success' => false, 'message' => 'Check the highlighted fields.', 'errors' => $validation['errors']]);
    }
    $values = $validation['values'];
    $relatedSubject = null;
    if ($values['related_subject_id'] !== null) {
        $subjectQuery = $pdo->prepare('SELECT subject_name FROM subjects WHERE id=? AND user_id=?');
        $subjectQuery->execute([$values['related_subject_id'], $userId]);
        $relatedSubject = $subjectQuery->fetchColumn();
        if ($relatedSubject === false) {
            feedbackApiRespond(422, [
                'success' => false,
                'message' => 'Check the highlighted fields.',
                'errors' => ['related_subject_id' => 'Choose a subject from your account.'],
            ]);
        }
    }

    $pdo->beginTransaction();
    try {
        $userLock = $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');
        $userLock->execute([$userId]);
        $limitQuery = $pdo->prepare('SELECT COUNT(*) FROM feedback WHERE user_id=? AND created_at>=DATE_SUB(NOW(), INTERVAL 1 HOUR)');
        $limitQuery->execute([$userId]);
        if ((int)$limitQuery->fetchColumn() >= 5) {
            $pdo->rollBack();
            feedbackApiRespond(429, ['success' => false, 'message' => 'You have reached the limit of 5 submissions per hour. Please try again later.']);
        }

        $insert = $pdo->prepare('INSERT INTO feedback (user_id,`subject`,category,related_subject,message,rating) VALUES (?,?,?,?,?,?)');
        $insert->execute([
            $userId,
            $values['subject'],
            $values['category'],
            $relatedSubject,
            $values['message'],
            $values['rating'],
        ]);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
    feedbackApiRespond(201, ['success' => true, 'message' => 'Your feedback was sent to the admin.']);
}

if (!$isAdmin) {
    feedbackApiRespond(403, ['success' => false, 'message' => 'Administrator access is required.']);
}

$feedbackIdInput = $input['id'] ?? null;
$feedbackId = (is_string($feedbackIdInput) || is_int($feedbackIdInput)) ? filter_var($feedbackIdInput, FILTER_VALIDATE_INT) : false;
if ($feedbackId === false || $feedbackId === null || $feedbackId < 1) {
    feedbackApiRespond(422, ['success' => false, 'message' => 'Choose a valid feedback item.']);
}

if ($action === 'update_status') {
    $status = is_string($input['status'] ?? null) ? $input['status'] : '';
    if (!in_array($status, ['read', 'resolved'], true)) {
        feedbackApiRespond(422, ['success' => false, 'message' => 'Choose Read or Resolved as the status.']);
    }
    $exists = $pdo->prepare('SELECT id FROM feedback WHERE id=?');
    $exists->execute([$feedbackId]);
    if (!$exists->fetchColumn()) {
        feedbackApiRespond(404, ['success' => false, 'message' => 'That feedback item no longer exists.']);
    }
    $update = $pdo->prepare('UPDATE feedback SET status=? WHERE id=?');
    $update->execute([$status, $feedbackId]);
    feedbackApiRespond(200, ['success' => true, 'message' => 'Feedback status updated.']);
}

if ($action === 'delete') {
    $delete = $pdo->prepare('DELETE FROM feedback WHERE id=?');
    $delete->execute([$feedbackId]);
    if ($delete->rowCount() !== 1) {
        feedbackApiRespond(404, ['success' => false, 'message' => 'That feedback item no longer exists.']);
    }
    feedbackApiRespond(200, ['success' => true, 'message' => 'Feedback deleted.']);
}

feedbackApiRespond(400, ['success' => false, 'message' => 'Choose a valid feedback action.']);
