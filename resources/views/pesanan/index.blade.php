@extends('layouts.master')

@section('title', 'Pesanan Masuk | Toast.district')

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

    @keyframes queueHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes queueCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes queueShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes queueNotifSlideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================================
       1. HEADER DARK LUXURY
       ========================================= */
    .queue-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .queue-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .queue-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .queue-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .queue-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.1rem, 4.5vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: queueHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .queue-subtitle {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    /* =========================================
       2. FILTER, NOTIFIKASI & KARTU ANTREAN PESANAN
       ========================================= */
    .queue-page-wrap {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
        padding: 46px 0 76px;
    }

    .queue-filter-pill {
        background: #EFE4D4;
        color: var(--td-espresso);
        border: 1.5px solid #D9C4AA;
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.22s ease;
    }

    .queue-filter-pill:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
        transform: translateY(-1px);
    }

    .queue-filter-pill.is-active {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border-color: var(--td-caramel);
        box-shadow: 0 8px 18px rgba(200, 125, 75, 0.25);
    }

    .queue-online-notif {
        background: #24140C;
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.55);
        border-radius: 20px;
        padding: 16px 20px;
        box-shadow: 0 14px 30px rgba(26, 15, 10, 0.18);
        animation: queueNotifSlideIn 0.28s ease-out;
    }

    .btn-queue-reload {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 7px 16px;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.2s ease;
    }

    .btn-queue-reload:hover {
        transform: translateY(-1px);
    }

    .btn-queue-dismiss {
        background: rgba(248, 243, 234, 0.1);
        color: var(--td-cream);
        border: 1px solid rgba(248, 243, 234, 0.25);
        border-radius: 50px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.2s ease;
    }

    .btn-queue-dismiss:hover {
        background: rgba(248, 243, 234, 0.18);
    }

    .queue-order-card {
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

    .queue-order-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.13);
    }

    .queue-card-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(240px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.24), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .queue-order-card:hover .queue-card-sheen {
        opacity: 1;
    }

    .queue-order-code {
        font-weight: 800;
        color: var(--td-espresso);
    }

    .queue-meta-label {
        color: #7D6C5E;
    }

    .queue-items-box {
        border-top: 1px dashed #E3D3C0;
        border-bottom: 1px dashed #E3D3C0;
        padding: 10px 0;
        margin: 12px 0 14px;
        font-size: 13px;
        color: var(--td-espresso);
    }

    .queue-item-subtotal {
        font-weight: 700;
        color: var(--td-caramel);
    }

    .queue-note-box {
        background: #FCF6EC;
        border-left: 3px solid var(--td-caramel);
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12.5px;
        color: #5C493B;
        margin-bottom: 14px;
    }

    .queue-wait-pay-box {
        background: #FFF7ED;
        border: 1px dashed #FDBA74;
        border-radius: 14px;
        padding: 9px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #9A3412;
    }

    .queue-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 800;
        color: var(--td-espresso);
        margin-bottom: 14px;
    }

    .queue-total-amount {
        font-size: 1.1rem;
        color: var(--td-caramel);
    }

    .btn-queue-ready {
        background: var(--td-espresso);
        color: var(--td-cream);
        border: 1.5px solid var(--td-espresso);
        border-radius: 50px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-queue-ready:hover {
        background: var(--td-roast);
        color: var(--td-amber);
        transform: translateY(-1px) scale(1.02);
    }

    .btn-queue-done {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border: none;
        border-radius: 50px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 800;
        width: 100%;
        cursor: pointer;
        animation: queueCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-queue-done::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: queueShineSweep 2.8s infinite;
    }

    .btn-queue-done:hover {
        transform: translateY(-1px) scale(1.03);
    }

    .queue-empty-card {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 48px 24px;
        text-align: center;
        color: #7D6C5E;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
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
</style>

<!-- HEADER HERO -->
<section class="queue-hero-dark" id="queueHeroDark">
    <div class="queue-hero-grid"></div>
    <div class="queue-hero-spotlight" id="queueHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <p class="queue-kicker mb-2">TOAST.DISTRICT PICK-UP QUEUE</p>
        <h1 class="queue-heading mb-1">PESANAN MASUK</h1>
        <p class="queue-subtitle mb-0">
            Daftar pesanan mandiri yang siap disiapkan dan diambil oleh pembeli.
        </p>
    </div>
</section>

<section class="queue-page-wrap"
         id="queuePageWrap"
         data-notif-url="{{ route('kasir.pesanan.notifikasi') }}"
         data-last-id="{{ (int) (($orders ?? collect())->max('id') ?? 0) }}">
    <div class="container">

        <!-- Banner Notifikasi Pesanan Online Baru -->
        <div id="kasirOnlineNotifBanner"
             class="queue-online-notif d-none justify-content-between align-items-center flex-wrap gap-3 mb-4"
             role="status"
             aria-live="polite">
            <div class="d-flex align-items-center gap-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                     style="width: 42px; height: 42px; background: rgba(242, 176, 107, 0.16); color: var(--td-amber);">
                    <i class="bi bi-bell-fill fs-5"></i>
                </div>
                <div>
                    <div id="kasirNotifTitle" class="fw-bold" style="color: var(--td-amber);">
                        Pesanan Online Baru Masuk!
                    </div>
                    <div id="kasirNotifDetail" class="small" style="color: var(--td-soft-cream);"></div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="btnReloadKasirOrders" class="btn-queue-reload">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang Pesanan
                </button>
                <button type="button" id="btnDismissKasirNotif" class="btn-queue-dismiss">
                    Tutup
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        @php
            $currentFilter = $statusFilter ?? 'all';

            // Urutkan pesanan: Menunggu (1) -> Siap Diambil (2) -> Selesai (3) -> Dibatalkan (4)
            $sortedOrders = ($orders ?? collect())->sortBy(function ($order) {
                $status = strtolower($order->status_pesanan);

                return match (true) {
                    str_contains($status, 'menunggu'),
                    str_contains($status, 'pending') => 1,

                    str_contains($status, 'siap'),
                    str_contains($status, 'proses'),
                    str_contains($status, 'dimasak') => 2,

                    str_contains($status, 'selesai'),
                    str_contains($status, 'diambil') => 3,

                    str_contains($status, 'batal'),
                    str_contains($status, 'tolak') => 4,

                    default => 5,
                };
            });
        @endphp

        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach(['all' => 'Semua', 'menunggu' => 'Menunggu', 'siap_diambil' => 'Siap Diambil', 'selesai' => 'Selesai'] as $key => $label)
                <a href="{{ route('pesanan.index', ['status' => $key]) }}"
                   class="queue-filter-pill {{ $currentFilter === $key ? 'is-active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="row g-3">
            @forelse($sortedOrders as $order)
                @php
                    $items = $detailsByOrder[$order->id] ?? [];
                    $status = strtolower((string) ($order->status_pesanan ?? 'menunggu'));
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
                    $rawJenis = strtolower($order->jenis_pembayaran ?? 'tunai');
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

                    $isCashPayment = in_array($bayarKey, ['cash', 'tunai'], true);
                    $isCancelledOrder = str_contains($status, 'batal') || str_contains($status, 'tolak') || $statusBayarKey === 'dibatalkan';
                    $canProcessOrder = !$isCancelledOrder && ($statusBayarKey === 'lunas' || $isCashPayment);
                    $isReadyToPickup = $status === 'siap_diambil' || str_contains($status, 'siap');
                    $isCompletedOrder = $status === 'selesai' || str_contains($status, 'selesai') || str_contains($status, 'diambil');
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="queue-order-card js-queue-tilt">
                        <div class="queue-card-sheen"></div>
                        <div class="position-relative z-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="queue-order-code">{{ $order->kode_pesanan }}</span>
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status_pesanan)) }}
                                </span>
                            </div>

                            <div class="small mb-1">
                                <span class="queue-meta-label">Pemesan:</span>
                                <strong>{{ $order->nama_pemesan }}</strong>
                            </div>
                            <div class="small mb-1">
                                <span class="queue-meta-label">Pengambilan:</span>
                                <span>{{ $order->metode_pengambilan === 'dine_in' ? 'Dine-In' : 'Pick-Up (Ambil Sendiri)' }}</span>
                            </div>
                            <div class="small mb-1">
                                <span class="queue-meta-label">Pembayaran:</span>
                                <span class="badge rounded-pill px-2 py-1 {{ $bayarClass }}">{{ $bayarLabel }}</span>
                                <span class="badge rounded-pill px-2 py-1 ms-1 {{ $statusBayarClass }}">{{ strtoupper(str_replace('_', ' ', $statusBayarKey)) }}</span>
                            </div>
                            <div class="small mb-1">
                                <span class="queue-meta-label">Tanggal:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->translatedFormat('d M Y') : '-' }}</strong>
                            </div>
                            <div class="small mb-2">
                                <span class="queue-meta-label">Waktu:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->format('H:i') . ' WIB' : '-' }}</strong>
                            </div>

                            <div class="queue-items-box">
                                @foreach($items as $detail)
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $detail->jumlah }}x {{ $detail->nama_menu }}</span>
                                        <span class="queue-item-subtotal">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if(!empty($order->catatan_khusus))
                                <div class="queue-note-box">
                                    <strong>Catatan:</strong> {{ $order->catatan_khusus }}
                                </div>
                            @endif
                        </div>

                        <div class="position-relative z-1">
                            <div class="queue-total-row">
                                <span>Total</span>
                                <span class="queue-total-amount">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>

                            @if($canProcessOrder)
                                @if($isReadyToPickup)
                                    <form action="{{ route('pesanan.updateStatus', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="selesai">
                                        <button type="submit" class="btn-queue-done">
                                            Selesai
                                        </button>
                                    </form>
                                @elseif(!$isCompletedOrder)
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('pesanan.updateStatus', $order->id) }}" method="POST" class="flex-fill">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="siap_diambil">
                                            <button type="submit" class="btn-queue-ready">
                                                Siap Diambil
                                            </button>
                                        </form>

                                        <form action="{{ route('pesanan.updateStatus', $order->id) }}" method="POST" class="flex-fill">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="selesai">
                                            <button type="submit" class="btn-queue-done">
                                                Sudah Diambil / Selesai
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @elseif(!$isCancelledOrder)
                                <div class="queue-wait-pay-box">
                                    <i class="bi bi-clock-history me-1"></i>
                                    Menunggu pembayaran {{ $bayarLabel }} lunas sebelum diproses.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="queue-empty-card">
                        Belum ada pesanan masuk pada filter ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('queueHeroDark');
        const spotlightEl = document.getElementById('queueHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = (e.clientX - rect.left) + 'px';
                spotlightEl.style.top = (e.clientY - rect.top) + 'px';
            });
        }

        document.querySelectorAll('.js-queue-tilt').forEach(function (card) {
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

        // Notifikasi pesanan online baru untuk kasir
        const wrapEl = document.getElementById('queuePageWrap');
        const notifUrl = wrapEl ? wrapEl.dataset.notifUrl : '';
        let lastSeenId = wrapEl ? Number(wrapEl.dataset.lastId || 0) : 0;

        const bannerEl = document.getElementById('kasirOnlineNotifBanner');
        const titleEl = document.getElementById('kasirNotifTitle');
        const detailEl = document.getElementById('kasirNotifDetail');
        const reloadBtn = document.getElementById('btnReloadKasirOrders');
        const dismissBtn = document.getElementById('btnDismissKasirNotif');
        let queuedOrders = [];

        function playNotifBeep() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                gain.gain.setValueAtTime(0.08, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.25);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.25);
                setTimeout(() => {
                    ctx.close().catch(() => {});
                }, 350);
            } catch (e) {}
        }

        if (reloadBtn) {
            reloadBtn.addEventListener('click', function () {
                queuedOrders = [];
                window.location.reload();
            });
        }

        if (dismissBtn && bannerEl) {
            dismissBtn.addEventListener('click', function () {
                queuedOrders = [];
                bannerEl.classList.add('d-none');
                bannerEl.classList.remove('d-flex');
            });
        }

        async function pollOnlineOrders() {
            if (!notifUrl) return;
            try {
                const res = await fetch(notifUrl + '?last_id=' + encodeURIComponent(lastSeenId), {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;

                const data = await res.json();
                if (data.last_id && Number(data.last_id) > lastSeenId) {
                    lastSeenId = Number(data.last_id);
                }

                if (Array.isArray(data.orders) && data.orders.length > 0) {
                    queuedOrders = queuedOrders.concat(data.orders);
                    const latest = queuedOrders[queuedOrders.length - 1];
                    const totalFmt = Number(latest.total_harga || 0).toLocaleString('id-ID');

                    if (titleEl) {
                        titleEl.textContent = queuedOrders.length + ' Pesanan Online Baru Masuk!';
                    }
                    if (detailEl) {
                        detailEl.textContent = 'Terbaru: ' + latest.kode_pesanan + ' (' + latest.nama_pemesan + ') - Rp' + totalFmt;
                    }
                    if (bannerEl) {
                        bannerEl.classList.remove('d-none');
                        bannerEl.classList.add('d-flex');
                    }
                    playNotifBeep();
                }
            } catch (err) {}
        }

        setInterval(pollOnlineOrders, 5000);
    });
</script>

@endsection