<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(isset($_SESSION['user_id'])){header('Location: ../student/dashboard.php');exit;}
$publicPage='signup';
require __DIR__ . '/../config/db.php';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');
  $email=trim($_POST['email']??'');
  $pass=$_POST['password']??'';
  $conf=$_POST['confirm_password']??'';
  $website=trim($_POST['website']??'');
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){$error='Your session expired. Reload the page and try again.';}
  elseif($website!==''){$error='Your request could not be accepted.';}
  elseif(($_SESSION['register_last']??0)>time()-30){$error='Please wait a few seconds before trying again.';}
  elseif(!$name||!$email||!$pass){$error='Please fill in all fields.';}
  elseif(mb_strlen($name)<2){$error='Name must be at least 2 characters.';}
  elseif(mb_strlen($name)>100||strlen($email)>100){$error='Name and email must be 100 characters or fewer.';}
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Enter a valid email address.';}
  elseif(strlen($pass)<8){$error='Password must be at least 8 characters.';}
  elseif(strlen($pass)>72){$error='Password must be 72 characters or fewer.';}
  elseif($pass!==$conf){$error='Passwords do not match.';}
  else{
    $_SESSION['register_last']=time();
    $chk=$pdo->prepare("SELECT id FROM users WHERE email=?");$chk->execute([$email]);
    if($chk->rowCount()>0){$error='This email is already registered.';}
    else{
      $ins=$pdo->prepare("INSERT INTO users (name,email,password,profile_completed) VALUES (?,?,?,0)");
      $ins->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
      $success='Account created! You can now log in.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Create a free StudiMate account to organize board-exam review, practice with quizzes and flashcards, and track your progress.">
<meta name="robots" content="index,follow">
<link rel="icon" type="image/png" href="../assets/images/studimate-favicon.png?v=<?=filemtime(__DIR__ . '/../assets/images/studimate-favicon.png')?>">
<title>StudiMate | Sign Up</title>
<script src="../assets/js/theme.js?v=<?=filemtime(__DIR__ . '/../assets/js/theme.js')?>"></script>
<link rel="stylesheet" href="../assets/css/style.css?v=<?=filemtime(__DIR__ . '/../assets/css/style.css')?>">
<link rel="stylesheet" href="../assets/css/landing.css?v=<?=filemtime(__DIR__ . '/../assets/css/landing.css')?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="public-auth-shell">
  <?php $publicBase='../'; $publicPage='signup'; include __DIR__ . '/../includes/public_header.php'; ?>
  <div class="auth-page auth-main">
  <div class="auth-layout">
    <div class="auth-form-column">
      <div class="auth-card">
        <div class="brand-logo auth-form-brand" role="img" aria-label="StudiMate">
          <img class="brand-logo-light" src="../assets/images/studimate-logo-horizontal-light.png" alt="">
          <img class="brand-logo-dark" src="../assets/images/studimate-logo-horizontal-dark.png" alt="">
        </div>
        <div class="auth-card-title">Sign up</div>
        <div class="auth-card-sub" style="color:var(--text-mid)">Start your board-exam review journey</div>

        <?php if($error):?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($error)?></div>
        <?php endif;?>
        <?php if($success):?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i><?=htmlspecialchars($success)?></div>
        <?php endif;?>

        <form method="POST" id="registerForm" novalidate>
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
          <div style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden" aria-hidden="true">
            <label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Alex Johnson"
                   value="<?=htmlspecialchars($_POST['name']??'')?>" autocomplete="name">
            <div class="field-error"></div>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="alex@university.edu"
                   value="<?=htmlspecialchars($_POST['email']??'')?>" autocomplete="email">
            <div class="field-error"></div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div style="position:relative">
              <input type="password" name="password" id="pw" class="form-control" placeholder="••••••••"
                     autocomplete="new-password" oninput="checkStrength(this)">
              <button type="button" onclick="togglePw('pw',this)"
                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);font-size:0.85rem">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div style="margin-top:6px;height:4px;background:var(--border);border-radius:2px;overflow:hidden">
              <div id="pwBar" style="height:100%;width:0;border-radius:2px;transition:all 0.3s"></div>
            </div>
            <div id="pwLbl" style="font-size:0.68rem;color:var(--text-light);margin-top:2px;font-weight:600;padding-left:2px"></div>
            <div class="field-error"></div>
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <div style="position:relative">
              <input type="password" name="confirm_password" id="pw2" class="form-control" placeholder="••••••••" autocomplete="new-password">
              <button type="button" onclick="togglePw('pw2',this)"
                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);font-size:0.85rem">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div class="field-error"></div>
          </div>
          <button type="submit" class="btn btn-primary">Sign up</button>
        </form>
      </div>
    </div>
    <?php $publicBase='../'; include __DIR__ . '/../includes/auth_showcase.php'; ?>
  </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/auth-slideshow.js?v=<?=filemtime(__DIR__ . '/../assets/js/auth-slideshow.js')?>"></script>
</body></html>
