(function () {
    'use strict';

    var AUDIO_KEY = 'elJourneyAudio:v1';
    var root = document.getElementById('el-journey');
    var page = window.ElearningJourney || {};
    if (!root || !page.courseId) return;

    var map = document.getElementById('el-journey-map');
    var routePath = document.getElementById('el-journey-route-path');
    var listPanel = document.getElementById('el-journey-list');
    var listToggle = document.getElementById('el-journey-list-toggle');
    var soundButton = document.getElementById('el-journey-sound');
    var soundPanel = document.getElementById('el-journey-sound-panel');
    var volumeInput = document.getElementById('el-journey-volume');
    var startPanel = document.getElementById('el-journey-start');
    var startButton = document.getElementById('el-journey-start-button');
    var progressBar = document.getElementById('el-journey-progress-bar');
    var progressText = document.getElementById('el-journey-progress-text');
    var live = document.getElementById('el-journey-live');
    var audio = null;
    var soundscape = page.soundscape || {};
    var stored = readAudioPreference();
    var audioPreference = {
        started: Boolean(stored.started),
        muted: stored.muted !== undefined ? Boolean(stored.muted) : false,
        volume: clamp(Number(stored.volume !== undefined ? stored.volume : (soundscape.defaultVolume || 0.32)), 0, 1)
    };

    root.classList.add('is-enhanced');
    if (listPanel) listPanel.hidden = true;
    if (volumeInput) volumeInput.value = String(audioPreference.volume);
    updateSoundButton();
    refreshWorld();
    window.addEventListener('resize', debounce(refreshWorld, 120));
    if (document.fonts) document.fonts.ready.then(refreshWorld);

    if (!audioPreference.started && startPanel) {
        startPanel.hidden = false;
    } else {
        armReturningVisit();
    }

    if (startButton) {
        startButton.addEventListener('click', function () {
            audioPreference.started = true;
            audioPreference.muted = false;
            persistAudioPreference();
            if (startPanel) startPanel.hidden = true;
            startAudio();
            updateSoundButton();
            announce('بدأت الرحلة. تقدر توقف الصوت في أي وقت.');
        });
    }

    if (listToggle && listPanel) {
        listToggle.addEventListener('click', function () {
            var opening = listPanel.hidden;
            listPanel.hidden = !opening;
            listToggle.setAttribute('aria-expanded', String(opening));
            listToggle.setAttribute('aria-pressed', String(opening));
            if (opening) listPanel.querySelector('a, button')?.focus();
            refreshWorld();
        });
    }

    if (soundButton) {
        soundButton.addEventListener('click', function () {
            if (soundPanel) {
                soundPanel.hidden = false;
                soundButton.setAttribute('aria-expanded', 'true');
            }
            if (!audioPreference.started) {
                audioPreference.started = true;
                audioPreference.muted = false;
                if (startPanel) startPanel.hidden = true;
                startAudio();
            } else {
                audioPreference.muted = !audioPreference.muted;
                if (!audioPreference.muted) startAudio();
                applyVolume();
            }
            persistAudioPreference();
            updateSoundButton();
        });
    }

    document.addEventListener('pointerdown', function (event) {
        if (!soundPanel || soundPanel.hidden || soundPanel.contains(event.target) || soundButton?.contains(event.target)) return;
        closeSoundPanel();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape' || !soundPanel || soundPanel.hidden) return;
        closeSoundPanel();
        soundButton?.focus();
    });

    if (volumeInput) {
        volumeInput.addEventListener('input', function () {
            audioPreference.volume = clamp(Number(volumeInput.value), 0, 1);
            audioPreference.muted = audioPreference.volume === 0;
            audioPreference.started = true;
            startAudio();
            applyVolume();
            persistAudioPreference();
            updateSoundButton();
        });
    }

    document.addEventListener('visibilitychange', function () {
        if (!audio?.context) return;
        if (document.hidden) {
            audio.context.suspend().catch(function () {});
        } else if (!audioPreference.muted) {
            audio.context.resume().catch(function () {});
        }
    });

    window.addEventListener('pagehide', stopAudio, { once: true });

    hydrateProgress();

    function hydrateProgress() {
        if (!window.ElearningApi) return;
        window.ElearningApi.loadSession().then(function (session) {
            if (!session.authenticated) {
                applyProgress([], [], true);
                return null;
            }
            return window.ElearningApi.getJson('/api/index.php/elearning/progress?course_id=' + page.courseId)
                .then(function (data) {
                    applyProgress(data.completed_lessons || [], data.in_progress_lessons || []);
                });
        }).catch(function (error) {
            console.error('Course journey progress hydration failed:', error);
            applyProgress([], []);
        });
    }

    function applyProgress(completedIds, inProgressIds, guest) {
        var completed = new Set(completedIds.map(Number));
        var inProgress = new Set(inProgressIds.map(Number));
        var stops = Array.from(root.querySelectorAll('.el-journey-stop'));
        var history = window.RecentReadingHistory;
        // Without an account, suggest the first lesson not opened on this device.
        var opened = guest && history?.linkKey ? history.lastReads() : new Map();
        var recommendedStop = stops.find(function (stop) {
            return inProgress.has(Number(stop.dataset.lessonId));
        }) || stops.find(function (stop) {
            return !completed.has(Number(stop.dataset.lessonId)) && !(opened.size && opened.has(history.linkKey(stop.href)));
        }) || stops.find(function (stop) {
            return !completed.has(Number(stop.dataset.lessonId));
        });
        var recommendedId = recommendedStop ? Number(recommendedStop.dataset.lessonId) : null;
        var completedCount = stops.filter(function (stop) {
            return completed.has(Number(stop.dataset.lessonId));
        }).length;

        stops.forEach(function (stop) {
            var lessonId = Number(stop.dataset.lessonId);
            var status = stop.querySelector('[data-journey-status]');
            stop.classList.remove('is-completed', 'is-in-progress', 'is-next');
            stop.removeAttribute('aria-current');

            if (completed.has(lessonId)) {
                stop.classList.add('is-completed');
                if (status) status.textContent = 'مكتمل ✓';
            } else if (inProgress.has(lessonId)) {
                stop.classList.add('is-in-progress');
                if (lessonId === recommendedId) stop.setAttribute('aria-current', 'step');
                if (status) status.textContent = 'كمّل الدرس';
            } else if (lessonId === recommendedId) {
                stop.classList.add('is-next');
                stop.setAttribute('aria-current', 'step');
                if (status) status.textContent = 'المحطة المقترحة';
            } else if (status) {
                status.textContent = 'متاح';
            }

            if (status) {
                var baseLabel = stop.dataset.journeyLabel || stop.getAttribute('aria-label') || '';
                stop.setAttribute('aria-label', baseLabel + '، ' + status.textContent);
            }
        });

        var pct = stops.length ? Math.round((completedCount / stops.length) * 100) : 0;
        if (progressBar) {
            progressBar.style.transform = 'scaleX(' + (pct / 100) + ')';
            progressBar.parentElement?.setAttribute('aria-valuenow', String(pct));
        }
        if (progressText) progressText.textContent = completedCount + ' من ' + stops.length + ' دروس';
        refreshWorld();
    }

    function refreshWorld() {
        if (!map || !routePath) return;
        root.classList.remove('is-vertical');
        routePath.setAttribute('d', '');
        // Allow the responsive stage and scrollbar to settle before measuring.
        window.requestAnimationFrame(function () {
            window.requestAnimationFrame(drawRoute);
        });
    }

    function drawRoute() {
        if (!map || !routePath) return;
        routePath.setAttribute('d', '');
        if (window.innerWidth < 768) return;
        if (root.classList.contains('is-vertical')) return;
        if (root.classList.contains('is-long')) {
            return;
        }
        var geometry = page.worldGeometry;
        if (!geometry || !(geometry.width > 0) || !(geometry.height > 0)) {
            root.classList.add('is-vertical');
            return;
        }
        var worldRect = root.getBoundingClientRect();
        var mapRect = map.getBoundingClientRect();
        var barBottom = root.querySelector('.el-journey__bar').getBoundingClientRect().bottom;
        var scale = Math.max(worldRect.width / geometry.width, worldRect.height / geometry.height);
        var width = geometry.width * scale;
        var height = geometry.height * scale;
        var offsetX = worldRect.left + (worldRect.width - width) / 2 - mapRect.left;
        var offsetY = worldRect.top + (worldRect.height - height) / 2 - mapRect.top;
        var stops = Array.from(map.querySelectorAll('.el-journey-stop'));
        var points = stops.map(function (stop) {
            var x = offsetX + (1 - Number(stop.style.getPropertyValue('--journey-x')) / 100) * width;
            var y = offsetY + Number(stop.style.getPropertyValue('--journey-y')) / 100 * height;
            stop.style.setProperty('--journey-anchor-x', x + 'px');
            stop.style.setProperty('--journey-anchor-y', y + 'px');
            var art = stop.querySelector('.el-journey-stop__art');
            return { x: x, y: y, left: x - stop.offsetWidth / 2,
                right: x + stop.offsetWidth / 2, top: y - art.offsetHeight,
                bottom: y - art.offsetHeight + stop.offsetHeight };
        });
        // A cropped or crowded world must never hide a published destination.
        var unsafe = points.some(function (point, index) {
            return point.left < 12 || point.right > mapRect.width - 12
                || point.top < barBottom - mapRect.top + 8 || point.bottom > worldRect.bottom - mapRect.top - 8
                || points.slice(0, index).some(function (other) {
                    return point.left < other.right + 12 && point.right + 12 > other.left
                        && point.top < other.bottom + 12 && point.bottom + 12 > other.top;
                });
        });
        if (unsafe) {
            root.classList.add('is-vertical');
            return;
        }
        if (points.length < 2) {
            routePath.setAttribute('d', '');
            return;
        }
        var d = 'M ' + points[0].x + ' ' + points[0].y;
        for (var i = 1; i < points.length; i++) {
            var previous = points[i - 1];
            var current = points[i];
            var middleY = (previous.y + current.y) / 2;
            d += ' C ' + previous.x + ' ' + middleY + ', ' + current.x + ' ' + middleY + ', ' + current.x + ' ' + current.y;
        }
        routePath.setAttribute('d', d);
    }

    function armReturningVisit() {
        var activate = function () {
            if (!audioPreference.muted) startAudio();
            document.removeEventListener('pointerdown', activate);
            document.removeEventListener('keydown', activate);
        };
        document.addEventListener('pointerdown', activate, { once: true });
        document.addEventListener('keydown', activate, { once: true });
    }

    function startAudio() {
        if (audioPreference.muted) return;
        if (audio?.context) {
            audio.context.resume().catch(function () {});
            applyVolume();
            return;
        }

        var AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) {
            if (soundButton) soundButton.disabled = true;
            announce('الصوت غير متاح في المتصفح ده. الرحلة هتفضل شغالة من غير صوت.');
            return;
        }

        try {
            var context = new AudioContextClass();
            var master = context.createGain();
            master.gain.value = 0;
            master.connect(context.destination);
            audio = { context: context, master: master, timers: [] };
            createBreeze();
            scheduleBird();
            scheduleBell();
            applyVolume();
        } catch (error) {
            console.warn('Journey soundscape unavailable:', error);
            if (soundButton) soundButton.disabled = true;
        }
    }

    function createBreeze() {
        var context = audio.context;
        var seconds = 3;
        var buffer = context.createBuffer(1, context.sampleRate * seconds, context.sampleRate);
        var channel = buffer.getChannelData(0);
        for (var i = 0; i < channel.length; i++) {
            channel[i] = (Math.random() * 2 - 1) * 0.32;
        }
        var source = context.createBufferSource();
        var filter = context.createBiquadFilter();
        var gain = context.createGain();
        filter.type = 'lowpass';
        filter.frequency.value = 520;
        gain.gain.value = Number(soundscape.breeze || 0.18);
        source.buffer = buffer;
        source.loop = true;
        source.connect(filter).connect(gain).connect(audio.master);
        source.start();
        audio.breeze = source;
    }

    function scheduleBird() {
        if (!audio) return;
        var delay = 5500 + Math.random() * 7000;
        audio.timers.push(window.setTimeout(function () {
            chirp(900 + Math.random() * 450, 0.16);
            scheduleBird();
        }, delay));
    }

    function chirp(frequency, duration) {
        if (!audio) return;
        var now = audio.context.currentTime;
        var oscillator = audio.context.createOscillator();
        var gain = audio.context.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(frequency, now);
        oscillator.frequency.exponentialRampToValueAtTime(frequency * 1.65, now + duration * 0.45);
        oscillator.frequency.exponentialRampToValueAtTime(frequency * 0.9, now + duration);
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(Number(soundscape.birds || 0.12), now + 0.025);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
        oscillator.connect(gain).connect(audio.master);
        oscillator.start(now);
        oscillator.stop(now + duration + 0.02);
    }

    function scheduleBell() {
        if (!audio) return;
        var delay = 17000 + Math.random() * 11000;
        audio.timers.push(window.setTimeout(function () {
            bell();
            scheduleBell();
        }, delay));
    }

    function bell() {
        if (!audio) return;
        var now = audio.context.currentTime;
        [523.25, 784.88].forEach(function (frequency, index) {
            var oscillator = audio.context.createOscillator();
            var gain = audio.context.createGain();
            oscillator.type = 'sine';
            oscillator.frequency.value = frequency;
            gain.gain.setValueAtTime(Number(soundscape.bells || 0.08) / (index + 1), now);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 2.8);
            oscillator.connect(gain).connect(audio.master);
            oscillator.start(now + index * 0.08);
            oscillator.stop(now + 3);
        });
    }

    function applyVolume() {
        if (!audio?.master) return;
        var target = audioPreference.muted ? 0 : audioPreference.volume;
        audio.master.gain.setTargetAtTime(target, audio.context.currentTime, 0.08);
    }

    function stopAudio() {
        if (!audio) return;
        audio.timers.forEach(window.clearTimeout);
        audio.context.close().catch(function () {});
        audio = null;
    }

    function updateSoundButton() {
        if (!soundButton) return;
        var muted = audioPreference.muted || !audioPreference.started;
        soundButton.setAttribute('aria-pressed', String(!muted));
        soundButton.setAttribute('aria-label', muted ? 'تشغيل صوت الرحلة' : 'كتم صوت الرحلة');
        var icon = soundButton.querySelector('i');
        if (icon) icon.className = muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
    }

    function closeSoundPanel() {
        soundPanel.hidden = true;
        soundButton?.setAttribute('aria-expanded', 'false');
    }

    function readAudioPreference() {
        try {
            return JSON.parse(window.localStorage.getItem(AUDIO_KEY) || '{}');
        } catch (error) {
            return {};
        }
    }

    function persistAudioPreference() {
        try {
            window.localStorage.setItem(AUDIO_KEY, JSON.stringify(audioPreference));
        } catch (error) {
            // Storage can be unavailable; the current session still works.
        }
    }

    function announce(message) {
        if (live) live.textContent = message;
    }

    function clamp(value, min, max) {
        return Math.min(max, Math.max(min, value));
    }

    function debounce(callback, delay) {
        var timer;
        return function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(callback, delay);
        };
    }
}());
