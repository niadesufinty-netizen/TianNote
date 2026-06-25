@extends('layouts.app')
@section('content')
    <style>
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(4px);
            font-family: 'Poppins', sans-serif;
        }

        .register-card {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 380px;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            max-height: 95vh;
            overflow-y: auto;
        }

        .close-link {
            position: absolute;
            top: 20px; left: 20px;
            text-decoration: none;
            color: #999;
            font-size: 18px;
        }

        h2 { font-size: 20px; font-weight: 600; margin-bottom: 5px; color: #222; }
        p { font-size: 13px; color: #777; margin-bottom: 20px; }

        /* ===== PESAN ERROR DI ATAS FORM ===== */
        .alert-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #FFF0F0;
            border: 1px solid #FFD6D6;
            color: #C0392B;
            font-size: 12px;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .alert-box svg { width: 16px; height: 16px; stroke: #C0392B; flex-shrink: 0; margin-top: 1px; }
        .alert-box a { color: #C0392B; font-weight: 700; text-decoration: underline; }

        .form-group {
            margin-bottom: 12px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 2px;
        }

        .form-group input {
            width: 100%;
            padding: 6px 0;
            border: none;
            border-bottom: 1px solid #ddd;
            outline: none;
            font-size: 13px;
            background: transparent;
        }

        .form-group small {
            font-size: 10px;
            color: #999;
            display: block;
            margin-top: 4px;
        }

        .custom-file-upload {
            border: 1px dashed #ccc;
            display: inline-block;
            padding: 8px;
            cursor: pointer;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-radius: 5px;
            margin-top: 5px;
        }

        .eye-icon {
            position: absolute;
            right: 0; bottom: 8px;
            cursor: pointer; color: #ccc; font-size: 14px;
        }

        .btn-submit {
            width: 100%; padding: 10px;
            background-color: #222; color: #fff;
            border: none; border-radius: 5px;
            font-size: 14px; font-weight: 500;
            cursor: pointer; margin-top: 10px; transition: 0.3s;
        }

        .btn-submit:hover { background-color: #444; }

        .divider {
            text-align: center; margin: 15px 0;
            position: relative; font-size: 11px; color: #bbb;
        }

        .divider::before, .divider::after {
            content: ""; position: absolute;
            top: 50%; width: 35%; height: 1px; background: #eee;
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .footer-text { text-align: center; margin-top: 15px; font-size: 11px; color: #888; }
        .footer-text a { color: #222; text-decoration: none; font-weight: 600; }
    </style>

    <div class="modal-overlay">
        <div class="register-card">
            <a href="{{ url('/') }}" class="close-link">✕</a>
            <h2>Daftar Akun</h2>
            <p>Masukkan data diri Anda.</p>

            {{-- ===== PESAN ERROR EMAIL SUDAH TERDAFTAR (tampil di atas form) ===== --}}
            @if ($errors->has('email'))
                <div class="alert-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>
                        {{ $errors->first('email') }}
                        Email ini sudah terdaftar, silakan <a href="{{ url('/login') }}">masuk</a> ke akunmu.
                    </span>
                </div>
            @endif

            @if ($errors->has('foto_profil'))
                <div class="alert-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>{{ $errors->first('foto_profil') }} Pastikan file berformat JPG, PNG, atau JPEG (maks 2MB).</span>
                </div>
            @endif

<form id="regForm" action="{{ url('/daftar') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" id="emailInput" value="{{ old('email') }}" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        {{-- Kita kasih minlength="8" supaya otomatis divalidasi browser --}}
        <input type="password" name="password" id="passInput" minlength="8" required>
        <small>Buat kata sandi baru minimal 8 digit</small>

        <span class="eye-icon" onclick="togglePass()" id="eyeLogo">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
        </span>
    </div>

    <div class="form-group">
        <label>Foto Profil (Opsional)</label>
        <label for="file-upload" class="custom-file-upload">
            <span id="file-name">Upload Foto</span>
            <small>png, jpg, jpeg max 2mb</small>
        </label>
        <input id="file-upload" type="file" name="foto_profil" style="display:none;" onchange="updateFileName(this)">
    </div>

    {{-- Gunakan type="submit" agar langsung terkirim oleh browser --}}
    <button type="submit" class="btn-submit">Daftar</button>
</form>
            <div class="divider">atau</div>

            <div class="footer-text">
                Sudah punya akun? <a href="{{ url('/login') }}">Masuk</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function togglePass() {
        const x = document.getElementById("passInput");
        const eyeContainer = document.getElementById("eyeLogo");
        const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
        const eyeClose = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

        if (x.type === "password") {
            x.type = "text";
            eyeContainer.innerHTML = eyeClose;
        } else {
            x.type = "password";
            eyeContainer.innerHTML = eyeOpen;
        }
    }

    function updateFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById("file-name").innerText = input.files[0].name;
        }
    }
</script>
@endpush