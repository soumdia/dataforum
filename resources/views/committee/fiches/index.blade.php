@extends('layouts.app')

@section('title', 'Revue éditoriale — Data Forum')

@section('content')
    <section class="container contribution-page" aria-labelledby="committee-fiches-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span>Revue éditoriale</span>
        </nav>

        <header class="contribution-heading">
            <p class="eyebrow">Espace du comité</p>
            <h1 id="committee-fiches-title">Revue éditoriale des fiches</h1>
            <p>Consultez les versions Python et R, les explications, les sorties et les critères de publication avant toute décision.</p>
        </header>

        @include('committee.partials.nav')

        <nav class="submission-filters" aria-label="Filtrer les fiches">
            <a href="{{ route('committee.fiches.index', ['status' => 'brouillon']) }}" @class(['is-active' => $status === 'brouillon'])>À examiner</a>
            <a href="{{ route('committee.fiches.index', ['status' => 'publie']) }}" @class(['is-active' => $status === 'publie'])>Publiées et historisées</a>
        </nav>

        <form class="queue-filters" method="GET" action="{{ route('committee.fiches.index') }}" role="search" aria-label="Filtrer la file de revue">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="contribution-field">
                <span>Titre ou identifiant</span>
                <input type="search" name="q" value="{{ $search }}" maxlength="120" placeholder="Par exemple : ANOVA">
            </label>
            <label class="contribution-field">
                <span>Partie du programme</span>
                <select name="partie">
                    <option value="">Toutes les parties</option>
                    @foreach ($parts as $programPart)
                        <option value="{{ $programPart }}" @selected($part === $programPart)>{{ $programPart }}</option>
                    @endforeach
                </select>
            </label>
            <div class="member-actions">
                <button class="button button-secondary" type="submit">Filtrer</button>
                @if ($search !== '' || $part)
                    <a class="button button-quiet" href="{{ route('committee.fiches.index', ['status' => $status]) }}">Effacer</a>
                @endif
            </div>
            <p class="form-hint">{{ $fiches->total() }} {{ $fiches->total() > 1 ? 'fiches' : 'fiche' }} dans cette vue.</p>
        </form>

        <div class="contribution-list">
            @forelse ($fiches as $fiche)
                <article class="contribution-panel">
                    <p class="eyebrow">
                        {{ $fiche->status === 'publie' ? 'Publiée' : 'Brouillon' }}
                        · {{ $fiche->variants->pluck('language')->map(fn ($language) => strtoupper($language))->implode(' · ') }}
                    </p>
                    <h2><a href="{{ route('committee.fiches.show', $fiche) }}">{{ $fiche->title }}</a></h2>
                    @if ($fiche->in_my_domain ?? false)
                        <x-ui.badge variant="success">Votre domaine</x-ui.badge>
                    @endif
                    <p>{{ $fiche->summary }}</p>
                    @if ($fiche->latestRevision)
                        <p class="review-history-summary">
                            Dernière revue par {{ $fiche->latestRevision->reviewer_name }}
                            · {{ $fiche->latestRevision->reviewed_at->format('d/m/Y à H:i') }}
                            · {{ $fiche->latestRevision->decision_label }}
                        </p>
                        <p>{{ $fiche->latestRevision->reason }}</p>
                    @endif
                    <a class="text-link" href="{{ route('committee.fiches.show', $fiche) }}">
                        {{ $fiche->status === 'publie' ? 'Consulter la fiche et son historique' : 'Examiner la fiche' }}
                    </a>
                </article>
            @empty
                <div class="contribution-panel">
                    <p>{{ $status === 'publie' ? 'Aucune fiche publiée avec historique.' : 'Aucune fiche en attente de revue.' }}</p>
                </div>
            @endforelse
        </div>

        {{ $fiches->links() }}
    </section>
@endsection
