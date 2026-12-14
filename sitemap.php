<?php
header('Content-Type: application/xml; charset=UTF-8');
$host = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host .= '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$pages = ['/index.php', '/auth/register.php', '/privacy.php', '/terms.php'];
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($pages as $page) {
    echo '<url><loc>' . htmlspecialchars($host . $base . $page, ENT_XML1) . '</loc></url>';
}
echo '</urlset>';
