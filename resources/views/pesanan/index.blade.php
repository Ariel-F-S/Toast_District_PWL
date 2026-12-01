@extends('layouts.master')

@section('title', 'Pesanan Masuk | Toast.district')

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
                    TOAST.DISTRICT PICK-UP QUEUE
                </p>
                <h1 class="fw-bold mb-1" style="color:#30251f;letter-spacing:1.5px;">PESANAN MASUK</h1>
                <p class="text-muted mb-0">
                    Daftar pesanan mandiri yang siap disiapkan dan diambil oleh pembeli.
                </p>
            </div>
        </div>

        <hr style="border-top:1px solid #d9cec1;margin-bottom:24px;">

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
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $currentFilter === $key ? 'btn-toast' : 'btn-toast-outline' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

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
                                <strong>{{ strtoupper($order->jenis_pembayaran ?? 'tunai') }}</strong>
                            </div>
                            <div class="small mb-1">
                                <span class="text-muted">Tanggal:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->translatedFormat('d M Y') : '-' }}</strong>
                            </div>
                            <div class="small mb-3">
                                <span class="text-muted">Waktu:</span>
                                <strong>{{ $waktuOrder ? $waktuOrder->format('H:i') . ' WIB' : '-' }}</strong>
                            </div>

                            <div class="border-top border-bottom py-2 mb-3 small">
                                @foreach($items as $detail)
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $detail->jumlah }}x {{ $detail->nama_menu }}</span>
                                        <span class="fw-semibold">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if(!empty($order->catatan_khusus))
                                <div class="small text-muted mb-3">
                                    <strong>Catatan:</strong> {{ $order->catatan_khusus }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <div class="d-flex justify-content-between fw-bold mb-3" style="color:#30251f;">
                                <span>Total</span>
                                <span>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex gap-2">
                                @if($order->status_pesanan !== 'siap_diambil' && $order->status_pesanan !== 'selesai')
                                    <form action="{{ route('pesanan.updateStatus', $order->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="siap_diambil">
                                        <button type="submit" class="btn btn-sm btn-toast-outline w-100">
                                            Siap Diambil
                                        </button>
                                    </form>
                                @endif

                                @if($order->status_pesanan !== 'selesai')
                                    <form action="{{ route('pesanan.updateStatus', $order->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="selesai">
                                        <button type="submit" class="btn btn-sm btn-toast w-100">
                                            Sudah Diambil / Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center text-muted" style="background:#fffdf9;border:1px solid #eee5da;border-radius:18px;">
                        Belum ada pesanan masuk pada filter ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection