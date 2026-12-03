@extends('layouts.app')

@section('title', $projet->title.' | Projets Data Forum')
@section('description', $projet->summary)

@section('content')
    <article class="container fiche-page project-page" aria-labelledby="projet-title" data-project data-project-language="{{ $language }}">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('projets.index') }}">Projets</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $projet->title }}</span>
        </nav>

        <header class="fiche-heading">
            <p class="eyebrow">Projet complet · {{ $projet->problem_type_label }}</p>
            <h1 id="projet-title">{{ $projet->title }}</h1>
            <p class="fiche-summary">{{ $projet->summary }}</p>
            <div class="fiche-badges">
                <x-ui.badge variant="secondary">{{ $projet->level_label }}</x-ui.badge>
                <x-ui.badge variant="secondary">{{ $projet->etapes->count() }} étapes</x-ui.badge>
                @if ($projet->duration_minutes)
                    <x-ui.badge variant="secondary">Environ {{ $projet->duration_minutes }} min</x-ui.badge>
                @endif
                <x-ui.badge variant="success">Code exécuté en Python et en R</x-ui.badge>
            </div>
        </header>

        <div class="fiche-layout">
            <aside class="fiche-sidebar" aria-label="Étapes du projet">
                <p class="sidebar-title">Le projet</p>
                <nav>
                    <a href="#contexte">Contexte et objectif</a>
                    @foreach ($projet->etapes as $etape)
                        <a href="#etape-{{ $etape->position }}">{{ $etape->position }}. {{ $etape->title }}</a>
                    @endforeach
                    <a href="#conclusion">Conclusion</a>
                </nav>
            </aside>

            <div class="fiche-content">
                <section id="contexte" class="fiche-section" aria-labelledby="contexte-title">
                    <div class="section-heading">
                        <p class="eyebrow">Avant de commencer</p>
                        <h2 id="contexte-title">Contexte et objectif</h2>
                    </div>
                    <p class="prose-copy">{{ $projet->context }}</p>
                    <p class="prose-copy"><strong>Objectif.</strong> {{ $projet->objective }}</p>

                    @if ($dataset)
                        <div class="project-dataset-card">
                            <div>
                                <p class="sidebar-title">Jeu de données</p>
                                <p><strong>{{ $dataset['title'] }}</strong> · <code>{{ $dataset['file'] }}</code> · {{ number_format($dataset['rows'], 0, ',', ' ') }} lignes · {{ $dataset['size'] }}</p>
                                <p>{{ $dataset['description'] }}</p>
                                <p class="form-hint">Source : {{ $dataset['source'] }}</p>
                            </div>
                            <a class="button button-secondary" href="{{ $dataset['url'] }}" download><i data-lucide="download" aria-hidden="true"></i> Télécharger le CSV</a>
                        </div>
                    @endif

                    @if ($projet->skills)
                        <h3 class="project-subtitle">Ce que vous allez pratiquer</h3>
                        <ul class="check-list">
                            @foreach ($projet->skills as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="project-language-bar">
                        <div class="variant-tabs" role="group" aria-label="Langage du code">
                            <button class="variant-tab" type="button" data-project-language-switch="python" aria-pressed="{{ $language === 'python' ? 'true' : 'false' }}">Python</button>
                            <button class="variant-tab" type="button" data-project-language-switch="r" aria-pressed="{{ $language === 'r' ? 'true' : 'false' }}">R</button>
                        </div>
                        <div class="project-downloads">
                            <a class="text-link" href="{{ route('projets.script', [$projet, 'python']) }}" data-lang-panel="python"><i data-lucide="download" aria-hidden="true"></i> Script Python complet</a>
                            <a class="text-link" href="{{ route('projets.script', [$projet, 'r']) }}" data-lang-panel="r"><i data-lucide="download" aria-hidden="true"></i> Script R complet</a>
                        </div>
                    </div>
                    <p class="form-hint">Le code de chaque étape reprend les variables des étapes précédentes : exécutez-les dans l’ordre, comme dans un notebook.</p>
                </section>

                @foreach ($projet->etapes as $etape)
                    <section id="etape-{{ $etape->position }}" class="fiche-section project-step" aria-labelledby="etape-{{ $etape->position }}-title">
                        <div class="section-heading">
                            <p class="eyebrow">Étape {{ $etape->position }} sur {{ $projet->etapes->count() }}</p>
                            <h2 id="etape-{{ $etape->position }}-title">{{ $etape->title }}</h2>
                        </div>
                        <p class="prose-copy">{{ $etape->goal }}</p>

                        @foreach (['python' => 'Python', 'r' => 'R'] as $lang => $label)
                            @php
                                $code = $lang === 'python' ? $etape->python_code : $etape->r_code;
                                $output = $lang === 'python' ? $etape->python_output : $etape->r_output;
                                $figure = $lang === 'python' ? $etape->python_figure : $etape->r_figure;
                            @endphp
                            <div class="project-code" data-lang-panel="{{ $lang }}">
                                <div class="code-actions">
                                    <span class="project-code-label">{{ $label }}</span>
                                    <button class="button button-secondary" type="button" data-copy-block>Copier le code</button>
                                    <span class="copy-status" data-copy-block-status role="status" aria-live="polite"></span>
                                </div>
                                <div class="code-panel" tabindex="0" role="region" aria-label="Code {{ $label }} de l’étape {{ $etape->position }}, défilable au clavier">
                                    <pre class="code-block" data-language="{{ $lang }}"><code>@foreach (explode("\n", $code) as $lineIndex => $line)<span class="code-line" data-code-line="{{ $lineIndex + 1 }}"><span class="line-number" aria-hidden="true">{{ $lineIndex + 1 }}</span><span class="code-text" data-raw-line="{{ $line }}">{{ $line === '' ? ' ' : $line }}</span></span>@endforeach</code></pre>
                                </div>
                                @if ($output)
                                    <div class="sample-output">
                                        <h3>Sortie obtenue</h3>
                                        <pre tabindex="0" aria-label="Sortie {{ $label }} de l’étape {{ $etape->position }}, défilable au clavier"><code>{{ $output }}</code></pre>
                                    </div>
                                @endif
                                @if ($figure && is_file(public_path($figure)))
                                    <figure class="code-figure">
                                        <img src="{{ asset($figure) }}?v={{ filemtime(public_path($figure)) }}" alt="{{ $etape->figure_alt }}" loading="lazy" decoding="async">
                                        <figcaption>Graphique produit par le code {{ $label }} de cette étape.</figcaption>
                                    </figure>
                                @endif
                            </div>
                        @endforeach

                        <div class="project-interpretation">
                            <h3>Ce qu’on en retient</h3>
                            <p>{{ $etape->interpretation }}</p>
                        </div>

                        @php
                            $linked = collect($etape->fiche_slugs ?? [])->map(fn ($slug) => $fiches->get($slug))->filter();
                        @endphp
                        @if ($linked->isNotEmpty())
                            <p class="project-linked">
                                <span>Pour approfondir :</span>
                                @foreach ($linked as $fiche)
                                    <a href="{{ route('fiches.show', $fiche) }}">{{ $fiche->title }}</a>
                                @endforeach
                            </p>
                        @endif
                    </section>
                @endforeach

                <section id="conclusion" class="fiche-section" aria-labelledby="conclusion-title">
                    <div class="section-heading">
                        <p class="eyebrow">Bilan</p>
                        <h2 id="conclusion-title">Conclusion</h2>
                    </div>
                    <p class="prose-copy">{{ $projet->conclusion }}</p>
                    @if ($projet->next_steps)
                        <h3 class="project-subtitle">Pour aller plus loin</h3>
                        <ul class="check-list">
                            @foreach ($projet->next_steps as $next)
                                <li>{{ $next }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($projet->tested_versions)
                        <p class="form-hint">
                            Versions testées.
                            @foreach ($projet->tested_versions as $lang => $versions)
                                {{ $lang === 'r' ? 'R' : 'Python' }} : {{ implode(', ', $versions) }}.
                            @endforeach
                        </p>
                    @endif
                    <a class="button button-secondary" href="{{ route('projets.index') }}">Voir les autres projets</a>
                </section>
            </div>
        </div>
    </article>
@endsection
