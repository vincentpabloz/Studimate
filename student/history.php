<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header('Location: ../index.php');exit;}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/page_layout.php';
require_once __DIR__ . '/../includes/user_activity_helpers.php';

$uid=(int)$_SESSION['user_id'];
$base='../';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$activeTab=($_GET['tab']??'actions')==='archive'?'archive':'actions';
$pageInput=filter_var($_GET['page']??1,FILTER_VALIDATE_INT);
$activityPage=max(1,$pageInput===false?1:(int)$pageInput);
$activityPageSize=50;
$pageError='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){
    $pageError='Your session expired. Reload the page and try again.';
  }else{
    $action=(string)($_POST['action']??'');
    $entityId=filter_var($_POST['entity_id']??null,FILTER_VALIDATE_INT);
    if($entityId===false||$entityId===null||$entityId<1){
      $pageError='Choose a valid archived item.';
    }elseif($action==='restore_subject'){
      $subjectQuery=$pdo->prepare('SELECT subject_name FROM subjects WHERE id=? AND user_id=? AND archived_at IS NOT NULL');
      $subjectQuery->execute([$entityId,$uid]);
      $subjectName=$subjectQuery->fetchColumn();
      if($subjectName===false){
        $pageError='The archived subject could not be found.';
      }else{
        $pdo->beginTransaction();
        $restore=$pdo->prepare('UPDATE subjects SET archived_at=NULL WHERE id=? AND user_id=? AND archived_at IS NOT NULL');
        $restore->execute([$entityId,$uid]);
        $restoreLessons=$pdo->prepare('UPDATE lessons SET archived_at=NULL WHERE subject_id=?');
        $restoreLessons->execute([$entityId]);
        recordUserActivity($pdo,$uid,'restore','subject',(int)$entityId,'Restored subject and its lessons: '.$subjectName);
        $pdo->commit();
        header('Location: history.php?tab=archive&restored=subject');exit;
      }
    }elseif($action==='restore_lesson'){
      $lessonQuery=$pdo->prepare('
        SELECT l.title,s.subject_name
        FROM lessons l
        JOIN subjects s ON s.id=l.subject_id
        WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NOT NULL
      ');
      $lessonQuery->execute([$entityId,$uid]);
      $lesson=$lessonQuery->fetch();
      if(!$lesson){
        $pageError='The archived lesson could not be found.';
      }else{
        $restore=$pdo->prepare('
          UPDATE lessons l
          JOIN subjects s ON s.id=l.subject_id
          SET l.archived_at=NULL
          WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NOT NULL
        ');
        $restore->execute([$entityId,$uid]);
        if($restore->rowCount()!==1){
          $pageError='The archived lesson could not be restored.';
        }else{
          recordUserActivity($pdo,$uid,'restore','lesson',(int)$entityId,'Restored lesson: '.$lesson['title'].' ('.$lesson['subject_name'].')');
          header('Location: history.php?tab=archive&restored=lesson');exit;
        }
      }
    }else{
      $pageError='Unsupported archive action.';
    }
  }
}

$activityCountQuery=$pdo->prepare('SELECT COUNT(*) FROM user_activity_history WHERE user_id=?');
$activityCountQuery->execute([$uid]);
$activityCount=(int)$activityCountQuery->fetchColumn();
$activityPages=max(1,(int)ceil($activityCount/$activityPageSize));
$activityPage=min($activityPage,$activityPages);
$activityOffset=($activityPage-1)*$activityPageSize;
$activityQuery=$pdo->prepare("
  SELECT action,entity_type,summary,created_at
  FROM user_activity_history
  WHERE user_id=?
  ORDER BY created_at DESC,id DESC
  LIMIT {$activityPageSize} OFFSET {$activityOffset}
");
$activityQuery->execute([$uid]);
$activities=$activityQuery->fetchAll();

$archivedSubjectQuery=$pdo->prepare('
  SELECT id,subject_name,subject_code,color,archived_at
  FROM subjects
  WHERE user_id=? AND archived_at IS NOT NULL
  ORDER BY archived_at DESC,id DESC
');
$archivedSubjectQuery->execute([$uid]);
$archivedSubjects=$archivedSubjectQuery->fetchAll();
$archivedSubjectLessons=[];
$archivedSubjectLessonQuery=$pdo->prepare('
  SELECT l.subject_id,l.title
  FROM lessons l
  JOIN subjects s ON s.id=l.subject_id
  WHERE s.user_id=? AND s.archived_at IS NOT NULL AND l.archived_at IS NOT NULL
  ORDER BY l.title
');
$archivedSubjectLessonQuery->execute([$uid]);
foreach($archivedSubjectLessonQuery->fetchAll() as $lesson){
  $archivedSubjectLessons[(int)$lesson['subject_id']][]=$lesson['title'];
}
$archivedLessonQuery=$pdo->prepare('
  SELECT l.id,l.title,l.archived_at,s.subject_name,s.color
  FROM lessons l
  JOIN subjects s ON s.id=l.subject_id
  WHERE s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NOT NULL
  ORDER BY l.archived_at DESC,l.id DESC
');
$archivedLessonQuery->execute([$uid]);
$archivedLessons=$archivedLessonQuery->fetchAll();

$pageTitle='History | StudiMate';
$topbarTitle='History';
$topbarDescription='Review your activity and restore archived study materials.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
ob_start();
?>
  <div class="history-heading">
    <div>
      <span class="history-eyebrow">YOUR WORKSPACE</span>
      <h1>History</h1>
      <p>Review your actions or bring archived study materials back.</p>
    </div>
    <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
  </div>
<?php
$historyBanner=ob_get_clean();
ob_start();
?>
  <nav class="history-tabs" aria-label="History sections">
    <a href="history.php?tab=actions" <?=$activeTab==='actions'?'aria-current="page"':''?>>
      <i class="fas fa-list-check" aria-hidden="true"></i> Activity
    </a>
    <a href="history.php?tab=archive" <?=$activeTab==='archive'?'aria-current="page"':''?>>
      <i class="fas fa-box-archive" aria-hidden="true"></i> Archive
      <span><?=count($archivedSubjects)+count($archivedLessons)?></span>
    </a>
  </nav>
<?php
$historyTabs=ob_get_clean();
ob_start();
?>
  <?php if(isset($_GET['restored'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-check-circle" aria-hidden="true"></i>Item restored.</div>
  <?php endif;?>
  <?php if($pageError!==''):?>
  <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><?=htmlspecialchars($pageError,ENT_QUOTES,'UTF-8')?></div>
  <?php endif;?>

  <?php if($activeTab==='actions'):?>
    <?php if(!$activities):?>
    <div class="history-empty">
      <i class="fas fa-book-open" aria-hidden="true"></i>
      <h2>No activity yet</h2>
      <p>Subject, lesson, upload, and study actions will appear here.</p>
    </div>
    <?php else:?>
    <ol class="history-activity-list">
      <?php foreach($activities as $activity):
        $icon=match($activity['action']){
          'create'=>'fa-plus',
          'update'=>'fa-pen',
          'archive'=>'fa-box-archive',
          'restore'=>'fa-rotate-left',
          'delete'=>'fa-trash',
          'upload'=>'fa-file-arrow-up',
          'download'=>'fa-download',
          'quiz'=>'fa-circle-check',
          'generate'=>'fa-wand-magic-sparkles',
          'microlearning'=>'fa-bolt',
          'report'=>'fa-flag',
          'study'=>'fa-book-open',
          default=>'fa-book-open',
        };
      ?>
      <li class="history-activity">
        <span class="history-activity-icon"><i class="fas <?=$icon?>" aria-hidden="true"></i></span>
        <div class="history-activity-copy">
          <strong><?=htmlspecialchars($activity['summary'],ENT_QUOTES,'UTF-8')?></strong>
          <span><?=htmlspecialchars(ucfirst($activity['entity_type']),ENT_QUOTES,'UTF-8')?> · <?=htmlspecialchars(ucfirst($activity['action']),ENT_QUOTES,'UTF-8')?></span>
        </div>
        <time datetime="<?=htmlspecialchars(date(DATE_ATOM,strtotime($activity['created_at'])),ENT_QUOTES,'UTF-8')?>"><?=htmlspecialchars(date('M j, Y · g:i A',strtotime($activity['created_at'])),ENT_QUOTES,'UTF-8')?></time>
      </li>
      <?php endforeach;?>
    </ol>
    <?php if($activityPages>1):?>
    <nav class="history-pagination" aria-label="Activity pages">
      <?php if($activityPage>1):?><a href="history.php?tab=actions&amp;page=<?=$activityPage-1?>">Newer</a><?php endif;?>
      <span>Page <?=$activityPage?> of <?=$activityPages?></span>
      <?php if($activityPage<$activityPages):?><a href="history.php?tab=actions&amp;page=<?=$activityPage+1?>">Older</a><?php endif;?>
    </nav>
    <?php endif;?>
    <?php endif;?>
  <?php else:?>
    <?php if(!$archivedSubjects&&!$archivedLessons):?>
    <div class="history-empty">
      <i class="fas fa-box-open" aria-hidden="true"></i>
      <h2>Archive is empty</h2>
      <p>Archived subjects and lessons will be kept here until you restore them.</p>
    </div>
    <?php endif;?>

    <?php if($archivedSubjects):?>
    <section class="history-archive-section" aria-labelledby="archivedSubjectsTitle">
      <h2 id="archivedSubjectsTitle">Archived subjects</h2>
      <?php foreach($archivedSubjects as $subject):?>
      <article class="history-archive-card" style="--subject-color:<?=htmlspecialchars($subject['color']??'#64748B',ENT_QUOTES,'UTF-8')?>">
        <div class="history-archive-copy">
          <span class="history-archive-type"><i class="fas fa-book" aria-hidden="true"></i> SUBJECT</span>
          <h3><?=htmlspecialchars($subject['subject_name'],ENT_QUOTES,'UTF-8')?></h3>
          <p>Archived <?=htmlspecialchars(date('M j, Y',strtotime($subject['archived_at'])),ENT_QUOTES,'UTF-8')?> · <?=count($archivedSubjectLessons[(int)$subject['id']]??[])?> lessons</p>
          <?php if(!empty($archivedSubjectLessons[(int)$subject['id']])):?>
          <ul>
            <?php foreach($archivedSubjectLessons[(int)$subject['id']] as $lessonTitle):?>
            <li><?=htmlspecialchars($lessonTitle,ENT_QUOTES,'UTF-8')?></li>
            <?php endforeach;?>
          </ul>
          <?php endif;?>
        </div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
          <input type="hidden" name="action" value="restore_subject">
          <input type="hidden" name="entity_id" value="<?=(int)$subject['id']?>">
          <button class="btn btn-outline btn-sm history-restore-button" type="submit"><i class="fas fa-rotate-left" aria-hidden="true"></i> Restore</button>
        </form>
      </article>
      <?php endforeach;?>
    </section>
    <?php endif;?>

    <?php if($archivedLessons):?>
    <section class="history-archive-section" aria-labelledby="archivedLessonsTitle">
      <h2 id="archivedLessonsTitle">Archived lessons</h2>
      <?php foreach($archivedLessons as $lesson):?>
      <article class="history-archive-card" style="--subject-color:<?=htmlspecialchars($lesson['color']??'#64748B',ENT_QUOTES,'UTF-8')?>">
        <div class="history-archive-copy">
          <span class="history-archive-type"><i class="fas fa-file-lines" aria-hidden="true"></i> LESSON · <?=htmlspecialchars($lesson['subject_name'],ENT_QUOTES,'UTF-8')?></span>
          <h3><?=htmlspecialchars($lesson['title'],ENT_QUOTES,'UTF-8')?></h3>
          <p>Archived <?=htmlspecialchars(date('M j, Y',strtotime($lesson['archived_at'])),ENT_QUOTES,'UTF-8')?></p>
        </div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
          <input type="hidden" name="action" value="restore_lesson">
          <input type="hidden" name="entity_id" value="<?=(int)$lesson['id']?>">
          <button class="btn btn-outline btn-sm history-restore-button" type="submit"><i class="fas fa-rotate-left" aria-hidden="true"></i> Restore</button>
        </form>
      </article>
      <?php endforeach;?>
    </section>
    <?php endif;?>
  <?php endif;?>
<?php
$historyContent=ob_get_clean();
renderModulePageLayout([
  'banner'=>$historyBanner,
  'tabs'=>$historyTabs,
  'content'=>$historyContent,
],'history-page');
?>
