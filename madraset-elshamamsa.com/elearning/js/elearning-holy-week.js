(() => {
    'use strict';
    const root = document.querySelector('[data-elearning-activity="holy-week"]');
    if (!root || root.dataset.enhanced) return;
    const days = [...root.querySelectorAll('[data-day]')];
    const links = [...root.querySelectorAll('[data-day-link]')];
    const hours = [...root.querySelectorAll('[data-hour]')];
    const hourLinks = [...root.querySelectorAll('[data-hour-link]')];
    const questions = [...root.querySelectorAll('[data-mcq]')];
    if (days.length !== 7 || links.length !== 7 || hours.length !== 6 || hourLinks.length !== 6 || questions.length !== 5) return;
    const key = 'el-holy-week-progress-v1';
    const dayIds = days.map(node => node.dataset.day);
    const hourIds = hours.map(node => node.dataset.hour);
    const visited = new Set();
    const answers = Object.create(null);
    const events = Object.create(null);
    let index = 0;
    let hour = '1';
    try {
        const saved = JSON.parse(localStorage.getItem(key));
        if (saved && typeof saved === 'object') {
            if (dayIds.includes(saved.day)) index = dayIds.indexOf(saved.day);
            if (hourIds.includes(saved.hour)) hour = saved.hour;
            if (Array.isArray(saved.visited)) saved.visited.filter(id => dayIds.includes(id)).forEach(id => visited.add(id));
            questions.forEach(question => {
                const value = saved.answers?.[question.dataset.mcq];
                if (Number.isInteger(value) && value >= 0 && value < question.querySelectorAll('[data-answer]').length) answers[question.dataset.mcq] = value;
            });
            days.filter(day => day.dataset.day !== 'friday').forEach(day => {
                const id = day.dataset.day;
                const choices = [...day.querySelectorAll('[data-event-link]')].map(link => link.dataset.eventLink);
                if (choices.includes(saved.events?.[id])) events[id] = saved.events[id];
            });
        }
    } catch { /* Optional browser practice never blocks the lesson. */ }
    function save() {
        try { localStorage.setItem(key, JSON.stringify({ day: dayIds[index], hour, events, visited: [...visited], answers })); }
        catch { /* Keep working in memory when storage is unavailable. */ }
    }
    function mark(link, current) {
        if (current) link.setAttribute('aria-current', 'step');
        else link.removeAttribute('aria-current');
    }
    function revealEvent(link) {
        const rail = link.parentElement;
        const item = link.getBoundingClientRect(), bounds = rail.getBoundingClientRect();
        if (item.left < bounds.left) rail.scrollLeft += item.left - bounds.left - 3;
        else if (item.right > bounds.right) rail.scrollLeft += item.right - bounds.right + 3;
    }
    function alignExplorer() {
        const frame = root.querySelector('[data-explorer]');
        const rect = frame.getBoundingClientRect();
        if (!rect.height) return;
        const header = document.querySelector('.fixed-top');
        const top = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
        window.scrollTo({ top: window.scrollY + rect.top - top - 8, behavior: 'instant' });
    }
    function selectHour(value) {
        hour = hourIds.includes(value) ? value : '1';
        hours.forEach(node => { node.hidden = node.dataset.hour !== hour; });
        hourLinks.forEach(link => { mark(link, link.dataset.hourLink === hour); if (link.dataset.hourLink === hour) revealEvent(link); });
        root.querySelector('[data-day="friday"] .el-hw__scroll').scrollTop = 0;
        save();
    }
    function selectDay(next, announce = true) {
        index = Math.max(0, Math.min(next, days.length - 1));
        visited.add(dayIds[index]);
        days.forEach((node, i) => { node.hidden = i !== index; });
        links.forEach((link, i) => {
            mark(link, i === index);
            link.dataset.visited = String(visited.has(dayIds[i]));
        });
        root.querySelector('[data-day-prev]').disabled = index === 0;
        root.querySelector('[data-day-next]').disabled = index === days.length - 1;
        // Keep the current landmark inside the independently scrolling road.
        const nav = links[index].closest('.el-hw__days');
        const top = links[index].getBoundingClientRect().top - nav.getBoundingClientRect().top + nav.scrollTop;
        if (top < nav.scrollTop) nav.scrollTop = top;
        else if (top + links[index].offsetHeight > nav.scrollTop + nav.clientHeight) nav.scrollTop = top + links[index].offsetHeight - nav.clientHeight;
        const selectedEvent = days[index].querySelector('[data-event-link][aria-current]');
        if (selectedEvent) revealEvent(selectedEvent);
        if (announce) root.querySelector('[data-day-status]').textContent = days[index].querySelector('h3').textContent;
        save();
    }
    function keyboardNavigation(items, select) {
        items.forEach((link, i) => {
            link.addEventListener('click', event => { event.preventDefault(); select(i); alignExplorer(); });
            link.addEventListener('keydown', event => {
                let next;
                if (event.key === 'Home') next = 0;
                if (event.key === 'End') next = items.length - 1;
                if (event.key === 'ArrowLeft' || event.key === 'ArrowDown') next = (i + 1) % items.length;
                if (event.key === 'ArrowRight' || event.key === 'ArrowUp') next = (i - 1 + items.length) % items.length;
                if (event.key === ' ') next = i;
                if (next === undefined) return;
                event.preventDefault(); select(next); items[next].focus({ preventScroll: true }); alignExplorer();
            });
        });
    }
    keyboardNavigation(links, selectDay);
    keyboardNavigation(hourLinks, i => selectHour(hourIds[i]));
    days.filter(day => day.dataset.day !== 'friday').forEach(day => {
        const items = [...day.querySelectorAll('[data-event]')];
        const choices = [...day.querySelectorAll('[data-event-link]')];
        function selectEvent(next) {
            const id = choices[next].dataset.eventLink;
            events[day.dataset.day] = id;
            items.forEach(item => { item.hidden = item.dataset.event !== id; });
            choices.forEach(choice => { mark(choice, choice.dataset.eventLink === id); if (choice.dataset.eventLink === id) revealEvent(choice); });
            day.querySelector('.el-hw__scroll').scrollTop = 0;
            save();
        }
        keyboardNavigation(choices, selectEvent);
        const previous = choices.findIndex(choice => choice.dataset.eventLink === events[day.dataset.day]);
        selectEvent(previous < 0 ? 0 : previous);
    });
    root.querySelector('[data-day-prev]').addEventListener('click', () => { selectDay(index - 1); alignExplorer(); });
    root.querySelector('[data-day-next]').addEventListener('click', () => { selectDay(index + 1); alignExplorer(); });
    root.querySelector('[data-day-controls]').hidden = false;
    root.querySelectorAll('[data-article-section] > summary').forEach(summary => {
        summary.addEventListener('click', alignExplorer);
    });
    root.querySelectorAll(':scope > nav a[href^="#"], [data-road-destination]').forEach(link => {
        link.addEventListener('click', event => {
            const target = root.querySelector(link.getAttribute('href'));
            if (!target) return;
            event.preventDefault();
            // The site's global smooth scroll can race a second-level selection.
            // Move once into the measured space between the actual reader bars.
            const header = document.querySelector('.fixed-top');
            const top = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
            window.scrollTo({ top: window.scrollY + target.getBoundingClientRect().top - top - 8, behavior: 'instant' });
            target.setAttribute('tabindex', '-1'); target.focus({ preventScroll: true });
        });
    });
    const demo = root.querySelector('[data-demo]');
    demo.hidden = false;
    demo.addEventListener('click', () => {
        selectDay(0);
        days[0].querySelector('[data-event-link]').click();
        days[0].querySelectorAll('details').forEach(details => { details.open = details.querySelector('summary').textContent.trim().endsWith('الطقس'); });
        root.querySelector('[data-demo-feedback]').textContent = 'ده أحد الشعانين. اختار «دخول أورشليم»، وافتح «الطقس»، وبعدها اختار اليوم التالي.';
    });
    function evaluate(question, selected) {
        const buttons = [...question.querySelectorAll('[data-answer]')];
        buttons.forEach(button => { delete button.dataset.evaluated; button.setAttribute('aria-pressed', 'false'); });
        const button = buttons[selected];
        const correct = button.dataset.answer === 'correct';
        button.dataset.evaluated = correct ? 'correct' : 'wrong';
        button.setAttribute('aria-pressed', 'true');
        question.querySelector('[data-feedback]').textContent = correct ? question.dataset.correctFeedback : question.dataset.wrongFeedback;
        answers[question.dataset.mcq] = selected;
    }
    questions.forEach(question => {
        question.querySelectorAll('[data-answer]').forEach((button, i) => {
            button.addEventListener('click', () => { evaluate(question, i); window.ElearningExerciseFeedback?.play(question, button.dataset.answer === 'correct' ? 'correct' : 'wrong'); save(); });
        });
        if (Number.isInteger(answers[question.dataset.mcq])) evaluate(question, answers[question.dataset.mcq]);
    });
    const reset = root.querySelector('[data-reset]');
    reset.hidden = false;
    reset.addEventListener('click', () => {
        visited.clear();
        Object.keys(answers).forEach(id => { delete answers[id]; });
        questions.forEach(question => {
            question.querySelector('[data-feedback]').textContent = '';
            question.querySelectorAll('[data-answer]').forEach(button => { delete button.dataset.evaluated; button.setAttribute('aria-pressed', 'false'); });
        });
        root.querySelectorAll('[data-article-section]').forEach(details => { details.open = details.querySelector('summary').textContent.trim().endsWith('الأحداث'); });
        days.filter(day => day.dataset.day !== 'friday').forEach(day => day.querySelector('[data-event-link]').click());
        root.querySelector('[data-demo-feedback]').textContent = '';
        selectHour('1'); selectDay(0); save();
        questions[0].querySelector('button').focus();
    });
    root.querySelectorAll('img').forEach(img => {
        const fallback = () => {
            if (img.dataset.failed) return;
            img.dataset.failed = 'true'; img.hidden = true;
            if (!img.alt) return; // Decorative landmark thumbnails retain their symbol and Arabic label.
            const text = document.createElement('p'); text.className = 'text-body-secondary';
            text.textContent = `تعذّر عرض الصورة: ${img.alt}.`; img.after(text);
        };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });
    // MDB has no height utility for the space between the real reader bars.
    const explorer = root.querySelector('[data-explorer]');
    const road = root.querySelector('.el-hw__road');
    function drawRoad() {
        const bounds = road.getBoundingClientRect();
        if (!bounds.width || !bounds.height) return;
        const svg = road.querySelector('svg');
        svg.setAttribute('viewBox', `0 0 ${bounds.width} ${bounds.height}`);
        const points = [...links, road.querySelector('[data-road-destination]')].map(link => {
            const rect = link.getBoundingClientRect();
            return { x: rect.left + rect.width / 2 - bounds.left, y: rect.top + rect.height / 2 - bounds.top };
        });
        let route = `M${points[0].x} ${points[0].y}`;
        points.slice(1).forEach((point, i) => {
            const previous = points[i], middle = (previous.y + point.y) / 2;
            route += ` C${previous.x} ${middle} ${point.x} ${middle} ${point.x} ${point.y}`;
        });
        svg.querySelectorAll('path').forEach(path => path.setAttribute('d', route));
    }
    function sizeExplorer() {
        const header = document.querySelector('.fixed-top');
        const footer = document.querySelector('.el-reader-cta');
        const top = header ? Math.max(0, header.getBoundingClientRect().bottom) : 0;
        const bottom = footer ? footer.getBoundingClientRect().height : 0;
        explorer.style.setProperty('--hw-height', `${Math.max(180, window.innerHeight - top - bottom - 16)}px`);
        root.style.setProperty('--hw-scroll-offset', `${top + 8}px`);
        const selectedEvent = days[index].querySelector('[data-event-link][aria-current]');
        if (selectedEvent) revealEvent(selectedEvent);
        drawRoad();
    }
    window.addEventListener('resize', sizeExplorer, { passive: true });
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(sizeExplorer);
        ['.fixed-top', '.el-reader-cta'].forEach(selector => { const node = document.querySelector(selector); if (node) observer.observe(node); });
    }
    root.dataset.enhanced = 'true';
    selectDay(index, false); selectHour(hour); sizeExplorer();
})();
