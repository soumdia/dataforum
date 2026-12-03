@extends('layouts.app')

@section('title', 'J’ai un dataset : parcours guidé | Data Forum')
@section('description', 'Répondez à trois questions pour obtenir un parcours de data science adapté à votre objectif.')

@section('content')
    @php
        $startQuestion = $errors->has('problem_type') ? 0 : ($errors->has('labels_known') ? 1 : ($errors->has('priority') ? 2 : 0));
    @endphp
    <section class="container methodology-page" aria-labelledby="methodology-title">
        <div class="page-heading">
            <p class="eyebrow">Méthodologie guidée</p>
            <h1 id="methodology-title">J’ai un dataset. Qu’est-ce que je fais ?</h1>
            <p>Trois questions pour choisir une démarche, comparer des modèles et savoir comment évaluer les résultats.</p>
        </div>

        <div class="methodology-layout">
            <form
                class="methodology-card"
                method="POST"
                action="{{ route('parcours.store') }}"
                data-methodology-wizard
                data-start-question="{{ $startQuestion }}"
                data-priority-options="{{ json_encode($priorityOptions, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                data-selected-priority="{{ old('priority', '') }}"
            >
                @csrf
                <div class="methodology-progress">
                    <span data-question-status>Question 1 sur 3</span>
                    <progress max="3" value="{{ $startQuestion + 1 }}" data-question-progress aria-label="Progression des questions"></progress>
                </div>

                <fieldset class="methodology-question" data-wizard-question="0">
                    <legend>1. Quel résultat cherchez-vous ?</legend>
                    <p class="form-hint">Choisissez l’objectif qui décrit le mieux votre question métier.</p>
                    <div class="methodology-choices">
                        @foreach ($parcours as $path)
                            <label class="methodology-choice">
                                <input
                                    type="radio"
                                    name="problem_type"
                                    value="{{ $path->problem_type }}"
                                    @checked(old('problem_type', $selectedObjective) === $path->problem_type)
                                    required
                                >
                                <span>
                                    <strong>{{ $path->title }}</strong>
                                    <small>{{ $path->summary }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('problem_type')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="methodology-question" data-wizard-question="1">
                    <legend>2. Avez-vous des exemples étiquetés ou une cible connue ?</legend>
                    <p class="form-hint">Une cible est la valeur que le modèle doit apprendre à prédire.</p>
                    <div class="methodology-choices methodology-choices-compact">
                        @foreach (['oui' => 'Oui', 'non' => 'Non', 'inconnu' => 'Je ne sais pas'] as $value => $label)
                            <label class="methodology-choice">
                                <input type="radio" name="labels_known" value="{{ $value }}" @checked(old('labels_known') === $value) required>
                                <span><strong>{{ $label }}</strong></span>
                            </label>
                        @endforeach
                    </div>
                    @error('labels_known')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="methodology-question" data-wizard-question="2">
                    <legend>3. Quel critère compte le plus pour vous ?</legend>
                    <p class="form-hint">Le bon critère dépend de l’usage et du coût des erreurs.</p>
                    <label class="methodology-field">
                        <span>Priorité d’évaluation</span>
                        <select name="priority" data-priority-select required>
                            <option value="">Choisir un critère</option>
                            @foreach ($priorityOptions as $problemType => $options)
                                <optgroup label="{{ $parcours->firstWhere('problem_type', $problemType)?->title ?? $problemType }}">
                                    @foreach ($options as $value => $label)
                                        <option value="{{ $value }}" data-problem-type="{{ $problemType }}" @selected(old('priority') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    @error('priority')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="methodology-form-actions">
                    <button class="button button-secondary" type="button" data-question-back hidden>Précédent</button>
                    <button class="button button-secondary" type="button" data-question-next hidden>Continuer</button>
                    <button class="button button-primary" type="submit" data-question-submit>Voir mon parcours</button>
                </div>
                <noscript><p class="form-hint">Remplissez les trois questions puis affichez le parcours.</p></noscript>
            </form>

            <aside class="methodology-aside">
                <p class="eyebrow">À garder en tête</p>
                <h2>Un modèle ne remplace pas la question métier</h2>
                <p>Le parcours donne un point de départ. Vérifiez les données, comparez à une référence simple et interprétez les résultats dans leur contexte.</p>
                <a class="text-link" href="{{ route('fiches.index') }}">Voir les fiches publiées</a>
            </aside>
        </div>

        <section class="methodology-paths" aria-labelledby="path-options-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Quatre objectifs</p>
                    <h2 id="path-options-title">Choisir un parcours directement</h2>
                </div>
            </div>
            <div class="card-grid">
                @foreach ($parcours as $path)
                    <a class="topic-card" href="{{ route('parcours.index', ['objectif' => $path->problem_type]) }}">
                        <span class="topic-icon"><i data-lucide="{{ $path->problem_type === 'anomaly' ? 'alert-triangle' : ($path->problem_type === 'clustering' ? 'git-branch' : 'bar-chart-3') }}" aria-hidden="true"></i></span>
                        <h3>{{ $path->title }}</h3>
                        <p>{{ $path->summary }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </section>
@endsection
