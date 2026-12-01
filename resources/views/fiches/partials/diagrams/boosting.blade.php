<desc id="diagram-description">Le boosting enchaîne de petits arbres : chacun apprend à corriger les erreurs restantes du précédent, et l’erreur, représentée par les barres, diminue à chaque étape.</desc>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2">
    @foreach ([100, 250, 400] as $x)
        <path d="M{{ $x + 40 }} 62v20m0 0-22 24m22-24 22 24"/>
        <path d="M{{ $x + 100 }} 95h40m-10-8 10 8-10 8"/>
    @endforeach
</g>
<g class="diagram-node">
    @foreach ([100, 250, 400] as $x)<circle cx="{{ $x + 40 }}" cy="52" r="10"/><circle cx="{{ $x + 18 }}" cy="114" r="8"/><circle cx="{{ $x + 62 }}" cy="114" r="8"/>@endforeach
</g>
<g class="diagram-bars-warning">
    <rect x="95" y="146" width="90" height="16" rx="3"/><rect x="245" y="146" width="45" height="16" rx="3"/><rect x="395" y="146" width="20" height="16" rx="3"/>
</g>
<g class="diagram-points">
    <text x="140" y="190" text-anchor="middle">Arbre 1</text><text x="290" y="190" text-anchor="middle">Arbre 2 corrige</text><text x="440" y="190" text-anchor="middle">Arbre 3 affine</text>
    <text x="590" y="100" text-anchor="end">Somme</text>
</g>
