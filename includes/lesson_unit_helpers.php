<?php

require_once __DIR__ . '/content_helpers.php';

function lessonUnitWordCount(string $text): int
{
    return count(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: []);
}

function lessonUnitLooksLikeHeading(string $line): bool
{
    $line = trim($line);
    if ($line === '' || lessonUnitWordCount($line) > 14) {
        return false;
    }
    return preg_match('/^#{1,6}\s+\S/u', $line)
        || preg_match('/^(?:chapter|section|part|lesson|module|unit)\b/i', $line)
        || preg_match('/^[A-Z][A-Z0-9 .,&()\/\-]{2,}$/u', $line)
        || preg_match('/[.:]$/', $line);
}

function splitLessonUnits(string $text, int $targetWords = 650, int $maxUnits = 10): array
{
    $text = normalizeLessonContent($text);
    if ($text === '') {
        return [];
    }
    $totalWords = lessonUnitWordCount($text);
    if ($totalWords < 100) {
        return [$text];
    }

    $sections = [];
    $buffer = [];
    foreach (preg_split('/\n/u', $text) ?: [] as $line) {
        $trimmed = trim($line);
        if ($trimmed !== '' && $buffer && lessonUnitLooksLikeHeading($trimmed)) {
            $sections[] = trim(implode("\n", $buffer));
            $buffer = [];
        }
        $buffer[] = $line;
    }
    if ($buffer) {
        $sections[] = trim(implode("\n", $buffer));
    }

    $paragraphUnits = [];
    foreach ($sections as $section) {
        $sectionWords = lessonUnitWordCount($section);
        if ($sectionWords >= 100 && $sectionWords <= 800) {
            $paragraphUnits[] = $section;
            continue;
        }

        $paragraphs = preg_split('/\n\s*\n/u', $section) ?: [$section];
        $bufferText = '';
        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if ($paragraph === '') {
                continue;
            }
            $candidate = $bufferText === '' ? $paragraph : $bufferText . "\n\n" . $paragraph;
            if ($bufferText !== '' && lessonUnitWordCount($candidate) > $targetWords) {
                $paragraphUnits[] = trim($bufferText);
                $bufferText = $paragraph;
            } else {
                $bufferText = $candidate;
            }
        }
        if (trim($bufferText) !== '') {
            $paragraphUnits[] = trim($bufferText);
        }
    }

    $merged = [];
    foreach ($paragraphUnits as $unit) {
        if (lessonUnitWordCount($unit) < 100 && $merged) {
            $merged[count($merged) - 1] .= "\n\n" . $unit;
        } elseif (lessonUnitWordCount($unit) < 100 && !empty($paragraphUnits)) {
            $merged[] = $unit;
        } else {
            $merged[] = $unit;
        }
    }

    if (count($merged) > $maxUnits) {
        $buckets = array_fill(0, $maxUnits, '');
        foreach ($merged as $index => $unit) {
            $bucket = (int)floor($index * $maxUnits / count($merged));
            $buckets[$bucket] .= ($buckets[$bucket] === '' ? '' : "\n\n") . $unit;
        }
        $merged = array_values(array_filter(array_map('trim', $buckets), 'strlen'));
    }

    if (count($merged) > 1) {
        if (lessonUnitWordCount($merged[0]) < 100) {
            $merged[1] = $merged[0] . "\n\n" . $merged[1];
            array_shift($merged);
        }
        $last = count($merged) - 1;
        if ($last > 0 && lessonUnitWordCount($merged[$last]) < 100) {
            $merged[$last - 1] .= "\n\n" . $merged[$last];
            array_pop($merged);
        }
    }

    return array_values(array_filter(array_map('trim', $merged), 'strlen')) ?: [$text];
}

function lessonUnitSourceHash(string $text): string
{
    return hash('sha256', normalizeLessonContent($text));
}

function sourceQuoteIsExact(string $sourceText, string $quote): bool
{
    $quote = trim($quote);
    if ($quote === '') {
        return false;
    }
    return str_contains($sourceText, $quote);
}

function saveLessonUnitOutputs(PDO $pdo, array $lesson, int $unitIndex, string $sourceText, array $outputs): void
{
    $summary = json_encode($outputs['summary'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $flashcards = json_encode($outputs['flashcards'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $quiz = json_encode($outputs['questions'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $hashes = lessonContentHashes($sourceText);
    $query = $pdo->prepare(
        'INSERT INTO lesson_units (lesson_id,source_hash,source_version,unit_index,source_text,summary_json,flashcards_json,quiz_json)
         VALUES (?,?,?,?,?,?,?,?)
         ON DUPLICATE KEY UPDATE source_hash=VALUES(source_hash),source_text=VALUES(source_text),
         summary_json=VALUES(summary_json),flashcards_json=VALUES(flashcards_json),quiz_json=VALUES(quiz_json),generated_at=CURRENT_TIMESTAMP'
    );
    $query->execute([
        (int)$lesson['id'],
        $hashes['normalized_content_hash'],
        lessonSourceVersion($lesson),
        $unitIndex,
        $sourceText,
        $summary,
        $flashcards,
        $quiz,
    ]);
}

function loadLessonUnitOutputs(PDO $pdo, array $lesson): array
{
    $query = $pdo->prepare(
        'SELECT unit_index,source_text,summary_json,flashcards_json,quiz_json
         FROM lesson_units
         WHERE lesson_id=? AND source_version=?
         ORDER BY unit_index'
    );
    $query->execute([
        (int)$lesson['id'],
        lessonSourceVersion($lesson),
    ]);
    $units = [];
    foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $units[(int)$row['unit_index']] = [
            'source_text' => (string)$row['source_text'],
            'summary' => json_decode((string)$row['summary_json'], true) ?: [],
            'flashcards' => json_decode((string)$row['flashcards_json'], true) ?: [],
            'questions' => json_decode((string)$row['quiz_json'], true) ?: [],
        ];
    }
    ksort($units);
    return array_values($units);
}

function assembleWholeLessonQuiz(array $unitOutputs, int $maximum = 15): array
{
    $questionGroups = [];
    foreach ($unitOutputs as $unit) {
        $questionGroups[] = is_array($unit['questions'] ?? null) ? $unit['questions'] : [];
    }
    $questions = [];
    $round = 0;
    while (count($questions) < $maximum) {
        $added = false;
        foreach ($questionGroups as $group) {
            if (isset($group[$round])) {
                $questions[] = $group[$round];
                $added = true;
                if (count($questions) >= $maximum) {
                    break;
                }
            }
        }
        if (!$added) {
            break;
        }
        $round++;
    }
    return $questions;
}
