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
$lessonIdValue = filter_var($_GET['lesson_id'] ?? 0, FILTER_VALIDATE_INT);
$lessonId = max(0, $lessonIdValue === false ? 0 : (int)$lessonIdValue);
$lessonQuery = $pdo->query("SELECT l.id,l.title,s.subject_name
    FROM lessons l JOIN subjects s ON s.id=l.subject_id
    ORDER BY s.subject_name,l.title");
$lessonOptions = $lessonQuery->fetchAll();
$validLessonIds = array_map(static fn($row) => (int)$row['id'], $lessonOptions);
if ($lessonId > 0 && !in_array($lessonId, $validLessonIds, true)) {
    $lessonId = 0;
}
$report = adminAttemptProgressReport($pdo, ['major' => $major, 'lesson_id' => $lessonId, 'from' => $from, 'to' => $to]);
$chartJson = static fn($value) => json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$pageTitle = 'Attempt progress | StudiMate Admin';
$topbarTitle = 'Attempt Progress';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/admin_sidebar.php';
?>

<main class="page-body admin-analytics-page">
  <div class="feedback-page-heading">
    <div><h1>Attempt Progress</h1><p>Compare quiz scores by attempt number across programs and majors.</p></div>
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
    <label>Lesson
      <select name="lesson_id" class="form-control">
        <option value="0">All lessons</option>
        <?php foreach ($lessonOptions as $option):?>
        <option value="<?=(int)$option['id']?>" <?=$lessonId === (int)$option['id'] ? 'selected' : ''?>><?=htmlspecialchars((string)$option['subject_name'] . ' â€” ' . (string)$option['title'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach;?>
      </select>
    </label>
    <label>From <input type="date" name="from" class="form-control" value="<?=htmlspecialchars($rawFrom, ENT_QUOTES, 'UTF-8')?>"></label>
    <label>To <input type="date" name="to" class="form-control" value="<?=htmlspecialchars($rawTo, ENT_QUOTES, 'UTF-8')?>"></label>
    <button class="btn btn-primary btn-pill" type="submit">Apply filters</button>
    <?php if ($major !== '' || $lessonId > 0 || $rawFrom !== '' || $rawTo !== ''):?><a class="btn btn-outline btn-pill" href="admin_attempt_progress.php">Clear</a><?php endif;?>
  </form>

  <div class="admin-stats mb-4">
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['attempt_count']?></div><div class="analytics-stat-label">Attempts in range</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['programs']['All programs']['improvement']['first_to_second']===null?'â€”':$report['programs']['All programs']['improvement']['first_to_second'].' pts'?></div><div class="analytics-stat-label">1st to 2nd average change</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['programs']['All programs']['improvement']['first_to_latest']===null?'â€”':$report['programs']['All programs']['improvement']['first_to_latest'].' pts'?></div><div class="analytics-stat-label">1st to latest average change</div></div>
    <div class="analytics-stat"><div class="analytics-stat-val"><?=$report['programs']['All programs']['improvement']['improved_pct']===null?'â€”':$report['programs']['All programs']['improvement']['improved_pct'].'%'?></div><div class="analytics-stat-label">Students who improved</div></div>
  </div>

  <section class="card mb-4">
    <div class="card-header"><h2>Average score by attempt</h2></div>
    <div class="card-body">
      <?php if (!$report['chart']['datasets']):?><p class="text-sm text-muted">No data yet.</p><?php else:?><canvas id="attemptProgressChart" height="130"></canvas><?php endif;?>
    </div>
  </section>

  <div class="admin-course-grid admin-attempt-course-grid">
    <?php foreach ($report['programs'] as $programName => $data):?>
    <?php if ($programName === 'All programs' || $data['improvement']['students_with_repeats'] > 0):?>
    <section class="card">
      <div class="card-header"><h2><?=htmlspecialchars($programName, ENT_QUOTES, 'UTF-8')?></h2></div>
      <div class="card-body">
        <?php if ($data['improvement']['students_with_repeats'] === 0):?>
        <p class="text-sm text-muted">No repeated-attempt data yet.</p>
        <?php else:?>
        <div class="admin-course-metrics">
          <div><span>1st â†’ 2nd</span><strong><?=$data['improvement']['first_to_second']===null?'â€”':$data['improvement']['first_to_second'].' pts'?></strong></div>
          <div><span>1st â†’ latest</span><strong><?=$data['improvement']['first_to_latest']===null?'â€”':$data['improvement']['first_to_latest'].' pts'?></strong></div>
          <div><span>Students improved</span><strong><?=$data['improvement']['improved_pct']===null?'â€”':$data['improvement']['improved_pct'].'%'?></strong></div>
          <div><span>With repeat attempts</span><strong><?=$data['improvement']['students_with_repeats']?></strong></div>
        </div>
        <?php endif;?>
      </div>
    </section>
    <?php endif;?>
    <?php endforeach;?>
  </div>

  <section class="card mb-4">
    <div class="card-header"><h2>Attempt score details</h2></div>
    <div class="card-body">
      <div class="admin-analytics-table-wrap">
        <table class="rtable admin-analytics-table">
          <thead><tr><th>Program / Major</th><th>Attempt</th><th>Count</th><th>Average</th><th>High</th><th>Low</th></tr></thead>
          <tbody>
          <?php if (!$report['table']):?><tr><td colspan="6" class="text-sm text-muted">No data yet.</td></tr><?php endif;?>
          <?php foreach ($report['table'] as $row):?>
          <tr>
            <td data-label="Program / Major"><?=htmlspecialchars((string)$row['major'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Attempt"><?=htmlspecialchars((string)$row['attempt'], ENT_QUOTES, 'UTF-8')?></td>
            <td data-label="Count"><?=(int)$row['count']?></td>
            <td data-label="Average"><?=$row['average']===null?'â€”':number_format((float)$row['average'],1).'%'?></td>
            <td data-label="High"><?=$row['high']===null?'â€”':number_format((float)$row['high'],1).'%'?></td>
            <td data-label="Low"><?=$row['low']===null?'â€”':number_format((float)$row['low'],1).'%'?></td>
          </tr>
          <?php endforeach;?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</main>
<?php if ($report['chart']['datasets']):?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
(function(){
  if(typeof Chart==='undefined')return;
  var style=getComputedStyle(document.documentElement);
  var colors=['--primary','--success','--warning','--danger','--palette-secondary'];
  var datasets=<?=$chartJson($report['chart']['datasets'])?>;
  datasets.forEach(function(dataset,index){
    var color=style.getPropertyValue(colors[index%colors.length]).trim()||style.getPropertyValue('--primary').trim();
    dataset.borderColor=color;dataset.backgroundColor=color;dataset.borderWidth=2;dataset.tension=.3;dataset.pointRadius=3;dataset.fill=false;
  });
  new Chart(document.getElementById('attemptProgressChart'),{
    type:'line',
    data:{labels:<?=$chartJson($report['chart']['labels'])?>,datasets:datasets},
    options:{responsive:true,interaction:{mode:'index',intersect:false},scales:{y:{beginAtZero:true,max:100,ticks:{callback:function(value){return value+'%'}}},x:{grid:{display:false}}}}
  });
})();
</script>
<?php endif;?>
<?php include __DIR__ . '/../includes/footer.php';?>
