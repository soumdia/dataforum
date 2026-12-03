@extends('layouts.app')

@section('title', 'Projets complets | Data Forum')
@section('description', 'Des projets de data science réalisés de bout en bout, du fichier CSV à la conclusion, en Python et en R.')

@section('content')
    <section class="container catalog-page" aria-labelledby="projets-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Projets</span>
        </nav>
        <div class="page-heading">
            <p class="eyebrow">Projets complets</p>
            <h1 id="projets-title">Voir une démarche entière, du CSV à la conclusion</h1>
            <p>Chaque projet part d’un vrai fichier de données et enchaîne toutes les étapes : chargement, exploration, préparation, modélisation, évaluation et interprétation. Le code Python et R a été exécuté ; les sorties et les graphiques affichés sont ceux qu’il produit.</p>
        </div>

        @if ($projets->isEmpty())
            <div class="empty-state">
                <h2>Les projets arrivent bientôt</h2>
                <p>En attendant, les parcours guidés montrent dans quel ordre lire les fiches.</p>
                <a class="button button-secondary" href="{{ route('parcours.index') }}">Voir les parcours</a>
            </div>
        @else
            <div class="project-grid">
                @foreach ($projets as $projet)
                    <article class="project-card">
                        <div class="fiche-card-topline">
                            <span class="fiche-level">{{ $projet->problem_type_label }}</span>
                            <span class="project-meta-inline">{{ $projet->level_label }} · {{ $projet->etapes_count }} étapes @if ($projet->duration_minutes) · environ {{ $projet->duration_minutes }} min @endif</span>
                        </div>
                        <h2><a href="{{ route('projets.show', $projet) }}">{{ $projet->title }}</a></h2>
                        <p>{{ $projet->summary }}</p>
                        <p class="project-dataset"><i data-lucide="database" aria-hidden="true"></i> <code>{{ $projet->dataset }}</code></p>
                        @if ($projet->skills)
                            <ul class="taxonomy-list" aria-label="Compétences travaillées">
                                @foreach (array_slice($projet->skills, 0, 4) as $skill)
                                    <li><span>{{ $skill }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                        <a class="text-link" href="{{ route('projets.show', $projet) }}">
                            Ouvrir le projet <i data-lucide="arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif

        <p class="catalog-footnote">
            Tous les fichiers utilisés sont sur la page <a href="{{ route('datasets.index') }}">Jeux de données</a>.
        </p>
    </section>
@endsection
