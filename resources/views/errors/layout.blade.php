@extends('layouts.app')

@section('content')
    <section class="container error-page" aria-labelledby="error-title">
        <svg class="error-illustration" viewBox="0 0 240 120" role="img" aria-labelledby="error-illustration-title">
            <title id="error-illustration-title">Un nuage de points dont un point isolé, hors de la tendance, est entouré.</title>
            <line x1="20" y1="100" x2="220" y2="100" stroke="var(--track)" stroke-width="2"/>
            <line x1="20" y1="100" x2="20" y2="12" stroke="var(--track)" stroke-width="2"/>
            <path d="M30 92 L200 30" stroke="var(--violet-solid)" stroke-width="1.5" stroke-dasharray="4 4" fill="none"/>
            @foreach ([[40,86],[58,82],[72,74],[90,70],[104,62],[122,58],[140,50],[156,46],[174,40],[190,34]] as [$x, $y])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="var(--accent-solid)"/>
            @endforeach
            <circle cx="186" cy="88" r="4" fill="var(--warning)"/>
            <circle cx="186" cy="88" r="12" fill="none" stroke="var(--warning)" stroke-width="1.5"/>
        </svg>
        <p class="eyebrow">Erreur @yield('code')</p>
        <h1 id="error-title">@yield('heading')</h1>
        <p class="error-lead">@yield('message')</p>
        <div class="error-actions">
            @yield('actions')
            @if (auth()->check() && auth()->user()->account_status === 'valide' && auth()->user()->hasVerifiedEmail())
                <a class="button button-primary" href="{{ route('search.index') }}"><i data-lucide="search" aria-hidden="true"></i> Rechercher une fiche</a>
                <a class="button button-secondary" href="{{ route('parcours.index') }}">J’ai un dataset : lancer le guide</a>
                <a class="button button-quiet" href="{{ route('member.home') }}">Retour à mon espace</a>
            @else
                <a class="button button-primary" href="{{ route('home') }}">Retour à l’accueil</a>
                @guest
                    <a class="button button-secondary" href="{{ route('login') }}">Se connecter</a>
                @endguest
            @endif
        </div>
    </section>
@endsection
