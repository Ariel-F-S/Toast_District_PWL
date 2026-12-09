<!-- NAVBAR -->
@php
    $currentUser = auth()->user();
    $homeBrandUrl = url('/');

    if ($currentUser?->role === 'owner') {
        $homeBrandUrl = route('dashboard');
    } elseif ($currentUser?->role === 'kasir') {
        $homeBrandUrl = route('kasir.index');
    }
@endphp

<style>
    .navbar-toast-luxury {
        background-color: rgba(26, 15, 10, 0.94) !important;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid rgba(242, 176, 107, 0.18);
        padding: 14px 0;
        z-index: 1050;
    }

    .navbar-toast-luxury .navbar-brand {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 24px;
        font-weight: 700;
        color: #F8F3EA !important;
        letter-spacing: -0.3px;
    }

    .navbar-toast-luxury .navbar-brand span {
        color: #F2B06B;
    }

    .navbar-toast-luxury .brand-logo-wrap {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #F8F3EA;
        border: 2px solid #F2B06B;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
    }

    .navbar-toast-luxury .brand-logo-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .navbar-toast-luxury .nav-link {
        color: rgba(248, 243, 234, 0.82) !important;
        font-size: 14px;
        font-weight: 500;
        padding: 8px 14px !important;
        margin: 0 4px;
        border-radius: 50px;
        transition: all 0.25s ease;
    }

    .navbar-toast-luxury .nav-link:hover {
        color: #F2B06B !important;
        background: rgba(242, 176, 107, 0.08);
    }

    .navbar-toast-luxury .nav-link.active {
        color: #F2B06B !important;
        font-weight: 700;
        background: rgba(242, 176, 107, 0.14);
    }

    .navbar-toast-luxury .navbar-toggler {
        border-color: rgba(242, 176, 107, 0.45);
        padding: 6px 10px;
    }

    .navbar-toast-luxury .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(242, 176, 107, 0.25);
    }

    .navbar-toast-luxury .btn-nav-amber {
        background: linear-gradient(135deg, #F2B06B, #C87D4B);
        color: #1A0F0A !important;
        border: none;
        border-radius: 50px;
        padding: 9px 22px;
        font-size: 13.5px;
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(200, 125, 75, 0.28);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .navbar-toast-luxury .btn-nav-amber:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(242, 176, 107, 0.38);
    }

    .navbar-toast-luxury .dropdown-menu {
        background-color: #24140C;
        border: 1px solid rgba(242, 176, 107, 0.28);
        border-radius: 16px;
        min-width: 220px;
        padding: 8px;
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.55);
    }

    .navbar-toast-luxury .dropdown-item {
        color: #F8F3EA;
        border-radius: 10px;
        font-size: 13.5px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .navbar-toast-luxury .dropdown-item:hover {
        background-color: rgba(242, 176, 107, 0.14);
        color: #F2B06B;
    }

    .navbar-toast-luxury .dropdown-item.logout-item {
        color: #ff6b6b !important;
    }

    .navbar-toast-luxury .dropdown-item.logout-item:hover {
        background-color: rgba(220, 53, 69, 0.18);
        color: #ff8787 !important;
    }

    .navbar-toast-luxury .dropdown-divider {
        border-color: rgba(248, 243, 234, 0.12);
    }

    .modal-toast-confirm .modal-content {
        background-color: #24140C;
        color: #F8F3EA;
        border: 1px solid rgba(242, 176, 107, 0.35);
        border-radius: 16px;
    }

    .modal-toast-confirm .btn-confirm-logout {
        background: #dc3545;
        color: #ffffff !important;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .modal-toast-confirm .btn-confirm-logout:hover {
        background: #c82333;
        transform: translateY(-1px);
        color: #ffffff !important;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-toast-luxury sticky-top">
    <div class="container">

        <a class="navbar-brand d-inline-flex align-items-center gap-2" href="{{ $homeBrandUrl }}">
            <span class="brand-logo-wrap">
                <img src="{{ asset('images/logo-toast.png') }}" alt="Logo Toast.district">
            </span>
            <span>toast<span>.district</span></span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarToast"
                aria-controls="navbarToast"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarToast">

            <ul class="navbar-nav mx-auto my-2 my-lg-0">
                @auth
                    @if ($currentUser->role === 'owner')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('owner.users.*') ? 'active' : '' }}" href="{{ route('owner.users.index') }}">Kelola User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('owner.menus.*') ? 'active' : '' }}" href="{{ route('owner.menus.index') }}">Kelola Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}" href="{{ route('owner.laporan.index') }}">Laporan</a>
                        </li>

                    @elseif ($currentUser->role === 'kasir')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}" href="{{ route('kasir.index') }}">Kasir POS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}" href="{{ route('pesanan.index') }}">Pesanan Masuk</a>
                        </li>

                    @else
                        <!-- Role Pelanggan -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">Our Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.order') || request()->routeIs('pesanan.create') ? 'active' : '' }}" href="{{ route('pelanggan.order') }}">Pesan Mandiri</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.pesanan') ? 'active' : '' }}" href="{{ route('pelanggan.pesanan') }}">Pesanan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('sponsorship*') ? 'active' : '' }}" href="{{ url('/sponsorship') }}">Sponsorship</a>
                        </li>
                    @endif
                @else
                    <!-- Guest (Belum Login) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">Our Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('sponsorship*') ? 'active' : '' }}" href="{{ url('/sponsorship') }}">Sponsorship</a>
                    </li>
                @endauth
            </ul>

            <!-- AUTH BUTTONS -->
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                @guest
                    <a href="{{ url('/login') }}" class="btn btn-nav-amber">
                        Login/Register
                    </a>
                @endguest

                @auth
                    <div class="dropdown">
                        <button class="btn btn-nav-amber dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ $currentUser->nama ?? $currentUser->name ?? 'Akun' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2">
                                <small class="d-block" style="color: #CBBBA8; font-size: 11px;">Login sebagai</small>
                                <span class="badge rounded-pill text-uppercase mt-1" style="background-color: rgba(242, 176, 107, 0.18); color: #F2B06B; font-size: 10px;">
                                    {{ $currentUser->role }}
                                </span>
                            </li>
                            @if (!in_array($currentUser->role, ['owner', 'kasir'], true))
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('pelanggan.pesanan') }}">
                                        <i class="bi bi-receipt me-2" style="color: #F2B06B;"></i>Pesanan Saya
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <button type="button"
                                        class="dropdown-item py-2 logout-item fw-semibold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#logoutConfirmModal">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>

        </div>
    </div>
</nav>

@auth
    <!-- MODAL KONFIRMASI LOGOUT -->
    <div class="modal fade modal-toast-confirm" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content shadow">
                <div class="modal-header border-0 pb-1">
                    <h6 class="modal-title fw-bold" id="logoutConfirmModalLabel" style="color: #F2B06B;">
                        Konfirmasi Logout
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-1 pb-3" style="color: rgba(248, 243, 234, 0.88); font-size: 13.5px;">
                    Yakin ingin keluar dari akun <strong>{{ $currentUser->nama ?? $currentUser->name ?? 'ini' }}</strong>?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-confirm-logout px-3">
                            Ya, Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endauth