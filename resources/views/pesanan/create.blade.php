@extends('layouts.master')

@section('title', 'Pesan Mandiri | Toast.district')

@section('content')

<style>
    .order-page {
        background: #f8f5ef;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .order-heading {
        font-size: clamp(2.1rem, 4.5vw, 3.1rem);
        font-weight: 800;
        letter-spacing: 2px;
        color: #30251f;
        line-height: 1.08;
    }

    .order-subtitle {
        color: #8b7565;
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .order-panel {
        background: #fffdf9;
        border: 1px solid #eee5da;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 8px 24px rgba(76, 52, 34, 0.05);
    }

    .menu-card-client {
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

    .menu-card-client:hover:not(.is-sold-out) {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(76, 52, 34, .09);
    }

    .menu-card-client.is-sold-out {
        opacity: 0.65;
        background: #f5f0e8;
    }

    .menu-thumb {
        aspect-ratio: 4 / 3;
        width: 100%;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        border-bottom: 1px solid #f1eae0;
    }

    .menu-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .btn-order-add {
        background: #594333;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
        width: 100%;
    }

    .btn-order-add:hover:not(:disabled) {
        background: #30251f;
        color: #fff;
    }

    .btn-order-add:disabled {
        background: #c8bdb0;
        color: #5a4e45;
        cursor: not-allowed;
    }

    .inline-cart-warning {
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
        animation: fadeSlideIn .2s ease-out;
    }

    .inline-cart-warning.show {
        display: flex;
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

    .order-cart-box {
        border-top: 1px solid #eee5da;
        border-bottom: 1px solid #eee5da;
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
        border-bottom: 1px dashed #e6dcd0;
    }

    .order-cart-row:last-child {
        border-bottom: none;
    }

    .qty-mini-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #9b806b;
        background: #fffdf9;
        color: #3c2d24;
        font-weight: 700;
    }

    .qty-mini-btn:hover {
        background: #594333;
        color: #fff;
    }

    .qty-manual-input {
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

    .qty-manual-input:focus {
        outline: none;
        border-color: #594333;
        box-shadow: 0 0 0 2px rgba(89, 67, 51, 0.14);
    }

    .qris-generator-box {
        background: #f8f3ec;
        border: 1px dashed #cbbba8;
        border-radius: 16px;
        padding: 14px;
        margin-bottom: 16px;
        text-align: center;
    }

    .qris-amount-badge {
        display: inline-block;
        background: #30251f;
        color: #fff;
        font-weight: 800;
        font-size: 16px;
        padding: 6px 14px;
        border-radius: 999px;
        margin: 6px 0 10px;
    }

    .qris-visual-frame {
        min-height: 176px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 6px auto 8px;
    }

    .qris-visual-frame img {
        width: 168px;
        height: 168px;
        object-fit: contain;
        border-radius: 10px;
        background: #fffdf9;
        padding: 6px;
        border: 1px solid #e5dacb;
    }

    .btn-sim-paid {
        background: #e8e5d8;
        color: #3c4529;
        border: 1px solid #b6be9c;
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 8px;
    }

    .btn-sim-paid:hover:not(:disabled) {
        background: #596342;
        color: #fff;
        border-color: #596342;
    }

    .btn-sim-paid:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .btn-submit-order {
        background: #30251f;
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 12px 18px;
        font-weight: 700;
        width: 100%;
    }

    .btn-submit-order:hover:not(:disabled) {
        background: #594333;
        color: #fff;
    }

    .btn-submit-order:disabled {
        background: #c8bdb0;
        color: #6b5e54;
        cursor: not-allowed;
    }

    .payment-success-overlay {
        position: fixed;
        inset: 0;
        background: rgba(48, 37, 31, 0.55);
        backdrop-filter: blur(3px);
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
        background: #fffdf9;
        border: 1px solid #eee5da;
        border-radius: 24px;
        padding: 32px 26px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 45px rgba(48, 37, 31, 0.25);
        animation: popInCard .28s ease-out;
    }

    .check-circle-anim {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: #e8f1e4;
        color: #4f6d3b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        margin-bottom: 14px;
        animation: pulseCheck .55s ease;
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
</style>

<section class="order-page" data-order-url="{{ route('pelanggan.order') }}">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <p class="order-subtitle mb-2">TOAST.DISTRICT SELF ORDER</p>
                <h1 class="order-heading mb-1">PESAN &amp; TINGGAL AMBIL</h1>
                <p class="text-muted mb-0">
                    Pilih menu favoritmu sendiri, isi nama pemesan, lalu ambil pesanan di outlet saat sudah siap.
                </p>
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
                                <div class="menu-card-client {{ $isAvailable ? '' : 'is-sold-out' }}">
                                    <div class="menu-thumb">
                                        @if($menu->gambar)
                                            <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                        @else
                                            <i class="bi {{ $menu->kategori === 'manis' ? 'bi-cup-hot' : 'bi-egg-fried' }}" style="font-size:48px;color:#8b7059;"></i>
                                        @endif
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                                        <div>
                                            <div class="mb-2">
                                                <span class="badge rounded-pill" style="background:#f5e3d6;color:#9a5738;">
                                                    {{ $menu->kategori === 'manis' ? 'Sweet' : 'Salted' }}
                                                </span>
                                            </div>
                                            <h6 class="fw-bold mb-1" style="color:#3c2d24;">{{ $menu->nama_menu }}</h6>
                                        </div>
                                        <div>
                                            <div class="fw-bold mb-2" style="color:#76543c;">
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
                        <h4 class="fw-bold mb-0" style="color:#3c2d24;">Ringkasan Pesanan</h4>
                        <button type="button" id="btnRefreshClientOrder" class="btn btn-sm btn-toast-outline px-3 py-1" title="Reset pesanan dan perbarui stok terbaru">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                        </button>
                    </div>

                    <form action="{{ route('pelanggan.order.store') }}" method="POST" id="clientOrderForm">
                        @csrf
                        <input type="hidden" name="metode_pembayaran" value="qris">
                        <input type="hidden" id="nominal_dibayar" name="nominal_dibayar" value="0">

                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label fw-semibold small" style="color:#49372b;">
                                Nama Pemesan
                            </label>
                            <input type="text"
                                id="nama_pemesan"
                                name="nama_pemesan"
                                class="form-control"
                                value="{{ old('nama_pemesan', auth()->user()->name ?? '') }}"
                                placeholder="Contoh: Raka / Atas Nama"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp_pemesan" class="form-label fw-semibold small" style="color:#49372b;">
                                No. WhatsApp / HP (Opsional)
                            </label>
                            <input type="text"
                                id="no_hp_pemesan"
                                name="no_hp_pemesan"
                                class="form-control"
                                value="{{ old('no_hp_pemesan') }}"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="mb-3">
                            <label for="metode_pengambilan" class="form-label fw-semibold small" style="color:#49372b;">
                                Cara Pengambilan
                            </label>
                            <select id="metode_pengambilan" name="metode_pengambilan" class="form-select" required>
                                <option value="pick_up" {{ old('metode_pengambilan', 'pick_up') === 'pick_up' ? 'selected' : '' }}>
                                    Pick-Up (Pesan Sendiri &amp; Tinggal Ambil)
                                </option>
                                <option value="dine_in" {{ old('metode_pengambilan') === 'dine_in' ? 'selected' : '' }}>
                                    Dine-In (Makan di Outlet)
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small d-block" style="color:#49372b;">
                                Metode Pembayaran
                            </label>
                            <div class="p-2 px-3 rounded-3 border bg-light small fw-bold" style="color:#3c2d24;border-color:#e0d5c8 !important;">
                                <i class="bi bi-qr-code-scan me-1"></i> QRIS
                            </div>
                        </div>

                        <!-- Banner Pesan Langsung di Layar (Pengganti alert browser) -->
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
                            <span class="fw-bold" style="color:#49372b;">Total Bayar (QRIS)</span>
                            <span id="clientTotalText" class="fs-5 fw-bold" style="color:#30251f;">Rp0</span>
                        </div>

                        <div id="clientQrisBox" class="qris-generator-box">
                            <div class="small fw-bold text-uppercase" style="color:#8b7565;letter-spacing:1.2px;">
                                QRIS TOAST.DISTRICT
                            </div>
                            <div id="qrisGeneratedNominal" class="qris-amount-badge">Rp0</div>

                            <div class="qris-visual-frame">
                                <canvas id="qrisCanvas" style="display:none;"></canvas>
                                <img id="qrisFallbackImg" alt="QRIS Toast.district" style="display:none;">
                                <span id="qrisPlaceholderText" class="text-muted small">
                                    Pilih menu untuk generate QRIS otomatis.
                                </span>
                            </div>

                            <div id="qrisPayloadText" class="text-muted" style="font-size:11px;word-break:break-all;">
                                Menunggu total pesanan...
                            </div>

                            <button type="button" id="btnSimulatePaid" class="btn-sim-paid" disabled>
                                <i class="bi bi-check2-circle me-1"></i> Simulasi Bayar QRIS Berhasil
                            </button>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_khusus" class="form-label fw-semibold small" style="color:#49372b;">
                                Catatan (Opsional)
                            </label>
                            <input type="text"
                                id="catatan_khusus"
                                name="catatan_khusus"
                                class="form-control"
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
        <h5 class="fw-bold mb-1" style="color:#30251f;">Pembayaran QRIS Berhasil!</h5>
        <p class="text-muted small mb-0">
            Pesanan kamu sedang otomatis dibuat dan disimpan ke sistem...
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
<script>
    const clientCart = {};
    let inlineAlertTimer = null;
    const orderPageUrl = document.querySelector('.order-page').dataset.orderUrl;
    const formatRupiah = (val) => 'Rp' + Math.max(0, Math.round(val)).toLocaleString('id-ID');

    function showInlineAlert(message) {
        const alertBox = document.getElementById('clientInlineAlert');
        const alertText = document.getElementById('clientInlineAlertText');
        if (!alertBox || !alertText) return;

        alertText.textContent = message;
        alertBox.classList.add('show');

        if (inlineAlertTimer) clearTimeout(inlineAlertTimer);
        inlineAlertTimer = setTimeout(() => {
            alertBox.classList.remove('show');
        }, 4000);
    }

    function hideInlineAlert() {
        const alertBox = document.getElementById('clientInlineAlert');
        if (alertBox) alertBox.classList.remove('show');
        if (inlineAlertTimer) clearTimeout(inlineAlertTimer);
    }

    function resetClientOrder() {
        Object.keys(clientCart).forEach((key) => {
            delete clientCart[key];
        });

        hideInlineAlert();
        document.getElementById('no_hp_pemesan').value = '';
        document.getElementById('metode_pengambilan').value = 'pick_up';
        document.getElementById('catatan_khusus').value = '';
        renderClientCart();
    }

    function getClientTotal() {
        return Object.values(clientCart).reduce((acc, item) => acc + (item.price * item.qty), 0);
    }

    function updateQrisGenerator(total) {
        const nominalHidden = document.getElementById('nominal_dibayar');
        const nominalBadge = document.getElementById('qrisGeneratedNominal');
        const payloadEl = document.getElementById('qrisPayloadText');
        const canvasEl = document.getElementById('qrisCanvas');
        const fallbackImg = document.getElementById('qrisFallbackImg');
        const placeholderEl = document.getElementById('qrisPlaceholderText');
        const simBtn = document.getElementById('btnSimulatePaid');

        const roundedTotal = Math.max(0, Math.round(total));
        nominalHidden.value = String(roundedTotal);
        nominalBadge.textContent = formatRupiah(roundedTotal);

        if (roundedTotal <= 0) {
            canvasEl.style.display = 'none';
            fallbackImg.style.display = 'none';
            placeholderEl.style.display = 'inline';
            placeholderEl.textContent = 'Pilih menu untuk generate QRIS otomatis.';
            payloadEl.textContent = 'Menunggu total pesanan...';
            simBtn.disabled = true;
            return;
        }

        simBtn.disabled = false;
        const buyerName = (document.getElementById('nama_pemesan').value || 'CLIENT').trim().toUpperCase();
        const qrisPayload = `TOASTDISTRICT|QRIS|AMOUNT:${roundedTotal}|BUYER:${buyerName}`;
        payloadEl.textContent = `Nominal otomatis: ${formatRupiah(roundedTotal)} • Ref: ${qrisPayload}`;

        const renderFallbackImage = () => {
            canvasEl.style.display = 'none';
            placeholderEl.style.display = 'none';
            fallbackImg.style.display = 'block';
            fallbackImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=168x168&margin=6&color=30251f&bgcolor=fffdf9&data=' + encodeURIComponent(qrisPayload);
        };

        if (window.QRCode && typeof window.QRCode.toCanvas === 'function') {
            window.QRCode.toCanvas(canvasEl, qrisPayload, {
                width: 168,
                margin: 2,
                color: {
                    dark: '#30251f',
                    light: '#fffdf9'
                }
            }, function (err) {
                if (err) {
                    renderFallbackImage();
                } else {
                    fallbackImg.style.display = 'none';
                    placeholderEl.style.display = 'none';
                    canvasEl.style.display = 'block';
                }
            });
        } else {
            renderFallbackImage();
        }
    }

    function onQrisPaymentSuccess() {
        const total = getClientTotal();
        const form = document.getElementById('clientOrderForm');
        const overlay = document.getElementById('paymentSuccessOverlay');

        if (total <= 0 || !form) return;

        document.getElementById('nominal_dibayar').value = String(Math.round(total));
        overlay.classList.add('show');

        setTimeout(() => {
            form.submit();
        }, 900);
    }

    function addClientItem(id, name, price, maxStock) {
        if (maxStock <= 0) {
            showInlineAlert('Maaf, "' + name + '" sedang habis.');
            return;
        }

        if (!clientCart[id]) {
            clientCart[id] = { id, name, price, qty: 1, maxStock };
            hideInlineAlert();
        } else {
            if (clientCart[id].qty >= maxStock) {
                showInlineAlert('Maksimal pesanan untuk "' + name + '" hanya ' + maxStock + ' porsi.');
                return;
            }
            clientCart[id].qty += 1;
            hideInlineAlert();
        }
        renderClientCart();
    }

    function updateClientQty(id, delta) {
        if (!clientCart[id]) return;
        const nextQty = clientCart[id].qty + delta;
        if (nextQty <= 0) {
            delete clientCart[id];
            hideInlineAlert();
        } else if (nextQty > clientCart[id].maxStock) {
            showInlineAlert('Maksimal pesanan untuk "' + clientCart[id].name + '" hanya ' + clientCart[id].maxStock + ' porsi.');
            return;
        } else {
            clientCart[id].qty = nextQty;
            hideInlineAlert();
        }
        renderClientCart();
    }

    function setManualClientQty(id, rawValue) {
        if (!clientCart[id]) return;

        const item = clientCart[id];
        if (rawValue === '') return;

        const parsed = parseInt(rawValue, 10);
        if (Number.isNaN(parsed) || parsed < 1) {
            delete clientCart[id];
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
    }

    function renderClientCart() {
        const box = document.getElementById('clientCartBox');
        const hidden = document.getElementById('clientCartHiddenInputs');
        const list = Object.values(clientCart);
        const submitBtn = document.getElementById('clientSubmitBtn');

        hidden.innerHTML = '';

        if (list.length === 0) {
            box.innerHTML = '<div class="text-muted text-center py-4 small">Belum ada menu dipilih. Klik <strong>Tambah ke Pesanan</strong>.</div>';
            document.getElementById('clientTotalText').textContent = 'Rp0';
            if (submitBtn) submitBtn.disabled = true;
            updateQrisGenerator(0);
            return;
        }

        let html = '';
        let total = 0;

        list.forEach((item, idx) => {
            const sub = item.price * item.qty;
            total += sub;
            html += `
                <div class="order-cart-row">
                    <div>
                        <div class="fw-bold small" style="color:#3c2d24;">${item.name}</div>
                        <div class="text-muted" style="font-size:12px;">
                            ${formatRupiah(item.price)} x ${item.qty} = <strong>${formatRupiah(sub)}</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="qty-mini-btn" onclick="updateClientQty(${item.id}, -1)">-</button>
                        <input type="number"
                            class="qty-manual-input"
                            min="1"
                            max="${item.maxStock}"
                            value="${item.qty}"
                            aria-label="Jumlah ${item.name}"
                            onchange="setManualClientQty(${item.id}, this.value)"
                            onkeydown="if (event.key === 'Enter') { event.preventDefault(); setManualClientQty(${item.id}, this.value); }">
                        <button type="button" class="qty-mini-btn" onclick="updateClientQty(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;

            hidden.innerHTML += `
                <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">
            `;
        });

        box.innerHTML = html;
        document.getElementById('clientTotalText').textContent = formatRupiah(total);
        if (submitBtn) submitBtn.disabled = total <= 0;
        updateQrisGenerator(total);
    }

    document.querySelectorAll('.btn-add-client-menu').forEach((btn) => {
        btn.addEventListener('click', function () {
            addClientItem(
                Number(this.dataset.id),
                this.dataset.name,
                parseFloat(this.dataset.price) || 0,
                parseInt(this.dataset.stock, 10) || 0
            );
        });
    });

    document.getElementById('btnRefreshClientOrder').addEventListener('click', function () {
        resetClientOrder();
        window.location.href = orderPageUrl;
    });

    document.getElementById('nama_pemesan').addEventListener('input', function () {
        if (this.value.trim()) hideInlineAlert();
        updateQrisGenerator(getClientTotal());
    });

    document.getElementById('btnSimulatePaid').addEventListener('click', function () {
        const namaInput = document.getElementById('nama_pemesan');
        if (!namaInput.value.trim()) {
            namaInput.focus();
            showInlineAlert('Isi nama pemesan dulu sebelum simulasi pembayaran.');
            return;
        }
        hideInlineAlert();
        onQrisPaymentSuccess();
    });

    updateQrisGenerator(0);
</script>

@endsection