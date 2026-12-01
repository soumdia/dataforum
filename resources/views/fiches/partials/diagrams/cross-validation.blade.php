<desc id="diagram-description">Une validation croisée à cinq plis : les données sont découpées en cinq parts ; chaque part sert une fois de validation, les quatre autres servent à l’entraînement, puis on fait la moyenne des cinq scores.</desc>
<g class="diagram-cells">
    @foreach (range(0, 4) as $fold)
        @foreach (range(0, 4) as $part)
            <rect @class(['is-missing' => $fold === $part, 'is-on' => $fold !== $part]) x="{{ 140 + $part * 72 }}" y="{{ 22 + $fold * 34 }}" width="66" height="26" rx="5"/>
        @endforeach
    @endforeach
</g>
<g class="diagram-points">
    @foreach (range(1, 5) as $fold)<text x="125" y="{{ 6 + $fold * 34 }}" text-anchor="end">Pli {{ $fold }}</text>@endforeach
    <text x="320" y="206" text-anchor="middle">Orange : validation · cyan : entraînement · score final = moyenne</text>
</g>
