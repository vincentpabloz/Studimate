<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header('Location: ../index.php');exit;}
require __DIR__ . '/../config/db.php';
$uid=(int)$_SESSION['user_id'];
$base='../';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;

$userQuery=$pdo->prepare('SELECT id,name,nickname,email,password,notif_reviews FROM users WHERE id=?');
$userQuery->execute([$uid]);
$user=$userQuery->fetch();
if(!$user){
  $_SESSION=[];
  session_destroy();
  header('Location: ../index.php');
  exit;
}

$message='';
$messageType='success';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){
    $message='Your session expired. Reload the page and try again.';
    $messageType='danger';
  }elseif(($_POST['action']??'')==='update_notifs'){
    $enabled=isset($_POST['notif_reviews'])?1:0;
    $update=$pdo->prepare('UPDATE users SET notif_reviews=? WHERE id=?');
    $update->execute([$enabled,$uid]);
    $user['notif_reviews']=$enabled;
    $message='Notification settings saved.';
  }elseif(($_POST['action']??'')==='change_password'){
    $current=is_string($_POST['current_password']??null)?$_POST['current_password']:'';
    $new=is_string($_POST['new_password']??null)?$_POST['new_password']:'';
    $confirmation=is_string($_POST['confirm_new']??null)?$_POST['confirm_new']:'';
    if(!password_verify($current,$user['password'])){
      $message='Current password is incorrect.';
      $messageType='danger';
    }elseif(strlen($new)<8){
      $message='New password must be at least 8 characters.';
      $messageType='danger';
    }elseif($new!==$confirmation){
      $message='Passwords do not match.';
      $messageType='danger';
    }else{
      $update=$pdo->prepare('UPDATE users SET password=? WHERE id=?');
      $update->execute([password_hash($new,PASSWORD_DEFAULT),$uid]);
      $message='Password changed successfully.';
    }
  }
}

$pageTitle='Settings | StudiMate';
$topbarTitle='Settings';
$topbarDescription='Manage your account, appearance, notifications, and password.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="page-body" style="max-width:680px;margin:0 auto">
  <?php if($message):?>
  <div class="alert alert-<?=$messageType?> mb-4"><i class="fas fa-<?=$messageType==='success'?'check-circle':'exclamation-circle'?>"></i><?=htmlspecialchars($message)?></div>
  <?php endif;?>

  <section class="profile-settings" aria-label="Settings">
    <div class="card mb-4 profile-tutorial-card">
      <div class="card-header"><h2>Getting Started</h2></div>
      <div class="card-body">
        <p class="text-sm text-muted profile-tutorial-intro">Follow these steps to create a subject, add a lesson, and generate study materials.</p>
        <button type="button" class="profile-setup-trigger profile-tutorial-trigger" data-profile-tutorial-open aria-controls="profileTutorialDialog">
          <i class="fas fa-route" aria-hidden="true"></i>
          <span>
            <strong>Open the step-by-step tutorial</strong>
            <small>Learn how to save lessons, generate study tools, and review them</small>
          </span>
          <i class="fas fa-arrow-right profile-setup-trigger-arrow" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <dialog class="profile-setup-dialog profile-tutorial-dialog" id="profileTutorialDialog" aria-labelledby="profileTutorialTitle" aria-describedby="profileTutorialDescription">
      <div class="modal-header">
        <div>
          <h2 id="profileTutorialTitle">Your study workflow</h2>
          <p class="profile-setup-dialog-subtitle" id="profileTutorialDescription">Create a subject, add lesson content, then generate and study saved materials.</p>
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
              <h3>Create a subject</h3>
              <p>Go to <strong>Subjects</strong>, choose <strong>Add Subject</strong>, enter a name, and save it.</p>
            </div>
          </li>
          <li>
            <span class="profile-tutorial-step-number" aria-hidden="true">2</span>
            <div>
              <h3>Add and save a lesson</h3>
              <p>Open your subject and select <strong>Add Lesson</strong>. Enter a title, then add notes or upload a PDF, DOCX, PPT, or PPTX file. Choose <strong>Save Lesson</strong> to save the lesson without generating materials. Choose <strong>Save and Generate</strong> to select one or more outputs: Summary, Microlearning, Quiz, or Flashcards. The lesson and selected outputs are saved, then the Study page opens.</p>
            </div>
          </li>
          <li>
            <span class="profile-tutorial-step-number" aria-hidden="true">3</span>
            <div>
              <h3>Open saved study materials</h3>
              <p>From the subject’s lesson list, select <strong>Study</strong> beside a lesson. Use the tabs to view its saved Summary, Quiz, and Flashcards. In the <strong>Microlearning</strong> tab, choose <strong>Open Microlearning</strong> to open saved units. This only opens existing units; it does not generate new ones.</p>
            </div>
          </li>
          <li class="profile-tutorial-choice-step">
            <span class="profile-tutorial-step-number" aria-hidden="true">4</span>
            <div>
              <h3>Generate materials later with AI Tools</h3>
              <div class="profile-tutorial-paths">
                <section class="profile-tutorial-path">
                  <h4><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i> Generate study tools</h4>
                  <p>Open <strong>AI Tools</strong>, select a lesson, choose one or more outputs — <strong>Summary</strong>, <strong>Microlearning</strong>, <strong>Quiz</strong>, or <strong>Flashcards</strong> — then select <strong>Generate</strong>.</p>
                  <p>Microlearning units save automatically. For a Summary, Quiz, or Flashcards, select <strong>Save to Subject</strong> to keep the generated output with the lesson, then open it from the Study page.</p>
                </section>
              </div>
            </div>
          </li>
        </ol>
      </div>
      <div class="modal-footer profile-tutorial-footer">
        <a class="btn btn-outline btn-pill" href="<?=$base?>student/subjects.php">Go to Subjects</a>
        <a class="btn btn-primary btn-pill" href="<?=$base?>student/ai_tools.php">Open AI Tools</a>
      </div>
    </dialog>

    <div class="card mb-4">
      <div class="card-header"><h2>Appearance</h2></div>
      <div class="card-body">
        <p class="theme-palette-description">Choose a coordinated pastel accent palette. Your light or dark mode preference stays separate.</p>
        <div class="theme-palette-grid" role="group" aria-label="Color palette">
          <button type="button" class="theme-palette-option" data-theme-palette="blue" aria-pressed="false"><span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span><span>Blue Sky</span></button>
          <button type="button" class="theme-palette-option" data-theme-palette="lavender" aria-pressed="false"><span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span><span>Lavender</span></button>
          <button type="button" class="theme-palette-option" data-theme-palette="mint" aria-pressed="false"><span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span><span>Mint</span></button>
          <button type="button" class="theme-palette-option" data-theme-palette="peach" aria-pressed="false"><span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span><span>Peach</span></button>
          <button type="button" class="theme-palette-option" data-theme-palette="rose" aria-pressed="false"><span class="theme-palette-swatches" aria-hidden="true"><i></i><i></i><i></i></span><span>Rose</span></button>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><h2>Notifications</h2></div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
          <input type="hidden" name="action" value="update_notifs">
          <div class="toggle-row">
            <div class="toggle-info">
              <h3>Review reminders</h3>
              <p>In-app alerts and daily email when a review is due</p>
            </div>
            <label class="toggle">
              <input type="checkbox" name="notif_reviews" <?=$user['notif_reviews']?'checked':''?> onchange="this.form.submit()">
              <span class="toggle-slider"></span>
            </label>
          </div>
        </form>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><h2>Change Password</h2></div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken,ENT_QUOTES,'UTF-8')?>">
          <input type="hidden" name="action" value="change_password">
          <div class="form-group">
            <label for="currentPassword">Current Password</label>
            <input id="currentPassword" type="password" name="current_password" class="form-control form-control-flat" autocomplete="current-password" required>
          </div>
          <div class="form-group">
            <label for="newPassword">New Password</label>
            <input id="newPassword" type="password" name="new_password" class="form-control form-control-flat" placeholder="Min 8 characters" autocomplete="new-password" minlength="8" required>
          </div>
          <div class="form-group">
            <label for="confirmNewPassword">Confirm New Password</label>
            <input id="confirmNewPassword" type="password" name="confirm_new" class="form-control form-control-flat" autocomplete="new-password" required>
          </div>
          <button type="submit" class="btn btn-outline btn-pill btn-square" style="width:160px;border-radius:var(--radius-sm)">Update Password</button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/../includes/footer.php';?>
