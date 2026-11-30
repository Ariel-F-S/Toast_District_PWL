@extends('layouts.master')

@section('title', 'Struk ' . $struk['kode_pesanan'] . ' | Toast.district')

@section('content')

@php
    $paymentMethod = strtolower($struk['metode_pembayaran'] ?? 'cash');
    $isQris = $paymentMethod === 'qris';
    $paymentLabel = $isQris ? 'QRIS' : 'Tunai (Cash)';
@endphp

<style>
    .struk-page {
        background: #f8f5ef;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .struk-paper {
        max-width: 420px;
        margin: 0 auto;
        background: #fffdf9;
        border: 1px solid #e5dacb;
        border-radius: 20px;
        padding: 26px 24px;
        box-shadow: 0 12px 28px rgba(76, 52, 34, 0.08);
    }

    .struk-dash {
        border-top: 1px dashed #cbbba8;
        margin: 14px 0;
    }

    @media print {
        nav, footer, .side-rail-nav, .no-print {
            display: none !important;
        }
        .struk-page {
            background: #fff !important;
            padding: 0 !important;
            min-height: auto !important;
        }
        .struk-paper {
            box-shadow: none !important;
            border: none !important;
            max-width: 100% !important;
            padding: 0 !important;
        }
    }
</style>

<section class="struk-page">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm text-center no-print mx-auto mb-4" style="max-width:420px;">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="struk-paper">
            <div class="text-center">
                <span class="text-uppercase fw-bold" style="letter-spacing:2.5px;font-size:11px;color:#8b7565;">
                    {{ $isQris ? 'STRUK PEMBAYARAN QRIS' : 'STRUK PEMBAYARAN TUNAI' }}
                </span>
                <h3 class="fw-bold mt-1 mb-0" style="color:#30251f;letter-spacing:1px;">
                    TOAST.DISTRICT
                </h3>
                <div class="text-muted small mt-1">{{ $struk['waktu_transaksi'] }}</div>
            </div>

            <div class="struk-dash"></div>

            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">No. Nota</span>
                <strong style="color:#3c2d24;">{{ $struk['kode_pesanan'] }}</strong>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Kasir</span>
                <span style="color:#3c2d24;">{{ $struk['kasir_nama'] }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Pembeli</span>
                <span style="color:#3c2d24;">{{ $struk['nama_pemesan'] }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Layanan</span>
                <span style="color:#3c2d24;">{{ $struk['metode_pengambilan'] === 'dine_in' ? 'Dine-In' : 'Take-Away' }}</span>
            </div>
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Pembayaran</span>
                <strong style="color:#3c2d24;">{{ $paymentLabel }}</strong>
            </div>

            <div class="struk-dash"></div>

            @foreach($struk['items'] as $item)
                <div class="mb-2">
                    <div class="fw-bold small" style="color:#3c2d24;">{{ $item['nama_menu'] }}</div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>{{ $item['jumlah'] }} x Rp{{ number_format($item['harga_satuan'], 0, ',', '.') }}</span>
                        <span class="fw-semibold" style="color:#49372b;">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach

            @if(!empty($struk['catatan_khusus']))
                <div class="text-muted small mt-2">
                    <strong>Catatan:</strong> {{ $struk['catatan_khusus'] }}
                </div>
            @endif

            <div class="struk-dash"></div>

            <div class="d-flex justify-content-between fw-bold mb-1" style="color:#30251f;">
                <span>TOTAL</span>
                <span>Rp{{ number_format($struk['total_harga'], 0, ',', '.') }}</span>
            </div>

            @if($isQris)
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>QRIS</span>
                    <span>Rp{{ number_format($struk['nominal_dibayar'], 0, ',', '.') }}</span>
                </div>
            @else
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>TUNAI</span>
                    <span>Rp{{ number_format($struk['nominal_dibayar'], 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-6" style="color:#76543c;">
                    <span>KEMBALIAN</span>
                    <span>Rp{{ number_format($struk['kembalian'], 0, ',', '.') }}</span>
                </div>
            @endif

            <div class="struk-dash"></div>

            <div class="text-center text-muted small">
                Terima kasih telah memilih Toast.district!
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-center mt-4 no-print mx-auto" style="max-width:420px;">
            <button type="button" class="btn btn-toast flex-fill" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Struk
            </button>
            <a href="{{ route('kasir.index') }}" class="btn btn-toast-outline flex-fill">
                <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
            </a>
        </div>

    </div>
</section>

@endsection