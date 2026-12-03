<?php

// Lot 11 : préparation des données et statistique descriptive.

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'feature-engineering',
            'title' => 'Feature engineering : créer des variables',
            'level' => 'intermediaire',
            'summary' => 'Construire de nouvelles variables utiles (ratios, interactions, agrégats, dates) à partir des colonnes existantes.',
            'principle' => 'Le feature engineering (ingénierie des variables) consiste à fabriquer de nouvelles colonnes qui rendent l’information plus facile à exploiter par un modèle ou par un analyste. Un ratio rapporte une quantité à une autre, par exemple un montant divisé par un nombre d’articles. Une interaction combine deux variables pour capter un effet conjoint, comme « gros achat et week-end ». Un agrégat résume un groupe (moyenne ou nombre d’achats par client) et le recopie sur chaque ligne. Une date se décompose en mois, jour de la semaine ou durée écoulée depuis un événement. Chaque variable créée doit avoir un sens métier et être calculable de la même façon au moment de la prédiction.',
            'when_to_use' => [
                'Vous connaissez le domaine et pouvez traduire une intuition métier en variable calculée (prix unitaire, ancienneté, saisonnalité).',
                'Vos données contiennent des dates, des identifiants de groupe ou des montants bruts difficiles à exploiter tels quels.',
                'Un modèle simple, comme une régression, ne peut pas découvrir seul un ratio ou une interaction.',
            ],
            'when_to_avoid' => [
                'La nouvelle variable utilise une information indisponible au moment de la prédiction (achats futurs, cible) : c’est une fuite de données.',
                'Vous multipliez les variables sans justification : le risque de surapprentissage augmente et l’interprétation se complique.',
                'Les agrégats sont calculés sur tout le jeu avant la séparation entraînement/test : calculez-les sur l’entraînement uniquement.',
            ],
            'result_reading' => 'Chaque ligne est un achat enrichi. Le prix unitaire varie de 20 (client C, 60 € pour 3 articles) à 50. Les colonnes mois et week_end découpent la date ; gros_x_weekend vaut 1 pour trois achats seulement (plus de 100 € un samedi ou un dimanche). Les agrégats sont identiques sur toutes les lignes d’un même client : B a 3 achats pour un montant moyen de 176,67, D un seul achat de 200. jours_depuis_premier vaut 0 au premier achat puis compte les jours écoulés : 161 jours séparent le premier et le dernier achat de B. Python et R donnent exactement les mêmes valeurs.',
            'report_sentence' => null,
            'common_errors' => [
                'Calculer un agrégat (moyenne par client, par ville) sur l’ensemble des données, test compris, ce qui introduit une fuite.',
                'Diviser par une colonne qui peut valoir zéro sans prévoir ce cas : on obtient des valeurs infinies ou manquantes.',
                'Oublier que le codage du jour de la semaine diffère selon les outils (0 = lundi en pandas, 0 = dimanche avec POSIXlt en R).',
                'Créer des variables très corrélées entre elles (montant, montant moyen, montant total) puis interpréter leurs coefficients séparément.',
                'Ne pas documenter la formule de chaque variable, ce qui empêche de la recalculer sur de nouvelles données.',
            ],
            'program_part' => 'Partie 3 : Préparation et exploration des données',
            'visualization' => 'encoding',
            'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pandas',
                    'language' => 'python',
                    'libraries' => ['pandas'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
client  prix_unitaire  mois  week_end  gros_x_weekend  montant_moyen_client  nb_achats_client  jours_depuis_premier
     A           30.0     1         0               0                 82.50                 2                     0
     A           45.0     3         1               0                 82.50                 2                    71
     B           50.0     1         1               1                176.67                 3                     0
     B           40.0     2         1               0                176.67                 3                    14
     B           50.0     6         1               1                176.67                 3                   161
     C           20.0     4         1               0                 75.00                 2                     0
     C           45.0     5         0               0                 75.00                 2                    18
     D           40.0     7         1               1                200.00                 1                     0
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd

achats = pd.DataFrame({
    "client": ["A", "A", "B", "B", "B", "C", "C", "D"],
    "date": pd.to_datetime(["2024-01-05", "2024-03-16", "2024-01-20", "2024-02-03",
                            "2024-06-29", "2024-04-14", "2024-05-02", "2024-07-07"]),
    "montant": [120.0, 45.0, 300.0, 80.0, 150.0, 60.0, 90.0, 200.0],
    "quantite": [4, 1, 6, 2, 3, 3, 2, 5],
})

# Ratio : prix moyen d'un article dans l'achat.
achats["prix_unitaire"] = achats["montant"] / achats["quantite"]
# Dates : mois, jour de la semaine (0 = lundi) et indicateur de week-end.
achats["mois"] = achats["date"].dt.month
achats["week_end"] = (achats["date"].dt.dayofweek >= 5).astype(int)
# Interaction : un gros montant réalisé le week-end.
achats["gros_x_weekend"] = (achats["montant"] > 100).astype(int) * achats["week_end"]
# Agrégats par client, recopiés sur chaque ligne.
par_client = achats.groupby("client")["montant"]
achats["montant_moyen_client"] = par_client.transform("mean")
achats["nb_achats_client"] = par_client.transform("count")
# Ancienneté : jours écoulés depuis le premier achat du client.
premier = achats.groupby("client")["date"].transform("min")
achats["jours_depuis_premier"] = (achats["date"] - premier).dt.days

colonnes = ["client", "prix_unitaire", "mois", "week_end", "gros_x_weekend",
            "montant_moyen_client", "nb_achats_client", "jours_depuis_premier"]
print(achats[colonnes].round(2).to_string(index=False))
PY,
                    'explanations' => [
                        ['title' => 'Construire un petit jeu d’achats', 'explanation' => 'Huit achats de quatre clients, avec une date, un montant et une quantité. pd.to_datetime convertit le texte en vraies dates, indispensables pour extraire mois et jours.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Créer un ratio', 'explanation' => 'Le prix unitaire divise le montant par la quantité. Ce ratio compare des paniers de tailles différentes, ce que le montant brut ne permet pas.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Décomposer la date et créer une interaction', 'explanation' => 'L’accesseur .dt donne le mois et le jour de la semaine (dayofweek : 0 = lundi, 5 et 6 = week-end). L’interaction multiplie deux indicateurs 0/1 : elle vaut 1 seulement si les deux conditions sont vraies.', 'line_start' => 13, 'line_end' => 17],
                        ['title' => 'Calculer des agrégats par client', 'explanation' => 'groupby regroupe les lignes par client ; transform renvoie un résultat de même longueur que le tableau, donc chaque achat reçoit la moyenne et le nombre d’achats de son client.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Mesurer une durée', 'explanation' => 'transform("min") donne la date du premier achat de chaque client ; la différence de dates, convertie en jours avec .dt.days, mesure l’ancienneté de l’achat.', 'line_start' => 22, 'line_end' => 24],
                        ['title' => 'Afficher les nouvelles colonnes', 'explanation' => 'On n’affiche que les variables créées, arrondies à deux décimales ; to_string(index=False) masque l’index pour une sortie plus lisible.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'pd.to_datetime', 'role' => 'Convertit des chaînes de caractères en dates manipulables.', 'effect_if_increased' => 'Sans conversion, .dt est indisponible et les dates restent du texte ; précisez format= si l’écriture est ambiguë.', 'starting_value' => 'Dates au format AAAA-MM-JJ'],
                        ['name' => 'dt.dayofweek', 'role' => 'Numéro du jour de la semaine, de 0 (lundi) à 6 (dimanche).', 'effect_if_increased' => 'Le seuil >= 5 isole samedi et dimanche ; >= 4 inclurait le vendredi.', 'starting_value' => '>= 5 pour le week-end'],
                        ['name' => 'groupby(...).transform', 'role' => 'Calcule un résumé par groupe et le recopie sur chaque ligne du groupe.', 'effect_if_increased' => 'Remplacer transform par agg produirait une ligne par client au lieu d’une ligne par achat.', 'starting_value' => '"mean", "count", "min"'],
                        ['name' => 'seuil 100', 'role' => 'Montant à partir duquel un achat est considéré comme « gros ».', 'effect_if_increased' => 'Un seuil plus élevé rend l’indicateur plus rare et l’interaction plus souvent nulle.', 'starting_value' => 'Une valeur métier, ici 100 €'],
                        ['name' => 'index=False', 'role' => 'Masque l’index des lignes dans l’affichage de to_string.', 'effect_if_increased' => 'Ne change que l’affichage, pas les données.', 'starting_value' => 'False pour une sortie compacte'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['R de base'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
  client prix_unitaire mois week_end gros_x_weekend
1      A            30    1        0              0
2      A            45    3        1              0
3      B            50    1        1              1
4      B            40    2        1              0
5      B            50    6        1              1
6      C            20    4        1              0
7      C            45    5        0              0
8      D            40    7        1              1
  montant_moyen_client nb_achats_client jours_depuis_premier
1                82.50                2                    0
2                82.50                2                   71
3               176.67                3                    0
4               176.67                3                   14
5               176.67                3                  161
6                75.00                2                    0
7                75.00                2                   18
8               200.00                1                    0
OUTPUT,
                    'code' => <<<'R'
achats <- data.frame(
  client = c("A", "A", "B", "B", "B", "C", "C", "D"),
  date = as.Date(c("2024-01-05", "2024-03-16", "2024-01-20", "2024-02-03",
                   "2024-06-29", "2024-04-14", "2024-05-02", "2024-07-07")),
  montant = c(120, 45, 300, 80, 150, 60, 90, 200),
  quantite = c(4, 1, 6, 2, 3, 3, 2, 5)
)

# Ratio : prix moyen d'un article dans l'achat.
achats$prix_unitaire <- achats$montant / achats$quantite
# Dates : mois et indicateur de week-end (wday : 0 = dimanche, 6 = samedi).
achats$mois <- as.POSIXlt(achats$date)$mon + 1
jour <- as.POSIXlt(achats$date)$wday
achats$week_end <- as.integer(jour %in% c(0, 6))
# Interaction : un gros montant réalisé le week-end.
achats$gros_x_weekend <- as.integer(achats$montant > 100) * achats$week_end
# Agrégats par client, recopiés sur chaque ligne avec ave().
achats$montant_moyen_client <- ave(achats$montant, achats$client, FUN = mean)
achats$nb_achats_client <- ave(achats$montant, achats$client, FUN = length)
# Ancienneté : jours écoulés depuis le premier achat du client.
premier <- ave(as.numeric(achats$date), achats$client, FUN = min)
achats$jours_depuis_premier <- as.numeric(achats$date) - premier

print(achats[, c("client", "prix_unitaire", "mois", "week_end", "gros_x_weekend")])
print(round(achats[, c("montant_moyen_client", "nb_achats_client", "jours_depuis_premier")], 2))
R,
                    'explanations' => [
                        ['title' => 'Construire un petit jeu d’achats', 'explanation' => 'Les mêmes huit achats qu’en Python. as.Date transforme le texte en dates, ce qui permet ensuite des calculs de durée.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Créer un ratio', 'explanation' => 'La division élément par élément du montant par la quantité donne le prix unitaire de chaque achat.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Décomposer la date', 'explanation' => 'as.POSIXlt découpe la date en composantes : mon va de 0 à 11 (d’où le + 1) et wday de 0 (dimanche) à 6 (samedi). Ces numéros ne dépendent pas de la langue du système, contrairement à weekdays().', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Créer une interaction', 'explanation' => 'Le produit de deux indicateurs 0/1 vaut 1 uniquement pour un achat de plus de 100 € réalisé le week-end.', 'line_start' => 15, 'line_end' => 16],
                        ['title' => 'Agrégats et durée par client', 'explanation' => 'ave applique une fonction (mean, length, min) à chaque groupe de client et renvoie un vecteur aligné sur les lignes. Les dates converties en nombres de jours permettent de soustraire la date du premier achat.', 'line_start' => 17, 'line_end' => 22],
                        ['title' => 'Afficher le résultat', 'explanation' => 'Les nouvelles colonnes sont affichées en deux blocs pour rester lisibles ; round arrondit les moyennes à deux décimales.', 'line_start' => 24, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'as.POSIXlt(...)$wday', 'role' => 'Numéro du jour de la semaine, de 0 (dimanche) à 6 (samedi).', 'effect_if_increased' => 'Changer l’ensemble c(0, 6) modifie les jours considérés comme week-end.', 'starting_value' => 'c(0, 6)'],
                        ['name' => 'ave(..., FUN =)', 'role' => 'Fonction appliquée à chaque groupe défini par le deuxième argument.', 'effect_if_increased' => 'FUN = sum donnerait le total par client, FUN = max la date du dernier achat.', 'starting_value' => 'mean, length ou min'],
                        ['name' => 'seuil 100', 'role' => 'Montant à partir duquel un achat est considéré comme « gros ».', 'effect_if_increased' => 'Un seuil plus élevé rend l’indicateur plus rare.', 'starting_value' => 'Une valeur métier, ici 100 €'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'selection-variables',
            'title' => 'Sélection de variables',
            'level' => 'intermediaire',
            'summary' => 'Garder les variables les plus utiles avec des filtres, une élimination récursive (RFE) ou une pénalisation Lasso.',
            'principle' => 'Sélectionner des variables, c’est retirer les colonnes inutiles ou redondantes pour obtenir un modèle plus simple, plus rapide et souvent plus robuste. Les méthodes de filtre notent chaque variable indépendamment du modèle : variance nulle, corrélation ou score F avec la cible. Les méthodes d’enveloppe (wrapper), comme la RFE (Recursive Feature Elimination, élimination récursive), entraînent un modèle, retirent la variable la moins utile, puis recommencent. Les méthodes intégrées, comme le Lasso, choisissent les variables pendant l’apprentissage en mettant certains coefficients exactement à zéro. Ces méthodes ne donnent pas toujours la même liste : la sélection dépend du critère choisi et des corrélations entre variables.',
            'when_to_use' => [
                'Vous avez beaucoup de variables par rapport au nombre d’observations et craignez le surapprentissage.',
                'Vous voulez un modèle plus simple à expliquer, à maintenir ou à mettre en production.',
                'Vous soupçonnez des variables constantes, redondantes ou sans lien avec la cible.',
            ],
            'when_to_avoid' => [
                'Vous effectuez la sélection sur toutes les données avant la séparation ou la validation croisée : les performances seront surestimées.',
                'Vous interprétez une variable écartée comme « sans effet » : elle peut simplement être redondante avec une autre variable gardée.',
                'Vous avez peu de variables et un modèle régularisé : la sélection apporte alors peu et ajoute de l’instabilité.',
            ],
            'result_reading' => 'En Python, aucune des 10 variables du jeu diabetes n’est constante : le filtre de variance les garde toutes. Les scores F classent bmi (230,7) et s5 (207,3) loin devant sex (0,8) ; SelectKBest garde bmi, bp, s4 et s5. La RFE retient une autre liste : bmi, s1, s2 et s5. s1 et s2 sont très corrélées et ont de gros coefficients opposés dans la régression : la RFE les garde ensemble, alors que leur lien individuel avec la cible est faible (scores F de 20,7 et 13,7). En R, sur mtcars, la corrélation absolue avec mpg place wt (0,87), cyl et disp (0,85) en tête. Le Lasso, avec le lambda à une erreur-type (1,536), ne garde que cyl, hp et wt et écarte sept variables, dont disp, pourtant très corrélée à mpg mais redondante avec wt et cyl.',
            'report_sentence' => null,
            'common_errors' => [
                'Sélectionner les variables sur l’ensemble des données puis évaluer le modèle par validation croisée : la sélection doit se faire dans chaque pli, par exemple dans un pipeline.',
                'Comparer des coefficients ou appliquer un Lasso sur des variables non standardisées.',
                'Penser qu’une méthode donne « la » bonne liste alors que filtre, RFE et Lasso peuvent diverger.',
                'Choisir k ou n_features_to_select au hasard sans comparer plusieurs valeurs en validation.',
            ],
            'program_part' => 'Partie 3 : Préparation et exploration des données',
            'visualization' => 'feature-importance',
            'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scikit-learn', 'outil-pandas', 'outil-glmnet'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Variables gardées par le filtre de variance : 10
Scores F (du plus fort au plus faible) :
bmi    230.7
s5     207.3
bp     106.5
s4     100.1
s3      81.2
s6      75.4
s1      20.7
age     16.1
s2      13.7
sex      0.8
SelectKBest (k=4) : ['bmi', 'bp', 's4', 's5']
RFE (4 variables) : ['bmi', 's1', 's2', 's5']
Rang RFE : age=7 sex=3 bmi=1 bp=2 s1=1 s2=1 s3=5 s4=4 s5=1 s6=6
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.datasets import load_diabetes
from sklearn.feature_selection import RFE, SelectKBest, VarianceThreshold, f_regression
from sklearn.linear_model import LinearRegression

donnees = load_diabetes(as_frame=True)  # 442 patients, 10 variables, cible : progression du diabète.
X = donnees.data
y = donnees.target

# Filtre 1 : retirer les variables constantes (variance nulle).
filtre_variance = VarianceThreshold(threshold=0.0).fit(X)
print("Variables gardées par le filtre de variance :", int(filtre_variance.get_support().sum()))

# Filtre 2 : score F univarié entre chaque variable et la cible.
filtre_f = SelectKBest(score_func=f_regression, k=4).fit(X, y)
scores = pd.Series(filtre_f.scores_, index=X.columns).sort_values(ascending=False)
print("Scores F (du plus fort au plus faible) :")
print(scores.round(1).to_string())
print("SelectKBest (k=4) :", list(X.columns[filtre_f.get_support()]))

# Méthode d'enveloppe : RFE retire une variable à la fois selon les coefficients.
rfe = RFE(estimator=LinearRegression(), n_features_to_select=4, step=1).fit(X, y)
print("RFE (4 variables) :", list(X.columns[rfe.support_]))
print("Rang RFE :", " ".join(f"{nom}={rang}" for nom, rang in zip(X.columns, rfe.ranking_)))
PY,
                    'explanations' => [
                        ['title' => 'Charger les outils et les données', 'explanation' => 'Le jeu diabetes contient 442 patients et 10 variables déjà centrées et mises à l’échelle ; la cible mesure la progression de la maladie un an plus tard.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Filtrer les variables constantes', 'explanation' => 'VarianceThreshold retire les colonnes dont la variance ne dépasse pas le seuil. get_support() renvoie un masque de colonnes gardées ; sa somme les compte.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Filtre univarié avec SelectKBest', 'explanation' => 'f_regression calcule pour chaque variable un score F mesurant sa liaison linéaire avec la cible. SelectKBest garde les k meilleurs scores ; les scores sont triés pour faciliter la lecture.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Élimination récursive avec RFE', 'explanation' => 'RFE ajuste une régression linéaire, retire la variable dont le coefficient est le plus faible en valeur absolue, puis recommence jusqu’à n’en garder que quatre. ranking_ vaut 1 pour les variables gardées ; un rang élevé signifie une élimination précoce.', 'line_start' => 21, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'threshold', 'role' => 'Variance minimale pour qu’une variable soit gardée par VarianceThreshold.', 'effect_if_increased' => 'Retire aussi des variables peu dispersées ; ce seuil dépend de l’échelle des variables.', 'starting_value' => '0.0 (retirer seulement les constantes)'],
                        ['name' => 'score_func', 'role' => 'Critère utilisé par SelectKBest pour noter chaque variable.', 'effect_if_increased' => 'f_regression capte une liaison linéaire ; mutual_info_regression capte aussi des liaisons non linéaires ; f_classif sert en classification.', 'starting_value' => 'f_regression en régression'],
                        ['name' => 'k', 'role' => 'Nombre de variables gardées par SelectKBest.', 'effect_if_increased' => 'Garde plus de variables, donc plus d’information mais un modèle moins simple.', 'starting_value' => 'À choisir par validation ; 4 ici'],
                        ['name' => 'n_features_to_select', 'role' => 'Nombre de variables que la RFE doit conserver à la fin.', 'effect_if_increased' => 'Arrête l’élimination plus tôt et garde plus de variables.', 'starting_value' => '4 ici, ou RFECV pour le choisir automatiquement'],
                        ['name' => 'step', 'role' => 'Nombre de variables retirées à chaque tour de la RFE.', 'effect_if_increased' => 'Accélère le calcul mais rend l’élimination plus grossière.', 'starting_value' => '1'],
                    ],
                ],
                [
                    'slug' => 'r-glmnet',
                    'language' => 'r',
                    'libraries' => ['glmnet'],
                    'target_versions' => ['R 4.5.2', 'glmnet 4.1-10'],
                    'tested_versions' => ['R 4.5.2', 'glmnet 4.1-10'],
                    'sample_output' => <<<'OUTPUT'
  wt  cyl disp   hp drat   vs   am carb gear qsec
0.87 0.85 0.85 0.78 0.68 0.66 0.60 0.55 0.48 0.42
Lambda retenu (1 erreur-type) : 1.536
(Intercept)         cyl          hp          wt
     33.471      -0.833      -0.006      -2.288
Variables écartées : disp, drat, qsec, vs, am, gear, carb
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(glmnet))

X <- as.matrix(mtcars[, -1]) # 10 variables explicatives.
y <- mtcars$mpg              # Cible : consommation en miles par gallon.

# Filtre simple : corrélation absolue de chaque variable avec la cible.
correlations <- sort(abs(cor(X, y)[, 1]), decreasing = TRUE)
print(round(correlations, 2))

# Lasso : la pénalité L1 met à zéro les coefficients des variables peu utiles.
set.seed(42) # Rendre les plis de validation croisée reproductibles.
lasso_cv <- cv.glmnet(X, y, alpha = 1, nfolds = 5, standardize = TRUE)
cat("Lambda retenu (1 erreur-type) :", round(lasso_cv$lambda.1se, 3), "\n")
coefs <- as.matrix(coef(lasso_cv, s = "lambda.1se"))[, 1]
print(round(coefs[coefs != 0], 3))
cat("Variables écartées :", paste(names(coefs)[coefs == 0], collapse = ", "), "\n")
R,
                    'explanations' => [
                        ['title' => 'Préparer la matrice et la cible', 'explanation' => 'glmnet attend une matrice numérique : les 10 colonnes de mtcars autres que mpg forment X ; mpg est la cible à expliquer.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Filtrer par corrélation', 'explanation' => 'cor calcule la corrélation de chaque variable avec mpg ; abs et sort les classent de la plus liée à la moins liée, quel que soit le signe.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Ajuster un Lasso par validation croisée', 'explanation' => 'cv.glmnet essaie une suite de pénalités lambda et mesure l’erreur en validation croisée à 5 plis. lambda.1se est la plus forte pénalité dont l’erreur reste à moins d’une erreur-type du minimum : elle donne un modèle plus parcimonieux.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Lire les variables retenues', 'explanation' => 'coef extrait les coefficients pour lambda.1se ; ceux qui valent exactement zéro correspondent aux variables écartées par le Lasso.', 'line_start' => 14, 'line_end' => 16],
                    ],
                    'parameters' => [
                        ['name' => 'alpha', 'role' => 'Mélange entre pénalité Lasso (1) et Ridge (0).', 'effect_if_increased' => 'alpha = 1 met des coefficients à zéro ; vers 0, les coefficients sont réduits sans être annulés.', 'starting_value' => '1 pour sélectionner'],
                        ['name' => 'nfolds', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation de l’erreur plus stable mais plus longue ; avec 32 voitures, 5 plis restent raisonnables.', 'starting_value' => '5 ou 10'],
                        ['name' => 'standardize', 'role' => 'Standardise les variables avant d’appliquer la pénalité.', 'effect_if_increased' => 'TRUE évite qu’une variable soit pénalisée davantage à cause de son unité ; les coefficients sont rendus dans l’échelle d’origine.', 'starting_value' => 'TRUE'],
                        ['name' => 's', 'role' => 'Valeur de lambda utilisée pour extraire les coefficients.', 'effect_if_increased' => '"lambda.min" garde plus de variables ; "lambda.1se" pénalise plus et en garde moins.', 'starting_value' => '"lambda.1se"'],
                        ['name' => 'set.seed', 'role' => 'Fixe le tirage des plis de validation croisée.', 'effect_if_increased' => 'Une autre graine peut changer légèrement le lambda retenu et donc la liste des variables.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'donnees-desequilibrees',
            'title' => 'Données déséquilibrées',
            'level' => 'intermediaire',
            'summary' => 'Gérer une classe rare par sous-échantillonnage, sur-échantillonnage, SMOTE ou pondération, et l’évaluer avec des métriques adaptées.',
            'principle' => 'Un jeu est déséquilibré quand une classe est beaucoup plus rare que l’autre, par exemple 5 % de fraudes. Un modèle peut alors obtenir une très bonne exactitude en prédisant presque toujours la classe majoritaire, tout en ratant la plupart des cas rares. Le sous-échantillonnage retire des observations majoritaires ; le sur-échantillonnage duplique des observations minoritaires ; SMOTE (Synthetic Minority Over-sampling Technique) crée de nouveaux exemples minoritaires entre des voisins proches. La pondération, elle, ne touche pas aux données : elle donne plus de poids aux erreurs sur la classe rare. Ces corrections s’appliquent uniquement au jeu d’entraînement, et l’évaluation utilise le rappel, la précision ou l’exactitude équilibrée plutôt que l’exactitude seule.',
            'when_to_use' => [
                'La classe qui vous intéresse (fraude, maladie, panne) représente une faible part des observations.',
                'Rater un cas rare coûte plus cher qu’une fausse alerte et le modèle de base a un rappel faible sur cette classe.',
                'Vous pouvez comparer plusieurs stratégies avec des métriques adaptées sur un jeu de test non modifié.',
            ],
            'when_to_avoid' => [
                'Vous rééchantillonnez avant la séparation entraînement/test : des copies ou voisins synthétiques se retrouvent dans le test.',
                'Vous avez besoin de probabilités bien calibrées : rééchantillonnage et pondération déforment les probabilités prédites.',
                'Le déséquilibre est faible (par exemple 40/60) : ajuster le seuil de décision suffit souvent.',
            ],
            'result_reading' => 'En Python, l’entraînement contient 1 327 exemples de classe 0 pour 73 de classe 1 ; après SMOTE, les deux classes ont 1 327 exemples. Sans correction, l’exactitude de 0,973 paraît excellente, mais le rappel de la classe 1 n’est que de 0,548 : près d’un cas rare sur deux est manqué. Avec class_weight ou SMOTE, l’exactitude baisse à 0,873, mais le rappel monte à 0,839 et l’exactitude équilibrée passe de 0,772 à 0,857. En R, même constat : sans correction, l’exactitude est de 0,952 mais le rappel de la classe rare tombe à 0,129. Le sous-échantillonnage (73 contre 73) donne le meilleur rappel (0,871) au prix de l’exactitude la plus faible (0,711) ; sur-échantillonnage et pondération donnent ici le même résultat (0,758 et 0,839), car dupliquer une observation revient à peu près à lui donner plus de poids.',
            'report_sentence' => null,
            'common_errors' => [
                'Juger le modèle sur l’exactitude seule alors qu’un modèle qui prédit toujours la classe majoritaire obtient déjà environ 95 %.',
                'Appliquer SMOTE ou un sur-échantillonnage avant la séparation ou la validation croisée, ce qui crée une fuite de données.',
                'Rééchantillonner aussi le jeu de test : il doit garder la proportion réelle des classes.',
                'Oublier que le sous-échantillonnage jette de l’information et rend les résultats plus variables.',
                'Interpréter les probabilités d’un modèle pondéré ou rééchantillonné comme des fréquences réelles.',
            ],
            'program_part' => 'Partie 3 : Préparation et exploration des données',
            'visualization' => 'imbalance',
            'taxonomies' => ['objectif-classification', 'domaine-preparation', 'etape-preparer', 'etape-evaluer', 'outil-imbalanced-learn', 'outil-scikit-learn', 'outil-caret'],
            'variants' => [
                [
                    'slug' => 'python-imbalanced-learn',
                    'language' => 'python',
                    'libraries' => ['imbalanced-learn', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'imbalanced-learn 0.14.2', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'imbalanced-learn 0.14.2', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Entraînement : {0: 1327, 1: 73} | Test : {0: 569, 1: 31}
Après SMOTE  : {0: 1327, 1: 1327}
sans correction exactitude = 0.973 | rappel classe 1 = 0.548 | exactitude équilibrée = 0.772
class_weight    exactitude = 0.873 | rappel classe 1 = 0.839 | exactitude équilibrée = 0.857
SMOTE           exactitude = 0.873 | rappel classe 1 = 0.839 | exactitude équilibrée = 0.857
OUTPUT,
                    'code' => <<<'PY'
from collections import Counter
from imblearn.over_sampling import SMOTE
from imblearn.pipeline import make_pipeline
from sklearn.datasets import make_classification
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, balanced_accuracy_score, recall_score
from sklearn.model_selection import train_test_split

X, y = make_classification(n_samples=2000, n_features=6, n_informative=3, weights=[0.95, 0.05],
                           class_sep=0.8, random_state=42)  # Environ 5 % de classe 1.
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.3, stratify=y, random_state=42)
print("Entraînement :", dict(Counter(y_train.tolist())), "| Test :", dict(Counter(y_test.tolist())))
X_smote, y_smote = SMOTE(k_neighbors=5, random_state=42).fit_resample(X_train, y_train)
print("Après SMOTE  :", dict(Counter(y_smote.tolist())))

modeles = {
    "sans correction": LogisticRegression(max_iter=1000),
    "class_weight": LogisticRegression(max_iter=1000, class_weight="balanced"),
    "SMOTE": make_pipeline(SMOTE(k_neighbors=5, random_state=42), LogisticRegression(max_iter=1000)),
}
for nom, modele in modeles.items():
    predictions = modele.fit(X_train, y_train).predict(X_test)  # SMOTE n'agit que pendant fit.
    print(f"{nom:15s} exactitude = {accuracy_score(y_test, predictions):.3f}"
          f" | rappel classe 1 = {recall_score(y_test, predictions):.3f}"
          f" | exactitude équilibrée = {balanced_accuracy_score(y_test, predictions):.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'SMOTE et le make_pipeline d’imbalanced-learn gèrent le rééchantillonnage ; scikit-learn fournit les données synthétiques, le modèle et les métriques.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Créer des données déséquilibrées', 'explanation' => 'make_classification génère 2 000 observations dont environ 5 % de classe 1 grâce à weights. Le découpage stratifié garde ce déséquilibre dans l’entraînement et dans le test.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Observer l’effet de SMOTE', 'explanation' => 'fit_resample crée des exemples synthétiques de classe 1 jusqu’à égaler la classe 0. Il n’est appliqué qu’aux données d’entraînement.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Définir trois stratégies', 'explanation' => 'Un modèle sans correction, un modèle pondéré par class_weight et un pipeline qui applique SMOTE avant la régression logistique. Le pipeline d’imbalanced-learn ne rééchantillonne que pendant fit, jamais pendant predict.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Comparer sur le même test', 'explanation' => 'Chaque modèle est entraîné puis évalué sur le test non modifié. Le rappel de la classe 1 et l’exactitude équilibrée révèlent ce que l’exactitude seule masque.', 'line_start' => 21, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'n_samples, n_features, n_informative', 'role' => 'Nombre d’observations, nombre de variables et nombre de variables réellement liées à la classe dans les données simulées.', 'effect_if_increased' => 'Plus d’observations donnent plus de cas rares ; plus de variables non informatives rendent la tâche plus difficile.', 'starting_value' => '2000, 6, 3'],
                        ['name' => 'weights', 'role' => 'Proportion visée de chaque classe dans make_classification.', 'effect_if_increased' => 'Augmenter le poids de la classe 1 réduit le déséquilibre de l’exemple.', 'starting_value' => '[0.95, 0.05]'],
                        ['name' => 'class_sep', 'role' => 'Écart entre les classes dans les données simulées.', 'effect_if_increased' => 'Des classes plus séparées rendent la classe rare plus facile à détecter, même sans correction.', 'starting_value' => '0.8'],
                        ['name' => 'test_size', 'role' => 'Part des observations réservée au test.', 'effect_if_increased' => 'Plus de cas rares dans le test, donc un rappel mieux estimé, mais moins d’exemples pour apprendre.', 'starting_value' => '0.3'],
                        ['name' => 'random_state', 'role' => 'Graine de la simulation, du découpage et de SMOTE.', 'effect_if_increased' => 'Une autre valeur change les chiffres, pas la conclusion générale.', 'starting_value' => '42'],
                        ['name' => 'k_neighbors', 'role' => 'Nombre de voisins minoritaires utilisés par SMOTE pour interpoler un nouvel exemple.', 'effect_if_increased' => 'Crée des exemples plus « moyens » ; doit rester inférieur au nombre d’exemples minoritaires.', 'starting_value' => '5'],
                        ['name' => 'class_weight', 'role' => 'Poids donné aux erreurs de chaque classe dans la fonction de perte.', 'effect_if_increased' => '"balanced" donne un poids inversement proportionnel à la fréquence de la classe ; un dictionnaire permet de régler ce poids à la main.', 'starting_value' => '"balanced"'],
                        ['name' => 'stratify', 'role' => 'Conserve la proportion des classes dans les deux lots.', 'effect_if_increased' => 'Indispensable ici : sans stratification, le test pourrait contenir très peu de cas rares.', 'starting_value' => 'y'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de la régression logistique.', 'effect_if_increased' => 'Laisse plus de temps pour converger, sans changer le modèle visé.', 'starting_value' => '1000'],
                    ],
                ],
                [
                    'slug' => 'r-caret',
                    'language' => 'r',
                    'libraries' => ['caret'],
                    'target_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'tested_versions' => ['R 4.5.2', 'caret 7.0.1'],
                    'sample_output' => <<<'OUTPUT'
courante     rare
    1328       73
Sous-échantillonnage : 73 73 | Sur-échantillonnage : 1328 1328
Sans correction : exactitude = 0.952 | rappel rare = 0.129
Sous-échantillonnage : exactitude = 0.711 | rappel rare = 0.871
Sur-échantillonnage : exactitude = 0.758 | rappel rare = 0.839
Pondération : exactitude = 0.758 | rappel rare = 0.839
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(caret))

set.seed(42) # Données synthétiques reproductibles.
n <- 2000
donnees <- data.frame(x1 = rnorm(n), x2 = rnorm(n))
probabilite <- plogis(-4 + 1.5 * donnees$x1 + 1 * donnees$x2) # Classe rare : environ 5 %.
donnees$classe <- factor(ifelse(runif(n) < probabilite, "rare", "courante"), levels = c("courante", "rare"))

indices_train <- createDataPartition(donnees$classe, p = 0.7, list = FALSE) # Découpage stratifié.
entrainement <- donnees[indices_train, ]
test <- donnees[-indices_train, ]
print(table(entrainement$classe))

sous <- downSample(x = entrainement[, c("x1", "x2")], y = entrainement$classe, yname = "classe")
sur <- upSample(x = entrainement[, c("x1", "x2")], y = entrainement$classe, yname = "classe")
cat("Sous-échantillonnage :", table(sous$classe), "| Sur-échantillonnage :", table(sur$classe), "\n")

# Pondération : une observation rare pèse autant que le rapport des effectifs.
effectifs <- table(entrainement$classe)
poids <- ifelse(entrainement$classe == "rare", effectifs[["courante"]] / effectifs[["rare"]], 1)
evaluer <- function(nom, donnees_fit, w = NULL) {
  modele <- suppressWarnings(glm(classe ~ x1 + x2, data = donnees_fit, family = binomial(), weights = w))
  proba <- predict(modele, newdata = test, type = "response")
  prevu <- factor(ifelse(proba >= 0.5, "rare", "courante"), levels = levels(test$classe))
  rappel <- mean(prevu[test$classe == "rare"] == "rare")
  cat(nom, ": exactitude =", round(mean(prevu == test$classe), 3), "| rappel rare =", round(rappel, 3), "\n")
}
evaluer("Sans correction", entrainement)
evaluer("Sous-échantillonnage", sous)
evaluer("Sur-échantillonnage", sur)
evaluer("Pondération", entrainement, poids)
R,
                    'explanations' => [
                        ['title' => 'Simuler une classe rare', 'explanation' => 'Deux variables normales servent de prédicteurs. plogis transforme un score en probabilité ; l’ordonnée à l’origine de -4 rend la classe « rare » peu fréquente.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Séparer de façon stratifiée', 'explanation' => 'createDataPartition tire 70 % des observations dans chaque classe ; le reste forme le test, qui garde la proportion réelle de cas rares.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Sous- et sur-échantillonner', 'explanation' => 'downSample garde autant de « courante » que de « rare » en retirant des observations ; upSample duplique les observations rares jusqu’à égalité.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Préparer la pondération', 'explanation' => 'Chaque observation rare reçoit un poids égal au rapport des effectifs (environ 18), les autres un poids de 1.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Évaluer chaque stratégie', 'explanation' => 'La fonction evaluer ajuste une régression logistique, prédit le test au seuil 0,5, puis calcule l’exactitude et le rappel de la classe rare. suppressWarnings masque l’avertissement de glm sur les poids non entiers.', 'line_start' => 21, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'p', 'role' => 'Part des observations de chaque classe placée dans l’entraînement par createDataPartition.', 'effect_if_increased' => 'Plus de données pour apprendre, mais moins de cas rares dans le test.', 'starting_value' => '0.7'],
                        ['name' => 'yname', 'role' => 'Nom de la colonne de classe dans le tableau renvoyé par downSample et upSample.', 'effect_if_increased' => 'Doit correspondre au nom utilisé dans la formule du modèle.', 'starting_value' => '"classe"'],
                        ['name' => 'family', 'role' => 'Famille de loi du modèle glm.', 'effect_if_increased' => 'binomial() ajuste une régression logistique pour une classe à deux modalités.', 'starting_value' => 'binomial()'],
                        ['name' => 'type', 'role' => 'Type de prédiction renvoyé par predict.', 'effect_if_increased' => '"response" renvoie des probabilités entre 0 et 1 auxquelles on applique le seuil.', 'starting_value' => '"response"'],
                        ['name' => 'weights', 'role' => 'Poids de chaque observation dans la vraisemblance de glm.', 'effect_if_increased' => 'Un poids plus fort sur la classe rare augmente le rappel mais aussi les fausses alertes.', 'starting_value' => 'Rapport des effectifs'],
                        ['name' => 'seuil 0.5', 'role' => 'Probabilité au-dessus de laquelle une observation est classée « rare ».', 'effect_if_increased' => 'Un seuil plus élevé réduit les fausses alertes et le rappel ; l’abaisser est une alternative au rééchantillonnage.', 'starting_value' => '0.5'],
                        ['name' => 'set.seed', 'role' => 'Fixe la simulation, le découpage et les tirages de downSample et upSample.', 'effect_if_increased' => 'Une autre graine change les chiffres, pas la conclusion générale.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'pipelines-preparation',
            'title' => 'Pipelines de préparation',
            'level' => 'intermediaire',
            'summary' => 'Enchaîner imputation, mise à l’échelle et encodage dans un pipeline appris sur l’entraînement seulement, pour éviter toute fuite de données.',
            'principle' => 'Un pipeline (chaîne de traitement) regroupe dans un seul objet toutes les étapes de préparation et le modèle. Chaque étape apprend ses paramètres (médiane, moyenne, écart-type, liste des modalités) uniquement sur les données d’entraînement, puis les applique telles quelles aux nouvelles données. Cela évite la fuite de données (data leakage) : une information du jeu de test qui influencerait la préparation et rendrait l’évaluation trop optimiste. Les variables numériques et qualitatives reçoivent des traitements différents, regroupés par un ColumnTransformer en Python ou par une recette en R. Le même objet sert ensuite à la validation croisée et à la prédiction en production.',
            'when_to_use' => [
                'Votre préparation comporte plusieurs étapes (imputation, mise à l’échelle, encodage) avant un modèle.',
                'Vous utilisez la validation croisée ou une recherche d’hyperparamètres et voulez que la préparation soit refaite dans chaque pli.',
                'Vous devez appliquer exactement la même préparation à de nouvelles données plus tard.',
            ],
            'when_to_avoid' => [
                'Vous faites une simple exploration descriptive, sans modèle ni évaluation : un pipeline n’apporte alors rien.',
                'Une étape dépend d’informations extérieures au jeu (référentiel métier, tables de correspondance) qu’il vaut mieux appliquer avant, de manière documentée.',
                'Vous mettez dans le pipeline une étape qui utilise la cible sans précaution (encodage par la cible) : elle doit être validée par validation croisée interne.',
            ],
            'result_reading' => 'En Python, la validation croisée à 5 plis donne des exactitudes de 0,733 à 0,9, pour une moyenne de 0,83 ; dans chaque pli, l’imputation, la standardisation et l’encodage ont été réappris sur les seules données d’entraînement du pli. Le ColumnTransformer produit cinq colonnes : deux numériques et trois indicatrices de ville. La médiane apprise pour le revenu est 2 478,5 et c’est elle qui remplace les revenus manquants. En R, prep apprend une médiane du revenu de 2 405 sur l’entraînement ; bake l’applique au test, qui ne contient plus aucune valeur manquante. step_dummy crée ville_Lyon et ville_Paris (Lille sert de référence). La moyenne de l’âge standardisé dans le test vaut 0,106 et non 0 : c’est le signe attendu que la standardisation utilise la moyenne et l’écart-type de l’entraînement.',
            'report_sentence' => null,
            'common_errors' => [
                'Appeler fit_transform du scaler ou de l’imputeur sur toutes les données avant la séparation entraînement/test.',
                'Refaire prep (ou fit) sur le jeu de test au lieu d’appliquer la recette déjà apprise.',
                'Oublier handle_unknown="ignore" et obtenir une erreur quand une modalité nouvelle apparaît dans le test.',
                'Appliquer la même transformation à toutes les colonnes, y compris aux variables qualitatives ou aux identifiants.',
            ],
            'program_part' => 'Partie 3 : Préparation et exploration des données',
            'visualization' => 'pipeline',
            'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scikit-learn', 'outil-pandas', 'outil-recipes'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['scikit-learn', 'pandas', 'NumPy'],
                    'target_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3', 'NumPy 2.4.6'],
                    'tested_versions' => ['Python 3.13.5', 'scikit-learn 1.9.0', 'pandas 3.0.3', 'NumPy 2.4.6'],
                    'sample_output' => <<<'OUTPUT'
Exactitude par pli : [0.85  0.817 0.733 0.9   0.85 ]
Exactitude moyenne : 0.83
Colonnes produites : ['num__age', 'num__revenu', 'cat__ville_Lille', 'cat__ville_Lyon', 'cat__ville_Paris']
Médiane apprise pour le revenu : 2478.5
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.compose import ColumnTransformer
from sklearn.impute import SimpleImputer
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import cross_val_score
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler

rng = np.random.default_rng(42)  # Données synthétiques reproductibles.
n = 300
clients = pd.DataFrame({
    "age": rng.integers(18, 70, n).astype(float),
    "revenu": rng.normal(2500, 800, n).round(0),
    "ville": rng.choice(["Lyon", "Paris", "Lille"], n),
})
clients.loc[rng.choice(n, 30, replace=False), "revenu"] = np.nan  # 10 % de revenus manquants.
y = (clients["age"] / 10 + clients["revenu"].fillna(2500) / 1000 + rng.normal(0, 1, n) > 7).astype(int)

numeriques = Pipeline([("imputer", SimpleImputer(strategy="median")), ("echelle", StandardScaler())])
preparation = ColumnTransformer([
    ("num", numeriques, ["age", "revenu"]),
    ("cat", OneHotEncoder(handle_unknown="ignore"), ["ville"]),
])
modele = Pipeline([("preparation", preparation), ("classifieur", LogisticRegression(max_iter=1000))])

# La validation croisée réajuste TOUTE la chaîne dans chaque pli : aucune fuite.
scores = cross_val_score(modele, clients, y, cv=5, scoring="accuracy")
print("Exactitude par pli :", scores.round(3))
print("Exactitude moyenne :", round(scores.mean(), 3))
modele.fit(clients, y)
preparation_ajustee = modele.named_steps["preparation"]
print("Colonnes produites :", list(preparation_ajustee.get_feature_names_out()))
mediane = preparation_ajustee.named_transformers_["num"].named_steps["imputer"].statistics_[1]
print("Médiane apprise pour le revenu :", mediane)
PY,
                    'explanations' => [
                        ['title' => 'Importer les briques', 'explanation' => 'Pipeline enchaîne les étapes, ColumnTransformer applique des traitements différents selon les colonnes, SimpleImputer, StandardScaler et OneHotEncoder préparent les variables.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Simuler des clients', 'explanation' => '300 clients avec un âge, un revenu et une ville. 30 revenus sont rendus manquants et la cible achat dépend de l’âge et du revenu, avec du bruit.', 'line_start' => 10, 'line_end' => 18],
                        ['title' => 'Décrire la préparation', 'explanation' => 'Les colonnes numériques passent par une imputation par la médiane puis une standardisation ; la ville est transformée en indicatrices 0/1. Le pipeline final ajoute la régression logistique.', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Évaluer sans fuite', 'explanation' => 'cross_val_score réajuste tout le pipeline dans chaque pli : la médiane, la moyenne et l’écart-type ne sont jamais calculés avec les observations de validation.', 'line_start' => 27, 'line_end' => 30],
                        ['title' => 'Inspecter ce qui a été appris', 'explanation' => 'Après un fit sur toutes les données, named_steps et named_transformers_ donnent accès à chaque étape : noms des colonnes produites et médiane utilisée pour l’imputation.', 'line_start' => 31, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'default_rng(42)', 'role' => 'Générateur aléatoire de NumPy, initialisé avec une graine fixe pour simuler les clients.', 'effect_if_increased' => 'Une autre graine donne d’autres clients simulés et d’autres scores.', 'starting_value' => '42'],
                        ['name' => 'strategy', 'role' => 'Valeur de remplacement choisie par SimpleImputer.', 'effect_if_increased' => '"median" résiste aux valeurs extrêmes ; "mean" y est sensible ; "most_frequent" convient aux variables qualitatives.', 'starting_value' => '"median"'],
                        ['name' => 'handle_unknown', 'role' => 'Comportement de OneHotEncoder face à une modalité absente de l’entraînement.', 'effect_if_increased' => '"ignore" code la nouvelle modalité par des zéros au lieu de lever une erreur.', 'starting_value' => '"ignore"'],
                        ['name' => 'cv', 'role' => 'Nombre de plis de la validation croisée.', 'effect_if_increased' => 'Estimation plus stable mais calcul plus long ; chaque pli réajuste tout le pipeline.', 'starting_value' => '5'],
                        ['name' => 'scoring', 'role' => 'Métrique calculée dans chaque pli.', 'effect_if_increased' => 'Choisissez "balanced_accuracy" ou "roc_auc" si les classes sont déséquilibrées.', 'starting_value' => '"accuracy"'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de la régression logistique.', 'effect_if_increased' => 'Aide à converger, sans changer le modèle.', 'starting_value' => '1000'],
                    ],
                ],
                [
                    'slug' => 'r-recipes',
                    'language' => 'r',
                    'libraries' => ['recipes'],
                    'target_versions' => ['R 4.5.2', 'recipes 1.3.1'],
                    'tested_versions' => ['R 4.5.2', 'recipes 1.3.1'],
                    'sample_output' => <<<'OUTPUT'
Médiane apprise pour le revenu : 2405
Valeurs manquantes restantes dans le test : 0
     age revenu ville_Lyon ville_Paris
1  1.372  0.150          1           0
2 -0.183 -0.692          1           0
3 -1.333  0.059          0           0
4  0.696  0.120          0           0
Moyenne de l'âge standardisé dans le test : 0.106
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(recipes))

set.seed(42) # Données synthétiques reproductibles.
n <- 300
clients <- data.frame(
  age = sample(18:69, n, replace = TRUE),
  revenu = round(rnorm(n, 2500, 800)),
  ville = factor(sample(c("Lyon", "Paris", "Lille"), n, replace = TRUE))
)
score <- clients$age / 10 + clients$revenu / 1000 + rnorm(n)
clients$achat <- factor(ifelse(score > 7, "oui", "non"))
clients$revenu[sample(n, 30)] <- NA # 10 % de revenus manquants.

indices_train <- sample(n, 225) # 75 % pour l'entraînement.
entrainement <- clients[indices_train, ]
test <- clients[-indices_train, ]

recette <- recipe(achat ~ age + revenu + ville, data = entrainement) |>
  step_impute_median(all_numeric_predictors()) |>
  step_normalize(all_numeric_predictors()) |>
  step_dummy(all_nominal_predictors())

recette_prete <- prep(recette, training = entrainement) # Apprendre médianes, moyennes, écarts-types.
test_prepare <- bake(recette_prete, new_data = test)     # Appliquer sans rien réapprendre.

medianes <- tidy(recette_prete, number = 1)
cat("Médiane apprise pour le revenu :", medianes$value[medianes$terms == "revenu"], "\n")
cat("Valeurs manquantes restantes dans le test :", sum(is.na(test_prepare)), "\n")
print(round(as.data.frame(test_prepare[1:4, c("age", "revenu", "ville_Lyon", "ville_Paris")]), 3))
cat("Moyenne de l'âge standardisé dans le test :", round(mean(test_prepare$age), 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Simuler des clients', 'explanation' => '300 clients avec âge, revenu et ville ; la cible achat dépend de l’âge et du revenu. 30 revenus sont ensuite rendus manquants.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Séparer avant de préparer', 'explanation' => '225 clients forment l’entraînement, les 75 autres le test. La séparation a lieu avant toute préparation.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Écrire la recette', 'explanation' => 'recipe déclare la cible et les prédicteurs ; les étapes step_ s’enchaînent avec |> : imputation par la médiane, standardisation des numériques, indicatrices pour les qualitatives.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Apprendre puis appliquer', 'explanation' => 'prep calcule médianes, moyennes et écarts-types sur l’entraînement seulement ; bake applique ces valeurs au test sans rien recalculer.', 'line_start' => 23, 'line_end' => 24],
                        ['title' => 'Vérifier le résultat', 'explanation' => 'tidy(number = 1) montre les médianes apprises à la première étape. On contrôle l’absence de valeurs manquantes, les premières lignes préparées et la moyenne de l’âge standardisé dans le test.', 'line_start' => 26, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'all_numeric_predictors()', 'role' => 'Sélectionne les prédicteurs numériques auxquels l’étape s’applique.', 'effect_if_increased' => 'all_predictors() inclurait aussi les qualitatives, ce qui ferait échouer la standardisation.', 'starting_value' => 'Pour imputer et standardiser'],
                        ['name' => 'all_nominal_predictors()', 'role' => 'Sélectionne les prédicteurs qualitatifs (facteurs, texte).', 'effect_if_increased' => 'Restreindre à une colonne précise laisse les autres qualitatives inchangées.', 'starting_value' => 'Pour step_dummy'],
                        ['name' => 'training', 'role' => 'Données sur lesquelles prep apprend les paramètres de chaque étape.', 'effect_if_increased' => 'Y mettre tout le jeu, test compris, provoquerait une fuite de données.', 'starting_value' => 'Le jeu d’entraînement'],
                        ['name' => 'new_data', 'role' => 'Données auxquelles bake applique la recette apprise.', 'effect_if_increased' => 'NULL renvoie les données d’entraînement préparées.', 'starting_value' => 'Le jeu de test ou de nouvelles données'],
                        ['name' => 'set.seed', 'role' => 'Fixe la simulation et le découpage.', 'effect_if_increased' => 'Une autre graine change les chiffres affichés.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'indicateurs-position-dispersion',
            'title' => 'Indicateurs de position et de dispersion',
            'level' => 'debutant',
            'summary' => 'Résumer une variable numérique par sa moyenne, sa médiane, ses quartiles, sa variance, son écart-type et son coefficient de variation.',
            'principle' => 'Les indicateurs de position disent où se situent les valeurs : la moyenne est le centre de gravité, la médiane coupe les observations en deux moitiés et les quartiles Q1 et Q3 délimitent le quart inférieur et le quart supérieur. Les indicateurs de dispersion disent à quel point les valeurs s’écartent de ce centre : l’étendue (maximum moins minimum), l’écart interquartile (Q3 moins Q1), la variance (moyenne des écarts au carré) et l’écart-type (racine de la variance, dans l’unité de la variable). Le coefficient de variation divise l’écart-type par la moyenne : il compare la dispersion de variables ou de groupes de niveaux différents. La médiane et l’écart interquartile résistent mieux aux valeurs extrêmes que la moyenne et l’écart-type.',
            'when_to_use' => [
                'Vous découvrez une variable numérique et voulez la résumer en quelques chiffres.',
                'Vous comparez le niveau et la variabilité d’une mesure entre plusieurs groupes.',
                'Vous devez rapporter des statistiques descriptives dans un rapport ou un tableau de résultats.',
            ],
            'when_to_avoid' => [
                'La distribution est très asymétrique ou contient des valeurs aberrantes : privilégiez médiane et écart interquartile à la moyenne et à l’écart-type.',
                'La variable est qualitative ou codée par des numéros arbitraires (code postal, identifiant) : une moyenne n’a alors aucun sens.',
                'La variable peut être négative ou a une moyenne proche de zéro : le coefficient de variation devient trompeur.',
            ],
            'result_reading' => 'Sur les 150 fleurs, la longueur du sépale a une moyenne de 5,843 cm et une médiane de 5,8 cm : ces deux valeurs proches suggèrent une distribution assez symétrique. La moitié centrale des fleurs se situe entre Q1 = 5,1 et Q3 = 6,4 cm, soit un écart interquartile de 1,3 cm, pour une étendue totale de 3,6 cm. L’écart-type vaut 0,828 cm (variance 0,686 cm²) et le coefficient de variation 0,142, soit une dispersion d’environ 14 % de la moyenne. Par espèce, la moyenne passe de 5,006 cm (setosa) à 6,588 cm (virginica) ; l’écart-type augmente aussi (0,352 à 0,636), mais les coefficients de variation restent proches (0,070 à 0,097) : la dispersion relative est comparable. Python et R donnent les mêmes valeurs car ils utilisent la même définition des quantiles et le dénominateur n - 1.',
            'report_sentence' => 'La longueur du sépale (n = 150) a une moyenne de 5,84 cm (écart-type 0,83 cm) et une médiane de 5,8 cm (Q1 = 5,1 ; Q3 = 6,4) ; elle varie de 5,01 cm en moyenne chez setosa à 6,59 cm chez virginica.',
            'common_errors' => [
                'Présenter une moyenne sans indicateur de dispersion, ce qui masque la variabilité des données.',
                'Mélanger variance de la population (division par n) et variance de l’échantillon (division par n - 1) : NumPy utilise n par défaut, pandas et R utilisent n - 1.',
                'Comparer des écarts-types de variables d’unités ou de niveaux différents au lieu d’utiliser le coefficient de variation.',
                'Oublier qu’il existe plusieurs définitions des quantiles : sur de petits échantillons, deux logiciels peuvent donner des quartiles légèrement différents.',
                'Rapporter la moyenne d’une variable très asymétrique (revenus, durées) comme une valeur « typique ».',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'distribution',
            'taxonomies' => ['objectif-decrire', 'domaine-statistique', 'etape-explorer', 'outil-pandas', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pandas-scipy',
                    'language' => 'python',
                    'libraries' => ['pandas', 'SciPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Moyenne : 5.843 | Médiane : 5.8
Quartiles Q1, Q2, Q3 : [5.1, 5.8, 6.4]
Étendue : 3.6 | Écart interquartile : 1.3
Variance (n - 1) : 0.686 | Écart-type : 0.828
Coefficient de variation : 0.142
            moyenne  mediane  ecart_type     q1   q3     cv
espece
setosa        5.006      5.0       0.352  4.800  5.2  0.070
versicolor    5.936      5.9       0.516  5.600  6.3  0.087
virginica     6.588      6.5       0.636  6.225  6.9  0.097
OUTPUT,
                    'code' => <<<'PY'
from scipy import stats
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).frame
iris["espece"] = iris["target"].map({0: "setosa", 1: "versicolor", 2: "virginica"})
x = iris["sepal length (cm)"]  # Longueur du sépale, en cm.

print("Moyenne :", round(x.mean(), 3), "| Médiane :", round(x.median(), 3))
print("Quartiles Q1, Q2, Q3 :", x.quantile([0.25, 0.5, 0.75]).round(3).tolist())
print("Étendue :", round(x.max() - x.min(), 3), "| Écart interquartile :", round(stats.iqr(x), 3))
print("Variance (n - 1) :", round(x.var(ddof=1), 3), "| Écart-type :", round(x.std(ddof=1), 3))
print("Coefficient de variation :", round(stats.variation(x, ddof=1), 3))

# Les mêmes indicateurs, calculés séparément pour chaque espèce.
resume = iris.groupby("espece")["sepal length (cm)"].agg(
    moyenne="mean", mediane="median", ecart_type="std",
    q1=lambda v: v.quantile(0.25), q3=lambda v: v.quantile(0.75),
)
resume["cv"] = resume["ecart_type"] / resume["moyenne"]
print(resume.round(3))
PY,
                    'explanations' => [
                        ['title' => 'Charger Iris dans un tableau pandas', 'explanation' => 'load_iris(as_frame=True).frame renvoie un DataFrame ; la colonne espece remplace les codes 0, 1, 2 par les noms des espèces. x désigne la longueur du sépale.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Indicateurs de position', 'explanation' => 'mean et median donnent le centre ; quantile calcule Q1, la médiane et Q3 avec une interpolation linéaire, comme R par défaut.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Indicateurs de dispersion', 'explanation' => 'L’étendue est max - min ; stats.iqr renvoie Q3 - Q1. var et std utilisent ddof=1, c’est-à-dire une division par n - 1. stats.variation calcule le coefficient de variation.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Résumer par groupe', 'explanation' => 'groupby puis agg calcule plusieurs indicateurs nommés pour chaque espèce ; les fonctions lambda fournissent les quartiles. Le coefficient de variation est ensuite calculé colonne par colonne.', 'line_start' => 14, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'ddof', 'role' => 'Nombre retiré à n dans le dénominateur de la variance et de l’écart-type.', 'effect_if_increased' => 'ddof=1 donne l’estimation sur échantillon (n - 1) ; ddof=0 divise par n et donne une valeur un peu plus petite.', 'starting_value' => '1'],
                        ['name' => 'quantile([0.25, 0.5, 0.75])', 'role' => 'Liste des ordres de quantile à calculer.', 'effect_if_increased' => '0.1 et 0.9 donneraient les déciles extrêmes, utiles pour décrire les queues de distribution.', 'starting_value' => '[0.25, 0.5, 0.75]'],
                        ['name' => 'agg', 'role' => 'Associe un nom de colonne à chaque indicateur calculé par groupe.', 'effect_if_increased' => 'Ajouter des paires nom=fonction ajoute des colonnes au résumé.', 'starting_value' => 'moyenne, médiane, écart-type, quartiles'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['R de base'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Moyenne : 5.843 | Médiane : 5.8
25% 50% 75%
5.1 5.8 6.4
Étendue : 3.6 | Écart interquartile : 1.3
Variance (n - 1) : 0.686 | Écart-type : 0.828
Coefficient de variation : 0.142
           moyenne mediane ecart_type    q1  q3    cv
setosa       5.006     5.0      0.352 4.800 5.2 0.070
versicolor   5.936     5.9      0.516 5.600 6.3 0.087
virginica    6.588     6.5      0.636 6.225 6.9 0.097
OUTPUT,
                    'code' => <<<'R'
x <- iris$Sepal.Length # Longueur du sépale, en cm.

cat("Moyenne :", round(mean(x), 3), "| Médiane :", median(x), "\n")
print(quantile(x, probs = c(0.25, 0.5, 0.75), type = 7))
cat("Étendue :", diff(range(x)), "| Écart interquartile :", IQR(x), "\n")
cat("Variance (n - 1) :", round(var(x), 3), "| Écart-type :", round(sd(x), 3), "\n")
cat("Coefficient de variation :", round(sd(x) / mean(x), 3), "\n")

# Les mêmes indicateurs, calculés séparément pour chaque espèce.
resume <- t(sapply(split(x, iris$Species), function(v) {
  c(moyenne = mean(v), mediane = median(v), ecart_type = sd(v),
    q1 = unname(quantile(v, 0.25)), q3 = unname(quantile(v, 0.75)),
    cv = sd(v) / mean(v))
}))
print(round(resume, 3))
R,
                    'explanations' => [
                        ['title' => 'Choisir la variable', 'explanation' => 'x contient la longueur du sépale des 150 fleurs du jeu iris, intégré à R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Indicateurs de position', 'explanation' => 'mean et median donnent le centre ; quantile renvoie Q1, la médiane et Q3, nommés 25%, 50% et 75%.', 'line_start' => 3, 'line_end' => 4],
                        ['title' => 'Indicateurs de dispersion', 'explanation' => 'diff(range(x)) calcule l’étendue, IQR l’écart interquartile ; var et sd divisent par n - 1. Le coefficient de variation est le rapport sd / mean.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Résumer par espèce', 'explanation' => 'split découpe x par espèce ; sapply applique la fonction de résumé à chaque morceau et t transpose le résultat pour avoir une ligne par espèce.', 'line_start' => 9, 'line_end' => 15],
                    ],
                    'parameters' => [
                        ['name' => 'probs', 'role' => 'Ordres des quantiles demandés à quantile.', 'effect_if_increased' => 'c(0.1, 0.9) donnerait les premier et neuvième déciles.', 'starting_value' => 'c(0.25, 0.5, 0.75)'],
                        ['name' => 'type', 'role' => 'Méthode de calcul des quantiles (R en propose neuf).', 'effect_if_increased' => 'type = 7 est la valeur par défaut, identique à pandas ; type = 6 correspond à d’autres logiciels.', 'starting_value' => '7'],
                        ['name' => 'split', 'role' => 'Découpe un vecteur selon les modalités d’un facteur.', 'effect_if_increased' => 'Un autre facteur de regroupement donnerait un résumé par autre groupe.', 'starting_value' => 'iris$Species'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'forme-distribution',
            'title' => 'Forme d’une distribution : asymétrie et aplatissement',
            'level' => 'debutant',
            'summary' => 'Mesurer l’asymétrie (skewness) et l’aplatissement (kurtosis) d’une variable pour décrire la forme de sa distribution.',
            'principle' => 'Deux variables peuvent avoir la même moyenne et le même écart-type mais des formes très différentes. Le coefficient d’asymétrie (skewness) vaut environ 0 pour une distribution symétrique ; il est positif quand une longue queue s’étire vers les grandes valeurs (revenus, durées) et négatif quand elle s’étire vers les petites. Le coefficient d’aplatissement (kurtosis) mesure le poids des queues : on utilise souvent l’excès d’aplatissement, qui vaut 0 pour une loi normale, est positif quand les valeurs extrêmes sont fréquentes et négatif quand la distribution est plate ou bimodale. Ces coefficients se lisent avec un histogramme : ils résument une forme, ils ne la remplacent pas.',
            'when_to_use' => [
                'Vous voulez savoir si une variable est symétrique avant de choisir entre moyenne et médiane.',
                'Vous envisagez une transformation (logarithme, racine) pour réduire une forte asymétrie avant une modélisation.',
                'Vous vérifiez grossièrement si une distribution s’écarte d’une loi normale avant un test qui la suppose.',
            ],
            'when_to_avoid' => [
                'L’échantillon est petit (moins d’une trentaine de valeurs) : les deux coefficients sont alors très instables et sensibles à une seule valeur.',
                'Vous voulez prouver la normalité : utilisez plutôt un test de normalité et un graphique quantile-quantile.',
                'La distribution est multimodale (plusieurs groupes mélangés) : un seul coefficient ne décrit pas correctement sa forme.',
            ],
            'result_reading' => 'Les quatre mesures d’Iris sont peu asymétriques (asymétrie entre -0,275 et 0,319). Sepal.Width a un aplatissement de 0,228, proche d’une loi normale. Petal.Length (-1,402) et Petal.Width (-1,341) ont un excès d’aplatissement nettement négatif : leurs distributions sont plates, car elles mélangent les petites fleurs setosa et les grandes fleurs des deux autres espèces ; leur médiane (4,35 et 1,3) dépasse d’ailleurs la moyenne (3,758 et 1,199). Les revenus montrent une asymétrie positive forte (2,473) et un aplatissement élevé (6,618) : une seule valeur à 5 800 € tire la moyenne à 2 141,67 € alors que la médiane n’est que de 1 650 €. Python (bias=False) et R (type = 2) utilisent la même formule corrigée et donnent exactement les mêmes chiffres.',
            'report_sentence' => 'La distribution des revenus est fortement asymétrique à droite (coefficient d’asymétrie = 2,47 ; excès d’aplatissement = 6,62) ; la médiane (1 650 €) est donc préférée à la moyenne (2 142 €) pour décrire le revenu typique.',
            'common_errors' => [
                'Confondre l’aplatissement brut (3 pour une loi normale) et l’excès d’aplatissement (0 pour une loi normale) : vérifiez la convention de l’outil.',
                'Comparer des coefficients calculés avec des formules différentes (biaisée ou corrigée, type 1, 2 ou 3 en R).',
                'Conclure à la normalité parce que l’asymétrie est proche de 0, sans regarder l’aplatissement ni un graphique.',
                'Interpréter un coefficient calculé sur une dizaine de valeurs comme une caractéristique stable de la population.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'distribution',
            'taxonomies' => ['objectif-decrire', 'domaine-statistique', 'etape-explorer', 'outil-scipy', 'outil-pandas', 'outil-e1071'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['SciPy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
              asymetrie  aplatissement   moyenne  mediane
Sepal.Length      0.315         -0.552     5.843     5.80
Sepal.Width       0.319          0.228     3.057     3.00
Petal.Length     -0.275         -1.402     3.758     4.35
Petal.Width      -0.103         -1.341     1.199     1.30
revenus           2.473          6.618  2141.667  1650.00
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from scipy import stats
from sklearn.datasets import load_iris

mesures = load_iris(as_frame=True).data
mesures.columns = ["Sepal.Length", "Sepal.Width", "Petal.Length", "Petal.Width"]
# Petit exemple de salaires mensuels (en euros) avec quelques valeurs très élevées.
revenus = pd.Series([1200, 1350, 1400, 1500, 1550, 1600, 1700, 1800, 2100, 2500, 3200, 5800])

def forme(v):
    return pd.Series({
        "asymetrie": stats.skew(v, bias=False),  # 0 = symétrique, > 0 = queue à droite.
        "aplatissement": stats.kurtosis(v, fisher=True, bias=False),  # Excès : 0 = loi normale.
        "moyenne": v.mean(),
        "mediane": v.median(),
    })

tableau = mesures.apply(forme).T
tableau.loc["revenus"] = forme(revenus)
print(tableau.round(3))
PY,
                    'explanations' => [
                        ['title' => 'Préparer deux exemples', 'explanation' => 'Les quatre mesures d’Iris sont renommées comme en R. Une petite série de douze salaires, dont quelques valeurs élevées, illustre une forte asymétrie.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Définir les indicateurs de forme', 'explanation' => 'stats.skew calcule l’asymétrie et stats.kurtosis l’aplatissement ; bias=False applique la correction d’échantillon et fisher=True retire 3 pour obtenir l’excès d’aplatissement. Moyenne et médiane aident à interpréter.', 'line_start' => 10, 'line_end' => 16],
                        ['title' => 'Appliquer et afficher', 'explanation' => 'apply calcule les indicateurs pour chaque colonne d’Iris, .T place une variable par ligne, puis la ligne revenus est ajoutée au tableau arrondi.', 'line_start' => 18, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'bias', 'role' => 'Indique si la formule est corrigée pour un échantillon.', 'effect_if_increased' => 'bias=True (par défaut) donne la version non corrigée, un peu plus proche de 0 sur de petits échantillons.', 'starting_value' => 'False pour correspondre à R type = 2'],
                        ['name' => 'fisher', 'role' => 'Choisit entre excès d’aplatissement (True) et aplatissement brut (False).', 'effect_if_increased' => 'fisher=False ajoute 3 : une loi normale vaut alors 3 au lieu de 0.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-e1071',
                    'language' => 'r',
                    'libraries' => ['e1071'],
                    'target_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'tested_versions' => ['R 4.5.2', 'e1071 1.7-16'],
                    'sample_output' => <<<'OUTPUT'
             asymetrie aplatissement  moyenne mediane
Sepal.Length     0.315        -0.552    5.843    5.80
Sepal.Width      0.319         0.228    3.057    3.00
Petal.Length    -0.275        -1.402    3.758    4.35
Petal.Width     -0.103        -1.341    1.199    1.30
revenus          2.473         6.618 2141.667 1650.00
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(e1071))

mesures <- iris[, 1:4]
# Petit exemple de salaires mensuels (en euros) avec quelques valeurs très élevées.
revenus <- c(1200, 1350, 1400, 1500, 1550, 1600, 1700, 1800, 2100, 2500, 3200, 5800)

forme <- function(v) {
  c(asymetrie = skewness(v, type = 2),     # 0 = symétrique, > 0 = queue à droite.
    aplatissement = kurtosis(v, type = 2), # Excès : 0 = loi normale.
    moyenne = mean(v),
    mediane = median(v))
}

tableau <- rbind(t(sapply(mesures, forme)), revenus = forme(revenus))
print(round(tableau, 3))
R,
                    'explanations' => [
                        ['title' => 'Charger e1071 et les données', 'explanation' => 'e1071 fournit skewness et kurtosis. Les quatre mesures d’Iris et une petite série de salaires asymétrique servent d’exemples.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Définir les indicateurs de forme', 'explanation' => 'skewness et kurtosis avec type = 2 utilisent la formule corrigée d’échantillon ; kurtosis renvoie l’excès d’aplatissement (0 pour une loi normale). Moyenne et médiane complètent la lecture.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Assembler le tableau', 'explanation' => 'sapply applique la fonction à chaque colonne d’Iris, t place une variable par ligne et rbind ajoute la ligne des revenus avant l’arrondi.', 'line_start' => 14, 'line_end' => 15],
                    ],
                    'parameters' => [
                        ['name' => 'type', 'role' => 'Formule utilisée par skewness et kurtosis (1, 2 ou 3).', 'effect_if_increased' => 'type = 3 (par défaut dans e1071) et type = 1 donnent des valeurs un peu différentes sur de petits échantillons ; type = 2 correspond à SciPy avec bias=False et à la plupart des logiciels statistiques.', 'starting_value' => '2'],
                        ['name' => 'sapply', 'role' => 'Applique une fonction à chaque colonne d’un tableau et assemble les résultats.', 'effect_if_increased' => 'Ajouter des colonnes au tableau ajoute des lignes au résultat transposé.', 'starting_value' => 'iris[, 1:4]'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tableaux-croises',
            'title' => 'Tableaux croisés : effectifs, fréquences et profils',
            'level' => 'debutant',
            'summary' => 'Croiser deux variables qualitatives dans un tableau de contingence et lire effectifs, fréquences, profils lignes et profils colonnes.',
            'principle' => 'Un tableau croisé (ou tableau de contingence) compte les observations pour chaque combinaison de modalités de deux variables qualitatives. Les marges donnent les totaux par ligne et par colonne. Les fréquences divisent chaque case par l’effectif total. Les profils lignes divisent chaque case par le total de sa ligne : ils répondent à « parmi les passagers de cette classe, quelle part a survécu ? ». Les profils colonnes divisent par le total de la colonne : « parmi les survivants, quelle part venait de cette classe ? ». Comparer les profils entre eux montre si les deux variables semblent liées ; un test du khi-deux permet ensuite de juger si cet écart dépasse le hasard.',
            'when_to_use' => [
                'Vous voulez décrire la relation entre deux variables qualitatives (classe et survie, sexe et réponse).',
                'Vous préparez un test du khi-deux d’indépendance ou une analyse factorielle des correspondances.',
                'Vous devez présenter des pourcentages par groupe dans un rapport.',
            ],
            'when_to_avoid' => [
                'Une des variables est numérique continue : découpez-la d’abord en classes justifiées, ou utilisez des indicateurs par groupe.',
                'Certaines cases ont des effectifs très faibles : les pourcentages deviennent instables et peu fiables.',
                'Les observations ne sont pas indépendantes (mêmes personnes comptées plusieurs fois) : les effectifs ne représentent plus des individus distincts.',
            ],
            'result_reading' => 'Le tableau compte 2 201 personnes, dont 1 490 décédées et 711 survivantes. Les fréquences montrent que l’équipage décédé forme à lui seul 30,6 % du total. Les profils lignes sont les plus parlants : 62,5 % des passagers de 1re classe ont survécu, contre 41,4 % en 2e classe, 25,2 % en 3e classe et 24,0 % dans l’équipage. Les profils colonnes répondent à une autre question : parmi les 711 survivants, 28,6 % venaient de 1re classe et 29,8 % de l’équipage, alors que l’équipage représente 885 personnes contre 325 en 1re classe. Les profils lignes très différents suggèrent un lien entre classe et survie, à confirmer par un test du khi-deux.',
            'report_sentence' => 'Parmi les 2 201 personnes à bord du Titanic, le taux de survie atteint 62,5 % en 1re classe contre 41,4 % en 2e classe, 25,2 % en 3e classe et 24,0 % pour l’équipage, ce qui suggère une liaison entre la classe et la survie.',
            'common_errors' => [
                'Confondre profils lignes et profils colonnes, et donc répondre à une autre question que celle posée.',
                'Présenter des pourcentages sans les effectifs, ce qui cache des cases à très faibles effectifs.',
                'Additionner des pourcentages de profils lignes d’une colonne comme s’ils formaient un total.',
                'Interpréter une différence de profils comme une relation de cause à effet (la classe ne « cause » pas seule la survie).',
                'Oublier que le tableau Titanic de R agrège déjà les individus : ce sont des effectifs, pas des lignes de données.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'contingency-table',
            'taxonomies' => ['objectif-decrire', 'objectif-liaison', 'domaine-statistique', 'etape-explorer', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pandas',
                    'language' => 'python',
                    'libraries' => ['pandas'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Effectifs avec marges :
Survie   Non  Oui  Total
Classe
1st      122  203    325
2nd      167  118    285
3rd      528  178    706
Crew     673  212    885
Total   1490  711   2201

Fréquences (% du total) :
Survie   Non  Oui
Classe
1st      5.5  9.2
2nd      7.6  5.4
3rd     24.0  8.1
Crew    30.6  9.6

Profils lignes (% par classe) :
Survie   Non   Oui
Classe
1st     37.5  62.5
2nd     58.6  41.4
3rd     74.8  25.2
Crew    76.0  24.0

Profils colonnes (% par issue) :
Survie   Non   Oui
Classe
1st      8.2  28.6
2nd     11.2  16.6
3rd     35.4  25.0
Crew    45.2  29.8
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd

# Reconstruction des 2 201 passagers du Titanic (classe x survie), une ligne par personne.
comptes = {("1st", "Non"): 122, ("1st", "Oui"): 203, ("2nd", "Non"): 167, ("2nd", "Oui"): 118,
           ("3rd", "Non"): 528, ("3rd", "Oui"): 178, ("Crew", "Non"): 673, ("Crew", "Oui"): 212}
passagers = pd.DataFrame(
    [cle for cle, nombre in comptes.items() for _ in range(nombre)], columns=["Classe", "Survie"]
)

print("Effectifs avec marges :")
print(pd.crosstab(passagers["Classe"], passagers["Survie"], margins=True, margins_name="Total"))
print("\nFréquences (% du total) :")
print((100 * pd.crosstab(passagers["Classe"], passagers["Survie"], normalize="all")).round(1))
print("\nProfils lignes (% par classe) :")
print((100 * pd.crosstab(passagers["Classe"], passagers["Survie"], normalize="index")).round(1))
print("\nProfils colonnes (% par issue) :")
print((100 * pd.crosstab(passagers["Classe"], passagers["Survie"], normalize="columns")).round(1))
PY,
                    'explanations' => [
                        ['title' => 'Reconstruire les données individuelles', 'explanation' => 'Le dictionnaire reprend les effectifs du tableau Titanic de R (classe x survie). La compréhension de liste répète chaque couple autant de fois que son effectif : on obtient une ligne par personne, comme dans un vrai fichier.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Effectifs et marges', 'explanation' => 'pd.crosstab compte les combinaisons de deux colonnes ; margins=True ajoute les totaux de lignes et de colonnes, nommés Total.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Fréquences et profils', 'explanation' => 'normalize="all" divise par l’effectif total, normalize="index" par le total de chaque ligne (profils lignes) et normalize="columns" par le total de chaque colonne (profils colonnes). Le résultat est multiplié par 100 pour lire des pourcentages.', 'line_start' => 12, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'margins', 'role' => 'Ajoute une ligne et une colonne de totaux au tableau.', 'effect_if_increased' => 'True affiche les marges ; False (par défaut) n’affiche que les cases.', 'starting_value' => 'True pour les effectifs'],
                        ['name' => 'margins_name', 'role' => 'Libellé de la ligne et de la colonne des totaux.', 'effect_if_increased' => 'Ne change que l’affichage.', 'starting_value' => '"Total"'],
                        ['name' => 'normalize', 'role' => 'Choisit le dénominateur des proportions.', 'effect_if_increased' => '"all" donne les fréquences, "index" les profils lignes, "columns" les profils colonnes.', 'starting_value' => '"index" pour comparer les groupes en lignes'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['R de base'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Effectifs avec marges :
       Survie
Classe   Non  Oui Total
  1st    122  203   325
  2nd    167  118   285
  3rd    528  178   706
  Crew   673  212   885
  Total 1490  711  2201

Fréquences (% du total) :
      Survie
Classe  Non  Oui
  1st   5.5  9.2
  2nd   7.6  5.4
  3rd  24.0  8.1
  Crew 30.6  9.6

Profils lignes (% par classe) :
      Survie
Classe  Non  Oui
  1st  37.5 62.5
  2nd  58.6 41.4
  3rd  74.8 25.2
  Crew 76.0 24.0

Profils colonnes (% par issue) :
      Survie
Classe  Non  Oui
  1st   8.2 28.6
  2nd  11.2 16.6
  3rd  35.4 25.0
  Crew 45.2 29.8
OUTPUT,
                    'code' => <<<'R'
# Titanic est un tableau à 4 dimensions : Class, Sex, Age, Survived.
effectifs <- margin.table(Titanic, margin = c(1, 4)) # Somme sur le sexe et l'âge.
names(dimnames(effectifs)) <- c("Classe", "Survie")
dimnames(effectifs)$Survie <- c("Non", "Oui")

cat("Effectifs avec marges :\n")
print(addmargins(effectifs, FUN = list(Total = sum), quiet = TRUE))
cat("\nFréquences (% du total) :\n")
print(round(100 * prop.table(effectifs), 1))
cat("\nProfils lignes (% par classe) :\n")
print(round(100 * prop.table(effectifs, margin = 1), 1))
cat("\nProfils colonnes (% par issue) :\n")
print(round(100 * prop.table(effectifs, margin = 2), 1))
R,
                    'explanations' => [
                        ['title' => 'Réduire le tableau à deux dimensions', 'explanation' => 'Titanic croise quatre variables. margin.table garde la classe (dimension 1) et la survie (dimension 4) en additionnant sur le sexe et l’âge. Les noms des dimensions et des modalités sont ensuite traduits.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Effectifs avec marges', 'explanation' => 'addmargins ajoute les totaux ; FUN = list(Total = sum) nomme la marge Total et quiet = TRUE évite un message d’information.', 'line_start' => 6, 'line_end' => 7],
                        ['title' => 'Fréquences et profils', 'explanation' => 'prop.table sans margin divise par le total ; margin = 1 divise par le total de chaque ligne (profils lignes) et margin = 2 par le total de chaque colonne (profils colonnes).', 'line_start' => 8, 'line_end' => 13],
                    ],
                    'parameters' => [
                        ['name' => 'margin (margin.table)', 'role' => 'Dimensions conservées lors de l’agrégation du tableau.', 'effect_if_increased' => 'c(2, 4) croiserait le sexe et la survie.', 'starting_value' => 'c(1, 4)'],
                        ['name' => 'margin (prop.table)', 'role' => 'Dimension dont les totaux servent de dénominateur.', 'effect_if_increased' => '1 donne les profils lignes, 2 les profils colonnes ; sans margin, on obtient les fréquences.', 'starting_value' => '1 pour comparer les classes'],
                        ['name' => 'FUN', 'role' => 'Fonction et nom de la marge ajoutée par addmargins.', 'effect_if_increased' => 'Par défaut la marge s’appelle Sum ; une liste nommée change son libellé.', 'starting_value' => 'list(Total = sum)'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['feature-engineering', 'typologie-variables', 'precedente'],
        ['feature-engineering', 'transformations-variables', 'alternative'],
        ['feature-engineering', 'selection-variables', 'suivante'],
        ['selection-variables', 'feature-engineering', 'precedente'],
        ['selection-variables', 'regression-regularisee', 'alternative'],
        ['selection-variables', 'importance-variables-permutation', 'alternative'],
        ['selection-variables', 'pipelines-preparation', 'suivante'],
        ['donnees-desequilibrees', 'separation-entrainement-test', 'precedente'],
        ['donnees-desequilibrees', 'matrice-confusion-metriques', 'suivante'],
        ['donnees-desequilibrees', 'courbe-roc-auc', 'suivante'],
        ['pipelines-preparation', 'mise-a-echelle', 'precedente'],
        ['pipelines-preparation', 'encodage-variables-qualitatives', 'precedente'],
        ['pipelines-preparation', 'valeurs-manquantes-traitement', 'precedente'],
        ['pipelines-preparation', 'separation-entrainement-test', 'precedente'],
        ['pipelines-preparation', 'validation-croisee', 'suivante'],
        ['mise-a-echelle', 'pipelines-preparation', 'suivante'],
        ['encodage-variables-qualitatives', 'pipelines-preparation', 'suivante'],
        ['separation-entrainement-test', 'pipelines-preparation', 'suivante'],
        ['indicateurs-position-dispersion', 'premier-contact-dataset', 'precedente'],
        ['indicateurs-position-dispersion', 'forme-distribution', 'suivante'],
        ['indicateurs-position-dispersion', 'valeurs-aberrantes', 'alternative'],
        ['forme-distribution', 'indicateurs-position-dispersion', 'precedente'],
        ['forme-distribution', 'transformations-variables', 'suivante'],
        ['forme-distribution', 'tests-normalite', 'suivante'],
        ['tableaux-croises', 'typologie-variables', 'precedente'],
        ['tableaux-croises', 'khi-deux-independance', 'suivante'],
        ['tableaux-croises', 'afc', 'suivante'],
    ],
];
