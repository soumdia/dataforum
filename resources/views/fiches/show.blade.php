@extends('layouts.app')

@section('title', $fiche->title . ' | Data Forum')
@section('description', $fiche->summary)

@section('content')
    <article class="container fiche-page" aria-labelledby="fiche-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('fiches.index') }}">Fiches</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $fiche->title }}</span>
        </nav>

        <header class="fiche-heading">
            <p class="eyebrow">{{ $fiche->program_part ?? 'Fiche méthode' }}</p>
            <h1 id="fiche-title">{{ $fiche->title }}</h1>
            <p class="fiche-summary">{{ $fiche->summary }}</p>
            <div class="fiche-badges">
                <x-ui.badge variant="secondary">{{ $fiche->level_label }}</x-ui.badge>
                @if (! $fiche->code_executed)
                    <x-ui.badge variant="warning">Code non exécuté : à tester</x-ui.badge>
                @elseif ($fiche->reviewed_at)
                    <x-ui.badge variant="success">Vérifiée le {{ $fiche->reviewed_at->format('d/m/Y') }}</x-ui.badge>
                @elseif (auth()->user()->can('review-submissions'))
                    <x-ui.badge variant="warning">Brouillon, revue à effectuer</x-ui.badge>
                @endif
                @foreach ($fiche->taxonomies as $taxonomy)
                    <x-ui.badge variant="secondary">{{ $taxonomy->name }}</x-ui.badge>
                @endforeach
            </div>
            @if ($fiche->status === 'publie')
                <form class="favorite-toggle" method="POST" action="{{ route('fiches.favorite', $fiche) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="favorited" value="{{ $isFavorite ? '0' : '1' }}">
                    <button class="button button-secondary" type="submit" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
                        {{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                    </button>
                </form>
            @endif
            <p class="fiche-glossary-link"><a class="text-link" href="{{ route('glossary.index') }}">Parcourir le glossaire des notions</a></p>
        </header>

        @if (session('status'))
            <p class="status-banner" role="status">{{ session('status') }}</p>
        @endif

        <div class="fiche-layout">
            <aside class="fiche-sidebar" aria-label="Sommaire de la fiche">
                <p class="sidebar-title">Dans cette fiche</p>
                <nav>
                    <a href="#principe">Le principe</a>
                    <a href="#usages">Quand l’utiliser</a>
                    <a href="#code">Code et variantes</a>
                    <a href="#parametres">Paramètres</a>
                    <a href="#resultats">Lire les résultats</a>
                    <a href="#erreurs">Erreurs fréquentes</a>
                    <a href="#suite">Et ensuite ?</a>
                    @if ($fiche->status === 'publie')
                        <a href="#signaler">Améliorer la fiche</a>
                    @endif
                </nav>
                <div class="shortcut-help">
                    <p class="sidebar-title">Raccourcis clavier</p>
                    <p><kbd>T</kbd> thème · <kbd>1</kbd> <kbd>2</kbd> variantes · <kbd>C</kbd> copier · <kbd>Ctrl</kbd> <kbd>K</kbd> recherche</p>
                    <button class="text-button" type="button" data-shortcuts-toggle aria-pressed="true">Désactiver les raccourcis</button>
                </div>
                @if ($fiche->status === 'brouillon' && auth()->user()->hasRole('admin'))
                    <p class="sidebar-note">Les exemples de cette fiche sont en brouillon jusqu’à leur revue éditoriale.</p>
                @endif
            </aside>

            <div class="fiche-content">
                <section id="principe" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">01 · Comprendre</p>
                        <h2>Le principe, en mots simples</h2>
                    </div>
                    <p class="prose-copy"><x-glossary-text :text="$fiche->principle" :terms="$fiche->glossaryTerms" /></p>
                    @include('fiches.partials.diagram', ['visualization' => $fiche->visualization, 'title' => $fiche->title])
                </section>

                <section id="usages" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">02 · Choisir</p>
                        <h2>Est-ce la bonne méthode ?</h2>
                    </div>
                    <div class="usage-grid">
                        <section class="usage-card usage-card-positive" aria-labelledby="use-when">
                            <h3 id="use-when"><i data-lucide="check" aria-hidden="true"></i> À utiliser quand</h3>
                            <ul>
                                @foreach ($fiche->when_to_use as $item)
                                    <li><x-glossary-text :text="$item" :terms="$fiche->glossaryTerms" /></li>
                                @endforeach
                            </ul>
                        </section>
                        <section class="usage-card usage-card-caution" aria-labelledby="avoid-when">
                            <h3 id="avoid-when"><i data-lucide="alert-triangle" aria-hidden="true"></i> À éviter quand</h3>
                            <ul>
                                @foreach ($fiche->when_to_avoid as $item)
                                    <li><x-glossary-text :text="$item" :terms="$fiche->glossaryTerms" /></li>
                                @endforeach
                            </ul>
                        </section>
                    </div>
                </section>

                <section id="code" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">03 · Mettre en pratique</p>
                        <h2>Code et variantes</h2>
                        <p>Choisissez un langage ; votre préférence sera mémorisée pour les prochaines fiches.</p>
                    </div>

                    @if ($fiche->variants->isNotEmpty())
                        <form class="variant-toolbar" method="POST" action="{{ route('account.preferences.update') }}">
                            @csrf
                            @method('PATCH')
                            <div class="variant-tabs" role="group" aria-label="Langage préféré">
                                @foreach ($languageTabs as $availableVariant)
                                    @if (in_array($availableVariant->language, \App\Models\Variante::PREFERENCE_LANGUAGES, true))
                                        <button
                                            class="variant-tab {{ $variant?->language === $availableVariant->language ? 'is-active' : '' }}"
                                            type="submit"
                                            name="preferred_language"
                                            value="{{ $availableVariant->language }}"
                                            aria-pressed="{{ $variant?->language === $availableVariant->language ? 'true' : 'false' }}"
                                        >{{ $availableVariant->language_label }}</button>
                                    @else
                                        {{-- SQL, Java, Bash… : pas de préférence enregistrée, simple lien vers la variante. --}}
                                        <a
                                            class="variant-tab {{ $variant?->language === $availableVariant->language ? 'is-active' : '' }}"
                                            href="{{ route('fiches.show', ['fiche' => $fiche, 'variante' => $availableVariant->slug]) }}#code"
                                            @if ($variant?->language === $availableVariant->language) aria-current="true" @endif
                                        >{{ $availableVariant->language_label }}</a>
                                    @endif
                                @endforeach
                            </div>
                            <div class="explanation-level">
                                <span>Niveau d’explication</span>
                                <button
                                    class="text-button {{ auth()->user()->explanation_level === 'debutant' ? 'is-active' : '' }}"
                                    type="submit"
                                    name="explanation_level"
                                    value="debutant"
                                    aria-pressed="{{ auth()->user()->explanation_level === 'debutant' ? 'true' : 'false' }}"
                                >Débutant</button>
                                <button
                                    class="text-button {{ auth()->user()->explanation_level === 'essentiel' ? 'is-active' : '' }}"
                                    type="submit"
                                    name="explanation_level"
                                    value="essentiel"
                                    aria-pressed="{{ auth()->user()->explanation_level === 'essentiel' ? 'true' : 'false' }}"
                                >Essentiel</button>
                            </div>
                        </form>

                        @if ($languageVariants->count() > 1)
                            <nav class="variant-choices" aria-label="Variantes {{ $variant->language_label }}">
                                <span>{{ $languageVariants->count() }} variantes {{ $variant->language_label }}</span>
                                <ul>
                                    @foreach ($languageVariants as $choice)
                                        @php
                                            $isReference = ! str_starts_with($choice->slug, 'contribution-');
                                            $communityIndex = $languageVariants->reject(fn ($item) => ! str_starts_with($item->slug, 'contribution-'))->values()->search(fn ($item) => $item->id === $choice->id);
                                        @endphp
                                        <li>
                                            <a href="{{ route('fiches.show', ['fiche' => $fiche, 'variante' => $choice->slug]) }}#code"
                                               class="{{ $choice->id === $variant->id ? 'is-active' : '' }}"
                                               @if ($choice->id === $variant->id) aria-current="true" @endif
                                            >{{ $isReference ? 'Référence' : 'Contribution '.($communityIndex + 1) }} · {{ implode(', ', array_slice($choice->libraries ?? [], 0, 2)) }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        @endif

                        @if ($variant)
                            <div class="variant-meta">
                                <span>{{ $variant->language_label }}</span>
                                @foreach ($variant->libraries as $library)
                                    <span>{{ $library }}</span>
                                @endforeach
                                @foreach ($variant->tested_versions ?? [] as $version)
                                    <span>Testé : {{ $version }}</span>
                                @endforeach
                                @if (empty($variant->tested_versions) && ! empty($variant->target_versions))
                                    <span>Versions cibles : {{ implode(' · ', $variant->target_versions ?? []) }}</span>
                                @endif
                            </div>

                            @unless ($variant->executed)
                                <p class="untested-notice" role="note">
                                    <i data-lucide="alert-triangle" aria-hidden="true"></i>
                                    <span><strong>Code non exécuté par Data Forum.</strong> Il est écrit pour les versions indiquées et chaque ligne est expliquée, mais l’équipe ne l’a pas encore lancé : il peut demander de légers ajustements selon votre installation. Testez-le, et signalez une erreur en bas de la fiche si besoin.</span>
                                </p>
                            @endunless

                            @foreach (\App\Support\Datasets::usedIn($variant->code) as $dataset)
                                <p class="dataset-download">
                                    <i data-lucide="database" aria-hidden="true"></i>
                                    <span>Ce code lit le fichier <code>{{ $dataset['file'] }}</code> ({{ $dataset['title'] }}, {{ $dataset['size'] }}). Placez-le dans le même dossier que votre script.</span>
                                    <a href="{{ $dataset['url'] }}" download>Télécharger le CSV</a>
                                </p>
                            @endforeach

                            <div class="code-actions">
                                <button class="button button-secondary" type="button" data-copy-code>Copier le code</button>
                                <button class="button button-secondary" type="button" data-copy-code-without-comments>Copier sans commentaires</button>
                                <span class="copy-status" data-copy-status role="status" aria-live="polite"></span>
                            </div>
                            <div class="code-explanation-layout">
                                <div class="code-panel" tabindex="0" role="region" aria-label="Code {{ $variant->language_label }}, défilable au clavier">
                                    <pre class="code-block" data-language="{{ $variant->language }}" data-parameter-help='@json($variant->parameters->mapWithKeys(fn ($parameter) => [$parameter->name => $parameter->role]))'><code>@foreach (explode("\n", $variant->code) as $lineIndex => $line)<span class="code-line" data-code-line="{{ $lineIndex + 1 }}"><span class="line-number" aria-hidden="true">{{ $lineIndex + 1 }}</span><span class="code-text" data-raw-line="{{ $line }}">{{ $line === '' ? ' ' : $line }}</span></span>@endforeach</code></pre>
                                </div>

                                <div class="explanation-list">
                                    <h3>Explication des blocs</h3>
                                    @foreach ($variant->explanations as $index => $explanation)
                                        <details
                                            class="explanation-block"
                                            data-code-range="{{ $explanation->line_start }}-{{ $explanation->line_end }}"
                                            @if (auth()->user()->explanation_level === 'debutant') open @endif
                                        >
                                            <summary>
                                                <span class="explanation-number">{{ $index + 1 }}</span>
                                                <span>
                                                    <strong>{{ $explanation->title }}</strong>
                                                    <small>Lignes {{ $explanation->line_start }} à {{ $explanation->line_end }}</small>
                                                </span>
                                            </summary>
                                            <p><x-glossary-text :text="$explanation->explanation" :terms="$fiche->glossaryTerms" /></p>
                                        </details>
                                    @endforeach
                                </div>
                            </div>

                            @if ($variant->parameters->isNotEmpty())
                                <section id="parametres" class="parameters-section">
                                    <div class="section-heading">
                                        <p class="eyebrow">04 · Ajuster</p>
                                        <h2>Les paramètres à connaître</h2>
                                    </div>
                                    <div class="table-scroll">
                                        <table class="parameter-table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Paramètre</th>
                                                    <th scope="col">Ce qu’il fait</th>
                                                    <th scope="col">Si on l’augmente</th>
                                                    <th scope="col">Valeur de départ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($variant->parameters as $parameter)
                                                    <tr>
                                                        <th scope="row"><code>{{ $parameter->name }}</code></th>
                                                        <td>{{ $parameter->role }}</td>
                                                        <td>{{ $parameter->effect_if_increased }}</td>
                                                        <td>{{ $parameter->starting_value }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            @endif
                        @endif
                    @else
                        <p class="empty-state">Aucune variante de code n’est encore disponible.</p>
                    @endif
                </section>

                <section id="resultats" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">05 · Interpréter</p>
                        <h2>Lire les résultats</h2>
                    </div>
                    <p class="prose-copy"><x-glossary-text :text="$fiche->result_reading" :terms="$fiche->glossaryTerms" /></p>
                    @if ($variant?->sample_output && $variant->executed)
                        <div class="sample-output">
                            <h3>Sortie observée · {{ implode(' · ', $variant->tested_versions ?? []) }}</h3>
                            <pre tabindex="0" aria-label="Sortie du code, défilable au clavier"><code>{{ $variant->sample_output }}</code></pre>
                        </div>
                    @endif
                    @if ($variant?->figure_path && is_file(public_path($variant->figure_path)))
                        <figure class="code-figure">
                            <img src="{{ asset($variant->figure_path) }}?v={{ filemtime(public_path($variant->figure_path)) }}" alt="{{ $variant->figure_alt }}" loading="lazy" decoding="async">
                            <figcaption>Graphique produit par le code {{ $variant->language_label }} ci-dessus.</figcaption>
                        </figure>
                    @endif
                    @if ($fiche->report_sentence)
                        <blockquote class="report-example">
                            <span class="report-label">Phrase type pour un rapport</span>
                            <p><x-glossary-text :text="$fiche->report_sentence" :terms="$fiche->glossaryTerms" /></p>
                        </blockquote>
                    @endif
                </section>

                <section id="erreurs" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">06 · Vérifier</p>
                        <h2>Erreurs fréquentes</h2>
                    </div>
                    <ul class="error-list">
                        @foreach ($fiche->common_errors as $error)
                            <li><x-glossary-text :text="$error" :terms="$fiche->glossaryTerms" /></li>
                        @endforeach
                    </ul>
                </section>

                <section id="suite" class="fiche-section">
                    <div class="section-heading">
                        <p class="eyebrow">07 · Continuer</p>
                        <h2>Et ensuite ?</h2>
                    </div>
                    <div class="related-grid">
                        @foreach ([
                            'Étape précédente' => $fiche->previousFiches,
                            'Étape suivante' => $fiche->nextFiches,
                            'Méthodes proches' => $fiche->alternativeFiches,
                        ] as $label => $relatedFiches)
                            @if ($relatedFiches->isNotEmpty())
                                <section class="related-group">
                                    <h3>{{ $label }}</h3>
                                    @foreach ($relatedFiches as $relatedFiche)
                                        @if ($relatedFiche->status === 'publie' || auth()->user()->hasRole('admin'))
                                            <a href="{{ route('fiches.show', $relatedFiche) }}">{{ $relatedFiche->title }}</a>
                                        @endif
                                    @endforeach
                                </section>
                            @endif
                        @endforeach
                    </div>
                </section>

                @if ($fiche->status === 'publie')
                    <section id="signaler" class="fiche-section fiche-feedback" aria-labelledby="feedback-title">
                        <div class="section-heading">
                            <p class="eyebrow">08 · Améliorer cette fiche</p>
                            <h2 id="feedback-title">Une variante à proposer, une erreur à signaler ?</h2>
                        </div>
                        <div class="feedback-actions">
                            <a class="button button-secondary" href="{{ route('contributions.create', ['type' => 'variante', 'fiche' => $fiche->id]) }}">
                                <i data-lucide="git-pull-request" aria-hidden="true"></i> Ajouter une variante
                            </a>
                        </div>
                        <details class="report-panel" @if ($errors->report->any()) open @endif>
                            <summary><i data-lucide="flag" aria-hidden="true"></i> Signaler une erreur</summary>
                            <form method="POST" action="{{ route('fiches.reports.store', $fiche) }}" class="report-form">
                                @csrf
                                @if ($errors->report->any())
                                    <div class="contribution-error" role="alert">
                                        <ul>
                                            @foreach ($errors->report->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="report-form-grid">
                                    <label class="contribution-field">
                                        <span>Type de problème</span>
                                        <select name="kind" required>
                                            @foreach (\App\Models\FicheReport::KINDS as $value => $label)
                                                <option value="{{ $value }}" @selected(old('kind') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="contribution-field">
                                        <span>Partie concernée</span>
                                        <select name="section" required>
                                            @foreach (\App\Models\FicheReport::SECTIONS as $value => $label)
                                                <option value="{{ $value }}" @selected(old('section') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                </div>
                                <label class="contribution-field">
                                    <span>Ce qui ne va pas</span>
                                    <textarea name="message" rows="4" required minlength="10" maxlength="2000" placeholder="Par exemple : à la ligne 12, le paramètre max_features n’accepte plus la valeur auto.">{{ old('message') }}</textarea>
                                </label>
                                <p class="form-hint">Ne copiez aucune donnée d’entreprise ni information personnelle. Seul le comité de validation lit ce message.</p>
                                <button class="button button-primary" type="submit">Envoyer le signalement</button>
                            </form>
                        </details>
                    </section>
                @endif
            </div>
        </div>
    </article>
@endsection
