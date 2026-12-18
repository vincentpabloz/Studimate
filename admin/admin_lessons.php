<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/admin_helpers.php';
requireAdmin($pdo);
$base='../';

$q=trim((string)($_GET['q']??''));
$page=max(1,(int)($_GET['page']??1));
$perPage=20;
$like='%'.addcslashes($q,'%_\\').'%';
$where='(l.title LIKE ? OR s.subject_name LIKE ?)';
$params=[$like,$like];

$count=$pdo->prepare('SELECT COUNT(*) FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE '.$where);
$count->execute($params);
$totalLessons=(int)$count->fetchColumn();
$pages=max(1,(int)ceil($totalLessons/$perPage));
$page=min($page,$pages);
$offset=($page-1)*$perPage;

$list=$pdo->prepare("
  SELECT l.title,s.subject_name,l.uploaded_at,l.version,
    CASE WHEN EXISTS (SELECT 1 FROM documents d WHERE d.lesson_id=l.id) THEN 1 ELSE 0 END AS has_document,
    MAX(CASE WHEN st.type='explanation' THEN st.generated_at END) AS summary_latest_at,
    MAX(CASE WHEN st.type='explanation' AND st.source_version=l.version AND st.source_hash=l.content_hash THEN st.generated_at END) AS summary_current_at,
    MAX(CASE WHEN st.type='quiz' THEN st.generated_at END) AS quiz_latest_at,
    MAX(CASE WHEN st.type='quiz' AND st.source_version=l.version AND st.source_hash=l.content_hash THEN st.generated_at END) AS quiz_current_at,
    MAX(CASE WHEN st.type='flashcard' THEN st.generated_at END) AS flashcard_latest_at,
    MAX(CASE WHEN st.type='flashcard' AND st.source_version=l.version AND st.source_hash=l.content_hash THEN st.generated_at END) AS flashcard_current_at
  FROM lessons l
  JOIN subjects s ON s.id=l.subject_id
  LEFT JOIN study_tools st ON st.lesson_id=l.id
  WHERE $where
  GROUP BY l.id,l.title,s.subject_name,l.uploaded_at,l.version,l.content_hash
  ORDER BY l.uploaded_at DESC,l.id DESC
  LIMIT $perPage OFFSET $offset
");
$list->execute($params);
$lessons=$list->fetchAll();

$stats=$pdo->query("
  SELECT
    (SELECT COUNT(*) FROM lessons) AS total_lessons,
    (SELECT COUNT(DISTINCT st.lesson_id) FROM study_tools st
      JOIN lessons l ON l.id=st.lesson_id
      WHERE st.source_version=l.version AND st.source_hash=l.content_hash) AS generated_lessons,
    (SELECT COUNT(DISTINCT d.lesson_id) FROM documents d
      JOIN lessons l ON l.id=d.lesson_id) AS lessons_with_files,
    (SELECT COUNT(DISTINCT st.lesson_id) FROM study_tools st JOIN lessons l ON l.id=st.lesson_id
      WHERE st.type='explanation' AND st.source_version=l.version AND st.source_hash=l.content_hash) AS summaries,
    (SELECT COUNT(DISTINCT st.lesson_id) FROM study_tools st JOIN lessons l ON l.id=st.lesson_id
      WHERE st.type='quiz' AND st.source_version=l.version AND st.source_hash=l.content_hash) AS quizzes,
    (SELECT COUNT(DISTINCT st.lesson_id) FROM study_tools st JOIN lessons l ON l.id=st.lesson_id
      WHERE st.type='flashcard' AND st.source_version=l.version AND st.source_hash=l.content_hash) AS flashcards
")->fetch();

$fmt=fn($t)=>$t?date('M j, Y g:i A',strtotime($t)):'';
$th='text-align:left;padding:8px 10px;font-size:0.72rem;color:var(--text-light);text-transform:uppercase;letter-spacing:0.03em;border-bottom:1px solid var(--border)';
$td='padding:9px 10px;font-size:0.84rem;border-bottom:1px solid var(--border);vertical-align:top';
$qs=$q!==''?'&q='.urlencode($q):'';

$pageTitle='Lesson inventory | StudiMate Admin';
$topbarTitle='Lesson inventory';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<div class="page-body">
  <div class="admin-stats mb-4">
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['total_lessons']?></div><div class="analytics-stat-label">Lessons stored</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['generated_lessons']?></div><div class="analytics-stat-label">With current generated content</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['lessons_with_files']?></div><div class="analytics-stat-label">With uploaded files</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['summaries']?></div><div class="analytics-stat-label">Current summaries</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['quizzes']?></div><div class="analytics-stat-label">Current quizzes</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$stats['flashcards']?></div><div class="analytics-stat-label">Current flashcards</div></div>
  </div>

  <div class="card mb-4">
    <div class="card-header"><h3>Stored lessons</h3></div>
    <div class="card-body">
      <form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
        <input type="text" name="q" value="<?=htmlspecialchars($q,ENT_QUOTES,'UTF-8')?>" class="form-control" placeholder="Search lesson or subject" aria-label="Search lesson or subject" style="max-width:320px">
        <button type="submit" class="btn btn-primary btn-sm" style="width:auto"><i class="fas fa-search"></i> Search</button>
        <?php if($q!==''):?><a href="admin_lessons.php" class="btn btn-outline btn-sm" style="width:auto;text-decoration:none">Clear</a><?php endif;?>
      </form>

      <div style="overflow-x:auto">
      <table class="rtable" style="width:100%;border-collapse:collapse">
        <thead><tr>
          <th style="<?=$th?>">Lesson</th><th style="<?=$th?>">Subject</th><th style="<?=$th?>">Added</th>
          <th style="<?=$th?>">Uploaded file</th><th style="<?=$th?>">Summary</th><th style="<?=$th?>">Quiz</th><th style="<?=$th?>">Flashcards</th>
        </tr></thead>
        <tbody>
        <?php if(!$lessons):?>
          <tr><td colspan="7" style="<?=$td?>" class="text-muted">No lessons found<?=$q!==''?' for this search':' yet'?>.</td></tr>
        <?php endif;?>
        <?php foreach($lessons as $lesson):?>
          <tr>
            <td data-label="Lesson" style="<?=$td?>"><strong><?=htmlspecialchars($lesson['title'],ENT_QUOTES,'UTF-8')?></strong></td>
            <td data-label="Subject" style="<?=$td?>"><?=htmlspecialchars($lesson['subject_name'],ENT_QUOTES,'UTF-8')?></td>
            <td data-label="Added" style="<?=$td?>;white-space:nowrap"><?=htmlspecialchars($fmt($lesson['uploaded_at']),ENT_QUOTES,'UTF-8')?></td>
            <td data-label="Uploaded file" style="<?=$td?>"><?=$lesson['has_document']?'Yes':'No'?></td>
            <?php foreach(['summary'=>'Summary','quiz'=>'Quiz','flashcard'=>'Flashcards'] as $type=>$label):
              $current=$lesson[$type.'_current_at'];
              $latest=$lesson[$type.'_latest_at'];
              if($current){$status='Generated';$detail=$fmt($current);$badge='badge-success';}
              elseif($latest){$status='Out of date';$detail='';$badge='badge-blue';}
              else{$status='Not generated';$detail='';$badge='badge-blue';}
            ?>
            <td data-label="<?=$label?>" style="<?=$td?>"><span class="badge <?=$badge?>"><?=htmlspecialchars($status)?></span><?php if($detail):?><br><span class="text-muted"><?=htmlspecialchars($detail)?></span><?php endif;?></td>
            <?php endforeach;?>
          </tr>
        <?php endforeach;?>
        </tbody>
      </table>
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:0.82rem">
        <span class="text-muted"><?=$totalLessons?> lesson<?=$totalLessons===1?'':'s'?> Â· page <?=$page?> of <?=$pages?></span>
        <span>
          <?php if($page>1):?><a href="admin_lessons.php?page=<?=$page-1?><?=$qs?>" class="btn btn-outline btn-sm" style="width:auto;text-decoration:none">Previous</a><?php endif;?>
          <?php if($page<$pages):?><a href="admin_lessons.php?page=<?=$page+1?><?=$qs?>" class="btn btn-outline btn-sm" style="width:auto;text-decoration:none">Next</a><?php endif;?>
        </span>
      </div>
      <p class="text-sm text-muted" style="margin:12px 0 0">This inventory omits student identities, lesson text, quiz answers, and uploaded-file contents. â€œOut of dateâ€ means content was generated for an earlier lesson version.</p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';?>
