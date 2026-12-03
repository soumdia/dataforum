@extends('layouts.app')

@section('title', 'Explorer par catégorie | Data Forum')
@section('description', 'Trouvez une fiche par objectif, par étape du projet ou par outil.')

@section('content')
    <section class="container catalog-page" aria-labelledby="categories-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Catégories</span>
        </nav>
        <div class="page-heading">
            <p class="eyebrow">Explorer</p>
            <h1 id="categories-title">Choisissez votre point de départ</h1>
            <p>Trois chemins mènent à la même fiche : votre objectif, l’étape où vous en êtes, ou l’outil que vous utilisez.</p>
        </div>

        @forelse ($sections as $section)
            <section class="category-section" id="{{ $section['type'] }}" aria-labelledby="categorie-{{ $section['type'] }}">
                <div class="category-section-heading">
                    <span class="topic-icon"><i data-lucide="{{ $section['icon'] }}" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="categorie-{{ $section['type'] }}">{{ $section['label'] }}</h2>
                        <p>{{ $section['intro'] }}</p>
                    </div>
                </div>
                <ul class="category-list">
                    @foreach ($section['items'] as $taxonomy)
                        <li>
                            <a class="category-link" href="{{ route('categories.show', $taxonomy) }}">
                                <span>{{ $taxonomy->name }}</span>
                                <span class="category-count">{{ $taxonomy->fiches_count }} {{ $taxonomy->fiches_count > 1 ? 'fiches' : 'fiche' }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="empty-state">
                <h2>Aucune catégorie pour l’instant</h2>
                <p>Les catégories apparaîtront avec les premières fiches publiées. En attendant, le guide méthodologique vous indique quoi faire avec votre dataset.</p>
                <a class="button button-secondary" href="{{ route('parcours.index') }}">Lancer le guide</a>
            </div>
        @endforelse
    </section>
@endsection
