<?php
session_start();
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/course_helpers.php';
$uid=$_SESSION['user_id'];$base='../';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;

$user=$pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]);$u=$user->fetch();
if($u===false){
  $_SESSION=[];
  session_destroy();
  header('Location: ../index.php');
  exit;
}

$msg='';$msgType='success';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'';
  if($action==='update_profile'){
    $name=trim($_POST['name']??'');
    $nickname=trim($_POST['nickname']??'');
    $uni=trim($_POST['university']??'');
    $major=trim($_POST['major']??'');
    $course=is_string($_POST['course']??null)?trim($_POST['course']):'';
    $courseOther=is_string($_POST['course_other']??null)?trim($_POST['course_other']):'';
    if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){$msg='Your session expired. Reload the page and try again.';$msgType='danger';}
    elseif(!$name){$msg='Name cannot be empty.';$msgType='danger';}
    elseif(mb_strlen($nickname)>50){$msg='Nickname must be 50 characters or fewer.';$msgType='danger';}
    elseif(!isStudimateCourse($course)){$msg='Choose a valid board exam course.';$msgType='danger';}
    elseif(mb_strlen($courseOther)>150){$msg='Other course must be 150 characters or fewer.';$msgType='danger';}
    else{
      $savedCourseOther=$course==='Other'&&$courseOther!==''?$courseOther:null;
      $upd=$pdo->prepare("UPDATE users SET name=?,nickname=?,university=?,major=?,course=?,course_other=? WHERE id=?");
      $upd->execute([$name,$nickname!==''?$nickname:null,$uni,$major,$course,$savedCourseOther,$uid]);
      $_SESSION['user_name']=$nickname!==''?$nickname:$name;
      $msg='Profile updated successfully!';
      $u['name']=$name;$u['nickname']=$nickname;$u['university']=$uni;$u['major']=$major;$u['course']=$course;$u['course_other']=$savedCourseOther;
    }
  }
}

$displayName=!empty($u['nickname'])?$u['nickname']:$u['name'];
$initial=strtoupper(substr($displayName,0,1));
$pageTitle='Profile – StudiMate';
$topbarTitle='Profile';
$topbarDescription='Manage your personal details and course information.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-body" style="max-width:680px;margin:0 auto">

  <?php if($msg):?>
  <div class="alert alert-<?=$msgType?> mb-4"><i class="fas fa-<?=$msgType==='success'?'check-circle':'exclamation-circle'?>"></i><?=htmlspecialchars($msg)?></div>
  <?php endif;?>

  <!-- PROFILE TOP CARD -->
  <div class="profile-card-top">
    <div class="profile-avatar-lg"><?=$initial?></div>
    <div>
      <div class="profile-name"><?=htmlspecialchars($displayName)?></div>
      <div class="profile-sub"><?=htmlspecialchars(studimateCourseLabel((string)($u['course']??'Other'),$u['course_other']??null))?><?=($u['course']&&$u['university'])?' · ':''?><?=htmlspecialchars($u['university']??'')?></div>
      <div class="profile-active">Active</div>
    </div>
  </div>

  <!-- PERSONAL INFO -->
  <div class="card mb-4">
    <div class="card-header"><h3>Personal Info</h3></div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="update_profile">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" class="form-control form-control-flat"
                 value="<?=htmlspecialchars($u['name'])?>" required>
        </div>
        <div class="form-group">
          <label>Nickname</label>
          <input type="text" name="nickname" class="form-control form-control-flat"
                 value="<?=htmlspecialchars($u['nickname']??'')?>" maxlength="50">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control form-control-flat"
                 value="<?=htmlspecialchars($u['email'])?>" disabled
                 style="opacity:0.6;cursor:not-allowed">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label>University</label>
            <input type="text" name="university" class="form-control form-control-flat"
                   value="<?=htmlspecialchars($u['university']??'')?>" placeholder="e.g. PLMun">
          </div>
          <div class="form-group">
            <label>Major / program</label>
            <input type="text" name="major" class="form-control form-control-flat"
                   value="<?=htmlspecialchars($u['major']??'')?>" placeholder="e.g. Computer Science">
          </div>
        </div>
        <div class="form-group">
          <label for="profileCourse">Board exam course</label>
          <select id="profileCourse" name="course" class="form-control form-control-flat" required>
            <?php foreach(STUDIMATE_COURSES as $courseOption):?>
            <option value="<?=htmlspecialchars($courseOption,ENT_QUOTES,'UTF-8')?>" <?=($u['course']??'Other')===$courseOption?'selected':''?>><?=htmlspecialchars($courseOption,ENT_QUOTES,'UTF-8')?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="form-group">
          <label for="profileCourseOther">If you selected Other, specify your course</label>
          <input id="profileCourseOther" type="text" name="course_other" class="form-control form-control-flat" maxlength="150"
                 value="<?=htmlspecialchars($u['course_other']??'')?>">
        </div>
        <button type="submit" class="btn btn-primary btn-pill" style="width:auto;padding:10px 22px">Save Changes</button>
      </form>
    </div>
  </div>
  <a href="../auth/logout.php" class="btn btn-square" data-logout-confirm
     style="width:100%;background:#FEE2E2;color:#B91C1C;border:none;border-radius:var(--radius-sm);justify-content:center">
    <i class="fas fa-sign-out-alt"></i> Log Out
  </a>

</div>

<?php include __DIR__ . '/../includes/footer.php';?>
