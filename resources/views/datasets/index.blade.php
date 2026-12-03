@extends('layouts.app')

@section('title', 'Jeux de données | Data Forum')
@section('description', 'Les fichiers CSV utilisés dans les fiches et les projets Data Forum, à télécharger pour refaire les exemples.')

@section('content')
    <section class="container catalog-page" aria-labelledby="datasets-title">
        <nav class="breadcrumbs" aria-label="Fil d’Ariane">
            <a href="{{ route('member.home') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Jeux de données</span>
        </nav>
        <div class="page-heading">
            <p class="eyebrow">Refaire les exemples</p>
            <h1 id="datasets-title">Les jeux de données des fiches et des projets</h1>
            <p>Les mêmes fichiers reviennent d’une fiche à l’autre, pour que vous retrouviez des données familières. Téléchargez le CSV, placez-le dans le dossier de votre script, et le code de la fiche fonctionne tel quel.</p>
        </div>

        <div class="dataset-list">
            @foreach ($datasets as $dataset)
                <article class="dataset-card" aria-labelledby="dataset-{{ \Illuminate\Support\Str::slug($dataset['file']) }}">
                    <div class="dataset-card-main">
                        <h2 id="dataset-{{ \Illuminate\Support\Str::slug($dataset['file']) }}">{{ $dataset['title'] }}</h2>
                        <p>{{ $dataset['description'] }}</p>
                        <dl class="dataset-facts">
                            <div><dt>Fichier</dt><dd><code>{{ $dataset['file'] }}</code></dd></div>
                            <div><dt>Taille</dt><dd>{{ number_format($dataset['rows'], 0, ',', ' ') }} lignes · {{ $dataset['size'] }}</dd></div>
                            <div><dt>Format</dt><dd>{{ $dataset['format'] }}</dd></div>
                            <div><dt>Colonnes</dt><dd>{{ $dataset['columns'] }}</dd></div>
                            <div><dt>Source</dt><dd>{{ $dataset['source'] }}</dd></div>
                        </dl>
                        @if ($projets->has($dataset['file']))
                            <p class="project-linked">
                                <span>Utilisé dans le projet :</span>
                                @foreach ($projets->get($dataset['file']) as $projet)
                                    <a href="{{ route('projets.show', $projet) }}">{{ $projet->title }}</a>
                                @endforeach
                            </p>
                        @endif
                    </div>
                    <a class="button button-secondary" href="{{ $dataset['url'] }}" download><i data-lucide="download" aria-hidden="true"></i> Télécharger</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
