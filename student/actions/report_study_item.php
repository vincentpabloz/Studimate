<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

function studyReportResponse(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    studyReportResponse(405, ['error' => 'Use POST to report a study item.']);
}
if (!isset($_SESSION['user_id'])) {
    studyReportResponse(401, ['error' => 'Please sign in again to report this item.']);
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/user_activity_helpers.php';
require __DIR__ . '/../../includes/study_helpers.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    studyReportResponse(400, ['error' => 'Invalid report request.']);
}
$lessonId = filter_var($input['lesson_id'] ?? null, FILTER_VALIDATE_INT);
$studyToolId = filter_var($input['study_tool_id'] ?? null, FILTER_VALIDATE_INT);
$itemIndex = filter_var($input['item_index'] ?? null, FILTER_VALIDATE_INT);
$toolType = $input['tool_type'] ?? '';
if (!$lessonId || $lessonId < 1 || !$studyToolId || $studyToolId < 1 || !$itemIndex || $itemIndex < 1 || !in_array($toolType, ['quiz', 'flashcard'], true)) {
    studyReportResponse(400, ['error' => 'Invalid study item.']);
}
$csrfToken = (string)($_SESSION['csrf_token'] ?? '');
if ($csrfToken === '' || !hash_equals($csrfToken, (string)($input['csrf_token'] ?? ''))) {
    studyReportResponse(403, ['error' => 'Your session expired. Reload the Study page and try again.']);
}

$query = $pdo->prepare("
    SELECT st.content
    FROM lessons l
    JOIN subjects s ON s.id=l.subject_id AND s.user_id=? AND s.archived_at IS NULL
    JOIN study_tools st ON st.lesson_id=l.id
      AND st.type=?
      AND st.source_version=l.version
      AND st.source_hash=l.content_hash
    WHERE l.id=? AND l.archived_at IS NULL AND st.id=?
    LIMIT 1
");
$query->execute([(int)$_SESSION['user_id'], $toolType, $lessonId, $studyToolId]);
$content = $query->fetchColumn();
if ($content === false) {
    studyReportResponse(404, ['error' => 'This saved study output is no longer available.']);
}
$items = $toolType === 'quiz' ? parseQuiz((string)$content) : parseFC((string)$content);
if ($itemIndex > count($items)) {
    studyReportResponse(400, ['error' => 'That study item is no longer available.']);
}

$save = $pdo->prepare('
    INSERT INTO study_tool_reports (user_id,lesson_id,tool_type,item_index)
    VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE created_at=CURRENT_TIMESTAMP
');
try {
    $save->execute([(int)$_SESSION['user_id'], $lessonId, $toolType, $itemIndex]);
    recordUserActivity(
        $pdo,
        (int)$_SESSION['user_id'],
        'report',
        'study_tool',
        $studyToolId,
        'Reported '.$toolType.' item '.$itemIndex
    );
} catch (PDOException $error) {
    error_log('Could not save study-item report: ' . $error->getMessage());
    studyReportResponse(500, ['error' => 'Could not save your report right now.']);
}
studyReportResponse(200, ['success' => true]);
