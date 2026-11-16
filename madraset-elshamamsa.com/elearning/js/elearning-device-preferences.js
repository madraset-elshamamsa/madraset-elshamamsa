(() => {
    'use strict';

    // Keep the existing keys so returning learners retain both choices.
    const soundKey = 'el-crossword-sound';
    const fontKey = 'el-coptic-font';
    const memory = new Map();
    function read(key) {
        if (memory.has(key)) return memory.get(key);
        try { return window.localStorage.getItem(key); } catch { return null; }
    }
    function write(key, value) {
        memory.set(key, value);
        try { window.localStorage.setItem(key, value); } catch { /* This page keeps the choice. */ }
        window.dispatchEvent(new Event('elearning:device-preferences'));
    }
    window.addEventListener('storage', event => {
        if (event.key !== null && event.key !== soundKey && event.key !== fontKey) return;
        if (event.key === null) memory.clear();
        else memory.delete(event.key);
        window.dispatchEvent(new Event('elearning:device-preferences'));
    });

    window.ElearningDevicePreferences = {
        soundEnabled: () => read(soundKey) !== 'off',
        setSound: enabled => write(soundKey, enabled ? 'on' : 'off'),
        font: () => read(fontKey) === 'noto' ? 'noto' : 'avva',
        setFont: font => write(fontKey, font === 'noto' ? 'noto' : 'avva')
    };
})();
