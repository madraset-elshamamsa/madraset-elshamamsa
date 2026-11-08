// Browser-local authoring only. Exported pure functions also support ignored checks.
const segmenter = new Intl.Segmenter('cop', {granularity: 'grapheme'});
export const letters = text => [...segmenter.segment(text.normalize('NFC').replace(/\s/gu, ''))].map(s => s.segment);
const equal = (a, b) => a.toLowerCase() === b.toLowerCase();
const key = (x, y) => `${x},${y}`;

export function validateWorksheet(value) {
    const fail = message => { throw new Error(message); };
    if (!value || typeof value !== 'object' || value.version !== 1) fail('ملف الجولة غير مدعوم.');
    for (const [field, max] of [['title',120],['lesson',160],['instructions',350]]) {
        if (typeof value[field] !== 'string' || !value[field].trim() || value[field].length > max) fail('راجع طول العنوان والدرس والتعليمات.');
    }
    if (!['L3','L4','L5'].includes(value.level) || !['bank','initial','none'].includes(value.support)) fail('المستوى أو نوع المساعدة غير صالح.');
    if (!Array.isArray(value.entries) || value.entries.length < 2 || value.entries.length > 12) fail('استخدم من كلمتين إلى ١٢ كلمة.');
    const seen = new Set();
    const entries = value.entries.map(entry => {
        if (!entry || typeof entry.answer !== 'string' || entry.answer.length > 120
            || typeof entry.clue !== 'string' || !entry.clue.trim() || entry.clue.length > 150
            || typeof entry.source !== 'string' || !entry.source.trim() || entry.source.length > 180) fail('كل إجابة تحتاج تلميحًا ومصدرًا قصيرين.');
        const answer = entry.answer.trim().normalize('NFC');
        const cells = letters(answer);
        if (cells.length < 2 || cells.length > 20 || !cells.every(c => /^[\u03e2-\u03ef\u2c80-\u2ce3][\u0300-\u036f\u2cef-\u2cf1]*$/u.test(c))) fail('اكتب إجابات قبطية فقط: من حرفين إلى ٢٠ حرفًا، مع العلامات والمسافات عند الحاجة.');
        const id = cells.join('').toLowerCase();
        if (seen.has(id)) fail('يوجد جواب مكرر في الجولة.');
        seen.add(id);
        return {answer, clue: entry.clue.trim(), source: entry.source.trim()};
    });
    if (value.letterHints !== undefined && (!Array.isArray(value.letterHints) || value.letterHints.length > 240)) fail('اختيارات الحروف غير صالحة.');
    const letterHints=[];
    for(const hint of value.letterHints ?? []) {
        if(!hint || typeof hint.answer!=='string' || !Number.isInteger(hint.index) || hint.index<0 || hint.index>=20) fail('اختيارات الحروف غير صالحة.');
        // Anchor hints to the answer and grapheme, never to mutable grid coordinates.
        const answer=hint.answer.trim().normalize('NFC');
        if(entries.some(e=>e.answer===answer && hint.index<letters(answer).length)
            && !letterHints.some(h=>h.answer===answer && h.index===hint.index)) letterHints.push({answer,index:hint.index});
    }
    return {version:1, title:value.title.trim(), lesson:value.lesson.trim(), instructions:value.instructions.trim(), level:value.level, support:value.support, entries,letterHints};
}

function hintPosition(puzzle,hint) {
    const entry=puzzle.entries.find(e=>e.answer===hint.answer);
    return entry && hint.index<entry.cells.length ? key(entry.x+(entry.direction==='across'?hint.index:0),entry.y+(entry.direction==='down'?hint.index:0)) : null;
}

export function hintPositions(puzzle,hints,initial=false) {
    return new Set([...hints.map(h=>hintPosition(puzzle,h)).filter(Boolean),...(initial?puzzle.entries.map(e=>key(e.x,e.y)):[])]);
}

export function toggleHint(puzzle,hints,position) {
    if(!puzzle.grid.has(position)) return hints;
    if(hintPositions(puzzle,hints).has(position)) return hints.filter(h=>hintPosition(puzzle,h)!==position);
    for(const entry of puzzle.entries) for(let index=0;index<entry.cells.length;index++) {
        if(key(entry.x+(entry.direction==='across'?index:0),entry.y+(entry.direction==='down'?index:0))===position) return [...hints,{answer:entry.answer,index}];
    }
    return hints;
}

export function buildCrossword(entries, { preferCrossings = false } = {}) {
    const words = entries.map((e, index) => ({...e, index, cells:letters(e.answer)}));
    let best = null;
    // Fixed deterministic alternatives; only crossing placements are considered.
    for (let attempt = 0; attempt < (preferCrossings ? 512 : 96); attempt++) {
        const order = [...words].sort((a,b) => ((b.cells.length + ((b.index * 17 + attempt * 13) % 19)) - (a.cells.length + ((a.index * 17 + attempt * 13) % 19))));
        const grid = new Map(), placed = [];
        let bounds = {minX:0,minY:0,maxX:0,maxY:0};
        const candidate = (word,x,y,direction) => {
            const dx=direction==='across'?1:0, dy=1-dx;
            if (grid.has(key(x-dx,y-dy)) || grid.has(key(x+dx*word.cells.length,y+dy*word.cells.length))) return null;
            let crossings = 0;
            for (let i=0;i<word.cells.length;i++) {
                const cx=x+dx*i,cy=y+dy*i, cell=grid.get(key(cx,cy));
                if (cell) {
                    if (!equal(cell.letter,word.cells[i]) || cell.directions.includes(direction)
                        || cell.variant || word.variantPositions?.includes(i)) return null;
                    crossings++;
                } else if (grid.has(key(cx+dy,cy+dx)) || grid.has(key(cx-dy,cy-dx))) return null;
            }
            if (placed.length && !crossings) return null;
            const next = {
                minX:Math.min(bounds.minX,x), minY:Math.min(bounds.minY,y),
                maxX:Math.max(bounds.maxX,x+dx*(word.cells.length-1)), maxY:Math.max(bounds.maxY,y+dy*(word.cells.length-1))
            };
            const width=next.maxX-next.minX+1,height=next.maxY-next.minY+1;
            if (width>23 || height>23) return null;
            return {x,y,direction,next,score:width*height + Math.abs(width-height)*3-crossings*12};
        };
        const pending = [...order];
        for(let pass=0;pass<words.length && pending.length;pass++) {
            let progress = false;
            for(const word of [...pending]) {
                let choices=[];
                if (!placed.length) choices=[candidate(word,0,0,attempt%2?'down':'across')];
                else for(const [position,cell] of grid) {
                    if(cell.directions.length!==1) continue;
                    const [cx,cy]=position.split(',').map(Number);
                    const direction=cell.directions[0]==='across'?'down':'across';
                    word.cells.forEach((letter,i)=>{
                        if(equal(letter,cell.letter)) choices.push(candidate(word,cx-(direction==='across'?i:0),cy-(direction==='down'?i:0),direction));
                    });
                }
                const ranked=choices.filter(Boolean).sort((a,b)=>a.score-b.score);
                const alternatives=preferCrossings ? Math.max(1,Math.min(3,ranked.length)) : 1;
                const choice=ranked[(attempt * (word.index + 1) + placed.length) % alternatives];
                if(!choice) continue;
                const entry={...word,x:choice.x,y:choice.y,direction:choice.direction};
                for(let i=0;i<word.cells.length;i++) {
                    const position=key(entry.x+(entry.direction==='across'?i:0),entry.y+(entry.direction==='down'?i:0));
                    const old=grid.get(position);
                    grid.set(position,{letter:old?.letter ?? word.cells[i],directions:[...(old?.directions ?? []),entry.direction],variant:word.variantPositions?.includes(i)});
                }
                bounds=choice.next;placed.push(entry);pending.splice(pending.indexOf(word),1);progress=true;
            }
            if(!progress) break;
        }
        if(placed.length!==words.length) continue;
        const area=(bounds.maxX-bounds.minX+1)*(bounds.maxY-bounds.minY+1);
        const crossings = [...grid.values()].filter(cell=>cell.directions.length===2).length;
        const score = preferCrossings ? area - 150 * crossings : area;
        if(!best || score<best.score) best={grid,entries:placed,bounds,area,score};
    }
    if(!best) throw new Error('لم نصل إلى تقاطع يضم كل الكلمات. جرّب مجموعة أخرى من الكلمات المتعلَّمة أو احذف كلمة؛ لن تُحذف أي إجابة تلقائيًا.');
    const starts=[...new Set(best.entries.map(e=>key(e.x,e.y)))].sort((a,b)=>{
        const [ax,ay]=a.split(',').map(Number),[bx,by]=b.split(',').map(Number);return ay-by || ax-bx;
    });
    best.entries.forEach(e=>{e.number=starts.indexOf(key(e.x,e.y))+1;});
    best.entries.sort((a,b)=>a.number-b.number);
    return best;
}

if (typeof document !== 'undefined' && document.querySelector('#workbook-app')) mount();

function mount() {
    const $ = id => document.getElementById(`wb-${id}`);
    const examples=JSON.parse($('examples').textContent);
    const canvas=$('canvas'), ctx=canvas.getContext('2d');
    let sheet=null,puzzle=null,dirty=false,busy=false,revision=0;
    let letterHints=[],hintMode=false,gridView=null,unsavedHints=false;
    const status = (text,error=false) => { $('status').textContent=text; $('status').className=`note ${error?'note-warning':'note-info'} mb-3`; };
    const disableOutput = () => { $('png').disabled=true;$('print').disabled=true;$('print-area').replaceChildren();gridView=null;updateHintControls(); };
    const markDirty = () => { dirty=true;revision++;disableOutput();status('التعديلات لم تُطبَّق بعد. اضغط «بناء ومعاينة الورقة».'); };
    const make = (tag,classes,text) => { const node=document.createElement(tag);node.className=classes;if(text)node.textContent=text;return node; };
    function addEntry(entry={answer:'',clue:'',source:`${$('level').value} · ${$('lesson').value}`}) {
        if($('entries').children.length>=12) {status('الحد الأقصى ١٢ كلمة.',true);return;}
        const row=make('fieldset','border rounded p-3 mb-3');
        const id=crypto.randomUUID();
        row.append(make('legend','float-none w-auto fs-6 px-1','إجابة وتلميح'));
        for(const [field,label,max] of [['answer','الإجابة بالقبطي',120],['clue','التلميح بالعربي',150],['source','الدرس المصدر',180]]) {
            const input=make('input',`form-control mb-2${field==='answer'?' wb-coptic':''}`);
            input.id=`${id}-${field}`;input.dataset.field=field;input.value=entry[field];input.required=true;input.maxLength=max;
            if(field==='answer'){input.dir='ltr';input.lang='cop';input.spellcheck=false;}
            const title=make('label','form-label small',label);title.htmlFor=input.id;
            row.append(title,input);
        }
        const remove=make('button','btn btn-link btn-sm text-danger','حذف الكلمة');remove.type='button';
        remove.addEventListener('click',()=>{row.remove();markDirty();});row.append(remove);$('entries').append(row);
    }
    function readForm() {
        return validateWorksheet({version:1,title:$('title').value,lesson:$('lesson').value,level:$('level').value,instructions:$('instructions').value,support:$('support').value,letterHints,
            entries:[...$('entries').children].map(row=>Object.fromEntries([...row.querySelectorAll('input')].map(input=>[input.dataset.field,input.value])))});
    }
    function fill(value) {
        letterHints=value.letterHints ?? [];unsavedHints=false;
        for(const field of ['title','lesson','level','instructions','support']) $(field).value=value[field];
        $('entries').replaceChildren();value.entries.forEach(addEntry);markDirty();
    }
    function updateHintControls() {
        const disabled=dirty || busy || !puzzle || $('view').value==='key';
        $('hint-mode').disabled=disabled;$('clear-hints').disabled=disabled;
        $('hint-mode').setAttribute('aria-pressed',String(hintMode));
        canvas.classList.toggle('wb-pick-hints',hintMode && !disabled);
        const selected=puzzle?hintPositions(puzzle,letterHints,$('support').value==='initial'):new Set();
        for(const button of $('hint-list').querySelectorAll('button')) {
            button.disabled=disabled;
            button.setAttribute('aria-pressed',String(selected.has(button.dataset.position)));
            button.classList.toggle('active',selected.has(button.dataset.position));
        }
        $('hint-count').textContent=`${selected.size} حروف مُظهَرة في ورقة المتعلّم`;
    }
    function buildHintList() {
        $('hint-list').replaceChildren();
        for(const entry of puzzle.entries) {
            const group=make('fieldset','border rounded p-3 mb-3');
            group.append(make('legend','float-none w-auto fs-6 px-1',`${entry.number} · ${entry.direction==='across'?'أفقي':'رأسي'} · ${entry.clue}`));
            const buttons=make('div','d-flex flex-wrap gap-2');buttons.dir='ltr';
            entry.cells.forEach((letter,index)=>{
                const button=make('button','btn btn-outline-primary wb-hint-letter',letter);button.type='button';button.lang='cop';
                button.dataset.position=key(entry.x+(entry.direction==='across'?index:0),entry.y+(entry.direction==='down'?index:0));
                button.setAttribute('aria-label',`الإجابة ${entry.number} ${entry.direction==='across'?'أفقي':'رأسي'}، الحرف ${index+1}: ${letter}`);
                button.addEventListener('click',()=>selectHint(button.dataset.position));buttons.append(button);
            });group.append(buttons);$('hint-list').append(group);
        }
    }
    function selectHint(position) {
        if(dirty || busy || !gridView || $('view').value==='key' || !puzzle.grid.has(position)) return;
        // Convert automatic first-letter support into individually editable hints.
        if(sheet.support==='initial') {
            for(const entry of puzzle.entries) if(!letterHints.some(h=>h.answer===entry.answer && h.index===0))letterHints.push({answer:entry.answer,index:0});
            sheet.support='none';$('support').value='none';
        }
        letterHints=toggleHint(puzzle,letterHints,position);sheet.letterHints=letterHints;
        unsavedHints=true;revision++;render();
    }
    function download(blob,name) {
        const url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(url),2000);
    }
    function font(size,coptic=false) {ctx.font=`${size}px ${coptic?'"Workbook Coptic"':'Arial, sans-serif'}`;}
    function text(value,x,y,size=36,align='right',coptic=false) {
        font(size,coptic);ctx.textAlign=align;ctx.direction=coptic?'ltr':'rtl';ctx.fillStyle='#111';ctx.fillText(value,x,y);
    }
    function wrapped(value,x,y,width,size=36,coptic=false) {
        font(size,coptic);let line='';
        for(const word of value.split(/\s+/u)) {
            if(ctx.measureText(word).width>width) throw new Error('يوجد نص طويل بدون مسافات؛ قصّره ليلائم الورقة.');
            const next=line?`${line} ${word}`:word;
            if(line && ctx.measureText(next).width>width){text(line,x,y,size,'right',coptic);y+=size*1.55;line=word;}else line=next;
        }
        if(line){text(line,x,y,size,'right',coptic);y+=size*1.55;}return y;
    }
    async function render() {
        if(!sheet || !puzzle || dirty || busy) return;
        const currentRevision=revision;
        busy=true;disableOutput();status('جارٍ تجهيز الخط والورقة…');
        try {
            let timeout;
            const fonts=await Promise.race([
                document.fonts.load('40px "Workbook Coptic"','Ⲁ̀ⲛⲟⲕ'),
                new Promise((_,reject)=>{timeout=setTimeout(()=>reject(new Error('تأخر تحميل الخط القبطي. تأكد من توفره ثم أعد بناء الورقة.')),12000);})
            ]).finally(()=>clearTimeout(timeout));
            if(!fonts.length) throw new Error('الخط القبطي غير جاهز. تأكد من الاتصال وأعد بناء الورقة.');
            if(currentRevision!==revision || dirty) return;
            const isKey=$('view').value==='key';
            ctx.fillStyle='#fff';ctx.fillRect(0,0,2480,3508);
            text('مدرسة الشمامسة · القبطي',2320,145,32);
            text(`${sheet.level} · ${isKey?'مفتاح الإجابة':'ورقة المتعلّم'}`,160,145,32,'left');
            let y=wrapped(sheet.title,2320,250,2160,58);
            y=wrapped(sheet.lesson,2320,y+5,2160,32);
            if(!isKey) {text('الاسم: .....................................    التاريخ: ...................',2320,y+35,32);y+=95;}
            else {text('للمعلّم · يُحفظ منفصلًا عن ورقة المتعلّم',2320,y+35,32);y+=95;}
            y=wrapped(sheet.instructions,2320,y,2160,35);
            y=wrapped('أفقي ← من اليسار لليمين · رأسي ↓ من أعلى لأسفل · العلامة مع حرفها · لا مربعات للمسافات',2320,y+5,2160,29);
            y+=35;
            const b=puzzle.bounds,w=b.maxX-b.minX+1,h=b.maxY-b.minY+1;
            const cell=Math.floor(Math.min(sheet.level==='L3'?110:94,2000/w,1220/h));
            const gx=Math.round((2480-w*cell)/2),gy=y;
            const starts=new Map(puzzle.entries.map(e=>[key(e.x,e.y),e.number]));
            const hints=hintPositions(puzzle,letterHints,sheet.support==='initial');
            for(let ry=b.minY;ry<=b.maxY;ry++) for(let rx=b.minX;rx<=b.maxX;rx++) {
                const position=key(rx,ry),tile=puzzle.grid.get(position),x=gx+(rx-b.minX)*cell,cy=gy+(ry-b.minY)*cell;
                if(!tile){ctx.fillStyle='#e4e4e4';ctx.fillRect(x,cy,cell,cell);continue;}
                ctx.fillStyle='#fff';ctx.fillRect(x,cy,cell,cell);ctx.strokeStyle='#111';ctx.lineWidth=2;ctx.strokeRect(x,cy,cell,cell);
                if(starts.has(position))text(String(starts.get(position)),x+6,cy+Math.max(20,cell*.23),Math.max(17,cell*.21),'left');
                if(isKey || hints.has(position))text(tile.letter,x+cell/2,cy+cell*.76,cell*.57,'center',true);
            }
            y+=h*cell+65;
            const lengths=e=>e.answer.split(/\s+/u).map(word=>letters(word).length).join(' + ');
            const clueTop=y;
            const columns=[['across','أفقي · من اليسار لليمين',2320],['down','رأسي · من أعلى لأسفل',1180]];
            let bottom=y;
            for(const [direction,label,x] of columns) {
                let cy=clueTop;text(label,x,cy,40);cy+=65;
                for(const entry of puzzle.entries.filter(e=>e.direction===direction)) {
                    cy=wrapped(`${entry.number}. ${entry.clue} (${lengths(entry)})`,x,cy,1000,34);
                    if(isKey){text(entry.answer,x,cy,39,'right',true);cy+=65;}
                    cy+=20;
                }
                bottom=Math.max(bottom,cy);
            }
            y=bottom;
            if(sheet.support==='bank' && !isKey) {
                text('بنك الكلمات',2320,y+15,38);y+=80;
                y=wrapped([...sheet.entries].sort((a,b)=>a.answer.localeCompare(b.answer)).map(e=>e.answer).join('     ·     '),2320,y,2160,46,true);
            }
            if(y>3280) throw new Error('المحتوى أطول من صفحة A4. قصّر التلميحات أو قلّل عدد الكلمات ثم أعد البناء.');
            ctx.strokeStyle='#999';ctx.lineWidth=1;ctx.beginPath();ctx.moveTo(160,3330);ctx.lineTo(2320,3330);ctx.stroke();
            text('W04 · كلمات متقاطعة · مراجعة درس',2320,3395,27);
            text(isKey?'مفتاح الإجابة':'كل حرف وعلامته في مربع واحد',160,3395,27,'left');
            canvas.setAttribute('aria-label',`${sheet.level} · ${sheet.title} · ${isKey?'مفتاح الإجابة':'ورقة المتعلّم'}`);
            $('text').replaceChildren();
            for(const entry of puzzle.entries){const p=make('p','',`${entry.number} · ${entry.direction==='across'?'أفقي':'رأسي'}: ${entry.clue} (${lengths(entry)})`);if(isKey){const answer=make('bdi','wb-coptic',` ${entry.answer}`);answer.lang='cop';p.append(answer);}$('text').append(p);}
            const img=new Image();img.src=canvas.toDataURL('image/png');img.alt=canvas.getAttribute('aria-label');$('print-area').replaceChildren(img);
            $('png').disabled=false;$('print').disabled=false;
            gridView={gx,gy,cell,bounds:b};
            status(`${sheet.level} · ${puzzle.entries.length} إجابات · كل الكلمات موجودة. راجع التلميحات والكتابة قبل اعتماد الجولة.`);
        } catch(error) {status(error.message,true);} finally {busy=false;updateHintControls();}
    }
    async function rebuild() {
        if(busy){status('انتظر تجهيز الورقة ثم أعد البناء.');return;}
        disableOutput();
        try {const next=readForm();const grid=buildCrossword(next.entries);sheet=next;letterHints=next.letterHints;puzzle=grid;dirty=false;revision++;buildHintList();await render();}
        catch(error){dirty=true;status(error.message,true);}
    }
    $('form').addEventListener('input',markDirty);
    $('form').addEventListener('change',markDirty);
    $('form').addEventListener('submit',event=>{event.preventDefault();rebuild();});
    $('add').addEventListener('click',()=>{addEntry();markDirty();});
    $('load-example').addEventListener('click',()=>{if(busy)return;fill(examples[$('example').value]);rebuild();});
    $('view').addEventListener('change',()=>{if(!dirty)render();});
    $('hint-mode').addEventListener('click',()=>{hintMode=!hintMode;updateHintControls();});
    $('clear-hints').addEventListener('click',()=>{
        if(dirty || busy || $('view').value==='key')return;
        letterHints=[];sheet.letterHints=[];if(sheet.support==='initial'){sheet.support='none';$('support').value='none';}
        unsavedHints=true;revision++;render();
    });
    canvas.addEventListener('click',event=>{
        if(!hintMode || !gridView || dirty || busy || $('view').value==='key')return;
        const rect=canvas.getBoundingClientRect(),x=(event.clientX-rect.left)*canvas.width/rect.width,y=(event.clientY-rect.top)*canvas.height/rect.height;
        const col=Math.floor((x-gridView.gx)/gridView.cell),row=Math.floor((y-gridView.gy)/gridView.cell),b=gridView.bounds;
        if(col<0 || row<0 || col>b.maxX-b.minX || row>b.maxY-b.minY)return;
        selectHint(key(b.minX+col,b.minY+row));
    });
    $('save').addEventListener('click',()=>{try{const value=readForm();download(new Blob([JSON.stringify(value,null,2)],{type:'application/json'}),`W04-${value.level}.json`);unsavedHints=false;status('تم حفظ تعريف الجولة، بما فيه التعديلات والحروف المختارة.');}catch(error){status(error.message,true);}});
    $('import').addEventListener('change',async()=>{
        const file=$('import').files[0];if(!file)return;
        const before=revision;
        try{if(file.size>64000)throw new Error('ملف الجولة أكبر من الحد المسموح (64 KB).');const next=validateWorksheet(JSON.parse(await file.text()));if(before!==revision || busy)throw new Error('تغيّرت الجولة أثناء فتح الملف؛ افتحه مرة أخرى.');fill(next);$('example').value=next.level;await rebuild();}
        catch(error){status(error instanceof SyntaxError?'ملف JSON غير صالح.':error.message,true);}finally{$('import').value='';}
    });
    $('png').addEventListener('click',()=>{if(dirty || busy)return;canvas.toBlob(blob=>{if(blob)download(blob,`W04-${sheet.level}-${$('view').value}.png`);else status('تعذّر حفظ الصورة. أعد المحاولة.',true);},'image/png');});
    $('print').addEventListener('click',()=>{if(!dirty && !busy)window.print();});
    window.addEventListener('beforeunload',event=>{if(dirty || unsavedHints){event.preventDefault();event.returnValue='';}});
    fill(examples.L3);rebuild();
}
