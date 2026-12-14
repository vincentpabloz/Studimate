(function(){
var node=document.getElementById('microData');if(!node)return;
var D=JSON.parse(node.textContent);
var units=D.units,progress=D.progress||{},idx=D.start||0,session={};
var elUnit=document.getElementById('mUnit'),elFill=document.getElementById('mFill'),elCount=document.getElementById('mCount'),elDone=document.getElementById('mDone'),btnPrev=document.getElementById('mPrev'),btnNext=document.getElementById('mNext');
var modal=document.getElementById('microModal'),modalCount=document.getElementById('mModalCount'),modalFill=document.getElementById('mModalFill'),lastFocusedElement=null,previousBodyOverflow='';
function h(tag,cls,text){var e=document.createElement(tag);if(cls)e.className=cls;if(text!==undefined&&text!==null)e.textContent=text;return e;}
function doneCount(){return Object.keys(progress).length;}
function correctCount(){var c=0;for(var k in progress){if(progress[k].correct)c++;}return c;}
function openMicroModal(){
  if(!modal||modal.classList.contains('open'))return;
  lastFocusedElement=document.activeElement;
  previousBodyOverflow=document.body.style.overflow;
  modal.classList.add('open');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';
  var closeButton=document.getElementById('mClose');if(closeButton)closeButton.focus();
}
function closeMicroModal(){
  if(!modal)return;
  modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow=previousBodyOverflow;
  if(lastFocusedElement&&typeof lastFocusedElement.focus==='function')lastFocusedElement.focus();
}
window.openMicroModal=openMicroModal;
function updateBar(){
  var total=units.length;
  elFill.style.width=Math.round(doneCount()/total*100)+'%';
  elDone.textContent=doneCount()+' of '+total+' checked';
  modalCount.textContent=idx>=total?'Complete':'Unit '+(idx+1)+' of '+total;
  modalFill.style.width=Math.round(Math.min(idx+1,total)/total*100)+'%';
}
function paintResult(btns,choice,answer){
  for(var i=0;i<btns.length;i++){
    btns[i].disabled=true;btns[i].style.cursor='default';
    if(i===answer)btns[i].classList.add('correct');
    else if(i===choice)btns[i].classList.add('wrong');
  }
}
function render(){
  elUnit.innerHTML='';
  var total=units.length;
  updateBar();
  if(idx>=total){renderFinish();return;}
  elCount.textContent='Unit '+(idx+1)+' of '+total;
  btnPrev.style.visibility=idx>0?'visible':'hidden';
  btnNext.style.display='';
  btnNext.textContent=idx===total-1?'Finish':'Next';
  var u=units[idx];
  elUnit.appendChild(h('div','quiz-q',u.title));
  u.content.split(/\n{2,}/).forEach(function(p){
    if(!p.trim())return;
    var para=h('p',null,p.trim());
    para.style.cssText='font-size:0.9rem;line-height:1.7;margin:0 0 10px;color:var(--text-dark)';
    elUnit.appendChild(para);
  });
  if(u.takeaway){
    var tk=h('div',null,null);
    tk.style.cssText='background:var(--primary-light);color:var(--primary);border-radius:var(--radius-sm);padding:10px 14px;font-size:0.84rem;margin:12px 0 20px';
    tk.appendChild(h('strong',null,'Key takeaway: '));
    tk.appendChild(document.createTextNode(u.takeaway));
    elUnit.appendChild(tk);
  }
  var qh=h('div',null,'Quick check');
  qh.style.cssText='font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:var(--text-light);margin-bottom:6px';
  elUnit.appendChild(qh);
  elUnit.appendChild(h('div','quiz-q',u.question));
  if(progress[idx]){
    var badge=h('span',progress[idx].correct?'badge badge-success':'badge badge-primary',progress[idx].correct?'Answered correctly before':'Checked before - try again');
    badge.style.marginBottom='10px';badge.style.display='inline-flex';
    elUnit.appendChild(badge);
  }
  var wrap=h('div','quiz-options',null);
  var fb=h('div',null,null);fb.style.cssText='margin-top:12px;font-size:0.84rem;font-weight:600';
  var btns=[];
  u.options.forEach(function(opt,i){
    var b=h('button','quiz-opt',null);b.type='button';b.style.width='100%';b.style.textAlign='left';
    b.appendChild(h('span','quiz-opt-key',String.fromCharCode(65+i)));
    b.appendChild(h('span',null,opt));
    b.addEventListener('click',function(){choose(i,btns,fb);});
    btns.push(b);wrap.appendChild(b);
  });
  elUnit.appendChild(wrap);elUnit.appendChild(fb);
  var s=session[idx];
  if(s){paintResult(btns,s.choice,s.answer);fb.textContent=s.correct?'Correct!':'Not quite - the right answer is highlighted.';fb.style.color=s.correct?'var(--success)':'var(--danger)';}
}
function choose(choice,btns,fb){
  var at=idx;
  for(var i=0;i<btns.length;i++)btns[i].disabled=true;
  fb.textContent='Checking...';fb.style.color='var(--text-light)';
  fetch('actions/save_micro.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({csrf_token:D.csrf,lesson_id:D.lessonId,unit_index:at,choice:choice,unit_count:D.unitCount,count_mode:D.countMode})})
  .then(function(r){return r.json();})
  .then(function(res){
    if(!res||res.error){fb.textContent=(res&&res.error)||'Could not save. Try again.';fb.style.color='var(--danger)';for(var i=0;i<btns.length;i++)btns[i].disabled=false;return;}
    var prev=progress[at]&&progress[at].correct;
    progress[at]={correct:!!(res.correct||prev)};
    session[at]={choice:choice,answer:res.answer,correct:!!res.correct};
    if(at===idx){paintResult(btns,choice,res.answer);fb.textContent=res.correct?'Correct!':'Not quite - the right answer is highlighted.';fb.style.color=res.correct?'var(--success)':'var(--danger)';}
    updateBar();
  })
  .catch(function(){fb.textContent='Network error. Try again.';fb.style.color='var(--danger)';for(var i=0;i<btns.length;i++)btns[i].disabled=false;});
}
function renderFinish(){
  var total=units.length;
  elCount.textContent='Lesson complete';
  btnNext.style.display='none';
  btnPrev.style.visibility='visible';
  var box=h('div',null,null);box.style.cssText='text-align:center;padding:18px 8px';
  var t=h('div','quiz-q','Nice work - you reached the end of this lesson');t.style.marginBottom='8px';
  box.appendChild(t);
  var p=h('p',null,'You checked '+doneCount()+' of '+total+' units and answered '+correctCount()+' correctly.'+(doneCount()<total?' Go back to finish the units you skipped.':''));
  p.style.cssText='font-size:0.9rem;color:var(--text-mid);margin:0 0 16px';
  box.appendChild(p);
  var a=h('a','btn btn-primary btn-pill','Take the full quiz');
  a.href='study.php?lesson_id='+encodeURIComponent(D.lessonId)+'&tab=quiz';a.style.cssText='width:auto;display:inline-flex';
  box.appendChild(a);
  elUnit.appendChild(box);
}
btnPrev.addEventListener('click',function(){if(idx>0){idx--;render();}});
btnNext.addEventListener('click',function(){if(idx<units.length){idx++;render();}});
document.getElementById('openMicroModal').addEventListener('click',openMicroModal);
document.getElementById('mClose').addEventListener('click',closeMicroModal);
modal.addEventListener('click',function(event){if(event.target===modal)closeMicroModal();});
modal.addEventListener('keydown',function(event){
  if(event.key==='Escape'){event.preventDefault();closeMicroModal();return;}
  if(event.key==='Tab'){
    var focusable=[].slice.call(modal.querySelectorAll('button:not([disabled]),a[href],[tabindex="0"]')).filter(function(element){return element.offsetParent!==null;});
    if(!focusable.length){event.preventDefault();return;}
    var first=focusable[0],last=focusable[focusable.length-1];
    if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
    else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
  }
});
render();
if(D.autoOpen)openMicroModal();
})();
