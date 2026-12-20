<?php
require_once dirname(__DIR__) . '/includes/session_bootstrap.php';
if(!isset($_SESSION['user_id'])){header("Location: ../index.php");exit;}
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/content_helpers.php';
require __DIR__ . '/../includes/study_helpers.php';
require_once __DIR__ . '/../includes/study_section_helpers.php';
require_once __DIR__ . '/../includes/generation_count_helpers.php';
require_once __DIR__ . '/../includes/lesson_unit_helpers.php';
require_once __DIR__ . '/../includes/micro_helpers.php';
require_once __DIR__ . '/../includes/study_bundle_helpers.php';
require_once __DIR__ . '/../includes/content_reuse_helpers.php';
require_once __DIR__ . '/../includes/admin_helpers.php';
require_once __DIR__ . '/../includes/page_layout.php';
require_once __DIR__ . '/../includes/course_materials.php';
require_once __DIR__ . '/../includes/lesson_generation_flow.php';
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/user_activity_helpers.php';
$uid=$_SESSION['user_id'];$base='../';
$isLessonGenerationPage=basename((string)($_SERVER['SCRIPT_FILENAME']??''))==='generating.php';

$csrfToken=$_SESSION['csrf_token']??bin2hex(random_bytes(32));
$_SESSION['csrf_token']=$csrfToken;
$outputTypes=['explanation','quiz','flashcard'];
$aiOutputTypes=['explanation','microlearning','quiz','flashcard'];
$quizCountMode='auto';
$fcCountMode='auto';
$quizCount=15;
$fcCount=8;
$wanted=['quiz'=>$quizCount,'flashcard'=>$fcCount,'explanation'=>0];
$countModes=['quiz'=>$quizCountMode,'flashcard'=>$fcCountMode,'explanation'=>'fixed'];
$selectedType=$_GET['tab']??'explanation';
if(!in_array($selectedType,$aiOutputTypes,true))$selectedType='explanation';
$submittedTypes=$_SERVER['REQUEST_METHOD']==='POST'?($_POST['types']??[]):[$selectedType];
if(!is_array($submittedTypes))$submittedTypes=[$submittedTypes];
$selectedTypes=array_values(array_unique(array_filter($submittedTypes,fn($type)=>is_string($type)&&in_array($type,$aiOutputTypes,true))));
$submittedLessonId=$_SERVER['REQUEST_METHOD']==='POST'?($_POST['lesson_id']??0):($_GET['lesson_id']??0);
if(is_array($submittedLessonId))$submittedLessonId=reset($submittedLessonId);
if(!$submittedLessonId&&!empty($_GET['lesson_ids']))$submittedLessonId=is_array($_GET['lesson_ids'])?reset($_GET['lesson_ids']):$_GET['lesson_ids'];
$selectedLessonIds=[];
$allowExtended=false;
if(is_scalar($submittedLessonId)&&(int)$submittedLessonId>0)$selectedLessonIds[]=(int)$submittedLessonId;

// Get all lessons for dropdown (grouped by subject)
$allLessons=$pdo->prepare("
  SELECT l.id,l.title,s.subject_name,s.color,s.subject_code,l.version
  FROM lessons l JOIN subjects s ON l.subject_id=s.id
  WHERE s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL ORDER BY s.subject_name,l.title
");
$allLessons->execute([$uid]);$lessonList=$allLessons->fetchAll();
if(!$selectedLessonIds&&$lessonList)$selectedLessonIds[]=(int)$lessonList[0]['id'];

// Resolve selected lessons only within the signed-in user's subjects.
$selectedLessons=[];
if($selectedLessonIds){
  $placeholders=implode(',',array_fill(0,count($selectedLessonIds),'?'));
  $lStmt=$pdo->prepare("SELECT l.*,s.subject_name,s.color,s.subject_code,s.id AS subject_id,s.user_id FROM lessons l JOIN subjects s ON l.subject_id=s.id WHERE l.id IN ($placeholders) AND s.user_id=? AND s.archived_at IS NULL AND l.archived_at IS NULL");
  $lStmt->execute([...$selectedLessonIds,$uid]);
  $byId=[];
  foreach($lStmt->fetchAll() as $row)$byId[(int)$row['id']]=$row;
  $selectedLessons=array_values(array_filter(array_map(fn($id)=>$byId[$id]??null,$selectedLessonIds)));
  $selectedLessonIds=array_map(fn($lesson)=>(int)$lesson['id'],$selectedLessons);
}
$lesson=$selectedLessons[0]??null;
$lesson_id=$lesson?(int)$lesson['id']:0;
$queuedGenerationTypes=$_SERVER['REQUEST_METHOD']==='GET'&&$lesson_id>0?consumeLessonGenerationRequest($lesson_id):null;
$autoGenerateFromLesson=$queuedGenerationTypes!==null;
if($autoGenerateFromLesson){
  $selectedTypes=$queuedGenerationTypes;
  $selectedType=$queuedGenerationTypes[0];
}

$AI_KEY=getenv('GEMINI_API_KEY')?:($_ENV['GEMINI_API_KEY']??'');
$AI_MODEL=getenv('GEMINI_MODEL')?:($_ENV['GEMINI_MODEL']??'')?:'gemini-3.5-flash-lite';

function callGemini(string $system,string $user,string $apiKey,?string &$error=null,?int &$httpStatus=null):?string{
  global $AI_MODEL;
  $error=null;
  if(!$apiKey){$error='Study material generation is unavailable right now. Please contact the administrator.';return null;}
  if(!function_exists('curl_init')){$error='Study material generation is unavailable right now. Please try again later.';return null;}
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
    CURLOPT_TIMEOUT=>max(1,(int)(getenv('AI_TIMEOUT_SECONDS')?:60)),CURLOPT_CONNECTTIMEOUT=>5,
  ]);
  $res=curl_exec($ch);$httpStatus=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$curlError=curl_error($ch);curl_close($ch);
  return parseGeminiResponse($res,$httpStatus,$curlError,$error);
}

function callAiBackup(string $system,string $user,?string $jsonType,bool &$attempted):?string{
  $attempted=false;
  $aiDir=dirname(__DIR__).DIRECTORY_SEPARATOR.'classes'.DIRECTORY_SEPARATOR.'AI'.DIRECTORY_SEPARATOR;
  foreach(['AiProviderException.php','AiProviderInterface.php','AiHttp.php','GeminiProvider.php','GroqProvider.php','AiCircuitBreaker.php','AiResponseCache.php','AiRouter.php'] as $file){
    require_once $aiDir.$file;
  }
  $timeout=max(1,(int)(getenv('AI_TIMEOUT_SECONDS')?:15));
  $enabled=static function(string $name):bool{
    $value=getenv('AI_'.strtoupper($name).'_ENABLED');
    if($value===false)return in_array($name,['gemini','groq'],true);
    return in_array(strtolower(trim($value)),['1','true','yes','on'],true);
  };
  $groqKey=getenv('AI_GROQ_API_KEY')?:(getenv('GROQ_API_KEY')?:(getenv('GROQCLOUD_API_KEY')?:''));
  $groqModel=getenv('AI_GROQ_MODEL')?:(getenv('GROQ_MODEL')?:'llama-3.3-70b-versatile');
  $providers=[
    'groq'=>new GroqProvider($groqKey,$groqModel,getenv('AI_GROQ_URL')?:(getenv('GROQ_URL')?:'https://api.groq.com/openai/v1'),$timeout,$enabled('groq')),
  ];
  $ordered=[];
  $priority=getenv('AI_PROVIDER_PRIORITY')?:'gemini,groq';
  foreach(array_filter(array_map('trim',explode(',',$priority))) as $name){
    if(isset($providers[$name])&&$providers[$name]->isEnabled())$ordered[]=$providers[$name];
  }
  if(!$ordered)return null;
  $attempted=true;
  $storageRoot=sys_get_temp_dir().DIRECTORY_SEPARATOR.'studimate-ai';
  $router=new AiRouter(
    $ordered,
    new AiCircuitBreaker($storageRoot.DIRECTORY_SEPARATOR.'circuit'),
    new AiResponseCache($storageRoot.DIRECTORY_SEPARATOR.'cache',max(30,(int)(getenv('AI_CACHE_TTL_SECONDS')?:300))),
    max(1,(int)(getenv('AI_CIRCUIT_COOLDOWN_SECONDS')?:60))
  );
  try{
    $result=$router->generate($system."\n\n".$user,$jsonType);
    return $result['text'];
  }catch(RuntimeException $fallbackError){
    return null;
  }
}

function parseGeminiResponse($res,int $status,string $curlError,?string &$error=null):?string{
  $error=null;
  if($res===false){
    error_log('Gemini request connection failure: '.trim($curlError));
    $error='We could not connect to the study service. Please check your internet connection and try again.';
    return null;
  }
  $data=json_decode($res,true);
  if($status<200||$status>=300){
    error_log('Gemini request failed with HTTP '.$status);
    $error=match($status){
      400,401,403,404=>'Study material generation is unavailable right now. Please contact the administrator.',
      429=>'The study service is busy or has reached its usage limit. Please try again later.',
      500,502,503=>'The study service is temporarily unavailable. Please try again shortly.',
      default=>'Study material generation could not be completed. Please try again.',
    };
    return null;
  }
  $text='';
  foreach(($data['candidates'][0]['content']['parts']??[]) as $part){
    if(is_string($part['text']??null))$text.=$part['text'];
  }
  if(trim($text)===''){$error='The study service did not return usable study materials. Please try again.';return null;}
  return trim($text);
}

function callGeminiBatch(array $requests,string $apiKey):array{
  if(count($requests)<2){
    $results=[];
    foreach($requests as $key=>$request){
      $error=null;
      $httpStatus=null;
      $results[$key]=[
        'content'=>callGemini($request['system'],$request['user'],$apiKey,$error,$httpStatus),
        'error'=>$error,
        'http_status'=>$httpStatus,
      ];
    }
    return $results;
  }
  if(!function_exists('curl_multi_init')){
    $results=[];
    foreach($requests as $key=>$request){
      $error=null;
      $httpStatus=null;
      $results[$key]=[
        'content'=>callGemini($request['system'],$request['user'],$apiKey,$error,$httpStatus),
        'error'=>$error,
        'http_status'=>$httpStatus,
      ];
    }
    return $results;
  }

  global $AI_MODEL;
  $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($AI_MODEL).':generateContent';
  $multi=curl_multi_init();
  $handles=[];
  foreach($requests as $key=>$request){
    $handle=curl_init($url);
    curl_setopt_array($handle,[
      CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
      CURLOPT_POSTFIELDS=>json_encode([
        'systemInstruction'=>['parts'=>[['text'=>$request['system']]]],
        'contents'=>[['role'=>'user','parts'=>[['text'=>$request['user']]]]],
        'generationConfig'=>[
          'temperature'=>0.25,
          'maxOutputTokens'=>8192,
          'responseMimeType'=>'application/json',
        ],
      ],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
      CURLOPT_HTTPHEADER=>['Content-Type: application/json','x-goog-api-key: '.$apiKey],
      CURLOPT_TIMEOUT=>max(1,(int)(getenv('AI_TIMEOUT_SECONDS')?:15)),CURLOPT_CONNECTTIMEOUT=>5,
      CURLOPT_HTTP_VERSION=>CURL_HTTP_VERSION_2TLS,
    ]);
    curl_multi_add_handle($multi,$handle);
    $handles[$key]=$handle;
  }

  do{
    $multiStatus=curl_multi_exec($multi,$running);
    if($running){
      $selected=curl_multi_select($multi,1.0);
      if($selected===-1)usleep(100000);
    }
  }while($running&&$multiStatus===CURLM_OK);

  $results=[];
  foreach($handles as $key=>$handle){
    if($multiStatus!==CURLM_OK){
      $error='The study service could not complete the request. Please try again.';
      $results[$key]=['content'=>null,'error'=>$error];
      curl_multi_remove_handle($multi,$handle);
      curl_close($handle);
      continue;
    }
    $response=curl_multi_getcontent($handle);
    $status=(int)curl_getinfo($handle,CURLINFO_HTTP_CODE);
    $curlError=curl_error($handle);
    $error=null;
    $results[$key]=[
      'content'=>parseGeminiResponse($response,$status,$curlError,$error),
      'error'=>$error,
      'http_status'=>$status,
    ];
    curl_multi_remove_handle($multi,$handle);
    curl_close($handle);
  }
  curl_multi_close($multi);
  return $results;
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
    'type'=>$type,'n'=>$n,'requested_n'=>$requestedN??$n,'allow_extended'=>$allowExtended,'model'=>$AI_MODEL,'prompt_version'=>$type==='flashcard'?6:4,
  ];
  if($countMode==='auto')$settings['count_mode']='auto';
  return hash('sha256',json_encode($settings,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));
}

function studyCacheType(string $type,int $n,bool $allowExtended,string $countMode='fixed'):string{
  global $AI_MODEL;
  $countSuffix=$countMode==='auto'?':countauto':'';
  $formatSuffix=$type==='flashcard'?':format3':'';
  return $type.':n'.$n.$countSuffix.$formatSuffix.':extended'.($allowExtended?'1':'0').':model'.substr(hash('sha256',$AI_MODEL),0,12);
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

function persistSharedStudyOutput(PDO $pdo,array $lesson,string $type,array $options,string $content):void{
  if(empty($lesson['subject_id'])||empty($lesson['id'])||!in_array($type,['explanation','quiz','flashcard'],true))return;
  $save=$pdo->prepare('INSERT INTO study_tools (lesson_id,type,content,source_hash,source_version,generation_key) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content),source_hash=VALUES(source_hash),source_version=VALUES(source_version),generation_key=VALUES(generation_key),generated_at=CURRENT_TIMESTAMP');
  $save->execute([(int)$lesson['id'],$type,$content,(string)$options['source_hash'],(int)$options['source_version'],(string)$options['generation_key']]);
  $idQuery=$pdo->prepare('SELECT id FROM study_tools WHERE lesson_id=? AND type=? AND source_hash=? AND source_version=? AND generation_key=? LIMIT 1');
  $idQuery->execute([(int)$lesson['id'],$type,(string)$options['source_hash'],(int)$options['source_version'],(string)$options['generation_key']]);
  $materialId=(int)$idQuery->fetchColumn();
  if($materialId>0)courseMaterialRegister($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$options,'study_tools',$materialId);
}

function cachedLessonOutput(PDO $pdo,array $lesson,string $type,int $want,bool $allowExtended,string $generationKey,string $countMode='fixed',?array &$reuseInfo=null):?string{
  $reuseInfo=null;
  $sourceText=storedLessonSource($pdo,(int)($lesson['user_id']??0),$lesson);
  $courseId=(int)($lesson['subject_id']??0);
  $materialOptions=[
    'source_hash'=>(string)$lesson['content_hash'],
    'source_version'=>(int)$lesson['version'],
    'source_words'=>studyWordCount($sourceText),
    'generation_key'=>$generationKey,
    'language'=>'auto',
  ];
  if($courseId>0){
    $indexed=courseMaterialFind($pdo,$courseId,(int)$lesson['id'],$type,$materialOptions);
    $validationError=null;
    if($indexed&&validateStudyOutput($type,(string)$indexed['content'],$want,$allowExtended,$validationError,$sourceText,studyOutputHasChunkedMarker((string)$indexed['content']))!==null
      &&($countMode==='auto'||hasRequestedStudyItemCount($type,(string)$indexed['content'],$want))){
      if((int)$indexed['course_id']!==$courseId||(int)$indexed['topic_id']!==(int)$lesson['id']){
        persistSharedStudyOutput($pdo,$lesson,$type,$materialOptions,(string)$indexed['content']);
      }
      $reuseInfo=[
        'original_lesson_id'=>(int)($indexed['original_lesson_id']??$lesson['id']),
        'original_user_id'=>(int)($indexed['original_user_id']??($lesson['user_id']??0)),
        'match_type'=>(string)($indexed['match_type']??'same'),
        'similarity'=>(float)($indexed['similarity']??1.0),
      ];
      return (string)$indexed['content'];
    }
  }
  $query=$pdo->prepare('SELECT content FROM study_tools WHERE lesson_id=? AND type=? AND source_hash=? AND source_version=? AND generation_key=?');
  $query->execute([(int)$lesson['id'],$type,$lesson['content_hash'],(int)$lesson['version'],$generationKey]);
  $row=$query->fetch();
  $validationError=null;
  if($row&&validateStudyOutput($type,(string)$row['content'],$want,$allowExtended,$validationError,$sourceText,studyOutputHasChunkedMarker((string)$row['content']))!==null
    &&($countMode==='auto'||hasRequestedStudyItemCount($type,(string)$row['content'],$want))){
    if($courseId>0){
      $idQuery=$pdo->prepare('SELECT id FROM study_tools WHERE lesson_id=? AND type=? AND source_hash=? AND source_version=? AND generation_key=? LIMIT 1');
      $idQuery->execute([(int)$lesson['id'],$type,$lesson['content_hash'],(int)$lesson['version'],$generationKey]);
      $materialId=(int)$idQuery->fetchColumn();
      if($materialId>0)courseMaterialRegister($pdo,$courseId,(int)$lesson['id'],$type,$materialOptions,'study_tools',$materialId);
    }
    $reuseInfo=[
      'original_lesson_id'=>(int)($indexed['original_lesson_id']??$lesson['id']),
      'original_user_id'=>(int)($indexed['original_user_id']??($lesson['user_id']??0)),
      'match_type'=>(string)($indexed['match_type']??'same'),
      'similarity'=>(float)($indexed['similarity']??1.0),
    ];
    return $row['content'];
  }

  return null;
}

function contentReuseAiSourceEvent(PDO $pdo,array $lesson,string $event,?array $reuse=null):array{
  $topic=contentReuseEnsureTopicGroup($pdo,(int)$lesson['id'],isset($lesson['subject_id'])?(int)$lesson['subject_id']:null);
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
    $httpStatus=null;
    $response=callGemini($system,$user,$token,$providerError,$httpStatus);
    if($response===null&&$httpStatus!==400){
      $fallbackAttempted=false;
      $response=callAiBackup($system,$user,$type,$fallbackAttempted);
      if($response===null&&$fallbackAttempted){
        $error='The study service is temporarily unavailable. Please try again shortly.';
        return null;
      }
    }
    if($response===null){$error=$providerError;return null;}
    $validationError=null;
    $validated=validateStudyOutput($type,$response,$n,$allowExtended,$validationError,$text);
    if($validated!==null){
      $actualCount=itemCountOf($type,$validated);
      if($actualCount!==null&&$actualCount<$n&&$countMode!=='auto'){
        $error='This lesson can support about '.$actualCount.' reliable '.($type==='quiz'?'questions':'flashcards').'. '
          .'Choose Auto or a smaller count, or add more text.';
        return null;
      }
      return $validated;
    }
    $fallbackAttempted=false;
    $fallback=callAiBackup($system,$user,$type,$fallbackAttempted);
    if($fallback!==null){
      $fallbackValidationError=null;
      $validated=validateStudyOutput($type,$fallback,$n,$allowExtended,$fallbackValidationError,$text);
      if($validated!==null)return $validated;
    }
    if($fallbackAttempted){
      $error='The study materials could not be verified. Please try generating them again.';
      return null;
    }
    if($attempt===0){
      $user.="\n\nYour previous response failed validation: ".$validationError." Return a corrected JSON response, with no markdown or extra text.";
    }
  }
  $error='The study materials could not be verified. Please try generating them again.';
  return null;
}

function studySectionOptions(string $type,string $text,int $count,bool $allowExtended,string $countMode):array{
  return[
    'source_hash'=>lessonUnitSourceHash($text),
    'source_version'=>1,
    'source_words'=>studyWordCount($text),
    'generation_key'=>studyGenerationKey($type,$count,$allowExtended,$count,$countMode),
    'language'=>'auto',
    'material_scope'=>'section',
  ];
}

function findStudySectionOutput(PDO $pdo,array $lesson,string $type,string $text,int $count,bool $allowExtended,string $countMode):?array{
  $options=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],studySectionOptions($type,$text,$count,$allowExtended,$countMode));
  $cached=courseMaterialFind($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$options);
  if(!$cached){
    getOrCreateLessonEmbedding($pdo,$text,(string)$options['source_hash']);
    $cached=courseMaterialFind($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$options);
  }
  if(!$cached)return null;
  $validationError=null;
  $validated=validateStudyOutput($type,(string)$cached['content'],$count,$allowExtended,$validationError);
  if($validated===null||($countMode!=='auto'&&!hasRequestedStudyItemCount($type,$validated,$count)))return null;
  return['content'=>$validated,'options'=>$options,'reuse'=>$cached];
}

function studySectionsMatch(PDO $pdo,string $left,string $right):bool{
  $leftHash=lessonUnitSourceHash($left);
  $rightHash=lessonUnitSourceHash($right);
  if(hash_equals($leftHash,$rightHash))return true;
  $leftWords=studyWordCount($left);
  $rightWords=studyWordCount($right);
  if(!courseMaterialSectionLengthCompatible($leftWords,$rightWords))return false;
  $leftEmbedding=getOrCreateLessonEmbedding($pdo,$left,$leftHash);
  $rightEmbedding=getOrCreateLessonEmbedding($pdo,$right,$rightHash);
  if(!$leftEmbedding||!$rightEmbedding||!vectorsAreCompatible($leftEmbedding['vector'],$rightEmbedding['vector']))return false;
  return embeddingCosineSimilarity($leftEmbedding['vector'],$rightEmbedding['vector'])>=COURSE_MATERIAL_SEMANTIC_THRESHOLD;
}

function generateStudySectionBatch(PDO $pdo,array $lesson,string $type,array $sections,string $token,bool $allowExtended,string $countMode):array{
  if(!$sections)return['contents'=>[],'generated'=>false,'error'=>null];
  if(!$token)return['contents'=>[],'generated'=>false,'error'=>'Study material generation is unavailable right now. Please contact the administrator.'];
  $requests=[];
  foreach($sections as $key=>$section){
    [$system,$user]=buildPrompt($type,(string)$section['text'],(int)$section['count'],$allowExtended);
    $requests[(string)$key]=['system'=>$system,'user'=>$user];
  }
  $responses=callGeminiBatch($requests,$token);
  $contents=[];
  $errors=[];
  foreach($sections as $key=>$section){
    $key=(string)$key;
    $response=$responses[$key]['content']??null;
    if($response===null&&(int)($responses[$key]['http_status']??0)!==400){
      $fallbackAttempted=false;
      $response=callAiBackup($requests[$key]['system'],$requests[$key]['user'],$type,$fallbackAttempted);
      if($response===null){
        $errors[]=$fallbackAttempted?'The study service is temporarily unavailable. Please try again shortly.':($responses[$key]['error']??'The study service did not return usable study materials. Please try again.');
        continue;
      }
    }
    if($response===null){
      $errors[]=$responses[$key]['error']??'Study material generation could not be completed. Please try again.';
      continue;
    }
    $validationError=null;
    $validated=validateStudyOutput($type,$response,(int)$section['count'],$allowExtended,$validationError);
    if($validated===null){
      $fallbackAttempted=false;
      $fallback=callAiBackup($requests[$key]['system'],$requests[$key]['user'],$type,$fallbackAttempted);
      if($fallback!==null){
        $fallbackValidationError=null;
        $validated=validateStudyOutput($type,$fallback,(int)$section['count'],$allowExtended,$fallbackValidationError);
      }
      if($validated===null){
        $errors[]=$fallbackAttempted?'The study materials could not be verified. Please try generating them again.':($validationError??'The study materials could not be verified. Please try again.');
        continue;
      }
    }
    $contents[$key]=$validated;
    $options=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],studySectionOptions(
      $type,
      (string)$section['text'],
      (int)$section['count'],
      $allowExtended,
      $countMode
    ));
    $contentKey=courseMaterialContentKey((int)$lesson['subject_id'],(int)$lesson['id'],$type,$options);
    courseMaterialLibraryStore($pdo,(string)$options['program_key'],$contentKey,$type,$options,$validated);
  }
  return['contents'=>$contents,'generated'=>(bool)$contents,'error'=>$errors?implode(' ',$errors):null];
}

function rebuildLegacyStudySections(PDO $pdo,array $lesson,string $type,array $targetSections,array $targetCounts,int $requestedCount,string $token,bool $allowExtended,string $countMode,string $fullGenerationKey):array{
  $programKey=courseMaterialProgramKeyForSubject($pdo,(int)$lesson['subject_id']);
  $query=$pdo->prepare("
    SELECT DISTINCT st.id,st.type,st.generation_key,st.source_hash,st.source_version,library.updated_at AS library_updated_at,
           l.id AS lesson_id,l.title,l.raw_text,l.version,l.content_hash,s.id AS subject_id,s.user_id,u.major
    FROM program_material_library library
    JOIN study_tools st ON st.source_hash=library.source_hash AND st.type=?
    JOIN lessons l ON l.id=st.lesson_id
    JOIN subjects s ON s.id=l.subject_id
    JOIN users u ON u.id=s.user_id
    WHERE library.program_key=? AND library.material_type=? AND library.source_words=0
      AND library.source_hash<>? AND st.generation_key=? AND st.source_version=l.version
    ORDER BY library_updated_at DESC
    LIMIT 100
  ");
  $query->execute([$type,$programKey,courseMaterialType($type),(string)$lesson['content_hash'],$fullGenerationKey]);
  foreach($query->fetchAll(PDO::FETCH_ASSOC) as $candidateRow){
    if(courseMaterialProgramKey((string)$candidateRow['major'])!==$programKey)continue;
    $candidateLesson=[
      'id'=>(int)$candidateRow['lesson_id'],
      'subject_id'=>(int)$candidateRow['subject_id'],
      'user_id'=>(int)$candidateRow['user_id'],
      'title'=>(string)$candidateRow['title'],
      'raw_text'=>(string)$candidateRow['raw_text'],
      'version'=>(int)$candidateRow['version'],
      'content_hash'=>(string)$candidateRow['content_hash'],
    ];
    $candidateText=storedLessonSource($pdo,(int)$candidateLesson['user_id'],$candidateLesson);
    [$candidateText]=limitStudySource($candidateText);
    $candidateSections=splitStudyMaterialSections($candidateText,$type,$requestedCount);
    $candidateCounts=$type==='explanation'
      ?array_fill(0,count($candidateSections),0)
      :studySectionItemCounts(count($candidateSections),$requestedCount);
    $toGenerate=[];
    foreach($candidateSections as $index=>$candidateSection){
      $candidateCount=(int)($candidateCounts[$index]??0);
      $matchesTarget=false;
      foreach($targetSections as $targetIndex=>$targetSection){
        if($candidateCount!==(int)$targetCounts[$targetIndex])continue;
        if(studySectionsMatch($pdo,(string)$candidateSection,(string)$targetSection)){
          $matchesTarget=true;
          break;
        }
      }
      if(!$matchesTarget)continue;
      if(findStudySectionOutput($pdo,$lesson,$type,(string)$candidateSection,$candidateCount,$allowExtended,$countMode))continue;
      $toGenerate['legacy_'.$index]=['text'=>(string)$candidateSection,'count'=>$candidateCount];
    }
    if(!$toGenerate)continue;
    return generateStudySectionBatch($pdo,$candidateLesson,$type,$toGenerate,$token,$allowExtended,$countMode);
  }
  return['contents'=>[],'generated'=>false,'error'=>null];
}

function generateStudyOutputBySections(PDO $pdo,int $userId,array $lesson,string $type,array $source,string $token,bool $allowExtended,string $countMode,bool $force):array{
  $sections=splitStudyMaterialSections((string)$source['text'],$type,(int)$source['n']);
  if(!$sections)return['content'=>null,'cached'=>false,'error'=>'The lesson could not be divided into reusable sections.'];
  $counts=$type==='explanation'?array_fill(0,count($sections),0):studySectionItemCounts(count($sections),(int)$source['n']);
  $sectionContents=[];
  $reused=0;
  $reuseInfo=null;
  $rebuiltLegacy=0;
  foreach($sections as $index=>$section){
    $cached=$force?null:findStudySectionOutput($pdo,$lesson,$type,(string)$section,(int)$counts[$index],$allowExtended,$countMode);
    if($cached){
      $sectionContents[$index]=$cached['content'];
      $reused++;
      if($reuseInfo===null){
        $reuse=$cached['reuse'];
        $reuseInfo=[
          'original_lesson_id'=>(int)($reuse['original_lesson_id']??$reuse['topic_id']??0),
          'original_user_id'=>(int)($reuse['original_user_id']??0),
          'match_type'=>(string)($reuse['match_type']??'same'),
          'similarity'=>(float)($reuse['similarity']??1.0),
        ];
      }
    }
  }
  if($reused<count($sections)&&!$force){
    $legacy=rebuildLegacyStudySections($pdo,$lesson,$type,$sections,$counts,(int)$source['n'],$token,$allowExtended,$countMode,(string)$source['generation_key']);
    if($legacy['error']!==null)return['content'=>null,'cached'=>false,'error'=>$legacy['error']];
    if(!empty($legacy['generated']))$rebuiltLegacy=count($legacy['contents']);
    foreach($sections as $index=>$section){
      if(isset($sectionContents[$index]))continue;
      $cached=findStudySectionOutput($pdo,$lesson,$type,(string)$section,(int)$counts[$index],$allowExtended,$countMode);
      if($cached){
        $sectionContents[$index]=$cached['content'];
        $reused++;
        if($reuseInfo===null){
          $reuse=$cached['reuse'];
          $reuseInfo=[
            'original_lesson_id'=>(int)($reuse['original_lesson_id']??$reuse['topic_id']??0),
            'original_user_id'=>(int)($reuse['original_user_id']??0),
            'match_type'=>(string)($reuse['match_type']??'same'),
            'similarity'=>(float)($reuse['similarity']??1.0),
          ];
        }
      }
    }
  }
  $missing=[];
  foreach($sections as $index=>$section){
    if(!isset($sectionContents[$index]))$missing[$index]=['text'=>(string)$section,'count'=>(int)$counts[$index]];
  }
  $generated=false;
  if($missing){
    $generation=generateStudySectionBatch($pdo,$lesson,$type,$missing,$token,$allowExtended,$countMode);
    if($generation['error']!==null)return['content'=>null,'cached'=>false,'error'=>$generation['error']];
    $sectionContents+=$generation['contents'];
    $generated=$generation['generated'];
  }
  ksort($sectionContents);
  $content=aggregateStudySectionOutputs($type,array_values($sectionContents));
  $validationError=null;
  $validated=$content===null?null:validateStudyOutput($type,$content,(int)$source['n'],$allowExtended,$validationError,null,true);
  if($validated===null)return['content'=>null,'cached'=>false,'error'=>$validationError??'The section materials could not be combined safely. Please try again.'];
  if($type!=='explanation'&&$countMode!=='auto'&&!hasRequestedStudyItemCount($type,$validated,(int)$source['n'])){
    $actualCount=itemCountOf($type,$validated)??0;
    return['content'=>null,'cached'=>false,'error'=>'These lesson sections can support about '.$actualCount.' reliable '.($type==='quiz'?'questions':'flashcards').'. Choose Auto or a smaller count, or add more text.'];
  }
  return[
    'content'=>$validated,
    'cached'=>!$generated&&$rebuiltLegacy===0,
    'generated_sections'=>$generated?count($missing):0,
    'reused_sections'=>$reused,
    'rebuilt_legacy_sections'=>$rebuiltLegacy,
    'reuse_info'=>$reuseInfo,
    'error'=>null,
  ];
}

function prepareLessonStudySource(PDO $pdo,int $userId,array $lesson,string $type,int $maximum,bool $allowExtended,string $countMode='fixed'):array{
  static $preparedSourceCache=[];
  static $topicCache=[];
  $lessonKey=(int)$lesson['id'].':'.lessonSourceVersion($lesson).':'.$userId;
  if(!isset($preparedSourceCache[$lessonKey])){
    $preparedSourceCache[$lessonKey]=storedLessonSource($pdo,$userId,$lesson);
  }
  $text=$preparedSourceCache[$lessonKey];
  $truncated=false;
  $words=preg_split('/\s+/u',trim($text),-1,PREG_SPLIT_NO_EMPTY)?:[];
  $wordCount=count($words);
  $autoQuiz=$countMode==='auto'&&$type!=='explanation';
  if($wordCount<($autoQuiz?11:50)){
    return['lesson'=>$lesson,'topic'=>null,'text'=>$text,'word_count'=>$wordCount,'truncated'=>$truncated,'n'=>0,'capacity'=>0,'count_error'=>null,'generation_key'=>''];
  }
  if(!isset($topicCache[(int)$lesson['id']]))$topicCache[(int)$lesson['id']]=contentReuseEnsureTopicGroup($pdo,(int)$lesson['id']);
  $topic=$topicCache[(int)$lesson['id']];
  if(($topic['match_type']??'')==='similar'){
    $novel=contentReuseNovelLessonSource($pdo,$lesson,(int)$topic['topic_group_id']);
    if(trim($novel)!==''){
      $text=$novel;
      $truncated=false;
      $words=preg_split('/\s+/u',trim($text),-1,PREG_SPLIT_NO_EMPTY)?:[];
      $wordCount=count($words);
    }
  }
  $requestedMaximum=$type==='explanation'?0:min(25,$maximum);
  $capacity=$type==='explanation'?0:effectiveItemCount($text,25);
  $count=$type==='explanation'?0:($autoQuiz?MICRO_MAX_TARGET_UNITS:$requestedMaximum);
  $countError=$type!=='explanation'&&!$autoQuiz&&$requestedMaximum>$capacity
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
    'generation_key'=>studyGenerationKey($type,$count,$allowExtended,$requestedMaximum,$countMode),
  ];
}

function storeCombinedStudyOutput(PDO $pdo,int $userId,string $cacheKey,string $type,array $lessons,string $content):void{
  $manifest=[];
  foreach($lessons as $source)$manifest[]=['id'=>(int)$source['id'],'version'=>(int)$source['version'],'content_hash'=>$source['content_hash']];
  $save=$pdo->prepare('INSERT INTO combined_study_tools (user_id,cache_key,type,source_manifest,content) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE source_manifest=VALUES(source_manifest),content=VALUES(content),generated_at=CURRENT_TIMESTAMP');
  $save->execute([$userId,$cacheKey,$type,json_encode($manifest,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$content]);
}

function getOrGen(PDO $pdo,int $userId,string $type,array $lessons,string $token,bool $force=false,int $want=0,bool $allowExtended=false,string $countMode='fixed'):array{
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
  if(count($lessons)>1&&!$force){
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE user_id=? AND cache_key=? AND type=?');
    $query->execute([$userId,$cacheKey,$type]);
    $cached=$query->fetchColumn();
    if($cached!==false){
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
      $materialOptions=[
        'source_hash'=>(string)$lesson['content_hash'],
        'source_version'=>(int)$lesson['version'],
        'source_words'=>studyWordCount((string)$source['text']),
        'generation_key'=>$source['generation_key'],
        'language'=>'auto',
      ];
      $materialOptions=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],$materialOptions);
      $lockName=courseMaterialAcquireLock($pdo,courseMaterialContentKey((int)$lesson['subject_id'],(int)$lesson['id'],$type,$materialOptions));
      try{
        if(!$force){
          $indexed=courseMaterialFind($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$materialOptions);
          $validationError=null;
          if($indexed&&validateStudyOutput($type,(string)$indexed['content'],$source['n'],$allowExtended,$validationError,(string)$source['text'],studyOutputHasChunkedMarker((string)$indexed['content']))!==null
            &&($countMode==='auto'||hasRequestedStudyItemCount($type,(string)$indexed['content'],$source['n']))){
            $content=(string)$indexed['content'];
            if((int)$indexed['course_id']!==(int)$lesson['subject_id']||(int)$indexed['topic_id']!==(int)$lesson['id']){
              persistSharedStudyOutput($pdo,$lesson,$type,$materialOptions,$content);
            }
            $reuseInfo=[
              'original_lesson_id'=>(int)($indexed['original_lesson_id']??$lesson['id']),
              'original_user_id'=>(int)($indexed['original_user_id']??($lesson['user_id']??0)),
              'match_type'=>(string)($indexed['match_type']??'same'),
              'similarity'=>(float)($indexed['similarity']??1.0),
            ];
          }
        }
        if($content===null){
          $sectionResult=generateStudyOutputBySections($pdo,$userId,$lesson,$type,$source,$token,$allowExtended,$countMode,$force);
          $content=$sectionResult['content'];
          if($content===null){
            $reason=$sectionResult['error']??'Study materials could not be generated. Please try again or contact the administrator.';
            return['content'=>null,'cached'=>false,'combined'=>count($lessons)>1,'error'=>$reason];
          }
          courseMaterialCacheStore($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$materialOptions,$content);
          if(!empty($sectionResult['cached'])){
            $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'reused');
          }else{
            $usedAi=true;
            if((int)($sectionResult['reused_sections']??0)>0){
              $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'reused',$sectionResult['reuse_info']??null);
            }
            if((int)($sectionResult['generated_sections']??0)>0||(int)($sectionResult['rebuilt_legacy_sections']??0)>0){
              $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'generated');
            }
          }
        }else{
          $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'reused',$reuseInfo);
        }
      }finally{
        courseMaterialReleaseLock($pdo,$lockName);
      }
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
  return['content'=>$content,'cached'=>!$usedAi,'combined'=>true,'cache_key'=>$cacheKey,'generation_key'=>$saveGenerationKey,'n'=>array_sum(array_column($prepared,'n')),'source_events'=>$sourceEvents,'warning'=>implode(' ',$warnings),'error'=>null];
}

function getOrGenBatch(PDO $pdo,int $userId,array $types,array $lessons,string $token,bool $force,array $wanted,bool $allowExtended,array $countModes):array{
  if(count($lessons)!==1){
    $results=[];
    foreach($types as $type){
      $results[$type]=getOrGen($pdo,$userId,$type,$lessons,$token,$force,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
    }
    return $results;
  }

  $lesson=$lessons[0];
  $results=[];
  foreach($types as $type){
    $maximum=(int)($wanted[$type]??0);
    $countMode=$countModes[$type]??'fixed';
    $source=prepareLessonStudySource($pdo,$userId,$lesson,$type,$maximum,$allowExtended,$countMode);
    $minimumWords=($type!=='explanation'&&$countMode==='auto')?11:50;
    $warning=$source['truncated']?'Only the first 3,000 words were used. Split the file into separate lessons for complete coverage.':'';
    if($source['word_count']<$minimumWords){
      $message=$source['word_count']<=10?'We couldn\'t read text from this file.':'Add more text so we can create reliable study material.';
      $results[$type]=['content'=>null,'cached'=>false,'combined'=>false,'error'=>$message];
      continue;
    }
    if(!empty($source['count_error'])){
      $results[$type]=['content'=>null,'cached'=>false,'combined'=>false,'error'=>$source['count_error']];
      continue;
    }

    $reuseInfo=null;
    $content=$force?null:cachedLessonOutput($pdo,$lesson,$type,$source['n'],$allowExtended,$source['generation_key'],$countMode,$reuseInfo);
    if($content!==null){
      $results[$type]=[
        'content'=>$content,'cached'=>true,'combined'=>false,
        'generation_key'=>$source['generation_key'],'n'=>$source['n'],
        'source_events'=>[contentReuseAiSourceEvent($pdo,$lesson,'reused',$reuseInfo)],
        'warning'=>$warning,'error'=>null,
      ];
      continue;
    }
    $materialOptions=[
      'source_hash'=>(string)$lesson['content_hash'],
      'source_version'=>(int)$lesson['version'],
      'source_words'=>studyWordCount((string)$source['text']),
      'generation_key'=>$source['generation_key'],
      'language'=>'auto',
    ];
    $materialOptions=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],$materialOptions);
    $contentKey=courseMaterialContentKey((int)$lesson['subject_id'],(int)$lesson['id'],$type,$materialOptions);
    $lockName=null;
    try{
      $lockName=courseMaterialAcquireLock($pdo,$contentKey);
    }catch(RuntimeException $lockError){
      $results[$type]=['content'=>null,'cached'=>false,'combined'=>false,'error'=>$lockError->getMessage()];
      continue;
    }
    try{
      if(!$force){
        $reuseInfo=null;
        $cached=cachedLessonOutput($pdo,$lesson,$type,(int)$source['n'],$allowExtended,(string)$source['generation_key'],$countMode,$reuseInfo);
        if($cached!==null){
          $results[$type]=[
            'content'=>$cached,'cached'=>true,'combined'=>false,
            'generation_key'=>$source['generation_key'],'n'=>$source['n'],
            'source_events'=>[contentReuseAiSourceEvent($pdo,$lesson,'reused',$reuseInfo)],
            'warning'=>$warning,'error'=>null,
          ];
          continue;
        }
      }
      if(function_exists('set_time_limit'))set_time_limit(600);
      $sectionResult=generateStudyOutputBySections($pdo,$userId,$lesson,$type,$source,$token,$allowExtended,$countMode,$force);
      if($sectionResult['content']===null){
        $results[$type]=['content'=>null,'cached'=>false,'combined'=>false,'error'=>$sectionResult['error']??'Study materials could not be generated. Please try again.'];
        continue;
      }
      courseMaterialCacheStore($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$materialOptions,(string)$sectionResult['content']);
      $sourceEvents=[];
      if((int)($sectionResult['reused_sections']??0)>0){
        $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'reused',$sectionResult['reuse_info']??null);
      }
      if((int)($sectionResult['generated_sections']??0)>0
        ||(int)($sectionResult['rebuilt_legacy_sections']??0)>0
        ||!$sourceEvents){
        $sourceEvents[]=contentReuseAiSourceEvent($pdo,$lesson,'generated');
      }
      $results[$type]=[
        'content'=>$sectionResult['content'],
        'cached'=>(bool)$sectionResult['cached'],
        'combined'=>false,
        'generation_key'=>$source['generation_key'],
        'n'=>$source['n'],
        'source_events'=>$sourceEvents,
        'warning'=>$warning,
        'reused_sections'=>(int)($sectionResult['reused_sections']??0),
        'generated_sections'=>(int)($sectionResult['generated_sections']??0),
        'rebuilt_legacy_sections'=>(int)($sectionResult['rebuilt_legacy_sections']??0),
        'partial_reuse'=>(int)($sectionResult['reused_sections']??0)>0
          &&((int)($sectionResult['generated_sections']??0)>0||(int)($sectionResult['rebuilt_legacy_sections']??0)>0),
        'error'=>null,
      ];
    }finally{
      if($lockName!==null)courseMaterialReleaseLock($pdo,$lockName);
    }
  }
  return $results;
}

function getOrGenStudyBundle(PDO $pdo,int $userId,array $types,array $lesson,string $token,bool $force,array $wanted,bool $allowExtended,array $countModes):array{
  $normalTypes=array_values(array_intersect($types,['explanation','quiz','flashcard']));
  $results=$normalTypes?getOrGenBatch($pdo,$userId,$normalTypes,[$lesson],$token,$force,$wanted,$allowExtended,$countModes):[];
  $missing=[];
  $counts=[];
  $sourceText=null;

  foreach($normalTypes as $type){
    if(($results[$type]['content']??null)!==null||!str_contains(($results[$type]['error']??''),'unavailable right now'))continue;
    $source=prepareLessonStudySource($pdo,$userId,$lesson,$type,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
    $minimumWords=($type!=='explanation'&&($countModes[$type]??'fixed')==='auto')?11:50;
    if($source['word_count']<$minimumWords||!empty($source['count_error']))continue;
    $missing[]=$type;
    $counts[$type]=(int)$source['n'];
    if($sourceText===null)$sourceText=(string)$source['text'];
    $results[$type]['bundle_source']=$source;
  }

  if(in_array('microlearning',$types,true)){
    $microSource=microLessonText($pdo,$userId,$lesson);
    if(microWordCount($microSource)<=10){
      $results['microlearning']=['content'=>null,'cached'=>false,'error'=>'We couldn\'t read text from this file.'];
    }else{
      $microCapacity=MICRO_MAX_TARGET_UNITS;
      $cachedUnits=$force?null:microLoad($pdo,$lesson,null,'auto');
      if($cachedUnits!==null&&count($cachedUnits)>$microCapacity)$cachedUnits=null;
      $microOptions=[
        'source_hash'=>(string)$lesson['content_hash'],
        'source_version'=>(int)($lesson['version']??1),
        'variant'=>['count_mode'=>'auto'],
      ];
      $microOptions=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],$microOptions);
      $microKey=courseMaterialContentKey((int)$lesson['subject_id'],(int)$lesson['id'],'microlearning',$microOptions);
      $microLock=null;
      try{
        $microLock=courseMaterialAcquireLock($pdo,$microKey);
        if(!$force)$cachedUnits=microLoad($pdo,$lesson,null,'auto');
        if($cachedUnits!==null&&count($cachedUnits)<=$microCapacity){
          $results['microlearning']=[
            'content'=>$cachedUnits,
            'cached'=>true,
            'source_events'=>[['lesson'=>$lesson,'event'=>'reused','reuse'=>null]],
            'error'=>null,
          ];
        }else{
          $generationError=null;
          $reuseStats=[];
          $units=microGenerate($pdo,$userId,$lesson,$token,$generationError,null,'auto',$reuseStats,$force);
          if($units===null){
            $results['microlearning']=['content'=>null,'cached'=>false,'error'=>$generationError??'Study materials could not be generated. Please try again.'];
          }else{
            microSave($pdo,$lesson,$units,'auto');
            $reusedSections=(int)($reuseStats['reused_sections']??0);
            $generatedSections=(int)($reuseStats['generated_sections']??0);
            $rebuiltLegacySections=(int)($reuseStats['rebuilt_legacy_sections']??0);
            $microEvents=[];
            if($reusedSections>0){
              $microEvents[]=['lesson'=>$lesson,'event'=>'reused','reuse'=>$reuseStats['reuse_info']??null];
            }
            if($generatedSections>0||$rebuiltLegacySections>0||!$microEvents){
              $microEvents[]=['lesson'=>$lesson,'event'=>'generated','reuse'=>null];
            }
            $results['microlearning']=[
              'content'=>$units,
              'cached'=>$generatedSections===0&&$rebuiltLegacySections===0,
              'source_events'=>$microEvents,
              'reused_sections'=>$reusedSections,
              'generated_sections'=>$generatedSections,
              'rebuilt_legacy_sections'=>$rebuiltLegacySections,
              'partial_reuse'=>$reusedSections>0&&($generatedSections>0||$rebuiltLegacySections>0),
              'error'=>null,
            ];
          }
        }
      }catch(RuntimeException $microError){
        $results['microlearning']=['content'=>null,'cached'=>false,'error'=>$microError->getMessage()];
      }finally{
        if($microLock!==null)courseMaterialReleaseLock($pdo,$microLock);
      }
    }
  }

  if(!$missing)return $results;
  if(!$token){
    foreach($missing as $type)$results[$type]=['content'=>null,'cached'=>false,'error'=>'Study material generation is unavailable right now. Please contact the administrator.'];
    return $results;
  }

  $lockRequests=[];
  foreach($missing as $type){
    if($type==='microlearning'){
      $options=[
        'source_hash'=>(string)$lesson['content_hash'],
        'source_version'=>(int)($lesson['version']??1),
        'variant'=>['count_mode'=>'auto'],
      ];
    }else{
      $source=$results[$type]['bundle_source'];
      $options=[
        'source_hash'=>(string)$lesson['content_hash'],
        'source_version'=>(int)$lesson['version'],
        'source_words'=>studyWordCount((string)$source['text']),
        'generation_key'=>(string)$source['generation_key'],
        'language'=>'auto',
      ];
    }
    $options=courseMaterialOptionsForSubject($pdo,(int)$lesson['subject_id'],$options);
    $lockRequests[$type]=[
      'key'=>courseMaterialContentKey((int)$lesson['subject_id'],(int)$lesson['id'],$type,$options),
      'options'=>$options,
    ];
  }
  uasort($lockRequests,static function($left,$right){return strcmp($left['key'],$right['key']);});
  $materialLocks=[];
  try{
    foreach($lockRequests as $type=>$request)$materialLocks[$type]=courseMaterialAcquireLock($pdo,$request['key']);
  }catch(RuntimeException $lockError){
    foreach($materialLocks as $lockName)courseMaterialReleaseLock($pdo,$lockName);
    foreach($missing as $type)$results[$type]=['content'=>null,'cached'=>false,'error'=>$lockError->getMessage()];
    return $results;
  }

  try{
  if(!$force){
    foreach($missing as $type){
      $options=$lockRequests[$type]['options'];
      if($type==='microlearning'){
        $cached=courseMaterialFindLatest($pdo,(int)$lesson['subject_id'],'microlearning',(string)$lesson['content_hash'],['count_mode'=>'auto']);
        $cachedUnits=$cached?json_decode((string)$cached['content'],true):null;
        if(!is_array($cachedUnits)||!$cachedUnits||count($cachedUnits)>MICRO_MAX_TARGET_UNITS)continue;
        $reuse=($cached['match_type']??'')==='similar'?[
          'original_lesson_id'=>(int)($cached['original_lesson_id']??0),
          'original_user_id'=>(int)($cached['original_user_id']??0),
          'match_type'=>'similar',
          'similarity'=>(float)($cached['similarity']??0),
        ]:null;
        $results[$type]=[
          'content'=>$cachedUnits,'cached'=>true,
          'source_events'=>[['lesson'=>$lesson,'event'=>'reused','reuse'=>$reuse]],
          'error'=>null,
        ];
      }else{
        $source=$results[$type]['bundle_source'];
        $cached=courseMaterialFind($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,$options);
        $validationError=null;
        if(!$cached||validateStudyOutput($type,(string)$cached['content'],(int)$source['n'],$allowExtended,$validationError,(string)$source['text'],studyOutputHasChunkedMarker((string)$cached['content']))===null)continue;
        if((int)$cached['course_id']!==(int)$lesson['subject_id']||(int)$cached['topic_id']!==(int)$lesson['id']){
          persistSharedStudyOutput($pdo,$lesson,$type,$options,(string)$cached['content']);
        }
        $results[$type]=[
          'content'=>(string)$cached['content'],'cached'=>true,
          'generation_key'=>(string)$source['generation_key'],'n'=>(int)$source['n'],
          'source_events'=>[contentReuseAiSourceEvent($pdo,$lesson,'reused')],
          'warning'=>!empty($source['truncated'])?'Only the first 3,000 words were used. Split the file into separate lessons for complete coverage.':'',
          'error'=>null,
        ];
      }
      $missing=array_values(array_diff($missing,[$type]));
    }
  }
  if(!$missing)return $results;

  $lessonForPrompt=$results['microlearning_lesson']??$lesson;
  $promptSource=$sourceText??(string)$lesson['raw_text'];
  [$system,$user]=buildStudyBundlePrompt($missing,$counts,(string)$lessonForPrompt['title'],$promptSource,$allowExtended);
  if(function_exists('set_time_limit'))set_time_limit(125);
  $providerError=null;
  $httpStatus=null;
  $response=callGemini($system,$user,$token,$providerError,$httpStatus);
  if($response===null&&$httpStatus!==400){
    $fallbackAttempted=false;
    $response=callAiBackup($system,$user,null,$fallbackAttempted);
    if($response===null&&$fallbackAttempted)$providerError='The study service is temporarily unavailable. Please try again shortly.';
  }
  if($response===null){
    $message=$providerError??'Study materials could not be generated. Please try again or contact the administrator.';
    foreach($missing as $type)$results[$type]=['content'=>null,'cached'=>false,'error'=>$message];
    return $results;
  }

  $generated=parseStudyBundleResponse($response,$missing,$counts,$allowExtended);
  foreach($missing as $type){
    $result=$generated[$type]??['content'=>null,'error'=>'The AI reply omitted this study output. Please try again.'];
    if($result['content']!==null&&$type!=='microlearning'){
      $source=$results[$type]['bundle_source'];
      $actualCount=itemCountOf($type,(string)$result['content']);
      if($type==='quiz'&&$actualCount!==null&&!lessonHasEnoughQuizQuestions($actualCount)){
        $result=['content'=>null,'error'=>'This lesson is too short for a quiz. Add more content.'];
      }elseif($actualCount!==null&&$actualCount<(int)$source['n']&&($countModes[$type]??'fixed')!=='auto'){
        $result=[
          'content'=>null,
          'error'=>'This lesson can support about '.$actualCount.' reliable '.($type==='quiz'?'questions':'flashcards').'. Choose Auto or a smaller count, or add more text.',
        ];
      }else{
        $result['generation_key']=(string)$source['generation_key'];
        $result['n']=(int)$source['n'];
        $result['warning']=$source['truncated']?'Only the first 3,000 words were used. Split the file into separate lessons for complete coverage.':'';
        $result['source_events']=[contentReuseAiSourceEvent($pdo,$lesson,'generated')];
        courseMaterialCacheStore($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],$type,[
          'source_hash'=>(string)$lesson['content_hash'],
          'source_version'=>(int)$lesson['version'],
          'source_words'=>studyWordCount((string)$source['text']),
          'generation_key'=>(string)$source['generation_key'],
          'language'=>'auto',
        ],(string)$result['content']);
      }
    }elseif($result['content']!==null){
      $result['source_events']=[['lesson'=>$results['microlearning_lesson']??$lesson,'event'=>'generated','reuse'=>null]];
      courseMaterialCacheStore($pdo,(int)$lesson['subject_id'],(int)$lesson['id'],'microlearning',[
        'source_hash'=>(string)$lesson['content_hash'],
        'source_version'=>(int)($lesson['version']??1),
        'variant'=>['count_mode'=>'auto'],
      ],json_encode($result['content'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
    }
    $results[$type]=array_merge(['cached'=>false],$result);
  }
  return $results;
  }finally{
    foreach($materialLocks as $lockName)courseMaterialReleaseLock($pdo,$lockName);
  }
}

function getCachedOutput(PDO $pdo,int $userId,string $type,array $lessons,int $want=0,bool $allowExtended=false,string $countMode='fixed'):?array{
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
  if(count($lessons)>1){
    $query=$pdo->prepare('SELECT content FROM combined_study_tools WHERE user_id=? AND cache_key=? AND type=?');
    $query->execute([$userId,$cacheKey,$type]);
    $content=$query->fetchColumn();
    if($content!==false)return['content'=>$content,'cached'=>true,'combined'=>true,'warning'=>implode(' ',$warnings),'error'=>null];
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

$outputResults=[];$outputErrors=[];$outputWarnings=[];$wasCached=false;$saveSuccess='';$microlearningStatus='';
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
    $pendingSource=storedLessonSource($pdo,(int)$uid,$pendingLesson);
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
          validateStudyOutput($type,(string)($pending['content']??''),(int)($pending['n']??($wanted[$type]??0)),!empty($pending['allow_extended']),$pendingValidationError,$pendingSource,studyOutputHasChunkedMarker((string)($pending['content']??'')))===null){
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
            $materialQuery=$pdo->prepare('SELECT id FROM study_tools WHERE lesson_id=? AND type=? AND source_hash=? AND source_version=? AND generation_key=? LIMIT 1');
            $materialQuery->execute([(int)$pendingLesson['id'],$type,$pending['content_hash'],(int)$pending['source_version'],$pending['generation_key']]);
            $materialId=(int)$materialQuery->fetchColumn();
            if($materialId>0){
              courseMaterialRegister($pdo,(int)$pendingLesson['subject_id'],(int)$pendingLesson['id'],$type,[
                'source_hash'=>(string)$pending['content_hash'],
                'source_version'=>(int)$pending['source_version'],
                'generation_key'=>(string)$pending['generation_key'],
                'language'=>'auto',
              ],'study_tools',$materialId);
              recordUserActivity($pdo,$uid,'generate','study_tool',$materialId,'Generated and saved '.$type.' for '.$pendingLesson['title']);
            }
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
    $typesToGenerate=array_values(array_intersect($selectedTypes,$outputTypes));
    foreach($typesToGenerate as $type)unset($_SESSION['pending_study_outputs'][$type]);
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    $newPendingOutputs=[];
    $bundleResults=null;
    if(count($selectedTypes)>1&&count($selectedLessons)===1){
      $bundleResults=getOrGenStudyBundle($pdo,(int)$uid,$selectedTypes,$selectedLessons[0],$AI_KEY,$force,$wanted,$allowExtended,$countModes);
      $batchResults=array_intersect_key($bundleResults,array_flip($typesToGenerate));
    }else{
      $batchResults=$typesToGenerate?getOrGenBatch($pdo,(int)$uid,$typesToGenerate,$selectedLessons,$AI_KEY,$force,$wanted,$allowExtended,$countModes):[];
    }
    foreach($typesToGenerate as $type){
      $res=$batchResults[$type];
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
    if($bundleResults!==null&&in_array('microlearning',$selectedTypes,true)){
      $res=$bundleResults['microlearning']??['content'=>null,'cached'=>false,'error'=>'Microlearning was not generated. Please try again.'];
      logActivity($pdo,(int)$uid,'microlearning',!empty($res['cached'])?'cache':'ai',empty($res['error'])?'ok':'error',$res['error']??null);
      if($res['content']!==null){
        foreach(($res['source_events']??[]) as $sourceEvent){
          if(isset($sourceEvent['lesson']))contentReuseRecordLessonEvent($pdo,$sourceEvent['lesson'],'microlearning',$sourceEvent['event'],$sourceEvent['reuse']??null);
        }
        if(empty($res['cached'])){
          $microLesson=$res['source_events'][0]['lesson']??$selectedLessons[0];
          microSave($pdo,$microLesson,$res['content'],'auto');
          if($force)microResetProgress($pdo,(int)$uid,$microLesson,count($res['content']),'auto');
          $microlearningStatus='Generated and saved';
        }else{
          $microlearningStatus='Saved units reused';
        }
      }
      if(!empty($res['error']))$outputErrors['microlearning']=$res['error'];
      $wasCached=$wasCached||!empty($res['cached']);
    }elseif(in_array('microlearning',$selectedTypes,true)){
      if(count($selectedLessons)!==1){
        $outputErrors['microlearning']='Generate Microlearning for one lesson at a time.';
      }else{
        $microLesson=$selectedLessons[0];
        $microSource=microLessonText($pdo,(int)$uid,$microLesson);
        if(microWordCount($microSource)<=10){
          $outputErrors['microlearning']='We couldn\'t read text from this file.';
        }else{
          $microCapacity=MICRO_MAX_TARGET_UNITS;
          $cachedMicroUnits=$force?null:microLoad($pdo,$microLesson,null,'auto');
          if($cachedMicroUnits!==null&&count($cachedMicroUnits)>$microCapacity)$cachedMicroUnits=null;
          if(!$force&&$cachedMicroUnits!==null){
            $match=contentReuseFindBestMatch($pdo,$microLesson,(int)$microLesson['subject_id']);
            $reuse=$match?[
              'original_lesson_id'=>(int)$match['id'],
              'original_user_id'=>(int)$match['user_id'],
              'match_type'=>(string)$match['match_type'],
              'similarity'=>(float)$match['similarity'],
            ]:null;
            contentReuseRecordLessonEvent($pdo,$microLesson,'microlearning','reused',$reuse);
            logActivity($pdo,(int)$uid,'microlearning','cache');
            $microlearningStatus='Saved units reused';
            $wasCached=true;
          }else{
            $generationError=null;
            $sectionReuseStats=[];
            $materialResult=getOrGenerateMaterial(
              $pdo,
              (int)$microLesson['subject_id'],
              (int)$microLesson['id'],
              'microlearning',
              [
                'source_hash'=>(string)$microLesson['content_hash'],
                'source_version'=>(int)($microLesson['version']??1),
                'variant'=>['count_mode'=>'auto'],
              ],
              static function() use ($pdo,$uid,$microLesson,$AI_KEY,&$generationError,&$sectionReuseStats,$force){
                return microGenerate($pdo,(int)$uid,$microLesson,$AI_KEY,$generationError,null,'auto',$sectionReuseStats,$force);
              },
              static function(array $units) use ($pdo,$microLesson){
                microSave($pdo,$microLesson,$units,'auto');
                $query=$pdo->prepare('SELECT id FROM micro_units WHERE lesson_id=? AND source_version=? AND count_mode=? AND unit_count=?');
                $query->execute([(int)$microLesson['id'],(int)($microLesson['version']??1),'auto',count($units)]);
                return ['storage_table'=>'micro_units','material_id'=>(int)$query->fetchColumn(),'already_registered'=>true];
              },
              $force
            );
            $generated=$materialResult['content'];
            $generatedSections=(int)($sectionReuseStats['generated_sections']??0);
            $rebuiltLegacySections=(int)($sectionReuseStats['rebuilt_legacy_sections']??0);
            $reusedSections=(int)($sectionReuseStats['reused_sections']??0);
            $sectionsOnlyReused=$generated!==null&&$generatedSections===0&&$rebuiltLegacySections===0&&$reusedSections>0;
            logActivity($pdo,(int)$uid,'microlearning',(!empty($materialResult['cached'])||$sectionsOnlyReused)?'cache':'ai',$generated===null?'error':'ok',$generationError);
            if($generated===null){
              $outputErrors['microlearning']=$generationError??'AI could not generate the units. Try again.';
            }elseif(!empty($materialResult['cached'])||$sectionsOnlyReused){
              contentReuseRecordLessonEvent($pdo,$microLesson,'microlearning','reused',$sectionReuseStats['reuse_info']??null);
              $microlearningStatus='Saved units reused';
              $wasCached=true;
            }else{
              if($reusedSections>0){
                contentReuseRecordLessonEvent($pdo,$microLesson,'microlearning','reused',$sectionReuseStats['reuse_info']??null);
              }
              if($generatedSections>0||$rebuiltLegacySections>0){
                contentReuseRecordLessonEvent($pdo,$microLesson,'microlearning','generated');
              }
              if($force)microResetProgress($pdo,(int)$uid,$microLesson,count($generated),'auto');
              $microlearningStatus=($reusedSections>0?'Partially reused and generated':'Generated and saved');
            }
          }
        }
      }
    }
    if(session_status()!==PHP_SESSION_ACTIVE&&!session_start()){
      throw new RuntimeException('Could not restore the session after generating study content.');
    }
    foreach($newPendingOutputs as $type=>$pending)$_SESSION['pending_study_outputs'][$type]=$pending;
  }
}elseif($selectedLessons){
  if(isset($_GET['saved']))$saveSuccess='Generated study outputs saved to the '.$lesson['subject_name'].' subject.';
  foreach(array_intersect($selectedTypes,$outputTypes) as $type){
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
  if($_SERVER['REQUEST_METHOD']==='POST'&&!in_array($type,$selectedTypes,true))continue;
  if($selectedLessons&&!isset($outputResults[$type])&&!isset($outputErrors[$type])){
    $res=getCachedOutput($pdo,$uid,$type,$selectedLessons,(int)($wanted[$type]??0),$allowExtended,$countModes[$type]??'fixed');
    if($res){$outputResults[$type]=$res['content'];if(!empty($res['warning']))$outputWarnings[$type]=$res['warning'];$wasCached=true;}
  }
}
$quizQs=isset($outputResults['quiz'])?parseQuiz($outputResults['quiz']):[];
$flashcards=isset($outputResults['flashcard'])?parseFC($outputResults['flashcard']):[];
if ($quizQs && count($quizQs) < 5) {
  $outputErrors['quiz']='This lesson is too short for a quiz. Add more content.';
}
$pendingSaveTypes=[];
$autoSaveGeneratedOutputs=$_SERVER['REQUEST_METHOD']==='POST'&&($_POST['auto_save_outputs']??'')==='1'&&($_POST['action']??'generate')!=='save_outputs';
$autoOpenStudyType=null;
if($lesson){
  foreach($outputTypes as $type){
    $pending=$_SESSION['pending_study_outputs'][$type]??null;
    if(is_array($pending)&&(int)$pending['lesson_id']===$lesson_id&&$pending['type']===$type&&
      hash_equals((string)$pending['content_hash'],(string)$lesson['content_hash'])&&
      (int)$pending['source_version']===(int)$lesson['version']){
      $pendingSaveTypes[$type]=$pending;
    }
  }
  if($autoSaveGeneratedOutputs)$pendingSaveTypes=array_intersect_key($pendingSaveTypes,array_flip($selectedTypes));
  if($autoSaveGeneratedOutputs&&!$outputErrors&&!$pendingSaveTypes){
    foreach($selectedTypes as $type){
      if($type==='microlearning'&&$microlearningStatus!==''&&!isset($outputErrors[$type])){
        $autoOpenStudyType=$type;
        break;
      }
      if(in_array($type,$outputTypes,true)&&isset($outputResults[$type])&&!isset($outputErrors[$type])){
        $autoOpenStudyType=$type;
        break;
      }
    }
  }
}

$showStatus=$_SERVER['REQUEST_METHOD']==='POST'||!empty($pendingSaveTypes);
$showLessonGenerationScreen=$isLessonGenerationPage
  &&($autoGenerateFromLesson||$autoSaveGeneratedOutputs&&!$outputErrors);
$outputLabels=['explanation'=>'Summary','microlearning'=>'Microlearning','quiz'=>'Quiz','flashcard'=>'Flashcards'];
$selectedOutputLabels=[];
foreach($outputLabels as $type=>$label){
  if(in_array($type,$selectedTypes,true))$selectedOutputLabels[]=$label;
}

$pageTitle=$isLessonGenerationPage?'Creating study materials | StudiMate':'AI Tools | StudiMate';
$topbarTitle=$isLessonGenerationPage?'Creating study materials':'AI Tools';
$topbarDescription=$isLessonGenerationPage?'':'Create summaries, microlearning, quizzes, and flashcards from your lessons.';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<?php ob_start();?>
  <div class="card ai-picker-card">
    <div class="card-header"><h3>LESSON</h3></div>
    <div class="card-body">
      <?php if(!$lessonList):?>
      <p class="text-sm text-muted">Add a lesson before requesting study tools.</p>
      <?php else:?>
      <label for="lessonSelect" class="sr-only">Lesson</label>
      <div class="autocomplete-field ai-lesson-picker" data-autocomplete
           data-autocomplete-navigate="true" data-autocomplete-url="ai_tools.php"
           data-autocomplete-tab="<?=htmlspecialchars($selectedType,ENT_QUOTES,'UTF-8')?>">
        <input id="lessonSelect" type="text" class="form-control ai-lesson-select"
               data-autocomplete-input role="combobox" aria-autocomplete="list"
               aria-expanded="false" aria-controls="lessonOptions" aria-haspopup="listbox"
               autocomplete="off" value="<?=htmlspecialchars((string)($lesson['title']??''),ENT_QUOTES,'UTF-8')?>"
               placeholder="Search lessons">
        <button type="button" class="autocomplete-toggle" data-autocomplete-toggle
                aria-label="Show lessons" aria-expanded="false">
          <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="autocomplete-options ai-lesson-options" id="lessonOptions" role="listbox" hidden>
          <?php $currentSubject='';foreach($lessonList as $option):?>
          <?php if($currentSubject!==$option['subject_name']):?>
          <?php if($currentSubject!==''):?></div><?php endif;$currentSubject=$option['subject_name'];?>
          <div class="autocomplete-group" data-autocomplete-group role="group"
               aria-label="<?=htmlspecialchars($currentSubject,ENT_QUOTES,'UTF-8')?>">
            <div class="autocomplete-group-label"><?=htmlspecialchars($currentSubject,ENT_QUOTES,'UTF-8')?></div>
          <?php endif;?>
            <button type="button" class="autocomplete-option ai-lesson-option" role="option"
                    aria-selected="<?=(int)$option['id']===$lesson_id?'true':'false'?>"
                    data-autocomplete-option data-value="<?=(int)$option['id']?>">
              <?=htmlspecialchars($option['title'],ENT_QUOTES,'UTF-8')?>
            </button>
          <?php endforeach;?>
          </div>
          <div class="autocomplete-empty" data-autocomplete-empty hidden>No matching lessons</div>
        </div>
      </div>
      <?php if($lesson):?>
      <div class="ai-lesson-context">Subject: <?=htmlspecialchars($lesson['subject_name'])?></div>
      <?php endif;?>
      <?php endif;?>
    </div>
  </div>
<?php $aiLessonPicker=ob_get_clean();ob_start();?>
  <?php if($lessonList):?>
  <?php $aiExistingTypes=array_values(array_intersect(array_keys($outputResults),$outputTypes));?>
  <form method="POST" id="aiGenerationForm" class="ai-generation-form" data-ai-existing-types="<?=htmlspecialchars(json_encode($aiExistingTypes,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT),ENT_QUOTES,'UTF-8')?>">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrfToken)?>">
        <input type="hidden" name="lesson_id" value="<?=$lesson_id?>">
        <?php if($autoGenerateFromLesson):?><input type="hidden" name="auto_save_outputs" value="1"><?php endif;?>
    <div class="ai-generation-layout">
      <div class="ai-generation-left">
        <?=$aiLessonPicker?>
        <section class="card ai-generator-card">
          <div class="card-header"><h3>STUDY OUTPUT</h3></div>
          <div class="card-body">
            <p class="text-sm text-muted" id="aiOutputHint" style="margin:0">Select one or more study outputs to generate.</p>
            <div class="output-picker ai-output-picker" role="group" aria-label="Study outputs" aria-describedby="aiOutputHint">
              <?php foreach([
                'explanation'=>['Summary','fa-align-left','An organized, informative overview of the lesson.'],
                'microlearning'=>['Microlearning','fa-bolt','Create short interactive units for this lesson.'],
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
            <div class="ai-tools-disclaimer" role="note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>AI-generated content may contain mistakes. Please verify important information.</span></div>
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
          <button type="submit" class="btn btn-primary ai-generate-button"><i class="fas fa-play" aria-hidden="true"></i> Generate</button>
          <div class="text-sm text-muted" data-ai-progress role="status" aria-live="polite" hidden style="margin-top:10px"></div>
          <?php endif;?>
        </div>
      </aside>
    </div>
  </form>
  <div class="modal-overlay" id="aiRegenerateModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="aiRegenerateTitle" aria-describedby="aiRegenerateDescription">
      <h3 id="aiRegenerateTitle">Nakapag-generate ka na</h3>
      <p id="aiRegenerateDescription" class="text-sm text-muted">Nakapag-generate ka na ng <strong data-ai-regenerate-types></strong> para sa lesson na ito. Gusto mo bang kanselahin o gumawa ng fresh version?</p>
      <div class="flex items-center justify-end gap-2" style="margin-top:18px">
        <button type="button" class="btn btn-outline btn-pill" id="cancelAIRegenerate">Cancel</button>
        <button type="button" class="btn btn-primary btn-pill" id="confirmAIRegenerate">Fresh Generate</button>
      </div>
    </div>
  </div>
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
      <p class="text-sm text-muted" style="margin:0 0 14px">New summary, quiz, and flashcard outputs must be saved within 1 minute. Microlearning units are saved automatically.</p>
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
      <?php if(in_array('microlearning',$selectedTypes,true)):?>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
        <div>
          <strong class="text-sm"><i class="fas fa-bolt"></i> Microlearning</strong>
          <?php if(isset($outputErrors['microlearning'])):?>
          <div class="text-sm" style="color:var(--danger)"><?=htmlspecialchars($outputErrors['microlearning'])?></div>
          <?php else:?>
          <div class="text-sm text-muted"><?=htmlspecialchars($microlearningStatus?:'Not generated yet')?></div>
          <?php endif;?>
        </div>
        <?php if($microlearningStatus!==''&&!isset($outputErrors['microlearning'])):?>
        <a class="btn btn-outline btn-pill btn-sm" style="width:auto" href="study.php?lesson_id=<?=(int)$lesson_id?>&amp;tab=microlearning&amp;open=1">Open in Study</a>
        <?php endif;?>
      </div>
      <?php endif;?>
    </div>
  </div>
  <?php endif;?>
  <?php if($pendingSaveTypes):?>
  <form method="POST" id="pendingStudyOutputSaveForm" class="mb-4" style="margin-top:16px">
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
<?php $aiMainContent=ob_get_clean();$aiToolsBanner='';
if($showLessonGenerationScreen){
  $aiGenerationContent=$aiMainContent;
  ob_start();?>
  <section class="lesson-generation-screen" aria-labelledby="lessonGenerationTitle" aria-busy="true">
    <span class="lesson-generation-spinner" aria-hidden="true"></span>
    <h2 id="lessonGenerationTitle">Creating your study materials</h2>
    <p>Saving <strong><?=htmlspecialchars($lesson['title']??'your lesson',ENT_QUOTES,'UTF-8')?></strong> to its subject and generating <?=htmlspecialchars(implode(', ',$selectedOutputLabels),ENT_QUOTES,'UTF-8')?>.</p>
    <p class="lesson-generation-status" data-generation-screen-status role="status" aria-live="polite">Preparing your lesson...</p>
    <small>Please keep this page open. Your generated materials will be saved to the subject automatically.</small>
    <div hidden><?=$aiGenerationContent?></div>
  </section>
  <?php $aiMainContent=ob_get_clean();
  ob_start();?>
  <div class="ai-tools-title">
    <div class="ai-tools-title-heading">Preparing your subject</div>
    <div class="ai-tools-title-context">Your lesson and selected study materials are being saved.</div>
  </div>
  <?php $aiToolsBanner=ob_get_clean();
}
renderModulePageLayout([
  'banner'=>$aiToolsBanner,
  'content'=>$aiMainContent,
],'ai-tools-page');
?>

<?php
$extraJs='document.querySelectorAll(".ai-output-option input").forEach(function(input){input.addEventListener("change",function(){var selected=Array.from(document.querySelectorAll(".ai-output-option input:checked")).map(function(item){return item.parentElement.querySelector(".ai-output-title").textContent.trim();});var outputSummary=document.querySelector("[data-ai-output-summary]");if(outputSummary)outputSummary.textContent=selected.join(", ")||"None selected";});});(function(){var form=document.getElementById("aiGenerationForm");if(!form)return;var modal=document.getElementById("aiRegenerateModal");var cancel=document.getElementById("cancelAIRegenerate");var confirm=document.getElementById("confirmAIRegenerate");var checkedTypes=function(){return Array.from(form.querySelectorAll(".ai-output-option input:checked")).map(function(input){return input.value;});};var labels={explanation:"Summary",microlearning:"Microlearning",quiz:"Quiz",flashcard:"Flashcards"};var removeForce=function(){form.querySelectorAll("input[name=force_regenerate]").forEach(function(input){input.remove();});};if(cancel)cancel.addEventListener("click",function(){removeForce();form._aiConfirmed=false;if(modal){closeModal(modal.id);modal.setAttribute("aria-hidden","true");}});if(modal)modal.addEventListener("click",function(event){if(event.target===modal){removeForce();form._aiConfirmed=false;closeModal(modal.id);modal.setAttribute("aria-hidden","true");}});if(confirm)confirm.addEventListener("click",function(){var force=document.createElement("input");force.type="hidden";force.name="force_regenerate";force.value="1";form.appendChild(force);form._aiConfirmed=true;if(modal){closeModal(modal.id);modal.setAttribute("aria-hidden","true");}form.requestSubmit();});form.addEventListener("submit",async function(event){event.preventDefault();if(!form._aiConfirmed&&!form.querySelector("input[name=auto_save_outputs]")){var existing=[];try{existing=JSON.parse(form.dataset.aiExistingTypes||"[]");}catch(error){existing=[];}var overlap=checkedTypes().filter(function(type){return existing.indexOf(type)!==-1;});if(overlap.length&&modal){var target=modal.querySelector("[data-ai-regenerate-types]");if(target)target.textContent=overlap.map(function(type){return labels[type]||type;}).join(", ");openModal(modal.id);modal.setAttribute("aria-hidden","false");return;}}form._aiConfirmed=false;var button=form.querySelector("button[type=submit]");var status=form.querySelector("[data-ai-progress]");var stages=["Reading your lesson...","Writing study materials...","Checking answers...","Finishing up..."];var index=0;if(status){status.hidden=false;status.textContent=stages[index];}if(button)button.disabled=true;var timer=setInterval(function(){index=(index+1)%stages.length;if(status)status.textContent=stages[index];},3500);try{var response=await fetch(form.action||window.location.href,{method:"POST",body:new FormData(form),credentials:"same-origin",headers:{"X-Requested-With":"XMLHttpRequest"}});var html=await response.text();if(!response.ok)throw new Error("Generation request failed ("+response.status+").");clearInterval(timer);document.open();document.write(html);document.close();}catch(error){clearInterval(timer);removeForce();if(button)button.disabled=false;if(status)status.textContent=error.message||"Generation failed. Please try again.";}});})();';
if($autoGenerateFromLesson)$extraJs.='var generationForm=document.getElementById("aiGenerationForm");if(generationForm)generationForm.requestSubmit();';
if($autoSaveGeneratedOutputs&&!$outputErrors){
  if($pendingSaveTypes)$extraJs.='var saveForm=document.getElementById("pendingStudyOutputSaveForm");if(saveForm)saveForm.requestSubmit();';
  elseif($autoOpenStudyType){
    $autoOpenUrl='study.php?lesson_id='.$lesson_id.'&tab='.urlencode($autoOpenStudyType).($autoOpenStudyType==='microlearning'?'&open=1':'');
    $extraJs.='window.location.replace("'.$autoOpenUrl.'");';
  }
}
if(!empty($pendingSaveTypes)){
  $generationRoute=$isLessonGenerationPage?'generating.php':'ai_tools.php';
  $extraJs.="setTimeout(function(){window.location.href='".$generationRoute."?lesson_id=".(int)$lesson_id."';},".(($pendingTtl+2)*1000).");";
}
if($showLessonGenerationScreen){
  $extraJs.='(function(){var source=document.querySelector("[data-ai-progress]");var target=document.querySelector("[data-generation-screen-status]");if(!source||!target)return;var sync=function(){if(source.textContent.trim())target.textContent=source.textContent;};new MutationObserver(sync).observe(source,{childList:true,characterData:true,subtree:true,attributes:true,attributeFilter:["hidden"]});sync();})();';
}
include __DIR__ . '/../includes/footer.php';
?>
