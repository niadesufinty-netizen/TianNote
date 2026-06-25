@extends('layouts.app')
@section('content')

<style>
    .profil-wrap {
        max-width: 880px;
        margin: 0 auto;
        padding: 24px 16px 40px;
        font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
        color: var(--text-main, #2E3A46);
    }

    .profil-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--nav-active, #2B3A8F);
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }
    .profil-back svg { width: 16px; height: 16px; stroke: currentColor; stroke-width: 2.5; }
    .profil-back:hover { opacity: 0.75; }

    .profil-alert {
        background: var(--accent-blue, #D6E0FA);
        color: var(--nav-active, #2B3A8F);
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 18px;
        text-align: center;
    }
    .profil-alert.error { background: #FEE2E2; color: #B91C1C; }

    .profil-hero {
        position: relative;
        background: linear-gradient(135deg, #1E2A3A 0%, #243447 55%, #2B3A4E 100%);
        border-radius: 24px;
        padding: 32px 28px;
        margin-bottom: 20px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 22px;
        overflow: hidden;
    }
    .profil-hero::before {
        content: '';
        position: absolute; top: -70px; right: -60px;
        width: 200px; height: 200px; border-radius: 50%;
        background: radial-gradient(circle, rgba(59,130,246,0.22) 0%, transparent 70%);
        pointer-events: none;
    }
    @media(max-width: 520px) {
        .profil-hero { flex-direction: column; text-align: center; }
    }

    .profil-avatar-wrap {
        position: relative;
        width: 88px; height: 88px;
        flex-shrink: 0;
        z-index: 1;
    }
    .profil-avatar {
        width: 88px; height: 88px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #4F6FE0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    }
    .profil-avatar-edit {
        position: absolute;
        bottom: -2px; right: -2px;
        width: 28px; height: 28px;
        border-radius: 50%;
        background: #3B82F6;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        border: 2px solid #1E2A3A;
        transition: 0.2s;
    }
    .profil-avatar-edit:hover { background: #2563EB; }
    .profil-avatar-edit svg { width: 13px; height: 13px; stroke: #fff; fill: none; stroke-width: 2.4; }
    .profil-avatar-edit input[type="file"] { display: none; }

    .profil-info { z-index: 1; }
    .profil-name { font-size: 1.25rem; font-weight: 800; }
    .profil-email { font-size: 0.8rem; color: #94A3B8; margin-top: 2px; }
    .profil-meta-hint { font-size: 0.72rem; color: #60A5FA; margin-top: 8px; font-weight: 600; }

    .profil-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    @media(max-width: 640px) {
        .profil-grid { grid-template-columns: 1fr; }
    }
    .profil-grid-full { grid-column: 1 / -1; }

    .profil-card {
        position: relative;
        background: linear-gradient(135deg, #1E2A3A 0%, #243447 55%, #2B3A4E 100%);
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.22);
        color: #fff;
        overflow: hidden;
    }
    .profil-card::before {
        content: '';
        position: absolute; top: -50px; right: -50px;
        width: 150px; height: 150px; border-radius: 50%;
        background: radial-gradient(circle, rgba(59,130,246,0.22) 0%, transparent 70%);
        pointer-events: none;
    }
    .profil-card h3 {
        position: relative; z-index: 1;
        font-size: 0.85rem; font-weight: 800;
        margin-bottom: 12px;
        color: #93C5FD;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        opacity: 0.85;
    }
    .profil-card > form,
    .profil-card > .profil-quote-text,
    .profil-card > .profil-quote-icon {
        position: relative;
        z-index: 1;
    }

    .profil-input {
        width: 100%;
        border: none;
        background: rgba(255,255,255,0.08);
        color: #fff;
        padding: 11px 14px;
        border-radius: 10px;
        margin-bottom: 10px;
        outline: none;
        font-size: 0.88rem;
        font-family: inherit;
        position: relative;
        z-index: 1;
    }
    .profil-input::placeholder { color: rgba(255,255,255,0.45); }
    .profil-input:focus { box-shadow: 0 0 0 2px #60A5FA; }

    .profil-btn {
        border: none; border-radius: 999px; padding: 10px 20px;
        font-weight: 700; cursor: pointer; font-size: 0.82rem;
        transition: 0.2s; position: relative; z-index: 1;
    }
    .profil-btn-primary { background: #3B82F6; color: #fff; }
    .profil-btn-primary:hover { background: #2563EB; }
    .profil-btn-outline { background: transparent; border: 1.5px solid rgba(255,255,255,0.3); color: #fff; }
    .profil-btn-outline:hover { background: rgba(255,255,255,0.1); }
    .profil-btn-full { width: 100%; }

    .profil-quote-icon {
        width: 26px; height: 26px;
        color: #60A5FA;
        margin-bottom: 10px;
        display: block;
    }
    .profil-quote-text {
        font-size: 0.92rem;
        font-weight: 600;
        line-height: 1.6;
        color: #E2E8F0;
    }

    .akun-actions-row {
        display: flex;
        flex-direction: column; 
        gap: 10px;
    }
    
    .profil-btn-danger-inline {
        background: rgba(220,38,38,0.15);
        border: 1.5px solid rgba(248,113,113,0.5);
        color: #FCA5A5;
        white-space: nowrap;
        margin-top: 2px;
        padding: 10px 24px;
        text-align: center;
        display: block;
        width: 100%;
        border-radius: 999px; /* Ditambahkan agar bentuk lonjongnya bulat serasi dengan tombol diatasnya */
        box-sizing: border-box;
    }
    .profil-btn-danger-inline:hover { background: #DC2626; color: #fff; border-color: #DC2626; }

    /* ===== MODAL ===== */
    .modal-overlay {
        display: none; position: fixed; top:0; left:0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); backdrop-filter: blur(3px);
        z-index: 999; align-items: center; justify-content: center;
    }
    .modal-overlay.show { display: flex; }
    .modal-box {
        background: var(--bg-card, #fff); border-radius: 20px;
        width: 90%; max-width: 360px; padding: 22px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    }
    .modal-box h3 { font-size: 1rem; font-weight: 800; margin-bottom: 6px; color: #DC2626; }
    .modal-box p { font-size: 0.78rem; opacity: 0.6; margin-bottom: 14px; line-height: 1.5; }
    .modal-actions { display: flex; gap: 8px; }
</style>

<div class="profil-wrap">
    <a href="{{ url('/') }}" class="profil-back">
        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Beranda
    </a>

    @if (session('success'))
        <div class="profil-alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="profil-alert error">
            @foreach ($errors->all() as $error) {{ $error }}<br> @endforeach
        </div>
    @endif

    {{-- ===== HERO PROFIL ===== --}}
    <div class="profil-hero">
        <div class="profil-avatar-wrap">
            <img src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3B82F6&color=fff' }}"
                 alt="Foto Profil" class="profil-avatar">
            <label class="profil-avatar-edit">
                <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                <form action="{{ route('profil.foto') }}" method="POST" enctype="multipart/form-data" id="formFoto">
                    @csrf
                    <input type="file" name="foto_profil" accept="image/*" onchange="this.form.submit()">
                </form>
            </label>
        </div>
        <div class="profil-info">
            <div class="profil-name">{{ $user->name }}</div>
            <div class="profil-email">{{ $user->email }}</div>
            <div class="profil-meta-hint">Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}</div>
        </div>
    </div>

    {{-- ===== GRID: NAMA + TEMA ===== --}}
    <div class="profil-grid">
        <div class="profil-card">
            <h3>Ubah Nama</h3>
            <form action="{{ route('profil.nama') }}" method="POST">
                @csrf @method('PUT')
                <input type="text" name="name" class="profil-input" value="{{ $user->name }}" required>
                <button type="submit" class="profil-btn profil-btn-primary profil-btn-full">Simpan</button>
            </form>
        </div>

        <div class="profil-card" style="display:flex; flex-direction:column; justify-content:center;">
            @php
                $quotes = [
                    'Catatan kecil hari ini bisa jadi langkah besar besok.',
                    'Menulis adalah cara terbaik untuk mengingat.',
                    'Satu ide yang ditulis lebih berharga dari seribu yang terlupa.',
                    'Konsistensi kecil setiap hari membangun hasil yang besar.',
                    'Apa yang kamu catat hari ini, kamu syukuri nanti.',
                    'Mulai dari yang sederhana, selesaikan dengan tenang.',
                    'Pikiranmu berharga, abadikan sebelum hilang.',
                    'Hari baik dimulai dari catatan yang rapi.',
                    'Lebih baik melangkah apa adanya di dunia nyata, daripada terjebak ekspektasi fiktif di balik layar kaca.',
                    'Rasa ragu adalah dinding tipis yang akan hancur seketika begitu kamu berani mengambil langkah pertama',
                ];
                $quoteHariIni = $quotes[array_rand($quotes)];
            @endphp
            <svg class="profil-quote-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/>
                <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>
            </svg>
            <p class="profil-quote-text">{{ $quoteHariIni }}</p>
        </div>
    </div>

    <div class="profil-grid">
        <div class="profil-card profil-grid-full">
            <h3>Akun</h3>
            <div class="akun-actions-row">
                <form action="{{ route('logout') }}" method="POST" style="flex:1;">
                    @csrf
                    <button type="submit" class="profil-btn profil-btn-outline profil-btn-full">Keluar dari Akun</button>
                </form>
                <button type="button" class="profil-btn profil-btn-danger-inline" onclick="document.getElementById('modalHapusAkun').classList.add('show')">
                    Hapus Akun
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODAL HAPUS AKUN ===== --}}
<div class="modal-overlay" id="modalHapusAkun">
    <div class="modal-box">
        <h3>Hapus Akun?</h3>
        <p>Semua catatan dan datamu akan dihapus permanen. Masukkan password untuk konfirmasi.</p>
        <form action="{{ route('profil.hapus') }}" method="POST">
            @csrf @method('DELETE')
            <input type="password" name="password" class="profil-input" placeholder="Password kamu" required>
            <div class="modal-actions">
                <button type="button" class="profil-btn profil-btn-outline" style="flex:1;" onclick="document.getElementById('modalHapusAkun').classList.remove('show')">Batal</button>
                <button type="submit" class="profil-btn profil-btn-danger-inline" style="flex:1; background:#DC2626; color:#fff; border-color:#DC2626;">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('modalHapusAkun').addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('show');
    });
</script>
@endpush