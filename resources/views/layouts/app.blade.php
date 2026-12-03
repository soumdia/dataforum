<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#05070D">
    <meta name="description" content="@yield('description', 'Des codes expliqués en français et une méthodologie pas à pas pour la data science.')">
    <title>@yield('title', 'Data Forum : comprendre la data, ligne par ligne')</title>
    <script>
        (() => {
            const accountTheme = @auth @json(auth()->user()->theme) @else null @endauth;
            let theme = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            const hasAccountTheme = accountTheme === 'light' || accountTheme === 'dark';
            if (hasAccountTheme) theme = accountTheme;
            try {
                const saved = localStorage.getItem('dataforum-theme');
                if (!hasAccountTheme && (saved === 'light' || saved === 'dark')) {
                    theme = saved;
                }
            } catch (error) {
                console.warn('Le thème enregistré est inaccessible.', error);
            }
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    <link rel="preload" href="/fonts/dataforum/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/dataforum/space-grotesk-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="/favicon-16.png" sizes="16x16" type="image/png">
    <link rel="apple-touch-icon" href="/icon-192.png">
    <link rel="manifest" href="/site.webmanifest">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <header @class(['site-header', 'has-member-nav' => auth()->check() && auth()->user()->account_status === 'valide' && auth()->user()->hasVerifiedEmail()])>
        <div class="header-inner">
            <x-ui.brand />
            <nav class="main-nav" aria-label="Navigation principale">
                @include('layouts.partials.nav-links')
            </nav>
            <div class="header-actions">
                <button class="icon-button" type="button" data-search-open aria-label="Ouvrir la recherche" title="Rechercher (Ctrl K)">
                    <i data-lucide="search"></i>
                </button>
                <button class="icon-button" type="button" data-theme-toggle aria-label="Passer au thème clair" title="Changer de thème">
                    <i data-lucide="sun"></i>
                </button>
                @auth
                    <form action="{{ route('account.preferences.update') }}" method="POST" data-theme-preference-form hidden>
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="theme" value="{{ auth()->user()->theme }}">
                    </form>
                    <span class="sr-only" data-theme-status role="status" aria-live="polite"></span>
                @endauth
                @auth
                    <a class="header-link" href="{{ route('member.home') }}">Mon espace</a>
                @else
                    <a class="header-link" href="{{ route('login') }}">Se connecter</a>
                @endauth
                <button class="icon-button menu-toggle" type="button" data-menu-toggle aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu-mobile">
                    <i data-lucide="menu"></i>
                </button>
            </div>
        </div>
        <nav class="mobile-nav" id="menu-mobile" data-mobile-menu aria-label="Navigation mobile" hidden>
            @include('layouts.partials.nav-links')
            @auth
                <a href="{{ route('member.home') }}">Mon espace</a>
            @else
                <a href="{{ route('login') }}">Se connecter</a>
            @endauth
        </nav>
    </header>

    <main id="contenu">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <x-ui.brand />
            <div class="footer-notes">
                <span>Des fiches relues par la communauté</span>
                <span>Aucune donnée envoyée</span>
                <a href="{{ route('home') }}#compte">À propos</a>
                <a href="{{ route('legal.mentions') }}">Mentions légales</a>
                <a href="{{ route('legal.privacy') }}">Confidentialité</a>
                <a href="{{ route('legal.terms') }}">Conditions d’utilisation</a>
                <a href="{{ route('legal.charter') }}">Charte des contributeurs</a>
            </div>
        </div>
    </footer>

    <div
        class="search-dialog"
        data-search-dialog
        data-search-enabled="{{ auth()->check() && auth()->user()->account_status === 'valide' && auth()->user()->hasVerifiedEmail() ? 'true' : 'false' }}"
        data-search-suggestions-url="{{ route('search.suggestions') }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="recherche-titre"
        hidden
    >
        <div class="search-dialog-panel">
            <div class="search-dialog-input">
                <i data-lucide="search"></i>
                <label class="sr-only" id="recherche-titre" for="recherche-globale">Rechercher une fiche, un parcours ou un terme</label>
                <input id="recherche-globale" type="search" placeholder="Fiche, parcours, glossaire…" autocomplete="off">
                <button class="icon-button" type="button" data-search-close aria-label="Fermer la recherche">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="search-dialog-body" aria-live="polite">
                @if (auth()->check() && auth()->user()->account_status === 'valide' && auth()->user()->hasVerifiedEmail())
                    <p data-search-status>Saisissez au moins deux caractères.</p>
                @elseif (auth()->check())
                    <p data-search-status>La recherche est réservée aux comptes validés.</p>
                    <a class="text-link" href="{{ auth()->user()->account_status === 'valide' ? route('verification.notice') : route('account.status') }}">
                        Voir le statut de mon compte
                    </a>
                @else
                    <p data-search-status>Connectez-vous avec un compte validé pour rechercher dans les fiches.</p>
                    <a class="text-link" href="{{ route('login') }}">Se connecter</a>
                @endif
                <div data-search-results></div>
            </div>
        </div>
    </div>
</body>
</html>
