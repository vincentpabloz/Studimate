<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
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
    $major=is_string($_POST['major']??null)?trim($_POST['major']):'';
    if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){$msg='Your session expired. Reload the page and try again.';$msgType='danger';}
    elseif(!$name){$msg='Name cannot be empty.';$msgType='danger';}
    elseif(mb_strlen($nickname)>50){$msg='Nickname must be 50 characters or fewer.';$msgType='danger';}
    elseif(mb_strlen($major)>150){$msg='Major or program must be 150 characters or fewer.';$msgType='danger';}
    else{
      $upd=$pdo->prepare("UPDATE users SET name=?,nickname=?,university=?,major=? WHERE id=?");
      $upd->execute([$name,$nickname!==''?$nickname:null,$uni,$major,$uid]);
      $_SESSION['user_name']=$nickname!==''?$nickname:$name;
      $msg='Profile updated successfully!';
      $u['name']=$name;$u['nickname']=$nickname;$u['university']=$uni;$u['major']=$major;
    }
  }
}

$displayName=!empty($u['nickname'])?$u['nickname']:$u['name'];
$initial=strtoupper(substr($displayName,0,1));
$pageTitle='Profile | StudiMate';
$topbarTitle='Profile';
$topbarDescription='Manage your personal details and major or program information.';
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
      <div class="profile-sub"><?=htmlspecialchars((string)($u['major']??''),ENT_QUOTES,'UTF-8')?><?=(!empty($u['major'])&&!empty($u['university']))?' Â· ':''?><?=htmlspecialchars($u['university']??'',ENT_QUOTES,'UTF-8')?></div>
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
            <label for="profileMajor">Major / program</label>
            <div class="autocomplete-field" data-autocomplete>
              <input id="profileMajor" type="text" name="major" class="form-control form-control-flat"
                     data-autocomplete-input role="combobox" aria-autocomplete="list" aria-expanded="false"
                     aria-controls="majorProgramSuggestions" aria-haspopup="listbox" autocomplete="off"
                     value="<?=htmlspecialchars((string)($u['major']??''),ENT_QUOTES,'UTF-8')?>"
                     maxlength="150" placeholder="Enter your major or program">
              <button type="button" class="autocomplete-toggle" data-autocomplete-toggle
                      aria-label="Show major and program suggestions" aria-expanded="false">
                <i class="fas fa-chevron-down" aria-hidden="true"></i>
              </button>
              <div class="autocomplete-options" id="majorProgramSuggestions" role="listbox" hidden>
              <?php foreach(studimateMajorProgramSuggestions() as $program):?>
              <button type="button" class="autocomplete-option" role="option" aria-selected="false" data-autocomplete-option><?=htmlspecialchars($program,ENT_QUOTES,'UTF-8')?></button>
              <?php endforeach;?>
                <div class="autocomplete-empty" data-autocomplete-empty hidden>No matching suggestions</div>
              </div>
            </div>
            <small class="text-sm text-muted">Choose a suggestion or type another major or program.</small>
          </div>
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
