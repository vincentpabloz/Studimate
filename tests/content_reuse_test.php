<?php
require __DIR__ . '/../includes/content_reuse_helpers.php';
require __DIR__ . '/../includes/study_helpers.php';

function expectSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message . '\nExpected: ' . var_export($expected, true) . '\nActual: ' . var_export($actual, true));
    }
}

$known = 'Previously stored chapter content.';
$novel = 'New chapter content.';
$combinedSource = combineLessonSourceText("Typed lesson notes.\n", 'Extracted document text.');
expectSame("Typed lesson notes.\n\nExtracted document text.", $combinedSource, 'Typed and extracted lesson sources should be combined without losing either source.');
expectSame('Typed lesson notes.', combineLessonSourceText(' Typed lesson notes. ', ''), 'Text-only lesson content should remain intact.');
$knownHash = hash('sha256', normalizeLessonContent($known));
$partition = partitionKnownKnowledgeChunks([
    ['content' => $known, 'page' => 1],
    ['content' => $novel, 'page' => 2],
], [$knownHash => 42]);
expectSame($novel, $partition['novel_content'], 'Only new material should be passed as a new lesson source.');
expectSame(false, $partition['chunks'][0]['is_novel'], 'Known chunks should be marked reusable.');
expectSame(true, $partition['chunks'][1]['is_novel'], 'New chunks should be marked novel.');
expectSame($novel, combineLessonChunkContent([['content' => $novel], ['content' => $novel]]), 'Reconstructed sources should remove exact repeated chunks.');

$lesson = ['id' => 1, 'version' => 1, 'content_hash' => 'source-v1'];
$keyV1 = studyOutputCacheKey([$lesson], 'explanation');
$lesson['version'] = 2;
$lesson['content_hash'] = 'source-v2';
expectSame(false, $keyV1 === studyOutputCacheKey([$lesson], 'explanation'), 'Edited content must invalidate output cache identity.');
expectSame(false, $keyV1 === studyOutputCacheKey([['id' => 1, 'version' => 1, 'content_hash' => 'source-v1']], 'quiz'), 'Output types must have separate cache identities.');

$sharedKey = sharedStudyOutputCacheKey([['title' => 'Lesson', 'content_hash' => 'source-v1']], 'quiz:n15');
expectSame($sharedKey, sharedStudyOutputCacheKey([['id' => 99, 'version' => 4, 'title' => 'Lesson', 'content_hash' => 'source-v1']], 'quiz:n15'), 'Shared cache identity should ignore account-specific lesson IDs and versions.');
expectSame(false, $sharedKey === sharedStudyOutputCacheKey([['title' => 'Lesson', 'content_hash' => 'different-source']], 'quiz:n15'), 'Shared cache identity must differ when lesson content differs.');
expectSame($sharedKey, sharedStudyOutputCacheKey([['title' => 'Different title', 'content_hash' => 'source-v1']], 'quiz:n15'), 'Shared cache identity should ignore different lesson titles when source content matches.');
expectSame(false, $sharedKey === sharedStudyOutputCacheKey([['title' => 'Lesson', 'content_hash' => 'source-v1']], 'flashcard:n15'), 'Shared cache identity must differ when output settings differ.');
expectSame(false, $sharedKey === sharedStudyOutputCacheKey([['title' => 'Lesson', 'content_hash' => 'source-v1']], 'quiz:n10'), 'Shared cache identity must differ when the requested item count differs.');

$oldSameThreshold = getenv('CONTENT_REUSE_SAME_THRESHOLD');
$oldSimilarThreshold = getenv('CONTENT_REUSE_SIMILAR_THRESHOLD');
putenv('CONTENT_REUSE_SAME_THRESHOLD');
putenv('CONTENT_REUSE_SIMILAR_THRESHOLD');
expectSame(['same' => 0.90, 'similar' => 0.75], contentReuseThresholds(), 'Reuse thresholds should default to the documented same and similar cutoffs.');
putenv('CONTENT_REUSE_SAME_THRESHOLD=0.95');
putenv('CONTENT_REUSE_SIMILAR_THRESHOLD=0.80');
expectSame(['same' => 0.95, 'similar' => 0.80], contentReuseThresholds(), 'Reuse thresholds should be configurable through the process environment.');
putenv('CONTENT_REUSE_SAME_THRESHOLD=0.70');
$invalidThresholdRejected = false;
try {
    contentReuseThresholds();
} catch (InvalidArgumentException $error) {
    $invalidThresholdRejected = true;
}
expectSame(true, $invalidThresholdRejected, 'Invalid similarity thresholds should fail explicitly.');
if ($oldSameThreshold === false) {
    putenv('CONTENT_REUSE_SAME_THRESHOLD');
} else {
    putenv('CONTENT_REUSE_SAME_THRESHOLD=' . $oldSameThreshold);
}
if ($oldSimilarThreshold === false) {
    putenv('CONTENT_REUSE_SIMILAR_THRESHOLD');
} else {
    putenv('CONTENT_REUSE_SIMILAR_THRESHOLD=' . $oldSimilarThreshold);
}

$vector = array_fill(0, 32, 0.0);
$vector[0] = 1.0;
expectSame(1.0, embeddingCosineSimilarity($vector, $vector), 'Cosine similarity should identify identical vectors.');
$orthogonal = array_fill(0, 32, 0.0);
$orthogonal[1] = 1.0;
expectSame(0.0, embeddingCosineSimilarity($vector, $orthogonal), 'Cosine similarity should handle orthogonal vectors.');

$combined = mergeStoredStudyContent([
    ['title' => 'Chapter 1', 'tool_content' => "Q: Shared\nA: one\nB: two\nC: three\nD: four\nANSWER: A"],
    ['title' => 'Chapter 2', 'tool_content' => "Q: Shared\nA: one\nB: two\nC: three\nD: four\nANSWER: A\nQ: New\nA: one\nB: two\nC: three\nD: four\nANSWER: B"],
], 'quiz');
expectSame(1, substr_count($combined, 'Q: Shared'), 'Combined quizzes should remove exact duplicates.');
expectSame(1, substr_count($combined, 'Q: New'), 'Combined quizzes should retain unique questions.');

$combinedFlashcards = mergeStoredStudyContent([
    ['tool_content' => json_encode([
        'topic' => 'Plants',
        'flashcards' => [[
            'front' => 'A process plants use to make food using sunlight.',
            'back' => 'Photosynthesis',
            'hints' => ['P', 'Sunlight', 'Plants make food using light.'],
        ]],
    ])],
    ['tool_content' => json_encode([
        'topic' => 'Plant cells',
        'flashcards' => [
            [
                'front' => 'The process that changes light energy into chemical energy.',
                'back' => 'Photosynthesis',
                'hints' => ['P', 'Light energy', 'Light becomes stored chemical energy.'],
            ],
            [
                'front' => 'The green pigment that captures light in plant cells.',
                'back' => 'Chlorophyll',
                'hints' => ['C', 'Green pigment', 'It helps plants capture light.'],
            ],
        ],
    ])],
], 'flashcard');
$combinedFlashcardData = json_decode((string)$combinedFlashcards, true);
expectSame(2, count($combinedFlashcardData['flashcards'] ?? []), 'Combined flashcards should deduplicate by answer term.');
expectSame(['P', 'Sunlight', 'Plants make food using light.'], $combinedFlashcardData['flashcards'][0]['hints'] ?? null, 'Combined flashcards should retain pre-generated hints.');

echo "Content reuse tests passed.\n";