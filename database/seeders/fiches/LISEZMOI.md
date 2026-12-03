# Fichiers de fiches : charte de rédaction technique

Chaque fichier `NN_nom.php` de ce dossier est un **lot** de fiches chargé par `FichesSeeder` (ordre alphabétique). Ces fiches forment le **contenu de référence** de Data Forum : elles sont publiées dès l'installation. Seules les propositions des membres passent ensuite par le comité.

Le modèle de structure est `00_demarrage.php` (Random Forest, ACP, régression logistique, K-means, séparation train/test).

## Format d'un lot

```php
<?php

// Lot NN : titre du lot.

return [
    'taxonomies' => [ /* uniquement les taxonomies NOUVELLES, voir plus bas */ ],
    'fiches' => [ /* une entrée par fiche */ ],
    'links' => [
        ['slug-source', 'slug-cible', 'precedente' | 'suivante' | 'alternative'],
    ],
];
```

Une fiche :

```php
[
    'slug' => 'regression-lineaire-simple',          // kebab-case, sans accent, unique
    'title' => 'Régression linéaire simple',
    'level' => 'debutant',                           // debutant | intermediaire | avance
    'summary' => '…',                                // 1 phrase (200 caractères au plus)
    'principle' => '…',                              // le principe en mots simples, 4 à 7 phrases
    'when_to_use' => ['…', '…', '…'],               // 3 puces
    'when_to_avoid' => ['…', '…', '…'],             // 3 puces
    'result_reading' => '…',                         // comment lire la sortie RÉELLE affichée plus bas
    'report_sentence' => '…',                        // phrase type pour un rapport (obligatoire pour les fiches statistiques ; null sinon)
    'common_errors' => ['…', '…', '…', '…'],         // 3 à 5 erreurs fréquentes
    'program_part' => 'Partie 7 : Modèles de régression et économétrie',
    'visualization' => 'linear-regression',          // illustration schématique, voir la liste ; null si la fiche a un vrai graphique
    'taxonomies' => ['objectif-regression', 'etape-entrainer', 'outil-statsmodels', 'outil-r-base'],
    'variants' => [ /* exactement 2 : une 'python', une 'r' */ ],
]
```

Une variante :

```php
[
    'slug' => 'python-statsmodels',                  // python-<librairie> / r-<librairie>
    'language' => 'python',                          // python | r
    'libraries' => ['statsmodels'],
    'target_versions' => ['Python 3.13.5', 'statsmodels 0.15.0'],
    'tested_versions' => ['Python 3.13.5', 'statsmodels 0.15.0'],
    'sample_output' => <<<'OUTPUT'
…sortie EXACTE du programme, copiée depuis l'exécution…
OUTPUT,
    'figure' => 'regression-lineaire-simple-py.png',  // FACULTATIF : fichier image écrit par le code
    'figure_alt' => 'Nuage de points…',             // OBLIGATOIRE si figure : ce que montre le graphique, en une ou deux phrases
    'code' => <<<'PY'
…code…
PY,
    'explanations' => [   // 3 à 6 blocs, qui couvrent tout le code, dans l'ordre
        ['title' => 'Charger les données', 'explanation' => '…', 'line_start' => 1, 'line_end' => 4],
    ],
    'parameters' => [     // chaque paramètre/argument important utilisé dans le code
        ['name' => 'test_size', 'role' => 'Ce qu’il fait.', 'effect_if_increased' => 'Effet si on l’augmente.', 'starting_value' => '0.25'],
    ],
]
```

Les heredocs PHP sont en **nowdoc** (`<<<'PY'`, `<<<'R'`, `<<<'OUTPUT'`) : aucun `$` n'est interprété. Le délimiteur de fin est seul sur sa ligne, en début de ligne, suivi d'une virgule.

Piège : en PHP récent, **une ligne de code qui commence par le délimiteur suivi d'un espace ou d'une ponctuation ferme le nowdoc** (par exemple une ligne R `R <- cor(X)` dans un bloc `<<<'R'`, ou une sortie qui commence par `OUTPUT`). N'utilisez donc jamais `R`, `PY` ou `OUTPUT` comme nom de variable en début de ligne.

## Règles éditoriales

- **Tout en français** : textes, commentaires du code, noms de variables quand c'est naturel (`donnees`, `modele`). Les noms de fonctions et de paramètres des librairies restent tels quels.
- Un terme anglais est traduit entre parenthèses à sa première apparition : « overfitting (surapprentissage) ».
- Écrit pour un **débutant** : phrases courtes, exemples concrets, aucune étape sautée. Vouvoiement.
- Apostrophe typographique `’` dans les textes (pas `'`). Dans le code, apostrophe droite ou aucune.
- **Ni tiret long « — » ni tiret moyen « – »**, nulle part (titres, textes, commentaires du code). Ils donnent un ton de texte généré. Utilisez à la place :
  - un titre avec parenthèses ou deux-points : « Random Forest (forêt aléatoire) », « ACP : analyse en composantes principales » ;
  - dans une phrase, une virgule, deux-points, des parenthèses ou deux phrases séparées ;
  - `program_part` au format « Partie 7 : Modèles de régression et économétrie ».
- Ton sobre et naturel, comme un enseignant qui explique à un étudiant : pas de formules creuses (« plongeons dans », « en somme », « il est crucial de »), pas de points d'exclamation, pas d'emoji, pas de flèches « → » dans les textes.
- `result_reading` commente les **vrais chiffres** de `sample_output` (pas de valeurs inventées).
- Pour les méthodes statistiques : rappeler les **hypothèses à vérifier** dans `when_to_avoid` ou `common_errors`, et fournir `report_sentence` avec les valeurs réelles.

## Règles sur le code

- **Il doit être exécuté et sa sortie doit correspondre exactement à `sample_output`.** Vérification : `php artisan dataforum:verifier-fiches --lot=NN_` (compare la sortie standard ligne à ligne, espaces de fin ignorés). Cette commande copie aussi les graphiques produits dans `public/figures/fiches/`.
- Aucun accès réseau : pas de `fetch_*`, pas de `seaborn.load_dataset`, pas de `get_rdataset`, pas d'`install.packages`.
- Résultats **déterministes** : `random_state=42` / `np.random.default_rng(42)` en Python, `set.seed(42)` en R. N'affichez ni durée, ni adresse mémoire, ni chemin.
- Sortie courte et lisible (idéalement 25 lignes au plus) : arrondir avec `round(…, 3)` ; en pandas, `print(df.round(3))` ; en R, `print(round(x, 3))`.
- 10 à 35 lignes de code par variante (jusqu'à 45 si un graphique est produit). Les plages `line_start`/`line_end` sont numérotées à partir de 1 sur le code exact.
- Masquez les messages de chargement en R : `suppressPackageStartupMessages(library(...))`.

### Jeux de données

Comme dans un vrai projet, **privilégiez la lecture d'un fichier CSV**. Les fichiers suivants sont dans `public/datasets/` (téléchargeables par les membres) et sont copiés à côté du script lors de la vérification : lisez-les avec un chemin simple, `pd.read_csv("iris.csv")` ou `read.csv("iris.csv")`.

| Fichier | Lignes | Colonnes |
|---|---|---|
| `iris.csv` | 150 | longueur_sepale, largeur_sepale, longueur_petale, largeur_petale, espece |
| `titanic.csv` | 2201 | classe (1re, 2e, 3e, equipage), sexe, age (enfant, adulte), survie (non, oui) |
| `decathlon.csv` | 41 | athlete, course_100m, saut_longueur, lancer_poids, saut_hauteur, course_400m, course_110m_haies, lancer_disque, saut_perche, lancer_javelot, course_1500m, classement, points, competition |
| `logements_californie.csv` | 20640 | revenu_median, age_median_logement, pieces_moyennes, chambres_moyennes, population, occupants_moyens, latitude, longitude, valeur_mediane (en centaines de milliers de dollars) |
| `cancer_sein.csv` | 569 | 30 mesures (mean_radius … worst_fractal_dimension), diagnostic (maligne, benigne) |
| `passagers_aeriens.csv` | 144 | mois (AAAA-MM, de 1949-01 à 1960-12), passagers (milliers) |
| `ventes_magasins.csv` | 180 | **séparateur `;`, décimale `,`, UTF-8 avec accents** : date (JJ/MM/AAAA), magasin, categorie, quantite, prix_unitaire, chiffre_affaires ; 6 valeurs manquantes |

Restent autorisés : les jeux intégrés (scikit-learn `load_*` ; R `iris`, `mtcars`, `airquality`, `ToothGrowth`, `PlantGrowth`, `AirPassengers` ; FactoMineR `decathlon`, `tea`, `poison`, `wine`) et de petites données synthétiques générées avec une graine fixe. Utilisez le même jeu en Python et en R.

### Graphiques

Une fiche de visualisation, ou toute fiche où une image aide vraiment, peut produire **un** graphique par variante. Le site l'affiche sous la sortie.

- Python : `import matplotlib` puis `matplotlib.use("Agg")` avant `import matplotlib.pyplot as plt` ; terminez par `plt.savefig("<slug>-py.png", dpi=110, bbox_inches="tight")`. Jamais `plt.show()`.
- R : avec ggplot2, `ggsave("<slug>-r.png", graphique, width = 7, height = 4.5, dpi = 110)` ; en R de base, `png("<slug>-r.png", width = 770, height = 495, res = 110)` puis `invisible(dev.off())` (sans `invisible`, R affiche « null device »).
- Nom de fichier **unique** : `<slug de la fiche>-py.png` / `<slug de la fiche>-r.png`.
- Fond blanc, libellés et titres en français, titre qui dit ce qu'il faut retenir. Couleurs de la charte : `#0891b2` (principale), puis `#047857`, `#c2410c`, `#6366f1`, `#be123c`, `#64748b`.
- Le code affiche quand même quelques chiffres utiles (`print`), pour que la sortie texte reste vérifiable.

## Interpréteurs et versions (à recopier dans `tested_versions`)

Python 3.13.5 · NumPy 2.4.6 · pandas 3.0.3 · scikit-learn 1.9.0 · SciPy 1.17.1 · statsmodels 0.15.0 · matplotlib 3.11.2 · seaborn 0.13.2 · pingouin 0.7.0 · prince 0.23.1 · imbalanced-learn 0.14.2 · xgboost 3.3.0 · lightgbm 4.6.0

R 4.5.2 · readr 2.1.6 · dplyr 1.1.4 · tidyr 1.3.1 · ggplot2 4.0.1 · lubridate 1.9.4 · stringr 1.6.0 · data.table 1.17.8 · jsonlite 2.0.0 · zoo 1.8-15 · forecast 8.24.0 · tseries 0.10-59 · FactoMineR 2.12 · factoextra 1.0.7 · corrplot 0.95 · GGally 2.4.0 · randomForest 4.7-1.2 · ranger 0.18.0 · rpart 4.1.24 · gbm 2.3.1 · xgboost 3.2.1.1 · lightgbm 4.7.0 · caret 7.0.1 · nnet 7.3-20 · car 3.1.3 · MASS 7.3-65 · mice 3.19.0 · recipes 1.3.1 · yardstick 1.3.2 · rsample 1.3.1 · pROC 1.19.0.1 · e1071 1.7-16 · cluster 2.1.8.1 · dbscan 1.2.4 · psych 2.6.9 · GPArotation 2026.8-2 · skimr 2.2.1 · naniar 1.1.0 · glmnet 4.1-10 · lmtest 0.9-40 · class 7.3-23 · ipred 0.9-15 · boot 1.3-32 · nortest 1.0-4 · emmeans 2.0.1 · ca 0.71.1 · themis 1.0.3 · rcompanion 2.5.4

Non installés (ne pas utiliser) : polars, pyarrow, openpyxl, duckdb, shap, catboost, umap, hdbscan, pmdarima, networkx, torch, nltk, spacy, factor_analyzer, requests ; en R : arrow, RSQLite, mclust, arules, Rtsne, uwot, isotree, fable, feasts, tsibble, igraph, tidytext, writexl, adabag. Le package R `effectsize` est cassé sur la machine de vérification.

N'indiquez que les librairies réellement importées par la variante.

## Illustrations schématiques (`visualization`)

`random-forest`, `pca`, `logistic-regression`, `k-means`, `train-test-split`, `distribution`, `boxplot-outliers`, `missing-values`, `scaling`, `encoding`, `linear-regression`, `decision-tree`, `boosting`, `hypothesis-test`, `contingency-table`, `dendrogram`, `confusion-matrix`, `roc-curve`, `cross-validation`, `correlation`, `pipeline`, `margin`, `neighbors`, `imbalance`, `correspondence`, `feature-importance`. Mettez `null` si aucune ne convient.

## Taxonomies

Utilisez ces slugs, déjà déclarés dans `00_demarrage.php`, `01_taxonomies.php` et `02_taxonomies_complements.php` ; **ne les redéclarez pas**.

- Objectif : `objectif-classification`, `objectif-regression`, `objectif-reduction-dimension`, `objectif-segmentation`, `objectif-comparer-groupes`, `objectif-decrire`, `objectif-liaison`, `objectif-manipuler`, `objectif-visualiser`, `objectif-prevoir`, `objectif-detecter-anomalies`
- Étape : `etape-charger`, `etape-explorer`, `etape-preparer`, `etape-entrainer`, `etape-evaluer`, `etape-interpreter`
- Outil : `outil-scikit-learn`, `outil-pandas`, `outil-numpy`, `outil-scipy`, `outil-statsmodels`, `outil-matplotlib`, `outil-seaborn`, `outil-pingouin`, `outil-prince`, `outil-imbalanced-learn`, `outil-xgboost`, `outil-lightgbm`, `outil-r-base`, `outil-readr`, `outil-dplyr`, `outil-tidyr`, `outil-lubridate`, `outil-ggplot2`, `outil-forecast`, `outil-tseries`, `outil-factominer`, `outil-randomforest`, `outil-rpart`, `outil-gbm`, `outil-caret`, `outil-car`, `outil-mass`, `outil-glmnet`, `outil-recipes`, `outil-mice`, `outil-proc`, `outil-e1071`, `outil-cluster`, `outil-dbscan`, `outil-psych`, `outil-nnet`, `outil-effectsize`
- Domaine : `domaine-langages`, `domaine-mathematiques`, `domaine-preparation`, `domaine-visualisation`, `domaine-statistique`, `domaine-analyse-multivariee`, `domaine-regression`, `domaine-series-temporelles`, `domaine-machine-learning`, `domaine-evaluation`

Chaque fiche porte au moins un objectif ou un domaine, une étape et un outil par langage.

## Slugs des fiches (pour les liens « Et ensuite ? »)

- 00 démarrage : `random-forest`, `acp`, `regression-logistique`, `k-means`, `separation-entrainement-test`
- 05 données et langages : `charger-csv`, `bases-python-r`, `fonctions-r-python`, `manipuler-tableau`, `agreger-grouper`, `joindre-tables`, `restructurer-tableau`, `dates-chaines-caracteres`, `exporter-donnees-modeles`
- 10 préparation : `premier-contact-dataset`, `typologie-variables`, `valeurs-manquantes-diagnostic`, `valeurs-manquantes-traitement`, `doublons-incoherences`, `valeurs-aberrantes`, `encodage-variables-qualitatives`, `mise-a-echelle`, `transformations-variables`
- 11 préparation et description : `feature-engineering`, `selection-variables`, `donnees-desequilibrees`, `pipelines-preparation`, `indicateurs-position-dispersion`, `forme-distribution`, `tableaux-croises`
- 15 visualisation : `choisir-graphique`, `histogramme-densite-boxplot`, `diagramme-barres`, `nuage-points-correlation`, `graphique-serie-temporelle`, `visualiser-resultats-modele`, `bonnes-pratiques-graphiques`, `personnaliser-graphiques`
- 20 tests (1) : `logique-test-statistique`, `tests-normalite`, `egalite-variances`, `comparer-deux-moyennes`, `anova`, `tests-non-parametriques`
- 21 tests (2) : `khi-deux-independance`, `correlation`, `tests-multiples`, `taille-effet`, `intervalles-confiance-bootstrap`
- 25 mathématiques et probabilités : `vecteurs-matrices`, `valeurs-vecteurs-propres`, `svd-decomposition`, `distances-similarites`, `lois-probabilite`, `loi-grands-nombres-tcl`, `descente-gradient`, `quel-test-choisir`
- 30 multivariée : `acp-interpreter-rediger`, `acp-individus-supplementaires`, `afc`, `acm`, `afdm`, `cah`, `hcpc`, `analyse-discriminante-lda`
- 40 régressions : `regression-lineaire-simple`, `regression-lineaire-multiple`, `diagnostic-regression`, `multicolinearite`, `selection-modele`, `regression-regularisee`, `glm-poisson`
- 45 séries temporelles : `manipuler-dates-series`, `decomposition-serie`, `stationnarite`, `autocorrelation-acf-pacf`, `lissage-exponentiel`, `arima-sarima`, `evaluer-prevision`
- 50 arbres et modèles : `arbre-decision`, `bagging`, `gradient-boosting`, `xgboost`, `lightgbm`, `knn`, `svm`, `naive-bayes`
- 55 machine learning (compléments) : `principes-ml-supervise`, `comparer-modeles`, `extra-trees`, `adaboost`, `vote-stacking`, `perceptron-multicouche`, `regression-logistique-multinomiale`
- 56 non supervisé : `dbscan`, `evaluer-clustering`, `detection-anomalies`, `analyse-factorielle-exploratoire`, `positionnement-multidimensionnel`, `afm`
- 60 évaluation : `matrice-confusion-metriques`, `courbe-roc-auc`, `metriques-regression`, `validation-croisee`, `recherche-hyperparametres`, `courbes-apprentissage`, `importance-variables-permutation`
- 65 diagnostic et rédaction : `fuite-donnees`, `calibration-probabilites`, `diagnostic-surapprentissage`, `diagnostic-score-trop-beau`, `diagnostic-residus-non-normaux`, `rediger-resultats`

Les liens vers une fiche d'un autre lot sont autorisés : ils sont créés dès que les deux fiches existent.

## Fiches au code non exécuté (lots 70 et suivants)

Les notions qui demandent des outils absents de la machine de vérification (PyTorch, Spark, bases SQL, Java, Docker, API web, LLM…) sont rédigées **sans exécuter le code**, à la demande du porteur du projet. Le site les signale par « Code non exécuté : à tester ». Règles propres :

- Chaque variante porte `'executed' => false`. **Pas de `sample_output`, pas de `tested_versions`** : n'inventez jamais une sortie présentée comme réelle. `target_versions` indique les versions visées (ex. `['Python 3.12', 'PyTorch 2.5']`).
- 1 à 3 variantes. Langages possibles : `python`, `r`, `sql`, `java`, `bash`, `dockerfile`. Donnez Python **et** R quand le programme les cite tous les deux ; sinon le ou les langages naturels de la notion (SQL pour les requêtes, Java pour MapReduce, Bash pour la ligne de commande…). Slug de variante : `<langage>-<outil>` (ex. `sql-postgresql`, `java-hadoop`, `python-pytorch`).
- Le code doit être **correct et réaliste** : imports complets, noms d'API exacts pour les versions visées, données d'exemple créées dans le code ou fichiers de `public/datasets`, pas de pseudo-code. Relisez-le comme si vous deviez l'exécuter. 15 à 45 lignes.
- **L'explication compense l'absence d'exécution** : 4 à 7 blocs `explanations` qui couvrent tout le code, chacun disant ce que font les lignes et pourquoi ; `parameters` pour chaque paramètre important.
- `result_reading` explique **ce que l'on doit s'attendre à voir** et comment le lire (forme de la sortie, ordre de grandeur, signes d'un problème), sans chiffres présentés comme obtenus. Exemple : « Vous obtenez un tableau d'une ligne par client… Si la colonne total est vide, vérifiez la jointure. »
- `program_part` : la partie du programme (« Partie 12 : Deep learning, vision par ordinateur et NLP »). `visualization` : une illustration existante si elle aide, sinon `null`.
- Taxonomies supplémentaires déclarées dans `03_taxonomies_phase3.php` : objectifs `objectif-traiter-texte`, `objectif-traiter-images`, `objectif-industrialiser`, `objectif-mesurer-effet`, `objectif-optimiser`, `objectif-collecter`, `objectif-stocker-requeter` ; étape `etape-deployer` ; outils `outil-sql`, `outil-postgresql`, `outil-java`, `outil-git`, `outil-docker`, `outil-pytorch`, `outil-keras`, `outil-hugging-face`, `outil-spacy`, `outil-pyspark`, `outil-hadoop`, `outil-duckdb`, `outil-polars`, `outil-mlflow`, `outil-fastapi`, `outil-streamlit`, `outil-shiny`, `outil-plotly`, `outil-networkx`, `outil-beautifulsoup`, `outil-rvest`, `outil-tidymodels`, `outil-data-table`, `outil-lme4`, `outil-lavaan`, `outil-prophet`, `outil-shap`, `outil-pulp`, `outil-langchain`, `outil-pytorch-geometric`, `outil-quanteda` ; domaines `domaine-bases-donnees`, `domaine-deep-learning`, `domaine-nlp`, `domaine-ia-generative`, `domaine-big-data`, `domaine-mlops`, `domaine-methodes-avancees`, `domaine-ethique`, `domaine-algorithmique`, `domaine-java`, `domaine-optimisation`, `domaine-web-scraping`, `domaine-graphes`.
- Slugs : choisissez-les en kebab-case sans accent, uniques ; liez vos fiches entre elles et vers les fiches existantes listées plus haut.
- Vérification : `php -l` passe, `php artisan dataforum:verifier-fiches --lot=NN_` affiche vos variantes en « NON EXÉCUTÉE » et 0 erreur, et `php artisan test --filter=FicheContentTest` passe (il contrôle la structure de toutes les fiches).

## Avant de rendre un lot

1. `php -l database/seeders/fiches/NN_nom.php`
2. `php artisan dataforum:verifier-fiches --lot=NN_` : 0 écart, 0 erreur.
3. Rechercher les tirets longs et moyens : `grep -n "—\|–" database/seeders/fiches/NN_nom.php` ne doit rien renvoyer.
4. Relire : français, apostrophes, chaque paramètre du code expliqué, plages de lignes justes, `result_reading` cohérent avec la sortie, graphiques ouverts et vérifiés visuellement.
