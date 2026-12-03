@extends('layouts.app')

@section('title', 'Espace membre | Data Forum')
@section('content')
    <section class="container member-dashboard" aria-labelledby="member-title">
        <header class="member-dashboard-heading">
            <p class="eyebrow">Espace membre</p>
            <h1 id="member-title">Bienvenue, {{ auth()->user()->name }}</h1>
            <p class="auth-intro">Votre compte est validé. Parcourez les fiches publiées ou suivez un parcours guidé pour avancer dans votre projet de data science.</p>
            <div class="member-actions">
                <a class="button button-primary" href="{{ route('parcours.index') }}">Lancer un parcours</a>
                @if (auth()->user()->hasRole('admin'))
                    <a class="button button-secondary" href="{{ url('/admin') }}"><i data-lucide="layout-dashboard" aria-hidden="true"></i> Tableau de bord</a>
                @endif
                <a class="button button-secondary" href="{{ route('fiches.index') }}">Explorer les fiches</a>
                <a class="button button-secondary" href="{{ route('projets.index') }}">Voir un projet complet</a>
                <a class="button button-secondary" href="{{ route('datasets.index') }}">Jeux de données</a>
                <a class="button button-secondary" href="{{ route('glossary.index') }}">Explorer le glossaire</a>
                <a class="button button-secondary" href="{{ route('contributions.create') }}">Proposer une contribution</a>
                <a class="button button-secondary" href="{{ route('contributions.index') }}">Mes contributions</a>
                @if (auth()->user()->hasAnyRole(['admin', 'comite']))
                    <a class="button button-secondary" href="{{ route('committee.submissions.index') }}">Revue du comité</a>
                @endif
                <a class="button button-secondary" href="{{ route('account.data') }}">Mes données et mon compte</a>
            </div>
        </header>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <form class="member-search" method="GET" action="{{ route('search.index') }}" role="search">
            <label class="sr-only" for="member-search-input">Rechercher une fiche, un parcours ou un terme</label>
            <i data-lucide="search" aria-hidden="true"></i>
            <input id="member-search-input" type="search" name="q" placeholder="Par exemple : ACP en R, valeurs manquantes, randon forest…" autocomplete="off">
            <button class="button button-secondary" type="submit">Rechercher</button>
        </form>

        @foreach ([['featured', 'À la une', 'Sélection de l’équipe', $featuredFiches], ['recent', 'Fiches récemment vérifiées', 'Nouveautés', $recentFiches]] as [$key, $heading, $eyebrow, $list])
            @if ($list->isNotEmpty())
                <section class="member-fiche-strip" aria-labelledby="member-{{ $key }}-title">
                    <p class="eyebrow">{{ $eyebrow }}</p>
                    <h2 id="member-{{ $key }}-title">{{ $heading }}</h2>
                    <div class="fiche-grid">
                        @foreach ($list as $listedFiche)
                            <x-fiche-card :fiche="$listedFiche" />
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        <div class="member-dashboard-grid">
            <section class="member-dashboard-panel" aria-labelledby="favorite-fiches-title">
                <h2 id="favorite-fiches-title">Mes fiches favorites</h2>
                @if ($favorites->isEmpty())
                    <p class="empty-state">Ajoutez des fiches à vos favoris pour les retrouver rapidement ici.</p>
                @else
                    <ul class="member-record-list">
                        @foreach ($favorites as $fiche)
                            <li>
                                <a href="{{ route('fiches.show', $fiche) }}">{{ $fiche->title }}</a>
                                <form method="POST" action="{{ route('fiches.favorite', $fiche) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="favorited" value="0">
                                    <button class="text-button" type="submit">Retirer</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="member-dashboard-panel" aria-labelledby="reading-history-title">
                <div class="member-panel-heading">
                    <h2 id="reading-history-title">Récemment consultées</h2>
                    @if ($readingHistory->isNotEmpty())
                        <form method="POST" action="{{ route('account.reading-history.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-button" type="submit">Effacer l’historique</button>
                        </form>
                    @endif
                </div>
                @if ($readingHistory->isEmpty())
                    <p class="empty-state">Les fiches que vous consultez apparaîtront ici.</p>
                @else
                    <ul class="member-record-list">
                        @foreach ($readingHistory as $entry)
                            <li>
                                <a href="{{ route('fiches.show', $entry->fiche) }}">{{ $entry->fiche->title }}</a>
                                <span>{{ $entry->last_read_at->diffForHumans() }} · {{ $entry->views }} consultation(s)</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="member-dashboard-panel" aria-labelledby="saved-progress-title">
                <h2 id="saved-progress-title">Mes parcours</h2>
                @if ($progressions->isEmpty())
                    <p class="empty-state">Démarrez un parcours pour enregistrer vos étapes réalisées.</p>
                @else
                    <ul class="member-record-list">
                        @foreach ($progressions as $progression)
                            <li>
                                <a href="{{ route('parcours.show', $progression->parcours) }}">{{ $progression->parcours->title }}</a>
                                <span>{{ $progression->completedSteps->count() }} étape(s) cochée(s)</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <form class="member-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button button-secondary" type="submit">Se déconnecter</button>
        </form>
    </section>
@endsection
