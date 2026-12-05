@extends('layouts.master')

@section('title', 'Dashboard Owner | Toast.district')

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

    @keyframes dashHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* =========================================
       1. HEADER DARK LUXURY
       ========================================= */
    .dash-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .dash-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .dash-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .dash-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .dash-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2rem, 4.4vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: dashHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .dash-subtitle {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    .dash-date-pill {
        background: rgba(242, 176, 107, 0.12);
        color: var(--td-amber);
        border: 1.5px solid rgba(242, 176, 107, 0.35);
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* =========================================
       2. KPI CARDS & TABEL TRANSAKSI
       ========================================= */
    .dash-page-wrap {
        padding: 46px 0 76px;
        background-color: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
    }

    .dash-kpi-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 22px;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .dash-kpi-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.12);
    }

    .dash-kpi-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(220px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.24), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .dash-kpi-card:hover .dash-kpi-sheen {
        opacity: 1;
    }

    .dash-kpi-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #FCF6EC;
        border: 1px solid #E8DAC8;
        color: var(--td-caramel);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    .dash-kpi-label {
        color: #6F5D4F;
        font-size: 13px;
        font-weight: 600;
    }

    .dash-kpi-value {
        color: var(--td-espresso);
        font-weight: 800;
    }

    .dash-kpi-sub {
        color: #7D6C5E;
        font-size: 12px;
    }

    .dash-panel {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 24px;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .dash-table thead th {
        background-color: #24140C !important;
        color: var(--td-amber) !important;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1.5px solid rgba(242, 176, 107, 0.25);
        padding: 14px 16px;
    }

    .dash-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .dash-table tbody tr:hover {
        background-color: #FCF6EC !important;
    }

    .dash-table tbody td {
        padding: 13px 16px;
        font-size: 14px;
        color: var(--td-espresso);
        border-bottom: 1px solid #EFE4D4;
    }

    .dash-code-cell {
        font-weight: 700;
        color: var(--td-espresso);
    }

    .dash-meta-cell {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6F5D4F;
    }

    .dash-total-cell {
        font-weight: 800;
        color: var(--td-caramel);
    }

    .dash-status-badge {
        background-color: #EFE4D4;
        color: var(--td-espresso);
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        display: inline-block;
        text-transform: capitalize;
    }

    .badge-jenis-online {
        background-color: #DBEAFE;
        color: #1D4ED8;
        border: 1px solid #93C5FD;
    }

    .badge-jenis-offline {
        background-color: #FEF3C7;
        color: #B45309;
        border: 1px solid #FCD34D;
    }

    .badge-jenis-catering {
        background-color: #F3E8FF;
        color: #7E22CE;
        border: 1px solid #D8B4FE;
    }

    .badge-bayar-qris {
        background-color: #CCFBF1;
        color: #0F766E;
        border: 1px solid #5EEAD4;
    }

    .badge-bayar-bca {
        background-color: #E0E7FF;
        color: #3730A3;
        border: 1px solid #A5B4FC;
    }

    .badge-bayar-bri {
        background-color: #E0F2FE;
        color: #0369A1;
        border: 1px solid #7DD3FC;
    }

    .badge-bayar-bni {
        background-color: #FFEDD5;
        color: #C2410C;
        border: 1px solid #FDBA74;
    }

    .badge-bayar-tunai {
        background-color: #DCFCE7;
        color: #15803D;
        border: 1px solid #86EFAC;
    }

    .badge-status-lunas {
        background-color: #DCFCE7;
        color: #166534;
        border: 1px solid #86EFAC;
    }

    .badge-status-pending {
        background-color: #FEE2E2;
        color: #B91C1C;
        border: 1px solid #FCA5A5;
    }

    .badge-status-dp {
        background-color: #FEF9C3;
        color: #A16207;
        border: 1px solid #FDE047;
    }
</style>

<!-- HEADER HERO -->
<section class="dash-hero-dark" id="dashHeroDark">
    <div class="dash-hero-grid"></div>
    <div class="dash-hero-spotlight" id="dashHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="dash-kicker mb-2">RINGKASAN OPERASIONAL</p>
                <h1 class="dash-heading mb-1">Dashboard Owner</h1>
                <p class="dash-subtitle mb-0">
                    Pantau performa penjualan dan aktivitas operasional Toast.district hari ini.
                </p>
            </div>
            <div>
                <span class="dash-date-pill">
                    <i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>
        </div>
    </div>
</section>

<section class="dash-page-wrap">
    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Kartu Statistik (KPI) -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="dash-kpi-card js-dash-tilt d-flex flex-column justify-content-between">
                    <div class="dash-kpi-sheen"></div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="dash-kpi-label">Total Pendapatan (Lunas)</span>
                        <span class="dash-kpi-icon"><i class="bi bi-wallet2"></i></span>
                    </div>
                    <div>
                        <h4 class="dash-kpi-value mb-1">
                            Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                        </h4>
                        <small class="dash-kpi-sub">Akumulasi transaksi lunas</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="dash-kpi-card js-dash-tilt d-flex flex-column justify-content-between">
                    <div class="dash-kpi-sheen"></div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="dash-kpi-label">Tunai / Non Tunai</span>
                        <span class="dash-kpi-icon"><i class="bi bi-qr-code-scan"></i></span>
                    </div>
                    <div class="small dash-kpi-value">
                        <div class="d-flex justify-content-between">
                            <span class="dash-kpi-label">Tunai:</span>
                            <strong>Rp{{ number_format($pendapatanTunai ?? 0, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="dash-kpi-label">Non Tunai:</span>
                            <strong>Rp{{ number_format($pendapatanQris ?? 0, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="dash-kpi-card js-dash-tilt d-flex flex-column justify-content-between">
                    <div class="dash-kpi-sheen"></div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="dash-kpi-label">Total Pesanan</span>
                        <span class="dash-kpi-icon"><i class="bi bi-bag-check"></i></span>
                    </div>
                    <div>
                        <h4 class="dash-kpi-value mb-1">
                            {{ $totalPesanan ?? 0 }} Pesanan
                        </h4>
                        <small class="dash-kpi-sub">Offline, online, &amp; catering</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="dash-kpi-card js-dash-tilt d-flex flex-column justify-content-between">
                    <div class="dash-kpi-sheen"></div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="dash-kpi-label">Akun &amp; Varian Menu</span>
                        <span class="dash-kpi-icon"><i class="bi bi-people"></i></span>
                    </div>
                    <div>
                        <h4 class="dash-kpi-value mb-1">
                            {{ $totalUser ?? 0 }} User &bull; {{ $totalMenu ?? 0 }} Menu
                        </h4>
                        <small class="dash-kpi-sub">Pengguna terdaftar &amp; produk aktif</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Aktivitas Transaksi Terbaru -->
        <div class="dash-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 dash-kpi-value">Transaksi Terbaru</h5>
                <span class="dash-kpi-sub">5 pesanan terakhir</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0 dash-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pemesan</th>
                            <th>Jenis</th>
                            <th>Pembayaran</th>
                            <th>Status Bayar</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders ?? [] as $order)
                            @php
                                $jenisKey = strtolower($order->jenis_pesanan ?? 'offline');
                                $jenisClass = match ($jenisKey) {
                                    'online' => 'badge-jenis-online',
                                    'catering' => 'badge-jenis-catering',
                                    default => 'badge-jenis-offline',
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
                            @endphp
                            <tr>
                                <td class="dash-code-cell">{{ $order->kode_pesanan }}</td>
                                <td>{{ $order->nama_pemesan }}</td>
                                <td>
                                    <span class="dash-status-badge {{ $jenisClass }}">
                                        {{ strtoupper($jenisKey) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="dash-status-badge {{ $bayarClass }}">
                                        {{ $bayarLabel }}
                                    </span>
                                </td>
                                <td>
                                    <span class="dash-status-badge {{ $statusBayarClass }}">
                                        {{ strtoupper(str_replace('_', ' ', $statusBayarKey)) }}
                                    </span>
                                </td>
                                <td class="dash-total-cell">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data transaksi masuk. Data akan otomatis muncul setelah modul Kasir / Pemesanan Online digunakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('dashHeroDark');
        const spotlightEl = document.getElementById('dashHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }

        document.querySelectorAll('.js-dash-tilt').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotY = ((x / rect.width) - 0.5) * 8;
                const rotX = -((y / rect.height) - 0.5) * 8;

                card.style.setProperty('--gx', `${x}px`);
                card.style.setProperty('--gy', `${y}px`);
                card.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-3px)`;
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
            });
        });
    });
</script>
@endsection