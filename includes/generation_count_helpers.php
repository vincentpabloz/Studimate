<?php

function estimateStudyItemCapacity(string $text): int
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $count = count($words);
    if ($count < 50) {
        return 0;
    }
    if ($count <= 150) {
        return min(5, max(3, (int)round(3 + 2 * max(0, $count - 50) / 100)));
    }
    return min(25, max(1, intdiv($count, 25)));
}

function lessonHasEnoughQuizQuestions(int $questionCount): bool
{
    return $questionCount >= 3;
}
