(() => {
    const shell = document.querySelector('[data-guide]');
    if (!shell) return;

    const section = shell.closest('.guide-section');
    const nav = shell.querySelector('.guide-chapters');
    const navLinks = nav ? [...nav.querySelectorAll('a[data-chapter-link]')] : [];
    const tracks = [...shell.querySelectorAll('.chapter-track')];
    const header = document.querySelector('body > header');
    const echo = document.querySelector('[data-guide-echo]');
    const echoImg = echo?.querySelector('.guide-echo__media img');

    if (!section || tracks.length < 3) return;

    const stages = tracks.map((t) => t.querySelector('.chapter-stage'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const mobileQuery = window.matchMedia('(max-width: 47.99rem)');

    // Bab 1 elements
    const ch1Photo = tracks[0].querySelector('[data-ch1-photo] img');
    const ch1Sheet = tracks[0].querySelector('[data-ch1-sheet]');
    const ch1Fields = [
        tracks[0].querySelector('[data-f="1"]'),
        tracks[0].querySelector('[data-f="2"]'),
        tracks[0].querySelector('[data-f="3"]'),
        tracks[0].querySelector('[data-f="4"]'),
    ];
    const ch1Checks = [
        tracks[0].querySelector('[data-check="1"]'),
        tracks[0].querySelector('[data-check="2"]'),
        tracks[0].querySelector('[data-check="3"]'),
    ];

    // Bab 2 elements
    const ch2Receipt = tracks[1].querySelector('[data-ch2-receipt]');
    const ch2Ring = tracks[1].querySelector('.gr-ring');
    const ch2Tick = tracks[1].querySelector('.gr-tick');
    const ch2Card = tracks[1].querySelector('[data-ch2-card]');
    const ch2Shine = tracks[1].querySelector('[data-ch2-shine]');
    const ch2Note = tracks[1].querySelector('[data-ch2-note]');
    const ch2Stem = tracks[1].querySelector('[data-ch2-stem]');

    // Bab 3 elements
    const ch3Bridge = tracks[2].querySelector('[data-ch3-bridge]');
    const ch3Rail = tracks[2].querySelector('[data-ch3-rail]');
    const ch3Items = [...tracks[2].querySelectorAll('.gh-item')];
    const ch3Pill = tracks[2].querySelector('[data-ch3-pill]');

    let stickyNav = false;
    let stickyScenes = false;
    let stickyTop = 120;
    let pending = 0;

    function clamp01(v) {
        return v < 0 ? 0 : v > 1 ? 1 : v;
    }

    function easeOut(t) {
        const c = clamp01(t);
        return 1 - (1 - c) * (1 - c);
    }

    function smoothstep(t) {
        const c = clamp01(t);
        return c * c * (3 - 2 * c);
    }

    function resetSceneStyles() {
        if (ch1Photo) ch1Photo.style.removeProperty('transform');
        if (ch1Sheet) {
            ch1Sheet.style.removeProperty('transform');
            ch1Sheet.style.removeProperty('opacity');
        }
        ch1Fields.forEach((el) => {
            if (!el) return;
            el.removeAttribute('data-lit');
            el.style.removeProperty('opacity');
            el.style.removeProperty('transform');
        });
        ch1Checks.forEach((el) => el?.removeAttribute('data-lit'));

        if (ch2Receipt) ch2Receipt.style.removeProperty('transform');
        if (ch2Ring) ch2Ring.style.removeProperty('stroke-dashoffset');
        if (ch2Tick) ch2Tick.style.removeProperty('stroke-dashoffset');
        if (ch2Card) ch2Card.style.removeProperty('transform');
        if (ch2Shine) ch2Shine.style.removeProperty('transform');
        if (ch2Note) {
            ch2Note.style.removeProperty('opacity');
            ch2Note.style.removeProperty('transform');
        }
        if (ch2Stem) ch2Stem.style.removeProperty('transform');

        if (ch3Bridge) ch3Bridge.style.removeProperty('transform');
        if (ch3Rail) ch3Rail.style.removeProperty('transform');
        ch3Items.forEach((el) => {
            el.style.removeProperty('opacity');
            el.style.removeProperty('transform');
            el.querySelector('.gh-dot')?.style.removeProperty('background');
        });
        if (ch3Pill) {
            ch3Pill.style.removeProperty('opacity');
            ch3Pill.style.removeProperty('transform');
        }
        if (echo) {
            echo.style.removeProperty('--echo-y');
            echo.style.removeProperty('--echo-scale');
        }
        navLinks.forEach((link) => {
            link.removeAttribute('aria-current');
            link.style.removeProperty('--chapter-progress');
        });
        shell.removeAttribute('data-active-chapter');
    }

    function getChapterProgress(idx) {
        const track = tracks[idx];
        const stage = stages[idx];
        const rect = track.getBoundingClientRect();
        if (stickyScenes && stage) {
            const scrollable = Math.max(1, track.offsetHeight - stage.offsetHeight);
            return clamp01((stickyTop - rect.top) / scrollable);
        }
        // Fallback non-sticky progress for active-tab highlighting
        const viewAnchor = stickyTop + Math.min(200, window.innerHeight * 0.25);
        return clamp01((viewAnchor - rect.top) / Math.max(1, rect.height));
    }

    function paintChapter1(p) {
        const isMobile = mobileQuery.matches;
        // 0.00 -> 0.20: wide service photo breathes; 0.14 -> 0.44: document slides in onto desk
        const photoShift = -14 * p;
        const photoScale = 1.03 + 0.07 * p;
        if (ch1Photo) {
            ch1Photo.style.transform = `translate3d(0,${photoShift.toFixed(1)}px,0) scale(${photoScale.toFixed(4)})`;
        }

        const slideIn = smoothstep((p - 0.12) / 0.30);
        if (ch1Sheet) {
            const maxX = isMobile ? 22 : 108;
            const rot = isMobile ? 0 : (1 - slideIn) * 2.4;
            const xPct = (1 - slideIn) * maxX;
            ch1Sheet.style.transform = `translate3d(${xPct.toFixed(2)}%,0,0) rotate(${rot.toFixed(2)}deg)`;
            ch1Sheet.style.opacity = (0.12 + slideIn * 0.88).toFixed(3);
        }

        // 0.40 -> 0.80: highlight fields in exact filling order; hold 0.80 -> 1.00
        const windows = [
            [0.38, 0.56],
            [0.50, 0.68],
            [0.62, 0.78],
            [0.72, 1.02],
        ];
        ch1Fields.forEach((el, i) => {
            if (!el) return;
            const [start, end] = windows[i];
            const lit = p >= start && (i === 3 || p <= end || p >= 0.80);
            el.dataset.lit = String(lit);
        });
        if (ch1Checks[0]) ch1Checks[0].dataset.lit = String(p >= 0.38);
        if (ch1Checks[1]) ch1Checks[1].dataset.lit = String(p >= 0.50);
        if (ch1Checks[2]) ch1Checks[2].dataset.lit = String(p >= 0.62);
    }

    function paintChapter2(p) {
        const isMobile = mobileQuery.matches;
        // Enlarge receipt smoothly until PRM example code is the hero centerpiece (0.0 -> 0.56), hold 0.56 -> 1.0
        const grow = easeOut(p / 0.56);
        const startScale = isMobile ? 0.93 : 0.84;
        const endScale = isMobile ? 1.02 : 1.06;
        const scale = startScale + grow * (endScale - startScale);
        const rise = (1 - grow) * (isMobile ? 12 : 24);
        if (ch2Receipt) {
            ch2Receipt.style.transform = `translate3d(0,${rise.toFixed(2)}px,0) scale(${scale.toFixed(4)})`;
        }

        const ringP = easeOut((p - 0.05) / 0.34);
        const tickP = easeOut((p - 0.16) / 0.30);
        if (ch2Ring) ch2Ring.style.strokeDashoffset = (100 * (1 - ringP)).toFixed(2);
        if (ch2Tick) ch2Tick.style.strokeDashoffset = (100 * (1 - tickP)).toFixed(2);

        const codePop = smoothstep((p - 0.32) / 0.28);
        if (ch2Card) {
            ch2Card.style.transform = `scale(${(0.97 + codePop * 0.045).toFixed(4)})`;
        }

        const shineP = clamp01((p - 0.36) / 0.42);
        if (ch2Shine) {
            const sx = -125 + shineP * 250;
            ch2Shine.style.transform = `translateX(${sx.toFixed(1)}%)`;
        }

        const noteP = easeOut((p - 0.45) / 0.28);
        if (ch2Note) {
            ch2Note.style.opacity = (0.3 + noteP * 0.7).toFixed(3);
            ch2Note.style.transform = `translate3d(0,${((1 - noteP) * 8).toFixed(2)}px,0)`;
        }

        // Connector line stem extends downward toward Bab 3 at 0.68 -> 0.96
        const stemP = clamp01((p - 0.68) / 0.28);
        if (ch2Stem) {
            ch2Stem.style.transform = `scaleY(${stemP.toFixed(4)})`;
        }
    }

    function paintChapter3(p) {
        // Bridge line continues from receipt into timeline (0.00 -> 0.14)
        const bridgeP = clamp01(p / 0.14);
        if (ch3Bridge) ch3Bridge.style.transform = `scaleY(${bridgeP.toFixed(4)})`;

        // Main timeline rail draws through all 4 stages by p = 0.72, holding 100% complete through 1.00
        const railP = clamp01((p - 0.08) / 0.62);
        if (ch3Rail) ch3Rail.style.transform = `scaleY(${railP.toFixed(4)})`;

        const stops = [0.10, 0.28, 0.46, 0.62];
        ch3Items.forEach((el, idx) => {
            const itemP = easeOut((p - stops[idx]) / 0.18);
            el.style.opacity = (0.28 + itemP * 0.72).toFixed(3);
            el.style.transform = `translate3d(${((1 - itemP) * 10).toFixed(2)}px,0,0)`;
            const dot = el.querySelector('.gh-dot');
            if (dot) {
                dot.style.background = itemP > 0.5 ? (idx === 3 ? '#a33829' : '#142a42') : '#faf6ee';
            }
        });

        // Final Selesai pill locks crisp and full by p = 0.74
        const pillP = easeOut((p - 0.58) / 0.18);
        if (ch3Pill) {
            ch3Pill.style.opacity = (0.18 + pillP * 0.82).toFixed(3);
            ch3Pill.style.transform = `scale(${(0.88 + pillP * 0.12).toFixed(4)})`;
        }
    }

    function paintEcho() {
        if (!echo || !echoImg || reducedMotion.matches) return;
        const rect = echo.getBoundingClientRect();
        const vh = window.innerHeight || 900;
        const p = clamp01((vh - rect.top) / (vh + rect.height));
        echo.style.setProperty('--echo-y', ((0.5 - p) * 26).toFixed(1) + 'px');
        echo.style.setProperty('--echo-scale', (1.03 + 0.07 * p).toFixed(4));
    }

    function render() {
        pending = 0;

        const progresses = tracks.map((_, i) => getChapterProgress(i));

        // Determine active chapter for sticky nav styling & aria-current
        let activeIdx = 0;
        for (let i = 0; i < tracks.length; i++) {
            const rect = tracks[i].getBoundingClientRect();
            if (rect.top <= stickyTop + 40) activeIdx = i;
        }
        shell.dataset.activeChapter = String(activeIdx);

        navLinks.forEach((link, i) => {
            if (i === activeIdx) link.setAttribute('aria-current', 'step');
            else link.removeAttribute('aria-current');
            link.style.setProperty('--chapter-progress', progresses[i].toFixed(4));
        });

        if (stickyScenes) {
            paintChapter1(progresses[0]);
            paintChapter2(progresses[1]);
            paintChapter3(progresses[2]);
        }
        paintEcho();
    }

    function queueRender() {
        if (!pending) pending = window.requestAnimationFrame(render);
    }

    // Sweet-spot targets when jumping directly to a chapter link (shows BOTH title and key illustration clearly!)
    const jumpFractions = [0.84, 0.72, 0.86];

    function jumpToChapter(idx, smooth, focusTarget) {
        const track = tracks[idx];
        const stage = stages[idx];
        if (!track) return;

        const trackTop = track.getBoundingClientRect().top + window.scrollY;
        let targetY = trackTop - stickyTop;
        if (stickyScenes && stage) {
            const scrollable = Math.max(0, track.offsetHeight - stage.offsetHeight);
            targetY = trackTop - stickyTop + scrollable * jumpFractions[idx];
        } else {
            targetY = Math.max(0, trackTop - stickyTop + 4);
        }

        const hash = navLinks[idx]?.getAttribute('href');
        if (hash && history.replaceState) {
            history.replaceState(null, '', hash);
        }
        window.scrollTo({
            top: Math.round(targetY),
            behavior: smooth && !reducedMotion.matches ? 'smooth' : 'auto',
        });
        if (focusTarget) {
            track.focus({ preventScroll: true });
        }
        queueRender();
    }

    navLinks.forEach((link, idx) => {
        link.addEventListener('click', (event) => {
            if (reducedMotion.matches) return;
            event.preventDefault();
            jumpToChapter(idx, true, event.detail === 0);
        });
    });

    function refresh() {
        const headerPos = header ? getComputedStyle(header).position : '';
        const headerHeight = headerPos === 'sticky' || headerPos === 'fixed' ? header.offsetHeight : 0;
        section.style.setProperty('--guide-nav-top', headerHeight + 'px');

        const navHeight = nav ? nav.offsetHeight : 0;
        stickyTop = headerHeight + navHeight;
        section.style.setProperty('--guide-sticky-top', stickyTop + 'px');

        const availH = window.innerHeight - stickyTop;
        // Enable sticky scenes only when motion is allowed AND viewport is tall enough to show title + visual cleanly
        const minH = mobileQuery.matches ? 560 : 470;
        const wantStickyNav = !reducedMotion.matches && availH >= 320;
        const wantStickyScenes = !reducedMotion.matches && availH >= minH;

        if (wantStickyNav !== stickyNav) {
            stickyNav = wantStickyNav;
            shell.classList.toggle('guide-sticky-nav', stickyNav);
        }
        if (wantStickyScenes !== stickyScenes) {
            stickyScenes = wantStickyScenes;
            shell.classList.toggle('guide-sticky-scenes', stickyScenes);
            if (!stickyScenes) resetSceneStyles();
        }

        if (!reducedMotion.matches) {
            window.addEventListener('scroll', queueRender, { passive: true });
            render();
        } else {
            window.removeEventListener('scroll', queueRender);
            window.cancelAnimationFrame(pending);
            pending = 0;
            resetSceneStyles();
        }
    }

    refresh();
    window.addEventListener('resize', refresh, { passive: true });
    reducedMotion.addEventListener('change', refresh);
    if ('ResizeObserver' in window) {
        const ro = new ResizeObserver(refresh);
        if (header) ro.observe(header);
        if (nav) ro.observe(nav);
    }
})();
