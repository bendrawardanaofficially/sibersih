<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') — SiBersih</title>
    <script src="{{ asset('assets/theme.js') }}"></script>
    <script src="{{ asset('assets/nav.js') }}"></script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/sibersih-mark.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/type.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sibersih.css') }}">
    @stack('styles')
    @viteReactRefresh
    @vite('resources/js/islands.jsx')
</head>
@php($halamanAuth = request()->routeIs('login', 'daftar'))
<body @class(['is-auth' => $halamanAuth])>
<a class="skip" href="#main">Lewati ke konten</a>
<header class="site-header">
    <nav class="wrap site-nav" aria-label="Navigasi utama">
        <a class="site-brand" href="{{ route('beranda') }}" aria-label="SiBersih, beranda">
            <img src="{{ asset('assets/sibersih-mark.svg') }}" width="36" height="36" alt="">
            <span>SiBersih</span>
        </a>
        <div class="nav-menu" id="menu-utama" data-nav-menu>
            <div class="nav-links">
                <a href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif>Beranda</a>
                @if(auth()->check() && auth()->user()->isStaf())
                    <a href="{{ route('permohonan.index') }}" @if(request()->routeIs('permohonan.*')) aria-current="page" @endif><span class="nav-label--long">Permohonan</span><span class="nav-label--short" aria-hidden="true">Berkas</span></a>
                @else
                    <a href="{{ route('permohonan.create') }}" @if(request()->routeIs('permohonan.*')) aria-current="page" @endif>Ajukan</a>
                @endif
                <a href="{{ request()->routeIs('beranda') ? '#pelacakan' : route('lacak') }}" @if(request()->routeIs('lacak', 'pengaduan.lacak')) aria-current="page" @endif>Lacak</a>
                <a href="{{ route('pengaduan.create') }}" @if(request()->routeIs('pengaduan.create')) aria-current="page" @endif>Pengaduan</a>
                <a href="{{ route('transparansi') }}" @if(request()->routeIs('transparansi')) aria-current="page" @endif>Transparansi</a>
            </div>
            <div class="nav-menu__account">
                <p class="nav-menu__heading">Akun</p>
                @auth
                    <div class="nav-menu__list">
                        @include('partials.akun-menu')
                    </div>
                @else
                    <div class="nav-menu__auth">
                        <a class="btn alt" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                        <a class="btn" href="{{ route('daftar') }}" @if(request()->routeIs('daftar')) aria-current="page" @endif>Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
        <div class="nav-account">
            <button type="button" class="theme-toggle" data-theme-toggle hidden
                    aria-label="Ubah ke mode gelap" aria-pressed="false" title="Ubah mode terang / gelap">
                <svg class="theme-toggle__icon theme-toggle__sun" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4.2"/>
                    <path d="M12 2.5v2.2M12 19.3v2.2M4.9 4.9l1.6 1.6M17.5 17.5l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.9 19.1l1.6-1.6M17.5 6.5l1.6-1.6"/>
                </svg>
                <svg class="theme-toggle__icon theme-toggle__moon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.2 14.8A8.3 8.3 0 0 1 9.2 3.8a8.5 8.5 0 1 0 11 11z"/>
                </svg>
            </button>
            <button type="button" class="nav-toggle" data-nav-toggle hidden
                    aria-controls="menu-utama" aria-expanded="false">
                <span class="nav-toggle__bars" aria-hidden="true"></span>
                <span class="nav-toggle__text">Menu</span>
            </button>
            @auth
                <details class="account-menu">
                    <summary>Akun saya</summary>
                    <div class="account-panel">
                        @include('partials.akun-menu')
                    </div>
                </details>
            @else
                <a class="login-link" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                <a class="btn register-link" href="{{ route('daftar') }}" @if(request()->routeIs('daftar')) aria-current="page" @endif>Daftar</a>
            @endauth
        </div>
    </nav>
</header>

<main id="main" tabindex="-1" class="{{ request()->routeIs('beranda') ? 'home-main' : ($halamanAuth ? 'auth-main' : 'container') }}">
    @if($halamanAuth)
        {{-- Halaman masuk/daftar menampilkan pesan di dalam kartunya sendiri agar muat satu layar --}}
    @elseif(session('ok'))
        <div class="alert ok" role="status">{{ session('ok') }}</div>
    @endif
    @if($errors->any() && ! $halamanAuth)
        <div class="alert err" role="alert">
            <ul>
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

@unless($halamanAuth)
<footer class="site-footer">
    <div class="wrap footer-inner">
        <a class="site-brand" href="{{ route('beranda') }}" aria-label="SiBersih, beranda">
            <img src="{{ asset('assets/sibersih-mark.svg') }}" width="32" height="32" alt="">
            <span>SiBersih</span>
        </a>
        <p>SiBersih — layanan publik yang jelas, aman, dan bebas korupsi. Data pribadi dienkripsi dan setiap perubahan tercatat dalam jejak audit berantai hash.</p>
        <a class="footer-sdg" href="{{ route('transparansi') }}">
            <span class="footer-sdg__tile" aria-hidden="true">16</span>
            <span>Mendukung <strong>SDG 16</strong><br>Perdamaian, Keadilan &amp; Kelembagaan yang Tangguh</span>
        </a>
    </div>
</footer>
@endunless
@stack('scripts')
</body>
</html>
