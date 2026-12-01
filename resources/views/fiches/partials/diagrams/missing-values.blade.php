<desc id="diagram-description">Un tableau de données dont certaines cases sont vides, marquées en orange : on compte les valeurs manquantes par colonne avant de choisir de supprimer ou d’imputer.</desc>
@php($missingCells = ['0-2', '1-4', '2-2', '3-0', '4-2', '5-3'])
<g class="diagram-cells">
    @foreach (range(0, 5) as $row)
        @foreach (range(0, 4) as $col)
            <rect @class(['is-missing' => in_array($row.'-'.$col, $missingCells, true)]) x="{{ 150 + $col * 70 }}" y="{{ 30 + $row * 26 }}" width="62" height="20" rx="4"/>
        @endforeach
    @endforeach
</g>
<g class="diagram-points">
    @foreach ([1, 0, 3, 1, 1] as $col => $count)
        <text x="{{ 181 + $col * 70 }}" y="206" text-anchor="middle">{{ $count }} manquante{{ $count > 1 ? 's' : '' }}</text>
    @endforeach
</g>
