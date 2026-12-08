@extends('layouts.master')

@section('title', 'Masuk & Daftar | Toast.district')

@section('content')
<style>
    :root {
        --td-espresso: #1A0F0A;
        --td-roast: #2C1B12;
        --td-caramel: #C87D4B;
        --td-amber: #F2B06B;
        --td-cream: #F8F3EA;
        --td-soft-cream: #CBBBA8;
    }

    body {
        background-color: var(--td-espresso) !important;
        color: var(--td-cream);
    }

    @keyframes authCardSlideIn {
        0% {
            opacity: 0;
            transform: translateY(24px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes authCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes authShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes toastLogoFloat {
        0%, 100% {
            transform: translateY(0px) rotate(-2deg);
        }
        50% {
            transform: translateY(-6px) rotate(2deg);
        }
    }

    .auth-wrapper {
        position: relative;
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 46px 15px 66px;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        overflow: hidden;
    }

    .auth-bg-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .auth-bg-spotlight {
        position: absolute;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.3) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .auth-card {
        position: relative;
        z-index: 2;
        width: 860px;
        max-width: 100%;
        min-height: 575px;
        background: var(--td-cream);
        border-radius: 30px;
        box-shadow: 0 26px 60px rgba(0, 0, 0, 0.45);
        border: 1.5px solid rgba(242, 176, 107, 0.35);
        overflow: hidden;
        animation: authCardSlideIn 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    /* FORM BOX (LOGIN & REGISTER) */
    .form-box {
        position: absolute;
        right: 0;
        width: 50%;
        height: 100%;
        background: var(--td-cream);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--td-espresso);
        padding: 40px;
        z-index: 1;
        transition: 0.6s ease-in-out 1.1s, visibility 0s 1s;
    }

    .auth-card.active .form-box {
        right: 50%;
    }

    .form-box.register {
        visibility: hidden;
    }

    .auth-card.active .form-box.register {
        visibility: visible;
    }

    .auth-card.active .form-box.login {
        visibility: hidden;
    }

    .form-box form {
        width: 100%;
    }

    .form-box h2 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 6px;
        color: var(--td-espresso);
        text-align: center;
    }

    .form-subtitle {
        font-size: 13px;
        color: #6F5D4F;
        text-align: center;
        margin-bottom: 22px;
    }

    .auth-alert-box {
        font-size: 12px;
        font-weight: 600;
    }

    .auth-remember-row {
        font-size: 12.5px;
    }

    .auth-remember-label {
        color: #6F5D4F;
    }

    /* INPUT DENGAN IKON DI KANAN */
    .input-box {
        position: relative;
        margin: 14px 0;
    }

    .input-box input {
        width: 100%;
        padding: 12px 44px 12px 18px;
        background: #FFFFFF;
        border-radius: 12px;
        border: 1.5px solid #E3D3C0;
        outline: none;
        font-size: 13.5px;
        color: var(--td-espresso);
        font-weight: 500;
        transition: 0.25s ease;
    }

    .input-box input::placeholder {
        color: #8F7B6C;
        font-weight: 400;
    }

    .input-box input:focus {
        background: #FFFFFF;
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 3px rgba(200, 125, 75, 0.18);
    }

    .input-box i {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        color: var(--td-caramel);
        pointer-events: none;
    }

    .btn-auth-submit {
        position: relative;
        overflow: hidden;
        width: 100%;
        height: 46px;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        border-radius: 50px;
        box-shadow: 0 8px 20px rgba(200, 125, 75, 0.28);
        border: none;
        cursor: pointer;
        font-size: 14.5px;
        color: var(--td-espresso);
        font-weight: 800;
        letter-spacing: 0.3px;
        animation: authCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        margin-top: 6px;
    }

    .btn-auth-submit::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: authShineSweep 2.8s infinite;
    }

    .btn-auth-submit:hover {
        transform: translateY(-2px) scale(1.02);
    }

    /* PANEL MELENGKUNG YANG MELEBAR PENUH SAAT TRANSISI (CURVED TOGGLE BOX) */
    .toggle-box {
        position: absolute;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .toggle-box::before {
        content: '';
        position: absolute;
        left: -250%;
        width: 300%;
        height: 100%;
        background: radial-gradient(circle at 65% 30%, #442718 0%, #24140C 60%, var(--td-espresso) 100%);
        border-radius: 150px;
        z-index: 2;
        transition: 1.6s ease-in-out;
    }

    .auth-card.active .toggle-box::before {
        left: 50%;
    }

    .toggle-panel {
        position: absolute;
        width: 50%;
        height: 100%;
        color: var(--td-cream);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 0 36px;
        z-index: 3;
        pointer-events: auto;
        transition: 0.6s ease-in-out;
    }

    .toggle-panel.toggle-left {
        left: 0;
        transition-delay: 1.1s;
    }

    .auth-card.active .toggle-panel.toggle-left {
        left: -50%;
        transition-delay: 0.5s;
    }

    .toggle-panel.toggle-right {
        right: -50%;
        transition-delay: 0.5s;
    }

    .auth-card.active .toggle-panel.toggle-right {
        right: 0;
        transition-delay: 1.1s;
    }

    /* LOGO USAHA TOAST.DISTRICT */
    .toast-logo-badge {
        width: 92px;
        height: 92px;
        border-radius: 24px;
        background: #FFF8EE;
        border: 2.5px solid var(--td-amber);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.42);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        margin: 0 auto 14px auto;
        overflow: hidden;
        animation: toastLogoFloat 3.6s ease-in-out infinite;
    }

    .toast-logo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .toggle-brand-pill {
        background-color: rgba(242, 176, 107, 0.16);
        border: 1px solid rgba(242, 176, 107, 0.4);
        color: var(--td-amber);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .toggle-panel h2 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 32px;
        font-weight: 700;
        color: #FFF8EE;
        margin-bottom: 10px;
    }

    .toggle-panel p {
        font-size: 13.5px;
        color: var(--td-soft-cream);
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .btn-toggle-outline {
        width: 160px;
        height: 44px;
        background: transparent;
        border: 2px solid var(--td-amber);
        border-radius: 50px;
        color: var(--td-amber);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-toggle-outline:hover {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border-color: var(--td-caramel);
        transform: scale(1.04);
    }

    /* RESPONSIVE MOBILE */
    @media screen and (max-width: 768px) {
        .auth-card {
            min-height: 720px;
        }
        .form-box {
            bottom: 0;
            width: 100%;
            height: 67%;
            padding: 24px 22px;
        }
        .auth-card.active .form-box {
            right: 0;
            bottom: 33%;
        }
        .toggle-box::before {
            left: 0;
            top: -267%;
            width: 100%;
            height: 300%;
            border-radius: 20vw;
        }
        .auth-card.active .toggle-box::before {
            left: 0;
            top: 67%;
        }
        .auth-card.active .toggle-panel.toggle-left {
            left: 0;
            top: -33%;
        }
        .toggle-panel {
            width: 100%;
            height: 33%;
            padding: 0 20px;
        }
        .toggle-panel.toggle-left {
            top: 0;
        }
        .toggle-panel.toggle-right {
            right: 0;
            bottom: -33%;
        }
        .auth-card.active .toggle-panel.toggle-right {
            bottom: 0;
        }
        .toast-logo-badge {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            padding: 5px;
            margin-bottom: 6px;
        }
        .toggle-panel h2 {
            font-size: 21px;
            margin-bottom: 2px;
        }
        .toggle-panel p {
            margin-bottom: 8px;
            font-size: 11.5px;
            line-height: 1.35;
        }
        .btn-toggle-outline {
            width: 135px;
            height: 36px;
            font-size: 12.5px;
        }
    }
</style>

@php
    $startRegister = ($isRegister ?? false) || old('nama') !== null || old('no_hp') !== null;
@endphp

<div class="auth-wrapper" id="authWrapper">
    <div class="auth-bg-grid"></div>
    <div class="auth-bg-spotlight" id="authBgSpotlight"></div>

    <div class="auth-card {{ $startRegister ? 'active' : '' }}" id="authCard">

        <!-- FORM LOGIN (Sisi Kanan saat Default) -->
        <div class="form-box login">
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <h2>Login</h2>
                <p class="form-subtitle">Masuk ke akun Toast.district kamu</p>

                @if ($errors->any() && !$startRegister)
                    <div class="alert alert-danger py-2 px-3 rounded-3 mb-2 auth-alert-box">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="input-box">
                    <input type="email" name="email" value="{{ !$startRegister ? old('email') : '' }}" placeholder="Email" required autofocus>
                    <i class="bi bi-envelope-fill"></i>
                </div>

                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="bi bi-lock-fill"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 px-1 auth-remember-row">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label auth-remember-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-auth-submit">Login</button>
            </form>
        </div>

        <!-- FORM REGISTER (Sisi Kiri saat Active) -->
        <div class="form-box register">
            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <h2>Registration</h2>
                <p class="form-subtitle">Daftar akun pelanggan Toast.district</p>

                @if ($errors->any() && $startRegister)
                    <div class="alert alert-danger py-2 px-3 rounded-3 mb-2 auth-alert-box">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="input-box my-2">
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap" required>
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="input-box my-2">
                    <input type="email" name="email" value="{{ $startRegister ? old('email') : '' }}" placeholder="Email" required>
                    <i class="bi bi-envelope-fill"></i>
                </div>

                <div class="input-box my-2">
                    <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Indonesi Merdeka ......." required>
                    <i class="bi bi-geo-alt"></i>
                </div>
                                    
                 <div class="input-box my-2">
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Nomor WhatsApp (08...)" required>
                    <i class="bi bi-whatsapp"></i>
                </div>

                <div class="input-box my-2">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="bi bi-lock-fill"></i>
                </div>

                <div class="input-box my-2">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <button type="submit" class="btn-auth-submit">Register</button>
            </form>
        </div>

        <!-- PANEL SLIDER MELENGKUNG (CURVED OVERLAY) -->
        <div class="toggle-box">
            <!-- Muncul saat mode Login (di sisi Kiri) -->
            <div class="toggle-panel toggle-left">
                <div class="toast-logo-badge" style="width: 92px; height: 92px; border-radius: 24px; background: #FFF8EE; border: 2.5px solid #F2B06B; display: flex; align-items: center; justify-content: center; padding: 8px; margin: 0 auto 14px auto; overflow: hidden;">
                    <img src="{{ asset('images/logo-toast.png') }}"
                         alt="Logo Toast.district"
                         class="toast-logo-img"
                         style="width: 100%; height: 100%; object-fit: contain; display: block;">
                </div>
                <span class="badge rounded-pill mb-2 px-3 py-1 toggle-brand-pill">
                    toast.district
                </span>
                <h2>Hello, Welcome!</h2>
                <p>Belum punya akun? Yuk daftar dulu untuk pesan toast favoritmu.</p>
                <button type="button" class="btn-toggle-outline" id="registerToggleBtn">Register</button>
            </div>

            <!-- Muncul saat mode Register (di sisi Kanan) -->
            <div class="toggle-panel toggle-right">
                <div class="toast-logo-badge" style="width: 92px; height: 92px; border-radius: 24px; background: #FFF8EE; border: 2.5px solid #F2B06B; display: flex; align-items: center; justify-content: center; padding: 8px; margin: 0 auto 14px auto; overflow: hidden;">
                    <img src="{{ asset('images/logo-toast.png') }}"
                         alt="Logo Toast.district"
                         class="toast-logo-img"
                         style="width: 100%; height: 100%; object-fit: contain; display: block;">
                </div>
                <span class="badge rounded-pill mb-2 px-3 py-1 toggle-brand-pill">
                    toast.district
                </span>
                <h2>Welcome Back!</h2>
                <p>Sudah punya akun? Langsung masuk untuk lanjut memesan.</p>
                <button type="button" class="btn-toggle-outline" id="loginToggleBtn">Login</button>
            </div>
        </div>

    </div>
</div>

<script>
    const authCard = document.getElementById('authCard');
    const registerToggleBtn = document.getElementById('registerToggleBtn');
    const loginToggleBtn = document.getElementById('loginToggleBtn');

    registerToggleBtn?.addEventListener('click', () => {
        authCard.classList.add('active');
        window.history.replaceState({}, '', '{{ url("/register") }}');
    });

    loginToggleBtn?.addEventListener('click', () => {
        authCard.classList.remove('active');
        window.history.replaceState({}, '', '{{ url("/login") }}');
    });

    document.addEventListener('DOMContentLoaded', function () {
        const wrapperEl = document.getElementById('authWrapper');
        const spotlightEl = document.getElementById('authBgSpotlight');
        if (wrapperEl && spotlightEl) {
            wrapperEl.addEventListener('mousemove', function (e) {
                const rect = wrapperEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }
    });
</script>
@endsection