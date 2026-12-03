<?php

// Lot 55 : compléments de machine learning supervisé (principes, comparaison, ensembles, réseaux, logistique multinomiale).

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'principes-ml-supervise',
            'title' => 'Principes du machine learning supervisé : biais, variance et surapprentissage',
            'level' => 'debutant',
            'summary' => 'Comprendre pourquoi un modèle doit être jugé sur des données qu’il n’a pas vues, et comment la complexité mène au sous- ou au surapprentissage.',
            'principle' => 'En apprentissage supervisé, le modèle apprend une relation entre des variables explicatives (X) et une cible connue (y) sur un jeu d’entraînement, puis il doit prédire la cible de nouvelles observations. Sa vraie qualité se mesure donc sur un jeu de test, mis de côté avant l’entraînement. Un modèle trop simple rate la forme des données : il se trompe autant sur l’entraînement que sur le test, c’est l’underfitting (sous-apprentissage), dû à un biais élevé. Un modèle trop souple suit aussi le bruit : il est presque parfait sur l’entraînement mais se trompe davantage sur le test, c’est l’overfitting (surapprentissage), dû à une variance élevée (il changerait beaucoup avec d’autres données). Entre les deux se trouve le bon compromis biais-variance, que l’on cherche en comparant l’erreur d’entraînement et l’erreur de test. La malédiction de la dimension aggrave le problème : avec beaucoup de variables et peu de lignes, les points sont isolés les uns des autres et un modèle souple trouve toujours des motifs qui n’existent pas.',
            'when_to_use' => [
                'Avant tout premier modèle, pour savoir pourquoi on sépare entraînement et test et quoi regarder dans les deux erreurs.',
                'Quand un modèle est excellent sur l’entraînement et décevant sur de nouvelles données : c’est le signe typique du surapprentissage.',
                'Pour choisir un réglage de complexité (degré, profondeur d’arbre, nombre de voisins, pénalité) de manière raisonnée.',
            ],
            'when_to_avoid' => [
                'Ne jugez jamais un modèle sur sa seule erreur d’entraînement : elle diminue toujours quand la complexité augmente.',
                'Ne choisissez pas la complexité en regardant plusieurs fois le jeu de test : utilisez une validation croisée sur l’entraînement.',
                'Avec très peu de données, un seul découpage entraînement/test est trop instable pour conclure : préférez la validation croisée.',
            ],
            'result_reading' => 'En Python, avec 20 points d’entraînement et 40 de test, la droite (degré 1) a une erreur quadratique moyenne de 0.242 en entraînement et 0.281 en test : les deux sont élevées, c’est du sous-apprentissage. Le degré 3 descend à 0.045 et 0.060 : les deux erreurs sont basses et proches, c’est le bon compromis (le bruit ajouté a une variance de 0,09, aucun modèle ne peut faire beaucoup mieux). Au degré 9 puis 15, l’erreur d’entraînement continue de baisser (0.033 puis 0.028) mais l’erreur de test remonte (0.086 puis 0.250) : la courbe ondule pour passer par les points bruités. En R, le tirage est différent mais le schéma est le même : 0.323/0.236 au degré 1, 0.080/0.103 au degré 3, puis 0.022 en entraînement contre 3064.207 en test au degré 15. Ce chiffre énorme vient des zones sans point d’entraînement, où le polynôme part vers l’infini, comme le montre le troisième panneau.',
            'report_sentence' => 'Le polynôme de degré 3 offre le meilleur compromis : erreur quadratique moyenne de [0,045] en entraînement et [0,060] en test, alors que le degré 15 atteint [0,028] en entraînement mais [0,250] en test, signe de surapprentissage.',
            'common_errors' => [
                'Évaluer le modèle sur les données qui ont servi à l’entraîner, ce qui récompense le surapprentissage.',
                'Croire qu’un modèle plus complexe est toujours meilleur parce que son erreur d’entraînement baisse.',
                'Ajouter des dizaines de variables sans augmenter le nombre de lignes : la malédiction de la dimension favorise les motifs fortuits.',
                'Faire la préparation (mise à l’échelle, sélection de variables) sur toutes les données avant la séparation : le test n’est plus vraiment nouveau.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-regression', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-numpy', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'numpy', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'NumPy 2.4.6', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'NumPy 2.4.6', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
Degré  Erreur entraînement  Erreur test
    1                0.242        0.281
    3                0.045        0.060
    9                0.033        0.086
   15                0.028        0.250
OUTPUT,
                    'figure' => 'principes-ml-supervise-py.png',
                    'figure_alt' => 'Trois panneaux montrent les mêmes points d’entraînement (ronds bleus) et de test (croix orange) autour d’une sinusoïde. La droite de degré 1 passe à côté de la forme, la courbe de degré 3 suit bien la sinusoïde et la courbe de degré 15 ondule et plonge au bord droit.',
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_squared_error
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import PolynomialFeatures

rng = np.random.default_rng(42)
x = rng.uniform(0, 1, 60)
y = np.sin(2 * np.pi * x) + rng.normal(0, 0.3, 60)  # Vraie courbe + bruit.
x_train, y_train = x[:20].reshape(-1, 1), y[:20]
x_test, y_test = x[20:].reshape(-1, 1), y[20:]

print("Degré  Erreur entraînement  Erreur test")
modeles = {}
for degre in [1, 3, 9, 15]:
    modele = make_pipeline(PolynomialFeatures(degre), LinearRegression())
    modele.fit(x_train, y_train)
    err_train = mean_squared_error(y_train, modele.predict(x_train))
    err_test = mean_squared_error(y_test, modele.predict(x_test))
    print(f"{degre:>5}  {err_train:>19.3f}  {err_test:>11.3f}")
    modeles[degre] = modele

grille = np.linspace(0, 1, 300).reshape(-1, 1)
fig, axes = plt.subplots(1, 3, figsize=(10, 3.6), sharey=True)
titres = {1: "Degré 1 : sous-apprentissage", 3: "Degré 3 : bon compromis", 15: "Degré 15 : surapprentissage"}
for ax, degre in zip(axes, [1, 3, 15]):
    ax.scatter(x_train, y_train, color="#0891b2", s=18, label="Entraînement")
    ax.scatter(x_test, y_test, color="#c2410c", s=18, marker="x", label="Test")
    ax.plot(grille, modeles[degre].predict(grille), color="#047857", linewidth=2)
    ax.set_title(titres[degre])
    ax.set_xlabel("x")
    ax.set_ylim(-2, 2)
axes[0].set_ylabel("y")
axes[0].legend(loc="lower left")
fig.suptitle("Trop simple ou trop souple : seul le degré moyen généralise", y=1.03)
plt.savefig("principes-ml-supervise-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'matplotlib.use("Agg") permet de produire une image sans fenêtre. PolynomialFeatures crée les puissances de x (x, x², x³…), LinearRegression ajuste les coefficients et make_pipeline enchaîne les deux.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Simuler des données connues', 'explanation' => 'Les 60 valeurs de x sont tirées au hasard entre 0 et 1 ; y suit une sinusoïde plus un bruit d’écart-type 0,3. Connaître la vraie courbe permet de voir qui la retrouve. Les 20 premiers points servent à l’entraînement, les 40 autres au test.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Ajuster des polynômes de degré croissant', 'explanation' => 'Pour chaque degré, le modèle est entraîné sur les 20 points seulement, puis l’erreur quadratique moyenne (moyenne des écarts au carré) est calculée sur l’entraînement et sur le test. Chaque modèle est gardé pour le graphique.', 'line_start' => 16, 'line_end' => 24],
                        ['title' => 'Tracer trois cas typiques', 'explanation' => 'Sur une grille fine de x, on dessine la courbe apprise pour les degrés 1, 3 et 15, avec les points d’entraînement et de test. set_ylim fixe la même échelle verticale pour comparer les panneaux.', 'line_start' => 26, 'line_end' => 37],
                        ['title' => 'Enregistrer la figure', 'explanation' => 'Le titre général résume la leçon ; savefig écrit l’image au format PNG, sans marges inutiles.', 'line_start' => 38, 'line_end' => 39],
                    ],
                    'parameters' => [
                        ['name' => 'degre (PolynomialFeatures)', 'role' => 'Degré du polynôme, donc complexité du modèle.', 'effect_if_increased' => 'La courbe devient plus souple : l’erreur d’entraînement baisse toujours, l’erreur de test baisse puis remonte.', 'starting_value' => 'Comparer plusieurs valeurs, ici 1, 3, 9 et 15'],
                        ['name' => 'rng.normal(0, 0.3, 60)', 'role' => 'Bruit ajouté à la vraie courbe (écart-type 0,3).', 'effect_if_increased' => 'Plus de bruit rend le surapprentissage plus facile et plus visible ; l’erreur minimale possible augmente.', 'starting_value' => '0.3'],
                        ['name' => 'taille de l’entraînement (x[:20])', 'role' => 'Nombre de points vus par le modèle.', 'effect_if_increased' => 'Avec plus de points, un modèle complexe surapprend moins : la variance diminue.', 'starting_value' => '20'],
                        ['name' => 'default_rng(42)', 'role' => 'Graine du générateur aléatoire.', 'effect_if_increased' => 'Une autre graine donne d’autres points, donc d’autres chiffres, mais la même allure générale.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats', 'graphics'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
 degre erreur_entrainement erreur_test
     1               0.323       0.236
     3               0.080       0.103
     9               0.043       0.124
    15               0.022    3064.207
OUTPUT,
                    'figure' => 'principes-ml-supervise-r.png',
                    'figure_alt' => 'Trois panneaux avec les points d’entraînement (ronds bleus) et de test (croix orange) autour d’une sinusoïde. La droite de degré 1 est trop simple, la courbe de degré 3 suit la tendance, la courbe de degré 15 ondule entre les points et sort du cadre à gauche.',
                    'code' => <<<'R'
set.seed(42)
vraie_courbe <- function(x) sin(2 * pi * x)
x_train <- runif(20, 0, 1)
x_test <- runif(40, min(x_train), max(x_train))  # Test dans le même intervalle.
entrainement <- data.frame(x = x_train, y = vraie_courbe(x_train) + rnorm(20, 0, 0.3))
test <- data.frame(x = x_test, y = vraie_courbe(x_test) + rnorm(40, 0, 0.3))

erreur <- function(modele, donnees) mean((donnees$y - predict(modele, donnees))^2)
modeles <- list()
resultats <- data.frame()
for (degre in c(1, 3, 9, 15)) {
  formule <- as.formula(paste("y ~ poly(x,", degre, ")"))
  modele <- lm(formule, data = entrainement)
  modeles[[as.character(degre)]] <- modele
  resultats <- rbind(resultats, data.frame(
    degre = degre,
    erreur_entrainement = round(erreur(modele, entrainement), 3),
    erreur_test = round(erreur(modele, test), 3)
  ))
}
print(resultats, row.names = FALSE)

grille <- data.frame(x = seq(min(x_train), max(x_train), length.out = 300))
titres <- c("1" = "Degré 1 : sous-apprentissage", "3" = "Degré 3 : bon compromis",
            "15" = "Degré 15 : surapprentissage")
png("principes-ml-supervise-r.png", width = 1100, height = 420, res = 110)
par(mfrow = c(1, 3), oma = c(0, 0, 2, 0))
for (degre in c("1", "3", "15")) {
  plot(entrainement$x, entrainement$y, pch = 19, col = "#0891b2", ylim = c(-2, 2),
       xlab = "x", ylab = "y", main = titres[degre])
  points(test$x, test$y, pch = 4, col = "#c2410c")
  lines(grille$x, predict(modeles[[degre]], grille), col = "#047857", lwd = 2)
  if (degre == "1") legend("bottomleft", c("Entraînement", "Test"), pch = c(19, 4),
                           col = c("#0891b2", "#c2410c"), bg = "white")
}
mtext("Trop simple ou trop souple : seul le degré moyen généralise", outer = TRUE, cex = 1.1)
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Simuler les données', 'explanation' => 'Vingt valeurs de x servent à l’entraînement. Les 40 valeurs de test sont tirées dans le même intervalle, pour mesurer la généralisation et non l’extrapolation. y suit une sinusoïde plus un bruit d’écart-type 0,3.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Définir l’erreur', 'explanation' => 'La fonction erreur calcule l’erreur quadratique moyenne d’un modèle sur un tableau donné. Les listes vides recevront les modèles et les résultats.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Ajuster les polynômes', 'explanation' => 'Pour chaque degré, la formule y ~ poly(x, degré) est construite en texte puis ajustée par lm sur l’entraînement. Écrire le degré en dur dans la formule évite que predict ne relise plus tard une autre valeur de la variable degre. Les deux erreurs sont rangées dans un tableau.', 'line_start' => 11, 'line_end' => 21],
                        ['title' => 'Dessiner les trois cas', 'explanation' => 'png ouvre le fichier image ; par(mfrow) place trois graphiques côte à côte. Pour chaque degré, on trace les points, les croix de test et la courbe prédite sur une grille fine ; la légende n’est ajoutée qu’au premier panneau.', 'line_start' => 23, 'line_end' => 35],
                        ['title' => 'Titre et fermeture', 'explanation' => 'mtext écrit le titre commun dans la marge extérieure ; dev.off ferme le fichier, invisible évite d’afficher « null device ».', 'line_start' => 36, 'line_end' => 37],
                    ],
                    'parameters' => [
                        ['name' => 'poly(x, degre)', 'role' => 'Crée des polynômes orthogonaux de x jusqu’au degré demandé.', 'effect_if_increased' => 'Le modèle devient plus souple et finit par suivre le bruit.', 'starting_value' => '1, 3, 9 et 15 pour comparer'],
                        ['name' => 'rnorm(…, 0, 0.3)', 'role' => 'Bruit ajouté à la vraie courbe.', 'effect_if_increased' => 'Plus de bruit, plus de surapprentissage pour les degrés élevés.', 'starting_value' => '0.3'],
                        ['name' => 'runif(20, 0, 1)', 'role' => 'Nombre de points d’entraînement.', 'effect_if_increased' => 'Plus de points réduisent la variance et l’écart entre erreur d’entraînement et de test.', 'starting_value' => '20'],
                        ['name' => 'ylim', 'role' => 'Limites communes de l’axe vertical.', 'effect_if_increased' => 'Un intervalle plus large montre mieux les envolées du degré 15 mais écrase les autres courbes.', 'starting_value' => 'c(-2, 2)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'comparer-modeles',
            'title' => 'Comparer plusieurs modèles sur le même problème',
            'level' => 'debutant',
            'summary' => 'Évaluer plusieurs algorithmes avec la même validation croisée et les mêmes plis, puis choisir en tenant compte du score, de sa stabilité et des contraintes pratiques.',
            'principle' => 'Aucun algorithme n’est le meilleur sur tous les problèmes : il faut donc en essayer plusieurs. Pour que la comparaison soit juste, tous les modèles sont évalués de la même façon : même métrique et même validation croisée (cross-validation), avec exactement les mêmes plis. Chaque modèle reçoit alors un score moyen et un écart-type, qui indique à quel point le score varie d’un pli à l’autre. Deux modèles dont les moyennes diffèrent de moins d’un écart-type sont pratiquement à égalité. Le score n’est pas le seul critère : un modèle plus simple et plus lisible, plus rapide ou plus facile à maintenir est souvent préférable à un modèle à peine meilleur. Certains modèles (régression logistique, k plus proches voisins, SVM) exigent aussi une mise à l’échelle des variables, que l’on place dans un pipeline pour qu’elle soit refaite dans chaque pli.',
            'when_to_use' => [
                'Au début d’un projet, pour savoir quelles familles de modèles conviennent à vos données.',
                'Pour justifier le choix d’un modèle dans un rapport, avec des chiffres comparables.',
                'Avant de régler finement les hyperparamètres, pour ne régler que les deux ou trois candidats les plus prometteurs.',
            ],
            'when_to_avoid' => [
                'Si les modèles ne sont pas évalués sur les mêmes plis : les écarts peuvent venir du découpage et non du modèle.',
                'Pour déclarer un vainqueur sur une différence plus petite que l’écart-type entre plis.',
                'Comme estimation finale de performance si vous avez choisi le modèle en regardant ces scores : gardez un jeu de test à part.',
            ],
            'result_reading' => 'En Python, sur 5 plis stratifiés, le SVM à noyau RBF obtient la meilleure exactitude moyenne (0.977, écart-type 0.016), suivi de près par la régression logistique (0.974, écart-type 0.017) : l’écart de 0,003 est bien plus petit que l’écart-type, les deux sont à égalité. Viennent ensuite les k plus proches voisins (0.963), la forêt aléatoire (0.954, la plus stable avec un écart-type de 0.010), le gradient boosting (0.951) et l’arbre seul (0.923, le plus variable : de 0.868 à 0.956 selon le pli). En R, avec d’autres plis, le SVM linéaire arrive en tête (0.975) et l’arbre en dernier (0.930). La régression logistique tombe à 0.942 : sans pénalité, glm ajuste des coefficients énormes sur ces 30 variables très corrélées, alors que scikit-learn applique par défaut une pénalité L2. Python calcule l’écart-type de population (division par n), R l’écart-type d’échantillon (division par n - 1). Sur ces données, un modèle linéaire normalisé suffit : il est aussi rapide et plus lisible que les ensembles.',
            'report_sentence' => 'Six modèles ont été comparés par validation croisée stratifiée à 5 plis (mêmes plis pour tous) : le SVM ([0,977] ± [0,016]) et la régression logistique régularisée ([0,974] ± [0,017]) obtiennent les meilleures exactitudes moyennes, sans différence nette entre eux.',
            'common_errors' => [
                'Comparer des modèles évalués sur des découpages différents, ou sur un seul découpage entraînement/test.',
                'Normaliser toutes les données avant la validation croisée au lieu de placer la mise à l’échelle dans un pipeline.',
                'Comparer un modèle réglé longuement à des modèles laissés avec leurs valeurs par défaut.',
                'Ignorer l’écart-type et retenir le premier du classement alors que les trois premiers sont à égalité.',
                'Oublier les critères pratiques : temps de calcul, interprétabilité, besoin de mise à l’échelle, facilité de mise en production.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-machine-learning', 'domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-caret'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
                modele  moyenne  ecart_type   min   max
       SVM (noyau RBF)    0.977       0.016 0.947 0.991
 Régression logistique    0.974       0.017 0.947 0.991
k plus proches voisins    0.963       0.018 0.939 0.982
       Forêt aléatoire    0.954       0.010 0.939 0.965
     Gradient boosting    0.951       0.025 0.904 0.973
     Arbre de décision    0.923       0.030 0.868 0.956
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.ensemble import GradientBoostingClassifier, RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import StratifiedKFold, cross_val_score
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.svm import SVC
from sklearn.tree import DecisionTreeClassifier

donnees = pd.read_csv("cancer_sein.csv")
X = donnees.drop(columns="diagnostic")
y = (donnees["diagnostic"] == "maligne").astype(int)

modeles = {
    "Régression logistique": make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000)),
    "k plus proches voisins": make_pipeline(StandardScaler(), KNeighborsClassifier(n_neighbors=5)),
    "Arbre de décision": DecisionTreeClassifier(max_depth=4, random_state=42),
    "Forêt aléatoire": RandomForestClassifier(n_estimators=200, random_state=42, n_jobs=1),
    "SVM (noyau RBF)": make_pipeline(StandardScaler(), SVC(C=1.0)),
    "Gradient boosting": GradientBoostingClassifier(random_state=42),
}
plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)  # Mêmes plis pour tous.

lignes = []
for nom, modele in modeles.items():
    scores = cross_val_score(modele, X, y, cv=plis, scoring="accuracy")
    lignes.append({"modele": nom, "moyenne": scores.mean(), "ecart_type": scores.std(),
                   "min": scores.min(), "max": scores.max()})

tableau = pd.DataFrame(lignes).sort_values("moyenne", ascending=False)
print(tableau.round(3).to_string(index=False))
PY,
                    'explanations' => [
                        ['title' => 'Importer les six familles de modèles', 'explanation' => 'Chaque import correspond à un algorithme ; StratifiedKFold et cross_val_score organisent la validation croisée, make_pipeline et StandardScaler la mise à l’échelle.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Charger les données', 'explanation' => 'Les 30 mesures forment X ; la cible y vaut 1 pour une tumeur maligne et 0 pour une tumeur bénigne.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Déclarer les modèles', 'explanation' => 'Les modèles sensibles à l’échelle des variables (régression logistique, k-NN, SVM) sont placés dans un pipeline avec StandardScaler : la normalisation est recalculée dans chaque pli, sur l’entraînement du pli seulement. Les arbres et ensembles d’arbres n’en ont pas besoin.', 'line_start' => 15, 'line_end' => 22],
                        ['title' => 'Fixer des plis communs', 'explanation' => 'Un seul objet StratifiedKFold est créé et réutilisé : tous les modèles sont jugés sur exactement les mêmes 5 découpages, avec la proportion de tumeurs malignes respectée dans chaque pli.', 'line_start' => 23, 'line_end' => 23],
                        ['title' => 'Évaluer et résumer', 'explanation' => 'Pour chaque modèle, cross_val_score renvoie les 5 exactitudes ; on garde la moyenne, l’écart-type, le minimum et le maximum. Le tableau est trié du meilleur au moins bon.', 'line_start' => 25, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'n_splits', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Chaque modèle s’entraîne sur plus de données et le score est plus fiable, mais le calcul est plus long.', 'starting_value' => '5'],
                        ['name' => 'shuffle / random_state', 'role' => 'Mélange les lignes avant le découpage, de façon reproductible.', 'effect_if_increased' => 'Une autre graine change les plis et un peu les scores : les écarts minimes entre modèles peuvent s’inverser.', 'starting_value' => 'shuffle=True, random_state=42'],
                        ['name' => 'scoring', 'role' => 'Métrique utilisée pour comparer les modèles.', 'effect_if_increased' => 'Pas d’ordre : choisissez la métrique qui reflète votre objectif ("accuracy", "roc_auc", "f1"…).', 'starting_value' => '"accuracy"'],
                        ['name' => 'StandardScaler', 'role' => 'Centre et réduit chaque variable dans le pipeline.', 'effect_if_increased' => 'Indispensable pour les modèles fondés sur des distances ou des coefficients pénalisés ; sans effet sur les arbres.', 'starting_value' => 'Présent pour la logistique, k-NN et SVM'],
                        ['name' => 'max_depth / n_estimators / n_neighbors / C', 'role' => 'Réglages de base de chaque modèle.', 'effect_if_increased' => 'Chacun augmente la complexité de son modèle ; ici des valeurs raisonnables suffisent pour un premier tri.', 'starting_value' => 'max_depth=4, n_estimators=200, n_neighbors=5, C=1.0'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret', 'randomForest', 'gbm', 'e1071'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1', 'randomForest 4.7-1.2', 'gbm 2.3.1', 'e1071 1.7-16'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1', 'randomForest 4.7-1.2', 'gbm 2.3.1', 'e1071 1.7-16'],
                    'sample_output' => <<<'OUTPUT'
                      moyenne ecart_type   min   max
svm_lineaire            0.975      0.007 0.965 0.983
k_voisins               0.965      0.015 0.938 0.974
boosting                0.961      0.020 0.930 0.982
foret                   0.954      0.029 0.904 0.974
regression_logistique   0.942      0.019 0.920 0.965
arbre                   0.930      0.022 0.904 0.965
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(caret))

donnees <- read.csv("cancer_sein.csv")
donnees$diagnostic <- factor(donnees$diagnostic, levels = c("benigne", "maligne"))

set.seed(42)
plis <- createFolds(donnees$diagnostic, k = 5, returnTrain = TRUE)  # Mêmes plis pour tous.
controle <- trainControl(method = "cv", index = plis)

entrainer <- function(methode, grille, normaliser = FALSE, ...) {
  set.seed(42)
  train(diagnostic ~ ., data = donnees, method = methode, trControl = controle,
        tuneGrid = grille, preProcess = if (normaliser) c("center", "scale") else NULL, ...)
}
modeles <- list(
  regression_logistique = suppressWarnings(entrainer("glm", NULL, TRUE, family = binomial)),
  k_voisins = entrainer("knn", data.frame(k = 5), TRUE),
  arbre = entrainer("rpart2", data.frame(maxdepth = 4)),
  foret = entrainer("rf", data.frame(mtry = 5), ntree = 200),
  svm_lineaire = entrainer("svmLinear2", data.frame(cost = 1), TRUE),
  boosting = entrainer("gbm", data.frame(n.trees = 100, interaction.depth = 3,
                       shrinkage = 0.1, n.minobsinnode = 10), verbose = FALSE)
)

scores <- sapply(modeles, function(m) m$resample$Accuracy)
tableau <- data.frame(moyenne = colMeans(scores), ecart_type = apply(scores, 2, sd),
                      min = apply(scores, 2, min), max = apply(scores, 2, max))
print(round(tableau[order(-tableau$moyenne), ], 3))
R,
                    'explanations' => [
                        ['title' => 'Charger caret et les données', 'explanation' => 'caret offre une même fonction train pour des dizaines d’algorithmes. La cible est transformée en facteur avec « benigne » comme premier niveau.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Créer des plis communs', 'explanation' => 'createFolds fabrique 5 plis stratifiés ; returnTrain = TRUE renvoie les lignes d’entraînement de chaque pli. Passés dans trainControl(index = plis), ils sont imposés à tous les modèles.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Une fonction d’entraînement unique', 'explanation' => 'entrainer appelle train avec les plis communs, une grille de réglages fixée (tuneGrid) et, si demandé, un centrage-réduction refait dans chaque pli (preProcess). Les arguments supplémentaires (...) sont transmis au modèle.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Entraîner les six modèles', 'explanation' => 'glm est la régression logistique (ses avertissements de convergence sont masqués, voir la lecture des résultats), knn les voisins, rpart2 un arbre de profondeur limitée, rf la forêt aléatoire, svmLinear2 un SVM linéaire du package e1071 et gbm le boosting de gradient.', 'line_start' => 15, 'line_end' => 23],
                        ['title' => 'Résumer les scores', 'explanation' => 'resample contient l’exactitude de chaque pli. sapply les range en colonnes, une par modèle ; on calcule moyenne, écart-type, minimum et maximum, puis on trie par moyenne décroissante.', 'line_start' => 25, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'k (createFolds)', 'role' => 'Nombre de plis.', 'effect_if_increased' => 'Estimation plus fiable mais plus longue à calculer.', 'starting_value' => '5'],
                        ['name' => 'index (trainControl)', 'role' => 'Liste des lignes d’entraînement de chaque pli, imposée à tous les modèles.', 'effect_if_increased' => 'Sans ce paramètre, chaque appel de train tirerait ses propres plis et la comparaison serait moins juste.', 'starting_value' => 'plis créés une seule fois'],
                        ['name' => 'tuneGrid', 'role' => 'Valeurs des hyperparamètres testées.', 'effect_if_increased' => 'Une grille plus grande règle chaque modèle, mais allonge le calcul et mélange comparaison et réglage.', 'starting_value' => 'Une seule valeur par modèle pour un premier tri'],
                        ['name' => 'preProcess', 'role' => 'Centrage et réduction des variables, refaits dans chaque pli.', 'effect_if_increased' => 'Nécessaire pour knn, svm et la logistique ; inutile pour les arbres.', 'starting_value' => 'c("center", "scale")'],
                        ['name' => 'mtry / ntree / maxdepth / cost', 'role' => 'Réglages de base de la forêt, de l’arbre et du SVM.', 'effect_if_increased' => 'Chacun augmente la complexité ou la stabilité de son modèle.', 'starting_value' => 'mtry = 5, ntree = 200, maxdepth = 4, cost = 1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'extra-trees',
            'title' => 'Extra Trees : arbres extrêmement aléatoires',
            'level' => 'intermediaire',
            'summary' => 'Une variante de la forêt aléatoire qui tire les seuils de coupure au hasard : plus rapide, souvent aussi précise et parfois plus stable.',
            'principle' => 'Les Extra Trees (extremely randomized trees, arbres extrêmement aléatoires) ressemblent à une forêt aléatoire : on construit des centaines d’arbres et on fait la moyenne de leurs prédictions. Deux différences les distinguent. D’abord, à chaque nœud, au lieu de chercher le meilleur seuil pour chaque variable candidate, l’algorithme tire un seuil au hasard entre le minimum et le maximum de la variable, puis garde la meilleure de ces coupures aléatoires. Ensuite, par défaut, chaque arbre utilise toutes les lignes d’entraînement, sans échantillon bootstrap. Les arbres sont donc plus différents les uns des autres, ce qui réduit la variance de la moyenne, au prix d’un léger biais. Comme il n’y a plus de recherche du meilleur seuil, l’entraînement est aussi plus rapide.',
            'when_to_use' => [
                'Vous utilisez déjà une forêt aléatoire et voulez une alternative rapide à comparer.',
                'Les variables sont numériques et bruitées : la randomisation des seuils lisse les prédictions.',
                'Le temps d’entraînement compte, sur un grand jeu de données avec beaucoup d’arbres.',
            ],
            'when_to_avoid' => [
                'Vous avez besoin d’un modèle lisible : comme la forêt, des centaines d’arbres ne s’interprètent pas un par un.',
                'Beaucoup de variables sont inutiles : les seuils aléatoires coupent plus souvent sur du bruit, ce qui peut dégrader le modèle.',
                'Vous voulez une estimation hors sac (OOB) : sans bootstrap, il n’y a pas de lignes hors sac par défaut.',
            ],
            'result_reading' => 'En Python, sur un échantillon de 2 000 logements et 5 plis, les Extra Trees obtiennent un R² moyen de 0.750 (écart-type 0.021) contre 0.729 (0.024) pour la forêt aléatoire : les deux modèles expliquent environ les trois quarts de la variance de la valeur médiane, avec un léger avantage aux Extra Trees. En R (ranger, autre échantillon et autres plis), les deux règles de coupure sont à égalité : 0.759 pour extratrees et 0.756 pour variance (forêt classique), avec des écarts-types d’environ 0.03, dix fois plus grands que la différence. Dans les deux langages, le revenu médian domine l’importance des variables (0.425 en Python, 0.466 en R, en part de l’importance totale), suivi de la position (longitude, latitude) et du nombre moyen d’occupants. Conclusion honnête : sur ces données, Extra Trees vaut la forêt aléatoire, et l’un ou l’autre peut être retenu.',
            'report_sentence' => 'Sur 5 plis, les Extra Trees (200 arbres) atteignent un R² moyen de [0,750] ± [0,021], contre [0,729] ± [0,024] pour la forêt aléatoire ; le revenu médian est de loin la variable la plus importante.',
            'common_errors' => [
                'Comparer Extra Trees et forêt aléatoire avec des réglages différents (nombre d’arbres, variables par nœud) : la comparaison n’est plus équitable.',
                'Conclure à une supériorité nette à partir d’un écart plus petit que l’écart-type entre plis.',
                'Lire l’importance par impureté comme un effet causal ; elle favorise aussi les variables continues à nombreuses valeurs.',
                'Laisser n_jobs ou num.threads au maximum quand on veut des résultats exactement reproductibles et comparables.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'random-forest',
            'taxonomies' => ['domaine-machine-learning', 'objectif-regression', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Forêt aléatoire  R2 moyen = 0.729 (écart-type 0.024)
Extra Trees      R2 moyen = 0.750 (écart-type 0.021)

Importance des variables (Extra Trees) :
revenu_median       0.425
longitude           0.125
occupants_moyens    0.117
latitude            0.115
pieces_moyennes     0.072
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.ensemble import ExtraTreesRegressor, RandomForestRegressor
from sklearn.model_selection import KFold, cross_val_score

donnees = pd.read_csv("logements_californie.csv").sample(n=2000, random_state=42)
X = donnees.drop(columns="valeur_mediane")
y = donnees["valeur_mediane"]
plis = KFold(n_splits=5, shuffle=True, random_state=42)

modeles = {
    "Forêt aléatoire": RandomForestRegressor(n_estimators=200, max_features=0.5, random_state=42, n_jobs=1),
    "Extra Trees": ExtraTreesRegressor(n_estimators=200, max_features=0.5, random_state=42, n_jobs=1),
}
for nom, modele in modeles.items():
    scores = cross_val_score(modele, X, y, cv=plis, scoring="r2")
    print(f"{nom:<16} R2 moyen = {scores.mean():.3f} (écart-type {scores.std():.3f})")

extra = modeles["Extra Trees"].fit(X, y)
importances = pd.Series(extra.feature_importances_, index=X.columns)
print("\nImportance des variables (Extra Trees) :")
print(importances.sort_values(ascending=False).round(3).head(5).to_string())
PY,
                    'explanations' => [
                        ['title' => 'Importer les deux ensembles d’arbres', 'explanation' => 'RandomForestRegressor et ExtraTreesRegressor ont la même interface : on peut les échanger sans changer le reste du code.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Préparer un échantillon', 'explanation' => 'Le fichier compte 20 640 logements ; un échantillon de 2 000 lignes, tiré avec une graine, suffit à la démonstration et reste rapide. La cible est la valeur médiane des logements ; KFold définit 5 plis mélangés.', 'line_start' => 5, 'line_end' => 8],
                        ['title' => 'Comparer à réglages égaux', 'explanation' => 'Les deux modèles utilisent 200 arbres et la moitié des variables à chaque nœud (max_features=0.5). Seule change la façon de couper : meilleur seuil pour la forêt, seuils tirés au hasard pour les Extra Trees. cross_val_score renvoie le R² de chaque pli.', 'line_start' => 10, 'line_end' => 16],
                        ['title' => 'Lire l’importance des variables', 'explanation' => 'Le modèle est réentraîné sur tout l’échantillon. feature_importances_ donne la part de réduction d’erreur attribuée à chaque variable ; les cinq premières sont affichées.', 'line_start' => 18, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Prédictions plus stables, calcul plus long ; le gain devient faible après quelques centaines.', 'starting_value' => '200'],
                        ['name' => 'max_features', 'role' => 'Part des variables tirées comme candidates à chaque nœud.', 'effect_if_increased' => 'Les arbres se ressemblent davantage ; une valeur faible augmente la diversité et le biais.', 'starting_value' => '0.5 ici ; 1.0 par défaut en régression'],
                        ['name' => 'bootstrap', 'role' => 'Non modifié ici : False par défaut pour Extra Trees, True pour la forêt.', 'effect_if_increased' => 'Passer à True ajoute du hasard sur les lignes et permet un score hors sac.', 'starting_value' => 'False (Extra Trees)'],
                        ['name' => 'scoring="r2"', 'role' => 'Part de la variance de la cible expliquée par le modèle.', 'effect_if_increased' => 'Plus proche de 1, meilleur ; 0 correspond à prédire toujours la moyenne.', 'starting_value' => '"r2"'],
                        ['name' => 'random_state / n_jobs', 'role' => 'Graine des tirages et nombre de cœurs.', 'effect_if_increased' => 'Une autre graine change légèrement les scores ; plus de cœurs accélère le calcul.', 'starting_value' => 'random_state=42, n_jobs=1'],
                    ],
                ],
                [
                    'slug' => 'r-ranger',
                    'language' => 'r',
                    'libraries' => ['ranger'],
                    'target_versions' => ['R 4.5.2', 'ranger 0.18.0'],
                    'tested_versions' => ['R 4.5.2', 'ranger 0.18.0'],
                    'sample_output' => <<<'OUTPUT'
       regle r2.moyenne r2.ecart_type
1 extratrees      0.759         0.034
2   variance      0.756         0.033

Importance des variables (Extra Trees) :
                 importance
revenu_median         0.466
longitude             0.116
occupants_moyens      0.112
latitude              0.105
pieces_moyennes       0.069
OUTPUT,
                    'code' => <<<'R'
suppressWarnings(suppressPackageStartupMessages(library(ranger)))

set.seed(42)
donnees <- read.csv("logements_californie.csv")
donnees <- donnees[sample(nrow(donnees), 2000), ]
plis <- sample(rep(1:5, length.out = nrow(donnees)))  # Mêmes plis pour les deux modèles.

r2 <- function(observe, predit) 1 - sum((observe - predit)^2) / sum((observe - mean(observe))^2)
scores <- data.frame()
for (pli in 1:5) {
  entrainement <- donnees[plis != pli, ]
  test <- donnees[plis == pli, ]
  for (regle in c("variance", "extratrees")) {
    modele <- ranger(valeur_mediane ~ ., data = entrainement, num.trees = 200, mtry = 4,
                     splitrule = regle, seed = 42, num.threads = 1)
    predit <- predict(modele, test)$predictions
    scores <- rbind(scores, data.frame(regle = regle, r2 = r2(test$valeur_mediane, predit)))
  }
}
print(aggregate(r2 ~ regle, data = scores, FUN = function(x) round(c(moyenne = mean(x), ecart_type = sd(x)), 3)))

extra <- ranger(valeur_mediane ~ ., data = donnees, num.trees = 200, mtry = 4,
                splitrule = "extratrees", importance = "impurity", seed = 42, num.threads = 1)
importances <- sort(extra$variable.importance / sum(extra$variable.importance), decreasing = TRUE)
cat("\nImportance des variables (Extra Trees) :\n")
print(round(cbind(importance = head(importances, 5)), 3))
R,
                    'explanations' => [
                        ['title' => 'Charger ranger', 'explanation' => 'ranger est une implémentation rapide des forêts aléatoires ; son option splitrule = "extratrees" donne des Extra Trees. Les messages au chargement sont masqués.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Échantillon et plis', 'explanation' => '2 000 logements sont tirés au hasard ; chaque ligne reçoit un numéro de pli de 1 à 5, le même pour les deux modèles.', 'line_start' => 3, 'line_end' => 6],
                        ['title' => 'Validation croisée faite à la main', 'explanation' => 'La fonction r2 calcule la part de variance expliquée. Pour chaque pli, les deux modèles sont entraînés sur les quatre autres plis puis évalués sur le pli laissé de côté. splitrule = "variance" est la forêt classique, "extratrees" la version à seuils aléatoires.', 'line_start' => 8, 'line_end' => 19],
                        ['title' => 'Résumer par règle de coupure', 'explanation' => 'aggregate calcule, pour chaque règle, la moyenne et l’écart-type des 5 R².', 'line_start' => 20, 'line_end' => 20],
                        ['title' => 'Importance des variables', 'explanation' => 'Un modèle Extra Trees est ajusté sur tout l’échantillon avec importance = "impurity". Les importances sont divisées par leur somme pour être lues comme des parts, puis les cinq premières sont affichées en colonne.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'splitrule', 'role' => 'Règle de coupure : "variance" (meilleur seuil, forêt classique) ou "extratrees" (seuils aléatoires).', 'effect_if_increased' => 'Pas d’ordre : c’est le choix entre les deux méthodes.', 'starting_value' => '"extratrees"'],
                        ['name' => 'num.trees', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Plus stable, plus long à calculer.', 'starting_value' => '200 à 500'],
                        ['name' => 'mtry', 'role' => 'Nombre de variables candidates à chaque nœud.', 'effect_if_increased' => 'Arbres plus semblables entre eux ; une petite valeur augmente la diversité.', 'starting_value' => '4 (la moitié des 8 variables)'],
                        ['name' => 'num.random.splits', 'role' => 'Non modifié ici : nombre de seuils aléatoires essayés par variable avec "extratrees".', 'effect_if_increased' => 'Se rapproche de la recherche du meilleur seuil, donc de la forêt classique.', 'starting_value' => '1 (valeur par défaut)'],
                        ['name' => 'seed / num.threads', 'role' => 'Graine interne de ranger et nombre de fils de calcul.', 'effect_if_increased' => 'num.threads = 1 garantit des résultats reproductibles ; plus de fils accélère le calcul.', 'starting_value' => 'seed = 42, num.threads = 1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'adaboost',
            'title' => 'AdaBoost : boosting par pondération des erreurs',
            'level' => 'intermediaire',
            'summary' => 'Construire une suite de petits arbres où chacun se concentre sur les observations mal classées par les précédents, puis les faire voter avec des poids.',
            'principle' => 'AdaBoost (adaptive boosting, boosting adaptatif) est l’ancêtre des méthodes de boosting. Il commence avec un modèle très simple, souvent une souche (stump) : un arbre à une seule question. Après ce premier modèle, les observations mal classées reçoivent un poids plus fort, si bien que le modèle suivant s’efforce de les classer correctement. Chaque modèle reçoit lui-même un poids dans le vote final : plus il se trompe peu, plus sa voix compte. Le taux d’apprentissage (learning rate) réduit ces poids pour avancer plus prudemment. Contrairement au bagging, qui combine des modèles indépendants pour réduire la variance, le boosting construit les modèles l’un après l’autre pour réduire le biais. On peut montrer qu’AdaBoost minimise une perte exponentielle : c’est ce lien qu’utilise R, où gbm propose une perte « adaboost » dans son cadre de gradient boosting.',
            'when_to_use' => [
                'Pour comprendre le principe du boosting avant le gradient boosting, XGBoost ou LightGBM.',
                'Sur des données propres, de taille moyenne, avec une cible binaire et des variables numériques.',
                'Quand un modèle très simple (souche) est trop faible seul mais que vous voulez garder un ensemble léger.',
            ],
            'when_to_avoid' => [
                'Les étiquettes contiennent des erreurs ou des valeurs aberrantes : AdaBoost leur donne des poids de plus en plus forts.',
                'Vous cherchez la meilleure performance possible : le gradient boosting moderne (XGBoost, LightGBM) est en général plus performant et plus robuste.',
                'Vous avez besoin de règles lisibles : la somme pondérée de 200 arbres ne s’explique pas simplement.',
            ],
            'result_reading' => 'En Python, une souche seule classe correctement 0.888 des 143 tumeurs du test. Avec 5 arbres, AdaBoost passe à 0.951, puis progresse lentement : 0.958 à 20 arbres, 0.965 à 50, 0.972 à 100 et 0.979 à 200. Le premier arbre, qui coupe sur worst_perimeter, reçoit le poids le plus fort (1.29) ; les suivants, qui portent sur d’autres mesures (points concaves, texture), pèsent moins. En R, gbm avec la perte adaboost suit la même allure : 0.888 avec un arbre, 0.923 avec 5, puis 0.958 dès 20 arbres et un plateau jusqu’à 200. L’influence relative montre que worst_area (56.8 %) et worst_concave_points (26.7 %) portent l’essentiel du modèle. Les découpages diffèrent entre les langages, d’où des chiffres proches mais non identiques. Sur 143 tumeurs, une différence de 0,007 correspond à un seul patient : elle n’est pas significative.',
            'report_sentence' => 'Un modèle AdaBoost de 200 souches (taux d’apprentissage 0,5) atteint une exactitude de [0,979] sur le jeu de test, contre [0,888] pour une souche seule.',
            'common_errors' => [
                'Utiliser des arbres profonds comme modèles de base : AdaBoost surapprend vite ; des souches ou des arbres de profondeur 2 à 3 suffisent.',
                'Augmenter le nombre d’arbres sans surveiller la performance de validation : au-delà d’un point, le gain est nul ou négatif.',
                'Garder des étiquettes bruitées sans les vérifier : les erreurs d’étiquetage captent une part croissante du poids.',
                'En R avec gbm, oublier que la cible doit être codée 0/1 et que les prédictions sont sur l’échelle du score (seuil 0), pas en probabilités.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-gbm'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Souche seule, exactitude test : 0.888

Exactitude test selon le nombre d'arbres :
    1 arbre(s) : 0.888
    5 arbre(s) : 0.951
   20 arbre(s) : 0.958
   50 arbre(s) : 0.965
  100 arbre(s) : 0.972
  200 arbre(s) : 0.979

Poids des 5 premiers arbres : [1.29  1.067 0.7   0.602 0.642]
Variable testée par ces arbres : ['worst_perimeter', 'mean_concave_points', 'worst_concave_points', 'worst_texture', 'area_error']
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.ensemble import AdaBoostClassifier
from sklearn.metrics import accuracy_score
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier

donnees = pd.read_csv("cancer_sein.csv")
noms = donnees.columns.drop("diagnostic")
X = donnees[noms].to_numpy()  # Tableau NumPy : AdaBoost travaille sur les valeurs.
y = (donnees["diagnostic"] == "maligne").astype(int)
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)

souche = DecisionTreeClassifier(max_depth=1)  # Arbre à une seule question.
print("Souche seule, exactitude test :", round(souche.fit(X_train, y_train).score(X_test, y_test), 3))

ada = AdaBoostClassifier(estimator=souche, n_estimators=200, learning_rate=0.5, random_state=42)
ada.fit(X_train, y_train)

print("\nExactitude test selon le nombre d'arbres :")
for etape, predictions in enumerate(ada.staged_predict(X_test), start=1):
    if etape in [1, 5, 20, 50, 100, 200]:
        print(f"  {etape:>3} arbre(s) : {accuracy_score(y_test, predictions):.3f}")

print("\nPoids des 5 premiers arbres :", ada.estimator_weights_[:5].round(3))
variables = [noms[arbre.tree_.feature[0]] for arbre in ada.estimators_[:5]]
print("Variable testée par ces arbres :", variables)
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'AdaBoostClassifier assemble les modèles de base ; DecisionTreeClassifier fournit les souches.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Préparer les données', 'explanation' => 'Les noms des 30 mesures sont gardés à part et X est converti en tableau NumPy, ce qui évite un avertissement de scikit-learn lors des prédictions étape par étape. Un quart des tumeurs est réservé au test, en respectant la proportion de tumeurs malignes.', 'line_start' => 7, 'line_end' => 13],
                        ['title' => 'Une souche comme référence', 'explanation' => 'max_depth=1 donne un arbre à une seule question. Son exactitude seule sert de point de départ.', 'line_start' => 15, 'line_end' => 16],
                        ['title' => 'Entraîner AdaBoost', 'explanation' => '200 souches sont construites l’une après l’autre ; après chacune, les tumeurs mal classées voient leur poids augmenter. learning_rate=0.5 réduit le poids donné à chaque nouvelle souche.', 'line_start' => 18, 'line_end' => 19],
                        ['title' => 'Suivre la progression', 'explanation' => 'staged_predict renvoie les prédictions après 1, 2, 3… arbres ; on affiche l’exactitude de test à quelques étapes. On voit ainsi combien d’arbres sont réellement utiles.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Regarder les premiers arbres', 'explanation' => 'estimator_weights_ contient le poids de chaque souche dans le vote final. tree_.feature[0] donne la variable testée par la souche, retrouvée dans la liste des noms.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'estimator', 'role' => 'Modèle de base répété à chaque étape.', 'effect_if_increased' => 'Un arbre plus profond rend chaque étape plus forte mais augmente le risque de surapprentissage.', 'starting_value' => 'DecisionTreeClassifier(max_depth=1)'],
                        ['name' => 'n_estimators', 'role' => 'Nombre maximal de modèles de base.', 'effect_if_increased' => 'Améliore la performance puis plafonne ; à surveiller avec staged_predict ou une validation.', 'starting_value' => '50 à 200'],
                        ['name' => 'learning_rate', 'role' => 'Réduit la contribution de chaque modèle au vote.', 'effect_if_increased' => 'Apprentissage plus rapide mais plus brutal ; une valeur faible demande plus d’arbres.', 'starting_value' => '0.5 à 1.0'],
                        ['name' => 'random_state', 'role' => 'Graine des tirages internes.', 'effect_if_increased' => 'Une autre valeur peut changer légèrement les arbres en cas d’égalité entre coupures.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-gbm',
                    'language' => 'r',
                    'libraries' => ['gbm'],
                    'target_versions' => ['R 4.5.2', 'gbm 2.3.1'],
                    'tested_versions' => ['R 4.5.2', 'gbm 2.3.1'],
                    'sample_output' => <<<'OUTPUT'
 arbres exactitude_test
      1           0.888
      5           0.923
     20           0.958
     50           0.958
    100           0.958
    200           0.958

Variables les plus utilisées :
                     importance
worst_area                 56.8
worst_concave_points       26.7
mean_concave_points        10.0
worst_concavity             3.1
worst_texture               1.7
OUTPUT,
                    'code' => <<<'R'
suppressWarnings(suppressPackageStartupMessages(library(gbm)))

donnees <- read.csv("cancer_sein.csv")
donnees$maligne <- as.integer(donnees$diagnostic == "maligne")  # Cible 0/1 exigée par gbm.
donnees$diagnostic <- NULL

set.seed(42)
indices_train <- unlist(lapply(split(seq_len(nrow(donnees)), donnees$maligne), function(i) {
  sample(i, size = floor(0.75 * length(i)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

ada <- gbm(maligne ~ ., data = entrainement, distribution = "adaboost",
           n.trees = 200, interaction.depth = 1, shrinkage = 0.5,
           bag.fraction = 1, n.minobsinnode = 5)

etapes <- c(1, 5, 20, 50, 100, 200)
scores <- predict(ada, test, n.trees = etapes)  # Une colonne par nombre d'arbres.
exactitudes <- colMeans((scores > 0) == test$maligne)
print(data.frame(arbres = etapes, exactitude_test = round(exactitudes, 3)), row.names = FALSE)

cat("\nVariables les plus utilisées :\n")
importance <- summary(ada, plotit = FALSE)
print(head(data.frame(importance = round(importance$rel.inf, 1), row.names = importance$var), 5))
R,
                    'explanations' => [
                        ['title' => 'Charger gbm et coder la cible', 'explanation' => 'Le package adabag n’étant pas disponible, on utilise gbm, qui propose la perte exponentielle d’AdaBoost (distribution = "adaboost"). gbm exige une cible numérique 0/1 : 1 pour maligne.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Séparer entraînement et test', 'explanation' => 'Dans chaque classe, 75 % des lignes sont tirées pour l’entraînement ; le reste forme le test. set.seed rend le tirage reproductible.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Entraîner le boosting', 'explanation' => 'interaction.depth = 1 impose des souches, shrinkage = 0.5 joue le rôle du taux d’apprentissage et bag.fraction = 1 utilise toutes les lignes à chaque étape, comme AdaBoost (pas de sous-échantillonnage).', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Exactitude selon le nombre d’arbres', 'explanation' => 'predict avec un vecteur n.trees renvoie un score par nombre d’arbres. Ce score est sur une échelle de type log-cote : un score positif signifie « maligne ». On compare donc à 0 pour obtenir la classe.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Influence des variables', 'explanation' => 'summary calcule l’influence relative de chaque variable (en %, somme égale à 100) ; plotit = FALSE évite le graphique. Les cinq premières sont affichées.', 'line_start' => 23, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'distribution', 'role' => 'Fonction de perte : "adaboost" (perte exponentielle) au lieu de "bernoulli" (perte logistique).', 'effect_if_increased' => 'Pas d’ordre ; "adaboost" reproduit l’esprit d’AdaBoost, "bernoulli" est le gradient boosting classique.', 'starting_value' => '"adaboost"'],
                        ['name' => 'n.trees', 'role' => 'Nombre d’arbres construits.', 'effect_if_increased' => 'La performance progresse puis plafonne ; trop d’arbres peut surapprendre.', 'starting_value' => '200'],
                        ['name' => 'interaction.depth', 'role' => 'Profondeur de chaque arbre.', 'effect_if_increased' => 'Permet des interactions entre variables, avec plus de risque de surapprentissage.', 'starting_value' => '1 (souches)'],
                        ['name' => 'shrinkage', 'role' => 'Taux d’apprentissage : réduit la contribution de chaque arbre.', 'effect_if_increased' => 'Apprentissage plus rapide mais moins fin ; une valeur faible demande plus d’arbres.', 'starting_value' => '0.1 à 0.5'],
                        ['name' => 'bag.fraction', 'role' => 'Part des lignes tirée à chaque étape.', 'effect_if_increased' => '1 utilise toutes les lignes (AdaBoost classique) ; une valeur plus petite ajoute du hasard (boosting stochastique).', 'starting_value' => '1'],
                        ['name' => 'n.minobsinnode', 'role' => 'Effectif minimal dans une feuille.', 'effect_if_increased' => 'Des feuilles plus grosses rendent chaque arbre plus prudent.', 'starting_value' => '5 à 10'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'vote-stacking',
            'title' => 'Vote et stacking : combiner des modèles',
            'level' => 'avance',
            'summary' => 'Combiner les probabilités de modèles différents par une simple moyenne (vote) ou par un méta-modèle appris sur des prédictions hors pli (stacking).',
            'principle' => 'Des modèles de natures différentes (linéaire, voisins, arbres) ne se trompent pas sur les mêmes observations. Les combiner peut donc réduire l’erreur. Le vote (voting) est la combinaison la plus simple : chaque modèle donne sa probabilité, et l’on prend la moyenne (vote « soft ») ou la classe majoritaire (vote « hard »). Le stacking (empilement) va plus loin : un méta-modèle, souvent une régression logistique, apprend quel poids donner à chaque modèle de base. Ce méta-modèle doit être entraîné sur des prédictions hors pli (out-of-fold) : chaque ligne est prédite par des modèles qui ne l’ont pas vue pendant leur entraînement. Sinon, le méta-modèle ferait confiance aux modèles qui surapprennent le plus. Le gain est souvent modeste, et il faut toujours le comparer au meilleur modèle seul.',
            'when_to_use' => [
                'Plusieurs modèles de familles différentes ont des performances proches et leurs erreurs ne sont pas les mêmes.',
                'Vous cherchez à gagner les derniers points de performance (compétition, modèle critique) et acceptez plus de complexité.',
                'Vous avez besoin de bonnes probabilités : le stacking avec une régression logistique finale peut les améliorer.',
            ],
            'when_to_avoid' => [
                'Un modèle domine nettement les autres : la combinaison ajoute du calcul sans gain réel.',
                'Le modèle doit être expliqué simplement ou déployé avec peu de ressources.',
                'Les données sont trop petites pour produire des prédictions hors pli fiables : le méta-modèle surapprend.',
            ],
            'result_reading' => 'En Python, en validation croisée à 5 plis, la régression logistique est déjà le meilleur modèle seul (perte logarithmique 0.097, exactitude 0.974). Le vote soft (0.107) fait moins bien qu’elle sur la perte, car la moyenne simple donne autant de poids aux voisins et à la forêt, dont les probabilités sont moins bonnes (0.223 et 0.233). Le stacking obtient la meilleure perte logarithmique (0.087) : le méta-modèle donne le plus fort poids à la logistique (3.82, contre 2.71 et 2.67). En exactitude, en revanche, ni le vote ni le stacking (0.967 tous les deux) ne battent la logistique seule. En R, sur un jeu de test de 142 tumeurs, le stacking obtient à la fois la meilleure perte (0.151) et la meilleure exactitude (0.958) ; le vote (0.168) fait un peu mieux que chaque modèle seul en perte. Le méta-modèle R donne aussi le poids le plus fort à la logistique (11.49). La leçon : la combinaison améliore surtout les probabilités, et le gain en exactitude reste de l’ordre d’une ou deux tumeurs.',
            'report_sentence' => 'Un stacking (régression logistique, k plus proches voisins et forêt aléatoire, combinés par une régression logistique sur des prédictions hors pli) atteint une perte logarithmique de [0,087] en validation croisée, contre [0,097] pour le meilleur modèle seul.',
            'common_errors' => [
                'Entraîner le méta-modèle sur les prédictions des modèles de base faites sur leurs propres données d’entraînement : il surestime les modèles qui surapprennent.',
                'Combiner des modèles très semblables (trois forêts) : leurs erreurs sont corrélées et la combinaison n’apporte rien.',
                'Faire un vote « soft » avec des modèles dont les probabilités sont mal calibrées, sans regarder la perte logarithmique.',
                'Évaluer le stacking sur les mêmes plis qui ont servi à le construire, au lieu d’une validation imbriquée ou d’un test séparé.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-caret', 'outil-glmnet', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
logistique   perte log = 0.097   exactitude = 0.974
voisins      perte log = 0.223   exactitude = 0.960
foret        perte log = 0.233   exactitude = 0.953
vote (soft)  perte log = 0.107   exactitude = 0.967
stacking     perte log = 0.087   exactitude = 0.967

Poids du méta-modèle (logistique finale) :
  logistique 3.82
  voisins    2.71
  foret      2.67
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.ensemble import RandomForestClassifier, StackingClassifier, VotingClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import StratifiedKFold, cross_validate
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = pd.read_csv("cancer_sein.csv")
X = donnees.drop(columns="diagnostic")
y = (donnees["diagnostic"] == "maligne").astype(int)

bases = [
    ("logistique", make_pipeline(StandardScaler(), LogisticRegression(C=0.1, max_iter=1000))),
    ("voisins", make_pipeline(StandardScaler(), KNeighborsClassifier(n_neighbors=15))),
    ("foret", RandomForestClassifier(n_estimators=50, random_state=42, n_jobs=1)),
]
vote = VotingClassifier(estimators=bases, voting="soft")  # Moyenne des probabilités.
empilement = StackingClassifier(
    estimators=bases, final_estimator=LogisticRegression(),
    cv=5, stack_method="predict_proba",  # Probabilités hors pli pour le méta-modèle.
)

plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
modeles = dict(bases) | {"vote (soft)": vote, "stacking": empilement}
for nom, modele in modeles.items():
    res = cross_validate(modele, X, y, cv=plis, scoring=["neg_log_loss", "accuracy"])
    perte, exactitude = -res["test_neg_log_loss"].mean(), res["test_accuracy"].mean()
    print(f"{nom:<12} perte log = {perte:.3f}   exactitude = {exactitude:.3f}")

empilement.fit(X, y)
print("\nPoids du méta-modèle (logistique finale) :")
for (nom, _), poids in zip(bases, empilement.final_estimator_.coef_[0]):
    print(f"  {nom:<10} {poids:.2f}")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'VotingClassifier et StackingClassifier combinent des modèles ; cross_validate calcule plusieurs métriques en une seule validation croisée.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Charger les données', 'explanation' => 'Les 30 mesures forment X ; y vaut 1 pour une tumeur maligne.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Choisir des modèles de base variés', 'explanation' => 'Un modèle linéaire régularisé, un modèle de voisinage et un ensemble d’arbres font des erreurs différentes, ce qui donne une chance à la combinaison. Chacun porte un nom, réutilisé dans l’affichage.', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Construire le vote et l’empilement', 'explanation' => 'Le vote soft fait la moyenne des probabilités. Le stacking produit, par une validation croisée interne à 5 plis, les probabilités hors pli de chaque modèle de base, puis entraîne une régression logistique finale sur ces trois colonnes.', 'line_start' => 18, 'line_end' => 22],
                        ['title' => 'Comparer sur les mêmes plis', 'explanation' => 'Les trois modèles seuls, le vote et le stacking sont évalués sur les mêmes 5 plis, avec la perte logarithmique (qualité des probabilités, plus basse est meilleure) et l’exactitude.', 'line_start' => 24, 'line_end' => 29],
                        ['title' => 'Lire les poids du méta-modèle', 'explanation' => 'Le stacking est réentraîné sur toutes les données ; les coefficients de la logistique finale indiquent la confiance accordée à chaque modèle de base.', 'line_start' => 31, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'voting', 'role' => '"soft" fait la moyenne des probabilités, "hard" un vote à la majorité des classes.', 'effect_if_increased' => 'Pas d’ordre ; "soft" est en général meilleur si les probabilités sont fiables.', 'starting_value' => '"soft"'],
                        ['name' => 'final_estimator', 'role' => 'Méta-modèle qui combine les prédictions des modèles de base.', 'effect_if_increased' => 'Un méta-modèle complexe (forêt) surapprend facilement ; une régression logistique suffit le plus souvent.', 'starting_value' => 'LogisticRegression()'],
                        ['name' => 'cv (StackingClassifier)', 'role' => 'Nombre de plis utilisés pour produire les prédictions hors pli.', 'effect_if_increased' => 'Prédictions hors pli plus proches de celles du modèle final, au prix d’un calcul plus long.', 'starting_value' => '5'],
                        ['name' => 'stack_method', 'role' => 'Sortie des modèles de base transmise au méta-modèle.', 'effect_if_increased' => 'Pas d’ordre : "predict_proba" transmet des probabilités, plus riches que des classes.', 'starting_value' => '"predict_proba"'],
                        ['name' => 'C / n_neighbors / n_estimators', 'role' => 'Réglages des modèles de base.', 'effect_if_increased' => 'Chacun change la complexité de son modèle ; réglez d’abord chaque modèle seul.', 'starting_value' => 'C=0.1, n_neighbors=15, n_estimators=50'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret', 'glmnet', 'randomForest'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1', 'glmnet 4.1-10', 'randomForest 4.7-1.2'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1', 'glmnet 4.1-10', 'randomForest 4.7-1.2'],
                    'sample_output' => <<<'OUTPUT'
           perte_log exactitude
logistique     0.176      0.944
voisins        0.385      0.930
foret          0.171      0.944
vote           0.168      0.937
stacking       0.151      0.958

Poids du méta-modèle :
(Intercept)  logistique     voisins       foret
      -6.92       11.49        3.99        2.26
OUTPUT,
                    'code' => <<<'R'
suppressWarnings(suppressPackageStartupMessages(library(caret)))

donnees <- read.csv("cancer_sein.csv")
donnees$diagnostic <- factor(donnees$diagnostic, levels = c("benigne", "maligne"))
set.seed(42)
indices_train <- createDataPartition(donnees$diagnostic, p = 0.75, list = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

plis <- createFolds(entrainement$diagnostic, k = 5, returnTrain = TRUE)
controle <- trainControl(method = "cv", index = plis, classProbs = TRUE, savePredictions = "final")
reglages <- list(
  logistique = list(method = "glmnet", tuneGrid = data.frame(alpha = 0, lambda = 0.1),
                    preProcess = c("center", "scale")),
  voisins = list(method = "knn", tuneGrid = data.frame(k = 15), preProcess = c("center", "scale")),
  foret = list(method = "rf", tuneGrid = data.frame(mtry = 5), ntree = 100)
)
bases <- lapply(reglages, function(arguments) {
  set.seed(42)
  do.call(train, c(list(diagnostic ~ ., data = entrainement, trControl = controle), arguments))
})

# Probabilités hors pli (entraînement) et probabilités sur le test.
hors_pli <- sapply(bases, function(m) m$pred[order(m$pred$rowIndex), "maligne"])
proba_test <- sapply(bases, function(m) predict(m, test, type = "prob")$maligne)
meta <- glm(maligne ~ ., family = binomial,
            data = data.frame(hors_pli, maligne = entrainement$diagnostic == "maligne"))

proba_test <- cbind(proba_test, vote = rowMeans(proba_test),
                    stacking = predict(meta, data.frame(proba_test), type = "response"))
y_test <- test$diagnostic == "maligne"
perte_log <- function(p) -mean(y_test * log(pmax(p, 1e-15)) + (1 - y_test) * log(pmax(1 - p, 1e-15)))
print(round(data.frame(perte_log = apply(proba_test, 2, perte_log),
                       exactitude = colMeans((proba_test > 0.5) == y_test)), 3))
cat("\nPoids du méta-modèle :\n")
print(round(coef(meta), 2))
R,
                    'explanations' => [
                        ['title' => 'Charger et séparer', 'explanation' => 'createDataPartition réserve un quart des tumeurs au test en respectant la proportion de chaque diagnostic. Le test ne servira qu’à la toute fin.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Plis communs et prédictions gardées', 'explanation' => 'Les 5 plis sont créés une fois sur l’entraînement. classProbs = TRUE demande des probabilités et savePredictions = "final" conserve les prédictions faites sur chaque pli laissé de côté : ce sont les prédictions hors pli.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Entraîner trois modèles de base', 'explanation' => 'Chaque élément de reglages décrit un modèle : régression logistique pénalisée (glmnet, alpha = 0 pour une pénalité ridge), k plus proches voisins et forêt aléatoire. do.call passe ces arguments à train, avec les mêmes plis pour tous.', 'line_start' => 12, 'line_end' => 21],
                        ['title' => 'Construire le stacking à la main', 'explanation' => 'hors_pli range, dans l’ordre des lignes, la probabilité « maligne » prédite hors pli par chaque modèle. Une régression logistique (glm) apprend ensuite à combiner ces trois colonnes. proba_test contient les probabilités des modèles finaux sur le test.', 'line_start' => 23, 'line_end' => 27],
                        ['title' => 'Évaluer sur le test', 'explanation' => 'Le vote est la moyenne des trois probabilités, le stacking la prédiction du méta-modèle. La perte logarithmique est calculée à la main (pmax évite le logarithme de zéro) ; l’exactitude utilise le seuil 0,5.', 'line_start' => 29, 'line_end' => 34],
                        ['title' => 'Lire les poids', 'explanation' => 'Les coefficients de glm montrent la contribution de chaque modèle de base dans la combinaison.', 'line_start' => 35, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'savePredictions', 'role' => 'Conserve les prédictions faites sur les plis de validation.', 'effect_if_increased' => '"final" garde celles du réglage retenu ; "all" garde aussi celles des autres réglages, inutile ici.', 'starting_value' => '"final"'],
                        ['name' => 'classProbs', 'role' => 'Demande à caret de calculer les probabilités de chaque classe.', 'effect_if_increased' => 'Indispensable pour le vote soft et le stacking sur probabilités.', 'starting_value' => 'TRUE'],
                        ['name' => 'alpha / lambda (glmnet)', 'role' => 'Type et force de la pénalité de la régression logistique.', 'effect_if_increased' => 'Un lambda plus grand rétrécit davantage les coefficients ; alpha = 0 donne la pénalité ridge.', 'starting_value' => 'alpha = 0, lambda = 0.1'],
                        ['name' => 'k / mtry / ntree', 'role' => 'Réglages des voisins et de la forêt.', 'effect_if_increased' => 'Changent la complexité de chaque modèle de base.', 'starting_value' => 'k = 15, mtry = 5, ntree = 100'],
                        ['name' => 'p (createDataPartition)', 'role' => 'Part des lignes gardée pour l’entraînement.', 'effect_if_increased' => 'Plus de données pour apprendre, mais un test plus petit et plus incertain.', 'starting_value' => '0.75'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'perceptron-multicouche',
            'title' => 'Perceptron multicouche (réseau de neurones pour tableaux)',
            'level' => 'intermediaire',
            'summary' => 'Un petit réseau de neurones à une couche cachée pour classer des données tabulaires, avec mise à l’échelle obligatoire et arrêt précoce.',
            'principle' => 'Un perceptron multicouche (multilayer perceptron, MLP) transforme les variables d’entrée en passant par une ou plusieurs couches cachées. Chaque neurone caché calcule une somme pondérée des entrées, puis applique une fonction d’activation non linéaire (par exemple ReLU, qui remplace les valeurs négatives par 0). La couche de sortie combine ces neurones pour donner une probabilité de classe. Les poids sont appris par descente de gradient : on les ajuste petit à petit pour réduire l’erreur. Comme les poids de départ sont tirés au hasard et que le gradient dépend de l’échelle des variables, il faut centrer et réduire les variables. Pour limiter le surapprentissage, on pénalise les grands poids (alpha en Python, decay en R) et on peut arrêter l’apprentissage quand le score sur une petite validation interne cesse de progresser : c’est l’early stopping (arrêt précoce).',
            'when_to_use' => [
                'Les relations entre variables et cible sont non linéaires et vous disposez de quelques centaines à milliers de lignes.',
                'Vous voulez comparer une approche « réseau de neurones » aux modèles classiques sur un tableau de données.',
                'Toutes les variables sont numériques (ou encodées) et peuvent être mises à l’échelle.',
            ],
            'when_to_avoid' => [
                'Le jeu de données est petit et un modèle linéaire ou une forêt fait déjà aussi bien : le réseau n’apportera que de l’instabilité.',
                'Vous devez expliquer le rôle de chaque variable : les poids d’un réseau ne se lisent pas directement.',
                'Pour des images, du texte ou des sons : il faut alors des réseaux spécialisés (convolutifs, transformeurs) et des bibliothèques dédiées.',
            ],
            'result_reading' => 'En Python, le même réseau atteint 0.881 d’exactitude sans mise à l’échelle et 0.951 avec : les mesures d’aire, qui valent des centaines ou des milliers, dominent les autres et perturbent l’apprentissage quand elles ne sont pas réduites. Avec la mise à l’échelle, l’arrêt précoce stoppe l’apprentissage après 84 itérations, avec un meilleur score de 0.953 sur la validation interne. Le réseau apprend 513 poids (30 × 16 + 16 pour la couche cachée, 16 + 1 pour la sortie). La matrice de confusion montre 6 tumeurs bénignes classées malignes et 1 maligne classée bénigne. En R, nnet atteint 0.958 à 0.965 sur les 143 tumeurs du test selon la taille de la couche cachée et la pénalité. Sans pénalité (decay = 0), l’exactitude d’entraînement vaut 1.000 : le réseau apprend parfaitement l’entraînement. decay = 0.1 ramène l’entraînement à 0.995 sans perte sur le test. Avec 8 neurones (257 poids) au lieu de 2 (65 poids), le test ne progresse pas : un petit réseau suffit ici.',
            'report_sentence' => 'Un perceptron multicouche à une couche cachée de 16 neurones (activation ReLU, variables centrées-réduites, arrêt précoce) obtient une exactitude de [0,951] sur le jeu de test, contre [0,881] sans mise à l’échelle.',
            'common_errors' => [
                'Oublier la mise à l’échelle : le réseau apprend mal ou très lentement.',
                'Calculer la moyenne et l’écart-type de mise à l’échelle sur toutes les données au lieu de l’entraînement seul.',
                'Prendre une couche cachée énorme sur quelques centaines de lignes, sans pénalité ni arrêt précoce.',
                'Ignorer l’avertissement de non-convergence (ConvergenceWarning) au lieu d’augmenter max_iter ou de revoir l’échelle.',
                'Juger le réseau sur une seule graine : les poids de départ aléatoires peuvent faire varier le résultat.',
            ],
            'program_part' => 'Partie 9 : Machine learning supervisé',
            'visualization' => null,
            'taxonomies' => ['domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-nnet'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Exactitude test sans mise à l'échelle : 0.881
Exactitude test avec mise à l'échelle : 0.951
Itérations effectuées : 84
Meilleur score de validation interne : 0.953
Nombre de poids appris : 513
Matrice de confusion (lignes = vraies classes) :
[[84  6]
 [ 1 52]]
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.metrics import confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.neural_network import MLPClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = pd.read_csv("cancer_sein.csv")
X = donnees.drop(columns="diagnostic")
y = (donnees["diagnostic"] == "maligne").astype(int)
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)

def reseau():
    return MLPClassifier(
        hidden_layer_sizes=(16,), activation="relu", alpha=1e-3,
        early_stopping=True, validation_fraction=0.15, n_iter_no_change=20,
        max_iter=2000, random_state=42,
    )

sans_echelle = reseau().fit(X_train, y_train)
avec_echelle = make_pipeline(StandardScaler(), reseau()).fit(X_train, y_train)

print("Exactitude test sans mise à l'échelle :", round(sans_echelle.score(X_test, y_test), 3))
print("Exactitude test avec mise à l'échelle :", round(avec_echelle.score(X_test, y_test), 3))
mlp = avec_echelle[-1]
print("Itérations effectuées :", mlp.n_iter_)
print("Meilleur score de validation interne :", round(mlp.best_validation_score_, 3))
print("Nombre de poids appris :", sum(w.size for w in mlp.coefs_ + mlp.intercepts_))
print("Matrice de confusion (lignes = vraies classes) :")
print(confusion_matrix(y_test, avec_echelle.predict(X_test)))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'MLPClassifier est le perceptron multicouche de scikit-learn ; StandardScaler et make_pipeline assurent la mise à l’échelle.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Préparer les données', 'explanation' => 'Les 30 mesures forment X, y vaut 1 pour une tumeur maligne ; un quart des tumeurs est réservé au test.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Décrire le réseau', 'explanation' => 'La fonction reseau crée un réseau identique à chaque appel : une couche cachée de 16 neurones ReLU, une petite pénalité alpha, et un arrêt précoce qui garde 15 % de l’entraînement pour la validation et s’arrête après 20 itérations sans progrès.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Comparer sans et avec mise à l’échelle', 'explanation' => 'Le premier réseau reçoit les mesures brutes, le second des mesures centrées-réduites dans un pipeline (moyennes et écarts-types calculés sur l’entraînement).', 'line_start' => 22, 'line_end' => 26],
                        ['title' => 'Inspecter le réseau retenu', 'explanation' => 'avec_echelle[-1] récupère le réseau à la fin du pipeline. n_iter_ donne le nombre de passages sur les données, best_validation_score_ le meilleur score de validation interne ; on compte aussi les poids et l’on affiche la matrice de confusion du test.', 'line_start' => 27, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'hidden_layer_sizes', 'role' => 'Nombre de neurones de chaque couche cachée : (16,) signifie une couche de 16 neurones.', 'effect_if_increased' => 'Réseau plus expressif mais plus enclin au surapprentissage et plus lent.', 'starting_value' => '(16,) à (64,)'],
                        ['name' => 'activation', 'role' => 'Fonction non linéaire appliquée dans les neurones cachés.', 'effect_if_increased' => 'Pas d’ordre : "relu" est le choix standard, "tanh" est une alternative.', 'starting_value' => '"relu"'],
                        ['name' => 'alpha', 'role' => 'Pénalité L2 sur les poids.', 'effect_if_increased' => 'Poids plus petits, modèle plus lisse et moins de surapprentissage.', 'starting_value' => '1e-4 à 1e-2'],
                        ['name' => 'early_stopping / validation_fraction', 'role' => 'Arrêt quand le score sur une part de l’entraînement mise de côté cesse de progresser.', 'effect_if_increased' => 'Une validation plus grande rend l’arrêt plus fiable mais laisse moins de données pour apprendre.', 'starting_value' => 'True, 0.1 à 0.2'],
                        ['name' => 'n_iter_no_change', 'role' => 'Nombre d’itérations sans amélioration tolérées avant l’arrêt.', 'effect_if_increased' => 'Arrêt plus tardif, au risque de commencer à surapprendre.', 'starting_value' => '10 à 20'],
                        ['name' => 'max_iter / random_state', 'role' => 'Nombre maximal d’itérations et graine des poids de départ.', 'effect_if_increased' => 'max_iter plus grand évite un arrêt prématuré ; une autre graine change les poids initiaux et parfois le résultat.', 'starting_value' => 'max_iter=2000, random_state=42'],
                    ],
                ],
                [
                    'slug' => 'r-nnet',
                    'language' => 'r',
                    'libraries' => ['nnet'],
                    'target_versions' => ['R 4.5.2', 'nnet 7.3-20'],
                    'tested_versions' => ['R 4.5.2', 'nnet 7.3-20'],
                    'sample_output' => <<<'OUTPUT'
 taille decay poids exactitude_train exactitude_test
      2   0.0    65            1.000           0.965
      2   0.1    65            0.995           0.958
      8   0.0   257            1.000           0.958
      8   0.1   257            0.995           0.958
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(nnet))

donnees <- read.csv("cancer_sein.csv")
donnees$diagnostic <- factor(donnees$diagnostic, levels = c("benigne", "maligne"))
set.seed(42)
indices_train <- unlist(lapply(split(seq_len(nrow(donnees)), donnees$diagnostic), function(i) {
  sample(i, size = floor(0.75 * length(i)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

# Mise à l'échelle avec les moyennes et écarts-types de l'entraînement seulement.
mesures <- setdiff(names(donnees), "diagnostic")
centres <- colMeans(entrainement[mesures])
echelles <- apply(entrainement[mesures], 2, sd)
entrainement[mesures] <- scale(entrainement[mesures], centres, echelles)
test[mesures] <- scale(test[mesures], centres, echelles)

resultats <- data.frame()
for (taille in c(2, 8)) {
  for (decay in c(0, 0.1)) {
    set.seed(42)  # Poids de départ aléatoires.
    reseau <- nnet(diagnostic ~ ., data = entrainement, size = taille, decay = decay,
                   maxit = 500, trace = FALSE)
    predit <- predict(reseau, test, type = "class")
    resultats <- rbind(resultats, data.frame(
      taille = taille, decay = decay, poids = length(reseau$wts),
      exactitude_train = round(mean(predict(reseau, entrainement, type = "class") == entrainement$diagnostic), 3),
      exactitude_test = round(mean(predit == test$diagnostic), 3)
    ))
  }
}
print(resultats, row.names = FALSE)
R,
                    'explanations' => [
                        ['title' => 'Charger nnet et séparer', 'explanation' => 'nnet ajuste des réseaux à une seule couche cachée. Dans chaque classe, 75 % des tumeurs vont à l’entraînement, le reste au test.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Mettre à l’échelle sans fuite', 'explanation' => 'Les moyennes et écarts-types sont calculés sur l’entraînement seulement, puis appliqués aux deux tableaux avec scale. Le test est ainsi transformé exactement comme le serait une nouvelle observation.', 'line_start' => 12, 'line_end' => 17],
                        ['title' => 'Essayer quatre réseaux', 'explanation' => 'Deux tailles de couche cachée (2 et 8 neurones) sont croisées avec deux pénalités (0 et 0,1). set.seed fixe les poids de départ ; trace = FALSE masque le suivi de l’optimisation.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Mesurer et ranger les résultats', 'explanation' => 'Pour chaque réseau, on note le nombre de poids, l’exactitude d’entraînement et celle du test. Un grand écart entre les deux signale du surapprentissage.', 'line_start' => 25, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'size', 'role' => 'Nombre de neurones de la couche cachée.', 'effect_if_increased' => 'Plus de poids et de souplesse, plus de risque de surapprentissage.', 'starting_value' => '2 à 10'],
                        ['name' => 'decay', 'role' => 'Pénalité sur la taille des poids (weight decay).', 'effect_if_increased' => 'Réseau plus lisse et plus stable ; une valeur trop forte le rend trop simple.', 'starting_value' => '0.01 à 0.1'],
                        ['name' => 'maxit', 'role' => 'Nombre maximal d’itérations de l’optimisation.', 'effect_if_increased' => 'Laisse le temps de converger ; sans pénalité, cela favorise aussi le surapprentissage.', 'starting_value' => '200 à 500'],
                        ['name' => 'trace', 'role' => 'Affiche ou non la valeur de la perte pendant l’apprentissage.', 'effect_if_increased' => 'TRUE est utile pour vérifier la convergence ; FALSE garde une sortie propre.', 'starting_value' => 'FALSE'],
                        ['name' => 'type = "class"', 'role' => 'Demande la classe prédite plutôt que la probabilité.', 'effect_if_increased' => 'Pas d’ordre ; "raw" renvoie la probabilité de la seconde classe (maligne).', 'starting_value' => '"class"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'regression-logistique-multinomiale',
            'title' => 'Régression logistique multinomiale et ordinale',
            'level' => 'avance',
            'summary' => 'Étendre la régression logistique à plus de deux classes : sans ordre (multinomiale, par rapport à une classe de référence) ou ordonnées (logit cumulatif).',
            'principle' => 'Quand la cible a plus de deux classes sans ordre naturel (trois espèces d’iris), la régression logistique multinomiale choisit une classe de référence et modélise, pour chaque autre classe, le logarithme du rapport de cotes « cette classe plutôt que la référence ». Il y a donc un jeu de coefficients par classe non de référence : un coefficient positif signifie que la variable rend cette classe plus probable que la référence. Quand les classes sont ordonnées (petite, moyenne, grande), on préfère le modèle ordinal à logit cumulatif (proportional odds, cotes proportionnelles). Il estime un seul coefficient par variable et des seuils qui découpent une échelle latente en classes. Un coefficient positif pousse vers les classes supérieures, quelle que soit la frontière considérée. Ce modèle suppose que l’effet d’une variable est le même pour chaque seuil : c’est l’hypothèse des cotes proportionnelles, à vérifier.',
            'when_to_use' => [
                'La cible a trois classes ou plus sans ordre (espèce, type de client, mode de transport) : modèle multinomial.',
                'La cible est une échelle ordonnée (satisfaction, gravité, niveau) : modèle ordinal, plus économe en paramètres.',
                'Vous voulez des coefficients interprétables en rapports de cotes, et pas seulement des prédictions.',
            ],
            'when_to_avoid' => [
                'Une classe est parfaitement séparée des autres (séparation complète) : sans pénalité, les coefficients partent à l’infini.',
                'Pour le modèle ordinal, l’hypothèse des cotes proportionnelles est clairement violée : passez au multinomial ou à un modèle à cotes partielles.',
                'Très peu d’observations par classe et beaucoup de variables : les coefficients deviennent instables.',
            ],
            'result_reading' => 'Modèle multinomial, référence setosa. En Python, chaque centimètre de longueur de sépale multiplie la cote « versicolor plutôt que setosa » par exp(3.321), soit environ 28, et chaque centimètre de largeur la divise par exp(3.895), soit environ 49 : les versicolor ont des sépales plus longs et plus étroits. Pour virginica, l’effet de la longueur est encore plus fort (4.805). L’exactitude d’entraînement vaut 0.82. En R, multinom donne les mêmes signes mais des valeurs plus petites (1.648 et -3.230 pour versicolor ; exactitude 0.793), car les deux pénalités ne sont pas définies de la même façon : sans pénalité, la quasi-séparation de setosa rendrait les coefficients énormes. Modèle ordinal (52 courtes, 56 moyennes, 42 longues) : Python et R donnent exactement les mêmes estimations. Le coefficient de la longueur du pétale vaut 2.512 (rapport de cotes 12,33 par centimètre) et celui de la largeur du sépale 2.737 (15,44) : tous deux poussent vers les classes de sépale plus long. Les seuils 15.57 et 20.805 découpent l’échelle latente. Pour une fleur de pétale 4,5 cm et de sépale large de 3 cm, les probabilités sont 0.019 (courte), 0.765 (moyenne) et 0.216 (longue).',
            'report_sentence' => 'Dans le modèle ordinal à logit cumulatif, chaque centimètre de longueur de pétale multiplie la cote d’appartenir à une classe de sépale plus longue par [12,3] (coefficient [2,512], p < 0,001), à largeur de sépale égale.',
            'common_errors' => [
                'Interpréter les coefficients multinomiaux sans préciser la classe de référence : ils n’ont de sens que par rapport à elle.',
                'Comparer directement les coefficients de scikit-learn (un jeu par classe, centrés) à ceux de R (par rapport à la référence) sans les soustraire.',
                'Traiter une cible ordonnée comme une cible sans ordre, ce qui multiplie les paramètres et perd de l’information.',
                'Utiliser le modèle ordinal sans vérifier l’hypothèse des cotes proportionnelles.',
                'Ignorer la séparation complète d’une classe : les coefficients et les écarts-types deviennent absurdes.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'logistic-regression',
            'taxonomies' => ['domaine-regression', 'objectif-classification', 'etape-entrainer', 'etape-interpreter', 'outil-scikit-learn', 'outil-statsmodels', 'outil-pandas', 'outil-nnet', 'outil-mass'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'statsmodels', 'pandas', 'numpy'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'statsmodels 0.15.0', 'pandas 3.0.3', 'NumPy 2.4.6'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'statsmodels 0.15.0', 'pandas 3.0.3', 'NumPy 2.4.6'],
                    'sample_output' => <<<'OUTPUT'
Coefficients relatifs à setosa (log des rapports de cotes) :
            longueur_sepale  largeur_sepale  constante
versicolor            3.321          -3.895     -6.064
virginica             4.805          -3.077    -17.670
Exactitude (entraînement) : 0.82

Effectifs : {'courte': 52, 'moyenne': 56, 'longue': 42}
Coefficients : {'longueur_petale': 2.512, 'largeur_sepale': 2.737}
Seuils courte|moyenne et moyenne|longue : [15.57  20.805]
Probabilités (courte, moyenne, longue) : [0.019 0.765 0.216]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import LogisticRegression
from statsmodels.miscmodels.ordinal_model import OrderedModel

iris = pd.read_csv("iris.csv")

# 1. Multinomiale : trois espèces, sans ordre entre elles.
X = iris[["longueur_sepale", "largeur_sepale"]]
multi = LogisticRegression(C=1.0, max_iter=1000).fit(X, iris["espece"])
coefs = pd.DataFrame(multi.coef_, index=multi.classes_, columns=X.columns)
coefs["constante"] = multi.intercept_
relatifs = coefs - coefs.loc["setosa"]  # Écart à la classe de référence setosa.
print("Coefficients relatifs à setosa (log des rapports de cotes) :")
print(relatifs.drop(index="setosa").round(3))
print("Exactitude (entraînement) :", round(multi.score(X, iris["espece"]), 3))

# 2. Ordinale : longueur du sépale découpée en trois classes ordonnées.
taille = pd.cut(iris["longueur_sepale"], bins=[0, 5.4, 6.3, 10],
                labels=["courte", "moyenne", "longue"])
Z = iris[["longueur_petale", "largeur_sepale"]]
ordinal = OrderedModel(taille, Z, distr="logit").fit(method="bfgs", disp=False)
print("\nEffectifs :", taille.value_counts().sort_index().to_dict())
print("Coefficients :", ordinal.params[Z.columns].round(3).to_dict())
seuils = ordinal.model.transform_threshold_params(ordinal.params)[1:-1]
print("Seuils courte|moyenne et moyenne|longue :", np.round(seuils, 3))
fleur = pd.DataFrame({"longueur_petale": [4.5], "largeur_sepale": [3.0]})
print("Probabilités (courte, moyenne, longue) :", np.asarray(ordinal.predict(fleur)).round(3)[0])
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'LogisticRegression de scikit-learn gère directement plusieurs classes (multinomiale) ; OrderedModel de statsmodels ajuste le modèle ordinal.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajuster le modèle multinomial', 'explanation' => 'Deux mesures de sépale prédisent l’espèce. scikit-learn applique une pénalité L2 (C=1.0) qui évite des coefficients infinis : setosa est presque parfaitement séparée des autres espèces.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Exprimer les coefficients par rapport à setosa', 'explanation' => 'scikit-learn donne un jeu de coefficients par classe, centré. En soustrayant la ligne setosa, on obtient la lecture classique : log du rapport de cotes « cette espèce plutôt que setosa ».', 'line_start' => 11, 'line_end' => 16],
                        ['title' => 'Construire une cible ordonnée', 'explanation' => 'pd.cut découpe la longueur du sépale en trois classes ordonnées (courte, moyenne, longue). Elles sont prédites par la longueur du pétale et la largeur du sépale.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Ajuster le logit cumulatif', 'explanation' => 'OrderedModel avec distr="logit" estime un coefficient par variable et deux seuils. statsmodels stocke les seuils sous une forme transformée ; transform_threshold_params les remet sur l’échelle habituelle (on retire les bornes infinies avec [1:-1]).', 'line_start' => 22, 'line_end' => 26],
                        ['title' => 'Prédire pour une fleur', 'explanation' => 'predict renvoie la probabilité de chacune des trois classes pour une fleur de pétale 4,5 cm et de sépale large de 3 cm ; leur somme vaut 1.', 'line_start' => 27, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'C (LogisticRegression)', 'role' => 'Inverse de la force de la pénalité L2.', 'effect_if_increased' => 'Moins de pénalité : coefficients plus grands, qui explosent en cas de séparation.', 'starting_value' => '1.0'],
                        ['name' => 'classe de référence', 'role' => 'Classe par rapport à laquelle on lit les coefficients (ici setosa).', 'effect_if_increased' => 'Pas d’ordre : changer de référence change les chiffres, pas les prédictions.', 'starting_value' => 'La classe la plus fréquente ou la plus naturelle'],
                        ['name' => 'bins (pd.cut)', 'role' => 'Bornes des classes ordonnées construites.', 'effect_if_increased' => 'Pas d’ordre ; des classes d’effectifs comparables donnent des estimations plus stables.', 'starting_value' => '[0, 5.4, 6.3, 10]'],
                        ['name' => 'distr', 'role' => 'Loi du modèle ordinal : "logit" (cotes proportionnelles) ou "probit".', 'effect_if_increased' => 'Pas d’ordre ; "logit" permet la lecture en rapports de cotes.', 'starting_value' => '"logit"'],
                        ['name' => 'method="bfgs"', 'role' => 'Algorithme d’optimisation de la vraisemblance.', 'effect_if_increased' => 'Pas d’ordre ; "bfgs" converge bien ici, disp=False masque le suivi.', 'starting_value' => '"bfgs"'],
                    ],
                ],
                [
                    'slug' => 'r-mass',
                    'language' => 'r',
                    'libraries' => ['nnet', 'MASS'],
                    'target_versions' => ['R 4.5.2', 'nnet 7.3-20', 'MASS 7.3-65'],
                    'tested_versions' => ['R 4.5.2', 'nnet 7.3-20', 'MASS 7.3-65'],
                    'sample_output' => <<<'OUTPUT'
Coefficients relatifs à setosa (log des rapports de cotes) :
           (Intercept) longueur_sepale largeur_sepale
versicolor       0.867           1.648         -3.230
virginica       -2.079           2.147         -3.251
Exactitude (entraînement) : 0.793

Effectifs :

 courte moyenne  longue
     52      56      42
                 Value Std. Error t value p_valeur
longueur_petale  2.512      0.324   7.763        0
largeur_sepale   2.737      0.654   4.185        0
courte|moyenne  15.569      2.745   5.673        0
moyenne|longue  20.805      3.248   6.406        0
Rapports de cotes : 12.33 15.44
Probabilités (courte, moyenne, longue) : 0.019 0.765 0.216
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages({library(nnet); library(MASS)})

iris_csv <- read.csv("iris.csv")
iris_csv$espece <- factor(iris_csv$espece)  # Niveau de référence : setosa (le premier).

# 1. Multinomiale : trois espèces, sans ordre entre elles.
multi <- multinom(espece ~ longueur_sepale + largeur_sepale, data = iris_csv,
                  decay = 0.5, trace = FALSE)
cat("Coefficients relatifs à setosa (log des rapports de cotes) :\n")
print(round(coef(multi), 3))
cat("Exactitude (entraînement) :", round(mean(predict(multi) == iris_csv$espece), 3), "\n")

# 2. Ordinale : longueur du sépale découpée en trois classes ordonnées.
iris_csv$taille <- cut(iris_csv$longueur_sepale, breaks = c(0, 5.4, 6.3, 10),
                       labels = c("courte", "moyenne", "longue"), ordered_result = TRUE)
cat("\nEffectifs :\n")
print(table(iris_csv$taille))
ordinal <- polr(taille ~ longueur_petale + largeur_sepale, data = iris_csv, Hess = TRUE)
resume <- coef(summary(ordinal))
print(round(cbind(resume, p_valeur = 2 * pnorm(-abs(resume[, "t value"]))), 3))
cat("Rapports de cotes :", round(exp(coef(ordinal)), 2), "\n")
fleur <- data.frame(longueur_petale = 4.5, largeur_sepale = 3.0)
cat("Probabilités (courte, moyenne, longue) :", round(predict(ordinal, fleur, type = "probs"), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Charger les packages et les données', 'explanation' => 'nnet fournit multinom (logistique multinomiale), MASS fournit polr (logistique ordinale). En facteur, l’espèce a setosa comme premier niveau : c’est la référence.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Ajuster le modèle multinomial', 'explanation' => 'multinom estime directement des coefficients relatifs à setosa, une ligne par autre espèce. decay = 0.5 ajoute une pénalité sur les coefficients, nécessaire car setosa est presque séparée ; trace = FALSE masque le suivi.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Construire une cible ordonnée', 'explanation' => 'cut découpe la longueur du sépale en trois classes ; ordered_result = TRUE en fait un facteur ordonné, ce qu’exige polr. table vérifie les effectifs.', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Ajuster le logit cumulatif', 'explanation' => 'polr estime un coefficient par variable et les seuils entre classes ; Hess = TRUE garde la matrice nécessaire aux erreurs-types. polr ne donne pas de p-valeur : on la calcule à partir de la statistique t avec la loi normale.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Rapports de cotes et prédiction', 'explanation' => 'exp des coefficients donne les rapports de cotes. predict avec type = "probs" renvoie la probabilité de chaque classe pour une nouvelle fleur.', 'line_start' => 21, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'decay (multinom)', 'role' => 'Pénalité sur la taille des coefficients.', 'effect_if_increased' => 'Coefficients plus petits et plus stables ; trop forte, elle écrase les effets.', 'starting_value' => '0.1 à 1 en cas de séparation, 0 sinon'],
                        ['name' => 'trace', 'role' => 'Affiche ou non les itérations de l’optimisation.', 'effect_if_increased' => 'TRUE aide à vérifier la convergence ; FALSE garde une sortie propre.', 'starting_value' => 'FALSE'],
                        ['name' => 'ordered_result', 'role' => 'Crée un facteur ordonné à partir des classes découpées.', 'effect_if_increased' => 'Indispensable pour que polr connaisse l’ordre des classes.', 'starting_value' => 'TRUE'],
                        ['name' => 'Hess', 'role' => 'Conserve la matrice hessienne pour calculer les erreurs-types.', 'effect_if_increased' => 'TRUE évite un second ajustement lors de summary.', 'starting_value' => 'TRUE'],
                        ['name' => 'type = "probs"', 'role' => 'Demande les probabilités de chaque classe plutôt que la classe prédite.', 'effect_if_increased' => 'Pas d’ordre ; "class" renvoie la classe la plus probable.', 'starting_value' => '"probs"'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['principes-ml-supervise', 'separation-entrainement-test', 'suivante'],
        ['principes-ml-supervise', 'diagnostic-surapprentissage', 'suivante'],
        ['principes-ml-supervise', 'comparer-modeles', 'suivante'],
        ['comparer-modeles', 'validation-croisee', 'precedente'],
        ['comparer-modeles', 'recherche-hyperparametres', 'suivante'],
        ['extra-trees', 'random-forest', 'alternative'],
        ['extra-trees', 'bagging', 'precedente'],
        ['adaboost', 'arbre-decision', 'precedente'],
        ['adaboost', 'gradient-boosting', 'suivante'],
        ['vote-stacking', 'random-forest', 'precedente'],
        ['vote-stacking', 'gradient-boosting', 'precedente'],
        ['vote-stacking', 'comparer-modeles', 'precedente'],
        ['perceptron-multicouche', 'mise-a-echelle', 'precedente'],
        ['perceptron-multicouche', 'svm', 'alternative'],
        ['regression-logistique-multinomiale', 'regression-logistique', 'precedente'],
        ['regression-logistique-multinomiale', 'analyse-discriminante-lda', 'alternative'],
    ],
];
