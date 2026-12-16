<?php
require __DIR__ . '/../includes/course_materials.php';

function expectMaterialKeySame(string $expected, string $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message);
    }
}

$baseOptions = [
    'program_key' => courseMaterialProgramKey('BS Psychology'),
    'source_hash' => 'source-v1',
    'source_version' => 1,
    'difficulty' => 'standard',
    'language' => 'en',
    'variant' => ['count_mode' => 'auto'],
];
expectMaterialKeySame(
    courseMaterialProgramKey('BS Psychology'),
    courseMaterialProgramKey(' bs   psychology '),
    'Program keys should ignore case and repeated whitespace.'
);
expectMaterialKeySame(
    courseMaterialProgramKey('Computer Science'),
    courseMaterialProgramKey(' computer   science '),
    'Free-text program names should normalize case and repeated whitespace.'
);
expectMaterialKeySame(
    courseMaterialProgramKey(''),
    courseMaterialProgramKey('   '),
    'Students without a saved major should still have a stable material key.'
);
$key = courseMaterialContentKey(10, 20, 'summary', $baseOptions);
expectMaterialKeySame($key, courseMaterialContentKey(10, 20, 'summary', $baseOptions), 'Identical course material requests must have stable keys.');

$differentRequests = [
    [10, 20, 'summary', array_merge($baseOptions, ['program_key' => courseMaterialProgramKey('Criminology')])],
    [10, 20, 'quiz', $baseOptions],
    [10, 20, 'summary', array_merge($baseOptions, ['difficulty' => 'advanced'])],
    [10, 20, 'summary', array_merge($baseOptions, ['language' => 'tl'])],
    [10, 20, 'summary', array_merge($baseOptions, ['source_hash' => 'different-source'])],
];
foreach ($differentRequests as [$courseId, $topicId, $type, $options]) {
    if ($key === courseMaterialContentKey($courseId, $topicId, $type, $options)) {
        throw new RuntimeException('Program, type, source content, and generation options must partition material keys.');
    }
}
expectMaterialKeySame(
    $key,
    courseMaterialContentKey(99, 199, 'summary', array_merge($baseOptions, ['source_version' => 8])),
    'Identical source content in the same program should be shared across users and topics.'
);
expectMaterialKeySame(
    courseMaterialContentKey(10, 20, 'summary', $baseOptions),
    courseMaterialContentKey(10, 20, 'explanation', $baseOptions),
    'The existing explanation type should resolve to the summary material partition.'
);

$unsupportedTypeRejected = false;
try {
    courseMaterialContentKey(10, 20, 'unknown', $baseOptions);
} catch (InvalidArgumentException $error) {
    $unsupportedTypeRejected = true;
}
if (!$unsupportedTypeRejected) {
    throw new RuntimeException('Unsupported material types must be rejected explicitly.');
}

echo "Course material tests passed.\n";
