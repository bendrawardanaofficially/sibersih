<section id="panduan" class="guide-section" aria-labelledby="panduan-title">
    <div class="guide-intro">
        <div class="wrap guide-header">
            <div class="guide-header__copy">
                <p class="guide-kicker">Panduan singkat · 3 bab</p>
                <h2 id="panduan-title" class="guide-title">Tiga langkah,<br><em>jelas dari awal.</em></h2>
                <p class="guide-lead">Gulir perlahan untuk mengendalikan alur dari pengajuan sampai status akhir, atau pilih langsung bab yang ingin Anda lihat.</p>
            </div>
            <div class="guide-shortcuts" aria-label="Tautan cepat layanan">
                <a class="guide-chip" href="{{ route('permohonan.create') }}">Ajukan permohonan</a>
                <a class="guide-chip" href="#pelacakan">Lacak status</a>
                <a class="guide-chip" href="{{ route('pengaduan.create') }}">Lapor anonim</a>
            </div>
        </div>
    </div>

    <div class="guide-track-shell" data-guide>
        <nav class="guide-chapters" aria-label="Bab panduan layanan">
            <div class="wrap guide-chapters__inner">
                <a href="#panduan-formulir" data-chapter-link="0">
                    <span class="guide-chapters__num">01</span>
                    <span class="guide-chapters__label">Isi formulir</span>
                </a>
                <a href="#panduan-kode" data-chapter-link="1">
                    <span class="guide-chapters__num">02</span>
                    <span class="guide-chapters__label">Simpan kode</span>
                </a>
                <a href="#panduan-status" data-chapter-link="2">
                    <span class="guide-chapters__num">03</span>
                    <span class="guide-chapters__label">Lihat status</span>
                </a>
            </div>
        </nav>

        <ol class="guide-chapters-list">
            {{-- BAB 1: ISI FORMULIR (Latar krem + foto suasana pelayanan lebar + dokumen formulir masuk dari samping) --}}
            <li id="panduan-formulir" class="chapter-track chapter-track--form" data-chapter="0" tabindex="-1">
                <div class="chapter-stage">
                    <div class="wrap chapter-grid chapter-grid--form">
                        <div class="chapter-copy">
                            <span class="chapter-badge">Bab 01 · Langkah pertama</span>
                            <h3 class="chapter-title">Isi formulir</h3>
                            <p class="chapter-desc">Masuk atau daftar akun warga, pilih jenis layanan, tulis perihal dan keterangan dengan bahasa sehari-hari, lalu unggah lampiran bila perlu.</p>
                            <ol class="chapter-checklist" aria-label="Urutan pengisian formulir">
                                <li data-check="1"><span>1</span> Pilih jenis layanan</li>
                                <li data-check="2"><span>2</span> Tulis perihal &amp; uraian</li>
                                <li data-check="3"><span>3</span> Unggah berkas &amp; kirim</li>
                            </ol>
                            <a class="chapter-cta" href="{{ route('permohonan.create') }}">Buka formulir permohonan →</a>
                        </div>

                        <div class="chapter-visual chapter-visual--form" aria-hidden="true">
                            <span class="chapter-numeral">01</span>
                            <div class="ch1-desk">
                                <div class="ch1-photo-wrap" data-ch1-photo>
                                    <img src="{{ asset('assets/warga-sibersih.webp') }}"
                                         srcset="{{ asset('assets/warga-sibersih-680.webp') }} 680w, {{ asset('assets/warga-sibersih.webp') }} 1400w"
                                         sizes="(max-width: 47.99rem) 92vw, 56vw"
                                         width="1400" height="933" loading="lazy"
                                         alt="">
                                    <span class="ch1-photo-scrim"></span>
                                </div>

                                <div class="guide-device ch1-sheet" data-ch1-sheet>
                                    <div class="guide-device__chrome">
                                        <span class="guide-dots"><i></i><i></i><i></i></span>
                                        <span class="guide-url">Contoh · sibersih/ajukan</span>
                                    </div>
                                    <div class="guide-sheet guide-scene-form">
                                        <div class="gf-head">
                                            <strong>Formulir permohonan</strong>
                                            <span class="sample-pill">Contoh</span>
                                        </div>
                                        <div class="gf-field" data-f="1">
                                            <span class="gf-label">1. Jenis layanan</span>
                                            <span class="gf-box">Kartu Keluarga <small>Target 7 hari</small></span>
                                        </div>
                                        <div class="gf-field" data-f="2">
                                            <span class="gf-label">2. Perihal permohonan</span>
                                            <span class="gf-box">Pembaruan data anggota keluarga</span>
                                        </div>
                                        <div class="gf-attach" data-f="3">
                                            <span class="gf-clip">📎</span>
                                            <span>berkas-pendukung.pdf</span>
                                            <span class="gf-ok">Siap</span>
                                        </div>
                                        <div class="gf-btn" data-f="4">Kirim permohonan</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            {{-- BAB 2: SIMPAN KODE (Bidang merah bata + teks krem + bukti pengajuan membesar & label Contoh) --}}
            <li id="panduan-kode" class="chapter-track chapter-track--code" data-chapter="1" tabindex="-1">
                <div class="chapter-stage">
                    <div class="wrap chapter-grid chapter-grid--code">
                        <div class="chapter-copy chapter-copy--light">
                            <span class="chapter-badge chapter-badge--gold">Bab 02 · Langkah kedua</span>
                            <h3 class="chapter-title">Simpan kode</h3>
                            <p class="chapter-desc chapter-desc--short">Simpan kode <code>PRM-</code> yang muncul setelah pengajuan terkirim agar Anda bisa mengecek status kapan saja tanpa perlu masuk akun.</p>
                            <p class="chapter-note">Kode pada gambar hanyalah <strong>contoh ilustrasi</strong>, bukan kode permohonan Anda.</p>
                        </div>

                        <div class="chapter-visual chapter-visual--code" aria-hidden="true">
                            <span class="chapter-numeral chapter-numeral--light">02</span>
                            <div class="ch2-stage">
                                <div class="guide-device ch2-receipt" data-ch2-receipt>
                                    <div class="guide-device__chrome">
                                        <span class="guide-dots"><i></i><i></i><i></i></span>
                                        <span class="sample-pill sample-pill--strong">Contoh</span>
                                    </div>
                                    <div class="guide-sheet guide-scene-receipt">
                                        <div class="gr-head">
                                            <svg class="gr-check-svg" viewBox="0 0 40 40" width="38" height="38" focusable="false">
                                                <circle class="gr-ring" cx="20" cy="20" r="17" pathLength="100"/>
                                                <path class="gr-tick" d="M12.5 20.5 17.8 25.6 28 14.8" pathLength="100"/>
                                            </svg>
                                            <div>
                                                <strong>Permohonan terkirim</strong>
                                                <small>Contoh bukti pengajuan</small>
                                            </div>
                                        </div>
                                        <div class="gr-code-card" data-ch2-card>
                                            <small>Contoh kode pelacakan</small>
                                            <b class="gr-code-text">PRM-AB12CD34</b>
                                            <span class="gr-highlight" data-ch2-shine></span>
                                        </div>
                                        <div class="gr-note" data-ch2-note>Catat atau tangkap layar kode ini</div>
                                    </div>
                                </div>
                                <span class="ch2-stem" data-ch2-stem></span>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            {{-- BAB 3: LIHAT STATUS (Latar biru tua + garis lanjutan bukti pengajuan menjadi linimasa Diajukan → Selesai) --}}
            <li id="panduan-status" class="chapter-track chapter-track--status" data-chapter="2" tabindex="-1">
                <div class="chapter-stage">
                    <div class="wrap chapter-grid chapter-grid--status">
                        <div class="chapter-copy chapter-copy--light">
                            <span class="chapter-badge chapter-badge--gold">Bab 03 · Langkah terakhir</span>
                            <h3 class="chapter-title">Lihat status</h3>
                            <p class="chapter-desc">Ketik kode <code>PRM-</code> di kolom pelacakan untuk melihat perjalanan berkas dari <strong>Diajukan</strong>, <strong>Diverifikasi</strong>, <strong>Diproses</strong>, hingga <strong>Selesai</strong> secara transparan.</p>
                            <a class="chapter-cta chapter-cta--light" href="#pelacakan">Coba lacak status sekarang →</a>
                        </div>

                        <div class="chapter-visual chapter-visual--status" aria-hidden="true">
                            <span class="chapter-numeral chapter-numeral--gold">03</span>
                            <div class="ch3-flow">
                                <div class="ch3-origin">
                                    <span class="sample-pill sample-pill--dark">Contoh</span>
                                    <b class="ch3-origin__code">PRM-AB12CD34</b>
                                </div>
                                <span class="ch3-bridge"><i data-ch3-bridge></i></span>

                                <div class="guide-device ch3-card">
                                    <div class="guide-device__chrome">
                                        <span class="guide-dots"><i></i><i></i><i></i></span>
                                        <span class="guide-url">Contoh · Riwayat status</span>
                                    </div>
                                    <div class="guide-sheet guide-scene-history">
                                        <div class="gh-top">
                                            <strong>Linimasa permohonan</strong>
                                            <span class="gh-pill" data-ch3-pill>Selesai ✓</span>
                                        </div>
                                        <div class="gh-list">
                                            <span class="gh-rail"><i class="gh-rail-fill" data-ch3-rail></i></span>
                                            <div class="gh-item" data-h="0">
                                                <span class="gh-dot"></span>
                                                <div><b>Diajukan</b><small>Permohonan &amp; kode tercatat</small></div>
                                            </div>
                                            <div class="gh-item" data-h="1">
                                                <span class="gh-dot"></span>
                                                <div><b>Diverifikasi</b><small>Kelengkapan berkas diperiksa</small></div>
                                            </div>
                                            <div class="gh-item" data-h="2">
                                                <span class="gh-dot"></span>
                                                <div><b>Diproses</b><small>Dokumen sedang disiapkan</small></div>
                                            </div>
                                            <div class="gh-item" data-h="3">
                                                <span class="gh-dot"></span>
                                                <div><b>Selesai</b><small>Status akhir tercatat resmi</small></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ol>
    </div>

    {{-- PENUTUP TERHUBUNG PEMBUKA: Mengembalikan potongan foto warga & latar krem sebagai jembatan menuju Kinerja Layanan --}}
    <div class="guide-echo" data-guide-echo>
        <div class="wrap guide-echo__inner">
            <div class="guide-echo__media" aria-hidden="true">
                <img src="{{ asset('assets/warga-lintas-generasi.webp') }}"
                     srcset="{{ asset('assets/warga-lintas-generasi-680.webp') }} 680w, {{ asset('assets/warga-lintas-generasi.webp') }} 1376w"
                     sizes="(max-width: 47.99rem) 94vw, 520px"
                     width="1376" height="768" loading="lazy"
                     alt="">
            </div>
            <div class="guide-echo__copy">
                <p class="home-kicker">Dari proses ke bukti nyata</p>
                <p class="guide-echo__headline">Setiap langkah tercatat,<br><em>kinerjanya terbuka untuk semua.</em></p>
            </div>
        </div>
    </div>
</section>
