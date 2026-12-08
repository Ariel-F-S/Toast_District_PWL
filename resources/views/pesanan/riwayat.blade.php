@extends('layouts.master')

@section('title', 'Pesanan Saya | Toast.district')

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

    @keyframes clientOrdHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes clientOrdCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes clientOrdShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes cancelModalPop {
        from {
            opacity: 0;
            transform: scale(0.92) translateY(10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    /* =========================================
1. HEADER DARK LUXURY
       ========================================= */
    .client-ord-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .client-ord-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .client-ord-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .client-ord-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .client-ord-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.1rem, 4.5vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: clientOrdHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .client-ord-subtitle {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    .btn-client-ord-amber {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso) !important;
        border: none;
        border-radius: 50px;
        padding: 10px 24px;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        animation: clientOrdCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-client-ord-amber::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: clientOrdShineSweep 2.8s infinite;
    }

    .btn-client-ord-amber:hover {
        transform: translateY(-2px) scale(1.04);
    }

    /* =========================================
2. KARTU RIWAYAT PESANAN
       ========================================= */
    .client-ord-page-wrap {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
        padding: 46px 0 76px;
    }

    .client-ord-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 22px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .client-ord-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.13);
    }

    .client-ord-card-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(240px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.24), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .client-ord-card:hover .client-ord-card-sheen {
        opacity: 1;
    }

    .client-ord-code {
        font-weight: 800;
        color: var(--td-espresso);
    }

    .client-ord-meta-label {
        color: #7D6C5E;
    }

    .client-ord-items-box {
        border-top: 1px dashed #E3D3C0;
        border-bottom: 1px dashed #E3D3C0;
        padding: 10px 0;
        margin: 12px 0 14px;
        font-size: 13px;
        color: var(--td-espresso);
    }

    .client-ord-item-subtotal {
        font-weight: 700;
        color: var(--td-caramel);
    }

    .client-ord-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 800;
        color: var(--td-espresso);
    }

    .client-ord-total-amount {
        font-size: 1.1rem;
        color: var(--td-caramel);
    }

    .client-ord-empty-card {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 48px 24px;
        text-align: center;
        color: #7D6C5E;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .status-menunggu {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        font-weight: 800;
    }

    .status-siap {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 800;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 800;
    }

    .status-batal {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-weight: 800;
    }

    .status-default {
        background: #f5e3d6;
        color: #9a5738;
        border: 1px solid #ebd1bf;
        font-weight: 800;
    }

    .badge-bayar-qris {
        background: #ccfbf1;
        color: #0f766e;
        border: 1px solid #5eead4;
        font-weight: 800;
    }

    .badge-bayar-bca {
        background: #e0e7ff;
        color: #3730a3;
        border: 1px solid #a5b4fc;
        font-weight: 800;
    }

    .badge-bayar-bri {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #7dd3fc;
        font-weight: 800;
    }

    .badge-bayar-bni {
        background: #ffedd5;
        color: #c2410c;
        border: 1px solid #fdba74;
        font-weight: 800;
    }

    .badge-bayar-tunai {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
        font-weight: 800;
    }

    .badge-status-lunas {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        font-weight: 800;
    }

    .badge-status-pending {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
        font-weight: 800;
    }

    .badge-status-dp {
        background: #fef9c3;
        color: #a16207;
        border: 1px solid #fde047;
        font-weight: 800;
    }

    .client-ord-va-box {
        background: #FFF9F2;
        border: 1px dashed #C87D4B;
        border-radius: 14px;
        padding: 10px 12px;
        margin-top: 10px;
        font-size: 12px;
        color: var(--td-espresso);
    }

    .client-ord-va-number {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        font-weight: 800;
        color: #24140C;
        letter-spacing: 0.4px;
        word-break: break-all;
    }

    .btn-copy-va {
        background: #F8F3EA;
        color: #24140C;
        border: 1px solid #E3D3C0;
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .btn-copy-va:hover {
        background: #F2B06B;
        border-color: #C87D4B;
    }

    .client-ord-pay-actions {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-top: 10px;
    }

    .btn-bayar-pesanan {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 800;
        width: 100%;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-bayar-pesanan:hover {
        color: var(--td-espresso);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(200, 125, 75, 0.32);
    }

    .btn-web-midtrans {
        background: #FFF9F2;
        color: var(--td-espresso);
        border: 1.5px dashed #C87D4B;
        border-radius: 50px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        width: 100%;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .btn-web-midtrans:hover {
        background: #F6E9D8;
        color: var(--td-espresso);
        transform: translateY(-1px);
    }

    .btn-cek-midtrans {
        background: linear-gradient(135deg, #24140C, #3F2417);
        color: #F2B06B;
        border: none;
        border-radius: 50px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .btn-cek-midtrans:hover {
        opacity: 0.92;
        transform: translateY(-1px);
    }

    .btn-batal-pesanan {
        background: #FFFFFF;
        color: #b91c1c;
        border: 1.5px solid #fca5a5;
        border-radius: 50px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .btn-batal-pesanan:hover {
        background: #fee2e2;
        color: #991b1b;
        border-color: #f87171;
    }

    /* MODAL KONFIRMASI BATAL DI TENGAH LAYAR */
    .cancel-confirm-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(26, 15, 10, 0.72);
        backdrop-filter: blur(5px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2200;
        padding: 20px;
    }

    .cancel-confirm-backdrop.show {
        display: flex;
    }

    .cancel-confirm-modal {
        background: #24140C;
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        border-radius: 24px;
        padding: 28px 24px;
        max-width: 400px;
        width: 100%;
        text-align: center;
        box-shadow: 0 26px 56px rgba(0, 0, 0, 0.6);
        animation: cancelModalPop 0.24s ease-out;
    }

    .cancel-confirm-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(248, 113, 113, 0.14);
        color: #fca5a5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 14px;
    }

    .btn-cancel-keep {
        background: rgba(248, 243, 234, 0.1);
        color: var(--td-cream);
        border: 1px solid rgba(248, 243, 234, 0.24);
        border-radius: 50px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-cancel-keep:hover {
        background: rgba(248, 243, 234, 0.18);
    }

    .btn-cancel-proceed {
        background: #dc2626;
        color: #FFFFFF;
        border: none;
        border-radius: 50px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .btn-cancel-proceed:hover {
        background: #b91c1c;
        transform: translateY(-1px);
    }
</style>

<!-- HEADER HERO -->
<section class="client-ord-hero-dark" id="clientOrdHeroDark">
    <div class="client-ord-hero-grid"></div>
    <div class="client-ord-hero-spotlight" id="clientOrdHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <p class="client-ord-kicker mb-2">TOAST.DISTRICT CLIENT ORDERS</p>
                <h1 class="client-ord-heading mb-1">PESANAN SAYA</h1>
                <p class="client-ord-subtitle mb-0">
                    Pantau status pesanan kamu di sini (diperbarui langsung oleh kasir).
                </p>
            </div>
            <div>
                <a href="{{ route('pelanggan.order') }}" class="btn-client-ord-amber">
                    <i class="bi bi-plus-circle-fill"></i> Pesan Lagi
                </a>
            </div>
        </div>
    </div>
</section>

<section class="client-ord-page-wrap"
         id="clientOrdPageWrap"
         data-status-url="{{ route('pelanggan.order.midtrans_status') }}"
         data-csrf="{{ csrf_token() }}">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            </div>
        @endif

        @php
            $sortedOrders = $orders->sortBy(function ($order) {
                $status = strtolower((string) ($order->status_pesanan ?? 'menunggu'));
                $statusBayar = strtolower((string) ($order->status_pembayaran ?? 'belum_lunas'));

                $isBatal = str_contains($status, 'batal') || str_contains($status, 'tolak') || $statusBayar === 'dibatalkan';
                if ($isBatal) {
                    return 5;
                }

                $isSelesai = str_contains($status, 'selesai') || str_contains($status, 'diambil');
                if ($isSelesai) {
                    return 4;
                }

                $isSiap = str_contains($status, 'siap') || str_contains($status, 'proses') || str_contains($status, 'dimasak');
                if ($isSiap) {
                    return 3;
                }

                $isMenunggu = str_contains($status, 'menunggu') || str_contains($status, 'pending');
                if ($statusBayar !== 'lunas') {
                    return 1;
                }

                if ($isMenunggu) {
                    return 2;
                }

                return 3;
            });
        @endphp

        <div class="row g-3">
            @forelse($sortedOrders as $order)
                @php
                    $items = $detailsByOrder[$order->id] ?? [];
                    $status = strtolower($order->status_pesanan);
                    $rawWaktu = $order->created_at ?? $order->tanggal_transaksi ?? null;
                    $waktuOrder = $rawWaktu ? \Carbon\Carbon::parse($rawWaktu)->timezone('Asia/Jakarta') : null;

                    $badgeClass = match (true) {
                        str_contains($status, 'menunggu'),
                        str_contains($status, 'pending') => 'status-menunggu',

                        str_contains($status, 'siap'),
                        str_contains($status, 'proses'),
                        str_contains($status, 'dimasak') => 'status-siap',

                        str_contains($status, 'selesai'),
                        str_contains($status, 'diambil') => 'status-selesai',

                        str_contains($status, 'batal'),
                        str_contains($status, 'tolak') => 'status-batal',

                        default => 'status-default',
                    };

                    $rawMetode = strtolower($order->metode_pembayaran ?? '');
                    $rawJenis = strtolower($order->jenis_pembayaran ?? 'qris');
                    $bayarKey = ($rawMetode !== '' && !($rawMetode === 'cash' && $rawJenis === 'qris')) ? $rawMetode : $rawJenis;
                    $bayarLabel = match ($bayarKey) {
                        'bca_va', 'bca' => 'BCA VA',
                        'bri_va', 'bri' => 'BRI VA',
                        'bni_va', 'bni' => 'BNI VA',
                        'cash', 'tunai' => 'TUNAI',
                        default => strtoupper(str_replace('_', ' ', $bayarKey)),
                    };
                    $bayarClass = match ($bayarKey) {
                        'bca_va', 'bca' => 'badge-bayar-bca',
                        'bri_va', 'bri' => 'badge-bayar-bri',
                        'bni_va', 'bni' => 'badge-bayar-bni',
                        'cash', 'tunai' => 'badge-bayar-tunai',
                        default => 'badge-bayar-qris',
                    };
                    $statusBayarKey = strtolower($order->status_pembayaran ?? 'belum_lunas');
                    $statusBayarClass = match ($statusBayarKey) {
                        'lunas' => 'badge-status-lunas',
                        'dp' => 'badge-status-dp',
                        default => 'badge-status-pending',
                    };
                    $isMenunggu = str_contains($status, 'menunggu') || str_contains($status, 'pending');
                    $isBatal = str_contains($status, 'batal') || str_contains($status, 'tolak');
                    $bisaBayarOnline = !$isBatal && $statusBayarKey !== 'lunas' && !in_array($bayarKey, ['cash', 'tunai'], true);
                    $bisaDibatalkan = $isMenunggu && !$isBatal && $statusBayarKey !== 'lunas';

                    $vaNumber = $order->va_number ?? ($order->virtual_account ?? ($order->nomor_va ?? ''));
                    $paymentUrl = $order->payment_url ?? ($order->redirect_url ?? ($order->snap_redirect_url ?? ''));
                    $snapToken = $order->snap_token ?? '';
                    $midtransWebUrl = config('midtrans.is_production') ? 'https://app.midtrans.com/' : 'https://simulator.sandbox.midtrans.com/';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="client-ord-card js-client-ord-tilt" data-order-code="{{ $order->kode_pesanan }}">
                        <div class="client-ord-card-sheen"></div>
                        <div class="position-relative z-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="client-ord-code">{{ $order->kode_pesanan }}</span>
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status_pesanan)) }}
                                </span>
                            </div>

                            <div class="small mb-1">
                                <span class="client-ord-meta-label">Pemesan:</span>
                                <strong>{{ $order->nama_pemesan }}</strong>
                            </div>
                            <div class="small mb-1">
                                <span class="client-ord-meta-label">Pengambilan:</span>
                                <span>{{ $order->metode_pengambilan === 'dine_in' ? 'Dine-In' : 'Pick-Up (Ambil Sendiri)' }}</span>
                            </div>
                            <div class="small mb-1">
                                <span class="client-ord-meta-label">Pembayaran:</span>
                                <span class="badge rounded-pill px-2 py-1 {{ $bayarClass }}">{{ $bayarLabel }}</span>
                                <span class="badge rounded-pill px-2 py-1 ms-1 {{ $statusBayarClass }}">{{ strtoupper(str_replace('_', ' ', $statusBayarKey)) }}</span>
                            </div>
                            <div class="small mb-1">
                                <span class="client-ord-meta-label">Tanggal:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->translatedFormat('d M Y') : '-' }}</strong>
                            </div>
                            <div class="small mb-2">
                                <span class="client-ord-meta-label">Waktu:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->format('H:i') . ' WIB' : '-' }}</strong>
                            </div>

                            <div class="client-ord-items-box">
                                @foreach($items as $detail)
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $detail->jumlah }}x {{ $detail->nama_menu }}</span>
                                        <span class="client-ord-item-subtotal">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="position-relative z-1">
                            <div class="client-ord-total-row">
                                <span>Total</span>
                                <span class="client-ord-total-amount">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>

                            @if($bisaBayarOnline)
                                <div class="client-ord-va-box js-va-box" @if(empty($vaNumber) && empty($paymentUrl)) style="display:none;" @endif>
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <strong class="js-va-label">
                                            {{ !empty($vaNumber) ? 'Nomor VA (' . $bayarLabel . ')' : 'Instruksi Pembayaran ' . $bayarLabel }}
                                        </strong>
                                        @if(!empty($vaNumber))
                                            <button type="button" class="btn-copy-va js-copy-va" data-va="{{ $vaNumber }}">
                                                <i class="bi bi-clipboard"></i> Salin
                                            </button>
                                        @endif
                                    </div>
                                    <div class="client-ord-va-number js-va-number">{{ $vaNumber }}</div>
                                    <div class="text-muted mt-1 js-va-hint" style="font-size: 11px;">
                                        Transfer tepat Rp{{ number_format($order->total_harga, 0, ',', '.') }}, lalu klik Cek Status Pembayaran Midtrans.
                                    </div>
                                    <div class="mt-2 js-va-link-wrap" @if(empty($paymentUrl)) style="display:none;" @endif>
                                        <a href="{{ $paymentUrl ?: '#' }}" target="_blank" rel="noopener noreferrer" class="small fw-bold text-decoration-underline js-va-link" style="color:#9a5738;">
                                            Buka Halaman / QRIS Pembayaran
                                        </a>
                                    </div>
                                </div>

                                <div class="client-ord-pay-actions">
                                    <button type="button"
                                        class="btn-bayar-pesanan js-bayar-pesanan"
                                        data-order-id="{{ $order->kode_pesanan }}"
                                        data-snap-token="{{ $snapToken }}"
                                        data-payment-url="{{ $paymentUrl }}"
                                        data-va-number="{{ $vaNumber }}"
                                        data-total="{{ $order->total_harga }}">
                                        <i class="bi bi-wallet2"></i> Bayar Sekarang
                                    </button>
                                    <a href="{{ $paymentUrl ?: $midtransWebUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-web-midtrans">
                                        <i class="bi bi-box-arrow-up-right"></i> Buka Web Midtrans
                                    </a>
                                    <button type="button"
                                        class="btn-cek-midtrans js-cek-midtrans"
                                        data-order-id="{{ $order->kode_pesanan }}">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Pembayaran Midtrans
                                    </button>
                                </div>
                            @endif

                            @if($bisaDibatalkan)
                                <form action="{{ route('pelanggan.pesanan.batal', $order->id) }}"
                                      method="POST"
                                      class="mt-2 js-cancel-order-form"
                                      data-order-code="{{ $order->kode_pesanan }}">
                                    @csrf
                                    <button type="button" class="btn-batal-pesanan js-open-cancel-modal">
                                        <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="client-ord-empty-card">
                        Kamu belum punya pesanan. Klik <strong>Pesan Lagi</strong> untuk mulai memesan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- MODAL KONFIRMASI BATAL DI TENGAH LAYAR -->
<div id="cancelConfirmBackdrop" class="cancel-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle">
    <div class="cancel-confirm-modal">
        <div class="cancel-confirm-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 id="cancelModalTitle" class="fw-bold text-white mb-2">Batalkan Pesanan?</h5>
        <p id="cancelModalDesc" class="small mb-4" style="color: var(--td-soft-cream); line-height: 1.6;">
            Pesanan akan dibatalkan dan stok menu akan dikembalikan.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" id="btnKeepOrder" class="btn-cancel-keep">
                Tidak, Simpan
            </button>
            <button type="button" id="btnConfirmCancelOrder" class="btn-cancel-proceed">
                <i class="bi bi-x-circle me-1"></i> Ya, Batalkan
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pageWrapEl = document.getElementById('clientOrdPageWrap');
        const statusEndpoint = pageWrapEl ? pageWrapEl.dataset.statusUrl : '';
        const csrfToken = pageWrapEl ? pageWrapEl.dataset.csrf : '';

        // Modal konfirmasi pembatalan di tengah layar
        const cancelBackdrop = document.getElementById('cancelConfirmBackdrop');
        const cancelDesc = document.getElementById('cancelModalDesc');
        const btnKeepOrder = document.getElementById('btnKeepOrder');
        const btnConfirmCancel = document.getElementById('btnConfirmCancelOrder');
        let pendingCancelForm = null;

        function openCancelModal(form, orderCode) {
            pendingCancelForm = form;
            if (cancelDesc) {
                cancelDesc.textContent = orderCode
                    ? ('Yakin ingin membatalkan pesanan ' + orderCode + '? Stok menu akan dikembalikan otomatis.')
                    : 'Yakin ingin membatalkan pesanan ini? Stok menu akan dikembalikan otomatis.';
            }
            if (cancelBackdrop) cancelBackdrop.classList.add('show');
        }

        function closeCancelModal() {
            pendingCancelForm = null;
            if (cancelBackdrop) cancelBackdrop.classList.remove('show');
        }

        document.querySelectorAll('.js-open-cancel-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const form = this.closest('.js-cancel-order-form');
                const orderCode = form ? (form.dataset.orderCode || '') : '';
                if (form) openCancelModal(form, orderCode);
            });
        });

        if (btnKeepOrder) {
            btnKeepOrder.addEventListener('click', closeCancelModal);
        }

        if (cancelBackdrop) {
            cancelBackdrop.addEventListener('click', function (e) {
                if (e.target === cancelBackdrop) closeCancelModal();
            });
        }

        if (btnConfirmCancel) {
            btnConfirmCancel.addEventListener('click', function () {
                if (pendingCancelForm) {
                    const formToSubmit = pendingCancelForm;
                    closeCancelModal();
                    formToSubmit.submit();
                }
            });
        }

        const heroEl = document.getElementById('clientOrdHeroDark');
        const spotlightEl = document.getElementById('clientOrdHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = (e.clientX - rect.left) + 'px';
                spotlightEl.style.top = (e.clientY - rect.top) + 'px';
            });
        }

        document.querySelectorAll('.js-client-ord-tilt').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotY = ((x / rect.width) - 0.5) * 8;
                const rotX = -((y / rect.height) - 0.5) * 8;

                card.style.setProperty('--gx', x + 'px');
                card.style.setProperty('--gy', y + 'px');
                card.style.transform = 'perspective(900px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) translateY(-3px)';
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
            });
        });

        function applyPaymentInstruction(card, payload, fallbackTotal) {
            if (!card || !payload) return;
            const vaBox = card.querySelector('.js-va-box');
            const vaNumberEl = card.querySelector('.js-va-number');
            const vaLabelEl = card.querySelector('.js-va-label');
            const vaHintEl = card.querySelector('.js-va-hint');
            const vaLinkWrap = card.querySelector('.js-va-link-wrap');
            const vaLinkEl = card.querySelector('.js-va-link');

            const va = payload.va_number || (Array.isArray(payload.va_numbers) && payload.va_numbers[0] ? payload.va_numbers[0].va_number : '') || '';
            const bank = (payload.bank || (Array.isArray(payload.va_numbers) && payload.va_numbers[0] ? payload.va_numbers[0].bank : '') || '').toUpperCase();
            const payUrl = payload.payment_url || payload.redirect_url || '';

            if (vaBox && (va || payUrl)) {
                vaBox.style.display = 'block';
                if (vaNumberEl) vaNumberEl.textContent = va || '';
                if (vaLabelEl) {
                    vaLabelEl.textContent = va
                        ? ('Nomor VA' + (bank ? ' (' + bank + ')' : ''))
                        : 'Instruksi Pembayaran';
                }
                if (vaHintEl && fallbackTotal) {
                    const formatted = Number(fallbackTotal).toLocaleString('id-ID');
                    vaHintEl.textContent = va
                        ? ('Transfer ke nomor VA di atas sebesar Rp' + formatted + ', lalu klik Cek Status Pembayaran Midtrans.')
                        : ('Selesaikan pembayaran sebesar Rp' + formatted + ', lalu klik Cek Status Pembayaran Midtrans.');
                }
                if (vaLinkWrap && vaLinkEl) {
                    if (payUrl) {
                        vaLinkEl.href = payUrl;
                        vaLinkWrap.style.display = 'block';
                    } else {
                        vaLinkWrap.style.display = 'none';
                    }
                }
            }
        }

        document.querySelectorAll('.js-copy-va').forEach(function (copyBtn) {
            copyBtn.addEventListener('click', async function () {
                const vaBox = this.closest('.js-va-box');
                const vaNumberNode = vaBox ? vaBox.querySelector('.js-va-number') : null;
                const vaText = this.dataset.va || (vaNumberNode ? vaNumberNode.textContent.trim() : '');
                if (!vaText) return;
                try {
                    await navigator.clipboard.writeText(vaText);
                    const prev = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                    setTimeout(function () {
                        copyBtn.innerHTML = prev;
                    }, 1600);
                } catch (e) {}
            });
        });

        document.querySelectorAll('.js-bayar-pesanan').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                const card = this.closest('.client-ord-card');
                const vaBoxEl = card ? card.querySelector('.js-va-box') : null;
                const orderId = this.dataset.orderId;
                const directUrl = this.dataset.paymentUrl;
                const directToken = this.dataset.snapToken;
                const directVa = this.dataset.vaNumber;
                const total = this.dataset.total;

                if (directToken && window.snap && typeof window.snap.pay === 'function') {
                    window.snap.pay(directToken, {
                        onSuccess: function () { window.location.reload(); },
                        onPending: function () { window.location.reload(); }
                    });
                    return;
                }

                if (directVa) {
                    applyPaymentInstruction(card, { va_number: directVa }, total);
                    if (vaBoxEl) vaBoxEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    return;
                }

                if (directUrl) {
                    window.open(directUrl, '_blank', 'noopener,noreferrer');
                    return;
                }

                const originalHtml = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat instruksi...';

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
                    const data = await res.json();

                    if (res.ok && data.paid) {
                        window.location.reload();
                        return;
                    }

                    if (data.snap_token && window.snap && typeof window.snap.pay === 'function') {
                        window.snap.pay(data.snap_token, {
                            onSuccess: function () { window.location.reload(); },
                            onPending: function () { window.location.reload(); }
                        });
                        return;
                    }

                    applyPaymentInstruction(card, data, total);
                    const hasInstruction = Boolean(
                        data.va_number ||
                        (Array.isArray(data.va_numbers) && data.va_numbers.length > 0) ||
                        data.payment_url ||
                        data.redirect_url
                    );

                    if (!hasInstruction) {
                        alert(data.message || 'Nomor VA belum tersedia pada respons Midtrans. Pastikan endpoint midtrans_status mengembalikan va_number/payment_url atau lakukan checkout ulang.');
                    }
                } catch (e) {
                    alert('Gagal memuat instruksi pembayaran Midtrans. Coba cek status pembayaran beberapa saat lagi.');
                } finally {
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                }
            });
        });

        document.querySelectorAll('.js-cek-midtrans').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                const card = this.closest('.client-ord-card');
                const payBtn = card ? card.querySelector('.js-bayar-pesanan') : null;
                const orderId = this.dataset.orderId;
                const total = payBtn ? payBtn.dataset.total : null;
                const originalHtml = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengecek...';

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
                    const data = await res.json();
                    if (res.ok && data.paid) {
                        window.location.reload();
                        return;
                    }
                    applyPaymentInstruction(card, data, total);
                    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Status: ' + String(data.transaction_status || 'pending').toUpperCase();
                    setTimeout(function () {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }, 2200);
                } catch (e) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        });
    });
</script>

@endsection