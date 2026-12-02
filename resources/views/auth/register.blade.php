@extends('layouts.master')

@section('title', 'Register | Toast.district')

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

    @keyframes authCardEntrance {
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
        padding: 56px 0 76px;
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
        background: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.35);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 26px 60px rgba(0, 0, 0, 0.45);
        animation: authCardEntrance 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .auth-side-brand {
        position: relative;
        background: radial-gradient(circle at 30% 20%, #3E2315 0%, #20120B 70%, #160C07 100%);
        color: var(--td-cream);
        padding: 48px 38px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        border-right: 1px solid rgba(242, 176, 107, 0.18);
    }

    /* BADGE LOGO USAHA TOAST.DISTRICT */
    .toast-logo-badge {
        width: 86px;
        height: 86px;
        border-radius: 22px;
        background: #FFF8EE;
        border: 2.5px solid var(--td-amber);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.42);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        margin-bottom: 18px;
        overflow: hidden;
        animation: toastLogoFloat 3.6s ease-in-out infinite;
    }

    .toast-logo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .auth-brand-kicker {
        color: var(--td-amber);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
    }

    .auth-brand-logo {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 28px;
        font-weight: 700;
        color: #FFF8EE;
        letter-spacing: 0.5px;
    }

    .auth-brand-logo span {
        color: var(--td-amber);
    }

    .auth-brand-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-weight: 700;
        color: #FFF8EE;
    }

    .auth-brand-desc {
        font-size: 13.5px;
        color: var(--td-soft-cream);
        line-height: 1.75;
    }

    .auth-brand-footer {
        padding-top: 16px;
        border-top: 1px solid rgba(242, 176, 107, 0.18);
        color: var(--td-amber);
        font-size: 12px;
        font-weight: 600;
    }

    .auth-form-side {
        padding: 44px 42px;
        background: var(--td-cream);
        color: var(--td-espresso);
    }

    .auth-form-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-weight: 700;
        color: var(--td-espresso);
    }

    .auth-form-subtitle {
        color: #6F5D4F;
        font-size: 13.5px;
    }

    .auth-field-label {
        font-size: 13px;
        font-weight: 700;
        color: var(--td-espresso);
    }

    .toast-input {
        background-color: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--td-espresso);
    }

    .toast-input:focus {
        background-color: #FFFFFF;
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .btn-toggle-pass {
        background-color: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-left: none;
        border-radius: 0 12px 12px 0;
        color: #6F5D4F;
        padding: 0 13px;
        transition: color 0.2s ease, background-color 0.2s ease;
    }

    .btn-toggle-pass:hover {
        background-color: #EFE4D4;
        color: var(--td-espresso);
    }

    .btn-auth-amber {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 800;
        width: 100%;
        cursor: pointer;
        animation: authCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-auth-amber::after {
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

    .btn-auth-amber:hover {
        transform: translateY(-2px) scale(1.02);
    }

    .auth-login-text {
        font-size: 13px;
        color: #6F5D4F;
    }

    .auth-login-link {
        font-weight: 800;
        color: var(--td-caramel);
        text-decoration: none;
    }

    .auth-login-link:hover {
        color: var(--td-espresso);
        text-decoration: underline;
    }

    @media (max-width: 576px) {
        .auth-form-side {
            padding: 32px 24px;
        }
    }
</style>

<section class="auth-wrapper" id="authWrapper">
    <div class="auth-bg-grid"></div>
    <div class="auth-bg-spotlight" id="authBgSpotlight"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="auth-card">
                    <div class="row g-0">
                        <!-- Sisi Kiri Branding -->
                        <div class="col-md-5 d-none d-md-block">
                            <div class="auth-side-brand">
                                <div>
                                    <div class="toast-logo-badge" style="width: 86px; height: 86px; border-radius: 22px; background: #FFF8EE; border: 2.5px solid #F2B06B; display: flex; align-items: center; justify-content: center; padding: 8px; margin-bottom: 18px; overflow: hidden;">
                                        <img src="{{ asset('images/logo-toast.png') }}"
                                             alt="Logo Toast.district"
                                             class="toast-logo-img"
                                             style="width: 100%; height: 100%; object-fit: contain; display: block;">
                                    </div>
                                    <p class="auth-brand-kicker mb-2">NEW MEMBER REGISTRATION</p>
                                    <div class="auth-brand-logo">
                                        toast<span>.district</span>
                                    </div>
                                    <h5 class="mt-4 auth-brand-heading">Buat Akun Pelanggan</h5>
                                    <p class="mt-2 auth-brand-desc">
                                        Nikmati kemudahan pesan roti toast untuk pick-up maupun delivery, serta pemesanan jumlah besar untuk acara spesialmu.
                                    </p>
                                </div>

                                <div class="auth-brand-footer">
                                    Sudah terdaftar? Gunakan email dan password untuk masuk.
                                </div>
                            </div>
                        </div>

                        <!-- Sisi Kanan Form -->
                        <div class="col-md-7">
                            <div class="auth-form-side">
                                <!-- Logo khusus tampilan Mobile (karena panel kiri tersembunyi di layar kecil) -->
                                <div class="d-flex d-md-none align-items-center gap-3 mb-3 pb-3" style="border-bottom: 1px solid #E3D3C0;">
                                    <div style="width: 52px; height: 52px; border-radius: 14px; background: #1A0F0A; border: 2px solid #F2B06B; display: flex; align-items: center; justify-content: center; padding: 5px; flex-shrink: 0;">
                                        <img src="{{ asset('images/logo-toast.png') }}"
                                             alt="Logo Toast.district"
                                             style="width: 100%; height: 100%; object-fit: contain; display: block;">
                                    </div>
                                    <div>
                                        <div style="font-family: Georgia, serif; font-size: 20px; font-weight: 700; color: #1A0F0A; line-height: 1.1;">
                                            toast<span style="color: #C87D4B;">.district</span>
                                        </div>
                                        <small style="color: #6F5D4F; font-size: 11.5px;">Freshly Toasted Everyday</small>
                                    </div>
                                </div>

                                <h3 class="auth-form-title mb-1">Daftar Akun Baru</h3>
                                <p class="auth-form-subtitle mb-4">Lengkapi data diri di bawah ini untuk mulai memesan.</p>

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm small">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <form action="{{ url('/register') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="nama" class="form-label auth-field-label">Nama Lengkap</label>
                                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                            class="form-control toast-input" placeholder="Masukkan nama lengkap" required autofocus>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-sm-6">
                                            <label for="email" class="form-label auth-field-label">Email</label>
                                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                                class="form-control toast-input" placeholder="nama@email.com" required>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="no_hp" class="form-label auth-field-label">No. HP / WhatsApp</label>
                                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                                class="form-control toast-input" placeholder="08xxxxxxxxxx" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="alamat" class="form-label auth-field-label">Alamat Pengiriman</label>
                                        <textarea id="alamat" name="alamat" rows="2"
                                            class="form-control toast-input" placeholder="Alamat lengkap (untuk kebutuhan delivery)" required>{{ old('alamat') }}</textarea>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-sm-6">
                                            <label for="password" class="form-label auth-field-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" id="password" name="password"
                                                    class="form-control toast-input border-end-0" placeholder="Minimal 6 karakter" required>
                                                <button type="button" class="btn btn-toggle-pass"
                                                    onclick="togglePass('password', this)" aria-label="Tampilkan atau sembunyikan password">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="password_confirmation" class="form-label auth-field-label">Ulangi Password</label>
                                            <div class="input-group">
                                                <input type="password" id="password_confirmation" name="password_confirmation"
                                                    class="form-control toast-input border-end-0" placeholder="Konfirmasi password" required>
                                                <button type="button" class="btn btn-toggle-pass"
                                                    onclick="togglePass('password_confirmation', this)" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-auth-amber mb-3">
                                        Daftar Sekarang
                                    </button>

                                    <p class="text-center auth-login-text mb-0">
                                        Sudah punya akun?
                                        <a href="{{ url('/login') }}" class="auth-login-link">Login di sini</a>
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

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