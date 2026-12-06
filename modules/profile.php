<?php
session_start();
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require '../config/db.php';
require_once '../includes/course_helpers.php';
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
  if($action==='update_notifs'){
    $nr=isset($_POST['notif_reviews'])?1:0;
    $upd=$pdo->prepare("UPDATE users SET notif_reviews=? WHERE id=?");
    $upd->execute([$nr,$uid]);
    $msg='Notification settings saved.';
    $u['notif_reviews']=$nr;
  }
  if($action==='change_password'){
    $cur=$_POST['current_password']??'';
    $new=$_POST['new_password']??'';
    $conf=$_POST['confirm_new']??'';
    if(!password_verify($cur,$u['password'])){$msg='Current password is incorrect.';$msgType='danger';}
    elseif(strlen($new)<8){$msg='New password must be at least 8 characters.';$msgType='danger';}
    elseif($new!==$conf){$msg='Passwords do not match.';$msgType='danger';}
    else{
      $upd=$pdo->prepare("UPDATE users SET password=? WHERE id=?");
      $upd->execute([password_hash($new,PASSWORD_DEFAULT),$uid]);
      $msg='Password changed successfully!';
    }
  }
}

$displayName=!empty($u['nickname'])?$u['nickname']:$u['name'];
$initial=strtoupper(substr($displayName,0,1));
$pageTitle='Profile – StudiMate';
$topbarTitle='Profile';
include '../includes/header.php';
include '../includes/sidebar.php';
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
  <section class="profile-settings" aria-labelledby="profileSettingsTitle">
    <div class="profile-settings-heading">
      <h2 id="profileSettingsTitle">Settings</h2>
      <p>Explore the study tutorial and manage your appearance, notifications, and password.</p>
    </div>
  <div class="card mb-4 profile-tutorial-card">
    <div class="card-header"><h3>Getting Started</h3></div>
    <div class="card-body">
      <p class="text-sm text-muted profile-tutorial-intro">Follow a quick walkthrough to create a subject, add a lesson, and start studying.</p>
      <button type="button" class="profile-setup-trigger profile-tutorial-trigger" data-profile-tutorial-open aria-controls="profileTutorialDialog">
        <i class="fas fa-route" aria-hidden="true"></i>
        <span>
          <strong>Open the step-by-step tutorial</strong>
          <small>Learn how to add lessons and use your study tools</small>
        </span>
        <i class="fas fa-arrow-right profile-setup-trigger-arrow" aria-hidden="true"></i>
      </button>
    </div>
  </div>

  <dialog class="profile-setup-dialog profile-tutorial-dialog" id="profileTutorialDialog" aria-labelledby="profileTutorialTitle" aria-describedby="profileTutorialDescription">
    <div class="modal-header">
      <div>
        <h3 id="profileTutorialTitle">Your study workflow</h3>
        <p class="profile-setup-dialog-subtitle" id="profileTutorialDescription">Set up a subject, add a lesson, then choose how you want to study.</p>
      </div>
      <button type="button" class="modal-close" data-profile-tutorial-close aria-label="Close tutorial">
        <i class="fas fa-times" aria-hidden="true"></i>
      </button>
    </div>
    <div class="modal-body">
      <ol class="profile-tutorial-steps">
        <li>
          <span class="profile-tutorial-step-number" aria-hidden="true">1</span>
          <div>
            <h4>Create a subject</h4>
            <p>Go to <strong>Subjects</strong>, choose <strong>Add subject</strong>, enter a name, and save it.</p>
          </div>
        </li>
        <li>
          <span class="profile-tutorial-step-number" aria-hidden="true">2</span>
          <div>
            <h4>Add and save a lesson</h4>
            <p>Open your subject, select <strong>Add Lesson</strong>, enter a lesson title and content (or upload study material), then choose <strong>Save Lesson</strong>. Saving stores your lesson; it does not generate AI content.</p>
          </div>
        </li>
        <li class="profile-tutorial-choice-step">
          <span class="profile-tutorial-step-number" aria-hidden="true">3</span>
          <div>
            <h4>Choose how you want to study</h4>
            <div class="profile-tutorial-paths">
              <section class="profile-tutorial-path">
                <h5><i class="fas fa-book-open" aria-hidden="true"></i> Study your lesson</h5>
                <p>On your subject’s lesson list, select <strong>Study</strong> beside the lesson to open its Study page.</p>
              </section>
              <section class="profile-tutorial-path">
                <h5><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i> Generate study tools</h5>
                <p>Open <strong>AI Tools</strong>, select your lesson, choose one or more outputs — <strong>Summary</strong>, <strong>Quiz</strong>, or <strong>Flashcards</strong> — then select <strong>Generate</strong>.</p>
                <p>When generation finishes, choose <strong>Save to Subject</strong>. The saved output opens in Study; use its tabs to switch between your saved summary, quiz, and flashcards.</p>
              </section>
            </div>
          </div>
        </li>
      </ol>
    </div>
    <div class="modal-footer profile-tutorial-footer">
      <a class="btn btn-outline btn-pill" href="<?=$base?>modules/subjects.php">Go to Subjects</a>
      <a class="btn btn-primary btn-pill" href="<?=$base?>modules/ai_tools.php">Open AI Tools</a>
    </div>
  </dialog>

  <!-- APPEARANCE -->
  <div class="card mb-4">
    <div class="card-header"><h3>Appearance</h3></div>
    <div class="card-body">
      <p class="theme-palette-description">Choose a coordinated pastel accent palette. Your light or dark mode preference stays separate.</p>
      <div class="theme-palette-grid" role="group" aria-label="Color palette">
        <button type="button" class="theme-palette-option" data-theme-palette="blue" aria-pressed="false">
          <span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Blue Sky</span>
        </button>
        <button type="button" class="theme-palette-option" data-theme-palette="lavender" aria-pressed="false">
          <span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Lavender</span>
        </button>
        <button type="button" class="theme-palette-option" data-theme-palette="mint" aria-pressed="false">
          <span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Mint</span>
        </button>
        <button type="button" class="theme-palette-option" data-theme-palette="peach" aria-pressed="false">
          <span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Peach</span>
        </button>
        <button type="button" class="theme-palette-option" data-theme-palette="rose" aria-pressed="false">
          <span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Rose</span>
        </button>
      </div>
    </div>
  </div>

  <!-- NOTIFICATIONS -->
  <div class="card mb-4">
    <div class="card-header"><h3>Notifications</h3></div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="update_notifs">
        <div class="toggle-row">
          <div class="toggle-info">
            <h5>Review reminders</h5>
            <p>In-app alerts and daily email when a review is due</p>
          </div>
          <label class="toggle">
            <input type="checkbox" name="notif_reviews" <?=$u['notif_reviews']?'checked':''?> onchange="this.form.submit()">
            <span class="toggle-slider"></span>
          </label>
        </div>
      </form>
    </div>
  </div>

  <!-- CHANGE PASSWORD -->
  <div class="card mb-4">
    <div class="card-header"><h3>Change Password</h3></div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="change_password">
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" name="current_password" class="form-control form-control-flat" placeholder="••••••••">
        </div>
        <div class="form-group">
          <label>New Password</label>
          <input type="password" name="new_password" class="form-control form-control-flat" placeholder="Min 8 characters">
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_new" class="form-control form-control-flat" placeholder="Re-enter new password">
        </div>
        <button type="submit" class="btn btn-outline btn-pill btn-square" style="width:160px;border-radius:var(--radius-sm)">Update Password</button>
      </form>
    </div>
  </div>

  <div class="feedback-trigger-row">
    <button type="button" class="btn btn-primary btn-pill" data-feedback-open aria-haspopup="dialog" aria-controls="feedbackFormDialog">
      <i class="fas fa-paper-plane" aria-hidden="true"></i> Send feedback
    </button>
  </div>

  <dialog class="feedback-dialog feedback-form-dialog" id="feedbackFormDialog" role="dialog" aria-modal="true" aria-labelledby="feedbackFormTitle" aria-describedby="feedbackFormDescription">
    <div class="feedback-dialog-header">
      <span class="feedback-dialog-icon" aria-hidden="true"><i class="fas fa-comment-dots"></i></span>
      <div class="feedback-dialog-copy">
        <h2 id="feedbackFormTitle">Send us your feedback</h2>
        <p id="feedbackFormDescription">Your message goes straight to the admin.</p>
      </div>
      <button type="button" class="feedback-dialog-close" data-feedback-close aria-label="Close feedback form">
        <i class="fas fa-times" aria-hidden="true"></i>
      </button>
    </div>
    <form class="feedback-form" data-feedback-form data-api="feedback_api.php" data-csrf="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
        <div class="feedback-form-error" data-feedback-form-error role="alert" hidden></div>
        <div class="form-group">
          <label for="feedbackSubject">Subject <span aria-hidden="true">*</span></label>
          <input id="feedbackSubject" name="subject" type="text" class="form-control form-control-flat" maxlength="150" placeholder="Short summary" required aria-describedby="feedbackSubjectError">
          <p class="feedback-field-error" data-feedback-error="subject" id="feedbackSubjectError" hidden></p>
        </div>
        <div class="form-group">
          <label for="feedbackCategory">Category <span aria-hidden="true">*</span></label>
          <select id="feedbackCategory" name="category" class="form-control form-control-flat" required aria-describedby="feedbackCategoryError feedbackCategoryHelp">
            <option value="suggestion" selected>Suggestion</option>
            <option value="bug">Bug</option>
            <option value="complaint">Complaint</option>
            <option value="content_issue">Content issue</option>
            <option value="other">Other</option>
          </select>
          <p class="feedback-field-error" data-feedback-error="category" id="feedbackCategoryError" hidden></p>
          <small class="feedback-help" data-feedback-category-help id="feedbackCategoryHelp" hidden>Content issue is for wrong or unclear exam questions, answers, or reviewer materials.</small>
        </div>
        <div class="form-group">
          <label for="feedbackMessage">Message <span aria-hidden="true">*</span></label>
          <textarea id="feedbackMessage" name="message" class="form-control form-control-flat" rows="3" maxlength="5000" placeholder="Tell us more" required aria-describedby="feedbackMessageError"></textarea>
          <p class="feedback-field-error" data-feedback-error="message" id="feedbackMessageError" hidden></p>
        </div>
        <fieldset class="feedback-rating-fieldset">
          <legend>Rating <span class="feedback-optional">(optional)</span></legend>
          <div class="feedback-rating-picker" role="radiogroup" aria-label="Optional 1 to 5 star rating">
            <?php for($star=1;$star<=5;$star++):?>
            <label title="<?=$star?> star<?=$star===1?'':'s'?>">
              <input type="radio" name="rating" value="<?=$star?>">
              <span aria-hidden="true"><i class="fas fa-star"></i></span>
              <span class="sr-only"><?=$star?> star<?=$star===1?'':'s'?></span>
            </label>
            <?php endfor;?>
          </div>
          <p class="feedback-field-error" data-feedback-error="rating" hidden></p>
        </fieldset>
      <div class="feedback-dialog-actions">
        <button type="button" class="btn btn-outline btn-pill" data-feedback-close>Cancel</button>
        <button type="submit" class="btn btn-primary btn-pill" data-feedback-submit>Submit</button>
      </div>
    </form>
  </dialog>
  </section>

  <a href="../logout.php" class="btn btn-square" data-logout-confirm
     style="width:100%;background:#FEE2E2;color:#B91C1C;border:none;border-radius:var(--radius-sm);justify-content:center">
    <i class="fas fa-sign-out-alt"></i> Log Out
  </a>

</div>

<?php include '../includes/footer.php';?>
