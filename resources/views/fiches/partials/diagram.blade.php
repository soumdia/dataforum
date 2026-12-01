@if ($visualization && view()->exists('fiches.partials.diagrams.'.$visualization))
<figure class="fiche-diagram">
    <svg viewBox="0 0 640 220" role="img" aria-labelledby="diagram-title diagram-description">
        <title id="diagram-title">Illustration : {{ $title }}</title>
        @include('fiches.partials.diagrams.'.$visualization)
    </svg>
</figure>
@else
<figure class="fiche-diagram">
    <svg viewBox="0 0 640 220" role="img" aria-labelledby="diagram-title diagram-description">
        <title id="diagram-title">Illustration : {{ $title }}</title>
        <desc id="diagram-description">
            @switch($visualization)
                @case('random-forest') Plusieurs arbres proposent chacun une classe, puis leurs votes sont réunis.@break
                @case('pca') Des observations sont projetées sur deux axes principaux qui résument leur dispersion.@break
                @case('logistic-regression') Une courbe transforme une combinaison de variables en probabilité de classe.@break
                @case('k-means') Des observations proches sont regroupées autour de centres appris.@break
                @case('train-test-split') Les observations sont réparties entre un lot d’entraînement et un lot de test.@break
                @default Un schéma simplifié de la méthode.
            @endswitch
        </desc>
        <g class="diagram-lines" fill="none" stroke="currentColor" stroke-width="2">
            @switch($visualization)
                @case('random-forest')
                    <path d="M130 42v34m0 0-35 35m35-35 35 35M320 42v34m0 0-35 35m35-35 35 35M510 42v34m0 0-35 35m35-35 35 35M95 111v28m70-28v28m120-28v28m70-28v28m120-28v28m70-28v28M165 153h120m70 0h120M285 153v24m70-24v24M320 177v20"/>
                    @break
                @case('pca')
                    <path d="M110 180V45M110 180h430M110 180l310-105"/>
                    @break
                @case('logistic-regression')
                    <path d="M95 180V40M95 180h450M110 164c80-2 105-9 145-38s55-51 105-63 95-9 165-9"/>
                    @break
                @case('k-means')
                    <path d="M105 178V45M105 178h440"/>
                    @break
                @case('train-test-split')
                    <path d="M320 36v40m0 0-140 42m140-42 140 42"/>
                    @break
            @endswitch
        </g>
        <g class="diagram-points">
            @switch($visualization)
                @case('random-forest')
                    <g class="diagram-node">
                        <circle cx="130" cy="38" r="13"/><circle cx="95" cy="111" r="11"/><circle cx="165" cy="111" r="11"/>
                        <circle cx="320" cy="38" r="13"/><circle cx="285" cy="111" r="11"/><circle cx="355" cy="111" r="11"/>
                        <circle cx="510" cy="38" r="13"/><circle cx="475" cy="111" r="11"/><circle cx="545" cy="111" r="11"/>
                        <circle cx="95" cy="153" r="9"/><circle cx="165" cy="153" r="9"/><circle cx="285" cy="153" r="9"/>
                        <circle cx="355" cy="153" r="9"/><circle cx="475" cy="153" r="9"/><circle cx="545" cy="153" r="9"/>
                        <circle cx="320" cy="197" r="15"/>
                    </g>
                    <text x="320" y="215" text-anchor="middle">Vote majoritaire</text>
                    @break
                @case('pca')
                    <g class="diagram-cluster diagram-cluster-cyan">
                        <circle cx="195" cy="132" r="7"/><circle cx="218" cy="119" r="7"/><circle cx="245" cy="125" r="7"/>
                        <circle cx="270" cy="103" r="7"/><circle cx="291" cy="110" r="7"/><circle cx="314" cy="88" r="7"/>
                    </g>
                    <g class="diagram-cluster diagram-cluster-violet">
                        <circle cx="330" cy="112" r="7"/><circle cx="354" cy="91" r="7"/><circle cx="381" cy="98" r="7"/>
                        <circle cx="402" cy="77" r="7"/><circle cx="428" cy="85" r="7"/><circle cx="454" cy="62" r="7"/>
                    </g>
                    <text x="540" y="202" text-anchor="end">Composante 1</text>
                    <text x="75" y="48">Composante 2</text>
                    @break
                @case('logistic-regression')
                    <g class="diagram-cluster diagram-cluster-cyan">
                        <circle cx="140" cy="151" r="6"/><circle cx="190" cy="158" r="6"/><circle cx="240" cy="142" r="6"/>
                        <circle cx="285" cy="132" r="6"/><circle cx="345" cy="111" r="6"/>
                    </g>
                    <g class="diagram-cluster diagram-cluster-violet">
                        <circle cx="350" cy="89" r="6"/><circle cx="400" cy="74" r="6"/><circle cx="452" cy="67" r="6"/>
                        <circle cx="495" cy="60" r="6"/><circle cx="530" cy="52" r="6"/>
                    </g>
                    <text x="530" y="202" text-anchor="end">Variable explicative</text>
                    <text x="75" y="48">Probabilité</text>
                    @break
                @case('k-means')
                    <g class="diagram-cluster diagram-cluster-cyan">
                        <circle cx="175" cy="114" r="7"/><circle cx="196" cy="94" r="7"/><circle cx="213" cy="125" r="7"/>
                        <circle cx="228" cy="101" r="7"/><circle cx="185" cy="139" r="7"/>
                    </g>
                    <g class="diagram-cluster diagram-cluster-violet">
                        <circle cx="330" cy="72" r="7"/><circle cx="351" cy="95" r="7"/><circle cx="369" cy="66" r="7"/>
                        <circle cx="383" cy="91" r="7"/><circle cx="342" cy="118" r="7"/>
                    </g>
                    <g class="diagram-cluster diagram-cluster-orange">
                        <circle cx="465" cy="130" r="7"/><circle cx="487" cy="111" r="7"/><circle cx="508" cy="139" r="7"/>
                        <circle cx="525" cy="117" r="7"/><circle cx="477" cy="155" r="7"/>
                    </g>
                    <path class="diagram-centers" d="M202 103l18 18m0-18-18 18M343 82l18 18m0-18-18 18M480 123l18 18m0-18-18 18"/>
                    <text x="320" y="205" text-anchor="middle">Centre de chaque groupe</text>
                    @break
                @case('train-test-split')
                    <g class="diagram-node">
                        <rect x="250" y="20" width="140" height="32" rx="8"/>
                        <rect x="72" y="120" width="210" height="54" rx="10"/>
                        <rect x="358" y="120" width="210" height="54" rx="10"/>
                    </g>
                    <g class="diagram-row-lines">
                        <path d="M90 137h174m-174 17h174M376 137h174m-174 17h174"/>
                    </g>
                    <text x="320" y="41" text-anchor="middle">Données étiquetées</text>
                    <text x="177" y="198" text-anchor="middle">Entraînement</text>
                    <text x="463" y="198" text-anchor="middle">Test indépendant</text>
                    @break
            @endswitch
        </g>
    </svg>
</figure>
@endif
