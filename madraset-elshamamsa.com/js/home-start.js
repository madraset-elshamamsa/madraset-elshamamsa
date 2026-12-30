/**
 * "ابدأ من هنا" on the home page: age + up to 3 interests => the visitor's own libraries.
 * The answers live only in this browser (localStorage). They are never sent anywhere.
 */
const KEY = 'shamamsa-start-v1';
const SITE = 'https://madraset-elshamamsa.com';
const ART = 'https://assets.madraset-elshamamsa.com/images/home/v2/';
const MAX_LIKES = 3;

// library => [name, colour class, picture, page, how to use it]
const LIBRARIES = {
    cartoon: ['كارتون', 'cartoon', 'film', '/articles/html/Cartoon.php', 'فيديو قصير مع ملخص و آية'],
    elearning: ['دروس المدرسة', 'elearning', 'bulb', '/elearning/', 'اختار المستوى و ابدأ من أول درس'],
    al7an: ['ألحان', 'al7an', 'cymbals', '/al7an/', 'اختار المناسبة، اسمع اللحن و تابع الكلمات'],
    taqs: ['طقس', 'taqs', 'church', '/articles/html/Taqs.php', 'ابدأ بطقس القداس أو أسرار الكنيسة'],
    coptic: ['قبطي', 'coptic', 'key', '/articles/html/Coptic.php', 'ابدأ بالحروف في المستوى الأساسي'],
    bible: ['ملخص الكتاب المقدس', 'bible', 'bible', '/articles/html/bibleSummary.php', 'اختار السفر و شوف ملخصه بالصور'],
    verses: ['تأملات على الآيات', 'verses', 'dove', '/verseOfTheDay.php', 'اختار اللي محتاجه: رجاء، صلاة، توبة'],
    tari5: ['تاريخ كنيسة', 'tari5', 'scroll', '/articles/html/Tari5Kenisa.php', 'اتعرّف على القديسين و المجامع'],
    wa3zat: ['وعظات', 'wa3zat', 'mic', '/articles/html/Wa3zat.php', 'اختار الموضوع أو المتكلم، و اسمع أو اقرا الملخص'],
    kotob: ['كتب و مقالات', 'kotob', 'books', '/articles/html/Mola5asat.php', 'اقرا ملخص الكتاب في دقايق'],
};
const AGE_LIKES = {
    kids: ['cartoon', 'al7an', 'taqs', 'coptic', 'verses'],
    teens: ['al7an', 'taqs', 'coptic', 'bible', 'verses', 'tari5', 'wa3zat', 'kotob'],
    adults: ['al7an', 'taqs', 'coptic', 'bible', 'verses', 'tari5', 'wa3zat', 'kotob'],
    parents: ['cartoon', 'elearning', 'al7an', 'taqs', 'coptic', 'bible', 'verses', 'wa3zat'],
};
// Other useful places on the site, by age: [page, icon, name, what it gives you]
const DAILY = ['/page-of-the-day.php', 'fas fa-sun', 'صفحة اليوم', 'آية و سنكسار و سؤال كل يوم'];
const LESSONS = ['/elearning/', 'fas fa-graduation-cap', 'المدرسة الإلكترونية', 'دروس و اختبارات لكل مرحلة'];
const SEARCH = ['/search.php', 'fas fa-magnifying-glass', 'البحث', 'لو بتدوّر على لحن أو موضوع معيّن'];
const MORE = {
    kids: [DAILY, LESSONS],
    teens: [DAILY, LESSONS, SEARCH],
    adults: [DAILY, SEARCH, ['/ask-zico.php', 'fas fa-comment-dots', 'ذيكو', 'اسأله و يجاوبك من الموقع']],
    parents: [DAILY, SEARCH, ['/manhag/Books.php', 'fas fa-book', 'كتب المدرسة', 'حمّل المناهج لكل مرحلة']],
};
const TITLES = ['أنت مين؟', 'تحب إيه؟', 'مكتباتك'];

function load() {
    try {
        const saved = JSON.parse(localStorage.getItem(KEY));
        const likes = saved?.likes?.filter(like => AGE_LIKES[saved.age]?.includes(like)).slice(0, MAX_LIKES);
        return likes?.length ? { age: saved.age, likes } : null;
    } catch { return null; }
}
function save(answers) {
    try { localStorage.setItem(KEY, JSON.stringify(answers)); } catch { /* Private mode: works for this visit only. */ }
}

function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text) node.textContent = text;
    return node;
}
function icon(className) {
    const node = el('i', className);
    node.setAttribute('aria-hidden', 'true');
    return node;
}
function prop(name) {
    return Object.assign(el('img'), { src: `${ART}prop-${name}.webp?v=1`, alt: '', width: 96, height: 96 });
}

/** A link to a library: with its tip inside the guide, as a small shortcut on the home page. */
function libraryLink(like, withTip) {
    const [name, color, art, page, tip] = LIBRARIES[like];
    const link = el('a', `h2-lib lib-${color}`);
    link.href = SITE + page;
    const text = el('span', 'h2-lib-text');
    text.append(el('b', '', name));
    if (withTip) text.append(el('small', '', tip));
    link.append(prop(art), text);
    if (withTip) {
        const arrow = el('span', 'h2-lib-go');
        arrow.append(icon('fas fa-arrow-left'));
        link.append(arrow);
    }
    return link;
}

function init() {
    const guide = document.getElementById('h2-guide');
    const start = document.getElementById('h2-start');
    if (!guide?.showModal || !start) return;
    const title = guide.querySelector('.h2-title');
    const steps = [...guide.querySelectorAll('[data-guide-step]')];
    const dots = [...guide.querySelectorAll('.h2-guide-dots i')];
    const back = guide.querySelector('[data-guide-back]');
    const likesBox = guide.querySelector('.h2-guide-likes');
    const go = guide.querySelector('[data-guide-go]');
    let age = null;
    let likes = [];
    let step = 0;

    function renderHome() {
        const answers = load();
        start.hidden = !answers;
        if (answers) start.querySelector('.h2-start-libs').replaceChildren(...answers.likes.map(like => libraryLink(like, false)));
    }
    function show(next) {
        step = next;
        steps.forEach((node, i) => { node.hidden = i !== step; });
        dots.forEach((dot, i) => dot.classList.toggle('is-on', i === step));
        back.classList.toggle('is-off', step === 0);
        title.textContent = TITLES[step];
        if (step === 1) title.append(el('small', '', `لحد ${MAX_LIKES}`));
        guide.scrollTop = 0;
        title.focus({ preventScroll: true });
    }
    function paintLikes() {
        likesBox.querySelectorAll('button').forEach(button => {
            const on = likes.includes(button.dataset.like);
            button.setAttribute('aria-pressed', String(on));
            button.disabled = !on && likes.length === MAX_LIKES;
        });
        go.disabled = !likes.length;
    }
    function pickAge(value) {
        age = value;
        likes = likes.filter(like => AGE_LIKES[age].includes(like));
        guide.querySelectorAll('[data-age]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.age === age)));
        likesBox.classList.toggle('is-five', AGE_LIKES[age].length === 5);
        likesBox.replaceChildren(...AGE_LIKES[age].map(like => {
            const [label, color, art] = LIBRARIES[like];
            const button = el('button', `h2-guide-like lib-${color}`);
            button.type = 'button';
            button.dataset.like = like;
            button.append(prop(art), el('b', '', label));
            button.addEventListener('click', () => {
                likes = likes.includes(like) ? likes.filter(other => other !== like) : [...likes, like];
                paintLikes();
            });
            return button;
        }));
        paintLikes();
    }
    function finish() {
        save({ age, likes });
        guide.querySelector('.h2-guide-libs').replaceChildren(...likes.map(like => libraryLink(like, true)));
        guide.querySelector('.h2-guide-more').replaceChildren(...MORE[age].map(([page, iconName, name, gives]) => {
            const link = el('a', 'h2-guide-place');
            link.href = SITE + page;
            const text = el('span');
            text.append(el('b', '', name), el('small', '', gives));
            link.append(icon(iconName), text);
            return link;
        }));
        renderHome();
        show(2);
    }

    guide.querySelectorAll('[data-age]').forEach(button => button.addEventListener('click', () => {
        pickAge(button.dataset.age);
        show(1);
    }));
    go.addEventListener('click', finish);
    back.addEventListener('click', () => show(step - 1));
    guide.querySelector('[data-guide-close]').addEventListener('click', () => guide.close());
    guide.addEventListener('click', event => { if (event.target === guide) guide.close(); });
    guide.addEventListener('close', () => {
        document.documentElement.classList.remove('h2-guide-open');
        // The libraries were just added above the hero: show where they live.
        if (step === 2) start.scrollIntoView({ block: 'center' });
    });
    document.querySelectorAll('[data-guide-open]').forEach(opener => opener.addEventListener('click', event => {
        event.preventDefault();
        const answers = load();
        likes = answers?.likes || [];
        if (answers) pickAge(answers.age);
        show(0);
        document.documentElement.classList.add('h2-guide-open');
        guide.showModal();
        title.focus({ preventScroll: true });
    }));
    renderHome();
}

init();
