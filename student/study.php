<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/content_helpers.php';
require __DIR__ . '/../includes/study_helpers.php';
require_once __DIR__ . '/../includes/micro_helpers.php';
require __DIR__ . '/../includes/quiz_retake.php';
require_once __DIR__ . '/../includes/page_layout.php';
require_once __DIR__ . '/../includes/user_activity_helpers.php';

$uid = (int)$_SESSION['user_id'];
$lessonId = (int)($_GET['lesson_id'] ?? 0);
$lessonQuery = $pdo->prepare('
  SELECT l.id,l.title,l.raw_text,l.version,l.content_hash,s.id AS subject_id,s.subject_name,s.color
  FROM lessons l
  JOIN subjects s ON s.id=l.subject_id
  WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL
');
$lessonQuery->execute([$lessonId, $uid]);
$lesson = $lessonQuery->fetch();
if (!$lesson) {
    http_response_code(404);
    exit('Lesson not found.');
}

$toolQuery = $pdo->prepare('SELECT id,type,content FROM study_tools WHERE lesson_id=? AND source_version=? AND source_hash=? ORDER BY generated_at DESC,id DESC');
$toolQuery->execute([$lessonId, (int)$lesson['version'], $lesson['content_hash']]);
$savedOutputs = [];
$savedOutputIds = [];
foreach ($toolQuery->fetchAll() as $output) {
    if (!isset($savedOutputs[$output['type']])) {
        $savedOutputs[$output['type']] = $output['content'];
        $savedOutputIds[$output['type']] = (int)$output['id'];
    }
}

$documentQuery = $pdo->prepare('
  SELECT d.id,d.original_filename,d.file_type,d.file_mime,d.created_at
  FROM documents d
  WHERE d.lesson_id=? AND d.subject_id=? AND d.user_id=?
  ORDER BY d.created_at DESC,d.id DESC
  LIMIT 1
');
$documentQuery->execute([$lessonId, (int)$lesson['subject_id'], $uid]);
$document = $documentQuery->fetch() ?: null;
$hasTextNotes = !$document && trim((string)($lesson['raw_text'] ?? '')) !== '';

$quizStatus = quizAttemptStatus($pdo, $uid, $lessonId);

$tabs = ['file' => $document ? 'Uploaded File' : 'Text Notes', 'explanation' => 'Summary', 'microlearning' => 'Microlearning', 'quiz' => 'Quiz', 'flashcard' => 'Flashcards'];
$activeTab = $_GET['tab'] ?? 'file';
if (!is_string($activeTab) || !isset($tabs[$activeTab])) {
    $activeTab = 'file';
}
recordUserActivity($pdo,$uid,'study','lesson',$lessonId,'Opened '.$tabs[$activeTab].' for lesson: '.$lesson['title']);
$csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrfToken;
$loadMicrolearning=$activeTab==='microlearning'||isset($_GET['open']);
$microError='';
$microSourceWordCount=0;
$microUnits=null;
$microUnitCount=0;
$microProgress=[];
$microStart=0;
$microData=null;
if($loadMicrolearning){
  $microError=is_string($_SESSION['microlearning_error']??null)?$_SESSION['microlearning_error']:'';
  unset($_SESSION['microlearning_error']);
  $microSourceText=microLessonText($pdo,$uid,$lesson);
  $microSourceWordCount=microWordCount($microSourceText);
  $microCapacity=max(1,estimateStudyItemCapacity($microSourceText));
  $microUnits=$microSourceWordCount>10?microLoad($pdo,$lesson,null,'auto'):null;
  if($microUnits&&count($microUnits)>$microCapacity)$microUnits=null;
  $microUnitCount=$microUnits?count($microUnits):0;
  $microProgress=$microUnits?microProgress($pdo,$uid,$lesson,$microUnitCount,'auto'):[];
  if($microUnits){
    foreach(array_keys($microUnits) as $index){
      if(!isset($microProgress[$index])){$microStart=$index;break;}
    }
  }
  if($microUnits){
    $clientMicroUnits=[];
    foreach($microUnits as $unit){
      $clientMicroUnits[]=[
        'title'=>$unit['title'],
        'content'=>$unit['content'],
        'takeaway'=>$unit['takeaway'],
        'question'=>$unit['question'],
        'options'=>$unit['options'],
      ];
    }
    $microData=json_encode([
      'lessonId'=>$lessonId,
      'csrf'=>$csrfToken,
      'unitCount'=>$microUnitCount,
      'countMode'=>'auto',
      'units'=>$clientMicroUnits,
      'progress'=>(object)$microProgress,
      'start'=>$microStart,
      'autoOpen'=>isset($_GET['open']),
    ],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
  }
}
$quizQuestions = isset($savedOutputs['quiz']) ? parseQuiz($savedOutputs['quiz']) : [];
$flashcards = isset($savedOutputs['flashcard']) ? parseFC($savedOutputs['flashcard']) : [];
$hasExtendedItems = (bool)array_filter(array_merge($quizQuestions, $flashcards), static function ($item) {
    return ($item['source'] ?? 'document') === 'extended';
});

$pageTitle = htmlspecialchars($lesson['title']) . ' | Study | StudiMate';
$topbarTitle = 'Study';
$base = '../';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <a href="lessons.php?subject_id=<?=(int)$lesson['subject_id']?>" style="display:inline-flex;align-items:center;gap:6px;font-size:0.78rem;font-weight:600;color:var(--text-mid);margin-bottom:14px;text-decoration:none">
    <i class="fas fa-chevron-left"></i> <?=htmlspecialchars($lesson['subject_name'])?>
  </a>
  <?php if(isset($_GET['saved'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-check-circle"></i>Saved to <?=htmlspecialchars($lesson['subject_name'])?>. You can open it here anytime.</div>
  <?php endif;?>
<?php $studyToolbar=ob_get_clean();ob_start();?>
  <div class="card mb-4">
    <div class="card-body">
      <div style="font-size:0.76rem;color:var(--text-light);margin-bottom:4px"><?=htmlspecialchars($lesson['subject_name'])?></div>
      <h2 style="font-size:1.6rem;font-weight:800;letter-spacing:-.03em;margin:0;color:var(--text-dark)"><?=htmlspecialchars($lesson['title'])?></h2>
      <p class="study-page-instruction">Pick how you want to study this lesson.</p>
      <div class="study-output-tabs-wrap">
      <div class="study-output-tabs" role="tablist" aria-label="Lesson study materials">
        <?php
          $tabIcons=['file'=>'fa-file-alt','explanation'=>'fa-align-left','microlearning'=>'fa-bolt','quiz'=>'fa-check-circle','flashcard'=>'fa-clone'];
          $tabDescriptions=['file'=>$document?'Download the original file':'View entered lesson text','explanation'=>'Quick key points','microlearning'=>'Short interactive units','quiz'=>'Test what you know','flashcard'=>'Flip and remember'];
          foreach ($tabs as $key => $label):
        ?>
        <?php if($key==='microlearning'):?>
        <a id="study-tab-<?=$key?>" class="btn btn-outline btn-pill btn-sm study-output-tab" role="tab" aria-controls="study-panel-<?=$key?>" aria-selected="<?=$activeTab === $key ? 'true' : 'false'?>" href="study.php?lesson_id=<?=$lessonId?>&amp;tab=microlearning">
          <i class="fas <?=$tabIcons[$key]?>" aria-hidden="true"></i>
          <span class="study-output-tab-title"><?=htmlspecialchars($label)?></span>
          <span class="study-output-tab-description"><?=$tabDescriptions[$key]?></span>
        </a>
        <?php else:?>
        <button type="button" id="study-tab-<?=$key?>" class="btn btn-outline btn-pill btn-sm study-output-tab" role="tab" aria-controls="study-panel-<?=$key?>" aria-selected="<?=$activeTab === $key ? 'true' : 'false'?>" onclick="showStudyTab('<?=$key?>')">
          <i class="fas <?=$tabIcons[$key]?>" aria-hidden="true"></i>
          <span class="study-output-tab-title"><?=htmlspecialchars($label)?></span>
          <span class="study-output-tab-description"><?=$tabDescriptions[$key]?></span>
        </button>
        <?php endif;?>
        <?php endforeach; ?>
      </div>
      </div>
    </div>
  </div>
<?php $studyBanner=ob_get_clean();ob_start();?>
  <section id="study-panel-file" role="tabpanel" aria-labelledby="study-tab-file" style="<?=$activeTab === 'file' ? '' : 'display:none'?>">
    <?php if ($document): ?>
    <div class="card">
      <div class="card-header"><h3>Original lesson file</h3></div>
      <div class="card-body">
        <p class="text-sm"><?=htmlspecialchars($document['original_filename'])?></p>
        <p class="text-sm text-muted">Uploaded <?=htmlspecialchars(date('M j, Y', strtotime($document['created_at'])))?> · <?=htmlspecialchars(strtoupper($document['file_type']))?></p>
        <a class="btn btn-primary btn-pill btn-sm" style="width:auto" href="actions/download_document.php?id=<?=(int)$document['id']?>">
          <i class="fas fa-download"></i> Download original file
        </a>
      </div>
    </div>
    <?php elseif(trim((string)($lesson['raw_text']??''))!==''):?>
    <div class="card mt-4">
      <div class="card-header"><h3>Text notes</h3></div>
      <div class="card-body">
        <details>
          <summary>View text notes</summary>
          <div style="margin-top:12px;white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.6"><?=htmlspecialchars((string)$lesson['raw_text'],ENT_QUOTES,'UTF-8')?></div>
        </details>
      </div>
    </div>
    <?php else: ?>
    <div class="empty-state"><i class="fas fa-file-alt"></i><h4>No lesson source</h4><p>This lesson does not have uploaded file or text notes.</p></div>
    <?php endif;?>
  </section>

  <section id="study-panel-explanation" role="tabpanel" aria-labelledby="study-tab-explanation" style="<?=$activeTab === 'explanation' ? '' : 'display:none'?>">
    <?php if (isset($savedOutputs['explanation'])): ?>
    <div class="card">
      <div class="card-header"><h3>Summary</h3></div>
      <div class="card-body" style="line-height:1.7;font-size:0.88rem;color:var(--text-dark)"><?=renderSummary($savedOutputs['explanation'])?></div>
    </div>
    <?php else: ?>
    <div class="empty-state"><i class="fas fa-file-alt"></i><h4>No saved summary</h4><p>Generate a summary and use “Save to Subject” to keep it with this lesson.</p><a class="btn btn-primary btn-pill btn-sm" style="width:auto" href="ai_tools.php?lesson_id=<?=$lessonId?>&amp;tab=explanation">Generate summary</a></div>
    <?php endif; ?>
  </section>

  <section id="study-panel-microlearning" role="tabpanel" aria-labelledby="study-tab-microlearning" style="<?=$activeTab === 'microlearning' ? '' : 'display:none'?>">
    <?php if(!$loadMicrolearning):?>
    <div class="empty-state"><i class="fas fa-bolt"></i><h4>Choose Microlearning to begin</h4><p>Open the Microlearning tab to load this lesson's short units.</p></div>
    <?php else:?>
    <?php if($microError):?>
    <div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($microError,ENT_QUOTES,'UTF-8')?></div>
    <?php endif;?>
    <?php if($microUnits):?>
    <div class="card study-launch-card">
      <div class="card-body">
        <div class="study-launch-icon"><i class="fas fa-bolt" aria-hidden="true"></i></div>
        <h3>Microlearning units are ready</h3>
        <p><?=count($microUnits)?> short units are available for this lesson.</p>
        <div class="study-launch-meta">
          <span><?=count($microUnits)?> units</span>
          <span><?=count($microProgress)?> checked</span>
        </div>
        <button type="button" class="study-launch btn btn-primary btn-pill" id="openMicroModal">
          <i class="fas fa-bolt" aria-hidden="true"></i> Open Microlearning
        </button>
      </div>
    </div>
    <div class="modal-overlay study-modal-overlay micro-modal-overlay" id="microModal" aria-hidden="true">
      <section class="modal-box study-modal micro-modal" role="dialog" aria-modal="true" aria-labelledby="microModalTitle" aria-describedby="microModalSubtitle" tabindex="-1">
        <header class="modal-header study-modal-header">
          <div class="study-heading">
            <h2 id="microModalTitle"><?=htmlspecialchars($lesson['title'],ENT_QUOTES,'UTF-8')?></h2>
            <p id="microModalSubtitle">Microlearning</p>
          </div>
          <div class="study-header-actions">
            <span class="study-progress-pill" id="mModalCount"></span>
            <button type="button" class="modal-close study-close" id="mClose" aria-label="Close microlearning dialog">
              <i class="fas fa-times" aria-hidden="true"></i>
            </button>
          </div>
          <div class="study-progress-track" aria-hidden="true"><span id="mModalFill"></span></div>
        </header>
        <div class="modal-body study-modal-body" id="microApp">
          <div id="mUnit"></div>
        </div>
        <footer class="modal-footer study-modal-footer">
          <button type="button" class="btn btn-outline btn-pill" id="mPrev"><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</button>
          <button type="button" class="btn btn-primary btn-pill" id="mNext">Next</button>
        </footer>
      </section>
    </div>
    <script type="application/json" id="microData"><?=$microData?></script>
    <?php elseif($microSourceWordCount<=10):?>
    <div class="alert alert-warning" role="alert"><i class="fas fa-exclamation-triangle"></i> We couldn't read text from this lesson. Add more content before generating Microlearning.</div>
    <?php else:?>
    <div class="card study-launch-card">
      <div class="card-body">
        <div class="study-launch-icon"><i class="fas fa-bolt" aria-hidden="true"></i></div>
        <h3>Open Microlearning</h3>
        <p>Open the saved short units for this lesson. This won't generate new content.</p>
        <a class="study-launch btn btn-primary btn-pill" href="micro.php?lesson_id=<?=$lessonId?>&amp;open=1">
          <i class="fas fa-bolt" aria-hidden="true"></i> Open Microlearning
        </a>
      </div>
    </div>
    <?php endif;?>
    <?php endif;?>
  </section>

  <section id="study-panel-quiz" role="tabpanel" aria-labelledby="study-tab-quiz" style="<?=$activeTab === 'quiz' ? '' : 'display:none'?>">
    <?php if (!isset($savedOutputs['quiz'])): ?>
    <div class="empty-state"><i class="fas fa-question-circle"></i><h4>No saved quiz</h4><p>Generate a quiz and use “Save to Subject” to keep it with this lesson.</p><a class="btn btn-primary btn-pill btn-sm" style="width:auto" href="ai_tools.php?lesson_id=<?=$lessonId?>&amp;tab=quiz">Generate quiz</a></div>
    <?php elseif (!$quizQuestions): ?>
    <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> The saved quiz format could not be read.</div>
      <?php elseif (count($quizQuestions) < 5): ?>
      <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> This lesson is too short for a quiz. Add more content.</div>
    <?php else: ?>
    <div class="card study-launch-card">
      <div class="card-body">
        <div class="study-launch-icon"><i class="fas fa-check-circle" aria-hidden="true"></i></div>
        <h3>Ready to test yourself?</h3>
        <p>Answering questions helps you remember what you studied. Take your time.</p>
        <div class="study-launch-meta">
          <span><?=count($quizQuestions)?> questions</span>
          <?php if(empty($quizStatus['attempts'])):?>
          <span>Not attempted yet</span>
          <?php else:?>
          <span>Last score: <?=(int)$quizStatus['latest']['score']?>/<?=(int)$quizStatus['latest']['total']?></span>
          <?php endif;?>
        </div>
        <?php if(array_filter($quizQuestions, static function($item){return ($item['source']??'')==='extended';})):?>
        <?php endif;?>
        <button type="button" class="study-launch btn btn-primary btn-pill" onclick="window.openStudyMode('quiz')">
          <i class="fas fa-play" aria-hidden="true"></i> Start quiz
        </button>
      </div>
    </div>
    <?php endif; ?>
  </section>

  <section id="study-panel-flashcard" role="tabpanel" aria-labelledby="study-tab-flashcard" style="<?=$activeTab === 'flashcard' ? '' : 'display:none'?>">
    <?php if (!isset($savedOutputs['flashcard'])): ?>
    <div class="empty-state"><i class="fas fa-clone"></i><h4>No saved flashcards</h4><p>Generate flashcards and use “Save to Subject” to keep them with this lesson.</p><a class="btn btn-primary btn-pill btn-sm" style="width:auto" href="ai_tools.php?lesson_id=<?=$lessonId?>&amp;tab=flashcard">Generate flashcards</a></div>
    <?php elseif (!$flashcards): ?>
    <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> The saved flashcards format could not be read.</div>
    <?php else: ?>
    <div class="card study-launch-card">
      <div class="card-body">
        <div class="study-launch-icon"><i class="fas fa-clone" aria-hidden="true"></i></div>
        <h3>Ready to review?</h3>
        <p>Flip through each card to recall key ideas, then reveal the answer to check yourself.</p>
        <div class="study-launch-meta">
          <span><?=count($flashcards)?> cards</span>
          <span>Flip to reveal</span>
        </div>
        <?php if(array_filter($flashcards, static function($item){return ($item['source']??'')==='extended';})):?>
        <?php endif;?>
        <button type="button" class="study-launch btn btn-primary btn-pill" onclick="window.openStudyMode('flashcard')">
          <i class="fas fa-clone" aria-hidden="true"></i> Start flashcards
        </button>
      </div>
    </div>
    <?php endif; ?>
  </section>
  <button type="button" class="btn btn-primary study-back-to-top" id="studyBackToTop" aria-label="Back to top" title="Back to top" hidden>
    <i class="fas fa-arrow-up" aria-hidden="true"></i>
  </button>
<?php
$studyContent=ob_get_clean();
  $studyTip='<div id="studyTip" class="card study-tip-card"'.($activeTab==='file'?' hidden':'').'><div class="card-body"><div class="study-tip-heading">STUDY TIP</div><p>Read the summary first, then take the quiz. Use flashcards afterwards for the questions you missed.</p></div></div>';
renderModulePageLayout([
  'toolbar'=>$studyToolbar,
  'banner'=>$studyBanner,
    'left'=>$studyContent,
    'content'=>$studyTip,
],'study-page' . ($activeTab === 'explanation' ? ' study-summary-active' : '') . ($activeTab === 'file' ? ' study-file-active' : ''));
?>

<?php if ($quizQuestions || $flashcards): ?>
<div class="modal-overlay study-modal-overlay" id="studyModal" aria-hidden="true">
  <section class="modal-box study-modal" role="dialog" aria-modal="true" aria-labelledby="studyModalTitle" aria-describedby="studyModalSubtitle" tabindex="-1">
    <header class="modal-header study-modal-header">
      <div class="study-heading">
        <h2 id="studyModalTitle"><?=htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8')?></h2>
        <p id="studyModalSubtitle" data-lesson-title="<?=htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8')?>"></p>
      </div>
      <div class="study-header-actions">
        <span class="study-progress-pill" id="studyProgressPill"></span>
        <button type="button" class="modal-close study-close" id="studyClose" aria-label="Close study dialog">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>
      <div class="study-progress-track" aria-hidden="true"><span id="studyProgressBar"></span></div>
    </header>
    <div class="modal-body study-modal-body">
      <div id="studyQuizMode" class="study-mode" hidden>
        <div id="studyQuizLoading" class="study-status" role="status">Checking quiz retake eligibility…</div>
        <div id="studyQuizQuestion" hidden>
          <div class="study-question-card">
            <div class="study-question-meta">
              <span class="study-question-number" id="studyQuestionNumber"></span>
              <div id="studyQuestionSource" class="badge badge-warning" hidden>Extended</div>
            </div>
            <h3 class="study-question" id="studyQuestion"></h3>
          </div>
          <div class="study-options" id="studyOptions"></div>
          <div class="study-feedback" id="studyFeedback" aria-live="polite"></div>
          <button type="button" class="btn btn-outline btn-pill btn-sm study-report-button" data-study-report="quiz">Report wrong</button>
          <span class="text-sm text-muted" id="studyQuizReportStatus" role="status" aria-live="polite"></span>
        </div>
        <section id="studyQuizResults" class="study-results" aria-live="polite" hidden>
          <div class="study-results-icon" aria-hidden="true"><i class="fas fa-chart-line"></i></div>
          <h3 id="studyResultsHeading">Quiz results</h3>
          <div class="study-score" id="studyScore"></div>
          <div class="study-percentage" id="studyPercentage"></div>
          <p class="study-result-message" id="studyResultMessage"></p>
          <div class="study-cooldown" id="studyCooldown" hidden>
            <strong id="studyCooldownRule"></strong>
            <span id="studyCooldownDate"></span>
            <span id="studyCountdown" role="status" aria-live="polite"></span>
          </div>
          <p class="study-last-attempt" id="studyLastAttempt"></p>
          <p class="study-save-error" id="studySaveError" role="alert" hidden></p>
          <div class="study-history" id="studyHistory"></div>
          <button type="button" class="btn btn-primary btn-pill study-retake" id="studyRetake" hidden></button>
        </section>
      </div>
      <div id="studyFlashcardMode" class="study-mode" hidden>
        <div id="studyFlashcardSource" class="badge badge-warning" hidden>Extended</div>
        <?php foreach ($flashcards as $index => $card): ?>
        <?php
          $flashcardPrompt = (string)$card['front'];
          $flashcardTerm = trim((string)$card['back']);
        ?>
        <div class="fc-scene study-fc-scene" id="studyFc<?=$index?>" data-source="<?=htmlspecialchars($card['source']??'document', ENT_QUOTES, 'UTF-8')?>" data-hint-one="<?=htmlspecialchars((string)($card['hints'][0]??''), ENT_QUOTES, 'UTF-8')?>" data-hint-two="<?=htmlspecialchars((string)($card['hints'][1]??''), ENT_QUOTES, 'UTF-8')?>" data-hint-three="<?=htmlspecialchars((string)($card['hints'][2]??''), ENT_QUOTES, 'UTF-8')?>" role="button" tabindex="-1" aria-pressed="false" aria-label="Flashcard clue: <?=htmlspecialchars($flashcardPrompt, ENT_QUOTES, 'UTF-8')?>. Flip to reveal the answer" onclick="window.flipStudyCard(this)">
          <div class="fc-inner">
            <div class="fc-front"><div class="fc-text"><?=htmlspecialchars($flashcardPrompt, ENT_QUOTES, 'UTF-8')?></div></div>
            <div class="fc-back" hidden><div class="fc-text"><?=htmlspecialchars($flashcardTerm, ENT_QUOTES, 'UTF-8')?></div></div>
          </div>
        </div>
        <?php endforeach; ?>
        <div class="study-hint-controls" id="studyHintControls" hidden>
          <button type="button" class="btn btn-outline btn-pill btn-sm study-hint-button" id="studyHintButton" disabled>Show hint 1</button>
          <p class="study-hint-text" id="studyHintText" role="status" aria-live="polite" hidden></p>
        </div>
        <button type="button" class="btn btn-outline btn-pill btn-sm study-report-button" data-study-report="flashcard">Report wrong</button>
        <span class="text-sm text-muted" id="studyFlashcardReportStatus" role="status" aria-live="polite"></span>
        <p class="fc-hint">Recall the term, use hints if needed, or flip the card to check your answer · Use arrow keys to navigate</p>
      </div>
    </div>
    <footer class="modal-footer study-modal-footer" id="studyModalFooter">
      <button type="button" class="btn btn-outline btn-pill" id="studyPrev"><i class="fas fa-arrow-left" aria-hidden="true"></i> Prev</button>
      <button type="button" class="btn btn-primary btn-pill" id="studyNext">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </footer>
  </section>
</div>
<?php endif; ?>

<?php
$quizJson = json_encode($quizQuestions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$flashcardCount = count($flashcards);
$quizStatusJson = json_encode($quizStatus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$extraJs = 'window.showStudyTab=function(key){["file","explanation","microlearning","quiz","flashcard"].forEach(function(name){var tab=document.getElementById("study-tab-"+name);var panel=document.getElementById("study-panel-"+name);var active=name===key;if(tab)tab.setAttribute("aria-selected",active?"true":"false");if(panel)panel.style.display=active?"block":"none";});var tip=document.getElementById("studyTip");if(tip)tip.hidden=key==="file";var page=document.querySelector(".study-page");if(page){page.classList.toggle("study-summary-active",key==="explanation");page.classList.toggle("study-file-active",key==="file");}var backToTop=document.getElementById("studyBackToTop");if(backToTop)backToTop.updateVisibility();history.replaceState(null,"","study.php?lesson_id='. $lessonId .'&tab="+encodeURIComponent(key));};';
$extraJs .= '(function(){var scroller=document.querySelector(".study-page .study-output-tabs");var wrap=document.querySelector(".study-page .study-output-tabs-wrap");if(!scroller||!wrap)return;var update=function(){var overflow=scroller.scrollWidth>scroller.clientWidth+2;var atEnd=scroller.scrollLeft+scroller.clientWidth>=scroller.scrollWidth-2;wrap.classList.toggle("is-scrollable",overflow);wrap.classList.toggle("at-end",!overflow||atEnd);};scroller.addEventListener("scroll",update,{passive:true});window.addEventListener("resize",update);requestAnimationFrame(update);})();';
$extraJs .= '(function(){var button=document.getElementById("studyBackToTop");if(!button)return;var hasTextNotes='.($hasTextNotes?'true':'false').';var updateVisibility=function(){var active=document.querySelector(".study-page .study-output-tab[aria-selected=\"true\"]");var eligible=active&&(active.id==="study-tab-explanation"||(hasTextNotes&&active.id==="study-tab-file"));button.hidden=!eligible||window.scrollY<=280;};button.updateVisibility=updateVisibility;button.addEventListener("click",function(){var behavior=window.matchMedia("(prefers-reduced-motion: reduce)").matches?"auto":"smooth";window.scrollTo({top:0,behavior:behavior});});window.addEventListener("scroll",updateVisibility,{passive:true});updateVisibility();})();';
if ($quizQuestions || $flashcards) {
    $extraJs .= 'initStudyModal('.($quizJson ?: '[]').','.($quizStatusJson ?: '{"attempts":[],"latest":null,"eligible":true}').','.$flashcardCount.','. $lessonId .','
        .json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT).','
        .json_encode([
            'quiz' => $savedOutputIds['quiz'] ?? 0,
            'flashcard' => $savedOutputIds['flashcard'] ?? 0,
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT).');';
}
if($microData!==null):?>
<script src="<?=$base?>assets/js/microlearning.js?v=<?=filemtime(__DIR__ . '/../assets/js/microlearning.js')?>"></script>
<?php endif;?>
<?php include __DIR__ . '/../includes/footer.php';?>
