<?php

// Taxonomies ajoutées pour la phase 2 du programme (voir LISEZMOI.md).

$objectifs = [
    'objectif-manipuler' => 'Charger et manipuler des données',
    'objectif-visualiser' => 'Représenter graphiquement',
    'objectif-prevoir' => 'Prévoir dans le temps',
    'objectif-detecter-anomalies' => 'Détecter des anomalies',
];

$etapes = [
    'etape-charger' => 'Charger les données',
];

$outils = [
    'outil-numpy' => 'NumPy',
    'outil-matplotlib' => 'matplotlib',
    'outil-seaborn' => 'seaborn',
    'outil-ggplot2' => 'ggplot2 (R)',
    'outil-readr' => 'readr (R)',
    'outil-dplyr' => 'dplyr (R)',
    'outil-tidyr' => 'tidyr (R)',
    'outil-lubridate' => 'lubridate (R)',
    'outil-forecast' => 'forecast (R)',
    'outil-tseries' => 'tseries (R)',
    'outil-dbscan' => 'dbscan (R)',
    'outil-psych' => 'psych (R)',
    'outil-nnet' => 'nnet (R)',
];

$domaines = [
    'domaine-langages' => 'Python, R et outils',
    'domaine-visualisation' => 'Visualisation',
    'domaine-mathematiques' => 'Mathématiques et probabilités',
    'domaine-series-temporelles' => 'Séries temporelles',
];

$taxonomies = [];
foreach (['objectif' => $objectifs, 'etape' => $etapes, 'outil' => $outils, 'domaine' => $domaines] as $type => $items) {
    foreach ($items as $slug => $name) {
        $taxonomies[] = ['type' => $type, 'name' => $name, 'slug' => $slug];
    }
}

return [
    'taxonomies' => $taxonomies,
    'fiches' => [],
    'links' => [],
];
