<?php

// Lot 60 : Partie 11 : évaluation, validation, optimisation et interprétabilité.

$partie = 'Partie 11 : Évaluation, validation, optimisation et interprétabilité';

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'matrice-confusion-metriques',
            'title' => 'Matrice de confusion et métriques de classification',
            'level' => 'debutant',
            'summary' => 'Compter les bonnes et mauvaises prédictions d’un classifieur, puis en tirer exactitude, précision, rappel, F1 et spécificité.',
            'principle' => 'La matrice de confusion croise les classes réelles (en lignes) et les classes prédites (en colonnes). Pour un problème binaire, elle contient quatre cases : vrais négatifs, faux positifs, faux négatifs et vrais positifs. L’exactitude (accuracy) est la part de prédictions correctes. La précision (precision) indique, parmi les observations prédites positives, la part qui l’est vraiment ; le rappel (recall, ou sensibilité) indique, parmi les vrais positifs, la part retrouvée. Le F1-score est la moyenne harmonique de la précision et du rappel, et la spécificité est le rappel de la classe négative. Le choix de la métrique dépend du coût des erreurs : rater un malade (faux négatif) coûte souvent plus cher qu’une fausse alerte (faux positif).',
            'when_to_use' => [
                'Vous évaluez un classifieur sur un jeu de test et voulez voir quelles erreurs il commet, pas seulement combien.',
                'Les deux types d’erreur n’ont pas le même coût : vous devez choisir entre privilégier le rappel ou la précision.',
                'Vous devez rapporter des résultats compréhensibles par un public métier (nombre de cas détectés, nombre de fausses alertes).',
            ],
            'when_to_avoid' => [
                'Vous voulez comparer des modèles indépendamment du seuil de décision : utilisez plutôt la courbe ROC et l’AUC.',
                'Les classes sont très déséquilibrées et vous ne regardez que l’exactitude : elle peut être élevée avec un modèle qui ne détecte rien.',
                'Le jeu de test est minuscule : quelques observations déplacées changent fortement les métriques ; préférez une validation croisée.',
            ],
            'result_reading' => 'En Python, sur 143 tumeurs de test, la matrice indique 89 vrais négatifs, 1 faux positif, 4 faux négatifs et 49 vrais positifs. L’exactitude vaut 0,965 ; la précision de 0,98 signifie qu’une tumeur annoncée maligne l’est presque toujours, et le rappel de 0,925 que 4 tumeurs malignes sur 53 ont été manquées. La spécificité (0,989) confirme que les tumeurs bénignes sont très bien reconnues. En R, le modèle plus simple (deux mesures de sépales) donne 19 vrais négatifs, 6 faux positifs, 5 faux négatifs et 8 vrais positifs : l’exactitude de 0,711 masque une précision de 0,571 et un rappel de 0,615, donc des erreurs fréquentes sur la classe virginica.',
            'report_sentence' => 'Sur le jeu de test (n = [143]), le modèle obtient une exactitude de [0,965], une précision de [0,98], un rappel de [0,925] et un F1-score de [0,951] pour la classe positive « maligne » ; [4] cas positifs ont été manqués.',
            'common_errors' => [
                'Inverser les lignes et les colonnes : dans scikit-learn comme dans table(réel, prédit), les lignes sont les classes réelles.',
                'Ne pas préciser quelle classe est « positive » (pos_label), ce qui échange précision et rappel entre les classes.',
                'Se contenter de l’exactitude sur des classes déséquilibrées.',
                'Calculer les métriques sur les données d’entraînement au lieu du jeu de test.',
                'Oublier que toutes ces métriques dépendent du seuil (0,5 par défaut) utilisé pour transformer les probabilités en classes.',
            ],
            'program_part' => $partie,
            'visualization' => 'confusion-matrix',
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Matrice (lignes = réel 0/1, colonnes = prédit 0/1) :
[[89  1]
 [ 4 49]]
Exactitude  : 0.965
Précision   : 0.98
Rappel      : 0.925
F1          : 0.951
Spécificité : 0.989
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_breast_cancer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, confusion_matrix, f1_score, precision_score, recall_score
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = load_breast_cancer()
X = donnees.data
y = (donnees.target == 0).astype(int)  # 1 = tumeur maligne, la classe à détecter.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)
modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
modele.fit(X_train, y_train)
predictions = modele.predict(X_test)

matrice = confusion_matrix(y_test, predictions, labels=[0, 1])
vn, fp, fn, vp = matrice.ravel()  # Vrais négatifs, faux positifs, faux négatifs, vrais positifs.
print("Matrice (lignes = réel 0/1, colonnes = prédit 0/1) :")
print(matrice)
print("Exactitude  :", round(accuracy_score(y_test, predictions), 3))
print("Précision   :", round(precision_score(y_test, predictions, pos_label=1), 3))
print("Rappel      :", round(recall_score(y_test, predictions, pos_label=1), 3))
print("F1          :", round(f1_score(y_test, predictions, pos_label=1), 3))
print("Spécificité :", round(vn / (vn + fp), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'Les imports donnent accès au jeu breast_cancer, à la régression logistique, au découpage et aux fonctions de métriques de sklearn.metrics.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Définir la classe positive', 'explanation' => 'Dans ce jeu, 0 code une tumeur maligne. On recode pour que 1 désigne la classe à détecter (maligne) : c’est elle que mesurent précision et rappel.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Entraîner et prédire', 'explanation' => 'Un quart des tumeurs est réservé au test, avec stratification. Le pipeline standardise puis ajuste une régression logistique ; predict applique le seuil 0,5.', 'line_start' => 11, 'line_end' => 16],
                        ['title' => 'Construire la matrice', 'explanation' => 'confusion_matrix croise classes réelles (lignes) et prédites (colonnes). labels fixe l’ordre 0 puis 1 ; ravel déplie les quatre cases dans l’ordre VN, FP, FN, VP.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Calculer les métriques', 'explanation' => 'Chaque fonction compare y_test et les prédictions. La spécificité n’a pas de fonction dédiée : on la calcule à partir des vrais négatifs et des faux positifs.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'labels', 'role' => 'Ordre des classes dans les lignes et colonnes de la matrice.', 'effect_if_increased' => 'Ajouter une classe absente crée une ligne et une colonne de zéros ; l’ordre change la position des cases.', 'starting_value' => '[0, 1]'],
                        ['name' => 'pos_label', 'role' => 'Classe considérée comme positive pour la précision, le rappel et le F1.', 'effect_if_increased' => 'Choisir 0 mesurerait la détection des tumeurs bénignes, avec des valeurs différentes.', 'starting_value' => '1 (la classe à détecter)'],
                        ['name' => 'stratify', 'role' => 'Conserve la proportion de chaque classe dans l’entraînement et le test.', 'effect_if_increased' => 'Sans stratification, le test peut contenir trop peu de positifs pour des métriques stables.', 'starting_value' => 'y'],
                        ['name' => 'test_size', 'role' => 'Part des observations réservée au test.', 'effect_if_increased' => 'Des métriques plus stables, mais moins de données pour apprendre.', 'starting_value' => '0.25'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de l’optimiseur logistique.', 'effect_if_increased' => 'Évite un avertissement de non-convergence ; ne change pas le modèle une fois convergé.', 'starting_value' => '1000'],
                    ],
                ],
                [
                    'slug' => 'r-table',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
    Prédit
Réel  0  1
   0 19  6
   1  5  8
Exactitude  : 0.711
Précision   : 0.571
Rappel      : 0.615
F1          : 0.593
Spécificité : 0.76
OUTPUT,
                    'code' => <<<'R'
donnees <- iris
donnees$virginica <- as.integer(donnees$Species == "virginica") # 1 = classe à détecter.

set.seed(42) # Rendre le découpage reproductible.
indices_train <- unlist(lapply(split(seq_len(nrow(donnees)), donnees$virginica), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

modele <- glm(virginica ~ Sepal.Length + Sepal.Width, data = entrainement, family = binomial())
probabilites <- predict(modele, newdata = test, type = "response")
predit <- factor(as.integer(probabilites >= 0.5), levels = c(0, 1))
reel <- factor(test$virginica, levels = c(0, 1))

matrice <- table(Réel = reel, Prédit = predit)
print(matrice)
vn <- matrice["0", "0"]; fp <- matrice["0", "1"]
fn <- matrice["1", "0"]; vp <- matrice["1", "1"]
precision <- vp / (vp + fp)
rappel <- vp / (vp + fn)
cat("Exactitude  :", round((vp + vn) / sum(matrice), 3), "\n")
cat("Précision   :", round(precision, 3), "\n")
cat("Rappel      :", round(rappel, 3), "\n")
cat("F1          :", round(2 * precision * rappel / (precision + rappel), 3), "\n")
cat("Spécificité :", round(vn / (vn + fp), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Créer une cible binaire', 'explanation' => 'La classe positive vaut 1 pour virginica et 0 pour les deux autres espèces d’iris.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Découper de façon stratifiée', 'explanation' => 'Les trois quarts de chaque classe sont tirés pour l’entraînement ; le reste forme le jeu de test.', 'line_start' => 4, 'line_end' => 9],
                        ['title' => 'Prédire des classes', 'explanation' => 'glm ajuste une régression logistique ; les probabilités sont transformées en classes au seuil 0,5. factor avec levels garantit que la matrice contient bien les deux classes, même si l’une n’est jamais prédite.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Construire la matrice', 'explanation' => 'table croise classes réelles (lignes) et prédites (colonnes). On extrait ensuite les quatre cases par leur nom.', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'Calculer les métriques à la main', 'explanation' => 'Chaque métrique est un rapport simple entre cases de la matrice : cela montre exactement ce qu’elle mesure. caret::confusionMatrix(predit, reel, positive = "1") fournit les mêmes valeurs en une ligne.', 'line_start' => 20, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'levels', 'role' => 'Liste et ordre des modalités des facteurs réel et prédit.', 'effect_if_increased' => 'Sans levels, une classe jamais prédite disparaît de la matrice et les calculs échouent.', 'starting_value' => 'c(0, 1)'],
                        ['name' => 'type', 'role' => 'Demande à predict des probabilités plutôt que des log-cotes.', 'effect_if_increased' => '"link" renverrait des valeurs non bornées, incompatibles avec un seuil de 0,5.', 'starting_value' => '"response"'],
                        ['name' => 'seuil 0.5', 'role' => 'Probabilité à partir de laquelle on prédit la classe positive.', 'effect_if_increased' => 'Un seuil plus haut augmente la précision et diminue le rappel ; un seuil plus bas fait l’inverse.', 'starting_value' => '0.5, à ajuster selon le coût des erreurs'],
                        ['name' => 'family', 'role' => 'Famille du modèle linéaire généralisé.', 'effect_if_increased' => 'binomial() définit une régression logistique ; une autre famille changerait de modèle.', 'starting_value' => 'binomial()'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'courbe-roc-auc',
            'title' => 'Courbe ROC, AUC et choix du seuil',
            'level' => 'intermediaire',
            'summary' => 'Évaluer un classifieur sur tous les seuils possibles avec la courbe ROC et l’AUC, puis choisir un seuil adapté.',
            'principle' => 'Un classifieur probabiliste produit un score ; un seuil transforme ce score en classe. La courbe ROC (Receiver Operating Characteristic) trace, pour chaque seuil, le rappel (taux de vrais positifs) en fonction du taux de faux positifs (1 − spécificité). L’AUC (Area Under the Curve, aire sous la courbe) résume la courbe : c’est la probabilité qu’un positif tiré au hasard reçoive un score plus élevé qu’un négatif tiré au hasard ; 0,5 correspond au hasard et 1 à une séparation parfaite. Le seuil final se choisit ensuite selon le coût des erreurs, par exemple avec l’indice de Youden (rappel + spécificité − 1). Quand la classe positive est rare, la courbe précision-rappel et son aire (précision moyenne) sont plus informatives que la courbe ROC.',
            'when_to_use' => [
                'Vous comparez plusieurs classifieurs binaires sans vouloir dépendre d’un seuil particulier.',
                'Vous devez choisir un seuil de décision en fonction d’un rappel minimal ou d’un taux de fausses alertes acceptable.',
                'Votre modèle renvoie des probabilités ou des scores ordonnables (régression logistique, forêt, boosting).',
            ],
            'when_to_avoid' => [
                'La classe positive est très rare : l’AUC ROC peut paraître bonne alors que la précision est faible ; regardez la courbe précision-rappel.',
                'Le modèle ne produit que des classes, sans score : la courbe se réduit à un seul point.',
                'Vous avez besoin de probabilités bien calibrées : l’AUC ne mesure que l’ordre des scores, pas leur justesse.',
            ],
            'result_reading' => 'En Python, avec trois variables volontairement peu informatives, l’AUC vaut 0,837 : le modèle classe correctement une paire maligne-bénigne dans environ 84 % des cas. La précision moyenne (0,753) est à comparer à la proportion de tumeurs malignes (environ 0,37), qui serait celle d’un modèle au hasard. L’indice de Youden propose un seuil de 0,291, avec un rappel de 0,868 pour 31,1 % de faux positifs. Le tableau des seuils montre l’arbitrage : à 0,5, le rappel tombe à 0,604 pour 16,7 % de faux positifs ; à 0,7, il ne reste que 0,415 de rappel. En R, l’AUC vaut 0,748 avec un intervalle de confiance à 95 % de 0,585 à 0,91, large car le test ne compte que 38 fleurs ; le seuil de Youden (0,161) donne une sensibilité de 0,923 et une spécificité de 0,6.',
            'report_sentence' => 'Le modèle atteint une AUC ROC de [0,748] (IC à 95 % DeLong : [0,585] à [0,91]) sur le jeu de test ; au seuil retenu de [0,161], la sensibilité est de [0,923] et la spécificité de [0,6].',
            'common_errors' => [
                'Calculer la courbe ROC à partir des classes prédites (0/1) au lieu des probabilités.',
                'Choisir le seuil sur le jeu de test puis rapporter les performances sur ce même test : le seuil doit être choisi en validation.',
                'Se fier à l’AUC ROC seule quand la classe positive est rare.',
                'Oublier de préciser la classe positive (pos_label, levels, direction), ce qui peut donner une AUC de 1 − AUC.',
                'Présenter l’AUC sans intervalle de confiance alors que le jeu de test est petit.',
            ],
            'program_part' => $partie,
            'visualization' => 'roc-curve',
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-proc'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
AUC ROC : 0.837
Précision moyenne (aire précision-rappel) : 0.753
Seuil de Youden : 0.291
  rappel : 0.868 | taux de faux positifs : 0.311
Seuil 0.3 : rappel = 0.849, taux de faux positifs = 0.311
Seuil 0.5 : rappel = 0.604, taux de faux positifs = 0.167
Seuil 0.7 : rappel = 0.415, taux de faux positifs = 0.044
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from sklearn.datasets import load_breast_cancer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import average_precision_score, roc_auc_score, roc_curve
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = load_breast_cancer(as_frame=True)
X = donnees.data[["mean texture", "mean smoothness", "mean symmetry"]]  # Trois variables peu informatives.
y = (donnees.target == 0).astype(int)  # 1 = tumeur maligne.
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42
)
modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))
modele.fit(X_train, y_train)
scores = modele.predict_proba(X_test)[:, 1]  # Probabilité estimée de la classe 1.

fpr, tpr, seuils = roc_curve(y_test, scores, pos_label=1)
print("AUC ROC :", round(roc_auc_score(y_test, scores), 3))
print("Précision moyenne (aire précision-rappel) :", round(average_precision_score(y_test, scores), 3))
meilleur = np.argmax(tpr - fpr)  # Indice de Youden : rappel - taux de faux positifs.
print("Seuil de Youden :", round(seuils[meilleur], 3))
print("  rappel :", round(tpr[meilleur], 3), "| taux de faux positifs :", round(fpr[meilleur], 3))
for seuil in [0.3, 0.5, 0.7]:
    predit = scores >= seuil
    rappel = predit[y_test == 1].mean()
    faux_positifs = predit[y_test == 0].mean()
    print(f"Seuil {seuil} : rappel = {rappel:.3f}, taux de faux positifs = {faux_positifs:.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'roc_curve calcule les points de la courbe, roc_auc_score son aire et average_precision_score l’aire de la courbe précision-rappel.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Préparer un problème moins facile', 'explanation' => 'Seules trois variables peu discriminantes sont gardées, pour que la courbe ne soit pas presque parfaite. La classe 1 désigne les tumeurs malignes.', 'line_start' => 9, 'line_end' => 14],
                        ['title' => 'Obtenir des scores', 'explanation' => 'predict_proba renvoie une probabilité par classe ; la colonne 1 contient la probabilité de la classe positive. Ce sont ces scores, et non les classes, qu’on fournit à la courbe ROC.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Calculer ROC, AUC et précision moyenne', 'explanation' => 'roc_curve renvoie pour chaque seuil le taux de faux positifs (fpr) et le rappel (tpr). L’AUC et la précision moyenne résument les deux courbes en un nombre.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Choisir un seuil', 'explanation' => 'L’indice de Youden repère le seuil qui maximise rappel − taux de faux positifs. La boucle montre ensuite l’effet de trois seuils fixes sur ces deux taux.', 'line_start' => 22, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'pos_label', 'role' => 'Classe considérée comme positive par roc_curve.', 'effect_if_increased' => 'Choisir l’autre classe inverse le sens de la courbe si les scores ne sont pas adaptés.', 'starting_value' => '1'],
                        ['name' => 'predict_proba(...)[:, 1]', 'role' => 'Sélectionne la probabilité de la classe positive.', 'effect_if_increased' => 'La colonne 0 donnerait la probabilité de la classe négative et une AUC égale à 1 − AUC.', 'starting_value' => 'Colonne 1'],
                        ['name' => 'seuil', 'role' => 'Probabilité minimale pour prédire la classe positive.', 'effect_if_increased' => 'Moins de faux positifs mais moins de positifs détectés (rappel plus faible).', 'starting_value' => '0.5, puis ajusté selon le coût des erreurs'],
                        ['name' => 'stratify', 'role' => 'Garde la même proportion de tumeurs malignes dans l’entraînement et le test.', 'effect_if_increased' => 'Sans elle, la courbe peut reposer sur trop peu de positifs.', 'starting_value' => 'y'],
                    ],
                ],
                [
                    'slug' => 'r-proc',
                    'language' => 'r',
                    'libraries' => ['pROC'],
                    'target_versions' => ['R 4.5.2', 'pROC 1.19.0.1'],
                    'tested_versions' => ['R 4.5.2', 'pROC 1.19.0.1'],
                    'sample_output' => <<<'OUTPUT'
AUC ROC : 0.748
IC à 95 % (DeLong) : 0.585 à 0.91
  threshold sensitivity specificity
1     0.161       0.923         0.6
  threshold sensitivity specificity
1       0.3       0.692        0.68
2       0.5       0.615        0.76
3       0.7       0.231        0.88
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(pROC))

donnees <- iris
donnees$virginica <- as.integer(donnees$Species == "virginica") # 1 = classe à détecter.
set.seed(42) # Rendre le découpage reproductible.
indices_train <- unlist(lapply(split(seq_len(nrow(donnees)), donnees$virginica), function(indices) {
  sample(indices, size = floor(0.75 * length(indices)))
}), use.names = FALSE)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

modele <- glm(virginica ~ Sepal.Length + Sepal.Width, data = entrainement, family = binomial())
scores <- predict(modele, newdata = test, type = "response")

courbe <- roc(response = test$virginica, predictor = scores,
              levels = c(0, 1), direction = "<", quiet = TRUE)
cat("AUC ROC :", round(as.numeric(auc(courbe)), 3), "\n")
intervalle <- as.numeric(ci.auc(courbe, method = "delong")) # Borne basse, AUC, borne haute.
cat("IC à 95 % (DeLong) :", round(intervalle[1], 3), "à", round(intervalle[3], 3), "\n")
meilleur <- coords(courbe, x = "best", best.method = "youden",
                   ret = c("threshold", "sensitivity", "specificity"))
print(round(meilleur, 3))
print(round(coords(courbe, x = c(0.3, 0.5, 0.7), input = "threshold",
                   ret = c("threshold", "sensitivity", "specificity")), 3))
R,
                    'explanations' => [
                        ['title' => 'Charger pROC et préparer la cible', 'explanation' => 'pROC calcule courbes ROC, AUC et intervalles de confiance. La cible vaut 1 pour virginica.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Découper et obtenir des scores', 'explanation' => 'Le découpage est stratifié par classe. predict avec type = "response" renvoie la probabilité d’être virginica pour chaque fleur du test.', 'line_start' => 5, 'line_end' => 13],
                        ['title' => 'Construire la courbe', 'explanation' => 'roc reçoit les classes réelles et les scores. levels indique la classe négative puis positive ; direction = "<" précise que les positifs ont des scores plus élevés ; quiet supprime les messages.', 'line_start' => 15, 'line_end' => 16],
                        ['title' => 'AUC et intervalle de confiance', 'explanation' => 'auc donne l’aire sous la courbe ; ci.auc avec method = "delong" calcule un intervalle de confiance à 95 % sans rééchantillonnage.', 'line_start' => 17, 'line_end' => 19],
                        ['title' => 'Lire des seuils', 'explanation' => 'coords avec x = "best" et best.method = "youden" renvoie le seuil optimal ; avec input = "threshold", il donne sensibilité et spécificité pour des seuils choisis.', 'line_start' => 20, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'levels', 'role' => 'Valeurs de la réponse, dans l’ordre (contrôles, cas).', 'effect_if_increased' => 'Inverser l’ordre fait de la classe 0 la classe positive.', 'starting_value' => 'c(0, 1)'],
                        ['name' => 'direction', 'role' => 'Sens de comparaison des scores entre contrôles et cas.', 'effect_if_increased' => '">" suppose des scores plus bas chez les positifs ; laisser pROC deviner peut gonfler l’AUC.', 'starting_value' => '"<"'],
                        ['name' => 'quiet', 'role' => 'Supprime les messages d’information de roc.', 'effect_if_increased' => 'FALSE affiche les niveaux et la direction choisis.', 'starting_value' => 'TRUE'],
                        ['name' => 'method', 'role' => 'Méthode de calcul de l’intervalle de confiance de l’AUC.', 'effect_if_increased' => '"bootstrap" rééchantillonne (plus lent, aléatoire) ; "delong" est analytique.', 'starting_value' => '"delong"'],
                        ['name' => 'best.method', 'role' => 'Critère de choix du meilleur seuil dans coords.', 'effect_if_increased' => '"closest.topleft" choisit le point le plus proche du coin parfait, souvent proche de Youden.', 'starting_value' => '"youden"'],
                        ['name' => 'ret', 'role' => 'Colonnes renvoyées par coords.', 'effect_if_increased' => 'On peut ajouter "precision", "recall" ou "accuracy".', 'starting_value' => 'c("threshold", "sensitivity", "specificity")'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'metriques-regression',
            'title' => 'Métriques de régression : MAE, RMSE, R² et MAPE',
            'level' => 'debutant',
            'summary' => 'Mesurer l’erreur d’un modèle qui prédit une valeur numérique et comparer ce modèle à une référence naïve.',
            'principle' => 'En régression, chaque prédiction a une erreur : valeur réelle moins valeur prédite. La MAE (Mean Absolute Error, erreur absolue moyenne) est la moyenne des erreurs en valeur absolue, dans l’unité de la cible. La RMSE (Root Mean Squared Error, racine de l’erreur quadratique moyenne) élève les erreurs au carré avant d’en prendre la racine : elle pénalise davantage les grosses erreurs et est toujours au moins égale à la MAE. Le R² (coefficient de détermination) compare l’erreur du modèle à celle d’une prédiction constante égale à la moyenne : 1 est parfait, 0 ne fait pas mieux que la moyenne, et il peut être négatif sur un jeu de test. La MAPE (Mean Absolute Percentage Error) exprime l’erreur en pourcentage de la valeur réelle. Il faut toujours comparer ces chiffres à un modèle de référence et à l’ordre de grandeur de la cible.',
            'when_to_use' => [
                'Vous évaluez un modèle qui prédit une quantité (prix, durée, score, consommation) sur un jeu de test.',
                'Vous devez exprimer l’erreur dans l’unité métier (MAE, RMSE) pour la rendre parlante.',
                'Vous comparez plusieurs modèles, dont une référence naïve, sur les mêmes observations.',
            ],
            'when_to_avoid' => [
                'La cible contient des valeurs nulles ou proches de zéro : la MAPE explose ou devient infinie.',
                'Vous comparez des R² calculés sur des jeux de données différents : le R² dépend de la dispersion de la cible.',
                'La cible est une classe : utilisez les métriques de classification (matrice de confusion, AUC).',
            ],
            'result_reading' => 'En Python, la référence qui prédit toujours la moyenne obtient une MAE de 65,53 et un R² de −0,014 : sur le test, elle fait à peine moins bien que la moyenne du test elle-même. La régression linéaire réduit la MAE à 41,55 et la RMSE à 53,37, pour un R² de 0,485 : elle explique environ la moitié de la variance de la progression de la maladie. La RMSE (53,37) reste proche de l’écart-type de la cible (74,36) : l’erreur typique est encore importante. La MAPE de 37,3 % indique une erreur relative moyenne élevée. En R, sur 8 voitures de test, le modèle mpg ~ wt + hp atteint une MAE de 2,892 miles par gallon, une RMSE de 3,517 et un R² de 0,737, contre une MAE de 6,473 et un R² de −0,436 pour la référence : le R² négatif vient de ce que la moyenne d’entraînement est éloignée de celle du test.',
            'report_sentence' => 'Sur le jeu de test, le modèle obtient une MAE de [41,55], une RMSE de [53,37] et un R² de [0,485], contre une MAE de [65,53] pour une prédiction constante égale à la moyenne.',
            'common_errors' => [
                'Rapporter un R² sans le comparer à une référence ni donner une erreur dans l’unité de la cible.',
                'Calculer les métriques sur les données d’entraînement, ce qui surestime la qualité du modèle.',
                'Utiliser la MAPE alors que certaines valeurs réelles sont proches de zéro.',
                'Comparer une MAE et une RMSE comme si elles mesuraient la même chose : un écart important entre les deux signale quelques grosses erreurs.',
                'Oublier que la MAPE de scikit-learn est une fraction (0,373) et non un pourcentage (37,3 %).',
            ],
            'program_part' => $partie,
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-evaluation', 'objectif-regression', 'etape-evaluer', 'outil-scikit-learn', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Moyenne (référence)
  MAE  : 65.53
  RMSE : 74.88
  R²   : -0.014
  MAPE : 64.3 %
Régression linéaire
  MAE  : 41.55
  RMSE : 53.37
  R²   : 0.485
  MAPE : 37.3 %
Écart-type de y_test : 74.36
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_diabetes
from sklearn.dummy import DummyRegressor
from sklearn.linear_model import LinearRegression
from sklearn.metrics import (mean_absolute_error, mean_absolute_percentage_error,
                             r2_score, root_mean_squared_error)
from sklearn.model_selection import train_test_split

X, y = load_diabetes(return_X_y=True)  # y : progression de la maladie après un an.
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.25, random_state=42)

modeles = {
    "Moyenne (référence)": DummyRegressor(strategy="mean"),
    "Régression linéaire": LinearRegression(),
}
for nom, modele in modeles.items():
    predictions = modele.fit(X_train, y_train).predict(X_test)
    print(nom)
    print("  MAE  :", round(mean_absolute_error(y_test, predictions), 2))
    print("  RMSE :", round(root_mean_squared_error(y_test, predictions), 2))
    print("  R²   :", round(r2_score(y_test, predictions), 3))
    print("  MAPE :", round(100 * mean_absolute_percentage_error(y_test, predictions), 1), "%")
print("Écart-type de y_test :", round(y_test.std(), 2))
PY,
                    'explanations' => [
                        ['title' => 'Importer modèles et métriques', 'explanation' => 'DummyRegressor sert de référence naïve ; sklearn.metrics fournit les quatre mesures d’erreur.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Charger et séparer les données', 'explanation' => 'load_diabetes décrit 442 patients par dix variables ; la cible mesure la progression de la maladie un an plus tard. Un quart des patients est réservé au test.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Définir deux modèles', 'explanation' => 'La référence prédit toujours la moyenne d’entraînement ; la régression linéaire utilise les dix variables. Les comparer montre ce que le modèle apporte vraiment.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Mesurer les erreurs', 'explanation' => 'Pour chaque modèle, on entraîne, on prédit le test et on affiche MAE, RMSE, R² et MAPE (multipliée par 100 pour obtenir un pourcentage).', 'line_start' => 15, 'line_end' => 21],
                        ['title' => 'Donner un ordre de grandeur', 'explanation' => 'L’écart-type de la cible sur le test sert de repère : une RMSE proche de cet écart-type signifie qu’on ne fait guère mieux que la moyenne.', 'line_start' => 22, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'strategy', 'role' => 'Valeur constante prédite par DummyRegressor.', 'effect_if_increased' => '"median" prédit la médiane, une référence plus adaptée à la MAE.', 'starting_value' => '"mean"'],
                        ['name' => 'test_size', 'role' => 'Part des patients réservée au test.', 'effect_if_increased' => 'Des métriques plus stables, mais moins de données pour apprendre.', 'starting_value' => '0.25'],
                        ['name' => 'random_state', 'role' => 'Graine du découpage.', 'effect_if_increased' => 'Une autre valeur change les patients du test et donc les métriques.', 'starting_value' => '42'],
                        ['name' => 'return_X_y', 'role' => 'Renvoie directement les variables et la cible sous forme de tableaux.', 'effect_if_increased' => 'False renvoie un objet complet avec noms de variables et description.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-calcul-manuel',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
            MAE  RMSE     R2   MAPE
Reference 6.473 8.216 -0.436 24.359
Modele    2.892 3.517  0.737 11.994
Écart-type de mpg dans le test : 7.329
OUTPUT,
                    'code' => <<<'R'
donnees <- mtcars
set.seed(42) # Rendre le découpage reproductible.
indices_train <- sample(seq_len(nrow(donnees)), size = 24)
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]

modele <- lm(mpg ~ wt + hp, data = entrainement)
predictions <- predict(modele, newdata = test)
reference <- rep(mean(entrainement$mpg), nrow(test)) # Prédire toujours la moyenne.

mesurer <- function(reel, predit) {
  erreurs <- reel - predit
  c(MAE = mean(abs(erreurs)),
    RMSE = sqrt(mean(erreurs^2)),
    R2 = 1 - sum(erreurs^2) / sum((reel - mean(reel))^2),
    MAPE = 100 * mean(abs(erreurs / reel)))
}
resultats <- rbind(Reference = mesurer(test$mpg, reference),
                   Modele = mesurer(test$mpg, predictions))
print(round(resultats, 3))
cat("Écart-type de mpg dans le test :", round(sd(test$mpg), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Séparer les voitures', 'explanation' => 'sample tire 24 voitures sur 32 pour l’entraînement ; les 8 restantes forment le test.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Prédire avec le modèle et la référence', 'explanation' => 'lm ajuste la consommation (mpg) selon le poids et la puissance. La référence prédit la moyenne d’entraînement pour chaque voiture du test.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Écrire les métriques', 'explanation' => 'La fonction calcule les erreurs puis la MAE, la RMSE, le R² (1 − somme des carrés des erreurs / somme des carrés autour de la moyenne) et la MAPE en pourcentage.', 'line_start' => 11, 'line_end' => 17],
                        ['title' => 'Comparer et situer', 'explanation' => 'rbind range les deux lignes de résultats dans un tableau ; l’écart-type du test sert de repère pour juger la RMSE.', 'line_start' => 18, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'size', 'role' => 'Nombre de voitures tirées pour l’entraînement.', 'effect_if_increased' => 'Plus de données pour apprendre, mais un test encore plus petit et des métriques instables.', 'starting_value' => '24 sur 32'],
                        ['name' => 'set.seed', 'role' => 'Fixe le tirage des voitures.', 'effect_if_increased' => 'Une autre graine change le test ; avec 8 voitures, les métriques varient beaucoup.', 'starting_value' => '42'],
                        ['name' => 'newdata', 'role' => 'Observations sur lesquelles predict calcule les prédictions.', 'effect_if_increased' => 'L’oublier renvoie les prédictions d’entraînement et donne des métriques trop optimistes.', 'starting_value' => 'test'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'validation-croisee',
            'title' => 'Validation croisée k-fold',
            'level' => 'intermediaire',
            'summary' => 'Estimer la performance d’un modèle de façon plus fiable en le testant successivement sur plusieurs parts des données.',
            'principle' => 'Un seul découpage entraînement/test donne une estimation qui dépend du hasard du tirage. La validation croisée en k plis (k-fold) partage les données en k parts : le modèle est entraîné k fois, chaque fois sur k − 1 parts, et évalué sur la part restante. On rapporte la moyenne et l’écart-type des k scores. La version stratifiée conserve la proportion des classes dans chaque pli ; la version répétée recommence avec plusieurs découpages pour stabiliser l’estimation. Toute étape apprise sur les données (mise à l’échelle, imputation, sélection de variables) doit être réajustée à l’intérieur de chaque pli, sinon des informations du pli de validation fuient dans l’entraînement (fuite de données, data leakage).',
            'when_to_use' => [
                'Le jeu de données est petit ou moyen et un seul jeu de test serait trop instable.',
                'Vous comparez plusieurs modèles ou réglages et voulez une estimation moyenne avec sa variabilité.',
                'Vous préparez une recherche d’hyperparamètres, qui repose sur la validation croisée.',
            ],
            'when_to_avoid' => [
                'Les données sont temporelles : utilisez un découpage chronologique (TimeSeriesSplit) plutôt que des plis aléatoires.',
                'Plusieurs lignes concernent le même patient ou client : utilisez une validation par groupes (GroupKFold) pour éviter qu’il soit des deux côtés.',
                'Le modèle est très long à entraîner sur un très grand jeu : un simple jeu de validation peut suffire.',
            ],
            'result_reading' => 'En Python, les cinq plis donnent des exactitudes de 0,947 à 0,991, avec une moyenne de 0,974 et un écart-type de 0,017 : selon le pli tiré, un seul découpage aurait pu annoncer 0,947 ou 0,991. La validation répétée (10 fois 5 plis, soit 50 évaluations) donne une moyenne de 0,979 et un écart-type de 0,014, plus stable, avec des scores entre 0,947 et 1,0. En R, les k plus proches voisins sur iris obtiennent de 0,900 à 1,000 selon le pli, en moyenne 0,96 (écart-type 0,043), et 0,953 (écart-type 0,034) en validation répétée. Les écarts-types n’utilisent pas la même formule : NumPy divise par n, R par n − 1.',
            'report_sentence' => 'En validation croisée stratifiée à 5 plis répétée 10 fois, le modèle obtient une exactitude moyenne de [0,979] (écart-type [0,014], de [0,947] à [1,0]) ; la standardisation est réajustée dans chaque pli.',
            'common_errors' => [
                'Standardiser ou sélectionner les variables sur tout le jeu avant la validation croisée : c’est une fuite de données.',
                'Rapporter la moyenne des plis sans leur écart-type.',
                'Utiliser des plis non mélangés sur des données triées (par classe ou par date), ce qui crée des plis non représentatifs.',
                'Choisir les hyperparamètres avec la validation croisée puis rapporter ce même score comme performance finale, sans jeu de test ni validation imbriquée.',
            ],
            'program_part' => $partie,
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-evaluation', 'etape-evaluer', 'outil-scikit-learn', 'outil-caret'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Exactitude par pli : [0.974 0.947 0.965 0.991 0.991]
Moyenne : 0.974 | écart-type : 0.017
Validation répétée : 50 évaluations
Moyenne : 0.979 | écart-type : 0.014
Min / max : 0.947 / 1.0
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_breast_cancer
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import RepeatedStratifiedKFold, StratifiedKFold, cross_val_score
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

X, y = load_breast_cancer(return_X_y=True)
# Le scaler est dans le pipeline : il est réajusté sur chaque pli d'entraînement (pas de fuite).
modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000))

plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
scores = cross_val_score(modele, X, y, cv=plis, scoring="accuracy", n_jobs=1)
print("Exactitude par pli :", scores.round(3))
print("Moyenne :", round(scores.mean(), 3), "| écart-type :", round(scores.std(), 3))

repetee = RepeatedStratifiedKFold(n_splits=5, n_repeats=10, random_state=42)
scores_rep = cross_val_score(modele, X, y, cv=repetee, scoring="accuracy", n_jobs=1)
print("Validation répétée :", len(scores_rep), "évaluations")
print("Moyenne :", round(scores_rep.mean(), 3), "| écart-type :", round(scores_rep.std(), 3))
print("Min / max :", round(scores_rep.min(), 3), "/", round(scores_rep.max(), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'StratifiedKFold et RepeatedStratifiedKFold définissent les découpages ; cross_val_score entraîne et évalue le modèle sur chaque pli.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Mettre la préparation dans un pipeline', 'explanation' => 'Le pipeline regroupe standardisation et modèle. cross_val_score réajuste tout le pipeline sur chaque pli d’entraînement : le pli de validation n’influence jamais la standardisation.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Validation croisée stratifiée', 'explanation' => 'Cinq plis mélangés et stratifiés produisent cinq exactitudes. On affiche chaque score, puis la moyenne et l’écart-type.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Validation croisée répétée', 'explanation' => 'Le découpage en cinq plis est recommencé dix fois avec des tirages différents, soit 50 scores. La moyenne devient moins dépendante d’un découpage particulier.', 'line_start' => 16, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'n_splits', 'role' => 'Nombre de plis k.', 'effect_if_increased' => 'Plus de données pour entraîner à chaque tour, mais plus de calculs et des plis de validation plus petits.', 'starting_value' => '5 (ou 10)'],
                        ['name' => 'shuffle', 'role' => 'Mélange les observations avant de former les plis.', 'effect_if_increased' => 'False garde l’ordre des lignes, risqué si le fichier est trié.', 'starting_value' => 'True'],
                        ['name' => 'n_repeats', 'role' => 'Nombre de répétitions de la validation croisée avec des découpages différents.', 'effect_if_increased' => 'Une estimation plus stable, au prix d’un temps de calcul proportionnel.', 'starting_value' => '10'],
                        ['name' => 'cv', 'role' => 'Stratégie de découpage utilisée par cross_val_score.', 'effect_if_increased' => 'Un entier (cv=5) crée des plis stratifiés non mélangés ; un objet permet de fixer shuffle et la graine.', 'starting_value' => 'StratifiedKFold(...)'],
                        ['name' => 'scoring', 'role' => 'Métrique calculée sur chaque pli.', 'effect_if_increased' => '"roc_auc", "f1" ou "balanced_accuracy" évaluent d’autres aspects du modèle.', 'starting_value' => '"accuracy"'],
                        ['name' => 'n_jobs', 'role' => 'Nombre de cœurs utilisés pour évaluer les plis en parallèle.', 'effect_if_increased' => 'Accélère le calcul ; 1 garde une exécution simple et reproductible.', 'starting_value' => '1'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'sample_output' => <<<'OUTPUT'
  Resample Accuracy
1    Fold1    1.000
2    Fold2    0.900
3    Fold3    0.967
4    Fold4    1.000
5    Fold5    0.933
Moyenne : 0.96 | écart-type : 0.043
Validation répétée : 50 évaluations
Moyenne : 0.953 | écart-type : 0.034
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(caret))

set.seed(42) # Fixer le tirage des plis.
controle <- trainControl(method = "cv", number = 5) # 5 plis, stratifiés sur la classe par caret.
modele <- train(Species ~ ., data = iris, method = "knn",
                preProcess = c("center", "scale"), # Réajusté dans chaque pli : pas de fuite.
                tuneGrid = data.frame(k = 5), trControl = controle)
print(modele$resample[, c("Resample", "Accuracy")], digits = 3)
cat("Moyenne :", round(mean(modele$resample$Accuracy), 3),
    "| écart-type :", round(sd(modele$resample$Accuracy), 3), "\n")

set.seed(42)
controle_rep <- trainControl(method = "repeatedcv", number = 5, repeats = 10)
modele_rep <- train(Species ~ ., data = iris, method = "knn",
                    preProcess = c("center", "scale"),
                    tuneGrid = data.frame(k = 5), trControl = controle_rep)
cat("Validation répétée :", nrow(modele_rep$resample), "évaluations\n")
cat("Moyenne :", round(mean(modele_rep$resample$Accuracy), 3),
    "| écart-type :", round(sd(modele_rep$resample$Accuracy), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Définir les plis', 'explanation' => 'trainControl décrit la stratégie d’évaluation : ici cinq plis. caret les forme de façon stratifiée sur la classe ; set.seed fixe le tirage.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Entraîner sous validation croisée', 'explanation' => 'train ajuste un k plus proches voisins sur chaque pli. preProcess centre et réduit les variables à l’intérieur de chaque pli, ce qui évite la fuite de données ; tuneGrid fixe k = 5.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Lire les scores par pli', 'explanation' => 'resample contient l’exactitude obtenue sur chaque pli de validation ; on en calcule la moyenne et l’écart-type.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Répéter la validation croisée', 'explanation' => 'method = "repeatedcv" recommence dix fois le découpage en cinq plis, soit 50 évaluations, pour une estimation plus stable.', 'line_start' => 12, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Type de rééchantillonnage dans trainControl.', 'effect_if_increased' => '"repeatedcv" répète les plis ; "LOOCV" laisse une observation de côté à chaque tour ; "boot" utilise le bootstrap.', 'starting_value' => '"cv"'],
                        ['name' => 'number', 'role' => 'Nombre de plis k.', 'effect_if_increased' => 'Plus d’entraînements et des plis de validation plus petits.', 'starting_value' => '5 ou 10'],
                        ['name' => 'repeats', 'role' => 'Nombre de répétitions pour method = "repeatedcv".', 'effect_if_increased' => 'Une moyenne plus stable, avec un temps de calcul proportionnel.', 'starting_value' => '10'],
                        ['name' => 'preProcess', 'role' => 'Préparations réajustées dans chaque pli.', 'effect_if_increased' => 'Ajouter "medianImpute" ou "pca" les fait aussi apprendre sans fuite.', 'starting_value' => 'c("center", "scale")'],
                        ['name' => 'tuneGrid', 'role' => 'Valeurs d’hyperparamètres évaluées ; une seule ligne ici.', 'effect_if_increased' => 'Plusieurs lignes transforment l’appel en recherche d’hyperparamètres.', 'starting_value' => 'data.frame(k = 5)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'recherche-hyperparametres',
            'title' => 'Recherche d’hyperparamètres : grille et tirage aléatoire',
            'level' => 'intermediaire',
            'summary' => 'Choisir les réglages d’un modèle en comparant plusieurs combinaisons par validation croisée, sans toucher au jeu de test.',
            'principle' => 'Un hyperparamètre est un réglage fixé avant l’entraînement (nombre de voisins, profondeur d’un arbre, force de régularisation). La recherche par grille (grid search) évalue toutes les combinaisons d’une liste de valeurs par validation croisée et retient la meilleure moyenne. La recherche aléatoire (random search, RandomizedSearchCV ou search = "random" dans caret) tire un nombre fixé de combinaisons au hasard : elle couvre mieux les grands espaces pour le même budget. Le modèle retenu est ensuite réentraîné sur tout le jeu d’entraînement, puis évalué une seule fois sur le jeu de test mis de côté. Le meilleur score de validation est légèrement optimiste, car il a servi à choisir ; la validation croisée imbriquée (une recherche dans chaque pli d’une validation extérieure) donne une estimation non biaisée de toute la procédure.',
            'when_to_use' => [
                'Le modèle a des réglages qui changent nettement ses performances (k des voisins, profondeur, C, taux d’apprentissage).',
                'Vous disposez d’assez de données pour une validation croisée et d’un jeu de test réservé à la fin.',
                'Vous voulez documenter pourquoi un réglage a été choisi plutôt qu’un autre.',
            ],
            'when_to_avoid' => [
                'La grille est énorme : le nombre de combinaisons explose ; passez à une recherche aléatoire.',
                'Le jeu de test a servi à choisir les réglages : il n’est plus un test indépendant.',
                'Les écarts entre combinaisons sont plus petits que l’écart-type des plis : le « meilleur » choix n’est pas significativement meilleur.',
            ],
            'result_reading' => 'En Python, la meilleure combinaison est n_neighbors = 15 avec weights = "distance", pour une exactitude équilibrée moyenne de 0,962 (écart-type 0,015). Elle devance de peu k = 5 (0,959), un écart bien inférieur à la variabilité entre plis : plusieurs réglages se valent. Seul k = 45 décroche nettement (0,935). Sur le jeu de test jamais utilisé, le modèle retenu obtient 0,953, légèrement sous le score de validation, ce qui est attendu. En R, k = 5 obtient la meilleure exactitude moyenne (0,947), devant k = 1 et k = 15 (0,932) et k = 45 (0,900) ; l’exactitude sur le test vaut 0,944.',
            'report_sentence' => 'Les hyperparamètres ont été choisis par recherche sur grille ([8] combinaisons) en validation croisée stratifiée à 5 plis sur l’entraînement ; le modèle retenu ([n_neighbors = 15], [weights = distance]) obtient [0,962] en validation et [0,953] sur le jeu de test.',
            'common_errors' => [
                'Utiliser le jeu de test pour comparer les combinaisons, puis rapporter ce score comme performance finale.',
                'Mettre la standardisation hors du pipeline : elle est alors apprise sur les plis de validation.',
                'Choisir une grille dont la meilleure valeur est au bord (la plus petite ou la plus grande) sans l’élargir.',
                'Optimiser une métrique (exactitude) alors que l’objectif métier en demande une autre (rappel, coût).',
                'Présenter le meilleur score de validation comme une estimation non biaisée, sans validation imbriquée ni test.',
            ],
            'program_part' => $partie,
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-evaluation', 'etape-evaluer', 'outil-scikit-learn', 'outil-caret'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
 param_knn__n_neighbors param_knn__weights  mean_test_score  std_test_score  rank_test_score
                     15           distance            0.962           0.015                1
                      5           distance            0.959           0.021                2
                      5            uniform            0.959           0.021                2
                     15            uniform            0.956           0.022                4
                     45           distance            0.935           0.032                5
Meilleurs paramètres : {'knn__n_neighbors': 15, 'knn__weights': 'distance'}
Score de validation croisée : 0.962
Score sur le test : 0.953
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.datasets import load_breast_cancer
from sklearn.model_selection import GridSearchCV, StratifiedKFold, train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler

X, y = load_breast_cancer(return_X_y=True)
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.25, stratify=y, random_state=42  # Le test reste hors de la recherche.
)
pipeline = Pipeline([("echelle", StandardScaler()), ("knn", KNeighborsClassifier())])
grille = {
    "knn__n_neighbors": [1, 5, 15, 45],
    "knn__weights": ["uniform", "distance"],
}
recherche = GridSearchCV(
    pipeline, param_grid=grille, scoring="balanced_accuracy",
    cv=StratifiedKFold(n_splits=5, shuffle=True, random_state=42), n_jobs=1,
)
recherche.fit(X_train, y_train)

resultats = pd.DataFrame(recherche.cv_results_)
colonnes = ["param_knn__n_neighbors", "param_knn__weights", "mean_test_score", "std_test_score", "rank_test_score"]
print(resultats[colonnes].sort_values("rank_test_score").head(5).round(3).to_string(index=False))
print("Meilleurs paramètres :", recherche.best_params_)
print("Score de validation croisée :", round(recherche.best_score_, 3))
print("Score sur le test :", round(recherche.score(X_test, y_test), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'GridSearchCV teste les combinaisons ; Pipeline enchaîne standardisation et k plus proches voisins ; pandas met en forme les résultats.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Réserver un jeu de test', 'explanation' => 'Un quart des tumeurs est mis de côté avant toute recherche. Il ne servira qu’une fois, à la fin.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Définir pipeline et grille', 'explanation' => 'Chaque étape du pipeline a un nom ; le préfixe knn__ indique que n_neighbors et weights appartiennent à l’étape knn. La grille contient 4 × 2 = 8 combinaisons.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Lancer la recherche', 'explanation' => 'Chaque combinaison est évaluée par validation croisée à 5 plis, soit 40 entraînements. À la fin, GridSearchCV réentraîne la meilleure combinaison sur tout l’entraînement.', 'line_start' => 17, 'line_end' => 21],
                        ['title' => 'Lire les résultats', 'explanation' => 'cv_results_ contient score moyen, écart-type et rang de chaque combinaison. best_params_ et best_score_ résument le choix ; score évalue le modèle final sur le test avec la même métrique.', 'line_start' => 23, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'param_grid', 'role' => 'Dictionnaire des valeurs à tester pour chaque hyperparamètre.', 'effect_if_increased' => 'Chaque valeur ajoutée multiplie le nombre de combinaisons et le temps de calcul.', 'starting_value' => 'Quelques valeurs espacées (1, 5, 15, 45)'],
                        ['name' => 'scoring', 'role' => 'Métrique à maximiser pendant la recherche.', 'effect_if_increased' => '"balanced_accuracy" moyenne le rappel des classes ; "roc_auc" ou "f1" orientent le choix autrement.', 'starting_value' => '"balanced_accuracy"'],
                        ['name' => 'cv', 'role' => 'Découpage utilisé pour évaluer chaque combinaison.', 'effect_if_increased' => 'Plus de plis rendent le choix plus fiable mais plus long.', 'starting_value' => 'StratifiedKFold(n_splits=5, shuffle=True)'],
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins consultés par le modèle.', 'effect_if_increased' => 'Un modèle plus lisse (plus de biais, moins de variance).', 'starting_value' => '5'],
                        ['name' => 'weights', 'role' => 'Pondération des voisins.', 'effect_if_increased' => '"distance" donne plus de poids aux voisins proches que "uniform".', 'starting_value' => '"uniform"'],
                        ['name' => 'n_jobs', 'role' => 'Nombre de cœurs utilisés pour la recherche.', 'effect_if_increased' => 'Accélère la recherche ; 1 garde une exécution simple.', 'starting_value' => '1'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'sample_output' => <<<'OUTPUT'
   k Accuracy AccuracySD
1  1    0.932      0.037
2  5    0.947      0.047
3 15    0.932      0.076
4 45    0.900      0.065
Meilleur k : 5
Exactitude sur le test : 0.944
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(caret))

set.seed(42) # Rendre le découpage reproductible.
indices_train <- createDataPartition(iris$Species, p = 0.75, list = FALSE) # Découpage stratifié.
entrainement <- iris[indices_train, ]
test <- iris[-indices_train, ]

grille <- expand.grid(k = c(1, 5, 15, 45)) # Valeurs candidates du nombre de voisins.
controle <- trainControl(method = "repeatedcv", number = 5, repeats = 3)
set.seed(42)
modele <- train(Species ~ ., data = entrainement, method = "knn",
                preProcess = c("center", "scale"), metric = "Accuracy",
                tuneGrid = grille, trControl = controle)

print(round(modele$results[, c("k", "Accuracy", "AccuracySD")], 3))
cat("Meilleur k :", modele$bestTune$k, "\n")
predictions <- predict(modele, newdata = test)
cat("Exactitude sur le test :", round(mean(predictions == test$Species), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Réserver un jeu de test', 'explanation' => 'createDataPartition tire 75 % de chaque espèce pour l’entraînement ; le reste sert de test final.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Définir la grille et les plis', 'explanation' => 'expand.grid liste les valeurs de k à tester (avec plusieurs colonnes, il formerait toutes les combinaisons). trainControl prévoit 5 plis répétés 3 fois.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Lancer la recherche', 'explanation' => 'train évalue chaque valeur de k par validation croisée, avec centrage-réduction réappris dans chaque pli, et retient celle qui maximise metric.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Lire et tester', 'explanation' => 'results donne l’exactitude moyenne et son écart-type par valeur de k ; bestTune contient le choix. predict utilise le modèle final, réentraîné sur tout l’entraînement.', 'line_start' => 15, 'line_end' => 18],
                    ],
                    'parameters' => [
                        ['name' => 'tuneGrid', 'role' => 'Tableau des valeurs d’hyperparamètres à évaluer.', 'effect_if_increased' => 'Plus de lignes, plus d’entraînements ; avec tuneLength, caret choisit lui-même les valeurs.', 'starting_value' => 'expand.grid(k = c(1, 5, 15, 45))'],
                        ['name' => 'metric', 'role' => 'Critère utilisé pour choisir la meilleure ligne de la grille.', 'effect_if_increased' => '"Kappa" corrige l’exactitude du hasard ; "ROC" demande classProbs = TRUE et twoClassSummary.', 'starting_value' => '"Accuracy"'],
                        ['name' => 'number', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Plus d’entraînements et des plis de validation plus petits.', 'starting_value' => '5'],
                        ['name' => 'repeats', 'role' => 'Nombre de répétitions du découpage.', 'effect_if_increased' => 'Un choix plus stable, plus long à calculer.', 'starting_value' => '3'],
                        ['name' => 'p', 'role' => 'Part de chaque classe placée dans l’entraînement par createDataPartition.', 'effect_if_increased' => 'Un test plus petit et moins fiable.', 'starting_value' => '0.75'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'courbes-apprentissage',
            'title' => 'Courbes d’apprentissage et de validation',
            'level' => 'intermediaire',
            'summary' => 'Diagnostiquer biais, variance et overfitting (surapprentissage) en suivant les scores d’entraînement et de validation.',
            'principle' => 'Une courbe d’apprentissage (learning curve) montre l’évolution des scores d’entraînement et de validation quand on augmente la taille du jeu d’entraînement. Une courbe de validation (validation curve) montre ces mêmes scores quand on fait varier un hyperparamètre de complexité, comme la profondeur d’un arbre. Si les deux scores sont bas et proches, le modèle est trop simple : c’est un problème de biais (sous-apprentissage). Si le score d’entraînement est très haut et celui de validation nettement plus bas, le modèle apprend le bruit : c’est un problème de variance (surapprentissage). Quand la courbe de validation monte encore avec la taille, ajouter des données peut aider ; quand elle plafonne, il faut plutôt changer de modèle ou de variables.',
            'when_to_use' => [
                'Vous hésitez entre collecter plus de données et changer de modèle.',
                'Vous voulez visualiser à partir de quelle complexité le modèle commence à surapprendre.',
                'Vous devez expliquer pourquoi un modèle très performant sur l’entraînement déçoit en validation.',
            ],
            'when_to_avoid' => [
                'Le jeu est minuscule : les petites tailles d’entraînement donnent des scores très bruités.',
                'Vous utilisez la courbe de validation pour choisir le réglage puis rapportez ce score comme performance finale.',
                'Les données sont temporelles ou groupées : les plis aléatoires sous-estiment l’erreur réelle.',
            ],
            'result_reading' => 'En Python, l’arbre sans limite de profondeur obtient 1,000 en entraînement quelle que soit la taille : il mémorise les données. Sa validation monte de 0,879 (45 tumeurs) à 0,926 (341) puis 0,910 (455) : l’écart reste d’environ 0,09, signe de variance. La courbe de validation le confirme : à la profondeur 1, entraînement 0,925 et validation 0,888 (biais) ; le meilleur score de validation est atteint vers la profondeur 5 (0,928) ; au-delà, l’entraînement atteint 1,000 et la validation redescend à 0,910, avec un écart de 0,090. En R, avec seulement deux mesures de sépales, l’arbre complet reste très au-dessus en entraînement (0,932 à 0,990) qu’en validation (0,653 à 0,713). La courbe en cp montre le passage du biais (cp = 0,2 : 0,685 contre 0,647) au surapprentissage (cp = 0 : 0,932 contre 0,713), avec une validation maximale de 0,733 pour cp = 0,02.',
            'report_sentence' => 'La courbe de validation indique un optimum vers [max_depth = 5] (exactitude de validation [0,928]) ; au-delà, l’écart entre entraînement et validation atteint [0,090], signe de surapprentissage.',
            'common_errors' => [
                'Interpréter un score d’entraînement de 1,0 comme une réussite au lieu d’un signal de surapprentissage.',
                'Lire une seule courbe (entraînement ou validation) au lieu de regarder l’écart entre les deux.',
                'Ne pas mélanger les données avant de prendre des sous-échantillons, ce qui donne des petits jeux non représentatifs.',
                'Conclure qu’il faut plus de données alors que la courbe de validation a déjà plafonné.',
            ],
            'program_part' => $partie,
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-evaluation', 'etape-evaluer', 'outil-scikit-learn', 'outil-rpart'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Courbe d'apprentissage (arbre sans limite de profondeur)
  n =  45 : entraînement = 1.000, validation = 0.879
  n = 113 : entraînement = 1.000, validation = 0.889
  n = 227 : entraînement = 1.000, validation = 0.916
  n = 341 : entraînement = 1.000, validation = 0.926
  n = 455 : entraînement = 1.000, validation = 0.910
Courbe de validation (max_depth)
  profondeur  1 : entraînement = 0.925, validation = 0.888, écart = 0.037
  profondeur  2 : entraînement = 0.956, validation = 0.905, écart = 0.050
  profondeur  3 : entraînement = 0.972, validation = 0.924, écart = 0.047
  profondeur  5 : entraînement = 0.992, validation = 0.928, écart = 0.064
  profondeur  8 : entraînement = 1.000, validation = 0.910, écart = 0.090
  profondeur 12 : entraînement = 1.000, validation = 0.910, écart = 0.090
OUTPUT,
                    'code' => <<<'PY'
from sklearn.datasets import load_breast_cancer
from sklearn.model_selection import StratifiedKFold, learning_curve, validation_curve
from sklearn.tree import DecisionTreeClassifier

X, y = load_breast_cancer(return_X_y=True)
plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
arbre = DecisionTreeClassifier(random_state=42)

tailles, sc_train, sc_valid = learning_curve(
    arbre, X, y, train_sizes=[0.1, 0.25, 0.5, 0.75, 1.0], cv=plis, scoring="accuracy",
    shuffle=True, random_state=42, n_jobs=1,
)
print("Courbe d'apprentissage (arbre sans limite de profondeur)")
for n, a, v in zip(tailles, sc_train.mean(axis=1), sc_valid.mean(axis=1)):
    print(f"  n = {n:3d} : entraînement = {a:.3f}, validation = {v:.3f}")

profondeurs = [1, 2, 3, 5, 8, 12]
sc_train, sc_valid = validation_curve(
    arbre, X, y, param_name="max_depth", param_range=profondeurs, cv=plis, scoring="accuracy", n_jobs=1
)
print("Courbe de validation (max_depth)")
for p, a, v in zip(profondeurs, sc_train.mean(axis=1), sc_valid.mean(axis=1)):
    print(f"  profondeur {p:2d} : entraînement = {a:.3f}, validation = {v:.3f}, écart = {a - v:.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Préparer les données et le modèle', 'explanation' => 'Les tumeurs de breast_cancer sont évaluées par 5 plis stratifiés. L’arbre de décision, sans limite de profondeur, est un modèle facile à faire surapprendre.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Calculer la courbe d’apprentissage', 'explanation' => 'learning_curve entraîne l’arbre sur 10 %, 25 %, 50 %, 75 % et 100 % de chaque pli d’entraînement, et mesure le score sur le pli d’entraînement utilisé et sur le pli de validation.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Afficher la courbe d’apprentissage', 'explanation' => 'Pour chaque taille, on affiche la moyenne des 5 plis. Un graphique de ces deux séries donnerait la courbe classique.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Calculer la courbe de validation', 'explanation' => 'validation_curve fait varier max_depth et mesure les deux scores pour chaque profondeur ; l’écart entre entraînement et validation mesure le surapprentissage.', 'line_start' => 17, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'train_sizes', 'role' => 'Tailles d’entraînement testées, en proportion du pli d’entraînement.', 'effect_if_increased' => 'Plus de points rendent la courbe plus précise mais plus longue à calculer.', 'starting_value' => '[0.1, 0.25, 0.5, 0.75, 1.0]'],
                        ['name' => 'shuffle', 'role' => 'Mélange les observations avant de prendre les sous-échantillons.', 'effect_if_increased' => 'False prendrait toujours les premières lignes, risqué si les données sont triées.', 'starting_value' => 'True'],
                        ['name' => 'param_name', 'role' => 'Nom de l’hyperparamètre que validation_curve fait varier.', 'effect_if_increased' => 'Un autre nom (min_samples_leaf) étudie une autre forme de complexité.', 'starting_value' => '"max_depth"'],
                        ['name' => 'param_range', 'role' => 'Valeurs testées pour l’hyperparamètre.', 'effect_if_increased' => 'Une plage plus large montre mieux les zones de biais et de variance.', 'starting_value' => '[1, 2, 3, 5, 8, 12]'],
                        ['name' => 'cv', 'role' => 'Découpage utilisé pour chaque point des courbes.', 'effect_if_increased' => 'Plus de plis lissent les courbes mais multiplient les entraînements.', 'starting_value' => 'StratifiedKFold(n_splits=5, shuffle=True)'],
                        ['name' => 'scoring', 'role' => 'Métrique tracée sur les courbes.', 'effect_if_increased' => 'Une autre métrique (f1, roc_auc) peut déplacer l’optimum.', 'starting_value' => '"accuracy"'],
                    ],
                ],
                [
                    'slug' => 'r-rpart',
                    'language' => 'r',
                    'libraries' => ['rpart'],
                    'target_versions' => ['R 4.5.2', 'rpart 4.1.24'],
                    'tested_versions' => ['R 4.5.2', 'rpart 4.1.24'],
                    'sample_output' => <<<'OUTPUT'
      entrainement validation
n=30         0.980      0.673
n=60         0.990      0.653
n=90         0.956      0.687
n=120        0.932      0.713
        entrainement validation
cp=0.2         0.685      0.647
cp=0.05        0.785      0.713
cp=0.02        0.808      0.733
cp=0.01        0.843      0.720
cp=0           0.932      0.713
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(rpart))

set.seed(42) # Rendre les tirages reproductibles.
donnees <- iris[sample(nrow(iris)), ] # Mélanger les lignes (iris est trié par espèce).
plis <- rep(1:5, length.out = nrow(donnees)) # Numéro de pli de chaque fleur.
formule <- Species ~ Sepal.Length + Sepal.Width # Deux variables : un problème plus difficile.

evaluer <- function(cp, part = 1) {
  scores <- sapply(1:5, function(k) {
    entrainement <- donnees[plis != k, ]
    entrainement <- entrainement[seq_len(floor(part * nrow(entrainement))), ]
    validation <- donnees[plis == k, ]
    arbre <- rpart(formule, data = entrainement, method = "class",
                   control = rpart.control(cp = cp, minsplit = 2, xval = 0))
    c(mean(predict(arbre, entrainement, type = "class") == entrainement$Species),
      mean(predict(arbre, validation, type = "class") == validation$Species))
  })
  round(rowMeans(scores), 3) # Moyenne sur les 5 plis.
}

parts <- c(0.25, 0.5, 0.75, 1)
apprentissage <- t(sapply(parts, function(p) evaluer(cp = 0, part = p)))
dimnames(apprentissage) <- list(paste0("n=", floor(parts * 120)), c("entrainement", "validation"))
print(apprentissage)

valeurs_cp <- c(0.2, 0.05, 0.02, 0.01, 0)
courbe_cp <- t(sapply(valeurs_cp, function(v) evaluer(cp = v)))
dimnames(courbe_cp) <- list(paste0("cp=", valeurs_cp), c("entrainement", "validation"))
print(courbe_cp)
R,
                    'explanations' => [
                        ['title' => 'Préparer les plis', 'explanation' => 'iris est trié par espèce : on mélange d’abord les lignes, puis on attribue un numéro de pli de 1 à 5. Seules les deux mesures de sépales sont utilisées, pour rendre le problème plus difficile.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Écrire une fonction d’évaluation', 'explanation' => 'Pour chaque pli, on garde une part du jeu d’entraînement, on ajuste un arbre avec le cp demandé, puis on mesure l’exactitude sur l’entraînement et sur le pli de validation. La fonction renvoie la moyenne des 5 plis.', 'line_start' => 8, 'line_end' => 19],
                        ['title' => 'Courbe d’apprentissage', 'explanation' => 'Un arbre complet (cp = 0) est entraîné sur 25 %, 50 %, 75 % et 100 % des 120 fleurs de chaque pli d’entraînement.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Courbe de validation', 'explanation' => 'On fait varier cp, le paramètre de complexité de rpart : un cp élevé coupe l’arbre tôt (modèle simple), un cp nul le laisse grandir.', 'line_start' => 26, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'cp', 'role' => 'Gain minimal de qualité exigé pour ajouter une division à l’arbre.', 'effect_if_increased' => 'Un arbre plus petit : moins de surapprentissage, mais plus de biais.', 'starting_value' => '0.01 (valeur par défaut de rpart)'],
                        ['name' => 'minsplit', 'role' => 'Nombre minimal d’observations dans un nœud pour tenter de le diviser.', 'effect_if_increased' => 'Limite la croissance de l’arbre ; 2 laisse l’arbre aller jusqu’au bout.', 'starting_value' => '20 par défaut, 2 ici'],
                        ['name' => 'xval', 'role' => 'Nombre de plis de la validation croisée interne de rpart.', 'effect_if_increased' => 'Calcule l’erreur croisée dans cptable ; 0 la désactive car on fait notre propre validation.', 'starting_value' => '0'],
                        ['name' => 'part', 'role' => 'Proportion du pli d’entraînement réellement utilisée.', 'effect_if_increased' => 'Plus de données pour l’arbre, ce qui réduit en général la variance.', 'starting_value' => 'c(0.25, 0.5, 0.75, 1)'],
                        ['name' => 'method', 'role' => 'Type d’arbre construit par rpart.', 'effect_if_increased' => '"anova" construirait un arbre de régression.', 'starting_value' => '"class"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'importance-variables-permutation',
            'title' => 'Importance des variables par permutation',
            'level' => 'intermediaire',
            'summary' => 'Mesurer combien un modèle dépend de chaque variable en la mélangeant, et comparer avec l’importance d’impureté des arbres.',
            'principle' => 'L’importance par permutation mesure la baisse de performance d’un modèle quand on mélange au hasard les valeurs d’une variable : si le score chute, le modèle s’appuie sur elle ; s’il ne bouge pas, elle ne lui sert pas. On répète le mélange plusieurs fois et on rapporte la moyenne et l’écart-type, de préférence sur un jeu de test ou sur les observations hors sac (out-of-bag, OOB). L’importance d’impureté (Gini) des forêts additionne, sur tous les arbres, la baisse d’impureté obtenue grâce à chaque variable ; elle est calculée sur l’entraînement et favorise les variables continues ou à nombreuses modalités, y compris du bruit. Deux variables très corrélées se partagent l’importance : en mélanger une ne coûte pas grand-chose si l’autre la remplace. Dans tous les cas, l’importance décrit le modèle, pas une relation causale.',
            'when_to_use' => [
                'Vous voulez savoir sur quelles variables un modèle déjà entraîné s’appuie, quel que soit son type.',
                'Vous soupçonnez que l’importance d’impureté d’une forêt surestime certaines variables.',
                'Vous voulez repérer des variables inutiles ou une fuite de données (une variable étonnamment importante).',
            ],
            'when_to_avoid' => [
                'Les variables sont fortement corrélées : les importances se répartissent entre elles et peuvent toutes paraître faibles.',
                'Le modèle est médiocre : l’importance d’un modèle qui prédit mal n’apprend rien sur les données.',
                'Vous cherchez un effet causal ou le sens de l’effet : utilisez plutôt un modèle interprétable ou des graphiques de dépendance partielle.',
            ],
            'result_reading' => 'En Python, mélanger la largeur des pétales fait perdre 0,173 d’exactitude en moyenne sur le test (écart-type 0,047) : c’est la variable dont la forêt dépend le plus. La longueur des pétales ne coûte que 0,048 alors que son importance d’impureté est de 0,369 : très corrélée à la largeur, elle est remplacée par celle-ci quand on la mélange. La longueur des sépales reçoit 0,130 d’importance d’impureté mais −0,009 en permutation : le modèle ne perd rien sans elle sur le test. La variable bruit, sans aucun lien avec l’espèce, reçoit 0,022 d’impureté et 0,008 ± 0,011 en permutation, donc rien de distinct de zéro. En R, la baisse d’exactitude OOB classe Petal.Width (0,303) et Petal.Length (0,291) en tête, bruit est quasi nul (0,003) alors que son importance de Gini (2,784) n’est pas nulle ; l’erreur OOB de la forêt est de 0,04.',
            'report_sentence' => 'Par permutation sur le jeu de test (20 répétitions), la largeur des pétales est la variable la plus importante (baisse d’exactitude de [0,173] ± [0,047]) ; ces importances décrivent le modèle et ne constituent pas des effets causaux.',
            'common_errors' => [
                'Interpréter l’importance comme un effet causal ou comme le sens de l’effet.',
                'Se fier à l’importance d’impureté seule, calculée sur l’entraînement et biaisée vers les variables continues.',
                'Calculer l’importance par permutation sur les données d’entraînement, où un modèle surappris dépend de tout.',
                'Conclure qu’une variable est inutile alors qu’une variable corrélée la remplace.',
                'Oublier l’écart-type des répétitions : une importance de 0,008 ± 0,011 n’est pas distincte de zéro.',
            ],
            'program_part' => $partie,
            'visualization' => 'feature-importance',
            'taxonomies' => ['domaine-evaluation', 'etape-interpreter', 'outil-scikit-learn', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
                   impurete  permutation  ecart_type
petal width (cm)      0.420        0.173       0.047
petal length (cm)     0.369        0.048       0.032
bruit                 0.022        0.008       0.011
sepal width (cm)      0.059       -0.003       0.008
sepal length (cm)     0.130       -0.009       0.011
Exactitude sur le test : 0.911
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.datasets import load_iris
from sklearn.ensemble import RandomForestClassifier
from sklearn.inspection import permutation_importance
from sklearn.model_selection import train_test_split

donnees = load_iris(as_frame=True)
X = donnees.data.copy()
rng = np.random.default_rng(42)
X["bruit"] = rng.normal(size=len(X))  # Variable sans aucun lien avec l'espèce.
y = donnees.target
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.3, stratify=y, random_state=42
)
foret = RandomForestClassifier(n_estimators=300, random_state=42, n_jobs=1)
foret.fit(X_train, y_train)

permutation = permutation_importance(
    foret, X_test, y_test, scoring="accuracy", n_repeats=20, random_state=42, n_jobs=1
)
tableau = pd.DataFrame({
    "impurete": foret.feature_importances_,
    "permutation": permutation.importances_mean,
    "ecart_type": permutation.importances_std,
}, index=X.columns)
print(tableau.sort_values("permutation", ascending=False).round(3))
print("Exactitude sur le test :", round(foret.score(X_test, y_test), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'permutation_importance se trouve dans sklearn.inspection ; il fonctionne avec n’importe quel modèle entraîné.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajouter une variable de bruit', 'explanation' => 'Une colonne aléatoire, sans lien avec l’espèce, sert de témoin : une bonne mesure d’importance doit la placer près de zéro.', 'line_start' => 8, 'line_end' => 15],
                        ['title' => 'Entraîner la forêt', 'explanation' => 'La forêt de 300 arbres est entraînée sur 70 % des fleurs ; son attribut feature_importances_ contient l’importance d’impureté.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Mesurer par permutation', 'explanation' => 'Chaque variable du test est mélangée 20 fois ; on mesure à chaque fois la baisse d’exactitude par rapport au score de référence.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Comparer les deux importances', 'explanation' => 'Le tableau met côte à côte importance d’impureté, importance moyenne par permutation et son écart-type, triés par permutation. L’exactitude du test rappelle la qualité du modèle.', 'line_start' => 22, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'n_repeats', 'role' => 'Nombre de mélanges de chaque variable.', 'effect_if_increased' => 'Une moyenne plus stable et un écart-type plus fiable, au prix de plus de prédictions.', 'starting_value' => '10 à 30'],
                        ['name' => 'scoring', 'role' => 'Métrique dont on mesure la baisse.', 'effect_if_increased' => '"roc_auc" ou "f1" mesurent la dépendance du modèle sous un autre angle.', 'starting_value' => '"accuracy"'],
                        ['name' => 'random_state', 'role' => 'Graine des mélanges et de la forêt.', 'effect_if_increased' => 'Une autre valeur change légèrement les importances ; l’écart-type en donne l’ordre de grandeur.', 'starting_value' => '42'],
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Des importances d’impureté plus stables, avec un calcul plus long.', 'starting_value' => '300'],
                        ['name' => 'n_jobs', 'role' => 'Nombre de cœurs utilisés.', 'effect_if_increased' => 'Accélère les calculs ; 1 garde une exécution simple.', 'starting_value' => '1'],
                    ],
                ],
                [
                    'slug' => 'r-randomforest',
                    'language' => 'r',
                    'libraries' => ['randomForest'],
                    'target_versions' => ['R 4.5.2', 'randomForest 4.7-1.2'],
                    'tested_versions' => ['R 4.5.2', 'randomForest 4.7-1.2'],
                    'sample_output' => <<<'OUTPUT'
             permutation impurete
Petal.Width        0.303   39.579
Petal.Length       0.291   39.230
Sepal.Length       0.044   12.950
Sepal.Width        0.017    4.725
bruit              0.003    2.784
Erreur OOB : 0.04
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(randomForest))

set.seed(42) # Rendre le bruit et la forêt reproductibles.
donnees <- iris
donnees$bruit <- rnorm(nrow(donnees)) # Variable sans aucun lien avec l'espèce.

foret <- randomForest(Species ~ ., data = donnees, ntree = 300, importance = TRUE)
permutation <- importance(foret, type = 1, scale = FALSE) # Baisse d'exactitude OOB.
impurete <- importance(foret, type = 2)                   # Baisse moyenne de Gini.

tableau <- data.frame(permutation = permutation[, 1], impurete = impurete[, 1])
print(round(tableau[order(-tableau$permutation), ], 3))
cat("Erreur OOB :", round(foret$err.rate[300, "OOB"], 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Ajouter une variable de bruit', 'explanation' => 'rnorm crée une colonne aléatoire sans lien avec l’espèce, qui sert de témoin pour juger les mesures d’importance.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Entraîner la forêt', 'explanation' => 'importance = TRUE demande à randomForest de calculer l’importance par permutation sur les observations hors sac de chaque arbre.', 'line_start' => 7, 'line_end' => 7],
                        ['title' => 'Extraire les deux importances', 'explanation' => 'type = 1 renvoie la baisse moyenne d’exactitude quand la variable est permutée (scale = FALSE la garde en unité d’exactitude) ; type = 2 renvoie la baisse moyenne de l’indice de Gini.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Comparer et situer', 'explanation' => 'Le tableau trie les variables par importance de permutation. L’erreur OOB finale rappelle la qualité du modèle dont on interprète les importances.', 'line_start' => 11, 'line_end' => 13],
                    ],
                    'parameters' => [
                        ['name' => 'importance', 'role' => 'Active le calcul de l’importance par permutation pendant l’entraînement.', 'effect_if_increased' => 'FALSE ne fournit que l’importance de Gini.', 'starting_value' => 'TRUE'],
                        ['name' => 'type', 'role' => 'Mesure renvoyée par importance().', 'effect_if_increased' => '1 : baisse d’exactitude par permutation ; 2 : baisse d’impureté de Gini.', 'starting_value' => '1'],
                        ['name' => 'scale', 'role' => 'Divise l’importance par permutation par son erreur-type.', 'effect_if_increased' => 'TRUE donne un score sans unité, moins facile à lire ; FALSE garde la baisse d’exactitude.', 'starting_value' => 'FALSE'],
                        ['name' => 'ntree', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Des importances plus stables, avec un calcul plus long.', 'starting_value' => '300'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['separation-entrainement-test', 'validation-croisee', 'suivante'],
        ['regression-logistique', 'matrice-confusion-metriques', 'suivante'],
        ['matrice-confusion-metriques', 'courbe-roc-auc', 'suivante'],
        ['matrice-confusion-metriques', 'donnees-desequilibrees', 'suivante'],
        ['courbe-roc-auc', 'matrice-confusion-metriques', 'precedente'],
        ['courbe-roc-auc', 'donnees-desequilibrees', 'suivante'],
        ['metriques-regression', 'regression-lineaire-multiple', 'precedente'],
        ['metriques-regression', 'validation-croisee', 'suivante'],
        ['validation-croisee', 'separation-entrainement-test', 'precedente'],
        ['validation-croisee', 'recherche-hyperparametres', 'suivante'],
        ['validation-croisee', 'courbes-apprentissage', 'suivante'],
        ['recherche-hyperparametres', 'validation-croisee', 'precedente'],
        ['recherche-hyperparametres', 'courbes-apprentissage', 'alternative'],
        ['courbes-apprentissage', 'validation-croisee', 'precedente'],
        ['courbes-apprentissage', 'recherche-hyperparametres', 'suivante'],
        ['random-forest', 'importance-variables-permutation', 'suivante'],
        ['importance-variables-permutation', 'random-forest', 'precedente'],
        ['importance-variables-permutation', 'selection-variables', 'alternative'],
    ],
];
