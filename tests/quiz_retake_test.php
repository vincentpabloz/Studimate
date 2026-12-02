<?php
require __DIR__ . '/../includes/quiz_retake.php';

$cases = [
    [0, 10, 1],
    [4, 10, 1],
    [49, 100, 1],
    [5, 10, 3],
    [7, 10, 3],
    [79, 100, 3],
    [8, 10, 7],
    [10, 10, 7],
];
foreach ($cases as [$score, $total, $expectedDays]) {
    if (quizRetakeDays($score, $total) !== $expectedDays) {
        throw new RuntimeException("Expected $expectedDays days for score $score/$total.");
    }
}

$completedAt = new DateTimeImmutable('2026-12-02 18:45:00', new DateTimeZone('Asia/Manila'));
$availabilityCases = [
    [1, '2026-12-03 00:00:00'],
    [3, '2026-12-05 00:00:00'],
    [7, '2026-12-09 00:00:00'],
];
foreach ($availabilityCases as [$days, $expectedDate]) {
    if (quizRetakeAvailableAt($completedAt, $days) !== $expectedDate) {
        throw new RuntimeException("Expected a day-based retake date of $expectedDate.");
    }
}

echo "Quiz retake rule tests passed.\n";
