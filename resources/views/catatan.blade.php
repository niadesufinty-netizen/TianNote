@extends('layouts.app')

@section('title', 'Catatan - TianNote')

@push('styles')
<style>

:root {
    --page-bg: #F7F4EF;
    --paper-bg: #FFFFFF;
    --paper-line: #EDE8DF;
    --margin-line: #D0C9BC;
    --txt: #3A3A3A;
    --ttl: #2F2F2F;
    --accent: #C9A227;
    --soft: #EFE6CC;
    --tbg: #FFFFFF;
}
[data-tema="romantis"] {
    --page-bg:#FFF0F2; --paper-bg:#FFF5F5; --paper-line:#FFD6D9;
    --margin-line:#FFAAB3; --txt:#4A1620; --ttl:#9F1239;
    --accent:#E11D48; --soft:#FFE0E6; --tbg:#FFF0F2;
}
[data-tema="bunga"] {
    --page-bg:#FFF5FD; --paper-bg:#FFFDFE; --paper-line:#F3D9EE;
    --margin-line:#E4B5D8; --txt:#5B2A4F; --ttl:#9D4E8F;
    --accent:#C77DBE; --soft:#F3D9EE; --tbg:#FFF8FD;
}
[data-tema="laut"] {
    --page-bg:#F0FDFC; --paper-bg:#FFFFFF; --paper-line:#C9EDEE;
    --margin-line:#99DCE0; --txt:#134E4A; --ttl:#0F766E;
    --accent:#2A9D8F; --soft:#CCFBF1; --tbg:#F0FDFC;
}
[data-tema="senja"] {
    --page-bg:#FFF7F0; --paper-bg:#FFFCF8; --paper-line:#FBD9B8;
    --margin-line:#F5BCA0; --txt:#5A3520; --ttl:#C2521B;
    --accent:#E07A3F; --soft:#FCE6D4; --tbg:#FFF7F0;
}
[data-tema="malam"] {
    --page-bg:#141824; --paper-bg:#1B2030; --paper-line:#252D42;
    --margin-line:#3A4260; --txt:#D0D7EE; --ttl:#A5B4FC;
    --accent:#7C8CF8; --soft:#252D42; --tbg:#1F2636;
}

*, *::before, *::after { box-sizing: border-box; }
[contenteditable]:focus { outline: none; }

.editor-wrap {
    background: var(--page-bg);
    padding: 10px 0 24px;
    font-family: 'Segoe UI', system-ui, sans-serif;
    transition: background .35s;
}

/* === TOPBAR === */
.editor-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 0 12px;
    margin-bottom: 12px;
    flex-wrap: nowrap;
}
.save-indicator {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    color: var(--txt);
    opacity: .6;
    white-space: nowrap;
    flex-shrink: 0;
    transition: opacity .3s;
}
.save-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #22C55E;
    flex-shrink: 0;
    transition: background .3s;
}
.save-dot.saving { background: var(--accent); }
.save-dot.error  { background: #EF4444; }
.topbar-right {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.btn-delete {
    border: none;
    background: none;
    color: #EF4444;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    padding: 4px 0;
    white-space: nowrap;
}

.theme-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
    opacity: .5;
    color: var(--txt);
    padding: 0 12px;
    margin-bottom: 6px;
}
.theme-palette-row {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    scrollbar-width: none;
    padding: 2px 12px 10px;
}
.theme-palette-row::-webkit-scrollbar { display: none; }
.theme-swatch-card {
    cursor: pointer;
    border-radius: 11px;
    border: 2.5px solid transparent;
    transition: .2s;
    flex-shrink: 0;
    width: 40px; height: 40px;
    overflow: hidden;
}
.theme-swatch-card.active {
    border-color: var(--accent);
    transform: scale(1.08);
}
.theme-swatch-card .preview {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
}
.swatch-basic    { background: linear-gradient(135deg,#FFF 50%,#E3DCCB 50%); }
.swatch-romantis { background: linear-gradient(135deg,#FFF5F5 50%,#E11D48 50%); }
.swatch-bunga    { background: linear-gradient(135deg,#FFFDFE 50%,#C77DBE 50%); }
.swatch-laut     { background: linear-gradient(135deg,#FFF 50%,#2A9D8F 50%); }
.swatch-senja    { background: linear-gradient(135deg,#FFFCF8 50%,#E07A3F 50%); }
.swatch-malam    { background: linear-gradient(135deg,#1B2030 50%,#7C8CF8 50%); }

.toolbar-sticky-zone {
    position: sticky;
    top: 0;
    z-index: 50;
    background: var(--page-bg);
    padding: 0 8px 8px;
    transition: background .35s;
}
.toolbar {
    background: var(--tbg);
    border-radius: 14px;
    padding: 7px 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    transition: background .35s;
}

/* Baris dalam toolbar */
.tb-row {
    display: flex;
    align-items: center;
    gap: 2px;
    overflow-x: auto;
    scrollbar-width: none;
    flex-wrap: nowrap;
}
.tb-row::-webkit-scrollbar { display: none; }
.tb-row + .tb-row {
    margin-top: 6px;
    padding-top: 6px;
    border-top: 1px solid var(--soft);
}

.tb-btn {
    border: none;
    background: transparent;
    color: var(--txt);
    border-radius: 7px;
    width: 30px; height: 28px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: inherit;
    transition: background .15s, color .15s;
    padding: 0;
}
.tb-btn:active, .tb-btn.active {
    background: var(--accent);
    color: #fff;
}
.toolbar select {
    border: none;
    background: transparent;
    color: var(--txt);
    border-radius: 7px;
    padding: 3px 5px;
    font-size: 11px;
    cursor: pointer;
    font-family: inherit;
    flex-shrink: 0;
    max-width: 72px;
}
#fontSelect { max-width: 92px; }
.tb-sep {
    width: 1px; height: 16px;
    background: var(--soft);
    flex-shrink: 0;
    margin: 0 2px;
}

.color-swatches {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 2px 0;
    flex-wrap: nowrap;
}
.color-dot {
    width: 20px; height: 20px;
    border-radius: 50%;
    border: 2px solid rgba(0,0,0,.1);
    cursor: pointer;
    flex-shrink: 0;
    position: relative;
    padding: 0;
    transition: transform .15s;
}
.color-dot:active { transform: scale(1.2); }
.color-dot.active { border-color: var(--accent); box-shadow: 0 0 0 2px var(--soft); }
.color-dot.active::after {
    content: '✓';
    position: absolute; top:50%; left:50%;
    transform: translate(-50%,-50%);
    font-size: 10px; font-weight: 900;
    color:#fff; text-shadow:0 0 2px rgba(0,0,0,.6);
}
/* Upload foto */
.tb-btn-upload { position: relative; overflow: hidden; }
.tb-btn-upload input[type="file"] {
    position: absolute; inset: 0; opacity: 0;
    cursor: pointer; width: 100%; height: 100%;
}
.upload-badge {
    font-size: 10px; font-weight: 700;
    color: var(--ttl);
    background: var(--soft);
    padding: 3px 9px; border-radius: 999px;
    margin-left: 4px;
    opacity: 0; transition: opacity .25s;
    white-space: nowrap; flex-shrink: 0;
}
.upload-badge.show { opacity: 1; }

.notebook-paper {
    --line-h: 34px;
    background: var(--paper-bg);
    position: relative;
    border-radius: 18px;
    box-shadow: 0 6px 28px rgba(0,0,0,.08);
    padding: 24px 16px 40px 36px;
    min-height: 420px;
    margin: 0 8px 12px;
    transition: background .35s;
}
.notebook-paper::before {
    content: '';
    position: absolute; top: 0; bottom: 0; left: 22px;
    width: 1.5px;
    background: var(--margin-line);
    opacity: .6;
    border-radius: 2px;
}

.title-input {
    color: var(--ttl);
    border: none;
    border-bottom: 1.5px dashed var(--soft);
    padding-bottom: 10px;
    margin-bottom: 18px;
    font-size: 1.35rem;
    font-weight: 800;
    line-height: 1.3;
    width: 100%;
    background: transparent;
    transition: color .35s, border-color .35s;
}
.title-input:focus { border-bottom-style: solid; border-bottom-color: var(--accent); }
.title-input:empty::before { content: attr(data-placeholder); opacity: .35; font-style: italic; }

.body-input {
    color: var(--txt);
    font-size: 1rem;
    line-height: var(--line-h);
    background-image: repeating-linear-gradient(
        to bottom,
        transparent 0px, transparent calc(var(--line-h) - 2px),
        var(--paper-line) calc(var(--line-h) - 2px), var(--paper-line) var(--line-h)
    );
    background-attachment: local;
    min-height: 260px;
    transition: color .35s;
}
.body-input:empty::before { content: attr(data-placeholder); opacity: .35; font-style: italic; }
.body-input p, .body-input div, .body-input li,
.body-input h1, .body-input h2, .body-input h3 { line-height: var(--line-h); margin: 0; }
.body-input ul, .body-input ol { margin: 0; padding-left: 22px; }
.body-input img {
    max-width: 100%; height: auto;
    border-radius: 10px; margin: 6px 0;
    display: block;
    box-shadow: 0 4px 14px rgba(0,0,0,.1);
}

.meta-info {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 6px;
    padding: 0 12px;
    margin-top: 10px;
}
.meta-badge {
    background: var(--soft);
    color: var(--ttl);
    font-weight: 700;
    font-size: 11px;
    padding: 4px 12px;
    border-radius: 999px;
}
.footer-hint {
    text-align: center;
    font-size: 11px;
    margin-top: 8px;
    font-style: italic;
    opacity: .4;
    color: var(--txt);
}

@media (min-width: 768px) {
    .editor-wrap { padding: 20px 20px 32px; }

    .editor-topbar { padding: 0; }
    .theme-label   { padding: 0; }
    .theme-palette-row { padding: 2px 0 12px; }

    .toolbar-sticky-zone { padding: 0 0 10px; }

    .notebook-paper {
        padding: 48px 36px 52px 64px;
        margin: 0 0 14px;
        border-radius: 22px;
    }
    .notebook-paper::before { left: 42px; }

    .title-input { font-size: 2rem; }
    .body-input  { font-size: 1.05rem; }

    .tb-btn { width: 36px; height: 32px; font-size: 14px; }
    .toolbar select { font-size: 13px; max-width: 100px; }
    #fontSelect { max-width: 120px; }
    .color-dot { width: 22px; height: 22px; }

    .theme-swatch-card { width: 60px; height: 60px; }

    .toolbar { display: flex; align-items: center; gap: 4px; }
    .tb-row  { flex-shrink: 0; }
    .tb-row + .tb-row {
        margin-top: 0; padding-top: 0;
        border-top: none; border-left: 1px solid var(--soft);
        padding-left: 6px; margin-left: 2px;
    }
}
</style>
@endpush

@section('content')
<div class="editor-wrap" id="editorWrap">

    {{-- TOPBAR --}}
    <div class="editor-topbar">
        <div class="save-indicator">
            <div class="save-dot" id="saveDot"></div>
            <span id="saveIndicator">Belum disimpan</span>
        </div>
        <div class="topbar-right">
            @if($note)
            <button id="btnDelete" class="btn-delete">Hapus</button>
            @endif
        </div>
    </div>

    {{-- TEMA --}}
    <div class="theme-label">Tema</div>
    <div class="theme-palette-row">
        <div class="theme-swatch-card" data-theme-name="basic">
            <div class="preview swatch-basic"></div>
        </div>
        <div class="theme-swatch-card" data-theme-name="romantis">
            <div class="preview swatch-romantis"></div>
        </div>
        <div class="theme-swatch-card" data-theme-name="bunga">
            <div class="preview swatch-bunga"></div>
        </div>
        <div class="theme-swatch-card" data-theme-name="laut">
            <div class="preview swatch-laut"></div>
        </div>
        <div class="theme-swatch-card" data-theme-name="senja">
            <div class="preview swatch-senja"></div>
        </div>
        <div class="theme-swatch-card" data-theme-name="malam">
            <div class="preview swatch-malam"></div>
        </div>
    </div>

    {{-- TOOLBAR --}}
    <div class="toolbar-sticky-zone" id="toolbarStickyZone">
        <div class="toolbar">

            {{-- Baris 1: format --}}
            <div class="tb-row">
                <select id="headingSelect">
                    <option value="P">Paragraf</option>
                    <option value="H1">H1</option>
                    <option value="H2">H2</option>
                    <option value="H3">H3</option>
                </select>
                <select id="fontSelect">
                    <option value="">Font</option>
                    <option value="'Segoe UI',sans-serif">Standar</option>
                    <option value="'Georgia',serif">Georgia</option>
                    <option value="'Times New Roman',serif">Times</option>
                    <option value="'Courier New',monospace">Courier</option>
                    <option value="'Comic Sans MS',cursive">Comic</option>
                </select>
                <div class="tb-sep"></div>
                <button class="tb-btn" data-cmd="bold"      style="font-weight:900">B</button>
                <button class="tb-btn" data-cmd="italic"    style="font-style:italic">I</button>
                <button class="tb-btn" data-cmd="underline" style="text-decoration:underline">U</button>
                <div class="tb-sep"></div>
                <button class="tb-btn" data-cmd="justifyLeft">⯇≡</button>
                <button class="tb-btn" data-cmd="justifyCenter">≡≡</button>
                <button class="tb-btn" data-cmd="justifyRight">≡⯈</button>
                <div class="tb-sep"></div>
                <button class="tb-btn" data-cmd="insertUnorderedList">•≡</button>
                <button class="tb-btn" data-cmd="insertOrderedList" style="font-size:10px">1.≡</button>
                <label class="tb-btn tb-btn-upload" title="Sisipkan Foto">
                    🖼
                    <input type="file" id="imageUploadInput" accept="image/png,image/jpeg,image/jpg,image/gif,image/webp">
                </label>
                <button class="tb-btn" data-cmd="removeFormat" style="font-size:10px">✕F</button>
                <span class="upload-badge" id="uploadProgressBadge">Mengunggah...</span>
            </div>

            {{-- Baris 2: warna --}}
            <div class="tb-row">
                <button class="tb-btn" data-cmd="undo" title="Undo (Ctrl+Z)" style="font-size:15px;">↩</button>
                <button class="tb-btn" data-cmd="redo" title="Redo (Ctrl+Y)" style="font-size:15px;">↪</button>
                <div class="tb-sep"></div>
                <div class="color-swatches" id="colorSwatches">
                    <button type="button" class="color-dot active" data-color="#3A3A3A" style="background:#3A3A3A"></button>
                    <button type="button" class="color-dot" data-color="#E11D48" style="background:#E11D48"></button>
                    <button type="button" class="color-dot" data-color="#E07A3F" style="background:#E07A3F"></button>
                    <button type="button" class="color-dot" data-color="#C9A227" style="background:#C9A227"></button>
                    <button type="button" class="color-dot" data-color="#2A9D8F" style="background:#2A9D8F"></button>
                    <button type="button" class="color-dot" data-color="#3B82F6" style="background:#3B82F6"></button>
                    <button type="button" class="color-dot" data-color="#7C8CF8" style="background:#7C8CF8"></button>
                    <button type="button" class="color-dot" data-color="#C77DBE" style="background:#C77DBE"></button>
                </div>
            </div>

        </div>
    </div>

    {{-- PAPER --}}
    <div class="notebook-paper" id="notebookPaper">
        <h1 id="noteTitle"
            contenteditable="true"
            class="title-input"
            data-placeholder="Judul Catatan...">{{ $note->judul ?? '' }}</h1>
        <div id="noteBody"
             contenteditable="true"
             class="body-input"
             data-placeholder="Mulai menulis di sini...">{!! $note->isi ?? '' !!}</div>
    </div>

    {{-- META --}}
    <div class="meta-info">
        @if($note)
<span class="meta-badge">
    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
    </svg>
    {{ $note->created_at->translatedFormat('d M Y H:i') }}
</span>

<span class="meta-badge" id="metaUpdated">
    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
    </svg>
    {{ $note->updated_at->format('H:i') }}
</span>        @else
            <span class="meta-badge" id="metaUpdated">Catatan baru</span>
        @endif
    </div>
    <p class="footer-hint">Ketuk teks untuk mulai menulis · tersimpan otomatis</p>

</div>
@endsection

@push('scripts')
<script>
(function () {
    const noteId     = @json($note->id ?? null);
    const initTema   = @json($note->tema ?? 'basic');
    const uploadUrl  = @json(route('catatan.upload'));

    const titleEl     = document.getElementById('noteTitle');
    const bodyEl      = document.getElementById('noteBody');
    const indicator   = document.getElementById('saveIndicator');
    const saveDot     = document.getElementById('saveDot');
    const metaUp      = document.getElementById('metaUpdated');
    const paper       = document.getElementById('notebookPaper');
    const wrap        = document.getElementById('editorWrap');
    const btnDel      = document.getElementById('btnDelete');
    const imgInput    = document.getElementById('imageUploadInput');
    const uploadBadge = document.getElementById('uploadProgressBadge');
    const csrf        = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let currentId   = noteId;
    let currentTema = initTema;

    /* ===== TEMA ===== */
    function applyTheme(nama) {
        [paper, wrap, document.body].forEach(el => el.removeAttribute('data-tema'));
        if (nama !== 'basic') {
            [paper, wrap, document.body].forEach(el => el.setAttribute('data-tema', nama));
        }
        document.querySelectorAll('.theme-swatch-card').forEach(c =>
            c.classList.toggle('active', c.dataset.themeName === nama)
        );
        currentTema = nama;
    }
    applyTheme(currentTema);
    document.querySelectorAll('.theme-swatch-card').forEach(card =>
        card.addEventListener('click', () => { applyTheme(card.dataset.themeName); scheduleSave(); })
    );

    /* ===== SIMPAN ===== */
    let saveTimer = null;
    function scheduleSave() {
        indicator.textContent = 'Menyimpan...';
        indicator.style.opacity = '1';
        saveDot.className = 'save-dot saving';
        clearTimeout(saveTimer);
        saveTimer = setTimeout(doSave, 700);
    }
    async function doSave() {
        const payload = {
            judul: titleEl.innerText.trim(),
            isi: bodyEl.innerHTML,
            tema: currentTema,
        };
        try {
            const url    = currentId ? '/catatan/' + currentId : '/catatan';
            const method = currentId ? 'PUT' : 'POST';
            const res    = await fetch(url, {
                method,
                headers: { 'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json' },
                body: JSON.stringify(payload),
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            if (data.success) {
                if (!currentId && data.id) {
                    currentId = data.id;
                    try { window.history.replaceState({}, '', '/catatan/' + currentId); } catch {}
                    if (btnDel) btnDel.style.display = 'inline-block';
                }
                if (metaUp) metaUp.textContent = '✏️ ' + (data.updated_at || '');
                indicator.textContent = 'Tersimpan';
                saveDot.className = 'save-dot';
            } else throw new Error('Gagal');
        } catch (err) {
            console.error(err);
            indicator.textContent = 'Gagal menyimpan';
            saveDot.className = 'save-dot error';
        }
        setTimeout(() => { indicator.style.opacity = '.6'; }, 1000);
    }
    titleEl.addEventListener('input', scheduleSave);
    bodyEl.addEventListener('input', scheduleSave);

    if (btnDel) {
        btnDel.addEventListener('click', async () => {
            if (!confirm('Hapus catatan ini? Tidak bisa dibatalkan.')) return;
            try {
                const res  = await fetch('/catatan/' + currentId, {
                    method:'DELETE',
                    headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'},
                });
                const data = await res.json();
                if (data.success) window.location.href = '/riwayat';
                else alert('Gagal menghapus catatan.');
            } catch { alert('Terjadi kesalahan.'); }
        });
    }

    let savedRange = null;
    function saveSelection() {
        const sel = window.getSelection();
        if (sel.rangeCount > 0) {
            const r = sel.getRangeAt(0);
            if (bodyEl.contains(r.commonAncestorContainer)) savedRange = r.cloneRange();
        }
    }
    function restoreSelection() {
        if (savedRange) {
            const sel = window.getSelection();
            sel.removeAllRanges(); sel.addRange(savedRange);
        } else {
            bodyEl.focus();
            const r = document.createRange();
            r.selectNodeContents(bodyEl); r.collapse(false);
            const sel = window.getSelection();
            sel.removeAllRanges(); sel.addRange(r);
        }
    }
    bodyEl.addEventListener('mouseup', saveSelection);
    bodyEl.addEventListener('keyup',   saveSelection);
    bodyEl.addEventListener('focus',   saveSelection);

    function applyFormat(cmd, value) {
        bodyEl.focus(); restoreSelection();
        try { document.execCommand(cmd, false, value ?? null); } catch {}
        saveSelection(); scheduleSave(); updateToolbarState();
    }

    document.querySelectorAll('.tb-btn[data-cmd]').forEach(btn =>
        btn.addEventListener('mousedown', e => { e.preventDefault(); applyFormat(btn.dataset.cmd); })
    );
    const toggleCmds = ['bold','italic','underline','insertUnorderedList','insertOrderedList',
                         'justifyLeft','justifyCenter','justifyRight'];
    function updateToolbarState() {
        toggleCmds.forEach(cmd => {
            const btn = document.querySelector('.tb-btn[data-cmd="' + cmd + '"]');
            if (!btn) return;
            let active = false;
            try { active = document.queryCommandState(cmd); } catch {}
            btn.classList.toggle('active', active);
        });
    }
    ['keyup','mouseup','focus','input'].forEach(ev => bodyEl.addEventListener(ev, updateToolbarState));
    document.addEventListener('selectionchange', () => {
        const sel = window.getSelection();
        if (sel.rangeCount > 0 && bodyEl.contains(sel.getRangeAt(0).commonAncestorContainer))
            updateToolbarState();
    });

    const headSel = document.getElementById('headingSelect');
    headSel.addEventListener('mousedown', saveSelection);
    headSel.addEventListener('change', e => applyFormat('formatBlock', e.target.value));

    const fontSel = document.getElementById('fontSelect');
    fontSel.addEventListener('mousedown', saveSelection);
    fontSel.addEventListener('change', e => {
        const fv = e.target.value;
        if (!fv) return;

        bodyEl.focus(); restoreSelection();
        const sel = window.getSelection(); if (!sel.rangeCount) return;
        const range = sel.getRangeAt(0);

        if (range.collapsed) {
            const span = document.createElement('span');
            span.style.fontFamily = fv;
            span.appendChild(document.createTextNode('\u200B'));
            range.insertNode(span);
            const nr = document.createRange();
            nr.setStart(span.firstChild, 1);
            nr.setEnd(span.firstChild, 1);
            sel.removeAllRanges(); sel.addRange(nr);
            savedRange = nr.cloneRange();
        } else {
            const fragment = range.extractContents();

            // Rekursif bungkus semua text node dalam fragment
            function wrapTextNodes(node, fontFamily) {
                if (node.nodeType === Node.TEXT_NODE) {
                    if (node.textContent.length === 0) return node;
                    const s = document.createElement('span');
                    s.style.fontFamily = fontFamily;
                    s.appendChild(node.cloneNode());
                    return s;
                }
                const clone = node.cloneNode(false);
                node.childNodes.forEach(child => {
                    clone.appendChild(wrapTextNodes(child, fontFamily));
                });
                return clone;
            }

            const wrappedFragment = document.createDocumentFragment();
            fragment.childNodes.forEach(child => {
                wrappedFragment.appendChild(wrapTextNodes(child, fv));
            });

            range.insertNode(wrappedFragment);
            scheduleSave();
        }
        scheduleSave();
    });

    const colorDots = document.querySelectorAll('.color-dot[data-color]');
    function setActiveColor(hex) {
        colorDots.forEach(d => {
            d.classList.toggle('active', d.dataset.color.toLowerCase() === (hex||'').toLowerCase());
        });
    }
    colorDots.forEach(d => {
        d.addEventListener('mousedown', e => { e.preventDefault(); saveSelection(); });
        d.addEventListener('click', () => { applyFormat('foreColor', d.dataset.color); setActiveColor(d.dataset.color); });
    });

    imgInput.addEventListener('mousedown', saveSelection);
    imgInput.addEventListener('change', async e => {
        const file = e.target.files?.[0]; if (!file) return;
        if (!['image/png','image/jpeg','image/jpg','image/gif','image/webp'].includes(file.type)) {
            alert('Format tidak didukung.'); imgInput.value = ''; return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran maksimal 5 MB.'); imgInput.value = ''; return;
        }
        uploadBadge.textContent = 'Mengunggah...';
        uploadBadge.classList.add('show');
        const fd = new FormData();
        fd.append('image', file);
        if (currentId) fd.append('note_id', currentId);
        try {
            const res  = await fetch(uploadUrl, {
                method:'POST',
                headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'},
                body: fd,
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            if (data.success && data.url) {
                insertImg(data.url);
                uploadBadge.textContent = 'Foto disisipkan';
                scheduleSave();
            } else uploadBadge.textContent = 'Gagal';
        } catch (err) {
            console.error(err);
            uploadBadge.textContent = 'Gagal mengunggah';
        }
        setTimeout(() => uploadBadge.classList.remove('show'), 1800);
        imgInput.value = '';
    });
    function insertImg(url) {
        bodyEl.focus(); restoreSelection();
        const img = document.createElement('img');
        img.src = url; img.alt = 'Foto catatan';
        const sel = window.getSelection();
        if (sel.rangeCount > 0 && bodyEl.contains(sel.getRangeAt(0).commonAncestorContainer)) {
            const r = sel.getRangeAt(0);
            r.deleteContents(); r.insertNode(img);
            r.setStartAfter(img); r.collapse(true);
            sel.removeAllRanges(); sel.addRange(r);
            savedRange = r.cloneRange();
        } else bodyEl.appendChild(img);
    }

})();
</script>
@endpush