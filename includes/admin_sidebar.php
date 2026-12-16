<?php
// Administrator layout: its own sidebar, with none of the student pages (no Subjects, AI Tools, Schedule, etc.).
// Pages set $topbarTitle and $base before including this file, exactly like includes/sidebar.php.
$_adminInitial = strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1));
$_adminPage = basename($_SERVER['PHP_SELF']);
$_adminGroups = [
    'Home' => [
        'admin.php' => ['Overview', 'fa-tachometer-alt'],
    ],
    'Students' => [
        'admin_users.php' => ['Student accounts', 'fa-users'],
        'admin_feedback.php' => ['Feedback', 'fa-comment-dots'],
    ],
    'Learning' => [
        'admin_course_progress.php' => ['Program / major progress', 'fa-graduation-cap'],
        'admin_attempt_progress.php' => ['Quiz activity', 'fa-chart-line'],
    ],
    'Content' => [
        'admin_lessons.php' => ['Lesson library', 'fa-book'],
        'admin_content_reuse.php' => ['Reused AI content', 'fa-clone'],
    ],
    'System' => [
        'admin_trends.php' => ['AI & usage trends', 'fa-chart-line'],
        'admin_health.php' => ['System health', 'fa-heartbeat'],
        'admin_activity.php' => ['Activity log', 'fa-history'],
    ],
];
?>
<div class="app-layout">
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-brand">
      <div class="brand-logo" role="img" aria-label="StudiMate">
        <img class="brand-logo-light" src="<?= htmlspecialchars(($base ?? '') . 'assets/images/studimate-logo-horizontal-light.png') ?>" alt="">
        <img class="brand-logo-dark" src="<?= htmlspecialchars(($base ?? '') . 'assets/images/studimate-logo-horizontal-dark.png') ?>" alt="">
      </div>
      <span class="sidebar-brand-role">Admin</span>
    </div>
    <button type="button" class="sidebar-back-button" id="sidebarBackButton" aria-label="Back to page" title="Back">
      <i class="fas fa-arrow-left" aria-hidden="true"></i>
    </button>
  </div>

  <nav class="sidebar-nav admin-sidebar-nav" aria-label="Admin navigation">
    <?php foreach ($_adminGroups as $_group => $_items): ?>
    <div class="admin-nav-group">
      <span class="admin-nav-group-title"><?=htmlspecialchars($_group)?></span>
      <?php foreach ($_items as $_file => $_item): $_on = $_adminPage === $_file; ?>
    <div class="nav-item">
      <a href="<?= $base ?? '' ?>admin/<?= $_file ?>" class="<?= $_on ? 'active' : '' ?>"<?= $_on ? ' aria-current="page"' : '' ?>>
        <i class="fas <?= $_item[1] ?>"></i> <?= htmlspecialchars($_item[0]) ?>
        <?php if ($_on): ?><span class="nav-dot"></span><?php endif; ?>
      </a>
    </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-user">
    <div class="s-avatar"><?= htmlspecialchars($_adminInitial) ?></div>
    <div class="s-user-info">
      <p><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></p>
      <span>Administrator</span>
    </div>
  </div>
  <div class="sidebar-logout">
    <a href="<?= $base ?? '' ?>auth/logout.php" data-logout-confirm><i class="fas fa-sign-out-alt"></i> Log out</a>
  </div>
</aside>

<button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Close navigation menu" tabindex="-1"></button>

<div class="main-content">
<div class="topbar">
<div class="flex items-center gap-2">
  <button type="button" class="hamburger" id="sidebarToggle" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false">
    <i class="fas fa-bars" aria-hidden="true"></i>
  </button>
  <span class="topbar-title"><?= htmlspecialchars($topbarTitle ?? 'Administrator') ?></span>
  </div>
  <div class="topbar-right">
    <button type="button" class="topbar-icon-btn topbar-theme-toggle theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
      <span data-theme-icon aria-hidden="true">☾</span>
    </button>
    <a href="<?= $base ?? '' ?>admin/admin_profile.php" class="topbar-avatar" title="Profile"><?= htmlspecialchars($_adminInitial) ?></a>
  </div>
</div>
