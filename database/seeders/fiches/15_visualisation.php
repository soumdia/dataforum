<?php

// Lot 15 : Partie 4, visualisation de données (huit fiches, chacune avec un vrai graphique par langage).

$partie = 'Partie 4 : Visualisation de données';

$fiches = [
    [
        'slug' => 'choisir-graphique',
        'title' => 'Choisir le bon graphique',
        'level' => 'debutant',
        'summary' => 'Partir du nombre de variables et de leur type (quantitative ou qualitative) pour choisir entre histogramme, barres, nuage de points et boîtes par groupe.',
        'principle' => 'Le bon graphique dépend d’abord de la question et du type des variables, pas de l’outil. Pour une seule variable quantitative (une taille, un revenu), on regarde sa distribution avec un histogramme. Pour une seule variable qualitative (une classe, une espèce), on compte les observations de chaque modalité avec un diagramme en barres. Pour deux variables quantitatives, le nuage de points montre si elles évoluent ensemble. Pour une variable quantitative selon une variable qualitative, des boîtes à moustaches placées côte à côte comparent les groupes. Ces quatre cas couvrent la grande majorité des besoins d’exploration ; les autres graphiques (courbes pour le temps, cartes de chaleur pour les corrélations) en sont des variantes.',
        'when_to_use' => [
            'Au début d’une exploration, pour décider rapidement quel graphique faire pour chaque variable ou chaque couple de variables.',
            'Quand un graphique produit « ne dit rien » : le problème vient souvent d’un type de graphique inadapté au type des variables.',
            'Pour préparer un rapport, en choisissant un graphique par message à transmettre.',
        ],
        'when_to_avoid' => [
            'Les variables n’ont pas encore été typées : une variable codée par des nombres (code postal, classe 1, 2, 3) peut être qualitative.',
            'Vous voulez croiser trois variables ou plus : il faut alors ajouter une couleur, des facettes ou passer à une méthode multivariée (ACP).',
            'La variable est une date : une courbe ordonnée dans le temps est préférable à un histogramme ou à un nuage de points.',
        ],
        'result_reading' => 'La sortie texte rappelle le tableau de décision : une quantitative, un histogramme ; une qualitative, des barres ; deux quantitatives, un nuage de points ; une quantitative et une qualitative, des boîtes par groupe. Les effectifs du Titanic donnent la hauteur des barres : 885 membres d’équipage, 706 passagers de 3e classe, 325 de 1re et 285 de 2e. Sur la figure, l’histogramme des longueurs de pétale montre deux paquets séparés (autour de 1,5 cm et entre 3 et 7 cm). Le nuage de points montre que longueur et largeur du pétale augmentent ensemble. Les boîtes expliquent les deux paquets : setosa a de petits pétales, versicolor et virginica de plus grands. Pandas trie les barres par effectif décroissant, alors que ggplot2 les range par ordre alphabétique.',
        'report_sentence' => null,
        'common_errors' => [
            'Faire un histogramme d’une variable qualitative codée par des nombres, ou un diagramme en barres d’une variable continue avec des centaines de valeurs différentes.',
            'Relier par une ligne des points qui n’ont pas d’ordre naturel (des catégories, des individus) : une ligne suggère une évolution.',
            'Représenter deux variables quantitatives avec des barres de moyennes, qui cachent toute la dispersion.',
            'Choisir un graphique parce qu’il est spectaculaire (3D, camembert, radar) plutôt que parce qu’il répond à la question.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'etape-explorer', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-matplotlib',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'sample_output' => <<<'OUTPUT'
 type de variables graphique conseillé
    1 quantitative         histogramme
     1 qualitative diagramme en barres
   2 quantitatives     nuage de points
1 quanti + 1 quali   boîtes par groupe
Effectifs par classe : {'equipage': 885, '3e': 706, '1re': 325, '2e': 285}
OUTPUT,
                'figure' => 'choisir-graphique-py.png',
                'figure_alt' => 'Figure de quatre panneaux : en haut à gauche, un histogramme des longueurs de pétale d’iris en deux paquets séparés ; en haut à droite, des barres vertes des effectifs du Titanic par classe, de l’équipage (885) à la 2e classe (285) ; en bas à gauche, un nuage de points où la largeur du pétale croît avec sa longueur ; en bas à droite, trois boîtes à moustaches de longueur de pétale, de setosa (la plus basse) à virginica (la plus haute).',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd

iris = pd.read_csv("iris.csv")
titanic = pd.read_csv("titanic.csv")

conseils = pd.DataFrame({
    "type de variables": ["1 quantitative", "1 qualitative", "2 quantitatives", "1 quanti + 1 quali"],
    "graphique conseillé": ["histogramme", "diagramme en barres", "nuage de points", "boîtes par groupe"],
})
print(conseils.to_string(index=False))
print("Effectifs par classe :", titanic["classe"].value_counts().to_dict())

fig, axes = plt.subplots(2, 2, figsize=(9, 7), layout="constrained")
# Une variable quantitative : histogramme.
axes[0, 0].hist(iris["longueur_petale"], bins=15, color="#0891b2", edgecolor="white")
axes[0, 0].set(title="Une quantitative : histogramme", xlabel="Longueur du pétale (cm)", ylabel="Nombre de fleurs")
# Une variable qualitative : diagramme en barres.
effectifs = titanic["classe"].value_counts()
axes[0, 1].bar(effectifs.index, effectifs.values, color="#047857")
axes[0, 1].set(title="Une qualitative : barres", xlabel="Classe", ylabel="Nombre de personnes")
# Deux variables quantitatives : nuage de points.
axes[1, 0].scatter(iris["longueur_petale"], iris["largeur_petale"], s=15, color="#6366f1")
axes[1, 0].set(title="Deux quantitatives : nuage de points", xlabel="Longueur du pétale (cm)", ylabel="Largeur du pétale (cm)")
# Une quantitative selon une qualitative : boîtes par groupe.
groupes = [g["longueur_petale"].values for _, g in iris.groupby("espece")]
axes[1, 1].boxplot(groupes, tick_labels=sorted(iris["espece"].unique()),
                   medianprops={"color": "#c2410c"})
axes[1, 1].set(title="Quantitative selon qualitative : boîtes", xlabel="Espèce", ylabel="Longueur du pétale (cm)")
fig.suptitle("Le type des variables décide du graphique")
plt.savefig("choisir-graphique-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Préparer matplotlib et lire les données', 'explanation' => 'matplotlib.use("Agg") choisit un moteur de rendu qui écrit des fichiers image sans ouvrir de fenêtre ; il doit être appelé avant d’importer pyplot. read_csv charge les deux fichiers : iris.csv (quatre mesures et l’espèce) et titanic.csv (quatre variables qualitatives).', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Afficher le tableau de décision', 'explanation' => 'Un petit DataFrame résume la règle : type de variables, graphique conseillé. to_string(index=False) l’affiche sans les numéros de ligne. value_counts compte les personnes de chaque classe ; ce sont les hauteurs des barres du deuxième panneau.', 'line_start' => 9, 'line_end' => 14],
                    ['title' => 'Créer la grille de quatre panneaux', 'explanation' => 'plt.subplots(2, 2) renvoie une figure et un tableau 2 x 2 d’axes (zones de tracé) ; axes[0, 0] est le panneau en haut à gauche. layout="constrained" écarte automatiquement les panneaux pour que les titres ne se chevauchent pas.', 'line_start' => 16, 'line_end' => 16],
                    ['title' => 'Histogramme et barres', 'explanation' => 'hist découpe la longueur du pétale en 15 classes et compte les fleurs dans chacune. bar trace une barre par modalité de la classe, avec les effectifs calculés par value_counts. set fixe en une fois le titre et les noms des axes.', 'line_start' => 17, 'line_end' => 23],
                    ['title' => 'Nuage de points et boîtes par groupe', 'explanation' => 'scatter place une fleur par point (longueur en x, largeur en y). Pour les boîtes, groupby("espece") découpe le tableau par espèce et la liste groupes contient les longueurs de chaque espèce ; boxplot dessine une boîte par élément, tick_labels les nomme et medianprops colore la médiane.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'Titre général et enregistrement', 'explanation' => 'suptitle ajoute un titre au-dessus des quatre panneaux. savefig écrit l’image ; dpi fixe la résolution et bbox_inches="tight" retire les marges blanches inutiles.', 'line_start' => 32, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'bins', 'role' => 'Nombre de classes (intervalles) de l’histogramme.', 'effect_if_increased' => 'Plus de classes montrent plus de détails mais aussi plus de bruit ; trop peu écrasent la forme.', 'starting_value' => '15 à 30 pour quelques centaines de valeurs'],
                    ['name' => 'figsize', 'role' => 'Taille de la figure en pouces (largeur, hauteur).', 'effect_if_increased' => 'Une figure plus grande laisse plus de place à chaque panneau ; le texte paraît alors plus petit.', 'starting_value' => '(9, 7) pour une grille 2 x 2'],
                    ['name' => 'layout="constrained"', 'role' => 'Ajuste automatiquement les espacements entre panneaux, titres et étiquettes.', 'effect_if_increased' => 'Sans lui, les titres et les noms d’axes de panneaux voisins peuvent se chevaucher.', 'starting_value' => '"constrained"'],
                    ['name' => 's', 'role' => 'Taille des points du nuage.', 'effect_if_increased' => 'Des points plus gros se voient mieux mais se superposent davantage quand les données sont nombreuses.', 'starting_value' => '10 à 20'],
                    ['name' => 'dpi', 'role' => 'Résolution de l’image enregistrée, en points par pouce.', 'effect_if_increased' => 'Une image plus nette mais plus lourde ; 100 à 150 suffit pour un écran, 300 pour l’impression.', 'starting_value' => '110'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
  type_de_variables graphique_conseille
     1 quantitative         histogramme
      1 qualitative diagramme en barres
    2 quantitatives     nuage de points
 1 quanti + 1 quali   boîtes par groupe

     1re       2e       3e equipage
     325      285      706      885
OUTPUT,
                'figure' => 'choisir-graphique-r.png',
                'figure_alt' => 'Figure ggplot2 de quatre panneaux sur fond blanc : un histogramme bleu des longueurs de pétale en deux paquets, des barres vertes des effectifs du Titanic rangées 1re, 2e, 3e, equipage, un nuage de points violet où la largeur du pétale croît avec la longueur, et trois boîtes à moustaches de longueur de pétale qui montent de setosa à virginica.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
iris <- read.csv("iris.csv")
titanic <- read.csv("titanic.csv")
theme_set(theme_bw()) # Fond blanc pour tous les graphiques.

conseils <- data.frame(
  type_de_variables = c("1 quantitative", "1 qualitative", "2 quantitatives", "1 quanti + 1 quali"),
  graphique_conseille = c("histogramme", "diagramme en barres", "nuage de points", "boîtes par groupe")
)
print(conseils, row.names = FALSE)
print(table(titanic$classe))

# Une quantitative : histogramme.
g1 <- ggplot(iris, aes(x = longueur_petale)) +
  geom_histogram(bins = 15, fill = "#0891b2", colour = "white") +
  labs(title = "Une quantitative : histogramme", x = "Longueur du pétale (cm)", y = "Nombre de fleurs")
# Une qualitative : diagramme en barres.
g2 <- ggplot(titanic, aes(x = classe)) +
  geom_bar(fill = "#047857") +
  labs(title = "Une qualitative : barres", x = "Classe", y = "Nombre de personnes")
# Deux quantitatives : nuage de points.
g3 <- ggplot(iris, aes(x = longueur_petale, y = largeur_petale)) +
  geom_point(colour = "#6366f1") +
  labs(title = "Deux quantitatives : nuage", x = "Longueur du pétale (cm)", y = "Largeur du pétale (cm)")
# Une quantitative selon une qualitative : boîtes par groupe.
g4 <- ggplot(iris, aes(x = espece, y = longueur_petale)) +
  geom_boxplot(fill = "#cffafe") +
  labs(title = "Quantitative selon qualitative : boîtes", x = "Espèce", y = "Longueur du pétale (cm)")

png("choisir-graphique-r.png", width = 990, height = 770, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(2, 2)))
emplacement <- function(i, j) grid::viewport(layout.pos.row = i, layout.pos.col = j)
print(g1, vp = emplacement(1, 1)); print(g2, vp = emplacement(1, 2))
print(g3, vp = emplacement(2, 1)); print(g4, vp = emplacement(2, 2))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Charger ggplot2 et les données', 'explanation' => 'suppressPackageStartupMessages masque les messages de chargement. read.csv lit les deux fichiers. theme_set(theme_bw()) applique à tous les graphiques suivants un thème à fond blanc avec un cadre fin.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Afficher le tableau de décision', 'explanation' => 'data.frame construit le résumé de la règle et print(row.names = FALSE) l’affiche sans numéros de ligne. table compte les personnes de chaque classe.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Histogramme et barres', 'explanation' => 'Chaque graphique commence par ggplot(données, aes(...)) : aes indique quelle colonne va sur quel axe. geom_histogram découpe x en 15 classes ; geom_bar compte lui-même les lignes de chaque modalité, inutile de calculer les effectifs avant. labs donne le titre et les noms des axes.', 'line_start' => 13, 'line_end' => 20],
                    ['title' => 'Nuage de points et boîtes', 'explanation' => 'geom_point place une fleur par point. geom_boxplot dessine une boîte par modalité de la variable placée en x (l’espèce) ; les points isolés sont les valeurs au-delà des moustaches.', 'line_start' => 21, 'line_end' => 28],
                    ['title' => 'Assembler les quatre panneaux', 'explanation' => 'png ouvre un fichier image de 990 x 770 pixels. Le package grid, livré avec R, découpe la page en une grille 2 x 2 (grid.layout) ; la petite fonction emplacement désigne une case, et print(g, vp = ...) y dessine un graphique. invisible(dev.off()) ferme le fichier sans afficher de message.', 'line_start' => 30, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'bins', 'role' => 'Nombre de classes de geom_histogram.', 'effect_if_increased' => 'Plus de classes : plus de détails et plus de bruit. ggplot2 affiche un message si on ne le précise pas.', 'starting_value' => '15 à 30'],
                    ['name' => 'aes', 'role' => 'Associe des colonnes du tableau aux propriétés visuelles (x, y, couleur).', 'effect_if_increased' => 'Une colonne placée dans aes varie d’un point à l’autre ; une valeur fixe (colour = "#6366f1") se met hors de aes.', 'starting_value' => 'x, et y pour deux variables'],
                    ['name' => 'grid.layout(nrow, ncol)', 'role' => 'Nombre de lignes et de colonnes de la grille de panneaux.', 'effect_if_increased' => 'Plus de cases rendent chaque panneau plus petit ; agrandissez width et height de png en conséquence.', 'starting_value' => '2, 2'],
                    ['name' => 'width, height, res', 'role' => 'Taille de l’image en pixels et résolution du texte.', 'effect_if_increased' => 'Une résolution plus grande grossit le texte à taille d’image égale.', 'starting_value' => '990, 770, 110'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'histogramme-densite-boxplot',
        'title' => 'Histogrammes, densités et boîtes à moustaches',
        'level' => 'debutant',
        'summary' => 'Représenter la distribution d’une variable quantitative : choisir le nombre de classes d’un histogramme, superposer une densité et lire une boîte à moustaches.',
        'principle' => 'Un histogramme découpe l’étendue des valeurs en classes (intervalles) de même largeur et dessine une barre dont la hauteur est le nombre d’observations de la classe. Le nombre de classes change tout : trop peu, la forme est écrasée ; trop, chaque barre devient du bruit. Des règles donnent un point de départ : Sturges (adaptée aux petits échantillons) ou Freedman-Diaconis (fondée sur l’écart interquartile, plus fine pour les grands échantillons). La courbe de densité est un histogramme lissé dont l’aire totale vaut 1. La boîte à moustaches (boxplot) résume la distribution en cinq repères : la boîte va du premier quartile Q1 au troisième Q3 (la moitié centrale des données), le trait intérieur est la médiane, et les moustaches s’arrêtent à la dernière valeur située à moins de 1,5 fois l’écart interquartile (Q3 moins Q1) de la boîte. Au-delà, chaque valeur est dessinée comme un point isolé.',
        'when_to_use' => [
            'Pour découvrir la forme d’une variable quantitative : symétrique, asymétrique, à plusieurs bosses, avec un plafond.',
            'Avant un test ou un modèle qui suppose une distribution proche de la loi normale.',
            'Boîtes à moustaches : pour repérer rapidement les valeurs extrêmes et comparer plusieurs groupes côte à côte.',
        ],
        'when_to_avoid' => [
            'La variable est qualitative ou ne prend que quelques valeurs entières : préférez un diagramme en barres.',
            'L’échantillon est très petit (moins d’une vingtaine de valeurs) : l’histogramme et la densité dépendent trop du hasard, affichez plutôt les points eux-mêmes.',
            'Vous voulez voir deux bosses avec une boîte à moustaches : elle ne montre jamais une distribution bimodale, utilisez un histogramme ou une densité.',
        ],
        'result_reading' => 'Le revenu médian des 20 640 quartiers californiens a pour premier quartile 2,563, pour médiane 3,535 et pour troisième quartile 4,743 (en dizaines de milliers de dollars) : la moitié centrale des quartiers gagne entre environ 25 600 et 47 400 dollars. L’écart interquartile vaut 2,18, donc la moustache haute s’arrête avant 4,743 + 1,5 x 2,18 = 8,013. 681 quartiers (3,3 %) dépassent cette limite et apparaissent comme points isolés : ce ne sont pas des erreurs, mais la longue traîne à droite d’une distribution asymétrique. La règle de Sturges propose 16 classes et celle de Freedman-Diaconis 92. Avec seulement 5 classes, l’histogramme cache la forme ; avec 92, on voit le pic principal vers 3, la traîne et un petit pic à 15, signe que les revenus ont été plafonnés à cette valeur dans les données.',
        'report_sentence' => 'Le revenu médian est asymétrique à droite (médiane [3,54], Q1 [2,56], Q3 [4,74], en dizaines de milliers de dollars) ; [681] quartiers ([3,3] %) dépassent la limite haute de la boîte à moustaches, et les valeurs sont plafonnées à [15].',
        'common_errors' => [
            'Garder le nombre de classes par défaut sans en essayer d’autres : la forme perçue peut changer du tout au tout.',
            'Supprimer automatiquement tous les points isolés d’une boîte à moustaches : dans une distribution asymétrique, ils sont normaux.',
            'Croire que la courbe de densité donne des effectifs : son axe vertical est une densité, seule l’aire sous la courbe a un sens (probabilité).',
            'Oublier qu’une densité lissée déborde au-delà des valeurs possibles (revenus négatifs, au-delà d’un plafond).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'objectif-decrire', 'domaine-visualisation', 'etape-explorer', 'outil-seaborn', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-seaborn',
                'language' => 'python',
                'libraries' => ['NumPy', 'pandas', 'matplotlib', 'seaborn'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'sample_output' => <<<'OUTPUT'
Q1, médiane, Q3 : 2.563 3.535 4.743
Écart interquartile : 2.18 | limite haute : 8.013
Valeurs au-delà (points isolés) : 681 sur 20640
Nombre de classes, sturges : 16
Nombre de classes, fd : 92
OUTPUT,
                'figure' => 'histogramme-densite-boxplot-py.png',
                'figure_alt' => 'Trois panneaux sur le revenu médian des quartiers californiens : un histogramme gris à 5 classes où presque tout tient dans les deux premières barres ; un histogramme bleu à 92 classes avec une courbe de densité orange, pic vers 3, longue traîne à droite et petit pic à 15 ; une boîte à moustaches horizontale de 2,6 à 4,7 avec de nombreux points isolés au-delà de 8.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
import seaborn as sns

revenu = pd.read_csv("logements_californie.csv")["revenu_median"]  # En dizaines de milliers de dollars.

q1, mediane, q3 = revenu.quantile([0.25, 0.5, 0.75])
eiq = q3 - q1  # Écart interquartile : hauteur de la boîte.
limite_haute = q3 + 1.5 * eiq
print("Q1, médiane, Q3 :", round(q1, 3), round(mediane, 3), round(q3, 3))
print("Écart interquartile :", round(eiq, 3), "| limite haute :", round(limite_haute, 3))
print("Valeurs au-delà (points isolés) :", (revenu > limite_haute).sum(), "sur", len(revenu))
for regle in ["sturges", "fd"]:
    print("Nombre de classes,", regle, ":", len(np.histogram_bin_edges(revenu, bins=regle)) - 1)

fig, axes = plt.subplots(1, 3, figsize=(12, 3.8), layout="constrained")
axes[0].hist(revenu, bins=5, color="#64748b", edgecolor="white")
axes[0].set(title="5 classes : forme écrasée", xlabel="Revenu médian (10 000 $)", ylabel="Nombre de quartiers")
sns.histplot(revenu, bins="fd", stat="density", color="#0891b2", ax=axes[1])
sns.kdeplot(revenu, color="#c2410c", linewidth=2, ax=axes[1])  # Courbe de densité lissée.
axes[1].set(title="Règle de Freedman-Diaconis + densité", xlabel="Revenu médian (10 000 $)", ylabel="Densité")
sns.boxplot(x=revenu, color="#a5f3fc", flierprops={"markersize": 3}, ax=axes[2])
axes[2].set(title="Boîte : asymétrie à droite", xlabel="Revenu médian (10 000 $)")
fig.suptitle("Le revenu médian est concentré entre 2,6 et 4,7 avec une longue traîne à droite")
plt.savefig("histogramme-densite-boxplot-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils et lire la variable', 'explanation' => 'NumPy sert à appliquer les règles de choix des classes, seaborn à tracer densité et boîte. On ne garde que la colonne revenu_median du fichier, exprimée en dizaines de milliers de dollars.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Calculer les repères de la boîte', 'explanation' => 'quantile renvoie les trois quartiles. L’écart interquartile (EIQ) est Q3 moins Q1 ; la limite haute des moustaches vaut Q3 + 1,5 x EIQ. On compte ensuite les quartiers au-delà : ce sont les points isolés de la boîte.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Comparer deux règles de classes', 'explanation' => 'np.histogram_bin_edges renvoie les bornes des classes selon la règle demandée ; il y a une borne de plus que de classes, d’où le moins 1. "sturges" dépend seulement du nombre de valeurs, "fd" (Freedman-Diaconis) de l’écart interquartile.', 'line_start' => 16, 'line_end' => 17],
                    ['title' => 'Histogramme à 5 classes', 'explanation' => 'Le premier panneau montre volontairement un découpage trop grossier : les barres ne laissent rien voir de la forme.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Histogramme et densité', 'explanation' => 'histplot avec bins="fd" applique la règle de Freedman-Diaconis ; stat="density" met l’histogramme à la même échelle que la densité. kdeplot superpose la courbe de densité estimée par noyau (KDE, kernel density estimation).', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Boîte à moustaches et enregistrement', 'explanation' => 'boxplot avec x= dessine une boîte horizontale ; flierprops réduit la taille des points isolés, très nombreux ici. suptitle donne la conclusion et savefig enregistre la figure.', 'line_start' => 25, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'bins', 'role' => 'Nombre de classes, ou nom d’une règle ("sturges", "fd", "auto").', 'effect_if_increased' => 'Plus de classes : plus de détails (le pic à 15 apparaît) mais des barres plus irrégulières.', 'starting_value' => '"fd" ou "auto" pour plusieurs milliers de valeurs'],
                    ['name' => 'stat', 'role' => 'Échelle verticale de histplot : "count" (effectifs), "density" ou "percent".', 'effect_if_increased' => '"density" est nécessaire pour superposer une courbe de densité.', 'starting_value' => '"density" avec kdeplot'],
                    ['name' => 'bw_adjust (kdeplot)', 'role' => 'Multiplie la largeur de lissage de la densité (non modifiée ici, valeur 1).', 'effect_if_increased' => 'Une valeur plus grande lisse davantage et peut effacer une deuxième bosse ; plus petite, la courbe devient bruitée.', 'starting_value' => '1'],
                    ['name' => '1.5 (coefficient des moustaches)', 'role' => 'Nombre d’écarts interquartiles au-delà de la boîte où s’arrêtent les moustaches (paramètre whis de boxplot).', 'effect_if_increased' => 'Un coefficient plus grand allonge les moustaches et réduit le nombre de points isolés.', 'starting_value' => '1.5 (convention de Tukey)'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
Q1, médiane, Q3 : 2.563 3.535 4.743
Écart interquartile : 2.18 | limite haute : 8.013
Valeurs au-delà (points isolés) : 681 sur 20640
Nombre de classes, Sturges : 16 | Freedman-Diaconis : 92
OUTPUT,
                'figure' => 'histogramme-densite-boxplot-r.png',
                'figure_alt' => 'Trois panneaux ggplot2 sur le revenu médian : un histogramme gris à 5 classes de largeur 3, dominé par la classe de 3 à 6 ; un histogramme bleu à 92 classes avec une courbe de densité orange, pic vers 3, traîne à droite et petit pic à 15 ; une boîte à moustaches horizontale bleu clair avec de nombreux points isolés au-delà de 8.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
logements <- read.csv("logements_californie.csv")
revenu <- logements$revenu_median # En dizaines de milliers de dollars.

quartiles <- quantile(revenu, c(0.25, 0.5, 0.75))
eiq <- IQR(revenu) # Écart interquartile : hauteur de la boîte.
limite_haute <- quartiles[[3]] + 1.5 * eiq
cat("Q1, médiane, Q3 :", round(quartiles, 3), "\n")
cat("Écart interquartile :", round(eiq, 3), "| limite haute :", round(limite_haute, 3), "\n")
cat("Valeurs au-delà (points isolés) :", sum(revenu > limite_haute), "sur", length(revenu), "\n")
cat("Nombre de classes, Sturges :", nclass.Sturges(revenu), "| Freedman-Diaconis :", nclass.FD(revenu), "\n")

theme_set(theme_bw())
axe_x <- labs(x = "Revenu médian (10 000 $)")
g1 <- ggplot(logements, aes(x = revenu_median)) +
  geom_histogram(breaks = seq(0, 15, by = 3), fill = "#64748b", colour = "white") +
  labs(title = "5 classes : forme écrasée", y = "Nombre de quartiers") + axe_x
g2 <- ggplot(logements, aes(x = revenu_median)) +
  geom_histogram(aes(y = after_stat(density)), bins = nclass.FD(revenu), fill = "#0891b2") +
  geom_density(colour = "#c2410c", linewidth = 1) + # Courbe de densité lissée.
  labs(title = "Freedman-Diaconis + densité", y = "Densité") + axe_x
g3 <- ggplot(logements, aes(x = revenu_median, y = "")) +
  geom_boxplot(fill = "#a5f3fc", outlier.size = 0.8) +
  labs(title = "Boîte : asymétrie à droite", y = NULL) + axe_x

png("histogramme-densite-boxplot-r.png", width = 1320, height = 440, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(1, 3)))
for (i in 1:3) print(list(g1, g2, g3)[[i]], vp = grid::viewport(layout.pos.row = 1, layout.pos.col = i))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Lire la variable', 'explanation' => 'On charge ggplot2 et le fichier, puis on isole la colonne revenu_median dans un vecteur revenu pour les calculs.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Calculer les repères de la boîte', 'explanation' => 'quantile donne Q1, la médiane et Q3 ; IQR calcule directement l’écart interquartile. quartiles[[3]] extrait Q3 sans son nom. La somme de revenu > limite_haute compte les points isolés.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'Comparer deux règles de classes', 'explanation' => 'nclass.Sturges et nclass.FD, fournies avec R, proposent un nombre de classes selon la règle de Sturges ou de Freedman-Diaconis.', 'line_start' => 11, 'line_end' => 11],
                    ['title' => 'Deux histogrammes et une densité', 'explanation' => 'axe_x est un morceau de graphique réutilisable ajouté aux trois panneaux. breaks fixe des bornes de classes explicites (0, 3, 6, 9, 12, 15). Dans le deuxième panneau, after_stat(density) met l’histogramme à l’échelle de la densité pour pouvoir y superposer geom_density.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Boîte à moustaches', 'explanation' => 'Avec revenu_median en x et une constante vide en y, geom_boxplot dessine une seule boîte horizontale. outlier.size réduit la taille des nombreux points isolés.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'Comme dans la fiche précédente, grid découpe l’image en trois colonnes et la boucle imprime chaque graphique dans sa case. invisible(dev.off()) ferme le fichier PNG.', 'line_start' => 26, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'bins / breaks', 'role' => 'bins donne un nombre de classes, breaks les bornes exactes des classes.', 'effect_if_increased' => 'Des bornes explicites évitent que ggplot2 centre la première classe sur le minimum (classe débordant sous zéro).', 'starting_value' => 'bins = nclass.FD(x) pour un grand échantillon'],
                    ['name' => 'after_stat(density)', 'role' => 'Remplace les effectifs par une densité sur l’axe vertical de l’histogramme.', 'effect_if_increased' => 'Indispensable pour comparer l’histogramme et geom_density sur la même échelle.', 'starting_value' => 'Avec geom_density'],
                    ['name' => 'adjust (geom_density)', 'role' => 'Multiplie la largeur de lissage de la densité (non modifié ici, valeur 1).', 'effect_if_increased' => 'Plus grand : courbe plus lisse qui peut cacher une bosse ; plus petit : courbe bruitée.', 'starting_value' => '1'],
                    ['name' => 'coef (geom_boxplot)', 'role' => 'Longueur des moustaches en nombre d’écarts interquartiles.', 'effect_if_increased' => 'Une valeur plus grande réduit le nombre de points isolés.', 'starting_value' => '1.5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'diagramme-barres',
        'title' => 'Diagrammes en barres, et pourquoi éviter le camembert',
        'level' => 'debutant',
        'summary' => 'Représenter une variable qualitative par des barres triées, en effectifs ou en proportions, et croiser deux variables avec des barres groupées ou empilées.',
        'principle' => 'Un diagramme en barres dessine une barre par modalité d’une variable qualitative ; sa longueur est l’effectif ou la proportion de la modalité. Trier les barres par longueur rend le classement lisible au premier coup d’œil, sauf si les modalités ont un ordre naturel (1re, 2e, 3e classe). Pour croiser deux variables qualitatives, on place les barres côte à côte (barres groupées), ce qui compare des effectifs, ou on les empile en les ramenant à 100 % (barres empilées), ce qui compare des proportions entre groupes de tailles différentes. Le camembert (diagramme circulaire) code les valeurs par des angles et des surfaces : l’œil humain compare mal les angles, surtout au-delà de trois parts, alors qu’il compare très bien des longueurs alignées sur une même base. C’est pourquoi on lui préfère presque toujours les barres.',
        'when_to_use' => [
            'Pour montrer la répartition d’une variable qualitative : effectifs ou parts de chaque modalité.',
            'Pour comparer une proportion (taux de survie, taux de réponse) entre plusieurs groupes : barres empilées à 100 %.',
            'Pour visualiser un tableau croisé avant un test du khi-deux.',
        ],
        'when_to_avoid' => [
            'La variable est quantitative continue : utilisez un histogramme, pas une barre par valeur.',
            'Vous voulez représenter une moyenne avec sa dispersion : une barre cache la distribution, préférez des boîtes ou des points.',
            'Il y a des dizaines de modalités : regroupez les plus rares dans « autres » ou ne gardez que les principales.',
        ],
        'result_reading' => 'Les proportions montrent que l’équipage représente 40,2 % des 2 201 personnes, la 3e classe 32,1 %, la 1re 14,8 % et la 2e 12,9 %. Le tableau croisé donne les effectifs des barres groupées : en 1re classe, 203 survivants contre 122 décès ; dans l’équipage, 212 survivants contre 673 décès. En effectifs, l’équipage compte plus de survivants que la 1re classe ; les barres empilées à 100 % corrigent cette impression en comparant les taux : 62,5 % de survie en 1re classe, 41,4 % en 2e, 25,2 % en 3e et 24,0 % dans l’équipage. Les deux types de barres répondent donc à deux questions différentes : « combien ? » et « dans quelle proportion ? ».',
        'report_sentence' => 'Le taux de survie diminue avec la classe : [62,5] % en 1re classe, [41,4] % en 2e, [25,2] % en 3e et [24,0] % pour l’équipage ([2 201] personnes au total).',
        'common_errors' => [
            'Comparer des effectifs bruts entre groupes de tailles très différentes, au lieu de comparer des proportions.',
            'Faire commencer l’axe des barres ailleurs qu’à zéro : la longueur des barres ne serait plus proportionnelle aux valeurs.',
            'Utiliser un camembert à huit parts ou en 3D : les petites parts deviennent illisibles et la perspective déforme les surfaces.',
            'Empiler des barres en effectifs avec plus de deux ou trois segments : seuls le premier segment et le total restent comparables.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'etape-explorer', 'outil-pandas', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-matplotlib',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'sample_output' => <<<'OUTPUT'
classe
equipage    40.2
3e          32.1
1re         14.8
2e          12.9
Name: proportion, dtype: float64
survie    non  oui
classe
1re       122  203
2e        167  118
3e        528  178
equipage  673  212
survie     non   oui
classe
equipage  76.0  24.0
3e        74.8  25.2
2e        58.6  41.4
1re       37.5  62.5
OUTPUT,
                'figure' => 'diagramme-barres-py.png',
                'figure_alt' => 'Trois panneaux sur les 2 201 personnes du Titanic : des barres horizontales bleues triées des effectifs par classe, de l’équipage (885) à la 2e classe (285) ; des barres groupées grises (non) et bleues (oui) où seule la 1re classe a plus de survivants que de décès ; des barres horizontales empilées à 100 % où la part bleue des survivants va de 62,5 % en 1re classe à 24 % pour l’équipage.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd

titanic = pd.read_csv("titanic.csv")

effectifs = titanic["classe"].value_counts()  # Déjà trié du plus grand au plus petit.
print((titanic["classe"].value_counts(normalize=True) * 100).round(1))
croise = pd.crosstab(titanic["classe"], titanic["survie"])
print(croise)
taux = pd.crosstab(titanic["classe"], titanic["survie"], normalize="index") * 100
taux = taux.sort_values("oui")  # Classes triées par taux de survie.
print(taux.round(1))

couleurs = {"non": "#64748b", "oui": "#0891b2"}
fig, axes = plt.subplots(1, 3, figsize=(13, 4), layout="constrained")
axes[0].barh(effectifs.index[::-1], effectifs.values[::-1], color="#0891b2")
axes[0].set(title="Effectifs, barres triées", xlabel="Nombre de personnes", ylabel="Classe")
croise.plot.bar(ax=axes[1], color=couleurs, rot=0)  # Barres groupées.
axes[1].set(title="Barres groupées : effectifs", xlabel="Classe", ylabel="Nombre de personnes")
axes[1].legend(title="Survie")
taux.plot.barh(stacked=True, ax=axes[2], color=couleurs, legend=False)  # Empilées à 100 %.
axes[2].set(title="Barres empilées : proportions", xlabel="Part des personnes (%)", ylabel="Classe")
fig.suptitle("La 1re classe est la seule où plus de la moitié des personnes ont survécu")
plt.savefig("diagramme-barres-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Lire les données', 'explanation' => 'titanic.csv contient une ligne par personne et quatre variables qualitatives : classe, sexe, âge (enfant ou adulte) et survie.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Effectifs et proportions', 'explanation' => 'value_counts compte les personnes par classe et les trie par effectif décroissant ; avec normalize=True, il renvoie des proportions que l’on multiplie par 100.', 'line_start' => 8, 'line_end' => 9],
                    ['title' => 'Croiser classe et survie', 'explanation' => 'crosstab construit le tableau croisé des effectifs. Avec normalize="index", chaque ligne est divisée par son total : on obtient le pourcentage de survivants dans chaque classe. sort_values("oui") trie les classes par taux de survie.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Barres triées', 'explanation' => 'Un dictionnaire associe une couleur à chaque modalité de survie. barh dessine des barres horizontales, plus faciles à lire quand les libellés sont longs ; [::-1] inverse l’ordre pour que la plus grande barre soit en haut.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Barres groupées et empilées', 'explanation' => 'La méthode plot.bar de pandas dessine une barre par colonne du tableau croisé, côte à côte ; rot=0 garde les libellés horizontaux. plot.barh avec stacked=True empile les pourcentages, qui totalisent 100 % par classe.', 'line_start' => 20, 'line_end' => 24],
                    ['title' => 'Titre et enregistrement', 'explanation' => 'Le titre général énonce la conclusion, puis savefig écrit l’image.', 'line_start' => 25, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'normalize', 'role' => 'Ramène les effectifs à des proportions ("index" : par ligne, "columns" : par colonne, True : sur le total).', 'effect_if_increased' => 'Le choix de la direction change la question : part de survivants par classe, ou part de chaque classe parmi les survivants.', 'starting_value' => '"index" pour comparer les groupes'],
                    ['name' => 'stacked', 'role' => 'Empile les barres au lieu de les placer côte à côte.', 'effect_if_increased' => 'True compare des parts d’un total ; False compare les segments entre eux.', 'starting_value' => 'True avec des pourcentages'],
                    ['name' => 'rot', 'role' => 'Angle des libellés de l’axe x, en degrés.', 'effect_if_increased' => '45 ou 90 évite les chevauchements de libellés longs ; des barres horizontales sont souvent une meilleure solution.', 'starting_value' => '0'],
                    ['name' => 'color', 'role' => 'Couleur unique ou dictionnaire modalité vers couleur.', 'effect_if_increased' => 'Un dictionnaire garantit la même couleur pour la même modalité dans tous les panneaux.', 'starting_value' => 'Un dictionnaire partagé'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'

     1re       2e       3e equipage
    14.8     12.9     32.1     40.2

           non oui
  1re      122 203
  2e       167 118
  3e       528 178
  equipage 673 212

            non  oui
  equipage 76.0 24.0
  3e       74.8 25.2
  2e       58.6 41.4
  1re      37.5 62.5
OUTPUT,
                'figure' => 'diagramme-barres-r.png',
                'figure_alt' => 'Trois panneaux ggplot2 sur le Titanic : des barres horizontales bleues triées des effectifs, de l’équipage (885) à la 2e classe (285) ; des barres groupées grises et bleues des décès et des survivants par classe ; des barres horizontales empilées à 100 %, triées par taux de survie, la 1re classe en haut avec la plus grande part bleue (survivants) et l’équipage en bas.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
titanic <- read.csv("titanic.csv")

print(round(prop.table(table(titanic$classe)) * 100, 1))
croise <- table(titanic$classe, titanic$survie)
print(croise)
taux <- round(prop.table(croise, margin = 1) * 100, 1) # Pourcentages par ligne.
print(taux[order(taux[, "oui"]), ])

theme_set(theme_bw())
couleurs <- c(non = "#64748b", oui = "#0891b2")
# reorder trie les classes selon leur effectif.
g1 <- ggplot(titanic, aes(y = reorder(classe, classe, FUN = length))) +
  geom_bar(fill = "#0891b2") +
  labs(title = "Effectifs, barres triées", x = "Nombre de personnes", y = NULL)
g2 <- ggplot(titanic, aes(x = classe, fill = survie)) +
  geom_bar(position = "dodge") + # Barres groupées.
  scale_fill_manual(values = couleurs) +
  labs(title = "Barres groupées : effectifs", x = "Classe", y = "Nombre de personnes", fill = "Survie")
g3 <- ggplot(titanic, aes(y = reorder(classe, survie == "oui"), fill = survie)) +
  geom_bar(position = "fill") + # Barres empilées ramenées à 100 %.
  scale_x_continuous(labels = function(p) paste0(p * 100, " %")) +
  scale_fill_manual(values = couleurs) +
  labs(title = "Barres empilées : proportions", x = "Part des personnes", y = "Classe", fill = "Survie")

png("diagramme-barres-r.png", width = 1430, height = 440, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(1, 3)))
for (i in 1:3) print(list(g1, g2, g3)[[i]], vp = grid::viewport(layout.pos.row = 1, layout.pos.col = i))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Lire les données', 'explanation' => 'read.csv charge le fichier : une ligne par personne, quatre variables qualitatives.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Proportions et tableau croisé', 'explanation' => 'table compte les effectifs, prop.table les transforme en proportions. Avec margin = 1, chaque ligne du tableau croisé est divisée par son total : on obtient le pourcentage de survivants par classe. order trie les lignes par taux de survie.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Barres triées', 'explanation' => 'reorder(classe, classe, FUN = length) range les modalités selon leur nombre de lignes : la plus fréquente se retrouve en haut. Placer la variable en y donne des barres horizontales.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Barres groupées', 'explanation' => 'fill = survie colore les barres selon la survie ; position = "dodge" les place côte à côte. scale_fill_manual impose les couleurs choisies.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Barres empilées à 100 %', 'explanation' => 'position = "fill" empile les segments et ramène chaque barre à 1 (100 %). reorder(classe, survie == "oui") trie les classes par proportion de survivants. La fonction passée à labels écrit les graduations en pourcentage.', 'line_start' => 20, 'line_end' => 24],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'grid place les trois graphiques sur une ligne dans le fichier PNG, puis invisible(dev.off()) ferme le fichier.', 'line_start' => 26, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'position', 'role' => 'Disposition des barres de même x : "stack" (empilées), "dodge" (côte à côte) ou "fill" (empilées à 100 %).', 'effect_if_increased' => '"dodge" compare des effectifs, "fill" des proportions.', 'starting_value' => '"fill" pour comparer des taux'],
                    ['name' => 'reorder', 'role' => 'Réordonne les modalités d’un facteur selon une statistique calculée sur une autre variable.', 'effect_if_increased' => 'FUN = length trie par effectif ; la moyenne par défaut d’une condition (survie == "oui") trie par proportion.', 'starting_value' => 'Selon le message à transmettre'],
                    ['name' => 'margin', 'role' => 'Direction de prop.table : 1 pour les lignes, 2 pour les colonnes.', 'effect_if_increased' => 'margin = 2 donnerait la répartition des classes parmi les survivants et parmi les décédés.', 'starting_value' => '1'],
                    ['name' => 'scale_fill_manual(values)', 'role' => 'Couleurs associées à chaque modalité.', 'effect_if_increased' => 'Un vecteur nommé garantit la même couleur pour « oui » dans tous les panneaux.', 'starting_value' => 'Un vecteur nommé partagé'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nuage-points-correlation',
        'title' => 'Nuages de points et matrices de corrélation',
        'level' => 'debutant',
        'summary' => 'Visualiser le lien entre deux variables quantitatives par un nuage de points coloré par groupe, et résumer toutes les corrélations d’un tableau par une carte de chaleur.',
        'principle' => 'Le nuage de points place chaque observation selon deux variables quantitatives. On y lit la direction du lien (les deux montent ensemble, ou l’une baisse quand l’autre monte), sa forme (droite ou courbe), sa force (points serrés ou dispersés) et les observations atypiques. Colorer les points selon un groupe ajoute une troisième variable qualitative et révèle parfois des sous-populations. Quand il y a beaucoup de variables, on calcule le coefficient de corrélation de Pearson r pour chaque couple : il va de -1 (lien linéaire décroissant parfait) à +1 (lien linéaire croissant parfait), 0 signifiant l’absence de lien linéaire. La matrice de corrélation est affichée comme une carte de chaleur (heatmap) avec une échelle de couleurs divergente centrée sur 0. Elle sert à repérer les variables redondantes, mais un coefficient ne remplace jamais le nuage : il ne voit ni les courbes, ni les groupes.',
        'when_to_use' => [
            'Pour explorer le lien entre deux variables quantitatives avant une régression ou un calcul de corrélation.',
            'Pour repérer des groupes ou des valeurs atypiques en ajoutant une couleur par catégorie.',
            'Matrice de corrélation : pour repérer d’un coup d’œil les variables très liées (multicolinéarité) parmi une dizaine de variables.',
        ],
        'when_to_avoid' => [
            'Les données comptent des dizaines de milliers de points : réduisez la taille et l’opacité des points, ou passez à une carte de densité (hexbin).',
            'Le lien n’est pas linéaire : le r de Pearson le sous-estime, utilisez une corrélation de rang (Spearman) et regardez le nuage.',
            'Vous voulez conclure à une causalité : une corrélation, même forte, ne dit pas laquelle des variables agit sur l’autre.',
        ],
        'result_reading' => 'La matrice montre une corrélation très forte entre longueur et largeur du pétale (0,96) et entre longueur du sépale et longueur du pétale (0,87). La largeur du sépale est faiblement liée aux autres mesures, avec des coefficients négatifs (-0,12 avec la longueur du sépale, -0,43 avec la longueur du pétale). Pourtant, calculée à l’intérieur de chaque espèce, la corrélation entre longueur et largeur du sépale est positive : 0,74 pour setosa, 0,53 pour versicolor et 0,46 pour virginica. Le nuage coloré explique ce paradoxe (paradoxe de Simpson) : les setosa ont des sépales courts mais larges, et ce décalage entre espèces masque le lien positif présent dans chaque groupe. Sans la couleur, on conclurait à tort à une absence de lien.',
        'report_sentence' => 'Toutes espèces confondues, la longueur et la largeur du sépale semblent non corrélées (r = [-0,12]), mais la corrélation est positive au sein de chaque espèce (r de [0,46] à [0,74]) : le regroupement des espèces masque le lien.',
        'common_errors' => [
            'Calculer une corrélation sur des groupes mélangés sans regarder le nuage coloré par groupe (paradoxe de Simpson).',
            'Utiliser une palette de couleurs non centrée sur 0 pour une matrice de corrélation : une corrélation nulle paraît alors forte.',
            'Lire la diagonale de la matrice (toujours 1) ou la moitié symétrique comme des informations supplémentaires.',
            'Interpréter un r proche de 0 comme une absence de lien, alors qu’un lien en U donne aussi un r proche de 0.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'objectif-liaison', 'domaine-visualisation', 'etape-explorer', 'outil-seaborn', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-seaborn',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib', 'seaborn'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'sample_output' => <<<'OUTPUT'
              long. sépale  larg. sépale  long. pétale  larg. pétale
long. sépale          1.00         -0.12          0.87          0.82
larg. sépale         -0.12          1.00         -0.43         -0.37
long. pétale          0.87         -0.43          1.00          0.96
larg. pétale          0.82         -0.37          0.96          1.00
Corrélation longueur/largeur de sépale par espèce :
  setosa : 0.74
  versicolor : 0.53
  virginica : 0.46
OUTPUT,
                'figure' => 'nuage-points-correlation-py.png',
                'figure_alt' => 'À gauche, un nuage de points de la largeur du sépale en fonction de sa longueur, coloré par espèce : les setosa (bleu) forment un groupe en haut à gauche, versicolor (orange) et virginica (violet) plus bas et à droite, chaque groupe montant vers la droite. À droite, une carte de chaleur rouge et bleu des corrélations entre les quatre mesures, avec les valeurs écrites, de -0,43 à 0,96 hors diagonale.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd
import seaborn as sns

iris = pd.read_csv("iris.csv")
mesures = iris.drop(columns="espece")
mesures.columns = ["long. sépale", "larg. sépale", "long. pétale", "larg. pétale"]

correlations = mesures.corr(method="pearson")
print(correlations.round(2))
print("Corrélation longueur/largeur de sépale par espèce :")
for espece, groupe in iris.groupby("espece"):
    r = groupe["longueur_sepale"].corr(groupe["largeur_sepale"])
    print(" ", espece, ":", round(r, 2))

fig, axes = plt.subplots(1, 2, figsize=(12, 4.8), layout="constrained")
sns.scatterplot(data=iris, x="longueur_sepale", y="largeur_sepale", hue="espece",
                palette=["#0891b2", "#c2410c", "#6366f1"], ax=axes[0])
axes[0].set(title="Dans chaque espèce, les deux mesures montent ensemble",
            xlabel="Longueur du sépale (cm)", ylabel="Largeur du sépale (cm)")
axes[0].legend(title="Espèce")
sns.heatmap(correlations, annot=True, fmt=".2f", cmap="RdBu_r", vmin=-1, vmax=1,
            square=True, ax=axes[1])  # Échelle centrée sur 0.
axes[1].set(title="Matrice de corrélation de Pearson (toutes espèces)")
plt.savefig("nuage-points-correlation-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Lire les données et nommer les mesures', 'explanation' => 'On retire la colonne espece (qualitative) pour ne garder que les quatre mesures, renommées en libellés courts qui tiendront sur les axes de la carte de chaleur.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Matrice de corrélation', 'explanation' => 'corr calcule le coefficient de Pearson pour chaque couple de colonnes ; le résultat est un tableau carré et symétrique, avec des 1 sur la diagonale.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Corrélation à l’intérieur de chaque espèce', 'explanation' => 'groupby("espece") parcourt les trois sous-tableaux ; pour chacun, corr entre deux colonnes donne la corrélation propre à l’espèce.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Nuage coloré par groupe', 'explanation' => 'scatterplot de seaborn prend le tableau et les noms de colonnes ; hue="espece" attribue une couleur par espèce et crée la légende, palette fixe les trois couleurs.', 'line_start' => 18, 'line_end' => 23],
                    ['title' => 'Carte de chaleur', 'explanation' => 'heatmap colore chaque case selon sa valeur ; annot=True écrit le coefficient dans la case. vmin=-1 et vmax=1 centrent la palette divergente RdBu_r sur 0 (blanc) : bleu pour les liens négatifs, rouge pour les positifs.', 'line_start' => 24, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Type de corrélation : "pearson" (linéaire), "spearman" ou "kendall" (rangs).', 'effect_if_increased' => '"spearman" détecte aussi les liens monotones non linéaires et résiste mieux aux valeurs extrêmes.', 'starting_value' => '"pearson", puis comparer avec "spearman"'],
                    ['name' => 'hue', 'role' => 'Colonne qualitative qui fixe la couleur des points.', 'effect_if_increased' => 'Au-delà de 5 ou 6 groupes, les couleurs deviennent difficiles à distinguer : préférez des facettes.', 'starting_value' => 'La variable de groupe'],
                    ['name' => 'vmin, vmax et cmap', 'role' => 'Bornes et palette de couleurs de la carte de chaleur.', 'effect_if_increased' => 'Sans bornes fixées à -1 et 1, la palette s’étire sur les valeurs observées et le blanc ne correspond plus à 0.', 'starting_value' => '-1, 1 et une palette divergente'],
                    ['name' => 'annot et fmt', 'role' => 'Écrit la valeur dans chaque case et en fixe le format.', 'effect_if_increased' => 'Indispensable pour lire les valeurs exactes ; au-delà d’une quinzaine de variables, le texte devient illisible.', 'starting_value' => 'True et ".2f"'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
             long. sépale larg. sépale long. pétale larg. pétale
long. sépale         1.00        -0.12         0.87         0.82
larg. sépale        -0.12         1.00        -0.43        -0.37
long. pétale         0.87        -0.43         1.00         0.96
larg. pétale         0.82        -0.37         0.96         1.00
Corrélation longueur/largeur de sépale par espèce :
    setosa versicolor  virginica
      0.74       0.53       0.46
OUTPUT,
                'figure' => 'nuage-points-correlation-r.png',
                'figure_alt' => 'À gauche, un nuage de points ggplot2 de la largeur du sépale selon sa longueur, coloré par espèce, où setosa (bleu) se détache en haut à gauche et chaque espèce forme un nuage montant. À droite, une carte de chaleur des corrélations entre les quatre mesures, rouge pour les valeurs positives (jusqu’à 0,96) et bleu clair pour les négatives (jusqu’à -0,43), avec les coefficients écrits dans les cases.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
iris <- read.csv("iris.csv")
mesures <- iris[, 1:4]
names(mesures) <- c("long. sépale", "larg. sépale", "long. pétale", "larg. pétale")

correlations <- cor(mesures, method = "pearson")
print(round(correlations, 2))
cat("Corrélation longueur/largeur de sépale par espèce :\n")
print(round(sapply(split(iris, iris$espece), function(g) cor(g$longueur_sepale, g$largeur_sepale)), 2))

theme_set(theme_bw())
g1 <- ggplot(iris, aes(x = longueur_sepale, y = largeur_sepale, colour = espece)) +
  geom_point() +
  scale_colour_manual(values = c("#0891b2", "#c2410c", "#6366f1")) +
  labs(title = "Dans chaque espèce, les mesures montent ensemble",
       x = "Longueur du sépale (cm)", y = "Largeur du sépale (cm)", colour = "Espèce")
# Format long : une ligne par couple de variables.
tuiles <- as.data.frame(as.table(correlations))
g2 <- ggplot(tuiles, aes(x = Var1, y = Var2, fill = Freq)) +
  geom_tile(colour = "white") +
  geom_text(aes(label = sprintf("%.2f", Freq))) +
  scale_fill_gradient2(low = "#0891b2", mid = "white", high = "#be123c", limits = c(-1, 1)) +
  labs(title = "Corrélations de Pearson (toutes espèces)", x = NULL, y = NULL, fill = "r")

png("nuage-points-correlation-r.png", width = 1320, height = 520, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(1, 2)))
print(g1, vp = grid::viewport(layout.pos.row = 1, layout.pos.col = 1))
print(g2, vp = grid::viewport(layout.pos.row = 1, layout.pos.col = 2))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Lire les données', 'explanation' => 'Les quatre premières colonnes sont les mesures ; on les copie dans mesures avec des noms courts pour la carte de chaleur.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Corrélations globales et par espèce', 'explanation' => 'cor calcule la matrice de Pearson. split découpe le tableau par espèce et sapply applique à chaque morceau une fonction qui calcule la corrélation entre longueur et largeur du sépale.', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Nuage coloré par groupe', 'explanation' => 'colour = espece dans aes attribue une couleur par espèce ; scale_colour_manual fixe les trois couleurs et labs nomme la légende.', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Mettre la matrice au format long', 'explanation' => 'ggplot2 attend une ligne par case : as.table puis as.data.frame transforment la matrice 4 x 4 en 16 lignes (Var1, Var2, Freq), Freq contenant le coefficient.', 'line_start' => 17, 'line_end' => 18],
                    ['title' => 'Carte de chaleur', 'explanation' => 'geom_tile dessine une case par ligne, geom_text y écrit le coefficient avec deux décimales. scale_fill_gradient2 crée une palette divergente : blanc au milieu (0), bleu pour -1, rouge pour +1 ; limits fixe ces bornes.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'Les deux graphiques sont placés côte à côte avec grid dans le fichier PNG, puis le fichier est fermé.', 'line_start' => 25, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Type de corrélation de cor : "pearson", "spearman" ou "kendall".', 'effect_if_increased' => '"spearman" travaille sur les rangs et capte les liens monotones non linéaires.', 'starting_value' => '"pearson"'],
                    ['name' => 'colour (dans aes)', 'role' => 'Variable qui fixe la couleur des points.', 'effect_if_increased' => 'Une variable quantitative donnerait un dégradé plutôt que des couleurs distinctes.', 'starting_value' => 'La variable de groupe'],
                    ['name' => 'limits', 'role' => 'Bornes de l’échelle de couleurs de la carte de chaleur.', 'effect_if_increased' => 'Sans limits = c(-1, 1), la palette s’ajuste aux valeurs observées et le blanc ne signifie plus 0.', 'starting_value' => 'c(-1, 1)'],
                    ['name' => 'low, mid, high', 'role' => 'Couleurs des valeurs négatives, nulles et positives.', 'effect_if_increased' => 'Un couple bleu et rouge reste lisible par la plupart des personnes daltoniennes, contrairement à vert et rouge.', 'starting_value' => 'Bleu, blanc, rouge'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'graphique-serie-temporelle',
        'title' => 'Représenter une série temporelle',
        'level' => 'intermediaire',
        'summary' => 'Tracer une série chronologique, faire apparaître sa tendance par une moyenne mobile sur 12 mois et sa saisonnalité en superposant les années.',
        'principle' => 'Une série temporelle est une suite de mesures ordonnées dans le temps ; on la représente par une courbe avec le temps en abscisse. Deux composantes se lisent à l’œil. La tendance est l’évolution de fond, sur plusieurs années : une moyenne mobile sur 12 mois la fait apparaître, car chaque point devient la moyenne d’une année entière autour de lui, ce qui efface les variations saisonnières. La saisonnalité est le motif qui se répète chaque année ; pour la voir, on superpose les années en mettant le mois en abscisse (graphique saisonnier). La moyenne par mois résume ce profil. Ces graphiques précèdent toute décomposition ou modélisation (lissage exponentiel, SARIMA).',
        'when_to_use' => [
            'Pour découvrir une série mensuelle ou quotidienne : tendance, saisonnalité, ruptures, valeurs atypiques.',
            'Pour choisir un modèle de prévision : une saisonnalité dont l’amplitude grandit avec le niveau suggère un modèle multiplicatif ou une transformation logarithmique.',
            'Pour présenter une évolution dans un rapport, avec la tendance mise en valeur et la série brute en arrière-plan.',
        ],
        'when_to_avoid' => [
            'Les dates ne sont pas régulièrement espacées ou contiennent des trous non signalés : la moyenne mobile mélange alors des périodes différentes.',
            'La série est très courte (moins de deux ou trois cycles) : on ne peut pas distinguer saisonnalité et hasard.',
            'Vous comparez des séries d’ordres de grandeur très différents sur un même axe : normalisez-les (base 100) ou utilisez des panneaux séparés.',
        ],
        'result_reading' => 'Le trafic moyen passe de 127 milliers de passagers par mois en 1949 à 476 milliers en 1960, soit presque quatre fois plus. La moyenne mobile sur 12 mois commence à 126,7 et ne montre que cette croissance régulière, sans les vagues saisonnières. Le profil saisonnier culmine en juillet (351,3) et août (351,1) et touche ses minimums en novembre (232,8) et février (235,0). Sur le graphique saisonnier, les douze années ont la même forme mais les écarts entre été et hiver s’élargissent avec le temps : en 1960, la courbe orange monte de 390 à plus de 600. Cette amplitude qui grandit avec le niveau est le signe d’une saisonnalité multiplicative.',
        'report_sentence' => 'Le nombre mensuel de passagers est passé de [127] milliers en moyenne en 1949 à [476] milliers en 1960 ; la série présente une forte saisonnalité, avec un pic en juillet et août, dont l’amplitude augmente avec le niveau.',
        'common_errors' => [
            'Laisser les dates sous forme de texte : l’axe n’est alors plus un axe de temps et les mois peuvent être mal triés.',
            'Utiliser une moyenne mobile d’une longueur différente de la période saisonnière (par exemple 5 mois) : la saisonnalité n’est pas effacée.',
            'Tracer la série avec des barres ou des points non reliés, qui cachent la continuité de l’évolution.',
            'Oublier que la moyenne mobile centrée perd six mois au début et à la fin de la série.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'domaine-series-temporelles', 'etape-explorer', 'outil-pandas', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-matplotlib',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'sample_output' => <<<'OUTPUT'
Moyenne annuelle (milliers) : {1949: 127.0, 1960: 476.0}
Moyenne mobile, premières valeurs : [126.7, 126.9, 127.6]
Profil saisonnier (moyenne par mois) :
mois
1     241.8
2     235.0
3     270.2
4     267.1
5     271.8
6     311.7
7     351.3
8     351.1
9     302.4
10    266.6
11    232.8
12    261.8
OUTPUT,
                'figure' => 'graphique-serie-temporelle-py.png',
                'figure_alt' => 'Deux panneaux superposés. En haut, la courbe grise des passagers mensuels de 1949 à 1960, en dents de scie de plus en plus hautes, et la moyenne mobile sur 12 mois en bleu épais qui monte régulièrement d’environ 125 à 475 milliers. En bas, douze courbes grises, une par année, de janvier à décembre, toutes avec un sommet en juillet et août ; l’année 1960 en orange, au-dessus, culmine à plus de 600 milliers.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd

serie = pd.read_csv("passagers_aeriens.csv")
serie["mois"] = pd.to_datetime(serie["mois"], format="%Y-%m")  # Texte AAAA-MM vers date.
serie = serie.set_index("mois")["passagers"]

tendance = serie.rolling(window=12, center=True).mean()  # Moyenne mobile sur 12 mois.
par_mois = serie.groupby(serie.index.month).mean()  # Profil saisonnier moyen.
print("Moyenne annuelle (milliers) :", serie.groupby(serie.index.year).mean().round(0).iloc[[0, -1]].to_dict())
print("Moyenne mobile, premières valeurs :", tendance.dropna().head(3).round(1).tolist())
print("Profil saisonnier (moyenne par mois) :")
print(par_mois.round(1).to_string())

fig, axes = plt.subplots(2, 1, figsize=(9, 7), layout="constrained")
axes[0].plot(serie.index, serie, color="#94a3b8", label="Passagers mensuels")
axes[0].plot(tendance.index, tendance, color="#0891b2", linewidth=2.5, label="Moyenne mobile 12 mois")
axes[0].set(title="Le trafic augmente chaque année, avec des pics d’été de plus en plus hauts",
            xlabel="Date", ylabel="Passagers (milliers)")
axes[0].legend()
for annee, valeurs in serie.groupby(serie.index.year):
    couleur = "#c2410c" if annee == 1960 else "#cbd5e1"
    axes[1].plot(range(1, 13), valeurs.values, color=couleur, linewidth=1.5)
axes[1].set_xticks(range(1, 13), ["jan", "fév", "mar", "avr", "mai", "juin", "juil", "août", "sep", "oct", "nov", "déc"])
axes[1].set(title="Saisonnalité : un sommet en juillet et août (1960 en orange)",
            xlabel="Mois", ylabel="Passagers (milliers)")
plt.savefig("graphique-serie-temporelle-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Lire la série et convertir les dates', 'explanation' => 'Le fichier contient une colonne mois au format texte AAAA-MM. to_datetime la convertit en vraies dates grâce à format. set_index place ces dates en index : on obtient une série temporelle pandas, indexée par le temps.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Tendance et profil saisonnier', 'explanation' => 'rolling(window=12, center=True).mean() remplace chaque mois par la moyenne des 12 mois qui l’entourent : les variations saisonnières s’annulent. groupby(serie.index.month) regroupe tous les janviers, tous les févriers, etc., et mean donne le profil moyen.', 'line_start' => 10, 'line_end' => 11],
                    ['title' => 'Afficher quelques chiffres', 'explanation' => 'La moyenne par année (index.year) est affichée pour la première et la dernière année avec iloc[[0, -1]]. dropna retire les mois du début, sans moyenne mobile, avant d’afficher les trois premières valeurs.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Courbe et moyenne mobile', 'explanation' => 'Le premier panneau trace la série brute en gris clair, en arrière-plan, et la tendance en bleu épais, au premier plan : la couleur et l’épaisseur hiérarchisent l’information. label alimente la légende.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Graphique saisonnier', 'explanation' => 'La boucle trace une courbe par année, avec les mois 1 à 12 en abscisse. Toutes les années sont en gris clair sauf 1960, en orange, pour montrer l’amplification des pics. set_xticks remplace les numéros par des noms de mois en français.', 'line_start' => 23, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => 'window', 'role' => 'Nombre de mois moyennés par la moyenne mobile.', 'effect_if_increased' => 'Une fenêtre plus longue lisse davantage ; pour effacer la saisonnalité, elle doit être égale à la période (12 pour des mois).', 'starting_value' => '12'],
                    ['name' => 'center', 'role' => 'Centre la fenêtre sur le mois au lieu de la placer avant lui.', 'effect_if_increased' => 'False donnerait une moyenne des 12 derniers mois, en retard de six mois sur la tendance.', 'starting_value' => 'True pour décrire, False pour un suivi en temps réel'],
                    ['name' => 'format', 'role' => 'Modèle de lecture des dates : %Y pour l’année, %m pour le mois.', 'effect_if_increased' => 'Un format explicite évite les erreurs d’interprétation (jour et mois inversés).', 'starting_value' => '"%Y-%m"'],
                    ['name' => 'linewidth', 'role' => 'Épaisseur des courbes.', 'effect_if_increased' => 'Une courbe plus épaisse attire l’œil : réservez-la à l’information principale.', 'starting_value' => '1.5 à 2.5'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
Moyenne annuelle 1949 et 1960 (milliers) : 127 476
Moyenne mobile, premières valeurs : 126.7 126.9 127.6
Profil saisonnier (moyenne par mois) :
    1     2     3     4     5     6     7     8     9    10    11    12
241.8 235.0 270.2 267.1 271.8 311.7 351.3 351.1 302.4 266.6 232.8 261.8
OUTPUT,
                'figure' => 'graphique-serie-temporelle-r.png',
                'figure_alt' => 'Deux panneaux ggplot2. En haut, la série mensuelle de passagers de 1949 à 1960 en gris fin, en dents de scie croissantes, avec la moyenne mobile sur 12 mois en bleu épais qui monte régulièrement ; la légende est au-dessus. En bas, une courbe grise par année de janvier à décembre, toutes avec un sommet en juillet et août, et l’année 1960 en orange au-dessus des autres, culminant à plus de 600 milliers.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
serie <- read.csv("passagers_aeriens.csv")
serie$date <- as.Date(paste0(serie$mois, "-01")) # Texte AAAA-MM vers date.
serie$annee <- as.integer(format(serie$date, "%Y"))
serie$mois_num <- as.integer(format(serie$date, "%m"))

# Moyenne mobile centrée sur 12 mois (NA aux deux extrémités).
serie$tendance <- as.numeric(stats::filter(serie$passagers, rep(1 / 12, 12), sides = 2))
par_mois <- tapply(serie$passagers, serie$mois_num, mean) # Profil saisonnier moyen.
cat("Moyenne annuelle 1949 et 1960 (milliers) :", round(tapply(serie$passagers, serie$annee, mean)[c(1, 12)]), "\n")
cat("Moyenne mobile, premières valeurs :", round(head(na.omit(serie$tendance), 3), 1), "\n")
cat("Profil saisonnier (moyenne par mois) :\n")
print(round(par_mois, 1))

theme_set(theme_bw())
g1 <- ggplot(serie, aes(x = date)) +
  geom_line(aes(y = passagers, colour = "Passagers mensuels")) +
  geom_line(aes(y = tendance, colour = "Moyenne mobile 12 mois"), linewidth = 1.2, na.rm = TRUE) +
  scale_colour_manual(values = c("Passagers mensuels" = "#94a3b8", "Moyenne mobile 12 mois" = "#0891b2")) +
  labs(title = "Le trafic augmente chaque année, avec des pics d’été de plus en plus hauts",
       x = "Date", y = "Passagers (milliers)", colour = NULL) +
  theme(legend.position = "top")
g2 <- ggplot(serie, aes(x = mois_num, y = passagers, group = annee, colour = annee == 1960)) +
  geom_line() +
  scale_colour_manual(values = c("FALSE" = "#cbd5e1", "TRUE" = "#c2410c"), guide = "none") +
  scale_x_continuous(breaks = 1:12, labels = c("jan", "fév", "mar", "avr", "mai", "juin",
                                                 "juil", "août", "sep", "oct", "nov", "déc")) +
  labs(title = "Saisonnalité : un sommet en juillet et août (1960 en orange)", x = "Mois", y = "Passagers (milliers)")

png("graphique-serie-temporelle-r.png", width = 990, height = 770, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(2, 1)))
print(g1, vp = grid::viewport(layout.pos.row = 1, layout.pos.col = 1))
print(g2, vp = grid::viewport(layout.pos.row = 2, layout.pos.col = 1))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Lire la série et créer les dates', 'explanation' => 'as.Date a besoin d’un jour : paste0 ajoute « -01 » à chaque mois AAAA-MM. format(date, "%Y") et format(date, "%m") extraient l’année et le numéro du mois, convertis en entiers.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Tendance et profil saisonnier', 'explanation' => 'stats::filter avec 12 poids de 1/12 calcule une moyenne mobile ; sides = 2 la centre sur chaque mois, ce qui laisse des NA aux extrémités. Le préfixe stats:: évite toute confusion avec la fonction filter de dplyr. tapply calcule la moyenne des passagers pour chaque numéro de mois.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Afficher quelques chiffres', 'explanation' => 'tapply par année puis [c(1, 12)] donne les moyennes de 1949 et 1960. na.omit retire les NA du début avant d’afficher les trois premières valeurs de la tendance.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Courbe et moyenne mobile', 'explanation' => 'Deux geom_line partagent l’axe des dates. Mettre un texte dans colour à l’intérieur de aes crée une légende ; scale_colour_manual associe ensuite une couleur à chaque libellé. na.rm = TRUE évite un avertissement pour les NA de la tendance.', 'line_start' => 15, 'line_end' => 22],
                    ['title' => 'Graphique saisonnier', 'explanation' => 'group = annee trace une courbe par année ; colour = annee == 1960 vaut TRUE pour 1960 seulement, ce qui permet de la colorer en orange. guide = "none" masque la légende inutile, et scale_x_continuous écrit les noms des mois en français.', 'line_start' => 23, 'line_end' => 28],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'grid place les deux graphiques l’un au-dessus de l’autre, puis le fichier PNG est fermé.', 'line_start' => 30, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'rep(1 / 12, 12)', 'role' => 'Poids de la moyenne mobile : 12 mois, chacun pesant 1/12.', 'effect_if_increased' => 'Plus de mois lissent davantage ; une longueur égale à la période efface la saisonnalité.', 'starting_value' => '12 poids de 1/12'],
                    ['name' => 'sides', 'role' => 'sides = 2 centre la moyenne, sides = 1 n’utilise que le passé.', 'effect_if_increased' => 'sides = 1 décale la tendance de six mois en retard.', 'starting_value' => '2'],
                    ['name' => 'group', 'role' => 'Variable qui définit quelles lignes sont reliées par une même courbe.', 'effect_if_increased' => 'Sans group, ggplot2 relierait tous les points en une seule ligne en zigzag.', 'starting_value' => 'annee'],
                    ['name' => 'legend.position', 'role' => 'Place de la légende : "right", "top", "bottom" ou "none".', 'effect_if_increased' => '"top" libère de la largeur pour la courbe.', 'starting_value' => '"top" pour une série longue'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'visualiser-resultats-modele',
        'title' => 'Visualiser les résultats d’un modèle',
        'level' => 'intermediaire',
        'summary' => 'Afficher la matrice de confusion d’un classifieur en carte de chaleur, et les valeurs prédites contre réelles et les résidus d’une régression.',
        'principle' => 'Un score résume un modèle en un nombre ; un graphique montre où il se trompe. Pour une classification, la matrice de confusion croise classe réelle (en lignes) et classe prédite (en colonnes) : la diagonale contient les bonnes réponses, les autres cases les erreurs, et l’afficher en carte de chaleur fait ressortir le type d’erreur dominant. Pour une régression, on trace les valeurs prédites contre les valeurs réelles : un modèle parfait placerait tous les points sur la diagonale y = x. On trace aussi les résidus (valeur réelle moins valeur prédite) contre les valeurs prédites : ils devraient former une bande horizontale sans structure autour de 0. Toute forme visible (entonnoir, courbe, ligne oblique) signale un défaut du modèle ou une particularité des données. Ces graphiques se font toujours sur un jeu de test que le modèle n’a pas vu.',
        'when_to_use' => [
            'Après l’entraînement d’un classifieur, pour voir quelles classes sont confondues et dans quel sens.',
            'Après une régression, pour vérifier que les erreurs ne dépendent pas du niveau prédit et repérer des données plafonnées ou atypiques.',
            'Pour expliquer un modèle à un public non technique : une matrice ou un nuage parle davantage qu’un score.',
        ],
        'when_to_avoid' => [
            'Vous tracez les résultats sur les données d’entraînement : ils paraîtront meilleurs qu’en réalité.',
            'Les classes sont très déséquilibrées : complétez la matrice en effectifs par une version normalisée par ligne (taux par classe réelle).',
            'Vous comptez juger un modèle sur un seul graphique : combinez-le avec des métriques (rappel, précision, RMSE) et une validation croisée.',
        ],
        'result_reading' => 'En Python, sur 171 tumeurs de test, la diagonale compte 50 tumeurs malignes et 104 bénignes bien classées ; 14 tumeurs malignes sont prédites bénignes et 3 bénignes prédites malignes. L’erreur dominante est donc le faux négatif, la plus grave en médecine : le rappel des tumeurs malignes n’est que de 50/64, soit 78 %. En R, avec un autre découpage, 10 malignes sur 71 sont manquées et 2 bénignes sur 100 mal classées. Pour la régression, les résidus ont une moyenne quasi nulle (0,003 en Python, 0,001 en R) et un écart-type d’environ 0,80, soit 80 000 dollars. Les graphiques révèlent ce que les chiffres cachent : une colonne verticale de points à 5 (environ 5 % des valeurs réelles, 0,045 en Python et 0,05 en R) montre que les prix sont plafonnés à 500 000 dollars, et cette colonne devient une ligne oblique dans le graphique des résidus.',
        'report_sentence' => 'Sur le jeu de test, le classifieur manque [14] tumeurs malignes sur [64] (rappel de [78] %) ; pour la régression, les résidus sont centrés (moyenne [0,003]) mais structurés par le plafonnement des prix à 500 000 dollars, qui concerne [4,5] % des quartiers.',
        'common_errors' => [
            'Lire la matrice de confusion sans savoir quelle dimension est la réalité : vérifiez toujours l’étiquette des lignes et des colonnes.',
            'Regarder seulement l’exactitude globale alors que les erreurs graves (faux négatifs) sont concentrées dans une case.',
            'Tracer les résidus contre la valeur réelle plutôt que contre la valeur prédite : une pente apparaît alors même pour un bon modèle.',
            'Ignorer une structure dans les résidus (ligne oblique, entonnoir) : elle indique des données censurées, une variance non constante ou une variable manquante.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'domaine-evaluation', 'etape-evaluer', 'outil-scikit-learn', 'outil-seaborn', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-seaborn',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn', 'matplotlib', 'seaborn'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
                'sample_output' => <<<'OUTPUT'
Matrice de confusion (lignes = réel) :
 [[ 50  14]
 [  3 104]]
Résidus : moyenne 0.003 | écart-type 0.8
Part des valeurs réelles plafonnées à 5 : 0.045
OUTPUT,
                'figure' => 'visualiser-resultats-modele-py.png',
                'figure_alt' => 'Trois panneaux. À gauche, une matrice de confusion en dégradé de bleus : 50 malignes et 104 bénignes bien classées sur la diagonale, 14 malignes prédites bénignes et 3 bénignes prédites malignes. Au centre, un nuage des valeurs prédites contre réelles des logements autour d’une diagonale orange, avec une colonne verticale de points à 5. À droite, les résidus contre les valeurs prédites autour d’une ligne horizontale orange à 0, avec une ligne oblique de points qui descend de gauche à droite.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd
import seaborn as sns
from sklearn.linear_model import LinearRegression, LogisticRegression
from sklearn.metrics import confusion_matrix
from sklearn.model_selection import train_test_split

# Classification : tumeur maligne ou bénigne à partir de trois mesures.
cancer = pd.read_csv("cancer_sein.csv")
X, y = cancer[["mean_radius", "mean_texture", "mean_concave_points"]], cancer["diagnostic"]
X_tr, X_te, y_tr, y_te = train_test_split(X, y, test_size=0.3, stratify=y, random_state=42)
classes = LogisticRegression(max_iter=1000).fit(X_tr, y_tr).predict(X_te)
matrice = confusion_matrix(y_te, classes, labels=["maligne", "benigne"])
print("Matrice de confusion (lignes = réel) :\n", matrice)

# Régression : valeur des logements à partir de trois variables.
logements = pd.read_csv("logements_californie.csv")
X = logements[["revenu_median", "age_median_logement", "pieces_moyennes"]]
X_tr, X_te, y_tr, y_te = train_test_split(X, logements["valeur_mediane"], test_size=0.3, random_state=42)
predit = LinearRegression().fit(X_tr, y_tr).predict(X_te)
residus = y_te - predit
print("Résidus : moyenne", round(residus.mean(), 3), "| écart-type", round(residus.std(), 3))
print("Part des valeurs réelles plafonnées à 5 :", round((y_te >= 5).mean(), 3))

fig, axes = plt.subplots(1, 3, figsize=(14, 4.3), layout="constrained")
sns.heatmap(matrice, annot=True, fmt="d", cmap="Blues", cbar=False, ax=axes[0],
            xticklabels=["maligne", "bénigne"], yticklabels=["maligne", "bénigne"])
axes[0].set(title=f"Classification : {matrice[0, 1]} malignes classées bénignes", xlabel="Classe prédite", ylabel="Classe réelle")
axes[1].scatter(y_te, predit, s=4, alpha=0.3, color="#0891b2")
axes[1].plot([0, 5], [0, 5], color="#c2410c", linewidth=2)  # Prédiction parfaite.
axes[1].set(title="Régression : la colonne à 5 trahit un plafond", xlabel="Valeur réelle (100 000 $)", ylabel="Valeur prédite (100 000 $)")
axes[2].scatter(predit, residus, s=4, alpha=0.3, color="#6366f1")
axes[2].axhline(0, color="#c2410c", linewidth=2)
axes[2].set(title="Résidus : une bande oblique due au plafond", xlabel="Valeur prédite (100 000 $)", ylabel="Résidu (réel moins prédit)")
plt.savefig("visualiser-resultats-modele-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'scikit-learn fournit les deux modèles, la matrice de confusion et la séparation entraînement/test ; seaborn dessinera la carte de chaleur.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Classifieur et matrice de confusion', 'explanation' => 'Une régression logistique apprend à distinguer tumeurs malignes et bénignes à partir de trois mesures, sur 70 % des données ; stratify=y garde la même proportion de malignes dans les deux parties. confusion_matrix compare les classes réelles et prédites du jeu de test ; labels fixe l’ordre des lignes et des colonnes.', 'line_start' => 10, 'line_end' => 16],
                    ['title' => 'Régression et résidus', 'explanation' => 'Une régression linéaire prédit la valeur médiane des logements à partir de trois variables. Les résidus sont la différence entre valeur réelle et valeur prédite sur le jeu de test. On affiche leur moyenne, leur écart-type et la part de valeurs réelles égales au plafond de 5.', 'line_start' => 18, 'line_end' => 25],
                    ['title' => 'Matrice en carte de chaleur', 'explanation' => 'heatmap colore chaque case selon l’effectif ; annot=True et fmt="d" écrivent des entiers. Le titre est construit avec une f-chaîne qui insère le nombre de malignes manquées, matrice[0, 1] (ligne maligne, colonne bénigne).', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Prédit contre réel', 'explanation' => 'Chaque point est un quartier du jeu de test. La droite orange de (0, 0) à (5, 5) représente la prédiction parfaite. s=4 et alpha=0.3 rendent lisibles les milliers de points superposés.', 'line_start' => 31, 'line_end' => 33],
                    ['title' => 'Résidus et enregistrement', 'explanation' => 'Les résidus sont tracés contre la valeur prédite, avec une ligne horizontale à 0 (axhline). Une bande sans forme autour de 0 serait idéale ; savefig enregistre la figure.', 'line_start' => 34, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'test_size', 'role' => 'Part des données réservée au test.', 'effect_if_increased' => 'Une matrice et des résidus plus stables, mais moins de données pour apprendre.', 'starting_value' => '0.3'],
                    ['name' => 'labels (confusion_matrix)', 'role' => 'Ordre des classes dans les lignes et colonnes de la matrice.', 'effect_if_increased' => 'Mettre la classe d’intérêt (maligne) en premier rend la lecture plus naturelle.', 'starting_value' => '["maligne", "benigne"]'],
                    ['name' => 'alpha', 'role' => 'Opacité des points, de 0 (invisible) à 1 (opaque).', 'effect_if_increased' => 'Une opacité faible révèle les zones denses quand des milliers de points se superposent.', 'starting_value' => '0.2 à 0.4 pour plus de 1 000 points'],
                    ['name' => 'cmap', 'role' => 'Palette de la carte de chaleur.', 'effect_if_increased' => 'Une palette séquentielle à une teinte (Blues) convient aux effectifs, tous positifs.', 'starting_value' => '"Blues"'],
                    ['name' => 'random_state', 'role' => 'Graine de la séparation entraînement/test.', 'effect_if_increased' => 'Une autre graine change les effectifs de la matrice de quelques unités.', 'starting_value' => '42'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
         prevu
reel      maligne bénigne
  maligne      61      10
  bénigne       2      98
Résidus : moyenne 0.001 | écart-type 0.803
Part des valeurs réelles plafonnées à 5 : 0.05
OUTPUT,
                'figure' => 'visualiser-resultats-modele-r.png',
                'figure_alt' => 'Trois panneaux ggplot2. À gauche, une matrice de confusion en tuiles bleues intitulée « 10 tumeurs malignes manquées » : 61 malignes et 98 bénignes bien classées, 10 malignes prédites bénignes, 2 bénignes prédites malignes. Au centre, les valeurs prédites contre réelles autour d’une diagonale orange, avec une colonne de points à 5. À droite, les résidus contre les valeurs prédites autour de 0, traversés par une ligne oblique descendante.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
set.seed(42)
theme_set(theme_bw())

# Classification : tumeur maligne ou bénigne à partir de trois mesures.
cancer <- read.csv("cancer_sein.csv")
cancer$maligne <- as.integer(cancer$diagnostic == "maligne")
test <- sample(nrow(cancer), round(0.3 * nrow(cancer)))
modele <- glm(maligne ~ mean_radius + mean_texture + mean_concave_points,
              data = cancer[-test, ], family = binomial)
prevu <- ifelse(predict(modele, cancer[test, ], type = "response") > 0.5, "maligne", "bénigne")
reel <- ifelse(cancer$maligne[test] == 1, "maligne", "bénigne")
matrice <- table(reel = factor(reel, c("maligne", "bénigne")), prevu = factor(prevu, c("maligne", "bénigne")))
print(matrice)

# Régression : valeur des logements à partir de trois variables.
logements <- read.csv("logements_californie.csv")
test <- sample(nrow(logements), round(0.3 * nrow(logements)))
lin <- lm(valeur_mediane ~ revenu_median + age_median_logement + pieces_moyennes, data = logements[-test, ])
resultats <- data.frame(reel = logements$valeur_mediane[test], predit = predict(lin, logements[test, ]))
resultats$residu <- resultats$reel - resultats$predit
cat("Résidus : moyenne", round(mean(resultats$residu), 3), "| écart-type", round(sd(resultats$residu), 3), "\n")
cat("Part des valeurs réelles plafonnées à 5 :", round(mean(resultats$reel >= 5), 3), "\n")

g1 <- ggplot(as.data.frame(matrice), aes(x = prevu, y = reel, fill = Freq)) +
  geom_tile() + geom_text(aes(label = Freq), size = 5) +
  scale_fill_gradient(low = "#ecfeff", high = "#0891b2", guide = "none") +
  scale_y_discrete(limits = rev) +
  labs(title = paste(matrice[1, 2], "tumeurs malignes manquées"), x = "Classe prédite", y = "Classe réelle")
g2 <- ggplot(resultats, aes(x = reel, y = predit)) +
  geom_point(size = 0.6, alpha = 0.3, colour = "#0891b2") +
  geom_abline(intercept = 0, slope = 1, colour = "#c2410c", linewidth = 1) + # Prédiction parfaite.
  labs(title = "La colonne à 5 trahit un plafond", x = "Valeur réelle (100 000 $)", y = "Valeur prédite (100 000 $)")
g3 <- ggplot(resultats, aes(x = predit, y = residu)) +
  geom_point(size = 0.6, alpha = 0.3, colour = "#6366f1") +
  geom_hline(yintercept = 0, colour = "#c2410c", linewidth = 1) +
  labs(title = "Résidus : bande oblique due au plafond", x = "Valeur prédite (100 000 $)", y = "Résidu (réel moins prédit)")

png("visualiser-resultats-modele-r.png", width = 1430, height = 460, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(1, 3)))
for (i in 1:3) print(list(g1, g2, g3)[[i]], vp = grid::viewport(layout.pos.row = 1, layout.pos.col = i))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Préparer', 'explanation' => 'set.seed(42) rend les tirages des jeux de test reproductibles ; theme_bw donne un fond blanc à tous les graphiques.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Classifieur et matrice de confusion', 'explanation' => 'sample tire 30 % des lignes pour le test. glm avec family = binomial est une régression logistique entraînée sur les autres lignes (cancer[-test, ]). Une probabilité prédite supérieure à 0,5 donne la classe maligne. table croise réalité et prédiction ; factor fixe l’ordre des modalités.', 'line_start' => 5, 'line_end' => 14],
                    ['title' => 'Régression et résidus', 'explanation' => 'lm ajuste une régression linéaire sur 70 % des quartiers ; predict calcule les valeurs prédites du jeu de test. Les résidus sont la différence entre réel et prédit.', 'line_start' => 16, 'line_end' => 23],
                    ['title' => 'Matrice en carte de chaleur', 'explanation' => 'as.data.frame transforme le tableau croisé en une ligne par case (reel, prevu, Freq). geom_tile colore les cases, geom_text écrit les effectifs. scale_y_discrete(limits = rev) met la classe maligne en haut. Le titre, construit avec paste, insère le nombre de malignes manquées.', 'line_start' => 25, 'line_end' => 29],
                    ['title' => 'Prédit contre réel et résidus', 'explanation' => 'geom_abline trace la diagonale de la prédiction parfaite (ordonnée à l’origine 0, pente 1) ; geom_hline la ligne horizontale à 0 des résidus. size et alpha allègent les milliers de points.', 'line_start' => 30, 'line_end' => 37],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'grid place les trois graphiques sur une ligne, puis le fichier PNG est fermé.', 'line_start' => 39, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'family = binomial', 'role' => 'Fait de glm une régression logistique, adaptée à une réponse 0 ou 1.', 'effect_if_increased' => 'Sans cet argument, glm ajusterait une régression linéaire ordinaire.', 'starting_value' => 'binomial'],
                    ['name' => 'seuil 0.5', 'role' => 'Probabilité à partir de laquelle une tumeur est classée maligne.', 'effect_if_increased' => 'Un seuil plus bas (0,3) réduit les malignes manquées mais augmente les fausses alertes.', 'starting_value' => '0.5, à ajuster selon le coût des erreurs'],
                    ['name' => 'alpha et size', 'role' => 'Opacité et taille des points.', 'effect_if_increased' => 'Des points plus petits et transparents montrent les zones denses.', 'starting_value' => '0.3 et 0.6 pour des milliers de points'],
                    ['name' => 'limits = rev', 'role' => 'Inverse l’ordre des modalités sur l’axe y.', 'effect_if_increased' => 'Place la première classe en haut, comme dans un tableau imprimé.', 'starting_value' => 'rev'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'bonnes-pratiques-graphiques',
        'title' => 'Bonnes pratiques : un graphique qui dit sa conclusion',
        'level' => 'debutant',
        'summary' => 'Transformer un graphique par défaut en graphique explicatif : titre informatif, axes nommés avec unités, barres triées, couleur réservée à l’essentiel, axe à zéro.',
        'principle' => 'Un graphique d’exploration sert à vous ; un graphique de rapport sert au lecteur, qui doit comprendre le message en quelques secondes. Le titre énonce la conclusion (« la 1re classe a survécu 2,5 fois plus que la 3e ») plutôt que le sujet (« taux de survie »). Les axes portent un nom en clair et une unité. Les barres sont triées, sauf ordre naturel. La couleur n’est pas une décoration : on met en gris tout ce qui sert de contexte et on réserve une seule couleur vive à l’information principale. Pour les barres, l’axe commence obligatoirement à zéro, car c’est la longueur qui porte la valeur ; un axe tronqué exagère les écarts et rend le graphique trompeur. Enfin, environ une personne sur douze chez les hommes perçoit mal certaines couleurs (daltonisme) : évitez d’opposer rouge et vert, préférez le contraste clair et foncé, et doublez la couleur par un libellé ou une valeur écrite.',
        'when_to_use' => [
            'Avant de mettre un graphique dans un rapport, une présentation ou un tableau de bord.',
            'Quand un graphique doit être compris sans explication orale, par un public non spécialiste.',
            'Pour relire de manière critique un graphique publié et repérer s’il est trompeur.',
        ],
        'when_to_avoid' => [
            'En pleine exploration, quand vous produisez des dizaines de graphiques pour vous-même : les réglages par défaut suffisent.',
            'Quand le message n’est pas encore établi : un titre conclusif ne doit pas affirmer plus que ce que montrent les données.',
            'Quand l’ordre des modalités a un sens (mois, niveaux de diplôme) : gardez cet ordre au lieu de trier par valeur.',
        ],
        'result_reading' => 'Les taux de survie sont de 62,5 % en 1re classe, 41,4 % en 2e, 25,2 % en 3e et 24,0 % pour l’équipage ; le rapport entre 1re et 3e classe vaut 2,48, d’où le titre « 2,5 fois plus ». Dans le graphique « avant », l’axe vertical commence à 20 : la barre de la 1re classe (62,5) dépasse ce seuil de 42,5 points, celle de l’équipage (24,0) de seulement 4 points, si bien que la première paraît dix fois plus haute alors que le vrai rapport est d’environ 2,5. Les quatre couleurs vives ne codent rien, l’axe s’appelle « value » sans unité et le titre ne dit rien. Le graphique « après » corrige tout : axe de 0 à 100 %, barres triées, valeurs écrites, une seule barre colorée pour le message.',
        'report_sentence' => null,
        'common_errors' => [
            'Tronquer l’axe d’un diagramme en barres pour « mieux voir les différences » : c’est la manière la plus courante de tromper, même involontairement.',
            'Utiliser une couleur différente par barre alors que la couleur ne code aucune variable.',
            'Opposer rouge et vert pour signaler bon et mauvais : les personnes daltoniennes ne les distinguent pas.',
            'Écrire un titre descriptif (« Survie par classe ») au lieu d’un titre qui énonce la conclusion.',
            'Ajouter des effets 3D, des ombres ou un double axe vertical qui déforment la lecture des valeurs.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'etape-interpreter', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-matplotlib',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'sample_output' => <<<'OUTPUT'
classe
1re         62.5
2e          41.4
3e          25.2
equipage    24.0
Name: survie, dtype: float64
Rapport 1re / 3e : 2.48
OUTPUT,
                'figure' => 'bonnes-pratiques-graphiques-py.png',
                'figure_alt' => 'Comparaison en deux panneaux du taux de survie par classe du Titanic. À gauche, « Avant » : quatre barres verticales rouge, verte, bleue et orange, un axe vertical qui commence à 20, des axes nommés « classe » et « value ». À droite, « Après : la 1re classe a survécu 2,5 fois plus que la 3e » : des barres horizontales triées sur un axe de 0 à 100 %, la 1re classe en bleu et les autres en gris clair, avec les valeurs écrites (62,5 %, 41,4 %, 25,2 %, 24,0 %).',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd

titanic = pd.read_csv("titanic.csv")
taux = (titanic["survie"] == "oui").groupby(titanic["classe"]).mean() * 100
print(taux.round(1))
print("Rapport 1re / 3e :", round(taux["1re"] / taux["3e"], 2))

fig, (avant, apres) = plt.subplots(1, 2, figsize=(12, 4.5), layout="constrained")
# AVANT : ordre alphabétique, couleurs sans rôle, axe tronqué, aucun titre utile.
avant.bar(taux.index, taux.values, color=["red", "green", "blue", "orange"])
avant.set_ylim(20, 65)  # L'axe ne part pas de zéro : les écarts paraissent énormes.
avant.set(title="Avant", xlabel="classe", ylabel="value")

# APRÈS : barres triées, une seule couleur vive, axe à zéro, valeurs écrites.
trie = taux.sort_values()
couleurs = ["#0891b2" if classe == "1re" else "#cbd5e1" for classe in trie.index]
apres.barh(trie.index, trie.values, color=couleurs)
for position, valeur in enumerate(trie.values):
    apres.text(valeur + 1, position, f"{valeur:.1f} %".replace(".", ","), va="center")
apres.set_xlim(0, 100)
apres.set(title="Après : la 1re classe a survécu 2,5 fois plus que la 3e",
          xlabel="Taux de survie (%)", ylabel="Classe de voyage")
apres.spines[["top", "right"]].set_visible(False)  # Moins d'encre inutile.
plt.savefig("bonnes-pratiques-graphiques-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Calculer le taux de survie', 'explanation' => 'titanic["survie"] == "oui" vaut True ou False pour chaque personne ; la moyenne de ces valeurs par classe (groupby puis mean) est la proportion de survivants, multipliée par 100. Le rapport entre 1re et 3e classe justifiera le titre.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Deux panneaux côte à côte', 'explanation' => 'plt.subplots(1, 2) renvoie deux axes, que l’on nomme directement avant et apres pour rendre le code lisible.', 'line_start' => 11, 'line_end' => 11],
                    ['title' => 'Le graphique « avant »', 'explanation' => 'Il reproduit les défauts fréquents : une couleur vive différente par barre sans signification, un axe vertical qui commence à 20 avec set_ylim, des libellés vagues (« value ») et un titre qui ne dit rien.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Trier et mettre en valeur', 'explanation' => 'sort_values trie les taux ; barh les dessine de bas en haut, la plus grande barre finit donc en haut. La liste couleurs donne du bleu à la 1re classe et du gris clair aux autres : l’œil va directement au message.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Écrire les valeurs et fixer l’axe', 'explanation' => 'La boucle écrit chaque taux au bout de sa barre, avec une virgule décimale ; le lecteur n’a plus à lire l’axe. set_xlim(0, 100) fait commencer l’axe à zéro. Le titre énonce la conclusion et les axes ont un nom et une unité.', 'line_start' => 21, 'line_end' => 25],
                    ['title' => 'Alléger et enregistrer', 'explanation' => 'spines désigne les bordures du cadre : masquer celles du haut et de droite retire de l’encre qui n’apporte rien. savefig enregistre la comparaison.', 'line_start' => 26, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'set_ylim / set_xlim', 'role' => 'Bornes de l’axe des valeurs.', 'effect_if_increased' => 'Pour des barres, la borne basse doit rester à 0 ; sinon les longueurs ne sont plus proportionnelles aux valeurs.', 'starting_value' => '0 pour des barres'],
                    ['name' => 'color', 'role' => 'Couleur de chaque barre.', 'effect_if_increased' => 'Plus il y a de couleurs vives, moins chacune attire l’attention ; une seule couleur vive suffit.', 'starting_value' => 'Gris pour le contexte, une couleur pour le message'],
                    ['name' => 'va', 'role' => 'Alignement vertical du texte par rapport à sa position (verticalalignment).', 'effect_if_increased' => '"center" centre l’étiquette sur la barre.', 'starting_value' => '"center"'],
                    ['name' => 'spines', 'role' => 'Bordures du cadre du graphique.', 'effect_if_increased' => 'Les masquer allège le graphique sans perte d’information.', 'starting_value' => 'Masquer haut et droite'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
     1re       2e       3e equipage
    62.5     41.4     25.2     24.0
Rapport 1re / 3e : 2.48
OUTPUT,
                'figure' => 'bonnes-pratiques-graphiques-r.png',
                'figure_alt' => 'Comparaison en deux panneaux ggplot2. À gauche, « Avant » : quatre barres aux couleurs par défaut (rose, vert, turquoise, violet) avec une légende redondante, un axe vertical qui commence à 20 et des axes nommés « classe » et « value ». À droite, « Après » : des barres horizontales triées sur un axe de 0 à 100 %, la 1re classe en bleu et les autres en gris clair, avec les valeurs écrites de 62,5 % à 24,0 %.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
titanic <- read.csv("titanic.csv")
taux <- tapply(titanic$survie == "oui", titanic$classe, mean) * 100
print(round(taux, 1))
cat("Rapport 1re / 3e :", round(taux[["1re"]] / taux[["3e"]], 2), "\n")
donnees <- data.frame(classe = names(taux), taux = as.numeric(taux))

# AVANT : couleurs sans rôle, axe tronqué, titre et libellés vagues.
avant <- ggplot(donnees, aes(x = classe, y = taux, fill = classe)) +
  geom_col() +
  coord_cartesian(ylim = c(20, 65)) + # L'axe ne part pas de zéro.
  labs(title = "Avant", x = "classe", y = "value")

# APRÈS : barres triées, une seule couleur vive, axe à zéro, valeurs écrites.
donnees$mise_en_avant <- donnees$classe == "1re"
apres <- ggplot(donnees, aes(x = taux, y = reorder(classe, taux), fill = mise_en_avant)) +
  geom_col() +
  geom_text(aes(label = paste(format(round(taux, 1), decimal.mark = ","), "%")), hjust = -0.15) +
  scale_fill_manual(values = c("FALSE" = "#cbd5e1", "TRUE" = "#0891b2"), guide = "none") +
  scale_x_continuous(limits = c(0, 100), expand = c(0, 0)) +
  labs(title = "Après : la 1re classe a survécu 2,5 fois plus que la 3e",
       x = "Taux de survie (%)", y = "Classe de voyage") +
  theme_minimal() +
  theme(panel.grid.major.y = element_blank(), plot.background = element_rect(fill = "white", colour = NA))

png("bonnes-pratiques-graphiques-r.png", width = 1320, height = 500, res = 110)
grid::grid.newpage()
grid::pushViewport(grid::viewport(layout = grid::grid.layout(1, 2)))
print(avant, vp = grid::viewport(layout.pos.row = 1, layout.pos.col = 1))
print(apres, vp = grid::viewport(layout.pos.row = 1, layout.pos.col = 2))
invisible(dev.off())
R,
                'explanations' => [
                    ['title' => 'Calculer le taux de survie', 'explanation' => 'tapply calcule, pour chaque classe, la moyenne de survie == "oui", c’est-à-dire la proportion de survivants. Le rapport 1re sur 3e justifie le titre. Le résultat est rangé dans un petit tableau donnees pour ggplot2.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Le graphique « avant »', 'explanation' => 'fill = classe donne une couleur par barre et une légende qui répète l’axe. coord_cartesian(ylim = c(20, 65)) fait commencer l’axe à 20 : les écarts paraissent énormes. Les libellés restent vagues.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Trier et mettre en valeur', 'explanation' => 'La colonne logique mise_en_avant vaut TRUE pour la 1re classe seulement. reorder(classe, taux) trie les barres par taux ; scale_fill_manual colore TRUE en bleu et FALSE en gris, et guide = "none" supprime la légende.', 'line_start' => 14, 'line_end' => 19],
                    ['title' => 'Valeurs, axe à zéro et thème', 'explanation' => 'geom_text écrit chaque taux avec une virgule décimale, juste après la barre (hjust négatif). scale_x_continuous fixe l’axe de 0 à 100 sans marge. Le titre énonce la conclusion ; theme_minimal et panel.grid.major.y = element_blank() retirent le superflu, plot.background garantit un fond blanc.', 'line_start' => 20, 'line_end' => 24],
                    ['title' => 'Assembler et enregistrer', 'explanation' => 'grid place « avant » et « après » côte à côte dans le fichier PNG, puis le fichier est fermé.', 'line_start' => 26, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'coord_cartesian(ylim)', 'role' => 'Zoom sur une partie de l’axe sans supprimer de données.', 'effect_if_increased' => 'Utile pour une courbe, trompeur pour des barres dont la base disparaît.', 'starting_value' => 'À éviter avec des barres'],
                    ['name' => 'limits et expand', 'role' => 'Étendue de l’axe et marge ajoutée autour des données.', 'effect_if_increased' => 'expand = c(0, 0) colle les barres à l’axe ; limits = c(0, 100) montre l’échelle complète des pourcentages.', 'starting_value' => 'c(0, 100) et c(0, 0)'],
                    ['name' => 'hjust', 'role' => 'Alignement horizontal du texte : 0 à gauche, 1 à droite, négatif pour décaler au-delà.', 'effect_if_increased' => 'Une valeur plus négative éloigne l’étiquette du bout de la barre.', 'starting_value' => '-0.15'],
                    ['name' => 'decimal.mark', 'role' => 'Séparateur décimal utilisé par format.', 'effect_if_increased' => 'La virgule respecte l’usage français dans un rapport.', 'starting_value' => '","'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'personnaliser-graphiques',
        'title' => 'matplotlib et ggplot2 en détail',
        'level' => 'intermediaire',
        'summary' => 'Comprendre la logique des deux outils : figure, axes et sous-graphiques en matplotlib ; données, esthétiques, couches, facettes et thèmes en ggplot2.',
        'principle' => 'matplotlib suit une logique d’objets. La figure (Figure) est la page entière ; elle contient un ou plusieurs axes (Axes), c’est-à-dire des zones de tracé avec leurs propres axes x et y. plt.subplots crée les deux d’un coup, et chaque méthode d’un axe ajoute un élément : scatter des points, axhline une ligne, text un texte, set_title un titre. On peut partager les échelles entre sous-graphiques (sharex, sharey) pour les rendre comparables. ggplot2 suit la grammaire des graphiques : un graphique est la somme de données, d’esthétiques (aes, qui relient des colonnes à des propriétés visuelles : x, y, couleur), de couches géométriques (geom_point, geom_smooth), d’échelles (scale_*), de facettes (facet_wrap, un sous-graphique par groupe) et d’un thème (theme_*, l’apparence). On assemble ces éléments avec le signe +. Les deux outils produisent le même résultat ; matplotlib donne un contrôle pas à pas, ggplot2 une description déclarative et concise.',
        'when_to_use' => [
            'Quand les réglages par défaut ne suffisent plus : titres, couleurs, annotations, lignes de référence.',
            'Pour comparer plusieurs groupes sur des panneaux de même échelle (sous-graphiques ou facettes).',
            'Pour écrire un style réutilisable (une fonction ou un thème) appliqué à tous les graphiques d’un rapport.',
        ],
        'when_to_avoid' => [
            'Pour une exploration rapide : les fonctions de haut niveau (seaborn, qplot, plot de pandas) suffisent souvent.',
            'Quand vous voulez un graphique interactif (survol, zoom) : ces deux outils produisent des images fixes ; d’autres librairies existent pour cela.',
            'Quand vous passez plus de temps sur le style que sur le message : la mise en forme ne corrige pas un mauvais choix de graphique.',
        ],
        'result_reading' => 'En Python, la sortie confirme que plt.subplots a créé un objet Figure contenant 3 axes. La largeur moyenne du pétale vaut 0,25 cm pour setosa, 1,33 cm pour versicolor et 2,03 cm pour virginica ; ces valeurs sont écrites en bas à droite de chaque panneau et tracées en pointillés. Grâce à sharex, les trois panneaux partagent les mêmes limites horizontales, de 0,7 à 7,2 cm, calculées sur l’ensemble des données : on compare les espèces d’un simple coup d’œil. En R, aggregate donne les mêmes moyennes (0,246, 1,326 et 2,026). L’objet graphique contient quatre couches (GeomPoint, GeomSmooth, GeomHline et GeomText) et trois correspondances esthétiques globales (x, y et colour), qui illustrent la grammaire des graphiques.',
        'report_sentence' => null,
        'common_errors' => [
            'Mélanger l’interface pyplot (plt.title) et l’interface objet (ax.set_title) dans une figure à plusieurs panneaux : le titre atterrit sur le dernier axe actif.',
            'Oublier sharex ou sharey : chaque panneau a sa propre échelle et la comparaison visuelle devient trompeuse.',
            'En ggplot2, mettre une couleur fixe dans aes (aes(colour = "blue")) : ggplot2 la traite comme une variable et crée une légende.',
            'Écrire le signe + au début de la ligne suivante au lieu de la fin de la ligne : R considère que l’instruction est terminée.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-visualiser', 'domaine-visualisation', 'domaine-langages', 'etape-explorer', 'outil-matplotlib', 'outil-ggplot2'],
        'variants' => [
            [
                'slug' => 'python-matplotlib',
                'language' => 'python',
                'libraries' => ['pandas', 'matplotlib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                'sample_output' => <<<'OUTPUT'
Type de la figure : Figure | nombre d'axes : 3
setosa : largeur moyenne 0.25 cm
versicolor : largeur moyenne 1.33 cm
virginica : largeur moyenne 2.03 cm
Limites communes de l'axe x : [0.7, 7.2]
OUTPUT,
                'figure' => 'personnaliser-graphiques-py.png',
                'figure_alt' => 'Une figure de trois sous-graphiques côte à côte, un par espèce d’iris (setosa, versicolor, virginica, titres en gras), partageant les mêmes axes : largeur du pétale en fonction de sa longueur. Chaque panneau montre les fleurs de l’espèce dans sa couleur, une ligne pointillée grise à la largeur moyenne et le texte « moyenne 0,25 cm », « moyenne 1,33 cm » ou « moyenne 2,03 cm » en bas à droite ; une légende figure dans le premier panneau.',
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd

iris = pd.read_csv("iris.csv")
couleurs = {"setosa": "#0891b2", "versicolor": "#c2410c", "virginica": "#6366f1"}

# Une figure (la page) qui contient trois axes (les zones de tracé), qui partagent l'axe y.
fig, axes = plt.subplots(nrows=1, ncols=3, figsize=(12, 4), sharex=True, sharey=True, layout="constrained")
print("Type de la figure :", type(fig).__name__, "| nombre d'axes :", axes.size)

for ax, (espece, groupe) in zip(axes, iris.groupby("espece")):
    ax.scatter(groupe["longueur_petale"], groupe["largeur_petale"], s=18, alpha=0.7,
               color=couleurs[espece], label="fleurs")
    moyenne = groupe["largeur_petale"].mean()
    ax.axhline(moyenne, color="#64748b", linestyle="--", linewidth=1, label="largeur moyenne")
    ax.text(0.97, 0.04, f"moyenne {moyenne:.2f} cm".replace(".", ","), transform=ax.transAxes, ha="right")
    ax.set_title(espece, fontweight="bold")
    ax.set_xlabel("Longueur du pétale (cm)")
    ax.grid(alpha=0.3)
    print(espece, ": largeur moyenne", round(moyenne, 2), "cm")

axes[0].set_ylabel("Largeur du pétale (cm)")  # Grâce à sharey, une seule étiquette suffit.
axes[0].legend(loc="upper left", fontsize=8)
fig.suptitle("Les trois espèces occupent des zones distinctes du plan des pétales", fontsize=13)
print("Limites communes de l'axe x :", [round(float(v), 2) for v in axes[0].get_xlim()])
fig.savefig("personnaliser-graphiques-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Données et couleurs', 'explanation' => 'Un dictionnaire associe une couleur à chaque espèce : la même espèce aura toujours la même couleur, quel que soit le graphique.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Créer la figure et les axes', 'explanation' => 'plt.subplots(nrows=1, ncols=3) crée une figure et un tableau de trois axes. sharex et sharey imposent les mêmes échelles aux trois panneaux. type(fig).__name__ et axes.size confirment ce qui a été créé.', 'line_start' => 9, 'line_end' => 11],
                    ['title' => 'Remplir chaque axe', 'explanation' => 'zip associe chaque axe à un groupe (espèce, sous-tableau). Sur chaque axe : scatter trace les points, axhline une ligne horizontale à la moyenne, text écrit la moyenne. transform=ax.transAxes exprime la position en fraction de l’axe (0,97 ; 0,04 : coin inférieur droit), quelle que soit l’échelle des données.', 'line_start' => 13, 'line_end' => 18],
                    ['title' => 'Titres, étiquettes et grille', 'explanation' => 'set_title, set_xlabel et grid règlent chaque axe séparément ; fontweight met le titre en gras et alpha rend la grille discrète. La moyenne est aussi affichée dans la sortie texte.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Réglages communs et enregistrement', 'explanation' => 'L’étiquette verticale et la légende ne sont placées que sur le premier axe, puisque les échelles sont partagées. suptitle donne le titre de la figure entière. get_xlim lit les limites calculées par matplotlib ; fig.savefig enregistre la figure.', 'line_start' => 24, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'nrows, ncols', 'role' => 'Nombre de lignes et de colonnes de sous-graphiques.', 'effect_if_increased' => 'Plus de panneaux exigent une figsize plus grande pour rester lisibles.', 'starting_value' => '1 ligne de 2 ou 3 panneaux'],
                    ['name' => 'sharex, sharey', 'role' => 'Partage des échelles entre sous-graphiques.', 'effect_if_increased' => 'True rend les panneaux directement comparables ; False zoome chaque panneau sur ses données.', 'starting_value' => 'True pour comparer des groupes'],
                    ['name' => 'transform=ax.transAxes', 'role' => 'Exprime la position d’un texte en fraction de l’axe (0 à 1) au lieu des unités des données.', 'effect_if_increased' => 'Le texte reste au même endroit du panneau même si les données changent.', 'starting_value' => '(0.97, 0.04) avec ha="right"'],
                    ['name' => 'linestyle', 'role' => 'Style de ligne : "-" continu, "--" tirets, ":" pointillés.', 'effect_if_increased' => 'Une ligne de référence en tirets se distingue des données sans attirer l’œil.', 'starting_value' => '"--"'],
                    ['name' => 'alpha', 'role' => 'Opacité des points ou de la grille.', 'effect_if_increased' => 'Une valeur plus faible révèle les superpositions et allège la grille.', 'starting_value' => '0.7 pour les points, 0.3 pour la grille'],
                ],
            ],
            [
                'slug' => 'r-ggplot2',
                'language' => 'r',
                'libraries' => ['ggplot2'],
                'target_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'tested_versions' => ['R 4.5.2', 'ggplot2 4.0.1'],
                'sample_output' => <<<'OUTPUT'
      espece largeur_petale
1     setosa          0.246
2 versicolor          1.326
3  virginica          2.026
Couches : GeomPoint GeomSmooth GeomHline GeomText
Correspondances : x y colour
OUTPUT,
                'figure' => 'personnaliser-graphiques-r.png',
                'figure_alt' => 'Un graphique ggplot2 à trois facettes (setosa, versicolor, virginica, bandeaux en gras) qui partagent les mêmes axes : largeur du pétale en fonction de sa longueur. Chaque facette montre les points de l’espèce dans sa couleur, une droite de régression de la même couleur, une ligne grise en tirets à la largeur moyenne et le texte « moyenne 0,25 cm », « moyenne 1,33 cm » ou « moyenne 2,03 cm » en bas à droite ; pas de légende.',
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))
iris <- read.csv("iris.csv")
moyennes <- aggregate(largeur_petale ~ espece, data = iris, FUN = mean)
moyennes$etiquette <- paste("moyenne", format(round(moyennes$largeur_petale, 2), decimal.mark = ","), "cm")
print(moyennes[, 1:2])

graphique <- ggplot(iris, aes(x = longueur_petale, y = largeur_petale, colour = espece)) + # Données et correspondances.
  geom_point(size = 2, alpha = 0.7) + # Couche 1 : les points.
  geom_smooth(method = "lm", formula = y ~ x, se = FALSE, linewidth = 0.8) + # Couche 2 : une droite par espèce.
  geom_hline(data = moyennes, aes(yintercept = largeur_petale), linetype = "dashed", colour = "#64748b") +
  geom_text(data = moyennes, aes(x = 7, y = 0.05, label = etiquette), hjust = 1, colour = "black", size = 3.5) +
  facet_wrap(~ espece) + # Une facette (sous-graphique) par espèce.
  scale_colour_manual(values = c(setosa = "#0891b2", versicolor = "#c2410c", virginica = "#6366f1")) +
  labs(title = "Les trois espèces occupent des zones distinctes du plan des pétales",
       x = "Longueur du pétale (cm)", y = "Largeur du pétale (cm)") +
  theme_bw(base_size = 12) +
  theme(legend.position = "none", strip.text = element_text(face = "bold"))

cat("Couches :", sapply(graphique$layers, function(couche) class(couche$geom)[1]), "\n")
cat("Correspondances :", names(graphique$mapping), "\n")
ggsave("personnaliser-graphiques-r.png", graphique, width = 10, height = 4, dpi = 110)
R,
                'explanations' => [
                    ['title' => 'Préparer un petit tableau de moyennes', 'explanation' => 'aggregate calcule la largeur moyenne du pétale par espèce. Une colonne etiquette prépare le texte à afficher, avec une virgule décimale. Une couche ggplot2 peut utiliser un autre tableau que le graphique principal : ce sera le cas ici.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Données, esthétiques et couches', 'explanation' => 'ggplot(iris, aes(...)) déclare les données et les correspondances globales : x, y et colour. Chaque geom ajouté avec + est une couche : geom_point pour les points, geom_smooth avec method = "lm" pour une droite de régression par espèce (se = FALSE masque la bande d’incertitude).', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Couches tirées d’un autre tableau', 'explanation' => 'geom_hline et geom_text reçoivent data = moyennes : chaque facette reçoit la ligne et le texte de son espèce, car la colonne espece est présente dans ce tableau. hjust = 1 aligne le texte à droite de la position x = 7.', 'line_start' => 10, 'line_end' => 11],
                    ['title' => 'Facettes, échelles et libellés', 'explanation' => 'facet_wrap(~ espece) découpe le graphique en un panneau par espèce, avec des échelles communes par défaut. scale_colour_manual fixe les couleurs, labs le titre et les noms des axes.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Thème', 'explanation' => 'theme_bw donne un fond blanc, base_size la taille de base du texte. theme modifie ensuite des détails : la légende est supprimée (les facettes nomment déjà les espèces) et les bandeaux de facette passent en gras.', 'line_start' => 16, 'line_end' => 17],
                    ['title' => 'Inspecter l’objet et enregistrer', 'explanation' => 'Un graphique ggplot2 est un objet : graphique$layers contient la liste des couches et graphique$mapping les esthétiques globales. ggsave l’écrit dans un fichier, avec une taille en pouces.', 'line_start' => 19, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'aes', 'role' => 'Relie des colonnes aux propriétés visuelles ; dans ggplot(), il s’applique à toutes les couches.', 'effect_if_increased' => 'Une esthétique déclarée dans une seule couche ne s’applique qu’à elle.', 'starting_value' => 'x, y et colour au niveau global'],
                    ['name' => 'facet_wrap(scales)', 'role' => 'Partage ou non des échelles entre facettes ("fixed", "free", "free_x", "free_y").', 'effect_if_increased' => '"free" zoome chaque facette mais rend les comparaisons trompeuses.', 'starting_value' => '"fixed" (par défaut)'],
                    ['name' => 'method et se (geom_smooth)', 'role' => 'Type de courbe ajustée et affichage de sa bande de confiance.', 'effect_if_increased' => 'method = "loess" suit les courbures ; se = TRUE ajoute la bande d’incertitude.', 'starting_value' => '"lm" et FALSE'],
                    ['name' => 'base_size', 'role' => 'Taille de référence du texte du thème.', 'effect_if_increased' => 'Grossit tous les textes proportionnellement, utile pour une présentation projetée.', 'starting_value' => '11 à 14'],
                    ['name' => 'width, height, dpi (ggsave)', 'role' => 'Taille de l’image en pouces et résolution.', 'effect_if_increased' => 'Une image plus grande rend le texte relativement plus petit ; augmentez alors base_size.', 'starting_value' => '10, 4, 110'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['premier-contact-dataset', 'choisir-graphique', 'suivante'],
    ['choisir-graphique', 'premier-contact-dataset', 'precedente'],
    ['choisir-graphique', 'typologie-variables', 'precedente'],
    ['choisir-graphique', 'histogramme-densite-boxplot', 'suivante'],
    ['choisir-graphique', 'diagramme-barres', 'suivante'],
    ['choisir-graphique', 'nuage-points-correlation', 'suivante'],
    ['histogramme-densite-boxplot', 'choisir-graphique', 'precedente'],
    ['histogramme-densite-boxplot', 'diagramme-barres', 'suivante'],
    ['histogramme-densite-boxplot', 'forme-distribution', 'suivante'],
    ['histogramme-densite-boxplot', 'valeurs-aberrantes', 'suivante'],
    ['diagramme-barres', 'histogramme-densite-boxplot', 'precedente'],
    ['diagramme-barres', 'nuage-points-correlation', 'suivante'],
    ['diagramme-barres', 'tableaux-croises', 'alternative'],
    ['diagramme-barres', 'khi-deux-independance', 'suivante'],
    ['nuage-points-correlation', 'diagramme-barres', 'precedente'],
    ['nuage-points-correlation', 'graphique-serie-temporelle', 'suivante'],
    ['nuage-points-correlation', 'correlation', 'suivante'],
    ['nuage-points-correlation', 'multicolinearite', 'suivante'],
    ['graphique-serie-temporelle', 'nuage-points-correlation', 'precedente'],
    ['graphique-serie-temporelle', 'manipuler-dates-series', 'precedente'],
    ['graphique-serie-temporelle', 'visualiser-resultats-modele', 'suivante'],
    ['graphique-serie-temporelle', 'decomposition-serie', 'suivante'],
    ['visualiser-resultats-modele', 'graphique-serie-temporelle', 'precedente'],
    ['visualiser-resultats-modele', 'bonnes-pratiques-graphiques', 'suivante'],
    ['visualiser-resultats-modele', 'matrice-confusion-metriques', 'suivante'],
    ['visualiser-resultats-modele', 'diagnostic-regression', 'suivante'],
    ['bonnes-pratiques-graphiques', 'visualiser-resultats-modele', 'precedente'],
    ['bonnes-pratiques-graphiques', 'personnaliser-graphiques', 'suivante'],
    ['bonnes-pratiques-graphiques', 'rediger-resultats', 'suivante'],
    ['personnaliser-graphiques', 'bonnes-pratiques-graphiques', 'precedente'],
    ['personnaliser-graphiques', 'choisir-graphique', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
