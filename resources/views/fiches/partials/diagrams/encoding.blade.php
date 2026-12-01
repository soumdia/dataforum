<desc id="diagram-description">Une colonne qualitative contenant trois modalités est transformée en trois colonnes de 0 et de 1, une par modalité : c’est l’encodage one-hot.</desc>
<g class="diagram-node">
    @foreach (range(0, 3) as $row)<rect x="90" y="{{ 40 + $row * 34 }}" width="120" height="26" rx="5"/>@endforeach
</g>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2"><path d="M240 104h70m-10-8 10 8-10 8"/></g>
<g class="diagram-cells">
    @foreach ([[1, 0, 0], [0, 1, 0], [0, 0, 1], [1, 0, 0]] as $row => $values)
        @foreach ($values as $col => $value)
            <rect @class(['is-on' => $value === 1]) x="{{ 340 + $col * 70 }}" y="{{ 40 + $row * 34 }}" width="60" height="26" rx="5"/>
        @endforeach
    @endforeach
</g>
<g class="diagram-points">
    @foreach (['Rouge', 'Vert', 'Bleu', 'Rouge'] as $row => $label)<text x="150" y="{{ 58 + $row * 34 }}" text-anchor="middle">{{ $label }}</text>@endforeach
    @foreach (['Rouge', 'Vert', 'Bleu'] as $col => $label)<text x="{{ 370 + $col * 70 }}" y="30" text-anchor="middle">{{ $label }}</text>@endforeach
    @foreach ([[1, 0, 0], [0, 1, 0], [0, 0, 1], [1, 0, 0]] as $row => $values)
        @foreach ($values as $col => $value)<text x="{{ 370 + $col * 70 }}" y="{{ 58 + $row * 34 }}" text-anchor="middle">{{ $value }}</text>@endforeach
    @endforeach
    <text x="150" y="30" text-anchor="middle">Couleur</text>
</g>
