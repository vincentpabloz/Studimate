<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/admin_analytics_helpers.php';

$adminId = requireAdmin($pdo);
$base = '../';
$readString = static function (string $key): string {
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
};
$rawFrom = $readString('from');
$rawTo = $readString('to');
$from = $rawFrom === '' ? null : adminAnalyticsValidDate($rawFrom);
$to = $rawTo === '' ? null : adminAnalyticsValidDate($rawTo);
$filterError = '';
if ($rawFrom !== '' && $from === null) {
    $filterError = 'Choose a valid start date.';
} elseif ($rawTo !== '' && $to === null) {
    $filterError = 'Choose a valid end date.';
} elseif ($from !== null && $to !== null && $from > $to) {
    $filterError = 'The start date must be on or before the end date.';
}
$programOptions = adminUserPrograms($pdo);
$major = $readString('major');
if ($major !== '' && !in_array($major, $programOptions, true)) {
    $major = '';
}
$topicPageValue = filter_var($_GET['topic_page'] ?? 1, FILTER_VALIDATE_INT);
$topicPage = max(1, $topicPageValue === false ? 1 : (int)$topicPageValue);
$report = adminCourseProgressReport($pdo, ['major' => $major, 'from' => $from, 'to' => $to], $topicPage);
$paginationFilters = array_filter(['major' => $major, 'from' => $from, 'to' => $to], static fn($value) => $value !== null && $value !== '');
$pageUrl = static function (int $page) use ($paginationFilters): string {
    return 'admin_course_progress.php?' . http_build_query($paginationFilters + ['topic_page' => $page]);
};
$scoreClass = static function (float $score): string {
    return $score >= 75 ? 'topic-score-high' : ($score >= 50 ? 'topic-score-mid' : 'topic-score-low');
};
$chartJson = static fn($value) => json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$pageTitle = 'Program progress | StudiMate Admin';
$topbarTitle = 'Program Progress';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<main class="page-body admin-analytics-page">
  <div class="feedback-page-heading">
    <div><h1>Program / Major Progress</h1><p>Review learning progress grouped by each student's major or program.</p></div>
  </div>
  <?php if ($filterError !== ''):?>
  <div class="alert alert-warning" role="alert"><?=htmlspecialchars($filterError, ENT_QUOTES, 'UTF-8')?></div>
  <?php endif;?>
  <form method="GET" class="admin-analytics-filters">
    <label>Program / Major
      <select name="major" class="form-control">
        <option value="">All programs</option>
        <?php foreach ($programOptions as $option):?>
        <option value="<?=htmlspecialchars($option, ENT_QUOTES, 'UTF-8')?>" <?=$major === $option ? 'selected' : ''?>><?=htmlspecialchars($option, ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach;?>
      </select>
    </label>
    <label>From <input type="date" name="from" class="form-control" value="<?=htmlspecialchars($rawFrom, ENT_QUOTES, 'UTF-8')?>"></label>
    <label>To <input type="date" name="to" class="form-control" value="<?=htmlspecialchars($rawTo, ENT_QUOTES, 'UTF-8')?>"></label>
    <button class="btn btn-primary btn-pill" type="submit">Apply filters</button>
    <?php if ($major !== '' || $rawFrom !== '' || $rawTo !== ''):?><a class="btn btn-outline btn-pill" href="admin_course_progress.php">Clear</a><?php endif;?>
  </form>

  <section class="card mb-4">
    <div class="card-header"><h2>Average quiz score by program / major</h2></div>
    <div class="card-body">
      <?php if (!$report['chart']['labels']):?><p class="text-sm text-muted">No data yet.</p><?php else:?><canvas id="courseProgressChart" height="120"></canvas><?php endif;?>
    </div>
  </section>

  <div class="admin-course-grid">
    <?php foreach ($report['programs'] as $programName => $metrics):?>
    <section class="card admin-course-card">
      <div class="card-header"><h2><?=htmlspecialchars($programName, ENT_QUOTES, 'UTF-8')?></h2></div>
      <div class="card-body">
        <div class="admin-course-metrics">
          <div><span>Students</span><strong><?=$metrics['students']?></strong></div>
          <div><span>Average quiz</span><strong><?=$metrics['average_pct']===null?'â€”':$metrics['average_pct'].'%'?></strong></div>
          <div><span>Quiz completion</span><strong><?=$metrics['completion_pct']===null?'â€”':$metrics['completion_pct'].'%'?></strong></div>
          <div><span>Micro completion</span><strong><?=$metrics['micro_pct']===null?'â€”':$metrics['micro_pct'].'%'?></strong></div>
        </div>
        <?php if ($metrics['average_pct'] === null):?><p class="text-sm text-muted">No quiz data yet.</p><?php endif;?>
        <div class="admin-course-topic-columns">
          <div>
            <h3>Top topics</h3>
            <?php if (!$metrics['top_topics']):?><p class="text-sm text-muted">No data yet.</p><?php else:?>
            <ol>
              <?php foreach ($metrics['top_topics'] as $topic):?>
              <li><?=htmlspecialchars((string)$topic['topic_title'], ENT_QUOTES, 'UTF-8')?> <span class="topic-score <?= $scoreClass((float)$topic['average_pct'])?>"><?=number_format((float)$topic['average_pct'],1)?>%</span></li>
              <?php endforeach;?>
            </ol>
            <?php endif;?>
          </div>
          <div>
            <h3>Topics to review</h3>
            <?php if (!$metrics['weak_topics']):?><p class="text-sm text-muted">No data yet.</p><?php else:?>
            <ol>
              <?php foreach ($metrics['weak_topics'] as $topic):?>
              <li><?=htmlspecialchars((string)$topic['topic_title'], ENT_QUOTES, 'UTF-8')?> <span class="topic-score <?= $scoreClass((float)$topic['average_pct'])?>"><?=number_format((float)$topic['average_pct'],1)?>%</span></li>
              <?php endforeach;?>
            </ol>
            <?php endif;?>
          </div>
        </div>
        <p class="text-sm text-muted">Topic rankings require at least 3 quiz attempts from 3 students.</p>
      </div>
    </section>
    <?php endforeach;?>
  </div>

  <details class="card admin-full-topic-list" open>
    <summary class="card-header"><h2>Full topic list</h2><span><?=number_format($report['topic_pagination']['total'])?> topics</span></summary>
    <div class="card-body">
      <div class="admin-analytics-table-wrap">
        <table class="rtable admin-analytics-table">
          <thead><tr><th>Program / Major</th><th>Topic</th><th>Attempts</th><th>Students</th><th>Average</th></tr></thead>
          <tbody>
          <?php if (!$report['topics']):?><tr><td colspan="5" class="text-sm text-muted">No data yet.</td></tr><?php endif;?>
          <?php foreach ($report['topics'] as $topic):?>
          <tr>
            <td data-label="Program / Major"><?=htmlspecialchars((string)$topic['major'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Topic"><?=htmlspecialchars((string)$topic['topic_title'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Attempts"><?=(int)$topic['attempts']?></td>
            <td data-label="Students"><?=(int)$topic['students']?></td>
            <td data-label="Average"><span class="topic-score <?=$scoreClass((float)$topic['average_pct'])?>"><?=number_format((float)$topic['average_pct'],1)?>%</span></td>
          </tr>
          <?php endforeach;?>
          </tbody>
        </table>
      </div>
      <div class="feedback-pagination">
        <span><?=number_format($report['topic_pagination']['total'])?> topics Â· page <?=$report['topic_pagination']['page']?> of <?=$report['topic_pagination']['pages']?></span>
        <div>
          <?php if ($report['topic_pagination']['page'] > 1):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($report['topic_pagination']['page']-1), ENT_QUOTES, 'UTF-8')?>">Previous</a><?php endif;?>
          <?php if ($report['topic_pagination']['page'] < $report['topic_pagination']['pages']):?><a class="btn btn-outline btn-sm" href="<?=htmlspecialchars($pageUrl($report['topic_pagination']['page']+1), ENT_QUOTES, 'UTF-8')?>">Next</a><?php endif;?>
        </div>
      </div>
    </div>
  </details>
</main>
<?php if ($report['chart']['labels']):?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
(function(){
  if(typeof Chart==='undefined')return;
  var color=getComputedStyle(document.documentElement).getPropertyValue('--primary').trim();
  new Chart(document.getElementById('courseProgressChart'),{
    type:'bar',
    data:{labels:<?=$chartJson($report['chart']['labels'])?>,datasets:[{label:'Average quiz %',data:<?=$chartJson($report['chart']['averages'])?>,backgroundColor:color,borderRadius:8}]},
    options:{responsive:true,scales:{y:{beginAtZero:true,max:100,ticks:{callback:function(value){return value+'%'}}},x:{grid:{display:false}}}}
  });
})();
</script>
<?php endif;?>
<?php include __DIR__ . '/../includes/footer.php';?>
