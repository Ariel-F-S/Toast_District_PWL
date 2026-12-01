@extends('layouts.master')

@section('title', 'Pesanan Saya | Toast.district')

@section('content')

<style>
    .status-menunggu {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-siap {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-batal {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .status-default {
        background: #f5e3d6;
        color: #9a5738;
        border: 1px solid #ebd1bf;
    }
</style>

<section style="background:#f8f5ef;min-height:100vh;padding:45px 0 70px;">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <p class="text-uppercase fw-bold mb-2" style="letter-spacing:2.5px;font-size:12px;color:#8b7565;">
                    TOAST.DISTRICT CLIENT ORDERS
                </p>
                <h1 class="fw-bold mb-1" style="color:#30251f;letter-spacing:1.5px;">PESANAN SAYA</h1>
                <p class="text-muted mb-0">
                    Pantau status pesanan kamu di sini (diperbarui langsung oleh kasir).
                </p>
            </div>
            <div>
                <a href="{{ route('pelanggan.order') }}" class="btn btn-toast">
                    <i class="bi bi-plus-circle me-1"></i> Pesan Lagi
                </a>
            </div>
        </div>

        <hr style="border-top:1px solid #d9cec1;margin-bottom:24px;">

        @php
            // Mengurutkan pesanan: Menunggu (1) -> Siap/Diproses (2) -> Selesai (3) -> Dibatalkan (4)
            $sortedOrders = $orders->sortBy(function ($order) {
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

        <div class="row g-3">
            @forelse($sortedOrders as $order)
                @php
                    $items = $detailsByOrder[$order->id] ?? [];
                    $status = strtolower($order->status_pesanan);
                    $rawWaktu = $order->created_at ?? $order->tanggal_transaksi ?? null;
                    $waktuOrder = $rawWaktu ? \Carbon\Carbon::parse($rawWaktu) : null;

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
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="p-4 h-100 d-flex flex-column justify-content-between"
                         style="background:#fffdf9;border:1px solid #eee5da;border-radius:18px;box-shadow:0 8px 22px rgba(76,52,34,0.05);">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong style="color:#30251f;">{{ $order->kode_pesanan }}</strong>
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->status_pesanan)) }}
                                </span>
                            </div>

                            <div class="small mb-1">
                                <span class="text-muted">Pemesan:</span>
                                <strong>{{ $order->nama_pemesan }}</strong>
                            </div>
                            <div class="small mb-1">
                                <span class="text-muted">Pengambilan:</span>
                                <span>{{ $order->metode_pengambilan === 'dine_in' ? 'Dine-In' : 'Pick-Up (Ambil Sendiri)' }}</span>
                            </div>
                            <div class="small mb-1">
                                <span class="text-muted">Pembayaran:</span>
                                <strong>{{ strtoupper($order->jenis_pembayaran ?? 'qris') }}</strong>
                            </div>
                            <div class="small mb-1">
                                <span class="text-muted">Tanggal:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->timezone('Asia/Jakarta')->translatedFormat('d M Y') : '-' }}</strong>
                            </div>
                            <div class="small mb-3">
                                <span class="text-muted">Waktu:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-' }}</strong>
                            </div>

                            <div class="border-top border-bottom py-2 mb-3 small">
                                @foreach($items as $detail)
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $detail->jumlah }}x {{ $detail->nama_menu }}</span>
                                        <span class="fw-semibold">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-between fw-bold" style="color:#30251f;">
                            <span>Total</span>
                            <span>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center text-muted" style="background:#fffdf9;border:1px solid #eee5da;border-radius:18px;">
                        Kamu belum punya pesanan. Klik <strong>Pesan Lagi</strong> untuk mulai memesan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection