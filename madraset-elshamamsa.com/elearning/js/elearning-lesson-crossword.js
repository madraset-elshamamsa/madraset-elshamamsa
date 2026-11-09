/* Official quizzes receive coordinates, clues and prefills only. Grading stays on the server. */
(() => {
    'use strict';
    const make=(tag,text,cls='')=>{const n=document.createElement(tag);n.className=cls;if(text)n.textContent=text;return n;};
    const glyphs=s=>[...new Intl.Segmenter('cop',{granularity:'grapheme'}).segment(s.normalize('NFC').replace(/\s/gu,''))].map(x=>x.segment);
    const base=s=>s.normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();
    const marks=s=>[...s.normalize('NFD')].filter(c=>/\p{M}/u.test(c)).sort().join('');
    const arabicLetter=text=>text.normalize('NFC').replace(/[\u0640\u064b-\u0652\u0670]/gu,'');
    const copticCorrect=(a,b)=>base(a)===base(b)&&(!marks(a)||marks(a)===marks(b));
    let current=null;
    function mount(host,q,{practice=false,reload=()=>{},restored=null}={}) {
        current?.destroy();
        const arabic=q.policy==='arabic-words-v1';
        const correct=(actual,p)=>{
            if(!arabic)return copticCorrect(actual,q.cells[p]);
            const letter=arabicLetter(actual);
            return letter===arabicLetter(q.cells[p])||(result?.cell_variants??q.cell_variants)?.[p]?.includes(letter)===true;
        };
        const abort=new AbortController(),signal=abort.signal;
        const root=make('div',null,'el-lesson-crossword');host.replaceChildren(root);
        const completion=make('p','أحسنت! أكملت الكلمات المتقاطعة كلها 🎉','alert alert-success');completion.hidden=true;completion.setAttribute('role','status');
        const AudioContextClass=window.AudioContext||window.webkitAudioContext;
        let audioContext,soundEnabled=true,soundRequest=0,celebrated=false,audioTimer,audioNeedsReset=false;
        const audioStatus=make('p','','small mb-0');audioStatus.dataset.crosswordAudioStatus='';audioStatus.setAttribute('role','status');audioStatus.setAttribute('aria-live','polite');
        const voices=new Set();
        try{soundEnabled=localStorage.getItem('el-crossword-sound')!=='off';}catch(_){}
        const canSound=()=>soundEnabled&&!document.hidden&&!root.closest('[hidden]')&&AudioContextClass&&!signal.aborted;
        function stopSounds(){soundRequest++;clearTimeout(audioTimer);audioStatus.textContent='';for(const voice of voices){try{voice.stop();}catch(_){}}voices.clear();}
        function prepareAudio(){
            if(!canSound())return Promise.resolve();
            try{
                if(!audioContext||audioContext.state==='closed'||audioNeedsReset){
                    if(audioContext&&audioContext.state!=='closed')audioContext.close().catch(()=>{});
                    audioContext=new AudioContextClass();audioNeedsReset=false;
                }
                const resumed=audioContext.state==='running'?Promise.resolve():audioContext.resume();
                // Start a silent source within the tap/key event, before yielding to the resume promise on iOS.
                if(audioContext.state!=='running'){
                    const source=audioContext.createBufferSource();source.buffer=audioContext.createBuffer(1,1,audioContext.sampleRate);
                    source.connect(audioContext.destination);source.onended=()=>source.disconnect();source.start(0);
                }
                return resumed;
            }catch(error){return Promise.reject(error);}
        }
        function primeAudio(){if(!canSound())return;const resumed=prepareAudio(),context=audioContext;resumed.catch(()=>{if(audioContext===context&&context?.state!=='running'&&!signal.aborted)audioNeedsReset=true;});}
        async function sound(kind){
            if(!canSound())return;
            stopSounds();const request=soundRequest;
            const unavailable=()=>{if(request!==soundRequest||!canSound())return;stopSounds();audioNeedsReset=true;audioStatus.textContent=practice?'الصوت لم يبدأ. اضغط «جرّب الصوت» وتأكد من مستوى صوت الجهاز والوضع الصامت.':'الصوت لم يبدأ. تأكد من مستوى صوت الجهاز والوضع الصامت.';};
            if(kind==='test')audioStatus.textContent='جارٍ بدء الصوت…';
            // Some browsers leave resume pending instead of rejecting; cancel it so it cannot play late.
            audioTimer=setTimeout(unavailable,1500);
            try{await prepareAudio();}catch(_){unavailable();return;}
            if(!canSound()||request!==soundRequest)return;
            if(audioContext.state!=='running'){unavailable();return;}
            clearTimeout(audioTimer);
            audioStatus.textContent=kind==='test'?'لو لم تسمع نغمة الاختبار، راجع مستوى صوت الجهاز والوضع الصامت.':'';
            const notes=kind==='complete'?[523.25,659.25,783.99,1046.5]:kind==='wrong'?[440,349.23]:kind==='test'?[659.25,783.99]:[659.25];
            notes.forEach((frequency,index)=>{
                const voice=audioContext.createOscillator(),gain=audioContext.createGain(),start=audioContext.currentTime+index*.12;
                voice.type=kind==='wrong'?'triangle':'sine';voice.frequency.value=frequency;
                gain.gain.setValueAtTime(0,start);gain.gain.linearRampToValueAtTime(kind==='wrong'?.09:.045,start+.012);gain.gain.exponentialRampToValueAtTime(.001,start+.14);
                voice.connect(gain).connect(audioContext.destination);voices.add(voice);
                voice.onended=()=>{voices.delete(voice);voice.disconnect();gain.disconnect();};voice.start(start);voice.stop(start+.16);
            });
        }
        function clearCelebration(){window.ElearningQuizCelebration.clear(root);}
        const heading=make('h3',q.title,'h5'),intro=make('p',arabic?(practice?'اقرأ التلميح واكتب بالعربي. تقدر تحاول تاني.':'أكمل الشبكة بالعربي ثم سلّم إجاباتك. كل كلمة لها نفس الدرجة.'):(practice?'اقرأ التلميح واكتب بالقبطي. تقدر تحاول تاني.':'أكمل الشبكة ثم سلّم إجاباتك. كل كلمة لها نفس الدرجة؛ الجنكم الناقص لا يخصم درجات.'),'mb-3');
        const status=make('p','','small'),notice=make('p','','mt-3');notice.setAttribute('role','status');notice.setAttribute('aria-live','polite');
        const layout=make('div',null,'row g-3'),clues=make('div',null,'col-12 col-lg-5'),boardWrap=make('div',null,'col-12 col-lg-7 order-first order-lg-last');
        const scroller=make('div',null,'el-lesson-crossword__scroll border rounded p-2'),board=make('div',null,'el-lesson-crossword__grid');board.dir='ltr';
        scroller.append(board);boardWrap.append(scroller);layout.append(clues,boardWrap);
        const activeClue=make('p','','fw-bold my-3'),controls=make('div',null,'d-flex gap-2 flex-wrap my-3'),results=make('div');
        const dock=make('div',null,'el-lesson-crossword__dock card'),keyboardHost=make('div',null,'el-writing__keyboard'),space=make('div');dock.hidden=true;dock.append(keyboardHost);
        boardWrap.prepend(activeClue);root.append(heading,intro,status,completion,layout,notice,controls,audioStatus,results,space,dock);
        root.addEventListener('click',primeAudio,{capture:true,signal});
        root.addEventListener('keydown',event=>{if(!event.repeat&&!event.ctrlKey&&!event.metaKey&&!event.altKey&&(event.key==='Enter'||event.key===' '||window.CopticKeyboard.translate(event.key)))primeAudio();},{capture:true,signal});
        const cells=practice?Object.keys(q.cells):q.cells,prefills=practice?Object.fromEntries(q.prefills.map(p=>[p,q.cells[p]])):q.prefills;
        const values={...prefills},inputs=new Map(),clueButtons=new Map();
        let selected=cells[0],active=q.words[0],pending=null,busy=false,result=null,correction=false,markPending=false;
        const key=practice?null:`el-crossword-pending-${q.user_id}-${q.id}`;
        if(key)try{const p=JSON.parse(sessionStorage.getItem(key)||'null');if(p&&p.user_id===q.user_id&&p.quiz_id===q.id&&p.answers&&typeof p.answers==='object'&&/^[0-9a-f-]{36}$/.test(p.submission_id)){
            pending=p;Object.assign(values,p.answers);
        }}catch(_){}
        const editable=p=>!Object.hasOwn(prefills,p);
        const writable=()=>!root.closest('[hidden]')&&!busy&&!pending&&(!result||correction)&&(practice||correction||q.attempts_remaining>0);
        const complete=()=>cells.every(p=>values[p]&&correct(values[p],p));
        function celebrate(){
            celebrated=true;sound('complete');dock.hidden=true;resize();
            say(arabic?'أحسنت! أكملت الكلمات المتقاطعة كلها.':'أحسنت! أكملت الكلمات المتقاطعة كلها. تقدر ترجع تضيف الجنكم الناقص لو حبيت.');
            window.ElearningQuizCelebration.play(root);
        }
        function say(text){notice.textContent=text;}
        function focus(){const cell=inputs.get(selected);(arabic?cell?.lastChild:cell)?.focus({preventScroll:true});inputs.get(selected)?.scrollIntoView({block:'nearest',inline:'nearest'});const b=inputs.get(selected)?.getBoundingClientRect(),d=dock.getBoundingClientRect();if(b&&!dock.hidden&&b.bottom>d.top-8)window.scrollBy({top:b.bottom-d.top+8,behavior:'instant'});}
        function choose(p,toggle=false){
            const options=q.words.filter(w=>w.cells.includes(p));
            if(!options.length)return;
            const i=options.indexOf(active);active=options[i>=0?(toggle&&selected===p?(i+1)%options.length:i):0];selected=p;markPending=false;keyboard?.setPending(false);paint();
        }
        function next(){const i=active.cells.indexOf(selected);selected=active.cells.slice(i+1).find(editable)||selected;}
        function enter(letter){
            if(!writable()||!editable(selected))return;
            if(markPending){letter+='̀';markPending=false;keyboard?.setPending(false);}
            const learning=practice||correction,wasCorrect=learning&&values[selected]&&correct(values[selected],selected);
            if(learning&&!correct(letter,selected)){
                sound('wrong');
                if(wasCorrect){say('الحرف الصحيح محفوظ.');return;}
                values[selected]=letter;say('جرّب حرفًا آخر.');paint();return;
            }
            values[selected]=letter;
            if(learning){
                say(!marks(letter)&&marks(q.cells[selected])?'حرف صحيح. لاحظ الجنكم في الإجابة.':'حرف صحيح.');
                if(!celebrated&&complete())celebrate();else if(!wasCorrect)sound('correct');
            }
            next();paint();focus();
        }
        function mark(){if(!writable()||!editable(selected))return;markPending=!markPending;keyboard?.setPending(markPending);say(markPending?'اكتب الحرف الذي عليه الجنكم.':'تم إلغاء الجنكم.');}
        function erase(){if(!writable()||!editable(selected))return;if(markPending){markPending=false;keyboard?.setPending(false);}else if(marks(values[selected]||'')){values[selected]=base(values[selected]);}else delete values[selected];paint();focus();}
        const keyboard=arabic?null:window.CopticKeyboard.mount(keyboardHost,{onCharacter:enter,onMark:mark,onDelete:erase,onClose:()=>{dock.hidden=true;resize();}});
        const soundToggle=make('button',null,'btn btn-outline-secondary btn-sm');soundToggle.type='button';
        function updateSound(){soundToggle.textContent=AudioContextClass?(soundEnabled?'الصوت: مفعّل':'الصوت: مكتوم'):'الصوت غير متاح';soundToggle.setAttribute('aria-label',soundEnabled?'كتم الصوت':'تشغيل الصوت');soundToggle.setAttribute('aria-pressed',String(soundEnabled));soundToggle.disabled=!AudioContextClass;if(testSound){testSound.textContent=soundEnabled?'جرّب الصوت':'تشغيل الصوت وتجربته';testSound.disabled=!AudioContextClass;}}
        function saveSound(){try{localStorage.setItem('el-crossword-sound',soundEnabled?'on':'off');}catch(_){}updateSound();}
        soundToggle.addEventListener('click',()=>{soundEnabled=!soundEnabled;stopSounds();audioStatus.textContent='';saveSound();if(soundEnabled)primeAudio();},{signal});
        if(arabic)controls.append(soundToggle);else keyboardHost.querySelector('.el-writing__keyboard-tools').append(soundToggle);
        const xs=cells.map(p=>Number(p.split(',')[0])),ys=cells.map(p=>Number(p.split(',')[1])),minX=Math.min(...xs),minY=Math.min(...ys);
        board.style.gridTemplateColumns=`repeat(${Math.max(...xs)-minX+1},var(--el-crossword-cell))`;
        board.style.gridTemplateRows=`repeat(${Math.max(...ys)-minY+1},var(--el-crossword-cell))`;
        const starts=new Map(q.words.map(w=>[w.cells[0],w.number]));
        for(const p of cells){
            const [x,y]=p.split(',').map(Number),b=make(arabic?'div':'button',null,'el-lesson-crossword__cell border rounded');
            if(!arabic)b.type='button';
            b.lang=arabic?'ar':'cop';b.dataset.position=p;b.style.gridColumn=String(x-minX+1);b.style.gridRow=String(y-minY+1);
            const number=make('small',starts.has(p)?String(starts.get(p)):'');number.setAttribute('aria-hidden','true');
            const text=make(arabic?'input':'span');
            if(arabic){
                text.type='text';text.dir='rtl';text.dataset.position=p;text.autocomplete='off';text.spellcheck=false;
                text.addEventListener('focus',()=>{if(selected!==p)choose(p);text.select();},{signal});
                text.addEventListener('input',event=>{
                    if(event.isComposing||!writable()||!editable(p))return;
                    if(selected!==p)choose(p);
                    const letter=arabicLetter(text.value).slice(-1);
                    if(!letter){delete values[p];paint();return;}
                    if(/^[\u0621-\u063a\u0641-\u064a]$/u.test(letter))enter(letter);else paint();
                },{signal});
                text.addEventListener('click',()=>{choose(p,true);text.select();},{signal});
            }else b.addEventListener('click',()=>{choose(p,true);if(writable()){dock.hidden=false;resize();}focus();},{signal});
            b.append(number,text);board.append(b);inputs.set(p,b);
        }
        for(const direction of ['across','down']){clues.append(make('h4',direction==='across'?'أفقي':'رأسي','h6 mt-3'));for(const w of q.words.filter(w=>w.direction===direction)){const b=make('button',`${w.number}. ${w.clue}`,'btn btn-outline-primary d-block w-100 text-end mb-2');b.type='button';b.addEventListener('click',()=>{active=w;choose(w.cells.find(editable)||w.cells[0]);focus();},{signal});clues.append(b);clueButtons.set(w.id,b);}}
        if(practice&&q.support==='bank'){const bank=make('p',q.words.map(w=>w.answer).sort((a,b)=>a.localeCompare(b)).join(' · '),arabic?'border rounded p-3':'el-writing__cop border rounded p-3');bank.dir=arabic?'rtl':'ltr';bank.lang=arabic?'ar':'cop';root.insertBefore(bank,layout);}
        function button(text,action,cls='btn btn-outline-primary'){const b=make('button',text,cls);b.type='button';b.addEventListener('click',action,{signal});controls.append(b);return b;}
        const showKeyboard=arabic?null:button('لوحة الحروف',()=>{dock.hidden=!dock.hidden;resize();});
        const testSound=practice?button('جرّب الصوت',()=>{if(!soundEnabled){soundEnabled=true;saveSound();}sound('test');},'btn btn-outline-secondary'):null;
        updateSound();
        const audioTools=make('div',null,'d-flex gap-2 flex-wrap align-items-center mb-3');
        if(testSound)audioTools.append(testSound);
        audioTools.append(audioStatus);root.insertBefore(audioTools,status);
        const submit=practice?null:button('تسليم الاختبار',send,'btn btn-primary');
        const refresh=button('تحديث الاختبار والمحاولات',()=>{try{sessionStorage.removeItem(key);}catch(_){}reload();});refresh.hidden=true;
        const again=button(practice?'ابدأ من جديد':'محاولة جديدة',()=>{if(practice){stopSounds();clearCelebration();celebrated=false;for(const p of cells)delete values[p];Object.assign(values,prefills);say('');paint();}else reload();});again.hidden=!practice;
        const practise=button('تدرّب على التصحيح',()=>{correction=true;q.cells={...prefills};for(const w of q.words){const f=result.feedback.find(f=>f.word_id===w.id);glyphs(f.expected).forEach((c,i)=>q.cells[w.cells[i]]=c);}practise.hidden=true;say('تدريب فقط؛ نتيجتك المحفوظة ثابتة.');paint();});practise.hidden=true;
        if(!practice){const history=make('a','اختباراتي','btn btn-outline-primary');history.href='/elearning/#my-quizzes';controls.append(history);}
        function paint(){
            completion.hidden=!(practice||correction)||!celebrated||!complete();
            activeClue.textContent=`${active.number} · ${active.direction==='across'?'أفقي':'رأسي'}: ${active.clue}`;
            for(const [p,b]of inputs){const control=arabic?b.lastChild:b;if(arabic){control.value=values[p]||'';control.readOnly=!writable()||!editable(p);}else b.lastChild.textContent=values[p]||'·';control.tabIndex=p===selected?0:-1;b.dataset.active=String(active.cells.includes(p));b.dataset.selected=String(p===selected);b.dataset.prefilled=String(!editable(p));
                b.dataset.state=(practice||correction)&&values[p]?(correct(values[p],p)?'correct':'retry'):'';
                control.setAttribute('aria-label',`${q.words.filter(w=>w.cells.includes(p)).map(w=>`${w.number} ${w.direction==='across'?'أفقي':'رأسي'}`).join(' / ')}: ${values[p]||'فارغ'}${!editable(p)?'، حرف معطى':''}${b.dataset.state==='retry'?'، جرّب مرة أخرى':''}`);control.setAttribute('aria-current',String(p===selected));}
            for(const w of q.words)clueButtons.get(w.id).setAttribute('aria-current',String(w===active));
            status.textContent=`المربعات المكتوبة: ${cells.filter(p=>values[p]).length} / ${cells.length}`+(practice?'':` · متبقي ${q.attempts_remaining} من ${q.max_attempts} محاولات`);
            if(submit){submit.disabled=busy||(!pending&&(!!result||q.attempts_remaining===0||cells.some(p=>!values[p])));submit.textContent=pending?'تأكيد الإرسال السابق':'تسليم الاختبار';}
            if(showKeyboard)showKeyboard.disabled=!writable();root.setAttribute('aria-busy',String(busy));
        }
        function answerLine(label,value){const p=make('p',label),cop=make('bdi',value,arabic?'':'el-writing__cop');cop.dir=arabic?'rtl':'ltr';cop.lang=arabic?'ar':'cop';p.append(cop);return p;}
        function showResult(r){result=JSON.parse(JSON.stringify(r));Object.freeze(result);Object.assign(values,r.submitted_grid);pending=null;correction=false;dock.hidden=true;resize();
            results.replaceChildren(make('h4',`النتيجة المحفوظة: ${Number(r.score_percentage).toFixed(1)}٪`,'h5'),make('p',`${r.correct_words} / ${r.total_words} كلمات صحيحة · دقة الحروف: ${Number(r.letter_accuracy).toFixed(1)}٪`));
            for(const f of r.feedback){const item=make('div',null,'border rounded p-3 mb-2');item.append(make('p',f.clue,'fw-bold'),make('p',f.correct?'صحيحة ✓':'راجع الإجابة'),answerLine('إجابتك: ',f.submitted),answerLine('الإجابة: ',f.expected));if(!f.scored)item.append(make('p','الكلمة المعطاة بالكامل لا تدخل في الدرجة.'));results.append(item);}
            if(r.missing_marks)results.append(make('p','لاحظ الجنكم في الإجابات؛ لا توجد درجات مخصومة بسبب الجنكم الناقص.'));
            again.hidden=q.attempts_remaining<1;practise.hidden=false;say('تم حفظ إجاباتك ودرجتك. التدريب على التصحيح لا يغيّر النتيجة.');paint();
            window.ElearningQuizCelebration.saved(root,r);
        }
        function send(){
            if(busy||result)return;
            if(!pending){if(q.attempts_remaining<1||cells.some(p=>!values[p]))return;pending={quiz_id:q.id,user_id:q.user_id,quiz_version:q.version,submission_id:crypto.randomUUID(),answers:Object.fromEntries(cells.filter(editable).map(p=>[p,values[p]]))};}
            try{sessionStorage.setItem(key,JSON.stringify(pending));}catch(_){}
            busy=true;dock.hidden=true;resize();paint();say('بنحفظ إجاباتك...');
            window.ElearningApi.postJson('/api/index.php/elearning/submit_quiz',pending).then(r=>{if(signal.aborted)return;q.attempts_remaining=r.attempts_remaining;q.attempts_used=r.attempts_used;try{sessionStorage.removeItem(key);}catch(_){}busy=false;
                if(r.crossword){mount(host,{...r.crossword,user_id:q.user_id,attempts_remaining:r.attempts_remaining,attempts_used:r.attempts_used,max_attempts:q.max_attempts},{reload,restored:r});return;}showResult(r);
            }).catch(e=>{if(signal.aborted)return;busy=false;refresh.hidden=![400,409].includes(e.status);say([400,401,403,404,409].includes(e.status)?'حالة الحساب أو الاختبار اتغيّرت. راجع اختباراتي ثم حدّث الاختبار والمحاولات، أو أكّد الإرسال السابق.':'تعذّر تأكيد الحفظ. اضغط تأكيد الإرسال السابق بنفس الإجابات؛ لن تُحسب محاولة إضافية.');paint();});
        }
        root.addEventListener('keydown',e=>{if(!inputs.has(e.target.dataset.position)||e.ctrlKey||e.metaKey||e.altKey)return;const delta={ArrowLeft:[-1,0],ArrowRight:[1,0],ArrowUp:[0,-1],ArrowDown:[0,1]}[e.key];if(delta){e.preventDefault();const [x,y]=selected.split(',').map(Number),p=`${x+delta[0]},${y+delta[1]}`;if(inputs.has(p)){choose(p);focus();}return;}
            if(arabic)return;
            if(['Backspace','Delete'].includes(e.key)){e.preventDefault();erase();return;}if(e.key==='Escape'){dock.hidden=true;resize();return;}const c=window.CopticKeyboard.translate(e.key);if(c&&!e.repeat){e.preventDefault();if(c==='̀')mark();else enter(c);}
        },{signal});
        function resize(){const height=dock.hidden?0:dock.getBoundingClientRect().height;space.style.height=height?`${height+16}px`:'0';root.style.setProperty('--el-crossword-dock',`${height}px`);}
        const observer=new ResizeObserver(resize);observer.observe(dock);
        const visibility=new IntersectionObserver(entries=>{if(!entries[0].isIntersecting){dock.hidden=true;resize();}});visibility.observe(root);
        document.addEventListener('visibilitychange',()=>{if(document.hidden){stopSounds();clearCelebration();}},{signal});
        const navigation=practice&&document.querySelector('[data-crossword-nav]'),lessonPanel=document.getElementById('lesson'),practicePanel=document.getElementById('crossword');
        const hasViews=navigation&&lessonPanel&&practicePanel&&practicePanel.contains(host);
        const reader=root.closest('.el-reader-wrap');
        if(hasViews){
            const links=[...navigation.querySelectorAll('a[aria-controls]')];
            function showView(focus=false){
                const fragment=location.hash,solving=fragment==='#crossword'||fragment==='#el-crossword-practice';
                lessonPanel.hidden=solving;practicePanel.hidden=!solving;
                if(reader)reader.dataset.elCrosswordActive=String(solving);
                links.forEach(link=>{const selected=link.hash===(solving?'#crossword':'#lesson');link.classList.toggle('btn-primary',selected);link.classList.toggle('btn-outline-primary',!selected);if(selected)link.setAttribute('aria-current','page');else link.removeAttribute('aria-current');});
                if(!solving){dock.hidden=true;stopSounds();clearCelebration();resize();}
                if(!focus)return;
                let target;
                if(fragment&&!['#lesson','#crossword','#el-crossword-practice'].includes(fragment)){
                    try{target=document.getElementById(decodeURIComponent(fragment.slice(1)));}catch(_){}
                }
                const panel=solving?practicePanel:lessonPanel,heading=target?.getClientRects().length?target:panel;
                if(!heading.hasAttribute('tabindex'))heading.tabIndex=-1;
                heading.focus({preventScroll:true});
                const anchor=heading===panel?navigation:heading;
                const header=document.querySelector('body > header .fixed-top')||document.querySelector('body > header .navbar');
                const top=Math.max(0,header?.getBoundingClientRect().bottom||0)+12;
                window.scrollTo({top:Math.max(0,scrollY+anchor.getBoundingClientRect().top-top),behavior:'instant'});
            }
            links.forEach(link=>link.addEventListener('click',event=>{
                if(event.button!==0||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;
                event.preventDefault();
                if(location.hash===link.hash)showView(true);else location.hash=link.hash;
            },{signal}));
            window.addEventListener('hashchange',()=>showView(true),{signal});
            navigation.hidden=false;showView(['#lesson','#crossword','#el-crossword-practice'].includes(location.hash));
        }
        current={host,pause(){dock.hidden=true;resize();stopSounds();clearCelebration();},destroy(){abort.abort();stopSounds();clearCelebration();if(audioContext)audioContext.close().catch(()=>{});observer.disconnect();visibility.disconnect();keyboard?.destroy();if(hasViews){navigation.hidden=true;lessonPanel.hidden=false;practicePanel.hidden=false;if(reader)delete reader.dataset.elCrosswordActive;}}};
        if(pending){say(pending.quiz_version!==q.version?'نسخة الاختبار اتغيّرت. أكّد الإرسال السابق أولًا للتحقق من حفظ محاولتك الأصلية.':'في إرسال لسه بنتأكد منه. اضغط تأكيد الإرسال السابق.');}
        choose(active.cells.find(editable)||selected);paint();
        if(restored)showResult(restored);
    }
    window.ElearningCrossword={mount,pause(host){if(current?.host===host)current.pause();},unmount(host){if(current?.host===host){current.destroy();current=null;}}};
    const host=document.getElementById('el-crossword-practice'),data=document.getElementById('el-crossword-practice-data');
    if(host&&data)mount(host,JSON.parse(data.textContent),{practice:true});
})();
