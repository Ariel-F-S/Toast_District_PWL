@extends('layouts.master')

@section('title', 'Pesan Mandiri | Toast.district')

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

    @keyframes orderHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes orderCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes orderShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes fadeSlideIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes popInCard {
        from {
            opacity: 0;
            transform: scale(0.92) translateY(8px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes pulseCheck {
        0% { transform: scale(0.4); }
        70% { transform: scale(1.12); }
        100% { transform: scale(1); }
    }

    /* =========================================
       1. HEADER DARK LUXURY
       ========================================= */
    .order-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .order-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .order-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .order-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.1rem, 4.5vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 2px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: orderHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .order-subtitle {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .order-lead {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    /* =========================================
       2. KATALOG & RINGKASAN PESANAN
       ========================================= */
    .order-page {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
        padding: 46px 0 76px;
    }

    .order-panel {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .order-panel-title {
        font-weight: 800;
        color: var(--td-espresso);
    }

    .order-field-label {
        color: var(--td-espresso);
        font-size: 13px;
    }

    .order-input,
    .order-select {
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        background: #FFFFFF;
        color: var(--td-espresso);
        padding: 9px 14px;
    }

    .order-input:focus,
    .order-select:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .menu-card-client {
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

    .menu-card-client:hover:not(.is-sold-out) {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.13);
    }

    .menu-card-client.is-sold-out {
        opacity: 0.65;
        background: #F5EFE6;
    }

    .menu-card-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(240px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.25), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
        z-index: 2;
    }

    .menu-card-client:hover:not(.is-sold-out) .menu-card-sheen {
        opacity: 1;
    }

    .menu-thumb {
        aspect-ratio: 4 / 3;
        width: 100%;
        background: radial-gradient(circle at center, #FCF6EC 0%, #EFE0CC 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
        border-bottom: 1px solid #EFE4D4;
        overflow: hidden;
    }

    .menu-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        mix-blend-mode: multiply;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .menu-card-client:hover:not(.is-sold-out) .menu-thumb img {
        transform: scale(1.1) translateY(-4px) rotate(-2deg);
    }

    .menu-fallback-icon {
        font-size: 48px;
        color: var(--td-caramel);
    }

    .order-badge-sweet {
        background-color: #F5E0D0;
        color: #8B4620;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .order-badge-salted {
        background-color: #E6E3D3;
        color: #4D5936;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .order-menu-title {
        font-weight: 700;
        color: var(--td-espresso);
    }

    .order-menu-price {
        font-weight: 800;
        color: var(--td-caramel);
    }

    .btn-order-add {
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

    .menu-card-client:hover:not(.is-sold-out) .btn-order-add,
    .btn-order-add:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        transform: scale(1.03);
    }

    .btn-order-add:disabled {
        background: #C8BDB0;
        color: #5A4E45;
        cursor: not-allowed;
        transform: none;
    }

    .inline-cart-warning {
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
        animation: fadeSlideIn 0.2s ease-out;
    }

    .inline-cart-warning.is-info {
        background: #FBF4E8;
        border-color: #E7C896;
        color: #6E471B;
    }

    .inline-cart-warning.show {
        display: flex;
    }

    .midtrans-va-panel {
        background: #FFF9F2;
        border: 1.5px dashed #C87D4B;
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 12px;
        color: var(--td-espresso);
        animation: fadeSlideIn 0.2s ease-out;
    }

    .midtrans-va-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13.5px;
        font-weight: 800;
        color: #24140C;
        word-break: break-all;
    }

    .order-cart-box {
        border-top: 1px solid #E8DAC8;
        border-bottom: 1px solid #E8DAC8;
        max-height: 270px;
        overflow-y: auto;
        padding: 10px 0;
        margin: 14px 0;
    }

    .order-cart-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px dashed #E6DCD0;
    }

    .order-cart-row:last-child {
        border-bottom: none;
    }

    .order-cart-name {
        font-weight: 700;
        font-size: 13.5px;
        color: var(--td-espresso);
    }

    .order-cart-sub {
        color: var(--td-caramel);
        font-weight: 700;
    }

    .qty-mini-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1.5px solid #C8B49B;
        background: #EFE4D4;
        color: var(--td-espresso);
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .qty-mini-btn:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .qty-manual-input {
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

    .qty-manual-input:focus {
        outline: none;
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 2px rgba(200, 125, 75, 0.2);
    }

    .order-total-label {
        font-weight: 700;
        color: var(--td-espresso);
    }

    .order-total-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--td-caramel);
    }

    .btn-sim-paid {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 800;
        width: 100%;
        cursor: pointer;
        animation: orderCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-sim-paid::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: orderShineSweep 2.8s infinite;
    }

    .btn-sim-paid:hover:not(:disabled) {
        transform: translateY(-2px) scale(1.02);
    }

    .btn-sim-paid:disabled {
        background: #D6C8B8;
        color: #7D6C5E;
        opacity: 0.7;
        cursor: not-allowed;
        animation: none;
        transform: none;
    }

    .btn-sim-paid:disabled::after {
        display: none;
    }

    .btn-midtrans-direct {
        background: #24140C;
        color: var(--td-amber);
        border: 1.5px solid #C87D4B;
        border-radius: 50px;
        padding: 8px 16px;
        font-size: 12.5px;
        font-weight: 700;
        width: 100%;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .btn-midtrans-direct:hover {
        background: #3A2013;
        color: #FFF8EE;
        transform: translateY(-1px);
    }

    .payment-success-overlay {
        position: fixed;
        inset: 0;
        background: rgba(26, 15, 10, 0.65);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
    }

    .payment-success-overlay.show {
        display: flex;
    }

    .payment-success-card {
        background: #24140C;
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        border-radius: 24px;
        padding: 32px 26px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.5);
        animation: popInCard 0.28s ease-out;
    }

    .check-circle-anim {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: rgba(242, 176, 107, 0.16);
        color: var(--td-amber);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        margin-bottom: 14px;
        animation: pulseCheck 0.55s ease;
    }
</style>

<!-- HEADER HERO -->
<section class="order-hero-dark" id="orderHeroDark">
    <div class="order-hero-grid"></div>
    <div class="order-hero-spotlight" id="orderHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <p class="order-subtitle mb-2">TOAST.DISTRICT SELF ORDER</p>
        <h1 class="order-heading mb-1">PESAN &amp; TINGGAL AMBIL</h1>
        <p class="order-lead mb-0">
            Pilih menu favoritmu sendiri, isi nama pemesan, lalu ambil pesanan di outlet saat sudah siap.
        </p>
    </div>
</section>

<section class="order-page"
         id="orderPageSection"
         data-order-url="{{ route('pelanggan.order') }}"
         data-riwayat-url="{{ route('pelanggan.pesanan') }}"
         data-status-url="{{ route('pelanggan.order.midtrans_status') }}"
         data-token-url="{{ route('pelanggan.order.midtrans_token') }}"
         data-is-production="{{ config('midtrans.is_production') ? '1' : '0' }}">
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
            <div class="col-lg-8">
                <div class="order-panel">
                    <div class="row g-3" id="clientMenuGrid">
                        @forelse($menus as $menu)
                            @php
                                $isAvailable = (bool) $menu->status_tersedia && (int) $menu->stok > 0;
                                $menuImg = $menu->gambar
                                    ? (str_starts_with($menu->gambar, 'menus/') ? asset('storage/' . $menu->gambar) : asset($menu->gambar))
                                    : '';
                            @endphp
                            <div class="col-6 col-md-4">
                                <div class="menu-card-client js-order-tilt {{ $isAvailable ? '' : 'is-sold-out' }}">
                                    <div class="menu-card-sheen"></div>
                                    <div class="menu-thumb">
                                        @if($menu->gambar)
                                            <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                        @else
                                            <i class="bi {{ $menu->kategori === 'manis' ? 'bi-cup-hot' : 'bi-egg-fried' }} menu-fallback-icon"></i>
                                        @endif
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                        <div>
                                            <div class="mb-2">
                                                <span class="badge rounded-pill px-3 py-1 {{ $menu->kategori === 'manis' ? 'order-badge-sweet' : 'order-badge-salted' }}">
                                                    {{ $menu->kategori === 'manis' ? 'Sweet' : 'Salted' }}
                                                </span>
                                            </div>
                                            <h6 class="mb-1 order-menu-title">{{ $menu->nama_menu }}</h6>
                                        </div>
                                        <div>
                                            <div class="mb-2 order-menu-price">
                                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                            </div>
                                            @if($isAvailable)
                                                <button type="button"
                                                    class="btn-order-add btn-add-client-menu"
                                                    data-id="{{ $menu->id }}"
                                                    data-name="{{ $menu->nama_menu }}"
                                                    data-price="{{ (float) $menu->harga }}"
                                                    data-stock="{{ (int) $menu->stok }}">
                                                    <i class="bi bi-plus-circle me-1"></i> Tambah ke Pesanan
                                                </button>
                                            @else
                                                <button type="button" class="btn-order-add" disabled>Habis</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-muted text-center py-4 mb-0">Belum ada menu tersedia.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-panel">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h4 class="mb-0 order-panel-title">Ringkasan Pesanan</h4>
                        <button type="button" id="btnRefreshClientOrder" class="btn btn-sm btn-toast-outline px-3 py-1" title="Reset pesanan dan perbarui stok terbaru">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                        </button>
                    </div>

                    <form action="{{ route('pelanggan.order.store') }}"
                          method="POST"
                          id="clientOrderForm"
                          data-csrf="{{ csrf_token() }}">
                        @csrf
                        <input type="hidden" id="metode_pembayaran" name="metode_pembayaran" value="bank_transfer">
                        <input type="hidden" id="nominal_dibayar" name="nominal_dibayar" value="0">
                        <input type="hidden" id="midtrans_order_id" name="midtrans_order_id" value="">

                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label fw-semibold small order-field-label">
                                Nama Pemesan
                            </label>
                            <input type="text"
                                id="nama_pemesan"
                                name="nama_pemesan"
                                class="form-control order-input"
                                value="{{ old('nama_pemesan', auth()->user()->name ?? '') }}"
                                placeholder="Contoh: Raka / Atas Nama"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp_pemesan" class="form-label fw-semibold small order-field-label">
                                No. WhatsApp / HP (Opsional)
                            </label>
                            <input type="text"
                                id="no_hp_pemesan"
                                name="no_hp_pemesan"
                                class="form-control order-input"
                                value="{{ old('no_hp_pemesan') }}"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="mb-3">
                            <label for="metode_pengambilan" class="form-label fw-semibold small order-field-label">
                                Cara Pengambilan
                            </label>
                            <select id="metode_pengambilan" name="metode_pengambilan" class="form-select order-select" required>
                                <option value="pick_up" {{ old('metode_pengambilan', 'pick_up') === 'pick_up' ? 'selected' : '' }}>
                                    Pick-Up (Pesan Sendiri &amp; Tinggal Ambil)
                                </option>
                                <option value="dine_in" {{ old('metode_pengambilan') === 'dine_in' ? 'selected' : '' }}>
                                    Dine-In (Makan di Outlet)
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="midtrans_channel" class="form-label fw-semibold small d-block order-field-label">
                                Metode Pembayaran (Midtrans VA)
                            </label>
                            <select id="midtrans_channel" name="payment_channel" class="form-select order-select">
                                <option value="bca_va" selected>Transfer Bank BCA (Virtual Account)</option>
                                <option value="bri_va">Transfer Bank BRI (Virtual Account)</option>
                                <option value="bni_va">Transfer Bank BNI (Virtual Account)</option>
                            </select>
                        </div>

                        <!-- Banner Pesan Langsung di Layar -->
                        <div id="clientInlineAlert" class="inline-cart-warning" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                            <span id="clientInlineAlertText"></span>
                        </div>

                        <div class="order-cart-box" id="clientCartBox">
                            <div class="text-muted text-center py-4 small">
                                Belum ada menu dipilih. Klik <strong>Tambah ke Pesanan</strong>.
                            </div>
                        </div>

                        <div id="clientCartHiddenInputs"></div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="order-total-label">Total Bayar</span>
                            <span id="clientTotalText" class="order-total-value">Rp0</span>
                        </div>

                        <!-- Kotak Info VA & Link Langsung ke Simulator / Web Midtrans -->
                        <div id="midtransInstructionBox" class="midtrans-va-panel d-none">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span id="midtransVaLabel" class="small fw-bold">Simulator Pembayaran Midtrans</span>
                                <span id="midtransOrderBadge" class="badge rounded-pill" style="background: #EFE4D4; color: #24140C; font-size: 11px;"></span>
                            </div>
                            <div id="midtransVaNumber" class="midtrans-va-code d-none mb-1"></div>
                            <div id="midtransVaHint" class="small text-muted mb-2">
                                Buka simulator Midtrans di bawah untuk menyelesaikan pembayaran, lalu status pesanan akan otomatis diperbarui.
                            </div>
                            <a href="https://simulator.sandbox.midtrans.com/"
                               id="btnGoMidtransWeb"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-midtrans-direct">
                                <i class="bi bi-box-arrow-up-right"></i> Buka Simulator Pembayaran Midtrans
                            </a>
                        </div>

                        <div class="mb-3">
                            <button type="button" id="btnPayMidtransVa" class="btn-sim-paid" disabled>
                                <i class="bi bi-credit-card-2-front me-1"></i> Bayar Sekarang
                            </button>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_khusus" class="form-label fw-semibold small order-field-label">
                                Catatan (Opsional)
                            </label>
                            <input type="text"
                                id="catatan_khusus"
                                name="catatan_khusus"
                                class="form-control order-input"
                                value="{{ old('catatan_khusus') }}"
                                placeholder="Contoh: ambil jam 10.30, ekstra saus">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="paymentSuccessOverlay" class="payment-success-overlay" aria-live="polite">
    <div class="payment-success-card">
        <div class="check-circle-anim">
            <i class="bi bi-check-lg"></i>
        </div>
        <h5 class="fw-bold mb-1 text-white">Pembayaran Berhasil!</h5>
        <p class="small mb-0" style="color: var(--td-soft-cream);">
            Mengalihkan ke halaman Pesanan Saya...
        </p>
    </div>
</div>

@php
    $midtransSnapUrl = config('midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
<script src="{{ $midtransSnapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const CART_STORAGE_KEY = 'toast_district_cart';
        const MIDTRANS_SANDBOX_SIMULATOR_URL = 'https://simulator.sandbox.midtrans.com/';
        const clientCart = {};
        let inlineAlertTimer = null;
        let midtransPollingTimer = null;
        let orderSubmitting = false;
        let activeSnapSession = null;

        const orderSectionEl = document.getElementById('orderPageSection');
        const orderFormEl = document.getElementById('clientOrderForm');
        const orderPageUrl = orderSectionEl ? orderSectionEl.dataset.orderUrl : '';
        const riwayatUrl = orderSectionEl ? orderSectionEl.dataset.riwayatUrl : '';
        const statusEndpoint = orderSectionEl ? orderSectionEl.dataset.statusUrl : '';
        const tokenEndpoint = orderSectionEl ? orderSectionEl.dataset.tokenUrl : '';
        const isProduction = orderSectionEl ? orderSectionEl.dataset.isProduction === '1' : false;
        const csrfToken = orderFormEl ? orderFormEl.dataset.csrf : '';

        const instructionBoxEl = document.getElementById('midtransInstructionBox');
        const vaLabelEl = document.getElementById('midtransVaLabel');
        const orderBadgeEl = document.getElementById('midtransOrderBadge');
        const vaNumberEl = document.getElementById('midtransVaNumber');
        const vaHintEl = document.getElementById('midtransVaHint');
        const goMidtransBtn = document.getElementById('btnGoMidtransWeb');

        const formatRupiah = (val) => 'Rp' + Math.max(0, Math.round(val)).toLocaleString('id-ID');

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function (ch) {
                const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
                return map[ch] || ch;
            });
        }

        function buildMidtransWebUrl(directUrl = '') {
            if (directUrl && String(directUrl).trim() !== '') {
                return String(directUrl).trim();
            }
            return isProduction ? 'https://app.midtrans.com/' : MIDTRANS_SANDBOX_SIMULATOR_URL;
        }

        function updateMidtransInstructionPanel(info = {}) {
            if (!instructionBoxEl) return;

            const webUrl = buildMidtransWebUrl(info.redirectUrl || '');
            const vaNum = info.vaNumber || '';
            const bankName = (info.bank || '').toUpperCase();
            const orderCode = info.orderId || '';
            const showBox = Boolean(info.show || webUrl || vaNum || orderCode);

            if (!showBox) {
                instructionBoxEl.classList.add('d-none');
                return;
            }

            instructionBoxEl.classList.remove('d-none');

            if (orderBadgeEl) {
                if (orderCode) {
                    orderBadgeEl.textContent = orderCode;
                    orderBadgeEl.classList.remove('d-none');
                } else {
                    orderBadgeEl.classList.add('d-none');
                }
            }

            if (vaLabelEl) {
                vaLabelEl.textContent = vaNum
                    ? ('Kode VA' + (bankName ? ' (' + bankName + ')' : ''))
                    : (isProduction ? 'Pembayaran Web Midtrans' : 'Simulator Pembayaran Midtrans');
            }

            if (vaNumberEl) {
                if (vaNum) {
                    vaNumberEl.textContent = vaNum;
                    vaNumberEl.classList.remove('d-none');
                } else {
                    vaNumberEl.textContent = '';
                    vaNumberEl.classList.add('d-none');
                }
            }

            if (vaHintEl) {
                vaHintEl.textContent = vaNum
                    ? 'Salin kode VA di atas lalu buka simulator Midtrans di bawah untuk menyelesaikan pembayaran.'
                    : 'Klik tombol di bawah untuk membuka halaman simulator pembayaran Midtrans.';
            }

            if (goMidtransBtn) {
                goMidtransBtn.href = webUrl;
                goMidtransBtn.innerHTML = isProduction
                    ? '<i class="bi bi-box-arrow-up-right"></i> Buka Halaman Web Midtrans'
                    : '<i class="bi bi-box-arrow-up-right"></i> Buka Simulator Midtrans';
                goMidtransBtn.classList.remove('d-none');
            }
        }

        function stopMidtransPolling(clearSession = false) {
            if (midtransPollingTimer) {
                clearInterval(midtransPollingTimer);
                midtransPollingTimer = null;
            }
            if (clearSession) {
                activeSnapSession = null;
                updateMidtransInstructionPanel({ show: false });
                const midtransOrderInput = document.getElementById('midtrans_order_id');
                if (midtransOrderInput) midtransOrderInput.value = '';
            }
        }

        function startMidtransPolling(orderId) {
            stopMidtransPolling(false);
            if (!orderId || !statusEndpoint) return;

            let attempts = 0;
            const maxAttempts = 300;

            midtransPollingTimer = setInterval(async function () {
                if (orderSubmitting) {
                    stopMidtransPolling(false);
                    return;
                }

                attempts += 1;
                if (attempts > maxAttempts) {
                    stopMidtransPolling(false);
                    return;
                }

                try {
                    const res = await fetch(statusEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ order_id: orderId })
                    });
                    const statusData = await res.json();

                    if (statusData && (statusData.va_number || statusData.redirect_url || statusData.payment_url)) {
                        const prev = activeSnapSession || {};
                        const nextVa = statusData.va_number || prev.vaNumber || '';
                        const nextUrl = statusData.redirect_url || statusData.payment_url || prev.redirectUrl || '';
                        const nextBank = statusData.bank || prev.bank || '';
                        activeSnapSession = Object.assign({}, prev, {
                            vaNumber: nextVa,
                            redirectUrl: nextUrl,
                            bank: nextBank
                        });
                        updateMidtransInstructionPanel({
                            show: true,
                            redirectUrl: nextUrl,
                            vaNumber: nextVa,
                            bank: nextBank,
                            orderId: orderId
                        });
                    }

                    if (res.ok && statusData.paid && !orderSubmitting) {
                        stopMidtransPolling(false);
                        const orderIdInput = document.getElementById('midtrans_order_id');
                        if (orderIdInput) orderIdInput.value = orderId;
                        onPaymentSuccess(orderId);
                    }
                } catch (e) {
                    // Abaikan gangguan jaringan sementara saat polling
                }
            }, 3000);
        }

        function showInlineAlert(message, isInfo = false) {
            const alertBox = document.getElementById('clientInlineAlert');
            const alertText = document.getElementById('clientInlineAlertText');
            if (!alertBox || !alertText) return;

            alertText.textContent = message;
            alertBox.classList.toggle('is-info', Boolean(isInfo));
            alertBox.classList.add('show');

            if (inlineAlertTimer) clearTimeout(inlineAlertTimer);
            inlineAlertTimer = setTimeout(function () {
                alertBox.classList.remove('show');
            }, 6000);
        }

        function hideInlineAlert() {
            const alertBox = document.getElementById('clientInlineAlert');
            if (alertBox) {
                alertBox.classList.remove('show');
                alertBox.classList.remove('is-info');
            }
            if (inlineAlertTimer) clearTimeout(inlineAlertTimer);
        }

        function resetClientOrder() {
            Object.keys(clientCart).forEach(function (key) {
                delete clientCart[key];
            });

            hideInlineAlert();
            const hpEl = document.getElementById('no_hp_pemesan');
            const pickupEl = document.getElementById('metode_pengambilan');
            const noteEl = document.getElementById('catatan_khusus');
            if (hpEl) hpEl.value = '';
            if (pickupEl) pickupEl.value = 'pick_up';
            if (noteEl) noteEl.value = '';
            renderClientCart();
        }

        function getClientTotal() {
            return Object.values(clientCart).reduce(function (acc, item) {
                return acc + (item.price * item.qty);
            }, 0);
        }

        function updatePayButtonState(total) {
            const nominalHidden = document.getElementById('nominal_dibayar');
            const payBtn = document.getElementById('btnPayMidtransVa');
            const roundedTotal = Math.max(0, Math.round(total));
            if (nominalHidden) nominalHidden.value = String(roundedTotal);
            if (payBtn) payBtn.disabled = roundedTotal <= 0 || orderSubmitting;
        }

        function onPaymentSuccess(orderId = '') {
            if (orderSubmitting) return;
            const total = getClientTotal();
            const form = document.getElementById('clientOrderForm');
            const overlay = document.getElementById('paymentSuccessOverlay');

            if (total <= 0 || !form) {
                if (riwayatUrl) window.location.href = riwayatUrl;
                return;
            }

            orderSubmitting = true;
            stopMidtransPolling(false);
            updatePayButtonState(total);

            if (orderId) {
                const orderIdInput = document.getElementById('midtrans_order_id');
                if (orderIdInput) orderIdInput.value = orderId;
            }

            try {
                localStorage.removeItem(CART_STORAGE_KEY);
            } catch (e) {}

            if (overlay) overlay.classList.add('show');

            setTimeout(function () {
                form.submit();
            }, 650);
        }

        function addClientItem(id, name, price, maxStock) {
            const numericId = Number(id);
            const numericPrice = parseFloat(price) || 0;
            const numericStock = parseInt(maxStock, 10) || 0;

            if (numericStock <= 0) {
                showInlineAlert('Maaf, "' + name + '" sedang habis.');
                return;
            }

            if (!clientCart[numericId]) {
                clientCart[numericId] = {
                    id: numericId,
                    name: name,
                    price: numericPrice,
                    qty: 1,
                    maxStock: numericStock
                };
                hideInlineAlert();
            } else {
                if (clientCart[numericId].qty >= numericStock) {
                    showInlineAlert('Maksimal pesanan untuk "' + name + '" hanya ' + numericStock + ' porsi.');
                    return;
                }
                clientCart[numericId].qty += 1;
                hideInlineAlert();
            }
            renderClientCart();
        }

        window.updateClientQty = function (id, delta) {
            const numericId = Number(id);
            if (!clientCart[numericId]) return;
            const nextQty = clientCart[numericId].qty + delta;
            if (nextQty <= 0) {
                delete clientCart[numericId];
                hideInlineAlert();
            } else if (nextQty > clientCart[numericId].maxStock) {
                showInlineAlert('Maksimal pesanan untuk "' + clientCart[numericId].name + '" hanya ' + clientCart[numericId].maxStock + ' porsi.');
                return;
            } else {
                clientCart[numericId].qty = nextQty;
                hideInlineAlert();
            }
            renderClientCart();
        };

        window.setManualClientQty = function (id, rawValue, isBlur = false) {
            const numericId = Number(id);
            if (!clientCart[numericId]) return;

            const item = clientCart[numericId];
            if (String(rawValue).trim() === '') {
                if (isBlur) {
                    item.qty = 1;
                    renderClientCart();
                }
                return;
            }

            const parsed = parseInt(rawValue, 10);
            if (Number.isNaN(parsed) || parsed < 1) {
                delete clientCart[numericId];
                hideInlineAlert();
                renderClientCart();
                return;
            }

            if (parsed > item.maxStock) {
                showInlineAlert('Maksimal pesanan untuk "' + item.name + '" hanya ' + item.maxStock + ' porsi.');
                item.qty = item.maxStock;
            } else {
                item.qty = parsed;
                hideInlineAlert();
            }
            renderClientCart();
        };

        function renderClientCart() {
            stopMidtransPolling(true);
            const box = document.getElementById('clientCartBox');
            const hidden = document.getElementById('clientCartHiddenInputs');
            const totalEl = document.getElementById('clientTotalText');
            const list = Object.values(clientCart);

            if (hidden) hidden.innerHTML = '';

            if (list.length === 0) {
                if (box) {
                    box.innerHTML = '<div class="text-muted text-center py-4 small">Belum ada menu dipilih. Klik <strong>Tambah ke Pesanan</strong>.</div>';
                }
                if (totalEl) totalEl.textContent = 'Rp0';
                updatePayButtonState(0);
                return;
            }

            let html = '';
            let total = 0;

            list.forEach(function (item, idx) {
                const sub = item.price * item.qty;
                total += sub;
                const safeName = escapeHtml(item.name);

                html += `
                    <div class="order-cart-row">
                        <div>
                            <div class="order-cart-name">${safeName}</div>
                            <div class="text-muted" style="font-size:12px;">
                                ${formatRupiah(item.price)} x ${item.qty} = <strong class="order-cart-sub">${formatRupiah(sub)}</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="qty-mini-btn" onclick="updateClientQty(${item.id}, -1)">-</button>
                            <input type="number"
                                class="qty-manual-input"
                                min="1"
                                max="${item.maxStock}"
                                value="${item.qty}"
                                aria-label="Jumlah ${safeName}"
                                onchange="setManualClientQty(${item.id}, this.value, false)"
                                onblur="setManualClientQty(${item.id}, this.value, true)"
                                onkeydown="if (event.key === 'Enter') { event.preventDefault(); setManualClientQty(${item.id}, this.value, true); }">
                            <button type="button" class="qty-mini-btn" onclick="updateClientQty(${item.id}, 1)">+</button>
                        </div>
                    </div>
                `;

                if (hidden) {
                    hidden.innerHTML += `
                        <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                        <input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">
                    `;
                }
            });

            if (box) box.innerHTML = html;
            if (totalEl) totalEl.textContent = formatRupiah(total);
            updatePayButtonState(total);
        }

        function hydrateCartFromMenuSelection() {
            const params = new URLSearchParams(window.location.search);
            const selectedParam = (params.get('selected_menu') || '').trim();
            let hydrated = false;

            if (selectedParam) {
                const addBtns = Array.from(document.querySelectorAll('.btn-add-client-menu'));
                const matchedBtn = addBtns.find(function (btn) {
                    return String(btn.dataset.id) === selectedParam ||
                        String(btn.dataset.name || '').toLowerCase() === selectedParam.toLowerCase();
                });

                if (matchedBtn) {
                    addClientItem(
                        matchedBtn.dataset.id,
                        matchedBtn.dataset.name,
                        matchedBtn.dataset.price,
                        matchedBtn.dataset.stock
                    );
                    hydrated = true;
                }
            }

            if (!hydrated) {
                try {
                    const rawCart = localStorage.getItem(CART_STORAGE_KEY);
                    const storedItems = rawCart ? JSON.parse(rawCart) : [];
                    if (Array.isArray(storedItems) && storedItems.length > 0) {
                        storedItems.forEach(function (stored) {
                            const addBtns = Array.from(document.querySelectorAll('.btn-add-client-menu'));
                            const matchedBtn = addBtns.find(function (btn) {
                                return (stored.id && String(btn.dataset.id) === String(stored.id)) ||
                                    (stored.name && String(btn.dataset.name) === String(stored.name));
                            });
                            if (matchedBtn) {
                                const qtyToAdd = Math.max(1, parseInt(stored.qty, 10) || 1);
                                for (let i = 0; i < qtyToAdd; i++) {
                                    addClientItem(
                                        matchedBtn.dataset.id,
                                        matchedBtn.dataset.name,
                                        matchedBtn.dataset.price,
                                        matchedBtn.dataset.stock
                                    );
                                }
                            }
                        });
                        localStorage.removeItem(CART_STORAGE_KEY);
                    }
                } catch (e) {}
            }
        }

        document.querySelectorAll('.btn-add-client-menu').forEach(function (btn) {
            btn.addEventListener('click', function () {
                addClientItem(
                    this.dataset.id,
                    this.dataset.name,
                    this.dataset.price,
                    this.dataset.stock
                );
            });
        });

        const btnRefresh = document.getElementById('btnRefreshClientOrder');
        if (btnRefresh) {
            btnRefresh.addEventListener('click', function () {
                resetClientOrder();
                if (orderPageUrl) {
                    window.location.href = orderPageUrl;
                }
            });
        }

        const namaInputEl = document.getElementById('nama_pemesan');
        if (namaInputEl) {
            namaInputEl.addEventListener('input', function () {
                if (this.value.trim()) hideInlineAlert();
                updatePayButtonState(getClientTotal());
            });
        }

        const channelSelectEl = document.getElementById('midtrans_channel');
        if (channelSelectEl) {
            channelSelectEl.addEventListener('change', function () {
                activeSnapSession = null;
                updateMidtransInstructionPanel({ show: false });
            });
        }

        const btnPay = document.getElementById('btnPayMidtransVa');
        if (btnPay) {
            btnPay.addEventListener('click', async function () {
                if (orderSubmitting) return;

                const namaInput = document.getElementById('nama_pemesan');
                const itemsList = Object.values(clientCart);

                if (!namaInput || !namaInput.value.trim()) {
                    if (namaInput) namaInput.focus();
                    showInlineAlert('Isi nama pemesan dulu sebelum membayar.');
                    return;
                }
                if (itemsList.length === 0) {
                    showInlineAlert('Pilih minimal 1 menu terlebih dahulu.');
                    return;
                }
                if (typeof window.snap === 'undefined') {
                    showInlineAlert('Midtrans Snap.js belum termuat. Pastikan MIDTRANS_CLIENT_KEY di .env sudah diisi dan koneksi internet aktif.');
                    return;
                }

                hideInlineAlert();
                const btn = this;
                const originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat Pembayaran Midtrans...';

                const openSnapPopup = function (snapToken, orderId, redirectUrl = '', vaNumber = '', bank = '') {
                    activeSnapSession = {
                        token: snapToken,
                        orderId: orderId,
                        redirectUrl: redirectUrl,
                        vaNumber: vaNumber,
                        bank: bank
                    };
                    const orderIdInput = document.getElementById('midtrans_order_id');
                    if (orderIdInput) orderIdInput.value = orderId || '';
                    updateMidtransInstructionPanel({
                        show: true,
                        redirectUrl: redirectUrl,
                        vaNumber: vaNumber,
                        bank: bank,
                        orderId: orderId
                    });
                    startMidtransPolling(orderId);

                    window.snap.pay(snapToken, {
                        onSuccess: function (result) {
                            const finalOrderId = orderId || (result && result.order_id) || '';
                            onPaymentSuccess(finalOrderId);
                        },
                        onPending: function (result) {
                            const pendingVa = (result && (result.va_number || (Array.isArray(result.va_numbers) && result.va_numbers[0] && result.va_numbers[0].va_number))) || vaNumber || '';
                            const pendingBank = (result && (result.bank || (Array.isArray(result.va_numbers) && result.va_numbers[0] && result.va_numbers[0].bank))) || bank || '';
                            updateMidtransInstructionPanel({
                                show: true,
                                redirectUrl: redirectUrl,
                                vaNumber: pendingVa,
                                bank: pendingBank,
                                orderId: orderId
                            });
                            showInlineAlert('Pesanan ' + orderId + ' menunggu pembayaran. Buka simulator Midtrans di bawah untuk menyelesaikan pembayaran.', true);
                            btn.disabled = orderSubmitting;
                            btn.innerHTML = originalHtml;
                        },
                        onError: function () {
                            stopMidtransPolling(true);
                            showInlineAlert('Pembayaran gagal diproses. Silakan coba lagi.');
                            btn.disabled = orderSubmitting;
                            btn.innerHTML = originalHtml;
                        },
                        onClose: function () {
                            updateMidtransInstructionPanel({
                                show: true,
                                redirectUrl: redirectUrl,
                                vaNumber: vaNumber,
                                bank: bank,
                                orderId: orderId
                            });
                            showInlineAlert('Jendela pembayaran ditutup. Klik Buka Simulator Midtrans di bawah untuk lanjut membayar.', true);
                            btn.disabled = orderSubmitting;
                            btn.innerHTML = originalHtml;
                        }
                    });
                };

                if (activeSnapSession && activeSnapSession.token && activeSnapSession.orderId) {
                    openSnapPopup(
                        activeSnapSession.token,
                        activeSnapSession.orderId,
                        activeSnapSession.redirectUrl || '',
                        activeSnapSession.vaNumber || '',
                        activeSnapSession.bank || ''
                    );
                    return;
                }

                try {
                    const response = await fetch(tokenEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            nama_pemesan: namaInput.value.trim(),
                            no_hp_pemesan: document.getElementById('no_hp_pemesan').value.trim(),
                            metode_pengambilan: document.getElementById('metode_pengambilan').value,
                            payment_channel: document.getElementById('midtrans_channel').value,
                            catatan_khusus: document.getElementById('catatan_khusus').value.trim(),
                            items: itemsList.map(function (item) {
                                return {
                                    menu_id: item.id,
                                    jumlah: item.qty
                                };
                            })
                        })
                    });

                    const data = await response.json();
                    const midtransPageUrl = data.redirect_url || data.payment_url || data.snap_redirect_url || '';
                    const initVa = data.va_number || (Array.isArray(data.va_numbers) && data.va_numbers[0] ? data.va_numbers[0].va_number : '') || '';
                    const initBank = data.bank || (Array.isArray(data.va_numbers) && data.va_numbers[0] ? data.va_numbers[0].bank : '') || '';

                    if (!response.ok || !data.snap_token) {
                        if (midtransPageUrl || data.order_id || initVa) {
                            updateMidtransInstructionPanel({
                                show: true,
                                redirectUrl: midtransPageUrl,
                                vaNumber: initVa,
                                bank: initBank,
                                orderId: data.order_id || ''
                            });
                            btn.disabled = false;
                            btn.innerHTML = originalHtml;
                            return;
                        }
                        showInlineAlert(data.message || 'Gagal memulai pembayaran Midtrans.');
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                        return;
                    }

                    openSnapPopup(data.snap_token, data.order_id, midtransPageUrl, initVa, initBank);
                } catch (err) {
                    stopMidtransPolling(true);
                    showInlineAlert('Terjadi kesalahan jaringan saat menghubungi server Midtrans.');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        }

        const heroEl = document.getElementById('orderHeroDark');
        const spotlightEl = document.getElementById('orderHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = (e.clientX - rect.left) + 'px';
                spotlightEl.style.top = (e.clientY - rect.top) + 'px';
            });
        }

        document.querySelectorAll('.js-order-tilt').forEach(function (card) {
            if (card.classList.contains('is-sold-out')) return;
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotY = ((x / rect.width) - 0.5) * 10;
                const rotX = -((y / rect.height) - 0.5) * 10;

                card.style.setProperty('--gx', x + 'px');
                card.style.setProperty('--gy', y + 'px');
                card.style.transform = 'perspective(900px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) translateY(-4px)';
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
            });
        });

        updatePayButtonState(0);
        hydrateCartFromMenuSelection();
    });
</script>

@endsection