@extends('layouts.app')

@section('content')
    <article class="container legal-page" aria-labelledby="legal-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">@yield('legal-title')</span>
        </nav>
        <div class="page-heading">
            <p class="eyebrow">Informations légales</p>
            <h1 id="legal-title">@yield('legal-title')</h1>
            <p>Dernière mise à jour : @yield('legal-updated', '27 novembre 2026')</p>
        </div>

        <aside class="callout callout-notice" role="note">
            <i data-lucide="file-warning" aria-hidden="true"></i>
            <div>
                <strong>Version de travail</strong>
                <p>Ce texte doit être relu et validé par un juriste avant l’ouverture publique. Les éléments entre crochets restent à compléter.</p>
            </div>
        </aside>

        <div class="legal-body">
            @yield('legal-body')
        </div>

        <nav class="legal-nav" aria-label="Autres pages légales">
            <a href="{{ route('legal.mentions') }}">Mentions légales</a>
            <a href="{{ route('legal.privacy') }}">Confidentialité</a>
            <a href="{{ route('legal.terms') }}">Conditions d’utilisation</a>
            <a href="{{ route('legal.charter') }}">Charte des contributeurs</a>
        </nav>
    </article>
@endsection
