<?php

// Projet : Prédire le prix des logements en Californie.

return [
    'slug' => 'prix-logements-californie',
    'title' => 'Prédire le prix des logements en Californie',
    'summary' => 'Un projet de régression complet sur 20 640 quartiers californiens : contrôle de la qualité (valeurs plafonnées), exploration géographique, régression linéaire puis forêt aléatoire, analyse des erreurs et importance des variables.',
    'context' => 'Une agence publique d’urbanisme veut estimer la valeur médiane des logements d’un quartier à partir de quelques indicateurs du recensement, sans attendre une expertise immobilière. Elle dispose du recensement californien de 1990 : pour chaque quartier, le revenu médian des ménages, l’âge des logements, le nombre moyen de pièces et de chambres, la population, le nombre moyen d’occupants et la position géographique. La valeur médiane des logements est connue pour ces 20 640 quartiers. L’agence veut savoir quelle précision on peut espérer et quels facteurs pèsent le plus.',
    'objective' => 'Construire un modèle qui prédit valeur_mediane (en centaines de milliers de dollars) et l’évaluer sur des quartiers qu’il n’a jamais vus. Le critère principal est la MAE (erreur absolue moyenne) sur l’échantillon de test, complétée par le RMSE et le R². Le modèle doit battre nettement une référence naïve qui prédit toujours la moyenne.',
    'dataset' => 'logements_californie.csv',
    'problem_type' => 'regression',
    'level' => 'intermediaire',
    'duration_minutes' => 90,
    'skills' => [
        'Charger et décrire un fichier CSV',
        'Détecter des valeurs plafonnées et des valeurs aberrantes',
        'Explorer une variable cible et sa relation à la géographie',
        'Créer des variables utiles (feature engineering)',
        'Séparer entraînement et test sans fuite de données',
        'Comparer une référence naïve, une régression linéaire et une forêt aléatoire',
        'Lire MAE, RMSE et R²',
        'Analyser les erreurs et l’importance des variables par permutation',
    ],
    'conclusion' => 'La forêt aléatoire est le meilleur des trois modèles testés : sur les 4 128 quartiers du test, sa MAE est de 0,339 (environ 33 900 dollars) en Python et de 0,330 en R, contre 0,906 pour la référence naïve et 0,486 pour la régression linéaire. Elle explique environ 80 % de la variance des prix (R² de 0,797 en Python, 0,804 en R), contre 65 % à 66 % pour la régression linéaire. Le revenu médian est de loin le facteur le plus important, suivi de la position géographique (latitude et longitude), qui traduit la proximité de la côte et des grandes agglomérations. La principale limite vient des données elles-mêmes : la valeur est plafonnée à 5, si bien que 992 quartiers ont un prix réel inconnu, et le modèle sous-estime les quartiers chers (biais de -0,761 au-delà de 4 en Python, -0,764 en R). À l’agence, on dirait : le modèle donne une estimation fiable à environ 34 000 dollars près pour la majorité des quartiers, mais il ne doit pas servir pour les quartiers haut de gamme, dont la valeur réelle dépasse le plafond du recensement. Enfin, ces données datent de 1990 : le modèle décrit une hiérarchie des prix, pas les prix actuels.',
    'next_steps' => [
        'Ajouter des variables géographiques plus parlantes, par exemple la distance à San Francisco et à Los Angeles, ou la distance à la côte.',
        'Régler les hyperparamètres de la forêt (nombre de variables par nœud, taille minimale des feuilles) par validation croisée.',
        'Essayer un gradient boosting (XGBoost ou LightGBM), souvent plus précis sur ce type de données tabulaires.',
        'Refaire l’évaluation en excluant les quartiers plafonnés, pour mesurer la précision sur la partie du marché où la vraie valeur est connue.',
    ],
    'tested_versions' => [
        'python' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'scikit-learn 1.9.0', 'matplotlib 3.11.2'],
        'r' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4', 'ggplot2 4.0.1', 'ranger 0.18.0'],
    ],
    'steps' => [
        [
            'title' => 'Charger le fichier CSV',
            'goal' => 'Tout projet commence par la lecture des données brutes. On vérifie immédiatement que le fichier a été lu correctement : le bon nombre de lignes, le bon nombre de colonnes et des noms de colonnes cohérents. Une erreur de séparateur ou d’encodage se verrait dès ici.',
            'interpretation' => 'Le fichier contient 20 640 lignes (une par quartier) et 9 colonnes, en Python comme en R. Les noms de colonnes sont lisibles et correspondent à la description : 8 variables explicatives et la cible valeur_mediane, en dernière position. La lecture est correcte, on peut passer à la description.',
            'fiches' => ['charger-csv'],
            'python' => [
                'code' => <<<'PY'
import pandas as pd

donnees = pd.read_csv("logements_californie.csv")
print(donnees.shape)
print(list(donnees.columns))
PY,
                'output' => <<<'OUTPUT'
(20640, 9)
['revenu_median', 'age_median_logement', 'pieces_moyennes', 'chambres_moyennes', 'population', 'occupants_moyens', 'latitude', 'longitude', 'valeur_mediane']
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(readr))

donnees <- read_csv("logements_californie.csv", show_col_types = FALSE)
print(dim(donnees))
print(names(donnees))
R,
                'output' => <<<'OUTPUT'
[1] 20640     9
[1] "revenu_median"       "age_median_logement" "pieces_moyennes"
[4] "chambres_moyennes"   "population"          "occupants_moyens"
[7] "latitude"            "longitude"           "valeur_mediane"
OUTPUT,
            ],
        ],
        [
            'title' => 'Afficher et décrire les données',
            'goal' => 'Avant toute analyse, on regarde quelques lignes, le type de chaque colonne et un résumé chiffré (moyenne, écart-type, minimum, médiane, maximum). Ce premier contact permet de comprendre les unités et de repérer des valeurs suspectes, par exemple un maximum très éloigné de la médiane.',
            'interpretation' => 'Les 9 colonnes sont numériques (float64 en Python, dbl en R) : aucune conversion n’est nécessaire. Le revenu médian vaut en moyenne 3,87 (soit environ 38 700 dollars, l’unité est la dizaine de milliers de dollars) et la valeur médiane des logements 2,07 (environ 207 000 dollars). Trois maximums attirent l’attention : 141,91 pièces moyennes, 34,07 chambres moyennes et surtout 1 243,33 occupants moyens, alors que les médianes sont de 5,23, 1,05 et 2,82. Autre détail : le maximum de valeur_mediane est 5,00 et celui de l’âge est 52, deux nombres ronds qui ressemblent à des plafonds. On les examine à l’étape suivante.',
            'fiches' => ['premier-contact-dataset', 'indicateurs-position-dispersion'],
            'python' => [
                'code' => <<<'PY'
pd.set_option("display.width", 160)
pd.set_option("display.max_columns", None)
print(donnees.head(3))
print(donnees.dtypes.value_counts())
resume = donnees.describe().T[["mean", "std", "min", "50%", "max"]]
print(resume.round(2))
PY,
                'output' => <<<'OUTPUT'
   revenu_median  age_median_logement  pieces_moyennes  chambres_moyennes  population  occupants_moyens  latitude  longitude  valeur_mediane
0         8.3252                 41.0          6.98413            1.02381       322.0           2.55556     37.88    -122.23           4.526
1         8.3014                 21.0          6.23814            0.97188      2401.0           2.10984     37.86    -122.22           3.585
2         7.2574                 52.0          8.28814            1.07345       496.0           2.80226     37.85    -122.24           3.521
float64    9
Name: count, dtype: int64
                        mean      std     min      50%       max
revenu_median           3.87     1.90    0.50     3.53     15.00
age_median_logement    28.64    12.59    1.00    29.00     52.00
pieces_moyennes         5.43     2.47    0.85     5.23    141.91
chambres_moyennes       1.10     0.47    0.33     1.05     34.07
population           1425.48  1132.46    3.00  1166.00  35682.00
occupants_moyens        3.07    10.39    0.69     2.82   1243.33
latitude               35.63     2.14   32.54    34.26     41.95
longitude            -119.57     2.00 -124.35  -118.49   -114.31
valeur_mediane          2.07     1.15    0.15     1.80      5.00
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
options(width = 160)
print(head(donnees, 3))
resume <- t(sapply(donnees, function(x) {
  c(moyenne = mean(x), ecart_type = sd(x), min = min(x), mediane = median(x), max = max(x))
}))
print(round(resume, 2))
R,
                'output' => <<<'OUTPUT'
# A tibble: 3 × 9
  revenu_median age_median_logement pieces_moyennes chambres_moyennes population occupants_moyens latitude longitude valeur_mediane
          <dbl>               <dbl>           <dbl>             <dbl>      <dbl>            <dbl>    <dbl>     <dbl>          <dbl>
1          8.33                  41            6.98             1.02         322             2.56     37.9     -122.           4.53
2          8.30                  21            6.24             0.972       2401             2.11     37.9     -122.           3.58
3          7.26                  52            8.29             1.07         496             2.80     37.8     -122.           3.52
                    moyenne ecart_type     min mediane      max
revenu_median          3.87       1.90    0.50    3.53    15.00
age_median_logement   28.64      12.59    1.00   29.00    52.00
pieces_moyennes        5.43       2.47    0.85    5.23   141.91
chambres_moyennes      1.10       0.47    0.33    1.05    34.07
population          1425.48    1132.46    3.00 1166.00 35682.00
occupants_moyens       3.07      10.39    0.69    2.82  1243.33
latitude              35.63       2.14   32.54   34.26    41.95
longitude           -119.57       2.00 -124.35 -118.49  -114.31
valeur_mediane         2.07       1.15    0.15    1.80     5.00
OUTPUT,
            ],
        ],
        [
            'title' => 'Contrôler la qualité : manquants, doublons, plafonds',
            'goal' => 'Un modèle n’est jamais meilleur que ses données. On compte les valeurs manquantes et les lignes en double, puis on vérifie l’hypothèse de l’étape précédente : si beaucoup de quartiers ont exactement la valeur maximale, c’est le signe d’un plafond (censure) imposé lors de la collecte. On regarde aussi les valeurs extrêmes du nombre d’occupants.',
            'interpretation' => 'Il n’y a ni valeur manquante ni doublon. En revanche, 965 quartiers ont exactement la valeur maximale 5,00001, de loin la valeur la plus fréquente (la suivante, 1,375, n’apparaît que 122 fois), et 27 autres valent exactement 5, soit 992 quartiers à 5 ou plus. C’est un plafond : pour ces quartiers, on sait seulement que la vraie valeur dépasse 500 000 dollars. L’âge est lui aussi plafonné à 52 ans (1 273 quartiers). Enfin, 37 quartiers ont plus de 10 occupants par logement en moyenne, jusqu’à 1 243,33 : ce sont probablement des résidences collectives (foyers, casernes, campus). Décision : ces anomalies sont réelles et non des erreurs de saisie, on les garde, et on décidera du sort des plafonds à l’étape 7.',
            'fiches' => ['valeurs-manquantes-diagnostic', 'doublons-incoherences', 'valeurs-aberrantes'],
            'python' => [
                'code' => <<<'PY'
print("Valeurs manquantes :", donnees.isna().sum().sum())
print("Lignes en double :", donnees.duplicated().sum())

plafond_valeur = donnees["valeur_mediane"].max()
plafond_age = donnees["age_median_logement"].max()
print("Valeur maximale :", plafond_valeur, "atteinte par",
      (donnees["valeur_mediane"] == plafond_valeur).sum(), "quartiers")
print("Âge maximal :", plafond_age, "atteint par",
      (donnees["age_median_logement"] == plafond_age).sum(), "quartiers")
print("Valeurs les plus fréquentes de la cible :")
print(donnees["valeur_mediane"].value_counts().head(3))
print("Quartiers à 5 ou plus :", (donnees["valeur_mediane"] >= 5).sum())

print("Occupants moyens : maximum", donnees["occupants_moyens"].max(),
      "|", (donnees["occupants_moyens"] > 10).sum(), "quartiers au-dessus de 10")
PY,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0
Valeur maximale : 5.00001 atteinte par 965 quartiers
Âge maximal : 52.0 atteint par 1273 quartiers
Valeurs les plus fréquentes de la cible :
valeur_mediane
5.00001    965
1.37500    122
1.62500    117
Name: count, dtype: int64
Quartiers à 5 ou plus : 992
Occupants moyens : maximum 1243.33333 | 37 quartiers au-dessus de 10
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
cat("Valeurs manquantes :", sum(is.na(donnees)), "\n")
cat("Lignes en double :", sum(duplicated(donnees)), "\n")

plafond_valeur <- max(donnees$valeur_mediane)
plafond_age <- max(donnees$age_median_logement)
cat("Valeur maximale :", plafond_valeur, "atteinte par",
    sum(donnees$valeur_mediane == plafond_valeur), "quartiers\n")
cat("Âge maximal :", plafond_age, "atteint par",
    sum(donnees$age_median_logement == plafond_age), "quartiers\n")
cat("Valeurs les plus fréquentes de la cible :\n")
print(head(sort(table(donnees$valeur_mediane), decreasing = TRUE), 3))
cat("Quartiers à 5 ou plus :", sum(donnees$valeur_mediane >= 5), "\n")

cat("Occupants moyens : maximum", max(donnees$occupants_moyens),
    "|", sum(donnees$occupants_moyens > 10), "quartiers au-dessus de 10\n")
R,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0
Valeur maximale : 5.00001 atteinte par 965 quartiers
Âge maximal : 52 atteint par 1273 quartiers
Valeurs les plus fréquentes de la cible :

5.00001   1.375   1.625
    965     122     117
Quartiers à 5 ou plus : 992
Occupants moyens : maximum 1243.333 | 37 quartiers au-dessus de 10
OUTPUT,
            ],
        ],
        [
            'title' => 'Explorer la distribution de la cible',
            'goal' => 'On regarde la forme de la variable à prédire : est-elle symétrique, étalée, concentrée ? Un histogramme montre aussi visuellement le plafond détecté à l’étape précédente. La forme de la cible conditionne le choix des métriques et la lecture des erreurs.',
            'interpretation' => 'La moyenne (2,069) dépasse la médiane (1,797) : la distribution est étirée vers la droite, avec beaucoup de quartiers modestes et une longue traîne de quartiers chers. Le graphique montre une barre isolée tout à droite, au niveau du plafond, plus haute que toutes les autres : c’est l’accumulation des 992 quartiers dont la vraie valeur est inconnue. Les quartiers à 4 ou plus représentent 8,6 % de l’ensemble. On s’attend donc à ce qu’un modèle ait plus de mal sur cette partie haute.',
            'fiches' => ['histogramme-densite-boxplot', 'forme-distribution'],
            'figure_alt' => 'Histogramme de la valeur médiane des logements : la plupart des quartiers se situent entre 0,5 et 3, la distribution décroît vers la droite, puis une barre très haute apparaît au plafond de 5, marqué par un trait orange en pointillés.',
            'python' => [
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

cible = donnees["valeur_mediane"]
print("Moyenne :", round(cible.mean(), 3), "| médiane :", round(cible.median(), 3))
print("Part des quartiers à 4 ou plus :", round(100 * (cible >= 4).mean(), 1), "%")

fig, ax = plt.subplots(figsize=(7, 4.5))
ax.hist(cible, bins=50, color="#0891b2", edgecolor="white")
ax.axvline(5, color="#c2410c", linestyle="--", label="Plafond à 5")
ax.set_title("Valeur médiane : une distribution étirée à droite et un pic au plafond")
ax.set_xlabel("Valeur médiane (centaines de milliers de dollars)")
ax.set_ylabel("Nombre de quartiers")
ax.legend()
fig.savefig("californie-etape-4-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Moyenne : 2.069 | médiane : 1.797
Part des quartiers à 4 ou plus : 8.6 %
OUTPUT,
                'figure' => 'californie-etape-4-py.png',
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(ggplot2))

cible <- donnees$valeur_mediane
cat("Moyenne :", round(mean(cible), 3), "| médiane :", round(median(cible), 3), "\n")
cat("Part des quartiers à 4 ou plus :", round(100 * mean(cible >= 4), 1), "%\n")

graphique <- ggplot(donnees, aes(x = valeur_mediane)) +
  geom_histogram(bins = 50, fill = "#0891b2", colour = "white") +
  geom_vline(xintercept = 5, colour = "#c2410c", linetype = "dashed") +
  labs(title = "Valeur médiane : une distribution étirée à droite et un pic au plafond",
       x = "Valeur médiane (centaines de milliers de dollars)", y = "Nombre de quartiers") +
  theme_minimal()
ggsave("californie-etape-4-r.png", graphique, width = 7, height = 4.5, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Moyenne : 2.069 | médiane : 1.797
Part des quartiers à 4 ou plus : 8.6 %
OUTPUT,
                'figure' => 'californie-etape-4-r.png',
            ],
        ],
        [
            'title' => 'Relier le prix à la géographie',
            'goal' => 'En immobilier, l’emplacement compte beaucoup. On place chaque quartier sur une carte (longitude en abscisse, latitude en ordonnée) en le colorant selon son prix. Pour chiffrer ce que montre la carte, on découpe la Californie en carrés de 1 degré et on compare la valeur moyenne des carrés assez peuplés.',
            'interpretation' => 'La carte dessine la forme de la Californie et montre que les points jaunes (quartiers chers) se concentrent le long de la côte, autour de la baie de San Francisco et de Los Angeles. Les chiffres le confirment : le carré le plus cher (latitude 37 à 38, longitude -123 à -122, la baie de San Francisco) a une valeur moyenne de 2,872 sur 2 699 quartiers, suivi de la côte de Santa Barbara (2,764) et de la région de Los Angeles (2,629 sur 3 307 quartiers). À l’inverse, les carrés de la vallée Centrale, à l’intérieur des terres, tombent à 0,830 ou moins. Python et R donnent exactement les mêmes chiffres. La latitude et la longitude seront donc des variables utiles, mais leur effet n’est pas linéaire : ce qui compte, c’est la proximité de la côte et des grandes villes.',
            'fiches' => ['nuage-points-correlation', 'agreger-grouper'],
            'figure_alt' => 'Carte de la Californie formée par les quartiers, colorés du violet (bon marché) au jaune (cher) : les quartiers jaunes longent la côte, surtout autour de la baie de San Francisco et de Los Angeles, tandis que l’intérieur des terres est majoritairement violet.',
            'python' => [
                'code' => <<<'PY'
cellules = donnees.assign(lat=donnees["latitude"] // 1, lon=donnees["longitude"] // 1)
grille = cellules.groupby(["lat", "lon"])["valeur_mediane"].agg(quartiers="size", moyenne="mean")
grille = grille[grille["quartiers"] >= 100].sort_values("moyenne", ascending=False)
print("Carrés de 1 degré les plus chers (100 quartiers au moins) :")
print(grille.head(3).round(3))
print("Les moins chers :")
print(grille.tail(3).round(3))

fig, ax = plt.subplots(figsize=(7, 6))
points = ax.scatter(donnees["longitude"], donnees["latitude"], c=cible,
                    cmap="viridis", s=3, alpha=0.6)
fig.colorbar(points, ax=ax, label="Valeur médiane (centaines de milliers de dollars)")
ax.set_title("Les quartiers les plus chers longent la côte")
ax.set_xlabel("Longitude")
ax.set_ylabel("Latitude")
fig.savefig("californie-etape-5-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Carrés de 1 degré les plus chers (100 quartiers au moins) :
             quartiers  moyenne
lat  lon
37.0 -123.0       2699    2.872
34.0 -120.0        381    2.764
     -119.0       3307    2.629
Les moins chers :
             quartiers  moyenne
lat  lon
36.0 -120.0        781    0.830
35.0 -120.0        199    0.794
     -119.0        139    0.753
OUTPUT,
                'figure' => 'californie-etape-5-py.png',
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(dplyr))

grille <- donnees |>
  mutate(lat = floor(latitude), lon = floor(longitude)) |>
  group_by(lat, lon) |>
  summarise(quartiers = n(), moyenne = round(mean(valeur_mediane), 3), .groups = "drop") |>
  filter(quartiers >= 100) |>
  arrange(desc(moyenne))
cat("Carrés de 1 degré les plus chers (100 quartiers au moins) :\n")
print(as.data.frame(head(grille, 3)))
cat("Les moins chers :\n")
print(as.data.frame(tail(grille, 3)))

graphique <- ggplot(donnees, aes(x = longitude, y = latitude, colour = valeur_mediane)) +
  geom_point(size = 0.4, alpha = 0.6) +
  scale_colour_viridis_c(name = "Valeur médiane\n(100 000 $)") +
  coord_quickmap() +
  labs(title = "Les quartiers les plus chers longent la côte", x = "Longitude", y = "Latitude") +
  theme_minimal()
ggsave("californie-etape-5-r.png", graphique, width = 7, height = 6, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Carrés de 1 degré les plus chers (100 quartiers au moins) :
  lat  lon quartiers moyenne
1  37 -123      2699   2.872
2  34 -120       381   2.764
3  34 -119      3307   2.629
Les moins chers :
  lat  lon quartiers moyenne
1  36 -120       781   0.830
2  35 -120       199   0.794
3  35 -119       139   0.753
OUTPUT,
                'figure' => 'californie-etape-5-r.png',
            ],
        ],
        [
            'title' => 'Mesurer les corrélations avec la cible',
            'goal' => 'Le coefficient de corrélation de Pearson mesure la force d’une liaison linéaire entre chaque variable et le prix, de -1 à 1. On trie les variables par valeur absolue pour voir lesquelles ont, seules, le lien le plus fort. Une corrélation faible ne veut pas dire que la variable est inutile : elle peut agir de façon non linéaire ou en combinaison avec d’autres.',
            'interpretation' => 'Le revenu médian domine nettement avec une corrélation de 0,688 : plus les habitants sont aisés, plus les logements valent cher. Toutes les autres variables sont faiblement corrélées au prix, entre 0,152 (pièces moyennes) et -0,024 (occupants moyens). La latitude (-0,144) et la longitude (-0,046) paraissent peu liées au prix, alors que la carte de l’étape 5 montre un effet géographique très fort : c’est l’exemple typique d’une liaison non linéaire que Pearson ne capte pas. Les deux langages donnent les mêmes valeurs. On garde donc toutes les variables et on cherchera à en construire de plus informatives.',
            'fiches' => ['correlation', 'nuage-points-correlation'],
            'python' => [
                'code' => <<<'PY'
correlations = donnees.corr()["valeur_mediane"].drop("valeur_mediane")
print(correlations.sort_values(key=abs, ascending=False).round(3))
PY,
                'output' => <<<'OUTPUT'
revenu_median          0.688
pieces_moyennes        0.152
latitude              -0.144
age_median_logement    0.106
chambres_moyennes     -0.047
longitude             -0.046
population            -0.025
occupants_moyens      -0.024
Name: valeur_mediane, dtype: float64
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
correlations <- cor(donnees)[, "valeur_mediane"]
correlations <- correlations[names(correlations) != "valeur_mediane"]
correlations <- correlations[order(-abs(correlations))]
print(data.frame(correlation = round(correlations, 3)))
R,
                'output' => <<<'OUTPUT'
                    correlation
revenu_median             0.688
pieces_moyennes           0.152
latitude                 -0.144
age_median_logement       0.106
chambres_moyennes        -0.047
longitude                -0.046
population               -0.025
occupants_moyens         -0.024
OUTPUT,
            ],
        ],
        [
            'title' => 'Préparer les variables et décider du sort des plafonds',
            'goal' => 'On crée deux variables qui ont un sens métier : le nombre de pièces par occupant (l’espace dont dispose chaque habitant) et la part des chambres parmi les pièces (un logement avec beaucoup de pièces autres que des chambres est souvent plus haut de gamme). Il faut aussi décider quoi faire des quartiers plafonnés : les supprimer, ou les garder en sachant que leur vraie valeur est inconnue.',
            'interpretation' => 'Les deux nouvelles variables sont mieux corrélées au prix que les variables d’origine (hors revenu) : 0,209 pour pieces_par_occupant et -0,256 pour chambres_par_piece, contre 0,152 au mieux auparavant. Pour les 992 quartiers plafonnés (4,8 % des données), on choisit de les conserver. Les supprimer donnerait des scores flatteurs mais trompeurs : le modèle ne verrait plus aucun quartier cher, alors que l’agence devra en estimer. En les gardant, on accepte que le modèle ne puisse pas prédire au-delà de 5, et on mesurera ce coût à l’étape 11. L’âge plafonné à 52 et les quartiers à forte occupation sont gardés tels quels : 52 signifie simplement « 52 ans ou plus », et les modèles à base d’arbres sont peu sensibles aux valeurs extrêmes. Le tableau compte désormais 11 colonnes.',
            'fiches' => ['feature-engineering', 'valeurs-aberrantes'],
            'python' => [
                'code' => <<<'PY'
donnees["pieces_par_occupant"] = donnees["pieces_moyennes"] / donnees["occupants_moyens"]
donnees["chambres_par_piece"] = donnees["chambres_moyennes"] / donnees["pieces_moyennes"]
nouvelles = ["pieces_par_occupant", "chambres_par_piece"]
print(donnees[nouvelles].corrwith(donnees["valeur_mediane"]).round(3))

plafonnee = donnees["valeur_mediane"] >= 5
print("Quartiers plafonnés conservés :", plafonnee.sum(),
      "soit", round(100 * plafonnee.mean(), 1), "%")
print(donnees.shape)
PY,
                'output' => <<<'OUTPUT'
pieces_par_occupant    0.209
chambres_par_piece    -0.256
dtype: float64
Quartiers plafonnés conservés : 992 soit 4.8 %
(20640, 11)
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
donnees <- donnees |>
  mutate(pieces_par_occupant = pieces_moyennes / occupants_moyens,
         chambres_par_piece = chambres_moyennes / pieces_moyennes)
print(round(cor(donnees[, c("pieces_par_occupant", "chambres_par_piece")],
                donnees$valeur_mediane), 3))

plafonnee <- donnees$valeur_mediane >= 5
cat("Quartiers plafonnés conservés :", sum(plafonnee),
    "soit", round(100 * mean(plafonnee), 1), "%\n")
print(dim(donnees))
R,
                'output' => <<<'OUTPUT'
                      [,1]
pieces_par_occupant  0.209
chambres_par_piece  -0.256
Quartiers plafonnés conservés : 992 soit 4.8 %
[1] 20640    11
OUTPUT,
            ],
        ],
        [
            'title' => 'Séparer entraînement et test',
            'goal' => 'Pour juger honnêtement un modèle, on le teste sur des quartiers qu’il n’a pas vus pendant l’apprentissage. On met de côté 20 % des lignes, tirées au hasard avec une graine fixe (42) pour que le résultat soit reproductible. Toute décision qui dépend des données (moyenne de référence, réglages) se prendra uniquement sur la partie entraînement, pour éviter une fuite de données.',
            'interpretation' => 'On obtient 16 512 quartiers pour l’entraînement et 4 128 pour le test, avec 10 variables explicatives (les 8 d’origine et les 2 créées). La moyenne de la cible est très proche dans les deux parties (2,072 et 2,055 en Python, 2,07 et 2,061 en R) : le tirage n’a pas créé de déséquilibre. Python et R ne tirent pas les mêmes quartiers (train_test_split et sample utilisent des générateurs différents), donc les scores des étapes suivantes différeront légèrement entre les deux langages.',
            'fiches' => ['separation-entrainement-test', 'fuite-donnees'],
            'python' => [
                'code' => <<<'PY'
from sklearn.model_selection import train_test_split

variables = [colonne for colonne in donnees.columns if colonne != "valeur_mediane"]
X_train, X_test, y_train, y_test = train_test_split(
    donnees[variables], donnees["valeur_mediane"], test_size=0.2, random_state=42)
print("Entraînement :", len(X_train), "lignes | test :", len(X_test), "lignes")
print("Moyenne de la cible :", round(y_train.mean(), 3), "(entraînement) et",
      round(y_test.mean(), 3), "(test)")
print("Variables explicatives :", len(variables))
PY,
                'output' => <<<'OUTPUT'
Entraînement : 16512 lignes | test : 4128 lignes
Moyenne de la cible : 2.072 (entraînement) et 2.055 (test)
Variables explicatives : 10
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
set.seed(42)
indices_train <- sample(nrow(donnees), size = round(0.8 * nrow(donnees)))
train <- donnees[indices_train, ]
test <- donnees[-indices_train, ]
cat("Entraînement :", nrow(train), "lignes | test :", nrow(test), "lignes\n")
cat("Moyenne de la cible :", round(mean(train$valeur_mediane), 3), "(entraînement) et",
    round(mean(test$valeur_mediane), 3), "(test)\n")
cat("Variables explicatives :", ncol(train) - 1, "\n")
R,
                'output' => <<<'OUTPUT'
Entraînement : 16512 lignes | test : 4128 lignes
Moyenne de la cible : 2.07 (entraînement) et 2.061 (test)
Variables explicatives : 10
OUTPUT,
            ],
        ],
        [
            'title' => 'Comparer une référence naïve et une régression linéaire',
            'goal' => 'Un score n’a de sens que comparé à une référence. La plus simple prédit toujours la moyenne d’entraînement, sans regarder les variables. On entraîne ensuite une régression linéaire multiple, modèle simple et interprétable. On évalue les deux sur le test avec la MAE (erreur absolue moyenne), le RMSE (racine de l’erreur quadratique moyenne, qui pénalise davantage les grosses erreurs) et le R² (part de la variance expliquée).',
            'interpretation' => 'La référence naïve se trompe en moyenne de 0,906 (environ 90 600 dollars) en Python et de 0,910 en R, avec un R² nul, comme attendu. La régression linéaire divise presque l’erreur par deux : MAE de 0,486 et R² de 0,652 en Python (0,482 et 0,660 en R). Les coefficients se lisent « toutes choses égales par ailleurs » : 1 unité de revenu en plus (10 000 dollars) augmente la valeur prédite de 0,415 (environ 41 500 dollars) ; la latitude et la longitude ont toutes deux un coefficient d’environ -0,415, donc le prix baisse quand on va vers le nord ou vers l’est, c’est-à-dire en s’éloignant de la côte sud. Le coefficient élevé de chambres_par_piece (4,163 en Python, 3,849 en R) vient de ce que cette variable varie sur une petite échelle ; il ne faut pas comparer les coefficients entre variables d’unités différentes. Ce modèle reste limité, car il ne peut pas représenter l’effet non linéaire de la géographie vu à l’étape 5.',
            'fiches' => ['regression-lineaire-multiple', 'metriques-regression'],
            'python' => [
                'code' => <<<'PY'
import numpy as np
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

def evaluer(nom, reel, predit):
    mae = mean_absolute_error(reel, predit)
    rmse = np.sqrt(mean_squared_error(reel, predit))
    print(f"{nom} : MAE = {mae:.3f}  RMSE = {rmse:.3f}  R² = {r2_score(reel, predit):.3f}")

evaluer("Référence naïve", y_test, np.full(len(y_test), y_train.mean()))

lineaire = LinearRegression().fit(X_train, y_train)
print("Constante :", round(lineaire.intercept_, 3))
print(pd.Series(lineaire.coef_, index=variables).round(3).to_string())
evaluer("Régression linéaire", y_test, lineaire.predict(X_test))
PY,
                'output' => <<<'OUTPUT'
Référence naïve : MAE = 0.906  RMSE = 1.145  R² = -0.000
Constante : -35.73
revenu_median          0.415
age_median_logement    0.010
pieces_moyennes       -0.062
chambres_moyennes     -0.520
population             0.000
occupants_moyens      -0.002
latitude              -0.415
longitude             -0.416
pieces_par_occupant    0.461
chambres_par_piece     4.163
Régression linéaire : MAE = 0.486  RMSE = 0.675  R² = 0.652
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
evaluer <- function(nom, reel, predit) {
  mae <- mean(abs(reel - predit))
  rmse <- sqrt(mean((reel - predit)^2))
  r2 <- 1 - sum((reel - predit)^2) / sum((reel - mean(reel))^2)
  cat(sprintf("%s : MAE = %.3f  RMSE = %.3f  R² = %.3f\n", nom, mae, rmse, r2))
}

evaluer("Référence naïve", test$valeur_mediane, rep(mean(train$valeur_mediane), nrow(test)))

lineaire <- lm(valeur_mediane ~ ., data = train)
print(data.frame(coefficient = round(coef(lineaire), 3)))
evaluer("Régression linéaire", test$valeur_mediane, predict(lineaire, test))
R,
                'output' => <<<'OUTPUT'
Référence naïve : MAE = 0.910  RMSE = 1.146  R² = -0.000
                    coefficient
(Intercept)             -35.342
revenu_median             0.416
age_median_logement       0.010
pieces_moyennes          -0.082
chambres_moyennes        -0.459
population                0.000
occupants_moyens         -0.001
latitude                 -0.413
longitude                -0.413
pieces_par_occupant       0.475
chambres_par_piece        3.849
Régression linéaire : MAE = 0.482  RMSE = 0.668  R² = 0.660
OUTPUT,
            ],
        ],
        [
            'title' => 'Entraîner une forêt aléatoire',
            'goal' => 'Une forêt aléatoire combine de nombreux arbres de décision et capte naturellement les effets non linéaires et les interactions, comme « proche de la côte et revenu élevé ». On garde des réglages raisonnables pour rester rapide : 100 arbres, au moins 5 quartiers par feuille (ce qui limite le surapprentissage) et la moitié des variables tirées au hasard à chaque nœud. On compare le score d’entraînement et le score de test pour détecter un éventuel surapprentissage.',
            'interpretation' => 'Sur le test, la forêt obtient une MAE de 0,339 et un R² de 0,797 en Python (0,330 et 0,804 avec ranger en R) : l’erreur moyenne baisse d’environ 30 % par rapport à la régression linéaire (0,486) et le R² gagne près de 15 points. Le score d’entraînement est meilleur (R² de 0,906 en Python, 0,928 en R) : la forêt colle un peu plus aux données qu’elle a vues, ce qui est normal pour ce type de modèle. L’écart reste modéré et le score de test, le seul qui compte, est nettement le meilleur. On retient donc la forêt aléatoire comme modèle final.',
            'fiches' => ['random-forest', 'diagnostic-surapprentissage', 'comparer-modeles'],
            'python' => [
                'code' => <<<'PY'
from sklearn.ensemble import RandomForestRegressor

foret = RandomForestRegressor(n_estimators=100, min_samples_leaf=5, max_features=0.5,
                              n_jobs=-1, random_state=42)
foret.fit(X_train, y_train)
prediction_foret = foret.predict(X_test)
evaluer("Forêt, entraînement", y_train, foret.predict(X_train))
evaluer("Forêt, test", y_test, prediction_foret)
PY,
                'output' => <<<'OUTPUT'
Forêt, entraînement : MAE = 0.227  RMSE = 0.354  R² = 0.906
Forêt, test : MAE = 0.339  RMSE = 0.516  R² = 0.797
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(ranger))

foret <- ranger(valeur_mediane ~ ., data = train, num.trees = 100, mtry = 5,
                min.bucket = 5, seed = 42, num.threads = 1)
prediction_foret <- predict(foret, test, num.threads = 1)$predictions
evaluer("Forêt, entraînement", train$valeur_mediane,
        predict(foret, train, num.threads = 1)$predictions)
evaluer("Forêt, test", test$valeur_mediane, prediction_foret)
R,
                'output' => <<<'OUTPUT'
Forêt, entraînement : MAE = 0.196  RMSE = 0.311  R² = 0.928
Forêt, test : MAE = 0.330  RMSE = 0.507  R² = 0.804
OUTPUT,
            ],
        ],
        [
            'title' => 'Analyser les erreurs du modèle',
            'goal' => 'Une erreur moyenne cache des situations très différentes. On découpe le test par tranche de valeur réelle et on calcule, pour chaque tranche, l’erreur absolue moyenne et le biais (moyenne de prédit moins réel : négatif si le modèle sous-estime). Le graphique « prédit contre réel » montre d’un coup d’œil où les points s’écartent de la diagonale, qui correspond à une prédiction parfaite.',
            'interpretation' => 'Le modèle est précis pour les quartiers entre 1 et 2 (MAE de 0,243 en Python, 0,244 en R), mais son erreur grandit avec le prix : 0,784 au-delà de 4 en Python (0,788 en R). Le biais change de signe : les quartiers bon marché sont surestimés (+0,229 sous 1 en Python, +0,209 en R) et les quartiers chers sont sous-estimés (-0,761 au-delà de 4 en Python, -0,764 en R). C’est un effet classique de « retour vers la moyenne », aggravé par le plafond : sur le graphique, la colonne verticale de points à 5 correspond aux quartiers plafonnés, que la forêt prédit en moyenne à 4,189 en Python (4,294 en R) et parfois bien plus bas. Pour ces quartiers, la vraie erreur est même probablement plus grande, puisque leur valeur réelle dépasse 5. Le modèle est donc fiable pour le cœur du marché, beaucoup moins pour le haut de gamme.',
            'fiches' => ['diagnostic-regression', 'visualiser-resultats-modele'],
            'figure_alt' => 'Nuage de points de la valeur prédite par la forêt aléatoire en fonction de la valeur réelle, avec la diagonale de prédiction parfaite en pointillés orange : les points suivent bien la diagonale jusqu’à 3, puis passent sous elle, et une colonne verticale de points apparaît à 5, au niveau du plafond.',
            'python' => [
                'code' => <<<'PY'
erreurs = pd.DataFrame({"reel": y_test, "predit": prediction_foret})
erreurs["ecart"] = erreurs["predit"] - erreurs["reel"]
erreurs["erreur_absolue"] = erreurs["ecart"].abs()
tranches = pd.cut(erreurs["reel"], bins=[0, 1, 2, 3, 4, 5.1])
bilan = erreurs.groupby(tranches, observed=True).agg(
    quartiers=("reel", "size"), mae=("erreur_absolue", "mean"), biais=("ecart", "mean"))
print(bilan.round(3))
plafond_test = erreurs["reel"] >= 5
print("Plafonnés : prédiction moyenne", round(erreurs.loc[plafond_test, "predit"].mean(), 3))

fig, ax = plt.subplots(figsize=(6, 6))
ax.scatter(erreurs["reel"], erreurs["predit"], s=4, alpha=0.3, color="#0891b2")
ax.plot([0, 5.2], [0, 5.2], color="#c2410c", linestyle="--", label="Prédiction parfaite")
ax.set_title("Forêt aléatoire : les quartiers chers sont sous-estimés")
ax.set_xlabel("Valeur réelle (centaines de milliers de dollars)")
ax.set_ylabel("Valeur prédite (centaines de milliers de dollars)")
ax.legend()
fig.savefig("californie-etape-11-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
            quartiers    mae  biais
reel
(0.0, 1.0]        739  0.250  0.229
(1.0, 2.0]       1682  0.243  0.146
(2.0, 3.0]        956  0.342 -0.018
(3.0, 4.0]        412  0.515 -0.297
(4.0, 5.1]        339  0.784 -0.761
Plafonnés : prédiction moyenne 4.189
OUTPUT,
                'figure' => 'californie-etape-11-py.png',
            ],
            'r' => [
                'code' => <<<'R'
erreurs <- data.frame(reel = test$valeur_mediane, predit = prediction_foret) |>
  mutate(ecart = predit - reel, erreur_absolue = abs(ecart))
bilan <- erreurs |>
  mutate(tranche = cut(reel, breaks = c(0, 1, 2, 3, 4, 5.1))) |>
  group_by(tranche) |>
  summarise(quartiers = n(), mae = round(mean(erreur_absolue), 3), biais = round(mean(ecart), 3))
print(as.data.frame(bilan))
cat("Plafonnés : prédiction moyenne", round(mean(erreurs$predit[erreurs$reel >= 5]), 3), "\n")

graphique <- ggplot(erreurs, aes(x = reel, y = predit)) +
  geom_point(size = 0.6, alpha = 0.3, colour = "#0891b2") +
  geom_abline(slope = 1, intercept = 0, colour = "#c2410c", linetype = "dashed") +
  coord_equal() +
  labs(title = "Forêt aléatoire : les quartiers chers sont sous-estimés",
       x = "Valeur réelle (centaines de milliers de dollars)",
       y = "Valeur prédite (centaines de milliers de dollars)") +
  theme_minimal()
ggsave("californie-etape-11-r.png", graphique, width = 6, height = 6, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
  tranche quartiers   mae  biais
1   (0,1]       757 0.223  0.209
2   (1,2]      1632 0.244  0.146
3   (2,3]       974 0.319 -0.027
4   (3,4]       429 0.510 -0.325
5 (4,5.1]       336 0.788 -0.764
Plafonnés : prédiction moyenne 4.294
OUTPUT,
                'figure' => 'californie-etape-11-r.png',
            ],
        ],
        [
            'title' => 'Mesurer l’importance des variables',
            'goal' => 'Pour expliquer le modèle au commanditaire, on mesure ce que chaque variable apporte. L’importance par permutation mélange au hasard une colonne du test, ce qui casse son lien avec le prix, et regarde de combien le RMSE augmente. On répète 5 fois pour chaque variable. Plus la hausse est forte, plus le modèle dépend de cette variable.',
            'interpretation' => 'Le revenu médian est la variable dont le modèle dépend le plus : le mélanger augmente le RMSE de 0,516 en Python (0,526 en R), soit un RMSE qui passe d’environ 0,52 à plus de 1. Viennent ensuite la latitude (0,265 en Python, 0,281 en R) et la longitude (0,219 et 0,233) : la forêt a bien exploité l’effet géographique que la corrélation linéaire sous-estimait à l’étape 6. Le nombre moyen d’occupants (0,117 en Python, 0,099 en R), l’âge des logements et les deux variables créées à l’étape 7 apportent un complément utile, tandis que pieces_moyennes, population et chambres_moyennes ne pèsent presque rien (0,010 au plus). L’ordre est identique dans les deux langages. On pourrait retirer ces trois dernières variables sans perte notable.',
            'fiches' => ['importance-variables-permutation', 'rediger-resultats'],
            'figure_alt' => 'Diagramme en barres horizontales de la hausse du RMSE après permutation de chaque variable : le revenu médian arrive largement en tête (environ 0,52), suivi de la latitude et de la longitude (entre 0,2 et 0,3), puis des autres variables, nettement plus faibles.',
            'python' => [
                'code' => <<<'PY'
from sklearn.inspection import permutation_importance

permutation = permutation_importance(foret, X_test, y_test, n_repeats=5, random_state=42,
                                     scoring="neg_root_mean_squared_error")
importance = pd.Series(permutation.importances_mean, index=variables).sort_values()
print("Hausse du RMSE quand on mélange la variable :")
print(importance.sort_values(ascending=False).round(3).to_string())

fig, ax = plt.subplots(figsize=(7, 4.5))
ax.barh(importance.index, importance.values, color="#0891b2")
ax.set_title("Le revenu et la position géographique dominent la prédiction")
ax.set_xlabel("Hausse du RMSE sur le test après permutation")
fig.savefig("californie-etape-12-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Hausse du RMSE quand on mélange la variable :
revenu_median          0.516
latitude               0.265
longitude              0.219
occupants_moyens       0.117
age_median_logement    0.068
pieces_par_occupant    0.046
chambres_par_piece     0.027
pieces_moyennes        0.010
population             0.005
chambres_moyennes      0.004
OUTPUT,
                'figure' => 'californie-etape-12-py.png',
            ],
            'r' => [
                'code' => <<<'R'
set.seed(42)
rmse_test <- sqrt(mean((test$valeur_mediane - prediction_foret)^2))
variables <- setdiff(names(train), "valeur_mediane")
importance <- sapply(variables, function(variable) {
  mean(replicate(5, {
    melange <- test
    melange[[variable]] <- sample(melange[[variable]])
    predit <- predict(foret, melange, num.threads = 1)$predictions
    sqrt(mean((test$valeur_mediane - predit)^2)) - rmse_test
  }))
})
importance <- sort(importance, decreasing = TRUE)
cat("Hausse du RMSE quand on mélange la variable :\n")
print(data.frame(hausse_rmse = round(importance, 3)))

graphique <- ggplot(data.frame(variable = names(importance), hausse = importance),
                    aes(x = hausse, y = reorder(variable, hausse))) +
  geom_col(fill = "#0891b2") +
  labs(title = "Le revenu et la position géographique dominent la prédiction",
       x = "Hausse du RMSE sur le test après permutation", y = NULL) +
  theme_minimal()
ggsave("californie-etape-12-r.png", graphique, width = 7, height = 4.5, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Hausse du RMSE quand on mélange la variable :
                    hausse_rmse
revenu_median             0.526
latitude                  0.281
longitude                 0.233
occupants_moyens          0.099
age_median_logement       0.075
pieces_par_occupant       0.062
chambres_par_piece        0.024
pieces_moyennes           0.010
population                0.007
chambres_moyennes         0.005
OUTPUT,
                'figure' => 'californie-etape-12-r.png',
            ],
        ],
    ],
];
