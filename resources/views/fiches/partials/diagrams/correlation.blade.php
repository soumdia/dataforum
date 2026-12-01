<desc id="diagram-description">Trois nuages de points : une corrélation positive, une absence de corrélation linéaire et une corrélation négative.</desc>
<g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2"><path d="M60 170h150M240 170h150M420 170h150"/></g>
<g class="diagram-cluster diagram-cluster-cyan">@foreach ([[70, 160], [90, 150], [105, 138], [120, 130], [140, 112], [160, 100], [175, 86], [195, 72]] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="5"/>@endforeach</g>
<g class="diagram-cluster diagram-cluster-violet">@foreach ([[255, 90], [280, 140], [300, 70], [320, 120], [345, 95], [360, 150], [375, 80], [265, 120]] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="5"/>@endforeach</g>
<g class="diagram-cluster diagram-cluster-orange">@foreach ([[430, 72], [450, 86], [470, 100], [490, 110], [510, 128], [530, 138], [550, 150], [565, 160]] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="5"/>@endforeach</g>
<g class="diagram-points"><text x="135" y="196" text-anchor="middle">r proche de +1</text><text x="315" y="196" text-anchor="middle">r proche de 0</text><text x="495" y="196" text-anchor="middle">r proche de −1</text></g>
