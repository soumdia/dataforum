<desc id="diagram-description">Deux variables d’échelles très différentes, l’une de 0 à 1 et l’autre de 0 à 10 000, sont ramenées sur une même échelle centrée réduite pour être comparables.</desc>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2">
    <path d="M80 60h200M80 140h200M380 60h200M380 140h200"/>
    <path d="M300 100h60m-10-8 10 8-10 8"/>
</g>
<g class="diagram-cluster diagram-cluster-cyan">
    @foreach ([84, 88, 92, 95, 99] as $x)<circle cx="{{ $x }}" cy="60" r="6"/>@endforeach
    @foreach ([410, 450, 480, 520, 560] as $x)<circle cx="{{ $x }}" cy="60" r="6"/>@endforeach
</g>
<g class="diagram-cluster diagram-cluster-violet">
    @foreach ([100, 150, 180, 230, 270] as $x)<circle cx="{{ $x }}" cy="140" r="6"/>@endforeach
    @foreach ([400, 445, 475, 525, 565] as $x)<circle cx="{{ $x }}" cy="140" r="6"/>@endforeach
</g>
<g class="diagram-points">
    <text x="80" y="40">Proportion (0 à 1)</text><text x="80" y="170">Revenu (0 à 10 000)</text>
    <text x="480" y="190" text-anchor="middle">Même échelle : moyenne 0, écart-type 1</text>
</g>
