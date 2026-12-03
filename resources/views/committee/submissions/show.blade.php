@extends('layouts.app')

@php($content = $soumission->content)

@section('title', 'Relecture d’une contribution | Data Forum')

@section('content')
    <section class="container contribution-page" aria-labelledby="review-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('committee.submissions.index') }}">Revue des contributions</a>
            <span aria-hidden="true">/</span>
            <span>Dossier #{{ $soumission->id }}</span>
        </nav>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <header class="contribution-heading">
            <p class="eyebrow">{{ $soumission->type === 'variante' ? 'Proposition de variante' : 'Nouvelle fiche' }} · {{ $soumission->status_label }}</p>
            <h1 id="review-title">{{ $soumission->title ?? $soumission->targetFiche?->title ?? 'Fiche retirée' }}</h1>
            <p>Soumise par {{ $soumission->author->name }} le {{ $soumission->submitted_at->format('d/m/Y à H:i') }}.</p>
        </header>

        <section class="contribution-panel">
            @if ($soumission->type === 'nouvelle')
                <h2>Fiche proposée</h2>
                <p><strong>Résumé :</strong> {{ $content['summary'] }}</p>
                <h3>Principe</h3><p>{{ $content['principle'] }}</p>
                <h3>Quand l’utiliser</h3><ul>@foreach ($content['when_to_use'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                <h3>Quand l’éviter</h3><ul>@foreach ($content['when_to_avoid'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                <h3>Lire les résultats</h3><p>{{ $content['result_reading'] }}</p>
                <h3>Erreurs fréquentes</h3><ul>@foreach ($content['common_errors'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            @else
                <h2>Fiche complétée</h2>
                @if ($soumission->targetFiche)
                    <a class="text-link" href="{{ route('fiches.show', $soumission->targetFiche) }}">{{ $soumission->targetFiche->title }}</a>
                @endif
            @endif

            <h3>Exemple {{ $content['language'] }}</h3>
            <p><strong>Bibliothèques :</strong> {{ implode(', ', $content['libraries'] ?? []) }}</p>
            <pre><code>{{ $content['code'] }}</code></pre>
            <h3>Explication</h3><p>{{ $content['explanation'] }}</p>
            @if (! empty($content['parameters']))
                <h3>Paramètres</h3>
                <ul>@foreach ($content['parameters'] as $parameter)<li><strong>{{ $parameter['name'] }}</strong> : {{ $parameter['role'] }} {{ $parameter['effect_if_increased'] }} @if ($parameter['starting_value']) (valeur initiale : {{ $parameter['starting_value'] }}) @endif</li>@endforeach</ul>
            @endif
            @if (! empty($content['sample_output']))
                <h3>Sortie attendue</h3><pre><code>{{ $content['sample_output'] }}</code></pre>
            @endif
        </section>

        <section class="contribution-panel" aria-labelledby="review-comments-title">
            <h2 id="review-comments-title">Historique des retours</h2>
            @forelse ($soumission->comments as $comment)
                <article class="submission-comment">
                    <p class="eyebrow">{{ $comment->author?->name ?? 'Compte supprimé' }} · {{ $comment->created_at->format('d/m/Y H:i') }}</p>
                    <p>{{ $comment->body }}</p>
                </article>
            @empty
                <p>Aucun commentaire précédent.</p>
            @endforelse
        </section>

        @if ($soumission->author_id === auth()->id())
            <p class="contribution-error" role="status">Vous êtes l’auteur de cette proposition et ne pouvez pas la valider vous-même.</p>
        @elseif (in_array($soumission->status, [\App\Models\Soumission::STATUS_PENDING, \App\Models\Soumission::STATUS_CORRECTIONS], true))
            <form class="contribution-panel review-form" method="POST" action="{{ route('committee.submissions.review', $soumission) }}" data-review-form>
                @csrf
                @method('PATCH')
                <h2>Décision de revue</h2>
                <label class="contribution-field">
                    <span>Décision</span>
                    <select name="decision" required data-review-decision>
                        <option value="valider" @selected(old('decision') === 'valider')>Valider et publier</option>
                        <option value="corrections" @selected(old('decision') === 'corrections')>Demander des corrections</option>
                        <option value="refuser" @selected(old('decision') === 'refuser')>Refuser</option>
                    </select>
                </label>
                <label class="contribution-field">
                    <span>Commentaire (obligatoire pour une demande de corrections ou un refus)</span>
                    <textarea name="comment" rows="5" minlength="10" maxlength="5000" data-review-comment>{{ old('comment') }}</textarea>
                </label>
                @if ($errors->any())
                    <div class="contribution-error" role="alert">
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <button class="button button-primary" type="submit">Enregistrer la décision</button>
            </form>
        @endif
    </section>
@endsection
