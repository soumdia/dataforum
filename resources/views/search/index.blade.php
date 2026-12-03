@extends('layouts.app')

@section('title', 'Recherche | Data Forum')
@section('description', 'Rechercher des fiches de data science par méthode, outil, étape ou niveau.')

@section('content')
    <section class="container search-page" aria-labelledby="search-title">
        <div class="page-heading">
            <p class="eyebrow">Bibliothèque de méthodes</p>
            <h1 id="search-title">Recherche</h1>
            <p>Explorez les fiches publiées par méthode, langage, outil et niveau.</p>
        </div>

        <form class="search-filters" method="GET" action="{{ route('search.index') }}">
            <label>
                <span>Recherche</span>
                <input type="search" name="q" value="{{ $query }}" minlength="2" maxlength="120" required>
            </label>
            <label>
                <span>Langage</span>
                <select name="language">
                    <option value="">Tous</option>
                    <option value="python" @selected(($filters['language'] ?? '') === 'python')>Python</option>
                    <option value="r" @selected(($filters['language'] ?? '') === 'r')>R</option>
                </select>
            </label>
            <label>
                <span>Bibliothèque</span>
                <select name="library">
                    <option value="">Toutes</option>
                    @foreach ($libraries as $library)
                        <option value="{{ $library }}" @selected(($filters['library'] ?? '') === $library)>{{ $library }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Étape</span>
                <select name="step">
                    <option value="">Toutes</option>
                    @foreach ($steps as $step)
                        <option value="{{ $step->slug }}" @selected(($filters['step'] ?? '') === $step->slug)>{{ $step->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Objectif</span>
                <select name="objective">
                    <option value="">Tous</option>
                    @foreach ($objectives as $objective)
                        <option value="{{ $objective->slug }}" @selected(($filters['objective'] ?? '') === $objective->slug)>{{ $objective->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Niveau</span>
                <select name="level">
                    <option value="">Tous</option>
                    <option value="debutant" @selected(($filters['level'] ?? '') === 'debutant')>Débutant</option>
                    <option value="intermediaire" @selected(($filters['level'] ?? '') === 'intermediaire')>Intermédiaire</option>
                    <option value="avance" @selected(($filters['level'] ?? '') === 'avance')>Avancé</option>
                </select>
            </label>
            <label>
                <span>Relecture</span>
                <select name="verified">
                    <option value="">Toutes</option>
                    <option value="1" @selected(($filters['verified'] ?? '') === '1')>Vérifiées</option>
                    <option value="0" @selected(($filters['verified'] ?? '') === '0')>Non vérifiées</option>
                </select>
            </label>
            <button class="button button-primary" type="submit">Rechercher</button>
        </form>

        @php($hasResults = $fiches->isNotEmpty() || $glossaryTerms->isNotEmpty() || $parcours->isNotEmpty() || $projets->isNotEmpty())

        @if ($query === '')
            <div class="empty-state">
                <h2>Commencez votre recherche</h2>
                <p>Saisissez au moins deux caractères pour trouver une fiche, un parcours ou un terme du glossaire.</p>
            </div>
        @elseif (! $hasResults)
            <div class="empty-state search-empty">
                <h2>Aucun résultat pour « {{ $query }} »</h2>
                @if ($didYouMean !== [])
                    <p class="did-you-mean">
                        Vouliez-vous dire
                        @foreach ($didYouMean as $suggestion)
                            <a class="text-link" href="{{ route('search.index', ['q' => $suggestion]) }}">« {{ $suggestion }} »</a>@if (! $loop->last) ou @endif
                        @endforeach
                        ?
                    </p>
                @else
                    <p>Essayez un terme plus général, un synonyme (par exemple « ACP » ou « PCA »), ou retirez certains filtres.</p>
                @endif
                <div class="member-actions">
                    <a class="button button-secondary" href="{{ route('parcours.index') }}">J’ai un dataset : lancer le guide</a>
                    <a class="button button-secondary" href="{{ route('categories.index') }}">Parcourir les catégories</a>
                    <a class="button button-quiet" href="{{ route('contributions.create', ['titre' => $query]) }}">Proposer la fiche « {{ \Illuminate\Support\Str::limit($query, 40) }} »</a>
                </div>
            </div>
            @if ($relatedFiches->isNotEmpty())
                <section class="search-group" aria-labelledby="search-related-title">
                    <h2 id="search-related-title">Des fiches qui pourraient vous aider</h2>
                    <div class="fiche-grid">
                        @foreach ($relatedFiches as $relatedFiche)
                            <x-fiche-card :fiche="$relatedFiche" />
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            @if ($didYouMean !== [])
                <p class="did-you-mean">
                    Aucune fiche ne correspond exactement. Vouliez-vous dire
                    @foreach ($didYouMean as $suggestion)
                        <a class="text-link" href="{{ route('search.index', ['q' => $suggestion]) }}">« {{ $suggestion }} »</a>@if (! $loop->last) ou @endif
                    @endforeach
                    ?
                </p>
            @endif
            <p class="search-result-count" role="status">
                {{ $fiches->count() }} fiche(s), {{ $parcours->count() }} parcours, {{ $projets->count() }} projet(s) et {{ $glossaryTerms->count() }} terme(s) du glossaire trouvés.
            </p>

            @if ($fiches->isNotEmpty())
                <section class="search-group" aria-labelledby="search-fiches-title">
                    <h2 id="search-fiches-title">Fiches</h2>
                    <div class="fiche-grid">
                        @foreach ($fiches as $fiche)
                            <article class="fiche-card">
                                <div class="fiche-card-topline">
                                    <span class="fiche-level">{{ $fiche->level_label }}</span>
                                    @if ($fiche->reviewed_at)
                                        <span class="fiche-verified">Vérifiée</span>
                                    @endif
                                </div>
                                <h3><a href="{{ route('fiches.show', $fiche) }}">{{ $fiche->title }}</a></h3>
                                <p>{{ $fiche->summary }}</p>
                                <div class="taxonomy-list" aria-label="Thèmes">
                                    @foreach ($fiche->taxonomies->take(3) as $taxonomy)
                                        <span>{{ $taxonomy->name }}</span>
                                    @endforeach
                                </div>
                                <a class="text-link" href="{{ route('fiches.show', $fiche) }}">Lire la fiche</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($parcours->isNotEmpty())
                <section class="search-group" aria-labelledby="search-parcours-title">
                    <h2 id="search-parcours-title">Parcours</h2>
                    <div class="fiche-grid">
                        @foreach ($parcours as $item)
                            <article class="fiche-card">
                                <h3><a href="{{ route('parcours.show', $item) }}">{{ $item->title }}</a></h3>
                                <p>{{ $item->summary }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($projets->isNotEmpty())
                <section class="search-group" aria-labelledby="search-projets-title">
                    <h2 id="search-projets-title">Projets complets</h2>
                    <div class="fiche-grid">
                        @foreach ($projets as $item)
                            <article class="fiche-card">
                                <h3><a href="{{ route('projets.show', $item) }}">{{ $item->title }}</a></h3>
                                <p>{{ $item->summary }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($glossaryTerms->isNotEmpty())
                <section class="search-group" aria-labelledby="search-glossary-title">
                    <h2 id="search-glossary-title">Glossaire</h2>
                    <div class="fiche-grid">
                        @foreach ($glossaryTerms as $term)
                            <article class="fiche-card">
                                <h3><a href="{{ route('glossary.show', $term) }}">{{ $term->term }}</a></h3>
                                <p>{{ $term->definition }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </section>
@endsection
