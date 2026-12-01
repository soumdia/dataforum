<?php

// Lot 0 — les cinq fiches de démarrage (étape 3).

$taxonomyDefinitions = [
    ['type' => 'objectif', 'name' => 'Classification', 'slug' => 'objectif-classification'],
    ['type' => 'objectif', 'name' => 'Réduction de dimension', 'slug' => 'objectif-reduction-dimension'],
    ['type' => 'objectif', 'name' => 'Segmentation', 'slug' => 'objectif-segmentation'],
    ['type' => 'etape', 'name' => 'Préparer les données', 'slug' => 'etape-preparer'],
    ['type' => 'etape', 'name' => 'Explorer les données', 'slug' => 'etape-explorer'],
    ['type' => 'etape', 'name' => 'Entraîner un modèle', 'slug' => 'etape-entrainer'],
    ['type' => 'etape', 'name' => 'Évaluer un modèle', 'slug' => 'etape-evaluer'],
    ['type' => 'outil', 'name' => 'scikit-learn', 'slug' => 'outil-scikit-learn'],
    ['type' => 'outil', 'name' => 'FactoMineR', 'slug' => 'outil-factominer'],
    ['type' => 'outil', 'name' => 'R de base', 'slug' => 'outil-r-base'],
    ['type' => 'outil', 'name' => 'randomForest (R)', 'slug' => 'outil-randomforest'],
];

$definitions = [
    [
        'slug' => 'random-forest',
        'title' => 'Random Forest — forêt aléatoire',
        'summary' => 'Combiner les décisions de plusieurs arbres pour classer des observations.',
        'principle' => 'Une forêt aléatoire entraîne plusieurs arbres de décision sur des échantillons et des sous-ensembles de variables différents. Pour une classification, chaque arbre vote ; la classe la plus souvent choisie devient la prédiction. Cette diversité réduit la dépendance à un seul arbre, sans rendre le modèle automatiquement interprétable ni exempt de surapprentissage.',
        'when_to_use' => [
            'Vous avez des données tabulaires et cherchez une première référence robuste en classification.',
            'Les relations entre variables peuvent être non linéaires et les variables sont numériques ou catégorielles déjà encodées.',
            'Vous voulez comparer un modèle d’ensemble à un arbre simple.',
        ],
        'when_to_avoid' => [
            'Vous avez besoin d’une explication causale ou d’une règle très simple à présenter.',
            'Les données sont des images, du texte brut ou des séries temporelles complexes sans représentation adaptée.',
            'Vous n’avez pas séparé les données d’évaluation de celles utilisées pour entraîner le modèle.',
        ],
        'result_reading' => 'L’exactitude est la proportion de prédictions correctes ; le rapport de classification détaille précision, rappel et F1-score par espèce. Comparez ces mesures à une référence simple et examinez la matrice de confusion avant de conclure. Une bonne performance sur Iris ne garantit pas la même qualité sur un autre jeu de données.',
        'report_sentence' => 'Sur le jeu de test stratifié, la forêt aléatoire obtient une exactitude de [valeur] ; les résultats par classe sont rapportés avec la précision, le rappel et le F1-score.',
        'common_errors' => [
            'Évaluer le modèle sur les mêmes observations que celles utilisées pour l’entraînement.',
            'Présenter l’importance des variables comme une preuve de causalité.',
            'Comparer des exactitudes seules lorsque les classes sont déséquilibrées.',
            'Oublier que le découpage et la graine aléatoire influencent les résultats.',
        ],
        'program_part' => 'Partie 9 — Machine learning supervisé',
        'visualization' => 'random-forest',
        'taxonomies' => ['objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-randomforest'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Exactitude : 0.895
              precision    recall  f1-score   support

      setosa       1.00      1.00      1.00        12
  versicolor       0.80      0.92      0.86        13
   virginica       0.91      0.77      0.83        13

    accuracy                           0.89        38
   macro avg       0.90      0.90      0.90        38
weighted avg       0.90      0.89      0.89        38
OUTPUT,
                'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report
from sklearn.model_selection import train_test_split

donnees = load_iris(as_frame=True)  # Petit jeu de démonstration à trois espèces.
X = donnees.data
y = donnees.target
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42  # Conserver les proportions de classes.
)

modele = RandomForestClassifier(
    n_estimators=200, max_features="sqrt", random_state=42, n_jobs=-1  # 200 arbres indépendants.
)
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

print("Exactitude :", round(accuracy_score(y_test, predictions), 3))
print(classification_report(y_test, predictions, target_names=donnees.target_names, zero_division=0))
PY,
                'explanations' => [
                    ['title' => 'Charger les outils nécessaires', 'explanation' => 'Les imports donnent accès au jeu Iris, à la forêt aléatoire, au découpage stratifié et aux mesures de classification.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Séparer les variables et les classes', 'explanation' => 'Iris fournit quatre mesures par fleur dans X et une classe cible dans y. Le jeu de test reste à l’écart de l’entraînement.', 'line_start' => 6, 'line_end' => 8],
                    ['title' => 'Créer un test représentatif', 'explanation' => 'Un quart des observations est réservé au test. stratify conserve la proportion de chaque espèce dans les deux lots ; random_state rend le découpage reproductible.', 'line_start' => 9, 'line_end' => 11],
                    ['title' => 'Entraîner la forêt et prédire', 'explanation' => 'La forêt construit 200 arbres. Le modèle apprend uniquement sur X_train, puis produit une classe pour chaque fleur du jeu de test.', 'line_start' => 13, 'line_end' => 17],
                    ['title' => 'Évaluer les prédictions', 'explanation' => 'L’exactitude donne une mesure globale ; le rapport détaille précision, rappel et F1-score pour chacune des trois espèces.', 'line_start' => 19, 'line_end' => 20],
                ],
                'parameters' => [
                    ['name' => 'n_estimators', 'role' => 'Nombre d’arbres construits dans la forêt.', 'effect_if_increased' => 'Stabilise souvent les prédictions, au prix d’un entraînement et d’une prédiction plus longs.', 'starting_value' => '200'],
                    ['name' => 'max_features', 'role' => 'Nombre de variables candidates examinées à chaque séparation.', 'effect_if_increased' => 'Rend les arbres plus semblables ; cela peut réduire la diversité de la forêt.', 'starting_value' => '"sqrt"'],
                    ['name' => 'random_state', 'role' => 'Graine des tirages aléatoires du modèle.', 'effect_if_increased' => 'Ne change pas la complexité ; une autre valeur produit une autre réalisation aléatoire.', 'starting_value' => '42 pour reproduire l’exemple'],
                    ['name' => 'n_jobs', 'role' => 'Nombre de cœurs utilisés pour entraîner les arbres.', 'effect_if_increased' => 'Accélère le calcul en parallèle ; -1 utilise les cœurs disponibles.', 'starting_value' => '-1'],
                ],
            ],
            [
                'slug' => 'r-randomforest',
                'language' => 'r',
                'libraries' => ['randomForest'],
                'target_versions' => ['R 4.5.2', 'randomForest 4.7-1.2'],
                'tested_versions' => ['R 4.5.2', 'randomForest 4.7-1.2'],
                'sample_output' => <<<'OUTPUT'
Exactitude : 0.923
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages(library(randomForest))

set.seed(42) # Rendre le découpage reproductible.
indices_train <- unlist(lapply(split(seq_len(nrow(iris)), iris$Species), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}))
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

modele <- randomForest(
  Species ~ ., data = entrainement, ntree = 200, mtry = 2, importance = TRUE # 200 arbres.
)
predictions <- predict(modele, newdata = test)

cat("Exactitude :", round(mean(predictions == test$Species), 3), "\n")
R,
                'explanations' => [
                    ['title' => 'Charger le package', 'explanation' => 'randomForest fournit l’algorithme de forêt aléatoire pour les jeux de données tabulaires.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Créer un découpage stratifié', 'explanation' => 'Les indices sont échantillonnés séparément dans chaque espèce : le jeu de test conserve ainsi les trois classes.', 'line_start' => 3, 'line_end' => 8],
                    ['title' => 'Entraîner les arbres', 'explanation' => 'La formule utilise Species comme cible et les autres colonnes comme prédicteurs. ntree fixe le nombre d’arbres ; mtry règle le nombre de variables candidates.', 'line_start' => 10, 'line_end' => 12],
                    ['title' => 'Prédire et mesurer', 'explanation' => 'predict classe les fleurs laissées de côté ; la moyenne des égalités donne la proportion de classes correctement prédites.', 'line_start' => 13, 'line_end' => 15],
                ],
                'parameters' => [
                    ['name' => 'ntree', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Peut stabiliser les résultats mais augmente le temps de calcul.', 'starting_value' => '200'],
                    ['name' => 'mtry', 'role' => 'Nombre de variables candidates à chaque séparation.', 'effect_if_increased' => 'Réduit la diversité entre arbres si trop de variables sont candidates.', 'starting_value' => '2 pour quatre variables'],
                    ['name' => 'importance', 'role' => 'Calcule des mesures d’importance des variables.', 'effect_if_increased' => 'TRUE ajoute des calculs ; l’importance reste descriptive et non causale.', 'starting_value' => 'TRUE si vous en avez besoin'],
                    ['name' => 'set.seed', 'role' => 'Fixe la graine du découpage aléatoire.', 'effect_if_increased' => 'Ne mesure rien ; une autre graine change le découpage reproductible.', 'starting_value' => '42 pour cet exemple'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'acp',
        'title' => 'ACP — analyse en composantes principales',
        'summary' => 'Résumer plusieurs variables numériques corrélées avec quelques axes synthétiques.',
        'principle' => 'L’analyse en composantes principales (ACP) construit de nouveaux axes qui résument la dispersion des variables numériques. La première composante conserve autant de variance que possible ; la suivante en conserve autant que possible tout en étant orthogonale à la première. Les axes résument les données, mais ne portent pas automatiquement une interprétation métier.',
        'when_to_use' => [
            'Vous voulez visualiser des observations décrites par plusieurs variables numériques.',
            'Les variables sont corrélées ou exprimées sur des échelles différentes : standardisez-les avant l’ACP.',
            'Vous souhaitez réduire la dimension avant une exploration ou une modélisation.',
        ],
        'when_to_avoid' => [
            'Les variables sont catégorielles sans encodage ou la relation recherchée est fortement non linéaire.',
            'Vous interprétez les axes sans regarder les contributions et les unités des variables.',
            'Vous cherchez une sélection de variables : une ACP crée des combinaisons, elle ne choisit pas quelques colonnes originales.',
        ],
        'result_reading' => 'Le pourcentage de variance expliqué indique la part de dispersion résumée par chaque axe. Examinez aussi les coordonnées et contributions des variables et des individus ; un graphique des deux premiers axes ne représente qu’une partie de l’information.',
        'report_sentence' => 'Les deux premières composantes résument [valeur] % de la variance totale ; l’interprétation des axes s’appuie sur les contributions des variables et reste limitée à cette représentation.',
        'common_errors' => [
            'Lancer l’ACP sans standardiser des variables qui utilisent des unités ou amplitudes très différentes.',
            'Traiter une composante comme une variable observée ou comme une cause.',
            'Conclure à partir d’un plan factoriel qui ne résume qu’une faible part de la variance.',
            'Inclure dans l’ACP des identifiants ou des variables qualitatives codées par des nombres arbitraires.',
        ],
        'program_part' => 'Partie 6 — Analyse de données multivariée',
        'visualization' => 'pca',
        'taxonomies' => ['objectif-reduction-dimension', 'etape-explorer', 'outil-scikit-learn', 'outil-factominer'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Variance expliquée : [0.73  0.229]
Coordonnées des cinq premières fleurs :
[[-2.26  0.48]
 [-2.08 -0.67]
 [-2.36 -0.34]
 [-2.3  -0.6 ]
 [-2.39  0.65]]
OUTPUT,
                'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.decomposition import PCA
from sklearn.preprocessing import StandardScaler

donnees = load_iris(as_frame=True)  # Charger un jeu de démonstration intégré à scikit-learn.
X_standardise = StandardScaler().fit_transform(donnees.data)  # Mettre les mesures à la même échelle.
acp = PCA(n_components=2)
coordonnees = acp.fit_transform(X_standardise)

print("Variance expliquée :", acp.explained_variance_ratio_.round(3))
print("Coordonnées des cinq premières fleurs :")
print(coordonnees[:5].round(2))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'Le jeu Iris est intégré à scikit-learn ; StandardScaler met les variables sur une échelle comparable avant l’ACP.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Préparer les variables', 'explanation' => 'fit_transform calcule la moyenne et l’écart-type sur les données, puis standardise les quatre mesures numériques.', 'line_start' => 5, 'line_end' => 6],
                    ['title' => 'Calculer les deux axes', 'explanation' => 'n_components=2 conserve les deux premières composantes. fit_transform calcule l’ACP et projette chaque fleur dans ce plan.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Lire les premières sorties', 'explanation' => 'Les ratios indiquent la part de variance expliquée par axe ; les coordonnées donnent la position des fleurs dans le plan factoriel.', 'line_start' => 10, 'line_end' => 12],
                ],
                'parameters' => [
                    ['name' => 'n_components', 'role' => 'Nombre d’axes principaux conservés.', 'effect_if_increased' => 'Conserve plus d’information et de dimensions, mais simplifie moins les données.', 'starting_value' => '2 pour un graphique en deux dimensions'],
                    ['name' => 'StandardScaler', 'role' => 'Centre et réduit chaque variable numérique.', 'effect_if_increased' => 'Sans standardisation, une variable de grande amplitude peut dominer les axes.', 'starting_value' => 'À utiliser si les unités diffèrent'],
                ],
            ],
            [
                'slug' => 'r-factominer',
                'language' => 'r',
                'libraries' => ['FactoMineR'],
                'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                'sample_output' => <<<'OUTPUT'
comp 1 comp 2
  32.7   17.4
        Dim.1 Dim.2
SEBRLE   0.79  0.77
CLAY     1.23  0.57
KARPOV   1.36  0.48
BERNARD -0.61 -0.87
YURKOV  -0.59  2.13
OUTPUT,
                'code' => <<<'R'
library(FactoMineR)
data(decathlon, package = "FactoMineR")

variables <- c("100m", "Long.jump", "Shot.put", "High.jump", "400m",
               "110m.hurdle", "Discus", "Pole.vault", "Javeline", "1500m")
acp <- PCA(decathlon[, variables], scale.unit = TRUE, ncp = 2, graph = FALSE) # Standardiser les épreuves.

print(round(acp$eig[1:2, 2], 1))
print(round(acp$ind$coord[1:5, 1:2], 2))
R,
                'explanations' => [
                    ['title' => 'Charger les données et le package', 'explanation' => 'FactoMineR fournit PCA et son jeu pédagogique decathlon ; les colonnes de classement et de score sont écartées.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Choisir les variables mesurées', 'explanation' => 'La sélection conserve les dix épreuves sportives et exclut le rang et le total de points, qui résument déjà les résultats.', 'line_start' => 4, 'line_end' => 5],
                    ['title' => 'Calculer l’ACP', 'explanation' => 'scale.unit standardise les épreuves ; ncp conserve deux axes pour l’exploration et graph=FALSE évite d’ouvrir un graphique pendant le calcul.', 'line_start' => 6, 'line_end' => 6],
                    ['title' => 'Consulter les sorties', 'explanation' => 'La deuxième colonne de eig contient la variance expliquée en pourcentage ; ind$coord donne les coordonnées des athlètes sur les axes.', 'line_start' => 8, 'line_end' => 9],
                ],
                'parameters' => [
                    ['name' => 'scale.unit', 'role' => 'Standardise chaque variable avant le calcul.', 'effect_if_increased' => 'TRUE donne un poids comparable aux épreuves exprimées sur des échelles différentes.', 'starting_value' => 'TRUE'],
                    ['name' => 'ncp', 'role' => 'Nombre de composantes calculées et conservées dans les résultats.', 'effect_if_increased' => 'Garde plus d’axes, donc plus de variance et de dimensions à interpréter.', 'starting_value' => '2 pour commencer'],
                    ['name' => 'graph', 'role' => 'Indique si FactoMineR produit les graphiques par défaut.', 'effect_if_increased' => 'TRUE affiche des graphiques ; FALSE facilite l’exécution dans un script ou un test.', 'starting_value' => 'FALSE'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'regression-logistique',
        'title' => 'Régression logistique',
        'summary' => 'Estimer la probabilité d’appartenir à une classe à partir de variables explicatives.',
        'principle' => 'La régression logistique relie des variables explicatives à la probabilité d’une classe. Elle transforme une combinaison linéaire des variables en probabilité comprise entre 0 et 1. Un seuil, souvent 0,5, transforme ensuite cette probabilité en classe ; le seuil doit être adapté au coût des erreurs.',
        'when_to_use' => [
            'La cible est catégorielle, souvent binaire, et vous souhaitez obtenir des probabilités.',
            'Vous cherchez une référence interprétable avant d’essayer des modèles plus complexes.',
            'Vous pouvez vérifier les hypothèses, les échelles et les effets des variables.',
        ],
        'when_to_avoid' => [
            'La relation entre les variables et le log-rapport des chances est très non linéaire sans transformation adaptée.',
            'Vous confondez probabilité estimée et certitude, ou vous gardez 0,5 sans examiner l’usage.',
            'Des observations dépendantes ou une fuite de données invalident votre découpage.',
        ],
        'result_reading' => 'L’exactitude mesure la proportion de classes correctes au seuil choisi. Le rapport de classification détaille les erreurs par classe. Les coefficients portent sur le log-rapport des chances et dépendent de l’échelle des variables ; ils ne prouvent pas un effet causal.',
        'report_sentence' => 'Sur le jeu de test, le modèle logistique distingue la classe « virginica » avec une exactitude de [valeur] au seuil de 0,5 ; le rappel et la précision complètent cette mesure.',
        'common_errors' => [
            'Interpréter directement un coefficient comme une variation de probabilité.',
            'Ne pas standardiser les variables lorsque l’on compare la régularisation des coefficients.',
            'Choisir un seuil sans tenir compte des faux positifs et des faux négatifs.',
            'Évaluer uniquement sur les données ayant servi à ajuster le modèle.',
        ],
        'program_part' => 'Partie 7 — Modèles de régression et économétrie',
        'visualization' => 'logistic-regression',
        'taxonomies' => ['objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Exactitude : 0.711
                precision    recall  f1-score   support

autres espèces       0.79      0.76      0.78        25
     virginica       0.57      0.62      0.59        13

      accuracy                           0.71        38
     macro avg       0.68      0.69      0.68        38
  weighted avg       0.72      0.71      0.71        38
OUTPUT,
                'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, classification_report
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = load_iris(as_frame=True)  # Charger les mesures et la cible du jeu Iris.
X = donnees.data[["sepal length (cm)", "sepal width (cm)"]]
y = (donnees.target == 2).astype(int)  # La classe 1 correspond à virginica.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)

modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

print("Exactitude :", round(accuracy_score(y_test, predictions), 3))
print(classification_report(y_test, predictions, target_names=["autres espèces", "virginica"], zero_division=0))
PY,
                'explanations' => [
                    ['title' => 'Importer modèle et mesures', 'explanation' => 'Le pipeline appliquera le centrage-réduction avant la régression, dans le bon ordre et sans ajuster le scaler sur le jeu de test.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Définir la cible binaire', 'explanation' => 'La classe 1 représente virginica ; les deux autres espèces forment la classe 0. Deux mesures sépales servent de prédicteurs.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Séparer les données', 'explanation' => 'Le test contient un quart des fleurs et stratify conserve la proportion des deux classes.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Ajuster le pipeline', 'explanation' => 'Le scaler apprend ses paramètres sur les données d’entraînement ; LogisticRegression estime ensuite les coefficients du modèle.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Mesurer les erreurs', 'explanation' => 'L’exactitude résume le nombre de prédictions correctes ; le rapport révèle les performances séparées des deux classes.', 'line_start' => 19, 'line_end' => 20],
                ],
                'parameters' => [
                    ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de l’optimiseur.', 'effect_if_increased' => 'Laisse plus de temps à l’optimiseur pour converger ; ne corrige pas un mauvais modèle.', 'starting_value' => '1000 si la convergence est lente'],
                    ['name' => 'C', 'role' => 'Inverse de la force de régularisation.', 'effect_if_increased' => 'Autorise des coefficients plus grands et augmente le risque de surajustement.', 'starting_value' => '1.0'],
                    ['name' => 'test_size', 'role' => 'Part des observations réservée à l’évaluation.', 'effect_if_increased' => 'Donne plus de données au test, mais moins au modèle pour apprendre.', 'starting_value' => '0.25'],
                    ['name' => 'random_state', 'role' => 'Graine qui rend le découpage reproductible.', 'effect_if_increased' => 'Une autre valeur change le découpage, pas la définition du modèle.', 'starting_value' => '42 pour reproduire l’exemple'],
                ],
            ],
            [
                'slug' => 'r-glm',
                'language' => 'r',
                'libraries' => ['stats (inclus avec R)'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
Exactitude : 0.711
OUTPUT,
                'code' => <<<'R'
donnees <- iris
donnees$virginica <- as.integer(donnees$Species == "virginica") # Cible binaire : virginica ou non.

set.seed(42) # Rendre le découpage reproductible.
indices_par_classe <- split(seq_len(nrow(donnees)), donnees$virginica)
indices_train <- unlist(lapply(indices_par_classe, function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

modele <- glm(
  virginica ~ Sepal.Length + Sepal.Width,
  data = entrainement, family = binomial()
)
probabilites <- predict(modele, newdata = test, type = "response")
predictions <- as.integer(probabilites >= 0.5)

cat("Exactitude :", round(mean(predictions == test$virginica), 3), "\n")
R,
                'explanations' => [
                    ['title' => 'Créer une réponse binaire', 'explanation' => 'La réponse vaut 1 pour virginica et 0 pour les autres fleurs ; le modèle estime la probabilité de la classe 1.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Former des lots stratifiés', 'explanation' => 'L’échantillonnage s’effectue séparément dans chaque classe, puis les observations réservées sont retirées du jeu d’entraînement.', 'line_start' => 4, 'line_end' => 10],
                    ['title' => 'Ajuster le modèle logistique', 'explanation' => 'glm avec binomial ajuste une régression logistique. La formule déclare les mesures utilisées comme prédicteurs.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Transformer les probabilités en classes', 'explanation' => 'predict renvoie une probabilité ; le seuil 0,5 produit ici une classe prédite. Ce seuil est un choix, pas une règle universelle.', 'line_start' => 16, 'line_end' => 17],
                    ['title' => 'Calculer l’exactitude', 'explanation' => 'La moyenne des égalités mesure la part de classes correctement prédites dans le jeu de test.', 'line_start' => 19, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => 'family', 'role' => 'Choisit la famille de réponse et le lien du modèle.', 'effect_if_increased' => 'binomial() spécifie une réponse binaire avec lien logit ; une autre famille définit un autre modèle.', 'starting_value' => 'binomial()'],
                    ['name' => 'type', 'role' => 'Type de prédiction demandé à predict.', 'effect_if_increased' => '"response" renvoie des probabilités plutôt que des log-cotes.', 'starting_value' => '"response" pour appliquer un seuil'],
                    ['name' => 'set.seed', 'role' => 'Graine des tirages dans le découpage.', 'effect_if_increased' => 'Ne change pas le modèle ; une autre graine modifie les observations tirées.', 'starting_value' => '42 pour reproduire l’exemple'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'k-means',
        'title' => 'K-means — partitionnement en k groupes',
        'summary' => 'Regrouper des observations numériques autour de centres appris.',
        'principle' => 'K-means répartit les observations en k groupes en minimisant la somme des distances entre chaque observation et le centre de son groupe. L’algorithme alterne l’affectation aux centres et le recalcul de ces centres. Le résultat dépend de l’échelle des variables, du nombre de groupes choisi et des initialisations.',
        'when_to_use' => [
            'Vous souhaitez explorer des groupes dans des variables numériques préparées et mises à l’échelle.',
            'Les groupes attendus sont compacts, séparés et raisonnablement proches d’une forme sphérique.',
            'Vous pouvez justifier k avec plusieurs diagnostics et le contexte métier.',
        ],
        'when_to_avoid' => [
            'Les groupes sont de formes très différentes, très denses ou riches en valeurs aberrantes.',
            'Vous imposez un nombre de groupes sans comparer plusieurs valeurs de k.',
            'Les variables numériques n’ont pas été mises à l’échelle alors que leurs unités diffèrent.',
        ],
        'result_reading' => 'Les étiquettes de groupe sont des numéros arbitraires, sans ordre ni signification métier intrinsèque. Examinez les tailles, les centres dans les unités originales et des indicateurs de séparation ; répétez l’analyse avec plusieurs graines.',
        'report_sentence' => 'Avec k = [valeur] et des variables standardisées, K-means forme des groupes de tailles [valeurs] ; leur interprétation repose sur les caractéristiques des centres et une validation adaptée.',
        'common_errors' => [
            'Interpréter les identifiants 0, 1 et 2 comme un classement.',
            'Oublier de standardiser les variables mesurées dans des unités différentes.',
            'Choisir k uniquement parce que le graphique paraît convaincant.',
            'Ignorer la sensibilité aux valeurs aberrantes et aux initialisations.',
        ],
        'program_part' => 'Partie 10 — Apprentissage non supervisé',
        'visualization' => 'k-means',
        'taxonomies' => ['objectif-segmentation', 'etape-explorer', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Tailles des groupes : [(0, 80), (1, 80), (2, 80)]
OUTPUT,
                'code' => <<<'PY'
from collections import Counter
from sklearn.cluster import KMeans
from sklearn.datasets import make_blobs
from sklearn.preprocessing import StandardScaler

X, _ = make_blobs(n_samples=240, centers=3, cluster_std=1.0, random_state=42)  # Étiquettes ignorées par K-means.
X_standardise = StandardScaler().fit_transform(X)
modele = KMeans(n_clusters=3, n_init=10, random_state=42)
modele.fit(X_standardise)

print("Tailles des groupes :", sorted((int(groupe), int(nombre)) for groupe, nombre in Counter(modele.labels_).items()))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'KMeans effectue le clustering ; make_blobs construit des données numériques de démonstration ; StandardScaler les standardise.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Construire et préparer les données', 'explanation' => 'Le jeu simulé contient trois groupes. Les étiquettes sont volontairement ignorées : K-means ne les utilise pas.', 'line_start' => 6, 'line_end' => 7],
                    ['title' => 'Ajuster K-means', 'explanation' => 'n_clusters fixe k ; n_init répète l’algorithme avec plusieurs départs et conserve le meilleur ; la graine rend l’exemple reproductible.', 'line_start' => 8, 'line_end' => 9],
                    ['title' => 'Examiner les tailles', 'explanation' => 'labels_ contient l’affectation de chaque point. Les identifiants de groupe sont arbitraires et ne constituent pas une mesure de qualité.', 'line_start' => 11, 'line_end' => 11],
                ],
                'parameters' => [
                    ['name' => 'n_clusters', 'role' => 'Nombre k de groupes à construire.', 'effect_if_increased' => 'Découpe plus finement les observations ; un k trop grand surinterprète des sous-groupes.', 'starting_value' => 'À choisir et justifier ; 3 dans la démonstration'],
                    ['name' => 'n_init', 'role' => 'Nombre d’initialisations indépendantes.', 'effect_if_increased' => 'Augmente les chances d’obtenir une bonne partition, au prix de calculs supplémentaires.', 'starting_value' => '10'],
                    ['name' => 'random_state', 'role' => 'Graine qui fixe les données simulées et les départs.', 'effect_if_increased' => 'Ne représente pas une qualité ; une autre valeur change l’exemple.', 'starting_value' => '42 pour reproduire l’exemple'],
                ],
            ],
            [
                'slug' => 'r-kmeans',
                'language' => 'r',
                'libraries' => ['stats (inclus avec R)'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
[1] 10 16  6
    mpg    wt    hp
1 -0.96  0.98  1.18
2 -0.02 -0.10 -0.35
3  1.66 -1.37 -1.04
OUTPUT,
                'code' => <<<'R'
donnees <- scale(mtcars[, c("mpg", "wt", "hp")]) # Standardiser avant de comparer les distances.

set.seed(42) # Rendre le découpage reproductible.
modele <- kmeans(donnees, centers = 3, nstart = 25)

print(modele$size)
print(round(modele$centers, 2))
R,
                'explanations' => [
                    ['title' => 'Sélectionner et standardiser', 'explanation' => 'Trois mesures numériques de mtcars sont mises sur une échelle comparable avant le calcul des distances.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Lancer plusieurs initialisations', 'explanation' => 'centers choisit trois groupes ; nstart relance l’algorithme avec plusieurs centres initiaux et garde la meilleure solution.', 'line_start' => 3, 'line_end' => 4],
                    ['title' => 'Lire les tailles et les centres', 'explanation' => 'size indique le nombre d’observations par groupe ; centers donne les moyennes standardisées, pas les unités originales.', 'line_start' => 6, 'line_end' => 7],
                ],
                'parameters' => [
                    ['name' => 'centers', 'role' => 'Nombre de groupes ou centres initiaux à fournir.', 'effect_if_increased' => 'Construit davantage de groupes et peut fragmenter les observations.', 'starting_value' => '3 pour la démonstration'],
                    ['name' => 'nstart', 'role' => 'Nombre de jeux de centres initiaux essayés.', 'effect_if_increased' => 'Améliore les chances d’une solution stable, avec plus de calcul.', 'starting_value' => '25'],
                    ['name' => 'set.seed', 'role' => 'Fixe les tirages aléatoires des centres initiaux.', 'effect_if_increased' => 'Une autre graine crée un autre départ, sans changer l’algorithme.', 'starting_value' => '42'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'separation-entrainement-test',
        'title' => 'Séparer les données en entraînement et test',
        'summary' => 'Réserver des observations pour évaluer un modèle sur des données non utilisées à l’entraînement.',
        'principle' => 'Un jeu d’entraînement sert à ajuster un modèle ; un jeu de test indépendant sert à estimer sa capacité à généraliser. En classification, un découpage stratifié conserve la proportion des classes. Le jeu de test doit rester inutilisé jusqu’à l’évaluation finale ; les décisions de modèle se prennent plutôt avec une validation dédiée.',
        'when_to_use' => [
            'Vous évaluez un modèle supervisé et disposez d’assez d’observations pour réserver un test.',
            'Vous voulez comparer les prédictions à des classes jamais présentées pendant l’ajustement.',
            'La séparation respecte le temps, les groupes ou les sujets si les observations ne sont pas indépendantes.',
        ],
        'when_to_avoid' => [
            'Les données sont temporelles et un tirage aléatoire mélange passé et futur.',
            'Des observations d’un même patient, client ou groupe se retrouvent des deux côtés.',
            'Le jeu est trop petit pour un test unique stable : envisagez une validation croisée adaptée.',
        ],
        'result_reading' => 'Vérifiez la taille des deux lots et, en classification, leur distribution par classe. Un découpage reproductible facilite la comparaison mais ne garantit pas un test représentatif ; examinez la stratégie de séparation et le risque de fuite de données.',
        'report_sentence' => 'Les données ont été réparties en [proportion] pour l’entraînement et [proportion] pour le test, avec stratification sur la classe et une graine fixée pour rendre l’évaluation reproductible.',
        'common_errors' => [
            'Ajuster un scaler, une imputation ou une sélection de variables avant de séparer les lots.',
            'Utiliser au cours du développement le jeu de test pour choisir le modèle ou le seuil.',
            'Découper au hasard des données dépendantes ou des observations temporelles.',
            'Oublier stratify en classification avec des classes de tailles différentes.',
        ],
        'program_part' => 'Partie 11 — Évaluation, validation, optimisation et interprétabilité',
        'visualization' => 'train-test-split',
        'taxonomies' => ['etape-preparer', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Tailles entraînement / test : 112 / 38
Proportions des classes dans le test :
target
0    0.32
1    0.34
2    0.34
Name: proportion, dtype: float64
OUTPUT,
                'code' => <<<'PY'
from sklearn.datasets import load_iris
from sklearn.model_selection import train_test_split

donnees = load_iris(as_frame=True)
X = donnees.data
y = donnees.target  # La cible reste associée à la ligne correspondante de X.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42  # Garder les proportions de chaque espèce.
)

print("Tailles entraînement / test :", len(X_train), "/", len(X_test))
print("Proportions des classes dans le test :")
print((y_test.value_counts(normalize=True).sort_index()).round(2))
PY,
                'explanations' => [
                    ['title' => 'Charger le découpage', 'explanation' => 'load_iris fournit un jeu de classification ; train_test_split sépare caractéristiques et cible en lots.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Définir caractéristiques et cible', 'explanation' => 'X contient les mesures des fleurs ; y contient leur espèce. Ils doivent être séparés ensemble pour garder les lignes correspondantes.', 'line_start' => 4, 'line_end' => 6],
                    ['title' => 'Réserver un jeu de test', 'explanation' => 'Un quart est réservé au test. stratify conserve la répartition des espèces ; random_state permet de retrouver le même découpage.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Contrôler le résultat', 'explanation' => 'Les tailles confirment la séparation ; la distribution par classe permet de repérer un lot de test déséquilibré.', 'line_start' => 11, 'line_end' => 13],
                ],
                'parameters' => [
                    ['name' => 'test_size', 'role' => 'Part des observations affectées au jeu de test.', 'effect_if_increased' => 'Améliore la taille du test, mais réduit les données disponibles pour apprendre.', 'starting_value' => '0.25'],
                    ['name' => 'stratify', 'role' => 'Variable dont la distribution est conservée dans chaque lot.', 'effect_if_increased' => 'Pour une classification, y rend les proportions de classes plus proches.', 'starting_value' => 'y en classification'],
                    ['name' => 'random_state', 'role' => 'Graine du tirage aléatoire reproductible.', 'effect_if_increased' => 'Une autre valeur change les lignes tirées, sans améliorer le découpage par elle-même.', 'starting_value' => '42 pour reproduire l’exemple'],
                ],
            ],
            [
                'slug' => 'r-decoupage-stratifie',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
[1] 111   5
[1] 39  5

    setosa versicolor  virginica
      0.33       0.33       0.33
OUTPUT,
                'code' => <<<'R'
donnees <- iris
set.seed(42) # Rendre le tirage reproductible.

indices_par_classe <- split(seq_len(nrow(donnees)), donnees$Species)
indices_train <- unlist(lapply(indices_par_classe, function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

print(dim(entrainement))
print(dim(test))
print(round(prop.table(table(test$Species)), 2))
R,
                'explanations' => [
                    ['title' => 'Préparer les données', 'explanation' => 'iris fournit les observations et Species identifie les classes ; set.seed fixe les tirages aléatoires.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Échantillonner dans chaque classe', 'explanation' => 'split forme un groupe d’indices par espèce. Un quart de chaque groupe est conservé pour le test, puis les indices sont réunis.', 'line_start' => 4, 'line_end' => 7],
                    ['title' => 'Former les deux lots', 'explanation' => 'Les indices échantillonnés composent le jeu d’entraînement ; les autres observations constituent le test.', 'line_start' => 8, 'line_end' => 9],
                    ['title' => 'Vérifier tailles et proportions', 'explanation' => 'dim affiche les dimensions ; prop.table vérifie la proportion de chaque espèce dans le jeu de test.', 'line_start' => 11, 'line_end' => 13],
                ],
                'parameters' => [
                    ['name' => 'set.seed', 'role' => 'Fixe les tirages utilisés pour choisir les observations.', 'effect_if_increased' => 'Une autre graine modifie les indices choisis, sans changer la proportion visée.', 'starting_value' => '42 pour reproduire l’exemple'],
                    ['name' => 'floor', 'role' => 'Arrondit vers le bas le nombre d’observations réservées par classe.', 'effect_if_increased' => 'Une proportion de test plus grande laisse moins d’observations à l’entraînement.', 'starting_value' => '0.75 pour entraîner sur environ 75 %'],
                    ['name' => 'Species', 'role' => 'Variable de stratification : les tirages sont effectués séparément par classe.', 'effect_if_increased' => 'Choisir une autre variable répartit les observations selon ses groupes.', 'starting_value' => 'La cible en classification'],
                ],
            ],
        ],
    ],
];

$links = [
    ['random-forest', 'separation-entrainement-test', 'precedente'],
    ['random-forest', 'regression-logistique', 'alternative'],
    ['acp', 'k-means', 'alternative'],
    ['regression-logistique', 'separation-entrainement-test', 'precedente'],
    ['regression-logistique', 'random-forest', 'alternative'],
    ['k-means', 'acp', 'alternative'],
    ['separation-entrainement-test', 'random-forest', 'suivante'],
    ['separation-entrainement-test', 'regression-logistique', 'suivante'],
];

return [
    'taxonomies' => $taxonomyDefinitions,
    'fiches' => $definitions,
    'links' => $links,
];
