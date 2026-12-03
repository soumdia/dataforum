<?php

// Lot 65 : diagnostic des modèles et rédaction des résultats.

$partie = 'Partie 11 : Évaluation, validation, optimisation et interprétabilité';

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'fuite-donnees',
            'title' => 'Fuite de données (data leakage) : la repérer et l’éviter',
            'level' => 'intermediaire',
            'summary' => 'Comprendre comment une information du jeu de test ou de la réponse se glisse dans l’entraînement, la mesurer chiffres à l’appui et l’éviter avec un pipeline.',
            'principle' => 'Il y a fuite de données (data leakage) quand le modèle utilise, pendant l’entraînement ou l’évaluation, une information qu’il n’aura pas au moment de prédire pour de vrai. Le score obtenu est alors trop beau et s’effondre en production. La fuite la plus courante est une étape de préparation (mise à l’échelle, imputation, sélection de variables) apprise sur tout le jeu avant la validation croisée : les plis de validation ont déjà « vu » cette étape. La plus brutale est une variable qui contient la réponse, par exemple un code saisi après le diagnostic. D’autres sources fréquentes : utiliser le futur pour prédire le passé dans une série temporelle, des doublons ou plusieurs lignes d’une même personne de part et d’autre du découpage, un encodage de la cible (target encoding) calculé sur toutes les lignes. Le remède général est de mettre toutes les étapes apprises dans un pipeline, réajusté sur la seule partie entraînement de chaque pli, et de se demander pour chaque variable : « la connaîtrai-je au moment de la prédiction ? ».',
            'when_to_use' => [
                'Votre score de validation croisée est nettement meilleur que ce que vous observez sur de nouvelles données.',
                'Vous faites une sélection de variables, une imputation ou une mise à l’échelle avant d’évaluer un modèle.',
                'Vos données contiennent des dates, des identifiants de personnes ou des variables saisies après l’événement à prédire.',
            ],
            'when_to_avoid' => [
                'Une étape sans apprentissage (logarithme d’une colonne, extraction du mois d’une date) peut être faite avant le découpage : elle ne regarde pas les autres lignes.',
                'Vous cherchez à corriger un surapprentissage ordinaire : c’est un autre problème, traité par la régularisation et les courbes d’apprentissage.',
                'Le jeu de test a été tiré, mis de côté et jamais utilisé avant l’évaluation finale : il n’y a pas lieu de soupçonner une fuite côté test.',
            ],
            'result_reading' => 'Les 2000 variables sont du pur bruit et la cible n’a aucun lien avec elles : aucun modèle honnête ne peut dépasser le hasard (0,5). Pourtant, en Python, choisir les 20 variables les plus liées à la cible sur tout le jeu puis valider donne une exactitude de 0,84 ; en R, 0,83. C’est la fuite : la sélection a regardé les plis de validation. Avec la sélection refaite dans chaque pli, l’exactitude retombe à 0,41 en Python et 0,51 en R, des valeurs proches du hasard (les écarts à 0,5 viennent du petit nombre de lignes). Une variable dérivée de la cible donne 1,0 dans les deux langages : un score parfait doit toujours faire soupçonner ce type de variable.',
            'report_sentence' => null,
            'common_errors' => [
                'Appeler fit_transform (StandardScaler, SimpleImputer, SelectKBest) sur tout le jeu avant train_test_split ou cross_val_score.',
                'Garder une variable connue seulement après l’événement (date de sortie, montant remboursé, code de traitement).',
                'Mélanger au hasard des données temporelles : le modèle apprend avec des observations postérieures à celles qu’il prédit.',
                'Laisser plusieurs lignes d’un même patient ou client à la fois dans l’entraînement et dans le test, au lieu d’un découpage par groupes.',
                'Choisir les hyperparamètres sur le jeu de test puis rapporter le score de ce même test.',
            ],
            'program_part' => $partie,
            'visualization' => 'pipeline',
            'taxonomies' => ['domaine-evaluation', 'etape-evaluer', 'etape-preparer', 'outil-scikit-learn', 'outil-numpy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Avec fuite (sélection avant la validation) : 0.84
Sans fuite (sélection dans le pipeline)    : 0.41
Avec une variable dérivée de la cible      : 1.0
Hasard attendu                             : 0.5
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from sklearn.feature_selection import SelectKBest, f_classif
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import StratifiedKFold, cross_val_score
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

rng = np.random.default_rng(42)
X = rng.normal(size=(100, 2000))  # 2000 variables de pur bruit.
y = np.repeat([0, 1], 50)  # Une cible sans aucun lien avec X.
plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)

# Version avec fuite : les 20 variables sont choisies sur TOUT le jeu, plis de validation compris.
X_choisi = SelectKBest(f_classif, k=20).fit_transform(X, y)
fuite = cross_val_score(LogisticRegression(max_iter=1000), X_choisi, y, cv=plis)
print("Avec fuite (sélection avant la validation) :", round(fuite.mean(), 3))

# Version correcte : la sélection est refaite dans chaque pli, sur l'entraînement seulement.
pipeline = make_pipeline(StandardScaler(), SelectKBest(f_classif, k=20),
                         LogisticRegression(max_iter=1000))
correct = cross_val_score(pipeline, X, y, cv=plis)
print("Sans fuite (sélection dans le pipeline)    :", round(correct.mean(), 3))

# Variable qui contient la réponse : un code saisi après le diagnostic.
X_cible = np.column_stack([X[:, :5], y + rng.normal(scale=0.1, size=100)])
avec_code = cross_val_score(LogisticRegression(max_iter=1000), X_cible, y, cv=plis)
print("Avec une variable dérivée de la cible      :", round(avec_code.mean(), 3))
print("Hasard attendu                             :", 0.5)
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'SelectKBest garde les k variables les plus liées à la cible (test F d’analyse de variance avec f_classif). make_pipeline enchaîne les étapes ; cross_val_score évalue par validation croisée.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Fabriquer des données sans signal', 'explanation' => '100 lignes et 2000 colonnes tirées au hasard, et une cible moitié 0, moitié 1. Par construction, rien ne permet de prédire y : le bon score attendu est 0,5. Les plis sont stratifiés et mélangés avec une graine fixe.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Provoquer la fuite', 'explanation' => 'La sélection est faite une seule fois sur les 100 lignes. Parmi 2000 variables de bruit, certaines sont liées à y par hasard, y compris sur les lignes qui serviront de validation. Le modèle semble alors prédire correctement.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Version correcte avec un pipeline', 'explanation' => 'La mise à l’échelle et la sélection sont placées dans le pipeline. cross_val_score réajuste tout le pipeline sur les 80 lignes d’entraînement de chaque pli : les 20 lignes de validation n’influencent jamais le choix des variables.', 'line_start' => 18, 'line_end' => 22],
                        ['title' => 'Fuite par une variable de la cible', 'explanation' => 'On ajoute une colonne égale à y plus un petit bruit, comme un code saisi après le diagnostic. Le modèle l’utilise et atteint un score parfait, qui ne se reproduira jamais sur de nouveaux cas.', 'line_start' => 24, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de variables gardées par SelectKBest.', 'effect_if_increased' => 'Dans la version avec fuite, plus de variables chanceuses et un score encore plus gonflé ; dans le pipeline, aucun effet sur l’honnêteté du score.', 'starting_value' => '20'],
                        ['name' => 'score_func', 'role' => 'Statistique qui classe les variables (ici f_classif, passé en premier argument).', 'effect_if_increased' => 'mutual_info_classif détecte aussi des liens non linéaires, mais la fuite est la même si elle est appliquée sur tout le jeu.', 'starting_value' => 'f_classif'],
                        ['name' => 'n_splits', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Des plis de validation plus petits et des scores plus variables d’un pli à l’autre.', 'starting_value' => '5'],
                        ['name' => 'shuffle', 'role' => 'Mélange les lignes avant de former les plis.', 'effect_if_increased' => 'Pour des données temporelles, il faut au contraire ne pas mélanger et utiliser TimeSeriesSplit.', 'starting_value' => 'True'],
                        ['name' => 'scale', 'role' => 'Écart-type du bruit ajouté à la variable dérivée de la cible.', 'effect_if_increased' => 'Une fuite plus bruitée reste dangereuse : le score baisse un peu mais reste très au-dessus du hasard.', 'starting_value' => '0.1'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Avec fuite (sélection avant la validation) : 0.83
Sans fuite (sélection dans chaque pli)     : 0.51
Avec une variable dérivée de la cible      : 1
OUTPUT,
                    'code' => <<<'R'
set.seed(42)
X <- matrix(rnorm(100 * 2000), nrow = 100) # 2000 variables de pur bruit.
y <- rep(c(0, 1), each = 50)               # Une cible sans lien avec X.
plis <- sample(rep(1:5, length.out = 100))  # Numéro de pli de chaque ligne.

choisir <- function(X, y, k = 20) {         # Les k variables les plus corrélées à y.
  order(abs(cor(X, y)), decreasing = TRUE)[1:k]
}
evaluer <- function(X, y, colonnes_fixes = NULL) {
  scores <- sapply(1:5, function(p) {
    train <- plis != p
    colonnes <- if (is.null(colonnes_fixes)) choisir(X[train, ], y[train]) else colonnes_fixes
    entr <- data.frame(y = y[train], X[train, colonnes, drop = FALSE])
    test <- data.frame(X[!train, colonnes, drop = FALSE])
    modele <- suppressWarnings(glm(y ~ ., data = entr, family = binomial()))
    prob <- predict(modele, newdata = test, type = "response")
    mean((prob >= 0.5) == y[!train])
  })
  round(mean(scores), 3)
}
cat("Avec fuite (sélection avant la validation) :", evaluer(X, y, choisir(X, y)), "\n")
cat("Sans fuite (sélection dans chaque pli)     :", evaluer(X, y), "\n")
X_code <- cbind(X[, 1:5], y + rnorm(100, sd = 0.1)) # Variable dérivée de la cible.
cat("Avec une variable dérivée de la cible      :", evaluer(X_code, y, 1:6), "\n")
R,
                    'explanations' => [
                        ['title' => 'Fabriquer des données sans signal', 'explanation' => 'Une matrice de 100 lignes et 2000 colonnes de bruit, une cible moitié 0, moitié 1, et un numéro de pli tiré au hasard pour chaque ligne.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Écrire la sélection', 'explanation' => 'choisir calcule la corrélation de chaque colonne avec y et renvoie les numéros des 20 plus fortes en valeur absolue.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Évaluer pli par pli', 'explanation' => 'Pour chaque pli, evaluer choisit les colonnes sur la seule partie entraînement (sauf si on lui impose une liste), ajuste une régression logistique avec glm, puis mesure l’exactitude sur le pli mis de côté. suppressWarnings masque les avertissements de glm, fréquents avec 20 variables pour 80 lignes.', 'line_start' => 9, 'line_end' => 20],
                        ['title' => 'Comparer fuite et version correcte', 'explanation' => 'Avec choisir(X, y) passé de l’extérieur, la sélection a vu toutes les lignes : c’est la fuite. Sans liste imposée, la sélection est refaite dans chaque pli. La dernière ligne ajoute une variable dérivée de la cible.', 'line_start' => 21, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de variables gardées par la fonction choisir.', 'effect_if_increased' => 'Plus de variables chanceuses dans la version avec fuite ; glm devient aussi plus instable.', 'starting_value' => '20'],
                        ['name' => 'colonnes_fixes', 'role' => 'Colonnes imposées de l’extérieur au lieu d’être choisies dans chaque pli.', 'effect_if_increased' => 'Les fournir après une sélection sur tout le jeu reproduit exactement la fuite.', 'starting_value' => 'NULL (sélection dans chaque pli)'],
                        ['name' => 'length.out', 'role' => 'Longueur du vecteur des numéros de pli, égale au nombre de lignes.', 'effect_if_increased' => 'Doit rester égale au nombre de lignes pour que chaque ligne ait un pli.', 'starting_value' => '100'],
                        ['name' => 'sd', 'role' => 'Écart-type du bruit ajouté à la variable dérivée de la cible.', 'effect_if_increased' => 'La fuite reste visible tant que le bruit est petit devant l’écart entre 0 et 1.', 'starting_value' => '0.1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'calibration-probabilites',
            'title' => 'Calibration des probabilités',
            'level' => 'avance',
            'summary' => 'Vérifier qu’une probabilité annoncée de 70 % correspond bien à 70 % de cas observés, avec la courbe de calibration et le score de Brier, puis corriger avec Platt ou la régression isotonique.',
            'principle' => 'Un classifieur est bien calibré si, parmi les cas auxquels il donne une probabilité de 0,7, environ 70 % appartiennent vraiment à la classe positive. Pour le vérifier, on range les prédictions en tranches (0 à 0,1, 0,1 à 0,2, etc.) et on compare dans chaque tranche la probabilité moyenne prédite à la fréquence observée : c’est la courbe de calibration (reliability diagram), qui doit suivre la diagonale. Le score de Brier, moyenne de (probabilité − réalité)², résume à la fois la calibration et la séparation des classes : plus il est bas, mieux c’est. Certains modèles sont mal calibrés par nature : Naive Bayes et le boosting sont souvent trop sûrs d’eux, les forêts aléatoires et les SVM trop prudents. La calibration de Platt ajuste une régression logistique sur le score du modèle ; la calibration isotonique ajuste une fonction croissante en escalier, plus souple mais qui demande plus de données. Dans les deux cas, la correction doit être apprise sur des données qui n’ont pas servi à entraîner le modèle. Elle ne change presque pas l’ordre des scores, donc l’AUC.',
            'when_to_use' => [
                'Les probabilités sont utilisées telles quelles : calcul d’un risque, d’un coût attendu, d’une prime, ou affichage « 80 % de chances » à un utilisateur.',
                'Vous comparez ou combinez des modèles dont les scores ne sont pas sur la même échelle.',
                'Vous choisissez un seuil de décision à partir de coûts et voulez que la probabilité ait un sens.',
            ],
            'when_to_avoid' => [
                'Seul le classement des individus compte (cibler les 10 % les plus à risque) : l’AUC suffit et la calibration ne la change guère.',
                'Vous avez peu de données : la calibration isotonique surapprend avec quelques centaines d’observations ; préférez Platt ou rien.',
                'La population de production diffère de celle d’entraînement (autre prévalence) : il faut recalibrer sur des données récentes, pas sur l’ancien jeu.',
            ],
            'result_reading' => 'En Python, Naive Bayes sépare bien les classes (AUC 0,904) mais ses probabilités sont mauvaises : l’écart moyen entre probabilité prédite et fréquence observée vaut 0,186 par tranche, et le score de Brier 0,157. La calibration de Platt réduit l’écart à 0,113 (Brier 0,138) ; la calibration isotonique le ramène à 0,021 (Brier 0,125) et ses points suivent la diagonale sur le graphique. L’AUC ne bouge presque pas (0,903 à 0,904) : la calibration corrige l’échelle, pas le classement. En R, le tableau des tranches montre l’excès de confiance : quand Naive Bayes annonce en moyenne 0,024, la fréquence observée est 0,184 ; quand il annonce 0,855, elle n’est que de 0,627. La recalibration de Platt fait passer le Brier de 0,197 à 0,175 ; sa pente de 0,349, bien inférieure à 1, confirme qu’il faut fortement « adoucir » les scores bruts.',
            'report_sentence' => 'Après calibration isotonique apprise par validation croisée à 5 plis, le score de Brier passe de [0,157] à [0,125] sur le jeu de test et l’écart moyen par tranche entre probabilité prédite et fréquence observée de [0,186] à [0,021], pour une AUC inchangée ([0,903]).',
            'common_errors' => [
                'Apprendre la calibration sur les mêmes données que le modèle : la correction est alors trop optimiste. Utilisez cv dans CalibratedClassifierCV ou un jeu de calibration séparé.',
                'Juger la calibration avec l’AUC, qui ne mesure que l’ordre des scores.',
                'Tracer une courbe de calibration avec trop de tranches pour peu de données : chaque point repose sur quelques cas et la courbe zigzague.',
                'Utiliser la calibration isotonique sur un petit échantillon, ce qui produit des marches arbitraires.',
                'Oublier que rééquilibrer les classes (sur-échantillonnage, class_weight) décale les probabilités : il faut recalibrer ensuite.',
            ],
            'program_part' => $partie,
            'visualization' => null,
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-matplotlib', 'outil-e1071', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'scikit-learn', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
Modèle              Brier    AUC  Écart moyen par tranche
Naive Bayes brut   0.157  0.904  0.186
Platt (sigmoid)    0.138  0.904  0.113
Isotonique         0.125  0.903  0.021
Proportion de classe 1 dans le test : 0.5
OUTPUT,
                    'figure' => 'calibration-probabilites-py.png',
                    'figure_alt' => 'Courbes de calibration de trois modèles : la courbe de Naive Bayes brut s’écarte nettement de la diagonale (trop haut pour les faibles probabilités, trop bas pour les fortes), celle de Platt s’en rapproche partiellement et celle de la calibration isotonique suit presque la diagonale.',
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
from sklearn.calibration import CalibratedClassifierCV, calibration_curve
from sklearn.datasets import make_classification
from sklearn.metrics import brier_score_loss, roc_auc_score
from sklearn.model_selection import train_test_split
from sklearn.naive_bayes import GaussianNB

# Variables redondantes : Naive Bayes les croit indépendantes et devient trop sûr de lui.
X, y = make_classification(n_samples=10000, n_features=20, n_informative=3,
                           n_redundant=10, random_state=42)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.5, stratify=y, random_state=42)

modeles = {
    "Naive Bayes brut": GaussianNB(),
    "Platt (sigmoid)": CalibratedClassifierCV(GaussianNB(), method="sigmoid", cv=5),
    "Isotonique": CalibratedClassifierCV(GaussianNB(), method="isotonic", cv=5),
}
plt.figure(figsize=(6.5, 5))
plt.plot([0, 1], [0, 1], linestyle="--", color="#64748b", label="Calibration parfaite")
print("Modèle              Brier    AUC  Écart moyen par tranche")
for (nom, modele), couleur in zip(modeles.items(), ["#c2410c", "#6366f1", "#047857"]):
    proba = modele.fit(X_train, y_train).predict_proba(X_test)[:, 1]
    observe, predit = calibration_curve(y_test, proba, n_bins=10, strategy="uniform")
    ecart = np.mean(np.abs(predit - observe))  # Distance moyenne à la diagonale.
    print(f"{nom:18s} {brier_score_loss(y_test, proba):.3f}  {roc_auc_score(y_test, proba):.3f}  {ecart:.3f}")
    plt.plot(predit, observe, marker="o", color=couleur, label=nom)
print("Proportion de classe 1 dans le test :", round(y_test.mean(), 3))
plt.xlabel("Probabilité prédite (moyenne de la tranche)")
plt.ylabel("Fréquence observée de la classe 1")
plt.title("La calibration isotonique ramène les points sur la diagonale")
plt.legend()
plt.savefig("calibration-probabilites-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'calibration_curve calcule les points de la courbe de calibration ; CalibratedClassifierCV enveloppe un modèle pour corriger ses probabilités ; brier_score_loss calcule le score de Brier.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Créer un cas mal calibré', 'explanation' => 'make_classification génère 10 000 observations dont 10 variables redondantes (combinaisons des variables utiles). Naive Bayes suppose les variables indépendantes : il compte plusieurs fois la même information et pousse ses probabilités vers 0 ou 1. La moitié des données est gardée pour le test.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Définir trois versions du modèle', 'explanation' => 'Le modèle brut, puis deux versions calibrées. Avec cv=5, CalibratedClassifierCV entraîne Naive Bayes sur 4 plis et apprend la correction sur le cinquième, cinq fois : la correction n’est jamais apprise sur les données du modèle.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Mesurer la calibration', 'explanation' => 'Pour chaque version, on prédit des probabilités sur le test. calibration_curve les range en 10 tranches de largeur 0,1 et renvoie la fréquence observée et la probabilité moyenne de chaque tranche. L’écart moyen à la diagonale, le score de Brier et l’AUC sont affichés.', 'line_start' => 21, 'line_end' => 30],
                        ['title' => 'Finaliser le graphique', 'explanation' => 'Titres d’axes, titre qui dit la conclusion, légende, puis enregistrement de l’image. La diagonale grise représente une calibration parfaite.', 'line_start' => 31, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Type de correction de CalibratedClassifierCV.', 'effect_if_increased' => '"isotonic" est plus souple que "sigmoid" (Platt) mais surapprend sur de petits jeux.', 'starting_value' => '"sigmoid" sous 1000 observations, "isotonic" au-delà'],
                        ['name' => 'cv', 'role' => 'Nombre de plis utilisés pour apprendre la correction sans réutiliser les données d’entraînement du modèle.', 'effect_if_increased' => 'Plus de plis : des corrections apprises sur plus de données, mais plus de calculs.', 'starting_value' => '5'],
                        ['name' => 'n_bins', 'role' => 'Nombre de tranches de la courbe de calibration.', 'effect_if_increased' => 'Une courbe plus détaillée mais plus bruitée, chaque tranche contenant moins de cas.', 'starting_value' => '10'],
                        ['name' => 'strategy', 'role' => 'Façon de former les tranches.', 'effect_if_increased' => '"quantile" forme des tranches de même effectif, utile quand les probabilités sont concentrées près de 0 ou 1.', 'starting_value' => '"uniform"'],
                        ['name' => 'n_redundant', 'role' => 'Nombre de variables redondantes générées.', 'effect_if_increased' => 'Naive Bayes devient encore plus trop sûr de lui, la calibration brute se dégrade.', 'starting_value' => '10'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'tested_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'sample_output' => <<<'OUTPUT'
Brier brut  : 0.197
Brier Platt : 0.175
Coefficients de Platt : 0.011 0.349
          predit observe
[0,0.1]    0.024   0.184
(0.1,0.2]  0.148   0.338
(0.2,0.3]  0.247   0.349
(0.3,0.4]  0.347   0.458
(0.4,0.5]  0.455   0.529
(0.5,0.6]  0.544   0.542
(0.6,0.7]  0.656   0.600
(0.7,0.8]  0.754   0.515
(0.8,0.9]  0.855   0.627
(0.9,1]    0.975   0.862
OUTPUT,
                    'figure' => 'calibration-probabilites-r.png',
                    'figure_alt' => 'Courbes de calibration avant et après recalibration de Platt : les points de Naive Bayes brut forment une courbe trop plate par rapport à la diagonale, tandis que les points recalibrés suivent de près la diagonale.',
                    'code' => <<<'R'
suppressPackageStartupMessages(library(e1071))
set.seed(42)
n <- 6000
x1 <- rnorm(n)
donnees <- data.frame(x1 = x1, x2 = x1 + rnorm(n, sd = 0.3), x3 = x1 + rnorm(n, sd = 0.3),
                      y = factor(rbinom(n, 1, plogis(1.5 * x1)))) # x2 et x3 répètent x1.
role <- rep(c("train", "calib", "test"), each = 2000)  # Trois parts de 2000 lignes.

modele <- naiveBayes(y ~ ., data = donnees[role == "train", ])
proba <- function(part) predict(modele, donnees[role == part, ], type = "raw")[, "1"]
p_calib <- pmin(pmax(proba("calib"), 1e-6), 1 - 1e-6)  # Éviter 0 et 1 exacts.
p_test <- pmin(pmax(proba("test"), 1e-6), 1 - 1e-6)
y_calib <- as.numeric(donnees$y[role == "calib"] == "1")
y_test <- as.numeric(donnees$y[role == "test"] == "1")

# Recalibration logistique (Platt) : une régression logistique sur le logit du score.
platt <- glm(y_calib ~ qlogis(p_calib), family = binomial())
p_platt <- predict(platt, newdata = data.frame(p_calib = p_test), type = "response")

tranches <- function(p) {                 # Fréquence observée par tranche de 0,1.
  t <- cut(p, breaks = seq(0, 1, 0.1), include.lowest = TRUE)
  data.frame(predit = tapply(p, t, mean), observe = tapply(y_test, t, mean))
}
brut <- tranches(p_test); recal <- tranches(p_platt)
cat("Brier brut  :", round(mean((p_test - y_test)^2), 3), "\n")
cat("Brier Platt :", round(mean((p_platt - y_test)^2), 3), "\n")
cat("Coefficients de Platt :", round(coef(platt), 3), "\n")
print(round(brut, 3))

png("calibration-probabilites-r.png", width = 770, height = 495, res = 110)
plot(c(0, 1), c(0, 1), type = "l", lty = 2, col = "#64748b",
     xlab = "Probabilité prédite (moyenne de la tranche)", ylab = "Fréquence observée",
     main = "La recalibration de Platt corrige l'excès de confiance")
lines(brut$predit, brut$observe, type = "b", pch = 19, col = "#c2410c")
lines(recal$predit, recal$observe, type = "b", pch = 19, col = "#0891b2")
legend("topleft", legend = c("Naive Bayes brut", "Après Platt"),
       col = c("#c2410c", "#0891b2"), pch = 19, bty = "n")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Simuler des données', 'explanation' => 'La vraie probabilité ne dépend que de x1 (fonction logistique). x2 et x3 sont des copies bruitées de x1 : Naive Bayes, qui les croit indépendantes, compte trois fois la même information. Les 6000 lignes sont réparties en trois parts : entraînement, calibration, test.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Obtenir les probabilités brutes', 'explanation' => 'naiveBayes (package e1071) est entraîné sur la première part. predict avec type = "raw" renvoie les probabilités ; on garde celle de la classe 1, bornée loin de 0 et 1 pour pouvoir en prendre le logit.', 'line_start' => 9, 'line_end' => 14],
                        ['title' => 'Recalibrer avec Platt', 'explanation' => 'Une régression logistique apprend, sur la part de calibration seulement, à transformer le logit du score brut (qlogis) en probabilité corrigée. On l’applique ensuite aux scores du test.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Calculer les tranches et le Brier', 'explanation' => 'cut range les probabilités en tranches de 0,1 ; tapply calcule dans chaque tranche la probabilité moyenne et la fréquence observée. Le score de Brier est la moyenne des carrés des écarts entre probabilité et réalité (0 ou 1).', 'line_start' => 20, 'line_end' => 28],
                        ['title' => 'Tracer les deux courbes', 'explanation' => 'La diagonale en pointillés représente une calibration parfaite ; les deux courbes montrent les tranches avant et après correction.', 'line_start' => 30, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'type = "raw"', 'role' => 'Demande à predict des probabilités plutôt que des classes.', 'effect_if_increased' => '"class" renverrait directement 0 ou 1, inutilisables pour la calibration.', 'starting_value' => '"raw"'],
                        ['name' => 'breaks', 'role' => 'Limites des tranches de la courbe de calibration.', 'effect_if_increased' => 'Des tranches plus fines donnent plus de points mais chacun plus bruité.', 'starting_value' => 'seq(0, 1, 0.1)'],
                        ['name' => 'qlogis', 'role' => 'Transforme la probabilité en logit, l’échelle sur laquelle Platt ajuste une droite.', 'effect_if_increased' => 'Sans cette transformation, la correction serait moins adaptée aux probabilités extrêmes.', 'starting_value' => 'qlogis(p_calib)'],
                        ['name' => 'part de calibration', 'role' => 'Lignes réservées à l’apprentissage de la correction, distinctes de l’entraînement et du test.', 'effect_if_increased' => 'Une part plus grande rend la correction plus stable, au prix de moins de données pour le modèle.', 'starting_value' => '2000 lignes (un tiers)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'diagnostic-surapprentissage',
            'title' => 'Diagnostic : mon modèle surapprend',
            'level' => 'intermediaire',
            'summary' => 'Partir du symptôme (score d’entraînement bien meilleur que le score de test), confirmer le surapprentissage et tester les remèdes chiffres à l’appui.',
            'principle' => 'Le surapprentissage (overfitting) se produit quand un modèle apprend les particularités et le bruit de ses données d’entraînement au lieu de la tendance générale. Le symptôme est un grand écart entre le score d’entraînement, très élevé, et le score de test, nettement plus bas. Pour confirmer, on fait varier la complexité du modèle (profondeur d’un arbre, nombre de voisins, force de régularisation) : tant que la complexité augmente, le score d’entraînement monte toujours, alors que le score de test plafonne puis redescend. Les remèdes sont de quatre familles : limiter la complexité (profondeur maximale, effectif minimal par feuille, régularisation), moyenner plusieurs modèles (forêt aléatoire), apporter plus de données, et choisir les réglages par validation croisée plutôt qu’au jugé. On compare chaque remède sur le même jeu de test et on garde celui qui améliore le score de test, pas celui d’entraînement.',
            'when_to_use' => [
                'Votre modèle obtient presque 100 % sur l’entraînement et beaucoup moins sur le test.',
                'Vous utilisez un modèle très flexible (arbre sans limite, boosting avec beaucoup d’itérations, réseau de neurones) sur un petit jeu de données.',
                'Votre score varie beaucoup d’un découpage à l’autre ou d’un pli de validation croisée à l’autre.',
            ],
            'when_to_avoid' => [
                'Les deux scores sont bas et proches : c’est du sous-apprentissage, il faut au contraire un modèle plus riche ou de meilleures variables.',
                'Le score de test est meilleur que celui d’entraînement ou parfait : soupçonnez d’abord une fuite de données ou un test trop petit.',
                'Le test vient d’une autre période ou population : l’écart peut venir d’un changement de distribution, pas du modèle.',
            ],
            'result_reading' => 'En Python, l’arbre sans limite obtient R² = 1,000 sur ses 1000 logements d’entraînement mais 0,375 sur le test : il a appris chaque logement par cœur. La courbe selon la profondeur confirme le diagnostic : le R² d’entraînement monte de 0,472 (profondeur 2) à 1,000 (profondeur 20), tandis que le R² de test culmine vers 0,514 (profondeur 4) puis redescend à 0,386. Les remèdes se comparent sur le test : profondeur 4 (0,514), au moins 20 logements par feuille (0,567), forêt de 200 arbres (0,709) et surtout 10 000 lignes d’entraînement (0,735, avec un écart train/test réduit à 0,07). La validation croisée sur l’entraînement donne 0,586 en moyenne, de 0,536 à 0,669 selon le pli. En R, les chiffres sont très proches : 1,000 contre 0,398 pour l’arbre complet, puis 0,557 avec 20 logements par feuille, 0,722 avec la forêt et 0,740 avec 10 000 lignes.',
            'report_sentence' => 'L’arbre de régression non contraint présentait un net surapprentissage (R² de [1,000] en entraînement contre [0,375] en test) ; une forêt aléatoire de [200] arbres réduit l’écart et atteint un R² de test de [0,709].',
            'common_errors' => [
                'Choisir le remède qui améliore le score d’entraînement : seul le score de test ou de validation compte.',
                'Régler la profondeur ou la régularisation en regardant le jeu de test, qui n’est alors plus un test indépendant.',
                'Conclure au surapprentissage sur un seul découpage avec un petit test, sans validation croisée.',
                'Confondre surapprentissage et fuite de données : une fuite donne un bon score de test, le surapprentissage un mauvais.',
                'Oublier que plus de données est souvent le remède le plus efficace, avant de complexifier le réglage.',
            ],
            'program_part' => $partie,
            'visualization' => 'decision-tree',
            'taxonomies' => ['domaine-evaluation', 'objectif-regression', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-rpart', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
1. Symptôme, arbre sans limite : R² train = 1.000 | R² test = 0.375
2. Confirmation selon la profondeur :
   profondeur  2 : R² train = 0.472 | R² test = 0.439
   profondeur  4 : R² train = 0.646 | R² test = 0.514
   profondeur  6 : R² train = 0.796 | R² test = 0.508
   profondeur  8 : R² train = 0.906 | R² test = 0.467
   profondeur 12 : R² train = 0.988 | R² test = 0.377
   profondeur 20 : R² train = 1.000 | R² test = 0.386
3. Remèdes :
   profondeur 4          : R² train = 0.646 | R² test = 0.514
   feuilles >= 20        : R² train = 0.714 | R² test = 0.567
   forêt de 200 arbres   : R² train = 0.863 | R² test = 0.709
   10 000 lignes (arbre) : R² train = 0.803 | R² test = 0.735
4. Validation croisée (feuilles >= 20) : [0.536 0.578 0.669 0.594 0.554] | moyenne 0.586
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.ensemble import RandomForestRegressor
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.tree import DecisionTreeRegressor

donnees = pd.read_csv("logements_californie.csv").sample(n=12000, random_state=42)
X = donnees.drop(columns="valeur_mediane")
y = donnees["valeur_mediane"]
X_reste, X_test, y_reste, y_test = train_test_split(X, y, test_size=2000, random_state=42)
X_train, y_train = X_reste.iloc[:1000], y_reste.iloc[:1000]  # Petit jeu d'entraînement.

def scores(modele, Xa=X_train, ya=y_train):
    modele.fit(Xa, ya)
    return f"R² train = {modele.score(Xa, ya):.3f} | R² test = {modele.score(X_test, y_test):.3f}"

print("1. Symptôme, arbre sans limite :", scores(DecisionTreeRegressor(random_state=42)))
print("2. Confirmation selon la profondeur :")
for profondeur in [2, 4, 6, 8, 12, 20]:
    arbre = DecisionTreeRegressor(max_depth=profondeur, random_state=42)
    print(f"   profondeur {profondeur:2d} :", scores(arbre))
print("3. Remèdes :")
print("   profondeur 4          :", scores(DecisionTreeRegressor(max_depth=4, random_state=42)))
print("   feuilles >= 20        :", scores(DecisionTreeRegressor(min_samples_leaf=20, random_state=42)))
foret = RandomForestRegressor(n_estimators=200, min_samples_leaf=5, random_state=42, n_jobs=1)
print("   forêt de 200 arbres   :", scores(foret))
arbre_20 = DecisionTreeRegressor(min_samples_leaf=20, random_state=42)
print("   10 000 lignes (arbre) :", scores(arbre_20, X_reste, y_reste))
cv = cross_val_score(arbre_20, X_train, y_train, cv=5, scoring="r2")
print("4. Validation croisée (feuilles >= 20) :", cv.round(3), "| moyenne", round(cv.mean(), 3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'Un arbre de régression (DecisionTreeRegressor), très sujet au surapprentissage, et une forêt aléatoire pour comparaison.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Préparer un petit entraînement et un test fixe', 'explanation' => '12 000 logements sont tirés du fichier. 2000 forment le test ; parmi les 10 000 restants, seuls les 1000 premiers servent d’entraînement, pour reproduire la situation fréquente d’un petit jeu. Les 10 000 serviront à tester le remède « plus de données ».', 'line_start' => 6, 'line_end' => 10],
                        ['title' => 'Mesurer l’écart train/test', 'explanation' => 'La fonction scores entraîne un modèle et affiche son R² sur l’entraînement et sur le même test. C’est la mesure de base du diagnostic.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Constater le symptôme et le confirmer', 'explanation' => 'L’arbre sans limite donne le symptôme. La boucle fait varier la profondeur : si le R² d’entraînement continue de monter pendant que celui du test baisse, le surapprentissage est confirmé.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Tester les remèdes', 'explanation' => 'On compare sur le même test : limiter la profondeur, imposer au moins 20 logements par feuille, moyenner 200 arbres dans une forêt, puis entraîner l’arbre contraint sur 10 000 lignes au lieu de 1000.', 'line_start' => 21, 'line_end' => 27],
                        ['title' => 'Vérifier par validation croisée', 'explanation' => 'cross_val_score évalue le réglage retenu sur 5 plis de l’entraînement, sans toucher au test. La dispersion entre plis montre l’incertitude d’un seul découpage.', 'line_start' => 28, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'max_depth', 'role' => 'Profondeur maximale de l’arbre.', 'effect_if_increased' => 'Plus de questions successives : le score d’entraînement monte, le surapprentissage aussi.', 'starting_value' => '3 à 6, puis réglé par validation croisée'],
                        ['name' => 'min_samples_leaf', 'role' => 'Nombre minimal d’observations dans chaque feuille.', 'effect_if_increased' => 'Un arbre plus lisse, moins sensible aux cas isolés ; trop grand, il sous-apprend.', 'starting_value' => '20'],
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres moyennés par la forêt.', 'effect_if_increased' => 'Une prédiction plus stable ; au-delà de quelques centaines, le gain devient faible.', 'starting_value' => '200'],
                        ['name' => 'test_size', 'role' => 'Nombre de logements réservés au test.', 'effect_if_increased' => 'Un test plus grand donne un R² de test plus fiable.', 'starting_value' => '2000'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Une estimation plus fine, au prix de plus d’entraînements.', 'starting_value' => '5'],
                    ],
                ],
                [
                    'slug' => 'r-rpart',
                    'language' => 'r',
                    'libraries' => ['rpart', 'randomForest'],
                    'target_versions' => ['R 4.5.2', 'rpart 4.1.24', 'randomForest 4.7-1.2'],
                    'tested_versions' => ['R 4.5.2', 'rpart 4.1.24', 'randomForest 4.7-1.2'],
                    'sample_output' => <<<'OUTPUT'
1. Symptôme, arbre sans limite : R2 train = 1.000 | R2 test = 0.398
2. Confirmation selon la profondeur :
   profondeur  2 : R2 train = 0.495 | R2 test = 0.415
   profondeur  4 : R2 train = 0.655 | R2 test = 0.507
   profondeur  6 : R2 train = 0.780 | R2 test = 0.476
   profondeur  8 : R2 train = 0.894 | R2 test = 0.447
   profondeur 12 : R2 train = 0.986 | R2 test = 0.404
   profondeur 20 : R2 train = 1.000 | R2 test = 0.398
3. Remèdes :
   profondeur 4          : R2 train = 0.652 | R2 test = 0.504
   feuilles >= 20        : R2 train = 0.694 | R2 test = 0.557
   élagage cp = 0.005    : R2 train = 0.714 | R2 test = 0.515
   forêt de 200 arbres   : R2 train = 0.944 | R2 test = 0.722
   10 000 lignes (arbre) : R2 train = 0.795 | R2 test = 0.740
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(rpart))
suppressPackageStartupMessages(library(randomForest))

donnees <- read.csv("logements_californie.csv")
set.seed(42)
lignes <- sample(nrow(donnees), 12000)
test <- donnees[lignes[1:2000], ]
reste <- donnees[lignes[2001:12000], ]   # 10 000 lignes disponibles.
train <- reste[1:1000, ]                 # Petit jeu d'entraînement.

r2 <- function(modele, d) {
  1 - sum((d$valeur_mediane - predict(modele, d))^2) / sum((d$valeur_mediane - mean(d$valeur_mediane))^2)
}
scores <- function(modele, d_train = train) {
  sprintf("R2 train = %.3f | R2 test = %.3f", r2(modele, d_train), r2(modele, test))
}
arbre <- function(d = train, ...) {
  rpart(valeur_mediane ~ ., data = d, control = rpart.control(xval = 0, ...))
}
cat("1. Symptôme, arbre sans limite :", scores(arbre(cp = 0, minsplit = 2, minbucket = 1)), "\n")
cat("2. Confirmation selon la profondeur :\n")
for (profondeur in c(2, 4, 6, 8, 12, 20)) {
  cat(sprintf("   profondeur %2d : %s\n", profondeur,
              scores(arbre(cp = 0, minsplit = 2, minbucket = 1, maxdepth = profondeur))))
}
cat("3. Remèdes :\n")
cat("   profondeur 4          :", scores(arbre(cp = 0, maxdepth = 4)), "\n")
cat("   feuilles >= 20        :", scores(arbre(cp = 0, minbucket = 20)), "\n")
cat("   élagage cp = 0.005    :", scores(arbre(cp = 0.005)), "\n")
set.seed(42)
foret <- randomForest(valeur_mediane ~ ., data = train, ntree = 200, nodesize = 5)
cat("   forêt de 200 arbres   :", scores(foret), "\n")
cat("   10 000 lignes (arbre) :", scores(arbre(reste, cp = 0, minbucket = 20), reste), "\n")
R,
                    'explanations' => [
                        ['title' => 'Charger et découper', 'explanation' => '12 000 logements sont tirés au hasard : 2000 pour le test, 10 000 en réserve, dont les 1000 premiers forment un petit jeu d’entraînement.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Écrire les mesures', 'explanation' => 'r2 calcule le coefficient de détermination d’un modèle sur un tableau ; scores l’affiche pour l’entraînement et pour le test. arbre ajuste un rpart avec les réglages passés par « ... » ; xval = 0 désactive la validation croisée interne de rpart, inutile ici.', 'line_start' => 11, 'line_end' => 19],
                        ['title' => 'Symptôme et confirmation', 'explanation' => 'cp = 0, minsplit = 2 et minbucket = 1 suppriment toutes les limites : l’arbre peut isoler chaque logement. La boucle limite ensuite la profondeur avec maxdepth pour suivre les deux R².', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Tester les remèdes', 'explanation' => 'Profondeur limitée, effectif minimal par feuille, élagage par le paramètre de complexité cp, forêt aléatoire de 200 arbres, puis 10 000 lignes d’entraînement. Tous sont jugés sur le même test.', 'line_start' => 26, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'cp', 'role' => 'Paramètre de complexité : une coupure n’est gardée que si elle améliore l’ajustement d’au moins cette fraction.', 'effect_if_increased' => 'Un arbre plus petit (élagage plus fort) ; 0 laisse l’arbre grandir sans limite.', 'starting_value' => '0.01 (défaut), réglé avec printcp'],
                        ['name' => 'maxdepth', 'role' => 'Profondeur maximale de l’arbre (30 au plus dans rpart).', 'effect_if_increased' => 'Plus de surapprentissage au-delà de la profondeur optimale.', 'starting_value' => '4 à 6'],
                        ['name' => 'minbucket', 'role' => 'Nombre minimal de logements dans une feuille.', 'effect_if_increased' => 'Un arbre plus lisse et plus robuste ; trop grand, il sous-apprend.', 'starting_value' => '20'],
                        ['name' => 'minsplit', 'role' => 'Nombre minimal de logements dans un nœud pour tenter une coupure.', 'effect_if_increased' => 'Moins de coupures possibles, donc moins de surapprentissage.', 'starting_value' => '20 (défaut)'],
                        ['name' => 'ntree', 'role' => 'Nombre d’arbres de la forêt.', 'effect_if_increased' => 'Une prédiction plus stable, pour un calcul plus long.', 'starting_value' => '200'],
                        ['name' => 'nodesize', 'role' => 'Taille minimale des feuilles dans la forêt.', 'effect_if_increased' => 'Des arbres plus simples, un peu moins de variance.', 'starting_value' => '5 en régression'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'diagnostic-score-trop-beau',
            'title' => 'Diagnostic : mon score est parfait, c’est suspect',
            'level' => 'intermediaire',
            'summary' => 'Quand un modèle atteint 100 % (ou presque), passer en revue les causes habituelles : fuite de la cible, doublons, classe majoritaire et test trop petit.',
            'principle' => 'Sur des données réelles, un score parfait est rarement une bonne nouvelle : il signale presque toujours un problème d’évaluation. Quatre causes reviennent sans cesse. La fuite de la cible : une variable contient la réponse, directement ou parce qu’elle est connue seulement après l’événement. Les doublons : les mêmes individus (ou des copies) sont à la fois dans l’entraînement et dans le test, si bien que le modèle reconnaît des cas déjà vus. Le déséquilibre : si 98 % des cas sont négatifs, prédire toujours « négatif » donne 98 % d’exactitude sans rien apprendre. Le test trop petit : sur 10 observations, un score de 100 % peut arriver par chance. Pour chaque cause, il existe une vérification simple : regarder l’importance des variables et leur date de collecte, compter les lignes du test présentes dans l’entraînement, comparer à un modèle naïf et à l’exactitude équilibrée, refaire l’évaluation par validation croisée.',
            'when_to_use' => [
                'Votre exactitude, AUC ou R² est de 1,0 ou très proche, surtout sur un problème réputé difficile.',
                'Le score de test est meilleur que le score d’entraînement ou que ceux publiés sur des données comparables.',
                'Les résultats se dégradent fortement dès que le modèle est appliqué à de nouvelles données.',
            ],
            'when_to_avoid' => [
                'Le problème est réellement facile et bien connu (par exemple séparer setosa des autres iris) : un score parfait est alors plausible.',
                'Le score est modeste et l’écart avec l’entraînement est grand : c’est plutôt un surapprentissage.',
                'Les données sont simulées sans bruit : un score parfait est attendu par construction.',
            ],
            'result_reading' => 'En Python, avec deux mesures peu informatives, l’exactitude honnête d’un 1 plus proche voisin vaut 0,702. Ajouter une variable « traitement » qui dépend du diagnostic la fait passer à 1,0 : c’est la fuite de la cible. Tripler chaque patiente (1138 lignes dupliquées) la fait monter à 0,959, parce que les copies d’une même patiente se retrouvent des deux côtés du découpage. Sur une classe rare à 2 %, un modèle qui prédit toujours la classe majoritaire obtient 0,981 d’exactitude mais 0,5 d’exactitude équilibrée, soit le hasard. Enfin, sur 20 tests de 10 lignes, l’exactitude va de 0,4 à 1,0, et un tirage atteint 100 % par simple chance ; la validation croisée donne 0,657 avec un écart-type de 0,092. En R, les mêmes causes donnent 0,62 en référence, 1 avec la fuite, 0,965 avec les doublons, 0,98 contre 0,5 pour la classe rare, et des tests de 10 lignes entre 0,4 et 0,8.',
            'report_sentence' => null,
            'common_errors' => [
                'Se réjouir d’un score parfait au lieu de chercher l’erreur d’évaluation.',
                'Supprimer les doublons après le découpage au lieu de le faire avant, ou ignorer les lignes multiples d’une même personne (utilisez un découpage par groupes).',
                'Rapporter l’exactitude sur des classes déséquilibrées sans la comparer à la classe majoritaire ni donner l’exactitude équilibrée.',
                'Conclure sur un test de quelques dizaines de lignes sans intervalle de confiance ni validation croisée.',
                'Garder une variable très prédictive sans vérifier quand elle est connue dans le processus réel.',
            ],
            'program_part' => $partie,
            'visualization' => 'imbalance',
            'taxonomies' => ['domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Référence honnête                 : 0.702
Cause 1, fuite de la cible        : 1.0
Cause 2, doublons train/test      : 0.959
  lignes dupliquées : 1138
Cause 3, exactitude classe rare   : 0.981 | exactitude équilibrée : 0.5
Cause 4, test de 10 lignes (20 tirages) : min 0.4 max 1.0 | tirages à 100 % : 1
  validation croisée 10 plis : 0.657 +/- 0.092
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.dummy import DummyClassifier
from sklearn.metrics import balanced_accuracy_score
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.neighbors import KNeighborsClassifier

donnees = pd.read_csv("cancer_sein.csv")
y = (donnees["diagnostic"] == "maligne").astype(int)
X = donnees[["mean_texture", "mean_smoothness"]]  # Deux mesures peu informatives.
rng = np.random.default_rng(42)

def exactitude(X, y, taille=0.3, graine=42):
    X_tr, X_te, y_tr, y_te = train_test_split(X, y, test_size=taille, stratify=y, random_state=graine)
    return round(KNeighborsClassifier(n_neighbors=1).fit(X_tr, y_tr).score(X_te, y_te), 3)

print("Référence honnête                 :", exactitude(X, y))
# Cause 1 : une variable connue seulement après le diagnostic (code de traitement).
X_fuite = X.assign(traitement=y * 10 + rng.normal(size=len(y)))
print("Cause 1, fuite de la cible        :", exactitude(X_fuite, y))
# Cause 2 : chaque patiente apparaît trois fois (fusion mal faite) : copies dans train ET test.
print("Cause 2, doublons train/test      :", exactitude(pd.concat([X] * 3), pd.concat([y] * 3)))
print("  lignes dupliquées :", pd.concat([X] * 3).duplicated().sum())
# Cause 3 : classe rare (2 %) et modèle qui prédit toujours la classe majoritaire.
y_rare = (rng.random(5000) < 0.02).astype(int)
X_rare = rng.normal(size=(5000, 3))
naif = DummyClassifier(strategy="most_frequent").fit(X_rare, y_rare)
print("Cause 3, exactitude classe rare   :", round(naif.score(X_rare, y_rare), 3),
      "| exactitude équilibrée :", balanced_accuracy_score(y_rare, naif.predict(X_rare)))
# Cause 4 : un test de 10 observations ; on répète le tirage pour voir la dispersion.
petits = [exactitude(X, y, taille=10, graine=g) for g in range(20)]
print("Cause 4, test de 10 lignes (20 tirages) : min", min(petits), "max", max(petits),
      "| tirages à 100 % :", sum(s == 1.0 for s in petits))
cv = cross_val_score(KNeighborsClassifier(n_neighbors=1), X, y, cv=10)
print("  validation croisée 10 plis :", round(cv.mean(), 3), "+/-", round(cv.std(), 3))
PY,
                    'explanations' => [
                        ['title' => 'Préparer un cas difficile', 'explanation' => 'On ne garde que deux mesures peu liées au diagnostic, pour que le score honnête soit modeste. La fonction exactitude découpe (30 % de test, stratifié), entraîne un 1 plus proche voisin et renvoie l’exactitude sur le test.', 'line_start' => 1, 'line_end' => 17],
                        ['title' => 'Cause 1 : fuite de la cible', 'explanation' => 'La variable traitement vaut environ 10 pour les tumeurs malignes et 0 pour les bénignes : elle n’existe qu’une fois le diagnostic posé. Le modèle s’appuie dessus et devient parfait.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Cause 2 : doublons', 'explanation' => 'pd.concat([X] * 3) empile trois copies du tableau, comme après une jointure mal faite. Une patiente du test a presque toujours une copie dans l’entraînement, que le plus proche voisin retrouve. duplicated compte les lignes en double : c’est la vérification à faire.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Cause 3 : classe majoritaire', 'explanation' => 'Une cible positive dans 2 % des cas et un DummyClassifier qui prédit toujours 0 : l’exactitude est excellente, l’exactitude équilibrée (moyenne des rappels de chaque classe) révèle qu’il ne détecte rien.', 'line_start' => 24, 'line_end' => 29],
                        ['title' => 'Cause 4 : test trop petit', 'explanation' => 'On répète 20 fois un découpage avec seulement 10 lignes de test. Le minimum, le maximum et le nombre de scores parfaits montrent la part de chance ; la validation croisée à 10 plis donne une estimation plus stable avec son écart-type.', 'line_start' => 30, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins consultés par le classifieur.', 'effect_if_increased' => 'Avec plus de voisins, les doublons gonflent un peu moins le score, mais la fuite reste.', 'starting_value' => '1 (pour rendre les effets visibles)'],
                        ['name' => 'test_size', 'role' => 'Taille du test, en fraction (0.3) ou en nombre de lignes (10).', 'effect_if_increased' => 'Un test plus grand donne un score plus stable et moins de scores parfaits par chance.', 'starting_value' => '0.2 à 0.3'],
                        ['name' => 'strategy', 'role' => 'Règle du modèle naïf DummyClassifier.', 'effect_if_increased' => '"stratified" prédit au hasard selon les proportions ; "most_frequent" donne la référence de la classe majoritaire.', 'starting_value' => '"most_frequent"'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Chaque observation est testée une fois ; plus de plis, plus d’entraînements.', 'starting_value' => '10'],
                    ],
                ],
                [
                    'slug' => 'r-class',
                    'language' => 'r',
                    'libraries' => ['class'],
                    'target_versions' => ['R 4.5.2', 'class 7.3-23'],
                    'tested_versions' => ['R 4.5.2', 'class 7.3-23'],
                    'sample_output' => <<<'OUTPUT'
Référence honnête            : 0.62
Cause 1, fuite de la cible   : 1
Cause 2, doublons train/test : 0.965
  lignes dupliquées : 1138
Cause 3, exactitude classe rare : 0.98 | exactitude équilibrée : 0.5
Cause 4, test de 10 lignes (20 tirages) : min 0.4 max 0.8 | tirages à 100 % : 0
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(class))
donnees <- read.csv("cancer_sein.csv")
y <- factor(donnees$diagnostic)
X <- donnees[, c("mean_texture", "mean_smoothness")]  # Deux mesures peu informatives.

exactitude <- function(X, y, n_test = round(0.3 * nrow(X)), graine = 42) {
  set.seed(graine)
  test <- sample(nrow(X), n_test)
  predit <- knn(X[-test, , drop = FALSE], X[test, , drop = FALSE], y[-test], k = 1)
  round(mean(predit == y[test]), 3)
}
cat("Référence honnête            :", exactitude(X, y), "\n")
set.seed(1)
X_fuite <- cbind(X, traitement = (y == "maligne") * 10 + rnorm(nrow(X))) # Connue après le diagnostic.
cat("Cause 1, fuite de la cible   :", exactitude(X_fuite, y), "\n")
X_triple <- rbind(X, X, X); y_triple <- factor(rep(as.character(y), 3))
cat("Cause 2, doublons train/test :", exactitude(X_triple, y_triple), "\n")
cat("  lignes dupliquées :", sum(duplicated(X_triple)), "\n")
set.seed(42)
y_rare <- factor(ifelse(runif(5000) < 0.02, "rare", "courant"))
predit_naif <- factor(rep("courant", 5000), levels = levels(y_rare)) # Toujours la classe majoritaire.
rappels <- tapply(predit_naif == y_rare, y_rare, mean)
cat("Cause 3, exactitude classe rare :", round(mean(predit_naif == y_rare), 3),
    "| exactitude équilibrée :", round(mean(rappels), 3), "\n")
petits <- sapply(1:20, function(g) exactitude(X, y, n_test = 10, graine = g))
cat("Cause 4, test de 10 lignes (20 tirages) : min", min(petits), "max", max(petits),
    "| tirages à 100 % :", sum(petits == 1), "\n")
R,
                    'explanations' => [
                        ['title' => 'Préparer un cas difficile', 'explanation' => 'Deux mesures peu informatives et une fonction qui tire un test au hasard (30 % des lignes par défaut), classe chaque ligne du test d’après son plus proche voisin (knn du package class) et renvoie l’exactitude.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Fuite et doublons', 'explanation' => 'traitement est construit à partir du diagnostic : le score devient parfait. rbind(X, X, X) triple chaque patiente ; duplicated compte les lignes répétées, la vérification à faire sur vos propres données.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'Classe majoritaire', 'explanation' => 'Une classe rare à 2 % et une prédiction toujours « courant ». tapply calcule le rappel de chaque classe ; leur moyenne est l’exactitude équilibrée, qui vaut 0,5 pour un modèle qui ne détecte rien.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Test trop petit', 'explanation' => 'sapply répète 20 fois l’évaluation avec un test de 10 lignes et une graine différente : l’écart entre minimum et maximum montre l’instabilité d’un si petit test.', 'line_start' => 25, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de voisins utilisés par knn.', 'effect_if_increased' => 'Un vote entre plusieurs voisins atténue l’effet des doublons sans le supprimer.', 'starting_value' => '1 (pour rendre les effets visibles)'],
                        ['name' => 'n_test', 'role' => 'Nombre de lignes du test.', 'effect_if_increased' => 'Un test plus grand rend le score plus stable.', 'starting_value' => '30 % des lignes'],
                        ['name' => 'graine', 'role' => 'Graine du tirage du test (et des égalités dans knn).', 'effect_if_increased' => 'Changer de graine change le test ; avec 10 lignes, le score varie fortement.', 'starting_value' => '42'],
                        ['name' => 'levels', 'role' => 'Modalités du facteur des prédictions naïves.', 'effect_if_increased' => 'Sans levels, la classe rare, jamais prédite, disparaîtrait des comparaisons.', 'starting_value' => 'levels(y_rare)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'diagnostic-residus-non-normaux',
            'title' => 'Diagnostic : mes résidus ne sont pas normaux',
            'level' => 'intermediaire',
            'summary' => 'Repérer des résidus asymétriques dans une régression, comprendre ce que cela change vraiment (les intervalles, pas les prédictions) et choisir un remède.',
            'principle' => 'Dans une régression linéaire, les résidus sont les écarts entre valeurs observées et prédites. L’hypothèse de normalité des résidus sert surtout à justifier les intervalles de confiance et les tests (valeurs p) classiques, en particulier sur de petits échantillons. Elle n’est pas nécessaire pour que les coefficients soient sans biais ni pour que les prédictions moyennes soient bonnes. Avec quelques centaines d’observations, le théorème central limite rend les intervalles des coefficients assez robustes ; le vrai danger vient plus souvent d’une variance non constante (hétéroscédasticité) ou de valeurs extrêmes qui accompagnent l’asymétrie. Les remèdes, du plus simple au plus complet : transformer la cible (logarithme pour une variable positive asymétrique), utiliser des erreurs standard robustes (HC3), estimer les intervalles par bootstrap, ou choisir un modèle adapté à la nature de la cible (GLM Gamma, régression quantile, modèle pour données censurées).',
            'when_to_use' => [
                'Le graphique quantile-quantile (QQ-plot) des résidus s’écarte nettement de la droite, ou l’histogramme des résidus est asymétrique.',
                'Vous devez rapporter des intervalles de confiance ou des valeurs p pour les coefficients.',
                'La cible est positive et asymétrique (prix, revenus, durées) ou plafonnée.',
            ],
            'when_to_avoid' => [
                'Vous ne cherchez qu’à prédire et évaluez le modèle sur un jeu de test : la normalité des résidus importe peu.',
                'Le test de Shapiro-Wilk est significatif sur un très grand échantillon alors que le QQ-plot est presque droit : l’écart est sans conséquence pratique.',
                'Le problème principal est une relation non linéaire ou une variable oubliée : corrigez d’abord la forme du modèle, les résidus suivront.',
            ],
            'result_reading' => 'En Python, sur 500 logements, les résidus ont une asymétrie de 0,476 et le test de Shapiro-Wilk rejette la normalité (p = 9,68e-08) ; 24 logements sont plafonnés à 5 (500 000 dollars), ce qui tronque la cible. La pente du revenu médian vaut 0,3919. Son intervalle classique va de 0,3603 à 0,4236 ; l’intervalle robuste HC3 (0,347 à 0,4369) et le bootstrap (0,352 à 0,439) sont plus larges d’environ 40 % : l’intervalle classique était trop optimiste, surtout à cause d’une variance non constante. La conclusion (effet positif net) ne change pas. Le logarithme de la cible réduit l’asymétrie (−0,42) sans rendre les résidus normaux (p = 3,84e-05) ; il donne un effet lisible : +1 de revenu médian (10 000 dollars) s’accompagne de +19,7 % de valeur. En R, sur un autre échantillon, l’asymétrie passe de 0,735 à −0,199 avec le logarithme, et le test de Shapiro n’est plus significatif (p = 0,079) ; l’intervalle classique de la pente (0,4028 à 0,4702) s’élargit de même en HC3 (0,3923 à 0,4806) et en bootstrap (0,3961 à 0,4812).',
            'report_sentence' => 'Les résidus du modèle linéaire étant asymétriques (asymétrie [0,476], Shapiro-Wilk p < 0,001), nous rapportons des intervalles robustes : la pente du revenu médian est de [0,392] (IC à 95 % HC3 : [0,347] à [0,437] ; bootstrap percentile : [0,352] à [0,439]).',
            'common_errors' => [
                'Tester la normalité de la variable cible au lieu de celle des résidus.',
                'Croire que des résidus non normaux rendent les prédictions fausses : ils touchent surtout les intervalles et les tests.',
                'Se fier au seul test de Shapiro-Wilk : sur un grand échantillon il rejette des écarts négligeables ; regardez aussi le QQ-plot.',
                'Transformer la cible en logarithme puis interpréter les coefficients comme sur l’échelle d’origine (ils deviennent des effets en pourcentage).',
                'Ignorer une cible plafonnée ou censurée, qui crée des résidus asymétriques qu’aucune transformation ne corrige complètement.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-evaluer', 'etape-interpreter', 'outil-statsmodels', 'outil-scipy', 'outil-car', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'pandas', 'statsmodels', 'SciPy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
1. Symptôme
   asymétrie des résidus  : 0.476
   Shapiro-Wilk p         : 9.68e-08
   valeurs plafonnées à 5 : 24
2. Intervalle à 95 % de la pente de revenu_median
   pente estimée          : 0.3919
   classique (normalité)  : [0.3603, 0.4236]
   robuste HC3            : [0.347, 0.4369]
   bootstrap percentile   : [0.352, 0.439]
3. Remède sur la cible : log(valeur_mediane)
   asymétrie des résidus  : -0.42
   Shapiro-Wilk p         : 3.84e-05
   +1 de revenu médian    : 19.7 % de valeur
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf
from scipy import stats

donnees = pd.read_csv("logements_californie.csv").sample(n=500, random_state=42)
formule = "valeur_mediane ~ revenu_median + age_median_logement + occupants_moyens"
modele = smf.ols(formule, data=donnees).fit()
print("1. Symptôme")
print("   asymétrie des résidus  :", round(stats.skew(modele.resid), 3))
print("   Shapiro-Wilk p         :", f"{stats.shapiro(modele.resid).pvalue:.2e}")
print("   valeurs plafonnées à 5 :", (donnees["valeur_mediane"] >= 5).sum())

print("2. Intervalle à 95 % de la pente de revenu_median")
print("   pente estimée          :", round(modele.params["revenu_median"], 4))
print("   classique (normalité)  :", modele.conf_int().loc["revenu_median"].round(4).tolist())
robuste = smf.ols(formule, data=donnees).fit(cov_type="HC3")  # Erreurs standard robustes.
print("   robuste HC3            :", robuste.conf_int().loc["revenu_median"].round(4).tolist())
X, y = modele.model.exog, modele.model.endog
rng = np.random.default_rng(42)
pentes = []
for _ in range(2000):  # Bootstrap : on tire 500 logements avec remise et on réestime.
    i = rng.integers(0, len(y), len(y))
    pentes.append(np.linalg.lstsq(X[i], y[i], rcond=None)[0][1])
print("   bootstrap percentile   :", np.percentile(pentes, [2.5, 97.5]).round(4).tolist())

print("3. Remède sur la cible : log(valeur_mediane)")
modele_log = smf.ols(formule.replace("valeur_mediane", "np.log(valeur_mediane)"), data=donnees).fit()
print("   asymétrie des résidus  :", round(stats.skew(modele_log.resid), 3))
print("   Shapiro-Wilk p         :", f"{stats.shapiro(modele_log.resid).pvalue:.2e}")
effet = 100 * (np.exp(modele_log.params["revenu_median"]) - 1)  # Effet en pourcentage.
print("   +1 de revenu médian    :", round(effet, 1), "% de valeur")
PY,
                    'explanations' => [
                        ['title' => 'Ajuster la régression', 'explanation' => 'Un échantillon fixe de 500 logements ; la valeur médiane (en centaines de milliers de dollars) est expliquée par le revenu médian, l’âge des logements et le nombre d’occupants.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Constater le symptôme', 'explanation' => 'stats.skew mesure l’asymétrie des résidus (0 pour une loi normale) et stats.shapiro teste leur normalité. On compte aussi les logements plafonnés à 5, une cause concrète d’asymétrie.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Comparer trois intervalles', 'explanation' => 'conf_int donne l’intervalle classique, qui suppose des résidus normaux et de variance constante. cov_type="HC3" recalcule les erreurs standard sans ces hypothèses.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Intervalle par bootstrap', 'explanation' => 'On tire 2000 fois 500 logements avec remise, on réestime la régression par moindres carrés (lstsq, sur la matrice du modèle) et on garde la pente du revenu (colonne 1, après la constante). Les centiles 2,5 et 97,5 forment l’intervalle.', 'line_start' => 19, 'line_end' => 25],
                        ['title' => 'Transformer la cible', 'explanation' => 'La même formule avec np.log(valeur_mediane) : on regarde si l’asymétrie diminue, puis on traduit la pente en pourcentage avec exp(pente) − 1.', 'line_start' => 27, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'cov_type', 'role' => 'Méthode de calcul des erreurs standard dans fit.', 'effect_if_increased' => '"HC3" est robuste à une variance non constante ; "HC0" est moins prudent sur de petits échantillons.', 'starting_value' => '"nonrobust" (défaut), "HC3" en cas de doute'],
                        ['name' => 'range(2000)', 'role' => 'Nombre de rééchantillonnages bootstrap.', 'effect_if_increased' => 'Des bornes plus stables ; 1000 à 5000 suffisent pour un intervalle à 95 %.', 'starting_value' => '2000'],
                        ['name' => 'n', 'role' => 'Taille de l’échantillon tiré du fichier.', 'effect_if_increased' => 'Avec plus de données, Shapiro-Wilk rejette des écarts de plus en plus petits, alors que les intervalles classiques deviennent plus fiables.', 'starting_value' => '500'],
                        ['name' => 'np.log', 'role' => 'Transformation de la cible dans la formule.', 'effect_if_increased' => 'np.sqrt corrige une asymétrie plus modérée ; la cible doit être strictement positive pour le logarithme.', 'starting_value' => 'np.log'],
                    ],
                ],
                [
                    'slug' => 'r-lm-car-boot',
                    'language' => 'r',
                    'libraries' => ['car', 'lmtest', 'boot'],
                    'target_versions' => ['R 4.5.2', 'car 3.1.3', 'lmtest 0.9-40', 'boot 1.3-32'],
                    'tested_versions' => ['R 4.5.2', 'car 3.1.3', 'lmtest 0.9-40', 'boot 1.3-32'],
                    'sample_output' => <<<'OUTPUT'
1. Symptôme
   asymétrie des résidus  : 0.735
   Shapiro-Wilk p         : 1.32e-09
   valeurs plafonnées à 5 : 24
2. Intervalle à 95 % de la pente de revenu_median
   pente estimée          : 0.4365
   classique (normalité)  : 0.4028 0.4702
   robuste HC3            : 0.3923 0.4806
   bootstrap percentile   : 0.3961 0.4812
3. Remède sur la cible : log(valeur_mediane)
   asymétrie des résidus  : -0.199
   Shapiro-Wilk p         : 0.079
   +1 de revenu médian    : 21.9 % de valeur
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(car))
suppressPackageStartupMessages(library(lmtest))
suppressPackageStartupMessages(library(boot))

set.seed(42)
donnees <- read.csv("logements_californie.csv")
donnees <- donnees[sample(nrow(donnees), 500), ]
formule <- valeur_mediane ~ revenu_median + age_median_logement + occupants_moyens
modele <- lm(formule, data = donnees)
asymetrie <- function(e) mean((e - mean(e))^3) / sd(e)^3
cat("1. Symptôme\n")
cat("   asymétrie des résidus  :", round(asymetrie(residuals(modele)), 3), "\n")
cat("   Shapiro-Wilk p         :", format(shapiro.test(residuals(modele))$p.value, digits = 3), "\n")
cat("   valeurs plafonnées à 5 :", sum(donnees$valeur_mediane >= 5), "\n")

cat("2. Intervalle à 95 % de la pente de revenu_median\n")
cat("   pente estimée          :", round(coef(modele)["revenu_median"], 4), "\n")
cat("   classique (normalité)  :", round(confint(modele)["revenu_median", ], 4), "\n")
robuste <- coefci(modele, vcov. = hccm(modele, type = "hc3")) # Erreurs standard robustes.
cat("   robuste HC3            :", round(robuste["revenu_median", ], 4), "\n")
pente <- function(d, i) coef(lm(formule, data = d[i, ]))["revenu_median"]
set.seed(42)
reechant <- boot(donnees, pente, R = 2000)  # 2000 rééchantillonnages avec remise.
cat("   bootstrap percentile   :", round(boot.ci(reechant, type = "perc")$percent[4:5], 4), "\n")

cat("3. Remède sur la cible : log(valeur_mediane)\n")
modele_log <- lm(log(valeur_mediane) ~ revenu_median + age_median_logement + occupants_moyens, data = donnees)
cat("   asymétrie des résidus  :", round(asymetrie(residuals(modele_log)), 3), "\n")
cat("   Shapiro-Wilk p         :", format(shapiro.test(residuals(modele_log))$p.value, digits = 3), "\n")
cat("   +1 de revenu médian    :", round(100 * (exp(coef(modele_log)["revenu_median"]) - 1), 1), "% de valeur\n")
R,
                    'explanations' => [
                        ['title' => 'Charger les packages et ajuster', 'explanation' => 'car fournit hccm (matrice de covariance robuste), lmtest fournit coefci (intervalles avec une covariance choisie) et boot le bootstrap. lm ajuste la régression sur 500 logements tirés avec une graine fixe.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Constater le symptôme', 'explanation' => 'La fonction asymetrie calcule le coefficient d’asymétrie des résidus ; shapiro.test teste leur normalité ; on compte les valeurs plafonnées.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Intervalle classique et robuste', 'explanation' => 'confint suppose des résidus normaux et de variance constante. coefci avec vcov. = hccm(modele, type = "hc3") utilise des erreurs standard robustes.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Intervalle par bootstrap', 'explanation' => 'La fonction pente réestime le modèle sur les lignes tirées i. boot la répète 2000 fois et boot.ci renvoie l’intervalle percentile (éléments 4 et 5 du résultat).', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Transformer la cible', 'explanation' => 'Le modèle sur log(valeur_mediane) réduit l’asymétrie ; exp(pente) − 1 traduit l’effet du revenu en pourcentage de valeur.', 'line_start' => 26, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'type', 'role' => 'Variante de la covariance robuste dans hccm.', 'effect_if_increased' => '"hc0" est la version d’origine, moins prudente ; "hc3" est recommandée sur des échantillons moyens.', 'starting_value' => '"hc3"'],
                        ['name' => 'R', 'role' => 'Nombre de rééchantillonnages dans boot.', 'effect_if_increased' => 'Des bornes plus stables, pour un calcul plus long.', 'starting_value' => '2000'],
                        ['name' => 'type = "perc"', 'role' => 'Méthode d’intervalle de boot.ci.', 'effect_if_increased' => '"bca" corrige le biais et l’asymétrie, mais demande plus de rééchantillonnages.', 'starting_value' => '"perc"'],
                        ['name' => 'digits', 'role' => 'Nombre de chiffres significatifs affichés pour la valeur p.', 'effect_if_increased' => 'Plus de décimales, sans intérêt pour la décision.', 'starting_value' => '3'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'rediger-resultats',
            'title' => 'Présenter ses résultats : rapport, mémoire ou soutenance',
            'level' => 'debutant',
            'summary' => 'Produire un tableau de résultats propre (modèles comparés, score moyen, intervalle) et une phrase de conclusion avec les vrais chiffres, puis savoir rédiger une partie résultats.',
            'principle' => 'Une partie résultats répond à la question posée, chiffres à l’appui, dans un ordre fixe : les données (combien d’observations, quelle cible, quelle proportion de chaque classe), le protocole d’évaluation (validation croisée à 10 plis, jeu de test, métrique choisie et pourquoi), un tableau qui compare les modèles à une référence naïve, puis une ou deux phrases de conclusion. Chaque score est accompagné de son incertitude (écart-type ou intervalle de confiance) et arrondi de façon cohérente, en général trois décimales pour une métrique entre 0 et 1. Les phrases types suivent le modèle « Sur N observations, évaluées par [protocole], le modèle [nom] obtient [métrique] de [valeur] (IC à 95 % : [a] à [b]), contre [valeur] pour la référence. » On termine par les limites : taille de l’échantillon, données d’une seule source, différences non significatives entre modèles. Générer le tableau et la phrase par le code évite les erreurs de recopie et permet de tout mettre à jour d’un coup.',
            'when_to_use' => [
                'Vous rédigez la partie résultats d’un rapport de projet, d’un mémoire ou d’un article.',
                'Vous préparez une diapositive de soutenance qui doit résumer la comparaison de plusieurs modèles.',
                'Vos résultats vont encore changer et vous voulez que le tableau et le texte se mettent à jour automatiquement.',
            ],
            'when_to_avoid' => [
                'Vous êtes encore en phase d’exploration : inutile de soigner la présentation de modèles qui ne sont pas stabilisés.',
                'Le public est non technique : remplacez l’intervalle de confiance par une phrase concrète (« environ 3 erreurs pour 100 tumeurs ») en gardant le tableau en annexe.',
                'Les modèles n’ont pas été évalués sur les mêmes plis ou le même test : la comparaison du tableau ne serait pas équitable.',
            ],
            'result_reading' => 'En Python, sur 569 tumeurs dont 212 malignes, la référence qui prédit toujours la classe majoritaire obtient une exactitude équilibrée de 0,500, ce qui fixe le niveau du hasard. La régression logistique atteint 0,971 (écart-type 0,027 entre les 10 plis, IC à 95 % approché : 0,952 à 0,990) et la forêt aléatoire 0,947 (0,915 à 0,978). Les deux intervalles se chevauchent largement : il serait abusif d’écrire que la régression logistique est meilleure ; on peut dire qu’elle fait au moins aussi bien, avec un modèle plus simple. La phrase générée reprend ces chiffres avec une virgule décimale. En R, avec les mêmes données mais d’autres plis, la régression logistique régularisée obtient 0,964 (0,948 à 0,981) et la forêt 0,956 (0,941 à 0,970) : même conclusion.',
            'report_sentence' => 'Sur [569] tumeurs ([212] malignes), évaluées par validation croisée stratifiée à 10 plis, la régression logistique obtient une exactitude équilibrée moyenne de [0,971] (IC à 95 % approché : [0,952] à [0,990]), contre [0,500] pour la référence ; la différence avec la forêt aléatoire ([0,947]) n’est pas significative.',
            'common_errors' => [
                'Donner un score sans dire sur quelles données, avec quel protocole et quelle métrique il a été obtenu.',
                'Omettre la référence naïve : 0,95 d’exactitude ne veut rien dire si la classe majoritaire fait déjà 0,95.',
                'Afficher des décimales incohérentes (0,9712345 dans le texte, 0,97 dans le tableau) ou recopier les chiffres à la main.',
                'Écrire « le modèle A est meilleur » quand les intervalles se chevauchent largement.',
                'Oublier les limites : petit échantillon, une seule source de données, hyperparamètres choisis sur les mêmes plis.',
            ],
            'program_part' => $partie,
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-evaluation', 'etape-interpreter', 'etape-evaluer', 'outil-scikit-learn', 'outil-pandas', 'outil-caret', 'outil-glmnet', 'outil-randomforest'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'SciPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
                                Moyenne  Écart-type  IC 95 % bas  IC 95 % haut
Modèle
Référence (classe majoritaire)    0.500       0.000        0.500         0.500
Régression logistique             0.971       0.027        0.952         0.990
Forêt aléatoire                   0.947       0.044        0.915         0.978

Sur 569 tumeurs (212 malignes), évaluées par validation croisée stratifiée à 10 plis, le
modèle « Régression logistique » obtient la meilleure exactitude équilibrée moyenne
(0,971, IC à 95 % approché : 0,952 à 0,990), contre 0,500 pour la référence.
OUTPUT,
                    'code' => <<<'PY'
import textwrap
import pandas as pd
from scipy import stats
from sklearn.dummy import DummyClassifier
from sklearn.ensemble import RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import StratifiedKFold, cross_val_score
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
donnees = pd.read_csv("cancer_sein.csv")
X = donnees.drop(columns="diagnostic")
y = (donnees["diagnostic"] == "maligne").astype(int)
plis = StratifiedKFold(n_splits=10, shuffle=True, random_state=42)  # Mêmes plis pour tous les modèles.
modeles = {
    "Référence (classe majoritaire)": DummyClassifier(strategy="most_frequent"),
    "Régression logistique": make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000)),
    "Forêt aléatoire": RandomForestClassifier(n_estimators=200, random_state=42, n_jobs=1),
}
lignes = []
for nom, modele in modeles.items():
    s = cross_val_score(modele, X, y, cv=plis, scoring="balanced_accuracy")
    marge = stats.t.ppf(0.975, len(s) - 1) * s.std(ddof=1) / len(s) ** 0.5  # IC 95 % approché.
    lignes.append({"Modèle": nom, "Moyenne": s.mean(), "Écart-type": s.std(ddof=1),
                   "IC 95 % bas": s.mean() - marge, "IC 95 % haut": s.mean() + marge})
tableau = pd.DataFrame(lignes).set_index("Modèle").round(3)
print(tableau.to_string())
tableau.to_csv("resultats_modeles.csv")  # Tableau réutilisable dans le rapport.
fr = lambda v: f"{v:.3f}".replace(".", ",")  # Virgule décimale pour un texte en français.
meilleur = tableau["Moyenne"].idxmax()
m = tableau.loc[meilleur]
phrase = (f"Sur {len(y)} tumeurs ({y.sum()} malignes), évaluées par validation croisée stratifiée "
          f"à 10 plis, le modèle « {meilleur} » obtient la meilleure exactitude équilibrée moyenne "
          f"({fr(m['Moyenne'])}, IC à 95 % approché : {fr(m['IC 95 % bas'])} à {fr(m['IC 95 % haut'])}), "
          f"contre {fr(tableau['Moyenne'].iloc[0])} pour la référence.")
print("\n" + textwrap.fill(phrase, width=90))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'textwrap coupe la phrase finale en lignes lisibles ; scipy.stats fournit la loi de Student pour l’intervalle ; le reste sert à définir et évaluer les modèles.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Fixer données et protocole', 'explanation' => 'La cible vaut 1 pour une tumeur maligne. Les mêmes 10 plis stratifiés sont utilisés pour tous les modèles : c’est la condition d’une comparaison équitable.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Choisir les modèles, dont une référence', 'explanation' => 'La référence prédit toujours la classe majoritaire : elle indique le score obtenu sans rien apprendre. On la compare à une régression logistique standardisée et à une forêt aléatoire.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Construire le tableau', 'explanation' => 'Pour chaque modèle, on calcule l’exactitude équilibrée sur les 10 plis, sa moyenne, son écart-type et un intervalle à 95 % approché (moyenne ± t × écart-type / √10). Le tableau est arrondi à trois décimales une seule fois, affiché puis enregistré en CSV pour le rapport.', 'line_start' => 19, 'line_end' => 27],
                        ['title' => 'Générer la phrase de conclusion', 'explanation' => 'Le meilleur modèle est repéré automatiquement et ses chiffres sont insérés dans une phrase type, avec une virgule décimale. Si les données changent, la phrase se met à jour sans recopie.', 'line_start' => 28, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'scoring', 'role' => 'Métrique calculée sur chaque pli.', 'effect_if_increased' => '"roc_auc" ou "f1" rapportent d’autres aspects ; dites toujours laquelle vous utilisez et pourquoi.', 'starting_value' => '"balanced_accuracy"'],
                        ['name' => 'n_splits', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Plus de scores pour l’intervalle, chacun sur un pli plus petit.', 'starting_value' => '10'],
                        ['name' => 'round(3)', 'role' => 'Nombre de décimales du tableau.', 'effect_if_increased' => 'Au-delà de trois décimales, les chiffres dépassent la précision réelle de l’estimation.', 'starting_value' => '3'],
                        ['name' => '0.975', 'role' => 'Quantile de Student utilisé pour un intervalle à 95 %.', 'effect_if_increased' => '0.995 donnerait un intervalle à 99 %, plus large.', 'starting_value' => '0.975'],
                        ['name' => 'width', 'role' => 'Largeur maximale des lignes de la phrase affichée.', 'effect_if_increased' => 'Des lignes plus longues ; sans effet sur le texte lui-même.', 'starting_value' => '90'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret', 'glmnet', 'randomForest'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1', 'glmnet 4.1-10', 'randomForest 4.7-1.2'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1', 'glmnet 4.1-10', 'randomForest 4.7-1.2'],
                    'sample_output' => <<<'OUTPUT'
                               Moyenne Ecart_type IC95_bas IC95_haut
Référence (classe majoritaire)   0.500      0.000    0.500     0.500
Régression logistique (glmnet)   0.964      0.023    0.948     0.981
Forêt aléatoire                  0.956      0.021    0.941     0.970

Sur 569 tumeurs (212 malignes), évaluées par validation croisée stratifiée à 10 plis, le
modèle « Régression logistique (glmnet) » obtient la meilleure exactitude équilibrée
moyenne (0,964, IC à 95 % approché : 0,948 à 0,981), contre 0,500 pour la référence.
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(caret))
donnees <- read.csv("cancer_sein.csv")
donnees$diagnostic <- factor(donnees$diagnostic, levels = c("maligne", "benigne"))
set.seed(42)
plis <- createFolds(donnees$diagnostic, k = 10, returnTrain = TRUE) # Mêmes plis pour tous.
controle <- trainControl(method = "cv", index = plis, classProbs = TRUE,
                         summaryFunction = twoClassSummary)
modeles <- list(
  "Référence (classe majoritaire)" = list(method = "null", grille = NULL),
  "Régression logistique (glmnet)" = list(method = "glmnet", grille = data.frame(alpha = 0, lambda = 0.05)),
  "Forêt aléatoire" = list(method = "rf", grille = data.frame(mtry = 5))
)
lignes <- lapply(names(modeles), function(nom) {
  m <- modeles[[nom]]
  set.seed(42)
  ajuste <- suppressWarnings(train(diagnostic ~ ., data = donnees, method = m$method,
                  tuneGrid = m$grille, trControl = controle, metric = "ROC",
                  preProcess = c("center", "scale")))
  s <- (ajuste$resample$Sens + ajuste$resample$Spec) / 2 # Exactitude équilibrée par pli.
  marge <- qt(0.975, length(s) - 1) * sd(s) / sqrt(length(s))
  data.frame(Moyenne = mean(s), Ecart_type = sd(s), IC95_bas = mean(s) - marge,
             IC95_haut = mean(s) + marge, row.names = nom)
})
tableau <- round(do.call(rbind, lignes), 3)
print(tableau)
write.csv(tableau, "resultats_modeles.csv")
fr <- function(v) formatC(v, format = "f", digits = 3, decimal.mark = ",") # Virgule décimale.
meilleur <- rownames(tableau)[which.max(tableau$Moyenne)]
m <- tableau[meilleur, ]
phrase <- paste0("Sur ", nrow(donnees), " tumeurs (", sum(donnees$diagnostic == "maligne"),
  " malignes), évaluées par validation croisée stratifiée à 10 plis, le modèle « ", meilleur,
  " » obtient la meilleure exactitude équilibrée moyenne (", fr(m$Moyenne), ", IC à 95 % approché : ",
  fr(m$IC95_bas), " à ", fr(m$IC95_haut), "), contre ", fr(tableau$Moyenne[1]), " pour la référence.")
writeLines(c("", strwrap(phrase, width = 90)))
R,
                    'explanations' => [
                        ['title' => 'Fixer données et plis', 'explanation' => 'La classe « maligne » est placée en premier niveau, la classe positive pour caret. createFolds crée 10 plis stratifiés, transmis à trainControl par index pour que tous les modèles soient évalués sur les mêmes plis. twoClassSummary calcule sensibilité et spécificité sur chaque pli.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Lister les modèles', 'explanation' => 'method = "null" est la référence de caret (classe majoritaire). La régression logistique est régularisée avec glmnet (alpha = 0, lambda fixé) pour rester stable avec 30 variables corrélées ; la forêt utilise randomForest avec mtry = 5.', 'line_start' => 8, 'line_end' => 12],
                        ['title' => 'Évaluer et résumer', 'explanation' => 'Pour chaque modèle, train évalue les 10 plis. L’exactitude équilibrée d’un pli est la moyenne de la sensibilité et de la spécificité. On en tire la moyenne, l’écart-type et l’intervalle à 95 % approché avec la loi de Student.', 'line_start' => 13, 'line_end' => 23],
                        ['title' => 'Tableau réutilisable', 'explanation' => 'Les lignes sont empilées, arrondies une seule fois à trois décimales, affichées et enregistrées en CSV.', 'line_start' => 24, 'line_end' => 26],
                        ['title' => 'Phrase de conclusion', 'explanation' => 'formatC écrit les nombres avec une virgule décimale ; paste0 assemble la phrase type avec les vrais chiffres et strwrap la coupe en lignes de 90 caractères.', 'line_start' => 27, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'index', 'role' => 'Lignes d’entraînement de chaque pli, imposées à trainControl.', 'effect_if_increased' => 'Sans index, chaque appel à train tirerait ses propres plis et la comparaison serait moins équitable.', 'starting_value' => 'createFolds(..., returnTrain = TRUE)'],
                        ['name' => 'summaryFunction', 'role' => 'Fonction de résumé calculée sur chaque pli.', 'effect_if_increased' => 'twoClassSummary donne ROC, Sens et Spec ; defaultSummary donnerait l’exactitude et le kappa.', 'starting_value' => 'twoClassSummary'],
                        ['name' => 'lambda', 'role' => 'Force de la régularisation de la régression logistique glmnet.', 'effect_if_increased' => 'Des coefficients plus petits, un modèle plus prudent ; trop fort, il sous-apprend.', 'starting_value' => '0.05'],
                        ['name' => 'mtry', 'role' => 'Nombre de variables tirées à chaque coupure de la forêt.', 'effect_if_increased' => 'Des arbres plus semblables entre eux ; la valeur classique est la racine du nombre de variables.', 'starting_value' => '5 (environ racine de 30)'],
                        ['name' => 'digits', 'role' => 'Nombre de décimales dans formatC.', 'effect_if_increased' => 'Doit rester cohérent avec l’arrondi du tableau.', 'starting_value' => '3'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['fuite-donnees', 'pipelines-preparation', 'precedente'],
        ['fuite-donnees', 'validation-croisee', 'precedente'],
        ['fuite-donnees', 'diagnostic-score-trop-beau', 'suivante'],
        ['pipelines-preparation', 'fuite-donnees', 'suivante'],
        ['validation-croisee', 'fuite-donnees', 'suivante'],
        ['courbe-roc-auc', 'calibration-probabilites', 'suivante'],
        ['calibration-probabilites', 'courbe-roc-auc', 'precedente'],
        ['diagnostic-surapprentissage', 'principes-ml-supervise', 'precedente'],
        ['diagnostic-surapprentissage', 'courbes-apprentissage', 'suivante'],
        ['courbes-apprentissage', 'diagnostic-surapprentissage', 'alternative'],
        ['diagnostic-surapprentissage', 'diagnostic-score-trop-beau', 'alternative'],
        ['diagnostic-score-trop-beau', 'fuite-donnees', 'suivante'],
        ['diagnostic-score-trop-beau', 'donnees-desequilibrees', 'suivante'],
        ['diagnostic-residus-non-normaux', 'diagnostic-regression', 'precedente'],
        ['diagnostic-residus-non-normaux', 'transformations-variables', 'suivante'],
        ['diagnostic-regression', 'diagnostic-residus-non-normaux', 'suivante'],
        ['matrice-confusion-metriques', 'rediger-resultats', 'suivante'],
        ['metriques-regression', 'rediger-resultats', 'suivante'],
        ['rediger-resultats', 'validation-croisee', 'precedente'],
    ],
];
