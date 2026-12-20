<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$recommended = [
    'migrate_profile_setup.php',
    'migrate_account_activity_streak.php',
    'migrate_admin.php',
    'migrate_quiz_retake.php',
    'migrate_quiz_retake_day_based.php',
    'migrate_email_reminders.php',
    'migrate_user_courses.php',
    'migrate_admin_analytics.php',
    'migrate_feedback.php',
    'migrate_microlearning.php',
    'migrate_lesson_units.php',
    'migrate_content_reuse.php',
    'migrate_course_materials.php',
    'migrate_program_materials.php',
    'migrate_shared_program_material_library.php',
    'migrate_chunk_material_coverage.php',
    'migrate_study_output_reliability.php',
    'migrate_performance_indexes.php',
    'migrate_user_history_archive.php',
];

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$selected = [];
foreach ($args as $arg) {
    if (str_starts_with($arg, '--migration=')) {
        $selected[] = substr($arg, strlen('--migration='));
    }
}

$migrations = $selected ?: $recommended;
foreach ($migrations as $migration) {
    $migration = basename($migration);
    if (!in_array($migration, $recommended, true)) {
        fwrite(STDERR, "Migration not in the recommended safe list: {$migration}\n");
        fwrite(STDERR, "Repair scripts must be run explicitly and only after a backup.\n");
        exit(1);
    }

    $path = __DIR__ . DIRECTORY_SEPARATOR . $migration;
    if (!is_file($path)) {
        fwrite(STDERR, "Migration not found: {$migration}\n");
        exit(1);
    }

    if ($dryRun) {
        echo "[dry-run] {$migration}\n";
        continue;
    }

    echo "Running {$migration}...\n";
    $command = [PHP_BINARY, $path];
    $process = proc_open($command, [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes);
    if (!is_resource($process)) {
        fwrite(STDERR, "Could not start {$migration}.\n");
        exit(1);
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);
    if ($stdout !== '') {
        echo $stdout;
    }
    if ($stderr !== '') {
        fwrite(STDERR, $stderr);
    }
    if ($status !== 0 || str_contains($stdout, 'Connection failed') || str_contains($stderr, 'Connection failed')) {
        fwrite(STDERR, "Migration failed ({$migration}), exit code {$status}. Stop and restore from backup if needed.\n");
        exit($status ?: 1);
    }
}

echo $dryRun ? "Dry run complete.\n" : "Recommended migrations complete.\n";
