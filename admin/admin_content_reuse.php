<?php
session_start();
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/admin_analytics_helpers.php';

$adminId = requireAdmin($pdo);
$base = '../';
$readString = static function (string $key): string {
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
};
$rawFrom = $readString('from');
$rawTo = $readString('to');
$filterError = '';
$from = $rawFrom === '' ? null : adminAnalyticsValidDate($rawFrom);
$to = $rawTo === '' ? null : adminAnalyticsValidDate($rawTo);
if ($rawFrom !== '' && $from === null) {
    $filterError = 'Choose a valid start date.';
} elseif ($rawTo !== '' && $to === null) {
    $filterError = 'Choose a valid end date.';
} elseif ($from !== null && $to !== null && $from > $to) {
    $filterError = 'The start date must be on or before the end date.';
}
$toolTypes = ['explanation', 'quiz', 'flashcard', 'microlearning', 'mixed'];
$matchTypes = ['same', 'similar', 'unique', 'mixed'];
$filters = [
    'from' => $from,
    'to' => $to,
    'tool_type' => in_array($readString('tool_type'), $toolTypes, true) ? $readString('tool_type') : '',
    'match_type' => in_array($readString('match_type'), $matchTypes, true) ? $readString('match_type') : '',
];
$readPage = static function (string $key): int {
    $value = filter_var($_GET[$key] ?? 1, FILTER_VALIDATE_INT);
    return max(1, $value === false ? 1 : (int)$value);
};
$report = adminReuseReport($pdo, $filters, $readPage('topic_page'), $readPage('mixed_page'));
$topicPagination = $report['topic_pagination'];
$mixedPagination = $report['mixed_pagination'];
$pageFilters = array_filter($filters, static fn($value) => $value !== null && $value !== '');
$pageUrl = static function (int $topicPage, int $mixedPage) use ($pageFilters): string {
    return 'admin_content_reuse.php?' . http_build_query($pageFilters + ['topic_page' => $topicPage, 'mixed_page' => $mixedPage]);
};
$chartJson = static fn($value) => json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$pageTitle = 'Content reuse – StudiMate Admin';
$topbarTitle = 'Content Reuse';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<main class="page-body admin-analytics-page">
  <div class="feedback-page-heading">
    <div><h1>Content Reuse</h1><p>Measure saved study-tool generations without exposing student lesson text.</p></div>
  </div>
  <?php if ($filterError !== ''):?>
  <div class="alert alert-warning" role="alert"><?=htmlspecialchars($filterError, ENT_QUOTES, 'UTF-8')?></div>
  <?php endif;?>
  <form method="GET" class="admin-analytics-filters">
    <label>From <input type="date" name="from" class="form-control" value="<?=htmlspecialchars($rawFrom, ENT_QUOTES, 'UTF-8')?>"></label>
    <label>To <input type="date" name="to" class="form-control" value="<?=htmlspecialchars($rawTo, ENT_QUOTES, 'UTF-8')?>"></label>
    <label>Tool type
      <select name="tool_type" class="form-control">
        <option value="">All tools</option>
        <?php foreach ($toolTypes as $type):?>
        <option value="<?=htmlspecialchars($type, ENT_QUOTES, 'UTF-8')?>" <?=$filters['tool_type'] === $type ? 'selected' : ''?>><?=htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach;?>
      </select>
    </label>
    <label>Match type
      <select name="match_type" class="form-control">
        <option value="">All match types</option>
        <?php foreach ($matchTypes as $type):?>
        <option value="<?=htmlspecialchars($type, ENT_QUOTES, 'UTF-8')?>" <?=$filters['match_type'] === $type ? 'selected' : ''?>><?=htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach;?>
      </select>
    </label>
    <button class="btn btn-primary btn-pill" type="submit">Apply filters</button>
    <?php if ($rawFrom !== '' || $rawTo !== '' || $filters['tool_type'] !== '' || $filters['match_type'] !== ''):?>
    <a class="btn btn-outline btn-pill" href="admin_content_reuse.php">Clear</a>
    <?php endif;?>
  </form>

  <div class="admin-stats mb-4">
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['generated']?></div><div class="analytics-stat-label">Total generations</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['reused']?></div><div class="analytics-stat-label">Total reuses</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['rate']===null?'—':$report['stats']['rate'].'%'?></div><div class="analytics-stat-label">Reuse rate</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['unique_topics']?></div><div class="analytics-stat-label">Unique topics</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['reused']?></div><div class="analytics-stat-label">AI calls saved</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['stats']['never_reused']?></div><div class="analytics-stat-label">Never-reused topics</div></div>
  </div>

  <section class="card mb-4">
    <div class="card-header"><h2>Generated vs reused</h2></div>
    <div class="card-body">
      <?php if (!$report['chart']['labels']):?><p class="text-sm text-muted">No data yet.</p><?php else:?><canvas id="reuseChart" height="110"></canvas><?php endif;?>
    </div>
  </section>

  <section class="card mb-4">
    <div class="card-header"><h2>Most reused topics</h2></div>
    <div class="card-body">
      <div class="admin-analytics-table-wrap">
        <table class="rtable admin-analytics-table">
          <thead><tr><th>Topic</th><th>Original generator (User ID)</th><th>Times reused</th><th>Users</th><th>Match types</th><th>First reused</th><th>Last reused</th></tr></thead>
          <tbody>
          <?php if (!$report['topics']):?><tr><td colspan="7" class="text-sm text-muted">No data yet.</td></tr><?php endif;?>
          <?php foreach ($report['topics'] as $topic):?>
          <tr>
            <td data-label="Topic"><?=htmlspecialchars((string)$topic['title'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Original generator">#<?=(int)$topic['original_user_id']?></td>
            <td data-label="Times reused"><?=(int)$topic['reuse_count']?></td>
            <td data-label="Users"><?=(int)$topic['users_count']?></td>
            <td data-label="Match types"><?=htmlspecialchars((string)$topic['match_types'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="First reused"><?=htmlspecialchars(date('M j, Y', strtotime((string)$topic['first_reused_at'])), ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Last reused"><?=htmlspecialchars(date('M j, Y', strtotime((string)$topic['last_reused_at'])), ENT_QUOTES, 'UTF-8')?></td>
          </tr>
          <?php endforeach;?>
          </tbody>
        </table>
      </div>
      <div class="feedback-pagination">
        <span><?=number_format($topicPagination['total'])?> topic<?=$topicPagination['total']===1?'':'s'?> · page <?=$topicPagination['page']?> of <?=$topicPagination['pages']?></span>
        <div>
          <?php if ($topicPagination['page'] > 1):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($topicPagination['page']-1,$mixedPagination['page']), ENT_QUOTES, 'UTF-8')?>">Previous</a><?php endif;?>
          <?php if ($topicPagination['page'] < $topicPagination['pages']):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($topicPagination['page']+1,$mixedPagination['page']), ENT_QUOTES, 'UTF-8')?>">Next</a><?php endif;?>
        </div>
      </div>
    </div>
  </section>

  <section class="card mb-4">
    <div class="card-header"><h2>Mixed content</h2></div>
    <div class="card-body">
      <div class="admin-analytics-table-wrap">
        <table class="rtable admin-analytics-table">
          <thead><tr><th>Generated</th><th>Topic</th><th>Status</th><th>Reused share</th><th>Similarity</th></tr></thead>
          <tbody>
          <?php if (!$report['mixed']):?><tr><td colspan="5" class="text-sm text-muted">No data yet.</td></tr><?php endif;?>
          <?php foreach ($report['mixed'] as $source):?>
          <tr>
            <td data-label="Generated"><?=htmlspecialchars(date('M j, Y g:i a', strtotime((string)$source['created_at'])), ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Topic"><?=htmlspecialchars((string)($source['topic_title'] ?? 'Unknown topic'), ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Status"><?=htmlspecialchars(ucfirst((string)$source['source_status']), ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Reused share"><?=htmlspecialchars(number_format((float)$source['share_percent'], 2), ENT_QUOTES, 'UTF-8')?>%</td>
            <td data-label="Similarity"><?=$source['similarity']===null?'—':htmlspecialchars(number_format((float)$source['similarity'], 3), ENT_QUOTES, 'UTF-8')?></td>
          </tr>
          <?php endforeach;?>
          </tbody>
        </table>
      </div>
      <div class="feedback-pagination">
        <span><?=number_format($mixedPagination['total'])?> source row<?=$mixedPagination['total']===1?'':'s'?> · page <?=$mixedPagination['page']?> of <?=$mixedPagination['pages']?></span>
        <div>
          <?php if ($mixedPagination['page'] > 1):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($topicPagination['page'],$mixedPagination['page']-1), ENT_QUOTES, 'UTF-8')?>">Previous</a><?php endif;?>
          <?php if ($mixedPagination['page'] < $mixedPagination['pages']):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($topicPagination['page'],$mixedPagination['page']+1), ENT_QUOTES, 'UTF-8')?>">Next</a><?php endif;?>
        </div>
      </div>
    </div>
  </section>
</main>
<?php if ($report['chart']['labels']):?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
(function(){
  if(typeof Chart==='undefined')return;
  var root=getComputedStyle(document.documentElement);
  new Chart(document.getElementById('reuseChart'),{
    type:'line',
    data:{labels:<?=$chartJson($report['chart']['labels'])?>,datasets:[
      {label:'Generated',data:<?=$chartJson($report['chart']['generated'])?>,borderColor:root.getPropertyValue('--warning').trim(),backgroundColor:root.getPropertyValue('--warning').trim(),tension:.3},
      {label:'Reused',data:<?=$chartJson($report['chart']['reused'])?>,borderColor:root.getPropertyValue('--success').trim(),backgroundColor:root.getPropertyValue('--success').trim(),tension:.3}
    ]},
    options:{responsive:true,interaction:{mode:'index',intersect:false},scales:{y:{beginAtZero:true,ticks:{precision:0}},x:{grid:{display:false}}}}
  });
})();
</script>
<?php endif;?>
<?php include __DIR__ . '/../includes/footer.php';?>
