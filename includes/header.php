<?php
$requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$requestedPath = is_string($requestedPath) ? $requestedPath : '';
$requestedDirectory = strtolower(basename(dirname($requestedPath)));
$legacyRoutes = [
    'ai_tools.php', 'admin.php', 'admin_activity.php', 'admin_attempt_progress.php',
    'admin_content_reuse.php', 'admin_course_progress.php', 'admin_feedback.php',
    'admin_health.php', 'admin_lessons.php', 'admin_profile.php', 'admin_trends.php',
    'admin_users.php', 'change_temporary_password.php', 'dashboard.php',
    'evaluate.php', 'forgot_password.php', 'lessons.php', 'logout.php', 'micro.php',
    'profile.php', 'progress.php', 'recommendations.php', 'register.php',
    'reset_password.php', 'schedule.php', 'study.php', 'subjects.php',
    'unsubscribe.php',
];
if (!in_array($requestedDirectory, ['admin', 'auth', 'modules', 'student'], true)
    && in_array(strtolower(basename($requestedPath)), $legacyRoutes, true)) {
    $base = './';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="<?= $base ?? '' ?>assets/images/studimate-favicon.png?v=<?=filemtime(__DIR__ . '/../assets/images/studimate-favicon.png')?>">
<title><?= $pageTitle ?? 'StudiMate' ?></title>
<script src="<?= $base ?? '' ?>assets/js/theme.js?v=<?=filemtime(__DIR__ . '/../assets/js/theme.js')?>"></script>
<link rel="stylesheet" href="<?= $base ?? '' ?>assets/css/style.css?v=<?=filemtime(__DIR__ . '/../assets/css/style.css')?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
