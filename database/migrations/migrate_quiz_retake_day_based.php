<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

$pdo->exec("
    UPDATE quiz_results
    SET next_retake_at = DATE_ADD(
        DATE(completed_at),
        INTERVAL (CASE
            WHEN score*100/NULLIF(total,0) >= 80 THEN 7
            WHEN score*100/NULLIF(total,0) >= 50 THEN 3
            ELSE 1
        END) DAY
    )
");

echo "Day-based quiz retake migration complete.\n";
