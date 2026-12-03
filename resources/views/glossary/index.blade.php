@extends('layouts.app')

@section('title', 'Glossaire | Data Forum')
@section('description', 'Définitions courtes des notions de data science, reliées aux fiches Data Forum.')

@section('content')
    <section class="container glossary-page" aria-labelledby="glossary-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span>Glossaire</span>
        </nav>

        <header class="page-heading">
            <p class="eyebrow">Notions de data science</p>
            <h1 id="glossary-title">Glossaire</h1>
            <p>Des définitions courtes reliées aux fiches qui les utilisent.</p>
        </header>

        <form class="glossary-search" method="GET" action="{{ route('glossary.index') }}">
            <label for="glossary-query">Rechercher un terme ou un synonyme</label>
            <div>
                <input id="glossary-query" type="search" name="q" value="{{ $query }}" minlength="2" maxlength="120">
                <button class="button button-primary" type="submit">Rechercher</button>
            </div>
        </form>

        @if ($terms->isEmpty())
            <div class="empty-state" role="status">
                <h2>Aucun terme correspondant</h2>
                <p>Essayez un autre terme ou son synonyme.</p>
            </div>
        @else
            <p class="search-result-count" role="status">{{ $terms->count() }} définition(s)</p>
            <div class="fiche-grid glossary-grid">
                @foreach ($terms as $term)
                    <article class="fiche-card glossary-card">
                        <h2><a href="{{ route('glossary.show', $term) }}">{{ $term->term }}</a></h2>
                        <p>{{ $term->definition }}</p>
                        @if ($term->synonyms)
                            <p class="glossary-synonyms"><strong>Également appelé :</strong> {{ implode(', ', $term->synonyms) }}</p>
                        @endif
                        @if ($term->fiches->isNotEmpty())
                            <a class="text-link" href="{{ route('fiches.show', $term->fiches->first()) }}">
                                {{ $term->fiches->count() === 1 ? 'Lire la fiche associée' : 'Voir les fiches associées' }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
