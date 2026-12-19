<?php

require __DIR__ . '/../includes/study_section_helpers.php';
require __DIR__ . '/../includes/course_materials.php';

function expectSectionValue($expected, $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message);
    }
}

expectSectionValue([2, 2, 1], studySectionItemCounts(3, 5), 'Requested quiz/card counts should be allocated across sections.');
expectSectionValue([1, 1, 1], studySectionItemCounts(3, 0), 'Every section should receive an item when count is automatic.');
if (courseMaterialSectionLengthCompatible(50, 70)) {
    throw new RuntimeException('A substantially smaller section must not be reused as a semantic match.');
}
if (!courseMaterialSectionLengthCompatible(95, 100)) {
    throw new RuntimeException('Near-equal section sizes should remain eligible for semantic matching.');
}

$sourceSections = [];
for ($index = 1; $index <= 7; $index++) {
    $sourceSections[] = "TOPIC " . $index . "\n\n" . str_repeat('supported detail ', 65);
}
$existingSections = splitStudyMaterialSections(implode("\n\n", $sourceSections), 'quiz', 15);
$requestedSections = splitStudyMaterialSections(implode("\n\n", array_slice($sourceSections, 0, 5)), 'quiz', 15);
expectSectionValue(7, count($existingSections), 'The 70% source should remain divided into independently matchable sections.');
expectSectionValue(5, count($requestedSections), 'The 50% request should include only its provided sections.');
foreach ($requestedSections as $index => $section) {
    if (!hash_equals(lessonUnitSourceHash($section), lessonUnitSourceHash($existingSections[$index]))) {
        throw new RuntimeException('A supplied section should match only its equivalent existing section.');
    }
}

$summarySection = static function (string $suffix): string {
    return json_encode([
        'topic' => 'Plant biology',
        'overview' => 'Plants use light to support growth. The process produces useful compounds.',
        'sections' => [
            ['heading' => 'Core process ' . $suffix, 'content' => 'Plants use light energy. This supports a chemical process.', 'source' => 'document'],
            ['heading' => 'Key result ' . $suffix, 'content' => 'The process creates stored energy. It also releases oxygen.', 'source' => 'document'],
        ],
        'key_terms' => [
            ['term' => 'Chlorophyll ' . $suffix, 'definition' => 'A green pigment that absorbs light.', 'source' => 'document'],
            ['term' => 'Glucose ' . $suffix, 'definition' => 'A sugar produced during the process.', 'source' => 'document'],
        ],
        'related_background' => [],
        'takeaways' => ['Light supports the process ' . $suffix . '.', 'The process stores energy ' . $suffix . '.', 'Oxygen is released ' . $suffix . '.'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
};

$combined = aggregateStudySectionOutputs('explanation', [
    $summarySection('one'),
    $summarySection('two'),
    $summarySection('three'),
    $summarySection('four'),
]);
$validationError = null;
$untrustedMarkerResult = $combined === null ? null : validateStudyOutput('explanation', $combined, 0, false, $validationError);
if ($untrustedMarkerResult !== null) {
    throw new RuntimeException('An aggregate marker must not weaken validation unless the caller explicitly permits it.');
}
$validated = $combined === null ? null : validateStudyOutput('explanation', $combined, 0, false, $validationError, null, true);
if ($validated === null) {
    throw new RuntimeException('Section summaries should aggregate into a valid study guide: ' . ($validationError ?? 'unknown error'));
}
$decoded = decodeStudyJson($validated);
expectSectionValue(true, $decoded['_chunked'] ?? false, 'Aggregated summaries should remain recognizable in the shared cache.');
expectSectionValue(8, count($decoded['sections'] ?? []), 'Aggregating sections should preserve details from every reused/generated section.');

echo "Study section helper tests passed.\n";
