<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/admin_helpers.php';
require __DIR__ . '/../includes/feedback_helpers.php';

$adminId = requireAdmin($pdo);
$base = '../';
$csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrfToken;

$getString = static function (string $key): string {
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
};
$filters = [
    'q' => $getString('q'),
    'category' => in_array($_GET['category'] ?? '', array_keys(FEEDBACK_CATEGORIES), true) ? (string)$_GET['category'] : '',
    'status' => in_array($_GET['status'] ?? '', array_keys(FEEDBACK_STATUSES), true) ? (string)$_GET['status'] : '',
    'subject' => $getString('subject'),
    'from' => $getString('from'),
    'to' => $getString('to'),
];
$filterError = '';
if ($filters['from'] !== '' && feedbackValidDate($filters['from']) === null) {
    $filterError = 'Choose a valid start date.';
} elseif ($filters['to'] !== '' && feedbackValidDate($filters['to']) === null) {
    $filterError = 'Choose a valid end date.';
} elseif ($filters['from'] !== '' && $filters['to'] !== '' && $filters['from'] > $filters['to']) {
    $filterError = 'The start date must be on or before the end date.';
}

$pageValue = $_GET['page'] ?? 1;
$pageInput = (is_string($pageValue) || is_int($pageValue)) ? filter_var($pageValue, FILTER_VALIDATE_INT) : false;
$page = max(1, $pageInput === false ? 1 : $pageInput);
$result = feedbackList($pdo, null, $filters, $page, 20);
$page = $result['pagination']['page'];
$pages = $result['pagination']['pages'];
$stats = feedbackStats($pdo);
$subjectList = $pdo->query("SELECT DISTINCT related_subject FROM feedback WHERE related_subject IS NOT NULL AND related_subject<>'' ORDER BY related_subject")->fetchAll(PDO::FETCH_COLUMN);

$paginationFilters = [];
foreach ($filters as $name => $value) {
    if ($value !== '') {
        $paginationFilters[$name] = $value;
    }
}
$pageUrl = static function (int $targetPage) use ($paginationFilters): string {
    return 'admin_feedback.php?' . http_build_query($paginationFilters + ['page' => $targetPage]);
};

$pageTitle = 'Feedback | StudiMate Admin';
$topbarTitle = 'Feedback';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<main class="page-body feedback-admin-page">
  <div class="feedback-page-heading">
    <div>
      <h1>Feedback</h1>
      <p>Review and manage feedback sent by StudiMate users.</p>
    </div>
  </div>

  <?php if ($filterError !== ''):?>
  <div class="alert alert-warning"><i class="fas fa-exclamation-circle" aria-hidden="true"></i> <?=htmlspecialchars($filterError, ENT_QUOTES, 'UTF-8')?></div>
  <?php endif;?>

  <div class="feedback-stats feedback-admin-stats" aria-label="Feedback summary">
    <article class="feedback-stat feedback-stat-total">
      <div><span>All feedback</span><strong><?=$stats['total']?></strong></div>
      <a class="feedback-stat-arrow" href="admin_feedback.php" aria-label="Show all feedback">
        <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
      </a>
    </article>
    <article class="feedback-stat feedback-stat-new">
      <div><span>Unread <small class="feedback-unread-badge"><?=$stats['new']?></small></span><strong><?=$stats['new']?></strong></div>
      <a class="feedback-stat-arrow" href="admin_feedback.php?status=new" aria-label="Show unread feedback">
        <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
      </a>
    </article>
    <article class="feedback-stat feedback-stat-resolved">
      <div><span>Resolved</span><strong><?=$stats['resolved']?></strong></div>
      <a class="feedback-stat-arrow" href="admin_feedback.php?status=resolved" aria-label="Show resolved feedback">
        <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
      </a>
    </article>
  </div>

  <section class="card feedback-admin-list-card" aria-labelledby="adminFeedbackListTitle">
    <div class="card-header"><h2 id="adminFeedbackListTitle">All submissions</h2></div>
    <div class="card-body">
      <form method="GET" class="feedback-admin-filters">
        <label class="sr-only" for="feedbackSearch">Search feedback</label>
        <input id="feedbackSearch" type="search" name="q" value="<?=htmlspecialchars($filters['q'], ENT_QUOTES, 'UTF-8')?>" class="form-control" placeholder="Search subject, message, or sender">
        <label class="sr-only" for="feedbackCategoryFilter">Filter by category</label>
        <select id="feedbackCategoryFilter" name="category" class="form-control">
          <option value="">All categories</option>
          <?php foreach (FEEDBACK_CATEGORIES as $key => $label):?>
          <option value="<?=htmlspecialchars($key, ENT_QUOTES, 'UTF-8')?>" <?=$filters['category'] === $key ? 'selected' : ''?>><?=htmlspecialchars($label, ENT_QUOTES, 'UTF-8')?></option>
          <?php endforeach;?>
        </select>
        <label class="sr-only" for="feedbackStatusFilter">Filter by status</label>
        <select id="feedbackStatusFilter" name="status" class="form-control">
          <option value="">All statuses</option>
          <?php foreach (FEEDBACK_STATUSES as $key => $label):?>
          <option value="<?=htmlspecialchars($key, ENT_QUOTES, 'UTF-8')?>" <?=$filters['status'] === $key ? 'selected' : ''?>><?=htmlspecialchars($label, ENT_QUOTES, 'UTF-8')?></option>
          <?php endforeach;?>
        </select>
        <label class="sr-only" for="feedbackSubjectFilter">Filter by related subject</label>
        <select id="feedbackSubjectFilter" name="subject" class="form-control">
          <option value="">All subjects</option>
          <?php foreach ($subjectList as $relatedSubject):?>
          <option value="<?=htmlspecialchars((string)$relatedSubject, ENT_QUOTES, 'UTF-8')?>" <?=$filters['subject'] === $relatedSubject ? 'selected' : ''?>><?=htmlspecialchars((string)$relatedSubject, ENT_QUOTES, 'UTF-8')?></option>
          <?php endforeach;?>
        </select>
        <label class="feedback-date-filter">
          <span>From</span>
          <input type="date" name="from" value="<?=htmlspecialchars($filters['from'], ENT_QUOTES, 'UTF-8')?>" class="form-control">
        </label>
        <label class="feedback-date-filter">
          <span>To</span>
          <input type="date" name="to" value="<?=htmlspecialchars($filters['to'], ENT_QUOTES, 'UTF-8')?>" class="form-control">
        </label>
        <button type="submit" class="btn btn-primary btn-pill feedback-search-button"><i class="fas fa-search" aria-hidden="true"></i> Search</button>
        <?php if (implode('', $filters) !== ''):?>
        <a href="admin_feedback.php" class="btn btn-outline btn-pill feedback-clear-button">Clear</a>
        <?php endif;?>
      </form>

      <div class="feedback-admin-table-wrap">
        <table class="feedback-admin-table">
          <thead>
            <tr>
              <th>Sender</th><th>Feedback</th><th>Category</th><th>Related subject</th><th>Rating</th><th>Date</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$result['items']):?>
            <tr><td colspan="8" class="feedback-table-empty">No feedback matches these filters.</td></tr>
          <?php endif;?>
          <?php foreach ($result['items'] as $item):
            $senderName = (string)$item['sender_name'];
            $senderInitial = mb_strtoupper(mb_substr($senderName, 0, 1));
            $categoryClass = 'feedback-category-' . $item['category'];
            $statusClass = 'feedback-status-' . $item['status'];
          ?>
            <tr>
              <td data-label="Sender">
                <span class="feedback-sender">
                  <span class="feedback-sender-avatar" aria-hidden="true"><?=htmlspecialchars($senderInitial, ENT_QUOTES, 'UTF-8')?></span>
                  <span><strong><?=htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars((string)$item['sender_email'], ENT_QUOTES, 'UTF-8')?></small></span>
                </span>
              </td>
              <td data-label="Feedback" class="feedback-admin-message-cell">
                <strong><?=htmlspecialchars($item['subject'], ENT_QUOTES, 'UTF-8')?></strong>
                <details class="feedback-message-details">
                  <summary>Read message</summary>
                  <p><?=nl2br(htmlspecialchars($item['message'], ENT_QUOTES, 'UTF-8'))?></p>
                </details>
              </td>
              <td data-label="Category"><span class="feedback-category-badge <?=$categoryClass?>"><?=htmlspecialchars(FEEDBACK_CATEGORIES[$item['category']] ?? 'Other', ENT_QUOTES, 'UTF-8')?></span></td>
              <td data-label="Related subject"><?=htmlspecialchars($item['related_subject'] ?: 'â€”', ENT_QUOTES, 'UTF-8')?></td>
              <td data-label="Rating">
                <?php if ($item['rating'] !== null):?>
                <span class="feedback-rating" aria-label="<?=(int)$item['rating']?> out of 5 stars"><i class="fas fa-star" aria-hidden="true"></i> <?=(int)$item['rating']?>/5</span>
                <?php else:?>â€”<?php endif;?>
              </td>
              <td data-label="Date"><?=htmlspecialchars(date('M j, Y', strtotime($item['created_at'])), ENT_QUOTES, 'UTF-8')?></td>
              <td data-label="Status"><span class="feedback-status <?=$statusClass?>"><?=htmlspecialchars(FEEDBACK_STATUSES[$item['status']] ?? 'New', ENT_QUOTES, 'UTF-8')?></span></td>
              <td data-label="Actions" class="feedback-admin-actions">
                <?php if ($item['status'] === 'new'):?>
                <form method="POST" class="feedback-admin-action" data-feedback-admin-action>
                  <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8')?>">
                  <input type="hidden" name="action" value="update_status">
                  <input type="hidden" name="id" value="<?=(int)$item['id']?>">
                  <input type="hidden" name="status" value="read">
                  <button type="submit" class="btn btn-outline btn-xs">Mark read</button>
                </form>
                <?php endif;?>
                <?php if ($item['status'] !== 'resolved'):?>
                <form method="POST" class="feedback-admin-action" data-feedback-admin-action>
                  <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8')?>">
                  <input type="hidden" name="action" value="update_status">
                  <input type="hidden" name="id" value="<?=(int)$item['id']?>">
                  <input type="hidden" name="status" value="resolved">
                  <button type="submit" class="btn btn-primary btn-xs">Resolve</button>
                </form>
                <?php endif;?>
                <form method="POST" class="feedback-admin-action" data-feedback-admin-action data-feedback-delete>
                  <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8')?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?=(int)$item['id']?>">
                  <button type="submit" class="btn btn-outline btn-xs feedback-delete-button">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach;?>
          </tbody>
        </table>
      </div>

      <div class="feedback-pagination">
        <span><?=number_format($result['pagination']['total'])?> submission<?=$result['pagination']['total'] === 1 ? '' : 's'?> Â· page <?=$page?> of <?=$pages?></span>
        <div>
          <?php if ($page > 1):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($page - 1), ENT_QUOTES, 'UTF-8')?>">Previous</a><?php endif;?>
          <?php if ($page < $pages):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($page + 1), ENT_QUOTES, 'UTF-8')?>">Next</a><?php endif;?>
        </div>
      </div>
    </div>
  </section>
</main>

<dialog class="subject-delete-dialog feedback-delete-dialog" id="feedbackDeleteDialog" role="alertdialog" aria-labelledby="feedbackDeleteTitle" aria-describedby="feedbackDeleteMessage">
  <div class="subject-delete-dialog-content">
    <div class="subject-delete-dialog-icon" aria-hidden="true"><i class="fas fa-trash"></i></div>
    <div class="subject-delete-dialog-copy">
      <h2 id="feedbackDeleteTitle">Delete feedback?</h2>
      <p id="feedbackDeleteMessage">This will permanently remove this feedback submission.</p>
    </div>
    <div class="subject-delete-dialog-actions">
      <button type="button" class="btn btn-outline btn-pill" data-feedback-delete-cancel>Cancel</button>
      <button type="button" class="btn btn-danger btn-pill" data-feedback-delete-confirm><i class="fas fa-trash" aria-hidden="true"></i> Delete</button>
    </div>
  </div>
</dialog>

<script>
window.feedbackCategories=<?=json_encode(FEEDBACK_CATEGORIES, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
window.feedbackStatuses=<?=json_encode(FEEDBACK_STATUSES, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
</script>
<?php include __DIR__ . '/../includes/footer.php';?>
