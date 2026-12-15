<?php
session_start();
require __DIR__ . '/../includes/lesson_generation_flow.php';

$selected = normalizeLessonGenerationTypes(['quiz', 'unknown', 'quiz', 'microlearning']);
if ($selected !== ['quiz', 'microlearning']) {
    throw new RuntimeException('Only unique, supported study output types should be retained.');
}

queueLessonGenerationRequest(42, $selected);
if (consumeLessonGenerationRequest(42) !== $selected) {
    throw new RuntimeException('A queued generation request should be returned for its lesson.');
}
if (consumeLessonGenerationRequest(42) !== null) {
    throw new RuntimeException('A queued generation request should be consumed only once.');
}

queueLessonGenerationRequest(42, ['quiz']);
$_SESSION['queued_lesson_generations'][42]['created_at'] = time() - 601;
if (consumeLessonGenerationRequest(42) !== null) {
    throw new RuntimeException('Expired generation requests should not be consumed.');
}

echo "Lesson generation flow tests passed.\n";
