<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/content_helpers.php';
require __DIR__ . '/../includes/embedding_helpers.php';
require_once __DIR__ . '/../includes/lesson_generation_flow.php';
require_once __DIR__ . '/../includes/content_reuse_helpers.php';
require_once __DIR__ . '/../includes/page_layout.php';
require_once __DIR__ . '/../includes/course_helpers.php';
require_once __DIR__ . '/../includes/user_activity_helpers.php';
$uid=$_SESSION['user_id'];$base='../';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$redirectToGeneration=static function(int $lessonId,array $types):void{
  queueLessonGenerationRequest($lessonId,$types);
  header('Location: generating.php?lesson_id='.$lessonId.'&tab='.urlencode($types[0]));
  exit;
};

$sid=(int)($_GET['subject_id']??0);
if(!$sid){header("Location: subjects.php");exit;}

$subStmt=$pdo->prepare("SELECT * FROM subjects WHERE id=? AND user_id=? AND archived_at IS NULL");
$subStmt->execute([$sid,$uid]);
$sub=$subStmt->fetch();
if(!$sub){header("Location: subjects.php");exit;}

// Add lesson
$err=$_SESSION['upload_error']??'';$success=$_SESSION['upload_success']??'';$reusedLesson=null;$similarLesson=null;
unset($_SESSION['upload_error'],$_SESSION['upload_success']);
$editLesson=null;
if(!empty($_GET['edit'])){
  $editQuery=$pdo->prepare('SELECT l.* FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND l.subject_id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
  $editQuery->execute([(int)$_GET['edit'],$sid,$uid]);
  $editLesson=$editQuery->fetch()?:null;
}
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){$err='Your session expired. Reload and try again.';}
  elseif(($_POST['action']??'')==='archive_lesson'){
    $lessonId=(int)($_POST['lesson_id']??0);
    $lessonQuery=$pdo->prepare('SELECT l.title FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND l.subject_id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
    $lessonQuery->execute([$lessonId,$sid,$uid]);
    $lessonTitle=$lessonQuery->fetchColumn();
    if($lessonTitle===false){
      $err='Lesson not found or already archived.';
    }else{
      $archive=$pdo->prepare('UPDATE lessons SET archived_at=NOW() WHERE id=? AND subject_id=? AND archived_at IS NULL');
      $archive->execute([$lessonId,$sid]);
      if($archive->rowCount()!==1){
        $err='The lesson could not be archived.';
      }else{
        recordUserActivity($pdo,$uid,'archive','lesson',$lessonId,'Archived lesson: '.$lessonTitle);
        header('Location: lessons.php?subject_id='.$sid.'&archived=1');exit;
      }
    }
  }
  elseif(($_POST['action']??'')==='delete_lesson'){
    $lessonQuery=$pdo->prepare('SELECT l.title FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND l.subject_id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
    $lessonQuery->execute([(int)($_POST['lesson_id']??0),$sid,$uid]);
    $lessonTitle=$lessonQuery->fetchColumn();
    $delete=$pdo->prepare('DELETE l FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND l.subject_id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
    $delete->execute([(int)($_POST['lesson_id']??0),$sid,$uid]);
    if($lessonTitle!==false&&$delete->rowCount()===1){
      recordUserActivity($pdo,$uid,'delete','lesson',(int)($_POST['lesson_id']??0),'Deleted lesson: '.$lessonTitle);
      header('Location: lessons.php?subject_id='.$sid.'&deleted=1');
      exit;
    }
    $err='The lesson could not be deleted.';
  }
  elseif(($_POST['action']??'')==='update_lesson'){
    $lessonId=(int)($_POST['lesson_id']??0);
    $currentQuery=$pdo->prepare('SELECT l.* FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND l.subject_id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
    $currentQuery->execute([$lessonId,$sid,$uid]);
    $current=$currentQuery->fetch();
    $title=trim($_POST['title']??'');
    $text=trim($_POST['raw_text']??'');
    if(!$current){$err='Lesson not found.';}
    elseif($title===''||$text===''){$err='Lesson title and content are required.';$editLesson=$current;}
    else{
      $hashes=lessonContentHashes($text);
      $duplicate=$pdo->prepare('SELECT id,title FROM lessons WHERE normalized_content_hash=? AND id<>? AND archived_at IS NULL AND subject_id IN (SELECT id FROM subjects WHERE user_id=? AND archived_at IS NULL) LIMIT 1');
      $duplicate->execute([$hashes['normalized_content_hash'],$lessonId,$uid]);
      $duplicateLesson=$duplicate->fetch();
      $titleCheck=$pdo->prepare('SELECT id FROM lessons WHERE subject_id=? AND title=? AND id<>? AND archived_at IS NULL');
      $titleCheck->execute([$sid,$title,$lessonId]);
      if($duplicateLesson){$err='This content already exists in another lesson: '.htmlspecialchars($duplicateLesson['title']).'. Reuse that lesson instead.';$editLesson=$current;}
      elseif($titleCheck->fetch()){$err='A lesson with that title already exists.';$editLesson=$current;}
      else{
        $contentChanged=!hash_equals((string)$current['content_hash'],$hashes['content_hash']);
        $titleChanged=$title!==(string)$current['title'];
        if($contentChanged||$titleChanged){
          $version=(int)$current['version']+1;
          $update=$pdo->prepare('UPDATE lessons SET title=?,raw_text=?,content_hash=?,normalized_content_hash=?,version=? WHERE id=?');
          $update->execute([$title,$text,$hashes['content_hash'],$hashes['normalized_content_hash'],$version,$lessonId]);
          recordUserActivity($pdo,$uid,'update','lesson',$lessonId,'Updated lesson: '.$title);
          if($contentChanged){
            saveLessonKnowledgeChunks($pdo,$uid,$lessonId,$version,$hashes['normalized_content']);
            $embedding=getOrCreateLessonEmbedding($pdo,$hashes['normalized_content'],$hashes['content_hash']);
            if($embedding)saveLessonEmbedding($pdo,$lessonId,$hashes['content_hash'],$embedding);
            contentReuseEnsureTopicGroup($pdo,$lessonId);
          }
          $_SESSION['upload_success']='Lesson updated to version '.$version.'. Earlier generated outputs are retained but will not be reused for this version.';
        }else{
          $_SESSION['upload_success']='No lesson changes to save.';
        }
        header('Location: lessons.php?subject_id='.$sid);
        exit;
      }
    }
  }
  elseif(isset($_POST['similar_action'])){
    $pending=$_SESSION['pending_lesson']??null;
  if(!$pending||(int)$pending['subject_id']!==$sid||!hash_equals((string)$pending['token'],(string)($_POST['pending_token']??''))){$err='The duplicate review expired. Submit the lesson again.';}
    elseif($_POST['similar_action']==='reuse'){
      $reusedLesson=$pending['similar'];
      $generationTypes=normalizeLessonGenerationTypes($pending['generate_types']??[]);
      if($generationTypes){
        unset($_SESSION['pending_lesson']);
        $redirectToGeneration((int)$reusedLesson['id'],$generationTypes);
      }
      $success='This content is similar to a lesson you already have. Reusing the existing lesson.';
      unset($_SESSION['pending_lesson']);
    }else{
      $titleCheck=$pdo->prepare('SELECT id FROM lessons WHERE subject_id=? AND title=? AND archived_at IS NULL');
      $titleCheck->execute([$sid,$pending['title']]);
      if($titleCheck->fetch()){$err='A lesson with that title already exists.';}
      else{
        $hashes=lessonContentHashes($pending['text']);
        $insert=$pdo->prepare('INSERT INTO lessons (subject_id,title,raw_text,content_hash,normalized_content_hash,version) VALUES (?,?,?,?,?,1)');
        $insert->execute([$sid,$pending['title'],$pending['text'],$hashes['content_hash'],$hashes['normalized_content_hash']]);
        $newLessonId=(int)$pdo->lastInsertId();
        recordUserActivity($pdo,$uid,'create','lesson',$newLessonId,'Added lesson: '.$pending['title'].' ('.$sub['subject_name'].')');
        saveLessonKnowledgeChunks($pdo,$uid,$newLessonId,1,$hashes['normalized_content']);
        $embedding=getOrCreateLessonEmbedding($pdo,$hashes['normalized_content'],$hashes['content_hash']);
        if($embedding)saveLessonEmbedding($pdo,$newLessonId,$hashes['content_hash'],$embedding);
        contentReuseEnsureTopicGroup($pdo,$newLessonId);
        $generationTypes=normalizeLessonGenerationTypes($pending['generate_types']??[]);
        if($generationTypes){
          unset($_SESSION['pending_lesson']);
          $redirectToGeneration($newLessonId,$generationTypes);
        }
        $success='Lesson saved separately as requested. No AI was called.';
        unset($_SESSION['pending_lesson']);
      }
    }
  }
  else{
    $title=trim($_POST['title']??'');
    $text=trim($_POST['raw_text']??'');
    $saveAndGenerate=($_POST['save_and_generate']??'')==='1';
    $generationTypes=normalizeLessonGenerationTypes($_POST['generate_types']??[]);
    if($saveAndGenerate&&!$generationTypes){$err='Choose at least one study output to generate.';}
    elseif(!$title){$err='Lesson title is required.';}
    elseif(!$text){$err='Lesson content is required.';}
    else{
      $hashes=lessonContentHashes($text);
      $duplicate=$pdo->prepare('SELECT l.id,l.title,s.subject_name FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL AND l.normalized_content_hash=? ORDER BY l.id LIMIT 1');
      $duplicate->execute([$uid,$hashes['normalized_content_hash']]);
      $reusedLesson=$duplicate->fetch()?:null;
      if($reusedLesson){
        if($saveAndGenerate)$redirectToGeneration((int)$reusedLesson['id'],$generationTypes);
        $success='This content is already stored. Reusing the existing lesson.';
      }
      else{
        $embedding=getOrCreateLessonEmbedding($pdo,$hashes['normalized_content'],$hashes['content_hash']);
        $similarLesson=$embedding?findSimilarLesson($pdo,$uid,$embedding,$hashes['normalized_content_hash']):null;
        if($similarLesson){
          $token=bin2hex(random_bytes(24));
          $_SESSION['pending_lesson']=['token'=>$token,'title'=>$title,'text'=>$text,'similar'=>$similarLesson,'subject_id'=>$sid,'generate_types'=>$saveAndGenerate?$generationTypes:[]];
        }else{
          $chk=$pdo->prepare('SELECT id FROM lessons WHERE subject_id=? AND title=? AND archived_at IS NULL');
          $chk->execute([$sid,$title]);
          if($chk->fetch()){$err='A lesson with that title already exists.';}
          else{
            $ins=$pdo->prepare('INSERT INTO lessons (subject_id,title,raw_text,content_hash,normalized_content_hash,version) VALUES (?,?,?,?,?,1)');
            $ins->execute([$sid,$title,$text,$hashes['content_hash'],$hashes['normalized_content_hash']]);
            $newLessonId=(int)$pdo->lastInsertId();
            recordUserActivity($pdo,$uid,'create','lesson',$newLessonId,'Added lesson: '.$title.' ('.$sub['subject_name'].')');
            saveLessonKnowledgeChunks($pdo,$uid,$newLessonId,1,$hashes['normalized_content']);
            if($embedding)saveLessonEmbedding($pdo,$newLessonId,$hashes['content_hash'],$embedding);
            contentReuseEnsureTopicGroup($pdo,$newLessonId);
            if($saveAndGenerate)$redirectToGeneration($newLessonId,$generationTypes);
            $success='Lesson saved. Choose a study output when you are ready; saving content does not call AI.';
          }
        }
      }
    }
  }
}
$pendingLesson=$_SESSION['pending_lesson']??null;
if($pendingLesson&&$pendingLesson['subject_id']===$sid)$similarLesson=$pendingLesson['similar'];

// Fetch each lesson's first and latest quiz scores to show progress over time.
$lessons=$pdo->prepare("
  SELECT l.*,
    (SELECT COUNT(*) FROM study_tools WHERE lesson_id=l.id) as tool_count,
    (SELECT ROUND(score*100/total) FROM quiz_results WHERE lesson_id=l.id AND user_id=? AND total>0 ORDER BY taken_at ASC,id ASC LIMIT 1) as first_score,
    (SELECT ROUND(score*100/total) FROM quiz_results WHERE lesson_id=l.id AND user_id=? AND total>0 ORDER BY taken_at DESC,id DESC LIMIT 1) as latest_score,
    (SELECT COUNT(*) FROM quiz_results WHERE lesson_id=l.id AND user_id=? AND total>0) as attempts
  FROM lessons l WHERE l.subject_id=? AND l.archived_at IS NULL ORDER BY l.uploaded_at DESC
");
$lessons->execute([$uid,$uid,$uid,$sid]);$lessonList=$lessons->fetchAll();

// Compute subject progress
$doneCount=count(array_filter($lessonList,fn($l)=>$l['attempts']>0));
$pct=count($lessonList)>0?round(($doneCount/count($lessonList))*100):0;
$improvedCount=count(array_filter($lessonList,fn($l)=>(int)$l['attempts']>1&&(int)$l['latest_score']>(int)$l['first_score']));
$openLessonModal=!empty($editLesson)||$err!==''||($_GET['add']??'')==='1';

$pageTitle=htmlspecialchars($sub['subject_name']).' | StudiMate';
$topbarTitle=htmlspecialchars($sub['subject_name']);
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <div class="subject-detail-toolbar">
    <a class="subject-detail-back" href="subjects.php" style="display:inline-flex;align-items:center;gap:6px;font-size:0.78rem;font-weight:600;color:var(--text-mid);margin-bottom:14px;text-decoration:none">
      <i class="fas fa-chevron-left"></i> Back
    </a>
    <details class="subject-card-menu subject-detail-menu">
      <summary class="subject-card-menu-toggle" aria-label="Actions for <?=htmlspecialchars($sub['subject_name'],ENT_QUOTES)?>" title="Subject actions">
        <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
      </summary>
      <div class="subject-card-menu-panel">
        <a class="subject-card-menu-item" href="subjects.php?edit_subject=<?=$sid?>" aria-label="Edit <?=htmlspecialchars($sub['subject_name'],ENT_QUOTES)?>">
          <i class="fas fa-pen" aria-hidden="true"></i><span>Edit</span>
        </a>
        <form method="POST" action="subjects.php" onsubmit="return confirm('Archive <?=htmlspecialchars(addslashes($sub['subject_name']))?> and all its lessons? You can restore them from History.');">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
          <input type="hidden" name="action" value="archive">
          <input type="hidden" name="subject_id" value="<?=$sid?>">
          <button type="submit" class="subject-card-menu-item" aria-label="Archive <?=htmlspecialchars($sub['subject_name'],ENT_QUOTES)?>">
            <i class="fas fa-box-archive" aria-hidden="true"></i><span>Archive</span>
          </button>
        </form>
        <form method="POST" action="subjects.php" class="subject-delete-form"
              data-confirm-message="<?=htmlspecialchars('Delete "'.$sub['subject_name'].'"? This removes only this subject and its lessons.',ENT_QUOTES,'UTF-8')?>">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="subject_id" value="<?=$sid?>">
          <button type="submit" class="subject-card-menu-item subject-delete-button"
                  aria-label="Delete <?=htmlspecialchars($sub['subject_name'],ENT_QUOTES)?>">
            <i class="fas fa-trash" aria-hidden="true"></i><span>Delete</span>
          </button>
        </form>
      </div>
    </details>
  </div>
<?php $subjectToolbar=ob_get_clean();ob_start();?>
  <!-- SUBJECT HERO matching screenshot 3 -->
  <div class="subject-hero" style="--subject-color:<?=htmlspecialchars($sub['color'])?>">
    <div class="subject-hero-main">
      <div class="subject-hero-icon"><i data-lucide="book-open" aria-hidden="true"></i></div>
      <div class="subject-hero-copy">
        <div class="subject-hero-code"><?=htmlspecialchars($sub['subject_code']??'')?></div>
        <div class="subject-hero-name"><?=htmlspecialchars($sub['subject_name'])?></div>
        <div class="subject-hero-meta"><?=count($lessonList)?> lesson<?=count($lessonList)!=1?'s':''?> &middot; <?=$pct?>% done &middot; <?=$improvedCount?> improved since first attempt</div>
        <div class="subject-hero-bar">
          <div class="subject-hero-fill" style="width:<?=$pct?>%"></div>
        </div>
      </div>
    </div>
    <!-- ADD LESSON BUTTON -->
    <a class="btn btn-primary subject-hero-add" href="lessons.php?subject_id=<?=$sid?>&amp;add=1"
       onclick="openModal('addLessonModal'); return false;">
      <i class="fas fa-plus"></i> Add Lesson
    </a>
  </div>
<?php $subjectBanner=ob_get_clean();ob_start();?>
  <?php if($success):?>
  <div class="alert alert-success mb-4"><i class="fas fa-check-circle"></i><?=htmlspecialchars($success)?></div>
  <?php if($reusedLesson):?>
  <a class="btn btn-accent-outline btn-sm mb-4" href="study.php?lesson_id=<?=(int)$reusedLesson['id']?>&tab=explanation">
    Open <?=htmlspecialchars($reusedLesson['title'])?><?=htmlspecialchars($reusedLesson['subject_name']!==$sub['subject_name']?' · '.$reusedLesson['subject_name']:'')?>
  </a>
  <?php endif;?>
  <?php endif;?>
  <?php if(isset($_GET['deleted'])):?>
  <div class="alert alert-danger mb-4"><i class="fas fa-trash"></i>Lesson deleted.</div>
  <?php endif;?>
  <?php if(isset($_GET['archived'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-box-archive" aria-hidden="true"></i>Lesson moved to History. You can restore it from Archive.</div>
  <?php endif;?>
  <?php if($similarLesson&&$pendingLesson):?>
  <div class="alert alert-warning"><i class="fas fa-clone"></i>Possible meaning-based duplicate: <strong><?=htmlspecialchars($similarLesson['title'])?></strong> (<?=number_format($similarLesson['similarity']*100,1)?>% similar). Similarity is only a suggestion; related ideas are not merged automatically.</div>
  <div class="flex gap-2 flex-wrap mb-4">
    <?php foreach(['reuse'=>'Reuse existing lesson','separate'=>'Save as separate lesson'] as $action=>$label):?>
        <form method="POST" action="lessons.php?subject_id=<?=$sid?>">
      <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
          <input type="hidden" name="subject_id" value="<?=$sid?>">
      <input type="hidden" name="pending_token" value="<?=htmlspecialchars($pendingLesson['token'])?>">
      <input type="hidden" name="similar_action" value="<?=$action?>">
      <button class="btn <?=$action==='reuse'?'btn-accent-outline':'btn-outline'?> btn-sm" type="submit"><?=$label?></button>
    </form>
    <?php endforeach;?>
  </div>
  <?php endif;?>

  <!-- TOPICS / LESSONS matching screenshot 3 -->
  <div class="section-header mb-4">
    <span class="section-title">Topics</span>
  </div>

  <div class="card mb-6 subject-lesson-card">
    <div class="card-body subject-lesson-list">
      <?php if(empty($lessonList)):?>
      <div class="empty-state" style="padding:40px">
        <i class="fas fa-file-alt"></i>
        <h4>No lessons yet</h4>
        <p>Add your first lesson to start generating AI study tools.</p>
      </div>
      <?php else:?>
      <?php foreach($lessonList as $l):
        $hasTools=$l['tool_count']>0;
        $lessonIcon=studimateTitleIconClass((string)$l['title']);
        $firstScore=$l['first_score']!==null?(int)$l['first_score']:null;
        $latestScore=$l['latest_score']!==null?(int)$l['latest_score']:null;
        $scoreChange=$firstScore!==null&&$latestScore!==null?$latestScore-$firstScore:0;
        $scoreColor=$scoreChange>0?'var(--success)':($scoreChange<0?'var(--danger)':'var(--text-mid)');
      ?>
      <div class="subject-lesson-row">
        <div style="width:28px;height:28px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;
          background:<?=$hasTools?'var(--success)':'var(--border)'?>;color:<?=$hasTools?'#fff':'var(--text-light)'?>;font-size:0.7rem">
          <i class="fas <?=$lessonIcon?>"></i>
        </div>
        <div class="subject-lesson-info">
          <div style="font-size:0.86rem;font-weight:600;color:var(--text-dark)"><?=htmlspecialchars($l['title'])?></div>
          <div style="font-size:0.72rem;color:var(--text-light)">
            <?=$l['attempts']>0?'1 quiz':'0 quizzes'?>
            <?php if($firstScore!==null):?>
              &bull; First <?=$firstScore?>% &rarr; Latest <?=$latestScore?>%
              <?php if((int)$l['attempts']>1):?>
                &bull; <span style="color:<?=$scoreColor?>;font-weight:700"><?=$scoreChange>0?'+':''?><?=$scoreChange?> pts</span>
              <?php else:?>
                &bull; <span>First attempt</span>
              <?php endif;?>
            <?php endif;?>
          </div>
        </div>
        <div class="subject-lesson-actions">
          <a href="study.php?lesson_id=<?=(int)$l['id']?>"
             class="btn btn-accent-outline btn-sm btn-pill subject-study-action" style="font-size:0.75rem">
            Study
          </a>
          <details class="subject-card-menu subject-lesson-menu">
            <summary class="subject-card-menu-toggle" aria-label="Actions for <?=htmlspecialchars($l['title'],ENT_QUOTES)?>" title="Lesson actions">
              <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
            </summary>
            <div class="subject-card-menu-panel">
              <a href="lessons.php?subject_id=<?=$sid?>&edit=<?=(int)$l['id']?>#editLessonModal"
                 class="subject-card-menu-item" aria-label="Edit <?=htmlspecialchars($l['title'],ENT_QUOTES)?>">
                <i class="fas fa-pen" aria-hidden="true"></i><span>Edit</span>
              </a>
              <form method="POST" onsubmit="return confirm('Archive <?=htmlspecialchars(addslashes($l['title']))?>? You can restore it from History.');">
                <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
                <input type="hidden" name="action" value="archive_lesson">
                <input type="hidden" name="lesson_id" value="<?=(int)$l['id']?>">
                <button type="submit" class="subject-card-menu-item" aria-label="Archive <?=htmlspecialchars($l['title'],ENT_QUOTES)?>">
                  <i class="fas fa-box-archive" aria-hidden="true"></i><span>Archive</span>
                </button>
              </form>
              <form method="POST" onsubmit="return confirm('Delete <?=htmlspecialchars(addslashes($l['title']))?>? This cannot be undone.')">
                <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
                <input type="hidden" name="action" value="delete_lesson">
                <input type="hidden" name="lesson_id" value="<?=(int)$l['id']?>">
                <button type="submit" class="subject-card-menu-item subject-delete-button" aria-label="Delete <?=htmlspecialchars($l['title'],ENT_QUOTES)?>">
                  <i class="fas fa-trash" aria-hidden="true"></i><span>Delete</span>
                </button>
              </form>
            </div>
          </details>
        </div>
      </div>
      <?php endforeach;?>
      <?php endif;?>
    </div>
  </div>
<?php
$subjectContent=ob_get_clean();
renderModulePageLayout([
  'toolbar'=>$subjectToolbar,
  'banner'=>$subjectBanner,
  'content'=>$subjectContent,
],'subject-detail-page');
?>

<!-- ADD LESSON MODAL -->
<div class="modal-overlay lesson-modal-overlay <?=$openLessonModal?'open':''?>" id="addLessonModal">
  <div class="modal-box lesson-modal">
    <div class="modal-header lesson-modal-header">
      <h3><?=$editLesson?'Edit Lesson':'Add Lesson'?></h3>
      <button class="modal-close" onclick="closeModal('addLessonModal')"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="lessons.php?subject_id=<?=$sid?>" enctype="multipart/form-data" id="lessonForm">
      <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
      <input type="hidden" name="subject_id" value="<?=$sid?>">
      <?php if($editLesson):?>
      <input type="hidden" name="action" value="update_lesson">
      <input type="hidden" name="lesson_id" value="<?=(int)$editLesson['id']?>">
      <?php endif;?>
      <div class="modal-body">
        <?php if($err):?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($err)?></div>
        <?php endif;?>
        <div class="form-group">
          <label>Lesson Title *</label>
          <input type="text" name="title" class="form-control form-control-flat"
               placeholder="e.g. Chapter 1: Introduction to Arrays" required maxlength="200" value="<?=htmlspecialchars($_POST['title']??$editLesson['title']??'')?>">
        </div>
        <?php if(!$editLesson):?>
        <div class="form-group">
          <label>Lesson Context *</label>
          <div role="group" aria-label="Choose lesson context type" style="display:flex;gap:8px;margin-bottom:12px">
            <button type="button" class="btn btn-primary btn-sm" id="lessonTextMode" aria-pressed="true" style="width:auto">Enter text</button>
            <button type="button" class="btn btn-outline btn-sm" id="lessonFileMode" aria-pressed="false" style="width:auto">Upload a file</button>
          </div>
          <div id="lessonTextPanel">
            <textarea name="raw_text" id="lessonText" class="form-control" rows="7"
                      placeholder="Paste lesson content here. Choose Save and Generate to create study outputs." required><?=htmlspecialchars($_POST['raw_text']??'')?></textarea>
          </div>
          <div id="lessonFilePanel" hidden>
            <label for="lessonMaterial">Study material <span style="color:var(--text-light);font-weight:400;font-size:0.72rem">(PDF, DOCX, PPT, PPTX; 20 MB max)</span></label>
            <div id="lessonDropZone" class="lesson-drop-zone" tabindex="0" role="button" aria-controls="lessonMaterial" aria-label="Choose a study material file or drag and drop it here">
              <i class="fas fa-cloud-upload-alt lesson-drop-icon"></i>
              <div id="lessonFilePrompt">Drag and drop a file here, or <span style="color:var(--primary);font-weight:600;text-decoration:underline">browse files</span></div>
              <div style="font-size:0.72rem;color:var(--text-light);margin-top:5px">PDF, DOCX, PPT, or PPTX · up to 20 MB</div>
              <div id="lessonFileName" aria-live="polite" style="font-size:0.78rem;font-weight:600;margin-top:8px"></div>
            </div>
            <input id="lessonMaterial" type="file" name="material" accept=".pdf,.docx,.ppt,.pptx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation" style="display:none">
          </div>
          <div style="font-size:0.7rem;color:var(--text-light);margin-top:6px">
            <i class="fas fa-info-circle"></i> Choose text notes or an uploaded file. Save Lesson stores content only; Save and Generate creates selected study outputs.
          </div>
          <div class="lesson-save-generate-progress" id="lessonSaveGenerateProgress" role="status" aria-live="polite" hidden>
            <span class="lesson-save-generate-spinner" aria-hidden="true"></span>
            <span><strong>Saving your lesson...</strong><small>Your selected study materials will be generated and saved to this subject.</small></span>
          </div>
        </div>
        <?php else:?>
        <div class="form-group">
          <label>Lesson Content *</label>
          <textarea name="raw_text" class="form-control" rows="7"
                    placeholder="Edit lesson content here." required><?=htmlspecialchars($_POST['raw_text']??$editLesson['raw_text']??'')?></textarea>
          <div style="font-size:0.7rem;color:var(--text-light);margin-top:4px">
            <i class="fas fa-info-circle"></i> Changes create a new source version; cached outputs for older versions remain available only as history.
          </div>
        </div>
        <?php endif;?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline btn-pill btn-sm" onclick="closeModal('addLessonModal')">Cancel</button>
        <?php if(!$editLesson):?>
        <button type="button" class="btn btn-accent-outline btn-pill btn-sm" id="saveAndGenerateLesson" style="width:auto;padding:9px 16px">
          <i class="fas fa-bolt" aria-hidden="true"></i> Save and Generate
        </button>
        <?php endif;?>
        <button type="submit" class="btn btn-primary btn-pill btn-sm" style="width:auto;padding:9px 20px">
          <i class="fas fa-save"></i> <?=$editLesson?'Save Changes':'Save Lesson'?>
        </button>
      </div>
    </form>
  </div>
</div>

<?php if(!$editLesson):?>
<div class="modal-overlay lesson-modal-overlay lesson-generate-overlay" id="lessonGenerateModal" aria-hidden="true">
  <div class="modal-box lesson-modal lesson-generate-modal" role="dialog" aria-modal="true" aria-labelledby="lessonGenerateTitle" aria-describedby="lessonGenerateDescription">
    <div class="modal-header lesson-modal-header">
      <h3 id="lessonGenerateTitle">Choose Study Outputs</h3>
      <button type="button" class="modal-close" id="closeLessonGenerateModal" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="modal-body">
      <p class="text-sm text-muted" id="lessonGenerateDescription">Choose one or more outputs to generate after your lesson is saved.</p>
      <div class="lesson-generate-options">
        <label class="lesson-generate-option">
          <input type="checkbox" value="explanation">
          <span class="lesson-generate-icon"><i class="fas fa-align-left" aria-hidden="true"></i></span>
          <span><strong>Summary</strong><small>Key ideas from the lesson</small></span>
        </label>
        <label class="lesson-generate-option">
          <input type="checkbox" value="microlearning">
          <span class="lesson-generate-icon"><i class="fas fa-bolt" aria-hidden="true"></i></span>
          <span><strong>Microlearning</strong><small>Short interactive units</small></span>
        </label>
        <label class="lesson-generate-option">
          <input type="checkbox" value="quiz">
          <span class="lesson-generate-icon"><i class="fas fa-question-circle" aria-hidden="true"></i></span>
          <span><strong>Quiz</strong><small>Questions to test your knowledge</small></span>
        </label>
        <label class="lesson-generate-option">
          <input type="checkbox" value="flashcard">
          <span class="lesson-generate-icon"><i class="fas fa-clone" aria-hidden="true"></i></span>
          <span><strong>Flashcards</strong><small>Terms and definitions to review</small></span>
        </label>
      </div>
      <div class="alert alert-danger" id="lessonGenerateError" role="alert" hidden>Choose at least one study output.</div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline btn-pill btn-sm" id="cancelLessonGenerate">Back to Lesson</button>
      <button type="button" class="btn btn-primary btn-pill btn-sm" id="confirmLessonGenerate">
        <i class="fas fa-bolt" aria-hidden="true"></i> Save and Generate
      </button>
    </div>
  </div>
</div>
<?php endif;?>

<script src="https://unpkg.com/lucide@1.56.0"></script>
<?php
$extraJs="if(window.lucide){window.lucide.createIcons();}document.addEventListener('DOMContentLoaded',()=>{
  const form=document.getElementById('lessonForm');
  const textMode=document.getElementById('lessonTextMode');
  const fileMode=document.getElementById('lessonFileMode');
  if(!form||!textMode||!fileMode)return;
  const textPanel=document.getElementById('lessonTextPanel');
  const filePanel=document.getElementById('lessonFilePanel');
  const textInput=document.getElementById('lessonText');
  const fileInput=document.getElementById('lessonMaterial');
  const dropZone=document.getElementById('lessonDropZone');
  const fileName=document.getElementById('lessonFileName');
  const textAction='lessons.php?subject_id='+encodeURIComponent(".$sid.");
  const fileAction='actions/upload_document.php';
  function setMode(mode){
    const uploading=mode==='file';
    textPanel.hidden=uploading;
    filePanel.hidden=!uploading;
    textInput.disabled=uploading;
    textInput.required=!uploading;
    fileInput.required=uploading;
    form.action=uploading?fileAction:textAction;
    textMode.classList.toggle('btn-primary',!uploading);
    textMode.classList.toggle('btn-outline',uploading);
    textMode.setAttribute('aria-pressed',String(!uploading));
    fileMode.classList.toggle('btn-primary',uploading);
    fileMode.classList.toggle('btn-outline',!uploading);
    fileMode.setAttribute('aria-pressed',String(uploading));
  }
  function showFile(file){
    if(!file)return;
    const transfer=new DataTransfer();
    transfer.items.add(file);
    fileInput.files=transfer.files;
    fileName.textContent=file.name;
  }
  textMode.addEventListener('click',()=>setMode('text'));
  fileMode.addEventListener('click',()=>setMode('file'));
  fileInput.addEventListener('change',()=>{fileName.textContent=fileInput.files[0]?.name||'';});
  dropZone.addEventListener('click',()=>fileInput.click());
  dropZone.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();fileInput.click();}});
  ['dragenter','dragover'].forEach(type=>dropZone.addEventListener(type,event=>{event.preventDefault();dropZone.classList.add('drag-active');}));
  ['dragleave','drop'].forEach(type=>dropZone.addEventListener(type,event=>{event.preventDefault();dropZone.classList.remove('drag-active');}));
  dropZone.addEventListener('drop',event=>showFile(event.dataTransfer.files[0]));
});";
if($openLessonModal)$extraJs.="document.addEventListener('DOMContentLoaded',()=>openModal('addLessonModal'));";
$extraJs.="document.addEventListener('DOMContentLoaded',()=>{const form=document.getElementById('lessonForm');const start=document.getElementById('saveAndGenerateLesson');const modal=document.getElementById('lessonGenerateModal');const error=document.getElementById('lessonGenerateError');const confirm=document.getElementById('confirmLessonGenerate');const cancel=document.getElementById('cancelLessonGenerate');const close=document.getElementById('closeLessonGenerateModal');if(!form||!start||!modal||!confirm||!cancel||!close)return;start.addEventListener('click',()=>{if(error)error.hidden=true;openModal('lessonGenerateModal');modal.setAttribute('aria-hidden','false');});function returnToLesson(){closeModal('lessonGenerateModal');modal.setAttribute('aria-hidden','true');openModal('addLessonModal');}cancel.addEventListener('click',returnToLesson);close.addEventListener('click',returnToLesson);confirm.addEventListener('click',()=>{const selected=Array.from(modal.querySelectorAll('input[type=checkbox]:checked')).map(input=>input.value);if(!selected.length){if(error)error.hidden=false;return;}if(!form.checkValidity()){returnToLesson();form.reportValidity();return;}form.querySelectorAll('[data-generation-field]').forEach(input=>input.remove());const saveFlag=document.createElement('input');saveFlag.type='hidden';saveFlag.name='save_and_generate';saveFlag.value='1';saveFlag.dataset.generationField='true';form.appendChild(saveFlag);selected.forEach(type=>{const input=document.createElement('input');input.type='hidden';input.name='generate_types[]';input.value=type;input.dataset.generationField='true';form.appendChild(input);});closeModal('lessonGenerateModal');modal.setAttribute('aria-hidden','true');form.requestSubmit();});});";
$extraJs.="document.addEventListener('DOMContentLoaded',()=>{const form=document.getElementById('lessonForm');const progress=document.getElementById('lessonSaveGenerateProgress');if(!form||!progress)return;form.addEventListener('submit',()=>{if(!form.querySelector('input[name=\"save_and_generate\"][value=\"1\"]'))return;progress.hidden=false;form.querySelectorAll('button[type=\"submit\"],#saveAndGenerateLesson').forEach(button=>button.disabled=true);});});";
if($success!==''){
  $extraJs.="document.addEventListener('DOMContentLoaded',()=>showToast('Lesson action completed.','success'));";
}elseif($err!==''){
  $extraJs.="document.addEventListener('DOMContentLoaded',()=>showToast('Could not save the lesson. See the form for details.','error'));";
}
include __DIR__ . '/../includes/footer.php';
?>
