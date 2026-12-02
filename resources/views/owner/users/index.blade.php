@extends('layouts.master')

@section('title', 'Manajemen Pengguna | Toast.district')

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

    @keyframes userHeroEntrance {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes userCtaPulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.72); }
        70% { box-shadow: 0 0 0 16px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes userShineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    /* =========================================
       1. HEADER DARK LUXURY
       ========================================= */
    .user-hero-dark {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 58%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 48px 0 40px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16);
        overflow: hidden;
    }

    .user-hero-grid {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
    }

    .user-hero-spotlight {
        position: absolute;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.32) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .user-kicker {
        color: var(--td-amber);
        letter-spacing: 2.5px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .user-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2rem, 4.4vw, 3.1rem);
        font-weight: 700;
        letter-spacing: 1.5px;
        background: linear-gradient(180deg, #FFF8EE 15%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        line-height: 1.08;
        animation: userHeroEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .user-subtitle {
        color: var(--td-soft-cream);
        font-size: 14px;
    }

    .btn-user-amber {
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
        animation: userCtaPulse 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-user-amber::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
        transform: skewX(-25deg);
        animation: userShineSweep 2.8s infinite;
    }

    .btn-user-amber:hover {
        transform: translateY(-2px) scale(1.04);
    }

    .btn-user-filter {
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

    .btn-user-filter:hover {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        border-color: var(--td-caramel);
        transform: translateY(-1px);
    }

    .btn-user-reset {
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

    .btn-user-reset:hover {
        background: var(--td-espresso);
        color: var(--td-cream);
        border-color: var(--td-espresso);
    }

    /* =========================================
       2. KONTEN MANAJEMEN PENGGUNA & TABEL
       ========================================= */
    .admin-section {
        padding: 46px 0 76px;
        background-color: var(--td-cream);
        color: var(--td-espresso);
        min-height: 76vh;
    }

    .admin-card {
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 22px;
        box-shadow: 0 12px 28px rgba(26, 15, 10, 0.06);
    }

    .table-toast thead th {
        background-color: #24140C !important;
        color: var(--td-amber) !important;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1.5px solid rgba(242, 176, 107, 0.25);
        padding: 15px 16px;
    }

    .table-toast tbody tr {
        transition: background-color 0.2s ease;
    }

    .table-toast tbody tr:hover {
        background-color: #FCF6EC !important;
    }

    .table-toast tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #EFE4D4;
        font-size: 14px;
        color: var(--td-espresso);
    }

    .user-address-cell {
        max-width: 220px;
    }

    .role-badge {
        font-size: 11px;
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        display: inline-block;
    }

    .role-owner {
        background-color: #1A0F0A;
        color: #F2B06B;
    }

    .role-kasir {
        background-color: #F5E0D0;
        color: #8B4620;
    }

    .role-pelanggan {
        background-color: #E6E3D3;
        color: #4D5936;
    }

    .toast-input {
        background-color: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 14px;
        color: var(--td-espresso);
    }

    .toast-input:focus {
        background-color: #FFFFFF;
        border-color: var(--td-caramel);
        box-shadow: 0 0 0 0.2rem rgba(200, 125, 75, 0.2);
    }

    .btn-user-edit {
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

    .btn-user-edit:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
        transform: translateY(-1px) scale(1.03);
    }

    .btn-user-delete {
        background: #FDF2EE;
        color: #9A3F26;
        border: 1.5px solid #E7B9A8;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .btn-user-delete:hover {
        background: #9A3F26;
        color: #FFFFFF;
        border-color: #9A3F26;
    }

    /* =========================================
       3. MODAL TAMBAH & EDIT PENGGUNA (INPUT WARM CREAM)
       ========================================= */
    .user-modal-content {
        background: linear-gradient(160deg, #2C1B12 0%, #1A0F0A 100%);
        color: var(--td-cream);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        border-radius: 24px;
        box-shadow: 0 26px 54px rgba(0, 0, 0, 0.55);
    }

    .user-modal-content .modal-header {
        border-bottom: 1px solid rgba(242, 176, 107, 0.18);
    }

    .user-modal-content .modal-footer {
        border-top: 1px solid rgba(242, 176, 107, 0.18);
    }

    .user-modal-content .form-label {
        color: var(--td-amber);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .user-modal-content .form-control,
    .user-modal-content .form-select {
        background-color: var(--td-cream);
        color: var(--td-espresso);
        border: 1.5px solid #D9C4AA;
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 14px;
        font-weight: 600;
    }

    .user-modal-content .form-control::placeholder,
    .user-modal-content textarea::placeholder {
        color: #8C7665;
        font-weight: 500;
        opacity: 1;
    }

    .user-modal-content .form-control:focus,
    .user-modal-content .form-select:focus {
        background-color: #FFFDF9;
        color: var(--td-espresso);
        border-color: var(--td-amber);
        box-shadow: 0 0 0 0.22rem rgba(242, 176, 107, 0.28);
    }

    .user-modal-hint {
        color: var(--td-soft-cream);
        font-weight: 500;
    }
</style>

<!-- HEADER HERO -->
<section class="user-hero-dark" id="userHeroDark">
    <div class="user-hero-grid"></div>
    <div class="user-hero-spotlight" id="userHeroSpotlight"></div>
    <div class="container position-relative z-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="user-kicker mb-2">PANEL KONTROL OWNER</p>
                <h1 class="user-heading mb-1">Manajemen Akun Pengguna</h1>
                <p class="user-subtitle mb-0">
                    Kelola hak akses akun Owner, Kasir outlet, dan Pelanggan terdaftar.
                </p>
            </div>

            <button type="button" class="btn-user-amber" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus-fill"></i> Tambah Pengguna
            </button>
        </div>
    </div>
</section>

<section class="admin-section">
    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter & Pencarian -->
        <div class="admin-card p-3 p-md-4 mb-4">
            <form id="ownerUserFilterForm" action="{{ route('owner.users.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <input type="text" id="ownerUserSearchInput" name="search" value="{{ request('search') }}"
                        class="form-control toast-input" placeholder="Cari nama, email, atau nomor HP..." autocomplete="off">
                </div>
                <div class="col-md-4">
                    <select id="ownerUserRoleSelect" name="role" class="form-select toast-input">
                        <option value="">Semua Role</option>
                        <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                        <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-user-filter w-100">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    @if (request()->filled('search') || request()->filled('role'))
                        <a href="{{ route('owner.users.index') }}" class="btn-user-reset text-decoration-none">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pengguna -->
        <div class="admin-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-toast mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td class="fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $user->nama }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->no_hp }}</td>
                                <td class="user-address-cell">{{ $user->alamat }}</td>
                                <td>
                                    <span class="role-badge role-{{ $user->role }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn-user-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editUserModal{{ $user->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>

                                        @if ($user->id !== Auth::id())
                                            <form action="{{ route('owner.users.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-user-delete">
                                                    <i class="bi bi-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Pengguna -->
                            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content user-modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-white">Edit Akun Pengguna</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('owner.users.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Lengkap</label>
                                                    <input type="text" name="nama" value="{{ $user->nama }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-sm-6">
                                                        <label class="form-label">No. HP</label>
                                                        <input type="text" name="no_hp" value="{{ $user->no_hp }}" class="form-control" required>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="form-label">Role Akun</label>
                                                        <select name="role" class="form-select" required>
                                                            <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
                                                            <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                                            <option value="pelanggan" {{ $user->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Alamat</label>
                                                    <textarea name="alamat" rows="2" class="form-control" required>{{ $user->alamat }}</textarea>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label">Password Baru <small class="user-modal-hint">(Kosongkan jika tidak diubah)</small></label>
                                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn-user-amber">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content user-modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('owner.users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama kasir / pelanggan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@toastdistrict.com" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Role Akun</label>
                            <select name="role" class="form-select" required>
                                <option value="kasir">Kasir</option>
                                <option value="pelanggan">Pelanggan</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat lengkap" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-user-amber">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('userHeroDark');
        const spotlightEl = document.getElementById('userHeroSpotlight');
        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }

        const filterForm = document.getElementById('ownerUserFilterForm');
        const searchInput = document.getElementById('ownerUserSearchInput');
        const roleSelect = document.getElementById('ownerUserRoleSelect');

        if (!filterForm) return;

        if (roleSelect) {
            roleSelect.addEventListener('change', function () {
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
    });
</script>

@endsection