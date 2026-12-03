<?php

// Lot 05 : données et langages (Python, R), neuf fiches.

$partie = 'Partie 2 : Langages Python, R et SQL';

$fiches = [
    [
        'slug' => 'charger-csv',
        'title' => 'Charger un fichier CSV',
        'level' => 'debutant',
        'summary' => 'Lire un fichier CSV français (séparateur point-virgule, décimale virgule, accents) avec pandas ou readr, puis vérifier dimensions, types, manquants et dates.',
        'principle' => 'Un fichier CSV (Comma-Separated Values, valeurs séparées par des virgules) est un simple fichier texte : une ligne par observation, des valeurs séparées par un caractère. En France, ce séparateur est souvent le point-virgule, car la virgule sert déjà de séparateur décimal (3,43). Les fonctions de lecture supposent par défaut le format anglo-saxon : virgule entre les colonnes, point pour les décimales. Si vous ne leur dites rien, tout le contenu atterrit dans une seule colonne, ou les nombres sont lus comme du texte. Il faut donc préciser trois réglages : le séparateur, le symbole décimal et l’encodage (UTF-8 pour lire correctement les accents). Une fois le fichier lu, on vérifie toujours le résultat : nombre de lignes et de colonnes, type de chaque colonne, valeurs manquantes, et conversion des dates, qui arrivent sous forme de texte.',
        'when_to_use' => [
            'Au tout début d’un projet, dès que vos données arrivent sous forme de fichier .csv ou .txt.',
            'Quand un fichier vient d’un tableur ou d’un logiciel configuré en français (export Excel, logiciel de caisse, open data).',
            'Chaque fois que vous recevez une nouvelle version du fichier : relancer la lecture et les contrôles permet de repérer un changement de format.',
        ],
        'when_to_avoid' => [
            'Le fichier est au format Excel (.xlsx) : il faut une fonction dédiée (read_excel, read_xlsx) ou un export préalable en CSV.',
            'Les données sont très volumineuses (plusieurs gigaoctets) : préférez une lecture par morceaux ou un format binaire comme Parquet.',
            'Les données sont dans une base de données : interrogez-la directement en SQL plutôt que de passer par un export CSV.',
        ],
        'result_reading' => 'La lecture par défaut donne un tableau de 180 lignes et 1 seule colonne, dont le nom est toute la ligne d’en-tête « date;magasin;categorie;… » : c’est le signe immédiat d’un mauvais séparateur. Avec les bons réglages, on obtient 180 lignes et 6 colonnes, et les prix s’affichent correctement (3.43, 2.30). Les types confirment la lecture : quantite, prix_unitaire et chiffre_affaires sont numériques (float64 en Python, numeric en R) ; la date, le magasin et la catégorie sont du texte (str ou character). En Python, quantite apparaît en float64 alors qu’elle ne contient que des entiers : c’est parce qu’elle contient des valeurs manquantes, que pandas représente par NaN, une valeur décimale. On compte 3 quantités et 3 prix manquants, soit 6 au total. Après conversion, la date devient un vrai type date (datetime64 en Python, Date en R) et couvre la période du 6 janvier au 19 mai 2025. En R de base, read.csv2 lit directement le fichier en 180 lignes et 6 colonnes.',
        'report_sentence' => null,
        'common_errors' => [
            'Ne pas vérifier les dimensions après la lecture : un tableau à une seule colonne passe inaperçu jusqu’au premier calcul qui échoue.',
            'Oublier le séparateur décimal : « 3,43 » est alors lu comme du texte, ou coupé en deux colonnes « 3 » et « 43 ».',
            'Lire un fichier UTF-8 avec un autre encodage (latin-1, Windows-1252) : les accents deviennent des caractères bizarres comme « Ã© ».',
            'Laisser la date sous forme de texte : le tri se fait alors par ordre alphabétique (« 13/01 » avant « 20/12 » de l’année précédente) et aucun calcul de durée n’est possible.',
            'Écrire un chemin absolu propre à votre ordinateur (C:/Users/…) : le script ne fonctionnera plus ailleurs. Placez le fichier à côté du script ou dans un dossier de données du projet.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-charger', 'outil-pandas', 'outil-readr', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
Lecture par défaut : (180, 1)
Nom de l'unique colonne : date;magasin;categorie;quantite;prix_unitaire;chiffre_affaires
Bonne lecture : (180, 6)
         date magasin categorie  quantite  prix_unitaire  chiffre_affaires
0  06/01/2025    Lyon  Épicerie      45.0           3.43            154.35
1  06/01/2025    Lyon  Boissons      44.0           2.30            101.20
2  06/01/2025    Lyon   Hygiène      45.0           4.44            199.80
date                    str
magasin                 str
categorie               str
quantite            float64
prix_unitaire       float64
chiffre_affaires    float64
dtype: object
date                0
magasin             0
categorie           0
quantite            3
prix_unitaire       3
chiffre_affaires    0
dtype: int64
Type de la date : datetime64[us]
Période : 2025-01-06 au 2025-05-19
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

# Erreur classique : les réglages par défaut attendent une virgule comme séparateur.
brut = pd.read_csv("ventes_magasins.csv")
print("Lecture par défaut :", brut.shape)
print("Nom de l'unique colonne :", brut.columns[0])

# Bonne lecture : séparateur ;, décimale virgule, encodage UTF-8.
ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")
print("Bonne lecture :", ventes.shape)
print(ventes.head(3))
print(ventes.dtypes)

# Valeurs manquantes par colonne.
print(ventes.isna().sum())

# La date est lue comme du texte : on la convertit.
ventes["date"] = pd.to_datetime(ventes["date"], format="%d/%m/%Y")
print("Type de la date :", ventes["date"].dtype)
print("Période :", ventes["date"].min().date(), "au", ventes["date"].max().date())
PY,
                'explanations' => [
                    ['title' => 'Importer pandas', 'explanation' => 'pandas est la librairie de référence pour manipuler des tableaux de données en Python. On l’importe sous le nom court pd, une convention partagée par presque tous les programmes.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Reproduire l’erreur classique', 'explanation' => 'read_csv sans réglage suppose une virgule entre les colonnes. Le fichier utilise des points-virgules : pandas ne trouve aucun séparateur dans l’en-tête et range tout dans une seule colonne. shape affiche (lignes, colonnes) et columns[0] montre le nom de cette colonne unique.', 'line_start' => 3, 'line_end' => 6],
                    ['title' => 'Lire correctement le fichier', 'explanation' => 'sep=";" indique le séparateur de colonnes, decimal="," le symbole décimal français et encoding="utf-8" l’encodage des caractères accentués. head(3) montre les trois premières lignes et dtypes le type de chaque colonne.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Compter les valeurs manquantes', 'explanation' => 'isna() renvoie True pour chaque case vide et sum() compte ces True colonne par colonne. Les cases vides du fichier (deux points-virgules qui se suivent) deviennent des NaN.', 'line_start' => 14, 'line_end' => 15],
                    ['title' => 'Convertir la date', 'explanation' => 'pd.to_datetime transforme le texte en vraie date. format="%d/%m/%Y" décrit l’ordre jour/mois/année : sans lui, pandas pourrait confondre le 06/01 (6 janvier) avec le 1er juin. min() et max() donnent alors la période couverte.', 'line_start' => 17, 'line_end' => 20],
                ],
                'parameters' => [
                    ['name' => 'sep', 'role' => 'Caractère qui sépare les colonnes dans le fichier.', 'effect_if_increased' => 'Un mauvais choix donne une seule colonne ou des colonnes coupées au mauvais endroit ; sep=None demande à pandas de le deviner, avec un risque d’erreur.', 'starting_value' => '";" pour un fichier français, "," sinon'],
                    ['name' => 'decimal', 'role' => 'Symbole qui sépare la partie entière de la partie décimale.', 'effect_if_increased' => 'Sans decimal=",", les nombres comme 3,43 restent du texte et ne se calculent pas.', 'starting_value' => '"," pour un fichier français'],
                    ['name' => 'encoding', 'role' => 'Manière dont les caractères sont codés dans le fichier.', 'effect_if_increased' => '"latin-1" ou "cp1252" conviennent aux vieux exports Windows ; un mauvais encodage abîme les accents ou provoque une erreur de lecture.', 'starting_value' => '"utf-8"'],
                    ['name' => 'format', 'role' => 'Modèle de la date dans le texte : %d jour, %m mois, %Y année sur quatre chiffres.', 'effect_if_increased' => 'Un format qui ne correspond pas déclenche une erreur, ce qui est préférable à une conversion silencieusement fausse.', 'starting_value' => '"%d/%m/%Y"'],
                ],
            ],
            [
                'slug' => 'r-readr',
                'language' => 'r',
                'libraries' => ['readr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6'],
                'sample_output' => <<<'OUTPUT'
Lecture par défaut : 180 1
Nom de l'unique colonne : date;magasin;categorie;quantite;prix_unitaire;chiffre_affaires
Bonne lecture : 180 6
        date magasin categorie quantite prix_unitaire chiffre_affaires
1 06/01/2025    Lyon  Épicerie       45          3.43           154.35
2 06/01/2025    Lyon  Boissons       44          2.30           101.20
3 06/01/2025    Lyon   Hygiène       45          4.44           199.80
            date          magasin        categorie         quantite
     "character"      "character"      "character"        "numeric"
   prix_unitaire chiffre_affaires
       "numeric"        "numeric"
            date          magasin        categorie         quantite
               0                0                0                3
   prix_unitaire chiffre_affaires
               3                0
Classe de la date : Date
Période : 2025-01-06 au 2025-05-19
read.csv2 : 180 6
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages(library(readr))

# Erreur classique : read_csv attend une virgule comme séparateur.
brut <- suppressWarnings(read_csv("ventes_magasins.csv", show_col_types = FALSE))
cat("Lecture par défaut :", dim(brut), "\n")
cat("Nom de l'unique colonne :", names(brut)[1], "\n")

# Bonne lecture : séparateur ;, décimale virgule, encodage UTF-8.
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ",", encoding = "UTF-8"),
                     show_col_types = FALSE)
cat("Bonne lecture :", dim(ventes), "\n")
print(as.data.frame(head(ventes, 3)))
print(sapply(ventes, class))

# Valeurs manquantes par colonne.
print(colSums(is.na(ventes)))

# La date est lue comme du texte : on la convertit.
ventes$date <- as.Date(ventes$date, format = "%d/%m/%Y")
cat("Classe de la date :", class(ventes$date), "\n")
cat("Période :", format(min(ventes$date)), "au", format(max(ventes$date)), "\n")

# En R de base, read.csv2 applique directement les réglages français.
base <- read.csv2("ventes_magasins.csv", encoding = "UTF-8")
cat("read.csv2 :", dim(base), "\n")
R,
                'explanations' => [
                    ['title' => 'Charger readr', 'explanation' => 'readr (famille tidyverse) lit les fichiers texte rapidement et signale les problèmes de lecture. suppressPackageStartupMessages masque les messages affichés au chargement.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Reproduire l’erreur classique', 'explanation' => 'read_csv attend des virgules entre les colonnes : le fichier est lu en une seule colonne. readr émet aussi un avertissement (des virgules décimales créent des morceaux en trop) ; on le masque ici avec suppressWarnings uniquement pour garder la sortie lisible. Dans votre travail, lisez toujours ces avertissements.', 'line_start' => 3, 'line_end' => 6],
                    ['title' => 'Lire correctement le fichier', 'explanation' => 'read_delim accepte n’importe quel séparateur grâce à delim = ";". locale regroupe les conventions régionales : decimal_mark = "," pour les décimales, encoding = "UTF-8" pour les accents. show_col_types = FALSE évite l’affichage du résumé des types.', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Vérifier le contenu et les types', 'explanation' => 'as.data.frame donne un affichage classique des trois premières lignes ; sapply(ventes, class) applique class à chaque colonne.', 'line_start' => 13, 'line_end' => 14],
                    ['title' => 'Compter les manquants et convertir la date', 'explanation' => 'is.na repère les cases vides et colSums les compte par colonne. as.Date avec format = "%d/%m/%Y" transforme le texte en date ; format() affiche ensuite la date au format international AAAA-MM-JJ.', 'line_start' => 16, 'line_end' => 22],
                    ['title' => 'L’alternative de R de base', 'explanation' => 'read.csv2 est la variante française de read.csv : séparateur point-virgule et décimale virgule sont déjà réglés. Elle suffit pour un fichier simple, sans charger de package.', 'line_start' => 24, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'delim', 'role' => 'Caractère qui sépare les colonnes.', 'effect_if_increased' => 'Avec un mauvais séparateur, tout tient dans une seule colonne ; "\t" lit un fichier séparé par des tabulations.', 'starting_value' => '";" pour un fichier français'],
                    ['name' => 'decimal_mark', 'role' => 'Symbole décimal, réglé dans locale().', 'effect_if_increased' => 'Sans lui, 3,43 n’est pas reconnu comme un nombre et la colonne reste du texte.', 'starting_value' => '","'],
                    ['name' => 'encoding', 'role' => 'Encodage des caractères du fichier, réglé dans locale().', 'effect_if_increased' => '"latin1" pour un ancien export Windows ; un mauvais choix abîme les accents.', 'starting_value' => '"UTF-8"'],
                    ['name' => 'show_col_types', 'role' => 'Affiche ou non le résumé des types devinés par readr.', 'effect_if_increased' => 'TRUE (par défaut) affiche un bloc de texte utile en exploration, mais bruyant dans un script.', 'starting_value' => 'FALSE dans un script'],
                    ['name' => 'format (as.Date)', 'role' => 'Modèle de la date : %d jour, %m mois, %Y année.', 'effect_if_increased' => 'Un format qui ne correspond pas renvoie NA : vérifiez qu’aucune date n’est manquante après conversion.', 'starting_value' => '"%d/%m/%Y"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'bases-python-r',
        'title' => 'Les bases de Python et de R : types, listes, vecteurs et boucles',
        'level' => 'debutant',
        'summary' => 'Connaître les types de base, les listes et dictionnaires de Python, les vecteurs, listes et facteurs de R, l’indexation (0 contre 1) et les boucles avec conditions.',
        'principle' => 'Python et R manipulent les mêmes briques : des nombres entiers et décimaux, du texte (chaîne de caractères) et des booléens (vrai ou faux). Pour ranger plusieurs valeurs, Python utilise la liste, une suite ordonnée, et le dictionnaire, qui associe une valeur à un nom appelé clé. R utilise le vecteur, une suite de valeurs de même type, la liste, qui peut mélanger les types et nommer ses éléments, et le facteur, prévu pour les variables qualitatives. La différence la plus piégeuse est l’indexation : Python numérote à partir de 0, R à partir de 1. Autre différence importante : en R, les opérations s’appliquent à chaque élément d’un vecteur, alors qu’une liste Python multipliée par 2 est simplement répétée. Enfin, les deux langages répètent une action avec une boucle for et choisissent entre plusieurs actions avec if, elif (Python) ou else if (R), et else.',
        'when_to_use' => [
            'Vous débutez en Python ou en R et voulez comprendre le code des autres fiches.',
            'Vous connaissez déjà l’un des deux langages et cherchez l’équivalent dans l’autre.',
            'Vous devez écrire un petit traitement qui n’existe pas tout fait dans une librairie.',
        ],
        'when_to_avoid' => [
            'Vous traitez un tableau de données : utilisez directement pandas ou dplyr, plus rapides et plus lisibles qu’une boucle sur les lignes.',
            'Vous faites un calcul sur un grand vecteur numérique : une opération vectorisée (NumPy, R) remplace avantageusement la boucle.',
            'Vous cherchez à retenir toute la syntaxe d’un coup : partez de ces exemples et consultez la documentation au fil de vos besoins.',
        ],
        'result_reading' => 'La première ligne affiche les types : int, float, str et bool en Python ; integer, numeric, character et logical en R. Les deux langages trouvent le même premier élément (45) et le même dernier (32), mais avec des indices différents : quantites[0] et quantites[-1] en Python, quantites[1] et quantites[length(quantites)] en R. Après l’ajout de 36, la longueur vaut 5. La multiplication par 2 montre la différence la plus importante : Python répète la liste (dix éléments), R double chaque valeur (90 88 58 64 72). Le comptage des catégories donne 2 Boissons, 1 Épicerie et 1 Hygiène, avec un dictionnaire en Python et un facteur en R. Enfin, la boucle classe chaque quantité : 45 et 44 sont de grosses ventes, 32 et 36 des ventes moyennes et 29 une petite vente.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier que Python commence à 0 : quantites[1] renvoie le deuxième élément en Python, mais le premier en R.',
            'Multiplier une liste Python en croyant multiplier ses valeurs : [1, 2] * 2 donne [1, 2, 1, 2]. Utilisez un tableau NumPy ou une compréhension de liste.',
            'Mal indenter le code Python : l’indentation (les espaces en début de ligne) délimite les blocs de la boucle et de la condition.',
            'Mélanger les types dans un vecteur R : c(1, "a") transforme silencieusement le nombre en texte.',
            'Écrire = au lieu de == dans une condition : = affecte une valeur, == compare deux valeurs.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-base',
                'language' => 'python',
                'libraries' => ['Python de base'],
                'target_versions' => ['Python 3.13.5'],
                'tested_versions' => ['Python 3.13.5'],
                'sample_output' => <<<'OUTPUT'
int float str bool
Premier : 45 | dernier : 32 | deux premiers : [45, 44]
Longueur : 5
Liste * 2 : [45, 44, 29, 32, 36, 45, 44, 29, 32, 36]
Surface : 850
{'Boissons': 2, 'Hygiène': 1, 'Épicerie': 1}
45 : grosse vente
44 : grosse vente
29 : petite vente
32 : vente moyenne
36 : vente moyenne
OUTPUT,
                'code' => <<<'PY'
# Types de base : entier, décimal, texte, booléen.
quantite = 45
prix = 3.43
magasin = "Lyon"
promo = True
print(type(quantite).__name__, type(prix).__name__, type(magasin).__name__, type(promo).__name__)

# Liste : suite ordonnée de valeurs. Le premier élément a l'indice 0.
quantites = [45, 44, 29, 32]
print("Premier :", quantites[0], "| dernier :", quantites[-1], "| deux premiers :", quantites[0:2])
quantites.append(36)
print("Longueur :", len(quantites))
print("Liste * 2 :", quantites * 2)  # Piège : la liste est répétée, pas multipliée.

# Dictionnaire : des valeurs repérées par un nom (une clé).
fiche_magasin = {"ville": "Lyon", "surface": 850, "dimanche": False}
print("Surface :", fiche_magasin["surface"])

# Catégories : Python n'a pas de facteur, on compte avec un dictionnaire.
categories = ["Boissons", "Hygiène", "Boissons", "Épicerie"]
comptes = {}
for c in categories:
    comptes[c] = comptes.get(c, 0) + 1
print(comptes)

# Boucle et conditions.
for q in quantites:
    if q >= 40:
        print(q, ": grosse vente")
    elif q >= 30:
        print(q, ": vente moyenne")
    else:
        print(q, ": petite vente")
PY,
                'explanations' => [
                    ['title' => 'Les types de base', 'explanation' => 'Python devine le type à partir de la valeur : 45 est un entier (int), 3.43 un décimal (float, avec un point), "Lyon" un texte (str) et True un booléen (bool). type(x).__name__ affiche le nom du type.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'La liste et son indexation', 'explanation' => 'Une liste s’écrit entre crochets. quantites[0] est le premier élément, quantites[-1] le dernier, et quantites[0:2] prend les indices 0 et 1 (la borne de fin est exclue). append ajoute un élément à la fin, len donne la longueur. La multiplication par 2 répète la liste : c’est un piège classique.', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Le dictionnaire', 'explanation' => 'Un dictionnaire s’écrit entre accolades, avec des paires clé : valeur. On lit une valeur par sa clé, fiche_magasin["surface"], et non par une position.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Compter des catégories', 'explanation' => 'Python de base n’a pas de type facteur. On parcourt la liste et on incrémente un compteur par catégorie ; get(c, 0) renvoie 0 quand la catégorie n’a pas encore été vue. En pratique, pandas fait ce travail avec value_counts.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Boucle et conditions', 'explanation' => 'for q in quantites parcourt chaque valeur. if teste une première condition, elif (sinon si) une deuxième, else couvre tous les autres cas. Les deux-points et l’indentation de quatre espaces délimitent chaque bloc.', 'line_start' => 26, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'Indice [i]', 'role' => 'Position d’un élément dans la liste, en partant de 0.', 'effect_if_increased' => 'Un indice égal ou supérieur à la longueur provoque une IndexError ; un indice négatif part de la fin.', 'starting_value' => '0 pour le premier élément'],
                    ['name' => 'Tranche [début:fin]', 'role' => 'Extrait une partie de la liste, de début inclus à fin exclue.', 'effect_if_increased' => 'Augmenter fin prend plus d’éléments ; une fin au-delà de la longueur ne provoque pas d’erreur.', 'starting_value' => '[0:2] pour les deux premiers'],
                    ['name' => 'get(cle, defaut)', 'role' => 'Lit une valeur du dictionnaire, ou renvoie defaut si la clé est absente.', 'effect_if_increased' => 'Sans valeur par défaut, une clé absente avec la notation [cle] provoque une KeyError.', 'starting_value' => '0 pour un compteur'],
                    ['name' => 'Seuils 40 et 30', 'role' => 'Bornes qui séparent grosses, moyennes et petites ventes.', 'effect_if_increased' => 'Relever un seuil fait passer des ventes dans la catégorie inférieure ; l’ordre des tests compte, le premier vrai l’emporte.', 'starting_value' => '40 et 30'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
integer numeric character logical
Premier : 45 | dernier : 32 | deux premiers : 45 44
Longueur : 5
Vecteur * 2 : 90 88 58 64 72
Surface : 850
categories
Boissons Épicerie  Hygiène
       2        1        1
45 : grosse vente
44 : grosse vente
29 : petite vente
32 : vente moyenne
36 : vente moyenne
OUTPUT,
                'code' => <<<'R'
# Types de base : entier, décimal, texte, booléen.
quantite <- 45L
prix <- 3.43
magasin <- "Lyon"
promo <- TRUE
cat(class(quantite), class(prix), class(magasin), class(promo), "\n")

# Vecteur : suite de valeurs de même type. Le premier élément a l'indice 1.
quantites <- c(45, 44, 29, 32)
cat("Premier :", quantites[1], "| dernier :", quantites[length(quantites)],
    "| deux premiers :", quantites[1:2], "\n")
quantites <- c(quantites, 36)
cat("Longueur :", length(quantites), "\n")
cat("Vecteur * 2 :", quantites * 2, "\n") # Chaque élément est multiplié.

# Liste : des éléments de types différents, repérés par un nom.
fiche_magasin <- list(ville = "Lyon", surface = 850, dimanche = FALSE)
cat("Surface :", fiche_magasin$surface, "\n")

# Facteur : variable qualitative avec ses modalités (niveaux).
categories <- factor(c("Boissons", "Hygiène", "Boissons", "Épicerie"),
                     levels = c("Boissons", "Épicerie", "Hygiène"))
print(table(categories))

# Boucle et conditions.
for (q in quantites) {
  if (q >= 40) {
    cat(q, ": grosse vente\n")
  } else if (q >= 30) {
    cat(q, ": vente moyenne\n")
  } else {
    cat(q, ": petite vente\n")
  }
}
R,
                'explanations' => [
                    ['title' => 'Les types de base', 'explanation' => 'En R, on affecte une valeur avec <-. Le suffixe L crée un entier (integer) ; sans lui, 45 serait un décimal (numeric). Le texte est de classe character, TRUE et FALSE sont de classe logical. class() donne la classe d’un objet.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Le vecteur et son indexation', 'explanation' => 'c() combine des valeurs en un vecteur. quantites[1] est le premier élément ; il n’y a pas d’indice négatif pour « le dernier » (en R, un indice négatif retire un élément), on utilise length. 1:2 désigne les positions 1 et 2, bornes incluses. c(quantites, 36) ajoute une valeur. quantites * 2 multiplie chaque élément : c’est la vectorisation.', 'line_start' => 8, 'line_end' => 14],
                    ['title' => 'La liste', 'explanation' => 'list() regroupe des éléments de types différents, chacun avec un nom. On lit un élément avec $, comme fiche_magasin$surface. C’est l’équivalent du dictionnaire Python.', 'line_start' => 16, 'line_end' => 18],
                    ['title' => 'Le facteur', 'explanation' => 'factor() déclare une variable qualitative. levels fixe la liste et l’ordre des modalités ; table() compte les observations de chaque modalité, y compris celles qui seraient absentes.', 'line_start' => 20, 'line_end' => 23],
                    ['title' => 'Boucle et conditions', 'explanation' => 'for (q in quantites) parcourt chaque valeur. Les conditions s’écrivent entre parenthèses et les blocs entre accolades ; else if teste une deuxième condition, else couvre le reste. "\n" passe à la ligne dans cat.', 'line_start' => 25, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'Indice [i]', 'role' => 'Position d’un élément dans le vecteur, en partant de 1.', 'effect_if_increased' => 'Un indice au-delà de la longueur renvoie NA sans erreur, ce qui peut cacher un bug ; un indice négatif retire l’élément.', 'starting_value' => '1 pour le premier élément'],
                    ['name' => 'Séquence a:b', 'role' => 'Crée la suite des entiers de a à b, bornes incluses.', 'effect_if_increased' => 'quantites[1:3] prend trois éléments ; attention, 1:length(x) vaut 1:0 pour un vecteur vide, préférez seq_along(x).', 'starting_value' => '1:2 pour les deux premiers'],
                    ['name' => 'levels', 'role' => 'Liste et ordre des modalités du facteur.', 'effect_if_increased' => 'Sans levels, R trie les modalités par ordre alphabétique ; une valeur absente de levels devient NA.', 'starting_value' => 'Toutes les modalités, dans l’ordre voulu'],
                    ['name' => 'Seuils 40 et 30', 'role' => 'Bornes qui séparent grosses, moyennes et petites ventes.', 'effect_if_increased' => 'Relever un seuil fait passer des ventes dans la catégorie inférieure ; le premier test vrai l’emporte.', 'starting_value' => '40 et 30'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'fonctions-r-python',
        'title' => 'Écrire des fonctions et éviter les boucles',
        'level' => 'debutant',
        'summary' => 'Définir une fonction avec des valeurs par défaut, gérer les erreurs (try/except, tryCatch) et remplacer les boucles par des compréhensions, apply ou des calculs vectorisés.',
        'principle' => 'Une fonction regroupe un calcul que l’on veut réutiliser : on lui donne un nom, des arguments (les données d’entrée) et elle renvoie un résultat. Un argument peut avoir une valeur par défaut, utilisée quand on ne le précise pas. Une fonction peut aussi refuser des données absurdes en déclenchant une erreur ; le code appelant peut alors attraper cette erreur pour continuer proprement au lieu de s’arrêter. Pour appliquer une fonction à de nombreuses valeurs, la boucle for fonctionne mais elle est longue à écrire. Python propose la compréhension de liste (list comprehension) et map ; R propose la famille apply : sapply, lapply, mapply. Mieux encore, la vectorisation calcule directement sur un vecteur entier : c’est plus court, plus lisible et beaucoup plus rapide.',
        'when_to_use' => [
            'Vous copiez-collez le même calcul à plusieurs endroits : transformez-le en fonction.',
            'Vous traitez des données imparfaites et voulez qu’une valeur incorrecte ne fasse pas planter tout le script.',
            'Vous écrivez une boucle qui remplit un résultat élément par élément : une version vectorisée ou une compréhension existe souvent.',
        ],
        'when_to_avoid' => [
            'Le calcul n’est utilisé qu’une fois et tient en une ligne : une fonction ajouterait de la complexité inutile.',
            'Vous attrapez toutes les erreurs sans distinction : un vrai bug serait masqué. Attrapez seulement les erreurs attendues.',
            'Chaque étape dépend du résultat de la précédente (simulation, cumul complexe) : une boucle explicite reste alors la solution la plus claire.',
        ],
        'result_reading' => 'La fonction renvoie 154.35 pour 45 articles à 3,43 sans remise. Avec une remise de 10 %, Python affiche 138.91 et R 138.92 : le résultat exact, 138,915, n’est pas représentable exactement en mémoire, et les deux langages arrondissent ce « 5 » final différemment. Retenez que l’arrondi n’est qu’un affichage et qu’il faut comparer des valeurs avec une tolérance. Avec une quantité négative, l’erreur est attrapée et le message « la quantité ne peut pas être négative » s’affiche ; la fonction renvoie alors une valeur manquante (nan en Python, NA en R) au lieu d’arrêter le programme. Les quatre manières de calculer le chiffre d’affaires des quatre ventes donnent les mêmes valeurs : 154.35, 101.2, 100.63 et 66.56. En R, lapply renvoie une liste (List of 2) alors que sapply renvoie un vecteur.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier return en Python : la fonction renvoie alors None. En R, c’est la dernière expression évaluée qui est renvoyée.',
            'Utiliser une valeur par défaut modifiable en Python (def f(x, liste=[])) : la même liste est partagée entre tous les appels.',
            'Écrire un try/except ou un tryCatch qui avale toutes les erreurs et renvoie une valeur sans rien signaler.',
            'Faire grandir un résultat dans une boucle R avec c() à chaque tour : préparez le vecteur à la bonne taille avec numeric(n), ou vectorisez.',
            'Confondre sapply et lapply : sapply simplifie le résultat en vecteur quand c’est possible, lapply renvoie toujours une liste.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['NumPy'],
                'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6'],
                'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6'],
                'sample_output' => <<<'OUTPUT'
Sans remise : 154.35
Remise 10 % : 138.91
Erreur attrapée : la quantité ne peut pas être négative
Résultat : nan
Boucle        : [154.35, 101.2, 100.63, 66.56]
Compréhension : [154.35, 101.2, 100.63, 66.56]
map           : [90, 88, 58, 64]
Vectorisé     : [154.35 101.2  100.63  66.56]
OUTPUT,
                'code' => <<<'PY'
import numpy as np

def chiffre_affaires(quantite, prix, remise=0.0):
    """Chiffre d'affaires d'une vente, après une remise éventuelle (0.1 = 10 %)."""
    if quantite < 0:
        raise ValueError("la quantité ne peut pas être négative")
    return round(quantite * prix * (1 - remise), 2)

print("Sans remise :", chiffre_affaires(45, 3.43))
print("Remise 10 % :", chiffre_affaires(45, 3.43, remise=0.1))

def chiffre_affaires_sur(quantite, prix):
    try:
        return chiffre_affaires(quantite, prix)
    except ValueError as erreur:
        print("Erreur attrapée :", erreur)
        return float("nan")

print("Résultat :", chiffre_affaires_sur(-5, 2.0))

quantites = [45, 44, 29, 32]
prix = [3.43, 2.30, 3.47, 2.08]
# 1. Boucle classique : on remplit une liste vide.
resultats = []
for q, p in zip(quantites, prix):
    resultats.append(chiffre_affaires(q, p))
print("Boucle        :", resultats)
# 2. Compréhension de liste : la même chose en une ligne.
print("Compréhension :", [chiffre_affaires(q, p) for q, p in zip(quantites, prix)])
# 3. map applique une fonction à chaque élément.
print("map           :", list(map(lambda q: q * 2, quantites)))
# 4. Vectorisation : NumPy calcule sur tout le tableau d'un coup.
print("Vectorisé     :", np.round(np.array(quantites) * np.array(prix), 2))
PY,
                'explanations' => [
                    ['title' => 'Définir une fonction', 'explanation' => 'def crée la fonction chiffre_affaires avec trois arguments ; remise=0.0 est une valeur par défaut. La chaîne entre triples guillemets (docstring) documente la fonction. raise déclenche une erreur ValueError si la quantité est négative ; return renvoie le résultat arrondi.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Appeler la fonction', 'explanation' => 'Sans remise, la valeur par défaut 0.0 est utilisée. On peut nommer l’argument (remise=0.1) pour rendre l’appel plus lisible.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Attraper une erreur', 'explanation' => 'try exécute le calcul ; si une ValueError survient, le bloc except affiche son message et renvoie nan (Not a Number, valeur manquante) au lieu d’arrêter le programme.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'Boucle classique', 'explanation' => 'zip associe les quantités et les prix deux à deux. À chaque tour, append ajoute le résultat à la liste resultats, créée vide au départ.', 'line_start' => 21, 'line_end' => 27],
                    ['title' => 'Compréhension, map et vectorisation', 'explanation' => 'La compréhension de liste écrit la même boucle entre crochets, en une ligne. map applique une fonction à chaque élément ; lambda définit une petite fonction sans nom. Enfin, NumPy multiplie deux tableaux élément par élément, sans boucle visible : c’est la vectorisation.', 'line_start' => 28, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'remise', 'role' => 'Part du prix retirée, entre 0 et 1, avec 0 comme valeur par défaut.', 'effect_if_increased' => 'Une remise plus forte diminue le chiffre d’affaires ; 1 le ramène à 0.', 'starting_value' => '0.0'],
                    ['name' => 'round(x, 2)', 'role' => 'Arrondit le résultat à deux décimales.', 'effect_if_increased' => 'Plus de décimales donnent plus de précision ; arrondir trop tôt dans une chaîne de calculs accumule les écarts.', 'starting_value' => '2 pour des euros'],
                    ['name' => 'ValueError', 'role' => 'Type d’erreur attrapé par except.', 'effect_if_increased' => 'Un except sans type attraperait toutes les erreurs, y compris les fautes de frappe dans le code : à éviter.', 'starting_value' => 'Le type d’erreur attendu'],
                    ['name' => 'lambda', 'role' => 'Définit une fonction courte, sans nom, directement à l’endroit où on l’utilise.', 'effect_if_increased' => 'Au-delà d’une expression simple, une vraie fonction def est plus lisible.', 'starting_value' => 'Pour des calculs d’une ligne'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
Sans remise : 154.35
Remise 10 % : 138.92
Erreur attrapée : la quantité ne peut pas être négative
Résultat : NA
Boucle    : 154.35 101.2 100.63 66.56
mapply    : 154.35 101.2 100.63 66.56
sapply    : 90 88 58 64
List of 2
 $ : num 90
 $ : num 88
Vectorisé : 154.35 101.2 100.63 66.56
OUTPUT,
                'code' => <<<'R'
chiffre_affaires <- function(quantite, prix, remise = 0) {
  # Chiffre d'affaires d'une vente, après une remise éventuelle (0.1 = 10 %).
  if (quantite < 0) {
    stop("la quantité ne peut pas être négative")
  }
  round(quantite * prix * (1 - remise), 2)
}

cat("Sans remise :", chiffre_affaires(45, 3.43), "\n")
cat("Remise 10 % :", chiffre_affaires(45, 3.43, remise = 0.1), "\n")

chiffre_affaires_sur <- function(quantite, prix) {
  tryCatch(chiffre_affaires(quantite, prix), error = function(erreur) {
    cat("Erreur attrapée :", conditionMessage(erreur), "\n")
    NA
  })
}
cat("Résultat :", chiffre_affaires_sur(-5, 2), "\n")

quantites <- c(45, 44, 29, 32)
prix <- c(3.43, 2.30, 3.47, 2.08)
# 1. Boucle classique : on remplit un vecteur préparé à l'avance.
resultats <- numeric(length(quantites))
for (i in seq_along(quantites)) {
  resultats[i] <- chiffre_affaires(quantites[i], prix[i])
}
cat("Boucle    :", resultats, "\n")
# 2. mapply applique la fonction à chaque paire (quantité, prix).
cat("mapply    :", mapply(chiffre_affaires, quantites, prix), "\n")
# 3. sapply renvoie un vecteur, lapply une liste.
cat("sapply    :", sapply(quantites, function(q) q * 2), "\n")
str(lapply(quantites[1:2], function(q) q * 2))
# 4. Vectorisation : R calcule sur tout le vecteur d'un coup.
cat("Vectorisé :", round(quantites * prix, 2), "\n")
R,
                'explanations' => [
                    ['title' => 'Définir une fonction', 'explanation' => 'function crée la fonction et <- lui donne un nom. remise = 0 est une valeur par défaut. stop déclenche une erreur si la quantité est négative. La dernière expression, ici round(…), est la valeur renvoyée : pas besoin de return.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Appeler la fonction', 'explanation' => 'Sans remise, la valeur par défaut est utilisée ; on peut nommer l’argument (remise = 0.1) pour rendre l’appel plus lisible.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Attraper une erreur', 'explanation' => 'tryCatch exécute le calcul ; en cas d’erreur, la fonction donnée à error reçoit l’erreur, affiche son message avec conditionMessage et renvoie NA au lieu d’arrêter le script.', 'line_start' => 12, 'line_end' => 18],
                    ['title' => 'Boucle classique', 'explanation' => 'numeric(4) prépare un vecteur de quatre zéros. seq_along donne les positions 1, 2, 3, 4 ; à chaque tour, la case i reçoit le résultat.', 'line_start' => 20, 'line_end' => 27],
                    ['title' => 'La famille apply et la vectorisation', 'explanation' => 'mapply applique la fonction à chaque paire (quantité, prix). sapply applique une fonction à chaque élément et renvoie un vecteur ; lapply fait de même mais renvoie une liste, que str décrit. Enfin, quantites * prix multiplie les deux vecteurs élément par élément, sans aucune boucle.', 'line_start' => 28, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'remise', 'role' => 'Part du prix retirée, entre 0 et 1, avec 0 comme valeur par défaut.', 'effect_if_increased' => 'Une remise plus forte diminue le chiffre d’affaires ; 1 le ramène à 0.', 'starting_value' => '0'],
                    ['name' => 'error (tryCatch)', 'role' => 'Fonction exécutée quand une erreur survient.', 'effect_if_increased' => 'On peut aussi fournir warning = pour les avertissements et finally = pour un code toujours exécuté.', 'starting_value' => 'Une fonction qui signale et renvoie NA'],
                    ['name' => 'seq_along', 'role' => 'Produit les positions 1 à n d’un vecteur.', 'effect_if_increased' => 'Plus sûr que 1:length(x), qui donne 1:0 (deux tours de boucle) pour un vecteur vide.', 'starting_value' => 'Pour toute boucle sur des positions'],
                    ['name' => 'FUN (sapply, lapply, mapply)', 'role' => 'Fonction appliquée à chaque élément.', 'effect_if_increased' => 'Une fonction qui renvoie plusieurs valeurs fait renvoyer une matrice à sapply.', 'starting_value' => 'Une fonction nommée ou function(x) …'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'manipuler-tableau',
        'title' => 'Filtrer, trier, sélectionner et créer des colonnes',
        'level' => 'debutant',
        'summary' => 'Les quatre gestes de base sur un tableau de données avec pandas et dplyr : sélectionner des colonnes, filtrer des lignes, trier et créer de nouvelles colonnes.',
        'principle' => 'Presque toute préparation de données repose sur quatre gestes. Sélectionner, c’est garder seulement les colonnes utiles. Filtrer, c’est garder les lignes qui respectent une condition, par exemple « magasin de Lyon et catégorie Hygiène ». Trier, c’est ranger les lignes selon une ou plusieurs colonnes, en ordre croissant ou décroissant. Créer une colonne (mutate en R), c’est calculer une nouvelle variable à partir des autres, ligne par ligne. En R, dplyr donne un verbe à chaque geste : select, filter, arrange, mutate. En pandas, on utilise les crochets, query, sort_values et l’affectation d’une nouvelle colonne. Les deux outils permettent d’enchaîner les étapes, avec le pipe |> en R et le chaînage de méthodes en Python, pour écrire un traitement qui se lit de haut en bas.',
        'when_to_use' => [
            'Vous voulez isoler une partie des données : un magasin, une période, une catégorie de produits.',
            'Vous devez calculer une nouvelle variable (montant, ratio, indicateur oui/non) avant une analyse.',
            'Vous voulez repérer les plus grandes ou les plus petites valeurs d’une colonne.',
        ],
        'when_to_avoid' => [
            'Vous voulez un résultat par groupe (total par magasin) : utilisez une agrégation (groupby, summarise).',
            'Vous filtrez à la main des valeurs gênantes pour obtenir un meilleur résultat : tout filtre doit être justifié et documenté.',
            'Les données ne tiennent pas en mémoire : faites le filtrage en amont, dans la base de données (SQL).',
        ],
        'result_reading' => 'La sélection garde 180 lignes et 4 colonnes. Le filtre « Lyon et Hygiène » retient 20 ventes, une par semaine sur 20 semaines. La nouvelle colonne grosse_vente compte 45 ventes d’au moins 150 euros. Le tri décroissant montre que les cinq plus gros chiffres d’affaires sont tous des ventes Hygiène de Lyon, de 237.65 euros (10 février) à 209.44 euros (7 avril). La chaîne finale garde les ventes hors Lyon d’au moins 38 articles : 6 à Marseille et 4 à Toulouse, triées par magasin puis par quantité décroissante. En Python, la quantité s’affiche 41.0 car la colonne contient des manquants et est donc décimale ; les numéros à gauche (58, 103…) sont les numéros de lignes d’origine, conservés par pandas, alors que R renumérote de 1 à 10.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire and ou or entre deux conditions pandas : il faut & et |, avec des parenthèses autour de chaque condition.',
            'Utiliser = au lieu de == dans un filtre : = affecte une valeur, == compare.',
            'Oublier de réaffecter le résultat : en dplyr, mutate(ventes, …) ne modifie pas ventes si l’on n’écrit pas ventes <- mutate(…).',
            'Filtrer avec une condition sur une colonne qui contient des manquants : les lignes NA disparaissent sans prévenir (en R, filter les écarte ; en pandas, la comparaison renvoie False).',
            'Trier sur plusieurs colonnes en oubliant de préciser le sens de chacune.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-preparer', 'outil-pandas', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
Colonnes gardées : (180, 4)
Ventes Hygiène à Lyon : 20
Grosses ventes : 45
           date magasin categorie  chiffre_affaires
47   10/02/2025    Lyon   Hygiène            237.65
101  24/03/2025    Lyon   Hygiène            235.68
110  31/03/2025    Lyon   Hygiène            217.58
56   17/02/2025    Lyon   Hygiène            210.60
119  07/04/2025    Lyon   Hygiène            209.44
           date    magasin categorie  quantite
58   17/02/2025  Marseille  Boissons      41.0
103  24/03/2025  Marseille  Boissons      41.0
41   03/02/2025  Marseille   Hygiène      40.0
130  14/04/2025  Marseille  Boissons      40.0
32   27/01/2025  Marseille   Hygiène      39.0
165  12/05/2025  Marseille  Épicerie      39.0
114  31/03/2025   Toulouse  Épicerie      41.0
70   24/02/2025   Toulouse  Boissons      40.0
88   10/03/2025   Toulouse  Boissons      40.0
125  07/04/2025   Toulouse   Hygiène      38.0
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",")

# Sélectionner des colonnes : une liste de noms entre crochets.
extrait = ventes[["date", "magasin", "categorie", "chiffre_affaires"]]
print("Colonnes gardées :", extrait.shape)

# Filtrer des lignes : une condition par colonne, reliées par & (et) ou | (ou).
lyon_hygiene = ventes[(ventes["magasin"] == "Lyon") & (ventes["categorie"] == "Hygiène")]
print("Ventes Hygiène à Lyon :", len(lyon_hygiene))

# Créer des colonnes à partir des autres.
ventes["ca_recalcule"] = (ventes["quantite"] * ventes["prix_unitaire"]).round(2)
ventes["grosse_vente"] = ventes["chiffre_affaires"] >= 150
print("Grosses ventes :", ventes["grosse_vente"].sum())

# Trier : les 5 plus gros chiffres d'affaires.
top = ventes.sort_values("chiffre_affaires", ascending=False)
print(top[["date", "magasin", "categorie", "chiffre_affaires"]].head(5))

# Enchaîner les étapes : filtrer, sélectionner, trier.
fortes_ventes = (
    ventes.query("magasin != 'Lyon' and quantite >= 38")
    .loc[:, ["date", "magasin", "categorie", "quantite"]]
    .sort_values(["magasin", "quantite"], ascending=[True, False])
)
print(fortes_ventes)
PY,
                'explanations' => [
                    ['title' => 'Charger les ventes', 'explanation' => 'Le fichier est lu avec le séparateur ; et la décimale virgule (voir la fiche « Charger un fichier CSV »).', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Sélectionner des colonnes', 'explanation' => 'Des doubles crochets contenant une liste de noms renvoient un nouveau tableau avec ces seules colonnes. shape confirme : toutes les lignes, 4 colonnes.', 'line_start' => 5, 'line_end' => 7],
                    ['title' => 'Filtrer des lignes', 'explanation' => 'ventes["magasin"] == "Lyon" donne une colonne de True/False. On combine deux conditions avec & (et), chacune entre parenthèses, puis on garde les lignes où le résultat vaut True.', 'line_start' => 9, 'line_end' => 11],
                    ['title' => 'Créer des colonnes', 'explanation' => 'Affecter un calcul à un nouveau nom de colonne la crée. Le produit quantité × prix se fait ligne par ligne ; la comparaison >= 150 crée une colonne booléenne, dont sum compte les True.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Trier', 'explanation' => 'sort_values range les lignes selon une colonne ; ascending=False met les plus grandes valeurs en premier. head(5) garde les cinq premières.', 'line_start' => 18, 'line_end' => 20],
                    ['title' => 'Enchaîner les étapes', 'explanation' => 'Entre parenthèses, on peut écrire une méthode par ligne. query exprime le filtre sous forme de texte, loc[:, liste] sélectionne les colonnes, sort_values trie par magasin (croissant) puis par quantité (décroissante).', 'line_start' => 22, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'ascending', 'role' => 'Sens du tri : True pour croissant, False pour décroissant ; une liste donne un sens par colonne.', 'effect_if_increased' => 'Mal réglé, il place les plus petites valeurs en tête au lieu des plus grandes.', 'starting_value' => 'False pour un classement'],
                    ['name' => 'query', 'role' => 'Filtre écrit sous forme de texte, avec and, or et les noms de colonnes.', 'effect_if_increased' => 'Plus lisible pour des conditions longues ; une valeur texte doit être entre apostrophes à l’intérieur des guillemets.', 'starting_value' => 'Pour les filtres à plusieurs conditions'],
                    ['name' => 'head(n)', 'role' => 'Nombre de lignes gardées après le tri.', 'effect_if_increased' => 'Montre un classement plus long.', 'starting_value' => '5'],
                    ['name' => 'Seuil 150', 'role' => 'Montant à partir duquel une vente est jugée « grosse ».', 'effect_if_increased' => 'Un seuil plus haut réduit le nombre de grosses ventes.', 'starting_value' => '150 euros'],
                ],
            ],
            [
                'slug' => 'r-dplyr',
                'language' => 'r',
                'libraries' => ['readr', 'dplyr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'sample_output' => <<<'OUTPUT'
Colonnes gardées : 180 4
Ventes Hygiène à Lyon : 20
Grosses ventes : 45
        date magasin categorie chiffre_affaires
1 10/02/2025    Lyon   Hygiène           237.65
2 24/03/2025    Lyon   Hygiène           235.68
3 31/03/2025    Lyon   Hygiène           217.58
4 17/02/2025    Lyon   Hygiène           210.60
5 07/04/2025    Lyon   Hygiène           209.44
         date   magasin categorie quantite
1  17/02/2025 Marseille  Boissons       41
2  24/03/2025 Marseille  Boissons       41
3  03/02/2025 Marseille   Hygiène       40
4  14/04/2025 Marseille  Boissons       40
5  27/01/2025 Marseille   Hygiène       39
6  12/05/2025 Marseille  Épicerie       39
7  31/03/2025  Toulouse  Épicerie       41
8  24/02/2025  Toulouse  Boissons       40
9  10/03/2025  Toulouse  Boissons       40
10 07/04/2025  Toulouse   Hygiène       38
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages({
  library(readr)
  library(dplyr)
})
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ","), show_col_types = FALSE)

# Sélectionner des colonnes : select et les noms sans guillemets.
extrait <- select(ventes, date, magasin, categorie, chiffre_affaires)
cat("Colonnes gardées :", dim(extrait), "\n")

# Filtrer des lignes : plusieurs conditions séparées par une virgule (et).
lyon_hygiene <- filter(ventes, magasin == "Lyon", categorie == "Hygiène")
cat("Ventes Hygiène à Lyon :", nrow(lyon_hygiene), "\n")

# Créer des colonnes à partir des autres.
ventes <- mutate(ventes,
                 ca_recalcule = round(quantite * prix_unitaire, 2),
                 grosse_vente = chiffre_affaires >= 150)
cat("Grosses ventes :", sum(ventes$grosse_vente), "\n")

# Trier : les 5 plus gros chiffres d'affaires.
top <- arrange(ventes, desc(chiffre_affaires))
print(as.data.frame(head(select(top, date, magasin, categorie, chiffre_affaires), 5)))

# Enchaîner les étapes avec le pipe |> : filtrer, sélectionner, trier.
fortes_ventes <- ventes |>
  filter(magasin != "Lyon", quantite >= 38) |>
  select(date, magasin, categorie, quantite) |>
  arrange(magasin, desc(quantite))
print(as.data.frame(fortes_ventes))
R,
                'explanations' => [
                    ['title' => 'Charger les packages et les ventes', 'explanation' => 'readr lit le fichier (séparateur ; et décimale virgule) et dplyr fournit les verbes de manipulation.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Sélectionner des colonnes', 'explanation' => 'select prend le tableau puis les noms des colonnes à garder, écrits sans guillemets. dim confirme : 180 lignes, 4 colonnes.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Filtrer des lignes', 'explanation' => 'filter garde les lignes qui respectent toutes les conditions, séparées par des virgules (équivalent de &). Pour « ou », on écrit |.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Créer des colonnes', 'explanation' => 'mutate ajoute une ou plusieurs colonnes calculées ligne par ligne. Il faut réaffecter le résultat à ventes pour garder ces colonnes.', 'line_start' => 16, 'line_end' => 20],
                    ['title' => 'Trier', 'explanation' => 'arrange trie par ordre croissant ; desc() inverse l’ordre. as.data.frame donne un affichage complet et classique du résultat.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Enchaîner les étapes', 'explanation' => 'Le pipe |> passe le résultat de gauche comme premier argument de la fonction suivante : on lit le traitement de haut en bas, comme une recette.', 'line_start' => 26, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'desc()', 'role' => 'Inverse l’ordre de tri d’une colonne dans arrange.', 'effect_if_increased' => 'Sans desc, les plus petites valeurs viennent en tête.', 'starting_value' => 'desc(colonne) pour un classement'],
                    ['name' => 'Conditions de filter', 'role' => 'Expressions logiques évaluées sur chaque ligne.', 'effect_if_increased' => 'Chaque condition ajoutée réduit le nombre de lignes gardées ; les lignes où la condition vaut NA sont écartées.', 'starting_value' => 'Une condition par critère métier'],
                    ['name' => '|>', 'role' => 'Pipe natif de R (depuis la version 4.1).', 'effect_if_increased' => 'Le pipe %>% de magrittr fonctionne de la même façon dans ces exemples.', 'starting_value' => 'Une étape par ligne'],
                    ['name' => 'Seuil 38', 'role' => 'Quantité minimale pour la sélection finale.', 'effect_if_increased' => 'Un seuil plus haut garde moins de ventes.', 'starting_value' => '38 articles'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'agreger-grouper',
        'title' => 'Agréger par groupe : groupby et summarise',
        'level' => 'debutant',
        'summary' => 'Calculer plusieurs statistiques par groupe (effectif, total, moyenne) avec groupby de pandas ou group_by et summarise de dplyr, puis trier le résultat.',
        'principle' => 'Agréger, c’est résumer plusieurs lignes en une seule. Quand on agrège par groupe, on découpe d’abord le tableau selon les valeurs d’une variable (par exemple le magasin), on applique un calcul à chaque morceau (somme, moyenne, comptage), puis on rassemble les résultats dans un nouveau tableau, avec une ligne par groupe. On parle de la logique « diviser, appliquer, combiner » (split-apply-combine). On peut grouper selon plusieurs variables à la fois (magasin et catégorie) et calculer plusieurs statistiques en une seule instruction, en leur donnant des noms clairs. Il faut faire attention aux valeurs manquantes : selon l’outil, elles sont ignorées ou rendent le résultat manquant. Le résultat se trie ensuite comme n’importe quel tableau.',
        'when_to_use' => [
            'Vous voulez comparer des groupes : chiffre d’affaires par magasin, salaire moyen par service.',
            'Vous préparez un tableau de synthèse pour un rapport ou un graphique en barres.',
            'Vous voulez compter les observations de chaque modalité ou de chaque combinaison de modalités.',
        ],
        'when_to_avoid' => [
            'Vous voulez garder toutes les lignes en ajoutant la moyenne du groupe sur chacune : utilisez transform en pandas ou group_by suivi de mutate en dplyr.',
            'Les groupes sont très petits (deux ou trois lignes) : leurs moyennes sont instables et difficiles à comparer.',
            'Vous voulez conclure qu’un groupe est « meilleur » qu’un autre : une différence de moyennes doit être confirmée par un test statistique.',
        ],
        'result_reading' => 'Le chiffre d’affaires total vaut 8024.11 euros à Lyon, 6338.50 à Toulouse et 5941.50 à Marseille. Le tableau de synthèse, trié par total décroissant, montre que chaque magasin compte 60 ventes ; Lyon a le chiffre d’affaires moyen le plus élevé (133.74 euros par vente) et vend le plus d’articles en moyenne (39.51). La colonne quantite_connue rappelle que la moyenne des quantités est calculée sur 59 valeurs à Lyon et 58 à Marseille, à cause des manquants. Pour Marseille, la moyenne exacte vaut 99,025 : Python affiche 99.02 et R 99.03, un simple effet d’arrondi d’un 5 final. Par couple magasin et catégorie, l’Hygiène domine dans les trois magasins (194.58 euros par vente à Lyon). Chaque catégorie compte 60 ventes.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier na.rm = TRUE en R : la moyenne d’un groupe qui contient un NA vaut NA.',
            'Croire que pandas compte les manquants : count ignore les NaN, size compte toutes les lignes.',
            'Laisser le tableau groupé en dplyr après summarise avec plusieurs variables : précisez .groups = "drop" pour éviter des surprises dans la suite.',
            'Additionner des moyennes de groupes pour obtenir une moyenne générale : il faut pondérer par la taille de chaque groupe.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-explorer', 'outil-pandas', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
magasin
Lyon         8024.11
Marseille    5941.50
Toulouse     6338.50
Name: chiffre_affaires, dtype: float64
           nb_ventes  ca_total  ca_moyen  quantite_moy  quantite_connue
magasin
Lyon              60   8024.11    133.74         39.51               59
Toulouse          60   6338.50    105.64         31.17               60
Marseille         60   5941.50     99.02         29.84               58
     magasin categorie  chiffre_affaires
1       Lyon   Hygiène            194.58
7   Toulouse   Hygiène            154.26
4  Marseille   Hygiène            140.35
2       Lyon  Épicerie            123.60
categorie
Épicerie    60
Boissons    60
Hygiène     60
Name: count, dtype: int64
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",")

# Une statistique par groupe : chiffre d'affaires total de chaque magasin.
print(ventes.groupby("magasin")["chiffre_affaires"].sum().round(2))

# Plusieurs statistiques nommées, triées par total décroissant.
par_magasin = (
    ventes.groupby("magasin")
    .agg(
        nb_ventes=("chiffre_affaires", "size"),
        ca_total=("chiffre_affaires", "sum"),
        ca_moyen=("chiffre_affaires", "mean"),
        quantite_moy=("quantite", "mean"),  # Les valeurs manquantes sont ignorées.
        quantite_connue=("quantite", "count"),
    )
    .sort_values("ca_total", ascending=False)
    .round(2)
)
print(par_magasin)

# Deux variables de groupement, puis un comptage simple.
croise = ventes.groupby(["magasin", "categorie"], as_index=False)["chiffre_affaires"].mean()
print(croise.sort_values("chiffre_affaires", ascending=False).head(4).round(2))
print(ventes["categorie"].value_counts())
PY,
                'explanations' => [
                    ['title' => 'Charger les ventes', 'explanation' => 'Lecture du fichier français avec sep=";" et decimal=",".', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Une statistique par groupe', 'explanation' => 'groupby("magasin") découpe le tableau par magasin ; on choisit la colonne chiffre_affaires et on applique sum. Le résultat est une série dont l’index est le nom du magasin.', 'line_start' => 5, 'line_end' => 6],
                    ['title' => 'Plusieurs statistiques nommées', 'explanation' => 'agg reçoit des paires nom=(colonne, fonction) : chaque paire devient une colonne du résultat. size compte toutes les lignes du groupe, count seulement les valeurs non manquantes, mean ignore les manquants. sort_values trie ensuite les magasins par total décroissant.', 'line_start' => 8, 'line_end' => 21],
                    ['title' => 'Grouper par deux variables', 'explanation' => 'Une liste de colonnes dans groupby crée un groupe par combinaison magasin × catégorie. as_index=False garde magasin et categorie comme colonnes ordinaires. value_counts compte enfin les ventes de chaque catégorie.', 'line_start' => 23, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'by (premier argument de groupby)', 'role' => 'Colonne ou liste de colonnes qui définissent les groupes.', 'effect_if_increased' => 'Plus de variables de groupement donnent plus de groupes, chacun plus petit.', 'starting_value' => 'La variable à comparer'],
                    ['name' => 'Fonctions de agg', 'role' => 'Statistique calculée : "sum", "mean", "median", "size", "count", "min", "max"…', 'effect_if_increased' => '"median" résiste mieux aux valeurs extrêmes que "mean".', 'starting_value' => '"size" et "mean" pour commencer'],
                    ['name' => 'as_index', 'role' => 'Place les variables de groupement en index (True) ou en colonnes (False).', 'effect_if_increased' => 'False donne un tableau plat, plus simple à trier, filtrer ou fusionner ensuite.', 'starting_value' => 'False'],
                    ['name' => 'ascending', 'role' => 'Sens du tri du résultat.', 'effect_if_increased' => 'False place les groupes les plus importants en tête.', 'starting_value' => 'False'],
                ],
            ],
            [
                'slug' => 'r-dplyr',
                'language' => 'r',
                'libraries' => ['readr', 'dplyr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'sample_output' => <<<'OUTPUT'
     Lyon Marseille  Toulouse
  8024.11   5941.50   6338.50
    magasin nb_ventes ca_total ca_moyen quantite_moy quantite_connue
1      Lyon        60  8024.11   133.74        39.51              59
2  Toulouse        60  6338.50   105.64        31.17              60
3 Marseille        60  5941.50    99.03        29.84              58
    magasin categorie ca_moyen
1      Lyon   Hygiène   194.58
2  Toulouse   Hygiène   154.26
3 Marseille   Hygiène   140.35
4      Lyon  Épicerie   123.60
  categorie  n
1  Boissons 60
2   Hygiène 60
3  Épicerie 60
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages({
  library(readr)
  library(dplyr)
})
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ","), show_col_types = FALSE)

# Une statistique par groupe : chiffre d'affaires total de chaque magasin.
print(tapply(ventes$chiffre_affaires, ventes$magasin, sum))

# Plusieurs statistiques nommées, triées par total décroissant.
par_magasin <- ventes |>
  group_by(magasin) |>
  summarise(
    nb_ventes = n(),
    ca_total = sum(chiffre_affaires),
    ca_moyen = round(mean(chiffre_affaires), 2),
    quantite_moy = round(mean(quantite, na.rm = TRUE), 2), # Sans na.rm, le résultat serait NA.
    quantite_connue = sum(!is.na(quantite))
  ) |>
  arrange(desc(ca_total))
print(as.data.frame(par_magasin))

# Deux variables de groupement, puis un comptage simple.
croise <- ventes |>
  group_by(magasin, categorie) |>
  summarise(ca_moyen = round(mean(chiffre_affaires), 2), .groups = "drop") |>
  arrange(desc(ca_moyen))
print(as.data.frame(head(croise, 4)))
print(as.data.frame(count(ventes, categorie)))
R,
                'explanations' => [
                    ['title' => 'Charger les packages et les ventes', 'explanation' => 'readr lit le fichier français, dplyr fournit group_by, summarise, arrange et count.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une statistique par groupe en R de base', 'explanation' => 'tapply applique sum aux chiffres d’affaires de chaque magasin. C’est la solution la plus courte quand on n’a besoin que d’une statistique.', 'line_start' => 8, 'line_end' => 9],
                    ['title' => 'Plusieurs statistiques nommées', 'explanation' => 'group_by déclare les groupes, summarise calcule une ligne par groupe ; chaque argument nom = calcul devient une colonne. n() compte les lignes du groupe, sum(!is.na(quantite)) compte les quantités connues. arrange(desc(…)) trie par total décroissant.', 'line_start' => 11, 'line_end' => 22],
                    ['title' => 'Grouper par deux variables et compter', 'explanation' => 'group_by(magasin, categorie) crée un groupe par combinaison ; .groups = "drop" retire le groupement après le calcul. count(ventes, categorie) est un raccourci pour group_by puis summarise(n = n()).', 'line_start' => 24, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'na.rm', 'role' => 'Ignore les valeurs manquantes dans mean, sum, median…', 'effect_if_increased' => 'Avec FALSE (valeur par défaut), un seul NA rend le résultat du groupe manquant.', 'starting_value' => 'TRUE, en surveillant le nombre de valeurs ignorées'],
                    ['name' => '.groups', 'role' => 'Ce que devient le groupement après summarise.', 'effect_if_increased' => '"drop" retire tout groupement ; "drop_last" (souvent par défaut) garde la première variable, ce qui modifie les calculs suivants.', 'starting_value' => '"drop"'],
                    ['name' => 'n()', 'role' => 'Nombre de lignes du groupe, manquants compris.', 'effect_if_increased' => 'Sans effet réglable ; comparez-le au nombre de valeurs connues pour repérer les manquants.', 'starting_value' => 'Toujours utile dans une synthèse'],
                    ['name' => 'desc()', 'role' => 'Trie par ordre décroissant dans arrange.', 'effect_if_increased' => 'Sans desc, le plus petit groupe vient en tête.', 'starting_value' => 'desc(ca_total)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'joindre-tables',
        'title' => 'Joindre deux tables : merge et jointures',
        'level' => 'debutant',
        'summary' => 'Rassembler deux tables grâce à une colonne commune (clé) avec merge ou les jointures dplyr, et contrôler les lignes perdues et les clés en double.',
        'principle' => 'Les informations utiles sont souvent réparties dans plusieurs tables : les ventes d’un côté, la description des magasins de l’autre. Une jointure les rassemble en associant les lignes qui partagent la même valeur d’une colonne commune, appelée clé (ici le nom du magasin). Il existe quatre jointures principales. La jointure interne (inner) ne garde que les clés présentes dans les deux tables. La jointure à gauche (left) garde toutes les lignes de la table de gauche et complète par des manquants quand la droite n’a rien. La jointure à droite (right) fait l’inverse. La jointure complète (full ou outer) garde tout. Deux contrôles sont indispensables : compter les lignes avant et après, pour repérer celles qui disparaissent, et vérifier que la clé est unique dans la table de référence, car une clé en double duplique les lignes.',
        'when_to_use' => [
            'Vous voulez ajouter à chaque vente les caractéristiques de son magasin (région, surface).',
            'Vous rassemblez des données de sources différentes qui partagent un identifiant (client, produit, commune).',
            'Vous cherchez les lignes sans correspondance, par exemple des ventes de magasins absents du référentiel.',
        ],
        'when_to_avoid' => [
            'Les clés ne sont pas écrites de la même façon dans les deux tables (« Lyon » contre « LYON ») : nettoyez-les d’abord.',
            'Les deux tables ont les mêmes colonnes et vous voulez simplement les mettre bout à bout : c’est une concaténation (concat, bind_rows).',
            'La clé n’identifie pas une ligne de façon unique dans la table de référence : dédoublonnez avant de joindre.',
        ],
        'result_reading' => 'Le référentiel connaît Lyon, Marseille et Bordeaux, mais pas Toulouse, et Bordeaux n’a aucune vente. La jointure interne garde 2 lignes (Lyon et Marseille), la jointure à gauche 3 (Toulouse est gardé, sans région), la jointure à droite 3 (Bordeaux apparaît, sans chiffre d’affaires) et la jointure complète 4. Le tableau de la jointure complète le montre : NaN ou NA pour la région de Toulouse et le chiffre d’affaires de Bordeaux ; en Python, la colonne _merge indique l’origine de chaque ligne (both, left_only, right_only). Au niveau des ventes, la jointure interne ne garde que 120 lignes sur 180 : les 60 ventes de Toulouse sont perdues, ce que confirme anti_join en R. Enfin, si Lyon apparaît deux fois dans le référentiel, la jointure produit 240 lignes au lieu de 180 : les 60 ventes de Lyon sont comptées deux fois. validate en Python et relationship en R bloquent cette jointure dès qu’ils détectent le doublon.',
        'report_sentence' => null,
        'common_errors' => [
            'Ne pas compter les lignes avant et après une jointure : des lignes perdues ou dupliquées passent inaperçues et faussent tous les totaux.',
            'Utiliser une jointure interne par habitude alors que l’on veut garder toutes les observations : préférez souvent une jointure à gauche.',
            'Joindre sur une clé contenant des doublons dans la table de référence, ce qui multiplie les lignes.',
            'Joindre sur une clé mal nettoyée (espaces, majuscules, accents) : les correspondances échouent silencieusement.',
            'Oublier de préciser la clé (on, by) : l’outil joint alors sur toutes les colonnes de même nom, parfois sans que vous le vouliez.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-preparer', 'outil-pandas', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
inner : 2 lignes, magasins ['Lyon', 'Marseille']
 left : 3 lignes, magasins ['Lyon', 'Marseille', 'Toulouse']
right : 3 lignes, magasins ['Lyon', 'Marseille', 'Bordeaux']
outer : 4 lignes, magasins ['Bordeaux', 'Lyon', 'Marseille', 'Toulouse']
     magasin  chiffre_affaires                      region      _merge
0   Bordeaux               NaN          Nouvelle-Aquitaine  right_only
1       Lyon            8024.1        Auvergne-Rhône-Alpes        both
2  Marseille            5941.5  Provence-Alpes-Côte d'Azur        both
3   Toulouse            6338.5                         NaN   left_only
Ventes après jointure interne : 120 sur 180
Ventes après jointure avec doublon : 240
validate a bloqué la jointure : clé en double dans la table de droite
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",")
ca = ventes.groupby("magasin", as_index=False)["chiffre_affaires"].sum()
# Table de référence : Toulouse n'y figure pas, Bordeaux n'a aucune vente.
magasins = pd.DataFrame({
    "magasin": ["Lyon", "Marseille", "Bordeaux"],
    "region": ["Auvergne-Rhône-Alpes", "Provence-Alpes-Côte d'Azur", "Nouvelle-Aquitaine"],
    "surface_m2": [850, 620, 700],
})

# Les quatre jointures : combien de lignes chacune garde-t-elle ?
for methode in ["inner", "left", "right", "outer"]:
    jointe = pd.merge(ca, magasins, on="magasin", how=methode)
    print(f"{methode:>5} : {len(jointe)} lignes, magasins {list(jointe['magasin'])}")

# indicator=True dit d'où vient chaque ligne de la jointure complète.
complete = pd.merge(ca, magasins, on="magasin", how="outer", indicator=True)
print(complete[["magasin", "chiffre_affaires", "region", "_merge"]].round(1))

# Au niveau des 180 ventes : les lignes de Toulouse disparaissent d'une jointure interne.
print("Ventes après jointure interne :", len(ventes.merge(magasins, on="magasin")), "sur", len(ventes))

# Clé en double : Lyon apparaît deux fois, ses ventes sont dupliquées.
doublon = pd.concat([magasins, magasins.iloc[[0]]], ignore_index=True)
print("Ventes après jointure avec doublon :", len(ventes.merge(doublon, on="magasin", how="left")))
try:
    ventes.merge(doublon, on="magasin", how="left", validate="many_to_one")
except pd.errors.MergeError:
    print("validate a bloqué la jointure : clé en double dans la table de droite")
PY,
                'explanations' => [
                    ['title' => 'Préparer les deux tables', 'explanation' => 'La table de gauche, ca, donne le chiffre d’affaires total des trois magasins du fichier. La table de droite, magasins, est un petit référentiel construit dans le code : il ne connaît pas Toulouse et contient Bordeaux, qui n’a aucune vente.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Comparer les quatre jointures', 'explanation' => 'pd.merge relie les tables sur la colonne commune indiquée par on. how choisit la jointure : "inner", "left", "right" ou "outer" (complète). La boucle affiche le nombre de lignes et les magasins gardés par chacune.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Voir l’origine des lignes', 'explanation' => 'indicator=True ajoute la colonne _merge : both si la clé existe des deux côtés, left_only ou right_only sinon. Les cases sans correspondance valent NaN.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Compter les lignes perdues', 'explanation' => 'Sur les 180 ventes, une jointure interne (le choix par défaut de merge) supprime toutes les ventes dont le magasin est absent du référentiel. Comparer les deux nombres suffit à le voir.', 'line_start' => 21, 'line_end' => 22],
                    ['title' => 'Détecter une clé en double', 'explanation' => 'pd.concat ajoute une deuxième ligne Lyon au référentiel. La jointure duplique alors chaque vente de Lyon. validate="many_to_one" exige une clé unique à droite : merge déclenche une MergeError, attrapée par try/except.', 'line_start' => 24, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'how', 'role' => 'Type de jointure : "inner", "left", "right", "outer".', 'effect_if_increased' => '"inner" garde le moins de lignes, "outer" le plus ; "left" garde toutes les observations de la table principale.', 'starting_value' => '"left" quand la table de gauche est la table principale'],
                    ['name' => 'on', 'role' => 'Nom de la colonne clé commune aux deux tables.', 'effect_if_increased' => 'Une liste de colonnes joint sur une clé composée ; left_on et right_on servent quand les noms diffèrent.', 'starting_value' => 'L’identifiant commun'],
                    ['name' => 'indicator', 'role' => 'Ajoute une colonne _merge qui indique l’origine de chaque ligne.', 'effect_if_increased' => 'True facilite le diagnostic des lignes sans correspondance.', 'starting_value' => 'True pendant la mise au point'],
                    ['name' => 'validate', 'role' => 'Vérifie la relation attendue entre les clés : "one_to_one", "one_to_many", "many_to_one".', 'effect_if_increased' => 'Déclenche une erreur au lieu de dupliquer silencieusement des lignes.', 'starting_value' => '"many_to_one" pour ajouter un référentiel'],
                ],
            ],
            [
                'slug' => 'r-dplyr',
                'language' => 'r',
                'libraries' => ['readr', 'dplyr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4'],
                'sample_output' => <<<'OUTPUT'
inner : 2 lignes, magasins Lyon Marseille
 left : 3 lignes, magasins Lyon Marseille Toulouse
right : 3 lignes, magasins Lyon Marseille Bordeaux
 full : 4 lignes, magasins Lyon Marseille Toulouse Bordeaux
    magasin chiffre_affaires                     region
1      Lyon          8024.11       Auvergne-Rhône-Alpes
2 Marseille          5941.50 Provence-Alpes-Côte d'Azur
3  Toulouse          6338.50                       <NA>
4  Bordeaux               NA         Nouvelle-Aquitaine
Ventes après jointure interne : 120 sur 180
   magasin  n
1 Toulouse 60
Ventes après jointure avec doublon : 240
relationship a bloqué la jointure : clé en double dans la table de droite
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages({
  library(readr)
  library(dplyr)
})
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ","), show_col_types = FALSE)
ca <- ventes |> group_by(magasin) |> summarise(chiffre_affaires = sum(chiffre_affaires))
# Table de référence : Toulouse n'y figure pas, Bordeaux n'a aucune vente.
magasins <- tibble(
  magasin = c("Lyon", "Marseille", "Bordeaux"),
  region = c("Auvergne-Rhône-Alpes", "Provence-Alpes-Côte d'Azur", "Nouvelle-Aquitaine"),
  surface_m2 = c(850, 620, 700)
)

# Les quatre jointures : combien de lignes chacune garde-t-elle ?
jointures <- list(inner = inner_join, left = left_join, right = right_join, full = full_join)
for (nom in names(jointures)) {
  jointe <- jointures[[nom]](ca, magasins, by = "magasin")
  cat(sprintf("%5s : %d lignes, magasins", nom, nrow(jointe)), jointe$magasin, "\n")
}
print(as.data.frame(full_join(ca, magasins, by = "magasin")[, 1:3]))
# anti_join montre les lignes sans correspondance (les ventes perdues).
cat("Ventes après jointure interne :", nrow(inner_join(ventes, magasins, by = "magasin")),
    "sur", nrow(ventes), "\n")
print(as.data.frame(count(anti_join(ventes, magasins, by = "magasin"), magasin)))

# Clé en double : Lyon apparaît deux fois, ses ventes sont dupliquées.
doublon <- bind_rows(magasins, magasins[1, ])
cat("Ventes après jointure avec doublon :",
    nrow(left_join(ventes, doublon, by = "magasin", relationship = "many-to-many")), "\n")
tryCatch(
  left_join(ventes, doublon, by = "magasin", relationship = "many-to-one"),
  error = function(e) cat("relationship a bloqué la jointure : clé en double dans la table de droite\n")
)
R,
                'explanations' => [
                    ['title' => 'Préparer les deux tables', 'explanation' => 'ca contient le chiffre d’affaires total des trois magasins du fichier. magasins est un petit référentiel créé avec tibble : il ne connaît pas Toulouse et contient Bordeaux, qui n’a aucune vente.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Comparer les quatre jointures', 'explanation' => 'dplyr a une fonction par jointure : inner_join, left_join, right_join, full_join. On les range dans une liste pour les appeler tour à tour ; by désigne la clé. sprintf met en forme le nombre de lignes.', 'line_start' => 15, 'line_end' => 20],
                    ['title' => 'Voir les manquants créés', 'explanation' => 'La jointure complète affiche NA là où une table n’a pas de correspondance. [, 1:3] garde les trois premières colonnes pour un affichage court.', 'line_start' => 21, 'line_end' => 21],
                    ['title' => 'Compter les lignes perdues', 'explanation' => 'Sur les 180 ventes, inner_join ne garde que celles dont le magasin existe dans le référentiel. anti_join renvoie exactement les lignes perdues, et count les compte par magasin.', 'line_start' => 22, 'line_end' => 25],
                    ['title' => 'Détecter une clé en double', 'explanation' => 'bind_rows ajoute une deuxième ligne Lyon. Avec relationship = "many-to-many", on accepte ici volontairement la duplication pour la montrer. relationship = "many-to-one" exige une clé unique à droite : left_join déclenche une erreur, attrapée par tryCatch.', 'line_start' => 27, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'by', 'role' => 'Nom de la colonne clé commune.', 'effect_if_increased' => 'c("a", "b") joint sur une clé composée ; join_by(nom_gauche == nom_droite) sert quand les noms diffèrent.', 'starting_value' => 'L’identifiant commun'],
                    ['name' => 'relationship', 'role' => 'Relation attendue entre les clés : "one-to-one", "one-to-many", "many-to-one", "many-to-many".', 'effect_if_increased' => 'Une relation stricte déclenche une erreur au lieu de dupliquer silencieusement des lignes. Sans ce réglage, dplyr avertit en cas de relation many-to-many.', 'starting_value' => '"many-to-one" pour ajouter un référentiel'],
                    ['name' => 'Type de jointure', 'role' => 'inner_join, left_join, right_join ou full_join.', 'effect_if_increased' => 'inner_join garde le moins de lignes, full_join le plus.', 'starting_value' => 'left_join depuis la table principale'],
                    ['name' => 'anti_join', 'role' => 'Lignes de gauche sans correspondance à droite.', 'effect_if_increased' => 'Un résultat vide confirme qu’aucune ligne ne sera perdue.', 'starting_value' => 'À lancer avant toute jointure interne'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'restructurer-tableau',
        'title' => 'Passer du format large au format long',
        'level' => 'intermediaire',
        'summary' => 'Restructurer un tableau entre format long (une ligne par mesure) et format large (une colonne par modalité) avec melt et pivot_table, ou pivot_longer et pivot_wider.',
        'principle' => 'Les mêmes données peuvent être rangées de deux manières. En format long, chaque ligne contient une seule mesure, repérée par ses variables d’identification : magasin, catégorie, chiffre d’affaires. En format large, les modalités d’une variable deviennent des colonnes : une ligne par magasin, une colonne par catégorie. Le format large se lit facilement dans un rapport, comme un tableau croisé. Le format long est celui qu’attendent la plupart des outils d’analyse et de graphique (ggplot2, seaborn, modèles statistiques) : on parle de données « tidy » (rangées). Passer du long au large s’appelle pivoter ou élargir (pivot, pivot_wider) ; passer du large au long s’appelle fondre ou allonger (melt, pivot_longer). Si plusieurs lignes tombent dans la même case lors de l’élargissement, il faut dire comment les agréger, par exemple avec une moyenne.',
        'when_to_use' => [
            'Vous recevez un tableau avec une colonne par mois ou par année et devez le passer en format long pour un graphique ou un modèle.',
            'Vous voulez présenter un résultat sous forme de tableau croisé lisible (magasins en lignes, catégories en colonnes).',
            'Vous voulez calculer une différence entre deux modalités (après moins avant) : en format large, c’est une simple soustraction de colonnes.',
        ],
        'when_to_avoid' => [
            'Les données sont déjà au bon format pour l’outil suivant : une restructuration inutile ajoute un risque d’erreur.',
            'La variable à élargir a des centaines de modalités : le tableau large devient illisible et plein de cases vides.',
            'Plusieurs lignes partagent les mêmes identifiants et vous utilisez pivot sans agrégation : vous obtiendrez une erreur ou des listes au lieu de valeurs.',
        ],
        'result_reading' => 'Le format long agrégé compte 9 lignes et 3 colonnes : une ligne par couple magasin × catégorie, par exemple 1660.6 euros de Boissons à Lyon. Élargi, il devient un tableau de 3 lignes : chaque catégorie forme une colonne, et l’on lit d’un coup d’œil que l’Hygiène rapporte le plus dans chaque magasin (3891.5 euros à Lyon). R annonce 4 colonnes car magasin reste une colonne, alors que pandas le place dans l’index. Le tableau des quantités moyennes est obtenu directement à partir des 180 ventes : pivot_table et values_fn agrègent les ventes de chaque case ; Lyon vend environ 40 articles par vente, contre 29 à 32 ailleurs. Marseille Boissons (moyenne exacte 30,15) s’affiche 30.2 en Python et 30.1 en R, un simple effet d’arrondi. Le retour au format long redonne 9 lignes et 3 colonnes, avec les mêmes valeurs qu’au départ. L’ordre des colonnes diffère entre les langages : pandas trie les catégories, pivot_wider les garde dans l’ordre d’apparition.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser pivot (sans agrégation) alors que plusieurs lignes partagent les mêmes identifiants : pandas déclenche une erreur, pivot_wider crée des listes et un avertissement.',
            'Oublier les variables d’identification dans melt (id_vars) ou pivot_longer (cols) : toutes les colonnes sont empilées, y compris le magasin.',
            'Croire qu’une case vide du format large vaut zéro : c’est une combinaison absente, donc une valeur manquante.',
            'Perdre les noms de lignes : en pandas, pensez à reset_index avant melt pour que magasin redevienne une colonne.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-preparer', 'outil-pandas', 'outil-tidyr'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
Format long : (9, 3)
  magasin categorie  chiffre_affaires
0    Lyon  Boissons            1660.6
1    Lyon   Hygiène            3891.5
2    Lyon  Épicerie            2472.0
Format large : (3, 3)
categorie  Boissons  Hygiène  Épicerie
magasin
Lyon         1660.6   3891.5    2472.0
Marseille    1285.9   2807.1    1848.5
Toulouse     1318.7   3085.2    1934.6
categorie  Boissons  Hygiène  Épicerie
magasin
Lyon           39.8     40.6      38.1
Marseille      30.2     30.1      29.4
Toulouse       31.4     32.2      29.9
Retour au format long : (9, 3)
  magasin categorie  chiffre_affaires
0    Lyon  Boissons            1660.6
3    Lyon   Hygiène            3891.5
6    Lyon  Épicerie            2472.0
OUTPUT,
                'code' => <<<'PY'
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",")

# Format long : une ligne par couple (magasin, catégorie).
long = ventes.groupby(["magasin", "categorie"], as_index=False)["chiffre_affaires"].sum()
long["chiffre_affaires"] = long["chiffre_affaires"].round(1)
print("Format long :", long.shape)
print(long.head(3))

# Format large : une ligne par magasin, une colonne par catégorie.
large = long.pivot(index="magasin", columns="categorie", values="chiffre_affaires")
print("Format large :", large.shape)
print(large)

# pivot_table agrège et élargit en une seule étape (ici la quantité moyenne).
quantites = ventes.pivot_table(index="magasin", columns="categorie",
                               values="quantite", aggfunc="mean").round(1)
print(quantites)

# Retour au format long avec melt.
retour = large.reset_index().melt(id_vars="magasin", var_name="categorie",
                                  value_name="chiffre_affaires")
print("Retour au format long :", retour.shape)
print(retour.sort_values(["magasin", "categorie"]).head(3))
PY,
                'explanations' => [
                    ['title' => 'Charger les ventes', 'explanation' => 'Les 180 ventes sont déjà en format long : une ligne par vente.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Construire un format long agrégé', 'explanation' => 'groupby résume les ventes en une ligne par couple magasin × catégorie, avec le chiffre d’affaires total arrondi à 0,1 euro.', 'line_start' => 5, 'line_end' => 9],
                    ['title' => 'Élargir avec pivot', 'explanation' => 'pivot place les valeurs de index en lignes, celles de columns en colonnes, et remplit les cases avec values. Chaque couple n’apparaît qu’une fois, donc aucune agrégation n’est nécessaire.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'Agréger et élargir avec pivot_table', 'explanation' => 'Sur les ventes brutes, chaque case magasin × catégorie contient une vingtaine de ventes. pivot_table les résume avec aggfunc (ici la moyenne, manquants ignorés) avant d’élargir.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Revenir au format long avec melt', 'explanation' => 'reset_index fait de magasin une colonne ordinaire. melt garde id_vars tel quel et empile les autres colonnes : var_name nomme la colonne des anciens noms de colonnes, value_name celle des valeurs.', 'line_start' => 21, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'index / columns / values', 'role' => 'Variables placées en lignes, en colonnes, et dans les cases du tableau large.', 'effect_if_increased' => 'Une liste dans index crée des lignes pour chaque combinaison ; une variable avec beaucoup de modalités dans columns crée autant de colonnes.', 'starting_value' => 'Une variable chacune'],
                    ['name' => 'aggfunc', 'role' => 'Fonction qui résume les lignes tombant dans une même case de pivot_table.', 'effect_if_increased' => '"sum" pour des totaux, "count" pour des effectifs, "median" pour limiter l’effet des valeurs extrêmes.', 'starting_value' => '"mean"'],
                    ['name' => 'id_vars', 'role' => 'Colonnes d’identification conservées par melt.', 'effect_if_increased' => 'Une colonne oubliée dans id_vars est empilée avec les mesures.', 'starting_value' => 'Toutes les colonnes qui identifient une ligne'],
                    ['name' => 'var_name / value_name', 'role' => 'Noms des deux nouvelles colonnes créées par melt.', 'effect_if_increased' => 'Sans eux, pandas utilise « variable » et « value », peu parlants.', 'starting_value' => 'Des noms métier'],
                ],
            ],
            [
                'slug' => 'r-tidyr',
                'language' => 'r',
                'libraries' => ['readr', 'dplyr', 'tidyr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4', 'tidyr 1.3.1'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6', 'dplyr 1.1.4', 'tidyr 1.3.1'],
                'sample_output' => <<<'OUTPUT'
Format long : 9 3
  magasin categorie chiffre_affaires
1    Lyon  Boissons           1660.6
2    Lyon   Hygiène           3891.5
3    Lyon  Épicerie           2472.0
Format large : 3 4
    magasin Boissons Hygiène Épicerie
1      Lyon   1660.6  3891.5   2472.0
2 Marseille   1285.9  2807.1   1848.5
3  Toulouse   1318.7  3085.2   1934.6
    magasin Épicerie Boissons Hygiène
1      Lyon     38.1     39.8    40.6
2 Marseille     29.4     30.1    30.1
3  Toulouse     29.9     31.4    32.2
Retour au format long : 9 3
  magasin categorie chiffre_affaires
1    Lyon  Boissons           1660.6
2    Lyon   Hygiène           3891.5
3    Lyon  Épicerie           2472.0
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages({
  library(readr)
  library(dplyr)
  library(tidyr)
})
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ","), show_col_types = FALSE)

# Format long : une ligne par couple (magasin, catégorie).
long <- ventes |>
  group_by(magasin, categorie) |>
  summarise(chiffre_affaires = round(sum(chiffre_affaires), 1), .groups = "drop")
cat("Format long :", dim(long), "\n")
print(as.data.frame(head(long, 3)))

# Format large : une ligne par magasin, une colonne par catégorie.
large <- pivot_wider(long, names_from = categorie, values_from = chiffre_affaires)
cat("Format large :", dim(large), "\n")
print(as.data.frame(large))

# values_fn agrège pendant l'élargissement (ici la quantité moyenne).
quantites <- pivot_wider(ventes, id_cols = magasin, names_from = categorie,
                         values_from = quantite,
                         values_fn = function(x) round(mean(x, na.rm = TRUE), 1))
print(as.data.frame(quantites))

# Retour au format long avec pivot_longer.
retour <- pivot_longer(large, cols = -magasin, names_to = "categorie",
                       values_to = "chiffre_affaires")
cat("Retour au format long :", dim(retour), "\n")
print(as.data.frame(head(retour, 3)))
R,
                'explanations' => [
                    ['title' => 'Charger les packages et les ventes', 'explanation' => 'tidyr fournit pivot_wider et pivot_longer ; dplyr sert à l’agrégation préalable.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Construire un format long agrégé', 'explanation' => 'group_by et summarise donnent une ligne par couple magasin × catégorie, avec le chiffre d’affaires total.', 'line_start' => 9, 'line_end' => 14],
                    ['title' => 'Élargir avec pivot_wider', 'explanation' => 'names_from indique la colonne dont les valeurs deviennent des noms de colonnes, values_from celle qui remplit les cases. Les autres colonnes (ici magasin) identifient les lignes.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Agréger pendant l’élargissement', 'explanation' => 'Sur les ventes brutes, une vingtaine de lignes tombent dans chaque case. id_cols limite l’identification au magasin, et values_fn résume ces lignes par leur moyenne.', 'line_start' => 21, 'line_end' => 25],
                    ['title' => 'Revenir au format long', 'explanation' => 'pivot_longer empile les colonnes désignées par cols ; -magasin signifie « toutes sauf magasin ». names_to et values_to nomment les deux nouvelles colonnes.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'names_from / values_from', 'role' => 'Colonne qui fournit les nouveaux noms de colonnes, et colonne qui fournit les valeurs.', 'effect_if_increased' => 'Une variable avec beaucoup de modalités dans names_from crée autant de colonnes.', 'starting_value' => 'Une variable chacune'],
                    ['name' => 'id_cols', 'role' => 'Colonnes qui identifient une ligne du tableau large.', 'effect_if_increased' => 'Par défaut, toutes les autres colonnes sont utilisées : une colonne en trop (la date) empêche le regroupement.', 'starting_value' => 'Les identifiants voulus, explicitement'],
                    ['name' => 'values_fn', 'role' => 'Fonction qui résume plusieurs valeurs tombant dans la même case.', 'effect_if_increased' => 'Sans elle, pivot_wider crée des colonnes de listes et affiche un avertissement.', 'starting_value' => 'mean, sum ou length selon le besoin'],
                    ['name' => 'cols / names_to / values_to', 'role' => 'Colonnes à empiler et noms des deux colonnes créées par pivot_longer.', 'effect_if_increased' => 'Oublier d’exclure un identifiant de cols l’empile avec les mesures.', 'starting_value' => 'cols = -identifiant'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'dates-chaines-caracteres',
        'title' => 'Manipuler des dates et du texte',
        'level' => 'intermediaire',
        'summary' => 'Extraire le mois ou le jour de la semaine, calculer des écarts entre dates, et nettoyer du texte (espaces, majuscules, accents, extraction d’un motif).',
        'principle' => 'Une date lue dans un fichier n’est d’abord qu’un texte. Une fois convertie en vrai type date, on peut en extraire des éléments (année, mois, jour de la semaine), calculer des écarts en jours et ajouter des durées. pandas regroupe ces outils derrière l’accesseur .dt, R les propose dans le package lubridate. Le texte demande lui aussi un nettoyage, car la même valeur peut être écrite de plusieurs façons : espaces en trop, majuscules, accents. On harmonise alors les chaînes (suppression des espaces, passage en minuscules, retrait des accents) avant de les comparer ou de les regrouper. Les expressions régulières (regex) décrivent un motif de texte, comme « un nombre suivi de la lettre g », et permettent de détecter ou d’extraire ce motif. pandas utilise l’accesseur .str, R le package stringr.',
        'when_to_use' => [
            'Vous voulez analyser une activité par mois, par jour de la semaine ou par saison.',
            'Vous calculez une durée : ancienneté d’un client, délai de livraison, nombre de jours depuis un événement.',
            'Vous devez harmoniser des libellés saisis à la main avant un regroupement ou une jointure, ou extraire une information cachée dans un texte.',
        ],
        'when_to_avoid' => [
            'Vos dates comportent des fuseaux horaires ou des changements d’heure : il faut gérer explicitement le fuseau (tz).',
            'Le texte est long et libre (avis clients, articles) : il relève du traitement automatique du langage, pas d’un simple nettoyage.',
            'Le motif à extraire varie énormément d’une ligne à l’autre : une expression régulière trop complexe devient illisible et fragile.',
        ],
        'result_reading' => 'Les 180 ventes tombent toutes un lundi : le fichier est un relevé hebdomadaire, ce que le contrôle du jour de la semaine confirme. Le chiffre d’affaires par mois culmine en mars (5021.2 euros) ; mai paraît faible (3016.2 euros) parce que le relevé s’arrête le 19 mai : il ne contient que trois semaines de mai. La période couvre 133 jours entre la première et la dernière vente, et la date de fin augmentée de 30 jours tombe le 18 juin 2025. Pour le texte, les espaces superflus et les majuscules disparaissent (« thé vert 100 g »), puis les accents sont retirés (« the vert 100 g »). La recherche du mot « the » ne trouve donc que le deuxième produit. L’expression régulière extrait les poids 250, 100 et 200 grammes, que l’espace avant le « g » soit présent ou non.',
        'report_sentence' => null,
        'common_errors' => [
            'Laisser les dates en texte : le tri devient alphabétique et aucun calcul de durée n’est possible.',
            'Inverser jour et mois à la conversion (06/01 lu comme le 1er juin) : précisez toujours le format ou utilisez dmy en R.',
            'Utiliser les noms de jours ou de mois produits par la langue de l’ordinateur : le résultat change d’une machine à l’autre. Construisez vos propres libellés à partir des numéros.',
            'Comparer des libellés sans les nettoyer : « Lyon » et « lyon » sont alors deux catégories différentes.',
            'Oublier d’échapper l’antislash dans une expression régulière en R : on écrit "\\d" dans le code pour désigner un chiffre.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['objectif-manipuler', 'domaine-langages', 'etape-preparer', 'outil-pandas', 'outil-lubridate'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3'],
                'sample_output' => <<<'OUTPUT'
jour
lundi    180
Name: count, dtype: int64
mois
1    3970.0
2    4041.0
3    5021.2
4    4255.7
5    3016.2
Name: chiffre_affaires, dtype: float64
Durée couverte : 133 jours
Fin + 30 jours : 2025-06-18
['café moulu 250g', 'thé vert 100 g', 'chocolat noir 200g']
['cafe moulu 250g', 'the vert 100 g', 'chocolat noir 200g']
Contient 'the' : [False, True, False]
Poids (g) : [250, 100, 200]
OUTPUT,
                'code' => <<<'PY'
import unicodedata
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",")
ventes["date"] = pd.to_datetime(ventes["date"], format="%d/%m/%Y")

# Extraire des éléments de la date avec l'accesseur .dt
ventes["mois"] = ventes["date"].dt.month
jours = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"]
ventes["jour"] = ventes["date"].dt.dayofweek.map(lambda i: jours[i])  # 0 = lundi
print(ventes["jour"].value_counts())
print(ventes.groupby("mois")["chiffre_affaires"].sum().round(1))

# Différences de dates : nombre de jours depuis la première vente.
debut = ventes["date"].min()
ventes["jours_depuis_debut"] = (ventes["date"] - debut).dt.days
print("Durée couverte :", ventes["jours_depuis_debut"].max(), "jours")
print("Fin + 30 jours :", (ventes["date"].max() + pd.Timedelta(days=30)).date())

# Nettoyer du texte avec l'accesseur .str
produits = pd.Series(["  Café moulu 250g ", "THÉ VERT 100 G", "chocolat Noir 200g"])
propre = produits.str.strip().str.lower()
print(propre.tolist())
sans_accent = propre.map(
    lambda t: unicodedata.normalize("NFKD", t).encode("ascii", "ignore").decode()
)
print(sans_accent.tolist())
print("Contient 'the' :", sans_accent.str.contains("the").tolist())
# Extraire un motif : le nombre placé devant « g » (expression régulière).
print("Poids (g) :", propre.str.extract(r"(\d+)\s*g")[0].astype(int).tolist())
PY,
                'explanations' => [
                    ['title' => 'Charger et convertir la date', 'explanation' => 'unicodedata (module standard de Python) servira à retirer les accents. pd.to_datetime convertit le texte JJ/MM/AAAA en vraie date.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Extraire mois et jour de la semaine', 'explanation' => '.dt.month donne le numéro du mois ; .dt.dayofweek le numéro du jour, de 0 (lundi) à 6 (dimanche). On le traduit avec notre propre liste de noms, ce qui ne dépend pas de la langue de l’ordinateur. value_counts et groupby résument ensuite les ventes.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Calculer des écarts de dates', 'explanation' => 'La soustraction de deux dates donne une durée (Timedelta) ; .dt.days la convertit en nombre de jours. pd.Timedelta(days=30) ajoute 30 jours à une date.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Nettoyer le texte', 'explanation' => 'str.strip retire les espaces au début et à la fin, str.lower passe en minuscules. Pour les accents, normalize("NFKD") sépare chaque lettre de son accent, puis encode("ascii", "ignore") supprime les accents. str.contains teste la présence d’un mot.', 'line_start' => 20, 'line_end' => 28],
                    ['title' => 'Extraire un motif', 'explanation' => 'L’expression régulière (\d+)\s*g signifie : un ou plusieurs chiffres (capturés entre parenthèses), puis zéro ou plusieurs espaces, puis la lettre g. str.extract renvoie la partie capturée, convertie en entier avec astype(int).', 'line_start' => 29, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'format', 'role' => 'Modèle de la date dans le texte (%d jour, %m mois, %Y année).', 'effect_if_increased' => 'Sans format, pandas peut confondre jour et mois sur des dates comme 06/01.', 'starting_value' => '"%d/%m/%Y"'],
                    ['name' => 'pd.Timedelta(days=…)', 'role' => 'Durée ajoutée ou retirée à une date.', 'effect_if_increased' => 'Accepte aussi weeks, hours, minutes ; pour ajouter des mois, utilisez pd.DateOffset(months=…).', 'starting_value' => 'days=30'],
                    ['name' => '"NFKD"', 'role' => 'Forme de normalisation Unicode qui sépare lettres et accents.', 'effect_if_increased' => '"NFC" fait l’inverse (lettre et accent réunis) et ne permet donc pas de retirer les accents.', 'starting_value' => '"NFKD"'],
                    ['name' => 'Motif r"(\d+)\s*g"', 'role' => 'Expression régulière : \d un chiffre, + une ou plusieurs fois, \s un espace, * zéro ou plusieurs fois.', 'effect_if_increased' => 'Un motif trop large capture des nombres non voulus ; testez-le sur quelques exemples variés.', 'starting_value' => 'Le motif le plus simple qui convient'],
                ],
            ],
            [
                'slug' => 'r-lubridate',
                'language' => 'r',
                'libraries' => ['readr', 'lubridate', 'stringr'],
                'target_versions' => ['R 4.5.2', 'readr 2.1.6', 'lubridate 1.9.4', 'stringr 1.6.0'],
                'tested_versions' => ['R 4.5.2', 'readr 2.1.6', 'lubridate 1.9.4', 'stringr 1.6.0'],
                'sample_output' => <<<'OUTPUT'
jour
lundi
  180
     1      2      3      4      5
3970.0 4041.0 5021.2 4255.7 3016.2
Durée couverte : 133 jours
Fin + 30 jours : 2025-06-18
[1] "café moulu 250g"    "thé vert 100 g"     "chocolat noir 200g"
[1] "cafe moulu 250g"    "the vert 100 g"     "chocolat noir 200g"
Contient 'the' : FALSE TRUE FALSE
Poids (g) : 250 100 200
OUTPUT,
                'code' => <<<'R'
suppressPackageStartupMessages({
  library(readr)
  library(lubridate)
  library(stringr)
})
ventes <- read_delim("ventes_magasins.csv", delim = ";",
                     locale = locale(decimal_mark = ","), show_col_types = FALSE)
ventes$date <- dmy(ventes$date) # Jour, mois, année.

# Extraire des éléments de la date.
ventes$mois <- month(ventes$date)
jours <- c("lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche")
ventes$jour <- jours[wday(ventes$date, week_start = 1)] # 1 = lundi
print(table(jour = ventes$jour))
print(round(tapply(ventes$chiffre_affaires, ventes$mois, sum), 1))

# Différences de dates : nombre de jours depuis la première vente.
debut <- min(ventes$date)
ventes$jours_depuis_debut <- as.numeric(ventes$date - debut)
cat("Durée couverte :", max(ventes$jours_depuis_debut), "jours\n")
cat("Fin + 30 jours :", format(max(ventes$date) + days(30)), "\n")

# Nettoyer du texte avec stringr.
produits <- c("  Café moulu 250g ", "THÉ VERT 100 G", "chocolat Noir 200g")
propre <- str_to_lower(str_trim(produits))
print(propre)
sans_accent <- iconv(propre, from = "UTF-8", to = "ASCII//TRANSLIT")
print(sans_accent)
cat("Contient 'the' :", str_detect(sans_accent, "the"), "\n")
# Extraire un motif : le nombre placé devant « g » (expression régulière).
cat("Poids (g) :", as.integer(str_match(propre, "(\\d+)\\s*g")[, 2]), "\n")
R,
                'explanations' => [
                    ['title' => 'Charger et convertir la date', 'explanation' => 'lubridate simplifie les dates : dmy (day, month, year) convertit un texte écrit jour, puis mois, puis année, quel que soit le séparateur. stringr fournit des fonctions de texte aux noms cohérents (str_…).', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Extraire mois et jour de la semaine', 'explanation' => 'month donne le numéro du mois. wday avec week_start = 1 numérote les jours de 1 (lundi) à 7 (dimanche) ; ce numéro sert d’indice dans notre propre vecteur de noms, indépendant de la langue de l’ordinateur. table et tapply résument ensuite les ventes.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Calculer des écarts de dates', 'explanation' => 'La soustraction de deux dates donne une durée en jours, que as.numeric transforme en nombre. days(30) crée une durée de 30 jours que l’on ajoute à une date.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Nettoyer le texte', 'explanation' => 'str_trim retire les espaces au début et à la fin, str_to_lower passe en minuscules. iconv vers "ASCII//TRANSLIT" remplace chaque lettre accentuée par sa lettre simple. str_detect teste la présence d’un mot.', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Extraire un motif', 'explanation' => 'str_match applique l’expression régulière et renvoie une matrice : la colonne 1 contient le texte trouvé, la colonne 2 la partie capturée entre parenthèses. Dans le code R, l’antislash est doublé ("\\d").', 'line_start' => 30, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'dmy / ymd / mdy', 'role' => 'Fonctions de conversion selon l’ordre des éléments dans le texte.', 'effect_if_increased' => 'Une fonction qui ne correspond pas au fichier renvoie NA avec un avertissement.', 'starting_value' => 'dmy pour des dates françaises'],
                    ['name' => 'week_start', 'role' => 'Premier jour de la semaine pour wday.', 'effect_if_increased' => 'La valeur par défaut, 7, fait commencer la semaine le dimanche (convention américaine).', 'starting_value' => '1 (lundi)'],
                    ['name' => '"ASCII//TRANSLIT"', 'role' => 'Encodage cible de iconv, avec translittération des caractères accentués.', 'effect_if_increased' => 'Sans //TRANSLIT, les caractères accentués deviennent NA ; le résultat peut légèrement varier selon le système.', 'starting_value' => '"ASCII//TRANSLIT"'],
                    ['name' => 'Motif "(\\d+)\\s*g"', 'role' => 'Expression régulière : un ou plusieurs chiffres capturés, des espaces facultatifs, puis g.', 'effect_if_increased' => 'Un motif trop large capture des nombres non voulus ; testez-le sur quelques exemples variés.', 'starting_value' => 'Le motif le plus simple qui convient'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'exporter-donnees-modeles',
        'title' => 'Enregistrer des résultats et un modèle',
        'level' => 'debutant',
        'summary' => 'Écrire un tableau en CSV (format international ou français), sauvegarder un modèle entraîné avec joblib ou saveRDS, le recharger et vérifier qu’il prédit à l’identique.',
        'principle' => 'Un script de data science ne s’arrête pas à l’affichage : il faut conserver ses résultats. Pour un tableau, le CSV reste le format le plus partagé. Le format international utilise la virgule comme séparateur et le point comme décimale ; le format français (point-virgule et virgule décimale) s’ouvre directement dans un tableur configuré en français. Pour un modèle entraîné, on enregistre l’objet lui-même dans un fichier binaire : joblib (ou pickle) en Python, saveRDS en R. On peut ensuite le recharger dans un autre script, ou sur un serveur, sans refaire l’entraînement. C’est la première étape de la mise en production. Une bonne habitude consiste à relire immédiatement ce que l’on vient d’écrire et à vérifier que le tableau relu et les prédictions du modèle rechargé sont identiques aux originaux.',
        'when_to_use' => [
            'Vous voulez transmettre un tableau de résultats à un collègue ou à un tableur.',
            'L’entraînement d’un modèle est long et vous voulez le réutiliser plus tard sans le refaire.',
            'Vous préparez la mise en production d’un modèle : il doit être chargé par une application qui ne l’a pas entraîné.',
        ],
        'when_to_avoid' => [
            'Vous chargez un fichier pickle, joblib ou RDS d’origine inconnue : le chargement peut exécuter du code malveillant. Ne chargez que vos propres fichiers.',
            'Le modèle doit être utilisé avec une autre version de la librairie ou un autre langage : préférez un format d’échange (ONNX, PMML) ou réentraînez-le.',
            'Le tableau est très volumineux et sera relu par programme : un format binaire comme Parquet est plus rapide et conserve les types.',
        ],
        'result_reading' => 'Après suppression des 6 ventes incomplètes, le chiffre d’affaires total vaut 7554.51 euros à Lyon, 5525.53 à Marseille et 6338.5 à Toulouse. Le contenu du fichier français s’affiche tel qu’il est écrit sur le disque : points-virgules entre les colonnes et virgules décimales (7554,51). R entoure en plus les textes de guillemets ("Lyon"), ce qui est permis par le format CSV. Le tableau relu est identique au tableau d’origine (True, TRUE) : aucune information n’a été perdue. Le modèle rechargé prédit exactement les mêmes chiffres d’affaires que le modèle d’origine pour deux nouvelles ventes : 72.28 euros pour 30 articles à 2,50 euros et 172.36 euros pour 45 articles à 4 euros. Les deux langages ajustent la même régression linéaire et trouvent donc les mêmes prédictions.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier index=False en pandas ou row.names = FALSE en R : une colonne de numéros de lignes s’ajoute au fichier.',
            'Écrire un CSV international puis l’ouvrir dans un tableur français : tout s’affiche dans une seule colonne.',
            'Sauvegarder le modèle sans les étapes de préparation (mise à l’échelle, encodage) : le modèle rechargé reçoit des données brutes et se trompe. Sauvegardez le pipeline complet.',
            'Ne pas noter les versions des librairies : un modèle sauvegardé peut ne plus se charger après une mise à jour.',
            'Écraser un fichier de résultats existant sans le vouloir : utilisez des noms de fichiers explicites, par exemple datés.',
        ],
        'program_part' => 'Partie 15 : MLOps et mise en production',
        'visualization' => null,
        'taxonomies' => ['domaine-langages', 'objectif-manipuler', 'etape-charger', 'outil-pandas', 'outil-scikit-learn', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-joblib',
                'language' => 'python',
                'libraries' => ['pandas', 'scikit-learn', 'joblib'],
                'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'joblib 1.5.3'],
                'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'scikit-learn 1.9.0', 'joblib 1.5.3'],
                'sample_output' => <<<'OUTPUT'
magasin;chiffre_affaires
Lyon;7554,51
Marseille;5525,53
Toulouse;6338,5
Tableau relu identique : True
Prédictions avant : [ 72.28 172.36]
Prédictions après : [ 72.28 172.36]
Identiques : True
OUTPUT,
                'code' => <<<'PY'
import joblib
import pandas as pd
from sklearn.linear_model import LinearRegression

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",").dropna()
resume = ventes.groupby("magasin", as_index=False)["chiffre_affaires"].sum().round(2)

# 1. Enregistrer un tableau : format international, puis format français.
resume.to_csv("f05-resume-ventes.csv", index=False)
resume.to_csv("f05-resume-ventes-fr.csv", sep=";", decimal=",", index=False, encoding="utf-8")
with open("f05-resume-ventes-fr.csv", encoding="utf-8") as fichier:
    print(fichier.read(), end="")
relu = pd.read_csv("f05-resume-ventes-fr.csv", sep=";", decimal=",")
print("Tableau relu identique :", relu.equals(resume))

# 2. Entraîner un petit modèle, l'enregistrer puis le recharger.
modele = LinearRegression().fit(ventes[["quantite", "prix_unitaire"]], ventes["chiffre_affaires"])
joblib.dump(modele, "f05-modele-ca.joblib")
modele_recharge = joblib.load("f05-modele-ca.joblib")

# 3. Vérifier que le modèle rechargé prédit exactement la même chose.
nouvelles = pd.DataFrame({"quantite": [30, 45], "prix_unitaire": [2.5, 4.0]})
avant = modele.predict(nouvelles)
apres = modele_recharge.predict(nouvelles)
print("Prédictions avant :", avant.round(2))
print("Prédictions après :", apres.round(2))
print("Identiques :", (avant == apres).all())
PY,
                'explanations' => [
                    ['title' => 'Importer et préparer', 'explanation' => 'joblib enregistre des objets Python sur le disque ; il est installé avec scikit-learn et gère bien les gros tableaux NumPy. dropna retire les 6 ventes incomplètes, que le modèle ne pourrait pas utiliser. resume contient le chiffre d’affaires total par magasin.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Écrire le tableau en CSV', 'explanation' => 'to_csv écrit le fichier. index=False évite d’ajouter la colonne des numéros de lignes. Avec sep=";" et decimal=",", on obtient le format français. Les noms de fichiers sont relatifs : ils sont écrits à côté du script.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Relire et contrôler', 'explanation' => 'open lit le fichier comme du texte brut pour voir exactement ce qui a été écrit. read_csv le relit ensuite comme tableau ; equals vérifie qu’il est identique à l’original.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'Sauvegarder et recharger le modèle', 'explanation' => 'Une régression linéaire prédit le chiffre d’affaires à partir de la quantité et du prix. joblib.dump écrit le modèle entraîné dans un fichier, joblib.load le recharge dans une nouvelle variable.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Vérifier les prédictions', 'explanation' => 'On prédit deux nouvelles ventes avec les deux modèles. La comparaison == élément par élément, suivie de all(), confirme que les prédictions sont strictement identiques.', 'line_start' => 21, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'index', 'role' => 'Écrit ou non l’index (numéros de lignes) dans le fichier.', 'effect_if_increased' => 'True ajoute une première colonne sans nom, qui revient sous le nom « Unnamed: 0 » à la relecture.', 'starting_value' => 'False'],
                    ['name' => 'sep et decimal', 'role' => 'Séparateur de colonnes et symbole décimal du fichier écrit.', 'effect_if_increased' => '";" et "," produisent un fichier lisible par un tableur français ; gardez les valeurs par défaut pour un échange international.', 'starting_value' => '";" et "," pour un public français'],
                    ['name' => 'encoding', 'role' => 'Encodage des caractères écrits.', 'effect_if_increased' => '"utf-8-sig" ajoute une signature qui aide certaines versions d’Excel à reconnaître les accents.', 'starting_value' => '"utf-8"'],
                    ['name' => 'compress (joblib.dump)', 'role' => 'Niveau de compression du fichier du modèle, de 0 à 9 (non utilisé ici, 0 par défaut).', 'effect_if_increased' => 'Un niveau plus élevé réduit la taille du fichier mais ralentit l’écriture et la lecture.', 'starting_value' => '0 ou 3'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['R de base'],
                'target_versions' => ['R 4.5.2'],
                'tested_versions' => ['R 4.5.2'],
                'sample_output' => <<<'OUTPUT'
"magasin";"chiffre_affaires"
"Lyon";7554,51
"Marseille";5525,53
"Toulouse";6338,5
Tableau relu identique : TRUE
Prédictions avant : 72.28 172.36
Prédictions après : 72.28 172.36
Identiques : TRUE
OUTPUT,
                'code' => <<<'R'
ventes <- na.omit(read.csv2("ventes_magasins.csv", encoding = "UTF-8"))
resume <- aggregate(chiffre_affaires ~ magasin, data = ventes, FUN = sum)
resume$chiffre_affaires <- round(resume$chiffre_affaires, 2)

# 1. Enregistrer un tableau : format international, puis format français.
write.csv(resume, "f05-resume-ventes.csv", row.names = FALSE, fileEncoding = "UTF-8")
write.csv2(resume, "f05-resume-ventes-fr.csv", row.names = FALSE, fileEncoding = "UTF-8")
writeLines(readLines("f05-resume-ventes-fr.csv", encoding = "UTF-8"))
relu <- read.csv2("f05-resume-ventes-fr.csv", encoding = "UTF-8")
cat("Tableau relu identique :", isTRUE(all.equal(relu, resume)), "\n")

# 2. Entraîner un petit modèle, l'enregistrer puis le recharger.
modele <- lm(chiffre_affaires ~ quantite + prix_unitaire, data = ventes)
saveRDS(modele, "f05-modele-ca.rds")
modele_recharge <- readRDS("f05-modele-ca.rds")

# 3. Vérifier que le modèle rechargé prédit exactement la même chose.
nouvelles <- data.frame(quantite = c(30, 45), prix_unitaire = c(2.5, 4.0))
avant <- predict(modele, nouvelles)
apres <- predict(modele_recharge, nouvelles)
cat("Prédictions avant :", round(avant, 2), "\n")
cat("Prédictions après :", round(apres, 2), "\n")
cat("Identiques :", identical(avant, apres), "\n")
R,
                'explanations' => [
                    ['title' => 'Lire et résumer', 'explanation' => 'read.csv2 lit le fichier français, na.omit retire les 6 ventes incomplètes. aggregate calcule le chiffre d’affaires total par magasin avec la formule chiffre_affaires ~ magasin.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Écrire le tableau en CSV', 'explanation' => 'write.csv écrit au format international, write.csv2 au format français (point-virgule et virgule décimale). row.names = FALSE évite la colonne des numéros de lignes. Les noms de fichiers sont relatifs : ils sont écrits à côté du script.', 'line_start' => 5, 'line_end' => 7],
                    ['title' => 'Relire et contrôler', 'explanation' => 'readLines lit le fichier comme du texte brut et writeLines l’affiche ligne par ligne. read.csv2 le relit comme tableau ; all.equal compare les deux tableaux et isTRUE transforme le résultat en TRUE ou FALSE.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Sauvegarder et recharger le modèle', 'explanation' => 'lm ajuste une régression linéaire du chiffre d’affaires sur la quantité et le prix. saveRDS écrit un seul objet R dans un fichier .rds ; readRDS le recharge sous le nom de votre choix.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Vérifier les prédictions', 'explanation' => 'predict calcule les prédictions des deux modèles pour deux nouvelles ventes. identical vérifie qu’elles sont strictement égales, jusqu’au dernier chiffre.', 'line_start' => 17, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'row.names', 'role' => 'Écrit ou non les noms de lignes dans le fichier.', 'effect_if_increased' => 'TRUE (par défaut) ajoute une première colonne de numéros, souvent gênante à la relecture.', 'starting_value' => 'FALSE'],
                    ['name' => 'fileEncoding', 'role' => 'Encodage du fichier écrit.', 'effect_if_increased' => 'Sans lui, R peut utiliser l’encodage du système et abîmer les accents sur certaines machines.', 'starting_value' => '"UTF-8"'],
                    ['name' => 'write.csv / write.csv2', 'role' => 'Choix du format : international ou français.', 'effect_if_increased' => 'write.csv2 convient à un tableur français ; write.csv aux autres outils et programmes.', 'starting_value' => 'Selon le destinataire'],
                    ['name' => 'compress (saveRDS)', 'role' => 'Compression du fichier .rds (non modifiée ici, TRUE par défaut).', 'effect_if_increased' => 'FALSE accélère l’écriture d’un gros objet mais produit un fichier plus lourd.', 'starting_value' => 'TRUE'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['charger-csv', 'bases-python-r', 'precedente'],
    ['charger-csv', 'premier-contact-dataset', 'suivante'],
    ['charger-csv', 'manipuler-tableau', 'suivante'],
    ['bases-python-r', 'fonctions-r-python', 'suivante'],
    ['bases-python-r', 'charger-csv', 'suivante'],
    ['fonctions-r-python', 'bases-python-r', 'precedente'],
    ['fonctions-r-python', 'manipuler-tableau', 'suivante'],
    ['manipuler-tableau', 'charger-csv', 'precedente'],
    ['manipuler-tableau', 'agreger-grouper', 'suivante'],
    ['agreger-grouper', 'manipuler-tableau', 'precedente'],
    ['agreger-grouper', 'joindre-tables', 'suivante'],
    ['agreger-grouper', 'tableaux-croises', 'alternative'],
    ['joindre-tables', 'agreger-grouper', 'precedente'],
    ['joindre-tables', 'restructurer-tableau', 'suivante'],
    ['restructurer-tableau', 'joindre-tables', 'precedente'],
    ['restructurer-tableau', 'dates-chaines-caracteres', 'suivante'],
    ['dates-chaines-caracteres', 'charger-csv', 'precedente'],
    ['dates-chaines-caracteres', 'doublons-incoherences', 'suivante'],
    ['dates-chaines-caracteres', 'manipuler-dates-series', 'suivante'],
    ['exporter-donnees-modeles', 'charger-csv', 'precedente'],
    ['exporter-donnees-modeles', 'pipelines-preparation', 'suivante'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
