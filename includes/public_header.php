<header class="landing-header">
  <div class="landing-header-inner">
    <a class="landing-brand" href="<?= htmlspecialchars(($publicBase ?? '') . 'index.php#home') ?>" aria-label="StudiMate home">
      <div class="brand-logo" role="img" aria-label="StudiMate">
        <img class="brand-logo-light" src="<?= htmlspecialchars(($publicBase ?? '') . 'assets/images/studimate-logo-horizontal-light.png') ?>" alt="">
        <img class="brand-logo-dark" src="<?= htmlspecialchars(($publicBase ?? '') . 'assets/images/studimate-logo-horizontal-dark.png') ?>" alt="">
      </div>
    </a>
    <nav class="landing-nav" aria-label="Main navigation">
      <a href="<?= htmlspecialchars(($publicBase ?? '') . 'index.php#home') ?>">Home</a>
      <a href="<?= htmlspecialchars(($publicBase ?? '') . 'index.php#features') ?>">Features</a>
      <a href="<?= htmlspecialchars(($publicBase ?? '') . 'index.php#terms') ?>">Terms &amp; Conditions</a>
    </nav>
    <div class="landing-actions">
      <button type="button" class="theme-toggle landing-theme-toggle" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
        <span data-theme-icon aria-hidden="true">☾</span>
      </button>
      <a class="landing-login" href="<?= htmlspecialchars(($publicBase ?? '') . 'index.php?view=login') ?>"<?=($publicPage??'')==='login'?' aria-current="page"':''?>>Log in</a>
      <a class="landing-signup" href="<?= htmlspecialchars(($publicBase ?? '') . 'auth/register.php') ?>"<?=($publicPage??'')==='signup'?' aria-current="page"':''?>>Sign up</a>
    </div>
  </div>
</header>