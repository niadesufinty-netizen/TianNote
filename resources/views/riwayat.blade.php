@extends('layouts.app')

@section('title', 'Riwayat Catatan - TianNote')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .riwayat-wrap { font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif; }

    .riwayat-header {
        margin-bottom: 22px;
        display: flex; justify-content: space-between; align-items: flex-start;
        gap: 16px; flex-wrap: wrap;
    }
    .riwayat-header h1 { font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-bottom: 4px; }
    .riwayat-header h1 span { color: #4F6FE0; }
    .riwayat-header p { font-size: 0.85rem; opacity: 0.6; }

    .riwayat-header-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; flex-wrap: wrap; }
    .btn-toggle-arsip {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--bg-card);
        border: 1.5px solid var(--accent-blue);
        color: var(--text-main);
        font-size: 0.78rem; font-weight: 700;
        padding: 8px 14px; border-radius: 10px;
        cursor: pointer; transition: 0.2s;
    }
    .btn-toggle-arsip:hover { background: var(--accent-blue); }
    .btn-toggle-arsip svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; transition: transform 0.25s; }
    .btn-toggle-arsip.is-open svg { transform: rotate(180deg); }
    .btn-toggle-arsip.is-open { background: #4F6FE0; border-color: #4F6FE0; color: #fff; }

    .btn-archive-all {
        display: inline-flex; align-items: center; gap: 6px;
        background: none;
        border: 1.5px solid rgba(239,68,68,0.4);
        color: #EF4444;
        font-size: 0.78rem; font-weight: 700;
        padding: 8px 14px; border-radius: 10px;
        cursor: pointer; transition: 0.2s;
    }
    .btn-archive-all:hover { background: rgba(239,68,68,0.1); }
    .btn-archive-all svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; }

    .btn-unarchive-all {
        display: inline-flex; align-items: center; gap: 6px;
        background: none;
        border: 1.5px solid rgba(96,165,250,0.45);
        color: #60A5FA;
        font-size: 0.78rem; font-weight: 700;
        padding: 8px 14px; border-radius: 10px;
        cursor: pointer; transition: 0.2s;
    }
    .btn-unarchive-all:hover { background: rgba(96,165,250,0.12); }
    .btn-unarchive-all svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; }

    /* ===== Search by judul ===== */
    .riwayat-search { position: relative; max-width: 360px; margin-bottom: 18px; }
    .riwayat-search input {
        width: 100%; box-sizing: border-box;
        padding: 10px 36px 10px 36px;
        border-radius: 10px;
        border: 1.5px solid rgba(148,163,184,0.25);
        background: var(--bg-card);
        color: var(--text-main);
        font-size: 0.85rem; font-family: inherit;
        transition: border-color 0.2s;
    }
    .riwayat-search input:focus { outline: none; border-color: var(--accent-blue); }
    .riwayat-search input::placeholder { color: #94A3B8; }
    .riwayat-search .search-icon {
        position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
        width: 15px; height: 15px; stroke: #94A3B8; fill: none; stroke-width: 2;
        pointer-events: none;
    }
    .riwayat-search .clear-search {
        position: absolute; right: 7px; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer; padding: 4px;
        display: none; align-items: center; border-radius: 6px;
    }
    .riwayat-search .clear-search.show { display: flex; }
    .riwayat-search .clear-search:hover { background: rgba(148,163,184,0.15); }
    .riwayat-search .clear-search svg { width: 13px; height: 13px; stroke: #94A3B8; fill: none; stroke-width: 2.2; }

    .riwayat-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .riwayat-list { grid-template-columns: repeat(4, 1fr); }
    }

    .riwayat-card-wrap {
        min-width: 0;
    }
    .riwayat-card {
        position: relative;
        background: #1E2A3A;
        border-radius: 14px;
        padding: 16px 18px;
        border-left: 4px solid #3B82F6;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: #fff;
        transition: 0.2s;
        height: 100%;
        min-width: 0;
        box-sizing: border-box;
    }
    .riwayat-card:hover { background: #243447; }

    .riwayat-card[data-kategori="pribadi"]  { border-left-color: #10B981; }
    .riwayat-card[data-kategori="kerja"],
    .riwayat-card[data-kategori="pekerjaan"] { border-left-color: #F59E0B; }
    .riwayat-card[data-kategori="ide"]      { border-left-color: #A855F7; }
    .riwayat-card[data-kategori="tugas"]    { border-left-color: #EC4899; }
    .riwayat-card[data-kategori="penting"]  { border-left-color: #EF4444; }

    .riwayat-card.is-pinned { background: #243447; }

    .riwayat-card-top {
        display: flex; justify-content: space-between; align-items: flex-start;
        gap: 8px; margin-bottom: 8px;
    }
    .riwayat-card-title-wrap {
        display: flex; align-items: center; gap: 6px; min-width: 0;
    }
    .pin-indicator {
        width: 14px; height: 14px; flex-shrink: 0;
        stroke: #60A5FA; fill: #60A5FA;
    }
    .riwayat-card-title {
        font-size: 0.95rem; font-weight: 700; color: #fff;
        overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        line-height: 1.35;
        min-width: 0;
        word-break: break-word;
    }

    .riwayat-card-body {
        font-size: 0.8rem; color: #94A3B8;
        overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;
        line-height: 1.5; margin-bottom: 12px;
        flex: 1;
        word-break: break-word;
    }

    .riwayat-card-footer {
        display: flex; justify-content: space-between; align-items: center;
        gap: 8px; flex-wrap: wrap;
        border-top: 1px solid rgba(148,163,184,0.15);
        padding-top: 10px; margin-top: auto;
        min-width: 0;
    }
    .riwayat-card-kategori {
        background: rgba(255,255,255,0.08); color: #CBD5E1;
        font-size: 0.65rem; font-weight: 700;
        padding: 2px 9px; border-radius: 999px;
        white-space: nowrap;
    }
    .riwayat-card-date {
        font-size: 0.68rem; color: #64748B; font-weight: 600;
        white-space: nowrap;
    }

    .card-menu-wrap { position: relative; z-index: 3; flex-shrink: 0; }
    .menu-btn {
        background: none; border: none; cursor: pointer; padding: 3px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 6px;
        transition: background 0.15s;
    }
    .menu-btn:hover { background: rgba(255,255,255,0.1); }
    .menu-btn svg { width: 16px; height: 16px; stroke: #94A3B8; fill: none; stroke-width: 2.2; stroke-linecap: round; }

    .card-dropdown {
        position: absolute; top: 26px; right: 0;
        background: #2B3A4E;
        border: 1px solid rgba(148,163,184,0.2);
        border-radius: 10px;
        min-width: 170px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.35);
        padding: 5px;
        display: none;
        flex-direction: column;
        gap: 2px;
    }
    .card-dropdown.show { display: flex; }
    .card-dropdown button {
        display: flex; align-items: center; gap: 9px;
        background: none; border: none; cursor: pointer;
        width: 100%; text-align: left;
        padding: 8px 9px; border-radius: 7px;
        font-size: 0.78rem; font-weight: 600;
        color: #E2E8F0;
        font-family: inherit;
        transition: background 0.15s;
    }
    .card-dropdown button:hover { background: rgba(255,255,255,0.08); }
    .card-dropdown button svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; flex-shrink: 0; }
    .card-dropdown button.danger { color: #F87171; }
    .card-dropdown button.danger:hover { background: rgba(248,113,113,0.12); }
    .card-dropdown .dropdown-divider { height: 1px; background: rgba(148,163,184,0.15); margin: 3px 2px; }

    .empty-state { text-align:center; padding:60px 20px; opacity:0.55; }
    .empty-state svg { width:56px; height:56px; stroke:var(--nav-inactive); fill:none; stroke-width:1.5; margin-bottom:10px; }
    .empty-state p { font-size:0.88rem; }
</style>
@endpush

@section('content')
<div class="riwayat-wrap">

    @php
        $hasActiveNotes = isset($notes) && $notes->contains(fn ($n) => !($n->is_archived ?? false));
        $hasArchivedNotes = isset($notes) && $notes->contains(fn ($n) => $n->is_archived ?? false);
    @endphp

    <div class="riwayat-header">
        <div>
            <h1>Riwayat <span>Catatan</span></h1>
            <p id="riwayatSubtitle">Semua catatanmu, lengkap dengan waktu dibuat dan terakhir diubah.</p>
        </div>
        <div class="riwayat-header-actions">
            @if($hasActiveNotes)
            <form id="archiveAllForm" action="{{ route('notes.archiveAll') }}" method="POST"
                  onsubmit="return confirm('Arsipkan semua catatan aktif? Catatan akan dipindahkan ke Arsip.');" style="margin:0;">
                @csrf
                <button type="submit" class="btn-archive-all">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><line x1="10" y1="13" x2="14" y2="13"/></svg>
                    Arsipkan Semua
                </button>
            </form>
            @endif
            @if($hasArchivedNotes)
            <form id="unarchiveAllForm" action="{{ route('notes.unarchiveAll') }}" method="POST"
                  onsubmit="return confirm('Batalkan arsip semua catatan? Semua catatan akan dikembalikan ke daftar aktif.');" style="margin:0; display:none;">
                @csrf
                <button type="submit" class="btn-unarchive-all">
                    <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 7 3 19 21 19 21 7"/><rect x="2" y="3" width="20" height="5" rx="1"/><line x1="10" y1="13" x2="14" y2="13"/></svg>
                    Batal Arsipkan Semua
                </button>
            </form>
            @endif
            <button type="button" class="btn-toggle-arsip" id="toggleArsipBtn" onclick="toggleArsipView()">
                <span id="toggleArsipLabel">Lihat Arsip</span>
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
        </div>
    </div>

    @if(isset($notes) && $notes->isNotEmpty())
    <div class="riwayat-search">
        <svg class="search-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="searchJudul" placeholder="Cari berdasarkan judul..." autocomplete="off" oninput="onSearchInput()">
        <button type="button" class="clear-search" id="clearSearchBtn" onclick="clearSearch()">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    @endif

    @if(!isset($notes) || $notes->isEmpty())
        <div class="empty-state" id="emptyStateActive">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <p>Belum ada riwayat catatan. Mulai tulis catatan pertamamu!</p>
        </div>
    @else
<div class="riwayat-list" id="riwayatList">
    @foreach($notes as $note)
    @php
        $kategoriSlug = $note->kategori ? \Illuminate\Support\Str::slug($note->kategori, '') : 'umum';
        $isArchived = $note->is_archived ?? false;
    @endphp
    <div class="riwayat-card-wrap" data-archived="{{ $isArchived ? '1' : '0' }}" style="{{ $isArchived ? 'display:none;' : '' }}">
        <a href="{{ route('catatan.show', $note->id) }}"
           class="riwayat-card {{ $note->is_pinned ? 'is-pinned' : '' }}"
           data-kategori="{{ $kategoriSlug }}">

            <div class="riwayat-card-top">
                <div class="riwayat-card-title-wrap">
                    @if($note->is_pinned)
                        <svg class="pin-indicator" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2c-2.2 0-4 1.8-4 4 0 1.5.5 2.6 1.2 3.6L7 12.8V14h10v-1.2l-2.2-3.2c.7-1 1.2-2.1 1.2-3.6 0-2.2-1.8-4-4-4z"/>
                            <line x1="12" y1="14" x2="12" y2="22"/>
                        </svg>
                    @endif
                    <div class="riwayat-card-title">{{ $note->judul ?: '(Tanpa Judul)' }}</div>
                </div>

                <div class="card-menu-wrap">
                    <button type="button" class="menu-btn" onclick="toggleCardMenu(event, this)">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                    </button>
                    <div class="card-dropdown">
                        <form action="{{ route('notes.pin', $note->id) }}" method="POST" onclick="event.stopPropagation()">
                            @csrf
                            <button type="submit">
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c-2.2 0-4 1.8-4 4 0 1.5.5 2.6 1.2 3.6L7 12.8V14h10v-1.2l-2.2-3.2c.7-1 1.2-2.1 1.2-3.6 0-2.2-1.8-4-4-4z"/><line x1="12" y1="14" x2="12" y2="22"/></svg>
                                {{ $note->is_pinned ? 'Lepas Sematan' : 'Sematkan Catatan' }}
                            </button>
                        </form>
                        <div class="dropdown-divider"></div>
                        @if($isArchived)
                        <form action="{{ route('notes.unarchive', $note->id) }}" method="POST" onclick="event.stopPropagation()">
                            @csrf
                            <button type="submit">
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 7 3 19 21 19 21 7"/><rect x="2" y="3" width="20" height="5" rx="1"/><line x1="10" y1="13" x2="14" y2="13"/></svg>
                                Batal Arsipkan
                            </button>
                        </form>
                        @else
                        <form action="{{ route('notes.archive', $note->id) }}" method="POST" onclick="event.stopPropagation()">
                            @csrf
                            <button type="submit" class="danger">
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><line x1="10" y1="13" x2="14" y2="13"/></svg>
                                Arsipkan
                            </button>
                        </form>
                        @endif
                        <div class="dropdown-divider"></div>
                        <button type="button" class="danger btn-delete-note"
                                data-url="{{ route('catatan.destroy', $note->id) }}"
                                data-judul="{{ $note->judul ?: '(Tanpa Judul)' }}">
                            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            Hapus Catatan
                        </button>
                    </div>
                </div>
            </div>

            <div class="riwayat-card-body">
                {{ strip_tags($note->isi) ?: 'Tidak ada isi catatan...' }}
            </div>

            <div class="riwayat-card-footer">
                @if($note->kategori)
                    <span class="riwayat-card-kategori">{{ $note->kategori }}</span>
                @else
                    <span></span>
                @endif
                <span class="riwayat-card-date">{{ $note->updated_at->translatedFormat('d M Y, H:i') }}</span>
            </div>
        </a>
    </div>
    @endforeach
</div>
        <div class="empty-state" id="emptyStateArchive" style="display:none;">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><line x1="10" y1="13" x2="14" y2="13"/></svg>
            <p>Belum ada catatan yang diarsipkan.</p>
        </div>
        <div class="empty-state" id="emptyStateSearch" style="display:none;">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <p id="emptyStateSearchText">Tidak ada catatan dengan judul itu.</p>
        </div>
    @endif

</div>

<script>
    document.querySelectorAll('.card-dropdown form').forEach(function (form) {
        form.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    });

    // Hapus catatan lewat fetch(), bukan form submit biasa — karena
    // destroy() di controller selalu balas JSON (dipakai juga oleh
    // editor catatan), jadi di sini kita tangani responsnya sendiri
    // lalu hilangkan kartunya dari halaman tanpa reload.
    document.querySelectorAll('.btn-delete-note').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const judul = btn.dataset.judul || 'ini';
            if (!confirm('Hapus catatan "' + judul + '"? Tindakan ini tidak bisa dibatalkan.')) return;

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

            btn.disabled = true;

            fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.success) {
                        const wrap = btn.closest('.riwayat-card-wrap');
                        if (wrap) wrap.remove();
                        if (typeof applyFilters === 'function') applyFilters();
                    } else {
                        alert('Gagal menghapus catatan.');
                        btn.disabled = false;
                    }
                })
                .catch(function () {
                    alert('Terjadi kesalahan saat menghapus catatan.');
                    btn.disabled = false;
                });
        });
    });

    function closeAllCardMenus(except) {
        document.querySelectorAll('.card-dropdown.show').forEach(function (dd) {
            if (dd !== except) dd.classList.remove('show');
        });
    }

    function toggleCardMenu(e, btn) {
        e.preventDefault();
        e.stopPropagation();
        const dropdown = btn.parentElement.querySelector('.card-dropdown');
        const willOpen = !dropdown.classList.contains('show');
        closeAllCardMenus();
        if (willOpen) dropdown.classList.add('show');
    }

    document.addEventListener('click', function () {
        closeAllCardMenus();
    });

    let showingArchive = false;

    function applyFilters() {
        const archiveAllForm = document.getElementById('archiveAllForm');
        const unarchiveAllForm = document.getElementById('unarchiveAllForm');
        const cards = document.querySelectorAll('.riwayat-card-wrap');
        const emptyActive = document.getElementById('emptyStateActive');
        const emptyArchive = document.getElementById('emptyStateArchive');
        const emptySearch = document.getElementById('emptyStateSearch');
        const emptySearchText = document.getElementById('emptyStateSearchText');
        const searchInput = document.getElementById('searchJudul');
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';

        let visibleCount = 0;

        cards.forEach(function (card) {
            const isArchived = card.getAttribute('data-archived') === '1';
            const matchesArchiveState = showingArchive ? isArchived : !isArchived;

            let matchesSearch = true;
            if (query) {
                const titleEl = card.querySelector('.riwayat-card-title');
                const title = titleEl ? titleEl.textContent.trim().toLowerCase() : '';
                matchesSearch = title.includes(query);
            }

            const shouldShow = matchesArchiveState && matchesSearch;
            card.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        const noResultsBecauseSearch = query && visibleCount === 0;

        if (emptySearch) {
            emptySearch.style.display = noResultsBecauseSearch ? 'block' : 'none';
            if (noResultsBecauseSearch && emptySearchText) {
                emptySearchText.textContent = 'Tidak ada catatan berjudul "' + searchInput.value.trim() + '".';
            }
        }
        if (emptyArchive) emptyArchive.style.display = (!query && showingArchive && visibleCount === 0) ? 'block' : 'none';
        if (emptyActive) emptyActive.style.display = (!query && !showingArchive && visibleCount === 0) ? 'block' : 'none';

        if (showingArchive) {
            if (archiveAllForm) archiveAllForm.style.display = 'none';
            if (unarchiveAllForm) unarchiveAllForm.style.display = '';
        } else {
            if (archiveAllForm) archiveAllForm.style.display = '';
            if (unarchiveAllForm) unarchiveAllForm.style.display = 'none';
        }
    }

    function onSearchInput() {
        const searchInput = document.getElementById('searchJudul');
        const clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn) clearBtn.classList.toggle('show', searchInput.value.length > 0);
        applyFilters();
    }

    function clearSearch() {
        const searchInput = document.getElementById('searchJudul');
        if (searchInput) searchInput.value = '';
        const clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn) clearBtn.classList.remove('show');
        applyFilters();
        if (searchInput) searchInput.focus();
    }

    function toggleArsipView() {
        showingArchive = !showingArchive;

        const btn = document.getElementById('toggleArsipBtn');
        const label = document.getElementById('toggleArsipLabel');
        const subtitle = document.getElementById('riwayatSubtitle');

        if (showingArchive) {
            btn.classList.add('is-open');
            label.textContent = 'Lihat Aktif';
            subtitle.textContent = 'Catatan yang sudah kamu arsipkan.';
        } else {
            btn.classList.remove('is-open');
            label.textContent = 'Lihat Arsip';
            subtitle.textContent = 'Semua catatanmu, lengkap dengan waktu dibuat dan terakhir diubah.';
        }

        applyFilters();
    }

</script>
@endsection