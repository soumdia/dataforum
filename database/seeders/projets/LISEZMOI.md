# Projets complets : charte de rédaction

Un projet montre un cas réel **de bout en bout**, du fichier CSV brut jusqu'à la conclusion, en Python et en R. Chaque fichier `NN_slug.php` de ce dossier décrit un projet, chargé par `ProjetsSeeder` et publié sur `/projets`.

Les règles éditoriales et techniques des fiches s'appliquent (voir `../fiches/LISEZMOI.md`) : français, vouvoiement, apostrophe `’`, **aucun tiret long « — » ni moyen « – »**, ton sobre, code exécuté, sortie exacte, graines fixes, librairies installées uniquement, graphiques sur fond blanc aux couleurs de la charte.

## Format

```php
<?php

// Projet : titre.

return [
    'slug' => 'prix-logements-californie',
    'title' => 'Prédire le prix des logements en Californie',
    'summary' => 'Une phrase (300 caractères au plus).',
    'context' => 'Le contexte métier, 3 à 5 phrases : qui pose la question, pourquoi, avec quelles données.',
    'objective' => 'Ce que l’on cherche à produire et comment on jugera le résultat (métrique).',
    'dataset' => 'logements_californie.csv',   // fichier de public/datasets
    'problem_type' => 'regression',            // regression | classification | segmentation | prevision | statistique
    'level' => 'intermediaire',                // debutant | intermediaire | avance
    'duration_minutes' => 90,
    'skills' => ['Charger un CSV', '…'],       // 5 à 8 compétences travaillées
    'conclusion' => 'Bilan chiffré, limites et ce qu’on dirait au commanditaire (5 à 8 phrases).',
    'next_steps' => ['Piste d’amélioration…', '…'],  // 3 à 4 pistes
    'tested_versions' => [
        'python' => ['Python 3.13.5', 'pandas 3.0.3', '…'],
        'r' => ['R 4.5.2', 'readr 2.1.6', '…'],
    ],
    'steps' => [
        [
            'title' => 'Charger le fichier CSV',
            'goal' => 'Pourquoi cette étape et ce qu’on vérifie (2 à 4 phrases).',
            'interpretation' => 'Lecture des résultats RÉELS affichés (chiffres de la sortie, en Python et en R s’ils diffèrent) et décision prise pour la suite.',
            'fiches' => ['charger-csv', 'premier-contact-dataset'],  // slugs de fiches existantes (voir la liste dans ../fiches/LISEZMOI.md)
            'figure_alt' => 'Obligatoire si l’étape produit un graphique : ce qu’il montre.',
            'python' => [
                'code' => <<<'PY'
import pandas as pd
donnees = pd.read_csv("logements_californie.csv")
print(donnees.shape)
PY,
                'output' => <<<'OUTPUT'
(20640, 9)
OUTPUT,
                // 'figure' => 'californie-etape-3-py.png',   // facultatif
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(readr))
donnees <- read_csv("logements_californie.csv", show_col_types = FALSE)
print(dim(donnees))
R,
                'output' => <<<'OUTPUT'
[1] 20640     9
OUTPUT,
            ],
        ],
    ],
];
```

## Règles propres aux projets

- **Le code d'une étape poursuit celui des étapes précédentes** : les variables créées à l'étape 2 sont réutilisées à l'étape 3, comme dans un notebook. La vérification enchaîne toutes les étapes dans un seul script par langage. Les `import` / `library` se font à l'étape où ils servent pour la première fois.
- La première étape **charge toujours le fichier CSV**, la deuxième l'affiche et le décrit (aperçu, dimensions, types), puis viennent qualité des données, exploration graphique, préparation, modélisation, évaluation, interprétation.
- 9 à 13 étapes ; 4 à 30 lignes de code par étape et par langage ; sortie courte (20 lignes au plus par étape).
- 3 à 5 étapes produisent un graphique (`figure`), nommé `<slug-court>-etape-<n>-py.png` / `-r.png`.
- Python et R suivent la même démarche avec des outils équivalents ; les chiffres peuvent différer légèrement, l'interprétation le dit.
- Chaque étape renvoie vers 1 à 3 fiches du site qui approfondissent la notion.
- Les modèles restent rapides : la vérification complète d'un langage doit durer moins de 3 minutes.

## Vérifier

```
php artisan dataforum:verifier-projets <slug>
```

Cette commande exécute le script complet de chaque langage, compare la sortie de chaque étape et copie les graphiques dans `public/figures/projets/`. Elle doit afficher 0 écart et 0 erreur. Contrôlez ensuite : `grep -n "—\|–" database/seeders/projets/NN_slug.php` ne renvoie rien, et `php -l` passe.
