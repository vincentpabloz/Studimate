<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$host = getenv('DB_HOST') ?: 'localhost';
$database = getenv('DB_NAME') ?: 'studimate_db';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$port = getenv('DB_PORT') ?: '';

$candidates = array_filter([
    getenv('MYSQLDUMP_BINARY') ?: null,
    'C:\\xampp\\mysql\\bin\\mysqldump.exe',
    'C:\\xampp\\mysql-8.0\\bin\\mysqldump.exe',
    'mysqldump',
]);
$binary = null;
foreach ($candidates as $candidate) {
    if ($candidate === 'mysqldump') {
        exec('where mysqldump 2>NUL', $output, $status);
        if ($status === 0 && !empty($output[0])) {
            $binary = trim($output[0]);
            break;
        }
        continue;
    }
    if (is_file($candidate)) {
        $binary = $candidate;
        break;
    }
}
if (!$binary) {
    fwrite(STDERR, "mysqldump executable not found. Set MYSQLDUMP_BINARY or add mysqldump to PATH.\n");
    exit(1);
}

$backupDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'backups';
if (!is_dir($backupDir) && !mkdir($backupDir, 0750, true) && !is_dir($backupDir)) {
    fwrite(STDERR, "Could not create backup directory.\n");
    exit(1);
}
$file = $backupDir . DIRECTORY_SEPARATOR . $database . '_' . date('Ymd_His') . '.sql';

$args = [$binary, '--single-transaction', '--routines', '--triggers', '--events', '--host=' . $host];
if ($port !== '') {
    $args[] = '--port=' . $port;
}
$args[] = '--user=' . $user;
$args[] = $database;

$environment = null;
if ($password !== '') {
    $environment = [];
    foreach (array_merge($_SERVER, $_ENV) as $key => $value) {
        if (is_string($key) && (is_string($value) || is_int($value) || is_float($value) || is_bool($value))) {
            $environment[$key] = (string)$value;
        }
    }
    $environment['MYSQL_PWD'] = $password;
}
$process = proc_open($args, [
    0 => ['pipe', 'r'],
    1 => ['file', $file, 'w'],
    2 => ['pipe', 'w'],
], $pipes, null, $environment);
if (!is_resource($process)) {
    fwrite(STDERR, "Could not start mysqldump.\n");
    exit(1);
}
fclose($pipes[0]);
$stderr = stream_get_contents($pipes[2]);
fclose($pipes[2]);
$status = proc_close($process);
if ($status !== 0 || !is_file($file) || filesize($file) === 0) {
    if (is_file($file)) {
        unlink($file);
    }
    fwrite(STDERR, "Database backup failed.\n" . trim($stderr) . "\n");
    exit($status ?: 1);
}

echo "Database backup created: {$file}\n";
