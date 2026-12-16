<?php
require __DIR__ . '/../includes/course_helpers.php';

function courseTestExpect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

courseTestExpect(isStudimateCourse('BS Psychology'), 'A known legacy course value should be accepted.');
courseTestExpect(isStudimateCourse('Other'), 'The Other option should be accepted.');
courseTestExpect(!isStudimateCourse('Nursing'), 'An unlisted course should be rejected.');
courseTestExpect(
    studimateMajorProgramSuggestions() === [
        'BS Psychology',
        'Criminology',
        'BS Elementary Education',
        'BS Secondary Education',
        'Accountancy',
    ],
    'Major/program suggestions should contain only the five licensure programs.'
);
courseTestExpect(studimateCourseLabel('Criminology') === 'Criminology', 'A known course should keep its label.');
courseTestExpect(studimateCourseLabel('Other', '  BS Nursing  ') === 'BS Nursing', 'The custom course text should be trimmed for Other.');
courseTestExpect(studimateCourseLabel('Other', '   ') === 'Other', 'An empty custom course should fall back to Other.');
courseTestExpect(mapLegacyMajorToCourse('BS Psychology') === ['BS Psychology', null], 'Legacy psychology majors should map to the matching course.');
courseTestExpect(mapLegacyMajorToCourse('BS Accountancy') === ['Accountancy', null], 'Legacy accountancy majors should map to the matching course.');
courseTestExpect(mapLegacyMajorToCourse('Nursing') === ['Other', 'Nursing'], 'Unmatched legacy majors should be retained under Other.');

echo "Course helper tests passed.\n";
