# Course-partitioned study materials

## Stack and layout

This application uses PHP server-rendered pages, PDO/MySQL, optional APCu, and Gemini-backed generation. It does not use a client-side SPA hook or Redis.

| Layer | Location |
| --- | --- |
| Existing generation routes | `student/ai_tools.php`, `student/micro.php` |
| Material key, index, cache, lock, and lookup service | `includes/course_materials.php` |
| Persistent study outputs | `study_tools` |
| Persistent microlearning units | `micro_units` |
| Course/program index and short-lived cache schema | `database/migrations/migrate_course_materials.php`, `database/migrations/migrate_program_materials.php` |

The shared partition is the normalized program label from `users.course`; when the user selects `Other`, `users.course_other` supplies the label. `users.major` is not used as the partition key. Each material record still points to a source subject and lesson for validation and display, but its lookup key is shared across students in the same program.

The index stores a SHA-256 `program_key` and `content_key`, material type, exact source hash, storage reference, version, and timestamps. Content keys do not include per-student subject/lesson IDs or source version, so identical content in the same program can be reused; source hash, type, language, difficulty, and generation options still have to match. A separate `course_material_cache` table stores temporary generated content with a ten-minute TTL and a 24-entry per-program LRU bound.

## Lookup and generation

`courseMaterialContentKey()` hashes the normalized program key, material type, exact source hash, difficulty, language, and generation options. `courseMaterialFind()` checks the program's APCu content bucket first, then the program metadata index, and fetches full content only after finding an index entry. If APCu is unavailable, the MySQL index and temporary content table remain the fallback.

The generation routes follow this sequence:

1. Check saved material for the student's program and exact lesson content.
2. On a miss, acquire a MySQL advisory lock for that content key.
3. Check again after acquiring the lock, so concurrent requests can reuse the first result.
4. Generate only if still missing; place new standard study outputs in the short-lived cache and persist microlearning in `micro_units`.
5. Update the program index. Reused standard outputs are also saved to the requesting student's lesson.

The server-rendered route uses the generic service for microlearning. The generator and save callback keep provider and storage details outside the key/index lookup:

```php
$result = getOrGenerateMaterial(
    $pdo,
    (int)$lesson['subject_id'],
    (int)$lesson['id'],
    'microlearning',
    [
        'source_hash' => (string)$lesson['content_hash'],
        'source_version' => (int)$lesson['version'],
        'variant' => ['count_mode' => 'auto'],
    ],
    fn() => microGenerate($pdo, $userId, $lesson, $apiKey, $error, null, 'auto'),
    function (array $units) use ($pdo, $lesson) {
        microSave($pdo, $lesson, $units, 'auto');
        $query = $pdo->prepare('SELECT id FROM micro_units WHERE lesson_id=? AND source_version=? AND count_mode=? AND unit_count=?');
        $query->execute([(int)$lesson['id'], (int)$lesson['version'], 'auto', count($units)]);
        return ['storage_table' => 'micro_units', 'material_id' => (int)$query->fetchColumn(), 'already_registered' => true];
    },
    $forceRegenerate
);
```

The save callback must persist the content and return its storage table and ID. `forceRegenerate` skips cache reads but still serializes generation and replaces the indexed material.

## Cache and invalidation

- APCu keeps per-program content and index buckets under `materials:program:{programKey}` and `materials:index:program:{programKey}`.
- MySQL stores the lightweight index separately from temporary content.
- Content hashes and program keys isolate changed lessons and program changes without invalidating other programs.
- Cache expiry and LRU cleanup remove stale temporary content and its index references; saved materials are not evicted.

## Why partition by program?

The previous implementation partitioned by each user's `subjects.id`, so students in the same program could not share generated material. The program key now groups students by their selected Course/Program value, while exact source hashes and generation options prevent reusing content for a different lesson.

## Current boundaries

The app's current UI is server-rendered. This implementation provides server-side course caching and cache-first generation, but does not add a browser-side stale-while-revalidate hook or convert every saved-material list to lazy content loading. Standard study material types in use today are summaries, quizzes, flashcards, and microlearning; the key/index support reviewer records, but no reviewer generator is currently wired into the UI.

The clean admin-only preset at `database/studimate_schema_admin_only.sql` includes the program index and cache tables. If upgrading a database that already has the earlier course-scoped index, run the migration from the project root:

```powershell
php database\migrations\migrate_program_materials.php
```
