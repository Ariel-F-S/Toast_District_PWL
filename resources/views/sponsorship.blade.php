@extends('layouts.master')

@php
    $spProfile = $profile ?? null;
    $spBrand = optional($spProfile)->nama_usaha ?? 'toast.district';
    $spAlamat = optional($spProfile)->alamat ?? 'Kota Kediri, Jawa Timur';
    $spJam = optional($spProfile)->jam_operasional ?? '10.00 - 22.00 WIB';
    $spWaRaw = optional($spProfile)->no_wa_sponsorship ?? '6285232049199';
    $spWaClean = preg_replace('/[^0-9]/', '', $spWaRaw) ?: '6285232049199';
    $spMsgDefault = optional($spProfile)->pesan_default_sponsorship ?? "Halo {$spBrand}, kami tertarik untuk mengajukan kerja sama sponsorship acara di {$spAlamat}.";
    $spWaUrl = "https://wa.me/{$spWaClean}?text=" . urlencode($spMsgDefault);
    $spOrderHref = auth()->check() ? url('/menu') : url('/login');
@endphp

@section('title', 'Sponsorship | ' . $spBrand)

@section('content')

<style>
    html {
        scroll-behavior: smooth;
    }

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

    @keyframes heroFadeUp {
        0% {
            opacity: 0;
            transform: translateY(36px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes floatBadge {
        0%, 100% { transform: translateY(0px) rotate(-1.5deg); }
        50% { transform: translateY(-10px) rotate(1.5deg); }
    }

    @keyframes pulseAmberRing {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.65); }
        70% { box-shadow: 0 0 0 18px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes spTickerRun {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* =========================================
1. SPONSORSHIP HERO DARK LUXURY
       ========================================= */
    .sp-hero-section {
        position: relative;
        background: radial-gradient(circle at 50% 25%, #442718 0%, #24140C 55%, var(--td-espresso) 100%);
        color: var(--td-cream);
        padding: 76px 0 84px;
        overflow: hidden;
    }

    .sp-grid-bg {
        position: absolute;
        inset: -15%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.06) 1px, transparent 1px);
        background-size: 52px 52px;
        pointer-events: none;
        z-index: 0;
    }

    .sp-spotlight {
        position: absolute;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.34) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        z-index: 1;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .sp-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(242, 176, 107, 0.14);
        border: 1px solid rgba(242, 176, 107, 0.42);
        color: var(--td-amber);
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 7px 16px;
        border-radius: 50px;
    }

    .sp-hero-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.4rem, 5.2vw, 4.2rem);
        font-weight: 700;
        line-height: 1.06;
        color: #FFF8EE;
        animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .sp-hero-title span {
        background: linear-gradient(135deg, #F2B06B 15%, #C87D4B 90%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .sp-glass-card {
        position: relative;
        background: rgba(44, 27, 18, 0.72);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-radius: 28px;
        padding: 36px 28px;
        box-shadow: 0 26px 50px rgba(0, 0, 0, 0.5);
        animation: floatBadge 5.5s ease-in-out infinite;
    }

    .sp-logo-ring {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background: #F8F3EA;
        border: 3px solid var(--td-amber);
        padding: 4px;
        margin: 0 auto 18px;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.45);
        overflow: hidden;
    }

    .sp-logo-ring img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .sp-btn-primary {
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso) !important;
        font-weight: 800;
        font-size: 14px;
        padding: 13px 28px;
        border-radius: 50px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        animation: pulseAmberRing 2.4s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .sp-btn-primary:hover {
        transform: translateY(-3px) scale(1.04);
    }

    .sp-btn-outline {
        background: rgba(44, 27, 18, 0.65);
        color: var(--td-cream) !important;
        border: 1.5px solid rgba(242, 176, 107, 0.5);
        font-weight: 700;
        font-size: 14px;
        padding: 12px 26px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
    }

    .sp-btn-outline:hover {
        background: rgba(242, 176, 107, 0.16);
        border-color: var(--td-amber);
        color: var(--td-amber) !important;
        transform: translateY(-2px);
    }

    /* =========================================
2. RUNNING STRIP
       ========================================= */
    .sp-marquee-strip {
        background: linear-gradient(90deg, var(--td-caramel), var(--td-amber), var(--td-caramel));
        color: var(--td-espresso);
        padding: 12px 0;
        overflow: hidden;
        white-space: nowrap;
        font-weight: 900;
        font-size: 12px;
        letter-spacing: 2.3px;
        text-transform: uppercase;
    }

    .sp-marquee-track {
        display: inline-block;
        animation: spTickerRun 22s linear infinite;
    }

    /* =========================================
3. PERSYARATAN & BENTUK KOLABORASI (CREAM BAND + 3D TILT)
       ========================================= */
    .sp-cream-band {
        background-color: var(--td-cream);
        color: var(--td-espresso);
        padding: 88px 0;
    }

    .sp-section-kicker {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--td-caramel);
        margin-bottom: 8px;
    }

    .sp-serif-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2rem, 3.8vw, 3rem);
        font-weight: 700;
        line-height: 1.1;
        color: var(--td-espresso);
    }

    .sp-tilt-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 24px;
        padding: 28px 24px;
        height: 100%;
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        overflow: hidden;
    }

    .sp-tilt-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 22px 42px rgba(26, 15, 10, 0.14);
    }

    .sp-gloss {
        position: absolute;
        inset: 0;
        background: radial-gradient(260px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.25), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .sp-tilt-card:hover .sp-gloss {
        opacity: 1;
    }

    .sp-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #24140C, #3D2316);
        color: var(--td-amber);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 18px;
        box-shadow: 0 10px 20px rgba(26, 15, 10, 0.16);
    }

    /* =========================================
4. CTA PENGAJUAN SPONSORSHIP (DARK BAND)
       ========================================= */
    .sp-cta-band {
        background: radial-gradient(circle at 50% 45%, #361F14 0%, var(--td-espresso) 80%);
        color: var(--td-cream);
        padding: 84px 0;
        border-top: 1px solid rgba(242, 176, 107, 0.16);
    }

    .sp-cta-box {
        background: rgba(44, 27, 18, 0.72);
        border: 1.5px solid rgba(242, 176, 107, 0.5);
        backdrop-filter: blur(14px);
        border-radius: 28px;
        padding: 44px 30px;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
    }

    .sp-reveal {
        opacity: 0;
        transform: translateY(34px) scale(0.97);
        transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sp-reveal.revealed {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
</style>

<!-- =========================================================
1. HERO SECTION
     ========================================================= -->
<section class="sp-hero-section" id="spHeroSection">
    <div class="sp-grid-bg"></div>
    <div class="sp-spotlight" id="spSpotlight"></div>

    <div class="container position-relative" style="z-index: 3;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="sp-kicker mb-3">
                    <i class="bi bi-stars"></i> Partnership &amp; Event Collaboration
                </div>

                <h1 class="sp-hero-title mb-3">
                    Let&rsquo;s Create Something<br><span>Delicious</span> Together!
                </h1>

                <p class="mb-4" style="color: var(--td-soft-cream); font-size: 15px; line-height: 1.85; max-width: 580px;">
                    <strong class="text-white">{{ $spBrand }}</strong> membuka peluang kolaborasi dan kerja sama sponsorship untuk kegiatan kampus, komunitas, konser, turnamen, maupun event kreatif di <strong class="text-white">{{ $spAlamat }}</strong>.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $spWaUrl }}" target="_blank" rel="noopener noreferrer" class="sp-btn-primary">
                        <i class="bi bi-whatsapp"></i> Ajukan via WhatsApp
                    </a>
                    <a href="#requirements" class="sp-btn-outline">
                        <i class="bi bi-list-check"></i> Lihat Persyaratan
                    </a>
                    <a href="{{ $spOrderHref }}" class="sp-btn-outline">
                        <i class="bi bi-bag-heart"></i> Pesan Menu
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="sp-glass-card text-center">
                    <div class="sp-logo-ring">
                        <img src="{{ asset('images/logo-toast.png') }}" alt="Logo {{ $spBrand }}">
                    </div>
                    <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(242, 176, 107, 0.16); color: var(--td-amber); border: 1px solid rgba(242, 176, 107, 0.4);">
                        <i class="bi bi-geo-alt-fill me-1"></i> {{ $spAlamat }}
                    </span>
                    <h2 class="h4 fw-bold text-white mt-2 mb-2">Grow &amp; Warm Up Your Event</h2>
                    <p class="small mb-4" style="color: var(--td-soft-cream); line-height: 1.7;">
                        Sajian toast hangat dengan varian Sweet &amp; Salted yang bikin suasana acara makin hidup dan berkesan.
                    </p>
                    <div class="row g-2 pt-3 border-top text-start" style="border-color: rgba(248, 243, 234, 0.14) !important;">
                        <div class="col-6">
                            <small class="d-block text-uppercase" style="color: var(--td-soft-cream); font-size: 10px; letter-spacing: 1.2px;">Jam Operasional</small>
                            <span class="small fw-bold text-white">{{ $spJam }}</span>
                        </div>
                        <div class="col-6">
                            <small class="d-block text-uppercase" style="color: var(--td-soft-cream); font-size: 10px; letter-spacing: 1.2px;">Kontak Partner</small>
                            <span class="small fw-bold" style="color: var(--td-amber);">{{ $spWaRaw }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
2. RUNNING STRIP
     ========================================================= -->
<div class="sp-marquee-strip">
    <div class="sp-marquee-track">
        <span>SPONSORSHIP &amp; EVENT PARTNER &bull; KAMPUS &amp; KOMUNITAS &bull; SWEET &amp; SALTED TOAST &bull; KEDIRI &bull; </span>
        <span>SPONSORSHIP &amp; EVENT PARTNER &bull; KAMPUS &amp; KOMUNITAS &bull; SWEET &amp; SALTED TOAST &bull; KEDIRI &bull; </span>
    </div>
</div>

<!-- =========================================================
3. SPONSORSHIP REQUIREMENTS (3D TILT CARDS)
     ========================================================= -->
<section id="requirements" class="sp-cream-band">
    <div class="container">
        <div class="text-center mb-5 sp-reveal">
            <p class="sp-section-kicker">Langkah Pengajuan</p>
            <h2 class="sp-serif-heading mb-2">Sponsorship Requirements</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 540px; font-size: 14.5px;">
                Siapkan poin-poin berikut sebelum menghubungi tim {{ $spBrand }} agar proses review proposal berjalan cepat.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 sp-reveal" data-delay="0">
                <div class="sp-tilt-card js-sp-tilt">
                    <div class="sp-gloss"></div>
                    <div class="sp-icon-badge">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <span class="badge rounded-pill mb-2" style="background: #F5E0D0; color: #8B4620; font-size: 11px; font-weight: 800;">01 &bull; Detail Acara</span>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--td-espresso);">Informasi Kegiatan</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.75;">
                        Sertakan nama acara, tema, tanggal serta jam pelaksanaan, lokasi venue, dan target audiens kegiatan yang akan diselenggarakan.
                    </p>
                </div>
            </div>

            <div class="col-md-4 sp-reveal" data-delay="90">
                <div class="sp-tilt-card js-sp-tilt">
                    <div class="sp-gloss"></div>
                    <div class="sp-icon-badge">
                        <i class="bi bi-file-earmark-richtext-fill"></i>
                    </div>
                    <span class="badge rounded-pill mb-2" style="background: #E6E3D3; color: #4D5936; font-size: 11px; font-weight: 800;">02 &bull; Deck / Proposal</span>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--td-espresso);">Proposal Kerja Sama</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.75;">
                        Lampirkan gambaran konsep acara, estimasi jumlah peserta/pengunjung, serta skema benefit atau bentuk kolaborasi yang ditawarkan.
                    </p>
                </div>
            </div>

            <div class="col-md-4 sp-reveal" data-delay="180">
                <div class="sp-tilt-card js-sp-tilt">
                    <div class="sp-gloss"></div>
                    <div class="sp-icon-badge">
                        <i class="bi bi-person-vcard-fill"></i>
                    </div>
                    <span class="badge rounded-pill mb-2" style="background: #F5E0D0; color: #8B4620; font-size: 11px; font-weight: 800;">03 &bull; Narahubung</span>
                    <h3 class="h5 fw-bold mb-2" style="color: var(--td-espresso);">Informasi Penanggung Jawab</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.75;">
                        Cantumkan nama lengkap, peran/divisi kepanitiaan, dan nomor WhatsApp aktif penanggung jawab yang dapat dihubungi tim {{ $spBrand }}.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
4. CTA COLLABORATION SECTION
     ========================================================= -->
<section class="sp-cta-band">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 sp-reveal">
                <div class="sp-cta-box text-center">
                    <span class="sp-kicker mb-3">
                        <i class="bi bi-chat-heart-fill"></i> Fast Response Partnership
                    </span>
                    <h2 class="sp-serif-heading text-white mb-2">
                        Interested in Collaborating?
                    </h2>
                    <p class="mb-2" style="color: var(--td-soft-cream); font-size: 14.5px;">
                        Kirimkan detail kegiatan dan proposal kamu langsung ke tim <strong class="text-white">{{ $spBrand }}</strong>.
                    </p>
                    <p class="fw-bold mb-4" style="color: var(--td-amber); font-size: 15px;">
                        <i class="bi bi-whatsapp me-1"></i> {{ $spWaRaw }}
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ $spWaUrl }}" target="_blank" rel="noopener noreferrer" class="sp-btn-primary">
                            <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                        </a>
                        <a href="{{ url('/') }}" class="sp-btn-outline">
                            <i class="bi bi-house-door"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('spHeroSection');
        const spotlightEl = document.getElementById('spSpotlight');

        if (heroEl && spotlightEl) {
            heroEl.addEventListener('mousemove', function (e) {
                const rect = heroEl.getBoundingClientRect();
                spotlightEl.style.left = `${e.clientX - rect.left}px`;
                spotlightEl.style.top = `${e.clientY - rect.top}px`;
            });
        }

        document.querySelectorAll('.js-sp-tilt').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotY = ((x / rect.width) - 0.5) * 12;
                const rotX = -((y / rect.height) - 0.5) * 12;

                card.style.setProperty('--gx', `${x}px`);
                card.style.setProperty('--gy', `${y}px`);
                card.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-6px)`;
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
            });
        });

        const revealEls = document.querySelectorAll('.sp-reveal');
        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-delay');
                    if (delay) entry.target.style.transitionDelay = delay + 'ms';
                    entry.target.classList.add('revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    });
</script>

@endsection