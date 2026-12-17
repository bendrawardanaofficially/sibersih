@extends('layout')
@section('title', 'Daftar')

@push('scripts')
    <script src="{{ asset('assets/formulir.js') }}" defer></script>
@endpush

@section('content')
@php
    $dariPermohonan = str_contains((string) session('url.intended', ''), '/permohonan');
@endphp
<div class="auth-shell">
    @include('auth.showcase', [
        'judul' => 'NIK Anda disimpan',
        'aksen' => 'terenkripsi.',
        'deskripsi' => 'Satu NIK hanya untuk satu akun. Setelah mendaftar, setiap langkah berkas Anda tercatat seperti contoh di bawah.',
    ])

    <section class="auth-panel" aria-labelledby="judul-daftar">
        <div class="auth-card auth-card--wide">
            <p class="eyebrow">Pendaftaran akun warga</p>
            <h1 id="judul-daftar">Daftar akun warga</h1>

            @include('auth.pesan')

            @if($dariPermohonan)
                <div class="info-box" role="note">
                    <strong>Lanjut ke formulir setelah daftar</strong>
                    <p>Setelah selesai mendaftar, Anda langsung masuk ke formulir pengajuan permohonan.</p>
                </div>
            @endif

            <form method="post" action="{{ url('/daftar') }}" class="auth-form auth-form--grid">
                @csrf
                <div>
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
                <div class="auth-form__full">
                    <label for="nik">NIK (16 digit)</label>
                    <input id="nik" name="nik" inputmode="numeric" maxlength="16" pattern="\d{16}" autocomplete="off" aria-describedby="nik-info" required>
                    <small id="nik-info">🔒 NIK disimpan terenkripsi dan hanya dipakai memastikan satu orang satu akun.</small>
                </div>
                <div>
                    <label for="password">Kata sandi</label>
                    <div class="pw-field">
                        <input id="password" type="password" name="password" autocomplete="new-password" aria-describedby="pw-info" required>
                        <button type="button" class="pw-toggle" data-pw-toggle="password" aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" hidden>
                            <svg class="pw-toggle__icon pw-toggle__show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="pw-toggle__icon pw-toggle__hide" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.6 5.6A9.7 9.7 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.5 16.5 0 0 1-2.6 3.4M6.6 6.6C3.9 8.3 2.5 12 2.5 12s3.5 6.5 9.5 6.5a9.3 9.3 0 0 0 4.4-1.1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="pc">Ulangi kata sandi</label>
                    <input id="pc" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <small id="pw-info" class="auth-form__full"><span class="pw-info__long">Min. 10 karakter: huruf besar, huruf kecil, angka, dan simbol.</span><span class="pw-info__short" aria-hidden="true">Min. 10 karakter: A–Z, a–z, angka, simbol.</span></small>

                <button class="btn auth-submit auth-form__full" type="submit">Buat akun</button>
            </form>

            <p class="auth-card__alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </section>
</div>
@endsection
