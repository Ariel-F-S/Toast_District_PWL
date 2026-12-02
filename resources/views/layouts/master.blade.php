<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Toast.district')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cream: #F8F3EA;
            --brown: #8B5E3C;
            --dark-brown: #38271F;
            --orange: #E99B50;
            --light-brown: #EADBC8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--cream);
            color: var(--dark-brown);
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            background-color: var(--cream);
            padding: 18px 0;
            border-bottom: 1px solid rgba(139, 94, 60, 0.12);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .navbar-brand span {
            color: var(--brown);
        }

        .navbar .nav-link {
            color: var(--dark-brown);
            font-size: 14px;
            font-weight: 500;
            margin: 0 12px;
            transition: 0.3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--brown);
            font-weight: 600;
        }

        .btn-toast {
            background-color: var(--brown);
            color: white;
            border: 1px solid var(--brown);
            border-radius: 30px;
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-toast:hover {
            background-color: var(--dark-brown);
            border-color: var(--dark-brown);
            color: white;
        }

        .btn-toast-outline {
            background-color: transparent;
            color: var(--dark-brown);
            border: 1px solid var(--brown);
            border-radius: 30px;
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-toast-outline:hover {
            background-color: var(--light-brown);
            color: var(--dark-brown);
        }

        /* FOOTER */
        .footer {
            background-color: var(--dark-brown);
            color: var(--cream);
            padding: 45px 0 20px;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
        }

        .footer p {
            font-size: 13px;
            color: #D8C8B8;
            line-height: 1.8;
        }

        .footer a {
            color: #D8C8B8;
            font-size: 13px;
        }

        .footer a:hover {
            color: var(--orange);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar .nav-link {
                margin: 5px 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('layouts.navbar')

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer id="outlet-kami" class="luxury-footer">
        <div class="footer-amber-glow"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row g-4 justify-content-between align-items-start">
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-6 col-sm-4">
                            <h6 class="fw-bold mb-3" style="color: var(--td-amber);">Menu</h6>
                            <ul class="list-unstyled small d-flex flex-column gap-2" style="color: var(--td-soft-cream);">
                                <li><a href="{{ url('/#menu-pilihan') }}" class="text-decoration-none text-reset">Top 3 Best Seller</a></li>
                                <li><a href="{{ url('/#rating-pelanggan') }}" class="text-decoration-none text-reset">Rating Pelanggan</a></li>
                                <li><a href="{{ url('/#profil-perusahaan') }}" class="text-decoration-none text-reset">Profil Usaha</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-4">
                            <h6 class="fw-bold mb-3" style="color: var(--td-amber);">Layanan</h6>
                            <ul class="list-unstyled small d-flex flex-column gap-2" style="color: var(--td-soft-cream);">
                                <li><a href="{{ $orderHref }}" class="text-decoration-none text-reset">Pesan Online</a></li>
                                <li><a href="{{ url('/sponsorship') }}" class="text-decoration-none text-reset">Sponsorship</a></li>
                                <li><a href="{{ $linkMapsOutlet }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-reset">Google Maps</a></li>
                            </ul>
                        </div>

                        <div class="col-12 col-sm-4">
                            <h6 class="fw-bold mb-3" style="color: var(--td-amber);">Outlet</h6>
                            <p class="small mb-1" style="color: var(--td-soft-cream);">{{ $alamatOutlet }}</p>
                            <p class="small mb-0" style="color: var(--td-soft-cream);">{{ $jamBukaOutlet }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <h4 class="serif-section-title text-white h3 mb-3">
                        Siap Menikmati Toast<br>Hangat Hari Ini?
                    </h4>
                    <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ $orderHref }}" class="btn-explosive-cta">
                            <i class="bi bi-bag-check-fill"></i> Pesan Sekarang
                        </a>
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light rounded-pill px-4 py-2" style="font-size: 13.5px; border-color: rgba(248,243,234,0.35);">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(248, 243, 234, 0.14);">

            <div class="d-flex flex-wrap justify-content-between align-items-center small" style="color: var(--td-soft-cream);">
                <span>&copy; {{ date('Y') }} {{ $namaBrand }}. All rights reserved.</span>
                <span>A Little Toast, A Lot of Happiness</span>
            </div>

            <div class="footer-giant-word">
                toast.district
            </div>
        </div>
    </footer>


    <!-- Bootstrap Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>