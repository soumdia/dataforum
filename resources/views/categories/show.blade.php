@extends('layouts.app')

@section('title', $taxonomy->name . ' | Data Forum')
@section('description', 'Toutes les fiches de la catégorie ' . $taxonomy->name . '.')

@section('content')
    <section class="container catalog-page" aria-labelledby="category-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('categories.index') }}">Catégories</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('categories.index') }}#{{ $taxonomy->type }}">{{ $typeMeta['label'] }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $taxonomy->name }}</span>
        </nav>
        <div class="page-heading">
            <p class="eyebrow">{{ $typeMeta['label'] }}</p>
            <h1 id="category-title">{{ $taxonomy->name }}</h1>
            <p>{{ $fiches->total() }} {{ $fiches->total() > 1 ? 'fiches publiées' : 'fiche publiée' }} dans cette catégorie.</p>
        </div>

        @if ($fiches->isEmpty())
            <div class="empty-state">
                <h2>Aucune fiche publiée ici pour l’instant</h2>
                <p>Cherchez une méthode proche, suivez un parcours, ou proposez la fiche qui manque.</p>
                <div class="member-actions">
                    <a class="button button-secondary" href="{{ route('search.index') }}">Rechercher</a>
                    <a class="button button-secondary" href="{{ route('parcours.index') }}">Voir les parcours</a>
                    <a class="button button-secondary" href="{{ route('contributions.create') }}">Proposer une fiche</a>
                </div>
            </div>
        @else
            <div class="fiche-grid">
                @foreach ($fiches as $fiche)
                    <x-fiche-card :fiche="$fiche" />
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $fiches->links() }}</div>
        @endif

        @if ($siblings->isNotEmpty())
            <section class="category-siblings" aria-labelledby="category-siblings-title">
                <h2 id="category-siblings-title">Autres catégories {{ mb_strtolower($typeMeta['label']) }}</h2>
                <ul class="taxonomy-list">
                    @foreach ($siblings as $sibling)
                        <li><a href="{{ route('categories.show', $sibling) }}">{{ $sibling->name }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </section>
@endsection
