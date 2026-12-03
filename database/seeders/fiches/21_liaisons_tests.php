<?php

// Lot 21 : Statistique inférentielle et tests (2) : liaisons, tests multiples, tailles d’effet, intervalles de confiance.

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'khi-deux-independance',
            'title' => 'Khi-deux d’indépendance, test exact de Fisher et V de Cramér',
            'level' => 'debutant',
            'summary' => 'Tester si deux variables qualitatives sont liées dans un tableau croisé, puis mesurer la force de cette liaison.',
            'principle' => 'Le test du khi-deux d’indépendance compare les effectifs observés d’un tableau croisé aux effectifs attendus si les deux variables étaient indépendantes. Plus l’écart entre observé et attendu est grand, plus la statistique du khi-deux est élevée et plus la p-valeur est petite. L’hypothèse nulle H0 dit « les deux variables sont indépendantes ». Quand les effectifs sont petits, en particulier dans un tableau 2 x 2, le test exact de Fisher calcule la p-valeur sans approximation. La p-valeur dit seulement s’il existe une liaison : le V de Cramér, compris entre 0 et 1, en mesure la force.',
            'when_to_use' => [
                'Vous croisez deux variables qualitatives (couleur des cheveux et des yeux, sexe et survie) et voulez savoir si elles sont liées.',
                'Chaque individu n’apparaît qu’une seule fois dans le tableau et les observations sont indépendantes entre elles.',
                'Tous les effectifs attendus sont au moins égaux à 5 pour le khi-deux ; sinon, utilisez le test exact de Fisher.',
            ],
            'when_to_avoid' => [
                'Le tableau contient des pourcentages ou des moyennes : le test s’applique uniquement à des effectifs bruts.',
                'Les mêmes individus sont mesurés deux fois (avant / après) : les données sont appariées, utilisez plutôt un test de McNemar.',
                'Plusieurs effectifs attendus sont inférieurs à 5 : l’approximation du khi-deux devient fausse, préférez Fisher ou regroupez des modalités.',
            ],
            'result_reading' => 'Le tableau Cheveux x Yeux (592 étudiants) donne un khi-deux de 138,29 avec 9 degrés de liberté ((4 − 1) x (4 − 1)) et une p-valeur de 2,33e-25 : on rejette très nettement l’indépendance. Le plus petit effectif attendu vaut 7,68, supérieur à 5 : l’approximation du khi-deux est valide. Le V de Cramér de 0,279 indique une liaison modérée : réelle, mais loin d’une dépendance parfaite. Dans le sous-tableau 2 x 2, 94 des 127 blonds ont les yeux bleus contre 121 des 465 autres. Le test exact de Fisher donne une p-valeur de 1,45e-22 et un odds ratio (rapport des cotes) de 8,06 : la cote « yeux bleus » est environ 8 fois plus élevée chez les blonds, avec un intervalle de confiance à 95 % de 5,07 (5,08 en Python, simple écart d’arrondi numérique) à 13,07.',
            'report_sentence' => 'La couleur des cheveux et celle des yeux sont liées (khi-deux d’indépendance : χ²(9) = 138,29 ; p = 2,33e-25 ; n = 592), avec une intensité modérée (V de Cramér = 0,279). Les personnes blondes ont nettement plus souvent les yeux bleus (test exact de Fisher : odds ratio = 8,06 ; IC 95 % [5,07 ; 13,07] ; p = 1,45e-22).',
            'common_errors' => [
                'Oublier de vérifier les effectifs attendus (et non observés) : c’est eux qui doivent être au moins égaux à 5.',
                'Conclure qu’une liaison est forte parce que la p-valeur est minuscule : avec un grand échantillon, une liaison faible devient vite significative ; regardez le V de Cramér.',
                'Interpréter le khi-deux comme une preuve de causalité : il montre une association, pas un effet de l’une sur l’autre.',
                'Appliquer le test sur des pourcentages ou sur des données appariées.',
                'Comparer l’odds ratio de Python et de R sans savoir que fisher_exact renvoie l’odds ratio empirique (8,10 ici) alors que fisher.test renvoie l’estimation conditionnelle (8,06).',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'contingency-table',
            'taxonomies' => ['domaine-statistique', 'objectif-liaison', 'etape-explorer', 'etape-interpreter', 'outil-scipy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'pandas', 'SciPy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
       Brown  Blue  Hazel  Green
Black     68    20     15      5
Brown    119    84     54     29
Red       26    17     14     14
Blond      7    94     10     16
Khi-deux = 138.29 ; ddl = 9 ; p = 2.33e-25
Plus petit effectif attendu : 7.68
V de Cramér : 0.279
[[ 94  33]
 [121 344]]
Fisher : odds ratio = 8.06 ; IC 95 % = [5.08 ; 13.07] ; p = 1.45e-22
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy.stats import chi2_contingency, fisher_exact
from scipy.stats.contingency import odds_ratio

# HairEyeColor de R, sommé sur le sexe : cheveux (lignes) x yeux (colonnes).
tableau = pd.DataFrame([[68, 20, 15, 5], [119, 84, 54, 29], [26, 17, 14, 14], [7, 94, 10, 16]],
                       index=["Black", "Brown", "Red", "Blond"],
                       columns=["Brown", "Blue", "Hazel", "Green"])
print(tableau)

chi2, p, ddl, attendus = chi2_contingency(tableau, correction=True)
print(f"Khi-deux = {chi2:.2f} ; ddl = {ddl} ; p = {p:.2e}")
print("Plus petit effectif attendu :", round(attendus.min(), 2))

n = tableau.to_numpy().sum()
v_cramer = np.sqrt(chi2 / (n * (min(tableau.shape) - 1)))
print("V de Cramér :", round(v_cramer, 3))

# Sous-tableau 2 x 2 : blond ou non (lignes), yeux bleus ou non (colonnes).
blond = tableau.loc["Blond"]
autres = tableau.loc[["Black", "Brown", "Red"]].sum()
t22 = np.array([[blond["Blue"], blond.sum() - blond["Blue"]],
                [autres["Blue"], autres.sum() - autres["Blue"]]])
print(t22)
_, p_fisher = fisher_exact(t22, alternative="two-sided")
rapport = odds_ratio(t22, kind="conditional")
ic = rapport.confidence_interval(confidence_level=0.95)
print(f"Fisher : odds ratio = {rapport.statistic:.2f} ; IC 95 % = [{ic.low:.2f} ; {ic.high:.2f}] ; p = {p_fisher:.2e}")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'chi2_contingency réalise le test du khi-deux, fisher_exact le test exact de Fisher et odds_ratio estime le rapport des cotes avec son intervalle de confiance.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Recopier le tableau croisé', 'explanation' => 'Le tableau HairEyeColor de R est recopié à la main, sommé sur les deux sexes : 592 étudiants classés selon leurs cheveux (lignes) et leurs yeux (colonnes). Ce sont des effectifs bruts, pas des pourcentages.', 'line_start' => 6, 'line_end' => 10],
                        ['title' => 'Lancer le khi-deux et vérifier l’hypothèse', 'explanation' => 'La fonction renvoie la statistique, la p-valeur, les degrés de liberté et le tableau des effectifs attendus sous H0. Le plus petit effectif attendu est affiché pour vérifier la condition « au moins 5 ».', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Calculer le V de Cramér', 'explanation' => 'V = racine(khi-deux / (n x (min(lignes, colonnes) − 1))). Il ramène le khi-deux sur une échelle de 0 (aucune liaison) à 1 (liaison parfaite), indépendante de la taille de l’échantillon.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Construire un tableau 2 x 2', 'explanation' => 'On oppose les blonds aux autres couleurs de cheveux, et les yeux bleus aux autres couleurs d’yeux. Le test de Fisher se calcule le plus souvent sur ce format.', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Test exact de Fisher et odds ratio', 'explanation' => 'fisher_exact donne la p-valeur exacte ; odds_ratio avec kind="conditional" calcule la même estimation que fisher.test de R, accompagnée de son intervalle de confiance.', 'line_start' => 26, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'correction', 'role' => 'Applique la correction de continuité de Yates, uniquement quand le tableau a 1 degré de liberté (2 x 2).', 'effect_if_increased' => 'True rend le test plus prudent sur un 2 x 2 (p-valeur plus grande) ; sans effet ici avec 9 degrés de liberté.', 'starting_value' => 'True (valeur par défaut)'],
                        ['name' => 'alternative', 'role' => 'Sens de l’hypothèse alternative du test de Fisher.', 'effect_if_increased' => '"two-sided" teste une liaison dans les deux sens ; "greater" ou "less" testent un seul sens choisi avant de voir les données.', 'starting_value' => '"two-sided"'],
                        ['name' => 'kind', 'role' => 'Type d’odds ratio calculé par odds_ratio.', 'effect_if_increased' => '"conditional" donne l’estimation de Fisher (comme R) ; "sample" donne le rapport empirique (a x d) / (b x c).', 'starting_value' => '"conditional"'],
                        ['name' => 'confidence_level', 'role' => 'Niveau de confiance de l’intervalle de l’odds ratio.', 'effect_if_increased' => 'Un niveau plus élevé (0,99) élargit l’intervalle.', 'starting_value' => '0.95'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
       Eye
Hair    Brown Blue Hazel Green
  Black    68   20    15     5
  Brown   119   84    54    29
  Red      26   17    14    14
  Blond     7   94    10    16
Khi-deux = 138.29 ; ddl = 9 ; p = 2.33e-25
Plus petit effectif attendu : 7.68
V de Cramér : 0.279
     [,1] [,2]
[1,]   94   33
[2,]  121  344
Fisher : odds ratio = 8.06 ; IC 95 % = [5.07 ; 13.07] ; p = 1.45e-22
OUTPUT,
                    'code' => <<<'R'
tableau <- margin.table(HairEyeColor, c(1, 2)) # Somme sur le sexe : cheveux x yeux.
print(tableau)

test <- chisq.test(tableau, correct = TRUE)
cat(sprintf("Khi-deux = %.2f ; ddl = %d ; p = %.2e\n",
            test$statistic, test$parameter, test$p.value))
cat("Plus petit effectif attendu :", round(min(test$expected), 2), "\n")

n <- sum(tableau)
v_cramer <- sqrt(unname(test$statistic) / (n * (min(dim(tableau)) - 1)))
cat("V de Cramér :", round(v_cramer, 3), "\n")

# Sous-tableau 2 x 2 : blond ou non (lignes), yeux bleus ou non (colonnes).
blond <- tableau["Blond", ]
autres <- colSums(tableau[c("Black", "Brown", "Red"), ])
t22 <- matrix(c(blond["Blue"], sum(blond) - blond["Blue"],
                autres["Blue"], sum(autres) - autres["Blue"]),
              nrow = 2, byrow = TRUE)
print(t22)
fisher <- fisher.test(t22, alternative = "two.sided", conf.level = 0.95)
cat(sprintf("Fisher : odds ratio = %.2f ; IC 95 %% = [%.2f ; %.2f] ; p = %.2e\n",
            fisher$estimate, fisher$conf.int[1], fisher$conf.int[2], fisher$p.value))
R,
                    'explanations' => [
                        ['title' => 'Agréger le tableau', 'explanation' => 'HairEyeColor est un tableau à trois dimensions (cheveux, yeux, sexe). margin.table avec c(1, 2) additionne sur le sexe pour garder le croisement cheveux x yeux.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Lancer le khi-deux et vérifier l’hypothèse', 'explanation' => 'chisq.test renvoie la statistique, les degrés de liberté (parameter), la p-valeur et les effectifs attendus (expected), dont le minimum doit être au moins égal à 5.', 'line_start' => 4, 'line_end' => 7],
                        ['title' => 'Calculer le V de Cramér', 'explanation' => 'Le calcul manuel évite un package supplémentaire : racine du khi-deux divisé par n x (min(lignes, colonnes) − 1). unname retire l’étiquette « X-squared » du résultat.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Construire le tableau 2 x 2', 'explanation' => 'On compte les yeux bleus et les autres yeux chez les blonds, puis chez les autres couleurs de cheveux ; byrow = TRUE remplit la matrice ligne par ligne.', 'line_start' => 13, 'line_end' => 19],
                        ['title' => 'Test exact de Fisher', 'explanation' => 'fisher.test calcule la p-valeur exacte, l’odds ratio conditionnel et son intervalle de confiance. Le %% dans sprintf affiche un signe pour cent.', 'line_start' => 20, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'correct', 'role' => 'Correction de continuité de Yates, appliquée seulement aux tableaux 2 x 2.', 'effect_if_increased' => 'TRUE rend le test plus prudent sur un 2 x 2 ; sans effet sur ce tableau 4 x 4.', 'starting_value' => 'TRUE (valeur par défaut)'],
                        ['name' => 'alternative', 'role' => 'Sens de l’hypothèse alternative du test de Fisher.', 'effect_if_increased' => '"two.sided" teste une liaison dans les deux sens ; "greater" teste seulement un odds ratio supérieur à 1.', 'starting_value' => '"two.sided"'],
                        ['name' => 'conf.level', 'role' => 'Niveau de confiance de l’intervalle de l’odds ratio.', 'effect_if_increased' => 'Un niveau plus élevé élargit l’intervalle.', 'starting_value' => '0.95'],
                        ['name' => 'margin.table (margin)', 'role' => 'Dimensions conservées lors de l’agrégation du tableau.', 'effect_if_increased' => 'c(1, 2, 3) garderait aussi le sexe ; c(1, 2) additionne les hommes et les femmes.', 'starting_value' => 'c(1, 2)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'correlation',
            'title' => 'Corrélation de Pearson, Spearman et Kendall',
            'level' => 'debutant',
            'summary' => 'Mesurer et tester la liaison entre deux variables quantitatives avec un coefficient compris entre −1 et 1.',
            'principle' => 'Un coefficient de corrélation résume en un nombre entre −1 et 1 la façon dont deux variables quantitatives varient ensemble. Pearson mesure une liaison linéaire (une droite) ; Spearman et Kendall travaillent sur les rangs et mesurent une liaison monotone (toujours croissante ou toujours décroissante), plus robuste aux valeurs extrêmes. Le test associé a pour hypothèse nulle H0 « la corrélation dans la population vaut 0 ». Une p-valeur faible indique que la liaison observée n’est probablement pas due au hasard. Une corrélation, même forte, ne prouve jamais une relation de cause à effet.',
            'when_to_use' => [
                'Vous avez deux variables quantitatives mesurées sur les mêmes individus et voulez quantifier leur liaison.',
                'Pearson : la relation semble linéaire sur un nuage de points et il n’y a pas de valeur extrême isolée.',
                'Spearman ou Kendall : la relation est monotone mais courbe, les données sont des rangs ou contiennent des valeurs extrêmes.',
            ],
            'when_to_avoid' => [
                'Vous n’avez pas regardé le nuage de points : une relation en U peut donner une corrélation proche de 0.',
                'Les données mélangent des groupes différents (espèces, pays) : la corrélation globale peut être portée par les groupes et non par les individus.',
                'Les observations ne sont pas indépendantes (mesures répétées sur une même personne, séries temporelles).',
            ],
            'result_reading' => 'Sur les 150 iris, la longueur du sépale et celle du pétale sont fortement liées : r de Pearson = 0,872 (IC 95 % [0,827 ; 0,906], p = 1,04e-47), rho de Spearman = 0,882 et tau de Kendall = 0,719. Le tau de Kendall est toujours plus petit en valeur absolue : il ne se compare pas directement aux deux autres. Les trois tests rejettent H0 très nettement. Mais à l’intérieur de la seule espèce setosa, r tombe à 0,267 (p = 0,061, non significatif au seuil de 5 %) : l’essentiel de la corrélation globale vient des différences entre espèces. Python et R donnent exactement les mêmes valeurs.',
            'report_sentence' => 'Sur les 150 iris, la longueur du sépale est fortement corrélée à la longueur du pétale (r de Pearson = 0,872 ; IC 95 % [0,827 ; 0,906] ; p = 1,04e-47 ; rho de Spearman = 0,882), mais cette liaison est bien plus faible et non significative au sein de l’espèce setosa (r = 0,267 ; p = 0,061).',
            'common_errors' => [
                'Conclure à une causalité à partir d’une corrélation.',
                'Calculer un Pearson sans regarder le nuage de points (relation courbe, valeur extrême isolée qui crée ou masque la liaison).',
                'Ignorer un mélange de groupes : la corrélation globale peut être très différente de la corrélation dans chaque groupe (paradoxe de Simpson).',
                'Confondre une corrélation significative avec une corrélation forte : avec beaucoup d’observations, r = 0,1 peut être significatif.',
                'Demander une p-valeur exacte de Spearman ou Kendall en présence d’ex aequo, ce que R refuse avec un avertissement.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'correlation',
            'taxonomies' => ['domaine-statistique', 'objectif-liaison', 'etape-explorer', 'etape-interpreter', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['SciPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Pearson  r   = 0.872 ; IC 95 % = [0.827 ; 0.906] ; p = 1.04e-47
Spearman rho = 0.882 ; p = 3.44e-50
Kendall  tau = 0.719 ; p = 1.17e-36
Pearson (setosa seule) r = 0.267 ; p = 0.061
OUTPUT,
                    'code' => <<<'PY'
from scipy.stats import kendalltau, pearsonr, spearmanr
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).frame
x = iris["sepal length (cm)"]
y = iris["petal length (cm)"]

pearson = pearsonr(x, y, alternative="two-sided")
ic = pearson.confidence_interval(confidence_level=0.95)
print(f"Pearson  r   = {pearson.statistic:.3f} ; IC 95 % = [{ic.low:.3f} ; {ic.high:.3f}] ; p = {pearson.pvalue:.2e}")

spearman = spearmanr(x, y, alternative="two-sided")
print(f"Spearman rho = {spearman.statistic:.3f} ; p = {spearman.pvalue:.2e}")

kendall = kendalltau(x, y, variant="b", method="asymptotic")
print(f"Kendall  tau = {kendall.statistic:.3f} ; p = {kendall.pvalue:.2e}")

# Même calcul à l'intérieur d'une seule espèce : la liaison est bien plus faible.
setosa = iris[iris["target"] == 0]
r_setosa = pearsonr(setosa["sepal length (cm)"], setosa["petal length (cm)"])
print(f"Pearson (setosa seule) r = {r_setosa.statistic:.3f} ; p = {r_setosa.pvalue:.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'load_iris fournit les 150 fleurs ; x et y sont les longueurs du sépale et du pétale, deux variables quantitatives mesurées sur les mêmes fleurs.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Corrélation de Pearson', 'explanation' => 'pearsonr renvoie r et la p-valeur du test « r = 0 ». confidence_interval calcule l’intervalle de confiance de r par la transformation de Fisher.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Corrélation de Spearman', 'explanation' => 'spearmanr remplace chaque valeur par son rang puis calcule un Pearson sur les rangs : il détecte toute liaison monotone.', 'line_start' => 12, 'line_end' => 13],
                        ['title' => 'Corrélation de Kendall', 'explanation' => 'kendalltau compte les paires de fleurs rangées dans le même ordre sur les deux variables (concordantes) et celles rangées en sens inverse.', 'line_start' => 15, 'line_end' => 16],
                        ['title' => 'Contrôler l’effet des groupes', 'explanation' => 'On recalcule Pearson sur la seule espèce setosa (target = 0) pour vérifier si la liaison existe aussi à l’intérieur d’un groupe homogène.', 'line_start' => 18, 'line_end' => 21],
                    ],
                    'parameters' => [
                        ['name' => 'alternative', 'role' => 'Sens de l’hypothèse alternative.', 'effect_if_increased' => '"two-sided" teste une corrélation positive ou négative ; "greater" ne teste qu’une corrélation positive, à décider avant de voir les données.', 'starting_value' => '"two-sided"'],
                        ['name' => 'confidence_level', 'role' => 'Niveau de confiance de l’intervalle de r.', 'effect_if_increased' => 'Un niveau plus élevé élargit l’intervalle.', 'starting_value' => '0.95'],
                        ['name' => 'variant', 'role' => 'Version du tau de Kendall calculée.', 'effect_if_increased' => '"b" corrige les ex aequo (comme R) ; "c" est adapté aux tableaux rectangulaires.', 'starting_value' => '"b"'],
                        ['name' => 'method', 'role' => 'Façon de calculer la p-valeur de Kendall.', 'effect_if_increased' => '"asymptotic" utilise l’approximation normale (comme exact = FALSE en R) ; "exact" n’est possible que sans ex aequo.', 'starting_value' => '"asymptotic" en présence d’ex aequo'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Pearson  r   = 0.872 ; IC 95 % = [0.827 ; 0.906] ; p = 1.04e-47
Spearman rho = 0.882 ; p = 3.44e-50
Kendall  tau = 0.719 ; p = 1.17e-36
Pearson (setosa seule) r = 0.267 ; p = 0.061
OUTPUT,
                    'code' => <<<'R'
x <- iris$Sepal.Length
y <- iris$Petal.Length

pearson <- cor.test(x, y, method = "pearson", alternative = "two.sided", conf.level = 0.95)
cat(sprintf("Pearson  r   = %.3f ; IC 95 %% = [%.3f ; %.3f] ; p = %.2e\n",
            pearson$estimate, pearson$conf.int[1], pearson$conf.int[2], pearson$p.value))

spearman <- cor.test(x, y, method = "spearman", exact = FALSE) # Ex aequo : pas de p exacte.
cat(sprintf("Spearman rho = %.3f ; p = %.2e\n", spearman$estimate, spearman$p.value))

kendall <- cor.test(x, y, method = "kendall", exact = FALSE)
cat(sprintf("Kendall  tau = %.3f ; p = %.2e\n", kendall$estimate, kendall$p.value))

# Même calcul à l'intérieur d'une seule espèce : la liaison est bien plus faible.
setosa <- subset(iris, Species == "setosa")
r_setosa <- cor.test(setosa$Sepal.Length, setosa$Petal.Length)
cat(sprintf("Pearson (setosa seule) r = %.3f ; p = %.3f\n", r_setosa$estimate, r_setosa$p.value))
R,
                    'explanations' => [
                        ['title' => 'Choisir les deux variables', 'explanation' => 'x et y sont les longueurs du sépale et du pétale des 150 iris, mesurées sur les mêmes fleurs.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Corrélation de Pearson', 'explanation' => 'cor.test avec method = "pearson" renvoie r (estimate), son intervalle de confiance (conf.int) et la p-valeur du test « r = 0 ».', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Corrélation de Spearman', 'explanation' => 'method = "spearman" travaille sur les rangs. Les longueurs contiennent des ex aequo : exact = FALSE demande l’approximation et évite un avertissement.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Corrélation de Kendall', 'explanation' => 'method = "kendall" calcule le tau b, corrigé pour les ex aequo, avec une p-valeur par approximation normale.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Contrôler l’effet des groupes', 'explanation' => 'subset garde la seule espèce setosa ; le Pearson recalculé montre ce qui reste de la liaison dans un groupe homogène.', 'line_start' => 14, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Coefficient calculé : "pearson", "spearman" ou "kendall".', 'effect_if_increased' => 'Pearson mesure une liaison linéaire ; Spearman et Kendall une liaison monotone, plus robuste aux valeurs extrêmes.', 'starting_value' => '"pearson" si le nuage est linéaire'],
                        ['name' => 'alternative', 'role' => 'Sens de l’hypothèse alternative.', 'effect_if_increased' => '"two.sided" teste les deux sens ; "greater" ou "less" un seul sens choisi à l’avance.', 'starting_value' => '"two.sided"'],
                        ['name' => 'conf.level', 'role' => 'Niveau de confiance de l’intervalle de r (Pearson uniquement).', 'effect_if_increased' => 'Un niveau plus élevé élargit l’intervalle.', 'starting_value' => '0.95'],
                        ['name' => 'exact', 'role' => 'Demande une p-valeur exacte pour Spearman ou Kendall.', 'effect_if_increased' => 'TRUE est impossible avec des ex aequo ; FALSE utilise l’approximation, adaptée dès quelques dizaines d’observations.', 'starting_value' => 'FALSE avec des ex aequo'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tests-multiples',
            'title' => 'Tests multiples : Bonferroni, Holm et Benjamini-Hochberg',
            'level' => 'intermediaire',
            'summary' => 'Ajuster les p-valeurs quand on mène plusieurs tests à la fois, pour ne pas multiplier les fausses découvertes.',
            'principle' => 'Avec un seuil de 5 %, chaque test a 5 % de risque de conclure à tort à un effet. Si vous menez 10 tests indépendants alors qu’aucun effet n’existe, la probabilité d’au moins un faux positif monte à environ 40 %. Les corrections de tests multiples ajustent les p-valeurs pour contrôler ce risque. Bonferroni multiplie chaque p-valeur par le nombre de tests : c’est simple mais très prudent. Holm applique le même principe pas à pas : il est toujours au moins aussi puissant que Bonferroni, avec la même garantie (contrôle du FWER, family-wise error rate : probabilité d’au moins une erreur). Benjamini-Hochberg contrôle le FDR (false discovery rate, taux de fausses découvertes) : la proportion moyenne de faux positifs parmi les résultats déclarés significatifs ; il est plus puissant et adapté aux études exploratoires.',
            'when_to_use' => [
                'Vous comparez plusieurs groupes deux à deux après une ANOVA, ou vous testez plusieurs variables sur la même question.',
                'Vous voulez éviter qu’un seul résultat significatif parmi beaucoup de tests soit présenté comme une découverte.',
                'Bonferroni ou Holm si une seule fausse conclusion est grave ; Benjamini-Hochberg pour une exploration à grande échelle (gènes, indicateurs).',
            ],
            'when_to_avoid' => [
                'Vous ne menez qu’un seul test, défini à l’avance comme critère principal : aucune correction n’est nécessaire.',
                'Les tests ont été choisis après avoir regardé les données : aucune correction ne répare cette pratique (p-hacking).',
                'Les tests sont très fortement dépendants entre eux : Bonferroni devient excessivement prudent ; Benjamini-Hochberg suppose une dépendance positive ou nulle (sinon, utilisez la variante Benjamini-Yekutieli).',
            ],
            'result_reading' => 'Sur les 10 p-valeurs brutes, 6 sont inférieures à 0,05. Après Bonferroni, chaque p-valeur est multipliée par 10 (0,008 devient 0,08) et plafonnée à 1 : seul le test1 reste significatif. Holm multiplie la plus petite p-valeur par 10, la suivante par 9, etc. : ses p-valeurs ajustées (0,072 pour le test2) sont plus petites que celles de Bonferroni, mais ici il ne garde lui aussi que le test1. Benjamini-Hochberg conserve 3 découvertes (test1, test2 et test3, avec des p ajustées de 0,010, 0,040 et 0,040) ; test4 passe juste au-dessus du seuil (0,055). Python et R donnent les mêmes valeurs.',
            'report_sentence' => 'Parmi les 10 comparaisons, 6 étaient significatives au seuil de 5 % sans correction ; après correction de Holm (contrôle du risque d’au moins un faux positif), seule la comparaison 1 le reste (p ajustée = 0,010), et après correction de Benjamini-Hochberg (FDR à 5 %), 3 comparaisons sont retenues (p ajustées = 0,010 ; 0,040 ; 0,040).',
            'common_errors' => [
                'Ne corriger que les tests significatifs : la correction porte sur l’ensemble des tests réalisés, y compris ceux non rapportés.',
                'Choisir la correction après coup, celle qui donne le résultat souhaité.',
                'Comparer les p-valeurs ajustées à un seuil divisé par le nombre de tests : l’ajustement est déjà fait, on compare directement à 0,05.',
                'Confondre FWER et FDR : un FDR de 5 % accepte qu’environ 5 % des découvertes soient fausses, ce n’est pas la même garantie que Holm.',
                'Utiliser Bonferroni par habitude alors que Holm offre la même garantie avec plus de puissance.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-statsmodels', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
        brute  bonferroni   holm     BH
test1   0.001        0.01  0.010  0.010
test2   0.008        0.08  0.072  0.040
test3   0.012        0.12  0.096  0.040
test4   0.022        0.22  0.154  0.055
test5   0.034        0.34  0.204  0.068
test6   0.041        0.41  0.205  0.068
test7   0.090        0.90  0.360  0.129
test8   0.200        1.00  0.600  0.250
test9   0.470        1.00  0.940  0.522
test10  0.760        1.00  0.940  0.760
Nombre de tests rejetés au seuil 0,05 : {'brute': 6, 'bonferroni': 1, 'holm': 1, 'BH': 3}
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from statsmodels.stats.multitest import multipletests

# p-valeurs brutes de dix tests menés sur la même étude (exemple pédagogique).
p_brutes = [0.001, 0.008, 0.012, 0.022, 0.034, 0.041, 0.090, 0.200, 0.470, 0.760]
alpha = 0.05

resultats = pd.DataFrame({"brute": p_brutes}, index=[f"test{i}" for i in range(1, 11)])
rejets = {"brute": sum(p < alpha for p in p_brutes)}
for methode, nom in [("bonferroni", "bonferroni"), ("holm", "holm"), ("fdr_bh", "BH")]:
    rejet, p_ajustees, _, _ = multipletests(p_brutes, alpha=alpha, method=methode)
    resultats[nom] = p_ajustees
    rejets[nom] = int(rejet.sum())  # rejet vaut True si p ajustée < alpha.

print(resultats.round(3))
print("Nombre de tests rejetés au seuil 0,05 :", rejets)
PY,
                    'explanations' => [
                        ['title' => 'Définir les p-valeurs et le seuil', 'explanation' => 'Les dix p-valeurs sont saisies directement pour se concentrer sur la correction ; en pratique, elles viennent de vos tests (comparaisons deux à deux, plusieurs variables…). alpha est le seuil global visé.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Préparer le tableau de résultats', 'explanation' => 'Le DataFrame accueille une colonne par méthode. On compte d’abord les tests significatifs sans aucune correction.', 'line_start' => 8, 'line_end' => 9],
                        ['title' => 'Appliquer les trois corrections', 'explanation' => 'multipletests renvoie quatre éléments : les décisions de rejet, les p-valeurs ajustées et deux seuils corrigés de Šidák et Bonferroni, ignorés ici. La boucle applique Bonferroni, Holm puis Benjamini-Hochberg.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Afficher et compter', 'explanation' => 'Le tableau arrondi permet de comparer les p-valeurs ajustées ligne par ligne ; le dictionnaire résume le nombre de tests jugés significatifs par méthode.', 'line_start' => 15, 'line_end' => 16],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Méthode de correction : "bonferroni", "holm" (FWER) ou "fdr_bh" (Benjamini-Hochberg, FDR).', 'effect_if_increased' => 'Passer de Bonferroni à Holm puis à fdr_bh rend la correction de moins en moins sévère et augmente le nombre de découvertes.', 'starting_value' => '"holm" pour une conclusion ferme, "fdr_bh" pour explorer'],
                        ['name' => 'alpha', 'role' => 'Seuil global utilisé pour décider du rejet (rejet).', 'effect_if_increased' => 'Un alpha plus grand accepte plus de risque de fausse découverte ; il ne change pas les p-valeurs ajustées.', 'starting_value' => '0.05'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
       brute bonferroni  holm    BH
test1  0.001       0.01 0.010 0.010
test2  0.008       0.08 0.072 0.040
test3  0.012       0.12 0.096 0.040
test4  0.022       0.22 0.154 0.055
test5  0.034       0.34 0.204 0.068
test6  0.041       0.41 0.205 0.068
test7  0.090       0.90 0.360 0.129
test8  0.200       1.00 0.600 0.250
test9  0.470       1.00 0.940 0.522
test10 0.760       1.00 0.940 0.760
Nombre de tests rejetés au seuil 0,05 :
     brute bonferroni       holm         BH
         6          1          1          3
OUTPUT,
                    'code' => <<<'R'
# p-valeurs brutes de dix tests menés sur la même étude (exemple pédagogique).
p_brutes <- c(0.001, 0.008, 0.012, 0.022, 0.034, 0.041, 0.090, 0.200, 0.470, 0.760)
alpha <- 0.05

resultats <- data.frame(
  brute = p_brutes,
  bonferroni = p.adjust(p_brutes, method = "bonferroni"),
  holm = p.adjust(p_brutes, method = "holm"),
  BH = p.adjust(p_brutes, method = "BH"),
  row.names = paste0("test", 1:10)
)
print(round(resultats, 3))
cat("Nombre de tests rejetés au seuil 0,05 :\n")
print(colSums(resultats < alpha))
R,
                    'explanations' => [
                        ['title' => 'Définir les p-valeurs et le seuil', 'explanation' => 'Les dix p-valeurs sont saisies directement ; en pratique, elles proviennent de vos tests, par exemple les comparaisons deux à deux après une ANOVA.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Ajuster avec p.adjust', 'explanation' => 'p.adjust renvoie les p-valeurs ajustées pour la méthode demandée, dans le même ordre que les p-valeurs d’origine. Chaque colonne du data.frame correspond à une méthode.', 'line_start' => 5, 'line_end' => 11],
                        ['title' => 'Afficher et compter', 'explanation' => 'Les valeurs sont arrondies à trois décimales. La comparaison resultats < alpha donne TRUE ou FALSE ; colSums compte les TRUE, c’est-à-dire les tests significatifs par colonne.', 'line_start' => 12, 'line_end' => 14],
                    ],
                    'parameters' => [
                        ['name' => 'method', 'role' => 'Méthode de correction : "bonferroni", "holm", "BH" (Benjamini-Hochberg, aussi appelé "fdr") ou "BY".', 'effect_if_increased' => 'Bonferroni est le plus sévère, Holm un peu moins, BH beaucoup moins : il retient davantage de découvertes.', 'starting_value' => '"holm" par défaut dans R'],
                        ['name' => 'alpha', 'role' => 'Seuil auquel on compare les p-valeurs ajustées.', 'effect_if_increased' => 'Un seuil plus grand augmente le nombre de rejets et le risque d’erreur.', 'starting_value' => '0.05'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'taille-effet',
            'title' => 'Tailles d’effet : d de Cohen, êta² et odds ratio',
            'level' => 'intermediaire',
            'summary' => 'Mesurer l’ampleur d’une différence ou d’une liaison, car un résultat significatif n’est pas forcément important.',
            'principle' => 'Une p-valeur répond à la question « l’effet est-il probablement différent de zéro ? », pas à « l’effet est-il grand ? ». Avec assez d’observations, un écart minuscule devient significatif. Une taille d’effet mesure l’ampleur de l’effet, indépendamment de la taille de l’échantillon. Le d de Cohen exprime l’écart entre deux moyennes en nombre d’écarts-types (repères usuels : 0,2 petit, 0,5 moyen, 0,8 grand). L’êta² (êta carré) est la part de la variance totale expliquée par les groupes dans une ANOVA (0,01 petit, 0,06 moyen, 0,14 grand). L’odds ratio (rapport des cotes) compare les chances d’un événement entre deux groupes : 1 signifie aucun effet.',
            'when_to_use' => [
                'Vous rapportez un test de comparaison (t de Student, ANOVA, khi-deux) et voulez dire si l’effet est petit ou grand.',
                'Vous voulez comparer des études de tailles différentes ou préparer une méta-analyse.',
                'Vous calculez le nombre d’observations nécessaire pour une future étude (analyse de puissance).',
            ],
            'when_to_avoid' => [
                'Vous appliquez mécaniquement les seuils de Cohen (0,2 / 0,5 / 0,8) sans tenir compte du domaine : un petit effet peut être crucial en médecine.',
                'Les hypothèses du d de Cohen classique ne tiennent pas (variances très différentes entre groupes, distributions très asymétriques) : préférez le g de Hedges, le d de Glass ou une mesure basée sur les rangs.',
                'Vous ne fournissez pas d’intervalle de confiance alors que l’échantillon est petit : la taille d’effet est alors très imprécise.',
            ],
            'result_reading' => 'La largeur du sépale est plus faible chez versicolor que chez virginica : d = −0,641, soit un écart d’environ 0,64 écart-type (effet moyen). Le signe négatif vient seulement de l’ordre des groupes. Le test t donne p = 0,0018. L’êta² de 0,401 indique que l’espèce explique 40,1 % de la variance de la largeur du sépale chez les 150 iris : un effet grand. Sur le Titanic, l’odds ratio de survie femmes / hommes vaut 10,15 (IC 95 % [8,03 ; 12,83]) : la cote de survie des femmes est environ dix fois celle des hommes. Enfin, le même effet minuscule d = 0,05 donne p = 0,875 avec 20 observations par groupe, mais p = 5,76e-07 avec 20 000 : la p-valeur dépend de n, la taille d’effet non.',
            'report_sentence' => 'La largeur du sépale est plus faible chez versicolor que chez virginica (t de Student, p = 0,0018), avec une taille d’effet moyenne (d de Cohen = −0,641). L’espèce explique 40,1 % de la variance de la largeur du sépale (êta² = 0,401). Sur le Titanic, la cote de survie des femmes est 10,15 fois celle des hommes (odds ratio, IC 95 % [8,03 ; 12,83]).',
            'common_errors' => [
                'Conclure qu’un effet est important parce que p < 0,001 : la p-valeur mélange taille de l’effet et taille de l’échantillon.',
                'Conclure à l’absence d’effet parce que p > 0,05 alors que la taille d’effet est moyenne et l’échantillon petit.',
                'Confondre odds ratio et risque relatif : avec un événement fréquent (la survie ici), l’odds ratio exagère le rapport des probabilités.',
                'Comparer un êta² partiel (plusieurs facteurs) à un êta² simple : ils ne mesurent pas la même chose.',
                'Oublier de préciser le sens de la différence : le signe du d dépend de l’ordre des groupes.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'distribution',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-pingouin', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pingouin',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'SciPy', 'pingouin', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'pingouin 0.7.0', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'pingouin 0.7.0', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
d de Cohen = -0.641 ; p du test t = 0.0018
Êta carré (espèce) = 0.401
Odds ratio = 10.15 ; IC 95 % = [8.03 ; 12.83]
n =    20 par groupe : p = 0.875
n =   200 par groupe : p = 0.617
n =  2000 par groupe : p = 0.114
n = 20000 par groupe : p = 5.76e-07
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pingouin as pg
from scipy import stats
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).frame
largeur = iris["sepal width (cm)"]
versicolor, virginica = largeur[iris["target"] == 1], largeur[iris["target"] == 2]

# 1. d de Cohen : écart des moyennes divisé par l'écart-type commun.
d = pg.compute_effsize(versicolor, virginica, paired=False, eftype="cohen")
p = stats.ttest_ind(versicolor, virginica, equal_var=True).pvalue
print(f"d de Cohen = {d:.3f} ; p du test t = {p:.4f}")

# 2. Êta carré : part de la variance de la largeur expliquée par l'espèce.
moyenne = largeur.mean()
sc_total = ((largeur - moyenne) ** 2).sum()
sc_espece = sum(len(g) * (g.mean() - moyenne) ** 2 for _, g in largeur.groupby(iris["target"]))
print(f"Êta carré (espèce) = {sc_espece / sc_total:.3f}")

# 3. Odds ratio de survie, femmes contre hommes (Titanic agrégé).
table = np.array([[344, 126], [367, 1364]])  # lignes : femmes, hommes ; colonnes : survie oui, non
ratio = (table[0, 0] * table[1, 1]) / (table[0, 1] * table[1, 0])
erreur = np.sqrt((1 / table).sum())  # Erreur type du log de l'odds ratio (méthode de Woolf).
bornes = np.exp(np.log(ratio) + np.array([-1.96, 1.96]) * erreur)
print(f"Odds ratio = {ratio:.2f} ; IC 95 % = [{bornes[0]:.2f} ; {bornes[1]:.2f}]")

# 4. Même effet minuscule (d = 0,05), p de plus en plus petite quand n grandit.
for n in [20, 200, 2000, 20000]:
    stat_t = 0.05 * np.sqrt(n / 2)  # n observations par groupe.
    print(f"n = {n:>5} par groupe : p = {2 * stats.t.sf(stat_t, df=2 * n - 2):.3g}")
PY,
                    'explanations' => [
                        ['title' => 'Préparer deux groupes', 'explanation' => 'On extrait la largeur du sépale des 50 versicolor (target = 1) et des 50 virginica (target = 2).', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'd de Cohen et test t', 'explanation' => 'compute_effsize calcule (moyenne 1 − moyenne 2) / écart-type commun. Le test t de Student est affiché à côté pour opposer significativité et ampleur.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Êta carré à la main', 'explanation' => 'L’êta² est la somme des carrés due à l’espèce (écarts des moyennes de groupe à la moyenne générale) divisée par la somme des carrés totale. Un calcul de quelques lignes suffit.', 'line_start' => 15, 'line_end' => 19],
                        ['title' => 'Odds ratio et son intervalle', 'explanation' => 'Le tableau Titanic de R (2 201 personnes) est recopié agrégé par sexe et survie. L’odds ratio vaut (a x d) / (b x c) ; l’intervalle de Woolf se calcule sur l’échelle logarithmique puis revient à l’échelle d’origine avec exp.', 'line_start' => 21, 'line_end' => 26],
                        ['title' => 'Significatif ne veut pas dire important', 'explanation' => 'Pour deux groupes de n observations, la statistique t vaut d x racine(n / 2). Avec un d fixé à 0,05, la boucle calcule la p-valeur bilatérale exacte pour des tailles croissantes : seul n change.', 'line_start' => 28, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'eftype', 'role' => 'Type de taille d’effet calculé par compute_effsize.', 'effect_if_increased' => '"cohen" donne le d de Cohen ; "hedges" le g de Hedges, corrigé pour les petits échantillons ; "odds-ratio" convertit d en odds ratio.', 'starting_value' => '"cohen"'],
                        ['name' => 'paired', 'role' => 'Indique si les deux séries sont appariées (mêmes individus).', 'effect_if_increased' => 'True change la formule de l’écart-type de référence.', 'starting_value' => 'False pour deux groupes indépendants'],
                        ['name' => 'equal_var', 'role' => 'Suppose des variances égales dans le test t.', 'effect_if_increased' => 'False lance le test de Welch, plus sûr si les variances diffèrent.', 'starting_value' => 'True ici, cohérent avec le d de Cohen à écart-type commun'],
                        ['name' => '1.96', 'role' => 'Quantile de la loi normale pour un intervalle de confiance à 95 %.', 'effect_if_increased' => '2.576 donne un intervalle à 99 %, plus large.', 'starting_value' => '1.96'],
                        ['name' => 'df', 'role' => 'Degrés de liberté de la loi de Student : 2n − 2 pour deux groupes de n.', 'effect_if_increased' => 'Au-delà de quelques dizaines, la loi de Student se rapproche de la loi normale.', 'starting_value' => '2 * n - 2'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
d de Cohen = -0.641 ; p du test t = 0.0018
Êta carré (espèce) = 0.401
Odds ratio = 10.15 ; IC 95 % = [8.03 ; 12.83]
n =    20 par groupe : p = 0.875
n =   200 par groupe : p = 0.617
n =  2000 par groupe : p = 0.114
n = 20000 par groupe : p = 5.76e-07
OUTPUT,
                    'code' => <<<'R'
versicolor <- iris$Sepal.Width[iris$Species == "versicolor"]
virginica <- iris$Sepal.Width[iris$Species == "virginica"]

# 1. d de Cohen : écart des moyennes divisé par l'écart-type commun.
n1 <- length(versicolor); n2 <- length(virginica)
sd_commun <- sqrt(((n1 - 1) * var(versicolor) + (n2 - 1) * var(virginica)) / (n1 + n2 - 2))
d <- (mean(versicolor) - mean(virginica)) / sd_commun
p <- t.test(versicolor, virginica, var.equal = TRUE)$p.value
cat(sprintf("d de Cohen = %.3f ; p du test t = %.4f\n", d, p))

# 2. Êta carré : part de la variance de la largeur expliquée par l'espèce.
sc <- summary(aov(Sepal.Width ~ Species, data = iris))[[1]][["Sum Sq"]]
cat(sprintf("Êta carré (espèce) = %.3f\n", sc[1] / sum(sc)))

# 3. Odds ratio de survie, femmes contre hommes (Titanic agrégé).
survie <- margin.table(Titanic, c(2, 4))[c("Female", "Male"), c("Yes", "No")]
ratio <- (survie[1, 1] * survie[2, 2]) / (survie[1, 2] * survie[2, 1])
erreur <- sqrt(sum(1 / survie)) # Erreur type du log de l'odds ratio (méthode de Woolf).
bornes <- exp(log(ratio) + c(-1.96, 1.96) * erreur)
cat(sprintf("Odds ratio = %.2f ; IC 95 %% = [%.2f ; %.2f]\n", ratio, bornes[1], bornes[2]))

# 4. Même effet minuscule (d = 0,05), p de plus en plus petite quand n grandit.
for (n in c(20, 200, 2000, 20000)) {
  stat_t <- 0.05 * sqrt(n / 2) # n observations par groupe.
  cat(sprintf("n = %5d par groupe : p = %.3g\n", n, 2 * pt(stat_t, df = 2 * n - 2, lower.tail = FALSE)))
}
R,
                    'explanations' => [
                        ['title' => 'Préparer deux groupes', 'explanation' => 'On extrait la largeur du sépale des 50 versicolor et des 50 virginica du jeu iris.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'd de Cohen et test t', 'explanation' => 'L’écart-type commun combine les deux variances pondérées par leurs degrés de liberté ; d est l’écart des moyennes divisé par cet écart-type. Le calcul en R de base donne la même valeur que effectsize::cohens_d. Le test t est affiché à côté.', 'line_start' => 4, 'line_end' => 9],
                        ['title' => 'Êta carré depuis l’ANOVA', 'explanation' => 'summary(aov(...)) fournit la table d’ANOVA ; la colonne « Sum Sq » contient la somme des carrés due à l’espèce puis la somme résiduelle. L’êta² est la première divisée par leur total (comme effectsize::eta_squared).', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Odds ratio et son intervalle', 'explanation' => 'margin.table(Titanic, c(2, 4)) agrège le tableau par sexe et survie ; les crochets réordonnent lignes et colonnes (femmes puis hommes, oui puis non). L’intervalle de Woolf est calculé sur le logarithme de l’odds ratio.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Significatif ne veut pas dire important', 'explanation' => 'Avec un d fixé à 0,05, la statistique t vaut d x racine(n / 2) et pt donne la p-valeur bilatérale : la p-valeur s’effondre quand n grandit alors que l’effet reste minuscule.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'var.equal', 'role' => 'Suppose des variances égales dans t.test.', 'effect_if_increased' => 'FALSE (valeur par défaut de R) lance le test de Welch, plus sûr si les variances diffèrent.', 'starting_value' => 'TRUE ici, cohérent avec le d à écart-type commun'],
                        ['name' => 'margin.table (margin)', 'role' => 'Dimensions conservées du tableau Titanic (1 classe, 2 sexe, 3 âge, 4 survie).', 'effect_if_increased' => 'Ajouter 1 garderait la classe de voyage et produirait un odds ratio par classe.', 'starting_value' => 'c(2, 4)'],
                        ['name' => '1.96', 'role' => 'Quantile de la loi normale pour un intervalle à 95 %.', 'effect_if_increased' => '2.576 donne un intervalle à 99 %, plus large.', 'starting_value' => '1.96'],
                        ['name' => 'lower.tail', 'role' => 'Choisit la queue de la loi de Student calculée par pt.', 'effect_if_increased' => 'FALSE donne la probabilité de dépasser t ; multipliée par 2, c’est la p-valeur bilatérale.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'intervalles-confiance-bootstrap',
            'title' => 'Intervalles de confiance et bootstrap',
            'level' => 'intermediaire',
            'summary' => 'Encadrer une estimation par un intervalle de confiance, avec la formule de Student ou par rééchantillonnage bootstrap.',
            'principle' => 'Une moyenne calculée sur un échantillon n’est qu’une estimation de la moyenne de la population. Un intervalle de confiance à 95 % est construit par une méthode qui, répétée sur de nombreux échantillons, contiendrait la vraie valeur dans 95 % des cas. La formule de Student suppose que la moyenne suit à peu près une loi normale, ce qui est raisonnable avec des données pas trop asymétriques ou un échantillon assez grand. Le bootstrap ne demande pas cette formule : il tire au hasard, avec remise, des milliers d’échantillons de même taille dans les données, recalcule la statistique sur chacun et lit l’intervalle dans la distribution obtenue. Il s’applique aussi à des statistiques sans formule simple, comme la médiane. La méthode des percentiles prend directement les quantiles 2,5 % et 97,5 % ; la méthode BCa (bias-corrected and accelerated, corrigée du biais et accélérée) corrige en plus le biais et l’asymétrie.',
            'when_to_use' => [
                'Vous voulez rapporter une estimation (moyenne, médiane, écart, corrélation) avec sa précision, et pas seulement une p-valeur.',
                'La statistique n’a pas de formule d’intervalle simple (médiane, rapport de deux moyennes, coefficient de Gini).',
                'Vous doutez de la normalité et l’échantillon contient au moins quelques dizaines d’observations indépendantes.',
            ],
            'when_to_avoid' => [
                'L’échantillon est très petit (moins d’une quinzaine de valeurs) : le bootstrap ne peut pas inventer l’information qui manque.',
                'Les observations sont dépendantes (séries temporelles, mesures répétées, grappes) : le bootstrap simple les traite à tort comme indépendantes ; il faut un bootstrap par blocs ou par grappes.',
                'Vous estimez une valeur extrême (minimum, maximum) : le bootstrap des percentiles est alors très mal calibré.',
            ],
            'result_reading' => 'Les 50 versicolor ont une longueur moyenne de sépale de 5,936 cm (médiane 5,900). L’intervalle de Student pour la moyenne est [5,789 ; 6,083], identique en Python et en R. Le bootstrap donne des intervalles très proches : [5,794 ; 6,078] (percentiles) et [5,794 ; 6,082] (BCa) en Python, [5,792 ; 6,076] en R. Ces petits écarts sont normaux : Python et R n’utilisent pas le même générateur de nombres aléatoires, donc pas les mêmes 9 999 rééchantillons ; les implémentations de BCa diffèrent aussi légèrement. Pour la médiane, les deux langages donnent [5,700 ; 6,100] : les longueurs étant mesurées au millimètre, la médiane ne prend que quelques valeurs possibles. L’erreur type bootstrap (0,072) est presque égale à l’erreur type théorique (0,073) : ici, la formule de Student est fiable.',
            'report_sentence' => 'La longueur moyenne du sépale des iris versicolor est de 5,936 cm (IC 95 % de Student [5,789 ; 6,083] ; n = 50) ; un bootstrap BCa à 9 999 rééchantillonnages donne un intervalle très proche ([5,794 ; 6,082]), et la médiane vaut 5,900 cm (IC 95 % bootstrap [5,700 ; 6,100]).',
            'common_errors' => [
                'Dire « la vraie moyenne a 95 % de chances d’être dans cet intervalle » : c’est la méthode qui a 95 % de réussite, pas cet intervalle précis.',
                'Utiliser trop peu de rééchantillonnages (100 ou 200) : les bornes changent d’une exécution à l’autre ; visez au moins 2 000, idéalement 10 000.',
                'Oublier de fixer la graine : l’intervalle bootstrap change légèrement à chaque exécution.',
                'Rééchantillonner des observations dépendantes comme si elles étaient indépendantes.',
                'Attendre exactement les mêmes bornes bootstrap en Python et en R : seules les formules (Student) donnent des résultats identiques.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'distribution',
            'taxonomies' => ['domaine-statistique', 'objectif-decrire', 'etape-interpreter', 'outil-scipy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['NumPy', 'SciPy', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
n = 50 ; moyenne = 5.936 ; médiane = 5.900
Student   , moyenne : [5.789 ; 6.083]
percentile, moyenne : [5.794 ; 6.078]
BCa       , moyenne : [5.794 ; 6.082]
percentile, médiane : [5.700 ; 6.100]
BCa       , médiane : [5.700 ; 6.100]
Erreur type : Student 0.073 ; bootstrap 0.072
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
from scipy import stats
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).frame
x = iris.loc[iris["target"] == 1, "sepal length (cm)"].to_numpy()  # 50 fleurs versicolor
n, moyenne = len(x), x.mean()
print(f"n = {n} ; moyenne = {moyenne:.3f} ; médiane = {np.median(x):.3f}")

# 1. Intervalle classique de Student pour la moyenne.
erreur_type = x.std(ddof=1) / np.sqrt(n)
t_crit = stats.t.ppf(0.975, df=n - 1)
print(f"Student   , moyenne : [{moyenne - t_crit * erreur_type:.3f} ; {moyenne + t_crit * erreur_type:.3f}]")

# 2. Bootstrap : 9999 rééchantillonnages avec remise (même graine pour chaque méthode).
def bootstrap(statistique, methode):
    return stats.bootstrap((x,), statistique, n_resamples=9999, confidence_level=0.95,
                           method=methode, rng=np.random.default_rng(42))

for statistique, nom in [(np.mean, "moyenne"), (np.median, "médiane")]:
    for methode in ["percentile", "BCa"]:
        ic = bootstrap(statistique, methode).confidence_interval
        print(f"{methode:<10}, {nom} : [{ic.low:.3f} ; {ic.high:.3f}]")
print(f"Erreur type : Student {erreur_type:.3f} ; bootstrap {bootstrap(np.mean, 'BCa').standard_error:.3f}")
PY,
                    'explanations' => [
                        ['title' => 'Préparer l’échantillon', 'explanation' => 'On garde la longueur du sépale des 50 iris versicolor (target = 1), convertie en tableau NumPy, et on affiche la moyenne et la médiane observées.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Intervalle de Student', 'explanation' => 'L’erreur type de la moyenne vaut écart-type / racine(n) ; ddof=1 utilise l’écart-type d’échantillon. Le quantile 0,975 de la loi de Student à n − 1 degrés de liberté donne les bornes à 95 %.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Définir le bootstrap', 'explanation' => 'stats.bootstrap attend un tuple de données, d’où (x,). Un nouveau générateur de graine 42 est créé à chaque appel : toutes les méthodes travaillent sur les mêmes rééchantillons.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Comparer méthodes et statistiques', 'explanation' => 'La double boucle calcule l’intervalle percentile et l’intervalle BCa pour la moyenne puis pour la médiane, qui n’a pas de formule d’intervalle simple.', 'line_start' => 20, 'line_end' => 23],
                        ['title' => 'Comparer les erreurs types', 'explanation' => 'standard_error est l’écart-type des 9 999 moyennes rééchantillonnées. S’il est proche de l’erreur type théorique, la formule de Student est fiable.', 'line_start' => 24, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'n_resamples', 'role' => 'Nombre d’échantillons bootstrap tirés avec remise.', 'effect_if_increased' => 'Des bornes plus stables d’une graine à l’autre, au prix d’un calcul plus long.', 'starting_value' => '9999'],
                        ['name' => 'confidence_level', 'role' => 'Niveau de confiance de l’intervalle.', 'effect_if_increased' => '0,99 élargit l’intervalle.', 'starting_value' => '0.95'],
                        ['name' => 'method', 'role' => 'Méthode de construction de l’intervalle bootstrap.', 'effect_if_increased' => '"percentile" lit directement les quantiles ; "BCa" (par défaut) corrige biais et asymétrie ; "basic" retourne les quantiles autour de l’estimation.', 'starting_value' => '"BCa"'],
                        ['name' => 'rng', 'role' => 'Générateur de nombres aléatoires qui fixe les rééchantillons.', 'effect_if_increased' => 'Une autre graine donne des bornes légèrement différentes.', 'starting_value' => 'np.random.default_rng(42)'],
                        ['name' => 'ddof', 'role' => 'Correction du dénominateur de l’écart-type (n − ddof).', 'effect_if_increased' => '1 donne l’écart-type d’échantillon, utilisé par la formule de Student et par R.', 'starting_value' => '1'],
                    ],
                ],
                [
                    'slug' => 'r-boot',
                    'language' => 'r',
                    'libraries' => ['boot'],
                    'target_versions' => ['R 4.5.2', 'boot 1.3-32'],
                    'tested_versions' => ['R 4.5.2', 'boot 1.3-32'],
                    'sample_output' => <<<'OUTPUT'
n = 50 ; moyenne = 5.936 ; médiane = 5.900
Student   , moyenne : [5.789 ; 6.083]
percentile, moyenne : [5.792 ; 6.076]
BCa       , moyenne : [5.792 ; 6.076]
percentile, médiane : [5.700 ; 6.100]
BCa       , médiane : [5.700 ; 6.100]
Erreur type : Student 0.073 ; bootstrap 0.072
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(boot))

x <- iris$Sepal.Length[iris$Species == "versicolor"] # 50 fleurs versicolor
n <- length(x)
cat(sprintf("n = %d ; moyenne = %.3f ; médiane = %.3f\n", n, mean(x), median(x)))

# 1. Intervalle classique de Student pour la moyenne.
ic_t <- t.test(x, conf.level = 0.95)$conf.int
cat(sprintf("Student   , moyenne : [%.3f ; %.3f]\n", ic_t[1], ic_t[2]))

# 2. Bootstrap : 9999 rééchantillonnages avec remise.
moyenne_boot <- function(donnees, indices) mean(donnees[indices])
mediane_boot <- function(donnees, indices) median(donnees[indices])
for (nom in c("moyenne", "médiane")) {
  set.seed(42)
  b <- boot(x, statistic = if (nom == "moyenne") moyenne_boot else mediane_boot, R = 9999)
  ic <- boot.ci(b, conf = 0.95, type = c("perc", "bca"))
  cat(sprintf("percentile, %s : [%.3f ; %.3f]\n", nom, ic$percent[4], ic$percent[5]))
  cat(sprintf("BCa       , %s : [%.3f ; %.3f]\n", nom, ic$bca[4], ic$bca[5]))
  if (nom == "moyenne") erreur_boot <- sd(b$t)
}
cat(sprintf("Erreur type : Student %.3f ; bootstrap %.3f\n", sd(x) / sqrt(n), erreur_boot))
R,
                    'explanations' => [
                        ['title' => 'Préparer l’échantillon', 'explanation' => 'boot est livré avec R. On garde la longueur du sépale des 50 versicolor et on affiche la moyenne et la médiane observées.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Intervalle de Student', 'explanation' => 't.test calcule l’intervalle de confiance de la moyenne par la formule de Student ; on ne lit ici que conf.int, pas le test.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Écrire la statistique à rééchantillonner', 'explanation' => 'boot exige une fonction à deux arguments : les données et les indices tirés avec remise. Elle renvoie la statistique calculée sur l’échantillon bootstrap.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Lancer le bootstrap et lire les intervalles', 'explanation' => 'set.seed fixe les tirages avant chaque bootstrap. boot.ci calcule les intervalles percentiles et BCa ; les bornes sont dans les colonnes 4 et 5 de $percent et $bca.', 'line_start' => 14, 'line_end' => 21],
                        ['title' => 'Comparer les erreurs types', 'explanation' => 'b$t contient les 9 999 moyennes rééchantillonnées ; leur écart-type est l’erreur type bootstrap, comparée à sd(x) / racine(n).', 'line_start' => 22, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'R', 'role' => 'Nombre de rééchantillonnages bootstrap.', 'effect_if_increased' => 'Des bornes plus stables, au prix d’un calcul plus long ; BCa exige R supérieur au nombre d’observations.', 'starting_value' => '9999'],
                        ['name' => 'statistic', 'role' => 'Fonction (données, indices) qui calcule la statistique étudiée.', 'effect_if_increased' => 'Remplacer mean par median, sd ou cor change la statistique encadrée.', 'starting_value' => 'function(donnees, indices) mean(donnees[indices])'],
                        ['name' => 'conf', 'role' => 'Niveau de confiance des intervalles de boot.ci (conf.level pour t.test).', 'effect_if_increased' => '0,99 élargit les intervalles.', 'starting_value' => '0.95'],
                        ['name' => 'type', 'role' => 'Méthodes d’intervalle demandées à boot.ci.', 'effect_if_increased' => '"perc" lit les quantiles, "bca" corrige biais et asymétrie, "norm" et "basic" sont d’autres variantes.', 'starting_value' => 'c("perc", "bca")'],
                        ['name' => 'set.seed', 'role' => 'Fixe la graine des tirages avec remise.', 'effect_if_increased' => 'Une autre graine donne des bornes légèrement différentes.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['khi-deux-independance', 'tableaux-croises', 'precedente'],
        ['khi-deux-independance', 'logique-test-statistique', 'precedente'],
        ['khi-deux-independance', 'taille-effet', 'suivante'],
        ['khi-deux-independance', 'afc', 'suivante'],
        ['khi-deux-independance', 'correlation', 'alternative'],
        ['correlation', 'logique-test-statistique', 'precedente'],
        ['correlation', 'tests-normalite', 'precedente'],
        ['correlation', 'regression-lineaire-simple', 'suivante'],
        ['correlation', 'khi-deux-independance', 'alternative'],
        ['tests-multiples', 'anova', 'precedente'],
        ['tests-multiples', 'logique-test-statistique', 'precedente'],
        ['tests-multiples', 'taille-effet', 'suivante'],
        ['taille-effet', 'comparer-deux-moyennes', 'precedente'],
        ['taille-effet', 'anova', 'precedente'],
        ['taille-effet', 'intervalles-confiance-bootstrap', 'suivante'],
        ['intervalles-confiance-bootstrap', 'indicateurs-position-dispersion', 'precedente'],
        ['intervalles-confiance-bootstrap', 'taille-effet', 'precedente'],
        ['intervalles-confiance-bootstrap', 'tests-non-parametriques', 'alternative'],
    ],
];
