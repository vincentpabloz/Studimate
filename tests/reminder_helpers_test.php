<?php
require __DIR__ . '/../includes/reminder_helpers.php';

$today = new DateTimeImmutable('2026-12-15', new DateTimeZone('Asia/Manila'));
$cases = [
    ['2026-12-14', null, true],
    ['2026-12-15', null, true],
    ['2026-12-16', null, true],
    ['2026-12-17', null, false],
    ['2026-12-16', '2026-12-14', true],
    ['2026-12-16', '2026-12-15', false],
    ['2026-12-16', '2026-12-16', false],
    ['2026-12-15', '2026-12-15', false],
    ['2026-12-14', '2026-12-14', false],
];

foreach ($cases as [$dueDate, $lastReminded, $expected]) {
    $actual = shouldSendReviewReminder($dueDate, $lastReminded, $today);
    if ($actual !== $expected) {
        throw new RuntimeException("Unexpected reminder eligibility for due $dueDate and last reminder " . ($lastReminded ?? 'never') . '.');
    }
}

$dueDate = '2026-12-16';
$lastReminded = '2026-12-15';
$today = new DateTimeImmutable('2026-12-16', new DateTimeZone('Asia/Manila'));
if (!shouldSendReviewReminder($dueDate, $lastReminded, $today)) {
    throw new RuntimeException('A review should be eligible again on its due date after a day-before reminder.');
}

echo "Review reminder tests passed.\n";
