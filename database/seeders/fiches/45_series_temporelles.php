<?php

// Lot 45 : Partie 8, séries temporelles (dates, décomposition, stationnarité, ACF, lissage, SARIMA, évaluation).

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'manipuler-dates-series',
            'title' => 'Manipuler des dates et des séries temporelles',
            'level' => 'debutant',
            'summary' => 'Transformer une colonne de dates en index temporel, extraire l’année et le mois, décaler, calculer variations, moyennes glissantes et moyennes annuelles.',
            'principle' => 'Une série temporelle est une suite de mesures ordonnées dans le temps, prises à intervalle régulier : ici, le nombre de passagers aériens de chaque mois. Un fichier CSV ne connaît pas les dates : la colonne mois est lue comme du texte, qu’il faut convertir en vraie date. Une fois les dates placées en index (pandas) ou la série déclarée avec ts (R), le logiciel sait que les valeurs se suivent de mois en mois et que 12 mois font une année. On peut alors décaler la série (lag, retard : la valeur d’il y a 1 ou 12 mois), calculer une variation en pourcentage, lisser avec une moyenne glissante (rolling window, fenêtre mobile) et changer de fréquence (resampling, rééchantillonnage), par exemple passer des mois aux années. Ces opérations servent de base à toutes les fiches suivantes : décomposition, tests et modèles de prévision.',
            'when_to_use' => [
                'Vos données contiennent une colonne de dates ou de périodes et vous voulez les analyser dans l’ordre du temps.',
                'Vous devez construire des variables de retard (valeur du mois précédent, même mois l’an passé) pour un modèle.',
                'Vous voulez résumer une série à une fréquence plus grossière (moyennes annuelles) ou la lisser pour voir sa tendance.',
            ],
            'when_to_avoid' => [
                'Les lignes ne sont pas ordonnées dans le temps (répondants d’un sondage) : un décalage n’aurait aucun sens.',
                'Les dates sont irrégulières ou ont des trous : régularisez d’abord la fréquence (asfreq, ajout des mois manquants) avant de décaler.',
                'Plusieurs séries sont empilées dans la même colonne (plusieurs magasins) : décalez à l’intérieur de chaque groupe, sinon la valeur d’un magasin passe dans un autre.',
            ],
            'result_reading' => 'Le premier bloc montre que la colonne mois est lue comme du texte (str en Python, chr en R) : sans conversion, aucun calcul de date n’est possible. Après conversion, la série couvre 144 mois, du 1er janvier 1949 au 1er décembre 1960 (chaque mois est daté de son premier jour). Dans le tableau de janvier à avril 1950, lag_1 recopie la valeur du mois précédent : en janvier 1950, 115 milliers de passagers contre 118 en décembre 1949, soit une variation (var_pct) de -2.5 %. En mars, la hausse est de 11.9 %, mais elle est surtout saisonnière. lag_12 donne le même mois un an plus tôt (112 en janvier 1949) : comparer 115 à 112 évite d’être trompé par la saison. moy_12 est la moyenne des 12 derniers mois (126.9 en janvier 1950) : elle efface la saisonnalité et montre le niveau, qui monte doucement. Les moyennes annuelles passent de 126.7 milliers en 1949 à 197.0 en 1952, et la moyenne de 1960 vaut 3.76 fois celle de 1949. Python et R donnent les mêmes chiffres.',
            'report_sentence' => null,
            'common_errors' => [
                'Oublier de convertir la colonne de dates : le tri se fait alors comme sur du texte et les fonctions temporelles échouent.',
                'Décaler une série qui a des mois manquants : shift(1) prend la ligne précédente, qui n’est pas forcément le mois précédent.',
                'Juger une évolution en comparant au mois précédent alors que la saisonnalité domine : comparez au même mois de l’année précédente (lag 12).',
                'Utiliser une moyenne glissante centrée comme variable d’un modèle de prévision : elle contient des valeurs futures (fuite de données).',
                'Confondre les fréquences « MS » (début de mois) et « ME » (fin de mois) de pandas, ce qui décale les dates lors d’une jointure.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-manipuler', 'etape-preparer', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-pandas',
                    'language' => 'python',
                    'libraries' => ['pandas'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
mois           str
passagers    int64
dtype: object
Période : 1949-01-01 à 1960-12-01 | 144 mois
            passagers  annee  num_mois  lag_1  var_pct  lag_12  moy_12
mois
1950-01-01        115   1950         1  118.0     -2.5   112.0   126.9
1950-02-01        126   1950         2  115.0      9.6   118.0   127.6
1950-03-01        141   1950         3  126.0     11.9   132.0   128.3
1950-04-01        135   1950         4  141.0     -4.3   129.0   128.8
mois
1949    126.7
1950    139.7
1951    170.2
1952    197.0
Name: passagers, dtype: float64
Croissance 1949 à 1960 : 3.76 fois
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd

donnees = pd.read_csv("passagers_aeriens.csv")
print(donnees.dtypes)  # mois est lu comme du texte

# Convertir le texte AAAA-MM en vraie date, puis en faire l'index.
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].asfreq("MS")  # MS : début de chaque mois
print("Période :", serie.index.min().date(), "à", serie.index.max().date(), "|", len(serie), "mois")

# Extraire l'année et le mois de l'index.
tableau = serie.to_frame()
tableau["annee"] = tableau.index.year
tableau["num_mois"] = tableau.index.month

# Décalage (lag), variation et moyenne glissante sur 12 mois.
tableau["lag_1"] = serie.shift(1)              # valeur du mois précédent
tableau["var_pct"] = serie.pct_change() * 100   # variation en % sur un mois
tableau["lag_12"] = serie.shift(12)             # même mois, un an plus tôt
tableau["moy_12"] = serie.rolling(window=12).mean()
print(tableau.loc["1950-01":"1950-04"].round(1))

# Rééchantillonner : moyenne annuelle (YS : une valeur par année).
annuel = serie.resample("YS").mean()
annuel.index = annuel.index.year
print(annuel.round(1).head(4))
print("Croissance 1949 à 1960 :", round(annuel[1960] / annuel[1949], 2), "fois")
PY,
                    'explanations' => [
                        ['title' => 'Charger le fichier', 'explanation' => 'read_csv lit les 144 lignes. dtypes montre le type de chaque colonne : mois est du texte (str), passagers un entier.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Créer l’index temporel', 'explanation' => 'to_datetime transforme « 1949-01 » en date du 1er janvier 1949 ; format indique comment lire le texte. set_index place les dates en index et on garde la colonne passagers. asfreq("MS") déclare une fréquence mensuelle (Month Start, début de mois) : pandas sait alors que les valeurs se suivent de mois en mois, et un mois manquant apparaîtrait comme valeur vide.', 'line_start' => 6, 'line_end' => 9],
                        ['title' => 'Extraire l’année et le mois', 'explanation' => 'Un index de dates donne directement l’année (index.year) et le numéro du mois (index.month). Ces colonnes servent à grouper par année ou à repérer la saison.', 'line_start' => 11, 'line_end' => 14],
                        ['title' => 'Décaler, faire varier, lisser', 'explanation' => 'shift(1) décale la série d’un mois : chaque ligne reçoit la valeur du mois précédent. shift(12) donne le même mois de l’année précédente. pct_change calcule la variation relative entre deux mois consécutifs. rolling(window=12).mean() fait la moyenne des 12 derniers mois, mois courant compris ; les 11 premiers mois n’ont pas assez d’historique et restent vides. loc sélectionne une plage de dates écrites en texte.', 'line_start' => 16, 'line_end' => 21],
                        ['title' => 'Rééchantillonner par année', 'explanation' => 'resample("YS") regroupe les mois par année (Year Start) et mean calcule la moyenne de chacune. On remplace ensuite l’index par la seule année pour un affichage plus lisible, puis on compare 1960 à 1949.', 'line_start' => 23, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'format (de to_datetime)', 'role' => 'Décrit la forme du texte : %Y pour l’année sur 4 chiffres, %m pour le mois.', 'effect_if_increased' => 'Un format faux provoque une erreur ou des dates mal lues ; sans format, pandas devine, ce qui est plus lent et parfois ambigu.', 'starting_value' => '"%Y-%m"'],
                        ['name' => 'freq (de asfreq)', 'role' => 'Fréquence de la série : "MS" pour un début de mois, "D" pour un jour, "W" pour une semaine.', 'effect_if_increased' => 'Une fréquence plus fine que les données (par exemple "D") crée des lignes vides entre les mois.', 'starting_value' => '"MS"'],
                        ['name' => 'periods (de shift)', 'role' => 'Nombre de pas de décalage : 1 pour le mois précédent, 12 pour le même mois l’an passé.', 'effect_if_increased' => 'Un décalage plus grand laisse plus de valeurs vides au début de la série.', 'starting_value' => '1 ou 12'],
                        ['name' => 'window (de rolling)', 'role' => 'Nombre de mois moyennés par la fenêtre glissante.', 'effect_if_increased' => 'Une fenêtre plus large lisse davantage mais réagit plus tard aux changements ; 12 efface exactement une saison annuelle.', 'starting_value' => '12'],
                        ['name' => 'rule (de resample)', 'role' => 'Nouvelle fréquence : "YS" pour une valeur par année, "QS" par trimestre.', 'effect_if_increased' => 'Une fréquence plus grossière résume mieux mais efface les variations internes.', 'starting_value' => '"YS"'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
'data.frame':	144 obs. of  2 variables:
 $ mois     : chr  "1949-01" "1949-02" "1949-03" "1949-04" ...
 $ passagers: int  112 118 132 129 121 135 148 148 136 119 ...
Période : 1949-01-01 à 1960-12-01 | 144 mois
    mois passagers annee num_mois lag_1 var_pct lag_12 moy_12
 1950-01       115  1950        1   118    -2.5    112  126.9
 1950-02       126  1950        2   115     9.6    118  127.6
 1950-03       141  1950        3   126    11.9    132  128.3
 1950-04       135  1950        4   141    -4.3    129  128.8
 1949  1950  1951  1952
126.7 139.7 170.2 197.0
Croissance 1949 à 1960 : 3.76 fois
OUTPUT,
                    'code' => <<<'R'
donnees <- read.csv("passagers_aeriens.csv")
str(donnees) # mois est lu comme du texte (chr)

# Convertir le texte AAAA-MM en date (on ajoute le jour 01).
donnees$date <- as.Date(paste0(donnees$mois, "-01"))
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)
cat("Période :", format(min(donnees$date)), "à", format(max(donnees$date)), "|", length(serie), "mois\n")

# Extraire l'année et le mois.
donnees$annee <- as.integer(format(donnees$date, "%Y"))
donnees$num_mois <- as.integer(format(donnees$date, "%m"))

# Décalage (lag), variation et moyenne glissante sur 12 mois.
n <- nrow(donnees)
donnees$lag_1 <- c(NA, donnees$passagers[-n])                    # mois précédent
donnees$var_pct <- (donnees$passagers / donnees$lag_1 - 1) * 100  # variation en %
donnees$lag_12 <- c(rep(NA, 12), donnees$passagers[1:(n - 12)])   # même mois, un an plus tôt
donnees$moy_12 <- as.numeric(stats::filter(serie, rep(1 / 12, 12), sides = 1))
extrait <- donnees[13:16, c("mois", "passagers", "annee", "num_mois", "lag_1", "var_pct", "lag_12", "moy_12")]
extrait[, -1] <- round(extrait[, -1], 1)
print(extrait, row.names = FALSE)

# Rééchantillonner : moyenne annuelle (une valeur par année).
annuel <- aggregate(serie, nfrequency = 1, FUN = mean)
annuel <- setNames(as.numeric(annuel), 1949:1960)
print(round(annuel[1:4], 1))
cat("Croissance 1949 à 1960 :", round(annuel["1960"] / annuel["1949"], 2), "fois\n")
R,
                    'explanations' => [
                        ['title' => 'Charger le fichier', 'explanation' => 'read.csv lit le tableau ; str montre que mois est du texte (chr) et passagers un entier (int).', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Créer la date et la série', 'explanation' => 'as.Date a besoin d’un jour : on colle « -01 » à chaque mois. ts crée un objet série temporelle : start = c(1949, 1) indique janvier 1949 et frequency = 12 dit qu’il y a 12 valeurs par an. R connaît alors la position de chaque valeur dans l’année.', 'line_start' => 4, 'line_end' => 7],
                        ['title' => 'Extraire l’année et le mois', 'explanation' => 'format avec "%Y" ou "%m" extrait l’année ou le mois sous forme de texte ; as.integer le convertit en nombre.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Décaler, faire varier, lisser', 'explanation' => 'Pour décaler d’un mois, on ajoute un NA au début et on retire la dernière valeur ; pour 12 mois, on ajoute 12 NA. stats::filter avec 12 poids de 1/12 et sides = 1 calcule la moyenne des 12 derniers mois (le préfixe stats:: évite toute confusion avec la fonction filter de dplyr). On affiche les lignes 13 à 16, c’est-à-dire janvier à avril 1950, arrondies à une décimale.', 'line_start' => 13, 'line_end' => 21],
                        ['title' => 'Rééchantillonner par année', 'explanation' => 'aggregate sur un objet ts avec nfrequency = 1 regroupe les 12 mois de chaque année et applique mean. setNames donne l’année comme nom à chaque moyenne, ce qui permet d’écrire annuel["1960"].', 'line_start' => 23, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'start', 'role' => 'Date de la première valeur de ts : année et numéro de période (mois).', 'effect_if_increased' => 'Un départ faux décale toutes les dates et donc la saisonnalité.', 'starting_value' => 'c(1949, 1)'],
                        ['name' => 'frequency', 'role' => 'Nombre de valeurs par an : 12 pour des mois, 4 pour des trimestres.', 'effect_if_increased' => 'Une fréquence fausse rend fausses toutes les analyses saisonnières qui suivent.', 'starting_value' => '12'],
                        ['name' => 'filter (poids) et sides', 'role' => 'rep(1 / 12, 12) donne 12 poids égaux (moyenne simple) ; sides = 1 n’utilise que le passé, sides = 2 centre la fenêtre.', 'effect_if_increased' => 'Plus de poids lissent davantage ; sides = 2 utilise des mois futurs, à éviter pour une prévision.', 'starting_value' => 'rep(1 / 12, 12), sides = 1'],
                        ['name' => 'nfrequency', 'role' => 'Nouvelle fréquence voulue par aggregate : 1 pour une valeur par an, 4 pour une par trimestre.', 'effect_if_increased' => 'Une fréquence plus élevée garde plus de détail (4 donne des moyennes trimestrielles).', 'starting_value' => '1'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'decomposition-serie',
            'title' => 'Décomposer une série : tendance, saisonnalité, résidu',
            'level' => 'debutant',
            'summary' => 'Séparer une série en tendance, saisonnalité et résidu, choisir entre modèle additif et multiplicatif, puis appliquer STL au logarithme.',
            'principle' => 'Une série mensuelle comme le trafic aérien mélange trois mouvements : une tendance (la croissance de long terme), une saisonnalité (le même motif qui revient chaque année, ici le pic de l’été) et un résidu (ce qui reste, irrégulier). La décomposition classique estime la tendance par une moyenne mobile sur 12 mois, puis la saisonnalité comme l’écart moyen de chaque mois à cette tendance. Dans un modèle additif, série = tendance + saison + résidu : l’effet de juillet est un nombre fixe de passagers. Dans un modèle multiplicatif, série = tendance × saison × résidu : l’effet de juillet est un pourcentage, qui pèse plus lourd quand le niveau monte. Le logarithme transforme un produit en somme : une série multiplicative devient additive. STL (Seasonal and Trend decomposition using Loess, décomposition par régressions locales) est une méthode plus souple, qui laisse la saisonnalité évoluer lentement et résiste aux valeurs atypiques avec l’option robuste.',
            'when_to_use' => [
                'Vous voulez comprendre de quoi est faite une série avant de la modéliser : croissance, motif saisonnier, irrégularités.',
                'Vous devez choisir entre saisonnalité additive et multiplicative, ou décider de passer au log, avant un lissage exponentiel ou un SARIMA.',
                'Vous voulez une série corrigée des variations saisonnières (CVS) pour comparer deux mois différents.',
            ],
            'when_to_avoid' => [
                'La série n’a pas de période connue et régulière : une décomposition saisonnière n’a alors pas d’objet.',
                'Vous disposez de moins de deux périodes complètes (moins de 24 mois pour une saison annuelle) : la saisonnalité serait mal estimée.',
                'Vous voulez prévoir : la décomposition décrit le passé, elle ne fournit ni prévision ni intervalle (utilisez un lissage exponentiel ou un SARIMA).',
            ],
            'result_reading' => 'Le premier tableau compare, pour trois années, l’écart entre le mois le plus chargé et le mois le plus creux. En valeur absolue, il passe de 44 milliers de passagers en 1949 à 114 en 1954 puis 232 en 1960 : la saisonnalité grossit avec le niveau. En rapport, il reste entre 1.42 et 1.61 : le mois de pointe dépasse toujours le mois creux d’environ 50 %. C’est la signature d’une saisonnalité multiplicative. Le deuxième tableau donne les coefficients saisonniers de janvier, mars, juillet et novembre. Le modèle additif dit « juillet = tendance + 63.8 milliers », quelle que soit l’année : c’est trop pour 1949 et trop peu pour 1960. Le modèle multiplicatif dit « juillet = tendance × 1.227 », soit 22.7 % de plus, et novembre 19.9 % de moins (0.801). STL appliquée au log donne une force de la tendance de 0.996 et une force de la saisonnalité de 0.959 en Python (0.955 en R) : sur une échelle de 0 à 1, les deux composantes sont très marquées et le résidu est faible. L’effet de juillet 1960 vaut 0.272 sur l’échelle log en Python, soit 31.3 % au-dessus de la tendance (0.253 et 28.8 % en R) : il est plus fort que le 22.7 % moyen de la décomposition classique, car STL laisse le motif évoluer et le pic d’été s’est accentué. Les deux versions de STL n’ont pas exactement les mêmes réglages internes, d’où ces petits écarts. Sur le graphique, la composante saisonnière garde à peu près la même amplitude du début à la fin : le passage au log a bien rendu la saisonnalité additive.',
            'report_sentence' => 'La décomposition STL du logarithme du trafic mensuel (1949-1960) montre une tendance (force de 0,996) et une saisonnalité (force de 0,96) très marquées ; la saisonnalité est multiplicative, le mois de juillet 1960 dépassant la tendance d’environ 30 %.',
            'common_errors' => [
                'Choisir le modèle additif par défaut alors que l’amplitude saisonnière grandit avec le niveau de la série.',
                'Indiquer une mauvaise période (7 au lieu de 12 pour des données mensuelles) : la saisonnalité estimée n’a alors aucun sens.',
                'Interpréter les premiers et derniers mois de la décomposition classique : la moyenne mobile centrée laisse 6 valeurs manquantes à chaque bout.',
                'Oublier de revenir à l’échelle d’origine après un log : un effet de 0.27 en log correspond à exp(0.27) - 1, soit 31 %, pas à 0,27 passager.',
                'Utiliser les composantes de la décomposition comme variables d’un modèle de prévision : la moyenne centrée regarde des mois futurs.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-decrire', 'etape-explorer', 'outil-statsmodels', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'numpy', 'statsmodels', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
      ecart_max_min  ratio_max_min
mois
1949             44           1.42
1954            114           1.61
1960            232           1.59
    additive  multiplicative
1    -24.749           0.910
3     -2.241           1.007
7     63.831           1.227
11   -53.593           0.801
STL sur le log : force de la tendance = 0.996 | force de la saisonnalité = 0.959
Effet de juillet 1960 (log) : 0.272 soit 31.3 % de plus que la tendance
OUTPUT,
                    'figure' => 'decomposition-serie-py.png',
                    'figure_alt' => 'Quatre panneaux superposés de 1949 à 1960 : le log du trafic monte avec des vagues annuelles, la tendance est une courbe croissante et lisse, la saisonnalité forme des dents de scie d’amplitude presque constante (entre -0,2 et +0,27) et le résidu reste proche de zéro.',
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from statsmodels.tsa.seasonal import seasonal_decompose, STL

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].asfreq("MS")

# Écart entre le mois le plus haut et le plus bas de chaque année.
par_an = serie.groupby(serie.index.year)
amplitude = pd.DataFrame({"ecart_max_min": par_an.max() - par_an.min(), "ratio_max_min": par_an.max() / par_an.min()})
print(amplitude.loc[[1949, 1954, 1960]].round(2))

# Deux décompositions classiques par moyennes mobiles.
additive = seasonal_decompose(serie, model="additive", period=12)
multiplicative = seasonal_decompose(serie, model="multiplicative", period=12)
saison = pd.DataFrame({"additive": additive.seasonal.iloc[:12].values,
                       "multiplicative": multiplicative.seasonal.iloc[:12].values}, index=range(1, 13))
print(saison.loc[[1, 3, 7, 11]].round(3))

# Le log rend la saisonnalité additive ; STL la décompose de façon robuste.
stl = STL(np.log(serie), period=12, seasonal=7, robust=True).fit()
force_tendance = 1 - stl.resid.var() / (stl.trend + stl.resid).var()
force_saison = 1 - stl.resid.var() / (stl.seasonal + stl.resid).var()
print("STL sur le log : force de la tendance =", round(force_tendance, 3),
      "| force de la saisonnalité =", round(force_saison, 3))
juillet = stl.seasonal["1960-07-01"]
print("Effet de juillet 1960 (log) :", round(juillet, 3), "soit", round((np.exp(juillet) - 1) * 100, 1), "% de plus que la tendance")

fig, axes = plt.subplots(4, 1, figsize=(7, 6.5), sharex=True)
parties = [(np.log(serie), "log(passagers)"), (stl.trend, "Tendance"),
           (stl.seasonal, "Saisonnalité"), (stl.resid, "Résidu")]
for ax, (valeurs, nom), couleur in zip(axes, parties, ["#0891b2", "#047857", "#c2410c", "#64748b"]):
    ax.plot(valeurs.index, valeurs.values, color=couleur)
    ax.set_ylabel(nom, fontsize=9)
axes[0].set_title("STL sur le log : tendance régulière, saisonnalité presque stable")
axes[3].set_xlabel("Mois")
plt.savefig("decomposition-serie-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'Après les imports, on convertit le texte en dates et on crée une série d’index mensuel (asfreq("MS")), comme dans la fiche précédente. La fréquence déclarée évite à statsmodels de devoir la deviner.', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Mesurer l’amplitude saisonnière', 'explanation' => 'On groupe les mois par année et on compare le maximum au minimum, par différence puis par rapport. Si la différence grandit alors que le rapport reste stable, la saisonnalité est multiplicative.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Décomposition additive et multiplicative', 'explanation' => 'seasonal_decompose estime la tendance par une moyenne mobile sur period = 12 mois, puis un coefficient par mois. Les 12 premières valeurs de seasonal correspondent aux mois de janvier à décembre ; on en affiche quatre. Un coefficient additif s’ajoute à la tendance, un coefficient multiplicatif la multiplie.', 'line_start' => 17, 'line_end' => 22],
                        ['title' => 'STL sur le logarithme', 'explanation' => 'np.log rend la saisonnalité additive. STL sépare tendance, saison et résidu par régressions locales ; robust=True limite l’influence des mois atypiques. La force d’une composante vaut 1 moins la variance du résidu divisée par la variance de (composante + résidu) : proche de 1, la composante domine. exp(effet) - 1 traduit l’effet log de juillet en pourcentage.', 'line_start' => 24, 'line_end' => 31],
                        ['title' => 'Tracer les quatre composantes', 'explanation' => 'Une figure de quatre panneaux qui partagent le même axe du temps (sharex=True) : série en log, tendance, saisonnalité, résidu. Le titre dit ce qu’il faut retenir.', 'line_start' => 33, 'line_end' => 41],
                    ],
                    'parameters' => [
                        ['name' => 'model', 'role' => 'Type de décomposition classique : "additive" ou "multiplicative".', 'effect_if_increased' => 'Le mauvais choix laisse de la saisonnalité dans le résidu.', 'starting_value' => '"multiplicative" si l’amplitude grandit avec le niveau'],
                        ['name' => 'period', 'role' => 'Longueur d’une saison, en nombre d’observations.', 'effect_if_increased' => 'Une période fausse produit un motif saisonnier sans signification.', 'starting_value' => '12 pour des données mensuelles'],
                        ['name' => 'seasonal (de STL)', 'role' => 'Largeur (impaire) de la fenêtre qui lisse chaque mois d’une année à l’autre.', 'effect_if_increased' => 'Une valeur plus grande rend la saisonnalité plus stable ; plus petite, elle suit davantage les changements.', 'starting_value' => '7 (valeur par défaut)'],
                        ['name' => 'robust', 'role' => 'Active une estimation robuste qui réduit le poids des valeurs atypiques.', 'effect_if_increased' => 'True envoie les mois atypiques dans le résidu au lieu de déformer la tendance et la saison.', 'starting_value' => 'True'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
     ecart_max_min ratio_max_min
1949            44          1.42
1954           114          1.61
1960           232          1.59
   additive multiplicative
1   -24.749          0.910
3    -2.241          1.007
7    63.831          1.227
11  -53.593          0.801
STL sur le log : force de la tendance = 0.996 | force de la saisonnalité = 0.955
Effet de juillet 1960 (log) : 0.253 soit 28.8 % de plus que la tendance
OUTPUT,
                    'figure' => 'decomposition-serie-r.png',
                    'figure_alt' => 'Quatre panneaux superposés de 1949 à 1960 : le log du trafic en hausse avec des vagues annuelles, une tendance croissante et lisse, une saisonnalité en dents de scie d’amplitude presque constante et un résidu qui oscille autour de zéro entre -0,1 et +0,1.',
                    'code' => <<<'R'
donnees <- read.csv("passagers_aeriens.csv")
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)

# Écart entre le mois le plus haut et le plus bas de chaque année.
annee <- floor(time(serie))
amplitude <- data.frame(ecart_max_min = tapply(serie, annee, function(x) max(x) - min(x)),
                        ratio_max_min = tapply(serie, annee, function(x) max(x) / min(x)))
print(round(amplitude[c("1949", "1954", "1960"), ], 2))

# Deux décompositions classiques par moyennes mobiles.
additive <- decompose(serie, type = "additive")
multiplicative <- decompose(serie, type = "multiplicative")
saison <- data.frame(additive = additive$figure, multiplicative = multiplicative$figure)
print(round(saison[c(1, 3, 7, 11), ], 3))

# Le log rend la saisonnalité additive ; STL la décompose de façon robuste.
stl_log <- stl(log(serie), s.window = 7, robust = TRUE)
comp <- stl_log$time.series
force_tendance <- 1 - var(comp[, "remainder"]) / var(comp[, "trend"] + comp[, "remainder"])
force_saison <- 1 - var(comp[, "remainder"]) / var(comp[, "seasonal"] + comp[, "remainder"])
cat("STL sur le log : force de la tendance =", round(force_tendance, 3),
    "| force de la saisonnalité =", round(force_saison, 3), "\n")
juillet <- window(comp[, "seasonal"], start = c(1960, 7), end = c(1960, 7))
cat("Effet de juillet 1960 (log) :", round(juillet, 3), "soit",
    round((exp(juillet) - 1) * 100, 1), "% de plus que la tendance\n")

png("decomposition-serie-r.png", width = 770, height = 640, res = 110)
parties <- cbind("log(passagers)" = log(serie), "Tendance" = comp[, "trend"],
                 "Saisonnalité" = comp[, "seasonal"], "Résidu" = comp[, "remainder"])
plot(parties, col = "#0891b2", xlab = "Année",
     main = "STL sur le log : tendance régulière, saisonnalité presque stable")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'ts déclare une série mensuelle qui commence en janvier 1949 ; la fréquence 12 est indispensable pour que decompose et stl connaissent la saison.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Mesurer l’amplitude saisonnière', 'explanation' => 'time donne la date décimale de chaque mois (1949.083...) ; floor la ramène à l’année. tapply applique ensuite, année par année, la différence puis le rapport entre maximum et minimum.', 'line_start' => 4, 'line_end' => 8],
                        ['title' => 'Décomposition additive et multiplicative', 'explanation' => 'decompose estime la tendance par moyenne mobile, puis un coefficient par mois. $figure contient les 12 coefficients de janvier à décembre.', 'line_start' => 10, 'line_end' => 14],
                        ['title' => 'STL sur le logarithme', 'explanation' => 'stl travaille sur log(serie). time.series contient trois colonnes : seasonal, trend et remainder (résidu). La force d’une composante se calcule comme en Python ; window extrait la valeur de juillet 1960, puis exp(effet) - 1 la traduit en pourcentage.', 'line_start' => 16, 'line_end' => 25],
                        ['title' => 'Tracer les quatre composantes', 'explanation' => 'cbind assemble quatre séries aux noms français ; plot sur plusieurs séries ts dessine un panneau par colonne avec un axe du temps commun. invisible(dev.off()) ferme le fichier sans afficher « null device ».', 'line_start' => 27, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => 'type', 'role' => 'Type de décomposition de decompose : "additive" ou "multiplicative".', 'effect_if_increased' => 'Le mauvais choix laisse de la saisonnalité dans le résidu.', 'starting_value' => '"multiplicative" si l’amplitude grandit avec le niveau'],
                        ['name' => 's.window', 'role' => 'Largeur de la fenêtre qui lisse chaque mois d’une année à l’autre ; "periodic" impose un motif identique chaque année.', 'effect_if_increased' => 'Plus grand : saisonnalité plus stable ; plus petit : elle suit davantage les changements.', 'starting_value' => '7'],
                        ['name' => 'robust', 'role' => 'Estimation robuste qui réduit le poids des valeurs atypiques.', 'effect_if_increased' => 'TRUE envoie les mois atypiques dans le résidu.', 'starting_value' => 'TRUE'],
                        ['name' => 'width / height / res', 'role' => 'Taille de l’image en pixels et résolution du fichier png.', 'effect_if_increased' => 'Une hauteur plus grande donne plus de place à chacun des quatre panneaux.', 'starting_value' => '770 / 640 / 110'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'stationnarite',
            'title' => 'Stationnarité : tests ADF et KPSS, différenciation',
            'level' => 'intermediaire',
            'summary' => 'Vérifier si une série est stationnaire avec les tests ADF et KPSS, aux hypothèses nulles opposées, puis la rendre stationnaire par différenciation simple et saisonnière.',
            'principle' => 'Une série est stationnaire quand ses propriétés ne changent pas avec le temps : même moyenne, même variance, même lien entre une valeur et les précédentes. Les modèles ARMA le supposent. Une tendance ou une saisonnalité rendent une série non stationnaire. Deux tests se complètent, car leurs hypothèses nulles sont opposées. Le test ADF (Dickey-Fuller augmenté) a pour hypothèse nulle une racine unitaire, c’est-à-dire une série non stationnaire : une petite p-value conclut à la stationnarité. Le test KPSS (Kwiatkowski-Phillips-Schmidt-Shin) a pour hypothèse nulle la stationnarité : une petite p-value conclut à la non-stationnarité. On conclut solidement quand les deux tests sont d’accord. Pour rendre une série stationnaire, on la différencie : la différence simple (valeur moins valeur du mois précédent) retire une tendance, la différence saisonnière (valeur moins valeur du même mois l’an passé) retire une saisonnalité. Le log, pris avant, stabilise la variance.',
            'when_to_use' => [
                'Avant d’ajuster un modèle ARIMA ou SARIMA, pour choisir le nombre de différenciations simples (d) et saisonnières (D).',
                'Vous voulez confirmer objectivement ce que suggère le graphique : tendance, saison, variance qui change.',
                'Vous étudiez le lien entre deux séries et voulez éviter une corrélation trompeuse due à deux tendances communes (régression fallacieuse).',
            ],
            'when_to_avoid' => [
                'Se fier à un seul test : ADF a peu de puissance sur des séries courtes et confond souvent une forte autocorrélation avec une racine unitaire.',
                'La série a une rupture (changement brutal de niveau) : les deux tests peuvent conclure à tort à une racine unitaire.',
                'Différencier une série déjà stationnaire (surdifférenciation) : cela crée une autocorrélation artificielle et dégrade les prévisions.',
            ],
            'result_reading' => 'Chaque ligne correspond à une version du log du trafic. Pour la série en log, ADF donne une p-value de 0.818 (0.771 en R) : on ne rejette pas la racine unitaire. KPSS donne une statistique de 2.829, très au-dessus des valeurs critiques, et une p-value bornée à 0.010 : on rejette la stationnarité. Les deux tests sont d’accord, la série n’est pas stationnaire. Avec la seule différence simple (diff_1), KPSS ne rejette plus la stationnarité (p = 0.100, valeur plafond), mais ADF reste juste au-dessus de 5 % (p = 0.056, 0.063 en R) : les tests sont en désaccord, car la saisonnalité est toujours là. Avec la seule différence saisonnière (diff_12), ADF donne p = 0.098 et KPSS p = 0.091 : nouveau désaccord, la tendance n’est pas entièrement retirée. Avec les deux différences (diff_1_12, 131 mois), ADF rejette la racine unitaire (p = 0.002 ; 0.010 en R, valeur plancher) et KPSS ne rejette pas la stationnarité (p = 0.100) : la série est stationnaire. C’est pourquoi le modèle de la fiche ARIMA et SARIMA utilise d = 1 et D = 1. Les statistiques sont identiques en Python et en R ; seules les p-values de l’ADF diffèrent, car tseries les lit dans une table et les borne entre 0.01 et 0.1.',
            'report_sentence' => 'Le logarithme du trafic mensuel n’est pas stationnaire (ADF : p = 0,82 ; KPSS = 2,83, p < 0,01) ; après une différence simple et une différence saisonnière de 12 mois, les deux tests concluent à la stationnarité (ADF = -4,41, p = 0,002 ; KPSS = 0,084, p > 0,10).',
            'common_errors' => [
                'Lire la p-value du KPSS comme celle de l’ADF : pour KPSS, une petite p-value signifie « non stationnaire ».',
                'Conclure « stationnaire » parce qu’un test n’est pas significatif : ne pas rejeter H0 ne prouve pas H0, surtout sur une série courte.',
                'Oublier que la p-value du KPSS est bornée : « 0.100 » veut dire « 0,10 ou plus », « 0.010 » veut dire « 0,01 ou moins ».',
                'Comparer des tests ADF lancés avec des options différentes (nombre de retards, avec ou sans tendance) : la statistique dépend de ces choix.',
                'Différencier avant de prendre le log : la variance croissante reste alors dans la série.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-preparer', 'outil-statsmodels', 'outil-pandas', 'outil-tseries'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'numpy', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
    serie   n  adf_stat  adf_p  kpss_stat  kpss_p       conclusion
      log 144    -1.532  0.818      2.829   0.010 non stationnaire
   diff_1 143    -3.366  0.056      0.028   0.100        désaccord
  diff_12 132    -3.137  0.098      0.368   0.091        désaccord
diff_1_12 131    -4.413  0.002      0.084   0.100     stationnaire
OUTPUT,
                    'code' => <<<'PY'
import warnings
import numpy as np
import pandas as pd
from statsmodels.tsa.stattools import adfuller, kpss
from statsmodels.tools.sm_exceptions import InterpolationWarning

warnings.simplefilter("ignore", InterpolationWarning)  # p-value KPSS hors table : bornée à 0.01 ou 0.1

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
log_serie = np.log(donnees.set_index("mois")["passagers"].asfreq("MS"))

versions = {
    "log": log_serie,
    "diff_1": log_serie.diff(1),                # différence simple : retire la tendance
    "diff_12": log_serie.diff(12),              # différence saisonnière : retire la saison
    "diff_1_12": log_serie.diff(12).diff(1),    # les deux
}
lignes = []
for nom, x in versions.items():
    x = x.dropna()
    # ADF : H0 = racine unitaire (non stationnaire). 12 retards, constante et tendance comme en R.
    adf = adfuller(x, maxlag=12, regression="ct", autolag=None, result_object=True)
    # KPSS : H0 = stationnaire autour d'un niveau constant.
    kp = kpss(x, regression="c", nlags=int(4 * (len(x) / 100) ** 0.25), result_object=True)
    lignes.append([nom, len(x), adf.statistic, adf.pvalue, kp.statistic, kp.pvalue])

tableau = pd.DataFrame(lignes, columns=["serie", "n", "adf_stat", "adf_p", "kpss_stat", "kpss_p"])
adf_dit_stationnaire = tableau["adf_p"] < 0.05
kpss_dit_stationnaire = tableau["kpss_p"] > 0.05
tableau["conclusion"] = np.select([adf_dit_stationnaire & kpss_dit_stationnaire,
                                   ~adf_dit_stationnaire & ~kpss_dit_stationnaire],
                                  ["stationnaire", "non stationnaire"], default="désaccord")
print(tableau.round(3).to_string(index=False))
PY,
                    'explanations' => [
                        ['title' => 'Importer et faire taire un avertissement attendu', 'explanation' => 'KPSS ne sait calculer sa p-value qu’entre 0,01 et 0,10 ; au-delà, il la borne et émet un InterpolationWarning. On sait déjà lire cette borne, on masque donc ce seul avertissement.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Préparer le log de la série', 'explanation' => 'La série datée est passée au logarithme pour stabiliser sa variance avant tout test.', 'line_start' => 9, 'line_end' => 11],
                        ['title' => 'Construire quatre versions', 'explanation' => 'diff(1) soustrait le mois précédent, diff(12) le même mois de l’année précédente ; enchaîner les deux applique la différence saisonnière puis la différence simple. Chaque différence fait perdre des valeurs au début de la série.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'Lancer les deux tests', 'explanation' => 'dropna retire les mois perdus par la différenciation. adfuller teste la racine unitaire avec 12 retards et une constante plus une tendance (regression="ct"), les mêmes réglages que tseries::adf.test(x, k = 12) en R. kpss teste la stationnarité autour d’un niveau avec le nombre de retards court utilisé par R. result_object=True renvoie un objet dont on lit statistic et pvalue.', 'line_start' => 19, 'line_end' => 26],
                        ['title' => 'Conclure en croisant les deux tests', 'explanation' => 'ADF parle de stationnarité quand sa p-value est inférieure à 0,05 ; KPSS quand la sienne est supérieure à 0,05. np.select écrit « stationnaire » si les deux sont d’accord pour, « non stationnaire » s’ils sont d’accord contre, « désaccord » sinon.', 'line_start' => 28, 'line_end' => 34],
                    ],
                    'parameters' => [
                        ['name' => 'maxlag (avec autolag=None)', 'role' => 'Nombre de retards ajoutés dans la régression de l’ADF pour absorber l’autocorrélation.', 'effect_if_increased' => 'Plus de retards : test plus prudent mais moins puissant. Avec autolag="AIC", statsmodels choisit lui-même le nombre de retards.', 'starting_value' => '12 pour des données mensuelles'],
                        ['name' => 'regression (de adfuller)', 'role' => 'Termes déterministes : "c" constante seule, "ct" constante et tendance linéaire.', 'effect_if_increased' => '"ct" teste la stationnarité autour d’une tendance ; la conclusion peut changer selon ce choix.', 'starting_value' => '"ct"'],
                        ['name' => 'regression (de kpss)', 'role' => '"c" teste la stationnarité autour d’un niveau constant, "ct" autour d’une tendance.', 'effect_if_increased' => 'Avec "ct", une série qui monte régulièrement peut être jugée stationnaire autour de sa tendance.', 'starting_value' => '"c"'],
                        ['name' => 'nlags (de kpss)', 'role' => 'Nombre de retards de la correction de variance du KPSS.', 'effect_if_increased' => 'Plus de retards rendent le test moins enclin à rejeter la stationnarité.', 'starting_value' => 'int(4 * (n / 100) ** 0.25), soit 4 ici'],
                    ],
                ],
                [
                    'slug' => 'r-tseries',
                    'language' => 'r',
                    'libraries' => ['tseries'],
                    'target_versions' => ['R 4.5.2', 'tseries 0.10-59'],
                    'tested_versions' => ['R 4.5.2', 'tseries 0.10-59'],
                    'sample_output' => <<<'OUTPUT'
     serie   n adf_stat adf_p kpss_stat kpss_p       conclusion
       log 144   -1.532 0.771     2.829  0.010 non stationnaire
    diff_1 143   -3.366 0.063     0.028  0.100        désaccord
   diff_12 132   -3.137 0.104     0.368  0.091        désaccord
 diff_1_12 131   -4.413 0.010     0.084  0.100     stationnaire
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(tseries))

donnees <- read.csv("passagers_aeriens.csv")
log_serie <- log(ts(donnees$passagers, start = c(1949, 1), frequency = 12))

versions <- list(
  log = log_serie,
  diff_1 = diff(log_serie, lag = 1),                    # différence simple : retire la tendance
  diff_12 = diff(log_serie, lag = 12),                  # différence saisonnière : retire la saison
  diff_1_12 = diff(diff(log_serie, lag = 12), lag = 1)  # les deux
)
lignes <- lapply(names(versions), function(nom) {
  x <- versions[[nom]]
  # p-values bornées (0.01 à 0.1) : suppressWarnings masque l'avertissement correspondant.
  adf <- suppressWarnings(adf.test(x, k = 12))          # H0 : racine unitaire (non stationnaire)
  kp <- suppressWarnings(kpss.test(x, null = "Level"))  # H0 : stationnaire autour d'un niveau
  data.frame(serie = nom, n = length(x), adf_stat = adf$statistic, adf_p = adf$p.value,
             kpss_stat = kp$statistic, kpss_p = kp$p.value)
})
tableau <- do.call(rbind, lignes)
adf_dit_stationnaire <- tableau$adf_p < 0.05
kpss_dit_stationnaire <- tableau$kpss_p > 0.05
tableau$conclusion <- ifelse(adf_dit_stationnaire & kpss_dit_stationnaire, "stationnaire",
                      ifelse(!adf_dit_stationnaire & !kpss_dit_stationnaire, "non stationnaire", "désaccord"))
tableau[, 3:6] <- round(tableau[, 3:6], 3)
print(tableau, row.names = FALSE)
R,
                    'explanations' => [
                        ['title' => 'Charger tseries et la série en log', 'explanation' => 'tseries fournit adf.test et kpss.test. La série est déclarée mensuelle puis passée au log.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Construire quatre versions', 'explanation' => 'diff avec lag = 1 soustrait le mois précédent, avec lag = 12 le même mois de l’an passé. Imbriquer les deux applique les deux différences.', 'line_start' => 6, 'line_end' => 11],
                        ['title' => 'Lancer les deux tests', 'explanation' => 'adf.test inclut toujours une constante et une tendance ; k = 12 fixe le nombre de retards. kpss.test avec null = "Level" teste la stationnarité autour d’un niveau. Les deux fonctions avertissent quand la p-value sort de leur table : suppressWarnings masque ce message, la valeur affichée est alors la borne.', 'line_start' => 12, 'line_end' => 19],
                        ['title' => 'Conclure en croisant les deux tests', 'explanation' => 'do.call(rbind, ...) empile les lignes. Les deux ifelse imbriqués donnent la même règle de décision qu’en Python ; on arrondit les colonnes 3 à 6 avant l’affichage.', 'line_start' => 20, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'lag (de diff)', 'role' => 'Écart entre les deux valeurs soustraites : 1 pour la différence simple, 12 pour la différence saisonnière.', 'effect_if_increased' => 'Un écart égal à la période retire la saisonnalité ; un écart arbitraire n’a pas de sens.', 'starting_value' => '1 et 12'],
                        ['name' => 'k (de adf.test)', 'role' => 'Nombre de retards de la régression ADF ; par défaut trunc((n - 1)^(1/3)), soit 5 ici.', 'effect_if_increased' => 'Plus de retards : test plus prudent, moins puissant. Avec 5 retards, la saisonnalité non captée fausse le test sur le log.', 'starting_value' => '12 pour des données mensuelles'],
                        ['name' => 'null (de kpss.test)', 'role' => '"Level" : stationnarité autour d’un niveau ; "Trend" : autour d’une tendance linéaire.', 'effect_if_increased' => '"Trend" peut juger stationnaire une série qui monte régulièrement.', 'starting_value' => '"Level"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'autocorrelation-acf-pacf',
            'title' => 'Autocorrélation : lire l’ACF et la PACF',
            'level' => 'intermediaire',
            'summary' => 'Mesurer le lien entre une série et ses valeurs passées avec l’ACF et la PACF, repérer les pics saisonniers et en déduire les ordres d’un modèle SARIMA.',
            'principle' => 'L’autocorrélation au retard k (lag k) est la corrélation entre la série et elle-même décalée de k mois. L’ACF (autocorrelation function, fonction d’autocorrélation) affiche ces corrélations pour k = 1, 2, 3 et ainsi de suite. La PACF (partial autocorrelation function, autocorrélation partielle) mesure le lien direct au retard k, une fois retiré l’effet des retards intermédiaires. Les deux graphiques se lisent sur une série stationnaire, ici le log du trafic différencié une fois simplement et une fois saisonnièrement. Une bande de ±1,96/√n sert de repère : un bâton qui en sort est significatif au seuil de 5 % environ. Les formes typiques guident le choix du modèle : un pic isolé de l’ACF au retard 1, suivi de valeurs nulles, suggère une moyenne mobile MA(1) ; une PACF qui s’arrête net après le retard p suggère un autorégressif AR(p). Les mêmes règles s’appliquent aux retards saisonniers 12, 24 et 36.',
            'when_to_use' => [
                'Vous voulez choisir les ordres p, q, P et Q d’un modèle ARIMA ou SARIMA à partir des données.',
                'Vous vérifiez si les résidus d’un modèle sont un bruit blanc : aucun bâton ne doit sortir nettement de la bande.',
                'Vous cherchez la période d’une saisonnalité mal connue : elle apparaît comme des pics réguliers de l’ACF.',
            ],
            'when_to_avoid' => [
                'Lire l’ACF d’une série non stationnaire : avec une tendance, toutes les autocorrélations restent fortes et ne disent rien du modèle.',
                'Attendre une lecture parfaite : sur des données réelles, les formes théoriques sont rarement nettes ; complétez par un critère comme l’AIC.',
                'Analyser des observations irrégulièrement espacées : le retard k n’a de sens que si les observations sont équidistantes.',
            ],
            'result_reading' => 'La série différenciée compte 131 mois, d’où une bande de ±0.171. Au retard 1, l’ACF vaut -0.341 : un mois au-dessus de la normale est souvent suivi d’un mois en dessous. Au retard 12, elle vaut -0.387 : le même phénomène se produit d’une année à l’autre pour un même mois. Ces deux pics négatifs, entourés de valeurs faibles (0.105 au retard 2, 0.064 au retard 11, -0.018 au retard 24), sont la signature d’une moyenne mobile simple MA(1) et d’une moyenne mobile saisonnière MA(1) de période 12 : c’est le modèle airline SARIMA(0,1,1)(0,1,1)12 de la fiche ARIMA et SARIMA. La PACF a aussi ses deux plus forts pics aux retards 1 (-0.341) et 12 (-0.339), puis devient faible (-0.067 au retard 24), ce qui est cohérent avec cette lecture. Les retards 3, 9, 23 et 32 dépassent aussi la bande, mais de peu : sur 36 retards testés au seuil de 5 %, on attend environ 2 dépassements dus au hasard, il ne faut donc pas sur-interpréter des pics isolés sans logique saisonnière. Python et R donnent les mêmes valeurs. Sur le graphique Python, la bande de l’ACF s’élargit avec le retard (formule de Bartlett), ce qui explique que le retard 3 y paraisse à l’intérieur ; R et le tableau utilisent la bande fixe.',
            'report_sentence' => null,
            'common_errors' => [
                'Confondre les deux graphiques : l’ordre d’un MA(q) se lit sur l’ACF, celui d’un AR(p) sur la PACF.',
                'Lire l’ACF de la série brute, avant différenciation : la décroissance lente due à la tendance masque tout le reste.',
                'Prendre chaque bâton qui sort de la bande pour un vrai effet : avec 36 retards, quelques dépassements sont dus au hasard.',
                'Oublier qu’en R le graphique par défaut d’un objet ts gradue les retards en années (1 = 12 mois).',
                'Compter le retard 0 : il vaut toujours 1 et n’apporte aucune information.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-explorer', 'outil-statsmodels', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'numpy', 'statsmodels', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
n = 131 | seuil de significativité : +/- 0.171
      acf   pacf  acf_signif  pacf_signif
1  -0.341 -0.341        True         True
2   0.105 -0.013       False        False
3  -0.202 -0.193        True         True
11  0.064  0.047       False        False
12 -0.387 -0.339        True         True
13  0.152 -0.109       False        False
24 -0.018 -0.067       False        False
Retards significatifs (ACF) : [1, 3, 9, 12, 23, 32]
Retards significatifs (PACF) : [1, 3, 9, 12]
OUTPUT,
                    'figure' => 'autocorrelation-acf-pacf-py.png',
                    'figure_alt' => 'Deux diagrammes en bâtons côte à côte pour les retards 1 à 36. Sur l’ACF comme sur la PACF, les bâtons les plus longs sont négatifs, aux retards 1 et 12 (autour de -0,34 à -0,39), et sortent nettement de la zone bleutée de significativité ; la plupart des autres restent à l’intérieur.',
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from statsmodels.tsa.stattools import acf, pacf
from statsmodels.graphics.tsaplots import plot_acf, plot_pacf

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
log_serie = np.log(donnees.set_index("mois")["passagers"].asfreq("MS"))
x = log_serie.diff(12).diff(1).dropna()  # série rendue stationnaire (fiche précédente)

valeurs_acf = acf(x, nlags=36)
valeurs_pacf = pacf(x, nlags=36, method="ywm")  # Yule-Walker, même calcul que R
seuil = 1.96 / np.sqrt(len(x))                  # bande de confiance approximative à 95 %
print("n =", len(x), "| seuil de significativité : +/-", round(seuil, 3))

retards = [1, 2, 3, 11, 12, 13, 24]
tableau = pd.DataFrame({"acf": valeurs_acf[retards], "pacf": valeurs_pacf[retards]}, index=retards)
tableau["acf_signif"] = tableau["acf"].abs() > seuil
tableau["pacf_signif"] = tableau["pacf"].abs() > seuil
print(tableau.round(3))
print("Retards significatifs (ACF) :", [k for k in range(1, 37) if abs(valeurs_acf[k]) > seuil])
print("Retards significatifs (PACF) :", [k for k in range(1, 37) if abs(valeurs_pacf[k]) > seuil])

fig, axes = plt.subplots(1, 2, figsize=(9, 3.6))
plot_acf(x, lags=36, ax=axes[0], zero=False, color="#0891b2", vlines_kwargs={"colors": "#0891b2"},
         title="ACF : pics négatifs aux retards 1 et 12")
plot_pacf(x, lags=36, ax=axes[1], zero=False, method="ywm", color="#c2410c",
          vlines_kwargs={"colors": "#c2410c"}, title="PACF : pics nets aux retards 1 et 12")
for ax in axes:
    ax.set_xlabel("Retard (mois)")
    ax.set_ylim(-0.6, 0.6)
plt.savefig("autocorrelation-acf-pacf-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'acf et pacf calculent les valeurs ; plot_acf et plot_pacf dessinent les diagrammes en bâtons avec leur bande de confiance.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Préparer une série stationnaire', 'explanation' => 'On reprend le résultat de la fiche sur la stationnarité : log, différence saisonnière, puis différence simple. dropna retire les 13 premiers mois, vides après différenciation.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Calculer ACF, PACF et le seuil', 'explanation' => 'nlags=36 calcule trois années de retards. method="ywm" choisit l’estimation de Yule-Walker utilisée par R, pour obtenir les mêmes valeurs. Le seuil 1,96/√n est la bande approximative à 95 % sous l’hypothèse d’un bruit blanc.', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Repérer les retards significatifs', 'explanation' => 'Le tableau montre quelques retards clés, dont 12 et 24 (saisonniers), et indique s’ils dépassent le seuil. Les deux listes donnent tous les retards de 1 à 36 qui sortent de la bande.', 'line_start' => 19, 'line_end' => 25],
                        ['title' => 'Tracer ACF et PACF côte à côte', 'explanation' => 'zero=False masque le retard 0 (toujours égal à 1), qui écrase l’échelle. ax=axes[0] place chaque graphique dans sa case. set_ylim resserre l’axe vertical pour mieux voir les petits bâtons.', 'line_start' => 27, 'line_end' => 35],
                    ],
                    'parameters' => [
                        ['name' => 'nlags / lags', 'role' => 'Nombre de retards calculés et tracés.', 'effect_if_increased' => 'Plus de retards montrent plusieurs saisons (12, 24, 36) mais multiplient les dépassements dus au hasard.', 'starting_value' => '3 périodes, soit 36 pour des mois'],
                        ['name' => 'method (de pacf)', 'role' => 'Méthode d’estimation de la PACF : "ywm" (Yule-Walker comme R), "ols" (régressions successives), etc.', 'effect_if_increased' => 'Les méthodes donnent des valeurs proches sur une longue série, plus différentes sur une courte.', 'starting_value' => '"ywm"'],
                        ['name' => 'zero', 'role' => 'Afficher ou non le retard 0 sur le graphique.', 'effect_if_increased' => 'True ajoute un bâton égal à 1 qui écrase l’échelle des autres.', 'starting_value' => 'False'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
n = 131 | seuil de significativité : +/- 0.171
      acf   pacf acf_signif pacf_signif
1  -0.341 -0.341       TRUE        TRUE
2   0.105 -0.013      FALSE       FALSE
3  -0.202 -0.193       TRUE        TRUE
11  0.064  0.047      FALSE       FALSE
12 -0.387 -0.339       TRUE        TRUE
13  0.152 -0.109      FALSE       FALSE
24 -0.018 -0.067      FALSE       FALSE
Retards significatifs (ACF) : 1 3 9 12 23 32
Retards significatifs (PACF) : 1 3 9 12
OUTPUT,
                    'figure' => 'autocorrelation-acf-pacf-r.png',
                    'figure_alt' => 'Deux diagrammes en bâtons côte à côte, ACF en bleu et PACF en orange, pour les retards 1 à 36 mois. Les bâtons négatifs des retards 1 et 12 dépassent nettement les deux lignes pointillées du seuil ±0,171.',
                    'code' => <<<'R'
donnees <- read.csv("passagers_aeriens.csv")
log_serie <- log(ts(donnees$passagers, start = c(1949, 1), frequency = 12))
x <- diff(diff(log_serie, lag = 12), lag = 1) # série rendue stationnaire (fiche précédente)

res_acf <- acf(x, lag.max = 36, plot = FALSE)
res_pacf <- pacf(x, lag.max = 36, plot = FALSE)
valeurs_acf <- as.numeric(res_acf$acf)[-1] # on retire le retard 0 (toujours égal à 1)
valeurs_pacf <- as.numeric(res_pacf$acf)    # pacf commence directement au retard 1
seuil <- 1.96 / sqrt(length(x))             # bande de confiance approximative à 95 %
cat("n =", length(x), "| seuil de significativité : +/-", round(seuil, 3), "\n")

retards <- c(1, 2, 3, 11, 12, 13, 24)
tableau <- data.frame(acf = round(valeurs_acf[retards], 3), pacf = round(valeurs_pacf[retards], 3),
                      row.names = retards)
tableau$acf_signif <- abs(tableau$acf) > seuil
tableau$pacf_signif <- abs(tableau$pacf) > seuil
print(tableau)
cat("Retards significatifs (ACF) :", which(abs(valeurs_acf) > seuil), "\n")
cat("Retards significatifs (PACF) :", which(abs(valeurs_pacf) > seuil), "\n")

png("autocorrelation-acf-pacf-r.png", width = 900, height = 400, res = 110)
par(mfrow = c(1, 2))
# On trace en mois : les retards d'un objet ts sont exprimés en années (12 mois = 1).
plot(res_acf$lag[-1] * 12, valeurs_acf, type = "h", lwd = 2, col = "#0891b2", ylim = c(-0.6, 0.6),
     xlab = "Retard (mois)", ylab = "ACF", main = "ACF : pics négatifs aux retards 1 et 12")
abline(h = c(-seuil, 0, seuil), lty = c(2, 1, 2), col = c("#64748b", "black", "#64748b"))
plot(res_pacf$lag * 12, valeurs_pacf, type = "h", lwd = 2, col = "#c2410c", ylim = c(-0.6, 0.6),
     xlab = "Retard (mois)", ylab = "PACF", main = "PACF : pics nets aux retards 1 et 12")
abline(h = c(-seuil, 0, seuil), lty = c(2, 1, 2), col = c("#64748b", "black", "#64748b"))
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Préparer une série stationnaire', 'explanation' => 'Log, différence saisonnière (lag = 12) puis différence simple, comme dans la fiche sur la stationnarité.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Calculer ACF, PACF et le seuil', 'explanation' => 'plot = FALSE demande seulement les valeurs. L’ACF de R commence au retard 0, qu’on retire avec [-1] ; la PACF commence au retard 1. Le seuil est la même bande approximative que celle tracée par R.', 'line_start' => 5, 'line_end' => 10],
                        ['title' => 'Repérer les retards significatifs', 'explanation' => 'Le tableau reprend les retards clés ; which donne les positions, donc les retards en mois, des valeurs qui dépassent le seuil.', 'line_start' => 12, 'line_end' => 19],
                        ['title' => 'Tracer ACF et PACF côte à côte', 'explanation' => 'par(mfrow = c(1, 2)) découpe l’image en deux cases. On trace soi-même des bâtons (type = "h") pour graduer l’axe en mois : multiplier les retards par 12 corrige l’unité « année » des objets ts. abline ajoute le zéro et les deux lignes du seuil.', 'line_start' => 21, 'line_end' => 30],
                    ],
                    'parameters' => [
                        ['name' => 'lag.max', 'role' => 'Nombre de retards calculés.', 'effect_if_increased' => 'Plus de retards montrent plusieurs saisons mais multiplient les dépassements dus au hasard.', 'starting_value' => '36'],
                        ['name' => 'plot', 'role' => 'TRUE dessine le graphique par défaut, FALSE renvoie seulement les valeurs.', 'effect_if_increased' => 'Avec TRUE, l’axe des retards d’un objet ts est en années.', 'starting_value' => 'FALSE'],
                        ['name' => 'type = "h"', 'role' => 'Dessine des bâtons verticaux depuis zéro, comme un corrélogramme.', 'effect_if_increased' => 'Sans lui, plot dessinerait de simples points.', 'starting_value' => '"h"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'lissage-exponentiel',
            'title' => 'Lissage exponentiel : simple, Holt et Holt-Winters',
            'level' => 'intermediaire',
            'summary' => 'Prévoir une série par lissage exponentiel simple, de Holt (tendance) et de Holt-Winters (tendance et saison), puis comparer les prévisions à la réalité.',
            'principle' => 'Le lissage exponentiel prévoit l’avenir par une moyenne pondérée du passé, dont les poids diminuent de façon exponentielle : le dernier mois compte le plus, les mois anciens de moins en moins. Le lissage simple ne suit qu’un niveau, mis à jour avec un paramètre alpha compris entre 0 et 1 : il prévoit une ligne plate. La méthode de Holt ajoute une tendance, mise à jour avec beta : la prévision devient une droite. La méthode de Holt-Winters ajoute une saisonnalité, mise à jour avec gamma, additive ou multiplicative : la prévision reproduit le motif annuel. Plus un paramètre est proche de 1, plus sa composante réagit aux dernières observations ; proche de 0, elle reste presque figée. Les paramètres sont choisis automatiquement en minimisant l’erreur de prévision à un mois sur les données d’apprentissage. Pour juger honnêtement le modèle, on l’ajuste sur 1949 à 1958 et on compare sa prévision aux deux années suivantes, qu’il n’a jamais vues.',
            'when_to_use' => [
                'Vous voulez une prévision rapide, robuste et facile à expliquer pour une série régulière.',
                'La série a une tendance et une saisonnalité stables : Holt-Winters est alors un concurrent sérieux des modèles SARIMA.',
                'Vous devez prévoir automatiquement de nombreuses séries (stocks de produits, effectifs).',
            ],
            'when_to_avoid' => [
                'La série dépend fortement de variables extérieures (prix, promotions, météo) : le lissage n’utilise que le passé de la série.',
                'Vous avez besoin d’intervalles de prévision rigoureux et de tests sur les paramètres : préférez un modèle d’état (ETS) ou un SARIMA.',
                'Les données ont des ruptures ou moins de deux saisons d’historique : la saisonnalité ne peut pas être estimée.',
            ],
            'result_reading' => 'L’apprentissage compte 120 mois et le test 24. Le lissage simple prend alpha = 1 : il recopie le dernier mois connu (décembre 1958) sur deux ans, d’où une MAE (erreur absolue moyenne) de 115.25 milliers de passagers et un MAPE (erreur absolue moyenne en pourcentage) de 23.6 %. La méthode de Holt ajoute une tendance : MAE de 91.6 et MAPE de 18.4 % en Python, 73.0 et 14.5 % en R, mais elle ignore toujours l’été. Holt-Winters multiplicatif divise l’erreur par trois à quatre : MAE de 29.0 et MAPE de 6.4 % en Python (32.9 et 7.3 % en R). Son gamma élevé (0.636 en Python, 1 en R) signifie que le motif saisonnier est fortement mis à jour par la dernière année observée ; son beta proche de 0 indique une pente presque fixe. Pour juillet 1960, Holt-Winters prévoit 569 milliers (563 en R) pour 622 observés : la prévision sous-estime le pic de 1960, année de forte croissance. Les paramètres diffèrent entre Python et R, car les deux logiciels n’utilisent ni les mêmes valeurs de départ ni le même optimiseur, mais le classement des trois méthodes est le même.',
            'report_sentence' => 'Ajusté sur 1949-1958, le lissage de Holt-Winters à saisonnalité multiplicative prévoit le trafic de 1959-1960 avec une erreur absolue moyenne de 29 milliers de passagers (MAPE = 6,4 %), contre 18,4 % pour la méthode de Holt et 23,6 % pour le lissage simple.',
            'common_errors' => [
                'Évaluer le modèle sur les mois qui ont servi à l’ajuster : l’erreur est alors trop optimiste.',
                'Tirer les mois de test au hasard : en série temporelle, le test doit être la fin de la série, jamais un mélange.',
                'Choisir une saisonnalité additive alors que l’amplitude grandit avec le niveau.',
                'Utiliser le lissage simple sur une série avec tendance : la prévision plate prend un retard qui grandit avec l’horizon.',
                'Se fier au MAPE quand la série contient des valeurs proches de zéro : le pourcentage explose.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-statsmodels', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
Apprentissage : 120 mois | test : 24 mois
      modele  alpha  beta  gamma     MAE  MAPE_%
      simple  1.000   NaN    NaN 115.250  23.577
        holt  1.000   0.0    NaN  91.616  18.408
holt_winters  0.364   0.0  0.636  28.977   6.391
Holt-Winters, juillet 1960 : prévu 569 | observé 622
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from statsmodels.tsa.holtwinters import ExponentialSmoothing

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].asfreq("MS").astype(float)

# On apprend sur 1949-1958 et on garde 1959-1960 pour juger la prévision (jamais mélangé).
apprentissage, test = serie[:"1958-12"], serie["1959-01":]
print("Apprentissage :", len(apprentissage), "mois | test :", len(test), "mois")

modeles = {
    "simple": ExponentialSmoothing(apprentissage),                     # niveau seul
    "holt": ExponentialSmoothing(apprentissage, trend="add"),          # niveau + tendance
    "holt_winters": ExponentialSmoothing(apprentissage, trend="add", seasonal="mul",
                                         seasonal_periods=12),         # + saisonnalité
}
lignes, previsions = [], {}
for nom, modele in modeles.items():
    ajuste = modele.fit()
    previsions[nom] = ajuste.forecast(len(test))  # 24 mois d'un coup, sans voir le test
    erreurs = test - previsions[nom]
    lignes.append({"modele": nom,
                   "alpha": ajuste.params["smoothing_level"],
                   "beta": ajuste.params["smoothing_trend"],
                   "gamma": ajuste.params["smoothing_seasonal"],
                   "MAE": erreurs.abs().mean(),
                   "MAPE_%": (erreurs.abs() / test).mean() * 100})
print(pd.DataFrame(lignes).round(3).to_string(index=False))
print("Holt-Winters, juillet 1960 : prévu", round(previsions["holt_winters"]["1960-07-01"]),
      "| observé", int(test["1960-07-01"]))
PY,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'Série mensuelle datée, convertie en nombres décimaux (astype(float)) comme l’attendent les modèles.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Couper dans l’ordre du temps', 'explanation' => 'L’apprentissage va jusqu’à décembre 1958, le test commence en janvier 1959. On ne mélange jamais les mois : le modèle ne doit rien savoir du futur.', 'line_start' => 8, 'line_end' => 10],
                        ['title' => 'Définir les trois méthodes', 'explanation' => 'Sans option, ExponentialSmoothing est un lissage simple. trend="add" ajoute une tendance (Holt). seasonal="mul" avec seasonal_periods=12 ajoute une saisonnalité multiplicative (Holt-Winters), choisie parce que l’amplitude grandit avec le niveau.', 'line_start' => 12, 'line_end' => 17],
                        ['title' => 'Ajuster, prévoir et mesurer', 'explanation' => 'fit estime alpha, beta et gamma sur l’apprentissage seulement. forecast prévoit les 24 mois d’un coup. On calcule la MAE (moyenne des écarts absolus, en milliers de passagers) et le MAPE (moyenne des écarts relatifs, en %). Un paramètre absent du modèle apparaît comme NaN.', 'line_start' => 18, 'line_end' => 28],
                        ['title' => 'Afficher', 'explanation' => 'Le tableau compare les trois méthodes ; la dernière instruction confronte la prévision de juillet 1960 à la réalité.', 'line_start' => 29, 'line_end' => 31],
                    ],
                    'parameters' => [
                        ['name' => 'trend', 'role' => 'Type de tendance : None (aucune), "add" (additive), "mul" (multiplicative).', 'effect_if_increased' => 'Une tendance prolongée sur un long horizon peut devenir irréaliste ; damped_trend=True l’amortit.', 'starting_value' => '"add"'],
                        ['name' => 'seasonal', 'role' => 'Type de saisonnalité : None, "add" ou "mul".', 'effect_if_increased' => '"mul" convient quand l’amplitude saisonnière grandit avec le niveau.', 'starting_value' => '"mul" pour cette série'],
                        ['name' => 'seasonal_periods', 'role' => 'Nombre d’observations par saison.', 'effect_if_increased' => 'Une mauvaise valeur produit un motif saisonnier faux.', 'starting_value' => '12'],
                        ['name' => 'steps (de forecast)', 'role' => 'Horizon de prévision, en mois.', 'effect_if_increased' => 'Plus l’horizon est long, plus l’erreur grandit.', 'starting_value' => 'len(test), soit 24'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Apprentissage : 120 mois | test : 24 mois
       modele alpha  beta gamma     MAE MAPE_pct
       simple 1.000    NA    NA 115.252   23.578
         holt 1.000 0.006    NA  72.996   14.530
 holt_winters 0.309 0.029     1  32.865    7.257
Holt-Winters, juillet 1960 : prévu 563 | observé 622
OUTPUT,
                    'code' => <<<'R'
donnees <- read.csv("passagers_aeriens.csv")
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)

# On apprend sur 1949-1958 et on garde 1959-1960 pour juger la prévision (jamais mélangé).
apprentissage <- window(serie, end = c(1958, 12))
test <- window(serie, start = c(1959, 1))
cat("Apprentissage :", length(apprentissage), "mois | test :", length(test), "mois\n")

modeles <- list(
  simple = HoltWinters(apprentissage, beta = FALSE, gamma = FALSE),        # niveau seul
  holt = HoltWinters(apprentissage, gamma = FALSE),                        # niveau + tendance
  holt_winters = HoltWinters(apprentissage, seasonal = "multiplicative")   # + saisonnalité
)
previsions <- lapply(modeles, function(m) predict(m, n.ahead = length(test)))
tableau <- do.call(rbind, lapply(names(modeles), function(nom) {
  m <- modeles[[nom]]
  erreurs <- test - previsions[[nom]]
  non_utilise <- function(x) if (isFALSE(x)) NA else as.numeric(x) # FALSE : composante absente
  data.frame(modele = nom, alpha = as.numeric(m$alpha), beta = non_utilise(m$beta),
             gamma = non_utilise(m$gamma), MAE = mean(abs(erreurs)), MAPE_pct = mean(abs(erreurs) / test) * 100)
}))
tableau[, -1] <- round(tableau[, -1], 3)
print(tableau, row.names = FALSE)
cat("Holt-Winters, juillet 1960 : prévu", round(previsions$holt_winters[19]), "| observé", test[19], "\n")
R,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'ts déclare une série mensuelle à partir de janvier 1949.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Couper dans l’ordre du temps', 'explanation' => 'window découpe une série ts par dates : jusqu’à décembre 1958 pour l’apprentissage, à partir de janvier 1959 pour le test.', 'line_start' => 4, 'line_end' => 7],
                        ['title' => 'Définir les trois méthodes', 'explanation' => 'HoltWinters couvre les trois cas : beta = FALSE et gamma = FALSE donnent le lissage simple, gamma = FALSE seul la méthode de Holt, et seasonal = "multiplicative" un Holt-Winters complet.', 'line_start' => 9, 'line_end' => 13],
                        ['title' => 'Prévoir et mesurer', 'explanation' => 'predict avec n.ahead = 24 prévoit les deux années de test. Pour chaque modèle, on calcule MAE et MAPE ; une composante absente vaut FALSE dans l’objet, qu’on remplace par NA pour l’affichage.', 'line_start' => 14, 'line_end' => 23],
                        ['title' => 'Comparer un mois précis', 'explanation' => 'Juillet 1960 est le 19e mois du test (12 mois de 1959 plus 7).', 'line_start' => 24, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'beta / gamma', 'role' => 'FALSE retire la tendance (beta) ou la saisonnalité (gamma) ; laissés vides, ils sont estimés.', 'effect_if_increased' => 'Fixer une valeur proche de 1 rend la composante très réactive aux derniers mois.', 'starting_value' => 'Estimés (non précisés)'],
                        ['name' => 'seasonal', 'role' => '"additive" ou "multiplicative".', 'effect_if_increased' => '"multiplicative" convient quand l’amplitude grandit avec le niveau.', 'starting_value' => '"multiplicative" pour cette série'],
                        ['name' => 'n.ahead', 'role' => 'Horizon de prévision, en mois.', 'effect_if_increased' => 'Plus l’horizon est long, plus l’erreur grandit.', 'starting_value' => 'length(test), soit 24'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'arima-sarima',
            'title' => 'ARIMA et SARIMA',
            'level' => 'intermediaire',
            'summary' => 'Ajuster le modèle airline SARIMA(0,1,1)(0,1,1)12 sur le log du trafic aérien, vérifier ses résidus avec Ljung-Box et prévoir deux ans avec un intervalle.',
            'principle' => 'Un modèle ARIMA(p,d,q) décrit une série avec trois briques. I (intégré) : on différencie d fois pour rendre la série stationnaire. AR (autorégressif, d’ordre p) : la valeur dépend des p valeurs précédentes. MA (moyenne mobile, d’ordre q) : la valeur dépend des q dernières erreurs de prévision. Le SARIMA ajoute les mêmes briques à l’échelle de la saison, notées (P,D,Q) avec une période de 12 mois. Le modèle « airline » SARIMA(0,1,1)(0,1,1)12, appliqué au log du trafic, est un grand classique : une différence simple, une différence saisonnière, un terme MA(1) et un terme MA saisonnier, exactement ce que suggéraient les fiches sur la stationnarité et sur l’ACF. Après l’ajustement, on vérifie que les résidus n’ont plus d’autocorrélation (test de Ljung-Box, dont l’hypothèse nulle est « pas d’autocorrélation ») ; on prévoit ensuite sur l’échelle log et on revient aux passagers avec l’exponentielle, intervalle compris.',
            'when_to_use' => [
                'La série, une fois différenciée, a une structure d’autocorrélation nette (pics dans l’ACF ou la PACF).',
                'Vous avez besoin d’intervalles de prévision et de coefficients accompagnés de leur incertitude.',
                'Vous voulez un modèle de référence reconnu pour une série mensuelle avec tendance et saisonnalité.',
            ],
            'when_to_avoid' => [
                'La série est très courte (moins de 4 ou 5 saisons) : les termes saisonniers sont mal estimés.',
                'La saisonnalité est multiple ou très longue (données horaires avec cycles journaliers et hebdomadaires) : préférez des modèles dédiés.',
                'Des ruptures, des valeurs atypiques ou des variables extérieures dominent la dynamique : ajoutez des régresseurs ou changez de modèle.',
            ],
            'result_reading' => 'Les deux coefficients sont négatifs et identiques en Python et en R à l’arrondi près : MA(1) = -0.342 et MA saisonnier = -0.541 (ma.L1 et ma.S.L12 en Python, ma1 et sma1 en R) ; la variance du bruit (sigma2) vaut 0.0014 sur l’échelle log et l’AIC -389.0. Le test de Ljung-Box, calculé sur les résidus après les 13 mois d’amorçage, donne p = 0.809 au retard 12 et p = 0.707 au retard 24 en Python (0.818 et 0.71 en R) : on ne détecte pas d’autocorrélation restante, les résidus se comportent comme un bruit blanc. Sur 1959-1960, la prévision a une MAE de 39.4 milliers de passagers, une RMSE de 43.2 et un MAPE de 8.5 %. Pour juillet 1960, elle annonce 542 milliers avec un intervalle à 95 % de 418 à 703 (417 à 705 en R), alors que 622 ont été observés : la prévision est trop basse, mais la réalité reste dans l’intervalle, comme pour les 24 mois du test. Le graphique le montre : la courbe prévue reproduit bien la forme saisonnière mais reste sous la réalité, car le trafic a accéléré en 1959-1960. Sur cette seule période, Holt-Winters faisait un peu mieux (MAPE de 6.4 %) : une seule fenêtre de test ne suffit pas pour départager deux modèles, la fiche sur l’évaluation d’une prévision le fait sur plusieurs origines. En R, auto.arima, qui explore lui-même de nombreux ordres, retrouve exactement le modèle airline.',
            'report_sentence' => 'Le modèle SARIMA(0,1,1)(0,1,1)12 ajusté au logarithme du trafic de 1949-1958 (MA(1) = -0,34 ; MA saisonnier = -0,54) laisse des résidus sans autocorrélation détectable (Ljung-Box à 24 retards : p = 0,71) et prévoit 1959-1960 avec un MAPE de 8,5 % ; les 24 valeurs observées se situent dans l’intervalle de prévision à 95 %.',
            'common_errors' => [
                'Ajuster un ARMA sur une série non stationnaire sans différencier (d = 0 alors qu’il faut d = 1).',
                'Oublier de revenir à l’échelle d’origine après le log, ou transformer les bornes de l’intervalle mais pas la prévision.',
                'Juger le modèle sur l’AIC seul sans vérifier les résidus (Ljung-Box, ACF des résidus).',
                'Comparer les AIC de modèles avec des différenciations différentes : ils ne portent pas sur les mêmes données.',
                'Lire l’intervalle de prévision à 95 % comme une garantie : il suppose que le futur se comporte comme le passé.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => null,
            'taxonomies' => ['domaine-series-temporelles', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-statsmodels', 'outil-matplotlib', 'outil-forecast'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'numpy', 'statsmodels', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
ma.L1      -0.3423
ma.S.L12   -0.5406
sigma2      0.0014
dtype: float64
AIC : -389.01
    lb_stat  lb_pvalue
12    6.073      0.809
24   17.987      0.707
MAE : 39.44 | RMSE : 43.18 | MAPE : 8.52 %
Juillet 1960 : prévu 542 | IC 95 % [ 418 ; 703 ] | observé 622
Mois observés dans l'intervalle à 95 % : 24 sur 24
OUTPUT,
                    'figure' => 'arima-sarima-py.png',
                    'figure_alt' => 'Courbe grise du trafic mensuel de 1949 à 1958, puis, pour 1959-1960, la réalité en orange, la prévision SARIMA en pointillés bleus et une bande bleutée d’intervalle à 95 %. La prévision reproduit les pics d’été mais reste un peu sous la réalité, qui ne sort jamais de la bande.',
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from statsmodels.tsa.statespace.sarimax import SARIMAX
from statsmodels.stats.diagnostic import acorr_ljungbox

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].asfreq("MS").astype(float)
apprentissage, test = serie[:"1958-12"], serie["1959-01":]

# Modèle « airline » : SARIMA(0,1,1)(0,1,1)12 sur le log des passagers.
modele = SARIMAX(np.log(apprentissage), order=(0, 1, 1), seasonal_order=(0, 1, 1, 12)).fit(disp=False)
print(modele.params.round(4))
print("AIC :", round(modele.aic, 2))

# Diagnostic : les résidus doivent ressembler à un bruit blanc (Ljung-Box non significatif).
residus = modele.resid[13:]  # les 13 premiers résidus servent à amorcer les différences
print(acorr_ljungbox(residus, lags=[12, 24], model_df=2).round(3))

# Prévision de 24 mois, puis retour à l'échelle des passagers avec exp.
prevision = modele.get_forecast(steps=len(test))
moyenne = np.exp(prevision.predicted_mean)
intervalle = np.exp(prevision.conf_int(alpha=0.05))
erreurs = test - moyenne
print("MAE :", round(erreurs.abs().mean(), 2), "| RMSE :", round(np.sqrt((erreurs ** 2).mean()), 2),
      "| MAPE :", round((erreurs.abs() / test).mean() * 100, 2), "%")
print("Juillet 1960 : prévu", round(moyenne["1960-07-01"]), "| IC 95 % [", round(intervalle.loc["1960-07-01"].iloc[0]),
      ";", round(intervalle.loc["1960-07-01"].iloc[1]), "] | observé", int(test["1960-07-01"]))
dedans = ((test >= intervalle.iloc[:, 0]) & (test <= intervalle.iloc[:, 1])).sum()
print("Mois observés dans l'intervalle à 95 % :", dedans, "sur", len(test))

fig, ax = plt.subplots(figsize=(8, 4.2))
ax.plot(apprentissage.index, apprentissage.values, color="#64748b", label="Historique 1949-1958")
ax.plot(test.index, test.values, color="#c2410c", label="Réalité 1959-1960")
ax.plot(moyenne.index, moyenne.values, color="#0891b2", linestyle="--", label="Prévision SARIMA")
ax.fill_between(moyenne.index, intervalle.iloc[:, 0], intervalle.iloc[:, 1], color="#0891b2", alpha=0.2,
                label="Intervalle à 95 %")
ax.set_title("SARIMA reproduit la saisonnalité ; la réalité reste dans l'intervalle à 95 %")
ax.set_xlabel("Mois")
ax.set_ylabel("Passagers (milliers)")
ax.legend(loc="upper left")
plt.savefig("arima-sarima-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Charger et couper la série', 'explanation' => 'Série mensuelle datée avec sa fréquence déclarée (sans elle, statsmodels avertirait qu’il ne connaît pas la fréquence), puis coupure apprentissage 1949-1958 et test 1959-1960.', 'line_start' => 1, 'line_end' => 12],
                        ['title' => 'Ajuster le modèle airline', 'explanation' => 'SARIMAX reçoit le log de l’apprentissage. order=(0, 1, 1) signifie p = 0, d = 1, q = 1 ; seasonal_order=(0, 1, 1, 12) signifie P = 0, D = 1, Q = 1 sur une période de 12. disp=False masque le suivi de l’optimisation. params donne les coefficients et la variance du bruit (sigma2).', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Vérifier les résidus', 'explanation' => 'Les 13 premiers résidus (1 + 12 mois de différenciation) ne sont pas de vraies erreurs de prévision : on les écarte. acorr_ljungbox teste l’absence d’autocorrélation sur 12 et 24 retards ; model_df=2 retire les deux coefficients estimés des degrés de liberté.', 'line_start' => 19, 'line_end' => 21],
                        ['title' => 'Prévoir et mesurer', 'explanation' => 'get_forecast prévoit 24 mois sur l’échelle log ; np.exp ramène la prévision et les bornes de l’intervalle en milliers de passagers. On calcule MAE, RMSE et MAPE, on détaille juillet 1960, puis on compte les mois réels situés dans l’intervalle.', 'line_start' => 23, 'line_end' => 33],
                        ['title' => 'Tracer historique, prévision et intervalle', 'explanation' => 'Trois courbes et une bande : l’historique en gris, la réalité du test en orange, la prévision en pointillés et l’intervalle à 95 % en bande transparente (fill_between).', 'line_start' => 35, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'order', 'role' => 'Ordres non saisonniers (p, d, q) : autorégressif, différenciation, moyenne mobile.', 'effect_if_increased' => 'Des ordres plus grands rendent le modèle plus souple mais plus instable et plus difficile à estimer.', 'starting_value' => '(0, 1, 1)'],
                        ['name' => 'seasonal_order', 'role' => 'Ordres saisonniers (P, D, Q, période).', 'effect_if_increased' => 'Une seconde différence saisonnière (D = 2) est rarement utile et dégrade souvent la prévision.', 'starting_value' => '(0, 1, 1, 12)'],
                        ['name' => 'lags / model_df (de acorr_ljungbox)', 'role' => 'Retards testés et nombre de coefficients estimés à retirer des degrés de liberté.', 'effect_if_increased' => 'Plus de retards testent une autocorrélation plus lointaine mais diluent un effet court.', 'starting_value' => '[12, 24] et 2'],
                        ['name' => 'alpha (de conf_int)', 'role' => 'Risque de l’intervalle de prévision : 0.05 donne un intervalle à 95 %.', 'effect_if_increased' => 'Un alpha plus grand donne un intervalle plus étroit mais moins sûr.', 'starting_value' => '0.05'],
                    ],
                ],
                [
                    'slug' => 'r-forecast',
                    'language' => 'r',
                    'libraries' => ['forecast', 'stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2', 'forecast 8.24.0'],
                    'tested_versions' => ['R 4.5.2', 'forecast 8.24.0'],
                    'sample_output' => <<<'OUTPUT'
    ma1    sma1
-0.3424 -0.5405
sigma2 : 0.0014 | AIC : -389.02
Ljung-Box, retard 12 : Q = 5.968 | p = 0.818
Ljung-Box, retard 24 : Q = 17.925 | p = 0.71
  MAE  RMSE  MAPE
39.45 43.18  8.52
Juillet 1960 : prévu 542 | IC 95 % [ 417 ; 705 ] | observé 622
Mois observés dans l'intervalle à 95 % : 24 sur 24
auto.arima propose : ARIMA(0,1,1)(0,1,1)[12] | AIC : -389.02
OUTPUT,
                    'figure' => 'arima-sarima-r.png',
                    'figure_alt' => 'Trafic mensuel de 1949 à 1958 en gris, puis, pour 1959-1960, la réalité en orange, la prévision SARIMA en pointillés bleus et l’intervalle à 95 % en bande bleu clair. La réalité dépasse un peu la prévision aux pics d’été mais reste dans la bande.',
                    'code' => <<<'R'
suppressPackageStartupMessages(library(forecast))

donnees <- read.csv("passagers_aeriens.csv")
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)
apprentissage <- window(serie, end = c(1958, 12))
test <- window(serie, start = c(1959, 1))

# Modèle « airline » : SARIMA(0,1,1)(0,1,1)12 sur le log des passagers.
modele <- Arima(apprentissage, order = c(0, 1, 1), seasonal = c(0, 1, 1), lambda = 0) # lambda = 0 : log
print(round(coef(modele), 4))
cat("sigma2 :", round(modele$sigma2, 4), "| AIC :", round(modele$aic, 2), "\n")

# Diagnostic : les résidus doivent ressembler à un bruit blanc (Ljung-Box non significatif).
residus <- window(residuals(modele), start = c(1950, 2)) # 13 premiers mois : amorçage des différences
for (k in c(12, 24)) {
  lb <- Box.test(residus, lag = k, type = "Ljung-Box", fitdf = 2)
  cat("Ljung-Box, retard", k, ": Q =", round(lb$statistic, 3), "| p =", round(lb$p.value, 3), "\n")
}

# Prévision de 24 mois ; avec lambda = 0, forecast revient seul à l'échelle des passagers.
prevision <- forecast(modele, h = length(test), level = 95)
print(round(accuracy(prevision, test)["Test set", c("MAE", "RMSE", "MAPE")], 2))
cat("Juillet 1960 : prévu", round(prevision$mean[19]), "| IC 95 % [", round(prevision$lower[19]), ";",
    round(prevision$upper[19]), "] | observé", test[19], "\n")
dedans <- sum(test >= prevision$lower & test <= prevision$upper)
cat("Mois observés dans l'intervalle à 95 % :", dedans, "sur", length(test), "\n")

# Comparaison : auto.arima cherche lui-même les ordres en minimisant l'AICc.
auto <- auto.arima(apprentissage, lambda = 0)
cat("auto.arima propose :", as.character(auto), "| AIC :", round(auto$aic, 2), "\n")

png("arima-sarima-r.png", width = 880, height = 460, res = 110)
plot(prevision, main = "SARIMA reproduit la saisonnalité ; la réalité reste dans l'intervalle à 95 %",
     xlab = "Mois", ylab = "Passagers (milliers)", col = "#64748b", fcol = "#0891b2", flty = 2, flwd = 2,
     shadecols = "#bae6fd", cex.main = 0.95)
lines(test, col = "#c2410c", lwd = 2)
legend("topleft", legend = c("Historique 1949-1958", "Réalité 1959-1960", "Prévision SARIMA", "Intervalle à 95 %"),
       col = c("#64748b", "#c2410c", "#0891b2", "#bae6fd"), lwd = c(1, 2, 2, 8), lty = c(1, 1, 2, 1), bty = "n")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Charger et couper la série', 'explanation' => 'forecast fournit Arima, forecast, accuracy et auto.arima. window coupe la série en apprentissage (1949-1958) et test (1959-1960).', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Ajuster le modèle airline', 'explanation' => 'Arima ajuste le SARIMA ; lambda = 0 demande une transformation de Box-Cox d’exposant 0, c’est-à-dire le log, et mémorise ce choix pour revenir automatiquement aux passagers lors de la prévision. coef donne ma1 et sma1, sigma2 la variance du bruit sur l’échelle log.', 'line_start' => 8, 'line_end' => 11],
                        ['title' => 'Vérifier les résidus', 'explanation' => 'On écarte les 13 premiers résidus (amorçage des différences) en démarrant en février 1950. Box.test avec type = "Ljung-Box" teste l’absence d’autocorrélation ; fitdf = 2 retire les deux coefficients estimés des degrés de liberté.', 'line_start' => 13, 'line_end' => 18],
                        ['title' => 'Prévoir et mesurer', 'explanation' => 'forecast prévoit 24 mois avec un intervalle à 95 %, déjà en milliers de passagers. accuracy compare la prévision au test et renvoie MAE, RMSE et MAPE. Juillet 1960 est le 19e mois du test.', 'line_start' => 20, 'line_end' => 26],
                        ['title' => 'Comparer avec auto.arima', 'explanation' => 'auto.arima teste de nombreuses combinaisons d’ordres et garde celle qui minimise l’AICc (AIC corrigé pour les petits échantillons). as.character affiche le modèle retenu sous sa forme usuelle.', 'line_start' => 28, 'line_end' => 30],
                        ['title' => 'Tracer historique, prévision et intervalle', 'explanation' => 'plot sur un objet forecast dessine l’historique, la prévision (fcol, flty) et la bande d’intervalle (shadecols). lines ajoute la réalité du test, legend la légende.', 'line_start' => 32, 'line_end' => 39],
                    ],
                    'parameters' => [
                        ['name' => 'order / seasonal', 'role' => 'Ordres non saisonniers (p, d, q) et saisonniers (P, D, Q) ; la période vient de frequency = 12.', 'effect_if_increased' => 'Des ordres plus grands rendent le modèle plus souple mais plus instable.', 'starting_value' => 'c(0, 1, 1) et c(0, 1, 1)'],
                        ['name' => 'lambda', 'role' => 'Transformation de Box-Cox appliquée avant l’ajustement ; 0 correspond au log, NULL à aucune transformation.', 'effect_if_increased' => 'Une valeur entre 0 et 1 donne une transformation intermédiaire entre le log et l’échelle brute.', 'starting_value' => '0'],
                        ['name' => 'fitdf (de Box.test)', 'role' => 'Nombre de coefficients estimés, retiré des degrés de liberté du test.', 'effect_if_increased' => 'Oublier fitdf rend le test un peu trop indulgent.', 'starting_value' => 'p + q + P + Q, soit 2'],
                        ['name' => 'h / level', 'role' => 'Horizon de prévision et niveau de confiance de l’intervalle.', 'effect_if_increased' => 'Un horizon plus long ou un niveau plus élevé élargissent l’intervalle.', 'starting_value' => '24 et 95'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'evaluer-prevision',
            'title' => 'Évaluer une prévision : validation glissante, MAE, RMSE, MAPE, MASE',
            'level' => 'intermediaire',
            'summary' => 'Mesurer la qualité d’une prévision sans tricher : validation glissante dans l’ordre du temps, MAE, RMSE, MAPE et MASE, et comparaison avec la prévision naïve saisonnière.',
            'principle' => 'Une prévision se juge sur des données que le modèle n’a pas vues, en respectant l’ordre du temps : on n’apprend jamais avec le futur pour prévoir le passé, et on ne mélange jamais les mois au hasard. Un seul découpage apprentissage et test est fragile, car une année particulière peut favoriser un modèle. La validation glissante (rolling origin, origine glissante) répète l’exercice : on apprend jusqu’à fin 1955 et on prévoit 1956, puis on apprend jusqu’à fin 1956 et on prévoit 1957, et ainsi de suite ; on fait ensuite la moyenne des erreurs. La MAE (erreur absolue moyenne) s’exprime dans l’unité de la série ; la RMSE (racine de l’erreur quadratique moyenne) pénalise davantage les grosses erreurs ; le MAPE exprime l’erreur en pourcentage de la valeur réelle. La MASE (mean absolute scaled error, erreur absolue moyenne normalisée) divise la MAE par l’erreur habituelle de la prévision naïve saisonnière sur le passé : une MASE inférieure à 1 signifie que le modèle fait mieux que « recopier le même mois de l’an dernier ». Cette prévision naïve est le point de comparaison minimal de tout modèle.',
            'when_to_use' => [
                'Vous devez choisir entre plusieurs méthodes de prévision (naïve, lissage, SARIMA) sur des bases solides.',
                'Vous voulez annoncer une erreur de prévision réaliste à ceux qui utiliseront les chiffres.',
                'Vous comparez des séries d’unités ou de niveaux différents : MAPE et MASE sont sans unité.',
            ],
            'when_to_avoid' => [
                'Une validation croisée classique à plis aléatoires : elle mélange passé et futur et donne des erreurs trop optimistes.',
                'Le MAPE quand la série approche zéro (ventes rares, températures) : préférez la MASE, qui divise par une échelle stable.',
                'Un historique très court : chaque origine laisse trop peu de données pour ajuster le modèle ; réduisez l’horizon ou le nombre d’origines.',
            ],
            'result_reading' => 'Le premier tableau donne le MAPE de chaque origine, nommée par le dernier mois connu. SARIMA bat la prévision naïve saisonnière quatre années sur cinq : 1.73 % contre 13.49 % pour 1956, 1.66 % contre 10.76 % pour 1957, 6.75 % contre 11.06 % pour 1959 et 2.90 % contre 9.99 % pour 1960. Pour 1958 (origine 1957-12), c’est l’inverse : 3.14 % pour la naïve contre 7.61 % (7.60 en R) pour SARIMA, car le trafic de 1958 a stagné et ressemblait à celui de 1957, alors que SARIMA prolongeait la croissance. Une évaluation sur cette seule année aurait conduit à la mauvaise conclusion. En moyenne sur les cinq origines, SARIMA obtient une MAE de 16.5 milliers de passagers contre 38.4, une RMSE de 19.1 contre 40.7 et un MAPE de 4.1 % contre 9.7 %. Sa MASE de 0.559 signifie que son erreur vaut un peu plus de la moitié de l’erreur habituelle de la naïve saisonnière sur le passé. La naïve elle-même a une MASE de 1.334, supérieure à 1, car les années testées ont varié plus fortement que les années d’apprentissage. Python et R donnent les mêmes valeurs, aux arrondis près.',
            'report_sentence' => 'Évalué par validation glissante sur cinq origines annuelles (prévisions à 12 mois de 1956 à 1960), le modèle SARIMA(0,1,1)(0,1,1)12 obtient un MAPE moyen de 4,1 % et une MASE de 0,56, contre 9,7 % et 1,33 pour la prévision naïve saisonnière.',
            'common_errors' => [
                'Évaluer avec des plis aléatoires (KFold, cross_val_score) au lieu d’une validation qui respecte l’ordre du temps.',
                'Choisir la transformation, les ordres ou les paramètres sur toute la série, puis « tester » sur sa fin : le futur a déjà servi.',
                'Annoncer une seule erreur sur une seule année de test, sans regarder sa variation d’une origine à l’autre.',
                'Comparer des MAE de séries différentes : utilisez le MAPE ou la MASE, qui sont sans unité.',
                'Oublier la référence naïve : un modèle complexe qui ne bat pas « le même mois l’an dernier » n’apporte rien.',
            ],
            'program_part' => 'Partie 8 : Séries temporelles',
            'visualization' => 'cross-validation',
            'taxonomies' => ['domaine-series-temporelles', 'domaine-evaluation', 'objectif-prevoir', 'etape-evaluer', 'outil-statsmodels', 'outil-pandas', 'outil-forecast'],
            'variants' => [
                [
                    'slug' => 'python-statsmodels',
                    'language' => 'python',
                    'libraries' => ['pandas', 'numpy', 'statsmodels'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0'],
                    'sample_output' => <<<'OUTPUT'
modele   naive_saison  sarima
origine
1955-12         13.49    1.73
1956-12         10.76    1.66
1957-12          3.14    7.61
1958-12         11.06    6.75
1959-12          9.99    2.90
                 MAE    RMSE   MAPE   MASE
modele
naive_saison  38.433  40.727  9.685  1.334
sarima        16.453  19.067  4.131  0.559
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from statsmodels.tsa.statespace.sarimax import SARIMAX

donnees = pd.read_csv("passagers_aeriens.csv")
donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].asfreq("MS").astype(float)

def mesures(reel, prevu, passe):
    erreurs = reel - prevu
    echelle = passe.diff(12).abs().mean()  # erreur moyenne de la naïve saisonnière sur le passé
    return {"MAE": erreurs.abs().mean(), "RMSE": np.sqrt((erreurs ** 2).mean()),
            "MAPE": (erreurs.abs() / reel).mean() * 100, "MASE": erreurs.abs().mean() / echelle}

lignes = []
# Validation glissante : l'origine avance d'un an, on prévoit toujours les 12 mois suivants.
for fin in ["1955-12", "1956-12", "1957-12", "1958-12", "1959-12"]:
    passe = serie[:fin]
    futur = serie[pd.Timestamp(fin) + pd.offsets.MonthBegin(1):].iloc[:12]
    naive = pd.Series(passe.iloc[-12:].values, index=futur.index)  # même mois, un an plus tôt
    sarima = SARIMAX(np.log(passe), order=(0, 1, 1), seasonal_order=(0, 1, 1, 12)).fit(disp=False)
    prevu = np.exp(sarima.forecast(12))
    for nom, valeurs in [("naive_saison", naive), ("sarima", prevu)]:
        lignes.append({"origine": fin, "modele": nom, **mesures(futur, valeurs, passe)})

resultats = pd.DataFrame(lignes)
print(resultats.pivot(index="origine", columns="modele", values="MAPE").round(2))
print(resultats.groupby("modele")[["MAE", "RMSE", "MAPE", "MASE"]].mean().round(3))
PY,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'Série mensuelle datée avec sa fréquence, en nombres décimaux.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Définir les quatre mesures', 'explanation' => 'MAE : moyenne des écarts absolus. RMSE : racine de la moyenne des carrés des écarts, sensible aux grosses erreurs. MAPE : moyenne des écarts relatifs, en %. MASE : MAE divisée par l’échelle, c’est-à-dire l’écart absolu moyen entre chaque mois et le même mois de l’année précédente, calculé sur le passé seulement.', 'line_start' => 9, 'line_end' => 13],
                        ['title' => 'Faire avancer l’origine', 'explanation' => 'Pour chaque origine, passe contient tout jusqu’au dernier mois connu et futur les 12 mois suivants (MonthBegin(1) avance d’un mois). La naïve saisonnière recopie les 12 derniers mois connus. Le SARIMA airline est réajusté à chaque origine sur le seul passé, puis on revient à l’échelle des passagers avec exp.', 'line_start' => 15, 'line_end' => 24],
                        ['title' => 'Résumer', 'explanation' => 'pivot range le MAPE par origine et par modèle pour voir la variation d’une année à l’autre ; groupby(...).mean() donne l’erreur moyenne de chaque modèle sur les cinq origines.', 'line_start' => 26, 'line_end' => 28],
                    ],
                    'parameters' => [
                        ['name' => 'origines (fin)', 'role' => 'Derniers mois connus à chaque répétition ; l’origine avance d’un an.', 'effect_if_increased' => 'Plus d’origines donnent une moyenne plus stable mais demandent plus de calcul et laissent moins d’historique aux premières.', 'starting_value' => '5 origines annuelles'],
                        ['name' => 'horizon', 'role' => 'Nombre de mois prévus après chaque origine (forecast(12), iloc[:12]).', 'effect_if_increased' => 'Un horizon plus long donne des erreurs plus grandes ; choisissez celui qui servira réellement.', 'starting_value' => '12'],
                        ['name' => 'période de la MASE', 'role' => 'Décalage de la prévision naïve de référence (diff(12)) ; 1 pour une série sans saison.', 'effect_if_increased' => 'Une période fausse change l’échelle et rend la MASE difficile à lire.', 'starting_value' => '12'],
                    ],
                ],
                [
                    'slug' => 'r-forecast',
                    'language' => 'r',
                    'libraries' => ['forecast'],
                    'target_versions' => ['R 4.5.2', 'forecast 8.24.0'],
                    'tested_versions' => ['R 4.5.2', 'forecast 8.24.0'],
                    'sample_output' => <<<'OUTPUT'
         modele
origine   naive_saison sarima
  1955-12        13.49   1.73
  1956-12        10.76   1.66
  1957-12         3.14   7.60
  1958-12        11.06   6.75
  1959-12         9.99   2.90
                MAE   RMSE  MAPE  MASE
naive_saison 38.433 40.727 9.685 1.334
sarima       16.449 19.063 4.130 0.559
OUTPUT,
                    'code' => <<<'R'
suppressPackageStartupMessages(library(forecast))

donnees <- read.csv("passagers_aeriens.csv")
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)

lignes <- list()
# Validation glissante : l'origine avance d'un an, on prévoit toujours les 12 mois suivants.
for (annee in 1955:1959) {
  passe <- window(serie, end = c(annee, 12))
  futur <- window(serie, start = c(annee + 1, 1), end = c(annee + 1, 12))
  previsions <- list(
    naive_saison = snaive(passe, h = 12), # même mois, un an plus tôt
    sarima = forecast(Arima(passe, order = c(0, 1, 1), seasonal = c(0, 1, 1), lambda = 0), h = 12)
  )
  for (nom in names(previsions)) {
    # accuracy calcule la MASE avec l'erreur de la naïve saisonnière sur le passé comme échelle.
    m <- accuracy(previsions[[nom]], futur)["Test set", c("MAE", "RMSE", "MAPE", "MASE")]
    lignes[[length(lignes) + 1]] <- data.frame(origine = paste0(annee, "-12"), modele = nom, t(m))
  }
}
resultats <- do.call(rbind, lignes)
print(round(xtabs(MAPE ~ origine + modele, data = resultats), 2))
moyennes <- aggregate(cbind(MAE, RMSE, MAPE, MASE) ~ modele, data = resultats, FUN = mean)
rownames(moyennes) <- moyennes$modele
print(round(moyennes[, -1], 3))
R,
                    'explanations' => [
                        ['title' => 'Charger la série', 'explanation' => 'forecast fournit snaive, Arima, forecast et accuracy ; la série est déclarée mensuelle.', 'line_start' => 1, 'line_end' => 4],
                        ['title' => 'Faire avancer l’origine', 'explanation' => 'À chaque tour, window garde le passé jusqu’à décembre de l’année d’origine et les 12 mois suivants comme futur. snaive produit la prévision naïve saisonnière ; Arima réajuste le modèle airline sur le seul passé (lambda = 0 pour le log).', 'line_start' => 6, 'line_end' => 14],
                        ['title' => 'Mesurer chaque prévision', 'explanation' => 'accuracy compare la prévision aux 12 vrais mois et renvoie, à la ligne « Test set », MAE, RMSE, MAPE et MASE. Pour une série mensuelle, la MASE est normalisée par l’erreur de la naïve saisonnière sur le passé, comme en Python. t(m) transforme le vecteur en une ligne de tableau.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Résumer', 'explanation' => 'xtabs range le MAPE par origine et par modèle ; aggregate calcule la moyenne des quatre mesures pour chaque modèle.', 'line_start' => 21, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'h', 'role' => 'Horizon de prévision après chaque origine.', 'effect_if_increased' => 'Un horizon plus long donne des erreurs plus grandes ; choisissez celui qui servira réellement.', 'starting_value' => '12'],
                        ['name' => 'origines (1955:1959)', 'role' => 'Années dont décembre sert de dernier mois connu.', 'effect_if_increased' => 'Plus d’origines donnent une moyenne plus stable mais laissent moins d’historique aux premières.', 'starting_value' => '5 origines annuelles'],
                        ['name' => 'x (second argument de accuracy)', 'role' => 'Valeurs réelles du futur ; sans elles, accuracy ne donne que les erreurs sur l’apprentissage.', 'effect_if_increased' => 'Sans objet : il doit couvrir exactement l’horizon prévu.', 'starting_value' => 'futur'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['graphique-serie-temporelle', 'manipuler-dates-series', 'suivante'],
        ['manipuler-dates-series', 'graphique-serie-temporelle', 'precedente'],
        ['manipuler-dates-series', 'decomposition-serie', 'suivante'],
        ['decomposition-serie', 'manipuler-dates-series', 'precedente'],
        ['decomposition-serie', 'stationnarite', 'suivante'],
        ['stationnarite', 'decomposition-serie', 'precedente'],
        ['stationnarite', 'autocorrelation-acf-pacf', 'suivante'],
        ['autocorrelation-acf-pacf', 'stationnarite', 'precedente'],
        ['autocorrelation-acf-pacf', 'lissage-exponentiel', 'suivante'],
        ['lissage-exponentiel', 'autocorrelation-acf-pacf', 'precedente'],
        ['lissage-exponentiel', 'arima-sarima', 'suivante'],
        ['lissage-exponentiel', 'arima-sarima', 'alternative'],
        ['arima-sarima', 'lissage-exponentiel', 'precedente'],
        ['arima-sarima', 'lissage-exponentiel', 'alternative'],
        ['arima-sarima', 'evaluer-prevision', 'suivante'],
        ['evaluer-prevision', 'arima-sarima', 'precedente'],
        ['evaluer-prevision', 'metriques-regression', 'precedente'],
        ['evaluer-prevision', 'validation-croisee', 'alternative'],
        ['metriques-regression', 'evaluer-prevision', 'suivante'],
    ],
];
