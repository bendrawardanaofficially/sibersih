@extends('layout')
@section('title', 'Lacak Pengaduan Anonim')
@section('content')
@php
    $nilaiKode = old('kode', $kode ?? request()->query('kode', ''));
    $sedangDicari = $dicari ?? ($nilaiKode !== '');
    $tahapAdu = ['diterima', 'ditelaah', 'ditindaklanjuti', 'selesai'];
@endphp

<div class="track-shell">
    <div class="track-switch" role="navigation" aria-label="Pilih jenis pelacakan">
        <a class="track-switch__item" href="{{ route('lacak') }}">Permohonan (Kode PRM)</a>
        <a class="track-switch__item is-active" href="{{ route('pengaduan.lacak') }}" aria-current="page">Pengaduan Anonim (Kode ADU)</a>
    </div>

    <div class="card">
        <p class="eyebrow">Pelacakan pengaduan anonim · Kode ADU</p>

        @if(!$sedangDicari)
            <h1>Lacak status pengaduan anonim</h1>
            <p class="muted">Masukkan kode berawalan <code>ADU-</code> yang Anda simpan setelah mengirim laporan. Identitas pelapor tidak pernah dicatat.</p>
            <form method="get" action="{{ route('pengaduan.lacak') }}">
                <label for="kode-pengaduan">Kode pengaduan</label>
                <div class="inline">
                    <input id="kode-pengaduan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: ADU-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Lacak pengaduan</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>ADU-</code> diikuti 8 huruf atau angka, misalnya <code>ADU-AB12CD34</code>.</small>
            </form>
        @elseif(!empty($galat))
            <h1>Periksa format kode pengaduan</h1>
            <div class="alert err" role="alert">{{ $galat }}</div>

            @if(!empty($salahJenis))
                <p>
                    <a class="btn" href="{{ route('lacak', ['kode' => $nilaiKode]) }}">Lacak {{ $nilaiKode }} sebagai permohonan layanan →</a>
                </p>
            @endif

            <form method="get" action="{{ route('pengaduan.lacak') }}">
                <label for="kode-pengaduan">Kode pengaduan</label>
                <div class="inline">
                    <input id="kode-pengaduan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: ADU-AB12CD34"
                           aria-describedby="petunjuk-kode" aria-invalid="true" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Coba lacak lagi</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>ADU-</code> diikuti 8 huruf atau angka, misalnya <code>ADU-AB12CD34</code>.</small>
            </form>
        @elseif(!$a)
            <h1>Kode pengaduan tidak ditemukan</h1>
            <div class="alert err" role="alert">Kode <strong>{{ $nilaiKode }}</strong> belum terdaftar. Periksa kembali huruf dan angkanya lalu coba lagi.</div>
            <form method="get" action="{{ route('pengaduan.lacak') }}">
                <label for="kode-pengaduan">Kode pengaduan</label>
                <div class="inline">
                    <input id="kode-pengaduan" name="kode" value="{{ $nilaiKode }}"
                           placeholder="Contoh: ADU-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn" type="submit">Lacak ulang</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>ADU-</code> diikuti 8 huruf atau angka, misalnya <code>ADU-AB12CD34</code>.</small>
            </form>
        @else
            @php $idx = array_search($a->status, $tahapAdu, true); @endphp
            <div class="result-head">
                <div>
                    <h1>{{ $a->kode_lacak }}</h1>
                    <p>{{ $a->kategori }} · dilaporkan {{ $a->created_at->translatedFormat('d M Y') }}</p>
                </div>
                <span class="badge b-{{ $a->status }}">{{ ucfirst($a->status) }}</span>
            </div>

            <ol class="steps" aria-label="Tahapan pengaduan">
                @foreach($tahapAdu as $k => $tahap)
                    <li class="{{ $idx !== false && $k <= $idx ? 'on' : '' }}">{{ ucfirst($tahap) }}</li>
                @endforeach
            </ol>

            <h2>Tanggapan inspektorat</h2>
            <p>{{ $a->tanggapan ?: 'Laporan sudah tercatat dan menunggu penelaahan petugas.' }}</p>

            <hr class="divider">
            <form method="get" action="{{ route('pengaduan.lacak') }}">
                <label for="kode-pengaduan">Lacak kode pengaduan lain</label>
                <div class="inline">
                    <input id="kode-pengaduan" name="kode" value=""
                           placeholder="Contoh: ADU-AB12CD34"
                           aria-describedby="petunjuk-kode" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
                    <button class="btn alt" type="submit">Lacak pengaduan</button>
                </div>
                <small id="petunjuk-kode" class="muted">Format kode: <code>ADU-</code> diikuti 8 huruf atau angka, misalnya <code>ADU-AB12CD34</code>.</small>
            </form>
        @endif

        <div class="card-foot-links">
            <a href="{{ route('pengaduan.create') }}">Kirim pengaduan anonim baru</a>
            <a href="{{ route('lacak') }}">Punya kode PRM? Lacak permohonan</a>
            <a href="{{ route('beranda') }}">Kembali ke beranda</a>
        </div>
    </div>
</div>
@endsection
