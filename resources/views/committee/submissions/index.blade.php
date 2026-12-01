@extends('layouts.app')

@section('title', 'Revue des contributions — Data Forum')

@section('content')
    <section class="container contribution-page" aria-labelledby="committee-submissions-title">
        <header class="contribution-heading">
            <p class="eyebrow">Espace de revue</p>
            <h1 id="committee-submissions-title">Contributions à examiner</h1>
            <p>Les propositions restent privées jusqu’à leur validation par un membre du comité ou un administrateur.</p>
        </header>

        @include('committee.partials.nav')

        <nav class="submission-filters" aria-label="Filtrer les contributions">
            <a href="{{ route('committee.submissions.index') }}" @class(['is-active' => ! $status])>Toutes</a>
            @foreach ($statuses as $filterStatus)
                <a href="{{ route('committee.submissions.index', ['status' => $filterStatus]) }}" @class(['is-active' => $status === $filterStatus])>
                    {{ match ($filterStatus) {
                        'en_attente' => 'En attente',
                        'a_corriger' => 'Corrections demandées',
                        'publiee' => 'Publiées',
                        'refusee' => 'Refusées',
                        default => $filterStatus,
                    } }}
                </a>
            @endforeach
            @if ($myDomainIds !== [])
                <a href="{{ route('committee.submissions.index', array_filter(['status' => $status, 'mon_domaine' => $onlyMine ? null : 1])) }}" @class(['is-active' => $onlyMine]) aria-pressed="{{ $onlyMine ? 'true' : 'false' }}">Mon domaine</a>
            @endif
        </nav>

        @if ($myDomainIds !== [])
            <p class="form-hint">Les contributions de vos domaines de relecture apparaissent en premier.</p>
        @endif

        <div class="contribution-list">
            @forelse ($soumissions as $soumission)
                <article class="contribution-panel">
                    <p class="eyebrow">{{ $soumission->type === 'variante' ? 'Variante' : 'Nouvelle fiche' }} · {{ $soumission->submitted_at->format('d/m/Y H:i') }}@if ($soumission->domain) · {{ $soumission->domain->name }}@endif</p>
                    @if ($soumission->domain_taxonomy_id && in_array($soumission->domain_taxonomy_id, $myDomainIds, true))
                        <x-ui.badge variant="success">Votre domaine</x-ui.badge>
                    @endif
                    <h2><a href="{{ route('committee.submissions.show', $soumission) }}">{{ $soumission->title ?? $soumission->targetFiche?->title ?? 'Fiche retirée' }}</a></h2>
                    <p>Proposée par {{ $soumission->author->name }} · <span class="submission-status status-{{ $soumission->status }}">{{ $soumission->status_label }}</span></p>
                    <a class="text-link" href="{{ route('committee.submissions.show', $soumission) }}">Ouvrir le dossier</a>
                </article>
            @empty
                <div class="contribution-panel"><p>Aucune contribution ne correspond à ce filtre.</p></div>
            @endforelse
        </div>

        {{ $soumissions->links() }}
    </section>
@endsection
