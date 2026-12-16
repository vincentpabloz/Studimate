<?php
function isActive($pages){return in_array(basename($_SERVER['PHP_SELF']),(array)$pages)?'active':'';}
$_initial = strtoupper(substr($_SESSION['user_name']??'S',0,1));
$_isSubjectsPage = basename($_SERVER['PHP_SELF']) === 'subjects.php';
$_feedbackCsrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$_feedbackCsrfToken;
$_notifCount = 0;
$_notifItems = [];
$_sidebarSubjects = [];
if(isset($pdo,$_SESSION['user_id'])){
  $sidebarSubjectQuery=$pdo->prepare('SELECT id,subject_name,color FROM subjects WHERE user_id=? ORDER BY created_at DESC,id DESC LIMIT 5');
  $sidebarSubjectQuery->execute([$_SESSION['user_id']]);
  $_sidebarSubjects=$sidebarSubjectQuery->fetchAll();
  $nc=$pdo->prepare("
    SELECT COUNT(DISTINCT rs.lesson_id)
    FROM review_schedule rs
    WHERE rs.user_id=? AND rs.next_review_date<=CURDATE()
      AND NOT EXISTS (
        SELECT 1 FROM quiz_results qr
        WHERE qr.user_id=rs.user_id AND qr.lesson_id=rs.lesson_id
          AND qr.taken_at>=rs.next_review_date
      )
  ");
  $nc->execute([$_SESSION['user_id']]);
  $_notifCount=(int)$nc->fetchColumn();
  // Respect the "Review reminders" setting from the Profile page.
  $np=$pdo->prepare("SELECT notif_reviews FROM users WHERE id=?");
  $np->execute([$_SESSION['user_id']]);
  $_pref=$np->fetchColumn();
  if($_pref!==false&&!(int)$_pref){
    $_notifCount=0;
  }elseif($_notifCount>0){
    $notifications=$pdo->prepare("
      SELECT l.id AS lesson_id,l.title,s.subject_name,MIN(rs.next_review_date) AS due_date
      FROM review_schedule rs
      JOIN lessons l ON l.id=rs.lesson_id
      JOIN subjects s ON s.id=l.subject_id
      WHERE rs.user_id=? AND rs.next_review_date<=CURDATE()
        AND NOT EXISTS (
          SELECT 1 FROM quiz_results qr
          WHERE qr.user_id=rs.user_id AND qr.lesson_id=rs.lesson_id
            AND qr.taken_at>=rs.next_review_date
        )
      GROUP BY l.id,l.title,s.subject_name
      ORDER BY due_date ASC,l.title ASC LIMIT 8
    ");
    $notifications->execute([$_SESSION['user_id']]);
    $_notifItems=$notifications->fetchAll();
  }
}
?>
<div class="app-layout<?= $_isSubjectsPage ? ' subjects-page-layout' : '' ?>">
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="brand-logo" role="img" aria-label="StudiMate">
      <img class="brand-logo-light" src="<?= htmlspecialchars(($base ?? '') . 'assets/images/studimate-logo-horizontal-light.png') ?>" alt="">
      <img class="brand-logo-dark" src="<?= htmlspecialchars(($base ?? '') . 'assets/images/studimate-logo-horizontal-dark.png') ?>" alt="">
    </div>
    <button type="button" class="sidebar-back-button" id="sidebarBackButton" aria-label="Back to page" title="Back">
      <i class="fas fa-arrow-left" aria-hidden="true"></i>
    </button>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-item">
      <a href="<?=$base??''?>student/dashboard.php" class="<?=isActive('dashboard.php')?>">
        <i class="fas fa-th-large"></i> Dashboard
        <?php if(isActive('dashboard.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>student/subjects.php" class="<?=isActive(['subjects.php','lessons.php','study.php'])?>">
        <i class="fas fa-book-open"></i> Subjects
        <?php if(isActive(['subjects.php','lessons.php','study.php'])==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>student/ai_tools.php" class="<?=isActive('ai_tools.php')?>">
        <i class="fas fa-magic"></i> AI Tools
        <?php if(isActive('ai_tools.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>student/schedule.php" class="<?=isActive('schedule.php')?>">
        <i class="fas fa-calendar-alt"></i> Schedule
        <?php if(isActive('schedule.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>student/progress.php" class="<?=isActive(['progress.php','recommendations.php'])?>">
        <i class="fas fa-chart-bar"></i> Analytics
        <?php if(isActive(['progress.php','recommendations.php'])==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <div class="nav-item">
      <a href="<?=$base??''?>student/profile.php" class="<?=isActive('profile.php')?>">
        <i class="fas fa-user"></i> Profile
        <?php if(isActive('profile.php')==='active'):?><span class="nav-dot"></span><?php endif;?>
      </a>
    </div>
    <section class="sidebar-subjects" aria-labelledby="sidebarCoursesTitle">
      <div class="sidebar-subjects-heading">
        <span id="sidebarCoursesTitle">My subjects</span>
        <a class="sidebar-subjects-add" href="<?=$base??''?>student/subjects.php?add=1" aria-label="Add subject" title="Add subject">
          <i class="fas fa-plus" aria-hidden="true"></i>
        </a>
      </div>
      <div class="sidebar-subject-list">
        <?php if($_sidebarSubjects):?>
          <?php foreach($_sidebarSubjects as $_sidebarSubject):
            $_sidebarSubjectColor=preg_match('/^#[0-9A-Fa-f]{6}$/',(string)$_sidebarSubject['color'])?(string)$_sidebarSubject['color']:'#7054EB';?>
          <a class="sidebar-subject-item" href="<?=$base??''?>student/lessons.php?subject_id=<?=(int)$_sidebarSubject['id']?>" title="<?=htmlspecialchars($_sidebarSubject['subject_name'],ENT_QUOTES)?>">
            <span class="sidebar-subject-dot" style="--sidebar-subject-color:<?=$_sidebarSubjectColor?>" aria-hidden="true"></span>
            <span><?=htmlspecialchars($_sidebarSubject['subject_name'])?></span>
          </a>
          <?php endforeach;?>
        <?php else:?>
          <a class="sidebar-subject-empty" href="<?=$base??''?>student/subjects.php?add=1">
            <i class="fas fa-plus" aria-hidden="true"></i> Add your first subject
          </a>
        <?php endif;?>
      </div>
    </section>
  </nav>

  <div class="sidebar-utility-links" aria-label="More options">
    <a href="<?=$base??''?>student/settings.php" class="<?=isActive('settings.php')?>"<?=isActive('settings.php')==='active'?' aria-current="page"':''?>>
      <i class="fas fa-cog" aria-hidden="true"></i> Settings
    </a>
    <button type="button" data-feedback-open aria-haspopup="dialog" aria-controls="feedbackFormDialog">
      <i class="far fa-comment-alt" aria-hidden="true"></i> Feedback
    </button>
  </div>

  <div class="sidebar-user">
    <div class="s-avatar"><?=htmlspecialchars($_initial)?></div>
    <div class="s-user-info">
      <p><?=htmlspecialchars($_SESSION['user_name']??'')?></p>
      <span><?=htmlspecialchars($_SESSION['user_email']??'')?></span>
    </div>
  </div>
  <div class="sidebar-logout">
    <a href="<?=$base??''?>auth/logout.php" data-logout-confirm><i class="fas fa-sign-out-alt"></i> Log out</a>
  </div>
</aside>

<nav class="mobile-bottom-nav" aria-label="Primary navigation">
  <a href="<?=$base??''?>student/dashboard.php" class="<?=isActive('dashboard.php')?>" aria-label="Dashboard" title="Dashboard"<?=isActive('dashboard.php')==='active'?' aria-current="page"':''?>>
    <i class="fas fa-th-large" aria-hidden="true"></i>
  </a>
  <a href="<?=$base??''?>student/subjects.php" class="<?=isActive(['subjects.php','lessons.php','study.php'])?>" aria-label="Subjects" title="Subjects"<?=isActive(['subjects.php','lessons.php','study.php'])==='active'?' aria-current="page"':''?>>
    <i class="fas fa-book-open" aria-hidden="true"></i>
  </a>
  <a href="<?=$base??''?>student/ai_tools.php" class="<?=isActive('ai_tools.php')?>" aria-label="AI Tools" title="AI Tools"<?=isActive('ai_tools.php')==='active'?' aria-current="page"':''?>>
    <i class="fas fa-magic" aria-hidden="true"></i>
  </a>
  <a href="<?=$base??''?>student/schedule.php" class="<?=isActive('schedule.php')?>" aria-label="Schedule" title="Schedule"<?=isActive('schedule.php')==='active'?' aria-current="page"':''?>>
    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
  </a>
  <a href="<?=$base??''?>student/progress.php" class="<?=isActive(['progress.php','recommendations.php'])?>" aria-label="Analytics" title="Analytics"<?=isActive(['progress.php','recommendations.php'])==='active'?' aria-current="page"':''?>>
    <i class="fas fa-chart-bar" aria-hidden="true"></i>
  </a>
</nav>

<?php include __DIR__ . '/feedback_modal.php';?>

<button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Close navigation menu" tabindex="-1"></button>

<div class="main-content">
<div class="topbar">
<div class="flex items-center gap-2">
  <button type="button" class="hamburger" id="sidebarToggle" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false">
    <i class="fas fa-bars" aria-hidden="true"></i>
  </button>
  <div class="topbar-heading">
  <?php if($_isSubjectsPage):?>
  <span class="topbar-title">Subjects</span>
  <?php else:?>
  <span class="topbar-title"><?=$topbarTitle??'Dashboard'?></span>
  <?php endif;?>
  <?php if(!empty($topbarDescription)):?>
  <span class="topbar-description"><?=htmlspecialchars($topbarDescription,ENT_QUOTES,'UTF-8')?></span>
  <?php endif;?>
  </div>
  </div>
  <div class="topbar-right">
    <button type="button" class="topbar-icon-btn topbar-theme-toggle theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
      <span data-theme-icon aria-hidden="true">☾</span>
    </button>
    <div class="notification-menu" data-notification-menu>
      <button type="button" class="topbar-icon-btn" data-notification-toggle aria-label="Notifications" aria-expanded="false" aria-controls="notificationsPanel">
        <i class="fas fa-bell" aria-hidden="true"></i>
        <?php if($_notifCount>0):?><span class="notif-badge"><?=$_notifCount>99?'99+':$_notifCount?></span><?php endif;?>
      </button>
      <section class="notification-panel" id="notificationsPanel" data-notification-panel aria-labelledby="notificationsTitle" hidden>
        <div class="notification-panel-header">
          <h2 id="notificationsTitle">Notifications</h2>
          <a href="<?=$base??''?>student/schedule.php">See all</a>
        </div>
        <div class="notification-panel-section">
          <span>Due reviews</span>
          <?php if($_notifCount>0):?><span class="notification-panel-count"><?=$_notifCount?></span><?php endif;?>
        </div>
        <div class="notification-list">
          <?php if($_notifItems):?>
          <?php foreach($_notifItems as $_notification):
            $_overdue=strtotime($_notification['due_date'])<strtotime('today');?>
          <a class="notification-item" href="<?=$base??''?>student/study.php?lesson_id=<?=(int)$_notification['lesson_id']?>&amp;tab=explanation">
            <span class="notification-item-icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
            <span class="notification-item-copy">
              <strong><?=htmlspecialchars($_notification['title'])?></strong>
              <span><?=htmlspecialchars($_notification['subject_name'])?></span>
              <small><?=$_overdue?'Overdue':'Due today'?> · <?=htmlspecialchars(date('M j',strtotime($_notification['due_date'])))?></small>
            </span>
            <i class="fas fa-chevron-right notification-item-arrow" aria-hidden="true"></i>
          </a>
          <?php endforeach;?>
          <?php else:?>
          <div class="notification-empty">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <span>You're all caught up.</span>
          </div>
          <?php endif;?>
        </div>
        <a class="notification-panel-footer" href="<?=$base??''?>student/schedule.php">Open review schedule</a>
      </section>
    </div>
    <a href="<?=$base??''?>student/profile.php" class="topbar-avatar" title="Profile">
      <?=htmlspecialchars($_initial)?>
    </a>
  </div>
</div>
