<desc id="diagram-description">Un diagramme en barres classe les variables selon leur importance dans le modèle ; une importance élevée ne prouve pas un lien de cause à effet.</desc>
@php($bars = [[320, 'Longueur pétale'], [280, 'Largeur pétale'], [90, 'Longueur sépale'], [40, 'Largeur sépale']])
<g class="diagram-bars">
    @foreach ($bars as $i => [$width, $label])<rect x="220" y="{{ 34 + $i * 40 }}" width="{{ $width }}" height="24" rx="4"/>@endforeach
</g>
<g class="diagram-points">
    @foreach ($bars as $i => [$width, $label])<text x="208" y="{{ 51 + $i * 40 }}" text-anchor="end">{{ $label }}</text>@endforeach
    <text x="380" y="210" text-anchor="middle">Importance relative</text>
</g>
