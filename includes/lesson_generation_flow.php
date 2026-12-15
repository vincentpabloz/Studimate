<?php

function normalizeLessonGenerationTypes($types): array
{
    if (!is_array($types)) {
        return [];
    }

    $allowed = ['explanation', 'microlearning', 'quiz', 'flashcard'];
    $selected = [];
    foreach ($types as $type) {
        if (is_string($type) && in_array($type, $allowed, true) && !in_array($type, $selected, true)) {
            $selected[] = $type;
        }
    }
    return $selected;
}

function queueLessonGenerationRequest(int $lessonId, array $types): void
{
    $types = normalizeLessonGenerationTypes($types);
    if ($lessonId < 1 || !$types) {
        throw new InvalidArgumentException('A lesson and at least one study output are required.');
    }
    if (!isset($_SESSION['queued_lesson_generations']) || !is_array($_SESSION['queued_lesson_generations'])) {
        $_SESSION['queued_lesson_generations'] = [];
    }
    $_SESSION['queued_lesson_generations'][$lessonId] = [
        'types' => $types,
        'created_at' => time(),
    ];
}

function consumeLessonGenerationRequest(int $lessonId): ?array
{
    if ($lessonId < 1 || !isset($_SESSION['queued_lesson_generations'][$lessonId])) {
        return null;
    }
    $request = $_SESSION['queued_lesson_generations'][$lessonId];
    unset($_SESSION['queued_lesson_generations'][$lessonId]);
    if (!is_array($request) || time() - (int)($request['created_at'] ?? 0) > 600) {
        return null;
    }
    $types = normalizeLessonGenerationTypes($request['types'] ?? []);
    return $types ? $types : null;
}
