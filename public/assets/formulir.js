(() => {
    /* Live character counter for textareas with data-counter="<minimum>" */
    document.querySelectorAll('textarea[data-counter]').forEach((field) => {
        const min = parseInt(field.dataset.counter, 10) || 0;
        const out = document.getElementById(field.getAttribute('aria-describedby'));
        if (!out) return;

        const update = () => {
            const n = field.value.trim().length;
            const kurang = Math.max(0, min - n);
            out.textContent = kurang > 0
                ? n + ' karakter · kurang ' + kurang + ' lagi'
                : n + ' karakter · sudah cukup';
            out.classList.toggle('is-ok', kurang === 0);
        };
        field.addEventListener('input', update);
        update();
    });

    /* Highlight the step the user is working on and mark completed steps */
    document.querySelectorAll('[data-form-steps]').forEach((form) => {
        const groups = Array.from(form.querySelectorAll('[data-step]'));
        const card = form.closest('.card');
        const markers = card ? Array.from(card.querySelectorAll('.form-steps li')) : [];

        const isDone = (group) => Array.from(group.querySelectorAll('input:not([type="file"]):not([type="hidden"]), select, textarea'))
            .every((el) => el.checkValidity());

        const sync = (activeIndex) => {
            groups.forEach((group, i) => {
                const done = i < groups.length - 1 && isDone(group);
                group.classList.toggle('is-active', i === activeIndex);
                group.classList.toggle('is-done', done);
                if (markers[i]) {
                    markers[i].classList.toggle('is-active', i === activeIndex);
                    markers[i].classList.toggle('is-done', done);
                }
            });
        };

        let active = 0;
        groups.forEach((group, i) => {
            group.addEventListener('focusin', () => { active = i; sync(active); });
        });
        form.addEventListener('input', () => sync(active));
        form.addEventListener('change', () => sync(active));
        sync(active);
    });
})();

(() => {
    /* Show / hide password toggle (progressive: button hidden without JS) */
    document.querySelectorAll('[data-pw-toggle]').forEach((btn) => {
        const input = document.getElementById(btn.dataset.pwToggle);
        if (!input) return;
        btn.hidden = false;
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            const label = show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
            btn.setAttribute('aria-pressed', String(show));
        });
    });
})();
