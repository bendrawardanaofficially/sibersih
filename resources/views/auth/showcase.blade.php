@php
    $demoBlok = [
        'Permohonan PRM-DEMO0001 diajukan warga',
        'Berkas diverifikasi oleh petugas loket',
        'Status diubah menjadi: Diproses',
    ];
@endphp
<aside class="auth-showcase" aria-labelledby="judul-showcase">
    <div class="auth-showcase__glow" aria-hidden="true"></div>
    <div class="auth-showcase__inner">
        <p class="auth-showcase__kicker">Buku register · contoh</p>
        <h2 id="judul-showcase" class="auth-showcase__title">{{ $judul }} <em>{{ $aksen }}</em></h2>
        <p class="auth-showcase__lead">{{ $deskripsi }}</p>

        <div class="auth-showcase__demo"
             data-react="HashChainDemo"
             data-props="{{ json_encode(['entries' => $demoBlok, 'tamperIndex' => 1, 'tamperText' => 'Berkas diverifikasi (diubah diam-diam)', 'compact' => true]) }}">
            <ol class="auth-fallback-chain">
                @foreach($demoBlok as $i => $isi)
                    <li><span>Blok #{{ $i + 1 }}</span>{{ $isi }}</li>
                @endforeach
            </ol>
        </div>

        <ul class="auth-showcase__points">
            <li>Jejak audit berantai hash SHA-256</li>
            <li>NIK terenkripsi, satu orang satu akun</li>
            <li>Lacak &amp; lapor tanpa akun</li>
        </ul>
    </div>
</aside>
