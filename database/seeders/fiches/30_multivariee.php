<?php

// Lot 30 : Partie 6 : analyse de données multivariée (école française d’analyse des données).

$partie = 'Partie 6 : Analyse de données multivariée';

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'acp-interpreter-rediger',
            'title' => 'Interpréter et rédiger une ACP',
            'level' => 'intermediaire',
            'summary' => 'Lire valeurs propres, corrélations, contributions et cos² d’une ACP pour nommer les axes et rédiger un paragraphe de résultats.',
            'principle' => 'Une ACP ne s’arrête pas au calcul : il faut donner un sens aux axes. On commence par les valeurs propres, qui disent combien d’information chaque axe résume. On nomme ensuite chaque axe à partir des variables qui y contribuent le plus (contribution supérieure à la moyenne, soit 100 % divisé par le nombre de variables) et du signe de leur corrélation avec l’axe. Les variables supplémentaires, qui ne construisent pas les axes, aident à confirmer l’interprétation. Enfin, le cos² (cosinus carré) indique si un individu est bien représenté sur le plan : on ne commente que les individus dont le cos² est élevé.',
            'when_to_use' => [
                'Vous avez calculé une ACP normée et devez expliquer ce que représentent ses premiers axes.',
                'Vous rédigez la partie « résultats » d’un rapport et voulez des phrases appuyées sur des chiffres.',
                'Vous voulez vérifier qu’un individu est bien représenté avant de commenter sa position sur le plan factoriel.',
            ],
            'when_to_avoid' => [
                'Le premier plan résume une très faible part de l’inertie : l’interprétation des deux axes seuls serait trompeuse.',
                'Les variables n’ont pas été standardisées alors que leurs unités diffèrent (secondes, mètres, points).',
                'Vous cherchez à prouver une cause : une ACP décrit des liaisons linéaires, elle ne teste aucune hypothèse.',
            ],
            'result_reading' => 'Valeurs propres : le premier axe vaut 3,27 (32,72 % de l’inertie), le deuxième 1,74 (17,37 %) ; le plan 1-2 résume donc 50,09 % de l’information, et le troisième axe (14,05 %) mériterait aussi un regard. Avec dix épreuves, la contribution moyenne est de 10 % : sur l’axe 1, le 100 m (18,34 %, r = −0,77), le 110 m haies (17,02 %, r = −0,75), le saut en longueur (16,82 %, r = 0,74), le 400 m (14,12 %, r = −0,68) et le lancer du poids (11,84 %, r = 0,62) dépassent ce seuil. Les épreuves chronométrées ont une corrélation négative : un temps faible (bon) correspond à une coordonnée élevée. L’axe 1 se nomme donc « performance en vitesse et en saut », ce que confirme la variable supplémentaire Points (r = 0,96) et le rang (r = −0,67). L’axe 2 est porté par le disque (21,16 %), le poids (20,61 %), le 400 m (18,67 %) et le 1500 m (12,95 %) : il oppose les lanceurs puissants mais lents sur les courses longues aux autres ; il est indépendant du score (r = −0,02). Casarsa (cos² = 0,93), Warners (0,90), BOURGUIGNON (0,86) et Karpov (0,85) sont très bien représentés sur le plan et peuvent être commentés. En Python, les corrélations de l’axe 1 ont le signe opposé (100 m : 0,77, Points : −0,96) : le signe d’un axe est arbitraire et peut s’inverser d’un logiciel à l’autre, seules les oppositions comptent.',
            'report_sentence' => 'L’ACP normée des dix épreuves (41 athlètes) résume 50,09 % de l’inertie sur le premier plan (axe 1 : 32,72 % ; axe 2 : 17,37 %). Le premier axe oppose les athlètes rapides au 100 m (r = −0,77) et au 110 m haies (r = −0,75) et bons en longueur (r = 0,74) aux autres ; très corrélé au total de points (r = 0,96), il traduit la performance globale. Le second axe, porté par le disque (21,16 % de contribution), le poids (20,61 %) et le 400 m (18,67 %), distingue un profil « lanceur » indépendant du score (r = −0,02).',
            'common_errors' => [
                'Nommer un axe à partir d’une seule variable, sans regarder toutes les contributions supérieures à la moyenne.',
                'Oublier le sens des épreuves chronométrées : une corrélation négative avec un temps signifie une meilleure performance.',
                'Commenter la position d’un individu dont le cos² sur le plan est faible : il est mal représenté et sa proximité apparente peut être une illusion de projection.',
                'Comparer les signes des coordonnées entre deux logiciels : le signe d’un axe est arbitraire et peut être inversé.',
                'Rédiger sans donner le pourcentage d’inertie du plan commenté.',
            ],
            'program_part' => $partie,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-reduction-dimension', 'etape-interpreter', 'outil-scikit-learn', 'outil-prince', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'prince', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Valeurs propres : [3.27 1.74 1.4 ]
Pourcentages : [32.72 17.37 14.05]
             cor.1  cor.2  ctr.1  ctr.2
100m          0.77   0.19  18.34   2.02
110m.hurdle   0.75   0.23  17.02   3.01
long.jump    -0.74  -0.35  16.82   6.87
400m          0.68   0.57  14.12  18.67
shot.put     -0.62   0.60  11.84  20.61
high.jump    -0.57   0.35  10.00   7.06
discus       -0.55   0.61   9.33  21.16
javeline     -0.28   0.32   2.35   5.78
1500m         0.06   0.47   0.10  12.95
pole.vault   -0.05  -0.18   0.08   1.87
Corrélation des points avec les axes 1 et 2 : [-0.96 -0.02]
Casarsa        0.93
Warners        0.90
BOURGUIGNON    0.86
Karpov         0.85
dtype: float64
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from prince.datasets import load_decathlon
from sklearn.decomposition import PCA
from sklearn.preprocessing import StandardScaler

donnees = load_decathlon()  # Jeu decathlon de FactoMineR, fourni avec prince.
donnees.index = [a.upper() if c == "Decastar" else a for c, a in donnees.index]  # Noms comme dans R.
epreuves = donnees.columns[:10]  # Les dix épreuves ; rang et points restent à part.
X = StandardScaler().fit_transform(donnees[epreuves])  # Centrer-réduire (écart-type en n).
acp = PCA(n_components=5).fit(X)
coord = acp.transform(X)

valeurs_propres = acp.explained_variance_ratio_ * len(epreuves)  # Somme des valeurs propres = 10.
print("Valeurs propres :", valeurs_propres[:3].round(2))
print("Pourcentages :", (100 * acp.explained_variance_ratio_[:3]).round(2))
cor = acp.components_[:2].T * np.sqrt(valeurs_propres[:2])  # Corrélation variable-axe.
ctr = 100 * acp.components_[:2].T ** 2  # Contribution (%) de chaque épreuve.
tableau = pd.DataFrame(np.hstack([cor, ctr]), index=epreuves,
                       columns=["cor.1", "cor.2", "ctr.1", "ctr.2"])
print(tableau.sort_values("ctr.1", ascending=False).round(2))
points = [np.corrcoef(donnees["points"], coord[:, k])[0, 1] for k in range(2)]
print("Corrélation des points avec les axes 1 et 2 :", np.round(points, 2))
cos2 = (coord[:, :2] ** 2).sum(axis=1) / (X ** 2).sum(axis=1)  # Qualité sur le plan 1-2.
meilleurs = pd.Series(cos2, index=donnees.index)
print(meilleurs.sort_values(ascending=False).head(4).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince fournit ici seulement le jeu decathlon de FactoMineR (41 athlètes, deux compétitions) ; le calcul de l’ACP est fait par scikit-learn.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Préparer les dix épreuves', 'explanation' => 'Les noms des athlètes du Decastar sont mis en majuscules comme dans R. Seules les dix épreuves sont actives ; rang et points sont gardés pour l’interprétation. StandardScaler centre et réduit chaque épreuve, comme scale.unit = TRUE.', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Calculer l’ACP', 'explanation' => 'fit calcule les axes ; transform donne les coordonnées des athlètes sur les cinq premiers axes.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Retrouver les valeurs propres', 'explanation' => 'Dans une ACP normée, la somme des valeurs propres vaut le nombre de variables : la part de variance multipliée par 10 redonne les valeurs propres de FactoMineR.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Corrélations et contributions', 'explanation' => 'La corrélation d’une épreuve avec un axe vaut sa coordonnée dans components_ multipliée par la racine de la valeur propre ; sa contribution est le carré de cette coordonnée, en pourcentage. Le tableau est trié par contribution à l’axe 1.', 'line_start' => 17, 'line_end' => 21],
                        ['title' => 'Variable supplémentaire et cos²', 'explanation' => 'Les points ne participent pas au calcul : on mesure seulement leur corrélation avec les axes. Le cos² d’un athlète est la part de sa distance au centre conservée sur le plan 1-2.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés par PCA.', 'effect_if_increased' => 'Conserve plus d’axes à examiner ; les premiers axes ne changent pas.', 'starting_value' => '5'],
                        ['name' => 'StandardScaler', 'role' => 'Centre et réduit chaque épreuve (écart-type calculé avec n, comme FactoMineR).', 'effect_if_increased' => 'Sans lui, les épreuves de grande amplitude (1500 m en secondes) domineraient les axes.', 'starting_value' => 'Toujours pour des unités différentes'],
                        ['name' => 'columns[:10]', 'role' => 'Choisit les variables actives, qui construisent les axes.', 'effect_if_increased' => 'Ajouter rang et points comme actives fausserait les axes, car ils résument déjà les épreuves.', 'starting_value' => 'Les dix épreuves'],
                        ['name' => 'head(4)', 'role' => 'Limite l’affichage aux quatre athlètes les mieux représentés.', 'effect_if_increased' => 'Affiche plus d’individus, sans changer le calcul.', 'starting_value' => '4'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
Valeurs propres (3 premiers axes) :
       eigenvalue percentage of variance cumulative percentage of variance
comp 1       3.27                  32.72                             32.72
comp 2       1.74                  17.37                             50.09
comp 3       1.40                  14.05                             64.14

Corrélations et contributions (%) des épreuves :
            cor.1 cor.2 ctr.1 ctr.2
100m        -0.77  0.19 18.34  2.02
110m.hurdle -0.75  0.23 17.02  3.01
Long.jump    0.74 -0.35 16.82  6.87
400m        -0.68  0.57 14.12 18.67
Shot.put     0.62  0.60 11.84 20.61
High.jump    0.57  0.35 10.00  7.06
Discus       0.55  0.61  9.33 21.16
Javeline     0.28  0.32  2.35  5.78
1500m       -0.06  0.47  0.10 12.95
Pole.vault   0.05 -0.18  0.08  1.87

Variables supplémentaires (corrélations) :
       Dim.1 Dim.2
Rank   -0.67  0.05
Points  0.96 -0.02

Athlètes les mieux représentés sur le plan 1-2 (cos2) :
    Casarsa     Warners BOURGUIGNON      Karpov
       0.93        0.90        0.86        0.85
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
data(decathlon, package = "FactoMineR")

# Dix épreuves actives ; rang et points en variables supplémentaires.
acp <- PCA(decathlon[, 1:12], scale.unit = TRUE, ncp = 5, quanti.sup = 11:12,
           graph = FALSE)

cat("Valeurs propres (3 premiers axes) :\n")
print(round(acp$eig[1:3, ], 2))
cat("\nCorrélations et contributions (%) des épreuves :\n")
tableau <- cbind(acp$var$cor[, 1:2], acp$var$contrib[, 1:2])
colnames(tableau) <- c("cor.1", "cor.2", "ctr.1", "ctr.2")
print(round(tableau[order(-tableau[, "ctr.1"]), ], 2))
cat("\nVariables supplémentaires (corrélations) :\n")
print(round(acp$quanti.sup$cor[, 1:2], 2))
cat("\nAthlètes les mieux représentés sur le plan 1-2 (cos2) :\n")
cos2_plan <- rowSums(acp$ind$cos2[, 1:2])
print(round(head(sort(cos2_plan, decreasing = TRUE), 4), 2))
R,
                    'explanations' => [
                        ['title' => 'Charger le package et les données', 'explanation' => 'decathlon contient les dix épreuves, le rang, le total de points et la compétition de 41 athlètes.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Lancer l’ACP avec des variables supplémentaires', 'explanation' => 'Les colonnes 11 et 12 (Rank, Points) sont déclarées supplémentaires : elles sont projetées après coup et servent à valider l’interprétation.', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Lire les valeurs propres', 'explanation' => 'eig donne pour chaque axe la valeur propre, le pourcentage d’inertie et le pourcentage cumulé.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Nommer les axes', 'explanation' => 'var$cor contient les corrélations épreuve-axe et var$contrib les contributions en %. Le tri par contribution à l’axe 1 fait apparaître les épreuves qui le construisent.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Confirmer avec les supplémentaires', 'explanation' => 'quanti.sup$cor donne la corrélation du rang et des points avec chaque axe, sans qu’ils aient influencé les axes.', 'line_start' => 14, 'line_end' => 15],
                        ['title' => 'Vérifier la qualité de représentation', 'explanation' => 'La somme des cos² sur les axes 1 et 2 mesure la qualité de représentation d’un athlète sur le plan ; les plus proches de 1 sont commentables.', 'line_start' => 16, 'line_end' => 18],
                    ],
                    'parameters' => [
                        ['name' => 'scale.unit', 'role' => 'Standardise chaque épreuve (ACP normée).', 'effect_if_increased' => 'FALSE ferait une ACP sur les covariances, dominée par les épreuves de grande variance.', 'starting_value' => 'TRUE'],
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés dans les résultats.', 'effect_if_increased' => 'Garde plus d’axes dans ind, var et quanti.sup ; les valeurs propres sont toujours toutes calculées.', 'starting_value' => '5'],
                        ['name' => 'quanti.sup', 'role' => 'Indices des variables quantitatives supplémentaires.', 'effect_if_increased' => 'Une variable déclarée supplémentaire n’influence pas les axes ; la retirer de cette liste la rendrait active.', 'starting_value' => '11:12 (Rank, Points)'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut.', 'effect_if_increased' => 'TRUE ouvre le cercle des corrélations et le plan des individus ; FALSE convient aux scripts.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'acp-individus-supplementaires',
            'title' => 'ACP : individus et variables supplémentaires',
            'level' => 'intermediaire',
            'summary' => 'Projeter de nouveaux individus et des variables d’illustration sur les axes d’une ACP sans modifier ces axes.',
            'principle' => 'Dans une ACP, les éléments actifs construisent les axes. Un élément supplémentaire (ou illustratif) est seulement projeté sur ces axes déjà calculés : il n’influence ni les valeurs propres ni les directions. On place ainsi en supplémentaire des individus d’un autre groupe, de nouvelles observations, ou une variable que l’on veut expliquer sans qu’elle oriente l’analyse. Pour les individus, la projection réutilise les moyennes et écarts-types des actifs. En Python, cela revient exactement à faire fit sur les actifs puis transform sur les nouveaux individus.',
            'when_to_use' => [
                'Vous voulez construire les axes sur un groupe de référence et y situer un autre groupe (autre compétition, autre année).',
                'Vous disposez d’une variable résultat (score, rang) qui ne doit pas orienter l’analyse mais aider à l’interpréter.',
                'Vous devez positionner de nouvelles observations sur une carte déjà publiée, sans la recalculer.',
            ],
            'when_to_avoid' => [
                'Les individus supplémentaires proviennent d’une population très différente : leur projection sera mal représentée (cos² faible).',
                'Le groupe actif est trop petit pour fournir des axes stables.',
                'Vous recalculez la standardisation sur les individus supplémentaires : ils ne seraient plus comparables aux actifs.',
            ],
            'result_reading' => 'Les axes sont construits sur les 28 athlètes des Jeux olympiques : 35,45 % de l’inertie sur l’axe 1 et 19,70 % sur l’axe 2. Les 13 athlètes du Decastar sont ensuite projetés. SEBRLE, au Decastar, est en 0,45 sur l’axe 1, alors que le même athlète aux Jeux (Sebrle) est en 3,71 : sa performance a été bien meilleure aux Jeux. Il en va de même pour CLAY (0,81 contre 3,67) et KARPOV (0,91 contre 4,28). Les cos² sur le plan sont faibles pour ces supplémentaires (0,07 à 0,21 pour les quatre premiers) : leur position doit être commentée avec prudence ; YURKOV (cos² = 0,53, coordonnée 2,22 sur l’axe 2) est le mieux représenté. Les variables supplémentaires confirment que l’axe 1 mesure la performance : Points r = 0,97 et rang r = −0,92 ; aucune n’est liée à l’axe 2. En Python, l’axe 1 est inversé (SEBRLE en −0,45, points r = −0,97) : le signe d’un axe est arbitraire et peut changer entre logiciels.',
            'report_sentence' => 'Les axes ont été construits sur les 28 athlètes des Jeux olympiques (plan 1-2 : 35,45 % et 19,70 % de l’inertie), puis les 13 athlètes du Decastar ont été projetés en individus supplémentaires. Le premier axe, corrélé au total de points (r = 0,97, variable supplémentaire), place les athlètes présents aux deux compétitions nettement plus haut aux Jeux (Sebrle : 3,71 contre 0,45 au Decastar) ; la qualité de représentation des supplémentaires reste modeste (cos² de 0,07 à 0,53).',
            'common_errors' => [
                'Refaire l’ACP sur tous les individus réunis, ce qui modifie les axes au lieu de seulement projeter.',
                'Standardiser les individus supplémentaires avec leurs propres moyennes et écarts-types (fit_transform au lieu de transform).',
                'Commenter un individu supplémentaire sans vérifier son cos², souvent plus faible que celui des actifs.',
                'Déclarer active une variable résultat (score, rang) qui résume déjà les autres et attire alors un axe.',
            ],
            'program_part' => $partie,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-reduction-dimension', 'etape-explorer', 'etape-interpreter', 'outil-scikit-learn', 'outil-prince', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'prince', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Pourcentage de variance : [35.45 19.7 ]
         Dim.1  Dim.2  cos2.plan
athlete
Sebrle   -0.45   0.77       0.13
Clay     -0.81   0.45       0.07
Karpov   -0.91   0.63       0.10
Bernard   0.79  -1.06       0.21
Yurkov    0.92   2.22       0.53
Actifs pour comparaison :
         Dim.1  Dim.2
athlete
Sebrle   -3.71   1.53
Clay     -3.67   0.87
Karpov   -4.28   0.42
rank [0.92 0.04]
points [-0.97  0.  ]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from prince.datasets import load_decathlon
from sklearn.decomposition import PCA
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = load_decathlon()
epreuves = donnees.columns[:10]
actifs = donnees.loc["OlympicG"]  # 28 athlètes qui construisent les axes.
supplementaires = donnees.loc["Decastar"]  # 13 athlètes seulement projetés.

modele = make_pipeline(StandardScaler(), PCA(n_components=2))
coord_actifs = modele.fit_transform(actifs[epreuves])  # fit : uniquement sur les actifs.
coord_sup = modele.transform(supplementaires[epreuves])  # transform : moyennes et axes réutilisés.

print("Pourcentage de variance :", (100 * modele[-1].explained_variance_ratio_).round(2))
X_sup = modele[0].transform(supplementaires[epreuves])  # Données réduites avec les paramètres des actifs.
cos2 = (coord_sup ** 2).sum(axis=1) / (X_sup ** 2).sum(axis=1)
sup = pd.DataFrame(coord_sup, index=supplementaires.index, columns=["Dim.1", "Dim.2"])
sup["cos2.plan"] = cos2
print(sup.head(5).round(2))
print("Actifs pour comparaison :")
print(pd.DataFrame(coord_actifs, index=actifs.index, columns=["Dim.1", "Dim.2"]).head(3).round(2))
for variable in ["rank", "points"]:  # Variables quantitatives supplémentaires.
    r = [np.corrcoef(actifs[variable], coord_actifs[:, k])[0, 1] for k in range(2)]
    print(variable, np.round(r, 2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince fournit le jeu decathlon de FactoMineR ; make_pipeline enchaîne standardisation et ACP pour que les deux soient appliquées de la même façon aux nouveaux individus.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Séparer actifs et supplémentaires', 'explanation' => 'L’index du jeu commence par la compétition : loc sélectionne les 28 athlètes des Jeux (actifs) et les 13 du Decastar (supplémentaires).', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Ajuster puis projeter', 'explanation' => 'fit_transform calcule moyennes, écarts-types et axes sur les actifs seulement ; transform applique ces mêmes paramètres aux supplémentaires, sans rien recalculer.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Qualité de représentation des supplémentaires', 'explanation' => 'Le cos² compare la partie de la distance au centre conservée sur le plan à la distance totale, calculée sur les données réduites avec les paramètres des actifs.', 'line_start' => 17, 'line_end' => 22],
                        ['title' => 'Comparer avec les actifs', 'explanation' => 'Les trois premiers actifs sont les mêmes athlètes que les trois premiers supplémentaires : la comparaison montre l’écart de performance entre les deux compétitions.', 'line_start' => 23, 'line_end' => 24],
                        ['title' => 'Variables supplémentaires', 'explanation' => 'Le rang et les points ne sont pas dans le modèle : leur corrélation avec les coordonnées des actifs sert uniquement à interpréter les axes.', 'line_start' => 25, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'fit / transform', 'role' => 'fit apprend la standardisation et les axes ; transform projette sans réapprendre.', 'effect_if_increased' => 'Appeler fit sur les supplémentaires les rendrait actifs et changerait les axes.', 'starting_value' => 'fit sur les actifs, transform sur les autres'],
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Plus d’axes ; le cos² sur le plan 1-2 reste calculé avec les deux premiers.', 'starting_value' => '2'],
                        ['name' => 'StandardScaler', 'role' => 'Centre et réduit avec les moyennes et écarts-types des actifs.', 'effect_if_increased' => 'Sans standardisation, le 1500 m (en secondes) dominerait l’axe 1.', 'starting_value' => 'Dans le pipeline'],
                        ['name' => 'make_pipeline', 'role' => 'Enchaîne les étapes pour appliquer la même préparation à tous les individus.', 'effect_if_increased' => 'Évite d’oublier la standardisation lors de la projection.', 'starting_value' => 'StandardScaler puis PCA'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
Pourcentage de variance (28 athlètes actifs) :
comp 1 comp 2
 35.45  19.70

Athlètes supplémentaires : coordonnées et cos2 sur le plan 1-2
        Dim.1 Dim.2 cos2.plan
SEBRLE   0.45  0.77      0.13
CLAY     0.81  0.45      0.07
KARPOV   0.91  0.63      0.10
BERNARD -0.79 -1.06      0.21
YURKOV  -0.92  2.22      0.53

Athlètes actifs pour comparaison :
       Dim.1 Dim.2
Sebrle  3.71  1.53
Clay    3.67  0.87
Karpov  4.28  0.42

Variables supplémentaires (corrélations) :
       Dim.1 Dim.2
Rank   -0.92  0.04
Points  0.97  0.00
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
data(decathlon, package = "FactoMineR")

# Les 13 athlètes du Decastar (lignes 1 à 13) sont projetés sans participer aux axes.
acp <- PCA(decathlon[, 1:12], scale.unit = TRUE, ncp = 2,
           ind.sup = 1:13, quanti.sup = 11:12, graph = FALSE)

cat("Pourcentage de variance (28 athlètes actifs) :\n")
print(round(acp$eig[1:2, 2], 2))
cat("\nAthlètes supplémentaires : coordonnées et cos2 sur le plan 1-2\n")
sup <- cbind(acp$ind.sup$coord, cos2.plan = rowSums(acp$ind.sup$cos2))
print(round(head(sup, 5), 2))
cat("\nAthlètes actifs pour comparaison :\n")
print(round(head(acp$ind$coord, 3), 2))
cat("\nVariables supplémentaires (corrélations) :\n")
print(round(acp$quanti.sup$cor, 2))
R,
                    'explanations' => [
                        ['title' => 'Charger le package et les données', 'explanation' => 'Les 13 premières lignes de decathlon sont les athlètes du Decastar, les 28 suivantes ceux des Jeux olympiques.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Déclarer les éléments supplémentaires', 'explanation' => 'ind.sup retire les lignes 1 à 13 du calcul des axes ; quanti.sup fait de même pour Rank et Points. Ils sont tous projetés après coup.', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Inertie des axes actifs', 'explanation' => 'Les pourcentages ne concernent que les 28 athlètes actifs ; ils diffèrent donc de l’ACP sur les 41 athlètes.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Coordonnées et cos² des supplémentaires', 'explanation' => 'ind.sup$coord donne leur position sur les axes et ind.sup$cos2 leur qualité de représentation ; la somme sur les deux axes donne la qualité sur le plan.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Comparer avec les actifs', 'explanation' => 'ind$coord contient les coordonnées des actifs, dont Sebrle, Clay et Karpov aux Jeux.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Corrélations des variables supplémentaires', 'explanation' => 'quanti.sup$cor indique à quel point le rang et les points suivent chaque axe.', 'line_start' => 15, 'line_end' => 16],
                    ],
                    'parameters' => [
                        ['name' => 'ind.sup', 'role' => 'Indices des individus supplémentaires, projetés sans construire les axes.', 'effect_if_increased' => 'Plus d’individus en supplémentaire laisse moins d’actifs, donc des axes moins stables.', 'starting_value' => '1:13 (Decastar)'],
                        ['name' => 'quanti.sup', 'role' => 'Indices des variables quantitatives supplémentaires.', 'effect_if_increased' => 'Ces variables n’influencent pas les axes ; leurs corrélations sont calculées sur les actifs.', 'starting_value' => '11:12 (Rank, Points)'],
                        ['name' => 'scale.unit', 'role' => 'Standardise les épreuves avec les moyennes et écarts-types des actifs.', 'effect_if_increased' => 'FALSE laisserait les épreuves de grande variance dominer.', 'starting_value' => 'TRUE'],
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés.', 'effect_if_increased' => 'Plus d’axes dans les sorties ; le cos² sommé porte alors sur plus de dimensions.', 'starting_value' => '2'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut.', 'effect_if_increased' => 'TRUE dessine les supplémentaires dans une autre couleur ; FALSE pour un script.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'afc',
            'title' => 'AFC : analyse factorielle des correspondances',
            'level' => 'intermediaire',
            'summary' => 'Représenter sur un même plan les lignes et les colonnes d’un tableau de contingence pour visualiser leurs attractions.',
            'principle' => 'L’analyse factorielle des correspondances (AFC) s’applique à un tableau de contingence qui croise deux variables qualitatives. Elle compare des profils : un profil-ligne est la répartition, en pourcentage, d’une ligne entre les colonnes. La distance entre profils est la distance du khi-deux, qui donne plus de poids aux colonnes rares. L’inertie totale vaut le khi-deux divisé par l’effectif : l’AFC décompose donc l’écart à l’indépendance en axes. Lignes et colonnes sont représentées simultanément : une ligne et une colonne proches et loin du centre s’attirent (elles sont associées plus souvent qu’attendu).',
            'when_to_use' => [
                'Vous avez un tableau croisé de deux variables qualitatives avec plusieurs modalités chacune.',
                'Un test du khi-deux a montré une dépendance et vous voulez voir quelles modalités s’associent.',
                'Vous voulez une carte lisible d’un tableau trop grand pour être lu case par case.',
            ],
            'when_to_avoid' => [
                'Le tableau ne contient pas des effectifs (moyennes, pourcentages déjà calculés, valeurs négatives).',
                'Les variables sont indépendantes (khi-deux non significatif) : les axes ne décriraient que du bruit.',
                'Vous avez plus de deux variables qualitatives à analyser ensemble : utilisez l’ACM.',
            ],
            'result_reading' => 'Le tableau croise la couleur des cheveux et celle des yeux de 592 étudiants. Le khi-deux vaut 138,3 (9 degrés de liberté, p = 2,33e-25) : les deux variables sont liées. Les profils-lignes montrent déjà l’essentiel : 74,0 % des blonds ont les yeux bleus et 63,0 % des personnes aux cheveux noirs ont les yeux marron. L’inertie totale (0,209 + 0,022 + 0,003 ≈ 0,234, soit 138,3 / 592) est presque entièrement portée par l’axe 1 (89,37 %) ; le plan résume 98,89 %. Sur l’axe 1, Blond (coordonnée −0,84, contribution 71,70 %) est proche des yeux bleus (−0,55) et s’oppose à Black (0,50, contribution 22,25 %) proche des yeux marron (0,49) : l’axe 1 oppose « clair » à « foncé ». Red est mal représenté sur l’axe 1 (cos² = 0,13) ; il se place sur l’axe 2 (0,32) avec les yeux verts (0,34). En Python, l’axe 1 est inversé (Blond en 0,84) : seul le sens relatif compte.',
            'report_sentence' => 'La couleur des cheveux et celle des yeux sont liées (khi-deux = 138,3 ; ddl = 9 ; p < 0,001). L’AFC résume 89,37 % de l’inertie sur le premier axe, qui oppose les cheveux blonds associés aux yeux bleus (74,0 % des blonds ; 71,70 % de la contribution à l’axe) aux cheveux noirs associés aux yeux marron (63,0 %). Le second axe (9,51 %) isole l’association des cheveux roux et des yeux verts.',
            'common_errors' => [
                'Interpréter la distance entre un point-ligne et un point-colonne comme une distance exacte : seule la direction depuis le centre et l’éloignement au centre s’interprètent.',
                'Lancer l’AFC sur un tableau de pourcentages ou de moyennes au lieu d’effectifs.',
                'Oublier de vérifier la dépendance (test du khi-deux) et la taille des effectifs attendus.',
                'Commenter une modalité mal représentée (cos² faible) sur un axe.',
                'Laisser des modalités à très faible effectif, qui peuvent attirer un axe à elles seules.',
            ],
            'program_part' => $partie,
            'visualization' => 'correspondence',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-reduction-dimension', 'etape-explorer', 'etape-interpreter', 'outil-prince', 'outil-scipy', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-prince',
                    'language' => 'python',
                    'libraries' => ['pandas', 'prince', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'prince 0.23.1', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'prince 0.23.1', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Khi-deux = 138.3 ; ddl = 9 ; p = 2.33e-25
Profils-lignes (%) :
       Brown  Blue  Hazel  Green
Black   63.0  18.5   13.9    4.6
Brown   41.6  29.4   18.9   10.1
Red     36.6  23.9   19.7   19.7
Blond    5.5  74.0    7.9   12.6
          eigenvalue % of variance % of variance (cumulative)
component
0              0.209        89.37%                     89.37%
1              0.022         9.51%                     98.89%
          0     1  ctr.1 (%)  cos2.1
Black -0.50 -0.21      22.25    0.84
Brown -0.15  0.03       5.09    0.86
Red   -0.13  0.32       0.96    0.13
Blond  0.84 -0.07      71.70    0.99
          0     1
Brown -0.49 -0.09
Blue   0.55 -0.08
Hazel -0.21  0.17
Green  0.16  0.34
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import prince
from scipy.stats import chi2_contingency

tableau = pd.DataFrame(  # HairEyeColor de R, hommes et femmes réunis.
    [[68, 20, 15, 5], [119, 84, 54, 29], [26, 17, 14, 14], [7, 94, 10, 16]],
    index=["Black", "Brown", "Red", "Blond"], columns=["Brown", "Blue", "Hazel", "Green"],
)
khi2, p, ddl, _ = chi2_contingency(tableau)
print(f"Khi-deux = {khi2:.1f} ; ddl = {ddl} ; p = {p:.3g}")
print("Profils-lignes (%) :")
print((100 * tableau.div(tableau.sum(axis=1), axis=0)).round(1))

afc = prince.CA(n_components=2).fit(tableau)
print(afc.eigenvalues_summary)
lignes = afc.row_coordinates(tableau)
lignes["ctr.1 (%)"] = 100 * afc.row_contributions_.iloc[:, 0]
lignes["cos2.1"] = afc.row_cosine_similarities(tableau).iloc[:, 0]
print(lignes.round(2))
print(afc.column_coordinates(tableau).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince réalise l’AFC ; chi2_contingency de SciPy teste l’indépendance des deux variables.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Recopier le tableau de contingence', 'explanation' => 'Ce sont les effectifs de HairEyeColor (R) en additionnant hommes et femmes : couleur des cheveux en lignes, couleur des yeux en colonnes.', 'line_start' => 5, 'line_end' => 8],
                        ['title' => 'Tester puis lire les profils', 'explanation' => 'Le khi-deux vérifie qu’il existe une liaison à décrire. Les profils-lignes divisent chaque ligne par son total : ce sont eux que l’AFC compare.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Calculer l’AFC', 'explanation' => 'fit décompose l’écart à l’indépendance ; eigenvalues_summary donne valeurs propres et pourcentages d’inertie.', 'line_start' => 14, 'line_end' => 15],
                        ['title' => 'Lire les lignes', 'explanation' => 'row_coordinates place les couleurs de cheveux ; row_contributions_ (en proportion, multipliée par 100) et row_cosine_similarities (cos²) indiquent qui construit l’axe 1 et qui y est bien représenté.', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'Lire les colonnes', 'explanation' => 'column_coordinates place les couleurs d’yeux sur les mêmes axes : c’est la représentation simultanée.', 'line_start' => 20, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Au plus min(lignes, colonnes) − 1 = 3 axes ici ; les suivants portent peu d’inertie.', 'starting_value' => '2'],
                        ['name' => 'chi2_contingency', 'role' => 'Teste l’indépendance et renvoie statistique, p-valeur, degrés de liberté et effectifs attendus.', 'effect_if_increased' => 'La correction de continuité ne s’applique qu’aux tableaux 2 × 2 ; elle n’intervient pas ici.', 'starting_value' => 'Avant toute AFC'],
                        ['name' => 'div(..., axis=0)', 'role' => 'Divise chaque ligne par son total pour obtenir les profils-lignes.', 'effect_if_increased' => 'Diviser par les totaux de colonnes donnerait les profils-colonnes.', 'starting_value' => 'axis=0 avec les sommes de lignes'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
       Eye
Hair    Brown Blue Hazel Green
  Black    68   20    15     5
  Brown   119   84    54    29
  Red      26   17    14    14
  Blond     7   94    10    16

Khi-deux = 138.3 ; p = 2.33e-25
Profils-lignes (%) :
       Eye
Hair    Brown Blue Hazel Green
  Black  63.0 18.5  13.9   4.6
  Brown  41.6 29.4  18.9  10.1
  Red    36.6 23.9  19.7  19.7
  Blond   5.5 74.0   7.9  12.6

Valeurs propres :
      eigenvalue percentage of variance cumulative percentage of variance
dim 1      0.209                 89.373                            89.373
dim 2      0.022                  9.515                            98.888
dim 3      0.003                  1.112                           100.000

Cheveux : coordonnées, contributions (%) et cos2 sur l'axe 1
      Dim 1 Dim 2 ctr.1 cos2.1
Black  0.50 -0.21 22.25   0.84
Brown  0.15  0.03  5.09   0.86
Red    0.13  0.32  0.96   0.13
Blond -0.84 -0.07 71.70   0.99

Yeux : coordonnées
      Dim 1 Dim 2
Brown  0.49 -0.09
Blue  -0.55 -0.08
Hazel  0.21  0.17
Green -0.16  0.34
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))

tableau <- apply(HairEyeColor, c(1, 2), sum) # Cheveux x yeux, hommes et femmes réunis.
print(tableau)
test <- chisq.test(tableau)
cat("\nKhi-deux =", round(test$statistic, 1), "; p =", signif(test$p.value, 3), "\n")
cat("Profils-lignes (%) :\n")
print(round(100 * prop.table(tableau, 1), 1))

afc <- CA(tableau, ncp = 2, graph = FALSE)
cat("\nValeurs propres :\n")
print(round(afc$eig, 3))
cat("\nCheveux : coordonnées, contributions (%) et cos2 sur l'axe 1\n")
print(round(cbind(afc$row$coord, ctr.1 = afc$row$contrib[, 1], cos2.1 = afc$row$cos2[, 1]), 2))
cat("\nYeux : coordonnées\n")
print(round(afc$col$coord, 2))
R,
                    'explanations' => [
                        ['title' => 'Charger FactoMineR', 'explanation' => 'FactoMineR fournit la fonction CA ; HairEyeColor est un tableau à trois dimensions intégré à R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Construire le tableau de contingence', 'explanation' => 'apply additionne sur le sexe et conserve les dimensions 1 (cheveux) et 2 (yeux).', 'line_start' => 3, 'line_end' => 4],
                        ['title' => 'Tester puis calculer les profils', 'explanation' => 'chisq.test mesure l’écart à l’indépendance ; prop.table avec la marge 1 donne les profils-lignes.', 'line_start' => 5, 'line_end' => 8],
                        ['title' => 'Calculer l’AFC', 'explanation' => 'CA décompose l’inertie (khi-deux / effectif) ; eig donne valeurs propres et pourcentages.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Lire lignes et colonnes', 'explanation' => 'row$coord, row$contrib et row$cos2 décrivent les couleurs de cheveux ; col$coord place les couleurs d’yeux sur les mêmes axes.', 'line_start' => 13, 'line_end' => 16],
                    ],
                    'parameters' => [
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés dans les résultats.', 'effect_if_increased' => 'Au plus 3 axes pour un tableau 4 × 4 ; eig contient toujours tous les axes.', 'starting_value' => '2'],
                        ['name' => 'graph', 'role' => 'Affiche ou non la représentation simultanée.', 'effect_if_increased' => 'TRUE dessine lignes et colonnes sur le plan ; FALSE pour un script.', 'starting_value' => 'FALSE'],
                        ['name' => 'c(1, 2) dans apply', 'role' => 'Dimensions conservées lors de la somme.', 'effect_if_increased' => 'Garder la dimension 3 (sexe) donnerait un tableau à trois entrées, non utilisable par CA.', 'starting_value' => 'c(1, 2)'],
                        ['name' => 'prop.table(…, 1)', 'role' => 'Calcule les proportions par ligne.', 'effect_if_increased' => 'La marge 2 donnerait les profils-colonnes.', 'starting_value' => '1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'acm',
            'title' => 'ACM : analyse des correspondances multiples',
            'level' => 'avance',
            'summary' => 'Résumer un ensemble de variables qualitatives (questionnaire, symptômes) en axes, à partir du tableau disjonctif complet.',
            'principle' => 'L’analyse des correspondances multiples (ACM) généralise l’AFC à plusieurs variables qualitatives. Chaque variable est transformée en autant de colonnes 0/1 qu’elle a de modalités : c’est le tableau disjonctif complet. Deux individus sont proches s’ils partagent beaucoup de modalités ; une modalité est d’autant plus éloignée du centre qu’elle est rare. On nomme les axes avec les contributions des modalités et le rapport de corrélation (eta²) des variables. Les modalités très rares peuvent capter un axe entier : il faut les repérer avant l’analyse et, si besoin, les regrouper. Les pourcentages d’inertie d’une ACM sont naturellement faibles et ne se comparent pas à ceux d’une ACP.',
            'when_to_use' => [
                'Vous analysez un questionnaire ou une grille de caractéristiques entièrement qualitatives.',
                'Vous voulez repérer des profils de réponses et les modalités qui vont ensemble.',
                'Vous souhaitez ensuite classer les individus (CAH) à partir de coordonnées numériques.',
            ],
            'when_to_avoid' => [
                'Certaines modalités ne concernent qu’une poignée d’individus et n’ont pas été regroupées.',
                'Vos variables sont surtout quantitatives : préférez l’ACP, ou l’AFDM pour un mélange.',
                'Vous avez seulement deux variables qualitatives : l’AFC du tableau croisé est plus directe.',
            ],
            'result_reading' => 'Le jeu poison décrit 55 enfants après un repas scolaire. Les 11 variables actives (5 symptômes, 6 aliments) donnent un tableau disjonctif de 55 lignes × 22 colonnes. Plusieurs modalités sont rares : un seul enfant n’a pas mangé de poisson, 3 pas de pommes de terre, 4 pas de glace, 5 pas de courgettes. L’axe 1 résume 33,52 % de l’inertie (valeur propre 0,335) et l’axe 2 12,91 %. Avec 22 modalités, la contribution moyenne est 100 / 22 ≈ 4,5 % : l’axe 1 est construit par l’absence de douleurs abdominales (15,42 %), de diarrhée (13,80 %) et de fièvre (13,54 %) ; les eta² confirment (Abdominals 0,85, Diarrhae 0,80, Fever 0,78). C’est un axe « malade / non malade » : la variable supplémentaire Sick_n est en 1,41 et Sick_y en −0,63, et le délai avant symptômes (Time) a une corrélation de −0,84 avec l’axe. L’axe 2 est dominé par deux modalités rares, Courg_n (28,57 %) et Potato_n (26,34 %) : il décrit surtout quelques enfants et ne doit pas être surinterprété. En Python, l’axe 2 est de signe inversé (Sick_n en 0,06 au lieu de −0,06).',
            'report_sentence' => 'L’ACM des 11 variables qualitatives (55 enfants, 22 modalités) résume 33,52 % de l’inertie sur l’axe 1 et 12,91 % sur l’axe 2. Le premier axe oppose les enfants sans symptômes (absence de douleurs abdominales : 15,42 % de contribution ; de diarrhée : 13,80 % ; de fièvre : 13,54 %) aux enfants malades ; la modalité supplémentaire « non malade » y est en 1,41. Le second axe est dominé par des modalités rares (Courg_n : 28,57 % ; Potato_n : 26,34 %) et n’est pas interprété.',
            'common_errors' => [
                'Laisser des modalités à très faible effectif (ici 1 à 5 enfants) qui captent un axe à elles seules.',
                'Juger l’ACM sur ses pourcentages d’inertie, mécaniquement faibles, comme on le ferait pour une ACP.',
                'Mettre en variables actives la variable que l’on cherche à expliquer (ici Sick) au lieu de la projeter en supplémentaire.',
                'Interpréter la proximité de deux modalités d’une même variable : elles s’excluent toujours.',
                'Coder des variables qualitatives par des nombres et les traiter comme quantitatives.',
            ],
            'program_part' => $partie,
            'visualization' => 'correspondence',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-reduction-dimension', 'etape-explorer', 'etape-interpreter', 'outil-prince', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-prince',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'prince'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1'],
                    'sample_output' => <<<'OUTPUT'
Modalité la plus rare par variable :
Nausea        12
Vomiting      22
Abdominals    18
Fever         20
Diarrhae      20
Potato         3
Fish           1
Mayo          10
Courgette      5
Cheese         7
Icecream       4
Tableau disjonctif : (55, 22)
          eigenvalue % of variance % of variance (cumulative)
component
0              0.335        33.52%                     33.52%
1              0.129        12.91%                     46.44%
Contributions (%) à l'axe 1 :
Abdominals__Abdo_n      15.42
Diarrhae__Diarrhea_n    13.80
Fever__Fever_n          13.54
Mayo__Mayo_n             8.50
Contributions (%) à l'axe 2 :
Courgette__Courg_n      28.57
Potato__Potato_n        26.34
Vomiting__Vomit_y       10.61
Icecream__Icecream_n     9.20
Sick_n [1.41, 0.06]
Sick_y [-0.63, -0.03]
Corrélation de Time avec l'axe 1 : -0.84
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import prince
from prince.datasets import load_poison

poison = load_poison().droplevel(0, axis=1)  # Jeu poison de FactoMineR, fourni avec prince.
actives = poison.loc[:, "Nausea":"Icecream"]  # Symptômes et aliments : 11 variables.
print("Modalité la plus rare par variable :")
print(actives.apply(lambda v: v.value_counts().min()).to_string())
disjonctif = pd.get_dummies(actives)
print("Tableau disjonctif :", disjonctif.shape)

acm = prince.MCA(n_components=2, one_hot=True).fit(actives)
print(acm.eigenvalues_summary)
contrib = acm.column_contributions_
for axe in [0, 1]:  # Les quatre modalités les plus contributives par axe.
    print(f"Contributions (%) à l'axe {axe + 1} :")
    print((100 * contrib[axe]).sort_values(ascending=False).head(4).round(2).to_string())
coord = acm.row_coordinates(actives)
for groupe, lignes in poison.groupby("Sick").groups.items():  # Modalité supplémentaire = barycentre.
    print(groupe, (coord.loc[lignes].mean() / np.sqrt(acm.eigenvalues_)).round(2).tolist())
print("Corrélation de Time avec l'axe 1 :", round(np.corrcoef(poison["Time"], coord[0])[0, 1], 2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince réalise l’ACM et fournit le jeu poison de FactoMineR, identique à celui de R.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Repérer les modalités rares', 'explanation' => 'droplevel retire le niveau de regroupement des colonnes. Les variables actives vont de Nausea à Icecream ; value_counts().min() donne l’effectif de la modalité la plus rare. get_dummies montre la taille du tableau disjonctif.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Calculer l’ACM', 'explanation' => 'one_hot=True construit le tableau disjonctif à partir des colonnes qualitatives ; eigenvalues_summary donne l’inertie des axes.', 'line_start' => 13, 'line_end' => 14],
                        ['title' => 'Nommer les axes', 'explanation' => 'column_contributions_ donne la contribution de chaque modalité (en proportion, multipliée par 100) ; les quatre plus fortes par axe suffisent pour nommer l’axe.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Projeter des variables supplémentaires', 'explanation' => 'Une modalité supplémentaire se place au barycentre des individus qui la possèdent, divisé par la racine de la valeur propre : c’est le calcul de quali.sup dans FactoMineR. Pour Time, on calcule une simple corrélation avec l’axe 1.', 'line_start' => 19, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Plus d’axes, chacun portant une part d’inertie de plus en plus faible.', 'starting_value' => '2'],
                        ['name' => 'one_hot', 'role' => 'Indique à prince de construire lui-même le tableau disjonctif.', 'effect_if_increased' => 'False suppose que vous fournissez déjà des colonnes 0/1.', 'starting_value' => 'True'],
                        ['name' => 'loc[:, "Nausea":"Icecream"]', 'role' => 'Sélectionne les variables actives.', 'effect_if_increased' => 'Ajouter Sick en active ferait construire les axes par la variable à expliquer.', 'starting_value' => 'Symptômes et aliments'],
                        ['name' => 'head(4)', 'role' => 'Nombre de modalités affichées par axe.', 'effect_if_increased' => 'Affiche plus de modalités, sans changer le calcul.', 'starting_value' => '4'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
Effectif de la modalité la plus rare par variable :
    Nausea   Vomiting Abdominals      Fever   Diarrhae     Potato       Fish
        12         22         18         20         20          3          1
      Mayo  Courgette     Cheese   Icecream
        10          5          7          4
Tableau disjonctif : 55 lignes x 22 colonnes

Valeurs propres :
      eigenvalue percentage of variance cumulative percentage of variance
dim 1      0.335                 33.523                            33.523
dim 2      0.129                 12.914                            46.437
dim 3      0.107                 10.735                            57.172

Contributions (%) à l'axe 1 :
    Abdo_n Diarrhea_n    Fever_n     Mayo_n
     15.42      13.80      13.54       8.50

Contributions (%) à l'axe 2 :
   Courg_n   Potato_n    Vomit_y Icecream_n
     28.57      26.34      10.61       9.20

Rapports de corrélation (eta2) :
           Dim 1 Dim 2
Abdominals  0.85  0.00
Diarrhae    0.80  0.00
Fever       0.78  0.02

Variables supplémentaires :
       Dim 1 Dim 2
Sick_n  1.41 -0.06
Sick_y -0.63  0.03
     Dim 1 Dim 2
Age  -0.01 -0.02
Time -0.84 -0.04
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
data(poison, package = "FactoMineR")

actives <- 5:15 # Symptômes et aliments : 11 variables qualitatives actives.
cat("Effectif de la modalité la plus rare par variable :\n")
print(sapply(poison[, actives], function(v) min(table(v))))
disjonctif <- tab.disjonctif(poison[, actives])
cat("Tableau disjonctif :", nrow(disjonctif), "lignes x", ncol(disjonctif), "colonnes\n")

acm <- MCA(poison, quanti.sup = 1:2, quali.sup = 3:4, ncp = 2, graph = FALSE)
cat("\nValeurs propres :\n")
print(round(head(acm$eig, 3), 3))
for (axe in 1:2) { # Les quatre modalités les plus contributives par axe.
  cat("\nContributions (%) à l'axe", axe, ":\n")
  print(round(head(sort(acm$var$contrib[, axe], decreasing = TRUE), 4), 2))
}
cat("\nRapports de corrélation (eta2) :\n")
print(round(head(acm$var$eta2[order(-acm$var$eta2[, 1]), ], 3), 2))
cat("\nVariables supplémentaires :\n")
print(round(acm$quali.sup$coord[c("Sick_n", "Sick_y"), ], 2))
print(round(acm$quanti.sup$coord, 2))
R,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'poison contient 2 variables quantitatives (Age, Time) et 13 qualitatives pour 55 enfants.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Inspecter les modalités et le tableau disjonctif', 'explanation' => 'Le plus petit effectif de chaque variable signale les modalités rares ; tab.disjonctif construit le tableau 0/1 que l’ACM analyse.', 'line_start' => 4, 'line_end' => 8],
                        ['title' => 'Lancer l’ACM', 'explanation' => 'Age et Time sont des quantitatives supplémentaires ; Sick et Sex des qualitatives supplémentaires. Les colonnes 5 à 15 restent actives.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Contributions des modalités', 'explanation' => 'var$contrib donne la contribution (%) de chaque modalité ; les quatre plus fortes par axe sont affichées.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Liaison des variables aux axes', 'explanation' => 'var$eta2 est le rapport de corrélation entre chaque variable et un axe, entre 0 et 1 : c’est l’équivalent du r² de l’ACP pour une variable qualitative.', 'line_start' => 17, 'line_end' => 18],
                        ['title' => 'Variables supplémentaires', 'explanation' => 'quali.sup$coord place les modalités Sick_n et Sick_y ; quanti.sup$coord donne la corrélation de Age et Time avec les axes.', 'line_start' => 19, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'quanti.sup', 'role' => 'Variables quantitatives supplémentaires.', 'effect_if_increased' => 'Elles ne construisent pas les axes ; MCA renverrait une erreur si elles étaient actives.', 'starting_value' => '1:2 (Age, Time)'],
                        ['name' => 'quali.sup', 'role' => 'Variables qualitatives supplémentaires.', 'effect_if_increased' => 'Déclarer Sick active ferait dépendre les axes de la variable à expliquer.', 'starting_value' => '3:4 (Sick, Sex)'],
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés.', 'effect_if_increased' => 'Garde plus d’axes, utile avant une classification.', 'starting_value' => '2'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut.', 'effect_if_increased' => 'TRUE dessine individus et modalités ; FALSE pour un script.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'afdm',
            'title' => 'AFDM : analyse factorielle de données mixtes',
            'level' => 'avance',
            'summary' => 'Réduire la dimension d’un tableau qui mélange variables quantitatives et qualitatives en leur donnant un poids équilibré.',
            'principle' => 'L’analyse factorielle de données mixtes (AFDM) combine l’ACP et l’ACM. Les variables quantitatives sont centrées-réduites comme dans une ACP normée ; les variables qualitatives sont codées en tableau disjonctif et pondérées comme dans une ACM. Ce double traitement donne à chaque variable, quel que soit son type, une influence comparable sur les axes. La liaison d’une variable avec un axe se lit avec un même indicateur : le r² (corrélation au carré) pour une quantitative, le rapport de corrélation eta² pour une qualitative. On nomme ainsi les axes en mélangeant les deux types de variables.',
            'when_to_use' => [
                'Votre tableau contient à la fois des mesures numériques et des catégories (âge, sexe, symptômes…).',
                'Vous ne voulez ni découper les quantitatives en classes, ni coder les qualitatives par des nombres arbitraires.',
                'Vous préparez une classification des individus à partir de données mixtes.',
            ],
            'when_to_avoid' => [
                'Une quantitative contient une valeur extrême qui peut attirer un axe à elle seule (ici un adulte de 72 ans parmi des enfants).',
                'Les qualitatives ont des modalités très rares non regroupées.',
                'Presque toutes vos variables sont d’un seul type : une ACP ou une ACM suffit et se lit plus facilement.',
            ],
            'result_reading' => 'Le tableau contient 2 quantitatives (Age, Time) et 7 qualitatives. L’axe 1 a une valeur propre de 4,876 (54,18 % de l’inertie), l’axe 2 1,082 (12,02 %). Le tableau des liaisons se lit dans la même unité pour tous les types : Sick (eta² = 0,96), Abdominals (0,91), Fever (0,84), Diarrhae (0,83) et Time (r² = 0,81, corrélation 0,90 en R) construisent l’axe 1, qui oppose les enfants malades aux non-malades (Sick_n en −3,23, Sick_y en 1,45 en R). Les enfants malades ont aussi un délai avant symptômes plus long, car Time vaut 0 pour ceux qui n’ont rien eu. L’axe 2 est lié à l’âge (r² = 0,70, corrélation 0,83) et au sexe (eta² = 0,27 ; F en 0,53, M en −0,55) ; il faut vérifier que l’âge n’est pas porté par une seule valeur extrême avant de l’interpréter. En Python, l’axe 1 est inversé (Time −0,90, Sick_n 3,23) : les signes des axes sont arbitraires.',
            'report_sentence' => 'L’AFDM des 9 variables (2 quantitatives, 7 qualitatives ; 55 enfants) résume 54,18 % de l’inertie sur le premier axe et 12,02 % sur le second. Le premier axe traduit l’état de santé : il est lié à la maladie (eta² = 0,96), aux douleurs abdominales (0,91), à la fièvre (0,84), à la diarrhée (0,83) et au délai avant symptômes (r² = 0,81). Le second axe est lié à l’âge (r² = 0,70) et au sexe (eta² = 0,27).',
            'common_errors' => [
                'Faire une ACP en codant les qualitatives par 0, 1, 2… : la distance entre catégories devient arbitraire.',
                'Oublier de vérifier le type des colonnes : une quantitative lue comme texte (ou l’inverse) change complètement l’analyse.',
                'Ne pas repérer une valeur extrême sur une quantitative, qui peut capter un axe.',
                'Comparer directement coordonnées des modalités et corrélations des quantitatives, qui ne sont pas sur la même échelle ; utilisez r² et eta².',
            ],
            'program_part' => $partie,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-reduction-dimension', 'etape-explorer', 'etape-interpreter', 'outil-prince', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-prince',
                    'language' => 'python',
                    'libraries' => ['pandas', 'prince'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'prince 0.23.1'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'prince 0.23.1'],
                    'sample_output' => <<<'OUTPUT'
str        7
float64    2
          eigenvalue % of variance % of variance (cumulative)
component
0              4.876        54.18%                     54.18%
1              1.082        12.02%                     66.20%
Liaison de chaque variable avec les axes (r2 ou eta2) :
            Dim.1  Dim.2
Age          0.00   0.70
Time         0.81   0.00
Sick         0.96   0.00
Sex          0.00   0.27
Nausea       0.20   0.07
Vomiting     0.33   0.03
Abdominals   0.91   0.00
Fever        0.84   0.01
Diarrhae     0.83   0.00
Corrélations Age, Time :
component     0     1
variable
Age        0.02  0.83
Time      -0.90  0.02
Coordonnées moyennes des individus malades / non malades :
component     0     1
Sick
Sick_n     3.23 -0.05
Sick_y    -1.45  0.02
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import prince
from prince.datasets import load_poison

donnees = load_poison().droplevel(0, axis=1).iloc[:, :9]  # Age, Time + 7 qualitatives.
donnees[["Age", "Time"]] = donnees[["Age", "Time"]].astype(float)  # prince repère les quantitatives par leur type.
print(donnees.dtypes.value_counts().to_string())

afdm = prince.FAMD(n_components=2, random_state=42).fit(donnees)
print(afdm.eigenvalues_summary)
coord = afdm.row_coordinates(donnees)


def liaison(variable, axe):  # r2 pour une quantitative, eta2 pour une qualitative.
    if donnees[variable].dtype == float:
        return donnees[variable].corr(axe) ** 2
    moyennes = axe.groupby(donnees[variable]).transform("mean")
    return moyennes.var(ddof=0) / axe.var(ddof=0)


tableau = pd.DataFrame({f"Dim.{k + 1}": [liaison(v, coord[k]) for v in donnees] for k in [0, 1]},
                       index=donnees.columns)
print("Liaison de chaque variable avec les axes (r2 ou eta2) :")
print(tableau.round(2))
print("Corrélations Age, Time :")
print(afdm.column_coordinates_.loc[["Age", "Time"]].round(2))
print("Coordonnées moyennes des individus malades / non malades :")
print(coord.groupby(donnees["Sick"]).mean().round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince réalise l’AFDM et fournit le jeu poison de FactoMineR.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Préparer un tableau mixte', 'explanation' => 'On garde les 9 premières colonnes. prince traite les colonnes numériques comme quantitatives et les autres comme qualitatives : Age et Time sont convertis en float pour être sûrs de leur type, puis on contrôle les types obtenus.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Calculer l’AFDM', 'explanation' => 'fit standardise les quantitatives, code les qualitatives et calcule les axes ; row_coordinates donne la position des enfants.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Mesurer la liaison variable-axe', 'explanation' => 'La fonction calcule le r² pour une quantitative et l’eta² pour une qualitative : part de la variance de l’axe expliquée par les moyennes de chaque modalité.', 'line_start' => 14, 'line_end' => 18],
                        ['title' => 'Tableau de liaison', 'explanation' => 'Le tableau rassemble les deux indicateurs pour les deux axes, dans la même présentation que var$coord de FactoMineR.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Corrélations et modalités', 'explanation' => 'column_coordinates_ donne la corrélation des quantitatives avec les axes ; la moyenne des coordonnées par modalité de Sick situe malades et non-malades.', 'line_start' => 25, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Plus d’axes à interpréter, chacun portant moins d’inertie.', 'starting_value' => '2'],
                        ['name' => 'random_state', 'role' => 'Graine de l’algorithme de décomposition utilisé par prince.', 'effect_if_increased' => 'Une autre valeur peut changer les derniers chiffres ou le signe d’un axe, pas l’interprétation.', 'starting_value' => '42'],
                        ['name' => 'astype(float)', 'role' => 'Force le type numérique des colonnes quantitatives.', 'effect_if_increased' => 'Une colonne laissée en texte serait traitée comme qualitative, avec une modalité par valeur.', 'starting_value' => 'Pour Age et Time'],
                        ['name' => 'ddof=0', 'role' => 'Calcule les variances avec n au dénominateur pour l’eta².', 'effect_if_increased' => 'Le choix s’annule dans le rapport, mais doit être le même au numérateur et au dénominateur.', 'starting_value' => '0'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
 factor integer
      7       2

Valeurs propres :
       eigenvalue percentage of variance cumulative percentage of variance
comp 1      4.876                 54.180                            54.180
comp 2      1.082                 12.025                            66.205

Liaison de chaque variable avec les axes (r2 ou eta2) :
           Dim.1 Dim.2
Age         0.00  0.70
Time        0.81  0.00
Sick        0.96  0.00
Sex         0.00  0.27
Nausea      0.20  0.07
Vomiting    0.33  0.03
Abdominals  0.91  0.00
Fever       0.84  0.01
Diarrhae    0.83  0.00

Variables quantitatives : corrélations
     Dim.1 Dim.2
Age  -0.02  0.83
Time  0.90  0.02

Quelques modalités : coordonnées
       Dim.1 Dim.2
Sick_n -3.23 -0.05
Sick_y  1.45  0.02
F      -0.06  0.53
M       0.06 -0.55
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
data(poison, package = "FactoMineR")

donnees <- poison[, 1:9] # 2 variables quantitatives (Age, Time) et 7 qualitatives.
print(table(sapply(donnees, class)))

afdm <- FAMD(donnees, ncp = 2, graph = FALSE)
cat("\nValeurs propres :\n")
print(round(afdm$eig, 3))
cat("\nLiaison de chaque variable avec les axes (r2 ou eta2) :\n")
print(round(afdm$var$coord, 2))
cat("\nVariables quantitatives : corrélations\n")
print(round(afdm$quanti.var$coord, 2))
cat("\nQuelques modalités : coordonnées\n")
print(round(afdm$quali.var$coord[c("Sick_n", "Sick_y", "F", "M"), ], 2))
R,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'poison est fourni par FactoMineR ; on garde les 9 premières colonnes : Age, Time, Sick, Sex et cinq symptômes.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Vérifier les types', 'explanation' => 'FAMD traite les colonnes numériques (integer, numeric) comme quantitatives et les facteurs comme qualitatives ; le tableau compte chaque type.', 'line_start' => 4, 'line_end' => 5],
                        ['title' => 'Lancer l’AFDM', 'explanation' => 'FAMD équilibre automatiquement les deux types de variables ; eig donne l’inertie des axes conservés.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Liaison des variables aux axes', 'explanation' => 'var$coord contient le r² des quantitatives et l’eta² des qualitatives : c’est le tableau principal pour nommer les axes.', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Détail par type', 'explanation' => 'quanti.var$coord donne les corrélations (avec leur signe) ; quali.var$coord place les modalités au barycentre des individus concernés.', 'line_start' => 12, 'line_end' => 15],
                    ],
                    'parameters' => [
                        ['name' => 'ncp', 'role' => 'Nombre d’axes conservés (eig n’affiche alors que ces axes).', 'effect_if_increased' => 'Plus d’axes dans les sorties, utile avant une classification.', 'starting_value' => '2'],
                        ['name' => 'graph', 'role' => 'Affiche ou non les graphiques par défaut.', 'effect_if_increased' => 'TRUE dessine individus, variables et modalités ; FALSE pour un script.', 'starting_value' => 'FALSE'],
                        ['name' => 'poison[, 1:9]', 'role' => 'Choix des variables actives.', 'effect_if_increased' => 'Ajouter les aliments augmenterait le poids du bloc qualitatif.', 'starting_value' => '2 quantitatives et 7 qualitatives'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'cah',
            'title' => 'CAH : classification ascendante hiérarchique',
            'level' => 'intermediaire',
            'summary' => 'Regrouper pas à pas les individus les plus proches pour obtenir un arbre (dendrogramme) et choisir un nombre de classes.',
            'principle' => 'La classification ascendante hiérarchique (CAH) part d’une classe par individu, puis fusionne à chaque étape les deux classes les plus proches, jusqu’à n’en avoir plus qu’une. Il faut choisir une distance entre individus (souvent euclidienne, sur des variables standardisées) et un critère d’agrégation entre classes. Le critère de Ward fusionne les deux classes dont la réunion augmente le moins l’inertie intra-classe : il produit des classes compactes et de tailles équilibrées. Le résultat est un dendrogramme, dont la hauteur de chaque fusion mesure son coût. On coupe l’arbre là où un grand saut de hauteur apparaît : fusionner au-delà réunirait des groupes très différents.',
            'when_to_use' => [
                'Vous voulez explorer des groupes sans fixer le nombre de classes à l’avance.',
                'Le nombre d’individus reste modéré (quelques milliers au plus) : la CAH calcule toutes les distances deux à deux.',
                'Vous voulez une hiérarchie : savoir quels groupes se réuniraient si l’on en voulait moins.',
            ],
            'when_to_avoid' => [
                'Les variables ont des unités différentes et ne sont pas standardisées : la distance serait dominée par l’une d’elles.',
                'Le jeu compte des centaines de milliers de lignes : préférez K-means, ou une CAH sur les centres d’un K-means.',
                'Vous attendez des groupes de formes allongées ou imbriquées que le critère de Ward ne sait pas séparer.',
            ],
            'result_reading' => 'Les hauteurs des dernières fusions sont 27,16 (passage de 2 classes à 1), 12,59 (de 3 à 2), 7,98 (de 4 à 3), puis 6,59, 4,23 et 4,21. Le saut le plus grand (14,56) se situe entre 2 et 1 classe : la séparation la plus nette est en 2 groupes (setosa contre les autres). Le saut suivant (4,62) justifie aussi 3 classes ; au-delà, les sauts sont petits (1,39 puis 2,36). En coupant à 3 classes, la classe 1 regroupe 49 setosa ; la classe 2 contient 1 setosa, 27 versicolor et 2 virginica ; la classe 3 contient 23 versicolor et 48 virginica. Les espèces n’ont pas servi au calcul : ce croisement montre que versicolor et virginica se chevauchent. Les moyennes décrivent les classes : petits pétales en classe 1 (longueur 1,47 cm), sépales étroits en classe 2 (largeur 2,57 cm), grandes fleurs en classe 3 (sépale de 6,55 cm, pétale de 5,27 cm). Python et R donnent exactement les mêmes hauteurs et les mêmes classes.',
            'report_sentence' => 'Une CAH (distance euclidienne sur les quatre mesures standardisées, critère de Ward) a été réalisée sur les 150 fleurs. Le dendrogramme présente un saut net entre 3 et 2 classes (hauteurs 12,59 puis 27,16) ; la partition en 3 classes (49, 30 et 71 fleurs) isole les setosa et sépare imparfaitement versicolor et virginica (23 versicolor dans la classe des virginica).',
            'common_errors' => [
                'Calculer les distances sur des variables non standardisées d’unités différentes.',
                'Choisir le nombre de classes au jugé, sans regarder les sauts de hauteur du dendrogramme ni le sens métier.',
                'Utiliser method = "ward.D" en R sur des distances non élevées au carré : c’est "ward.D2" qui correspond au critère de Ward usuel (et à scipy).',
                'Interpréter les numéros de classes comme un ordre ou une note.',
                'Comparer les classes avec une variable connue comme si elles devaient la retrouver : la CAH n’utilise pas les étiquettes.',
            ],
            'program_part' => $partie,
            'visualization' => 'dendrogram',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-segmentation', 'etape-explorer', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scipy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Hauteurs des dernières fusions : [27.16 12.59  7.98  6.59  4.23  4.21]
Saut de hauteur : [14.56  4.62  1.39  2.36  0.02]
espèce  setosa  versicolor  virginica
classe
1           49           0          0
2            1          27          2
3            0          23         48
Moyennes par classe (unités d'origine) :
   sepal length (cm)  sepal width (cm)  petal length (cm)  petal width (cm)
1               5.02              3.45               1.47              0.24
2               5.53              2.57               3.93              1.21
3               6.55              2.99               5.27              1.85
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy.cluster.hierarchy import fcluster, linkage
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True)
mesures = iris.data
X = (mesures - mesures.mean()) / mesures.std(ddof=1)  # Même standardisation que scale() en R.
arbre = linkage(X, method="ward", metric="euclidean")  # Ward sur distances euclidiennes.

hauteurs = arbre[::-1, 2][:6]  # Colonne 2 : hauteur de fusion ; les 6 dernières.
print("Hauteurs des dernières fusions :", hauteurs.round(2))
print("Saut de hauteur :", (-np.diff(hauteurs)).round(2))

classes = fcluster(arbre, t=3, criterion="maxclust")  # Couper l'arbre en 3 classes.
especes = iris.target_names[iris.target]
print(pd.crosstab(classes, especes, rownames=["classe"], colnames=["espèce"]))
print("Moyennes par classe (unités d'origine) :")
print(mesures.groupby(classes).mean().round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'linkage construit l’arbre et fcluster le coupe ; scikit-learn ne sert qu’à charger Iris.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Standardiser les mesures', 'explanation' => 'Chaque mesure est centrée et divisée par son écart-type (ddof=1, comme scale() en R) pour peser autant dans la distance.', 'line_start' => 6, 'line_end' => 8],
                        ['title' => 'Construire l’arbre', 'explanation' => 'linkage calcule les distances euclidiennes puis applique le critère de Ward ; chaque ligne du résultat décrit une fusion.', 'line_start' => 9, 'line_end' => 9],
                        ['title' => 'Lire les hauteurs de fusion', 'explanation' => 'La colonne 2 contient la hauteur de chaque fusion ; en la lisant à l’envers on obtient les dernières fusions, puis leurs écarts successifs (les sauts).', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Couper l’arbre et comparer', 'explanation' => 'fcluster avec maxclust coupe l’arbre en 3 classes ; le croisement avec les espèces, inconnues de la CAH, sert seulement de contrôle.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Décrire les classes', 'explanation' => 'Les moyennes par classe, dans les unités d’origine, permettent de nommer chaque groupe.', 'line_start' => 18, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Critère d’agrégation entre classes.', 'effect_if_increased' => '"single" crée des chaînes, "complete" des classes compactes, "average" un compromis ; "ward" minimise l’inertie intra-classe.', 'starting_value' => '"ward"'],
                        ['name' => 'metric', 'role' => 'Distance entre individus.', 'effect_if_increased' => 'Le critère de Ward suppose la distance euclidienne.', 'starting_value' => '"euclidean"'],
                        ['name' => 't', 'role' => 'Nombre de classes demandé avec criterion="maxclust".', 'effect_if_increased' => 'Coupe l’arbre plus bas et crée des classes plus petites.', 'starting_value' => '3'],
                        ['name' => 'criterion', 'role' => 'Façon de couper l’arbre.', 'effect_if_increased' => '"distance" couperait à une hauteur donnée au lieu d’un nombre de classes.', 'starting_value' => '"maxclust"'],
                        ['name' => 'ddof', 'role' => 'Dénominateur de l’écart-type (n − ddof).', 'effect_if_increased' => 'ddof=0 multiplierait toutes les hauteurs par une constante, sans changer l’arbre.', 'starting_value' => '1 pour reproduire R'],
                    ],
                ],
                [
                    'slug' => 'r-hclust',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Hauteurs des dernières fusions :
 2->1  3->2  4->3  5->4  6->5  7->6
27.16 12.59  7.98  6.59  4.23  4.21
Saut de hauteur :
[1] 14.56  4.62  1.39  2.36  0.02

Classes croisées avec les espèces (inconnues de la CAH) :

classes setosa versicolor virginica
      1     49          0         0
      2      1         27         2
      3      0         23        48

Moyennes par classe (unités d'origine) :
  classe Sepal.Length Sepal.Width Petal.Length Petal.Width
1      1         5.02        3.45         1.47        0.24
2      2         5.53        2.57         3.93        1.21
3      3         6.55        2.99         5.27        1.85
OUTPUT,
                    'code' => <<<'R'
X <- scale(iris[, 1:4]) # Centrer-réduire : chaque mesure pèse autant dans la distance.
distances <- dist(X, method = "euclidean")
cah <- hclust(distances, method = "ward.D2")

hauteurs <- rev(tail(cah$height, 6)) # Les 6 dernières fusions, de la plus haute à la plus basse.
names(hauteurs) <- paste0(2:7, "->", 1:6) # Passage de k à k - 1 classes.
cat("Hauteurs des dernières fusions :\n")
print(round(hauteurs, 2))
cat("Saut de hauteur :\n")
print(round(unname(-diff(hauteurs)), 2))

classes <- cutree(cah, k = 3) # Couper l'arbre en 3 classes.
cat("\nClasses croisées avec les espèces (inconnues de la CAH) :\n")
print(table(classes, iris$Species))
cat("\nMoyennes par classe (unités d'origine) :\n")
print(round(aggregate(iris[, 1:4], by = list(classe = classes), FUN = mean), 2))
R,
                    'explanations' => [
                        ['title' => 'Standardiser, calculer les distances et l’arbre', 'explanation' => 'scale centre et réduit les quatre mesures ; dist calcule toutes les distances euclidiennes ; hclust applique le critère de Ward.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Lire les hauteurs de fusion', 'explanation' => 'height contient la hauteur des 149 fusions, de la plus basse à la plus haute ; les six dernières sont nommées par le passage de k à k − 1 classes, puis on calcule les sauts.', 'line_start' => 5, 'line_end' => 10],
                        ['title' => 'Couper l’arbre', 'explanation' => 'cutree attribue une classe à chaque fleur ; le croisement avec Species sert seulement de contrôle.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Décrire les classes', 'explanation' => 'aggregate calcule la moyenne des mesures d’origine dans chaque classe.', 'line_start' => 15, 'line_end' => 16],
                    ],
                    'parameters' => [
                        ['name' => 'method (dist)', 'role' => 'Distance entre individus.', 'effect_if_increased' => '"manhattan" ou d’autres distances changent l’arbre ; Ward suppose l’euclidienne.', 'starting_value' => '"euclidean"'],
                        ['name' => 'method (hclust)', 'role' => 'Critère d’agrégation.', 'effect_if_increased' => '"ward.D2" applique Ward aux distances euclidiennes ; "complete" ou "average" donnent d’autres arbres.', 'starting_value' => '"ward.D2"'],
                        ['name' => 'k', 'role' => 'Nombre de classes obtenu en coupant l’arbre.', 'effect_if_increased' => 'Plus de classes, plus petites et plus homogènes.', 'starting_value' => '3'],
                        ['name' => 'scale', 'role' => 'Centre et réduit chaque colonne.', 'effect_if_increased' => 'Sans scale, la longueur des pétales (grande amplitude) dominerait la distance.', 'starting_value' => 'Toujours avec des unités différentes'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'hcpc',
            'title' => 'HCPC : classification sur composantes principales',
            'level' => 'intermediaire',
            'summary' => 'Enchaîner ACP et CAH de Ward sur les composantes, choisir le nombre de classes et décrire chaque classe par des valeurs-tests.',
            'principle' => 'La classification hiérarchique sur composantes principales (HCPC) enchaîne deux méthodes. Une ACP (ou une ACM, une AFDM) transforme d’abord les variables en composantes ; on garde les premières, ce qui retire une partie du bruit. Une CAH de Ward est ensuite réalisée sur ces composantes. Le nombre de classes est proposé là où le gain d’inertie chute nettement. Chaque classe est enfin décrite par des valeurs-tests (v.test) : une valeur-test supérieure à 2 en valeur absolue signale une variable dont la moyenne dans la classe s’écarte nettement de la moyenne générale.',
            'when_to_use' => [
                'Vous avez réalisé une ACP et voulez transformer la carte factorielle en groupes d’individus.',
                'Vous voulez une description automatique et chiffrée des classes (variables caractéristiques).',
                'Les variables sont nombreuses et corrélées : classer sur quelques composantes stabilise les classes.',
            ],
            'when_to_avoid' => [
                'Le nombre d’individus est très grand : la CAH devient lente (HCPC peut alors partir d’un K-means préalable).',
                'Vous gardez trop peu de composantes et perdez une structure utile, ou toutes, ce qui garde aussi le bruit.',
                'Vous prenez la coupure automatique sans la confronter au sens métier des classes.',
            ],
            'result_reading' => 'Les gains d’inertie des dernières fusions sont 1,837, 1,038, 0,924, 0,662 et 0,538. HCPC retient la partition qui minimise le rapport entre l’inertie intra-classe à q classes et celle à q − 1 classes, ici 4 classes de 12, 13, 13 et 3 athlètes. La classe 4 (Sebrle, Clay et Karpov aux Jeux) réunit les meilleurs : Points v.test = 4,24 (8812,67 points contre 8005,37 en moyenne), saut en longueur 3,47 (7,87 m contre 7,26) et disque 3,11. La classe 1 est celle des moins performants : 100 m v.test = 4,74 (11,30 s contre 11,00 s, donc plus lents), Points −4,13 (7661,92) et 110 m haies 3,96. La classe 2 est forte à la perche (v.test = 4,09 ; 5,02 m contre 4,76) mais plus lente au 1500 m (2,66 ; 286,14 s) ; la classe 3 est l’inverse (perche −3,35 ; 1500 m −2,83, soit 271,44 s). En Python, les classes sont identiques mais numérotées autrement (la classe 4 de R est la classe 2 de Python) : les numéros de classes sont arbitraires.',
            'report_sentence' => 'Une CAH de Ward sur les cinq premières composantes de l’ACP (HCPC) conduit à 4 classes de 12, 13, 13 et 3 athlètes. La petite classe des meilleurs décathloniens se caractérise par un total de points élevé (v.test = 4,24 ; 8812,67 points contre 8005,37) et de bons résultats en longueur (v.test = 3,47) ; à l’opposé, une classe de 12 athlètes est plus lente au 100 m (v.test = 4,74) et marque moins de points (v.test = −4,13).',
            'common_errors' => [
                'Croire que la coupure automatique est la « vraie » partition : c’est une proposition à discuter.',
                'Lire une valeur-test positive sur une épreuve chronométrée comme une bonne performance alors qu’elle signifie un temps plus long.',
                'Oublier que la consolidation par K-means (consol = TRUE, par défaut) peut déplacer quelques individus après la coupure.',
                'Comparer les numéros de classes entre logiciels ou entre deux exécutions.',
            ],
            'program_part' => $partie,
            'visualization' => 'dendrogram',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-segmentation', 'etape-interpreter', 'outil-scikit-learn', 'outil-scipy', 'outil-prince', 'outil-factominer'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'prince', 'scipy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'prince 0.23.1', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Gains d'inertie des dernières fusions : [1.837 1.038 0.924 0.662 0.538]
Nombre de classes retenu : 4 ; effectifs : [12  3 13 13]
Classe 1 (YURKOV, MARTINEAU, HERNU...) :
             v.test  moy.classe
100m           4.74       11.30
points        -4.13     7661.92
110m.hurdle    3.96       15.06
Classe 2 (Sebrle, Clay, Karpov...) :
           v.test  moy.classe
points       4.24     8812.67
long.jump    3.47        7.87
discus       3.11       50.16
Classe 3 (ZSIVOCZKY, MCMULLEN, Macey...) :
            v.test  moy.classe
pole.vault   -3.35        4.55
1500m        -2.83      271.44
Classe 4 (SEBRLE, CLAY, KARPOV...) :
            v.test  moy.classe
pole.vault    4.09        5.02
1500m         2.66      286.14
javeline     -2.34       55.72
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from prince.datasets import load_decathlon
from scipy.cluster.hierarchy import fcluster, linkage
from sklearn.decomposition import PCA
from sklearn.preprocessing import StandardScaler

donnees = load_decathlon()
donnees.index = [a.upper() if c == "Decastar" else a for c, a in donnees.index]  # Noms comme dans R.
X = StandardScaler().fit_transform(donnees.iloc[:, :10])  # Les dix épreuves actives.
coord = PCA(n_components=5).fit_transform(X)  # 5 composantes, comme ncp = 5.
arbre = linkage(coord, method="ward")  # CAH de Ward sur les composantes.

N = len(donnees)
gains = arbre[::-1, 2] ** 2 / (2 * N)  # Hauteur de Ward -> gain d'inertie (poids 1/N).
print("Gains d'inertie des dernières fusions :", gains[:5].round(3))
intra = gains[::-1].cumsum()[::-1]  # intra[q - 1] : inertie intra-classe avec q classes.
k = min(range(3, 11), key=lambda q: intra[q - 1] / intra[q - 2])  # Règle de HCPC.
classes = fcluster(arbre, t=k, criterion="maxclust")
print("Nombre de classes retenu :", k, "; effectifs :", np.bincount(classes)[1:])

moyenne, variance = donnees.mean(), donnees.var(ddof=0)
for c in range(1, k + 1):  # Valeur-test : écart de la moyenne de classe, en écarts-types.
    groupe = donnees[classes == c]
    n = len(groupe)
    vtest = (groupe.mean() - moyenne) / np.sqrt(variance / n * (N - n) / (N - 1))
    top = vtest[vtest.abs() >= 1.96].abs().sort_values(ascending=False).index[:3]
    print(f"Classe {c} ({', '.join(groupe.index[:3])}...) :")
    print(pd.DataFrame({"v.test": vtest[top], "moy.classe": groupe.mean()[top]}).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'prince fournit le jeu decathlon ; scikit-learn calcule l’ACP et SciPy la CAH.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Préparer les données', 'explanation' => 'Les noms des athlètes du Decastar sont mis en majuscules comme dans R, ce qui distingue les athlètes présents aux deux compétitions.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'ACP puis CAH de Ward', 'explanation' => 'Les dix épreuves sont standardisées, résumées en cinq composantes, puis classées avec le critère de Ward sur ces composantes.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Choisir le nombre de classes', 'explanation' => 'La hauteur de Ward au carré divisée par 2N donne le gain d’inertie de chaque fusion. La somme cumulée donne l’inertie intra-classe ; comme HCPC, on retient le q entre 3 et 10 qui minimise intra(q) / intra(q − 1).', 'line_start' => 14, 'line_end' => 20],
                        ['title' => 'Décrire les classes par des valeurs-tests', 'explanation' => 'La valeur-test compare la moyenne de la classe à la moyenne générale, divisée par l’écart-type attendu pour un tirage au hasard de n athlètes parmi N. Seules les valeurs supérieures à 1,96 en valeur absolue sont affichées, les trois plus fortes par classe.', 'line_start' => 22, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'n_components', 'role' => 'Nombre de composantes conservées pour la classification.', 'effect_if_increased' => 'Garde plus d’information mais aussi plus de bruit ; avec 10 composantes, on retrouve la CAH sur les données complètes.', 'starting_value' => '5'],
                        ['name' => 'method', 'role' => 'Critère d’agrégation de linkage.', 'effect_if_increased' => 'Un autre critère changerait l’arbre et rendrait la règle du gain d’inertie inadaptée.', 'starting_value' => '"ward"'],
                        ['name' => 'range(3, 11)', 'role' => 'Nombres de classes examinés (min et max de HCPC).', 'effect_if_increased' => 'Élargir la plage peut faire retenir une partition plus fine.', 'starting_value' => '3 à 10'],
                        ['name' => 'criterion="maxclust"', 'role' => 'Coupe l’arbre pour obtenir exactement k classes.', 'effect_if_increased' => 'Un k plus grand donne des classes plus petites.', 'starting_value' => 'k retenu par la règle'],
                        ['name' => '1.96', 'role' => 'Seuil de la valeur-test (environ 5 % bilatéral).', 'effect_if_increased' => 'Un seuil plus haut n’affiche que les variables les plus caractéristiques.', 'starting_value' => '1.96'],
                    ],
                ],
                [
                    'slug' => 'r-factominer',
                    'language' => 'r',
                    'libraries' => ['FactoMineR'],
                    'target_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'tested_versions' => ['R 4.5.2', 'FactoMineR 2.12'],
                    'sample_output' => <<<'OUTPUT'
Gains d'inertie des dernières fusions :
[1] 1.837 1.038 0.924 0.662 0.538
Nombre de classes retenu : 4
clusters
 1  2  3  4
12 13 13  3
Athlètes de la classe 4 : Sebrle Clay Karpov

Classe 1 :
            v.test Mean in category Overall mean
100m          4.74            11.30        11.00
Points       -4.13          7661.92      8005.37
110m.hurdle   3.96            15.06        14.61

Classe 2 :
           v.test Mean in category Overall mean
Pole.vault   4.09             5.02         4.76
1500m        2.66           286.14       279.02
Javeline    -2.34            55.72        58.32

Classe 3 :
           v.test Mean in category Overall mean
Pole.vault  -3.35             4.55         4.76
1500m       -2.83           271.44       279.02

Classe 4 :
          v.test Mean in category Overall mean
Points      4.24          8812.67      8005.37
Long.jump   3.47             7.87         7.26
Discus      3.11            50.16        44.33
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(FactoMineR))
data(decathlon, package = "FactoMineR")

acp <- PCA(decathlon[, 1:12], scale.unit = TRUE, ncp = 5, quanti.sup = 11:12, graph = FALSE)
classif <- HCPC(acp, nb.clust = -1, consol = FALSE, graph = FALSE) # -1 : coupure automatique.

cat("Gains d'inertie des dernières fusions :\n")
print(round(head(classif$call$t$inert.gain, 5), 3))
clusters <- classif$data.clust$clust
cat("Nombre de classes retenu :", nlevels(clusters), "\n")
print(table(clusters))
cat("Athlètes de la classe 4 :", rownames(decathlon)[clusters == 4], "\n")
for (k in names(classif$desc.var$quanti)) { # Variables les plus caractéristiques par classe.
  desc <- classif$desc.var$quanti[[k]]
  desc <- head(desc[order(-abs(desc[, "v.test"])), c("v.test", "Mean in category", "Overall mean")], 3)
  cat("\nClasse", k, ":\n")
  print(round(desc, 2))
}
R,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'decathlon et les fonctions PCA et HCPC viennent de FactoMineR.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Réaliser l’ACP', 'explanation' => 'ncp = 5 fixe le nombre de composantes sur lesquelles HCPC classera les athlètes ; Rank et Points restent supplémentaires.', 'line_start' => 4, 'line_end' => 4],
                        ['title' => 'Lancer HCPC', 'explanation' => 'HCPC réalise la CAH de Ward sur les composantes et coupe automatiquement l’arbre ; la consolidation est désactivée pour comparer avec Python.', 'line_start' => 5, 'line_end' => 5],
                        ['title' => 'Nombre et taille des classes', 'explanation' => 'call$t$inert.gain contient les gains d’inertie des fusions ; data.clust ajoute aux données la colonne clust avec la classe de chaque athlète.', 'line_start' => 7, 'line_end' => 12],
                        ['title' => 'Décrire chaque classe', 'explanation' => 'desc.var$quanti liste, par classe, les variables dont la valeur-test est significative, avec la moyenne dans la classe et la moyenne générale ; on garde les trois plus fortes en valeur absolue.', 'line_start' => 13, 'line_end' => 18],
                    ],
                    'parameters' => [
                        ['name' => 'ncp', 'role' => 'Nombre de composantes de l’ACP utilisées par HCPC.', 'effect_if_increased' => 'Plus de composantes : plus d’information, mais aussi plus de bruit dans les distances.', 'starting_value' => '5'],
                        ['name' => 'nb.clust', 'role' => 'Nombre de classes ; -1 laisse HCPC choisir, 0 demande de cliquer sur l’arbre.', 'effect_if_increased' => 'Une valeur positive impose ce nombre de classes.', 'starting_value' => '-1'],
                        ['name' => 'consol', 'role' => 'Consolide la partition par K-means après la coupure.', 'effect_if_increased' => 'TRUE (défaut) peut déplacer quelques individus et améliorer l’homogénéité des classes.', 'starting_value' => 'FALSE ici pour comparer avec Python'],
                        ['name' => 'graph', 'role' => 'Affiche ou non le dendrogramme et la carte des classes.', 'effect_if_increased' => 'TRUE ouvre trois graphiques ; FALSE pour un script.', 'starting_value' => 'FALSE'],
                        ['name' => 'quanti.sup', 'role' => 'Variables supplémentaires de l’ACP.', 'effect_if_increased' => 'Elles ne participent pas à la classification mais apparaissent dans la description des classes.', 'starting_value' => '11:12'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'analyse-discriminante-lda',
            'title' => 'Analyse discriminante linéaire (AFD / LDA)',
            'level' => 'intermediaire',
            'summary' => 'Trouver les combinaisons de variables qui séparent le mieux des groupes connus, puis prédire le groupe de nouveaux individus.',
            'principle' => 'L’analyse factorielle discriminante (AFD), appelée LDA (linear discriminant analysis) en anglais, part de groupes déjà connus. Elle cherche les axes qui maximisent la variance entre groupes par rapport à la variance à l’intérieur des groupes. Avec k groupes, on obtient au plus k − 1 axes discriminants. Comme méthode de prédiction, elle suppose que chaque groupe suit une loi normale multivariée avec la même matrice de covariance, et attribue un individu au groupe le plus probable. Elle est à la fois descriptive (quels axes séparent les groupes) et prédictive (probabilité d’appartenance).',
            'when_to_use' => [
                'Les groupes sont connus et vous voulez savoir quelles combinaisons de variables les distinguent.',
                'Vous cherchez un classifieur simple et interprétable, qui fournit des probabilités d’appartenance.',
                'Vous voulez une carte en peu de dimensions qui sépare au mieux les groupes (contrairement à l’ACP, qui ignore les groupes).',
            ],
            'when_to_avoid' => [
                'Les matrices de covariance diffèrent fortement entre groupes : l’analyse discriminante quadratique (QDA) est alors plus adaptée.',
                'Les variables sont très asymétriques, qualitatives, ou comportent des valeurs aberrantes marquées.',
                'Les variables sont plus nombreuses que les individus d’un groupe, ou presque parfaitement corrélées entre elles.',
            ],
            'result_reading' => 'Le premier axe discriminant porte 99,12 % de la séparation entre espèces et le second 0,88 % : un seul axe suffit presque à distinguer les trois espèces. Les coefficients de LD1 sont négatifs et forts pour la longueur (−2,201) et la largeur (−2,810) des pétales : plus les pétales sont grands, plus la fleur est à gauche sur LD1, du côté de virginica. Ces coefficients s’appliquent aux mesures brutes et ne se comparent entre variables qu’avec prudence. En validation croisée leave-one-out (chaque fleur prédite par un modèle appris sans elle), 50 setosa, 48 versicolor et 49 virginica sont bien classées ; 2 versicolor sont prises pour des virginica et 1 virginica pour une versicolor, soit une exactitude de 0,98. La nouvelle fleur (6,0 ; 2,9 ; 4,8 ; 1,7) est attribuée à virginica avec une probabilité de 0,576 contre 0,424 pour versicolor : la prédiction est incertaine. Python et R donnent ici les mêmes coefficients et les mêmes signes, mais le signe d’un axe discriminant peut lui aussi s’inverser entre logiciels.',
            'report_sentence' => 'Une analyse discriminante linéaire sur les quatre mesures (probabilités a priori égales) sépare les trois espèces avec un premier axe portant 99,12 % de la variance discriminante, dominé par la taille des pétales. En validation croisée leave-one-out, l’exactitude atteint 0,98 (3 erreurs sur 150, toutes entre versicolor et virginica).',
            'common_errors' => [
                'Évaluer le modèle sur les données d’apprentissage (taux de resubstitution trop optimiste) au lieu d’une validation croisée.',
                'Oublier de vérifier l’égalité des matrices de covariance entre groupes et la normalité approximative des variables.',
                'Laisser les probabilités a priori par défaut (proportions de l’échantillon) quand elles ne reflètent pas la population.',
                'Interpréter les coefficients bruts comme des importances alors qu’ils dépendent des unités des variables.',
                'Confondre AFD et ACP : l’AFD utilise les groupes connus, l’ACP les ignore.',
            ],
            'program_part' => $partie,
            'visualization' => 'pca',
            'taxonomies' => ['domaine-analyse-multivariee', 'objectif-classification', 'objectif-reduction-dimension', 'etape-interpreter', 'outil-scikit-learn', 'outil-mass'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Part de la séparation par axe : [0.9912 0.0088]
Coefficients (scalings) :
                     LD1    LD2
sepal length (cm)  0.829 -0.024
sepal width (cm)   1.534 -2.165
petal length (cm) -2.201  0.932
petal width (cm)  -2.810 -2.839
prédite     setosa  versicolor  virginica
observée
setosa          50           0          0
versicolor       0          48          2
virginica        0           1         49
Exactitude : 0.98
Nouvelle fleur : classe prédite = virginica
   setosa  versicolor  virginica
0     0.0       0.424      0.576
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from sklearn.datasets import load_iris
from sklearn.discriminant_analysis import LinearDiscriminantAnalysis
from sklearn.metrics import accuracy_score
from sklearn.model_selection import LeaveOneOut, cross_val_predict

iris = load_iris(as_frame=True)
X, y = iris.data, iris.target_names[iris.target]
modele = LinearDiscriminantAnalysis(solver="svd", priors=[1 / 3] * 3)  # A priori égaux.
modele.fit(X, y)
print("Part de la séparation par axe :", modele.explained_variance_ratio_.round(4))
print("Coefficients (scalings) :")
print(pd.DataFrame(modele.scalings_, index=X.columns, columns=["LD1", "LD2"]).round(3))

predites = cross_val_predict(modele, X, y, cv=LeaveOneOut())  # Validation leave-one-out.
print(pd.crosstab(pd.Series(y, name="observée"), pd.Series(predites, name="prédite")))
print("Exactitude :", round(accuracy_score(y, predites), 3))

nouvelle = pd.DataFrame([[6.0, 2.9, 4.8, 1.7]], columns=X.columns)
print("Nouvelle fleur : classe prédite =", modele.predict(nouvelle)[0])
print(pd.DataFrame(modele.predict_proba(nouvelle), columns=modele.classes_).round(3))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'LinearDiscriminantAnalysis réalise l’AFD ; LeaveOneOut et cross_val_predict servent à la validation croisée.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Ajuster le modèle', 'explanation' => 'y contient le nom de l’espèce de chaque fleur. Le solveur svd fournit les axes discriminants ; les probabilités a priori sont égales, comme dans le code R.', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Lire les axes discriminants', 'explanation' => 'explained_variance_ratio_ donne la part de la séparation portée par chaque axe ; scalings_ contient les coefficients des fonctions discriminantes.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Valider sans tricher', 'explanation' => 'cross_val_predict prédit chaque fleur avec un modèle appris sur les 149 autres ; la matrice de confusion et l’exactitude mesurent ces prédictions honnêtes.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'Prédire une nouvelle fleur', 'explanation' => 'predict donne la classe la plus probable et predict_proba la probabilité de chaque espèce.', 'line_start' => 19, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'solver', 'role' => 'Méthode de calcul de l’AFD.', 'effect_if_increased' => '"lsqr" ou "eigen" permettent une régularisation (shrinkage) ; "svd" ne calcule pas la matrice de covariance et convient à de nombreuses variables.', 'starting_value' => '"svd"'],
                        ['name' => 'priors', 'role' => 'Probabilités a priori de chaque groupe.', 'effect_if_increased' => 'Augmenter celle d’un groupe déplace les frontières en sa faveur.', 'starting_value' => 'Égales ou proportions réelles de la population'],
                        ['name' => 'cv', 'role' => 'Stratégie de validation croisée.', 'effect_if_increased' => 'LeaveOneOut fait autant d’ajustements que de lignes ; sur de gros jeux, préférez 5 ou 10 plis.', 'starting_value' => 'LeaveOneOut() sur un petit jeu'],
                    ],
                ],
                [
                    'slug' => 'r-mass',
                    'language' => 'r',
                    'libraries' => ['MASS'],
                    'target_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'tested_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'sample_output' => <<<'OUTPUT'
Part de la séparation portée par chaque axe discriminant :
[1] 0.9912 0.0088

Coefficients des fonctions discriminantes :
                LD1    LD2
Sepal.Length  0.829 -0.024
Sepal.Width   1.534 -2.165
Petal.Length -2.201  0.932
Petal.Width  -2.810 -2.839

Matrice de confusion en validation croisée (leave-one-out) :
            predite
observee     setosa versicolor virginica
  setosa         50          0         0
  versicolor      0         48         2
  virginica       0          1        49
Exactitude : 0.98

Nouvelle fleur : classe prédite = virginica
  setosa versicolor virginica
1      0      0.424     0.576
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(MASS))

modele <- lda(Species ~ ., data = iris, prior = c(1, 1, 1) / 3) # Probabilités a priori égales.
cat("Part de la séparation portée par chaque axe discriminant :\n")
print(round(modele$svd^2 / sum(modele$svd^2), 4))
cat("\nCoefficients des fonctions discriminantes :\n")
print(round(modele$scaling, 3))

validation <- lda(Species ~ ., data = iris, prior = c(1, 1, 1) / 3, CV = TRUE) # Validation leave-one-out.
cat("\nMatrice de confusion en validation croisée (leave-one-out) :\n")
print(table(observee = iris$Species, predite = validation$class))
cat("Exactitude :", round(mean(validation$class == iris$Species), 3), "\n")

nouvelle <- data.frame(Sepal.Length = 6.0, Sepal.Width = 2.9, Petal.Length = 4.8, Petal.Width = 1.7)
prediction <- predict(modele, nouvelle)
cat("\nNouvelle fleur : classe prédite =", as.character(prediction$class), "\n")
print(round(prediction$posterior, 3))
R,
                    'explanations' => [
                        ['title' => 'Charger MASS', 'explanation' => 'MASS, livré avec R, fournit la fonction lda.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Ajuster et lire les axes', 'explanation' => 'La formule Species ~ . utilise les quatre mesures. svd contient les rapports entre écarts-types inter- et intra-groupes : leurs carrés normalisés donnent la part de séparation par axe ; scaling contient les coefficients.', 'line_start' => 3, 'line_end' => 7],
                        ['title' => 'Validation croisée leave-one-out', 'explanation' => 'Avec CV = TRUE, lda prédit chaque fleur avec un modèle appris sans elle ; class contient ces prédictions.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Prédire une nouvelle fleur', 'explanation' => 'predict renvoie la classe prédite et, dans posterior, la probabilité de chaque espèce.', 'line_start' => 14, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'prior', 'role' => 'Probabilités a priori des groupes.', 'effect_if_increased' => 'Augmenter celle d’un groupe lui attribue plus souvent les cas douteux.', 'starting_value' => 'c(1, 1, 1) / 3'],
                        ['name' => 'CV', 'role' => 'Active la validation croisée leave-one-out.', 'effect_if_increased' => 'TRUE renvoie des prédictions honnêtes mais plus de modèle réutilisable ; d’où les deux appels.', 'starting_value' => 'TRUE pour évaluer'],
                        ['name' => 'Species ~ .', 'role' => 'Formule : groupe à discriminer en fonction de toutes les autres colonnes.', 'effect_if_increased' => 'Ajouter des variables peu utiles augmente le risque de surapprentissage.', 'starting_value' => 'Toutes les mesures'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['acp', 'acp-interpreter-rediger', 'suivante'],
        ['acp-interpreter-rediger', 'acp', 'precedente'],
        ['acp-interpreter-rediger', 'hcpc', 'suivante'],
        ['acp-interpreter-rediger', 'acp-individus-supplementaires', 'suivante'],
        ['acp-individus-supplementaires', 'acp-interpreter-rediger', 'precedente'],
        ['acp-individus-supplementaires', 'afdm', 'suivante'],
        ['afc', 'khi-deux-independance', 'precedente'],
        ['afc', 'acm', 'alternative'],
        ['acm', 'afc', 'precedente'],
        ['acm', 'afdm', 'alternative'],
        ['afdm', 'acp', 'alternative'],
        ['afdm', 'acm', 'alternative'],
        ['cah', 'k-means', 'alternative'],
        ['cah', 'hcpc', 'suivante'],
        ['k-means', 'cah', 'alternative'],
        ['hcpc', 'acp-interpreter-rediger', 'precedente'],
        ['hcpc', 'cah', 'precedente'],
        ['analyse-discriminante-lda', 'regression-logistique', 'alternative'],
        ['analyse-discriminante-lda', 'acp', 'alternative'],
    ],
];
