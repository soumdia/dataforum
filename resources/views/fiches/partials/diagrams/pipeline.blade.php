<desc id="diagram-description">Un pipeline enchaîne les étapes de préparation puis le modèle ; les transformations sont apprises sur l’entraînement seulement, puis appliquées telles quelles aux nouvelles données.</desc>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2">
    @foreach ([170, 310, 450] as $x)<path d="M{{ $x }} 100h30m-10-8 10 8-10 8"/>@endforeach
</g>
<g class="diagram-node">@foreach ([50, 200, 340, 480] as $x)<rect x="{{ $x }}" y="78" width="120" height="44" rx="10"/>@endforeach</g>
<g class="diagram-points">
    <text x="110" y="105" text-anchor="middle">Imputer</text><text x="260" y="105" text-anchor="middle">Encoder</text><text x="400" y="105" text-anchor="middle">Mettre à l’échelle</text><text x="540" y="105" text-anchor="middle">Modèle</text>
    <text x="320" y="170" text-anchor="middle">fit sur l’entraînement, transform sur le test : aucune fuite</text>
</g>
