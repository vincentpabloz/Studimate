<?php
require __DIR__ . '/../includes/study_helpers.php';
require __DIR__ . '/../includes/generation_count_helpers.php';

$quiz = parseQuiz("Q: Which option is correct?\nA: First\nB: Second\nC: Third\nD: Fourth\nANSWER: C");
if (count($quiz) !== 1 || $quiz[0]['question'] !== 'Which option is correct?' || $quiz[0]['options'][2] !== 'Third' || $quiz[0]['correct'] !== 2) {
    throw new RuntimeException('Saved quiz content should parse into its question and correct answer.');
}

$flashcards = parseFC("FRONT: Term\nBACK: Definition\nFRONT: Second term\nBACK: Second definition");
if (count($flashcards) !== 2 || $flashcards[1] !== ['front' => 'Second term', 'back' => 'Second definition', 'hints' => []]) {
    throw new RuntimeException('Saved flashcards should parse into interactive front/back cards.');
}
$jsonFlashcards = json_encode([
    'flashcards' => [[
        'front' => 'A process plants use to convert light energy into chemical energy.',
        'back' => 'Photosynthesis',
        'hints' => ['P', 'Light conversion', 'Plants use sunlight to make stored food.'],
    ]],
]);
if (parseFC($jsonFlashcards)[0]['hints'] !== ['P', 'Light conversion', 'Plants use sunlight to make stored food.']) {
    throw new RuntimeException('Saved flashcards should retain their pre-generated hints.');
}

if (parseQuiz('Invalid quiz') !== [] || parseFC('Invalid flashcards') !== []) {
    throw new RuntimeException('Invalid saved content should not produce study items.');
}

$capacityCases = [
    0 => 0,
    49 => 0,
    50 => 3,
    100 => 4,
    150 => 5,
    249 => 9,
    250 => 10,
    625 => 25,
    1000 => 25,
];
foreach ($capacityCases as $wordCount => $expected) {
    if (estimateStudyItemCapacity(str_repeat('word ', $wordCount)) !== $expected) {
        throw new RuntimeException('Short lesson capacity estimates should enforce the supported count limits.');
    }
}
if (lessonHasEnoughQuizQuestions(2) || !lessonHasEnoughQuizQuestions(3)) {
    throw new RuntimeException('Generated quizzes should require at least three questions.');
}

$prompts = [
    buildPrompt('quiz', 'Plants convert light energy.', 4, true),
    buildPrompt('flashcard', 'Plants convert light energy.', 4, true),
    buildPrompt('explanation', 'Plants convert light energy.', 4, true),
];
if ($prompts[0][0] !== $prompts[1][0] || $prompts[1][0] !== $prompts[2][0]
    || !str_contains($prompts[0][1], 'exactly 4 distinct multiple-choice questions')
    || !str_contains($prompts[1][1], 'definition-to-term flashcards')
    || !str_contains($prompts[1][1], 'Generate all three progressive hints as part of this same response')
    || !str_contains($prompts[2][1], 'related_background array')) {
    throw new RuntimeException('Study outputs should share one system prompt and use type-specific user prompts.');
}

$sourceOnlyPrompts = [
    buildPrompt('quiz', 'Plants convert light energy.', 4, false),
    buildPrompt('flashcard', 'Plants convert light energy.', 4, false),
    buildPrompt('explanation', 'Plants convert light energy.', 4, false),
];
if (!str_contains($sourceOnlyPrompts[0][0], 'every generated item must use source "document"')
    || !str_contains($sourceOnlyPrompts[1][1], 'Use accurate information from the supplied lesson material')
    || !str_contains($sourceOnlyPrompts[2][1], 'use only lesson-supported information')
    || !str_contains($sourceOnlyPrompts[2][1], 'related_background to an empty array')) {
    throw new RuntimeException('Source-only prompts must not request extended lesson knowledge.');
}

$validQuizJson = json_encode([
    'topic' => 'Photosynthesis',
    'questions' => [
        ['question' => 'What does photosynthesis convert?', 'options' => ['A' => 'Light energy', 'B' => 'Sound', 'C' => 'Heat', 'D' => 'Motion'], 'answer' => 'A', 'explanation' => 'Plants use light energy.', 'source' => 'document'],
        ['question' => ' What   does photosynthesis convert? ', 'options' => ['A' => 'Light energy', 'B' => 'Sound', 'C' => 'Heat', 'D' => 'Motion'], 'answer' => 'A', 'explanation' => 'Plants use light energy.', 'source' => 'document'],
    ],
], JSON_UNESCAPED_UNICODE);
$validationError = null;
$validatedQuiz = validateStudyOutput('quiz', $validQuizJson, 4, false, $validationError);
if ($validatedQuiz === null || count(parseQuiz($validatedQuiz)) !== 1 || parseQuiz($validatedQuiz)[0]['source'] !== 'document') {
    throw new RuntimeException('Valid JSON quizzes should be validated and duplicate questions removed.');
}
if (validateStudyOutput('quiz', "```json\n" . $validQuizJson . "\n```", 4, false, $validationError) === null) {
    throw new RuntimeException('JSON wrapped in a markdown code fence should be stripped and validated.');
}
$invalidQuiz = str_replace('"answer":"A"', '"answer":"Z"', $validQuizJson);
if (validateStudyOutput('quiz', $invalidQuiz, 4, false, $validationError) !== null) {
    throw new RuntimeException('Quiz answers outside A-D must be rejected.');
}
$invalidFlashcards = json_encode([
    'topic' => 'Photosynthesis',
    'flashcards' => [['front' => 'Photosynthesis', 'back' => 'Plants convert light into chemical energy.', 'source' => 'document']],
]);
if (validateStudyOutput('flashcard', $invalidFlashcards, 4, false, $validationError) !== null) {
    throw new RuntimeException('Flashcards that put the term on the front and an explanation on the back must be rejected.');
}
$validFlashcards = json_encode([
    'topic' => 'Photosynthesis',
    'flashcards' => [[
        'front' => 'The process plants use to convert light energy into stored chemical energy.',
        'back' => 'Photosynthesis',
        'hints' => ['P', 'Light conversion', 'Plants use sunlight to make stored food.'],
        'source' => 'document',
    ]],
]);
if (validateStudyOutput('flashcard', $validFlashcards, 4, false, $validationError) === null) {
    throw new RuntimeException('Flashcards should use a clear definition on the front and only the term on the back.');
}
$answerLeakingFlashcards = json_encode([
    'topic' => 'Photosynthesis',
    'flashcards' => [[
        'front' => 'Photosynthesis is the process plants use to convert light energy.',
        'back' => 'Photosynthesis',
        'hints' => ['P', 'Light conversion', 'Plants use sunlight to make stored food.'],
        'source' => 'document',
    ]],
]);
if (validateStudyOutput('flashcard', $answerLeakingFlashcards, 4, false, $validationError) !== null) {
    throw new RuntimeException('Flashcard definitions must not reveal their answer term.');
}
$invalidHints = json_decode($validFlashcards, true);
$invalidHints['flashcards'][0]['hints'][0] = 'X';
if (validateStudyOutput('flashcard', json_encode($invalidHints), 4, false, $validationError) !== null) {
    throw new RuntimeException('The first flashcard hint must be the first letter of its answer term.');
}
$summarySections = [];
for ($index = 1; $index <= 5; $index++) {
    $summarySections[] = ['heading' => 'Section ' . $index, 'content' => 'A supported lesson idea explains one concept. It is supported by the lesson.', 'source' => 'document'];
}
$summaryKeyTerms = [
    ['term' => 'Photosynthesis', 'definition' => 'Plants use light energy to make stored chemical energy.', 'source' => 'document'],
    ['term' => 'Chlorophyll', 'definition' => 'A green pigment that absorbs light for photosynthesis.', 'source' => 'document'],
];
$validSummary = json_encode([
    'topic' => 'Photosynthesis',
    'overview' => 'Plants use light energy. This process stores energy in chemical form.',
    'sections' => $summarySections,
    'key_terms' => $summaryKeyTerms,
    'related_background' => [
        ['point' => 'Chlorophyll absorbs light.', 'source' => 'extended'],
        ['point' => 'Energy conversion occurs in plant cells.', 'source' => 'extended'],
    ],
    'takeaways' => ['Light energy is used.', 'Energy is stored.', 'Plants carry out photosynthesis.'],
]);
if (validateStudyOutput('explanation', $validSummary, 0, true, $validationError) === null) {
    throw new RuntimeException('A complete structured summary should pass JSON validation: ' . $validationError);
}
$sourceOnlySummary = json_encode([
    'topic' => 'Photosynthesis',
    'overview' => 'Plants use light energy. This process stores energy in chemical form.',
    'sections' => $summarySections,
    'key_terms' => $summaryKeyTerms,
    'related_background' => [],
    'takeaways' => ['Light energy is used.', 'Energy is stored.', 'Plants carry out photosynthesis.'],
]);
if (validateStudyOutput('explanation', $sourceOnlySummary, 0, false, $validationError) === null
    || validateStudyOutput('explanation', $validSummary, 0, false, $validationError) !== null) {
    throw new RuntimeException('Source-only summaries must reject extended background points.');
}

echo "Study helper tests passed.\n";
