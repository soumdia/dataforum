@extends('layouts.app')

@section('title', 'Relecture éditoriale : '.$fiche->title)

@section('content')
    <section class="container contribution-page" aria-labelledby="editorial-review-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('committee.fiches.index', ['status' => $fiche->status]) }}">Revue éditoriale</a>
            <span aria-hidden="true">/</span>
            <span>{{ $fiche->title }}</span>
        </nav>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <header class="contribution-heading">
            <p class="eyebrow">{{ $fiche->status === 'publie' ? 'Publiée' : 'En attente de revue' }} · {{ $fiche->level_label }}</p>
            <h1 id="editorial-review-title">{{ $fiche->title }}</h1>
            <p>{{ $fiche->summary }}</p>
            @if ($fiche->status === 'brouillon')
                <a class="button button-secondary" href="{{ route('committee.fiches.edit', $fiche) }}">Modifier le brouillon</a>
            @endif
            @if ($fiche->reviewed_at)
                <p>Dernière publication le {{ $fiche->reviewed_at->format('d/m/Y à H:i') }}.</p>
            @endif
        </header>

        <article class="contribution-panel editorial-content">
            <h2>Contenu de la fiche</h2>
            <p><strong>Partie du programme :</strong> {{ $fiche->program_part }}</p>
            <h3>Principe</h3>
            <p>{{ $fiche->principle }}</p>

            <div class="editorial-review-columns">
                <section>
                    <h3>À utiliser quand</h3>
                    <ul>@foreach ($fiche->when_to_use as $item)<li>{{ $item }}</li>@endforeach</ul>
                </section>
                <section>
                    <h3>À éviter quand</h3>
                    <ul>@foreach ($fiche->when_to_avoid as $item)<li>{{ $item }}</li>@endforeach</ul>
                </section>
            </div>

            <h3>Lire les résultats</h3>
            <p>{{ $fiche->result_reading }}</p>
            @if ($fiche->report_sentence)
                <h3>Phrase type pour un rapport</h3>
                <p>{{ $fiche->report_sentence }}</p>
            @endif
            <h3>Erreurs fréquentes</h3>
            <ul>@foreach ($fiche->common_errors as $error)<li>{{ $error }}</li>@endforeach</ul>
            <h3>Notions associées</h3>
            <p>{{ $fiche->glossaryTerms->pluck('term')->implode(', ') ?: 'Aucune notion liée.' }}</p>
            <h3>Thèmes</h3>
            <p>{{ $fiche->taxonomies->pluck('name')->implode(', ') ?: 'Aucun thème associé.' }}</p>
        </article>

        @foreach ($fiche->variants as $variant)
            <article class="contribution-panel editorial-content">
                <p class="eyebrow">
                    Variante {{ strtoupper($variant->language) }}
                    · {{ implode(', ', $variant->libraries ?? []) }}
                </p>
                <h2>Code et versions</h2>
                <p><strong>Versions cibles :</strong> {{ implode(', ', $variant->target_versions ?? []) }}</p>
                <p><strong>Versions testées :</strong> {{ implode(', ', $variant->tested_versions ?? []) }}</p>
                <pre><code>{{ $variant->code }}</code></pre>

                <h3>Sortie observée</h3>
                <pre><code>{{ $variant->sample_output }}</code></pre>

                <h3>Explications par bloc</h3>
                @foreach ($variant->explanations as $explanation)
                    <section class="editorial-explanation">
                        <h4>{{ $explanation->title }} · lignes {{ $explanation->line_start }} à {{ $explanation->line_end }}</h4>
                        <p>{{ $explanation->explanation }}</p>
                    </section>
                @endforeach

                <h3>Paramètres expliqués</h3>
                <div class="editorial-parameter-list">
                    @foreach ($variant->parameters as $parameter)
                        <section>
                            <h4>{{ $parameter->name }}</h4>
                            <p>{{ $parameter->role }}</p>
                            <p><strong>Si on augmente :</strong> {{ $parameter->effect_if_increased }}</p>
                            <p><strong>Valeur de départ :</strong> {{ $parameter->starting_value ?: 'Non précisée' }}</p>
                        </section>
                    @endforeach
                </div>
            </article>
        @endforeach

        <section class="contribution-panel" aria-labelledby="revision-history-title">
            <h2 id="revision-history-title">Historique des révisions</h2>
            @forelse ($fiche->revisions as $revision)
                <article class="submission-comment">
                    <p class="eyebrow">
                        {{ $revision->reviewer_name }}
                        · {{ $revision->reviewed_at->format('d/m/Y à H:i') }}
                        · {{ $revision->decision_label }}
                    </p>
                    <p>{{ $revision->reason }}</p>
                    @if ($revision->checklist)
                        <ul>
                            @foreach ($revision->checklist as $key => $checked)
                                @if ($checked)
                                    <li>{{ match ($key) {
                                        'code' => 'Code et sorties vérifiés avec les versions documentées',
                                        'pedagogy' => 'Explications, usages et paramètres relus',
                                        'limits' => 'Limites, erreurs fréquentes et interprétation vérifiées',
                                        'privacy' => 'Données publiques uniquement et absence de données sensibles confirmées',
                                        default => $key,
                                    } }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                    <details>
                        <summary>Afficher le contenu archivé avant cette décision</summary>
                        <pre><code>{{ json_encode($revision->content_snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    </details>
                </article>
            @empty
                <p>Aucune décision de revue n’a encore été enregistrée.</p>
            @endforelse
        </section>

        @if ($fiche->status === 'brouillon')
            <form class="contribution-panel review-form" method="POST" action="{{ route('committee.fiches.review', $fiche) }}" data-review-form data-review-reason-required="true">
                @csrf
                @method('PATCH')
                <h2>Décision éditoriale</h2>
                <label class="contribution-field">
                    <span>Décision</span>
                    <select name="decision" required data-review-decision>
                        <option value="valider" @selected(old('decision') === 'valider')>Valider et publier</option>
                        <option value="corrections" @selected(old('decision') === 'corrections')>Demander des corrections</option>
                    </select>
                </label>
                <fieldset class="editorial-checklist" data-review-checklist>
                    <legend>À confirmer avant publication</legend>
                    <label><input type="checkbox" name="checks[code]" value="1" @checked(old('checks.code'))> Le code et les sorties ont été contrôlés avec les versions documentées.</label>
                    <label><input type="checkbox" name="checks[pedagogy]" value="1" @checked(old('checks.pedagogy'))> Les explications, les usages et les paramètres sont pédagogiques et cohérents.</label>
                    <label><input type="checkbox" name="checks[limits]" value="1" @checked(old('checks.limits'))> Les limites, les erreurs fréquentes et l’interprétation des résultats sont explicites.</label>
                    <label><input type="checkbox" name="checks[privacy]" value="1" @checked(old('checks.privacy'))> Les exemples utilisent des données publiques et ne contiennent aucune donnée sensible.</label>
                </fieldset>
                <label class="contribution-field">
                    <span>Motif de la décision (obligatoire)</span>
                    <textarea name="reason" rows="5" minlength="10" maxlength="5000" required data-review-comment>{{ old('reason') }}</textarea>
                </label>
                @if ($errors->any())
                    <div class="contribution-error" role="alert">
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <button class="button button-primary" type="submit">Enregistrer la décision</button>
            </form>
        @else
            <p class="status-banner" role="status">Cette fiche est publiée. Son historique reste consultable en lecture seule.</p>
        @endif
    </section>
@endsection
