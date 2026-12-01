<?php

// Lot 40 — Partie 7 : modèles de régression et économétrie (lecture des sorties, hypothèses).

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'regression-lineaire-simple',
            'title' => 'Régression linéaire simple',
            'level' => 'debutant',
            'summary' => 'Expliquer une variable numérique par une seule autre avec une droite ajustée par les moindres carrés, puis lire pente, R² et p-value.',
            'principle' => 'La régression linéaire simple cherche la droite y = a + b × x qui passe au plus près des points. « Au plus près » veut dire que la somme des carrés des écarts verticaux entre les points et la droite (les résidus) est la plus petite possible : c’est la méthode des moindres carrés ordinaires (OLS, ordinary least squares). La pente b indique de combien y change en moyenne quand x augmente d’une unité ; l’ordonnée à l’origine a est la valeur prédite quand x vaut 0. Le R² mesure la part de la variabilité de y reproduite par la droite, entre 0 et 1. Le test t de la pente vérifie si la pente pourrait être nulle dans la population. Ces conclusions supposent une relation linéaire, des résidus indépendants, de variance constante et à peu près normaux.',
            'when_to_use' => [
                'Vous voulez décrire et quantifier le lien entre une variable numérique à expliquer et une variable explicative numérique.',
                'Le nuage de points montre une tendance à peu près rectiligne, sans courbure marquée.',
                'Vous cherchez un premier modèle interprétable avant d’ajouter d’autres variables.',
            ],
            'when_to_avoid' => [
                'Le nuage de points est clairement courbé : transformez la variable ou choisissez un autre modèle.',
                'La variable à expliquer est un comptage ou une classe : préférez un GLM (Poisson, logistique).',
                'Les observations ne sont pas indépendantes (mesures répétées, séries temporelles) ou un autre facteur évident est oublié.',
            ],
            'result_reading' => 'Le tableau des coefficients se lit ligne par ligne. La pente de wt vaut -5.344 : chaque millier de livres supplémentaire est associé en moyenne à 5,34 miles par gallon de moins. Son erreur standard (0.559) donne t = -9.559 et une p-value de 1.29e-10 : le « 0 » affiché dans le tableau est seulement un arrondi, la p-value est inférieure à 0,001. L’intervalle de confiance à 95 % de la pente va de -6.486 à -4.203 ; il ne contient pas 0. L’ordonnée à l’origine (37.285) correspond à une voiture de poids nul : elle sert à placer la droite mais n’a pas de sens physique. Le R² de 0.753 signifie que le poids reproduit environ 75 % de la variabilité de la consommation ; le R² ajusté (0.745) corrige légèrement pour le nombre de variables. L’écart-type résiduel de 3.046 indique l’erreur typique d’une prédiction, en mpg. Pour une voiture de 3 000 livres, le modèle prédit 21.25 mpg. Python et R donnent exactement les mêmes valeurs.',
            'report_sentence' => 'Une régression linéaire simple (n = 32) montre que la consommation diminue avec le poids : b = -5,34 mpg par millier de livres (IC 95 % [-6,49 ; -4,20], t(30) = -9,56, p < 0,001), avec R² = 0,75 et un écart-type résiduel de 3,05 mpg.',
            'common_errors' => [
                'Conclure à une relation de cause à effet : la régression mesure une association, pas une causalité.',
                'Extrapoler hors de l’étendue observée (ici entre 1,5 et 5,4 milliers de livres), par exemple interpréter l’ordonnée à l’origine pour un poids nul.',
                'Lire une p-value affichée « 0 » comme une probabilité nulle : c’est un arrondi, écrivez p < 0,001.',
                'Juger le modèle sur le seul R² sans regarder le graphique des résidus.',
                'Inverser les rôles de x et de y : la régression de y sur x n’est pas la même droite que celle de x sur y.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
         coef  erreur_std       t  p_valeur
const  37.285       1.878  19.858       0.0
wt     -5.344       0.559  -9.559       0.0
p-value de la pente : 1.29e-10
R2 : 0.753 | R2 ajusté : 0.745
Écart-type résiduel : 3.046
IC à 95 % de la pente : [-6.486, -4.203]
mpg prédit pour 3 000 livres : 21.25
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.api as sm

# Jeu mtcars de R recopié : consommation (mpg, miles par gallon) et poids (wt, milliers de livres).
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
})

X = sm.add_constant(voitures[["wt"]])  # Ajoute la colonne de 1 pour l'ordonnée à l'origine.
modele = sm.OLS(voitures["mpg"], X).fit()  # Moindres carrés ordinaires.

tableau = pd.DataFrame({"coef": modele.params, "erreur_std": modele.bse,
                        "t": modele.tvalues, "p_valeur": modele.pvalues})
print(tableau.round(3))
print("p-value de la pente :", f"{modele.pvalues['wt']:.2e}")
print("R2 :", round(modele.rsquared, 3), "| R2 ajusté :", round(modele.rsquared_adj, 3))
print("Écart-type résiduel :", round(modele.scale ** 0.5, 3))
print("IC à 95 % de la pente :", modele.conf_int().loc["wt"].round(3).tolist())
prediction = modele.predict(pd.DataFrame({"const": [1.0], "wt": [3.0]}))
print("mpg prédit pour 3 000 livres :", round(prediction.iloc[0], 2))
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Le jeu mtcars n’existe pas en Python : les deux colonnes utiles sont recopiées dans le même ordre qu’en R, pour obtenir exactement les mêmes coefficients.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Ajuster la droite', 'explanation' => 'add_constant ajoute une colonne de 1 : sans elle, statsmodels forcerait la droite à passer par zéro. OLS reçoit d’abord la variable à expliquer, puis la matrice des explicatives ; fit calcule les moindres carrés.', 'line_start' => 12, 'line_end' => 13],
                        ['title' => 'Construire le tableau des coefficients', 'explanation' => 'Au lieu du long summary(), on rassemble l’estimation (params), l’erreur standard (bse), la statistique t (tvalues) et la p-value (pvalues). La p-value de la pente est aussi affichée en notation scientifique pour ne pas la confondre avec 0.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Mesurer la qualité de l’ajustement', 'explanation' => 'rsquared et rsquared_adj donnent R² et R² ajusté ; scale est la variance résiduelle, dont la racine est l’écart-type résiduel. conf_int calcule l’intervalle de confiance des coefficients.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Prédire une nouvelle valeur', 'explanation' => 'predict attend les mêmes colonnes que l’ajustement, y compris la constante. On prédit la consommation d’une voiture de 3 000 livres (wt = 3).', 'line_start' => 22, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'sm.add_constant', 'role' => 'Ajoute l’ordonnée à l’origine (colonne const) au modèle.', 'effect_if_increased' => 'Sans elle, la droite passe par l’origine : pente biaisée et R² non comparable.', 'starting_value' => 'Toujours, sauf justification forte'],
                        ['name' => 'endog / exog (arguments de OLS)', 'role' => 'endog est la variable à expliquer (mpg), exog la matrice des explicatives (const et wt).', 'effect_if_increased' => 'Ajouter des colonnes à exog transforme le modèle en régression multiple.', 'starting_value' => 'voitures["mpg"], X'],
                        ['name' => 'alpha (de conf_int)', 'role' => 'Risque de l’intervalle de confiance ; 0.05 par défaut donne un intervalle à 95 %.', 'effect_if_increased' => 'Un alpha plus grand donne un intervalle plus étroit mais moins sûr.', 'starting_value' => '0.05 (valeur par défaut)'],
                    ],
                ],
                [
                    'slug' => 'r-lm',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
            Estimate Std. Error t value Pr(>|t|)
(Intercept)   37.285      1.878  19.858        0
wt            -5.344      0.559  -9.559        0
p-value de la pente : 1.29e-10
R2 : 0.753 | R2 ajusté : 0.745
Écart-type résiduel : 3.046
IC à 95 % de la pente : -6.486 -4.203
mpg prédit pour 3 000 livres : 21.25
OUTPUT,
                    'code' => <<<'R'
# mtcars est intégré à R : mpg = consommation (miles par gallon), wt = poids (milliers de livres).
modele <- lm(mpg ~ wt, data = mtcars) # Moindres carrés ordinaires.
resume <- summary(modele)

print(round(coef(resume), 3)) # Estimation, erreur standard, t et p-value.
cat("p-value de la pente :", sprintf("%.2e", coef(resume)["wt", 4]), "\n")
cat("R2 :", round(resume$r.squared, 3), "| R2 ajusté :", round(resume$adj.r.squared, 3), "\n")
cat("Écart-type résiduel :", round(resume$sigma, 3), "\n")
cat("IC à 95 % de la pente :", round(confint(modele, "wt", level = 0.95), 3), "\n")
prediction <- predict(modele, newdata = data.frame(wt = 3))
cat("mpg prédit pour 3 000 livres :", round(prediction, 2), "\n")
R,
                    'explanations' => [
                        ['title' => 'Ajuster le modèle', 'explanation' => 'lm ajuste la droite par les moindres carrés. La formule mpg ~ wt se lit « mpg expliquée par wt » ; l’ordonnée à l’origine est ajoutée automatiquement. summary calcule les tests.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Lire les coefficients', 'explanation' => 'coef(summary(...)) extrait seulement le tableau Estimate, Std. Error, t value et Pr(>|t|), arrondi à trois décimales. sprintf affiche la p-value de la pente en notation scientifique.', 'line_start' => 5, 'line_end' => 6],
                        ['title' => 'Qualité de l’ajustement', 'explanation' => 'r.squared, adj.r.squared et sigma sont les R², R² ajusté et écart-type résiduel du summary. confint donne l’intervalle de confiance de la pente.', 'line_start' => 7, 'line_end' => 9],
                        ['title' => 'Prédire', 'explanation' => 'predict applique la droite à un nouveau tableau qui contient une colonne wt ; ici une voiture de 3 000 livres.', 'line_start' => 10, 'line_end' => 11],
                    ],
                    'parameters' => [
                        ['name' => 'formula', 'role' => 'Décrit le modèle : variable à expliquer à gauche du ~, explicatives à droite.', 'effect_if_increased' => 'Ajouter des termes (mpg ~ wt + hp) passe à la régression multiple.', 'starting_value' => 'mpg ~ wt'],
                        ['name' => 'data', 'role' => 'Tableau dans lequel lm cherche les colonnes de la formule.', 'effect_if_increased' => 'Sans effet de taille ; un autre tableau donne un autre modèle.', 'starting_value' => 'mtcars'],
                        ['name' => 'level', 'role' => 'Niveau de confiance de confint.', 'effect_if_increased' => 'Un niveau plus élevé (0.99) élargit l’intervalle.', 'starting_value' => '0.95'],
                        ['name' => 'newdata', 'role' => 'Nouvelles observations à prédire, avec les mêmes noms de colonnes que la formule.', 'effect_if_increased' => 'Des valeurs loin des données observées rendent la prédiction peu fiable (extrapolation).', 'starting_value' => 'data.frame(wt = 3)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'regression-lineaire-multiple',
            'title' => 'Régression linéaire multiple',
            'level' => 'debutant',
            'summary' => 'Expliquer une variable numérique par plusieurs variables, dont une qualitative et une interaction, et lire le tableau des coefficients.',
            'principle' => 'La régression linéaire multiple étend la droite à plusieurs variables explicatives : y = a + b1 × x1 + b2 × x2 + … Chaque coefficient mesure l’effet moyen de sa variable lorsque les autres restent fixes (« toutes choses égales par ailleurs »). Une variable qualitative est codée par des indicatrices (dummy variables) : chaque modalité est comparée à une modalité de référence. Une interaction (x1:x2) permet à l’effet d’une variable de changer selon la valeur d’une autre. Les hypothèses sont celles de la régression simple : linéarité, indépendance, variance constante et normalité approximative des résidus, plus l’absence de forte multicolinéarité.',
            'when_to_use' => [
                'Plusieurs facteurs influencent la variable numérique à expliquer et vous voulez séparer leurs effets.',
                'Une variable qualitative (type de boîte, groupe, région) doit être prise en compte à côté de variables numériques.',
                'Vous soupçonnez que l’effet d’une variable dépend d’une autre et voulez le tester avec une interaction.',
            ],
            'when_to_avoid' => [
                'Vous avez peu d’observations par coefficient estimé (moins de 10 environ) : le modèle devient instable.',
                'Les explicatives sont très corrélées entre elles : vérifiez d’abord la multicolinéarité (VIF).',
                'Les résidus montrent une courbure, une variance qui s’élargit ou des points très influents non examinés.',
            ],
            'result_reading' => 'La référence est une voiture à boîte automatique. Pour elle, chaque millier de livres coûte en moyenne 2.516 mpg (wt = -2.516, p = 0.006), à puissance égale. hp = -0.027 (p = 0.010) : 100 chevaux de plus font perdre environ 2,7 mpg, à poids et boîte égaux. L’interaction wt:boite manuelle vaut -3.578 (p = 0.020) : pour une boîte manuelle, la pente du poids est -2.516 - 3.578 = -6.094 mpg par millier de livres. Le coefficient de boite manuelle (11.555) ne se lit donc pas seul : c’est l’écart entre les deux boîtes pour un poids nul, une situation hors des données. Le R² ajusté de 0.85 et le test F global (F = 45.01, p = 1.45e-11) montrent que le modèle explique bien mieux qu’une simple moyenne. Python affiche les lignes dans un autre ordre et nomme la modalité boite[T.manuelle] au lieu de boitemanuelle, mais les valeurs sont identiques.',
            'report_sentence' => 'Le modèle mpg ~ hp + wt × boîte (n = 32, R² ajusté = 0,85, F(4, 27) = 45,0, p < 0,001) montre un effet du poids plus marqué pour les boîtes manuelles (-6,09 mpg par millier de livres) que pour les automatiques (-2,52 ; interaction b = -3,58, p = 0,020), à puissance égale (b = -0,027 mpg par cheval, p = 0,010).',
            'common_errors' => [
                'Interpréter un effet principal (ici boite manuelle) comme s’il n’y avait pas d’interaction dans le modèle.',
                'Coder une variable qualitative par des nombres (1, 2, 3) et la traiter comme numérique.',
                'Oublier la mention « toutes choses égales par ailleurs » et lire chaque coefficient comme un effet isolé ou causal.',
                'Ajouter des variables jusqu’à maximiser le R² : il augmente toujours, utilisez le R² ajusté ou un critère comme l’AIC.',
                'Comparer la taille des coefficients alors que les variables n’ont pas la même unité (chevaux contre milliers de livres).',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
                        coef  erreur_std       t  p_valeur
Intercept             30.947       2.723  11.363     0.000
boite[T.manuelle]     11.555       4.023   2.872     0.008
hp                    -0.027       0.010  -2.751     0.010
wt                    -2.516       0.844  -2.979     0.006
wt:boite[T.manuelle]  -3.578       1.443  -2.480     0.020
R2 ajusté : 0.85
Test F global : F = 45.01 | p = 1.45e-11
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.formula.api as smf

# Jeu mtcars de R recopié : consommation, poids, puissance (hp) et boîte (am : 1 = manuelle).
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
    "hp": [110, 110, 93, 110, 175, 105, 245, 62, 95, 123, 123, 180, 180, 180, 205, 215,
           230, 66, 52, 65, 97, 150, 150, 245, 175, 66, 91, 113, 264, 175, 335, 109],
    "am": [1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 1, 1],
})
voitures["boite"] = pd.Categorical(voitures["am"].map({0: "automatique", 1: "manuelle"}),
                                   categories=["automatique", "manuelle"])  # Référence : automatique.

# wt * boite = wt + boite + wt:boite (l'effet du poids peut changer selon la boîte).
modele = smf.ols("mpg ~ hp + wt * boite", data=voitures).fit()

tableau = pd.DataFrame({"coef": modele.params, "erreur_std": modele.bse,
                        "t": modele.tvalues, "p_valeur": modele.pvalues})
print(tableau.round(3))
print("R2 ajusté :", round(modele.rsquared_adj, 3))
print("Test F global : F =", round(modele.fvalue, 2), "| p =", f"{modele.f_pvalue:.2e}")
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Quatre colonnes de mtcars sont recopiées depuis R : consommation, poids, puissance et type de boîte (am).', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Créer la variable qualitative', 'explanation' => 'am est transformé en catégorie lisible. L’ordre de categories fixe la référence : la première modalité, automatique, sert de point de comparaison.', 'line_start' => 14, 'line_end' => 15],
                        ['title' => 'Écrire la formule', 'explanation' => 'smf.ols accepte une formule comme R. wt * boite est un raccourci pour wt + boite + wt:boite ; la catégorie est automatiquement codée en indicatrice.', 'line_start' => 17, 'line_end' => 18],
                        ['title' => 'Lire le tableau', 'explanation' => 'On regroupe coefficients, erreurs standard, t et p-values dans un tableau compact plutôt que d’afficher tout le summary().', 'line_start' => 20, 'line_end' => 22],
                        ['title' => 'Évaluer le modèle global', 'explanation' => 'rsquared_adj pénalise le nombre de variables ; fvalue et f_pvalue testent si au moins un coefficient (hors constante) est non nul.', 'line_start' => 23, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'formula', 'role' => 'Premier argument de smf.ols : variable à expliquer à gauche du ~, termes du modèle à droite.', 'effect_if_increased' => 'Chaque terme ajouté coûte un coefficient à estimer et réduit la précision des autres.', 'starting_value' => '"mpg ~ hp + wt * boite"'],
                        ['name' => 'data', 'role' => 'DataFrame contenant les colonnes nommées dans la formule.', 'effect_if_increased' => 'Sans effet de taille ; les lignes avec valeur manquante sont retirées par défaut.', 'starting_value' => 'voitures'],
                        ['name' => 'categories', 'role' => 'Liste ordonnée des modalités ; la première devient la référence.', 'effect_if_increased' => 'Changer de référence change le signe et le sens des coefficients de boîte, pas les prédictions.', 'starting_value' => '["automatique", "manuelle"]'],
                    ],
                ],
                [
                    'slug' => 'r-lm',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
                 Estimate Std. Error t value Pr(>|t|)
(Intercept)        30.947      2.723  11.363    0.000
hp                 -0.027      0.010  -2.751    0.010
wt                 -2.516      0.844  -2.979    0.006
boitemanuelle      11.555      4.023   2.872    0.008
wt:boitemanuelle   -3.578      1.443  -2.480    0.020
R2 ajusté : 0.85
Test F global : F = 45.01 | p = 1.45e-11
OUTPUT,
                    'code' => <<<'R'
donnees <- mtcars
# am vaut 0 ou 1 : on en fait un facteur pour que R le traite comme une variable qualitative.
donnees$boite <- factor(donnees$am, levels = c(0, 1), labels = c("automatique", "manuelle"))

# wt * boite = wt + boite + wt:boite (l'effet du poids peut changer selon la boîte).
modele <- lm(mpg ~ hp + wt * boite, data = donnees)
resume <- summary(modele)

print(round(coef(resume), 3))
cat("R2 ajusté :", round(resume$adj.r.squared, 3), "\n")
f <- resume$fstatistic # Valeur F et ses deux degrés de liberté.
p_f <- pf(f["value"], f["numdf"], f["dendf"], lower.tail = FALSE)
cat("Test F global : F =", round(f["value"], 2), "| p =", sprintf("%.2e", p_f), "\n")
R,
                    'explanations' => [
                        ['title' => 'Déclarer la variable qualitative', 'explanation' => 'factor transforme les 0 et 1 de am en modalités nommées. Le premier niveau (automatique) devient la référence des comparaisons.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Ajuster le modèle avec interaction', 'explanation' => 'wt * boite développe en wt + boite + wt:boite. lm crée automatiquement l’indicatrice boitemanuelle.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Afficher les coefficients', 'explanation' => 'Le tableau arrondi suffit pour lire estimations, erreurs standard, t et p-values.', 'line_start' => 9, 'line_end' => 9],
                        ['title' => 'Qualité globale', 'explanation' => 'adj.r.squared donne le R² ajusté. summary fournit la statistique F et ses degrés de liberté ; pf calcule la p-value du test global.', 'line_start' => 10, 'line_end' => 13],
                    ],
                    'parameters' => [
                        ['name' => 'formula', 'role' => 'Spécifie les termes du modèle ; * ajoute les effets principaux et l’interaction.', 'effect_if_increased' => 'Plus de termes ou d’interactions : modèle plus souple mais moins précis et plus difficile à lire.', 'starting_value' => 'mpg ~ hp + wt * boite'],
                        ['name' => 'levels / labels', 'role' => 'levels fixe l’ordre des modalités (la première est la référence) ; labels leur donne un nom lisible.', 'effect_if_increased' => 'Changer l’ordre change la référence, pas la qualité du modèle.', 'starting_value' => 'c(0, 1) / c("automatique", "manuelle")'],
                        ['name' => 'lower.tail', 'role' => 'FALSE demande à pf la probabilité de dépasser la valeur F observée, c’est-à-dire la p-value.', 'effect_if_increased' => 'TRUE donnerait le complément, qui n’est pas une p-value.', 'starting_value' => 'FALSE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'diagnostic-regression',
            'title' => 'Diagnostic d’une régression linéaire',
            'level' => 'intermediaire',
            'summary' => 'Vérifier les hypothèses d’une régression : normalité des résidus, homoscédasticité, autocorrélation et points influents.',
            'principle' => 'Les p-values et intervalles d’une régression ne sont fiables que si les résidus (écarts entre observé et prédit) se comportent bien. On vérifie quatre choses. La normalité : les résidus suivent-ils à peu près une loi normale (test de Shapiro-Wilk, graphique quantile-quantile) ? L’homoscédasticité (variance constante) : l’écart des résidus reste-t-il le même quelle que soit la valeur prédite (test de Breusch-Pagan) ? L’indépendance : un résidu renseigne-t-il sur le suivant (statistique de Durbin-Watson, utile si les lignes ont un ordre, par exemple temporel) ? Enfin, les points influents : une seule observation modifie-t-elle fortement les coefficients (distance de Cook) ? Les tests complètent les graphiques des résidus, ils ne les remplacent pas.',
            'when_to_use' => [
                'Après tout ajustement de régression linéaire, avant d’interpréter p-values et intervalles de confiance.',
                'Vos données sont ordonnées dans le temps ou l’espace et vous craignez une autocorrélation des résidus.',
                'Vous voulez savoir si quelques observations atypiques pilotent les conclusions.',
            ],
            'when_to_avoid' => [
                'Utiliser les tests seuls comme verdict automatique : avec beaucoup de données, un écart minime devient « significatif ».',
                'Interpréter Durbin-Watson quand l’ordre des lignes est arbitraire (comme dans mtcars) : la statistique n’a alors pas de sens.',
                'Appliquer ces diagnostics tels quels à un GLM (Poisson, logistique) : ses résidus suivent d’autres règles.',
            ],
            'result_reading' => 'Le modèle étudié est mpg ~ wt + hp. Shapiro-Wilk donne W = 0.928 et p = 0.034 : au seuil de 5 %, les résidus s’écartent un peu de la normalité ; avec 32 voitures, cela invite à regarder le graphique quantile-quantile et à rester prudent sur les p-values proches de 0,05. Breusch-Pagan donne BP = 0.881 et p = 0.644 : rien n’indique une variance non constante. Durbin-Watson vaut 1.362 (p = 0.041 en R) : une valeur proche de 2 signale l’absence d’autocorrélation, mais l’ordre des lignes de mtcars est arbitraire, ce résultat ne doit donc pas être interprété ici. Le seuil usuel de la distance de Cook est 4/n = 0.125 ; trois voitures le dépassent : la ligne 17 (Chrysler Imperial, 0.424), la ligne 31 (Maserati Bora, 0.272) et la ligne 20 (Toyota Corolla, 0.208). Il faut les examiner et réajuster le modèle sans elles pour voir si les conclusions changent, pas les supprimer d’office. Python ne calcule que la statistique de Durbin-Watson ; toutes les autres valeurs sont identiques en Python et en R.',
            'report_sentence' => 'Les diagnostics du modèle mpg ~ wt + hp ne montrent pas d’hétéroscédasticité (Breusch-Pagan : BP = 0,88, p = 0,64) mais un léger écart à la normalité des résidus (Shapiro-Wilk : W = 0,93, p = 0,034) ; trois observations dépassent le seuil de Cook 4/n (Chrysler Imperial : 0,42 ; Maserati Bora : 0,27 ; Toyota Corolla : 0,21) et ont fait l’objet d’une analyse de sensibilité.',
            'common_errors' => [
                'Tester la normalité de la variable à expliquer au lieu de celle des résidus.',
                'Supprimer automatiquement les points influents pour « améliorer » le modèle, sans justification métier.',
                'Conclure que les hypothèses sont vérifiées parce qu’un test n’est pas significatif : un petit échantillon a peu de puissance.',
                'Ignorer une hétéroscédasticité détectée : utilisez alors des erreurs standard robustes ou transformez la variable.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-evaluer', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Shapiro-Wilk : W = 0.928 | p = 0.034
Breusch-Pagan : BP = 0.881 | p = 0.644
Durbin-Watson : DW = 1.362
Seuil 4/n : 0.125
Lignes les plus influentes (numéro : distance de Cook) :
17    0.424
31    0.272
20    0.208
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.formula.api as smf
from scipy.stats import shapiro
from statsmodels.stats.diagnostic import het_breuschpagan
from statsmodels.stats.stattools import durbin_watson

# Jeu mtcars de R recopié : consommation, poids et puissance des 32 voitures.
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
    "hp": [110, 110, 93, 110, 175, 105, 245, 62, 95, 123, 123, 180, 180, 180, 205, 215,
           230, 66, 52, 65, 97, 150, 150, 245, 175, 66, 91, 113, 264, 175, 335, 109],
})
modele = smf.ols("mpg ~ wt + hp", data=voitures).fit()
residus = modele.resid

w, p_shapiro = shapiro(residus)  # Normalité des résidus.
print("Shapiro-Wilk : W =", round(w, 3), "| p =", round(p_shapiro, 3))
bp, p_bp, _, _ = het_breuschpagan(residus, modele.model.exog)  # Variance constante ?
print("Breusch-Pagan : BP =", round(bp, 3), "| p =", round(p_bp, 3))
print("Durbin-Watson : DW =", round(durbin_watson(residus), 3))  # Proche de 2 = pas d'autocorrélation.

cook = modele.get_influence().cooks_distance[0]  # Distance de Cook de chaque voiture.
seuil = 4 / len(voitures)
print("Seuil 4/n :", round(seuil, 3))
influents = pd.Series(cook, index=range(1, 33)).sort_values(ascending=False).head(3)
print("Lignes les plus influentes (numéro : distance de Cook) :")
print(influents.round(3).to_string())
PY,
                    'explanations' => [
                        ['title' => 'Importer les tests et recopier les données', 'explanation' => 'shapiro vient de SciPy ; het_breuschpagan et durbin_watson viennent de statsmodels. Les trois colonnes de mtcars utiles sont recopiées depuis R.', 'line_start' => 1, 'line_end' => 15],
                        ['title' => 'Ajuster le modèle et récupérer les résidus', 'explanation' => 'resid contient, pour chaque voiture, l’écart entre la consommation observée et la consommation prédite.', 'line_start' => 16, 'line_end' => 17],
                        ['title' => 'Tester la normalité', 'explanation' => 'Le test de Shapiro-Wilk a pour hypothèse nulle « les résidus sont normaux » ; une petite p-value signale un écart.', 'line_start' => 19, 'line_end' => 20],
                        ['title' => 'Variance constante et autocorrélation', 'explanation' => 'het_breuschpagan régresse les résidus au carré sur les explicatives (exog) ; il renvoie quatre valeurs, on garde la statistique LM et sa p-value. durbin_watson renvoie une valeur entre 0 et 4, 2 signifiant l’absence d’autocorrélation d’ordre 1.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Repérer les points influents', 'explanation' => 'get_influence calcule les mesures d’influence ; cooks_distance[0] contient les distances de Cook. Elles sont indexées de 1 à 32 comme les lignes de R, triées, et les trois plus grandes sont affichées avec le seuil 4/n.', 'line_start' => 25, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'exog_het', 'role' => 'Deuxième argument de het_breuschpagan : les variables qui pourraient expliquer la variance des résidus. On passe la matrice du modèle (constante, wt, hp).', 'effect_if_increased' => 'Ajouter des variables (carrés, interactions) rapproche du test de White, plus général mais moins puissant.', 'starting_value' => 'modele.model.exog'],
                        ['name' => 'robust', 'role' => 'Option de het_breuschpagan ; True par défaut donne la version studentisée de Koenker, moins sensible à la non-normalité, identique à bptest de R.', 'effect_if_increased' => 'False donne le test original, qui suppose des résidus normaux.', 'starting_value' => 'True (valeur par défaut)'],
                        ['name' => 'seuil 4/n', 'role' => 'Règle pratique pour signaler une distance de Cook élevée.', 'effect_if_increased' => 'Un seuil plus haut (1, par exemple) ne signale que les cas extrêmes.', 'starting_value' => '4 / 32 = 0.125'],
                        ['name' => 'head', 'role' => 'Nombre d’observations affichées après le tri décroissant.', 'effect_if_increased' => 'Affiche plus de candidats à examiner.', 'starting_value' => '3'],
                    ],
                ],
                [
                    'slug' => 'r-lmtest',
                    'language' => 'r',
                    'libraries' => ['lmtest', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'lmtest 0.9-40'],
                    'tested_versions' => ['R 4.5.2', 'lmtest 0.9-40'],
                    'sample_output' => <<<'OUTPUT'
Shapiro-Wilk : W = 0.928 | p = 0.034
Breusch-Pagan : BP = 0.881 | p = 0.644
Durbin-Watson : DW = 1.362 | p = 0.041
Seuil 4/n : 0.125
Voitures les plus influentes (distance de Cook) :
Chrysler Imperial     Maserati Bora    Toyota Corolla
            0.424             0.272             0.208
Numéros de ligne : 17 31 20
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(lmtest))

modele <- lm(mpg ~ wt + hp, data = mtcars)
residus <- residuals(modele)

sw <- shapiro.test(residus) # Normalité des résidus.
cat("Shapiro-Wilk : W =", round(sw$statistic, 3), "| p =", round(sw$p.value, 3), "\n")
bp <- bptest(modele) # Variance constante ? (version studentisée de Koenker par défaut)
cat("Breusch-Pagan : BP =", round(bp$statistic, 3), "| p =", round(bp$p.value, 3), "\n")
dw <- dwtest(modele, alternative = "two.sided") # Proche de 2 = pas d'autocorrélation.
cat("Durbin-Watson : DW =", round(dw$statistic, 3), "| p =", round(dw$p.value, 3), "\n")

cook <- cooks.distance(modele) # Distance de Cook de chaque voiture.
seuil <- 4 / nrow(mtcars)
cat("Seuil 4/n :", round(seuil, 3), "\n")
influents <- sort(cook, decreasing = TRUE)[1:3]
cat("Voitures les plus influentes (distance de Cook) :\n")
print(round(influents, 3))
cat("Numéros de ligne :", match(names(influents), rownames(mtcars)), "\n")
R,
                    'explanations' => [
                        ['title' => 'Ajuster le modèle', 'explanation' => 'lmtest fournit bptest et dwtest. residuals extrait les résidus du modèle mpg ~ wt + hp.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Normalité des résidus', 'explanation' => 'shapiro.test, inclus dans R, teste l’hypothèse nulle de normalité sur les résidus, pas sur mpg.', 'line_start' => 6, 'line_end' => 7],
                        ['title' => 'Homoscédasticité et autocorrélation', 'explanation' => 'bptest réalise le test de Breusch-Pagan ; dwtest calcule la statistique de Durbin-Watson et, contrairement à Python, une p-value.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Distances de Cook', 'explanation' => 'cooks.distance renvoie une valeur par voiture, nommée par la marque. sort range les distances de la plus grande à la plus petite ; match retrouve les numéros de ligne pour les comparer à Python.', 'line_start' => 13, 'line_end' => 19],
                    ],
                    'parameters' => [
                        ['name' => 'alternative', 'role' => 'Hypothèse alternative de dwtest : "greater" (par défaut) teste une autocorrélation positive, "two.sided" les deux sens.', 'effect_if_increased' => '"two.sided" double à peu près la p-value du test unilatéral.', 'starting_value' => '"two.sided"'],
                        ['name' => 'studentize', 'role' => 'Option de bptest ; TRUE par défaut donne la version de Koenker, robuste à la non-normalité.', 'effect_if_increased' => 'FALSE donne le test original de Breusch-Pagan, sensible à la non-normalité.', 'starting_value' => 'TRUE (valeur par défaut)'],
                        ['name' => 'decreasing', 'role' => 'Ordre du tri des distances de Cook.', 'effect_if_increased' => 'TRUE met les voitures les plus influentes en tête.', 'starting_value' => 'TRUE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'multicolinearite',
            'title' => 'Multicolinéarité et facteur d’inflation de la variance (VIF)',
            'level' => 'intermediaire',
            'summary' => 'Détecter des variables explicatives redondantes avec le VIF, comprendre pourquoi elles rendent les coefficients instables et y remédier.',
            'principle' => 'Il y a multicolinéarité lorsque des variables explicatives sont fortement liées entre elles : le modèle ne sait plus attribuer l’effet à l’une ou à l’autre. Les prédictions restent bonnes, mais les coefficients deviennent instables : leurs erreurs standard gonflent, leur signe peut changer d’un échantillon à l’autre et les p-values perdent leur sens. Le VIF (variance inflation factor, facteur d’inflation de la variance) d’une variable vaut 1 / (1 - R²), où R² vient de la régression de cette variable sur toutes les autres. Un VIF de 1 signifie aucune redondance ; au-delà de 5, la redondance est notable ; au-delà de 10, elle est forte. Les solutions : retirer ou regrouper des variables redondantes, construire un indice (par exemple une composante principale) ou passer à une régression régularisée.',
            'when_to_use' => [
                'Avant d’interpréter les coefficients d’une régression multiple contenant des variables proches (taille et poids, cylindrée et nombre de cylindres).',
                'Lorsque des coefficients ont un signe inattendu ou des erreurs standard très grandes malgré un bon R².',
                'Pour choisir quelles variables garder quand plusieurs mesurent presque la même chose.',
            ],
            'when_to_avoid' => [
                'Votre seul objectif est la prédiction : la multicolinéarité dégrade peu les prédictions, seulement l’interprétation.',
                'Les VIF élevés viennent d’un terme et de son carré ou d’une interaction : centrez les variables plutôt que d’en retirer une.',
                'Pour une variable qualitative à plusieurs modalités, un VIF classique se lit mal : utilisez le GVIF de car::vif.',
            ],
            'result_reading' => 'Dans le modèle mpg ~ cyl + disp + hp + wt, la cylindrée disp a un VIF de 10.37 (redondance forte) et le nombre de cylindres cyl un VIF de 6.74 ; les deux variables sont corrélées à 0.902. wt (4.85) et hp (3.41) restent sous 5. Concrètement, la variance du coefficient de disp est multipliée par environ 10 par rapport à une situation sans redondance. En retirant cyl et disp, les VIF de hp et wt tombent à 1.77. Les erreurs standard diminuent nettement : de 1.015 à 0.633 pour wt et de 0.012 à 0.009 pour hp ; les coefficients sont donc estimés plus précisément. Python et R donnent exactement les mêmes valeurs.',
            'report_sentence' => 'Le modèle complet présentait une multicolinéarité marquée (VIF de la cylindrée = 10,4 ; du nombre de cylindres = 6,7 ; corrélation entre les deux = 0,90) ; le modèle final ne conserve que le poids et la puissance (VIF = 1,77), ce qui réduit l’erreur standard du coefficient du poids de 1,02 à 0,63.',
            'common_errors' => [
                'Retirer une variable seulement parce que son VIF est élevé, sans réfléchir à son rôle dans la question posée.',
                'Calculer le VIF sans la constante en Python : variance_inflation_factor doit recevoir la matrice avec la colonne const.',
                'Croire qu’une forte corrélation entre une explicative et la variable à expliquer est de la multicolinéarité : seule la redondance entre explicatives compte.',
                'Conclure qu’une variable « n’a pas d’effet » parce que sa p-value est grande alors que son VIF est élevé.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'correlation',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-evaluer', 'etape-interpreter', 'outil-statsmodels', 'outil-car'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
VIF, modèle complet :
cyl      6.74
disp    10.37
hp       3.41
wt       4.85
Corrélation cyl / disp : 0.902
VIF, modèle réduit :
hp    1.77
wt    1.77
Erreurs standard de hp et wt :
    complet  reduit
hp    0.012   0.009
wt    1.015   0.633
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
import statsmodels.formula.api as smf
from statsmodels.stats.outliers_influence import variance_inflation_factor

# Jeu mtcars de R recopié : consommation et quatre caractéristiques du moteur.
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "cyl": [6, 6, 4, 6, 8, 6, 8, 4, 4, 6, 6, 8, 8, 8, 8, 8, 8, 4, 4, 4, 4, 8, 8, 8, 8, 4, 4, 4, 8, 6, 8, 4],
    "disp": [160, 160, 108, 258, 360, 225, 360, 146.7, 140.8, 167.6, 167.6, 275.8, 275.8, 275.8, 472, 460,
             440, 78.7, 75.7, 71.1, 120.1, 318, 304, 350, 400, 79, 120.3, 95.1, 351, 145, 301, 121],
    "hp": [110, 110, 93, 110, 175, 105, 245, 62, 95, 123, 123, 180, 180, 180, 205, 215,
           230, 66, 52, 65, 97, 150, 150, 245, 175, 66, 91, 113, 264, 175, 335, 109],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
})

def calculer_vif(formule):
    modele = smf.ols(formule, data=voitures).fit()
    X = modele.model.exog  # Matrice du modèle, colonne de constante comprise.
    noms = modele.model.exog_names
    vif = {noms[i]: variance_inflation_factor(X, i) for i in range(1, X.shape[1])}  # On saute la constante.
    return modele, pd.Series(vif).round(2)

complet, vif_complet = calculer_vif("mpg ~ cyl + disp + hp + wt")
print("VIF, modèle complet :")
print(vif_complet.to_string())
print("Corrélation cyl / disp :", round(voitures["cyl"].corr(voitures["disp"]), 3))
reduit, vif_reduit = calculer_vif("mpg ~ hp + wt")
print("VIF, modèle réduit :")
print(vif_reduit.to_string())
comparaison = pd.DataFrame({"complet": complet.bse[["hp", "wt"]], "reduit": reduit.bse[["hp", "wt"]]})
print("Erreurs standard de hp et wt :")
print(comparaison.round(3))
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Cinq colonnes de mtcars sont recopiées depuis R : la consommation et quatre caractéristiques du moteur, dont cyl et disp, très liées.', 'line_start' => 1, 'line_end' => 16],
                        ['title' => 'Écrire une fonction de calcul du VIF', 'explanation' => 'La fonction ajuste le modèle, récupère sa matrice (exog) avec la constante, puis appelle variance_inflation_factor pour chaque colonne sauf la première, qui est la constante.', 'line_start' => 18, 'line_end' => 23],
                        ['title' => 'Diagnostiquer le modèle complet', 'explanation' => 'Les VIF du modèle à quatre variables sont affichés, puis la corrélation entre cyl et disp, qui explique la redondance.', 'line_start' => 25, 'line_end' => 28],
                        ['title' => 'Tester un modèle réduit', 'explanation' => 'On retire cyl et disp et on recalcule les VIF de hp et wt.', 'line_start' => 29, 'line_end' => 31],
                        ['title' => 'Mesurer la conséquence', 'explanation' => 'bse contient les erreurs standard. Les comparer entre les deux modèles montre directement le gain de précision.', 'line_start' => 32, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'exog', 'role' => 'Premier argument de variance_inflation_factor : la matrice complète des explicatives, constante comprise.', 'effect_if_increased' => 'Sans la constante, les VIF sont faux (souvent très surestimés).', 'starting_value' => 'modele.model.exog'],
                        ['name' => 'exog_idx', 'role' => 'Deuxième argument : numéro de la colonne dont on calcule le VIF.', 'effect_if_increased' => 'Parcourir de 1 à la dernière colonne donne le VIF de chaque variable ; 0 est la constante.', 'starting_value' => 'i, de 1 à X.shape[1] - 1'],
                        ['name' => 'seuils 5 et 10', 'role' => 'Repères usuels de lecture du VIF.', 'effect_if_increased' => 'Un seuil plus strict (5) signale plus tôt les redondances.', 'starting_value' => '5 = à surveiller, 10 = forte redondance'],
                    ],
                ],
                [
                    'slug' => 'r-car',
                    'language' => 'r',
                    'libraries' => ['car'],
                    'target_versions' => ['R 4.5.2', 'car 3.1.3'],
                    'tested_versions' => ['R 4.5.2', 'car 3.1.3'],
                    'sample_output' => <<<'OUTPUT'
VIF, modèle complet :
  cyl  disp    hp    wt
 6.74 10.37  3.41  4.85
Corrélation cyl / disp : 0.902
VIF, modèle réduit :
  hp   wt
1.77 1.77
Erreurs standard de hp et wt :
   complet reduit
hp   0.012  0.009
wt   1.015  0.633
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(car))

complet <- lm(mpg ~ cyl + disp + hp + wt, data = mtcars)
cat("VIF, modèle complet :\n")
print(round(vif(complet), 2)) # VIF = 1 / (1 - R2 de la variable expliquée par les autres).
cat("Corrélation cyl / disp :", round(cor(mtcars$cyl, mtcars$disp), 3), "\n")

reduit <- lm(mpg ~ hp + wt, data = mtcars) # On retire cyl et disp, redondantes.
cat("VIF, modèle réduit :\n")
print(round(vif(reduit), 2))

erreurs <- cbind(
  complet = coef(summary(complet))[c("hp", "wt"), "Std. Error"],
  reduit = coef(summary(reduit))[c("hp", "wt"), "Std. Error"]
)
cat("Erreurs standard de hp et wt :\n")
print(round(erreurs, 3))
R,
                    'explanations' => [
                        ['title' => 'Ajuster le modèle complet', 'explanation' => 'car fournit la fonction vif, qui s’applique directement à un modèle lm.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Calculer les VIF', 'explanation' => 'vif renvoie un VIF par variable explicative ; cor mesure la corrélation entre cyl et disp pour comprendre la redondance.', 'line_start' => 4, 'line_end' => 6],
                        ['title' => 'Modèle réduit', 'explanation' => 'Sans cyl ni disp, les deux variables restantes ne sont plus que modérément liées.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Comparer les erreurs standard', 'explanation' => 'cbind place côte à côte les erreurs standard de hp et wt dans les deux modèles.', 'line_start' => 12, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'mod (argument de vif)', 'role' => 'Le modèle ajusté dont on veut les VIF.', 'effect_if_increased' => 'Avec un facteur à plusieurs modalités, vif renvoie un GVIF et sa version corrigée GVIF^(1/(2·Df)).', 'starting_value' => 'complet'],
                        ['name' => 'seuils 5 et 10', 'role' => 'Repères usuels de lecture du VIF.', 'effect_if_increased' => 'Un seuil plus strict signale plus tôt les redondances.', 'starting_value' => '5 = à surveiller, 10 = forte redondance'],
                        ['name' => 'formula du modèle réduit', 'role' => 'Choisit les variables conservées après le diagnostic.', 'effect_if_increased' => 'Garder plus de variables redondantes augmente les VIF et les erreurs standard.', 'starting_value' => 'mpg ~ hp + wt'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'selection-modele',
            'title' => 'Sélection de modèle : AIC, BIC, pas à pas et validation croisée',
            'level' => 'intermediaire',
            'summary' => 'Comparer plusieurs régressions candidates avec l’AIC, le BIC, une sélection pas à pas et une erreur de validation croisée.',
            'principle' => 'Ajouter des variables améliore toujours l’ajustement sur les données utilisées, mais pas forcément la capacité à prédire de nouvelles données : c’est le surapprentissage (overfitting). Les critères d’information pénalisent la complexité. L’AIC (critère d’Akaike) vaut -2 × log-vraisemblance + 2 × nombre de paramètres ; le BIC (critère bayésien) remplace 2 par log(n) et pénalise donc davantage les gros modèles. Pour les deux, plus petit est meilleur, et seules les différences entre modèles ajustés sur les mêmes données ont un sens. La sélection pas à pas (stepwise) ajoute ou retire une variable à la fois tant que l’AIC diminue. La validation croisée (cross-validation) mesure directement l’erreur de prédiction sur des plis laissés de côté.',
            'when_to_use' => [
                'Vous hésitez entre quelques modèles plausibles et voulez un critère objectif pour les départager.',
                'Vous voulez un modèle parcimonieux, plus facile à expliquer, sans trop perdre en qualité.',
                'Vous voulez vérifier qu’un modèle choisi par un critère prédit aussi bien de nouvelles observations.',
            ],
            'when_to_avoid' => [
                'Comparer des AIC de modèles ajustés sur des lignes différentes (valeurs manquantes) ou sur des variables à expliquer transformées différemment.',
                'Utiliser le stepwise pour conclure qu’une variable est « réellement » importante : la sélection est instable et rend les p-values finales trop optimistes.',
                'Vous avez une question causale précise : choisissez les variables selon le raisonnement, pas selon un critère automatique.',
            ],
            'result_reading' => 'Les quatre modèles sont classés de la même façon en Python et en R, mais les valeurs diffèrent d’une constante : R compte aussi la variance résiduelle comme paramètre, d’où +2 sur l’AIC (164.029 contre 166.029 pour mpg ~ wt) et +log(32) ≈ 3,466 sur le BIC. Le modèle wt + qsec + am a le plus petit AIC (152.119 en Python, 154.119 en R), le plus petit BIC (157.982 / 161.448) et la plus faible erreur de validation croisée (RMSE_CV = 2.746 mpg). Le modèle à quatre variables a un R² ajusté à peine plus élevé (0.837 contre 0.834) mais un AIC plus grand de 0,21 seulement et un BIC moins bon : la variable hp n’apporte presque rien. Une différence d’AIC inférieure à 2 signifie que deux modèles sont à peu près équivalents ; on préfère alors le plus simple. En R, step part du modèle à sept variables et retient aussi mpg ~ wt + qsec + am.',
            'report_sentence' => 'Parmi quatre modèles candidats, mpg ~ wt + qsec + am minimise l’AIC (154,1), le BIC (161,4) et l’erreur quadratique moyenne de validation croisée à 4 plis (RMSE = 2,75 mpg) ; la sélection pas à pas par AIC depuis le modèle à sept variables aboutit au même modèle.',
            'common_errors' => [
                'Comparer un AIC calculé par statsmodels à un AIC calculé par R : les constantes diffèrent, seules les différences au sein d’un même logiciel sont comparables.',
                'Présenter les p-values du modèle retenu par stepwise comme si le modèle avait été fixé à l’avance.',
                'Choisir le modèle au plus grand R² : il favorise toujours le modèle le plus gros.',
                'Évaluer le modèle final sur les données qui ont servi à le sélectionner, sans validation croisée ni jeu de test.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-evaluer', 'outil-statsmodels', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
             modele     AIC     BIC  R2_ajuste  RMSE_CV
                 wt 164.029 166.961      0.745    3.292
            wt + hp 154.652 159.050      0.815    2.893
     wt + qsec + am 152.119 157.982      0.834    2.746
wt + hp + qsec + am 152.327 159.656      0.837    2.754
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.formula.api as smf

# Jeu mtcars de R recopié : consommation, poids, puissance, temps au quart de mille (qsec), boîte (am).
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
    "hp": [110, 110, 93, 110, 175, 105, 245, 62, 95, 123, 123, 180, 180, 180, 205, 215,
           230, 66, 52, 65, 97, 150, 150, 245, 175, 66, 91, 113, 264, 175, 335, 109],
    "qsec": [16.46, 17.02, 18.61, 19.44, 17.02, 20.22, 15.84, 20, 22.9, 18.3, 18.9, 17.4, 17.6, 18, 17.98, 17.82,
             17.42, 19.47, 18.52, 19.9, 20.01, 16.87, 17.3, 15.41, 17.05, 18.9, 16.7, 16.9, 14.5, 15.5, 14.6, 18.6],
    "am": [1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 1, 1, 1, 1, 1, 1, 1],
})
candidats = ["mpg ~ wt", "mpg ~ wt + hp", "mpg ~ wt + qsec + am", "mpg ~ wt + hp + qsec + am"]
plis = np.arange(len(voitures)) % 4  # 4 plis fixes de 8 voitures (les mêmes qu'en R).

def rmse_validation_croisee(formule):
    erreurs = []
    for k in range(4):
        modele = smf.ols(formule, data=voitures[plis != k]).fit()  # Apprendre sans le pli k.
        test = voitures[plis == k]
        erreurs.append(((test["mpg"] - modele.predict(test)) ** 2).mean())
    return np.sqrt(np.mean(erreurs))

lignes = []
for formule in candidats:
    modele = smf.ols(formule, data=voitures).fit()
    lignes.append({"modele": formule[6:], "AIC": modele.aic, "BIC": modele.bic,
                   "R2_ajuste": modele.rsquared_adj, "RMSE_CV": rmse_validation_croisee(formule)})
print(pd.DataFrame(lignes).round(3).to_string(index=False))
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Les colonnes de mtcars nécessaires aux quatre modèles sont recopiées depuis R.', 'line_start' => 1, 'line_end' => 16],
                        ['title' => 'Définir les candidats et les plis', 'explanation' => 'Quatre formules sont comparées. Les plis sont fixés (ligne 1 au pli 0, ligne 2 au pli 1, etc.) pour obtenir la même validation croisée qu’en R, sans hasard.', 'line_start' => 17, 'line_end' => 18],
                        ['title' => 'Programmer la validation croisée', 'explanation' => 'Pour chaque pli, le modèle est ajusté sur les 24 autres voitures, puis l’erreur quadratique est mesurée sur les 8 voitures laissées de côté. La racine de la moyenne donne le RMSE en mpg.', 'line_start' => 20, 'line_end' => 26],
                        ['title' => 'Comparer les critères', 'explanation' => 'Chaque modèle est ajusté sur toutes les données ; aic, bic et rsquared_adj sont des attributs du résultat. statsmodels ne propose pas de sélection pas à pas : le tableau de comparaison joue ce rôle.', 'line_start' => 28, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'candidats', 'role' => 'Liste des formules comparées ; elles doivent porter sur la même variable à expliquer et les mêmes lignes.', 'effect_if_increased' => 'Comparer beaucoup de modèles augmente le risque de retenir le meilleur par chance.', 'starting_value' => 'Quelques modèles justifiés par le sujet'],
                        ['name' => 'nombre de plis (k = 4)', 'role' => 'Nombre de parts de la validation croisée (% 4 et range(4)).', 'effect_if_increased' => 'Plus de plis : chaque modèle apprend sur plus de données, mais le calcul est plus long et l’estimation plus variable.', 'starting_value' => '5 ou 10 ; 4 ici pour des plis de 8 voitures'],
                        ['name' => 'aic / bic', 'role' => 'Attributs du modèle ajusté : -2 log-vraisemblance + pénalité (2 ou log(n) par coefficient).', 'effect_if_increased' => 'Une valeur plus grande indique un modèle moins bon ; une différence < 2 est négligeable.', 'starting_value' => 'Le plus petit'],
                    ],
                ],
                [
                    'slug' => 'r-step',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
                        AIC     BIC R2_ajuste RMSE_CV
wt                  166.029 170.427     0.745   3.292
wt + hp             156.652 162.515     0.815   2.893
wt + qsec + am      154.119 161.448     0.834   2.746
wt + hp + qsec + am 154.327 163.122     0.837   2.754
Modèle retenu par step : mpg ~ wt + qsec + am
OUTPUT,
                    'code' => <<<'R'
candidats <- c("mpg ~ wt", "mpg ~ wt + hp", "mpg ~ wt + qsec + am", "mpg ~ wt + hp + qsec + am")
plis <- (seq_len(nrow(mtcars)) - 1) %% 4 # 4 plis fixes de 8 voitures (les mêmes qu'en Python).

rmse_validation_croisee <- function(formule) {
  erreurs <- sapply(0:3, function(k) {
    modele <- lm(as.formula(formule), data = mtcars[plis != k, ]) # Apprendre sans le pli k.
    test <- mtcars[plis == k, ]
    mean((test$mpg - predict(modele, newdata = test))^2)
  })
  sqrt(mean(erreurs))
}

tableau <- t(sapply(candidats, function(formule) {
  modele <- lm(as.formula(formule), data = mtcars)
  c(AIC = AIC(modele), BIC = BIC(modele), R2_ajuste = summary(modele)$adj.r.squared,
    RMSE_CV = rmse_validation_croisee(formule))
}))
rownames(tableau) <- sub("mpg ~ ", "", candidats)
print(round(tableau, 3))

# Sélection pas à pas par AIC, en partant du modèle à 7 variables.
complet <- lm(mpg ~ cyl + disp + hp + drat + wt + qsec + am, data = mtcars)
choisi <- step(complet, direction = "both", k = 2, trace = 0)
cat("Modèle retenu par step :", deparse(formula(choisi)), "\n")
R,
                    'explanations' => [
                        ['title' => 'Définir les candidats et les plis', 'explanation' => 'Les quatre formules sont gardées sous forme de texte. Les plis fixes (0, 1, 2, 3, 0, …) sont les mêmes qu’en Python.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Programmer la validation croisée', 'explanation' => 'Pour chaque pli k, lm apprend sans ce pli, predict prédit les 8 voitures mises de côté, puis on calcule l’erreur quadratique moyenne. La fonction renvoie la racine de la moyenne des 4 erreurs.', 'line_start' => 4, 'line_end' => 11],
                        ['title' => 'Tableau de comparaison', 'explanation' => 'AIC et BIC s’appliquent directement au modèle ; le tableau réunit aussi le R² ajusté et le RMSE de validation croisée.', 'line_start' => 13, 'line_end' => 19],
                        ['title' => 'Sélection pas à pas', 'explanation' => 'step part du modèle à sept variables et ajoute ou retire une variable à chaque étape tant que l’AIC diminue. deparse affiche la formule retenue sur une ligne.', 'line_start' => 21, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'direction', 'role' => 'Sens de la recherche de step : "backward" (retirer), "forward" (ajouter) ou "both" (les deux).', 'effect_if_increased' => '"both" explore plus de modèles que "backward" et peut réintégrer une variable retirée.', 'starting_value' => '"both"'],
                        ['name' => 'k', 'role' => 'Pénalité par paramètre utilisée par step : 2 correspond à l’AIC.', 'effect_if_increased' => 'k = log(n) (≈ 3,47 ici) correspond au BIC et retient des modèles plus petits.', 'starting_value' => '2'],
                        ['name' => 'trace', 'role' => 'Affichage des étapes intermédiaires de step.', 'effect_if_increased' => '1 imprime chaque étape, utile pour comprendre la recherche mais long.', 'starting_value' => '0'],
                        ['name' => 'nombre de plis (k = 4)', 'role' => 'Nombre de parts de la validation croisée (%% 4 et 0:3).', 'effect_if_increased' => 'Plus de plis : apprentissage sur plus de données, calcul plus long.', 'starting_value' => '5 ou 10 ; 4 ici pour des plis de 8 voitures'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'regression-regularisee',
            'title' => 'Régression régularisée : Ridge, Lasso et Elastic Net',
            'level' => 'intermediaire',
            'summary' => 'Stabiliser une régression aux variables nombreuses ou corrélées en pénalisant la taille des coefficients, avec une pénalité choisie par validation croisée.',
            'principle' => 'Une régression régularisée minimise l’erreur quadratique plus une pénalité sur la taille des coefficients. Ridge pénalise la somme des carrés des coefficients (pénalité L2) : tous sont rétrécis vers 0, et le poids est partagé entre variables corrélées. Lasso pénalise la somme de leurs valeurs absolues (pénalité L1) : certains coefficients deviennent exactement nuls, ce qui sélectionne des variables. Elastic Net mélange les deux. La force de la pénalité (lambda en R, alpha en scikit-learn) se choisit par validation croisée : on garde la valeur qui donne la plus petite erreur sur les plis laissés de côté. Les variables doivent être standardisées, sinon la pénalité dépend de leurs unités. On accepte un léger biais en échange d’une variance plus faible.',
            'when_to_use' => [
                'Les explicatives sont nombreuses ou fortement corrélées (VIF élevés) et la régression ordinaire est instable.',
                'Vous cherchez avant tout à bien prédire et acceptez des coefficients légèrement biaisés.',
                'Vous voulez une sélection automatique de variables (Lasso) qui reste plus stable qu’un stepwise.',
            ],
            'when_to_avoid' => [
                'Vous avez besoin de p-values et d’intervalles de confiance classiques : la régularisation ne les fournit pas directement.',
                'Les variables n’ont pas été standardisées alors qu’elles ont des unités différentes.',
                'Vous avez peu de variables, peu corrélées : une régression ordinaire est plus simple et tout aussi bonne.',
            ],
            'result_reading' => 'Les coefficients sont standardisés (variables et cible centrées-réduites) : ils se lisent en écarts-types de mpg par écart-type de la variable, et peuvent donc être comparés entre eux. La validation croisée à 4 plis choisit lambda = 0.1259 pour Ridge et 0.0794 pour Lasso et Elastic Net. Le Lasso met disp et qsec exactement à 0 et garde drat presque nul (0.014) : il retient surtout le poids (wt = -0.464), le nombre de cylindres (-0.259) et la puissance (-0.169). Ridge garde les six variables mais les rétrécit, et partage le poids entre variables corrélées : disp n’a plus que -0.050 et wt -0.401. Elastic Net est intermédiaire : disp nul, qsec faible (0.016). Python et R donnent les mêmes pénalités et les mêmes coefficients, parce que les données, la grille et les plis sont identiques.',
            'report_sentence' => 'Une régression Lasso (variables standardisées, pénalité choisie par validation croisée à 4 plis : lambda = 0,079) conserve quatre des six variables ; le poids a l’effet standardisé le plus fort (-0,46 écart-type de consommation par écart-type de poids), devant le nombre de cylindres (-0,26) et la puissance (-0,17), tandis que la cylindrée et le temps au quart de mille sont exclus.',
            'common_errors' => [
                'Oublier de standardiser les variables avant la pénalisation.',
                'Interpréter un coefficient mis à 0 par le Lasso comme la preuve que la variable n’a aucun lien avec la cible : parmi des variables corrélées, le Lasso en garde une un peu au hasard.',
                'Confondre les noms : alpha de scikit-learn est la force de pénalité (lambda de glmnet), alors que alpha de glmnet est le mélange L1/L2 (l1_ratio de scikit-learn).',
                'Choisir la pénalité sur le jeu de test final, au lieu d’une validation croisée sur l’entraînement.',
                'Comparer des lambdas entre logiciels sans vérifier leur échelle : pour Ridge, alpha de scikit-learn vaut n × lambda de glmnet.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'feature-importance',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-glmnet'],
            'variants' => [
                [
                    'slug' => 'python-scikit-learn',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scikit-learn'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                    'sample_output' => <<<'OUTPUT'
Pénalité choisie (échelle glmnet) : ridge 0.1259 | lasso 0.0794 | elastic net 0.0794
      ridge  lasso  elastic_net
cyl  -0.187 -0.259       -0.228
disp -0.050  0.000        0.000
hp   -0.196 -0.169       -0.202
drat  0.120  0.014        0.069
wt   -0.401 -0.464       -0.447
qsec  0.059  0.000        0.016
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import ElasticNetCV, LassoCV, RidgeCV
from sklearn.model_selection import PredefinedSplit
from sklearn.preprocessing import StandardScaler

# Jeu mtcars de R recopié : consommation et six caractéristiques, dont plusieurs très corrélées.
voitures = pd.DataFrame({
    "mpg": [21, 21, 22.8, 21.4, 18.7, 18.1, 14.3, 24.4, 22.8, 19.2, 17.8, 16.4, 17.3, 15.2, 10.4, 10.4,
            14.7, 32.4, 30.4, 33.9, 21.5, 15.5, 15.2, 13.3, 19.2, 27.3, 26, 30.4, 15.8, 19.7, 15, 21.4],
    "cyl": [6, 6, 4, 6, 8, 6, 8, 4, 4, 6, 6, 8, 8, 8, 8, 8, 8, 4, 4, 4, 4, 8, 8, 8, 8, 4, 4, 4, 8, 6, 8, 4],
    "disp": [160, 160, 108, 258, 360, 225, 360, 146.7, 140.8, 167.6, 167.6, 275.8, 275.8, 275.8, 472, 460,
             440, 78.7, 75.7, 71.1, 120.1, 318, 304, 350, 400, 79, 120.3, 95.1, 351, 145, 301, 121],
    "hp": [110, 110, 93, 110, 175, 105, 245, 62, 95, 123, 123, 180, 180, 180, 205, 215,
           230, 66, 52, 65, 97, 150, 150, 245, 175, 66, 91, 113, 264, 175, 335, 109],
    "drat": [3.9, 3.9, 3.85, 3.08, 3.15, 2.76, 3.21, 3.69, 3.92, 3.92, 3.92, 3.07, 3.07, 3.07, 2.93, 3,
             3.23, 4.08, 4.93, 4.22, 3.7, 2.76, 3.15, 3.73, 3.08, 4.08, 4.43, 3.77, 4.22, 3.62, 3.54, 4.11],
    "wt": [2.62, 2.875, 2.32, 3.215, 3.44, 3.46, 3.57, 3.19, 3.15, 3.44, 3.44, 4.07, 3.73, 3.78, 5.25, 5.424,
           5.345, 2.2, 1.615, 1.835, 2.465, 3.52, 3.435, 3.84, 3.845, 1.935, 2.14, 1.513, 3.17, 2.77, 3.57, 2.78],
    "qsec": [16.46, 17.02, 18.61, 19.44, 17.02, 20.22, 15.84, 20, 22.9, 18.3, 18.9, 17.4, 17.6, 18, 17.98, 17.82,
             17.42, 19.47, 18.52, 19.9, 20.01, 16.87, 17.3, 15.41, 17.05, 18.9, 16.7, 16.9, 14.5, 15.5, 14.6, 18.6],
})
X = StandardScaler().fit_transform(voitures.drop(columns="mpg"))  # Variables centrées-réduites.
y = StandardScaler().fit_transform(voitures[["mpg"]]).ravel()  # Cible réduite : comparaison avec glmnet.
plis = PredefinedSplit(np.arange(32) % 4)  # 4 plis fixes de 8 voitures, les mêmes qu'en R.
grille = np.logspace(0, -3, 31)  # 31 forces de pénalité, de 1 à 0,001.

ridge = RidgeCV(alphas=32 * grille, cv=plis, scoring="neg_mean_squared_error").fit(X, y)
lasso = LassoCV(alphas=grille, cv=plis, tol=1e-10, max_iter=100000).fit(X, y)
enet = ElasticNetCV(alphas=grille, l1_ratio=0.5, cv=plis, tol=1e-10, max_iter=100000).fit(X, y)
print("Pénalité choisie (échelle glmnet) : ridge", round(ridge.alpha_ / 32, 4),
      "| lasso", round(lasso.alpha_, 4), "| elastic net", round(enet.alpha_, 4))
coefficients = pd.DataFrame({"ridge": ridge.coef_, "lasso": lasso.coef_, "elastic_net": enet.coef_},
                            index=voitures.columns[1:])
print(coefficients.round(3) + 0.0)  # + 0.0 efface les « -0.0 ».
PY,
                    'explanations' => [
                        ['title' => 'Recopier les données', 'explanation' => 'Le jeu diabetes de scikit-learn n’existe pas en R : on utilise donc mtcars dans les deux langages. Sept colonnes sont recopiées, dont cyl, disp, hp et wt, très corrélées.', 'line_start' => 1, 'line_end' => 22],
                        ['title' => 'Standardiser', 'explanation' => 'StandardScaler centre et réduit chaque variable. La cible est aussi réduite : les coefficients deviennent comparables entre variables et identiques à ceux de glmnet.', 'line_start' => 23, 'line_end' => 24],
                        ['title' => 'Fixer les plis et la grille', 'explanation' => 'PredefinedSplit impose 4 plis de 8 voitures, les mêmes qu’en R. logspace crée 31 valeurs de pénalité régulièrement espacées en échelle logarithmique.', 'line_start' => 25, 'line_end' => 26],
                        ['title' => 'Ajuster les trois modèles', 'explanation' => 'Chaque objet ...CV teste toutes les pénalités de la grille par validation croisée, retient la meilleure puis réajuste le modèle sur toutes les données. Pour Ridge, scikit-learn n’utilise pas la même échelle que glmnet : on multiplie la grille par n = 32.', 'line_start' => 28, 'line_end' => 30],
                        ['title' => 'Lire les pénalités et coefficients', 'explanation' => 'alpha_ contient la pénalité retenue (ramenée à l’échelle de glmnet pour Ridge) ; coef_ contient les coefficients standardisés. Ajouter 0.0 transforme les « -0.0 » en « 0.0 ».', 'line_start' => 31, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'alphas', 'role' => 'Grille des forces de pénalité testées (appelées lambda dans glmnet).', 'effect_if_increased' => 'Une pénalité plus forte rétrécit davantage les coefficients ; trop forte, elle les annule tous.', 'starting_value' => 'np.logspace(0, -3, 31), ou laisser scikit-learn choisir la grille'],
                        ['name' => 'l1_ratio', 'role' => 'Part de pénalité L1 dans Elastic Net : 1 donne le Lasso, 0 donne Ridge.', 'effect_if_increased' => 'Plus proche de 1, plus de coefficients exactement nuls.', 'starting_value' => '0.5'],
                        ['name' => 'cv', 'role' => 'Schéma de validation croisée : un entier (nombre de plis) ou un découpage fourni.', 'effect_if_increased' => 'Plus de plis : estimation plus fine de l’erreur mais calcul plus long.', 'starting_value' => '5 ; ici PredefinedSplit pour reproduire R'],
                        ['name' => 'scoring', 'role' => 'Critère de RidgeCV quand cv est fourni ; "neg_mean_squared_error" utilise l’erreur quadratique comme glmnet (sinon le R²).', 'effect_if_increased' => 'Un autre critère peut choisir une autre pénalité.', 'starting_value' => '"neg_mean_squared_error"'],
                        ['name' => 'tol / max_iter', 'role' => 'Précision et nombre maximal d’itérations de l’algorithme de descente par coordonnées du Lasso et d’Elastic Net.', 'effect_if_increased' => 'Une tolérance plus petite donne des coefficients plus précis, au prix d’un calcul plus long.', 'starting_value' => '1e-4 et 1000 par défaut ; 1e-10 et 100000 ici pour égaler glmnet'],
                    ],
                ],
                [
                    'slug' => 'r-glmnet',
                    'language' => 'r',
                    'libraries' => ['glmnet'],
                    'target_versions' => ['R 4.5.2', 'glmnet 4.1-10'],
                    'tested_versions' => ['R 4.5.2', 'glmnet 4.1-10'],
                    'sample_output' => <<<'OUTPUT'
Pénalité choisie : ridge 0.1259 | lasso 0.0794 | elastic net 0.0794
      ridge  lasso elastic_net
cyl  -0.187 -0.259      -0.228
disp -0.050  0.000       0.000
hp   -0.196 -0.169      -0.202
drat  0.120  0.014       0.069
wt   -0.401 -0.464      -0.447
qsec  0.059  0.000       0.016
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(glmnet))

reduire <- function(v) (v - mean(v)) / sqrt(mean((v - mean(v))^2)) # Comme StandardScaler.
X <- apply(as.matrix(mtcars[, c("cyl", "disp", "hp", "drat", "wt", "qsec")]), 2, reduire)
y <- reduire(mtcars$mpg) # Cible réduite : comparaison avec scikit-learn.
plis <- rep(1:4, length.out = nrow(X)) # 4 plis fixes de 8 voitures, les mêmes qu'en Python.
grille <- 10^seq(0, -3, length.out = 31) # 31 forces de pénalité, de 1 à 0,001.

ajuster <- function(a) {
  cv.glmnet(X, y, alpha = a, lambda = grille, foldid = plis, standardize = FALSE,
            type.measure = "mse", thresh = 1e-12)
}
ridge <- ajuster(0) # alpha = 0 : pénalité L2 seule.
lasso <- ajuster(1) # alpha = 1 : pénalité L1 seule.
enet <- ajuster(0.5) # Mélange des deux.

cat("Pénalité choisie : ridge", round(ridge$lambda.min, 4), "| lasso", round(lasso$lambda.min, 4),
    "| elastic net", round(enet$lambda.min, 4), "\n")
coefficients <- sapply(list(ridge = ridge, lasso = lasso, elastic_net = enet),
                       function(m) as.vector(coef(m, s = "lambda.min"))[-1]) # Sans la constante.
rownames(coefficients) <- colnames(X)
print(round(coefficients, 3))
R,
                    'explanations' => [
                        ['title' => 'Préparer une matrice standardisée', 'explanation' => 'glmnet attend une matrice numérique. reduire centre et divise par l’écart-type calculé avec n (comme StandardScaler, alors que scale utilise n - 1). La cible est aussi réduite.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Fixer les plis et la grille', 'explanation' => 'foldid attribue chaque voiture à l’un des 4 plis, dans le même ordre qu’en Python ; la grille contient 31 valeurs de lambda de 1 à 0,001.', 'line_start' => 6, 'line_end' => 7],
                        ['title' => 'Ajuster les trois modèles', 'explanation' => 'cv.glmnet ajuste le modèle pour toutes les valeurs de lambda et mesure l’erreur de validation croisée. Seul alpha change : 0 pour Ridge, 1 pour Lasso, 0.5 pour Elastic Net.', 'line_start' => 9, 'line_end' => 15],
                        ['title' => 'Lire pénalités et coefficients', 'explanation' => 'lambda.min est la pénalité qui minimise l’erreur de validation croisée. coef avec s = "lambda.min" renvoie les coefficients correspondants ; on retire la constante.', 'line_start' => 17, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'alpha', 'role' => 'Mélange des pénalités dans glmnet : 0 = Ridge, 1 = Lasso, entre les deux = Elastic Net (l1_ratio de scikit-learn).', 'effect_if_increased' => 'Plus proche de 1, plus de coefficients exactement nuls.', 'starting_value' => '1 (Lasso) ou 0.5'],
                        ['name' => 'lambda', 'role' => 'Grille des forces de pénalité (alpha de scikit-learn).', 'effect_if_increased' => 'Un lambda plus grand rétrécit davantage les coefficients.', 'starting_value' => 'Grille automatique de glmnet, ou une grille fournie'],
                        ['name' => 'foldid', 'role' => 'Numéro de pli de chaque observation, pour une validation croisée reproductible.', 'effect_if_increased' => 'Sans foldid, les plis sont tirés au hasard (utilisez alors set.seed).', 'starting_value' => 'rep(1:4, length.out = n) ici'],
                        ['name' => 'standardize', 'role' => 'Standardisation interne des variables par glmnet.', 'effect_if_increased' => 'TRUE (par défaut) standardise et renvoie des coefficients dans les unités d’origine ; FALSE ici car X est déjà standardisée.', 'starting_value' => 'TRUE si X n’est pas standardisée'],
                        ['name' => 'type.measure', 'role' => 'Mesure d’erreur de la validation croisée.', 'effect_if_increased' => '"mae" donne moins de poids aux grosses erreurs que "mse".', 'starting_value' => '"mse"'],
                        ['name' => 'thresh / s', 'role' => 'thresh est la tolérance de convergence ; s choisit la pénalité utilisée par coef ("lambda.min" ou "lambda.1se").', 'effect_if_increased' => '"lambda.1se" retient une pénalité plus forte, donc un modèle plus simple.', 'starting_value' => '1e-7 par défaut (1e-12 ici) ; "lambda.min"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'glm-poisson',
            'title' => 'GLM pour données de comptage : Poisson et binomiale négative',
            'level' => 'avance',
            'summary' => 'Modéliser un nombre d’événements avec une régression de Poisson, détecter la surdispersion et passer à la binomiale négative.',
            'principle' => 'Un modèle linéaire généralisé (GLM, generalized linear model) relie les explicatives à la moyenne de la variable à expliquer par une fonction de lien, avec une loi adaptée à la nature des données. Pour un comptage (nombre de casses, de visites, d’accidents), on utilise la loi de Poisson et le lien logarithme : log(moyenne) = a + b1 × x1 + … ; exp(b) se lit alors comme un rapport de taux (rate ratio). La loi de Poisson suppose que la variance est égale à la moyenne. Si la variance est nettement plus grande (surdispersion), les erreurs standard sont sous-estimées et les p-values trop optimistes. On le repère avec le rapport de dispersion (khi-deux de Pearson ou déviance divisés par les degrés de liberté), qui devrait être proche de 1. La binomiale négative ajoute un paramètre de dispersion theta et corrige ce problème.',
            'when_to_use' => [
                'La variable à expliquer est un nombre entier positif d’événements, souvent petit, et non une mesure continue.',
                'Vous voulez exprimer les effets en pourcentage de hausse ou de baisse du nombre attendu d’événements.',
                'Vous devez vérifier et corriger une surdispersion avant de conclure sur les effets.',
            ],
            'when_to_avoid' => [
                'Les comptages contiennent beaucoup plus de zéros que prévu : envisagez un modèle à inflation de zéros.',
                'Les durées d’observation diffèrent entre individus et vous oubliez d’ajouter un offset (log de la durée d’exposition).',
                'Les observations sont regroupées (mêmes machines, mêmes patients) sans en tenir compte : il faut un modèle mixte.',
            ],
            'result_reading' => 'Avec Poisson, exp(coef) se lit comme un facteur multiplicatif. La laine B a 0.814 fois plus de casses que la laine A, soit environ 18,6 % de moins ; une tension moyenne (M) multiplie les casses par 0.725 (-27,5 %) et une tension haute (H) par 0.595 (-40,5 %), par rapport à une tension basse. La constante 40.124 est le nombre moyen de casses attendu pour la laine A en tension basse. Mais la déviance résiduelle (210.39 pour 50 ddl) et le rapport de dispersion de 4.262 montrent une forte surdispersion : la variance est environ quatre fois trop grande pour une loi de Poisson, et les p-values affichées 0 sont trop optimistes. La binomiale négative estime theta = 9.944 et donne des coefficients proches (-0.186 pour la laine B), mais l’effet de la laine n’est plus significatif (p = 0.066 en Python, 0.065 en R), alors que les tensions M (p = 0.014) et H (p < 0,001) le restent. L’AIC chute de 493.1 à 408.8 : la binomiale négative décrit beaucoup mieux les données. Les coefficients sont identiques dans les deux langages ; la petite différence de p-value vient de R, qui calcule les erreurs standard en considérant theta comme connu.',
            'report_sentence' => 'Le modèle de Poisson présentant une forte surdispersion (khi-deux de Pearson / ddl = 4,26), une régression binomiale négative a été retenue (theta = 9,94 ; AIC = 408,8 contre 493,1) : une tension haute réduit le nombre attendu de casses de 40 % par rapport à une tension basse (rapport de taux = exp(-0,511) = 0,60, p < 0,001), tandis que l’effet du type de laine n’est pas significatif (p = 0,07).',
            'common_errors' => [
                'Ajuster une régression linéaire ordinaire sur des comptages : elle peut prédire des valeurs négatives et suppose une variance constante.',
                'Ignorer la surdispersion et rapporter les p-values du modèle de Poisson.',
                'Lire un coefficient brut comme un nombre de casses en plus ou en moins : il faut prendre exp(coef) pour obtenir un rapport de taux.',
                'Confondre corrélation et causalité : ici les métiers n’ont pas été tirés au hasard entre laines, seules des associations sont mesurées.',
                'Oublier l’offset lorsque les comptages portent sur des durées ou des populations de tailles différentes.',
            ],
            'program_part' => 'Partie 7 — Modèles de régression et économétrie',
            'visualization' => 'linear-regression',
            'taxonomies' => ['domaine-regression', 'objectif-regression', 'etape-entrainer', 'etape-interpreter', 'outil-statsmodels', 'outil-r-base', 'outil-mass'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
Poisson : coefficients et rapports de taux exp(coef)
               coef  p_valeur  exp_coef
Intercept     3.692       0.0    40.124
wool[T.B]    -0.206       0.0     0.814
tension[T.M] -0.321       0.0     0.725
tension[T.H] -0.518       0.0     0.595
Déviance résiduelle : 210.39 pour 50 ddl
Dispersion (Pearson / ddl) : 4.262
Binomiale négative : coefficients
               coef  p_valeur
Intercept     3.673     0.000
wool[T.B]    -0.186     0.066
tension[T.M] -0.299     0.014
tension[T.H] -0.511     0.000
theta = 1 / alpha : 9.944
AIC Poisson : 493.1 | AIC binomiale négative : 408.8
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import statsmodels.api as sm
import statsmodels.formula.api as smf

# Jeu warpbreaks de R recopié : nombre de casses par métier à tisser (54 lignes).
casses = [26, 30, 54, 25, 70, 52, 51, 26, 67, 18, 21, 29, 17, 12, 18, 35, 30, 36, 36, 21, 24, 18, 10, 43, 28, 15, 26,
          27, 14, 29, 19, 29, 31, 41, 20, 44, 42, 26, 19, 16, 39, 28, 21, 39, 29, 20, 21, 24, 17, 13, 15, 15, 16, 28]
tissage = pd.DataFrame({
    "breaks": casses,
    "wool": pd.Categorical(["A"] * 27 + ["B"] * 27),  # Type de laine.
    "tension": pd.Categorical((["L"] * 9 + ["M"] * 9 + ["H"] * 9) * 2, categories=["L", "M", "H"]),
})

poisson = smf.glm("breaks ~ wool + tension", data=tissage, family=sm.families.Poisson()).fit()
print("Poisson : coefficients et rapports de taux exp(coef)")
print(pd.DataFrame({"coef": poisson.params, "p_valeur": poisson.pvalues,
                    "exp_coef": np.exp(poisson.params)}).round(3))
ratio = poisson.pearson_chi2 / poisson.df_resid  # Proche de 1 si la variance égale la moyenne.
print("Déviance résiduelle :", round(poisson.deviance, 2), "pour", int(poisson.df_resid), "ddl")
print("Dispersion (Pearson / ddl) :", round(ratio, 3))

binom_neg = smf.negativebinomial("breaks ~ wool + tension", data=tissage).fit(disp=0, maxiter=200)
print("Binomiale négative : coefficients")
print(pd.DataFrame({"coef": binom_neg.params.iloc[:-1], "p_valeur": binom_neg.pvalues.iloc[:-1]}).round(3))
print("theta = 1 / alpha :", round(1 / binom_neg.params["alpha"], 3))
print("AIC Poisson :", round(poisson.aic, 1), "| AIC binomiale négative :", round(binom_neg.aic, 1))
PY,
                    'explanations' => [
                        ['title' => 'Recopier warpbreaks', 'explanation' => 'Les 54 comptages sont recopiés depuis R. Les 27 premiers concernent la laine A ; dans chaque laine, 9 métiers par tension L, M puis H. categories fixe L comme référence.', 'line_start' => 1, 'line_end' => 13],
                        ['title' => 'Ajuster le modèle de Poisson', 'explanation' => 'smf.glm ajuste un GLM ; la famille Poisson utilise par défaut le lien logarithme. Le tableau affiche les coefficients, leurs p-values et exp(coef), les rapports de taux.', 'line_start' => 15, 'line_end' => 18],
                        ['title' => 'Mesurer la surdispersion', 'explanation' => 'pearson_chi2 divisé par les degrés de liberté résiduels doit être proche de 1 pour une loi de Poisson. La déviance résiduelle donne une indication semblable.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Ajuster une binomiale négative', 'explanation' => 'smf.negativebinomial estime en même temps les coefficients et alpha, le paramètre de dispersion (theta = 1 / alpha dans R). La dernière ligne des paramètres est alpha : iloc[:-1] l’écarte du tableau.', 'line_start' => 23, 'line_end' => 26],
                        ['title' => 'Comparer les deux modèles', 'explanation' => 'L’AIC permet de comparer les deux lois sur les mêmes données : plus petit est meilleur.', 'line_start' => 27, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'family', 'role' => 'Loi de la variable à expliquer ; sm.families.Poisson() pour des comptages, avec lien log par défaut.', 'effect_if_increased' => 'Une autre famille (Gaussian, Binomial) définit un autre modèle.', 'starting_value' => 'sm.families.Poisson()'],
                        ['name' => 'formula', 'role' => 'Variable de comptage à gauche, facteurs à droite ; les catégories sont codées par rapport à leur référence.', 'effect_if_increased' => 'Ajouter wool:tension testerait si l’effet de la tension dépend de la laine.', 'starting_value' => '"breaks ~ wool + tension"'],
                        ['name' => 'maxiter', 'role' => 'Nombre maximal d’itérations de l’optimiseur de la binomiale négative.', 'effect_if_increased' => 'Laisse plus de temps pour converger, sans changer le modèle.', 'starting_value' => '200'],
                        ['name' => 'disp', 'role' => 'Affichage des messages de l’optimiseur.', 'effect_if_increased' => '1 affiche la progression ; 0 garde une sortie propre.', 'starting_value' => '0'],
                    ],
                ],
                [
                    'slug' => 'r-glm-mass',
                    'language' => 'r',
                    'libraries' => ['MASS', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'tested_versions' => ['R 4.5.2', 'MASS 7.3-65'],
                    'sample_output' => <<<'OUTPUT'
Poisson : coefficients et rapports de taux exp(coef)
              coef p_valeur exp_coef
(Intercept)  3.692        0   40.124
woolB       -0.206        0    0.814
tensionM    -0.321        0    0.725
tensionH    -0.518        0    0.595
Déviance résiduelle : 210.39 pour 50 ddl
Dispersion (Pearson / ddl) : 4.262
Binomiale négative : coefficients
              coef p_valeur
(Intercept)  3.673    0.000
woolB       -0.186    0.065
tensionM    -0.299    0.014
tensionH    -0.511    0.000
theta : 9.944
AIC Poisson : 493.1 | AIC binomiale négative : 408.8
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(MASS))

# warpbreaks : nombre de casses (breaks) selon la laine (wool) et la tension (L, M, H).
poisson <- glm(breaks ~ wool + tension, data = warpbreaks, family = poisson(link = "log"))
cat("Poisson : coefficients et rapports de taux exp(coef)\n")
tableau <- coef(summary(poisson))
print(round(cbind(coef = tableau[, 1], p_valeur = tableau[, 4], exp_coef = exp(tableau[, 1])), 3))
ratio <- sum(residuals(poisson, type = "pearson")^2) / df.residual(poisson) # Proche de 1 attendu.
cat("Déviance résiduelle :", round(deviance(poisson), 2), "pour", df.residual(poisson), "ddl\n")
cat("Dispersion (Pearson / ddl) :", round(ratio, 3), "\n")

binom_neg <- glm.nb(breaks ~ wool + tension, data = warpbreaks) # Ajoute un paramètre de dispersion theta.
cat("Binomiale négative : coefficients\n")
tableau_nb <- coef(summary(binom_neg))
print(round(cbind(coef = tableau_nb[, 1], p_valeur = tableau_nb[, 4]), 3))
cat("theta :", round(binom_neg$theta, 3), "\n")
cat("AIC Poisson :", round(AIC(poisson), 1), "| AIC binomiale négative :", round(AIC(binom_neg), 1), "\n")
R,
                    'explanations' => [
                        ['title' => 'Ajuster le modèle de Poisson', 'explanation' => 'warpbreaks est intégré à R. glm avec la famille poisson et le lien log modélise le logarithme du nombre moyen de casses.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Lire coefficients et rapports de taux', 'explanation' => 'Le tableau réunit l’estimation, la p-value et exp(coef), le facteur multiplicatif du nombre de casses attendu.', 'line_start' => 5, 'line_end' => 7],
                        ['title' => 'Contrôler la surdispersion', 'explanation' => 'La somme des résidus de Pearson au carré divisée par les degrés de liberté résiduels doit être proche de 1. deviance donne la déviance résiduelle.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Passer à la binomiale négative', 'explanation' => 'glm.nb, du package MASS, estime un paramètre theta en plus : plus theta est petit, plus la surdispersion est forte.', 'line_start' => 12, 'line_end' => 16],
                        ['title' => 'Comparer avec l’AIC', 'explanation' => 'Les deux modèles portent sur les mêmes données : l’AIC le plus faible indique le meilleur compromis.', 'line_start' => 17, 'line_end' => 17],
                    ],
                    'parameters' => [
                        ['name' => 'family', 'role' => 'Loi et lien du GLM ; poisson(link = "log") pour des comptages.', 'effect_if_increased' => 'quasipoisson garderait les coefficients mais gonflerait les erreurs standard pour la surdispersion.', 'starting_value' => 'poisson(link = "log")'],
                        ['name' => 'type', 'role' => 'Type de résidus demandé à residuals ; "pearson" divise l’écart par l’écart-type attendu.', 'effect_if_increased' => '"deviance" donne des résidus de déviance, une autre mesure de l’écart.', 'starting_value' => '"pearson"'],
                        ['name' => 'formula (glm.nb)', 'role' => 'Même formule que pour Poisson, pour comparer les deux lois sur les mêmes termes.', 'effect_if_increased' => 'Ajouter des termes peut réduire une partie de la surdispersion.', 'starting_value' => 'breaks ~ wool + tension'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['regression-lineaire-simple', 'regression-lineaire-multiple', 'suivante'],
        ['regression-lineaire-simple', 'correlation', 'precedente'],
        ['regression-lineaire-multiple', 'regression-lineaire-simple', 'precedente'],
        ['regression-lineaire-multiple', 'diagnostic-regression', 'suivante'],
        ['diagnostic-regression', 'regression-lineaire-multiple', 'precedente'],
        ['diagnostic-regression', 'multicolinearite', 'suivante'],
        ['multicolinearite', 'diagnostic-regression', 'precedente'],
        ['multicolinearite', 'selection-modele', 'suivante'],
        ['multicolinearite', 'regression-regularisee', 'alternative'],
        ['selection-modele', 'validation-croisee', 'suivante'],
        ['selection-modele', 'regression-regularisee', 'alternative'],
        ['regression-regularisee', 'multicolinearite', 'precedente'],
        ['regression-regularisee', 'validation-croisee', 'suivante'],
        ['regression-regularisee', 'selection-modele', 'alternative'],
        ['glm-poisson', 'regression-lineaire-multiple', 'precedente'],
        ['glm-poisson', 'regression-logistique', 'alternative'],
    ],
];
