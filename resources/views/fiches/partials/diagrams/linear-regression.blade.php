<desc id="diagram-description">Un nuage de points et la droite des moindres carrés ; les segments verticaux entre chaque point et la droite sont les résidus que la méthode rend les plus petits possible.</desc>
@php($points = [[140, 145], [190, 160], [240, 118], [290, 128], [340, 92], [390, 108], [440, 70], [490, 82], [525, 40]])
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2"><path d="M95 185V30M95 185h460"/></g>
<path class="diagram-curve" d="M110 170L540 45"/>
<g class="diagram-residuals">
    @foreach ($points as [$x, $y])<path d="M{{ $x }} {{ $y }}V{{ round(170 - ($x - 110) * 125 / 430, 1) }}"/>@endforeach
</g>
<g class="diagram-cluster diagram-cluster-cyan">
    @foreach ($points as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="6"/>@endforeach
</g>
<g class="diagram-points"><text x="550" y="205" text-anchor="end">Variable explicative x</text><text x="100" y="24">Cible y</text><text x="400" y="140">Résidu</text></g>
