@extends('layouts.app')

@section('title', 'Styleguide | Data Forum')
@section('content')
    <div class="container">
        <header class="page-heading">
            <p class="eyebrow">Référence interne · clair et sombre</p>
            <h1>Styleguide Data Forum</h1>
            <p class="section-intro">Tokens et composants réutilisables du produit. Le bouton de thème permet de comparer les deux apparences.</p>
        </header>

        <section class="style-section" aria-labelledby="tokens-title">
            <h2 id="tokens-title">Couleurs et tokens</h2>
            <p>Chaque échantillon utilise la variable CSS du token correspondant.</p>
            <div class="token-grid">
                @foreach ([
                    ['bg', 'Fond', 'var(--bg)'],
                    ['card', 'Carte', 'var(--card)'],
                    ['input', 'Champ', 'var(--input)'],
                    ['text', 'Texte', 'var(--text)'],
                    ['muted', 'Secondaire', 'var(--muted)'],
                    ['accent', 'Accent cyan', 'var(--accent-solid)'],
                    ['violet', 'Accent violet', 'var(--violet-solid)'],
                    ['success', 'Succès', 'var(--success)'],
                    ['warning', 'Avertissement', 'var(--warning)'],
                    ['notice', 'Attention', 'var(--notice)'],
                    ['track', 'Progression', 'var(--track)'],
                    ['border', 'Bordure', 'var(--border)'],
                ] as [$name, $label, $color])
                    <article class="token-card">
                        <div class="token-swatch" style="background: {{ $color }}"></div>
                        <div class="token-meta"><span>--{{ $name }}</span><span>{{ $label }}</span></div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="style-section" aria-labelledby="type-title">
            <h2 id="type-title">Typographie</h2>
            <p>Space Grotesk pour les titres, Inter pour la lecture et JetBrains Mono pour le code et les repères.</p>
            <div class="component-card">
                <h1 class="style-title-demo">Un titre de page</h1>
                <p>Texte courant : une explication claire, avec une interligne confortable.</p>
                <p class="mono-label">ÉTIQUETTE · python 3.12 · scikit-learn 1.5</p>
                <pre class="demo-code"><code><span class="code-comment"># Commentaire en français, contrasté</span>
model.<span class="code-function">fit</span>(X_train, y_train)</code></pre>
            </div>
        </section>

        <section class="style-section" aria-labelledby="components-title">
            <h2 id="components-title">Composants et états</h2>
            <p>États disponibles au clavier et à la souris. Tous les contrôles gardent une cible d’au moins 44 px.</p>
            <div class="component-grid">
                <article class="component-card">
                    <h3>Boutons</h3>
                    <div class="component-examples">
                        <x-ui.button variant="primary">Action principale <i data-lucide="arrow-right" aria-hidden="true"></i></x-ui.button>
                        <x-ui.button variant="secondary">Secondaire</x-ui.button>
                        <x-ui.button variant="quiet">Discret</x-ui.button>
                    </div>
                </article>
                <article class="component-card">
                    <h3>Badges</h3>
                    <div class="component-examples">
                        <x-ui.badge>Débutant</x-ui.badge>
                        <x-ui.badge variant="success">Vérifié</x-ui.badge>
                        <x-ui.badge variant="accent">Python 3.12</x-ui.badge>
                    </div>
                </article>
                <article class="component-card">
                    <h3>Recherche</h3>
                    <button class="search-trigger" type="button" data-search-open>
                        <i data-lucide="search" aria-hidden="true"></i>
                        <span>Rechercher une fiche…</span>
                        <span class="search-shortcut">Ctrl K</span>
                    </button>
                </article>
                <article class="component-card">
                    <h3>Messages sémantiques</h3>
                    <div class="component-examples">
                        <x-ui.badge variant="success">À utiliser</x-ui.badge>
                        <x-ui.badge variant="warning">À éviter</x-ui.badge>
                        <x-ui.badge variant="accent">À noter</x-ui.badge>
                    </div>
                </article>
            </div>
        </section>
    </div>
@endsection
