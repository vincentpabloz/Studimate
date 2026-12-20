<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Not logged in']); exit; }
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/content_helpers.php';
require __DIR__ . '/../../includes/micro_helpers.php';
require_once __DIR__ . '/../../includes/user_activity_helpers.php';
$uid = (int)$_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) { http_response_code(400); echo json_encode(['error' => 'Invalid request.']); exit; }
if (!hash_equals((string)($_SESSION['csrf_token'] ?? ''), (string)($input['csrf_token'] ?? ''))) {
    http_response_code(403); echo json_encode(['error' => 'Your session expired. Reload and try again.']); exit;
}
$lessonId = (int)($input['lesson_id'] ?? 0);
$unitIndex = (int)($input['unit_index'] ?? -1);
$choice = (int)($input['choice'] ?? -1);
$unitCount = (int)($input['unit_count'] ?? 0);
$countMode = $input['count_mode'] ?? '';
if ($lessonId <= 0 || $unitIndex < 0 || $choice < 0 || $unitCount < 1 || $unitCount > MICRO_MAX_TARGET_UNITS
    || !is_string($countMode) || !in_array($countMode, ['auto', 'fixed'], true)
    || ($countMode === 'fixed' && !in_array($unitCount, [10, 15, 25], true))) {
    http_response_code(400); echo json_encode(['error' => 'Invalid request.']); exit;
}

// The lesson must belong to this student.
$st = $pdo->prepare('SELECT l.* FROM lessons l JOIN subjects s ON l.subject_id=s.id WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
$st->execute([$lessonId, $uid]);
$lesson = $st->fetch();
if (!$lesson) { http_response_code(403); echo json_encode(['error' => 'Unauthorized']); exit; }

// The correct answer is checked here on the server and never sent to the page beforehand.
$units = microLoad($pdo, $lesson, $unitCount, $countMode);
if (!$units || !isset($units[$unitIndex]) || $choice >= count($units[$unitIndex]['options'])) {
    http_response_code(400); echo json_encode(['error' => 'Unit not found.']); exit;
}
$answer = (int)$units[$unitIndex]['answer'];
$correct = $choice === $answer;
$pdo->prepare('INSERT INTO micro_progress (user_id,lesson_id,source_version,count_mode,unit_count,unit_index,is_correct) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE is_correct=GREATEST(is_correct,VALUES(is_correct)),attempts=attempts+1,completed_at=CURRENT_TIMESTAMP')
    ->execute([$uid, $lessonId, (int)$lesson['version'], $countMode, $unitCount, $unitIndex, $correct ? 1 : 0]);
recordUserActivity(
    $pdo,
    $uid,
    'microlearning',
    'lesson',
    $lessonId,
    'Answered microlearning unit '.($unitIndex+1).' for '.$lesson['title'].': '.($correct?'correct':'try again')
);
$progress = microProgress($pdo, $uid, $lesson, $unitCount, $countMode);
$correctTotal = count(array_filter($progress, fn($p) => $p['correct']));
echo json_encode(['success' => true, 'correct' => $correct, 'answer' => $answer, 'checked' => count($progress), 'correct_total' => $correctTotal, 'total' => count($units)]);
