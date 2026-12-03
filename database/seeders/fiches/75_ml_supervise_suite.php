<?php

// Lot 75 : partie 9 : machine learning supervisé (suite). Code non exécuté : à tester.

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'mlr3 (R)', 'slug' => 'outil-mlr3'],
        ['type' => 'outil', 'name' => 'C50 (R)', 'slug' => 'outil-c50'],
        ['type' => 'outil', 'name' => 'partykit (R)', 'slug' => 'outil-partykit'],
        ['type' => 'outil', 'name' => 'CatBoost', 'slug' => 'outil-catboost'],
        ['type' => 'outil', 'name' => 'kernlab (R)', 'slug' => 'outil-kernlab'],
        ['type' => 'outil', 'name' => 'river', 'slug' => 'outil-river'],
        ['type' => 'outil', 'name' => 'FLAML', 'slug' => 'outil-flaml'],
        ['type' => 'outil', 'name' => 'H2O', 'slug' => 'outil-h2o'],
    ],
    'fiches' => [
        // 1. Frameworks
        [
            'slug' => 'frameworks-ml-supervise',
            'title' => 'Frameworks de machine learning : scikit-learn, tidymodels, caret et mlr3',
            'level' => 'debutant',
            'summary' => 'Comprendre la logique commune des grandes bibliothèques de machine learning : préparer, ajuster (fit), prédire (predict), évaluer.',
            'principle' => 'Un framework (cadre logiciel) de machine learning donne la même interface à des dizaines d’algorithmes différents. En Python, scikit-learn repose sur deux familles d’objets : les estimateurs, qui apprennent avec fit puis prédisent avec predict, et les transformateurs, qui apprennent avec fit puis transforment avec transform. Un pipeline enchaîne les deux, ce qui garantit que la préparation est apprise sur l’entraînement seulement. En R, tidymodels découpe le travail en briques : rsample pour les découpages, recipes pour la préparation, parsnip pour décrire le modèle (un type, un moteur, un mode), workflows pour assembler le tout, yardstick pour les métriques. caret, plus ancien, propose une seule fonction train() qui règle et ajuste plus de 200 méthodes. mlr3 manipule des objets : une tâche (les données et la cible), un apprenant (l’algorithme), une mesure, un rééchantillonnage. Une fois cette logique comprise, changer d’algorithme revient souvent à changer une seule ligne.',
            'when_to_use' => [
                'Vous débutez et voulez comprendre la structure de tout projet de modélisation : découper, préparer, ajuster, prédire, évaluer.',
                'Vous comparez plusieurs algorithmes avec le même protocole et voulez éviter de réécrire la préparation à chaque fois.',
                'Vous devez choisir l’écosystème d’un projet R (tidymodels, caret ou mlr3) ou passer de R à Python.',
            ],
            'when_to_avoid' => [
                'Vous avez besoin d’un modèle très spécifique (modèle bayésien sur mesure, réseau de neurones profond) : une bibliothèque dédiée sera plus adaptée.',
                'Vous cherchez à expliquer un algorithme en détail : l’interface uniforme cache justement les calculs internes.',
                'Votre projet R existe déjà avec un framework : mélanger caret, tidymodels et mlr3 dans un même code le rend difficile à maintenir.',
            ],
            'result_reading' => 'En Python, vous devez voir d’abord deux lignes de mesures centrées réduites (valeurs proches de 0, entre -2 et 2 environ), puis une ligne par modèle avec l’exactitude moyenne en validation croisée et l’exactitude sur le test. Sur Iris, ces deux exactitudes sont élevées (souvent au-dessus de 0,9) et proches l’une de l’autre ; un écart important signalerait un test trop petit ou un problème de préparation. Le tableau de predict_proba contient une ligne par fleur et une colonne par espèce, chaque ligne sommant à 1. En R avec tidymodels, collect_metrics renvoie un petit tableau (.metric, .estimator, mean, n, std_err) : n vaut 5, le nombre de plis. accuracy renvoie un tableau d’une ligne ; augment ajoute au test les colonnes .pred_class et .pred_setosa, .pred_versicolor, .pred_virginica. Avec caret, bestTune donne la valeur de k retenue ; avec mlr3, score renvoie un nombre nommé classif.acc et confusion une table croisée prédiction × vérité.',
            'report_sentence' => null,
            'common_errors' => [
                'Ajuster la mise à l’échelle sur toutes les données avant le découpage : utilisez un pipeline (Python) ou une recette dans un workflow (R).',
                'Appeler fit sur le jeu de test, ou fit_transform au lieu de transform : le test doit seulement être transformé et prédit.',
                'Confondre la spécification d’un modèle tidymodels (non ajustée) et le modèle ajusté renvoyé par fit().',
                'Comparer des exactitudes obtenues avec des découpages différents : fixez la graine et le même protocole pour tous les modèles.',
                'Oublier que les noms d’hyperparamètres changent d’un framework à l’autre (k pour caret, neighbors pour parsnip, n_neighbors pour scikit-learn).',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'pipeline',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-tidymodels', 'outil-caret', 'outil-mlr3'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece")  # Variables explicatives.
y = iris["espece"]               # Cible à prédire.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)

# Un transformateur : fit apprend la moyenne et l'écart-type, transform les applique.
echelle = StandardScaler().fit(X_train)
print(echelle.transform(X_test)[:2].round(2))

# Deux estimateurs différents, une seule interface : fit, predict, score.
modeles = {
    "logistique": LogisticRegression(max_iter=1000),
    "k plus proches voisins": KNeighborsClassifier(n_neighbors=5),
}
for nom, estimateur in modeles.items():
    pipeline = make_pipeline(StandardScaler(), estimateur)
    scores_cv = cross_val_score(pipeline, X_train, y_train, cv=5)
    pipeline.fit(X_train, y_train)
    predictions = pipeline.predict(X_test)
    print(nom, "CV :", round(scores_cv.mean(), 3),
          "test :", round(accuracy_score(y_test, predictions), 3))

print(pipeline.predict_proba(X_test.iloc[:3]).round(3))
print(pipeline.get_params()["kneighborsclassifier__n_neighbors"])
PY,
                    'explanations' => [
                        ['title' => 'Importer les briques', 'explanation' => 'Chaque import correspond à un rôle : un estimateur (LogisticRegression, KNeighborsClassifier), un transformateur (StandardScaler), un assembleur (make_pipeline), des outils de découpage et d’évaluation.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Charger et découper', 'explanation' => 'X regroupe les quatre mesures, y l’espèce. train_test_split réserve un quart des fleurs pour le test ; stratify garde les proportions d’espèces et random_state rend le tirage reproductible.', 'line_start' => 9, 'line_end' => 14],
                        ['title' => 'Le couple fit / transform', 'explanation' => 'StandardScaler apprend moyenne et écart-type sur l’entraînement (fit), puis les applique à n’importe quel tableau (transform). Les deux premières lignes du test transformé sont affichées pour voir l’effet.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Même protocole pour deux algorithmes', 'explanation' => 'Le dictionnaire contient deux estimateurs. Pour chacun, un pipeline enchaîne mise à l’échelle et modèle ; cross_val_score estime la performance par validation croisée sur l’entraînement, fit ajuste le pipeline complet, predict classe le test.', 'line_start' => 20, 'line_end' => 31],
                        ['title' => 'Probabilités et paramètres', 'explanation' => 'predict_proba donne les probabilités par classe du dernier pipeline (les k plus proches voisins). get_params liste tous les réglages, nommés étape__paramètre : c’est cette syntaxe qu’utilise la recherche d’hyperparamètres.', 'line_start' => 33, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'test_size', 'role' => 'Part des observations réservée au test.', 'effect_if_increased' => 'Évaluation plus fiable mais moins de données pour apprendre.', 'starting_value' => '0.2 à 0.25'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation plus stable, calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de l’optimiseur de la régression logistique.', 'effect_if_increased' => 'Évite l’avertissement de non-convergence, sans changer le modèle une fois convergé.', 'starting_value' => '1000'],
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins consultés par les k plus proches voisins.', 'effect_if_increased' => 'Frontière plus lisse, moins sensible au bruit, mais qui peut gommer les petites classes.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-tidymodels',
                    'language' => 'r',
                    'libraries' => ['tidymodels'],
                    'target_versions' => ['R 4.4', 'tidymodels 1.2'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(tidymodels))

fleurs <- read.csv("iris.csv", stringsAsFactors = TRUE)
set.seed(42)
decoupage <- initial_split(fleurs, prop = 0.75, strata = espece)
entrainement <- training(decoupage)
test <- testing(decoupage)

# 1. La recette : la préparation, apprise sur l'entraînement seulement.
recette <- recipe(espece ~ ., data = entrainement) |>
  step_normalize(all_numeric_predictors())

# 2. Le modèle : un type (multinom_reg), un moteur (nnet), un mode.
specification <- multinom_reg(penalty = 0) |>
  set_engine("nnet") |>
  set_mode("classification")

# 3. Le workflow assemble recette et modèle, comme un pipeline.
flux <- workflow() |>
  add_recipe(recette) |>
  add_model(specification)

# 4. Validation croisée sur l'entraînement, puis ajustement final.
plis <- vfold_cv(entrainement, v = 5, strata = espece)
resultats_cv <- fit_resamples(flux, resamples = plis, metrics = metric_set(accuracy))
print(collect_metrics(resultats_cv))

ajuste <- fit(flux, data = entrainement)
predictions <- augment(ajuste, new_data = test)
print(accuracy(predictions, truth = espece, estimate = .pred_class))
print(head(predictions[, c("espece", ".pred_class", ".pred_setosa")], 3))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => 'tidymodels charge rsample, recipes, parsnip, workflows et yardstick. initial_split réserve un quart des fleurs ; strata garde les proportions d’espèces ; training et testing extraient les deux parties.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Décrire la préparation', 'explanation' => 'La recette déclare la formule (espece expliquée par toutes les autres colonnes) et une étape : centrer et réduire les variables numériques. Rien n’est encore calculé.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Décrire le modèle', 'explanation' => 'parsnip sépare le type de modèle (régression multinomiale), le moteur qui fait le calcul (nnet) et le mode (classification). Changer de moteur ne change pas le reste du code.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Assembler le workflow', 'explanation' => 'Le workflow lie recette et modèle : la normalisation sera apprise à chaque ajustement sur les seules données d’entraînement concernées.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Valider puis ajuster', 'explanation' => 'vfold_cv crée 5 plis ; fit_resamples ajuste le workflow sur chaque pli et collect_metrics résume l’exactitude. fit ajuste ensuite sur tout l’entraînement, augment ajoute les prédictions au test et accuracy calcule l’exactitude.', 'line_start' => 23, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'prop', 'role' => 'Part des observations placées dans l’entraînement.', 'effect_if_increased' => 'Plus de données pour apprendre, test plus petit et plus variable.', 'starting_value' => '0.75 à 0.8'],
                        ['name' => 'strata', 'role' => 'Variable dont les proportions sont conservées dans chaque partie.', 'effect_if_increased' => 'Sans objet : on l’indique ou non. Indispensable pour une cible déséquilibrée.', 'starting_value' => 'la cible'],
                        ['name' => 'penalty', 'role' => 'Pénalité appliquée aux coefficients (decay pour le moteur nnet).', 'effect_if_increased' => 'Coefficients plus petits, modèle plus stable mais plus simple.', 'starting_value' => '0, puis réglée'],
                        ['name' => 'v', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation plus stable, calcul plus long.', 'starting_value' => '5 ou 10'],
                    ],
                ],
                [
                    'slug' => 'r-caret-mlr3',
                    'language' => 'r',
                    'libraries' => ['caret', 'mlr3'],
                    'target_versions' => ['R 4.4', 'caret 6.0', 'mlr3 0.20'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(caret)
  library(mlr3)
})

fleurs <- read.csv("iris.csv", stringsAsFactors = TRUE)
set.seed(42)

# caret : une fonction train() commune à plus de 200 méthodes.
indices <- createDataPartition(fleurs$espece, p = 0.75, list = FALSE)
entrainement <- fleurs[indices, ]
test <- fleurs[-indices, ]
controle <- trainControl(method = "cv", number = 5)
modele_caret <- train(
  espece ~ ., data = entrainement, method = "knn",
  preProcess = c("center", "scale"),
  tuneGrid = data.frame(k = c(3, 5, 7, 9)),
  trControl = controle
)
print(modele_caret$bestTune)
predictions <- predict(modele_caret, newdata = test)
print(confusionMatrix(predictions, test$espece)$overall["Accuracy"])

# mlr3 : des objets (tâche, apprenant, mesure) que l'on combine.
tache <- as_task_classif(fleurs, target = "espece", id = "iris")
apprenant <- lrn("classif.rpart", cp = 0.01)
decoupe <- partition(tache, ratio = 0.75)
apprenant$train(tache, row_ids = decoupe$train)
prediction <- apprenant$predict(tache, row_ids = decoupe$test)
print(prediction$score(msr("classif.acc")))
print(prediction$confusion)

# Validation croisée en une ligne avec resample().
cv <- resample(tache, apprenant, rsmp("cv", folds = 5))
print(cv$aggregate(msr("classif.acc")))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les deux frameworks', 'explanation' => 'caret et mlr3 sont chargés sans leurs messages de démarrage ; la graine rend les découpages reproductibles.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Découper avec caret', 'explanation' => 'createDataPartition tire 75 % des lignes en respectant les proportions d’espèces. trainControl décrit le protocole de réglage : validation croisée à 5 plis.', 'line_start' => 9, 'line_end' => 13],
                        ['title' => 'Régler et ajuster avec train()', 'explanation' => 'train essaie chaque valeur de k de la grille, centre et réduit les variables à l’intérieur de chaque pli (preProcess), garde la meilleure valeur et réajuste sur tout l’entraînement. bestTune affiche la valeur retenue ; confusionMatrix calcule l’exactitude sur le test.', 'line_start' => 14, 'line_end' => 22],
                        ['title' => 'Tâche et apprenant mlr3', 'explanation' => 'as_task_classif déclare les données et la cible ; lrn crée un arbre rpart avec son paramètre cp ; partition produit des identifiants de lignes d’entraînement et de test. train et predict sont des méthodes de l’objet apprenant (syntaxe R6 avec $).', 'line_start' => 24, 'line_end' => 31],
                        ['title' => 'Rééchantillonnage mlr3', 'explanation' => 'resample combine tâche, apprenant et stratégie (rsmp, ici 5 plis) ; aggregate moyenne la mesure sur les plis.', 'line_start' => 33, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'p', 'role' => 'Part des lignes placées dans l’entraînement par createDataPartition.', 'effect_if_increased' => 'Plus de données pour apprendre, test plus petit.', 'starting_value' => '0.75'],
                        ['name' => 'method (train)', 'role' => 'Nom de l’algorithme dans caret ("knn", "rf", "glmnet", "svmRadial"…).', 'effect_if_increased' => 'Sans objet : on choisit un nom dans la liste de caret.', 'starting_value' => '"knn"'],
                        ['name' => 'tuneGrid', 'role' => 'Valeurs d’hyperparamètres essayées par train.', 'effect_if_increased' => 'Une grille plus fine explore mieux mais multiplie le temps de calcul.', 'starting_value' => '3 à 5 valeurs'],
                        ['name' => 'cp', 'role' => 'Paramètre de complexité de l’arbre rpart : gain minimal pour garder une coupure.', 'effect_if_increased' => 'Arbre plus petit, moins de surapprentissage, mais risque de sous-apprentissage.', 'starting_value' => '0.01'],
                        ['name' => 'ratio', 'role' => 'Part des lignes d’entraînement dans partition (mlr3).', 'effect_if_increased' => 'Plus de données pour apprendre, test plus petit.', 'starting_value' => '0.75'],
                    ],
                ],
            ],
        ],
        // 2. Perceptron
        [
            'slug' => 'perceptron',
            'title' => 'Perceptron : le premier classifieur linéaire',
            'level' => 'debutant',
            'summary' => 'Programmer le perceptron de Rosenblatt à la main, puis l’utiliser avec scikit-learn, pour comprendre comment un modèle linéaire apprend de ses erreurs.',
            'principle' => 'Le perceptron (Rosenblatt, 1958) classe une observation selon le signe d’un score linéaire : score = w1 × x1 + w2 × x2 + b. Si le score est positif, la classe prédite est +1, sinon -1. La frontière de décision est donc une droite (un hyperplan en plus de deux dimensions). L’apprentissage est très simple : on parcourt les observations une par une ; quand l’une est mal classée, on déplace les poids dans sa direction (w devient w + taux × y × x) ; quand elle est bien classée, on ne touche à rien. Un passage complet sur les données s’appelle une époque. Si les classes sont séparables par une droite, l’algorithme s’arrête après un nombre fini de corrections ; sinon, il oscille sans fin. Le perceptron est l’ancêtre des réseaux de neurones et le cas particulier le plus simple de la descente de gradient stochastique.',
            'when_to_use' => [
                'Vous voulez comprendre comment un modèle linéaire apprend, avant d’aborder la régression logistique, les SVM ou les réseaux de neurones.',
                'Les classes sont (presque) séparables par une droite et vous voulez un modèle très rapide.',
                'Vous traitez un flux de données : chaque observation ne sert qu’une fois pour corriger les poids.',
            ],
            'when_to_avoid' => [
                'Les classes ne sont pas linéairement séparables : l’algorithme ne converge pas et la solution dépend de l’ordre de passage.',
                'Vous avez besoin de probabilités : le perceptron ne donne qu’un signe, préférez la régression logistique.',
                'Vous cherchez la meilleure frontière possible : le perceptron s’arrête sur la première droite qui sépare, pas sur celle de marge maximale (SVM).',
            ],
            'result_reading' => 'Vous devez voir une ligne par époque avec le nombre de corrections effectuées. Sur setosa contre versicolor, deux espèces bien séparées, ce nombre diminue vite et tombe à 0 en quelques époques : l’algorithme s’arrête alors. Si le nombre d’erreurs ne descend jamais à 0 et reste à peu près constant, les classes ne sont pas séparables (essayez avec versicolor contre virginica pour le constater). Les poids affichés indiquent l’orientation de la frontière : leur signe dit dans quel sens chaque variable pousse vers setosa (ici, une longueur de pétale élevée pousse vers versicolor, son poids doit être négatif). scikit-learn donne des poids du même signe mais pas forcément des mêmes valeurs, car l’ordre de passage diffère. L’exactitude d’entraînement doit valoir 1 ; elle ne dit rien de la généralisation, faute de jeu de test. En R, la dernière ligne donne l’équation de la droite frontière dans l’espace des variables centrées réduites.',
            'report_sentence' => 'Un perceptron entraîné sur les longueurs de sépale et de pétale centrées réduites sépare parfaitement setosa et versicolor après [n] époques (exactitude d’entraînement de [1,00]).',
            'common_errors' => [
                'Oublier de mettre les variables à la même échelle : une variable de grande amplitude domine les corrections.',
                'Coder les classes en 0/1 dans la version manuelle : la règle de mise à jour suppose des étiquettes -1 et +1.',
                'Conclure à partir de l’exactitude d’entraînement seule : réservez un jeu de test pour juger la généralisation.',
                'Laisser tourner l’algorithme sans limite d’époques sur des classes non séparables : il ne s’arrête jamais.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'outil-numpy', 'outil-scikit-learn', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import Perceptron
from sklearn.preprocessing import StandardScaler

iris = pd.read_csv("iris.csv")
deux = iris[iris["espece"].isin(["setosa", "versicolor"])]  # Deux classes séparables.
X = StandardScaler().fit_transform(deux[["longueur_sepale", "longueur_petale"]])
y = np.where(deux["espece"] == "setosa", 1, -1)  # Étiquettes +1 / -1.

# Perceptron écrit à la main (règle de Rosenblatt).
rng = np.random.default_rng(42)
w = np.zeros(2)
b = 0.0
taux = 0.1
for epoque in range(1, 21):
    erreurs = 0
    for i in rng.permutation(len(y)):  # Ordre de passage aléatoire.
        if y[i] * (X[i] @ w + b) <= 0:  # Point mal classé (ou sur la frontière).
            w += taux * y[i] * X[i]
            b += taux * y[i]
            erreurs += 1
    print(f"Époque {epoque} : {erreurs} erreur(s)")
    if erreurs == 0:
        break
print("Poids :", w.round(3), "biais :", round(b, 3))

# Même algorithme avec scikit-learn.
perceptron = Perceptron(eta0=0.1, max_iter=20, tol=None, shuffle=True, random_state=42)
perceptron.fit(X, y)
print("Poids :", perceptron.coef_.round(3), "biais :", perceptron.intercept_.round(3))
print("Exactitude (entraînement) :", perceptron.score(X, y))
print("Époques effectuées :", perceptron.n_iter_)
PY,
                    'explanations' => [
                        ['title' => 'Préparer deux classes', 'explanation' => 'On garde setosa et versicolor, deux espèces séparables par une droite, et deux variables pour pouvoir imaginer la frontière dans un plan. Les variables sont centrées réduites ; les étiquettes sont codées +1 (setosa) et -1 (versicolor).', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Initialiser', 'explanation' => 'Les poids w et le biais b partent de zéro ; taux est le pas de correction. Le générateur rng sert à mélanger l’ordre de passage à chaque époque.', 'line_start' => 11, 'line_end' => 15],
                        ['title' => 'La règle d’apprentissage', 'explanation' => 'Pour chaque fleur, y[i] × score est positif si la fleur est du bon côté de la frontière. Sinon, on ajoute taux × y[i] × x[i] aux poids et taux × y[i] au biais : la frontière se déplace pour mieux classer ce point. On compte les corrections de chaque époque.', 'line_start' => 16, 'line_end' => 23],
                        ['title' => 'Critère d’arrêt', 'explanation' => 'Une époque sans aucune correction signifie que toutes les fleurs sont bien classées : on arrête. On affiche ensuite les poids et le biais appris.', 'line_start' => 24, 'line_end' => 26],
                        ['title' => 'Version scikit-learn', 'explanation' => 'Perceptron applique la même règle. eta0 est le pas, max_iter le nombre maximal d’époques, tol=None désactive l’arrêt sur stagnation de la perte. coef_ et intercept_ correspondent à w et b ; n_iter_ donne le nombre d’époques réellement effectuées.', 'line_start' => 28, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'taux / eta0', 'role' => 'Pas de correction appliqué à chaque erreur.', 'effect_if_increased' => 'Corrections plus fortes ; sans pénalité, l’échelle des poids change mais pas la frontière finale dans le cas séparable.', 'starting_value' => '0.1 ou 1'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’époques.', 'effect_if_increased' => 'Laisse plus de chances de converger ; inutile si les classes ne sont pas séparables.', 'starting_value' => '20 à 1000'],
                        ['name' => 'tol', 'role' => 'Seuil d’amélioration en dessous duquel scikit-learn arrête l’apprentissage.', 'effect_if_increased' => 'Arrêt plus précoce ; None impose d’aller jusqu’à max_iter ou zéro erreur.', 'starting_value' => '1e-3 (défaut)'],
                        ['name' => 'shuffle', 'role' => 'Mélange l’ordre des observations à chaque époque.', 'effect_if_increased' => 'Sans objet : True réduit l’influence de l’ordre du fichier.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => [],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
fleurs <- read.csv("iris.csv", stringsAsFactors = TRUE)
deux <- subset(fleurs, espece %in% c("setosa", "versicolor"))
X <- scale(as.matrix(deux[, c("longueur_sepale", "longueur_petale")]))
y <- ifelse(deux$espece == "setosa", 1, -1)  # Étiquettes +1 / -1.

set.seed(42)
w <- c(0, 0)
b <- 0
taux <- 0.1
for (epoque in 1:20) {
  erreurs <- 0
  for (i in sample(length(y))) {  # Ordre de passage aléatoire.
    if (y[i] * (sum(X[i, ] * w) + b) <= 0) {  # Point mal classé.
      w <- w + taux * y[i] * X[i, ]
      b <- b + taux * y[i]
      erreurs <- erreurs + 1
    }
  }
  cat("Époque", epoque, ":", erreurs, "erreur(s)\n")
  if (erreurs == 0) break
}
cat("Poids :", round(w, 3), " biais :", round(b, 3), "\n")

# Prédire : le signe du score linéaire.
score <- X %*% w + b
prediction <- ifelse(score > 0, 1, -1)
cat("Exactitude (entraînement) :", mean(prediction == y), "\n")

# Frontière : w1 * x1 + w2 * x2 + b = 0, soit x2 = -(w1 * x1 + b) / w2.
pente <- -w[1] / w[2]
ordonnee <- -b / w[2]
cat("Frontière : longueur_petale =", round(pente, 3), "* longueur_sepale +", round(ordonnee, 3), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer deux classes', 'explanation' => 'subset garde setosa et versicolor ; scale centre et réduit les deux longueurs ; ifelse code setosa en +1 et versicolor en -1.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Initialiser', 'explanation' => 'set.seed rend reproductible l’ordre de passage tiré par sample. Poids et biais partent de zéro, taux fixe le pas de correction.', 'line_start' => 6, 'line_end' => 9],
                        ['title' => 'Boucle d’apprentissage', 'explanation' => 'À chaque époque, les fleurs sont parcourues dans un ordre aléatoire. Une fleur mal classée (produit y × score négatif ou nul) déplace les poids dans sa direction. L’époque se termine par l’affichage du nombre de corrections ; zéro correction arrête la boucle.', 'line_start' => 10, 'line_end' => 22],
                        ['title' => 'Prédire', 'explanation' => 'Le score de chaque fleur est le produit matriciel X × w plus le biais ; son signe donne la classe. L’exactitude compare ces prédictions aux vraies étiquettes.', 'line_start' => 24, 'line_end' => 27],
                        ['title' => 'Équation de la frontière', 'explanation' => 'La frontière est l’ensemble des points de score nul. En isolant la deuxième variable, on obtient une droite de pente -w1/w2 et d’ordonnée à l’origine -b/w2, exprimée en unités centrées réduites.', 'line_start' => 29, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'taux', 'role' => 'Pas de correction appliqué à chaque erreur.', 'effect_if_increased' => 'Poids plus grands ; dans le cas séparable, la frontière finale change peu.', 'starting_value' => '0.1'],
                        ['name' => '1:20 (nombre d’époques)', 'role' => 'Nombre maximal de passages sur les données.', 'effect_if_increased' => 'Plus de chances de converger ; inutile si les classes ne sont pas séparables.', 'starting_value' => '20'],
                        ['name' => 'set.seed', 'role' => 'Fixe l’ordre aléatoire de passage des observations.', 'effect_if_increased' => 'Sans objet : une autre graine peut donner une autre droite séparatrice, tout aussi valable.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        // 3. SGD
        [
            'slug' => 'sgd-gros-volumes',
            'title' => 'Descente de gradient stochastique (SGDClassifier, SGDRegressor)',
            'level' => 'intermediaire',
            'summary' => 'Ajuster des modèles linéaires sur de gros volumes en mettant à jour les coefficients observation par observation, avec SGDClassifier et SGDRegressor.',
            'principle' => 'Les modèles linéaires (régression linéaire, logistique, SVM linéaire) cherchent les coefficients qui minimisent une perte. La descente de gradient classique calcule le gradient sur toutes les données à chaque pas : c’est coûteux quand il y a des millions de lignes. La descente de gradient stochastique (SGD, stochastic gradient descent) estime ce gradient sur une seule observation tirée au hasard, fait un petit pas, puis passe à la suivante. Chaque pas est bruité, mais leur grand nombre fait converger vers une bonne solution, avec une mémoire et un temps proportionnels au nombre de lignes. Dans scikit-learn, le choix de la perte (loss) fixe le modèle : squared_error pour les moindres carrés, log_loss pour la logistique, hinge pour un SVM linéaire. La pénalité (penalty, alpha) ajoute une régularisation ridge, lasso ou elastic net. Le pas d’apprentissage (learning_rate, eta0) diminue au fil des itérations pour stabiliser la fin de l’optimisation.',
            'when_to_use' => [
                'Le jeu de données est grand (centaines de milliers de lignes ou plus) et un modèle linéaire suffit.',
                'Les données ne tiennent pas en mémoire ou arrivent par lots : SGD accepte partial_fit.',
                'Vous voulez tester rapidement plusieurs pertes et pénalités avec la même classe.',
            ],
            'when_to_avoid' => [
                'Le jeu est petit (quelques milliers de lignes) : LinearRegression, Ridge ou LogisticRegression sont exacts et sans réglage.',
                'Les variables ne sont pas mises à l’échelle : la convergence devient lente ou instable.',
                'La relation est fortement non linéaire : un modèle d’arbres ou à noyau conviendra mieux.',
            ],
            'result_reading' => 'Vous devez voir le nombre d’époques effectuées par SGDRegressor (quelques dizaines au plus grâce à l’arrêt précoce ; s’il atteint max_iter, un avertissement de non-convergence apparaît). La MAE (erreur absolue moyenne) s’exprime dans l’unité de valeur_mediane, en centaines de milliers de dollars : elle doit être du même ordre que celle d’une régression linéaire classique sur ces données (autour de 0,5) ; une valeur beaucoup plus grande signale souvent un oubli de mise à l’échelle ou un pas trop grand. L’exactitude du classifieur « cher / pas cher » doit dépasser nettement 0,5, le score d’un tirage au hasard sur deux classes équilibrées. Le dictionnaire des coefficients se lit comme ceux d’une régression logistique sur variables centrées réduites : revenu_median doit avoir le coefficient positif le plus fort ; les coefficients exactement nuls viennent de la partie lasso de l’elastic net.',
            'report_sentence' => 'Un modèle linéaire ajusté par descente de gradient stochastique (perte quadratique, pénalité L2, alpha = 1e-4, arrêt précoce) atteint une MAE de [valeur] sur le jeu de test de [n] logements.',
            'common_errors' => [
                'Oublier StandardScaler : le SGD est très sensible aux écarts d’échelle entre variables.',
                'Ignorer l’avertissement ConvergenceWarning : augmentez max_iter ou réduisez eta0.',
                'Comparer des résultats obtenus avec des graines différentes : le SGD dépend de l’ordre de passage, fixez random_state.',
                'Utiliser le SGD sur un petit jeu alors qu’un solveur exact est plus simple et plus précis.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-regression', 'objectif-classification', 'etape-entrainer', 'outil-scikit-learn'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.linear_model import SGDClassifier, SGDRegressor
from sklearn.metrics import accuracy_score, mean_absolute_error
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

logements = pd.read_csv("logements_californie.csv")  # 20 640 lignes.
X = logements.drop(columns="valeur_mediane")
y = logements["valeur_mediane"]
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Régression : moindres carrés optimisés par descente de gradient stochastique.
regression = make_pipeline(
    StandardScaler(),  # Indispensable : le SGD est très sensible aux échelles.
    SGDRegressor(loss="squared_error", penalty="l2", alpha=1e-4,
                 learning_rate="invscaling", eta0=0.01, max_iter=1000, tol=1e-3,
                 early_stopping=True, validation_fraction=0.1, n_iter_no_change=5,
                 random_state=42),
)
regression.fit(X_train, y_train)
print("Époques :", regression[-1].n_iter_)
print("MAE test :", round(mean_absolute_error(y_test, regression.predict(X_test)), 3))

# Classification : logement « cher » (au-dessus de la médiane d'entraînement) ou non.
seuil = y_train.median()
y_train_cl = (y_train > seuil).astype(int)
y_test_cl = (y_test > seuil).astype(int)
classifieur = make_pipeline(
    StandardScaler(),
    SGDClassifier(loss="log_loss", penalty="elasticnet", alpha=1e-4, l1_ratio=0.15,
                  max_iter=1000, tol=1e-3, early_stopping=True, random_state=42),
)
classifieur.fit(X_train, y_train_cl)
print("Exactitude test :", round(accuracy_score(y_test_cl, classifieur.predict(X_test)), 3))
print("Coefficients :", dict(zip(X.columns, classifieur[-1].coef_[0].round(2))))
PY,
                    'explanations' => [
                        ['title' => 'Charger un jeu volumineux', 'explanation' => 'Les 20 640 quartiers californiens servent d’exemple de jeu « gros » pour un poste de travail. On sépare 20 % des lignes pour le test.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'Paramétrer SGDRegressor', 'explanation' => 'La perte squared_error donne une régression linéaire ; penalty et alpha ajoutent une pénalité ridge légère. learning_rate="invscaling" fait décroître le pas à partir de eta0. early_stopping met de côté 10 % de l’entraînement et arrête après 5 époques sans amélioration de plus de tol.', 'line_start' => 13, 'line_end' => 20],
                        ['title' => 'Ajuster et évaluer la régression', 'explanation' => 'fit fait les passages sur les données ; regression[-1] désigne la dernière étape du pipeline, dont n_iter_ donne le nombre d’époques. La MAE est calculée sur le test.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Construire une cible binaire', 'explanation' => 'Un quartier est « cher » si sa valeur dépasse la médiane de l’entraînement. Le seuil est calculé sur l’entraînement seulement, puis appliqué au test.', 'line_start' => 25, 'line_end' => 28],
                        ['title' => 'Paramétrer et évaluer SGDClassifier', 'explanation' => 'La perte log_loss donne une régression logistique ; penalty="elasticnet" mélange ridge et lasso selon l1_ratio. On affiche l’exactitude sur le test et les coefficients associés à chaque variable centrée réduite.', 'line_start' => 29, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'loss', 'role' => 'Perte minimisée : elle fixe le modèle (squared_error, huber, epsilon_insensitive en régression ; log_loss, hinge, modified_huber en classification).', 'effect_if_increased' => 'Sans objet : choix qualitatif. log_loss est la seule perte qui donne des probabilités bien définies.', 'starting_value' => '"squared_error" / "log_loss"'],
                        ['name' => 'alpha', 'role' => 'Force de la régularisation ; intervient aussi dans le pas quand learning_rate="optimal".', 'effect_if_increased' => 'Coefficients plus petits, modèle plus simple ; trop grand, il sous-apprend.', 'starting_value' => '1e-4'],
                        ['name' => 'penalty / l1_ratio', 'role' => 'Type de pénalité (l2, l1, elasticnet) et part du lasso dans l’elastic net.', 'effect_if_increased' => 'Un l1_ratio plus grand met plus de coefficients exactement à zéro.', 'starting_value' => '"l2" ; l1_ratio 0.15'],
                        ['name' => 'learning_rate / eta0', 'role' => 'Règle d’évolution du pas et pas initial.', 'effect_if_increased' => 'Un eta0 plus grand accélère le début mais peut faire diverger l’optimisation.', 'starting_value' => '"invscaling", 0.01'],
                        ['name' => 'early_stopping / n_iter_no_change', 'role' => 'Arrêt quand le score sur une part de validation ne progresse plus pendant n_iter_no_change époques.', 'effect_if_increased' => 'Un n_iter_no_change plus grand laisse plus de temps pour progresser, au prix de calculs plus longs.', 'starting_value' => 'True ; 5'],
                        ['name' => 'max_iter / tol', 'role' => 'Nombre maximal d’époques et amélioration minimale exigée.', 'effect_if_increased' => 'Un max_iter plus grand évite l’avertissement de non-convergence ; un tol plus petit prolonge l’apprentissage.', 'starting_value' => '1000 ; 1e-3'],
                    ],
                ],
            ],
        ],
        // 4. LDA et QDA
        [
            'slug' => 'lda-qda-frontieres',
            'title' => 'LDA et QDA : analyse discriminante linéaire et quadratique',
            'level' => 'intermediaire',
            'summary' => 'Classer avec un modèle gaussien par classe : frontières droites si les classes partagent la même covariance (LDA), courbes sinon (QDA).',
            'principle' => 'L’analyse discriminante suppose que, dans chaque classe, les variables suivent une loi normale multivariée. Pour classer une nouvelle observation, on calcule avec la formule de Bayes la probabilité qu’elle vienne de chaque classe, et on retient la plus probable. La LDA (linear discriminant analysis) suppose que toutes les classes ont la même matrice de covariance : seules les moyennes diffèrent, et les frontières entre classes sont des droites (des hyperplans). La QDA (quadratic discriminant analysis) estime une covariance par classe : les frontières deviennent des courbes (ellipses, paraboles), plus souples mais avec beaucoup plus de paramètres à estimer. La LDA a aussi une lecture géométrique : elle cherche les axes qui séparent le mieux les moyennes des classes par rapport à la dispersion interne. Ce sont les axes de l’analyse factorielle discriminante (AFD), au plus nombre de classes moins un.',
            'when_to_use' => [
                'Les variables sont quantitatives et à peu près gaussiennes dans chaque classe.',
                'Vous voulez un classifieur rapide, stable sur peu de données, qui donne des probabilités et des axes interprétables (LDA).',
                'Les classes ont des dispersions visiblement différentes et vous avez assez d’observations par classe pour estimer une covariance chacune (QDA).',
            ],
            'when_to_avoid' => [
                'Les variables sont qualitatives ou très asymétriques : l’hypothèse de normalité n’a pas de sens.',
                'Une classe compte moins d’observations que de variables : sa covariance n’est pas estimable en QDA (utilisez reg_param ou la LDA).',
                'Les variables sont très corrélées et nombreuses face aux observations : les covariances deviennent instables, préférez une LDA régularisée (shrinkage).',
            ],
            'result_reading' => 'En Python, vous obtenez pour chaque modèle l’exactitude en validation croisée et sur le test, puis une matrice de confusion 3 × 3 (lignes = vraies espèces, colonnes = prédictions). Sur Iris, LDA et QDA sont toutes deux très performantes (exactitude souvent supérieure à 0,95) ; les rares erreurs concernent versicolor et virginica, setosa étant toujours reconnue. explained_variance_ratio_ donne la part de séparation portée par chaque axe discriminant : le premier axe en porte presque tout (environ 99 %). Les coordonnées transform sont les positions des fleurs sur ces deux axes, comme dans une AFD. En R, scaling affiche les coefficients des axes LD1 et LD2 ; la proportion svd²/somme reprend la « proportion of trace » de print(lda). Les deux tables croisent réel et prédit. La validation leave-one-out (CV = TRUE) donne une exactitude par modèle : si la QDA ne fait pas mieux que la LDA, la frontière linéaire suffit et le modèle le plus simple est préférable.',
            'report_sentence' => 'Une analyse discriminante linéaire sur les quatre mesures atteint une exactitude de [valeur] en validation croisée leave-one-out ; le premier axe discriminant porte [99] % de la séparation entre espèces. La QDA n’apporte [pas] de gain.',
            'common_errors' => [
                'Oublier les hypothèses : normalité multivariée dans chaque classe et, pour la LDA, égalité des covariances (test M de Box, à interpréter avec prudence).',
                'Choisir la QDA par réflexe : avec peu d’observations par classe, ses nombreux paramètres la font surapprendre.',
                'Laisser les probabilités a priori par défaut (proportions de l’échantillon) alors que les proportions réelles sont différentes.',
                'Confondre la LDA de classification et la LDA de traitement du texte (allocation de Dirichlet latente) : ce sont deux méthodes sans rapport.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'domaine-analyse-multivariee', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-mass'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.discriminant_analysis import (
    LinearDiscriminantAnalysis,
    QuadraticDiscriminantAnalysis,
)
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import cross_val_score, train_test_split

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece")
y = iris["espece"]
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.3, stratify=y, random_state=42
)

lda = LinearDiscriminantAnalysis(solver="svd", priors=None)
qda = QuadraticDiscriminantAnalysis(reg_param=0.0, priors=None)

for nom, modele in [("LDA", lda), ("QDA", qda)]:
    cv = cross_val_score(modele, X_train, y_train, cv=5)
    modele.fit(X_train, y_train)
    predictions = modele.predict(X_test)
    print(nom, "CV :", round(cv.mean(), 3), "test :", round(accuracy_score(y_test, predictions), 3))
    print(confusion_matrix(y_test, predictions))

# Lien avec l'AFD : les axes discriminants de la LDA.
print("Part de séparation par axe :", lda.explained_variance_ratio_.round(3))
coordonnees = lda.transform(X_test)  # Projection sur 2 axes (3 classes - 1).
print(pd.DataFrame(coordonnees[:3], columns=["axe1", "axe2"]).round(3))
print("Probabilités a posteriori :", lda.predict_proba(X_test.iloc[:2]).round(3))
PY,
                    'explanations' => [
                        ['title' => 'Importer et charger', 'explanation' => 'Les deux classes d’analyse discriminante sont dans sklearn.discriminant_analysis. Iris fournit quatre mesures quantitatives et trois espèces.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'Découper', 'explanation' => '30 % des fleurs sont réservées au test, avec les mêmes proportions d’espèces grâce à stratify.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Paramétrer les deux modèles', 'explanation' => 'solver="svd" est le solveur par défaut de la LDA, sans calcul explicite de covariance. priors=None utilise les proportions de l’entraînement comme probabilités a priori. reg_param=0 laisse les covariances de la QDA sans régularisation.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Comparer LDA et QDA', 'explanation' => 'Pour chaque modèle : exactitude moyenne en validation croisée à 5 plis sur l’entraînement, ajustement, puis exactitude et matrice de confusion sur le test.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Lecture AFD', 'explanation' => 'explained_variance_ratio_ indique la part de la séparation entre classes portée par chaque axe discriminant. transform projette les fleurs sur ces axes ; predict_proba donne les probabilités a posteriori calculées par la formule de Bayes.', 'line_start' => 26, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'solver', 'role' => 'Méthode de calcul de la LDA : "svd", "lsqr" ou "eigen".', 'effect_if_increased' => 'Sans objet. "lsqr" et "eigen" permettent le paramètre shrinkage (LDA régularisée).', 'starting_value' => '"svd"'],
                        ['name' => 'priors', 'role' => 'Probabilités a priori des classes.', 'effect_if_increased' => 'Augmenter la probabilité a priori d’une classe la fait prédire plus souvent.', 'starting_value' => 'None (proportions observées)'],
                        ['name' => 'reg_param', 'role' => 'Régularisation des covariances de la QDA, entre 0 et 1.', 'effect_if_increased' => 'Covariances rapprochées de l’identité : modèle plus stable sur peu de données, frontières moins courbes.', 'starting_value' => '0, puis 0.01 à 0.5 si instable'],
                        ['name' => 'test_size', 'role' => 'Part des fleurs réservée au test.', 'effect_if_increased' => 'Évaluation plus fiable, moins d’observations pour estimer les covariances.', 'starting_value' => '0.3'],
                    ],
                ],
                [
                    'slug' => 'r-mass',
                    'language' => 'r',
                    'libraries' => ['MASS'],
                    'target_versions' => ['R 4.4', 'MASS 7.3'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(MASS))

fleurs <- read.csv("iris.csv", stringsAsFactors = TRUE)
set.seed(42)
indices <- sample(nrow(fleurs), 105)
entrainement <- fleurs[indices, ]
test <- fleurs[-indices, ]

# LDA : une matrice de covariance commune, frontières linéaires.
lda_modele <- lda(espece ~ ., data = entrainement, prior = c(1, 1, 1) / 3)
print(lda_modele$scaling)  # Coefficients des axes discriminants (AFD).
print(round(lda_modele$svd^2 / sum(lda_modele$svd^2), 3))  # Part de séparation par axe.
pred_lda <- predict(lda_modele, newdata = test)
print(table(reel = test$espece, predit = pred_lda$class))
print(head(round(pred_lda$x, 3), 3))  # Coordonnées sur LD1 et LD2.

# QDA : une covariance par classe, frontières courbes.
qda_modele <- qda(espece ~ ., data = entrainement, prior = c(1, 1, 1) / 3)
pred_qda <- predict(qda_modele, newdata = test)
print(table(reel = test$espece, predit = pred_qda$class))

# Validation croisée « leave-one-out » intégrée (CV = TRUE).
lda_loo <- lda(espece ~ ., data = fleurs, CV = TRUE)
qda_loo <- qda(espece ~ ., data = fleurs, CV = TRUE)
cat("LOO LDA :", round(mean(lda_loo$class == fleurs$espece), 3),
    " LOO QDA :", round(mean(qda_loo$class == fleurs$espece), 3), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => 'MASS fournit lda et qda. On tire 105 fleurs (70 %) pour l’entraînement ; les 45 autres forment le test.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Ajuster la LDA', 'explanation' => 'La formule espece ~ . utilise les quatre mesures. prior fixe des probabilités a priori égales. scaling contient les coefficients des axes LD1 et LD2 ; svd² rapporté à sa somme donne la part de séparation de chaque axe.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Prédire avec la LDA', 'explanation' => 'predict renvoie une liste : class (classe prédite), posterior (probabilités) et x (coordonnées sur les axes discriminants). La table croise réel et prédit.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Ajuster la QDA', 'explanation' => 'qda s’utilise exactement comme lda, mais estime une covariance par espèce ; elle ne fournit pas d’axes discriminants.', 'line_start' => 17, 'line_end' => 20],
                        ['title' => 'Validation leave-one-out', 'explanation' => 'Avec CV = TRUE, chaque fleur est prédite par un modèle ajusté sans elle. On compare les deux exactitudes obtenues sur les 150 fleurs.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'prior', 'role' => 'Probabilités a priori des classes, dans l’ordre des niveaux du facteur.', 'effect_if_increased' => 'Une classe plus probable a priori est prédite plus souvent.', 'starting_value' => 'proportions observées (défaut)'],
                        ['name' => 'CV', 'role' => 'Active la validation croisée leave-one-out et renvoie les classes prédites au lieu du modèle.', 'effect_if_increased' => 'Sans objet : TRUE ou FALSE.', 'starting_value' => 'FALSE pour ajuster, TRUE pour évaluer'],
                        ['name' => 'method', 'role' => 'Estimation des moyennes et covariances ("moment", "mle", "t" robuste).', 'effect_if_increased' => 'Sans objet ; "t" limite l’influence des valeurs aberrantes.', 'starting_value' => '"moment"'],
                    ],
                ],
            ],
        ],
        // 5. ID3, C4.5, C5.0, ctree
        [
            'slug' => 'arbres-id3-c45-c50',
            'title' => 'Arbres ID3, C4.5, C5.0 et arbres d’inférence conditionnelle',
            'level' => 'intermediaire',
            'summary' => 'Connaître les grandes familles d’arbres de décision : gain d’information (ID3), ratio de gain (C4.5, C5.0) et tests statistiques (ctree).',
            'principle' => 'Tous les arbres de décision découpent les données par questions successives ; ils diffèrent par la façon de choisir la question. ID3 (Quinlan, 1986) mesure le désordre d’un nœud par l’entropie et choisit la variable qualitative qui fait le plus baisser l’entropie : c’est le gain d’information. Ce critère favorise les variables à nombreuses modalités. C4.5 corrige ce biais avec le ratio de gain (gain divisé par l’entropie du découpage lui-même), accepte les variables quantitatives, les valeurs manquantes, et élague l’arbre a posteriori. C5.0 est sa version industrielle : plus rapide, avec un mode règles et du boosting (trials). CART, utilisé par scikit-learn et rpart, ne fait que des découpages binaires. Les arbres d’inférence conditionnelle (ctree, package partykit) choisissent chaque découpage par un test statistique d’indépendance entre variable et cible, et s’arrêtent quand aucun test n’est significatif : ils n’ont pas besoin d’élagage et ne favorisent pas les variables à nombreuses modalités.',
            'when_to_use' => [
                'Vous voulez comprendre d’où viennent les critères d’entropie et de gain utilisés par les arbres modernes.',
                'Vos variables sont qualitatives avec des modalités multiples : C5.0 et ctree font des branches par groupes de modalités sans encodage préalable.',
                'Vous voulez un arbre dont chaque découpage est justifié par un test statistique (ctree), ou un jeu de règles lisibles (C5.0 avec rules = TRUE).',
            ],
            'when_to_avoid' => [
                'Vous cherchez la meilleure performance prédictive : un ensemble d’arbres (forêt, boosting) fera mieux.',
                'Vous utilisez ID3 sur des variables à très nombreuses modalités (identifiant, code postal) : le gain d’information les choisit à tort.',
                'Les observations sont très nombreuses et les variables continues : les tests de ctree deviennent tous significatifs et l’arbre grossit beaucoup.',
            ],
            'result_reading' => 'En Python, la première ligne donne l’entropie de la survie (un peu moins de 1 bit, car environ un tiers des passagers a survécu). Les trois lignes suivantes donnent le gain d’information et le ratio de gain de chaque variable : sexe doit avoir le gain le plus élevé, puis classe, puis age. Le ratio de gain peut changer l’ordre, car classe a quatre modalités et est donc pénalisée par son entropie de découpage. export_text affiche ensuite l’arbre binaire de scikit-learn, dont la racine porte sur le sexe, et l’exactitude de test, autour de 0,78 sur ce jeu. En R, summary(C5.0) affiche l’arbre en texte puis un tableau d’erreurs sur l’entraînement et l’usage des variables (attribute usage) ; le mode règles liste des règles « si… alors classe » avec leur effectif et leur confiance (lift). print(ctree) décrit chaque nœud avec sa règle, son effectif (n) et son erreur ; chaque découpage correspond à une p-valeur inférieure à alpha. Les exactitudes des deux arbres sont proches : l’intérêt est dans la lecture, pas dans le score.',
            'report_sentence' => 'Un arbre C5.0 (minCases = 20) appris sur la classe, le sexe et l’âge des passagers classe correctement [valeur] % des passagers du jeu de test ; le premier découpage porte sur le sexe.',
            'common_errors' => [
                'Calculer les gains d’information sur toutes les données avant de découper en entraînement et test : faites-le sur l’entraînement.',
                'Croire que scikit-learn implémente ID3 ou C4.5 : il implémente CART (découpages binaires), seul le critère entropy est commun.',
                'Encoder en indicatrices des variables que C5.0 ou ctree traitent nativement : vous perdez les branches par groupes de modalités.',
                'Interpréter le seuil alpha de ctree comme une garantie sur l’arbre entier : chaque nœud fait un test, avec une correction de Bonferroni par défaut.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'decision-tree',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-interpreter', 'outil-scikit-learn', 'outil-pandas', 'outil-c50', 'outil-partykit'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier, export_text

titanic = pd.read_csv("titanic.csv")  # classe, sexe, age, survie.
train, test = train_test_split(titanic, test_size=0.25, stratify=titanic["survie"], random_state=42)

def entropie(etiquettes):
    p = etiquettes.value_counts(normalize=True)
    return float(-(p * np.log2(p)).sum())

def criteres(donnees, variable, cible="survie"):
    poids = donnees[variable].value_counts(normalize=True)
    h_apres = sum(poids[m] * entropie(donnees.loc[donnees[variable] == m, cible]) for m in poids.index)
    gain = entropie(donnees[cible]) - h_apres  # Gain d'information (ID3).
    info_decoupage = float(-(poids * np.log2(poids)).sum())
    return gain, gain / info_decoupage  # Ratio de gain (C4.5).

print("Entropie de survie :", round(entropie(train["survie"]), 3))
for variable in ["classe", "sexe", "age"]:
    gain, ratio = criteres(train, variable)
    print(f"{variable:7s} gain = {gain:.3f}   ratio de gain = {ratio:.3f}")

# Arbre binaire de scikit-learn (CART) avec le critère d'entropie.
X_train = pd.get_dummies(train[["classe", "sexe", "age"]], dtype=int)
X_test = pd.get_dummies(test[["classe", "sexe", "age"]], dtype=int)
arbre = DecisionTreeClassifier(criterion="entropy", max_depth=3, min_samples_leaf=20, random_state=42)
arbre.fit(X_train, train["survie"])
print(export_text(arbre, feature_names=list(X_train.columns)))
print("Exactitude test :", round(arbre.score(X_test, test["survie"]), 3))
PY,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => 'titanic.csv contient trois variables qualitatives et la survie. On réserve un quart des passagers pour le test, en gardant la proportion de survivants.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Entropie', 'explanation' => 'value_counts(normalize=True) donne les proportions p de chaque modalité ; l’entropie vaut -somme(p × log2 p). Elle est nulle pour un nœud pur et vaut 1 bit pour deux classes à 50/50.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Gain et ratio de gain', 'explanation' => 'h_apres est l’entropie moyenne des sous-groupes créés par la variable, pondérée par leur taille. Le gain d’information (ID3) est la baisse d’entropie ; le ratio de gain (C4.5) le divise par l’entropie du découpage, qui grandit avec le nombre de modalités.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'Comparer les variables', 'explanation' => 'On affiche l’entropie de départ puis les deux critères pour chaque variable, calculés sur l’entraînement uniquement. ID3 placerait à la racine la variable de plus grand gain.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Arbre scikit-learn', 'explanation' => 'scikit-learn n’accepte que des nombres : get_dummies crée une indicatrice par modalité. criterion="entropy" utilise le gain d’information, mais avec des découpages binaires (CART). export_text affiche les règles, score l’exactitude sur le test.', 'line_start' => 25, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'criterion', 'role' => 'Mesure d’impureté : "entropy" (gain d’information), "gini" ou "log_loss".', 'effect_if_increased' => 'Sans objet : entropie et Gini donnent souvent des arbres proches.', 'starting_value' => '"entropy"'],
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale de l’arbre.', 'effect_if_increased' => 'Arbre plus détaillé, risque de surapprentissage.', 'starting_value' => '3'],
                        ['name' => 'min_samples_leaf', 'role' => 'Effectif minimal de chaque feuille.', 'effect_if_increased' => 'Arbre plus petit et plus stable.', 'starting_value' => '20'],
                        ['name' => 'test_size', 'role' => 'Part des passagers réservée au test.', 'effect_if_increased' => 'Évaluation plus fiable, moins de données pour apprendre.', 'starting_value' => '0.25'],
                    ],
                ],
                [
                    'slug' => 'r-c50-partykit',
                    'language' => 'r',
                    'libraries' => ['C50', 'partykit'],
                    'target_versions' => ['R 4.4', 'C50 0.1.8', 'partykit 1.2'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(C50)
  library(partykit)
})

titanic <- read.csv("titanic.csv", stringsAsFactors = TRUE)
set.seed(42)
indices <- sample(nrow(titanic), round(0.75 * nrow(titanic)))
entrainement <- titanic[indices, ]
test <- titanic[-indices, ]

# C5.0 : successeur de C4.5 (ratio de gain, branches multiples, élagage).
arbre_c50 <- C5.0(survie ~ classe + sexe + age, data = entrainement,
                  control = C5.0Control(minCases = 20, CF = 0.25))
print(summary(arbre_c50))
pred_c50 <- predict(arbre_c50, newdata = test)
cat("Exactitude C5.0 :", round(mean(pred_c50 == test$survie), 3), "\n")

# Version en règles « si... alors... ».
regles <- C5.0(survie ~ classe + sexe + age, data = entrainement, rules = TRUE)
print(summary(regles))

# Arbre d'inférence conditionnelle : chaque découpage est un test statistique.
arbre_ctree <- ctree(survie ~ classe + sexe + age, data = entrainement,
                     control = ctree_control(alpha = 0.05, minbucket = 20))
print(arbre_ctree)
pred_ctree <- predict(arbre_ctree, newdata = test)
cat("Exactitude ctree :", round(mean(pred_ctree == test$survie), 3), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => 'stringsAsFactors = TRUE transforme les colonnes texte en facteurs, ce qu’attendent C5.0 et ctree. On tire 75 % des passagers pour l’entraînement.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Arbre C5.0', 'explanation' => 'C5.0 construit l’arbre avec le ratio de gain et peut regrouper des modalités dans une même branche. C5.0Control fixe l’effectif minimal par feuille (minCases) et le niveau de confiance de l’élagage (CF). summary affiche l’arbre, les erreurs d’entraînement et l’usage des variables.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Évaluer C5.0', 'explanation' => 'predict donne la classe prédite pour chaque passager du test ; la moyenne des bonnes réponses est l’exactitude.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Mode règles', 'explanation' => 'rules = TRUE transforme l’arbre en règles indépendantes, souvent plus courtes que les chemins de l’arbre ; summary les liste avec leur couverture et leur confiance.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Arbre d’inférence conditionnelle', 'explanation' => 'ctree teste à chaque nœud l’indépendance entre la survie et chaque variable ; il découpe sur la variable la plus significative si sa p-valeur corrigée est inférieure à alpha, sinon il s’arrête. print affiche les nœuds ; predict et l’exactitude se lisent comme pour C5.0.', 'line_start' => 23, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'minCases', 'role' => 'Nombre minimal d’observations dans au moins deux branches d’un découpage C5.0.', 'effect_if_increased' => 'Arbre plus petit et plus stable.', 'starting_value' => '2 (défaut), 20 pour un arbre lisible'],
                        ['name' => 'CF', 'role' => 'Facteur de confiance de l’élagage C5.0.', 'effect_if_increased' => 'Élagage plus faible, arbre plus grand.', 'starting_value' => '0.25'],
                        ['name' => 'rules', 'role' => 'Produit un ensemble de règles au lieu d’un arbre.', 'effect_if_increased' => 'Sans objet : TRUE ou FALSE.', 'starting_value' => 'FALSE'],
                        ['name' => 'trials', 'role' => 'Nombre d’itérations de boosting de C5.0 (non utilisé ici, 1 par défaut).', 'effect_if_increased' => 'Modèle plus performant mais moins lisible.', 'starting_value' => '1, puis 10'],
                        ['name' => 'alpha (ctree_control)', 'role' => 'Seuil de p-valeur pour accepter un découpage.', 'effect_if_increased' => 'Plus de découpages acceptés, arbre plus grand.', 'starting_value' => '0.05'],
                        ['name' => 'minbucket', 'role' => 'Effectif minimal d’une feuille de ctree.', 'effect_if_increased' => 'Arbre plus petit.', 'starting_value' => '7 (défaut), 20'],
                    ],
                ],
            ],
        ],
        // 6. CatBoost
        [
            'slug' => 'catboost',
            'title' => 'CatBoost : boosting avec variables catégorielles natives',
            'level' => 'intermediaire',
            'summary' => 'Entraîner un gradient boosting qui traite directement les variables qualitatives, sans encodage préalable, avec CatBoost en Python et en R.',
            'principle' => 'CatBoost (Yandex) est une implémentation du gradient boosting d’arbres, comme XGBoost et LightGBM : des arbres peu profonds sont ajoutés un par un, chacun corrigeant les erreurs des précédents. Sa particularité est le traitement des variables catégorielles (d’où son nom, categorical boosting). Au lieu d’indicatrices, il remplace chaque modalité par une statistique de la cible (target statistics), par exemple le taux de survie observé pour cette modalité. Pour éviter que cette statistique utilise la ligne qu’elle doit prédire (une fuite de données), il la calcule dans un ordre aléatoire, en n’utilisant que les lignes « précédentes » : c’est le boosting ordonné. CatBoost construit aussi des arbres symétriques (oblivious trees), où la même question est posée à tous les nœuds d’un même niveau, ce qui les rend rapides à évaluer et peu sensibles au surapprentissage. Les réglages par défaut donnent souvent de bons résultats.',
            'when_to_use' => [
                'Vos données contiennent des variables qualitatives, surtout avec beaucoup de modalités (ville, produit, code métier).',
                'Vous voulez un boosting performant avec peu de réglages.',
                'Vous voulez éviter d’écrire vous-même un encodage par la cible, avec le risque de fuite qu’il comporte.',
            ],
            'when_to_avoid' => [
                'Le jeu est petit et un modèle simple (régression logistique, arbre) suffit et s’explique mieux.',
                'Vous devez déployer dans un environnement où le package n’est pas disponible (en R, CatBoost ne s’installe pas depuis le CRAN).',
                'Les données sont uniquement numériques : LightGBM ou XGBoost sont des choix équivalents, souvent plus rapides.',
            ],
            'result_reading' => 'En Python, avec verbose=200, CatBoost affiche une ligne toutes les 200 itérations avec la perte d’apprentissage et l’AUC de validation (learn, test, best). L’apprentissage s’arrête dès que l’AUC de validation ne progresse plus pendant 50 itérations : la meilleure itération est souvent petite sur un jeu aussi simple (quelques dizaines à quelques centaines). L’AUC de test doit être nettement au-dessus de 0,5 ; sur ce jeu, attendez-vous à une valeur autour de 0,75. Elle est limitée par l’information disponible : trois variables qualitatives seulement, donc 14 profils de passagers différents. Le tableau d’importance (Feature Id, Importances) classe les variables, sexe en tête, puis classe, puis age ; les importances somment à 100. La dernière ligne donne la probabilité de survie d’une femme adulte de deuxième classe, qui doit être élevée. En R, la sortie est silencieuse pendant l’apprentissage ; vous lisez l’AUC de test, l’importance par variable et le nombre d’arbres conservés.',
            'report_sentence' => 'Un modèle CatBoost (profondeur 4, taux d’apprentissage 0,05, arrêt précoce sur un jeu de validation) atteint une AUC de [valeur] sur le jeu de test ; le sexe est la variable la plus importante.',
            'common_errors' => [
                'Oublier de déclarer les variables catégorielles (cat_features en Python) : des colonnes texte provoquent une erreur, des codes numériques sont traités comme des nombres.',
                'Utiliser le jeu de test comme eval_set pour l’arrêt précoce : le score de test devient optimiste. Gardez un jeu de validation séparé.',
                'Encoder soi-même les variables en indicatrices avant CatBoost : on perd l’intérêt de ses statistiques de cible.',
                'Comparer CatBoost à d’autres modèles sans fixer random_seed ni le même découpage.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-catboost', 'outil-scikit-learn', 'outil-proc'],
            'variants' => [
                [
                    'slug' => 'python-catboost',
                    'language' => 'python',
                    'libraries' => ['pandas', 'catboost', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'catboost 1.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from catboost import CatBoostClassifier, Pool
from sklearn.metrics import roc_auc_score
from sklearn.model_selection import train_test_split

titanic = pd.read_csv("titanic.csv")
variables = ["classe", "sexe", "age"]  # Trois variables qualitatives, sans encodage.
X = titanic[variables]
y = (titanic["survie"] == "oui").astype(int)
X_temp, X_test, y_temp, y_test = train_test_split(X, y, test_size=0.2, stratify=y, random_state=42)
X_train, X_valid, y_train, y_valid = train_test_split(
    X_temp, y_temp, test_size=0.25, stratify=y_temp, random_state=42
)

pool_train = Pool(X_train, y_train, cat_features=variables)
pool_valid = Pool(X_valid, y_valid, cat_features=variables)
pool_test = Pool(X_test, y_test, cat_features=variables)

modele = CatBoostClassifier(
    iterations=1000, learning_rate=0.05, depth=4, l2_leaf_reg=3,
    loss_function="Logloss", eval_metric="AUC",
    random_seed=42, verbose=200,
)
modele.fit(pool_train, eval_set=pool_valid, early_stopping_rounds=50, use_best_model=True)

print("Meilleure itération :", modele.get_best_iteration())
proba = modele.predict_proba(pool_test)[:, 1]
print("AUC test :", round(roc_auc_score(y_test, proba), 3))
print(modele.get_feature_importance(prettified=True))

# Prédire pour un nouveau passager : les modalités restent du texte.
nouveau = pd.DataFrame({"classe": ["2e"], "sexe": ["femme"], "age": ["adulte"]})
print("Probabilité de survie :", round(modele.predict_proba(nouveau)[0, 1], 3))
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'Les trois variables restent des colonnes texte. La cible est codée 1 pour un survivant.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Trois jeux : entraînement, validation, test', 'explanation' => 'Un premier découpage met 20 % de côté pour le test final ; un second prend un quart du reste comme validation, qui servira à l’arrêt précoce. Le test n’intervient donc dans aucun choix.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Déclarer les catégorielles', 'explanation' => 'Pool regroupe données, cible et liste des colonnes catégorielles. CatBoost calculera lui-même ses statistiques de cible ordonnées pour ces colonnes.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Paramétrer et entraîner', 'explanation' => 'Jusqu’à 1000 arbres de profondeur 4, ajoutés avec un pas de 0,05 et une pénalité L2 sur les feuilles. La perte Logloss correspond à une classification binaire ; l’AUC est suivie sur la validation. early_stopping_rounds arrête après 50 itérations sans progrès et use_best_model garde la meilleure.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Évaluer et interpréter', 'explanation' => 'get_best_iteration donne le nombre d’arbres retenus. predict_proba renvoie deux colonnes (non, oui) : on garde la seconde pour l’AUC. get_feature_importance(prettified=True) renvoie un tableau trié des importances.', 'line_start' => 26, 'line_end' => 29],
                        ['title' => 'Prédire un nouveau cas', 'explanation' => 'Le modèle mémorise quelles colonnes sont catégorielles : un DataFrame avec les modalités en texte suffit.', 'line_start' => 31, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'cat_features', 'role' => 'Noms ou positions des colonnes catégorielles.', 'effect_if_increased' => 'Sans objet : toute colonne qualitative doit y figurer.', 'starting_value' => 'liste des colonnes texte'],
                        ['name' => 'iterations', 'role' => 'Nombre maximal d’arbres.', 'effect_if_increased' => 'Plus de capacité ; sans arrêt précoce, risque de surapprentissage.', 'starting_value' => '1000 avec arrêt précoce'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre.', 'effect_if_increased' => 'Apprentissage plus rapide mais moins fin ; il faut alors moins d’arbres.', 'starting_value' => '0.03 à 0.1'],
                        ['name' => 'depth', 'role' => 'Profondeur des arbres symétriques.', 'effect_if_increased' => 'Interactions plus complexes, calcul plus long, risque de surapprentissage.', 'starting_value' => '4 à 6'],
                        ['name' => 'l2_leaf_reg', 'role' => 'Pénalité L2 sur les valeurs des feuilles.', 'effect_if_increased' => 'Modèle plus lisse, moins de surapprentissage.', 'starting_value' => '3'],
                        ['name' => 'early_stopping_rounds', 'role' => 'Nombre d’itérations sans amélioration avant l’arrêt.', 'effect_if_increased' => 'Laisse plus de chances de progresser, entraînement plus long.', 'starting_value' => '50'],
                    ],
                ],
                [
                    'slug' => 'r-catboost',
                    'language' => 'r',
                    'libraries' => ['catboost', 'pROC'],
                    'target_versions' => ['R 4.4', 'catboost 1.2', 'pROC 1.18'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(catboost)  # Installé depuis les binaires publiés par CatBoost (absent du CRAN).
  library(pROC)
})

titanic <- read.csv("titanic.csv", stringsAsFactors = TRUE)  # Facteurs = catégorielles.
set.seed(42)
ordre <- sample(nrow(titanic))
test <- titanic[ordre[1:440], ]
valid <- titanic[ordre[441:880], ]
entrainement <- titanic[ordre[881:nrow(titanic)], ]
variables <- c("classe", "sexe", "age")

creer_pool <- function(d) {
  catboost.load_pool(d[, variables], label = as.integer(d$survie == "oui"))
}
pool_train <- creer_pool(entrainement)
pool_valid <- creer_pool(valid)
pool_test <- creer_pool(test)

parametres <- list(
  loss_function = "Logloss", eval_metric = "AUC",
  iterations = 1000, learning_rate = 0.05, depth = 4, l2_leaf_reg = 3,
  od_type = "Iter", od_wait = 50, use_best_model = TRUE,
  random_seed = 42, logging_level = "Silent"
)
modele <- catboost.train(pool_train, pool_valid, params = parametres)

proba <- catboost.predict(modele, pool_test, prediction_type = "Probability")
cat("AUC test :", round(as.numeric(auc(test$survie, proba, quiet = TRUE)), 3), "\n")
print(catboost.get_feature_importance(modele, pool = pool_train))
cat("Arbres conservés :", modele$tree_count, "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les packages', 'explanation' => 'catboost s’installe depuis les binaires publiés sur le dépôt GitHub de CatBoost (par exemple avec remotes::install_url) ; pROC sert à calculer l’AUC.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Trois jeux', 'explanation' => 'Les colonnes texte deviennent des facteurs : CatBoost traite automatiquement les facteurs d’un data.frame comme catégoriels. Un ordre aléatoire répartit les 2201 passagers en test (440), validation (440) et entraînement (le reste).', 'line_start' => 6, 'line_end' => 12],
                        ['title' => 'Créer les pools', 'explanation' => 'catboost.load_pool associe les variables et la cible numérique 0/1. La petite fonction évite de répéter le code pour les trois jeux.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Paramétrer et entraîner', 'explanation' => 'Mêmes réglages qu’en Python. od_type = "Iter" et od_wait = 50 activent l’arrêt précoce sur le pool de validation passé en second argument ; logging_level = "Silent" supprime le journal.', 'line_start' => 21, 'line_end' => 27],
                        ['title' => 'Évaluer', 'explanation' => 'prediction_type = "Probability" renvoie la probabilité de survie ; auc la compare aux vraies étiquettes. L’importance des variables et le nombre d’arbres conservés terminent la sortie.', 'line_start' => 29, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'od_type / od_wait', 'role' => 'Détecteur de surapprentissage : arrêt après od_wait itérations sans amélioration sur la validation.', 'effect_if_increased' => 'Un od_wait plus grand prolonge l’apprentissage.', 'starting_value' => '"Iter", 50'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre.', 'effect_if_increased' => 'Apprentissage plus rapide, moins fin.', 'starting_value' => '0.05'],
                        ['name' => 'depth', 'role' => 'Profondeur des arbres symétriques.', 'effect_if_increased' => 'Interactions plus complexes, risque de surapprentissage.', 'starting_value' => '4 à 6'],
                        ['name' => 'l2_leaf_reg', 'role' => 'Pénalité L2 sur les feuilles.', 'effect_if_increased' => 'Modèle plus lisse.', 'starting_value' => '3'],
                        ['name' => 'prediction_type', 'role' => 'Forme de la prédiction : "Class", "Probability" ou "RawFormulaVal" (score brut).', 'effect_if_increased' => 'Sans objet.', 'starting_value' => '"Probability"'],
                    ],
                ],
            ],
        ],
        // 7. SVR
        [
            'slug' => 'svr-regression-vecteurs-support',
            'title' => 'SVR : régression à vecteurs de support',
            'level' => 'intermediaire',
            'summary' => 'Prédire une valeur numérique avec une SVM : les erreurs plus petites que epsilon sont ignorées (tube epsilon), seules les autres comptent.',
            'principle' => 'La SVR (support vector regression) adapte les SVM à la régression. Elle cherche une fonction aussi « plate » (simple) que possible, entourée d’un tube de demi-largeur epsilon. Les observations situées à l’intérieur du tube ne coûtent rien : une erreur de moins de epsilon est considérée comme acceptable. Les observations hors du tube sont pénalisées proportionnellement à leur distance au tube, avec un poids C. Seules les observations sur le bord ou hors du tube déterminent la solution : ce sont les vecteurs de support. Avec un noyau (radial le plus souvent), la fonction peut être non linéaire. La perte linéaire hors du tube rend la SVR moins sensible aux valeurs aberrantes que les moindres carrés. En contrepartie, le calcul croît vite avec le nombre d’observations (de l’ordre du carré ou du cube), ce qui la limite à quelques dizaines de milliers de lignes.',
            'when_to_use' => [
                'La relation entre variables et cible est non linéaire et le jeu compte au plus quelques milliers à dizaines de milliers de lignes.',
                'Une tolérance d’erreur a un sens métier : en dessous d’un certain écart, une erreur n’a pas d’importance.',
                'Quelques valeurs extrêmes de la cible ne doivent pas dominer l’ajustement.',
            ],
            'when_to_avoid' => [
                'Le jeu dépasse quelques dizaines de milliers de lignes : le temps de calcul explose, préférez le boosting ou un modèle linéaire.',
                'Vous avez besoin de coefficients interprétables ou d’intervalles de prédiction : la SVR n’en fournit pas.',
                'Les variables ne sont pas mises à l’échelle : le noyau radial devient dominé par les variables de grande amplitude.',
            ],
            'result_reading' => 'Vous devez voir les meilleurs paramètres retenus (C et epsilon) puis l’erreur absolue moyenne. La MAE s’exprime en centaines de milliers de dollars : une valeur autour de 0,4 sur ces données signifie environ 40 000 dollars d’erreur moyenne. La MAE de validation croisée et celle du test doivent être proches ; un test bien meilleur ou bien pire signale un découpage peu représentatif. Le nombre de vecteurs de support est un indicateur important : s’il approche le nombre d’observations d’entraînement, epsilon est trop petit (presque tous les points sont hors du tube) ; s’il est très faible, epsilon est trop large et le modèle ignore beaucoup d’information. La part de points dans le tube est le complément de cette information. Attention à l’unité de epsilon : scikit-learn ne met pas la cible à l’échelle, epsilon est donc en unités de valeur_mediane ; e1071 centre et réduit la cible par défaut, son epsilon est en écarts-types de la cible, d’où la conversion dans le code R.',
            'report_sentence' => 'Une SVR à noyau radial (C = [valeur], epsilon = [valeur]) réglée par validation croisée à 5 plis obtient une MAE de [valeur] (centaines de milliers de dollars) sur le jeu de test ; [part] % des observations d’entraînement sont des vecteurs de support.',
            'common_errors' => [
                'Oublier de mettre les variables à l’échelle : un pipeline avec StandardScaler est indispensable en Python.',
                'Ignorer l’unité de epsilon : en Python, il est dans l’unité de la cible ; dans e1071 avec scale = TRUE, il est en écarts-types de la cible.',
                'Lancer une SVR sur des centaines de milliers de lignes : échantillonnez, ou passez à LinearSVR, au boosting ou au SGD.',
                'Régler C et gamma sur le jeu de test au lieu d’une validation croisée sur l’entraînement.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'margin',
            'taxonomies' => ['domaine-machine-learning', 'objectif-regression', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-e1071'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import GridSearchCV, train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.svm import SVR

logements = pd.read_csv("logements_californie.csv")
echantillon = logements.sample(n=4000, random_state=42)  # La SVR passe mal à l'échelle.
X = echantillon.drop(columns="valeur_mediane")
y = echantillon["valeur_mediane"]
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, random_state=42)

pipeline = make_pipeline(StandardScaler(), SVR(kernel="rbf", gamma="scale"))
grille = {
    "svr__C": [1, 3, 10],
    "svr__epsilon": [0.05, 0.1, 0.3],
}
recherche = GridSearchCV(pipeline, grille, cv=5, scoring="neg_mean_absolute_error", n_jobs=-1)
recherche.fit(X_train, y_train)
print("Meilleurs paramètres :", recherche.best_params_)
print("MAE validation croisée :", round(-recherche.best_score_, 3))

meilleur = recherche.best_estimator_
svr = meilleur.named_steps["svr"]
print("Vecteurs de support :", len(svr.support_), "sur", len(X_train))
print("MAE test :", round(mean_absolute_error(y_test, meilleur.predict(X_test)), 3))

# Points dans le tube : leur erreur est inférieure à epsilon et ne coûte rien.
erreurs = (y_train - meilleur.predict(X_train)).abs()
print("Part dans le tube :", round((erreurs <= svr.epsilon).mean(), 3))
PY,
                    'explanations' => [
                        ['title' => 'Charger un échantillon', 'explanation' => 'On tire 4000 quartiers au hasard, car le temps de calcul de la SVR croît très vite avec le nombre de lignes, puis on réserve un quart pour le test.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Pipeline et grille', 'explanation' => 'Le pipeline centre et réduit les variables avant la SVR à noyau radial. gamma="scale" fixe la largeur du noyau à partir de la variance des données. La grille croise trois valeurs de C et trois de epsilon ; le préfixe svr__ désigne l’étape du pipeline.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Recherche par validation croisée', 'explanation' => 'GridSearchCV ajuste les 9 combinaisons sur 5 plis et garde celle de plus petite MAE (le score est négatif par convention : plus grand est meilleur). n_jobs=-1 utilise tous les cœurs.', 'line_start' => 19, 'line_end' => 22],
                        ['title' => 'Évaluer le meilleur modèle', 'explanation' => 'best_estimator_ est réajusté sur tout l’entraînement. support_ donne les indices des vecteurs de support. La MAE de test mesure la généralisation.', 'line_start' => 24, 'line_end' => 27],
                        ['title' => 'Vérifier le tube', 'explanation' => 'On calcule la part des observations d’entraînement dont l’erreur absolue est au plus epsilon : ce sont celles qui ne pèsent pas dans la solution.', 'line_start' => 29, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'C', 'role' => 'Poids des erreurs hors du tube face à la simplicité de la fonction.', 'effect_if_increased' => 'Fonction qui suit davantage les données, risque de surapprentissage.', 'starting_value' => '1 à 10'],
                        ['name' => 'epsilon', 'role' => 'Demi-largeur du tube, dans l’unité de la cible.', 'effect_if_increased' => 'Moins de vecteurs de support, modèle plus simple, mais moins précis.', 'starting_value' => '0.1 (environ 5 à 10 % de l’écart-type de la cible)'],
                        ['name' => 'kernel / gamma', 'role' => 'Type de noyau et largeur du noyau radial.', 'effect_if_increased' => 'Un gamma plus grand rend la fonction plus locale et plus sinueuse.', 'starting_value' => '"rbf", "scale"'],
                        ['name' => 'n (échantillon)', 'role' => 'Nombre de lignes utilisées pour limiter le temps de calcul.', 'effect_if_increased' => 'Modèle souvent meilleur, temps de calcul qui croît plus vite que n.', 'starting_value' => '4000'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071'],
                    'target_versions' => ['R 4.4', 'e1071 1.7'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(e1071))

logements <- read.csv("logements_californie.csv")
set.seed(42)
echantillon <- logements[sample(nrow(logements), 4000), ]
indices <- sample(nrow(echantillon), 3000)
entrainement <- echantillon[indices, ]
test <- echantillon[-indices, ]

# Réglage de C (cost) et epsilon par validation croisée à 5 plis.
reglage <- tune(
  svm, valeur_mediane ~ ., data = entrainement,
  type = "eps-regression", kernel = "radial",
  ranges = list(cost = c(1, 3, 10), epsilon = c(0.05, 0.1, 0.3)),
  tunecontrol = tune.control(cross = 5)
)
print(reglage$best.parameters)

modele <- reglage$best.model  # Réajusté sur tout l'entraînement.
cat("Vecteurs de support :", modele$tot.nSV, "sur", nrow(entrainement), "\n")
predictions <- predict(modele, newdata = test)
cat("MAE test :", round(mean(abs(test$valeur_mediane - predictions)), 3), "\n")
cat("RMSE test :", round(sqrt(mean((test$valeur_mediane - predictions)^2)), 3), "\n")

# e1071 réduit aussi la cible : epsilon est en écarts-types de valeur_mediane.
largeur <- modele$epsilon * modele$y.scale$"scaled:scale"
erreurs <- abs(entrainement$valeur_mediane - predict(modele, entrainement))
cat("Part dans le tube :", round(mean(erreurs <= largeur), 3), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Charger un échantillon', 'explanation' => '4000 quartiers tirés au hasard, dont 3000 pour l’entraînement et 1000 pour le test.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Régler par validation croisée', 'explanation' => 'tune ajuste svm pour chaque combinaison de ranges et estime l’erreur quadratique moyenne par validation croisée à 5 plis. type = "eps-regression" choisit la SVR ; kernel = "radial" le noyau gaussien. best.parameters affiche la combinaison retenue.', 'line_start' => 10, 'line_end' => 17],
                        ['title' => 'Évaluer', 'explanation' => 'best.model est réajusté sur tout l’entraînement. tot.nSV donne le nombre de vecteurs de support. On calcule MAE et RMSE sur le test.', 'line_start' => 19, 'line_end' => 23],
                        ['title' => 'Vérifier le tube', 'explanation' => 'Avec scale = TRUE (défaut), e1071 centre et réduit aussi la cible : on multiplie epsilon par l’écart-type mémorisé dans y.scale pour revenir à l’unité de valeur_mediane, puis on compte les points dont l’erreur est inférieure à cette demi-largeur.', 'line_start' => 25, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'cost', 'role' => 'Équivalent de C : poids des erreurs hors du tube.', 'effect_if_increased' => 'Ajustement plus serré, risque de surapprentissage.', 'starting_value' => '1 à 10'],
                        ['name' => 'epsilon', 'role' => 'Demi-largeur du tube, en écarts-types de la cible quand scale = TRUE.', 'effect_if_increased' => 'Moins de vecteurs de support, modèle plus simple.', 'starting_value' => '0.1'],
                        ['name' => 'gamma', 'role' => 'Largeur du noyau radial (non réglée ici : 1 / nombre de variables par défaut).', 'effect_if_increased' => 'Fonction plus locale et plus sinueuse.', 'starting_value' => '1 / p'],
                        ['name' => 'cross (tune.control)', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation plus stable, calcul plus long.', 'starting_value' => '5 ou 10'],
                    ],
                ],
            ],
        ],
        // 8. Ridge à noyau
        [
            'slug' => 'regression-ridge-noyau',
            'title' => 'Régression ridge à noyau (kernel ridge)',
            'level' => 'avance',
            'summary' => 'Combiner la pénalité ridge et l’astuce du noyau pour ajuster une régression non linéaire en forme fermée, avec KernelRidge.',
            'principle' => 'La régression ridge ajoute aux moindres carrés une pénalité sur la taille des coefficients. L’astuce du noyau (kernel trick) permet de faire la même chose dans un espace de variables transformées, éventuellement de dimension infinie, sans jamais calculer ces variables : il suffit de connaître la similarité k(x, x’) entre deux observations, par exemple le noyau gaussien exp(-gamma × distance²). La prédiction devient une somme pondérée des similarités avec toutes les observations d’entraînement ; les poids (coefficients duaux) s’obtiennent en résolvant un seul système linéaire de taille n × n. Le modèle est donc proche de la SVR, avec deux différences : la perte est quadratique (pas de tube epsilon) et la solution utilise toutes les observations, pas seulement des vecteurs de support. Il est aussi très proche d’un processus gaussien, dont il donne la moyenne de prédiction sans l’incertitude.',
            'when_to_use' => [
                'La relation est non linéaire, les variables sont numériques et le jeu compte au plus quelques milliers de lignes.',
                'Vous voulez une solution exacte, sans optimisation itérative, rapide à ajuster pour une taille modérée.',
                'Vous cherchez une référence non linéaire simple avant un processus gaussien ou une SVR.',
            ],
            'when_to_avoid' => [
                'Le jeu dépasse quelques dizaines de milliers de lignes : la matrice n × n ne tient plus en mémoire (passez à une approximation de Nyström ou à un autre modèle).',
                'Vous avez besoin d’un modèle interprétable : les coefficients duaux ne se lisent pas comme des effets de variables.',
                'Les données contiennent des valeurs aberrantes de la cible : la perte quadratique les laisse peser fortement.',
            ],
            'result_reading' => 'Vous devez voir d’abord la MAE de la ridge linéaire, la référence (autour de 0,5 en centaines de milliers de dollars sur ces données). La recherche affiche les meilleurs alpha et gamma : si la valeur retenue est au bord de la grille (par exemple le plus petit alpha), élargissez la grille dans cette direction. La MAE de la ridge à noyau doit être nettement plus faible que celle de la ridge linéaire, car le prix dépend de façon non linéaire de la position (latitude, longitude) et du revenu. Si elle n’est pas meilleure, le noyau est probablement mal réglé (gamma trop grand, chaque point ne « voit » que lui-même). La forme des coefficients duaux est (3000,) : un coefficient par observation d’entraînement, ce qui rappelle que le modèle stocke tout l’entraînement pour prédire.',
            'report_sentence' => 'Une régression ridge à noyau gaussien (alpha = [valeur], gamma = [valeur], réglés par validation croisée à 5 plis) réduit la MAE de test de [valeur] (ridge linéaire) à [valeur].',
            'common_errors' => [
                'Oublier la mise à l’échelle : le noyau gaussien repose sur des distances.',
                'Appliquer KernelRidge à tout un gros jeu : mémoire et temps croissent avec n² et n³.',
                'Confondre alpha de KernelRidge (pénalité ridge) et alpha d’autres modèles, ou gamma du noyau et paramètre de pénalité.',
                'Choisir alpha et gamma sur le test : ils interagissent fortement et se règlent ensemble par validation croisée.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-regression', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.kernel_ridge import KernelRidge
from sklearn.linear_model import Ridge
from sklearn.metrics import mean_absolute_error
from sklearn.model_selection import GridSearchCV, train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

logements = pd.read_csv("logements_californie.csv")
echantillon = logements.sample(n=4000, random_state=42)  # Matrice de noyau n x n : rester modeste.
X = echantillon.drop(columns="valeur_mediane")
y = echantillon["valeur_mediane"]
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, random_state=42)

# Référence : ridge linéaire.
ridge = make_pipeline(StandardScaler(), Ridge(alpha=1.0)).fit(X_train, y_train)
print("MAE ridge linéaire :", round(mean_absolute_error(y_test, ridge.predict(X_test)), 3))

# Ridge à noyau gaussien : même pénalité, mais dans un espace de fonctions non linéaires.
pipeline = make_pipeline(StandardScaler(), KernelRidge(kernel="rbf"))
grille = {
    "kernelridge__alpha": [0.01, 0.1, 1.0],
    "kernelridge__gamma": [0.01, 0.05, 0.2],
}
recherche = GridSearchCV(pipeline, grille, cv=5, scoring="neg_mean_absolute_error")
recherche.fit(X_train, y_train)
print("Meilleurs paramètres :", recherche.best_params_)
meilleur = recherche.best_estimator_
print("MAE ridge à noyau :", round(mean_absolute_error(y_test, meilleur.predict(X_test)), 3))

# Le modèle garde un coefficient par observation d'entraînement.
print("Coefficients duaux :", meilleur.named_steps["kernelridge"].dual_coef_.shape)
PY,
                    'explanations' => [
                        ['title' => 'Charger un échantillon', 'explanation' => 'Le noyau demande une matrice 3000 × 3000 sur l’entraînement : on se limite à 4000 quartiers tirés au hasard, dont un quart pour le test.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Référence linéaire', 'explanation' => 'Une ridge linéaire sur variables centrées réduites donne le point de comparaison. alpha est sa pénalité.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Pipeline et grille', 'explanation' => 'KernelRidge avec kernel="rbf" utilise le noyau gaussien. La grille croise trois pénalités alpha et trois largeurs gamma ; le préfixe kernelridge__ désigne l’étape du pipeline.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Régler et évaluer', 'explanation' => 'GridSearchCV teste les 9 combinaisons par validation croisée à 5 plis sur la MAE, puis réajuste la meilleure sur tout l’entraînement. On compare sa MAE de test à celle de la référence.', 'line_start' => 25, 'line_end' => 29],
                        ['title' => 'Coefficients duaux', 'explanation' => 'dual_coef_ contient un poids par observation d’entraînement : la prédiction d’un nouveau point est la somme de ces poids multipliés par sa similarité avec chaque point d’entraînement.', 'line_start' => 31, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'alpha', 'role' => 'Force de la pénalité ridge.', 'effect_if_increased' => 'Fonction plus lisse, moins de surapprentissage, mais biais plus grand.', 'starting_value' => '0.1 à 1'],
                        ['name' => 'kernel', 'role' => 'Fonction de similarité : "rbf", "laplacian", "polynomial", "linear"…', 'effect_if_increased' => 'Sans objet ; "linear" redonne une ridge linéaire.', 'starting_value' => '"rbf"'],
                        ['name' => 'gamma', 'role' => 'Inverse de la largeur du noyau gaussien.', 'effect_if_increased' => 'Similarités plus locales, fonction plus sinueuse, risque de surapprentissage.', 'starting_value' => '1 / nombre de variables'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation plus stable, calcul plus long.', 'starting_value' => '5'],
                    ],
                ],
            ],
        ],
        // 9. Processus gaussiens
        [
            'slug' => 'processus-gaussiens',
            'title' => 'Processus gaussiens : prédire avec une incertitude',
            'level' => 'avance',
            'summary' => 'Prédire une valeur numérique avec un intervalle d’incertitude qui s’élargit loin des données, grâce à un processus gaussien.',
            'principle' => 'Un processus gaussien est une loi de probabilité sur des fonctions. On suppose que les valeurs de la fonction en deux points sont d’autant plus corrélées que ces points sont proches ; le noyau (kernel) fixe cette corrélation, par exemple le noyau gaussien RBF de longueur caractéristique l. Après avoir observé des données, on obtient une loi a posteriori : pour chaque nouveau point, une moyenne (la prédiction) et un écart-type (l’incertitude). Près des observations, l’écart-type est petit ; loin d’elles, il revient vers l’incertitude a priori. Les hyperparamètres du noyau (amplitude, longueur, niveau de bruit) sont estimés en maximisant la vraisemblance marginale. La moyenne prédite est identique à celle d’une régression ridge à noyau ; l’apport du processus gaussien est l’incertitude. Le coût de calcul croît comme n³, ce qui réserve la méthode aux jeux de quelques milliers de points au plus.',
            'when_to_use' => [
                'Vous avez peu de données coûteuses (expériences, simulations) et l’incertitude de chaque prédiction compte autant que la prédiction.',
                'Vous voulez savoir où mesurer ensuite : l’écart-type indique les zones mal connues (optimisation bayésienne).',
                'La fonction à apprendre est lisse et vous voulez exprimer cette hypothèse par le choix du noyau.',
            ],
            'when_to_avoid' => [
                'Le jeu dépasse quelques milliers d’observations : le calcul en n³ devient prohibitif sans approximation.',
                'Les variables sont nombreuses (plusieurs dizaines) : la notion de proximité perd son sens et le noyau devient difficile à régler.',
                'Le bruit n’est pas à peu près gaussien et constant : les intervalles annoncés seront faux.',
            ],
            'result_reading' => 'En Python, la première ligne affiche le noyau ajusté, par exemple une amplitude au carré, une longueur caractéristique et un niveau de bruit : la longueur doit être de l’ordre de 1 (la sinusoïde varie sur cette échelle) et le niveau de bruit proche de 0,04, la variance du bruit simulé (0,2²), à la normalisation de y près. La log-vraisemblance marginale sert à comparer des noyaux entre eux, pas à juger le modèle seul. Le tableau des prédictions est la partie essentielle : aux points x = 0,5 ; 3 ; 5 et 9,5, situés dans la zone observée, la prédiction est proche de sin(x) et l’intervalle à 95 % est étroit. Aux points x = -2 et 12, hors de la zone, la prédiction revient vers la moyenne des données et l’intervalle devient très large : le modèle signale qu’il ne sait pas. Les tirages a posteriori donnent trois fonctions plausibles : elles se ressemblent là où les données sont nombreuses. En R, le tableau a la même lecture ; les erreurs de validation croisée permettent de comparer les trois valeurs de sigma.',
            'report_sentence' => 'Un processus gaussien à noyau RBF avec bruit blanc, dont les hyperparamètres ont été estimés par maximum de vraisemblance marginale (longueur caractéristique [valeur]), prédit [valeur] en x = [valeur] avec un intervalle à 95 % de [borne basse ; borne haute].',
            'common_errors' => [
                'Oublier le terme de bruit (WhiteKernel ou alpha) : le modèle passe exactement par chaque point et l’incertitude est sous-estimée.',
                'Interpréter l’intervalle loin des données comme une prévision fiable : il dit seulement que le modèle ignore la réponse.',
                'Laisser les bornes par défaut des hyperparamètres sans vérifier l’avertissement de convergence : la longueur peut se bloquer sur une borne.',
                'Appliquer un processus gaussien exact à des dizaines de milliers de points : utilisez une approximation ou un autre modèle.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'domaine-methodes-avancees', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-scikit-learn', 'outil-numpy', 'outil-kernlab'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
from sklearn.gaussian_process import GaussianProcessRegressor
from sklearn.gaussian_process.kernels import RBF, ConstantKernel, WhiteKernel

rng = np.random.default_rng(42)
x = np.sort(rng.uniform(0, 10, 30)).reshape(-1, 1)  # 30 mesures, une variable.
y = np.sin(x).ravel() + rng.normal(0, 0.2, 30)       # Signal + bruit.

noyau = (
    ConstantKernel(1.0, (1e-2, 1e2))
    * RBF(length_scale=1.0, length_scale_bounds=(1e-2, 1e2))
    + WhiteKernel(noise_level=0.1, noise_level_bounds=(1e-4, 1.0))
)
gp = GaussianProcessRegressor(kernel=noyau, normalize_y=True, n_restarts_optimizer=5, random_state=42)
gp.fit(x, y)
print("Noyau ajusté :", gp.kernel_)
print("Log-vraisemblance marginale :", round(gp.log_marginal_likelihood_value_, 3))

# Prédire avec un écart-type : il grandit loin des données.
x_nouveaux = np.array([[-2.0], [0.5], [3.0], [5.0], [9.5], [12.0]])
moyenne, ecart_type = gp.predict(x_nouveaux, return_std=True)
for xi, m, s in zip(x_nouveaux.ravel(), moyenne, ecart_type):
    print(f"x = {xi:5.1f}   prédiction = {m:6.3f}   IC 95 % = [{m - 1.96 * s:6.3f} ; {m + 1.96 * s:6.3f}]")

# Tirer des fonctions plausibles a posteriori.
grille = np.linspace(0, 10, 5).reshape(-1, 1)
tirages = gp.sample_y(grille, n_samples=3, random_state=42)
print(np.round(tirages, 2))
PY,
                    'explanations' => [
                        ['title' => 'Simuler des données', 'explanation' => '30 abscisses tirées entre 0 et 10, une sinusoïde et un bruit gaussien d’écart-type 0,2. scikit-learn attend une matrice de variables, d’où reshape(-1, 1).', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Composer le noyau', 'explanation' => 'ConstantKernel règle l’amplitude, RBF la régularité (longueur caractéristique) et WhiteKernel le bruit de mesure. Chaque hyperparamètre a une valeur de départ et des bornes de recherche.', 'line_start' => 9, 'line_end' => 13],
                        ['title' => 'Ajuster', 'explanation' => 'fit estime les hyperparamètres en maximisant la vraisemblance marginale. normalize_y centre et réduit la cible ; n_restarts_optimizer relance l’optimisation depuis 5 points de départ supplémentaires pour éviter un optimum local. kernel_ contient le noyau ajusté.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Prédire avec incertitude', 'explanation' => 'return_std=True renvoie l’écart-type de chaque prédiction, qui inclut ici le bruit estimé par WhiteKernel. L’intervalle à 95 % est moyenne ± 1,96 écart-type. Les points choisis sont dans et hors de la zone observée.', 'line_start' => 19, 'line_end' => 23],
                        ['title' => 'Tirages a posteriori', 'explanation' => 'sample_y tire trois fonctions compatibles avec les données, évaluées en 5 points : leur dispersion illustre l’incertitude.', 'line_start' => 25, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'length_scale', 'role' => 'Distance sur laquelle la fonction varie notablement (noyau RBF).', 'effect_if_increased' => 'Fonction plus lisse ; trop grande, elle ignore les variations réelles.', 'starting_value' => '1.0, estimée ensuite'],
                        ['name' => 'noise_level', 'role' => 'Variance du bruit de mesure (WhiteKernel).', 'effect_if_increased' => 'Le modèle suit moins chaque point et ses intervalles s’élargissent.', 'starting_value' => '0.1, estimée ensuite'],
                        ['name' => 'normalize_y', 'role' => 'Centre et réduit la cible avant l’ajustement.', 'effect_if_increased' => 'Sans objet : True est conseillé quand la cible n’est pas centrée.', 'starting_value' => 'True'],
                        ['name' => 'n_restarts_optimizer', 'role' => 'Nombre de relances de l’optimisation des hyperparamètres.', 'effect_if_increased' => 'Moins de risque d’optimum local, calcul plus long.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-kernlab',
                    'language' => 'r',
                    'libraries' => ['kernlab'],
                    'target_versions' => ['R 4.4', 'kernlab 0.9'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(kernlab))

set.seed(42)
x <- sort(runif(30, 0, 10))
y <- sin(x) + rnorm(30, sd = 0.2)

# Noyau gaussien exp(-sigma * |x - x'|^2) ; var est la variance du bruit.
gp <- gausspr(
  x = matrix(x), y = y,
  kernel = "rbfdot", kpar = list(sigma = 0.5),
  var = 0.04, variance.model = TRUE, scaled = FALSE
)
print(gp)

x_nouveaux <- matrix(c(-2, 0.5, 3, 5, 9.5, 12))
moyenne <- predict(gp, x_nouveaux)
ecart_type <- predict(gp, x_nouveaux, type = "sdeviation")
resultats <- data.frame(
  x = x_nouveaux[, 1],
  prediction = round(as.numeric(moyenne), 3),
  borne_basse = round(as.numeric(moyenne - 1.96 * ecart_type), 3),
  borne_haute = round(as.numeric(moyenne + 1.96 * ecart_type), 3)
)
print(resultats)

# kernlab n'estime pas sigma : comparer quelques valeurs par validation croisée.
for (s in c(0.05, 0.5, 5)) {
  modele <- gausspr(matrix(x), y, kernel = "rbfdot", kpar = list(sigma = s),
                    var = 0.04, scaled = FALSE, cross = 5)
  cat("sigma =", s, " erreur de validation croisée :", round(cross(modele), 4), "\n")
}
RCODE,
                    'explanations' => [
                        ['title' => 'Simuler des données', 'explanation' => 'Mêmes données qu’en Python dans leur principe : 30 abscisses entre 0 et 10, une sinusoïde et un bruit d’écart-type 0,2 (les tirages diffèrent d’un langage à l’autre).', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Ajuster le processus gaussien', 'explanation' => 'gausspr attend une matrice de variables. rbfdot est le noyau gaussien ; dans kernlab il s’écrit exp(-sigma × distance²), donc sigma = 0,5 correspond à une longueur caractéristique de 1. var fixe la variance du bruit (0,2² = 0,04). variance.model = TRUE garde ce qu’il faut pour calculer l’écart-type des prédictions ; scaled = FALSE évite que les variables et la cible soient réduites.', 'line_start' => 7, 'line_end' => 13],
                        ['title' => 'Prédire avec incertitude', 'explanation' => 'predict donne la moyenne ; type = "sdeviation" donne l’écart-type. Le tableau rassemble prédiction et bornes de l’intervalle à 95 %.', 'line_start' => 15, 'line_end' => 24],
                        ['title' => 'Choisir sigma', 'explanation' => 'Contrairement à scikit-learn, kernlab n’estime pas les hyperparamètres par vraisemblance marginale. On compare donc trois valeurs de sigma par validation croisée à 5 plis (argument cross, lu par la fonction cross()).', 'line_start' => 26, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'sigma (kpar)', 'role' => 'Inverse du carré de la largeur du noyau gaussien (à un facteur 2 près).', 'effect_if_increased' => 'Fonction plus locale et plus sinueuse, risque de surapprentissage.', 'starting_value' => '0.5 ici ; "automatic" estime une valeur par heuristique'],
                        ['name' => 'var', 'role' => 'Variance du bruit de mesure.', 'effect_if_increased' => 'Ajustement plus lisse, moins collé aux points.', 'starting_value' => '0.001 (défaut), à adapter au bruit attendu'],
                        ['name' => 'variance.model', 'role' => 'Conserve les éléments nécessaires au calcul des écarts-types.', 'effect_if_increased' => 'Sans objet : TRUE pour obtenir l’incertitude.', 'starting_value' => 'TRUE'],
                        ['name' => 'cross', 'role' => 'Nombre de plis de la validation croisée calculée à l’ajustement.', 'effect_if_increased' => 'Estimation plus stable, calcul plus long.', 'starting_value' => '5'],
                    ],
                ],
            ],
        ],
        // 10. Régression isotonique
        [
            'slug' => 'regression-isotonique',
            'title' => 'Régression isotonique : un ajustement monotone sans forme imposée',
            'level' => 'intermediaire',
            'summary' => 'Ajuster une fonction croissante (ou décroissante) en escalier, sans supposer de forme linéaire ou polynomiale, avec IsotonicRegression et isoreg.',
            'principle' => 'La régression isotonique cherche, parmi toutes les fonctions croissantes, celle qui est la plus proche des données au sens des moindres carrés. Elle n’impose aucune forme (droite, courbe) : seulement la monotonie. Le résultat est une fonction en escalier : une suite de paliers constants. L’algorithme PAVA (pool adjacent violators algorithm) la calcule simplement : on parcourt les points triés par x ; chaque fois que deux voisins violent l’ordre (le second plus bas que le premier), on les remplace par leur moyenne, et on recommence jusqu’à ce que la suite soit croissante. La méthode est utile quand on sait que la relation est monotone (dose et effet, score et probabilité) sans connaître sa forme. Son usage le plus courant en machine learning est la calibration des probabilités : transformer un score en probabilité tout en respectant l’ordre des scores.',
            'when_to_use' => [
                'Vous savez que la relation est monotone (plus de dose, plus d’effet) mais pas sous quelle forme.',
                'Vous voulez recalibrer les scores d’un classifieur en probabilités, avec assez de données (au moins quelques centaines de cas).',
                'Vous cherchez une description non paramétrique d’une tendance croissante, sans choisir de degré ni de lissage.',
            ],
            'when_to_avoid' => [
                'La relation peut monter puis descendre : la contrainte de monotonie produit alors un ajustement absurde (un long palier).',
                'Vous avez plusieurs variables explicatives : la régression isotonique classique ne traite qu’une variable.',
                'Les données sont peu nombreuses : les paliers suivent le bruit, surtout aux extrémités (préférez la calibration sigmoïde).',
            ],
            'result_reading' => 'Vous devez voir d’abord le nombre de paliers distincts, nettement inférieur au nombre de points (60) : les points voisins qui violaient l’ordre ont été regroupés. La ligne suivante doit afficher True : l’ajustement ne descend jamais. La MSE isotonique (erreur quadratique moyenne) est plus faible que la MSE linéaire, car la fonction est libre de suivre la courbure du logarithme ; elle est mesurée sur les données d’entraînement, donc optimiste. Les prédictions aux nouveaux points sont croissantes ; hors de l’intervalle observé (x = -1 et x = 12), elles sont bornées à la première et à la dernière valeur ajustée, sans extrapolation. Différence entre langages : scikit-learn interpole linéairement entre paliers, alors que la fonction en escalier de R reste constante jusqu’au palier suivant. Les trois probabilités recalibrées doivent être proches de 0,04, 0,25 et 0,64, les carrés des scores, à l’erreur d’échantillonnage près.',
            'report_sentence' => 'Une régression isotonique croissante de la réponse sur la dose ([n] points, [k] paliers) réduit l’erreur quadratique moyenne de [valeur] (droite) à [valeur], ce qui indique une relation monotone non linéaire.',
            'common_errors' => [
                'Utiliser la régression isotonique pour prévoir hors de l’intervalle observé : elle ne fait que prolonger le dernier palier.',
                'Juger le modèle sur la MSE d’entraînement : avec de nombreux paliers, il suit le bruit ; évaluez sur un jeu séparé.',
                'Calibrer un classifieur avec isotonique sur trop peu de cas : la calibration sigmoïde (Platt) est plus stable.',
                'Oublier que la monotonie est une hypothèse forte : vérifiez-la d’abord sur un nuage de points.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'domaine-regression', 'objectif-regression', 'etape-entrainer', 'outil-scikit-learn', 'outil-numpy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
from sklearn.isotonic import IsotonicRegression
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_squared_error

rng = np.random.default_rng(42)
x = np.sort(rng.uniform(0, 10, 60))
y = 3 * np.log1p(x) + rng.normal(0, 0.6, 60)  # Tendance croissante, non linéaire, bruitée.

iso = IsotonicRegression(increasing=True, out_of_bounds="clip")
y_iso = iso.fit_transform(x, y)
lineaire = LinearRegression().fit(x.reshape(-1, 1), y)
y_lin = lineaire.predict(x.reshape(-1, 1))

print("Paliers distincts :", len(np.unique(y_iso)), "pour", len(x), "points")
print("Ajustement toujours croissant :", bool(np.all(np.diff(y_iso) >= 0)))
print("MSE isotonique :", round(mean_squared_error(y, y_iso), 3))
print("MSE linéaire   :", round(mean_squared_error(y, y_lin), 3))

# Prédire : interpolation linéaire entre paliers, valeurs bornées hors de [min, max].
x_nouveaux = np.array([-1.0, 0.5, 2.0, 5.0, 9.0, 12.0])
print(np.round(iso.predict(x_nouveaux), 3))

# Usage fréquent : recalibrer des scores en probabilités (croissantes).
scores = rng.uniform(0, 1, 500)
issues = (rng.uniform(0, 1, 500) < scores**2).astype(int)  # Vraie probabilité = score au carré.
calibreur = IsotonicRegression(y_min=0, y_max=1, out_of_bounds="clip").fit(scores, issues)
print(np.round(calibreur.predict([0.2, 0.5, 0.8]), 3))
PY,
                    'explanations' => [
                        ['title' => 'Simuler une tendance monotone', 'explanation' => '60 points dont la réponse suit 3 × log(1 + x) plus un bruit : la relation est croissante mais courbe.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Ajuster les deux modèles', 'explanation' => 'IsotonicRegression avec increasing=True impose une fonction croissante ; fit_transform ajuste et renvoie les valeurs ajustées. Une régression linéaire sert de comparaison ; elle attend une matrice, d’où reshape.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Comparer', 'explanation' => 'On compte les paliers, on vérifie que les écarts successifs sont tous positifs ou nuls, puis on compare les erreurs quadratiques moyennes des deux ajustements.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Prédire', 'explanation' => 'predict interpole entre les paliers ; out_of_bounds="clip" ramène les points hors de l’intervalle d’apprentissage à la valeur du bord.', 'line_start' => 20, 'line_end' => 22],
                        ['title' => 'Calibrer des probabilités', 'explanation' => '500 scores dont la vraie probabilité de succès est le carré du score. La régression isotonique, bornée entre 0 et 1 par y_min et y_max, apprend la correspondance croissante entre score et fréquence observée.', 'line_start' => 24, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'increasing', 'role' => 'Sens de la monotonie : True, False ou "auto" (déterminé par la corrélation de Spearman).', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'True'],
                        ['name' => 'out_of_bounds', 'role' => 'Comportement hors de l’intervalle d’apprentissage : "nan", "clip" ou "raise".', 'effect_if_increased' => 'Sans objet ; "clip" évite les valeurs manquantes.', 'starting_value' => '"clip"'],
                        ['name' => 'y_min / y_max', 'role' => 'Bornes imposées aux valeurs ajustées.', 'effect_if_increased' => 'Sans objet ; 0 et 1 pour des probabilités.', 'starting_value' => 'None ; 0 et 1 en calibration'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => [],
                    'target_versions' => ['R 4.4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
set.seed(42)
x <- sort(runif(60, 0, 10))
y <- 3 * log1p(x) + rnorm(60, sd = 0.6)  # Tendance croissante, non linéaire, bruitée.

iso <- isoreg(x, y)            # Algorithme PAVA (pool adjacent violators).
y_iso <- iso$yf                # Valeurs ajustées, dans l'ordre des x croissants.
lineaire <- lm(y ~ x)

cat("Paliers distincts :", length(unique(y_iso)), "pour", length(x), "points\n")
cat("Ajustement toujours croissant :", all(diff(y_iso) >= 0), "\n")
cat("MSE isotonique :", round(mean((y - y_iso)^2), 3), "\n")
cat("MSE linéaire   :", round(mean(residuals(lineaire)^2), 3), "\n")

# Prédire : isoreg n'a pas de predict(), on passe par une fonction en escalier.
escalier <- as.stepfun(iso)
x_nouveaux <- c(-1, 0.5, 2, 5, 9, 12)
print(round(escalier(x_nouveaux), 3))

# Recalibrer des scores en probabilités.
scores <- runif(500)
issues <- as.integer(runif(500) < scores^2)  # Vraie probabilité = score au carré.
calibreur <- as.stepfun(isoreg(scores, issues))
print(round(calibreur(c(0.2, 0.5, 0.8)), 3))
RCODE,
                    'explanations' => [
                        ['title' => 'Simuler une tendance monotone', 'explanation' => '60 points triés par x, avec une réponse croissante et courbe plus un bruit gaussien.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Ajuster', 'explanation' => 'isoreg applique l’algorithme PAVA ; yf contient les valeurs ajustées dans l’ordre des x croissants (ici déjà triés, elles s’alignent donc sur y). lm donne la droite de comparaison.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Comparer', 'explanation' => 'On compte les paliers distincts, on vérifie la monotonie avec diff, puis on compare les erreurs quadratiques moyennes.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Prédire', 'explanation' => 'isoreg ne fournit pas de méthode predict : as.stepfun transforme l’ajustement en fonction en escalier que l’on appelle sur de nouvelles valeurs. Hors de l’intervalle, elle renvoie la première ou la dernière valeur ajustée.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Calibrer des probabilités', 'explanation' => 'Même principe qu’en Python : des issues 0/1 tirées avec une probabilité égale au carré du score, puis une fonction en escalier croissante qui estime cette probabilité. isoreg trie lui-même les scores.', 'line_start' => 19, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'x, y (isoreg)', 'role' => 'Variable explicative et réponse ; isoreg ajuste toujours une fonction croissante.', 'effect_if_increased' => 'Sans objet ; pour une relation décroissante, ajustez sur -y puis changez le signe.', 'starting_value' => 'vecteurs numériques'],
                        ['name' => 'as.stepfun', 'role' => 'Convertit l’ajustement en fonction utilisable pour prédire.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'appliqué à l’objet isoreg'],
                        ['name' => 'sd (bruit simulé)', 'role' => 'Écart-type du bruit ajouté à la tendance.', 'effect_if_increased' => 'Plus de violations de l’ordre, donc des paliers plus longs et moins nombreux.', 'starting_value' => '0.6'],
                    ],
                ],
            ],
        ],
        // 11. Multi-classes
        [
            'slug' => 'multi-classes-un-contre-tous',
            'title' => 'Classification multi-classes : un contre tous, un contre un',
            'level' => 'intermediaire',
            'summary' => 'Étendre un classifieur binaire à plus de deux classes, en entraînant un modèle par classe (un contre tous) ou par paire de classes (un contre un).',
            'principle' => 'Certains algorithmes ne savent séparer que deux classes (SVM, perceptron, régression logistique binaire). Pour K classes, deux stratégies existent. Un contre tous (one-vs-rest, OvR) entraîne K modèles : chacun sépare une classe de toutes les autres réunies ; pour prédire, on retient la classe dont le modèle donne le score le plus élevé. Un contre un (one-vs-one, OvO) entraîne un modèle pour chaque paire de classes, soit K × (K - 1) / 2 modèles ; chacun vote pour l’une des deux classes et la classe qui recueille le plus de votes l’emporte. OvR demande moins de modèles, mais chacun voit des classes déséquilibrées ; OvO demande plus de modèles, chacun sur moins de données. D’autres algorithmes sont nativement multi-classes : arbres, forêts, k plus proches voisins, régression logistique multinomiale (softmax). Les bibliothèques choisissent souvent la stratégie à votre place : les SVM de scikit-learn et de e1071 font du un contre un en interne.',
            'when_to_use' => [
                'Votre algorithme préféré est binaire (SVM, perceptron) et la cible a plus de deux classes.',
                'Vous voulez un score par classe interprétable (OvR) ou chaque modèle sur un sous-problème plus simple (OvO).',
                'Vous voulez comprendre ce que fait une bibliothèque quand elle reçoit une cible à plusieurs classes.',
            ],
            'when_to_avoid' => [
                'L’algorithme est nativement multi-classes (arbre, forêt, régression multinomiale) : l’envelopper n’apporte rien.',
                'Le nombre de classes est très grand : OvO devient coûteux (4950 modèles pour 100 classes).',
                'Une observation peut appartenir à plusieurs classes à la fois : c’est un problème multi-labels, pas multi-classes.',
            ],
            'result_reading' => 'En Python, vous devez voir une ligne par stratégie avec le nombre de modèles entraînés : 3 pour un contre tous (un par espèce), 3 pour un contre un (3 × 2 / 2 paires, le même nombre par coïncidence pour 3 classes) et 1 pour la régression multinomiale native. Les trois exactitudes sur Iris sont élevées et proches (souvent au-dessus de 0,9) : le choix de la stratégie compte peu sur un problème aussi simple. Le tableau decision_function donne, pour trois fleurs, un score par espèce : la prédiction est la colonne du score maximal ; un score négatif signifie que le modèle « cette classe contre les autres » vote contre. La matrice de confusion du SVM se lit lignes = vraies espèces. En R, le tableau des probabilités un contre tous ne somme pas à 1 par ligne (les trois modèles sont indépendants) ; les valeurs de décision du SVM ont une colonne par paire (setosa/versicolor, setosa/virginica, versicolor/virginica).',
            'report_sentence' => 'Avec une stratégie un contre tous (trois régressions logistiques binaires), l’exactitude sur le jeu de test atteint [valeur], contre [valeur] en un contre un ; les confusions concernent versicolor et virginica.',
            'common_errors' => [
                'Comparer directement les scores de modèles un contre tous non calibrés : leurs échelles peuvent différer.',
                'Croire que les probabilités un contre tous somment à 1 : il faut les normaliser si on en a besoin.',
                'Envelopper un SVM dans OneVsOneClassifier alors que SVC fait déjà du un contre un : vous doublez le travail sans gain.',
                'Oublier que chaque modèle un contre tous voit une classe minoritaire face aux autres : surveillez le rappel par classe.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'confusion-matrix',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base', 'outil-e1071'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.multiclass import OneVsOneClassifier, OneVsRestClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.svm import SVC

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece")
y = iris["espece"]
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.3, stratify=y, random_state=42)

base = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
strategies = {
    "un contre tous": OneVsRestClassifier(base),
    "un contre un": OneVsOneClassifier(base),
    "multinomiale native": base,
}
for nom, modele in strategies.items():
    modele.fit(X_train, y_train)
    nb = len(modele.estimators_) if hasattr(modele, "estimators_") else 1
    print(f"{nom:20s} modèles = {nb}   exactitude = {accuracy_score(y_test, modele.predict(X_test)):.3f}")

# Un contre tous : un score par classe, la classe retenue est celle du score maximal.
ovr = strategies["un contre tous"]
print(pd.DataFrame(ovr.decision_function(X_test.iloc[:3]), columns=ovr.classes_).round(2))

# Les SVM de scikit-learn font du un contre un en interne.
svm = make_pipeline(StandardScaler(), SVC(kernel="rbf", decision_function_shape="ovr")).fit(X_train, y_train)
print(confusion_matrix(y_test, svm.predict(X_test)))
PY,
                    'explanations' => [
                        ['title' => 'Importer et charger', 'explanation' => 'sklearn.multiclass fournit les deux enveloppes OneVsRestClassifier et OneVsOneClassifier. Iris compte trois espèces ; 30 % des fleurs vont au test.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Trois stratégies', 'explanation' => 'Le même pipeline (mise à l’échelle puis régression logistique) est enveloppé en un contre tous, en un contre un, ou utilisé seul : la régression logistique de scikit-learn est alors multinomiale. Les enveloppes clonent le modèle de base, qui n’est donc pas modifié.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Ajuster et compter les modèles', 'explanation' => 'estimators_ contient les modèles binaires entraînés par une enveloppe ; un pipeline seul n’a pas cet attribut, d’où la valeur 1. On affiche aussi l’exactitude de test.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Scores un contre tous', 'explanation' => 'decision_function renvoie une colonne par classe ; la prédiction correspond au score maximal de chaque ligne.', 'line_start' => 26, 'line_end' => 28],
                        ['title' => 'Le cas des SVM', 'explanation' => 'SVC entraîne en interne un modèle par paire de classes. decision_function_shape="ovr" ne change que la forme des scores renvoyés (une colonne par classe), pas l’entraînement.', 'line_start' => 30, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'estimator (premier argument)', 'role' => 'Classifieur binaire à dupliquer.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'un pipeline complet'],
                        ['name' => 'decision_function_shape', 'role' => 'Forme des scores de SVC : "ovr" (une colonne par classe) ou "ovo" (une par paire).', 'effect_if_increased' => 'Sans objet ; n’influence pas l’entraînement.', 'starting_value' => '"ovr"'],
                        ['name' => 'max_iter', 'role' => 'Itérations maximales de l’optimiseur de la régression logistique.', 'effect_if_increased' => 'Évite les avertissements de non-convergence.', 'starting_value' => '1000'],
                        ['name' => 'test_size', 'role' => 'Part des fleurs réservée au test.', 'effect_if_increased' => 'Évaluation plus fiable, moins de données d’entraînement.', 'starting_value' => '0.3'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071'],
                    'target_versions' => ['R 4.4', 'e1071 1.7'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(e1071))

fleurs <- read.csv("iris.csv", stringsAsFactors = TRUE)
set.seed(42)
indices <- sample(nrow(fleurs), 105)
entrainement <- fleurs[indices, ]
test <- fleurs[-indices, ]
classes <- levels(fleurs$espece)

# Un contre tous, à la main : une régression logistique binaire par classe.
scores <- sapply(classes, function(classe) {
  donnees <- entrainement
  donnees$cible <- as.integer(donnees$espece == classe)
  modele <- suppressWarnings(glm(cible ~ longueur_petale + largeur_petale,
                                 data = donnees, family = binomial))
  predict(modele, newdata = test, type = "response")
})
print(round(head(scores, 3), 3))
pred_ovr <- factor(classes[max.col(scores)], levels = classes)
cat("Un contre tous, exactitude :", round(mean(pred_ovr == test$espece), 3), "\n")

# Un contre un : svm() de e1071 entraîne choose(3, 2) = 3 modèles et fait voter.
svm_ovo <- svm(espece ~ ., data = entrainement, kernel = "linear", cost = 1)
pred_ovo <- predict(svm_ovo, newdata = test, decision.values = TRUE)
print(head(round(attr(pred_ovo, "decision.values"), 3), 3))
cat("Un contre un, exactitude :", round(mean(pred_ovo == test$espece), 3), "\n")
print(table(reel = test$espece, predit = pred_ovo))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => '105 fleurs pour l’entraînement, 45 pour le test ; classes contient les trois espèces dans l’ordre des niveaux du facteur.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Un modèle par classe', 'explanation' => 'Pour chaque espèce, on crée une cible 1 (cette espèce) / 0 (les autres) et on ajuste une régression logistique sur les deux mesures du pétale. setosa étant parfaitement séparée, glm avertit que des probabilités valent 0 ou 1 : suppressWarnings masque cet avertissement attendu. sapply rassemble les probabilités dans une matrice à une colonne par espèce.', 'line_start' => 10, 'line_end' => 17],
                        ['title' => 'Décider par le score maximal', 'explanation' => 'max.col donne, pour chaque fleur, la colonne de probabilité la plus élevée ; on la traduit en nom d’espèce et on calcule l’exactitude.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Un contre un avec svm()', 'explanation' => 'svm reçoit directement une cible à trois classes et entraîne un modèle par paire. decision.values = TRUE attache les scores de chaque paire à la prédiction ; la table croise réel et prédit.', 'line_start' => 22, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'family = binomial', 'role' => 'Fait de glm une régression logistique binaire.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'binomial'],
                        ['name' => 'kernel', 'role' => 'Noyau du SVM ("linear", "radial", "polynomial").', 'effect_if_increased' => 'Sans objet ; "radial" permet des frontières courbes.', 'starting_value' => '"linear" ici, "radial" par défaut'],
                        ['name' => 'cost', 'role' => 'Pénalité des erreurs de classement du SVM.', 'effect_if_increased' => 'Marge plus étroite, risque de surapprentissage.', 'starting_value' => '1'],
                        ['name' => 'decision.values', 'role' => 'Demande les scores de décision de chaque modèle binaire.', 'effect_if_increased' => 'Sans objet : TRUE ou FALSE.', 'starting_value' => 'TRUE pour inspecter'],
                    ],
                ],
            ],
        ],
        // 12. Multi-labels
        [
            'slug' => 'classification-multi-labels',
            'title' => 'Classification multi-labels : plusieurs étiquettes par observation',
            'level' => 'intermediaire',
            'summary' => 'Prédire plusieurs étiquettes oui/non à la fois pour chaque observation, avec la pertinence binaire et les chaînes de classifieurs.',
            'principle' => 'En classification multi-classes, chaque observation a exactement une classe. En classification multi-labels, elle peut en avoir zéro, une ou plusieurs : un article peut parler à la fois de sport et d’économie, un quartier peut être à la fois cher et ancien. La cible devient une matrice de 0 et de 1, une colonne par étiquette. La stratégie la plus simple, la pertinence binaire (binary relevance), entraîne un classifieur indépendant par étiquette ; elle ignore les liens entre étiquettes. La chaîne de classifieurs (classifier chain) entraîne les modèles l’un après l’autre, chacun recevant en variables supplémentaires les étiquettes précédentes de la chaîne : elle peut exploiter le fait que « cher » et « dense » vont souvent ensemble. L’évaluation demande des métriques adaptées : la perte de Hamming (part des étiquettes mal prédites), l’exactitude stricte (part des observations dont toutes les étiquettes sont justes) et le F1 calculé par étiquette ou globalement.',
            'when_to_use' => [
                'Chaque observation peut porter plusieurs étiquettes simultanément (thèmes d’un texte, symptômes, attributs d’un produit).',
                'Les étiquettes sont liées entre elles et vous voulez en tirer parti (chaîne de classifieurs).',
                'Vous devez évaluer un système d’étiquetage avec des métriques qui tiennent compte des étiquettes partiellement justes.',
            ],
            'when_to_avoid' => [
                'Chaque observation a une seule classe : c’est un problème multi-classes.',
                'Les étiquettes sont ordonnées (faible, moyen, fort) : un modèle ordinal ou une régression convient mieux.',
                'Certaines étiquettes sont extrêmement rares : sans traitement du déséquilibre, leurs modèles prédiront toujours 0.',
            ],
            'result_reading' => 'En Python, la première sortie donne la fréquence de chaque étiquette dans l’entraînement : vérifiez qu’aucune n’est trop rare. Pour chaque stratégie, vous lisez ensuite quatre chiffres. La perte de Hamming est une proportion d’erreurs sur l’ensemble des cases du tableau : plus elle est basse, mieux c’est, et elle doit être inférieure à la fréquence de l’étiquette la plus rare (sinon le modèle ne fait pas mieux que prédire toujours 0). L’exactitude stricte est toujours plus basse, car une seule étiquette fausse suffit à compter l’observation comme ratée. Le F1 par étiquette montre quelles étiquettes sont faciles : « cher » doit être bien prédite grâce au revenu, « ancien » plus difficilement, car l’âge du bâti n’est que faiblement lié aux variables fournies. La chaîne de classifieurs donne des chiffres proches de la pertinence binaire ici ; un gain net indiquerait des liens forts entre étiquettes. En R, la sortie donne le F1 de chaque étiquette, puis la perte de Hamming et l’exactitude stricte, à lire de la même façon.',
            'report_sentence' => 'Un modèle multi-labels par pertinence binaire prédit les trois étiquettes avec une perte de Hamming de [valeur] et une exactitude stricte de [valeur] ; le F1 varie de [valeur] (ancien) à [valeur] (cher).',
            'common_errors' => [
                'Utiliser l’exactitude stricte comme seule métrique : elle est très sévère quand les étiquettes sont nombreuses.',
                'Inclure dans les variables explicatives les colonnes qui ont servi à construire les étiquettes : c’est une fuite de données.',
                'Confondre multi-labels et multi-classes : un modèle multi-classes forcerait un seul choix par observation.',
                'Choisir l’ordre d’une chaîne de classifieurs au hasard sans le dire : le résultat en dépend, essayez plusieurs ordres ou un ensemble de chaînes.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-mlr3'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, f1_score, hamming_loss
from sklearn.model_selection import train_test_split
from sklearn.multioutput import ClassifierChain, MultiOutputClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

logements = pd.read_csv("logements_californie.csv")
# Trois étiquettes oui/non par quartier, qui peuvent être vraies en même temps.
Y = pd.DataFrame({
    "cher": logements["valeur_mediane"] > 2.5,
    "ancien": logements["age_median_logement"] > 30,
    "dense": logements["occupants_moyens"] > 3,
}).astype(int)
X = logements[["revenu_median", "pieces_moyennes", "chambres_moyennes",
               "population", "latitude", "longitude"]]
X_train, X_test, Y_train, Y_test = train_test_split(X, Y, test_size=0.25, random_state=42)
print(Y_train.mean().round(3))  # Fréquence de chaque étiquette.

base = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
modeles = {
    "pertinence binaire": MultiOutputClassifier(base),
    "chaîne de classifieurs": ClassifierChain(base, order=[0, 1, 2], random_state=42),
}
for nom, modele in modeles.items():
    modele.fit(X_train, Y_train)
    Y_pred = modele.predict(X_test).astype(int)
    print(nom)
    print("  perte de Hamming :", round(hamming_loss(Y_test, Y_pred), 3))
    print("  exactitude stricte :", round(accuracy_score(Y_test, Y_pred), 3))
    print("  F1 par étiquette :", f1_score(Y_test, Y_pred, average=None).round(3))
    print("  F1 micro :", round(f1_score(Y_test, Y_pred, average="micro"), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer', 'explanation' => 'sklearn.multioutput fournit MultiOutputClassifier (un modèle par étiquette) et ClassifierChain ; les métriques multi-labels sont dans sklearn.metrics.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Construire la cible multi-labels', 'explanation' => 'Chaque quartier reçoit trois étiquettes 0/1 : cher (valeur supérieure à 250 000 dollars), ancien (âge médian supérieur à 30 ans), dense (plus de 3 occupants par logement). Les trois colonnes qui servent à les définir sont exclues des variables explicatives pour éviter toute fuite.', 'line_start' => 9, 'line_end' => 17],
                        ['title' => 'Découper et décrire', 'explanation' => 'train_test_split découpe X et la matrice Y ensemble. La moyenne de chaque colonne de Y est la fréquence de l’étiquette.', 'line_start' => 18, 'line_end' => 19],
                        ['title' => 'Deux stratégies', 'explanation' => 'Le même pipeline sert de base. MultiOutputClassifier l’entraîne indépendamment pour chaque étiquette ; ClassifierChain les entraîne dans l’ordre donné, chaque modèle recevant les étiquettes précédentes en entrée.', 'line_start' => 21, 'line_end' => 25],
                        ['title' => 'Évaluer', 'explanation' => 'predict renvoie une matrice 0/1 (convertie en entiers par précaution). hamming_loss compte les cases fausses, accuracy_score exige que toute la ligne soit juste, f1_score donne le F1 par étiquette (average=None) ou global (micro).', 'line_start' => 26, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'order', 'role' => 'Ordre des étiquettes dans la chaîne ("random" possible).', 'effect_if_increased' => 'Sans objet ; placer d’abord les étiquettes faciles aide souvent les suivantes.', 'starting_value' => '[0, 1, 2]'],
                        ['name' => 'average (f1_score)', 'role' => 'Mode d’agrégation du F1 : None (par étiquette), "micro", "macro", "samples".', 'effect_if_increased' => 'Sans objet ; "macro" donne le même poids à chaque étiquette, même rare.', 'starting_value' => 'None et "micro"'],
                        ['name' => 'seuils des étiquettes', 'role' => 'Valeurs (2.5, 30, 3) qui transforment les colonnes en étiquettes oui/non.', 'effect_if_increased' => 'Un seuil plus élevé rend l’étiquette plus rare et plus difficile à prédire.', 'starting_value' => 'choisis selon le métier'],
                        ['name' => 'max_iter', 'role' => 'Itérations maximales de la régression logistique.', 'effect_if_increased' => 'Évite les avertissements de non-convergence.', 'starting_value' => '1000'],
                    ],
                ],
                [
                    'slug' => 'r-mlr3',
                    'language' => 'r',
                    'libraries' => ['mlr3'],
                    'target_versions' => ['R 4.4', 'mlr3 0.20'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(mlr3))

logements <- read.csv("logements_californie.csv")
etiquettes <- data.frame(
  cher = logements$valeur_mediane > 2.5,
  ancien = logements$age_median_logement > 30,
  dense = logements$occupants_moyens > 3
)
variables <- logements[, c("revenu_median", "pieces_moyennes", "chambres_moyennes",
                           "population", "latitude", "longitude")]
set.seed(42)
lignes_test <- sort(sample(nrow(logements), round(0.25 * nrow(logements))))
lignes_train <- setdiff(seq_len(nrow(logements)), lignes_test)

# mlr3 n'a pas de tâche multi-labels : pertinence binaire, une tâche par étiquette.
predictions <- list()
for (nom in names(etiquettes)) {
  donnees <- cbind(variables, cible = factor(etiquettes[[nom]], levels = c(FALSE, TRUE)))
  tache <- as_task_classif(donnees, target = "cible", positive = "TRUE", id = nom)
  apprenant <- lrn("classif.rpart", cp = 0.005, maxdepth = 8)
  apprenant$train(tache, row_ids = lignes_train)
  prediction <- apprenant$predict(tache, row_ids = lignes_test)
  cat(nom, ": F1 =", round(prediction$score(msr("classif.fbeta")), 3), "\n")
  predictions[[nom]] <- prediction$response[order(prediction$row_ids)] == "TRUE"
}

Y_pred <- as.matrix(as.data.frame(predictions))
Y_vrai <- as.matrix(etiquettes[lignes_test, ])
cat("Perte de Hamming :", round(mean(Y_pred != Y_vrai), 3), "\n")
cat("Exactitude stricte :", round(mean(rowSums(Y_pred != Y_vrai) == 0), 3), "\n")
RCODE,
                    'explanations' => [
                        ['title' => 'Construire les étiquettes', 'explanation' => 'Mêmes trois étiquettes logiques qu’en Python, et mêmes six variables explicatives, sans les colonnes qui définissent les étiquettes.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Découper une fois pour toutes', 'explanation' => 'Les mêmes lignes de test servent pour les trois étiquettes ; elles sont triées pour que l’ordre des prédictions corresponde à celui des vraies valeurs.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Une tâche par étiquette', 'explanation' => 'mlr3 ne propose pas de tâche multi-labels (l’ancien package mlr en avait une) : on applique la pertinence binaire à la main. Pour chaque étiquette, on crée une tâche de classification binaire dont la classe positive est "TRUE", on entraîne un arbre rpart et on prédit les lignes de test. classif.fbeta donne le F1 de l’étiquette.', 'line_start' => 15, 'line_end' => 25],
                        ['title' => 'Métriques multi-labels', 'explanation' => 'Les prédictions sont rangées dans une matrice logique, comparée case par case à la vraie matrice : la moyenne des différences est la perte de Hamming ; la part des lignes sans aucune différence est l’exactitude stricte.', 'line_start' => 27, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'positive', 'role' => 'Modalité considérée comme positive pour le F1.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => '"TRUE"'],
                        ['name' => 'cp', 'role' => 'Paramètre de complexité de l’arbre rpart.', 'effect_if_increased' => 'Arbre plus petit et plus simple.', 'starting_value' => '0.005'],
                        ['name' => 'maxdepth', 'role' => 'Profondeur maximale de l’arbre.', 'effect_if_increased' => 'Arbre plus détaillé, risque de surapprentissage.', 'starting_value' => '8'],
                        ['name' => 'msr("classif.fbeta")', 'role' => 'Mesure F-bêta, égale au F1 avec beta = 1 (défaut).', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'beta = 1'],
                    ],
                ],
            ],
        ],
        // 13. Semi-supervisé
        [
            'slug' => 'apprentissage-semi-supervise',
            'title' => 'Apprentissage semi-supervisé : self-training et propagation d’étiquettes',
            'level' => 'avance',
            'summary' => 'Tirer parti de nombreuses observations non étiquetées quand seules quelques-unes ont une étiquette, par self-training ou propagation d’étiquettes.',
            'principle' => 'Dans beaucoup de projets, obtenir des données est facile mais les étiqueter coûte cher (un expert doit relire chaque dossier). L’apprentissage semi-supervisé utilise à la fois les quelques observations étiquetées et les nombreuses observations non étiquetées. Le self-training (auto-apprentissage) entraîne un modèle sur les observations étiquetées, prédit les autres, ajoute à l’entraînement celles dont la prédiction est très sûre (probabilité au-dessus d’un seuil), puis recommence. La propagation d’étiquettes construit un graphe où chaque observation est reliée à ses voisines les plus proches ; les étiquettes connues se diffusent le long de ce graphe vers les observations non étiquetées. Ces méthodes reposent sur une hypothèse : des observations proches, ou situées dans un même groupe dense, ont la même étiquette. Si elle est fausse, les données non étiquetées peuvent dégrader le modèle au lieu de l’améliorer.',
            'when_to_use' => [
                'Vous avez beaucoup d’observations mais seule une petite partie est étiquetée (quelques pour cent).',
                'Les classes forment des groupes bien séparés dans l’espace des variables.',
                'L’étiquetage manuel coûte cher et vous voulez savoir si les données non étiquetées apportent un gain avant d’étiqueter davantage.',
            ],
            'when_to_avoid' => [
                'Les classes se chevauchent fortement : le self-training ajoute ses propres erreurs et les renforce.',
                'Les observations étiquetées ne sont pas représentatives des autres (biais de sélection) : la propagation diffuse ce biais.',
                'Étiqueter quelques centaines d’observations de plus est possible à faible coût : c’est souvent plus efficace et plus sûr.',
            ],
            'result_reading' => 'La première ligne indique combien d’observations gardent leur étiquette : environ 10 % des 426 observations d’entraînement, soit une quarantaine. La deuxième donne le nombre d’observations ajoutées par le self-training : il peut être de plusieurs centaines si le modèle est sûr de lui, ou proche de zéro si le seuil est trop strict. Les trois exactitudes de test se comparent entre elles. La référence, entraînée sur la quarantaine d’observations étiquetées seulement, est déjà élevée sur ce jeu facile (souvent au-dessus de 0,9). Un gain du self-training ou de la propagation de quelques points montre que les données non étiquetées aident ; une baisse montre que l’hypothèse de groupes bien séparés n’est pas respectée ou que les pseudo-étiquettes sont fausses. Les chiffres varient selon les observations masquées : répétez avec plusieurs graines avant de conclure.',
            'report_sentence' => 'Avec 10 % d’observations étiquetées, le self-training (seuil de confiance 0,95) porte l’exactitude de test de [valeur] (modèle supervisé sur les seules données étiquetées) à [valeur] ; la propagation d’étiquettes atteint [valeur].',
            'common_errors' => [
                'Évaluer sur des observations dont l’étiquette a été masquée puis devinée : gardez un jeu de test étiqueté et séparé.',
                'Oublier de coder les observations non étiquetées par -1, la convention de scikit-learn.',
                'Fixer un seuil de confiance trop bas : le modèle s’entraîne sur ses propres erreurs (biais de confirmation).',
                'Conclure sur une seule répétition : le gain dépend fortement des observations étiquetées tirées.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'domaine-methodes-avancees', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-numpy'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.semi_supervised import LabelSpreading, SelfTrainingClassifier

cancer = pd.read_csv("cancer_sein.csv")
X = cancer.drop(columns="diagnostic")
y = (cancer["diagnostic"] == "maligne").astype(int).to_numpy()
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, stratify=y, random_state=42)

# On ne garde l'étiquette que de 10 % des observations : -1 signifie « inconnue ».
rng = np.random.default_rng(42)
inconnue = rng.random(len(y_train)) < 0.9
y_partiel = y_train.copy()
y_partiel[inconnue] = -1
print("Étiquettes connues :", (~inconnue).sum(), "sur", len(y_partiel))

def nouveau_modele():
    return make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))

# Référence : apprentissage supervisé sur les seules observations étiquetées.
reference = nouveau_modele().fit(X_train[~inconnue], y_train[~inconnue])

# Self-training : le modèle étiquette lui-même les cas dont il est sûr, puis se réentraîne.
auto = SelfTrainingClassifier(nouveau_modele(), threshold=0.95, max_iter=10)
auto.fit(X_train, y_partiel)
print("Ajoutées par self-training :", int((auto.labeled_iter_ > 0).sum()))

# Propagation d'étiquettes : les étiquettes se diffusent dans un graphe de voisins.
propagation = make_pipeline(StandardScaler(), LabelSpreading(kernel="knn", n_neighbors=7, alpha=0.2))
propagation.fit(X_train, y_partiel)

for nom, modele in [("supervisé 10 %", reference), ("self-training", auto), ("propagation", propagation)]:
    print(f"{nom:16s} exactitude test = {accuracy_score(y_test, modele.predict(X_test)):.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => 'Le jeu cancer_sein.csv contient 569 tumeurs décrites par 30 mesures. La cible vaut 1 pour une tumeur maligne. Le test garde toutes ses étiquettes : il sert uniquement à évaluer.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Masquer 90 % des étiquettes', 'explanation' => 'Un tirage aléatoire reproductible choisit 90 % des observations d’entraînement dont l’étiquette est remplacée par -1, la valeur que scikit-learn interprète comme « non étiquetée ».', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Modèle de base et référence', 'explanation' => 'La petite fonction crée un pipeline neuf à chaque appel. La référence n’apprend que sur les observations dont l’étiquette est connue (~inconnue).', 'line_start' => 22, 'line_end' => 26],
                        ['title' => 'Self-training', 'explanation' => 'SelfTrainingClassifier entraîne le pipeline sur les observations étiquetées, ajoute celles dont la probabilité prédite dépasse threshold, et recommence au plus max_iter fois. labeled_iter_ vaut 0 pour les étiquettes d’origine, k pour une observation ajoutée à l’itération k et -1 si elle n’a jamais été étiquetée.', 'line_start' => 28, 'line_end' => 31],
                        ['title' => 'Propagation d’étiquettes', 'explanation' => 'LabelSpreading relie chaque observation à ses 7 plus proches voisins et diffuse les étiquettes connues. La mise à l’échelle préalable est indispensable, car le graphe repose sur des distances.', 'line_start' => 33, 'line_end' => 35],
                        ['title' => 'Comparer sur le test', 'explanation' => 'Les trois modèles sont évalués sur le même jeu de test étiqueté.', 'line_start' => 37, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'threshold', 'role' => 'Probabilité minimale pour qu’une prédiction devienne une pseudo-étiquette.', 'effect_if_increased' => 'Moins d’ajouts mais plus fiables ; trop haut, le self-training n’ajoute rien.', 'starting_value' => '0.9 à 0.95'],
                        ['name' => 'max_iter (SelfTrainingClassifier)', 'role' => 'Nombre maximal de tours d’auto-étiquetage.', 'effect_if_increased' => 'Plus d’observations ajoutées, avec un risque d’accumuler des erreurs.', 'starting_value' => '10'],
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins reliés dans le graphe de LabelSpreading.', 'effect_if_increased' => 'Diffusion plus large et plus lisse, frontières moins fines.', 'starting_value' => '7'],
                        ['name' => 'alpha (LabelSpreading)', 'role' => 'Part de l’information reçue des voisins face à l’étiquette initiale.', 'effect_if_increased' => 'Les étiquettes connues peuvent davantage être corrigées par leurs voisins.', 'starting_value' => '0.2'],
                        ['name' => '0.9 (part masquée)', 'role' => 'Proportion des étiquettes rendues inconnues pour la démonstration.', 'effect_if_increased' => 'Moins d’étiquettes connues, situation où le semi-supervisé a le plus à apporter.', 'starting_value' => '0.9'],
                    ],
                ],
            ],
        ],
        // 14. Apprentissage en ligne
        [
            'slug' => 'apprentissage-en-ligne',
            'title' => 'Apprentissage en ligne : mettre à jour un modèle au fil de l’eau',
            'level' => 'avance',
            'summary' => 'Entraîner un modèle observation par observation ou lot par lot, sans tout recharger, avec partial_fit de scikit-learn et la bibliothèque river.',
            'principle' => 'Un modèle classique est entraîné une fois sur un jeu complet. En apprentissage en ligne (online learning), les données arrivent en flux : chaque nouvelle observation, ou chaque nouveau lot, met à jour le modèle, puis peut être oubliée. La mémoire reste constante, même si le flux est infini, et le modèle suit les changements de comportement (dérive des données, concept drift). Dans scikit-learn, les estimateurs qui le permettent ont une méthode partial_fit (SGDClassifier, SGDRegressor, MultinomialNB, MiniBatchKMeans…) ; le premier appel doit annoncer toutes les classes possibles. La bibliothèque river est conçue pour ce cas : chaque observation est un dictionnaire, et l’on alterne predict_one et learn_one. L’évaluation se fait en « tester puis apprendre » (évaluation prequentielle) : chaque observation est d’abord prédite, la prédiction est comptée dans la métrique, puis le modèle apprend de l’observation. Aucun jeu de test séparé n’est nécessaire, car chaque prédiction porte sur une observation encore jamais vue.',
            'when_to_use' => [
                'Les données arrivent en continu (capteurs, clics, transactions) et le modèle doit rester à jour.',
                'Le jeu est trop gros pour la mémoire : on le lit par morceaux.',
                'Le phénomène évolue dans le temps et un modèle figé se dégraderait.',
            ],
            'when_to_avoid' => [
                'Le jeu tient en mémoire et ne change pas : un apprentissage classique est plus simple et souvent plus précis.',
                'Vous avez besoin d’un modèle très flexible (boosting, forêt classique) : peu d’entre eux existent en version en ligne.',
                'Les étiquettes arrivent avec un long retard : il faut alors gérer ce délai avant de mettre à jour le modèle.',
            ],
            'result_reading' => 'Avec scikit-learn, vous devez voir le nombre de lots traités (21 lots de 1000 lignes, le dernier incomplet), puis l’exactitude des premiers et des derniers lots. Les premiers lots, prédits par un modèle qui n’a vu que 1000 ou 2000 lignes, ont une exactitude un peu plus basse ; elle se stabilise ensuite. Si elle chute brutalement sur les derniers lots, c’est le signe d’une dérive (ici improbable, car les lignes ont été mélangées). L’exactitude moyenne doit être proche de celle d’une régression logistique classique sur ces données (autour de 0,8). Avec river, une ligne apparaît toutes les 5000 observations avec l’exactitude et l’AUC cumulées depuis le début : elles augmentent puis se stabilisent. Les coefficients finaux se lisent comme ceux d’une régression logistique sur variables centrées réduites : revenu_median a le coefficient positif le plus fort.',
            'report_sentence' => 'Un classifieur logistique mis à jour en ligne par lots de 1000 observations atteint une exactitude prequentielle moyenne de [valeur] sur les [n] observations du flux.',
            'common_errors' => [
                'Oublier l’argument classes au premier appel de partial_fit : scikit-learn ne peut pas deviner les classes absentes du premier lot.',
                'Évaluer sur des observations déjà apprises : prédisez toujours avant d’apprendre.',
                'Appeler fit au lieu de partial_fit dans la boucle : chaque appel efface ce qui a été appris.',
                'Ne pas mettre la mise à l’échelle elle-même à jour en ligne (StandardScaler.partial_fit ou preprocessing.StandardScaler de river).',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'domaine-big-data', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-river'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'NumPy 2.1', 'pandas 2.2', 'scikit-learn 1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import SGDClassifier
from sklearn.metrics import accuracy_score
from sklearn.preprocessing import StandardScaler

logements = pd.read_csv("logements_californie.csv").sample(frac=1, random_state=42)
X = logements.drop(columns="valeur_mediane")
y = (logements["valeur_mediane"] > 2.0).astype(int)  # Quartier « cher » ou non.

echelle = StandardScaler()
modele = SGDClassifier(loss="log_loss", alpha=1e-4, learning_rate="optimal", random_state=42)
classes = np.array([0, 1])  # Toutes les classes doivent être annoncées dès le premier lot.
taille_lot = 1000
scores = []

for debut in range(0, len(X), taille_lot):
    lot_X = X.iloc[debut:debut + taille_lot]
    lot_y = y.iloc[debut:debut + taille_lot]
    if debut > 0:
        # Évaluation « tester puis apprendre » : le lot est inconnu du modèle à ce stade.
        scores.append(accuracy_score(lot_y, modele.predict(echelle.transform(lot_X))))
    echelle.partial_fit(lot_X)  # Moyennes et variances mises à jour.
    modele.partial_fit(echelle.transform(lot_X), lot_y, classes=classes)

print("Lots traités :", len(range(0, len(X), taille_lot)))
print("Exactitude des premiers lots :", np.round(scores[:3], 3))
print("Exactitude des derniers lots :", np.round(scores[-3:], 3))
print("Exactitude moyenne (tester puis apprendre) :", round(float(np.mean(scores)), 3))
PY,
                    'explanations' => [
                        ['title' => 'Simuler un flux', 'explanation' => 'Le fichier est lu puis mélangé (sample(frac=1)) pour que l’ordre ne suive pas la géographie. La cible indique un quartier « cher » (plus de 200 000 dollars).', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Préparer les objets', 'explanation' => 'StandardScaler et SGDClassifier acceptent tous deux partial_fit. classes liste les deux classes possibles ; taille_lot fixe le nombre de lignes reçues à chaque arrivée.', 'line_start' => 11, 'line_end' => 15],
                        ['title' => 'Tester puis apprendre', 'explanation' => 'Pour chaque lot, on prédit d’abord avec le modèle courant (sauf au premier lot, quand il n’existe pas encore), on note l’exactitude, puis on met à jour la mise à l’échelle et le modèle avec ce lot.', 'line_start' => 17, 'line_end' => 24],
                        ['title' => 'Résumer', 'explanation' => 'On affiche le nombre de lots, l’exactitude des premiers et des derniers lots pour voir l’évolution, et la moyenne sur tout le flux.', 'line_start' => 26, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'classes', 'role' => 'Liste complète des classes, obligatoire au premier partial_fit.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'np.array([0, 1])'],
                        ['name' => 'taille_lot', 'role' => 'Nombre d’observations par mise à jour.', 'effect_if_increased' => 'Mises à jour moins fréquentes mais plus stables.', 'starting_value' => '100 à 10 000'],
                        ['name' => 'learning_rate', 'role' => 'Règle d’évolution du pas du SGD ; "optimal" le fait décroître avec le nombre d’observations vues.', 'effect_if_increased' => 'Sans objet ; "constant" s’adapte mieux à une dérive, au prix de plus de bruit.', 'starting_value' => '"optimal"'],
                        ['name' => 'alpha', 'role' => 'Régularisation L2.', 'effect_if_increased' => 'Coefficients plus petits, modèle plus stable.', 'starting_value' => '1e-4'],
                    ],
                ],
                [
                    'slug' => 'python-river',
                    'language' => 'python',
                    'libraries' => ['pandas', 'river'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'river 0.22'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from river import compose, linear_model, metrics, preprocessing, stream

logements = pd.read_csv("logements_californie.csv").sample(frac=1, random_state=42)
X = logements.drop(columns="valeur_mediane")
y = logements["valeur_mediane"] > 2.0  # Booléen : quartier « cher ».

# Le pipeline river traite une observation (un dictionnaire) à la fois.
modele = compose.Pipeline(
    preprocessing.StandardScaler(),
    linear_model.LogisticRegression(),
)
exactitude = metrics.Accuracy()
auc = metrics.ROCAUC()

for i, (x, cible) in enumerate(stream.iter_pandas(X, y), start=1):
    proba = modele.predict_proba_one(x)   # 1. prédire (le modèle n'a pas encore vu x)
    prediction = modele.predict_one(x)
    exactitude.update(cible, prediction)  # 2. mettre à jour les métriques
    auc.update(cible, proba)
    modele.learn_one(x, cible)            # 3. apprendre de x, puis l'oublier
    if i % 5000 == 0:
        print(f"{i:6d} observations   {exactitude}   {auc}")

print("Final :", exactitude, auc)
coefficients = modele["LogisticRegression"].weights
print({nom: round(valeur, 3) for nom, valeur in coefficients.items()})
PY,
                    'explanations' => [
                        ['title' => 'Préparer le flux', 'explanation' => 'Mêmes données mélangées qu’avec scikit-learn ; la cible est un booléen, ce que river accepte directement.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Pipeline et métriques', 'explanation' => 'compose.Pipeline enchaîne une mise à l’échelle incrémentale et une régression logistique en ligne. Accuracy et ROCAUC sont des métriques cumulatives, mises à jour observation par observation.', 'line_start' => 8, 'line_end' => 14],
                        ['title' => 'Boucle tester puis apprendre', 'explanation' => 'stream.iter_pandas fournit chaque ligne sous forme de dictionnaire {variable: valeur} avec sa cible. On prédit la probabilité et la classe, on met à jour les métriques, puis learn_one met à jour la mise à l’échelle et le modèle. Un point d’étape est affiché toutes les 5000 observations.', 'line_start' => 16, 'line_end' => 23],
                        ['title' => 'Bilan et coefficients', 'explanation' => 'On affiche les métriques finales, puis les poids de la régression logistique, accessibles par le nom de l’étape dans le pipeline.', 'line_start' => 25, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'LogisticRegression (river)', 'role' => 'Régression logistique optimisée par SGD ; optimiseur et pas (optimizer, l2) réglables.', 'effect_if_increased' => 'Sans objet ; un pas plus grand réagit plus vite aux changements mais plus bruyamment.', 'starting_value' => 'réglages par défaut'],
                        ['name' => 'StandardScaler (river)', 'role' => 'Mise à l’échelle dont moyenne et variance sont mises à jour à chaque observation.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => 'par défaut'],
                        ['name' => '5000 (fréquence d’affichage)', 'role' => 'Intervalle entre deux points d’étape.', 'effect_if_increased' => 'Moins de lignes affichées.', 'starting_value' => '5000'],
                    ],
                ],
            ],
        ],
        // 15. AutoML
        [
            'slug' => 'automl-limites',
            'title' => 'AutoML et ses limites',
            'level' => 'intermediaire',
            'summary' => 'Laisser un outil d’AutoML (FLAML, H2O) chercher l’algorithme et les hyperparamètres, et savoir ce qu’il ne fait pas à votre place.',
            'principle' => 'L’AutoML (apprentissage automatique automatisé) essaie automatiquement de nombreux algorithmes (régression pénalisée, forêts, boosting…) et de nombreuses combinaisons d’hyperparamètres, les évalue par validation croisée et renvoie le meilleur modèle, parfois un ensemble empilé (stacking) de plusieurs modèles. FLAML (Microsoft) s’appuie sur une recherche économe qui commence par des configurations peu coûteuses ; H2O AutoML entraîne une série de modèles puis des ensembles, et les classe dans un leaderboard (tableau de classement). L’AutoML fait gagner du temps sur la partie la plus mécanique du travail. Il ne remplace pas pour autant la formulation du problème, le choix de la métrique, la détection des fuites de données, la vérification de la qualité des données, l’interprétation ni la surveillance en production. Un très bon score obtenu par AutoML reste à expliquer : il peut venir d’une variable qui ne sera pas disponible au moment de la prédiction.',
            'when_to_use' => [
                'Vous voulez obtenir rapidement une référence solide, pour savoir quelle performance est atteignable.',
                'Vous comparez de nombreux algorithmes sur un jeu tabulaire propre, avec une métrique claire.',
                'Le temps de réglage manuel coûte plus cher que le temps de calcul.',
            ],
            'when_to_avoid' => [
                'Les données ne sont pas encore nettoyées ou le problème n’est pas clairement posé : l’AutoML optimisera la mauvaise chose.',
                'Le modèle doit être simple, explicable et auditable (crédit, santé) : un ensemble empilé de 20 modèles est difficile à justifier.',
                'Les observations sont dépendantes (séries temporelles, patients répétés) et la validation croisée aléatoire de l’outil ne le respecte pas.',
            ],
            'result_reading' => 'Avec FLAML, vous lisez le nom de l’algorithme retenu (par exemple lgbm ou extra_tree), le dictionnaire de ses hyperparamètres, puis l’AUC de validation croisée (1 - best_loss, car FLAML minimise une perte). L’AUC de test, calculée sur des données jamais vues pendant la recherche, doit être proche de l’AUC de validation croisée ; sur ce jeu, les deux sont très élevées (au-dessus de 0,95). Un test nettement plus bas indiquerait un surajustement de la recherche elle-même. La dernière ligne donne la classe Python du modèle sous-jacent, que vous pouvez inspecter. Avec H2O, le leaderboard liste les meilleurs modèles (model_id, auc, logloss, aucpr…, training_time_ms) : des modèles StackedEnsemble apparaissent souvent en tête. Si les cinq premiers ont des AUC qui ne diffèrent qu’à la troisième décimale, préférez le plus simple. L’AUC de test et la matrice de confusion du meilleur modèle se lisent comme d’habitude. Comme le budget est exprimé en temps, deux exécutions sur des machines différentes peuvent donner des modèles différents.',
            'report_sentence' => 'Une recherche AutoML (FLAML, budget de 60 secondes, validation croisée à 5 plis, AUC) a retenu un modèle [algorithme] ; son AUC de [valeur] en validation croisée est confirmée sur le jeu de test ([valeur]).',
            'common_errors' => [
                'Donner tout le jeu à l’AutoML puis évaluer sur les mêmes données : gardez un jeu de test hors de la recherche.',
                'Croire que l’AutoML détecte les fuites de données : il exploitera au contraire toute variable trop belle pour être vraie.',
                'Oublier que le budget en temps rend le résultat non reproductible d’une machine à l’autre.',
                'Déployer un ensemble empilé sans mesurer son coût de prédiction ni sa maintenabilité.',
                'Laisser l’outil choisir la métrique par défaut alors que le problème est déséquilibré ou que les coûts d’erreur diffèrent.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-flaml', 'outil-scikit-learn', 'outil-h2o'],
            'variants' => [
                [
                    'slug' => 'python-flaml',
                    'language' => 'python',
                    'libraries' => ['pandas', 'flaml', 'scikit-learn'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'flaml 2.3', 'scikit-learn 1.6', 'lightgbm 4.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from flaml import AutoML
from sklearn.metrics import roc_auc_score
from sklearn.model_selection import train_test_split

cancer = pd.read_csv("cancer_sein.csv")
X = cancer.drop(columns="diagnostic")
y = (cancer["diagnostic"] == "maligne").astype(int)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, stratify=y, random_state=42)

automl = AutoML()
automl.fit(
    X_train=X_train, y_train=y_train,
    task="classification",
    metric="roc_auc",                      # Métrique à optimiser.
    time_budget=60,                        # Budget en secondes.
    eval_method="cv", n_splits=5,          # Validation croisée interne.
    estimator_list=["lgbm", "rf", "extra_tree", "lrl1"],
    seed=42,
    log_file_name="flaml_cancer.log",
    verbose=0,
)

print("Meilleur algorithme :", automl.best_estimator)
print("Meilleurs hyperparamètres :", automl.best_config)
print("AUC validation croisée :", round(1 - automl.best_loss, 3))

# Évaluation honnête sur le test, jamais vu pendant la recherche.
proba = automl.predict_proba(X_test)[:, 1]
print("AUC test :", round(roc_auc_score(y_test, proba), 3))
print(type(automl.model.estimator).__name__)  # Le modèle sous-jacent, à inspecter.
PY,
                    'explanations' => [
                        ['title' => 'Charger et réserver un test', 'explanation' => 'Le jeu cancer_sein.csv est découpé avant toute recherche : le quart réservé ne sera jamais vu par FLAML. FLAML s’installe avec pip install "flaml[automl]", qui ajoute LightGBM et XGBoost.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Lancer la recherche', 'explanation' => 'task et metric posent le problème ; time_budget limite la durée ; eval_method="cv" évalue chaque configuration par validation croisée à n_splits plis ; estimator_list restreint les algorithmes essayés ; seed fixe le hasard ; log_file_name garde la trace de chaque essai ; verbose=0 rend la recherche silencieuse.', 'line_start' => 11, 'line_end' => 22],
                        ['title' => 'Lire le résultat', 'explanation' => 'best_estimator donne le nom de l’algorithme retenu, best_config ses hyperparamètres. FLAML minimise une perte : pour roc_auc, best_loss vaut 1 - AUC.', 'line_start' => 24, 'line_end' => 26],
                        ['title' => 'Évaluer sur le test', 'explanation' => 'predict_proba utilise le meilleur modèle, réajusté sur tout l’entraînement. L’AUC de test confirme ou non le score de validation. automl.model.estimator donne accès au modèle sous-jacent pour l’inspecter (importance des variables, paramètres).', 'line_start' => 28, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'time_budget', 'role' => 'Durée maximale de la recherche, en secondes.', 'effect_if_increased' => 'Plus de configurations essayées, gains souvent décroissants.', 'starting_value' => '60 à 600'],
                        ['name' => 'metric', 'role' => 'Métrique optimisée ("roc_auc", "accuracy", "f1", "log_loss", "mae"…).', 'effect_if_increased' => 'Sans objet : à choisir selon le problème.', 'starting_value' => '"roc_auc" en binaire'],
                        ['name' => 'eval_method / n_splits', 'role' => 'Méthode d’évaluation interne ("cv" ou "holdout") et nombre de plis.', 'effect_if_increased' => 'Plus de plis : évaluation plus fiable mais moins d’essais dans le budget.', 'starting_value' => '"cv", 5'],
                        ['name' => 'estimator_list', 'role' => 'Algorithmes autorisés.', 'effect_if_increased' => 'Une liste plus longue explore plus mais répartit le budget entre plus d’algorithmes.', 'starting_value' => '"auto" ou une liste courte'],
                        ['name' => 'seed', 'role' => 'Graine aléatoire de la recherche.', 'effect_if_increased' => 'Sans objet ; ne garantit pas la reproductibilité sous un budget en temps.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-h2o',
                    'language' => 'r',
                    'libraries' => ['h2o'],
                    'target_versions' => ['R 4.4', 'h2o 3.46', 'Java 17'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(h2o))

h2o.init(nthreads = -1, max_mem_size = "2G")  # Démarre un serveur Java local.
h2o.no_progress()

cancer <- read.csv("cancer_sein.csv", stringsAsFactors = TRUE)
donnees <- as.h2o(cancer)
morceaux <- h2o.splitFrame(donnees, ratios = 0.75, seed = 42)
entrainement <- morceaux[[1]]
test <- morceaux[[2]]
variables <- setdiff(names(cancer), "diagnostic")

aml <- h2o.automl(
  x = variables, y = "diagnostic",
  training_frame = entrainement,
  max_runtime_secs = 120,
  max_models = 20,
  nfolds = 5,
  sort_metric = "AUC",
  exclude_algos = c("DeepLearning"),
  seed = 42
)

classement <- h2o.get_leaderboard(aml, extra_columns = "training_time_ms")
print(head(classement, n = 5))

meilleur <- aml@leader
performance <- h2o.performance(meilleur, newdata = test)
cat("AUC test du meilleur modèle :", round(h2o.auc(performance), 3), "\n")
print(h2o.confusionMatrix(performance))

h2o.shutdown(prompt = FALSE)
RCODE,
                    'explanations' => [
                        ['title' => 'Démarrer H2O', 'explanation' => 'H2O fonctionne comme un serveur Java local : h2o.init le démarre avec tous les cœurs et 2 Go de mémoire (Java doit être installé). h2o.no_progress supprime les barres de progression.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Charger et découper', 'explanation' => 'Le data.frame est envoyé au serveur avec as.h2o ; la cible diagnostic, un facteur, signale une classification. h2o.splitFrame réserve environ un quart des lignes pour le test.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Lancer l’AutoML', 'explanation' => 'h2o.automl entraîne jusqu’à 20 modèles en 120 secondes au plus, chacun évalué par validation croisée à 5 plis, puis construit des ensembles empilés. sort_metric choisit le critère de classement ; exclude_algos retire les réseaux de neurones, plus lents.', 'line_start' => 13, 'line_end' => 22],
                        ['title' => 'Lire le leaderboard', 'explanation' => 'h2o.get_leaderboard renvoie le classement des modèles, ici avec leur temps d’entraînement ; on affiche les cinq premiers.', 'line_start' => 24, 'line_end' => 25],
                        ['title' => 'Évaluer le meilleur modèle', 'explanation' => 'aml@leader est le premier du classement. h2o.performance le mesure sur le test ; h2o.auc et h2o.confusionMatrix extraient l’AUC et la matrice de confusion. h2o.shutdown arrête le serveur.', 'line_start' => 27, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'max_runtime_secs', 'role' => 'Durée maximale de la recherche.', 'effect_if_increased' => 'Plus de modèles essayés, résultat dépendant de la machine.', 'starting_value' => '120 à 3600'],
                        ['name' => 'max_models', 'role' => 'Nombre maximal de modèles de base (hors ensembles).', 'effect_if_increased' => 'Recherche plus complète, plus longue ; fixer ce nombre aide la reproductibilité.', 'starting_value' => '20'],
                        ['name' => 'nfolds', 'role' => 'Plis de la validation croisée interne.', 'effect_if_increased' => 'Estimation plus fiable, calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'sort_metric', 'role' => 'Critère de classement du leaderboard.', 'effect_if_increased' => 'Sans objet ; "AUC", "logloss", "RMSE"…', 'starting_value' => '"AUC"'],
                        ['name' => 'exclude_algos', 'role' => 'Familles d’algorithmes exclues ("DeepLearning", "StackedEnsemble", "GBM"…).', 'effect_if_increased' => 'Sans objet ; exclure StackedEnsemble donne un modèle final plus simple.', 'starting_value' => 'c("DeepLearning")'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['principes-ml-supervise', 'frameworks-ml-supervise', 'suivante'],
        ['frameworks-ml-supervise', 'comparer-modeles', 'suivante'],
        ['frameworks-ml-supervise', 'pipelines-preparation', 'alternative'],
        ['frameworks-ml-supervise', 'recherche-hyperparametres', 'suivante'],
        ['perceptron', 'regression-logistique', 'suivante'],
        ['perceptron', 'svm', 'suivante'],
        ['perceptron', 'perceptron-multicouche', 'suivante'],
        ['perceptron', 'sgd-gros-volumes', 'suivante'],
        ['descente-gradient', 'sgd-gros-volumes', 'suivante'],
        ['sgd-gros-volumes', 'apprentissage-en-ligne', 'suivante'],
        ['sgd-gros-volumes', 'regression-regularisee', 'alternative'],
        ['analyse-discriminante-lda', 'lda-qda-frontieres', 'suivante'],
        ['lda-qda-frontieres', 'regression-logistique-multinomiale', 'alternative'],
        ['lda-qda-frontieres', 'naive-bayes', 'alternative'],
        ['arbre-decision', 'arbres-id3-c45-c50', 'suivante'],
        ['arbres-id3-c45-c50', 'random-forest', 'suivante'],
        ['arbres-id3-c45-c50', 'gradient-boosting', 'suivante'],
        ['gradient-boosting', 'catboost', 'suivante'],
        ['catboost', 'lightgbm', 'alternative'],
        ['catboost', 'xgboost', 'alternative'],
        ['catboost', 'encodage-variables-qualitatives', 'precedente'],
        ['svm', 'svr-regression-vecteurs-support', 'suivante'],
        ['svr-regression-vecteurs-support', 'regression-ridge-noyau', 'alternative'],
        ['svr-regression-vecteurs-support', 'metriques-regression', 'suivante'],
        ['regression-regularisee', 'regression-ridge-noyau', 'suivante'],
        ['regression-ridge-noyau', 'processus-gaussiens', 'suivante'],
        ['processus-gaussiens', 'intervalles-confiance-bootstrap', 'alternative'],
        ['regression-isotonique', 'calibration-probabilites', 'suivante'],
        ['regression-isotonique', 'regression-lineaire-simple', 'alternative'],
        ['regression-logistique-multinomiale', 'multi-classes-un-contre-tous', 'alternative'],
        ['multi-classes-un-contre-tous', 'matrice-confusion-metriques', 'suivante'],
        ['multi-classes-un-contre-tous', 'classification-multi-labels', 'suivante'],
        ['classification-multi-labels', 'matrice-confusion-metriques', 'suivante'],
        ['apprentissage-semi-supervise', 'principes-ml-supervise', 'precedente'],
        ['apprentissage-semi-supervise', 'knn', 'alternative'],
        ['apprentissage-en-ligne', 'sgd-gros-volumes', 'precedente'],
        ['recherche-hyperparametres', 'automl-limites', 'suivante'],
        ['automl-limites', 'fuite-donnees', 'suivante'],
        ['automl-limites', 'comparer-modeles', 'alternative'],
        ['automl-limites', 'diagnostic-score-trop-beau', 'suivante'],
    ],
];
