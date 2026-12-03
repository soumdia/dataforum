<?php

// Projet : Dresser les profils des décathloniens.

return [
    'slug' => 'profils-athletes-decathlon',
    'title' => 'Dresser les profils des décathloniens',
    'summary' => 'Une analyse factorielle à la française sur 41 performances de décathlon : corrélations entre épreuves, ACP centrée réduite avec variables supplémentaires, classification ascendante hiérarchique sur les composantes, puis description et nom des profils d’athlètes.',
    'context' => 'Un entraîneur de décathlon veut comprendre quels types d’athlètes existent dans sa discipline et ce qui distingue ceux qui marquent beaucoup de points. Il dispose des résultats de deux compétitions de 2004 : le Décastar de Talence et les Jeux olympiques d’Athènes. Pour chacune des 41 performances, on connaît les résultats aux 10 épreuves (temps en secondes pour les courses, distances et hauteurs en mètres pour les sauts et les lancers), le classement, le total de points et la compétition. L’entraîneur ne cherche pas à prédire un résultat : il veut une carte lisible des profils pour orienter l’entraînement de ses athlètes.',
    'objective' => 'Résumer les 10 épreuves par quelques axes interprétables grâce à une analyse en composantes principales (ACP), puis regrouper les athlètes en classes homogènes par une classification ascendante hiérarchique (CAH). On jugera le résultat à la part d’inertie conservée par les axes retenus, à la netteté du dendrogramme et surtout à la possibilité de décrire chaque classe par quelques épreuves significatives (valeurs-test) et de la relier au total de points.',
    'dataset' => 'decathlon.csv',
    'problem_type' => 'segmentation',
    'level' => 'intermediaire',
    'duration_minutes' => 90,
    'skills' => [
        'Charger et décrire un fichier CSV',
        'Distinguer variables actives et variables supplémentaires',
        'Lire une matrice de corrélation en tenant compte du sens des mesures',
        'Réaliser une ACP centrée réduite et choisir le nombre d’axes',
        'Interpréter un cercle des corrélations et le plan des individus',
        'Construire une classification ascendante hiérarchique (Ward) sur les composantes principales',
        'Décrire des classes avec les valeurs-test',
        'Nommer des profils et rédiger une conclusion pour un commanditaire',
    ],
    'conclusion' => 'Les 10 épreuves se résument bien par quelques axes : les deux premiers retiennent 50,1 % de l’inertie et les cinq premiers 81,6 %. Le premier axe oppose les athlètes rapides et bons sauteurs en longueur aux athlètes lents sur le sprint et les haies ; il est presque confondu avec le total de points (corrélation de 0,956). Le deuxième axe oppose les bons lanceurs, plus lents sur 400 m et 1 500 m, aux athlètes plus endurants. La classification de Ward sur les cinq premiers axes donne 4 profils, identiques en Python et en R : 12 athlètes en retrait sur le sprint (7 662 points en moyenne), 13 perchistes peu endurants (8 055 points), 13 athlètes endurants mais faibles à la perche (8 087 points) et 3 champions complets, Karpov, Clay et Sebrle aux Jeux olympiques (8 813 points). Les deux profils intermédiaires montrent qu’on peut atteindre environ 8 050 points par deux chemins opposés. À l’entraîneur, on dirait : le sprint et la longueur font la différence au plus haut niveau, et chaque athlète peut être situé par rapport à ces profils pour choisir l’épreuve à travailler en priorité. Les limites sont fortes : 41 performances seulement, deux compétitions et 9 athlètes comptés deux fois ; les profils décrivent ce petit échantillon et doivent être confirmés sur d’autres saisons.',
    'next_steps' => [
        'Refaire l’analyse en convertissant chaque épreuve en points de la table officielle, pour que toutes les variables aillent dans le même sens et pèsent comme dans le calcul du total.',
        'Consolider la partition par un k-means initialisé sur les centres de la CAH (option consol de HCPC) et comparer les classes obtenues.',
        'Interpréter les axes 3 et 4, qui portent notamment la perche et le 1 500 m, mal représentés dans le premier plan.',
        'Ajouter d’autres compétitions et d’autres saisons pour vérifier la stabilité des profils, par exemple avec un indice de silhouette ou un rééchantillonnage.',
    ],
    'tested_versions' => [
        'python' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'scikit-learn 1.9.0', 'SciPy 1.17.1', 'matplotlib 3.11.2'],
        'r' => ['R 4.5.2', 'readr 2.1.6', 'ggplot2 4.0.1', 'FactoMineR 2.12', 'factoextra 1.0.7'],
    ],
    'steps' => [
        [
            'title' => 'Charger le fichier CSV',
            'goal' => 'On lit le fichier brut et on vérifie aussitôt sa forme : nombre de lignes, nombre de colonnes et noms des colonnes. Un problème de séparateur ou d’en-tête se verrait dès cette étape.',
            'interpretation' => 'Le fichier contient 41 lignes et 14 colonnes, en Python comme en R. On retrouve le nom de l’athlète, les 10 épreuves dans l’ordre de la compétition (du 100 m au 1 500 m), puis le classement, le total de points et la compétition. La lecture est correcte.',
            'fiches' => ['charger-csv'],
            'python' => [
                'code' => <<<'PY'
import pandas as pd

donnees = pd.read_csv("decathlon.csv")
print(donnees.shape)
print(list(donnees.columns))
PY,
                'output' => <<<'OUTPUT'
(41, 14)
['athlete', 'course_100m', 'saut_longueur', 'lancer_poids', 'saut_hauteur', 'course_400m', 'course_110m_haies', 'lancer_disque', 'saut_perche', 'lancer_javelot', 'course_1500m', 'classement', 'points', 'competition']
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(readr))

donnees <- read_csv("decathlon.csv", show_col_types = FALSE)
print(dim(donnees))
print(names(donnees))
R,
                'output' => <<<'OUTPUT'
[1] 41 14
 [1] "athlete"           "course_100m"       "saut_longueur"
 [4] "lancer_poids"      "saut_hauteur"      "course_400m"
 [7] "course_110m_haies" "lancer_disque"     "saut_perche"
[10] "lancer_javelot"    "course_1500m"      "classement"
[13] "points"            "competition"
OUTPUT,
            ],
        ],
        [
            'title' => 'Afficher et décrire les données',
            'goal' => 'On regarde quelques lignes, les types des colonnes et un résumé chiffré des épreuves et des points. Les unités diffèrent beaucoup d’une épreuve à l’autre : il faut les avoir en tête avant de comparer les variables entre elles.',
            'interpretation' => 'Les 10 épreuves et le total de points sont numériques ; l’athlète et la compétition sont du texte (str en Python, character en R). Les ordres de grandeur sont très différents : le 100 m se court en 11,00 secondes en moyenne avec un écart-type de 0,26, le 1 500 m en 279,02 secondes (environ 4 min 39 s) avec un écart-type de 11,67, et le javelot est lancé à 58,32 m en moyenne. Sans mise à l’échelle, le 1 500 m et le javelot écraseraient les autres épreuves dans une ACP : c’est pourquoi on travaillera sur des données centrées réduites. Le total de points va de 7 313 à 8 893, pour une moyenne de 8 005.',
            'fiches' => ['premier-contact-dataset', 'indicateurs-position-dispersion'],
            'python' => [
                'code' => <<<'PY'
pd.set_option("display.width", 160)
pd.set_option("display.max_columns", None)
epreuves = list(donnees.columns[1:11])
print(donnees[["athlete", "course_100m", "saut_longueur", "course_1500m",
               "classement", "points", "competition"]].head(3))
print(donnees.dtypes.value_counts())
resume = donnees[epreuves + ["points"]].describe().T[["mean", "std", "min", "50%", "max"]]
print(resume.round(2))
PY,
                'output' => <<<'OUTPUT'
  athlete  course_100m  saut_longueur  course_1500m  classement  points competition
0  SEBRLE        11.04           7.58         291.7           1    8217    Decastar
1    CLAY        10.76           7.40         301.5           2    8122    Decastar
2  KARPOV        11.02           7.30         300.2           3    8099    Decastar
float64    10
str         2
int64       2
Name: count, dtype: int64
                      mean     std      min      50%      max
course_100m          11.00    0.26    10.44    10.98    11.64
saut_longueur         7.26    0.32     6.61     7.30     7.96
lancer_poids         14.48    0.82    12.68    14.57    16.36
saut_hauteur          1.98    0.09     1.85     1.95     2.15
course_400m          49.62    1.15    46.81    49.40    53.20
course_110m_haies    14.61    0.47    13.97    14.48    15.67
lancer_disque        44.33    3.38    37.92    44.41    51.65
saut_perche           4.76    0.28     4.20     4.80     5.40
lancer_javelot       58.32    4.83    50.31    58.36    70.52
course_1500m        279.02   11.67   262.10   278.05   317.00
points             8005.37  342.39  7313.00  8021.00  8893.00
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
options(width = 160)
epreuves <- names(donnees)[2:11]
print(as.data.frame(head(donnees[, c("athlete", "course_100m", "saut_longueur", "course_1500m",
                                      "classement", "points", "competition")], 3)))
print(table(sapply(donnees, class)))
resume <- t(sapply(donnees[, c(epreuves, "points")], function(x) {
  c(moyenne = mean(x), ecart_type = sd(x), min = min(x), mediane = median(x), max = max(x))
}))
print(round(resume, 2))
R,
                'output' => <<<'OUTPUT'
  athlete course_100m saut_longueur course_1500m classement points competition
1  SEBRLE       11.04          7.58        291.7          1   8217    Decastar
2    CLAY       10.76          7.40        301.5          2   8122    Decastar
3  KARPOV       11.02          7.30        300.2          3   8099    Decastar

character   numeric
        2        12
                  moyenne ecart_type     min mediane     max
course_100m         11.00       0.26   10.44   10.98   11.64
saut_longueur        7.26       0.32    6.61    7.30    7.96
lancer_poids        14.48       0.82   12.68   14.57   16.36
saut_hauteur         1.98       0.09    1.85    1.95    2.15
course_400m         49.62       1.15   46.81   49.40   53.20
course_110m_haies   14.61       0.47   13.97   14.48   15.67
lancer_disque       44.33       3.38   37.92   44.41   51.65
saut_perche          4.76       0.28    4.20    4.80    5.40
lancer_javelot      58.32       4.83   50.31   58.36   70.52
course_1500m       279.02      11.67  262.10  278.05  317.00
points            8005.37     342.39 7313.00 8021.00 8893.00
OUTPUT,
            ],
        ],
        [
            'title' => 'Contrôler la qualité et fixer le rôle des variables',
            'goal' => 'On vérifie l’absence de valeurs manquantes et de doublons, puis on décide du rôle de chaque variable. Les 10 épreuves décrivent le profil de l’athlète : ce sont les variables actives, qui construiront les axes. Le classement et les points sont des résultats de ces épreuves, et la compétition est qualitative : on les place en variables supplémentaires, qui ne participent pas au calcul mais aident à interpréter.',
            'interpretation' => 'Aucune valeur manquante ni ligne en double. Le fichier compte 13 performances au Décastar et 28 aux Jeux olympiques. Le classement va jusqu’à 13 dans l’une et 28 dans l’autre : il n’a pas le même sens dans les deux compétitions, ce qui confirme qu’il ne doit pas construire les axes. Autre point : 9 athlètes ont participé aux deux compétitions (leur nom est en majuscules au Décastar, en minuscules aux Jeux olympiques). On garde les deux lignes, car l’unité d’analyse est une performance et non un athlète ; il faudra s’en souvenir en conclusion. On utilise le nom comme identifiant des lignes : il reste unique grâce à cette différence de casse.',
            'fiches' => ['typologie-variables', 'valeurs-manquantes-diagnostic'],
            'python' => [
                'code' => <<<'PY'
print("Valeurs manquantes :", donnees.isna().sum().sum())
print("Lignes en double :", donnees.duplicated().sum())
print(donnees["competition"].value_counts())
print("Rang maximal par compétition :", donnees.groupby("competition")["classement"].max().to_dict())
noms = donnees["athlete"].str.upper()
print("Athlètes présents dans les deux compétitions :", noms.duplicated().sum())
donnees = donnees.set_index("athlete")
supplementaires = ["classement", "points", "competition"]
print("Variables actives :", len(epreuves), "| supplémentaires :", supplementaires)
PY,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0
competition
OlympicG    28
Decastar    13
Name: count, dtype: int64
Rang maximal par compétition : {'Decastar': 13, 'OlympicG': 28}
Athlètes présents dans les deux compétitions : 9
Variables actives : 10 | supplémentaires : ['classement', 'points', 'competition']
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
cat("Valeurs manquantes :", sum(is.na(donnees)), "\n")
cat("Lignes en double :", sum(duplicated(donnees)), "\n")
print(table(donnees$competition))
cat("Rang maximal par compétition :", tapply(donnees$classement, donnees$competition, max), "\n")
cat("Athlètes présents dans les deux compétitions :", sum(duplicated(toupper(donnees$athlete))), "\n")
tableau <- as.data.frame(donnees[, -1])
rownames(tableau) <- donnees$athlete
tableau$competition <- factor(tableau$competition)
cat("Variables actives :", length(epreuves), "| supplémentaires :", names(tableau)[11:13], "\n")
R,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0

Decastar OlympicG
      13       28
Rang maximal par compétition : 13 28
Athlètes présents dans les deux compétitions : 9
Variables actives : 10 | supplémentaires : classement points competition
OUTPUT,
            ],
        ],
        [
            'title' => 'Explorer les corrélations entre épreuves',
            'goal' => 'Avant l’ACP, on regarde quelles épreuves varient ensemble. Attention au sens des mesures : pour une course, un temps plus faible est meilleur, alors que pour un saut ou un lancer, une valeur plus grande est meilleure. Une corrélation négative entre une course et un saut signifie donc que les athlètes rapides sautent loin.',
            'interpretation' => 'Les liaisons les plus fortes dessinent deux familles. La première réunit les épreuves de vitesse : 100 m, 110 m haies et 400 m sont corrélés positivement entre eux (de 0,52 à 0,58 : un athlète rapide sur l’une l’est sur les autres), et négativement avec la longueur (-0,60 avec le 100 m et avec le 400 m) : comme un temps faible est un bon temps, ce signe négatif veut dire que les sprinteurs rapides sautent loin. La seconde famille réunit les lancers, avec 0,62 entre le poids et le disque. Le 1 500 m est surtout lié au 400 m (0,41), et la perche n’est fortement liée à aucune autre épreuve (au plus 0,25 en valeur absolue). Python et R donnent les mêmes valeurs. Ces corrélations modérées justifient une ACP : quelques axes devraient résumer l’essentiel.',
            'fiches' => ['correlation', 'nuage-points-correlation'],
            'figure_alt' => 'Matrice de corrélation des 10 épreuves en carte de chaleur, du orange (corrélation négative) au bleu (positive) : un bloc bleu relie 100 m, 400 m et 110 m haies, ces courses sont en orange avec le saut en longueur, et les lancers de poids et de disque forment un autre bloc bleu.',
            'python' => [
                'code' => <<<'PY'
import numpy as np
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from matplotlib.colors import LinearSegmentedColormap

matrice = donnees[epreuves].corr()
haut = np.triu(np.ones(matrice.shape, dtype=bool), k=1)
paires = matrice.where(haut).stack()
print("Corrélations les plus fortes entre épreuves :")
print(paires.sort_values(key=abs, ascending=False).head(6).round(2).to_string())

palette = LinearSegmentedColormap.from_list("charte", ["#c2410c", "white", "#0891b2"])
fig, ax = plt.subplots(figsize=(7.5, 6))
image = ax.imshow(matrice, cmap=palette, vmin=-1, vmax=1)
ax.set_xticks(range(10), epreuves, rotation=60, ha="right")
ax.set_yticks(range(10), epreuves)
for i in range(10):
    for j in range(10):
        ax.text(j, i, f"{matrice.iloc[i, j]:.2f}", ha="center", va="center", fontsize=7)
fig.colorbar(image, ax=ax, label="Corrélation de Pearson")
ax.set_title("Les courses rapides vont avec les sauts longs, les lancers entre eux")
fig.savefig("decathlon-etape-4-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Corrélations les plus fortes entre épreuves :
lancer_poids   lancer_disque        0.62
saut_longueur  course_400m         -0.60
course_100m    saut_longueur       -0.60
               course_110m_haies    0.58
course_400m    course_110m_haies    0.55
course_100m    course_400m          0.52
OUTPUT,
                'figure' => 'decathlon-etape-4-py.png',
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))

matrice <- cor(tableau[, epreuves])
paires <- as.data.frame(as.table(matrice))
paires <- paires[as.integer(paires$Var1) < as.integer(paires$Var2), ]
paires <- paires[order(-abs(paires$Freq)), ]
cat("Corrélations les plus fortes entre épreuves :\n")
print(data.frame(paires[1:6, 1:2], correlation = round(paires$Freq[1:6], 2), row.names = NULL))

carte <- as.data.frame(as.table(matrice))
graphique <- ggplot(carte, aes(x = Var2, y = Var1, fill = Freq)) +
  geom_tile(colour = "white") +
  geom_text(aes(label = sprintf("%.2f", Freq)), size = 2.5) +
  scale_fill_gradient2(low = "#c2410c", mid = "white", high = "#0891b2", limits = c(-1, 1),
                       name = "Corrélation") +
  scale_y_discrete(limits = rev(epreuves)) +
  labs(title = "Les courses rapides vont avec les sauts longs, les lancers entre eux", x = NULL, y = NULL) +
  theme_minimal() +
  theme(axis.text.x = element_text(angle = 60, hjust = 1))
ggsave("decathlon-etape-4-r.png", graphique, width = 7.5, height = 6, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Corrélations les plus fortes entre épreuves :
           Var1              Var2 correlation
1  lancer_poids     lancer_disque        0.62
2 saut_longueur       course_400m       -0.60
3   course_100m     saut_longueur       -0.60
4   course_100m course_110m_haies        0.58
5   course_400m course_110m_haies        0.55
6   course_100m       course_400m        0.52
OUTPUT,
                'figure' => 'decathlon-etape-4-r.png',
            ],
        ],
        [
            'title' => 'Réaliser l’ACP et choisir le nombre d’axes',
            'goal' => 'On réalise une ACP centrée réduite sur les 10 épreuves : chaque épreuve est ramenée à une moyenne nulle et un écart-type de 1, pour qu’aucune ne domine à cause de son unité. Les valeurs propres mesurent l’inertie (la variance) portée par chaque axe ; leur total vaut 10, le nombre de variables. On choisit ensuite combien d’axes garder.',
            'interpretation' => 'Le premier axe porte 32,72 % de l’inertie (valeur propre 3,27), le deuxième 17,37 % : le premier plan résume donc 50,09 % de l’information, ce qui est correct pour 10 épreuves peu corrélées. Le critère de Kaiser (valeur propre supérieure à 1, soit plus qu’une variable d’origine) retient 4 axes, qui cumulent 74,71 %. Décision : on interprète en détail le premier plan, et on garde les 5 premiers axes (81,56 %) pour la classification de l’étape 8, en écartant les derniers, assimilés à du bruit. Les deux langages donnent les mêmes valeurs. Deux détails techniques en Python : scikit-learn calcule la variance en divisant par n - 1, on corrige donc par (n - 1) / n pour retrouver les valeurs propres de FactoMineR ; et le signe d’un axe est arbitraire, scikit-learn orientait ici l’axe 1 à l’opposé de FactoMineR, on l’inverse pour obtenir les mêmes graphiques dans les deux langages.',
            'fiches' => ['acp', 'mise-a-echelle', 'valeurs-vecteurs-propres'],
            'python' => [
                'code' => <<<'PY'
from sklearn.preprocessing import StandardScaler
from sklearn.decomposition import PCA

Z = StandardScaler().fit_transform(donnees[epreuves])
acp = PCA().fit(Z)
coord = acp.transform(Z)
coord[:, 0] = -coord[:, 0]
n = len(donnees)
valeurs_propres = acp.explained_variance_ * (n - 1) / n
inertie = pd.DataFrame({"valeur_propre": valeurs_propres,
                        "pourcentage": 100 * acp.explained_variance_ratio_,
                        "cumul": 100 * acp.explained_variance_ratio_.cumsum()},
                       index=[f"Dim.{k}" for k in range(1, 11)])
print(inertie.round(2))
print("Axes de valeur propre supérieure à 1 :", (valeurs_propres > 1).sum())
PY,
                'output' => <<<'OUTPUT'
        valeur_propre  pourcentage   cumul
Dim.1            3.27        32.72   32.72
Dim.2            1.74        17.37   50.09
Dim.3            1.40        14.05   64.14
Dim.4            1.06        10.57   74.71
Dim.5            0.68         6.85   81.56
Dim.6            0.60         5.99   87.55
Dim.7            0.45         4.51   92.06
Dim.8            0.40         3.97   96.03
Dim.9            0.21         2.15   98.18
Dim.10           0.18         1.82  100.00
Axes de valeur propre supérieure à 1 : 4
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))

acp <- PCA(tableau, quanti.sup = 11:12, quali.sup = 13, ncp = 5, graph = FALSE)
print(round(acp$eig, 2))
cat("Axes de valeur propre supérieure à 1 :", sum(acp$eig[, 1] > 1), "\n")
R,
                'output' => <<<'OUTPUT'
        eigenvalue percentage of variance cumulative percentage of variance
comp 1        3.27                  32.72                             32.72
comp 2        1.74                  17.37                             50.09
comp 3        1.40                  14.05                             64.14
comp 4        1.06                  10.57                             74.71
comp 5        0.68                   6.85                             81.56
comp 6        0.60                   5.99                             87.55
comp 7        0.45                   4.51                             92.06
comp 8        0.40                   3.97                             96.03
comp 9        0.21                   2.15                             98.18
comp 10       0.18                   1.82                            100.00
Axes de valeur propre supérieure à 1 : 4
OUTPUT,
            ],
        ],
        [
            'title' => 'Interpréter les axes avec le cercle des corrélations',
            'goal' => 'Pour donner un sens aux axes, on calcule la corrélation de chaque épreuve avec chacun d’eux et on la représente par une flèche dans le cercle des corrélations. Une flèche longue est bien représentée dans le plan. Les points et le classement sont projetés en variables supplémentaires (flèches orange en pointillés) : ils n’ont pas construit les axes, mais on voit à quoi ils correspondent.',
            'interpretation' => 'L’axe 1 oppose les courses de vitesse (100 m : -0,775, 110 m haies : -0,746, 400 m : -0,680) à la longueur (0,742), au poids (0,623), à la hauteur (0,572) et au disque (0,552). Comme un temps élevé est un mauvais temps, tout va dans le même sens : à droite de l’axe se trouvent les athlètes rapides, qui sautent loin et lancent bien. Les points y sont corrélés à 0,956 et le classement à -0,671 : l’axe 1 est un axe de niveau général. L’axe 2 est porté par le disque (0,606), le poids (0,598), le 400 m (0,569) et le 1 500 m (0,474) : en haut se trouvent de bons lanceurs, plutôt lents sur les courses longues, en bas des athlètes plus légers et plus endurants. Les points n’y sont pas liés (-0,017) : ce deuxième axe décrit un style, pas un niveau. La perche (flèche courte, 0,050 et -0,180) est mal représentée dans ce plan, elle s’exprime sur d’autres axes. Les valeurs sont identiques en Python et en R, grâce à l’inversion de l’axe 1 faite à l’étape précédente.',
            'fiches' => ['acp-interpreter-rediger', 'acp'],
            'figure_alt' => 'Cercle des corrélations du premier plan : à gauche les flèches du 100 m, du 110 m haies et du 400 m, à droite celles de la longueur, de la hauteur, du poids et du disque, et la flèche orange en pointillés des points, presque collée à l’axe horizontal vers la droite ; le 1 500 m et le 400 m pointent vers le haut, la perche a une flèche très courte.',
            'python' => [
                'code' => <<<'PY'
quanti = epreuves + ["classement", "points"]
correlations = pd.DataFrame(
    {f"Dim.{k + 1}": [np.corrcoef(coord[:, k], donnees[v])[0, 1] for v in quanti]
     for k in range(2)}, index=quanti)
print(correlations.round(3))

decalage = {"lancer_disque": 0.07, "course_110m_haies": 0.05}
fig, ax = plt.subplots(figsize=(6.5, 6.5))
ax.add_patch(plt.Circle((0, 0), 1, fill=False, color="#64748b"))
for nom, (x, y) in correlations.iterrows():
    supp = nom in ("classement", "points")
    couleur = "#c2410c" if supp else "#0891b2"
    ax.annotate("", xy=(x, y), xytext=(0, 0),
                arrowprops=dict(arrowstyle="->", color=couleur, linestyle="--" if supp else "-"))
    ax.text(x * 1.08, y * 1.08 + decalage.get(nom, 0), nom, color=couleur, fontsize=8, ha="center")
ax.axhline(0, color="#64748b", lw=0.5)
ax.axvline(0, color="#64748b", lw=0.5)
ax.set_xlim(-1.15, 1.15)
ax.set_ylim(-1.15, 1.15)
ax.set_aspect("equal")
ax.set_xlabel(f"Dim.1 ({inertie.iloc[0, 1]:.1f} %)")
ax.set_ylabel(f"Dim.2 ({inertie.iloc[1, 1]:.1f} %)")
ax.set_title("Axe 1 : vitesse et points ; axe 2 : lanceurs peu endurants")
fig.savefig("decathlon-etape-6-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
                   Dim.1  Dim.2
course_100m       -0.775  0.187
saut_longueur      0.742 -0.345
lancer_poids       0.623  0.598
saut_hauteur       0.572  0.350
course_400m       -0.680  0.569
course_110m_haies -0.746  0.229
lancer_disque      0.552  0.606
saut_perche        0.050 -0.180
lancer_javelot     0.277  0.317
course_1500m      -0.058  0.474
classement        -0.671  0.051
points             0.956 -0.017
OUTPUT,
                'figure' => 'decathlon-etape-6-py.png',
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(factoextra))

print(round(rbind(acp$var$coord[, 1:2], acp$quanti.sup$coord[, 1:2]), 3))
graphique <- suppressWarnings(fviz_pca_var(acp, col.var = "#0891b2", col.quanti.sup = "#c2410c",
                                           repel = TRUE)) +
  labs(title = "Axe 1 : vitesse et points ; axe 2 : lanceurs peu endurants")
suppressWarnings(ggsave("decathlon-etape-6-r.png", graphique, width = 6.5, height = 6.5,
                        dpi = 110, bg = "white"))
R,
                'output' => <<<'OUTPUT'
                   Dim.1  Dim.2
course_100m       -0.775  0.187
saut_longueur      0.742 -0.345
lancer_poids       0.623  0.598
saut_hauteur       0.572  0.350
course_400m       -0.680  0.569
course_110m_haies -0.746  0.229
lancer_disque      0.552  0.606
saut_perche        0.050 -0.180
lancer_javelot     0.277  0.317
course_1500m      -0.058  0.474
classement        -0.671  0.051
points             0.956 -0.017
OUTPUT,
                'figure' => 'decathlon-etape-6-r.png',
            ],
        ],
        [
            'title' => 'Projeter les athlètes dans le premier plan',
            'goal' => 'On place maintenant les 41 performances dans le plan des deux premiers axes, colorées selon leur total de points. On vérifie que la lecture des axes faite à l’étape précédente se retrouve sur les athlètes, et on repère les profils extrêmes.',
            'interpretation' => 'Les couleurs passent du violet (peu de points) à gauche au jaune (beaucoup de points) à droite : la corrélation entre l’axe 1 et les points vaut 0,956. Les trois coordonnées les plus élevées sur l’axe 1 sont celles de Karpov (4,62, 8 725 points), Sebrle (4,04, 8 893 points, le vainqueur olympique) et Clay (3,92, 8 820 points). À l’opposé, Bourguignon (-3,98) a le plus petit total, 7 313 points. Casarsa (-2,86 sur l’axe 1, 3,80 sur l’axe 2) se détache tout en haut : un profil de lanceur, lent sur les courses longues. Les chiffres sont identiques dans les deux langages. Au centre du nuage, beaucoup d’athlètes se ressemblent sur ces deux axes : la classification utilisera aussi les axes 3 à 5 pour les départager.',
            'fiches' => ['acp-individus-supplementaires', 'acp'],
            'figure_alt' => 'Nuage des 41 athlètes dans le plan des deux premiers axes, chacun nommé et coloré selon ses points : les athlètes jaunes (Sebrle, Clay, Karpov) sont à droite, les violets (Bourguignon, Uldal, Lorenzo) à gauche, et Casarsa est isolé tout en haut.',
            'python' => [
                'code' => <<<'PY'
individus = pd.DataFrame(coord[:, :2], index=donnees.index, columns=["Dim.1", "Dim.2"])
individus["points"] = donnees["points"]
print("Corrélation Dim.1 / points :", round(individus["Dim.1"].corr(individus["points"]), 3))
print(individus.sort_values("Dim.1").iloc[[0, 1, 2, -3, -2, -1]].round(2))

fig, ax = plt.subplots(figsize=(7.5, 5.5))
nuage = ax.scatter(individus["Dim.1"], individus["Dim.2"], c=individus["points"], cmap="viridis", s=30)
for nom, ligne in individus.iterrows():
    ax.text(ligne["Dim.1"], ligne["Dim.2"] + 0.08, nom, fontsize=6, ha="center")
ax.axhline(0, color="#64748b", lw=0.5)
ax.axvline(0, color="#64748b", lw=0.5)
fig.colorbar(nuage, ax=ax, label="Points")
ax.set_xlabel("Dim.1 (32,7 %)")
ax.set_ylabel("Dim.2 (17,4 %)")
ax.set_title("Plus un athlète est à droite sur l’axe 1, plus il marque de points")
fig.savefig("decathlon-etape-7-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Corrélation Dim.1 / points : 0.956
             Dim.1  Dim.2  points
athlete
BOURGUIGNON  -3.98   0.20    7313
Casarsa      -2.86   3.80    7404
Uldal        -2.56   0.25    7495
Clay          3.92   0.84    8820
Sebrle        4.04   1.37    8893
Karpov        4.62   0.04    8725
OUTPUT,
                'figure' => 'decathlon-etape-7-py.png',
            ],
            'r' => [
                'code' => <<<'R'
individus <- data.frame(acp$ind$coord[, 1:2], points = tableau$points)
cat("Corrélation Dim.1 / points :", round(cor(individus$Dim.1, individus$points), 3), "\n")
individus_tries <- individus[order(individus$Dim.1), ]
print(round(individus_tries[c(1:3, 39:41), ], 2))

graphique <- ggplot(individus, aes(x = Dim.1, y = Dim.2, colour = points)) +
  geom_hline(yintercept = 0, colour = "#64748b") +
  geom_vline(xintercept = 0, colour = "#64748b") +
  geom_point(size = 2) +
  geom_text(aes(label = rownames(individus)), size = 2, vjust = -0.8, colour = "black") +
  scale_colour_viridis_c(name = "Points") +
  labs(title = "Plus un athlète est à droite sur l’axe 1, plus il marque de points",
       x = "Dim.1 (32,7 %)", y = "Dim.2 (17,4 %)") +
  theme_minimal()
ggsave("decathlon-etape-7-r.png", graphique, width = 7.5, height = 5.5, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Corrélation Dim.1 / points : 0.956
            Dim.1 Dim.2 points
BOURGUIGNON -3.98  0.20   7313
Casarsa     -2.86  3.80   7404
Uldal       -2.56  0.25   7495
Clay         3.92  0.84   8820
Sebrle       4.04  1.37   8893
Karpov       4.62  0.04   8725
OUTPUT,
                'figure' => 'decathlon-etape-7-r.png',
            ],
        ],
        [
            'title' => 'Classer les athlètes par CAH sur les composantes',
            'goal' => 'On regroupe les athlètes par une classification ascendante hiérarchique avec le critère de Ward, appliquée aux coordonnées sur les 5 premiers axes de l’ACP. Ward fusionne à chaque étape les deux groupes dont la réunion fait le moins augmenter l’inertie intra-classe. Le gain d’inertie des dernières fusions aide à choisir le nombre de classes : on coupe l’arbre juste avant une fusion coûteuse.',
            'interpretation' => 'Les dernières fusions coûtent 1,837, 1,038, 0,924, 0,662, 0,538 et 0,359 (sur une inertie totale de 10). Passer de 4 à 3 classes coûterait 0,924, nettement plus que de passer de 5 à 4 (0,662) : on coupe donc en 4 classes, choix que HCPC propose aussi lorsqu’on le laisse décider (nb.clust = -1). Les classes comptent 12, 13, 13 et 3 athlètes, et ce sont exactement les mêmes athlètes en Python et en R. Pour obtenir cette concordance, on désactive en R la consolidation par k-means (consol = FALSE), absente du code Python, et on numérote en Python les classes selon leur position moyenne sur l’axe 1, comme le fait HCPC. L’échelle verticale des deux dendrogrammes diffère : SciPy affiche une hauteur égale à la racine de 2n fois le gain d’inertie, d’où le calcul fait dans le code Python pour retrouver les gains de FactoMineR.',
            'fiches' => ['cah', 'hcpc'],
            'figure_alt' => 'Dendrogramme des 41 athlètes coupé en 4 classes colorées : un groupe de 12 athlètes à gauche (dont Bourguignon et Casarsa), un petit groupe de 3 (Karpov, Clay, Sebrle) et deux groupes de 13 athlètes à droite.',
            'python' => [
                'code' => <<<'PY'
from scipy.cluster.hierarchy import linkage, fcluster, dendrogram, set_link_color_palette

arbre = linkage(coord[:, :5], method="ward")
gains = arbre[::-1, 2] ** 2 / (2 * n)
print("Gains d’inertie des dernières fusions :", gains[:6].round(3))
classes = fcluster(arbre, t=4, criterion="maxclust")
ordre = pd.Series(coord[:, 0]).groupby(classes).mean().rank().astype(int)
donnees["classe"] = [ordre[c] for c in classes]
print(donnees["classe"].value_counts().sort_index())

coupure = (arbre[-4, 2] + arbre[-3, 2]) / 2
set_link_color_palette(["#0891b2", "#047857", "#c2410c", "#6366f1"])
fig, ax = plt.subplots(figsize=(9, 5))
dendrogram(arbre, labels=list(donnees.index), color_threshold=coupure,
           above_threshold_color="#64748b", leaf_font_size=7, ax=ax)
ax.axhline(coupure, color="#c2410c", linestyle="--")
ax.set_ylabel("Hauteur (Ward)")
ax.set_title("Coupure du dendrogramme en 4 classes")
fig.savefig("decathlon-etape-8-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Gains d’inertie des dernières fusions : [1.837 1.038 0.924 0.662 0.538 0.359]
classe
1    12
2    13
3    13
4     3
Name: count, dtype: int64
OUTPUT,
                'figure' => 'decathlon-etape-8-py.png',
            ],
            'r' => [
                'code' => <<<'R'
cah <- HCPC(acp, nb.clust = 4, consol = FALSE, graph = FALSE)
cat("Gains d’inertie des dernières fusions :", round(cah$call$t$inert.gain[1:6], 3), "\n")
print(table(cah$data.clust$clust))

graphique <- suppressWarnings(fviz_dend(cah, cex = 0.5, rect = TRUE, rect_fill = TRUE,
                                        palette = c("#0891b2", "#047857", "#c2410c", "#6366f1"),
                                        main = "Coupure du dendrogramme en 4 classes"))
suppressWarnings(ggsave("decathlon-etape-8-r.png", graphique, width = 9, height = 5,
                        dpi = 110, bg = "white"))
R,
                'output' => <<<'OUTPUT'
Gains d’inertie des dernières fusions : 1.837 1.038 0.924 0.662 0.538 0.359

 1  2  3  4
12 13 13  3
OUTPUT,
                'figure' => 'decathlon-etape-8-r.png',
            ],
        ],
        [
            'title' => 'Décrire les classes',
            'goal' => 'Une classe n’a d’intérêt que si on sait la décrire. On calcule la moyenne de chaque épreuve par classe, puis la valeur-test de chaque variable : elle compare la moyenne de la classe à la moyenne générale, en tenant compte de la taille de la classe. Au-delà de 1,96 en valeur absolue, l’écart est significatif au seuil de 5 %. En R, HCPC fournit directement ce tableau dans desc.var ; en Python, on applique la même formule.',
            'interpretation' => 'Rappel : pour une course, une valeur-test positive signifie un temps plus long, donc une moins bonne performance. La classe 1 (12 athlètes) est lente sur 100 m (11,30 s, valeur-test 4,74), sur 110 m haies (15,06 s) et sur 400 m (50,69 s), saute moins loin (7,00 m, -3,41) et marque moins de points (7 662, -4,13). La classe 2 (13) se distingue par la perche (5,02 m, 4,09), mais court lentement le 1 500 m (286,14 s, 2,66) et lance moins loin le javelot (55,72 m, -2,34). La classe 3 (13) est son miroir : rapide sur 1 500 m (271,44 s, -2,83) mais faible à la perche (4,55 m, -3,35). La classe 4 (3 athlètes) domine presque partout : longueur 7,87 m, disque 50,16 m, javelot 65,26 m, 100 m en 10,60 s, et 8 813 points en moyenne (4,24). Les moyennes et les valeurs-test sont identiques en Python et en R. On remarque que la perche et le 1 500 m, mal représentés dans le premier plan, séparent les classes 2 et 3 : c’est l’apport des axes 3 à 5.',
            'fiches' => ['hcpc', 'agreger-grouper'],
            'python' => [
                'code' => <<<'PY'
print(donnees.groupby("classe")[epreuves + ["points"]].mean().T.round(2))

moyenne, variance = donnees[quanti].mean(), donnees[quanti].var(ddof=0)
for k, groupe in donnees.groupby("classe"):
    nk = len(groupe)
    v_test = (groupe[quanti].mean() - moyenne) / np.sqrt(variance / nk * (n - nk) / (n - 1))
    v_test = v_test[v_test.abs() > 1.96].sort_values(ascending=False)
    print(f"Classe {k} :", ", ".join(f"{v} ({t:.2f})" for v, t in v_test.items()))
PY,
                'output' => <<<'OUTPUT'
classe                   1        2        3        4
course_100m          11.30    10.88    10.92    10.60
saut_longueur         7.00     7.38     7.24     7.87
lancer_poids         14.06    14.44    14.59    15.84
saut_hauteur          1.95     1.96     2.00     2.09
course_400m          50.69    49.34    49.25    48.12
course_110m_haies    15.06    14.45    14.47    14.05
lancer_disque        43.03    43.84    44.67    50.16
saut_perche           4.69     5.02     4.55     4.83
lancer_javelot       57.96    55.72    59.64    65.26
course_1500m        279.29   286.14   271.44   280.04
points             7661.92  8054.77  8086.69  8812.67
Classe 1 : course_100m (4.74), course_110m_haies (3.96), course_400m (3.82), classement (2.67), lancer_poids (-2.10), saut_longueur (-3.41), points (-4.13)
Classe 2 : saut_perche (4.09), course_1500m (2.66), lancer_javelot (-2.34)
Classe 3 : course_1500m (-2.83), saut_perche (-3.35)
Classe 4 : points (4.24), saut_longueur (3.47), lancer_disque (3.11), lancer_poids (2.97), lancer_javelot (2.59), saut_hauteur (2.29), course_110m_haies (-2.12), classement (-2.30), course_400m (-2.33), course_100m (-2.75)
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
classe <- cah$data.clust$clust
print(round(sapply(split(tableau[, c(epreuves, "points")], classe), colMeans), 2))
for (k in names(cah$desc.var$quanti)) {
  v_test <- cah$desc.var$quanti[[k]][, "v.test"]
  cat("Classe", k, ":", paste(sprintf("%s (%.2f)", names(v_test), v_test), collapse = ", "), "\n")
}
R,
                'output' => <<<'OUTPUT'
                        1       2       3       4
course_100m         11.30   10.88   10.92   10.60
saut_longueur        7.00    7.38    7.24    7.87
lancer_poids        14.06   14.44   14.59   15.84
saut_hauteur         1.95    1.96    2.00    2.09
course_400m         50.69   49.34   49.25   48.12
course_110m_haies   15.06   14.45   14.47   14.05
lancer_disque       43.03   43.84   44.67   50.16
saut_perche          4.69    5.02    4.55    4.83
lancer_javelot      57.96   55.72   59.64   65.26
course_1500m       279.29  286.14  271.44  280.04
points            7661.92 8054.77 8086.69 8812.67
Classe 1 : course_100m (4.74), course_110m_haies (3.96), course_400m (3.82), classement (2.67), lancer_poids (-2.10), saut_longueur (-3.41), points (-4.13)
Classe 2 : saut_perche (4.09), course_1500m (2.66), lancer_javelot (-2.34)
Classe 3 : course_1500m (-2.83), saut_perche (-3.35)
Classe 4 : points (4.24), saut_longueur (3.47), lancer_disque (3.11), lancer_poids (2.97), lancer_javelot (2.59), saut_hauteur (2.29), course_110m_haies (-2.12), classement (-2.30), course_400m (-2.33), course_100m (-2.75)
OUTPUT,
            ],
        ],
        [
            'title' => 'Relier les classes à la compétition et aux points',
            'goal' => 'On confronte les classes aux variables supplémentaires. Un tableau croisé avec la compétition dit si un profil est propre au Décastar ou aux Jeux olympiques, et un test du khi-deux mesure si la liaison dépasse le hasard. On compare aussi les points par classe, pour savoir quels profils rapportent le plus.',
            'interpretation' => 'Les 3 athlètes de la classe 4 viennent tous des Jeux olympiques, et la classe 3 en compte 11 sur 13, alors que la classe 1 est partagée (6 et 6). Le test du khi-deux ne permet pourtant pas de conclure à une liaison : khi-deux de 5,12 pour 3 degrés de liberté, p-valeur de 0,163. Avec 41 athlètes, plusieurs effectifs attendus sont inférieurs à 5, si bien que ce test n’est qu’indicatif. Côté points, la hiérarchie est nette : 7 662 en moyenne pour la classe 1, 8 055 pour la classe 2, 8 087 pour la classe 3 et 8 813 pour la classe 4, dont le moins bon total (8 725) dépasse le meilleur de toutes les autres classes (8 414). Les classes 2 et 3, de profils opposés, ont presque le même total moyen : il y a deux façons d’atteindre 8 050 points. Enfin, les Jeux olympiques donnent en moyenne 146 points de plus que le Décastar (8 052 contre 7 906), ce qui rappelle qu’une même performance dépend aussi du contexte.',
            'fiches' => ['tableaux-croises', 'khi-deux-independance'],
            'python' => [
                'code' => <<<'PY'
from scipy.stats import chi2_contingency

croise = pd.crosstab(donnees["classe"], donnees["competition"])
print(croise)
khi2, p_valeur, ddl, attendus = chi2_contingency(croise)
print(f"Khi-deux = {khi2:.2f}, ddl = {ddl}, p-valeur = {p_valeur:.3f}")
print(donnees.groupby("classe")["points"].agg(["mean", "min", "max"]).round(0))
print(donnees.groupby("competition")["points"].mean().round(0))
PY,
                'output' => <<<'OUTPUT'
competition  Decastar  OlympicG
classe
1                   6         6
2                   5         8
3                   2        11
4                   0         3
Khi-deux = 5.12, ddl = 3, p-valeur = 0.163
          mean   min   max
classe
1       7662.0  7313  8036
2       8055.0  7573  8343
3       8087.0  7865  8414
4       8813.0  8725  8893
competition
Decastar    7906.0
OlympicG    8052.0
Name: points, dtype: float64
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
croise <- table(classe, tableau$competition)
print(croise)
test <- suppressWarnings(chisq.test(croise))
cat(sprintf("Khi-deux = %.2f, ddl = %d, p-valeur = %.3f\n", test$statistic, test$parameter, test$p.value))
print(data.frame(moyenne = round(tapply(tableau$points, classe, mean)),
                 min = tapply(tableau$points, classe, min), max = tapply(tableau$points, classe, max)))
print(round(tapply(tableau$points, tableau$competition, mean)))
R,
                'output' => <<<'OUTPUT'

classe Decastar OlympicG
     1        6        6
     2        5        8
     3        2       11
     4        0        3
Khi-deux = 5.12, ddl = 3, p-valeur = 0.163
  moyenne  min  max
1    7662 7313 8036
2    8055 7573 8343
3    8087 7865 8414
4    8813 8725 8893
Decastar OlympicG
    7906     8052
OUTPUT,
            ],
        ],
        [
            'title' => 'Nommer les profils et conclure',
            'goal' => 'On termine en donnant à chaque classe un nom court, tiré de sa description, et en cherchant son parangon : l’athlète le plus proche du centre de la classe dans l’espace des 5 axes, qui l’illustre le mieux. C’est ce tableau que l’on présentera à l’entraîneur.',
            'interpretation' => 'Quatre profils se dégagent, avec les mêmes effectifs, les mêmes moyennes et les mêmes parangons en Python et en R. Les athlètes « en retrait sur le sprint » (12, 7 662 points, parangon Turi) perdent leurs points sur les courses courtes et la longueur. Les « perchistes peu endurants » (13, 8 055 points, parangon Schwarzl) gagnent à la perche ce qu’ils perdent au 1 500 m. Les « endurants faibles à la perche » (13, 8 087 points, parangon Qi) font l’inverse. Les « champions complets » (3, 8 813 points, parangon Clay) sont rapides, sautent loin et lancent loin. Pour l’entraîneur, la leçon principale vient de l’ACP : le total de points suit d’abord la vitesse et la longueur (axe 1). Un athlète du premier profil gagnera le plus en travaillant le sprint ; un athlète des profils 2 ou 3 peut viser son point faible (le 1 500 m ou la perche), car l’autre profil montre que c’est possible à niveau égal.',
            'fiches' => ['rediger-resultats', 'hcpc'],
            'python' => [
                'code' => <<<'PY'
coordonnees = pd.DataFrame(coord[:, :5], index=donnees.index)
centres = coordonnees.groupby(donnees["classe"]).transform("mean")
distance = np.sqrt(((coordonnees - centres) ** 2).sum(axis=1))
bilan = donnees.groupby("classe").agg(effectif=("points", "size"), points=("points", "mean"))
bilan["points"] = bilan["points"].round().astype(int)
bilan["parangon"] = distance.groupby(donnees["classe"]).idxmin()
bilan["profil"] = ["En retrait sur le sprint", "Perchistes peu endurants",
                   "Endurants faibles à la perche", "Champions complets"]
print(bilan)
PY,
                'output' => <<<'OUTPUT'
        effectif  points  parangon                         profil
classe
1             12    7662      Turi       En retrait sur le sprint
2             13    8055  Schwarzl       Perchistes peu endurants
3             13    8087        Qi  Endurants faibles à la perche
4              3    8813      Clay             Champions complets
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
bilan <- data.frame(effectif = as.vector(table(classe)),
                    points = round(tapply(tableau$points, classe, mean)),
                    parangon = sapply(cah$desc.ind$para, function(d) names(d)[1]),
                    profil = c("En retrait sur le sprint", "Perchistes peu endurants",
                               "Endurants faibles à la perche", "Champions complets"))
print(bilan)
R,
                'output' => <<<'OUTPUT'
  effectif points parangon                        profil
1       12   7662     Turi      En retrait sur le sprint
2       13   8055 Schwarzl      Perchistes peu endurants
3       13   8087       Qi Endurants faibles à la perche
4        3   8813     Clay            Champions complets
OUTPUT,
            ],
        ],
    ],
];
