<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/page_layout.php';
require_once __DIR__ . '/../includes/performance_helpers.php';
require_once __DIR__ . '/../includes/course_helpers.php';
require_once __DIR__ . '/../includes/user_activity_helpers.php';
$uid=$_SESSION['user_id'];$base='../';

$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;

$colors=['#60A5FA','#34D399','#FB7185','#FBBF24','#A78BFA','#67E8F9','#F472B6','#FB923C'];
$icons=['fa-book-open','fa-calculator','fa-square-root-variable','fa-dna','fa-flask-vial','fa-atom','fa-brain','fa-laptop-code','fa-shield-halved','fa-chart-line','fa-scale-balanced','fa-landmark','fa-globe','fa-palette','fa-music','fa-heart-pulse'];

function capitalizeSubjectNameWords(string $name): string
{
  $capitalized=preg_replace_callback(
    '/(^|\s)(\p{L})/u',
    static function(array $matches): string {
      return $matches[1].mb_strtoupper($matches[2],'UTF-8');
    },
    $name
  );
  return $capitalized??$name;
}

$err='';$pageErr='';$openModal=(($_SERVER['REQUEST_METHOD']??'GET')==='GET'&&($_GET['add']??'')==='1')?'addSubjectModal':'';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'add';
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){
    $pageErr='Your session expired. Reload the page and try again.';
  }elseif($action==='archive'){
    $subjectId=filter_var($_POST['subject_id']??null,FILTER_VALIDATE_INT);
    if($subjectId===false||$subjectId===null||$subjectId<1){
      $pageErr='Select a valid subject to archive.';
    }else{
      $subjectQuery=$pdo->prepare('SELECT subject_name FROM subjects WHERE id=? AND user_id=? AND archived_at IS NULL');
      $subjectQuery->execute([$subjectId,$uid]);
      $subjectName=$subjectQuery->fetchColumn();
      if($subjectName===false){
        $pageErr='The selected subject was not found or is already archived.';
      }else{
        $pdo->beginTransaction();
        $archiveLessons=$pdo->prepare('UPDATE lessons SET archived_at=NOW() WHERE subject_id=?');
        $archiveLessons->execute([$subjectId]);
        $archiveSubject=$pdo->prepare('UPDATE subjects SET archived_at=NOW() WHERE id=? AND user_id=? AND archived_at IS NULL');
        $archiveSubject->execute([$subjectId,$uid]);
        if($archiveSubject->rowCount()!==1){
          $pdo->rollBack();
          $pageErr='The selected subject could not be archived.';
        }else{
          recordUserActivity($pdo,$uid,'archive','subject',(int)$subjectId,'Archived subject and its lessons: '.$subjectName);
          $pdo->commit();
          header('Location: subjects.php?archived=1');exit;
        }
      }
    }
  }elseif($action==='delete'){
    $subjectId=filter_var($_POST['subject_id']??null,FILTER_VALIDATE_INT);
    if($subjectId===false||$subjectId===null||$subjectId<1){
      $pageErr='Select a valid subject to delete.';
    }else{
      $nameQuery=$pdo->prepare('SELECT subject_name FROM subjects WHERE id=? AND user_id=? AND archived_at IS NULL');
      $nameQuery->execute([$subjectId,$uid]);
      $subjectName=$nameQuery->fetchColumn();
      if($subjectName===false){
        $pageErr='The selected subject was not found or could not be deleted.';
      }else{
        $pdo->beginTransaction();
        $del=$pdo->prepare('DELETE FROM subjects WHERE id=? AND user_id=? AND archived_at IS NULL LIMIT 1');
        $del->execute([$subjectId,$uid]);
        if($del->rowCount()!==1){
          $pdo->rollBack();
          $pageErr='The selected subject was not found or could not be deleted.';
        }else{
          recordUserActivity($pdo,$uid,'delete','subject',(int)$subjectId,'Deleted subject: '.$subjectName);
          $pdo->commit();
        }
      }
      if(!$pageErr){
        header("Location: subjects.php?deleted=1");exit;
      }
    }
  }elseif($action==='update'){
    $id=(int)($_POST['subject_id']??0);
    $cur=$pdo->prepare("SELECT * FROM subjects WHERE id=? AND user_id=? AND archived_at IS NULL");
    $cur->execute([$id,$uid]);$current=$cur->fetch();
    $name=trim($_POST['subject_name']??'');
    $code=trim($_POST['subject_code']??'');
    if(!$current){$pageErr='Subject not found.';}
    elseif($name===''){$pageErr='Subject name is required.';}
    elseif(mb_strlen($name)>150||mb_strlen($code)>50){$pageErr='Subject name or code is too long.';}
    else{
      $color=in_array($_POST['color']??'',$colors,true)?$_POST['color']:$current['color'];
      $icon=in_array($_POST['icon']??'',$icons,true)?$_POST['icon']:$current['icon'];
      $dup=$pdo->prepare("SELECT id FROM subjects WHERE user_id=? AND subject_name=? AND id<>?");
      $dup->execute([$uid,$name,$id]);
      if($dup->fetch()){$pageErr='You already have a subject with that name.';}
      else{
        $upd=$pdo->prepare("UPDATE subjects SET subject_name=?,subject_code=?,color=?,icon=? WHERE id=? AND user_id=? AND archived_at IS NULL");
        $upd->execute([$name,$code,$color,$icon,$id,$uid]);
        recordUserActivity($pdo,$uid,'update','subject',$id,'Updated subject: '.$name);
        header("Location: subjects.php?updated=1");exit;
      }
    }
  }else{
    $name=capitalizeSubjectNameWords(trim($_POST['subject_name']??''));
    $code=trim($_POST['subject_code']??'');
    $color=in_array($_POST['color']??'',$colors,true)?$_POST['color']:$colors[0];
    $icon=in_array($_POST['icon']??'',$icons,true)?$_POST['icon']:$icons[0];
    if(!$name){$err='Subject name is required.';}
    elseif(mb_strlen($name)>150||mb_strlen($code)>50){$err='Subject name or code is too long.';}
    else{
      $chk=$pdo->prepare("SELECT id FROM subjects WHERE user_id=? AND subject_name=? LIMIT 1");
      $chk->execute([$uid,$name]);
      if($chk->fetchColumn()!==false){$err='You already have a subject with that name.';}
      else{
        ensureStudiMatePerformanceIndexes($pdo);
        $ins=$pdo->prepare("INSERT INTO subjects (user_id,subject_name,subject_code,color,icon) VALUES (?,?,?,?,?)");
        $ins->execute([$uid,$name,$code,$color,$icon]);
        $newSubjectId=(int)$pdo->lastInsertId();
        recordUserActivity($pdo,$uid,'create','subject',$newSubjectId,'Created subject: '.$name);
        header("Location: subjects.php?added=".$newSubjectId);exit;
      }
    }
    if($err)$openModal='addSubjectModal';
  }
}

$stmt=$pdo->prepare("
  SELECT s.*,
    (SELECT COUNT(*) FROM lessons l WHERE l.subject_id=s.id AND l.archived_at IS NULL) as lesson_count,
    COALESCE((
      SELECT ROUND(AVG((qr.score/qr.total)*100))
      FROM quiz_results qr
      JOIN lessons l ON l.id=qr.lesson_id
      WHERE l.subject_id=s.id AND l.archived_at IS NULL AND qr.user_id=s.user_id
    ),0) as avg_pct,
    (
      SELECT MAX(qr.taken_at)
      FROM quiz_results qr
      JOIN lessons l ON l.id=qr.lesson_id
      WHERE l.subject_id=s.id AND l.archived_at IS NULL AND qr.user_id=s.user_id
    ) as last_activity
  FROM subjects s
  WHERE s.user_id=? AND s.archived_at IS NULL
  ORDER BY s.created_at DESC,s.id DESC
");
$stmt->execute([$uid]);$subjects=$stmt->fetchAll();
$newSubjectId=isset($_GET['added'])?(int)$_GET['added']:0;

$pageTitle='Subjects - StudiMate';
$topbarTitle='StudiMate';
$topbarDescription='Keep your subjects, lessons, and study materials organized in one place.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <div class="subjects-toolbar">
    <div class="subjects-heading">
      <h2>Subjects</h2>
      <p><?=count($subjects)?> subject<?=count($subjects)===1?'':'s'?> · pick one to keep studying</p>
    </div>
    <div class="subjects-controls">
      <button class="btn btn-primary subjects-new-button" type="button" data-open-subject-modal>
        <i class="fas fa-plus" aria-hidden="true"></i> New subject
      </button>
    </div>
  </div>
<?php $subjectsBanner=ob_get_clean();ob_start();?>
  <?php if(isset($_GET['added'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-check-circle"></i>Subject added!</div>
  <?php endif;?>
  <?php if(isset($_GET['updated'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-check-circle"></i>Subject updated!</div>
  <?php endif;?>
  <?php if(isset($_GET['archived'])):?>
  <div class="alert alert-success mb-4"><i class="fas fa-box-archive"></i>Subject and its lessons moved to Archive.</div>
  <?php endif;?>
  <?php if($pageErr):?>
  <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($pageErr)?></div>
  <?php endif;?>
  <?php if(isset($_GET['deleted'])):?>
  <div class="alert alert-danger mb-4"><i class="fas fa-trash"></i>Subject deleted.</div>
  <?php endif;?>

  <div class="subjects-controls">
    <label class="subjects-search">
      <i class="fas fa-search" aria-hidden="true"></i>
      <input type="search" id="subjectSearch" placeholder="Search subjects" aria-label="Search subjects">
    </label>
    <button type="button" class="subjects-sort-toggle" id="subjectSort"
      data-sort="recent" aria-label="Sort subjects: Recent" title="Sort: Recent">
      <i class="fas fa-clock" aria-hidden="true"></i>
    </button>
    <button type="button" class="subjects-view-toggle" id="subjectViewToggle"
      aria-label="Switch to list view" aria-pressed="false" title="Switch to list view">
      <i class="fas fa-list" aria-hidden="true"></i>
    </button>
  </div>

  <div class="subjects-grid">
    <?php
    foreach($subjects as $i=>$s):
      $pct=(int)$s['avg_pct'];
      $icon=studimateTitleIconClass((string)$s['subject_name']);
      $timeAgo='';
      if($s['last_activity']){
        $diff=time()-strtotime($s['last_activity']);
        $timeAgo=$diff<86400?'today':($diff<172800?'yesterday':date('M d',strtotime($s['last_activity'])));
      }
    ?>
    <article class="subject-card<?=$newSubjectId===(int)$s['id']?' subject-card-new':''?>" data-subject-card
      data-name="<?=htmlspecialchars(mb_strtolower($s['subject_name']),ENT_QUOTES)?>"
      data-progress="<?=$pct?>" data-created="<?=htmlspecialchars((string)strtotime($s['created_at']??''),ENT_QUOTES)?>"
      style="--subject-color:<?=htmlspecialchars($s['color'],ENT_QUOTES)?>">
      <div class="subject-card-body">
        <div class="subject-card-row">
          <div class="subject-card-icon" aria-hidden="true"><i class="fas <?=$icon?>"></i></div>
          <div class="subject-card-actions">
            <details class="subject-card-menu">
              <summary class="subject-card-menu-toggle" aria-label="Actions for <?=htmlspecialchars($s['subject_name'],ENT_QUOTES)?>" title="Subject actions">
                <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
              </summary>
              <div class="subject-card-menu-panel">
                <button type="button" class="subject-card-menu-item" onclick="openEditSubject(this); this.closest('details').open=false"
                  data-id="<?=(int)$s['id']?>" data-name="<?=htmlspecialchars($s['subject_name'])?>"
                  data-code="<?=htmlspecialchars($s['subject_code']??'')?>" data-icon="<?=htmlspecialchars($icon)?>"
                  data-color="<?=htmlspecialchars($s['color'])?>"
                  aria-label="Edit <?=htmlspecialchars($s['subject_name'],ENT_QUOTES)?>" title="Edit subject">
                  <i class="fas fa-pen" aria-hidden="true"></i><span>Edit</span>
                </button>
                <form method="POST" action="subjects.php" onsubmit="return confirm('Archive <?=htmlspecialchars(addslashes($s['subject_name']))?> and all its lessons? You can restore them from History.');">
                  <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
                  <input type="hidden" name="action" value="archive">
                  <input type="hidden" name="subject_id" value="<?=(int)$s['id']?>">
                  <button type="submit" class="subject-card-menu-item" aria-label="Archive <?=htmlspecialchars($s['subject_name'],ENT_QUOTES)?>" title="Archive subject and lessons">
                    <i class="fas fa-box-archive" aria-hidden="true"></i><span>Archive</span>
                  </button>
                </form>
                <form method="POST" action="subjects.php" class="subject-delete-form"
                      data-confirm-message="<?=htmlspecialchars('Delete "'.$s['subject_name'].'"? This removes only this subject and its lessons.',ENT_QUOTES,'UTF-8')?>">
                  <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="subject_id" value="<?=(int)$s['id']?>">
                  <button type="submit" class="subject-card-menu-item subject-delete-button"
                          aria-label="Delete <?=htmlspecialchars($s['subject_name'],ENT_QUOTES)?>" title="Delete subject">
                    <i class="fas fa-trash" aria-hidden="true"></i><span>Delete</span>
                  </button>
                </form>
              </div>
            </details>
          </div>
        </div>
        <h3 class="subject-card-name"><?=htmlspecialchars($s['subject_name']==='PHOTHOSYSNTEHIS'?'Photosynthesis':(string)$s['subject_name'])?></h3>
        <div class="subject-card-topics">
          <?=$s['lesson_count']?> lesson<?=$s['lesson_count']!=1?'s':''?>
          <span aria-hidden="true">·</span>
          <?=$timeAgo?'Studied '.htmlspecialchars($timeAgo):'Not started'?>
        </div>
        <div class="subject-card-progress-heading">
          <span>Progress</span>
          <strong><?=$pct?>%</strong>
        </div>
        <div class="subject-card-progress" role="progressbar" aria-label="<?=htmlspecialchars($s['subject_name'])?> progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?=$pct?>">
          <div class="subject-card-fill" style="width:<?=$pct?>%"></div>
        </div>
        <div class="subject-card-links">
          <?php if($s['lesson_count']):?>
          <a class="subject-card-action" href="lessons.php?subject_id=<?=(int)$s['id']?>">Continue</a>
          <?php endif;?>
          <a class="subject-card-action" href="lessons.php?subject_id=<?=(int)$s['id']?>&amp;add=1">Add Lesson</a>
        </div>
      </div>
    </article>
    <?php endforeach;?>
  </div>
  <p class="subjects-no-results" id="subjectsNoResults" <?=empty($subjects)?'':'hidden'?>>
    <?=empty($subjects)?'No subjects yet. Add your first subject to get started.':'No subjects match your search.'?>
  </p>
<?php
$subjectsContent=ob_get_clean();
renderModulePageLayout([
  'banner'=>$subjectsBanner,
  'content'=>$subjectsContent,
],'subjects-page-body');
?>

<!-- ADD MODAL -->
<div class="modal-overlay <?=$openModal==='addSubjectModal'?'open':''?>" id="addSubjectModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>New Subject</h3>
      <button class="modal-close" type="button" data-close-subject-modal><i class="fas fa-times"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
      <input type="hidden" name="action" value="add">
      <div class="modal-body">
        <?php if($err):?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($err)?></div>
        <?php endif;?>
        <div class="form-group">
          <label>Subject Name *</label>
          <input type="text" id="addSubjectName" name="subject_name" class="form-control form-control-flat"
                 placeholder="e.g. Mathematics" required maxlength="150">
        </div>
        <div class="form-group">
          <label>Subject Code <span style="color:var(--text-light);font-weight:400">(optional)</span></label>
          <input type="text" name="subject_code" class="form-control form-control-flat"
                 placeholder="e.g. MATH 101" maxlength="50">
        </div>
        <div class="form-group">
          <label>Icon</label>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px" id="iconPicker">
            <?php foreach($icons as $ii=>$ic):?>
            <span onclick="selectIcon(this,'<?=$ic?>')"
              style="font-size:1.15rem;cursor:pointer;padding:7px;border-radius:var(--radius);border:2px solid transparent;transition:all 0.15s;<?=$ii===0?'border-color:var(--primary);background:var(--primary-light)':''?>"
              data-icon="<?=$ic?>"><i class="fas <?=$ic?>" aria-hidden="true"></i></span>
            <?php endforeach;?>
          </div>
          <input type="hidden" name="icon" id="iconInput" value="<?=$icons[0]?>">
        </div>
        <div class="form-group">
          <label>Color</label>
          <div style="display:flex;gap:8px;margin-top:6px;flex-wrap:wrap">
            <?php foreach($colors as $ci=>$c):?>
            <span class="color-chip <?=$ci===0?'selected':''?>" data-color="<?=$c?>"
                  style="background:<?=$c?>;width:22px;height:22px"></span>
            <?php endforeach;?>
          </div>
          <input type="hidden" name="color" id="colorInput" value="<?=$colors[0]?>">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline btn-pill btn-sm" onclick="closeModal('addSubjectModal')">Cancel</button>
        <button type="submit" class="btn btn-primary btn-pill btn-sm" style="width:auto;padding:9px 20px">
          <i class="fas fa-plus"></i> Add Subject
        </button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<style>
.edit-color-chip{width:22px;height:22px;border-radius:50%;display:inline-block;border:2px solid transparent;cursor:pointer;transition:var(--transition)}
.edit-color-chip.selected{border-color:var(--text-dark);transform:scale(1.2)}
</style>
<div class="modal-overlay" id="editSubjectModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Edit Subject</h3>
      <button class="modal-close" onclick="closeModal('editSubjectModal')"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="subject_id" id="editSubjectId" value="">
      <div class="modal-body">
        <div class="form-group">
          <label>Subject Name *</label>
          <input type="text" name="subject_name" id="editName" class="form-control form-control-flat" required maxlength="150">
        </div>
        <div class="form-group">
          <label>Subject Code <span style="color:var(--text-light);font-weight:400">(optional)</span></label>
          <input type="text" name="subject_code" id="editCode" class="form-control form-control-flat" maxlength="50">
        </div>
        <div class="form-group">
          <label>Icon</label>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px" id="editIconPicker">
            <?php foreach($icons as $ic):?>
            <span onclick="selectEditIcon('<?=$ic?>')" data-icon="<?=$ic?>"
              style="font-size:1.15rem;cursor:pointer;padding:7px;border-radius:var(--radius);border:2px solid transparent;transition:all 0.15s"><i class="fas <?=$ic?>" aria-hidden="true"></i></span>
            <?php endforeach;?>
          </div>
          <input type="hidden" name="icon" id="editIconInput" value="">
        </div>
        <div class="form-group">
          <label>Color</label>
          <div style="display:flex;gap:8px;margin-top:6px;flex-wrap:wrap" id="editColorPicker">
            <?php foreach($colors as $c):?>
            <span class="edit-color-chip" data-color="<?=$c?>" style="background:<?=$c?>" onclick="selectEditColor('<?=$c?>')"></span>
            <?php endforeach;?>
          </div>
          <input type="hidden" name="color" id="editColorInput" value="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline btn-pill btn-sm" onclick="closeModal('editSubjectModal')">Cancel</button>
        <button type="submit" class="btn btn-primary btn-pill btn-sm" style="width:auto;padding:9px 20px">
          <i class="fas fa-save"></i> Save Changes
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function selectIcon(el,icon){
  document.querySelectorAll('#iconPicker span').forEach(s=>{
    s.style.borderColor='transparent';s.style.background='transparent';
  });
  el.style.borderColor='var(--primary)';el.style.background='var(--primary-light)';
  document.getElementById('iconInput').value=icon;
}
function capitalizeSubjectWords(value){
  return value.replace(/(^|\s)(\p{L})/gu,(_,space,letter)=>space+letter.toUpperCase());
}
function subjectTitleIcon(title){
  const value=String(title||'').toLowerCase();
  const rules=[
    ['fa-brain',['psychology','psych','mental','behavior','neuroscience','cognitive']],
    ['fa-square-root-variable',['math','mathematics','algebra','geometry','calculus','statistics','trigonometry','equation','arithmetic']],
    ['fa-dna',['biology','biolog','photosynthesis','genetics','anatomy','botany','zoology','cell']],
    ['fa-flask-vial',['chemistry','chemical','organic','biochemistry','laboratory','experiment']],
    ['fa-atom',['physics','physical','mechanics','electricity','quantum','astronomy']],
    ['fa-shield-halved',['cyber','security','network','hacking','information technology','technology']],
    ['fa-laptop-code',['computer','programming','coding','software','data','algorithm','it']],
    ['fa-chart-line',['economics','finance','accounting','erp','business','management','marketing','analytics']],
    ['fa-scale-balanced',['law','legal','jurisprudence','criminal','criminology','constitution','ethics']],
    ['fa-landmark',['history','political','government','social studies','civics','geography','world']],
    ['fa-globe',['geography','earth','environment','international','world']],
    ['fa-heart-pulse',['health','medical','medicine','nursing','first aid','nutrition']],
    ['fa-palette',['art','arts','drawing','painting','design','creativity','visual']],
    ['fa-music',['music','musical','rhythm','instrument']],
    ['fa-book-open',['english','literature','reading','writing','grammar','language','literacy']],
    ['fa-graduation-cap',['education','teaching','pedagogy','elementary','secondary','school']]
  ];
  for(const [icon,keywords] of rules){
    if(keywords.some(keyword=>value.includes(keyword)))return icon;
  }
  return 'fa-book-open';
}
function applyAutomaticSubjectIcon(title,pickerSelector,inputSelector){
  const icon=subjectTitleIcon(title);
  const picker=document.querySelector(pickerSelector);
  const input=document.querySelector(inputSelector);
  if(!picker||!input)return;
  picker.querySelectorAll('span[data-icon]').forEach(option=>{
    const selected=option.dataset.icon===icon;
    option.style.borderColor=selected?'var(--primary)':'transparent';
    option.style.background=selected?'var(--primary-light)':'transparent';
  });
  input.value=icon;
}
const addSubjectName=document.getElementById('addSubjectName');
addSubjectName.addEventListener('input',()=>{
  const current=addSubjectName.value;
  const start=addSubjectName.selectionStart;
  const end=addSubjectName.selectionEnd;
  const capitalized=capitalizeSubjectWords(current);
  if(capitalized===current)return;
  addSubjectName.value=capitalized;
  addSubjectName.setSelectionRange(
    capitalizeSubjectWords(current.slice(0,start)).length,
    capitalizeSubjectWords(current.slice(0,end)).length
  );
});
addSubjectName.addEventListener('input',()=>{
  applyAutomaticSubjectIcon(addSubjectName.value,'#iconPicker','#iconInput');
});
function selectEditIcon(icon){
  document.querySelectorAll('#editIconPicker span').forEach(s=>{
    const on=s.dataset.icon===icon;
    s.style.borderColor=on?'var(--primary)':'transparent';
    s.style.background=on?'var(--primary-light)':'transparent';
  });
  document.getElementById('editIconInput').value=icon;
}
function selectEditColor(color){
  document.querySelectorAll('#editColorPicker .edit-color-chip').forEach(c=>c.classList.toggle('selected',c.dataset.color===color));
  document.getElementById('editColorInput').value=color;
}
const editSubjectName=document.getElementById('editName');
if(editSubjectName){
  editSubjectName.addEventListener('input',()=>{
    applyAutomaticSubjectIcon(editSubjectName.value,'#editIconPicker','#editIconInput');
  });
}
function openEditSubject(btn){
  document.getElementById('editSubjectId').value=btn.dataset.id;
  document.getElementById('editName').value=btn.dataset.name;
  document.getElementById('editCode').value=btn.dataset.code;
  applyAutomaticSubjectIcon(btn.dataset.name,'#editIconPicker','#editIconInput');
  selectEditColor(btn.dataset.color);
  openModal('editSubjectModal');
}
const requestedEditSubject=new URLSearchParams(window.location.search).get('edit_subject');
if(requestedEditSubject){
  document.addEventListener('DOMContentLoaded',()=>{
    const editButton=[...document.querySelectorAll('.subject-card-menu-item[data-id]')]
      .find(button=>button.dataset.id===requestedEditSubject);
    if(editButton)openEditSubject(editButton);
  });
}
const subjectGrid=document.querySelector('.subjects-grid');
const subjectSearch=document.getElementById('subjectSearch');
const subjectSort=document.getElementById('subjectSort');
const subjectNoResults=document.getElementById('subjectsNoResults');
const subjectViewToggle=document.getElementById('subjectViewToggle');
const subjectSortModes=[
  {value:'recent',label:'Recent',icon:'fa-clock'},
  {value:'name',label:'Name A-Z',icon:'fa-sort-alpha-down'},
  {value:'progress',label:'Progress',icon:'fa-chart-line'}
];
subjectSort.addEventListener('click',()=>{
  const current=subjectSortModes.findIndex(mode=>mode.value===subjectSort.dataset.sort);
  const next=subjectSortModes[(current+1)%subjectSortModes.length];
  subjectSort.dataset.sort=next.value;
  subjectSort.setAttribute('aria-label','Sort subjects: '+next.label);
  subjectSort.title='Sort: '+next.label;
  subjectSort.querySelector('i').className='fas '+next.icon;
  updateSubjectCards();
});
subjectViewToggle.addEventListener('click',()=>{
  const isListView=subjectGrid.classList.toggle('is-list-view');
  const nextView=isListView?'grid':'list';
  subjectViewToggle.setAttribute('aria-pressed',String(isListView));
  subjectViewToggle.setAttribute('aria-label','Switch to '+nextView+' view');
  subjectViewToggle.title='Switch to '+nextView+' view';
  subjectViewToggle.querySelector('i').className='fas '+(isListView?'fa-th-large':'fa-list');
});
function updateSubjectCards(){
  const cards=[...document.querySelectorAll('[data-subject-card]')];
  const query=subjectSearch.value.trim().toLocaleLowerCase();
  cards.forEach(card=>{card.hidden=!card.dataset.name.includes(query);});
  cards.sort((a,b)=>{
    if(subjectSort.dataset.sort==='name')return a.dataset.name.localeCompare(b.dataset.name);
    if(subjectSort.dataset.sort==='progress')return Number(b.dataset.progress)-Number(a.dataset.progress);
    return Number(b.dataset.created)-Number(a.dataset.created);
  }).forEach(card=>subjectGrid.appendChild(card));
  subjectNoResults.hidden=cards.some(card=>!card.hidden)||(!query&&cards.length===0);
  subjectNoResults.textContent=query?'No subjects match your search.':'No subjects yet. Add your first subject to get started.';
}
subjectSearch.addEventListener('input',updateSubjectCards);
const addSubjectModal=document.getElementById('addSubjectModal');
document.querySelectorAll('[data-open-subject-modal]').forEach(button=>{
  button.addEventListener('click',()=>addSubjectModal.classList.add('open'));
});
document.querySelector('[data-close-subject-modal]').addEventListener('click',()=>addSubjectModal.classList.remove('open'));
addSubjectModal.addEventListener('click',event=>{
  if(event.target===addSubjectModal)addSubjectModal.classList.remove('open');
});
if(new URLSearchParams(window.location.search).has('added')){
  subjectSearch.value='';
  subjectSort.dataset.sort='recent';
  subjectSort.setAttribute('aria-label','Sort subjects: Recent');
  subjectSort.title='Sort: Recent';
  subjectSort.querySelector('i').className='fas fa-clock';
  updateSubjectCards();
}
</script>

<?php include __DIR__ . '/../includes/footer.php';?>