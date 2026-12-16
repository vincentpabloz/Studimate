<?php

const STUDIMATE_COURSES = [
    'BS Psychology',
    'Criminology',
    'BS Elementary Education',
    'BS Secondary Education',
    'Accountancy',
    'Other',
];

function isStudimateCourse(string $course): bool
{
    return in_array($course, STUDIMATE_COURSES, true);
}

function studimateMajorProgramSuggestions(): array
{
    return array_values(array_filter(
        STUDIMATE_COURSES,
        static fn(string $course): bool => $course !== 'Other'
    ));
}

function studimateCourseLabel(string $course, ?string $courseOther = null): string
{
    if ($course === 'Other' && trim((string)$courseOther) !== '') {
        return trim((string)$courseOther);
    }
    return isStudimateCourse($course) ? $course : 'Other';
}

function mapLegacyMajorToCourse(string $major): array
{
    $value = mb_strtolower(trim($major));
    if ($value === '') {
        return ['Other', null];
    }
    if (str_contains($value, 'psycholog') || in_array($value, ['bs psych', 'psych'], true)) {
        return ['BS Psychology', null];
    }
    if (str_contains($value, 'criminolog') || in_array($value, ['crim', 'bs crim'], true)) {
        return ['Criminology', null];
    }
    if (str_contains($value, 'elementary education') || in_array($value, ['beed', 'b.e.e.d.'], true)) {
        return ['BS Elementary Education', null];
    }
    if (str_contains($value, 'secondary education') || in_array($value, ['bsed', 'b.s.e.d.'], true)) {
        return ['BS Secondary Education', null];
    }
    if (str_contains($value, 'account') || in_array($value, ['bsa', 'bs accountancy'], true)) {
        return ['Accountancy', null];
    }
    return ['Other', mb_substr(trim($major), 0, 150)];
}
