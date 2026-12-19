<?php

require_once __DIR__ . '/lesson_unit_helpers.php';
require_once __DIR__ . '/study_helpers.php';

function splitStudyMaterialSections(string $text, string $type, int $requestedCount): array
{
    $maxUnits = $type === 'explanation'
        ? 7
        : min(10, max(1, $requestedCount));

    return splitLessonUnits($text, 650, $maxUnits);
}

function studySectionItemCounts(int $sectionCount, int $requestedCount): array
{
    $sectionCount = max(1, $sectionCount);
    $target = min(100, max($sectionCount, $requestedCount));
    $base = intdiv($target, $sectionCount);
    $extra = $target % $sectionCount;
    $counts = [];
    for ($index = 0; $index < $sectionCount; $index++) {
        $counts[] = $base + ($index < $extra ? 1 : 0);
    }
    return $counts;
}

function aggregateStudySectionOutputs(string $type, array $contents): ?string
{
    $outputs = [];
    foreach ($contents as $content) {
        $output = decodeStudyJson((string)$content);
        if (!$output) {
            return null;
        }
        $outputs[] = $output;
    }
    if (!$outputs) {
        return null;
    }

    $topics = [];
    foreach ($outputs as $output) {
        $topic = trim((string)($output['topic'] ?? ''));
        if ($topic !== '' && !in_array($topic, $topics, true)) {
            $topics[] = $topic;
        }
    }
    $topic = implode(' · ', $topics);

    if ($type === 'quiz' || $type === 'flashcard') {
        $field = $type === 'quiz' ? 'questions' : 'flashcards';
        $items = [];
        $seen = [];
        foreach ($outputs as $output) {
            foreach (($output[$field] ?? []) as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $identity = studyIdentity((string)($type === 'quiz' ? ($item['question'] ?? '') : ($item['back'] ?? '')));
                if ($identity !== '' && !isset($seen[$identity])) {
                    $seen[$identity] = true;
                    $items[] = $item;
                }
            }
        }
        return $items
            ? json_encode(['topic' => $topic, $field => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
            : null;
    }

    if ($type !== 'explanation') {
        return null;
    }

    $sections = [];
    $keyTerms = [];
    $background = [];
    $takeaways = [];
    $overview = [];
    $seen = [];
    foreach ($outputs as $output) {
        $overviewText = trim((string)($output['overview'] ?? ''));
        if ($overviewText !== '') {
            $overview[] = $overviewText;
        }
        foreach (($output['sections'] ?? []) as $section) {
            if (!is_array($section)) {
                continue;
            }
            $identity = studyIdentity((string)($section['heading'] ?? '') . ' ' . (string)($section['content'] ?? ''));
            if ($identity !== '' && !isset($seen[$identity])) {
                $seen[$identity] = true;
                $sections[] = $section;
            }
        }
        foreach (($output['key_terms'] ?? []) as $term) {
            if (!is_array($term)) {
                continue;
            }
            $identity = studyIdentity((string)($term['term'] ?? ''));
            if ($identity !== '' && !isset($seen[$identity])) {
                $seen[$identity] = true;
                $keyTerms[] = $term;
            }
        }
        foreach (($output['related_background'] ?? []) as $point) {
            if (!is_array($point)) {
                continue;
            }
            $identity = studyIdentity((string)($point['point'] ?? ''));
            if ($identity !== '' && !isset($seen[$identity])) {
                $seen[$identity] = true;
                $background[] = $point;
            }
        }
        foreach (($output['takeaways'] ?? []) as $takeaway) {
            $identity = studyIdentity((string)$takeaway);
            if ($identity !== '' && !isset($seen[$identity])) {
                $seen[$identity] = true;
                $takeaways[] = $takeaway;
            }
        }
    }

    if (!$sections || count($keyTerms) < 2 || count($takeaways) < 3) {
        return null;
    }

    return json_encode([
        '_chunked' => true,
        'topic' => $topic,
        'overview' => implode(' ', $overview),
        'sections' => $sections,
        'key_terms' => $keyTerms,
        'related_background' => $background,
        'takeaways' => $takeaways,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}
