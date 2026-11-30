{{-- Navigation flottante (remplace l'ancienne navbar) : Retour + Menu (le menu vit sur l'accueil) --}}
<style>
    /* Capsule en verre fumé (même esprit que les boutons ronds de l'accueil) : Retour | Menu */
    .page-nav {
        position: fixed;
        top: clamp(12px, 2.2vw, 22px);
        right: clamp(12px, 2.2vw, 22px);
        z-index: 400;
        display: flex;
        align-items: center;
        gap: 2px;
        padding: 4px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        background: rgba(12, 6, 10, 0.62);
        backdrop-filter: blur(12px) saturate(1.4);
        -webkit-backdrop-filter: blur(12px) saturate(1.4);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }
    .page-nav__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 38px;
        padding: 0 14px;
        border: none;
        border-radius: 999px;
        background: transparent;
        color: #fff;
        font-family: var(--font-retro, 'Press Start 2P', monospace);
        font-size: 9px;
        line-height: 1;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-decoration: none;
        -webkit-text-fill-color: #fff;
        background-image: none;
        white-space: nowrap;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
        transition: background 0.2s, color 0.2s;
    }
    .page-nav__btn:hover,
    .page-nav__btn:focus-visible { background: rgba(255, 255, 255, 0.1); outline: none; }
    .page-nav__btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .page-nav__btn--back svg { color: var(--magenta, #e4007c); }
    .page-nav__btn--menu[aria-expanded="true"] { background: var(--magenta, #e4007c); }
    .page-nav__sep {
        width: 1px;
        height: 18px;
        background: rgba(255, 255, 255, 0.16);
    }
    /* Burger qui se change en croix */
    .page-nav__burger {
        display: inline-flex;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
        width: 16px;
        height: 16px;
    }
    .page-nav__burger span {
        display: block;
        height: 2px;
        background: currentColor;
        transition: transform 0.25s, opacity 0.25s;
    }
    .page-nav__btn--menu[aria-expanded="true"] .page-nav__burger span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
    .page-nav__btn--menu[aria-expanded="true"] .page-nav__burger span:nth-child(2) { opacity: 0; }
    .page-nav__btn--menu[aria-expanded="true"] .page-nav__burger span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }
    /* Téléphone : icônes seules dans des boutons ronds */
    @media (max-width: 640px) {
        .page-nav__label { display: none; }
        .page-nav__btn { width: 40px; height: 40px; padding: 0; }
        .page-nav__btn svg, .page-nav__burger { width: 18px; height: 18px; }
    }

    /* ── Panneau du menu (liens gris du menu d'accueil) ── */
    .page-nav__panel {
        position: absolute;
        top: calc(100% + 10px);
        right: -1px;
        min-width: 240px;
        margin: 0;
        padding: 10px;
        list-style: none;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        background: rgba(15, 8, 12, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 18px 50px rgba(0, 0, 0, 0.5);
        opacity: 0;
        transform: translateY(-8px);
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .page-nav__panel.is-open {
        opacity: 1;
        transform: none;
        pointer-events: auto;
    }
    .page-nav__panel a {
        display: block;
        padding: 14px 16px;
        border-radius: 10px;
        font-family: var(--font-retro, 'Press Start 2P', monospace);
        font-size: 11px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-decoration: none;
        color: rgba(255, 255, 255, 0.48);
        -webkit-text-fill-color: rgba(255, 255, 255, 0.48);
        transition: color 0.15s, background 0.15s;
    }
    .page-nav__panel a:hover,
    .page-nav__panel a:focus-visible {
        color: #fff;
        -webkit-text-fill-color: #fff;
        background: rgba(255, 255, 255, 0.06);
    }
    .page-nav__panel a[aria-current="page"] {
        color: var(--magenta, #e4007c);
        -webkit-text-fill-color: var(--magenta, #e4007c);
    }
    .page-nav__panel li + li.page-nav__home {
        margin-top: 6px;
        padding-top: 6px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
</style>

@php
    // Mêmes liens que les entrées grises du menu d'accueil
    $menuLinks = [
        ['label' => __('site.nav.about'), 'url' => route('about'),      'external' => false],
        ['label' => 'Photo / Video',      'url' => route('moments'),    'external' => false],
        ['label' => 'Management',         'url' => route('management'), 'external' => false],
        ['label' => 'YouTube',            'url' => 'https://youtube.com/@yungxboy?si=-au8fue6uFA_d6zf', 'external' => true],
    ];
@endphp

<nav class="page-nav" aria-label="{{ __('site.nav.main') }}">
    <a class="page-nav__btn page-nav__btn--back" id="page-nav-back" href="{{ route('home') }}" aria-label="{{ __('site.nav.back') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        <span class="page-nav__label">{{ __('site.nav.back') }}</span>
    </a>
    <span class="page-nav__sep" aria-hidden="true"></span>
    <button type="button" class="page-nav__btn page-nav__btn--menu" id="page-nav-menu"
        aria-expanded="false" aria-controls="page-nav-panel" aria-label="{{ __('site.nav.menu') }}">
        <span class="page-nav__burger" aria-hidden="true"><span></span><span></span><span></span></span>
        <span class="page-nav__label">{{ __('site.nav.menu') }}</span>
    </button>
    <ul class="page-nav__panel" id="page-nav-panel">
        @foreach ($menuLinks as $link)
            <li>
                <a href="{{ $link['url'] }}"
                    @if ($link['external']) target="_blank" rel="noopener" @endif
                    @if (! $link['external'] && url()->current() === $link['url']) aria-current="page" @endif>{{ $link['label'] }}</a>
            </li>
        @endforeach
        <li class="page-nav__home"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
    </ul>
</nav>

<script>
(function () {
    // Retour : page précédente si elle vient du site, sinon l'accueil (lien par défaut)
    var back = document.getElementById('page-nav-back');
    if (back && document.referrer.indexOf(location.origin) === 0 && history.length > 1) {
        back.addEventListener('click', function (e) {
            e.preventDefault();
            history.back();
        });
    }

    // Menu : ouvre / ferme le panneau des liens
    var menuBtn = document.getElementById('page-nav-menu');
    var panel   = document.getElementById('page-nav-panel');
    if (!menuBtn || !panel) return;
    function setOpen(open) {
        panel.classList.toggle('is-open', open);
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    menuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        setOpen(!panel.classList.contains('is-open'));
    });
    document.addEventListener('click', function (e) {
        if (!panel.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });
})();
</script>
