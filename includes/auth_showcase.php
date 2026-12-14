<?php
$authShowcaseSlides = [
    ['file' => 'slide-quiz.png', 'label' => 'AI Quizzes', 'alt' => 'AI quiz question with multiple-choice answers'],
    ['file' => 'slide-flashcards.png', 'label' => 'Flashcards', 'alt' => 'Flashcard question with controls to review an answer'],
    ['file' => 'slide-summary.png', 'label' => 'AI Summaries', 'alt' => 'Lesson notes transformed into a concise summary'],
    ['file' => 'slide-microlearning.png', 'label' => 'Microlearning', 'alt' => 'Short lesson unit with progress steps and a quick check'],
    ['file' => 'slide-analytics.png', 'label' => 'Analytics', 'alt' => 'Weekly study progress chart'],
];
$authShowcaseSlideCount = count($authShowcaseSlides);
?>
<aside class="auth-showcase" aria-label="StudiMate features">
  <div class="auth-showcase-frame" data-auth-slideshow role="region" aria-roledescription="carousel" aria-label="StudiMate feature slideshow" tabindex="0">
    <div class="auth-showcase-slides">
      <?php foreach ($authShowcaseSlides as $index => $slide):
        $slideSource = ($publicBase ?? '') . 'assets/images/auth-slides/' . $slide['file'];
      ?>
      <figure class="auth-showcase-slide<?=$index === 0 ? ' is-active' : ''?>" data-auth-slide
              role="group" aria-roledescription="slide"
              aria-label="<?=($index + 1)?> of <?=$authShowcaseSlideCount?>: <?=htmlspecialchars($slide['label'])?>"
              aria-hidden="<?=$index === 0 ? 'false' : 'true'?>">
        <img<?php if ($index === 0):?> src="<?=htmlspecialchars($slideSource, ENT_QUOTES)?>"<?php endif;?>
             data-auth-slide-src="<?=htmlspecialchars($slideSource, ENT_QUOTES)?>"
             alt="<?=htmlspecialchars($slide['alt'], ENT_QUOTES)?>" width="768" height="1024" draggable="false">
      </figure>
      <?php endforeach;?>
    </div>
  </div>
  <div class="auth-showcase-dots" role="group" aria-label="Choose a feature slide">
    <?php foreach ($authShowcaseSlides as $index => $slide):?>
    <button type="button" class="auth-showcase-dot<?=$index === 0 ? ' is-active' : ''?>"
            data-auth-slide-to="<?=$index?>"
            aria-label="Show <?=htmlspecialchars($slide['label'], ENT_QUOTES)?>"
            aria-pressed="<?=$index === 0 ? 'true' : 'false'?>"></button>
    <?php endforeach;?>
  </div>
</aside>
