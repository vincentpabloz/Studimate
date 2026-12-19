<?php
require __DIR__ . '/../includes/micro_helpers.php';
require_once __DIR__ . '/../includes/lesson_unit_helpers.php';

$json = '[{"title":"Unit one","content":"Short text about one idea.","takeaway":"One idea.","question":"What is it?","options":["A","B","C","D"],"answer":2}]';
$units = microParseUnits($json);
if (count($units) !== 1 || $units[0]['answer'] !== 2 || $units[0]['options'][1] !== 'B') {
    throw new RuntimeException('A valid unit should be parsed with its options and correct answer index.');
}

$fenced = "```json\n" . $json . "\n```";
if (count(microParseUnits($fenced)) !== 1) {
    throw new RuntimeException('JSON wrapped in code fences should still be parsed.');
}

$letter = microParseUnits('[{"title":"T","content":"C","takeaway":"K","question":"Q?","options":["a","b","c","d"],"answer":"C"}]');
if (count($letter) !== 1 || $letter[0]['answer'] !== 2) {
    throw new RuntimeException('A letter answer should become a zero-based index.');
}

$wrapped = microParseUnits('{"units":' . $json . '}');
if (count($wrapped) !== 1) {
    throw new RuntimeException('A {"units": [...]} wrapper should be accepted.');
}

$bad = microParseUnits('[{"title":"T","content":"C","takeaway":"K","question":"Q?","options":["a","b"],"answer":5},{"title":"","content":"C","question":"Q?","options":["a","b"],"answer":0}]');
if ($bad !== []) {
    throw new RuntimeException('Units with an out-of-range answer or missing title should be dropped.');
}

if (microParseUnits('not json at all') !== []) {
    throw new RuntimeException('Invalid AI text should produce no units.');
}

if (microChunkCounts(1) !== [10] || microChunkCounts(3) !== [4, 3, 3] || array_sum(microChunkCounts(10)) !== 10 || count(microChunkCounts(12)) !== 12
    || microChunkCounts(1, 15) !== [15] || array_sum(microChunkCounts(4, 25)) !== 25) {
    throw new RuntimeException('Unit counts per part should add up to the selected target.');
}

if (estimateStudyItemCapacity(str_repeat('word ', 100)) !== 4
    || estimateStudyItemCapacity(str_repeat('word ', 300)) !== 12) {
    throw new RuntimeException('Microlearning should estimate a feasible count for short and long lessons.');
}

if (strpos(microBuildPrompt('Title', 'Body text', 1, 1, 4), 'Split the material into 4 short units') === false) {
    throw new RuntimeException('The prompt should ask for the requested number of units.');
}

$unitText = "Introduction\n\n" . str_repeat('A short lesson paragraph. ', 120) . "\n\nSecond Section\n\n" . str_repeat('Another supported paragraph. ', 120);
$units = splitLessonUnits($unitText, 650, 10);
if (count($units) < 1 || count($units) > 10) {
    throw new RuntimeException('Lesson splitting should produce between one and ten units.');
}
foreach ($units as $unit) {
    if (lessonUnitWordCount($unit) < 100) {
        throw new RuntimeException('Small lesson units should be merged with neighboring content.');
    }
}
if (!sourceQuoteIsExact($unitText, 'A short lesson paragraph.') || sourceQuoteIsExact($unitText, 'invented material')) {
    throw new RuntimeException('Source quotes must be exact text copied from the lesson.');
}

echo "Micro helper tests passed.\n";
