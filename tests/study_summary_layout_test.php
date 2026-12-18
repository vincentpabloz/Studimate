<?php
require __DIR__ . '/../includes/study_helpers.php';

[$systemPrompt, $summaryPrompt] = buildPrompt('explanation', 'Photosynthesis uses sunlight, water, and carbon dioxide.', 0, false);
if (!str_contains($summaryPrompt, 'Create an informative, well-organized study guide')
    || !str_contains($summaryPrompt, '2-7 clearly named sections')
    || !str_contains($summaryPrompt, 'Preserve the lesson')
    || !str_contains($summaryPrompt, 'Do not omit useful material')
    || !str_contains($summaryPrompt, '"key_terms"')
    || !str_contains($systemPrompt, 'If extended knowledge is disabled')) {
    throw new RuntimeException('Summary generation should request detailed, categorized lesson content.');
}

$sections = [];
for ($index = 1; $index <= 3; $index++) {
    $sections[] = [
        'heading' => 'Section ' . $index,
        'content' => 'Plants capture light energy. They store it in chemical form.',
        'source' => 'document',
    ];
}
$summary = [
    'topic' => 'Photosynthesis',
    'overview' => 'Plants use light energy. This process stores energy in chemical form.',
    'sections' => $sections,
    'key_terms' => [
        ['term' => 'Chlorophyll', 'definition' => 'A green pigment that absorbs sunlight.', 'source' => 'document'],
        ['term' => 'Glucose', 'definition' => 'A sugar that stores chemical energy.', 'source' => 'document'],
        ['term' => 'Stomata', 'definition' => 'Small pores in leaves that allow gas exchange.', 'source' => 'document'],
    ],
    'related_background' => [],
    'takeaways' => [
        'Plants capture light energy.',
        'Water and carbon dioxide support the process.',
        'Energy is stored in glucose.',
        'Oxygen is released.',
    ],
];

$error = null;
$validated = validateStudyOutput('explanation', json_encode($summary), 0, false, $error);
if ($validated === null) {
    throw new RuntimeException('A detailed source-supported summary should validate: ' . $error);
}
$html = renderSummary($validated);
if (str_contains($html, 'LESSON SUMMARY')) {
    throw new RuntimeException('The rendered study guide should not show the lesson summary label.');
}
foreach (['study-summary-toc', 'study-summary-section-1', 'study-summary-vocabulary', 'Chlorophyll', 'study-summary-takeaways'] as $requiredMarkup) {
    if (!str_contains($html, $requiredMarkup)) {
        throw new RuntimeException('The rendered study guide is missing its ' . $requiredMarkup . ' structure.');
    }
}

$shortSummary = $summary;
$shortSummary['sections'][0]['content'] = 'A brief idea.';
if (validateStudyOutput('explanation', json_encode($shortSummary), 0, false, $error) !== null) {
    throw new RuntimeException('Summary sections that are too brief should be rejected.');
}

echo "Study summary layout tests passed.\n";
