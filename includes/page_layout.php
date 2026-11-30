<?php
function renderModulePageLayout(array $slots, string $class = ''): void
{
  $class=trim($class);
  ?>
  <main class="page-body module-page-layout<?=$class!==''?' '.htmlspecialchars($class,ENT_QUOTES,'UTF-8'):''?>">
    <div class="module-page-container">
      <?php if(!empty($slots['toolbar'])):?>
      <div class="module-page-toolbar"><?=$slots['toolbar']?></div>
      <?php endif;?>
      <?php if(!empty($slots['banner'])):?>
      <section class="module-page-banner"><?=$slots['banner']?></section>
      <?php endif;?>
      <?php if(!empty($slots['controls'])):?>
      <div class="module-page-controls"><?=$slots['controls']?></div>
      <?php endif;?>
      <?php if(!empty($slots['tabs'])):?>
      <nav class="module-page-tabs" aria-label="Page sections"><?=$slots['tabs']?></nav>
      <?php endif;?>
      <?php if(!empty($slots['left'])):?>
      <div class="module-page-columns">
        <aside class="module-page-aside"><?=$slots['left']?></aside>
        <div class="module-page-main"><?=$slots['content']??''?></div>
      </div>
      <?php else:?>
      <div class="module-page-main"><?=$slots['content']??''?></div>
      <?php endif;?>
    </div>
  </main>
  <?php
}
