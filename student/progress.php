<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/page_layout.php';
$uid=$_SESSION['user_id'];$base='../';
 
// Stats
$s=$pdo->prepare("SELECT COUNT(DISTINCT qr.lesson_id) as total,COUNT(*) as attempts,COALESCE(ROUND(AVG((qr.score/qr.total)*100)),0) as avg FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND s.user_id=? AND qr.total>0 AND s.archived_at IS NULL AND l.archived_at IS NULL");
$s->execute([$uid,$uid]);$stats=$s->fetch();
 
$fcCount=$pdo->prepare("SELECT COUNT(DISTINCT st.lesson_id) FROM study_tools st JOIN lessons l ON l.id=st.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE st.type='flashcard' AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL");
$fcCount->execute([$uid]);$cards=$fcCount->fetchColumn();
 
// Daily quiz trend last 7 days
$trend=$pdo->prepare("SELECT DATE(qr.taken_at) as dt,ROUND(AVG((qr.score/qr.total)*100),1) as avg FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND s.user_id=? AND qr.total>0 AND s.archived_at IS NULL AND l.archived_at IS NULL AND qr.taken_at>=DATE_SUB(CURDATE(),INTERVAL 7 DAY) GROUP BY DATE(qr.taken_at) ORDER BY dt");
$trend->execute([$uid,$uid]);$trendData=$trend->fetchAll();
 
// Per subject
$bySub=$pdo->prepare("SELECT s.id AS subject_id,s.subject_name,s.color,COALESCE(ROUND(AVG((qr.score/qr.total)*100)),0) as avg_pct FROM subjects s LEFT JOIN lessons l ON l.subject_id=s.id AND l.archived_at IS NULL LEFT JOIN quiz_results qr ON qr.lesson_id=l.id AND qr.user_id=? WHERE s.user_id=? AND s.archived_at IS NULL GROUP BY s.id ORDER BY avg_pct DESC");
$bySub->execute([$uid,$uid]);$subStats=$bySub->fetchAll();

// Quiz score breakdowns
$byLesson=$pdo->prepare("SELECT s.id AS subject_id,s.subject_name,l.title,s.color,ROUND(AVG((qr.score/qr.total)*100),1) as avg_pct FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND qr.total>0 AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL GROUP BY l.id,l.title,s.id,s.subject_name,s.color ORDER BY avg_pct DESC,l.title ASC");
$byLesson->execute([$uid,$uid]);$lessonStats=$byLesson->fetchAll();
$quizAttemptsQuery=$pdo->prepare("SELECT s.id AS subject_id,s.subject_name,l.title,s.color,ROUND((qr.score/qr.total)*100,1) as score_pct,qr.taken_at FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND qr.total>0 AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL ORDER BY qr.taken_at DESC,qr.id DESC");
$quizAttemptsQuery->execute([$uid,$uid]);$quizAttempts=array_reverse($quizAttemptsQuery->fetchAll());
$quizSubjectOptions=[];
foreach($lessonStats as $lessonStat)$quizSubjectOptions[(int)$lessonStat['subject_id']]=$lessonStat['subject_name'];
asort($quizSubjectOptions,SORT_NATURAL|SORT_FLAG_CASE);
$allQuizAttemptsQuery=$pdo->prepare("SELECT l.id as lesson_id,l.title,s.subject_name,s.color,qr.score,qr.total,qr.taken_at FROM quiz_results qr JOIN lessons l ON l.id=qr.lesson_id JOIN subjects s ON s.id=l.subject_id WHERE qr.user_id=? AND qr.total>0 AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL ORDER BY s.subject_name,l.title,qr.taken_at,qr.id");
$allQuizAttemptsQuery->execute([$uid,$uid]);
$quizProgressData=[];
foreach($allQuizAttemptsQuery->fetchAll() as $attempt){
  $lessonId=(int)$attempt['lesson_id'];
  if(!isset($quizProgressData[$lessonId])){
    $quizProgressData[$lessonId]=[
      'label'=>$attempt['subject_name'].' — '.$attempt['title'],
      'color'=>$attempt['color'],
      'dates'=>[],
      'scores'=>[],
    ];
  }
  $quizProgressData[$lessonId]['dates'][]=date('M j, Y',strtotime($attempt['taken_at']));
  $quizProgressData[$lessonId]['scores'][]=round((float)$attempt['score']/(float)$attempt['total']*100,1);
}
$scoreChartData=[
  'subject'=>[
    'labels'=>array_column($subStats,'subject_name'),
    'scores'=>array_map('floatval',array_column($subStats,'avg_pct')),
    'colors'=>array_column($subStats,'color'),
    'subjectIds'=>array_map('intval',array_column($subStats,'subject_id')),
    'subjectNames'=>array_column($subStats,'subject_name'),
  ],
  'lesson'=>[
    'labels'=>array_column($lessonStats,'title'),
    'scores'=>array_map('floatval',array_column($lessonStats,'avg_pct')),
    'colors'=>array_column($lessonStats,'color'),
    'subjectIds'=>array_map('intval',array_column($lessonStats,'subject_id')),
    'subjectNames'=>array_column($lessonStats,'subject_name'),
  ],
  'attempt'=>[
    'labels'=>array_map(static fn($row)=>$row['title'].' · '.date('M j, g:i a',strtotime($row['taken_at'])),$quizAttempts),
    'scores'=>array_map('floatval',array_column($quizAttempts,'score_pct')),
    'colors'=>array_column($quizAttempts,'color'),
    'subjectIds'=>array_map('intval',array_column($quizAttempts,'subject_id')),
    'subjectNames'=>array_column($quizAttempts,'subject_name'),
  ],
];
 
// Weak topics
$weak=$pdo->prepare("SELECT l.title,s.subject_name,ROUND(AVG((qr.score/qr.total)*100)) as avg_pct FROM quiz_results qr JOIN lessons l ON qr.lesson_id=l.id JOIN subjects s ON l.subject_id=s.id WHERE qr.user_id=? AND qr.total>0 AND s.archived_at IS NULL AND l.archived_at IS NULL GROUP BY l.id HAVING avg_pct<65 ORDER BY avg_pct ASC LIMIT 3");
$weak->execute([$uid]);$weakTopics=$weak->fetchAll();
 
// Microlearning: tracked on its own so quick checks never change quiz scores or the review schedule.
$microLessons=[];$microChecked=0;$microCorrect=0;
try{
  $mu=$pdo->prepare("SELECT l.id,l.title,s.id AS subject_id,s.subject_name,mu.units,mu.count_mode,mu.unit_count FROM micro_units mu JOIN lessons l ON l.id=mu.lesson_id AND l.version=mu.source_version AND l.content_hash=mu.source_hash JOIN subjects s ON s.id=l.subject_id WHERE s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL ORDER BY mu.generated_at DESC,mu.id DESC");
  $mu->execute([$uid]);$microRows=$mu->fetchAll();
  $mp=$pdo->prepare("SELECT mp.lesson_id,mp.count_mode,mp.unit_count,COUNT(*) AS checked,COALESCE(SUM(mp.is_correct),0) AS correct FROM micro_progress mp JOIN lessons l ON l.id=mp.lesson_id AND l.version=mp.source_version JOIN subjects s ON s.id=l.subject_id AND s.user_id=? WHERE mp.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL GROUP BY mp.lesson_id,mp.count_mode,mp.unit_count");
  $mp->execute([$uid,$uid]);$microProg=[];
  foreach($mp->fetchAll() as $r)$microProg[(int)$r['lesson_id'].':'.$r['count_mode'].':'.(int)$r['unit_count']]=$r;
  $seenMicroLessons=[];
  foreach($microRows as $r){
    $lessonId=(int)$r['id'];
    if(isset($seenMicroLessons[$lessonId]))continue;
    $seenMicroLessons[$lessonId]=true;
    $microUnits=json_decode((string)$r['units'],true);
    $total=is_array($microUnits)?count($microUnits):0;
    if($total<1)continue;
    $variantKey=$lessonId.':'.$r['count_mode'].':'.(int)$r['unit_count'];
    $prog=$microProg[$variantKey]??['checked'=>0,'correct'=>0];
    $checked=min((int)$prog['checked'],$total);$correct=min((int)$prog['correct'],$checked);
    $microLessons[]=['id'=>$lessonId,'title'=>$r['title'],'subjectId'=>(int)$r['subject_id'],'subject'=>$r['subject_name'],'total'=>$total,'checked'=>$checked,'correct'=>$correct];
    $microChecked+=$checked;$microCorrect+=$correct;
  }
}catch(PDOException $e){$microLessons=[];$microChecked=0;$microCorrect=0;}
$microSubjectOptions=[];
foreach($microLessons as $microLesson){
  $microSubjectOptions[$microLesson['subjectId']]=$microLesson['subject'];
}
asort($microSubjectOptions,SORT_NATURAL|SORT_FLAG_CASE);
$requestedMicroSubject=filter_var($_GET['micro_subject_id']??null,FILTER_VALIDATE_INT);
$microSubjectFilter=$requestedMicroSubject!==false&&isset($microSubjectOptions[$requestedMicroSubject])?(int)$requestedMicroSubject:0;
if($microSubjectFilter){
  $microLessons=array_values(array_filter($microLessons,static fn($lesson)=>(int)$lesson['subjectId']===$microSubjectFilter));
}
$microChecked=array_sum(array_column($microLessons,'checked'));
$microCorrect=array_sum(array_column($microLessons,'correct'));
$microAcc=$microChecked>0?(int)round($microCorrect/$microChecked*100):0;
$microStarted=count(array_filter($microLessons,fn($m)=>$m['checked']>0));
$microChartLessons=array_slice($microLessons,0,8);
$microChartData=[
  'labels'=>array_column($microChartLessons,'title'),
  'subjects'=>array_column($microChartLessons,'subject'),
  'completion'=>array_map(static fn($lesson)=>round($lesson['checked']/$lesson['total']*100,1),$microChartLessons),
  'accuracy'=>array_map(static fn($lesson)=>$lesson['checked']>0?round($lesson['correct']/$lesson['checked']*100,1):null,$microChartLessons),
  'checked'=>array_column($microChartLessons,'checked'),
  'totals'=>array_column($microChartLessons,'total'),
];
$microChartJson=json_encode($microChartData,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT);
 
$tLabels=json_encode(array_column($trendData,'dt'));
$tVals=json_encode(array_map(fn($r)=>$r['avg'],[]));
$tVals=json_encode(array_column($trendData,'avg'));
$pageTitle='Analytics – StudiMate';
$topbarTitle='Analytics';
$topbarDescription='See your quiz results and study progress across subjects.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <div class="analytics-page-heading">
    <span class="analytics-page-kicker">Study overview</span>
    <h1>Your progress.</h1>
    <p>Analytics &bull; <?=date('M j')?>–<?=date('M j, Y')?></p>
  </div>
<?php $analyticsBanner=ob_get_clean();ob_start();?>
  <!-- MINI STATS ROW -->
  <div class="grid-3 analytics-summary-grid mb-6">
    <div class="analytics-stat analytics-stat-featured">
      <div class="analytics-stat-val"><?=$stats['avg']?>%</div>
      <div class="analytics-stat-label">Average score</div>
    </div>
    <div class="analytics-stat">
      <div class="analytics-stat-val"><?=$stats['attempts']?></div>
      <div class="analytics-stat-label">Quiz attempts</div>
    </div>
    <div class="analytics-stat">
      <div class="analytics-stat-val"><?=$stats['total']?></div>
      <div class="analytics-stat-label">Lessons practiced</div>
    </div>
    <div class="analytics-stat">
      <div class="analytics-stat-val"><?=$cards?></div>
      <div class="analytics-stat-label">Flashcard sets</div>
    </div>
  </div>
<?php $analyticsSummary=ob_get_clean();ob_start();?>
  <!-- QUIZ SCORE TREND -->
  <div class="card analytics-panel analytics-panel-trend">
    <div class="card-header analytics-panel-heading"><h3>Score trend</h3><span class="analytics-period-label">Last 7 days</span></div>
    <div class="card-body">
      <?php if(empty($trendData)):?>
      <div class="empty-state"><i class="fas fa-chart-line"></i><h4>No data yet</h4><p>Take quizzes to see your score trend.</p></div>
      <?php else:?>
    <p class="analytics-chart-description">Daily average score · dashed line marks the 70% target.</p>
    <div class="analytics-chart-container">
      <canvas id="trendChart" role="img" aria-label="Quiz score trend over recent days chart"></canvas>
    </div>
      <?php endif;?>
    </div>
  </div>
 
  <!-- QUIZ SCORES BY SUBJECT -->
  <div class="card analytics-panel analytics-panel-scores">
    <div class="card-header analytics-score-header">
      <h3>Quiz score breakdown</h3>
      <?php if(!empty($quizAttempts)):?>
      <div class="analytics-chart-controls">
        <?php if(count($quizSubjectOptions)>1):?>
        <div class="analytics-chart-mode-label">
          <select class="analytics-chart-mode analytics-chart-subject" id="scoreChartSubject"
                  aria-label="Filter quiz scores by subject">
            <option value="all">All subjects</option>
            <?php foreach($quizSubjectOptions as $subjectId=>$subjectName):?>
            <option value="<?=(int)$subjectId?>"><?=htmlspecialchars($subjectName)?></option>
            <?php endforeach;?>
          </select>
        </div>
        <?php endif;?>
        <div class="analytics-chart-mode-label">
          <select class="analytics-chart-mode" id="scoreChartMode" aria-label="Score breakdown">
            <option value="subject">By subject</option>
            <option value="lesson">By lesson</option>
            <option value="attempt">Attempts (latest 20)</option>
          </select>
        </div>
      </div>
      <?php endif;?>
    </div>
    <div class="card-body">
    <?php if(empty($quizAttempts)):?>
      <div class="empty-state"><i class="fas fa-chart-bar"></i><h4>No quiz data yet</h4></div>
      <?php else:?>
      <div class="analytics-chart-container">
        <canvas id="subChart" role="img" aria-label="Quiz scores by subject chart"></canvas>
      </div>
      <?php endif;?>
    </div>
  </div>
 
  <?php if(!empty($quizProgressData)):?>
  <div class="card analytics-panel analytics-panel-lesson-progress">
    <div class="card-header analytics-attempts-header">
      <h3>Progress by lesson</h3>
      <div class="analytics-chart-mode-label">
        <select class="analytics-chart-mode analytics-progress-lesson-select" id="quizProgressLesson"
                aria-label="Choose a lesson to view quiz progress">
          <?php foreach($quizProgressData as $lessonId=>$series):?>
          <option value="<?=(int)$lessonId?>"><?=htmlspecialchars($series['label'])?></option>
          <?php endforeach;?>
        </select>
      </div>
    </div>
    <div class="card-body">
      <p class="analytics-chart-description">Latest quiz scores for this lesson · hover over a point for the date.</p>
      <div class="analytics-chart-container">
        <canvas id="quizProgressChart" role="img" aria-label="Quiz score progress by attempt"></canvas>
      </div>
    </div>
  </div>
  <?php endif;?>

  <!-- MICROLEARNING -->
  <div class="card analytics-panel analytics-panel-micro">
    <div class="card-header analytics-score-header">
      <h3>⚡ Microlearning</h3>
      <?php if($microSubjectOptions):?>
      <form method="get" class="analytics-chart-controls">
        <div class="analytics-chart-mode-label">
          <select class="analytics-chart-mode" id="microSubjectFilter" name="micro_subject_id"
                  aria-label="Filter microlearning by subject" onchange="this.form.submit()">
            <option value="all" <?=$microSubjectFilter===0?'selected':''?>>All subjects</option>
            <?php foreach($microSubjectOptions as $subjectId=>$subjectName):?>
            <option value="<?=(int)$subjectId?>" <?=$microSubjectFilter===(int)$subjectId?'selected':''?>><?=htmlspecialchars($subjectName)?></option>
            <?php endforeach;?>
          </select>
        </div>
      </form>
      <?php endif;?>
    </div>
    <div class="card-body">
      <?php if(empty($microLessons)):?>
      <div class="empty-state"><i class="fas fa-bolt"></i><h4>No microlearning yet</h4><p>Open Microlearning to study a lesson in short units with quick checks.</p></div>
      <?php else:?>
      <div class="analytics-micro-summary">
        <span><strong><?=$microChecked?></strong> units checked</span>
        <span><strong><?=$microAcc?>%</strong> quick-check accuracy</span>
        <span><strong><?=$microStarted?></strong> lessons started</span>
      </div>
      <p class="analytics-chart-description">Completion and quick-check accuracy by lesson · showing up to 8 lessons.</p>
      <div class="analytics-chart-container analytics-micro-chart-container">
        <canvas id="microlearningChart" role="img" aria-label="Microlearning completion and quick-check accuracy by lesson"></canvas>
      </div>
      <p class="text-sm text-muted" style="margin:6px 0 0">Quick checks are tracked separately from quiz scores and do not change your review schedule.</p>
      <?php endif;?>
    </div>
  </div>
 
  <!-- WEAK TOPICS -->
  <?php if(!empty($weakTopics)):?>
  <div class="card analytics-panel analytics-panel-weak">
    <div class="card-header">
      <h3><i class="fas fa-chart-line" aria-hidden="true"></i> Weak Topics</h3>
    </div>
    <div class="card-body">
      <div class="analytics-weak-topics">
      <?php foreach($weakTopics as $wt):
        $p=(int)$wt['avg_pct'];
      ?>
      <div class="weak-topic">
        <div class="weak-topic-header">
          <span><?=htmlspecialchars($wt['subject_name'])?> — <?=htmlspecialchars($wt['title'])?></span>
          <span class="weak-topic-pct"><?=$p?>%</span>
        </div>
        <div class="weak-bar"><div class="weak-fill" style="width:<?=$p?>%"></div></div>
      </div>
      <?php endforeach;?>
      </div>
      <button class="btn btn-accent-outline w-full mt-4" style="border-radius:var(--radius-sm)"
              onclick="window.location='recommendations.php'">
        Generate Focused Review
      </button>
    </div>
  </div>
  <?php endif;?>
 
<?php
$analyticsMain=ob_get_clean();
renderModulePageLayout([
  'banner'=>$analyticsBanner,
  'left'=>$analyticsSummary,
  'content'=>$analyticsMain,
],'analytics-page');
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script src="../assets/js/main.js?v=<?=filemtime(__DIR__ . '/../assets/js/main.js')?>"></script>
<?php if(!empty($trendData)):?>
<script>
const trendChartCanvas=document.getElementById('trendChart');
const trendChartContext=trendChartCanvas.getContext('2d');
const trendChartGradient=trendChartContext.createLinearGradient(0,0,0,260);
trendChartGradient.addColorStop(0,'rgba(112,84,235,.28)');
trendChartGradient.addColorStop(1,'rgba(112,84,235,0)');
const trendChartStyles=getComputedStyle(document.documentElement);
const trendGridColor=trendChartStyles.getPropertyValue('--border').trim()||'#E2E8F0';
const trendTextColor=trendChartStyles.getPropertyValue('--text-light').trim()||'#64748B';
new Chart(document.getElementById('trendChart'),{
  type:'line',
  data:{
    labels:<?=$tLabels?>.map(date=>new Intl.DateTimeFormat(undefined,{weekday:'short',day:'numeric'}).format(new Date(date+'T00:00:00'))),
    datasets:[
      {label:'Average score',data:<?=$tVals?>,borderColor:'#7054EB',backgroundColor:trendChartGradient,borderWidth:3,pointRadius:4,pointHoverRadius:7,pointBackgroundColor:'#fff',pointBorderColor:'#7054EB',pointBorderWidth:2,tension:.36,fill:true},
      {label:'70% target',data:<?=$tLabels?>.map(()=>70),borderColor:'#14B8A6',borderWidth:1.5,borderDash:[6,5],pointRadius:0,fill:false},
    ],
  },
  options:{
    responsive:true,maintainAspectRatio:false,
    interaction:{mode:'index',intersect:false},
    plugins:{
      legend:{position:'top',align:'end',labels:{color:trendTextColor,usePointStyle:true,pointStyle:'circle',boxWidth:7,boxHeight:7,font:{size:10}}},
      tooltip:{callbacks:{label:context=>context.dataset.label+': '+context.parsed.y+'%'}},
    },
    scales:{
      y:{min:0,max:100,grid:{color:trendGridColor},ticks:{stepSize:20,color:trendTextColor,callback:value=>value+'%',font:{size:10}}},
      x:{grid:{display:false},ticks:{color:trendTextColor,maxRotation:0,font:{size:10}}},
    },
  },
});
</script>
<?php endif;?>
<?php if(!empty($quizAttempts)):?>
<script>
const scoreChartData=<?=json_encode($scoreChartData,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT)?>;
const scoreChartMode=document.getElementById('scoreChartMode');
const scoreChartSubject=document.getElementById('scoreChartSubject');
const scoreChartCanvas=document.getElementById('subChart');
const scoreChartContainer=scoreChartCanvas.parentElement;
const chartStyles=getComputedStyle(document.documentElement);
const chartGridColor=chartStyles.getPropertyValue('--border').trim()||'#E2E8F0';
const chartTextColor=chartStyles.getPropertyValue('--text-light').trim()||'#64748B';
let currentScoreMode=scoreChartMode.value;
let visibleScoreLabels=[];
function getVisibleScoreData(){
  const data=scoreChartData[currentScoreMode];
  const selectedSubject=scoreChartSubject?scoreChartSubject.value:'all';
  let indexes=data.labels.map((_,index)=>index).filter(index=>selectedSubject==='all'||String(data.subjectIds[index])===selectedSubject);
  if(currentScoreMode==='attempt')indexes=indexes.slice(-20);
  return{
    labels:indexes.map(index=>{
      const label=data.labels[index];
      return selectedSubject==='all'&&currentScoreMode!=='subject'?data.subjectNames[index]+' — '+label:label;
    }),
    scores:indexes.map(index=>data.scores[index]),
    colors:indexes.map(index=>data.colors[index]),
  };
}
let visibleScoreData=getVisibleScoreData();
visibleScoreLabels=visibleScoreData.labels;
const scoreChart=new Chart(scoreChartCanvas,{
  type:'bar',
  data:{labels:visibleScoreData.labels,datasets:[{label:'Average score',data:visibleScoreData.scores,backgroundColor:visibleScoreData.colors,borderRadius:6,borderSkipped:false}]},
  options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{callbacks:{label:context=>context.dataset.label+': '+context.parsed.x+'%'}}},scales:{x:{min:0,max:100,grid:{color:chartGridColor},ticks:{stepSize:20,color:chartTextColor,callback:v=>v+'%',font:{size:10}}},y:{grid:{display:false},ticks:{autoSkip:true,maxTicksLimit:8,color:chartTextColor,font:{size:10},callback(value,index){const label=visibleScoreLabels[index]||String(value);return label.length>22?label.slice(0,19)+'…':label}}}}}
});
function updateScoreChart(){
  currentScoreMode=scoreChartMode.value;
  visibleScoreData=getVisibleScoreData();
  visibleScoreLabels=visibleScoreData.labels;
  const selectedSubject=scoreChartSubject?scoreChartSubject.selectedOptions[0].textContent:'';
  const subjectDescription=scoreChartSubject&&scoreChartSubject.value!=='all'?' for '+selectedSubject:'';
  const chartDescription=currentScoreMode==='subject'?'Quiz scores by subject':currentScoreMode==='lesson'?'Average quiz scores by lesson':'Individual quiz attempts by lesson';
  scoreChartCanvas.setAttribute('aria-label',chartDescription+subjectDescription+' chart');
  scoreChartContainer.style.height=Math.max(230,Math.min(360,visibleScoreData.labels.length*32))+'px';
  scoreChart.data.labels=visibleScoreData.labels;
  scoreChart.data.datasets[0].label=currentScoreMode==='attempt'?'Quiz score':'Average score';
  scoreChart.data.datasets[0].data=visibleScoreData.scores;
  scoreChart.data.datasets[0].backgroundColor=visibleScoreData.colors;
  scoreChart.update();
}
scoreChartMode.addEventListener('change',updateScoreChart);
if(scoreChartSubject)scoreChartSubject.addEventListener('change',updateScoreChart);
</script>
<?php endif;?>
<?php if(!empty($quizProgressData)):?>
<script>
const quizProgressData=<?=json_encode($quizProgressData,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT)?>;
const quizProgressLesson=document.getElementById('quizProgressLesson');
const quizProgressCanvas=document.getElementById('quizProgressChart');
const quizProgressChartStyles=getComputedStyle(document.documentElement);
const quizProgressGridColor=quizProgressChartStyles.getPropertyValue('--border').trim()||'#E2E8F0';
const quizProgressTextColor=quizProgressChartStyles.getPropertyValue('--text-light').trim()||'#64748B';
let currentQuizProgress=quizProgressData[quizProgressLesson.value];
function getVisibleQuizProgress(series){
  const start=Math.max(0,series.scores.length-12);
  return{
    start,
    scores:series.scores.slice(start),
    dates:series.dates.slice(start),
    labels:series.scores.slice(start).map((_,index)=>'Attempt '+(start+index+1)),
  };
}
let visibleQuizProgress=getVisibleQuizProgress(currentQuizProgress);
const quizProgressChart=new Chart(quizProgressCanvas,{
  type:'line',
  data:{
    labels:visibleQuizProgress.labels,
    datasets:[{
      label:'Quiz score',
      data:visibleQuizProgress.scores,
      borderColor:currentQuizProgress.color,
      backgroundColor:'rgba(112,84,235,.12)',
      borderWidth:3,
      pointRadius:4,
      pointHoverRadius:6,
      tension:0.35,
      fill:true,
    }],
  },
  options:{
    responsive:true,
    maintainAspectRatio:false,
    plugins:{
      legend:{display:false},
      tooltip:{
        callbacks:{
          title(items){
            const index=items[0].dataIndex;
            return visibleQuizProgress.labels[index]+' · '+visibleQuizProgress.dates[index];
          },
          label(context){return 'Score: '+context.parsed.y+'%'},
        },
      },
    },
    scales:{
      x:{grid:{display:false},ticks:{color:quizProgressTextColor,font:{size:11}}},
      y:{min:0,max:100,grid:{color:quizProgressGridColor},ticks:{color:quizProgressTextColor,callback:value=>value+'%',font:{size:11}}},
    },
  },
});
quizProgressLesson.addEventListener('change',()=>{
  currentQuizProgress=quizProgressData[quizProgressLesson.value];
  visibleQuizProgress=getVisibleQuizProgress(currentQuizProgress);
  quizProgressChart.data.labels=visibleQuizProgress.labels;
  quizProgressChart.data.datasets[0].data=visibleQuizProgress.scores;
  quizProgressChart.data.datasets[0].borderColor=currentQuizProgress.color;
  quizProgressChart.data.datasets[0].backgroundColor='rgba(112,84,235,.12)';
  quizProgressCanvas.setAttribute('aria-label','Quiz score progress by attempt for '+currentQuizProgress.label);
  quizProgressChart.update();
});
</script>
<?php endif;?>
<?php if(!empty($microLessons)):?>
<script>
const microlearningChartData=<?=$microChartJson?>;
const microlearningChartStyles=getComputedStyle(document.documentElement);
const microlearningGridColor=microlearningChartStyles.getPropertyValue('--border').trim()||'#E2E8F0';
const microlearningTextColor=microlearningChartStyles.getPropertyValue('--text-light').trim()||'#64748B';
new Chart(document.getElementById('microlearningChart'),{
  type:'bar',
  data:{
    labels:microlearningChartData.labels,
    datasets:[
      {label:'Completion',data:microlearningChartData.completion,backgroundColor:'rgba(112,84,235,.82)',borderRadius:5,borderSkipped:false,maxBarThickness:16},
      {label:'Quick-check accuracy',data:microlearningChartData.accuracy,backgroundColor:'rgba(20,184,166,.82)',borderRadius:5,borderSkipped:false,maxBarThickness:16},
    ],
  },
  options:{
    indexAxis:'y',responsive:true,maintainAspectRatio:false,
    plugins:{
      legend:{position:'bottom',align:'start',labels:{color:microlearningTextColor,usePointStyle:true,pointStyle:'circle',boxWidth:7,boxHeight:7,font:{size:10}}},
      tooltip:{
        callbacks:{
          title(items){const index=items[0].dataIndex;return microlearningChartData.subjects[index]+' — '+microlearningChartData.labels[index]},
          label(context){
            if(context.datasetIndex===1&&context.raw===null)return 'Quick-check accuracy: no checks yet';
            const value=Math.round(Number(context.raw))+'%';
            return context.dataset.label+': '+value+(context.datasetIndex===0?' ('+microlearningChartData.checked[context.dataIndex]+'/'+microlearningChartData.totals[context.dataIndex]+' units)':'');
          },
        },
      },
    },
    scales:{
      x:{min:0,max:100,grid:{color:microlearningGridColor},ticks:{stepSize:25,color:microlearningTextColor,callback:value=>value+'%',font:{size:10}}},
      y:{grid:{display:false},ticks:{autoSkip:false,color:microlearningTextColor,font:{size:10},callback(value,index){const label=microlearningChartData.labels[index]||String(value);return label.length>20?label.slice(0,17)+'…':label}}},
    },
  },
});
</script>
<?php endif;?>
</body></html>
