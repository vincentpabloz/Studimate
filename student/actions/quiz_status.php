<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../includes/quiz_retake.php';

$lessonId = filter_input(INPUT_GET, 'lesson_id', FILTER_VALIDATE_INT);
if (!$lessonId || $lessonId < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid quiz.']);
    exit;
}
$userId = (int)$_SESSION['user_id'];
$owner = $pdo->prepare('SELECT l.id FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
$owner->execute([$lessonId, $userId]);
if (!$owner->fetchColumn()) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

echo json_encode(['success' => true] + quizAttemptStatus($pdo, $userId, $lessonId));
