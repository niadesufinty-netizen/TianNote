@extends('layouts.app')

@section('title', 'Beranda - TianNote')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .home-wrap {
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
        --hb-bg:        #1E2A3A;
        --hb-bg-soft:   #2B3A4E;
        --hb-blue:      #3B82F6;
        --hb-blue-soft: #60A5FA;
        --hb-gray:      #94A3B8;
        --hb-gray-soft: #CBD5E1;
        --hb-border:    rgba(69, 112, 172, 0.18);
    }

    .home-alert {
        background: rgba(59,130,246,0.12);
        border: 1px solid rgba(59,130,246,0.3);
        color: var(--hb-blue-soft);
        padding: 12px 18px;
        border-radius: 14px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    }
    .home-alert.error {
        background: rgba(239,68,68,0.12);
        border-color: rgba(239,68,68,0.35);
        color: #F87171;
    }

    .home-hero {
        position: relative;
        border-radius: 28px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--hb-bg) 0%, #243447 55%, var(--hb-bg-soft) 100%);
        padding: 56px 44px;
        margin-bottom: 28px;
        color: #fff;
    }
    .home-hero::before {
        content: '';
        position: absolute; top: -120px; right: -80px;
        width: 360px; height: 360px; border-radius: 50%;
        background: radial-gradient(circle, rgba(59,130,246,0.25) 0%, transparent 70%);
    }
    .home-hero::after {
        content: '';
        position: absolute; bottom: -140px; left: -100px;
        width: 320px; height: 320px; border-radius: 50%;
        background: radial-gradient(circle, rgba(148,163,184,0.15) 0%, transparent 70%);
    }
    .home-hero-inner { position: relative; z-index: 2; max-width: 560px; }

    .home-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(59,130,246,0.15);
        border: 1px solid rgba(59,130,246,0.32);
        border-radius: 999px;
        padding: 6px 16px;
        font-size: 12px; font-weight: 600;
        color: var(--hb-blue-soft);
        margin-bottom: 18px;
        letter-spacing: 0.03em;
    }
    .eyebrow-dot { width: 6px; height: 6px; background: var(--hb-blue); border-radius: 50%; }
    .chip-pulse { width: 8px; height: 8px; background: #34D399; border-radius: 50%; animation: hbpulse 2s infinite; }
    @keyframes hbpulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(0.85)} }

    .home-title {
        font-size: clamp(1.8rem, 3.6vw, 2.7rem);
        font-weight: 800; line-height: 1.18;
        letter-spacing: -0.02em;
        margin-bottom: 16px;
    }
    .home-title .accent { color: var(--hb-blue-soft); }

    .home-desc {
        font-size: 0.95rem; line-height: 1.7;
        color: var(--hb-gray-soft); opacity: 0.85;
        max-width: 440px; margin-bottom: 28px;
    }

    .home-actions { display: flex; gap: 12px; flex-wrap: wrap; }

    .btn-hb-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--hb-blue); color: #fff;
        padding: 13px 26px; border-radius: 12px;
        font-weight: 700; font-size: 0.92rem;
        text-decoration: none; transition: 0.2s;
    }
    .btn-hb-primary:hover { background: #2563EB; transform: translateY(-1px); }
    .btn-hb-primary svg { width: 16px; height: 16px; stroke: #fff; fill: none; stroke-width: 2.5; stroke-linecap: round; }

    .btn-hb-outline {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(148,163,184,0.08);
        border: 1px solid var(--hb-border);
        color: var(--hb-gray-soft);
        padding: 13px 26px; border-radius: 12px;
        font-weight: 600; font-size: 0.92rem;
        text-decoration: none; transition: 0.2s;
    }
    .btn-hb-outline:hover { background: rgba(148,163,184,0.16); }

    .home-stats {
        display: flex; gap: 28px; margin-top: 36px; padding-top: 24px;
        border-top: 1px solid var(--hb-border);
        flex-wrap: wrap;
    }
    .home-stat-num { font-size: 1.5rem; font-weight: 800; color: #fff; line-height: 1; }
    .home-stat-label { font-size: 0.76rem; color: var(--hb-gray); margin-top: 4px; }

    .quick-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
    .quick-label { font-size: 11px; font-weight: 700; color: var(--hb-blue-soft); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 10px; }
    .quick-pill {
        background: rgba(59,130,246,0.1);
        border: 1px solid rgba(59,130,246,0.22);
        border-radius: 8px; padding: 7px 14px;
        font-size: 0.8rem; color: var(--hb-blue-soft);
        text-decoration: none; transition: 0.2s;
    }
    .quick-pill:hover { background: rgba(59,130,246,0.2); }

    .stats-bar { display: flex; gap: 14px; margin-bottom: 28px; flex-wrap: wrap; }
    .stat-card {
        flex: 1; min-width: 130px;
        background: var(--bg-card);
        border-radius: 16px; padding: 16px 18px;
        box-shadow: 0 4px 14px var(--shadow);
        border-top: 3px solid var(--hb-blue);
        text-decoration: none; color: inherit;
        display: block; transition: 0.2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 22px var(--shadow); }
    .stat-card .stat-num { font-size: 1.6rem; font-weight: 800; color: var(--hb-blue); }
    .stat-card .stat-label { font-size: 11px; opacity: 0.6; margin-top: 2px; font-weight: 600; }
    .stat-card .stat-hint { font-size: 10px; color: var(--hb-blue); margin-top: 4px; opacity: 0.7; }

    .section-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .section-head h2 { font-size: 1.1rem; font-weight: 800; color: var(--text-main); }
    .section-head h2 span { color: var(--hb-blue); }
    .section-head a { font-size: 12px; color: var(--hb-blue); font-weight: 700; text-decoration: none; }
    .section-head a:hover { text-decoration: underline; }

    .notes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px,1fr)); gap: 14px; margin-bottom: 18px; }
    .note-card {
        position: relative;
        background: linear-gradient(135deg, #1E2A3A 0%, #243447 55%, #2B3A4E 100%);
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.22);
        display: block;
        text-decoration: none;
        color: #fff;
        transition: 0.25s;
        overflow: hidden;
    }
    .note-card::before {
        content: '';
        position: absolute; top: -50px; right: -50px;
        width: 140px; height: 140px; border-radius: 50%;
        background: radial-gradient(circle, rgba(59,130,246,0.22) 0%, transparent 70%);
        pointer-events: none;
    }
    .note-card:hover { transform: translateY(-3px); box-shadow: 0 10px 26px rgba(0,0,0,0.3); }
    .note-card-title { font-size:0.93rem; font-weight:700; margin-bottom:8px; color:#fff; position:relative; z-index:1; }
    .note-card-body  { font-size:0.78rem; color:#CBD5E1; opacity:0.85; overflow:hidden; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; line-height:1.5; position:relative; z-index:1; }
    .note-card-meta  { display:flex; justify-content:space-between; align-items:center; font-size:0.67rem; color:#94A3B8; border-top:1px solid rgba(148,163,184,0.18); padding-top:8px; margin-top:8px; position:relative; z-index:1; }
    .time-badge { background:rgba(59,130,246,0.2); color:#93C5FD; padding:2px 9px; border-radius:10px; font-weight:700; }

    .lihat-selengkapnya-wrap { text-align: center; margin-bottom: 30px; }

    .empty-state { text-align:center; padding:50px 20px; opacity:0.55; }
    .empty-state svg { width:54px; height:54px; stroke:var(--nav-inactive); fill:none; stroke-width:1.5; margin-bottom:10px; }
    .empty-state p { font-size:0.86rem; }

    .features-sec { padding: 36px 0 8px; }
    .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    @media(max-width:760px){ .features-grid { grid-template-columns: 1fr; } }
    .feature-card {
        background: var(--bg-card);
        border: 1px solid var(--accent-blue);
        border-radius: 16px; padding: 20px;
        box-shadow: 0 4px 14px var(--shadow);
    }
    .feature-ico {
        width: 44px; height: 44px;
        background: var(--accent-blue);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; margin-bottom: 12px;
    }
    .feature-name { font-size: 0.95rem; font-weight: 800; margin-bottom: 6px; color: var(--text-main); }
    .feature-desc { font-size: 0.8rem; opacity: 0.65; line-height: 1.6; color: var(--text-main); }

    .cta-box-home {
        text-align: center; padding: 30px;
        background: linear-gradient(135deg, var(--hb-bg), var(--hb-bg-soft));
        border-radius: 22px; color: #fff; margin-top: 28px;
    }
    .cta-box-home h3 { font-size: 1.3rem; font-weight: 800; margin-bottom: 8px; }
    .cta-box-home p { font-size: 0.88rem; color: var(--hb-gray-soft); opacity: 0.85; margin-bottom: 18px; }

    .home-about-sec {
        margin-top: 52px;
        padding-top: 42px;
        border-top: 1px solid var(--accent-blue);
    }
    .home-about-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .home-about-header h2 {
        font-size: 1.5rem; font-weight: 800;
        color: var(--text-main); margin-bottom: 8px;
    }
    .home-about-header h2 span { color: var(--hb-blue); }
    /* "Tian" sengaja TIDAK diberi warna sendiri di sini — biar dia
       ikut warna default h2 (var(--text-main)) yang udah otomatis
       berubah sesuai tema gelap/terang. Cuma "Note" yang dikunci biru. */
    .home-about-header p {
        font-size: 0.88rem; opacity: 0.6; max-width: 420px;
        margin: 0 auto; line-height: 1.6;
    }

    .about-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 32px;
    }
    @media(max-width:640px) { .about-info-grid { grid-template-columns: 1fr; } }
    .about-info-card {
        background: var(--bg-card);
        border-radius: 18px; padding: 22px 18px;
        box-shadow: 0 4px 14px var(--shadow);
        text-align: center;
        border-top: 3px solid var(--accent-blue);
        transition: 0.2s;
    }
    .about-info-card:hover { transform: translateY(-2px); box-shadow: 0 8px 22px var(--shadow); border-top-color: var(--warna-aksen); }
    .about-info-icon {
        width: 48px; height: 48px; margin: 0 auto 14px;
        background: var(--accent-blue);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: var(--warna-aksen);
    }
    .about-info-icon svg { width: 24px; height: 24px; stroke: currentColor; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .about-info-card h4 { font-size: 0.93rem; font-weight: 800; margin-bottom: 6px; color: var(--text-main); }
    .about-info-card p { font-size: 0.78rem; opacity: 0.6; line-height: 1.6; }

    .contact-strip {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 8px;
    }
    @media(max-width:560px){ .contact-strip { grid-template-columns: 1fr; } }
    .contact-strip-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 16px;
        background: var(--bg-card);
        border-radius: 14px;
        border: 1px solid var(--accent-blue);
        text-decoration: none; transition: 0.2s;
    }
    .contact-strip-item:hover { background: var(--accent-blue); border-color: var(--warna-aksen); }
    .contact-strip-icon {
        width: 38px; height: 38px; flex-shrink: 0;
        background: var(--accent-blue);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--warna-aksen);
    }
    .contact-strip-icon svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; }
    .contact-strip-label { font-size: 0.7rem; opacity: 0.5; font-weight: 600; }
    .contact-strip-value { font-size: 0.84rem; font-weight: 700; color: var(--text-main); }
</style>
@endpush

@section('content')
<div class="home-wrap">

    @if (session('success'))
        <div class="home-alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="home-alert error">{{ session('error') }}</div>
    @endif

    {{-- ===== HERO ===== --}}
    <div class="home-hero">
        <div class="home-hero-inner">

            @guest
                <div class="home-eyebrow">
                    <span class="eyebrow-dot"></span>
                    Aplikasi Catatan Digital
                </div>

                <h1 class="home-title">
                    Semua Catatanmu<br>
                    di Satu <span class="accent">Tempat</span>
                </h1>

                <p class="home-desc">
                    TianNote membantu kamu menyimpan ide, tugas, dan pemikiran dengan mudah. Rapi, cepat, dan selalu ada kapan pun kamu butuhkan.
                </p>

                <div class="home-actions">
                    <a href="{{ url('/login') }}" class="btn-hb-primary">
                        Mulai Sekarang
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                    <a href="#fitur" class="btn-hb-outline">Lihat Fitur</a>
                </div>

                <div class="home-stats">
                    <div><div class="home-stat-num">100%</div><div class="home-stat-label">Gratis digunakan</div></div>
                    <div><div class="home-stat-num">Cepat</div><div class="home-stat-label">Simpan tanpa ribet</div></div>
                    <div><div class="home-stat-num">Aman</div><div class="home-stat-label">Datamu terjaga</div></div>
                </div>
            @endguest

            @auth
                <div class="home-eyebrow">
                    <span class="chip-pulse"></span>
                    Selamat datang kembali!
                </div>

                <h1 class="home-title">
                    Halo, <span class="accent">{{ Auth::user()->name }}</span>!<br>
                    Apa yang ingin kamu catat hari ini?
                </h1>

                <p class="home-desc">
                    Lanjutkan dari mana kamu berhenti. Semua catatanmu tersimpan aman dan siap dilanjutkan.
                </p>

                <div class="home-actions">
                    <a href="{{ url('/riwayat') }}" class="btn-hb-primary">
                        Buka Catatanku
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                    <a href="{{ url('/catatan') }}" class="btn-hb-outline">+ Catatan Baru</a>
                </div>

                @if(isset($catatan) && $catatan->isNotEmpty())
                <div class="quick-pills" style="margin-top:32px; padding-top:22px; border-top:1px solid var(--hb-border); flex-direction:column; align-items:flex-start;">
                    <div class="quick-label">Catatan Terbaru</div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        @foreach($catatan->take(3) as $note)
                            <a href="{{ route('catatan.show', $note->id) }}" class="quick-pill">{{ $note->judul ?: 'Tanpa Judul' }}</a>
                        @endforeach
                        <a href="{{ url('/riwayat') }}" class="quick-pill">Lihat Semua</a>
                    </div>
                </div>
                @endif
            @endauth

        </div>
    </div>

    @auth
        {{-- ===== STATS ===== --}}
        <div class="stats-bar">
            <a href="{{ url('/riwayat') }}" class="stat-card">
                <div class="stat-num">{{ $totalCatatan ?? 0 }}</div>
                <div class="stat-label">Total Catatan</div>
                <div class="stat-hint">Lihat semua →</div>
            </a>
            <a href="{{ url('/riwayat') }}?bulan={{ now()->format('Y-m') }}" class="stat-card" style="border-top-color:#E11D48;">
                <div class="stat-num" style="color:#E11D48;">{{ $catatanBulanIni ?? 0 }}</div>
                <div class="stat-label">Bulan Ini</div>
                <div class="stat-hint" style="color:#E11D48;">{{ now()->translatedFormat('F Y') }} →</div>
            </a>
        </div>

        {{-- ===== CATATAN TERBARU ===== --}}
        <div class="section-head">
            <h2>Catatan <span>Terbaru</span></h2>
            <a href="{{ url('/riwayat') }}">Lihat Semua →</a>
        </div>

        @if(!isset($catatan) || $catatan->isEmpty())
            <div class="empty-state">
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                <p>Belum ada catatan. Tekan <strong>+</strong> untuk mulai menulis!</p>
            </div>
        @else
            <div class="notes-grid">
                @foreach($catatan->take(2) as $note)
                <a href="{{ route('catatan.show', $note->id) }}" class="note-card" data-tema="{{ $note->tema ?? 'basic' }}">
                    <div class="note-card-title">{{ $note->judul ?: '(Tanpa Judul)' }}</div>
                    <div class="note-card-body">{{ strip_tags($note->isi) ?: 'Tidak ada isi catatan...' }}</div>
                    <div class="note-card-meta">
                        <span>{{ $note->updated_at->translatedFormat('d M Y') }}</span>
                        <span class="time-badge">{{ $note->updated_at->format('H:i:s') }}</span>
                    </div>
                </a>
                @endforeach
            </div>

            @if(($totalCatatan ?? $catatan->count()) > 2)
                <div class="lihat-selengkapnya-wrap">
                </div>
            @endif
        @endif

    @else
        {{-- ===== FITUR (GUEST) ===== --}}
        <div class="features-sec" id="fitur">
            <div class="section-head" style="justify-content:center; flex-direction:column; align-items:center; text-align:center; margin-bottom:24px;">
                <h2 style="font-size:1.3rem;">Kenapa <span>TianNote?</span></h2>
            </div>
<div class="features-grid">
    <div class="feature-card">
        <div class="feature-ico">
            <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
        </div>
        <div class="feature-name">Editor Mudah</div>
        <div class="feature-desc">Tulis catatan dengan editor bersih dan rich text — bold, italic, heading, warna teks.</div>
    </div>
    <div class="feature-card">
        <div class="feature-ico">
            <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C5.03443 19.1759 5.28134 19.263 5.52825 19.2439C6.47547 19.1711 7.31875 18.6338 7.72624 17.7769C8.11867 16.9518 8.94639 16.4286 9.86842 16.4286H10.5C11.3284 16.4286 12 17.1001 12 17.9286V22Z"/><circle cx="7.5" cy="10.5" r="1"/><circle cx="11.5" cy="7.5" r="1"/><circle cx="16.5" cy="9.5" r="1"/><circle cx="15.5" cy="14.5" r="1"/></svg>
        </div>
        <div class="feature-name">6 Tema Buku</div>
        <div class="feature-desc">Basic, merah, oren, biru, gelap dll — pilih sesuai mood-mu.</div>
    </div>
    <div class="feature-card">
        <div class="feature-ico">
            <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="feature-name">Riwayat Lengkap</div>
        <div class="feature-desc">Semua catatan tercatat waktu dibuat dan diubah, sampai detik.</div>
    </div>
</div>
                </div>
            </div>
        </div>

        {{-- ===== TENTANG KAMI (inline, guest) ===== --}}
        <div class="home-about-sec" id="tentang">
            <div class="home-about-header">
                <h2>Tentang <span class="tian-text">Tian</span><span>Note</span></h2>
                <p>Aplikasi catatan pribadi yang lahir dari ide sederhana: mencatat seharusnya menyenangkan, bukan rumit.</p>
            </div>

            <div class="about-info-grid">
                <div class="about-info-card">
                    <div class="about-info-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg>
                    </div>
                    <h4>Sederhana</h4>
                    <p>Fokus pada fungsi utama: menulis dan menyimpan catatan dengan cepat tanpa distraksi.</p>
                </div>
                <div class="about-info-card">
                    <div class="about-info-icon">
                        <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    </div>
                    <h4>Privat</h4>
                    <p>Catatanmu hanya bisa diakses oleh kamu sendiri, tersimpan aman dan tidak dibagikan ke siapapun.</p>
                </div>
                <div class="about-info-card">
                    <div class="about-info-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3a6 6 0 0 0 0 18 3 3 0 0 0 3-3 1.5 1.5 0 0 1 1.5-1.5H18a3 3 0 0 0 3-3 9 9 0 0 0-9-10.5z"/></svg>
                    </div>
                    <h4>Personal</h4>
                    <p>Pilih tema buku favoritmu, dari yang manis sampai yang elegan sesuai suasana hatimu.</p>
                </div>
            </div>

            {{-- ===== KONTAK STRIP ===== --}}
            <div style="margin-bottom:16px;">
                <div class="section-head" style="justify-content:center; flex-direction:column; align-items:center; text-align:center; margin-bottom:20px;">
                    <h2 style="font-size:1.1rem;">Hubungi <span>Kami</span></h2>
                </div>
                <div class="contact-strip">
                    <a href="mailto:siskachan@gmail.com" class="contact-strip-item">
                        <div class="contact-strip-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        </div>
                        <div>
                            <div class="contact-strip-label">Email</div>
                            <div class="contact-strip-value">siskachan@gmail.com</div>
                        </div>
                    </a>
                    <a href="https://wa.me/nomorhp" class="contact-strip-item" target="_blank">
                        <div class="contact-strip-icon">
                            <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        </div>
                        <div>
                            <div class="contact-strip-label">WhatsApp</div>
                            <div class="contact-strip-value">+62 838 6682 5798</div>
                        </div>
                    </a>
                    <a href="https://instagram.com/mmiaw" class="contact-strip-item" target="_blank">
                        <div class="contact-strip-icon">
                            <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </div>
                        <div>
                            <div class="contact-strip-label">Instagram</div>
                            <div class="contact-strip-value">@mmiaw</div>
                        </div>
                    </a>
                    <a href="https://twitter.com/sisksnangsh" class="contact-strip-item" target="_blank">
                        <div class="contact-strip-icon">
                            <svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                        </div>
                        <div>
                            <div class="contact-strip-label">Twitter / X</div>
                            <div class="contact-strip-value">@sisksnangsh</div>
                        </div>
                    </a>
                </div>
                <p style="text-align:center; font-size:0.8rem; opacity:0.5; margin-top:14px; line-height:1.7;">
                    Punya pertanyaan atau saran? Hubungi kami lewat salah satu kanal di atas!<br>
                    Untuk info lengkap, kunjungi halaman <a href="{{ route('info') }}" style="color:var(--warna-aksen); font-weight:700;">Tentang Kami</a>.
                </p>
            </div>
        </div>

        {{-- ===== CTA ===== --}}
        <div class="cta-box-home">
            <h3>Siap mulai mencatat?</h3>
            <p>Bergabung dan simpan semua ide & catatanmu hari ini. Gratis, cepat, mudah.</p>
            <a href="{{ url('daftar') }}" class="btn-hb-primary">Daftar Sekarang — Gratis</a>
        </div>
    @endauth

</div>
@endsection