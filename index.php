<?php
require_once __DIR__ . '/includes/session_bootstrap.php';
if(isset($_SESSION['user_id'])){header('Location: '.((($_SESSION['user_role']??'')==='admin')?'admin/admin.php':'student/dashboard.php'));exit;}
require __DIR__ . '/config/db.php';
$showLogin=($_SERVER['REQUEST_METHOD']==='POST')
  ||isset($_GET['deactivated'])
  ||(($_GET['view']??'')==='login');
$publicPage=$showLogin?'login':'home';
$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$error='';
if(isset($_GET['deactivated']))$error='This account has been deactivated. Please contact the administrator.';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??'');
  $pass=$_POST['password']??'';
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){$error='Your session expired. Reload the page and try again.';}
  elseif(($_SESSION['login_lock_until']??0)>time()){
    $wait=(int)ceil(($_SESSION['login_lock_until']-time())/60);
    $error='Too many failed attempts. Try again in '.$wait.' minute'.($wait>1?'s':'').'.';
  }
  elseif(!$email||!$pass){$error='Please fill in all fields.';}
  else{
    $s=$pdo->prepare("SELECT * FROM users WHERE email=?");
    $s->execute([$email]);
    $user=$s->fetch();
    $temporaryPasswordMatches=$user
      &&!empty($user['temporary_password_hash'])
      &&!empty($user['temporary_password_expires_at'])
      &&strtotime($user['temporary_password_expires_at'])>time()
      &&hash_equals($user['temporary_password_hash'],hash('sha256',$pass));
    $passwordMatches=$user&&(password_verify($pass,$user['password'])||$temporaryPasswordMatches);
    if($passwordMatches&&$temporaryPasswordMatches&&(!array_key_exists('is_active',$user)||(int)$user['is_active'])){
      $consume=$pdo->prepare('UPDATE users SET temporary_password_hash=NULL, temporary_password_expires_at=NULL, must_change_password=1 WHERE id=? AND temporary_password_hash=? AND temporary_password_expires_at>NOW() AND must_change_password=0');
      $consume->execute([(int)$user['id'],hash('sha256',$pass)]);
      $passwordMatches=$consume->rowCount()===1;
    }
    if($passwordMatches&&array_key_exists('is_active',$user)&&!(int)$user['is_active']){
      $error='This account has been deactivated. Please contact the administrator.';
    }elseif($passwordMatches){
      session_regenerate_id(true); // prevent session fixation
      unset($_SESSION['login_fail'],$_SESSION['login_lock_until']);
      $_SESSION['user_id']=$user['id'];
      $_SESSION['user_name']=!empty($user['nickname'])?$user['nickname']:$user['name'];
      $_SESSION['user_email']=$user['email'];
      $_SESSION['user_role']=$user['role'];
      $_SESSION['password_change_required']=$temporaryPasswordMatches||(int)($user['must_change_password']??0)===1;
      try{$pdo->prepare('UPDATE users SET last_login_at=NOW() WHERE id=?')->execute([$user['id']]);}catch(PDOException $e){/* column not created yet */}
      $destination=$_SESSION['password_change_required']
        ?'auth/change_temporary_password.php'
        :($user['role']==='admin'
          ?'admin/admin.php'
          :'student/dashboard.php');
      header('Location: '.$destination);exit;
    }else{
      $_SESSION['login_fail']=($_SESSION['login_fail']??0)+1;
      if($_SESSION['login_fail']>=5){$_SESSION['login_lock_until']=time()+300;$_SESSION['login_fail']=0;}
      $error='Incorrect email or password.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= $showLogin ? 'Log in to your StudiMate study space.' : 'StudiMate brings board-exam study together in one place: organize lessons, practice with AI-powered quizzes and flashcards, and track your progress at your own pace.' ?>">
<meta name="robots" content="index,follow">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= $showLogin ? 'Log in to StudiMate' : 'StudiMate | Board-Exam Study, All in One Place' ?>">
<meta property="og:description" content="Organize lessons, create AI-powered study materials, and track your board-exam progress in one calm, focused study space.">
<?php $socialBaseUrl = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'); ?>
<?php $socialBasePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'); ?>
<meta property="og:image" content="<?=htmlspecialchars($socialBaseUrl . $socialBasePath . '/assets/images/studimate-logo-horizontal-light.png', ENT_QUOTES)?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $showLogin ? 'Log in to StudiMate' : 'StudiMate | Board-Exam Study, All in One Place' ?>">
<meta name="twitter:description" content="Organize lessons, create AI-powered study materials, and track your board-exam progress in one calm, focused study space.">
<meta name="twitter:image" content="<?=htmlspecialchars($socialBaseUrl . $socialBasePath . '/assets/images/studimate-logo-horizontal-light.png', ENT_QUOTES)?>">
<link rel="icon" type="image/png" href="assets/images/studimate-favicon.png?v=<?=filemtime(__DIR__ . '/assets/images/studimate-favicon.png')?>">
<title><?= $showLogin ? 'StudiMate | Log In' : 'StudiMate | Board-Exam Study, All in One Place' ?></title>
<script src="assets/js/theme.js?v=<?=filemtime(__DIR__ . '/assets/js/theme.js')?>"></script>
<link rel="stylesheet" href="assets/css/style.css?v=<?=filemtime(__DIR__ . '/assets/css/style.css')?>">
<link rel="stylesheet" href="assets/css/landing.css?v=<?=filemtime(__DIR__ . '/assets/css/landing.css')?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php if($showLogin): ?>
<div class="public-auth-shell">
  <?php $publicBase=''; include __DIR__ . '/includes/public_header.php'; ?>
  <div class="auth-page login-page auth-main">
  <div class="auth-layout">
    <div class="auth-form-column">
      <div class="auth-card">
        <div class="brand-logo auth-form-brand" role="img" aria-label="StudiMate">
          <img class="brand-logo-light" src="assets/images/studimate-logo-horizontal-light.png" alt="">
          <img class="brand-logo-dark" src="assets/images/studimate-logo-horizontal-dark.png" alt="">
        </div>
        <div class="auth-card-title">Welcome back!</div>
        <div class="auth-card-sub">Log in to your study dashboard</div>

        <?php if($error):?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?=htmlspecialchars($error)?></div>
        <?php endif;?>

        <form method="POST" action="index.php?view=login" id="loginForm" novalidate>
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="alex@university.edu"
                   value="<?=htmlspecialchars($_POST['email']??'')?>" autocomplete="email">
            <div class="field-error"></div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <div style="position:relative">
              <input type="password" name="password" id="pw" class="form-control" placeholder="••••••••" autocomplete="current-password">
              <button type="button" onclick="togglePw('pw',this)"
                style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);font-size:0.85rem">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div class="field-error"></div>
          </div>
          <div class="forgot-link"><a href="auth/forgot_password.php">Forgot password?</a></div>
          <button type="submit" class="btn btn-primary">Log In</button>
        </form>
      </div>
    </div>
    <?php $publicBase=''; include __DIR__ . '/includes/auth_showcase.php'; ?>
  </div>
  </div>
</div>
<?php else: ?>
<div class="public-landing">
  <?php $publicBase=''; include __DIR__ . '/includes/public_header.php'; ?>

  <main>
    <section class="landing-hero" id="home">
      <div class="landing-hero-inner">
        <div class="landing-hero-copy">
          <span class="landing-eyebrow"><span aria-hidden="true"></span>Your board-exam study space, all in one place</span>
          <h1>Get board-exam ready, <em>at your pace.</em></h1>
          <p>Keep your subjects and lessons organized, create summaries, microlearning, quizzes, and flashcards with AI, then follow your progress—all in one calm study space built around your pace.</p>
          <div class="landing-hero-actions">
            <a class="landing-button landing-button-primary" href="auth/register.php">Start studying <span aria-hidden="true">→</span></a>
            <a class="landing-button landing-button-secondary" href="#features">Explore features</a>
          </div>
          <div class="landing-benefits" aria-label="StudiMate benefits">
            <span><b aria-hidden="true">✓</b> Organized review</span>
            <span><b aria-hidden="true">✓</b> Focused practice</span>
            <span><b aria-hidden="true">✓</b> Room for life</span>
          </div>
        </div>

        <div class="study-preview" aria-label="Preview of the StudiMate study dashboard">
          <div class="study-preview-top">
            <span class="study-preview-status"><i aria-hidden="true"></i> Your board-review workspace</span>
            <span class="study-preview-tag">Preview</span>
          </div>
          <div class="study-preview-panel">
            <div class="study-preview-brand">
              <span class="study-preview-mark" aria-hidden="true">S</span>
              <strong>StudiMate</strong>
              <span>Board review</span>
            </div>
            <div class="study-preview-heading">
              <div><small>BOARD REVIEW</small><h2>Progress at a glance.</h2></div>
              <span class="study-preview-period">This week</span>
            </div>
            <div class="study-preview-stats">
              <div><span>Subjects</span><strong>04</strong></div>
              <div><span>Lessons</span><strong>18</strong></div>
              <div><span>Study streak</span><strong>07 <small>days</small></strong></div>
            </div>
            <div class="study-preview-chart">
              <div class="study-preview-chart-heading"><strong>Quiz progress</strong><span>Recent attempts</span></div>
              <div class="study-chart" aria-hidden="true">
                <i style="--bar-height:36%"></i><i style="--bar-height:49%"></i><i style="--bar-height:43%"></i>
                <i style="--bar-height:63%"></i><i style="--bar-height:58%"></i><i style="--bar-height:77%"></i>
                <i style="--bar-height:70%"></i><i style="--bar-height:92%"></i>
              </div>
              <div class="study-chart-labels" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
            </div>
            <div class="study-preview-subject">
              <span class="study-preview-subject-icon" aria-hidden="true">✦</span>
              <span><strong>Biology</strong><small>Cell structure · 6 lessons</small></span>
              <span class="study-preview-progress"><i></i></span>
              <b>78%</b>
            </div>
          </div>
          <p class="study-preview-note">Illustrative preview. Your workspace is personal to you.</p>
        </div>
      </div>
    </section>

    <section class="landing-features" id="features">
      <div class="landing-section-inner">
        <div class="landing-section-heading">
          <span class="landing-eyebrow">Prepare with a healthier rhythm</span>
          <h2>Focused board review, balanced with real life.</h2>
          <p>Build confidence through organized practice and steady progress, without treating every hour as study time.</p>
        </div>
        <div class="landing-feature-grid">
          <article class="landing-feature-card">
            <span class="landing-feature-number">01</span>
            <div class="landing-feature-icon" aria-hidden="true"><i class="fas fa-layer-group"></i></div>
            <h3>Organize your board review</h3>
            <p>Bring review subjects, lessons, and study materials together in one easy-to-follow workspace.</p>
          </article>
          <article class="landing-feature-card">
            <span class="landing-feature-number">02</span>
            <div class="landing-feature-icon" aria-hidden="true"><i class="fas fa-brain"></i></div>
            <h3>Practice for exam day</h3>
            <p>Turn review lessons into quizzes and flashcards to test your recall and reinforce key topics.</p>
          </article>
          <article class="landing-feature-card">
            <span class="landing-feature-number">03</span>
            <div class="landing-feature-icon" aria-hidden="true"><i class="fas fa-chart-line"></i></div>
            <h3>Keep a sustainable pace</h3>
            <p>See your quiz and study progress, choose what to revisit, and leave space for rest and daily life.</p>
          </article>
        </div>
        <a class="landing-button landing-button-light" href="auth/register.php">Create your free account <span aria-hidden="true">→</span></a>
      </div>
    </section>

    <section class="landing-terms" id="terms">
      <div class="landing-terms-inner">
        <span class="landing-eyebrow">Using StudiMate</span>
        <h2>Terms &amp; Conditions</h2>
        <p>Use StudiMate with your own account and keep your sign-in details private. Only upload or share study materials you have permission to use. Quizzes and other AI-generated study aids can make mistakes, so check important information against your course materials.</p>
        <p>StudiMate stores account details and learning activity, such as lessons and quiz results, to provide its study and progress features. By creating an account, you agree to use the service responsibly and follow your school’s applicable rules.</p>
      </div>
    </section>
  </main>
  <footer class="landing-footer">
    <a class="landing-footer-brand" href="#home">StudiMate</a>
    <span>Prepare with purpose. Make room for life.</span>
    <span><a href="privacy.php">Privacy Policy</a> &nbsp; <a href="terms.php">Terms &amp; Conditions</a></span>
  </footer>
</div>
<?php endif; ?>
<script src="assets/js/main.js"></script>
<?php if($showLogin): ?><script src="assets/js/auth-slideshow.js?v=<?=filemtime(__DIR__ . '/assets/js/auth-slideshow.js')?>"></script><?php endif; ?>
<div id="cookieBanner" hidden style="position:fixed;z-index:9999;left:16px;right:16px;bottom:16px;margin:auto;max-width:680px;padding:16px;border:1px solid #d9deec;border-radius:6px;background:#fff;color:#17203b;box-shadow:0 12px 40px rgba(15,23,42,.18);font-size:.82rem">
  <p style="margin:0 0 10px">StudiMate uses essential session storage and currently does not load analytics or advertising cookies. Optional analytics will only run after your consent.</p>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <button type="button" id="cookieAccept" class="btn btn-primary" style="min-height:40px">Accept optional cookies</button>
    <button type="button" id="cookieDecline" class="btn" style="min-height:40px">Decline</button>
    <a href="privacy.php" style="align-self:center;margin-left:auto">Privacy Policy</a>
  </div>
</div>
<script>
(() => {
  const key='studimate-cookie-consent';
  let consent=null;
  try { consent=localStorage.getItem(key); } catch (e) {}
  if(consent!==null) return;
  const banner=document.getElementById('cookieBanner');
  banner.hidden=false;
  const choose=value=>{
    try { localStorage.setItem(key,value); } catch (e) {}
    banner.hidden=true;
  };
  document.getElementById('cookieAccept').addEventListener('click',()=>choose('accepted'));
  document.getElementById('cookieDecline').addEventListener('click',()=>choose('declined'));
})();
</script>
</body></html>
