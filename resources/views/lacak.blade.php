@extends('layout')
@section('title', 'Lacak Permohonan')
@section('content')
@php
    $nilaiKode = old('kode', $kode ?? request()->query('kode', ''));
    $sedangDicari = $dicari ?? ($nilaiKode !== '');
@endphp

<div class="track-shell">
    <div class="track-switch" role="navigation" aria-label="Pilih jenis pelacakan">
        <a class="track-switch__item is-active" href="{{ route('lacak') }}" aria-current="page">Permohonan (Kode PRM)</a>
        <a class="track-switch__item" href="{{ route('pengaduan.lacak') }}">Pengaduan Anonim (Kode ADU)</a>
    </div>

    <div class="card">
        <p class="eyebrow">Pelacakan permohonan · Kode PRM</p>

        @if(!$sedangDicari)
            <h1>Lacak status permohonan</h1>
            <p class="muted">Masukkan kode berawalan <code>PRM-</code> dari bukti pengajuan untuk melihat status dan riwayat proses tanpa perlu masuk akun.</p>
            <form method="get" action="{{ route('lacak') }}">
                <label for="kode-permohonan">Kode permohonan</label>
                <div class="inline">
                    <input id="kode-permohonan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: PRM-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Lacak permohonan</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>PRM-</code> diikuti 8 huruf atau angka, misalnya <code>PRM-AB12CD34</code>.</small>
            </form>
        @elseif(!empty($galat))
            <h1>Periksa format kode permohonan</h1>
            <div class="alert err" role="alert">{{ $galat }}</div>

            @if(!empty($salahJenis))
                <p>
                    <a class="btn" href="{{ route('pengaduan.lacak', ['kode' => $nilaiKode]) }}">Lacak {{ $nilaiKode }} sebagai pengaduan anonim →</a>
                </p>
            @endif

            <form method="get" action="{{ route('lacak') }}">
                <label for="kode-permohonan">Kode permohonan</label>
                <div class="inline">
                    <input id="kode-permohonan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: PRM-AB12CD34"
                           aria-describedby="petunjuk-kode" aria-invalid="true" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Coba lacak lagi</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>PRM-</code> diikuti 8 huruf atau angka, misalnya <code>PRM-AB12CD34</code>.</small>
            </form>
        @elseif(!$p)
            <h1>Kode permohonan tidak ditemukan</h1>
            <div class="alert err" role="alert">Kode <strong>{{ $nilaiKode }}</strong> belum terdaftar. Periksa kembali huruf dan angkanya lalu coba lagi.</div>
            <form method="get" action="{{ route('lacak') }}">
                <label for="kode-permohonan">Kode permohonan</label>
                <div class="inline">
                    <input id="kode-permohonan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: PRM-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Lacak ulang</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>PRM-</code> diikuti 8 huruf atau angka, misalnya <code>PRM-AB12CD34</code>.</small>
            </form>
        @else
            <div class="result-head">
                <div>
                    <h1>{{ $p->kode_lacak }}</h1>
                    <p>{{ $p->layanan->nama }} · diajukan {{ $p->created_at->translatedFormat('d M Y') }} · target selesai {{ $p->tenggat->translatedFormat('d M Y') }} @if($p->terlambat())<span class="late">(melewati target)</span>@endif</p>
                </div>
                <span class="badge b-{{ $p->status }}">{{ \App\Models\Permohonan::nama($p->status) }}</span>
            </div>
            @include('partials.linimasa')

            <hr class="divider">
            <form method="get" action="{{ route('lacak') }}">
                <label for="kode-permohonan">Lacak kode permohonan lain</label>
                <div class="inline">
                    <input id="kode-permohonan" name="kode" value=""
                           placeholder="Contoh: PRM-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn alt" type="submit">Lacak permohonan</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>PRM-</code> diikuti 8 huruf atau angka, misalnya <code>PRM-AB12CD34</code>.</small>
            </form>
        @endif

        <div class="card-foot-links">
            <a href="{{ route('permohonan.create') }}">Ajukan permohonan baru</a>
            <a href="{{ route('pengaduan.lacak') }}">Punya kode ADU? Lacak pengaduan</a>
            <a href="{{ route('beranda') }}">Kembali ke beranda</a>
        </div>
    </div>
</div>
@endsection