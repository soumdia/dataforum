@extends('layouts.app')

@php
    $content = $soumission?->content ?? [];
    $isVariant = $type === 'variante';
    $lines = static fn (string $key): string => implode("\n", $content[$key] ?? []);
    $parameterText = collect($content['parameters'] ?? [])
        ->map(fn (array $parameter): string => implode(' | ', array_filter([
            $parameter['name'] ?? '',
            $parameter['role'] ?? '',
            $parameter['effect_if_increased'] ?? '',
            $parameter['starting_value'] ?? '',
        ], static fn (string $part): bool => $part !== '')))
        ->implode("\n");
@endphp

@section('title', $soumission ? 'Corriger ma contribution' : 'Proposer une contribution')

@section('content')
    <section class="container contribution-page" aria-labelledby="contribution-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('contributions.index') }}">Mes contributions</a>
            <span aria-hidden="true">/</span>
            <span>{{ $soumission ? 'Corrections' : 'Nouvelle proposition' }}</span>
        </nav>

        <header class="contribution-heading">
            <p class="eyebrow">{{ $isVariant ? 'Compléter une fiche publiée' : 'Partager une méthode' }}</p>
            <h1 id="contribution-title">{{ $soumission ? 'Corriger ma contribution' : 'Proposer une contribution' }}</h1>
            @if ($isVariant && $targetFiche)
                <p>Vous proposez un nouvel exemple pour <strong>{{ $targetFiche->title }}</strong>.</p>
            @else
                <p>Votre proposition sera relue par le comité avant sa publication. N’envoyez que des exemples anonymisés et reproductibles.</p>
            @endif
        </header>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="contribution-error" role="alert">
                <p>La contribution n’a pas pu être enregistrée. Vérifiez les points suivants :</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="contribution-layout">
            <form
                class="contribution-form"
                method="POST"
                action="{{ $soumission ? route('contributions.update', $soumission) : route('contributions.store') }}"
                data-contribution-form
                data-duplicate-url="{{ route('contributions.duplicates') }}"
            >
                @csrf
                @if ($soumission)
                    @method('PATCH')
                @endif
                <input type="hidden" name="type" value="{{ $type }}">
                @if ($targetFiche)
                    <input type="hidden" name="target_fiche_id" value="{{ $targetFiche->id }}">
                @endif

                @if (! $isVariant)
                    <section class="contribution-panel" aria-labelledby="fiche-details-title">
                        <h2 id="fiche-details-title">1. Décrire la méthode</h2>
                        <p class="form-hint">Les champs de recherche vérifient les fiches déjà publiées. Une correspondance vous permettra de proposer plutôt une variante.</p>

                        <label class="contribution-field">
                            <span>Titre de la fiche</span>
                            <input id="contribution-title-field" name="title" type="text" required minlength="5" maxlength="180" value="{{ old('title', $soumission?->title ?? request()->query('titre')) }}" data-quality="title" data-duplicate-search>
                        </label>
                        <div class="duplicate-results" data-duplicate-results role="status" aria-live="polite"></div>

                        <label class="contribution-field">
                            <span>Résumé</span>
                            <textarea name="summary" rows="3" required minlength="20" maxlength="1200" data-quality="summary">{{ old('summary', $content['summary'] ?? '') }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Principe expliqué simplement</span>
                            <textarea name="principle" rows="5" required minlength="30" maxlength="8000" data-quality="principle">{{ old('principle', $content['principle'] ?? '') }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Quand utiliser cette méthode ? (une idée par ligne)</span>
                            <textarea name="when_to_use" rows="4" required maxlength="3000" data-quality="when_to_use">{{ old('when_to_use', $lines('when_to_use')) }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Quand l’éviter ? (une idée par ligne)</span>
                            <textarea name="when_to_avoid" rows="4" required maxlength="3000" data-quality="when_to_avoid">{{ old('when_to_avoid', $lines('when_to_avoid')) }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Comment lire les résultats ?</span>
                            <textarea name="result_reading" rows="4" required minlength="20" maxlength="5000" data-quality="result_reading">{{ old('result_reading', $content['result_reading'] ?? '') }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Exemple de phrase de compte-rendu (facultatif)</span>
                            <textarea name="report_sentence" rows="2" maxlength="600">{{ old('report_sentence', $content['report_sentence'] ?? '') }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Erreurs fréquentes (une idée par ligne)</span>
                            <textarea name="common_errors" rows="4" required maxlength="3000" data-quality="common_errors">{{ old('common_errors', $lines('common_errors')) }}</textarea>
                        </label>
                        <label class="contribution-field">
                            <span>Niveau conseillé</span>
                            <select name="level" required>
                                <option value="debutant" @selected(old('level', $content['level'] ?? 'debutant') === 'debutant')>Débutant</option>
                                <option value="intermediaire" @selected(old('level', $content['level'] ?? '') === 'intermediaire')>Intermédiaire</option>
                                <option value="avance" @selected(old('level', $content['level'] ?? '') === 'avance')>Avancé</option>
                            </select>
                        </label>
                        <label class="contribution-field">
                            <span>Domaine (facultatif)</span>
                            <select name="domain_taxonomy_id">
                                <option value="">Je ne sais pas</option>
                                @foreach (\App\Models\Taxonomy::query()->where('type', 'domaine')->orderBy('name')->get() as $domain)
                                    <option value="{{ $domain->id }}" @selected((string) old('domain_taxonomy_id', $soumission?->domain_taxonomy_id) === (string) $domain->id)>{{ $domain->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <p class="form-hint">Le domaine oriente votre proposition vers les relecteurs spécialisés.</p>
                    </section>
                @endif

                <section class="contribution-panel" aria-labelledby="code-title">
                    <h2 id="code-title">{{ $isVariant ? '1. Décrire votre variante' : '2. Ajouter un exemple de code' }}</h2>
                    <label class="contribution-field">
                        <span>Langage</span>
                        <select name="language" required data-quality="language">
                            <option value="">Choisir un langage</option>
                            <option value="Python" @selected(old('language', $content['language'] ?? '') === 'Python')>Python</option>
                            <option value="R" @selected(old('language', $content['language'] ?? '') === 'R')>R</option>
                        </select>
                    </label>
                    <label class="contribution-field">
                        <span>Bibliothèques (séparées par des virgules)</span>
                        <input name="libraries" type="text" required maxlength="1000" value="{{ old('libraries', implode(', ', $content['libraries'] ?? [])) }}" placeholder="pandas, scikit-learn" data-quality="libraries">
                    </label>
                    <label class="contribution-field">
                        <span>Code reproductible, avec des données synthétiques ou publiques</span>
                        <textarea name="code" rows="16" required minlength="5" maxlength="30000" spellcheck="false" class="code-input" data-quality="code" data-preview-source="code">{{ old('code', $content['code'] ?? '') }}</textarea>
                    </label>
                    <label class="contribution-field">
                        <span>Explication pédagogique du code</span>
                        <textarea name="explanation" rows="4" required minlength="20" maxlength="5000" data-quality="explanation">{{ old('explanation', $content['explanation'] ?? '') }}</textarea>
                    </label>
                    <label class="contribution-field">
                        <span>Paramètres (une ligne au format « nom | rôle | effet si augmenté | valeur initiale », facultative)</span>
                        <textarea name="parameters" rows="4" maxlength="8000">{{ old('parameters', $parameterText) }}</textarea>
                    </label>
                    <label class="contribution-field">
                        <span>Exemple de sortie (facultatif)</span>
                        <textarea name="sample_output" rows="3" maxlength="10000">{{ old('sample_output', $content['sample_output'] ?? '') }}</textarea>
                    </label>
                </section>

                <section class="contribution-panel" aria-labelledby="privacy-title">
                    <h2 id="privacy-title">{{ $isVariant ? '2.' : '3.' }} Confidentialité et transmission</h2>
                    <p>Le contrôle automatique bloque les secrets, adresses e-mail, adresses IP et chemins personnels détectés. Il ne remplace pas une vérification manuelle : ne joignez aucune donnée privée.</p>
                    <label class="privacy-confirmation">
                        <input type="checkbox" name="privacy_confirmed" value="1" required @checked(old('privacy_confirmed')) data-quality="privacy">
                        <span>Je confirme que le code et son contenu ne contiennent aucune donnée personnelle, donnée confidentielle ou identifiant d’accès.</span>
                    </label>
                    <button class="button button-primary" type="submit">{{ $soumission ? 'Renvoyer après corrections' : 'Transmettre au comité' }}</button>
                </section>
            </form>

            <aside class="contribution-sidebar">
                <section class="contribution-panel" aria-labelledby="checklist-title">
                    <h2 id="checklist-title">Checklist qualité</h2>
                    <ul class="contribution-checklist" data-quality-list>
                        @if (! $isVariant)
                            <li data-checklist-item="title">Un titre précis et un résumé clair</li>
                        <li data-checklist-item="summary">Le résumé décrit le contenu de la fiche</li>
                            <li data-checklist-item="principle">Le principe et les cas d’usage sont expliqués</li>
                        <li data-checklist-item="when_to_use">Les cas d’utilisation sont indiqués</li>
                        <li data-checklist-item="when_to_avoid">Les limites sont précisées</li>
                        <li data-checklist-item="result_reading">La lecture des résultats est expliquée</li>
                        <li data-checklist-item="common_errors">Les erreurs fréquentes sont listées</li>
                        @endif
                        <li data-checklist-item="language">Le langage et les bibliothèques sont indiqués</li>
                    <li data-checklist-item="libraries">Les bibliothèques sont précisées</li>
                        <li data-checklist-item="code">Le code est fourni et reproductible</li>
                        <li data-checklist-item="explanation">Une explication accompagne le code</li>
                        <li data-checklist-item="privacy">La confidentialité est confirmée</li>
                    </ul>
                    <p class="form-hint">Cette checklist aide à préparer la relecture ; le comité vérifie aussi la validité méthodologique.</p>
                </section>

                <section class="contribution-panel contribution-preview" aria-labelledby="preview-title">
                    <h2 id="preview-title">Aperçu de l’exemple</h2>
                    @if (! $isVariant)
                        <h3 data-preview-title>{{ old('title', $soumission?->title ?? request()->query('titre')) ?: 'Le titre apparaîtra ici' }}</h3>
                        <p data-preview-summary>{{ old('summary', $content['summary'] ?? '') ?: 'Le résumé apparaîtra ici.' }}</p>
                    @endif
                    <pre><code data-preview-code>{{ old('code', $content['code'] ?? '') ?: 'Le code apparaîtra ici.' }}</code></pre>
                    <p class="form-hint">L’aperçu affiche le texte tel quel : aucune saisie n’est interprétée comme du HTML.</p>
                </section>
            </aside>
        </div>
    </section>
@endsection
