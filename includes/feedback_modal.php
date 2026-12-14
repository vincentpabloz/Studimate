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
  <form class="feedback-form" data-feedback-form data-api="actions/feedback_api.php" data-csrf="<?=htmlspecialchars($_feedbackCsrfToken,ENT_QUOTES,'UTF-8')?>" novalidate>
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_feedbackCsrfToken,ENT_QUOTES,'UTF-8')?>">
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
