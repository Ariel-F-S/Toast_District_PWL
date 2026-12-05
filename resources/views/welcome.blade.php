@extends('layouts.master')

@section('title', 'Home | Toast.district')

@section('content')

<style>
    html {
        scroll-behavior: smooth;
    }

    /* =========================================
1. PALET WARNA & PENYELARASAN NAVBAR DARK LUXURY
       ========================================= */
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

    header,
    nav.navbar,
    .navbar {
        background-color: rgba(26, 15, 10, 0.9) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        border-bottom: 1px solid rgba(242, 176, 107, 0.16) !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35) !important;
        position: sticky;
        top: 0;
        z-index: 1050;
    }

    .navbar .navbar-brand,
    .navbar .nav-link,
    header a {
        color: var(--td-cream) !important;
        transition: color 0.25s ease;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active,
    header a:hover {
        color: var(--td-amber) !important;
    }

    .navbar .btn,
    header .btn {
        background: linear-gradient(135deg, var(--td-amber), var(--td-caramel)) !important;
        color: var(--td-espresso) !important;
        border: none !important;
        font-weight: 700 !important;
        border-radius: 50px !important;
    }

    /* =========================================
2. KEYFRAMES ANIMASI "DAR DER DOR DUARRR" & SLIDER RATING
       ========================================= */
    @keyframes titleEntrance {
        0% {
            opacity: 0;
            clip-path: inset(100% 0 0 0);
            transform: translateY(70px) scale(1.06);
        }
        100% {
            opacity: 1;
            clip-path: inset(0 0 0 0);
            transform: translateY(0) scale(1);
        }
    }

    @keyframes shockwaveDouble {
        0% {
            width: 60px;
            height: 60px;
            opacity: 1;
            border-width: 5px;
        }
        100% {
            width: 620px;
            height: 620px;
            opacity: 0;
            border-width: 1px;
        }
    }

    @keyframes flashBurst {
        0% {
            opacity: 0.95;
            transform: translate(-50%, -50%) scale(0.4);
        }
        100% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(2.1);
        }
    }

    @keyframes popToCenter {
        0% {
            opacity: 0.45;
            transform: scale(0.65) translateY(25px) rotate(-10deg);
        }
        65% {
            opacity: 1;
            transform: scale(1.24) translateY(-4px) rotate(3deg);
        }
        100% {
            opacity: 1;
            transform: scale(1.16) translateY(8px) rotate(0deg);
        }
    }

    @keyframes chipFloatA {
        0%, 100% { transform: translate(0, 0) rotate(-3deg); }
        50% { transform: translate(-12px, -16px) rotate(4deg); }
    }

    @keyframes chipFloatB {
        0%, 100% { transform: translate(0, 0) rotate(4deg); }
        50% { transform: translate(14px, -14px) rotate(-4deg); }
    }

    @keyframes ctaPulseGlow {
        0% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0.85); }
        70% { box-shadow: 0 0 0 20px rgba(242, 176, 107, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 176, 107, 0); }
    }

    @keyframes shineSweep {
        0% { left: -120%; }
        35%, 100% { left: 160%; }
    }

    @keyframes tickerRun {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    @keyframes ratingMarqueeLeft {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    @keyframes ratingMarqueeRight {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }

    /* =========================================
3. EXPLOSIVE HERO + SLOT-SWAP STACKED MENU DECK
       ========================================= */
    .explosive-hero {
        position: relative;
        min-height: 94vh;
        background: radial-gradient(circle at 50% 44%, #442718 0%, #24140C 52%, var(--td-espresso) 100%);
        color: var(--td-cream);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 28px 0 42px;
        perspective: 1200px;
    }

    .hero-perspective-grid {
        position: absolute;
        inset: -20%;
        background-image:
            linear-gradient(rgba(242, 176, 107, 0.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(242, 176, 107, 0.07) 1px, transparent 1px);
        background-size: 54px 54px;
        transform: rotateX(45deg);
        pointer-events: none;
        z-index: 0;
    }

    .hero-cursor-spotlight {
        position: absolute;
        width: 560px;
        height: 560px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 125, 75, 0.38) 0%, rgba(26, 15, 10, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        z-index: 1;
        transition: left 0.14s ease-out, top 0.14s ease-out;
    }

    .hero-mega-brand {
        position: relative;
        z-index: 2;
        text-align: center;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(3.3rem, 11.4vw, 10.4rem);
        font-weight: 700;
        line-height: 0.92;
        letter-spacing: -2px;
        background: linear-gradient(180deg, #FFF8EE 20%, #C87D4B 95%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        user-select: none;
        margin-top: 6px;
        animation: titleEntrance 0.85s cubic-bezier(0.16, 1, 0.3, 1) both;
        transition: transform 0.14s ease-out;
    }

    .stacked-menu-arena {
        position: relative;
        z-index: 4;
        margin-top: -10px;
        min-height: 430px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 10px 30px;
    }

    .burst-flash-orb {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 232, 194, 0.95) 0%, rgba(242, 176, 107, 0.45) 45%, transparent 72%);
        transform: translate(-50%, -50%) scale(0);
        opacity: 0;
        pointer-events: none;
        z-index: 1;
    }

    .burst-flash-orb.ignite {
        animation: flashBurst 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .shockwave-ring-1,
    .shockwave-ring-2 {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        border: 3px solid var(--td-amber);
        pointer-events: none;
        opacity: 0;
        z-index: 2;
    }

    .shockwave-ring-1.boom {
        animation: shockwaveDouble 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .shockwave-ring-2.boom {
        border-color: #FFF8EE;
        animation: shockwaveDouble 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards;
    }

    .stacked-toast-deck {
        position: relative;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: nowrap;
        width: 100%;
        max-width: 100%;
    }

    .stacked-toast-item {
        position: relative;
        flex-shrink: 1;
        width: clamp(105px, 12.5vw, 170px);
        height: clamp(145px, 18vw, 215px);
        margin-left: -34px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transform: scale(0.84) translateY(24px);
        filter: brightness(0.64) drop-shadow(0 16px 22px rgba(0, 0, 0, 0.65));
        z-index: 3;
        transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
                    width 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                    height 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                    filter 0.35s ease,
                    margin 0.35s ease;
    }

    .stacked-toast-item:first-child {
        margin-left: 0;
    }

    .stacked-toast-item img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        pointer-events: none;
    }

    .stacked-toast-item:not(.is-highlighted):hover {
        transform: scale(0.96) translateY(4px);
        filter: brightness(0.95) drop-shadow(0 22px 28px rgba(0, 0, 0, 0.75));
        z-index: 9;
    }

    .stacked-toast-item.is-highlighted {
        flex-shrink: 0;
        width: clamp(235px, 27vw, 325px);
        height: clamp(280px, 32vw, 375px);
        transform: scale(1.16) translateY(8px);
        filter: brightness(1.08) drop-shadow(0 34px 48px rgba(242, 176, 107, 0.55));
        z-index: 15;
        margin-left: -10px;
        margin-right: 24px;
    }

    .stacked-toast-item.is-highlighted:first-child {
        margin-left: 0;
    }

    .stacked-toast-item.pop-center-anim {
        animation: popToCenter 0.52s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .hero-bestseller-crown {
        position: absolute;
        top: -6px;
        background: linear-gradient(135deg, #FFD66B 0%, #E08A3C 100%);
        color: #1A0F0A;
        font-size: 9.5px;
        font-weight: 900;
        padding: 3px 10px;
        border-radius: 50px;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.5);
        letter-spacing: 0.4px;
        white-space: nowrap;
        pointer-events: none;
        z-index: 4;
        transition: top 0.35s ease;
    }

    .stacked-toast-item.is-highlighted .hero-bestseller-crown {
        top: 24px;
        font-size: 10.5px;
        padding: 4px 12px;
    }

    .stacked-item-badge {
        position: absolute;
        bottom: -8px;
        background: linear-gradient(135deg, var(--td-amber), var(--td-caramel));
        color: var(--td-espresso);
        font-size: 11.5px;
        font-weight: 800;
        padding: 5px 15px;
        border-radius: 50px;
        white-space: nowrap;
        opacity: 0;
        transform: translateY(8px) scale(0.8);
        pointer-events: none;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.45);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .stacked-toast-item.is-highlighted .stacked-item-badge {
        opacity: 1;
        transform: translateY(0) scale(0.85);
    }

    .flavor-chip {
        position: absolute;
        z-index: 6;
        background: rgba(44, 27, 18, 0.82);
        border: 1px solid rgba(242, 176, 107, 0.48);
        backdrop-filter: blur(10px);
        color: var(--td-cream);
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.45);
        white-space: nowrap;
    }

    .chip-1 { top: 4%; left: 8%; animation: chipFloatA 4.2s ease-in-out infinite; }
    .chip-2 { top: 8%; right: 8%; animation: chipFloatB 4.8s ease-in-out infinite; }

    .hero-bottom-bar {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 20px;
        margin-top: 12px;
        position: relative;
        z-index: 6;
    }

    .hero-rating-centered {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        max-width: 440px;
    }

    .glass-price-card {
        background: rgba(44, 27, 18, 0.72);
        border: 1.5px solid rgba(242, 176, 107, 0.55);
        backdrop-filter: blur(14px);
        border-radius: 20px;
        padding: 14px 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: left;
        gap: 14px;
        color: var(--td-cream);
        text-decoration: none;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.52);
        transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.25s ease;
    }

    .glass-price-card:hover {
        transform: translateY(-5px) scale(1.03);
        border-color: var(--td-amber);
        color: var(--td-cream);
    }

    .btn-explosive-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--td-amber) 0%, var(--td-caramel) 100%);
        color: var(--td-espresso);
        font-weight: 800;
        font-size: 15px;
        padding: 14px 34px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        animation: ctaPulseGlow 2.3s infinite;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-explosive-cta::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.7), transparent);
        transform: skewX(-25deg);
        animation: shineSweep 2.6s infinite;
    }

    .btn-explosive-cta:hover {
        transform: scale(1.07) translateY(-2px);
        color: var(--td-espresso);
    }

    /* =========================================
4. RUNNING TICKER & TOP 3 BEST SELLER SPOTLIGHT + SEMUA MENU
       ========================================= */
    .kinetic-strip {
        background: linear-gradient(90deg, var(--td-caramel), var(--td-amber), var(--td-caramel));
        color: var(--td-espresso);
        padding: 13px 0;
        overflow: hidden;
        white-space: nowrap;
        font-weight: 900;
        font-size: 12.5px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
    }

    .kinetic-strip-track {
        display: inline-block;
        animation: tickerRun 22s linear infinite;
    }

    .menu-showcase-wrap {
        background-color: var(--td-cream);
        color: var(--td-espresso);
        padding: 88px 0;
    }

    .kicker-brown {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--td-caramel);
        margin-bottom: 8px;
    }

    .serif-section-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.1rem, 4.2vw, 3.3rem);
        font-weight: 700;
        line-height: 1.08;
        color: var(--td-espresso);
    }

    .bestseller-spotlight-banner {
        background: linear-gradient(135deg, #24140C 0%, #3A2114 55%, #1A0F0A 100%);
        border: 2px solid var(--td-amber);
        border-radius: 28px;
        padding: 32px;
        color: var(--td-cream);
        margin-bottom: 52px;
        box-shadow: 0 24px 48px rgba(26, 15, 10, 0.22);
        position: relative;
        overflow: hidden;
    }

    .bestseller-mini-box {
        background: rgba(255, 248, 238, 0.06);
        border: 1px solid rgba(242, 176, 107, 0.35);
        border-radius: 22px;
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.3s ease, background 0.3s ease;
    }

    .bestseller-mini-box:hover {
        transform: translateY(-6px);
        border-color: var(--td-amber);
        background: rgba(255, 248, 238, 0.11);
    }

    .bestseller-spotlight-img {
        width: 195px;
        height: 195px;
        object-fit: contain;
        filter: drop-shadow(0 18px 24px rgba(0, 0, 0, 0.65));
        transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .bestseller-mini-box:hover .bestseller-spotlight-img {
        transform: scale(1.1) rotate(-3deg);
    }

    .menu-filter-pill {
        background: #EFE4D4;
        border: 1px solid #DFCBB2;
        color: var(--td-espresso);
        font-size: 12.5px;
        font-weight: 700;
        padding: 8px 18px;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .menu-filter-pill.active,
    .menu-filter-pill:hover {
        background: var(--td-espresso);
        color: var(--td-amber);
        border-color: var(--td-espresso);
    }

    .tilt-menu-card {
        position: relative;
        background: #FFFFFF;
        border: 1.5px solid #E3D3C0;
        border-radius: 24px;
        padding: 18px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transform-style: preserve-3d;
        transition: transform 0.18s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        overflow: hidden;
    }

    .tilt-menu-card.is-best-seller-card {
        border: 2px solid #D98A3C;
        background: linear-gradient(180deg, #FFFDF8 0%, #FFF6E8 100%);
        box-shadow: 0 16px 34px rgba(200, 125, 75, 0.16);
    }

    .tilt-menu-card:hover {
        border-color: var(--td-caramel);
        box-shadow: 0 24px 44px rgba(26, 15, 10, 0.16);
    }

    .card-gloss-sheen {
        position: absolute;
        inset: 0;
        background: radial-gradient(280px circle at var(--gx, 50%) var(--gy, 50%), rgba(242, 176, 107, 0.28), transparent 65%);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
        z-index: 2;
    }

    .tilt-menu-card:hover .card-gloss-sheen {
        opacity: 1;
    }

    .menu-img-stage {
        position: relative;
        background: radial-gradient(circle at center, #FCF6EC 0%, #EFE0CC 100%);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 14px;
        text-align: center;
    }

    .menu-img-stage img {
        width: 100%;
        height: 185px;
        object-fit: contain;
        mix-blend-mode: multiply;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
    }

    .tilt-menu-card:hover .menu-img-stage img {
        transform: scale(1.14) translateY(-8px) rotate(-3deg);
        filter: drop-shadow(0 16px 20px rgba(26, 15, 10, 0.24));
    }

    .badge-sweet-pill {
        background-color: #F5E0D0;
        color: #8B4620;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-salty-pill {
        background-color: #E6E3D3;
        color: #4D5936;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-bestseller-gold {
        background: linear-gradient(135deg, #FFD363 0%, #D9822B 100%);
        color: #1A0F0A;
        font-size: 11px;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(217, 130, 43, 0.35);
    }

    .clamp-two-lines {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .btn-buy-pill {
        position: relative;
        z-index: 3;
        background-color: var(--td-espresso);
        color: var(--td-cream);
        font-size: 12px;
        font-weight: 700;
        padding: 8px 16px;
        border-radius: 50px;
        text-decoration: none;
        transition: background-color 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-buy-pill:hover {
        background-color: var(--td-caramel);
        color: var(--td-espresso);
        transform: scale(1.07);
    }

    .btn-detail-pill {
        position: relative;
        z-index: 3;
        border: 1px solid var(--td-caramel);
        color: var(--td-espresso);
        background: transparent;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 50px;
        cursor: pointer;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-detail-pill:hover {
        background-color: var(--td-espresso);
        border-color: var(--td-espresso);
        color: var(--td-amber);
        transform: scale(1.03);
    }

    /* =========================================
5. RATING PELANGGAN BERGERAK (DUAL-ROW SLIDING MARQUEE)
       ========================================= */
    .rating-dark-section {
        position: relative;
        background: radial-gradient(circle at 50% 20%, #331E14 0%, var(--td-espresso) 80%);
        color: var(--td-cream);
        padding: 88px 0;
        border-top: 1px solid rgba(242, 176, 107, 0.14);
        overflow: hidden;
    }

    .rating-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: rgba(44, 27, 18, 0.85);
        border: 1px solid rgba(242, 176, 107, 0.45);
        border-radius: 50px;
        padding: 10px 22px;
    }

    .rating-marquee-viewport {
        position: relative;
        width: 100%;
        overflow: hidden;
        padding: 8px 0;
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 7%, #000 93%, transparent 100%);
        mask-image: linear-gradient(90deg, transparent 0%, #000 7%, #000 93%, transparent 100%);
    }

    .rating-marquee-track {
        display: flex;
        width: max-content;
        gap: 20px;
    }

    .rating-track-left {
        animation: ratingMarqueeLeft 36s linear infinite;
    }

    .rating-track-right {
        animation: ratingMarqueeRight 42s linear infinite;
    }

    .rating-marquee-viewport:hover .rating-marquee-track {
        animation-play-state: paused;
    }

    .rating-slide-card {
        width: 340px;
        flex-shrink: 0;
        background: rgba(44, 27, 18, 0.65);
        border: 1px solid rgba(242, 176, 107, 0.28);
        backdrop-filter: blur(12px);
        border-radius: 22px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
                    border-color 0.3s ease,
                    box-shadow 0.3s ease;
    }

    .rating-slide-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: var(--td-amber);
        box-shadow: 0 18px 34px rgba(0, 0, 0, 0.48);
    }

    .reviewer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--td-amber), var(--td-caramel));
        color: var(--td-espresso);
        font-weight: 800;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* =========================================
6. PROFIL PERUSAHAAN & RACIKAN KAMI (POIN ATAS -> FOTO -> PENJELASAN)
       ========================================= */
    .company-profile-section {
        background-color: #F3E9DC;
        color: var(--td-espresso);
        padding: 92px 0;
    }

    .profile-highlight-box {
        background: #FFFFFF;
        border: 1.5px solid #DFCEB8;
        border-radius: 24px;
        padding: 32px;
        box-shadow: 0 18px 36px rgba(26, 15, 10, 0.06);
    }

    .craft-dark-band {
        background: radial-gradient(circle at 50% 50%, #331F15 0%, var(--td-espresso) 75%);
        color: var(--td-cream);
        padding: 88px 0;
    }

    .craft-vertical-stack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 28px;
        max-width: 640px;
        margin: 0 auto;
    }

    .craft-points-block {
        width: 100%;
        text-align: center;
    }

    .craft-tabs-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-top: 14px;
    }

    .spec-tab-item {
        background: rgba(44, 27, 18, 0.65);
        border: 1px solid rgba(248, 243, 234, 0.16);
        padding: 10px 18px;
        border-radius: 50px;
        text-align: center;
        font-size: clamp(0.95rem, 1.5vw, 1.12rem);
        font-weight: 700;
        color: rgba(248, 243, 234, 0.55);
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .spec-tab-item:hover,
    .spec-tab-item.active {
        background: rgba(242, 176, 107, 0.18);
        border-color: var(--td-amber);
        color: var(--td-amber);
        transform: translateY(-2px);
    }

    .craft-dynamic-stage {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .craft-dynamic-img {
        width: min(310px, 75vw);
        height: 270px;
        object-fit: contain;
        filter: drop-shadow(0 28px 34px rgba(0, 0, 0, 0.65));
        transition: opacity 0.32s ease, transform 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .craft-dynamic-img.is-switching {
        opacity: 0;
        transform: scale(0.84) translateY(14px) rotate(-6deg);
    }

    .craft-menu-caption {
        margin-top: 12px;
        background: rgba(44, 27, 18, 0.85);
        border: 1px solid rgba(242, 176, 107, 0.45);
        color: var(--td-amber);
        font-size: 12px;
        font-weight: 700;
        padding: 5px 16px;
        border-radius: 50px;
        transition: opacity 0.3s ease;
    }

    .glowing-glass-panel {
        width: 100%;
        text-align: center;
        background: rgba(44, 27, 18, 0.62);
        border: 1.5px solid rgba(242, 176, 107, 0.55);
        box-shadow: 0 0 38px rgba(200, 125, 75, 0.25);
        backdrop-filter: blur(14px);
        border-radius: 24px;
        padding: 28px 30px;
        transition: transform 0.3s ease, opacity 0.25s ease;
    }

    /* =========================================
7. FOOTER DARK LUXURY + GIANT WORDMARK
       ========================================= */
    .luxury-footer {
        position: relative;
        background-color: #140B07;
        color: var(--td-cream);
        padding: 76px 0 0;
        overflow: hidden;
    }

    .footer-amber-glow {
        position: absolute;
        bottom: -45px;
        left: 50%;
        transform: translateX(-50%);
        width: 120%;
        height: 180px;
        background: radial-gradient(ellipse at center, rgba(242, 176, 107, 0.45) 0%, rgba(20, 11, 7, 0) 72%);
        pointer-events: none;
    }

    .footer-giant-word {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.8rem, 11.2vw, 10.2rem);
        font-weight: 700;
        line-height: 0.88;
        text-align: center;
        background: linear-gradient(180deg, rgba(248, 243, 234, 0.9) 0%, rgba(200, 125, 75, 0.32) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-top: 42px;
        user-select: none;
    }

    .slam-reveal {
        opacity: 0;
        transform: translateY(36px) scale(0.96);
        transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .slam-reveal.revealed {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    /* =========================================
8. POPUP DETAIL MENU
       ========================================= */
    .detail-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(10, 5, 3, 0.62);
        backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .detail-overlay.open {
        opacity: 1;
        visibility: visible;
    }

    .detail-card {
        position: relative;
        width: 100%;
        max-width: 400px;
        background: linear-gradient(160deg, #2C1B12 0%, #1A0F0A 100%);
        border: 1.5px solid rgba(242, 176, 107, 0.45);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 26px 54px rgba(0, 0, 0, 0.55);
        transform: translateY(20px) scale(0.96);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .detail-overlay.open .detail-card {
        transform: translateY(0) scale(1);
    }

    .detail-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid rgba(242, 176, 107, 0.18);
    }

    .detail-close {
        background: transparent;
        border: none;
        color: var(--td-cream);
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .detail-close:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    .detail-img-stage {
        background: radial-gradient(circle at center, #3A2114 0%, #1A0F0A 80%);
        padding: 18px;
        text-align: center;
        border-bottom: 1px solid rgba(242, 176, 107, 0.18);
    }

    .detail-img-stage img {
        width: 100%;
        height: 220px;
        object-fit: contain;
        filter: drop-shadow(0 18px 24px rgba(0, 0, 0, 0.6));
    }

    .detail-card-body {
        padding: 18px 20px 20px;
    }

    @media (max-width: 991px) {
        .flavor-chip {
            display: none;
        }
        .stacked-menu-arena {
            min-height: 345px;
            padding: 28px 0 24px;
            overflow: visible;
        }
        .stacked-toast-deck {
            justify-content: flex-start;
            overflow-x: auto;
            overflow-y: visible;
            padding: 28px calc(50vw - 95px) 32px;
            gap: 0;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .stacked-toast-deck::-webkit-scrollbar {
            display: none;
        }
        .stacked-toast-item {
            flex-shrink: 0;
            width: 115px;
            height: 155px;
            margin-left: -24px;
            scroll-snap-align: center;
        }
        .stacked-toast-item:first-child {
            margin-left: 0;
        }
        .stacked-toast-item:not(.is-highlighted) .hero-bestseller-crown {
            display: none;
        }
        .stacked-toast-item.is-highlighted {
            width: 190px;
            height: 235px;
            transform: scale(1.14) translateY(4px);
            margin-left: -8px;
            margin-right: 16px;
        }
        .stacked-toast-item.is-highlighted .hero-bestseller-crown {
            top: 16px;
        }
        .rating-slide-card {
            width: 290px;
        }
    }
</style>

@php
    $profileData = $profile ?? null;
    $alamatUsaha = optional($profileData)->alamat ?? 'Kediri';
    $alamatLengkapUsaha = optional($profileData)->alamat ?? 'Kota Kediri, Jawa Timur';
    $jamOperasional = optional($profileData)->jam_operasional ?? '10.00 - 22.00 WIB';
    $namaUsaha = optional($profileData)->nama_usaha ?? 'toast.district';
    $deskripsiUsaha = optional($profileData)->deskripsi_usaha ?? 'Spesialis roti toast kekinian dengan pilihan varian manis dan asin yang dibuat fresh setiap hari di Kota Kediri.';

    $checkIsBestSeller = function ($namaMenu) {
        $n = strtolower($namaMenu ?? '');
        return str_contains($n, 'choco crunchy')
            || str_contains($n, 'tiramisu')
            || (str_contains($n, 'smoke beef') && str_contains($n, 'cheese'));
    };

    $allHeroMenus = $menus->values();
    $centerSlotIdx = $allHeroMenus->count() > 2 ? (int) floor($allHeroMenus->count() / 2) : 0;

    $chocoIdx = $allHeroMenus->search(function ($item) {
        return str_contains(strtolower($item->nama_menu ?? ''), 'choco crunchy');
    });

    if ($chocoIdx !== false && $chocoIdx !== $centerSlotIdx) {
        $itemsArr = $allHeroMenus->all();
        $temp = $itemsArr[$centerSlotIdx];
        $itemsArr[$centerSlotIdx] = $itemsArr[$chocoIdx];
        $itemsArr[$chocoIdx] = $temp;
        $allHeroMenus = collect($itemsArr);
    }

    $mActive = $allHeroMenus->get($centerSlotIdx) ?? $allHeroMenus->first();

    $bestSellerMenus = collect([
        $menus->first(fn($m) => str_contains(strtolower($m->nama_menu ?? ''), 'choco crunchy')),
        $menus->first(fn($m) => str_contains(strtolower($m->nama_menu ?? ''), 'tiramisu')),
        $menus->first(fn($m) => str_contains(strtolower($m->nama_menu ?? ''), 'smoke beef') && str_contains(strtolower($m->nama_menu ?? ''), 'cheese')),
    ])->filter()->values();

    $mSecond = $allHeroMenus->first(fn($m) => !$checkIsBestSeller($m->nama_menu)) ?? $mActive;

    $getMenuImg = function ($item) {
        if (!$item || !$item->gambar) return '';
        return str_starts_with($item->gambar, 'menus/')
            ? asset('storage/' . $item->gambar)
            : asset($item->gambar);
    };

    $getBestSellerGif = function ($namaMenu) {
        $n = strtolower($namaMenu ?? '');
        $file = null;

        if (str_contains($n, 'choco crunchy') && file_exists(public_path('images/choco-crunchy.gif'))) {
            $file = 'images/choco-crunchy.gif';
        } elseif (str_contains($n, 'tiramisu') && file_exists(public_path('images/tiramisu.gif'))) {
            $file = 'images/tiramisu.gif';
        } elseif (str_contains($n, 'smoke beef') && file_exists(public_path('images/smoke-beef.gif'))) {
            $file = 'images/smoke-beef.gif';
        }

        return $file ? asset($file) . '?v=' . filemtime(public_path($file)) : null;
    };

    $craftCarouselItems = $menus->map(function ($m) use ($getMenuImg) {
        return [
            'name' => $m->nama_menu,
            'img' => $getMenuImg($m),
        ];
    })->filter(fn($item) => !empty($item['img']))->values();

    $imgActive = $getMenuImg($mActive);
    $imgSecond = $craftCarouselItems->first()['img'] ?? $getMenuImg($mSecond);
    $firstCraftName = $craftCarouselItems->first()['name'] ?? ($mSecond->nama_menu ?? 'Signature Toast');

    $orderHref = auth()->check() ? url('/menu') : url('/login');

    $reviewsRow1 = [
        ['initials' => 'A*', 'name' => 'Al**a K***ma', 'tag' => 'Choco Crunchy Toast', 'text' => 'Rotinya tebal tapi luarnya garing banget! Cokelat crunchy-nya lumer melimpah sampai gigitan terakhir, pas buat nemenin nugas.'],
        ['initials' => 'R*', 'name' => 'Ri**y Pr***ma', 'tag' => 'Egg & Patty Toast', 'text' => 'Varian asinnya juara sih! Porsinya ngenyangin banget, bumbu sausnya pas, dan selalu disajikan hangat fresh dari panggangan.'],
        ['initials' => 'S*', 'name' => 'Sa****la Az***ra', 'tag' => 'Tiramisu Toast', 'text' => 'Krim tiramisunya wangi dan nggak bikin enek. Sudah repeat order berkali-kali sama teman satu kos karena harganya ramah kantong.'],
        ['initials' => 'D*', 'name' => 'Di**s Sap***a', 'tag' => 'Smoke Beef & Cheese', 'text' => 'Keju melelehnya berasa banget berpadu sama smoke beef. Sekali gigit langsung nagih, pengiriman juga cepat dan masih hangat.'],
        ['initials' => 'N*', 'name' => 'Na**a Rah***ti', 'tag' => 'Matcha Crunchy', 'text' => 'Pecinta matcha wajib coba ini! Manisnya seimbang, ada sensasi crunchy di tiap gigitan, rotinya empuk di dalam.'],
    ];

    $reviewsRow2 = [
        ['initials' => 'F*', 'name' => 'Fa**r Nu***ho', 'tag' => 'Double Patty Toast', 'text' => 'Buat ganjal lapar habis kuliah sore ini paling pas. Patty-nya juicy dan tebal, dikemas rapi dalam box jadi gampang dimakan.'],
        ['initials' => 'M*', 'name' => 'Me**a Put**i', 'tag' => 'Order Acara Kampus', 'text' => 'Pernah pesan 40 box buat konsumsi seminar kampus, datang tepat waktu, masih hangat, dan semua peserta suka sama rasanya!'],
        ['initials' => 'B*', 'name' => 'Ba**s Wij***a', 'tag' => 'Choco Crunchy Toast', 'text' => 'Perpaduan manis cokelat sama tekstur crunchy-nya pas banget di lidah. Nggak pelit topping sama sekali, mantap toast.district!'],
        ['initials' => 'K*', 'name' => 'Kh**sa Am***ia', 'tag' => 'Tiramisu & Smoke Beef', 'text' => 'Selalu beli dua varian best seller sekaligus biar bisa sharing bareng teman nongkrong. Kualitas rotinya konsisten lembut dan crispy.'],
        ['initials' => 'H*', 'name' => 'He**ra Set***an', 'tag' => 'Pelanggan Setia', 'text' => 'Langganan tiap malam minggu! Pelayanannya ramah, order online gampang, dan toast-nya selalu fresh made by order.'],
    ];
@endphp

<!-- =========================================================
1. EXPLOSIVE HERO (3 MENU BEST SELLER BERTANDA MAHKOTA)
     ========================================================= -->
<section class="explosive-hero" id="explosiveHero">
    <div class="hero-perspective-grid"></div>
    <div class="hero-cursor-spotlight" id="heroSpotlight"></div>

    <div class="container position-relative" style="z-index: 3;">
        <div class="text-center mb-1">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(242, 176, 107, 0.14); color: var(--td-amber); border: 1px solid rgba(242, 176, 107, 0.35);">
                <i class="bi bi-geo-alt-fill me-1"></i> {{ $alamatUsaha }} &bull; {{ $jamOperasional }}
            </span>
        </div>

        <h1 class="hero-mega-brand" id="heroParallaxTitle">toast.district</h1>

        <div class="stacked-menu-arena" id="stackedMenuArena">
            <div class="burst-flash-orb" id="heroFlashOrb"></div>
            <div class="shockwave-ring-1" id="heroShockwave1"></div>
            <div class="shockwave-ring-2" id="heroShockwave2"></div>

            <div class="flavor-chip chip-1">
                <i class="bi bi-trophy-fill" style="color: var(--td-amber);"></i>
                <span id="chipCategoryText">
                    @php
                        $activeIsBest = $checkIsBestSeller($mActive->nama_menu ?? '');
                        $activeIsSweet = in_array(strtolower($mActive->kategori ?? ''), ['sweet', 'manis']);
                    @endphp
                    {{ $activeIsBest ? 'Best Seller • ' . ($activeIsSweet ? 'Sweet' : 'Salted') : ($activeIsSweet ? 'Sweet Series' : 'Salted Series') }}
                </span>
            </div>
            <div class="flavor-chip chip-2">
                <i class="bi bi-hand-index-thumb-fill" style="color: var(--td-amber);"></i> Klik Menu Samping
            </div>

            <div class="stacked-toast-deck" id="stackedToastDeck">
                @forelse ($allHeroMenus as $idx => $menuItem)
                    @php
                        $itemImg = $getMenuImg($menuItem);
                        $isItemSweet = in_array(strtolower($menuItem->kategori ?? ''), ['sweet', 'manis']);
                        $isItemBest = $checkIsBestSeller($menuItem->nama_menu);
                    @endphp
                    @if ($itemImg)
                        <div class="stacked-toast-item {{ $idx === $centerSlotIdx ? 'is-highlighted' : '' }}"
                             data-name="{{ $menuItem->nama_menu }}"
                             data-price="{{ !empty($menuItem->harga) ? 'Rp ' . number_format($menuItem->harga, 0, ',', '.') : 'Signature' }}"
                             data-img="{{ $itemImg }}"
                             data-category="{{ $isItemBest ? 'Best Seller • ' . ($isItemSweet ? 'Sweet' : 'Salted') : ($isItemSweet ? 'Sweet Series' : 'Salted Series') }}"
                             data-desc="{{ $menuItem->deskripsi ?? 'Dipanggang hangat dengan isian melimpah' }}">
                            @if ($isItemBest)
                                <span class="hero-bestseller-crown"><i class="bi bi-award-fill me-1"></i>Best Seller</span>
                            @endif
                            <img src="{{ $itemImg }}" alt="{{ $menuItem->nama_menu }}">
                            <span class="stacked-item-badge">{{ $menuItem->nama_menu }}</span>
                        </div>
                    @endif
                @empty
                    <div class="py-5">
                        <i class="bi bi-cup-hot" style="font-size: 110px; color: var(--td-amber);"></i>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="hero-bottom-bar">
            <div class="hero-rating-centered">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;background:#C87D4B;color:#1A0F0A;border:2px solid #1A0F0A;font-size:12px;">TD</span>
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;background:#F2B06B;color:#1A0F0A;border:2px solid #1A0F0A;margin-left:-12px;font-size:12px;">4.9</span>
                    <div style="color: var(--td-amber); font-size: 13px;">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <small id="heroActiveDesc" style="color: var(--td-soft-cream); font-size: 12.5px; line-height: 1.55;">
                    {{ $mActive->deskripsi ?? 'Dipanggang hangat begitu order masuk' }}
                </small>
            </div>

            <div>
                <a href="{{ $orderHref }}" class="btn-explosive-cta">
                    <i class="bi bi-bag-heart-fill"></i> Pesan Sekarang
                </a>
            </div>

            <div>
                <a href="{{ $orderHref }}" class="glass-price-card">
                    @if ($imgActive)
                        <img src="{{ $imgActive }}" alt="Preview" id="calloutMiniImg" style="width: 58px; height: 58px; object-fit: contain;">
                    @endif
                    <div>
                        <div id="calloutPriceText" style="font-size: 1.4rem; color: var(--td-amber); font-weight: 800; line-height: 1.1;">
                            {{ !empty($mActive->harga) ? 'Rp ' . number_format($mActive->harga, 0, ',', '.') : 'Signature' }}
                        </div>
                        <div style="font-size: 12px; color: var(--td-soft-cream);">
                            <strong class="text-white" id="calloutNameText">{{ $mActive->nama_menu ?? 'Choco Crunchy Toast' }}</strong> &rarr;
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- KINETIC MARQUEE STRIP -->
<div class="kinetic-strip">
    <div class="kinetic-strip-track">
        <span>TOP BEST SELLER: CHOCO CRUNCHY &bull; TIRAMISU &bull; SMOKE BEEF &amp; CHEESE &bull; FRESHLY BAKED IN KEDIRI &bull; </span>
        <span>TOP BEST SELLER: CHOCO CRUNCHY &bull; TIRAMISU &bull; SMOKE BEEF &amp; CHEESE &bull; FRESHLY BAKED IN KEDIRI &bull; </span>
    </div>
</div>

<!-- =========================================================
2. TOP 3 BEST SELLER SPOTLIGHT (GIF CHOCO & TIRAMISU) + SEMUA MENU
     ========================================================= -->
<section id="menu-pilihan" class="menu-showcase-wrap">
    <div class="container">
        @if ($bestSellerMenus->isNotEmpty())
            <div class="bestseller-spotlight-banner slam-reveal">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                    <div>
                        <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(242, 176, 107, 0.18); border: 1px solid rgba(242, 176, 107, 0.5); color: var(--td-amber); font-size: 11px; font-weight: 800; letter-spacing: 1px;">
                            <i class="bi bi-trophy-fill me-1"></i> TOP 3 BEST SELLER TOAST.DISTRICT
                        </span>
                        <h2 class="serif-section-title text-white mb-0" style="font-size: clamp(1.7rem, 3vw, 2.3rem);">
                            Favorit Paling Banyak Dipesan
                        </h2>
                    </div>
                    <p class="mb-0 small" style="color: var(--td-soft-cream); max-width: 340px;">
                        Tiga varian andalan yang paling sering repeat order dari pelanggan manis maupun gurih.
                    </p>
                </div>

                <div class="row g-3">
                    @foreach ($bestSellerMenus as $rankIdx => $bsMenu)
                        @php
                            $bsImg = $getBestSellerGif($bsMenu->nama_menu) ?? $getMenuImg($bsMenu);
                            $bsIsSweet = in_array(strtolower($bsMenu->kategori ?? ''), ['sweet', 'manis']);
                        @endphp
                        <div class="col-md-4">
                            <div class="bestseller-mini-box">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge rounded-pill badge-bestseller-gold">
                                            <i class="bi bi-award-fill me-1"></i>Best Seller #{{ $rankIdx + 1 }}
                                        </span>
                                        <span class="small fw-bold" style="color: var(--td-amber);">
                                            {{ $bsIsSweet ? 'Sweet' : 'Salted' }}
                                        </span>
                                    </div>

                                    <div class="text-center my-2">
                                        @if ($bsImg)
                                            <img src="{{ $bsImg }}" alt="{{ $bsMenu->nama_menu }}" class="bestseller-spotlight-img">
                                        @else
                                            <i class="bi bi-award-fill py-4" style="font-size: 72px; color: var(--td-amber);"></i>
                                        @endif
                                    </div>

                                    <h3 class="h5 fw-bold text-white mb-1">{{ $bsMenu->nama_menu }}</h3>
                                    <p class="small mb-3 clamp-two-lines" style="color: var(--td-soft-cream);">
                                        {{ $bsMenu->deskripsi ?? 'Varian favorit pelanggan dengan isian melimpah yang dipanggang hangat.' }}
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color: rgba(248, 243, 234, 0.14) !important;">
                                    <span class="h5 fw-bold mb-0" style="color: var(--td-amber);">
                                        {{ !empty($bsMenu->harga) ? 'Rp ' . number_format($bsMenu->harga, 0, ',', '.') : 'Signature' }}
                                    </span>
                                    <a href="{{ $orderHref }}" class="btn-explosive-cta py-2 px-3" style="font-size: 12px;">
                                        <i class="bi bi-bag-heart-fill"></i> Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Header & Filter List Menu -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3 slam-reveal">
            <div>
                <p class="kicker-brown">Daftar Menu Lengkap</p>
                <h2 class="serif-section-title mb-1">Semua Varian toast.district</h2>
                <p class="text-muted mb-0" style="font-size: 14.5px;">Pilih varian favoritmu dan klik detail atau pesan langsung.</p>
            </div>

            <div class="d-flex flex-wrap gap-2" id="menuCategoryFilters">
                <button type="button" class="menu-filter-pill active" data-filter="all">Semua</button>
                <button type="button" class="menu-filter-pill" data-filter="bestseller"><i class="bi bi-award-fill me-1"></i>Best Seller</button>
                <button type="button" class="menu-filter-pill" data-filter="sweet">Sweet Toast</button>
                <button type="button" class="menu-filter-pill" data-filter="salted">Salted Toast</button>
            </div>
        </div>

        <div class="row g-4" id="allMenusGrid">
            @forelse ($menus as $idx => $menu)
                @php
                    $menuImg = $getMenuImg($menu);
                    $isSweet = in_array(strtolower($menu->kategori ?? ''), ['sweet', 'manis']);
                    $catSlug = $isSweet ? 'sweet' : 'salted';
                    $isBestSeller = $checkIsBestSeller($menu->nama_menu);
                @endphp
                <div class="col-12 col-sm-6 col-lg-3 slam-reveal menu-grid-item"
                     data-category="{{ $catSlug }}"
                     data-bestseller="{{ $isBestSeller ? '1' : '0' }}"
                     data-delay="{{ ($idx % 4) * 75 }}">
                    <div class="tilt-menu-card js-tilt-card {{ $isBestSeller ? 'is-best-seller-card' : '' }}">
                        <div class="card-gloss-sheen"></div>

                        <div>
                            <div class="menu-img-stage">
                                <span class="badge rounded-pill {{ $isSweet ? 'badge-sweet-pill' : 'badge-salty-pill' }} position-absolute top-0 start-0 m-2">
                                    {{ $isSweet ? 'Sweet Toast' : 'Salted Toast' }}
                                </span>

                                @if ($isBestSeller)
                                    <span class="badge rounded-pill badge-bestseller-gold position-absolute top-0 end-0 m-2">
                                        <i class="bi bi-award-fill me-1"></i>Best Seller
                                    </span>
                                @endif

                                <a href="#" class="js-detail-image-link">
                                    @if ($menuImg)
                                        <img src="{{ $menuImg }}" alt="{{ $menu->nama_menu }}">
                                    @else
                                        <div class="py-5">
                                            <i class="bi bi-cup-hot fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                </a>
                            </div>

                            <h3 class="h6 fw-bold mb-2" style="color: var(--td-espresso);">{{ $menu->nama_menu }}</h3>
                        </div>

                        <div class="pt-3 border-top d-flex flex-column gap-2" style="border-color: #EFE5D8 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold" style="color: var(--td-caramel);">
                                    {{ !empty($menu->harga) ? 'Rp ' . number_format($menu->harga, 0, ',', '.') : 'Best Seller' }}
                                </span>
                                <a href="{{ $orderHref }}" class="btn-buy-pill">
                                    + Pesan
                                </a>
                            </div>
                            <button type="button"
                                    class="btn-detail-pill w-100 js-open-detail"
                                    data-name="{{ $menu->nama_menu }}"
                                    data-desc="{{ $menu->deskripsi ?? 'Dipanggang hangat dengan isian melimpah' }}"
                                    data-price="{{ !empty($menu->harga) ? 'Rp' . number_format($menu->harga, 0, ',', '.') : 'Signature' }}"
                                    data-img="{{ $menuImg }}"
                                    data-category="{{ $isSweet ? 'Sweet Toast' : 'Salted Toast' }}"
                                    data-sweet="{{ $isSweet ? '1' : '0' }}"
                                    data-bestseller="{{ $isBestSeller ? '1' : '0' }}">
                                <i class="bi bi-eye me-1"></i> Detail
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Belum ada data menu.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- =========================================================
3. RATING & ULASAN PELANGGAN (DUAL-ROW SLIDING MARQUEE)
     ========================================================= -->
<section id="rating-pelanggan" class="rating-dark-section">
    <div class="container mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 slam-reveal">
            <div>
                <p class="kicker-brown" style="color: var(--td-amber);">Kata Mereka</p>
                <h2 class="serif-section-title text-white mb-0">500+ Ulasan Pelanggan Puas</h2>
            </div>

            <div class="rating-summary-pill">
                <div style="color: var(--td-amber); font-size: 15px;">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <strong class="text-white">4.9 / 5.0</strong>
                    <small class="d-block" style="color: var(--td-soft-cream); font-size: 11px;">Dari 540+ pembeli terverifikasi</small>
                </div>
            </div>
        </div>
    </div>

    <div class="rating-marquee-viewport mb-3">
        <div class="rating-marquee-track rating-track-left">
            @foreach (array_merge($reviewsRow1, $reviewsRow1) as $rev)
                <div class="rating-slide-card">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div style="color: var(--td-amber); font-size: 12.5px;">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <span class="badge rounded-pill" style="background: rgba(242,176,107,0.16); color: var(--td-amber); font-size: 10px;">
                                <i class="bi bi-patch-check-fill me-1"></i>Verified
                            </span>
                        </div>
                        <p class="mb-4" style="color: var(--td-cream); font-size: 13.5px; line-height: 1.7;">
                            &ldquo;{{ $rev['text'] }}&rdquo;
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color: rgba(248,243,234,0.12) !important;">
                        <div class="reviewer-avatar">{{ $rev['initials'] }}</div>
                        <div>
                            <div class="fw-bold small text-white">{{ $rev['name'] }}</div>
                            <small style="color: var(--td-soft-cream); font-size: 11px;">{{ $rev['tag'] }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rating-marquee-viewport">
        <div class="rating-marquee-track rating-track-right">
            @foreach (array_merge($reviewsRow2, $reviewsRow2) as $rev)
                <div class="rating-slide-card">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div style="color: var(--td-amber); font-size: 12.5px;">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <span class="badge rounded-pill" style="background: rgba(242,176,107,0.16); color: var(--td-amber); font-size: 10px;">
                                <i class="bi bi-patch-check-fill me-1"></i>Verified
                            </span>
                        </div>
                        <p class="mb-4" style="color: var(--td-cream); font-size: 13.5px; line-height: 1.7;">
                            &ldquo;{{ $rev['text'] }}&rdquo;
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color: rgba(248,243,234,0.12) !important;">
                        <div class="reviewer-avatar">{{ $rev['initials'] }}</div>
                        <div>
                            <div class="fw-bold small text-white">{{ $rev['name'] }}</div>
                            <small style="color: var(--td-soft-cream); font-size: 11px;">{{ $rev['tag'] }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- =========================================================
4. PROFIL PERUSAHAAN / CERITA KAMI
     ========================================================= -->
<section id="profil-perusahaan" class="company-profile-section">
    <div class="container">
        <div class="row align-items-center g-5 slam-reveal">
            <div class="col-lg-5">
                <p class="kicker-brown">Profil Usaha &amp; Cerita Kami</p>
                <h2 class="serif-section-title mb-3">
                    Sederhana di Tampilan, Serius di Rasa.
                </h2>
                <p class="text-muted mb-0" style="font-size: 14.5px; line-height: 1.8;">
                    {{ $deskripsiUsaha }}
                </p>
            </div>

            <div class="col-lg-7">
                <div class="profile-highlight-box">
                    <p class="mb-3" style="font-size: 15px; line-height: 1.85; color: var(--td-espresso);">
                        <strong>{{ $namaUsaha }}</strong> lahir dari ide sederhana: menyajikan roti panggang tebal dengan tekstur renyah keemasan di luar, lembut di dalam, dan isian yang terasa di setiap gigitan.
                    </p>
                    <p class="mb-4" style="font-size: 15px; line-height: 1.85; color: #5B463A;">
                        Berbasis di <strong>{{ $alamatLengkapUsaha }}</strong>, kami meracik dua karakter menu sekaligus—varian <em>Sweet Toast</em> seperti Choco Crunchy dan Tiramisu untuk pecinta manis, serta varian <em>Salted Toast</em> berisi telur orak-arik, smoke beef, dan patty sapi panggang untuk pengganjal lapar kapan saja.
                    </p>

                    <div class="row g-3 pt-3 border-top" style="border-color: #EFE4D4 !important;">
                        <div class="col-sm-4">
                            <small class="text-uppercase text-muted d-block" style="font-size: 10.5px; letter-spacing: 1.5px;">Lokasi Outlet</small>
                            <span class="fw-bold small">{{ $alamatUsaha }}</span>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-uppercase text-muted d-block" style="font-size: 10.5px; letter-spacing: 1.5px;">Jam Operasional</small>
                            <span class="fw-bold small">{{ $jamOperasional }}</span>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-uppercase text-muted d-block" style="font-size: 10.5px; letter-spacing: 1.5px;">Layanan</small>
                            <span class="fw-bold small">Dine-in, Online &amp; Event</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
5. KEUNGGULAN DAPUR KAMI (POIN DI ATAS -> FOTO -> PENJELASAN)
     ========================================================= -->
<section id="racikan-kami" class="craft-dark-band">
    <div class="container">
        <div class="craft-vertical-stack slam-reveal">
            <!-- 1. Poin di Atas -->
            <div class="craft-points-block">
                <h2 class="serif-section-title text-white mb-2">
                    Racikan yang Bikin Nagih
                </h2>
                <small class="text-uppercase d-block" style="color: var(--td-soft-cream); letter-spacing: 2px; font-size: 11px;">
                    Pilih Keunggulan Kami
                </small>

                <div class="craft-tabs-row" id="craftTabGroup">
                    <button type="button"
                            class="spec-tab-item active"
                            data-title="Dipanggang Fresh"
                            data-metric="100% Made by Order"
                            data-desc="Roti dipanggang dengan mentega pilihan tepat saat pesanan masuk, menjaga kerenyahan keemasan di luar dan lembut hangat di dalam.">
                        dipanggang fresh
                    </button>
                    <button type="button"
                            class="spec-tab-item"
                            data-title="Isian Melimpah"
                            data-metric="Sweet &amp; Salted"
                            data-desc="Selai cokelat crunchy, krim tiramisu, telur orak-arik, smoke beef, hingga patty sapi panggang diracik royal di setiap gigitan.">
                        isian melimpah
                    </button>
                    <button type="button"
                            class="spec-tab-item"
                            data-title="Harga Bersahabat"
                            data-metric="Pas di Kantong"
                            data-desc="Porsi mengenyangkan dengan kualitas bahan pilihan untuk teman nugas, nongkrong, maupun camilan harian.">
                        harga bersahabat
                    </button>
                    <button type="button"
                            class="spec-tab-item"
                            data-title="Event &amp; Sponsorship"
                            data-metric="Pesanan Besar"
                            data-desc="Melayani pemesanan jumlah banyak untuk konsumsi kegiatan serta kerja sama sponsorship event kampus dan komunitas.">
                        event &amp; sponsorship
                    </button>
                </div>
            </div>

            <!-- 2. Foto Menu di Tengah -->
            <div class="text-center">
                @if ($imgSecond ?: $imgActive)
                    <div class="craft-dynamic-stage">
                        <img src="{{ $imgSecond ?: $imgActive }}"
                             alt="{{ $firstCraftName }}"
                             id="craftDynamicImg"
                             class="craft-dynamic-img"
                             data-menus='@json($craftCarouselItems)'>
                        <span class="craft-menu-caption" id="craftDynamicName">{{ $firstCraftName }}</span>
                    </div>
                @else
                    <i class="bi bi-fire" style="font-size: 110px; color: var(--td-amber);"></i>
                @endif
            </div>

            <!-- 3. Penjelasan di Bawah -->
            <div class="glowing-glass-panel" id="craftSpecPanel">
                <h3 class="h4 fw-bold mb-1" id="craftTitle" style="color: var(--td-cream);">Dipanggang Fresh</h3>
                <div class="h3 fw-bold mb-3" id="craftMetric" style="color: var(--td-amber);">100% Made by Order</div>
                <p class="mb-0 small" id="craftDesc" style="color: var(--td-soft-cream); line-height: 1.8;">
                    Roti dipanggang dengan mentega pilihan tepat saat pesanan masuk, menjaga kerenyahan keemasan di luar dan lembut hangat di dalam.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
6. POPUP DETAIL MENU
     ========================================================= -->
<div class="detail-overlay" id="menuDetailOverlay" aria-hidden="true">
    <div class="detail-card" role="dialog" aria-modal="true">
        <div class="detail-card-head">
            <div class="d-flex gap-2">
                <span class="badge rounded-pill" id="detailCategoryBadge"></span>
                <span class="badge rounded-pill badge-bestseller-gold d-none" id="detailBestBadge">
                    <i class="bi bi-award-fill me-1"></i>Best Seller
                </span>
            </div>
            <button type="button" class="detail-close" id="detailCloseBtn" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="detail-img-stage">
            <img src="" alt="" id="detailImg">
        </div>

        <div class="detail-card-body">
            <h3 class="h5 fw-bold text-white mb-1" id="detailName" style="font-family: Georgia, 'Times New Roman', serif;"></h3>
            <p class="small mb-3" id="detailDesc" style="color: var(--td-soft-cream); line-height: 1.6;"></p>

            <div class="pt-3 mb-3" style="border-top: 1px solid rgba(248, 243, 234, 0.14);">
                <small class="d-block" style="color: var(--td-soft-cream);">Harga</small>
                <span class="h5 fw-bold mb-0" id="detailPrice" style="color: var(--td-amber);"></span>
            </div>

            <a href="{{ $orderHref }}" class="btn-explosive-cta w-100 justify-content-center">
                <i class="bi bi-bag-heart-fill"></i> Pesan Sekarang
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroEl = document.getElementById('explosiveHero');
        const spotlightEl = document.getElementById('heroSpotlight');
        const parallaxTitle = document.getElementById('heroParallaxTitle');
        const stackedDeck = document.getElementById('stackedToastDeck');

        // 1. Hero Parallax + Cursor Spotlight
        if (heroEl) {
            heroEl.addEventListener('mousemove', (e) => {
                const rect = heroEl.getBoundingClientRect();
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;
                const normX = (mouseX / rect.width) - 0.5;
                const normY = (mouseY / rect.height) - 0.5;

                if (spotlightEl) {
                    spotlightEl.style.left = `${mouseX}px`;
                    spotlightEl.style.top = `${mouseY}px`;
                }
                if (parallaxTitle) {
                    parallaxTitle.style.transform = `translate3d(${-normX * 24}px, ${-normY * 14}px, 0)`;
                }
            });

            heroEl.addEventListener('mouseleave', () => {
                if (parallaxTitle) parallaxTitle.style.transform = 'translate3d(0,0,0)';
            });
        }

        // 2. Klik Menu Samping -> Tukar Posisi Langsung ke Slot Tengah & Membesar
        const flashOrb = document.getElementById('heroFlashOrb');
        const shockwave1 = document.getElementById('heroShockwave1');
        const shockwave2 = document.getElementById('heroShockwave2');
        const calloutImg = document.getElementById('calloutMiniImg');
        const calloutPrice = document.getElementById('calloutPriceText');
        const calloutName = document.getElementById('calloutNameText');
        const chipCategory = document.getElementById('chipCategoryText');
        const activeDesc = document.getElementById('heroActiveDesc');

        function swapDomElements(elA, elB) {
            if (!elA || !elB || elA === elB) return;
            const parent = elA.parentNode;
            const placeholder = document.createElement('div');
            parent.insertBefore(placeholder, elA);
            parent.insertBefore(elA, elB);
            parent.insertBefore(elB, placeholder);
            parent.removeChild(placeholder);
        }

        function centerHighlightedOnMobile() {
            if (!stackedDeck || window.innerWidth > 991) return;
            const activeItem = stackedDeck.querySelector('.stacked-toast-item.is-highlighted');
            if (!activeItem) return;
            const targetScroll = activeItem.offsetLeft - (stackedDeck.clientWidth / 2) + (activeItem.offsetWidth / 2);
            stackedDeck.scrollTo({ left: targetScroll, behavior: 'smooth' });
        }

        setTimeout(centerHighlightedOnMobile, 120);

        if (stackedDeck) {
            stackedDeck.addEventListener('click', (e) => {
                const clickedItem = e.target.closest('.stacked-toast-item');
                if (!clickedItem || clickedItem.classList.contains('is-highlighted')) return;

                const currentCenterItem = stackedDeck.querySelector('.stacked-toast-item.is-highlighted');

                if (currentCenterItem) {
                    currentCenterItem.classList.remove('is-highlighted', 'pop-center-anim');
                    swapDomElements(clickedItem, currentCenterItem);
                }

                clickedItem.classList.add('is-highlighted', 'pop-center-anim');

                const newImg = clickedItem.getAttribute('data-img');
                const newName = clickedItem.getAttribute('data-name');
                const newPrice = clickedItem.getAttribute('data-price');
                const newCategory = clickedItem.getAttribute('data-category');
                const newDesc = clickedItem.getAttribute('data-desc');

                [flashOrb, shockwave1, shockwave2].forEach(el => {
                    if (!el) return;
                    el.classList.remove('ignite', 'boom');
                    void el.offsetWidth;
                });
                if (flashOrb) flashOrb.classList.add('ignite');
                if (shockwave1) shockwave1.classList.add('boom');
                if (shockwave2) shockwave2.classList.add('boom');

                if (calloutImg && newImg) calloutImg.src = newImg;
                if (calloutName) calloutName.textContent = newName;
                if (calloutPrice) calloutPrice.textContent = newPrice;
                if (chipCategory) chipCategory.textContent = newCategory;
                if (activeDesc) activeDesc.textContent = newDesc;

                centerHighlightedOnMobile();
            });
        }

        // 3. Filter Kategori & Best Seller di Section Semua Menu
        const filterBtns = document.querySelectorAll('.menu-filter-pill');
        const menuItems = document.querySelectorAll('.menu-grid-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filterVal = btn.getAttribute('data-filter');

                menuItems.forEach(item => {
                    const cat = item.getAttribute('data-category');
                    const isBest = item.getAttribute('data-bestseller') === '1';

                    if (filterVal === 'all') {
                        item.style.display = '';
                    } else if (filterVal === 'bestseller') {
                        item.style.display = isBest ? '' : 'none';
                    } else {
                        item.style.display = (cat === filterVal) ? '' : 'none';
                    }
                });
            });
        });

        // 4. Interactive 3D Tilt + Glossy Glare pada Kartu Menu
        const tiltCards = document.querySelectorAll('.js-tilt-card');
        tiltCards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotY = ((x / rect.width) - 0.5) * 14;
                const rotX = -((y / rect.height) - 0.5) * 14;

                card.style.setProperty('--gx', `${x}px`);
                card.style.setProperty('--gy', `${y}px`);
                card.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-6px)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0)';
            });
        });

        // 5. Dynamic Auto-Rotating Menu Image & Interactive Feature Tabs (Racikan yang Bikin Nagih)
        const craftDynamicImg = document.getElementById('craftDynamicImg');
        const craftDynamicName = document.getElementById('craftDynamicName');
        let craftMenuList = [];
        let craftMenuIndex = 0;

        if (craftDynamicImg) {
            try {
                craftMenuList = JSON.parse(craftDynamicImg.getAttribute('data-menus') || '[]');
            } catch (err) {
                craftMenuList = [];
            }
        }

        function rotateCraftMenu(nextIdx) {
            if (!craftDynamicImg || craftMenuList.length < 2) return;
            craftMenuIndex = typeof nextIdx === 'number'
                ? nextIdx % craftMenuList.length
                : (craftMenuIndex + 1) % craftMenuList.length;

            const currentItem = craftMenuList[craftMenuIndex];
            craftDynamicImg.classList.add('is-switching');
            if (craftDynamicName) craftDynamicName.style.opacity = '0.35';

            setTimeout(() => {
                craftDynamicImg.src = currentItem.img;
                craftDynamicImg.alt = currentItem.name;
                if (craftDynamicName) {
                    craftDynamicName.textContent = currentItem.name;
                    craftDynamicName.style.opacity = '1';
                }
                craftDynamicImg.classList.remove('is-switching');
            }, 260);
        }

        if (craftMenuList.length > 1) {
            setInterval(() => {
                rotateCraftMenu();
            }, 2800);
        }

        const craftBtns = document.querySelectorAll('.spec-tab-item');
        const craftPanel = document.getElementById('craftSpecPanel');
        const craftTitle = document.getElementById('craftTitle');
        const craftMetric = document.getElementById('craftMetric');
        const craftDesc = document.getElementById('craftDesc');

        craftBtns.forEach(btn => {
            const switchCraft = () => {
                if (btn.classList.contains('active')) return;
                craftBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (craftMenuList.length > 1) {
                    rotateCraftMenu(craftMenuIndex + 1);
                }

                if (craftPanel) {
                    craftPanel.style.opacity = '0.35';
                    craftPanel.style.transform = 'scale(0.97)';
                    setTimeout(() => {
                        if (craftTitle) craftTitle.textContent = btn.getAttribute('data-title');
                        if (craftMetric) craftMetric.textContent = btn.getAttribute('data-metric');
                        if (craftDesc) craftDesc.textContent = btn.getAttribute('data-desc');
                        craftPanel.style.opacity = '1';
                        craftPanel.style.transform = 'scale(1)';
                    }, 150);
                }
            };
            btn.addEventListener('click', switchCraft);
            btn.addEventListener('mouseenter', switchCraft);
        });

        // 6. Popup Detail Menu
        const detailOverlay = document.getElementById('menuDetailOverlay');
        const detailCategoryBadge = document.getElementById('detailCategoryBadge');
        const detailBestBadge = document.getElementById('detailBestBadge');
        const detailImg = document.getElementById('detailImg');
        const detailName = document.getElementById('detailName');
        const detailDesc = document.getElementById('detailDesc');
        const detailPrice = document.getElementById('detailPrice');

        function openDetail(btn) {
            if (!detailOverlay) return;

            const isSweet = btn.dataset.sweet === '1';
            detailCategoryBadge.textContent = btn.dataset.category;
            detailCategoryBadge.className = 'badge rounded-pill ' + (isSweet ? 'badge-sweet-pill' : 'badge-salty-pill');
            detailBestBadge.classList.toggle('d-none', btn.dataset.bestseller !== '1');

            detailImg.src = btn.dataset.img || '';
            detailImg.alt = btn.dataset.name;
            detailName.textContent = btn.dataset.name;
            detailDesc.textContent = btn.dataset.desc;
            detailPrice.textContent = btn.dataset.price;

            detailOverlay.classList.add('open');
            detailOverlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeDetail() {
            if (!detailOverlay) return;
            detailOverlay.classList.remove('open');
            detailOverlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.js-open-detail').forEach(btn => {
            btn.addEventListener('click', () => openDetail(btn));
        });

        document.querySelectorAll('.js-detail-image-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const detailBtn = link.closest('.tilt-menu-card').querySelector('.js-open-detail');
                if (detailBtn) openDetail(detailBtn);
            });
        });

        if (detailOverlay) {
            detailOverlay.addEventListener('click', (e) => {
                if (e.target === detailOverlay) closeDetail();
            });
            document.getElementById('detailCloseBtn').addEventListener('click', closeDetail);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeDetail();
            });
        }

        // 7. Scroll Reveal Observer
        const revealEls = document.querySelectorAll('.slam-reveal');
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-delay');
                    if (delay) entry.target.style.transitionDelay = delay + 'ms';
                    entry.target.classList.add('revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach(el => observer.observe(el));
    });
</script>

@endsection