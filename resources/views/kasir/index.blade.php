@extends('layouts.master')

@section('title', 'Kasir(POS) | Toast.district')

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

    @keyframes kasirHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes kasirCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes kasirShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes fadeSlideInPos {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================================
       1. HEADER DARK LUXURY
       ========================================= */
    .kasir-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 46px 0 38px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .kasir-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .kasir-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .kasir-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.1rem, 4.5vw, 3.2rem);
        font-weight: 700;
        letter-spacing: 2px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: kasirHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .kasir-subtitle {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .btn-kasir-amber {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso) !important;
        border: none;
        border-radius: 50px;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    }

    .btn-kasir-amber:hover {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 10px 22px rgba(242, 176, 107, 0.32);
    }

    /* =========================================
       2. WORKSPACE POS
       ========================================= */
    .kasir-page {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 78vh;
        padding: 46px 0 76px;
    }

    .kasir-panel {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .kasir-filter-btn {
        border: 1.5px solid #D9C4AA;
        color: var(--td-espresso);
        background: #EFE4D4;
        border-radius: 50px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .kasir-filter-btn:hover,
    .kasir-filter-btn.active {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .kasir-search {
        border: 1.5px solid #E3D3C0;
        border-radius: 50px;
        padding: 10px 18px;
        background: #FFFFFF;
        color: var(--td-espresso);
    }

    .kasir-search:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .pos-menu-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .pos-menu-card:hover:not(.is-sold-out) {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.13);
    }

    .pos-menu-card.is-sold-out {
        opacity: 0.68;
        background: #F5EFE6;
    }

    .pos-gloss-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(240px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.25), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
        z-index: 2;
    }

    .pos-menu-card:hover:not(.is-sold-out) .pos-gloss-sheen {
        opacity: 1;
    }

    .pos-menu-visual {
        aspect-ratio: 4 / 3;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at center, #FCF6EC 0%, #EFE0CC 100%);
        padding: 14px;
        border-bottom: 1px solid #EFE4D4;
        overflow: hidden;
    }

    .pos-menu-visual img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        mix-blend-mode: multiply;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .pos-menu-card:hover:not(.is-sold-out) .pos-menu-visual img {
        transform: scale(1.1) translateY(-4px) rotate(-2deg);
    }

    .pos-menu-visual i {
        font-size: 56px;
        color: var(--td-caramel);
    }

    .badge-sweet {
        background: #F5E0D0;
        color: #8B4620;
        font-size: 11px;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        font-weight: 800;
        padding: 5px 10px;
        border-radius: 30px;
    }

    .badge-salted {
        background: #E6E3D3;
        color: #4D5936;
        font-size: 11px;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        font-weight: 800;
        padding: 5px 10px;
        border-radius: 30px;
    }

    .pos-menu-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--td-espresso);
        margin: 10px 0 6px;
    }

    .pos-menu-price {
        font-size: 17px;
        font-weight: 800;
        color: var(--td-caramel);
    }

    .btn-pos-add {
        position: relative;
        z-index: 3;
        background: var(--td-espresso);
        color: var(--td-cream);
        border: none;
        border-radius: 50px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .pos-menu-card:hover:not(.is-sold-out) .btn-pos-add,
    .btn-pos-add:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        transform: scale(1.03);
    }

    .btn-pos-add:disabled {
        background: #C8BDB0;
        color: #5A4E45;
        cursor: not-allowed;
        transform: none;
    }

    .inline-pos-warning {
        display: none;
        background: #FDF2EE;
        border: 1px solid #E7B9A8;
        color: #9A3F26;
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 12.5px;
        font-weight: 600;
        margin-top: 12px;
        align-items: center;
        gap: 8px;
        animation: fadeSlideInPos 0.2s ease-out;
    }

    .inline-pos-warning.show {
        display: flex;
    }

    .cart-box {
        border-top: 1px solid #E8DAC8;
        border-bottom: 1px solid #E8DAC8;
        max-height: 290px;
        overflow-y: auto;
        padding: 10px 0;
        margin: 14px 0;
    }

    .cart-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px dashed #E6DCD0;
    }

    .cart-row:last-child {
        border-bottom: none;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1.5px solid #C8B49B;
        background: #EFE4D4;
        color: var(--td-espresso);
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .qty-input-pos {
        width: 52px;
        height: 28px;
        border-radius: 8px;
        border: 1.5px solid #CBBBA8;
        background: #FFFFFF;
        color: var(--td-espresso);
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        padding: 0 4px;
    }

    .qty-input-pos:focus {
        outline: none;
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.15rem rgba(200, 125, 75, 0.2);
    }

    .form-control-toast,
    .form-select-toast {
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        background: #FFFFFF;
        color: var(--td-espresso);
        padding: 9px 12px;
    }

    .form-control-toast:focus,
    .form-select-toast:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .payment-toggle-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .payment-option-btn {
        border: 1.5px solid #D9C4AA;
        background: #EFE4D4;
        color: var(--td-espresso);
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payment-option-btn.active {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .qris-note-card {
        background: #FCF6EC;
        border: 1.5px dashed var(--td-caramel);
        border-radius: 14px;
        padding: 11px 13px;
        margin: 10px 0 16px;
        font-size: 12.5px;
        color: var(--td-espresso);
    }

    .change-card {
        background: #F5ECE0;
        border: 1.5px solid #E3D3C0;
        border-radius: 14px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 12px 0 16px;
    }

    .btn-checkout-toast {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 12px 18px;
        font-weight: 800;
        font-size: 14px;
        width: 100%;
        cursor: pointer;
        animation: kasirCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-checkout-toast::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: kasirShineSweep 2.8s infinite;
    }

    .btn-checkout-toast:hover:not(:disabled) {
        transform: translateY(-2px) scale(1.02);
    }

    .btn-checkout-toast:disabled {
        background: #D6C8B8;
        color: #7D6C5E;
        cursor: not-allowed;
        animation: none;
        transform: none;
    }

    .btn-checkout-toast:disabled::after {
        display: none;
    }
</style>

{{-- HEADER HERO --}}
<section class="kasir-hero-dark" id="kasirHeroDark">
    <div class="kasir-hero-grid"></div>
    <div class="kasir-hero-spotlight" id="kasirHeroSpotlight"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <p class="kasir-subtitle mb-2">TOAST.DISTRICT POINT OF SALE</p>
                <h1 class="kasir-heading mb-1">KASIR</h1>
                <p class="mb-0" style="color: var(--td-soft-cream); font-size: 14px;">
                    Kelola pesanan di tempat, pilih metode bayar tunai atau QRIS, dan perbarui stok otomatis.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('owner.menus.index') }}" class="btn-kasir-amber">
                        <i class="bi bi-box-seam"></i> Kelola Stok
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="kasir-page"
         data-has-errors="{{ $errors->any() ? '1' : '0' }}"
         data-kasir-url="{{ route('kasir.index') }}">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 align-items-start">

            {{-- KOLOM KIRI: KATALOG MENU --}}
            <div class="col-lg-8">
                <div class="kasir-panel">
                    <div class="row g-3 align-items-center mb-4">
                        <div class="col-md-5">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="kasir-filter-btn active" data-filter="all">All</button>
                                <button type="button" class="kasir-filter-btn" data-filter="manis">Sweet</button>
                                <button type="button" class="kasir-filter-btn" data-filter="asin">Salted</button>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3" style="border-color:#E3D3C0;">
                                    <i class="bi bi-search" style="color: var(--td-caramel);"></i>
                                </span>
                                <input type="text" id="posSearch" class="form-control kasir-search border-start-0" placeholder="Cari menu toast atau minuman..." autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3" id="posMenuGrid">
                        @forelse($menus as $menu)
                            @php
                                $isAvailable = (bool) $menu->status_tersedia && (int) $menu->stok > 0;
                                $menuImg = $menu->gambar
                                    ? (str_starts_with($menu->gambar, 'menus/') ? asset('storage/' . $menu->gambar) : asset($menu->gambar))
                                    : '';
                            @endphp
                            <div class="col-6 col-md-4 pos-menu-item"
                                 data-category="{{ $menu->kategori }}"
                                 data-name="{{ strtolower($menu->nama_menu) }}">
                                <div class="pos-menu-card js-pos-tilt {{ $isAvailable ? '' : 'is-sold-out' }}">
                                    <div class="pos-gloss-sheen"></div>
                                    <div class="pos-menu-visual">
                                        @if($menu->gambar)
                                            <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                        @else
                                            <i class="bi {{ $menu->kategori === 'manis' ? 'bi-cup-hot' : 'bi-egg-fried' }}"></i>
                                        @endif
                                    </div>

                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center gap-1">
                                                <span class="{{ $menu->kategori === 'manis' ? 'badge-sweet' : 'badge-salted' }}">
                                                    {{ $menu->kategori === 'manis' ? 'Sweet' : 'Salted' }}
                                                </span>

                                                @if($isAvailable)
                                                    <span class="badge rounded-pill" style="background:#EFE4D4;color:var(--td-espresso);font-weight:700;">
                                                        Stok: {{ $menu->stok }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger rounded-pill">Habis</span>
                                                @endif
                                            </div>

                                            <h6 class="pos-menu-title">{{ $menu->nama_menu }}</h6>
                                        </div>

                                        <div>
                                            <div class="pos-menu-price mb-2">
                                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                            </div>

                                            @if($isAvailable)
                                                <button type="button"
                                                    class="btn-pos-add btn-add-menu"
                                                    data-id="{{ $menu->id }}"
                                                    data-name="{{ $menu->nama_menu }}"
                                                    data-price="{{ (float) $menu->harga }}"
                                                    data-stock="{{ (int) $menu->stok }}">
                                                    <i class="bi bi-plus-circle me-1"></i> Tambah
                                                </button>
                                            @else
                                                <button type="button" class="btn-pos-add" disabled>
                                                    Stok Habis
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted text-center py-4 mb-0">Belum ada data menu di database.</p>
                            </div>
                        @endforelse
                    </div>

                    <p id="posEmptySearch" class="text-muted text-center mt-4 mb-0" style="display:none;">
                        Menu yang kamu cari tidak ditemukan.
                    </p>
                </div>
            </div>

            {{-- KOLOM KANAN: KERANJANG & PEMBAYARAN --}}
            <div class="col-lg-4">
                <div class="kasir-panel">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <h4 class="fw-bold mb-0" style="color:var(--td-espresso);">Keranjang Pesanan</h4>
                        <button type="button" id="btnRefreshPos" class="btn btn-sm btn-toast-outline px-3 py-1" title="Refresh untuk pesanan baru atau dibatalkan">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                        </button>
                    </div>
                    <p class="text-muted small mb-3">
                        Kasir: <strong>{{ auth()->user()->nama ?? auth()->user()->name ?? 'Kasir' }}</strong>
                    </p>

                    <form action="{{ route('kasir.store') }}" method="POST" id="kasirForm" autocomplete="off">
                        @csrf
                        @php $initialPaymentMethod = $errors->any() ? old('metode_pembayaran', 'cash') : 'cash'; @endphp
                        <input type="hidden" id="metode_pembayaran" name="metode_pembayaran" value="{{ $initialPaymentMethod }}" autocomplete="off">

                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label fw-semibold small" style="color:var(--td-espresso);">
                                Nama Pembeli (Opsional)
                            </label>
                            <input type="text"
                                id="nama_pemesan"
                                name="nama_pemesan"
                                class="form-control form-control-toast"
                                value="{{ $errors->any() ? old('nama_pemesan') : '' }}"
                                placeholder="Contoh: Pelanggan Walk-in"
                                autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <label for="metode_pengambilan" class="form-label fw-semibold small" style="color:var(--td-espresso);">
                                Jenis Layanan di Tempat
                            </label>
                            <select id="metode_pengambilan" name="metode_pengambilan" class="form-select form-select-toast" autocomplete="off" required>
                                <option value="dine_in" {{ (!$errors->any() || old('metode_pengambilan') === 'dine_in') ? 'selected' : '' }}>Dine-In (Makan di Tempat)</option>
                                <option value="pick_up" {{ ($errors->any() && old('metode_pengambilan') === 'pick_up') ? 'selected' : '' }}>Take-Away / Pick-Up</option>
                            </select>
                        </div>

                        {{-- BANNER PESAN LANGSUNG DI LAYAR --}}
                        <div id="posInlineAlert" class="inline-pos-warning" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                            <span id="posInlineAlertText"></span>
                        </div>

                        <div class="cart-box" id="cartContainer">
                            <div class="text-muted text-center py-4 small">
                                Keranjang masih kosong. Klik <strong>+ Tambah</strong> pada menu di samping.
                            </div>
                        </div>

                        <div id="cartHiddenInputs"></div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold" style="color:var(--td-espresso);">Total Tagihan</span>
                            <span id="posTotalText" class="fs-5 fw-bold" style="color:var(--td-caramel);">Rp0</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small d-block" style="color:var(--td-espresso);">
                                Metode Pembayaran
                            </label>
                            <div class="payment-toggle-group" role="group" aria-label="Metode Pembayaran">
                                <button type="button"
                                    class="payment-option-btn {{ $initialPaymentMethod === 'cash' ? 'active' : '' }}"
                                    data-payment="cash"
                                    onclick="setPaymentMethod('cash')">
                                    <i class="bi bi-cash-stack"></i> Tunai (Cash)
                                </button>
                                <button type="button"
                                    class="payment-option-btn {{ $initialPaymentMethod === 'qris' ? 'active' : '' }}"
                                    data-payment="qris"
                                    onclick="setPaymentMethod('qris')">
                                    <i class="bi bi-qr-code-scan"></i> QRIS
                                </button>
                            </div>
                        </div>

                        {{-- BLOK PEMBAYARAN TUNAI --}}
                        <div id="cashPaymentSection">
                            <div class="mb-2">
                                <label for="nominal_dibayar" class="form-label fw-semibold small" style="color:var(--td-espresso);">
                                    Uang Tunai Diterima (Rp)
                                </label>
                                <input type="number"
                                    id="nominal_dibayar"
                                    name="nominal_dibayar"
                                    class="form-control form-control-toast"
                                    min="0"
                                    step="1"
                                    value="{{ $errors->any() ? old('nominal_dibayar', 0) : 0 }}"
                                    autocomplete="off"
                                    required>
                            </div>

                            <div class="change-card">
                                <span class="fw-semibold small" style="color:var(--td-espresso);">Kembalian</span>
                                <span id="posKembalianText" class="fw-bold fs-6" style="color:#4D5936;">Rp0</span>
                            </div>
                        </div>

                        {{-- BLOK PEMBAYARAN QRIS --}}
                        <div id="qrisPaymentSection" class="qris-note-card" style="display:none;">
                            <div class="fw-bold mb-1">
                                <i class="bi bi-qr-code me-1"></i> Pembayaran QRIS Outlet
                            </div>
                            <div>
                                Pastikan nominal <strong>Total Tagihan</strong> sudah sesuai di QRIS outlet sebelum simpan transaksi.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_khusus" class="form-label fw-semibold small" style="color:var(--td-espresso);">
                                Catatan Pesanan (Opsional)
                            </label>
                            <input type="text"
                                id="catatan_khusus"
                                name="catatan_khusus"
                                class="form-control form-control-toast"
                                value="{{ $errors->any() ? old('catatan_khusus') : '' }}"
                                placeholder="Contoh: extra saus, tidak pedas"
                                autocomplete="off">
                        </div>

                        <button type="submit" id="posSubmitBtn" class="btn-checkout-toast" disabled>
                            <i class="bi bi-receipt me-1"></i> Simpan Transaksi &amp; Cetak Struk
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    const cart = {};
    let activeCategory = 'all';
    let posAlertTimer = null;

    const kasirSection = document.querySelector('.kasir-page');
    const hasValidationErrors = kasirSection.dataset.hasErrors === '1';
    const kasirIndexUrl = kasirSection.dataset.kasirUrl;

    const formatIdr = (amount) => 'Rp' + Math.max(0, Math.round(amount)).toLocaleString('id-ID');

    function showPosAlert(message) {
        const alertBox = document.getElementById('posInlineAlert');
        const alertText = document.getElementById('posInlineAlertText');
        if (!alertBox || !alertText) return;

        alertText.textContent = message;
        alertBox.classList.add('show');

        if (posAlertTimer) clearTimeout(posAlertTimer);
        posAlertTimer = setTimeout(() => {
            alertBox.classList.remove('show');
        }, 4000);
    }

    function hidePosAlert() {
        const alertBox = document.getElementById('posInlineAlert');
        if (alertBox) alertBox.classList.remove('show');
        if (posAlertTimer) clearTimeout(posAlertTimer);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getCartTotal() {
        return Object.values(cart).reduce((acc, item) => acc + (item.price * item.qty), 0);
    }

    function getPaymentMethod() {
        return document.getElementById('metode_pembayaran').value || 'cash';
    }

    function setPaymentMethod(method) {
        const previousMethod = getPaymentMethod();
        const normalized = method === 'qris' ? 'qris' : 'cash';
        const methodInput = document.getElementById('metode_pembayaran');
        const cashSection = document.getElementById('cashPaymentSection');
        const qrisSection = document.getElementById('qrisPaymentSection');
        const nominalEl = document.getElementById('nominal_dibayar');

        methodInput.value = normalized;

        document.querySelectorAll('.payment-option-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.payment === normalized);
        });

        if (normalized === 'qris') {
            cashSection.style.display = 'none';
            qrisSection.style.display = 'block';
            nominalEl.required = false;
            nominalEl.value = String(Math.round(getCartTotal()));
        } else {
            cashSection.style.display = 'block';
            qrisSection.style.display = 'none';
            nominalEl.required = true;
            if (previousMethod === 'qris' || nominalEl.value.trim() === '') {
                nominalEl.value = '0';
            }
        }

        recalculateCart();
    }

    function applyMenuFilter() {
        const keyword = document.getElementById('posSearch').value.trim().toLowerCase();
        let shown = 0;

        document.querySelectorAll('.pos-menu-item').forEach((card) => {
            const matchesCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesName = card.dataset.name.includes(keyword);
            const visible = matchesCat && matchesName;
            card.style.display = visible ? '' : 'none';
            if (visible) shown++;
        });

        document.getElementById('posEmptySearch').style.display = shown === 0 ? 'block' : 'none';
    }

    function resetKasirForm() {
        Object.keys(cart).forEach((key) => {
            delete cart[key];
        });

        hidePosAlert();
        document.getElementById('nama_pemesan').value = '';
        document.getElementById('metode_pengambilan').value = 'dine_in';
        document.getElementById('catatan_khusus').value = '';
        document.getElementById('posSearch').value = '';

        activeCategory = 'all';
        document.querySelectorAll('.kasir-filter-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.filter === 'all');
        });
        applyMenuFilter();

        document.getElementById('nominal_dibayar').value = '0';
        setPaymentMethod('cash');
        renderCart();
    }

    document.getElementById('posSearch').addEventListener('input', applyMenuFilter);

    document.getElementById('btnRefreshPos').addEventListener('click', function () {
        resetKasirForm();
        window.location.href = kasirIndexUrl;
    });

    document.querySelectorAll('.kasir-filter-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.kasir-filter-btn').forEach((b) => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.dataset.filter;
            applyMenuFilter();
        });
    });

    function addItem(id, name, price, maxStock) {
        if (maxStock <= 0) {
            showPosAlert('Maaf, "' + name + '" sedang habis.');
            return;
        }

        if (!cart[id]) {
            cart[id] = { id, name, price, qty: 1, maxStock };
            hidePosAlert();
        } else {
            if (cart[id].qty >= maxStock) {
                showPosAlert('Maksimal pesanan untuk "' + name + '" hanya ' + maxStock + ' porsi.');
                return;
            }
            cart[id].qty += 1;
            hidePosAlert();
        }
        renderCart();
    }

    document.querySelectorAll('.btn-add-menu').forEach((btn) => {
        btn.addEventListener('click', function () {
            const id = Number(this.dataset.id);
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price) || 0;
            const maxStock = parseInt(this.dataset.stock, 10) || 0;
            addItem(id, name, price, maxStock);
        });
    });

    function updateQty(id, delta) {
        if (!cart[id]) return;
        const nextQty = cart[id].qty + delta;
        if (nextQty <= 0) {
            delete cart[id];
            hidePosAlert();
            if (Object.keys(cart).length === 0 && getPaymentMethod() === 'cash') {
                document.getElementById('nominal_dibayar').value = '0';
            }
        } else if (nextQty > cart[id].maxStock) {
            showPosAlert('Maksimal pesanan untuk "' + cart[id].name + '" hanya ' + cart[id].maxStock + ' porsi.');
            return;
        } else {
            cart[id].qty = nextQty;
            hidePosAlert();
        }
        renderCart();
    }

    function setManualQty(id, rawValue) {
        if (!cart[id]) return;

        const item = cart[id];
        if (String(rawValue).trim() === '') {
            renderCart();
            return;
        }

        const parsed = parseInt(rawValue, 10);
        if (Number.isNaN(parsed) || parsed < 1) {
            delete cart[id];
            hidePosAlert();
            if (Object.keys(cart).length === 0 && getPaymentMethod() === 'cash') {
                document.getElementById('nominal_dibayar').value = '0';
            }
            renderCart();
            return;
        }

        if (parsed > item.maxStock) {
            showPosAlert('Maksimal pesanan untuk "' + item.name + '" hanya ' + item.maxStock + ' porsi.');
            item.qty = item.maxStock;
        } else {
            item.qty = parsed;
            hidePosAlert();
        }
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartContainer');
        const hiddenInputs = document.getElementById('cartHiddenInputs');
        const list = Object.values(cart);

        hiddenInputs.innerHTML = '';

        if (list.length === 0) {
            container.innerHTML = '<div class="text-muted text-center py-4 small">Keranjang masih kosong. Klik <strong>+ Tambah</strong> pada menu di samping.</div>';
            recalculateCart();
            return;
        }

        let rowsHtml = '';
        list.forEach((item, idx) => {
            const subtotal = item.price * item.qty;
            const safeName = escapeHtml(item.name);
            rowsHtml += `
                <div class="cart-row">
                    <div>
                        <div class="fw-bold small" style="color:#1A0F0A;">${safeName}</div>
                        <div class="text-muted" style="font-size:12px;">
                            ${formatIdr(item.price)} x ${item.qty} = <strong style="color:#C87D4B;">${formatIdr(subtotal)}</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                        <input type="number"
                            class="qty-input-pos"
                            min="1"
                            max="${item.maxStock}"
                            value="${item.qty}"
                            aria-label="Jumlah ${safeName}"
                            onchange="setManualQty(${item.id}, this.value)"
                            onkeydown="if (event.key === 'Enter') { event.preventDefault(); setManualQty(${item.id}, this.value); }">
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;

            hiddenInputs.innerHTML += `
                <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">
            `;
        });

        container.innerHTML = rowsHtml;
        recalculateCart();
    }

    function recalculateCart() {
        const list = Object.values(cart);
        const total = getCartTotal();
        const method = getPaymentMethod();
        const nominalEl = document.getElementById('nominal_dibayar');

        document.getElementById('posTotalText').textContent = formatIdr(total);

        if (method === 'qris') {
            nominalEl.value = String(Math.round(total));
            document.getElementById('posSubmitBtn').disabled = !(list.length > 0 && total > 0);
            return;
        }

        const paid = Math.max(0, parseFloat(nominalEl.value) || 0);
        const changeEl = document.getElementById('posKembalianText');

        if (paid < total) {
            changeEl.textContent = 'Kurang ' + formatIdr(total - paid);
            changeEl.style.color = '#b02a37';
        } else {
            changeEl.textContent = formatIdr(paid - total);
            changeEl.style.color = '#4D5936';
        }

        document.getElementById('posSubmitBtn').disabled = !(list.length > 0 && total > 0 && paid >= total);
    }

    const nominalInput = document.getElementById('nominal_dibayar');

    nominalInput.addEventListener('focus', function () {
        if (this.value === '0' || Number(this.value) === 0) {
            this.value = '';
            recalculateCart();
        }
    });

    nominalInput.addEventListener('input', function () {
        if (this.value.length > 1 && this.value.startsWith('0') && !this.value.startsWith('0.')) {
            this.value = this.value.replace(/^0+/, '');
        }
        recalculateCart();
    });

    nominalInput.addEventListener('blur', function () {
        if (this.value.trim() === '') {
            this.value = '0';
        }
        recalculateCart();
    });

    document.getElementById('kasirForm').addEventListener('submit', function () {
        const submitBtn = document.getElementById('posSubmitBtn');
        if (getPaymentMethod() === 'qris') {
            nominalInput.value = String(Math.round(getCartTotal()));
        } else if (nominalInput.value.trim() === '') {
            nominalInput.value = '0';
        }
        setTimeout(() => {
            submitBtn.disabled = true;
        }, 0);
    });

    window.addEventListener('pageshow', function (event) {
        const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
        const isBackForward = navEntries.length > 0 && navEntries[0].type === 'back_forward';

        if (event.persisted || isBackForward) {
            resetKasirForm();
            window.location.replace(kasirIndexUrl);
            return;
        }

        if (!hasValidationErrors) {
            resetKasirForm();
        }
    });

    // Spotlight & 3D Tilt senada welcome.blade.php
    const heroEl = document.getElementById('kasirHeroDark');
    const spotlightEl = document.getElementById('kasirHeroSpotlight');
    if (heroEl && spotlightEl) {
        heroEl.addEventListener('mousemove', function (e) {
            const rect = heroEl.getBoundingClientRect();
            spotlightEl.style.left = `${e.clientX - rect.left}px`;
            spotlightEl.style.top = `${e.clientY - rect.top}px`;
        });
    }

    document.querySelectorAll('.js-pos-tilt').forEach(function (card) {
        if (card.classList.contains('is-sold-out')) return;
        card.addEventListener('mousemove', function (e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const rotY = ((x / rect.width) - 0.5) * 10;
            const rotX = -((y / rect.height) - 0.5) * 10;

            card.style.setProperty('--gx', `${x}px`);
            card.style.setProperty('--gy', `${y}px`);
            card.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-4px)`;
        });

        card.addEventListener('mouseleave', function () {
            card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
        });
    });

    if (hasValidationErrors) {
        setPaymentMethod(getPaymentMethod());
        recalculateCart();
    } else {
        resetKasirForm();
    }
</script>

@endsection