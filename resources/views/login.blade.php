@extends('layouts.app')

@section('content')
    <style>
        .error-message { color: #ff4d4d; font-size: 11px; margin-top: 5px; font-weight: 600; }
        .form-group input.is-invalid { border-bottom-color: #ff4d4d; }
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex; justify-content: center; align-items: center;
            z-index: 99999999 !important; 
            backdrop-filter: blur(4px); font-family: 'Poppins', sans-serif;
        }
        .login-card {
            background: #ffffff; padding: 50px; border-radius: 15px;
            width: 100%; max-width: 380px; position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        .close-link { position: absolute; top: 20px; left: 20px; text-decoration: none; color: #999; font-size: 18px; font-weight: 300; }
        h2 { font-size: 22px; font-weight: 600; margin-bottom: 5px; color: #222; }
        p { font-size: 14px; color: #777; margin-bottom: 30px; }
        .form-group { margin-bottom: 25px; text-align: left; }
        .form-group label { display: block; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; color: #666; }
        .form-group input { width: 100%; padding: 10px 0; border: none; border-bottom: 1px solid #ddd; outline: none; font-size: 14px; background: transparent; }
        .form-group input:focus { border-bottom-color: #FFB6C1; }
        .btn-submit { width: 100%; padding: 12px; background-color: #222; color: #fff; border: none; border-radius: 5px; font-size: 14px; font-weight: 500; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn-submit:hover { background-color: #444; }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
        .footer-text { text-align: center; margin-top: 25px; font-size: 12px; color: #888; }
        .footer-text a { color: #222; text-decoration: none; font-weight: 600; }
        .swal2-container { z-index: 1000000000000000000000000000 !important; }
    </style>

    {{-- Modal Login --}}
    <div id="auth-modal" class="modal-overlay">
        <div class="login-card animate__animated" id="login-card">
            <a href="/" class="close-link">✕</a>
            <h2>Masuk Akun</h2>
            <p>Silakan masuk ke akun TianNote anda.</p>

            <form id="loginForm" action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="email" required>
                    <div class="error-message" id="emailError" style="display:none;"></div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" required>
                    <div class="error-message" id="passwordError" style="display:none;"></div>
                </div>
                <button type="submit" id="btnSubmitLogin" class="btn-submit">Masuk</button>
            </form>

            <div class="footer-text">
                Belum punya akun? <a href="{{ url('/daftar') }}">Daftar sekarang</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const loginForm = document.getElementById('loginForm');
    const btnSubmitLogin = document.getElementById('btnSubmitLogin');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const redirectAfterLogin = "{{ url('/') }}";

    function clearErrors() {
        emailError.style.display = 'none';
        emailError.textContent = '';
        passwordError.style.display = 'none';
        passwordError.textContent = '';
        emailInput.classList.remove('is-invalid');
        passwordInput.classList.remove('is-invalid');
    }

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        if (!emailInput.value.trim() || !passwordInput.value.trim()) {
            if (!emailInput.value.trim()) {
                emailInput.classList.add('is-invalid');
                emailError.textContent = 'Email wajib diisi.';
                emailError.style.display = 'block';
            }
            if (!passwordInput.value.trim()) {
                passwordInput.classList.add('is-invalid');
                passwordError.textContent = 'Password wajib diisi.';
                passwordError.style.display = 'block';
            }
            return;
        }

        const formData = new FormData(loginForm);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            || formData.get('_token');

        btnSubmitLogin.disabled = true;
        btnSubmitLogin.textContent = 'Memproses...';

        fetch(loginForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            redirect: 'manual',
        })
        .then(async (response) => {
            if (response.type === 'opaqueredirect' || response.status === 302 || response.redirected) {
                window.location.href = redirectAfterLogin;
                return;
            }

            if (response.ok) {
                let data = null;
                try { data = await response.json(); } catch (err) { }

                if (data && data.success === false) {
                    throw { status: 401, message: data.message };
                }

                window.location.href = redirectAfterLogin;
                return;
            }

            if (response.status === 422 || response.status === 401) {
                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    throw { status: response.status, message: 'Terjadi kesalahan autentikasi.' };
                }
                throw { status: response.status, data: data };
            }

            throw { status: response.status, message: 'Gagal terhubung ke server.' };
        })
        .catch((err) => {
            btnSubmitLogin.disabled = false;
            btnSubmitLogin.textContent = 'Masuk';

            if (err.data && err.data.errors) {
                const errors = err.data.errors;
                
                if (errors.email) {
                    const msg = errors.email[0].toLowerCase();
                    emailInput.classList.add('is-invalid');
                    emailError.style.display = 'block';
                    
                    if (msg.includes('tidak ditemukan') || msg.includes('ditemukan') || msg.includes('found') || msg.includes('registered')) {
                        emailError.textContent = 'Email tidak ditemukan silahkan daftar';
                    } else {
                        emailError.textContent = errors.email[0];
                    }
                }
                
                if (errors.password) {
                    passwordInput.classList.add('is-invalid');
                    passwordError.textContent = errors.password[0];
                    passwordError.style.display = 'block';
                }
            } else {
                const genericMessage = err.data?.message || err.message || '';
                const lowerMsg = genericMessage.toLowerCase();

                if (lowerMsg.includes('email') || lowerMsg.includes('tidak ditemukan') || lowerMsg.includes('found')) {
                    emailInput.classList.add('is-invalid');
                    emailError.textContent = 'Email tidak ditemukan silahkan daftar';
                    emailError.style.display = 'block';
                } else {
                    passwordInput.classList.add('is-invalid');
                    passwordError.textContent = genericMessage || 'Kata sandi salah.';
                    passwordError.style.display = 'block';
                }
            }
        });
    });
</script>
@endpush
