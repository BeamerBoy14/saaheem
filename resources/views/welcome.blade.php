<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAAHEEM</title>
    @include('partials.retro-theme')
    <style>
        :root {
            --magenta: #e4007c;
            --black: #0a0a0a;
            --grey-text: #6b6b6b;
            --white: #ffffff;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: var(--font-retro);
            font-size: 10px;
            line-height: 1.9;
            color: var(--black);
            background: var(--white);
        }
        body.page-home { background: #1a0a14; }
        a { color: inherit; }
        .wrap {
            width: min(1180px, calc(100% - 3rem));
            margin-inline: auto;
        }
        @media (max-width: 640px) {
            .wrap { width: calc(100% - 1.5rem); }
        }

        /* —— Hero —— */
        .hero {
            position: relative;
            scroll-margin-top: 1rem;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #1a0a14;
        }
        .hero__media {
            position: absolute;
            inset: 0;
        }
        .hero__media video,
        .hero__media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero__overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,.35) 0%, rgba(26,10,20,.5) 50%, rgba(0,0,0,.55) 100%);
            pointer-events: none;
        }
        .hero__content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 0 1rem;
        }
        .hero__top {
            position: absolute;
            z-index: 4;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: clamp(0.85rem, 2.5vw, 1.35rem) clamp(1rem, 4vw, 2.5rem);
        }
        .logo--hero {
            font-size: clamp(13px, 1.87vw, 15px);
            letter-spacing: 0.04em;
            text-decoration: none;
            flex-shrink: 0;
            background-image: var(--retro-fire);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.45));
        }
        .logo--hero:hover {
            filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.45)) brightness(1.12);
        }
        .hero__top-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }
        .hero-glass {
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: var(--white);
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.3) inset,
                0 8px 28px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .hero-glass:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.65);
        }
        .hero-text-link {
            position: relative;
            display: inline-block;
            padding: 0.45rem 0.7rem;
            font-size: clamp(0.95rem, 2.4vw, 1.15rem);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            background: none;
            border: none;
            box-shadow: none;
            background-image: var(--retro-chrome);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            filter: drop-shadow(0 1px 6px rgba(0, 0, 0, 0.5));
            transition: filter 0.25s ease, opacity 0.35s ease, visibility 0.35s ease;
        }
        .hero-text-link::after {
            content: "";
            position: absolute;
            left: 0.55rem;
            right: 0.55rem;
            bottom: 0.1rem;
            height: 2px;
            background: var(--magenta);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.28s ease;
            opacity: 0.85;
        }
        .hero-text-link:hover,
        .hero-text-link:focus-visible {
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.35)) brightness(1.15);
        }
        .hero-text-link:hover::after,
        .hero-text-link:focus-visible::after {
            transform: scaleX(1);
        }
        .hero-text-link:focus-visible {
            outline: none;
        }
        .btn-letsgo {
            margin-top: 0;
            cursor: pointer;
            font-family: var(--font-retro);
            font-size: clamp(2.1rem, 7.5vw, 5.25rem);
            letter-spacing: 0.14em;
            text-transform: uppercase;
            background: none;
            border: none;
            box-shadow: none;
            color: transparent;
            display: inline-flex;
            align-items: center;
            width: auto;
            perspective: 700px;
            animation: letsgo-neon 1.8s ease-in-out infinite;
            padding: 0.5rem 0;
            line-height: 1.15;
            word-break: break-word;
        }

        /* Let's go en volume : face avant + tranches empilées en profondeur + face arrière lisible,
           le tout tourne lentement sur 360° */
        .letsgo-3d {
            --depth: 0.8em;
            display: inline-grid;
            transform-style: preserve-3d;
            /* L'étirement (scaleX 1.25) ne compte pas dans la mise en page : marge pour les flèches */
            margin-inline: 1.4em;
            animation: letsgo-spin 10s linear infinite;
        }
        .letsgo-3d > span {
            grid-area: 1 / 1;
            white-space: nowrap;
        }
        .letsgo-3d__face {
            background-image: linear-gradient(
                175deg,
                #ffffff 0%,
                #ffd6ee 10%,
                #ffffff 22%,
                #ff80c0 38%,
                #e4007c 52%,
                #ff55aa 65%,
                #ffffff 78%,
                #ffd6ee 100%
            );
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            backface-visibility: hidden;
        }
        /* Deux moitiés : l'avant (face + tranches) ne se voit que de devant, l'arrière que de dos,
           pour garder l'épaisseur des deux côtés sans texte en miroir */
        .letsgo-3d__face--front { transform: translateZ(0.01em); }
        .letsgo-3d__face--back  { transform: translateZ(calc(var(--depth) * -1)) rotateY(180deg); }
        .letsgo-3d__layer {
            /* Tranches de plus en plus sombres vers le cœur */
            color: hsl(326, 100%, calc(52% - var(--z) * 2.5%));
            -webkit-text-fill-color: hsl(326, 100%, calc(52% - var(--z) * 2.5%));
            backface-visibility: hidden;
            transform: translateZ(calc(var(--z) * -0.035em));
        }
        .letsgo-3d__layer--back {
            transform: translateZ(calc(var(--depth) * -1 + var(--z) * 0.035em)) rotateY(180deg);
        }
        .letsgo-sr {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }
        @keyframes letsgo-spin {
            from { transform: rotateY(0deg) scaleX(1.25); }
            to   { transform: rotateY(360deg) scaleX(1.25); }
        }
        @media (prefers-reduced-motion: reduce) {
            .letsgo-3d { animation: none; transform: scaleX(1.25); }
        }
        @media (max-width: 520px) {
            .btn-letsgo { font-size: 6vw; letter-spacing: 0.1em; }
        }
        @keyframes letsgo-neon {
            0%, 100% {
                filter:
                    drop-shadow(0 0 4px rgba(228,0,124,1))
                    drop-shadow(0 0 14px rgba(228,0,124,0.9))
                    drop-shadow(0 0 35px rgba(228,0,124,0.65))
                    drop-shadow(0 0 70px rgba(228,0,124,0.35));
            }
            50% {
                filter:
                    drop-shadow(0 0 2px rgba(228,0,124,0.7))
                    drop-shadow(0 0 6px rgba(228,0,124,0.5))
                    drop-shadow(0 0 16px rgba(228,0,124,0.3))
                    drop-shadow(0 0 35px rgba(228,0,124,0.15));
            }
        }
        .btn-letsgo::before { content: '▶'; font-size: 0.75em; color: var(--magenta); -webkit-text-fill-color: var(--magenta); background-image: none; margin-right: 0.6em; }
        .btn-letsgo::after  { content: '◀'; font-size: 0.75em; color: var(--magenta); -webkit-text-fill-color: var(--magenta); background-image: none; margin-left: 0.6em; }

        /* ── Transition Let's go → menu ── */
        /* 1. Le bouton fonce vers l'écran */
        .btn-letsgo.is-leaving {
            animation: letsgo-out 0.45s cubic-bezier(.5, 0, .9, .5) forwards;
            pointer-events: none;
        }
        @keyframes letsgo-out {
            from { transform: scale(1); opacity: 1; filter: blur(0); }
            to   { transform: scale(2.6); opacity: 0; filter: blur(8px); }
        }
        /* 2. Flash « allumage de télé » : une ligne qui s'ouvre puis s'éteint */
        .hero-flash {
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 100%;
            z-index: 4;
            pointer-events: none;
            background:
                linear-gradient(180deg, transparent 0%, rgba(228, 0, 124, 0.55) 46%, #fff 50%, rgba(228, 0, 124, 0.55) 54%, transparent 100%);
            mix-blend-mode: screen;
            transform: translateY(-50%) scaleY(0.004);
            animation: hero-flash 0.6s cubic-bezier(.2, .8, .2, 1) forwards;
        }
        @keyframes hero-flash {
            0%   { transform: translateY(-50%) scaleY(0.004) scaleX(0.2); opacity: 1; }
            35%  { transform: translateY(-50%) scaleY(0.004) scaleX(1); opacity: 1; }
            65%  { transform: translateY(-50%) scaleY(1); opacity: 0.7; }
            100% { transform: translateY(-50%) scaleY(1); opacity: 0; }
        }
        /* 3. Les liens du menu arrivent un par un avec un petit glitch */
        .hero-nav.is-revealed .gms__list > li {
            animation: gms-in 0.45s cubic-bezier(.2, .8, .2, 1) both;
        }
        .hero-nav.is-revealed .gms__list > li:nth-child(1) { animation-delay: 0.05s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(2) { animation-delay: 0.12s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(3) { animation-delay: 0.19s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(4) { animation-delay: 0.26s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(5) { animation-delay: 0.33s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(6) { animation-delay: 0.40s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(7) { animation-delay: 0.47s; }
        .hero-nav.is-revealed .gms__list > li:nth-child(8) { animation-delay: 0.54s; }
        @keyframes gms-in {
            0%   { opacity: 0; transform: translateX(-28px) skewX(-14deg); filter: blur(3px); }
            55%  { opacity: 1; transform: translateX(5px) skewX(5deg); filter: blur(0); text-shadow: 3px 0 #00e5ff, -3px 0 var(--magenta); }
            75%  { transform: translateX(-2px) skewX(-2deg); }
            100% { opacity: 1; transform: none; filter: none; text-shadow: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn-letsgo.is-leaving, .hero-flash, .hero-nav.is-revealed .gms__list > li { animation: none; }
            .hero-flash { display: none; }
        }

        .btn-letsgo.is-dismissed {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            margin-top: 0;
            padding-top: 0;
            padding-bottom: 0;
            max-height: 0;
            overflow: hidden;
            animation: none;
        }
        .hero-nav {
            display: none;
            margin-top: clamp(1rem, 3vw, 1.5rem);
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: opacity 0.45s ease, transform 0.45s ease;
        }
        .hero-nav.is-visible {
            display: block;
        }
        .hero-nav.is-revealed {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-nav {
                transform: none;
                transition: opacity 0.2s ease;
            }
        }
        .hero-nav__list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: clamp(0.5rem, 2.5vw, 1.25rem);
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .hero-nav__list a {
            letter-spacing: 0.14em;
        }
        .hero-nav__list a.is-active {
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.45)) brightness(1.2);
        }
        .hero-nav__list a.is-active::after {
            transform: scaleX(1);
            background: var(--magenta);
        }
        .hero-socials {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .hero-socials a {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: var(--white);
            text-decoration: none;
        }
        .hero-socials a:hover { transform: scale(1.06); }
        .hero-socials svg { width: 16px; height: 16px; display: block; }
        @media (max-width: 520px) {
            .hero__top-actions .hero-socials { display: none; }
            .hero-text-link { font-size: 0.85rem; }
            .gms__display { margin-bottom: 50rem; }
        }
        .hero-video-badge {
            position: absolute;
            right: clamp(1rem, 4vw, 2.5rem);
            bottom: clamp(1rem, 3vw, 2rem);
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--white);
            text-shadow: 0 1px 4px rgba(0,0,0,.6);
        }
        .hero-media-btn {
            --btn-size: 44px;
            width: var(--btn-size);
            height: var(--btn-size);
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: var(--white);
            cursor: pointer;
            display: grid;
            place-items: center;
            /* Une seule cellule : les deux SVG se superposent (sinon 2 lignes = pause + play visibles). */
            grid-template-columns: 1fr;
            grid-template-rows: 1fr;
            padding: 0;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.35) inset,
                0 8px 28px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .hero-media-btn:hover {
            background: rgba(255, 255, 255, 0.24);
            border-color: rgba(255, 255, 255, 0.65);
            transform: scale(1.06);
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.45) inset,
                0 10px 32px rgba(0, 0, 0, 0.4);
        }
        .hero-media-btn:active {
            transform: scale(0.98);
        }
        .hero-media-btn:focus-visible {
            outline: 2px solid var(--magenta);
            outline-offset: 3px;
        }
        /* Ne pas utiliser seul `> svg { display:block }` : ça écrase (spécificité) le `display:none` du play. */
        .hero-media-btn > svg {
            grid-area: 1 / 1;
            width: 18px;
            height: 18px;
            justify-self: center;
            align-self: center;
        }
        .hero-media-btn > .hero-media-btn__icon--pause {
            display: block;
        }
        .hero-media-btn > .hero-media-btn__icon--play {
            display: none;
            margin-left: 2px;
        }
        .hero-media-btn.hero-media-btn--paused > .hero-media-btn__icon--pause {
            display: none;
        }
        .hero-media-btn.hero-media-btn--paused > .hero-media-btn__icon--play {
            display: block;
        }
        .lang-switch {
            display: inline-flex;
            align-items: center;
            gap: 0.15rem;
            font-size: clamp(9px, 1.02vw, 11px);
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            flex-shrink: 0;
        }
        .lang-switch__btn {
            text-decoration: none;
            padding: 0.34rem 0.47rem;
            transition: opacity 0.15s ease;
        }
        .lang-switch__sep {
            opacity: 0.35;
            user-select: none;
            pointer-events: none;
        }
        .lang-switch--hero {
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 999px;
            padding: 0.1rem 0.3rem;
            color: var(--white);
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.3) inset,
                0 8px 28px rgba(0, 0, 0, 0.25);
        }
        .lang-switch--hero .lang-switch__btn {
            opacity: 0.65;
            color: var(--white);
            padding: 0.38rem 0.51rem;
        }
        .lang-switch--hero .lang-switch__btn:hover,
        .lang-switch--hero .lang-switch__btn.is-active {
            opacity: 1;
            color: var(--white);
        }

        /* ── Game Mode Select ── */
        .gms {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            text-align: left;
        }
        .gms__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: clamp(0.6rem, 2vw, 1rem);
        }
        .gms__label {
            font-family: var(--font-retro);
            font-size: clamp(0.42rem, 1.3vw, 0.52rem);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.38);
            -webkit-text-fill-color: rgba(255,255,255,0.38);
            background-image: none;
            margin: 0;
        }
        .gms__weird-link {
            font-family: var(--font-retro);
            font-size: clamp(0.42rem, 1.3vw, 0.52rem);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            background-image: var(--retro-fire);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 1px 4px rgba(0,0,0,0.5));
            transition: filter 0.2s;
        }
        .gms__weird-link:hover { filter: brightness(1.25) drop-shadow(0 0 8px rgba(255,80,0,0.5)); }
        .gms__weird-link::after { display: none; }
        .gms__display {
            min-height: clamp(2.8rem, 9vw, 4.5rem);
            display: flex;
            align-items: center;
            padding-left: 0.75rem;
            margin-bottom: clamp(0.4rem, 1.5vw, 0.75rem);
        }
        .gms__display-text {
            font-family: var(--font-retro);
            font-size: clamp(1.4rem, 7.5vw, 5rem);
            background-image: var(--retro-chrome);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 10px rgba(0,0,0,0.7));
            line-height: 1.2;
            max-width: 100%;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.12s ease;
        }
        .gms__display-text.is-hidden { opacity: 0; animation: none; }
        .gms__display-text:not(.is-hidden) {
            animation: gms-pulse 1.2s ease-in-out infinite;
        }
        .gms__list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        .gms__item {
            font-family: var(--font-retro);
            font-size: clamp(1.1rem, 4.5vw, 1.6rem);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            color: rgba(255,255,255,0.48);
            -webkit-text-fill-color: rgba(255,255,255,0.48);
            background-image: none;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: color 0.15s, -webkit-text-fill-color 0.15s;
        }
        .gms__item::before,
        .gms__item::after {
            content: '▶';
            font-size: 1rem;
            color: var(--magenta);
            opacity: 0;
            transition: opacity 0.15s, transform 0.15s;
            flex-shrink: 0;
        }
        .gms__item::after {
            content: '◀';
        }
        .gms__item:hover,
        .gms__item:focus-visible,
        .gms__item.is-highlighted {
            color: rgba(255,255,255,0.95);
            -webkit-text-fill-color: rgba(255,255,255,0.95);
        }
        .gms__item:hover::before,
        .gms__item:hover::after,
        .gms__item:focus-visible::before,
        .gms__item:focus-visible::after,
        .gms__item.is-highlighted::before,
        .gms__item.is-highlighted::after { opacity: 1; }

        /* ── Stay Weird bleu + sous-menu ── */
        .gms__item--blue                            { color: #00b4ff; -webkit-text-fill-color: #00b4ff; }
        .gms__item--blue:visited                    { color: #00b4ff; -webkit-text-fill-color: #00b4ff; }
        .gms__item--blue:hover,
        .gms__item--blue:focus-visible              { color: #7dd8ff; -webkit-text-fill-color: #7dd8ff; }
        .gms__item--blue::before,
        .gms__item--blue::after                     { color: #00b4ff; }

        @keyframes gms-pulse {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 6px rgba(228,0,124,0.6)); }
            50%       { opacity: 0.55; filter: drop-shadow(0 0 2px rgba(228,0,124,0.2)); }
        }
        .gms__item.is-highlighted {
            animation: gms-pulse 1.2s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .gms__item.is-highlighted { animation: none; }
        }

    </style>
</head>
<body class="page-home">
    @include('partials.site-cursor')
    <section class="hero" id="accueil">
        <div class="hero__media" aria-hidden="true">
            <video id="hero-video" autoplay muted loop playsinline poster="">
                <source src="{{ asset('videos/bk.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div class="hero__overlay"></div>
        <div class="hero__top wrap">
            <a class="logo--hero" href="{{ route('home') }}">SAAHEEM</a>
            <div class="hero__top-actions">
                @include('partials.lang-switch', ['variant' => 'hero'])
                <div class="hero-socials" aria-label="{{ __('site.nav.socials') }}">
<a class="hero-glass" href="https://www.youtube.com/@yungxboy?si=euDF9fs-O6TkuAnK" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2A3 3 0 0 0 21.4 4C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.5 31.5 0 0 0 0 12a31.5 31.5 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1C4.5 20.5 12 20.5 12 20.5s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.4-2.6.5-3.9.5-5.8 0-1.9-.1-3.2-.5-5.8zM9.5 15.5v-7l6.3 3.5-6.3 3.5z"/></svg></a>
                    <a class="hero-glass" href="https://www.instagram.com/saaheem__" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5zm5.5-1a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/></svg></a>
                </div>
            </div>
        </div>
        <div class="hero__content">
            @php $letsGo = __('site.home.lets_go'); @endphp
            <button type="button" class="btn-letsgo" id="btn-letsgo" aria-expanded="false" aria-controls="hero-nav">
                <span class="letsgo-3d" aria-hidden="true">
                    @for ($z = 11; $z >= 1; $z--)
                        <span class="letsgo-3d__layer" style="--z: {{ $z }}">{{ $letsGo }}</span>
                        <span class="letsgo-3d__layer letsgo-3d__layer--back" style="--z: {{ $z }}">{{ $letsGo }}</span>
                    @endfor
                    <span class="letsgo-3d__face letsgo-3d__face--back">{{ $letsGo }}</span>
                    <span class="letsgo-3d__face letsgo-3d__face--front">{{ $letsGo }}</span>
                </span>
                <span class="letsgo-sr">{{ $letsGo }}</span>
            </button>
            <nav class="hero-nav" id="hero-nav" aria-label="{{ __('site.nav.main') }}" aria-hidden="true">
                <div class="gms">
                    <div class="gms__display">
                        <span class="gms__display-text is-hidden" id="gms-display"></span>
                    </div>
                    <ul class="gms__list" id="hero-nav-list">
                        <li><a class="gms__item" href="{{ route('about') }}" data-label="{{ __('site.nav.about') }}">{{ __('site.nav.about') }}</a></li>
                        <li><a class="gms__item gms__item--blue" href="https://stayweird-fr.myshopify.com/" data-label="{{ __('site.nav.weird') }}" target="_blank" rel="noopener">{{ __('site.nav.weird') }}</a></li>
                        <li><a class="gms__item" href="{{ route('moments') }}" data-label="Photo / Video">Photo / Video</a></li>
                        <li><a class="gms__item gms__item--blue" href="https://stayweird-fr.myshopify.com/blogs/dvd" data-label="Interview" target="_blank" rel="noopener">Interview</a></li>
                        <li><a class="gms__item" href="{{ route('management') }}" data-label="Management">Management</a></li>
                        <li><a class="gms__item" href="https://youtube.com/@yungxboy?si=-au8fue6uFA_d6zf" data-label="YouTube" target="_blank" rel="noopener">YouTube</a></li>
                        {{-- Merch : boutique Stay Weird sur Shopify --}}
                        <li><a class="gms__item gms__item--blue" href="https://stayweird-fr.myshopify.com/collections/all" data-label="Merch" target="_blank" rel="noopener">Merch</a></li>
                        <li><a class="gms__item" href="{{ route('contact') }}" data-label="{{ __('site.nav.contact') }}">{{ __('site.nav.contact') }}</a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="hero-video-badge">
            <span>• {{ __('site.home.video_playing') }}</span>
            <button type="button" id="hero-pause" class="hero-media-btn" aria-label="{{ __('site.home.pause_video') }}">
                <svg class="hero-media-btn__icon hero-media-btn__icon--pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <rect x="6" y="5" width="4" height="14" rx="1.2"></rect>
                    <rect x="14" y="5" width="4" height="14" rx="1.2"></rect>
                </svg>
                <svg class="hero-media-btn__icon hero-media-btn__icon--play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M8 5.5v13L19 12 8 5.5z"></path>
                </svg>
            </button>
        </div>
    </section>

    <script>
        (function () {
            var videoLabels = {
                play: @json(__('site.home.play_video')),
                pause: @json(__('site.home.pause_video')),
            };
            var v = document.getElementById('hero-video');
            var b = document.getElementById('hero-pause');
            if (v && b) {
                function syncHeroMediaBtn() {
                    b.classList.toggle('hero-media-btn--paused', v.paused);
                    b.setAttribute('aria-label', v.paused ? videoLabels.play : videoLabels.pause);
                }
                b.addEventListener('click', function () {
                    if (v.paused) { v.play(); } else { v.pause(); }
                });
                v.addEventListener('play', syncHeroMediaBtn);
                v.addEventListener('pause', syncHeroMediaBtn);
                syncHeroMediaBtn();
            }
            // GMS interaction
            var gmsDisplay = document.getElementById('gms-display');
            var gmsItems = document.querySelectorAll('.gms__item');
            var gmsSelected = null;
            if (gmsDisplay && gmsItems.length) {
                gmsItems.forEach(function(item) {
                    item.addEventListener('mouseenter', function() {
                        gmsDisplay.textContent = item.dataset.label;
                        gmsDisplay.classList.remove('is-hidden');
                    });
                    item.addEventListener('mouseleave', function() {
                        if (gmsSelected !== item) gmsDisplay.classList.add('is-hidden');
                    });
                    item.addEventListener('touchstart', function(e) {
                        if (gmsSelected === item) return;
                        e.preventDefault();
                        gmsItems.forEach(function(i) { i.classList.remove('is-highlighted'); });
                        gmsSelected = item;
                        item.classList.add('is-highlighted');
                        gmsDisplay.textContent = item.dataset.label;
                        gmsDisplay.classList.remove('is-hidden');
                    }, { passive: false });
                });
            }

            var letsgo  = document.getElementById('btn-letsgo');
            var heroNav = document.getElementById('hero-nav');
            if (letsgo && heroNav) {
                letsgo.addEventListener('click', function () {
                    letsgo.classList.add('is-leaving');
                    letsgo.setAttribute('aria-expanded', 'true');
                    var flash = document.createElement('div');
                    flash.className = 'hero-flash';
                    flash.setAttribute('aria-hidden', 'true');
                    document.getElementById('accueil').appendChild(flash);
                    flash.addEventListener('animationend', function () { flash.remove(); });
                    window.setTimeout(function () {
                        letsgo.classList.add('is-dismissed');
                        letsgo.hidden = true;
                        heroNav.classList.add('is-visible');
                        requestAnimationFrame(function () {
                            requestAnimationFrame(function () {
                                heroNav.classList.add('is-revealed');
                                heroNav.setAttribute('aria-hidden', 'false');
                            });
                        });
                    }, 450);
                });
            }
        })();
    </script>

    {{-- ── Blog password gate ── --}}
    <div id="blog-gate-welcome" style="
        display:none;
        position:fixed;inset:0;z-index:99998;
        background:rgba(0,0,0,0.92);
        align-items:center;justify-content:center;
        flex-direction:column;gap:1.5rem;
    ">
        <p style="font-family:'Press Start 2P',monospace;font-size:clamp(0.6rem,2.5vw,0.85rem);color:rgba(255,255,255,0.5);letter-spacing:0.1em;text-transform:uppercase;">{{ __('site.contact.password') }}</p>
        <input id="blog-gate-input-welcome" type="password" autocomplete="off" placeholder="••••••••" style="
            font-family:'Press Start 2P',monospace;
            font-size:clamp(0.75rem,3vw,1rem);
            background:transparent;
            border:none;
            border-bottom:2px solid rgba(228,0,124,0.6);
            color:#fff;
            text-align:center;
            outline:none;
            padding:0.5rem 1rem;
            width:min(280px,80vw);
            letter-spacing:0.15em;
        ">
        <p id="blog-gate-error-welcome" style="font-family:'Press Start 2P',monospace;font-size:0.55rem;color:#e4007c;opacity:0;transition:opacity 0.2s;">{{ __('site.contact.wrong') }}</p>
    </div>
    <script>
    (function () {
        var trigger = document.getElementById('blog-gate-trigger-welcome');
        var gate    = document.getElementById('blog-gate-welcome');
        var input   = document.getElementById('blog-gate-input-welcome');
        var error   = document.getElementById('blog-gate-error-welcome');
        var URL     = 'https://www.tumblr.com/saaheemwrld';
        // Le lien Blog n'est plus dans le menu d'accueil : rien à brancher
        if (!trigger || !gate) return;

        function openGate(e) {
            e.preventDefault();
            gate.style.display = 'flex';
            input.value = '';
            error.style.opacity = '0';
            setTimeout(function () { input.focus(); }, 50);
        }
        function closeGate() { gate.style.display = 'none'; }
        function check() {
            if (input.value.trim().toLowerCase() === 'stayweird') {
                closeGate();
                window.open(URL, '_blank', 'noopener,noreferrer');
            } else {
                error.style.opacity = '1';
                input.value = '';
                input.focus();
            }
        }

        trigger.addEventListener('click', openGate);
        gate.addEventListener('click', function (e) { if (e.target === gate) closeGate(); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') check();
            if (e.key === 'Escape') closeGate();
        });
    })();
    </script>
</body>
</html>
