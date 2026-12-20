<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../../config/db.php';

foreach ([
    'subjects' => 'archived_at',
    'lessons' => 'archived_at',
] as $table => $column) {
    $check = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $check->execute([$column]);
    if (!$check->fetch()) {
        $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` DATETIME DEFAULT NULL");
        echo "Added {$table}.{$column}\n";
    }
}

$pdo->exec("CREATE TABLE IF NOT EXISTS user_activity_history (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(48) NOT NULL,
    entity_type VARCHAR(32) NOT NULL,
    entity_id INT DEFAULT NULL,
    summary VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_user_activity_history (user_id, created_at, id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

echo "User activity history ready.\n";
