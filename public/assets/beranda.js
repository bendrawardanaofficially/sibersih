(() => {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

    /* 1. Scroll progress bar */
    const progressBar = document.querySelector('.home-scroll-progress');
    if (progressBar) {
        let pending = 0;
        const paint = () => {
            pending = 0;
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const p = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
            progressBar.style.transform = 'scaleX(' + p.toFixed(4) + ')';
        };
        const schedule = () => { if (!pending) pending = requestAnimationFrame(paint); };
        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule, { passive: true });
        paint();
    }

    /* 2. Reveal sections as they enter the viewport */
    const revealTargets = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window) {
        if (!motion.matches && revealTargets.length) {
            document.documentElement.classList.add('js-reveal');
            const revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealTargets.forEach((el) => revealObserver.observe(el));
        }
    }
})();
