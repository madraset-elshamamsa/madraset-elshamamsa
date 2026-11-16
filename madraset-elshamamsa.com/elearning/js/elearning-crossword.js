import {buildCrossword, letters, validateWorksheet} from './elearning-workbook.js';

const JENKIM='̀';
const identity=text=>text.normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();
const marks=text=>[...text.normalize('NFD')].filter(c=>/\p{M}/u.test(c)).sort().join('');
const position=(entry,index)=>`${entry.x+(entry.direction==='across'?index*(entry.rtl?-1:1):0)},${entry.y+(entry.direction==='down'?index:0)}`;
const arabicIdentity=text=>text.normalize('NFC').replace(/[\u0640\u064b-\u0652\u0670]/gu,'');

export function normalizeActivity(value) {
    if(!value||typeof value!=='object'||value.version!==1)throw new Error('ملف النشاط غير مدعوم.');
    const subject=value.subject??'coptic';if(!['coptic','taqs'].includes(subject))throw new Error('المادة غير صالحة.');
    for(const [field,max]of [['title',120],['lesson',160],['instructions',350]])if(typeof value[field]!=='string'||!value[field].trim()||value[field].length>max)throw new Error('راجع طول العنوان والدرس والتعليمات.');
    if(!['L3','L4','L5'].includes(value.level)||!['bank','word-bank','initial','none'].includes(value.support))throw new Error('المستوى أو المساعدة غير صالح.');
    const spelling=subject==='taqs'&&['final-ta','alef'].includes(value.spelling)?value.spelling:null;
    if(!Array.isArray(value.entries)||value.entries.length<2||value.entries.length>12)throw new Error('استخدم من كلمتين إلى ١٢ كلمة.');
    const entries=value.entries.map(e=>{
        if(!e||typeof e.answer!=='string'||e.answer.length>120||typeof e.clue!=='string'||!e.clue.trim()||e.clue.length>150||typeof e.source!=='string'||!e.source.trim()||e.source.length>180)throw new Error('كل إجابة تحتاج تلميحًا ومصدرًا قصيرين.');
        const answer=subject==='taqs'?arabicIdentity(e.answer).trim():e.answer.trim().normalize('NFC');
        const entry={answer,clue:e.clue.trim(),source:e.source.trim()};
        if(subject==='taqs'&&e.aliases!==undefined){
            if(!Array.isArray(e.aliases)||e.aliases.length>4||e.aliases.some(alias=>typeof alias!=='string'||alias.length>120||
                !/^[\u0621-\u063a\u0641-\u064a\s]+$/u.test(arabicIdentity(alias))||letters(arabicIdentity(alias)).length!==letters(answer).length))throw new Error('راجع تهجئات الإجابة البديلة.');
            entry.aliases=e.aliases.map(arabicIdentity);
        }
        return entry;
    });
    if(subject==='coptic')validateWorksheet({...value,entries});
    else {
        for(const e of entries)if(!/^[\u0621-\u063a\u0641-\u064a\s]+$/u.test(e.answer)||letters(e.answer).length<2||letters(e.answer).length>20)throw new Error('اكتب إجابات عربية من حرفين إلى ٢٠ حرفًا.');
        if(new Set(entries.map(e=>letters(e.answer).join(''))).size!==entries.length)throw new Error('يوجد جواب مكرر.');
    }
    if(value.letterHints!==undefined&&(!Array.isArray(value.letterHints)||value.letterHints.length>240))throw new Error('اختيارات الحروف غير صالحة.');
    const letterHints=[];
    for(const h of value.letterHints??[]) {
        if(!h||typeof h.answer!=='string'||!Number.isInteger(h.index)||h.index<0||h.index>=20)throw new Error('اختيارات الحروف غير صالحة.');
        const answer=subject==='taqs'?arabicIdentity(h.answer).trim():h.answer.trim().normalize('NFC');
        if(entries.some(e=>e.answer===answer&&h.index<letters(answer).length)&&!letterHints.some(p=>p.answer===answer&&p.index===h.index))letterHints.push({answer,index:h.index});
    }
    return {version:1,subject,level:value.level,title:value.title.trim(),lesson:value.lesson.trim(),instructions:value.instructions.trim(),support:value.support,spelling,dense:value.dense===true,source:typeof value.source==='string'?value.source.slice(0,300):entries[0].source,entries,letterHints};
}

export function selectedHints(puzzle,hints) {
    const positions=new Set();for(const hint of hints){const e=puzzle.entries.find(e=>e.answer===hint.answer);if(e&&hint.index<e.cells.length)positions.add(position(e,hint.index));}return positions;
}

export function buildPracticeCrossword(definition) {
    if(definition.subject!=='taqs')return buildCrossword(validateWorksheet(definition).entries);
    if(!Array.isArray(definition.entries)||definition.entries.length<2||definition.entries.length>12)throw new Error('استخدم من كلمتين إلى ١٢ كلمة.');
    const entries=definition.entries.map(e=>{
        if(!e||typeof e.answer!=='string'||typeof e.clue!=='string'||!e.clue.trim()||!e.source)throw new Error('كل إجابة تحتاج تلميحًا ومصدرًا.');
        const answer=arabicIdentity(e.answer).trim();
        if(!/^[\u0621-\u063a\u0641-\u064a\s]+$/u.test(answer)||letters(answer).length<2||letters(answer).length>20)throw new Error('اكتب إجابة عربية من حرفين إلى ٢٠ حرفًا.');
        const glyphs=letters(answer), alternatives=(e.aliases??[]).map(letters);
        const accepted=glyphs.map((glyph,index)=>{
            const variants=new Set([glyph,...alternatives.map(alias=>alias[index])]);
            if(definition.spelling==='final-ta'&&index===glyphs.length-1&&['ة','ه'].includes(glyph)){variants.add('ة');variants.add('ه');}
            if(definition.spelling==='alef'&&['ا','أ','إ'].includes(glyph))['ا','أ','إ'].forEach(letter=>variants.add(letter));
            return [...variants];
        });
        return {...e,answer,accepted,variantPositions:accepted.flatMap((variants,index)=>variants.length>1?[index]:[])};
    });
    if(new Set(entries.map(e=>letters(e.answer).join(''))).size!==entries.length)throw new Error('يوجد جواب مكرر.');
    const puzzle=buildCrossword(entries,{preferCrossings:definition.dense===true}),b=puzzle.bounds;
    puzzle.grid=new Map([...puzzle.grid].map(([p,c])=>{const [x,y]=p.split(',').map(Number);return [`${-x},${y}`,c];}));
    puzzle.bounds={minX:-b.maxX,maxX:-b.minX,minY:b.minY,maxY:b.maxY};
    puzzle.entries.forEach(e=>{e.x=-e.x;e.rtl=true;});puzzle.subject='taqs';
    const starts=[...new Set(puzzle.entries.map(e=>position(e,0)))].sort((a,b)=>{const [ax,ay]=a.split(',').map(Number),[bx,by]=b.split(',').map(Number);return ay-by||bx-ax;});
    puzzle.entries.forEach(e=>{e.number=starts.indexOf(position(e,0))+1;});puzzle.entries.sort((a,b)=>a.number-b.number);
    puzzle.accepted=new Map();
    for(const e of puzzle.entries)for(const i of e.variantPositions)puzzle.accepted.set(position(e,i),e.accepted[i]);
    return puzzle;
}

export function createAttempt(puzzle) {
    const arabic=puzzle.subject==='taqs',compare=arabic?arabicIdentity:identity;
    const values=new Map([...puzzle.grid.keys()].map(p=>[p,''])),revealed=new Set();
    const positions=entry=>entry.cells.map((_,i)=>position(entry,i));
    const accepts=(p,value)=>{
        const expected=puzzle.grid.get(p)?.letter;
        if(!expected)return false;
        const typed=compare(value),variants=puzzle.accepted?.get(p);
        return variants?variants.includes(typed):typed===compare(expected);
    };
    function result(entry) {
        const missing=[],wrong=[],missingMarks=[],extraMarks=[];
        positions(entry).forEach((p,i)=>{
            const value=values.get(p),expected=entry.cells[i];
            if(!value)missing.push(i);
            else if(!accepts(p,value))wrong.push(i);
            else if(!arabic&&marks(value)!==marks(expected)) {
                if(!marks(value) && marks(expected))missingMarks.push(i);
                else extraMarks.push(i);
            }
        });
        return {missing,wrong,missingMarks,extraMarks,solved:!missing.length&&!wrong.length&&!extraMarks.length};
    }
    return {
        values,revealed,positions,result,accepts,
        tryLetter(p,value) {
            const before=values.get(p),expected=puzzle.grid.get(p)?.letter;
            if(!expected)return {correct:false};
            const correct=accepts(p,value);
            if(!correct&&before&&accepts(p,before))return {correct:false};
            this.enter(p,value);
            return {correct,markIssue:correct&&!arabic&&marks(value)!==marks(expected)};
        },
        enter(p,value) {
            if(!values.has(p)||revealed.has(p))return;
            const cells=letters(arabic?arabicIdentity(value):value);
            if(cells.length===1 && (arabic?/^[\u0621-\u063a\u0641-\u064a]$/u:/^[\u03e2-\u03ef\u2c80-\u2ce3][\u0300-\u036f\u2cef-\u2cf1]*$/u).test(cells[0])) values.set(p,cells[0]);
        },
        clear(p) {if(values.has(p)&&!revealed.has(p))values.set(p,'');},
        reveal(p) {if(puzzle.grid.has(p)){values.set(p,puzzle.grid.get(p).letter);revealed.add(p);}},
        complete:()=>puzzle.entries.every(e=>result(e).solved),
        missingMarks:()=>arabic?0:[...puzzle.grid].filter(([p,c])=>values.get(p)&&identity(values.get(p))===identity(c.letter)&&!marks(values.get(p))&&marks(c.letter)).length,
        reset(){for(const p of values.keys())values.set(p,'');revealed.clear();},
    };
}

if(typeof document!=='undefined' && document.getElementById('crossword-app'))mount();

function mount() {
    const $=id=>document.getElementById(`cw-${id}`),root=$('example').closest('main');
    const definitions=JSON.parse($('examples').textContent);
    const make=(tag,classes,text)=>{const node=document.createElement(tag);node.className=classes;if(text)node.textContent=text;return node;};
    let definition,puzzle,attempt,active,selected=0,pending=false,hasChecked=false,keyboard,composing=false;
    let gridInputs=new Map(),clueButtons=new Map(),retries=new Set();
    let mode='practice',editorDirty=false,configChanged=false,unsavedConfig=false;
    const arabic=()=>definition?.subject==='taqs';
    const authorMode=()=>mode!=='practice';
    const say=message=>{$('feedback').textContent=message;};
    const setPending=value=>{pending=value;keyboard.setPending(value);$('pending').hidden=!value;};
    const focusedInput=()=>gridInputs.get(position(active,selected));
    function authorStatus(text){$('author-status').textContent=text;}
    function presetPositions(){return selectedHints(puzzle,definition.letterHints??[]);}
    function resetAttempt(){attempt=createAttempt(puzzle);for(const p of presetPositions())attempt.reveal(p);retries.clear();hasChecked=false;}
    function addEditorEntry(entry={answer:'',clue:'',source:definition.source}) {
        if($('edit-entries').children.length>=12){authorStatus('الحد الأقصى ١٢ إجابة.');return;}
        const row=make('fieldset','border rounded p-3 mb-3');row.append(make('legend','float-none w-auto fs-6 px-1','إجابة وتلميح'));
        for(const [field,label,max]of [['answer','الإجابة',120],['clue','التلميح',150],['source','مصدر الإجابة',180]]){
            const id=`cw-${crypto.randomUUID()}`,input=make('input',`form-control mb-2${field==='answer'&&!arabic()?' cw-coptic':''}`),title=make('label','form-label small',label);
            input.id=id;title.htmlFor=id;input.value=entry[field];input.dataset.field=field;input.maxLength=max;input.required=true;if(field==='answer'){input.dir=arabic()?'rtl':'ltr';input.lang=arabic()?'ar':'cop';input.spellcheck=false;}row.append(title,input);
        }
        const remove=make('button','btn btn-link btn-sm text-danger','حذف الإجابة');remove.type='button';remove.addEventListener('click',()=>{row.remove();markEditorDirty();});row.append(remove);$('edit-entries').append(row);
    }
    function fillEditor(){for(const field of ['title','lesson','instructions','support'])$(`edit-${field}`).value=definition[field];$('edit-entries').replaceChildren();definition.entries.forEach(addEditorEntry);editorDirty=false;}
    function markEditorDirty(){editorDirty=true;unsavedConfig=true;authorStatus('طبّق التعديلات لإعادة بناء الشبكة قبل الحفظ أو الرجوع للتدريب.');}
    function readEditor(){
        const entries=[...$('edit-entries').children].map(row=>{
            const entry=Object.fromEntries([...row.querySelectorAll('input')].map(input=>[input.dataset.field,input.value]));
            const existing=definition.entries.find(item=>item.answer===entry.answer.trim());
            return {...entry,aliases:existing?.aliases};
        });
        return normalizeActivity({...definition,title:$('edit-title').value,lesson:$('edit-lesson').value,instructions:$('edit-instructions').value,support:$('edit-support').value,entries});
    }
    function togglePrefill(p){
        if(editorDirty){authorStatus('طبّق تعديلات الإجابات أولًا.');return;}
        const positions=presetPositions();
        if(positions.has(p))definition.letterHints=definition.letterHints.filter(h=>!selectedHints(puzzle,[h]).has(p));
        else {const e=puzzle.entries.find(e=>attempt.positions(e).includes(p));definition.letterHints.push({answer:e.answer,index:attempt.positions(e).indexOf(p)});}
        configChanged=true;unsavedConfig=true;paint();authorStatus(`${presetPositions().size} حروف مختارة للمتعلّم. احفظ الجولة للاحتفاظ بها.`);
    }
    function changeMode(next){
        if(editorDirty){$('mode').value=mode;authorStatus('طبّق التعديلات أولًا.');return;}
        mode=next;setPending(false);$('author').hidden=!authorMode();$('dock').hidden=authorMode();
        if(!authorMode()&&configChanged){resetAttempt();configChanged=false;}
        paint();if(authorMode())authorStatus(mode==='key'?'مفتاح الإجابة؛ عرض الإجابات لا يغيّر محاولة المتعلّم.':`اضغط المربعات أو استخدم Enter / مسافة لتبديل الحروف الظاهرة. المختار: ${presetPositions().size}`);
        resizeDock();$('mode').scrollIntoView({block:'start',behavior:'instant'});
    }
    function downloadDefinition(){
        if(editorDirty){authorStatus('طبّق التعديلات قبل الحفظ.');return;}
        const value=normalizeActivity(definition),url=URL.createObjectURL(new Blob([JSON.stringify(value,null,2)],{type:'application/json'})),a=document.createElement('a');a.href=url;a.download=`A15-${value.subject}-${value.level}.json`;a.click();setTimeout(()=>URL.revokeObjectURL(url),2000);unsavedConfig=false;authorStatus('تم حفظ إعداد النشاط والحروف المختارة.');
    }
    function keepCellVisible() {
        const input=focusedInput();if(!input)return;
        // Scroll only enough to expose the selected square, never to a word editor.
        input.scrollIntoView({block:'nearest',inline:'nearest',behavior:'instant'});
        const box=input.getBoundingClientRect(),dock=$('dock').getBoundingClientRect();
        if(box.bottom>dock.top-8)window.scrollBy({top:box.bottom-dock.top+8,behavior:'instant'});
    }
    function focusCell(ensure=false) {
        focusedInput()?.focus({preventScroll:true});if(ensure)keepCellVisible();
    }
    function select(index,focus=false) {
        selected=Math.max(0,Math.min(index,active.cells.length-1));setPending(false);paint();if(focus)focusCell();
    }
    function receiveText(input,text) {
        if(composing||authorMode())return;
        const clusters=letters(arabic()?arabicIdentity(text):text);
        // Native text, IME commits and pasted words all use the same shared cells.
        let accepted=false;
        for(const cluster of clusters){
            const valid=arabic()?/^[\u0621-\u063a\u0641-\u064a]$/u.test(cluster):/^[\u03e2-\u03ef\u2c80-\u2ce3][\u0300-\u036f]*$/u.test(cluster);
            if(!valid)continue;const atEnd=selected===active.cells.length-1;const correct=onCharacter(cluster,false);accepted=true;if(!correct||atEnd)break;
        }
        paint();if(accepted)focusCell();else say(arabic()?'اكتب حرفًا عربيًا.':'اكتب حرفًا قبطيًا.');
    }
    function attachInput(input,selectInput) {
        let compositionCommit=false;
        input.type='text';input.autocomplete='off';input.spellcheck=false;input.setAttribute('autocapitalize','off');
        input.readOnly=!arabic();input.lang=arabic()?'ar':'cop';input.dir=arabic()?'rtl':'ltr';
        input.addEventListener('click',()=>{selectInput(true);input.select();});
        input.addEventListener('focus',()=>{selectInput(false);input.select();});
        input.addEventListener('compositionstart',()=>{composing=true;compositionCommit=false;});
        input.addEventListener('compositionend',()=>{composing=false;compositionCommit=true;receiveText(input,input.value);setTimeout(()=>{compositionCommit=false;},0);});
        input.addEventListener('input',event=>{if(compositionCommit){compositionCommit=false;return;}if(event.isComposing||composing)return;if(event.inputType?.startsWith('delete')){onDelete();return;}receiveText(input,input.value);});
        input.addEventListener('paste',event=>{
            if(!arabic()) {event.preventDefault();receiveText(input,event.clipboardData.getData('text'));}
        });
    }
    function selectEntry(entry,index=0) {
        active=entry;selected=index;setPending(false);$('dock-clue').textContent=`${entry.number} · ${entry.direction==='across'?'أفقي':'رأسي'}: ${entry.clue}`;
        $('bank').replaceChildren();$('bank-panel').hidden=!['bank','word-bank'].includes(definition.support);
        $('bank-label').textContent=definition.support==='word-bank'?'اختَر الإجابة من الكلمات دي:':'حروف مساعدة للإجابة المحددة، بترتيب مختلف:';
        $('bank').dir=definition.support==='word-bank'?'rtl':'ltr';
        if(definition.support==='word-bank')for(const word of definition.entries.map(item=>item.answer).sort())$('bank').append(make('span','badge rounded-pill text-bg-light border',word));
        if(definition.support==='bank') {
            const bank=[...new Set(entry.cells.map(c=>arabic()?arabicIdentity(c):identity(c)))].sort();
            for(const letter of bank){const button=make('button',`btn btn-outline-primary ${arabic()?'cw-arabic':'cw-coptic'}`,letter);button.type='button';button.setAttribute('aria-label',letter);button.addEventListener('click',()=>onCharacter(letter));$('bank').append(button);}
        }
        paint();
    }
    function stateFor(p) {
        if(retries.has(p))return 'retry';
        const value=attempt.values.get(p);if(!value)return '';
        const expected=puzzle.grid.get(p).letter;
        return (arabic()?attempt.accepts(p,value):identity(value)===identity(expected)&&(!marks(value)||marks(value)===marks(expected)))?'correct':'retry';
    }
    function paint() {
        if(!active)return;
        const positions=attempt.positions(active),selectedPosition=positions[selected];
        for(const [p,input]of gridInputs) {
            const prefilled=presetPositions().has(p);
            input.type=mode==='hints'?'button':'text';
            input.value=authorMode()?puzzle.grid.get(p).letter:pending&&p===selectedPosition?'◌̀':attempt.values.get(p);
            input.readOnly=authorMode()||!arabic()||attempt.revealed.has(p);
            input.setAttribute('role',mode==='hints'?'button':'textbox');if(mode==='hints')input.setAttribute('aria-pressed',String(prefilled));else input.removeAttribute('aria-pressed');
            input.dataset.prefilled=String(authorMode()&&prefilled);input.dataset.active=String(positions.includes(p));input.dataset.state=authorMode()?'':stateFor(p);input.tabIndex=p===selectedPosition?0:-1;
            input.setAttribute('aria-current',String(p===selectedPosition));
            input.setAttribute('aria-label',`${puzzle.entries.filter(e=>attempt.positions(e).includes(p)).map(e=>`${e.number} ${e.direction==='across'?'أفقي':'رأسي'}`).join(' / ')}: ${input.value||'فارغ'}${authorMode()?(prefilled?'، حرف ظاهر للمتعلّم':'، مخفي عن المتعلّم'):attempt.revealed.has(p)?'، حرف مساعدة ثابت':''}`);
        }
        for(const [index,button]of clueButtons){const entry=puzzle.entries.find(e=>e.index===index);button.setAttribute('aria-current',String(index===active.index));const status=button.querySelector('[data-clue-status]');status.textContent=authorMode()?entry.answer:attempt.result(entry).solved?' ✓':'';status.className=authorMode()?`cw-key-answer${arabic()?'':' cw-coptic'}`:'';status.dir=arabic()?'rtl':'ltr';}
        const solved=puzzle.entries.filter(e=>attempt.result(e).solved).length;
        $('progress').textContent=`الكلمات المكتملة: ${solved} / ${puzzle.entries.length} · حروف المساعدة: ${attempt.revealed.size}`;
        $('complete').hidden=authorMode()||!(hasChecked&&attempt.complete());
        if(!$('complete').hidden){const missing=attempt.missingMarks();$('complete-detail').textContent=`${attempt.revealed.size?`استخدمت ${attempt.revealed.size} حروف مساعدة. `:'حللت الكلمات دون كشف حروف. '}${!arabic()?(missing?`باقي ${missing} علامات جنكم تقدر تضيفها. `:'الجنكم في مكانه أيضًا. '):''}هذا تدريب وليس درجة أو إكمال درس.`;}
    }
    function invalidate(p){retries.delete(p);}
    function nextSlot(focus=true) {
        const next=attempt.positions(active).findIndex((p,i)=>i>selected&&!attempt.revealed.has(p));
        if(next>=0)selected=next;setPending(false);paint();if(focus)focusCell(true);
    }
    function onCharacter(character,focus=true) {
        if(authorMode())return false;
        const p=position(active,selected);
        if(attempt.revealed.has(p)){say('ده حرف مساعدة ثابت. اختَر مربعًا تاني.');return false;}
        const value=character+(!arabic()&&pending&&!marks(character)?JENKIM:''),result=attempt.tryLetter(p,value);hasChecked=true;invalidate(p);setPending(false);
        if(!result.correct){window.ElearningExerciseFeedback?.play(root, 'wrong');retries.add(p);paint();if(focus)focusCell();say('جرّب تاني. الحرف ده مش في المكان الصحيح.');return false;}
        if(result.markIssue&&marks(value)){window.ElearningExerciseFeedback?.play(root, 'wrong');retries.add(p);paint();if(focus)focusCell();say('الحرف صح؛ الجنكم مش مطلوب هنا. اضغط مسح لإزالة العلامة.');return false;}
        window.ElearningExerciseFeedback?.play(root, puzzle.entries.every(entry => attempt.result(entry).solved) ? 'complete' : 'correct');
        nextSlot(focus);say(result.markIssue?'صح! لاحظ الجنكم الناقص؛ تقدر ترجع تضيفه.':'صح! نكمّل الحرف اللي بعده.');return true;
    }
    function onMark() {
        if(authorMode())return;
        const p=position(active,selected),value=attempt.values.get(p);if(attempt.revealed.has(p)){say('حرف المساعدة وعلامته ثابتان.');return;}
        if(value){invalidate(p);attempt.enter(p,identity(value)+(marks(value)?'':JENKIM));setPending(false);}else setPending(!pending);
        paint();focusCell();say(pending?'الجنكم جاهز؛ اكتب الحرف.':stateFor(p)==='retry'?'الجنكم مش مطلوب هنا. اضغط مسح لإزالته.':'الجنكم في مكانه.');
    }
    function onDelete() {
        if(authorMode())return;
        if(pending){setPending(false);paint();return;}
        let p=position(active,selected);if(!attempt.values.get(p)&&selected>0){selected--;p=position(active,selected);}
        if(attempt.revealed.has(p)){say('حرف المساعدة ثابت حتى تبدأ من جديد.');return;}
        invalidate(p);const value=attempt.values.get(p);if(!arabic()&&marks(value))attempt.enter(p,identity(value));else attempt.clear(p);
        paint();focusCell();say('تقدر تكتب الحرف من جديد.');
    }
    function revealOne() {
        if(authorMode())return;
        const positions=attempt.positions(active),result=attempt.result(active),index=[...result.missing,...result.wrong,...result.extraMarks,...result.missingMarks].find(i=>!attempt.revealed.has(positions[i]));
        if(index===undefined){say('الإجابة مكتملة؛ اختَر تلميحًا تاني.');return;}
        invalidate(positions[index]);attempt.reveal(positions[index]);selected=index;hasChecked=true;setPending(false);paint();say(`أظهرنا الحرف ${index+1} للمساعدة.`);
    }
    function selectGrid(p,toggle=false) {
        if(mode==='hints'&&toggle){togglePrefill(p);return;}
        const options=puzzle.entries.filter(e=>attempt.positions(e).includes(p)),current=options.findIndex(e=>e.index===active?.index);
        const repeat=active&&position(active,selected)===p;
        const entry=options[current>=0?(toggle&&repeat?(current+1)%options.length:current):0];
        if(entry!==active)selectEntry(entry,attempt.positions(entry).indexOf(p));else select(attempt.positions(entry).indexOf(p));
    }
    function build(value=definitions[$('example').value],scroll=true) {
        try {
            const next=normalizeActivity(value),nextPuzzle=buildPracticeCrossword(next);
            definition=next;puzzle=nextPuzzle;resetAttempt();active=null;setPending(false);
            root.dataset.subject=arabic()?'taqs':'coptic';
            $('lesson').textContent=`${arabic()?'الطقس':'القبطي'} · ${definition.level} · ${definition.title}`;$('source').textContent=[...new Set(definition.entries.map(e=>e.source))].join('؛ ');
            $('directions').textContent=`${definition.instructions} الأفقي من ${arabic()?'اليمين لليسار':'اليسار لليمين'}، والرأسي من أعلى لأسفل. اكتب في المربع المحدد مباشرة. لا مربعات للمسافات؛ اضغط التقاطع مرة أخرى لتبديل الاتجاه.`;
            $('initials').hidden=definition.support!=='initial';$('keyboard').hidden=arabic();$('show-keyboard').hidden=arabic();$('arabic-help').hidden=!arabic();
            $('clues').replaceChildren();clueButtons=new Map();
            for(const [direction,label]of [['across','أفقي'],['down','رأسي']]){
                const list=make('div','d-flex flex-column gap-2 mb-4');$('clues').append(make('h3','h5',label),list);
                for(const entry of puzzle.entries.filter(e=>e.direction===direction)){
                    const button=make('button','btn btn-outline-primary text-start',`${entry.number}. ${entry.clue}`);button.type='button';button.dataset.entry=entry.index;
                    const state=make('bdi','');state.dataset.clueStatus='';button.append(state);button.addEventListener('click',()=>{selectEntry(entry);focusCell();});list.append(button);clueButtons.set(entry.index,button);
                }
            }
            $('grid').replaceChildren();gridInputs=new Map();const b=puzzle.bounds;$('grid').style.setProperty('--cw-columns',b.maxX-b.minX+1);
            const starts=new Map(puzzle.entries.map(e=>[position(e,0),e.number]));
            for(let y=b.minY;y<=b.maxY;y++)for(let x=b.minX;x<=b.maxX;x++){
                const p=`${x},${y}`;if(!puzzle.grid.has(p)){const block=make('span','cw-block');block.setAttribute('aria-hidden','true');$('grid').append(block);continue;}
                const tile=make('div','cw-tile'),input=make('input',`cw-cell form-control ${arabic()?'cw-arabic':'cw-coptic'}`);input.dataset.position=p;
                attachInput(input,toggle=>{if(toggle||!active||position(active,selected)!==p)selectGrid(p,toggle);});if(starts.has(p)){const number=make('small','',String(starts.get(p)));number.setAttribute('aria-hidden','true');tile.append(number);}tile.append(input);$('grid').append(tile);gridInputs.set(p,input);
            }
            selectEntry(puzzle.entries[0]);fillEditor();say('اختَر مربعًا واكتب؛ هنراجع كل حرف فورًا.');$('author').hidden=!authorMode();$('dock').hidden=authorMode();
            if(scroll)requestAnimationFrame(()=>{resizeDock();requestAnimationFrame(()=>$('mode').scrollIntoView({block:'start',behavior:'instant'}));});
            return true;
        }catch(error){authorStatus(error.message);say(error.message);return false;}
    }
    keyboard=window.CopticKeyboard.mount($('keyboard'),{onCharacter,onMark,onDelete,onClose(){ $('keyboard').hidden=true;focusCell(); }});
    $('hint').addEventListener('click',revealOne);
    $('initials').addEventListener('click',()=>{for(const entry of puzzle.entries){const p=position(entry,0);invalidate(p);attempt.reveal(p);}paint();say('أظهرنا أول حرف من كل إجابة.');});
    $('show-keyboard').addEventListener('click',()=>{$('keyboard').hidden=false;});
    $('load').addEventListener('click',()=>{if(editorDirty){authorStatus('طبّق التعديلات قبل تحميل مثال آخر.');return;}if(build()){unsavedConfig=false;configChanged=false;}});
    $('restart').addEventListener('click',()=>{if(authorMode())return;resetAttempt();selectEntry(puzzle.entries[0]);say('بدأنا محاولة جديدة بالحروف التي اختارها المعلّم.');});
    $('mode').addEventListener('change',()=>changeMode($('mode').value));
    $('author-form').addEventListener('input',markEditorDirty);$('author-form').addEventListener('change',markEditorDirty);
    $('author-form').addEventListener('submit',event=>{event.preventDefault();try{const next=readEditor();if(build(next,false)){configChanged=true;unsavedConfig=true;authorStatus('تم تطبيق التعديلات وإعادة البناء. الحروف المرتبطة بإجابات تغيّرت تُمسح تلقائيًا.');}}catch(error){authorStatus(error.message);}});
    $('add-entry').addEventListener('click',()=>{addEditorEntry();markEditorDirty();});
    $('clear-prefill').addEventListener('click',()=>{if(editorDirty){authorStatus('طبّق التعديلات أولًا.');return;}definition.letterHints=[];configChanged=true;unsavedConfig=true;paint();authorStatus('مسحنا الحروف الظاهرة؛ الإجابات في المفتاح كما هي.');});
    $('save').addEventListener('click',downloadDefinition);
    $('import').addEventListener('change',async()=>{
        const file=$('import').files[0];if(!file)return;
        const before=definition;
        try{if(editorDirty)throw new Error('طبّق التعديلات قبل فتح جولة أخرى.');if(file.size>64000)throw new Error('حجم الملف أكبر من 64 KB.');const value=normalizeActivity(JSON.parse(await file.text()));if(definition!==before||editorDirty)throw new Error('تغيّر النشاط أثناء فتح الملف؛ افتحه مرة أخرى.');if(build(value,false)){configChanged=true;unsavedConfig=false;$('example').value=value.subject==='taqs'?`taqs-${value.level}`:value.level;authorStatus('تم فتح الجولة؛ ارجع للتدريب لتجربتها.');}}
        catch(error){authorStatus(error instanceof SyntaxError?'ملف JSON غير صالح.':error.message);}finally{$('import').value='';}
    });
    window.addEventListener('beforeunload',event=>{if(unsavedConfig||editorDirty){event.preventDefault();event.returnValue='';}});
    root.addEventListener('click', event => {
        if (event.target.closest('#cw-grid [data-position]')) window.ElearningExerciseFeedback?.prime(root);
    }, true);
    root.addEventListener('keydown',event=>{
        if(event.ctrlKey||event.altKey||event.metaKey||event.isComposing||!event.target.closest('#cw-grid, #cw-keyboard, #cw-bank'))return;
        const cell=event.target.closest('[data-position]');
        if(cell&&position(active,selected)!==cell.dataset.position)selectGrid(cell.dataset.position);
        if(authorMode()&&['Enter',' '].includes(event.key)&&cell){event.preventDefault();if(mode==='hints')togglePrefill(cell.dataset.position);return;}
        if(authorMode()&&!event.key.startsWith('Arrow')&&!['Home','End'].includes(event.key))return;
        if(event.key==='Escape'){event.preventDefault();$('keyboard').hidden=true;focusCell();return;}
        if(event.key==='Enter'&&cell){event.preventDefault();selectGrid(cell.dataset.position,true);return;}
        if(cell&&event.key.startsWith('Arrow')){
            const [x,y]=cell.dataset.position.split(',').map(Number),delta={ArrowLeft:[-1,0],ArrowRight:[1,0],ArrowUp:[0,-1],ArrowDown:[0,1]}[event.key];
            if(delta){event.preventDefault();const p=`${x+delta[0]},${y+delta[1]}`;if(gridInputs.has(p)){selectGrid(p);focusCell();}}return;
        }
        if(['Home','End'].includes(event.key)){event.preventDefault();select(event.key==='Home'?0:active.cells.length-1,true);return;}
        if(event.key==='Backspace'||event.key==='Delete'){event.preventDefault();onDelete();return;}
        if(arabic())return; // Native input/composition events support Arabic phone keyboards.
        const translated=window.CopticKeyboard.translate(event.key);if(translated&&!event.repeat){event.preventDefault();if(translated===JENKIM)onMark();else onCharacter(translated);}
    });
    const resizeDock=()=>{const height=$('dock').getBoundingClientRect().height;$('dock-space').style.height=`${height+24}px`;root.style.setProperty('--cw-dock-height',`${height}px`);const v=window.visualViewport;root.style.setProperty('--cw-keyboard-offset',`${v?Math.max(0,innerHeight-v.height-v.offsetTop):0}px`);};
    new ResizeObserver(resizeDock).observe($('dock'));window.visualViewport?.addEventListener('resize',resizeDock);
    build();
}
