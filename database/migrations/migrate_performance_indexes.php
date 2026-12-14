<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/performance_helpers.php';

ensureStudiMatePerformanceIndexes($pdo);

echo "Performance indexes migration complete.\n";
