<?php
session_start();
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require '../config/db.php';
require '../includes/content_helpers.php';
require '../includes/study_helpers.php';
require_once '../includes/generation_count_helpers.php';
require_once '../includes/content_reuse_helpers.php';
require_once '../includes/admin_helpers.php';
require_once '../includes/page_layout.php';
require_once '../config/env.php';
$uid=$_SESSION['user_id'];$base='../';

$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$outputTypes=['explanation','quiz','flashcard'];
$countChoices=['auto'=>25,'10'=>10,'15'=>15,'25'=>25];
$invalidCountModes=[];
$readCountMode=static function(string $field,string $default)use(&$invalidCountModes,$countChoices):string{
  $value=$_SERVER['REQUEST_METHOD']==='POST'?($_POST[$field]??$default):($_GET[$field]??$default);
  if(is_string($value)&&isset($countChoices[$value]))return $value;
  $invalidCountModes[$field==='quiz_count'?'quiz':'flashcard']=true;
  return $default;
};
$quizCountMode=$readCountMode('quiz_count','15');
$fcCountMode=$readCountMode('flashcard_count','15');
$quizCount=$countChoices[$quizCountMode];
$fcCount=$countChoices[$fcCountMode];
$wanted=['quiz'=>$quizCount,'flashcard'=>$fcCount,'explanation'=>0];
$countModes=['quiz'=>$quizCountMode,'flashcard'=>$fcCountMode,'explanation'=>'fixed'];
$selectedType=$_GET['tab']??'explanation';
if(!in_array($selectedType,$outputTypes,true))$selectedType='explanation';
$submittedTypes=$_SERVER['REQUEST_METHOD']==='POST'?($_POST['types']??[]):[$selectedType];
if(!is_array($submittedTypes))$submittedTypes=[$submittedTypes];
$selectedTypes=array_values(array_unique(array_filter($submittedTypes,fn($type)=>is_string($type)&&in_array($type,$outputTypes,true))));
$submittedLessonId=$_SERVER['REQUEST_METHOD']==='POST'?($_POST['lesson_id']??0):($_GET['lesson_id']??0);
if(is_array($submittedLessonId))$submittedLessonId=reset($submittedLessonId);
if(!$submittedLessonId&&!empty($_GET['lesson_ids']))$submittedLessonId=is_array($_GET['lesson_ids'])?reset($_GET['lesson_ids']):$_GET['lesson_ids'];
$selectedLessonIds=[];
$allowExtended=true;
if(is_scalar($submittedLessonId)&&(int)$submittedLessonId>0)$selectedLessonIds[]=(int)$submittedLessonId;

// Get all lessons for dropdown (grouped by subject)
$allLessons=$pdo->prepare("
  SELECT l.id,l.title,s.subject_name,s.color,s.subject_code,l.version
  FROM lessons l JOIN subjects s ON l.subject_id=s.id
  WHERE s.user_id=? ORDER BY s.subject_name,l.title
");
$allLessons->execute([$uid]);$lessonList=$allLessons->fetchAll();
if(!$selectedLessonIds&&$lessonList)$selectedLessonIds[]=(int)$lessonList[0]['id'];

// Resolve selected lessons only within the signed-in user's subjects.
$selectedLessons=[];
if($selectedLessonIds){
  $placeholders=implode(',',array_fill(0,count($selectedLessonIds),'?'));
  $lStmt=$pdo->prepare("SELECT l.*,s.subject_name,s.color,s.subject_code,s.id AS subject_id,s.user_id FROM lessons l JOIN subjects s ON l.subject_id=s.id WHERE l.id IN ($placeholders) AND s.user_id=?");
  $lStmt->execute([...$selectedLessonIds,$uid]);
  $byId=[];
  foreach($lStmt->fetchAll() as $row)$byId[(int)$row['id']]=$row;
  $selectedLessons=array_values(array_filter(array_map(fn($id)=>$byId[$id]??null,$selectedLessonIds)));
  $selectedLessonIds=array_map(fn($lesson)=>(int)$lesson['id'],$selectedLessons);
}
$lesson=$selectedLessons[0]??null;
$lesson_id=$lesson?(int)$lesson['id']:0;

$AI_KEY=getenv('GEMINI_API_KEY')?:($_ENV['GEMINI_API_KEY']??'');
$AI_MODEL=getenv('GEMINI_MODEL')?:($_ENV['GEMINI_MODEL']??'')?:'gemini-3.5-flash-lite';

function callGemini(string $system,string $user,string $apiKey,?string &$error=null):?string{
  global $AI_MODEL;
  $error=null;
  if(!$apiKey){$error='AI is not configured. Add GEMINI_API_KEY to the .env file.';return null;}
  if(!function_exists('curl_init')){$error='PHP cURL is not enabled. Enable the cURL extension and restart Apache.';return null;}
  $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($AI_MODEL).':generateContent';
  $ch=curl_init($url);
  curl_setopt_array($ch,[
    CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
    CURLOPT_POSTFIELDS=>json_encode([
      'systemInstruction'=>['parts'=>[['text'=>$system]]],
      'contents'=>[['role'=>'user','parts'=>[['text'=>$user]]]],
      'generationConfig'=>[
        'temperature'=>0.25,
        'maxOutputTokens'=>8192,
        'responseMimeType'=>'application/json',
      ],
    ],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
    CURLOPT_HTTPHEADER=>['Content-Type: application/json','x-goog-api-key: '.$apiKey],
    CURLOPT_TIMEOUT=>60,CURLOPT_CONNECTTIMEOUT=>10,
  ]);
  $res=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$curlError=curl_error($ch);curl_close($ch);
  if($res===false){
    $error=str_contains(strtolower($curlError),'resolve host')?'The server cannot resolve the Gemini API. Check the server DNS and internet connection.':'Could not connect to the Gemini API. Check the server network and TLS configuration.';
    return null;
  }
  $data=json_decode($res,true);
  if($status<200||$status>=300){
    $error=match($status){
      400,401,403=>'Gemini rejected the request. Check GEMINI_API_KEY and GEMINI_MODEL in .env.',
      404=>'Gemini model not found. Check GEMINI_MODEL in .env.',
      429=>'Gemini quota or rate limit reached. Wait a moment and try again.',
      500,502,503=>'Gemini is temporarily unavailable. Try again shortly.',
      default=>'Gemini request failed with HTTP '.$status.'.',
    };
    return null;
  }
  $text='';
  foreach(($data['candidates'][0]['content']['parts']??[]) as $part){
    if(is_string($part['text']??null))$text.=$part['text'];
  }
  if(trim($text)===''){$error='Gemini returned an empty response. Try again.';return null;}
  return trim($text);
}

function itemCountOf(string $type,string $content):?int{
  if($type==='quiz')return count(parseQuiz($content));
  if($type==='flashcard')return count(parseFC($content));
  return null;
}

function hasRequestedStudyItemCount(string $type,string $content,int $requested):bool{
  $count=itemCountOf($type,$content);
  return $count===null||$count>=$requested;
}

function studyGenerationKey(string $type,int $n,bool $allowExtended,?int $requestedN=null,string $countMode='fixed'):string{
  global $AI_MODEL;
  $settings=[
    'type'=>$type,'n'=>$n,'requested_n'=>$requestedN??$n,'allow_extended'=>$allowExtended,'model'=>$AI_MODEL,'prompt_version'=>2,
  ];
  if($countMode==='auto')$settings['count_mode']='auto';
  return hash('sha256',json_encode($settings,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));
}

function studyCacheType(string $type,int $n,bool $allowExtended,string $countMode='fixed'):string{
  global $AI_MODEL;
  $countSuffix=$countMode==='auto'?':countauto':'';
  return $type.':n'.$n.$countSuffix.':extended'.($allowExtended?'1':'0').':model'.substr(hash('sha256',$AI_MODEL),0,12);
}

function effectiveItemCount(string $text,int $maximum):int{
  return min($maximum,estimateStudyItemCapacity($text));
}

function limitStudySource(string $text,int $maxWords=3000):array{
  preg_match_all('/\S+/u',$text,$matches,PREG_OFFSET_CAPTURE);
  if(count($matches[0])<=$maxWords)return[$text,false];
  $lastWord=$matches[0][$maxWords-1];
  $end=(int)$lastWord[1]+strlen((string)$lastWord[0]);
  return[rtrim(substr($text,0,$end)),true];
}

function cachedLessonOutput(PDO $pdo,array $lesson,string $type,int $want,bool $allowExtended,string $generationKey,string $countMode='fixed',?array &$reuseInfo=null):?string{
  $reuseInfo=null;
  $query=$pdo->prepare('SELECT content FROM study_tools WHERE lesson_id=? AND type=? AND source_hash=? AND source_version=? AND generation_key=?');
  $query->execute([(int)$lesson['id'],$type,$lesson['content_hash'],(int)$lesson['version'],$generationKey]);
  $row=$query->fetch();
  $validationError=null;
  if($row&&validateStudyOutput($type,(string)$row['content'],$want,$allowExtended,$validationError)!==null
    &&($countMode==='auto'||hasRequestedStudyItemCount($type,(string)$row['content'],$want))){
    $reuseInfo=['original_lesson_id'=>(int)$lesson['id'],'original_user_id'=>(int)($lesson['user_id']??0),'match_type'=>'same','similarity'=>1.0];
    return $row['content'];
  }

  // Exact normalized sources are a cheap first check before consulting embeddings.
  $shared=$pdo->prepare('
    SELECT st.content,source_lesson.id AS source_lesson_id,source_subject.user_id AS source_user_id
    FROM study_tools st
    JOIN lessons source_lesson ON source_lesson.id=st.lesson_id
    JOIN subjects source_subject ON source_subject.id=source_lesson.subject_id
    WHERE source_lesson.id<>?
      AND (source_lesson.content_hash=? OR source_lesson.normalized_content_hash=?)
      AND st.type=?
      AND st.generation_key=?
      AND st.source_hash=source_lesson.content_hash
      AND st.source_version=source_lesson.version
    ORDER BY (source_lesson.normalized_content_hash=?) DESC,st.generated_at ASC,st.id ASC
  ');
  $shared->execute([(int)$lesson['id'],(string)$lesson['content_hash'],(string)($lesson['normalized_content_hash']??''),$type,$generationKey,(string)($lesson['normalized_content_hash']??'')]);
  while($candidate=$shared->fetch()){
    $content=(string)$candidate['content'];
    if(validateStudyOutput($type,$content,$want,$allowExtended,$validationError)===null
      ||($countMode!=='auto'&&!hasRequestedStudyItemCount($type,$content,$want)))continue;
    $save=$pdo->prepare('INSERT INTO study_tools (lesson_id,type,content,source_hash,source_version,generation_key) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content),source_hash=VALUES(source_hash),source_version=VALUES(source_version),generation_key=VALUES(generation_key),generated_at=CURRENT_TIMESTAMP');
    $save->execute([(int)$lesson['id'],$type,$content,(string)$lesson['content_hash'],(int)$lesson['version'],$generationKey]);
    $reuseInfo=['original_lesson_id'=>(int)$candidate['source_lesson_id'],'original_user_id'=>(int)$candidate['source_user_id'],'match_type'=>'same','similarity'=>1.0];
    return $content;
  }

  $semantic=contentReuseFindReusableOutput($pdo,$lesson,$type,$want,$generationKey,$allowExtended);
  if($semantic!==null&&hasRequestedStudyItemCount($type,(string)$semantic['content'],$want)){
    $save=$pdo->prepare('INSERT INTO study_tools (lesson_id,type,content,source_hash,source_version,generation_key) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content),source_hash=VALUES(source_hash),source_version=VALUES(source_version),generation_key=VALUES(generation_key),generated_at=CURRENT_TIMESTAMP');
    $save->execute([(int)$lesson['id'],$type,$semantic['content'],(string)$lesson['content_hash'],(int)$lesson['version'],$generationKey]);
    $reuseInfo=$semantic;
    return (string)$semantic['content'];
  }
  return null;
}

function contentReuseAiSourceEvent(PDO $pdo,array $lesson,string $event,?array $reuse=null):array{
  $topic=contentReuseEnsureTopicGroup($pdo,(int)$lesson['id']);
  return ['lesson'=>$lesson,'event'=>$event,'reuse'=>$reuse,'match'=>$topic['match']];
}

function storedLessonSource(PDO $pdo,int $userId,array $lesson):string{
  $query=$pdo->prepare('SELECT kc.content FROM lesson_chunks lc JOIN lessons l ON l.id=lc.lesson_id JOIN subjects s ON s.id=l.subject_id JOIN knowledge_chunks kc ON kc.id=lc.knowledge_chunk_id WHERE s.user_id=? AND lc.lesson_id=? AND lc.source_version=? ORDER BY lc.chunk_index');
  $query->execute([$userId,(int)$lesson['id'],lessonSourceVersion($lesson)]);
  $content=combineLessonChunkContent($query->fetchAll());
  return $content??(string)$lesson['raw_text'];
}

function generateLessonOutput(string $type,string $text,string $token,int $n,bool $allowExtended,?string &$error=null,string $countMode='fixed'):?string{
  $error=null;
  if(function_exists('set_time_limit'))set_time_limit(125);
  [$system,$user]=buildPrompt($type,$text,$n,$allowExtended);
  for($attempt=0;$attempt<2;$attempt++){
    $providerError=null;
    $response=callGemini($system,$user,$token,$providerError);
    if($response===null){$error=$providerError;return null;}
    $validationError=null;
    $validated=validateStudyOutput($type,$response,$n,$allowExtended,$validationError);
    if($validated!==null){
      $actualCount=itemCountOf($type,$validated);
      if($actualCount!==null&&$actualCount<$n&&$countMode!=='auto'){
        $error='This lesson can support about '.$actualCount.' reliable '.($type==='quiz'?'questions':'flashcards').'. '
          .'Choose Auto or a smaller count, or add more text.';
        return null;
      }
      return $validated;
    }
    if($attempt===0){
      $user.="\n\nYour previous response failed validation: ".$validationError." Return a corrected JSON response, with no markdown or extra text.";
    }
  }
  $error='Gemini returned invalid study content after one retry. Please try again.';
  return null;
}

function prepareLessonStudySource(PDO $pdo,int $userId,array $lesson,string $type,int $maximum,bool $allowExtended,string $countMode='fixed'):array{
  $text=storedLessonSource($pdo,$userId,$lesson);
  [$text,$truncated]=limitStudySource($text);
  $words=preg_split('/\s+/u',trim($text),-1,PREG_SPLIT_NO_EMPTY)?:[];
  $wordCount=count($words);
  $autoQuiz=$countMode==='auto'&&$type!=='explanation';
  if($wordCount<($autoQuiz?11:50)){
    return['lesson'=>$lesson,'topic'=>null,'text'=>$text,'word_count'=>$wordCount,'truncated'=>$truncated,'n'=>0,'capacity'=>0,'count_error'=>null,'generation_key'=>''];
  }
  $topic=contentReuseEnsureTopicGroup($pdo,(int)$lesson['id']);
  if(($topic['match_type']??'')==='similar'){
    $novel=contentReuseNovelLessonSource($pdo,$lesson,(int)$topic['topic_group_id']);
    if(trim($novel)!==''){
      $text=$novel;
      [$text,$truncated]=limitStudySource($text);
      $words=preg_split('/\s+/u',trim($text),-1,PREG_SPLIT_NO_EMPTY)?:[];
      $wordCount=count($words);
    }
  }
  $capacity=$type==='explanation'?0:effectiveItemCount($text,25);
  $count=$type==='explanation'?0:($autoQuiz?max(1,$capacity):$maximum);
  $countError=$type!=='explanation'&&!$autoQuiz&&$maximum>$capacity
    ?'This lesson can support about '.$capacity.' reliable '.($type==='quiz'?'questions':'flashcards').'. Choose Auto or a smaller count, or add more text.'
    :null;
  return[
    'lesson'=>$lesson,
    'topic'=>$topic,
    'text'=>$text,
    'word_count'=>$wordCount,
    'truncated'=>$truncated,
    'n'=>$count,
    'capacity'=>$capacity,
    'count_error'=>$countError,
    'generation_key'=>studyGenerationKey($type,$count,$allowExtended,$maximum,$countMode),
  ];
}

function storeCombinedStudyOutput(PDO $pdo,int $userId,string $cacheKey,string $type,array $lessons,string $content):void{
  $manifest=[];
  foreach($lessons as $source)$manifest[]=['id'=>(int)$source['id'],'version'=>(int)$source['version'],'content_hash'=>$source['content_hash']];
  $save=$pdo->prepare('INSERT INTO combined_study_tools (user_id,cache_key,type,source_manifest,content) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE source_manifest=VALUES(source_manifest),content=VALUES(content),generated_at=CURRENT_TIMESTAMP');
  $save->execute([$userId,$cacheKey,$type,json_encode($manifest,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$content]);
}

function getOrGen(PDO $pdo,int $userId,string $type,array $lessons,string $token,bool $force=false,int $want=0,bool $allowExtended=true,string $countMode='fixed'):array{
  $prepared=[];
  $warnings=[];
  foreach($lessons as $lesson){
    $source=prepareLessonStudySource($pdo,$userId,$lesson,$type,$want,$allowExtended,$countMode);
    $minimumWords=($type!=='explanation'&&$countMode==='auto')?11:50;
    if($source['word_count']<$minimumWords){
      $message=$source['word_count']<=10?'We couldn\'t read text from this file.':'Add more text so we can create reliable study material.';
      return['content'=>null,'cached'=>false,'combined'=>count($lessons)>1,'error'=>$message];
    }
    if(!empty($source['count_error']))return['content'=>null,'cached'=>false,'combined'=>count($lessons)>1,'error'=>$source['count_error']];
    if($source['truncated'])$warnings[]='Only the first 3,000 words were used. Split the file into separate lessons for complete coverage.';
    $prepared[]=$source;
  }
  $saveGenerationKey=count($prepared)===1?$prepared[0]['generation_key']:studyGenerationKey($type,$want,$allowExtended,$want,$countMode);
  $cacheType=studyCacheType($type,$want,$allowExtended,$countMode);
  $cacheKey=studyOutputCacheKey($lessons,$cacheType);
  $sharedCacheKey=sharedStudyOutputCacheKey($lessons,$cacheType);
  if(count($lessons)>1&&!$force){
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE user_id=? AND cache_key=? AND type=?');
    $query->execute([$userId,$cacheKey,$type]);
    $cached=$query->fetchColumn();
    if($cached!==false){
      $sourceEvents=[];
      foreach($lessons as $source)$sourceEvents[]=contentReuseAiSourceEvent($pdo,$source,'reused');
      return['content'=>$cached,'cached'=>true,'combined'=>true,'cache_key'=>$cacheKey,'generation_key'=>$saveGenerationKey,'source_events'=>$sourceEvents,'warning'=>implode(' ',$warnings),'error'=>null];
    }
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE cache_key=? AND type=? ORDER BY generated_at DESC LIMIT 1');
    $query->execute([$sharedCacheKey,$type]);
    $cached=$query->fetchColumn();
    if($cached!==false){
      storeCombinedStudyOutput($pdo,$userId,$cacheKey,$type,$lessons,(string)$cached);
      $sourceEvents=[];
      foreach($lessons as $source)$sourceEvents[]=contentReuseAiSourceEvent($pdo,$source,'reused');
      return['content'=>$cached,'cached'=>true,'combined'=>true,'cache_key'=>$cacheKey,'generation_key'=>$saveGenerationKey,'source_events'=>$sourceEvents,'warning'=>implode(' ',$warnings),'error'=>null];
    }
  }

  $generated=[];
  $sourceEvents=[];
  $usedAi=false;
  foreach($prepared as $source){
    $lesson=$source['lesson'];
    $reuseInfo=null;
    $content=$force?null:cachedLessonOutput($pdo,$lesson,$type,$source['n'],$allowExtended,$source['generation_key'],$countMode,$reuseInfo);
    if($content===null){
      if(!$token)return['content'=>null,'cached'=>false,'combined'=>count($lessons)>1,'error'=>'AI is not configured. Add GEMINI_API_KEY to the .env file.'];
      $generationError=null;
      $content=generateLessonOutput($type,$source['text'],$token,$source['n'],$allowExtended,$generationError,$countMode);
      if($content===null){
        $reason=$generationError??'AI could not generate content. Check GEMINI_API_KEY and provider availability.';
        return['content'=>null,'cached'=>false,'combined'=>count($lessons)>1,'error'=>$reason];
      }
      $usedAi=true;
      $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'generated');
    }else{
      $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'reused',$reuseInfo);
    }
    $lesson['tool_content']=$content;
    $generated[]=$lesson;
  }

  if(count($generated)===1)return['content'=>$generated[0]['tool_content'],'cached'=>!$usedAi,'combined'=>false,'generation_key'=>$saveGenerationKey,'n'=>$prepared[0]['n'],'source_events'=>$sourceEvents,'warning'=>implode(' ',$warnings),'error'=>null];
  $content=mergeStoredStudyContent($generated,$type);
  if($content===null)return['content'=>null,'cached'=>false,'combined'=>true,'error'=>'Stored outputs could not be combined.'];
  storeCombinedStudyOutput($pdo,$userId,$cacheKey,$type,$generated,$content);
  storeCombinedStudyOutput($pdo,$userId,$sharedCacheKey,$type,$generated,$content);
  return['content'=>$content,'cached'=>!$usedAi,'combined'=>true,'cache_key'=>$cacheKey,'generation_key'=>$saveGenerationKey,'n'=>array_sum(array_column($prepared,'n')),'source_events'=>$sourceEvents,'warning'=>implode(' ',$warnings),'error'=>null];
}

function getCachedOutput(PDO $pdo,int $userId,string $type,array $lessons,int $want=0,bool $allowExtended=true,string $countMode='fixed'):?array{
  if(!$lessons)return null;
  $prepared=[];
  $warnings=[];
  foreach($lessons as $lesson){
    $source=prepareLessonStudySource($pdo,$userId,$lesson,$type,$want,$allowExtended,$countMode);
    $minimumWords=($type!=='explanation'&&$countMode==='auto')?11:50;
    if($source['word_count']<$minimumWords||!empty($source['count_error']))return null;
    if($source['truncated'])$warnings[]='Only the first 3,000 words were used. Split the file into separate lessons for complete coverage.';
    $prepared[]=$source;
  }
  $cacheType=studyCacheType($type,$want,$allowExtended,$countMode);
  $cacheKey=studyOutputCacheKey($lessons,$cacheType);
  $sharedCacheKey=sharedStudyOutputCacheKey($lessons,$cacheType);
  if(count($lessons)>1){
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE user_id=? AND cache_key=? AND type=?');
    $query->execute([$userId,$cacheKey,$type]);
    $content=$query->fetchColumn();
    if($content!==false)return['content'=>$content,'cached'=>true,'combined'=>true,'warning'=>implode(' ',$warnings),'error'=>null];
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE cache_key=? AND type=? ORDER BY generated_at DESC LIMIT 1');
    $query->execute([$sharedCacheKey,$type]);
    $content=$query->fetchColumn();
    if($content!==false){
      storeCombinedStudyOutput($pdo,$userId,$cacheKey,$type,$lessons,(string)$content);
      return['content'=>$content,'cached'=>true,'combined'=>true,'warning'=>implode(' ',$warnings),'error'=>null];
    }
  }

  $withContent=[];
  foreach($prepared as $source){
    $lesson=$source['lesson'];
    $content=cachedLessonOutput($pdo,$lesson,$type,$source['n'],$allowExtended,$source['generation_key'],$countMode);
    if($content===null)return null;
    $lesson['tool_content']=$content;
    $withContent[]=$lesson;
  }
  if(count($withContent)===1)return['content'=>$withContent[0]['tool_content'],'cached'=>true,'combined'=>false,'warning'=>implode(' ',$warnings),'error'=>null];
  $content=mergeStoredStudyContent($withContent,$type);
  if($content===null)return null;
  storeCombinedStudyOutput($pdo,$userId,$cacheKey,$type,$lessons,$content);
  storeCombinedStudyOutput($pdo,$userId,$sharedCacheKey,$type,$lessons,$content);
  return['content'=>$content,'cached'=>true,'combined'=>true,'warning'=>implode(' ',$warnings),'error'=>null];
}

$outputResults=[];$outputErrors=[];$outputWarnings=[];$wasCached=false;$saveSuccess='';
// Unsaved generated outputs are cleared automatically after 1 minute.
$pendingTtl=60;
$expiredNotice='';
foreach(($_SESSION['pending_study_outputs']??[]) as $pendingKey=>$pendingItem){
  if(!is_array($pendingItem)||time()-(int)($pendingItem['created_at']??0)>=$pendingTtl){
    unset($_SESSION['pending_study_outputs'][$pendingKey]);
    $expiredNotice='Your generated outputs were cleared because they were not saved within 1 minute. Generate them again to save.';
  }
}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'generate';
  if($action==='save_outputs'){
    $postedTab=$_POST['tab']??$selectedType;
    $selectedType=is_string($postedTab)&&in_array($postedTab,$outputTypes,true)?$postedTab:'explanation';
  }else{
    $selectedType=$selectedTypes[0]??'explanation';
  }
  if(!hash_equals($csrfToken,(string)($_POST['csrf_token']??''))){
    $outputErrors[$selectedType]='Your session expired. Reload the page and try again.';
  }elseif(!$selectedLessons){
    $outputErrors[$selectedType]='Choose a lesson that belongs to your account.';
  }elseif($action==='save_outputs'){
    $pendingLesson=$selectedLessons[0];
    $postedTokens=$_POST['pending_tokens']??[];
    $pendingToSave=[];
    if(!is_array($postedTokens)){
      $outputErrors[$selectedType]='The generated outputs could not be verified. Reload and try again.';
    }else{
      foreach($outputTypes as $type){
        $pending=$_SESSION['pending_study_outputs'][$type]??null;
        $pendingValidationError=null;
        if(!is_array($pending)||!$pending||(int)$pending['lesson_id']!==(int)$pendingLesson['id']||$pending['type']!==$type||
          !hash_equals((string)$pending['content_hash'],(string)$pendingLesson['content_hash'])||
          (int)$pending['source_version']!==(int)$pendingLesson['version']||
          empty($pending['generation_key'])||
          validateStudyOutput($type,(string)($pending['content']??''),(int)($pending['n']??($wanted[$type]??0)),!empty($pending['allow_extended']),$pendingValidationError)===null){
          continue;
        }
        $token=$postedTokens[$type]??'';
        if(!is_string($token)||!hash_equals((string)$pending['token'],$token)){
          $outputErrors[$selectedType]='One or more generated outputs are no longer available to save. Generate them again.';
          $pendingToSave=[];
          break;
        }
        $pendingToSave[$type]=$pending;
      }
      if(!isset($outputErrors[$selectedType])&&!$pendingToSave){
        $outputErrors[$selectedType]='There are no new generated outputs to save.';
      }elseif(!isset($outputErrors[$selectedType])){
        try{
          $pdo->beginTransaction();
          $save=$pdo->prepare('INSERT INTO study_tools (lesson_id,type,content,source_hash,source_version,generation_key) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content),source_hash=VALUES(source_hash),source_version=VALUES(source_version),generation_key=VALUES(generation_key),generated_at=CURRENT_TIMESTAMP');
          foreach($pendingToSave as $type=>$pending){
            $save->execute([(int)$pendingLesson['id'],$type,$pending['content'],$pending['content_hash'],(int)$pending['source_version'],$pending['generation_key']]);
          }
          $pdo->commit();
          foreach(array_keys($pendingToSave) as $type)unset($_SESSION['pending_study_outputs'][$type]);
          $openTab=array_key_first($pendingToSave)?:'explanation';
          header('Location: study.php?lesson_id='.(int)$pendingLesson['id'].'&tab='.urlencode($openTab).'&saved=1');
          exit;
        }catch(Throwable $error){
          if($pdo->inTransaction())$pdo->rollBack();
          throw $error;
        }
      }
    }
  }elseif(!$selectedTypes){
    $outputErrors['selection']='Choose at least one study output.';
  }else{
    $force=!empty($_POST['force_regenerate']);
    if(function_exists('set_time_limit'))set_time_limit(125*max(1,count($selectedTypes)*count($selectedLessons)));
    foreach($selectedTypes as $type)unset($_SESSION['pending_study_outputs'][$type]);
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    $newPendingOutputs=[];
    foreach($selectedTypes as $type){
      if(isset($invalidCountModes[$type])){
        $outputErrors[$type]='Choose Auto, 10, 15, or 25 for this output.';
        continue;
      }
      $res=getOrGen($pdo,$uid,$type,$selectedLessons,$AI_KEY,$force,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
      logActivity($pdo,(int)$uid,$type,!empty($res['cached'])?'cache':'ai',empty($res['error'])?'ok':'error',$res['error']??null);
      if($res['content']!==null){
        foreach(($res['source_events']??[]) as $sourceEvent){
          if(!isset($sourceEvent['lesson']))continue;
          contentReuseRecordLessonEvent($pdo,$sourceEvent['lesson'],$type,$sourceEvent['event'],$sourceEvent['reuse']??null);
        }
        if(count($selectedLessons)>1){
          $combinedToolId=null;
          if(!empty($res['cache_key'])){
            $combinedIdQuery=$pdo->prepare('SELECT id FROM combined_study_tools WHERE user_id=? AND cache_key=? AND type=?');
            $combinedIdQuery->execute([(int)$uid,(string)$res['cache_key'],$type]);
            $storedCombinedId=$combinedIdQuery->fetchColumn();
            if($storedCombinedId!==false)$combinedToolId=(int)$storedCombinedId;
          }
          contentReuseRecordMixedEvent($pdo,(int)$uid,$selectedLessons,$res['source_events']??[],$combinedToolId);
        }
        $outputResults[$type]=$res['content'];
        if(!empty($res['warning']))$outputWarnings[$type]=$res['warning'];
        if(!$res['cached']){
          $newPendingOutputs[$type]=[
            'token'=>bin2hex(random_bytes(24)),
            'lesson_id'=>(int)$lesson['id'],
            'type'=>$type,
            'content_hash'=>(string)$lesson['content_hash'],
            'source_version'=>(int)$lesson['version'],
            'generation_key'=>(string)($res['generation_key']??studyGenerationKey($type,(int)($wanted[$type]??0),$allowExtended,(int)($wanted[$type]??0),$countModes[$type]??'fixed')),
            'n'=>(int)($res['n']??($wanted[$type]??0)),
            'allow_extended'=>$allowExtended,
            'content'=>$res['content'],
            'created_at'=>time(),
          ];
        }
      }
      if(!empty($res['error']))$outputErrors[$type]=$res['error'];
      $wasCached=$wasCached||$res['cached'];
    }
    if(session_status()!==PHP_SESSION_ACTIVE&&!session_start()){
      throw new RuntimeException('Could not restore the session after generating study content.');
    }
    foreach($newPendingOutputs as $type=>$pending)$_SESSION['pending_study_outputs'][$type]=$pending;
  }
}elseif($selectedLessons){
  if(isset($_GET['saved']))$saveSuccess='Generated study outputs saved to the '.$lesson['subject_name'].' subject.';
  foreach($selectedTypes as $type){
    $pending=$_SESSION['pending_study_outputs'][$type]??null;
    if(is_array($pending)&&(int)$pending['lesson_id']===$lesson_id&&$pending['type']===$type&&
      hash_equals((string)$pending['content_hash'],(string)$lesson['content_hash'])&&
      (int)$pending['source_version']===(int)$lesson['version']){
      $outputResults[$type]=$pending['content'];
    }else{
      $res=getCachedOutput($pdo,$uid,$type,$selectedLessons,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
      if($res){$outputResults[$type]=$res['content'];if(!empty($res['warning']))$outputWarnings[$type]=$res['warning'];$wasCached=true;}
    }
  }
}
foreach($outputTypes as $type){
  if($selectedLessons&&!isset($outputResults[$type])&&!isset($outputErrors[$type])){
    $res=getCachedOutput($pdo,$uid,$type,$selectedLessons,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
    if($res){$outputResults[$type]=$res['content'];if(!empty($res['warning']))$outputWarnings[$type]=$res['warning'];$wasCached=true;}
  }
}
$quizQs=isset($outputResults['quiz'])?parseQuiz($outputResults['quiz']):[];
$flashcards=isset($outputResults['flashcard'])?parseFC($outputResults['flashcard']):[];
$pendingSaveTypes=[];
if($lesson){
  foreach($outputTypes as $type){
    $pending=$_SESSION['pending_study_outputs'][$type]??null;
    if(is_array($pending)&&(int)$pending['lesson_id']===$lesson_id&&$pending['type']===$type&&
      hash_equals((string)$pending['content_hash'],(string)$lesson['content_hash'])&&
      (int)$pending['source_version']===(int)$lesson['version']){
      $pendingSaveTypes[$type]=$pending;
    }
  }
}

$showStatus=$_SERVER['REQUEST_METHOD']==='POST'||!empty($pendingSaveTypes);
$outputLabels=['explanation'=>'Summary','quiz'=>'Quiz','flashcard'=>'Flashcards'];
$selectedOutputLabels=[];
foreach($outputLabels as $type=>$label){
  if(in_array($type,$selectedTypes,true))$selectedOutputLabels[]=$label;
}

$pageTitle='AI Tools – StudiMate';
$topbarTitle='AI Tools';
include '../includes/header.php';
include '../includes/sidebar.php';
?>
<?php ob_start();?>
  <div class="card ai-picker-card">
    <div class="card-header"><h3>LESSON</h3></div>
    <div class="card-body">
      <?php if(!$lessonList):?>
      <p class="text-sm text-muted">Add a lesson before requesting study tools.</p>
      <?php else:?>
      <label for="lessonSelect" class="sr-only">Lesson</label>
      <select id="lessonSelect" class="form-control ai-lesson-select" onchange="window.location.href='ai_tools.php?lesson_id='+encodeURIComponent(this.value)+'&tab=<?=htmlspecialchars($selectedType,ENT_QUOTES)?>&quiz_count=<?=rawurlencode($quizCountMode)?>&flashcard_count=<?=rawurlencode($fcCountMode)?>'">
        <?php $currentSubject='';foreach($lessonList as $option):?>
        <?php if($currentSubject!==$option['subject_name']):?>
        <?php if($currentSubject!=='')echo '</optgroup>'; $currentSubject=$option['subject_name'];?>
        <optgroup label="<?=htmlspecialchars($currentSubject)?>">
        <?php endif;?>
          <option value="<?=(int)$option['id']?>" <?=(int)$option['id']===$lesson_id?'selected':''?>><?=htmlspecialchars($option['title'])?></option>
        <?php endforeach;if($currentSubject!=='')echo '</optgroup>';?>
      </select>
      <?php if($lesson):?>
      <div class="ai-lesson-context">Subject: <?=htmlspecialchars($lesson['subject_name'])?></div>
      <?php endif;?>
      <?php endif;?>
    </div>
  </div>
<?php $aiLessonPicker=ob_get_clean();ob_start();?>
  <?php if($lessonList):?>
  <form method="POST" id="aiGenerationForm" class="ai-generation-form">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
        <input type="hidden" name="lesson_id" value="<?=$lesson_id?>">
    <div class="ai-generation-layout">
      <div class="ai-generation-left">
        <?=$aiLessonPicker?>
        <section class="card ai-generator-card">
          <div class="card-header"><h3>STUDY OUTPUT</h3></div>
          <div class="card-body">
            <div class="output-picker ai-output-picker" role="group" aria-label="Study outputs">
              <?php foreach([
                'explanation'=>['Summary','fa-align-left','Key ideas of the lesson in a short read.'],
                'quiz'=>['Quiz','fa-question-circle','Choose how many questions to generate.'],
                'flashcard'=>['Flashcards','fa-clone','Choose how many cards to generate.'],
              ] as $type=>$option):?>
              <label class="ai-output-option">
                <input type="checkbox" name="types[]" value="<?=$type?>" <?=in_array($type,$selectedTypes,true)?'checked':''?>>
                <span class="ai-output-icon"><i class="fas <?=$option[1]?>" aria-hidden="true"></i></span>
                <span class="ai-output-title"><?=htmlspecialchars($option[0])?></span>
                <span class="ai-output-description"><?=htmlspecialchars($option[2])?></span>
              </label>
              <?php endforeach;?>
            </div>
            <div class="ai-count-options">
              <label for="quizCountSelect">Quiz question count
                <select id="quizCountSelect" class="form-control" name="quiz_count">
                  <?php foreach(['auto'=>'Auto (recommended)','10'=>'10','15'=>'15','25'=>'25'] as $value=>$label):?>
                  <option value="<?=htmlspecialchars($value,ENT_QUOTES)?>" <?=$quizCountMode===$value?'selected':''?>><?=htmlspecialchars($label)?></option>
                  <?php endforeach;?>
                </select>
              </label>
              <label for="flashcardCountSelect">Flashcard count
                <select id="flashcardCountSelect" class="form-control" name="flashcard_count">
                  <?php foreach(['auto'=>'Auto (recommended)','10'=>'10','15'=>'15','25'=>'25'] as $value=>$label):?>
                  <option value="<?=htmlspecialchars($value,ENT_QUOTES)?>" <?=$fcCountMode===$value?'selected':''?>><?=htmlspecialchars($label)?></option>
                  <?php endforeach;?>
                </select>
              </label>
              <p class="text-sm text-muted">Auto generates as many items as the lesson supports. Choosing a fixed number that is too high suggests a feasible count.</p>
            </div>
          </div>
        </section>
      </div>
      <aside class="card ai-ready-card">
        <div class="card-header"><h3>Ready to generate</h3></div>
        <div class="card-body">
          <div class="ai-ready-row">
            <span>Lesson</span>
            <strong><?=htmlspecialchars($lesson['title']??'Select a lesson')?></strong>
          </div>
          <div class="ai-ready-row">
            <span>Outputs</span>
            <strong data-ai-output-summary><?=htmlspecialchars(implode(', ',$selectedOutputLabels)?:'None selected')?></strong>
          </div>
          <?php if($selectedLessons):?>
          <label class="text-sm ai-fresh-label"><input type="checkbox" name="force_regenerate" value="1"> Generate a fresh version</label>
          <button type="submit" class="btn btn-primary ai-generate-button"><i class="fas fa-play" aria-hidden="true"></i> Generate</button>
          <div class="text-sm text-muted" data-ai-progress role="status" aria-live="polite" hidden style="margin-top:10px"></div>
          <?php endif;?>
        </div>
      </aside>
    </div>
  </form>
  <?php else:?>
  <?=$aiLessonPicker?>
  <?php endif;?>

  <?php if($selectedLessons):?>
  <?php if($saveSuccess):?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?=htmlspecialchars($saveSuccess)?></div><?php endif;?>
  <?php if($expiredNotice):?><div class="alert alert-warning"><i class="fas fa-clock"></i><?=htmlspecialchars($expiredNotice)?></div><?php endif;?>
  <?php if(isset($outputErrors['selection'])):?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i><?=htmlspecialchars($outputErrors['selection'])?></div><?php endif;?>
  <?php if($showStatus):?>
  <div class="card mb-4 ai-status-card">
    <div class="card-header"><h3>Generated study tools</h3></div>
    <div class="card-body">
      <p class="text-sm text-muted" style="margin:0 0 14px">AI Tools only generates and saves. Open the saved summary, quiz, and flashcards in the Study page. Unsaved results are cleared after 1 minute.</p>
      <?php foreach(['explanation'=>['Summary','fa-file-alt'],'quiz'=>['Quiz','fa-question-circle'],'flashcard'=>['Flashcards','fa-clone']] as $type=>$meta):
        if(!in_array($type,$selectedTypes,true)&&!isset($outputErrors[$type])&&!isset($pendingSaveTypes[$type]))continue;
        $itemCount=$type==='quiz'?count($quizQs):($type==='flashcard'?count($flashcards):0);
        $itemLabel=$itemCount?' · '.$itemCount.' '.($type==='quiz'?'questions':'cards'):'';
        $isPending=isset($pendingSaveTypes[$type]);
        $isSaved=isset($outputResults[$type])&&!$isPending;
      ?>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
        <div>
          <strong class="text-sm"><i class="fas <?=$meta[1]?>"></i> <?=$meta[0]?></strong>
          <?php if(isset($outputErrors[$type])):?>
          <div class="text-sm" style="color:var(--danger)"><?=htmlspecialchars($outputErrors[$type])?></div>
          <?php elseif($isPending):?>
          <div class="text-sm text-muted">Generated<?=htmlspecialchars($itemLabel)?> · not saved yet</div>
          <?php elseif($isSaved):?>
          <div class="text-sm text-muted">Saved<?=htmlspecialchars($itemLabel)?></div>
          <?php else:?>
          <div class="text-sm text-muted">Not generated yet</div>
          <?php endif;?>
          <?php if(isset($outputWarnings[$type])):?>
          <div class="text-sm text-muted"><?=htmlspecialchars($outputWarnings[$type])?></div>
          <?php endif;?>
        </div>
        <?php if($isSaved&&count($selectedLessons)===1):?>
        <a class="btn btn-outline btn-pill btn-sm" style="width:auto" href="study.php?lesson_id=<?=(int)$lesson_id?>&tab=<?=$type?>">Open in Study</a>
        <?php endif;?>
      </div>
      <?php endforeach;?>
    </div>
  </div>
  <?php endif;?>
  <?php if($pendingSaveTypes):?>
  <form method="POST" class="mb-4" style="margin-top:16px">
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
    <input type="hidden" name="action" value="save_outputs">
    <input type="hidden" name="lesson_id" value="<?=$lesson_id?>">
    <input type="hidden" name="tab" value="<?=htmlspecialchars($selectedType)?>">
    <?php foreach($pendingSaveTypes as $type=>$pending):?>
    <input type="hidden" name="pending_tokens[<?=htmlspecialchars($type)?>]" value="<?=htmlspecialchars($pending['token'])?>">
    <?php endforeach;?>
    <button type="submit" class="btn btn-primary btn-pill btn-sm" style="width:auto">
      <i class="fas fa-save"></i> Save to Subject
    </button>
    <span class="text-sm text-muted" style="margin-left:8px">Saves the generated outputs, then opens them in the Study page.</span>
  </form>
  <?php endif;?>
  <?php endif;?>
<?php $aiMainContent=ob_get_clean();ob_start();?>
  <div class="ai-tools-title">
    <div class="ai-tools-title-heading"><?=$selectedLessons?'AI Study Tools':'AI Tools'?></div>
    <?php if($selectedLessons):?>
    <div class="ai-tools-title-context">Turn any lesson into a summary, a quiz or flashcards in a few seconds.</div>
    <?php endif;?>
    <div class="ai-tools-disclaimer" role="note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>AI-generated content may contain mistakes. Please verify important information.</span></div>
  </div>
<?php
$aiToolsBanner=ob_get_clean();
renderModulePageLayout([
  'banner'=>$aiToolsBanner,
  'content'=>$aiMainContent,
],'ai-tools-page');
?>

<?php
$extraJs='document.querySelectorAll(".ai-output-option input").forEach(function(input){input.addEventListener("change",function(){var selected=Array.from(document.querySelectorAll(".ai-output-option input:checked")).map(function(item){return item.parentElement.querySelector(".ai-output-title").textContent.trim();});var outputSummary=document.querySelector("[data-ai-output-summary]");if(outputSummary)outputSummary.textContent=selected.join(", ")||"None selected";});});(function(){var form=document.getElementById("aiGenerationForm");if(!form)return;form.addEventListener("submit",async function(event){event.preventDefault();var button=form.querySelector("button[type=submit]");var status=form.querySelector("[data-ai-progress]");var stages=["Reading your lesson...","Writing study materials...","Checking answers...","Finishing up..."];var index=0;if(status){status.hidden=false;status.textContent=stages[index];}if(button)button.disabled=true;var timer=setInterval(function(){index=(index+1)%stages.length;if(status)status.textContent=stages[index];},3500);try{var response=await fetch(form.action||window.location.href,{method:"POST",body:new FormData(form),credentials:"same-origin",headers:{"X-Requested-With":"XMLHttpRequest"}});var html=await response.text();if(!response.ok)throw new Error("Generation request failed ("+response.status+").");clearInterval(timer);document.open();document.write(html);document.close();}catch(error){clearInterval(timer);if(button)button.disabled=false;if(status)status.textContent=error.message||"Generation failed. Please try again.";}});})();';
if(!empty($pendingSaveTypes)){
  $extraJs.="setTimeout(function(){window.location.href='ai_tools.php?lesson_id=".(int)$lesson_id."';},".(($pendingTtl+2)*1000).");";
}
include '../includes/footer.php';
?>