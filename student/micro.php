<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header('Location: ../index.php');exit;}
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/content_helpers.php';
require __DIR__ . '/../includes/micro_helpers.php';
require_once __DIR__ . '/../includes/content_reuse_helpers.php';
require_once __DIR__ . '/../includes/admin_helpers.php';
require_once __DIR__ . '/../config/env.php';

$uid=(int)$_SESSION['user_id'];
$redirectToStudy=static function(int $lessonId,bool $open=false):void{
  $url='study.php?lesson_id='.$lessonId.'&tab=microlearning';
  if($open)$url.='&open=1';
  header('Location: '.$url);
  exit;
};

if($_SERVER['REQUEST_METHOD']!=='POST'){
  $lessonId=filter_var($_GET['lesson_id']??null,FILTER_VALIDATE_INT);
  if($lessonId===false||$lessonId===null||$lessonId<1){
    header('Location: ai_tools.php');
    exit;
  }
  $redirectToStudy((int)$lessonId,isset($_GET['open']));
}

$lessonId=filter_var($_POST['lesson_id']??null,FILTER_VALIDATE_INT);
if($lessonId===false||$lessonId===null||$lessonId<1){
  http_response_code(400);
  exit('Choose a valid lesson.');
}
$lessonId=(int)$lessonId;

$submittedToken=$_POST['csrf_token']??null;
if(!is_string($submittedToken)||!hash_equals((string)($_SESSION['csrf_token']??''),$submittedToken)){
  $_SESSION['microlearning_error']='Your session expired. Reload the page and try again.';
  $redirectToStudy($lessonId);
}

$lessonQuery=$pdo->prepare('SELECT l.*,s.subject_name FROM lessons l JOIN subjects s ON s.id=l.subject_id WHERE l.id=? AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL');
$lessonQuery->execute([$lessonId,$uid]);
$lesson=$lessonQuery->fetch();
if(!$lesson){
  http_response_code(404);
  exit('Lesson not found.');
}

$sourceText=microLessonText($pdo,$uid,$lesson);
if(microWordCount($sourceText)<=10){
  $_SESSION['microlearning_error']='We couldn\'t read text from this file.';
  $redirectToStudy($lessonId);
}

$force=($_POST['force_regenerate']??'')==='1';
$autoCapacity=MICRO_MAX_TARGET_UNITS;
$cachedUnits=$force?null:microLoad($pdo,$lesson,null,'auto');
if($cachedUnits!==null&&count($cachedUnits)>$autoCapacity)$cachedUnits=null;
if(!$force&&$cachedUnits!==null){
  $match=contentReuseFindBestMatch($pdo,$lesson,(int)$lesson['subject_id']);
  $reuse=$match?[
    'original_lesson_id'=>(int)$match['id'],
    'original_user_id'=>(int)$match['user_id'],
    'match_type'=>(string)$match['match_type'],
    'similarity'=>(float)$match['similarity'],
  ]:null;
  contentReuseRecordLessonEvent($pdo,$lesson,'microlearning','reused',$reuse);
  logActivity($pdo,$uid,'microlearning','cache');
  $redirectToStudy($lessonId,true);
}

$apiKey=getenv('GEMINI_API_KEY')?:($_ENV['GEMINI_API_KEY']??'');
$generationError=null;
$sectionReuseStats=[];
$materialOptions=[
  'source_hash'=>(string)$lesson['content_hash'],
  'source_version'=>(int)($lesson['version']??1),
  'variant'=>['count_mode'=>'auto'],
];
$materialResult=getOrGenerateMaterial(
  $pdo,
  (int)$lesson['subject_id'],
  $lessonId,
  'microlearning',
  $materialOptions,
  static function() use ($pdo,$uid,$lesson,$apiKey,&$generationError,&$sectionReuseStats,$force){
    return microGenerate($pdo,$uid,$lesson,$apiKey,$generationError,null,'auto',$sectionReuseStats,$force);
  },
  static function(array $units) use ($pdo,$lesson){
    microSave($pdo,$lesson,$units,'auto');
    $query=$pdo->prepare('SELECT id FROM micro_units WHERE lesson_id=? AND source_version=? AND count_mode=? AND unit_count=?');
    $query->execute([(int)$lesson['id'],(int)($lesson['version']??1),'auto',count($units)]);
    return ['storage_table'=>'micro_units','material_id'=>(int)$query->fetchColumn(),'already_registered'=>true];
  },
  $force
);
$generated=$materialResult['content'];
if(!empty($materialResult['cached'])){
  $reuse=null;
  if(($materialResult['match_type']??'')==='similar'){
    $reuse=[
      'original_lesson_id'=>0,
      'original_user_id'=>0,
      'match_type'=>'similar',
      'similarity'=>(float)($materialResult['similarity']??0),
    ];
  }else{
    $match=contentReuseFindBestMatch($pdo,$lesson,(int)$lesson['subject_id']);
    $reuse=$match?[
      'original_lesson_id'=>(int)$match['id'],
      'original_user_id'=>(int)$match['user_id'],
      'match_type'=>(string)$match['match_type'],
      'similarity'=>(float)$match['similarity'],
    ]:null;
  }
  contentReuseRecordLessonEvent($pdo,$lesson,'microlearning','reused',$reuse);
  logActivity($pdo,$uid,'microlearning','cache');
  $redirectToStudy($lessonId,true);
}
if($generated===null){
  logActivity($pdo,$uid,'microlearning','ai','error',$generationError);
}else{
  $generatedSections=(int)($sectionReuseStats['generated_sections']??0);
  $rebuiltLegacySections=(int)($sectionReuseStats['rebuilt_legacy_sections']??0);
  logActivity($pdo,$uid,'microlearning',$generatedSections===0&&$rebuiltLegacySections===0?'cache':'ai','ok',$generationError);
}
if($generated===null){
  $_SESSION['microlearning_error']=$generationError??'AI could not generate the units. Try again.';
  $redirectToStudy($lessonId);
}

if((int)($sectionReuseStats['reused_sections']??0)>0){
  contentReuseRecordLessonEvent($pdo,$lesson,'microlearning','reused',$sectionReuseStats['reuse_info']??null);
}
if((int)($sectionReuseStats['generated_sections']??0)>0||(int)($sectionReuseStats['rebuilt_legacy_sections']??0)>0){
  contentReuseRecordLessonEvent($pdo,$lesson,'microlearning','generated');
}
if($force)microResetProgress($pdo,$uid,$lesson,count($generated),'auto');
$redirectToStudy($lessonId,true);
