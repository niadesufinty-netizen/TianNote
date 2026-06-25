<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TianNote')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
    :root {
        --bg-body:      #F1F6F9;
        --bg-card:      #FFFFFF;
        --text-main:    #2E3A46;
        --warna-aksen:  #4F6FE0;
        --accent-blue:  #D6E0FA;
        --input-bg:     #EEF2FB;
        --shadow:       rgba(0,0,0,0.06);
        --nav-inactive: #9AA7B8;
        --nav-active:   #2B3A8F;
    }
    [data-theme="dark"] {
        --bg-body:      #0E1320;
        --bg-card:      #181F33;
        --text-main:    #E6EAF5;
        --warna-aksen:  #7C93F4;
        --accent-blue:  #283156;
        --input-bg:     #20283F;
        --shadow:       rgba(0,0,0,0.4);
        --nav-inactive: #6B7894;
        --nav-active:   #AAB8FB;
    }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins','Segoe UI',sans-serif; }
    body {
        background-color: var(--bg-body);
        color: var(--text-main);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        transition: background 0.3s ease;
    }

    /* ===== GUEST TOP NAVBAR ===== */
    .guest-topnav {
        background: var(--bg-card);
        padding: 0 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px var(--shadow);
        position: sticky; top: 0; z-index: 1000;
        height: 62px;
        transition: transform 0.3s ease-in-out, background 0.3s ease;
    }
    .guest-topnav-left { display: flex; align-items: center; gap: 10px; }
    .guest-topnav-links {
        display: flex; align-items: center; gap: 4px;
    }
    .guest-topnav-links a {
        padding: 7px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px; font-weight: 600;
        color: var(--text-main);
        transition: 0.2s;
    }
    .guest-topnav-links a:hover { background: var(--accent-blue); color: var(--warna-aksen); }
    .guest-topnav-links a.active { color: var(--warna-aksen); background: var(--accent-blue); }
    .guest-topnav-right { display: flex; align-items: center; gap: 8px; }
    .btn-nav-masuk {
        background: none;
        border: 1.5px solid var(--warna-aksen);
        color: var(--warna-aksen);
        padding: 7px 18px; border-radius: 20px;
        text-decoration: none; font-weight: 700; font-size: 12px;
        transition: 0.2s;
    }
    .btn-nav-masuk:hover { background: var(--warna-aksen); color: #fff; }
    .btn-nav-daftar {
        background: var(--warna-aksen); color: #fff;
        padding: 7px 18px; border-radius: 20px;
        text-decoration: none; font-weight: 700; font-size: 12px;
        transition: 0.2s;
    }
    .btn-nav-daftar:hover { opacity: 0.88; }
    .btn-theme-toggle {
        background: none; border: none; cursor: pointer;
        width: 34px; height: 34px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: var(--nav-inactive); transition: 0.2s;
    }
    .btn-theme-toggle:hover { background: var(--accent-blue); color: var(--warna-aksen); }
    .btn-theme-toggle svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }
    @media(max-width: 640px) {
        .guest-topnav-links { display: none; }
    }

    /* ===== AUTH HEADER (hamburger) ===== */
    .auth-header {
        background: var(--bg-card);
        padding: 10px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 12px var(--shadow);
        position: sticky; top: 0; z-index: 1000;
        gap: 10px;
        transition: transform 0.3s ease-in-out, background 0.3s ease;
    }
    .auth-header.header-hidden { transform: translateY(-100%); }
    .header-left  { display:flex; align-items:center; gap:10px; }
    .header-right { display:flex; align-items:center; gap:10px; }
    .hamburger-btn { background:none; border:none; cursor:pointer; color:var(--text-main); display:flex; align-items:center; }
    .logo-wrapper { display:flex; align-items:center; gap:8px; text-decoration:none; }
    .logo-icon { width:28px; height:28px; stroke:var(--warna-aksen); fill:none; flex-shrink:0; }
    .logo-text { font-size:1.15rem; font-weight:800; letter-spacing:-0.5px; color:var(--text-main); }
    .logo-text span { color:var(--warna-aksen); }
    .nav-profile-img { width:32px; height:32px; border-radius:50%; object-fit:cover; border:2px solid var(--warna-aksen); }
    .nav-user-name { font-size:11px; font-weight:600; color:var(--text-main); }
    @media(max-width:600px){ .nav-user-name { display:none; } }

    /* ===== SIDEBAR OVERLAY ===== */
    .sidebar-overlay {
        display:none; position:fixed; top:0; left:0;
        width:100%; height:100%;
        background:rgba(0,0,0,0.5); backdrop-filter:blur(4px);
        z-index:9998;
    }
    .sidebar-overlay.show { display:block; }

    /* ===== SIDEBAR ===== */
    .sidebar {
        position:fixed; left:-280px; top:0;
        width:280px; height:100vh;
        background:var(--bg-card);
        box-shadow:10px 0 30px var(--shadow);
        transition:left 0.4s cubic-bezier(0.4,0,0.2,1);
        z-index:9999;
        display:flex; flex-direction:column;
        overflow-y:auto;
    }
    .sidebar.show { left:0; }
    .sidebar-profile {
        display:flex; align-items:center; gap:12px;
        padding:22px 20px 18px;
        text-decoration:none;
        border-bottom:1px solid var(--accent-blue);
        transition:0.2s;
    }
    .sidebar-profile:hover { background:var(--accent-blue); }
    .sidebar-profile-img {
        width:48px; height:48px; border-radius:50%;
        object-fit:cover; flex-shrink:0;
        border:2px solid var(--warna-aksen);
    }
    .sidebar-profile-info { min-width:0; }
    .sidebar-profile-name {
        font-size:14px; font-weight:800; color:var(--text-main);
        white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .sidebar-profile-email {
        font-size:11.5px; font-weight:500; color:var(--nav-inactive);
        white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        margin-top:2px;
    }
    .sidebar a, .sidebar button {
        display:flex; align-items:center; gap:12px;
        width:100%; padding:13px 22px;
        text-decoration:none; color:var(--text-main);
        font-size:14px; font-weight:600;
        background:none; border:none; cursor:pointer;
        transition:0.2s; text-align:left;
    }
    .sidebar a svg, .sidebar button svg {
        width:18px; height:18px; stroke:var(--nav-inactive);
        fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex-shrink:0;
    }
    .sidebar a:hover, .sidebar button:hover { background:var(--accent-blue); padding-left:28px; color:var(--nav-active); }
    .sidebar a:hover svg, .sidebar button:hover svg { stroke:var(--warna-aksen); }
    .sidebar-divider { height:1px; background:var(--accent-blue); margin:4px 18px; }
    .sidebar-footer { margin-top:auto; padding:12px 0 24px; border-top:1px solid var(--accent-blue); }
    .sidebar a.danger { color:#ef4444; }
    .sidebar a.danger svg { stroke:#ef4444; }
    .sidebar a.aksen { color:var(--warna-aksen); font-weight:700; }
    .sidebar a.aksen svg { stroke:var(--warna-aksen); }

    /* ===== BOTTOM NAV (auth only) ===== */
    .mobile-nav {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        max-width: 400px;
        height: 65px;
        background-color: var(--bg-card);
        display: flex;
        justify-content: space-around;
        align-items: center;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        z-index: 1001;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .nav-item {
        display:flex; flex-direction:column; align-items:center;
        text-decoration:none; color:var(--nav-inactive);
        font-size:10px; font-weight:600; transition:0.3s; cursor:pointer;
        background:none; border:none;
    }
    .nav-item svg { width:22px; height:22px; margin-bottom:4px; fill:none; stroke:var(--nav-inactive); stroke-width:2; stroke-linecap:round; stroke-linejoin:round; transition:0.3s; }
    .nav-item.active { color:var(--nav-active); }
    .nav-item.active svg { stroke:var(--warna-aksen); stroke-width:2.5; }
    .fab-add {
        width:56px; height:56px; border-radius:50%;
        background:var(--warna-aksen); border:4px solid var(--bg-body);
        display:flex; align-items:center; justify-content:center;
        text-decoration:none;
        box-shadow:0 6px 16px rgba(79,111,224,0.4);
        margin-top:-40px; transition:0.3s; cursor:pointer;
    }
    .fab-add:hover { transform:scale(1.08); }
    .fab-add svg { width:26px; height:26px; stroke:#fff; fill:none; stroke-width:2.5; stroke-linecap:round; }

    /* ===== FOOTER (guest only) ===== */
    .guest-footer {
        background: var(--bg-card);
        border-top: 1px solid var(--accent-blue);
        padding: 36px 5% 24px;
        margin-top: auto;
    }
    .guest-footer-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.6fr 1fr 1fr;
        gap: 32px;
    }
    @media(max-width: 640px) {
        .guest-footer-inner { grid-template-columns: 1fr; gap: 24px; }
    }
    .footer-brand p {
        font-size: 0.8rem; line-height: 1.7;
        color: var(--nav-inactive); margin-top: 10px; max-width: 280px;
    }
    .footer-col h4 {
        font-size: 11px; font-weight: 800; letter-spacing: 0.08em;
        text-transform: uppercase; color: var(--warna-aksen);
        margin-bottom: 12px;
    }
    .footer-col a {
        display: block; text-decoration: none;
        font-size: 0.82rem; color: var(--nav-inactive);
        margin-bottom: 8px; transition: 0.2s;
    }
    .footer-col a:hover { color: var(--warna-aksen); padding-left: 4px; }
    .footer-bottom {
        max-width: 1200px; margin: 24px auto 0;
        padding-top: 18px; border-top: 1px solid var(--accent-blue);
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 10px;
    }
    .footer-bottom p { font-size: 0.75rem; color: var(--nav-inactive); }

    /* ===== SPLASH ===== */
    #splash-screen {
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:var(--bg-body);
        display:flex; justify-content:center; align-items:center;
        z-index:99999; transition:opacity 0.5s ease, visibility 0.5s;
        animation: splashAutoHide 0.01s ease 3s forwards;
    }
    .splash-content { text-align:center; }
    .splash-logo { width:90px; animation:pulse 2s infinite ease-in-out; stroke:var(--warna-aksen); fill:none; }
    .splash-text { color:var(--warna-aksen); margin-top:14px; letter-spacing:2px; font-weight:800; font-size:1.7rem; }
    .splash-loader { width:28px; height:28px; margin:14px auto 0; border:4px solid var(--accent-blue); border-top-color:var(--warna-aksen); border-radius:50%; animation:spin 1s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }
    @keyframes pulse { 0%,100%{transform:scale(0.95)} 50%{transform:scale(1.05)} }
    @keyframes splashAutoHide { to { opacity:0; visibility:hidden; pointer-events:none; } }
    .hidden { opacity:0; visibility:hidden; }

    /* ===== MAIN ===== */
    main { flex:1; width:100%; max-width:1200px; margin:0 auto; padding:24px 20px; }
    @media (max-width: 767px) {
        main { padding: 8px 6px 24px; }
    }
    @auth
    main { padding-bottom: 100px; }
    @endauth
    </style>

    @stack('styles')
</head>
<body>

{{-- SPLASH --}}
<div id="splash-screen">
    <div class="splash-content">
        <svg class="splash-logo" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        <div class="splash-text">TianNote</div>
        <div class="splash-loader"></div>
    </div>
</div>

@guest
<nav class="guest-topnav" id="guestTopNav">
    <div class="guest-topnav-left">
        <a href="{{ url('/') }}" class="logo-wrapper">
            <svg class="logo-icon" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <div class="logo-text">Tian<span>Note</span></div>
        </a>
        <div class="guest-topnav-links">
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('info') }}" class="{{ request()->is('info') ? 'active' : '' }}">Tentang Kami</a>
            <a href="{{ route('info') }}#kontak">Kontak</a>
        </div>
    </div>
    <div class="guest-topnav-right">
        <button class="btn-theme-toggle" onclick="toggleTheme()" title="Ganti Mode">
            <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <a href="{{ url('/login') }}" class="btn-nav-masuk">Masuk</a>
        <a href="{{ url('/daftar') }}" class="btn-nav-daftar">Daftar</a>
    </div>
</nav>
@endguest

@auth
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<nav class="sidebar" id="sidebar">
    <a href="{{ url('/profil') }}" class="sidebar-profile">
        <img src="{{ Auth::user()->foto_profil ? asset('storage/'.Auth::user()->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=4F6FE0&color=fff' }}"
             class="sidebar-profile-img" alt="{{ Auth::user()->name }}">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
        </div>
    </a>
    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Beranda
    </a>
    <a href="{{ url('/catatan/baru') }}">
        <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        Catatan Baru
    </a>
    <a href="{{ url('/riwayat') }}" class="{{ request()->is('riwayat') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Riwayat Catatan
    </a>
    <a href="{{ url('/profil') }}" class="{{ request()->is('profil') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Profil
    </a>
    <div class="sidebar-divider"></div>
    <button onclick="toggleTheme()">
        <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        Ganti Mode
    </button>
    <div class="sidebar-divider"></div>
    <a href="{{ route('info') }}">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Tentang Kami
    </a>
    <a href="{{ route('info') }}#kontak">
        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        Kontak
    </a>
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="danger" style="color:#ef4444;">
                <svg viewBox="0 0 24 24" style="stroke:#ef4444"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </button>
        </form>
    </div>
</nav>

<header class="auth-header" id="mainHeader">
    <div class="header-left">
        <button class="hamburger-btn" onclick="toggleSidebar()">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <a href="{{ url('/') }}" class="logo-wrapper">
            <svg class="logo-icon" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <div class="logo-text">Tian<span>Note</span></div>
        </a>
    </div>
    <div class="header-right">
        <button class="btn-theme-toggle" onclick="toggleTheme()" title="Ganti Mode">
            <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <a href="{{ url('/profil') }}" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
            <span class="nav-user-name">{{ Auth::user()->name }}</span>
            <img src="{{ Auth::user()->foto_profil ? asset('storage/'.Auth::user()->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=4F6FE0&color=fff' }}"
                 class="nav-profile-img">
        </a>
    </div>
</header>
@endauth

<main>
    @yield('content')
</main>

@auth
<nav class="mobile-nav">
    <a href="{{ url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Beranda</span>
    </a>
    <a href="{{ url('/riwayat') }}" class="nav-item {{ request()->is('riwayat') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span>Riwayat</span>
    </a>
    <a href="{{ url('/catatan/baru') }}" class="fab-add">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    </a>
    <a href="{{ url('/profil') }}" class="nav-item {{ request()->is('profil') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span>Profil</span>
    </a>
    <button class="nav-item" onclick="toggleTheme()">
        <svg viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <span>Mode</span>
    </button>
</nav>
@endauth

@guest
<footer class="guest-footer">
    <div class="guest-footer-inner">
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="logo-wrapper" style="display:inline-flex;">
                <svg class="logo-icon" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                <div class="logo-text">Tian<span>Note</span></div>
            </a>
            <p>Aplikasi catatan pribadi yang sederhana, rapi, dan selalu siap menemanimu setiap hari.</p>
        </div>
        <div class="footer-col">
            <h4>Navigasi</h4>
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ route('info') }}">Tentang Kami</a>
            <a href="{{ route('info') }}#syarat">Syarat & Privasi</a>
            <a href="{{ route('info') }}#kontak">Kontak</a>
        </div>
        <div class="footer-col">
            <h4>Akun</h4>
            <a href="{{ url('/login') }}">Masuk</a>
            <a href="{{ url('/daftar') }}">Daftar Gratis</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} TianNote. Dibuat oleh Siskasn</p>
        <p>Versi 1.0</p>
    </div>
</footer>
@endguest

<script>
    /* SPLASH */
    (function () {
        function hideSplash() {
            var splash = document.getElementById('splash-screen');
            if (!splash) return;
            splash.classList.add('hidden');
            setTimeout(function () { splash.style.display = 'none'; }, 600);
        }
        try {
            if (!localStorage.getItem('splashShown')) {
                setTimeout(function () {
                    hideSplash();
                    localStorage.setItem('splashShown', 'true');
                }, 600);
            } else {
                hideSplash();
            }
        } catch (e) { hideSplash(); }
        setTimeout(hideSplash, 2500);
    })();

    /* SIDEBAR */
    function toggleSidebar() {
        document.getElementById('sidebar')?.classList.toggle('show');
        document.getElementById('sidebarOverlay')?.classList.toggle('show');
        document.body.style.overflow = document.getElementById('sidebar')?.classList.contains('show') ? 'hidden' : '';
    }
    function closeSidebar() {
        document.getElementById('sidebar')?.classList.remove('show');
        document.getElementById('sidebarOverlay')?.classList.remove('show');
        document.body.style.overflow = '';
    }

    /* DARK MODE */
    function toggleTheme() {
        const isDark = document.documentElement.hasAttribute('data-theme');
        isDark ? document.documentElement.removeAttribute('data-theme') : document.documentElement.setAttribute('data-theme','dark');
        localStorage.setItem('tiannote_theme', isDark ? 'light' : 'dark');
    }
    if (localStorage.getItem('tiannote_theme') === 'dark') {
        document.documentElement.setAttribute('data-theme','dark');
    }

    /* HIDE AUTH HEADER ON SCROLL */
    @auth
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const st = window.pageYOffset;
        const h = document.getElementById('mainHeader');
        if (!h) return;
        st > lastScroll && st > 80 ? h.classList.add('header-hidden') : h.classList.remove('header-hidden');
        lastScroll = st <= 0 ? 0 : st;
    });
    @endauth
</script>

@stack('scripts')
</body>
</html>