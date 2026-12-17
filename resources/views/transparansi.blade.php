@extends('layout')
@section('title', 'Pusat Transparansi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/transparansi.css') }}">
@endpush

@section('content')
@php
    $icons = asset('assets/layanan-icons.svg');
    $utuh = $integritas['valid'];
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $potong = fn (?string $h) => $h ? substr($h, 0, 10) . '…' . substr($h, -6) : '—';
    $maksKategori = max(1, ...array_values($pengaduan['kategori']));
    $maksAktivitas = max(1, (int) $aktivitas->max('jumlah'));
    $tahapPengaduan = [
        'diterima' => 'Laporan masuk & dicatat',
        'ditelaah' => 'Bukti awal dipelajari',
        'ditindaklanjuti' => 'Diteruskan ke pengawas',
        'selesai' => 'Tanggapan akhir diberikan',
    ];
@endphp

<div class="transp">
    {{-- HERO + SEGEL INTEGRITAS --}}
    <section class="transp-hero" aria-labelledby="judul-transparansi">
        <div class="transp-hero__text">
            <p class="eyebrow">Pusat transparansi · SDG 16.5 · 16.6 · 16.10</p>
            <h1 id="judul-transparansi">Jangan percaya kami. <em>Periksa sendiri.</em></h1>
            <p class="transp-lead">
                Halaman ini membuka bukti tata kelola SiBersih kepada siapa pun, tanpa login. Sistem menghitung ulang seluruh rantai hash
                jejak audit dan merekap pengaduan anonim secara langsung dari basis data. Identitas warga, isi laporan, dan nama instansi
                tidak pernah ditampilkan.
            </p>
            <ul class="transp-pills" aria-label="Prinsip">
                <li><svg aria-hidden="true"><use href="{{ $icons }}#rantai"/></svg>Anti-manipulasi</li>
                <li><svg aria-hidden="true"><use href="{{ $icons }}#mata"/></svg>Terbuka untuk publik</li>
                <li><svg aria-hidden="true"><use href="{{ $icons }}#perisai"/></svg>Melindungi pelapor</li>
            </ul>
        </div>

        <div class="seal {{ $utuh ? 'seal--ok' : 'seal--bad' }}" role="status" aria-live="polite">
            <div class="seal__ring" aria-hidden="true">
                <svg viewBox="0 0 120 120">
                    <defs><path id="seal-circle" d="M60 60 m-46 0 a46 46 0 1 1 92 0 a46 46 0 1 1 -92 0"/></defs>
                    <text><textPath href="#seal-circle">SIBERSIH · JEJAK AUDIT · SHA-256 · SIBERSIH · JEJAK AUDIT · SHA-256 ·</textPath></text>
                    @if($utuh)
                        <path class="seal__mark" d="M40 61 l13 13 l27 -29"/>
                    @else
                        <path class="seal__mark" d="M60 38 v28 M60 80 v2"/>
                    @endif
                </svg>
            </div>
            <div class="seal__body">
                <p class="seal__label">{{ $utuh ? 'Integritas terverifikasi' : 'Integritas gagal diverifikasi' }}</p>
                <p class="seal__title">{{ $utuh ? 'Rantai audit utuh' : 'Rantai audit terputus' }}</p>
                <p class="seal__desc">
                    @if($utuh)
                        {{ $fmt($integritas['total']) }} catatan dihitung ulang dan cocok. Tidak ada catatan yang diubah atau dihapus.
                    @else
                        Ketidakcocokan terdeteksi pada catatan #{{ $integritas['putus_di'] }}. Catatan sejak titik ini perlu diinvestigasi oleh admin inspektorat.
                    @endif
                </p>
                <dl class="seal__meta">
                    <div><dt>Hash terakhir</dt><dd><code>{{ $potong($integritas['hash_terakhir']) }}</code></dd></div>
                    <div><dt>Diperiksa</dt><dd>{{ \Illuminate\Support\Carbon::parse($integritas['diperiksa'])->translatedFormat('d M Y, H:i') }}</dd></div>
                </dl>
            </div>
        </div>
    </section>

    {{-- ANGKA KUNCI --}}
    <dl class="transp-kpis">
        <div class="kpi"><dt>Catatan audit terkunci</dt><dd>{{ $fmt($integritas['total']) }}</dd></div>
        <div class="kpi"><dt>Pengaduan anonim diterima</dt><dd>{{ $fmt($pengaduan['total']) }}</dd></div>
        <div class="kpi"><dt>Pengaduan ditindaklanjuti</dt>
            <dd>@if($pengaduan['ditindaklanjuti'] === null)<span class="kpi__na">—</span>@else{{ $pengaduan['ditindaklanjuti'] }}<small>%</small>@endif</dd></div>
        <div class="kpi {{ $permohonan['terlambat'] > 0 ? 'kpi--warn' : '' }}"><dt>Permohonan melewati target</dt><dd>{{ $fmt($permohonan['terlambat']) }}<small>dari {{ $fmt($permohonan['total']) }}</small></dd></div>
    </dl>

    {{-- RANTAI HASH --}}
    <section class="transp-section" aria-labelledby="judul-rantai">
        <header class="transp-section__head">
            <div>
                <p class="eyebrow">Akuntabilitas · SDG 16.6</p>
                <h2 id="judul-rantai">Rantai bukti yang tidak bisa dihapus</h2>
            </div>
            <p class="muted">Setiap catatan menyimpan sidik jari (hash) catatan sebelumnya. Mengubah satu huruf di masa lalu membuat semua hash sesudahnya tidak cocok, jadi manipulasi langsung ketahuan.</p>
        </header>

        <ol class="howto" aria-label="Cara kerja rantai hash">
            <li><span>1</span><div><b>Tindakan terjadi</b><small>Petugas mengubah status, warga mengajukan, admin menanggapi.</small></div></li>
            <li><span>2</span><div><b>Dikunci SHA-256</b><small>Isi catatan + hash sebelumnya diringkas menjadi sidik jari unik.</small></div></li>
            <li><span>3</span><div><b>Diperiksa ulang publik</b><small>Halaman ini menghitung ulang seluruh rantai setiap kali dibuka.</small></div></li>
        </ol>

        @if($blok->isEmpty())
            <p class="empty-note">Belum ada catatan audit. Blok pertama akan muncul setelah aktivitas pertama tercatat.</p>
        @else
            <ol class="chain" aria-label="{{ $blok->count() }} blok audit terbaru">
                @foreach($blok as $b)
                    <li class="block {{ ! $utuh && $integritas['putus_di'] !== null && $b->id >= $integritas['putus_di'] ? 'block--bad' : '' }}">
                        <div class="block__head">
                            <span class="block__id">Blok #{{ $b->id }}</span>
                            <time datetime="{{ $b->created_at->toIso8601String() }}">{{ $b->created_at->translatedFormat('d M, H:i') }}</time>
                        </div>
                        <p class="block__aksi">{{ $b->labelAksi() }}</p>
                        <dl class="block__hash">
                            <div><dt>Hash sebelumnya</dt><dd><code>{{ $potong($b->prev_hash) }}</code></dd></div>
                            <div><dt>Hash blok</dt><dd><code class="is-current">{{ $potong($b->hash) }}</code></dd></div>
                        </dl>
                    </li>
                @endforeach
            </ol>
            <p class="chain-note muted">Menampilkan 5 blok terbaru. Keterangan rinci dan identitas pengguna hanya dapat dibuka oleh admin inspektorat.</p>
        @endif

        @if($aktivitas->isNotEmpty())
            <div class="panel">
                <h3>Aktivitas yang tercatat</h3>
                <ul class="bars">
                    @foreach($aktivitas as $a)
                        <li>
                            <span class="bars__label">{{ $a['label'] }}</span>
                            <span class="bars__track" aria-hidden="true"><i style="--w: {{ round(100 * $a['jumlah'] / $maksAktivitas) }}%"></i></span>
                            <span class="bars__val">{{ $fmt($a['jumlah']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    {{-- LAB INTERAKTIF (REACT): COBA MANIPULASI RANTAI --}}
    @php
        $labBlok = [
            'PRM-DEMO0001 diajukan',
            'Diverifikasi petugas loket',
            'Status: Diproses',
            'Status: Selesai',
        ];
    @endphp
    <section class="transp-section chain-lab" aria-labelledby="judul-lab">
        <div class="chain-lab__copy">
            <p class="eyebrow">Coba sendiri · Simulasi interaktif</p>
            <h2 id="judul-lab">Ubah satu blok, lihat rantainya putus</h2>
            <p class="muted">Blok-blok di samping dikunci dengan SHA-256 sungguhan di browser Anda. Edit teks salah satu blok, misalnya ubah "Diproses" menjadi "Selesai", dan perhatikan semua blok sesudahnya langsung gagal diverifikasi. Mekanisme yang sama menjaga jejak audit SiBersih.</p>
            <ul class="assure">
                <li>Hash dihitung ulang setiap kali teks berubah.</li>
                <li>Blok sesudahnya menyimpan hash blok sebelumnya, jadi ikut putus.</li>
                <li>Data contoh, tidak ada data warga yang dipakai.</li>
            </ul>
        </div>
        <div class="chain-lab__demo"
             data-react="HashChainDemo"
             data-props="{{ json_encode(['entries' => $labBlok, 'tamperIndex' => 2, 'tamperText' => 'Status: Selesai', 'editable' => true]) }}">
            <noscript><p class="muted">Aktifkan JavaScript untuk mencoba simulasi rantai hash.</p></noscript>
        </div>
    </section>

    {{-- PENGADUAN ANONIM --}}
    <section class="transp-section" aria-labelledby="judul-pengaduan">
        <header class="transp-section__head">
            <div>
                <p class="eyebrow">Anti-korupsi · SDG 16.5</p>
                <h2 id="judul-pengaduan">Rekap pengaduan anonim</h2>
            </div>
            <p class="muted">Publik dapat memantau apakah laporan benar-benar ditindaklanjuti. Hanya angka agregat yang ditampilkan: isi laporan dan instansi tetap dirahasiakan untuk melindungi pelapor.</p>
        </header>

        <div class="split">
            <div class="panel">
                <h3>Alur tindak lanjut</h3>
                <ol class="funnel">
                    @foreach($tahapPengaduan as $status => $ket)
                        @php $n = $pengaduan['status'][$status]; @endphp
                        <li class="funnel__step funnel__step--{{ $status }}">
                            <span class="funnel__n">{{ $fmt($n) }}</span>
                            <span class="funnel__txt"><b>{{ ucfirst($status) }}</b><small>{{ $ket }}</small></span>
                        </li>
                    @endforeach
                </ol>
                <p class="panel__foot">
                    @if($pengaduan['total'] > 0)
                        <strong>{{ $pengaduan['selesai'] }}%</strong> laporan sudah selesai ditangani. Status hanya bisa maju dan tercatat di jejak audit.
                    @else
                        Belum ada laporan. Kanal pengaduan anonim aktif 24 jam.
                    @endif
                </p>
            </div>

            <div class="panel">
                <h3>Per kategori dugaan pelanggaran</h3>
                <ul class="bars bars--cat">
                    @foreach($pengaduan['kategori'] as $kategori => $n)
                        <li>
                            <span class="bars__label">{{ $kategori }}</span>
                            <span class="bars__track" aria-hidden="true"><i style="--w: {{ round(100 * $n / $maksKategori) }}%"></i></span>
                            <span class="bars__val">{{ $fmt($n) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="transp-cta">
            <div>
                <h3>Melihat pungli, suap, atau pelayanan yang sengaja diperlambat?</h3>
                <p>Laporkan tanpa akun dan tanpa pencatatan alamat IP. Anda akan menerima kode <code>ADU-</code> untuk memantau tindak lanjutnya.</p>
            </div>
            <div class="transp-cta__actions">
                <a class="btn" href="{{ route('pengaduan.create') }}">Lapor anonim</a>
                <a class="btn alt" href="{{ route('beranda') }}#kinerja">Lihat kinerja layanan</a>
            </div>
        </div>
    </section>

    <p class="privacy-note">
        <svg aria-hidden="true"><use href="{{ $icons }}#perisai"/></svg>
        Data di halaman ini dihitung langsung dari sistem. NIK dienkripsi AES-256, pengaduan tidak menyimpan identitas maupun alamat IP,
        dan pelacakan publik hanya menampilkan status.
    </p>
</div>
@endsection
