@extends('layouts.app')

@section('title', 'Tentang Kami - TianNote')

@push('styles')
<style>
    .info-wrap {
        font-family: 'Poppins', 'Segoe UI', sans-serif;
        max-width: 760px;
        margin: 0 auto;
    }

    .info-hero {
        text-align: center;
        padding: 8px 0 36px;
    }
    .info-hero-icon {
        width: 64px; height: 64px;
        margin: 0 auto 18px;
        background: var(--accent-blue);
        border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
    }
    .info-hero-icon svg { width: 30px; height: 30px; stroke: var(--warna-aksen); fill: none; stroke-width: 1.6; }
    .info-hero h1 { font-size: 1.7rem; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
    .info-hero h1 span { color: var(--warna-aksen); }
    .info-hero p { font-size: 0.9rem; opacity: 0.6; max-width: 420px; margin: 0 auto; line-height: 1.6; }

    .info-tabs {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    .info-tab-btn {
        background: var(--bg-card);
        border: 1px solid var(--accent-blue);
        color: var(--text-main);
        padding: 9px 20px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }
    .info-tab-btn:hover { background: var(--accent-blue); }
    .info-tab-btn.active { background: var(--warna-aksen); color: #fff; border-color: var(--warna-aksen); }

    /* ===== SECTION CARD ===== */
    .info-section { display: none; }
    .info-section.active { display: block; animation: infoFadeIn 0.3s ease; }
    @keyframes infoFadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

    .info-card {
        background: var(--bg-card);
        border-radius: 22px;
        padding: 30px 28px;
        box-shadow: 0 4px 18px var(--shadow);
        margin-bottom: 18px;
    }

    .about-lead {
        font-size: 0.95rem;
        line-height: 1.85;
        opacity: 0.8;
        margin-bottom: 26px;
    }
    .about-lead strong { color: var(--warna-aksen); }

    .value-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 8px;
    }
    @media(max-width:640px){ .value-grid { grid-template-columns: 1fr; } }
    .value-item {
        text-align: center;
        padding: 18px 12px;
        border-radius: 16px;
        background: var(--input-bg);
    }
    .value-item .v-icon {
        width: 36px; height: 36px; margin: 0 auto 10px;
        color: var(--warna-aksen);
        display: flex; align-items: center; justify-content: center;
    }
    .value-item .v-icon svg { width: 26px; height: 26px; }
    .value-item h4 { font-size: 0.85rem; font-weight: 800; margin-bottom: 4px; color: var(--text-main); }
    .value-item p { font-size: 0.74rem; opacity: 0.6; line-height: 1.5; }

    /* ===== SYARAT & PRIVASI ===== */
    .terms-block { margin-bottom: 22px; }
    .terms-block:last-child { margin-bottom: 0; }
    .terms-block h3 {
        font-size: 0.95rem; font-weight: 800;
        color: var(--text-main);
        margin-bottom: 8px;
        display: flex; align-items: center; gap: 8px;
    }
    .terms-block h3 .num {
        width: 22px; height: 22px;
        background: var(--accent-blue); color: var(--warna-aksen);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.72rem; font-weight: 800; flex-shrink: 0;
    }
    .terms-block p {
        font-size: 0.84rem; line-height: 1.75; opacity: 0.7;
        padding-left: 30px;
    }
    .terms-updated {
        text-align: center; font-size: 0.75rem; opacity: 0.45;
        margin-top: 24px; font-style: italic;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 8px;
    }
    @media(max-width:640px){ .contact-grid { grid-template-columns: 1fr; } }
    .contact-grid-single { grid-template-columns: 1fr; max-width: 360px; margin-left: auto; margin-right: auto; }
    .contact-item {
        display: flex; align-items: center; gap: 14px;
        padding: 16px;
        border-radius: 16px;
        background: var(--input-bg);
        text-decoration: none;
        transition: 0.2s;
    }
    .contact-item:hover { background: var(--accent-blue); }
    .contact-icon {
        width: 42px; height: 42px; flex-shrink: 0;
        background: var(--bg-card);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: var(--warna-aksen);
    }
    .contact-icon svg { width: 20px; height: 20px; }
    .contact-label { font-size: 0.72rem; opacity: 0.55; font-weight: 600; }
    .contact-value { font-size: 0.86rem; font-weight: 700; color: var(--text-main); }

    .contact-note {
        text-align: center;
        font-size: 0.82rem;
        opacity: 0.6;
        margin-top: 22px;
        line-height: 1.7;
    }
</style>
@endpush

@section('content')
<div class="info-wrap">

    <div class="info-hero">
        <div class="info-hero-icon">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
        </div>
        <h1>Tentang <span>TianNote</span></h1>
        <p>Aplikasi catatan pribadi yang dibuat dengan sederhana, supaya kamu bisa fokus menulis tanpa ribet.</p>
    </div>

    <div class="info-tabs">
        <button class="info-tab-btn active" data-tab="tentang" onclick="infoSwitchTab('tentang', this)">Tentang Kami</button>
        <button class="info-tab-btn" data-tab="syarat" onclick="infoSwitchTab('syarat', this)">Syarat &amp; Privasi</button>
        <button class="info-tab-btn" data-tab="kontak" onclick="infoSwitchTab('kontak', this)">Kontak</button>
    </div>

    {{-- ===== TENTANG KAMI ===== --}}
    <div class="info-section active" id="tab-tentang">
        <div class="info-card">
            <p class="about-lead">
                <strong>TianNote</strong> lahir dari ide sederhana: mencatat seharusnya menyenangkan, bukan rumit.
                Kami percaya setiap orang butuh tempat yang rapi untuk menyimpan ide, jurnal harian, dan tugas-tugasnya —
                tanpa distraksi, tanpa fitur berlebihan, cukup buku catatan digital yang nyaman dipakai setiap hari.
            </p>

            <div class="value-grid">
                <div class="value-item">
                    <div class="v-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="5"/>
                            <circle cx="12" cy="12" r="1"/>
                        </svg>
                    </div>
                    <h4>Sederhana</h4>
                    <p>Fokus pada fungsi utama: menulis dan menyimpan catatan dengan cepat.</p>
                </div>
                <div class="value-item">
                    <div class="v-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="11" width="16" height="9" rx="2"/>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                    </div>
                    <h4>Privat</h4>
                    <p>Catatanmu hanya bisa diakses oleh kamu sendiri, tersimpan aman.</p>
                </div>
                <div class="value-item">
                    <div class="v-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 3a6 6 0 0 0 0 18 3 3 0 0 0 3-3 1.5 1.5 0 0 1 1.5-1.5H18a3 3 0 0 0 3-3 9 9 0 0 0-9-10.5z"/>
                            <circle cx="8.5" cy="10.5" r="0.8" fill="currentColor"/>
                            <circle cx="12" cy="7.5" r="0.8" fill="currentColor"/>
                            <circle cx="15.5" cy="10.5" r="0.8" fill="currentColor"/>
                        </svg>
                    </div>
                    <h4>Personal</h4>
                    <p>Pilih tema buku favoritmu, dari yang manis sampai yang elegan.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SYARAT & PRIVASI ===== --}}
    <div class="info-section" id="tab-syarat">
        <div class="info-card">
            <div class="terms-block">
                <h3><span class="num">1</span> Penggunaan Layanan</h3>
                <p>Dengan menggunakan TianNote, kamu setuju untuk menggunakan aplikasi ini secara wajar dan tidak menyalahgunakannya untuk tujuan yang melanggar hukum.</p>
            </div>
            <div class="terms-block">
                <h3><span class="num">2</span> Kepemilikan Data</h3>
                <p>Semua catatan yang kamu buat tetap menjadi milikmu sepenuhnya. Kami tidak mengklaim hak atas isi catatan pribadimu.</p>
            </div>
            <div class="terms-block">
                <h3><span class="num">3</span> Privasi &amp; Keamanan</h3>
                <p>Catatanmu disimpan secara privat dan hanya dapat diakses melalui akun yang sudah login. Kami tidak membagikan data pribadimu ke pihak ketiga tanpa izin.</p>
            </div>
            <div class="terms-block">
                <h3><span class="num">4</span> Tanggung Jawab Pengguna</h3>
                <p>Jagalah kerahasiaan kata sandi akunmu. Kami tidak bertanggung jawab atas kehilangan data akibat kelalaian dalam menjaga akses akun.</p>
            </div>
            <div class="terms-block">
                <h3><span class="num">5</span> Perubahan Layanan</h3>
                <p>Kami dapat memperbarui fitur atau tampilan TianNote dari waktu ke waktu untuk meningkatkan kenyamanan penggunaan.</p>
            </div>

            <div class="terms-updated">Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}</div>
        </div>
    </div>

    {{-- ===== KONTAK ===== --}}
<div class="info-section" id="tab-kontak">
    <div class="info-card">
        {{-- Kita ubah class ke contact-grid saja agar bisa jadi 2 kolom (atau 1 jika layar kecil) --}}
        <div class="contact-grid">
            
            {{-- Email --}}
            <a href="mailto:siskachan@gmail.com" class="contact-item">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                </div>
                <div>
                    <div class="contact-label">Email</div>
                    <div class="contact-value">siskachan@gmail.com</div>
                </div>
            </a>

            {{-- WhatsApp --}}
            <a href="https://wa.me/nomorhp" class="contact-item" target="_blank">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                </div>
                <div>
                    <div class="contact-label">WhatsApp</div>
                    <div class="contact-value">+62 838 6682 5798</div>
                </div>
            </a>

            {{-- Instagram --}}
            <a href="https://instagram.com/username" class="contact-item" target="_blank">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </div>
                <div>
                    <div class="contact-label">Instagram</div>
                    <div class="contact-value">@mmiaw</div>
                </div>
            </a>

            {{-- Twitter / X --}}
            <a href="https://twitter.com/username" class="contact-item" target="_blank">
                <div class="contact-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                </div>
                <div>
                    <div class="contact-label">Twitter / X</div>
                    <div class="contact-value">@sisksnangsh</div>
                </div>
            </a>

        </div>

        <p class="contact-note">
            Punya pertanyaan, saran, atau menemukan kendala saat pakai TianNote?<br>
            Hubungi kami melalui salah satu kanal di atas, ya!
        </p>
    </div>
</div>@endsection

@push('scripts')
<script>
    function infoSwitchTab(tab, btn) {
        document.querySelectorAll('.info-section').forEach(sec => sec.classList.remove('active'));
        document.querySelectorAll('.info-tab-btn').forEach(b => b.classList.remove('active'));
        
        document.getElementById('tab-' + tab).classList.add('active');
        if (btn) btn.classList.add('active');
        
        history.replaceState(null, null, '#' + tab);
    }

    window.addEventListener('load', () => {
        const hash = window.location.hash.substring(1); 
        const validTabs = ['tentang', 'syarat', 'kontak'];
        
        if (validTabs.includes(hash)) {
            const btn = document.querySelector(`[data-tab="${hash}"]`);
            infoSwitchTab(hash, btn);
        }
    });
</script>
@endpush