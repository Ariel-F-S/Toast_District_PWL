@extends('layouts.master')

@section('title', 'Laporan Penjualan | Toast.district')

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

    @keyframes repHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes repCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes repShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    /* =========================================
1. HEADER DARK LUXURY
       ========================================= */
    .rep-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .rep-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .rep-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .rep-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .rep-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2rem, 4.4vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: repHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .rep-subtitle {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    .btn-rep-amber {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso) !important;
        border: none;
        border-radius: 50px;
        padding: 10px 24px;
        font-size: 13.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        animation: repCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-rep-amber::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: repShineSweep 2.8s infinite;
    }

    .btn-rep-amber:hover {
        transform: translateY(-2px) scale(1.04);
    }

    .btn-rep-filter {
        background: var(--td-espresso);
        color: var(--td-amber);
        border: 1.5px solid var(--td-espresso);
        border-radius: 50px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .btn-rep-filter:hover {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border-color: var(--td-caramel);
        transform: translateY(-1px);
    }

    .btn-rep-reset {
        background: #EFE4D4;
        color: var(--td-espresso);
        border: 1.5px solid #D9C4AA;
        border-radius: 50px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.22s ease;
    }

    .btn-rep-reset:hover {
        background: var(--td-espresso);
        color: var(--td-cream);
        border-color: var(--td-espresso);
    }

    /* =========================================
2. KONTEN LAPORAN & TABEL
       ========================================= */
    .report-page {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
        padding: 46px 0 76px;
    }

    .rep-stat-col {
        min-width: 0;
    }

    .report-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        padding: 22px;
        min-width: 0;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .report-card.js-rep-tilt:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 18px 34px rgba(26, 15, 10, 0.12);
    }

    .rep-card-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(220px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.24), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .report-card.js-rep-tilt:hover .rep-card-sheen {
        opacity: 1;
    }

    .rep-label {
        color: var(--td-espresso);
        font-size: 13px;
    }

    .rep-date-input {
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        background: #FFFFFF;
        color: var(--td-espresso);
        padding: 9px 14px;
    }

    .rep-date-input:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .stat-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        color: #7D6C5E;
    }

    .stat-value {
        font-size: clamp(0.92rem, 3.9vw, 1.55rem);
        font-weight: 800;
        line-height: 1.22;
        letter-spacing: -0.3px;
        color: var(--td-espresso);
        margin-top: 6px;
        font-variant-numeric: tabular-nums;
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .stat-sub {
        font-size: clamp(0.75rem, 2.7vw, 0.95rem);
        font-weight: 600;
        color: #7D6C5E;
    }

    .stat-note {
        font-size: 11.5px;
        color: #7D6C5E;
        margin-top: 4px;
    }

    .rep-section-title {
        font-weight: 800;
        color: var(--td-espresso);
    }

    .rep-table thead th {
        background-color: #24140C !important;
        color: var(--td-amber) !important;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1.5px solid rgba(242, 176, 107, 0.25);
        padding: 14px 16px;
        white-space: nowrap;
    }

    .rep-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .rep-table tbody tr:hover {
        background-color: #FCF6EC !important;
    }

    .rep-table tbody tr.is-excluded-row {
        background-color: #FAF6F1;
    }

    .rep-table tbody td {
        padding: 13px 16px;
        font-size: 13.5px;
        color: var(--td-espresso);
        border-bottom: 1px solid #EFE4D4;
    }

    .rep-code-cell {
        font-weight: 800;
        color: var(--td-espresso);
    }

    .rep-time-cell {
        color: #7D6C5E;
        white-space: nowrap;
    }

    .rep-type-badge {
        background-color: #EFE4D4;
        color: var(--td-espresso);
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        display: inline-block;
    }

    .rep-pay-label {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        display: inline-block;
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

    .rep-total-cell {
        font-weight: 800;
        color: var(--td-caramel);
        white-space: nowrap;
    }

    .rep-total-cell.is-uncounted {
        color: #8C7A6B;
        text-decoration: line-through;
    }

    @media (max-width: 575.98px) {
        .report-page {
            padding: 32px 0 60px;
        }

        .report-card {
            padding: 14px 13px;
            border-radius: 16px;
        }

        .stat-label {
            font-size: 10px;
            letter-spacing: 0.6px;
        }

        .stat-value {
            font-size: clamp(0.86rem, 4.1vw, 1.12rem);
            margin-top: 4px;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        body {
            background: #FFFFFF !important;
            color: #1A0F0A !important;
            zoom: 0.85;
        }

        nav, footer, .no-print, .rep-hero-dark {
            display: none !important;
        }

        .report-page {
            background: #FFFFFF !important;
            min-height: auto !important;
            padding: 0 !important;
        }

        .container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .report-card {
            box-shadow: none !important;
            border: 1px solid #D9C4AA !important;
            transform: none !important;
            padding: 14px !important;
            border-radius: 14px !important;
            break-inside: avoid;
        }

        .rep-table {
            table-layout: fixed !important;
            width: 100% !important;
        }

        .rep-table thead th,
        .rep-table tbody td {
            white-space: normal !important;
            word-break: break-word !important;
            padding: 8px 8px !important;
            font-size: 11px !important;
        }

        .rep-table thead th {
            background-color: #EFE4D4 !important;
            color: #1A0F0A !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .rep-pay-label,
        .rep-type-badge {
            font-size: 9.5px !important;
            padding: 2px 7px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .rep-total-cell {
            white-space: nowrap !important;
        }
    }
</style>

<!-- HEADER HERO -->
<section class="rep-hero-dark no-print" id="repHeroDark">
    <div class="rep-hero-grid"></div>
    <div class="rep-hero-spotlight" id="repHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <p class="rep-kicker mb-2">TOAST.DISTRICT OWNER REPORT</p>
                <h1 class="rep-heading mb-1">LAPORAN PENJUALAN</h1>
                <p class="rep-subtitle mb-0">
                    Rekap transaksi kasir dan pemesanan mandiri berdasarkan data order &amp; detail menu.
                </p>
            </div>
            <div>
                <button type="button" onclick="window.print()" class="btn-rep-amber">
                    <i class="bi bi-printer-fill"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</section>

<section class="report-page">
    <div class="container d-none d-print-block mb-3">
        <h3 class="fw-bold mb-1" style="color: #1A0F0A;">LAPORAN PENJUALAN — TOAST.DISTRICT</h3>
        <div class="small text-muted">
            Periode: <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}</strong>
            s/d
            <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}</strong>
        </div>
    </div>

    <div class="container">

        <!-- Filter Periode -->
        <div class="report-card mb-4 no-print">
            <form action="{{ url('/owner/laporan') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="tanggal_awal" class="form-label small fw-semibold rep-label">
                        Dari Tanggal
                    </label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control rep-date-input" value="{{ $tanggalAwal }}">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_akhir" class="form-label small fw-semibold rep-label">
                        Sampai Tanggal
                    </label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control rep-date-input" value="{{ $tanggalAkhir }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-rep-filter flex-fill">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    <a href="{{ url('/owner/laporan') }}" class="btn-rep-reset text-decoration-none">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3 rep-stat-col">
                <div class="report-card js-rep-tilt h-100">
                    <div class="rep-card-sheen"></div>
                    <div class="stat-label">Pendapatan (Lunas)</div>
                    <div class="stat-value">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    <div class="stat-note">Hanya transaksi berstatus LUNAS</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 rep-stat-col">
                <div class="report-card js-rep-tilt h-100">
                    <div class="rep-card-sheen"></div>
                    <div class="stat-label">Tunai (Lunas)</div>
                    <div class="stat-value">Rp{{ number_format($pendapatanTunai, 0, ',', '.') }}</div>
                    <div class="stat-note">Kasir / pembayaran tunai</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 rep-stat-col">
                <div class="report-card js-rep-tilt h-100">
                    <div class="rep-card-sheen"></div>
                    <div class="stat-label">Non Tunai / VA / QRIS</div>
                    <div class="stat-value">Rp{{ number_format($pendapatanQris, 0, ',', '.') }}</div>
                    <div class="stat-note">Pembayaran digital terkonfirmasi</div>
                </div>
            </div>
            <div class="col-6 col-lg-3 rep-stat-col">
                <div class="report-card js-rep-tilt h-100">
                    <div class="rep-card-sheen"></div>
                    <div class="stat-label">Pesanan / Item</div>
                    <div class="stat-value">{{ $totalPesanan }} <span class="stat-sub">/ {{ $totalItemTerjual }} item</span></div>
                    <div class="stat-note">Akumulasi pesanan pada periode</div>
                </div>
            </div>
        </div>

        <!-- Rincian Transaksi -->
        <div class="report-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h5 class="mb-0 rep-section-title">Rincian Transaksi</h5>
                <span class="small text-muted">Transaksi <strong>BELUM LUNAS</strong> atau <strong>DIBATALKAN</strong> tidak dihitung sebagai pendapatan bersih.</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0 rep-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Pemesan</th>
                            <th>Tipe / Bayar / Status</th>
                            <th>Item</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            @php
                                $items = $detailsByOrder[$order->id] ?? [];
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
                                $statusPesananKey = strtolower($order->status_pesanan ?? 'menunggu');
                                $isDibatalkan = $statusPesananKey === 'dibatalkan' || $statusBayarKey === 'dibatalkan';
                                $displayStatusKey = $isDibatalkan ? 'dibatalkan' : $statusBayarKey;
                                $statusBayarClass = match ($displayStatusKey) {
                                    'lunas' => 'badge-status-lunas',
                                    'dp' => 'badge-status-dp',
                                    default => 'badge-status-pending',
                                };
                                $isUncounted = $isDibatalkan || $statusBayarKey !== 'lunas';
                            @endphp
                            <tr class="{{ $isUncounted ? 'is-excluded-row' : '' }}">
                                <td class="rep-code-cell text-break">{{ $order->kode_pesanan }}</td>
                                <td class="rep-time-cell">{{ \Carbon\Carbon::parse($order->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                <td class="text-break">{{ $order->nama_pemesan }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="rep-type-badge {{ $jenisClass }}">
                                            {{ strtoupper($jenisKey) }}
                                        </span>
                                        <span class="rep-pay-label {{ $bayarClass }}">{{ $bayarLabel }}</span>
                                        <span class="rep-pay-label {{ $statusBayarClass }}">{{ strtoupper(str_replace('_', ' ', $displayStatusKey)) }}</span>
                                    </div>
                                </td>
                                <td class="text-break">
                                    @foreach($items as $d)
                                        <div>{{ $d->jumlah }}x {{ $d->nama_menu }}</div>
                                    @endforeach
                                </td>
                                <td class="text-end rep-total-cell {{ $isUncounted ? 'is-uncounted' : '' }}">
                                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data transaksi pada periode ini.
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
        const heroEl = document.getElementById('repHeroDark');
        const spotlightEl = document.getElementById('repHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }

        document.querySelectorAll('.js-rep-tilt').forEach(function (card) {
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