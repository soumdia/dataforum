<?php

// Taxonomies des parties 12 à 24 du programme et des compléments (voir LISEZMOI.md).

$objectifs = [
    'objectif-traiter-texte' => 'Analyser du texte',
    'objectif-traiter-images' => 'Analyser des images',
    'objectif-industrialiser' => 'Mettre en production',
    'objectif-mesurer-effet' => 'Mesurer l’effet d’une action',
    'objectif-optimiser' => 'Optimiser une décision',
    'objectif-collecter' => 'Collecter des données',
    'objectif-stocker-requeter' => 'Stocker et interroger des données',
];

$etapes = [
    'etape-deployer' => 'Déployer et suivre',
];

$outils = [
    'outil-sql' => 'SQL',
    'outil-postgresql' => 'PostgreSQL',
    'outil-java' => 'Java',
    'outil-git' => 'Git',
    'outil-docker' => 'Docker',
    'outil-pytorch' => 'PyTorch',
    'outil-keras' => 'Keras',
    'outil-hugging-face' => 'Hugging Face',
    'outil-spacy' => 'spaCy',
    'outil-pyspark' => 'PySpark',
    'outil-hadoop' => 'Hadoop',
    'outil-duckdb' => 'DuckDB',
    'outil-polars' => 'Polars',
    'outil-mlflow' => 'MLflow',
    'outil-fastapi' => 'FastAPI',
    'outil-streamlit' => 'Streamlit',
    'outil-shiny' => 'Shiny (R)',
    'outil-plotly' => 'plotly',
    'outil-networkx' => 'NetworkX',
    'outil-beautifulsoup' => 'BeautifulSoup',
    'outil-rvest' => 'rvest (R)',
    'outil-tidymodels' => 'tidymodels (R)',
    'outil-data-table' => 'data.table (R)',
    'outil-lme4' => 'lme4 (R)',
    'outil-lavaan' => 'lavaan (R)',
    'outil-prophet' => 'Prophet',
    'outil-shap' => 'SHAP',
    'outil-pulp' => 'PuLP',
    'outil-langchain' => 'LangChain',
    'outil-pytorch-geometric' => 'PyTorch Geometric',
    'outil-quanteda' => 'quanteda (R)',
];

$domaines = [
    'domaine-bases-donnees' => 'Bases de données et SQL',
    'domaine-deep-learning' => 'Deep learning',
    'domaine-nlp' => 'Traitement du langage',
    'domaine-ia-generative' => 'IA générative et LLM',
    'domaine-big-data' => 'Big data',
    'domaine-mlops' => 'MLOps et production',
    'domaine-methodes-avancees' => 'Méthodes avancées',
    'domaine-ethique' => 'Éthique, droit et qualité',
    'domaine-algorithmique' => 'Algorithmique',
    'domaine-java' => 'Java',
    'domaine-optimisation' => 'Optimisation',
    'domaine-web-scraping' => 'Web scraping',
    'domaine-graphes' => 'Graphes et réseaux',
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
