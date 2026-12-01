@extends('layouts.app')

@section('title', 'Fiches de data science — Data Forum')
@section('description', 'Des fiches de data science expliquées en français, avec des exemples en Python et en R.')

@section('content')
    <section class="container catalog-page" aria-labelledby="catalog-title">
        <div class="page-heading">
            <p class="eyebrow">Bibliothèque de méthodes</p>
            <h1 id="catalog-title">Fiches de data science</h1>
            <p>Des méthodes expliquées en français, avec des exemples en Python et en R.</p>
            <p><a class="text-link" href="{{ route('categories.index') }}">Parcourir par objectif, étape ou outil <i data-lucide="arrow-right" aria-hidden="true"></i></a></p>
        </div>

        @if ($fiches->isEmpty())
            <div class="empty-state">
                <h2>Les fiches sont en préparation</h2>
                <p>Les premières fiches sont en cours de vérification avant leur publication.</p>
                <a class="button button-secondary" href="{{ route('member.home') }}">Retour à mon espace</a>
            </div>
        @else
            <div class="fiche-grid">
                @foreach ($fiches as $fiche)
                    <x-fiche-card :fiche="$fiche" />
                @endforeach
            </div>

            <div class="pagination-wrap">{{ $fiches->links() }}</div>
        @endif
    </section>
@endsection
