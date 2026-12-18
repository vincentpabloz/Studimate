<?php
http_response_code(403);

$docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$projectRoot = str_replace('\\', '/', __DIR__);
$webBase = '';
if ($docRoot !== '' && str_starts_with(strtolower($projectRoot), strtolower($docRoot))) {
    $webBase = rtrim(substr($projectRoot, strlen($docRoot)), '/');
}
$webBase = $webBase === '' ? '' : '/' . ltrim($webBase, '/');
$assetBase = rtrim($webBase, '/') . '/assets';
$homeUrl = rtrim($webBase, '/') . '/index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Access Forbidden - StudiMate</title>
  <link rel="stylesheet" href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/landing.css">
</head>
<body>
<main class="landing-terms">
  <div class="landing-terms-inner" style="max-width:680px;text-align:center">
    <p class="landing-eyebrow" style="color:#6B7280">403 ERROR</p>
    <h1 style="font-size:3rem;margin:8px 0 12px">Access forbidden</h1>
    <p>You do not have permission to view this resource, or this area is restricted.</p>
    <p>If you think this is a mistake, check that you are signed in and that your account has the required access.</p>
    <p style="margin-top:28px">
      <a class="landing-button landing-button-primary" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">Return to StudiMate</a>
    </p>
  </div>
</main>
</body>
</html>
