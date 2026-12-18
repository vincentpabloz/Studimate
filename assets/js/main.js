// ============================================
// STUDIMATE — Main JavaScript
// ============================================

// ---- TOAST ----
function showToast(msg, type='success'){
  let c=document.getElementById('toastContainer');
  if(!c)return;
  const icons={success:'fa-check-circle',error:'fa-times-circle',warning:'fa-exclamation-triangle'};
  const colors={success:'#22C55E',error:'#EF4444',warning:'#F59E0B'};
  const t=document.createElement('div');
  t.className=`toast ${type==='error'?'error':type==='warning'?'warning':''}`;
  t.innerHTML=`<i class="fas ${icons[type]||icons.success}" style="color:${colors[type]||colors.success}"></i><span>${msg}</span>`;
  c.appendChild(t);
  setTimeout(()=>{t.style.animation='toastIn 0.3s ease reverse';setTimeout(()=>t.remove(),300)},3500);
}

// ---- MODALS ----
function openModal(id){const m=document.getElementById(id);if(m){m.classList.add('open');document.body.style.overflow='hidden'}}
function closeModal(id){const m=document.getElementById(id);if(m){m.classList.remove('open');document.body.style.overflow=''}}
document.querySelectorAll('.modal-overlay').forEach(m=>{m.addEventListener('click',e=>{if(e.target===m)closeModal(m.id)})});

// ---- FORM VALIDATION ----
function validateLogin(form){
  let ok=true; clearErrors(form);
  const e=form.querySelector('[name="email"]'), p=form.querySelector('[name="password"]');
  if(!e.value.trim()||!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e.value)){showErr(e,'Enter a valid email.');ok=false}
  if(!p.value||p.value.length<6){showErr(p,'Password must be at least 6 characters.');ok=false}
  return ok;
}
function validateRegister(form){
  let ok=true; clearErrors(form);
  const n=form.querySelector('[name="name"]'),e=form.querySelector('[name="email"]'),
        p=form.querySelector('[name="password"]'),c=form.querySelector('[name="confirm_password"]');
  if(!n||!n.value.trim()||n.value.trim().length<2){showErr(n,'Name must be at least 2 characters.');ok=false}
  if(!e||!e.value.trim()||!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e.value)){showErr(e,'Enter a valid email.');ok=false}
  if(!p||!p.value||p.value.length<8){showErr(p,'Password must be at least 8 characters.');ok=false}
  if(c&&p.value!==c.value){showErr(c,'Passwords do not match.');ok=false}
  return ok;
}
function showErr(input,msg){
  if(!input)return;
  input.classList.add('error');
  let err=input.parentElement.nextElementSibling;
  if(!err||!err.classList.contains('field-error')){err=document.createElement('div');err.className='field-error';input.parentElement.after(err)}
  err.textContent=msg;err.classList.add('show');
}
function clearErrors(form){
  form.querySelectorAll('.error,.valid').forEach(el=>el.classList.remove('error','valid'));
  form.querySelectorAll('.field-error').forEach(el=>{el.textContent='';el.classList.remove('show')});
}
function checkStrength(input){
  const v=input.value, bar=document.getElementById('pwBar'), lbl=document.getElementById('pwLbl');
  if(!bar)return;
  let s=0;if(v.length>=8)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
  const lvls=[{w:'25%',c:'#EF4444',t:'Weak'},{w:'50%',c:'#F59E0B',t:'Fair'},{w:'75%',c:'#F59E0B',t:'Good'},{w:'100%',c:'#22C55E',t:'Strong'}];
  const l=lvls[Math.max(0,s-1)];
  bar.style.width=v.length?l.w:'0';bar.style.background=l.c;
  if(lbl)lbl.textContent=v.length?l.t:'';
}
function togglePw(id,btn){
  const i=document.getElementById(id),ic=btn.querySelector('i');
  if(i.type==='password'){i.type='text';ic.className='fas fa-eye-slash'}else{i.type='password';ic.className='fas fa-eye'}
}

// ---- COLOR CHIPS ----
function initColorPicker(){
  document.querySelectorAll('.color-chip').forEach(c=>{
    c.addEventListener('click',()=>{
      document.querySelectorAll('.color-chip').forEach(x=>x.classList.remove('selected'));
      c.classList.add('selected');
      const inp=document.getElementById('colorInput');if(inp)inp.value=c.dataset.color;
    });
  });
}

// ---- CONFIRM DELETE ----
function confirmDelete(url,name){if(confirm(`Delete "${name}"? This cannot be undone.`))window.location.href=url}

// ---- QUIZ ----
let qData=[],qIdx=0,qScore=0,qAnswered=false,qAnswers=[];
function initQuiz(data){qData=data;qIdx=0;qScore=0;qAnswered=false;qAnswers=Array(data.length).fill(null);renderQ()}
function renderQ(){
  if(qIdx>=qData.length){showResult();return}
  const q=qData[qIdx];qAnswered=false;
  const pct=(qIdx/qData.length)*100;
  const pf=document.getElementById('quizFill');if(pf)pf.style.width=pct+'%';
  const qc=document.getElementById('qCurrent');if(qc)qc.textContent=qIdx+1;
  const qt=document.getElementById('qTotal');if(qt)qt.textContent=qData.length;
  const qtext=document.getElementById('qText');if(qtext)qtext.textContent=q.question;
  const opts=document.getElementById('qOpts');if(!opts)return;
  opts.innerHTML='';
  const keys=['A','B','C','D'];
  q.options.forEach((opt,i)=>{
    const d=document.createElement('div');d.className='quiz-opt';
    d.innerHTML=`<span class="quiz-opt-key">${keys[i]}</span><span>${opt}</span>`;
    d.addEventListener('click',()=>selectAns(d,i,q.correct));
    opts.appendChild(d);
  });
  const nb=document.getElementById('qNext');if(nb)nb.style.display='none';
}
function selectAns(el,idx,correct){
  if(qAnswered)return; qAnswered=true;
  qAnswers[qIdx]=idx;
  document.querySelectorAll('.quiz-opt').forEach((o,i)=>{
    if(i===correct)o.classList.add('correct');
    else if(i===idx&&idx!==correct)o.classList.add('wrong');
    o.style.pointerEvents='none';
  });
  if(idx===correct)qScore++;
  const nb=document.getElementById('qNext');if(nb)nb.style.display='flex';
}
function nextQ(){if(!qAnswered){showToast('Select an answer first.','warning');return}qIdx++;renderQ()}
function showResult(){
  const wrap=document.getElementById('quizWrap'),res=document.getElementById('quizResult');
  if(wrap)wrap.style.display='none';
  if(res){
    res.style.display='block';
    const pct=Math.round((qScore/qData.length)*100);
    const cc=pct>=80?'':pct>=50?'mid':'fail';
    res.querySelector('.score-circle').className=`score-circle ${cc}`;
    res.querySelector('.score-num').textContent=qScore;
    res.querySelector('.score-denom').textContent='/'+qData.length;
    res.querySelector('.score-pct').textContent=pct+'%';
    res.querySelector('.score-msg').textContent=pct>=80?'🎉 Excellent! Review in 7 days.':pct>=50?'👍 Good job! Review in 3 days.':'📖 Keep studying! Review in 1 day.';
    const lid=document.getElementById('lessonId');
    if(lid){
      const csrf=document.getElementById('quizCsrfToken');
      fetch('actions/save_quiz.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({lesson_id:lid.value,answers:qAnswers,csrf_token:csrf?csrf.value:''})})
        .then(r=>r.json()).then(d=>{if(d.success)showToast('Score saved!');else showToast(d.error||'Could not save quiz result.','error')})
        .catch(()=>showToast('Could not save quiz result. Please try again.','error'));
    }
  }
}

// ---- FLASHCARD NAV ----
let fcIdx=0,fcTotal=0;
function fcNav(dir){
  const cur=document.getElementById('fc'+fcIdx);if(cur)cur.style.display='none';
  fcIdx=(fcIdx+dir+fcTotal)%fcTotal;
  const nxt=document.getElementById('fc'+fcIdx);if(nxt)nxt.style.display='block';
  const n=document.getElementById('fcNum');if(n)n.textContent=fcIdx+1;
  document.querySelectorAll('.fc-scene').forEach(s=>s.classList.remove('flipped'));
}

// ---- STUDY MODAL ----
let studyQuestions=[],studyAnswers=[],studyOptionOrder=[],studyCardCount=0,studyQuestionIndex=0,studyCardIndex=0,studyHintIndex=0;
let studyLessonId=0,studyCsrfToken='',studyStatus=null,studyMode='',studyReturnFocus=null,studyToolIds={};
let studyCountdownTimer=null,studyCountdownSeconds=0,studyModalBodyOverflow='',studyRequestId=0;
let studyReportedItems=new Set();

function initStudyModal(questions,status,cardCount,lessonId,csrfToken,toolIds){
  studyQuestions=questions;studyStatus=status;studyCardCount=cardCount;
  studyLessonId=lessonId;studyCsrfToken=csrfToken;studyToolIds=toolIds||{};
  const modal=document.getElementById('studyModal');
  if(!modal)return;
  document.getElementById('studyClose').addEventListener('click',closeStudyModal);
  document.getElementById('studyPrev').addEventListener('click',studyPrevious);
  document.getElementById('studyNext').addEventListener('click',studyNext);
  document.getElementById('studyRetake').addEventListener('click',startStudyQuiz);
  document.getElementById('studyHintButton').addEventListener('click',showStudyHint);
  modal.addEventListener('click',event=>{if(event.target===modal)closeStudyModal()});
  modal.addEventListener('click',event=>{
    const target=event.target instanceof Element?event.target.closest('[data-study-report]'):null;
    if(!target)return;
    event.stopPropagation();
    reportStudyItem(target);
  });
  modal.addEventListener('keydown',handleStudyKeys);
}

function openStudyMode(mode){
  const modal=document.getElementById('studyModal');
  if(!modal)return;
  studyReturnFocus=document.activeElement;
  const requestId=++studyRequestId;
  studyMode=mode;
  modal.classList.add('open');
  modal.setAttribute('aria-hidden','false');
  studyModalBodyOverflow=document.body.style.overflow;
  document.body.style.overflow='hidden';
  document.getElementById('studyQuizMode').hidden=mode!=='quiz';
  document.getElementById('studyFlashcardMode').hidden=mode!=='flashcard';
  document.getElementById('studyModalFooter').hidden=false;
  document.getElementById('studyModalTitle').textContent=document.getElementById('studyModalSubtitle').dataset.lessonTitle||document.getElementById('studyModalTitle').textContent;
  document.getElementById('studyModalSubtitle').textContent=mode==='quiz'?'Quiz':'Flashcards';
  if(mode==='flashcard'){
    showStudyCard(0);
  }else{
    document.getElementById('studyModalFooter').hidden=true;
    document.getElementById('studyQuizLoading').hidden=false;
    document.getElementById('studyQuizQuestion').hidden=true;
    document.getElementById('studyQuizResults').hidden=true;
    document.getElementById('studyProgressPill').textContent='Checking eligibility';
    document.getElementById('studyProgressBar').style.width='0%';
    fetchQuizStatus(requestId);
  }
  modal.focus();
}
window.openStudyMode=openStudyMode;

function closeStudyModal(){
  const modal=document.getElementById('studyModal');
  if(!modal)return;
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden','true');
  studyRequestId++;
  document.body.style.overflow=studyModalBodyOverflow;
  if(studyCountdownTimer){clearInterval(studyCountdownTimer);studyCountdownTimer=null}
  if(studyReturnFocus&&typeof studyReturnFocus.focus==='function')studyReturnFocus.focus();
}

async function fetchQuizStatus(requestId=++studyRequestId){
  try{
    const response=await fetch(`actions/quiz_status.php?lesson_id=${encodeURIComponent(studyLessonId)}`,{headers:{'Accept':'application/json'}});
    const data=await response.json();
    if(!response.ok||!data.success)throw new Error(data.error||'Could not check quiz eligibility.');
    if(requestId!==studyRequestId||studyMode!=='quiz'||!document.getElementById('studyModal').classList.contains('open'))return;
    studyStatus=data;
    showStudyEligibility();
  }catch(error){
    if(requestId!==studyRequestId||studyMode!=='quiz'||!document.getElementById('studyModal').classList.contains('open'))return;
    document.getElementById('studyQuizLoading').hidden=true;
    document.getElementById('studyQuizResults').hidden=false;
    document.getElementById('studyResultsHeading').textContent='Unable to check retake eligibility';
    document.getElementById('studySaveError').textContent=error.message||'Could not check quiz eligibility. Please try again.';
    document.getElementById('studySaveError').hidden=false;
    document.getElementById('studyRetake').hidden=true;
    document.getElementById('studyProgressPill').textContent='Eligibility unavailable';
    document.getElementById('studyModalFooter').hidden=true;
  }
}

function showStudyEligibility(){
  const latest=studyStatus.latest;
  document.getElementById('studyQuizLoading').hidden=true;
  document.getElementById('studyQuizQuestion').hidden=true;
  document.getElementById('studyQuizResults').hidden=false;
  document.getElementById('studyModalFooter').hidden=true;
  if(!latest){
    document.getElementById('studyResultsHeading').textContent='Ready to begin?';
    document.getElementById('studyScore').textContent='';
    document.getElementById('studyPercentage').textContent='';
    document.getElementById('studyResultMessage').textContent='Answer each question to see your score and retake schedule.';
    document.getElementById('studyCooldown').hidden=true;
    document.getElementById('studyLastAttempt').textContent='';
    document.getElementById('studyHistory').replaceChildren();
    const button=document.getElementById('studyRetake');
    button.textContent='Start Quiz';
    button.hidden=false;
    document.getElementById('studyProgressPill').textContent='Ready';
    document.getElementById('studyProgressBar').style.width='0%';
    return;
  }
  renderStudyResults(latest.score,latest.total,studyStatus);
}

function shuffleStudyAnswerOptions(){
  const previousOrder=studyOptionOrder;
  studyOptionOrder=studyQuestions.map((question,questionIndex)=>{
    const order=question.options.map((_,index)=>index);
    for(let index=order.length-1;index>0;index--){
      const swapIndex=Math.floor(Math.random()*(index+1));
      [order[index],order[swapIndex]]=[order[swapIndex],order[index]];
    }
    const baseline=previousOrder[questionIndex]||question.options.map((_,index)=>index);
    if(order.length>1&&order.every((index,position)=>index===baseline[position])){
      const lastIndex=order.length-1;
      [order[lastIndex-1],order[lastIndex]]=[order[lastIndex],order[lastIndex-1]];
    }
    return order;
  });
}

function startStudyQuiz(){
  if(studyCountdownTimer){clearInterval(studyCountdownTimer);studyCountdownTimer=null}
  studyMode='quiz';
  studyQuestionIndex=0;
  studyAnswers=Array(studyQuestions.length).fill(null);
  shuffleStudyAnswerOptions();
  document.getElementById('studyQuizResults').hidden=true;
  document.getElementById('studyQuizQuestion').hidden=false;
  document.getElementById('studyModalFooter').hidden=false;
  renderStudyQuestion();
  document.getElementById('studyOptions').querySelector('button')?.focus();
}

function renderStudyQuestion(){
  const question=studyQuestions[studyQuestionIndex];
  const total=studyQuestions.length;
  const percent=((studyQuestionIndex+1)/total)*100;
  document.getElementById('studyProgressPill').textContent=`Question ${studyQuestionIndex+1} of ${total}`;
  document.getElementById('studyProgressBar').style.width=`${percent}%`;
  document.getElementById('studyQuestionNumber').textContent=`Question ${studyQuestionIndex+1}`;
  document.getElementById('studyQuestion').textContent=question.question;
  const sourceBadge=document.getElementById('studyQuestionSource');
  sourceBadge.hidden=question.source!=='extended';
  const reportButton=document.querySelector('[data-study-report="quiz"]');
  const reportStatus=document.getElementById('studyQuizReportStatus');
  const reportKey=`quiz:${studyQuestionIndex+1}`;
  reportButton.dataset.itemIndex=String(studyQuestionIndex+1);
  reportButton.disabled=studyReportedItems.has(reportKey);
  reportButton.textContent=studyReportedItems.has(reportKey)?'Reported':'Report wrong';
  reportStatus.textContent='';
  const options=document.getElementById('studyOptions');
  options.replaceChildren();
  const optionOrder=studyOptionOrder[studyQuestionIndex]||question.options.map((_,index)=>index);
  optionOrder.forEach(originalIndex=>{
    const option=question.options[originalIndex];
    const button=document.createElement('button');
    button.type='button';
    button.className='study-option';
    const selected=studyAnswers[studyQuestionIndex];
    if(selected!==null&&originalIndex===question.correct)button.classList.add('is-correct');
    if(selected===originalIndex&&selected!==question.correct)button.classList.add('is-wrong');
    button.disabled=studyAnswers[studyQuestionIndex]!==null;
    button.setAttribute('aria-pressed',selected===originalIndex?'true':'false');
    const text=document.createElement('span');
    text.className='study-option-text';
    text.textContent=option;
    button.append(text);
    button.addEventListener('click',()=>selectStudyAnswer(originalIndex));
    options.appendChild(button);
  });
  const selected=studyAnswers[studyQuestionIndex];
  const feedback=document.getElementById('studyFeedback');
  feedback.replaceChildren();
  feedback.className='study-feedback';
  if(selected!==null){
    const isCorrect=selected===question.correct;
    feedback.classList.add(isCorrect?'is-correct':'is-wrong');
    const message=document.createElement('strong');
    message.textContent=isCorrect?'Correct!':'Not quite.';
    const answer=document.createElement('span');
    answer.textContent=`Correct answer: ${question.options[question.correct]}`;
    feedback.append(message,answer);
    if(question.explanation){
      const explanation=document.createElement('span');
      explanation.textContent=question.explanation;
      feedback.appendChild(explanation);
    }
  }
  updateStudyNavigation();
}

function selectStudyAnswer(answerIndex){
  if(studyAnswers[studyQuestionIndex]!==null)return;
  studyAnswers[studyQuestionIndex]=answerIndex;
  renderStudyQuestion();
}

function updateStudyNavigation(){
  const previous=document.getElementById('studyPrev');
  const next=document.getElementById('studyNext');
  previous.disabled=studyMode==='flashcard'?studyCardIndex===0:studyQuestionIndex===0;
  if(studyMode==='flashcard'){
    const last=studyCardIndex===studyCardCount-1;
    next.textContent=last?'Finish':'Next';
    next.insertAdjacentHTML('beforeend',last?' <i class="fas fa-check" aria-hidden="true"></i>':' <i class="fas fa-arrow-right" aria-hidden="true"></i>');
    next.disabled=false;
  }else{
    const last=studyQuestionIndex===studyQuestions.length-1;
    next.textContent=last?'Finish':'Next';
    next.insertAdjacentHTML('beforeend',last?' <i class="fas fa-check" aria-hidden="true"></i>':' <i class="fas fa-arrow-right" aria-hidden="true"></i>');
    next.disabled=studyAnswers[studyQuestionIndex]===null;
  }
}

function studyPrevious(){
  if(studyMode==='flashcard'){
    if(studyCardIndex>0)showStudyCard(studyCardIndex-1);
    return;
  }
  if(studyQuestionIndex>0){
    studyQuestionIndex--;
    renderStudyQuestion();
  }
}

function studyNext(){
  if(studyMode==='flashcard'){
    if(studyCardIndex===studyCardCount-1){closeStudyModal();return}
    showStudyCard(studyCardIndex+1);
    return;
  }
  if(studyAnswers[studyQuestionIndex]===null)return;
  if(studyQuestionIndex===studyQuestions.length-1){submitStudyQuiz();return}
  studyQuestionIndex++;
  renderStudyQuestion();
}

function showStudyCard(index){
  const cards=document.querySelectorAll('.study-fc-scene');
  if(index<0||index>=cards.length)return;
  cards.forEach((card,cardIndex)=>{
    card.hidden=cardIndex!==index;
    card.setAttribute('aria-pressed','false');
    card.tabIndex=cardIndex===index?0:-1;
    setStudyCardSide(card,false,false);
  });
  studyCardIndex=index;
  resetStudyHints(cards[index]);
  const sourceBadge=document.getElementById('studyFlashcardSource');
  sourceBadge.hidden=cards[index].dataset.source!=='extended';
  const reportButton=document.querySelector('[data-study-report="flashcard"]');
  const reportStatus=document.getElementById('studyFlashcardReportStatus');
  const reportKey=`flashcard:${index+1}`;
  reportButton.dataset.itemIndex=String(index+1);
  reportButton.disabled=studyReportedItems.has(reportKey);
  reportButton.textContent=studyReportedItems.has(reportKey)?'Reported':'Report wrong';
  reportStatus.textContent='';
  document.getElementById('studyProgressPill').textContent=`Card ${index+1} of ${studyCardCount}`;
  document.getElementById('studyProgressBar').style.width=`${((index+1)/studyCardCount)*100}%`;
  updateStudyNavigation();
}

function resetStudyHints(card){
  studyHintIndex=0;
  const hints=[card.dataset.hintOne,card.dataset.hintTwo,card.dataset.hintThree].filter(Boolean);
  const controls=document.getElementById('studyHintControls');
  const button=document.getElementById('studyHintButton');
  const text=document.getElementById('studyHintText');
  controls.hidden=hints.length===0;
  button.hidden=hints.length===0;
  button.disabled=hints.length===0;
  button.textContent='Show hint 1';
  text.textContent='';
  text.hidden=true;
}

function showStudyHint(){
  const card=document.getElementById(`studyFc${studyCardIndex}`);
  const button=document.getElementById('studyHintButton');
  const text=document.getElementById('studyHintText');
  if(!card||button.disabled)return;
  const hints=[card.dataset.hintOne,card.dataset.hintTwo,card.dataset.hintThree].filter(Boolean);
  if(studyHintIndex>=hints.length)return;
  const hint=hints[studyHintIndex];
  studyHintIndex++;
  text.textContent=`Hint ${studyHintIndex}: ${hint}`;
  text.hidden=false;
  button.disabled=studyHintIndex>=hints.length;
  button.textContent=button.disabled?'All hints shown':`Show hint ${studyHintIndex+1}`;
}

async function reportStudyItem(button){
  const type=button.dataset.studyReport;
  const itemIndex=Number(button.dataset.itemIndex);
  if(!['quiz','flashcard'].includes(type)||!Number.isInteger(itemIndex)||itemIndex<1)return;
  const key=`${type}:${itemIndex}`;
  if(studyReportedItems.has(key))return;
  const status=document.getElementById(type==='quiz'?'studyQuizReportStatus':'studyFlashcardReportStatus');
  button.disabled=true;
  if(status)status.textContent='Sending report...';
  try{
    const response=await fetch('actions/report_study_item.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      credentials:'same-origin',
      body:JSON.stringify({lesson_id:studyLessonId,study_tool_id:studyToolIds[type],tool_type:type,item_index:itemIndex,csrf_token:studyCsrfToken})
    });
    const data=await response.json();
    if(!response.ok)throw new Error(data.error||'Could not report this item.');
    studyReportedItems.add(key);
    button.textContent='Reported';
    if(status)status.textContent='Thanks for reporting this item.';
  }catch(error){
    button.disabled=false;
    if(status)status.textContent=error.message||'Could not report this item. Try again.';
  }
}

function flipStudyCard(card=document.getElementById(`studyFc${studyCardIndex}`)){
  if(!card)return;
  const flipped=!card.classList.contains('flipped');
  setStudyCardSide(card,flipped,true);
}

function setStudyCardSide(card,flipped,animate){
  const front=card.querySelector('.fc-front');
  const back=card.querySelector('.fc-back');
  if(!front||!back)return;
  front.hidden=flipped;
  back.hidden=!flipped;
  front.style.display=flipped?'none':'flex';
  back.style.display=flipped?'flex':'none';
  front.setAttribute('aria-hidden',flipped?'true':'false');
  back.setAttribute('aria-hidden',flipped?'false':'true');
  card.classList.toggle('flipped',flipped);
  card.classList.remove('is-flipping');
  card.style.setProperty('--study-flip-start',flipped?'90deg':'-90deg');
  if(animate){
    void card.offsetWidth;
    card.classList.add('is-flipping');
    card.addEventListener('animationend',()=>card.classList.remove('is-flipping'),{once:true});
  }
  card.setAttribute('aria-pressed',flipped?'true':'false');
  const prompt=card.querySelector('.fc-front .fc-text')?.textContent||'';
  const answer=card.querySelector('.fc-back .fc-text')?.textContent||'';
  document.getElementById('studyHintControls').hidden=flipped;
  card.setAttribute('aria-label',flipped?`Flashcard answer: ${answer}. Flip to show the clue`:`Flashcard clue: ${prompt}. Flip to reveal the answer`);
}
window.flipStudyCard=flipStudyCard;

async function submitStudyQuiz(){
  const requestId=studyRequestId;
  const score=studyAnswers.reduce((sum,answer,index)=>sum+(answer===studyQuestions[index].correct?1:0),0);
  const total=studyQuestions.length;
  const percent=Math.round((score/total)*100);
  document.getElementById('studyQuizQuestion').hidden=true;
  document.getElementById('studyQuizResults').hidden=false;
  document.getElementById('studyModalFooter').hidden=true;
  document.getElementById('studyProgressPill').textContent='Results';
  document.getElementById('studyProgressBar').style.width='100%';
  document.getElementById('studyResultsHeading').textContent='Quiz complete';
  document.getElementById('studyScore').textContent=`${score} / ${total}`;
  document.getElementById('studyPercentage').textContent=`${percent}%`;
  document.getElementById('studyResultMessage').textContent='Your score determines when your next retake becomes available.';
  document.getElementById('studySaveError').hidden=true;
  document.getElementById('studyCooldown').hidden=true;
  document.getElementById('studyRetake').hidden=true;
  document.getElementById('studyLastAttempt').textContent='Saving your attempt…';
  document.getElementById('studyHistory').replaceChildren();
  try{
    const response=await fetch('actions/save_quiz.php',{
      method:'POST',
      headers:{'Content-Type':'application/json','Accept':'application/json'},
      body:JSON.stringify({lesson_id:studyLessonId,study_tool_id:studyToolIds.quiz,answers:studyAnswers,csrf_token:studyCsrfToken})
    });
    const data=await response.json();
    if(requestId!==studyRequestId||studyMode!=='quiz'||!document.getElementById('studyModal').classList.contains('open'))return;
    if(!response.ok||!data.success){
      if(response.status===429&&data.next_retake_at){
        await fetchQuizStatus();
        return;
      }
      throw new Error(data.error||'Could not save quiz result.');
    }
    studyStatus=data;
    renderStudyResults(score,total,data);
  }catch(error){
    if(requestId!==studyRequestId||studyMode!=='quiz'||!document.getElementById('studyModal').classList.contains('open'))return;
    document.getElementById('studyLastAttempt').textContent='';
    document.getElementById('studySaveError').textContent=error.message||'Could not save quiz result. Please try again.';
    document.getElementById('studySaveError').hidden=false;
  }
}

function renderStudyResults(score,total,status){
  const percent=Math.round((score/total)*100);
  const latest=status.latest;
  document.getElementById('studyQuizLoading').hidden=true;
  document.getElementById('studyQuizQuestion').hidden=true;
  document.getElementById('studyQuizResults').hidden=false;
  document.getElementById('studyModalFooter').hidden=true;
  document.getElementById('studyResultsHeading').textContent='Quiz results';
  document.getElementById('studyScore').textContent=`${score} / ${total}`;
  document.getElementById('studyPercentage').textContent=`${percent}%`;
  document.getElementById('studyResultMessage').textContent='Your score determines when your next retake becomes available.';
  document.getElementById('studySaveError').hidden=true;
  const cooldown=document.getElementById('studyCooldown');
  const retake=document.getElementById('studyRetake');
  retake.hidden=true;
  if(latest){
    document.getElementById('studyLastAttempt').textContent=`Last attempt: ${latest.completed_label}, Score: ${latest.score}/${latest.total}`;
    document.getElementById('studyCooldownRule').textContent=latest.rule_message;
    document.getElementById('studyCooldownDate').textContent=`Retake available on ${latest.next_retake_label}`;
    if(latest.remaining_seconds>0){
      cooldown.hidden=false;
      retake.textContent=`Retake available on ${latest.next_retake_label}`;
      retake.disabled=true;
      retake.hidden=false;
      beginStudyCountdown(latest.remaining_seconds);
    }else{
      if(studyCountdownTimer){clearInterval(studyCountdownTimer);studyCountdownTimer=null}
      cooldown.hidden=true;
      retake.textContent='Retake Quiz';
      retake.disabled=false;
      retake.hidden=false;
    }
  }else{
    document.getElementById('studyLastAttempt').textContent='';
    cooldown.hidden=true;
    retake.textContent='Start Quiz';
    retake.disabled=false;
    retake.hidden=false;
  }
  renderStudyHistory(status.attempts||[]);
  document.getElementById('studyProgressPill').textContent='Results';
  document.getElementById('studyProgressBar').style.width='100%';
}

function renderStudyHistory(attempts){
  const history=document.getElementById('studyHistory');
  history.replaceChildren();
  if(!attempts.length)return;
  const heading=document.createElement('h4');
  heading.textContent='Recent attempts';
  history.appendChild(heading);
  attempts.forEach(attempt=>{
    const row=document.createElement('div');
    row.className='study-history-row';
    const date=document.createElement('span');
    date.textContent=attempt.completed_label;
    const score=document.createElement('strong');
    score.textContent=`${attempt.score}/${attempt.total} (${Math.round(attempt.percentage)}%)`;
    const rule=document.createElement('small');
    rule.textContent=`${attempt.days}-day cooldown`;
    row.append(date,score,rule);
    history.appendChild(row);
  });
}

function beginStudyCountdown(seconds){
  if(studyCountdownTimer)clearInterval(studyCountdownTimer);
  studyCountdownSeconds=Math.max(0,seconds);
  const output=document.getElementById('studyCountdown');
  const tick=()=>{
    const days=Math.floor(studyCountdownSeconds/86400);
    const hours=Math.floor((studyCountdownSeconds%86400)/3600);
    const minutes=Math.floor((studyCountdownSeconds%3600)/60);
    output.textContent=studyCountdownSeconds>0?`Available in ${days}d ${hours}h ${minutes}m`:'Checking availability…';
    if(studyCountdownSeconds===0){
      clearInterval(studyCountdownTimer);
      studyCountdownTimer=null;
      fetchQuizStatus();
    }
  };
  tick();
  studyCountdownTimer=setInterval(()=>{
    studyCountdownSeconds=Math.max(0,studyCountdownSeconds-60);
    tick();
  },60000);
}

function handleStudyKeys(event){
  const modal=document.getElementById('studyModal');
  if(!modal.classList.contains('open'))return;
  if(event.key==='Escape'){event.preventDefault();closeStudyModal();return}
  if(event.key==='Tab'){
    const focusable=[...modal.querySelectorAll('button:not([disabled]):not([hidden]),[tabindex="0"]:not([hidden])')].filter(element=>element.offsetParent!==null);
    if(!focusable.length){event.preventDefault();modal.focus();return}
    const first=focusable[0],last=focusable[focusable.length-1];
    if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus()}
    else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus()}
    return;
  }
  if(studyMode==='flashcard'){
    if(event.key==='ArrowRight'){event.preventDefault();studyNext()}
    else if(event.key==='ArrowLeft'){event.preventDefault();studyPrevious()}
    else if((event.key===' '||event.key==='Enter')&&event.target.closest('.study-fc-scene')){event.preventDefault();flipStudyCard()}
    return;
  }
  if(event.target.matches('input,textarea,select'))return;
  if(document.getElementById('studyQuizQuestion').hidden)return;
  if(/^[1-4]$/.test(event.key)||/^[a-d]$/i.test(event.key)){
    event.preventDefault();
    const index=/^[1-4]$/.test(event.key)?Number(event.key)-1:event.key.toUpperCase().charCodeAt(0)-65;
    const option=document.getElementById('studyOptions').children[index];
    if(option&&!option.disabled)option.click();
  }else if(event.key==='Enter'&&!event.target.matches('button')){
    event.preventDefault();
    if(!document.getElementById('studyNext').disabled)studyNext();
  }
}

function initSidebarToggle(){
  const sidebar=document.getElementById('sidebar');
  const toggle=document.getElementById('sidebarToggle');
  const backButton=document.getElementById('sidebarBackButton');
  const overlay=document.getElementById('sidebarOverlay');
  if(!sidebar)return;
  const isMobile=()=>window.matchMedia('(max-width: 900px)').matches;
  const setOpen=open=>{
    sidebar.classList.toggle('is-open',open);
    if(overlay)overlay.classList.toggle('is-visible',open&&isMobile());
    document.body.classList.toggle('sidebar-open',open&&isMobile());
    if(toggle){
      toggle.setAttribute('aria-expanded',open?'true':'false');
      toggle.setAttribute('aria-label',open?'Close navigation menu':'Open navigation menu');
    }
  };
  if(toggle)toggle.addEventListener('click',()=>setOpen(!sidebar.classList.contains('is-open')));
  if(backButton)backButton.addEventListener('click',()=>{
    setOpen(false);
    if(toggle)toggle.focus();
  });
  if(overlay)overlay.addEventListener('click',()=>setOpen(false));
  sidebar.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{
    if(isMobile()&&!link.hasAttribute('data-logout-confirm'))setOpen(false);
  }));
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'&&sidebar.classList.contains('is-open')){
      setOpen(false);
      if(toggle)toggle.focus();
    }
  });
  window.addEventListener('resize',()=>{if(!isMobile())setOpen(false)});
}

function initLogoutConfirmation(){
  const links=document.querySelectorAll('[data-logout-confirm]');
  if(!links.length)return;

  const dialog=document.createElement('dialog');
  dialog.className='logout-confirm-dialog';
  dialog.setAttribute('aria-labelledby','logoutConfirmTitle');
  dialog.setAttribute('aria-describedby','logoutConfirmMessage');
  dialog.innerHTML=`
    <div class="subject-delete-dialog-content">
      <div class="subject-delete-dialog-icon" aria-hidden="true"><i class="fas fa-sign-out-alt"></i></div>
      <div class="subject-delete-dialog-copy">
        <h2 id="logoutConfirmTitle">Log out?</h2>
        <p id="logoutConfirmMessage">Are you sure you want to log out of StudiMate?</p>
      </div>
      <div class="subject-delete-dialog-actions">
        <button type="button" class="btn btn-outline btn-pill" data-logout-cancel>Cancel</button>
        <button type="button" class="btn btn-danger btn-pill" data-logout-confirm><i class="fas fa-sign-out-alt" aria-hidden="true"></i> Log out</button>
      </div>
    </div>`;
  document.body.appendChild(dialog);

  const cancelButton=dialog.querySelector('[data-logout-cancel]');
  const confirmButton=dialog.querySelector('[data-logout-confirm]');
  let pendingHref='';
  let returnFocus=null;

  links.forEach(link=>link.addEventListener('click',event=>{
    if(event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey)return;
    event.preventDefault();
    pendingHref=link.href;
    returnFocus=link;
    dialog.showModal();
    cancelButton.focus();
  }));
  cancelButton.addEventListener('click',()=>dialog.close('cancel'));
  dialog.addEventListener('click',event=>{
    if(event.target===dialog)dialog.close('cancel');
  });
  dialog.addEventListener('close',()=>{
    if(dialog.returnValue==='cancel'&&returnFocus&&returnFocus.isConnected)returnFocus.focus();
    returnFocus=null;
  });
  confirmButton.addEventListener('click',()=>{
    if(pendingHref)window.location.assign(pendingHref);
  });
}

function initSubjectActionMenus(){
  document.addEventListener('click',event=>{
    document.querySelectorAll('.subject-card-menu[open]').forEach(menu=>{
      if(!menu.contains(event.target))menu.open=false;
    });
  });
  document.addEventListener('keydown',event=>{
    if(event.key!=='Escape')return;
    const menu=document.querySelector('.subject-card-menu[open]');
    if(menu){
      menu.open=false;
      menu.querySelector('summary').focus();
    }
  });
}

function initSubjectDeleteConfirmation(){
  const forms=document.querySelectorAll('.subject-delete-form[data-confirm-message]');
  if(!forms.length)return;

  const dialog=document.createElement('dialog');
  dialog.className='subject-delete-dialog';
  dialog.setAttribute('role','alertdialog');
  dialog.setAttribute('aria-labelledby','subjectDeleteDialogTitle');
  dialog.setAttribute('aria-describedby','subjectDeleteDialogMessage');
  dialog.innerHTML=`
    <div class="subject-delete-dialog-content">
      <div class="subject-delete-dialog-icon" aria-hidden="true"><i class="fas fa-exclamation-triangle"></i></div>
      <div class="subject-delete-dialog-copy">
        <h2 id="subjectDeleteDialogTitle">Delete subject?</h2>
        <p id="subjectDeleteDialogMessage"></p>
      </div>
      <div class="subject-delete-dialog-actions">
        <button type="button" class="btn btn-outline btn-pill" data-delete-cancel>Cancel</button>
        <button type="button" class="btn btn-danger btn-pill" data-delete-confirm><i class="fas fa-trash" aria-hidden="true"></i> Delete subject</button>
      </div>
    </div>`;
  document.body.appendChild(dialog);

  const message=dialog.querySelector('#subjectDeleteDialogMessage');
  const cancelButton=dialog.querySelector('[data-delete-cancel]');
  const confirmButton=dialog.querySelector('[data-delete-confirm]');
  let pendingForm=null;
  let returnFocus=null;

  forms.forEach(form=>form.addEventListener('submit',event=>{
    if(form.dataset.confirmed==='true')return;
    event.preventDefault();
    pendingForm=form;
    returnFocus=form.closest('.subject-card-menu')?.querySelector('summary')||event.submitter||form;
    message.textContent=form.dataset.confirmMessage;
    dialog.showModal();
    confirmButton.focus();
  }));
  cancelButton.addEventListener('click',()=>dialog.close('cancel'));
  dialog.addEventListener('click',event=>{
    if(event.target===dialog)dialog.close('cancel');
  });
  dialog.addEventListener('close',()=>{
    if(dialog.returnValue!=='confirm'&&returnFocus&&returnFocus.isConnected)returnFocus.focus();
    returnFocus=null;
  });
  confirmButton.addEventListener('click',()=>{
    if(!pendingForm)return;
    const form=pendingForm;
    pendingForm=null;
    dialog.close('confirm');
    HTMLFormElement.prototype.submit.call(form);
  });
}

function initProfileSetupDialog(){
  const dialog=document.getElementById('profileSetupDialog');
  const trigger=document.querySelector('[data-profile-setup-open]');
  if(!dialog||!trigger)return;
  const closeButton=dialog.querySelector('[data-profile-setup-close]');
  trigger.addEventListener('click',()=>dialog.showModal());
  if(closeButton)closeButton.addEventListener('click',()=>dialog.close());
  if(dialog.dataset.openOnLoad==='true')dialog.showModal();
}

function initAutocompleteFields(){
  document.querySelectorAll('[data-autocomplete]').forEach(field=>{
    const input=field.querySelector('[data-autocomplete-input]');
    const list=field.querySelector('[role="listbox"]');
    const toggle=field.querySelector('[data-autocomplete-toggle]');
    const empty=field.querySelector('[data-autocomplete-empty]');
    if(!input||!list||!toggle)return;
    const options=Array.from(field.querySelectorAll('[data-autocomplete-option]'));
    const groups=Array.from(field.querySelectorAll('[data-autocomplete-group]'));
    let activeIndex=-1;
    let suppressFocusOpen=false;

    options.forEach((option,index)=>{
      if(!option.id)option.id=`${list.id}-option-${index}`;
    });

    const visibleOptions=()=>options.filter(option=>!option.hidden);
    const setActive=index=>{
      const visible=visibleOptions();
      activeIndex=index<0||!visible.length?-1:Math.min(index,visible.length-1);
      options.forEach(option=>{
        const selected=option===visible[activeIndex];
        option.classList.toggle('is-active',selected);
      });
      if(activeIndex<0)input.removeAttribute('aria-activedescendant');
      else{
        const active=visible[activeIndex];
        input.setAttribute('aria-activedescendant',active.id);
        active.scrollIntoView({block:'nearest'});
      }
    };
    const setOpen=open=>{
      field.classList.toggle('is-open',open);
      list.hidden=!open;
      input.setAttribute('aria-expanded',open?'true':'false');
      toggle.setAttribute('aria-expanded',open?'true':'false');
      if(!open)setActive(-1);
    };
    const filterOptions=showAll=>{
      const query=showAll?'':input.value.trim().toLocaleLowerCase();
      options.forEach(option=>{
        option.hidden=query!==''&&!option.textContent.trim().toLocaleLowerCase().includes(query);
      });
      groups.forEach(group=>{
        group.hidden=!Array.from(group.querySelectorAll('[data-autocomplete-option]')).some(option=>!option.hidden);
      });
      const hasMatches=visibleOptions().length>0;
      if(empty)empty.hidden=hasMatches;
      setOpen(true);
      setActive(-1);
    };
    const chooseOption=option=>{
      if(field.dataset.autocompleteNavigate==='true'){
        const url=new URL(field.dataset.autocompleteUrl,window.location.href);
        url.searchParams.set('lesson_id',option.dataset.value);
        url.searchParams.set('tab',field.dataset.autocompleteTab);
        window.location.assign(url);
        return;
      }
      input.value=option.textContent.trim();
      options.forEach(candidate=>candidate.setAttribute('aria-selected',candidate===option?'true':'false'));
      setOpen(false);
      input.dispatchEvent(new Event('change',{bubbles:true}));
      suppressFocusOpen=true;
      input.focus();
      suppressFocusOpen=false;
    };

    input.addEventListener('focus',()=>{if(!suppressFocusOpen)filterOptions(true)});
    input.addEventListener('input',()=>filterOptions(false));
    input.addEventListener('keydown',event=>{
      if(event.key==='ArrowDown'||event.key==='ArrowUp'){
        event.preventDefault();
        if(list.hidden)filterOptions(true);
        const direction=event.key==='ArrowDown'?1:-1;
        const visible=visibleOptions();
        setActive(activeIndex<0?(direction>0?0:visible.length-1):activeIndex+direction);
      }else if(event.key==='Enter'&&!list.hidden&&activeIndex>=0){
        event.preventDefault();
        const visible=visibleOptions();
        if(visible[activeIndex])chooseOption(visible[activeIndex]);
      }else if(event.key==='Escape'&&!list.hidden){
        event.preventDefault();
        setOpen(false);
      }
    });
    toggle.addEventListener('click',()=>{
      if(list.hidden)filterOptions(true);
      else setOpen(false);
      suppressFocusOpen=true;
      input.focus();
      suppressFocusOpen=false;
    });
    options.forEach(option=>{
      option.addEventListener('pointerdown',event=>event.preventDefault());
      option.addEventListener('click',()=>chooseOption(option));
    });
    input.addEventListener('blur',()=>{
      window.setTimeout(()=>{
        if(!field.contains(document.activeElement))setOpen(false);
      },120);
    });
    document.addEventListener('click',event=>{
      if(!field.contains(event.target))setOpen(false);
    });
  });
}

function initStyledSelects(){
  document.querySelectorAll('.analytics-chart-mode,.subjects-sort').forEach(select=>{
    if(select.dataset.styledSelectInitialized==='true')return;
    const accessibleName=select.getAttribute('aria-label')||select.id||'Choose an option';
    const field=document.createElement('span');
    field.className='styled-select-field';
    if(select.classList.contains('analytics-progress-lesson-select')){
      field.classList.add('analytics-progress-lesson-field');
    }

    const trigger=document.createElement('button');
    trigger.type='button';
    trigger.className='styled-select-trigger '+select.className;
    trigger.setAttribute('role','combobox');
    trigger.setAttribute('aria-label',accessibleName);
    trigger.setAttribute('aria-haspopup','listbox');
    trigger.setAttribute('aria-expanded','false');
    trigger.disabled=select.disabled;

    const selectedValue=document.createElement('span');
    selectedValue.className='styled-select-value';
    const chevron=document.createElement('i');
    chevron.className='fas fa-chevron-down styled-select-chevron';
    chevron.setAttribute('aria-hidden','true');
    trigger.append(selectedValue,chevron);

    const list=document.createElement('div');
    list.id=(select.id||'styledSelect')+'Options';
    list.className='autocomplete-options styled-select-options';
    list.setAttribute('role','listbox');
    list.setAttribute('aria-label',accessibleName);
    list.hidden=true;
    trigger.setAttribute('aria-controls',list.id);

    const options=Array.from(select.options).map((nativeOption,index)=>{
      const option=document.createElement('button');
      option.type='button';
      option.id=list.id+'-'+index;
      option.className='autocomplete-option styled-select-option';
      option.setAttribute('role','option');
      option.setAttribute('aria-selected',nativeOption.selected?'true':'false');
      option.textContent=nativeOption.label||nativeOption.textContent.trim();
      option.disabled=nativeOption.disabled;
      option.tabIndex=-1;
      list.appendChild(option);
      return option;
    });

    let activePosition=-1;
    const enabledIndexes=()=>options.reduce((indexes,option,index)=>{
      if(!option.disabled)indexes.push(index);
      return indexes;
    },[]);
    const setActive=position=>{
      const enabled=enabledIndexes();
      if(!enabled.length){
        activePosition=-1;
        trigger.removeAttribute('aria-activedescendant');
        return;
      }
      activePosition=(position%enabled.length+enabled.length)%enabled.length;
      const activeIndex=enabled[activePosition];
      options.forEach((option,index)=>option.classList.toggle('is-active',index===activeIndex));
      trigger.setAttribute('aria-activedescendant',options[activeIndex].id);
      options[activeIndex].scrollIntoView({block:'nearest'});
    };
    const syncSelected=()=>{
      const selected=select.options[select.selectedIndex];
      selectedValue.textContent=selected?selected.label||selected.textContent.trim():'Select an option';
      options.forEach((option,index)=>{
        option.setAttribute('aria-selected',index===select.selectedIndex?'true':'false');
      });
    };
    const setOpen=open=>{
      field.classList.toggle('is-open',open);
      list.hidden=!open;
      trigger.setAttribute('aria-expanded',open?'true':'false');
      if(open){
        const enabled=enabledIndexes();
        const selectedPosition=enabled.indexOf(select.selectedIndex);
        setActive(selectedPosition>=0?selectedPosition:0);
      }else{
        activePosition=-1;
        trigger.removeAttribute('aria-activedescendant');
        options.forEach(option=>option.classList.remove('is-active'));
      }
    };
    const choose=index=>{
      if(!select.options[index]||select.options[index].disabled)return;
      select.selectedIndex=index;
      syncSelected();
      setOpen(false);
      trigger.focus();
      select.dispatchEvent(new Event('change',{bubbles:true}));
    };
    const moveActive=direction=>{
      const enabled=enabledIndexes();
      if(!enabled.length)return;
      const position=activePosition<0?(direction>0?0:enabled.length-1):activePosition+direction;
      setActive(position);
    };

    syncSelected();
    trigger.addEventListener('click',()=>setOpen(list.hidden));
    trigger.addEventListener('keydown',event=>{
      if(event.key==='ArrowDown'||event.key==='ArrowUp'){
        event.preventDefault();
        const direction=event.key==='ArrowDown'?1:-1;
        if(list.hidden)setOpen(true);
        moveActive(direction);
      }else if(event.key==='Home'&&!list.hidden){
        event.preventDefault();
        setActive(0);
      }else if(event.key==='End'&&!list.hidden){
        event.preventDefault();
        setActive(enabledIndexes().length-1);
      }else if((event.key==='Enter'||event.key===' ')&&list.hidden){
        event.preventDefault();
        setOpen(true);
      }else if((event.key==='Enter'||event.key===' ')&&!list.hidden&&activePosition>=0){
        event.preventDefault();
        choose(enabledIndexes()[activePosition]);
      }else if(event.key==='Escape'&&!list.hidden){
        event.preventDefault();
        setOpen(false);
      }
    });
    options.forEach((option,index)=>{
      option.addEventListener('pointerdown',event=>event.preventDefault());
      option.addEventListener('click',()=>choose(index));
    });
    select.addEventListener('change',syncSelected);
    trigger.addEventListener('blur',()=>{
      window.setTimeout(()=>{
        if(!field.contains(document.activeElement))setOpen(false);
      },0);
    });
    document.addEventListener('click',event=>{
      if(!field.contains(event.target))setOpen(false);
    });

    select.hidden=true;
    select.tabIndex=-1;
    select.setAttribute('aria-hidden','true');
    select.classList.add('styled-select-native');
    select.dataset.styledSelectInitialized='true';
    field.append(trigger,list);
    select.insertAdjacentElement('afterend',field);
  });
}

function initProfileTutorialDialog(){
  const dialog=document.getElementById('profileTutorialDialog');
  const trigger=document.querySelector('[data-profile-tutorial-open]');
  if(!dialog||!trigger)return;
  const closeButton=dialog.querySelector('[data-profile-tutorial-close]');
  trigger.addEventListener('click',()=>dialog.showModal());
  if(closeButton)closeButton.addEventListener('click',()=>dialog.close());
  dialog.addEventListener('click',event=>{
    if(event.target===dialog)dialog.close();
  });
}

async function feedbackApiPost(endpoint,payload){
  const response=await fetch(endpoint,{
    method:'POST',
    credentials:'same-origin',
    headers:{'Content-Type':'application/json','Accept':'application/json'},
    body:JSON.stringify(payload)
  });
  let result;
  try{
    result=await response.json();
  }catch(error){
    throw new Error('The server response could not be read. Please try again.');
  }
  if(!response.ok||!result.success){
    const error=new Error(result.message||'The request could not be completed.');
    error.payload=result;
    throw error;
  }
  return result;
}

function initFeedbackPage(){
  {
    const form=document.querySelector('[data-feedback-form]');
    if(form){
      const endpoint=form.dataset.api||'actions/feedback_api.php';
      const csrfToken=form.dataset.csrf||'';
      const dialog=document.getElementById('feedbackFormDialog');
      const trigger=document.querySelector('[data-feedback-open]');
      trigger.addEventListener('click',()=>{
        dialog.showModal();
        form.elements.namedItem('subject').focus();
      });
      dialog.querySelectorAll('[data-feedback-close]').forEach(button=>button.addEventListener('click',()=>dialog.close()));
      dialog.addEventListener('click',event=>{if(event.target===dialog)dialog.close()});
      const setFieldError=(name,message)=>{
        const input=form.elements.namedItem(name);
        const error=form.querySelector('[data-feedback-error="'+name+'"]');
        if(input instanceof RadioNodeList&&input.length)input[0].setAttribute('aria-invalid',message?'true':'false');
        else if(input instanceof HTMLElement)input.setAttribute('aria-invalid',message?'true':'false');
        if(error){
          error.textContent=message||'';
          error.hidden=!message;
        }
      };
      const clearFormErrors=()=>{
        form.querySelectorAll('[data-feedback-error]').forEach(error=>{error.textContent='';error.hidden=true});
        form.querySelectorAll('[aria-invalid="true"]').forEach(input=>input.setAttribute('aria-invalid','false'));
        const generalError=form.querySelector('[data-feedback-form-error]');
        if(generalError){generalError.textContent='';generalError.hidden=true}
      };
      const categoryInput=form.elements.namedItem('category');
      const categoryHelp=form.querySelector('[data-feedback-category-help]');
      const updateCategoryHelp=()=>{categoryHelp.hidden=categoryInput.value!=='content_issue'};
      categoryInput.addEventListener('change',updateCategoryHelp);
      updateCategoryHelp();
      const updateRating=()=>{
        const selected=form.querySelector('input[name="rating"]:checked');
        const selectedValue=selected?Number(selected.value):0;
        form.querySelectorAll('.feedback-rating-picker input').forEach(input=>{
          input.parentElement.classList.toggle('is-selected',selectedValue>0&&Number(input.value)<=selectedValue);
        });
      };
      form.querySelectorAll('.feedback-rating-picker input').forEach(input=>input.addEventListener('change',updateRating));
      form.querySelectorAll('input,select,textarea').forEach(input=>{
        input.addEventListener('input',()=>setFieldError(input.name,''));
        input.addEventListener('change',()=>setFieldError(input.name,''));
      });
      form.addEventListener('submit',async event=>{
        event.preventDefault();
        clearFormErrors();
        const values=Object.fromEntries(new FormData(form).entries());
        values.action='submit';
        values.csrf_token=csrfToken;
        values.subject=String(values.subject||'').trim();
        values.message=String(values.message||'').trim();
        values.rating=values.rating||null;
        const errors={};
        if(!values.subject)errors.subject='Enter a subject.';
        else if(values.subject.length>150)errors.subject='Subject must be 150 characters or fewer.';
        if(!values.category)errors.category='Choose a category.';
        if(!values.message)errors.message='Enter your feedback message.';
        else if(values.message.length>5000)errors.message='Message must be 5,000 characters or fewer.';
        if(Object.keys(errors).length){
          Object.keys(errors).forEach(name=>setFieldError(name,errors[name]));
          form.querySelector('[aria-invalid="true"]')?.focus();
          return;
        }
        const submitButton=form.querySelector('[data-feedback-submit]');
        submitButton.disabled=true;
        try{
          const result=await feedbackApiPost(endpoint,values);
          dialog.close();
          form.reset();
          updateCategoryHelp();
          updateRating();
          showToast(result.message,'success');
        }catch(error){
          if(error.payload&&error.payload.errors){
            Object.keys(error.payload.errors).forEach(name=>setFieldError(name,error.payload.errors[name]));
            form.querySelector('[aria-invalid="true"]')?.focus();
          }else{
            const resultMessage=form.querySelector('[data-feedback-form-error]');
            resultMessage.textContent=error.message||'Feedback could not be sent.';
            resultMessage.hidden=false;
          }
        }finally{
          submitButton.disabled=false;
        }
      });
      return;
    }
  }
  const root=document.querySelector('[data-feedback-page]');
  if(!root)return;
  const endpoint=root.dataset.api||'actions/feedback_api.php';
  const csrfToken=root.dataset.csrf||'';
  const list=root.querySelector('[data-feedback-list]');
  const loadError=root.querySelector('[data-feedback-load-error]');
  const loadErrorMessage=root.querySelector('[data-feedback-load-error-message]');
  const formDialog=document.getElementById('feedbackFormDialog');
  const detailsDialog=document.getElementById('feedbackDetailsDialog');
  const form=root.querySelector('[data-feedback-form]');
  const categoryLabels={bug:'Bug',suggestion:'Suggestion',complaint:'Complaint',content_issue:'Content issue',other:'Other'};
  const statusLabels={new:'New',read:'Read',resolved:'Resolved'};
  let feedbackItems=[];
  let activeFilter='all';

  const formatDate=value=>{
    const date=new Date(String(value||'').replace(' ','T'));
    return Number.isNaN(date.getTime())?String(value||''):new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'numeric'}).format(date);
  };
  const setText=(selector,value)=>{
    const element=detailsDialog.querySelector(selector);
    if(element)element.textContent=value;
  };
  const setFieldError=(name,message)=>{
    const input=form.elements.namedItem(name);
    const error=form.querySelector('[data-feedback-error="'+name+'"]');
    if(input instanceof RadioNodeList&&input.length)input[0].setAttribute('aria-invalid',message?'true':'false');
    else if(input instanceof HTMLElement)input.setAttribute('aria-invalid',message?'true':'false');
    if(error){
      error.textContent=message||'';
      error.hidden=!message;
    }
  };
  const clearFormErrors=()=>{
    form.querySelectorAll('[data-feedback-error]').forEach(error=>{error.textContent='';error.hidden=true});
    form.querySelectorAll('[aria-invalid="true"]').forEach(input=>input.setAttribute('aria-invalid','false'));
    const generalError=form.querySelector('[data-feedback-form-error]');
    if(generalError){generalError.textContent='';generalError.hidden=true}
  };
  const openDetails=item=>{
    setText('[data-feedback-detail-subject]',item.subject||'');
    setText('[data-feedback-detail-date]',formatDate(item.created_at));
    setText('#feedbackDetailsMessage',item.message||'');
    const category=detailsDialog.querySelector('[data-feedback-detail-category]');
    if(category){
      const key=categoryLabels[item.category]?item.category:'other';
      category.className='feedback-category-badge feedback-category-'+key;
      category.textContent=categoryLabels[key];
    }
    const status=detailsDialog.querySelector('[data-feedback-detail-status]');
    if(status){
      const key=statusLabels[item.status]?item.status:'new';
      status.className='feedback-status feedback-status-'+key;
      status.textContent=statusLabels[key];
    }
    const rating=detailsDialog.querySelector('[data-feedback-detail-rating]');
    if(rating){
      rating.className='feedback-rating';
      rating.textContent=item.rating?String(item.rating)+' / 5':'No rating';
      rating.hidden=!item.rating;
    }
    const related=detailsDialog.querySelector('[data-feedback-detail-related]');
    if(related){
      related.textContent=item.related_subject?'Related subject: '+item.related_subject:'';
      related.hidden=!item.related_subject;
    }
    detailsDialog.showModal();
  };
  const renderFeedback=()=>{
    const visible=feedbackItems.filter(item=>activeFilter==='all'||item.status===activeFilter);
    const count=root.querySelector('[data-feedback-count]');
    const activeLabel=root.querySelector('[data-feedback-active-filter]');
    if(count)count.textContent=String(visible.length);
    if(activeLabel)activeLabel.textContent=activeFilter==='all'?'All feedback':(statusLabels[activeFilter]||'All feedback');
    root.querySelectorAll('[data-feedback-filter]').forEach(button=>{
      button.setAttribute('aria-pressed',button.dataset.feedbackFilter===activeFilter?'true':'false');
    });
    list.replaceChildren();
    if(!visible.length){
      const empty=document.createElement('p');
      empty.className='feedback-empty';
      empty.textContent=feedbackItems.length?'No feedback in this status yet.':'You have not sent any feedback yet.';
      list.appendChild(empty);
      return;
    }
    visible.forEach(item=>{
      const category=categoryLabels[item.category]?item.category:'other';
      const status=statusLabels[item.status]?item.status:'new';
      const card=document.createElement('article');
      card.className='feedback-item feedback-category-'+category;
      const copy=document.createElement('div');
      copy.className='feedback-item-copy';
      const title=document.createElement('h4');
      title.textContent=item.subject||'Feedback';
      const meta=document.createElement('div');
      meta.className='feedback-item-meta';
      const categoryBadge=document.createElement('span');
      categoryBadge.className='feedback-category-badge feedback-category-'+category;
      categoryBadge.textContent=categoryLabels[category];
      const date=document.createElement('time');
      date.dateTime=String(item.created_at||'');
      date.textContent=formatDate(item.created_at);
      meta.append(categoryBadge,date);
      copy.append(title,meta);
      const trailing=document.createElement('div');
      trailing.className='feedback-item-trailing';
      if(item.rating){
        const rating=document.createElement('span');
        rating.className='feedback-rating';
        rating.setAttribute('aria-label',String(item.rating)+' out of 5 stars');
        const star=document.createElement('i');
        star.className='fas fa-star';
        star.setAttribute('aria-hidden','true');
        rating.append(star,document.createTextNode(' '+item.rating+'/5'));
        trailing.appendChild(rating);
      }
      const statusBadge=document.createElement('span');
      statusBadge.className='feedback-status feedback-status-'+status;
      statusBadge.textContent=statusLabels[status];
      const detailsButton=document.createElement('button');
      detailsButton.type='button';
      detailsButton.className='feedback-stat-arrow feedback-item-arrow';
      detailsButton.setAttribute('aria-label','View feedback details: '+(item.subject||'Feedback'));
      detailsButton.innerHTML='<i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>';
      detailsButton.addEventListener('click',()=>openDetails(item));
      trailing.append(statusBadge,detailsButton);
      card.append(copy,trailing);
      list.appendChild(card);
    });
  };
  const loadFeedback=async()=>{
    list.setAttribute('aria-busy','true');
    if(loadError)loadError.hidden=true;
    let response;
    try{
      response=await fetch(endpoint+'?scope=own',{credentials:'same-origin',headers:{'Accept':'application/json'}});
    }catch(error){
      if(loadErrorMessage)loadErrorMessage.textContent='Could not connect to the server. Check your connection and try again.';
      if(loadError)loadError.hidden=false;
      list.setAttribute('aria-busy','false');
      throw error;
    }
    let result;
    try{
      result=await response.json();
    }catch(error){
      if(loadErrorMessage)loadErrorMessage.textContent='The feedback response could not be read. Please try again.';
      if(loadError)loadError.hidden=false;
      list.setAttribute('aria-busy','false');
      throw error;
    }
    if(!response.ok||!result.success){
      if(loadErrorMessage)loadErrorMessage.textContent=result.message||'Feedback could not be loaded.';
      if(loadError)loadError.hidden=false;
      list.setAttribute('aria-busy','false');
      throw new Error(result.message||'Feedback could not be loaded.');
    }
    feedbackItems=Array.isArray(result.items)?result.items:[];
    const stats=result.stats||{};
    root.querySelectorAll('[data-feedback-stat]').forEach(stat=>{
      stat.textContent=String(Number(stats[stat.dataset.feedbackStat]||0));
    });
    renderFeedback();
    list.setAttribute('aria-busy','false');
  };

  root.querySelectorAll('[data-feedback-filter]').forEach(button=>{
    button.addEventListener('click',()=>{
      activeFilter=button.dataset.feedbackFilter||'all';
      renderFeedback();
    });
  });
  root.querySelector('[data-feedback-retry]')?.addEventListener('click',()=>loadFeedback().catch(()=>{}));
  root.querySelector('[data-feedback-open]')?.addEventListener('click',()=>{
    formDialog.showModal();
    form.elements.namedItem('subject').focus();
  });
  formDialog.querySelectorAll('[data-feedback-close]').forEach(button=>button.addEventListener('click',()=>formDialog.close()));
  detailsDialog.querySelectorAll('[data-feedback-details-close]').forEach(button=>button.addEventListener('click',()=>detailsDialog.close()));
  [formDialog,detailsDialog].forEach(dialog=>dialog.addEventListener('click',event=>{if(event.target===dialog)dialog.close()}));
  const categoryInput=form.elements.namedItem('category');
  const categoryHelp=form.querySelector('[data-feedback-category-help]');
  const updateCategoryHelp=()=>{categoryHelp.hidden=categoryInput.value!=='content_issue'};
  categoryInput.addEventListener('change',updateCategoryHelp);
  updateCategoryHelp();
  const updateRating=()=>{
    const selected=form.querySelector('input[name="rating"]:checked');
    const selectedValue=selected?Number(selected.value):0;
    form.querySelectorAll('.feedback-rating-picker input').forEach(input=>{
      input.parentElement.classList.toggle('is-selected',selectedValue>0&&Number(input.value)<=selectedValue);
    });
  };
  form.querySelectorAll('.feedback-rating-picker input').forEach(input=>input.addEventListener('change',updateRating));
  form.querySelectorAll('input,select,textarea').forEach(input=>{
    input.addEventListener('input',()=>setFieldError(input.name,''));
    input.addEventListener('change',()=>setFieldError(input.name,''));
  });
  form.addEventListener('submit',async event=>{
    event.preventDefault();
    clearFormErrors();
    const values=Object.fromEntries(new FormData(form).entries());
    values.action='submit';
    values.csrf_token=csrfToken;
    values.subject=String(values.subject||'').trim();
    values.message=String(values.message||'').trim();
    values.rating=values.rating||null;
    const errors={};
    if(!values.subject)errors.subject='Enter a subject.';
    else if(values.subject.length>150)errors.subject='Subject must be 150 characters or fewer.';
    if(!values.category)errors.category='Choose a category.';
    if(!values.message)errors.message='Enter your feedback message.';
    else if(values.message.length>5000)errors.message='Message must be 5,000 characters or fewer.';
    if(Object.keys(errors).length){
      Object.keys(errors).forEach(name=>setFieldError(name,errors[name]));
      form.querySelector('[aria-invalid="true"]')?.focus();
      return;
    }
    const submitButton=form.querySelector('[data-feedback-submit]');
    submitButton.disabled=true;
    try{
      const result=await feedbackApiPost(endpoint,values);
      formDialog.close();
      form.reset();
      updateCategoryHelp();
      updateRating();
      showToast(result.message,'success');
      try{
        await loadFeedback();
      }catch(error){
        showToast('Feedback was sent, but the list could not be refreshed. Use Try again to reload it.','warning');
      }
    }catch(error){
      const resultMessage=form.querySelector('[data-feedback-form-error]');
      if(error.payload&&error.payload.errors){
        Object.keys(error.payload.errors).forEach(name=>setFieldError(name,error.payload.errors[name]));
        form.querySelector('[aria-invalid="true"]')?.focus();
      }else if(resultMessage){
        resultMessage.textContent=error.message||'Feedback could not be sent.';
        resultMessage.hidden=false;
      }
    }finally{
      submitButton.disabled=false;
    }
  });
  loadFeedback().catch(()=>{});
}

function initAdminFeedbackActions(){
  const forms=document.querySelectorAll('[data-feedback-admin-action]');
  if(!forms.length)return;
  const dialog=document.getElementById('feedbackDeleteDialog');
  const cancelButton=dialog?.querySelector('[data-feedback-delete-cancel]');
  const confirmButton=dialog?.querySelector('[data-feedback-delete-confirm]');
  const message=dialog?.querySelector('#feedbackDeleteMessage');
  let pendingDelete=null;
  let returnFocus=null;
  const submitAction=async form=>{
    const payload=Object.fromEntries(new FormData(form).entries());
    try{
      const result=await feedbackApiPost('actions/feedback_api.php',payload);
      showToast(result.message,'success');
      window.location.reload();
    }catch(error){
      showToast(error.message||'The feedback action could not be completed.','error');
    }
  };
  forms.forEach(form=>form.addEventListener('submit',event=>{
    event.preventDefault();
    if(!form.hasAttribute('data-feedback-delete')){
      submitAction(form);
      return;
    }
    if(!dialog)return;
    pendingDelete=form;
    returnFocus=event.submitter||form.querySelector('button');
    const subject=form.closest('tr')?.querySelector('.feedback-admin-message-cell>strong')?.textContent||'this feedback';
    if(message)message.textContent='Delete "'+subject+'"? This cannot be undone.';
    dialog.showModal();
    confirmButton?.focus();
  }));
  cancelButton?.addEventListener('click',()=>dialog.close('cancel'));
  dialog?.addEventListener('click',event=>{if(event.target===dialog)dialog.close('cancel')});
  dialog?.addEventListener('close',()=>{
    if(dialog.returnValue!=='confirm'&&returnFocus&&returnFocus.isConnected)returnFocus.focus();
    returnFocus=null;
  });
  confirmButton?.addEventListener('click',()=>{
    if(!pendingDelete)return;
    const form=pendingDelete;
    pendingDelete=null;
    dialog.close('confirm');
    submitAction(form);
  });
}

function initNotificationPopover(){
  const menu=document.querySelector('[data-notification-menu]');
  if(!menu)return;
  const toggle=menu.querySelector('[data-notification-toggle]');
  const panel=menu.querySelector('[data-notification-panel]');
  if(!toggle||!panel)return;
  const setOpen=open=>{
    panel.hidden=!open;
    toggle.setAttribute('aria-expanded',open?'true':'false');
  };
  toggle.addEventListener('click',()=>setOpen(panel.hidden));
  document.addEventListener('click',event=>{
    if(!menu.contains(event.target))setOpen(false);
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'&&!panel.hidden){
      setOpen(false);
      toggle.focus();
    }
  });
}

function initScheduleDayDetails(){
  const calendar=document.querySelector('.calendar');
  const details=calendar?calendar.querySelector('#calDayDetails'):null;
  if(!calendar||!details)return;
  const days=[...calendar.querySelectorAll('.cal-day-button')];
  const heading=details.querySelector('#calDayDetailsTitle');
  const list=details.querySelector('#calDayDetailsList');
  const hideDetails=()=>{
    details.hidden=true;
    days.forEach(day=>day.setAttribute('aria-expanded','false'));
  };
  const showDetails=day=>{
    days.forEach(item=>item.setAttribute('aria-expanded',item===day?'true':'false'));
    heading.textContent=day.dataset.scheduleDateLabel;
    list.replaceChildren();
    const lessons=JSON.parse(day.dataset.scheduleLessons||'[]');
    if(!lessons.length){
      const empty=document.createElement('li');
      empty.className='cal-day-details-empty';
      empty.textContent='No lessons scheduled for this date.';
      list.appendChild(empty);
    }else{
      lessons.forEach(lesson=>{
        const item=document.createElement('li');
        const link=document.createElement('a');
        link.href=`study.php?lesson_id=${encodeURIComponent(lesson.lesson_id)}&tab=quiz`;
        link.textContent=lesson.title;
        const subject=document.createElement('span');
        subject.textContent=lesson.subject_name;
        item.append(link,subject);
        list.appendChild(item);
      });
    }
    details.hidden=false;
  };
  days.forEach(day=>{
    day.addEventListener('mouseenter',()=>showDetails(day));
    day.addEventListener('focus',()=>showDetails(day));
    day.addEventListener('click',()=>showDetails(day));
  });
  document.addEventListener('click',event=>{
    if(!details.hidden&&!details.contains(event.target)&&!event.target.closest('.cal-day-button'))hideDetails();
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape'&&!details.hidden)hideDetails();
  });
}

function initMain(){
  initColorPicker();
  initAutocompleteFields();
  initStyledSelects();
  initSidebarToggle();
  initLogoutConfirmation();
  initSubjectActionMenus();
  initSubjectDeleteConfirmation();
  initScheduleDayDetails();
  initProfileSetupDialog();
  initProfileTutorialDialog();
  initFeedbackPage();
  initAdminFeedbackActions();
  initNotificationPopover();
  const lf=document.getElementById('loginForm');
  if(lf)lf.addEventListener('submit',e=>{if(!validateLogin(lf))e.preventDefault()});
  const rf=document.getElementById('registerForm');
  if(rf){
    rf.addEventListener('submit',e=>{if(!validateRegister(rf))e.preventDefault()});
    const pw=rf.querySelector('[name="password"]');
    if(pw)pw.addEventListener('input',()=>checkStrength(pw));
  }
  document.querySelectorAll('.fc-scene:not(.study-fc-scene)').forEach(s=>{
    s.addEventListener('click',()=>s.classList.toggle('flipped'));
  });
}

if(document.readyState==='loading'){
  document.addEventListener('DOMContentLoaded',initMain,{once:true});
}else{
  initMain();
}
