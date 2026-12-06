@extends('layouts.master')

@section('title', 'Our Menu | Toast.district')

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

    @keyframes menuTitleEntrance {
        0% {
            opacity: 0;
            clip-path: inset(100% 0 0 0);
            transform: translateY(45px) scale(1.04);
        }
        100% {
            opacity: 1;
            clip-path: inset(0 0 0 0);
            transform: translateY(0) scale(1);
        }
    }

    @keyframes menuCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.8); }
        70% { box-shadow: 0 0 0 18px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes menuShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes menuTickerRun {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* =========================================
1. HERO HEADER OUR MENU
       ========================================= */
    .menu-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 68px 0 56px;
        overflow: hidden;
    }

    .menu-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.07) 1px, transparent 1px);
        background-size: 54px 54px;
        transform: rotateX(45deg);
        pointer-events: none;
    }

    .menu-hero-spotlight {
        position: absolute;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.36) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .menu-heading {
        position: relative;
        z-index: 2;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.8rem, 7.5vw, 5.6rem);
        font-weight: 700;
        letter-spacing: 2px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.02;
        animation: menuTitleEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .menu-subtitle {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .menu-kinetic-strip {
        background: linear-gradient(90deg, var(--td-caramel), var(--td-amber), var(--td-caramel));
        color: var(--td-espresso);
        padding: 12px 0;
        overflow: hidden;
        white-space: nowrap;
        font-weight: 900;
        font-size: 12px;
        letter-spacing: 2.4px;
        text-transform: uppercase;
    }

    .menu-kinetic-track {
        display: inline-block;
        animation: menuTickerRun 22s linear infinite;
    }

    /* =========================================
2. KATALOG & KARTU 3D TILT
       ========================================= */
    .menu-catalog-wrap {
        background: var(--td-cream);
        color: var(--td-espresso);
        padding: 72px 0 88px;
        min-height: 75vh;
    }

    .menu-filter-pill {
        background: #EFE4D4;
        border: 1.5px solid #D9C4AA;
        color: var(--td-espresso);
        font-size: 12.5px;
        font-weight: 700;
        padding: 9px 18px;
        border-radius: 50px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.25s ease;
    }

    .menu-filter-pill.active,
    .menu-filter-pill:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .menu-search {
        border: 1.5px solid #E3D3C0;
        border-radius: 50px;
        padding: 12px 20px;
        background: #FFFFFF;
        color: var(--td-espresso);
    }

    .menu-search:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .tilt-menu-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 24px;
        padding: 18px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        overflow: hidden;
        cursor: pointer;
    }

    .tilt-menu-card.is-best-seller-card {
        border: 2px solid #D98A3C;
        background: linear-gradient(180deg, #FFFDF8 0%, #FFF6E8 100%);
        box-shadow: 0 16px 34px rgba(200, 125, 75, 0.16);
    }

    .tilt-menu-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 24px 44px rgba(26, 15, 10, 0.16);
    }

    .card-gloss-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(280px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.28), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
        z-index: 2;
    }

    .tilt-menu-card:hover .card-gloss-sheen {
        opacity: 1;
    }

    .menu-img-stage {
        position: relative;
        background: radial-gradient(circle at center, #FCF6EC 0%, #EFE0CC 100%);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 14px;
        text-align: center;
    }

    .menu-img-stage img {
        width: 100%;
        height: 185px;
        object-fit: contain;
        mix-blend-mode: multiply;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
    }

    .tilt-menu-card:hover .menu-img-stage img {
        transform: scale(1.14) translateY(-8px) rotate(-3deg);
        filter: drop-shadow(0 16px 20px rgba(26, 15, 10, 0.24));
    }

    .menu-img-stage i.placeholder-icon {
        font-size: 72px;
        color: var(--td-caramel);
        padding: 46px 0;
        display: inline-block;
    }

    .badge-sweet-pill {
        background-color: #F5E0D0;
        color: #8B4620;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-salty-pill {
        background-color: #E6E3D3;
        color: #4D5936;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-bestseller-gold {
        background: linear-gradient(135deg, #FFD363 0%, #D9822B 100%);
        color: #1A0F0A;
        font-size: 11px;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(217, 130, 43, 0.35);
    }

    .menu-name {
        font-size: 17px;
        font-weight: 700;
        color: var(--td-espresso);
        margin-top: 8px;
        margin-bottom: 12px;
    }

    .menu-price {
        font-size: 16px;
        font-weight: 800;
        color: var(--td-caramel);
    }

    .btn-buy-pill {
        position: relative;
        z-index: 3;
        background-color: var(--td-espresso);
        color: var(--td-cream) !important;
        border: none;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 16px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background-color 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.25s ease;
    }

    .tilt-menu-card:hover .btn-buy-pill {
        background-color: var(--td-caramel);
        color: var(--td-espresso) !important;
        transform: scale(1.07);
    }

    .btn-explosive-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso) !important;
        font-weight: 800;
        font-size: 14.5px;
        padding: 13px 30px;
        border-radius: 50px;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        animation: menuCtaPulse 2.3s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
    }

    .btn-explosive-cta::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.7), transparent);
        transform: skewX(-25deg);
        animation: menuShineSweep 2.6s infinite;
    }

    .btn-explosive-cta:hover {
        transform: scale(1.05) translateY(-2px);
    }

    .cart-status-pill {
        background: var(--td-espresso);
        color: var(--td-amber);
        border: 1.5px solid rgba(242, 176, 107, 0.5);
        border-radius: 50px;
        padding: 8px 16px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .cart-status-pill:hover {
        color: var(--td-cream);
        border-color: var(--td-amber);
        transform: translateY(-2px);
    }

    .slam-reveal {
        opacity: 1;
        transform: translateY(0) scale(1);
        transition: opacity 0.5s ease, transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .menu-empty {
        display: none;
        color: #7D685A;
    }

    /* MODAL DETAIL PRODUK */
    .toast-modal-content {
        background: #24140C;
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.5);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 28px 56px rgba(0, 0, 0, 0.6);
    }

    .toast-modal-img-wrap {
        background: radial-gradient(circle at center, #3D2316 0%, #1A0F0A 100%);
        padding: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-top: 1px solid rgba(242, 176, 107, 0.15);
        border-bottom: 1px solid rgba(242, 176, 107, 0.15);
        max-height: 290px;
    }

    .toast-modal-img-wrap img {
        max-height: 240px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        filter: drop-shadow(0 16px 24px rgba(0, 0, 0, 0.5));
    }

    .cart-toast-alert {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 2100;
        background: #24140C;
        color: var(--td-cream);
        border: 1.5px solid var(--td-amber);
        border-radius: 18px;
        padding: 14px 18px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
        display: none;
        align-items: center;
        gap: 12px;
        max-width: 360px;
    }

    .cart-toast-alert.show {
        display: flex;
    }

    @media (max-width: 576px) {
        .menu-hero-dark {
            padding: 48px 0 40px;
        }
        .menu-catalog-wrap {
            padding: 48px 0 68px;
        }
    }
</style>

@php
    $checkMenuBestSeller = function ($namaMenu) {
        $n = strtolower($namaMenu ?? '');
        return str_contains($n, 'choco crunchy')
            || str_contains($n, 'tiramisu')
            || (str_contains($n, 'smoke beef') && str_contains($n, 'cheese'));
    };

    $resolveMenuImg = function ($menuItem) {
        if (!$menuItem || empty($menuItem->gambar)) return '';
        return str_starts_with($menuItem->gambar, 'menus/')
            ? asset('storage/' . $menuItem->gambar)
            : asset($menuItem->gambar);
    };

    $orderTargetUrl = auth()->check() ? route('pelanggan.order') : url('/login');
@endphp

<div id="menuPageConfig"
     data-auth="{{ auth()->check() ? '1' : '0' }}"
     data-order-url="{{ $orderTargetUrl }}"
     data-login-url="{{ url('/login') }}">

<!-- HEADER HERO -->
<section class="menu-hero-dark" id="menuHeroDark">
    <div class="menu-hero-grid"></div>
    <div class="menu-hero-spotlight" id="menuHeroSpotlight"></div>
    <div class="container position-relative text-center" style="z-index: 2;">
        <p class="menu-subtitle mb-2">TOAST.DISTRICT SIGNATURE COLLECTION</p>
        <h1 class="menu-heading mb-2">OUR MENU</h1>
        <p class="mb-0" style="color: var(--td-soft-cream); font-size: 14.5px;">
            A little toast, a lot of happiness &mdash; fresh made by order di Kota Kediri.
        </p>
    </div>
</section>

<!-- KINETIC MARQUEE STRIP -->
<div class="menu-kinetic-strip">
    <div class="menu-kinetic-track">
        <span>TOP BEST SELLER: CHOCO CRUNCHY &bull; TIRAMISU &bull; SMOKE BEEF &amp; CHEESE &bull; FRESHLY BAKED IN KEDIRI &bull; </span>
        <span>TOP BEST SELLER: CHOCO CRUNCHY &bull; TIRAMISU &bull; SMOKE BEEF &amp; CHEESE &bull; FRESHLY BAKED IN KEDIRI &bull; </span>
    </div>
</div>

<!-- KATALOG MENU -->
<section class="menu-catalog-wrap">
    <div class="container">

        <!-- SEARCH & INTRO -->
        <div class="row align-items-center mb-4 slam-reveal">
            <div class="col-md-6">
                <h2 class="h3 fw-bold mb-1" style="color: var(--td-espresso);">
                    Find Your Favorite Toast
                </h2>
                <p class="text-muted mb-0" style="font-size: 14px;">
                    Klik kartu atau <strong>Detail</strong>, lalu klik <strong>Pesan Sekarang</strong> untuk langsung masuk ke keranjang.
                </p>
            </div>

            <div class="col-md-6 mt-3 mt-md-0">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3" style="border-color: #E3D3C0;">
                        <i class="bi bi-search" style="color: var(--td-caramel);"></i>
                    </span>
                    <input type="text" id="menuSearch"
                           class="form-control menu-search border-start-0"
                           placeholder="Cari menu favoritmu...">
                </div>
            </div>
        </div>

        <!-- CATEGORY FILTER + RINGKASAN KERANJANG -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5 slam-reveal">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="menu-filter-pill active" data-filter="all">
                    Semua
                </button>
                <button type="button" class="menu-filter-pill" data-filter="bestseller">
                    <i class="bi bi-award-fill"></i> Best Seller
                </button>
                <button type="button" class="menu-filter-pill" data-filter="manis">
                    Sweet Toast
                </button>
                <button type="button" class="menu-filter-pill" data-filter="asin">
                    Salted Toast
                </button>
            </div>

            <a href="{{ $orderTargetUrl }}" class="cart-status-pill" id="menuCartSummary">
                <i class="bi bi-bag-heart-fill"></i>
                <span>Keranjang: <strong id="cartCountBadge">0</strong> item</span>
            </a>
        </div>

        <!-- GRID KHUSUS SAAT FILTER BEST SELLER AKTIF -->
        <div id="bestSellerCombinedSection" class="mb-5" style="display: none;">
            <div class="d-flex align-items-center gap-3 mb-4">
                <h3 class="h4 fw-bold mb-0" style="letter-spacing: 1.5px; color: var(--td-espresso);">
                    <i class="bi bi-award-fill me-1" style="color: #D9822B;"></i> BEST SELLER TOAST
                </h3>
                <div class="flex-grow-1" style="height: 1.5px; background: #E3D3C0;"></div>
            </div>
            <div id="bestSellerCombinedRow" class="row g-4"></div>
        </div>

        <!-- SWEET TOAST -->
        <div class="mb-5 category-section" data-section="manis">
            <div class="d-flex align-items-center gap-3 mb-4 slam-reveal">
                <h3 class="h4 fw-bold mb-0" style="letter-spacing: 1.5px; color: var(--td-espresso);">
                    SWEET TOAST VARIANT
                </h3>
                <div class="flex-grow-1" style="height: 1.5px; background: #E3D3C0;"></div>
            </div>

            <div class="row g-4 category-row">
                @forelse ($menus->where('kategori', 'manis') as $idx => $menu)
                    @php
                        $menuImg = $resolveMenuImg($menu);
                        $isBestSeller = $checkMenuBestSeller($menu->nama_menu);
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-3 slam-reveal menu-item"
                         id="menu-item-{{ $menu->id ?? $idx }}"
                         data-category="{{ $menu->kategori }}"
                         data-bestseller="{{ $isBestSeller ? '1' : '0' }}">
                        <div class="tilt-menu-card js-tilt-card {{ $isBestSeller ? 'is-best-seller-card' : '' }}"
                             data-bs-toggle="modal"
                             data-bs-target="#menuDetailModal"
                             data-id="{{ $menu->id }}"
                             data-name="{{ $menu->nama_menu }}"
                             data-category="Sweet Toast"
                             data-category-class="badge-sweet-pill"
                             data-description="{{ $menu->deskripsi ?? 'Roti panggang hangat dengan topping manis pilihan yang dibuat fresh setiap pesanan.' }}"
                             data-price="Rp{{ number_format($menu->harga, 0, ',', '.') }}"
                             data-price-raw="{{ (int) ($menu->harga ?? 0) }}"
                             data-bestseller="{{ $isBestSeller ? '1' : '0' }}"
                             data-image="{{ $menuImg }}">

                            <div class="card-gloss-sheen"></div>

                            <div>
                                <div class="menu-img-stage">
                                    <span class="badge rounded-pill badge-sweet-pill position-absolute top-0 start-0 m-2">
                                        Sweet Toast
                                    </span>

                                    @if ($isBestSeller)
                                        <span class="badge rounded-pill badge-bestseller-gold position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-award-fill me-1"></i>Best Seller
                                        </span>
                                    @endif

                                    @if ($menuImg)
                                        <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                    @else
                                        <i class="bi bi-cup-hot placeholder-icon"></i>
                                    @endif
                                </div>

                                <h4 class="menu-name">{{ $menu->nama_menu }}</h4>
                            </div>

                            <div class="pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: #EFE5D8 !important;">
                                <div class="menu-price">Rp{{ number_format($menu->harga, 0, ',', '.') }}</div>
                                <button type="button" class="btn-buy-pill">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Belum ada menu Sweet Toast yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SALTED TOAST -->
        <div class="category-section" data-section="asin">
            <div class="d-flex align-items-center gap-3 mb-4 slam-reveal">
                <h3 class="h4 fw-bold mb-0" style="letter-spacing: 1.5px; color: var(--td-espresso);">
                    SALTED TOAST VARIANT
                </h3>
                <div class="flex-grow-1" style="height: 1.5px; background: #E3D3C0;"></div>
            </div>

            <div class="row g-4 category-row">
                @forelse ($menus->where('kategori', 'asin') as $idx => $menu)
                    @php
                        $menuImg = $resolveMenuImg($menu);
                        $isBestSeller = $checkMenuBestSeller($menu->nama_menu);
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-3 slam-reveal menu-item"
                         id="menu-item-{{ $menu->id ?? $idx }}"
                         data-category="{{ $menu->kategori }}"
                         data-bestseller="{{ $isBestSeller ? '1' : '0' }}">
                        <div class="tilt-menu-card js-tilt-card {{ $isBestSeller ? 'is-best-seller-card' : '' }}"
                             data-bs-toggle="modal"
                             data-bs-target="#menuDetailModal"
                             data-id="{{ $menu->id }}"
                             data-name="{{ $menu->nama_menu }}"
                             data-category="Salted Toast"
                             data-category-class="badge-salty-pill"
                             data-description="{{ $menu->deskripsi ?? 'Roti panggang gurih hangat dengan isian melimpah yang dibuat fresh setiap pesanan.' }}"
                             data-price="Rp{{ number_format($menu->harga, 0, ',', '.') }}"
                             data-price-raw="{{ (int) ($menu->harga ?? 0) }}"
                             data-bestseller="{{ $isBestSeller ? '1' : '0' }}"
                             data-image="{{ $menuImg }}">

                            <div class="card-gloss-sheen"></div>

                            <div>
                                <div class="menu-img-stage">
                                    <span class="badge rounded-pill badge-salty-pill position-absolute top-0 start-0 m-2">
                                        Salted Toast
                                    </span>

                                    @if ($isBestSeller)
                                        <span class="badge rounded-pill badge-bestseller-gold position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-award-fill me-1"></i>Best Seller
                                        </span>
                                    @endif

                                    @if ($menuImg)
                                        <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                    @else
                                        <i class="bi bi-egg-fried placeholder-icon"></i>
                                    @endif
                                </div>

                                <h4 class="menu-name">{{ $menu->nama_menu }}</h4>
                            </div>

                            <div class="pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: #EFE5D8 !important;">
                                <div class="menu-price">Rp{{ number_format($menu->harga, 0, ',', '.') }}</div>
                                <button type="button" class="btn-buy-pill">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Belum ada menu Salted Toast yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="text-center mt-5 pt-4 slam-reveal">
            <p class="menu-subtitle mb-1">
                MADE WITH LOVE, SERVED WITH HAPPINESS.
            </p>
            <h4 class="h5 fw-bold mb-4" style="color: var(--td-espresso);">
                Thank you for choosing Toast.district!
            </h4>
            <a href="{{ $orderTargetUrl }}" class="btn-explosive-cta">
                <i class="bi bi-bag-heart-fill"></i> Pesan Sekarang
            </a>
        </div>

        <p id="emptyMessage" class="menu-empty text-center mt-5">
            Menu yang kamu cari belum ditemukan.
        </p>

    </div>
</section>

<!-- MODAL DETAIL PRODUK -->
<div class="modal fade" id="menuDetailModal" tabindex="-1" aria-labelledby="menuDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content toast-modal-content">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <span id="modalMenuCategory" class="badge rounded-pill badge-sweet-pill px-3 py-2">Sweet Toast</span>
                    <span id="modalBestSellerBadge" class="badge rounded-pill badge-bestseller-gold px-3 py-2 d-none">
                        <i class="bi bi-award-fill me-1"></i>Best Seller
                    </span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="toast-modal-img-wrap mt-2">
                <img id="modalMenuImage" src="" alt="Menu Image">
            </div>
            <div class="modal-body p-4">
                <h4 id="modalMenuName" class="fw-bold text-white mb-2">Nama Menu</h4>
                <p id="modalMenuDescription" class="mb-4" style="color: var(--td-soft-cream); line-height: 1.7; font-size: 14px;">
                    Deskripsi menu lengkap.
                </p>
                <div class="pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: rgba(248, 243, 234, 0.14) !important;">
                    <div>
                        <small class="d-block" style="color: var(--td-soft-cream);">Harga</small>
                        <span id="modalMenuPrice" class="menu-price" style="color: var(--td-amber); font-size: 1.3rem;">Rp10.000</span>
                    </div>
                </div>

                <div class="mt-4 d-grid">
                    <button type="button" id="modalOrderBtn" class="btn-explosive-cta py-3">
                        <i class="bi bi-bag-heart-fill"></i> Pesan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NOTIFIKASI MASUK KERANJANG -->
<div class="cart-toast-alert" id="cartToastAlert" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill fs-5" style="color: var(--td-amber);"></i>
    <div>
        <div class="fw-bold small" id="cartToastTitle">Ditambahkan ke keranjang</div>
        <small style="color: var(--td-soft-cream);" id="cartToastSub">Mengarahkan ke halaman pesanan...</small>
    </div>
</div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const CART_STORAGE_KEY = 'toast_district_cart';
        const pageConfig = document.getElementById('menuPageConfig');
        const isAuthenticated = pageConfig ? pageConfig.dataset.auth === '1' : false;
        const orderPageUrl = pageConfig ? pageConfig.dataset.orderUrl : '/login';
        const loginPageUrl = pageConfig ? pageConfig.dataset.loginUrl : '/login';

        let selectedMenuData = null;

        function readCart() {
            try {
                const raw = localStorage.getItem(CART_STORAGE_KEY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        function writeCart(items) {
            try {
                localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
            } catch (e) {}
            updateCartBadge(items);
        }

        function updateCartBadge(items) {
            const list = Array.isArray(items) ? items : readCart();
            const totalQty = list.reduce(function (sum, item) {
                return sum + (parseInt(item.qty, 10) || 1);
            }, 0);
            const badgeEl = document.getElementById('cartCountBadge');
            if (badgeEl) {
                badgeEl.textContent = String(totalQty);
            }
        }

        function addMenuToCart(menuObj) {
            if (!menuObj || !menuObj.name) return;
            const cart = readCart();
            const existingIndex = cart.findIndex(function (item) {
                return (menuObj.id && String(item.id) === String(menuObj.id)) ||
                    (!menuObj.id && item.name === menuObj.name);
            });

            if (existingIndex >= 0) {
                cart[existingIndex].qty = (parseInt(cart[existingIndex].qty, 10) || 1) + 1;
            } else {
                cart.push({
                    id: menuObj.id || null,
                    name: menuObj.name,
                    price: parseInt(menuObj.price, 10) || 0,
                    image: menuObj.image || '',
                    qty: 1
                });
            }

            writeCart(cart);
        }

        function showCartToast(menuName) {
            const toastEl = document.getElementById('cartToastAlert');
            const titleEl = document.getElementById('cartToastTitle');
            const subEl = document.getElementById('cartToastSub');
            if (!toastEl) return;

            if (titleEl) titleEl.textContent = menuName + ' masuk keranjang';
            if (subEl) {
                subEl.textContent = isAuthenticated
                    ? 'Membuka halaman pesanan...'
                    : 'Silakan login untuk melanjutkan pesanan...';
            }
            toastEl.classList.add('show');
        }

        updateCartBadge();

        // 1. Hero Spotlight
        const heroEl = document.getElementById('menuHeroDark');
        const spotlightEl = document.getElementById('menuHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = (e.clientX - rect.left) + 'px';
                spotlightEl.style.top = (e.clientY - rect.top) + 'px';
            });
        }

        // 2. 3D Tilt Cards
        function bindTiltEffect(container) {
            container.querySelectorAll('.js-tilt-card').forEach(function (card) {
                if (card.dataset.tiltBound === '1') return;
                card.dataset.tiltBound = '1';

                card.addEventListener('mousemove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const rotY = ((x / rect.width) - 0.5) * 14;
                    const rotX = -((y / rect.height) - 0.5) * 14;

                    card.style.setProperty('--gx', x + 'px');
                    card.style.setProperty('--gy', y + 'px');
                    card.style.transform = 'perspective(900px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) translateY(-6px)';
                });

                card.addEventListener('mouseleave', function () {
                    card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
                });
            });
        }

        bindTiltEffect(document);

        // 3. Search & Filter
        const searchInput = document.getElementById('menuSearch');
        const filterButtons = document.querySelectorAll('.menu-filter-pill');
        const menuItems = Array.from(document.querySelectorAll('.menu-item'));
        const categorySections = document.querySelectorAll('.category-section');
        const bestSellerSection = document.getElementById('bestSellerCombinedSection');
        const bestSellerRow = document.getElementById('bestSellerCombinedRow');
        const emptyMessage = document.getElementById('emptyMessage');

        let activeFilter = 'all';

        function renderBestSellerCombined(keyword) {
            if (!bestSellerSection || !bestSellerRow) return 0;

            bestSellerRow.innerHTML = '';
            let matchedCount = 0;

            menuItems.forEach(function (item) {
                const isBestSeller = item.dataset.bestseller === '1';
                if (!isBestSeller) return;

                const nameEl = item.querySelector('.menu-name');
                const name = nameEl ? nameEl.textContent.toLowerCase() : '';
                if (keyword && !name.includes(keyword)) return;

                const cloneCol = document.createElement('div');
                cloneCol.className = 'col-12 col-sm-6 col-lg-4';
                cloneCol.innerHTML = item.firstElementChild.outerHTML;
                bestSellerRow.appendChild(cloneCol);
                matchedCount++;
            });

            bindTiltEffect(bestSellerRow);
            bestSellerSection.style.display = matchedCount > 0 ? '' : 'none';
            return matchedCount;
        }

        function filterMenu() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            if (activeFilter === 'bestseller') {
                categorySections.forEach(function (section) {
                    section.style.display = 'none';
                });
                visibleCount = renderBestSellerCombined(keyword);
            } else {
                if (bestSellerSection) bestSellerSection.style.display = 'none';

                menuItems.forEach(function (item) {
                    const nameEl = item.querySelector('.menu-name');
                    const name = nameEl ? nameEl.textContent.toLowerCase() : '';
                    const category = item.dataset.category;

                    const matchesSearch = !keyword || name.includes(keyword);
                    const matchesCategory = activeFilter === 'all' || category === activeFilter;

                    if (matchesSearch && matchesCategory) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                categorySections.forEach(function (section) {
                    const hasVisibleItem = Array.from(section.querySelectorAll('.menu-item')).some(function (el) {
                        return el.style.display !== 'none';
                    });
                    section.style.display = hasVisibleItem ? '' : 'none';
                });
            }

            if (emptyMessage) {
                emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterMenu);
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                filterButtons.forEach(function (btn) {
                    btn.classList.remove('active');
                });
                this.classList.add('active');
                activeFilter = this.dataset.filter;
                filterMenu();
            });
        });

        // 4. Modal Detail & Tambah ke Keranjang Saat Klik "Pesan Sekarang"
        const menuDetailModal = document.getElementById('menuDetailModal');
        const modalOrderBtn = document.getElementById('modalOrderBtn');

        function populateModalFromCard(card) {
            if (!card) return;
            const id = card.getAttribute('data-id') || '';
            const name = card.getAttribute('data-name') || '';
            const category = card.getAttribute('data-category') || '';
            const categoryClass = card.getAttribute('data-category-class') || 'badge-sweet-pill';
            const description = card.getAttribute('data-description') || '';
            const price = card.getAttribute('data-price') || '';
            const priceRaw = parseInt(card.getAttribute('data-price-raw') || '0', 10) || 0;
            const isBestSeller = card.getAttribute('data-bestseller') === '1';
            const image = card.getAttribute('data-image') || '';

            selectedMenuData = {
                id: id,
                name: name,
                price: priceRaw,
                image: image
            };

            document.getElementById('modalMenuName').textContent = name;
            document.getElementById('modalMenuDescription').textContent = description;
            document.getElementById('modalMenuPrice').textContent = price;

            const catBadge = document.getElementById('modalMenuCategory');
            catBadge.textContent = category;
            catBadge.className = 'badge rounded-pill px-3 py-2 ' + categoryClass;

            const bestSellerBadge = document.getElementById('modalBestSellerBadge');
            if (isBestSeller) {
                bestSellerBadge.classList.remove('d-none');
            } else {
                bestSellerBadge.classList.add('d-none');
            }

            const imgEl = document.getElementById('modalMenuImage');
            if (image) {
                imgEl.src = image;
                imgEl.alt = name;
                imgEl.style.display = 'inline-block';
            } else {
                imgEl.style.display = 'none';
            }
        }

        if (menuDetailModal) {
            menuDetailModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                const card = trigger ? trigger.closest('.tilt-menu-card') : null;
                populateModalFromCard(card);
            });
        }

        if (modalOrderBtn) {
            modalOrderBtn.addEventListener('click', function () {
                if (!selectedMenuData || !selectedMenuData.name) {
                    window.location.href = orderPageUrl;
                    return;
                }

                addMenuToCart(selectedMenuData);
                showCartToast(selectedMenuData.name);

                const separator = orderPageUrl.indexOf('?') >= 0 ? '&' : '?';
                const targetUrl = isAuthenticated
                    ? orderPageUrl + separator + 'selected_menu=' + encodeURIComponent(selectedMenuData.id || selectedMenuData.name)
                    : loginPageUrl;

                setTimeout(function () {
                    window.location.href = targetUrl;
                }, 450);
            });
        }
    });
</script>

@endsection