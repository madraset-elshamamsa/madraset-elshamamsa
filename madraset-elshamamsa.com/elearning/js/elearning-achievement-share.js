(function () {
    'use strict';
    const publicUrl = 'https://madraset-elshamamsa.com/elearning/';
    function node(tag, text, classes) {
        const element = document.createElement(tag);
        if (text) element.textContent = text;
        if (classes) element.className = classes;
        return element;
    }
    function open(achievement) {
        if (!achievement.earned || !achievement.name) return;
        const previous = document.getElementById('el-achievement-share');
        if (previous) previous.remove();
        // Native dialog supplies focus trapping/Escape without a second MDB JS
        // initializer; its contents use MDB cards, buttons and form controls.
        const dialog = node('dialog', null, 'card p-3 p-md-4 el-achievement-share'); dialog.id = 'el-achievement-share';
        dialog.setAttribute('aria-labelledby', 'el-achievement-share-title');
        const title = node('h2', 'شارك فرحتك', 'h5 fw-bold'); title.id = 'el-achievement-share-title';
        const name = node('strong', achievement.name, 'd-block my-3');
        const caption = 'فرحان بخطوة جديدة في رحلتي! حصلت على «' + achievement.name + '» في مدرسة الشمامسة.';
        const text = caption + '\n' + publicUrl;
        const label = node('label', 'رسالتك', 'form-label small'); label.htmlFor = 'el-achievement-share-caption';
        const preview = node('textarea', null, 'form-control mb-3'); preview.id = 'el-achievement-share-caption'; preview.value = text; preview.readOnly = true; preview.rows = 4;
        const actions = node('div', null, 'd-flex flex-wrap gap-2');
        const status = node('p', '', 'small mt-3 mb-0'); status.setAttribute('role', 'status'); status.setAttribute('aria-live', 'polite');
        const whatsapp = node('a', 'واتساب', 'btn btn-success'); whatsapp.href = 'https://wa.me/?text=' + encodeURIComponent(text); whatsapp.target = '_blank'; whatsapp.rel = 'noopener noreferrer';
        const copy = node('button', 'انسخ الرسالة', 'btn btn-outline-primary'); copy.type = 'button';
        copy.addEventListener('click', async function () {
            try { await navigator.clipboard.writeText(text); status.textContent = 'نسخنا الرسالة.'; }
            catch (_) { preview.focus(); preview.select(); status.textContent = 'تقدر تنسخ الرسالة المحددة.'; }
        });
        actions.append(whatsapp, copy);
        if (navigator.share) {
            const share = node('button', 'مشاركة…', 'btn btn-outline-primary'); share.type = 'button';
            share.addEventListener('click', async function () {
                try { await navigator.share({ title: achievement.name, text: caption, url: publicUrl }); }
                catch (error) { if (error.name !== 'AbortError') status.textContent = 'جرّب واتساب أو انسخ الرسالة.'; }
            });
            actions.append(share);
        }
        const close = node('button', 'إغلاق', 'btn btn-link mt-3'); close.type = 'button'; close.addEventListener('click', () => dialog.close());
        dialog.append(title, name, label, preview, actions, status, close); document.body.append(dialog); dialog.showModal();
    }
    function button(achievement) {
        const control = node('button', 'شارك إنجازك', 'btn btn-outline-primary btn-sm mt-2'); control.type = 'button';
        control.setAttribute('aria-label', 'شارك إنجازك: ' + achievement.name);
        control.addEventListener('click', () => open(achievement));
        return control;
    }
    window.ElearningAchievementShare = { button: button };
})();
