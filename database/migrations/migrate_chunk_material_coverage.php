<?php
// Run once from the project root: php database/migrations/migrate_chunk_material_coverage.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

$columns = $pdo->query("SHOW COLUMNS FROM program_material_library LIKE 'source_words'")->fetchAll(PDO::FETCH_ASSOC);
if (!$columns) {
    $pdo->exec('ALTER TABLE program_material_library ADD source_words INT UNSIGNED NOT NULL DEFAULT 0 AFTER version');
}

echo "Chunk-level material coverage metadata ready.\n";
