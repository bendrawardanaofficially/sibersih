/* Phone menu: one "Menu" button opens the main links and account actions as a panel. */
(() => {
    const root = document.documentElement;
    root.classList.add('js-nav');

    const desktop = window.matchMedia('(min-width: 48rem)');

    function initMenu() {
        const toggle = document.querySelector('[data-nav-toggle]');
        const menu = document.querySelector('[data-nav-menu]');
        const header = toggle && toggle.closest('header');
        if (!toggle || !menu || !header) return;

        const text = toggle.querySelector('.nav-toggle__text');
        const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

        function setOpen(open, { returnFocus = false } = {}) {
            toggle.setAttribute('aria-expanded', String(open));
            menu.classList.toggle('is-open', open);
            root.classList.toggle('nav-open', open);
            if (text) text.textContent = open ? 'Tutup' : 'Menu';
            if (open) {
                document.querySelectorAll('.account-menu[open]').forEach((d) => d.removeAttribute('open'));
            } else if (returnFocus) {
                toggle.focus();
            }
        }

        toggle.addEventListener('click', () => setOpen(!isOpen()));

        menu.addEventListener('click', (event) => {
            if (event.target.closest('a')) setOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) setOpen(false, { returnFocus: true });
        });

        document.addEventListener('click', (event) => {
            if (isOpen() && !header.contains(event.target)) setOpen(false);
        });

        desktop.addEventListener('change', () => {
            if (isOpen()) setOpen(false);
        });

        toggle.hidden = false;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMenu, { once: true });
    } else {
        initMenu();
    }
})();
