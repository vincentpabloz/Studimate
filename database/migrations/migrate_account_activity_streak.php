<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

$pdo->exec("
    CREATE TABLE IF NOT EXISTS user_activity_days (
        user_id INT NOT NULL,
        activity_date DATE NOT NULL,
        PRIMARY KEY (user_id, activity_date)
    )
");

$pdo->exec("
    INSERT IGNORE INTO user_activity_days (user_id, activity_date)
    SELECT id, DATE(last_login_at)
    FROM users
    WHERE last_login_at IS NOT NULL
");

echo "Account activity streak migration complete.\n";
