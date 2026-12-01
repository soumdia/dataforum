<desc id="diagram-description">Un histogramme : les barres comptent les observations par intervalle de valeurs, la courbe résume la forme de la distribution, la ligne verticale marque la médiane.</desc>
<g class="diagram-bars">
    @foreach ([[110, 30], [150, 62], [190, 104], [230, 138], [270, 150], [310, 128], [350, 96], [390, 66], [430, 40], [470, 22], [510, 10]] as [$x, $h])
        <rect x="{{ $x }}" y="{{ 180 - $h }}" width="36" height="{{ $h }}" rx="3"/>
    @endforeach
</g>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2"><path d="M95 180h460"/></g>
<path class="diagram-curve" d="M100 172C160 160 210 60 288 30S420 120 470 156 540 176 552 178"/>
<path class="diagram-marker" d="M288 22v158"/>
<g class="diagram-points"><text x="296" y="20">Médiane</text><text x="555" y="200" text-anchor="end">Valeurs</text><text x="95" y="200">Effectif par intervalle</text></g>
