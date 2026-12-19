# Course-partitioned study materials

## Stack and layout

This application uses PHP server-rendered pages, PDO/MySQL, optional APCu, and Gemini-backed generation. It does not use a client-side SPA hook or Redis.

| Layer | Location |
| --- | --- |
| Existing generation routes | `student/ai_tools.php`, `student/micro.php` |
| Material key, index, cache, lock, and lookup service | `includes/course_materials.php` |
| Durable generated-material library | `program_material_library` |
| Persistent study outputs | `study_tools` |
| Persistent microlearning units | `micro_units` |
| Program index, short-lived cache, and shared library migrations | `database/migrations/migrate_course_materials.php`, `database/migrations/migrate_program_materials.php`, `database/migrations/migrate_shared_program_material_library.php`, `database/migrations/migrate_chunk_material_coverage.php` |

The shared partition is the normalized major/program label from `users.major`. Students with the same normalized label can reuse generated study material when the source content and generation options match. Original lesson text, uploaded files, and extracted document text are not copied into the shared library.

The index stores a SHA-256 `program_key` and `content_key`, material type, exact source hash, storage reference, version, and timestamps. Content keys do not include per-student subject/lesson IDs or source version, so identical content in the same major can be reused; source hash, type, language, difficulty, and generation options still have to match. `program_material_library` stores the generated output independently of its source subject and lesson, so deleting the originating subject does not delete the shared copy. `course_material_cache` remains a short-lived cache with a ten-minute TTL and a 24-entry per-program LRU bound.

## Lookup and generation

`courseMaterialContentKey()` hashes the normalized major key, material type, source hash, difficulty, language, and generation options. `courseMaterialFind()` checks the APCu content bucket, then the durable program library, and finally the subject index and short-lived cache. The library lookup does not depend on the originating user's subject or lesson still existing.

Whole-lesson outputs are checked by exact source hash first. Near-exact semantic whole-lesson reuse is also allowed only when the major, type, variant, and generation settings match, cosine similarity is at least `0.95`, and source word counts are within 15%. After a whole-lesson miss, the standard summary, quiz, flashcard, and microlearning generators split the source into sections and look up each section independently. The same semantic threshold and 15% size guard apply to section matches, preventing a short subset from reusing a larger section's complete output. Matched sections are reused; only missing sections are generated. Structured outputs are combined while retaining their section/item shapes and requested quiz/flashcard counts.

The shared library stores generated section outputs and word-count metadata; normalized source hashes and embeddings remain in `content_embedding_cache`. It does not store original lesson text or uploaded files. Legacy whole-lesson outputs are rebuilt into section outputs lazily when a compatible request arrives and the original lesson source is still available. Rebuilding can incur a one-time AI generation cost. If the original lesson was deleted before rebuilding, the source sections cannot be reconstructed, so the system safely generates the new request rather than inferring partial coverage from the old whole output.

The generation routes follow this sequence:

1. Check the durable library for the student's major and exact whole-lesson content.
2. On a whole-lesson miss, split the source and check every compatible section in the shared library.
3. If a section cache miss could be covered by an available legacy whole lesson, rebuild the matching legacy section output once and store it.
4. Reuse matching sections, generate only missing sections, then aggregate and validate the resulting study material.
5. Store section outputs in the durable library and the complete result in the existing lesson/cache storage. The shared copies remain available if a user deletes their subject.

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
- MySQL stores the durable shared output separately from the subject-scoped index and temporary cache.
- Content hashes and program keys isolate changed lessons and program changes without invalidating other programs.
- Cache expiry and LRU cleanup remove stale temporary content and its index references; durable generated materials are not evicted when a subject or lesson is deleted.

## Why partition by program?

The previous implementation partitioned lookup by each user's `subjects.id`, so students in the same major could not reliably retain or reuse material after a source subject was deleted. The major key groups students by their saved profile label, while exact source hashes and generation options prevent reusing output for different lesson content.

## Current boundaries

The app's current UI is server-rendered. This implementation provides server-side course caching and cache-first generation, but does not add a browser-side stale-while-revalidate hook or convert every saved-material list to lazy content loading. Standard study material types in use today are summaries, quizzes, flashcards, and microlearning; the key/index support reviewer records, but no reviewer generator is currently wired into the UI.

The clean admin-only preset at `database/studimate_schema_admin_only.sql` includes the program index, cache, durable library, and section word-count metadata. For an existing database, run the migrations from the project root:

```powershell
php database\migrations\run_migrations.php
```
