@extends('layouts.master')

@section('title', 'Laporan Penjualan | Toast.district')

@section('content')

<style>
    .report-page {
        background: #f8f5ef;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .report-card {
        background: #fffdf9;
        border: 1px solid #eee5da;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 8px 22px rgba(76, 52, 34, 0.05);
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #8b7565;
    }

    .stat-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: #30251f;
        margin-top: 4px;
    }

    @media print {
        nav, footer, .no-print {
            display: none !important;
        }
        .report-page {
            background: #ffffff !important;
            min-height: auto !important;
            padding: 0 !important;
        }
        .report-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }
</style>

<section class="report-page">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <p class="stat-label mb-2" style="letter-spacing:2.5px;">TOAST.DISTRICT OWNER REPORT</p>
                <h1 class="fw-bold mb-1" style="color:#30251f;letter-spacing:1.5px;">LAPORAN PENJUALAN</h1>
                <p class="text-muted mb-0">
                    Rekap transaksi kasir dan pemesanan mandiri berdasarkan data order &amp; detail menu.
                </p>
            </div>
            <div class="no-print">
                <button type="button" onclick="window.print()" class="btn btn-toast">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>

        <div class="report-card mb-4 no-print">
            <form action="{{ url('/owner/laporan') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="tanggal_awal" class="form-label small fw-semibold" style="color:#49372b;">
                        Dari Tanggal
                    </label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_akhir" class="form-label small fw-semibold" style="color:#49372b;">
                        Sampai Tanggal
                    </label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-toast flex-fill">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ url('/owner/laporan') }}" class="btn btn-toast-outline">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="report-card h-100">
                    <div class="stat-label">Pendapatan Lunas</div>
                    <div class="stat-value">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="report-card h-100">
                    <div class="stat-label">Tunai (Lunas)</div>
                    <div class="stat-value">Rp{{ number_format($pendapatanTunai, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="report-card h-100">
                    <div class="stat-label">QRIS (Lunas)</div>
                    <div class="stat-value">Rp{{ number_format($pendapatanQris, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="report-card h-100">
                    <div class="stat-label">Pesanan / Item</div>
                    <div class="stat-value">{{ $totalPesanan }} <span class="fs-6 fw-semibold text-muted">/ {{ $totalItemTerjual }} item</span></div>
                </div>
            </div>
        </div>

        <div class="report-card">
            <h5 class="fw-bold mb-3" style="color:#30251f;">Rincian Transaksi</h5>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="small text-muted">
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Pemesan</th>
                            <th>Tipe / Bayar</th>
                            <th>Item</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            @php $items = $detailsByOrder[$order->id] ?? []; @endphp
                            <tr>
                                <td class="fw-bold small" style="color:#30251f;">{{ $order->kode_pesanan }}</td>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="small">{{ $order->nama_pemesan }}</td>
                                <td class="small">
                                    <span class="badge rounded-pill" style="background:#efe6dc;color:#49372b;">
                                        {{ strtoupper($order->jenis_pesanan ?? 'offline') }}
                                    </span>
                                    <span class="ms-1 fw-semibold">{{ strtoupper($order->jenis_pembayaran ?? 'tunai') }}</span>
                                </td>
                                <td class="small">
                                    @foreach($items as $d)
                                        <div>{{ $d->jumlah }}x {{ $d->nama_menu }}</div>
                                    @endforeach
                                </td>
                                <td class="small">
                                    <span class="badge rounded-pill" style="background:#f5e3d6;color:#9a5738;">
                                        {{ strtoupper($order->status_pembayaran) }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold small" style="color:#30251f;">
                                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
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

@endsection