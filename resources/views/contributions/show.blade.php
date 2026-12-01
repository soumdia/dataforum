@extends('layouts.app')

@section('title', 'Suivi de contribution — Data Forum')

@section('content')
    @php($content = $soumission->content)
    <section class="container contribution-page" aria-labelledby="submission-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('contributions.index') }}">Mes contributions</a>
            <span aria-hidden="true">/</span>
            <span>Suivi</span>
        </nav>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <header class="contribution-heading">
            <p class="eyebrow">{{ $soumission->type === 'variante' ? 'Variante' : 'Nouvelle fiche' }} · Transmise le {{ $soumission->submitted_at->format('d/m/Y') }}</p>
            <h1 id="submission-title">{{ $soumission->title ?? $soumission->targetFiche?->title ?? 'Fiche retirée' }}</h1>
            <p><span class="submission-status status-{{ $soumission->status }}">{{ $soumission->status_label }}</span></p>
        </header>

        @if ($soumission->status === \App\Models\Soumission::STATUS_CORRECTIONS)
            <div class="contribution-panel">
                <h2>Le comité demande des corrections</h2>
                <p>Consultez les remarques ci-dessous, puis modifiez et renvoyez votre proposition.</p>
                <a class="button button-primary" href="{{ route('contributions.edit', $soumission) }}">Corriger ma contribution</a>
            </div>
        @elseif ($soumission->publishedFiche)
            <p class="status-banner" role="status">
                Votre contribution a été publiée :
                <a href="{{ route('fiches.show', $soumission->publishedFiche) }}">{{ $soumission->publishedFiche->title }}</a>
            </p>
        @endif

        <section class="contribution-panel">
            <h2>Contenu transmis</h2>
            @if ($soumission->type === 'nouvelle')
                <p><strong>Résumé :</strong> {{ $content['summary'] }}</p>
                <h3>Principe</h3>
                <p>{{ $content['principle'] }}</p>
                <h3>Quand l’utiliser</h3>
                <ul>@foreach ($content['when_to_use'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            @endif
            <h3>Exemple {{ $content['language'] }}</h3>
            <pre><code>{{ $content['code'] }}</code></pre>
            <p>{{ $content['explanation'] }}</p>
        </section>

        <section class="contribution-panel" aria-labelledby="submission-comments-title">
            <h2 id="submission-comments-title">Historique des retours</h2>
            @forelse ($soumission->comments as $comment)
                <article class="submission-comment">
                    <p class="eyebrow">
                        {{ $comment->author?->name ?? 'Compte supprimé' }}
                        @if ($comment->decision)
                            · {{ ['valider' => 'Validation', 'corrections' => 'Corrections demandées', 'refuser' => 'Refus'][ $comment->decision ] ?? 'Commentaire' }}
                        @endif
                        · {{ $comment->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p>{{ $comment->body }}</p>
                </article>
            @empty
                <p>Aucun commentaire pour le moment.</p>
            @endforelse
        </section>
    </section>
@endsection
