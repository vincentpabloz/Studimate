<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header('Location: ../index.php');exit;}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/course_helpers.php';
require_once __DIR__ . '/../includes/page_layout.php';
$uid=$_SESSION['user_id'];

$profileQuery=$pdo->prepare('SELECT nickname, age, university, major, profile_completed FROM users WHERE id=?');
$profileQuery->execute([(int)$uid]);
$profileSetup=$profileQuery->fetch();
$profileSetupRequired=$profileSetup&&(int)$profileSetup['profile_completed']===0;
$profileSetupError='';
$storedMajor=(string)($profileSetup['major']??'');
$profileSetupInput=array_map(
  static function($value){return is_scalar($value)?(string)$value:'';},
  [
    'nickname'=>$_POST['nickname']??($profileSetup['nickname']??''),
    'age'=>$_POST['age']??($profileSetup['age']??''),
    'school'=>$_POST['school']??($profileSetup['university']??''),
    'major'=>$_POST['major']??$storedMajor,
  ]
);
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='complete_profile_setup'&&$profileSetupRequired){
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){
    $profileSetupError='Your session expired. Reload the page and try again.';
  }elseif(mb_strlen(trim((string)$profileSetupInput['nickname']))<2||mb_strlen(trim((string)$profileSetupInput['nickname']))>50){
    $profileSetupError='Nickname must be between 2 and 50 characters.';
  }elseif(!preg_match('/^\d+$/',trim((string)$profileSetupInput['age']))||(int)$profileSetupInput['age']<5||(int)$profileSetupInput['age']>120){
    $profileSetupError='Enter an age between 5 and 120.';
  }elseif(trim((string)$profileSetupInput['school'])===''||mb_strlen(trim((string)$profileSetupInput['school']))>150){
    $profileSetupError='Enter your school (150 characters or fewer).';
  }elseif(mb_strlen(trim((string)$profileSetupInput['major']))>150){
    $profileSetupError='Major or program must be 150 characters or fewer.';
  }else{
    $nickname=trim((string)$profileSetupInput['nickname']);
    $major=trim((string)$profileSetupInput['major']);
    $saveProfile=$pdo->prepare('UPDATE users SET nickname=?, age=?, university=?, major=?, profile_completed=1 WHERE id=?');
    $saveProfile->execute([
      $nickname,
      (int)$profileSetupInput['age'],
      trim((string)$profileSetupInput['school']),
      $major,
      (int)$uid,
    ]);
    $_SESSION['user_name']=$nickname;
    header('Location: dashboard.php');
    exit;
  }
}

// Stats
$avgQ=$pdo->prepare("SELECT COALESCE(ROUND(AVG((qr.score/qr.total)*100)),0) FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND qr.total>0 AND s.archived_at IS NULL AND l.archived_at IS NULL");
$avgQ->execute([$uid]);$avg=$avgQ->fetchColumn();

$dueCount=$pdo->prepare("
  SELECT COUNT(DISTINCT rs.lesson_id)
  FROM review_schedule rs
  JOIN lessons l ON l.id=rs.lesson_id AND l.archived_at IS NULL
  JOIN subjects s ON s.id=l.subject_id AND s.archived_at IS NULL
  WHERE rs.user_id=? AND rs.next_review_date<=CURDATE()
    AND NOT EXISTS (
      SELECT 1 FROM quiz_results qr
      WHERE qr.user_id=rs.user_id AND qr.lesson_id=rs.lesson_id
        AND qr.taken_at>=rs.next_review_date
    )
");
$dueCount->execute([$uid]);$due=$dueCount->fetchColumn();

// Streak (consecutive days the signed-in user opened StudiMate)
$streak=$pdo->prepare('SELECT activity_date FROM user_activity_days WHERE user_id=? ORDER BY activity_date DESC');
$streak->execute([$uid]);
$streakDays=0;
$expectedActivityDate=date('Y-m-d');
foreach($streak->fetchAll(PDO::FETCH_COLUMN) as $activityDate){
  if($activityDate!==$expectedActivityDate)break;
  $streakDays++;
  $expectedActivityDate=date('Y-m-d',strtotime($expectedActivityDate.' -1 day'));
}

// Subjects with lesson count and avg score
$subjects=$pdo->prepare("
  SELECT s.*,COUNT(DISTINCT l.id) as lesson_count,
    COALESCE(ROUND(AVG((qr.score/qr.total)*100)),0) as avg_pct,
    MAX(qr.taken_at) as last_activity
  FROM subjects s
  LEFT JOIN lessons l ON l.subject_id=s.id AND l.archived_at IS NULL
  LEFT JOIN quiz_results qr ON qr.lesson_id=l.id AND qr.user_id=?
  WHERE s.user_id=? AND s.archived_at IS NULL
  GROUP BY s.id ORDER BY s.created_at DESC LIMIT 6
");
$subjects->execute([$uid,$uid]);$subjectList=$subjects->fetchAll();

// Upcoming reviews, grouped by subject (e.g. "ETHICS - 2 topics"); the earliest due date decides the badge.
$upcoming=$pdo->prepare("
  SELECT s.id AS subject_id,s.subject_name,s.color,COUNT(DISTINCT rs.lesson_id) AS topic_count,MIN(rs.next_review_date) AS next_review_date
  FROM review_schedule rs
  JOIN lessons l ON rs.lesson_id=l.id
  JOIN subjects s ON l.subject_id=s.id
  WHERE rs.user_id=? AND l.archived_at IS NULL AND s.archived_at IS NULL
    AND NOT EXISTS (
      SELECT 1 FROM quiz_results qr
      WHERE qr.user_id=rs.user_id AND qr.lesson_id=rs.lesson_id
        AND qr.taken_at>=rs.next_review_date
    )
  GROUP BY s.id,s.subject_name,s.color
  ORDER BY next_review_date ASC,s.subject_name ASC LIMIT 5
");
$upcoming->execute([$uid]);$reviews=$upcoming->fetchAll();
$upcomingTopics=array_sum(array_map('intval',array_column($reviews,'topic_count')));

// Low-scoring lessons recommended for focused review.
$recommendationQuery=$pdo->prepare("
  SELECT r.lesson_id,r.reason,r.priority,l.title,s.subject_name
  FROM recommendations r
  JOIN lessons l ON l.id=r.lesson_id
  JOIN subjects s ON s.id=l.subject_id
  WHERE r.user_id=? AND s.user_id=? AND l.archived_at IS NULL AND s.archived_at IS NULL
  ORDER BY r.priority DESC,r.created_at DESC
  LIMIT 3
");
$recommendationQuery->execute([$uid,$uid]);$recommendationList=$recommendationQuery->fetchAll();

// Reminders (respect the user's notification settings)
$prefQ=$pdo->prepare("SELECT notif_reviews FROM users WHERE id=?");
$prefQ->execute([$uid]);
$prefs=$prefQ->fetch()?:['notif_reviews'=>1];
$dueList=[];
if($due>0&&!empty($prefs['notif_reviews'])){
  $dl=$pdo->prepare("
    SELECT l.id AS lesson_id,l.title,s.subject_name,MIN(rs.next_review_date) AS next_review_date
    FROM review_schedule rs
    JOIN lessons l ON l.id=rs.lesson_id
    JOIN subjects s ON l.subject_id=s.id
    WHERE rs.user_id=? AND rs.next_review_date<=CURDATE() AND l.archived_at IS NULL AND s.archived_at IS NULL
      AND NOT EXISTS (
        SELECT 1 FROM quiz_results qr
        WHERE qr.user_id=rs.user_id AND qr.lesson_id=rs.lesson_id
          AND qr.taken_at>=rs.next_review_date
      )
    GROUP BY l.id,l.title,s.subject_name
    ORDER BY next_review_date ASC LIMIT 3
  ");
  $dl->execute([$uid]);$dueList=$dl->fetchAll();
}
$hour=(int)date('G');
$greet=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
$firstName=explode(' ',$_SESSION['user_name'])[0];

$pageTitle='Dashboard | StudiMate';
$topbarTitle='Dashboard';
$topbarDescription='Your study plan, progress, and upcoming reviews at a glance.';
$base='../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <!-- REMINDERS -->
  <?php if($dueList):?>
  <div class="alert alert-warning mb-4" role="alert">
    <i class="fas fa-bell"></i>
    <div style="flex:1">
      <strong>You have <?=(int)$due?> review<?=$due>1?'s':''?> due.</strong>
      <ul style="margin:6px 0 0 16px;padding:0;font-weight:500">
        <?php foreach($dueList as $d):
          $overdue=strtotime($d['next_review_date'])<strtotime('today');?>
        <li>
          <a href="study.php?lesson_id=<?=(int)$d['lesson_id']?>&tab=explanation" style="color:inherit;text-decoration:underline"><?=htmlspecialchars($d['title'])?></a>
          &middot; <?=htmlspecialchars($d['subject_name'])?> &middot; <?=$overdue?'Overdue':'Due today'?>
        </li>
        <?php endforeach;?>
      </ul>
      <?php if($due>count($dueList)):?>
      <div style="margin-top:6px;font-weight:500">+ <?=(int)($due-count($dueList))?> more &middot; <a href="schedule.php" style="color:inherit;text-decoration:underline">View schedule</a></div>
      <?php endif;?>
    </div>
  </div>
  <?php endif;?>
<?php $dashboardAlerts=ob_get_clean();ob_start();?>
  <!-- HERO BANNER -->
  <div class="hero-banner mb-6">
    <div class="hero-date"><?=date('l, F j, Y')?></div>
    <div class="hero-greeting"><?=$greet?>, <?=htmlspecialchars($firstName)?></div>
    <div class="hero-sub">
      <?php if($due>0):?><?=$due?> review<?=$due>1?'s':''?> due today &middot; <?php endif;?>
      <?=$upcomingTopics?> upcoming scheduled
    </div>
    <?php if($profileSetupRequired):?>
    <button type="button" class="profile-setup-trigger" data-profile-setup-open>
      <i class="fas fa-user-circle" aria-hidden="true"></i>
      <span><strong>Complete your profile</strong><small>Add your nickname, age, school, and major/program</small></span>
      <i class="fas fa-arrow-right profile-setup-trigger-arrow" aria-hidden="true"></i>
    </button>
    <dialog class="profile-setup-dialog" id="profileSetupDialog" aria-labelledby="profileSetupTitle" data-open-on-load="true">
      <div class="modal-header">
        <div>
          <h3 id="profileSetupTitle">Set up your profile</h3>
          <p class="profile-setup-dialog-subtitle">A few details before you get started.</p>
        </div>
        <button type="button" class="modal-close" data-profile-setup-close aria-label="Close profile setup">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="complete_profile_setup">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
        <div class="modal-body">
          <?php if($profileSetupError):?>
          <div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($profileSetupError)?></div>
          <?php endif;?>
          <div class="form-group">
            <label for="profileSetupNickname">Nickname</label>
            <input id="profileSetupNickname" type="text" name="nickname" class="form-control" value="<?=htmlspecialchars((string)$profileSetupInput['nickname'])?>" maxlength="50" autocomplete="nickname" required>
          </div>
          <div class="form-group">
            <label for="profileSetupAge">Age</label>
            <input id="profileSetupAge" type="number" name="age" class="form-control" value="<?=htmlspecialchars((string)$profileSetupInput['age'])?>" min="5" max="120" required>
          </div>
          <div class="form-group">
            <label for="profileSetupSchool">School</label>
            <input id="profileSetupSchool" type="text" name="school" class="form-control" value="<?=htmlspecialchars((string)$profileSetupInput['school'])?>" maxlength="150" autocomplete="organization" required>
          </div>
          <div class="form-group">
            <label for="profileSetupMajor">Major / program</label>
            <div class="autocomplete-field" data-autocomplete>
              <input id="profileSetupMajor" type="text" name="major" class="form-control" data-autocomplete-input
                     role="combobox" aria-autocomplete="list" aria-expanded="false"
                     aria-controls="setupMajorProgramSuggestions" aria-haspopup="listbox"
                     autocomplete="off" value="<?=htmlspecialchars((string)$profileSetupInput['major'],ENT_QUOTES,'UTF-8')?>"
                     maxlength="150" placeholder="Enter your major or program">
              <button type="button" class="autocomplete-toggle" data-autocomplete-toggle
                      aria-label="Show major and program suggestions" aria-expanded="false">
                <i class="fas fa-chevron-down" aria-hidden="true"></i>
              </button>
              <div class="autocomplete-options" id="setupMajorProgramSuggestions" role="listbox" hidden>
              <?php foreach(studimateMajorProgramSuggestions() as $program):?>
              <button type="button" class="autocomplete-option" role="option" aria-selected="false" data-autocomplete-option><?=htmlspecialchars($program,ENT_QUOTES,'UTF-8')?></button>
              <?php endforeach;?>
                <div class="autocomplete-empty" data-autocomplete-empty hidden>No matching suggestions</div>
              </div>
            </div>
            <small class="text-sm text-muted">Choose a suggestion or type another major or program.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary btn-pill">Save Profile</button>
        </div>
      </form>
    </dialog>
    <?php endif;?>
    <a href="schedule.php" class="hero-btn">View schedule <i class="fas fa-arrow-right"></i></a>
  </div>
<?php $dashboardBanner=ob_get_clean();ob_start();?>
  <!-- MINI STATS -->
  <div class="mini-stats mb-6">
    <div class="mini-stat">
      <div class="mini-stat-icon mini-stat-icon--quiz"><i class="fas fa-trophy" aria-hidden="true"></i></div>
      <div class="mini-stat-val"><?=$avg?>%</div>
      <div class="mini-stat-label">Quiz Avg</div>
    </div>
    <div class="mini-stat">
      <div class="mini-stat-icon mini-stat-icon--streak"><i class="fas fa-fire" aria-hidden="true"></i></div>
      <div class="mini-stat-val"><?=$streakDays?>d</div>
      <div class="mini-stat-label">Streak</div>
    </div>
    <div class="mini-stat">
      <div class="mini-stat-icon mini-stat-icon--due"><i class="fas fa-star" aria-hidden="true"></i></div>
      <div class="mini-stat-val"><?=$due?></div>
      <div class="mini-stat-label">Due</div>
    </div>
  </div>
<?php $dashboardSummary=ob_get_clean();ob_start();?>
  <!-- SUBJECTS -->
  <div class="section-header mb-4">
    <span class="section-title">My Subjects</span>
    <a href="subjects.php" class="section-link">All <i class="fas fa-chevron-right"></i></a>
  </div>

  <?php if(empty($subjectList)):?>
  <div class="card mb-6">
    <div class="card-body">
      <div class="empty-state">
        <i class="fas fa-book-open"></i>
        <h4>No subjects yet</h4>
        <p>Add your first subject to start studying.</p>
        <a href="subjects.php" class="btn btn-primary btn-pill mt-4" style="width:auto;padding:10px 24px">
          <i class="fas fa-plus"></i> Add Subject
        </a>
      </div>
    </div>
  </div>
  <?php else:?>
  <div class="dashboard-subjects-scroll">
  <div class="subjects-grid dashboard-subjects-grid mb-6" role="region" aria-label="My subjects">
    <?php
    foreach($subjectList as $i=>$s):
      $pct=(int)$s['avg_pct'];
      $subjectName=$s['subject_name']==='PHOTHOSYSNTEHIS'?'Photosynthesis':(string)$s['subject_name'];
      $icon=studimateTitleIconClass($subjectName);
      $timeAgo='';
      if($s['last_activity']){
        $diff=time()-strtotime($s['last_activity']);
        $timeAgo=$diff<3600?'Just now':($diff<86400?round($diff/3600).'h ago':($diff<172800?'Yesterday':date('M d',strtotime($s['last_activity']))));
      }
    ?>
    <a href="lessons.php?subject_id=<?=$s['id']?>" class="subject-card" style="--subject-color:<?=htmlspecialchars($s['color'],ENT_QUOTES)?>">
      <div class="subject-card-body">
        <div class="subject-card-row">
          <div class="subject-card-icon" aria-hidden="true"><i class="fas <?=$icon?>"></i></div>
          <div class="dashboard-subject-main">
            <div class="subject-card-code"><?=htmlspecialchars($s['subject_code']??'')?></div>
            <div class="subject-card-name"><?=htmlspecialchars($subjectName)?></div>
          </div>
        </div>
        <div class="subject-card-topics">
          <span class="subject-lesson-badge"><?=$s['lesson_count']?> lesson<?=$s['lesson_count']!=1?'s':''?></span>
          <span class="subject-study-meta"><?=$timeAgo?'Studied '.htmlspecialchars($timeAgo):'Not started'?></span>
        </div>
        <div class="dashboard-subject-progress" role="progressbar"
             aria-label="<?=htmlspecialchars($s['subject_name'],ENT_QUOTES,'UTF-8')?> progress"
             aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?=$pct?>"
             style="--progress:<?=$pct?>%">
          <span><?=$pct?>%</span>
        </div>
      </div>
    </a>
    <?php endforeach;?>
  </div>
  </div>
  <?php endif;?>
<?php $dashboardSubjects=ob_get_clean();ob_start();?>
  <!-- UPCOMING REVIEWS -->
  <div class="section-header mb-4">
    <span class="section-title">Upcoming Reviews</span>
    <a href="schedule.php" class="section-link">View all <i class="fas fa-chevron-right"></i></a>
  </div>

  <?php if(empty($reviews)):?>
  <div class="card">
    <div class="card-body">
      <div class="empty-state">
        <i class="fas fa-calendar-check"></i>
        <h4>No reviews scheduled</h4>
        <p>Take a quiz to get your spaced repetition schedule.</p>
      </div>
    </div>
  </div>
  <?php else:?>
  <div class="dashboard-review-list">
  <?php foreach($reviews as $r):
    $date=new DateTime($r['next_review_date']);
    $today=new DateTime('today');
    $diff=(int)$today->diff($date)->format('%r%a');
    if($diff<0){$cls='rb-overdue';$lbl='Overdue';}
    elseif($diff===0){$cls='rb-today';$lbl='Today';}
    elseif($diff===1){$cls='rb-tomorrow';$lbl='Tomorrow';}
    else{$cls='rb-upcoming';$lbl=$date->format('M j');}
  ?>
  <a class="review-item" href="lessons.php?subject_id=<?=(int)$r['subject_id']?>" style="text-decoration:none;color:inherit">
    <div class="review-item-icon review-item-icon--calendar" aria-hidden="true"><i class="fas fa-calendar"></i></div>
    <div class="review-item-info">
      <div class="review-item-title"><?=htmlspecialchars($r['subject_name'])?></div>
      <div class="review-item-sub"><?=(int)$r['topic_count']?> topic<?=(int)$r['topic_count']!==1?'s':''?> to review</div>
    </div>
    <span class="review-badge <?=$cls?>"><?=$lbl?></span>
  </a>
  <?php endforeach;?>
  </div>
  <?php endif;?>
<?php $dashboardUpcoming=ob_get_clean();ob_start();?>
  <!-- RECOMMENDATIONS -->
  <div class="section-header mb-4">
    <span class="section-title">Recommendations</span>
    <a href="recommendations.php" class="section-link">View all <i class="fas fa-chevron-right"></i></a>
  </div>
  <?php if(empty($recommendationList)):?>
  <div class="card mb-4">
    <div class="card-body">
      <p class="text-sm text-muted">No recommendations right now. Take a quiz to get focused study suggestions.</p>
    </div>
  </div>
  <?php else:?>
  <div class="dashboard-review-list">
  <?php foreach($recommendationList as $recommendation):?>
  <?php
    $recommendationReason=htmlspecialchars($recommendation['reason']??'Needs review',ENT_QUOTES,'UTF-8');
    $recommendationReason=preg_replace(
      '/(needs review|below target|urgent review needed)/i',
      '<strong class="recommendation-emphasis">$1</strong>',
      $recommendationReason
    );
  ?>
  <a class="review-item recommendation-item" href="study.php?lesson_id=<?=(int)$recommendation['lesson_id']?>&amp;tab=explanation" style="text-decoration:none;color:inherit">
    <div class="review-item-icon review-item-icon--recommendation" aria-hidden="true"><i class="fas fa-lightbulb"></i></div>
    <div class="review-item-info">
      <div class="review-item-title"><?=htmlspecialchars($recommendation['title'])?></div>
      <div class="review-item-sub"><?=htmlspecialchars($recommendation['subject_name'])?> · <?=$recommendationReason?></div>
    </div>
    <span class="recommendation-action">Review</span>
  </a>
  <?php endforeach;?>
    </div>
  <?php endif;?>
<?php
$dashboardRecommendations=ob_get_clean();
$dashboardContent=$dashboardAlerts.$dashboardSummary
  .'<div class="dashboard-content-grid">'
    .'<section class="dashboard-subjects-section" aria-label="Your subjects">'.$dashboardSubjects.'</section>'
    .'<aside class="dashboard-side-panels" aria-label="Reviews and study recommendations">'
      .'<div class="dashboard-side-panel dashboard-upcoming-panel">'.$dashboardUpcoming.'</div>'
      .'<div class="dashboard-side-panel dashboard-recommendations-panel">'.$dashboardRecommendations.'</div>'
    .'</aside>'
  .'</div>';
renderModulePageLayout([
  'banner'=>$dashboardBanner,
  'content'=>$dashboardContent,
],'dashboard-page');
?>

<script src="https://unpkg.com/lucide@1.56.0"></script>
<?php
$extraJs='lucide.createIcons();(function(){var wrap=document.querySelector(".dashboard-subjects-scroll");var scroller=wrap&&wrap.querySelector(".dashboard-subjects-grid");if(!wrap||!scroller)return;var update=function(){var overflow=scroller.scrollWidth>scroller.clientWidth+2;var atEnd=scroller.scrollLeft+scroller.clientWidth>=scroller.scrollWidth-2;wrap.classList.toggle("is-scrollable",overflow);wrap.classList.toggle("at-end",!overflow||atEnd);};scroller.addEventListener("scroll",update,{passive:true});window.addEventListener("resize",update);requestAnimationFrame(update);})();';
if($dueList&&empty($_SESSION['due_toast_shown'])){
  $_SESSION['due_toast_shown']=true;
  $toastMsg='You have '.$due.' review'.($due>1?'s':'').' due.';
  $extraJs.="showToast(".json_encode($toastMsg,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT).",'warning');";
}
include __DIR__ . '/../includes/footer.php';?>
