@extends('layouts.app')

@section('title', $term->term.' — Glossaire Data Forum')
@section('description', $term->definition)

@section('content')
    <article class="container glossary-page" aria-labelledby="glossary-term-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('glossary.index') }}">Glossaire</a>
            <span aria-hidden="true">/</span>
            <span>{{ $term->term }}</span>
        </nav>

        <header class="glossary-detail">
            <p class="eyebrow">Définition</p>
            <h1 id="glossary-term-title">{{ $term->term }}</h1>
            <p>{{ $term->definition }}</p>
            @if ($term->synonyms)
                <p class="glossary-synonyms"><strong>Synonymes et variantes :</strong> {{ implode(', ', $term->synonyms) }}</p>
            @endif
        </header>

        <section class="section" aria-labelledby="related-fiches-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Pour approfondir</p>
                    <h2 id="related-fiches-title">Fiches associées</h2>
                </div>
            </div>
            @if ($term->fiches->isEmpty())
                <p class="empty-state">Aucune fiche publiée n’est encore reliée à cette définition.</p>
            @else
                <div class="fiche-grid">
                    @foreach ($term->fiches as $fiche)
                        <article class="fiche-card">
                            <h3><a href="{{ route('fiches.show', $fiche) }}">{{ $fiche->title }}</a></h3>
                            <p>{{ $fiche->summary }}</p>
                            <a class="text-link" href="{{ route('fiches.show', $fiche) }}">Lire la fiche</a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </article>
@endsection
