<?php
require __DIR__ . '/../includes/feedback_helpers.php';

function feedbackTestExpect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$valid = feedbackValidateSubmission([
    'subject' => '  Study plan  ',
    'category' => 'suggestion',
    'message' => '  Add a weekly review reminder.  ',
    'rating' => '5',
    'related_subject_id' => '12',
]);
feedbackTestExpect($valid['errors'] === [], 'A valid submission should pass validation.');
feedbackTestExpect($valid['values']['subject'] === 'Study plan', 'Subject whitespace should be trimmed.');
feedbackTestExpect($valid['values']['message'] === 'Add a weekly review reminder.', 'Message whitespace should be trimmed.');
feedbackTestExpect($valid['values']['rating'] === 5 && $valid['values']['related_subject_id'] === 12, 'Optional numeric values should be normalized.');

$optional = feedbackValidateSubmission([
    'subject' => 'Question content',
    'category' => 'content_issue',
    'message' => 'The explanation is unclear.',
]);
feedbackTestExpect($optional['errors'] === [] && $optional['values']['rating'] === null, 'Rating and related subject should be optional.');

$maximumLengths = feedbackValidateSubmission([
    'subject' => str_repeat('s', 150),
    'category' => 'bug',
    'message' => str_repeat('m', 5000),
    'rating' => 1,
]);
feedbackTestExpect(
    $maximumLengths['errors'] === [] && $maximumLengths['values']['rating'] === 1,
    'Maximum-length text and the minimum rating should be accepted.'
);

$invalid = feedbackValidateSubmission([
    'subject' => str_repeat('s', 151),
    'category' => 'unknown',
    'message' => str_repeat('m', 5001),
    'rating' => ['5'],
    'related_subject_id' => '-1',
]);
feedbackTestExpect(
    array_keys($invalid['errors']) === ['subject', 'category', 'message', 'rating', 'related_subject_id'],
    'Invalid fields, unsupported values, and overlong text should be rejected.'
);

feedbackTestExpect(feedbackValidDate('2024-02-29') === '2024-02-29', 'A valid leap-day date should be accepted.');
feedbackTestExpect(feedbackValidDate('2023-02-29') === null, 'An impossible calendar date should be rejected.');
feedbackTestExpect(feedbackValidDate('2024-2-9') === null, 'Dates must use the ISO date format.');
feedbackTestExpect(feedbackValidDate(['2024-02-29']) === null, 'Non-string date input should be rejected.');

echo "Feedback helper tests passed.\n";
