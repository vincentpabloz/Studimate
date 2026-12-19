<?php
http_response_code(403);

$docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$projectRoot = str_replace('\\', '/', __DIR__);
$webBase = '';
if ($docRoot !== '' && str_starts_with(strtolower($projectRoot), strtolower($docRoot))) {
    $webBase = rtrim(substr($projectRoot, strlen($docRoot)), '/');
}
$webBase = $webBase === '' ? '' : '/' . trim($webBase, '/') . '/';
$publicBase = $webBase;
$assetBase = rtrim($webBase, '/');
$homeUrl = $assetBase . '/index.php';
$publicPage = 'forbidden';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Access Forbidden - StudiMate</title>
  <script src="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/assets/js/theme.js"></script>
  <link rel="stylesheet" href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/assets/css/landing.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="public-landing">
<?php include __DIR__ . '/includes/public_header.php'; ?>
<main class="landing-error-main">
  <section class="landing-error-card" aria-labelledby="errorTitle">
    <div class="landing-error-art" aria-hidden="true">
      <span class="landing-error-orbit landing-error-orbit-one"></span>
      <span class="landing-error-orbit landing-error-orbit-two"></span>
      <i class="fas fa-lock"></i>
      <span class="landing-error-code">403</span>
    </div>
    <p class="landing-eyebrow"><span></span> Access restricted</p>
    <h1 id="errorTitle">This page is off limits</h1>
    <p class="landing-error-copy">You do not have permission to view this resource. Check that you are signed in with an account that has access.</p>
    <a class="landing-button landing-button-primary" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">
      <i class="fas fa-arrow-left" aria-hidden="true"></i> Return to StudiMate
    </a>
  </section>
</main>
<footer class="landing-footer">
  <a class="landing-footer-brand" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">StudiMate</a>
  <span>Prepare with purpose. Make room for life.</span>
  <span><a href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/privacy.php">Privacy Policy</a> &nbsp; <a href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/terms.php">Terms &amp; Conditions</a></span>
</footer>
</body>
</html>
