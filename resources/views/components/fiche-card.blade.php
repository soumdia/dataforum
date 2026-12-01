@props(['fiche'])

<article class="fiche-card">
    <div class="fiche-card-topline">
        <span class="fiche-level">{{ $fiche->level_label }}</span>
        @if ($fiche->reviewed_at)
            <span class="fiche-verified"><i data-lucide="badge-check" aria-hidden="true"></i> Vérifiée</span>
        @endif
    </div>
    <h2><a href="{{ route('fiches.show', $fiche) }}">{{ $fiche->title }}</a></h2>
    <p>{{ $fiche->summary }}</p>
    <div class="taxonomy-list" aria-label="Thèmes">
        @foreach ($fiche->taxonomies->take(3) as $taxonomy)
            <a href="{{ route('categories.show', $taxonomy) }}">{{ $taxonomy->name }}</a>
        @endforeach
    </div>
    <a class="text-link" href="{{ route('fiches.show', $fiche) }}">
        Lire la fiche <i data-lucide="arrow-right" aria-hidden="true"></i>
    </a>
</article>
