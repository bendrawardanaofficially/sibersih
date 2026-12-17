(() => {
    const root = document.querySelector('[data-music-root]');
    if (!root) return;

    const audio = document.getElementById('audio-sumpah-pemuda');
    const toggle = root.querySelector('[data-music-toggle]');
    const expandBtn = root.querySelector('[data-music-expand]');
    const label = root.querySelector('[data-music-label]');
    const disc = root.querySelector('[data-music-disc]');
    const customPanel = root.querySelector('[data-music-custom]');
    const nativePanel = root.querySelector('[data-music-native]');
    const errorEl = root.querySelector('[data-music-error]');
    const seekInput = root.querySelector('[data-music-seek]');
    const curEl = root.querySelector('[data-music-current]');
    const durEl = root.querySelector('[data-music-duration]');
    const muteBtn = root.querySelector('[data-music-mute]');
    const volInput = root.querySelector('[data-music-volume]');
    const volVal = root.querySelector('[data-music-vol-val]');

    const dock = document.querySelector('[data-music-dock]');
    const dockToggle = dock?.querySelector('[data-music-dock-toggle]');
    const dockLabel = dock?.querySelector('[data-music-dock-label]');
    const dockTime = dock?.querySelector('[data-music-dock-time]');
    const dockMute = dock?.querySelector('[data-music-dock-mute]');

    if (!audio || !toggle || !customPanel) return;

    let hasStarted = false;
    let expanded = false;
    let heroVisible = true;
    let scrubbing = false;
    let lastNonZeroVol = 0.65;

    function formatTime(sec) {
        if (!Number.isFinite(sec) || sec < 0) return '0:00';
        const total = Math.floor(sec);
        const m = Math.floor(total / 60);
        const s = total % 60;
        return m + ':' + String(s).padStart(2, '0');
    }

    function formatSpokenTime(sec) {
        if (!Number.isFinite(sec) || sec < 0) return '0 menit 0 detik';
        const total = Math.floor(sec);
        return Math.floor(total / 60) + ' menit ' + (total % 60) + ' detik';
    }

    function setExpanded(next) {
        expanded = Boolean(next);
        customPanel.hidden = !expanded;
        root.dataset.expanded = String(expanded);
        if (expandBtn) {
            expandBtn.setAttribute('aria-expanded', String(expanded));
            expandBtn.setAttribute(
                'aria-label',
                expanded ? 'Sembunyikan pengatur volume dan posisi lagu' : 'Tampilkan pengatur volume dan posisi lagu'
            );
        }
    }

    function updateDockVisibility() {
        if (!dock) return;
        const playing = !audio.paused && !audio.ended;
        dock.hidden = !(hasStarted && !heroVisible && (playing || audio.currentTime > 0));
    }

    function updatePlayState() {
        const playing = !audio.paused && !audio.ended;
        const action = playing ? 'Jeda' : 'Putar';
        label.textContent = action;
        toggle.dataset.playing = String(playing);
        toggle.setAttribute('aria-pressed', String(playing));
        toggle.setAttribute('aria-label', action + ' Sumpah Pemuda');
        if (disc) disc.dataset.spinning = String(playing);

        if (dock && dockToggle && dockLabel) {
            dock.dataset.playing = String(playing);
            dockLabel.textContent = action;
            dockToggle.dataset.playing = String(playing);
            dockToggle.setAttribute('aria-pressed', String(playing));
            dockToggle.setAttribute('aria-label', action + ' Sumpah Pemuda');
        }
        updateDockVisibility();
    }

    function updateTimeline() {
        const duration = Number.isFinite(audio.duration) && audio.duration > 0 ? audio.duration : 57;
        const current = Math.min(duration, Math.max(0, audio.currentTime || 0));
        const pct = duration > 0 ? (current / duration) * 100 : 0;

        if (!scrubbing && seekInput) {
            seekInput.value = String(Math.round((current / duration) * 1000));
            seekInput.style.setProperty('--pct', pct.toFixed(2) + '%');
            seekInput.setAttribute('aria-valuetext', formatSpokenTime(current) + ' dari ' + formatSpokenTime(duration));
        }
        if (curEl) curEl.textContent = formatTime(current);
        if (durEl && Number.isFinite(audio.duration) && audio.duration > 0) {
            durEl.textContent = formatTime(audio.duration);
        }
        if (dockTime) {
            dockTime.textContent = formatTime(current) + ' / ' + formatTime(duration);
        }
    }

    function updateVolumeUI() {
        const muted = audio.muted || audio.volume === 0;
        const pct = muted ? 0 : Math.round(audio.volume * 100);
        if (volInput) {
            volInput.value = String(pct);
            volInput.style.setProperty('--pct', pct + '%');
            volInput.setAttribute('aria-valuetext', pct + ' persen');
        }
        if (volVal) volVal.textContent = pct + '%';
        [muteBtn, dockMute].forEach((btn) => {
            if (!btn) return;
            btn.setAttribute('aria-pressed', String(muted));
            btn.setAttribute('aria-label', muted ? 'Nyalakan suara musik' : 'Bisukan musik');
        });
    }

    function togglePlay() {
        hasStarted = true;
        if (!expanded) setExpanded(true);
        if (audio.paused || audio.ended) {
            if (errorEl) errorEl.hidden = true;
            const promise = audio.play();
            if (promise && typeof promise.catch === 'function') {
                promise.catch(() => {
                    if (errorEl) errorEl.hidden = false;
                    updatePlayState();
                });
            }
        } else {
            audio.pause();
        }
    }

    function toggleMute() {
        if (audio.muted || audio.volume === 0) {
            audio.muted = false;
            audio.volume = lastNonZeroVol > 0 ? lastNonZeroVol : 0.65;
        } else {
            lastNonZeroVol = audio.volume;
            audio.muted = true;
        }
        updateVolumeUI();
    }

    toggle.addEventListener('click', togglePlay);
    if (expandBtn) expandBtn.addEventListener('click', () => setExpanded(!expanded));
    if (dockToggle) dockToggle.addEventListener('click', togglePlay);
    if (muteBtn) muteBtn.addEventListener('click', toggleMute);
    if (dockMute) dockMute.addEventListener('click', toggleMute);

    if (seekInput) {
        seekInput.addEventListener('pointerdown', () => { scrubbing = true; });
        seekInput.addEventListener('pointerup', () => { scrubbing = false; });
        seekInput.addEventListener('input', () => {
            const duration = Number.isFinite(audio.duration) && audio.duration > 0 ? audio.duration : 57;
            const frac = Number(seekInput.value) / 1000;
            const target = frac * duration;
            seekInput.style.setProperty('--pct', (frac * 100).toFixed(2) + '%');
            if (curEl) curEl.textContent = formatTime(target);
            if (Number.isFinite(audio.duration) && audio.duration > 0) {
                audio.currentTime = target;
            }
        });
        seekInput.addEventListener('change', () => {
            scrubbing = false;
            const duration = Number.isFinite(audio.duration) && audio.duration > 0 ? audio.duration : 57;
            const target = (Number(seekInput.value) / 1000) * duration;
            if (Number.isFinite(audio.duration) && audio.duration > 0) {
                audio.currentTime = target;
            }
            updateTimeline();
        });
    }

    if (volInput) {
        volInput.addEventListener('input', () => {
            const pct = Math.min(100, Math.max(0, Number(volInput.value)));
            audio.volume = pct / 100;
            audio.muted = pct === 0;
            if (pct > 0) lastNonZeroVol = audio.volume;
            updateVolumeUI();
        });
    }

    ['play', 'pause', 'ended'].forEach((ev) => audio.addEventListener(ev, updatePlayState));
    ['loadedmetadata', 'durationchange', 'timeupdate', 'seeked'].forEach((ev) => audio.addEventListener(ev, updateTimeline));
    audio.addEventListener('volumechange', updateVolumeUI);

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            heroVisible = entries[0]?.isIntersecting ?? true;
            updateDockVisibility();
        }, { threshold: 0.15 });
        io.observe(root);
    }

    // Progressive enhancement: start compact (title + Putar + controls toggle); unfold seek/volume on play or expand
    audio.volume = 0.65;
    audio.removeAttribute('controls');
    if (nativePanel) nativePanel.hidden = true;
    toggle.hidden = false;
    if (expandBtn) expandBtn.hidden = false;
    setExpanded(false);
    updatePlayState();
    updateVolumeUI();
    updateTimeline();
})();
