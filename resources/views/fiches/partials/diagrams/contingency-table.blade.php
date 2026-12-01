<desc id="diagram-description">Un tableau croisé entre deux variables qualitatives ; les effectifs observés sont comparés aux effectifs attendus si les deux variables étaient indépendantes.</desc>
@php($table = [[48, 12, 20], [15, 40, 25]])
<g class="diagram-cells">
    @foreach ($table as $row => $values)
        @foreach ($values as $col => $value)
            <rect @class(['is-on' => $value >= 40]) x="{{ 210 + $col * 100 }}" y="{{ 60 + $row * 50 }}" width="90" height="40" rx="6"/>
        @endforeach
    @endforeach
</g>
<g class="diagram-points">
    @foreach ($table as $row => $values)
        @foreach ($values as $col => $value)<text x="{{ 255 + $col * 100 }}" y="{{ 85 + $row * 50 }}" text-anchor="middle">{{ $value }}</text>@endforeach
    @endforeach
    @foreach (['Modalité A', 'Modalité B', 'Modalité C'] as $col => $label)<text x="{{ 255 + $col * 100 }}" y="48" text-anchor="middle">{{ $label }}</text>@endforeach
    <text x="195" y="85" text-anchor="end">Groupe 1</text><text x="195" y="135" text-anchor="end">Groupe 2</text>
    <text x="355" y="190" text-anchor="middle">Observé contre attendu sous indépendance</text>
</g>
