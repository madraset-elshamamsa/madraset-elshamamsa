/*
 * Kids lesson journey (Taqs KG): ungraded lesson steps + "مراجعة الدرس" review.
 * Content comes from the reviewed JSON in #el-kids-lesson-data; all text is set
 * with textContent. Sounds and confetti use the shared reader services so the
 * learner's sound setting and reduced-motion preference are respected.
 * Lesson steps never mark LMS completion. The best star count and the
 * lesson sticker are kept on this device only (localStorage).
 *
 * Recorded results: for a signed-in learner enrolled in the course, when the
 * lesson's published quiz has exactly the same questions and answers (same
 * text, same order) as the review, the child's first answer to each question
 * is submitted to the existing quiz API at the end. The server grades it and
 * keeps up to its attempt limit; later rounds are practice only. Instant
 * feedback stays (KG exception approved by Emad on 2026-12-06). If the quiz
 * rows differ, nothing is recorded and the reader's own quiz panel returns.
 */
(function () {
    'use strict';

    const host = document.getElementById('el-kids-lesson');
    const dataNode = document.getElementById('el-kids-lesson-data');
    if (!host || !dataNode) return;
    const data = JSON.parse(dataNode.textContent);
    const stage = host.querySelector('[data-kids-root]');
    if (data.theme && /^[a-z]+$/.test(data.theme)) host.classList.add(`el-kids--${data.theme}`);
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const sound = kind => window.ElearningExerciseFeedback?.play(host, kind);
    const celebrate = () => window.ElearningQuizCelebration?.play(host);
    const arabicNumber = n => Number(n).toLocaleString('ar-EG');
    const attemptsText = n => n === 1 ? 'محاولة واحدة' : n === 2 ? 'محاولتين' : `${arabicNumber(n)} محاولات`;

    // The kids review replaces the reader's standard quiz panel while it is linked.
    document.documentElement.classList.add('el-kids-mode');

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }
    function rich(parent, segments) {
        segments.forEach(seg => parent.append(seg.b !== undefined ? el('strong', '', seg.b) : document.createTextNode(seg.t)));
        return parent;
    }
    function card(label) {
        const box = el('div', 'el-kids__card');
        if (label) box.append(el('span', 'el-kids__label', label));
        return box;
    }
    // One panel of a grid picture (e.g. a page of numbered drawings), cut with CSS
    // from the same reviewed image: no new image file is needed.
    function crop(panel, alt, className = 'el-kids__crop') {
        const grid = data.photo.grid || { cols: 1, rows: 1 };
        const box = el('div', className);
        box.setAttribute('role', 'img'); box.setAttribute('aria-label', alt);
        box.style.backgroundImage = `url("${encodeURI(data.photo.src)}")`;
        box.style.backgroundSize = `${grid.cols * 100}% ${grid.rows * 100}%`;
        box.style.backgroundPosition = `${grid.cols > 1 ? panel[0] / (grid.cols - 1) * 100 : 0}% ${grid.rows > 1 ? panel[1] / (grid.rows - 1) * 100 : 0}%`;
        box.style.aspectRatio = `${grid.panelRatio || 1}`;
        return box;
    }
    function photo(pic = data.photo, className = 'el-kids__photo') {
        const img = el('img', className);
        img.src = pic.src; img.alt = pic.alt; img.loading = 'lazy';
        if (pic.position) img.style.objectPosition = pic.position;
        return img;
    }
    // A small captioned picture; tapping it opens the whole picture in a native dialog.
    function zoomPhoto(pic) {
        const fig = el('figure', 'el-kids__dg-photo');
        const open = el('button', 'el-kids__dg-zoom'); open.type = 'button';
        open.setAttribute('aria-label', `كبّر الصورة: ${pic.alt}`);
        open.append(photo(pic, ''));
        const big = el('dialog', 'el-kids__dg-big');
        big.setAttribute('aria-label', pic.alt);
        const close = el('button', 'el-kids__dg-close', '✕'); close.type = 'button';
        close.setAttribute('aria-label', 'اقفل الصورة');
        big.append(photo(pic, ''), close);
        open.addEventListener('click', () => big.showModal());
        big.addEventListener('click', () => big.close());
        // Esc closes only the picture, not the full-screen lesson behind it.
        big.addEventListener('keydown', e => { if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); big.close(); } });
        fig.append(open, el('figcaption', '', pic.caption), big);
        return fig;
    }
    // A picture shown in a fixed frame; size/position pick one part of it
    // (e.g. two tools drawn side by side in one reviewed image).
    function framed(pic, className) {
        const box = el('div', className);
        box.setAttribute('role', 'img'); box.setAttribute('aria-label', pic.alt);
        box.style.backgroundImage = `url("${encodeURI(pic.src)}")`;
        box.style.backgroundSize = pic.size || 'cover';
        box.style.backgroundPosition = pic.position || 'center';
        if (pic.ratio) box.style.aspectRatio = pic.ratio;
        return box;
    }
    function videoButton(youtubeId, credit) {
        const wrap = el('div', 'el-kids__video-wrap');
        const b = el('button', 'el-kids__video');
        b.type = 'button'; b.setAttribute('aria-label', `شغّل الفيديو: ${credit}`);
        const thumb = el('img'); thumb.alt = ''; thumb.loading = 'lazy';
        thumb.src = `https://img.youtube.com/vi/${encodeURIComponent(youtubeId)}/hqdefault.jpg`;
        b.append(thumb, el('span', 'el-kids__play', '▶'));
        b.addEventListener('click', () => {
            const frame = el('iframe');
            frame.title = credit;
            frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(youtubeId)}?autoplay=1&rel=0`;
            frame.allow = 'autoplay; encrypted-media; picture-in-picture';
            frame.allowFullscreen = true;
            b.replaceChildren(frame);
            b.removeAttribute('aria-label');
        }, { once: true });
        const line = el('p', 'el-kids__credit', 'المصدر: ');
        const link = el('a', '', credit);
        link.href = `https://www.youtube.com/watch?v=${encodeURIComponent(youtubeId)}`;
        link.target = '_blank'; link.rel = 'noopener noreferrer';
        line.append(link);
        wrap.append(b, line);
        return wrap;
    }

    // ---------- extra sound effects (respect the learner's sound setting) ----------
    let fxContext;
    function fx(kind) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass || !window.ElearningDevicePreferences?.soundEnabled?.() || document.hidden) return;
        try {
            if (!fxContext || fxContext.state === 'closed') fxContext = new AudioContextClass();
            const audio = fxContext;
            if (audio.state === 'suspended') audio.resume();
            const now = audio.currentTime;
            const burst = (start, length, from, to, volume, q) => {
                const buffer = audio.createBuffer(1, Math.ceil(audio.sampleRate * length), audio.sampleRate);
                const samples = buffer.getChannelData(0);
                for (let i = 0; i < samples.length; i++) samples[i] = Math.random() * 2 - 1;
                const source = audio.createBufferSource(); source.buffer = buffer;
                const filter = audio.createBiquadFilter(); filter.type = 'bandpass'; filter.Q.value = q;
                filter.frequency.setValueAtTime(from, start);
                filter.frequency.exponentialRampToValueAtTime(to, start + length * .8);
                const gain = audio.createGain();
                gain.gain.setValueAtTime(.0001, start);
                gain.gain.linearRampToValueAtTime(volume, start + Math.min(.12, length / 4));
                gain.gain.exponentialRampToValueAtTime(.001, start + length);
                source.connect(filter).connect(gain).connect(audio.destination);
                source.onended = () => { source.disconnect(); filter.disconnect(); gain.disconnect(); };
                source.start(start); source.stop(start + length);
            };
            if (kind === 'whoosh') burst(now, .45, 300, 2400, .12, 1.2);
            if (kind === 'applause') {
                for (let i = 0; i < 28; i++) {
                    const f = 900 + Math.random() * 1500;
                    burst(now + Math.random() * 1.6, .06, f, f, .05 + Math.random() * .05, .8);
                }
            }
        } catch { /* Sound effects are optional. */ }
    }

    // ---------- saved stars and sticker (this device only) ----------
    const storeKey = `el-kids-lesson:${data.lessonId}`;
    function loadSaved() {
        try { return JSON.parse(localStorage.getItem(storeKey)) || {}; } catch { return {}; }
    }
    function saveStars(lit) {
        const saved = loadSaved();
        const next = { best: Math.max(saved.best || 0, lit), sticker: Boolean(saved.sticker || lit >= 2) };
        try { localStorage.setItem(storeKey, JSON.stringify(next)); } catch { /* Private mode: keep going. */ }
        return next;
    }
    function starRow(lit, animate) {
        const stars = el('div', 'el-kids__stars');
        for (let i = 0; i < 3; i++) stars.append(el('span', i < lit ? 'is-lit' : '', '⭐'));
        if (!animate) stars.classList.add('is-still');
        return stars;
    }
    function sticker() {
        const s = data.review.sticker || {};
        const box = el('div', 'el-kids__sticker');
        box.insertAdjacentHTML('beforeend', ICONS[s.icon] || ICONS.haikal);
        box.append(el('span', 'el-kids__sticker-text', s.text || data.title));
        return box;
    }

    const ICONS = {
        tower: '<svg viewBox="0 0 64 80" aria-hidden="true"><path d="M32 2v10M27 7h10" stroke="#243a51" stroke-width="3" stroke-linecap="round"/><path d="M20 26 32 12l12 14z" fill="#6d4c41"/><rect x="20" y="26" width="24" height="50" rx="2" fill="#fbf1dd" stroke="#6d4c41" stroke-width="3"/><path d="M26 46v-6a6 6 0 0 1 12 0v6z" fill="#243a51"/><path d="M28 44c0-4 1-7 4-7s4 3 4 7z" fill="#e4a11b"/><rect x="28" y="56" width="8" height="20" rx="4" fill="#6d4c41"/></svg>',
        haikal: '<svg viewBox="0 0 80 80" aria-hidden="true"><path d="M40 4v12M34 10h12" stroke="#243a51" stroke-width="3" stroke-linecap="round"/><path d="M8 76V44a32 28 0 0 1 64 0v32z" fill="#fbf1dd" stroke="#6d4c41" stroke-width="3"/><path d="M26 76V52a14 14 0 0 1 28 0v24z" fill="#c62828" opacity=".85"/><rect x="33" y="58" width="14" height="10" rx="2" fill="#e4a11b"/></svg>',
        cross: '<svg viewBox="0 0 80 80" aria-hidden="true"><path d="M32 6h16v20h20v16H48v32H32V42H12V26h20z" fill="#e4a11b" stroke="#6d4c41" stroke-width="3" stroke-linejoin="round"/><circle cx="40" cy="34" r="4" fill="#fbf1dd"/></svg>',
        chalice: '<svg viewBox="0 0 80 80" aria-hidden="true"><path d="M20 8h40c0 18-8 30-20 30S20 26 20 8z" fill="#e4a11b" stroke="#6d4c41" stroke-width="3" stroke-linejoin="round"/><path d="M26 16h28" stroke="#c62828" stroke-width="3"/><path d="M40 20v8M36 24h8" stroke="#fbf1dd" stroke-width="3" stroke-linecap="round"/><path d="M40 38v22" stroke="#6d4c41" stroke-width="5"/><path d="M26 74c2-8 8-12 14-12s12 4 14 12z" fill="#e4a11b" stroke="#6d4c41" stroke-width="3" stroke-linejoin="round"/></svg>'
    };

    // ---------- sparkles ----------
    const sparkles = host.querySelector('.el-kids__sparkles');
    if (!reduceMotion) {
        for (let i = 0; i < 18; i++) {
            const s = el('i', '', i % 3 ? '✦' : '✧');
            s.style.left = `${(i * 37) % 100}%`;
            s.style.top = `${(i * 53) % 100}%`;
            s.style.fontSize = `${12 + (i * 7) % 22}px`;
            s.style.animationDelay = `${(i % 6) * .5}s`;
            sparkles.append(s);
        }
    }


    // ---------- hymn clips: the opening verse(s) of a library recording ----------
    // One shared <audio>; a clip plays from the start to its `end` second, then fades.
    // Auto-play happens only after the child taps a station and when lesson sounds are on.
    let enteredByChild = false;
    let stepNext = null;
    const hymn = (() => {
        const audio = new Audio();
        audio.preload = 'none';
        let current = null, fade = null;
        const ICON_PLAY = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>';
        const ICON_PAUSE = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M7 5h4v14H7zM13 5h4v14h-4z" fill="currentColor"/></svg>';
        const soundOn = () => window.ElearningDevicePreferences?.soundEnabled?.() !== false;
        function paint(b, on) {
            b.classList.toggle('is-playing', on);
            b.querySelector('.el-kids__clip-btn').innerHTML = on ? ICON_PAUSE : ICON_PLAY;
            b.querySelector('.el-kids__clip-btn').setAttribute('aria-label', b.dataset.name ? `${on ? 'وقّف' : 'اسمع'}: ${b.dataset.name}` : (on ? 'وقّف' : 'اسمع'));
        }
        function stop() {
            clearInterval(fade); fade = null;
            duck(false);
            audio.pause();
            if (sc.widget) sc.widget.pause();
            if (current) { paint(current.node, false); current.node.style.setProperty('--p', '0'); }
            current = null;
        }
        // SoundCloud tracks (playlist clips the library has no file for) play through one
        // hidden widget iframe; the same start/end/fade rules apply.
        const sc = { frame: null, widget: null, ready: null, url: '' };
        function scLoad(url) {
            if (sc.ready) return sc.ready;
            sc.ready = new Promise((resolve, reject) => {
                const go = () => {
                    sc.frame = el('iframe', 'el-kids__sc');
                    sc.frame.title = 'SoundCloud'; sc.frame.allow = 'autoplay'; sc.frame.setAttribute('aria-hidden', 'true'); sc.frame.tabIndex = -1;
                    sc.url = url;
                    sc.frame.src = 'https://w.soundcloud.com/player/?url=' + encodeURIComponent(url) + '&auto_play=false&visual=false&show_artwork=false&sharing=false&buying=false&download=false';
                    document.body.append(sc.frame);
                    sc.widget = window.SC.Widget(sc.frame);
                    sc.widget.bind(window.SC.Widget.Events.PLAY_PROGRESS, e => tick(e.currentPosition / 1000));
                    sc.widget.bind(window.SC.Widget.Events.FINISH, stop);
                    sc.widget.bind(window.SC.Widget.Events.READY, () => resolve(sc.widget));
                    setTimeout(() => reject(new Error('soundcloud timeout')), 15000);
                };
                if (window.SC?.Widget) return go();
                const tag = document.createElement('script');
                tag.src = 'https://w.soundcloud.com/player/api.js';
                tag.onload = go; tag.onerror = reject;
                document.head.append(tag);
            });
            return sc.ready;
        }
        let vol = 1;
        function setVol(v) { vol = v; if (current?.clip.sc) sc.widget?.setVolume(Math.round(v * 100)); else audio.volume = v; }
        // A clip that ends by itself (not stopped by the child) calls its onEnd.
        function finish() { const done = current?.onEnd; stop(); done?.(); }
        function play(node, clip, onEnd) {
            stop();
            current = { node, clip, onEnd };
            duck(true);
            paint(node, true);
            vol = 1;
            if (clip.sc) {
                scLoad(clip.sc).then(w => {
                    if (current?.node !== node) return;
                    const start = () => { w.setVolume(100); w.seekTo((clip.start || 0) * 1000); w.play(); };
                    if (sc.url === clip.sc) start();
                    else { sc.url = clip.sc; w.load(clip.sc, { auto_play: false, visual: false, callback: () => { if (current?.node === node) start(); } }); }
                }).catch(() => { if (current?.node === node) stop(); });
                return;
            }
            if (audio.dataset.src !== clip.src) { audio.src = clip.src; audio.dataset.src = clip.src; }
            audio.currentTime = clip.start || 0; audio.volume = 1;
            audio.play().catch(() => { if (current?.node === node) stop(); });
        }
        function tick(t) {
            if (!current) return;
            const { node, clip } = current;
            const start = clip.start || 0, end = clip.end || (clip.sc ? 30 : audio.duration);
            node.style.setProperty('--p', String(Math.max(0, Math.min(1, (t - start) / (end - start)))));
            if (!fade && t >= end - 1.5) {
                fade = setInterval(() => {
                    setVol(Math.max(0, vol - .1));
                    if (vol <= .05) finish();
                }, 120);
            }
        }
        audio.addEventListener('timeupdate', () => { if (current && !current.clip.sc) tick(audio.currentTime); });
        audio.addEventListener('ended', finish);
        document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
        function button(clip, autoplay, onEnd) {
            const node = el('div', 'el-kids__clip');
            node.dataset.name = clip.name || '';
            const b = el('button', 'el-kids__clip-btn'); b.type = 'button';
            node.append(b);
            // A voice clip has no name: the play/stop icon alone.
            if (clip.name) node.append(el('span', 'el-kids__clip-name', clip.name));
            else node.classList.add('is-icon');
            if (clip.page || clip.sc) {
                const link = el('a', 'el-kids__clip-link');
                link.href = clip.page || clip.sc; link.target = '_blank'; link.rel = 'noopener';
                link.setAttribute('aria-label', `اللحن كامل: ${clip.name}`); link.title = 'اللحن كامل';
                link.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>';
                node.append(link);
            }
            paint(node, false);
            b.addEventListener('click', () => { if (current?.node === node) stop(); else play(node, clip, onEnd); });
            // Browsers (iPhone included) may refuse sound before the first tap: the button stays.
            if (autoplay && soundOn()) setTimeout(() => { if (node.isConnected) play(node, clip, onEnd); }, 350);
            return node;
        }
        return { button, stop };
    })();
    // Background music is quieter (ducked) while a clip plays; see music below.
    function duck(on) { music?.duck(on); }
    // data.music = { src }: a soft loop under the lesson, started by the child's first tap
    // (browsers refuse sound before it), off with the 🎵 button, remembered on this device.
    const music = data.music?.src ? (() => {
        const KEY = 'el-kids-music-off';
        const LOUD = data.music.volume || .12, QUIET = LOUD / 4;
        const audio = new Audio(); audio.loop = true; audio.preload = 'none'; audio.volume = 0;
        let target = LOUD, fader = null, off = false;
        try { off = localStorage.getItem(KEY) === '1'; } catch { /* keep default */ }
        const soundOn = () => window.ElearningDevicePreferences?.soundEnabled?.() !== false;
        function fadeTo(v) {
            target = v; clearInterval(fader);
            fader = setInterval(() => {
                const d = target - audio.volume;
                if (Math.abs(d) < .01) { audio.volume = target; clearInterval(fader); if (!target) audio.pause(); return; }
                audio.volume = Math.max(0, Math.min(1, audio.volume + Math.sign(d) * .01));
            }, 40);
        }
        function start() {
            if (off || !soundOn() || document.hidden) return;
            if (!audio.src) audio.src = data.music.src;
            audio.play().then(() => fadeTo(ducked ? QUIET : LOUD)).catch(() => { /* waits for the next tap */ });
        }
        let ducked = false;
        const toggle = el('button', 'el-kids__tab el-kids__music');
        toggle.type = 'button';
        function paint() { toggle.textContent = off ? '🎵✕' : '🎵'; toggle.setAttribute('aria-pressed', String(!off)); toggle.setAttribute('aria-label', off ? 'شغّل المزيكا' : 'وقّف المزيكا'); }
        toggle.addEventListener('click', e => {
            e.stopPropagation();
            off = !off; paint();
            try { localStorage.setItem(KEY, off ? '1' : '0'); } catch { /* keep going */ }
            if (off) fadeTo(0); else start();
        });
        paint();
        host.querySelector('.el-kids__tabs')?.append(toggle);
        host.addEventListener('pointerdown', () => { if (audio.paused) start(); });
        document.addEventListener('visibilitychange', () => { if (document.hidden) { clearInterval(fader); audio.pause(); } });
        return { duck(on) { ducked = on; if (!audio.paused) fadeTo(on ? QUIET : LOUD); } };
    })() : null;
    // The teacher's voice: data.voice = { intro }, and step items may carry voice: src.
    const voiceClip = src => ({ name: '', src });

    // ---------- drawings for the diagram step ----------
    // Scenes are plain SVG groups (kd-*), coloured in elearning-kids-diagram.css.
    const DIAGRAMS = {
        church: '<svg class="el-kids__dg-svg" viewBox="0 58 360 516" focusable="false"><g class="kd-scene" data-scene="ask"><ellipse class="kd-shadow" cx="180" cy="486" rx="140" ry="14"/><path class="kd-dark" d="M44 480V330a62 62 0 0 1 124 0v-20h16V190l34-52 34 52v120h64v170z"/><path class="kd-dark" d="M214 100h8v14h14v8h-14v22h-8v-22h-14v-8h14z"/><text class="kd-q" x="180" y="400">؟</text></g><g class="kd-scene" data-scene="cross"><path class="kd-shadow" d="M142 152a48 48 0 0 1 96 0v78h84v96h-84v150h-96V326H58v-96h84z"/><path class="kd-stone" d="M132 142a48 48 0 0 1 96 0v78h84v96h-84v150h-96V316H48v-96h84z"/><path class="kd-line" d="M180 98v122M180 316v146M52 268h80M228 268h80"/><circle class="kd-stone2" cx="180" cy="268" r="42"/><circle class="kd-line" cx="180" cy="268" r="28"/><path class="kd-gold" d="M175 246h10v15h15v10h-15v20h-10v-20h-15v-10h15z"/><g class="kd-people"><g style="--x:26px;--y:26px"><path class="kd-gold" d="M49 174v-10a13 13 0 0 1 26 0v10z"/><circle cx="62" cy="141" r="9" fill="#e9b98a"/></g><g style="--x:-26px;--y:26px"><path class="kd-light" d="M285 174v-10a13 13 0 0 1 26 0v10z"/><circle cx="298" cy="141" r="9" fill="#e9b98a"/></g><g style="--x:28px;--y:-26px"><path class="kd-light" d="M53 424v-10a13 13 0 0 1 26 0v10z"/><circle cx="66" cy="391" r="9" fill="#e9b98a"/></g><g style="--x:-28px;--y:-26px"><path class="kd-gold" d="M283 424v-10a13 13 0 0 1 26 0v10z"/><circle cx="296" cy="391" r="9" fill="#e9b98a"/></g><g style="--x:24px;--y:-24px"><path class="kd-gold" d="M79 524v-10a13 13 0 0 1 26 0v10z"/><circle cx="92" cy="491" r="9" fill="#e9b98a"/></g><g style="--x:-24px;--y:-24px"><path class="kd-light" d="M257 524v-10a13 13 0 0 1 26 0v10z"/><circle cx="270" cy="491" r="9" fill="#e9b98a"/></g></g></g><g class="kd-scene" data-scene="circle"><circle class="kd-shadow" cx="188" cy="300" r="112"/><circle class="kd-stone" cx="180" cy="290" r="112"/><circle class="kd-stone2" cx="180" cy="290" r="78"/><circle class="kd-line" cx="180" cy="290" r="50"/><path class="kd-line" d="M180 178v34M180 368v34M68 290h34M258 290h34M101 211l24 24M235 345l24 24M259 211l-24 24M125 345l-24 24"/><path class="kd-gold" d="M173 259h14v21h21v14h-21v28h-14v-28h-21v-14h21z"/><g class="kd-ring"><circle class="kd-goldline" cx="180" cy="290" r="146" stroke-dasharray="26 19.9"/></g></g><g class="kd-scene" data-scene="ship"><path class="kd-wave kd-sea2 is-back" d="M-20 430q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0V600H-20z"/><g class="kd-boat"><path class="kd-stone" d="M112 356v-74h96v74z"/><path class="kd-stone2" d="M112 284a48 44 0 0 1 96 0z"/><path class="kd-gold" d="M156 208h8v12h12v8h-12v16h-8v-16h-12v-8h12z"/><path class="kd-stone" d="M214 356V214l22-32 22 32v142z"/><path class="kd-gold" d="M232 148h8v12h12v8h-12v16h-8v-16h-12v-8h12z"/><path class="kd-wine" d="M146 356v-32a14 14 0 0 1 28 0v32z"/><path class="kd-dark" d="M227 262v-20a9 9 0 0 1 18 0v20z"/><path class="kd-wood" d="M40 356h280c-8 56-40 92-84 92H124c-44 0-76-36-84-92z"/><path d="M52 384h256M66 412h228" fill="none" stroke="#6d4524" stroke-width="3"/></g><path class="kd-wave kd-sea" d="M-20 462q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0q30 -26 60 0t60 0V600H-20z"/></g><g class="kd-scene kd-plan" data-scene="plan"><g class="kd-zone" data-zone="nave" data-tap="nave" data-name="مكان الشعب"><path class="kd-stone" d="M36 540V140A38 38 0 0 1 112 140H116A64 64 0 0 1 244 140H248A38 38 0 0 1 324 140V540Z"/><rect class="kd-dark" x="152" y="534" width="56" height="12"/><g fill="#a9713f"><rect x="62" y="292" width="98" height="13" rx="4"/><rect x="200" y="292" width="98" height="13" rx="4"/><rect x="62" y="320" width="98" height="13" rx="4"/><rect x="200" y="320" width="98" height="13" rx="4"/><rect x="62" y="348" width="98" height="13" rx="4"/><rect x="200" y="348" width="98" height="13" rx="4"/><rect x="62" y="376" width="98" height="13" rx="4"/><rect x="200" y="376" width="98" height="13" rx="4"/><rect x="62" y="404" width="98" height="13" rx="4"/><rect x="200" y="404" width="98" height="13" rx="4"/><rect x="62" y="432" width="98" height="13" rx="4"/><rect x="200" y="432" width="98" height="13" rx="4"/></g></g><g class="kd-zone" data-zone="haikal"><path class="kd-stone2" d="M36 248V140A38 38 0 0 1 112 140H116A64 64 0 0 1 244 140H248A38 38 0 0 1 324 140V248Z"/><g data-tap="apse" data-name="حضن الآب"><path class="kd-light" d="M124 146A56 56 0 0 1 236 146Z"/><path class="kd-glow" d="M124 146A56 56 0 0 1 236 146Z"/><text class="kd-label kd-name" x="180" y="134">حضن الآب</text></g><g data-tap="altar" data-name="المذبح"><rect class="kd-hit" x="44" y="152" width="272" height="80"/><rect class="kd-wine" x="53" y="168" width="42" height="32" rx="5" stroke="#f0b429" stroke-width="3"/><path class="kd-gold" d="M71 172h6v9h9v6h-9v12h-6v-12h-9v-6h9z"/><rect class="kd-wine" x="147" y="162" width="66" height="44" rx="5" stroke="#f0b429" stroke-width="3"/><path class="kd-gold" d="M176 168h8v12h12v8h-12v16h-8v-16h-12v-8h12z"/><rect class="kd-wine" x="265" y="168" width="42" height="32" rx="5" stroke="#f0b429" stroke-width="3"/><path class="kd-gold" d="M283 172h6v9h9v6h-9v12h-6v-12h-9v-6h9z"/><rect class="kd-glow" x="143" y="158" width="74" height="52" rx="8"/><text class="kd-label kd-name" x="180" y="231">المذبح</text></g><path d="M38 248h112M210 248h112" stroke="#8e1b2c" stroke-width="9" fill="none"/><path class="kd-glow is-zone" d="M36 248V140A38 38 0 0 1 112 140H116A64 64 0 0 1 244 140H248A38 38 0 0 1 324 140V248Z"/><g class="kd-name"><rect class="kd-pill" x="126" y="246" width="108" height="34" rx="17"/><text class="kd-label" x="180" y="271">الهيكل</text></g></g><g class="kd-zone" data-zone="manara" data-tap="manara" data-name="المنارة"><rect class="kd-stone" x="18" y="452" width="100" height="108" rx="8"/><g class="kd-bell"><path class="kd-gold" d="M68 464a6 6 0 0 1 6 6c13 3 17 14 18 34l7 9H37l7-9c1-20 5-31 18-34a6 6 0 0 1 6-6z" stroke="#7a5608" stroke-width="3" stroke-linejoin="round"/><circle cx="68" cy="518" r="6" fill="#7a5608"/></g><rect class="kd-glow" x="18" y="452" width="100" height="108" rx="8"/><text class="kd-label kd-name" x="68" y="549">المنارة</text></g></g></svg>'
    };

    // ---------- step builders ----------
    const builders = {
        doors(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__q', step.question), el('p', 'el-kids__hint', step.hint));
            const grid = el('div', 'el-kids__doors');
            step.doors.forEach(door => {
                const b = el('button', 'el-kids__door');
                b.type = 'button';
                b.insertAdjacentHTML('beforeend', ICONS[door.icon] || '');
                b.append(document.createTextNode(door.name));
                const reveal = el('span', 'el-kids__reveal');
                if (door.photo) reveal.append(photo(door.photo, 'el-kids__door-photo'));
                reveal.append(document.createTextNode(door.reveal));
                b.append(reveal);
                b.setAttribute('aria-expanded', 'false');
                b.addEventListener('click', () => {
                    if (b.classList.contains('is-open')) return;
                    b.classList.add('is-open'); b.setAttribute('aria-expanded', 'true');
                    fx('whoosh'); sound('correct');
                });
                grid.append(b);
            });
            box.append(grid);
            return box;
        },
        notes(step) {
            const box = card(step.label);
            if (step.photo) box.append(photo());
            step.notes.forEach(note => box.append(rich(el('div', 'el-kids__note'), note)));
            return box;
        },
        refs(step) {
            // Where the lesson comes from, so older learners (and parents) can go deeper.
            const box = card(step.label);
            if (step.text) box.append(el('p', 'el-kids__hint', step.text));
            const list = el('ul', 'el-kids__refs');
            step.items.forEach(item => {
                if (!/^(https:\/\/|\/(?!\/))/.test(item.url)) return;
                const a = el('a'); a.href = item.url; a.target = '_blank'; a.rel = 'noopener';
                a.append(el('span', '', item.icon || '🔗'), el('span', '', item.title));
                const li = el('li'); li.append(a); list.append(li);
            });
            box.append(list);
            return box;
        },
        gallery(step) {
            const box = card(step.label);
            if (step.text) box.append(el('p', 'el-kids__q', step.text));
            const grid = el('div', 'el-kids__gallery');
            step.items.forEach(item => {
                const fig = el('figure', 'el-kids__figure');
                fig.append(photo(item), el('figcaption', '', item.caption));
                grid.append(fig);
            });
            box.append(grid);
            if (step.credit) box.append(el('p', 'el-kids__credit', step.credit));
            return box;
        },
        flips(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__hint', step.hint));
            const grid = el('div', 'el-kids__flips');
            step.cards.forEach(c => {
                const b = el('button', 'el-kids__flip');
                b.type = 'button'; b.setAttribute('aria-pressed', 'false');
                const inner = el('div', 'el-kids__flip-in');
                const front = el('div', 'el-kids__face el-kids__front', c.front);
                front.append(el('small', '', 'دوس عليّا'));
                const back = rich(el('div', 'el-kids__face el-kids__back'), c.back);
                back.setAttribute('aria-hidden', 'true');
                inner.append(front, back); b.append(inner);
                b.addEventListener('click', () => {
                    const on = b.classList.toggle('is-on');
                    b.setAttribute('aria-pressed', String(on));
                    back.setAttribute('aria-hidden', String(!on));
                    front.setAttribute('aria-hidden', String(on));
                });
                grid.append(b);
            });
            box.append(grid);
            return box;
        },
        sequence(step) {
            // Master-detail: the numbered strip shows the order, the big panel explains one move.
            const box = card(step.label);
            box.append(el('p', 'el-kids__hint', step.hint));
            const layout = el('div', 'el-kids__seq');
            const strip = el('div', 'el-kids__seq-strip');
            strip.setAttribute('role', 'tablist'); strip.setAttribute('aria-label', step.label);
            const detail = el('div', 'el-kids__seq-detail');
            detail.setAttribute('role', 'tabpanel'); detail.setAttribute('aria-live', 'polite');
            const seen = new Set();
            let at = 0, timer = null;
            const thumbs = step.items.map((item, i) => {
                const b = el('button', 'el-kids__seq-thumb');
                b.type = 'button'; b.setAttribute('role', 'tab');
                b.append(el('span', 'el-kids__seq-num', arabicNumber(i + 1)), crop(item.panel, item.alt, 'el-kids__crop is-thumb'), el('span', 'el-kids__seq-word', item.word));
                b.addEventListener('click', () => { stop(); show(i, true); });
                strip.append(b);
                return b;
            });
            const play = el('button', 'el-kids__btn is-light el-kids__seq-play', '▶ شغّل الترتيب'); play.type = 'button';
            const voiced = step.items.some(item => item.voice);
            function show(i, byChild, auto) {
                at = i;
                const item = step.items[i];
                thumbs.forEach((t, k) => { t.setAttribute('aria-selected', String(k === i)); t.classList.toggle('is-on', k === i); t.classList.toggle('is-seen', seen.has(k) || k === i); });
                const text = el('div', 'el-kids__seq-text');
                text.append(el('span', 'el-kids__seq-big', `${arabicNumber(i + 1)}. ${item.word}`), rich(el('p', 'el-kids__seq-where'), [{ b: item.where }]), rich(el('p', ''), item.why));
                const nav = el('div', 'el-kids__seq-nav');
                if (i < step.items.length - 1) {
                    const nextMove = el('button', 'el-kids__btn', 'الحركة اللي بعدها ←'); nextMove.type = 'button';
                    nextMove.addEventListener('click', () => { stop(); show(i + 1, true); });
                    nav.append(nextMove);
                }
                if (item.voice) {
                    const row = el('div', 'el-kids__clips');
                    const onEnd = auto && i < step.items.length - 1 ? () => { if (auto() && play.isConnected) show(i + 1, true, auto); } : (auto ? stop : undefined);
                    row.append(hymn.button(voiceClip(item.voice), byChild, onEnd));
                    text.append(row);
                }
                text.append(nav);
                detail.replaceChildren(crop(item.panel, item.alt, 'el-kids__crop is-big'), text);
                const first = !seen.has(i);
                seen.add(i);
                if (byChild && first) sound(seen.size === step.items.length ? 'complete' : 'correct');
                if (byChild && seen.size === step.items.length && first) celebrate();
            }
            function stop() { if (timer) { clearInterval(timer); timer = null; play.textContent = '▶ شغّل الترتيب'; } }
            play.addEventListener('click', () => {
                if (timer) { stop(); hymn.stop(); return; }
                play.textContent = '⏸ وقّف';
                if (voiced) {
                    // Each move waits for its clip to end; the timer only marks "playing".
                    timer = setInterval(() => { if (!play.isConnected) stop(); }, 1000);
                    show(0, true, () => Boolean(timer));
                    return;
                }
                show(0, true);
                timer = setInterval(() => {
                    if (!play.isConnected || at >= step.items.length - 1) { stop(); return; }
                    show(at + 1, true);
                }, 3500);
            });
            layout.append(strip, detail);
            const center = el('div', 'el-kids__center'); center.append(play);
            box.append(layout, center);
            show(0, false);
            return box;
        },
        tools(step) {
            // Master-detail: tap a tool to see its picture, what it is, and its video.
            const box = card(step.label);
            box.append(el('p', 'el-kids__hint', step.hint));
            const layout = el('div', 'el-kids__seq el-kids__tools');
            const strip = el('div', 'el-kids__seq-strip');
            strip.setAttribute('role', 'tablist'); strip.setAttribute('aria-label', step.label);
            const detail = el('div', 'el-kids__seq-detail');
            detail.setAttribute('role', 'tabpanel'); detail.setAttribute('aria-live', 'polite');
            const seen = new Set();
            const thumbs = step.items.map((item, i) => {
                const b = el('button', 'el-kids__seq-thumb');
                b.type = 'button'; b.setAttribute('role', 'tab');
                b.append(framed(item.photo, 'el-kids__tool-pic is-thumb'), el('span', 'el-kids__seq-word', item.name));
                b.addEventListener('click', () => show(i, true));
                strip.append(b);
                return b;
            });
            function show(i, byChild) {
                const item = step.items[i];
                thumbs.forEach((t, k) => { t.setAttribute('aria-selected', String(k === i)); t.classList.toggle('is-on', k === i); t.classList.toggle('is-seen', seen.has(k) || k === i); });
                const text = el('div', 'el-kids__seq-text');
                text.append(el('span', 'el-kids__seq-big', item.name));
                item.notes.forEach(note => text.append(rich(el('p', ''), note)));
                if (item.video) text.append(videoButton(item.video.youtubeId, item.video.credit));
                if (i < step.items.length - 1) {
                    const nav = el('div', 'el-kids__seq-nav');
                    const nextTool = el('button', 'el-kids__btn', `${step.next || 'اللي بعده'} ←`); nextTool.type = 'button';
                    nextTool.addEventListener('click', () => show(i + 1, true));
                    nav.append(nextTool); text.append(nav);
                }
                detail.replaceChildren(framed(item.photo, 'el-kids__tool-pic is-big'), text);
                const first = !seen.has(i);
                seen.add(i);
                if (byChild && first) sound(seen.size === step.items.length ? 'complete' : 'correct');
                if (byChild && first && seen.size === step.items.length) celebrate();
            }
            layout.append(strip, detail);
            box.append(layout);
            show(0, false);
            return box;
        },
        order(step) {
            // Tap the pictures in the order of the prayer; each slot names the next word.
            const box = card(step.label);
            const hint = el('p', 'el-kids__hint', step.hint); hint.setAttribute('role', 'status');
            const slots = el('ol', step.text ? 'el-kids__order-slots is-text' : 'el-kids__order-slots');
            const pool = el('div', 'el-kids__order-pool');
            let next = 0;
            const slotNodes = step.items.map((item, i) => {
                const li = el('li', 'el-kids__order-slot');
                li.append(el('span', 'el-kids__seq-num', arabicNumber(i + 1)));
                if (!step.text) li.append(el('span', 'el-kids__order-word', item.word));
                slots.append(li);
                return li;
            });
            const mark = () => slotNodes.forEach((s, k) => s.classList.toggle('is-next', k === next));
            const shuffled = step.items.map((item, i) => ({ item, i }));
            for (let k = shuffled.length - 1; k > 0; k--) { const j = Math.floor(Math.random() * (k + 1)); [shuffled[k], shuffled[j]] = [shuffled[j], shuffled[k]]; }
            if (shuffled.every((x, k) => x.i === k)) shuffled.push(shuffled.shift());
            shuffled.forEach(({ item, i }) => {
                const b = el('button', step.text ? 'el-kids__order-tile is-text' : 'el-kids__order-tile');
                b.type = 'button';
                if (step.text) b.textContent = item.word;
                else { b.setAttribute('aria-label', item.alt); b.append(crop(item.panel, item.alt, 'el-kids__crop is-thumb')); }
                b.addEventListener('click', () => {
                    if (i === next) {
                        b.disabled = true; b.classList.add('is-done');
                        slotNodes[i].classList.add('is-done');
                        slotNodes[i].append(step.text ? el('span', 'el-kids__order-word', item.word) : crop(item.panel, item.alt, 'el-kids__crop is-mini'));
                        next++; mark();
                        const finished = next === step.items.length;
                        hint.textContent = finished ? (step.done || '🎉 برافو! رشمت الصليب بالترتيب الصح') : step.text ? 'صح! 👏 و بعدها؟' : `صح! 👏 دلوقتي: ${step.items[next].word}`;
                        sound(finished ? 'complete' : 'correct');
                        if (finished) { celebrate(); pool.hidden = true; }
                    } else {
                        b.classList.add('el-kids__shake'); setTimeout(() => b.classList.remove('el-kids__shake'), 400);
                        sound('wrong'); hint.textContent = step.text ? 'قرّبت! فكّر تاني 💪' : `قرّبت! دوّر على صورة: ${step.items[next].word} 💪`;
                    }
                });
                pool.append(b);
            });
            mark();
            box.append(hint, slots, pool);
            return box;
        },
        stations(step) {
            // Journey map: tap a station to read it and hear the opening of its hymn.
            const box = card(step.label);
            box.append(el('p', 'el-kids__hint', step.hint));
            const road = el('div', 'el-kids__road');
            road.setAttribute('role', 'tablist'); road.setAttribute('aria-label', step.label);
            const detail = el('div', 'el-kids__station');
            detail.setAttribute('role', 'tabpanel'); detail.setAttribute('aria-live', 'polite');
            const seen = new Set();
            const stars = new Set();
            const quizzes = step.stations.filter(st => st.quiz).length;
            const starBox = el('span', 'el-kids__stars');
            starBox.setAttribute('aria-live', 'polite');
            const paintStars = () => { starBox.textContent = `⭐ ${arabicNumber(stars.size)} / ${arabicNumber(quizzes)}`; starBox.setAttribute('aria-label', `نجوم التسبحة: ${stars.size} من ${quizzes}`); };
            paintStars();
            const stops = step.stations.map((st, i) => {
                const b = el('button', 'el-kids__stop');
                b.type = 'button'; b.setAttribute('role', 'tab');
                b.append(el('span', 'el-kids__stop-icon', st.icon), el('span', 'el-kids__stop-num', arabicNumber(i + 1)), el('span', 'el-kids__stop-name', st.name));
                b.addEventListener('click', () => show(i, true));
                road.append(b);
                return b;
            });
            function show(i, byChild, auto) {
                const st = step.stations[i];
                hymn.stop();
                stops.forEach((b, k) => { b.setAttribute('aria-selected', String(k === i)); b.classList.toggle('is-on', k === i); });
                stops[i].classList.add('is-seen');
                const head = el('div', 'el-kids__station-head');
                head.append(el('span', 'el-kids__station-icon', st.icon), el('h3', 'el-kids__station-title', st.title));
                const body = [head, rich(el('p', 'el-kids__station-text'), st.text)];
                if (st.symbol) body.push(rich(el('div', 'el-kids__note is-symbol'), [{ t: '💡 ' }, ...st.symbol]));
                if (st.word) body.push(rich(el('div', 'el-kids__note is-word'), [{ t: '🔑 ' }, ...st.word]));
                if (st.kiahk) body.push(rich(el('div', 'el-kids__note is-kiahk'), [{ t: '🌙 ' }, ...st.kiahk]));
                if (st.more?.length) {
                    const list = el('ul', 'el-kids__more');
                    st.more.forEach(line => list.append(rich(el('li'), line)));
                    body.push(list);
                }
                if (st.clips?.length) {
                    const row = el('div', 'el-kids__clips');
                    st.clips.forEach((clip, k) => row.append(hymn.button(clip, k === 0 && (byChild || auto))));
                    body.push(row);
                }
                if (st.quiz) {
                    const qz = el('div', 'el-kids__qz');
                    qz.append(el('p', 'el-kids__qz-q', `⭐ ${st.quiz.q}`));
                    const opts = el('div', 'el-kids__qz-opts');
                    const why = el('p', 'el-kids__qz-why'); why.setAttribute('role', 'status');
                    st.quiz.choices.forEach((c, k) => {
                        const b = el('button', 'el-kids__qz-opt', c); b.type = 'button';
                        if (stars.has(i) && k === st.quiz.answer) b.classList.add('is-right');
                        b.addEventListener('click', () => {
                            if (k === st.quiz.answer) {
                                b.classList.add('is-right');
                                opts.querySelectorAll('button').forEach(x => { x.disabled = true; });
                                why.textContent = st.quiz.why ? `👏 ${st.quiz.why}` : '👏 برافو!';
                                if (!stars.has(i)) { stars.add(i); paintStars(); sound(stars.size === quizzes ? 'complete' : 'correct'); fx('whoosh'); if (stars.size === quizzes) celebrate(); }
                            } else {
                                b.classList.add('is-wrong'); b.disabled = true;
                                why.textContent = 'قرّبت! فكّر تاني 💪'; sound('wrong');
                            }
                        });
                        opts.append(b);
                    });
                    if (stars.has(i)) { opts.querySelectorAll('button').forEach(x => { x.disabled = true; }); why.textContent = st.quiz.why ? `👏 ${st.quiz.why}` : ''; }
                    qz.append(opts, why);
                    body.push(qz);
                }
                detail.replaceChildren(...body);
                if (byChild) {
                    sound('correct');
                    const first = !seen.has(i); seen.add(i);
                    if (first && seen.size === step.stations.length) { fx('applause'); celebrate(); }
                }
            }
            if (quizzes) { const bar = el('div', 'el-kids__road-bar'); bar.append(starBox); box.append(bar); }
            box.append(road, detail);
            show(0, false, enteredByChild);
            let at = 0;
            stepNext = () => { at = stops.findIndex(b => b.classList.contains('is-on')); if (at < 0 || at >= stops.length - 1) return false; show(at + 1, true); stops[at + 1].scrollIntoView?.({ block: 'nearest', inline: 'center', behavior: 'smooth' }); return true; };
            return box;
        },
        video(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__q', step.text), videoButton(step.youtubeId, step.credit));
            return box;
        },
        match(step) {
            const box = card(step.label);
            const hint = el('p', 'el-kids__hint', step.hint);
            hint.setAttribute('role', 'status');
            const items = el('div', 'el-kids__row');
            const places = el('div', 'el-kids__row');
            let picked = null, matched = 0;
            const select = chip => {
                items.querySelectorAll('.is-selected').forEach(x => x.classList.remove('is-selected'));
                chip.classList.add('is-selected'); picked = chip;
                hint.textContent = `دلوقتي اختار مكان ${chip.dataset.name}`;
            };
            const drop = (chip, place) => {
                if (!chip || !place || place.classList.contains('is-done')) return;
                if (chip.dataset.item === place.dataset.place) {
                    chip.classList.remove('is-selected'); chip.classList.add('is-done'); place.classList.add('is-done');
                    chip.disabled = true; place.disabled = true;
                    place.textContent = `${place.textContent} ← ${chip.textContent}`;
                    matched++; picked = null;
                    const finished = matched === step.items.length;
                    hint.textContent = finished ? '🎉 برافو! كل حاجة في مكانها' : 'صح! كمّل 👏';
                    sound(finished ? 'complete' : 'correct');
                    if (finished) celebrate();
                } else {
                    place.classList.add('el-kids__shake'); setTimeout(() => place.classList.remove('el-kids__shake'), 400);
                    sound('wrong'); hint.textContent = 'قرّبت! جرّب مكان تاني 💪';
                }
            };
            step.items.forEach(item => {
                const chip = el('button', 'el-kids__chip', item.text);
                chip.type = 'button'; chip.dataset.item = item.id; chip.dataset.name = item.name;
                let start = null, ghost = null, over = null, dragged = false;
                chip.addEventListener('pointerdown', e => { start = { x: e.clientX, y: e.clientY }; dragged = false; chip.setPointerCapture(e.pointerId); });
                chip.addEventListener('pointermove', e => {
                    if (!start) return;
                    if (!ghost && Math.hypot(e.clientX - start.x, e.clientY - start.y) > 8) {
                        ghost = chip.cloneNode(true); ghost.classList.add('is-ghost', 'is-selected');
                        ghost.setAttribute('aria-hidden', 'true'); document.body.append(ghost); select(chip);
                    }
                    if (!ghost) return;
                    ghost.style.left = `${e.clientX}px`; ghost.style.top = `${e.clientY}px`;
                    const hit = document.elementFromPoint(e.clientX, e.clientY)?.closest('[data-place]');
                    const target = hit && places.contains(hit) ? hit : null;
                    if (target !== over) { over?.classList.remove('is-over'); over = target; over?.classList.add('is-over'); }
                });
                const end = () => {
                    if (ghost) { ghost.remove(); ghost = null; over?.classList.remove('is-over'); drop(chip, over); over = null; dragged = true; }
                    start = null;
                };
                chip.addEventListener('pointerup', end);
                chip.addEventListener('pointercancel', end);
                chip.addEventListener('click', () => { if (dragged) { dragged = false; return; } select(chip); });
                items.append(chip);
            });
            step.places.forEach(p => {
                const place = el('button', 'el-kids__chip is-place', p.text);
                place.type = 'button'; place.dataset.place = p.id;
                place.addEventListener('click', () => {
                    if (!picked) { hint.textContent = 'اسحب حاجة من فوق الأول 👆'; return; }
                    drop(picked, place);
                });
                places.append(place);
            });
            box.append(hint, items, places);
            return box;
        },
        diagram(step) {
            // One inline drawing (DIAGRAMS[step.scene]) whose state changes per sub-step:
            // step.items = [{ icon, show, focus, title, text, alt, photo }] walks through it
            // (photo = { src, alt, caption, position }: a small real picture, tap to enlarge);
            // step.taps = [{ target, q, done }] asks the child to find places on it.
            const box = card(step.label);
            const layout = el('div', 'el-kids__dg');
            const art = el('div', 'el-kids__dg-art');
            art.innerHTML = DIAGRAMS[step.scene]; // our own markup, never lesson text
            const svg = art.querySelector('svg');
            const text = el('div', 'el-kids__dg-text');
            const draw = (show, focus) => {
                svg.querySelectorAll('.kd-scene').forEach(g => {
                    g.classList.toggle('is-on', g.dataset.scene === show);
                    if (g.dataset.scene !== show) return;
                    if (focus) g.dataset.focus = focus; else delete g.dataset.focus;
                });
            };
            if (step.taps) {
                box.append(el('p', 'el-kids__hint', step.hint));
                art.classList.add('is-tap');
                svg.setAttribute('role', 'group'); svg.setAttribute('aria-label', step.alt);
                draw(step.show);
                const ask = el('p', 'el-kids__q'), say = el('p', 'el-kids__hint');
                say.setAttribute('role', 'status');
                text.append(ask, say);
                const spots = [...svg.querySelectorAll('.kd-scene.is-on [data-tap]')];
                let at = 0;
                const tap = spot => {
                    const goal = step.taps[at];
                    if (!goal || spot.classList.contains('is-right')) return;
                    if (spot.dataset.tap !== goal.target) {
                        spot.classList.add('is-miss'); setTimeout(() => spot.classList.remove('is-miss'), 400);
                        sound('wrong'); say.textContent = 'قرّبت! جرّب مكان تاني 💪';
                        return;
                    }
                    spot.classList.add('is-right');
                    at++;
                    const finished = at === step.taps.length;
                    say.textContent = `👏 ${goal.done}`;
                    ask.textContent = finished ? '🎉 برافو! لقيت كل الأماكن' : step.taps[at].q;
                    sound(finished ? 'complete' : 'correct');
                    if (finished) celebrate();
                };
                spots.forEach(spot => {
                    spot.setAttribute('role', 'button'); spot.setAttribute('tabindex', '0');
                    spot.setAttribute('aria-label', spot.dataset.name);
                    spot.addEventListener('click', () => tap(spot));
                    spot.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); tap(spot); } });
                });
                ask.textContent = step.taps[0].q;
            } else {
                svg.setAttribute('role', 'img');
                const dots = el('div', 'el-kids__dg-dots');
                dots.setAttribute('role', 'group'); dots.setAttribute('aria-label', step.label);
                const seen = new Set();
                let at = 0;
                const marks = step.items.map((item, i) => {
                    const b = el('button', 'el-kids__dg-dot', item.icon); b.type = 'button';
                    b.setAttribute('aria-label', `${arabicNumber(i + 1)}. ${item.title}`);
                    b.addEventListener('click', () => show(i, true));
                    dots.append(b);
                    return b;
                });
                const show = (i, byChild) => {
                    at = i;
                    const item = step.items[i], first = !seen.has(i);
                    seen.add(i);
                    marks.forEach((b, k) => { b.classList.toggle('is-on', k === i); b.classList.toggle('is-seen', seen.has(k)); if (k === i) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current'); });
                    draw(item.show, item.focus);
                    svg.setAttribute('aria-label', item.alt);
                    text.replaceChildren(el('p', 'el-kids__dg-title', item.title), rich(el('p', 'el-kids__dg-line'), item.text));
                    layout.querySelector('.el-kids__dg-photo')?.remove();
                    layout.classList.toggle('has-photo', !!item.photo);
                    if (item.photo) layout.append(zoomPhoto(item.photo));
                    if (byChild && first) { fx('whoosh'); sound(seen.size === step.items.length ? 'complete' : 'correct'); }
                };
                show(0, false);
                stepNext = () => { if (at >= step.items.length - 1) return false; show(at + 1, true); return true; };
                box.append(dots);
            }
            layout.append(art, text);
            box.append(layout);
            return box;
        },
        finish(step) {
            const box = card(step.label);
            box.classList.add('el-kids__center');
            box.append(el('p', 'el-kids__q', step.title));
            const stars = el('div', 'el-kids__stars');
            for (let i = 0; i < 3; i++) stars.append(el('span', 'is-lit', '⭐'));
            const go = el('button', 'el-kids__btn is-gold', step.button);
            go.type = 'button';
            go.addEventListener('click', () => showView('review'));
            box.append(stars, el('p', '', step.text), go);
            return box;
        }
    };

    // ---------- learn view ----------
    const learn = el('div');
    const hero = el('div', 'el-kids__hero');
    hero.append(el('span', 'el-kids__kicker', data.kicker), el('h2', 'el-kids__title', data.title));
    const journey = el('div', 'el-kids__journey');
    journey.setAttribute('aria-label', 'خطوات الدرس');
    hero.append(journey);
    if (data.voice?.intro) {
        const row = el('div', 'el-kids__clips el-kids__voice');
        row.append(hymn.button(voiceClip(data.voice.intro), true));
        hero.append(row);
    }
    const stepHost = el('div');
    stepHost.setAttribute('aria-live', 'polite');
    const nav = el('div', 'el-kids__nav');
    const prev = el('button', 'el-kids__btn is-light', '→ اللي فات'); prev.type = 'button';
    const next = el('button', 'el-kids__btn', 'اللي بعده ←'); next.type = 'button';
    nav.append(prev, next);
    learn.append(hero, stepHost, nav);
    data.steps.forEach((_, i) => journey.append(el('span', '', arabicNumber(i + 1))));
    let current = 0;
    // After the child moves on (next step, next question), show the new screen from its top
    // instead of leaving the page where the old, longer screen ended. In full screen the
    // lesson box scrolls by itself (elearning-kids-focus.js), so only the page is handled here.
    function bringToTop(anchor) {
        if (document.documentElement.classList.contains('el-kids-focus') || !anchor.isConnected) return;
        const margin = parseFloat(getComputedStyle(host).scrollMarginTop) || 0;
        const top = anchor.getBoundingClientRect().top;
        if (top >= margin && top <= window.innerHeight * 0.6) return;
        window.scrollTo({ top: window.scrollY + top - margin, behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    function goStep(i, focus) {
        hymn.stop();
        current = Math.max(0, Math.min(data.steps.length - 1, i));
        const step = data.steps[current];
        enteredByChild = !!focus;
        stepNext = null;
        stepHost.replaceChildren(builders[step.type](step));
        enteredByChild = false;
        [...journey.children].forEach((d, k) => d.classList.toggle('is-done', k <= current));
        prev.disabled = current === 0;
        next.hidden = current === data.steps.length - 1;
        if (step.type === 'finish') { sound('complete'); fx('applause'); celebrate(); }
        if (focus) {
            bringToTop(journey);
            stepHost.querySelector('button, .el-kids__q')?.focus?.({ preventScroll: true });
        }
    }
    prev.addEventListener('click', () => goStep(current - 1, true));
    next.addEventListener('click', () => { if (stepNext?.()) return; goStep(current + 1, true); });

    // ---------- review view ----------
    const review = data.review;
    const reviewView = el('div');
    let qi = 0, score = 0, picks = [];

    // ---------- recorded results (enrolled learners only) ----------
    const QUIZ_URL = '/api/index.php/elearning/quiz?lesson_id=';
    const SUBMIT_URL = '/api/index.php/elearning/submit_quiz';
    const link = { state: 'off', quiz: null, map: null };
    let linkRequest = null;
    const sameText = (a, b) => String(a ?? '').replace(/\s+/g, ' ').trim() === String(b ?? '').replace(/\s+/g, ' ').trim();
    function matchQuiz(quiz) {
        const rows = quiz && quiz.questions;
        if (!Array.isArray(rows) || rows.length !== review.questions.length) return null;
        const map = [];
        for (let i = 0; i < rows.length; i++) {
            const mine = review.questions[i], row = rows[i];
            if (!sameText(mine.prompt, row.prompt) || !Array.isArray(row.answers) || row.answers.length !== mine.answers.length) return null;
            if (!mine.answers.every((text, k) => sameText(text, row.answers[k].answer_text))) return null;
            map.push({ id: row.id, answers: row.answers.map(a => a.id) });
        }
        return map;
    }
    function loadLink() {
        const api = window.ElearningApi;
        if (!api || !data.lessonId) { document.documentElement.classList.remove('el-kids-mode'); return Promise.resolve(link); }
        linkRequest = linkRequest || api.loadSession().then(session => {
            if (!session.authenticated) return link;
            return api.getJson(QUIZ_URL + encodeURIComponent(data.lessonId)).then(res => {
                if (res.enrollment_required) { link.state = 'enroll'; return link; }
                if (!res.quiz) return link;
                const map = matchQuiz(res.quiz);
                if (!map) {
                    // Keep the graded quiz reachable through the reader's own panel.
                    document.documentElement.classList.remove('el-kids-mode');
                    return link;
                }
                Object.assign(link, { state: 'linked', quiz: res.quiz, map });
                return link;
            });
        }).catch(() => link);
        return linkRequest;
    }
    function recordNote(node) {
        loadLink().then(() => {
            if (!node.isConnected) return;
            if (link.state === 'enroll') node.textContent = '📝 اشترك في الكورس عشان نتيجتك تتسجل للخادم';
            else if (link.state === 'linked' && link.quiz.attempts_remaining > 0) node.textContent = `📝 أول جولة ليك هتتسجل للخادم (فاضل ${attemptsText(link.quiz.attempts_remaining)})`;
            else if (link.state === 'linked') node.textContent = '📝 المحاولات المتسجلة خلصت، العب للتدريب براحتك';
            node.hidden = !node.textContent;
        });
    }
    function newSubmissionId() {
        if (window.crypto?.randomUUID) return window.crypto.randomUUID();
        const b = window.crypto.getRandomValues(new Uint8Array(16));
        b[6] = (b[6] & 0x0f) | 0x40; b[8] = (b[8] & 0x3f) | 0x80;
        const h = [...b].map(x => x.toString(16).padStart(2, '0')).join('');
        return `${h.slice(0, 8)}-${h.slice(8, 12)}-${h.slice(12, 16)}-${h.slice(16, 20)}-${h.slice(20)}`;
    }
    function sendResult(payload, status) {
        status.hidden = false;
        status.replaceChildren(document.createTextNode('⏳ بنحفظ نتيجتك...'));
        window.ElearningApi.postJson(SUBMIT_URL, payload).then(res => {
            link.quiz.attempts_remaining = res.attempts_remaining;
            link.quiz.attempts_used = res.attempts_used;
            status.textContent = res.attempts_remaining > 0
                ? `✅ نتيجتك اتسجلت للخادم. لسه تقدر تسجّل ${attemptsText(res.attempts_remaining)}`
                : '✅ نتيجتك اتسجلت للخادم. دي كانت آخر محاولة متسجلة، و تقدر تلعب تاني للتدريب';
        }).catch(error => {
            if (error && error.status === 409) {
                link.quiz.attempts_remaining = 0;
                status.textContent = 'المحاولات المتسجلة خلصت، الجولة دي تدريب بس';
                return;
            }
            // Retrying with the same submission id is safe: the server replays it.
            const retry = el('button', 'el-kids__btn is-light', 'حاول تاني 🔄'); retry.type = 'button';
            retry.addEventListener('click', () => sendResult(payload, status));
            status.replaceChildren(document.createTextNode('مقدرناش نحفظ النتيجة دلوقتي. '), retry);
        });
    }
    function recordResult(status) {
        if (link.state !== 'linked' || !(link.quiz.attempts_remaining > 0) || picks.length !== link.map.length) return;
        const answers = {};
        link.map.forEach((q, i) => { answers[q.id] = q.answers[picks[i]]; });
        if (Object.values(answers).some(id => id === undefined)) return;
        sendResult({ quiz_id: link.quiz.id, user_id: link.quiz.user_id, submission_id: newSubmissionId(), answers, quiz_version: link.quiz.version }, status);
    }
    function reviewScreen(build) { reviewView.replaceChildren(build()); bringToTop(host); }
    function welcome() {
        const box = el('div', 'el-kids__hero');
        box.append(el('span', 'el-kids__kicker', review.kicker), el('h2', 'el-kids__title', review.title));
        const badge = el('div', 'el-kids__badge', '?!'); badge.setAttribute('aria-hidden', 'true');
        const start = el('button', 'el-kids__btn is-gold', 'ابدأ 🚀'); start.type = 'button';
        start.addEventListener('click', () => reviewScreen(rules));
        box.append(badge);
        const saved = loadSaved();
        if (saved.best) {
            const best = el('div', 'el-kids__best');
            best.append(el('p', '', 'أحسن نتيجة ليك:'), starRow(saved.best, false));
            if (saved.sticker) best.append(sticker());
            box.append(best);
        }
        const note = el('p', 'el-kids__record'); note.hidden = true;
        note.setAttribute('role', 'status');
        recordNote(note);
        box.append(note, start);
        return box;
    }
    function rules() {
        const box = card('قواعد اللعبة');
        const list = el('ul', 'el-kids__rules');
        review.rules.forEach(r => list.append(el('li', '', r)));
        const go = el('button', 'el-kids__btn', 'جاهز! ✋'); go.type = 'button';
        go.addEventListener('click', () => reviewScreen(round));
        const wrap = el('div', 'el-kids__center'); wrap.style.marginTop = '1rem'; wrap.append(go);
        box.append(list, wrap);
        return box;
    }
    function round() {
        const box = card(review.round);
        box.classList.add('el-kids__center');
        const title = el('p', 'el-kids__q', data.title); title.style.fontSize = '2rem';
        const go = el('button', 'el-kids__btn is-gold', 'يلا بينا!'); go.type = 'button';
        go.addEventListener('click', () => { qi = 0; score = 0; picks = []; reviewScreen(question); });
        const wrap = el('div'); wrap.style.marginTop = '1rem'; wrap.append(go);
        box.append(title);
        if (data.photo?.src) box.append(photo());
        box.append(wrap);
        return box;
    }
    function question() {
        const q = review.questions[qi];
        const wrap = el('div');
        const bar = el('div', 'el-kids__progress'); const fill = el('b'); bar.append(fill);
        fill.style.width = `${qi / review.questions.length * 100}%`;
        const box = card(`سؤال ${arabicNumber(qi + 1)}`);
        // photo: true = the lesson picture; an object = this question's own picture.
        if (q.photo) box.append(q.photo === true ? photo() : photo(q.photo));
        const prompt = el('p', 'el-kids__q', q.prompt); prompt.id = `el-kids-q-${qi}`;
        const choices = el('div', 'el-kids__choices');
        choices.setAttribute('role', 'group'); choices.setAttribute('aria-labelledby', prompt.id);
        const feedback = el('div', 'el-kids__feedback'); feedback.hidden = true; feedback.setAttribute('role', 'status');
        const nextQ = el('button', 'el-kids__btn'); nextQ.type = 'button'; nextQ.hidden = true;
        const last = qi === review.questions.length - 1;
        nextQ.textContent = last ? 'شوف نتيجتك 🏆' : 'السؤال اللي بعده ←';
        q.answers.forEach((text, k) => {
            const b = el('button', 'el-kids__choice'); b.type = 'button';
            b.append(el('span', 'el-kids__dot', ['أ', 'ب', 'ج', 'د'][k]), el('span', '', text));
            b.addEventListener('click', () => {
                const all = [...choices.children];
                all.forEach(x => { x.disabled = true; });
                picks[qi] = k;
                const ok = k === q.correct;
                if (ok) { score++; b.classList.add('is-right'); } else { b.classList.add('is-wrong'); all[q.correct].classList.add('is-right'); }
                sound(ok ? (last && score === review.questions.length ? 'complete' : 'correct') : 'wrong');
                feedback.hidden = false; feedback.className = `el-kids__feedback ${ok ? 'is-ok' : 'is-no'}`;
                feedback.textContent = (ok ? '🎉 صح! ' : '💡 الإجابة الصح: ') + q.explanation;
                fill.style.width = `${(qi + 1) / review.questions.length * 100}%`;
                nextQ.hidden = false; nextQ.focus();
            });
            choices.append(b);
        });
        nextQ.addEventListener('click', () => { if (last) reviewScreen(result); else { qi++; reviewScreen(question); } });
        const center = el('div', 'el-kids__center'); center.style.marginTop = '1rem'; center.append(nextQ);
        box.append(prompt, choices, feedback, center);
        wrap.append(bar, box);
        setTimeout(() => choices.firstChild?.focus({ preventScroll: true }), 0);
        return wrap;
    }
    function result() {
        const total = review.questions.length;
        const ratio = score / total;
        const lit = ratio === 1 ? 3 : ratio >= .6 ? 2 : ratio > 0 ? 1 : 0;
        const box = card(lit >= 2 ? 'برافو!' : 'كمّل!');
        box.classList.add('el-kids__center');
        box.append(el('p', 'el-kids__q', lit === 3 ? 'شماس شاطر جداً! 🌟' : lit === 2 ? 'برافو! قرّبت توصل للقمة 💪' : 'ولا يهمك! ارجع للدرس وجرّب تاني 📖'));
        const stars = starRow(lit, true);
        const saved = saveStars(lit);
        const again = el('button', 'el-kids__btn is-gold', 'العب تاني 🔁'); again.type = 'button';
        again.addEventListener('click', () => reviewScreen(welcome));
        const summary = el('p', '', `جاوبت ${arabicNumber(score)} من ${arabicNumber(total)} صح`);
        summary.style.fontSize = '1.25rem'; summary.style.fontWeight = '700';
        box.append(stars, summary);
        if (lit >= 2) {
            box.append(el('p', 'el-kids__hint', '🎁 كسبت ستيكر الدرس!'), sticker());
        } else if (saved.best) {
            box.append(el('p', 'el-kids__hint', `أحسن نتيجة ليك لحد دلوقتي: ${'⭐'.repeat(saved.best)}`));
        }
        const status = el('p', 'el-kids__record'); status.hidden = true;
        status.setAttribute('role', 'status');
        box.append(status, again);
        recordResult(status);
        if (lit >= 2) { fx('applause'); celebrate(); }
        return box;
    }

    // ---------- tabs ----------
    const tabs = [...host.querySelectorAll('[data-kids-view]')];
    function showView(view) {
        hymn.stop();
        tabs.forEach(t => t.setAttribute('aria-selected', String(t.dataset.kidsView === view)));
        stage.replaceChildren(view === 'review' ? reviewView : learn);
        if (view === 'review' && !reviewView.childElementCount) reviewScreen(welcome);
        host.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }
    tabs.forEach(t => t.addEventListener('click', () => showView(t.dataset.kidsView)));
    stage.replaceChildren(learn);
    goStep(0, false);
    // Shared API helpers may load after this deferred script.
    if (document.readyState === 'complete') loadLink();
    else window.addEventListener('load', () => loadLink(), { once: true });
})();
