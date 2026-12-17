(() => {
    const root = document.documentElement;
    const mq = window.matchMedia('(prefers-color-scheme: dark)');

    try {
        const saved = localStorage.getItem('sibersih-theme');
        if (saved === 'light' || saved === 'dark') {
            root.dataset.theme = saved;
        }
    } catch (_) {}

    function currentTheme() {
        if (root.dataset.theme === 'dark' || root.dataset.theme === 'light') {
            return root.dataset.theme;
        }
        return mq.matches ? 'dark' : 'light';
    }

    function initToggle() {
        const btn = document.querySelector('[data-theme-toggle]');
        if (!btn) return;

        function sync() {
            const isDark = currentTheme() === 'dark';
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Ubah ke mode terang' : 'Ubah ke mode gelap');
            btn.setAttribute('title', isDark ? 'Mode terang' : 'Mode gelap');
            btn.dataset.activeTheme = isDark ? 'dark' : 'light';
        }

        btn.addEventListener('click', () => {
            const next = currentTheme() === 'dark' ? 'light' : 'dark';
            root.dataset.theme = next;
            try { localStorage.setItem('sibersih-theme', next); } catch (_) {}
            sync();
        });

        mq.addEventListener('change', () => {
            if (!root.dataset.theme) sync();
        });

        btn.hidden = false;
        sync();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initToggle, { once: true });
    } else {
        initToggle();
    }
})();
