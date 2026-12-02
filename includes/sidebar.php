<?php
function isActive($pages){return in_array(basename($_SERVER['PHP_SELF']),(array)$pages)?'active':'';}
$_initial = strtoupper(substr($_SESSION['user_name']??'S',0,1));
$_isSubjectsPage = basename($_SERVER['PHP_SELF']) === 'subjects.php';
$_notifCount = 0;
if(isset($pdo,$_SESSION['user_id'])){
  $nc=$pdo->prepare("SELECT COUNT(*) FROM review_schedule WHERE user_id=? AND next_review_date<=CURDATE()");
  $nc->execute([$_SESSION['user_id']]);
  $_notifCount=(int)$nc->fetchColumn();
  // Respect the "Review reminders" setting from the Profile page.
  $np=$pdo->prepare("SELECT notif_reviews FROM users WHERE id=?");
  $np->execute([$_SESSION['user_id']]);
  $_pref=$np->fetchColumn();
  if($_pref!==false&&!(int)$_pref)$_notifCount=0;
}
?>
<div class="app-layout<?= $_isSubjectsPage ? ' subjects-page-layout' : '' ?>">
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-icon"><i class="fas fa-book-open" aria-hidden="true"></i></div>
    <h1>StudiMate</h1>
    <button type="button" class="sidebar-back-button" id="sidebarBackButton" aria-label="Back to page" title="Back">
      <i class="fas fa-arrow-left" aria-hidden="true"></i>
    </button>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-item">
      <a href="<?=$base??''?>dashboard.php" class="<?=isActive('dashboard.php')?>">
        <i class="fas fa-th-large"></i> Dashboard
        <?php if(isActive('dashboard.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/subjects.php" class="<?=isActive(['subjects.php','lessons.php','study.php'])?>">
        <i class="fas fa-book-open"></i> Subjects
        <?php if(isActive(['subjects.php','lessons.php','study.php'])==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/ai_tools.php" class="<?=isActive('ai_tools.php')?>">
        <i class="fas fa-magic"></i> AI Tools
        <?php if(isActive('ai_tools.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/micro.php" class="<?=isActive('micro.php')?>">
        <i class="fas fa-bolt"></i> Microlearning
        <?php if(isActive('micro.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/schedule.php" class="<?=isActive('schedule.php')?>">
        <i class="fas fa-calendar-alt"></i> Schedule
        <?php if(isActive('schedule.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/progress.php" class="<?=isActive(['progress.php','recommendations.php'])?>">
        <i class="fas fa-chart-bar"></i> Analytics
        <?php if(isActive(['progress.php','recommendations.php'])==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>modules/profile.php" class="<?=isActive('profile.php')?>">
        <i class="fas fa-user"></i> Profile
        <?php if(isActive('profile.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
  </nav>

  <div class="sidebar-user">
    <div class="s-avatar"><?=htmlspecialchars($_initial)?></div>
    <div class="s-user-info">
      <p><?=htmlspecialchars($_SESSION['user_name']??'')?></p>
      <span><?=htmlspecialchars($_SESSION['user_email']??'')?></span>
    </div>
  </div>
  <div class="sidebar-logout">
    <a href="<?=$base??''?>logout.php" data-logout-confirm><i class="fas fa-sign-out-alt"></i> Log out</a>
  </div>
</aside>

<button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Close navigation menu" tabindex="-1"></button>

<div class="main-content">
<div class="topbar">
<div class="flex items-center gap-2">
  <button type="button" class="hamburger" id="sidebarToggle" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false">
    <i class="fas fa-bars" aria-hidden="true"></i>
  </button>
  <?php if($_isSubjectsPage):?>
  <span class="topbar-title">Subjects</span>
  <?php else:?>
  <span class="topbar-title"><?=$topbarTitle??'Dashboard'?></span>
  <?php endif;?>
  </div>
  <div class="topbar-right">
    <button type="button" class="topbar-icon-btn topbar-theme-toggle theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
      <span data-theme-icon aria-hidden="true">☾</span>
    </button>
    <button class="topbar-icon-btn" onclick="window.location='<?=$base??''?>modules/schedule.php'" title="Reviews due">
      <i class="fas fa-bell"></i>
      <?php if($_notifCount>0):?><span class="notif-badge"><?=$_notifCount?></span><?php endif;?>
    </button>
    <a href="<?=$base??''?>modules/profile.php" class="topbar-avatar" title="Profile">
      <?=htmlspecialchars($_initial)?>
    </a>
  </div>
</div>
