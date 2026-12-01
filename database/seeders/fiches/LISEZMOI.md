# Fichiers de fiches — charte de rédaction technique

Chaque fichier `NN_nom.php` de ce dossier est un **lot** de fiches chargé par `FichesSeeder` (ordre alphabétique). Le modèle de référence est `00_demarrage.php` (Random Forest, ACP, régression logistique, K-means, séparation train/test) : imitez sa structure et son ton.

## Format d'un lot

```php
<?php

// Lot NN — titre du lot.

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
    'summary' => '…',                                // 1 phrase (≤ 200 caractères)
    'principle' => '…',                              // le principe en mots simples, 4 à 7 phrases
    'when_to_use' => ['…', '…', '…'],               // 3 puces
    'when_to_avoid' => ['…', '…', '…'],             // 3 puces
    'result_reading' => '…',                         // comment lire la sortie RÉELLE affichée plus bas
    'report_sentence' => '…',                        // phrase type pour un rapport (obligatoire pour les fiches statistiques ; null sinon)
    'common_errors' => ['…', '…', '…', '…'],         // 3 à 5 erreurs fréquentes
    'program_part' => 'Partie 7 — Modèles de régression',
    'visualization' => 'linear-regression',          // voir la liste des illustrations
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

## Règles éditoriales (cahier des charges, section 10)

- **Tout en français** : textes, commentaires du code, noms de variables quand c'est naturel (`donnees`, `modele`). Les noms de fonctions et de paramètres des librairies restent tels quels.
- Un terme anglais est traduit entre parenthèses à sa première apparition : « overfitting (surapprentissage) ».
- Écrit pour un **débutant** : phrases courtes, exemples concrets, aucune étape sautée. Vouvoiement.
- Apostrophe typographique `’` dans les textes (pas `'`), pour rester cohérent avec les fiches existantes. Dans le code, utilisez l'apostrophe droite ou évitez-la.
- Les commentaires de code sont brefs et en fin de ligne ou au-dessus du bloc.
- `result_reading` commente les **vrais chiffres** de `sample_output` (pas de valeurs inventées).
- Pour les méthodes statistiques : rappeler les **hypothèses à vérifier** dans `when_to_avoid` ou `common_errors`, et fournir `report_sentence` avec les valeurs réelles entre crochets ou citées.

## Règles sur le code

- **Il doit être exécuté et sa sortie doit correspondre exactement à `sample_output`.** Vérification : `php artisan dataforum:verifier-fiches --lot=NN_` (compare la sortie standard ligne à ligne, espaces de fin ignorés).
- Aucun accès réseau : pas de `fetch_*` de scikit-learn qui télécharge (California Housing, OpenML), pas de `seaborn.load_dataset`, pas de `get_rdataset`, pas d'`install.packages`.
- Jeux de données autorisés : intégrés aux librairies (scikit-learn : `load_iris`, `load_wine`, `load_breast_cancer`, `load_diabetes`, `load_digits` ; R : `iris`, `mtcars`, `airquality`, `ToothGrowth`, `PlantGrowth`, `warpbreaks`, `chickwts`, `Titanic`, `HairEyeColor`, `esoph` ; FactoMineR : `decathlon`, `tea`, `poison`, `children`, `wine`), ou petites données **synthétiques** générées avec une graine fixe. Utilisez le même jeu en Python et en R quand c'est possible (Iris en priorité).
- Résultats **déterministes** : `random_state=42` / `np.random.default_rng(42)` en Python, `set.seed(42)` en R. N'affichez ni durée, ni adresse mémoire, ni chemin.
- Sortie courte et lisible (idéalement ≤ 25 lignes) : arrondir avec `round(…, 3)` ; en pandas, `print(df.round(3))` ; en R, `print(round(x, 3))`.
- Pas de graphique ouvert à l'écran (`plt.show()` interdit) ; si un graphique est utile, n'en parlez que dans le texte.
- 10 à 35 lignes de code par variante. Les plages `line_start`/`line_end` des explications sont numérotées à partir de 1 sur le code exact, et ne dépassent pas la dernière ligne.
- Masquez les messages de chargement en R : `suppressPackageStartupMessages(library(...))`. En Python, si une librairie émet un avertissement inévitable, il part sur la sortie d'erreur et n'est pas comparé, mais préférez un code qui n'en émet pas.

## Interpréteurs et versions (à recopier dans `tested_versions`)

Python 3.13.5 · NumPy 2.4.6 · pandas 3.0.3 · scikit-learn 1.9.0 · SciPy 1.17.1 · statsmodels 0.15.0 · pingouin 0.7.0 · prince 0.23.1 · imbalanced-learn 0.14.2 · xgboost 3.3.0 · lightgbm 4.6.0

R 4.5.2 · FactoMineR 2.12 · factoextra 1.0.7 · randomForest 4.7-1.2 · rpart 4.1.24 · gbm 2.3.1 · xgboost 3.2.1.1 · lightgbm 4.7.0 · caret 7.0.1 · car 3.1.3 · MASS 7.3-65 · mice 3.19.0 · recipes 1.3.1 · pROC 1.19.0.1 · e1071 1.7-16 · cluster 2.1.8.1 · effectsize 1.0.3 · rcompanion 2.5.4 · ca 0.71.1 · psych 2.6.9 · nortest 1.0-4 · emmeans 2.0.1 · skimr 2.2.1 · naniar 1.1.0 · themis 1.0.3 · glmnet 4.1-10 · ranger 0.18.0 · lmtest 0.9-40 · class 7.3-23 · ipred 0.9-15 · boot 1.3-32

N'indiquez que les librairies réellement importées par la variante. N'utilisez pas d'autre librairie que celles-ci.

## Illustrations disponibles (`visualization`)

`random-forest`, `pca`, `logistic-regression`, `k-means`, `train-test-split`, `distribution`, `boxplot-outliers`, `missing-values`, `scaling`, `encoding`, `linear-regression`, `decision-tree`, `boosting`, `hypothesis-test`, `contingency-table`, `dendrogram`, `confusion-matrix`, `roc-curve`, `cross-validation`, `correlation`, `pipeline`, `margin`, `neighbors`, `imbalance`, `correspondence`, `feature-importance`.

## Taxonomies communes

Utilisez ces slugs. Les cinq premiers lots les déclarent dans `00_demarrage.php` et `01_taxonomies.php` ; **ne les redéclarez pas**. N'en créez de nouvelles qu'en dernier recours, avec le préfixe de leur type.

- Objectif : `objectif-classification`, `objectif-regression`, `objectif-reduction-dimension`, `objectif-segmentation`, `objectif-comparer-groupes`, `objectif-decrire`, `objectif-liaison`
- Étape : `etape-explorer`, `etape-preparer`, `etape-entrainer`, `etape-evaluer`, `etape-interpreter`
- Outil : `outil-scikit-learn`, `outil-pandas`, `outil-scipy`, `outil-statsmodels`, `outil-pingouin`, `outil-prince`, `outil-imbalanced-learn`, `outil-xgboost`, `outil-lightgbm`, `outil-r-base`, `outil-factominer`, `outil-randomforest`, `outil-rpart`, `outil-gbm`, `outil-caret`, `outil-car`, `outil-mass`, `outil-glmnet`, `outil-recipes`, `outil-mice`, `outil-proc`, `outil-e1071`, `outil-cluster`, `outil-effectsize`
- Domaine : `domaine-preparation`, `domaine-statistique`, `domaine-analyse-multivariee`, `domaine-regression`, `domaine-machine-learning`, `domaine-evaluation`

Chaque fiche porte au moins un objectif ou un domaine, une étape et un outil par langage.

## Slugs de toutes les fiches du lancement (pour les liens « Et ensuite ? »)

- 00 démarrage : `random-forest`, `acp`, `regression-logistique`, `k-means`, `separation-entrainement-test`
- 10 préparation : `premier-contact-dataset`, `typologie-variables`, `valeurs-manquantes-diagnostic`, `valeurs-manquantes-traitement`, `doublons-incoherences`, `valeurs-aberrantes`, `encodage-variables-qualitatives`, `mise-a-echelle`, `transformations-variables`
- 11 préparation et description : `feature-engineering`, `selection-variables`, `donnees-desequilibrees`, `pipelines-preparation`, `indicateurs-position-dispersion`, `forme-distribution`, `tableaux-croises`
- 20 tests (1) : `logique-test-statistique`, `tests-normalite`, `egalite-variances`, `comparer-deux-moyennes`, `anova`, `tests-non-parametriques`
- 21 tests (2) : `khi-deux-independance`, `correlation`, `tests-multiples`, `taille-effet`, `intervalles-confiance-bootstrap`
- 30 multivariée : `acp-interpreter-rediger`, `acp-individus-supplementaires`, `afc`, `acm`, `afdm`, `cah`, `hcpc`, `analyse-discriminante-lda`
- 40 régressions : `regression-lineaire-simple`, `regression-lineaire-multiple`, `diagnostic-regression`, `multicolinearite`, `selection-modele`, `regression-regularisee`, `glm-poisson`
- 50 arbres et modèles : `arbre-decision`, `bagging`, `gradient-boosting`, `xgboost`, `lightgbm`, `knn`, `svm`, `naive-bayes`
- 60 évaluation : `matrice-confusion-metriques`, `courbe-roc-auc`, `metriques-regression`, `validation-croisee`, `recherche-hyperparametres`, `courbes-apprentissage`, `importance-variables-permutation`

Les liens vers une fiche d'un autre lot sont autorisés : ils sont créés dès que les deux fiches existent.

## Avant de rendre un lot

1. `php -l database/seeders/fiches/NN_nom.php`
2. `php artisan dataforum:verifier-fiches --lot=NN_` → 0 écart, 0 erreur.
3. Relire : français, apostrophes, chaque paramètre du code expliqué, plages de lignes justes, `result_reading` cohérent avec la sortie.

Les fiches sont toujours importées en **brouillon** : seul le comité de validation les publie.
