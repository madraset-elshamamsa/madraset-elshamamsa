const intro = document.querySelector('[data-priesthood-intro]');

if (intro) {
    const tabList = document.querySelector('[data-priesthood-tabs]');
    const tabs = [...tabList.querySelectorAll('[role="tab"]')];
    const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
    const continueButton = intro.querySelector('[data-priesthood-continue]');

    function selectTab(index) {
        tabs.forEach((tab, tabIndex) => {
            const selected = tabIndex === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.classList.toggle('active', selected);
            tab.tabIndex = selected ? 0 : -1;
            panels[tabIndex].hidden = !selected;
        });
    }

    panels.forEach((panel, index) => {
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('aria-labelledby', tabs[index].id);
        panel.tabIndex = 0;
    });
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(index));
        tab.addEventListener('keydown', (event) => {
            const target = { ArrowLeft: 1 - index, ArrowRight: 1 - index, Home: 0, End: 1 }[event.key];
            if (target === undefined) return;
            event.preventDefault();
            selectTab(target);
            tabs[target].focus();
        });
    });
    continueButton.addEventListener('click', () => {
        selectTab(1);
        tabs[1].focus({ preventScroll: true });
        tabList.scrollIntoView({ block: 'start' });
    });
    selectTab(0);
    tabList.hidden = false;
    continueButton.hidden = false;

    const clues = [...intro.querySelectorAll('[data-priesthood-clue]')];
    const nextClue = intro.querySelector('[data-priesthood-next]');
    const answer = intro.querySelector('[data-priesthood-answer]');
    const clueStatus = intro.querySelector('[data-priesthood-clue-status]');
    let visibleClues = 1;

    clues.slice(visibleClues).forEach((clue) => {
        clue.hidden = true;
    });
    answer.hidden = true;
    nextClue.hidden = false;

    nextClue.addEventListener('click', () => {
        const clue = clues[visibleClues];
        clue.hidden = false;
        clueStatus.textContent = clue.textContent;
        visibleClues += 1;

        if (visibleClues === clues.length) {
            answer.hidden = false;
            answer.querySelector('summary').focus();
            nextClue.hidden = true;
        }
    });

    const experiment = intro.querySelector('[data-priesthood-experiment]');
    const diagram = intro.querySelector('[data-priesthood-diagram]');
    const pour = intro.querySelector('[data-priesthood-pour]');
    const pourStatus = intro.querySelector('[data-priesthood-pour-status]');
    experiment.hidden = false;

    function togglePour() {
        const filled = diagram.toggleAttribute('data-filled');
        pour.textContent = filled ? 'فضّي الكوباية وجرّب تاني' : 'صبّ الميّه وشوف';
        diagram.setAttribute('aria-label', pour.textContent);
        pourStatus.textContent = filled ? 'الميّه عدّت من القمع وملّت الكوباية.' : 'الكوباية فاضية وجاهزة للتجربة من جديد.';
    }

    pour.addEventListener('click', togglePour);
    diagram.addEventListener('click', togglePour);
}
