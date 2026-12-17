@extends('layout')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/beranda.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/panduan.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/musik.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/beranda.js') }}" defer></script>
    <script src="{{ asset('assets/panduan.js') }}" defer></script>
    <script src="{{ asset('assets/musik.js') }}" defer></script>
@endpush

@section('content')
    @php
        $icons = asset('assets/layanan-icons.svg');
        $totalPermohonan = (int) ($s['total'] ?? 0);
        $selesaiPermohonan = (int) ($s['selesai'] ?? 0);
        $diprosesPermohonan = (int) ($s['diproses'] ?? 0);
        $rataHari = $s['rata'] ?? null;
        $tepatWaktu = $s['tepat'] ?? null;

        $metrics = [
            [
                'icon' => 'dokumen',
                'label' => 'Total permohonan',
                'value' => number_format($totalPermohonan, 0, ',', '.'),
                'unit' => '',
                'note' => $totalPermohonan > 0
                    ? number_format($diprosesPermohonan, 0, ',', '.') . ' sedang berjalan'
                    : 'Belum ada permohonan masuk',
            ],
            [
                'icon' => 'selesai',
                'label' => 'Permohonan selesai',
                'value' => number_format($selesaiPermohonan, 0, ',', '.'),
                'unit' => '',
                'note' => $totalPermohonan > 0
                    ? 'dari ' . number_format($totalPermohonan, 0, ',', '.') . ' permohonan'
                    : '0 selesai',
            ],
            [
                'icon' => 'waktu',
                'label' => 'Rata-rata penyelesaian',
                'value' => $rataHari !== null ? str_replace('.', ',', number_format((float) $rataHari, 1, '.', '')) : null,
                'unit' => 'hari',
                'note' => $rataHari === null ? 'Belum dapat dihitung (belum ada yang selesai)' : 'Dari pengajuan hingga selesai',
            ],
            [
                'icon' => 'target',
                'label' => 'Selesai tepat waktu',
                'value' => $tepatWaktu !== null ? (string) $tepatWaktu : null,
                'unit' => '%',
                'note' => $tepatWaktu === null ? 'Belum dapat dihitung (belum ada yang selesai)' : 'Sesuai target hari layanan',
            ],
        ];
    @endphp

    @php
        $potongHash = fn (?string $h) => $h ? substr($h, 0, 10) . '…' . substr($h, -6) : '—';
        $angkaHero = [
            ['nilai' => $totalPermohonan, 'label' => 'Permohonan tercatat'],
            ['nilai' => $selesaiPermohonan, 'label' => 'Permohonan selesai'],
            ['nilai' => (int) $pengaduan['total'], 'label' => 'Laporan anonim'],
            ['nilai' => (int) $integritas['total'], 'label' => 'Blok audit terkunci'],
        ];
    @endphp

    <div class="home-scroll-progress" aria-hidden="true"></div>

    {{-- 1. PEMBUKA: PESAN UTAMA + FOTO BERSTEMPEL --}}
    <section class="desk-hero" aria-labelledby="judul-beranda">
        <div class="wrap desk-hero__grid">
            <div class="desk-hero__copy">
                <p class="desk-hero__services" aria-label="Layanan yang tersedia">
                    <span class="desk-hero__services-list">
                        @foreach($s['layanan']->take(5) as $layanan)
                            <span>{{ $layanan->nama }}</span>
                        @endforeach
                    </span>
                </p>
                <h1 id="judul-beranda" class="desk-hero__title">Urus surat tanpa <em>bolak-balik</em> ke loket.</h1>
                <p class="desk-hero__lead">Ajukan permohonan dari rumah, pantau statusnya dengan kode PRM, dan laporkan pungli tanpa menyebut nama. Setiap perubahan status dicatat dan bisa diperiksa siapa saja.</p>

                <div class="desk-hero__actions">
                    <a class="btn" href="{{ route('permohonan.create') }}">
                        <svg aria-hidden="true"><use href="{{ $icons }}#dokumen"/></svg>
                        <span>Ajukan permohonan</span>
                    </a>
                    <a class="btn alt" href="{{ route('pengaduan.create') }}">
                        <svg aria-hidden="true"><use href="{{ $icons }}#perisai"/></svg>
                        <span>Laporkan pungli</span>
                    </a>
                </div>

                <p class="desk-hero__note">
                    @auth
                        Masuk sebagai <strong>{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</strong>. Anda dapat langsung mengajukan, melacak, atau melapor.
                    @else
                        Pengajuan perlu akun. Melacak status dan melapor bisa langsung tanpa masuk.
                    @endauth
                </p>
            </div>

            <figure class="desk-hero__photo">
                <img src="{{ asset('assets/warga-lintas-generasi.webp') }}"
                     srcset="{{ asset('assets/warga-lintas-generasi-680.webp') }} 680w, {{ asset('assets/warga-lintas-generasi.webp') }} 1376w"
                     sizes="(max-width: 60rem) 92vw, 46vw"
                     width="1376" height="768" fetchpriority="high"
                     alt="Petugas pelayanan publik membantu warga lanjut usia bersama remaja dan anggota keluarga dewasa memeriksa formulir dengan ramah.">
                <figcaption class="stempel {{ $integritas['valid'] ? 'stempel--ok' : '' }}">
                    {{ $integritas['valid'] ? 'Jejak audit utuh' : 'Jejak audit terputus' }}
                    <small>diperiksa {{ now()->locale('id')->translatedFormat('d M Y') }}</small>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- 2. KARTU LACAK BERBENTUK TIKET ANTREAN --}}
    <div class="wrap">
        <section class="ticket" id="pelacakan" aria-labelledby="judul-pelacakan">
            <div class="ticket__stub" aria-hidden="true">
                <span class="ticket__stub-label">Lacak</span>
                <span class="ticket__stub-no">No. {{ str_pad((string) ($totalPermohonan + 1), 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="ticket__body tracker__body"
                 data-react="TrackerConsole"
                 data-props="{{ json_encode(['actions' => ['prm' => route('lacak'), 'adu' => route('pengaduan.lacak')], 'reportUrl' => route('pengaduan.create'), 'icons' => $icons]) }}">
                <p class="tracker__kicker">Tanpa masuk akun</p>
                <h2 id="judul-pelacakan" class="tracker__title">Lacak permohonan atau pengaduan</h2>

                <div class="tracker__panel" id="panel-prm">
                    <h3 id="judul-lacak-prm" class="tracker__panel-title">Lacak permohonan layanan</h3>
                    <form method="get" action="{{ route('lacak') }}" class="lookup-form">
                        <label for="kode-permohonan">Kode permohonan</label>
                        <div class="lookup-form__row">
                            <input id="kode-permohonan" type="text" name="kode" value="{{ old('kode') }}"
                                   placeholder="PRM-AB12CD34" aria-describedby="petunjuk-lacak-prm"
                                   autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                            <button type="submit" class="btn">Lacak PRM</button>
                        </div>
                        <p id="petunjuk-lacak-prm" class="lookup-hint">Format: <code>PRM-</code> + 8 huruf/angka, contoh <code>PRM-AB12CD34</code>.</p>
                    </form>
                </div>

                <div class="tracker__panel" id="panel-adu">
                    <h3 id="judul-lacak-adu" class="tracker__panel-title">Lacak pengaduan anonim</h3>
                    <form method="get" action="{{ route('pengaduan.lacak') }}" class="lookup-form">
                        <label for="kode-pengaduan-beranda">Kode pengaduan</label>
                        <div class="lookup-form__row">
                            <input id="kode-pengaduan-beranda" type="text" name="kode" value=""
                                   placeholder="ADU-AB12CD34" aria-describedby="petunjuk-lacak-adu"
                                   autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                            <button type="submit" class="btn">Lacak ADU</button>
                        </div>
                        <p id="petunjuk-lacak-adu" class="lookup-hint">
                            Format: <code>ADU-</code> + 8 huruf/angka, contoh <code>ADU-AB12CD34</code>.
                            <a href="{{ route('pengaduan.create') }}">Belum melapor? Kirim anonim</a>
                        </p>
                    </form>
                </div>
            </div>
        </section>

        <dl class="tally"
            data-react="LiveStats"
            data-props="{{ json_encode(['items' => collect($angkaHero)->map(fn ($a) => ['label' => $a['label'], 'value' => $a['nilai']])->values()]) }}">
            @foreach($angkaHero as $angka)
                <div class="hero-stat">
                    <dt>{{ $angka['label'] }}</dt>
                    <dd>{{ number_format($angka['nilai'], 0, ',', '.') }}</dd>
                </div>
            @endforeach
        </dl>
    </div>

    {{-- 3. YANG KAMI PERBAIKI: DULU VS DI SIBERSIH --}}
    @php
        $perbaikan = [
            [
                'dulu' => 'Datang ke loket hanya untuk bertanya, "Berkas saya sudah sampai mana?"',
                'kini' => 'Ketik kode PRM, status dan linimasanya langsung terlihat. Setiap layanan punya batas hari yang ikut dipublikasikan.',
            ],
            [
                'dulu' => 'Diminta "uang pelicin", tapi takut melapor karena identitas bisa ketahuan.',
                'kini' => 'Lapor tanpa akun dan tanpa alamat IP. Isi laporan dienkripsi, dan Anda tetap bisa memantau tindak lanjutnya dengan kode ADU.',
            ],
            [
                'dulu' => 'Riwayat perubahan data bisa dihapus tanpa ada yang tahu.',
                'kini' => 'Setiap tindakan petugas masuk buku register digital berantai hash. Satu catatan diubah, rantainya putus dan ketahuan.',
            ],
        ];
    @endphp
    <section class="wrap fixes" aria-labelledby="judul-perbaikan" data-reveal>
        <div class="section-head">
            <p class="home-kicker">Kenapa SiBersih dibuat</p>
            <h2 class="home-heading" id="judul-perbaikan">Tiga hal yang kami perbaiki</h2>
        </div>
        <div class="fixes__table" role="table" aria-label="Perbandingan sebelum dan sesudah SiBersih">
            <div class="fixes__row fixes__row--head" role="row">
                <span role="columnheader">No.</span>
                <span role="columnheader">Dulu</span>
                <span role="columnheader">Di SiBersih</span>
            </div>
            @foreach($perbaikan as $i => $p)
                <div class="fixes__row" role="row">
                    <span class="fixes__no" role="cell">{{ $i + 1 }}</span>
                    <p class="fixes__dulu" role="cell">{{ $p['dulu'] }}</p>
                    <p class="fixes__kini" role="cell">{{ $p['kini'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. BUKU REGISTER DIGITAL (DATA ASLI) + JAMINAN --}}
    <section class="wrap register" aria-labelledby="judul-register" data-reveal>
        <div class="register__book">
            <div class="register__head">
                <div>
                    <p class="home-kicker">Buku register digital</p>
                    <h2 class="home-heading" id="judul-register">Jejak audit berantai hash</h2>
                </div>
                <span class="stempel {{ $integritas['valid'] ? 'stempel--ok' : '' }}">{{ $integritas['valid'] ? 'Rantai utuh' : 'Rantai terputus' }}</span>
            </div>
            <p class="register__lead">Setiap baris menyimpan sidik jari SHA-256 baris sebelumnya, jadi catatan lama tidak bisa diubah diam-diam.@if($rantai->isNotEmpty()) Di bawah ini {{ $rantai->count() }} catatan terbaru, diambil langsung dari basis data tanpa data pribadi.@endif</p>

            @if($rantai->isEmpty())
                <p class="register__empty">Buku register masih kosong. Baris pertama tercatat begitu ada aktivitas pertama, misalnya warga mendaftar akun.</p>
            @else
                <div class="tablewrap">
                    <table class="register__table">
                        <thead><tr><th scope="col">No.</th><th scope="col">Aksi</th><th scope="col">Waktu</th><th scope="col">Sidik jari (hash)</th></tr></thead>
                        <tbody>
                        @foreach($rantai as $blok)
                            @php $blokPutus = ! $integritas['valid'] && $integritas['putus_di'] !== null && $blok->id >= $integritas['putus_di']; @endphp
                            <tr @class(['is-bad' => $blokPutus])>
                                <td class="register__no">#{{ $blok->id }}</td>
                                <td>{{ $blok->labelAksi() }}</td>
                                <td class="register__time">{{ $blok->created_at->locale('id')->translatedFormat('d M, H.i') }}</td>
                                <td><code>{{ $potongHash($blok->hash) }}</code></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <a class="register__link" href="{{ route('transparansi') }}">Periksa seluruh rantai &amp; coba simulasinya <span aria-hidden="true">→</span></a>
        </div>

        <div class="register__promises">
            <h3>Yang kami jamin</h3>
            <ol class="promises">
                <li><b>Lacak tanpa login.</b> Hasil pelacakan tidak menampilkan nama, NIK, atau isi berkas.</li>
                <li><b>Pelapor terlindungi.</b> Tanpa akun dan alamat IP; isi laporan disimpan terenkripsi.</li>
                <li><b>NIK tidak terbaca.</b> Disimpan terenkripsi dan di-hash untuk mencegah akun ganda.</li>
                <li><b>Batas waktu terbuka.</b> Berkas yang melewati target hari ikut tampil di Pusat Transparansi.</li>
                <li><b>Ramah semua usia.</b> Huruf besar, kontras tinggi, mode gelap, dan bisa dipakai dengan papan ketik.</li>
            </ol>
        </div>
    </section>

    {{-- KOMITMEN SDG 16: FITUR -> TARGET, DENGAN BUKTI DATA LANGSUNG --}}
    @php
        $rantaiUtuh = $integritas['valid'];
        $targetSdg = [
            [
                'kode' => '16.5',
                'judul' => 'Kurangi korupsi & suap',
                'ikon' => 'perisai',
                'fitur' => 'Pengaduan anonim pungli, suap, dan penyalahgunaan wewenang. Tanpa akun, tanpa alamat IP.',
                'bukti' => $pengaduan['total'] > 0
                    ? number_format($pengaduan['total'], 0, ',', '.') . ' laporan · ' . $pengaduan['ditindaklanjuti'] . '% ditindaklanjuti'
                    : 'Kanal laporan aktif · belum ada laporan',
                'waspada' => false,
                'tautan' => route('pengaduan.create'),
                'aksi' => 'Laporkan dugaan korupsi',
            ],
            [
                'kode' => '16.6',
                'judul' => 'Lembaga akuntabel & transparan',
                'ikon' => 'rantai',
                'fitur' => 'Setiap tindakan petugas dikunci dalam jejak audit berantai hash. Diubah sedikit saja, rantainya putus.',
                'bukti' => $rantaiUtuh
                    ? 'Rantai utuh · ' . number_format($integritas['total'], 0, ',', '.') . ' catatan terverifikasi'
                    : 'Rantai terputus · ' . number_format($integritas['total'], 0, ',', '.') . ' catatan diperiksa',
                'waspada' => ! $rantaiUtuh,
                'tautan' => route('transparansi'),
                'aksi' => 'Periksa integritas audit',
            ],
            [
                'kode' => '16.10',
                'judul' => 'Akses publik atas informasi',
                'ikon' => 'mata',
                'fitur' => 'Status berkas bisa dilacak tanpa login, dan kinerja layanan dibuka untuk semua orang.',
                'bukti' => number_format($totalPermohonan, 0, ',', '.') . ' permohonan dapat dilacak publik',
                'waspada' => false,
                'tautan' => '#kinerja',
                'aksi' => 'Lihat kinerja layanan',
            ],
        ];
    @endphp
    <div class="wrap">
        <section class="sdg-mission" aria-labelledby="judul-sdg" data-reveal>
            <div class="sdg-mission__intro">
                <div class="sdg-tile" aria-hidden="true">
                    <span class="sdg-tile__num">16</span>
                    <span class="sdg-tile__txt">Peace, Justice &amp; Strong Institutions</span>
                    <svg class="sdg-tile__icon"><use href="{{ $icons }}#timbangan"/></svg>
                </div>
                <div>
                    <p class="home-kicker">Smart Governance · SDG 16</p>
                    <h2 class="home-heading" id="judul-sdg">Layanan cepat, <em>tata kelola bersih.</em></h2>
                    <p class="sdg-mission__lead">
                        SiBersih menyelam ke inti proses pelayanan publik: setiap berkas punya target waktu, setiap keputusan meninggalkan jejak yang tidak bisa dihapus,
                        dan setiap warga bisa melapor tanpa takut. Tiga fitur, tiga target SDG 16, semua dengan bukti data langsung.
                    </p>
                    <p class="integrity-chip {{ $rantaiUtuh ? 'integrity-chip--ok' : 'integrity-chip--bad' }}" role="status">
                        <span class="integrity-chip__dot" aria-hidden="true"></span>
                        {{ $rantaiUtuh ? 'Jejak audit utuh' : 'Peringatan: jejak audit terputus' }}
                        <span class="integrity-chip__meta">diperiksa otomatis · {{ number_format($integritas['total'], 0, ',', '.') }} catatan</span>
                    </p>
                </div>
            </div>

            <ol class="sdg-targets">
                @foreach($targetSdg as $t)
                    <li class="sdg-target">
                        <div class="sdg-target__top">
                            <span class="sdg-target__icon" aria-hidden="true"><svg><use href="{{ $icons }}#{{ $t['ikon'] }}"/></svg></span>
                            <span class="sdg-target__code">Target {{ $t['kode'] }}</span>
                        </div>
                        <h3>{{ $t['judul'] }}</h3>
                        <p>{{ $t['fitur'] }}</p>
                        <p class="sdg-target__proof @if($t['waspada']) sdg-target__proof--bad @endif"><span class="sdg-target__live" aria-hidden="true"></span>{{ $t['bukti'] }}</p>
                        <a class="sdg-target__link" href="{{ $t['tautan'] }}">{{ $t['aksi'] }} <span aria-hidden="true">→</span></a>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>

    {{-- PANDUAN 3 BAB + PENUTUP TERHUBUNG PEMBUKA --}}
    @include('partials.panduan')

    {{-- KINERJA LAYANAN (DATA ASLI APLIKASI) --}}
    <div class="wrap">
        <section id="kinerja" class="public-performance" aria-labelledby="judul-kinerja" data-reveal>
            <div class="performance-head">
                <div>
                    <p class="home-kicker">Transparansi publik</p>
                    <h2 class="home-heading" id="judul-kinerja">Kinerja layanan</h2>
                </div>
                <p class="performance-source">Angka di bawah ini diambil langsung dari data SiBersih. Nilai nol ditampilkan terpisah dari metrik yang belum dapat dihitung.</p>
            </div>
            <dl class="public-metrics">
                @foreach($metrics as $metric)
                    <div class="public-metric @if($metric['value'] === null) public-metric--na @endif">
                        <dt><svg aria-hidden="true"><use href="{{ $icons }}#{{ $metric['icon'] }}"/></svg>{{ $metric['label'] }}</dt>
                        <dd>
                            @if($metric['value'] === null)
                                <span class="metric-na" aria-label="Belum dapat dihitung">—</span>
                                <span class="metric-note">{{ $metric['note'] }}</span>
                            @else
                                <span class="metric-val">{{ $metric['value'] }}@if($metric['unit'])<span class="metric-unit">{{ $metric['unit'] }}</span>@endif</span>
                                @if(!empty($metric['note']))
                                    <span class="metric-sub">{{ $metric['note'] }}</span>
                                @endif
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>

            <div class="performance-table">
                <div class="performance-table__head">
                    <h3>Kinerja per jenis layanan</h3>
                    <span class="performance-table__legend">0% = sudah ada permohonan, belum selesai · Belum dapat dihitung = belum ada permohonan</span>
                </div>
                <table aria-label="Target dan penyelesaian permohonan per layanan">
                    <thead><tr>
                        <th scope="col">Jenis layanan</th>
                        <th scope="col">Target waktu</th>
                        <th scope="col">Selesai dari total</th>
                        <th scope="col">Penyelesaian</th>
                    </tr></thead>
                    <tbody>
                    @forelse($s['layanan'] as $layanan)
                        @php
                            $total = (int) $layanan->permohonans_count;
                            $selesaiItem = (int) $layanan->selesai_count;
                            $persen = $total > 0 ? (int) round(100 * $selesaiItem / $total) : null;
                        @endphp
                        <tr>
                            <th scope="row">{{ $layanan->nama }}</th>
                            <td><span class="mobile-key" aria-hidden="true">Target waktu</span>{{ $layanan->sla_hari }} hari</td>
                            <td><span class="mobile-key" aria-hidden="true">Selesai dari total</span>{{ $selesaiItem }} dari {{ $total }}</td>
                            <td><span class="mobile-key" aria-hidden="true">Penyelesaian</span>
                                @if($persen === null)
                                    <span class="no-requests">Belum dapat dihitung <small>(0 permohonan)</small></span>
                                @else
                                    <span class="completion-rate">
                                        <progress max="100" value="{{ $persen }}" aria-label="Penyelesaian {{ $layanan->nama }} {{ $persen }} persen"></progress>
                                        <strong>{{ $persen }}%</strong>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada data layanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="performance-cta">
                <div>
                    <h3>Pengaduan anonim &amp; integritas audit</h3>
                    <p>
                        @if($pengaduan['total'] > 0)
                            {{ number_format($pengaduan['total'], 0, ',', '.') }} laporan diterima, {{ $pengaduan['ditindaklanjuti'] }}% sudah ditindaklanjuti, {{ $pengaduan['selesai'] }}% selesai.
                        @else
                            Belum ada laporan masuk. Rekap per kategori akan tampil otomatis begitu laporan pertama diterima.
                        @endif
                        Rekap lengkap dan bukti rantai hash dibuka di Pusat Transparansi.
                    </p>
                </div>
                <a class="btn" href="{{ route('transparansi') }}">Buka Pusat Transparansi <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </div>

    {{-- 7. PENUTUP --}}
    <section class="wrap closing" aria-labelledby="judul-penutup" data-reveal>
        <div class="closing__card">
            <div class="closing__copy">
                <p class="closing__kicker">Siap mengurus berkas?</p>
                <h2 id="judul-penutup">Mulai dari rumah, pantau sampai selesai.</h2>
                <p>Pengajuan butuh akun warga. Melacak dan melapor bisa langsung, tanpa daftar.</p>
                <div class="closing__actions">
                    <a class="btn closing__btn" href="{{ route('permohonan.create') }}">Ajukan permohonan</a>
                    <a class="btn alt" href="{{ route('transparansi') }}">Buka Pusat Transparansi</a>
                </div>
            </div>
            <div class="closing__music">
                @include('partials.musik')
            </div>
        </div>
    </section>
@endsection
