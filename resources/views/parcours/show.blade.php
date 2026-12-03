@extends('layouts.app')

@section('title', $parcours->title.' | Parcours Data Forum')
@section('description', $parcours->summary)

@section('content')
    @php
        $completedCount = count($completedStepIds);
        $totalSteps = $steps->count();
        $progressPercent = $totalSteps > 0 ? (int) round($completedCount / $totalSteps * 100) : 0;
        $selectedMetric = collect($parcours->metrics)->firstWhere('key', $progression->answers['priority']);
    @endphp
    <section class="container methodology-page" aria-labelledby="methodology-result-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('parcours.index') }}">Parcours guidé</a>
            <span aria-hidden="true">/</span>
            <span>{{ $parcours->title }}</span>
        </nav>

        <header class="methodology-result-heading">
            <p class="eyebrow">Votre parcours · {{ $completedCount }} étape(s) sur {{ $totalSteps }}</p>
            <h1 id="methodology-result-title">{{ $parcours->title }}</h1>
            <p>{{ $parcours->summary }}</p>
            <progress max="{{ max($totalSteps, 1) }}" value="{{ $completedCount }}" aria-label="Progression du parcours"></progress>
            @if ($progression->completed_at)
                <p class="methodology-complete" role="status">Parcours terminé, progression enregistrée.</p>
            @endif
        </header>

        @if (session('status'))
            <p class="methodology-status" role="status">{{ session('status') }}</p>
        @endif

        <aside class="methodology-guidance">
            <h2>À propos de votre réponse sur les étiquettes</h2>
            <p>{{ $labelsGuidance }}</p>
            <p><strong>Priorité choisie :</strong> {{ $priority }}</p>
        </aside>

        <div class="methodology-recommendations">
            <section class="recommendation-card" aria-labelledby="recommended-models-title">
                <p class="eyebrow">Points de départ</p>
                <h2 id="recommended-models-title">Modèles à comparer</h2>
                <ul class="recommendation-list">
                    @foreach ($parcours->models as $model)
                        <li>
                            <strong>{{ $model['name'] }}</strong>
                            <span>{{ $model['reason'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="recommendation-card" aria-labelledby="recommended-metrics-title">
                <p class="eyebrow">Évaluation</p>
                <h2 id="recommended-metrics-title">Métriques utiles</h2>
                <ul class="recommendation-list">
                    @foreach ($parcours->metrics as $metric)
                        <li @class(['metric-selected' => $selectedMetric && $metric['key'] === $selectedMetric['key']])>
                            <strong>{{ $metric['name'] }}</strong>
                            <span>{{ $metric['description'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="form-hint">La métrique mise en avant correspond à la priorité choisie ; aucune mesure ne suffit à elle seule.</p>
            </section>
        </div>

        <section class="methodology-steps" aria-labelledby="methodology-steps-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Votre feuille de route</p>
                    <h2 id="methodology-steps-title">Étapes à suivre</h2>
                </div>
            </div>
            <ol class="methodology-step-list">
                @foreach ($steps as $step)
                    @php $isComplete = in_array($step->id, $completedStepIds, true); @endphp
                    <li @class(['methodology-step', 'is-complete' => $isComplete])>
                        <div class="methodology-step-number" aria-hidden="true">{{ str_pad((string) $step->position, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="methodology-step-content">
                            <h3>{{ $step->title }}</h3>
                            <p>{{ $step->description }}</p>
                            @if ($step->fiche?->status === 'publie')
                                <a class="text-link" href="{{ route('fiches.show', $step->fiche) }}">Lire la fiche « {{ $step->fiche->title }} »</a>
                            @elseif ($step->fiche)
                                <p class="form-hint">La fiche associée est en cours de préparation.</p>
                            @endif
                            <form method="POST" action="{{ route('parcours.steps.update', [$parcours->slug, $step->id]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="completed" value="{{ $isComplete ? '0' : '1' }}">
                                <button class="button {{ $isComplete ? 'button-secondary' : 'button-primary' }}" type="submit">
                                    {{ $isComplete ? 'Annuler cette étape' : 'Marquer comme réalisée' }}
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        @if ($projet)
            <section class="project-dataset-card" aria-labelledby="parcours-projet-title">
                <div>
                    <p class="sidebar-title">Voir la démarche appliquée</p>
                    <h2 id="parcours-projet-title" class="project-subtitle">{{ $projet->title }}</h2>
                    <p>Ce projet complet suit les mêmes étapes, du fichier <code>{{ $projet->dataset }}</code> jusqu’à la conclusion, avec le code Python et R exécuté.</p>
                </div>
                <a class="button button-secondary" href="{{ route('projets.show', $projet) }}">Ouvrir le projet</a>
            </section>
        @endif

        @php
            $checklist = collect([$parcours->title, ''])
                ->push('Modèles à comparer :')
                ->merge(collect($parcours->models)->map(fn ($model) => '- '.$model['name'].' : '.$model['reason']))
                ->push('')
                ->push('Métriques utiles :')
                ->merge(collect($parcours->metrics)->map(fn ($metric) => '- '.$metric['name'].' : '.$metric['description']))
                ->push('')
                ->push('Étapes :')
                ->merge($steps->map(fn ($step) => (in_array($step->id, $completedStepIds, true) ? '[x] ' : '[ ] ').$step->position.'. '.$step->title.' : '.$step->description))
                ->implode("\n");
        @endphp
        <section class="checklist-export" aria-labelledby="checklist-export-title">
            <h2 id="checklist-export-title">Garder la checklist</h2>
            <p>Imprimez ce parcours ou collez-le dans votre rapport : les étapes déjà réalisées sont cochées.</p>
            <div class="member-actions">
                <button class="button button-secondary" type="button" data-print-page><i data-lucide="printer" aria-hidden="true"></i> Imprimer</button>
                <button class="button button-secondary" type="button" data-copy-text="{{ $checklist }}"><i data-lucide="clipboard-copy" aria-hidden="true"></i> Copier la checklist</button>
            </div>
            <p class="copy-status" data-copy-text-status role="status" aria-live="polite"></p>
        </section>

        <a class="text-link" href="{{ route('parcours.index') }}">Recommencer avec un autre objectif</a>
    </section>
@endsection
