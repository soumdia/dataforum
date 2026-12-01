<?php

// Taxonomies communes aux lots de fiches du lancement (voir LISEZMOI.md).

$objectifs = [
    'objectif-regression' => 'Régression',
    'objectif-comparer-groupes' => 'Comparer des groupes',
    'objectif-decrire' => 'Décrire des données',
    'objectif-liaison' => 'Étudier une liaison',
];

$etapes = [
    'etape-interpreter' => 'Interpréter et rédiger',
];

$outils = [
    'outil-pandas' => 'pandas',
    'outil-scipy' => 'SciPy',
    'outil-statsmodels' => 'statsmodels',
    'outil-pingouin' => 'pingouin',
    'outil-prince' => 'prince',
    'outil-imbalanced-learn' => 'imbalanced-learn',
    'outil-xgboost' => 'XGBoost',
    'outil-lightgbm' => 'LightGBM',
    'outil-rpart' => 'rpart (R)',
    'outil-gbm' => 'gbm (R)',
    'outil-caret' => 'caret (R)',
    'outil-car' => 'car (R)',
    'outil-mass' => 'MASS (R)',
    'outil-glmnet' => 'glmnet (R)',
    'outil-recipes' => 'recipes (R)',
    'outil-mice' => 'mice (R)',
    'outil-proc' => 'pROC (R)',
    'outil-e1071' => 'e1071 (R)',
    'outil-cluster' => 'cluster (R)',
    'outil-effectsize' => 'effectsize (R)',
];

$domaines = [
    'domaine-preparation' => 'Préparation des données',
    'domaine-statistique' => 'Statistique et tests',
    'domaine-analyse-multivariee' => 'Analyse multivariée',
    'domaine-regression' => 'Régression et économétrie',
    'domaine-machine-learning' => 'Machine learning',
    'domaine-evaluation' => 'Évaluation des modèles',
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
