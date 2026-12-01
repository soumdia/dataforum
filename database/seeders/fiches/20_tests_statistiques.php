<?php

// Lot 20 — Partie 5 : statistique inférentielle et tests (1).

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'logique-test-statistique',
            'title' => 'Logique d’un test statistique : H0, p-value, risques et puissance',
            'level' => 'debutant',
            'summary' => 'Comprendre ce que teste un test d’hypothèse, lire une p-value et anticiper la puissance avant de collecter les données.',
            'principle' => 'Un test statistique confronte deux hypothèses : H0 (hypothèse nulle, « pas d’effet », par exemple « la moyenne vaut 5 ») et H1 (hypothèse alternative, « il y a un effet »). On calcule une statistique de test, puis la p-value : la probabilité d’observer un écart au moins aussi grand que celui des données si H0 était vraie. Si la p-value est inférieure au seuil alpha choisi à l’avance (souvent 0,05), on rejette H0. Le risque alpha (erreur de première espèce) est de rejeter H0 alors qu’elle est vraie ; le risque bêta (erreur de seconde espèce) est de ne pas la rejeter alors qu’elle est fausse. La puissance vaut 1 − bêta : c’est la probabilité de détecter un effet qui existe réellement. Elle augmente avec la taille de l’effet et le nombre d’observations.',
            'when_to_use' => [
                'Vous devez trancher entre « pas d’effet » et « un effet » à partir d’un échantillon, avec un risque d’erreur contrôlé.',
                'Vous préparez une étude et voulez calculer combien d’observations sont nécessaires pour détecter un effet donné.',
                'Vous devez expliquer à un lecteur ce que signifie, et ce que ne signifie pas, une p-value.',
            ],
            'when_to_avoid' => [
                'Vous voulez mesurer l’importance pratique d’un effet : la p-value ne le fait pas, rapportez une taille d’effet et un intervalle de confiance.',
                'Les hypothèses du test choisi (indépendance des observations, normalité pour un test t sur petit échantillon) ne sont pas vérifiées.',
                'Vous avez déjà regardé les données et multipliez les tests jusqu’à obtenir p < 0,05 : la p-value perd alors son sens.',
            ],
            'result_reading' => 'La moyenne des dix plantes témoins (5,032) est comparée à la valeur de référence 5 : t = 0,174 avec 9 degrés de liberté et p-value = 0,866. Cette p-value est très supérieure à 0,05, donc on ne rejette pas H0 (« Rejet de H0 au seuil 5 % : False » en Python, FALSE en R). Cela ne prouve pas que la moyenne vaut exactement 5 : avec seulement dix observations, le test est peu puissant. Le calcul de puissance le confirme : pour un effet moyen d = 0,5, la puissance n’est que de 0,185 avec 10 observations par groupe et de 0,338 avec 20 ; il faut 63,8, donc 64 observations par groupe, pour atteindre 0,801, soit environ 80 %. Python et R donnent exactement les mêmes valeurs.',
            'report_sentence' => 'Le poids moyen des plantes témoins (5,03 ; n = 10) ne diffère pas significativement de la valeur de référence 5 (test t pour un échantillon : t(9) = 0,17 ; p = 0,866). Avec une puissance estimée à 18,5 % pour un effet d = 0,5, ce résultat non significatif ne permet pas de conclure à l’absence d’effet ; 64 observations par groupe seraient nécessaires pour une puissance de 80 %.',
            'common_errors' => [
                'Conclure qu’une p-value supérieure à 0,05 prouve H0 : elle signifie seulement que les données ne permettent pas de la rejeter.',
                'Lire la p-value comme « la probabilité que H0 soit vraie » : c’est la probabilité de données aussi extrêmes si H0 était vraie.',
                'Choisir le seuil alpha ou le sens du test (unilatéral ou bilatéral) après avoir vu les résultats.',
                'Confondre significativité statistique et importance pratique : avec un très grand échantillon, un écart minuscule devient significatif.',
                'Oublier de calculer la puissance avant l’étude, puis interpréter un résultat non significatif obtenu sur un petit échantillon.',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'etape-interpreter', 'outil-scipy', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['scipy', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
t = 0.174 ; ddl = 9 ; p-value = 0.866
Rejet de H0 au seuil 5 % : False
n = 10 par groupe -> puissance = 0.185
n = 20 par groupe -> puissance = 0.338
n = 64 par groupe -> puissance = 0.801
Effectif requis par groupe pour 80 % : 63.8
OUTPUT,
                    'code' => <<<'PY'
from scipy import stats
from statsmodels.stats.power import TTestIndPower

# Poids des plantes du groupe témoin (PlantGrowth, recopié depuis R).
temoin = [4.17, 5.58, 5.18, 6.11, 4.50, 4.61, 5.17, 4.53, 5.33, 5.14]

# H0 : la moyenne vaut 5 ; H1 : elle est différente de 5.
test = stats.ttest_1samp(temoin, popmean=5, alternative="two-sided")
print("t =", round(test.statistic, 3), "; ddl =", test.df, "; p-value =", round(test.pvalue, 3))
alpha = 0.05
print("Rejet de H0 au seuil 5 % :", test.pvalue < alpha)

# Puissance : probabilité de détecter un effet réel d = 0,5 (deux groupes).
analyse = TTestIndPower()
for n in [10, 20, 64]:
    puissance = analyse.power(effect_size=0.5, nobs1=n, alpha=alpha, ratio=1.0)
    print("n =", n, "par groupe -> puissance =", round(puissance, 3))
n_requis = analyse.solve_power(effect_size=0.5, alpha=alpha, power=0.8, ratio=1.0)
print("Effectif requis par groupe pour 80 % :", round(n_requis, 1))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'scipy.stats fournit les tests classiques ; TTestIndPower de statsmodels calcule la puissance d’un test t pour deux groupes indépendants.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Recopier les données', 'explanation' => 'Les dix poids du groupe témoin du jeu R PlantGrowth sont recopiés dans une liste : Python et R travaillent ainsi sur les mêmes valeurs.', 'line_start' => 4, 'line_end' => 5],
                        ['title' => 'Poser H0 et lancer le test', 'explanation' => 'ttest_1samp compare la moyenne de l’échantillon à popmean=5. L’objet renvoyé contient la statistique t, les degrés de liberté (n − 1 = 9) et la p-value.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Décider au seuil alpha', 'explanation' => 'alpha est fixé avant le test. La comparaison p-value < alpha donne la décision : True signifie « rejet de H0 », False « pas de rejet ».', 'line_start' => 10, 'line_end' => 11],
                        ['title' => 'Calculer la puissance', 'explanation' => 'power donne la probabilité de détecter un effet d = 0,5 pour plusieurs effectifs ; solve_power résout l’équation inverse et renvoie l’effectif nécessaire pour une puissance de 0,8.', 'line_start' => 13, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'popmean', 'role' => 'Valeur de la moyenne sous H0.', 'effect_if_increased' => 'Déplace la valeur de référence : plus elle s’éloigne de la moyenne observée, plus t est grand en valeur absolue.', 'starting_value' => 'La valeur théorique à tester, ici 5'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two-sided" (différente), "greater" (plus grande) ou "less" (plus petite).', 'effect_if_increased' => 'Un test unilatéral divise la p-value par deux dans le sens prévu, mais doit être choisi avant de voir les données.', 'starting_value' => '"two-sided"'],
                        ['name' => 'alpha', 'role' => 'Seuil de décision, égal au risque de première espèce accepté.', 'effect_if_increased' => 'Un alpha plus grand rejette H0 plus facilement : plus de faux positifs, mais une puissance plus élevée.', 'starting_value' => '0.05'],
                        ['name' => 'effect_size', 'role' => 'Taille d’effet standardisée d de Cohen (écart des moyennes divisé par l’écart-type).', 'effect_if_increased' => 'Un effet plus grand est plus facile à détecter : la puissance augmente et l’effectif requis diminue.', 'starting_value' => '0.5 (effet moyen)'],
                        ['name' => 'nobs1', 'role' => 'Nombre d’observations dans le premier groupe.', 'effect_if_increased' => 'Augmente la puissance du test.', 'starting_value' => 'L’effectif prévu'],
                        ['name' => 'power', 'role' => 'Puissance visée (1 − bêta) lorsqu’on cherche l’effectif avec solve_power.', 'effect_if_increased' => 'Une puissance visée plus élevée demande davantage d’observations.', 'starting_value' => '0.8'],
                        ['name' => 'ratio', 'role' => 'Rapport entre l’effectif du second groupe et celui du premier.', 'effect_if_increased' => 'Des groupes déséquilibrés sont moins efficaces à effectif total égal.', 'starting_value' => '1.0 (groupes de même taille)'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
t = 0.174 ; ddl = 9 ; p-value = 0.866
Rejet de H0 au seuil 5 % : FALSE
n = 10 par groupe -> puissance = 0.185
n = 20 par groupe -> puissance = 0.338
n = 64 par groupe -> puissance = 0.801
Effectif requis par groupe pour 80 % : 63.8
OUTPUT,
                    'code' => <<<'R'
temoin <- PlantGrowth$weight[PlantGrowth$group == "ctrl"] # Poids du groupe témoin.

# H0 : la moyenne vaut 5 ; H1 : elle est différente de 5.
test <- t.test(temoin, mu = 5, alternative = "two.sided", conf.level = 0.95)
cat("t =", round(test$statistic, 3), "; ddl =", test$parameter,
    "; p-value =", round(test$p.value, 3), "\n")
alpha <- 0.05
cat("Rejet de H0 au seuil 5 % :", test$p.value < alpha, "\n")

# Puissance : probabilité de détecter un effet réel d = 0,5 (deux groupes).
for (n in c(10, 20, 64)) {
  puissance <- power.t.test(n = n, delta = 0.5, sd = 1, sig.level = alpha,
                            type = "two.sample", strict = TRUE)$power
  cat("n =", n, "par groupe -> puissance =", round(puissance, 3), "\n")
}
requis <- power.t.test(delta = 0.5, sd = 1, sig.level = alpha, power = 0.8, strict = TRUE)
cat("Effectif requis par groupe pour 80 % :", round(requis$n, 1), "\n")
R,
                    'explanations' => [
                        ['title' => 'Extraire le groupe témoin', 'explanation' => 'PlantGrowth est intégré à R ; on garde les dix poids du groupe "ctrl".', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Poser H0 et lancer le test', 'explanation' => 't.test compare la moyenne à mu = 5. statistic contient t, parameter les degrés de liberté et p.value la p-value.', 'line_start' => 3, 'line_end' => 6],
                        ['title' => 'Décider au seuil alpha', 'explanation' => 'La comparaison p.value < alpha renvoie TRUE (rejet de H0) ou FALSE (pas de rejet).', 'line_start' => 7, 'line_end' => 8],
                        ['title' => 'Calculer la puissance', 'explanation' => 'power.t.test calcule la puissance quand n est fourni, ou l’effectif quand power est fourni. Avec delta = 0.5 et sd = 1, l’effet standardisé vaut 0,5, comme en Python.', 'line_start' => 10, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'mu', 'role' => 'Valeur de la moyenne sous H0.', 'effect_if_increased' => 'Plus elle s’éloigne de la moyenne observée, plus t est grand en valeur absolue.', 'starting_value' => 'La valeur théorique, ici 5'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two.sided", "greater" ou "less".', 'effect_if_increased' => 'Un test unilatéral est plus puissant dans le sens prévu, mais doit être décidé avant l’analyse.', 'starting_value' => '"two.sided"'],
                        ['name' => 'conf.level', 'role' => 'Niveau de confiance de l’intervalle renvoyé avec le test.', 'effect_if_increased' => 'Un niveau plus élevé donne un intervalle plus large.', 'starting_value' => '0.95'],
                        ['name' => 'delta et sd', 'role' => 'Écart de moyennes à détecter et écart-type supposé ; leur rapport est la taille d’effet.', 'effect_if_increased' => 'Un delta plus grand (ou un sd plus petit) augmente la puissance.', 'starting_value' => 'delta = 0.5, sd = 1'],
                        ['name' => 'sig.level', 'role' => 'Risque alpha utilisé dans le calcul de puissance.', 'effect_if_increased' => 'Un seuil plus élevé augmente la puissance, mais aussi le risque de faux positif.', 'starting_value' => '0.05'],
                        ['name' => 'power', 'role' => 'Puissance visée ; si elle est fournie sans n, la fonction calcule l’effectif.', 'effect_if_increased' => 'Demande plus d’observations.', 'starting_value' => '0.8'],
                        ['name' => 'type et strict', 'role' => 'type = "two.sample" indique deux groupes indépendants ; strict = TRUE compte les deux queues de la loi, comme statsmodels.', 'effect_if_increased' => 'strict = FALSE ignore la queue opposée et donne une puissance très légèrement plus faible pour les petits effets.', 'starting_value' => '"two.sample", TRUE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tests-normalite',
            'title' => 'Tester la normalité : Shapiro-Wilk, Lilliefors et QQ-plot',
            'level' => 'debutant',
            'summary' => 'Vérifier si une variable ou des résidus sont compatibles avec une loi normale, avant un test t ou une ANOVA.',
            'principle' => 'Beaucoup de tests (test t, ANOVA, régression linéaire) supposent que les données, ou les résidus, suivent une loi normale. Un test de normalité pose H0 : « les données viennent d’une loi normale ». Le test de Shapiro-Wilk compare les valeurs triées à celles attendues sous une loi normale ; sa statistique W vaut 1 pour un ajustement parfait. Le test de Kolmogorov-Smirnov mesure le plus grand écart D entre la fonction de répartition observée et celle de la loi normale ; quand la moyenne et l’écart-type sont estimés sur les données, on utilise sa correction de Lilliefors. Le QQ-plot (diagramme quantile-quantile) place les quantiles observés face aux quantiles théoriques : des points alignés sur la droite indiquent une distribution proche de la normale, une courbe en S ou des extrémités qui s’écartent révèlent des queues trop lourdes, une asymétrie ou plusieurs sous-populations.',
            'when_to_use' => [
                'Avant un test t ou une ANOVA sur de petits échantillons, pour vérifier l’hypothèse de normalité de chaque groupe ou des résidus.',
                'Pour documenter dans un rapport le choix entre un test paramétrique et un test non paramétrique.',
                'En complément d’un histogramme et d’un QQ-plot, pour objectiver une impression visuelle.',
            ],
            'when_to_avoid' => [
                'Sur de très grands échantillons (plusieurs milliers d’observations) : le moindre écart devient significatif, fiez-vous plutôt au QQ-plot.',
                'Sur de très petits échantillons (moins de 10 valeurs) : le test manque de puissance et ne détecte presque rien.',
                'Pour tester la variable brute alors que le modèle suppose la normalité des résidus (régression, ANOVA) : testez les résidus.',
            ],
            'result_reading' => 'Pour la longueur des sépales des 50 setosa, W = 0,978 (p = 0,46) et D = 0,115 (p = 0,0969) : aucun des deux tests ne rejette la normalité au seuil de 5 %, et l’asymétrie est faible (0,116). Pour la longueur des pétales des 150 fleurs, W = 0,876 (p = 7,41e-10) et D = 0,198 (p = 7,90e-16) : la normalité est nettement rejetée. L’asymétrie n’est pourtant que de −0,272 : le problème vient d’une distribution bimodale, les setosa ayant des pétales bien plus courts que les deux autres espèces. Sur un QQ-plot, on verrait les points des setosa former un palier sous la droite. Python et R donnent les mêmes statistiques et les mêmes p-values.',
            'report_sentence' => 'La longueur des sépales des iris setosa est compatible avec une loi normale (Shapiro-Wilk : W = 0,978 ; n = 50 ; p = 0,46 ; Lilliefors : D = 0,115 ; p = 0,097), contrairement à la longueur des pétales sur l’ensemble des fleurs (W = 0,876 ; n = 150 ; p < 0,001), dont la distribution est bimodale.',
            'common_errors' => [
                'Conclure que les données sont normales parce que p > 0,05 : le test ne prouve pas H0, il ne détecte simplement pas d’écart.',
                'Utiliser le test de Kolmogorov-Smirnov classique avec la moyenne et l’écart-type estimés sur les mêmes données, au lieu de la correction de Lilliefors.',
                'Tester la normalité de toutes les observations mélangées alors que l’hypothèse porte sur chaque groupe ou sur les résidus.',
                'Rejeter un test t sur un grand échantillon à cause d’un Shapiro significatif, alors que le théorème central limite rend le test robuste.',
                'Se passer du QQ-plot : un test donne une décision binaire, le graphique montre la nature de l’écart (asymétrie, queues, bimodalité).',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'distribution',
            'taxonomies' => ['domaine-statistique', 'objectif-decrire', 'etape-explorer', 'outil-scipy', 'outil-statsmodels', 'outil-scikit-learn', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['scipy', 'statsmodels', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'statsmodels 0.15.0', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'statsmodels 0.15.0', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Sepal.Length setosa (n = 50 )
  Shapiro-Wilk : W = 0.978 ; p-value = 4.60e-01
  Lilliefors   : D = 0.115 ; p-value = 9.69e-02
  Asymétrie = 0.116
Petal.Length (150 fleurs) (n = 150 )
  Shapiro-Wilk : W = 0.876 ; p-value = 7.41e-10
  Lilliefors   : D = 0.198 ; p-value = 7.90e-16
  Asymétrie = -0.272
OUTPUT,
                    'code' => <<<'PY'
from scipy import stats
from sklearn.datasets import load_iris
from statsmodels.stats.diagnostic import lilliefors

iris = load_iris(as_frame=True).frame
series = {
    "Sepal.Length setosa": iris.loc[iris["target"] == 0, "sepal length (cm)"],
    "Petal.Length (150 fleurs)": iris["petal length (cm)"],
}

for nom, x in series.items():
    # H0 : les données suivent une loi normale.
    shapiro = stats.shapiro(x)
    ks_stat, ks_p = lilliefors(x, dist="norm", pvalmethod="approx")
    print(nom, "(n =", len(x), ")")
    print("  Shapiro-Wilk : W =", round(shapiro.statistic, 3), "; p-value =", f"{shapiro.pvalue:.2e}")
    print("  Lilliefors   : D =", round(ks_stat, 3), "; p-value =", f"{ks_p:.2e}")
    print("  Asymétrie =", round(stats.skew(x), 3))
# QQ-plot (non affiché ici) : stats.probplot(x, dist="norm", plot=plt)
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'scipy.stats fournit Shapiro-Wilk et l’asymétrie, statsmodels le test de Lilliefors, scikit-learn le jeu Iris (identique à celui de R).', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Choisir deux variables contrastées', 'explanation' => 'La longueur des sépales d’une seule espèce (target == 0, setosa) et la longueur des pétales des trois espèces mélangées, pour comparer un cas normal et un cas qui ne l’est pas.', 'line_start' => 5, 'line_end' => 9],
                        ['title' => 'Lancer les deux tests', 'explanation' => 'shapiro renvoie W et sa p-value ; lilliefors renvoie la statistique D de Kolmogorov-Smirnov et une p-value corrigée car la moyenne et l’écart-type sont estimés sur les données.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Afficher les résultats', 'explanation' => 'Les p-values sont écrites en notation scientifique (.2e) car certaines sont minuscules. stats.skew mesure l’asymétrie : 0 pour une distribution symétrique.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Prévoir le QQ-plot', 'explanation' => 'Le commentaire indique la commande du QQ-plot ; il n’est pas affiché ici, mais il reste indispensable pour comprendre la nature d’un écart à la normalité.', 'line_start' => 19, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'dist', 'role' => 'Loi théorique testée par lilliefors : "norm" pour la loi normale, "exp" pour l’exponentielle.', 'effect_if_increased' => 'Changer de loi change la question posée.', 'starting_value' => '"norm"'],
                        ['name' => 'pvalmethod', 'role' => 'Méthode de calcul de la p-value de Lilliefors : "approx" (formule de Dallal-Wilkinson, comme nortest) ou "table".', 'effect_if_increased' => '"table" interpole dans une table et borne les p-values ; "approx" donne des valeurs continues comparables à R.', 'starting_value' => '"approx"'],
                        ['name' => 'as_frame', 'role' => 'Demande à load_iris un DataFrame pandas avec des noms de colonnes.', 'effect_if_increased' => 'False renvoie des tableaux NumPy sans noms de colonnes.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-nortest',
                    'language' => 'r',
                    'libraries' => ['nortest', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'nortest 1.0-4'],
                    'tested_versions' => ['R 4.5.2', 'nortest 1.0-4'],
                    'sample_output' => <<<'OUTPUT'
Sepal.Length setosa (n = 50 )
  Shapiro-Wilk : W = 0.978 ; p-value = 4.60e-01
  Lilliefors   : D = 0.115 ; p-value = 9.69e-02
  Asymétrie = 0.116
Petal.Length (150 fleurs) (n = 150 )
  Shapiro-Wilk : W = 0.876 ; p-value = 7.41e-10
  Lilliefors   : D = 0.198 ; p-value = 7.90e-16
  Asymétrie = -0.272
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(nortest))

series <- list(
  "Sepal.Length setosa" = iris$Sepal.Length[iris$Species == "setosa"],
  "Petal.Length (150 fleurs)" = iris$Petal.Length
)

for (nom in names(series)) {
  x <- series[[nom]]
  # H0 : les données suivent une loi normale.
  shapiro <- shapiro.test(x)
  lillie <- lillie.test(x)
  cat(nom, "(n =", length(x), ")\n")
  cat("  Shapiro-Wilk : W =", round(shapiro$statistic, 3), "; p-value =", formatC(shapiro$p.value, format = "e", digits = 2), "\n")
  cat("  Lilliefors   : D =", round(lillie$statistic, 3), "; p-value =", formatC(lillie$p.value, format = "e", digits = 2), "\n")
  asymetrie <- mean((x - mean(x))^3) / mean((x - mean(x))^2)^1.5
  cat("  Asymétrie =", round(asymetrie, 3), "\n")
}
# QQ-plot (non affiché ici) : qqnorm(x); qqline(x)
R,
                    'explanations' => [
                        ['title' => 'Charger nortest', 'explanation' => 'nortest fournit lillie.test, le test de Kolmogorov-Smirnov avec correction de Lilliefors ; shapiro.test est inclus dans R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Choisir deux variables contrastées', 'explanation' => 'Une liste nommée réunit la longueur des sépales des setosa et la longueur des pétales des 150 fleurs.', 'line_start' => 3, 'line_end' => 6],
                        ['title' => 'Lancer les deux tests', 'explanation' => 'Pour chaque variable, shapiro.test calcule W et lillie.test calcule D ; chacun renvoie sa p-value dans p.value.', 'line_start' => 8, 'line_end' => 12],
                        ['title' => 'Afficher et mesurer l’asymétrie', 'explanation' => 'formatC(…, format = "e", digits = 2) écrit les p-values en notation scientifique. L’asymétrie est calculée à la main avec la même formule que scipy.stats.skew.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'Prévoir le QQ-plot', 'explanation' => 'qqnorm trace les quantiles observés face aux quantiles théoriques et qqline ajoute la droite de référence ; le graphique n’est pas produit ici.', 'line_start' => 19, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'shapiro.test(x)', 'role' => 'Test de Shapiro-Wilk ; x doit contenir entre 3 et 5 000 valeurs.', 'effect_if_increased' => 'Plus x est grand, plus le test détecte de petits écarts à la normalité.', 'starting_value' => 'Un vecteur numérique sans NA'],
                        ['name' => 'lillie.test(x)', 'role' => 'Test de Lilliefors : Kolmogorov-Smirnov avec moyenne et écart-type estimés.', 'effect_if_increased' => 'Moins puissant que Shapiro-Wilk, mais sensible au centre de la distribution.', 'starting_value' => 'Un vecteur numérique de plus de 4 valeurs'],
                        ['name' => 'digits', 'role' => 'Nombre de chiffres après la virgule dans formatC.', 'effect_if_increased' => 'Affiche plus de décimales, sans changer le calcul.', 'starting_value' => '2'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'egalite-variances',
            'title' => 'Tester l’égalité des variances : Fisher, Levene, Bartlett',
            'level' => 'intermediaire',
            'summary' => 'Vérifier si plusieurs groupes ont la même dispersion avant un test t de Student ou une ANOVA classique.',
            'principle' => 'Le test t de Student et l’ANOVA classique supposent l’homoscédasticité (égalité des variances) entre les groupes. Ces tests posent H0 : « toutes les variances sont égales ». Le test F de Fisher compare deux groupes par le rapport de leurs variances ; il est très sensible à la non-normalité. Le test de Bartlett généralise cette idée à plusieurs groupes, mais il exige lui aussi des données normales. Le test de Levene fait une ANOVA sur les écarts absolus à la moyenne, ou à la médiane dans sa version robuste dite de Brown-Forsythe : c’est le choix par défaut quand la normalité est douteuse.',
            'when_to_use' => [
                'Avant un test t de Student ou une ANOVA classique, pour vérifier l’hypothèse d’égalité des variances.',
                'Lorsque la dispersion elle-même est la question : un procédé est-il plus régulier qu’un autre ?',
                'Pour justifier dans un rapport le choix d’un test de Welch plutôt que de Student.',
            ],
            'when_to_avoid' => [
                'Les données ne sont pas normales : n’utilisez ni Fisher ni Bartlett, préférez Levene centré sur la médiane.',
                'Les groupes sont très petits (moins de 5 observations) : ces tests manquent de puissance.',
                'Vous comparez deux moyennes : utilisez directement le test de Welch, robuste aux variances inégales, plutôt qu’un pré-test.',
            ],
            'result_reading' => 'La variance de la longueur des odontoblastes vaut 43,63 avec le jus d’orange (OJ) et 68,33 avec l’acide ascorbique (VC). Le rapport F = 0,639 (29 et 29 ddl) donne p = 0,2331 ; le test de Levene (F = 1,214 ; 1 et 58 ddl ; p = 0,2752) et celui de Bartlett (K² = 1,422 ; 1 ddl ; p = 0,2331) vont dans le même sens : aucun ne rejette l’égalité des variances au seuil de 5 %. Avec deux groupes, Fisher et Bartlett donnent ici la même p-value. Attention : chaque groupe mélange trois doses de vitamine C, ce qui gonfle la variance ; et l’absence de rejet ne prouve pas que les variances sont égales. Python et R concordent.',
            'report_sentence' => 'L’égalité des variances de la longueur des odontoblastes entre les suppléments OJ (s² = 43,6) et VC (s² = 68,3) n’est pas rejetée (Levene, version médiane : F(1, 58) = 1,21 ; p = 0,275 ; test F de Fisher : F(29, 29) = 0,64 ; p = 0,233).',
            'common_errors' => [
                'Conclure que les variances sont égales parce que p > 0,05 : le test ne prouve pas H0, surtout avec de petits groupes.',
                'Utiliser Fisher ou Bartlett sur des données non normales : ils rejettent alors H0 à tort beaucoup trop souvent.',
                'Oublier que Levene en R (car) est centré sur la médiane par défaut, alors que d’autres logiciels le centrent sur la moyenne : précisez la version utilisée.',
                'Enchaîner systématiquement un pré-test de variances puis Student ou Welch : ce choix en deux temps fausse le risque alpha global.',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-explorer', 'outil-scipy', 'outil-r-base', 'outil-car'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Variances OJ / VC : 43.63 / 68.33
Fisher   : F = 0.639 ; ddl = 29 et 29 ; p-value = 0.2331
Levene   : F = 1.214 ; ddl = 1 et 58 ; p-value = 0.2752
Bartlett : K2 = 1.422 ; ddl = 1 ; p-value = 0.2331
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from scipy import stats

# Longueur des odontoblastes (ToothGrowth, recopié depuis R) selon le supplément.
oj = np.array([15.2, 21.5, 17.6, 9.7, 14.5, 10, 8.2, 9.4, 16.5, 9.7, 19.7, 23.3, 23.6, 26.4, 20,
               25.2, 25.8, 21.2, 14.5, 27.3, 25.5, 26.4, 22.4, 24.5, 24.8, 30.9, 26.4, 27.3, 29.4, 23])
vc = np.array([4.2, 11.5, 7.3, 5.8, 6.4, 10, 11.2, 11.2, 5.2, 7, 16.5, 16.5, 15.2, 17.3, 22.5,
               17.3, 13.6, 14.5, 18.8, 15.5, 23.6, 18.5, 33.9, 25.5, 26.4, 32.5, 26.7, 21.5, 23.3, 29.5])
print("Variances OJ / VC :", round(oj.var(ddof=1), 2), "/", round(vc.var(ddof=1), 2))

# Test F de Fisher : rapport des variances, bilatéral (H0 : variances égales).
f = oj.var(ddof=1) / vc.var(ddof=1)
ddl1, ddl2 = len(oj) - 1, len(vc) - 1
p_f = 2 * min(stats.f.cdf(f, ddl1, ddl2), stats.f.sf(f, ddl1, ddl2))
print("Fisher   : F =", round(f, 3), "; ddl =", ddl1, "et", ddl2, "; p-value =", round(p_f, 4))

levene = stats.levene(oj, vc, center="median")  # Variante robuste (Brown-Forsythe).
print("Levene   : F =", round(levene.statistic, 3), "; ddl = 1 et", len(oj) + len(vc) - 2,
      "; p-value =", round(levene.pvalue, 4))
bartlett = stats.bartlett(oj, vc)
print("Bartlett : K2 =", round(bartlett.statistic, 3), "; ddl = 1 ; p-value =", round(bartlett.pvalue, 4))
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Les 60 longueurs du jeu R ToothGrowth sont recopiées en deux tableaux NumPy, un par supplément (OJ et VC), pour obtenir les mêmes résultats qu’en R.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Comparer les variances observées', 'explanation' => 'var(ddof=1) calcule la variance d’échantillon (division par n − 1), comme la fonction var de R.', 'line_start' => 9, 'line_end' => 9],
                        ['title' => 'Test F de Fisher à la main', 'explanation' => 'SciPy n’a pas d’équivalent direct de var.test : on calcule le rapport des variances, puis la p-value bilatérale avec la loi F à (29, 29) degrés de liberté, en doublant la plus petite des deux queues.', 'line_start' => 11, 'line_end' => 15],
                        ['title' => 'Tests de Levene et de Bartlett', 'explanation' => 'levene avec center="median" donne la version robuste de Brown-Forsythe ; bartlett suppose la normalité. Les deux acceptent plus de deux groupes : stats.levene(g1, g2, g3).', 'line_start' => 17, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'ddof', 'role' => 'Correction des degrés de liberté dans le calcul de la variance.', 'effect_if_increased' => 'ddof=1 divise par n − 1 (variance d’échantillon) ; ddof=0 divise par n et sous-estime la variance.', 'starting_value' => '1'],
                        ['name' => 'center', 'role' => 'Centre utilisé par Levene pour calculer les écarts absolus : "median", "mean" ou "trimmed".', 'effect_if_increased' => '"median" est plus robuste aux distributions asymétriques ; "mean" correspond au test de Levene d’origine.', 'starting_value' => '"median"'],
                        ['name' => 'stats.f.cdf / stats.f.sf', 'role' => 'Probabilités à gauche et à droite de la loi F ; leur minimum doublé donne la p-value bilatérale.', 'effect_if_increased' => 'Utiliser une seule queue donnerait un test unilatéral.', 'starting_value' => 'Les deux, pour un test bilatéral'],
                    ],
                ],
                [
                    'slug' => 'r-car',
                    'language' => 'r',
                    'libraries' => ['car', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'car 3.1.3'],
                    'tested_versions' => ['R 4.5.2', 'car 3.1.3'],
                    'sample_output' => <<<'OUTPUT'
Variances OJ / VC : 43.63 / 68.33
Fisher   : F = 0.639 ; ddl = 29 et 29 ; p-value = 0.2331
Levene   : F = 1.214 ; ddl = 1 et 58 ; p-value = 0.2752
Bartlett : K2 = 1.422 ; ddl = 1 ; p-value = 0.2331
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(car))

donnees <- ToothGrowth # Longueur des odontoblastes selon le supplément (OJ ou VC).
variances <- tapply(donnees$len, donnees$supp, var)
cat("Variances OJ / VC :", round(variances["OJ"], 2), "/", round(variances["VC"], 2), "\n")

# Test F de Fisher : rapport des variances (H0 : variances égales).
fisher <- var.test(len ~ supp, data = donnees, ratio = 1, alternative = "two.sided")
cat("Fisher   : F =", round(fisher$statistic, 3), "; ddl =", fisher$parameter[1], "et",
    fisher$parameter[2], "; p-value =", round(fisher$p.value, 4), "\n")

levene <- leveneTest(len ~ supp, data = donnees, center = median) # Brown-Forsythe.
cat("Levene   : F =", round(levene[1, "F value"], 3), "; ddl =", levene[1, "Df"], "et",
    levene[2, "Df"], "; p-value =", round(levene[1, "Pr(>F)"], 4), "\n")

bartlett <- bartlett.test(len ~ supp, data = donnees)
cat("Bartlett : K2 =", round(bartlett$statistic, 3), "; ddl =", bartlett$parameter,
    "; p-value =", round(bartlett$p.value, 4), "\n")
R,
                    'explanations' => [
                        ['title' => 'Charger car', 'explanation' => 'Le package car fournit leveneTest ; var.test et bartlett.test sont inclus dans R.', 'line_start' => 1, 'line_end' => 1],
                        ['title' => 'Comparer les variances observées', 'explanation' => 'tapply applique var à la longueur len pour chaque niveau du facteur supp.', 'line_start' => 3, 'line_end' => 5],
                        ['title' => 'Test F de Fisher', 'explanation' => 'var.test divise la variance de OJ (premier niveau) par celle de VC. parameter contient les deux degrés de liberté.', 'line_start' => 7, 'line_end' => 10],
                        ['title' => 'Test de Levene', 'explanation' => 'leveneTest renvoie un tableau d’ANOVA : la première ligne porte F, son ddl et la p-value, la seconde le ddl résiduel.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Test de Bartlett', 'explanation' => 'bartlett.test accepte la même formule et fonctionne avec deux groupes ou plus ; il suppose la normalité dans chaque groupe.', 'line_start' => 16, 'line_end' => 18],
                    ],
                    'parameters' => [
                        ['name' => 'ratio', 'role' => 'Rapport de variances supposé sous H0 dans var.test.', 'effect_if_increased' => 'Teste un autre rapport que l’égalité ; 1 correspond à des variances égales.', 'starting_value' => '1'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two.sided", "less" ou "greater".', 'effect_if_increased' => 'Un test unilatéral ne regarde qu’un sens et doit être décidé à l’avance.', 'starting_value' => '"two.sided"'],
                        ['name' => 'center', 'role' => 'Centre utilisé par leveneTest : median (défaut) ou mean.', 'effect_if_increased' => 'median est robuste à l’asymétrie ; mean reproduit le test de Levene d’origine.', 'starting_value' => 'median'],
                        ['name' => 'formule len ~ supp', 'role' => 'Variable mesurée à gauche, facteur de groupes à droite.', 'effect_if_increased' => 'Un facteur à plus de deux niveaux est accepté par Levene et Bartlett, pas par var.test.', 'starting_value' => 'réponse ~ groupe'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'comparer-deux-moyennes',
            'title' => 'Comparer deux moyennes : test t de Student, de Welch et apparié',
            'level' => 'debutant',
            'summary' => 'Tester si la moyenne d’une variable diffère entre deux groupes, indépendants ou appariés.',
            'principle' => 'Le test t compare deux moyennes en rapportant leur écart à son incertitude (l’erreur standard). H0 : « les deux moyennes sont égales ». Le test de Student pour groupes indépendants suppose des variances égales ; le test de Welch corrige les degrés de liberté et reste valable quand les variances diffèrent : c’est le choix par défaut recommandé. Si les mêmes individus sont mesurés deux fois (avant et après, œil gauche et œil droit), les données sont appariées : on utilise le test t apparié, qui travaille sur les différences individuelles. Dans tous les cas, les observations doivent être indépendantes entre individus et la moyenne doit être une bonne description : normalité approximative dans chaque groupe, ou effectifs suffisants (au moins une trentaine par groupe).',
            'when_to_use' => [
                'Vous comparez une variable numérique entre exactement deux groupes (traitement et témoin, deux suppléments, deux versions d’un site).',
                'Les distributions sont à peu près normales, ou chaque groupe compte au moins une trentaine d’observations.',
                'Vous disposez de mesures avant et après sur les mêmes individus (test apparié).',
            ],
            'when_to_avoid' => [
                'Vous avez plus de deux groupes : utilisez une ANOVA plutôt que plusieurs tests t, qui gonfleraient le risque alpha.',
                'Les petits groupes sont très asymétriques ou contiennent des valeurs aberrantes : préférez un test de Mann-Whitney ou de Wilcoxon.',
                'Les observations ne sont pas indépendantes (mesures répétées traitées comme des groupes indépendants, grappes) : utilisez un test apparié ou un modèle mixte.',
            ],
            'result_reading' => 'La longueur moyenne des odontoblastes vaut 20,663 avec le jus d’orange (OJ) et 16,963 avec l’acide ascorbique (VC), soit un écart de 3,7. Le test de Welch donne t = 1,915 avec 55,31 degrés de liberté et p = 0,0606 : au seuil de 5 %, on ne rejette pas l’égalité des moyennes. L’intervalle de confiance à 95 % de la différence, de −0,171 à 7,571, contient 0, ce qui est cohérent. Le test de Student (58 ddl, p = 0,0604) conduit à la même conclusion, car les variances sont proches. Le test unilatéral (p = 0,0303) serait significatif, mais il n’est légitime que si l’hypothèse « OJ > VC » a été fixée avant de voir les données. Python et R donnent les mêmes valeurs.',
            'report_sentence' => 'La longueur moyenne des odontoblastes ne diffère pas significativement entre le jus d’orange (M = 20,66) et l’acide ascorbique (M = 16,96) (test t de Welch : t(55,3) = 1,92 ; p = 0,061 ; IC 95 % de la différence : [−0,17 ; 7,57]).',
            'common_errors' => [
                'Conclure que les moyennes sont égales parce que p > 0,05 : avec p = 0,06 et un intervalle de −0,17 à 7,57, un écart important reste plausible.',
                'Utiliser un test pour groupes indépendants sur des mesures appariées (ou l’inverse) : la p-value obtenue est fausse.',
                'Choisir un test unilatéral après avoir vu le sens de l’écart, pour diviser la p-value par deux.',
                'Imposer Student (var.equal = TRUE, equal_var=True) sans raison : Welch perd très peu quand les variances sont égales et protège quand elles diffèrent.',
                'Oublier de rapporter l’écart des moyennes et son intervalle de confiance, seuls à renseigner sur l’ampleur de l’effet.',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Moyennes OJ / VC : 20.663 / 16.963
Welch   : t = 1.915 ; ddl = 55.31 ; p-value = 0.0606
  IC 95 % de la différence : -0.171 à 7.571
Student : t = 1.915 ; ddl = 58 ; p-value = 0.0604
Welch unilatéral : p-value = 0.0303
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from scipy import stats

# Longueur des odontoblastes (ToothGrowth, recopié depuis R) selon le supplément.
oj = np.array([15.2, 21.5, 17.6, 9.7, 14.5, 10, 8.2, 9.4, 16.5, 9.7, 19.7, 23.3, 23.6, 26.4, 20,
               25.2, 25.8, 21.2, 14.5, 27.3, 25.5, 26.4, 22.4, 24.5, 24.8, 30.9, 26.4, 27.3, 29.4, 23])
vc = np.array([4.2, 11.5, 7.3, 5.8, 6.4, 10, 11.2, 11.2, 5.2, 7, 16.5, 16.5, 15.2, 17.3, 22.5,
               17.3, 13.6, 14.5, 18.8, 15.5, 23.6, 18.5, 33.9, 25.5, 26.4, 32.5, 26.7, 21.5, 23.3, 29.5])
print("Moyennes OJ / VC :", round(oj.mean(), 3), "/", round(vc.mean(), 3))

# H0 : mêmes moyennes ; H1 : moyennes différentes (test bilatéral).
welch = stats.ttest_ind(oj, vc, equal_var=False, alternative="two-sided")
ic = welch.confidence_interval(confidence_level=0.95)
print("Welch   : t =", round(welch.statistic, 3), "; ddl =", round(welch.df, 2),
      "; p-value =", round(welch.pvalue, 4))
print("  IC 95 % de la différence :", round(ic.low, 3), "à", round(ic.high, 3))

student = stats.ttest_ind(oj, vc, equal_var=True, alternative="two-sided")
print("Student : t =", round(student.statistic, 3), "; ddl =", int(student.df),
      "; p-value =", round(student.pvalue, 4))

# Test unilatéral (H1 : OJ > VC), à décider AVANT de voir les données.
unilateral = stats.ttest_ind(oj, vc, equal_var=False, alternative="greater")
print("Welch unilatéral : p-value =", round(unilateral.pvalue, 4))
# Mêmes sujets mesurés deux fois : stats.ttest_rel(avant, apres), test apparié.
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Les longueurs du jeu R ToothGrowth sont recopiées en deux tableaux, un par supplément ; les 30 cobayes de chaque groupe sont différents, les groupes sont donc indépendants.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Test de Welch et intervalle de confiance', 'explanation' => 'ttest_ind avec equal_var=False applique la correction de Welch ; confidence_interval renvoie l’intervalle de confiance de la différence des moyennes (OJ − VC).', 'line_start' => 11, 'line_end' => 16],
                        ['title' => 'Test de Student', 'explanation' => 'equal_var=True suppose des variances égales : les degrés de liberté valent alors n1 + n2 − 2 = 58.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Test unilatéral', 'explanation' => 'alternative="greater" teste H1 : moyenne OJ > moyenne VC. Sa p-value est la moitié de la bilatérale quand l’écart va dans le sens prévu.', 'line_start' => 22, 'line_end' => 24],
                        ['title' => 'Cas apparié', 'explanation' => 'Si les mêmes individus étaient mesurés deux fois, on utiliserait ttest_rel, qui teste la moyenne des différences individuelles.', 'line_start' => 25, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'equal_var', 'role' => 'False applique le test de Welch, True le test de Student à variances égales.', 'effect_if_increased' => 'True augmente les ddl ; si les variances diffèrent vraiment, la p-value devient trompeuse.', 'starting_value' => 'False'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two-sided", "greater" (premier groupe plus grand) ou "less".', 'effect_if_increased' => 'Un test unilatéral est plus puissant dans le sens prévu et aveugle dans l’autre.', 'starting_value' => '"two-sided"'],
                        ['name' => 'confidence_level', 'role' => 'Niveau de confiance de l’intervalle de la différence des moyennes.', 'effect_if_increased' => 'Un niveau plus élevé donne un intervalle plus large.', 'starting_value' => '0.95'],
                        ['name' => 'ttest_rel', 'role' => 'Test t apparié : les deux tableaux doivent avoir la même longueur et le même ordre d’individus.', 'effect_if_increased' => 'Plus les mesures d’un même individu sont corrélées, plus le test apparié gagne en puissance.', 'starting_value' => 'Pour des mesures avant / après'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Moyennes OJ / VC : 20.663 / 16.963
Welch   : t = 1.915 ; ddl = 55.31 ; p-value = 0.0606
  IC 95 % de la différence : -0.171 à 7.571
Student : t = 1.915 ; ddl = 58 ; p-value = 0.0604
Welch unilatéral : p-value = 0.0303
OUTPUT,
                    'code' => <<<'R'
donnees <- ToothGrowth # Longueur des odontoblastes selon le supplément (OJ ou VC).
moyennes <- tapply(donnees$len, donnees$supp, mean)
cat("Moyennes OJ / VC :", round(moyennes["OJ"], 3), "/", round(moyennes["VC"], 3), "\n")

# H0 : mêmes moyennes ; H1 : moyennes différentes (test bilatéral).
welch <- t.test(len ~ supp, data = donnees, var.equal = FALSE,
                alternative = "two.sided", conf.level = 0.95)
cat("Welch   : t =", round(welch$statistic, 3), "; ddl =", round(welch$parameter, 2),
    "; p-value =", round(welch$p.value, 4), "\n")
cat("  IC 95 % de la différence :", round(welch$conf.int[1], 3), "à",
    round(welch$conf.int[2], 3), "\n")

student <- t.test(len ~ supp, data = donnees, var.equal = TRUE)
cat("Student : t =", round(student$statistic, 3), "; ddl =", round(student$parameter, 2),
    "; p-value =", round(student$p.value, 4), "\n")

# Test unilatéral (H1 : OJ > VC), à décider AVANT de voir les données.
unilateral <- t.test(len ~ supp, data = donnees, alternative = "greater")
cat("Welch unilatéral : p-value =", round(unilateral$p.value, 4), "\n")
# Mêmes sujets mesurés deux fois : t.test(avant, apres, paired = TRUE), test apparié.
R,
                    'explanations' => [
                        ['title' => 'Décrire les groupes', 'explanation' => 'ToothGrowth est intégré à R ; tapply calcule la moyenne de len pour chaque supplément.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Test de Welch et intervalle de confiance', 'explanation' => 'La formule len ~ supp compare les deux niveaux de supp. var.equal = FALSE (valeur par défaut) applique Welch ; conf.int contient l’intervalle de la différence OJ − VC.', 'line_start' => 5, 'line_end' => 11],
                        ['title' => 'Test de Student', 'explanation' => 'var.equal = TRUE suppose des variances égales et utilise 58 degrés de liberté.', 'line_start' => 13, 'line_end' => 15],
                        ['title' => 'Test unilatéral', 'explanation' => 'alternative = "greater" teste H1 : moyenne du premier niveau (OJ) > moyenne du second (VC).', 'line_start' => 17, 'line_end' => 19],
                        ['title' => 'Cas apparié', 'explanation' => 'Pour des mesures répétées sur les mêmes individus, on passe deux vecteurs alignés et paired = TRUE ; la formule n’accepte plus paired depuis R 4.4.', 'line_start' => 20, 'line_end' => 20],
                    ],
                    'parameters' => [
                        ['name' => 'var.equal', 'role' => 'FALSE applique le test de Welch (défaut), TRUE le test de Student.', 'effect_if_increased' => 'TRUE augmente les ddl ; si les variances diffèrent vraiment, la p-value devient trompeuse.', 'starting_value' => 'FALSE'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two.sided", "greater" ou "less", selon l’ordre des niveaux du facteur.', 'effect_if_increased' => 'Un test unilatéral doit être justifié avant l’analyse.', 'starting_value' => '"two.sided"'],
                        ['name' => 'conf.level', 'role' => 'Niveau de confiance de l’intervalle de la différence des moyennes.', 'effect_if_increased' => 'Un niveau plus élevé donne un intervalle plus large.', 'starting_value' => '0.95'],
                        ['name' => 'paired', 'role' => 'TRUE pour un test apparié sur deux vecteurs de même longueur, dans le même ordre d’individus.', 'effect_if_increased' => 'Sans effet sur des groupes indépendants, où il ne faut pas l’utiliser.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'anova',
            'title' => 'ANOVA à un facteur et comparaisons de Tukey',
            'level' => 'intermediaire',
            'summary' => 'Tester si la moyenne d’une variable diffère entre trois groupes ou plus, puis identifier les paires de groupes qui diffèrent.',
            'principle' => 'L’analyse de la variance (ANOVA) compare plusieurs moyennes en un seul test. H0 : « toutes les moyennes sont égales » ; H1 : « au moins une diffère ». Elle décompose la variabilité totale en une part entre groupes et une part à l’intérieur des groupes (résiduelle) ; la statistique F est le rapport de ces deux variances. Un F grand signifie que les groupes s’écartent plus qu’attendu par le seul hasard. L’ANOVA ne dit pas quels groupes diffèrent : on enchaîne alors un test post-hoc (a posteriori) comme celui de Tukey, qui compare toutes les paires en contrôlant le risque global. Avec deux facteurs (par exemple supplément et dose dans ToothGrowth), l’ANOVA à deux facteurs teste chaque facteur et leur interaction avec la formule len ~ supp * dose. Hypothèses : observations indépendantes, résidus normaux, variances égales entre groupes.',
            'when_to_use' => [
                'Vous comparez une variable numérique entre trois groupes ou plus (plusieurs traitements, régions, versions).',
                'Les résidus sont à peu près normaux et les variances des groupes comparables.',
                'Vous voulez éviter de multiplier les tests t, qui gonfleraient le risque de faux positif.',
            ],
            'when_to_avoid' => [
                'Les variances sont très différentes et les effectifs déséquilibrés : préférez l’ANOVA de Welch.',
                'Les résidus sont très éloignés de la normalité sur de petits groupes : utilisez le test de Kruskal-Wallis.',
                'Les mêmes individus sont mesurés dans chaque condition : il faut une ANOVA à mesures répétées ou un modèle mixte.',
            ],
            'result_reading' => 'Les poids moyens valent 5,032 (témoin), 4,661 (trt1) et 5,526 (trt2). Le tableau d’ANOVA donne F = 4,846 avec 2 et 27 degrés de liberté et p = 0,0159 : au moins une moyenne diffère au seuil de 5 %. Le test de Tukey précise que seule la paire trt2 − trt1 diffère significativement (écart 0,865 ; intervalle 0,174 à 1,556 ; p ajustée = 0,012) ; les écarts avec le témoin ne le sont pas (p = 0,391 et 0,198). Les hypothèses sont acceptables : Shapiro-Wilk sur les résidus p = 0,4379, Bartlett p = 0,2371. Python et R concordent ; statsmodels affiche les sommes de carrés (3,7663 et 10,4921) là où R ajoute les carrés moyens.',
            'report_sentence' => 'Le poids des plantes diffère selon le traitement (ANOVA à un facteur : F(2, 27) = 4,85 ; p = 0,016). Le test de Tukey indique que seul le traitement 2 dépasse le traitement 1 (différence = 0,87 ; IC 95 % : [0,17 ; 1,56] ; p ajustée = 0,012) ; aucun traitement ne diffère significativement du témoin.',
            'common_errors' => [
                'Conclure que toutes les moyennes diffèrent après un F significatif : l’ANOVA indique seulement qu’au moins une diffère.',
                'Lancer des tests t deux à deux sans correction au lieu d’un post-hoc comme Tukey.',
                'Vérifier la normalité sur la variable brute plutôt que sur les résidus du modèle.',
                'Oublier de transformer en facteur une variable de groupe codée par des nombres (C(group) en Python, factor() en R) : le modèle la traiterait comme numérique.',
                'Interpréter les effets principaux d’une ANOVA à deux facteurs sans regarder d’abord l’interaction.',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-statsmodels', 'outil-scipy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
{'ctrl': 5.032, 'trt1': 4.661, 'trt2': 5.526}
           sum_sq    df       F  PR(>F)
C(group)   3.7663   2.0  4.8461  0.0159
Residual  10.4921  27.0     NaN     NaN
Multiple Comparison of Means - Tukey HSD, FWER=0.05
===================================================
group1 group2 meandiff p-adj   lower  upper  reject
---------------------------------------------------
  ctrl   trt1   -0.371 0.3909 -1.0622 0.3202  False
  ctrl   trt2    0.494  0.198 -0.1972 1.1852  False
  trt1   trt2    0.865  0.012  0.1738 1.5562   True
---------------------------------------------------
Shapiro (résidus) : p = 0.4379
Bartlett : p = 0.2371
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.api as sm
from scipy import stats
from statsmodels.formula.api import ols
from statsmodels.stats.multicomp import pairwise_tukeyhsd

# Poids des plantes (PlantGrowth, recopié depuis R) : témoin et deux traitements.
donnees = pd.DataFrame({
    "weight": [4.17, 5.58, 5.18, 6.11, 4.50, 4.61, 5.17, 4.53, 5.33, 5.14,
               4.81, 4.17, 4.41, 3.59, 5.87, 3.83, 6.03, 4.89, 4.32, 4.69,
               6.31, 5.12, 5.54, 5.50, 5.37, 5.29, 4.92, 6.15, 5.80, 5.26],
    "group": ["ctrl"] * 10 + ["trt1"] * 10 + ["trt2"] * 10,
})
print(donnees.groupby("group")["weight"].mean().round(3).to_dict())

# H0 : les trois moyennes sont égales.
modele = ols("weight ~ C(group)", data=donnees).fit()
table = sm.stats.anova_lm(modele, typ=2)
print(table.round(4))

# Comparaisons deux à deux avec correction de Tukey.
tukey = pairwise_tukeyhsd(donnees["weight"], donnees["group"], alpha=0.05)
print(tukey.summary())

# Hypothèses : normalité des résidus et égalité des variances.
print("Shapiro (résidus) : p =", round(stats.shapiro(modele.resid).pvalue, 4))
groupes = [g["weight"] for _, g in donnees.groupby("group")]
print("Bartlett : p =", round(stats.bartlett(*groupes).pvalue, 4))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'ols ajuste le modèle linéaire, anova_lm produit le tableau d’ANOVA, pairwise_tukeyhsd fait les comparaisons de Tukey ; scipy.stats sert aux vérifications.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Recopier les données', 'explanation' => 'Les 30 poids du jeu R PlantGrowth sont recopiés dans un DataFrame avec leur groupe ; on affiche la moyenne de chaque groupe.', 'line_start' => 7, 'line_end' => 14],
                        ['title' => 'Ajuster le modèle et lire l’ANOVA', 'explanation' => 'C(group) déclare group comme facteur. anova_lm renvoie, pour le facteur et les résidus, la somme des carrés, les ddl, F et la p-value PR(>F).', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'Comparer les paires avec Tukey', 'explanation' => 'pairwise_tukeyhsd compare les trois paires de groupes en maintenant le risque global à 5 % (FWER) ; reject=True signale une différence significative.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Vérifier les hypothèses', 'explanation' => 'Shapiro-Wilk sur modele.resid teste la normalité des résidus ; Bartlett compare les variances des trois groupes.', 'line_start' => 25, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'C(group)', 'role' => 'Indique dans la formule que group est une variable qualitative (facteur).', 'effect_if_increased' => 'Sans C(), une variable codée par des nombres serait traitée comme une pente numérique.', 'starting_value' => 'C(nom_du_groupe)'],
                        ['name' => 'typ', 'role' => 'Type de sommes de carrés : 1 (séquentiel), 2 ou 3.', 'effect_if_increased' => 'Identique pour un seul facteur ; avec plusieurs facteurs déséquilibrés, le type change les résultats.', 'starting_value' => '2'],
                        ['name' => 'alpha', 'role' => 'Risque global (FWER) contrôlé par le test de Tukey.', 'effect_if_increased' => 'Un alpha plus grand déclare plus de paires différentes et élargit moins les intervalles.', 'starting_value' => '0.05'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
 ctrl  trt1  trt2
5.032 4.661 5.526
            Df Sum Sq Mean Sq F value Pr(>F)
group        2  3.766  1.8832   4.846 0.0159 *
Residuals   27 10.492  0.3886
---
Signif. codes:  0 '***' 0.001 '**' 0.01 '*' 0.05 '.' 0.1 ' ' 1
            diff     lwr    upr  p adj
trt1-ctrl -0.371 -1.0622 0.3202 0.3909
trt2-ctrl  0.494 -0.1972 1.1852 0.1980
trt2-trt1  0.865  0.1738 1.5562 0.0120
Shapiro (résidus) : p = 0.4379
Bartlett : p = 0.2371
OUTPUT,
                    'code' => <<<'R'
donnees <- PlantGrowth # Poids des plantes : témoin et deux traitements.
print(round(tapply(donnees$weight, donnees$group, mean), 3))

# H0 : les trois moyennes sont égales.
modele <- aov(weight ~ group, data = donnees)
print(summary(modele))

# Comparaisons deux à deux avec correction de Tukey.
tukey <- TukeyHSD(modele, conf.level = 0.95)
print(round(tukey$group, 4))

# Hypothèses : normalité des résidus et égalité des variances.
cat("Shapiro (résidus) : p =", round(shapiro.test(residuals(modele))$p.value, 4), "\n")
cat("Bartlett : p =", round(bartlett.test(weight ~ group, data = donnees)$p.value, 4), "\n")
R,
                    'explanations' => [
                        ['title' => 'Décrire les groupes', 'explanation' => 'PlantGrowth est intégré à R ; group est déjà un facteur à trois niveaux. tapply calcule la moyenne de chaque groupe.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Ajuster l’ANOVA', 'explanation' => 'aov ajuste le modèle weight ~ group ; summary affiche ddl, sommes et carrés moyens, F et p-value. Pour deux facteurs, on écrirait par exemple aov(len ~ supp * factor(dose), data = ToothGrowth).', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Comparer les paires avec Tukey', 'explanation' => 'TukeyHSD renvoie, pour chaque paire, la différence, les bornes de l’intervalle (lwr, upr) et la p-value ajustée.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Vérifier les hypothèses', 'explanation' => 'residuals extrait les résidus du modèle pour Shapiro-Wilk ; bartlett.test compare les variances des groupes.', 'line_start' => 12, 'line_end' => 14],
                    ],
                    'parameters' => [
                        ['name' => 'formule weight ~ group', 'role' => 'Variable mesurée à gauche, facteur à droite ; le facteur doit être de type factor.', 'effect_if_increased' => 'Ajouter un second facteur avec * teste aussi l’interaction.', 'starting_value' => 'réponse ~ groupe'],
                        ['name' => 'conf.level', 'role' => 'Niveau de confiance global des intervalles de Tukey.', 'effect_if_increased' => 'Un niveau plus élevé élargit les intervalles et rend les différences plus difficiles à déclarer.', 'starting_value' => '0.95'],
                        ['name' => 'residuals(modele)', 'role' => 'Écarts entre chaque observation et la moyenne de son groupe, sur lesquels porte l’hypothèse de normalité.', 'effect_if_increased' => 'Sans objet : c’est une extraction, pas un réglage.', 'starting_value' => 'À tester après chaque ajustement'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tests-non-parametriques',
            'title' => 'Tests non paramétriques : Mann-Whitney, Wilcoxon, Kruskal-Wallis',
            'level' => 'intermediaire',
            'summary' => 'Comparer des groupes à partir des rangs des observations, sans supposer de loi normale.',
            'principle' => 'Les tests non paramétriques remplacent les valeurs par leurs rangs (1 pour la plus petite, 2 pour la suivante, etc.) : ils ne supposent pas de loi normale et résistent aux valeurs aberrantes. Le test de Mann-Whitney (aussi appelé test de Wilcoxon-Mann-Whitney ou de la somme des rangs) compare deux groupes indépendants ; H0 : une valeur tirée dans un groupe a autant de chances d’être plus grande que plus petite qu’une valeur tirée dans l’autre. Le test de Wilcoxon signé compare la médiane d’un échantillon à une valeur de référence, ou les différences de données appariées à 0. Le test de Kruskal-Wallis étend Mann-Whitney à trois groupes ou plus : c’est l’équivalent non paramétrique de l’ANOVA à un facteur. Ces tests supposent toujours des observations indépendantes et, pour être lus comme des comparaisons de médianes, des distributions de même forme.',
            'when_to_use' => [
                'Les données sont ordinales (notes, échelles de satisfaction) ou nettement non normales sur de petits groupes.',
                'Des valeurs aberrantes influencent fortement les moyennes et vous ne voulez pas les supprimer.',
                'Les hypothèses du test t ou de l’ANOVA (normalité, variances égales) ne sont pas réalistes.',
            ],
            'when_to_avoid' => [
                'Les données sont à peu près normales : le test t ou l’ANOVA est plus puissant et donne une estimation de l’écart des moyennes.',
                'Les formes des distributions diffèrent beaucoup entre groupes : le test ne compare plus seulement les positions et l’interprétation en médianes devient fausse.',
                'Les observations ne sont pas indépendantes (mesures répétées) : utilisez le Wilcoxon apparié ou le test de Friedman.',
            ],
            'result_reading' => 'Mann-Whitney sur ToothGrowth : U = 575,5 (appelé W en R) et p = 0,0645, donc pas de différence significative au seuil de 5 % entre les deux suppléments, comme le test t (p = 0,061). Wilcoxon signé sur le traitement 2 de PlantGrowth : V = 54 (somme des rangs des écarts positifs à 5, sur un maximum de 55) et p = 0,0039, donc la médiane du traitement 2 (5,435) est significativement supérieure à 5. Kruskal-Wallis sur les trois groupes : H = 7,988 avec 2 ddl et p = 0,0184, donc au moins un groupe se distingue, ce qui rejoint l’ANOVA ; les médianes vont de 4,55 (trt1) à 5,435 (trt2). Python et R donnent les mêmes valeurs.',
            'report_sentence' => 'Le poids des plantes diffère selon le groupe (test de Kruskal-Wallis : H(2) = 7,99 ; p = 0,018 ; médianes : témoin 5,16, trt1 4,55, trt2 5,44), alors que la longueur des odontoblastes ne diffère pas significativement entre les suppléments (Mann-Whitney : U = 575,5 ; p = 0,064).',
            'common_errors' => [
                'Croire que ces tests n’ont aucune hypothèse : l’indépendance des observations reste indispensable, et la comparaison de médianes suppose des formes semblables.',
                'Conclure à l’égalité des groupes parce que p > 0,05 : comme tout test, il ne prouve pas H0.',
                'Utiliser Mann-Whitney sur des données appariées : il faut le Wilcoxon signé sur les différences.',
                'Après un Kruskal-Wallis significatif, comparer les paires sans correction : utilisez des comparaisons deux à deux ajustées (pairwise.wilcox.test avec p.adjust.method en R, ou test de Dunn).',
                'Ignorer le message sur les ex aequo : avec des valeurs répétées, la p-value exacte n’existe pas et l’approximation normale doit être demandée explicitement.',
            ],
            'program_part' => 'Partie 5 — Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Mann-Whitney : U = 575.5 ; p-value = 0.0645
Wilcoxon : V = 54 ; p-value = 0.0039
Kruskal-Wallis : H = 7.988 ; ddl = 2 ; p-value = 0.0184
Médianes : {'ctrl': 5.155, 'trt1': 4.55, 'trt2': 5.435}
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from scipy import stats

# ToothGrowth (recopié depuis R) : longueur selon le supplément.
oj = [15.2, 21.5, 17.6, 9.7, 14.5, 10, 8.2, 9.4, 16.5, 9.7, 19.7, 23.3, 23.6, 26.4, 20,
      25.2, 25.8, 21.2, 14.5, 27.3, 25.5, 26.4, 22.4, 24.5, 24.8, 30.9, 26.4, 27.3, 29.4, 23]
vc = [4.2, 11.5, 7.3, 5.8, 6.4, 10, 11.2, 11.2, 5.2, 7, 16.5, 16.5, 15.2, 17.3, 22.5,
      17.3, 13.6, 14.5, 18.8, 15.5, 23.6, 18.5, 33.9, 25.5, 26.4, 32.5, 26.7, 21.5, 23.3, 29.5]
# PlantGrowth (recopié depuis R) : poids selon le groupe.
ctrl = [4.17, 5.58, 5.18, 6.11, 4.50, 4.61, 5.17, 4.53, 5.33, 5.14]
trt1 = [4.81, 4.17, 4.41, 3.59, 5.87, 3.83, 6.03, 4.89, 4.32, 4.69]
trt2 = [6.31, 5.12, 5.54, 5.50, 5.37, 5.29, 4.92, 6.15, 5.80, 5.26]

# Mann-Whitney (deux groupes indépendants) ; approximation normale à cause des ex aequo.
mw = stats.mannwhitneyu(oj, vc, alternative="two-sided", use_continuity=True, method="asymptotic")
print("Mann-Whitney : U =", mw.statistic, "; p-value =", round(mw.pvalue, 4))

# Wilcoxon signé (un échantillon) : la médiane du groupe trt2 vaut-elle 5 ?
ecarts = np.round(np.array(trt2) - 5, 2)
wx = stats.wilcoxon(ecarts, alternative="two-sided", method="exact")
v = stats.rankdata(np.abs(ecarts))[ecarts > 0].sum()  # Somme des rangs positifs, comme R.
print("Wilcoxon : V =", int(v), "; p-value =", round(wx.pvalue, 4))

# Kruskal-Wallis (trois groupes indépendants ou plus).
kw = stats.kruskal(ctrl, trt1, trt2)
print("Kruskal-Wallis : H =", round(kw.statistic, 3), "; ddl = 2 ; p-value =", round(kw.pvalue, 4))
print("Médianes :", {nom: round(float(np.median(g)), 3) for nom, g in [("ctrl", ctrl), ("trt1", trt1), ("trt2", trt2)]})
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Les valeurs des jeux R ToothGrowth (deux suppléments) et PlantGrowth (trois groupes) sont recopiées dans des listes pour obtenir les mêmes résultats qu’en R.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Test de Mann-Whitney', 'explanation' => 'mannwhitneyu compare deux groupes indépendants. Les longueurs contiennent des ex aequo, d’où l’approximation normale (method="asymptotic") avec correction de continuité, comme en R.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Test de Wilcoxon signé', 'explanation' => 'wilcoxon teste si les écarts à 5 sont centrés sur 0. Les écarts sont arrondis pour éviter les erreurs d’arrondi binaire. SciPy renvoie la plus petite somme de rangs ; on recalcule V, la somme des rangs positifs affichée par R.', 'line_start' => 18, 'line_end' => 22],
                        ['title' => 'Test de Kruskal-Wallis', 'explanation' => 'kruskal compare les trois groupes à partir des rangs ; H suit approximativement une loi du khi-deux à k − 1 = 2 ddl. Les médianes décrivent le sens des écarts.', 'line_start' => 24, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two-sided", "greater" ou "less".', 'effect_if_increased' => 'Un test unilatéral doit être décidé avant de voir les données.', 'starting_value' => '"two-sided"'],
                        ['name' => 'use_continuity', 'role' => 'Applique la correction de continuité à l’approximation normale de Mann-Whitney.', 'effect_if_increased' => 'True rend la p-value un peu plus prudente (plus grande), comme correct = TRUE en R.', 'starting_value' => 'True'],
                        ['name' => 'method', 'role' => 'Calcul de la p-value : "exact" (loi exacte des rangs) ou "asymptotic" (approximation normale).', 'effect_if_increased' => '"exact" convient aux petits échantillons sans ex aequo ; "asymptotic" est nécessaire en présence d’ex aequo.', 'starting_value' => '"exact" si n est petit et sans ex aequo'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Mann-Whitney : W = 575.5 ; p-value = 0.0645
Wilcoxon : V = 54 ; p-value = 0.0039
Kruskal-Wallis : H = 7.988 ; ddl = 2 ; p-value = 0.0184
 ctrl  trt1  trt2
5.155 4.550 5.435
OUTPUT,
                    'code' => <<<'R'
# Mann-Whitney (deux groupes indépendants) ; approximation normale à cause des ex aequo.
mw <- wilcox.test(len ~ supp, data = ToothGrowth, alternative = "two.sided",
                  exact = FALSE, correct = TRUE)
cat("Mann-Whitney : W =", mw$statistic, "; p-value =", round(mw$p.value, 4), "\n")

# Wilcoxon signé (un échantillon) : la médiane du groupe trt2 vaut-elle 5 ?
trt2 <- PlantGrowth$weight[PlantGrowth$group == "trt2"]
wx <- wilcox.test(trt2, mu = 5, alternative = "two.sided", exact = TRUE)
cat("Wilcoxon : V =", wx$statistic, "; p-value =", round(wx$p.value, 4), "\n")

# Kruskal-Wallis (trois groupes indépendants ou plus).
kw <- kruskal.test(weight ~ group, data = PlantGrowth)
cat("Kruskal-Wallis : H =", round(kw$statistic, 3), "; ddl =", kw$parameter,
    "; p-value =", round(kw$p.value, 4), "\n")
print(tapply(PlantGrowth$weight, PlantGrowth$group, median)) # Médianes par groupe.
R,
                    'explanations' => [
                        ['title' => 'Test de Mann-Whitney', 'explanation' => 'Avec une formule, wilcox.test compare les deux groupes de supp. W est la somme des rangs du premier groupe (OJ) moins son minimum possible : c’est le U de Python.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Test de Wilcoxon signé', 'explanation' => 'Avec un seul vecteur et mu = 5, wilcox.test teste si la médiane du traitement 2 vaut 5. V est la somme des rangs des écarts positifs.', 'line_start' => 6, 'line_end' => 9],
                        ['title' => 'Test de Kruskal-Wallis', 'explanation' => 'kruskal.test compare les trois groupes ; parameter contient les ddl (k − 1 = 2).', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Décrire avec les médianes', 'explanation' => 'Les médianes par groupe indiquent dans quel sens vont les écarts détectés par les tests de rangs.', 'line_start' => 15, 'line_end' => 15],
                    ],
                    'parameters' => [
                        ['name' => 'exact', 'role' => 'TRUE calcule la p-value exacte, FALSE utilise l’approximation normale.', 'effect_if_increased' => 'La p-value exacte est impossible avec des ex aequo : R affiche alors un avertissement, d’où exact = FALSE pour ToothGrowth.', 'starting_value' => 'TRUE si n < 50 et sans ex aequo'],
                        ['name' => 'correct', 'role' => 'Applique la correction de continuité à l’approximation normale.', 'effect_if_increased' => 'TRUE donne une p-value légèrement plus grande, donc plus prudente.', 'starting_value' => 'TRUE'],
                        ['name' => 'mu', 'role' => 'Valeur de référence de la médiane (un échantillon) ou du décalage entre groupes.', 'effect_if_increased' => 'Plus elle s’éloigne de la médiane observée, plus V s’éloigne du centre et plus la p-value baisse.', 'starting_value' => '0, ou la valeur théorique'],
                        ['name' => 'alternative', 'role' => 'Forme de H1 : "two.sided", "greater" ou "less".', 'effect_if_increased' => 'Un test unilatéral doit être justifié avant l’analyse.', 'starting_value' => '"two.sided"'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['logique-test-statistique', 'tests-normalite', 'suivante'],
        ['logique-test-statistique', 'comparer-deux-moyennes', 'suivante'],
        ['logique-test-statistique', 'taille-effet', 'suivante'],
        ['tests-normalite', 'logique-test-statistique', 'precedente'],
        ['tests-normalite', 'forme-distribution', 'precedente'],
        ['tests-normalite', 'comparer-deux-moyennes', 'suivante'],
        ['tests-normalite', 'tests-non-parametriques', 'alternative'],
        ['egalite-variances', 'tests-normalite', 'precedente'],
        ['egalite-variances', 'comparer-deux-moyennes', 'suivante'],
        ['egalite-variances', 'anova', 'suivante'],
        ['comparer-deux-moyennes', 'logique-test-statistique', 'precedente'],
        ['comparer-deux-moyennes', 'egalite-variances', 'precedente'],
        ['comparer-deux-moyennes', 'anova', 'suivante'],
        ['comparer-deux-moyennes', 'taille-effet', 'suivante'],
        ['comparer-deux-moyennes', 'tests-non-parametriques', 'alternative'],
        ['anova', 'comparer-deux-moyennes', 'precedente'],
        ['anova', 'egalite-variances', 'precedente'],
        ['anova', 'tests-multiples', 'suivante'],
        ['anova', 'taille-effet', 'suivante'],
        ['anova', 'tests-non-parametriques', 'alternative'],
        ['tests-non-parametriques', 'tests-normalite', 'precedente'],
        ['tests-non-parametriques', 'tests-multiples', 'suivante'],
        ['tests-non-parametriques', 'comparer-deux-moyennes', 'alternative'],
        ['tests-non-parametriques', 'anova', 'alternative'],
    ],
];
