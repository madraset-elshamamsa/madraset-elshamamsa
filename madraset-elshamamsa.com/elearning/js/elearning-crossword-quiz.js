import {letters} from './elearning-workbook.js';
import {normalizeActivity,buildPracticeCrossword,createAttempt,selectedHints} from './elearning-crossword.js';

const base=text=>text.normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();
const arabic=text=>text.normalize('NFC').replace(/[\u0640\u064b-\u0652\u0670]/gu,'');
const mark=text=>[...text.normalize('NFD')].filter(c=>/\p{M}/u.test(c)).sort().join('');
const freeze=value=>{if(value&&typeof value==='object'){Object.values(value).forEach(freeze);Object.freeze(value);}return value;};
const percentage=(a,b)=>Math.round(a/b*1000)/10;

export function createQuizSession(value) {
    const definition=normalizeActivity(value),puzzle=buildPracticeCrossword(definition),attempt=createAttempt(puzzle);
    const prefilled=selectedHints(puzzle,definition.letterHints),eligible=puzzle.entries.filter(e=>attempt.positions(e).some(p=>!prefilled.has(p)));
    if(!eligible.length)throw new Error('لا توجد كلمات قابلة للتقييم؛ كل الإجابات مُعبّأة مسبقًا.');
    let result=null,phase='answering';
    function seed(){attempt.reset();for(const p of prefilled)attempt.reveal(p);}
    seed();
    return Object.freeze({
        definition,puzzle,values:attempt.values,prefilled,positions:attempt.positions,accepts:attempt.accepts,
        get phase(){return phase;},get result(){return result;},
        enter(p,text){if(phase==='submitted'||prefilled.has(p))return false;const before=attempt.values.get(p);attempt.enter(p,text);return attempt.values.has(p)&&(attempt.values.get(p)!==before||attempt.values.get(p)===text);},
        clear(p){if(phase!=='submitted'&&!prefilled.has(p))attempt.clear(p);},
        status:entry=>attempt.result(entry),
        submit(){
            if(result)return result;
            if([...attempt.values.values()].some(v=>!v))throw new Error('أكمل المربعات الفارغة قبل تسليم الاختبار.');
            const words=puzzle.entries.map(e=>{
                const state=attempt.result(e),scored=eligible.includes(e);
                return {index:e.index,number:e.number,direction:e.direction,clue:e.clue,expected:e.answer,
                    submitted:attempt.positions(e).map(p=>attempt.values.get(p)).join(''),scored,correct:state.solved,
                    missingMarks:state.missingMarks.length,extraMarks:state.extraMarks.length};
            });
            const correctWords=words.filter(w=>w.scored&&w.correct).length;
            const letterCells=[...puzzle.grid].filter(([p])=>!prefilled.has(p));
            const correctLetters=letterCells.filter(([p])=>attempt.accepts(p,attempt.values.get(p))).length;
            result=freeze({score:percentage(correctWords,eligible.length),correctWords,totalWords:eligible.length,
                unknownWords:eligible.length-correctWords,excludedWords:puzzle.entries.length-eligible.length,
                correctLetters,totalLetters:letterCells.length,letterAccuracy:percentage(correctLetters,letterCells.length),
                prefilledLetters:prefilled.size,words,answers:Object.fromEntries(attempt.values),
                definition:JSON.parse(JSON.stringify(definition)),policy:'words-equal-weight-v1'});
            phase='submitted';return result;
        },
        practise(){if(!result)throw new Error('سلّم الاختبار أولًا.');phase='practice';},
        reset(){seed();result=null;phase='answering';},
    });
}

if(typeof document!=='undefined'&&document.getElementById('crossword-quiz-app'))mount();

function mount(){
    const $=id=>document.getElementById(`cq-${id}`),root=document.getElementById('crossword-quiz-app');
    const definitions=JSON.parse($('examples').textContent),make=(tag,classes,text)=>{const el=document.createElement(tag);el.className=classes;if(text)el.textContent=text;return el;};
    let definition,session,active,selected=0,started=false,teacher='student',pending=false,composing=false,keyboardVisible=true;
    let inputs=new Map(),clues=new Map(),keyboard;
    const isArabic=()=>definition.subject==='taqs';
    const pos=(e,i)=>`${e.x+(e.direction==='across'?i*(e.rtl?-1:1):0)},${e.y+(e.direction==='down'?i:0)}`;
    const say=message=>{$('feedback').textContent=message;};
    const current=()=>pos(active,selected);
    function resetPending(){pending=false;keyboard.setPending(false);$('pending').hidden=true;}
    function focusCurrent(){const input=inputs.get(current());input?.focus({preventScroll:true});if(!input)return;input.scrollIntoView({block:'nearest',inline:'nearest',behavior:'instant'});const b=input.getBoundingClientRect(),dock=$('dock'),box=dock.getBoundingClientRect();if(!dock.hidden&&b.bottom>box.top-8)scrollBy({top:b.bottom-box.top+8,behavior:'instant'});}
    function choose(entry,index=0,focus=false){active=entry;selected=index;resetPending();$('active-clue').textContent=`${entry.number} · ${entry.direction==='across'?'أفقي':'رأسي'}: ${entry.clue}`;paint();if(focus)focusCurrent();}
    function gridSelect(p,toggle=false){
        if(!started&&teacher==='hints'&&toggle){toggleHint(p);return;}
        const options=session.puzzle.entries.filter(e=>session.positions(e).includes(p)),i=options.findIndex(e=>e.index===active?.index),repeat=active&&current()===p;
        const entry=options[i>=0?(toggle&&repeat?(i+1)%options.length:i):0];choose(entry,session.positions(entry).indexOf(p));
    }
    function hintSet(){return selectedHints(session.puzzle,definition.letterHints);}
    function toggleHint(p){
        if(hintSet().has(p))definition.letterHints=definition.letterHints.filter(h=>!selectedHints(session.puzzle,[h]).has(p));
        else {const e=session.puzzle.entries.find(e=>session.positions(e).includes(p));definition.letterHints.push({answer:e.answer,index:session.positions(e).indexOf(p)});}
        paint();validateSetup();
    }
    function validateSetup(){try{const preview=createQuizSession(definition);$('start').disabled=false;$('setup-status').textContent=`${preview.puzzle.entries.filter(e=>preview.positions(e).some(p=>!preview.prefilled.has(p))).length} كلمات للتقييم · ${preview.prefilled.size} حروف ظاهرة. الكلمات المعبأة بالكامل لا تدخل في الدرجة.`;return true;}catch(e){$('start').disabled=true;$('setup-status').textContent=e.message;return false;}}
    function paint(){
        if(!session||!active)return;
        const positions=session.positions(active),preset=hintSet(),key=!started&&teacher!=='student';
        for(const [p,input]of inputs){
            input.type=!started&&teacher==='hints'?'button':'text';
            input.value=key?session.puzzle.grid.get(p).letter:!started?(preset.has(p)?session.puzzle.grid.get(p).letter:''):pending&&current()===p?'◌̀':session.values.get(p);
            input.readOnly=!started||session.phase==='submitted'||isArabic()===false||session.prefilled.has(p);
            input.dataset.active=String(positions.includes(p));input.dataset.prefilled=String((!started?preset:session.prefilled).has(p));
            input.dataset.state='';
            if(started&&session.phase!=='answering'&&session.values.get(p)){
                const expected=session.puzzle.grid.get(p).letter,value=session.values.get(p),correct=(isArabic()?session.accepts(p,value):base(value)===base(expected)&&(!mark(value)||mark(value)===mark(expected)));
                input.dataset.state=correct?'correct':'retry';
            }
            input.tabIndex=p===current()?0:-1;input.setAttribute('aria-current',String(p===current()));
            input.setAttribute('aria-label',`${session.puzzle.entries.filter(e=>session.positions(e).includes(p)).map(e=>`${e.number} ${e.direction==='across'?'أفقي':'رأسي'}`).join(' / ')}: ${input.value||'فارغ'}${preset.has(p)?'، حرف معطى':''}`);
            if(input.type==='button')input.setAttribute('aria-pressed',String(preset.has(p)));else input.removeAttribute('aria-pressed');
        }
        for(const [id,button]of clues){const entry=session.puzzle.entries.find(e=>e.index===id);button.setAttribute('aria-current',String(entry===active));button.querySelector('bdi').textContent=key?entry.answer:'';}
        $('progress').textContent=started?`المربعات المكتوبة: ${[...session.values.values()].filter(Boolean).length} / ${session.values.size} · الحروف المعطاة: ${session.prefilled.size}`:'جهّز الاختبار ثم اضغط ابدأ الاختبار.';
        $('submit').disabled=!started||session.phase!=='answering';$('submit').hidden=started&&session.phase!=='answering';$('example').disabled=started;$('load').disabled=started;$('teacher').disabled=started;
        $('dock').hidden=!started||session.phase==='submitted';$('keyboard').hidden=isArabic()||!keyboardVisible;$('show-keyboard').hidden=isArabic();
        $('result').hidden=!session.result;$('practise').hidden=!session.result||session.phase==='practice';
        $('phase').textContent=!started?'إعداد الاختبار':session.phase==='answering'?'محاولة اختبار':session.phase==='submitted'?'نتيجة ثابتة':'تصحيح للتدريب · الدرجة الأصلية ثابتة';
    }
    function enter(character,focus=true){
        if(!started||session.phase==='submitted')return false;
        const p=current(),value=character+(!isArabic()&&pending&&!mark(character)?'̀':'');
        if(session.prefilled.has(p)){say('ده حرف معطى ثابت. اختَر مربعًا تاني.');return false;}
        if(session.phase==='practice'){
            const expected=session.puzzle.grid.get(p).letter,correct=isArabic()?session.accepts(p,value):base(value)===base(expected);
            if(!correct){window.ElearningExerciseFeedback?.play(root, 'wrong');say('جرّب تاني؛ الحرف مش صحيح. الدرجة الأصلية ثابتة.');resetPending();return false;}
        }
        if(!session.enter(p,value))return false;
        if(session.phase==='practice'&&!isArabic()&&mark(value)&&mark(value)!==mark(session.puzzle.grid.get(p).letter)){window.ElearningExerciseFeedback?.play(root, 'wrong');resetPending();paint();say('الحرف صحيح؛ راجع الجنكم في هذا المربع. الدرجة الأصلية ثابتة.');return false;}
        if (session.phase === 'practice') window.ElearningExerciseFeedback?.play(root, 'correct');
        const next=session.positions(active).findIndex((p,i)=>i>selected&&!session.prefilled.has(p));if(next>=0)selected=next;
        resetPending();paint();say(session.phase==='answering'?'تم إدخال الحرف؛ تقدر تعدّل قبل التسليم.':'الحرف صحيح للتدريب؛ الدرجة الأصلية لم تتغيّر.');if(focus)focusCurrent();return true;
    }
    function receive(text){
        if(composing||!started||session.phase==='submitted')return;
        for(const letter of letters(isArabic()?arabic(text):text)){
            const valid=isArabic()?/^[\u0621-\u063a\u0641-\u064a]$/u.test(letter):/^[\u03e2-\u03ef\u2c80-\u2ce3][\u0300-\u036f]*$/u.test(letter);
            if(!valid)continue;const end=selected===active.cells.length-1;if(!enter(letter,false)||end)break;
        }paint();focusCurrent();
    }
    function erase(){if(!started||session.phase==='submitted')return;if(pending){resetPending();paint();return;}let p=current();if(!session.values.get(p)&&selected>0){selected--;p=current();}if(session.prefilled.has(p)){say('الحرف المعطى ثابت.');return;}const value=session.values.get(p);if(!isArabic()&&mark(value))session.enter(p,base(value));else session.clear(p);paint();focusCurrent();say('تقدر تكتب من جديد.');}
    function addMark(){if(!started||isArabic()||session.phase==='submitted')return;const p=current();if(session.prefilled.has(p))return;const value=session.values.get(p);if(value){session.enter(p,base(value)+(mark(value)?'':'̀'));resetPending();}else {pending=!pending;keyboard.setPending(pending);$('pending').hidden=!pending;}paint();focusCurrent();say('عدّلت علامة الجنكم.');}
    function showResult(){
        const r=session.result;$('score').textContent=`${r.score.toFixed(1)}%`;$('summary').textContent=`${r.correctWords} صحيح / ${r.unknownWords} للمراجعة · من ${r.totalWords} كلمات. ${r.excludedWords} كلمات معطاة بالكامل مستبعدة.`;
        $('letter-score').textContent=`دقة الحروف (معلومة إضافية): ${r.letterAccuracy.toFixed(1)}% · المربعات المعطاة مستبعدة، والتقاطعات محسوبة مرة واحدة.`;
        $('answers').replaceChildren();
        for(const item of r.words){const row=make('li','mb-3');row.append(make('p','mb-1',`${item.number} · ${item.direction==='across'?'أفقي':'رأسي'} · ${item.clue}`));row.append(make('span','badge '+(!item.scored?'text-bg-secondary':item.correct?'text-bg-success':'text-bg-warning'),!item.scored?'معطى — خارج الدرجة':item.correct?'صحيح':'للمراجعة'));const actual=make('bdi',isArabic()?'':'cw-coptic',item.submitted),expected=make('bdi',isArabic()?'':'cw-coptic',item.expected);row.append(make('span','',' إجابتك: '),actual,make('span','',' · الإجابة: '),expected);if(item.missingMarks)row.append(make('p','small mt-1',`الحروف صحيحة؛ ${item.missingMarks} علامات جنكم ناقصة دون خصم.`));if(item.extraMarks)row.append(make('p','small mt-1',`راجع ${item.extraMarks} علامات في مواضع غير مطلوبة.`));$('answers').append(row);}
    }
    function build(value=definitions[$('example').value]){
        try{
            const next=normalizeActivity(value),nextSession=createQuizSession(next);
            definition=next;session=nextSession;started=false;keyboardVisible=true;active=session.puzzle.entries[0];selected=0;resetPending();$('result').hidden=true;$('setup').hidden=false;
            $('lesson').textContent=`${isArabic()?'الطقس':'القبطي'} · ${definition.level} · ${definition.lesson}`;$('source').textContent=definition.source;
            $('rules-direction').textContent=`الأفقي من ${isArabic()?'اليمين لليسار':'اليسار لليمين'}، والرأسي من أعلى لأسفل. الحرف وعلامته في مربع واحد، ولا مربعات للمسافات.`;
            $('grid').replaceChildren();$('clues').replaceChildren();inputs=new Map();clues=new Map();const b=session.puzzle.bounds;$('grid').style.setProperty('--cw-columns',b.maxX-b.minX+1);
            const starts=new Map(session.puzzle.entries.map(e=>[pos(e,0),e.number]));
            for(let y=b.minY;y<=b.maxY;y++)for(let x=b.minX;x<=b.maxX;x++){
                const p=`${x},${y}`;if(!session.puzzle.grid.has(p)){const block=make('span','cw-block');block.setAttribute('aria-hidden','true');$('grid').append(block);continue;}
                const tile=make('div','cw-tile'),input=make('input',`cw-cell form-control ${isArabic()?'cw-arabic':'cw-coptic'}`);input.dataset.position=p;input.lang=isArabic()?'ar':'cop';input.dir=isArabic()?'rtl':'ltr';input.autocomplete='off';input.spellcheck=false;
                if(starts.has(p)){const small=make('small','',String(starts.get(p)));small.setAttribute('aria-hidden','true');tile.append(small);}tile.append(input);$('grid').append(tile);inputs.set(p,input);
                let commit=false;
                input.addEventListener('focus',()=>{if(current()!==p)gridSelect(p);input.select();});input.addEventListener('click',()=>{gridSelect(p,true);input.select();});
                input.addEventListener('compositionstart',()=>{composing=true;commit=false;});input.addEventListener('compositionend',()=>{composing=false;commit=true;receive(input.value);setTimeout(()=>{commit=false;},0);});
                input.addEventListener('input',e=>{if(commit){commit=false;return;}if(e.isComposing||composing)return;if(e.inputType?.startsWith('delete'))erase();else receive(input.value);});
                input.addEventListener('paste',e=>{if(!isArabic()){e.preventDefault();receive(e.clipboardData.getData('text'));}});
            }
            for(const [direction,label]of [['across','أفقي'],['down','رأسي']]){const list=make('div','d-flex flex-column gap-2 mb-4');$('clues').append(make('h3','h5',label),list);for(const e of session.puzzle.entries.filter(e=>e.direction===direction)){const button=make('button','btn btn-outline-primary text-start',`${e.number}. ${e.clue}`);button.type='button';button.dataset.entry=e.index;button.append(make('bdi',`cw-key-answer${isArabic()?'':' cw-coptic'}`));button.addEventListener('click',()=>choose(e,0,started));list.append(button);clues.set(e.index,button);}}
            choose(active);validateSetup();return true;
        }catch(e){$('setup-status').textContent=e.message;$('start').disabled=true;return false;}
    }
    keyboard=window.CopticKeyboard.mount($('keyboard'),{onCharacter:enter,onMark:addMark,onDelete:erase,onClose(){ keyboardVisible=false;$('keyboard').hidden=true;focusCurrent(); }});
    $('load').addEventListener('click',()=>build());$('teacher').addEventListener('change',()=>{teacher=$('teacher').value;paint();});
    $('clear-hints').addEventListener('click',()=>{if(started)return;definition.letterHints=[];paint();validateSetup();});
    $('start').addEventListener('click',()=>{try{session=createQuizSession(definition);started=true;$('setup').hidden=true;choose(session.puzzle.entries[0]);say('اكتب بحرية؛ لا توجد مراجعة للحروف قبل التسليم.');requestAnimationFrame(()=>{resizeDock();requestAnimationFrame(()=>$('grid-panel').scrollIntoView({block:'start',behavior:'instant'}));});}catch(e){$('setup-status').textContent=e.message;}});
    $('submit').addEventListener('click',()=>{try{session.submit();window.ElearningExerciseFeedback?.play(root, 'complete');resetPending();showResult();paint();$('result').scrollIntoView({block:'start',behavior:'instant'});}catch(e){say(e.message);const empty=[...session.values].find(([,v])=>!v)?.[0];if(empty){gridSelect(empty);focusCurrent();}}});
    $('practise').addEventListener('click',()=>{session.practise();paint();say('صحّح براحتك؛ الدرجة المعروضة تخص التسليم الأصلي.');});
    $('reset').addEventListener('click',()=>{teacher='student';$('teacher').value=teacher;build(definition);});
    $('show-keyboard').addEventListener('click',()=>{keyboardVisible=true;$('keyboard').hidden=false;});
    $('save').addEventListener('click',()=>{if(started)return;const url=URL.createObjectURL(new Blob([JSON.stringify(definition,null,2)],{type:'application/json'})),a=document.createElement('a');a.href=url;a.download=`crossword-quiz-${definition.subject}-${definition.level}.json`;a.click();setTimeout(()=>URL.revokeObjectURL(url),2000);});
    $('import').addEventListener('change',async()=>{const f=$('import').files[0];if(!f)return;try{if(started)throw new Error('ابدأ جولة جديدة قبل تغيير الإعدادات.');if(f.size>64000)throw new Error('الملف أكبر من 64 KB.');const value=normalizeActivity(JSON.parse(await f.text()));if(started)throw new Error('بدأت المحاولة؛ افتح الملف في جولة جديدة.');build(value);}catch(e){$('setup-status').textContent=e.message;}finally{$('import').value='';}});
    root.addEventListener('click', event => {
        if (event.target.closest('#cq-grid [data-position]')) window.ElearningExerciseFeedback?.prime(root);
    }, true);
    root.addEventListener('keydown',e=>{
        if(e.ctrlKey||e.metaKey||e.altKey||e.isComposing||!e.target.closest('#cq-grid,#cq-keyboard'))return;const cell=e.target.closest('[data-position]');if(cell&&current()!==cell.dataset.position)gridSelect(cell.dataset.position);
        if(!started&&teacher==='hints'&&cell&&[' ','Enter'].includes(e.key)){e.preventDefault();toggleHint(cell.dataset.position);return;}
        if(cell&&e.key.startsWith('Arrow')){const delta={ArrowLeft:[-1,0],ArrowRight:[1,0],ArrowUp:[0,-1],ArrowDown:[0,1]}[e.key];if(delta){e.preventDefault();const [x,y]=cell.dataset.position.split(',').map(Number),p=`${x+delta[0]},${y+delta[1]}`;if(inputs.has(p)){gridSelect(p);focusCurrent();}}return;}
        if(!started||session.phase==='submitted')return;if(e.key==='Escape'){e.preventDefault();keyboardVisible=false;$('keyboard').hidden=true;return;}if(e.key==='Enter'&&cell){e.preventDefault();gridSelect(cell.dataset.position,true);return;}if(['Home','End'].includes(e.key)){e.preventDefault();selected=e.key==='Home'?0:active.cells.length-1;resetPending();paint();focusCurrent();return;}if(e.key==='Backspace'||e.key==='Delete'){e.preventDefault();erase();return;}if(!isArabic()){const c=window.CopticKeyboard.translate(e.key);if(c&&!e.repeat){e.preventDefault();if(c==='̀')addMark();else enter(c);}}
    });
    const resizeDock=()=>{const h=$('dock').hidden?0:$('dock').getBoundingClientRect().height;$('dock-space').style.height=`${h+24}px`;root.style.setProperty('--cq-dock-height',`${h}px`);const v=visualViewport;root.style.setProperty('--cq-keyboard-offset',`${v?Math.max(0,innerHeight-v.height-v.offsetTop):0}px`);};
    new ResizeObserver(resizeDock).observe($('dock'));visualViewport?.addEventListener('resize',resizeDock);build();
}
