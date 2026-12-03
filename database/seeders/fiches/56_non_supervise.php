<?php

// Lot 56 : apprentissage non supervisé (DBSCAN, évaluation d’un clustering, anomalies) et compléments d’analyse multivariée (AFE, MDS, AFM).

$partieNonSupervise = 'Partie 10 : Apprentissage non supervisé et réduction de dimension';
$partieMultivariee = 'Partie 6 : Analyse de données multivariée';

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'dbscan',
            'title' => 'DBSCAN : des groupes de forme libre et du bruit',
            'level' => 'intermediaire',
            'summary' => 'Regrouper les points situés dans des zones denses, quelle que soit la forme des groupes, et laisser de côté les points isolés comme du bruit.',
            'principle' => 'DBSCAN (Density-Based Spatial Clustering of Applications with Noise, regroupement fondé sur la densité) ne cherche pas des centres comme K-means. Il regarde, autour de chaque point, le disque de rayon eps. Si ce disque contient au moins min_samples points (le point compris), le point est un « point cœur » : il est dans une zone dense. Les points cœurs voisins sont reliés de proche en proche et forment un groupe, qui peut avoir n’importe quelle forme (une lune, un anneau, un serpentin). Un point qui n’est proche d’aucun point cœur est déclaré bruit : il n’appartient à aucun groupe. Le nombre de groupes n’est pas fixé à l’avance ; il découle de eps. Pour choisir eps, on trace la distance de chaque point à son k-ième voisin, triée : le « coude » de cette courbe sépare les points des zones denses des points isolés.',
            'when_to_use' => [
                'Les groupes attendus ont des formes allongées ou courbes, que K-means découperait mal.',
                'Vos données contiennent des points isolés que vous ne voulez pas forcer dans un groupe.',
                'Vous ne connaissez pas le nombre de groupes à l’avance.',
            ],
            'when_to_avoid' => [
                'Les groupes ont des densités très différentes : un seul eps ne convient pas à tous (pensez à OPTICS ou HDBSCAN).',
                'Les variables sont nombreuses (des dizaines) : les distances se ressemblent toutes et la notion de densité perd son sens.',
                'Les variables ont des unités différentes et n’ont pas été standardisées : eps n’aurait pas le même sens sur chaque axe.',
            ],
            'result_reading' => 'En Python, la moitié des points ont leur 4e voisin à moins de 0,097, 90 % à moins de 0,159 et 95 % à moins de 0,19 : la courbe triée (graphique de gauche) reste plate puis monte brusquement vers 0,15 à 0,2. Le balayage confirme ce choix. Avec eps = 0,05, presque tout est du bruit (294 points sur 315) ; avec 0,1, les lunes sont émiettées en 19 groupes ; avec 0,15, on obtient 2 groupes et 11 points de bruit ; avec 0,5, les deux lunes fusionnent en 1 groupe. Pour eps = 0,15, le tableau croisé est presque parfait : la lune 0 est entièrement dans le groupe 1 (149 points, 1 en bruit), la lune 1 dans le groupe 0 (148 points, 2 en bruit), et 8 des 15 parasites sont classés en bruit ; les 7 autres sont tombés par hasard tout près d’une lune et y sont rattachés, ce qui est logique. K-means avec 2 groupes coupe au contraire chaque lune en deux : 38 et 37 points sont placés dans le mauvais groupe, car il cherche des groupes ronds autour d’un centre. En R, les données sont tirées autrement : le coude est au même endroit (quantiles 0,092, 0,145, 0,184), eps = 0,15 donne 2 groupes avec 148 et 147 points bien placés, 11 parasites sur 15 en bruit, et K-means mélange encore 35 et 41 points.',
            'report_sentence' => null,
            'common_errors' => [
                'Choisir eps au hasard au lieu de regarder le graphique des distances au k-ième voisin.',
                'Oublier de standardiser les variables avant de calculer des distances.',
                'Lire le groupe -1 (Python) ou 0 (R) comme un vrai groupe : ce sont les points de bruit.',
                'Conclure que DBSCAN est meilleur dans tous les cas : sur des groupes ronds et de densités différentes, K-means ou un mélange gaussien fait souvent mieux.',
                'Changer min_samples sans réajuster eps : les deux paramètres définissent ensemble la densité minimale.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'etape-entrainer', 'outil-scikit-learn', 'outil-dbscan'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['matplotlib', 'numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Distance au 4e voisin (quantiles 50, 90, 95 %) : [0.097 0.159 0.19 ]
eps = 0.05 : 4 groupe(s), 294 points de bruit
eps = 0.1 : 19 groupe(s), 72 points de bruit
eps = 0.15 : 2 groupe(s), 11 points de bruit
eps = 0.3 : 2 groupe(s), 5 points de bruit
eps = 0.5 : 1 groupe(s), 2 points de bruit
DBSCAN (lignes : vraie lune, colonnes : groupe trouvé) :
groupe  -1    0    1
lune
0        1    0  149
1        2  148    0
Parasites classés en bruit : 8 sur 15
K-means :
groupe    0    1
lune
0        38  112
1       113   37
OUTPUT,
                    'figure' => 'dbscan-py.png',
                    'figure_alt' => 'Trois panneaux : à gauche, la distance de chaque point à son 4e voisin, triée, plate puis en forte hausse au-delà de 0,15 (ligne pointillée) ; au centre, K-means coupe chacune des deux demi-lunes en deux moitiés ; à droite, DBSCAN colore chaque demi-lune d’une seule couleur et laisse en gris les points isolés.',
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
from sklearn.cluster import DBSCAN, KMeans
from sklearn.datasets import make_moons
from sklearn.neighbors import NearestNeighbors

lunes, vrai = make_moons(n_samples=300, noise=0.08, random_state=42)  # Deux demi-lunes.
parasites = np.random.default_rng(42).uniform([-1.5, -1], [2.5, 1.5], size=(15, 2))
X = np.vstack([lunes, parasites])  # 300 points en demi-lunes + 15 points isolés.

voisins = NearestNeighbors(n_neighbors=5).fit(X)  # Le point lui-même + 4 voisins.
distances, _ = voisins.kneighbors(X)
k_dist = np.sort(distances[:, -1])  # Distance de chaque point à son 4e voisin, triée.
print("Distance au 4e voisin (quantiles 50, 90, 95 %) :", np.quantile(k_dist, [0.5, 0.9, 0.95]).round(3))
for eps in [0.05, 0.1, 0.15, 0.3, 0.5]:
    g = DBSCAN(eps=eps, min_samples=5).fit_predict(X)
    print(f"eps = {eps} : {len(set(g) - {-1})} groupe(s), {np.sum(g == -1)} points de bruit")

dbscan = DBSCAN(eps=0.15, min_samples=5).fit_predict(X)  # -1 = bruit.
kmeans = KMeans(n_clusters=2, n_init=10, random_state=42).fit_predict(X)
print("DBSCAN (lignes : vraie lune, colonnes : groupe trouvé) :")
print(pd.crosstab(vrai, dbscan[:300], rownames=["lune"], colnames=["groupe"]))
print("Parasites classés en bruit :", np.sum(dbscan[300:] == -1), "sur 15")
print("K-means :")
print(pd.crosstab(vrai, kmeans[:300], rownames=["lune"], colnames=["groupe"]))

fig, axes = plt.subplots(1, 3, figsize=(12, 3.8))
axes[0].plot(k_dist, color="#0891b2")
axes[0].axhline(0.15, color="#c2410c", linestyle="--", label="eps = 0,15")
axes[0].set(title="Distance au 4e voisin (triée)", xlabel="Points triés", ylabel="Distance")
axes[0].legend()
couleurs = np.array(["#0891b2", "#047857", "#6366f1", "#be123c"])
for ax, g, titre in [(axes[1], kmeans, "K-means : coupe les lunes en deux"),
                     (axes[2], dbscan, "DBSCAN : suit les lunes, isole le bruit")]:
    ax.scatter(X[:, 0], X[:, 1], s=12, c=np.where(g < 0, "#64748b", couleurs[g % 4]))
    ax.set(title=titre, xlabel="x", ylabel="y")
plt.tight_layout()
plt.savefig("dbscan-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'matplotlib passe en mode Agg pour écrire une image sans fenêtre. DBSCAN et KMeans sont les deux méthodes comparées ; make_moons fabrique les données ; NearestNeighbors calcule les distances aux voisins.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Fabriquer des demi-lunes et du bruit', 'explanation' => 'make_moons crée 300 points en deux demi-lunes imbriquées ; vrai garde la lune d’origine de chaque point pour juger le résultat. On ajoute 15 points tirés au hasard dans tout le rectangle, qui jouent le rôle de parasites.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Graphique des k plus proches distances', 'explanation' => 'Pour chaque point, kneighbors renvoie les distances à ses 5 plus proches voisins, lui-même compris (distance 0). La dernière colonne est donc la distance au 4e autre point. Triées, ces distances dessinent une courbe dont le coude indique une bonne valeur de eps.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Essayer plusieurs eps', 'explanation' => 'fit_predict renvoie le numéro de groupe de chaque point, -1 pour le bruit. On compte les groupes (en retirant -1) et les points de bruit pour voir l’effet de eps.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Comparer DBSCAN et K-means', 'explanation' => 'On retient eps = 0,15, au niveau du coude. pd.crosstab croise la vraie lune et le groupe trouvé pour les 300 premiers points ; on compte ensuite combien des 15 parasites (les lignes 300 et suivantes) sont classés en bruit. K-means reçoit le bon nombre de groupes (2), ce qui l’avantage, et se trompe quand même.', 'line_start' => 22, 'line_end' => 28],
                        ['title' => 'Dessiner les trois panneaux', 'explanation' => 'Le panneau de gauche montre la courbe des distances et le seuil choisi ; les deux autres colorent les points selon K-means puis selon DBSCAN, le bruit en gris.', 'line_start' => 30, 'line_end' => 41],
                    ],
                    'parameters' => [
                        ['name' => 'eps', 'role' => 'Rayon du voisinage : deux points sont voisins si leur distance est inférieure à eps.', 'effect_if_increased' => 'Moins de bruit et des groupes plus gros, jusqu’à fusionner des groupes distincts (1 seul groupe à 0,5).', 'starting_value' => 'Le coude du graphique des distances (0,15 ici)'],
                        ['name' => 'min_samples', 'role' => 'Nombre minimal de points, le point compris, dans le voisinage pour être un point cœur.', 'effect_if_increased' => 'Exige une densité plus forte : plus de points deviennent du bruit.', 'starting_value' => '5, ou 2 fois le nombre de variables'],
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins renvoyés par NearestNeighbors, le point lui-même compris.', 'effect_if_increased' => 'Doit rester égal à min_samples pour que la courbe corresponde au même critère de densité.', 'starting_value' => '5 (= min_samples)'],
                        ['name' => 'n_clusters', 'role' => 'Nombre de groupes imposé à K-means.', 'effect_if_increased' => 'Avec plus de groupes, K-means découpe les lunes en morceaux encore plus petits.', 'starting_value' => '2'],
                        ['name' => 'noise (make_moons)', 'role' => 'Écart-type du bruit gaussien ajouté autour des demi-lunes.', 'effect_if_increased' => 'Les lunes s’épaississent et se touchent ; DBSCAN finit par les fusionner.', 'starting_value' => '0.08'],
                    ],
                ],
                [
                    'slug' => 'r-dbscan',
                    'language' => 'r',
                    'libraries' => ['dbscan'],
                    'target_versions' => ['R 4.5.2', 'dbscan 1.2.4'],
                    'tested_versions' => ['R 4.5.2', 'dbscan 1.2.4'],
                    'sample_output' => <<<'OUTPUT'
Distance au 4e voisin (quantiles 50, 90, 95 %) : 0.092 0.145 0.184
eps = 0.05 : 6 groupe(s), 283 points de bruit
eps = 0.1 : 15 groupe(s), 46 points de bruit
eps = 0.15 : 2 groupe(s), 16 points de bruit
eps = 0.3 : 1 groupe(s), 7 points de bruit
eps = 0.5 : 1 groupe(s), 6 points de bruit
DBSCAN (lignes : vraie lune, colonnes : groupe trouvé, 0 = bruit) :
        groupe
vrai       0   1   2
  lune 1   2 148   0
  lune 2   3   0 147
Parasites classés en bruit : 11 sur 15
K-means :
        groupe
vrai       1   2
  lune 1 115  35
  lune 2  41 109
OUTPUT,
                    'figure' => 'dbscan-r.png',
                    'figure_alt' => 'Trois panneaux : à gauche, la distance de chaque point à son 4e voisin, triée, plate puis en forte hausse au-delà de 0,15 (ligne pointillée) ; au centre, K-means coupe chacune des deux demi-lunes en deux ; à droite, DBSCAN donne une couleur par demi-lune et laisse en gris les points isolés.',
                    'code' => <<<'R'
suppressPackageStartupMessages(library(dbscan))
set.seed(42)
n <- 150  # Points par demi-lune.
angle <- seq(0, pi, length.out = n)  # Angles régulièrement espacés, comme make_moons.
lunes <- cbind(x = c(cos(angle), 1 - cos(angle)), y = c(sin(angle), 0.5 - sin(angle)))
lunes <- lunes + matrix(rnorm(2 * n * 2, sd = 0.08), ncol = 2)  # Un peu de bruit gaussien.
parasites <- cbind(x = runif(15, -1.5, 2.5), y = runif(15, -1, 1.5))
X <- rbind(lunes, parasites)  # 300 points en demi-lunes + 15 points isolés.
vrai <- rep(c("lune 1", "lune 2"), each = n)

k_dist <- sort(kNNdist(X, k = 4))  # Distance de chaque point à son 4e voisin.
cat("Distance au 4e voisin (quantiles 50, 90, 95 %) :",
    round(quantile(k_dist, c(0.5, 0.9, 0.95)), 3), "\n")
for (eps in c(0.05, 0.1, 0.15, 0.3, 0.5)) {
  g <- dbscan(X, eps = eps, minPts = 5)$cluster
  cat("eps =", eps, ":", length(setdiff(unique(g), 0)), "groupe(s),", sum(g == 0), "points de bruit\n")
}

groupes <- dbscan(X, eps = 0.15, minPts = 5)$cluster  # 0 = bruit.
km <- kmeans(X, centers = 2, nstart = 10)$cluster
cat("DBSCAN (lignes : vraie lune, colonnes : groupe trouvé, 0 = bruit) :\n")
print(table(vrai, groupe = groupes[1:300]))
cat("Parasites classés en bruit :", sum(groupes[301:315] == 0), "sur 15\n")
cat("K-means :\n")
print(table(vrai, groupe = km[1:300]))

png("dbscan-r.png", width = 1320, height = 420, res = 110)
par(mfrow = c(1, 3))
plot(k_dist, type = "l", col = "#0891b2", lwd = 2, main = "Distance au 4e voisin (triée)",
     xlab = "Points triés", ylab = "Distance")
abline(h = 0.15, col = "#c2410c", lty = 2, lwd = 2)
couleurs <- c("#64748b", "#0891b2", "#047857", "#6366f1", "#be123c")
plot(X, col = couleurs[km + 1], pch = 19, cex = 0.9, main = "K-means : coupe les lunes en deux")
plot(X, col = couleurs[groupes + 1], pch = 19, cex = 0.9, main = "DBSCAN : suit les lunes, isole le bruit")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Fabriquer des demi-lunes', 'explanation' => 'R n’a pas de make_moons : on recopie sa formule. La première lune suit un demi-cercle (cos, sin), la seconde le même demi-cercle retourné et décalé (1 - cos, 0,5 - sin). rnorm ajoute un bruit gaussien d’écart-type 0,08, puis on ajoute 15 parasites tirés uniformément.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Graphique des k plus proches distances', 'explanation' => 'kNNdist donne, pour chaque point, la distance à son 4e voisin (le point lui-même n’est pas compté). Avec minPts = 5, c’est le critère de densité utilisé par dbscan. Les quantiles résument la courbe triée.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Essayer plusieurs eps', 'explanation' => 'dbscan renvoie dans $cluster le numéro de groupe de chaque point, 0 pour le bruit. On compte les groupes non nuls et les points de bruit.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Comparer DBSCAN et K-means', 'explanation' => 'On retient eps = 0,15. table croise la vraie lune et le groupe trouvé pour les 300 premiers points ; les lignes 301 à 315 sont les parasites. kmeans reçoit 2 centres et 10 départs différents (nstart).', 'line_start' => 19, 'line_end' => 25],
                        ['title' => 'Dessiner les trois panneaux', 'explanation' => 'par(mfrow) place trois graphiques côte à côte. Dans couleurs, la première teinte (gris) sert au groupe 0 de DBSCAN, c’est-à-dire au bruit ; d’où le + 1 dans les indices.', 'line_start' => 27, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'eps', 'role' => 'Rayon du voisinage.', 'effect_if_increased' => 'Moins de bruit, des groupes plus gros, puis fusion des deux lunes (dès 0,3 ici).', 'starting_value' => 'Le coude de kNNdist (0,15 ici)'],
                        ['name' => 'minPts', 'role' => 'Nombre minimal de points, le point compris, dans le voisinage d’un point cœur.', 'effect_if_increased' => 'Densité exigée plus forte : davantage de bruit.', 'starting_value' => '5'],
                        ['name' => 'k (kNNdist)', 'role' => 'Rang du voisin dont on mesure la distance.', 'effect_if_increased' => 'Doit valoir minPts - 1 pour correspondre au critère de dbscan.', 'starting_value' => '4'],
                        ['name' => 'nstart', 'role' => 'Nombre de départs aléatoires de kmeans ; le meilleur est gardé.', 'effect_if_increased' => 'Résultat plus stable, sans changer le défaut de K-means sur des formes non rondes.', 'starting_value' => '10'],
                        ['name' => 'sd (rnorm)', 'role' => 'Épaisseur du bruit autour des lunes.', 'effect_if_increased' => 'Les lunes se rapprochent et DBSCAN finit par les réunir.', 'starting_value' => '0.08'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'evaluer-clustering',
            'title' => 'Évaluer un clustering : silhouette, Davies-Bouldin, Calinski-Harabasz',
            'level' => 'intermediaire',
            'summary' => 'Comparer plusieurs nombres de groupes avec trois indices internes qui mesurent la compacité et la séparation des groupes, sans connaître la vraie réponse.',
            'principle' => 'En apprentissage non supervisé, il n’y a pas de bonne réponse pour calculer une précision. On juge donc la partition avec des indices internes, calculés à partir des seules données. La silhouette d’un point compare sa distance moyenne aux points de son groupe (a) à sa distance moyenne aux points du groupe voisin le plus proche (b) : s = (b - a) / max(a, b), entre -1 et 1 ; proche de 1, le point est bien placé, négatif, il serait mieux dans le groupe voisin. L’indice de Davies-Bouldin compare, pour chaque groupe, sa dispersion à la distance qui le sépare du groupe le plus « gênant » : plus il est bas, mieux c’est. L’indice de Calinski-Harabasz est le rapport entre la variance entre groupes et la variance dans les groupes, corrigé par le nombre de groupes : plus il est haut, mieux c’est. On calcule ces indices pour plusieurs valeurs de k et on cherche celle qui les optimise, sans oublier que le meilleur k statistique n’est pas forcément le plus utile.',
            'when_to_use' => [
                'Vous hésitez entre plusieurs nombres de groupes pour K-means ou une classification hiérarchique.',
                'Vous voulez comparer deux méthodes de clustering sur les mêmes données.',
                'Vous devez justifier dans un rapport le nombre de groupes retenu.',
            ],
            'when_to_avoid' => [
                'Les groupes ont des formes non convexes (lunes, anneaux) : ces indices favorisent les groupes ronds et pénalisent à tort DBSCAN.',
                'Vous connaissez les vraies classes : comparez-les directement au clustering (tableau croisé, indice de Rand ajusté).',
                'Les variables n’ont pas été standardisées : les indices, fondés sur des distances, seraient dominés par une seule variable.',
            ],
            'result_reading' => 'Sur les quatre mesures standardisées des 150 iris, les trois indices désignent k = 2. La silhouette moyenne vaut 0,582 pour k = 2 puis baisse régulièrement (0,460 pour k = 3, 0,317 pour k = 6 en Python). L’indice de Davies-Bouldin est le plus bas pour k = 2 (0,593 contre 0,834 pour k = 3) et celui de Calinski-Harabasz le plus haut (251,349 contre 241,904). Pourtant, il y a trois espèces. Le tableau croisé pour k = 3 explique ce paradoxe : setosa forme un groupe à elle seule (50 fleurs), alors que versicolor et virginica se chevauchent (11 versicolor et 14 virginica sont mal rangées). Géométriquement, il y a donc surtout deux nuages : setosa et le reste. En R, les silhouettes par groupe pour k = 3 le confirment : 0,64 pour le groupe de setosa, seulement 0,39 et 0,35 pour les deux autres. Les valeurs R et Python sont identiques jusqu’à k = 4 ; pour k = 5 et 6, K-means tombe sur des partitions un peu différentes (Calinski-Harabasz 203,267 contre 202,952 pour k = 5), car l’algorithme dépend de ses points de départ.',
            'report_sentence' => 'Les partitions K-means de k = 2 à 6 groupes ont été comparées sur les quatre mesures standardisées. Les trois indices internes désignent k = 2 (silhouette moyenne = 0,58 ; Davies-Bouldin = 0,59 ; Calinski-Harabasz = 251,3), qui sépare setosa des deux autres espèces ; la solution à 3 groupes (silhouette = 0,46) reste interprétable mais ses deux derniers groupes se chevauchent (silhouettes moyennes de 0,39 et 0,35).',
            'common_errors' => [
                'Choisir k uniquement sur un indice, sans regarder si les groupes ont un sens métier.',
                'Comparer des silhouettes calculées sur des données de mise à l’échelle différente.',
                'Croire qu’une silhouette moyenne de 0,5 est « bonne » dans tous les contextes : regardez aussi les silhouettes de chaque groupe et les points négatifs.',
                'Utiliser ces indices pour départager DBSCAN et K-means sur des groupes non convexes : ils favoriseront K-means à tort.',
                'Oublier la graine aléatoire : K-means peut donner des partitions différentes et donc des indices différents.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => null,
            'taxonomies' => ['objectif-segmentation', 'domaine-machine-learning', 'domaine-evaluation', 'etape-evaluer', 'outil-scikit-learn', 'outil-cluster', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['matplotlib', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
   silhouette  davies_bouldin  calinski_harabasz
k
2       0.582           0.593            251.349
3       0.460           0.834            241.904
4       0.387           0.870            207.266
5       0.346           0.948            202.952
6       0.317           1.054            183.109
Meilleur k selon chaque indice :
silhouette : 2 | Davies-Bouldin : 2 | Calinski-Harabasz : 2
groupe (k = 3)   0   1   2
espece
setosa           0  50   0
versicolor      39   0  11
virginica       14   0  36
OUTPUT,
                    'figure' => 'evaluer-clustering-py.png',
                    'figure_alt' => 'Courbe de la silhouette moyenne en fonction du nombre de groupes : 0,58 pour k = 2, puis une baisse régulière jusqu’à 0,32 pour k = 6.',
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.metrics import calinski_harabasz_score, davies_bouldin_score, silhouette_score
from sklearn.preprocessing import StandardScaler

iris = pd.read_csv("iris.csv")
X = StandardScaler().fit_transform(iris.drop(columns="espece"))  # Mesures centrées-réduites.

lignes = []
for k in range(2, 7):
    groupes = KMeans(n_clusters=k, n_init=10, random_state=42).fit_predict(X)
    lignes.append({"k": k,
                   "silhouette": silhouette_score(X, groupes),  # Plus haut = mieux.
                   "davies_bouldin": davies_bouldin_score(X, groupes),  # Plus bas = mieux.
                   "calinski_harabasz": calinski_harabasz_score(X, groupes)})  # Plus haut = mieux.
scores = pd.DataFrame(lignes).set_index("k")
print(scores.round(3))
print("Meilleur k selon chaque indice :")
print("silhouette :", scores["silhouette"].idxmax(), "| Davies-Bouldin :", scores["davies_bouldin"].idxmin(),
      "| Calinski-Harabasz :", scores["calinski_harabasz"].idxmax())
groupes3 = KMeans(n_clusters=3, n_init=10, random_state=42).fit_predict(X)
print(pd.crosstab(iris["espece"], groupes3, colnames=["groupe (k = 3)"]))

fig, ax = plt.subplots(figsize=(7, 4.5))
ax.plot(scores.index, scores["silhouette"], marker="o", color="#0891b2")
ax.set(title="La silhouette moyenne est la plus haute pour k = 2",
       xlabel="Nombre de groupes k", ylabel="Silhouette moyenne")
ax.set_xticks(scores.index)
ax.grid(alpha=0.3)
plt.savefig("evaluer-clustering-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'Les trois indices sont dans sklearn.metrics ; KMeans produit les partitions ; StandardScaler met les quatre mesures à la même échelle.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Charger et standardiser', 'explanation' => 'On retire la colonne espece : le clustering ne doit pas la voir. Elle servira seulement à vérifier le résultat à la fin.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Calculer les indices pour k = 2 à 6', 'explanation' => 'Pour chaque k, K-means range les fleurs en k groupes, puis chaque indice note la partition. Les commentaires rappellent le sens de lecture : silhouette et Calinski-Harabasz à maximiser, Davies-Bouldin à minimiser.', 'line_start' => 12, 'line_end' => 20],
                        ['title' => 'Repérer le meilleur k', 'explanation' => 'idxmax et idxmin renvoient la valeur de k (l’index du tableau) qui optimise chaque indice.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Confronter aux espèces', 'explanation' => 'Comme les espèces sont connues ici, on regarde comment la partition en 3 groupes les retrouve. Dans un vrai projet non supervisé, cette étape n’existe pas : c’est pourquoi on a besoin des indices.', 'line_start' => 24, 'line_end' => 25],
                        ['title' => 'Tracer la silhouette selon k', 'explanation' => 'Une courbe de la silhouette moyenne en fonction de k ; set_xticks n’affiche que des valeurs entières de k.', 'line_start' => 27, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'range(2, 7)', 'role' => 'Valeurs de k comparées (de 2 à 6).', 'effect_if_increased' => 'Tester des k plus grands allonge le calcul ; la silhouette ne se calcule pas pour k = 1.', 'starting_value' => '2 à 6'],
                        ['name' => 'n_init', 'role' => 'Nombre de départs de K-means ; le meilleur est gardé.', 'effect_if_increased' => 'Partitions plus stables, donc indices plus fiables.', 'starting_value' => '10'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard de K-means.', 'effect_if_increased' => 'Une autre valeur peut changer les partitions pour les grands k.', 'starting_value' => '42'],
                        ['name' => 'StandardScaler', 'role' => 'Centre et réduit chaque mesure.', 'effect_if_increased' => 'Sans lui, les longueurs de pétale, plus dispersées, pèseraient davantage dans les distances.', 'starting_value' => 'Toujours avant un clustering sur des distances'],
                    ],
                ],
                [
                    'slug' => 'r-cluster',
                    'language' => 'r',
                    'libraries' => ['cluster'],
                    'target_versions' => ['R 4.5.2', 'cluster 2.1.8.1'],
                    'tested_versions' => ['R 4.5.2', 'cluster 2.1.8.1'],
                    'sample_output' => <<<'OUTPUT'
     k silhouette davies_bouldin calinski_harabasz
[1,] 2      0.582          0.593           251.349
[2,] 3      0.460          0.834           241.904
[3,] 4      0.387          0.870           207.266
[4,] 5      0.346          0.945           203.267
[5,] 6      0.327          1.051           187.203
Meilleur k : silhouette 2 | Davies-Bouldin 2 | Calinski-Harabasz 2
Silhouette moyenne par groupe (k = 3) : 0.64 0.39 0.35
            groupe
espece        1  2  3
  setosa     50  0  0
  versicolor  0 39 11
  virginica   0 14 36
OUTPUT,
                    'figure' => 'evaluer-clustering-r.png',
                    'figure_alt' => 'Graphique des silhouettes pour k = 3 : une barre horizontale par fleur, groupées par cluster ; le premier groupe (50 fleurs) a des silhouettes élevées, autour de 0,64 en moyenne, les deux autres des silhouettes plus courtes (0,39 et 0,35).',
                    'code' => <<<'R'
suppressPackageStartupMessages(library(cluster))
iris_csv <- read.csv("iris.csv")
X <- scale(iris_csv[, 1:4])  # Mesures centrées-réduites.
distances <- dist(X)

davies_bouldin <- function(X, g) {  # Calcul à la main, cluster par cluster.
  centres <- apply(X, 2, function(v) tapply(v, g, mean))
  dispersion <- sapply(seq_len(nrow(centres)), function(i)
    mean(sqrt(rowSums(sweep(X[g == i, , drop = FALSE], 2, centres[i, ])^2))))
  ecarts <- as.matrix(dist(centres))
  ratios <- outer(dispersion, dispersion, "+") / ecarts
  diag(ratios) <- NA
  mean(apply(ratios, 1, max, na.rm = TRUE))
}

set.seed(42)
scores <- t(sapply(2:6, function(k) {
  km <- kmeans(X, centers = k, nstart = 10)
  n <- nrow(X)
  c(k = k,
    silhouette = mean(silhouette(km$cluster, distances)[, "sil_width"]),
    davies_bouldin = davies_bouldin(X, km$cluster),
    calinski_harabasz = (km$betweenss / (k - 1)) / (km$tot.withinss / (n - k)))
}))
print(round(scores, 3))
cat("Meilleur k : silhouette", scores[which.max(scores[, 2]), "k"],
    "| Davies-Bouldin", scores[which.min(scores[, 3]), "k"],
    "| Calinski-Harabasz", scores[which.max(scores[, 4]), "k"], "\n")
km3 <- kmeans(X, centers = 3, nstart = 10)
sil3 <- silhouette(km3$cluster, distances)
cat("Silhouette moyenne par groupe (k = 3) :", round(summary(sil3)$clus.avg.widths, 2), "\n")
print(table(espece = iris_csv$espece, groupe = km3$cluster))

png("evaluer-clustering-r.png", width = 770, height = 495, res = 110)
plot(sil3, col = c("#0891b2", "#047857", "#c2410c"), border = NA,
     main = "Silhouettes pour k = 3 : un groupe net, deux qui se chevauchent",
     xlab = "Largeur de silhouette", sub = "Silhouette moyenne : 0,46")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Charger et standardiser', 'explanation' => 'scale centre et réduit les quatre mesures ; dist calcule une fois pour toutes les distances euclidiennes entre les 150 fleurs, dont la silhouette a besoin.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Davies-Bouldin à la main', 'explanation' => 'Aucun package installé ne fournit cet indice : on le programme. Pour chaque groupe, dispersion est la distance moyenne de ses points à son centre. Pour chaque paire de groupes, on divise la somme des deux dispersions par la distance entre les centres ; on garde, pour chaque groupe, le pire rapport (le max), puis on fait la moyenne.', 'line_start' => 6, 'line_end' => 14],
                        ['title' => 'Calculer les trois indices pour k = 2 à 6', 'explanation' => 'silhouette (package cluster) renvoie une silhouette par fleur, dont on prend la moyenne. Calinski-Harabasz se lit directement dans kmeans : betweenss est la variance entre groupes et tot.withinss la variance dans les groupes, chacune divisée par ses degrés de liberté.', 'line_start' => 16, 'line_end' => 25],
                        ['title' => 'Repérer le meilleur k', 'explanation' => 'which.max et which.min donnent la ligne de l’optimum, dont on affiche la valeur de k.', 'line_start' => 26, 'line_end' => 28],
                        ['title' => 'Examiner la solution à 3 groupes', 'explanation' => 'summary(sil3)$clus.avg.widths donne la silhouette moyenne de chaque groupe : un groupe faible signale un groupe mal séparé. Le tableau croisé avec les espèces sert de contrôle.', 'line_start' => 29, 'line_end' => 32],
                        ['title' => 'Tracer les silhouettes', 'explanation' => 'plot sur un objet silhouette dessine une barre par fleur, rangées par groupe et par valeur décroissante. Une barre vers la gauche (négative) signale une fleur mal classée.', 'line_start' => 34, 'line_end' => 38],
                    ],
                    'parameters' => [
                        ['name' => 'centers', 'role' => 'Nombre de groupes demandés à kmeans.', 'effect_if_increased' => 'Des groupes plus petits et plus compacts, mais moins séparés : la silhouette baisse ici.', 'starting_value' => '2 à 6'],
                        ['name' => 'nstart', 'role' => 'Nombre de départs aléatoires de kmeans.', 'effect_if_increased' => 'Moins de risque de tomber sur une mauvaise partition, donc des indices plus stables.', 'starting_value' => '10'],
                        ['name' => 'distances (dist)', 'role' => 'Matrice des distances utilisée par silhouette.', 'effect_if_increased' => 'Une autre distance (Manhattan) donnerait d’autres silhouettes ; gardez la même que celle du clustering.', 'starting_value' => 'Euclidienne'],
                        ['name' => 'set.seed', 'role' => 'Fixe le hasard des départs de kmeans.', 'effect_if_increased' => 'Une autre graine peut changer les partitions pour k = 5 ou 6.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'detection-anomalies',
            'title' => 'Détection d’anomalies : Isolation Forest et LOF',
            'level' => 'intermediaire',
            'summary' => 'Repérer automatiquement les observations atypiques sans étiquettes, avec une forêt d’isolement et le facteur local d’anomalie (LOF).',
            'principle' => 'Une anomalie (outlier) est une observation qui ne ressemble pas aux autres. Quand il y a plusieurs variables, une règle simple sur chaque variable (boîte à moustaches) ne suffit plus : il faut un score qui tienne compte de toutes à la fois. L’Isolation Forest (forêt d’isolement) construit des arbres qui coupent les données au hasard ; un point isolé est séparé des autres en très peu de coupes, il obtient donc un score d’anomalie élevé. Le LOF (Local Outlier Factor, facteur local d’anomalie) compare la densité autour d’un point à celle autour de ses voisins : un score proche de 1 signifie une densité normale, un score nettement supérieur à 1 un point situé dans une zone plus vide que son entourage. Une méthode encore plus simple consiste à prendre la distance au k-ième voisin : plus elle est grande, plus le point est isolé. Dans tous les cas, on choisit ensuite une proportion de points à signaler (la contamination), puis un expert examine les alertes.',
            'when_to_use' => [
                'Vous cherchez des fraudes, des pannes ou des erreurs de saisie dans des données sans étiquette.',
                'Les anomalies concernent une combinaison de variables, pas une seule variable extrême.',
                'Vous voulez une liste courte de cas suspects à faire vérifier par un expert.',
            ],
            'when_to_avoid' => [
                'Vous disposez d’exemples étiquetés d’anomalies en nombre suffisant : un modèle supervisé sera plus précis.',
                'Les anomalies sont nombreuses (plus de 10 à 20 % des données) : elles forment alors un groupe, pas des exceptions.',
                'Les variables ont des échelles très différentes et n’ont pas été standardisées (pour LOF et les distances).',
            ],
            'result_reading' => 'Les données contiennent 300 points normaux et 15 anomalies injectées à une distance de 2,5 à 4,5 du centre. Avec une contamination de 5 %, chaque méthode signale 16 points. En Python, l’Isolation Forest retrouve 11 anomalies sur 15 et produit 5 fausses alertes ; le LOF fait exactement le même score (11 sur 15, 5 fausses alertes) et les deux méthodes ont 13 alertes en commun. Les scores séparent bien les deux populations en moyenne : 0,439 contre 0,646 pour l’Isolation Forest, 1,104 contre 2,282 pour le LOF (proche de 1 pour les points normaux, comme attendu). Les 4 anomalies manquées sont celles tirées près de 2,5 : à cette distance, certains points normaux d’une loi normale se trouvent aussi, et rien ne les distingue. En R, avec d’autres tirages, le LOF et la distance au 20e voisin retrouvent chacun 12 anomalies sur 15 avec 4 fausses alertes, et s’accordent sur 15 des 16 alertes ; le LOF moyen passe de 1,085 (normaux) à 2,335 (anomalies) et la distance au 20e voisin de 0,615 à 2,16.',
            'report_sentence' => 'Sur 315 observations dont 15 anomalies simulées, l’Isolation Forest (200 arbres, contamination de 5 %) a retrouvé 11 anomalies sur 15 (rappel de 73 %) pour 5 fausses alertes sur 16 signalements ; le LOF (20 voisins) a obtenu le même résultat, et les deux méthodes partagent 13 des 16 alertes.',
            'common_errors' => [
                'Supprimer automatiquement tous les points signalés sans examen : une anomalie peut être l’information la plus précieuse (une fraude, une panne).',
                'Fixer la contamination sans lien avec la réalité : elle détermine directement le nombre d’alertes.',
                'Oublier de standardiser avant LOF ou une distance aux voisins.',
                'Évaluer la méthode sur les seules anomalies retrouvées en oubliant les fausses alertes, qui coûtent du temps aux experts.',
                'Choisir un nombre de voisins trop petit pour LOF : quelques anomalies proches les unes des autres se « protègent » alors mutuellement.',
            ],
            'program_part' => $partieNonSupervise,
            'visualization' => 'neighbors',
            'taxonomies' => ['objectif-detecter-anomalies', 'domaine-machine-learning', 'etape-explorer', 'etape-evaluer', 'outil-scikit-learn', 'outil-dbscan'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Isolation Forest : 16 alertes, 11/15 anomalies retrouvées, 5 fausse(s) alerte(s)
LOF : 16 alertes, 11/15 anomalies retrouvées, 5 fausse(s) alerte(s)
Score moyen Isolation Forest : normaux 0.439 | anomalies 0.646
Score LOF moyen : normaux 1.104 | anomalies 2.282
Accord entre les deux méthodes : 13 alertes communes
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from sklearn.ensemble import IsolationForest
from sklearn.neighbors import LocalOutlierFactor

rng = np.random.default_rng(42)
normaux = rng.normal(0, 1, size=(300, 2))  # 300 observations ordinaires.
angle = rng.uniform(0, 2 * np.pi, 15)
rayon = rng.uniform(2.5, 4.5, 15)  # 15 anomalies injectées, loin du nuage.
anomalies = np.column_stack([rayon * np.cos(angle), rayon * np.sin(angle)])
X = np.vstack([normaux, anomalies])
vraie = np.r_[np.zeros(300, dtype=bool), np.ones(15, dtype=bool)]  # True = anomalie injectée.

iso = IsolationForest(n_estimators=200, contamination=0.05, random_state=42)
alerte_iso = iso.fit_predict(X) == -1  # -1 = anomalie.
lof = LocalOutlierFactor(n_neighbors=20, contamination=0.05)
alerte_lof = lof.fit_predict(X) == -1

for nom, alerte in [("Isolation Forest", alerte_iso), ("LOF", alerte_lof)]:
    trouvees = np.sum(alerte & vraie)
    fausses = np.sum(alerte & ~vraie)
    print(f"{nom} : {alerte.sum()} alertes, {trouvees}/15 anomalies retrouvées, {fausses} fausse(s) alerte(s)")

score_iso = -iso.score_samples(X)  # Plus grand = plus isolé.
score_lof = -lof.negative_outlier_factor_  # Proche de 1 = densité normale.
print("Score moyen Isolation Forest : normaux", score_iso[~vraie].mean().round(3),
      "| anomalies", score_iso[vraie].mean().round(3))
print("Score LOF moyen : normaux", score_lof[~vraie].mean().round(3), "| anomalies", score_lof[vraie].mean().round(3))
print("Accord entre les deux méthodes :", np.sum(alerte_iso & alerte_lof), "alertes communes")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'IsolationForest est dans sklearn.ensemble (c’est une forêt d’arbres) ; LocalOutlierFactor est dans sklearn.neighbors (il repose sur les plus proches voisins).', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Simuler des données avec des anomalies connues', 'explanation' => 'On tire 300 points d’une loi normale centrée, puis 15 points placés sur un anneau de rayon 2,5 à 4,5. Comme on sait lesquels sont des anomalies (vecteur vraie), on peut mesurer la qualité de la détection, ce qui est impossible sur des données réelles sans étiquettes.', 'line_start' => 5, 'line_end' => 11],
                        ['title' => 'Ajuster les deux détecteurs', 'explanation' => 'fit_predict renvoie 1 pour un point normal et -1 pour une anomalie. contamination=0.05 demande de signaler les 5 % de points les plus suspects, soit 16 points sur 315.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Compter les anomalies retrouvées', 'explanation' => 'alerte & vraie compte les anomalies signalées (vrais positifs) ; alerte & ~vraie compte les points normaux signalés à tort.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Comparer les scores', 'explanation' => 'score_samples et negative_outlier_factor_ sont négatifs par convention (plus bas = plus anormal) : on change leur signe pour que plus grand signifie plus suspect. On compare la moyenne des scores des deux populations et le nombre d’alertes communes.', 'line_start' => 23, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'contamination', 'role' => 'Proportion de points à signaler comme anomalies.', 'effect_if_increased' => 'Plus d’alertes : on retrouve plus d’anomalies mais avec davantage de fausses alertes.', 'starting_value' => '0.05, ou la proportion attendue dans votre domaine'],
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres de la forêt d’isolement.', 'effect_if_increased' => 'Scores plus stables, calcul plus long.', 'starting_value' => '100 à 200'],
                        ['name' => 'n_neighbors', 'role' => 'Nombre de voisins utilisés par LOF pour estimer la densité locale.', 'effect_if_increased' => 'Vision plus globale de la densité ; trop petit, des anomalies groupées passent inaperçues.', 'starting_value' => '20'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard des coupes de l’Isolation Forest.', 'effect_if_increased' => 'Une autre graine change un peu les scores des points limites.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-dbscan',
                    'language' => 'r',
                    'libraries' => ['dbscan'],
                    'target_versions' => ['R 4.5.2', 'dbscan 1.2.4'],
                    'tested_versions' => ['R 4.5.2', 'dbscan 1.2.4'],
                    'sample_output' => <<<'OUTPUT'
LOF : 16 alertes, 12 / 15 anomalies retrouvées, 4 fausse(s) alerte(s)
Distance au 20e voisin : 16 alertes, 12 / 15 anomalies retrouvées, 4 fausse(s) alerte(s)
Score LOF moyen : normaux 1.085 | anomalies 2.335
Distance moyenne au 20e voisin : normaux 0.615 | anomalies 2.16
Accord entre les deux méthodes : 15 alertes communes
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(dbscan))
set.seed(42)
normaux <- matrix(rnorm(300 * 2), ncol = 2)  # 300 observations ordinaires.
angle <- runif(15, 0, 2 * pi)
rayon <- runif(15, 2.5, 4.5)  # 15 anomalies injectées, loin du nuage.
anomalies <- cbind(rayon * cos(angle), rayon * sin(angle))
X <- rbind(normaux, anomalies)
vraie <- rep(c(FALSE, TRUE), c(300, 15))  # TRUE = anomalie injectée.
n_alertes <- round(0.05 * nrow(X))  # On signale les 5 % les plus suspects (16 points).

score_lof <- lof(X, minPts = 21)  # Le point lui-même + 20 voisins.
score_knn <- kNNdist(X, k = 20)  # Score d'isolement simple : distance au 20e voisin.
alerte_lof <- rank(-score_lof) <= n_alertes
alerte_knn <- rank(-score_knn) <= n_alertes

for (methode in c("LOF", "Distance au 20e voisin")) {
  alerte <- if (methode == "LOF") alerte_lof else alerte_knn
  cat(methode, ":", sum(alerte), "alertes,", sum(alerte & vraie), "/ 15 anomalies retrouvées,",
      sum(alerte & !vraie), "fausse(s) alerte(s)\n")
}
cat("Score LOF moyen : normaux", round(mean(score_lof[!vraie]), 3),
    "| anomalies", round(mean(score_lof[vraie]), 3), "\n")
cat("Distance moyenne au 20e voisin : normaux", round(mean(score_knn[!vraie]), 3),
    "| anomalies", round(mean(score_knn[vraie]), 3), "\n")
cat("Accord entre les deux méthodes :", sum(alerte_lof & alerte_knn), "alertes communes\n")
R,
                    'explanations' => [
                        ['title' => 'Simuler des données avec des anomalies connues', 'explanation' => 'Même principe qu’en Python : 300 points d’une loi normale et 15 points sur un anneau de rayon 2,5 à 4,5. Le package isotree, qui fournit l’Isolation Forest en R, n’est pas installé ici : on utilise le LOF du package dbscan et un score d’isolement plus simple.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Fixer le nombre d’alertes', 'explanation' => 'Les fonctions R renvoient des scores, pas une décision : on choisit nous-mêmes de signaler les 5 % de points aux scores les plus élevés, comme contamination = 0,05 en Python.', 'line_start' => 9, 'line_end' => 9],
                        ['title' => 'Calculer les deux scores', 'explanation' => 'lof renvoie le facteur local d’anomalie de chaque point ; dans dbscan, minPts compte le point lui-même, d’où 21 pour 20 voisins. kNNdist donne la distance au 20e voisin : un point isolé a ses voisins loin de lui. rank(-score) classe les points du plus suspect au moins suspect.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Compter les anomalies retrouvées', 'explanation' => 'Pour chaque méthode, on compte les vraies anomalies signalées et les points normaux signalés à tort.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Comparer les scores et les alertes', 'explanation' => 'Les moyennes par population montrent l’écart entre normaux et anomalies ; le nombre d’alertes communes mesure l’accord entre les deux méthodes.', 'line_start' => 21, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'minPts (lof)', 'role' => 'Taille du voisinage, le point compris, pour estimer la densité locale.', 'effect_if_increased' => 'Densité estimée sur une zone plus large ; trop petit, des anomalies proches se protègent entre elles.', 'starting_value' => '21 (20 voisins)'],
                        ['name' => 'k (kNNdist)', 'role' => 'Rang du voisin dont on mesure la distance.', 'effect_if_increased' => 'Score plus lisse, moins sensible au hasard local.', 'starting_value' => '20'],
                        ['name' => 'n_alertes', 'role' => 'Nombre de points signalés (5 % de 315).', 'effect_if_increased' => 'Plus d’anomalies retrouvées, mais plus de fausses alertes.', 'starting_value' => '5 % des observations'],
                        ['name' => 'set.seed', 'role' => 'Fixe le tirage des données simulées.', 'effect_if_increased' => 'Une autre graine donne d’autres points, donc des comptes un peu différents.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'analyse-factorielle-exploratoire',
            'title' => 'Analyse factorielle exploratoire et rotation varimax',
            'level' => 'avance',
            'summary' => 'Expliquer les corrélations entre variables par un petit nombre de facteurs latents, puis faire tourner ces facteurs pour les rendre lisibles.',
            'principle' => 'L’analyse factorielle exploratoire (AFE) suppose que chaque variable observée est la somme d’une part commune, due à quelques facteurs cachés (latents), et d’une part spécifique, propre à la variable (erreur de mesure, aptitude particulière). Par exemple, les résultats d’un décathlonien en sprint et en saut en longueur dépendraient d’un même facteur « vitesse ». La saturation (loading) d’une variable sur un facteur est sa corrélation avec ce facteur ; la communauté est la part de sa variance expliquée par les facteurs, la spécificité ce qui reste. Différence essentielle avec l’ACP : l’ACP résume toute la variance, spécificités comprises, alors que l’AFE ne modélise que la variance commune. Les facteurs obtenus ne sont définis qu’à une rotation près : la rotation varimax les fait tourner pour que chaque variable sature fortement un seul facteur, ce qui facilite leur interprétation.',
            'when_to_use' => [
                'Vous pensez que vos variables mesurent quelques dimensions cachées (aptitudes, attitudes, traits) et vous voulez les identifier.',
                'Vous construisez ou validez un questionnaire et voulez savoir quels items vont ensemble.',
                'Vous voulez séparer, pour chaque variable, ce qu’elle partage avec les autres de ce qui lui est propre.',
            ],
            'when_to_avoid' => [
                'L’échantillon est petit (moins de 5 à 10 individus par variable) : les saturations sont instables ; ici 41 athlètes pour 10 épreuves, c’est la limite basse.',
                'Les corrélations entre variables sont faibles (indice KMO inférieur à 0,5) : il n’y a pas de facteur commun à extraire.',
                'Vous voulez seulement résumer les données en quelques axes, sans hypothèse de facteurs latents : l’ACP suffit.',
            ],
            'result_reading' => 'L’indice KMO vaut 0,6 : l’adéquation est médiocre mais acceptable. Les valeurs propres des corrélations (3,27, 1,74, 1,40, 1,06) suggéreraient 4 facteurs selon la règle de Kaiser, mais avec 41 athlètes une solution à 3 facteurs isole le 1500 m seul, avec une spécificité nulle (cas de Heywood, signe d’un modèle trop riche) : on retient 2 facteurs. En R, le facteur 1 est saturé par le 400 m (0,79), le saut en longueur (-0,76), le 100 m (0,69) et le 110 m haies (0,68) : c’est un facteur « vitesse », où une valeur élevée correspond à des temps longs, donc à un athlète lent (d’où le signe négatif de la longueur). Le facteur 2 est saturé par le poids (0,94), le disque (0,64), la hauteur (0,49) et le javelot (0,38) : c’est un facteur « puissance ». La perche (communauté 0,01, spécificité 0,99) et le 1500 m (0,07) ne partagent presque rien avec les autres épreuves : elles dépendent d’aptitudes propres. Les deux facteurs expliquent 22,9 % et 18,4 % de la variance, soit 41,3 %, contre 50,1 % pour les deux premières composantes de l’ACP : l’ACP compte aussi la variance spécifique. En Python, les signes du facteur 1 sont inversés (le signe d’un facteur est arbitraire) et certaines communautés diffèrent un peu (poids 0,75 au lieu de 0,90), car scikit-learn utilise un autre algorithme d’estimation ; l’interprétation est la même.',
            'report_sentence' => 'Une analyse factorielle exploratoire par maximum de vraisemblance (rotation varimax, KMO = 0,60) a été menée sur les dix épreuves des 41 décathloniens. Deux facteurs ont été retenus (41,3 % de la variance) : un facteur « vitesse » saturé par le 400 m (0,79), le saut en longueur (-0,76), le 100 m (0,69) et le 110 m haies (0,68), et un facteur « puissance » saturé par le lancer du poids (0,94) et du disque (0,64). La perche et le 1500 m ont des communautés très faibles (0,01 et 0,07) et relèvent d’aptitudes spécifiques.',
            'common_errors' => [
                'Confondre AFE et ACP : l’ACP décrit toute la variance, l’AFE seulement la variance commune expliquée par des facteurs latents.',
                'Garder trop de facteurs : une spécificité nulle ou une communauté égale à 1 (cas de Heywood) signale un modèle trop riche.',
                'Nommer un facteur sans tenir compte du sens des variables (un temps élevé est une mauvaise performance).',
                'Interpréter une saturation faible (moins de 0,3 à 0,4) comme un lien réel.',
                'Comparer les signes des saturations entre deux logiciels : le signe d’un facteur est arbitraire.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'pca',
            'taxonomies' => ['objectif-reduction-dimension', 'domaine-analyse-multivariee', 'etape-interpreter', 'outil-scikit-learn', 'outil-psych'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Valeurs propres des corrélations : [3.27 1.74 1.4  1.06]
                   facteur1  facteur2  communaute  specificite
course_100m           -0.68     -0.29        0.55         0.45
saut_longueur          0.75      0.13        0.58         0.42
lancer_poids           0.14      0.85        0.75         0.26
saut_hauteur           0.24      0.51        0.32         0.68
course_400m           -0.81      0.00        0.66         0.34
course_110m_haies     -0.67     -0.23        0.51         0.49
lancer_disque          0.13      0.70        0.50         0.50
saut_perche            0.11     -0.03        0.01         0.99
lancer_javelot         0.03      0.36        0.13         0.87
course_1500m          -0.23      0.23        0.11         0.89
Variance expliquée par facteur (AFE) : [0.231 0.18 ]
Variance des 2 premières composantes (ACP) : [0.327 0.174]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.decomposition import PCA, FactorAnalysis
from sklearn.preprocessing import StandardScaler

deca = pd.read_csv("decathlon.csv")
epreuves = deca.columns[1:11]  # Les dix épreuves.
X = StandardScaler().fit_transform(deca[epreuves])  # Centrer-réduire.
valeurs_propres = np.linalg.eigvalsh(np.corrcoef(X, rowvar=False))[::-1]
print("Valeurs propres des corrélations :", valeurs_propres[:4].round(2))

afe = FactorAnalysis(n_components=2, rotation="varimax", random_state=42).fit(X)
saturations = pd.DataFrame(afe.components_.T, index=epreuves, columns=["facteur1", "facteur2"])
saturations["communaute"] = (afe.components_ ** 2).sum(axis=0)  # Part commune.
saturations["specificite"] = afe.noise_variance_  # Part propre à l'épreuve.
print(saturations.round(2))
print("Variance expliquée par facteur (AFE) :", ((afe.components_ ** 2).sum(axis=1) / 10).round(3))
acp = PCA(n_components=2).fit(X)
print("Variance des 2 premières composantes (ACP) :", acp.explained_variance_ratio_.round(3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'FactorAnalysis réalise l’analyse factorielle ; PCA sert de point de comparaison. Le package factor_analyzer, plus complet (indice KMO), n’est pas installé ici.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Préparer les dix épreuves', 'explanation' => 'Les colonnes 1 à 10 de decathlon.csv sont les épreuves (la colonne 0 est le nom de l’athlète). Après standardisation, les saturations se lisent comme des corrélations.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Regarder les valeurs propres', 'explanation' => 'eigvalsh calcule les valeurs propres de la matrice des corrélations, rangées ici de la plus grande à la plus petite. Elles donnent une première idée du nombre de facteurs utiles.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Ajuster l’AFE avec rotation varimax', 'explanation' => 'components_ contient une ligne par facteur et une colonne par épreuve : on le transpose pour avoir une ligne par épreuve. La communauté est la somme des carrés des saturations ; noise_variance_ est la spécificité. Sur données standardisées, les deux font environ 1.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Comparer avec l’ACP', 'explanation' => 'La variance expliquée par un facteur est la somme des carrés de ses saturations divisée par le nombre d’épreuves (10). L’ACP explique toujours plus, car elle résume aussi les parts spécifiques.', 'line_start' => 17, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de facteurs latents.', 'effect_if_increased' => 'Un troisième facteur isole le 1500 m seul ; trop de facteurs donnent des facteurs portés par une seule épreuve.', 'starting_value' => '2'],
                        ['name' => 'rotation', 'role' => 'Rotation appliquée aux facteurs pour simplifier leur lecture.', 'effect_if_increased' => '"quartimax" concentre plutôt une variable sur un facteur général ; None laisse les facteurs non tournés, plus difficiles à nommer.', 'starting_value' => '"varimax"'],
                        ['name' => 'StandardScaler', 'role' => 'Met les épreuves à la même échelle.', 'effect_if_increased' => 'Sans lui, le 1500 m (en secondes, très dispersé) dominerait les facteurs.', 'starting_value' => 'Toujours'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard de l’algorithme SVD randomisé utilisé en interne.', 'effect_if_increased' => 'Une autre graine change à peine les saturations.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-psych',
                    'language' => 'r',
                    'libraries' => ['psych', 'GPArotation'],
                    'target_versions' => ['R 4.5.2', 'psych 2.6.9', 'GPArotation 2026.8-2'],
                    'tested_versions' => ['R 4.5.2', 'psych 2.6.9', 'GPArotation 2026.8-2'],
                    'sample_output' => <<<'OUTPUT'
Indice KMO : 0.6
Valeurs propres des corrélations : 3.27 1.74 1.4 1.06
                  facteur1 facteur2 communaute specificite
course_100m           0.69    -0.29       0.56        0.44
saut_longueur        -0.76     0.11       0.60        0.40
lancer_poids         -0.12     0.94       0.90        0.10
saut_hauteur         -0.24     0.49       0.30        0.70
course_400m           0.79    -0.04       0.62        0.38
course_110m_haies     0.68    -0.20       0.51        0.49
lancer_disque        -0.14     0.64       0.43        0.57
saut_perche          -0.10     0.02       0.01        0.99
lancer_javelot       -0.02     0.38       0.14        0.86
course_1500m          0.20     0.17       0.07        0.93
Variance expliquée par facteur (AFE) : 0.229 0.184
Variance des 2 premières composantes (ACP) : 0.327 0.174
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(psych))
deca <- read.csv("decathlon.csv")
epreuves <- deca[, 2:11]  # Les dix épreuves.
cat("Indice KMO :", round(KMO(epreuves)$MSA, 2), "\n")
cat("Valeurs propres des corrélations :", round(eigen(cor(epreuves))$values[1:4], 2), "\n")

afe <- fa(epreuves, nfactors = 2, rotate = "varimax", fm = "ml")
saturations <- unclass(afe$loadings)  # Corrélations épreuve-facteur après rotation.
colnames(saturations) <- c("facteur1", "facteur2")
print(round(cbind(saturations, communaute = afe$communality,
                  specificite = afe$uniquenesses), 2))
cat("Variance expliquée par facteur (AFE) :", round(afe$Vaccounted["Proportion Var", ], 3), "\n")
acp <- principal(epreuves, nfactors = 2, rotate = "none")
cat("Variance des 2 premières composantes (ACP) :", round(acp$Vaccounted["Proportion Var", ], 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'psych fournit fa (analyse factorielle), KMO et principal (ACP). Les colonnes 2 à 11 de decathlon.csv sont les dix épreuves. La rotation varimax est calculée par GPArotation, que psych appelle tout seul.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Vérifier que l’AFE a un sens', 'explanation' => 'L’indice KMO (Kaiser-Meyer-Olkin) mesure si les corrélations partielles sont faibles devant les corrélations simples : au-dessus de 0,5, une structure commune existe. Les valeurs propres aident à choisir le nombre de facteurs.', 'line_start' => 4, 'line_end' => 5],
                        ['title' => 'Ajuster l’AFE', 'explanation' => 'fa estime 2 facteurs par maximum de vraisemblance (fm = "ml") puis applique la rotation varimax. unclass transforme les saturations en simple matrice pour les afficher en entier.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Lire saturations, communautés et spécificités', 'explanation' => 'communality est la part de variance de chaque épreuve expliquée par les facteurs ; uniquenesses est la part restante. Les deux colonnes font 1.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Comparer avec l’ACP', 'explanation' => 'Vaccounted contient la part de variance de chaque facteur. principal calcule une ACP sans rotation pour la comparaison : ses deux composantes expliquent plus de variance que les deux facteurs.', 'line_start' => 12, 'line_end' => 14],
                    ],
                    'parameters' => [
                        ['name' => 'nfactors', 'role' => 'Nombre de facteurs latents.', 'effect_if_increased' => 'Avec 3 facteurs, le 1500 m forme un facteur à lui seul avec une spécificité nulle (cas de Heywood).', 'starting_value' => '2'],
                        ['name' => 'rotate', 'role' => 'Rotation des facteurs.', 'effect_if_increased' => '"oblimin" autorise des facteurs corrélés entre eux ; "none" laisse des facteurs plus difficiles à nommer.', 'starting_value' => '"varimax"'],
                        ['name' => 'fm', 'role' => 'Méthode d’estimation des facteurs.', 'effect_if_increased' => '"minres" (par défaut) ou "pa" (axes principaux) sont plus robustes quand la normalité est douteuse ; "ml" permet des tests d’ajustement.', 'starting_value' => '"ml"'],
                        ['name' => 'cutoff (print des loadings)', 'role' => 'Non utilisé ici : print(afe$loadings, cutoff = 0.3) masquerait les saturations faibles.', 'effect_if_increased' => 'Un seuil plus haut allège le tableau mais cache des liens modérés.', 'starting_value' => '0.3'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'positionnement-multidimensionnel',
            'title' => 'Positionnement multidimensionnel (MDS)',
            'level' => 'avance',
            'summary' => 'Dessiner une carte en deux dimensions où les distances entre points reproduisent au mieux un tableau de distances ou de dissimilarités.',
            'principle' => 'Le positionnement multidimensionnel (MDS, MultiDimensional Scaling) part d’un tableau de distances entre individus, et non des variables elles-mêmes. Il cherche des coordonnées en 2 (ou 3) dimensions telles que les distances sur la carte ressemblent le plus possible aux distances d’origine. Le MDS classique (ou métrique, méthode de Torgerson) résout ce problème par un calcul de valeurs propres ; sur des distances euclidiennes, il donne exactement la même carte qu’une ACP. Le MDS non métrique (Kruskal) ne cherche qu’à respecter l’ordre des distances : deux athlètes plus proches que deux autres doivent le rester sur la carte. La qualité se mesure par le stress de Kruskal, entre 0 et 1 : environ 0,05 est bon, 0,1 correct, 0,2 médiocre. Le MDS est utile quand on dispose seulement de dissimilarités (jugements de ressemblance, distances routières, distances entre textes).',
            'when_to_use' => [
                'Vous disposez seulement d’une matrice de distances ou de dissimilarités (jugements de ressemblance, distances entre villes).',
                'Vous voulez une carte où la proximité visuelle a un sens direct : proches sur la carte, proches dans les données.',
                'Vous travaillez avec une distance non euclidienne (Manhattan, Gower, distance entre textes) que l’ACP ne sait pas traiter.',
            ],
            'when_to_avoid' => [
                'Les données sont des variables quantitatives classiques et vous voulez interpréter les axes : l’ACP donne en plus les corrélations des variables avec les axes.',
                'Le stress en 2 dimensions est élevé (0,2 ou plus) : la carte déforme beaucoup de distances et doit être lue avec prudence.',
                'Le nombre d’individus est très grand (des milliers) : la matrice des distances devient lourde et le MDS lent.',
            ],
            'result_reading' => 'La matrice contient les 820 distances entre les 41 athlètes, calculées sur les dix épreuves standardisées. Le MDS classique conserve 50,1 % de l’information (GOF = 0,501 en R, la même valeur que le plan 1-2 de l’ACP) et ses distances sur la carte ont une corrélation de 0,827 avec les distances d’origine. Le MDS non métrique fait un peu mieux (0,876 en Python, 0,875 en R), puisqu’il ne doit respecter que l’ordre des distances. Son stress de Kruskal vaut 0,214 (0,21 en R) : c’est médiocre, la carte en 2 dimensions déforme une partie des distances ; en 3 dimensions il descend à 0,124 (0,123 en R), une qualité correcte. Les deux athlètes les plus éloignés sur la carte sont Karpov et Casarsa, deux profils opposés. Les plus proches de Sebrle dans les données d’origine sont Clay, SEBRLE (le même athlète au Decastar) et Zsivoczky : la carte place bien Sebrle et Clay côte à côte, au bord du nuage, du côté des meilleurs athlètes. Les coordonnées n’ont pas la même échelle en Python et en R (scikit-learn les normalise), ce qui ne change pas leur lecture.',
            'report_sentence' => 'Un positionnement multidimensionnel non métrique des 41 athlètes, fondé sur les distances euclidiennes entre leurs dix épreuves standardisées, donne un stress de Kruskal de 0,21 en deux dimensions (0,12 en trois) ; les distances de la carte sont corrélées à 0,88 avec les distances d’origine. La carte rapproche les athlètes de profil semblable, comme Sebrle et Clay, et oppose Karpov à Casarsa.',
            'common_errors' => [
                'Interpréter les axes d’un MDS comme ceux d’une ACP : seules les distances entre points ont un sens, les axes peuvent être tournés ou inversés.',
                'Présenter une carte sans donner son stress.',
                'Calculer les distances sur des variables non standardisées d’unités différentes.',
                'Croire que deux points proches sur la carte le sont forcément dans les données : avec un stress élevé, certaines proximités sont des artefacts.',
                'Comparer des coordonnées entre logiciels : chaque algorithme fixe sa propre échelle et sa propre orientation.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => null,
            'taxonomies' => ['objectif-reduction-dimension', 'objectif-visualiser', 'domaine-analyse-multivariee', 'etape-explorer', 'outil-scikit-learn', 'outil-scipy', 'outil-mass', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['matplotlib', 'numpy', 'pandas', 'scikit-learn', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'matplotlib 3.11.2', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
MDS classique : corrélation distances d'origine / distances sur la carte = 0.827
MDS non métrique : corrélation distances d'origine / distances sur la carte = 0.876
Stress de Kruskal (MDS non métrique) : 0.214
Stress en 3 dimensions : 0.124
Athlètes les plus éloignés sur la carte : Karpov et Casarsa
Les plus proches de Sebrle (distance d'origine) : ['Clay', 'SEBRLE', 'Zsivoczky']
OUTPUT,
                    'figure' => 'positionnement-multidimensionnel-py.png',
                    'figure_alt' => 'Carte MDS non métrique des 41 athlètes, chacun étiqueté par son nom, en orange pour le Decastar et en bleu pour les Jeux olympiques ; Sebrle, Clay et Karpov sont à droite, à l’écart, et Casarsa en haut à gauche, à l’opposé.',
                    'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd
from scipy.spatial.distance import pdist, squareform
from sklearn.manifold import MDS, ClassicalMDS
from sklearn.preprocessing import StandardScaler

deca = pd.read_csv("decathlon.csv")
X = StandardScaler().fit_transform(deca.iloc[:, 1:11])  # Dix épreuves centrées-réduites.
D = squareform(pdist(X))  # Matrice 41 x 41 des distances entre athlètes.

classique = ClassicalMDS(n_components=2, metric="precomputed").fit_transform(D)
non_metrique = MDS(n_components=2, metric_mds=False, metric="precomputed", init="classical_mds",
                   normalized_stress=True, random_state=42)
carte = non_metrique.fit_transform(D)

d_orig = pdist(X)  # Distances d'origine (vecteur des 820 paires).
for nom, coord in [("MDS classique", classique), ("MDS non métrique", carte)]:
    r = np.corrcoef(d_orig, pdist(coord))[0, 1]
    print(f"{nom} : corrélation distances d'origine / distances sur la carte = {r:.3f}")
print("Stress de Kruskal (MDS non métrique) :", round(non_metrique.stress_, 3))
en_3d = MDS(n_components=3, metric_mds=False, metric="precomputed", init="classical_mds",
            normalized_stress=True, random_state=42).fit(D)
print("Stress en 3 dimensions :", round(en_3d.stress_, 3))
i, j = np.unravel_index(np.argmax(squareform(pdist(carte))), D.shape)
print("Athlètes les plus éloignés sur la carte :", deca["athlete"][i], "et", deca["athlete"][j])
sebrle = np.argsort(D[deca["athlete"] == "Sebrle"][0])[1:4]  # Rang 0 = Sebrle lui-même.
print("Les plus proches de Sebrle (distance d'origine) :", list(deca["athlete"][sebrle]))

fig, ax = plt.subplots(figsize=(7, 4.5))
for comp, coul, nom in [("Decastar", "#c2410c", "Decastar"), ("OlympicG", "#0891b2", "Jeux olympiques")]:
    choix = deca["competition"] == comp
    ax.scatter(carte[choix, 0], carte[choix, 1], c=coul, s=20, label=nom)
ax.legend(fontsize=8)
for k, nom in enumerate(deca["athlete"]):
    ax.annotate(nom, carte[k], fontsize=6, xytext=(2, 2), textcoords="offset points")
ax.set(title="Carte MDS : des athlètes proches ont des profils d'épreuves proches",
       xlabel="Dimension 1", ylabel="Dimension 2")
plt.savefig("positionnement-multidimensionnel-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'pdist calcule les distances entre toutes les paires et squareform les range en matrice carrée. ClassicalMDS et MDS sont les deux variantes du positionnement multidimensionnel.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Construire la matrice des distances', 'explanation' => 'Les dix épreuves sont standardisées, puis on calcule la distance euclidienne entre chaque paire d’athlètes. À partir d’ici, le MDS ne voit plus que cette matrice 41 × 41.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Calculer les deux cartes', 'explanation' => 'metric="precomputed" indique qu’on fournit déjà des distances. Le MDS non métrique (metric_mds=False) part de la solution classique (init) et ajuste les points pour respecter l’ordre des distances ; normalized_stress=True renvoie le stress de Kruskal, entre 0 et 1.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Mesurer la fidélité des cartes', 'explanation' => 'On corrèle les 820 distances d’origine avec les 820 distances sur chaque carte. Le stress est recalculé en 3 dimensions pour voir si une dimension de plus améliore nettement la représentation.', 'line_start' => 19, 'line_end' => 26],
                        ['title' => 'Lire quelques distances', 'explanation' => 'argmax trouve la paire la plus éloignée sur la carte ; unravel_index transforme sa position en numéros de ligne et de colonne. argsort range les athlètes du plus proche au plus éloigné de Sebrle dans les données d’origine.', 'line_start' => 27, 'line_end' => 30],
                        ['title' => 'Dessiner la carte', 'explanation' => 'Un nuage de points coloré par compétition, avec le nom de chaque athlète ; annotate décale légèrement le texte pour ne pas cacher le point.', 'line_start' => 32, 'line_end' => 41],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de dimensions de la carte.', 'effect_if_increased' => 'Le stress baisse (0,214 en 2D, 0,124 en 3D), mais une carte en 3 dimensions est plus difficile à lire.', 'starting_value' => '2'],
                        ['name' => 'metric_mds', 'role' => 'True : MDS métrique (respecte les valeurs des distances) ; False : non métrique (respecte leur ordre).', 'effect_if_increased' => 'Le non métrique est plus souple et convient aux dissimilarités qui ne sont que des classements.', 'starting_value' => 'False'],
                        ['name' => 'init', 'role' => 'Point de départ de l’algorithme itératif.', 'effect_if_increased' => '"random" partirait d’une carte au hasard et pourrait s’arrêter sur une moins bonne solution.', 'starting_value' => '"classical_mds"'],
                        ['name' => 'normalized_stress', 'role' => 'Renvoie le stress de Kruskal (stress-1), comparable entre études.', 'effect_if_increased' => 'False donnerait un stress brut, qui dépend de l’échelle des distances.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-mass',
                    'language' => 'r',
                    'libraries' => ['MASS'],
                    'target_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'tested_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'sample_output' => <<<'OUTPUT'
MDS classique : qualité (GOF) = 0.501
MDS classique : corrélation distances d'origine / distances sur la carte = 0.827
MDS non métrique : corrélation distances d'origine / distances sur la carte = 0.875
Stress de Kruskal (MDS non métrique) : 0.21
Stress en 3 dimensions : 0.123
Athlètes les plus éloignés sur la carte : Casarsa Karpov
Les plus proches de Sebrle (distance d'origine) : Clay SEBRLE Zsivoczky
OUTPUT,
                    'figure' => 'positionnement-multidimensionnel-r.png',
                    'figure_alt' => 'Carte MDS non métrique des 41 athlètes, étiquetés par leur nom, en orange pour le Decastar et en bleu pour les Jeux olympiques ; Karpov, Clay et Sebrle sont isolés à gauche, Casarsa en bas à droite, à l’opposé.',
                    'code' => <<<'R'
suppressPackageStartupMessages(library(MASS))
deca <- read.csv("decathlon.csv")
X <- scale(deca[, 2:11])  # Dix épreuves centrées-réduites.
rownames(X) <- deca$athlete
D <- dist(X)  # Distances entre les 41 athlètes (820 paires).

classique <- cmdscale(D, k = 2, eig = TRUE)
cat("MDS classique : qualité (GOF) =", round(classique$GOF[1], 3), "\n")
non_metrique <- isoMDS(D, k = 2, trace = FALSE)  # Part de la solution classique.
for (methode in c("classique", "non métrique")) {
  coord <- if (methode == "classique") classique$points else non_metrique$points
  cat("MDS", methode, ": corrélation distances d'origine / distances sur la carte =",
      round(cor(D, dist(coord)), 3), "\n")
}
cat("Stress de Kruskal (MDS non métrique) :", round(non_metrique$stress / 100, 3), "\n")
cat("Stress en 3 dimensions :", round(isoMDS(D, k = 3, trace = FALSE)$stress / 100, 3), "\n")
loin <- which(as.matrix(dist(non_metrique$points)) == max(dist(non_metrique$points)), arr.ind = TRUE)
cat("Athlètes les plus éloignés sur la carte :", rownames(loin), "\n")
proches <- sort(as.matrix(D)["Sebrle", ])[2:4]
cat("Les plus proches de Sebrle (distance d'origine) :", names(proches), "\n")

png("positionnement-multidimensionnel-r.png", width = 770, height = 495, res = 110)
couleur <- ifelse(deca$competition == "Decastar", "#c2410c", "#0891b2")
plot(non_metrique$points, col = couleur, pch = 19, xlab = "Dimension 1", ylab = "Dimension 2",
     main = "Carte MDS : des athlètes proches ont des profils d'épreuves proches", cex.main = 0.95)
text(non_metrique$points, labels = deca$athlete, cex = 0.55, pos = 3, xpd = NA)
legend("topleft", legend = c("Decastar", "Jeux olympiques"), col = c("#c2410c", "#0891b2"), pch = 19, cex = 0.8)
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Construire la matrice des distances', 'explanation' => 'scale standardise les épreuves ; on nomme les lignes par l’athlète pour retrouver les noms ensuite. dist calcule les 820 distances euclidiennes.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'MDS classique', 'explanation' => 'cmdscale (R de base) calcule la carte par valeurs propres. GOF (goodness of fit, qualité d’ajustement) est la part des valeurs propres conservée par les 2 dimensions.', 'line_start' => 7, 'line_end' => 8],
                        ['title' => 'MDS non métrique', 'explanation' => 'isoMDS (package MASS) part de la solution de cmdscale et déplace les points pour respecter l’ordre des distances ; trace = FALSE masque le suivi des itérations.', 'line_start' => 9, 'line_end' => 9],
                        ['title' => 'Mesurer la fidélité des cartes', 'explanation' => 'cor compare les distances d’origine aux distances sur chaque carte. isoMDS donne le stress en pourcentage : on le divise par 100 pour retrouver l’échelle de 0 à 1. On le recalcule en 3 dimensions.', 'line_start' => 10, 'line_end' => 16],
                        ['title' => 'Lire quelques distances', 'explanation' => 'which(..., arr.ind = TRUE) retrouve la paire la plus éloignée sur la carte. Pour Sebrle, on trie sa ligne de la matrice des distances ; la position 1 est Sebrle lui-même (distance 0), d’où 2:4.', 'line_start' => 17, 'line_end' => 20],
                        ['title' => 'Dessiner la carte', 'explanation' => 'plot place les athlètes, text ajoute les noms au-dessus (pos = 3) et xpd = NA évite de couper les noms au bord. La légende distingue les deux compétitions.', 'line_start' => 22, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de dimensions de la carte.', 'effect_if_increased' => 'Le stress baisse (0,21 en 2D, 0,123 en 3D) mais la carte devient plus difficile à lire.', 'starting_value' => '2'],
                        ['name' => 'eig', 'role' => 'Demande à cmdscale de renvoyer les valeurs propres et le GOF.', 'effect_if_increased' => 'FALSE ne renverrait que les coordonnées.', 'starting_value' => 'TRUE'],
                        ['name' => 'trace', 'role' => 'Affiche ou non les itérations de isoMDS.', 'effect_if_increased' => 'TRUE affiche le stress à chaque étape, utile pour vérifier la convergence.', 'starting_value' => 'FALSE'],
                        ['name' => 'dist (method)', 'role' => 'Distance utilisée entre les athlètes.', 'effect_if_increased' => 'method = "manhattan" donnerait une autre carte, moins sensible aux grands écarts sur une seule épreuve.', 'starting_value' => '"euclidean"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'afm',
            'title' => 'AFM : analyse factorielle multiple',
            'level' => 'avance',
            'summary' => 'Analyser des individus décrits par plusieurs groupes de variables en donnant à chaque groupe le même poids, puis comparer ce que racontent les groupes.',
            'principle' => 'L’analyse factorielle multiple (AFM) s’applique quand les variables forment des groupes naturels : plusieurs questionnaires, plusieurs années, ou ici les courses, les sauts et les lancers du décathlon. Une ACP sur toutes les variables réunies serait déséquilibrée : un groupe nombreux ou très corrélé imposerait ses axes. L’AFM procède en trois temps. D’abord, une ACP séparée sur chaque groupe donne sa première valeur propre. Ensuite, chaque variable est pondérée par 1 divisé par cette valeur propre : ainsi, la première valeur propre de chaque groupe pondéré vaut 1, et aucun groupe ne peut dominer à lui seul le premier axe. Enfin, une ACP globale sur toutes les variables pondérées donne les axes communs. La première valeur propre de l’AFM est donc comprise entre 1 et le nombre de groupes : elle atteint ce maximum si tous les groupes partagent la même direction principale. On lit ensuite la contribution de chaque groupe aux axes et le coefficient RV, une sorte de corrélation entre deux groupes de variables (de 0 à 1).',
            'when_to_use' => [
                'Vos variables se répartissent en groupes thématiques et vous voulez qu’aucun groupe ne domine l’analyse.',
                'Vous voulez savoir si plusieurs groupes de variables décrivent les individus de la même façon (coefficient RV).',
                'Vous comparez les mêmes individus mesurés à plusieurs dates ou par plusieurs jurys.',
            ],
            'when_to_avoid' => [
                'Les variables ne forment pas de groupes cohérents : une ACP simple suffit.',
                'Un groupe ne contient qu’une ou deux variables : il reçoit le même poids qu’un groupe entier, ce qui peut surprendre.',
                'Les individus sont peu nombreux devant le nombre de variables : les ACP de chaque groupe sont instables.',
            ],
            'result_reading' => 'Les premières valeurs propres des ACP séparées sont 2,144 pour les courses, 1,301 pour les sauts et 1,798 pour les lancers : les courses sont le groupe le plus structuré et domineraient une ACP ordinaire. L’AFM divise donc le poids des courses par 2,144 et celui des sauts par 1,301. La première valeur propre de l’AFM vaut 1,88 (32,23 % de l’inertie) sur un maximum possible de 3 : les groupes partagent en partie une direction commune, sans être identiques. Les trois groupes contribuent à l’axe 1 (sauts 40,65 %, courses 35,33 %, lancers 24,02 %) : c’est un axe de performance générale, où le 100 m (-0,73), le 110 m haies (-0,70) et le 400 m (-0,63) s’opposent au saut en longueur (0,76), à la hauteur (0,64) et au poids (0,64). L’axe 2 (17,83 %) est surtout porté par les sauts (61,40 %) : il oppose la perche (-0,65) et la longueur (-0,45) à la hauteur (0,45). Les coefficients RV confirment que les groupes sont peu liés : 0,273 entre courses et sauts, 0,141 entre sauts et lancers, 0,103 entre courses et lancers. Le 1500 m, placé avec les courses, n’est corrélé à aucun des deux axes (-0,04 et 0,02) : il ne partage pas la structure du sprint. Python (prince) et R (FactoMineR) donnent exactement les mêmes chiffres et les mêmes signes.',
            'report_sentence' => 'L’AFM des 41 décathloniens, avec trois groupes d’épreuves (courses, sauts, lancers) pondérés par l’inverse de leur première valeur propre, résume 32,23 % de l’inertie sur le premier axe et 17,83 % sur le deuxième. Le premier axe, auquel contribuent les trois groupes (sauts 40,65 % ; courses 35,33 % ; lancers 24,02 %), traduit la performance générale ; le second est surtout propre aux sauts (61,40 %). Les groupes sont faiblement liés entre eux (RV de 0,10 à 0,27).',
            'common_errors' => [
                'Lancer une ACP sur toutes les variables réunies et conclure qu’un groupe est « plus important » simplement parce qu’il a plus de variables.',
                'Former des groupes sans justification : les groupes doivent avoir un sens (thème, source, date) et être choisis avant l’analyse.',
                'Oublier de standardiser les variables à l’intérieur de chaque groupe quand les unités diffèrent (type "s" dans FactoMineR).',
                'Lire le coefficient RV comme une corrélation entre deux variables : il compare les configurations des individus vues par deux groupes entiers.',
                'Ranger les colonnes dans un ordre différent de celui déclaré dans group : FactoMineR découpe les groupes selon la position des colonnes.',
            ],
            'program_part' => $partieMultivariee,
            'visualization' => 'pca',
            'taxonomies' => ['objectif-reduction-dimension', 'domaine-analyse-multivariee', 'etape-interpreter', 'outil-prince', 'outil-numpy', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-prince',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'prince'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1'],
                    'sample_output' => <<<'OUTPUT'
Première valeur propre de chaque groupe (ACP séparées) :
  courses : 2.144 (poids des épreuves dans l'AFM : 1/2.144)
  sauts : 1.301 (poids des épreuves dans l'AFM : 1/1.301)
  lancers : 1.798 (poids des épreuves dans l'AFM : 1/1.798)
          eigenvalue % of variance % of variance (cumulative)
component
0              1.883        32.23%                     32.23%
1              1.042        17.83%                     50.07%
2              0.834        14.27%                     64.34%
Contribution (%) des groupes aux axes :
component      0      1
group
courses    35.33  12.58
sauts      40.65  61.40
lancers    24.02  26.02
Coefficients RV entre groupes :
         courses  sauts  lancers
courses    1.000  0.273    0.103
sauts      0.273  1.000    0.141
lancers    0.103  0.141    1.000
Corrélations des épreuves avec les axes :
component             0     1
variable
course_100m       -0.73  0.26
course_400m       -0.63  0.42
course_110m_haies -0.70  0.20
course_1500m      -0.04  0.02
saut_longueur      0.76 -0.45
saut_hauteur       0.64  0.45
saut_perche        0.05 -0.65
lancer_poids       0.64  0.42
lancer_disque      0.56  0.47
lancer_javelot     0.29  0.29
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import prince

deca = pd.read_csv("decathlon.csv", index_col="athlete")
groupes = {
    "courses": ["course_100m", "course_400m", "course_110m_haies", "course_1500m"],
    "sauts": ["saut_longueur", "saut_hauteur", "saut_perche"],
    "lancers": ["lancer_poids", "lancer_disque", "lancer_javelot"],
}
donnees = deca[sum(groupes.values(), [])]  # Colonnes rangées groupe par groupe.

print("Première valeur propre de chaque groupe (ACP séparées) :")
for nom, colonnes in groupes.items():
    lambda1 = np.linalg.eigvalsh(np.corrcoef(donnees[colonnes], rowvar=False)).max()
    print(f"  {nom} : {lambda1:.3f} (poids des épreuves dans l'AFM : 1/{lambda1:.3f})")

afm = prince.MFA(n_components=3, random_state=42).fit(donnees, groups=groupes)
print(afm.eigenvalues_summary)
print("Contribution (%) des groupes aux axes :")
print((100 * afm.group_contributions_.iloc[:, :2]).round(2))

def matrice_w(colonnes):  # Produits scalaires entre athlètes pour un groupe standardisé.
    Z = (donnees[colonnes] - donnees[colonnes].mean()) / donnees[colonnes].std(ddof=0)
    return Z.values @ Z.values.T
W = {nom: matrice_w(colonnes) for nom, colonnes in groupes.items()}
rv = pd.DataFrame({a: {b: np.sum(W[a] * W[b]) / np.sqrt(np.sum(W[a] ** 2) * np.sum(W[b] ** 2))
                       for b in W} for a in W})
print("Coefficients RV entre groupes :")
print(rv.round(3))
print("Corrélations des épreuves avec les axes :")
print(afm.column_correlations.iloc[:, :2].droplevel(0).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Définir les groupes', 'explanation' => 'Un dictionnaire associe à chaque groupe ses épreuves : les quatre courses (dont le 1500 m, course d’endurance), les trois sauts et les trois lancers. sum(..., []) met les listes bout à bout pour ranger les colonnes groupe par groupe.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'Calculer le poids de chaque groupe', 'explanation' => 'La plus grande valeur propre de la matrice des corrélations d’un groupe est la première valeur propre de son ACP normée. L’AFM pondère chaque épreuve du groupe par son inverse : c’est le cœur de la méthode, calculé ici à la main pour le rendre visible.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Lancer l’AFM', 'explanation' => 'prince.MFA standardise chaque variable, applique cette pondération et réalise l’ACP globale. groups reçoit le dictionnaire des groupes ; eigenvalues_summary donne valeurs propres et pourcentages d’inertie.', 'line_start' => 18, 'line_end' => 19],
                        ['title' => 'Contributions des groupes', 'explanation' => 'group_contributions_ indique, en proportion, la part de chaque groupe dans la construction d’un axe ; on la multiplie par 100.', 'line_start' => 20, 'line_end' => 21],
                        ['title' => 'Coefficient RV à la main', 'explanation' => 'Pour chaque groupe standardisé Z, la matrice W = Z Zᵀ résume les ressemblances entre athlètes vues par ce groupe. Le RV compare deux de ces matrices, comme un coefficient de corrélation : 1 si les deux groupes voient les athlètes de la même façon, 0 s’ils n’ont rien en commun.', 'line_start' => 23, 'line_end' => 30],
                        ['title' => 'Nommer les axes', 'explanation' => 'column_correlations donne la corrélation de chaque épreuve avec chaque axe ; droplevel retire le nom du groupe de l’index pour un affichage plus court.', 'line_start' => 31, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'groups', 'role' => 'Dictionnaire {nom du groupe : liste de colonnes}.', 'effect_if_increased' => 'Découper en plus de groupes (isoler le 1500 m) donnerait à chacun le même poids global.', 'starting_value' => 'Groupes définis avant l’analyse'],
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Plus d’axes ; les premiers ne changent pas.', 'starting_value' => '3'],
                        ['name' => 'rescale_with_std', 'role' => 'Standardise chaque variable (par défaut True), comme le type "s" de FactoMineR.', 'effect_if_increased' => 'False garderait les unités d’origine : le 1500 m en secondes dominerait son groupe.', 'starting_value' => 'True (valeur par défaut)'],
                        ['name' => 'random_state', 'role' => 'Fixe le hasard de la décomposition SVD utilisée par prince.', 'effect_if_increased' => 'Sans effet visible sur un si petit tableau.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
Première valeur propre de chaque groupe (ACP séparées) :
courses   sauts lancers
  2.144   1.301   1.798

Valeurs propres de l'AFM :
       eigenvalue percentage of variance cumulative percentage of variance
comp 1       1.88                  32.23                             32.23
comp 2       1.04                  17.83                             50.07
comp 3       0.83                  14.27                             64.34

Contribution (%) des groupes aux axes :
        Dim.1 Dim.2
courses 35.33 12.58
sauts   40.65 61.40
lancers 24.02 26.02

Coefficients RV entre groupes :
        courses sauts lancers
courses   1.000 0.273   0.103
sauts     0.273 1.000   0.141
lancers   0.103 0.141   1.000

Corrélations des épreuves avec les axes :
                  Dim.1 Dim.2
course_100m       -0.73  0.26
course_400m       -0.63  0.42
course_110m_haies -0.70  0.20
course_1500m      -0.04  0.02
saut_longueur      0.76 -0.45
saut_hauteur       0.64  0.45
saut_perche        0.05 -0.65
lancer_poids       0.64  0.42
lancer_disque      0.56  0.47
lancer_javelot     0.29  0.29
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
deca <- read.csv("decathlon.csv", row.names = 1)
courses <- c("course_100m", "course_400m", "course_110m_haies", "course_1500m")
sauts <- c("saut_longueur", "saut_hauteur", "saut_perche")
lancers <- c("lancer_poids", "lancer_disque", "lancer_javelot")
donnees <- deca[, c(courses, sauts, lancers)]  # Colonnes rangées groupe par groupe.

afm <- MFA(donnees, group = c(4, 3, 3), type = c("s", "s", "s"),
           name.group = c("courses", "sauts", "lancers"), ncp = 5, graph = FALSE)
cat("Première valeur propre de chaque groupe (ACP séparées) :\n")
print(round(sapply(afm$separate.analyses, function(a) a$eig[1, 1]), 3))
cat("\nValeurs propres de l'AFM :\n")
print(round(afm$eig[1:3, ], 2))
cat("\nContribution (%) des groupes aux axes :\n")
print(round(afm$group$contrib[, 1:2], 2))
cat("\nCoefficients RV entre groupes :\n")
print(round(afm$group$RV[1:3, 1:3], 3))
cat("\nCorrélations des épreuves avec les axes :\n")
print(round(afm$quanti.var$cor[, 1:2], 2))
R,
                    'explanations' => [
                        ['title' => 'Ranger les colonnes par groupe', 'explanation' => 'row.names = 1 utilise le nom de l’athlète comme nom de ligne. MFA découpe les groupes selon la position des colonnes : on les range donc d’abord les courses, puis les sauts, puis les lancers.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Lancer l’AFM', 'explanation' => 'group donne la taille de chaque groupe (4, 3, 3) et type = "s" demande de standardiser les variables de chaque groupe. FactoMineR réalise lui-même les ACP séparées, la pondération par 1 / première valeur propre et l’ACP globale.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Lire les ACP séparées', 'explanation' => 'separate.analyses contient l’ACP de chaque groupe ; sa première valeur propre est celle qui sert à pondérer le groupe.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Valeurs propres et contributions des groupes', 'explanation' => 'eig donne l’inertie de chaque axe ; group$contrib la part de chaque groupe dans chaque axe, en pourcentage.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Coefficients RV et corrélations', 'explanation' => 'group$RV compare les groupes deux à deux (FactoMineR ajoute une ligne pour l’AFM globale, que l’on retire avec 1:3). quanti.var$cor donne la corrélation de chaque épreuve avec les axes, pour les nommer.', 'line_start' => 16, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'group', 'role' => 'Nombre de colonnes de chaque groupe, dans l’ordre des colonnes.', 'effect_if_increased' => 'c(3, 1, 3, 3) isolerait le 1500 m dans un groupe à lui seul, qui pèserait autant qu’un groupe entier.', 'starting_value' => 'c(4, 3, 3)'],
                        ['name' => 'type', 'role' => 'Nature de chaque groupe : "s" quantitatif standardisé, "c" quantitatif non standardisé, "n" qualitatif.', 'effect_if_increased' => '"c" garderait les unités et laisserait le 1500 m dominer les courses.', 'starting_value' => '"s" pour des unités différentes'],
                        ['name' => 'name.group', 'role' => 'Noms des groupes dans les sorties.', 'effect_if_increased' => 'Sans effet sur le calcul.', 'starting_value' => 'Des noms parlants'],
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés dans les résultats.', 'effect_if_increased' => 'Garde plus d’axes ; eig contient toujours toutes les valeurs propres.', 'starting_value' => '5'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut.', 'effect_if_increased' => 'TRUE dessine individus, variables et groupes ; FALSE convient aux scripts.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['k-means', 'dbscan', 'alternative'],
        ['dbscan', 'k-means', 'alternative'],
        ['dbscan', 'evaluer-clustering', 'suivante'],
        ['k-means', 'evaluer-clustering', 'suivante'],
        ['cah', 'evaluer-clustering', 'suivante'],
        ['evaluer-clustering', 'k-means', 'precedente'],
        ['evaluer-clustering', 'cah', 'precedente'],
        ['valeurs-aberrantes', 'detection-anomalies', 'suivante'],
        ['detection-anomalies', 'valeurs-aberrantes', 'precedente'],
        ['detection-anomalies', 'dbscan', 'alternative'],
        ['acp', 'analyse-factorielle-exploratoire', 'alternative'],
        ['analyse-factorielle-exploratoire', 'acp', 'alternative'],
        ['distances-similarites', 'positionnement-multidimensionnel', 'suivante'],
        ['positionnement-multidimensionnel', 'distances-similarites', 'precedente'],
        ['positionnement-multidimensionnel', 'acp', 'alternative'],
        ['acp', 'afm', 'suivante'],
        ['acm', 'afm', 'suivante'],
        ['afm', 'acp', 'precedente'],
        ['afm', 'acm', 'precedente'],
    ],
];
