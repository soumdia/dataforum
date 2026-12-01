@extends('layouts.app')

@php
    $asLines = static fn (array|null $items): string => implode("\n", $items ?? []);
@endphp

@section('title', 'Modifier le brouillon — '.$fiche->title)

@section('content')
    <section class="container contribution-page" aria-labelledby="editorial-edit-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('committee.fiches.show', $fiche) }}">Revue éditoriale</a>
            <span aria-hidden="true">/</span>
            <span>Modifier le brouillon</span>
        </nav>

        <header class="contribution-heading">
            <p class="eyebrow">Correction éditoriale · brouillon non publié</p>
            <h1 id="editorial-edit-title">{{ $fiche->title }}</h1>
            <p>Les modifications créent un instantané de la version précédente. Elles ne publient pas la fiche ; une nouvelle revue reste nécessaire.</p>
        </header>

        @if ($errors->any())
            <div class="contribution-error" role="alert">
                <p>La modification n’a pas pu être enregistrée. Vérifiez les points suivants :</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="contribution-form editorial-edit-form" method="POST" action="{{ route('committee.fiches.update', $fiche) }}">
            @csrf
            @method('PATCH')

            <section class="contribution-panel">
                <h2>Contenu de la fiche</h2>
                <label class="contribution-field">
                    <span>Titre</span>
                    <input name="title" type="text" required minlength="5" maxlength="180" value="{{ old('title', $fiche->title) }}">
                </label>
                <label class="contribution-field">
                    <span>Résumé</span>
                    <textarea name="summary" rows="3" required minlength="20" maxlength="1200">{{ old('summary', $fiche->summary) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Principe</span>
                    <textarea name="principle" rows="5" required minlength="30" maxlength="8000">{{ old('principle', $fiche->principle) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Quand utiliser cette méthode ? (une idée par ligne)</span>
                    <textarea name="when_to_use" rows="4" required maxlength="3000">{{ old('when_to_use', $asLines($fiche->when_to_use ?? [])) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Quand l’éviter ? (une idée par ligne)</span>
                    <textarea name="when_to_avoid" rows="4" required maxlength="3000">{{ old('when_to_avoid', $asLines($fiche->when_to_avoid ?? [])) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Comment lire les résultats ?</span>
                    <textarea name="result_reading" rows="4" required minlength="20" maxlength="5000">{{ old('result_reading', $fiche->result_reading) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Phrase type pour un rapport (facultative)</span>
                    <textarea name="report_sentence" rows="2" maxlength="600">{{ old('report_sentence', $fiche->report_sentence) }}</textarea>
                </label>
                <label class="contribution-field">
                    <span>Erreurs fréquentes (une idée par ligne)</span>
                    <textarea name="common_errors" rows="4" required maxlength="3000">{{ old('common_errors', $asLines($fiche->common_errors ?? [])) }}</textarea>
                </label>
                <div class="editorial-review-columns">
                    <label class="contribution-field">
                        <span>Niveau</span>
                        <select name="level" required>
                            <option value="debutant" @selected(old('level', $fiche->level) === 'debutant')>Débutant</option>
                            <option value="intermediaire" @selected(old('level', $fiche->level) === 'intermediaire')>Intermédiaire</option>
                            <option value="avance" @selected(old('level', $fiche->level) === 'avance')>Avancé</option>
                        </select>
                    </label>
                    <label class="contribution-field">
                        <span>Partie du programme</span>
                        <input name="program_part" type="text" maxlength="120" value="{{ old('program_part', $fiche->program_part) }}">
                    </label>
                </div>
                <label class="contribution-field">
                    <span>Identifiant de l’illustration</span>
                    <input name="visualization" type="text" maxlength="40" value="{{ old('visualization', $fiche->visualization) }}">
                </label>
            </section>

            @foreach ($fiche->variants as $variantIndex => $variant)
                <section class="contribution-panel editorial-content">
                    <input type="hidden" name="variants[{{ $variantIndex }}][id]" value="{{ $variant->id }}">
                    <p class="eyebrow">Variante {{ strtoupper($variant->language) }}</p>
                    <h2>Code et versions</h2>
                    <label class="contribution-field">
                        <span>Bibliothèques (une par ligne)</span>
                        <textarea name="variants[{{ $variantIndex }}][libraries]" rows="2" required maxlength="1000">{{ old("variants.{$variantIndex}.libraries", $asLines($variant->libraries ?? [])) }}</textarea>
                    </label>
                    <div class="editorial-review-columns">
                        <label class="contribution-field">
                            <span>Versions cibles (une par ligne)</span>
                            <textarea name="variants[{{ $variantIndex }}][target_versions]" rows="2" maxlength="1000">{{ old("variants.{$variantIndex}.target_versions", $asLines($variant->target_versions ?? [])) }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Versions testées (une par ligne)</span>
                            <textarea name="variants[{{ $variantIndex }}][tested_versions]" rows="2" required maxlength="1000">{{ old("variants.{$variantIndex}.tested_versions", $asLines($variant->tested_versions ?? [])) }}</textarea>
                        </label>
                    </div>
                    <label class="contribution-field">
                        <span>Code reproductible</span>
                        <textarea class="code-input" name="variants[{{ $variantIndex }}][code]" rows="18" required minlength="5" maxlength="30000" spellcheck="false">{{ old("variants.{$variantIndex}.code", $variant->code) }}</textarea>
                    </label>
                    <label class="contribution-field">
                        <span>Sortie observée (facultative)</span>
                        <textarea name="variants[{{ $variantIndex }}][sample_output]" rows="5" maxlength="10000">{{ old("variants.{$variantIndex}.sample_output", $variant->sample_output) }}</textarea>
                    </label>

                    <h3>Explications par bloc</h3>
                    @foreach ($variant->explanations as $explanationIndex => $explanation)
                        <fieldset class="editorial-child-fieldset">
                            <legend>Bloc {{ $explanationIndex + 1 }}</legend>
                            <input type="hidden" name="variants[{{ $variantIndex }}][explanations][{{ $explanationIndex }}][id]" value="{{ $explanation->id }}">
                            <label class="contribution-field">
                                <span>Titre</span>
                                <input name="variants[{{ $variantIndex }}][explanations][{{ $explanationIndex }}][title]" type="text" required minlength="3" maxlength="180" value="{{ old("variants.{$variantIndex}.explanations.{$explanationIndex}.title", $explanation->title) }}">
                            </label>
                            <label class="contribution-field">
                                <span>Explication</span>
                                <textarea name="variants[{{ $variantIndex }}][explanations][{{ $explanationIndex }}][explanation]" rows="3" required minlength="10" maxlength="5000">{{ old("variants.{$variantIndex}.explanations.{$explanationIndex}.explanation", $explanation->explanation) }}</textarea>
                            </label>
                            <div class="editorial-review-columns">
                                <label class="contribution-field">
                                    <span>Première ligne</span>
                                    <input name="variants[{{ $variantIndex }}][explanations][{{ $explanationIndex }}][line_start]" type="number" min="1" required value="{{ old("variants.{$variantIndex}.explanations.{$explanationIndex}.line_start", $explanation->line_start) }}">
                                </label>
                                <label class="contribution-field">
                                    <span>Dernière ligne</span>
                                    <input name="variants[{{ $variantIndex }}][explanations][{{ $explanationIndex }}][line_end]" type="number" min="1" required value="{{ old("variants.{$variantIndex}.explanations.{$explanationIndex}.line_end", $explanation->line_end) }}">
                                </label>
                            </div>
                        </fieldset>
                    @endforeach

                    <h3>Paramètres expliqués</h3>
                    @foreach ($variant->parameters as $parameterIndex => $parameter)
                        <fieldset class="editorial-child-fieldset">
                            <legend>{{ $parameter->name }}</legend>
                            <input type="hidden" name="variants[{{ $variantIndex }}][parameters][{{ $parameterIndex }}][id]" value="{{ $parameter->id }}">
                            <label class="contribution-field">
                                <span>Nom du paramètre</span>
                                <input name="variants[{{ $variantIndex }}][parameters][{{ $parameterIndex }}][name]" type="text" required maxlength="255" value="{{ old("variants.{$variantIndex}.parameters.{$parameterIndex}.name", $parameter->name) }}">
                            </label>
                            <label class="contribution-field">
                                <span>Rôle</span>
                                <textarea name="variants[{{ $variantIndex }}][parameters][{{ $parameterIndex }}][role]" rows="2" required maxlength="500">{{ old("variants.{$variantIndex}.parameters.{$parameterIndex}.role", $parameter->role) }}</textarea>
                            </label>
                            <label class="contribution-field">
                                <span>Effet si on augmente</span>
                                <textarea name="variants[{{ $variantIndex }}][parameters][{{ $parameterIndex }}][effect_if_increased]" rows="2" required maxlength="2000">{{ old("variants.{$variantIndex}.parameters.{$parameterIndex}.effect_if_increased", $parameter->effect_if_increased) }}</textarea>
                            </label>
                            <label class="contribution-field">
                                <span>Valeur de départ (facultative)</span>
                                <input name="variants[{{ $variantIndex }}][parameters][{{ $parameterIndex }}][starting_value]" type="text" maxlength="255" value="{{ old("variants.{$variantIndex}.parameters.{$parameterIndex}.starting_value", $parameter->starting_value) }}">
                            </label>
                        </fieldset>
                    @endforeach
                </section>
            @endforeach

            <section class="contribution-panel">
                <h2>Enregistrer les corrections</h2>
                <p>Les exemples doivent rester publics et reproductibles. Les secrets, adresses personnelles et chemins locaux détectés bloquent l’enregistrement.</p>
                <label class="privacy-confirmation">
                    <input type="checkbox" name="privacy_confirmed" value="1" required @checked(old('privacy_confirmed'))>
                    <span>Je confirme que les modifications ne contiennent aucune donnée personnelle, confidentielle ou identifiant d’accès.</span>
                </label>
                <label class="contribution-field">
                    <span>Motif de la modification</span>
                    <textarea name="reason" rows="4" required minlength="10" maxlength="5000">{{ old('reason') }}</textarea>
                </label>
                <button class="button button-primary" type="submit">Enregistrer les corrections</button>
            </section>
        </form>
    </section>
@endsection
