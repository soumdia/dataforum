<?php

// Lot 74 : Parties 7 et 8, économétrie (splines et GAM, modèles mixtes, panel, variables instrumentales,
// régression quantile, probit et tobit) et séries temporelles avancées (ARIMAX, VAR, GARCH, Prophet,
// machine learning et deep learning pour la prévision). Code non exécuté : à tester.

$outils = [
    'outil-pygam' => 'pygam',
    'outil-mgcv' => 'mgcv (R)',
    'outil-linearmodels' => 'linearmodels',
    'outil-plm' => 'plm (R)',
    'outil-aer' => 'AER (R)',
    'outil-quantreg' => 'quantreg (R)',
    'outil-arch' => 'arch',
    'outil-rugarch' => 'rugarch (R)',
    'outil-vars' => 'vars (R)',
    'outil-darts' => 'Darts',
];

$taxonomies = [];
foreach ($outils as $slug => $name) {
    $taxonomies[] = ['type' => 'outil', 'name' => $name, 'slug' => $slug];
}

return [
    'taxonomies' => $taxonomies,
    'fiches' => [
        [
            'slug' => 'regression-polynomiale-splines-gam',
            'title' => 'Régression polynomiale, splines et GAM',
            'level' => 'intermediaire',
            'summary' => 'Modéliser une relation courbe : polynôme, spline cubique naturelle, puis modèle additif généralisé (GAM) qui choisit lui-même la souplesse de chaque courbe.',
            'principle' => 'La régression linéaire suppose qu’une variable agit en ligne droite. Quand la relation est courbe, on peut ajouter des puissances de la variable (x², x³) : c’est la régression polynomiale, simple mais instable aux extrémités. Une spline découpe l’axe de x en morceaux reliés par des nœuds (knots) et ajuste un petit polynôme sur chaque morceau, en imposant que la courbe reste lisse aux raccords ; la spline naturelle devient linéaire au-delà des nœuds extrêmes, ce qui évite les envolées. Le GAM (Generalized Additive Model, modèle additif généralisé) additionne une fonction lisse par variable, y = f1(x1) + f2(x2) + …, et choisit la souplesse de chaque fonction par une pénalité de lissage estimée sur les données. Le modèle reste lisible : on trace l’effet de chaque variable, toutes choses égales par ailleurs. On peut aussi lisser deux variables ensemble, comme la latitude et la longitude, pour obtenir une surface.',
            'when_to_use' => [
                'Le graphique des résidus d’une régression linéaire montre une courbure nette en fonction d’une variable.',
                'Vous voulez un modèle plus souple qu’une droite mais qui reste interprétable variable par variable, contrairement à une forêt aléatoire.',
                'Une variable a un effet à seuil ou de saturation (le revenu augmente le prix jusqu’à un plafond) que vous voulez décrire.',
            ],
            'when_to_avoid' => [
                'La relation est réellement linéaire : le GAM retrouve alors une droite, mais une régression simple suffit et se lit mieux.',
                'Vous avez peu d’observations (quelques dizaines) : une courbe souple suit le bruit et le surapprentissage guette.',
                'Les interactions complexes entre de nombreuses variables dominent : un modèle d’arbres (gradient boosting) les capte mieux qu’une somme de courbes.',
            ],
            'result_reading' => 'Commencez par comparer les AIC du polynôme et de la spline : le plus petit indique le meilleur compromis entre ajustement et complexité ; un écart de quelques unités est faible, un écart de plusieurs dizaines est net. Dans le résumé du GAM, chaque terme lisse s(…) ou te(…) reçoit un nombre de degrés de liberté effectifs (edf en R, EDoF en pygam) : une valeur proche de 1 signifie un effet quasi linéaire, une valeur de 5 ou plus une courbe marquée. La p-value associée teste si la fonction est différente de zéro. Le pourcentage de déviance expliquée (ou le pseudo R²) se lit comme un R². En R, k.check affiche un k-index : s’il est nettement inférieur à 1 avec une p-value faible, la base de splines est trop petite et il faut augmenter k. Le tableau d’effet partiel doit montrer une hausse de la valeur avec le revenu qui ralentit pour les revenus élevés ; si la courbe ondule fortement, le lissage est trop faible. Attendez-vous aussi à voir l’effet du plafond de valeur_mediane (5, soit 500 000 dollars) qui aplatit le haut de la courbe.',
            'report_sentence' => 'Un modèle additif généralisé (n = [5 000], lissage choisi par [REML]) montre un effet non linéaire du revenu médian sur la valeur des logements (edf = [valeur], F = [valeur], p [< 0,001]), croissant puis s’aplatissant au-delà de [valeur] ; le modèle explique [valeur] % de la déviance, contre [valeur] % pour le modèle linéaire (AIC [valeur] contre [valeur]).',
            'common_errors' => [
                'Monter le degré du polynôme jusqu’à 6 ou 8 : la courbe oscille et explose aux extrémités, une spline est plus sûre.',
                'Interpréter les coefficients d’un polynôme ou d’une base de splines un par un : seule la courbe d’ensemble a un sens.',
                'Fixer un nombre de nœuds (k) trop petit dans un GAM puis conclure que l’effet est simple, sans vérifier avec k.check.',
                'Prédire au-delà de la plage observée de x : une courbe souple n’a aucune information hors des données.',
                'Oublier que les résidus doivent toujours vérifier les hypothèses habituelles (variance constante, indépendance) : le GAM ne les rend pas facultatives.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-pygam', 'outil-mgcv', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pygam',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'statsmodels', 'pygam'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14.4', 'pygam 0.10.1'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf
from pygam import LinearGAM, s, te

donnees = pd.read_csv("logements_californie.csv")
donnees = donnees.sample(n=5000, random_state=42)  # échantillon pour aller plus vite

# 1. Polynôme de degré 3 sur le revenu (I() protège le calcul des puissances).
poly = smf.ols("valeur_mediane ~ revenu_median + I(revenu_median**2) + I(revenu_median**3)", data=donnees).fit()

# 2. Spline cubique naturelle à 5 degrés de liberté (fonction cr de patsy).
spline = smf.ols("valeur_mediane ~ cr(revenu_median, df=5)", data=donnees).fit()
print("AIC polynôme :", round(poly.aic, 1), "| AIC spline :", round(spline.aic, 1))

# 3. GAM : une courbe par variable, une surface pour la position géographique.
X = donnees[["revenu_median", "age_median_logement", "latitude", "longitude"]].to_numpy()
y = donnees["valeur_mediane"].to_numpy()
gam = LinearGAM(s(0, n_splines=20) + s(1) + te(2, 3))
gam.gridsearch(X, y, progress=False)  # choisit la pénalité de lissage lam par GCV
gam.summary()

# 4. Effet partiel du revenu, les autres variables étant fixées.
grille = gam.generate_X_grid(term=0, n=6)
effet, ic = gam.partial_dependence(term=0, X=grille, width=0.95)
print(pd.DataFrame({"revenu": grille[:, 0], "effet": effet,
                    "ic_bas": ic[:, 0], "ic_haut": ic[:, 1]}).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'On lit le fichier des logements californiens (20 640 quartiers) et on tire 5 000 lignes avec une graine fixe : les GAM restent rapides et le résultat est reproductible.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Ajuster un polynôme', 'explanation' => 'La formule ajoute revenu², puis revenu³. I() indique à la formule de calculer la puissance au lieu de l’interpréter comme une interaction. Le modèle reste une régression linéaire dans ses coefficients.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Ajuster une spline et comparer', 'explanation' => 'cr() construit une base de spline cubique naturelle à 5 degrés de liberté, que la régression combine. L’AIC compare les deux modèles : plus il est petit, meilleur est le compromis entre ajustement et nombre de paramètres.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Construire le GAM', 'explanation' => 's(0) est une fonction lisse de la colonne 0 (revenu) avec 20 fonctions de base, s(1) une fonction lisse de l’âge, te(2, 3) une surface lisse de la latitude et de la longitude. gridsearch essaie plusieurs pénalités de lissage et garde celle qui minimise le critère GCV (validation croisée généralisée). summary affiche les degrés de liberté effectifs et les p-values de chaque terme.', 'line_start' => 16, 'line_end' => 21],
                        ['title' => 'Lire l’effet du revenu', 'explanation' => 'generate_X_grid crée 6 valeurs régulières du revenu. partial_dependence renvoie la contribution du terme revenu à la prédiction et son intervalle de confiance à 95 %. On lit la forme : montée rapide, puis aplatissement.', 'line_start' => 23, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'df (de cr)', 'role' => 'Nombre de fonctions de base de la spline, donc sa souplesse.', 'effect_if_increased' => 'Courbe plus souple, qui finit par suivre le bruit.', 'starting_value' => '4 à 6'],
                        ['name' => 'n_splines', 'role' => 'Nombre maximal de fonctions de base d’un terme s() de pygam.', 'effect_if_increased' => 'Permet des formes plus complexes ; la pénalité lam limite ensuite la souplesse réelle.', 'starting_value' => '20 (défaut de pygam)'],
                        ['name' => 'lam (grille de gridsearch)', 'role' => 'Pénalité de lissage : plus elle est forte, plus la courbe est rigide.', 'effect_if_increased' => 'Une pénalité très forte ramène chaque terme vers une droite.', 'starting_value' => 'grille par défaut de 1e-3 à 1e3'],
                        ['name' => 'width', 'role' => 'Niveau de l’intervalle de confiance de l’effet partiel.', 'effect_if_increased' => 'Intervalle plus large.', 'starting_value' => '0.95'],
                    ],
                ],
                [
                    'slug' => 'r-mgcv',
                    'language' => 'r',
                    'libraries' => ['mgcv', 'splines'],
                    'target_versions' => ['R 4.4', 'mgcv 1.9-1'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(mgcv))
library(splines)

donnees <- read.csv("logements_californie.csv")
set.seed(42)
donnees <- donnees[sample(nrow(donnees), 5000), ]  # échantillon pour aller plus vite

# 1. Polynôme orthogonal de degré 3 sur le revenu.
poly3 <- lm(valeur_mediane ~ poly(revenu_median, 3), data = donnees)

# 2. Spline cubique naturelle à 5 degrés de liberté.
spline5 <- lm(valeur_mediane ~ ns(revenu_median, df = 5), data = donnees)
print(AIC(poly3, spline5))

# 3. GAM : lissage choisi automatiquement par REML.
gam1 <- gam(valeur_mediane ~ s(revenu_median, k = 20) + s(age_median_logement) +
              te(latitude, longitude), data = donnees, method = "REML")
summary(gam1)
print(k.check(gam1))  # la base de chaque terme est-elle assez grande ?

# 4. Le GAM fait-il mieux qu'un modèle linéaire ?
lineaire <- lm(valeur_mediane ~ revenu_median + age_median_logement + latitude + longitude,
               data = donnees)
print(AIC(lineaire, gam1))

# 5. Prédictions pour 6 revenus, à âge et position fixés.
grille <- data.frame(revenu_median = seq(1, 11, by = 2), age_median_logement = 30,
                     latitude = 34, longitude = -118)
print(round(predict(gam1, grille, se.fit = TRUE)$fit, 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et échantillonner', 'explanation' => 'mgcv fournit gam ; splines fournit ns. On tire 5 000 quartiers avec set.seed(42) pour un calcul rapide et reproductible (l’échantillon diffère de celui de Python).', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Polynôme et spline', 'explanation' => 'poly(revenu_median, 3) crée des polynômes orthogonaux, moins corrélés entre eux que x, x², x³. ns(…, df = 5) crée une spline cubique naturelle. AIC sur les deux modèles affiche un petit tableau df et AIC.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Ajuster le GAM', 'explanation' => 's() définit une fonction lisse ; k = 20 est la taille maximale de la base pour le revenu. te(latitude, longitude) lisse les deux coordonnées ensemble, en tenant compte de leurs unités. method = "REML" estime la pénalité de lissage de façon stable. summary donne edf, F et p-value de chaque terme, le R² ajusté et la déviance expliquée.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Vérifier la taille des bases', 'explanation' => 'k.check compare k′ (taille de la base) à l’edf et calcule un k-index. Un edf proche de k′ avec un k-index faible et une p-value petite signale qu’il faut augmenter k.', 'line_start' => 19, 'line_end' => 19],
                        ['title' => 'Comparer au modèle linéaire', 'explanation' => 'Le modèle linéaire avec les mêmes variables sert de référence. Un AIC du GAM nettement plus bas montre que les courbes apportent réellement de l’information.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Prédire sur une grille', 'explanation' => 'On fait varier le revenu de 1 à 11 (dizaines de milliers de dollars) en fixant l’âge et une position proche de Los Angeles. se.fit = TRUE renvoie aussi les erreurs standard ; on affiche les prédictions.', 'line_start' => 26, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Dimension maximale de la base d’un terme s().', 'effect_if_increased' => 'Autorise des formes plus complexes, au prix d’un calcul plus long.', 'starting_value' => '10 (défaut), 20 si k.check le demande'],
                        ['name' => 'method', 'role' => 'Méthode d’estimation de la pénalité de lissage.', 'effect_if_increased' => 'Sans objet ; "REML" est plus stable que "GCV.Cp" (défaut).', 'starting_value' => '"REML"'],
                        ['name' => 'df (de ns)', 'role' => 'Degrés de liberté de la spline naturelle.', 'effect_if_increased' => 'Courbe plus souple.', 'starting_value' => '4 à 6'],
                        ['name' => 'degree (de poly)', 'role' => 'Degré du polynôme, ici le second argument 3.', 'effect_if_increased' => 'Oscillations et extrémités instables au-delà de 3 ou 4.', 'starting_value' => '2 ou 3'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'modeles-mixtes',
            'title' => 'Modèles mixtes : effets fixes et aléatoires',
            'level' => 'avance',
            'summary' => 'Analyser des données groupées (élèves dans des écoles, mesures répétées) avec un modèle qui sépare l’effet moyen des variables et la variabilité entre groupes.',
            'principle' => 'Dans beaucoup de données, les observations sont regroupées : des élèves dans des écoles, des patients dans des hôpitaux, plusieurs mesures sur une même personne. Les élèves d’une même école se ressemblent, donc les observations ne sont pas indépendantes et une régression ordinaire sous-estime les erreurs standard. Un modèle mixte contient des effets fixes, les coefficients moyens qui vous intéressent (effet des heures de travail), et des effets aléatoires, des écarts propres à chaque groupe supposés tirés d’une loi normale. L’intercept aléatoire donne à chaque école son propre niveau de base ; la pente aléatoire laisse l’effet des heures varier d’une école à l’autre. Le modèle estime la variance entre écoles plutôt qu’un coefficient par école, ce qui économise des paramètres et permet de généraliser à d’autres écoles. Le coefficient de corrélation intraclasse (ICC) mesure la part de variance due aux groupes.',
            'when_to_use' => [
                'Vos observations sont imbriquées dans des groupes (classes, magasins, régions) et vous voulez un effet moyen valable au-delà des groupes observés.',
                'Vous avez des mesures répétées sur les mêmes individus (suivi longitudinal) avec un nombre de mesures variable selon les individus.',
                'Certains groupes ont peu d’observations : le modèle mixte rapproche leurs estimations de la moyenne générale (shrinkage, rétrécissement).',
            ],
            'when_to_avoid' => [
                'Vous avez moins de 5 à 10 groupes : la variance entre groupes est très mal estimée ; mettez plutôt le groupe en effet fixe.',
                'L’effet de groupe est corrélé aux variables explicatives (les meilleures écoles attirent les élèves qui travaillent le plus) : l’effet aléatoire est biaisé, préférez les effets fixes (voir la fiche sur les données de panel).',
                'Les hypothèses ne tiennent pas : résidus et effets aléatoires doivent être à peu près normaux, de variance constante ; vérifiez-les graphiquement.',
            ],
            'result_reading' => 'Le résumé contient deux parties. Les effets fixes se lisent comme une régression : vous devez retrouver un coefficient des heures proche de la valeur simulée (2 points par heure) avec son erreur standard. Les effets aléatoires sont donnés sous forme de variances (ou d’écarts types) : celle du groupe ecole (Group Var en Python, ecole (Intercept) en R) et celle des résidus (Scale en Python, Residual en R). Leur rapport donne l’ICC : ici, attendez-vous à une valeur de l’ordre de 0,3, c’est-à-dire environ 30 % de la variance non expliquée qui tient à l’école. Pour la pente aléatoire, regardez sa variance et la corrélation entre intercept et pente ; une variance presque nulle ou une corrélation de ±1 signale un modèle trop complexe (singular fit en R). Le test du rapport de vraisemblance compare les deux modèles : une p-value faible justifie la pente aléatoire. En R, lme4 n’affiche pas de p-value pour les effets fixes : utilisez les intervalles de confiance de confint ou le package lmerTest.',
            'report_sentence' => 'Un modèle linéaire mixte avec intercept aléatoire par école (n = [750] élèves, [30] écoles, REML) indique que chaque heure de travail augmente le score de [valeur] points (IC 95 % [valeur ; valeur]) ; la variance entre écoles représente [valeur] % de la variance totale (ICC = [valeur]) et l’ajout d’une pente aléatoire [améliore / n’améliore pas] le modèle (χ²([2]) = [valeur], p = [valeur]).',
            'common_errors' => [
                'Ignorer le regroupement et faire une régression ordinaire : les p-values sont trop optimistes car les observations d’un même groupe sont comptées comme indépendantes.',
                'Comparer deux modèles qui diffèrent par leurs effets fixes avec des ajustements REML : la comparaison doit se faire en maximum de vraisemblance (ML).',
                'Mettre en effet aléatoire une variable à 2 ou 3 modalités (le sexe, le traitement) : c’est un effet fixe.',
                'Ignorer un avertissement de convergence ou de singular fit et interpréter quand même les variances.',
                'Oublier que la p-value du test d’une variance est conservatrice, car la valeur 0 est à la frontière des valeurs possibles.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => null,
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-lme4'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scipy', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'SciPy 1.14', 'statsmodels 0.14.4'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf
from scipy import stats

# Données simulées : 30 écoles, 25 élèves par école.
rng = np.random.default_rng(42)
n_ecoles, n_eleves = 30, 25
ecole = np.repeat(np.arange(n_ecoles), n_eleves)
niveau_ecole = rng.normal(0, 4, n_ecoles)    # écart de niveau propre à chaque école
pente_ecole = rng.normal(0, 0.5, n_ecoles)   # écart d'effet des heures propre à chaque école
heures = rng.uniform(0, 10, n_ecoles * n_eleves)
score = 50 + niveau_ecole[ecole] + (2 + pente_ecole[ecole]) * heures + rng.normal(0, 6, len(heures))
donnees = pd.DataFrame({"ecole": ecole, "heures": heures, "score": score})

# Modèle 1 : intercept aléatoire par école (estimation REML).
m1 = smf.mixedlm("score ~ heures", donnees, groups=donnees["ecole"]).fit(reml=True)
print(m1.summary())
var_ecole = m1.cov_re.iloc[0, 0]
print("ICC :", round(var_ecole / (var_ecole + m1.scale), 3))

# Modèle 2 : intercept et pente aléatoires. Comparaison en maximum de vraisemblance (ML).
m1_ml = smf.mixedlm("score ~ heures", donnees, groups=donnees["ecole"]).fit(reml=False)
m2_ml = smf.mixedlm("score ~ heures", donnees, groups=donnees["ecole"],
                    re_formula="~heures").fit(reml=False)
lr = 2 * (m2_ml.llf - m1_ml.llf)
print("Rapport de vraisemblance :", round(lr, 2), "| p :", round(stats.chi2.sf(lr, df=2), 4))

# Écarts estimés (BLUP) des trois premières écoles.
print(pd.DataFrame(m1.random_effects).T.head(3).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Simuler des données groupées', 'explanation' => 'Chaque école reçoit un écart de niveau (écart type 4) et un écart de pente (écart type 0,5) tirés au hasard. Le score d’un élève vaut 50, plus l’écart de son école, plus 2 points par heure (modifiés par l’école), plus un bruit individuel. On connaît ainsi les vraies valeurs à retrouver.', 'line_start' => 1, 'line_end' => 14],
                        ['title' => 'Ajuster l’intercept aléatoire', 'explanation' => 'mixedlm prend la formule des effets fixes et la colonne de groupe dans groups. reml=True donne des variances non biaisées. summary affiche les effets fixes (Intercept, heures) et la variance de groupe (Group Var).', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Calculer l’ICC', 'explanation' => 'cov_re contient la variance de l’intercept aléatoire et scale la variance résiduelle. L’ICC est la part de la première dans le total.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Tester la pente aléatoire', 'explanation' => 're_formula="~heures" ajoute une pente aléatoire. Les deux modèles sont réajustés en ML (reml=False) pour que leurs vraisemblances soient comparables. Le rapport de vraisemblance suit approximativement un khi-deux à 2 degrés de liberté (une variance et une covariance en plus) ; la p-value est conservatrice.', 'line_start' => 22, 'line_end' => 27],
                        ['title' => 'Lire les effets de groupe', 'explanation' => 'random_effects est un dictionnaire école par école ; on le met en tableau pour lire les écarts prédits (BLUP, meilleurs prédicteurs linéaires sans biais) des trois premières écoles.', 'line_start' => 29, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'groups', 'role' => 'Colonne qui identifie le groupe de chaque observation.', 'effect_if_increased' => 'Sans objet ; plus de groupes donnent une variance de groupe mieux estimée.', 'starting_value' => 'donnees["ecole"]'],
                        ['name' => 're_formula', 'role' => 'Partie aléatoire : "~1" (par défaut) pour un intercept seul, "~heures" pour ajouter une pente.', 'effect_if_increased' => 'Chaque terme aléatoire ajoute variances et covariances ; le modèle peut ne plus converger.', 'starting_value' => 'intercept seul'],
                        ['name' => 'reml', 'role' => 'True : estimation REML, adaptée aux variances. False : maximum de vraisemblance, nécessaire pour comparer des modèles.', 'effect_if_increased' => 'Sans objet (booléen).', 'starting_value' => 'True pour interpréter, False pour comparer'],
                    ],
                ],
                [
                    'slug' => 'r-lme4',
                    'language' => 'r',
                    'libraries' => ['lme4'],
                    'target_versions' => ['R 4.4', 'lme4 1.1-35'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lme4))

# Données simulées : 30 écoles, 25 élèves par école.
set.seed(42)
n_ecoles <- 30
n_eleves <- 25
ecole <- factor(rep(1:n_ecoles, each = n_eleves))
niveau_ecole <- rnorm(n_ecoles, 0, 4)    # écart de niveau propre à chaque école
pente_ecole <- rnorm(n_ecoles, 0, 0.5)   # écart d'effet des heures propre à chaque école
heures <- runif(n_ecoles * n_eleves, 0, 10)
score <- 50 + niveau_ecole[ecole] + (2 + pente_ecole[ecole]) * heures +
  rnorm(length(heures), 0, 6)
donnees <- data.frame(ecole, heures, score)

# Modèle 1 : intercept aléatoire par école (REML par défaut).
m1 <- lmer(score ~ heures + (1 | ecole), data = donnees)
summary(m1)
vc <- as.data.frame(VarCorr(m1))
cat("ICC :", round(vc$vcov[1] / sum(vc$vcov), 3), "\n")
print(confint(m1, method = "profile"))

# Modèle 2 : intercept et pente aléatoires ; anova réajuste en ML.
m2 <- lmer(score ~ heures + (1 + heures | ecole), data = donnees)
print(anova(m1, m2))

# Écarts estimés des trois premières écoles, puis effets fixes seuls.
print(head(ranef(m1)$ecole, 3))
print(fixef(m1))
RCODE,
                    'explanations' => [
                        ['title' => 'Simuler des données groupées', 'explanation' => 'Même principe qu’en Python : un écart de niveau et un écart de pente par école, un bruit par élève. Indexer niveau_ecole par le facteur ecole utilise son numéro de niveau, ce qui attribue à chaque élève l’écart de son école.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Ajuster l’intercept aléatoire', 'explanation' => '(1 | ecole) se lit « un intercept qui varie selon l’école ». summary affiche les variances aléatoires (Random effects) puis les effets fixes, sans p-value.', 'line_start' => 15, 'line_end' => 17],
                        ['title' => 'ICC et intervalles de confiance', 'explanation' => 'VarCorr extrait les variances ; la première ligne est celle de l’école, la seconde celle des résidus. confint par profil de vraisemblance donne des intervalles pour les écarts types (.sig01, .sigma) et les effets fixes.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Tester la pente aléatoire', 'explanation' => '(1 + heures | ecole) ajoute une pente aléatoire et sa corrélation avec l’intercept. anova réajuste automatiquement les deux modèles en ML et donne AIC, BIC et le test du khi-deux.', 'line_start' => 22, 'line_end' => 24],
                        ['title' => 'Effets aléatoires et fixes', 'explanation' => 'ranef donne les écarts prédits de chaque école par rapport à la moyenne ; fixef donne les coefficients moyens.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => '(1 | ecole)', 'role' => 'Terme aléatoire : intercept propre à chaque école.', 'effect_if_increased' => 'Ajouter des pentes, (1 + heures | ecole), multiplie les paramètres de variance.', 'starting_value' => '(1 | groupe)'],
                        ['name' => 'REML', 'role' => 'Argument de lmer, TRUE par défaut ; FALSE donne un ajustement en maximum de vraisemblance.', 'effect_if_increased' => 'Sans objet (booléen).', 'starting_value' => 'TRUE'],
                        ['name' => 'method (de confint)', 'role' => 'Méthode de calcul des intervalles : "profile", "Wald" ou "boot".', 'effect_if_increased' => '"boot" est plus robuste mais beaucoup plus lent.', 'starting_value' => '"profile"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'donnees-panel',
            'title' => 'Données de panel : effets fixes, aléatoires et test de Hausman',
            'level' => 'avance',
            'summary' => 'Estimer un modèle sur des entreprises suivies plusieurs années : MCO empilés, effets fixes, effets aléatoires, puis choisir avec le test de Hausman.',
            'principle' => 'Des données de panel suivent les mêmes individus (entreprises, pays, ménages) sur plusieurs périodes. Chaque individu a des caractéristiques stables qu’on n’observe pas (qualité de la direction, culture) et qui influencent la variable expliquée. Le modèle à effets fixes (within, intra-individuel) retire la moyenne de chaque individu : il compare chaque entreprise à elle-même dans le temps, ce qui élimine toute caractéristique stable, même corrélée aux explicatives. Le modèle à effets aléatoires suppose que ces caractéristiques sont indépendantes des explicatives ; il utilise aussi les différences entre individus et donne des estimations plus précises. Le test de Hausman compare les deux : si les coefficients diffèrent nettement, l’hypothèse des effets aléatoires est rejetée et l’on garde les effets fixes. Les données de Grunfeld (investissement de grandes entreprises américaines de 1935 à 1954) servent d’exemple classique.',
            'when_to_use' => [
                'Vous observez les mêmes unités à plusieurs dates et soupçonnez des caractéristiques non mesurées propres à chaque unité.',
                'Vous voulez estimer l’effet d’une variable qui change dans le temps pour une même unité (budget, prix, politique).',
                'Vous devez choisir, avec un argument testable, entre effets fixes et effets aléatoires.',
            ],
            'when_to_avoid' => [
                'La variable qui vous intéresse ne change pas dans le temps (secteur, sexe) : les effets fixes l’éliminent, son effet n’est pas estimable.',
                'Le panel a très peu de périodes et une variable dépendante retardée parmi les explicatives : l’estimateur within est biaisé (biais de Nickell), il faut des méthodes de type GMM.',
                'Les erreurs sont autocorrélées ou hétéroscédastiques et vous gardez les erreurs standard classiques : utilisez des erreurs robustes groupées par individu.',
            ],
            'result_reading' => 'Comparez d’abord les coefficients des trois modèles : en effets fixes, l’effet de value et de capital se lit « à entreprise donnée, quand la valeur de marché augmente d’une unité, l’investissement augmente de b unités ». Le test F de significativité des effets individuels (f_pooled en Python, pFtest en R) doit donner une p-value très faible si les entreprises diffèrent vraiment : le modèle empilé est alors rejeté. En effets aléatoires, la décomposition de variance montre la part de variance due aux entreprises (theta en R : plus il est proche de 1, plus le modèle ressemble aux effets fixes). Le test de Hausman donne un khi-deux à 2 degrés de liberté : une p-value inférieure à 0,05 conduit à préférer les effets fixes, une p-value élevée autorise les effets aléatoires, plus précis. Sur Grunfeld, les deux estimations sont proches et le test ne rejette en général pas les effets aléatoires ; vérifiez-le sur votre sortie. Attention : le jeu de statsmodels compte 11 entreprises, celui de plm 10, les chiffres diffèrent donc un peu.',
            'report_sentence' => 'Sur un panel de [10] entreprises observées de [1935] à [1954], le modèle à [effets fixes / effets aléatoires] indique qu’une hausse d’un million de dollars de la valeur de marché s’accompagne d’une hausse de [valeur] million de l’investissement (erreur standard robuste [valeur], p [valeur]) ; le test de Hausman (χ²([2]) = [valeur], p = [valeur]) [conduit à retenir / ne rejette pas] [les effets fixes / les effets aléatoires].',
            'common_errors' => [
                'Empiler toutes les lignes dans une régression ordinaire : les erreurs d’une même entreprise sont corrélées et les caractéristiques stables biaisent les coefficients.',
                'Choisir les effets aléatoires par habitude sans test de Hausman, alors que les caractéristiques non observées sont souvent corrélées aux explicatives.',
                'Calculer le test de Hausman avec des matrices de covariance robustes : la version classique suppose des erreurs homoscédastiques et peut donner une statistique négative ou absurde.',
                'Mal déclarer l’index (individu puis temps) : les écarts à la moyenne sont alors calculés sur les mauvaises lignes.',
                'Oublier les effets temporels quand un choc touche toutes les entreprises la même année (crise) : ajoutez des effets fixes d’année.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => null,
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'objectif-mesurer-effet', 'etape-entrainer', 'etape-evaluer', 'outil-statsmodels', 'outil-linearmodels', 'outil-plm'],
            'variants' => [
                [
                    'slug' => 'python-linearmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scipy', 'statsmodels', 'linearmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14.4', 'linearmodels 6.1'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.api as sm
from scipy import stats
from linearmodels.panel import PanelOLS, PooledOLS, RandomEffects, compare

# Grunfeld : investissement de grandes entreprises, 1935 à 1954 (fourni avec statsmodels).
donnees = sm.datasets.grunfeld.load_pandas().data
donnees["year"] = donnees["year"].astype(int)
donnees = donnees.set_index(["firm", "year"])  # index : individu, puis temps

formule = "invest ~ 1 + value + capital"
empile = PooledOLS.from_formula(formule, data=donnees).fit()
fixes = PanelOLS.from_formula(formule + " + EntityEffects", data=donnees).fit()
aleatoires = RandomEffects.from_formula(formule, data=donnees).fit()
print(compare({"Empilé": empile, "Effets fixes": fixes, "Effets aléatoires": aleatoires}))
print(fixes.f_pooled)                         # les effets individuels sont-ils nuls ?
print(aleatoires.variance_decomposition)      # part de variance due aux entreprises

# Test de Hausman, calculé à partir des covariances classiques.
variables = ["value", "capital"]
ecart = fixes.params[variables] - aleatoires.params[variables]
cov = fixes.cov.loc[variables, variables] - aleatoires.cov.loc[variables, variables]
hausman = float(ecart @ np.linalg.inv(cov) @ ecart)
print("Hausman :", round(hausman, 2), "| p :", round(stats.chi2.sf(hausman, df=len(variables)), 4))

# Modèle retenu avec erreurs standard robustes groupées par entreprise.
robuste = PanelOLS.from_formula(formule + " + EntityEffects", data=donnees).fit(
    cov_type="clustered", cluster_entity=True)
print(robuste.summary)
PY,
                    'explanations' => [
                        ['title' => 'Préparer le panel', 'explanation' => 'Le jeu Grunfeld est livré avec statsmodels, sans téléchargement. linearmodels exige un index à deux niveaux : l’individu (firm) puis le temps (year), ce dernier en entier ou en date.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Estimer les trois modèles', 'explanation' => 'PooledOLS empile toutes les lignes. EntityEffects ajouté à la formule demande des effets fixes par entreprise. RandomEffects estime des effets aléatoires. compare met les coefficients côte à côte, avec leurs statistiques t.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Tester les effets individuels', 'explanation' => 'f_pooled est le test F de nullité de tous les effets fixes : une p-value faible rejette le modèle empilé. variance_decomposition sépare la variance due aux entreprises et la variance résiduelle.', 'line_start' => 17, 'line_end' => 18],
                        ['title' => 'Calculer le test de Hausman', 'explanation' => 'linearmodels ne fournit pas ce test : on le calcule. La statistique est l’écart des coefficients, pondéré par l’inverse de la différence des covariances. Elle suit un khi-deux à autant de degrés de liberté que de coefficients comparés. Les covariances doivent être les covariances classiques, celles de fit() sans option.', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Erreurs standard robustes', 'explanation' => 'Le modèle retenu est réestimé avec des erreurs groupées par entreprise (clustered), qui tolèrent l’autocorrélation et l’hétéroscédasticité au sein d’une entreprise. summary affiche coefficients, intervalles et R² within.', 'line_start' => 27, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'EntityEffects', 'role' => 'Mot réservé de la formule qui ajoute un effet fixe par individu.', 'effect_if_increased' => 'Ajouter TimeEffects ajoute aussi un effet par année.', 'starting_value' => 'EntityEffects'],
                        ['name' => 'cov_type', 'role' => 'Type d’erreurs standard : "unadjusted" (défaut), "robust", "clustered".', 'effect_if_increased' => 'Sans objet ; "clustered" donne en général des erreurs plus grandes et plus honnêtes.', 'starting_value' => '"clustered"'],
                        ['name' => 'cluster_entity', 'role' => 'Groupe les erreurs par individu quand cov_type="clustered".', 'effect_if_increased' => 'Sans objet (booléen) ; il faut assez d’individus (au moins 30 idéalement) pour que ces erreurs soient fiables.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-plm',
                    'language' => 'r',
                    'libraries' => ['plm', 'lmtest'],
                    'target_versions' => ['R 4.4', 'plm 2.6-4', 'lmtest 0.9-40'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(plm)
  library(lmtest)
})

# Grunfeld : 10 entreprises américaines, 1935 à 1954 (fourni avec plm).
data("Grunfeld", package = "plm")
panel <- pdata.frame(Grunfeld, index = c("firm", "year"))

empile <- plm(inv ~ value + capital, data = panel, model = "pooling")
fixes <- plm(inv ~ value + capital, data = panel, model = "within")
aleatoires <- plm(inv ~ value + capital, data = panel, model = "random")
summary(fixes)
summary(aleatoires)

# Faut-il des effets individuels ?
print(pFtest(fixes, empile))               # F : effets fixes contre modèle empilé
print(plmtest(empile, type = "bp"))        # Breusch-Pagan : effets aléatoires contre empilé

# Test de Hausman : effets fixes contre effets aléatoires.
print(phtest(fixes, aleatoires))

# Modèle retenu avec erreurs robustes groupées par entreprise.
print(coeftest(fixes, vcov = vcovHC(fixes, method = "arellano", cluster = "group")))
print(round(fixef(fixes), 1))              # constante propre à chaque entreprise
RCODE,
                    'explanations' => [
                        ['title' => 'Déclarer le panel', 'explanation' => 'plm fournit le jeu Grunfeld. pdata.frame indique quelle colonne identifie l’individu et laquelle le temps ; tous les calculs de moyennes par entreprise en dépendent.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Estimer les trois modèles', 'explanation' => 'model = "pooling" empile les lignes, "within" donne les effets fixes, "random" les effets aléatoires (méthode de Swamy-Arora par défaut). summary du modèle aléatoire affiche aussi theta et la décomposition de la variance.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Tester la présence d’effets', 'explanation' => 'pFtest compare effets fixes et modèle empilé ; plmtest de Breusch-Pagan teste si la variance des effets aléatoires est nulle. Deux p-values faibles signifient que le modèle empilé ne convient pas.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Test de Hausman', 'explanation' => 'phtest compare les coefficients des deux modèles. L’hypothèse nulle est que les effets aléatoires sont cohérents ; une p-value faible fait préférer les effets fixes.', 'line_start' => 20, 'line_end' => 21],
                        ['title' => 'Erreurs robustes et effets estimés', 'explanation' => 'vcovHC avec la méthode d’Arellano et cluster = "group" calcule des erreurs robustes à l’autocorrélation intra-entreprise ; coeftest (lmtest) refait le tableau des tests. fixef affiche la constante estimée de chaque entreprise.', 'line_start' => 23, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'model', 'role' => 'Type d’estimateur : "pooling", "within", "random", "between" ou "fd" (différences premières).', 'effect_if_increased' => 'Sans objet (choix de méthode).', 'starting_value' => '"within"'],
                        ['name' => 'index', 'role' => 'Colonnes individu et temps du panel.', 'effect_if_increased' => 'Sans objet ; l’ordre (individu, temps) est obligatoire.', 'starting_value' => 'c("firm", "year")'],
                        ['name' => 'effect', 'role' => 'Argument de plm non utilisé ici : "individual" (défaut), "time" ou "twoways" pour ajouter les effets d’année.', 'effect_if_increased' => '"twoways" retire aussi les chocs communs à une année.', 'starting_value' => '"individual"'],
                        ['name' => 'cluster (de vcovHC)', 'role' => 'Dimension de regroupement des erreurs : "group" (individu) ou "time".', 'effect_if_increased' => 'Sans objet (choix de regroupement).', 'starting_value' => '"group"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'variables-instrumentales',
            'title' => 'Endogénéité et variables instrumentales : doubles moindres carrés',
            'level' => 'avance',
            'summary' => 'Corriger le biais d’une variable explicative endogène (ici l’éducation dans une équation de salaire) avec des instruments et l’estimateur des doubles moindres carrés.',
            'principle' => 'Une variable explicative est endogène quand elle est corrélée à l’erreur du modèle : une variable omise (la capacité d’une personne), une erreur de mesure ou une causalité dans les deux sens. Les moindres carrés ordinaires (MCO) donnent alors un coefficient biaisé, même avec beaucoup de données. Un instrument est une variable qui influence l’explicative endogène (pertinence) mais n’agit sur la variable expliquée qu’à travers elle (exogénéité). Les doubles moindres carrés (2SLS, two-stage least squares) procèdent en deux étapes : on régresse l’explicative endogène sur les instruments et les autres variables, puis on remplace l’explicative par sa valeur prédite dans l’équation principale. L’exemple classique (Mroz, 1987) estime le rendement d’une année d’études sur le salaire de femmes mariées, en utilisant l’éducation du père et de la mère comme instruments. La pertinence se teste ; l’exogénéité se défend surtout par des arguments, avec un test partiel quand il y a plus d’instruments que de variables endogènes.',
            'when_to_use' => [
                'Une variable omise importante influence à la fois l’explicative principale et la variable expliquée, et vous ne pouvez pas la mesurer.',
                'Vous disposez d’une variable qui modifie l’explicative pour des raisons extérieures au phénomène (loterie, distance, réforme, prix d’un intrant).',
                'Vous voulez un effet causal et non une simple corrélation, en économie, en santé publique ou en évaluation de politiques.',
            ],
            'when_to_avoid' => [
                'Les instruments sont faibles (statistique F de première étape inférieure à 10 environ) : le 2SLS est alors biaisé vers les MCO et ses intervalles sont trompeurs.',
                'Vous ne pouvez pas argumenter que l’instrument n’agit que par l’explicative : un instrument invalide crée un biais parfois pire que celui des MCO.',
                'L’échantillon est petit : le 2SLS est peu précis et ses propriétés ne sont qu’asymptotiques.',
            ],
            'result_reading' => 'Comparez le coefficient de educ entre MCO et 2SLS : l’estimation par variables instrumentales est en général plus faible ici (la capacité omise gonflait l’effet des MCO) et son erreur standard nettement plus grande, ce qui est normal. Dans la première étape, regardez la statistique F partielle des instruments (Partial F-stat en Python, Weak instruments en R) : au-delà de 10, les instruments sont jugés suffisamment forts. Le test de Wu-Hausman compare MCO et 2SLS : une p-value faible indique que educ est bien endogène ; une p-value élevée signifie que les MCO, plus précis, restent acceptables. Le test de suridentification (Sargan ou Wooldridge) n’est possible que parce qu’il y a deux instruments pour une variable endogène : une p-value faible fait douter de la validité d’au moins un instrument ; une p-value élevée ne prouve pas leur validité. Les coefficients se lisent en pourcentage car le salaire est en logarithme : 0,06 signifie environ 6 % de salaire en plus par année d’études.',
            'report_sentence' => 'En instrumentant l’éducation par l’éducation des parents (doubles moindres carrés, n = [428] femmes en emploi), une année d’études supplémentaire augmente le salaire d’environ [valeur] % (b = [valeur], erreur standard robuste [valeur], p = [valeur]), contre [valeur] % par les MCO ; les instruments sont pertinents (F de première étape = [valeur]), le test de Wu-Hausman [rejette / ne rejette pas] l’exogénéité de l’éducation (p = [valeur]) et le test de suridentification ne détecte pas d’instrument invalide (p = [valeur]).',
            'common_errors' => [
                'Faire la deuxième étape à la main avec une régression ordinaire sur la valeur prédite : le coefficient est juste mais les erreurs standard sont fausses.',
                'Oublier de mettre les variables exogènes (exper, expersq) parmi les instruments en R : ivreg exige la liste complète après la barre verticale.',
                'Conclure que l’instrument est valide parce que le test de Sargan ne rejette pas : ce test a peu de puissance et suppose qu’au moins un instrument est valide.',
                'Utiliser un instrument faible sans le signaler ni vérifier la statistique F de première étape.',
                'Interpréter l’effet estimé comme valable pour toute la population : il concerne surtout les personnes dont l’éducation réagit à l’instrument (effet local).',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => null,
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'objectif-mesurer-effet', 'etape-entrainer', 'etape-interpreter', 'outil-linearmodels', 'outil-aer', 'outil-car'],
            'variants' => [
                [
                    'slug' => 'python-linearmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'linearmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'linearmodels 6.1'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
from linearmodels.datasets import mroz
from linearmodels.iv import IV2SLS, compare

# Mroz (1987) : 753 femmes mariées ; le salaire n'est connu que pour celles en emploi.
donnees = mroz.load().dropna(subset=["wage", "fatheduc", "motheduc"])
donnees["lwage"] = np.log(donnees["wage"])
donnees["expersq"] = donnees["exper"] ** 2
print("Observations :", len(donnees))

# MCO : l'éducation est traitée comme exogène.
mco = IV2SLS.from_formula("lwage ~ 1 + educ + exper + expersq", data=donnees).fit(cov_type="robust")

# 2SLS : [variable endogène ~ instruments] dans la formule.
dmc = IV2SLS.from_formula("lwage ~ 1 + exper + expersq + [educ ~ fatheduc + motheduc]",
                          data=donnees).fit(cov_type="robust")
print(dmc.summary)

# Première étape : les instruments expliquent-ils bien l'éducation ?
print(dmc.first_stage)

# Endogénéité de educ et validité des instruments.
print(dmc.wu_hausman())
print(dmc.wooldridge_overid)

print(compare({"MCO": mco, "2SLS": dmc}))
PY,
                    'explanations' => [
                        ['title' => 'Charger et préparer', 'explanation' => 'Le jeu Mroz est livré avec linearmodels. On garde les femmes dont le salaire est connu (en emploi), on prend le logarithme du salaire et on crée l’expérience au carré pour capter un effet qui ralentit.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Estimer par MCO', 'explanation' => 'Sans crochets, IV2SLS fait une régression ordinaire : c’est la référence biaisée si educ est endogène. cov_type="robust" donne des erreurs robustes à l’hétéroscédasticité.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Estimer par doubles moindres carrés', 'explanation' => 'La partie [educ ~ fatheduc + motheduc] déclare educ endogène et donne ses instruments. Les variables hors crochets (exper, expersq) sont exogènes et servent d’instruments pour elles-mêmes. summary affiche les coefficients 2SLS.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Vérifier la première étape', 'explanation' => 'first_stage affiche la régression de educ sur tous les instruments, avec le R² partiel et la statistique F partielle des instruments exclus : c’est le diagnostic des instruments faibles.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Tests de spécification', 'explanation' => 'wu_hausman teste l’exogénéité de educ. wooldridge_overid est un test de suridentification robuste à l’hétéroscédasticité (sargan existe aussi, pour des erreurs homoscédastiques). compare place MCO et 2SLS côte à côte.', 'line_start' => 22, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => '[educ ~ fatheduc + motheduc]', 'role' => 'Déclare la variable endogène et ses instruments exclus.', 'effect_if_increased' => 'Plus d’instruments permettent le test de suridentification mais augmentent le risque d’instruments faibles ou invalides.', 'starting_value' => 'au moins autant d’instruments que de variables endogènes'],
                        ['name' => 'cov_type', 'role' => 'Type d’erreurs standard : "unadjusted", "robust", "clustered", "kernel".', 'effect_if_increased' => 'Sans objet ; "robust" est le choix prudent par défaut.', 'starting_value' => '"robust"'],
                    ],
                ],
                [
                    'slug' => 'r-aer',
                    'language' => 'r',
                    'libraries' => ['AER', 'car', 'wooldridge'],
                    'target_versions' => ['R 4.4', 'AER 1.2-14', 'wooldridge 1.4-3'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(AER))  # charge aussi car, lmtest et sandwich

# Mroz (1987), fourni par le package wooldridge : on garde les femmes en emploi.
data("mroz", package = "wooldridge")
donnees <- subset(mroz, inlf == 1)
cat("Observations :", nrow(donnees), "\n")

# MCO : l'éducation est traitée comme exogène.
mco <- lm(lwage ~ educ + exper + expersq, data = donnees)
print(coeftest(mco, vcov = vcovHC(mco, type = "HC1")))

# Première étape : les instruments expliquent-ils l'éducation ?
etape1 <- lm(educ ~ exper + expersq + fatheduc + motheduc, data = donnees)
print(linearHypothesis(etape1, c("fatheduc = 0", "motheduc = 0")))

# 2SLS : après la barre, TOUS les instruments, exogènes compris.
dmc <- ivreg(lwage ~ educ + exper + expersq |
               fatheduc + motheduc + exper + expersq, data = donnees)
summary(dmc, vcov = sandwich, diagnostics = TRUE)

# Comparaison des deux coefficients de l'éducation.
print(round(c(MCO = coef(mco)[["educ"]], DMC = coef(dmc)[["educ"]]), 4))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'AER fournit ivreg et charge les packages de tests et d’erreurs robustes. Le jeu mroz vient du package wooldridge ; inlf == 1 garde les 428 femmes en emploi, dont le salaire est observé. lwage et expersq existent déjà dans ce jeu.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Estimer par MCO', 'explanation' => 'lm donne l’estimation de référence ; coeftest avec vcovHC (HC1) recalcule les tests avec des erreurs robustes à l’hétéroscédasticité.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Tester la pertinence', 'explanation' => 'La première étape régresse educ sur tous les instruments. linearHypothesis (car) teste que les coefficients des deux instruments exclus sont nuls : la statistique F doit dépasser 10 environ.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Estimer par doubles moindres carrés', 'explanation' => 'La formule de ivreg a deux parties : avant la barre, le modèle ; après la barre, tous les instruments, y compris les variables exogènes du modèle. summary avec diagnostics = TRUE ajoute les tests Weak instruments, Wu-Hausman et Sargan ; vcov = sandwich rend les erreurs robustes.', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'Comparer', 'explanation' => 'On affiche côte à côte le coefficient de educ des deux méthodes pour mesurer l’effet de la correction.', 'line_start' => 21, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'formule de ivreg (y ~ x | z)', 'role' => 'x : explicatives du modèle ; z : liste complète des instruments.', 'effect_if_increased' => 'Sans objet ; oublier une exogène dans z la rend instrumentée à tort.', 'starting_value' => 'lwage ~ educ + exper + expersq | fatheduc + motheduc + exper + expersq'],
                        ['name' => 'diagnostics', 'role' => 'Ajoute au résumé les tests d’instruments faibles, de Wu-Hausman et de Sargan.', 'effect_if_increased' => 'Sans objet (booléen).', 'starting_value' => 'TRUE'],
                        ['name' => 'type (de vcovHC)', 'role' => 'Variante de correction des erreurs robustes.', 'effect_if_increased' => 'Sans objet ; HC1 correspond aux erreurs robustes de Stata, HC3 est plus prudent en petit échantillon.', 'starting_value' => '"HC1"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'regression-quantile',
            'title' => 'Régression quantile',
            'level' => 'intermediaire',
            'summary' => 'Modéliser la médiane ou d’autres quantiles d’une variable plutôt que sa moyenne, pour voir si l’effet d’une variable change entre le bas et le haut de la distribution.',
            'principle' => 'La régression linéaire classique modélise la moyenne de y selon les explicatives. La régression quantile modélise un quantile choisi : la médiane (quantile 0,5), le premier décile (0,1) ou le dernier (0,9). Elle minimise une somme d’écarts absolus pondérés au lieu d’une somme de carrés, ce qui la rend peu sensible aux valeurs extrêmes de y. En ajustant plusieurs quantiles, on voit si une variable agit de la même façon pour les logements bon marché et pour les plus chers : si la pente change d’un quantile à l’autre, la dispersion de y dépend de x (hétéroscédasticité), ce qu’une seule droite des moyennes ne montre pas. Elle ne suppose ni la normalité ni la constance de la variance des erreurs.',
            'when_to_use' => [
                'La variable à expliquer est asymétrique ou contient des valeurs extrêmes (revenus, prix, durées) et la moyenne la résume mal.',
                'Vous vous intéressez aux extrêmes : les 10 % de bébés les plus légers, les 10 % de quartiers les plus chers.',
                'Les résidus d’une régression ordinaire montrent une variance qui augmente avec une variable et vous voulez décrire ce phénomène.',
            ],
            'when_to_avoid' => [
                'Vous voulez prédire une moyenne (un total de ventes, un coût moyen) : la régression ordinaire répond directement à cette question.',
                'L’échantillon est petit et vous visez des quantiles extrêmes (0,01 ou 0,99) : il y a trop peu d’observations au-delà pour estimer la pente.',
                'La variable est censurée (plafonnée) et vous visez un quantile au-dessus de la part plafonnée : l’estimation y est impossible ; regardez un modèle Tobit.',
            ],
            'result_reading' => 'Le résumé de la régression médiane se lit comme celui d’une régression ordinaire : chaque coefficient est l’effet d’une unité sur la médiane de la valeur, toutes choses égales par ailleurs ; il n’y a pas de R² mais un pseudo R². Le tableau des quantiles est le plus instructif : lisez comment le coefficient du revenu évolue de 0,1 à 0,9. S’il augmente, le revenu écarte davantage les logements chers que les logements bon marché ; si les intervalles de confiance des quantiles extrêmes ne se recouvrent pas, la différence est nette. En R, le test anova entre les quantiles 0,1 et 0,9 dit si cette différence est significative. Comparez enfin à la colonne MCO (moyenne). Attention au quantile 0,9 : une partie des quartiers est plafonnée à 5 (500 000 dollars), ce qui écrase les pentes du haut ; signalez-le dans l’interprétation.',
            'report_sentence' => 'Une régression quantile (n = [20 640] quartiers) montre que l’effet du revenu médian sur la valeur des logements croît le long de la distribution : +[valeur] (IC 95 % [valeur ; valeur]) au premier décile, +[valeur] à la médiane et +[valeur] au dernier décile, contre +[valeur] pour la moyenne (MCO) ; l’égalité des pentes entre les quantiles 0,1 et 0,9 est rejetée (F = [valeur], p [valeur]).',
            'common_errors' => [
                'Lire le coefficient d’un quantile comme l’effet sur les individus qui sont à ce quantile : il décrit le déplacement du quantile de la distribution conditionnelle, pas le sort de personnes précises.',
                'Comparer des quantiles sans regarder leurs intervalles de confiance, ou conclure à une différence sans la tester.',
                'Utiliser les erreurs standard par défaut sur de très grands échantillons sans préciser la méthode (rang, noyau, bootstrap) : elles peuvent différer.',
                'Oublier qu’une variable plafonnée ou censurée fausse les quantiles du haut.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'distribution',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-quantreg'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14.4'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.formula.api as smf

donnees = pd.read_csv("logements_californie.csv")
formule = "valeur_mediane ~ revenu_median + age_median_logement + occupants_moyens"
print("Part des quartiers plafonnés :", round((donnees["valeur_mediane"] >= 5).mean(), 3))

# Régression médiane (quantile 0.5).
mediane = smf.quantreg(formule, donnees).fit(q=0.5)
print(mediane.summary())

# Plusieurs quantiles : comment évolue l'effet du revenu ?
lignes = []
for q in [0.1, 0.25, 0.5, 0.75, 0.9]:
    res = smf.quantreg(formule, donnees).fit(q=q, max_iter=5000)
    ic = res.conf_int().loc["revenu_median"]
    lignes.append({"quantile": q, "revenu": res.params["revenu_median"],
                   "ic_bas": ic.iloc[0], "ic_haut": ic.iloc[1],
                   "age": res.params["age_median_logement"]})

# Référence : la régression ordinaire de la moyenne.
mco = smf.ols(formule, donnees).fit()
ic = mco.conf_int().loc["revenu_median"]
lignes.append({"quantile": "MCO", "revenu": mco.params["revenu_median"],
               "ic_bas": ic.iloc[0], "ic_haut": ic.iloc[1],
               "age": mco.params["age_median_logement"]})
print(pd.DataFrame(lignes).round(3))
PY,
                    'explanations' => [
                        ['title' => 'Charger et vérifier le plafond', 'explanation' => 'On lit les 20 640 quartiers et on écrit la formule une fois. La part de valeurs plafonnées à 5 rappelle que les quantiles du haut seront écrasés.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajuster la médiane', 'explanation' => 'smf.quantreg prend une formule comme ols ; fit(q=0.5) estime la médiane conditionnelle. summary affiche coefficients, erreurs standard (méthode par noyau par défaut), intervalles et pseudo R².', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Boucler sur les quantiles', 'explanation' => 'Pour chaque quantile, on ajuste le modèle et on garde le coefficient du revenu, son intervalle de confiance à 95 % et le coefficient de l’âge. max_iter augmente le nombre d’itérations autorisées, utile pour les quantiles extrêmes.', 'line_start' => 12, 'line_end' => 19],
                        ['title' => 'Comparer à la moyenne', 'explanation' => 'La même formule en MCO donne l’effet sur la moyenne ; on l’ajoute en dernière ligne du tableau pour comparer.', 'line_start' => 21, 'line_end' => 26],
                        ['title' => 'Afficher le tableau', 'explanation' => 'Une ligne par quantile : vous lisez directement l’évolution de la pente du revenu.', 'line_start' => 27, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'q', 'role' => 'Quantile visé, entre 0 et 1.', 'effect_if_increased' => 'On modélise une partie plus haute de la distribution ; près de 0 ou de 1, l’estimation devient instable.', 'starting_value' => '0.5'],
                        ['name' => 'max_iter', 'role' => 'Nombre maximal d’itérations de l’algorithme.', 'effect_if_increased' => 'Calcul plus long mais moins d’avertissements de non-convergence.', 'starting_value' => '1000 (défaut), 5000 si besoin'],
                        ['name' => 'vcotype', 'role' => 'Argument de fit non modifié ici : méthode des erreurs standard, "robust" (défaut) ou "iid".', 'effect_if_increased' => 'Sans objet (choix de méthode).', 'starting_value' => '"robust"'],
                    ],
                ],
                [
                    'slug' => 'r-quantreg',
                    'language' => 'r',
                    'libraries' => ['quantreg'],
                    'target_versions' => ['R 4.4', 'quantreg 5.99'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(quantreg))

donnees <- read.csv("logements_californie.csv")
formule <- valeur_mediane ~ revenu_median + age_median_logement + occupants_moyens
cat("Part des quartiers plafonnés :", round(mean(donnees$valeur_mediane >= 5), 3), "\n")

# Régression médiane ; method = "fn" convient aux grands échantillons.
mediane <- rq(formule, tau = 0.5, data = donnees, method = "fn")
summary(mediane, se = "nid")

# Plusieurs quantiles en un seul appel.
quantiles <- rq(formule, tau = c(0.1, 0.25, 0.5, 0.75, 0.9), data = donnees, method = "fn")
print(round(coef(quantiles), 3))

# L'effet est-il le même au premier et au dernier décile ?
q10 <- rq(formule, tau = 0.1, data = donnees, method = "fn")
q90 <- rq(formule, tau = 0.9, data = donnees, method = "fn")
print(anova(q10, q90))

# Référence : la régression ordinaire de la moyenne.
mco <- lm(formule, data = donnees)
print(round(cbind(coef = coef(mco), confint(mco)), 3))

# Graphique des coefficients selon le quantile, avec la droite des MCO.
png("regression-quantile-r.png", width = 900, height = 500, res = 110)
plot(summary(quantiles, se = "nid"), parm = "revenu_median")
invisible(dev.off())
RCODE,
                    'explanations' => [
                        ['title' => 'Charger et vérifier le plafond', 'explanation' => 'La formule est stockée dans un objet pour être réutilisée. La part de valeurs plafonnées à 5 prévient que les quantiles du haut seront écrasés.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Ajuster la médiane', 'explanation' => 'rq estime le quantile tau. method = "fn" (Frisch-Newton) est rapide sur des dizaines de milliers de lignes. se = "nid" calcule des erreurs standard qui tolèrent une variance non constante.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Ajuster plusieurs quantiles', 'explanation' => 'Un vecteur de tau donne un objet rqs ; coef renvoie une matrice avec une colonne par quantile.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Tester l’égalité des pentes', 'explanation' => 'anova sur deux modèles de quantiles différents teste conjointement l’égalité de leurs pentes. Une p-value faible indique que les variables n’agissent pas de la même façon en bas et en haut de la distribution.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Comparer aux MCO', 'explanation' => 'La régression ordinaire donne l’effet sur la moyenne, avec son intervalle de confiance.', 'line_start' => 20, 'line_end' => 22],
                        ['title' => 'Tracer les coefficients', 'explanation' => 'plot sur le résumé d’un objet rqs trace le coefficient du revenu en fonction du quantile, avec sa bande de confiance, et la valeur MCO en rouge. Le fichier est écrit sur le disque.', 'line_start' => 24, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'tau', 'role' => 'Quantile ou vecteur de quantiles visés.', 'effect_if_increased' => 'On modélise le haut de la distribution ; près de 0 ou de 1, l’estimation devient instable.', 'starting_value' => '0.5'],
                        ['name' => 'method', 'role' => 'Algorithme : "br" (défaut, petits échantillons) ou "fn" (grands échantillons).', 'effect_if_increased' => 'Sans objet (choix d’algorithme).', 'starting_value' => '"fn" au-delà de quelques milliers de lignes'],
                        ['name' => 'se', 'role' => 'Méthode des erreurs standard : "rank", "iid", "nid", "ker", "boot".', 'effect_if_increased' => 'Sans objet ; "boot" est le plus robuste mais lent.', 'starting_value' => '"nid"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'probit-tobit',
            'title' => 'Probit et Tobit',
            'level' => 'avance',
            'summary' => 'Modéliser une décision binaire avec un probit, puis une variable bloquée à zéro (heures travaillées) avec un Tobit, et lire leurs effets marginaux.',
            'principle' => 'Le probit est l’équivalent de la régression logistique avec une autre fonction de lien : la probabilité de l’événement vaut Φ(xβ), où Φ est la fonction de répartition de la loi normale. On l’interprète comme une variable latente (une propension non observée) : la personne travaille si cette propension dépasse zéro. Les coefficients n’ont pas d’unité directe, on lit donc des effets marginaux : de combien de points de pourcentage la probabilité change quand une variable augmente d’une unité. Le Tobit traite une variable censurée : les heures travaillées valent 0 pour beaucoup de femmes et sont positives pour les autres. Une régression ordinaire mélangerait la décision de travailler et le nombre d’heures, et biaiserait les pentes. Le Tobit suppose une variable latente normale, observée seulement quand elle est positive, et combine une partie probit (être à zéro ou non) et une partie régression (le niveau quand il est positif). L’exemple reprend les données de Mroz (1987) : 753 femmes mariées, dont 325 sans heures travaillées.',
            'when_to_use' => [
                'La variable à expliquer est binaire et vous préférez l’interprétation en variable latente normale, courante en économétrie (probit).',
                'Une variable continue s’accumule à une borne (0 heures, 0 euro de dépenses) pour une part importante des observations (Tobit).',
                'Vous voulez des effets marginaux en points de pourcentage ou en unités de la variable, comparables entre modèles.',
            ],
            'when_to_avoid' => [
                'Les erreurs de la variable latente ne sont ni normales ni de variance constante : probit et Tobit sont alors biaisés, pas seulement imprécis.',
                'La décision de participer et le niveau obéissent à des logiques différentes (une variable qui augmente la participation mais réduit les heures) : préférez un modèle à deux parties (hurdle) ou de Heckman.',
                'Le zéro est une vraie valeur choisie et non une censure (dépense nulle par absence de besoin) : un modèle de comptage ou à deux parties est plus juste.',
            ],
            'result_reading' => 'Dans le probit, lisez d’abord le signe et la p-value de chaque coefficient (z et P>|z|), puis les effets marginaux moyens : un effet de -0,26 pour kidslt6 se lirait « chaque enfant de moins de 6 ans réduit la probabilité de travailler d’environ 26 points ». Le pseudo R² de McFadden reste faible même pour un bon modèle (0,2 est courant). Dans le Tobit, le dernier paramètre est l’écart type sigma de la variable latente (en Python, log_sigma, à passer à l’exponentielle ; en R, Log(scale) et Scale). Les coefficients du Tobit portent sur la variable latente : pour l’effet sur les heures observées, multipliez-les par le facteur d’ajustement (part moyenne Φ(xβ/σ)), toujours inférieur à 1. Comparez enfin avec une régression ordinaire : ses pentes sont en général nettement plus petites, c’est le biais dû aux zéros. Si l’optimisation n’a pas convergé (message d’avertissement, erreurs standard manquantes), changez les valeurs de départ.',
            'report_sentence' => 'Un probit (n = [753]) indique que chaque enfant de moins de 6 ans réduit la probabilité d’être en emploi de [valeur] points de pourcentage en moyenne (effet marginal moyen, p [valeur]) ; un modèle Tobit censuré en 0 estime qu’une année d’études ajoute [valeur] heures de travail par an à la variable latente, soit [valeur] heures observées en moyenne (σ = [valeur]).',
            'common_errors' => [
                'Lire un coefficient probit comme une variation de probabilité : il faut passer par les effets marginaux.',
                'Comparer directement les coefficients d’un probit et d’une régression logistique : ils diffèrent d’un facteur d’environ 1,6 par construction.',
                'Exclure les zéros et faire une régression sur les seules valeurs positives : on crée un biais de sélection.',
                'Lire les coefficients du Tobit comme des effets sur la variable observée alors qu’ils portent sur la variable latente.',
                'Oublier de vérifier la normalité et l’homoscédasticité de la variable latente, hypothèses dont dépend la cohérence du Tobit.',
            ],
            'program_part' => 'Partie 7 : Modèles de régression et économétrie',
            'visualization' => 'logistic-regression',
            'taxonomies' => ['domaine-regression', 'objectif-classification', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-linearmodels', 'outil-aer', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy', 'statsmodels', 'linearmodels'],
                    'target_versions' => ['Python 3.12', 'SciPy 1.14', 'statsmodels 0.14.4', 'linearmodels 6.1'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import statsmodels.api as sm
from scipy import stats
from statsmodels.base.model import GenericLikelihoodModel
from linearmodels.datasets import mroz

donnees = mroz.load()  # 753 femmes mariées ; hours vaut 0 pour celles sans emploi
donnees["expersq"] = donnees["exper"] ** 2
variables = ["nwifeinc", "educ", "exper", "expersq", "age", "kidslt6", "kidsge6"]
X = sm.add_constant(donnees[variables])

# 1. Probit : probabilité d'être en emploi.
en_emploi = (donnees["hours"] > 0).astype(int)
probit = sm.Probit(en_emploi, X).fit(disp=False)
print(probit.summary())
print(probit.get_margeff(at="overall").summary())  # effets marginaux moyens

# 2. Tobit censuré à gauche en 0 : vraisemblance écrite à la main.
class Tobit(GenericLikelihoodModel):
    def nloglikeobs(self, params):
        beta, sigma = params[:-1], np.exp(params[-1])  # dernier paramètre : log(sigma)
        xb = self.exog @ beta
        ll = np.where(self.endog <= 0,
                      stats.norm.logcdf(-xb / sigma),                          # observations à 0
                      stats.norm.logpdf((self.endog - xb) / sigma) - np.log(sigma))  # observations > 0
        return -ll

heures = donnees["hours"].astype(float)
depart = np.append(sm.OLS(heures, X).fit().params, np.log(heures.std()))
tobit = Tobit(heures, X, extra_params_names=["log_sigma"]).fit(
    start_params=depart, method="bfgs", maxiter=2000, disp=False)
print(tobit.summary())
sigma = np.exp(tobit.params["log_sigma"])
facteur = stats.norm.cdf(X.to_numpy() @ tobit.params[:-1].to_numpy() / sigma).mean()
print("sigma :", round(sigma, 1), "| facteur d'ajustement :", round(facteur, 3))
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'Le jeu Mroz de linearmodels contient les 753 femmes. On crée l’expérience au carré et on ajoute une constante, que statsmodels n’ajoute pas tout seul en dehors des formules.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Estimer le probit', 'explanation' => 'La variable binaire vaut 1 si la personne a travaillé au moins une heure. sm.Probit ajuste le modèle par maximum de vraisemblance. get_margeff(at="overall") calcule les effets marginaux moyens sur l’échantillon, en probabilité.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Écrire la vraisemblance du Tobit', 'explanation' => 'statsmodels n’a pas de Tobit prêt à l’emploi ; GenericLikelihoodModel permet d’en écrire un. Pour une observation à 0, la vraisemblance est la probabilité que la variable latente soit négative ; pour une observation positive, c’est la densité normale autour de xβ. On estime log(sigma) pour que sigma reste positif. La méthode renvoie l’opposé de la log-vraisemblance de chaque observation.', 'line_start' => 18, 'line_end' => 26],
                        ['title' => 'Ajuster le Tobit', 'explanation' => 'Les coefficients MCO et l’écart type des heures servent de point de départ. extra_params_names nomme le paramètre ajouté. BFGS est un algorithme d’optimisation robuste ; maxiter lui laisse assez d’itérations.', 'line_start' => 28, 'line_end' => 32],
                        ['title' => 'Revenir à l’échelle observée', 'explanation' => 'On repasse log_sigma à l’exponentielle. Le facteur d’ajustement est la moyenne de Φ(xβ/σ) : multiplié par un coefficient, il donne l’effet moyen sur les heures observées.', 'line_start' => 33, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'at (de get_margeff)', 'role' => 'Où calculer l’effet marginal : "overall" (moyenne sur les individus) ou "mean" (à l’individu moyen).', 'effect_if_increased' => 'Sans objet (choix de méthode) ; "overall" est la convention la plus courante.', 'starting_value' => '"overall"'],
                        ['name' => 'start_params', 'role' => 'Valeurs de départ de l’optimisation du Tobit.', 'effect_if_increased' => 'Des valeurs éloignées ralentissent ou empêchent la convergence.', 'starting_value' => 'coefficients MCO et log de l’écart type'],
                        ['name' => 'method', 'role' => 'Algorithme d’optimisation de la vraisemblance.', 'effect_if_increased' => 'Sans objet ; essayez "nm" puis "bfgs" en cas d’échec.', 'starting_value' => '"bfgs"'],
                        ['name' => 'maxiter', 'role' => 'Nombre maximal d’itérations.', 'effect_if_increased' => 'Calcul plus long, convergence plus probable.', 'starting_value' => '2000'],
                    ],
                ],
                [
                    'slug' => 'r-aer',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)', 'AER', 'wooldridge'],
                    'target_versions' => ['R 4.4', 'AER 1.2-14', 'wooldridge 1.4-3'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(AER))  # fournit tobit (sur la base de survival)

data("mroz", package = "wooldridge")  # 753 femmes mariées
mroz$en_emploi <- as.integer(mroz$hours > 0)

# 1. Probit : glm avec le lien probit.
probit <- glm(en_emploi ~ nwifeinc + educ + exper + expersq + age + kidslt6 + kidsge6,
              family = binomial(link = "probit"), data = mroz)
summary(probit)

# Effets marginaux moyens : densité normale moyenne x coefficient.
densite <- mean(dnorm(predict(probit, type = "link")))
print(round(densite * coef(probit)[-1], 4))

# 2. Tobit censuré à gauche en 0.
tob <- tobit(hours ~ nwifeinc + educ + exper + expersq + age + kidslt6 + kidsge6,
             left = 0, data = mroz)
summary(tob)

# Effet moyen sur les heures observées : coefficient x facteur d'ajustement.
xb <- predict(tob, type = "lp")
facteur <- mean(pnorm(xb / tob$scale))
cat("sigma :", round(tob$scale, 1), "| facteur d'ajustement :", round(facteur, 3), "\n")
print(round(facteur * coef(tob)[-1], 2))

# Comparaison : la régression ordinaire sous-estime les pentes.
print(round(coef(lm(hours ~ nwifeinc + educ + exper + expersq + age + kidslt6 + kidsge6,
                    data = mroz)), 2))
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'AER fournit la fonction tobit, qui s’appuie sur survreg. Le jeu mroz vient du package wooldridge ; on crée l’indicatrice d’emploi à partir des heures.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Estimer le probit', 'explanation' => 'glm avec binomial(link = "probit") remplace la logistique par la loi normale. summary donne coefficients, z et p-values.', 'line_start' => 6, 'line_end' => 9],
                        ['title' => 'Effets marginaux moyens', 'explanation' => 'Pour un probit, l’effet marginal d’une variable vaut φ(xβ) × β. On fait la moyenne de la densité normale φ sur tous les individus, puis on la multiplie par chaque coefficient, sauf la constante.', 'line_start' => 11, 'line_end' => 13],
                        ['title' => 'Estimer le Tobit', 'explanation' => 'tobit avec left = 0 déclare la censure à gauche en zéro. summary affiche les coefficients de la variable latente, Log(scale) et un test de Wald global.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Effets sur les heures observées', 'explanation' => 'predict(type = "lp") renvoie xβ. Le facteur d’ajustement est la moyenne de Φ(xβ/σ) ; multiplié par les coefficients, il donne l’effet moyen sur les heures observées.', 'line_start' => 20, 'line_end' => 24],
                        ['title' => 'Comparer aux MCO', 'explanation' => 'La régression ordinaire sur toutes les observations, zéros compris, sert de comparaison : ses pentes sont en général plus faibles que celles du Tobit.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'link', 'role' => 'Fonction de lien de la famille binomiale : "probit", "logit" ou "cloglog".', 'effect_if_increased' => 'Sans objet (choix de modèle).', 'starting_value' => '"probit"'],
                        ['name' => 'left', 'role' => 'Seuil de censure à gauche du Tobit.', 'effect_if_increased' => 'Un seuil plus haut considère plus d’observations comme censurées.', 'starting_value' => '0'],
                        ['name' => 'right', 'role' => 'Seuil de censure à droite, non utilisé ici (Inf par défaut).', 'effect_if_increased' => 'Sans objet ici ; à renseigner pour une variable plafonnée.', 'starting_value' => 'Inf'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'arimax-regression-dynamique',
            'title' => 'ARIMAX et régression dynamique : prévoir avec des variables explicatives',
            'level' => 'avance',
            'summary' => 'Expliquer et prévoir une série avec des variables externes (publicité, promotions) tout en modélisant l’autocorrélation des erreurs par un ARIMA.',
            'principle' => 'Un ARIMA prévoit une série à partir de son seul passé. Souvent, des variables externes l’influencent : budget publicitaire, promotions, température, jours fériés. Une régression ordinaire sur ces variables oublie que les erreurs d’un mois ressemblent à celles du mois précédent ; ses erreurs standard sont alors trop petites et ses prévisions mal calibrées. La régression dynamique (regression with ARIMA errors, souvent appelée ARIMAX) combine les deux : ventes = constante + b1 × pub + b2 × promo + erreur, où l’erreur suit elle-même un modèle ARIMA. Les coefficients b se lisent comme dans une régression, à autocorrélation corrigée. Pour prévoir, il faut connaître ou supposer les valeurs futures des variables explicatives : c’est la contrainte principale de la méthode. L’exemple utilise des données simulées dont on connaît les vrais effets (1,5 par unité de publicité, 25 pour une promotion, erreurs AR(1) de coefficient 0,6).',
            'when_to_use' => [
                'Une variable externe connue à l’avance (calendrier, prix fixé, budget planifié) influence la série à prévoir.',
                'Vous voulez mesurer l’effet d’une variable sur une série temporelle sans que l’autocorrélation fausse les tests.',
                'Un ARIMA seul laisse des écarts expliqués par des événements identifiables (promotions, grèves, fêtes mobiles).',
            ],
            'when_to_avoid' => [
                'Les valeurs futures des explicatives sont inconnues et aussi difficiles à prévoir que la série elle-même : l’incertitude se reporte sur la prévision.',
                'Les variables s’influencent mutuellement (les ventes modifient aussi la publicité) : un modèle VAR est plus adapté.',
                'La série ou les explicatives ne sont pas stationnaires et non cointégrées : différenciez-les (d = 1) pour éviter une régression fallacieuse.',
            ],
            'result_reading' => 'Le test de Ljung-Box sur les résidus de la régression ordinaire doit donner une p-value faible : l’autocorrélation y est présente et ses erreurs standard ne sont pas fiables. Dans le résumé de l’ARIMAX, les coefficients de pub et promo doivent être proches des valeurs simulées (1,5 et 25), avec des erreurs standard plus honnêtes ; le coefficient ar.L1 (ar1 en R) estime l’autocorrélation des erreurs (environ 0,6). Le Ljung-Box des résidus de l’ARIMAX doit maintenant donner une p-value élevée : il ne reste plus de structure à modéliser. En R, checkresiduals trace aussi les résidus, leur ACF et leur histogramme. auto.arima peut proposer un autre ordre pour les erreurs ; comparez les AICc. Le tableau de prévision donne une ligne par mois avec la prévision, les bornes à 95 % et la valeur réelle ; les mois de promotion doivent ressortir nettement. Ces intervalles supposent les explicatives futures connues exactement : ils sont donc trop étroits si vous les avez vous-même estimées.',
            'report_sentence' => 'Une régression avec erreurs AR(1) (n = [108] mois) estime qu’une unité de budget publicitaire augmente les ventes de [valeur] (IC 95 % [valeur ; valeur]) et qu’un mois de promotion les augmente de [valeur], l’autocorrélation des erreurs étant de [valeur] ; les résidus ne présentent plus d’autocorrélation (Ljung-Box, Q([12]) = [valeur], p = [valeur]) et l’erreur absolue moyenne sur les [12] mois de test vaut [valeur].',
            'common_errors' => [
                'Faire une régression ordinaire sur des données temporelles et lire ses p-values sans vérifier l’autocorrélation des résidus.',
                'Utiliser dans le test les valeurs réelles futures des explicatives sans le dire : la performance annoncée sera inatteignable en production.',
                'Différencier la série mais pas les explicatives (ou l’inverse) : les deux doivent être sur la même échelle de stationnarité.',
                'Lire les coefficients d’un modèle ARMAX pur (statsmodels ARIMA avec AR sur y) comme ceux d’une régression : ce sont des effets de court terme, pas des effets totaux.',
                'Oublier les effets retardés : une campagne publicitaire peut agir le mois suivant, ajoutez la variable décalée si besoin.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-statsmodels', 'outil-forecast'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14.4'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf
from statsmodels.stats.diagnostic import acorr_ljungbox
from statsmodels.tsa.statespace.sarimax import SARIMAX

# Données simulées : 120 mois de ventes, budget publicitaire et mois de promotion.
rng = np.random.default_rng(42)
n = 120
pub = rng.uniform(10, 50, n)
promo = rng.binomial(1, 0.2, n)
bruit = np.zeros(n)
for t in range(1, n):
    bruit[t] = 0.6 * bruit[t - 1] + rng.normal(0, 5)  # erreurs autocorrélées AR(1)
dates = pd.date_range("2015-01-01", periods=n, freq="MS")
donnees = pd.DataFrame({"ventes": 200 + 1.5 * pub + 25 * promo + bruit,
                        "pub": pub, "promo": promo}, index=dates)
app, test = donnees.iloc[:-12], donnees.iloc[-12:]

# 1. Régression ordinaire : les résidus restent autocorrélés.
mco = smf.ols("ventes ~ pub + promo", data=app).fit()
print(acorr_ljungbox(mco.resid, lags=[12]))

# 2. Régression avec erreurs ARMA (ARIMAX) : ici AR(1) sur les erreurs.
modele = SARIMAX(app["ventes"], exog=app[["pub", "promo"]], order=(1, 0, 0), trend="c")
res = modele.fit(disp=False)
print(res.summary())
print(acorr_ljungbox(res.resid, lags=[12]))

# 3. Prévision : il faut fournir les valeurs futures des variables explicatives.
prev = res.get_forecast(steps=12, exog=test[["pub", "promo"]])
tableau = prev.summary_frame(alpha=0.05)[["mean", "mean_ci_lower", "mean_ci_upper"]]
tableau["reel"] = test["ventes"]
print(tableau.round(1))
print("MAE :", round((tableau["reel"] - tableau["mean"]).abs().mean(), 2))
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'smf sert à la régression ordinaire, acorr_ljungbox au test d’autocorrélation des résidus, SARIMAX au modèle avec variables explicatives.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Simuler les données', 'explanation' => 'On crée 120 mois avec un budget publicitaire aléatoire, des promotions un mois sur cinq environ, et une erreur où chaque mois garde 60 % de l’erreur précédente. Les 12 derniers mois sont mis de côté pour le test.', 'line_start' => 7, 'line_end' => 18],
                        ['title' => 'Montrer le problème des MCO', 'explanation' => 'La régression ordinaire estime les effets mais ignore l’autocorrélation. Le test de Ljung-Box à 12 retards sur ses résidus doit la détecter (lb_pvalue faible).', 'line_start' => 20, 'line_end' => 22],
                        ['title' => 'Ajuster l’ARIMAX', 'explanation' => 'SARIMAX avec exog estime une régression dont l’erreur suit un ARIMA d’ordre order. trend="c" ajoute la constante. summary affiche les coefficients de pub, promo, ar.L1 et la variance du bruit (sigma2) ; le nouveau Ljung-Box doit être non significatif.', 'line_start' => 24, 'line_end' => 28],
                        ['title' => 'Prévoir et évaluer', 'explanation' => 'get_forecast a besoin des valeurs futures de pub et promo, passées dans exog. summary_frame donne prévision et intervalle à 95 %. On ajoute la valeur réelle et on calcule l’erreur absolue moyenne (MAE).', 'line_start' => 30, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'order', 'role' => 'Ordre (p, d, q) de l’ARIMA des erreurs.', 'effect_if_increased' => 'Plus de termes captent une autocorrélation plus longue, au risque de surajuster.', 'starting_value' => '(1, 0, 0), puis à choisir par AIC et ACF des résidus'],
                        ['name' => 'exog', 'role' => 'Tableau des variables explicatives, aligné sur les dates de la série.', 'effect_if_increased' => 'Chaque variable ajoutée devra être connue sur tout l’horizon de prévision.', 'starting_value' => 'app[["pub", "promo"]]'],
                        ['name' => 'trend', 'role' => 'Terme déterministe : "n" (aucun), "c" (constante), "t" (tendance), "ct".', 'effect_if_increased' => 'Sans objet (choix de modèle).', 'starting_value' => '"c"'],
                        ['name' => 'alpha', 'role' => 'Risque de l’intervalle de prévision (0,05 pour 95 %).', 'effect_if_increased' => 'Intervalle plus étroit et moins souvent juste.', 'starting_value' => '0.05'],
                    ],
                ],
                [
                    'slug' => 'r-forecast',
                    'language' => 'r',
                    'libraries' => ['forecast'],
                    'target_versions' => ['R 4.4', 'forecast 8.23'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(forecast))

# Données simulées : 120 mois de ventes, budget publicitaire et mois de promotion.
set.seed(42)
n <- 120
pub <- runif(n, 10, 50)
promo <- rbinom(n, 1, 0.2)
bruit <- as.numeric(arima.sim(model = list(ar = 0.6), n = n, sd = 5))  # erreurs AR(1)
ventes <- ts(200 + 1.5 * pub + 25 * promo + bruit, start = c(2015, 1), frequency = 12)
xreg <- cbind(pub = pub, promo = promo)
app <- window(ventes, end = c(2023, 12))
test <- window(ventes, start = c(2024, 1))
xreg_app <- xreg[1:108, ]
xreg_test <- xreg[109:120, ]

# 1. Régression ordinaire : les résidus restent autocorrélés.
mco <- lm(as.numeric(app) ~ xreg_app)
print(Box.test(residuals(mco), lag = 12, type = "Ljung-Box"))

# 2. Régression avec erreurs AR(1), puis choix automatique de l'ARMA des erreurs.
modele <- Arima(app, order = c(1, 0, 0), xreg = xreg_app)
summary(modele)
checkresiduals(modele)
auto <- auto.arima(app, xreg = xreg_app)
print(auto)

# 3. Prévision avec les valeurs futures des variables explicatives.
prev <- forecast(modele, xreg = xreg_test)
print(prev)
print(accuracy(prev, test))
RCODE,
                    'explanations' => [
                        ['title' => 'Simuler les données', 'explanation' => 'arima.sim crée des erreurs AR(1) de coefficient 0,6. ts déclare une série mensuelle qui commence en janvier 2015. Les explicatives sont réunies dans une matrice à colonnes nommées, puis coupées comme la série : 108 mois d’apprentissage, 12 de test.', 'line_start' => 1, 'line_end' => 14],
                        ['title' => 'Montrer le problème des MCO', 'explanation' => 'Le test de Ljung-Box sur les résidus de la régression ordinaire doit donner une p-value faible : l’autocorrélation fausse ses erreurs standard.', 'line_start' => 16, 'line_end' => 18],
                        ['title' => 'Ajuster la régression dynamique', 'explanation' => 'Arima avec xreg estime une régression dont les erreurs suivent un ARIMA(1, 0, 0). summary affiche les coefficients (ar1, intercept, pub, promo) et des mesures d’erreur. checkresiduals trace les résidus et fait un test de Ljung-Box. auto.arima choisit lui-même l’ordre des erreurs par AICc.', 'line_start' => 20, 'line_end' => 25],
                        ['title' => 'Prévoir et évaluer', 'explanation' => 'forecast exige xreg pour l’horizon ; le nombre de lignes fixe le nombre de mois prévus. accuracy compare la prévision aux 12 vraies valeurs (ligne Test set).', 'line_start' => 27, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'order', 'role' => 'Ordre (p, d, q) de l’ARIMA des erreurs.', 'effect_if_increased' => 'Plus de termes captent une autocorrélation plus longue, au risque de surajuster.', 'starting_value' => 'c(1, 0, 0) ou le choix de auto.arima'],
                        ['name' => 'xreg', 'role' => 'Matrice numérique des variables explicatives, une ligne par date.', 'effect_if_increased' => 'Chaque colonne ajoutée devra être connue sur l’horizon de prévision.', 'starting_value' => 'cbind(pub, promo)'],
                        ['name' => 'lag (de Box.test)', 'role' => 'Nombre de retards testés par le test de Ljung-Box.', 'effect_if_increased' => 'Teste une autocorrélation plus lointaine mais avec moins de puissance.', 'starting_value' => '12 pour des données mensuelles'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'var-granger-cointegration',
            'title' => 'Modèles multivariés : VAR, causalité de Granger et cointégration',
            'level' => 'avance',
            'summary' => 'Modéliser plusieurs séries qui s’influencent mutuellement avec un VAR, tester la causalité de Granger et la cointégration de Johansen.',
            'principle' => 'Un modèle VAR (vector autoregression, autorégression vectorielle) explique chaque série par son propre passé et par le passé des autres : le PIB de ce trimestre dépend du PIB, de la consommation et de l’investissement des trimestres précédents, et de même pour chacune des trois séries. Aucune série n’est déclarée « explicative » a priori. La causalité de Granger teste si le passé d’une série améliore la prévision d’une autre : c’est une causalité prédictive, pas une causalité au sens d’un effet. Les réponses impulsionnelles montrent comment un choc sur une série se propage aux autres au fil des périodes. Un VAR s’estime sur des séries stationnaires, en général les différences. Mais deux séries non stationnaires peuvent évoluer ensemble à long terme (consommation et revenu) : elles sont cointégrées. Le test de Johansen compte ces relations de long terme ; s’il en trouve, un modèle à correction d’erreur (VECM) conserve cette information que la différenciation ferait perdre.',
            'when_to_use' => [
                'Plusieurs séries macroéconomiques, financières ou de ventes s’influencent dans les deux sens.',
                'Vous voulez savoir si une série aide à prévoir une autre (Granger) ou suivre la propagation d’un choc (réponse impulsionnelle).',
                'Des séries non stationnaires semblent liées à long terme et vous voulez le tester avant de les modéliser (cointégration).',
            ],
            'when_to_avoid' => [
                'Les séries sont nombreuses et courtes : le nombre de coefficients croît comme le carré du nombre de séries fois le nombre de retards.',
                'L’influence ne va que dans un sens et la variable externe est connue : une régression dynamique (ARIMAX) est plus simple.',
                'Les séries ne sont pas stationnaires et vous les mettez telles quelles dans un VAR sans vérifier la cointégration : les tests habituels ne sont plus valides.',
            ],
            'result_reading' => 'Le test de Johansen se lit ligne par ligne : on rejette « r = 0 » (aucune relation) si la statistique de trace dépasse la valeur critique à 5 %, puis on passe à « r ≤ 1 », et on s’arrête à la première ligne non rejetée ; le rang trouvé est le nombre de relations de cointégration. Les tests ADF sur les taux de croissance doivent donner des p-values faibles (séries stationnaires). select_order (VARselect en R) propose un nombre de retards par critère (AIC, BIC, HQ) ; l’AIC en choisit souvent plus que le BIC. Le résumé du VAR contient une équation par série : ne cherchez pas à interpréter chaque coefficient, ils sont nombreux et corrélés. Vérifiez la stabilité (toutes les racines inférieures à 1 en module) et l’absence d’autocorrélation résiduelle (test de Portmanteau en R). Le test de Granger donne une statistique F et une p-value : faible, elle signifie que le passé de la série « cause » ajoute de l’information pour prévoir l’autre. Les réponses impulsionnelles indiquent le signe et la durée de l’effet d’un choc ; si leur intervalle bootstrap contient 0, l’effet n’est pas établi.',
            'report_sentence' => 'Un VAR([p]) estimé sur les taux de croissance trimestriels du PIB, de la consommation et de l’investissement (n = [valeur] trimestres, retards choisis par AIC) indique que l’investissement cause au sens de Granger le PIB (F([valeur], [valeur]) = [valeur], p = [valeur]) ; le test de la trace de Johansen sur les niveaux retient [r] relation(s) de cointégration au seuil de 5 %.',
            'common_errors' => [
                'Présenter une causalité de Granger comme une causalité réelle : elle ne mesure qu’un gain de prévision et peut venir d’une variable omise.',
                'Différencier des séries cointégrées puis estimer un VAR sur les différences : on perd la relation de long terme (utilisez un VECM).',
                'Choisir trop de retards : le modèle surajuste et les tests perdent leur puissance ; comparez AIC et BIC.',
                'Interpréter des réponses impulsionnelles orthogonalisées sans savoir qu’elles dépendent de l’ordre des variables (décomposition de Cholesky).',
                'Oublier de vérifier la stabilité du VAR et l’absence d’autocorrélation des résidus avant d’interpréter les tests.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'objectif-liaison', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-vars'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'statsmodels 0.14.4'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.api as sm
from statsmodels.tsa.api import VAR
from statsmodels.tsa.stattools import adfuller
from statsmodels.tsa.vector_ar.vecm import coint_johansen

# PIB, consommation et investissement américains, trimestriels, 1959 à 2009.
macro = sm.datasets.macrodata.load_pandas().data
macro.index = pd.date_range("1959-01-01", periods=len(macro), freq="QS")
niveaux = np.log(macro[["realgdp", "realcons", "realinv"]])

# 1. Cointégration de Johansen sur les niveaux (en logarithme).
johansen = coint_johansen(niveaux, det_order=0, k_ar_diff=2)
print(pd.DataFrame({"trace": johansen.lr1, "seuil_5%": johansen.cvt[:, 1]},
                   index=["r = 0", "r <= 1", "r <= 2"]).round(2))

# 2. Taux de croissance trimestriels en % : séries stationnaires ?
croissance = niveaux.diff().dropna() * 100
for nom in croissance.columns:
    print(nom, "p-value ADF :", round(adfuller(croissance[nom])[1], 4))

# 3. VAR : nombre de retards choisi par AIC.
modele = VAR(croissance)
print(modele.select_order(maxlags=8).summary())
res = modele.fit(maxlags=8, ic="aic")
print(res.summary())
print("Stable :", res.is_stable())

# 4. Causalité de Granger : l'investissement aide-t-il à prévoir le PIB ?
print(res.test_causality("realgdp", ["realinv"], kind="f").summary())

# 5. Réponse du PIB à un choc d'investissement, puis prévision à 4 trimestres.
print(res.irf(8).orth_irfs[:, 0, 2].round(3))
print(pd.DataFrame(res.forecast(croissance.values[-res.k_ar:], steps=4),
                   columns=croissance.columns).round(2))
PY,
                    'explanations' => [
                        ['title' => 'Charger les séries', 'explanation' => 'Le jeu macrodata est livré avec statsmodels (203 trimestres). On lui donne un index de dates trimestrielles et on passe au logarithme, pour que les différences soient des taux de croissance.', 'line_start' => 1, 'line_end' => 11],
                        ['title' => 'Tester la cointégration', 'explanation' => 'coint_johansen travaille sur les niveaux. det_order=0 inclut une constante, k_ar_diff=2 le nombre de retards en différences. lr1 contient les statistiques de trace et cvt les valeurs critiques à 90, 95 et 99 % ; on garde la colonne 95 %.', 'line_start' => 13, 'line_end' => 16],
                        ['title' => 'Rendre les séries stationnaires', 'explanation' => 'La différence des logarithmes, multipliée par 100, donne la croissance trimestrielle en %. Le test ADF vérifie la stationnarité de chacune.', 'line_start' => 18, 'line_end' => 21],
                        ['title' => 'Estimer le VAR', 'explanation' => 'select_order compare les critères pour 0 à 8 retards et marque d’une étoile le meilleur. fit(ic="aic") retient le nombre de retards qui minimise l’AIC. is_stable vérifie que le modèle ne diverge pas.', 'line_start' => 23, 'line_end' => 28],
                        ['title' => 'Test de Granger', 'explanation' => 'test_causality teste la nullité de tous les coefficients de realinv dans l’équation de realgdp ; kind="f" donne un test F.', 'line_start' => 30, 'line_end' => 31],
                        ['title' => 'Réponse impulsionnelle et prévision', 'explanation' => 'irf(8) calcule les réponses sur 8 trimestres ; orth_irfs[:, 0, 2] est la réponse de la série 0 (PIB) à un choc orthogonalisé sur la série 2 (investissement). forecast a besoin des k_ar dernières observations pour démarrer.', 'line_start' => 33, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'maxlags', 'role' => 'Nombre maximal de retards examinés.', 'effect_if_increased' => 'Recherche plus large mais modèles très chargés en coefficients.', 'starting_value' => '8 pour des données trimestrielles'],
                        ['name' => 'ic', 'role' => 'Critère de choix des retards : "aic", "bic", "hqic", "fpe".', 'effect_if_increased' => 'Sans objet ; "bic" donne des modèles plus courts.', 'starting_value' => '"aic"'],
                        ['name' => 'det_order', 'role' => 'Termes déterministes du test de Johansen : -1 aucun, 0 constante, 1 tendance.', 'effect_if_increased' => 'Sans objet (choix de spécification).', 'starting_value' => '0'],
                        ['name' => 'k_ar_diff', 'role' => 'Retards en différences du test de Johansen.', 'effect_if_increased' => 'Le test peut changer de conclusion : vérifiez sa sensibilité.', 'starting_value' => '2'],
                    ],
                ],
                [
                    'slug' => 'r-vars',
                    'language' => 'r',
                    'libraries' => ['vars', 'urca'],
                    'target_versions' => ['R 4.4', 'vars 1.6-1', 'urca 1.3-4'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(vars)
  library(urca)
})

# Canada : emploi, productivité, salaire réel, chômage ; trimestriel, 1980 à 2000.
data("Canada", package = "vars")

# 1. Racine unitaire sur un exemple (productivité, avec tendance).
summary(ur.df(Canada[, "prod"], type = "trend", lags = 4, selectlags = "AIC"))

# 2. Cointégration de Johansen (test de la trace) sur les niveaux.
johansen <- ca.jo(Canada, type = "trace", ecdet = "trend", K = 2, spec = "transitory")
summary(johansen)

# 3. VAR sur les différences ; nombre de retards choisi par AIC.
print(VARselect(diff(Canada), lag.max = 8, type = "const")$selection)
var_diff <- VAR(diff(Canada), lag.max = 8, ic = "AIC", type = "const")
summary(var_diff)
print(serial.test(var_diff, lags.pt = 12, type = "PT.asymptotic"))

# 4. Causalité de Granger : la productivité aide-t-elle à prévoir les autres séries ?
print(causality(var_diff, cause = "prod")$Granger)

# 5. Réponse du chômage à un choc de productivité (intervalles par bootstrap).
set.seed(42)
reponse <- irf(var_diff, impulse = "prod", response = "U", n.ahead = 10, boot = TRUE, runs = 200)
print(reponse)

# 6. Si une relation de cointégration est retenue (r = 1), prévoir avec le VECM.
vecm <- vec2var(johansen, r = 1)
print(predict(vecm, n.ahead = 8)$fcst$U)
RCODE,
                    'explanations' => [
                        ['title' => 'Charger les séries', 'explanation' => 'vars fournit VAR et les tests associés, urca les tests de racine unitaire et de Johansen. Canada contient quatre séries trimestrielles de 1980 à 2000 (84 trimestres).', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Tester la racine unitaire', 'explanation' => 'ur.df fait un test de Dickey-Fuller augmenté avec tendance ; selectlags choisit le nombre de retards. Comparez la statistique tau3 à ses valeurs critiques : si elle n’est pas plus négative, la série n’est pas stationnaire.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Tester la cointégration', 'explanation' => 'ca.jo applique le test de Johansen aux niveaux avec une tendance dans la relation (ecdet = "trend") et K = 2 retards. summary donne, pour r = 0, r <= 1, etc., la statistique et les seuils à 10, 5 et 1 %, puis les vecteurs de cointégration.', 'line_start' => 12, 'line_end' => 14],
                        ['title' => 'Estimer et vérifier le VAR', 'explanation' => 'VARselect compare AIC, HQ, SC et FPE ; VAR avec ic = "AIC" retient le meilleur nombre de retards. summary donne une équation par série et les racines. serial.test (Portmanteau) vérifie que les résidus ne sont plus autocorrélés.', 'line_start' => 16, 'line_end' => 20],
                        ['title' => 'Causalité et réponse impulsionnelle', 'explanation' => 'causality teste si prod cause au sens de Granger l’ensemble des autres séries. irf calcule la réponse de U à un choc sur prod, avec un intervalle obtenu par 200 tirages bootstrap (graine fixée).', 'line_start' => 22, 'line_end' => 28],
                        ['title' => 'Prévoir avec le VECM', 'explanation' => 'vec2var transforme le modèle de Johansen à rang r = 1 en VAR en niveaux qui respecte la relation de long terme ; predict donne la prévision du chômage avec ses bornes.', 'line_start' => 30, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'K', 'role' => 'Nombre de retards du VAR en niveaux sous-jacent au test de Johansen (au moins 2).', 'effect_if_increased' => 'Le rang trouvé peut changer : vérifiez la sensibilité.', 'starting_value' => '2'],
                        ['name' => 'ecdet', 'role' => 'Terme déterministe dans la relation de cointégration : "none", "const", "trend".', 'effect_if_increased' => 'Sans objet (choix de spécification).', 'starting_value' => '"const" ou "trend" selon l’allure des séries'],
                        ['name' => 'lag.max', 'role' => 'Nombre maximal de retards examinés par VARselect et VAR.', 'effect_if_increased' => 'Recherche plus large mais modèles très chargés.', 'starting_value' => '8'],
                        ['name' => 'runs', 'role' => 'Nombre de tirages bootstrap pour l’intervalle des réponses impulsionnelles.', 'effect_if_increased' => 'Intervalles plus stables, calcul plus long.', 'starting_value' => '200 à 1000'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'arch-garch',
            'title' => 'Volatilité : modèles ARCH et GARCH',
            'level' => 'avance',
            'summary' => 'Modéliser et prévoir la volatilité de rendements financiers, qui alterne périodes calmes et agitées, avec un GARCH(1, 1) et sa variante asymétrique GJR.',
            'principle' => 'Les rendements boursiers quotidiens sont presque imprévisibles en moyenne, mais leur amplitude ne l’est pas : une journée agitée est souvent suivie d’autres journées agitées. On parle de regroupement de volatilité (volatility clustering). Un modèle ARCH (hétéroscédasticité conditionnelle autorégressive) fait dépendre la variance du jour des chocs au carré des jours précédents. Le GARCH(1, 1) ajoute la variance de la veille : variance du jour = ω + α × choc d’hier² + β × variance d’hier. La somme α + β mesure la persistance : proche de 1, un choc de volatilité met longtemps à se dissiper. La variante GJR ajoute un terme qui augmente davantage la variance après une baisse qu’après une hausse (effet de levier). Ces modèles servent à prévoir le risque (valeur à risque, options), pas la direction des cours.',
            'when_to_use' => [
                'Vous travaillez sur des rendements financiers ou des séries dont la variance change dans le temps par épisodes.',
                'Vous devez prévoir un risque (volatilité, valeur à risque) plutôt qu’un niveau.',
                'Les résidus d’un modèle ARIMA sont non autocorrélés, mais leurs carrés le sont (effet ARCH).',
            ],
            'when_to_avoid' => [
                'La série est un niveau (prix, ventes) et non un rendement : modélisez d’abord les variations, la volatilité d’un prix n’a pas de sens direct.',
                'La série est courte (quelques centaines de points) : les paramètres d’un GARCH sont alors mal estimés.',
                'La variance change à cause d’une rupture unique (changement de règle, de mesure) et non par regroupement : un modèle avec rupture convient mieux.',
            ],
            'result_reading' => 'Le test d’effet ARCH (Engle en Python, Ljung-Box sur les carrés en R) doit donner une p-value très faible : la volatilité est bien regroupée. Dans le résumé du GARCH, cherchez omega, alpha[1] et beta[1] (omega, alpha1, beta1 en R) : sur des rendements quotidiens d’indice, alpha est en général petit (autour de 0,05 à 0,15) et beta grand (0,8 à 0,95), avec une persistance α + β proche de 1 mais inférieure. Une demi-vie de quelques dizaines de jours signifie qu’un choc de volatilité met ce temps à perdre la moitié de son effet. Le paramètre nu (shape en R) de la loi de Student est souvent entre 4 et 10 : les queues sont plus épaisses que celles d’une loi normale. Après ajustement, le Ljung-Box sur les résidus standardisés au carré doit devenir non significatif ; sinon le modèle n’a pas tout capté. Pour le GJR, un gamma positif et significatif confirme que les baisses augmentent plus la volatilité ; comparez les AIC. La prévision donne une volatilité qui revient progressivement vers son niveau de long terme ; annualisée, elle se lit en % par an.',
            'report_sentence' => 'Un GARCH(1, 1) à erreurs de Student estimé sur [valeur] rendements quotidiens indique une forte persistance de la volatilité (α = [valeur], β = [valeur], α + β = [valeur], demi-vie de [valeur] jours) ; la variante GJR confirme un effet de levier (γ = [valeur], p = [valeur]) et la volatilité annualisée prévue à 10 jours est de [valeur] %.',
            'common_errors' => [
                'Estimer un GARCH sur des prix au lieu de rendements.',
                'Supposer des erreurs normales alors que les rendements ont des queues épaisses : la valeur à risque est alors sous-estimée.',
                'Interpréter une persistance égale ou supérieure à 1 sans réagir : la variance n’a plus de niveau de long terme, le modèle est mal spécifié.',
                'Oublier de vérifier les résidus standardisés au carré après ajustement.',
                'Croire qu’un GARCH prévoit la hausse ou la baisse des cours : il ne prévoit que l’amplitude des variations.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-entrainer', 'etape-interpreter', 'outil-arch', 'outil-statsmodels', 'outil-rugarch'],
            'variants' => [
                [
                    'slug' => 'python-arch',
                    'language' => 'python',
                    'libraries' => ['numpy', 'arch', 'statsmodels'],
                    'target_versions' => ['Python 3.12', 'arch 7.2', 'statsmodels 0.14.4'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
from arch import arch_model
from arch.data import sp500
from statsmodels.stats.diagnostic import acorr_ljungbox, het_arch

# Rendements quotidiens du S&P 500 (fournis avec arch), en %.
prix = sp500.load()["Adj Close"]
rendements = 100 * np.log(prix).diff().dropna()

# 1. Effet ARCH ? Test de Engle sur les rendements centrés.
stat, p_valeur, _, _ = het_arch(rendements - rendements.mean(), nlags=10)
print("Test ARCH de Engle : p =", round(p_valeur, 4))

# 2. GARCH(1, 1) avec erreurs de Student.
modele = arch_model(rendements, mean="Constant", vol="GARCH", p=1, q=1, dist="t")
res = modele.fit(disp="off")
print(res.summary())
persistance = res.params["alpha[1]"] + res.params["beta[1]"]
print("Persistance :", round(persistance, 3),
      "| demi-vie (jours) :", round(np.log(0.5) / np.log(persistance), 1))

# 3. Les résidus standardisés au carré ne doivent plus être autocorrélés.
print(acorr_ljungbox(res.std_resid.dropna() ** 2, lags=[10]))

# 4. GJR-GARCH : les baisses augmentent-elles plus la volatilité que les hausses ?
gjr = arch_model(rendements, p=1, o=1, q=1, dist="t").fit(disp="off")
print("AIC GARCH :", round(res.aic, 1), "| AIC GJR :", round(gjr.aic, 1))

# 5. Volatilité prévue sur 10 jours, puis annualisée (252 jours de bourse).
prev = res.forecast(horizon=10, reindex=False)
vol_jour = np.sqrt(prev.variance.iloc[-1])
print((vol_jour * np.sqrt(252)).round(1))
PY,
                    'explanations' => [
                        ['title' => 'Calculer les rendements', 'explanation' => 'Le package arch fournit un historique quotidien du S&P 500. Le rendement logarithmique est la différence des logarithmes des prix ; on le multiplie par 100 pour l’exprimer en %, ce qui aide l’optimisation.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Tester l’effet ARCH', 'explanation' => 'het_arch régresse les carrés des rendements centrés sur leurs 10 valeurs passées. Une p-value faible indique que la variance dépend du passé : un GARCH est justifié.', 'line_start' => 10, 'line_end' => 12],
                        ['title' => 'Ajuster le GARCH(1, 1)', 'explanation' => 'arch_model décrit la moyenne (constante), la variance (GARCH avec p=1 terme de choc et q=1 terme de variance passée) et la loi des erreurs (Student). summary affiche les deux blocs de paramètres. On calcule ensuite la persistance et la demi-vie d’un choc.', 'line_start' => 14, 'line_end' => 20],
                        ['title' => 'Vérifier les résidus', 'explanation' => 'std_resid divise chaque résidu par la volatilité estimée du jour. Si le modèle est bon, leurs carrés ne sont plus autocorrélés.', 'line_start' => 22, 'line_end' => 23],
                        ['title' => 'Tester l’asymétrie', 'explanation' => 'o=1 ajoute le terme asymétrique du GJR-GARCH (gamma[1]). L’AIC le plus faible désigne le modèle à préférer.', 'line_start' => 25, 'line_end' => 27],
                        ['title' => 'Prévoir la volatilité', 'explanation' => 'forecast calcule la variance prévue pour les 10 prochains jours à partir de la dernière date. La racine carrée donne la volatilité quotidienne, multipliée par la racine de 252 pour l’annualiser.', 'line_start' => 29, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'p', 'role' => 'Nombre de chocs passés au carré dans la variance (termes ARCH).', 'effect_if_increased' => 'Modèle plus riche, rarement utile au-delà de 1 ou 2.', 'starting_value' => '1'],
                        ['name' => 'q', 'role' => 'Nombre de variances passées dans la variance (termes GARCH).', 'effect_if_increased' => 'Idem ; GARCH(1, 1) suffit dans la plupart des cas.', 'starting_value' => '1'],
                        ['name' => 'o', 'role' => 'Nombre de termes asymétriques (GJR).', 'effect_if_increased' => 'Sans objet au-delà de 1.', 'starting_value' => '0, puis 1 pour tester l’effet de levier'],
                        ['name' => 'dist', 'role' => 'Loi des erreurs : "normal", "t", "skewt", "ged".', 'effect_if_increased' => 'Sans objet ; "t" capte les queues épaisses.', 'starting_value' => '"t"'],
                        ['name' => 'horizon', 'role' => 'Nombre de jours prévus.', 'effect_if_increased' => 'La prévision converge vers la volatilité de long terme.', 'starting_value' => '10'],
                    ],
                ],
                [
                    'slug' => 'r-rugarch',
                    'language' => 'r',
                    'libraries' => ['rugarch'],
                    'target_versions' => ['R 4.4', 'rugarch 1.5-3'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(rugarch))

# Indice DAX (jeu EuStockMarkets fourni avec R), rendements quotidiens en %.
dax <- as.numeric(EuStockMarkets[, "DAX"])
rendements <- 100 * diff(log(dax))

# 1. Effet ARCH ? Autocorrélation des rendements au carré.
print(Box.test(rendements^2, lag = 10, type = "Ljung-Box"))

# 2. GARCH(1, 1) avec moyenne constante et erreurs de Student.
spec <- ugarchspec(variance.model = list(model = "sGARCH", garchOrder = c(1, 1)),
                   mean.model = list(armaOrder = c(0, 0), include.mean = TRUE),
                   distribution.model = "std")
ajuste <- ugarchfit(spec, data = rendements)
show(ajuste)
cat("Persistance :", round(persistence(ajuste), 3),
    "| demi-vie (jours) :", round(halflife(ajuste), 1), "\n")

# 3. GJR-GARCH : effet asymétrique des baisses.
spec_gjr <- ugarchspec(variance.model = list(model = "gjrGARCH", garchOrder = c(1, 1)),
                       mean.model = list(armaOrder = c(0, 0), include.mean = TRUE),
                       distribution.model = "std")
ajuste_gjr <- ugarchfit(spec_gjr, data = rendements)
print(round(cbind(GARCH = infocriteria(ajuste)[, 1], GJR = infocriteria(ajuste_gjr)[, 1]), 3))

# 4. Volatilité prévue sur 10 jours, puis annualisée.
prev <- ugarchforecast(ajuste, n.ahead = 10)
print(round(sigma(prev) * sqrt(252), 1))
RCODE,
                    'explanations' => [
                        ['title' => 'Calculer les rendements', 'explanation' => 'EuStockMarkets contient les cours de clôture de quatre indices européens de 1991 à 1998. On prend le DAX et on calcule les rendements logarithmiques en %.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Tester l’effet ARCH', 'explanation' => 'Si les rendements au carré sont autocorrélés (p-value faible), la volatilité se regroupe dans le temps.', 'line_start' => 7, 'line_end' => 8],
                        ['title' => 'Spécifier et ajuster le GARCH', 'explanation' => 'ugarchspec décrit le modèle en trois parties : variance (sGARCH, ordre 1, 1), moyenne (constante, sans ARMA) et loi (std, Student). ugarchfit l’estime ; show affiche les paramètres avec erreurs robustes, des critères d’information et plusieurs tests sur les résidus standardisés (Ljung-Box, ARCH LM, stabilité de Nyblom). persistence et halflife résument la mémoire de la volatilité.', 'line_start' => 10, 'line_end' => 17],
                        ['title' => 'Comparer au GJR', 'explanation' => 'gjrGARCH ajoute le paramètre gamma1 d’asymétrie. infocriteria renvoie Akaike, Bayes, Shibata et Hannan-Quinn ; les valeurs les plus basses désignent le meilleur modèle.', 'line_start' => 19, 'line_end' => 24],
                        ['title' => 'Prévoir la volatilité', 'explanation' => 'ugarchforecast prévoit sur 10 jours ; sigma extrait la volatilité quotidienne prévue, annualisée par la racine de 252.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'garchOrder', 'role' => 'Ordre (ARCH, GARCH) de la variance.', 'effect_if_increased' => 'Modèle plus riche, rarement utile au-delà de c(1, 1).', 'starting_value' => 'c(1, 1)'],
                        ['name' => 'model', 'role' => 'Type de variance : "sGARCH", "gjrGARCH", "eGARCH"…', 'effect_if_increased' => 'Sans objet (choix de modèle).', 'starting_value' => '"sGARCH"'],
                        ['name' => 'distribution.model', 'role' => 'Loi des erreurs : "norm", "std" (Student), "sstd" (Student asymétrique), "ged".', 'effect_if_increased' => 'Sans objet ; "std" capte les queues épaisses.', 'starting_value' => '"std"'],
                        ['name' => 'armaOrder', 'role' => 'Ordre ARMA de la moyenne des rendements.', 'effect_if_increased' => 'Rarement utile pour des rendements quotidiens d’indice.', 'starting_value' => 'c(0, 0)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'prophet',
            'title' => 'Prophet : prévision avec tendance, saisonnalités et ruptures',
            'level' => 'intermediaire',
            'summary' => 'Prévoir une série avec Prophet, qui additionne une tendance à ruptures, des saisonnalités et des jours spéciaux, puis l’évaluer par validation croisée temporelle.',
            'principle' => 'Prophet, publié par Meta, décompose une série en trois blocs : une tendance par morceaux, qui peut changer de pente à des dates de rupture (changepoints) qu’il détecte, des saisonnalités (annuelle, hebdomadaire, journalière) représentées par des séries de Fourier, et des effets de jours spéciaux (fêtes, soldes) que vous fournissez. Le modèle est ajusté comme une régression avec des a priori qui limitent la souplesse de la tendance. En mode multiplicatif, la saisonnalité est proportionnelle au niveau, comme pour les passagers aériens dont les pics d’été grandissent avec le trafic. Prophet tolère les dates manquantes et les valeurs aberrantes, et se règle avec peu de paramètres lisibles. Il n’est pas toujours plus précis qu’un ETS ou un SARIMA : comparez-le à ces modèles et à une prévision naïve.',
            'when_to_use' => [
                'Une série quotidienne ou hebdomadaire d’activité (ventes, visites, appels) avec plusieurs saisonnalités et des jours fériés.',
                'Vous devez produire de nombreuses prévisions avec un réglage simple et des composantes faciles à montrer à des non-spécialistes.',
                'La tendance change de rythme à certaines dates (lancement, crise) et vous voulez que le modèle s’y adapte.',
            ],
            'when_to_avoid' => [
                'La série est courte (moins de deux saisons complètes) : la saisonnalité ne peut pas être estimée correctement.',
                'La dynamique dépend surtout des valeurs récentes (autocorrélation forte à court terme, séries financières) : un ARIMA ou un modèle d’apprentissage sur retards fait mieux.',
                'Vous avez besoin d’intervalles bien calibrés à long terme : ceux de Prophet supposent que les ruptures futures ressemblent aux passées.',
            ],
            'result_reading' => 'Le tableau de comparaison donne, pour chaque mois de 1959, la prévision yhat, ses bornes yhat_lower et yhat_upper et la valeur réelle y. Les pics de juillet et août doivent être bien placés ; si la prévision reste trop basse, la tendance a été jugée trop prudente (augmentez changepoint_prior_scale). La MAPE se lit comme une erreur moyenne en pourcentage : quelques % est un bon résultat sur cette série, plus de 10 % indique un problème de mode de saisonnalité ou de tendance. Le tableau de performance_metrics résume la validation croisée : rmse en milliers de passagers, mape en proportion (0,05 pour 5 %) et coverage, la part des vraies valeurs tombées dans l’intervalle ; une couverture nettement inférieure à 0,95 signifie que les intervalles sont trop étroits. Le graphique des composantes montre une tendance croissante et un motif annuel en pourcentage du niveau (mode multiplicatif).',
            'report_sentence' => 'Un modèle Prophet à saisonnalité multiplicative, ajusté sur [1949] à [1958], prévoit les 24 mois suivants avec une erreur moyenne de [valeur] % (MAPE), contre [valeur] % pour la prévision naïve saisonnière ; en validation croisée glissante à un an, la MAPE est de [valeur] % et [valeur] % des valeurs réelles tombent dans l’intervalle à 95 %.',
            'common_errors' => [
                'Laisser la saisonnalité additive par défaut sur une série dont les variations grandissent avec le niveau.',
                'Oublier de désactiver les saisonnalités hebdomadaire et journalière sur des données mensuelles.',
                'Évaluer Prophet uniquement sur les données d’apprentissage, sans validation croisée temporelle ni comparaison à un modèle naïf.',
                'Fournir des dates au mauvais format ou des colonnes mal nommées : Prophet exige ds (date) et y (valeur).',
                'Augmenter fortement changepoint_prior_scale pour mieux coller au passé : la tendance devient instable et extrapole mal.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-prophet', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-prophet',
                    'language' => 'python',
                    'libraries' => ['pandas', 'prophet'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'prophet 1.1.6'],
                    'executed' => false,
                    'code' => <<<'PY'
import pandas as pd
from prophet import Prophet
from prophet.diagnostics import cross_validation, performance_metrics

donnees = pd.read_csv("passagers_aeriens.csv")
df = pd.DataFrame({"ds": pd.to_datetime(donnees["mois"], format="%Y-%m"),
                   "y": donnees["passagers"]})  # Prophet exige les colonnes ds et y
app, test = df.iloc[:-24], df.iloc[-24:]       # on garde 1959 et 1960 pour le test

modele = Prophet(seasonality_mode="multiplicative", yearly_seasonality=True,
                 weekly_seasonality=False, daily_seasonality=False,
                 changepoint_prior_scale=0.05, interval_width=0.95)
modele.fit(app)

# Prévision des 24 mois suivants (MS : début de mois).
futur = modele.make_future_dataframe(periods=24, freq="MS")
prevision = modele.predict(futur)
comparaison = prevision[["ds", "yhat", "yhat_lower", "yhat_upper"]].merge(test, on="ds")
print(comparaison.head(12).round(1))
mape = ((comparaison["y"] - comparaison["yhat"]).abs() / comparaison["y"]).mean() * 100
print("MAPE sur 1959-1960 :", round(mape, 1), "%")

# Validation croisée glissante : 8 ans d'historique, puis prévisions à 1 an.
cv = cross_validation(modele, initial="2920 days", period="180 days", horizon="365 days")
metriques = performance_metrics(cv, rolling_window=1)
print(metriques[["horizon", "rmse", "mape", "coverage"]].round(3))

# Composantes : tendance et saisonnalité annuelle (graphique).
figure = modele.plot_components(prevision)
figure.savefig("prophet-composantes-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'Prophet attend un tableau avec une colonne ds (dates) et une colonne y (valeurs). On garde les 24 derniers mois pour tester la prévision.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Configurer et ajuster', 'explanation' => 'seasonality_mode="multiplicative" rend la saisonnalité proportionnelle au niveau. Les saisonnalités hebdomadaire et journalière n’ont pas de sens sur des mois. changepoint_prior_scale règle la souplesse de la tendance ; interval_width le niveau des intervalles.', 'line_start' => 10, 'line_end' => 13],
                        ['title' => 'Prévoir et mesurer l’erreur', 'explanation' => 'make_future_dataframe ajoute 24 dates mensuelles après l’historique ; predict renvoie yhat et ses bornes pour toutes les dates. merge garde les 24 mois de test, que l’on compare aux vraies valeurs par la MAPE.', 'line_start' => 15, 'line_end' => 21],
                        ['title' => 'Validation croisée temporelle', 'explanation' => 'cross_validation réajuste le modèle à plusieurs dates de coupure : 8 ans d’historique au départ (initial), une nouvelle coupure tous les 180 jours (period), et une prévision à un an (horizon). performance_metrics agrège les erreurs ; rolling_window=1 donne une seule ligne moyenne.', 'line_start' => 23, 'line_end' => 26],
                        ['title' => 'Tracer les composantes', 'explanation' => 'plot_components dessine la tendance et la saisonnalité annuelle estimées ; le graphique est enregistré dans un fichier.', 'line_start' => 28, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'seasonality_mode', 'role' => '"additive" (défaut) ou "multiplicative".', 'effect_if_increased' => 'Sans objet (choix de modèle).', 'starting_value' => '"multiplicative" si les pics grandissent avec le niveau'],
                        ['name' => 'changepoint_prior_scale', 'role' => 'Souplesse de la tendance aux points de rupture.', 'effect_if_increased' => 'Tendance plus réactive, plus instable en prévision.', 'starting_value' => '0.05 (défaut), à tester entre 0.01 et 0.5'],
                        ['name' => 'interval_width', 'role' => 'Niveau des intervalles de prévision.', 'effect_if_increased' => 'Intervalles plus larges.', 'starting_value' => '0.95 (défaut 0.8)'],
                        ['name' => 'initial / period / horizon', 'role' => 'Historique minimal, pas entre coupures et horizon de la validation croisée.', 'effect_if_increased' => 'Un period plus petit multiplie les coupures et les calculs.', 'starting_value' => '"2920 days" / "180 days" / "365 days"'],
                    ],
                ],
                [
                    'slug' => 'r-prophet',
                    'language' => 'r',
                    'libraries' => ['prophet'],
                    'target_versions' => ['R 4.4', 'prophet 1.0'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(prophet))

donnees <- read.csv("passagers_aeriens.csv")
df <- data.frame(ds = as.Date(paste0(donnees$mois, "-01")), y = donnees$passagers)
app <- head(df, -24)   # 1949 à 1958
test <- tail(df, 24)   # 1959 et 1960

modele <- prophet(app, seasonality.mode = "multiplicative", yearly.seasonality = TRUE,
                  weekly.seasonality = FALSE, daily.seasonality = FALSE,
                  changepoint.prior.scale = 0.05, interval.width = 0.95)

# Prévision des 24 mois suivants.
futur <- make_future_dataframe(modele, periods = 24, freq = "month")
prevision <- predict(modele, futur)
prevision_mois <- transform(prevision, ds = as.Date(ds))  # predict renvoie des dates-heures
comparaison <- merge(prevision_mois[, c("ds", "yhat", "yhat_lower", "yhat_upper")], test, by = "ds")
print(head(comparaison, 12))
mape <- mean(abs(comparaison$y - comparaison$yhat) / comparaison$y) * 100
cat("MAPE sur 1959-1960 :", round(mape, 1), "%\n")

# Validation croisée glissante : 8 ans d'historique, puis prévisions à 1 an.
cv <- cross_validation(modele, initial = 2920, period = 180, horizon = 365, units = "days")
metriques <- performance_metrics(cv, rolling_window = 1)
print(metriques[, c("horizon", "rmse", "mape", "coverage")])

# Composantes : tendance et saisonnalité annuelle.
png("prophet-composantes-r.png", width = 900, height = 600, res = 110)
prophet_plot_components(modele, prevision)
invisible(dev.off())
RCODE,
                    'explanations' => [
                        ['title' => 'Préparer les données', 'explanation' => 'On transforme « 1949-01 » en date du premier jour du mois et on nomme les colonnes ds et y. Les 24 derniers mois servent de test.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajuster le modèle', 'explanation' => 'prophet ajuste directement le modèle quand on lui passe les données. Les arguments sont les mêmes qu’en Python, avec des points au lieu de tirets bas.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Prévoir et mesurer l’erreur', 'explanation' => 'make_future_dataframe ajoute 24 mois ; predict renvoie yhat et ses bornes. Comme ds sort en date-heure (POSIXct), on le reconvertit en Date avant la jointure avec le test, sinon aucune ligne ne correspond.', 'line_start' => 12, 'line_end' => 19],
                        ['title' => 'Validation croisée temporelle', 'explanation' => 'cross_validation réajuste le modèle à plusieurs dates de coupure (en jours avec units = "days") ; performance_metrics donne rmse, mape et coverage.', 'line_start' => 21, 'line_end' => 24],
                        ['title' => 'Tracer les composantes', 'explanation' => 'prophet_plot_components dessine tendance et saisonnalité annuelle dans un fichier PNG ; invisible évite l’affichage de « null device ».', 'line_start' => 26, 'line_end' => 29],
                    ],
                    'parameters' => [
                        ['name' => 'seasonality.mode', 'role' => '"additive" (défaut) ou "multiplicative".', 'effect_if_increased' => 'Sans objet (choix de modèle).', 'starting_value' => '"multiplicative"'],
                        ['name' => 'changepoint.prior.scale', 'role' => 'Souplesse de la tendance aux points de rupture.', 'effect_if_increased' => 'Tendance plus réactive, plus instable en prévision.', 'starting_value' => '0.05'],
                        ['name' => 'freq (de make_future_dataframe)', 'role' => 'Pas des dates futures : "day", "week", "month"…', 'effect_if_increased' => 'Sans objet ; il doit correspondre à la fréquence des données.', 'starting_value' => '"month"'],
                        ['name' => 'units', 'role' => 'Unité de initial, period et horizon dans cross_validation.', 'effect_if_increased' => 'Sans objet.', 'starting_value' => '"days"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'ml-prevision-series',
            'title' => 'Machine learning pour la prévision : variables de décalage et LightGBM',
            'level' => 'avance',
            'summary' => 'Transformer une série en tableau de variables de décalage, entraîner LightGBM et prévoir plusieurs mois de façon récursive, en comparant à une prévision naïve.',
            'principle' => 'Un modèle d’apprentissage comme LightGBM ne connaît pas le temps : il apprend une relation entre des colonnes et une cible. Pour prévoir une série, on crée donc des variables de décalage (lags) : la valeur du mois précédent, d’il y a 2, 3 et 12 mois, une moyenne des 3 derniers mois, le numéro du mois. Chaque ligne du tableau devient un exemple « passé récent, valeur à prévoir ». Les arbres de décision ne savent pas extrapoler une tendance au-delà des valeurs vues : on modélise donc une cible stationnaire, ici la croissance sur un an en logarithme, puis on reconstruit le niveau. Pour prévoir 24 mois, on procède de façon récursive : la prévision du premier mois sert de retard pour le deuxième, et ainsi de suite. Toutes les variables doivent être calculées avec le seul passé, et l’évaluation doit respecter l’ordre du temps.',
            'when_to_use' => [
                'Vous avez de nombreuses séries (milliers de produits ou de magasins) et voulez un seul modèle qui apprend sur toutes.',
                'Des variables externes nombreuses (prix, météo, calendrier) influencent la série de façon non linéaire.',
                'Les modèles statistiques classiques (ETS, SARIMA) ont été essayés et vous voulez vérifier si un modèle plus souple fait mieux.',
            ],
            'when_to_avoid' => [
                'Vous n’avez qu’une série courte (quelques centaines de points) : un ETS ou un SARIMA est souvent aussi bon, plus simple et mieux calibré.',
                'Vous devez fournir des intervalles de prévision fiables : LightGBM ne donne qu’une valeur, il faut des méthodes en plus (régression quantile, conformal prediction).',
                'La série a une forte tendance que vous ne retirez pas : les arbres plafonnent à la dernière valeur connue.',
            ],
            'result_reading' => 'La ligne principale compare deux MAPE sur les 24 mois de test : celle de LightGBM et celle de la prévision naïve saisonnière (répéter les valeurs de 1958). Le modèle n’a d’intérêt que s’il bat nettement cette référence ; sur une série aussi régulière que les passagers aériens, il est possible qu’il fasse seulement jeu égal, ce qui est un résultat honnête à rapporter. Attendez-vous à une erreur qui augmente avec l’horizon, puisque les erreurs s’accumulent dans la boucle récursive. Le tableau d’importance (nombre de coupures en Python, gain en R) indique les retards les plus utilisés ; si mois_annee domine alors que la cible est déjà désaisonnalisée, vérifiez la construction de la cible. Un score anormalement bon doit faire chercher une fuite : une variable calculée avec des valeurs du futur, ou des vraies valeurs utilisées dans la boucle de test.',
            'report_sentence' => null,
            'common_errors' => [
                'Évaluer en prévision à un pas avec les vraies valeurs des retards alors que l’usage réel demande 24 mois d’avance : la performance annoncée est trop optimiste.',
                'Créer des variables avec des fenêtres centrées ou un rolling sans shift : elles contiennent la valeur à prévoir (fuite de données).',
                'Mélanger les lignes dans une validation croisée classique (KFold) : utilisez une découpe temporelle (TimeSeriesSplit).',
                'Prévoir directement le niveau d’une série en tendance avec des arbres, qui ne peuvent pas dépasser la plus grande valeur vue.',
                'Ne pas comparer à une prévision naïve saisonnière.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => 'boosting',
            'taxonomies' => ['domaine-series-temporelles', 'domaine-machine-learning', 'objectif-prevoir', 'etape-preparer', 'etape-entrainer', 'etape-evaluer', 'outil-lightgbm', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-lightgbm',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'lightgbm'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'lightgbm 4.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from lightgbm import LGBMRegressor

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = np.log(donnees.set_index("mois")["passagers"])
cible = serie.diff(12)  # croissance sur un an (en log) : retire tendance et saison

def creer_variables(s):
    X = pd.DataFrame({f"lag_{k}": s.shift(k) for k in (1, 2, 3, 12)})
    X["moyenne_3"] = s.shift(1).rolling(3).mean()  # passé uniquement : pas de fuite
    X["mois_annee"] = s.index.month
    return X

n_test = 24
X = creer_variables(cible)
lignes = X.notna().all(axis=1) & cible.notna()
lignes.iloc[-n_test:] = False                     # les 24 derniers mois servent de test
modele = LGBMRegressor(n_estimators=300, learning_rate=0.03, num_leaves=8,
                       min_child_samples=5, random_state=42, verbose=-1)
modele.fit(X[lignes], cible[lignes])

# Prévision récursive : chaque prédiction devient un retard pour le mois suivant.
historique = cible.iloc[:-n_test].copy()
niveau = serie.iloc[:-n_test].copy()
for date in cible.index[-n_test:]:
    historique.loc[date] = np.nan
    x = creer_variables(historique).iloc[[-1]]
    croissance = modele.predict(x)[0]
    historique.loc[date] = croissance
    niveau.loc[date] = croissance + niveau.iloc[-12]  # log(y) = croissance + log(y il y a 12 mois)

prevision = np.exp(niveau.iloc[-n_test:])
reel = np.exp(serie.iloc[-n_test:])
naif = np.exp(np.tile(serie.iloc[-n_test - 12:-n_test].to_numpy(), 2))  # mêmes mois de 1958
mape = lambda p: round(float(np.mean(np.abs(reel - p) / reel)) * 100, 2)
print("MAPE LightGBM :", mape(prevision), "% | MAPE naïf saisonnier :", mape(naif), "%")
print(pd.Series(modele.feature_importances_, index=X.columns).sort_values(ascending=False))
PY,
                    'explanations' => [
                        ['title' => 'Construire une cible stationnaire', 'explanation' => 'On passe au logarithme, puis on prend la différence avec le même mois de l’année précédente : c’est la croissance annuelle, sans tendance ni saison marquées, que les arbres peuvent apprendre.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Créer les variables de décalage', 'explanation' => 'shift(k) décale la série de k mois : chaque ligne reçoit la valeur d’il y a k mois. La moyenne glissante est calculée après un shift(1), donc sans le mois à prévoir. Le numéro du mois capte un reste de saisonnalité.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'Entraîner sur le passé', 'explanation' => 'On garde les lignes complètes et on exclut les 24 derniers mois. LightGBM est réglé de façon prudente pour un petit jeu : petits arbres (num_leaves), apprentissage lent (learning_rate), au moins 5 exemples par feuille.', 'line_start' => 16, 'line_end' => 22],
                        ['title' => 'Prévoir de façon récursive', 'explanation' => 'Pour chaque mois de test, on ajoute une case vide, on calcule les variables de la dernière ligne avec l’historique connu ou prévu, on prédit la croissance, puis on la range dans l’historique. Le niveau en logarithme se reconstruit en ajoutant la croissance au niveau d’il y a 12 mois, lui-même prévu au-delà de 12 mois d’horizon.', 'line_start' => 24, 'line_end' => 32],
                        ['title' => 'Évaluer et comparer', 'explanation' => 'On repasse à l’échelle des passagers avec l’exponentielle. La prévision naïve saisonnière répète les 12 valeurs de 1958 pour 1959 et 1960. La MAPE est calculée pour les deux ; feature_importances_ compte le nombre d’utilisations de chaque variable dans les arbres.', 'line_start' => 34, 'line_end' => 39],
                    ],
                    'parameters' => [
                        ['name' => 'retards (1, 2, 3, 12)', 'role' => 'Valeurs passées données au modèle.', 'effect_if_increased' => 'Plus de retards donnent plus d’information mais moins de lignes complètes et plus de risque de surapprentissage.', 'starting_value' => 'quelques retards courts et le retard saisonnier'],
                        ['name' => 'n_estimators', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Meilleur ajustement jusqu’au surapprentissage ; à régler avec learning_rate.', 'starting_value' => '300'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre.', 'effect_if_increased' => 'Apprentissage plus rapide mais plus instable.', 'starting_value' => '0.03'],
                        ['name' => 'num_leaves', 'role' => 'Nombre maximal de feuilles par arbre.', 'effect_if_increased' => 'Arbres plus complexes, risque de surapprentissage sur une petite série.', 'starting_value' => '8'],
                        ['name' => 'min_child_samples', 'role' => 'Nombre minimal d’exemples par feuille.', 'effect_if_increased' => 'Arbres plus simples et plus stables.', 'starting_value' => '5 sur un petit jeu (20 par défaut)'],
                    ],
                ],
                [
                    'slug' => 'r-lightgbm',
                    'language' => 'r',
                    'libraries' => ['lightgbm'],
                    'target_versions' => ['R 4.4', 'lightgbm 4.5.0'],
                    'executed' => false,
                    'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lightgbm))

donnees <- read.csv("passagers_aeriens.csv")
serie <- log(donnees$passagers)
cible <- c(rep(NA, 12), diff(serie, lag = 12))   # croissance sur un an (en log)
mois <- rep(1:12, length.out = length(serie))     # la série commence en janvier

creer_variables <- function(s) {
  n <- length(s)
  decaler <- function(k) c(rep(NA, k), s)[1:n]
  cbind(lag_1 = decaler(1), lag_2 = decaler(2), lag_3 = decaler(3), lag_12 = decaler(12),
        moyenne_3 = (decaler(1) + decaler(2) + decaler(3)) / 3, mois_annee = mois[1:n])
}

n_test <- 24
n_app <- length(serie) - n_test
X <- creer_variables(cible)
lignes <- which(complete.cases(X) & !is.na(cible) & seq_along(cible) <= n_app)
dtrain <- lgb.Dataset(X[lignes, ], label = cible[lignes])
params <- list(objective = "regression", learning_rate = 0.03, num_leaves = 8,
               min_data_in_leaf = 5, seed = 42, verbose = -1)
modele <- lgb.train(params, dtrain, nrounds = 300)

# Prévision récursive : chaque prédiction devient un retard pour le mois suivant.
historique <- cible[1:n_app]
niveau <- serie[1:n_app]
for (t in (n_app + 1):length(serie)) {
  x <- creer_variables(c(historique, NA))[t, , drop = FALSE]
  croissance <- predict(modele, x)
  historique <- c(historique, croissance)
  niveau <- c(niveau, croissance + niveau[t - 12])
}

reel <- donnees$passagers[(n_app + 1):length(serie)]
prevision <- exp(niveau[(n_app + 1):length(serie)])
naif <- rep(donnees$passagers[(n_app - 11):n_app], 2)  # mêmes mois de 1958
mape <- function(p) round(mean(abs(reel - p) / reel) * 100, 2)
cat("MAPE LightGBM :", mape(prevision), "% | MAPE naïf saisonnier :", mape(naif), "%\n")
print(lgb.importance(modele))
RCODE,
                    'explanations' => [
                        ['title' => 'Construire une cible stationnaire', 'explanation' => 'diff(serie, lag = 12) donne la croissance annuelle en logarithme ; on la complète de 12 valeurs manquantes au début pour garder l’alignement avec les mois.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Créer les variables de décalage', 'explanation' => 'decaler(k) ajoute k valeurs manquantes au début et coupe la fin : chaque position reçoit la valeur d’il y a k mois. La moyenne des 3 mois précédents n’utilise que le passé.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Entraîner sur le passé', 'explanation' => 'On garde les lignes complètes des 120 premiers mois. lgb.Dataset prépare la matrice et la cible ; lgb.train construit 300 petits arbres avec un apprentissage lent.', 'line_start' => 15, 'line_end' => 22],
                        ['title' => 'Prévoir de façon récursive', 'explanation' => 'À chaque mois t du test, on calcule les variables de la ligne t à partir de l’historique connu ou déjà prévu, on prédit la croissance, on l’ajoute à l’historique et on reconstruit le niveau en ajoutant le niveau d’il y a 12 mois.', 'line_start' => 24, 'line_end' => 32],
                        ['title' => 'Évaluer et comparer', 'explanation' => 'On compare la MAPE de LightGBM à celle de la prévision naïve qui répète 1958. lgb.importance classe les variables par gain apporté aux arbres.', 'line_start' => 34, 'line_end' => 39],
                    ],
                    'parameters' => [
                        ['name' => 'nrounds', 'role' => 'Nombre d’arbres.', 'effect_if_increased' => 'Meilleur ajustement jusqu’au surapprentissage.', 'starting_value' => '300'],
                        ['name' => 'learning_rate', 'role' => 'Poids de chaque nouvel arbre.', 'effect_if_increased' => 'Apprentissage plus rapide mais plus instable.', 'starting_value' => '0.03'],
                        ['name' => 'num_leaves', 'role' => 'Nombre maximal de feuilles par arbre.', 'effect_if_increased' => 'Arbres plus complexes.', 'starting_value' => '8'],
                        ['name' => 'min_data_in_leaf', 'role' => 'Nombre minimal d’exemples par feuille.', 'effect_if_increased' => 'Arbres plus simples et plus stables.', 'starting_value' => '5 sur un petit jeu'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'deep-learning-prevision',
            'title' => 'Deep learning pour la prévision : LSTM, N-BEATS et TFT',
            'level' => 'avance',
            'summary' => 'Entraîner trois réseaux de neurones de prévision (LSTM, N-BEATS, Temporal Fusion Transformer) avec la librairie Darts et les comparer à une prévision naïve.',
            'principle' => 'Les réseaux de neurones de prévision lisent une fenêtre du passé (ici 24 mois) et produisent directement plusieurs valeurs futures (ici 12 mois). Le LSTM (Long Short-Term Memory, mémoire à long et court terme) est un réseau récurrent qui parcourt la fenêtre pas à pas en gardant un état interne. N-BEATS empile des blocs de couches entièrement connectées ; chaque bloc retire du signal ce qu’il a expliqué et transmet le reste au suivant. Le TFT (Temporal Fusion Transformer) combine un LSTM, un mécanisme d’attention qui pondère les dates passées importantes et une sélection des variables ; il accepte des covariables connues à l’avance. Ces modèles ont beaucoup de paramètres : ils brillent quand on dispose de nombreuses séries ou de longues séries avec covariables, et font rarement mieux qu’un SARIMA sur une seule série de 144 points. La librairie Darts, construite sur PyTorch, leur donne une interface commune (fit, predict) ; il faut normaliser les données et fixer la graine pour des résultats reproductibles.',
            'when_to_use' => [
                'Vous avez des centaines ou des milliers de séries apparentées (produits, capteurs) et voulez un modèle global entraîné sur toutes.',
                'Les séries sont longues (plusieurs milliers de pas, données horaires) avec des motifs complexes et des covariables nombreuses.',
                'Vous avez déjà des références solides (naïf saisonnier, ETS, LightGBM sur retards) et cherchez un gain supplémentaire.',
            ],
            'when_to_avoid' => [
                'Une seule série courte, comme ici : les modèles statistiques sont plus rapides, plus stables et souvent plus précis ; l’exemple sert à apprendre l’outil.',
                'Vous n’avez ni GPU ni temps de calcul pour régler les hyperparamètres et répéter les entraînements avec plusieurs graines.',
                'Vous devez expliquer précisément les prévisions à un public métier : les composantes d’un ETS ou de Prophet sont plus lisibles.',
            ],
            'result_reading' => 'La sortie contient une ligne de MAPE par modèle, en commençant par la prévision naïve saisonnière, puis LSTM, N-BEATS et TFT. Avant elles, PyTorch Lightning affiche des barres de progression et un résumé du nombre de paramètres de chaque réseau : quelques milliers pour le LSTM, plusieurs centaines de milliers pour N-BEATS, ce qui est énorme face à 120 mois d’apprentissage. Un réseau n’est utile que s’il bat le naïf saisonnier. Sur cette série, attendez-vous à des écarts importants d’une graine à l’autre ; relancez avec 2 ou 3 graines avant de conclure. Une MAPE très élevée (plus de 20 %) indique en général un problème de préparation : données non normalisées, logarithme oublié, ou fenêtre d’entrée plus longue que l’historique disponible. Si la perte d’entraînement descend mais que la prévision est mauvaise, le modèle surapprend : réduisez sa taille ou le nombre d’époques.',
            'report_sentence' => null,
            'common_errors' => [
                'Normaliser avec le minimum et le maximum de toute la série, test compris : c’est une fuite de données ; ajustez le Scaler sur l’apprentissage seulement.',
                'Conclure sur un seul entraînement : les réseaux dépendent de la graine et de l’initialisation, répétez et moyennez.',
                'Choisir une fenêtre d’entrée plus longue que ce que l’historique permet : il reste trop peu d’exemples pour apprendre.',
                'Oublier de comparer à une prévision naïve saisonnière et à un modèle statistique classique.',
                'Oublier de revenir à l’échelle d’origine (inverse du Scaler, puis exponentielle) avant de calculer l’erreur.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'domaine-deep-learning', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-darts', 'outil-pytorch', 'outil-pandas'],
            'variants' => [
                [
                    'slug' => 'python-darts',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'darts', 'torch'],
                    'target_versions' => ['Python 3.12', 'pandas 2.2', 'darts 0.32', 'PyTorch 2.5'],
                    'executed' => false,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from darts import TimeSeries
from darts.dataprocessing.transformers import Scaler
from darts.metrics import mape
from darts.models import BlockRNNModel, NaiveSeasonal, NBEATSModel, TFTModel

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
donnees["log_passagers"] = np.log(donnees["passagers"])
serie = TimeSeries.from_dataframe(donnees, time_col="mois", value_cols="log_passagers", freq="MS")
app, test = serie.split_before(pd.Timestamp("1959-01-01"))  # test : 1959 et 1960

echelle = Scaler()                     # ramène les valeurs entre 0 et 1
app_norm = echelle.fit_transform(app)  # ajusté sur l'apprentissage seulement
reel = test.map(np.exp)

# Référence : répéter la dernière année observée.
naif = NaiveSeasonal(K=12).fit(app).predict(len(test)).map(np.exp)
print("Naïf saisonnier, MAPE (%) :", round(mape(reel, naif), 2))

reglages = dict(input_chunk_length=24, output_chunk_length=12, n_epochs=150,
                batch_size=16, random_state=42)
modeles = {
    "LSTM": BlockRNNModel(model="LSTM", hidden_dim=32, n_rnn_layers=1, dropout=0.1, **reglages),
    "N-BEATS": NBEATSModel(num_stacks=10, num_blocks=1, num_layers=2, layer_widths=64, **reglages),
    "TFT": TFTModel(hidden_size=16, lstm_layers=1, num_attention_heads=2, dropout=0.1,
                    add_relative_index=True, **reglages),
}
for nom, modele in modeles.items():
    modele.fit(app_norm)
    prevision = echelle.inverse_transform(modele.predict(n=len(test))).map(np.exp)
    print(nom, "MAPE (%) :", round(mape(reel, prevision), 2))
PY,
                    'explanations' => [
                        ['title' => 'Importer Darts', 'explanation' => 'Darts fournit l’objet TimeSeries, les transformations (Scaler), les métriques et les modèles. Les modèles neuronaux reposent sur PyTorch et PyTorch Lightning, installés avec darts.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Créer la série et la découper', 'explanation' => 'On passe au logarithme pour stabiliser la variance, puis from_dataframe crée une série mensuelle (MS). split_before coupe au 1er janvier 1959 : 120 mois d’apprentissage, 24 de test.', 'line_start' => 8, 'line_end' => 12],
                        ['title' => 'Normaliser sans fuite', 'explanation' => 'Les réseaux apprennent mal sur des valeurs non normalisées. Le Scaler (MinMaxScaler par défaut) est ajusté sur l’apprentissage seulement. Les vraies valeurs du test sont remises à l’échelle des passagers par l’exponentielle.', 'line_start' => 14, 'line_end' => 16],
                        ['title' => 'Prévision de référence', 'explanation' => 'NaiveSeasonal(K=12) répète la dernière année observée : tout modèle doit faire mieux que lui pour être utile.', 'line_start' => 18, 'line_end' => 20],
                        ['title' => 'Définir les trois réseaux', 'explanation' => 'Réglages communs : 24 mois en entrée, 12 en sortie, 150 époques, lots de 16 fenêtres, graine 42. BlockRNNModel avec model="LSTM" lit la fenêtre avec un LSTM puis prédit les 12 mois d’un coup. NBEATSModel empile 10 piles de blocs entièrement connectés. TFTModel exige des covariables futures ; add_relative_index=True en fabrique une (la position dans le temps).', 'line_start' => 22, 'line_end' => 29],
                        ['title' => 'Entraîner, prévoir, évaluer', 'explanation' => 'Pour chaque réseau : fit entraîne sur la série normalisée, predict(n=24) prévoit en enchaînant deux sorties de 12 mois, inverse_transform puis exp ramènent aux passagers, et mape compare au test. Le TFT, probabiliste, renvoie sa médiane quand on ne demande qu’un tirage.', 'line_start' => 30, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'input_chunk_length', 'role' => 'Longueur de la fenêtre passée lue par le réseau.', 'effect_if_increased' => 'Plus de contexte mais moins de fenêtres d’entraînement disponibles.', 'starting_value' => '24 (deux saisons)'],
                        ['name' => 'output_chunk_length', 'role' => 'Nombre de pas prédits d’un seul coup.', 'effect_if_increased' => 'Moins d’enchaînements récursifs mais une tâche plus difficile.', 'starting_value' => '12'],
                        ['name' => 'n_epochs', 'role' => 'Nombre de passages sur toutes les fenêtres d’entraînement.', 'effect_if_increased' => 'Meilleur ajustement jusqu’au surapprentissage.', 'starting_value' => '100 à 200'],
                        ['name' => 'hidden_dim / layer_widths / hidden_size', 'role' => 'Taille des couches internes du LSTM, de N-BEATS et du TFT.', 'effect_if_increased' => 'Plus de paramètres, plus de risque de surapprentissage sur une petite série.', 'starting_value' => '32 / 64 / 16'],
                        ['name' => 'dropout', 'role' => 'Part des neurones désactivés au hasard pendant l’entraînement.', 'effect_if_increased' => 'Régularise davantage, peut sous-ajuster.', 'starting_value' => '0.1'],
                        ['name' => 'random_state', 'role' => 'Graine de l’initialisation et du tirage des lots.', 'effect_if_increased' => 'Sans objet ; changez-la pour mesurer la variabilité des résultats.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['regression-lineaire-multiple', 'regression-polynomiale-splines-gam', 'suivante'],
        ['regression-polynomiale-splines-gam', 'regression-lineaire-multiple', 'precedente'],
        ['regression-polynomiale-splines-gam', 'diagnostic-regression', 'precedente'],
        ['regression-polynomiale-splines-gam', 'gradient-boosting', 'alternative'],
        ['regression-polynomiale-splines-gam', 'modeles-mixtes', 'suivante'],
        ['modeles-mixtes', 'regression-lineaire-multiple', 'precedente'],
        ['modeles-mixtes', 'donnees-panel', 'alternative'],
        ['modeles-mixtes', 'donnees-panel', 'suivante'],
        ['donnees-panel', 'modeles-mixtes', 'alternative'],
        ['donnees-panel', 'regression-lineaire-multiple', 'precedente'],
        ['donnees-panel', 'variables-instrumentales', 'suivante'],
        ['variables-instrumentales', 'donnees-panel', 'precedente'],
        ['variables-instrumentales', 'regression-lineaire-multiple', 'precedente'],
        ['variables-instrumentales', 'regression-quantile', 'suivante'],
        ['regression-quantile', 'regression-lineaire-multiple', 'precedente'],
        ['regression-quantile', 'diagnostic-regression', 'precedente'],
        ['regression-quantile', 'diagnostic-residus-non-normaux', 'alternative'],
        ['regression-quantile', 'probit-tobit', 'suivante'],
        ['probit-tobit', 'regression-logistique', 'alternative'],
        ['probit-tobit', 'regression-quantile', 'precedente'],
        ['probit-tobit', 'glm-poisson', 'alternative'],
        ['regression-logistique', 'probit-tobit', 'alternative'],
        ['glm-poisson', 'probit-tobit', 'suivante'],
        ['diagnostic-regression', 'regression-polynomiale-splines-gam', 'suivante'],
        ['arimax-regression-dynamique', 'arima-sarima', 'precedente'],
        ['arimax-regression-dynamique', 'regression-lineaire-multiple', 'precedente'],
        ['arimax-regression-dynamique', 'var-granger-cointegration', 'suivante'],
        ['arima-sarima', 'arimax-regression-dynamique', 'suivante'],
        ['var-granger-cointegration', 'stationnarite', 'precedente'],
        ['var-granger-cointegration', 'arimax-regression-dynamique', 'alternative'],
        ['var-granger-cointegration', 'arch-garch', 'suivante'],
        ['arch-garch', 'arima-sarima', 'precedente'],
        ['arch-garch', 'prophet', 'suivante'],
        ['prophet', 'lissage-exponentiel', 'alternative'],
        ['prophet', 'arima-sarima', 'alternative'],
        ['prophet', 'evaluer-prevision', 'suivante'],
        ['prophet', 'ml-prevision-series', 'suivante'],
        ['ml-prevision-series', 'lightgbm', 'precedente'],
        ['ml-prevision-series', 'manipuler-dates-series', 'precedente'],
        ['ml-prevision-series', 'evaluer-prevision', 'suivante'],
        ['ml-prevision-series', 'fuite-donnees', 'alternative'],
        ['ml-prevision-series', 'deep-learning-prevision', 'suivante'],
        ['deep-learning-prevision', 'perceptron-multicouche', 'precedente'],
        ['deep-learning-prevision', 'ml-prevision-series', 'alternative'],
        ['deep-learning-prevision', 'evaluer-prevision', 'suivante'],
        ['evaluer-prevision', 'prophet', 'alternative'],
    ],
];
