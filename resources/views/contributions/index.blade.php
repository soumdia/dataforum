@extends('layouts.app')

@section('title', 'Mes contributions — Data Forum')

@section('content')
    <section class="container contribution-page" aria-labelledby="my-contributions-title">
        <header class="contribution-heading">
            <p class="eyebrow">Espace membre</p>
            <h1 id="my-contributions-title">Mes contributions</h1>
            <p>Suivez les propositions transmises au comité et prenez connaissance des demandes de correction.</p>
            <a class="button button-primary" href="{{ route('contributions.create') }}">Proposer une fiche</a>
        </header>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <div class="contribution-list">
            @forelse ($soumissions as $soumission)
                <article class="contribution-panel">
                    <p class="eyebrow">{{ $soumission->type === 'variante' ? 'Variante' : 'Nouvelle fiche' }} · {{ $soumission->submitted_at->format('d/m/Y') }}</p>
                    <h2><a href="{{ route('contributions.show', $soumission) }}">{{ $soumission->title ?? $soumission->targetFiche?->title ?? 'Fiche retirée' }}</a></h2>
                    <p><span class="submission-status status-{{ $soumission->status }}">{{ $soumission->status_label }}</span></p>
                    @if ($soumission->status === \App\Models\Soumission::STATUS_CORRECTIONS)
                        <a class="text-link" href="{{ route('contributions.edit', $soumission) }}">Apporter les corrections demandées</a>
                    @elseif ($soumission->publishedFiche)
                        <a class="text-link" href="{{ route('fiches.show', $soumission->publishedFiche) }}">Voir la fiche publiée</a>
                    @endif
                </article>
            @empty
                <div class="contribution-panel">
                    <h2>Aucune contribution pour le moment</h2>
                    <p>Vous pouvez proposer une nouvelle fiche ou compléter une méthode déjà publiée.</p>
                    <a class="text-link" href="{{ route('contributions.create') }}">Commencer une proposition</a>
                </div>
            @endforelse
        </div>

        {{ $soumissions->links() }}
    </section>
@endsection
