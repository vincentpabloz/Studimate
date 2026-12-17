<?php
require __DIR__ . '/../includes/study_helpers.php';
require __DIR__ . '/../includes/generation_count_helpers.php';
require __DIR__ . '/../includes/micro_helpers.php';
require __DIR__ . '/../includes/study_bundle_helpers.php';

[$system, $prompt] = buildStudyBundlePrompt(
    ['explanation', 'microlearning', 'quiz', 'flashcard'],
    ['explanation' => 0, 'microlearning' => 1, 'quiz' => 3, 'flashcard' => 2],
    'Plants',
    'Plants use light to make food.',
    false
);
foreach (['"explanation"', '"microlearning"', '"quiz"', '"flashcard"'] as $key) {
    if (!str_contains($prompt, $key)) {
        throw new RuntimeException('A combined prompt should request each selected output.');
    }
}
if (substr_count($prompt, 'Plants use light to make food.') !== 1 || !str_contains($system, 'valid JSON')) {
    throw new RuntimeException('A combined prompt should include the lesson once and require JSON.');
}
if (!str_contains($prompt, 'descriptive definition or explanation without the answer term')
    || !str_contains($prompt, 'only the matching answer term')
    || !str_contains($prompt, 'Generate all three ordered hints in this same response')) {
    throw new RuntimeException('A combined flashcard prompt should require definition-to-term cards without answer leakage.');
}

$bundle = [
    'explanation' => [
        'topic' => 'Plants',
        'overview' => 'Plants use light to make food. This process supports plant growth.',
        'sections' => [
            ['heading' => 'Food', 'content' => 'Plants use light to make food. This process supports plant growth.', 'source' => 'document'],
            ['heading' => 'Energy', 'content' => 'Light provides energy for the process. Plants store some energy in chemical form.', 'source' => 'document'],
            ['heading' => 'Inputs', 'content' => 'Plants need light to make food. The lesson identifies light as an important input.', 'source' => 'document'],
        ],
        'key_terms' => [
            ['term' => 'Light energy', 'definition' => 'Energy from light used by plants.', 'source' => 'document'],
            ['term' => 'Plant growth', 'definition' => 'The development supported by food production.', 'source' => 'document'],
            ['term' => 'Food production', 'definition' => 'The process plants use to make food.', 'source' => 'document'],
        ],
        'related_background' => [],
        'takeaways' => ['Plants use light.', 'Plants make food.', 'The process supports growth.', 'Light provides energy.'],
    ],
    'microlearning' => [
        'units' => [[
            'title' => 'Plant food',
            'content' => 'Plants use light to make food.',
            'takeaway' => 'Light helps plants make food.',
            'question' => 'What do plants use to make food?',
            'options' => ['Light', 'Sound', 'Metal', 'Plastic'],
            'answer' => 0,
        ]],
    ],
    'quiz' => [
        'topic' => 'Plants',
        'questions' => [[
            'question' => 'What do plants use to make food?',
            'options' => ['A' => 'Light', 'B' => 'Sound', 'C' => 'Metal', 'D' => 'Plastic'],
            'answer' => 'A',
            'explanation' => 'Plants use light to make food.',
            'source' => 'document',
        ]],
    ],
    'flashcard' => [
        'topic' => 'Plants',
        'flashcards' => [[
            'front' => 'The process plants use to convert light energy into chemical energy.',
            'back' => 'Photosynthesis',
            'hints' => ['P', 'Light conversion', 'Plants use sunlight to make stored food.'],
            'source' => 'document',
        ]],
    ],
];
$results = parseStudyBundleResponse(
    json_encode($bundle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
    ['explanation', 'microlearning', 'quiz', 'flashcard'],
    ['explanation' => 0, 'microlearning' => 1, 'quiz' => 3, 'flashcard' => 2],
    false
);
foreach (['explanation', 'microlearning', 'quiz', 'flashcard'] as $type) {
    if (($results[$type]['content'] ?? null) === null || !empty($results[$type]['error'])) {
        throw new RuntimeException('A valid combined response should preserve valid ' . $type . ' output.');
    }
}
$bundle['quiz']['questions'][0]['answer'] = 'Z';
$partialResults = parseStudyBundleResponse(
    json_encode($bundle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
    ['explanation', 'quiz'],
    ['explanation' => 0, 'quiz' => 3],
    false
);
if (($partialResults['explanation']['content'] ?? null) === null
    || ($partialResults['quiz']['content'] ?? null) !== null
    || empty($partialResults['quiz']['error'])) {
    throw new RuntimeException('An invalid output should not discard other valid outputs from the bundle.');
}

echo "Study bundle helper tests passed.\n";
