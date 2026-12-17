<section class="music-bar" data-music-root data-expanded="false" aria-labelledby="judul-musik">
    <div class="music-bar__head">
        <span class="music-bar__record" data-music-disc aria-hidden="true"></span>
        <div class="music-bar__credit">
            <h2 id="judul-musik">Sumpah Pemuda</h2>
            <p>Instrumental orisinal SiBersih</p>
        </div>
        <div class="music-bar__btns">
            <button class="music-bar__action" data-music-toggle type="button" hidden
                    aria-label="Putar Sumpah Pemuda" aria-pressed="false" aria-controls="audio-sumpah-pemuda">
                <span class="music-bar__action-icon" aria-hidden="true"></span>
                <span data-music-label>Putar</span>
            </button>
            <button class="music-bar__more" data-music-expand type="button" hidden
                    aria-label="Tampilkan pengatur volume dan posisi lagu" aria-expanded="false"
                    aria-controls="music-controls-tray" title="Atur volume &amp; posisi lagu">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 7h16M4 17h16"/>
                    <circle cx="9" cy="7" r="2.2"/>
                    <circle cx="15" cy="17" r="2.2"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="music-controls-tray" class="music-bar__controls" data-music-custom hidden>
        <div class="music-seek">
            <div class="music-seek__meta">
                <label for="music-seek-range">Posisi lagu</label>
                <span class="music-seek__time" aria-live="off">
                    <span data-music-current>0:00</span>
                    <span aria-hidden="true">/</span>
                    <span data-music-duration>0:57</span>
                </span>
            </div>
            <input id="music-seek-range" class="music-range" data-music-seek
                   type="range" min="0" max="1000" step="1" value="0"
                   aria-label="Posisi lagu Sumpah Pemuda" aria-valuetext="0 menit 0 detik">
        </div>

        <div class="music-volume">
            <button type="button" class="music-mute" data-music-mute
                    aria-label="Bisukan musik" aria-pressed="false" title="Bisukan / nyalakan suara">
                <svg class="music-mute__on" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M11 5 6.5 9H3.5v6h3L11 19V5z"/>
                    <path d="M15.2 8.8a4.5 4.5 0 0 1 0 6.4M18 6a8.5 8.5 0 0 1 0 12"/>
                </svg>
                <svg class="music-mute__off" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M11 5 6.5 9H3.5v6h3L11 19V5z"/>
                    <path d="m16 9 5 6m0-6-5 6"/>
                </svg>
            </button>
            <label for="music-volume-range" class="music-volume__label">Volume</label>
            <input id="music-volume-range" class="music-range music-range--vol" data-music-volume
                   type="range" min="0" max="100" step="1" value="65"
                   aria-label="Volume musik" aria-valuetext="65 persen">
            <span class="music-volume__val" data-music-vol-val>65%</span>
        </div>
    </div>

    <div class="music-bar__native" data-music-native>
        <audio id="audio-sumpah-pemuda" controls preload="metadata" aria-label="Sumpah Pemuda, instrumental orisinal SiBersih">
            <source src="{{ route('media.sumpah-pemuda') }}" type="audio/mpeg">
            <a class="music-bar__source" href="{{ route('media.sumpah-pemuda') }}">Buka rekaman MP3 Sumpah Pemuda</a>
        </audio>
    </div>

    <p class="music-bar__error" data-music-error role="status" hidden>
        Pemutar belum dapat memutar lagu. <a class="music-bar__source" href="{{ route('media.sumpah-pemuda') }}">Buka rekaman MP3</a>
    </p>
</section>

<aside class="music-dock" data-music-dock hidden aria-label="Pemutar musik mengambang">
    <span class="music-dock__eq" aria-hidden="true"><i></i><i></i><i></i></span>
    <div class="music-dock__info">
        <strong>Sumpah Pemuda</strong>
        <span data-music-dock-time>0:00 / 0:57</span>
    </div>
    <button type="button" class="music-dock__btn" data-music-dock-toggle
            aria-label="Jeda Sumpah Pemuda" aria-pressed="true">
        <span class="music-bar__action-icon" aria-hidden="true"></span>
        <span data-music-dock-label>Jeda</span>
    </button>
    <button type="button" class="music-dock__mute" data-music-dock-mute
            aria-label="Bisukan musik" aria-pressed="false" title="Bisukan / nyalakan suara">
        <svg class="music-mute__on" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M11 5 6.5 9H3.5v6h3L11 19V5z"/>
            <path d="M15.5 8.8a4.5 4.5 0 0 1 0 6.4"/>
        </svg>
        <svg class="music-mute__off" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M11 5 6.5 9H3.5v6h3L11 19V5z"/>
            <path d="m16 9 5 6m0-6-5 6"/>
        </svg>
    </button>
</aside>
