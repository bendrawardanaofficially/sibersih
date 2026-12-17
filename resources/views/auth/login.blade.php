@extends('layout')
@section('title', 'Masuk')

@push('scripts')
    <script src="{{ asset('assets/formulir.js') }}" defer></script>
@endpush

@section('content')
@php
    $dariPermohonan = str_contains((string) session('url.intended', ''), '/permohonan');
@endphp
<div class="auth-shell">
    @include('auth.showcase', [
        'judul' => 'Setiap perubahan status',
        'aksen' => 'dicatat.',
        'deskripsi' => 'Begini cara SiBersih mencatat berkas Anda. Tekan tombol di bawah untuk mengubah satu catatan diam-diam, dan lihat apa yang terjadi.',
    ])

    <section class="auth-panel" aria-labelledby="judul-masuk">
        <div class="auth-card">
            <p class="eyebrow">Akun warga &amp; petugas</p>
            <h1 id="judul-masuk">Masuk ke SiBersih</h1>
            <p class="auth-card__sub">Selamat datang kembali. Masuk untuk mengajukan dan memantau permohonan Anda.</p>

            @include('auth.pesan')

            @if($dariPermohonan)
                <div class="info-box" role="note">
                    <strong>Perlu akun untuk mengajukan permohonan</strong>
                    <p>Setelah masuk atau daftar, Anda langsung diarahkan ke formulir permohonan.</p>
                </div>
            @endif

            <form method="post" action="{{ url('/masuk') }}" class="auth-form">
                @csrf
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.id" autocomplete="username" required autofocus>

                <label for="password">Kata sandi</label>
                <div class="pw-field">
                    <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Kata sandi Anda" required>
                    <button type="button" class="pw-toggle" data-pw-toggle="password" aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" hidden>
                        <svg class="pw-toggle__icon pw-toggle__show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="pw-toggle__icon pw-toggle__hide" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.6 5.6A9.7 9.7 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.5 16.5 0 0 1-2.6 3.4M6.6 6.6C3.9 8.3 2.5 12 2.5 12s3.5 6.5 9.5 6.5a9.3 9.3 0 0 0 4.4-1.1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2M3 3l18 18"/></svg>
                    </button>
                </div>

                <button class="btn auth-submit" type="submit">Masuk</button>
            </form>

            <p class="auth-card__alt">Belum punya akun? <a href="{{ route('daftar') }}">Daftar akun warga</a></p>

            <div class="auth-quick" aria-label="Akses tanpa akun">
                <a href="{{ route('lacak') }}">Lacak status tanpa masuk</a>
                <a href="{{ route('pengaduan.create') }}">Lapor anonim tanpa akun</a>
            </div>
            <small class="auth-card__fine">Demi keamanan, percobaan masuk dibatasi 6 kali per menit.</small>
        </div>
    </section>
</div>
@endsection
