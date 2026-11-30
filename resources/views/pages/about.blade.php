@extends('layouts.site')

@section('title', __('site.about.title'))
@section('body_class', 'page-about page-dark')

@push('head')
    @include('partials.dark-page-head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,700;0,9..40,800;1,9..40,300&display=swap" rel="stylesheet">
    <style>
        /* Rappel : le thème rétro fixe html à 10px, donc 1rem = 10px ici */
        body.page-about { background: #0b0709; }
        .ab {
            flex: 1;
            font-family: 'DM Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            overflow: clip;
        }
        /* Titres : pas de dégradé "fire" du thème rétro */
        .ab h1,
        .ab h2 {
            background-image: none;
            -webkit-text-fill-color: currentColor;
        }
        .ab__wrap {
            width: min(1180px, calc(100% - 4.8rem));
            margin-inline: auto;
        }
        @media (max-width: 640px) {
            .ab__wrap { width: calc(100% - 3.2rem); }
        }

        /* Apparition au scroll */
        .ab-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.9s ease, transform 0.9s cubic-bezier(.2, .7, .2, 1);
        }
        .ab-reveal.is-in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .ab-reveal { opacity: 1; transform: none; transition: none; }
        }

        /* ── 1. Hero vidéo (sticky : la section suivante passe par-dessus) ── */
        .ab-hero {
            position: sticky;
            top: 0;
            z-index: 0;
            height: 100svh;
            min-height: 480px;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
            color: #fff;
        }
        .ab-hero__video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(0.85) contrast(1.05);
        }
        .ab-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(11, 7, 9, 0.15) 0%, rgba(11, 7, 9, 0.1) 40%, rgba(11, 7, 9, 0.85) 100%);
        }
        .ab-hero__body {
            position: relative;
            z-index: 1;
            padding-bottom: clamp(4rem, 8vh, 8rem);
        }
        .ab-hero__kicker {
            display: inline-block;
            margin: 0 0 1.6rem;
            padding: 0.4rem 0.96rem;
            background: var(--magenta);
            font-size: clamp(1.28rem, 1.5vw, 1.52rem);
            font-weight: 500;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #fff;
        }
        .ab-hero__title {
            margin: 0;
            max-width: 14ch;
            font-size: clamp(4.16rem, 7.5vw, 10.4rem);
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 0.95;
            color: #fff;
        }
        .ab-hero__meta {
            margin: 2rem 0 0;
            font-size: clamp(1.52rem, 1.6vw, 1.76rem);
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
        }
        .ab-hero__scroll {
            position: absolute;
            right: clamp(2rem, 3vw, 4rem);
            bottom: clamp(4rem, 8vh, 8rem);
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.8rem;
            font-size: 1.2rem;
            font-weight: 500;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #fff;
        }
        .ab-hero__scroll::after {
            content: '';
            width: 2px;
            height: 56px;
            background: var(--magenta);
            transform-origin: top;
            animation: ab-drop 1.6s ease-in-out infinite;
        }
        @keyframes ab-drop {
            0%, 100% { transform: scaleY(0.5); opacity: 0.4; }
            50%      { transform: scaleY(1);   opacity: 1; }
        }
        @media (max-width: 640px) {
            .ab-hero__scroll { display: none; }
        }

        /* Tout ce qui suit le hero recouvre la vidéo */
        .ab-sheet {
            position: relative;
            z-index: 1;
            background: #fff;
            color: #111;
        }

        /* ── 2. Nom géant ── */
        .ab-name {
            padding: clamp(4rem, 6vw, 7.2rem) 0 clamp(1.6rem, 3vw, 3.2rem);
        }
        .ab-name__tag {
            display: inline-block;
            margin: 0 0 0.8rem;
            padding: 0.32rem 0.96rem;
            background: var(--magenta);
            color: #fff;
            font-size: clamp(1.76rem, 2.4vw, 2.56rem);
            font-weight: 700;
            font-style: italic;
            letter-spacing: -0.01em;
        }
        .ab-name__word {
            margin: 0;
            font-size: clamp(4.8rem, 22.5vw, 28.5rem); /* ≈ pleine largeur du conteneur (DM Sans 800 ≈ 4.1em) */
            font-weight: 800;
            letter-spacing: -0.06em;
            line-height: 0.82;
            color: #111;
            white-space: nowrap;
        }

        @media (max-width: 640px) {
            .ab-name__word { font-size: 22vw; }
        }

        /* ── 3. Bandeau qui défile ── */
        .ab-marquee {
            overflow: hidden;
            background: var(--magenta);
            color: #fff;
            padding: 1.44rem 0;
        }
        .ab-marquee__track {
            display: flex;
            width: max-content;
            animation: ab-marquee 28s linear infinite;
        }
        .ab-marquee__track span {
            padding-right: 4rem;
            font-size: clamp(1.92rem, 3vw, 3.2rem);
            font-weight: 800;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        @keyframes ab-marquee {
            to { transform: translateX(-50%); }
        }
        @media (prefers-reduced-motion: reduce) {
            .ab-marquee__track { animation: none; }
        }

        /* ── 4. Blocs photo + phrase ── */
        .ab-split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: min(88vh, 820px);
            border-bottom: 1px solid #eee;
        }
        .ab-split__media { position: relative; overflow: hidden; }
        .ab-split__media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease;
        }
        .ab-split:hover .ab-split__media img { transform: scale(1.03); }
        .ab-split__copy {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 2rem;
            padding: clamp(3.2rem, 5vw, 7.2rem);
        }
        .ab-split__num {
            font-size: 1.36rem;
            font-weight: 500;
            letter-spacing: 0.22em;
            color: var(--magenta);
        }
        .ab-split__line {
            margin: 0;
            font-size: clamp(3.04rem, 4vw, 5.44rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.02;
            text-transform: uppercase;
            color: #111;
        }
        .ab-split__text {
            margin: 0;
            max-width: 48rem;
            font-size: clamp(1.68rem, 1.6vw, 1.92rem);
            font-weight: 300;
            line-height: 1.7;
            color: rgba(0, 0, 0, 0.6);
        }
        .ab-split--rev .ab-split__media { order: 2; }

        /* Bloc vidéo YouTube : lecture auto, sans le son, en boucle, recadrée pour remplir le bloc.
           Le lecteur ne se charge qu'à l'approche du bloc ; la vignette s'affiche en attendant. */
        .ab-split__media--video {
            background: #000;
            container-type: size;
        }
        .ab-split__media--video iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            /* Recadrage « cover » d'une vidéo 16:9 dans le bloc */
            width: max(100cqw, 177.78cqh);
            height: max(100cqh, 56.25cqw);
            border: 0;
            transform: translate(-50%, -50%);
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.6s ease;
        }
        .ab-split__media--video iframe.is-ready { opacity: 1; }
        /* Secours si YouTube refuse la lecture sur le site : vignette + lien vers YouTube */
        .ab-yt-link {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            color: #fff;
            text-decoration: none;
            font-family: 'DM Sans', system-ui, sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            background: rgba(0, 0, 0, 0.25);
            transition: background 0.3s;
        }
        .ab-yt-link:hover { background: rgba(0, 0, 0, 0.1); }
        .ab-yt-link svg {
            width: 76px;
            height: 76px;
            padding: 20px 18px 20px 24px;
            border-radius: 50%;
            background: var(--magenta);
            box-shadow: 0 0 0 10px rgba(228, 0, 124, 0.25), 0 14px 40px rgba(0, 0, 0, 0.45);
        }
        .ab-yt-sound {
            position: absolute;
            right: 16px;
            bottom: 16px;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            background: rgba(12, 6, 10, 0.6);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
            cursor: pointer;
            transition: background 0.2s;
        }
        .ab-yt-sound:hover { background: rgba(12, 6, 10, 0.85); }
        .ab-yt-sound[aria-pressed="true"] { background: var(--magenta); border-color: var(--magenta); }
        .ab-yt-sound svg { width: 20px; height: 20px; }
        .ab-yt-sound .icon-on { display: none; }
        .ab-yt-sound[aria-pressed="true"] .icon-on { display: block; }
        .ab-yt-sound[aria-pressed="true"] .icon-off { display: none; }
        .ab-yt-sound:focus-visible { outline: 3px solid #fff; outline-offset: 4px; }
        @media (max-width: 760px) {
            /* Sur mobile, cadre au format de la vidéo */
            .ab-split__media.ab-split__media--video { aspect-ratio: 16 / 9; }
        }
        .ab-split--rev .ab-split__copy { text-align: right; align-items: flex-end; }
        @media (max-width: 760px) {
            .ab-split { grid-template-columns: 1fr; min-height: 0; }
            .ab-split__media { aspect-ratio: 4 / 5; }
            .ab-split--rev .ab-split__media { order: 0; }
            .ab-split--rev .ab-split__copy { text-align: left; align-items: flex-start; }
        }

        /* ── 5. Stay Weird plein écran ── */
        .ab-full {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            color: #fff;
            overflow: hidden;
        }
        .ab-full__img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .ab-full::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(11, 7, 9, 0.85) 0%, rgba(11, 7, 9, 0.35) 60%, rgba(11, 7, 9, 0.1) 100%);
        }
        .ab-full__body { position: relative; z-index: 1; }
        .ab-full__kicker {
            margin: 0 0 1.6rem;
            font-size: 1.36rem;
            font-weight: 500;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--magenta);
        }
        .ab-full__title {
            margin: 0 0 2rem;
            font-size: clamp(4.8rem, 9vw, 12rem);
            font-weight: 800;
            letter-spacing: -0.05em;
            line-height: 0.9;
            color: #fff;
        }
        .ab-full__text {
            margin: 0 0 3.2rem;
            max-width: 48rem;
            font-size: clamp(1.68rem, 1.7vw, 2rem);
            font-weight: 300;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.8);
        }
        .ab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.96rem;
            padding: 1.44rem 2.56rem;
            border-radius: 999px;
            background: var(--magenta);
            color: #fff;
            font-size: 1.44rem;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .ab-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(228, 0, 124, 0.35);
        }

        /* ── 6. Aujourd'hui + liens ── */
        .ab-now {
            padding: clamp(6.4rem, 10vh, 11.2rem) 0 clamp(4.8rem, 8vh, 8rem);
        }
        .ab-now__grid {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
            gap: clamp(3.2rem, 6vw, 8rem);
            align-items: center;
        }
        .ab-now__photo {
            aspect-ratio: 3 / 4;
            border-radius: 6px;
            overflow: hidden;
        }
        .ab-now__photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .ab-now__lead {
            margin: 0 0 2.4rem;
            font-size: clamp(2.56rem, 3.2vw, 4.16rem);
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.15;
            color: #111;
        }
        .ab-now__roles {
            margin: 0 0 3.2rem;
            font-size: clamp(1.52rem, 1.5vw, 1.68rem);
            font-weight: 500;
            letter-spacing: 0.1em;
            line-height: 1.8;
            text-transform: uppercase;
            color: var(--magenta);
        }
        .ab-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.96rem;
            margin: 0 0 2.4rem;
            padding: 0;
            list-style: none;
        }
        .ab-links a {
            display: inline-block;
            padding: 0.96rem 1.76rem;
            border: 1.5px solid #111;
            border-radius: 999px;
            color: #111;
            font-size: 1.44rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .ab-links a:hover {
            background: var(--magenta);
            border-color: var(--magenta);
            color: #fff;
        }
        .ab-now__base {
            margin: 0;
            font-size: 1.44rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(0, 0, 0, 0.4);
        }
        @media (max-width: 760px) {
            .ab-now__grid { grid-template-columns: 1fr; }
            .ab-now__photo { max-width: 420px; }
        }
    </style>
@endpush

@section('content')
<main class="ab" role="main">


    {{-- 1. Hero vidéo --}}
    <section class="ab-hero">
        <video class="ab-hero__video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('saaheem/1.2.jpg') }}" aria-hidden="true">
            <source src="{{ asset('videos/bk.mp4') }}" type="video/mp4">
        </video>
        <div class="ab__wrap ab-hero__body">
            <p class="ab-hero__kicker">Artist / Producer / Creative</p>
            <h1 class="ab-hero__title">Self-taught. I make things happen.</h1>
            <p class="ab-hero__meta">Born in France &middot; Based in Brussels</p>
        </div>
        <span class="ab-hero__scroll" aria-hidden="true">Scroll</span>
    </section>

    <div class="ab-sheet">

        {{-- 2. Nom géant --}}
        <section class="ab-name">
            <div class="ab__wrap">
                <p class="ab-name__tag ab-reveal">Be you.</p>
                <h2 class="ab-name__word ab-reveal">SAAHEEM</h2>
            </div>
        </section>

        {{-- 3. Bandeau --}}
        <div class="ab-marquee" aria-hidden="true">
            <div class="ab-marquee__track">
                @for ($i = 0; $i < 2; $i++)
                    <span>Producer &bull; DJ &bull; Shooter &bull; Connector &bull; Creative direction &bull; Events &bull; Artist development &bull;</span>
                @endfor
            </div>
        </div>

        {{-- 4. Blocs photo + phrase --}}
        <section class="ab-split">
            <div class="ab-split__media">
                <img src="{{ asset('saaheem/1.1.jpg') }}" alt="Saaheem" loading="lazy">
            </div>
            <div class="ab-split__copy ab-reveal">
                <span class="ab-split__num">01</span>
                <p class="ab-split__line">I shoot. I DJ. I produce. I create.</p>
                <p class="ab-split__text">I move between music, visuals, fashion, events and culture, but most of all, I make things happen.</p>
            </div>
        </section>

        <section class="ab-split ab-split--rev">
            <div class="ab-split__media">
                <img src="{{ asset('saaheem/1.4.jpg') }}" alt="Saaheem" loading="lazy">
            </div>
            <div class="ab-split__copy ab-reveal">
                <span class="ab-split__num">02</span>
                <p class="ab-split__line">I've always been the type to figure things out myself.</p>
                <p class="ab-split__text">Self-taught artist and producer. No shortcuts, just curiosity and work.</p>
            </div>
        </section>

        <section class="ab-split">
            {{-- DJ set YouTube en lecture auto sans le son (vignette en attendant le lecteur) --}}
            <div class="ab-split__media ab-split__media--video" data-yt="s58FwUQhTiE">
                <img src="https://i.ytimg.com/vi/s58FwUQhTiE/maxresdefault.jpg" alt="Saaheem - DJ set W!H Radio" loading="lazy">
                <button type="button" class="ab-yt-sound" aria-pressed="false" aria-label="Activer le son">
                    <svg class="icon-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5z"/><path d="m23 9-6 6M17 9l6 6"/></svg>
                    <svg class="icon-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5z"/><path d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14"/></svg>
                </button>
            </div>
            <div class="ab-split__copy ab-reveal">
                <span class="ab-split__num">03</span>
                <p class="ab-split__line">I plug artists. I connect people.</p>
                <p class="ab-split__text">I find opportunities and build bridges between different scenes and cities.</p>
            </div>
        </section>

        {{-- 5. Stay Weird --}}
        <section class="ab-full">
            <img class="ab-full__img" src="{{ asset('saaheem/1.5.jpg') }}" alt="" loading="lazy">
            <div class="ab__wrap ab-full__body ab-reveal">
                <p class="ab-full__kicker">Founder</p>
                <h2 class="ab-full__title">Stay weird.</h2>
                <p class="ab-full__text">A creative universe built around music, image, people and self-expression.</p>
                <a class="ab-btn" href="https://stayweird-fr.myshopify.com/" target="_blank" rel="noopener">Stay weird &rarr;</a>
            </div>
        </section>

        {{-- 6. Aujourd'hui + liens --}}
        <section class="ab-now">
            <div class="ab__wrap ab-now__grid">
                <div class="ab-now__photo ab-reveal">
                    <img src="{{ asset('saaheem/1.2.jpg') }}" alt="Saaheem" loading="lazy">
                </div>
                <div class="ab-reveal">
                    <p class="ab-now__lead">Today, I work with artists, studios, labels, models, brands, media and creative teams, helping create projects, develop artists, build connections and bring ideas to life.</p>
                    <p class="ab-now__roles">Artist / Producer / Creative direction / Visuals / Events / Artist development</p>
                    <ul class="ab-links">
                        <li><a href="https://youtu.be/vvKvbrI6Wi0?si=Mxx-fVNmc1f5Y6w3" target="_blank" rel="noopener">Interview</a></li>
                        <li><a href="https://on.soundcloud.com/2EgrpTGxALkaIH1A8e" target="_blank" rel="noopener">DJ Set</a></li>
                        <li><a href="https://youtube.com/@yungxboy?si=-au8fue6uFA_d6zf" target="_blank" rel="noopener">YouTube</a></li>
                        <li><a href="https://on.soundcloud.com/aXUMABrPf4hNvEGhhr" target="_blank" rel="noopener">SoundCloud</a></li>
                        <li><a href="https://www.instagram.com/saaheem__" target="_blank" rel="noopener">Instagram</a></li>
                        <li><a href="https://www.instagram.com/avantgarde_studios" target="_blank" rel="noopener">Studio</a></li>
                        <li><a href="#" data-blog-gate>Blog</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                    <p class="ab-now__base">Based in Brussels &middot; Connected internationally</p>
                </div>
            </div>
        </section>

    </div>{{-- .ab-sheet --}}
</main>
@endsection

@push('scripts')
<script>
(function () {
    /* ── Vidéo YouTube : lecture auto sans le son, chargée à l'approche du bloc ── */
    document.querySelectorAll('.ab-split__media--video').forEach(function (box) {
        var id = box.dataset.yt;
        var frame = null;
        var soundBtn = box.querySelector('.ab-yt-sound');

        function send(func) {
            if (frame) frame.contentWindow.postMessage(JSON.stringify({ event: 'command', func: func, args: [] }), '*');
        }
        function load() {
            if (frame) return;
            frame = document.createElement('iframe');
            frame.src = 'https://www.youtube-nocookie.com/embed/' + id
                + '?autoplay=1&mute=1&loop=1&playlist=' + id
                + '&controls=0&rel=0&playsinline=1&modestbranding=1&enablejsapi=1';
            frame.title = 'Saaheem - DJ set W!H Radio';
            frame.allow = 'autoplay; encrypted-media; picture-in-picture';
            frame.tabIndex = -1;
            frame.addEventListener('load', function () {
                // S'abonne aux événements du lecteur (lecture, erreur)
                frame.contentWindow.postMessage(JSON.stringify({ event: 'listening', id: id }), '*');
            });
            box.insertBefore(frame, soundBtn);
        }

        // Le lecteur signale quand il joue (on masque alors la vignette) ou s'il refuse la vidéo
        // (lecture désactivée hors de YouTube, souvent pour des droits musicaux) : on garde la vignette
        // et le bloc ouvre la vidéo sur YouTube.
        window.addEventListener('message', function (e) {
            if (!frame || e.source !== frame.contentWindow) return;
            var data;
            try { data = JSON.parse(e.data); } catch (err) { return; }
            if (data.event === 'onError') {
                fallback();
            } else if (data.event === 'infoDelivery' && data.info && data.info.playerState === 1) {
                frame.classList.add('is-ready');
            } else if (data.event === 'onStateChange' && data.info === 1) {
                frame.classList.add('is-ready');
            }
        });
        function fallback() {
            if (frame) { frame.remove(); frame = null; }
            soundBtn.remove();
            box.classList.add('is-link');
            var link = document.createElement('a');
            link.className = 'ab-yt-link';
            link.href = 'https://www.youtube.com/watch?v=' + id;
            link.target = '_blank';
            link.rel = 'noopener';
            link.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>'
                + '<span>Voir sur YouTube</span>';
            box.appendChild(link);
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) { load(); io.disconnect(); }
            }, { rootMargin: '300px 0px' });
            io.observe(box);
        } else {
            load();
        }

        soundBtn.addEventListener('click', function () {
            var on = soundBtn.getAttribute('aria-pressed') !== 'true';
            send(on ? 'unMute' : 'mute');
            if (on) send('playVideo');
            soundBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
            soundBtn.setAttribute('aria-label', on ? 'Couper le son' : 'Activer le son');
        });
    });

    /* ── Apparition des blocs au scroll ── */
    var items = document.querySelectorAll('.ab-reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) { el.classList.add('is-in'); });
        return;
    }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    items.forEach(function (el) { io.observe(el); });
})();
</script>
@endpush
