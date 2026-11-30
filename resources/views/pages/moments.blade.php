@extends('layouts.site')

@section('title', __('site.moments.title'))
@section('body_class', 'page-moments page-dark')

@push('head')
    @include('partials.dark-page-head')
    <style>
        /* ── Page shell ── */
        .moments-page {
            flex: 1;
            position: relative;
            padding: clamp(2rem, 5vw, 3.5rem) 0 clamp(3rem, 8vw, 5rem);
        }
        .moments-page,
        .moments-page__intro { background: transparent; }
        .moments-page__intro {
            max-width: 42rem;
            margin: 0 auto clamp(1rem, 3vw, 2rem);
            text-align: center;
            padding: 0 1rem;
        }
        .moments-page__kicker {
            margin: 0 0 0.6rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--magenta);
        }
        .moments-page__title {
            margin: 0 0 0.75rem;
            font-size: clamp(1.5rem, 4vw, 2.15rem);
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #fff;
            line-height: 1.15;
        }
        .moments-page__lead {
            margin: 0;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.62);
            line-height: 1.6;
        }

        /* ── Filter bar ── */
        /* Ligne 1 : type (Pinterest mode / Images / Vidéos) ; ligne 2 : catégories du type choisi */
        .moments-filter-bar {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.7rem;
            margin: 0 auto clamp(1.5rem, 4vw, 2.5rem);
            padding: 0 1rem;
        }
        .moments-filter-row {
            display: flex;
            justify-content: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }
        .moments-filter-row--types .moments-filter-btn {
            font-size: clamp(0.62rem, 2.2vw, 0.8rem);
            padding: 0.7rem 1.4rem;
        }
        .moments-filter-btn {
            font-family: var(--font-retro, 'Press Start 2P', monospace);
            font-size: clamp(0.55rem, 2vw, 0.72rem);
            padding: 0.55rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            background: transparent;
            color: rgba(255, 255, 255, 0.45);
            cursor: pointer;
            transition: color 0.18s, border-color 0.18s, background 0.18s;
        }
        .moments-filter-btn.is-active,
        .moments-filter-btn:hover {
            color: #fff;
            border-color: var(--magenta);
            background: rgba(228, 0, 124, 0.1);
        }

        /* ── Gallery ── */

        .moments-section { width: min(1720px, calc(100% - 1.25rem)); margin: 0 auto; }
        .moments-masonry { columns: 5; column-gap: 1rem; }
        @media (max-width: 1400px) { .moments-masonry { columns: 4; } }
        @media (max-width: 1100px) { .moments-masonry { columns: 3; } }
        @media (max-width: 720px) {
            .moments-masonry { columns: 2; column-gap: 0.5rem; }
            .moments-section { width: calc(100% - 0.75rem); }
            .moments-masonry__item { margin-bottom: 0.5rem; border-radius: 8px; }
        }
        .moments-masonry__item {
            margin: 0 0 1rem;
            break-inside: avoid;
            border-radius: 10px;
            overflow: hidden;
            background: #111;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .moments-masonry__item.is-filtered-out { display: none; }
        @media (hover: hover) {
            .moments-masonry__item:hover {
                transform: translateY(-3px);
                box-shadow:
                    0 16px 40px rgba(0, 0, 0, 0.45),
                    0 0 0 1px rgba(228, 0, 124, 0.35),
                    0 0 24px rgba(228, 0, 124, 0.15);
            }
        }
        .moments-masonry__item:active {
            box-shadow: 0 0 0 1px rgba(228, 0, 124, 0.5), 0 0 24px rgba(228, 0, 124, 0.25);
        }
        .moments-masonry__media {
            display: block; width: 100%; height: auto;
            vertical-align: middle; border-radius: 10px;
        }
        .moments-masonry__item--video .moments-masonry__media {
            pointer-events: none; object-fit: cover;
        }
        .moments-page__empty {
            text-align: center; padding: 3rem 1.5rem;
            color: rgba(255, 255, 255, 0.55); font-size: 0.95rem;
        }
        .moments-page__empty a { color: var(--magenta); font-weight: 700; }
        .moments-masonry__item { cursor: pointer; }

        /* ── Galerie sur fond blanc (la lightbox reste sombre) ── */
        body.page-moments { background: #fff; }
        .moments-page.dark-page__surface { background: #fff; }
        .moments-page__kicker {
            background-image: none;
            color: var(--magenta);
            -webkit-text-fill-color: var(--magenta);
        }
        .moments-page__title {
            background-image: none;
            color: #111;
            -webkit-text-fill-color: #111;
        }
        .moments-page__lead { color: rgba(0, 0, 0, 0.55); }
        .moments-filter-btn {
            border-color: rgba(0, 0, 0, 0.15);
            color: rgba(0, 0, 0, 0.55);
        }
        .moments-filter-row--types .moments-filter-btn {
            border-color: #111;
            color: #111;
        }
        .moments-filter-btn.is-active,
        .moments-filter-btn:hover {
            color: #fff;
            border-color: var(--magenta);
            background: var(--magenta);
        }
        .moments-masonry__item {
            background: #f1f1f1;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        @media (hover: hover) {
            .moments-masonry__item:hover {
                box-shadow:
                    0 14px 32px rgba(0, 0, 0, 0.14),
                    0 0 0 1px rgba(228, 0, 124, 0.35);
            }
        }
        .moments-page__empty { color: rgba(0, 0, 0, 0.55); }
        .moments-page__oops {
            margin: 0 0 0.75rem;
            font-family: var(--font-retro, 'Press Start 2P', monospace);
            font-size: clamp(1.4rem, 6vw, 2.4rem);
            color: var(--magenta);
            text-shadow: 3px 0 #00e5ff;
        }
        /* Sur mobile, laisser la place aux boutons Retour / Menu fixés en haut */
        @media (max-width: 640px) {
            .moments-page { padding-top: 72px; }
        }

        /* ── Media lightbox ── */
        .media-lightbox {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(0, 0, 0, 0.92);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .media-lightbox.is-open { opacity: 1; }
        .media-lightbox[hidden] { display: none !important; }

        .media-lightbox__close {
            position: fixed;
            top: 1.25rem;
            right: 1.5rem;
            z-index: 2;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            width: 2.5rem;
            height: 2.5rem;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background 0.15s;
        }
        .media-lightbox__close:hover { background: rgba(228,0,124,0.35); border-color: var(--magenta); }

        .media-lightbox__inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            max-width: min(900px, 100%);
            max-height: 90vh;
            width: 100%;
        }
        .media-lightbox__media-wrap {
            flex-shrink: 0;
            max-height: 65vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .media-lightbox__media-wrap img,
        .media-lightbox__media-wrap video {
            max-width: 100%;
            max-height: 65vh;
            border-radius: 10px;
            display: block;
            object-fit: contain;
        }
        .media-lightbox__meta {
            width: 100%;
            max-width: 540px;
        }
        .media-lightbox__dl {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.6rem 1.25rem;
            margin: 0;
            padding: 1.25rem 1.5rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        .media-lightbox__dl dt {
            font-family: var(--font-retro, 'Press Start 2P', monospace);
            font-size: 0.55rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--magenta);
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        .media-lightbox__dl dd {
            margin: 0;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.55);
            display: flex;
            align-items: center;
        }
        /* ── Chargement du grand format : miniature glitchée ~1 s, puis apparition ── */
        .lb-stage {
            position: relative;
            display: inline-block;
            line-height: 0;
            border-radius: 10px;
            overflow: hidden;
            background: #000;
        }
        .lb-stage__blank { width: min(640px, 80vw); aspect-ratio: 16 / 9; }
        .lb-stage.is-loading > img {
            filter: blur(6px) saturate(1.8) contrast(1.25) brightness(0.65);
            transform: scale(1.04);
        }
        .lb-stage__fx {
            position: absolute;
            inset: 0;
            pointer-events: none;
            line-height: 1;
        }
        /* Teinte magenta + scanlines qui défilent */
        .lb-stage__fx::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.4) 0 2px, transparent 2px 4px),
                linear-gradient(135deg, rgba(228, 0, 124, 0.45), rgba(0, 229, 255, 0.18));
            mix-blend-mode: hard-light;
            animation: lb-scan 0.5s linear infinite;
        }
        /* Bandes de glitch */
        .lb-stage__bar {
            position: absolute;
            left: -10%;
            width: 120%;
            height: 7%;
            background: rgba(228, 0, 124, 0.75);
            mix-blend-mode: screen;
            animation: lb-slice 0.9s steps(1) infinite;
        }
        .lb-stage__bar:nth-child(2) { background: rgba(0, 229, 255, 0.55); animation-duration: 0.7s; animation-delay: -0.3s; }
        .lb-stage__bar:nth-child(3) { height: 3%; background: rgba(255, 255, 255, 0.6); animation-duration: 0.55s; animation-delay: -0.15s; }
        .lb-stage__hud {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-family: var(--font-retro, 'Press Start 2P', monospace);
            color: #fff;
            text-shadow: 2px 0 var(--magenta), -2px 0 #00e5ff;
        }
        .lb-stage__label {
            font-size: clamp(12px, 2.4vw, 18px);
            letter-spacing: 0.2em;
            animation: lb-blink 0.25s steps(2) infinite;
        }
        .lb-stage__progress {
            width: min(220px, 60%);
            height: 12px;
            padding: 2px;
            border: 2px solid #fff;
            box-shadow: 0 0 12px rgba(228, 0, 124, 0.8);
        }
        .lb-stage__progress i {
            display: block;
            height: 100%;
            width: 0;
            background: var(--magenta);
            animation: lb-fill 1s steps(10) forwards;
        }
        /* Apparition du grand format : tranches décalées + séparation RVB */
        .lb-stage.is-revealed > img,
        .lb-stage.is-revealed > video { animation: lb-glitch-in 0.45s steps(1) both; }

        @keyframes lb-scan { to { background-position: 0 4px, 0 0; } }
        @keyframes lb-fill { to { width: 100%; } }
        @keyframes lb-blink { 50% { opacity: 0.35; } }
        @keyframes lb-slice {
            0%   { top: 12%; transform: translateX(-6%); }
            20%  { top: 64%; transform: translateX(5%); }
            40%  { top: 31%; transform: translateX(-3%); }
            60%  { top: 83%; transform: translateX(7%); }
            80%  { top: 47%; transform: translateX(-8%); }
            100% { top: 12%; transform: translateX(-6%); }
        }
        @keyframes lb-glitch-in {
            0%   { clip-path: inset(0 0 72% 0); transform: translateX(-12px); filter: drop-shadow(6px 0 #ff00a8) drop-shadow(-6px 0 #00e5ff); }
            20%  { clip-path: inset(38% 0 22% 0); transform: translateX(10px); filter: drop-shadow(-5px 0 #ff00a8) drop-shadow(5px 0 #00e5ff); }
            40%  { clip-path: inset(10% 0 48% 0); transform: translateX(-6px); filter: drop-shadow(4px 0 #ff00a8) drop-shadow(-4px 0 #00e5ff); }
            60%  { clip-path: inset(0); transform: translateX(4px); filter: drop-shadow(2px 0 #ff00a8) drop-shadow(-2px 0 #00e5ff); }
            80%  { clip-path: inset(0); transform: translateX(-2px); filter: none; }
            100% { clip-path: inset(0); transform: none; filter: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .lb-stage__fx, .lb-stage__fx::before, .lb-stage__bar, .lb-stage__label, .lb-stage__progress i,
            .lb-stage.is-revealed > img, .lb-stage.is-revealed > video { animation: none; }
            .lb-stage__progress i { width: 100%; }
        }

        /* ── Photos : flash, viseur, puis la photo se « développe » en pixels (~1 s) ── */
        .lb-photo {
            position: relative;
            display: inline-block;
            line-height: 0;
            border-radius: 10px;
            overflow: hidden;
            background: #000;
        }
        .media-lightbox__media-wrap canvas {
            max-width: 100%;
            max-height: 65vh;
            display: block;
            image-rendering: pixelated;
        }
        .lb-photo__flash {
            position: absolute;
            inset: 0;
            background: #fff;
            pointer-events: none;
            animation: lb-flash 0.4s ease-out forwards;
        }
        .lb-photo__corner {
            position: absolute;
            width: 14%;
            max-width: 56px;
            aspect-ratio: 1;
            border: 0 solid var(--magenta);
            filter: drop-shadow(0 0 6px rgba(228, 0, 124, 0.8));
            pointer-events: none;
            animation: lb-aim 0.3s steps(3) both;
            transition: opacity 0.3s;
        }
        .lb-photo__corner--tl { top: 12px; left: 12px; border-top-width: 4px; border-left-width: 4px; }
        .lb-photo__corner--tr { top: 12px; right: 12px; border-top-width: 4px; border-right-width: 4px; }
        .lb-photo__corner--bl { bottom: 12px; left: 12px; border-bottom-width: 4px; border-left-width: 4px; }
        .lb-photo__corner--br { bottom: 12px; right: 12px; border-bottom-width: 4px; border-right-width: 4px; }
        .lb-photo.is-developed .lb-photo__corner { opacity: 0; }
        .lb-photo.is-developed > img { animation: lb-develop 0.45s ease-out both; }

        @keyframes lb-flash { from { opacity: 0.95; } to { opacity: 0; } }
        @keyframes lb-aim {
            from { transform: scale(1.8); opacity: 0; }
            to   { transform: none; opacity: 1; }
        }
        @keyframes lb-develop {
            from { filter: contrast(1.35) saturate(1.6) brightness(1.15); }
            to   { filter: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .lb-photo__flash { display: none; }
            .lb-photo__corner, .lb-photo.is-developed > img { animation: none; }
        }

        @media (max-width: 640px) {
            .media-lightbox { padding: 1rem 0.75rem; }
            .media-lightbox__inner { gap: 1rem; }
            .media-lightbox__media-wrap { max-height: 50vh; }
            .media-lightbox__media-wrap img,
            .media-lightbox__media-wrap video,
            .media-lightbox__media-wrap canvas { max-height: 50vh; }
        }
    </style>
@endpush

@section('content')
    {{-- ── Media lightbox ── --}}
    <div class="media-lightbox" id="media-lightbox" hidden role="dialog" aria-modal="true">
        <button class="media-lightbox__close" id="lb-close" aria-label="Fermer">✕</button>
        <div class="media-lightbox__inner">
            <div class="media-lightbox__media-wrap" id="lb-media-wrap"></div>
            <div class="media-lightbox__meta">
                <dl class="media-lightbox__dl">
                    <dt>Description</dt>
                    <dd id="lb-desc">—</dd>
                    <dt>Date</dt>
                    <dd id="lb-date">—</dd>
                    <dt>Lieu</dt>
                    <dd id="lb-lieu">—</dd>
                </dl>
            </div>
        </div>
    </div>

    <main class="moments-page dark-page__surface" role="main" aria-label="{{ __('site.moments.aria') }}">
        <header class="moments-page__intro">
            <p class="moments-page__kicker">{{ __('site.moments.kicker') }}</p>
            <h1 class="moments-page__title">{{ __('site.moments.heading') }}</h1>
            <p class="moments-page__lead">{{ __('site.moments.lead') }}</p>
        </header>

        <div class="moments-filter-bar" id="moments-filter-bar" role="group" aria-label="Filtrer"></div>

        @if (count($media ?? []) > 0)
            <div class="moments-gallery-wrap" id="moments-gallery-wrap">
                <section class="moments-section" aria-label="{{ __('site.moments.gallery') }}">
                    <div class="moments-masonry">
                        @foreach ($media as $item)
                            <figure
                                class="moments-masonry__item{{ $item['type'] === 'video' ? ' moments-masonry__item--video' : '' }}"
                                data-media-type="{{ $item['type'] }}"
                                data-media-cat="{{ $item['category'] ?? 'uncategorized' }}"
                                data-full="{{ $item['full'] }}"
                            >
                                @if ($item['type'] === 'video')
                                    {{-- src posé seulement quand la vidéo approche de l'écran (voir initVideoObservers) --}}
                                    <video
                                        class="moments-masonry__media"
                                        data-src="{{ $item['src'] }}"
                                        @if ($item['poster']) poster="{{ $item['poster'] }}" @endif
                                        @if (! empty($item['width']) && ! empty($item['height'])) style="aspect-ratio: {{ $item['width'] }} / {{ $item['height'] }}" @endif
                                        muted loop playsinline preload="none"
                                        aria-hidden="true"
                                    ></video>
                                @else
                                    <img
                                        class="moments-masonry__media"
                                        src="{{ $item['src'] }}"
                                        @if (! empty($item['width']) && ! empty($item['height'])) width="{{ $item['width'] }}" height="{{ $item['height'] }}" @endif
                                        alt="" loading="lazy" decoding="async"
                                    >
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </section>
            </div>
        @elseif ($loadError ?? false)
            <div class="moments-page__empty moments-page__error wrap" role="alert">
                <p class="moments-page__oops">{{ __('site.moments.oops') }}</p>
                <p>{{ __('site.moments.error') }}</p>
                <p style="margin-top:1.5rem"><a href="{{ route('moments') }}">{{ __('site.moments.retry') }}</a></p>
            </div>
        @else
            <div class="moments-page__empty wrap">
                <p>{{ __('site.moments.empty') }}</p>
                <p style="margin-top:1rem"><a href="{{ route('home') }}">{{ __('site.moments.back_home') }}</a></p>
            </div>
        @endif
    </main>
@endsection

@push('scripts')
    <script>
    (function () {
        var filterBar = document.getElementById('moments-filter-bar');
        var allItems  = document.querySelectorAll('.moments-masonry__item');

        var types = [
            { label: 'Pinterest mode', slug: 'all' },
            { label: 'Images',         slug: 'image' },
            { label: 'Vidéos',         slug: 'video' },
        ];
        var subcats = {
            image: [
                { label: 'Tout',               slug: 'all' },
                { label: 'Fashion week',       slug: 'fashion-week' },
                { label: 'Concert / Festival', slug: 'concert-festival' },
                { label: 'Brand',              slug: 'brand' },
                { label: 'Soirée',             slug: 'soiree' },
                { label: 'Shoot',              slug: 'shoot' },
            ],
            video: [
                { label: 'Tout',       slug: 'all' },
                { label: 'Artist',     slug: 'artist' },
                { label: 'Clip',       slug: 'clip' },
                { label: 'Aftermovie', slug: 'aftermovie' },
                { label: 'Production', slug: 'production' },
            ],
        };

        /* ── Filtering ── */
        function applyFilter(type, cat) {
            allItems.forEach(function (item) {
                var t = item.dataset.mediaType;
                var c = item.dataset.mediaCat;
                var show = type === 'all' || (t === type && (cat === 'all' || c === cat));
                item.classList.toggle('is-filtered-out', !show);
            });
            // Les vidéos visibles sont relancées par leur IntersectionObserver ; on coupe celles qui sont masquées
            document.querySelectorAll('.moments-masonry__item--video.is-filtered-out video').forEach(function (v) {
                v.pause();
            });
        }

        function makeRow(modifier, entries, onClick, activeSlug) {
            var row = document.createElement('div');
            row.className = 'moments-filter-row moments-filter-row--' + modifier;
            entries.forEach(function (entry) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'moments-filter-btn' + (entry.slug === activeSlug ? ' is-active' : '');
                btn.textContent = entry.label;
                btn.addEventListener('click', function () { onClick(entry.slug); });
                row.appendChild(btn);
            });
            return row;
        }

        // Ligne 1 : les autres types que celui affiché ; ligne 2 : les catégories du type affiché
        function show(type, cat) {
            applyFilter(type, cat);
            filterBar.innerHTML = '';
            filterBar.appendChild(makeRow(
                'types',
                types.filter(function (t) { return t.slug !== type; }),
                function (slug) { show(slug, 'all'); }
            ));
            if (type !== 'all') {
                filterBar.appendChild(makeRow('cats', subcats[type], function (slug) { show(type, slug); }, cat));
            }
        }

        /* ── Video observers ── */
        var videoObserversReady = false;
        function initVideoObservers() {
            if (videoObserversReady) return;
            videoObserversReady = true;
            document.querySelectorAll('.moments-masonry__item--video video').forEach(function (video) {
                var item = video.closest('.moments-masonry__item');
                video.addEventListener('error', function () { if (item && video.getAttribute('src')) item.style.display = 'none'; });
                // Ne télécharge la vidéo qu'à l'approche de l'écran, puis la met en pause en le quittant
                var play = function () {
                    if (item.classList.contains('is-filtered-out')) return;
                    if (!video.getAttribute('src')) video.src = video.dataset.src;
                    video.play().catch(function () {});
                };
                if (!('IntersectionObserver' in window)) { play(); return; }
                new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) { if (e.isIntersecting) play(); else video.pause(); });
                }, { rootMargin: '200px 0px', threshold: 0.01 }).observe(video);
            });
        }

        // Pas de filtres quand la galerie est vide ou en erreur
        if (allItems.length) show('all', 'all');
        initVideoObservers();
    })();

    /* ── Media lightbox ── */
    (function () {
        var lb        = document.getElementById('media-lightbox');
        var lbWrap    = document.getElementById('lb-media-wrap');
        var lbClose   = document.getElementById('lb-close');
        var lbDesc    = document.getElementById('lb-desc');
        var lbDate    = document.getElementById('lb-date');
        var lbLieu    = document.getElementById('lb-lieu');

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var openId = 0; // invalide les chargements d'un média refermé entre-temps

        function openLightbox(item) {
            var id = ++openId;
            lbWrap.innerHTML = '';
            lbDesc.textContent = '—';
            lbDate.textContent = '—';
            lbLieu.textContent = '—';

            var isVideo = item.classList.contains('moments-masonry__item--video');
            var gridMedia = item.querySelector(isVideo ? 'video' : 'img');
            // Version grand format (Cloudinary) si dispo, sinon le média de la grille
            var src = item.dataset.full || gridMedia.getAttribute('src') || gridMedia.dataset.src;
            // Photo dont la miniature est déjà chargée : animation « développement » en pixels
            if (!isVideo && gridMedia.complete && gridMedia.naturalWidth) {
                openPhoto(id, gridMedia, src);
                showLightbox();
                return;
            }

            // Vidéo (ou photo pas encore chargée) : miniature glitchée pendant le chargement
            var thumb = isVideo ? gridMedia.getAttribute('poster') : (gridMedia.currentSrc || gridMedia.src);

            var stage = document.createElement('div');
            stage.className = 'lb-stage is-loading';
            var holder;
            if (thumb) {
                holder = document.createElement('img');
                holder.src = thumb;
                holder.alt = '';
            } else {
                holder = document.createElement('div');
                holder.className = 'lb-stage__blank';
            }
            var fx = document.createElement('div');
            fx.className = 'lb-stage__fx';
            fx.innerHTML = '<span class="lb-stage__bar"></span><span class="lb-stage__bar"></span><span class="lb-stage__bar"></span>'
                + '<div class="lb-stage__hud"><span class="lb-stage__label">LOADING</span>'
                + '<span class="lb-stage__progress"><i></i></span></div>';
            stage.appendChild(holder);
            stage.appendChild(fx);
            lbWrap.appendChild(stage);

            // Au moins ~1 s d'animation, et jusqu'à ce que le grand format soit prêt
            var minDelay = new Promise(function (r) { setTimeout(r, reduceMotion ? 0 : 1000); });
            var full, ready;
            if (isVideo) {
                full = document.createElement('video');
                full.controls = true;
                full.playsInline = true;
                full.preload = 'auto';
                ready = new Promise(function (r) {
                    full.addEventListener('loadeddata', r, { once: true });
                    full.addEventListener('error', r, { once: true });
                    setTimeout(r, 6000);
                });
                full.src = src;
            } else {
                ready = new Promise(function (r) {
                    var pre = new Image();
                    pre.onload = pre.onerror = r;
                    pre.src = src;
                });
            }

            Promise.all([minDelay, ready]).then(function () {
                if (id !== openId) return;
                if (isVideo) {
                    stage.replaceChild(full, holder);
                    // Son activé si le navigateur l'autorise, sinon lecture muette (le son reste dans les contrôles)
                    full.play().catch(function () { full.muted = true; full.play().catch(function () {}); });
                } else if (thumb) {
                    holder.src = src;
                } else {
                    var img = document.createElement('img');
                    img.src = src;
                    img.alt = '';
                    stage.replaceChild(img, holder);
                }
                stage.classList.remove('is-loading');
                stage.classList.add('is-revealed');
                fx.remove();
            });

            showLightbox();
        }

        function showLightbox() {
            lb.hidden = false;
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () { lb.classList.add('is-open'); });
        }

        // Flash + viseur, la miniature passe de gros pixels à nette en ~1 s, puis le grand format la remplace
        function openPhoto(id, thumbImg, src) {
            var W = thumbImg.naturalWidth;
            var H = thumbImg.naturalHeight;

            var stage = document.createElement('div');
            stage.className = 'lb-photo';
            var canvas = document.createElement('canvas');
            canvas.width = W;
            canvas.height = H;
            var ctx = canvas.getContext('2d');
            var tiny = document.createElement('canvas');
            var tctx = tiny.getContext('2d');
            stage.appendChild(canvas);
            stage.insertAdjacentHTML('beforeend',
                '<span class="lb-photo__corner lb-photo__corner--tl"></span><span class="lb-photo__corner lb-photo__corner--tr"></span>'
                + '<span class="lb-photo__corner lb-photo__corner--bl"></span><span class="lb-photo__corner lb-photo__corner--br"></span>'
                + '<span class="lb-photo__flash"></span>');
            lbWrap.appendChild(stage);

            // blocks = nombre de pixels en largeur ; 0 = image nette
            function draw(blocks) {
                if (!blocks) {
                    ctx.imageSmoothingEnabled = true;
                    ctx.drawImage(thumbImg, 0, 0, W, H);
                    return;
                }
                var w = blocks;
                var h = Math.max(1, Math.round(blocks * H / W));
                tiny.width = w;
                tiny.height = h;
                tctx.drawImage(thumbImg, 0, 0, w, h);
                ctx.imageSmoothingEnabled = false;
                ctx.drawImage(tiny, 0, 0, w, h, 0, 0, W, H);
            }

            var steps = reduceMotion ? [0] : [6, 12, 24, 48, 96, 0];
            steps.forEach(function (blocks, i) {
                setTimeout(function () { if (id === openId) draw(blocks); }, i * 170);
            });

            var minDelay = new Promise(function (r) { setTimeout(r, reduceMotion ? 0 : 1000); });
            var ready = new Promise(function (r) {
                var pre = new Image();
                pre.onload = pre.onerror = r;
                pre.src = src;
            });
            Promise.all([minDelay, ready]).then(function () {
                if (id !== openId) return;
                var img = document.createElement('img');
                img.src = src;
                img.alt = '';
                stage.replaceChild(img, canvas);
                stage.classList.add('is-developed');
                setTimeout(function () {
                    stage.querySelectorAll('.lb-photo__corner, .lb-photo__flash').forEach(function (el) { el.remove(); });
                }, 400);
            });
        }

        function closeLightbox() {
            openId++;
            lb.classList.remove('is-open');
            document.body.style.overflow = '';
            setTimeout(function () {
                lb.hidden = true;
                lbWrap.innerHTML = '';
            }, 250);
        }

        document.querySelectorAll('.moments-masonry__item').forEach(function (item) {
            item.addEventListener('click', function () { openLightbox(item); });
        });

        lbClose.addEventListener('click', closeLightbox);
        lb.addEventListener('click', function (e) { if (e.target === lb) closeLightbox(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLightbox(); });
    })();
    </script>
@endpush
