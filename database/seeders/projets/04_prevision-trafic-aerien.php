<?php

// Projet : Prévoir le trafic aérien de l’année suivante.

return [
    'slug' => 'prevision-trafic-aerien',
    'title' => 'Prévoir le trafic aérien de l’année suivante',
    'summary' => 'Un projet de prévision complet sur douze ans de trafic mensuel : contrôle du calendrier, décomposition, stationnarité, ACF et PACF, puis comparaison d’une référence naïve saisonnière, d’un Holt-Winters et d’un SARIMA sur l’année 1960, avec intervalle de prévision.',
    'context' => 'Fin 1959, une compagnie aérienne prépare son budget de l’année suivante. Elle doit dimensionner ses équipes au sol et ses équipages mois par mois, et veut donc connaître le nombre de passagers attendu pour chaque mois de 1960. Elle dispose de l’historique mensuel de son trafic depuis janvier 1949, en milliers de passagers. Le fichier contient aussi les douze mois de 1960 : on fait comme si on ne les connaissait pas pour construire la prévision, puis on s’en sert à la fin pour juger honnêtement les modèles.',
    'objective' => 'Prévoir les 12 mois de 1960 en n’utilisant que l’historique de 1949 à 1959, puis comparer la prévision à la réalité. Le critère principal est le MAPE (erreur absolue moyenne en pourcentage), facile à expliquer au commanditaire, complété par la MAE et le RMSE en milliers de passagers. Le modèle retenu doit battre nettement une référence naïve saisonnière et fournir un intervalle de prévision crédible.',
    'dataset' => 'passagers_aeriens.csv',
    'problem_type' => 'prevision',
    'level' => 'intermediaire',
    'duration_minutes' => 90,
    'skills' => [
        'Convertir une colonne de mois en dates et contrôler le calendrier',
        'Tracer et décrire une série temporelle',
        'Décomposer une série en tendance, saisonnalité et résidu',
        'Stabiliser la variance par le logarithme et tester la stationnarité (ADF, KPSS)',
        'Lire l’ACF et la PACF pour choisir un modèle SARIMA',
        'Découper une série dans l’ordre du temps et construire une référence naïve',
        'Ajuster un Holt-Winters et un SARIMA, vérifier les résidus avec Ljung-Box',
        'Comparer des prévisions (MAE, RMSE, MAPE) et communiquer un intervalle de prévision',
    ],
    'conclusion' => 'Les deux modèles battent largement la référence naïve saisonnière, qui se trompe de 9,99 % en moyenne parce qu’elle ignore la croissance du trafic. Le SARIMA(0,1,1)(0,1,1)12 sur le log prévoit 1960 avec un MAPE de 2,90 % (MAE de 13,3 milliers de passagers), avec exactement les mêmes chiffres en Python et en R. Le Holt-Winters multiplicatif fait mieux en Python (2,21 %) mais nettement moins bien en R (4,89 %) : ses paramètres dépendent de l’initialisation et de la méthode d’estimation, ce qui le rend fragile. Douze mois de test ne suffisent pas à départager 2,2 % et 2,9 % ; on retient donc le SARIMA, stable d’un outil à l’autre, aux résidus sans autocorrélation et accompagné d’un intervalle de prévision fondé, avec le Holt-Winters comme contrôle. À la compagnie, on dirait : attendez environ 5 860 milliers de passagers en 1960 (5 714 ont finalement été observés), soit une erreur d’environ 3 % par mois ; pour le pic d’août, prévoyez des équipes pour 630 milliers et gardez une réserve mobilisable jusqu’à 726 (727 en R), la borne haute de l’intervalle à 95 %. Une prévision se communique toujours ainsi, avec sa fourchette, et non comme un chiffre unique. L’intervalle a contenu 11 des 12 mois réels, le mois de mars se situant juste sous sa borne basse. La prévision était légèrement trop haute (12,2 milliers par mois en moyenne), un défaut peu gênant pour dimensionner des équipes. Enfin, ce modèle suppose que l’avenir ressemble au passé : un choc (crise, nouvelle ligne, concurrent) n’est pas prévisible à partir de la seule série.',
    'next_steps' => [
        'Évaluer les modèles sur plusieurs origines (1957, 1958 puis 1959) au lieu d’une seule année, pour savoir si l’avantage du Holt-Winters en Python est durable.',
        'Essayer un modèle d’état ETS (forecast::ets ou ETSModel de statsmodels), qui estime proprement le Holt-Winters et fournit lui aussi un intervalle de prévision.',
        'Corriger le biais du retour à l’échelle d’origine : l’exponentielle de la prévision du log donne une médiane, légèrement inférieure à la moyenne (option biasadj de forecast).',
        'Mettre à jour la prévision chaque mois avec les derniers chiffres connus, pour réduire l’horizon et l’erreur.',
    ],
    'tested_versions' => [
        'python' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'statsmodels 0.15.0', 'matplotlib 3.11.2'],
        'r' => ['R 4.5.2', 'forecast 8.24.0', 'tseries 0.10-59'],
    ],
    'steps' => [
        [
            'title' => 'Charger le fichier CSV',
            'goal' => 'On lit le fichier brut et on vérifie immédiatement sa forme : le nombre de lignes doit correspondre au nombre de mois couverts, et les colonnes doivent être celles annoncées. Pour une série mensuelle de janvier 1949 à décembre 1960, on attend 12 × 12 = 144 lignes.',
            'interpretation' => 'Le fichier contient 144 lignes et 2 colonnes, mois et passagers, en Python comme en R. Le nombre de lignes correspond exactement aux 144 mois attendus, ce qui laisse penser qu’aucun mois ne manque ; on le vérifie plus précisément à l’étape suivante.',
            'fiches' => ['charger-csv'],
            'python' => [
                'code' => <<<'PY'
import pandas as pd

donnees = pd.read_csv("passagers_aeriens.csv")
print(donnees.shape)
print(list(donnees.columns))
PY,
                'output' => <<<'OUTPUT'
(144, 2)
['mois', 'passagers']
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
donnees <- read.csv("passagers_aeriens.csv")
print(dim(donnees))
print(names(donnees))
R,
                'output' => <<<'OUTPUT'
[1] 144   2
[1] "mois"      "passagers"
OUTPUT,
            ],
        ],
        [
            'title' => 'Afficher les données et contrôler le calendrier',
            'goal' => 'Une série temporelle n’a de sens que si ses dates sont correctes et complètes. On regarde les premières lignes et le type des colonnes, puis on convertit le texte AAAA-MM en vraies dates. On compare ensuite les mois présents à un calendrier complet de janvier 1949 à décembre 1960 : un mois absent ou en double fausserait la saisonnalité, puisque les modèles supposent qu’un pas correspond toujours à un mois.',
            'interpretation' => 'La colonne mois est lue comme du texte (str en Python, character en R) et passagers comme un entier : la conversion en dates est donc indispensable. Après conversion, la série va de 1949-01 à 1960-12 ; les 144 mois du calendrier sont tous présents, sans doublon, dans l’ordre chronologique, et aucune valeur n’est manquante. Le trafic varie de 104 à 622 milliers de passagers par mois. En Python, asfreq("MS") déclare la fréquence mensuelle (début de mois) ; en R, ts avec frequency = 12 joue le même rôle. Les données sont propres, on peut les explorer.',
            'fiches' => ['manipuler-dates-series'],
            'python' => [
                'code' => <<<'PY'
print(donnees.head(3))
print(donnees.dtypes.to_string())

donnees["mois"] = pd.to_datetime(donnees["mois"], format="%Y-%m")
serie = donnees.set_index("mois")["passagers"].astype(float)
calendrier = pd.date_range("1949-01-01", "1960-12-01", freq="MS")
print("Période :", serie.index.min().strftime("%Y-%m"), "à", serie.index.max().strftime("%Y-%m"))
print("Mois attendus :", len(calendrier), "| présents :", serie.index.nunique(),
      "| manquants :", len(calendrier.difference(serie.index)))
print("Ordre chronologique :", serie.index.is_monotonic_increasing,
      "| valeurs manquantes :", serie.isna().sum())
serie = serie.asfreq("MS")  # fréquence mensuelle déclarée, utile à statsmodels
print("Minimum :", serie.min(), "| maximum :", serie.max())
PY,
                'output' => <<<'OUTPUT'
      mois  passagers
0  1949-01        112
1  1949-02        118
2  1949-03        132
mois           str
passagers    int64
Période : 1949-01 à 1960-12
Mois attendus : 144 | présents : 144 | manquants : 0
Ordre chronologique : True | valeurs manquantes : 0
Minimum : 104.0 | maximum : 622.0
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
print(head(donnees, 3))
print(sapply(donnees, class))

dates <- as.Date(paste0(donnees$mois, "-01"))
calendrier <- seq(as.Date("1949-01-01"), as.Date("1960-12-01"), by = "month")
cat("Période :", format(min(dates), "%Y-%m"), "à", format(max(dates), "%Y-%m"), "\n")
cat("Mois attendus :", length(calendrier), "| présents :", length(unique(dates)),
    "| manquants :", length(setdiff(calendrier, dates)), "\n")
cat("Ordre chronologique :", all(diff(dates) > 0),
    "| valeurs manquantes :", sum(is.na(donnees$passagers)), "\n")
serie <- ts(donnees$passagers, start = c(1949, 1), frequency = 12)
cat("Minimum :", min(serie), "| maximum :", max(serie), "\n")
R,
                'output' => <<<'OUTPUT'
     mois passagers
1 1949-01       112
2 1949-02       118
3 1949-03       132
       mois   passagers
"character"   "integer"
Période : 1949-01 à 1960-12
Mois attendus : 144 | présents : 144 | manquants : 0
Ordre chronologique : TRUE | valeurs manquantes : 0
Minimum : 104 | maximum : 622
OUTPUT,
            ],
        ],
        [
            'title' => 'Tracer la série connue fin 1959',
            'goal' => 'À partir d’ici, on se place fin 1959 : toutes les analyses qui servent à choisir le modèle portent sur l’historique 1949-1959, sans jamais regarder 1960. On trace d’abord la série, le geste le plus utile pour une série temporelle, puis on résume chaque année par sa moyenne, son minimum, son maximum et son amplitude relative (écart entre le mois le plus haut et le plus bas, divisé par la moyenne). Si cette amplitude relative reste à peu près stable alors que le niveau monte, la saisonnalité est multiplicative.',
            'interpretation' => 'Le trafic moyen passe de 126,67 milliers de passagers par mois en 1949 à 428,33 en 1959 : il a été multiplié par 3,4 en onze ans, avec un net ralentissement en 1958 (381,00 contre 368,42 en 1957). Le graphique montre aussi des vagues annuelles régulières, avec un pic chaque été, dont la hauteur grandit avec le niveau : l’écart entre le mois le plus haut et le plus bas passe de 44 milliers en 1949 (148 moins 104) à 217 en 1959 (559 moins 342). Rapportée à la moyenne, cette amplitude ne varie que de 0,32 à 0,51 : la saisonnalité grandit à peu près en proportion du niveau, elle est donc plutôt multiplicative qu’additive. Python et R donnent le même tableau.',
            'fiches' => ['graphique-serie-temporelle'],
            'figure_alt' => 'Courbe du trafic mensuel de 1949 à 1959 : elle monte d’environ 110 à plus de 550 milliers de passagers, avec un pic chaque été dont la hauteur augmente d’année en année.',
            'python' => [
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

# Fin 1959, la compagnie ne connaît que le passé : 1960 joue le rôle du futur.
historique = serie[:"1959-12"]
annuel = historique.groupby(historique.index.year).agg(moyenne="mean", minimum="min", maximum="max")
annuel["amplitude_relative"] = (annuel["maximum"] - annuel["minimum"]) / annuel["moyenne"]
annuel.index.name = "annee"
print(annuel.round(2))

fig, ax = plt.subplots(figsize=(8, 4.2))
ax.plot(historique.index, historique.values, color="#0891b2")
ax.set_title("Trafic 1949-1959 : une forte hausse et des pics d'été de plus en plus hauts")
ax.set_xlabel("Mois")
ax.set_ylabel("Passagers (milliers)")
fig.savefig("trafic-etape-3-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
       moyenne  minimum  maximum  amplitude_relative
annee
1949    126.67    104.0    148.0                0.35
1950    139.67    114.0    170.0                0.40
1951    170.17    145.0    199.0                0.32
1952    197.00    171.0    242.0                0.36
1953    225.00    180.0    272.0                0.41
1954    238.92    188.0    302.0                0.48
1955    284.00    233.0    364.0                0.46
1956    328.25    271.0    413.0                0.43
1957    368.42    301.0    467.0                0.45
1958    381.00    310.0    505.0                0.51
1959    428.33    342.0    559.0                0.51
OUTPUT,
                'figure' => 'trafic-etape-3-py.png',
            ],
            'r' => [
                'code' => <<<'R'
# Fin 1959, la compagnie ne connaît que le passé : 1960 joue le rôle du futur.
historique <- window(serie, end = c(1959, 12))
annee <- floor(time(historique) + 0.001)
annuel <- data.frame(moyenne = tapply(historique, annee, mean),
                     minimum = tapply(historique, annee, min),
                     maximum = tapply(historique, annee, max))
annuel$amplitude_relative <- (annuel$maximum - annuel$minimum) / annuel$moyenne
print(round(annuel, 2))

png("trafic-etape-3-r.png", width = 880, height = 460, res = 110)
plot(historique, col = "#0891b2", lwd = 2, xlab = "Mois", ylab = "Passagers (milliers)",
     main = "Trafic 1949-1959 : une forte hausse et des pics d'été de plus en plus hauts")
invisible(dev.off())
R,
                'output' => <<<'OUTPUT'
     moyenne minimum maximum amplitude_relative
1949  126.67     104     148               0.35
1950  139.67     114     170               0.40
1951  170.17     145     199               0.32
1952  197.00     171     242               0.36
1953  225.00     180     272               0.41
1954  238.92     188     302               0.48
1955  284.00     233     364               0.46
1956  328.25     271     413               0.43
1957  368.42     301     467               0.45
1958  381.00     310     505               0.51
1959  428.33     342     559               0.51
OUTPUT,
                'figure' => 'trafic-etape-3-r.png',
            ],
        ],
        [
            'title' => 'Décomposer la série et passer au logarithme',
            'goal' => 'La décomposition sépare la série en trois morceaux : une tendance (le niveau de fond, estimé par une moyenne mobile sur 12 mois), une saisonnalité (un coefficient par mois de l’année) et un résidu (ce qui reste). Comme l’étape précédente suggère une saisonnalité multiplicative, chaque mois s’écrit tendance × coefficient saisonnier × résidu. On vérifie aussi que le logarithme, qui transforme un produit en somme, rend l’amplitude des vagues plus régulière : c’est la transformation qu’utilisera le SARIMA.',
            'interpretation' => 'Les coefficients saisonniers sont identiques en Python et en R. Juillet (1,222) et août (1,214) dépassent le mois moyen d’environ 22 %, tandis que novembre (0,800) se situe 20 % en dessous et février (0,887) 11 % en dessous : pour une même tendance, la compagnie transporte environ 1,5 fois plus de passagers en juillet qu’en novembre (1,222 / 0,800). La tendance monte régulièrement et le résidu reste proche de 1 (entre environ 0,92 et 1,09), sans motif visible : le modèle multiplicatif capte l’essentiel. Le logarithme fait bien son travail : l’amplitude annuelle brute est multipliée par 4,9 entre 1949 et 1959 (de 44 à 217 milliers), alors que l’amplitude du log ne passe que de 0,353 à 0,491. Elle n’est pas parfaitement constante, mais beaucoup plus stable ; on modélisera donc le log du trafic.',
            'fiches' => ['decomposition-serie'],
            'figure_alt' => 'Quatre panneaux : la tendance, qui monte régulièrement de 1949 à 1959 ; les douze coefficients saisonniers en barres, au-dessus de 1 de juin à septembre avec un maximum en juillet et août, et au plus bas en novembre ; le résidu, en points dispersés autour de 1 sans motif ; le logarithme du trafic, en hausse avec des vagues annuelles de taille assez régulière.',
            'python' => [
                'code' => <<<'PY'
import numpy as np
from statsmodels.tsa.seasonal import seasonal_decompose

decomposition = seasonal_decompose(historique, model="multiplicative", period=12)
noms_mois = ["jan", "fév", "mar", "avr", "mai", "juin", "juil", "août", "sep", "oct", "nov", "déc"]
coefficients = pd.Series(decomposition.seasonal.iloc[:12].values, index=noms_mois)
print("Coefficients saisonniers (1 = mois moyen) :")
print(coefficients.to_frame().T.to_string(index=False, float_format="%.3f"))

# Écart entre le mois le plus haut et le plus bas, en passagers puis en log.
log_historique = np.log(historique)
amplitude = pd.DataFrame({"brute": annuel["maximum"] - annuel["minimum"],
                          "log": np.log(annuel["maximum"]) - np.log(annuel["minimum"])})
print(amplitude.loc[[1949, 1959]].round(3))

fig, axes = plt.subplots(2, 2, figsize=(10, 6))
axes[0, 0].plot(decomposition.trend, color="#0891b2")
axes[0, 0].set_title("Tendance : une hausse régulière")
axes[0, 1].bar(noms_mois, coefficients.values, color="#047857")
axes[0, 1].axhline(1, color="#64748b", linestyle="--")
axes[0, 1].set_title("Coefficients saisonniers : pic en juillet-août")
axes[1, 0].scatter(decomposition.resid.index, decomposition.resid, s=8, color="#64748b")
axes[1, 0].axhline(1, color="#c2410c", linestyle="--")
axes[1, 0].set_title("Résidu : autour de 1, sans motif")
axes[1, 1].plot(log_historique, color="#c2410c")
axes[1, 1].set_title("Logarithme : des vagues de taille plus régulière")
fig.tight_layout()
fig.savefig("trafic-etape-4-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Coefficients saisonniers (1 = mois moyen) :
  jan   fév   mar   avr   mai  juin  juil  août   sep   oct   nov   déc
0.910 0.887 1.018 0.975 0.980 1.112 1.222 1.214 1.061 0.922 0.800 0.899
       brute    log
annee
1949    44.0  0.353
1959   217.0  0.491
OUTPUT,
                'figure' => 'trafic-etape-4-py.png',
            ],
            'r' => [
                'code' => <<<'R'
decomposition <- decompose(historique, type = "multiplicative")
noms_mois <- c("jan", "fév", "mar", "avr", "mai", "juin", "juil", "août", "sep", "oct", "nov", "déc")
coefficients <- setNames(decomposition$figure, noms_mois)
cat("Coefficients saisonniers (1 = mois moyen) :\n")
print(round(coefficients, 3))

# Écart entre le mois le plus haut et le plus bas, en passagers puis en log.
log_historique <- log(historique)
amplitude <- data.frame(brute = annuel$maximum - annuel$minimum,
                        log = log(annuel$maximum) - log(annuel$minimum), row.names = rownames(annuel))
print(round(amplitude[c("1949", "1959"), ], 3))

png("trafic-etape-4-r.png", width = 1000, height = 620, res = 110)
par(mfrow = c(2, 2))
plot(decomposition$trend, col = "#0891b2", lwd = 2, xlab = "", ylab = "", main = "Tendance : une hausse régulière")
barplot(coefficients, col = "#047857", border = NA, las = 2, main = "Coefficients saisonniers : pic en juillet-août")
abline(h = 1, lty = 2, col = "#64748b")
plot(decomposition$random, type = "p", pch = 16, cex = 0.6, col = "#64748b", xlab = "", ylab = "",
     main = "Résidu : autour de 1, sans motif")
abline(h = 1, lty = 2, col = "#c2410c")
plot(log_historique, col = "#c2410c", lwd = 2, xlab = "", ylab = "", main = "Logarithme : des vagues de taille plus régulière")
invisible(dev.off())
R,
                'output' => <<<'OUTPUT'
Coefficients saisonniers (1 = mois moyen) :
  jan   fév   mar   avr   mai  juin  juil  août   sep   oct   nov   déc
0.910 0.887 1.018 0.975 0.980 1.112 1.222 1.214 1.061 0.922 0.800 0.899
     brute   log
1949    44 0.353
1959   217 0.491
OUTPUT,
                'figure' => 'trafic-etape-4-r.png',
            ],
        ],
        [
            'title' => 'Tester la stationnarité et choisir les différenciations',
            'goal' => 'Un modèle ARIMA suppose une série stationnaire : un niveau et une variance stables, sans tendance ni saisonnalité. On teste le log du trafic et trois versions différenciées : différence simple (mois moins mois précédent, qui retire la tendance), différence saisonnière (mois moins même mois de l’année précédente, qui retire la saison) et les deux à la fois. Deux tests aux hypothèses opposées se complètent : l’ADF (Dickey-Fuller augmenté) part de l’hypothèse « non stationnaire », le KPSS de l’hypothèse « stationnaire ». On ne conclut que lorsqu’ils sont d’accord.',
            'interpretation' => 'Le log brut est clairement non stationnaire : l’ADF ne rejette pas la racine unitaire (p = 0,732 en Python, 0,684 en R) et le KPSS rejette la stationnarité (statistique de 2,595, p bornée à 0,01). Une seule différence ne suffit pas : pour diff_1 comme pour diff_12, le KPSS ne voit plus de problème (p de 0,10) mais l’ADF ne rejette toujours pas la racine unitaire (p de 0,127 et 0,178 en Python, 0,153 et 0,222 en R), d’où un désaccord. Avec les deux différences, les tests s’accordent : ADF à p = 0,008 en Python (0,011 en R) et statistique KPSS de 0,071 seulement, avec une p-value bornée à 0,10, donc au-dessus de 0,05. Les statistiques sont identiques dans les deux langages, seules les p-values de l’ADF diffèrent un peu (tables différentes). On retient donc d = 1 et D = 1 : une différence simple et une différence saisonnière, exactement ce que fait le modèle SARIMA(0,1,1)(0,1,1)12.',
            'fiches' => ['stationnarite'],
            'python' => [
                'code' => <<<'PY'
import warnings
from statsmodels.tsa.stattools import adfuller, kpss
from statsmodels.tools.sm_exceptions import InterpolationWarning

warnings.simplefilter("ignore", InterpolationWarning)  # p-value KPSS hors table : bornée à 0.01 ou 0.1

versions = {"log": log_historique,
            "diff_1": log_historique.diff(1),
            "diff_12": log_historique.diff(12),
            "diff_1_12": log_historique.diff(12).diff(1)}
lignes = []
for nom, x in versions.items():
    x = x.dropna()
    adf = adfuller(x, maxlag=12, regression="ct", autolag=None, result_object=True)  # H0 : non stationnaire
    kp = kpss(x, regression="c", nlags=int(4 * (len(x) / 100) ** 0.25), result_object=True)  # H0 : stationnaire
    lignes.append([nom, len(x), adf.statistic, adf.pvalue, kp.statistic, kp.pvalue])
tests = pd.DataFrame(lignes, columns=["serie", "n", "adf_stat", "adf_p", "kpss_stat", "kpss_p"])
tests["conclusion"] = np.select([(tests["adf_p"] < 0.05) & (tests["kpss_p"] > 0.05),
                                 (tests["adf_p"] >= 0.05) & (tests["kpss_p"] <= 0.05)],
                                ["stationnaire", "non stationnaire"], default="désaccord")
print(tests.round(3).to_string(index=False))
PY,
                'output' => <<<'OUTPUT'
    serie   n  adf_stat  adf_p  kpss_stat  kpss_p       conclusion
      log 132    -1.742  0.732      2.595    0.01 non stationnaire
   diff_1 131    -3.018  0.127      0.026    0.10        désaccord
  diff_12 120    -2.855  0.178      0.340    0.10        désaccord
diff_1_12 119    -4.021  0.008      0.071    0.10     stationnaire
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(tseries))

versions <- list(log = log_historique,
                 diff_1 = diff(log_historique, lag = 1),
                 diff_12 = diff(log_historique, lag = 12),
                 diff_1_12 = diff(diff(log_historique, lag = 12), lag = 1))
tests <- do.call(rbind, lapply(names(versions), function(nom) {
  x <- versions[[nom]]
  # p-values bornées (0.01 à 0.1) : suppressWarnings masque l'avertissement correspondant.
  adf <- suppressWarnings(adf.test(x, k = 12))          # H0 : non stationnaire
  kp <- suppressWarnings(kpss.test(x, null = "Level"))  # H0 : stationnaire
  data.frame(serie = nom, n = length(x), adf_stat = adf$statistic, adf_p = adf$p.value,
             kpss_stat = kp$statistic, kpss_p = kp$p.value)
}))
tests$conclusion <- ifelse(tests$adf_p < 0.05 & tests$kpss_p > 0.05, "stationnaire",
                    ifelse(tests$adf_p >= 0.05 & tests$kpss_p <= 0.05, "non stationnaire", "désaccord"))
tests[, 3:6] <- round(tests[, 3:6], 3)
print(tests, row.names = FALSE)
R,
                'output' => <<<'OUTPUT'
     serie   n adf_stat adf_p kpss_stat kpss_p       conclusion
       log 132   -1.742 0.684     2.595   0.01 non stationnaire
    diff_1 131   -3.018 0.153     0.026   0.10        désaccord
   diff_12 120   -2.855 0.222     0.340   0.10        désaccord
 diff_1_12 119   -4.021 0.011     0.071   0.10     stationnaire
OUTPUT,
            ],
        ],
        [
            'title' => 'Lire l’ACF et la PACF de la série différenciée',
            'goal' => 'Sur la série rendue stationnaire (log, différence saisonnière puis différence simple), l’ACF (fonction d’autocorrélation) mesure le lien entre un mois et le mois situé k mois plus tôt, et la PACF (autocorrélation partielle) ce lien une fois retiré l’effet des mois intermédiaires. Un bâton qui dépasse la bande ±1,96/√n est significatif au seuil de 5 % environ. Un pic isolé de l’ACF au retard 1 suggère un terme MA(1), un pic isolé au retard 12 un terme MA saisonnier.',
            'interpretation' => 'La série différenciée compte 119 mois, d’où une bande de ±0,18. Les deux pics dominants sont négatifs : -0,317 au retard 1 et -0,410 au retard 12 pour l’ACF, -0,317 et -0,355 pour la PACF. L’ACF retombe ensuite à des valeurs faibles (0,162 au retard 13, -0,030 au retard 24) : c’est la signature d’une moyenne mobile simple et d’une moyenne mobile saisonnière, donc du modèle SARIMA(0,1,1)(0,1,1)12, dit modèle « airline ». Le retard 3 (-0,216) dépasse aussi la bande, ainsi que quelques retards lointains (23, 32, 35 pour l’ACF ; 9, 23, 36 pour la PACF), de peu ; sur 36 retards testés à 5 %, environ 2 dépassements sont attendus par hasard, et ces pics n’ont pas de logique saisonnière : on ne les modélise pas, pour garder un modèle simple. Le diagnostic des résidus à l’étape 10 dira si ce choix suffit. Python et R donnent les mêmes valeurs ; sur le graphique Python, la bande de l’ACF s’élargit avec le retard (formule de Bartlett), ce qui place le retard 3 à l’intérieur.',
            'fiches' => ['autocorrelation-acf-pacf'],
            'figure_alt' => 'Deux diagrammes en bâtons pour les retards 1 à 36 mois, ACF en bleu et PACF en orange. Les bâtons les plus longs sont négatifs, aux retards 1 et 12 (entre -0,32 et -0,41), et sortent nettement de la zone de significativité ; la plupart des autres restent à l’intérieur.',
            'python' => [
                'code' => <<<'PY'
from statsmodels.tsa.stattools import acf, pacf
from statsmodels.graphics.tsaplots import plot_acf, plot_pacf

x = log_historique.diff(12).diff(1).dropna()
valeurs_acf = acf(x, nlags=36)
valeurs_pacf = pacf(x, nlags=36, method="ywm")  # Yule-Walker, même calcul que R
seuil = 1.96 / np.sqrt(len(x))
print("n =", len(x), "| seuil de significativité : +/-", round(seuil, 3))
retards = [1, 2, 3, 12, 13, 24]
print(pd.DataFrame({"acf": valeurs_acf[retards], "pacf": valeurs_pacf[retards]}, index=retards).round(3))
print("Retards significatifs (ACF) :", [k for k in range(1, 37) if abs(valeurs_acf[k]) > seuil])
print("Retards significatifs (PACF) :", [k for k in range(1, 37) if abs(valeurs_pacf[k]) > seuil])

fig, axes = plt.subplots(1, 2, figsize=(9, 3.6))
plot_acf(x, lags=36, ax=axes[0], zero=False, color="#0891b2", vlines_kwargs={"colors": "#0891b2"},
         title="ACF : pics négatifs aux retards 1 et 12")
plot_pacf(x, lags=36, ax=axes[1], zero=False, method="ywm", color="#c2410c",
          vlines_kwargs={"colors": "#c2410c"}, title="PACF : pics aux retards 1 et 12")
for ax in axes:
    ax.set_xlabel("Retard (mois)")
    ax.set_ylim(-0.6, 0.6)
fig.savefig("trafic-etape-6-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
n = 119 | seuil de significativité : +/- 0.18
      acf   pacf
1  -0.317 -0.317
2   0.109  0.009
3  -0.216 -0.199
12 -0.410 -0.355
13  0.162 -0.083
24 -0.030 -0.105
Retards significatifs (ACF) : [1, 3, 12, 23, 32, 35]
Retards significatifs (PACF) : [1, 3, 9, 12, 23, 36]
OUTPUT,
                'figure' => 'trafic-etape-6-py.png',
            ],
            'r' => [
                'code' => <<<'R'
x <- diff(diff(log_historique, lag = 12), lag = 1)
valeurs_acf <- as.numeric(acf(x, lag.max = 36, plot = FALSE)$acf)[-1]  # sans le retard 0
valeurs_pacf <- as.numeric(pacf(x, lag.max = 36, plot = FALSE)$acf)
seuil <- 1.96 / sqrt(length(x))
cat("n =", length(x), "| seuil de significativité : +/-", round(seuil, 3), "\n")
retards <- c(1, 2, 3, 12, 13, 24)
print(data.frame(acf = round(valeurs_acf[retards], 3), pacf = round(valeurs_pacf[retards], 3),
                 row.names = retards))
cat("Retards significatifs (ACF) :", which(abs(valeurs_acf) > seuil), "\n")
cat("Retards significatifs (PACF) :", which(abs(valeurs_pacf) > seuil), "\n")

png("trafic-etape-6-r.png", width = 900, height = 400, res = 110)
par(mfrow = c(1, 2))
plot(1:36, valeurs_acf, type = "h", lwd = 2, col = "#0891b2", ylim = c(-0.6, 0.6),
     xlab = "Retard (mois)", ylab = "ACF", main = "ACF : pics négatifs aux retards 1 et 12")
abline(h = c(-seuil, 0, seuil), lty = c(2, 1, 2), col = c("#64748b", "black", "#64748b"))
plot(1:36, valeurs_pacf, type = "h", lwd = 2, col = "#c2410c", ylim = c(-0.6, 0.6),
     xlab = "Retard (mois)", ylab = "PACF", main = "PACF : pics aux retards 1 et 12")
abline(h = c(-seuil, 0, seuil), lty = c(2, 1, 2), col = c("#64748b", "black", "#64748b"))
invisible(dev.off())
R,
                'output' => <<<'OUTPUT'
n = 119 | seuil de significativité : +/- 0.18
      acf   pacf
1  -0.317 -0.317
2   0.109  0.009
3  -0.216 -0.199
12 -0.410 -0.355
13  0.162 -0.083
24 -0.030 -0.105
Retards significatifs (ACF) : 1 3 12 23 32 35
Retards significatifs (PACF) : 1 3 9 12 23 36
OUTPUT,
                'figure' => 'trafic-etape-6-r.png',
            ],
        ],
        [
            'title' => 'Découper dans l’ordre du temps',
            'goal' => 'Pour juger une prévision, on la compare à des données que le modèle n’a jamais vues. Avec une série temporelle, on ne tire pas les mois au hasard : on coupe dans l’ordre du temps, le passé pour l’apprentissage et le futur pour le test. Ici, l’apprentissage contient tout l’historique connu fin 1959 et le test les 12 mois de 1960, ce qui correspond exactement à l’horizon demandé par la compagnie.',
            'interpretation' => 'L’apprentissage couvre 1949-01 à 1959-12, soit 132 mois, et le test 1960-01 à 1960-12, soit 12 mois, sans aucun mois commun. Les deux langages donnent le même découpage. En 1959, la compagnie a transporté 5 140 milliers de passagers : c’est le dernier total annuel connu, qui servira de repère pour lire les prévisions de 1960. Depuis l’étape 3, les analyses qui ont guidé le choix des modèles n’ont utilisé que ces 132 mois ; les valeurs de 1960 ne serviront qu’à mesurer l’erreur.',
            'fiches' => ['evaluer-prevision'],
            'python' => [
                'code' => <<<'PY'
apprentissage = historique              # tout ce qui est connu fin 1959
test = serie["1960-01":"1960-12"]       # l'année à prévoir, gardée de côté
print("Apprentissage :", apprentissage.index[0].strftime("%Y-%m"), "à",
      apprentissage.index[-1].strftime("%Y-%m"), "|", len(apprentissage), "mois")
print("Test :", test.index[0].strftime("%Y-%m"), "à", test.index[-1].strftime("%Y-%m"), "|", len(test), "mois")
print("Mois communs aux deux parties :", len(apprentissage.index.intersection(test.index)))
print("Trafic total de 1959 :", int(apprentissage["1959"].sum()), "milliers de passagers")
PY,
                'output' => <<<'OUTPUT'
Apprentissage : 1949-01 à 1959-12 | 132 mois
Test : 1960-01 à 1960-12 | 12 mois
Mois communs aux deux parties : 0
Trafic total de 1959 : 5140 milliers de passagers
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
apprentissage <- historique                                  # tout ce qui est connu fin 1959
test <- window(serie, start = c(1960, 1), end = c(1960, 12))   # l'année à prévoir, gardée de côté
borne <- function(d) sprintf("%d-%02d", d[1], d[2])
cat("Apprentissage :", borne(start(apprentissage)), "à", borne(end(apprentissage)), "|",
    length(apprentissage), "mois\n")
cat("Test :", borne(start(test)), "à", borne(end(test)), "|", length(test), "mois\n")
cat("Mois communs aux deux parties :", length(intersect(time(apprentissage), time(test))), "\n")
cat("Trafic total de 1959 :", sum(window(apprentissage, start = c(1959, 1))), "milliers de passagers\n")
R,
                'output' => <<<'OUTPUT'
Apprentissage : 1949-01 à 1959-12 | 132 mois
Test : 1960-01 à 1960-12 | 12 mois
Mois communs aux deux parties : 0
Trafic total de 1959 : 5140 milliers de passagers
OUTPUT,
            ],
        ],
        [
            'title' => 'Établir une référence naïve saisonnière',
            'goal' => 'Un modèle de prévision ne vaut que s’il fait mieux qu’une règle simple. La référence naïve saisonnière prévoit chaque mois de 1960 par le même mois de 1959 : elle reproduit la saisonnalité mais pas la croissance. On mesure son erreur avec la MAE (erreur absolue moyenne, en milliers de passagers), le RMSE (qui pénalise davantage les gros écarts), le MAPE (erreur absolue moyenne en pourcentage du réel) et le biais (moyenne de réel moins prévu : positif si la prévision est trop basse). La fonction evaluer servira pour les trois modèles.',
            'interpretation' => 'La référence naïve se trompe en moyenne de 47,8 milliers de passagers par mois, soit un MAPE de 9,99 %, avec exactement les mêmes chiffres en Python et en R. Le biais est égal à la MAE (47,8) : la prévision est trop basse chaque mois de 1960, ce qui est logique puisqu’elle ignore la croissance du trafic. C’est la barre à franchir : un modèle qui ne fait pas nettement mieux que 10 % d’erreur n’apporterait rien à la compagnie.',
            'fiches' => ['evaluer-prevision', 'metriques-regression'],
            'python' => [
                'code' => <<<'PY'
def evaluer(prevision):
    erreurs = test - prevision
    return {"MAE": erreurs.abs().mean(), "RMSE": np.sqrt((erreurs ** 2).mean()),
            "MAPE_%": (erreurs.abs() / test).mean() * 100, "biais": erreurs.mean()}

# Chaque mois de 1960 est prévu par le même mois de 1959.
prevision_naive = pd.Series(apprentissage["1959"].values, index=test.index)
resultats = {"naive_saisonniere": evaluer(prevision_naive)}
r = resultats["naive_saisonniere"]
print("MAE :", round(r["MAE"], 1), "| MAPE :", round(r["MAPE_%"], 2), "%")
print("Écart moyen réel moins prévu :", round(r["biais"], 1), "milliers")
PY,
                'output' => <<<'OUTPUT'
MAE : 47.8 | MAPE : 9.99 %
Écart moyen réel moins prévu : 47.8 milliers
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(forecast))

evaluer <- function(prevision) {
  erreurs <- as.numeric(test) - as.numeric(prevision)
  c(MAE = mean(abs(erreurs)), RMSE = sqrt(mean(erreurs^2)),
    MAPE = mean(abs(erreurs) / as.numeric(test)) * 100, biais = mean(erreurs))
}

# Chaque mois de 1960 est prévu par le même mois de 1959.
prevision_naive <- snaive(apprentissage, h = 12)$mean
resultats <- list(naive_saisonniere = evaluer(prevision_naive))
r_naive <- resultats$naive_saisonniere
cat("MAE :", round(r_naive["MAE"], 1), "| MAPE :", round(r_naive["MAPE"], 2), "%\n")
cat("Écart moyen réel moins prévu :", round(r_naive["biais"], 1), "milliers\n")
R,
                'output' => <<<'OUTPUT'
MAE : 47.8 | MAPE : 9.99 %
Écart moyen réel moins prévu : 47.8 milliers
OUTPUT,
            ],
        ],
        [
            'title' => 'Ajuster un Holt-Winters multiplicatif',
            'goal' => 'Le lissage de Holt-Winters suit trois composantes mises à jour chaque mois : un niveau (paramètre alpha), une tendance (beta) et une saisonnalité (gamma), ici multiplicative comme l’a montré la décomposition. Chaque paramètre est compris entre 0 et 1 : proche de 1, la composante réagit surtout aux derniers mois ; proche de 0, elle reste presque figée. Les paramètres sont estimés sur l’apprentissage seulement, puis le modèle prévoit les 12 mois de 1960 d’un coup.',
            'interpretation' => 'Les deux langages estiment des paramètres très différents : alpha = 0,376, beta = 0 et gamma = 0,624 en Python, contre alpha = 0,803, beta = 0,009 et gamma = 1 en R. statsmodels et HoltWinters n’initialisent pas le niveau, la tendance et les coefficients saisonniers de la même façon et n’utilisent pas le même optimiseur ; sur une série courte, ces choix pèsent lourd. Le résultat s’en ressent : en Python, la prévision de 1960 a un MAPE de 2,21 % (MAE de 10,3 milliers) et un léger excès de 4,8 milliers par mois ; en R, le MAPE monte à 4,89 % (MAE de 24,2) et la prévision est trop basse de 9,3 milliers en moyenne. Dans les deux cas, le Holt-Winters divise au moins par deux l’erreur de la référence naïve (9,99 %), mais cette sensibilité aux réglages internes est un point de vigilance.',
            'fiches' => ['lissage-exponentiel'],
            'python' => [
                'code' => <<<'PY'
from statsmodels.tsa.holtwinters import ExponentialSmoothing

holt_winters = ExponentialSmoothing(apprentissage, trend="add", seasonal="mul",
                                    seasonal_periods=12).fit()
print(pd.Series({"alpha": holt_winters.params["smoothing_level"],
                 "beta": holt_winters.params["smoothing_trend"],
                 "gamma": holt_winters.params["smoothing_seasonal"]}).round(3).to_string())
prevision_hw = holt_winters.forecast(12)
resultats["holt_winters"] = evaluer(prevision_hw)
r = resultats["holt_winters"]
print("MAE :", round(r["MAE"], 1), "| MAPE :", round(r["MAPE_%"], 2), "%")
print("Écart moyen réel moins prévu :", round(r["biais"], 1), "milliers")
PY,
                'output' => <<<'OUTPUT'
alpha    0.376
beta     0.000
gamma    0.624
MAE : 10.3 | MAPE : 2.21 %
Écart moyen réel moins prévu : -4.8 milliers
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
holt_winters <- HoltWinters(apprentissage, seasonal = "multiplicative")
print(round(c(alpha = unname(holt_winters$alpha), beta = unname(holt_winters$beta),
              gamma = unname(holt_winters$gamma)), 3))
prevision_hw <- predict(holt_winters, n.ahead = 12)
resultats$holt_winters <- evaluer(prevision_hw)
r_hw <- resultats$holt_winters
cat("MAE :", round(r_hw["MAE"], 1), "| MAPE :", round(r_hw["MAPE"], 2), "%\n")
cat("Écart moyen réel moins prévu :", round(r_hw["biais"], 1), "milliers\n")
R,
                'output' => <<<'OUTPUT'
alpha  beta gamma
0.803 0.009 1.000
MAE : 24.2 | MAPE : 4.89 %
Écart moyen réel moins prévu : 9.3 milliers
OUTPUT,
            ],
        ],
        [
            'title' => 'Ajuster le SARIMA(0,1,1)(0,1,1)12 sur le log',
            'goal' => 'Les étapes 5 et 6 désignent le modèle SARIMA(0,1,1)(0,1,1)12 sur le log : une différence simple et une différence saisonnière, un terme de moyenne mobile MA(1) et un terme MA saisonnier. On l’ajuste sur l’apprentissage, puis on vérifie que ses résidus ne contiennent plus d’autocorrélation avec le test de Ljung-Box (hypothèse nulle : pas d’autocorrélation) ; une p-value élevée est bon signe. On prévoit ensuite 1960 sur l’échelle log et on revient aux passagers avec l’exponentielle, intervalle à 95 % compris.',
            'interpretation' => 'Les coefficients sont les mêmes dans les deux langages à l’arrondi près : MA(1) = -0,3488 (-0,3484 en R) et MA saisonnier = -0,5621 (-0,5623 en R), avec une variance du bruit de 0,0013 sur l’échelle log et un AIC de -441,25 (-441,26 en R). Le test de Ljung-Box, calculé sans les 13 premiers résidus qui servent à amorcer les différences, donne p = 0,740 au retard 12 et p = 0,671 au retard 24 en Python (0,738 et 0,668 en R) : aucune autocorrélation restante n’est détectée, les pics isolés vus à l’étape 6 n’ont donc pas besoin d’être modélisés. Sur 1960, la prévision a une MAE de 13,3 milliers et un MAPE de 2,90 %, identiques en Python et en R. Le biais de -12,2 milliers indique une prévision un peu trop haute en moyenne : le modèle prolonge la croissance des années passées, alors que 1960 a progressé un peu moins vite.',
            'fiches' => ['arima-sarima'],
            'python' => [
                'code' => <<<'PY'
from statsmodels.tsa.statespace.sarimax import SARIMAX
from statsmodels.stats.diagnostic import acorr_ljungbox

sarima = SARIMAX(np.log(apprentissage), order=(0, 1, 1), seasonal_order=(0, 1, 1, 12)).fit(disp=False)
print(sarima.params.round(4).to_string())
print("AIC :", round(sarima.aic, 2))
residus = sarima.resid[13:]  # les 13 premiers résidus amorcent les différences
print(acorr_ljungbox(residus, lags=[12, 24], model_df=2).round(3))

prevision_sarima = sarima.get_forecast(steps=12)
moyenne_sarima = np.exp(prevision_sarima.predicted_mean)        # retour aux passagers
intervalle = np.exp(prevision_sarima.conf_int(alpha=0.05))
resultats["sarima"] = evaluer(moyenne_sarima)
r = resultats["sarima"]
print("MAE :", round(r["MAE"], 1), "| MAPE :", round(r["MAPE_%"], 2), "%")
print("Écart moyen réel moins prévu :", round(r["biais"], 1), "milliers")
PY,
                'output' => <<<'OUTPUT'
ma.L1      -0.3488
ma.S.L12   -0.5621
sigma2      0.0013
AIC : -441.25
    lb_stat  lb_pvalue
12    6.843      0.740
24   18.588      0.671
MAE : 13.3 | MAPE : 2.9 %
Écart moyen réel moins prévu : -12.2 milliers
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
sarima <- Arima(apprentissage, order = c(0, 1, 1), seasonal = c(0, 1, 1), lambda = 0)  # lambda = 0 : log
print(round(coef(sarima), 4))
cat("sigma2 :", round(sarima$sigma2, 4), "| AIC :", round(sarima$aic, 2), "\n")
residus <- window(residuals(sarima), start = c(1950, 2))  # 13 premiers mois : amorçage
for (k in c(12, 24)) {
  lb <- Box.test(residus, lag = k, type = "Ljung-Box", fitdf = 2)
  cat("Ljung-Box, retard", k, ": Q =", round(lb$statistic, 3), "| p =", round(lb$p.value, 3), "\n")
}

prevision_sarima <- forecast(sarima, h = 12, level = 95)  # déjà en milliers de passagers
resultats$sarima <- evaluer(prevision_sarima$mean)
r_sarima <- resultats$sarima
cat("MAE :", round(r_sarima["MAE"], 1), "| MAPE :", round(r_sarima["MAPE"], 2), "%\n")
cat("Écart moyen réel moins prévu :", round(r_sarima["biais"], 1), "milliers\n")
R,
                'output' => <<<'OUTPUT'
    ma1    sma1
-0.3484 -0.5623
sigma2 : 0.0013 | AIC : -441.26
Ljung-Box, retard 12 : Q = 6.867 | p = 0.738
Ljung-Box, retard 24 : Q = 18.628 | p = 0.668
MAE : 13.3 | MAPE : 2.9 %
Écart moyen réel moins prévu : -12.2 milliers
OUTPUT,
            ],
        ],
        [
            'title' => 'Comparer les trois modèles sur 1960',
            'goal' => 'On rassemble les métriques des trois approches dans un même tableau, puis on traduit la prévision dans les termes du commanditaire : le total annuel de passagers et le mois de pointe. On vérifie enfin si l’intervalle de prévision à 95 % du SARIMA tient sa promesse, c’est-à-dire s’il contient bien les valeurs observées en 1960. Le graphique superpose la fin de l’historique, les deux prévisions, l’intervalle et la réalité.',
            'interpretation' => 'Le SARIMA obtient les mêmes scores dans les deux langages : MAE de 13,26, RMSE de 18,59 et MAPE de 2,90 %, contre 47,83, 50,71 et 9,99 % pour la référence naïve. Le Holt-Winters fait mieux en Python (MAPE de 2,21 %, RMSE de 15,81) mais moins bien en R (4,89 %, RMSE de 31,98). Sur l’année, la compagnie a transporté 5 714 milliers de passagers ; le SARIMA en annonçait 5 860 (2,6 % de trop), le Holt-Winters 5 771 en Python et 5 603 en R, la référence naïve 5 140. L’intervalle à 95 % du SARIMA contient 11 des 12 mois réels ; seul mars 1960 en sort, de justesse (419 observés pour une borne basse de 424 en Python, 423 en R). Pour le pic d’août, le SARIMA prévoyait 630 milliers avec un intervalle de 547 à 726 (546 à 727 en R) ; 606 ont été observés. Sur le graphique, les deux prévisions épousent la forme saisonnière de 1960 et la bande d’incertitude s’élargit aux mois de forte affluence, parce que l’erreur est proportionnelle au niveau sur l’échelle log.',
            'fiches' => ['evaluer-prevision', 'rediger-resultats'],
            'figure_alt' => 'Trafic mensuel de 1957 à 1959 en gris, puis, pour 1960, la réalité en orange, la prévision SARIMA en tirets bleus, la prévision Holt-Winters en pointillés verts et l’intervalle à 95 % du SARIMA en bande bleu clair, plus large en été. Les prévisions suivent la forme de la réalité, qui reste dans la bande sauf en mars, où elle passe juste en dessous.',
            'python' => [
                'code' => <<<'PY'
print(pd.DataFrame(resultats).T.round(2))
print("Total 1960 : réel", int(test.sum()), "| naïf", int(prevision_naive.sum()),
      "| Holt-Winters", round(prevision_hw.sum()), "| SARIMA", round(moyenne_sarima.sum()))
dedans = (test >= intervalle.iloc[:, 0]) & (test <= intervalle.iloc[:, 1])
print("Mois de 1960 dans l'intervalle à 95 % du SARIMA :", dedans.sum(), "sur", len(test))
for mois in test.index[~dedans]:
    print("Hors intervalle :", mois.strftime("%Y-%m"), "| observé", int(test[mois]), "| IC 95 % [",
          round(intervalle.loc[mois].iloc[0]), ";", round(intervalle.loc[mois].iloc[1]), "]")
print("Août 1960 : prévu", round(moyenne_sarima["1960-08-01"]), "| IC 95 % [",
      round(intervalle.loc["1960-08-01"].iloc[0]), ";", round(intervalle.loc["1960-08-01"].iloc[1]),
      "] | observé", int(test["1960-08-01"]))

fig, ax = plt.subplots(figsize=(8, 4.2))
passe = apprentissage["1957-01":]
ax.plot(passe.index, passe.values, color="#64748b", label="Historique 1957-1959")
ax.fill_between(test.index, intervalle.iloc[:, 0], intervalle.iloc[:, 1], color="#0891b2", alpha=0.2,
                label="Intervalle à 95 % (SARIMA)")
ax.plot(test.index, moyenne_sarima.values, color="#0891b2", linestyle="--", label="Prévision SARIMA")
ax.plot(test.index, prevision_hw.values, color="#047857", linestyle=":", label="Prévision Holt-Winters")
ax.plot(test.index, test.values, color="#c2410c", label="Réalité 1960")
ax.set_title("Prévision de 1960 : la réalité ne sort qu'une fois de l'intervalle à 95 %")
ax.set_xlabel("Mois")
ax.set_ylabel("Passagers (milliers)")
ax.legend(loc="upper left", fontsize=8)
fig.savefig("trafic-etape-11-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
                     MAE   RMSE  MAPE_%  biais
naive_saisonniere  47.83  50.71    9.99  47.83
holt_winters       10.30  15.81    2.21  -4.78
sarima             13.26  18.59    2.90 -12.16
Total 1960 : réel 5714 | naïf 5140 | Holt-Winters 5771 | SARIMA 5860
Mois de 1960 dans l'intervalle à 95 % du SARIMA : 11 sur 12
Hors intervalle : 1960-03 | observé 419 | IC 95 % [ 424 ; 514 ]
Août 1960 : prévu 630 | IC 95 % [ 547 ; 726 ] | observé 606
OUTPUT,
                'figure' => 'trafic-etape-11-py.png',
            ],
            'r' => [
                'code' => <<<'R'
print(round(do.call(rbind, resultats), 2))
cat("Total 1960 : réel", sum(test), "| naïf", sum(prevision_naive), "| Holt-Winters", round(sum(prevision_hw)),
    "| SARIMA", round(sum(prevision_sarima$mean)), "\n")
basse <- as.numeric(prevision_sarima$lower)
haute <- as.numeric(prevision_sarima$upper)
dedans <- test >= basse & test <= haute
cat("Mois de 1960 dans l'intervalle à 95 % du SARIMA :", sum(dedans), "sur", length(test), "\n")
for (i in which(!dedans)) {
  cat("Hors intervalle :", sprintf("1960-%02d", i), "| observé", test[i], "| IC 95 % [",
      round(basse[i]), ";", round(haute[i]), "]\n")
}
cat("Août 1960 : prévu", round(prevision_sarima$mean[8]), "| IC 95 % [", round(basse[8]), ";",
    round(haute[8]), "] | observé", test[8], "\n")

png("trafic-etape-11-r.png", width = 880, height = 460, res = 110)
passe <- window(apprentissage, start = c(1957, 1))
mois_test <- as.numeric(time(test))
plot(passe, xlim = c(1957, 1961), ylim = c(250, 750), col = "#64748b", lwd = 2, xlab = "Mois",
     ylab = "Passagers (milliers)", cex.main = 0.9,
     main = "Prévision de 1960 : la réalité ne sort qu'une fois de l'intervalle à 95 %")
polygon(c(mois_test, rev(mois_test)), c(basse, rev(haute)), col = "#bae6fd", border = NA)
lines(mois_test, as.numeric(prevision_sarima$mean), col = "#0891b2", lwd = 2, lty = 2)
lines(mois_test, as.numeric(prevision_hw), col = "#047857", lwd = 2, lty = 3)
lines(mois_test, as.numeric(test), col = "#c2410c", lwd = 2)
legend("topleft", legend = c("Historique 1957-1959", "Intervalle à 95 % (SARIMA)", "Prévision SARIMA",
       "Prévision Holt-Winters", "Réalité 1960"), col = c("#64748b", "#bae6fd", "#0891b2", "#047857", "#c2410c"),
       lwd = c(2, 8, 2, 2, 2), lty = c(1, 1, 2, 3, 1), bty = "n", cex = 0.8)
invisible(dev.off())
R,
                'output' => <<<'OUTPUT'
                    MAE  RMSE MAPE  biais
naive_saisonniere 47.83 50.71 9.99  47.83
holt_winters      24.17 31.98 4.89   9.27
sarima            13.26 18.59 2.90 -12.16
Total 1960 : réel 5714 | naïf 5140 | Holt-Winters 5603 | SARIMA 5860
Mois de 1960 dans l'intervalle à 95 % du SARIMA : 11 sur 12
Hors intervalle : 1960-03 | observé 419 | IC 95 % [ 423 ; 514 ]
Août 1960 : prévu 630 | IC 95 % [ 546 ; 727 ] | observé 606
OUTPUT,
                'figure' => 'trafic-etape-11-r.png',
            ],
        ],
    ],
];
