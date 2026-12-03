<?php

// Projet : Aider au diagnostic du cancer du sein.

return [
    'slug' => 'diagnostic-cancer-sein',
    'title' => 'Aider au diagnostic du cancer du sein',
    'summary' => 'Un projet de classification complet sur 569 tumeurs du sein : exploration des mesures, multicolinéarité, régression logistique et forêt aléatoire comparées par validation croisée, courbes ROC, puis choix d’un seuil qui limite les tumeurs malignes manquées.',
    'context' => 'Un service de sénologie veut un outil d’aide à la décision pour prioriser les examens complémentaires (biopsies) après une cytoponction. Pour chaque tumeur, un logiciel d’analyse d’image a déjà mesuré 30 caractéristiques des noyaux cellulaires : rayon, texture, périmètre, aire, régularité du contour, concavité, symétrie, etc. Le jeu de données réunit 569 tumeurs dont le diagnostic définitif (maligne ou bénigne) est connu. Les deux erreurs possibles n’ont pas le même coût : une fausse alerte entraîne un examen de plus et de l’inquiétude, mais une tumeur maligne classée bénigne (faux négatif) retarde un traitement.',
    'objective' => 'Construire un modèle qui estime la probabilité qu’une tumeur soit maligne, puis choisir un seuil de décision qui détecte au moins 97 % des tumeurs malignes (rappel de la classe maligne) sur les données d’entraînement en validation croisée. On vérifie ensuite ce choix sur un échantillon de test jamais utilisé, en lisant la matrice de confusion, le rappel et la précision. Le modèle doit rester une aide : la décision finale revient au médecin.',
    'dataset' => 'cancer_sein.csv',
    'problem_type' => 'classification',
    'level' => 'intermediaire',
    'duration_minutes' => 100,
    'skills' => [
        'Décrire un jeu de données de classification et la répartition de sa cible',
        'Comparer des distributions par classe avec des boîtes à moustaches',
        'Repérer la multicolinéarité et en tirer une sélection de variables',
        'Séparer entraînement et test de façon stratifiée',
        'Mettre à l’échelle dans un pipeline ou une recette, sans fuite de données',
        'Comparer une régression logistique et une forêt aléatoire par validation croisée',
        'Lire une matrice de confusion, le rappel, la précision et l’AUC',
        'Choisir un seuil de décision selon le coût des erreurs',
    ],
    'conclusion' => 'La régression logistique sur 8 mesures worst_ a été retenue : en validation croisée, elle fait au moins aussi bien que la forêt aléatoire sur 30 mesures (AUC de 0,989 contre 0,988 en Python, 0,997 contre 0,993 en R), avec un rappel plus stable, et elle reste lisible. Le seuil de décision a été abaissé de 0,5 à 0,25 en Python et à 0,20 en R, choisi sur les prédictions de validation croisée pour atteindre un rappel d’au moins 0,97. Sur le test, le modèle Python détecte 52 tumeurs malignes sur 53 (rappel de 0,981) au prix de 2 fausses alertes sur 90 bénignes. En R, avec un autre tirage du test, il n’en détecte que 48 sur 53 (rappel de 0,906) : cinq malignes reçoivent une probabilité très faible et aucun seuil raisonnable ne les rattrape. Cet écart entre les deux langages montre la principale limite : avec 53 malignes dans le test, chaque tumeur manquée fait perdre près de 2 points de rappel, et le chiffre obtenu dépend beaucoup du tirage. Au service, on dirait : le modèle trie correctement la grande majorité des cas et peut servir à signaler en priorité les dossiers suspects, mais il manque encore quelques tumeurs malignes ; il ne doit jamais servir à écarter un examen demandé par le médecin, et il faudrait le valider sur des patientes d’autres centres avant tout usage.',
    'next_steps' => [
        'Ajouter une pénalité (régression logistique ridge, glmnet en R) pour éviter les coefficients démesurés et les probabilités trop proches de 0 ou de 1 observés en R.',
        'Répéter la validation croisée (plusieurs découpages) pour obtenir un intervalle autour du rappel et du seuil, plutôt qu’un chiffre unique.',
        'Examiner une à une les tumeurs malignes manquées avec un médecin pour comprendre ce qui les rend atypiques.',
        'Vérifier la calibration des probabilités, puis valider le modèle sur des données d’un autre hôpital.',
    ],
    'tested_versions' => [
        'python' => ['Python 3.13.5', 'pandas 3.0.3', 'NumPy 2.4.6', 'scikit-learn 1.9.0', 'matplotlib 3.11.2', 'seaborn 0.13.2'],
        'r' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4', 'tidyr 1.3.1', 'ggplot2 4.0.1', 'rsample 1.3.1', 'recipes 1.3.1', 'randomForest 4.7-1.2', 'pROC 1.19.0.1'],
    ],
    'steps' => [
        [
            'title' => 'Charger le fichier CSV',
            'goal' => 'On lit le fichier brut et on vérifie tout de suite ses dimensions et le nom de quelques colonnes. On s’attend à 569 tumeurs, 30 mesures et une colonne de diagnostic. Une erreur de séparateur se verrait ici par un nombre de colonnes égal à 1.',
            'interpretation' => 'Le fichier contient 569 lignes (une par tumeur) et 31 colonnes, en Python comme en R. Les noms suivent une logique régulière : le préfixe mean_ désigne la moyenne d’une mesure sur les noyaux de l’image, le suffixe _error son erreur type, et le préfixe worst_ la moyenne des trois valeurs les plus extrêmes. La dernière colonne, diagnostic, est la cible. La lecture est correcte.',
            'fiches' => ['charger-csv'],
            'python' => [
                'code' => <<<'PY'
import pandas as pd

donnees = pd.read_csv("cancer_sein.csv")
print(donnees.shape)
print(list(donnees.columns[:4]), "...", list(donnees.columns[-2:]))
PY,
                'output' => <<<'OUTPUT'
(569, 31)
['mean_radius', 'mean_texture', 'mean_perimeter', 'mean_area'] ... ['worst_fractal_dimension', 'diagnostic']
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(readr))

donnees <- read_csv("cancer_sein.csv", show_col_types = FALSE)
print(dim(donnees))
print(names(donnees)[c(1:4, 30:31)])
R,
                'output' => <<<'OUTPUT'
[1] 569  31
[1] "mean_radius"             "mean_texture"
[3] "mean_perimeter"          "mean_area"
[5] "worst_fractal_dimension" "diagnostic"
OUTPUT,
            ],
        ],
        [
            'title' => 'Afficher et décrire les données',
            'goal' => 'Avec 31 colonnes, on n’affiche pas tout : on regarde quelques lignes et un résumé chiffré de quatre mesures choisies pour leurs unités différentes, ainsi que le type des colonnes. Le but est de comprendre les ordres de grandeur avant de modéliser.',
            'interpretation' => 'Les 30 mesures sont numériques (float64 en Python, numeric en R) et diagnostic est du texte. Les échelles sont très différentes : mean_concave_points vaut en moyenne 0,049 alors que worst_area vaut 880,583, avec un maximum de 4 254. Une régression logistique sans mise à l’échelle aurait des coefficients impossibles à comparer, et l’optimisation pourrait mal converger : on standardisera les variables à l’étape 7. L’écart entre moyenne et médiane de worst_area (880,583 contre 686,5) signale une distribution étirée vers les grandes tumeurs.',
            'fiches' => ['premier-contact-dataset', 'indicateurs-position-dispersion'],
            'python' => [
                'code' => <<<'PY'
pd.set_option("display.width", 160)
pd.set_option("display.max_columns", None)
apercu = ["mean_radius", "mean_texture", "mean_concave_points", "worst_area", "diagnostic"]
print(donnees[apercu].head(3))
print(donnees.dtypes.value_counts())
resume = donnees[apercu[:-1]].describe().T[["mean", "std", "min", "50%", "max"]]
print(resume.round(3))
PY,
                'output' => <<<'OUTPUT'
   mean_radius  mean_texture  mean_concave_points  worst_area diagnostic
0        17.99         10.38              0.14710      2019.0    maligne
1        20.57         17.77              0.07017      1956.0    maligne
2        19.69         21.25              0.12790      1709.0    maligne
float64    30
str         1
Name: count, dtype: int64
                        mean      std      min      50%       max
mean_radius           14.127    3.524    6.981   13.370    28.110
mean_texture          19.290    4.301    9.710   18.840    39.280
mean_concave_points    0.049    0.039    0.000    0.034     0.201
worst_area           880.583  569.357  185.200  686.500  4254.000
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
options(width = 160)
apercu <- c("mean_radius", "mean_texture", "mean_concave_points", "worst_area", "diagnostic")
print(head(donnees[, apercu], 3))
print(table(sapply(donnees, class)))
resume <- t(sapply(donnees[, apercu[1:4]], function(x) {
  c(moyenne = mean(x), ecart_type = sd(x), min = min(x), mediane = median(x), max = max(x))
}))
print(round(resume, 3))
R,
                'output' => <<<'OUTPUT'
# A tibble: 3 × 5
  mean_radius mean_texture mean_concave_points worst_area diagnostic
        <dbl>        <dbl>               <dbl>      <dbl> <chr>
1        18.0         10.4              0.147        2019 maligne
2        20.6         17.8              0.0702       1956 maligne
3        19.7         21.2              0.128        1709 maligne

character   numeric
        1        30
                    moyenne ecart_type     min mediane      max
mean_radius          14.127      3.524   6.981  13.370   28.110
mean_texture         19.290      4.301   9.710  18.840   39.280
mean_concave_points   0.049      0.039   0.000   0.034    0.201
worst_area          880.583    569.357 185.200 686.500 4254.000
OUTPUT,
            ],
        ],
        [
            'title' => 'Contrôler la qualité et la répartition de la cible',
            'goal' => 'On compte les valeurs manquantes et les lignes en double, puis on regarde combien de tumeurs sont malignes. Cette proportion sert de repère : un modèle qui répondrait toujours « bénigne » aurait déjà une exactitude égale à la part des bénignes, tout en manquant toutes les malignes.',
            'interpretation' => 'Il n’y a ni valeur manquante ni doublon : aucune correction n’est nécessaire. Le jeu compte 357 tumeurs bénignes (62,7 %) et 212 malignes (37,3 %). Le déséquilibre est modéré : il ne justifie pas de rééchantillonnage, mais il impose deux précautions. D’abord, garder la même proportion de malignes dans l’entraînement et le test (séparation stratifiée). Ensuite, ne pas juger le modèle sur l’exactitude seule : une exactitude de 0,627 s’obtient sans rien apprendre. On suivra surtout le rappel des malignes.',
            'fiches' => ['valeurs-manquantes-diagnostic', 'doublons-incoherences', 'donnees-desequilibrees'],
            'python' => [
                'code' => <<<'PY'
print("Valeurs manquantes :", donnees.isna().sum().sum())
print("Lignes en double :", donnees.duplicated().sum())
print(donnees["diagnostic"].value_counts())
print(donnees["diagnostic"].value_counts(normalize=True).round(3))
PY,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0
diagnostic
benigne    357
maligne    212
Name: count, dtype: int64
diagnostic
benigne    0.627
maligne    0.373
Name: proportion, dtype: float64
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
cat("Valeurs manquantes :", sum(is.na(donnees)), "\n")
cat("Lignes en double :", sum(duplicated(donnees)), "\n")
print(table(donnees$diagnostic))
print(round(prop.table(table(donnees$diagnostic)), 3))
R,
                'output' => <<<'OUTPUT'
Valeurs manquantes : 0
Lignes en double : 0

benigne maligne
    357     212

benigne maligne
  0.627   0.373
OUTPUT,
            ],
        ],
        [
            'title' => 'Comparer quelques mesures selon le diagnostic',
            'goal' => 'Avant de modéliser, on vérifie visuellement que les mesures distinguent les deux types de tumeurs. Des boîtes à moustaches côte à côte, une par diagnostic, montrent la médiane, la dispersion et le recouvrement entre les groupes. On choisit trois mesures prometteuses et une qui l’est moins, pour comparer.',
            'interpretation' => 'Les tumeurs malignes sont nettement plus grandes : rayon worst médian de 20,59 contre 13,35 pour les bénignes. Leur contour est aussi plus creusé : worst_concave_points médian de 0,182 contre 0,074. Sur le graphique, les boîtes de ces deux mesures ne se chevauchent presque pas, ce qui annonce un problème assez facile. La texture sépare moins bien (28,945 contre 22,82), et la dimension fractale très peu (0,088 contre 0,077, boîtes largement superposées). Les deux langages donnent les mêmes médianes. Aucune valeur extrême ne paraît aberrante : ce sont de grosses tumeurs réelles, on les garde.',
            'fiches' => ['histogramme-densite-boxplot', 'comparer-deux-moyennes'],
            'figure_alt' => 'Quatre paires de boîtes à moustaches, bénigne en bleu et maligne en orange : pour worst_radius et worst_concave_points, la boîte des malignes est nettement au-dessus de celle des bénignes ; pour worst_texture le décalage est plus faible ; pour worst_fractal_dimension les deux boîtes se recouvrent largement.',
            'python' => [
                'code' => <<<'PY'
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import seaborn as sns

exemples = ["worst_radius", "worst_concave_points", "worst_texture", "worst_fractal_dimension"]
print(donnees.groupby("diagnostic")[exemples].median().T.round(3))

couleurs = {"benigne": "#0891b2", "maligne": "#c2410c"}
fig, axes = plt.subplots(1, 4, figsize=(12, 4))
for ax, variable in zip(axes, exemples):
    sns.boxplot(data=donnees, x="diagnostic", y=variable, hue="diagnostic", order=["benigne", "maligne"],
                palette=couleurs, legend=False, ax=ax)
    ax.set_xticks([0, 1], ["bénigne", "maligne"])
    ax.set_xlabel("")
    ax.set_title(variable, fontsize=10)
    ax.set_ylabel("")
fig.suptitle("Taille et concavité séparent bien les tumeurs, la dimension fractale beaucoup moins")
fig.tight_layout()
fig.savefig("cancer-etape-4-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
diagnostic               benigne  maligne
worst_radius              13.350   20.590
worst_concave_points       0.074    0.182
worst_texture             22.820   28.945
worst_fractal_dimension    0.077    0.088
OUTPUT,
                'figure' => 'cancer-etape-4-py.png',
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(dplyr))
suppressPackageStartupMessages(library(tidyr))
suppressPackageStartupMessages(library(ggplot2))

exemples <- c("worst_radius", "worst_concave_points", "worst_texture", "worst_fractal_dimension")
medianes <- donnees |>
  group_by(diagnostic) |>
  summarise(across(all_of(exemples), ~ round(median(.x), 3)))
print(as.data.frame(medianes))

longues <- donnees |>
  select(diagnostic, all_of(exemples)) |>
  pivot_longer(-diagnostic, names_to = "variable", values_to = "valeur") |>
  mutate(variable = factor(variable, levels = exemples))
graphique <- ggplot(longues, aes(x = diagnostic, y = valeur, fill = diagnostic)) +
  geom_boxplot(show.legend = FALSE) +
  facet_wrap(~ variable, scales = "free_y", nrow = 1) +
  scale_fill_manual(values = c(benigne = "#0891b2", maligne = "#c2410c")) +
  scale_x_discrete(labels = c(benigne = "bénigne", maligne = "maligne")) +
  labs(title = "Taille et concavité séparent bien les tumeurs, la dimension fractale beaucoup moins",
       x = NULL, y = NULL) +
  theme_minimal()
ggsave("cancer-etape-4-r.png", graphique, width = 11, height = 4, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
  diagnostic worst_radius worst_concave_points worst_texture worst_fractal_dimension
1    benigne        13.35                0.074        22.820                   0.077
2    maligne        20.59                0.182        28.945                   0.088
OUTPUT,
                'figure' => 'cancer-etape-4-r.png',
            ],
        ],
        [
            'title' => 'Repérer les mesures redondantes',
            'goal' => 'Le rayon, le périmètre et l’aire d’un noyau décrivent la même chose : sa taille. Quand plusieurs variables explicatives sont presque parfaitement corrélées (multicolinéarité), une régression logistique devient instable : ses coefficients varient beaucoup d’un échantillon à l’autre et deviennent illisibles. On mesure donc les corrélations entre les 30 mesures, puis on décide quelles variables donner à la régression logistique.',
            'interpretation' => 'Sur les 435 paires de mesures, 21 ont une corrélation supérieure à 0,9. Les plus fortes relient rayon, périmètre et aire : 0,998 entre mean_radius et mean_perimeter, 0,994 entre worst_radius et worst_perimeter, 0,984 entre worst_radius et worst_area. La carte des corrélations des mesures worst_ montre aussi un deuxième bloc, plus modéré : compacité, concavité et points concaves (0,80 à 0,89). Décision : pour la régression logistique, on garde les 8 mesures worst_ (les plus discriminantes à l’étape 4) en retirant worst_perimeter et worst_area, redondants avec worst_radius. La forêt aléatoire, peu gênée par la multicolinéarité pour prédire, recevra les 30 mesures.',
            'fiches' => ['multicolinearite', 'correlation', 'selection-variables'],
            'figure_alt' => 'Carte de chaleur des corrélations entre les 10 mesures worst_, du blanc (corrélation nulle) au rouge foncé (corrélation de 1) : un bloc rouge foncé réunit rayon, périmètre et aire (0,98 à 0,99), un deuxième bloc plus clair réunit compacité, concavité et points concaves, et la texture est peu liée aux autres mesures.',
            'python' => [
                'code' => <<<'PY'
import numpy as np

mesures = [colonne for colonne in donnees.columns if colonne != "diagnostic"]
matrice = donnees[mesures].corr()
haut = np.triu(np.ones(matrice.shape, dtype=bool), k=1)
paires = matrice.where(haut).stack().dropna().sort_values(key=abs, ascending=False)
print("Paires de mesures :", len(paires), "| corrélation > 0,9 :", (paires.abs() > 0.9).sum())
print(paires.head(6).round(3).to_string())

variables_logit = [v for v in mesures if v.startswith("worst_")
                   and v not in ("worst_perimeter", "worst_area")]
print("Variables gardées pour la régression logistique :", len(variables_logit))

pires = [v for v in mesures if v.startswith("worst_")]
fig, ax = plt.subplots(figsize=(7.5, 6))
sns.heatmap(donnees[pires].corr(), annot=True, fmt=".2f", cmap="vlag", vmin=-1, vmax=1,
            xticklabels=[v.replace("worst_", "") for v in pires],
            yticklabels=[v.replace("worst_", "") for v in pires], ax=ax)
ax.set_title("Mesures worst_ : rayon, périmètre et aire sont quasi identiques")
fig.savefig("cancer-etape-5-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Paires de mesures : 435 | corrélation > 0,9 : 21
mean_radius      mean_perimeter     0.998
worst_radius     worst_perimeter    0.994
mean_radius      mean_area          0.987
mean_perimeter   mean_area          0.987
worst_radius     worst_area         0.984
worst_perimeter  worst_area         0.978
Variables gardées pour la régression logistique : 8
OUTPUT,
                'figure' => 'cancer-etape-5-py.png',
            ],
            'r' => [
                'code' => <<<'R'
mesures <- setdiff(names(donnees), "diagnostic")
matrice <- cor(donnees[, mesures])
indices <- which(upper.tri(matrice), arr.ind = TRUE)
paires <- data.frame(variable_1 = rownames(matrice)[indices[, 1]],
                     variable_2 = colnames(matrice)[indices[, 2]],
                     correlation = matrice[indices])
paires <- paires[order(-abs(paires$correlation)), ]
cat("Paires de mesures :", nrow(paires), "| corrélation > 0,9 :", sum(abs(paires$correlation) > 0.9), "\n")
print(head(transform(paires, correlation = round(correlation, 3)), 6), row.names = FALSE)

variables_logit <- setdiff(grep("^worst_", mesures, value = TRUE), c("worst_perimeter", "worst_area"))
cat("Variables gardées pour la régression logistique :", length(variables_logit), "\n")

pires <- grep("^worst_", mesures, value = TRUE)
correlations_pires <- as.data.frame(as.table(cor(donnees[, pires]))) |>
  mutate(across(c(Var1, Var2), ~ factor(sub("worst_", "", .x), levels = sub("worst_", "", pires))))
graphique <- ggplot(correlations_pires, aes(x = Var1, y = Var2, fill = Freq)) +
  geom_tile(colour = "white") +
  geom_text(aes(label = sprintf("%.2f", Freq)), size = 2.6) +
  scale_fill_gradient2(low = "#6366f1", mid = "white", high = "#be123c", limits = c(-1, 1), name = "r") +
  scale_y_discrete(limits = rev) +
  labs(title = "Mesures worst_ : rayon, périmètre et aire sont quasi identiques", x = NULL, y = NULL) +
  theme_minimal() +
  theme(axis.text.x = element_text(angle = 45, hjust = 1))
ggsave("cancer-etape-5-r.png", graphique, width = 7.5, height = 6, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Paires de mesures : 435 | corrélation > 0,9 : 21
      variable_1      variable_2 correlation
     mean_radius  mean_perimeter       0.998
    worst_radius worst_perimeter       0.994
     mean_radius       mean_area       0.987
  mean_perimeter       mean_area       0.987
    worst_radius      worst_area       0.984
 worst_perimeter      worst_area       0.978
Variables gardées pour la régression logistique : 8
OUTPUT,
                'figure' => 'cancer-etape-5-r.png',
            ],
        ],
        [
            'title' => 'Séparer entraînement et test en respectant les proportions',
            'goal' => 'On met de côté 25 % des tumeurs pour le test final, tirées avec une graine fixe (42). La séparation est stratifiée : le tirage se fait séparément dans chaque classe, pour que la part de malignes soit la même dans les deux échantillons. Le test ne servira qu’à la toute fin ; tous les choix (modèle, seuil) se feront sur l’entraînement.',
            'interpretation' => 'On obtient 426 tumeurs pour l’entraînement et 143 pour le test, dans les deux langages. La part de malignes est de 0,373 en entraînement et de 0,371 en test : la stratification a bien fonctionné. Le test ne contient que 53 tumeurs malignes, un chiffre à garder en tête : une seule maligne manquée y fera baisser le rappel de près de 2 points. Python (train_test_split) et R (initial_split du package rsample) ne tirent pas les mêmes tumeurs, donc les résultats des étapes suivantes différeront entre les deux langages.',
            'fiches' => ['separation-entrainement-test', 'donnees-desequilibrees'],
            'python' => [
                'code' => <<<'PY'
from sklearn.model_selection import train_test_split

X_train, X_test, diagnostic_train, diagnostic_test = train_test_split(
    donnees[mesures], donnees["diagnostic"], test_size=0.25,
    stratify=donnees["diagnostic"], random_state=42)
print("Entraînement :", len(X_train), "lignes | test :", len(X_test), "lignes")
print("Part de malignes :", round((diagnostic_train == "maligne").mean(), 3), "(entraînement) et",
      round((diagnostic_test == "maligne").mean(), 3), "(test)")
print("Malignes dans le test :", (diagnostic_test == "maligne").sum())
PY,
                'output' => <<<'OUTPUT'
Entraînement : 426 lignes | test : 143 lignes
Part de malignes : 0.373 (entraînement) et 0.371 (test)
Malignes dans le test : 53
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(rsample))

set.seed(42)
decoupage <- initial_split(donnees, prop = 0.75, strata = diagnostic)
train <- training(decoupage)
test <- testing(decoupage)
cat("Entraînement :", nrow(train), "lignes | test :", nrow(test), "lignes\n")
cat("Part de malignes :", round(mean(train$diagnostic == "maligne"), 3), "(entraînement) et",
    round(mean(test$diagnostic == "maligne"), 3), "(test)\n")
cat("Malignes dans le test :", sum(test$diagnostic == "maligne"), "\n")
R,
                'output' => <<<'OUTPUT'
Entraînement : 426 lignes | test : 143 lignes
Part de malignes : 0.373 (entraînement) et 0.371 (test)
Malignes dans le test : 53
OUTPUT,
            ],
        ],
        [
            'title' => 'Préparer la cible et la mise à l’échelle',
            'goal' => 'On code la cible en 0 et 1, avec maligne = 1 : c’est la classe qu’on cherche à détecter, et le rappel sera calculé pour elle. On standardise ensuite les 8 variables de la régression logistique (moyenne 0, écart-type 1). Les moyennes et écarts-types doivent être appris sur l’entraînement seulement, puis appliqués tels quels au test : c’est le rôle du pipeline en Python et de la recette (package recipes) en R.',
            'interpretation' => 'L’entraînement contient 159 malignes sur 426. Les moyennes apprises (16,366 pour worst_radius en Python, 16,376 en R) viennent uniquement de l’entraînement, ce qui explique la petite différence entre langages. Une fois transformé, le test n’a pas exactement une moyenne nulle (-0,078, -0,11 et 0,022 en Python ; -0,085, -0,061 et -0,13 en R) : c’est normal et c’est la preuve qu’aucune information du test n’a servi à la préparation. En Python, le pipeline enchaîne la mise à l’échelle et la régression ; il sera réentraîné à chaque pli de la validation croisée. On désactive la pénalité de scikit-learn (C=inf), active par défaut, pour obtenir la même régression logistique classique que glm en R.',
            'fiches' => ['mise-a-echelle', 'pipelines-preparation', 'fuite-donnees'],
            'python' => [
                'code' => <<<'PY'
from sklearn.preprocessing import StandardScaler
from sklearn.pipeline import Pipeline
from sklearn.linear_model import LogisticRegression

y_train = (diagnostic_train == "maligne").astype(int)
y_test = (diagnostic_test == "maligne").astype(int)
print("Cible : maligne = 1 |", y_train.sum(), "malignes sur", len(y_train), "en entraînement")

echelle = StandardScaler().fit(X_train[variables_logit])
trois = variables_logit[:3]
print("Moyennes apprises sur l'entraînement :", np.round(echelle.mean_[:3], 3))
test_centre = pd.DataFrame(echelle.transform(X_test[variables_logit]), columns=variables_logit)
print("Test une fois transformé, moyennes :", test_centre[trois].mean().round(3).tolist())

modele_logit = Pipeline([("echelle", StandardScaler()),
                         ("logit", LogisticRegression(C=np.inf, max_iter=5000))])
print(modele_logit)
PY,
                'output' => <<<'OUTPUT'
Cible : maligne = 1 | 159 malignes sur 426 en entraînement
Moyennes apprises sur l'entraînement : [16.366 25.844  0.132]
Test une fois transformé, moyennes : [-0.078, -0.11, 0.022]
Pipeline(steps=[('echelle', StandardScaler()),
                ('logit', LogisticRegression(C=inf, max_iter=5000))])
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(recipes))

train <- train |> mutate(maligne = as.integer(diagnostic == "maligne"))
test <- test |> mutate(maligne = as.integer(diagnostic == "maligne"))
cat("Cible : maligne = 1 |", sum(train$maligne), "malignes sur", nrow(train), "en entraînement\n")

recette <- recipe(reformulate(variables_logit, "maligne"), data = train) |>
  step_normalize(all_predictors()) |>
  prep(training = train)
cat("Moyennes apprises sur l'entraînement :", round(recette$steps[[1]]$means[1:3], 3), "\n")
train_norm <- bake(recette, new_data = train)
test_norm <- bake(recette, new_data = test)
cat("Test une fois transformé, moyennes :", round(colMeans(test_norm[, 1:3]), 3), "\n")
R,
                'output' => <<<'OUTPUT'
Cible : maligne = 1 | 159 malignes sur 426 en entraînement
Moyennes apprises sur l'entraînement : 16.376 25.776 0.133
Test une fois transformé, moyennes : -0.085 -0.061 -0.13
OUTPUT,
            ],
        ],
        [
            'title' => 'Entraîner une régression logistique',
            'goal' => 'La régression logistique estime la probabilité qu’une tumeur soit maligne à partir d’une combinaison des 8 mesures standardisées. Par défaut, on classe maligne toute tumeur dont la probabilité atteint 0,5. On lit les coefficients, puis la matrice de confusion du test, avec trois indicateurs : la précision (part de vraies malignes parmi les tumeurs signalées), le rappel (part des malignes effectivement détectées) et l’exactitude (part de bonnes réponses).',
            'interpretation' => 'Le rayon worst a de loin le plus fort coefficient (6,28 en Python, 15,35 en R) : à autres mesures égales, une tumeur plus grande est beaucoup plus probablement maligne. Viennent ensuite la texture, les points concaves et la concavité. Le coefficient négatif de la compacité (-1,44 en Python, -6,25 en R) ne veut pas dire qu’une tumeur compacte est rassurante : c’est un effet de la corrélation avec la concavité, qui porte déjà l’information. Les coefficients sont bien plus grands en R et la dimension fractale y change de signe : sur ce tirage, les deux classes sont presque parfaitement séparables et la régression sans pénalité pousse ses coefficients vers des valeurs extrêmes. Sur le test, Python ne manque qu’une maligne sur 53 (rappel de 0,981, précision de 1,000, exactitude de 0,993). En R, cinq malignes sont manquées (rappel de 0,906) pour une seule fausse alerte (précision de 0,980). Ces cinq faux négatifs sont l’erreur la plus grave dans ce contexte.',
            'fiches' => ['regression-logistique', 'matrice-confusion-metriques'],
            'python' => [
                'code' => <<<'PY'
from sklearn.metrics import confusion_matrix, precision_score, recall_score, accuracy_score

def evaluer(reel, predit):
    matrice = pd.DataFrame(confusion_matrix(reel, predit),
                           index=["réel bénigne", "réel maligne"],
                           columns=["prédit bénigne", "prédit maligne"])
    print(matrice)
    print(f"Précision : {precision_score(reel, predit):.3f}  Rappel : {recall_score(reel, predit):.3f}"
          f"  Exactitude : {accuracy_score(reel, predit):.3f}")

modele_logit.fit(X_train[variables_logit], y_train)
coefficients = pd.Series(modele_logit.named_steps["logit"].coef_[0], index=variables_logit)
print(coefficients.round(2).to_string())
proba_logit = modele_logit.predict_proba(X_test[variables_logit])[:, 1]
evaluer(y_test, (proba_logit >= 0.5).astype(int))
PY,
                'output' => <<<'OUTPUT'
worst_radius               6.28
worst_texture              1.85
worst_smoothness           1.20
worst_compactness         -1.44
worst_concavity            1.55
worst_concave_points       1.84
worst_symmetry             0.75
worst_fractal_dimension   -0.68
              prédit bénigne  prédit maligne
réel bénigne              90               0
réel maligne               1              52
Précision : 1.000  Rappel : 0.981  Exactitude : 0.993
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
evaluer <- function(reel, predit) {
  matrice <- table(factor(reel, levels = c(0, 1), labels = c("réel bénigne", "réel maligne")),
                   factor(predit, levels = c(0, 1), labels = c("prédit bénigne", "prédit maligne")))
  print(matrice)
  vp <- matrice[2, 2]
  cat(sprintf("Précision : %.3f  Rappel : %.3f  Exactitude : %.3f\n",
              vp / sum(matrice[, 2]), vp / sum(matrice[2, ]), sum(diag(matrice)) / sum(matrice)))
}

logit <- glm(maligne ~ ., data = train_norm, family = binomial)
print(data.frame(coefficient = round(coef(logit)[-1], 2)))
proba_logit <- predict(logit, test_norm, type = "response")
evaluer(test$maligne, as.integer(proba_logit >= 0.5))
R,
                'output' => <<<'OUTPUT'
                        coefficient
worst_radius                  15.35
worst_texture                  3.36
worst_smoothness               2.82
worst_compactness             -6.25
worst_concavity                4.19
worst_concave_points           4.37
worst_symmetry                 1.23
worst_fractal_dimension        2.06

               prédit bénigne prédit maligne
  réel bénigne             89              1
  réel maligne              5             48
Précision : 0.980  Rappel : 0.906  Exactitude : 0.958
OUTPUT,
            ],
        ],
        [
            'title' => 'Entraîner une forêt aléatoire et comparer par validation croisée',
            'goal' => 'Une forêt aléatoire peut capter des effets non linéaires et utiliser les 30 mesures sans souffrir de leur redondance. Pour comparer les deux modèles sans toucher au test, on utilise une validation croisée stratifiée à 5 plis sur l’entraînement : chaque modèle est entraîné 5 fois sur 4 plis et évalué sur le cinquième. On regarde l’AUC moyenne et le rappel moyen, avec leur écart-type entre plis. En R, la régression logistique de la validation croisée utilise les variables brutes : sans pénalité, la standardisation ne change pas ses prédictions.',
            'interpretation' => 'Les deux modèles sont très proches en AUC : 0,989 pour la régression logistique contre 0,988 pour la forêt en Python, 0,997 contre 0,993 en R. Au seuil de 0,5, la régression logistique a un meilleur rappel (0,950 contre 0,937 en Python, 0,962 contre 0,955 en R) et il varie moins d’un pli à l’autre (écart-type de 0,016 contre 0,034 en Python, 0,015 contre 0,054 en R). Sur le test, la forêt manque 6 malignes en Python (rappel de 0,887) et 5 en R (rappel de 0,906). Décision : on retient la régression logistique, au moins aussi performante, plus stable et beaucoup plus facile à expliquer à un médecin. La forêt servira de point de comparaison pour l’importance des variables.',
            'fiches' => ['random-forest', 'validation-croisee', 'comparer-modeles'],
            'python' => [
                'code' => <<<'PY'
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import StratifiedKFold, cross_validate

plis = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
foret = RandomForestClassifier(n_estimators=300, random_state=42)
candidats = [("Régression logistique", modele_logit, variables_logit),
             ("Forêt aléatoire", foret, mesures)]
for nom, modele, colonnes in candidats:
    scores = cross_validate(modele, X_train[colonnes], y_train, cv=plis, scoring=["roc_auc", "recall"])
    print(f"{nom} : AUC = {scores['test_roc_auc'].mean():.3f} (écart-type {scores['test_roc_auc'].std():.3f})"
          f"  rappel = {scores['test_recall'].mean():.3f} (écart-type {scores['test_recall'].std():.3f})")

foret.fit(X_train, y_train)
proba_foret = foret.predict_proba(X_test)[:, 1]
print("Forêt aléatoire sur le test, seuil 0,5 :")
evaluer(y_test, (proba_foret >= 0.5).astype(int))
PY,
                'output' => <<<'OUTPUT'
Régression logistique : AUC = 0.989 (écart-type 0.009)  rappel = 0.950 (écart-type 0.016)
Forêt aléatoire : AUC = 0.988 (écart-type 0.009)  rappel = 0.937 (écart-type 0.034)
Forêt aléatoire sur le test, seuil 0,5 :
              prédit bénigne  prédit maligne
réel bénigne              90               0
réel maligne               6              47
Précision : 1.000  Rappel : 0.887  Exactitude : 0.958
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
suppressPackageStartupMessages(library(randomForest))
suppressPackageStartupMessages(library(pROC))

set.seed(42)
plis <- integer(nrow(train))
for (classe in c(0, 1)) {
  lignes <- which(train$maligne == classe)
  plis[lignes] <- sample(rep(1:5, length.out = length(lignes)))
}
oof_logit <- oof_foret <- numeric(nrow(train))
for (k in 1:5) {
  apprentissage <- train[plis != k, ]
  validation <- train[plis == k, ]
  modele <- glm(reformulate(variables_logit, "maligne"), data = apprentissage, family = binomial)
  oof_logit[plis == k] <- predict(modele, validation, type = "response")
  modele <- randomForest(x = as.data.frame(apprentissage[, mesures]),
                         y = factor(apprentissage$maligne), ntree = 300)
  oof_foret[plis == k] <- predict(modele, as.data.frame(validation[, mesures]), type = "prob")[, "1"]
}
resumer <- function(nom, proba) {
  auc_plis <- sapply(1:5, function(k) auc(train$maligne[plis == k], proba[plis == k],
                                          levels = c(0, 1), direction = "<", quiet = TRUE))
  rappel_plis <- sapply(1:5, function(k) mean(proba[plis == k & train$maligne == 1] >= 0.5))
  cat(sprintf("%s : AUC = %.3f (écart-type %.3f)  rappel = %.3f (écart-type %.3f)\n",
              nom, mean(auc_plis), sd(auc_plis), mean(rappel_plis), sd(rappel_plis)))
}
resumer("Régression logistique", oof_logit)
resumer("Forêt aléatoire", oof_foret)

set.seed(42)
foret <- randomForest(x = as.data.frame(train[, mesures]), y = factor(train$maligne), ntree = 300)
proba_foret <- predict(foret, as.data.frame(test[, mesures]), type = "prob")[, "1"]
cat("Forêt aléatoire sur le test, seuil 0,5 :\n")
evaluer(test$maligne, as.integer(proba_foret >= 0.5))
R,
                'output' => <<<'OUTPUT'
Régression logistique : AUC = 0.997 (écart-type 0.002)  rappel = 0.962 (écart-type 0.015)
Forêt aléatoire : AUC = 0.993 (écart-type 0.007)  rappel = 0.955 (écart-type 0.054)
Forêt aléatoire sur le test, seuil 0,5 :

               prédit bénigne prédit maligne
  réel bénigne             88              2
  réel maligne              5             48
Précision : 0.960  Rappel : 0.906  Exactitude : 0.951
OUTPUT,
            ],
        ],
        [
            'title' => 'Tracer les courbes ROC et comparer les AUC',
            'goal' => 'Le rappel et la précision dépendent du seuil choisi. La courbe ROC montre tous les compromis possibles : pour chaque seuil, le taux de malignes détectées (en ordonnée) contre le taux de bénignes signalées à tort (en abscisse). L’AUC, l’aire sous la courbe, résume la capacité du modèle à classer une maligne au-dessus d’une bénigne : 0,5 pour le hasard, 1 pour un classement parfait.',
            'interpretation' => 'Sur le test Python, les deux modèles sont presque parfaits : AUC de 0,997 pour la régression logistique et de 0,996 pour la forêt. Leurs courbes montent presque à la verticale le long de l’axe de gauche, puis atteignent un rappel de 1 avant 15 % de fausses alertes. Sur le test R, les AUC sont plus faibles (0,972 et 0,977) : quelques malignes reçoivent une probabilité plus basse que la plupart des bénignes, ce qui fait plafonner les courbes vers 0,96 avant de rejoindre 1. Les deux modèles s’échangent la première place selon le langage : l’écart entre eux n’est pas significatif sur 143 tumeurs, ce qui confirme le choix de la régression logistique fait en validation croisée. Une AUC élevée ne suffit pas : il reste à choisir le point de la courbe où l’on veut travailler.',
            'fiches' => ['courbe-roc-auc'],
            'figure_alt' => 'Courbes ROC de la régression logistique (bleu) et de la forêt aléatoire (orange) sur le test, avec la diagonale du hasard en pointillés gris : les deux courbes montent presque verticalement jusqu’à un taux de vrais positifs supérieur à 0,9, très loin au-dessus de la diagonale.',
            'python' => [
                'code' => <<<'PY'
from sklearn.metrics import roc_curve, roc_auc_score

fig, ax = plt.subplots(figsize=(6, 6))
for nom, proba, couleur in [("Régression logistique", proba_logit, "#0891b2"),
                            ("Forêt aléatoire", proba_foret, "#c2410c")]:
    auc = roc_auc_score(y_test, proba)
    print(f"{nom} : AUC sur le test = {auc:.3f}")
    taux_fp, taux_vp, _ = roc_curve(y_test, proba)
    ax.plot(taux_fp, taux_vp, color=couleur, label=f"{nom} (AUC = {auc:.3f})")
ax.plot([0, 1], [0, 1], color="#64748b", linestyle="--", label="Hasard")
ax.set_title("Les deux modèles séparent presque parfaitement les tumeurs")
ax.set_xlabel("Taux de faux positifs (bénignes signalées)")
ax.set_ylabel("Taux de vrais positifs (rappel des malignes)")
ax.legend(loc="lower right")
fig.savefig("cancer-etape-10-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Régression logistique : AUC sur le test = 0.997
Forêt aléatoire : AUC sur le test = 0.996
OUTPUT,
                'figure' => 'cancer-etape-10-py.png',
            ],
            'r' => [
                'code' => <<<'R'
roc_logit <- roc(test$maligne, proba_logit, levels = c(0, 1), direction = "<", quiet = TRUE)
roc_foret <- roc(test$maligne, proba_foret, levels = c(0, 1), direction = "<", quiet = TRUE)
cat(sprintf("Régression logistique : AUC sur le test = %.3f\n", auc(roc_logit)))
cat(sprintf("Forêt aléatoire : AUC sur le test = %.3f\n", auc(roc_foret)))

courbes <- rbind(
  data.frame(modele = sprintf("Régression logistique (AUC = %.3f)", auc(roc_logit)),
             taux_fp = 1 - roc_logit$specificities, taux_vp = roc_logit$sensitivities),
  data.frame(modele = sprintf("Forêt aléatoire (AUC = %.3f)", auc(roc_foret)),
             taux_fp = 1 - roc_foret$specificities, taux_vp = roc_foret$sensitivities))
graphique <- ggplot(courbes, aes(x = taux_fp, y = taux_vp, colour = modele)) +
  geom_abline(slope = 1, intercept = 0, colour = "#64748b", linetype = "dashed") +
  geom_path() +
  scale_colour_manual(values = c("#c2410c", "#0891b2"), name = NULL) +
  coord_equal() +
  labs(title = "Les deux modèles séparent presque parfaitement les tumeurs",
       x = "Taux de faux positifs (bénignes signalées)", y = "Taux de vrais positifs (rappel des malignes)") +
  theme_minimal() +
  theme(legend.position = "bottom")
ggsave("cancer-etape-10-r.png", graphique, width = 6, height = 6.5, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Régression logistique : AUC sur le test = 0.972
Forêt aléatoire : AUC sur le test = 0.977
OUTPUT,
                'figure' => 'cancer-etape-10-r.png',
            ],
        ],
        [
            'title' => 'Choisir un seuil qui favorise le rappel des malignes',
            'goal' => 'Manquer une tumeur maligne coûte bien plus cher qu’une fausse alerte : on accepte donc de signaler un peu plus de tumeurs bénignes pour en manquer moins de malignes, en abaissant le seuil de 0,5. Le seuil ne doit pas être choisi sur le test, sinon le test ne mesurerait plus rien d’honnête. On utilise les probabilités de validation croisée sur l’entraînement (chaque tumeur est prédite par un modèle qui ne l’a pas vue) et on retient le plus haut seuil qui donne un rappel d’au moins 0,97. On l’applique ensuite, une seule fois, au test.',
            'interpretation' => 'En validation croisée, le rappel monte quand le seuil baisse, et la précision diminue : c’est le compromis attendu. En Python, le rappel passe de 0,950 à 0,5 à 0,987 à 0,25 (157 malignes détectées sur 159), pour une précision qui baisse de 0,956 à 0,929 ; le seuil retenu est 0,25. En R, il faut descendre à 0,20 pour atteindre un rappel de 0,975, avec une précision de 0,939. Sur le test Python, le rappel reste à 0,981 : la seule maligne manquée a une probabilité de 0,04, trop basse pour être rattrapée, et le seuil ajoute 2 fausses alertes (précision de 0,963). Sur le test R, le rappel reste à 0,906 : les cinq malignes manquées ont des probabilités de 0, 0, 0,015, 0,068 et 0,167, toutes sous le seuil, et le seuil ajoute une fausse alerte. Il faut le dire honnêtement : le seuil garantit un rappel d’environ 0,97 en moyenne sur de nombreuses tumeurs, pas sur un petit test de 53 malignes où chaque cas pèse près de 2 points. Descendre encore le seuil pour rattraper ces cas reviendrait à régler le modèle sur le test et multiplierait les fausses alertes. On garde donc 0,25 en Python et 0,20 en R.',
            'fiches' => ['matrice-confusion-metriques', 'courbe-roc-auc', 'calibration-probabilites'],
            'python' => [
                'code' => <<<'PY'
from sklearn.model_selection import cross_val_predict

proba_oof = cross_val_predict(modele_logit, X_train[variables_logit], y_train, cv=plis,
                              method="predict_proba")[:, 1]
grille = pd.DataFrame({"seuil": np.round(np.arange(0.50, 0.04, -0.05), 2)})
grille["rappel"] = [recall_score(y_train, (proba_oof >= s).astype(int)) for s in grille["seuil"]]
grille["precision"] = [precision_score(y_train, (proba_oof >= s).astype(int)) for s in grille["seuil"]]
print(grille.round(3).to_string(index=False))

seuil = grille.loc[grille["rappel"] >= 0.97, "seuil"].max()
print("Seuil retenu :", seuil)
evaluer(y_test, (proba_logit >= seuil).astype(int))
manquees = np.sort(proba_logit[(y_test == 1).to_numpy() & (proba_logit < seuil)])
print("Probabilités des malignes encore manquées :", manquees.round(3))
PY,
                'output' => <<<'OUTPUT'
 seuil  rappel  precision
  0.50   0.950      0.956
  0.45   0.956      0.950
  0.40   0.956      0.944
  0.35   0.962      0.939
  0.30   0.969      0.933
  0.25   0.987      0.929
  0.20   0.987      0.913
  0.15   0.987      0.902
  0.10   0.987      0.872
  0.05   0.987      0.809
Seuil retenu : 0.25
              prédit bénigne  prédit maligne
réel bénigne              88               2
réel maligne               1              52
Précision : 0.963  Rappel : 0.981  Exactitude : 0.979
Probabilités des malignes encore manquées : [0.04]
OUTPUT,
            ],
            'r' => [
                'code' => <<<'R'
seuils <- seq(0.50, 0.05, by = -0.05)
grille <- data.frame(
  seuil = seuils,
  rappel = sapply(seuils, function(s) mean(oof_logit[train$maligne == 1] >= s)),
  precision = sapply(seuils, function(s) mean(train$maligne[oof_logit >= s] == 1)))
print(round(grille, 3), row.names = FALSE)

seuil <- max(grille$seuil[grille$rappel >= 0.97])
cat("Seuil retenu :", seuil, "\n")
evaluer(test$maligne, as.integer(proba_logit >= seuil))
cat("Probabilités des malignes encore manquées :",
    round(sort(proba_logit[test$maligne == 1 & proba_logit < seuil]), 3), "\n")
R,
                'output' => <<<'OUTPUT'
 seuil rappel precision
  0.50  0.962     0.968
  0.45  0.962     0.962
  0.40  0.969     0.945
  0.35  0.969     0.945
  0.30  0.969     0.945
  0.25  0.969     0.945
  0.20  0.975     0.939
  0.15  0.981     0.940
  0.10  0.981     0.929
  0.05  0.987     0.924
Seuil retenu : 0.2

               prédit bénigne prédit maligne
  réel bénigne             88              2
  réel maligne              5             48
Précision : 0.960  Rappel : 0.906  Exactitude : 0.951
Probabilités des malignes encore manquées : 0 0 0.015 0.068 0.167
OUTPUT,
            ],
        ],
        [
            'title' => 'Identifier les mesures qui pèsent le plus',
            'goal' => 'Un médecin acceptera mieux un outil dont il comprend les ressorts. Comme les variables de la régression logistique sont standardisées, leurs coefficients se comparent directement : ils indiquent l’effet d’une hausse d’un écart-type sur le logarithme de la cote d’être maligne. On confronte ce classement à l’importance des variables de la forêt aléatoire, calculée sur les 30 mesures.',
            'interpretation' => 'Les deux modèles racontent la même histoire. Dans la régression logistique, le rayon domine nettement (graphique), loin devant la texture, les points concaves et la concavité, dont l’ordre varie selon le langage. Dans la forêt, les mesures de taille arrivent en tête : worst_perimeter (0,144) et worst_area (0,138) en Python, worst_area (0,135) et worst_perimeter (0,130) en R, puis les points concaves (mean_concave_points à 0,096 en Python et 0,121 en R). La forêt partage l’importance entre rayon, périmètre et aire parce que ces mesures sont interchangeables (étape 5) : il faut lire ces trois variables comme un seul facteur, la taille. Ce constat rejoint les critères connus des pathologistes, de gros noyaux au contour irrégulier, ce qui rend le modèle plausible. Il reste une association statistique : ces importances ne disent pas ce qui cause un cancer.',
            'fiches' => ['regression-logistique', 'importance-variables-permutation', 'rediger-resultats'],
            'figure_alt' => 'Diagramme en barres horizontales des coefficients standardisés de la régression logistique : le rayon a de loin la barre la plus longue, vers la droite (orange) ; la compacité a une barre négative (bleue) ; les autres mesures ont des coefficients positifs plus modestes.',
            'python' => [
                'code' => <<<'PY'
importance_foret = pd.Series(foret.feature_importances_, index=mesures).sort_values(ascending=False)
print("Forêt aléatoire, 6 mesures les plus importantes sur 30 :")
print(importance_foret.head(6).round(3).to_string())

ordre = coefficients.reindex(coefficients.abs().sort_values().index)
couleurs_barres = ["#c2410c" if valeur > 0 else "#0891b2" for valeur in ordre]
fig, ax = plt.subplots(figsize=(7, 4.5))
ax.barh([v.replace("worst_", "") for v in ordre.index], ordre.values, color=couleurs_barres)
ax.axvline(0, color="#64748b", linewidth=0.8)
ax.set_title("Le rayon de la tumeur pèse le plus dans la régression logistique")
ax.set_xlabel("Coefficient standardisé (orange : pousse vers maligne)")
fig.savefig("cancer-etape-12-py.png", dpi=110, bbox_inches="tight")
plt.close(fig)
PY,
                'output' => <<<'OUTPUT'
Forêt aléatoire, 6 mesures les plus importantes sur 30 :
worst_perimeter         0.144
worst_area              0.138
mean_concave_points     0.096
worst_concave_points    0.095
worst_radius            0.084
mean_radius             0.068
OUTPUT,
                'figure' => 'cancer-etape-12-py.png',
            ],
            'r' => [
                'code' => <<<'R'
importance_foret <- importance(foret)[, "MeanDecreaseGini"]
importance_foret <- sort(importance_foret / sum(importance_foret), decreasing = TRUE)
cat("Forêt aléatoire, 6 mesures les plus importantes sur 30 :\n")
print(data.frame(importance = round(head(importance_foret, 6), 3)))

coefficients <- coef(logit)[-1]
barres <- data.frame(variable = sub("worst_", "", names(coefficients)), coefficient = coefficients)
graphique <- ggplot(barres, aes(x = coefficient, y = reorder(variable, abs(coefficient)),
                                fill = coefficient > 0)) +
  geom_col(show.legend = FALSE) +
  geom_vline(xintercept = 0, colour = "#64748b") +
  scale_fill_manual(values = c(`TRUE` = "#c2410c", `FALSE` = "#0891b2")) +
  labs(title = "Le rayon de la tumeur pèse le plus dans la régression logistique",
       x = "Coefficient standardisé (orange : pousse vers maligne)", y = NULL) +
  theme_minimal()
ggsave("cancer-etape-12-r.png", graphique, width = 7, height = 4.5, dpi = 110, bg = "white")
R,
                'output' => <<<'OUTPUT'
Forêt aléatoire, 6 mesures les plus importantes sur 30 :
                     importance
worst_area                0.135
worst_perimeter           0.130
mean_concave_points       0.121
worst_radius              0.121
worst_concave_points      0.112
mean_perimeter            0.046
OUTPUT,
                'figure' => 'cancer-etape-12-r.png',
            ],
        ],
    ],
];
