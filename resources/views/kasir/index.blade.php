@extends('layouts.master')

@section('title', 'Kasir Offline (POS) | Toast.district')

@section('content')

<style>
    .kasir-page {
        background: #f8f5ef;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .kasir-heading {
        font-size: clamp(2.1rem, 4.5vw, 3.2rem);
        font-weight: 800;
        letter-spacing: 2px;
        color: #30251f;
        line-height: 1.08;
    }

    .kasir-subtitle {
        color: #8b7565;
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .kasir-panel {
        background: #fffdf9;
        border: 1px solid #eee5da;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 8px 24px rgba(76, 52, 34, 0.05);
    }

    .kasir-filter-btn {
        border: 1px solid #9b806b;
        color: #71543f;
        background: transparent;
        border-radius: 30px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: .25s;
    }

    .kasir-filter-btn:hover,
    .kasir-filter-btn.active {
        background: #594333;
        color: #fff;
        border-color: #594333;
    }

    .kasir-search {
        border: 1px solid #e0d5c8;
        border-radius: 30px;
        padding: 10px 18px;
        background: #fffdf9;
    }

    .kasir-search:focus {
        border-color: #9b806b;
        box-shadow: 0 0 0 .2rem rgba(155, 128, 107, .15);
    }

    .pos-menu-card {
        background: #fffdf9;
        border: 1px solid #eee5da;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: .25s ease;
    }

    .pos-menu-card:hover:not(.is-sold-out) {
        transform: translateY(-5px);
        box-shadow: 0 12px 26px rgba(76, 52, 34, .1);
    }

    .pos-menu-card.is-sold-out {
        opacity: 0.68;
        background: #f5f0e8;
    }

    .pos-menu-visual {
        aspect-ratio: 4 / 3;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        padding: 12px;
        border-bottom: 1px solid #f1eae0;
        overflow: hidden;
    }

    .pos-menu-visual img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform .3s ease;
    }

    .pos-menu-card:hover:not(.is-sold-out) .pos-menu-visual img {
        transform: scale(1.04);
    }

    .pos-menu-visual i {
        font-size: 56px;
        color: #8b7059;
    }

    .badge-sweet {
        background: #f5e3d6;
        color: #9a5738;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 30px;
    }

    .badge-salted {
        background: #e8e5d8;
        color: #596342;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 30px;
    }

    .pos-menu-title {
        font-size: 16px;
        font-weight: 700;
        color: #3c2d24;
        margin: 10px 0 6px;
    }

    .pos-menu-price {
        font-size: 17px;
        font-weight: 800;
        color: #76543c;
    }

    .btn-pos-add {
        background: #594333;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
        width: 100%;
        transition: .2s;
    }

    .btn-pos-add:hover:not(:disabled) {
        background: #30251f;
        color: #fff;
    }

    .btn-pos-add:disabled {
        background: #c8bdb0;
        color: #5a4e45;
        cursor: not-allowed;
    }

    .inline-pos-warning {
        display: none;
        background: #fdf2ee;
        border: 1px solid #e7b9a8;
        color: #9a3f26;
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 12.5px;
        font-weight: 600;
        margin-top: 12px;
        align-items: center;
        gap: 8px;
        animation: fadeSlideInPos .2s ease-out;
    }

    .inline-pos-warning.show {
        display: flex;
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

    .cart-box {
        border-top: 1px solid #eee5da;
        border-bottom: 1px solid #eee5da;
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
        border-bottom: 1px dashed #e6dcd0;
    }

    .cart-row:last-child {
        border-bottom: none;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #9b806b;
        background: #fffdf9;
        color: #3c2d24;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: #594333;
        color: #fff;
    }

    .qty-input-pos {
        width: 52px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #cbbba8;
        background: #ffffff;
        color: #30251f;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        padding: 0 4px;
    }

    .qty-input-pos:focus {
        outline: none;
        border-color: #594333;
        box-shadow: 0 0 0 .15rem rgba(89, 67, 51, .15);
    }

    .form-control-toast,
    .form-select-toast {
        border: 1px solid #e0d5c8;
        border-radius: 12px;
        background: #ffffff;
        color: #3c2d24;
        padding: 9px 12px;
    }

    .form-control-toast:focus,
    .form-select-toast:focus {
        border-color: #9b806b;
        box-shadow: 0 0 0 .2rem rgba(155, 128, 107, .15);
    }

    .payment-toggle-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .payment-option-btn {
        border: 1px solid #d9cec1;
        background: #fffdf9;
        color: #49372b;
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: .2s;
    }

    .payment-option-btn.active {
        background: #594333;
        color: #fff;
        border-color: #594333;
    }

    .qris-note-card {
        background: #f8f3ec;
        border: 1px dashed #c9b7a4;
        border-radius: 14px;
        padding: 11px 13px;
        margin: 10px 0 16px;
        font-size: 12.5px;
        color: #49372b;
    }

    .change-card {
        background: #f3ece2;
        border: 1px solid #e4d8c8;
        border-radius: 14px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 12px 0 16px;
    }

    .btn-checkout-toast {
        background: #30251f;
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 12px 18px;
        font-weight: 700;
        width: 100%;
        transition: .2s;
    }

    .btn-checkout-toast:hover:not(:disabled) {
        background: #594333;
        color: #fff;
    }

    .btn-checkout-toast:disabled {
        background: #c8bdb0;
        color: #6b5e54;
        cursor: not-allowed;
    }
</style>

<section class="kasir-page"
         data-has-errors="{{ $errors->any() ? '1' : '0' }}"
         data-kasir-url="{{ route('kasir.index') }}">
    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <p class="kasir-subtitle mb-2">TOAST.DISTRICT POINT OF SALE</p>
                <h1 class="kasir-heading mb-1">KASIR OFFLINE</h1>
                <p class="text-muted mb-0">
                    Kelola pesanan di tempat, pilih metode bayar tunai atau QRIS, dan perbarui stok otomatis.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/menu') }}" class="btn btn-toast-outline">
                    <i class="bi bi-grid me-1"></i> Lihat Menu
                </a>
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('owner.menus.index') }}" class="btn btn-toast">
                        <i class="bi bi-box-seam me-1"></i> Kelola Stok
                    </a>
                @endif
            </div>
        </div>

        <hr style="border-top: 1px solid #d9cec1; margin-bottom: 28px;">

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
                                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3" style="border-color:#e0d5c8;">
                                    <i class="bi bi-search text-muted"></i>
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
                                <div class="pos-menu-card {{ $isAvailable ? '' : 'is-sold-out' }}">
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
                                                    <span class="badge rounded-pill" style="background:#efe6dc;color:#49372b;">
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
                        <h4 class="fw-bold mb-0" style="color:#3c2d24;">Keranjang Pesanan</h4>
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
                            <label for="nama_pemesan" class="form-label fw-semibold small" style="color:#49372b;">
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
                            <label for="metode_pengambilan" class="form-label fw-semibold small" style="color:#49372b;">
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
                            <span class="fw-bold" style="color:#49372b;">Total Tagihan</span>
                            <span id="posTotalText" class="fs-5 fw-bold" style="color:#30251f;">Rp0</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small d-block" style="color:#49372b;">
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
                                <label for="nominal_dibayar" class="form-label fw-semibold small" style="color:#49372b;">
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
                                <span class="fw-semibold small" style="color:#49372b;">Kembalian</span>
                                <span id="posKembalianText" class="fw-bold fs-6" style="color:#596342;">Rp0</span>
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
                            <label for="catatan_khusus" class="form-label fw-semibold small" style="color:#49372b;">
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
                        <div class="fw-bold small" style="color:#3c2d24;">${safeName}</div>
                        <div class="text-muted" style="font-size:12px;">
                            ${formatIdr(item.price)} x ${item.qty} = <strong style="color:#76543c;">${formatIdr(subtotal)}</strong>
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
            changeEl.style.color = '#596342';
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

    if (hasValidationErrors) {
        setPaymentMethod(getPaymentMethod());
        recalculateCart();
    } else {
        resetKasirForm();
    }
</script>

@endsection