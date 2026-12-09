@extends('layouts.master')

@section('title', 'Kelola Menu & Stok | Toast.district')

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

    @keyframes ownerHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes ownerCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes ownerShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    /* =========================================
1. HEADER DARK LUXURY
       ========================================= */
    .owner-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .owner-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .owner-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .owner-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .owner-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2rem, 4.4vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: ownerHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .owner-hero-sub {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    .owner-hero-content {
        z-index: 2;
    }

    .btn-owner-amber {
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
        animation: ownerCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-owner-amber::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: ownerShineSweep 2.8s infinite;
    }

    .btn-owner-amber:hover {
        transform: translateY(-2px) scale(1.04);
    }

    .btn-owner-reset {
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

    .btn-owner-reset:hover {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border-color: var(--td-caramel);
        transform: translateY(-1px);
    }

    /* =========================================
2. KONTEN KELOLA MENU & TABEL
       ========================================= */
    .owner-page-wrap {
        background: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
        padding: 46px 0 76px;
    }

    .owner-card {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .owner-input,
    .owner-select {
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        background: #FFFFFF;
        color: var(--td-espresso);
        padding: 9px 14px;
    }

    .owner-input:focus,
    .owner-select:focus {
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .owner-alert-list {
        font-size: 13.5px;
    }

    .owner-table thead th {
        background-color: #24140C !important;
        color: var(--td-amber) !important;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 1.5px solid rgba(242, 176, 107, 0.25);
    }

    .owner-table tbody tr {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .owner-table tbody tr:hover {
        background-color: #FCF6EC !important;
    }

    .owner-table tbody tr:hover .owner-thumb-img {
        transform: scale(1.08) rotate(-2deg);
    }

    .owner-thumb-img {
        width: 54px;
        height: 54px;
        object-fit: cover;
        border-radius: 14px;
        border: 1.5px solid #E3D3C0;
        transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .owner-thumb-placeholder {
        width: 54px;
        height: 54px;
        background-color: #EFE4D4;
        color: var(--td-caramel);
    }

    .owner-menu-title {
        color: var(--td-espresso);
    }

    .owner-menu-desc {
        max-width: 260px;
    }

    .owner-price-text {
        color: var(--td-caramel);
    }

    .owner-stock-text {
        color: var(--td-espresso);
    }

    .badge-owner-sweet {
        background-color: #F5E0D0;
        color: #8B4620;
        font-weight: 800;
    }

    .badge-owner-salted {
        background-color: #E6E3D3;
        color: #4D5936;
        font-weight: 800;
    }

    .btn-owner-edit {
        background: #EFE4D4;
        color: var(--td-espresso);
        border: 1.5px solid #D9C4AA;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-owner-edit:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
        transform: translateY(-1px) scale(1.03);
    }

    .btn-owner-delete {
        background: #FDF2EE;
        color: #9A3F26;
        border: 1.5px solid #E7B9A8;
        border-radius: 50px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .btn-owner-delete:hover {
        background: #9A3F26;
        color: #FFFFFF;
        border-color: #9A3F26;
    }

    /* =========================================
3. MODAL TAMBAH & EDIT MENU (INPUT WARM CREAM)
       ========================================= */
    .owner-modal-content {
        background: linear-gradient(160deg, #2C1B12 0%, #1A0F0A 100%);
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        border-radius: 24px;
        box-shadow: 0 26px 54px rgba(0, 0, 0, 0.55);
    }

    .owner-modal-content .form-label {
        color: var(--td-amber);
        font-weight: 700;
        margin-bottom: 6px;
    }

    .owner-modal-content .form-control,
    .owner-modal-content .form-select {
        background-color: var(--td-cream);
        color: var(--td-espresso);
        border: 1.5px solid #D9C4AA;
        border-radius: 12px;
        font-weight: 600;
    }

    .owner-modal-content .form-control::placeholder,
    .owner-modal-content textarea::placeholder {
        color: #8C7665;
        font-weight: 500;
        opacity: 1;
    }

    .owner-modal-content .form-control:focus,
    .owner-modal-content .form-select:focus {
        background-color: #FFFDF9;
        color: var(--td-espresso);
        border-color: var(--td-amber);
        box-shadow: 0 0 0 0.22rem rgba(242, 176, 107, 0.28);
    }

    .owner-modal-content input[type="file"]::file-selector-button {
        background: linear-gradient(135deg, #2C1B12 0%, #1A0F0A 100%);
        color: var(--td-amber);
        border: none;
        border-radius: 8px;
        padding: 5px 12px;
        margin-right: 10px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
    }

    .owner-modal-hint {
        color: var(--td-soft-cream);
    }

    .btn-owner-confirm-delete {
        background: #9A3F26;
        color: #FFFFFF;
        border: 1.5px solid #C85A3B;
        border-radius: 50px;
        padding: 9px 22px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-owner-confirm-delete:hover {
        background: #B84A2C;
        color: #FFFFFF;
    }
</style>

<!-- HEADER HERO -->
<section class="owner-hero-dark" id="ownerHeroDark">
    <div class="owner-hero-grid"></div>
    <div class="owner-hero-spotlight" id="ownerHeroSpotlight"></div>
    <div class="container position-relative owner-hero-content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="owner-kicker mb-2">TOAST.DISTRICT OWNER CONSOLE</p>
                <h1 class="owner-heading mb-1">Kelola Menu &amp; Stok</h1>
                <p class="mb-0 owner-hero-sub">
                    Atur daftar roti toast, harga jual, foto produk, dan ketersediaan stok harian.
                </p>
            </div>
            <button type="button" class="btn-owner-amber" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                <i class="bi bi-plus-circle-fill"></i> Tambah Menu
            </button>
        </div>
    </div>
</section>

<section class="owner-page-wrap">
    <div class="container">

        <!-- Alert Notifikasi -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <ul class="mb-0 ps-3 owner-alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter & Pencarian (otomatis submit, tanpa tombol Filter) -->
        <div class="owner-card mb-4">
            <div class="card-body p-3 p-md-4">
                <form id="ownerMenuFilterForm" action="{{ route('owner.menus.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input type="text"
                               id="ownerMenuSearchInput"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control owner-input"
                               placeholder="Cari nama menu toast..."
                               autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <select id="ownerMenuCategorySelect" name="kategori" class="form-select owner-select">
                            <option value="all">Semua Kategori</option>
                            <option value="manis" {{ request('kategori') === 'manis' ? 'selected' : '' }}>Sweet Toast (Manis)</option>
                            <option value="asin" {{ request('kategori') === 'asin' ? 'selected' : '' }}>Salted Toast (Asin)</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex">
                        <a href="{{ route('owner.menus.index') }}" class="btn-owner-reset text-decoration-none w-100 text-center"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Menu -->
        <div class="owner-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 owner-table">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3" style="width: 78px;">Foto</th>
                            <th class="py-3">Nama Menu</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Stok</th>
                            <th class="py-3">Status</th>
                            <th class="pe-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            @php
                                $imgUrl = $menu->gambar
                                    ? (str_starts_with($menu->gambar, 'menus/') ? asset('storage/' . $menu->gambar) : asset($menu->gambar))
                                    : null;
                            @endphp
                            <tr>
                                <td class="ps-4 py-3">
                                    @if ($imgUrl)
                                        <img src="{{ $imgUrl }}" alt="{{ $menu->nama_menu }}" class="owner-thumb-img">
                                    @else
                                        <div class="rounded-3 d-flex align-items-center justify-content-center owner-thumb-placeholder">
                                            <i class="bi bi-image fs-5"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold owner-menu-title">{{ $menu->nama_menu }}</div>
                                    <small class="text-muted d-block text-truncate owner-menu-desc">
                                        {{ $menu->deskripsi ?? 'Tidak ada deskripsi' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ $menu->kategori === 'manis' ? 'badge-owner-sweet' : 'badge-owner-salted' }}">
                                        {{ $menu->kategori === 'manis' ? 'Sweet' : 'Salted' }}
                                    </span>
                                </td>
                                <td class="fw-bold owner-price-text">
                                    Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                </td>
                                <td class="fw-bold owner-stock-text">{{ $menu->stok }} pcs</td>
                                <td>
                                    @if ($menu->stok == 0)
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-bold">Habis</span>
                                    @elseif ($menu->stok <= 5)
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 fw-bold">Menipis</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">Tersedia</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <button type="button" class="btn-owner-edit me-1" data-bs-toggle="modal" data-bs-target="#editMenuModal{{ $menu->id }}">
                                        <i class="bi bi-pencil-square me-1"></i> Edit / Restock
                                    </button>
                                    <form action="{{ route('owner.menus.destroy', $menu->id) }}" method="POST" class="d-inline owner-delete-form" data-menu-name="{{ $menu->nama_menu }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-owner-delete" title="Hapus Menu">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Menu -->
                            <div class="modal fade" id="editMenuModal{{ $menu->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content owner-modal-content">
                                        <form action="{{ route('owner.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom-0 pb-0">
                                                <h5 class="modal-title fw-bold text-white">Edit &amp; Restock Menu</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small">Nama Menu</label>
                                                    <input type="text" name="nama_menu" value="{{ $menu->nama_menu }}" class="form-control" required>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Kategori</label>
                                                        <select name="kategori" class="form-select" required>
                                                            <option value="manis" {{ $menu->kategori === 'manis' ? 'selected' : '' }}>Sweet (Manis)</option>
                                                            <option value="asin" {{ $menu->kategori === 'asin' ? 'selected' : '' }}>Salted (Asin)</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Harga (Rp)</label>
                                                        <input type="number" name="harga" value="{{ $menu->harga }}" min="0" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Stok (pcs)</label>
                                                        <input type="number" name="stok" value="{{ $menu->stok }}" min="0" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small">Deskripsi</label>
                                                    <textarea name="deskripsi" rows="2" class="form-control">{{ $menu->deskripsi }}</textarea>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small">Ganti Foto Produk (Opsional)</label>
                                                    <input type="file" name="gambar" accept="image/*" class="form-control">
                                                    <small class="owner-modal-hint">Biarkan kosong jika tidak ingin mengganti foto.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top-0 pt-0">
                                                <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn-owner-amber">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Belum ada data menu. Klik tombol <strong>Tambah Menu</strong> untuk mulai menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Konfirmasi Hapus Menu -->
<div class="modal fade" id="deleteMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content owner-modal-content">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-white"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Konfirmasi Hapus Menu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0 owner-modal-hint">
                    Yakin ingin menghapus menu <strong class="text-white" id="deleteMenuNameText">ini</strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn-owner-confirm-delete" id="confirmDeleteMenuBtn">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="addMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content owner-modal-content">
            <form action="{{ route('owner.menus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-white">Tambah Menu Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small">Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Choco Crunchy Toast" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="manis">Sweet (Manis)</option>
                                <option value="asin">Salted (Asin)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Harga (Rp)</label>
                            <input type="number" name="harga" min="0" class="form-control" placeholder="10000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Stok Awal</label>
                            <input type="number" name="stok" min="0" value="20" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" class="form-control" placeholder="Isian roti panggang..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Foto Produk</label>
                        <input type="file" name="gambar" accept="image/*" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-owner-amber">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('ownerHeroDark');
        const spotlightEl = document.getElementById('ownerHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }

        const filterForm = document.getElementById('ownerMenuFilterForm');
        const searchInput = document.getElementById('ownerMenuSearchInput');
        const categorySelect = document.getElementById('ownerMenuCategorySelect');

        if (filterForm) {
            if (categorySelect) {
                categorySelect.addEventListener('change', function () {
                    filterForm.submit();
                });
            }

            if (searchInput) {
                let typingTimer;
                searchInput.addEventListener('input', function () {
                    clearTimeout(typingTimer);
                    typingTimer = setTimeout(() => {
                        filterForm.submit();
                    }, 400);
                });

                if (searchInput.value.length > 0) {
                    searchInput.focus();
                    searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
                }
            }
        }

        const deleteModalEl = document.getElementById('deleteMenuModal');
        const deleteMenuNameText = document.getElementById('deleteMenuNameText');
        const confirmDeleteBtn = document.getElementById('confirmDeleteMenuBtn');
        let pendingDeleteForm = null;
        let deleteModalInstance = null;

        if (deleteModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            deleteModalInstance = bootstrap.Modal.getOrCreateInstance(deleteModalEl);
        }

        document.querySelectorAll('.owner-delete-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!deleteModalInstance) {
                    return;
                }
                e.preventDefault();
                pendingDeleteForm = form;
                const menuName = form.getAttribute('data-menu-name') || 'menu ini';
                if (deleteMenuNameText) {
                    deleteMenuNameText.textContent = menuName;
                }
                deleteModalInstance.show();
            });
        });

        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', function () {
                if (pendingDeleteForm) {
                    const formToSubmit = pendingDeleteForm;
                    pendingDeleteForm = null;
                    if (deleteModalInstance) {
                        deleteModalInstance.hide();
                    }
                    formToSubmit.submit();
                }
            });
        }
    });
</script>
@endsection