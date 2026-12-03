<?php

// Lot 10 : Partie 3 : préparation et exploration des données (neuf fiches).

$partie = 'Partie 3 : Préparation et exploration des données';

$fiches = [
    [
        'slug' => 'premier-contact-dataset',
        'title' => 'Premier contact avec un jeu de données',
        'level' => 'debutant',
        'summary' => 'Mesurer les dimensions, lire les types, regarder quelques lignes et résumer chaque colonne avant toute analyse.',
        'principle' => 'Avant de calculer quoi que ce soit, il faut savoir ce que contient le tableau. On commence par ses dimensions : combien de lignes (observations) et de colonnes (variables). On vérifie ensuite le type de chaque colonne, car un nombre stocké comme du texte ne se calcule pas. On affiche quelques lignes pour voir des valeurs concrètes, puis un résumé statistique colonne par colonne. Deux contrôles rapides terminent ce premier contact : les valeurs manquantes et les lignes en double. Ces cinq minutes évitent la plupart des mauvaises surprises plus tard.',
        'when_to_use' => [
            'Vous ouvrez un jeu de données pour la première fois, qu’il vienne d’un fichier, d’une base ou d’une librairie.',
            'Vous recevez une nouvelle version d’un fichier et voulez vérifier qu’elle a la même structure que la précédente.',
            'Vous préparez une analyse et devez décrire les données dans un rapport (taille, variables, période).',
        ],
        'when_to_avoid' => [
            'Vous comptez vous arrêter à ce résumé : il ne remplace ni l’étude des valeurs manquantes, ni celle des valeurs aberrantes.',
            'Le fichier est énorme : travaillez d’abord sur un échantillon ou lisez seulement les premières lignes pour ne pas saturer la mémoire.',
            'Vous interprétez la moyenne d’une colonne codée par des nombres arbitraires (code postal, identifiant) : le résumé est alors dénué de sens.',
        ],
        'result_reading' => 'Les deux variantes affichent 150 lignes et 5 colonnes. En Python, info() indique 150 valeurs non manquantes (150 non-null) dans chaque colonne, quatre colonnes float64 et une colonne de texte (str) pour l’espèce. En R, str() montre quatre colonnes num et un Factor à 3 niveaux. Le résumé donne par exemple une longueur de sépale moyenne de 5,84 cm (5.843 en R), entre 4,3 et 7,9 cm ; la longueur de pétale a une médiane de 4,35 cm, nettement au-dessus de sa moyenne de 3,76 cm, signe d’une distribution en deux paquets (setosa d’un côté, les autres espèces de l’autre). Chaque espèce compte 50 fleurs. Aucune valeur ne manque, mais une ligne est en double : à examiner avant de la supprimer, car deux fleurs peuvent réellement avoir les mêmes mesures.',
        'report_sentence' => 'Le jeu de données comprend [150] observations et [5] variables ([4] quantitatives, [1] qualitative à [3] modalités équilibrées) ; il ne contient aucune valeur manquante et [1] ligne en double a été repérée.',
        'common_errors' => [
            'Passer directement à la modélisation sans avoir regardé les types : une colonne numérique lue comme du texte disparaît du résumé.',
            'Ne regarder que les premières lignes, alors que les problèmes (valeurs manquantes, codes bizarres) se trouvent souvent plus loin.',
            'Confondre l’écart-type (std) avec une erreur : c’est une mesure de dispersion des valeurs, exprimée dans l’unité de la variable.',
            'Supprimer automatiquement les doublons sans se demander s’ils sont des erreurs de saisie ou de vraies observations identiques.',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['objectif-decrire', 'domaine-preparation', 'etape-explorer', 'outil-pandas', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Dimensions : (150, 5)
   long_sepale  larg_sepale  long_petale  larg_petale  espece
0          5.1          3.5          1.4          0.2  setosa
1          4.9          3.0          1.4          0.2  setosa
2          4.7          3.2          1.3          0.2  setosa
<class 'pandas.DataFrame'>
RangeIndex: 150 entries, 0 to 149
Data columns (total 5 columns):
 #   Column       Non-Null Count  Dtype  
---  ------       --------------  -----  
 0   long_sepale  150 non-null    float64
 1   larg_sepale  150 non-null    float64
 2   long_petale  150 non-null    float64
 3   larg_petale  150 non-null    float64
 4   espece       150 non-null    str    
dtypes: float64(4), str(1)
memory usage: 6.0 KB
       long_sepale  larg_sepale  long_petale  larg_petale
count       150.00       150.00       150.00       150.00
mean          5.84         3.06         3.76         1.20
std           0.83         0.44         1.77         0.76
min           4.30         2.00         1.00         0.10
25%           5.10         2.80         1.60         0.30
50%           5.80         3.00         4.35         1.30
75%           6.40         3.30         5.10         1.80
max           7.90         4.40         6.90         2.50
espece
setosa        50
versicolor    50
virginica     50
Name: count, dtype: int64
Lignes en double : 1
OUTPUT,
                'code' => <<<'PY'
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).frame  # Tableau pandas : 4 mesures + la cible.
iris.columns = ["long_sepale", "larg_sepale", "long_petale", "larg_petale", "espece"]
iris["espece"] = iris["espece"].map({0: "setosa", 1: "versicolor", 2: "virginica"})

print("Dimensions :", iris.shape)  # (lignes, colonnes)
print(iris.head(3))  # Les trois premières lignes.
iris.info()  # Types, valeurs non manquantes, mémoire.
print(iris.describe().round(2))  # Résumé des colonnes numériques.
print(iris["espece"].value_counts())
print("Lignes en double :", iris.duplicated().sum())
PY,
                'explanations' => [
                    ['title' => 'Charger le jeu Iris', 'explanation' => 'load_iris est fourni par scikit-learn et ne demande aucun téléchargement. Il sert ici uniquement de source de données.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Obtenir un tableau lisible', 'explanation' => 'frame renvoie un DataFrame pandas avec les mesures et la cible. Les colonnes sont renommées en français court, puis les codes 0, 1, 2 de la cible sont remplacés par le nom des espèces grâce à map.', 'line_start' => 3, 'line_end' => 5],
                    ['title' => 'Dimensions et aperçu', 'explanation' => 'shape donne le couple (lignes, colonnes). head(3) affiche les trois premières lignes pour voir à quoi ressemblent les valeurs.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Types et résumé', 'explanation' => 'info() liste chaque colonne avec son nombre de valeurs non manquantes et son type ; il affiche lui-même son résultat, sans print. describe() calcule effectif, moyenne, écart-type, minimum, quartiles et maximum des colonnes numériques.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Variable qualitative et doublons', 'explanation' => 'value_counts() compte les fleurs de chaque espèce ; duplicated().sum() compte les lignes identiques à une ligne précédente.', 'line_start' => 11, 'line_end' => 12],
                ],
                'parameters' => [
                    ['name' => 'as_frame', 'role' => 'Demande à load_iris de renvoyer des objets pandas plutôt que des tableaux NumPy.', 'effect_if_increased' => 'True donne des noms de colonnes et l’accès à info() et describe() ; False renvoie des tableaux sans noms.', 'starting_value' => 'True'],
                    ['name' => 'head(n)', 'role' => 'Nombre de premières lignes affichées.', 'effect_if_increased' => 'Montre plus d’exemples mais allonge la sortie ; utilisez aussi sample() pour voir des lignes prises au hasard.', 'starting_value' => '3 à 5'],
                    ['name' => 'round(decimals)', 'role' => 'Nombre de décimales conservées à l’affichage du résumé.', 'effect_if_increased' => 'Affiche plus de précision, mais rend le tableau plus difficile à lire.', 'starting_value' => '2'],
                    ['name' => 'map', 'role' => 'Dictionnaire de correspondance entre codes et libellés.', 'effect_if_increased' => 'Un code absent du dictionnaire devient une valeur manquante : vérifiez qu’il est complet.', 'starting_value' => 'Un libellé par code'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
Dimensions : 150 5 
Colonnes : Sepal.Length Sepal.Width Petal.Length Petal.Width Species 
  Sepal.Length Sepal.Width Petal.Length Petal.Width Species
1          5.1         3.5          1.4         0.2  setosa
2          4.9         3.0          1.4         0.2  setosa
3          4.7         3.2          1.3         0.2  setosa
'data.frame':	150 obs. of  5 variables:
 $ Sepal.Length: num  5.1 4.9 4.7 4.6 5 5.4 4.6 5 4.4 4.9 ...
 $ Sepal.Width : num  3.5 3 3.2 3.1 3.6 3.9 3.4 3.4 2.9 3.1 ...
 $ Petal.Length: num  1.4 1.4 1.3 1.5 1.4 1.7 1.4 1.5 1.4 1.5 ...
 $ Petal.Width : num  0.2 0.2 0.2 0.2 0.2 0.4 0.3 0.2 0.2 0.1 ...
 $ Species     : Factor w/ 3 levels "setosa","versicolor",..: 1 1 1 1 1 1 1 1 1 1 ...
  Sepal.Length    Sepal.Width     Petal.Length    Petal.Width   
 Min.   :4.300   Min.   :2.000   Min.   :1.000   Min.   :0.100  
 1st Qu.:5.100   1st Qu.:2.800   1st Qu.:1.600   1st Qu.:0.300  
 Median :5.800   Median :3.000   Median :4.350   Median :1.300  
 Mean   :5.843   Mean   :3.057   Mean   :3.758   Mean   :1.199  
 3rd Qu.:6.400   3rd Qu.:3.300   3rd Qu.:5.100   3rd Qu.:1.800  
 Max.   :7.900   Max.   :4.400   Max.   :6.900   Max.   :2.500  
       Species  
 setosa    :50  
 versicolor:50  
 virginica :50  
                
                
                
Valeurs manquantes : 0 
Lignes en double : 1 
OUTPUT,
                'code' => <<<'R'
donnees <- iris # Jeu intégré à R : 150 fleurs, 5 colonnes.

cat("Dimensions :", dim(donnees), "\n") # Lignes puis colonnes.
cat("Colonnes :", names(donnees), "\n")
print(head(donnees, 3)) # Les trois premières lignes.
str(donnees) # Type et premières valeurs de chaque colonne.
summary(donnees) # Résumé de chaque colonne.

# Deux contrôles rapides avant toute analyse.
cat("Valeurs manquantes :", sum(is.na(donnees)), "\n")
cat("Lignes en double :", sum(duplicated(donnees)), "\n")
R,
                'explanations' => [
                    ['title' => 'Prendre le jeu intégré', 'explanation' => 'iris est disponible dans toute installation de R ; on le copie dans donnees pour travailler sur un nom explicite.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Dimensions, noms et aperçu', 'explanation' => 'dim renvoie le nombre de lignes puis de colonnes ; names liste les variables ; head(donnees, 3) affiche les trois premières lignes.', 'line_start' => 3, 'line_end' => 5],
                    ['title' => 'Structure et résumé', 'explanation' => 'str indique la classe de chaque colonne (num, Factor…) et ses premières valeurs. summary donne minimum, quartiles, médiane, moyenne et maximum des colonnes numériques, et les effectifs de chaque modalité pour un facteur.', 'line_start' => 6, 'line_end' => 7],
                    ['title' => 'Contrôles rapides', 'explanation' => 'is.na repère les valeurs manquantes et sum les compte sur tout le tableau ; duplicated marque chaque ligne identique à une ligne déjà vue.', 'line_start' => 9, 'line_end' => 11],
                ],
                'parameters' => [
                    ['name' => 'head(x, n)', 'role' => 'Nombre de premières lignes affichées.', 'effect_if_increased' => 'Montre plus d’exemples mais allonge la sortie ; tail montre les dernières lignes.', 'starting_value' => '3 à 6'],
                    ['name' => 'summary', 'role' => 'Résumé adapté à la classe de chaque colonne.', 'effect_if_increased' => 'L’argument maxsum limite le nombre de modalités affichées pour un facteur ; les modalités rares sont regroupées dans (Other).', 'starting_value' => 'Valeurs par défaut'],
                    ['name' => 'duplicated', 'role' => 'Renvoie TRUE pour chaque ligne déjà rencontrée plus haut dans le tableau.', 'effect_if_increased' => 'fromLast = TRUE marque au contraire les premières occurrences ; utile pour voir les deux exemplaires.', 'starting_value' => 'Valeurs par défaut'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'typologie-variables',
        'title' => 'Typologie des variables',
        'level' => 'debutant',
        'summary' => 'Distinguer variables quantitatives continues ou discrètes et qualitatives nominales ou ordinales, car ce type décide des méthodes possibles.',
        'principle' => 'Une variable quantitative mesure une quantité : elle est continue si elle peut prendre n’importe quelle valeur dans un intervalle (un revenu, une taille), discrète si elle compte des unités entières (un nombre d’enfants). Une variable qualitative range les observations dans des catégories (modalités) : elle est nominale si les catégories n’ont pas d’ordre (une ville), ordinale si elles en ont un (faible < moyenne < forte). Ce type décide de tout : du résumé à calculer (moyenne ou effectifs), du graphique (histogramme ou diagramme en barres), du test statistique et de l’encodage avant un modèle. Attention, le stockage informatique ne dit pas toujours la vérité : un code postal est écrit avec des chiffres mais reste une catégorie. C’est à vous de déclarer le bon type.',
        'when_to_use' => [
            'Juste après le premier contact avec les données, avant de choisir un résumé ou un graphique.',
            'Avant de choisir un test statistique : un test de moyennes exige une variable quantitative, un khi-deux des variables qualitatives.',
            'Avant d’encoder des variables pour un modèle de machine learning, pour savoir lesquelles reçoivent un codage one-hot ou ordinal.',
        ],
        'when_to_avoid' => [
            'Vous vous fiez uniquement au type détecté automatiquement par le logiciel : il confond souvent codes numériques et quantités.',
            'Vous traitez une échelle de Likert (1 à 5) comme parfaitement continue sans le justifier : c’est une variable ordinale.',
            'Vous déclarez ordinale une variable dont l’ordre n’a pas de sens métier, juste parce que les modalités sont des nombres.',
        ],
        'result_reading' => 'En Python, dtypes affiche float64 pour revenu (continue), int64 pour nb_enfants (discrète), category pour ville et satisfaction, et str pour code_postal après conversion. nunique() montre 6 revenus différents pour 6 clients, mais seulement 4 valeurs de nb_enfants, 4 villes et 3 niveaux de satisfaction. En R, la classe principale est respectivement numeric, integer, factor, ordered et character ; is.factor détecte ville et satisfaction, is.ordered seulement satisfaction. Comme l’ordre faible < moyenne < forte est déclaré, la comparaison « au moins moyenne » est possible et compte 4 clients dans les deux langages.',
        'report_sentence' => 'Les variables ont été typées avant l’analyse : [revenu] est quantitative continue, [nb_enfants] quantitative discrète, [ville] qualitative nominale et [satisfaction] qualitative ordinale à [3] niveaux ; [code_postal] est traitée comme un identifiant qualitatif.',
        'common_errors' => [
            'Calculer la moyenne d’un code (code postal, numéro de client) parce qu’il est stocké sous forme de nombre.',
            'Laisser un facteur ordinal dans l’ordre alphabétique par défaut (forte < faible < moyenne) au lieu de l’ordre métier.',
            'Traiter une variable discrète avec très peu de valeurs (0 à 3 enfants) comme une variable continue sans regarder sa distribution.',
            'Oublier qu’une variable qualitative ne peut pas entrer telle quelle dans la plupart des modèles : il faut l’encoder.',
        ],
        'program_part' => $partie,
        'visualization' => 'encoding',
        'taxonomies' => ['objectif-decrire', 'domaine-preparation', 'etape-explorer', 'outil-pandas', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
revenu           float64
nb_enfants         int64
ville           category
satisfaction    category
code_postal          str
dtype: object
revenu          6
nb_enfants      4
ville           4
satisfaction    3
code_postal     6
dtype: int64
Ordre : ['faible', 'moyenne', 'forte']
Au moins moyenne : 4
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

clients = pd.DataFrame({
    "revenu": [1850.5, 2300.0, 1720.8, 3100.2, 2650.0, 1990.9],  # Quantitative continue.
    "nb_enfants": [0, 2, 1, 3, 0, 1],  # Quantitative discrète.
    "ville": ["Lyon", "Paris", "Lille", "Paris", "Lyon", "Nantes"],  # Qualitative nominale.
    "satisfaction": ["faible", "moyenne", "forte", "moyenne", "forte", "faible"],  # Ordinale.
    "code_postal": [69001, 75011, 59000, 75015, 69003, 44000],  # Nombre, mais qualitatif.
})
ordre = ["faible", "moyenne", "forte"]
clients["satisfaction"] = pd.Categorical(clients["satisfaction"], categories=ordre, ordered=True)
clients["ville"] = clients["ville"].astype("category")
clients["code_postal"] = clients["code_postal"].astype(str)  # Pas de calcul sur un code.

print(clients.dtypes)
print(clients.nunique())  # Nombre de valeurs distinctes par colonne.
print("Ordre :", list(clients["satisfaction"].cat.categories))
print("Au moins moyenne :", (clients["satisfaction"] >= "moyenne").sum())
PY,
                'explanations' => [
                    ['title' => 'Importer pandas', 'explanation' => 'pandas fournit le DataFrame (tableau de données) et les types catégoriels.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Construire un petit tableau', 'explanation' => 'Six clients fictifs illustrent les quatre types de variables, plus un piège : le code postal, écrit avec des chiffres mais qualitatif.', 'line_start' => 3, 'line_end' => 9],
                    ['title' => 'Déclarer les bons types', 'explanation' => 'pd.Categorical avec categories et ordered=True crée une variable ordinale dans l’ordre métier. astype("category") déclare la ville nominale ; astype(str) empêche tout calcul sur le code postal.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Contrôler les types et la variété', 'explanation' => 'dtypes affiche le type de stockage de chaque colonne ; nunique compte les valeurs distinctes, un bon indice pour repérer une variable discrète ou qualitative.', 'line_start' => 15, 'line_end' => 16],
                    ['title' => 'Exploiter l’ordre', 'explanation' => 'cat.categories rappelle l’ordre déclaré. Grâce à lui, la comparaison >= "moyenne" a un sens et sum compte les clients concernés.', 'line_start' => 17, 'line_end' => 18],
                ],
                'parameters' => [
                    ['name' => 'categories', 'role' => 'Liste des modalités autorisées, dans l’ordre voulu.', 'effect_if_increased' => 'Ajouter une modalité la rend possible même si elle n’est pas observée ; une valeur absente de la liste devient manquante.', 'starting_value' => 'Toutes les modalités, dans l’ordre métier'],
                    ['name' => 'ordered', 'role' => 'Indique si les modalités ont un ordre.', 'effect_if_increased' => 'True autorise les comparaisons <, >= et le tri métier ; False en fait une variable nominale.', 'starting_value' => 'True pour une variable ordinale'],
                    ['name' => 'astype("category")', 'role' => 'Convertit une colonne de texte en variable qualitative.', 'effect_if_increased' => 'Réduit la mémoire et signale aux outils que la colonne est catégorielle.', 'starting_value' => 'Pour toute colonne nominale'],
                    ['name' => 'astype(str)', 'role' => 'Convertit des chiffres en texte.', 'effect_if_increased' => 'Empêche les calculs absurdes sur un code ; attention, un zéro initial déjà perdu ne revient pas.', 'starting_value' => 'Pour les codes et identifiants'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
      revenu   nb_enfants        ville satisfaction  code_postal 
   "numeric"    "integer"     "factor"    "ordered"  "character" 
      revenu   nb_enfants        ville satisfaction  code_postal 
           6            4            4            3            6 
Facteurs : ville satisfaction 
Ordonnés : satisfaction 
Au moins moyenne : 4 
OUTPUT,
                'code' => <<<'R'
clients <- data.frame(
  revenu = c(1850.5, 2300.0, 1720.8, 3100.2, 2650.0, 1990.9), # Quantitative continue.
  nb_enfants = c(0L, 2L, 1L, 3L, 0L, 1L), # Quantitative discrète.
  ville = factor(c("Lyon", "Paris", "Lille", "Paris", "Lyon", "Nantes")), # Nominale.
  satisfaction = factor(c("faible", "moyenne", "forte", "moyenne", "forte", "faible"),
                        levels = c("faible", "moyenne", "forte"), ordered = TRUE), # Ordinale.
  code_postal = as.character(c(69001, 75011, 59000, 75015, 69003, 44000)) # Code, pas un nombre.
)

print(sapply(clients, function(x) class(x)[1])) # Classe principale de chaque colonne.
print(sapply(clients, function(x) length(unique(x)))) # Valeurs distinctes.
cat("Facteurs :", names(clients)[sapply(clients, is.factor)], "\n")
cat("Ordonnés :", names(clients)[sapply(clients, is.ordered)], "\n")
cat("Au moins moyenne :", sum(clients$satisfaction >= "moyenne"), "\n")
R,
                'explanations' => [
                    ['title' => 'Construire le tableau avec les bons types', 'explanation' => 'Le suffixe L crée des entiers (variable discrète). factor déclare une variable qualitative ; avec levels et ordered = TRUE, elle devient ordinale. as.character garde le code postal comme texte.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Lire la classe et la variété', 'explanation' => 'sapply applique une fonction à chaque colonne : class(x)[1] donne la classe principale, length(unique(x)) le nombre de valeurs distinctes.', 'line_start' => 10, 'line_end' => 11],
                    ['title' => 'Repérer facteurs et ordinales', 'explanation' => 'is.factor vaut TRUE pour toute variable qualitative ; is.ordered seulement pour celles dont l’ordre a été déclaré.', 'line_start' => 12, 'line_end' => 13],
                    ['title' => 'Exploiter l’ordre', 'explanation' => 'Sur un facteur ordonné, la comparaison >= "moyenne" respecte l’ordre des niveaux ; sum compte les TRUE.', 'line_start' => 14, 'line_end' => 14],
                ],
                'parameters' => [
                    ['name' => 'levels', 'role' => 'Liste et ordre des modalités du facteur.', 'effect_if_increased' => 'Sans levels, R trie les modalités par ordre alphabétique, ce qui casse l’ordre métier.', 'starting_value' => 'L’ordre métier explicite'],
                    ['name' => 'ordered', 'role' => 'Fait du facteur une variable ordinale.', 'effect_if_increased' => 'TRUE autorise les comparaisons ; dans un modèle, R utilise alors des contrastes polynomiaux.', 'starting_value' => 'TRUE pour une variable ordinale'],
                    ['name' => 'as.character', 'role' => 'Convertit les codes numériques en texte.', 'effect_if_increased' => 'Empêche summary et les modèles de les traiter comme des quantités.', 'starting_value' => 'Pour les codes et identifiants'],
                    ['name' => 'suffixe L', 'role' => 'Écrit un nombre entier (integer) plutôt qu’un réel (numeric).', 'effect_if_increased' => 'Documente qu’il s’agit d’un comptage ; les calculs restent possibles.', 'starting_value' => 'Pour les comptages'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'valeurs-manquantes-diagnostic',
        'title' => 'Valeurs manquantes : diagnostic',
        'level' => 'intermediaire',
        'summary' => 'Compter les valeurs manquantes, repérer leurs motifs et se demander pourquoi elles manquent (MCAR, MAR ou MNAR) avant de les traiter.',
        'principle' => 'Une valeur manquante (NA, NaN) est une case vide du tableau. On commence par compter les manquants par colonne et la part de lignes complètes. On regarde ensuite les motifs : quelles colonnes manquent ensemble. Surtout, on cherche le mécanisme. MCAR (Missing Completely At Random, manquant complètement au hasard) : l’absence ne dépend de rien, comme un capteur qui tombe en panne au hasard. MAR (Missing At Random, manquant au hasard conditionnellement) : l’absence dépend d’autres variables observées, par exemple d’un mois de mesure. MNAR (Missing Not At Random, manquant non au hasard) : l’absence dépend de la valeur manquante elle-même, comme des hauts revenus qui refusent de répondre. Les données ne permettent jamais de prouver MCAR ou d’exclure MNAR ; on rassemble des indices en comparant les lignes avec et sans manquants.',
        'when_to_use' => [
            'Dès le premier contact, si une colonne contient au moins une valeur manquante.',
            'Avant de choisir une méthode de traitement : suppression, imputation simple ou imputation multiple.',
            'Pour documenter la qualité des données dans un rapport ou auprès du fournisseur des données.',
        ],
        'when_to_avoid' => [
            'Vous comptez uniquement les NA alors que les manquants sont codés autrement (-99, 0, chaîne vide, « inconnu ») : recodez-les d’abord.',
            'Vous concluez « MCAR » parce qu’une comparaison n’est pas significative : l’absence de différence n’est pas une preuve.',
            'Vous espérez détecter un mécanisme MNAR avec les seules données : il faut des connaissances métier ou des données externes.',
        ],
        'result_reading' => 'En Python, 15 largeurs de sépale (10,0 %) et 31 longueurs de pétale (20,7 %) ont été retirées ; il reste 108 lignes complètes sur 150. Le tableau des motifs montre 27 lignes où seule long_petale manque, 11 où seule larg_sepale manque et 4 où les deux manquent. Le diagnostic distingue les deux mécanismes : la longueur de sépale moyenne est presque la même avec ou sans larg_sepale (5,85 contre 5,77, compatible avec MCAR), mais elle vaut 6,66 quand long_petale manque contre 5,63 sinon : l’absence dépend d’une variable observée, c’est un indice de MAR. En R, airquality a 37 Ozone manquants (24,2 %) et 7 Solar.R (4,6 %), soit 111 lignes complètes sur 153 ; seules 2 lignes perdent les deux. En juin (mois 6), 70 % des Ozone manquent contre 3 à 16 % les autres mois : l’absence dépend du mois (indice de MAR). La température moyenne est identique (77,9) avec ou sans Ozone, ce qui ne suffit pas à exclure un mécanisme MNAR.',
        'report_sentence' => 'La variable [Ozone] présente [24,2] % de valeurs manquantes ; leur fréquence varie fortement selon le mois ([70] % en juin), ce qui suggère un mécanisme MAR et justifie une imputation tenant compte du mois plutôt qu’une simple suppression.',
        'common_errors' => [
            'Supprimer toutes les lignes incomplètes sans avoir regardé combien il en reste ni si elles diffèrent des autres.',
            'Oublier les manquants déguisés (-99, 999, 0 impossible) qui faussent moyennes et modèles sans apparaître dans le décompte.',
            'Étudier chaque colonne séparément sans regarder les motifs : deux colonnes qui manquent toujours ensemble signalent une cause commune.',
            'Affirmer un mécanisme (MCAR, MAR, MNAR) comme un fait démontré alors qu’il reste une hypothèse argumentée.',
        ],
        'program_part' => $partie,
        'visualization' => 'missing-values',
        'taxonomies' => ['domaine-preparation', 'etape-explorer', 'outil-pandas', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['NumPy', 'pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Manquants par colonne :
long_sepale     0
larg_sepale    15
long_petale    31
larg_petale     0
dtype: int64
Part manquante (%) :
long_sepale     0.0
larg_sepale    10.0
long_petale    20.7
larg_petale     0.0
dtype: float64
Lignes complètes : 108 sur 150
Motifs de valeurs manquantes (True = manquant) :
long_sepale  larg_sepale  long_petale  larg_petale
False        False        False        False          108
                          True         False           27
             True         False        False           11
                          True         False            4
Name: count, dtype: int64
larg_sepale manquant ? -> long_sepale moyenne : {False: 5.85, True: 5.77}
long_petale manquant ? -> long_sepale moyenne : {False: 5.63, True: 6.66}
OUTPUT,
                'code' => <<<'PY'
import numpy as np
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True).data
iris.columns = ["long_sepale", "larg_sepale", "long_petale", "larg_petale"]
rng = np.random.default_rng(42)  # Retraits reproductibles.

# MCAR : 15 largeurs de sépale retirées au hasard.
iris.loc[rng.choice(150, size=15, replace=False), "larg_sepale"] = np.nan
# MAR : les grandes fleurs perdent plus souvent leur longueur de pétale.
proba = np.where(iris["long_sepale"] > 6.3, 0.5, 0.05)
iris.loc[rng.random(150) < proba, "long_petale"] = np.nan

print("Manquants par colonne :")
print(iris.isna().sum())
print("Part manquante (%) :")
print((iris.isna().mean() * 100).round(1))
print("Lignes complètes :", iris.notna().all(axis=1).sum(), "sur", len(iris))
print("Motifs de valeurs manquantes (True = manquant) :")
print(iris.isna().value_counts())
for colonne in ["larg_sepale", "long_petale"]:
    moyennes = iris.groupby(iris[colonne].isna())["long_sepale"].mean().round(2)
    print(colonne, "manquant ? -> long_sepale moyenne :", moyennes.to_dict())
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'NumPy fournit le générateur aléatoire et la valeur np.nan ; load_iris donne un tableau complet que l’on va abîmer volontairement.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Préparer les données', 'explanation' => 'Les quatre mesures d’Iris sont renommées en français. default_rng(42) crée un générateur dont les tirages sont toujours les mêmes.', 'line_start' => 4, 'line_end' => 6],
                    ['title' => 'Créer deux mécanismes connus', 'explanation' => 'MCAR : 15 lignes tirées au hasard perdent leur largeur de sépale. MAR : chaque fleur perd sa longueur de pétale avec une probabilité de 0,5 si sa longueur de sépale dépasse 6,3 cm, de 0,05 sinon.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Compter les manquants', 'explanation' => 'isna() vaut True pour chaque case vide ; sum() compte par colonne et mean() donne la proportion. notna().all(axis=1) repère les lignes sans aucun manquant.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Lire les motifs', 'explanation' => 'value_counts() sur le tableau de True/False compte chaque combinaison de colonnes manquantes : c’est une version texte de la carte des valeurs manquantes.', 'line_start' => 19, 'line_end' => 20],
                    ['title' => 'Chercher le mécanisme', 'explanation' => 'Pour chaque colonne incomplète, on compare la longueur de sépale moyenne des lignes où elle manque et des lignes où elle est présente. Un écart net signale que l’absence dépend d’une variable observée.', 'line_start' => 21, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'default_rng(42)', 'role' => 'Graine du générateur aléatoire.', 'effect_if_increased' => 'Une autre graine retire d’autres cases ; les proportions restent proches.', 'starting_value' => '42 pour reproduire l’exemple'],
                    ['name' => 'size et replace', 'role' => 'Nombre de lignes tirées et tirage avec ou sans remise.', 'effect_if_increased' => 'Une taille plus grande crée plus de manquants ; replace=False garantit 15 lignes différentes.', 'starting_value' => 'size=15, replace=False'],
                    ['name' => 'Probabilités 0.5 et 0.05', 'role' => 'Risque de perdre la longueur de pétale selon que la fleur est grande ou non.', 'effect_if_increased' => 'Plus l’écart entre les deux probabilités est grand, plus le mécanisme MAR est marqué et facile à détecter.', 'starting_value' => '0.5 et 0.05'],
                    ['name' => 'axis', 'role' => 'Direction du test all() : axis=1 travaille ligne par ligne.', 'effect_if_increased' => 'axis=0 travaillerait colonne par colonne.', 'starting_value' => '1 pour compter les lignes complètes'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
  Ozone Solar.R    Wind    Temp   Month     Day 
     37       7       0       0       0       0 
  Ozone Solar.R    Wind    Temp   Month     Day 
   24.2     4.6     0.0     0.0     0.0     0.0 
Lignes complètes : 111 sur 153 
       Solar.R
Ozone   FALSE TRUE
  FALSE   111    5
  TRUE     35    2
   5    6    7    8    9 
0.16 0.70 0.16 0.16 0.03 
FALSE  TRUE 
 77.9  77.9 
OUTPUT,
                'code' => <<<'R'
donnees <- airquality # Mesures de qualité de l'air, New York, mai à septembre 1973.

print(colSums(is.na(donnees))) # Nombre de manquants par colonne.
print(round(colMeans(is.na(donnees)) * 100, 1)) # Part manquante en %.
cat("Lignes complètes :", sum(complete.cases(donnees)), "sur", nrow(donnees), "\n")

motifs <- table(Ozone = is.na(donnees$Ozone), Solar.R = is.na(donnees$Solar.R))
print(motifs) # TRUE = valeur manquante.

# L'absence d'Ozone dépend-elle du mois ?
print(round(tapply(is.na(donnees$Ozone), donnees$Month, mean), 2))
# Comparer la température selon que l'Ozone manque ou non.
print(round(tapply(donnees$Temp, is.na(donnees$Ozone), mean), 1))
R,
                'explanations' => [
                    ['title' => 'Prendre un jeu réellement incomplet', 'explanation' => 'airquality contient des mesures quotidiennes de 1973 avec de vraies valeurs manquantes dans Ozone et Solar.R.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Compter les manquants', 'explanation' => 'colSums(is.na()) compte les NA par colonne, colMeans donne leur proportion ; complete.cases repère les lignes sans aucun NA.', 'line_start' => 3, 'line_end' => 5],
                    ['title' => 'Croiser deux colonnes', 'explanation' => 'table croise l’absence d’Ozone et celle de Solar.R : on voit combien de lignes perdent l’une, l’autre ou les deux.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Chercher le mécanisme', 'explanation' => 'tapply calcule la part d’Ozone manquant pour chaque mois, puis la température moyenne selon que l’Ozone manque ou non. Une forte variation selon une variable observée est un indice de MAR.', 'line_start' => 10, 'line_end' => 13],
                ],
                'parameters' => [
                    ['name' => 'is.na', 'role' => 'Renvoie TRUE pour chaque valeur manquante.', 'effect_if_increased' => 'Ne détecte que les vrais NA : les codes comme -99 doivent être recodés en NA avant.', 'starting_value' => 'Sur tout le tableau'],
                    ['name' => 'complete.cases', 'role' => 'Indique les lignes sans aucune valeur manquante.', 'effect_if_increased' => 'Plus il y a de colonnes incomplètes, plus la part de lignes complètes chute.', 'starting_value' => 'Sur tout le tableau'],
                    ['name' => 'INDEX de tapply', 'role' => 'Variable qui définit les groupes de comparaison (ici Month ou l’absence d’Ozone).', 'effect_if_increased' => 'Une variable avec beaucoup de modalités donne des groupes petits et des proportions instables.', 'starting_value' => 'Une variable observée plausible'],
                    ['name' => 'digits de round', 'role' => 'Nombre de décimales affichées.', 'effect_if_increased' => 'Plus de décimales donnent une fausse impression de précision sur de petits groupes.', 'starting_value' => '1 ou 2'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'valeurs-manquantes-traitement',
        'title' => 'Valeurs manquantes : traitement',
        'level' => 'intermediaire',
        'summary' => 'Choisir entre suppression, imputation par la moyenne ou la médiane, imputation par plus proches voisins et imputation multiple, et mesurer leurs effets.',
        'principle' => 'Traiter les manquants, c’est décider quoi faire des cases vides. La suppression des lignes incomplètes (analyse des cas complets) est simple mais perd de l’information et biaise les résultats si les manquants ne sont pas MCAR. L’imputation (remplacement) par la moyenne ou la médiane garde toutes les lignes mais écrase la variabilité : toutes les cases reçoivent la même valeur. L’imputation par les k plus proches voisins (KNN) remplace une case par la moyenne des observations les plus ressemblantes, ce qui respecte mieux les liens entre variables. L’imputation multiple crée plusieurs jeux complétés, analyse chacun, puis combine les résultats : elle tient compte de l’incertitude due aux manquants. Aucune méthode n’est neutre ; on compare toujours ses effets sur les statistiques qui comptent pour l’analyse.',
        'when_to_use' => [
            'Après un diagnostic des valeurs manquantes, quand il faut obtenir un tableau complet pour un modèle ou un test.',
            'Imputation simple ou KNN : en préparation de machine learning, à l’intérieur d’un pipeline ajusté sur l’entraînement.',
            'Imputation multiple : pour une analyse statistique (coefficients, intervalles de confiance) avec des données MAR.',
        ],
        'when_to_avoid' => [
            'Les manquants sont MNAR : aucune imputation standard ne corrige ce biais sans hypothèse supplémentaire.',
            'Vous imputez la variable cible d’un modèle supervisé : on ne fabrique pas les réponses que le modèle doit apprendre.',
            'Vous ajustez l’imputeur sur tout le jeu de données avant la séparation entraînement/test : c’est une fuite de données.',
        ],
        'result_reading' => 'En Python, supprimer les lignes incomplètes laisse 120 fleurs sur 150. Comme les vraies valeurs sont connues, on mesure l’erreur de chaque méthode : la moyenne se trompe de 1,447 cm en moyenne quadratique (RMSE), la médiane de 1,332 cm, alors que KNN avec 5 voisins ne se trompe que de 0,301 cm, car il utilise les autres mesures de la fleur. La moyenne réduit aussi l’écart-type (1,646 contre 1,765 en réalité) ; KNN le conserve presque (1,759). En R, la suppression garde 111 jours sur 153. La pente de Temp dans la régression de l’Ozone vaut 1,828 sur les cas complets, tombe à 1,388 après imputation par la médiane (l’effet est atténué) et vaut 1,611 avec mice sur 5 jeux. La médiane fait passer l’écart-type de l’Ozone de 33 à 29,1, contre 30,5 pour un jeu imputé par mice.',
        'report_sentence' => 'Les [37] valeurs manquantes d’[Ozone] ont été traitées par imputation multiple (mice, [5] imputations, méthode pmm) ; la pente estimée de la température est de [1,611], contre [1,828] sur les seuls cas complets.',
        'common_errors' => [
            'Imputer par la moyenne puis interpréter des écarts-types, corrélations ou p-valeurs comme si les données étaient complètes.',
            'Ajuster SimpleImputer ou KNNImputer sur tout le jeu avant la séparation entraînement/test.',
            'Utiliser KNNImputer sur des variables non mises à l’échelle : la variable de plus grande amplitude dicte les voisins.',
            'Avec mice, analyser un seul jeu complété au lieu de combiner les résultats des m jeux avec pool.',
            'Supprimer des lignes sans signaler combien ont été perdues ni vérifier qu’elles ressemblent aux autres.',
        ],
        'program_part' => $partie,
        'visualization' => 'missing-values',
        'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scikit-learn', 'outil-mice'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['NumPy', 'pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Lignes restantes après suppression : 120 sur 150
Écart-type réel de long_petale : 1.765
           écart-type  erreur RMSE
moyenne         1.646        1.447
médiane         1.658        1.332
KNN (k=5)       1.759        0.301
OUTPUT,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.datasets import load_iris
from sklearn.impute import KNNImputer, SimpleImputer

complet = load_iris(as_frame=True).data
complet.columns = ["long_sepale", "larg_sepale", "long_petale", "larg_petale"]
rng = np.random.default_rng(42)
trous = rng.choice(150, size=30, replace=False)  # 20 % des longueurs de pétale retirées.
incomplet = complet.copy()
incomplet.loc[trous, "long_petale"] = np.nan

print("Lignes restantes après suppression :", len(incomplet.dropna()), "sur", len(incomplet))
methodes = {
    "moyenne": SimpleImputer(strategy="mean"),
    "médiane": SimpleImputer(strategy="median"),
    "KNN (k=5)": KNNImputer(n_neighbors=5, weights="uniform"),
}
vrai = complet.loc[trous, "long_petale"]
resultats = {}
for nom, imputeur in methodes.items():
    impute = pd.DataFrame(imputeur.fit_transform(incomplet), columns=incomplet.columns)
    erreur = np.sqrt(((impute.loc[trous, "long_petale"] - vrai) ** 2).mean())
    resultats[nom] = {"écart-type": impute["long_petale"].std(), "erreur RMSE": erreur}
print("Écart-type réel de long_petale :", round(complet["long_petale"].std(), 3))
print(pd.DataFrame(resultats).T.round(3))
PY,
                'explanations' => [
                    ['title' => 'Importer les imputeurs', 'explanation' => 'SimpleImputer remplace par une statistique de la colonne ; KNNImputer par la moyenne des voisins les plus proches.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Fabriquer des manquants connus', 'explanation' => 'On garde une copie complète d’Iris, puis on retire 30 longueurs de pétale tirées au hasard (MCAR). Connaître les vraies valeurs permet de mesurer l’erreur de chaque méthode.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Option 1 : supprimer', 'explanation' => 'dropna() retire toute ligne contenant au moins un manquant ; on affiche combien de lignes il reste.', 'line_start' => 13, 'line_end' => 13],
                    ['title' => 'Définir les imputeurs', 'explanation' => 'strategy choisit la moyenne ou la médiane ; n_neighbors fixe le nombre de voisins de KNN et weights leur pondération.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Imputer et mesurer', 'explanation' => 'Chaque imputeur complète le tableau avec fit_transform. On calcule l’écart-type de la colonne obtenue et la RMSE (racine de l’erreur quadratique moyenne) entre valeurs imputées et vraies valeurs.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Comparer', 'explanation' => 'L’écart-type réel sert de référence ; le tableau transposé (.T) présente une ligne par méthode.', 'line_start' => 25, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'strategy', 'role' => 'Statistique utilisée par SimpleImputer : "mean", "median", "most_frequent" ou "constant".', 'effect_if_increased' => '"median" résiste mieux aux valeurs extrêmes ; "most_frequent" convient aux variables qualitatives.', 'starting_value' => '"median" pour une variable asymétrique'],
                    ['name' => 'n_neighbors', 'role' => 'Nombre de voisins utilisés par KNNImputer.', 'effect_if_increased' => 'Lisse davantage les valeurs imputées et les rapproche de la moyenne ; trop petit, l’imputation devient instable.', 'starting_value' => '5'],
                    ['name' => 'weights', 'role' => 'Pondération des voisins : "uniform" (égale) ou "distance" (les plus proches comptent plus).', 'effect_if_increased' => '"distance" donne plus de poids aux observations très ressemblantes.', 'starting_value' => '"uniform"'],
                    ['name' => 'size', 'role' => 'Nombre de cases retirées pour la démonstration.', 'effect_if_increased' => 'Plus de manquants rendent toutes les méthodes moins précises et creusent leurs écarts.', 'starting_value' => '30 (20 %)'],
                ],
            ],
            [
                'slug' => 'r-mice',
                'language' => 'r',
                'libraries' => ['mice'],
                'target_versions' => ['R 4.5.2', 'mice 3.19.0'],
                'tested_versions' => ['R 4.5.2', 'mice 3.19.0'],
                'sample_output' => <<<'OUTPUT'
Lignes conservées : 111 sur 153 
Pente de Temp, cas complets : 1.828 
Pente de Temp, médiane      : 1.388 
Pente de Temp, mice (5 jeux): 1.611 
Écart-type d'Ozone : observé 33 / médiane 29.1 / mice 30.5 
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages(library(mice))
donnees <- airquality[, c("Ozone", "Solar.R", "Wind", "Temp")]

# 1. Suppression des lignes incomplètes (analyse des cas complets).
complet <- na.omit(donnees)
cat("Lignes conservées :", nrow(complet), "sur", nrow(donnees), "\n")
# 2. Imputation simple par la médiane, colonne par colonne.
mediane <- donnees
for (col in names(mediane)) {
  mediane[[col]][is.na(mediane[[col]])] <- median(mediane[[col]], na.rm = TRUE)
}
# 3. Imputation multiple : 5 jeux complétés par appariement prédictif (pmm).
imputations <- mice(donnees, m = 5, method = "pmm", maxit = 10, seed = 42, printFlag = FALSE)
modeles <- with(imputations, lm(Ozone ~ Temp + Wind))
mi <- summary(pool(modeles))

pente <- function(modele) round(coef(modele)[["Temp"]], 3)
cat("Pente de Temp, cas complets :", pente(lm(Ozone ~ Temp + Wind, data = complet)), "\n")
cat("Pente de Temp, médiane      :", pente(lm(Ozone ~ Temp + Wind, data = mediane)), "\n")
cat("Pente de Temp, mice (5 jeux):", round(mi$estimate[mi$term == "Temp"], 3), "\n")
cat("Écart-type d'Ozone : observé", round(sd(donnees$Ozone, na.rm = TRUE), 1),
    "/ médiane", round(sd(mediane$Ozone), 1),
    "/ mice", round(sd(complete(imputations, 1)$Ozone), 1), "\n")
R,
                'explanations' => [
                    ['title' => 'Charger mice et les données', 'explanation' => 'mice réalise l’imputation multiple. On garde quatre colonnes d’airquality, dont Ozone et Solar.R qui contiennent des manquants.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Option 1 : cas complets', 'explanation' => 'na.omit supprime les lignes incomplètes ; on affiche le nombre de jours conservés.', 'line_start' => 4, 'line_end' => 6],
                    ['title' => 'Option 2 : médiane', 'explanation' => 'La boucle remplace les NA de chaque colonne par la médiane des valeurs observées de cette colonne.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Option 3 : imputation multiple', 'explanation' => 'mice crée 5 jeux complétés par pmm (appariement prédictif). with ajuste la régression sur chacun, pool combine les 5 estimations selon les règles de Rubin.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Comparer les effets', 'explanation' => 'On compare la pente de Temp et l’écart-type de l’Ozone selon la méthode. complete(imputations, 1) extrait le premier jeu complété.', 'line_start' => 17, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'm', 'role' => 'Nombre de jeux imputés.', 'effect_if_increased' => 'Stabilise les estimations combinées, au prix d’un calcul plus long ; 5 à 20 est courant.', 'starting_value' => '5'],
                    ['name' => 'method', 'role' => 'Méthode d’imputation par variable ; "pmm" tire une vraie valeur observée chez un donneur proche.', 'effect_if_increased' => 'Autres choix : "norm" (régression bayésienne), "logreg" pour une variable binaire.', 'starting_value' => '"pmm"'],
                    ['name' => 'maxit', 'role' => 'Nombre d’itérations de l’algorithme pour chaque jeu.', 'effect_if_increased' => 'Laisse plus de temps aux imputations pour se stabiliser.', 'starting_value' => '10'],
                    ['name' => 'seed', 'role' => 'Graine des tirages de mice.', 'effect_if_increased' => 'Une autre graine donne d’autres valeurs imputées, proches en moyenne.', 'starting_value' => '42'],
                    ['name' => 'printFlag', 'role' => 'Affiche ou non la progression des itérations.', 'effect_if_increased' => 'TRUE affiche une ligne par itération ; FALSE garde une sortie courte.', 'starting_value' => 'FALSE dans un script'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'doublons-incoherences',
        'title' => 'Doublons et incohérences',
        'level' => 'debutant',
        'summary' => 'Repérer les lignes en double, exactes ou cachées par la saisie, et les valeurs qui violent des règles métier, puis décider comment les corriger.',
        'principle' => 'Un doublon exact est une ligne strictement identique à une autre ; il vient souvent d’un export ou d’une fusion répétée. Un doublon caché représente la même entité écrite différemment : majuscules, espaces en trop, accents. On le trouve après avoir normalisé le texte et en comparant seulement quelques colonnes clés. Une incohérence est une valeur possible informatiquement mais impossible dans la réalité : un âge négatif, une date d’inscription dans le futur. On la détecte en écrivant des règles métier explicites. Enfin, on décide : supprimer un doublon exact, signaler un doublon caché à vérifier, remplacer une valeur impossible par une valeur manquante plutôt que d’inventer une correction.',
        'when_to_use' => [
            'Après le premier contact, avant tout calcul de statistiques ou de modèle.',
            'Après une fusion de fichiers ou une jointure entre tables, qui crée souvent des lignes répétées.',
            'Quand des données sont saisies à la main ou proviennent de plusieurs sources.',
        ],
        'when_to_avoid' => [
            'Vous supprimez des lignes identiques alors qu’elles peuvent être légitimes (deux achats identiques le même jour).',
            'Vous corrigez une valeur incohérente en devinant la bonne valeur sans source fiable.',
            'Vous définissez les règles métier seul, sans les faire valider par quelqu’un qui connaît les données.',
        ],
        'result_reading' => 'Les deux variantes trouvent 1 doublon exact (le client 103 répété), supprimé en gardant la première occurrence. Après normalisation du texte, les clients 102 « Martin, Paris » et 104 « martin , paris » deviennent identiques sur le nom, la ville et l’âge (51 ans) : ils sont signalés, pas supprimés, car leurs identifiants diffèrent et seule une vérification métier peut trancher. Les règles métier repèrent trois lignes : le client 101 inscrit le 2031-03-01 (date dans le futur, probablement une faute de frappe pour 2021), le client 105 âgé de -4 ans et le client 106 âgé de 230 ans. Les deux âges impossibles sont remplacés par des valeurs manquantes : il reste 6 lignes, dont 2 âges manquants. Les numéros de lignes diffèrent (0 en Python, 1 en R) car pandas compte à partir de 0.',
        'report_sentence' => 'Le nettoyage a supprimé [1] doublon exact, signalé [1] paire de doublons probables après normalisation du texte, et remplacé par une valeur manquante [2] âges hors de l’intervalle [0 ; 120] ; [1] date d’inscription future reste à vérifier.',
        'common_errors' => [
            'Chercher les doublons avant de normaliser le texte : « Martin » et « martin » passent alors inaperçus.',
            'Inclure l’identifiant dans les colonnes comparées pour les doublons cachés : deux saisies d’une même personne ont souvent deux identifiants.',
            'Remplacer un âge impossible par la moyenne ou par 0 sans le signaler, ce qui cache l’erreur.',
            'Supprimer les doublons sans conserver une trace (nombre et identifiants) de ce qui a été retiré.',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-pandas', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
Doublons exacts : 1
Doublons après normalisation :
    id     nom  ville  age inscription
1  102  Martin  Paris   51  2020-06-15
4  104  Martin  Paris   51  2020-06-15
Lignes à vérifier :
    id     nom  age inscription
0  101  Durand   34  2031-03-01
5  105   Leroy   -4  2023-05-02
6  106  Moreau  230  2019-11-20
Lignes finales : 6 | âges manquants : 2
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

clients = pd.DataFrame({
    "id": [101, 102, 103, 103, 104, 105, 106],
    "nom": ["Durand", "Martin", "Petit", "Petit", " martin ", "Leroy", "Moreau"],
    "ville": ["Lyon", "Paris", "Lille", "Lille", "paris", "Nantes", "Lyon"],
    "age": [34, 51, 28, 28, 51, -4, 230],
    "inscription": ["2031-03-01", "2020-06-15", "2022-01-10", "2022-01-10",
                    "2020-06-15", "2023-05-02", "2019-11-20"],
})
print("Doublons exacts :", clients.duplicated().sum())
clients = clients.drop_duplicates(keep="first")  # Garder la première occurrence.

# Normaliser le texte avant de chercher des doublons « cachés ».
for colonne in ["nom", "ville"]:
    clients[colonne] = clients[colonne].str.strip().str.title()
cles = ["nom", "ville", "age"]
print("Doublons après normalisation :")
print(clients[clients.duplicated(subset=cles, keep=False)])

# Règles métier : un âge plausible et une date qui n'est pas dans le futur.
clients["inscription"] = pd.to_datetime(clients["inscription"], format="%Y-%m-%d")
age_incoherent = ~clients["age"].between(0, 120)
date_incoherente = clients["inscription"] > pd.Timestamp("2024-12-31")
print("Lignes à vérifier :")
print(clients.loc[age_incoherent | date_incoherente, ["id", "nom", "age", "inscription"]])
clients.loc[age_incoherent, "age"] = pd.NA  # Inconnu plutôt que faux.
print("Lignes finales :", len(clients), "| âges manquants :", clients["age"].isna().sum())
PY,
                'explanations' => [
                    ['title' => 'Créer un fichier clients imparfait', 'explanation' => 'Sept lignes fictives contiennent un doublon exact (103), un doublon caché (Martin écrit de deux façons), deux âges impossibles et une date future.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Doublons exacts', 'explanation' => 'duplicated() marque chaque ligne identique à une ligne précédente ; drop_duplicates les retire en gardant la première.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Doublons cachés', 'explanation' => 'str.strip() retire les espaces autour du texte, str.title() met une majuscule initiale. On compare ensuite seulement le nom, la ville et l’âge ; keep=False affiche tous les exemplaires.', 'line_start' => 14, 'line_end' => 19],
                    ['title' => 'Règles métier', 'explanation' => 'to_datetime convertit le texte en dates. between(0, 120) vérifie l’âge ; la date doit être antérieure au 31 décembre 2024, date d’extraction supposée. Les lignes qui violent une règle sont affichées.', 'line_start' => 21, 'line_end' => 26],
                    ['title' => 'Corriger prudemment', 'explanation' => 'Les âges impossibles deviennent pd.NA (valeur manquante) : on ne connaît pas la bonne valeur. La date future reste signalée pour vérification.', 'line_start' => 27, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'keep', 'role' => 'Exemplaire conservé ou marqué : "first", "last" ou False.', 'effect_if_increased' => 'keep=False marque tous les exemplaires, utile pour les examiner ; "first" garde le premier à la suppression.', 'starting_value' => '"first" pour supprimer, False pour inspecter'],
                    ['name' => 'subset', 'role' => 'Colonnes comparées pour décider qu’il s’agit d’un doublon.', 'effect_if_increased' => 'Moins de colonnes trouvent plus de doublons, avec plus de faux positifs.', 'starting_value' => 'Les colonnes qui identifient une personne, sans l’identifiant technique'],
                    ['name' => 'between(0, 120)', 'role' => 'Intervalle d’âges acceptés, bornes incluses.', 'effect_if_increased' => 'Un intervalle plus large laisse passer plus de valeurs douteuses.', 'starting_value' => 'Bornes validées par le métier'],
                    ['name' => 'format', 'role' => 'Format attendu des dates dans to_datetime.', 'effect_if_increased' => 'Un format explicite évite les inversions jour/mois et signale les dates mal écrites.', 'starting_value' => '"%Y-%m-%d"'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
Doublons exacts : 1 
Doublons après normalisation :
   id    nom ville age inscription
2 102 Martin Paris  51  2020-06-15
5 104 Martin Paris  51  2020-06-15
Lignes à vérifier :
   id    nom age inscription
1 101 Durand  34  2031-03-01
6 105  Leroy  -4  2023-05-02
7 106 Moreau 230  2019-11-20
Lignes finales : 6 | âges manquants : 2 
OUTPUT,
                'code' => <<<'R'
clients <- data.frame(
  id = c(101, 102, 103, 103, 104, 105, 106),
  nom = c("Durand", "Martin", "Petit", "Petit", " martin ", "Leroy", "Moreau"),
  ville = c("Lyon", "Paris", "Lille", "Lille", "paris", "Nantes", "Lyon"),
  age = c(34, 51, 28, 28, 51, -4, 230),
  inscription = as.Date(c("2031-03-01", "2020-06-15", "2022-01-10", "2022-01-10",
                          "2020-06-15", "2023-05-02", "2019-11-20"))
)
cat("Doublons exacts :", sum(duplicated(clients)), "\n")
clients <- clients[!duplicated(clients), ] # Garder la première occurrence.

# Normaliser le texte : espaces retirés, première lettre en majuscule.
normaliser <- function(x) { x <- tolower(trimws(x)); paste0(toupper(substr(x, 1, 1)), substring(x, 2)) }
clients$nom <- normaliser(clients$nom)
clients$ville <- normaliser(clients$ville)
cles <- clients[, c("nom", "ville", "age")]
masque <- duplicated(cles) | duplicated(cles, fromLast = TRUE)
cat("Doublons après normalisation :\n")
print(clients[masque, ])

# Règles métier : âge entre 0 et 120, inscription pas dans le futur.
age_incoherent <- clients$age < 0 | clients$age > 120
date_incoherente <- clients$inscription > as.Date("2024-12-31")
cat("Lignes à vérifier :\n")
print(clients[age_incoherent | date_incoherente, c("id", "nom", "age", "inscription")])
clients$age[age_incoherent] <- NA # Inconnu plutôt que faux.
cat("Lignes finales :", nrow(clients), "| âges manquants :", sum(is.na(clients$age)), "\n")
R,
                'explanations' => [
                    ['title' => 'Créer un fichier clients imparfait', 'explanation' => 'Le même tableau qu’en Python ; as.Date convertit tout de suite les dates.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Doublons exacts', 'explanation' => 'duplicated marque les lignes déjà vues ; le ! inverse le masque pour ne garder que les premières occurrences.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Doublons cachés', 'explanation' => 'normaliser retire les espaces (trimws), passe en minuscules puis remet une majuscule initiale. Combiner duplicated et duplicated(fromLast = TRUE) marque tous les exemplaires d’un doublon.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'Règles métier', 'explanation' => 'Deux tests logiques vérifient l’âge et la date ; le | (ou) affiche les lignes qui violent au moins une règle.', 'line_start' => 21, 'line_end' => 25],
                    ['title' => 'Corriger prudemment', 'explanation' => 'Les âges impossibles deviennent NA. La date future reste signalée : on ne la modifie pas sans source.', 'line_start' => 26, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'fromLast', 'role' => 'Sens de lecture de duplicated.', 'effect_if_increased' => 'TRUE marque les premières occurrences ; combiné au sens normal, il marque tous les exemplaires.', 'starting_value' => 'FALSE (par défaut)'],
                    ['name' => 'trimws', 'role' => 'Retire les espaces en début et fin de texte.', 'effect_if_increased' => 'L’argument which = "left" ou "right" limite le nettoyage à un côté.', 'starting_value' => 'Les deux côtés'],
                    ['name' => 'Bornes 0 et 120', 'role' => 'Intervalle d’âges plausibles.', 'effect_if_increased' => 'Un intervalle plus large laisse passer plus de valeurs douteuses.', 'starting_value' => 'Bornes validées par le métier'],
                    ['name' => 'as.Date', 'role' => 'Convertit du texte au format AAAA-MM-JJ en dates comparables.', 'effect_if_increased' => 'L’argument format permet de lire d’autres écritures, comme "%d/%m/%Y".', 'starting_value' => 'Format ISO par défaut'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'valeurs-aberrantes',
        'title' => 'Valeurs aberrantes : détecter puis décider',
        'level' => 'intermediaire',
        'summary' => 'Repérer les valeurs extrêmes avec la règle de l’écart interquartile ou le score z, puis décider de les garder, corriger, plafonner ou retirer.',
        'principle' => 'Une valeur aberrante (outlier) est une observation très éloignée des autres. La règle de Tukey utilise les quartiles : Q1 et Q3 encadrent la moitié centrale des données, leur écart est l’IQR (interquartile range, écart interquartile), et toute valeur au-delà de Q1 − 1,5 × IQR ou de Q3 + 1,5 × IQR est signalée ; ce sont les points isolés d’une boîte à moustaches. Le score z mesure à combien d’écarts-types de la moyenne se trouve une valeur ; on signale souvent |z| > 3. Le score z suppose une distribution à peu près normale, et la moyenne comme l’écart-type sont eux-mêmes tirés par les valeurs extrêmes, d’où des détections plus rares. Détecter n’est que la première moitié : une valeur extrême peut être une erreur de mesure, mais aussi une observation rare et précieuse. La décision dépend du contexte, jamais de la seule règle.',
        'when_to_use' => [
            'Pendant l’exploration de chaque variable quantitative, avec une boîte à moustaches ou un histogramme.',
            'Avant un modèle sensible aux extrêmes : régression linéaire, K-means, méthodes fondées sur la moyenne.',
            'Pour contrôler la qualité de données issues de capteurs ou de saisies manuelles.',
        ],
        'when_to_avoid' => [
            'La distribution est très asymétrique (revenus, durées) : la règle signale alors beaucoup de valeurs normales ; transformez d’abord ou utilisez une règle adaptée.',
            'Vous supprimez automatiquement toutes les valeurs signalées, sans regarder d’où elles viennent.',
            'Le phénomène étudié est justement rare (fraude, panne) : les extrêmes sont alors l’information recherchée.',
        ],
        'result_reading' => 'Pour la largeur des sépales d’Iris, Q1 = 2,8 cm, Q3 = 3,3 cm et IQR = 0,5 cm, d’où les bornes de Tukey 2,05 et 4,05 cm. Quatre fleurs sont hors bornes : 4,4, 4,1 et 4,2 cm (au-dessus) et 2,0 cm (au-dessous) ; leurs indices sont 15, 32, 33 et 60 en Python, 16, 33, 34 et 61 en R, qui commence à 1. boxplot.stats retrouve les mêmes quatre points. Le score z, plus strict, ne signale qu’une fleur, à 3,08 écarts-types. Regarder l’espèce aide à décider : trois des quatre fleurs sont des setosa, une espèce aux sépales larges ; ce sont des fleurs réelles, pas des erreurs. Les plafonner ne change presque pas la moyenne (3,057 contre 3,054 cm) : ici, les garder est le choix le plus honnête.',
        'report_sentence' => 'Selon la règle de Tukey (1,5 × IQR), [4] valeurs de [largeur de sépale] sont extrêmes et [1] seule dépasse |z| = 3 ; vérifiées une à une, elles correspondent à des observations plausibles et ont été conservées.',
        'common_errors' => [
            'Supprimer les valeurs aberrantes avant d’avoir vérifié si ce sont des erreurs ou des observations rares mais réelles.',
            'Appliquer le score z à une variable très asymétrique, où la moyenne et l’écart-type sont eux-mêmes faussés par les extrêmes.',
            'Chercher les extrêmes sur tout le jeu mélangé alors qu’ils sont normaux dans leur groupe (ici, l’espèce).',
            'Calculer les bornes sur l’ensemble des données puis les appliquer au jeu de test : elles doivent venir de l’entraînement.',
            'Répéter la détection après suppression jusqu’à ce qu’il ne reste plus aucun point « aberrant ».',
        ],
        'program_part' => $partie,
        'visualization' => 'boxplot-outliers',
        'taxonomies' => ['domaine-preparation', 'etape-explorer', 'etape-preparer', 'outil-scipy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['NumPy', 'SciPy', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Q1, Q3, IQR : 2.8 3.3 0.5
Bornes de Tukey : 2.05 à 4.05
Indices hors bornes : [15, 32, 33, 60] valeurs : [4.4, 4.1, 4.2, 2.0]
Indices |z| > 3 : [15] z = [3.08]
Espèces concernées : ['setosa', 'setosa', 'setosa', 'versicolor']
Moyenne brute / plafonnée : 3.057 / 3.054
OUTPUT,
                'code' => <<<'PY'
import numpy as np
from scipy import stats
from sklearn.datasets import load_iris

iris = load_iris(as_frame=True)
largeur = iris.data["sepal width (cm)"].to_numpy()  # Largeur des sépales, en cm.

# Règle de Tukey : au-delà de 1,5 IQR des quartiles.
q1, q3 = np.percentile(largeur, [25, 75])
iqr = q3 - q1
borne_basse, borne_haute = q1 - 1.5 * iqr, q3 + 1.5 * iqr
print("Q1, Q3, IQR :", q1, q3, round(iqr, 2))
print("Bornes de Tukey :", round(borne_basse, 2), "à", round(borne_haute, 2))
hors_iqr = np.where((largeur < borne_basse) | (largeur > borne_haute))[0]
print("Indices hors bornes :", hors_iqr.tolist(), "valeurs :", largeur[hors_iqr].tolist())

# Score z : nombre d'écarts-types par rapport à la moyenne.
z = stats.zscore(largeur, ddof=1)
hors_z = np.where(np.abs(z) > 3)[0]
print("Indices |z| > 3 :", hors_z.tolist(), "z =", z[hors_z].round(2).tolist())

# Décider : regarder le contexte (espèce) avant de supprimer quoi que ce soit.
especes = iris.target_names[iris.target.to_numpy()[hors_iqr]]
print("Espèces concernées :", especes.tolist())
plafonne = np.clip(largeur, borne_basse, borne_haute)  # Option : plafonner (winsoriser).
print("Moyenne brute / plafonnée :", round(largeur.mean(), 3), "/", round(plafonne.mean(), 3))
PY,
                'explanations' => [
                    ['title' => 'Charger une variable', 'explanation' => 'On travaille sur la largeur des sépales d’Iris, convertie en tableau NumPy avec to_numpy().', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Règle de l’écart interquartile', 'explanation' => 'np.percentile calcule Q1 et Q3 ; l’IQR est leur différence. Les bornes sont placées à 1,5 IQR des quartiles, et np.where renvoie les indices des valeurs qui les dépassent.', 'line_start' => 8, 'line_end' => 15],
                    ['title' => 'Score z', 'explanation' => 'stats.zscore centre et réduit la variable ; ddof=1 utilise l’écart-type de l’échantillon, comme R. On garde les valeurs dont la valeur absolue dépasse 3.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Regarder le contexte, puis décider', 'explanation' => 'On affiche l’espèce des fleurs signalées. np.clip montre une option de traitement : ramener les valeurs aux bornes (plafonnement ou winsorisation), puis comparer les moyennes.', 'line_start' => 22, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'Coefficient 1.5', 'role' => 'Multiplicateur de l’IQR qui place les bornes de Tukey.', 'effect_if_increased' => 'Avec 3, seules les valeurs très extrêmes sont signalées ; avec 1, beaucoup plus de points le sont.', 'starting_value' => '1.5'],
                    ['name' => '[25, 75]', 'role' => 'Centiles utilisés comme premier et troisième quartiles.', 'effect_if_increased' => 'Des centiles plus écartés (10 et 90) élargissent l’intervalle central.', 'starting_value' => '[25, 75]'],
                    ['name' => 'ddof', 'role' => 'Correction du dénominateur de l’écart-type (n − ddof).', 'effect_if_increased' => 'ddof=1 donne l’écart-type d’échantillon ; la différence avec 0 est négligeable pour 150 valeurs.', 'starting_value' => '1'],
                    ['name' => 'Seuil 3', 'role' => 'Valeur absolue du score z au-delà de laquelle une valeur est signalée.', 'effect_if_increased' => 'Un seuil plus haut signale moins de valeurs ; 2,5 ou 3 sont courants.', 'starting_value' => '3'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
Q1, Q3, IQR : 2.8 3.3 0.5 
Bornes de Tukey : 2.05 4.05 
Indices hors bornes : 16 33 34 61 valeurs : 4.4 4.1 4.2 2 
Points isolés par boxplot.stats : 4.4 4.1 4.2 2 
Indices |z| > 3 : 16 z = 3.08 

    setosa versicolor 
         3          1 
Moyenne brute / plafonnée : 3.057 / 3.054 
OUTPUT,
                'code' => <<<'R'
largeur <- iris$Sepal.Width # Largeur des sépales, en cm.

# Règle de Tukey : au-delà de 1,5 IQR des quartiles.
q <- quantile(largeur, c(0.25, 0.75))
ecart_iq <- IQR(largeur)
bornes <- c(q[[1]] - 1.5 * ecart_iq, q[[2]] + 1.5 * ecart_iq)
cat("Q1, Q3, IQR :", q, ecart_iq, "\n")
cat("Bornes de Tukey :", round(bornes, 2), "\n")
hors_iqr <- which(largeur < bornes[1] | largeur > bornes[2])
cat("Indices hors bornes :", hors_iqr, "valeurs :", largeur[hors_iqr], "\n")
cat("Points isolés par boxplot.stats :", boxplot.stats(largeur, coef = 1.5)$out, "\n")

# Score z : nombre d'écarts-types par rapport à la moyenne.
z <- (largeur - mean(largeur)) / sd(largeur)
hors_z <- which(abs(z) > 3)
cat("Indices |z| > 3 :", hors_z, "z =", round(z[hors_z], 2), "\n")

# Décider : regarder le contexte (espèce) avant de supprimer quoi que ce soit.
print(table(as.character(iris$Species[hors_iqr])))
plafonne <- pmin(pmax(largeur, bornes[1]), bornes[2]) # Option : plafonner (winsoriser).
cat("Moyenne brute / plafonnée :", round(mean(largeur), 3), "/", round(mean(plafonne), 3), "\n")
R,
                'explanations' => [
                    ['title' => 'Choisir la variable', 'explanation' => 'On extrait la largeur des sépales du jeu iris intégré à R.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Règle de l’écart interquartile', 'explanation' => 'quantile donne Q1 et Q3, IQR leur écart. which renvoie les positions des valeurs hors bornes. boxplot.stats applique la même règle que la boîte à moustaches et renvoie les points isolés dans out.', 'line_start' => 3, 'line_end' => 11],
                    ['title' => 'Score z', 'explanation' => 'On centre avec mean et on réduit avec sd (écart-type d’échantillon), puis on garde les valeurs dont la valeur absolue dépasse 3.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Regarder le contexte, puis décider', 'explanation' => 'table compte les espèces des fleurs signalées. pmin et pmax plafonnent les valeurs aux bornes pour comparer les moyennes avant et après.', 'line_start' => 18, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'coef', 'role' => 'Multiplicateur de l’IQR dans boxplot.stats (et dans boxplot).', 'effect_if_increased' => 'Avec 3, seules les valeurs très extrêmes sont signalées.', 'starting_value' => '1.5'],
                    ['name' => 'probs de quantile', 'role' => 'Probabilités des quantiles calculés.', 'effect_if_increased' => 'c(0.1, 0.9) élargirait l’intervalle central.', 'starting_value' => 'c(0.25, 0.75)'],
                    ['name' => 'Seuil 3', 'role' => 'Valeur absolue du score z au-delà de laquelle une valeur est signalée.', 'effect_if_increased' => 'Un seuil plus haut signale moins de valeurs.', 'starting_value' => '3'],
                    ['name' => 'pmin / pmax', 'role' => 'Minimum et maximum élément par élément, utilisés pour plafonner.', 'effect_if_increased' => 'Des bornes plus serrées modifient plus de valeurs et réduisent davantage la dispersion.', 'starting_value' => 'Les bornes de Tukey'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'encodage-variables-qualitatives',
        'title' => 'Encoder les variables qualitatives',
        'level' => 'debutant',
        'summary' => 'Transformer des catégories en nombres utilisables par un modèle : codage one-hot pour les variables nominales, codage ordinal pour les variables ordonnées.',
        'principle' => 'La plupart des modèles ne calculent qu’avec des nombres. Encoder, c’est traduire une variable qualitative en colonnes numériques sans inventer d’information. Le codage one-hot (indicatrices) crée une colonne 0/1 par modalité : une ligne « rouge » reçoit 1 dans la colonne rouge et 0 ailleurs. Il convient aux variables nominales, car il n’impose aucun ordre. En régression linéaire, on retire souvent une modalité, dite de référence, pour éviter que les colonnes soient redondantes. Le codage ordinal remplace chaque modalité par son rang (S = 0, M = 1, L = 2…) ; il ne convient qu’aux variables dont l’ordre a un sens, et cet ordre doit être donné explicitement.',
        'when_to_use' => [
            'Avant d’entraîner un modèle de scikit-learn, qui n’accepte pas directement du texte.',
            'One-hot : variable nominale avec un nombre raisonnable de modalités (couleur, pays, type de contrat).',
            'Ordinal : variable ordonnée (taille, niveau d’études, satisfaction) ou modèle à base d’arbres.',
        ],
        'when_to_avoid' => [
            'Vous appliquez un codage ordinal à une variable nominale : le modèle croira que « vert » est plus grand que « bleu ».',
            'La variable a des centaines de modalités (code postal, identifiant) : le one-hot crée trop de colonnes ; regroupez ou utilisez une autre méthode.',
            'Vous encodez avant de séparer entraînement et test : les catégories doivent être apprises sur l’entraînement seulement.',
        ],
        'result_reading' => 'Le one-hot de Python crée trois colonnes, couleur_bleu, couleur_rouge et couleur_vert ; la première commande, rouge, vaut 0, 1, 0. R produit exactement les mêmes colonnes (couleurbleu, couleurrouge, couleurvert). Avec une modalité de référence (drop="first" en Python, formule sans « - 1 » en R), la colonne bleu disparaît : bleu devient la référence, implicite quand rouge et vert valent 0 ; R ajoute alors une colonne (Intercept). Le codage ordinal donne S = 0, M = 1, L = 2 et XL = 3 dans les deux langages. Enfin, une couleur inconnue, noir, donne [[0, 0, 0]] grâce à handle_unknown="ignore", et la dernière ligne de R rappelle le piège : sans ordre explicite, les tailles sont rangées L, M, S, XL.',
        'report_sentence' => 'Les variables qualitatives nominales ont été encodées en indicatrices (one-hot, [3] colonnes pour [couleur]) et la variable ordinale [taille] par son rang (S = 0 à XL = 3) ; l’encodage a été appris sur le seul jeu d’entraînement.',
        'common_errors' => [
            'Laisser l’ordre alphabétique décider du codage ordinal (L < M < S < XL).',
            'Garder toutes les indicatrices et une constante dans une régression linéaire : les colonnes deviennent redondantes (piège des variables muettes).',
            'Encoder séparément entraînement et test : une modalité absente d’un des deux lots décale les colonnes.',
            'Oublier de prévoir les modalités inconnues qui apparaîtront en production.',
        ],
        'program_part' => $partie,
        'visualization' => 'encoding',
        'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
   couleur_bleu  couleur_rouge  couleur_vert
0             0              1             0
1             1              0             0
2             0              0             1
3             1              0             0
4             0              1             0
Colonnes avec drop='first' : ['couleur_rouge', 'couleur_vert']
  taille  taille_code
0      M            1
1      S            0
2      L            2
3     XL            3
4      M            1
Couleur inconnue 'noir' : [[0, 0, 0]]
OUTPUT,
                'code' => <<<'PY'
import pandas as pd
from sklearn.preprocessing import OneHotEncoder, OrdinalEncoder

commandes = pd.DataFrame({
    "couleur": ["rouge", "bleu", "vert", "bleu", "rouge"],  # Nominale : aucun ordre.
    "taille": ["M", "S", "L", "XL", "M"],  # Ordinale : S < M < L < XL.
})

# One-hot : une colonne 0/1 par modalité de la couleur.
one_hot = OneHotEncoder(sparse_output=False, handle_unknown="ignore", dtype=int)
couleurs = one_hot.fit_transform(commandes[["couleur"]])
print(pd.DataFrame(couleurs, columns=one_hot.get_feature_names_out()))

# Variante avec une modalité de référence supprimée (utile en régression linéaire).
reference = OneHotEncoder(drop="first", sparse_output=False, dtype=int)
print("Colonnes avec drop='first' :", list(reference.fit(commandes[["couleur"]]).get_feature_names_out()))

# Ordinal : l'ordre des tailles est donné explicitement.
ordinal = OrdinalEncoder(categories=[["S", "M", "L", "XL"]], dtype=int)
commandes["taille_code"] = ordinal.fit_transform(commandes[["taille"]]).ravel()
print(commandes[["taille", "taille_code"]])

# Une couleur jamais vue à l'entraînement donne une ligne de zéros.
print("Couleur inconnue 'noir' :", one_hot.transform(pd.DataFrame({"couleur": ["noir"]})).tolist())
PY,
                'explanations' => [
                    ['title' => 'Créer les données', 'explanation' => 'Cinq commandes fictives : une couleur (nominale) et une taille (ordinale).', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Codage one-hot', 'explanation' => 'OneHotEncoder apprend les modalités avec fit_transform et crée une colonne 0/1 par couleur ; get_feature_names_out donne le nom des colonnes. Les doubles crochets passent un tableau à une colonne, format attendu par l’encodeur.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'Modalité de référence', 'explanation' => 'drop="first" supprime la première modalité (bleu, par ordre alphabétique) ; elle devient la référence.', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Codage ordinal', 'explanation' => 'categories fixe l’ordre S < M < L < XL ; chaque taille reçoit son rang. ravel() aplatit le résultat en une seule colonne.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Modalité inconnue', 'explanation' => 'Grâce à handle_unknown="ignore", une couleur jamais vue ne provoque pas d’erreur : elle reçoit des zéros partout.', 'line_start' => 23, 'line_end' => 24],
                ],
                'parameters' => [
                    ['name' => 'sparse_output', 'role' => 'Renvoie une matrice creuse (True) ou un tableau ordinaire (False).', 'effect_if_increased' => 'True économise la mémoire quand il y a beaucoup de modalités ; False est plus simple à afficher.', 'starting_value' => 'False pour apprendre'],
                    ['name' => 'handle_unknown', 'role' => 'Comportement face à une modalité non vue à l’entraînement.', 'effect_if_increased' => '"error" (défaut) arrête le programme ; "ignore" met toutes les indicatrices à 0.', 'starting_value' => '"ignore"'],
                    ['name' => 'drop', 'role' => 'Modalité retirée pour servir de référence.', 'effect_if_increased' => '"first" retire la première ; "if_binary" ne retire une colonne que pour les variables à deux modalités.', 'starting_value' => 'None, ou "first" en régression linéaire'],
                    ['name' => 'categories', 'role' => 'Ordre explicite des modalités pour OrdinalEncoder.', 'effect_if_increased' => 'Sans lui, l’ordre est alphabétique et le rang n’a plus de sens métier.', 'starting_value' => 'L’ordre métier'],
                    ['name' => 'dtype', 'role' => 'Type numérique des colonnes produites.', 'effect_if_increased' => 'int donne des 0/1 lisibles ; float est le défaut.', 'starting_value' => 'int'],
                ],
            ],
            [
                'slug' => 'r-model-matrix',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
  couleurbleu couleurrouge couleurvert
1           0            1           0
2           1            0           0
3           0            0           1
4           1            0           0
5           0            1           0
Colonnes avec référence : (Intercept) couleurrouge couleurvert 
  taille taille_code
1      M           1
2      S           0
3      L           2
4     XL           3
5      M           1
Niveaux alphabétiques : L M S XL 
OUTPUT,
                'code' => <<<'R'
commandes <- data.frame(
  couleur = factor(c("rouge", "bleu", "vert", "bleu", "rouge")), # Nominale : aucun ordre.
  taille = c("M", "S", "L", "XL", "M") # Ordinale : S < M < L < XL.
)

# One-hot complet : une colonne 0/1 par couleur (le « - 1 » retire la constante).
print(as.data.frame(model.matrix(~ couleur - 1, data = commandes)))

# Codage avec modalité de référence (par défaut dans lm et glm).
cat("Colonnes avec référence :", colnames(model.matrix(~ couleur, data = commandes)), "\n")

# Ordinal : facteur ordonné avec les niveaux dans le bon ordre, puis rang entier.
commandes$taille <- factor(commandes$taille, levels = c("S", "M", "L", "XL"), ordered = TRUE)
commandes$taille_code <- as.integer(commandes$taille) - 1 # 0 = S, comme en Python.
print(commandes[, c("taille", "taille_code")])

# Piège : l'ordre alphabétique par défaut ne respecte pas l'ordre des tailles.
cat("Niveaux alphabétiques :", levels(factor(c("M", "S", "L", "XL"))), "\n")
R,
                'explanations' => [
                    ['title' => 'Créer les données', 'explanation' => 'La couleur est déclarée comme facteur ; la taille reste du texte pour montrer ensuite le bon codage ordinal.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Codage one-hot', 'explanation' => 'model.matrix transforme un facteur en indicatrices. Le « - 1 » retire la constante et garde ainsi une colonne par couleur. as.data.frame donne un affichage simple.', 'line_start' => 6, 'line_end' => 7],
                    ['title' => 'Modalité de référence', 'explanation' => 'Sans « - 1 », R garde une constante (Intercept) et retire la première modalité, bleu : c’est le codage utilisé par lm et glm.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Codage ordinal', 'explanation' => 'factor avec levels et ordered = TRUE fixe l’ordre ; as.integer donne le rang, moins 1 pour commencer à 0 comme en Python.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Le piège de l’ordre alphabétique', 'explanation' => 'Sans levels, factor range les tailles par ordre alphabétique : L, M, S, XL.', 'line_start' => 17, 'line_end' => 18],
                ],
                'parameters' => [
                    ['name' => '~ couleur - 1', 'role' => 'Formule : encode couleur et retire la constante.', 'effect_if_increased' => 'Sans « - 1 », la première modalité devient la référence et une constante est ajoutée.', 'starting_value' => '- 1 pour un one-hot complet'],
                    ['name' => 'data', 'role' => 'Tableau dans lequel model.matrix cherche les variables de la formule.', 'effect_if_increased' => 'Le même tableau d’entraînement doit servir à définir les niveaux.', 'starting_value' => 'Le jeu d’entraînement'],
                    ['name' => 'levels', 'role' => 'Ordre des modalités du facteur.', 'effect_if_increased' => 'Changer l’ordre change les rangs et la modalité de référence.', 'starting_value' => 'L’ordre métier'],
                    ['name' => 'ordered', 'role' => 'Déclare le facteur comme ordinal.', 'effect_if_increased' => 'TRUE autorise les comparaisons ; dans model.matrix, R utilise alors des contrastes polynomiaux.', 'starting_value' => 'TRUE pour une variable ordinale'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'mise-a-echelle',
        'title' => 'Mise à l’échelle des variables',
        'level' => 'debutant',
        'summary' => 'Ramener les variables numériques à des échelles comparables par standardisation, normalisation min-max ou mise à l’échelle robuste, et savoir quand c’est obligatoire.',
        'principle' => 'Un âge varie de 20 à 60, un revenu de 1 800 à 15 000 : pour un algorithme qui calcule des distances, le revenu écrase l’âge. Mettre à l’échelle (scaling), c’est rendre les variables comparables. La standardisation soustrait la moyenne et divise par l’écart-type : la variable a ensuite une moyenne de 0 et un écart-type de 1. La normalisation min-max ramène les valeurs entre 0 et 1. La mise à l’échelle robuste soustrait la médiane et divise par l’écart interquartile : elle résiste aux valeurs extrêmes. C’est obligatoire pour les méthodes fondées sur des distances ou des pénalités (K-means, KNN, SVM, ACP, régression régularisée, réseaux de neurones) ; c’est inutile pour les arbres de décision et les forêts aléatoires. Les paramètres (moyenne, écart-type…) s’apprennent sur l’entraînement seulement.',
        'when_to_use' => [
            'Avant K-means, KNN, SVM, ACP, régression Ridge ou Lasso, ou un réseau de neurones.',
            'Quand les variables ont des unités ou des amplitudes très différentes et que l’algorithme les compare entre elles.',
            'Échelle robuste : quand des valeurs extrêmes réelles écraseraient la standardisation ou le min-max.',
        ],
        'when_to_avoid' => [
            'Vous utilisez des arbres de décision, une forêt aléatoire ou du gradient boosting : ils sont insensibles à l’échelle.',
            'Vous ajustez le scaler sur tout le jeu de données avant la séparation entraînement/test : c’est une fuite de données.',
            'Vous voulez interpréter un coefficient dans l’unité d’origine (euros, années) : gardez alors les variables brutes ou revenez à l’échelle initiale.',
        ],
        'result_reading' => 'Les écarts-types bruts montrent le déséquilibre : 9,2 ans pour l’âge contre 4 684,5 euros pour le revenu en Python (10 et 5 131,6 en R, qui divise par n − 1). Le revenu extrême de 15 000 euros écrase les deux premières méthodes : après standardisation, les cinq autres revenus sont entassés entre -0,59 et -0,27 (et le client extrême à 2,22) ; en min-max, ils sont tous entre 0 et 0,11. L’échelle robuste garde de l’écart entre eux (de -0,83 à 0,63) et place l’extrême très loin, à 12,05, ce qui le rend visible. R et Python donnent les mêmes valeurs min-max et robustes, mais des standardisations légèrement différentes (2,03 contre 2,22) à cause de ce dénominateur. Appris sur les cinq premiers clients (moyennes 36 ans et 2 500 euros), le scaler place le nouveau client à 23,13 écarts-types (20,69 en R) au-dessus de la moyenne des revenus : un signal d’alerte qu’on aurait masqué en apprenant l’échelle avec lui.',
        'report_sentence' => 'Les variables numériques ont été [standardisées] avec les paramètres estimés sur le seul jeu d’entraînement, afin de donner un poids comparable à [l’âge] et au [revenu] dans les calculs de distance.',
        'common_errors' => [
            'Appeler fit ou fit_transform sur le jeu de test au lieu de réutiliser le scaler ajusté sur l’entraînement.',
            'Croire que la standardisation rend une variable normale : elle change l’échelle, pas la forme de la distribution.',
            'Utiliser min-max avec des valeurs extrêmes : toutes les autres valeurs se retrouvent écrasées près de 0.',
            'Mettre à l’échelle des indicatrices 0/1 ou des codes sans réfléchir à ce que cela change pour le modèle.',
            'Comparer des résultats R et Python sans savoir que scale divise par n − 1 et StandardScaler par n.',
        ],
        'program_part' => $partie,
        'visualization' => 'scaling',
        'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Écarts-types bruts : {'age': 9.2, 'revenu': 4684.5}
standard  revenu : [-0.59, -0.47, -0.36, -0.53, -0.27, 2.22]
min-max   revenu : [0.0, 0.05, 0.08, 0.02, 0.11, 1.0]
robuste   revenu : [-0.83, -0.24, 0.24, -0.54, 0.63, 12.05]
Moyennes apprises : [36.0, 2500.0]
Nouveau client standardisé : [[0.2, 23.13]]
OUTPUT,
                'code' => <<<'PY'
import pandas as pd
from sklearn.preprocessing import MinMaxScaler, RobustScaler, StandardScaler

clients = pd.DataFrame({
    "age": [23, 35, 41, 29, 52, 38],  # En années.
    "revenu": [1800, 2400, 2900, 2100, 3300, 15000],  # En euros ; le dernier est extrême.
})
print("Écarts-types bruts :", clients.std(ddof=0).round(1).to_dict())

echelles = {
    "standard": StandardScaler(),  # (x - moyenne) / écart-type
    "min-max": MinMaxScaler(feature_range=(0, 1)),  # (x - min) / (max - min)
    "robuste": RobustScaler(quantile_range=(25.0, 75.0)),  # (x - médiane) / IQR
}
for nom, echelle in echelles.items():
    revenu = echelle.fit_transform(clients)[:, 1]  # Colonne 1 = revenu.
    print(f"{nom:9s} revenu :", revenu.round(2).tolist())

# Bonne pratique : apprendre l'échelle sur l'entraînement seulement.
entrainement, nouveau = clients.iloc[:5], clients.iloc[5:]
standard = StandardScaler().fit(entrainement)
print("Moyennes apprises :", standard.mean_.round(1).tolist())
print("Nouveau client standardisé :", standard.transform(nouveau).round(2).tolist())
PY,
                'explanations' => [
                    ['title' => 'Créer des variables d’échelles différentes', 'explanation' => 'Six clients fictifs avec un âge et un revenu, dont un revenu extrême. std(ddof=0) affiche l’écart-type avec le dénominateur n, celui de StandardScaler.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Définir trois méthodes', 'explanation' => 'StandardScaler standardise ; MinMaxScaler ramène dans feature_range ; RobustScaler utilise la médiane et l’écart entre les quantiles choisis.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Comparer leurs effets', 'explanation' => 'Chaque méthode est ajustée et appliquée au tableau ; on affiche la colonne revenu transformée pour voir comment l’extrême pèse.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Apprendre sur l’entraînement seulement', 'explanation' => 'Le scaler est ajusté avec fit sur les cinq premiers clients ; mean_ contient les moyennes apprises. Le nouveau client est seulement transformé, avec transform, sans influencer ces moyennes.', 'line_start' => 19, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'feature_range', 'role' => 'Intervalle cible de MinMaxScaler.', 'effect_if_increased' => '(-1, 1) centre les valeurs autour de 0 ; l’ordre des valeurs ne change pas.', 'starting_value' => '(0, 1)'],
                    ['name' => 'quantile_range', 'role' => 'Quantiles dont l’écart sert de diviseur pour RobustScaler.', 'effect_if_increased' => 'Un intervalle plus large (10, 90) se rapproche de l’écart-type et devient plus sensible aux extrêmes.', 'starting_value' => '(25.0, 75.0)'],
                    ['name' => 'fit / transform', 'role' => 'fit apprend les paramètres (moyenne, écart-type…) ; transform les applique ; fit_transform fait les deux.', 'effect_if_increased' => 'Appeler fit sur de nouvelles données recalcule l’échelle avec elles et crée une fuite de données.', 'starting_value' => 'fit sur l’entraînement, transform ailleurs'],
                    ['name' => 'ddof', 'role' => 'Dénominateur de l’écart-type affiché par pandas (n − ddof).', 'effect_if_increased' => 'ddof=1 (défaut de pandas) donne l’écart-type d’échantillon, comme R.', 'starting_value' => '0 pour comparer à StandardScaler'],
                ],
            ],
            [
                'slug' => 'r-scale',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
   age revenu 
  10.0 5131.6 
standard revenu : -0.54 -0.43 -0.33 -0.48 -0.25 2.03 
min-max  revenu : 0 0.05 0.08 0.02 0.11 1 
robuste  revenu : -0.83 -0.24 0.24 -0.54 0.63 12.05 
Moyennes apprises : 36 2500 
Nouveau client standardisé : 0.18 20.69 
OUTPUT,
                'code' => <<<'R'
clients <- data.frame(
  age = c(23, 35, 41, 29, 52, 38), # En années.
  revenu = c(1800, 2400, 2900, 2100, 3300, 15000) # En euros ; le dernier est extrême.
)
print(round(sapply(clients, sd), 1)) # Écarts-types bruts (dénominateur n - 1).

standard <- scale(clients, center = TRUE, scale = TRUE) # (x - moyenne) / écart-type
min_max <- sapply(clients, function(x) (x - min(x)) / (max(x) - min(x)))
robuste <- sapply(clients, function(x) (x - median(x)) / IQR(x)) # (x - médiane) / IQR
cat("standard revenu :", round(standard[, "revenu"], 2), "\n")
cat("min-max  revenu :", round(min_max[, "revenu"], 2), "\n")
cat("robuste  revenu :", round(robuste[, "revenu"], 2), "\n")

# Bonne pratique : apprendre l'échelle sur l'entraînement seulement.
entrainement <- scale(clients[1:5, ])
moyennes <- attr(entrainement, "scaled:center")
ecarts <- attr(entrainement, "scaled:scale")
cat("Moyennes apprises :", round(moyennes, 1), "\n")
nouveau <- scale(clients[6, ], center = moyennes, scale = ecarts)
cat("Nouveau client standardisé :", round(nouveau, 2), "\n")
R,
                'explanations' => [
                    ['title' => 'Créer les données', 'explanation' => 'Le même tableau qu’en Python ; sd calcule l’écart-type avec le dénominateur n − 1.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Trois mises à l’échelle', 'explanation' => 'scale standardise chaque colonne. Les formules min-max et robuste sont écrites directement et appliquées colonne par colonne avec sapply.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Apprendre sur l’entraînement seulement', 'explanation' => 'scale stocke les moyennes et écarts-types dans les attributs scaled:center et scaled:scale. On les réutilise pour transformer le nouveau client sans recalculer.', 'line_start' => 14, 'line_end' => 20],
                ],
                'parameters' => [
                    ['name' => 'center', 'role' => 'Valeur soustraite : TRUE pour la moyenne, ou un vecteur de valeurs.', 'effect_if_increased' => 'Fournir les moyennes de l’entraînement applique la même transformation aux nouvelles données.', 'starting_value' => 'TRUE à l’entraînement'],
                    ['name' => 'scale', 'role' => 'Diviseur : TRUE pour l’écart-type, ou un vecteur de valeurs.', 'effect_if_increased' => 'FALSE se contente de centrer les variables.', 'starting_value' => 'TRUE à l’entraînement'],
                    ['name' => 'IQR', 'role' => 'Écart interquartile utilisé par la mise à l’échelle robuste.', 'effect_if_increased' => 'Moins sensible aux extrêmes que l’écart-type.', 'starting_value' => 'Pour les variables avec valeurs extrêmes'],
                    ['name' => 'attr', 'role' => 'Lit les paramètres enregistrés par scale.', 'effect_if_increased' => 'Indispensable pour transformer de nouvelles données de la même façon.', 'starting_value' => '"scaled:center" et "scaled:scale"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'transformations-variables',
        'title' => 'Transformations de variables : log, Box-Cox, Yeo-Johnson',
        'level' => 'intermediaire',
        'summary' => 'Réduire l’asymétrie d’une variable quantitative avec une transformation logarithmique, de Box-Cox ou de Yeo-Johnson.',
        'principle' => 'Beaucoup de variables réelles sont asymétriques : de nombreuses petites valeurs et quelques très grandes (revenus, durées, prix). Une transformation change la forme de la distribution pour la rendre plus symétrique, ce qui aide les méthodes qui supposent des résidus normaux ou sont sensibles aux extrêmes. Le logarithme est la plus simple : il resserre les grandes valeurs, mais exige des valeurs strictement positives. La transformation de Box-Cox généralise le logarithme avec un paramètre lambda (λ) estimé sur les données : λ = 1 ne change presque rien, λ = 0 correspond au logarithme, λ négatif resserre encore plus fort. Elle exige aussi des valeurs strictement positives. La transformation de Yeo-Johnson suit la même idée mais accepte les zéros et les valeurs négatives. L’asymétrie (skewness) mesure le résultat : 0 pour une distribution symétrique.',
        'when_to_use' => [
            'Une variable quantitative est fortement asymétrique à droite (asymétrie supérieure à 1 environ).',
            'Les résidus d’une régression linéaire sont asymétriques ou leur dispersion augmente avec la valeur prédite.',
            'Avant une méthode sensible aux extrêmes, pour éviter que quelques grandes valeurs dominent.',
        ],
        'when_to_avoid' => [
            'La variable contient des zéros ou des valeurs négatives et vous voulez un log ou un Box-Cox : utilisez Yeo-Johnson ou une autre approche.',
            'Vous devez interpréter les résultats dans l’unité d’origine et ne pouvez pas revenir en arrière proprement.',
            'Le modèle est à base d’arbres : une transformation monotone ne change pas ses découpages.',
        ],
        'result_reading' => 'Les durées sont très asymétriques : asymétrie de 1,913 dans les deux langages. Le logarithme la fait tomber à 0,496. Box-Cox estime λ = -0,297, un resserrement encore plus fort que le log, et ramène l’asymétrie à 0,07, presque symétrique. La variable « variation » contient des zéros et des négatifs, donc ni log ni Box-Cox ne sont possibles : Yeo-Johnson estime λ = 0,625 et réduit l’asymétrie de 1,938 à 0,095. Les lambdas estimés par SciPy, scikit-learn et car sont identiques, car tous maximisent la même vraisemblance. En Python, inverse_transform retrouve les valeurs d’origine (-8, -3, -1) : la transformation est réversible.',
        'report_sentence' => 'La variable [durée], fortement asymétrique (asymétrie = [1,91]), a été transformée par Box-Cox (λ = [-0,30]), ce qui ramène l’asymétrie à [0,07] ; la variable [variation], qui contient des valeurs négatives, a reçu une transformation de Yeo-Johnson (λ = [0,63]).',
        'common_errors' => [
            'Appliquer un logarithme à une variable contenant des zéros, ou ajouter + 1 sans réfléchir à l’effet de cette constante.',
            'Estimer lambda sur tout le jeu de données au lieu du seul jeu d’entraînement.',
            'Interpréter un coefficient de régression comme s’il était dans l’unité d’origine alors que la variable est transformée.',
            'Transformer la variable cible puis comparer les erreurs de prédiction sans revenir à l’échelle initiale.',
            'Croire qu’une transformation garantit la normalité : vérifiez toujours le résultat.',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-preparation', 'etape-preparer', 'outil-scipy', 'outil-scikit-learn', 'outil-car'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['NumPy', 'SciPy', 'scikit-learn'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'scikit-learn 1.9.0'],
                'sample_output' => <<<'OUTPUT'
Asymétrie brute : 1.913
Asymétrie après log : 0.496
Box-Cox : lambda = -0.297 | asymétrie = 0.07
Yeo-Johnson : lambda = [0.625] | asymétrie avant / après = 1.938 / 0.095
Retour à l'échelle d'origine : [-8.0, -3.0, -1.0]
OUTPUT,
                'code' => <<<'PY'
import numpy as np
from scipy import stats
from sklearn.preprocessing import PowerTransformer

# Durées de visite (minutes) : beaucoup de petites valeurs, quelques très grandes.
duree = np.array([12, 15, 18, 20, 22, 25, 27, 30, 33, 36,
                  40, 45, 52, 60, 70, 85, 100, 130, 180, 260], dtype=float)
variation = np.array([-8, -3, -1, 0, 0, 1, 2, 2, 3, 4,
                      5, 6, 8, 10, 13, 17, 22, 30, 45, 70], dtype=float)  # Contient des négatifs.

print("Asymétrie brute :", round(stats.skew(duree), 3))
print("Asymétrie après log :", round(stats.skew(np.log(duree)), 3))

duree_bc, lambda_bc = stats.boxcox(duree)  # Valeurs strictement positives seulement.
print("Box-Cox : lambda =", round(lambda_bc, 3), "| asymétrie =", round(stats.skew(duree_bc), 3))

yj = PowerTransformer(method="yeo-johnson", standardize=True)  # Accepte zéros et négatifs.
variation_yj = yj.fit_transform(variation.reshape(-1, 1)).ravel()
print("Yeo-Johnson : lambda =", yj.lambdas_.round(3).tolist(),
      "| asymétrie avant / après =", round(stats.skew(variation), 3), "/", round(stats.skew(variation_yj), 3))
print("Retour à l'échelle d'origine :", yj.inverse_transform(variation_yj[:3].reshape(-1, 1)).ravel().round(1).tolist())
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'SciPy fournit boxcox et la mesure d’asymétrie skew ; PowerTransformer de scikit-learn applique Yeo-Johnson et s’intègre dans un pipeline.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Deux variables asymétriques', 'explanation' => 'duree est strictement positive ; variation contient des zéros et des négatifs, ce qui interdit le log et Box-Cox.', 'line_start' => 5, 'line_end' => 9],
                    ['title' => 'Mesurer, puis appliquer le log', 'explanation' => 'stats.skew calcule l’asymétrie ; np.log resserre les grandes valeurs.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Box-Cox', 'explanation' => 'Sans lambda imposé, stats.boxcox estime le meilleur λ par maximum de vraisemblance et renvoie les valeurs transformées et ce λ.', 'line_start' => 14, 'line_end' => 15],
                    ['title' => 'Yeo-Johnson et retour en arrière', 'explanation' => 'PowerTransformer estime λ avec fit_transform et standardise le résultat ; lambdas_ contient le λ estimé. reshape(-1, 1) met les valeurs en colonne, format attendu. inverse_transform retrouve les valeurs d’origine.', 'line_start' => 17, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Transformation de PowerTransformer : "yeo-johnson" ou "box-cox".', 'effect_if_increased' => '"box-cox" exige des valeurs strictement positives ; "yeo-johnson" accepte toutes les valeurs.', 'starting_value' => '"yeo-johnson"'],
                    ['name' => 'standardize', 'role' => 'Standardise le résultat (moyenne 0, écart-type 1) après la transformation.', 'effect_if_increased' => 'False garde l’échelle transformée brute ; l’asymétrie ne change pas.', 'starting_value' => 'True'],
                    ['name' => 'lmbda', 'role' => 'Valeur de λ imposée à stats.boxcox ; absent, λ est estimé.', 'effect_if_increased' => 'Imposer λ = 0 revient au logarithme ; λ = 1 décale seulement les valeurs.', 'starting_value' => 'Non fourni (estimation automatique)'],
                    ['name' => 'reshape(-1, 1)', 'role' => 'Transforme un vecteur en tableau d’une seule colonne.', 'effect_if_increased' => 'scikit-learn attend toujours un tableau à deux dimensions.', 'starting_value' => '(-1, 1)'],
                ],
            ],
            [
                'slug' => 'r-car',
                'language' => 'r',
                'libraries' => ['car'],
                'target_versions' => ['R 4.5.2', 'car 3.1.3'],
                'tested_versions' => ['R 4.5.2', 'car 3.1.3'],
                'sample_output' => <<<'OUTPUT'
Asymétrie brute : 1.913 
Asymétrie après log : 0.496 
Box-Cox : lambda = -0.297 | asymétrie = 0.07 
Yeo-Johnson : lambda = 0.625 | asymétrie avant / après = 1.938 / 0.095 
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages(library(car))
# Durées de visite (minutes) : beaucoup de petites valeurs, quelques très grandes.
duree <- c(12, 15, 18, 20, 22, 25, 27, 30, 33, 36, 40, 45, 52, 60, 70, 85, 100, 130, 180, 260)
variation <- c(-8, -3, -1, 0, 0, 1, 2, 2, 3, 4, 5, 6, 8, 10, 13, 17, 22, 30, 45, 70) # Négatifs.

asymetrie <- function(x) mean((x - mean(x))^3) / mean((x - mean(x))^2)^1.5
cat("Asymétrie brute :", round(asymetrie(duree), 3), "\n")
cat("Asymétrie après log :", round(asymetrie(log(duree)), 3), "\n")

bc <- powerTransform(duree, family = "bcPower") # Estimation de lambda par vraisemblance.
lambda_bc <- unname(bc$lambda)
duree_bc <- bcPower(duree, lambda_bc)
cat("Box-Cox : lambda =", round(lambda_bc, 3), "| asymétrie =", round(asymetrie(duree_bc), 3), "\n")

yj <- powerTransform(variation, family = "yjPower") # Accepte zéros et négatifs.
lambda_yj <- unname(yj$lambda)
variation_yj <- yjPower(variation, lambda_yj)
cat("Yeo-Johnson : lambda =", round(lambda_yj, 3), "| asymétrie avant / après =",
    round(asymetrie(variation), 3), "/", round(asymetrie(variation_yj), 3), "\n")
R,
                'explanations' => [
                    ['title' => 'Charger car et les données', 'explanation' => 'car fournit powerTransform pour estimer λ et les fonctions bcPower et yjPower pour appliquer les transformations. Les deux vecteurs sont ceux de la variante Python.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Mesurer l’asymétrie', 'explanation' => 'La fonction asymetrie calcule le coefficient d’asymétrie avec la même formule que SciPy ; on l’applique avant et après le log.', 'line_start' => 6, 'line_end' => 8],
                    ['title' => 'Box-Cox', 'explanation' => 'powerTransform estime λ par maximum de vraisemblance ; unname retire le nom de la valeur. bcPower applique ensuite la transformation.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Yeo-Johnson', 'explanation' => 'Même démarche avec family = "yjPower", qui accepte les zéros et les négatifs.', 'line_start' => 15, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => 'family', 'role' => 'Famille de transformation estimée : "bcPower" (Box-Cox) ou "yjPower" (Yeo-Johnson).', 'effect_if_increased' => '"bcPower" refuse les valeurs nulles ou négatives ; "bcnPower" est une autre variante qui les tolère.', 'starting_value' => '"bcPower" si les valeurs sont positives'],
                    ['name' => 'lambda', 'role' => 'Puissance appliquée par bcPower ou yjPower.', 'effect_if_increased' => 'Plus λ est petit, plus les grandes valeurs sont resserrées ; λ = 0 correspond au log pour Box-Cox.', 'starting_value' => 'La valeur estimée par powerTransform'],
                    ['name' => 'asymetrie', 'role' => 'Coefficient d’asymétrie calculé à la main.', 'effect_if_increased' => 'Positif : queue à droite ; proche de 0 : distribution symétrique.', 'starting_value' => 'Objectif : proche de 0'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['premier-contact-dataset', 'typologie-variables', 'suivante'],
    ['premier-contact-dataset', 'valeurs-manquantes-diagnostic', 'suivante'],
    ['premier-contact-dataset', 'indicateurs-position-dispersion', 'suivante'],
    ['typologie-variables', 'premier-contact-dataset', 'precedente'],
    ['typologie-variables', 'encodage-variables-qualitatives', 'suivante'],
    ['typologie-variables', 'tableaux-croises', 'suivante'],
    ['valeurs-manquantes-diagnostic', 'premier-contact-dataset', 'precedente'],
    ['valeurs-manquantes-diagnostic', 'valeurs-manquantes-traitement', 'suivante'],
    ['valeurs-manquantes-traitement', 'valeurs-manquantes-diagnostic', 'precedente'],
    ['valeurs-manquantes-traitement', 'doublons-incoherences', 'suivante'],
    ['valeurs-manquantes-traitement', 'pipelines-preparation', 'suivante'],
    ['doublons-incoherences', 'premier-contact-dataset', 'precedente'],
    ['doublons-incoherences', 'valeurs-aberrantes', 'suivante'],
    ['valeurs-aberrantes', 'doublons-incoherences', 'precedente'],
    ['valeurs-aberrantes', 'transformations-variables', 'suivante'],
    ['valeurs-aberrantes', 'mise-a-echelle', 'suivante'],
    ['encodage-variables-qualitatives', 'typologie-variables', 'precedente'],
    ['encodage-variables-qualitatives', 'mise-a-echelle', 'suivante'],
    ['encodage-variables-qualitatives', 'feature-engineering', 'suivante'],
    ['mise-a-echelle', 'encodage-variables-qualitatives', 'precedente'],
    ['mise-a-echelle', 'transformations-variables', 'alternative'],
    ['mise-a-echelle', 'pipelines-preparation', 'suivante'],
    ['mise-a-echelle', 'k-means', 'suivante'],
    ['mise-a-echelle', 'acp', 'suivante'],
    ['transformations-variables', 'forme-distribution', 'precedente'],
    ['transformations-variables', 'valeurs-aberrantes', 'precedente'],
    ['transformations-variables', 'mise-a-echelle', 'alternative'],
    ['transformations-variables', 'diagnostic-regression', 'suivante'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
