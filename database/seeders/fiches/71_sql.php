<?php

// Lot 71 : SQL (requêtes, agrégations, jointures, CTE, fenêtrage, modélisation, optimisation), sept fiches.
// Code non exécuté : la machine de vérification n'a pas de serveur PostgreSQL.
// Schéma commun à toutes les fiches : une petite boutique (clients, produits, commandes),
// créé dans la première fiche et rappelé en commentaire dans les suivantes.

$partie = 'Partie 2 : Langages Python, R et SQL';

$fiches = [
    [
        'slug' => 'sql-select-where-order-by',
        'title' => 'Requêtes SQL de base : SELECT, WHERE, ORDER BY',
        'level' => 'debutant',
        'summary' => 'Créer une petite base (clients, produits, commandes) puis l’interroger : choisir des colonnes avec SELECT, filtrer avec WHERE, trier avec ORDER BY et limiter avec LIMIT.',
        'principle' => 'Une base de données relationnelle range les informations dans des tables : une ligne par élément (un client, une commande), une colonne par caractéristique (nom, ville, montant). SQL (Structured Query Language, langage de requêtes structuré) est le langage qui sert à créer ces tables et à les interroger. Une requête de lecture se construit toujours dans le même ordre : SELECT dit quelles colonnes afficher, FROM dit dans quelle table chercher, WHERE garde seulement les lignes qui respectent une condition, ORDER BY trie le résultat et LIMIT en garde les premières lignes. La base exécute la requête et renvoie un nouveau tableau, sans modifier les données stockées. Cette fiche crée le schéma de boutique utilisé dans toutes les fiches SQL suivantes : 5 clients, 5 produits et 11 commandes, dont une passée sans compte client.',
        'when_to_use' => [
            'Vos données sont stockées dans une base (PostgreSQL, MySQL, SQLite, SQL Server) et vous voulez en extraire une partie.',
            'Vous voulez filtrer et trier avant de charger les données dans Python ou R, pour ne rapatrier que les lignes utiles.',
            'Vous devez répondre vite à une question simple : quels clients habitent à Lyon, quelles commandes dépassent 10 euros.',
        ],
        'when_to_avoid' => [
            'Les données tiennent dans un petit fichier CSV que vous analysez seul : pandas ou dplyr suffisent, sans base à installer.',
            'Vous avez besoin de totaux ou de moyennes par groupe : il faut alors GROUP BY (fiche suivante), pas seulement WHERE.',
            'L’information est répartie dans plusieurs tables : une requête sur une seule table ne suffit pas, il faut une jointure.',
        ],
        'result_reading' => 'Chaque SELECT renvoie un tableau. Avec les données d’exemple, la requête 1 renvoie 2 lignes (Alice Martin et Chloé Durand, les deux clientes lyonnaises) et 2 colonnes. La requête 2 renvoie 4 commandes (numéros 6, 3, 2 et 5), rangées du montant le plus élevé (28.00) au plus faible (13.50). La requête 3 renvoie 3 produits : Thé vert, Shampoing puis Café moulu. La requête 4 renvoie une seule ligne, la commande 11, dont la colonne id_client est vide (NULL). Si une requête ne renvoie aucune ligne alors que vous en attendiez, vérifiez l’orthographe exacte des valeurs texte (majuscules, accents) : « lyon » n’est pas égal à « Lyon ». En Python, le premier print montre un DataFrame de 2 lignes, le deuxième un DataFrame de 4 lignes, puis deux lignes de texte (Savon et Café moulu). SQLite affiche parfois 9 au lieu de 9.00 : il ne garde pas les zéros après la virgule, la valeur est la même.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire WHERE id_client = NULL : cette condition n’est jamais vraie. Une valeur manquante se teste avec IS NULL ou IS NOT NULL.',
            'Oublier ORDER BY en pensant que les lignes sortent dans l’ordre d’insertion : sans tri explicite, l’ordre n’est pas garanti.',
            'Mélanger AND et OR sans parenthèses : AND est évalué avant OR, ce qui change le filtre. Ajoutez des parenthèses dès qu’il y a les deux.',
            'Utiliser des guillemets doubles pour une valeur texte : en SQL standard, la valeur s’écrit entre apostrophes droites, les guillemets doubles désignent un nom de colonne.',
            'Construire une requête en collant du texte saisi par un utilisateur (concaténation) : utilisez des paramètres (? ou :nom) pour éviter les injections SQL.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-charger', 'outil-sql', 'outil-postgresql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Schéma commun de la boutique, réutilisé dans toutes les fiches SQL.
CREATE TABLE clients (
    id_client        INTEGER PRIMARY KEY,
    nom              VARCHAR(50) NOT NULL,
    ville            VARCHAR(50) NOT NULL,
    date_inscription DATE NOT NULL
);
CREATE TABLE produits (
    id_produit INTEGER PRIMARY KEY,
    nom        VARCHAR(50) NOT NULL,
    categorie  VARCHAR(30) NOT NULL,
    prix       NUMERIC(6, 2) NOT NULL
);
CREATE TABLE commandes (
    id_commande   INTEGER PRIMARY KEY,
    id_client     INTEGER REFERENCES clients (id_client),
    id_produit    INTEGER NOT NULL REFERENCES produits (id_produit),
    date_commande DATE NOT NULL,
    quantite      INTEGER NOT NULL,
    montant       NUMERIC(8, 2) NOT NULL
);
INSERT INTO clients VALUES
    (1, 'Alice Martin', 'Lyon', '2024-01-15'), (2, 'Bruno Petit', 'Paris', '2024-02-03'),
    (3, 'Chloé Durand', 'Lyon', '2024-03-20'), (4, 'David Moreau', 'Marseille', '2024-05-11'),
    (5, 'Emma Leroy', 'Paris', '2024-06-30');
INSERT INTO produits VALUES
    (1, 'Café moulu', 'Épicerie', 4.50), (2, 'Thé vert', 'Épicerie', 6.00),
    (3, 'Savon', 'Hygiène', 3.20), (4, 'Jus de pomme', 'Boissons', 2.80),
    (5, 'Shampoing', 'Hygiène', 5.90);
INSERT INTO commandes VALUES
    (1, 1, 1, '2025-01-05', 2, 9.00),  (2, 2, 3, '2025-01-12', 5, 16.00),
    (3, 1, 4, '2025-01-20', 6, 16.80), (4, 3, 2, '2025-02-02', 1, 6.00),
    (5, 2, 1, '2025-02-14', 3, 13.50), (6, 4, 4, '2025-02-21', 10, 28.00),
    (7, 1, 2, '2025-03-03', 2, 12.00), (8, 3, 3, '2025-03-15', 4, 12.80),
    (9, 2, 4, '2025-03-28', 4, 11.20), (10, 4, 1, '2025-04-02', 1, 4.50),
    (11, NULL, 3, '2025-04-10', 2, 6.40);
-- Requête 1 : clients lyonnais (colonnes choisies, une seule condition).
SELECT nom, date_inscription FROM clients WHERE ville = 'Lyon';
-- Requête 2 : commandes d'au moins 10 euros avant mars, de la plus chère à la moins chère.
SELECT id_commande, date_commande, montant FROM commandes
WHERE montant >= 10 AND date_commande < '2025-03-01'
ORDER BY montant DESC;
-- Requête 3 : les 3 produits les plus chers de deux catégories.
SELECT nom, categorie, prix FROM produits
WHERE categorie IN ('Épicerie', 'Hygiène')
ORDER BY prix DESC LIMIT 3;
-- Requête 4 : commandes passées sans compte client (valeur manquante).
SELECT * FROM commandes WHERE id_client IS NULL;
SQL,
                'explanations' => [
                    ['title' => 'Créer les tables clients et produits', 'explanation' => 'CREATE TABLE déclare une table, ses colonnes et leur type : INTEGER pour un entier, VARCHAR(50) pour un texte de 50 caractères au plus, DATE pour une date, NUMERIC(6, 2) pour un nombre exact à 2 décimales (adapté aux prix). PRIMARY KEY (clé primaire) désigne la colonne qui identifie chaque ligne de façon unique. NOT NULL interdit les cases vides.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Créer la table commandes et ses liens', 'explanation' => 'Chaque commande indique le client et le produit concernés. REFERENCES crée une clé étrangère : la base refusera une commande qui pointe vers un client ou un produit inexistant. id_client n’a pas NOT NULL, car une commande peut être passée sans compte client. montant conserve le prix payé le jour de la commande.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Insérer les données d’exemple', 'explanation' => 'INSERT INTO … VALUES ajoute des lignes, dans l’ordre des colonnes déclarées. Une seule instruction peut insérer plusieurs lignes séparées par des virgules. Les textes et les dates s’écrivent entre apostrophes droites, au format AAAA-MM-JJ pour les dates. La commande 11 a NULL comme client : c’est la valeur manquante en SQL.', 'line_start' => 22, 'line_end' => 36],
                    ['title' => 'Requête 1 : choisir des colonnes et filtrer', 'explanation' => 'SELECT liste les colonnes voulues, FROM la table, WHERE la condition. Seules les lignes où ville vaut exactement Lyon sont gardées. Le point-virgule termine l’instruction.', 'line_start' => 37, 'line_end' => 38],
                    ['title' => 'Requête 2 : combiner des conditions et trier', 'explanation' => 'AND exige que les deux conditions soient vraies. La comparaison de dates fonctionne car le format AAAA-MM-JJ se compare dans l’ordre chronologique. ORDER BY montant DESC trie du plus grand au plus petit ; ASC (valeur par défaut) trie dans l’ordre croissant.', 'line_start' => 39, 'line_end' => 42],
                    ['title' => 'Requête 3 : une liste de valeurs et une limite', 'explanation' => 'IN remplace plusieurs OR : categorie IN (…) est vrai si la catégorie fait partie de la liste. LIMIT 3 garde les trois premières lignes après le tri, ce qui donne un « top 3 ». Sans ORDER BY, LIMIT renverrait trois lignes quelconques.', 'line_start' => 43, 'line_end' => 46],
                    ['title' => 'Requête 4 : repérer les valeurs manquantes', 'explanation' => 'SELECT * renvoie toutes les colonnes. IS NULL est la seule façon correcte de tester une valeur manquante : une comparaison avec = NULL ne renvoie jamais rien.', 'line_start' => 47, 'line_end' => 48],
                ],
                'parameters' => [
                    ['name' => 'WHERE', 'role' => 'Condition que chaque ligne doit vérifier pour apparaître dans le résultat.', 'effect_if_increased' => 'Plus la condition est stricte (plusieurs AND), moins il reste de lignes ; avec OR, le résultat s’élargit.', 'starting_value' => 'Une condition simple, par exemple ville = ’Lyon’'],
                    ['name' => 'ORDER BY … DESC', 'role' => 'Trie le résultat selon une ou plusieurs colonnes.', 'effect_if_increased' => 'Ajouter une deuxième colonne départage les égalités de la première ; DESC inverse l’ordre.', 'starting_value' => 'ORDER BY sur la colonne qui vous intéresse, ASC par défaut'],
                    ['name' => 'LIMIT', 'role' => 'Nombre maximal de lignes renvoyées, après le tri.', 'effect_if_increased' => 'Une limite plus grande renvoie plus de lignes ; sans LIMIT, toutes les lignes sont renvoyées.', 'starting_value' => '10 pour jeter un œil à une grande table'],
                    ['name' => 'NUMERIC(6, 2)', 'role' => 'Type numérique exact : 6 chiffres au total dont 2 après la virgule.', 'effect_if_increased' => 'Plus de chiffres permet de stocker de plus grands montants ; un type flottant (REAL) introduirait de petites erreurs d’arrondi.', 'starting_value' => 'NUMERIC(8, 2) pour des montants en euros'],
                ],
            ],
            [
                'slug' => 'python-sqlite3',
                'language' => 'python',
                'libraries' => ['sqlite3', 'pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'PY'
import sqlite3
import pandas as pd

# Base créée avec le script SQL de cette fiche : sqlite3 boutique.db < boutique.sql
con = sqlite3.connect("boutique.db")

# 1. Une condition simple, valeur passée en paramètre (?).
lyonnais = pd.read_sql_query(
    "SELECT nom, date_inscription FROM clients WHERE ville = ?", con, params=("Lyon",)
)
print(lyonnais)

# 2. Deux conditions et un tri, avec des paramètres nommés (:seuil, :fin).
requete = """
SELECT id_commande, date_commande, montant
FROM commandes
WHERE montant >= :seuil AND date_commande < :fin
ORDER BY montant DESC
"""
grosses = pd.read_sql_query(requete, con, params={"seuil": 10, "fin": "2025-03-01"})
print(grosses)

# 3. Sans pandas : le curseur sqlite3 renvoie des tuples.
cur = con.execute("SELECT nom, prix FROM produits WHERE prix BETWEEN ? AND ? ORDER BY prix", (3, 5))
for nom, prix in cur.fetchall():
    print(nom, prix)

con.close()
PY,
                'explanations' => [
                    ['title' => 'Se connecter à la base', 'explanation' => 'sqlite3 fait partie de Python : rien à installer. SQLite stocke toute la base dans un seul fichier, ici boutique.db, créé en exécutant le script SQL de la fiche (avec l’outil en ligne de commande sqlite3, ou en Python avec con.executescript). connect ouvre ce fichier et renvoie une connexion.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Lire le résultat d’une requête dans un DataFrame', 'explanation' => 'pd.read_sql_query exécute la requête sur la connexion et range le résultat dans un DataFrame pandas. Le ? est un emplacement de paramètre : la valeur Lyon est transmise à part, dans un tuple (d’où la virgule dans ("Lyon",)).', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Écrire une requête sur plusieurs lignes', 'explanation' => 'Les triples guillemets permettent d’écrire la requête lisiblement sur plusieurs lignes. :seuil et :fin sont des paramètres nommés, remplis par le dictionnaire params. Cette méthode évite de coller des valeurs dans le texte de la requête.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Utiliser le curseur sans pandas', 'explanation' => 'con.execute renvoie un curseur ; fetchall récupère toutes les lignes sous forme de liste de tuples, que l’on parcourt avec une boucle. BETWEEN 3 AND 5 inclut les deux bornes.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Fermer la connexion', 'explanation' => 'close libère le fichier de la base. C’est une bonne habitude, surtout si un autre programme doit ensuite écrire dans la base.', 'line_start' => 28, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'params', 'role' => 'Valeurs à insérer à la place des ? (tuple) ou des :nom (dictionnaire).', 'effect_if_increased' => 'Changer la valeur change le filtre sans réécrire la requête ; c’est aussi la protection contre les injections SQL.', 'starting_value' => '("Lyon",) ou {"seuil": 10}'],
                    ['name' => 'con (connexion)', 'role' => 'Lien ouvert vers la base, passé à read_sql_query.', 'effect_if_increased' => 'Pour PostgreSQL, on passe une connexion SQLAlchemy à la place, la requête reste la même.', 'starting_value' => 'sqlite3.connect("boutique.db")'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'sql-group-by-having',
        'title' => 'Agréger en SQL : GROUP BY, HAVING, COUNT, AVG',
        'level' => 'debutant',
        'summary' => 'Résumer une table avec COUNT, SUM et AVG, calculer ces résumés par groupe avec GROUP BY, et filtrer les groupes avec HAVING.',
        'principle' => 'Une fonction d’agrégation transforme plusieurs lignes en une seule valeur : COUNT compte, SUM additionne, AVG fait la moyenne, MIN et MAX donnent les extrêmes. Sans GROUP BY, elle résume toute la table en une ligne. Avec GROUP BY, la base forme d’abord des groupes de lignes qui partagent la même valeur (par exemple le même client), puis calcule le résumé dans chaque groupe : on obtient une ligne par groupe. WHERE et HAVING filtrent tous deux, mais pas au même moment : WHERE trie les lignes avant le regroupement, HAVING trie les groupes après le calcul. Attention aux valeurs manquantes : COUNT(*) compte toutes les lignes, alors que COUNT(colonne) ignore les NULL.',
        'when_to_use' => [
            'Calculer des indicateurs par catégorie : chiffre d’affaires par produit, panier moyen par client, nombre de commandes par mois.',
            'Réduire une très grande table à un petit tableau de synthèse avant de le charger dans Python ou R.',
            'Repérer des groupes qui dépassent un seuil (clients fidèles, produits peu vendus) avec HAVING.',
        ],
        'when_to_avoid' => [
            'Vous voulez garder le détail de chaque ligne à côté du total de son groupe : une fonction de fenêtrage (OVER) est plus adaptée.',
            'Les indicateurs viennent de plusieurs tables : faites d’abord la jointure, sinon le regroupement porte sur des identifiants sans libellé.',
            'Vous voulez une statistique que SQL ne calcule pas simplement (médiane exacte selon la base, écart interquartile, test statistique) : agrégez dans pandas ou R.',
        ],
        'result_reading' => 'La requête 1 renvoie une seule ligne. Avec les données d’exemple, vous devez lire 11 commandes au total mais seulement 10 avec un client, car COUNT(id_client) ignore la commande 11 dont le client est NULL ; 4 clients distincts ; un chiffre d’affaires de 136.20 et un panier moyen de 12.38. La requête 2 renvoie 4 lignes, une par produit commandé : le Jus de pomme arrive en tête (56.00, 20 unités), puis le Savon (35.20), le Café moulu (27.00) et le Thé vert (18.00). Le Shampoing n’apparaît pas, car aucune commande ne le contient. La requête 3 renvoie 2 lignes : le client 2 (3 commandes, panier moyen 13.57) puis le client 1 (3 commandes, 12.60). En R, le premier tableau a une ligne, le deuxième deux lignes, et le calcul fait avec aggregate doit retrouver les mêmes clients 1 et 2. Si un groupe NULL apparaît dans un GROUP BY, c’est qu’une valeur manque dans la colonne de regroupement.',
        'report_sentence' => null,
        'common_errors' => [
            'Mettre dans SELECT une colonne qui n’est ni dans GROUP BY ni dans une fonction d’agrégation : PostgreSQL refuse la requête (SQLite l’accepte et renvoie une valeur prise au hasard dans le groupe).',
            'Écrire une condition sur un agrégat dans WHERE (WHERE COUNT(*) >= 3) : c’est interdit, ce filtre se place dans HAVING.',
            'Confondre COUNT(*) et COUNT(colonne) : le second ignore les valeurs manquantes et donne un nombre plus petit.',
            'Oublier qu’AVG ignore les NULL : la moyenne porte alors sur les seules valeurs renseignées, ce qui peut fausser l’interprétation.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-preparer', 'outil-sql', 'outil-postgresql', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Schéma de la boutique (créé dans la fiche « Requêtes SQL de base ») :
-- clients(id_client, nom, ville, date_inscription)
-- produits(id_produit, nom, categorie, prix)
-- commandes(id_commande, id_client, id_produit, date_commande, quantite, montant)

-- 1. Agrégat sur toute la table : une seule ligne de résultat.
SELECT COUNT(*)                  AS nb_commandes,
       COUNT(id_client)          AS nb_avec_client,
       COUNT(DISTINCT id_client) AS nb_clients_distincts,
       SUM(montant)              AS chiffre_affaires,
       ROUND(AVG(montant), 2)    AS panier_moyen
FROM commandes;

-- 2. Une ligne par produit : nombre de commandes, quantités et chiffre d'affaires.
SELECT id_produit,
       COUNT(*)      AS nb_commandes,
       SUM(quantite) AS quantite_totale,
       SUM(montant)  AS chiffre_affaires
FROM commandes
GROUP BY id_produit
ORDER BY chiffre_affaires DESC;

-- 3. WHERE filtre les lignes avant le regroupement, HAVING filtre les groupes après.
SELECT id_client,
       COUNT(*)               AS nb_commandes,
       ROUND(AVG(montant), 2) AS panier_moyen
FROM commandes
WHERE id_client IS NOT NULL
GROUP BY id_client
HAVING COUNT(*) >= 3
ORDER BY panier_moyen DESC;
SQL,
                'explanations' => [
                    ['title' => 'Rappel du schéma', 'explanation' => 'Les commentaires (lignes qui commencent par deux tirets) rappellent les trois tables créées dans la première fiche SQL. Exécutez d’abord ce script de création si votre base est vide.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Résumer toute la table', 'explanation' => 'Sans GROUP BY, chaque fonction d’agrégation résume toutes les lignes : le résultat tient en une ligne. COUNT(*) compte les lignes, COUNT(id_client) les lignes où le client est renseigné, COUNT(DISTINCT id_client) le nombre de clients différents. ROUND(…, 2) arrondit la moyenne à deux décimales. AS donne un nom lisible à chaque colonne calculée.', 'line_start' => 6, 'line_end' => 12],
                    ['title' => 'Regrouper par produit', 'explanation' => 'GROUP BY id_produit forme un groupe par produit ; les fonctions SUM et COUNT sont calculées dans chaque groupe. La colonne id_produit peut figurer dans SELECT car elle sert au regroupement. ORDER BY peut utiliser le nom donné avec AS.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Filtrer avant et après le regroupement', 'explanation' => 'WHERE id_client IS NOT NULL retire la commande sans client avant de former les groupes. HAVING COUNT(*) >= 3 garde ensuite les seuls groupes (clients) qui ont au moins trois commandes. L’ordre d’écriture est imposé : WHERE, GROUP BY, HAVING, ORDER BY.', 'line_start' => 23, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'GROUP BY', 'role' => 'Colonnes qui définissent les groupes ; une ligne de résultat par combinaison de valeurs.', 'effect_if_increased' => 'Ajouter une colonne (par exemple id_client, id_produit) crée des groupes plus fins et plus de lignes.', 'starting_value' => 'Une seule colonne de catégorie'],
                    ['name' => 'HAVING', 'role' => 'Condition appliquée aux groupes, après le calcul des agrégats.', 'effect_if_increased' => 'Un seuil plus élevé (COUNT(*) >= 5) garde moins de groupes.', 'starting_value' => 'COUNT(*) >= 3'],
                    ['name' => 'COUNT(DISTINCT …)', 'role' => 'Compte les valeurs différentes d’une colonne, en ignorant les NULL.', 'effect_if_increased' => 'Sans DISTINCT, chaque ligne est comptée, même si la valeur se répète.', 'starting_value' => 'COUNT(DISTINCT id_client)'],
                    ['name' => 'ROUND(x, 2)', 'role' => 'Arrondit un résultat au nombre de décimales indiqué.', 'effect_if_increased' => 'Plus de décimales donne plus de précision affichée, sans changer le calcul.', 'starting_value' => '2 pour des montants'],
                ],
            ],
            [
                'slug' => 'r-dbi',
                'language' => 'r',
                'libraries' => ['DBI', 'RSQLite'],
                'target_versions' => ['R 4.4', 'DBI 1.2', 'RSQLite 2.3'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(DBI))

# Connexion à la base SQLite créée dans la fiche « Requêtes SQL de base ».
con <- dbConnect(RSQLite::SQLite(), "boutique.db")

# Agrégat global : une seule ligne de résultat.
global <- dbGetQuery(con, "
  SELECT COUNT(*) AS nb_commandes, COUNT(id_client) AS nb_avec_client,
         SUM(montant) AS chiffre_affaires, ROUND(AVG(montant), 2) AS panier_moyen
  FROM commandes")
print(global)

# GROUP BY et HAVING, avec un seuil passé en paramètre (?).
par_client <- dbGetQuery(con, "
  SELECT id_client, COUNT(*) AS nb_commandes, ROUND(AVG(montant), 2) AS panier_moyen
  FROM commandes
  WHERE id_client IS NOT NULL
  GROUP BY id_client
  HAVING COUNT(*) >= ?
  ORDER BY panier_moyen DESC", params = list(3))
print(par_client)

# Même calcul en R de base, pour contrôler le résultat de la base.
commandes <- dbReadTable(con, "commandes")
nb <- aggregate(montant ~ id_client, data = commandes, FUN = length)
names(nb)[2] <- "nb_commandes"
print(nb[nb$nb_commandes >= 3, ])

dbDisconnect(con)
RCODE,
                'explanations' => [
                    ['title' => 'Se connecter avec DBI', 'explanation' => 'DBI est l’interface commune de R pour toutes les bases de données ; RSQLite en est le pilote pour SQLite (pour PostgreSQL, on utiliserait RPostgres::Postgres() avec les mêmes fonctions). dbConnect ouvre le fichier boutique.db. La notation RSQLite::SQLite() appelle la fonction sans charger tout le package.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Exécuter un agrégat global', 'explanation' => 'dbGetQuery envoie la requête à la base et renvoie un data.frame. La requête est écrite sur plusieurs lignes à l’intérieur d’une chaîne de caractères. Dans un script lancé avec Rscript, il faut print pour afficher le résultat.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Regrouper avec un paramètre', 'explanation' => 'Le ? de HAVING est remplacé par la valeur fournie dans params = list(3). On peut ainsi changer le seuil sans retoucher le texte SQL. Le résultat contient une ligne par client retenu.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Contrôler en R de base', 'explanation' => 'dbReadTable rapatrie toute la table dans R. aggregate(montant ~ id_client, FUN = length) compte les lignes par client ; les commandes sans client (NA) sont écartées automatiquement. On renomme la colonne calculée, puis on garde les clients d’au moins trois commandes : les deux méthodes doivent concorder.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Fermer la connexion', 'explanation' => 'dbDisconnect ferme proprement la connexion. Sans cela, R affiche un avertissement lorsque la connexion est détruite.', 'line_start' => 29, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => 'params', 'role' => 'Liste des valeurs qui remplacent les ? de la requête, dans l’ordre.', 'effect_if_increased' => 'Changer la valeur (list(2)) modifie le seuil sans réécrire la requête.', 'starting_value' => 'list(3)'],
                    ['name' => 'FUN = length', 'role' => 'Fonction appliquée à chaque groupe par aggregate ; length compte les éléments.', 'effect_if_increased' => 'FUN = mean ou FUN = sum donneraient la moyenne ou la somme des montants, comme AVG et SUM.', 'starting_value' => 'length pour reproduire COUNT(*)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'sql-jointures',
        'title' => 'Jointures SQL : INNER, LEFT, RIGHT, FULL',
        'level' => 'debutant',
        'summary' => 'Relier deux tables par une colonne commune et comprendre quelles lignes chaque jointure garde : INNER (les correspondances), LEFT et RIGHT (tout un côté), FULL (tout).',
        'principle' => 'Une jointure assemble deux tables en mettant côte à côte les lignes qui se correspondent, selon une condition écrite après ON (ici : même id_client). Imaginez deux cercles qui se chevauchent : le cercle de gauche contient les clients, celui de droite les commandes, et la zone commune les commandes dont le client existe. INNER JOIN garde uniquement la zone commune. LEFT JOIN garde tout le cercle de gauche : un client sans commande apparaît quand même, avec des cases vides (NULL) du côté des commandes. RIGHT JOIN fait l’inverse et garde toutes les commandes, même celle qui n’a pas de client. FULL JOIN garde les deux cercles en entier. Dans nos données, Emma Leroy n’a aucune commande et la commande 11 n’a pas de client : ces deux lignes permettent de voir la différence entre les jointures.',
        'when_to_use' => [
            'L’information utile est répartie dans plusieurs tables : le nom du client dans clients, le montant dans commandes.',
            'Vous cherchez les éléments sans correspondance (clients sans commande, commandes orphelines) avec un LEFT JOIN suivi d’un test IS NULL.',
            'Vous voulez compter par groupe en gardant les groupes vides à zéro (LEFT JOIN puis COUNT).',
        ],
        'when_to_avoid' => [
            'La clé de jointure n’est pas unique d’un côté alors que vous pensiez le contraire : les lignes se multiplient et les totaux sont faussés.',
            'Vous voulez seulement savoir si une correspondance existe, sans récupérer de colonne : EXISTS (fiche sur les sous-requêtes) est plus clair et évite les doublons.',
            'Les deux tables ont des clés de types différents (texte d’un côté, entier de l’autre) : convertissez d’abord, sinon la jointure échoue ou ne trouve rien.',
        ],
        'result_reading' => 'Comptez les lignes de chaque résultat, c’est le meilleur contrôle. Avec les données d’exemple : la requête 1 (INNER JOIN) renvoie 10 lignes, car la commande 11 sans client disparaît ; la requête 2 (LEFT JOIN) renvoie 11 lignes, dont une pour Emma Leroy avec id_commande et montant vides ; la requête 3 (RIGHT JOIN) renvoie 11 lignes, dont la commande 11 avec un nom vide ; la requête 4 (FULL JOIN) renvoie 12 lignes, avec à la fois Emma et la commande 11. La requête 5 renvoie 10 lignes (une par commande rattachée à un client) avec le nom du produit. La requête 6 renvoie 5 lignes, une par client, et Emma Leroy y figure avec 0 commande et un total de 0. Si une jointure renvoie beaucoup plus de lignes que la plus grande des deux tables, la condition ON est incomplète ou la clé n’est pas unique. En Python, les deux premières formes doivent avoir 11 lignes, et le décompte de _merge doit afficher 10 lignes both, 1 left_only (Emma) et 1 right_only (la commande 11).',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier la condition ON ou la mettre sur la mauvaise colonne : chaque ligne est associée à toutes les lignes de l’autre table (produit cartésien).',
            'Faire un LEFT JOIN puis filtrer sur une colonne de la table de droite dans WHERE : les lignes sans correspondance (NULL) disparaissent et la jointure redevient un INNER JOIN. Placez ce filtre dans ON.',
            'Utiliser COUNT(*) après un LEFT JOIN : un client sans commande compte 1 au lieu de 0. Comptez une colonne de la table de droite, COUNT(co.id_commande).',
            'Ne pas préfixer les colonnes : nom existe dans clients et dans produits, la base signale alors une colonne ambiguë. Utilisez des alias (cl.nom, p.nom).',
            'Supposer que RIGHT et FULL JOIN existent partout : SQLite ne les accepte qu’à partir de la version 3.39 ; sinon, inversez les tables et utilisez LEFT JOIN.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-preparer', 'outil-sql', 'outil-postgresql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Schéma de la boutique (créé dans la fiche « Requêtes SQL de base ») :
-- clients(id_client, nom, ville, date_inscription)
-- produits(id_produit, nom, categorie, prix)
-- commandes(id_commande, id_client, id_produit, date_commande, quantite, montant)

-- 1. INNER JOIN : seulement les commandes rattachées à un client existant.
SELECT cl.nom, co.id_commande, co.montant
FROM clients AS cl
INNER JOIN commandes AS co ON co.id_client = cl.id_client
ORDER BY co.id_commande;

-- 2. LEFT JOIN : tous les clients, même ceux sans commande.
SELECT cl.nom, co.id_commande, co.montant
FROM clients AS cl
LEFT JOIN commandes AS co ON co.id_client = cl.id_client
ORDER BY cl.id_client, co.id_commande;

-- 3. RIGHT JOIN : toutes les commandes, même celles sans client.
SELECT cl.nom, co.id_commande, co.montant
FROM clients AS cl
RIGHT JOIN commandes AS co ON co.id_client = cl.id_client
ORDER BY co.id_commande;

-- 4. FULL JOIN : toutes les lignes des deux tables, appariées quand c'est possible.
SELECT cl.nom, co.id_commande
FROM clients AS cl
FULL JOIN commandes AS co ON co.id_client = cl.id_client
ORDER BY co.id_commande;

-- 5. Trois tables : qui a acheté quoi.
SELECT cl.nom, p.nom AS produit, co.quantite
FROM commandes AS co
INNER JOIN clients AS cl ON cl.id_client = co.id_client
INNER JOIN produits AS p ON p.id_produit = co.id_produit
ORDER BY co.date_commande;

-- 6. LEFT JOIN et COUNT : nombre de commandes par client, zéro compris.
SELECT cl.nom, COUNT(co.id_commande) AS nb_commandes, COALESCE(SUM(co.montant), 0) AS total
FROM clients AS cl
LEFT JOIN commandes AS co ON co.id_client = cl.id_client
GROUP BY cl.id_client, cl.nom
ORDER BY total DESC;
SQL,
                'explanations' => [
                    ['title' => 'Rappel du schéma', 'explanation' => 'Les tables clients et commandes partagent la colonne id_client ; commandes et produits partagent id_produit. Ce sont ces colonnes communes qui servent de condition de jointure.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'INNER JOIN : l’intersection', 'explanation' => 'AS cl et AS co donnent un alias court à chaque table. ON co.id_client = cl.id_client dit quelles lignes vont ensemble. INNER JOIN ne garde que les paires trouvées : un client sans commande et une commande sans client sont absents.', 'line_start' => 6, 'line_end' => 10],
                    ['title' => 'LEFT JOIN : toute la table de gauche', 'explanation' => 'La table écrite après FROM est « à gauche ». Tous les clients sont gardés ; quand un client n’a pas de commande, les colonnes de commandes valent NULL. Le tri par client puis par commande regroupe les commandes de chacun.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'RIGHT JOIN et FULL JOIN', 'explanation' => 'RIGHT JOIN garde toutes les lignes de la table de droite (commandes) : la commande 11 apparaît avec un nom vide. FULL JOIN combine LEFT et RIGHT : il garde le client sans commande et la commande sans client. Au moment du tri, PostgreSQL place les NULL à la fin, SQLite au début.', 'line_start' => 18, 'line_end' => 28],
                    ['title' => 'Enchaîner trois tables', 'explanation' => 'On peut ajouter autant de jointures que nécessaire, chacune avec sa propre condition ON. p.nom AS produit renomme la colonne pour ne pas la confondre avec le nom du client.', 'line_start' => 30, 'line_end' => 35],
                    ['title' => 'Compter avec les groupes vides', 'explanation' => 'Le LEFT JOIN garde Emma Leroy. COUNT(co.id_commande) ignore les NULL et donne donc 0 pour elle ; COALESCE remplace la somme vide (NULL) par 0. Le GROUP BY porte sur l’identifiant et le nom, pour que deux clients homonymes restent séparés.', 'line_start' => 37, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'ON', 'role' => 'Condition qui associe une ligne de gauche à une ligne de droite.', 'effect_if_increased' => 'Ajouter une condition (AND co.montant > 10) dans ON restreint les correspondances sans supprimer les lignes de gauche d’un LEFT JOIN.', 'starting_value' => 'Égalité entre la clé étrangère et la clé primaire'],
                    ['name' => 'Type de jointure', 'role' => 'INNER, LEFT, RIGHT ou FULL : décide quelles lignes sans correspondance sont gardées.', 'effect_if_increased' => 'De INNER à FULL, le nombre de lignes ne peut qu’augmenter ou rester égal.', 'starting_value' => 'INNER JOIN, ou LEFT JOIN si aucune ligne de la table principale ne doit être perdue'],
                    ['name' => 'COALESCE', 'role' => 'Renvoie la première valeur non manquante de la liste.', 'effect_if_increased' => 'COALESCE(x, 0) remplace un NULL par 0 ; une autre valeur de remplacement changerait l’affichage.', 'starting_value' => '0 pour une somme'],
                ],
            ],
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['sqlite3', 'pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'PY'
import sqlite3
import pandas as pd

con = sqlite3.connect("boutique.db")

# Jointure faite par la base : LEFT JOIN clients vers commandes.
requete = """
SELECT cl.id_client, cl.nom, co.id_commande, co.montant
FROM clients AS cl
LEFT JOIN commandes AS co ON co.id_client = cl.id_client
ORDER BY cl.id_client, co.id_commande
"""
sql_left = pd.read_sql_query(requete, con)
print(sql_left.shape)

# Même jointure faite par pandas, après lecture des deux tables.
clients = pd.read_sql_query("SELECT id_client, nom FROM clients", con)
commandes = pd.read_sql_query("SELECT id_commande, id_client, montant FROM commandes", con)
con.close()
pandas_left = clients.merge(commandes, on="id_client", how="left")
print(pandas_left.shape)

# Équivalent du FULL JOIN : how="outer", indicator=True indique l'origine de chaque ligne.
complet = clients.merge(commandes, on="id_client", how="outer", indicator=True)
print(complet["_merge"].value_counts())
print(complet[complet["_merge"] != "both"])
PY,
                'explanations' => [
                    ['title' => 'Ouvrir la base', 'explanation' => 'On se connecte au fichier boutique.db créé dans la première fiche SQL.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Laisser la base faire la jointure', 'explanation' => 'La requête LEFT JOIN est exécutée par SQLite ; pandas reçoit le tableau déjà assemblé. shape affiche (lignes, colonnes) : c’est le premier contrôle à faire après une jointure.', 'line_start' => 6, 'line_end' => 14],
                    ['title' => 'Refaire la jointure dans pandas', 'explanation' => 'On lit chaque table séparément, puis merge(on="id_client", how="left") reproduit le LEFT JOIN. La colonne id_client de commandes contient un NULL : pandas la lit en nombres décimaux (NaN pour la valeur manquante), ce qui n’empêche pas la jointure avec les entiers de clients.', 'line_start' => 16, 'line_end' => 21],
                    ['title' => 'Repérer les lignes sans correspondance', 'explanation' => 'how="outer" garde les lignes des deux côtés, comme FULL JOIN. indicator=True ajoute la colonne _merge, qui vaut both, left_only ou right_only. Afficher les lignes qui ne valent pas both montre directement les clients sans commande et les commandes sans client.', 'line_start' => 23, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'how', 'role' => 'Type de jointure dans merge : "inner", "left", "right" ou "outer".', 'effect_if_increased' => 'Passer de "inner" à "outer" garde de plus en plus de lignes sans correspondance.', 'starting_value' => '"left"'],
                    ['name' => 'on', 'role' => 'Nom de la colonne commune qui sert de clé.', 'effect_if_increased' => 'Si les colonnes n’ont pas le même nom, utilisez left_on et right_on.', 'starting_value' => '"id_client"'],
                    ['name' => 'indicator', 'role' => 'Ajoute la colonne _merge qui dit de quelle table vient chaque ligne.', 'effect_if_increased' => 'Avec False (par défaut), on ne sait plus quelles lignes n’avaient pas de correspondance.', 'starting_value' => 'True pendant la mise au point'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'sql-sous-requetes-cte',
        'title' => 'Sous-requêtes et CTE (WITH) en SQL',
        'level' => 'intermediaire',
        'summary' => 'Utiliser le résultat d’une requête dans une autre : sous-requête dans WHERE, IN, EXISTS, puis CTE avec WITH pour découper un calcul en étapes nommées et lisibles.',
        'principle' => 'Une sous-requête est une requête écrite entre parenthèses à l’intérieur d’une autre. Elle peut renvoyer une seule valeur (le panier moyen, que l’on compare ensuite à chaque commande), une liste de valeurs (utilisée avec IN) ou servir de test d’existence (EXISTS). Une sous-requête corrélée fait référence à la ligne en cours de la requête principale : elle est évaluée, en principe, pour chaque ligne. Quand les imbrications s’empilent, la requête devient difficile à lire. Une CTE (Common Table Expression, expression de table commune) résout ce problème : WITH nom AS (…) donne un nom à un résultat intermédiaire, que l’on utilise ensuite comme une table. On écrit ainsi le calcul en étapes successives, de haut en bas, comme un petit programme.',
        'when_to_use' => [
            'Comparer chaque ligne à une valeur calculée sur toute la table (commandes au-dessus de la moyenne).',
            'Chercher les éléments qui ont, ou n’ont pas, de correspondance dans une autre table (EXISTS, NOT EXISTS).',
            'Découper un calcul en plusieurs étapes (totaux par client, puis moyenne de ces totaux, puis filtre) pour le relire et le corriger facilement.',
        ],
        'when_to_avoid' => [
            'Une simple jointure suffit : une sous-requête n’apporte alors que de la complexité.',
            'La sous-requête corrélée porte sur une très grande table sans index : le calcul peut devenir très lent ; une jointure ou une fonction de fenêtrage fait souvent mieux.',
            'Vous voulez réutiliser le résultat intermédiaire dans plusieurs requêtes séparées : une vue (CREATE VIEW) ou une table temporaire est plus adaptée qu’une CTE, qui n’existe que le temps d’une requête.',
        ],
        'result_reading' => 'Avec les données d’exemple, le panier moyen vaut environ 12.38 : la requête 1 doit renvoyer 5 commandes (numéros 6, 3, 2, 5 et 8), de 28.00 à 12.80. La requête 2 renvoie 2 clients, Bruno Petit et Chloé Durand, les seuls à avoir acheté un produit de la catégorie Hygiène. La requête 3 renvoie une seule ligne, Emma Leroy, la cliente sans commande. La requête 4 calcule le total de chacun des 4 clients qui ont commandé, puis la moyenne de ces totaux (32.45) ; elle renvoie 3 lignes : Bruno Petit (40.70), Alice Martin (37.80) et David Moreau (32.50, juste au-dessus du seuil). Si la requête 3 réécrite avec NOT IN ne renvoie aucune ligne, c’est le piège des NULL décrit dans les erreurs fréquentes.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser NOT IN avec une sous-requête qui peut renvoyer NULL : WHERE id_client NOT IN (SELECT id_client FROM commandes) ne renvoie aucune ligne ici, à cause de la commande 11. Préférez NOT EXISTS.',
            'Écrire une sous-requête scalaire qui renvoie plusieurs lignes : la base signale une erreur. Vérifiez qu’elle ne renvoie qu’une valeur (agrégat, ou filtre sur une clé).',
            'Oublier la virgule entre deux CTE, ou répéter le mot WITH : on écrit WITH a AS (…), b AS (…) SELECT ….',
            'Croire qu’une CTE est stockée : elle n’existe que pendant l’exécution de la requête qui la suit, il faut la réécrire dans chaque requête.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-preparer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Schéma de la boutique (créé dans la fiche « Requêtes SQL de base ») :
-- clients(id_client, nom, ville, date_inscription)
-- produits(id_produit, nom, categorie, prix)
-- commandes(id_commande, id_client, id_produit, date_commande, quantite, montant)

-- 1. Sous-requête scalaire : commandes au-dessus du panier moyen.
SELECT id_commande, id_client, montant
FROM commandes
WHERE montant > (SELECT AVG(montant) FROM commandes)
ORDER BY montant DESC;

-- 2. Sous-requête avec IN : clients ayant acheté un produit d'hygiène.
SELECT nom, ville
FROM clients
WHERE id_client IN (
    SELECT co.id_client
    FROM commandes AS co
    JOIN produits AS p ON p.id_produit = co.id_produit
    WHERE p.categorie = 'Hygiène'
);

-- 3. NOT EXISTS (sous-requête corrélée) : clients sans aucune commande.
SELECT cl.nom
FROM clients AS cl
WHERE NOT EXISTS (
    SELECT 1 FROM commandes AS co WHERE co.id_client = cl.id_client
);

-- 4. CTE : clients dont le total dépasse la moyenne des totaux.
WITH totaux AS (
    SELECT id_client, SUM(montant) AS total
    FROM commandes
    WHERE id_client IS NOT NULL
    GROUP BY id_client
),
moyenne AS (
    SELECT AVG(total) AS total_moyen FROM totaux
)
SELECT cl.nom, t.total, ROUND(m.total_moyen, 2) AS total_moyen
FROM totaux AS t
JOIN clients AS cl ON cl.id_client = t.id_client
CROSS JOIN moyenne AS m
WHERE t.total > m.total_moyen
ORDER BY t.total DESC;
SQL,
                'explanations' => [
                    ['title' => 'Rappel du schéma', 'explanation' => 'Les requêtes utilisent les trois tables de la boutique. La commande 11, sans client, et Emma Leroy, sans commande, servent de cas particuliers.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Sous-requête qui renvoie une valeur', 'explanation' => 'La requête entre parenthèses calcule le panier moyen une seule fois ; la requête principale compare ensuite chaque montant à cette valeur. Une sous-requête scalaire doit renvoyer exactement une ligne et une colonne.', 'line_start' => 6, 'line_end' => 10],
                    ['title' => 'Sous-requête qui renvoie une liste', 'explanation' => 'La sous-requête liste les identifiants des clients qui ont commandé un produit d’hygiène (elle contient elle-même une jointure). IN garde les clients dont l’identifiant figure dans cette liste. Un client présent plusieurs fois dans la liste n’apparaît qu’une fois dans le résultat.', 'line_start' => 12, 'line_end' => 20],
                    ['title' => 'Sous-requête corrélée avec NOT EXISTS', 'explanation' => 'La sous-requête fait référence à cl.id_client, la ligne en cours de la requête principale. NOT EXISTS est vrai si elle ne trouve aucune ligne. SELECT 1 suffit : seule l’existence d’une ligne compte, pas son contenu. Contrairement à NOT IN, ce test n’est pas perturbé par les NULL.', 'line_start' => 22, 'line_end' => 27],
                    ['title' => 'Première étape nommée de la CTE', 'explanation' => 'WITH totaux AS (…) calcule le total par client et lui donne un nom. La deuxième CTE, moyenne, s’appuie sur la première : chaque étape peut utiliser les précédentes. Une virgule sépare les CTE.', 'line_start' => 29, 'line_end' => 38],
                    ['title' => 'Requête finale', 'explanation' => 'On utilise totaux et moyenne comme des tables ordinaires. CROSS JOIN associe l’unique ligne de moyenne à chaque client, ce qui permet de comparer chaque total à la moyenne dans WHERE. La jointure avec clients ajoute le nom.', 'line_start' => 39, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'IN / NOT IN', 'role' => 'Teste l’appartenance d’une valeur à la liste renvoyée par la sous-requête.', 'effect_if_increased' => 'Avec NOT IN, un seul NULL dans la liste suffit à ne rien renvoyer.', 'starting_value' => 'IN pour une liste sans valeur manquante'],
                    ['name' => 'EXISTS / NOT EXISTS', 'role' => 'Teste si la sous-requête corrélée trouve au moins une ligne.', 'effect_if_increased' => 'Ajouter des conditions dans la sous-requête rend le test plus exigeant.', 'starting_value' => 'NOT EXISTS pour chercher les absences'],
                    ['name' => 'WITH nom AS (…)', 'role' => 'Déclare une étape intermédiaire nommée, utilisable dans la suite de la requête.', 'effect_if_increased' => 'Plus d’étapes rendent le calcul plus lisible ; le résultat final est le même qu’avec des sous-requêtes imbriquées.', 'starting_value' => 'Une CTE par étape logique du calcul'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'sql-fonctions-fenetrage',
        'title' => 'Fonctions de fenêtrage SQL : ROW_NUMBER, RANK, LAG',
        'level' => 'intermediaire',
        'summary' => 'Calculer un résultat pour chaque ligne à partir des lignes voisines, sans les regrouper : numéro d’ordre, rang, valeur précédente, cumul et moyenne mobile avec OVER.',
        'principle' => 'Une fonction de fenêtrage (window function) calcule une valeur pour chaque ligne en regardant un ensemble de lignes liées, appelé fenêtre. Contrairement à GROUP BY, elle ne réduit pas le nombre de lignes : chaque commande reste visible, avec une colonne calculée en plus. La clause OVER décrit la fenêtre : PARTITION BY découpe les lignes en groupes (une fenêtre par client), ORDER BY fixe l’ordre dans chaque groupe, et ROWS BETWEEN limite la fenêtre à quelques lignes voisines. ROW_NUMBER numérote les lignes, RANK et DENSE_RANK les classent, LAG va chercher la valeur de la ligne précédente, SUM et AVG calculent un cumul ou une moyenne mobile. Ces fonctions sont l’équivalent SQL de groupby avec cumsum, shift ou rolling dans pandas.',
        'when_to_use' => [
            'Numéroter les achats de chaque client ou garder la dernière commande de chacun (ROW_NUMBER puis filtre).',
            'Comparer une valeur à la précédente (évolution d’un mois à l’autre) avec LAG, ou à la suivante avec LEAD.',
            'Calculer des cumuls et des moyennes mobiles pour lisser une série, directement dans la base.',
        ],
        'when_to_avoid' => [
            'Vous voulez une seule ligne par groupe avec un total : GROUP BY est plus simple et plus rapide.',
            'Votre base est ancienne (SQLite avant 3.25, MySQL avant 8.0) : ces fonctions n’y existent pas.',
            'La série a des dates manquantes et vous voulez une moyenne sur une durée (7 jours) : ROWS compte des lignes, pas des jours ; il faut d’abord compléter le calendrier ou utiliser une fenêtre RANGE sur intervalle (PostgreSQL).',
        ],
        'result_reading' => 'La requête 1 renvoie 10 lignes (les commandes rattachées à un client), triées par client puis par date. Pour chaque client, num_commande repart à 1, cumul_client augmente à chaque ligne et montant_precedent est vide (NULL) sur la première commande de chaque client. Par exemple, Alice (client 1) doit avoir des cumuls de 9.00, 25.80 puis 37.80. La requête 2 renvoie les 11 commandes ; comme trois commandes ont une quantité de 2, elles partagent le même rang : RANK saute ensuite des numéros, DENSE_RANK non. La requête 3 renvoie 11 lignes ; sur les deux premières, la moyenne mobile porte sur 1 puis 2 commandes seulement, car il n’y a pas encore deux commandes précédentes. La requête 4 renvoie 4 lignes, la dernière commande de chacun des clients 1 à 4 (commandes 7, 9, 8 et 10). En Python, les tableaux affichés doivent contenir les mêmes valeurs que les requêtes 1 à 3 ; l’identifiant client y apparaît en décimal (1.0), car la colonne contenait un NULL.',
        'report_sentence' => null,
        'common_errors' => [
            'Filtrer sur une fonction de fenêtrage dans WHERE (WHERE ROW_NUMBER() … = 1) : c’est interdit, car WHERE est évalué avant. Passez par une CTE ou une sous-requête, puis filtrez.',
            'Oublier ORDER BY dans OVER pour ROW_NUMBER ou LAG : l’ordre des lignes est alors arbitraire et le résultat change d’une exécution à l’autre.',
            'Oublier PARTITION BY : le cumul ou le LAG traverse les clients, et la première commande d’un client reçoit la valeur du client précédent.',
            'Confondre RANK, DENSE_RANK et ROW_NUMBER en cas d’égalité : ROW_NUMBER départage au hasard, RANK laisse des trous, DENSE_RANK n’en laisse pas.',
            'Croire que SUM(…) OVER (ORDER BY …) s’arrête à la ligne courante dans tous les cas : par défaut la fenêtre est RANGE, et les lignes à égalité sur la clé de tri sont additionnées ensemble. Précisez ROWS BETWEEN si besoin.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-preparer', 'outil-sql', 'outil-postgresql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Schéma de la boutique (créé dans la fiche « Requêtes SQL de base ») :
-- clients(id_client, nom, ville, date_inscription)
-- produits(id_produit, nom, categorie, prix)
-- commandes(id_commande, id_client, id_produit, date_commande, quantite, montant)

-- 1. Par client : numéro de commande, cumul et montant précédent.
SELECT id_client, id_commande, date_commande, montant,
       ROW_NUMBER() OVER (PARTITION BY id_client ORDER BY date_commande) AS num_commande,
       SUM(montant) OVER (PARTITION BY id_client ORDER BY date_commande) AS cumul_client,
       LAG(montant) OVER (PARTITION BY id_client ORDER BY date_commande) AS montant_precedent
FROM commandes
WHERE id_client IS NOT NULL
ORDER BY id_client, date_commande;

-- 2. Classement par quantité : RANK laisse des trous après une égalité, DENSE_RANK non.
SELECT id_commande, quantite,
       RANK()       OVER (ORDER BY quantite DESC) AS rang,
       DENSE_RANK() OVER (ORDER BY quantite DESC) AS rang_dense
FROM commandes
ORDER BY rang, id_commande;

-- 3. Moyenne mobile du montant sur la commande courante et les deux précédentes.
SELECT id_commande, date_commande, montant,
       ROUND(AVG(montant) OVER (ORDER BY date_commande
                                ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS moyenne_mobile_3
FROM commandes
ORDER BY date_commande;

-- 4. Dernière commande de chaque client : ROW_NUMBER dans une CTE, puis filtre.
WITH numerotees AS (
    SELECT id_client, id_commande, date_commande, montant,
           ROW_NUMBER() OVER (PARTITION BY id_client ORDER BY date_commande DESC) AS rn
    FROM commandes
    WHERE id_client IS NOT NULL
)
SELECT id_client, id_commande, date_commande, montant
FROM numerotees
WHERE rn = 1
ORDER BY id_client;
SQL,
                'explanations' => [
                    ['title' => 'Rappel du schéma', 'explanation' => 'Toutes les requêtes portent sur la table commandes de la boutique.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Fenêtres par client', 'explanation' => 'OVER (PARTITION BY id_client ORDER BY date_commande) crée une fenêtre par client, ordonnée par date. ROW_NUMBER donne 1, 2, 3… dans chaque fenêtre ; SUM avec ORDER BY donne un cumul depuis la première commande ; LAG renvoie le montant de la ligne précédente, ou NULL s’il n’y en a pas. Les 10 lignes restent visibles.', 'line_start' => 6, 'line_end' => 13],
                    ['title' => 'Classer avec RANK et DENSE_RANK', 'explanation' => 'Sans PARTITION BY, la fenêtre est toute la table. Les commandes à quantité égale reçoivent le même rang. Les trois commandes de quantité 2 sont au rang 7 avec RANK, puis la suivante passe directement au rang 10 ; avec DENSE_RANK, elles sont au rang 6 et la suivante au rang 7, sans trou. Le second critère de tri, id_commande, ne sert qu’à rendre l’affichage stable.', 'line_start' => 15, 'line_end' => 20],
                    ['title' => 'Moyenne mobile sur trois lignes', 'explanation' => 'ROWS BETWEEN 2 PRECEDING AND CURRENT ROW limite la fenêtre à la ligne courante et aux deux précédentes dans l’ordre des dates. AVG calcule la moyenne de ces trois montants au plus ; ROUND l’arrondit à deux décimales.', 'line_start' => 22, 'line_end' => 27],
                    ['title' => 'Garder une ligne par groupe', 'explanation' => 'La CTE numérote les commandes de chaque client de la plus récente à la plus ancienne (DESC). La requête finale garde rn = 1, c’est-à-dire la dernière commande de chaque client. On ne peut pas écrire ce filtre directement dans le WHERE de la CTE, d’où les deux étapes.', 'line_start' => 29, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'PARTITION BY', 'role' => 'Découpe les lignes en fenêtres indépendantes (une par valeur de la colonne).', 'effect_if_increased' => 'Ajouter une colonne (id_client, id_produit) crée des fenêtres plus petites ; sans PARTITION BY, toute la table forme une seule fenêtre.', 'starting_value' => 'La colonne qui identifie l’entité suivie (id_client)'],
                    ['name' => 'ORDER BY (dans OVER)', 'role' => 'Ordre des lignes à l’intérieur de chaque fenêtre.', 'effect_if_increased' => 'DESC inverse l’ordre : ROW_NUMBER = 1 désigne alors la ligne la plus récente.', 'starting_value' => 'La date'],
                    ['name' => 'ROWS BETWEEN n PRECEDING AND CURRENT ROW', 'role' => 'Taille de la fenêtre glissante, en nombre de lignes.', 'effect_if_increased' => 'Un n plus grand lisse davantage la moyenne mais réagit plus lentement aux changements.', 'starting_value' => '2 PRECEDING (fenêtre de 3 lignes)'],
                    ['name' => 'LAG(colonne, k)', 'role' => 'Valeur de la colonne k lignes plus tôt dans la fenêtre (k vaut 1 par défaut).', 'effect_if_increased' => 'Un k plus grand regarde plus loin en arrière et donne plus de NULL en début de fenêtre.', 'starting_value' => '1'],
                ],
            ],
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['sqlite3', 'pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'PY'
import sqlite3
import pandas as pd

# Lecture de la table commandes de la base boutique.db, triée par date.
con = sqlite3.connect("boutique.db")
commandes = pd.read_sql_query(
    "SELECT * FROM commandes ORDER BY date_commande", con, parse_dates=["date_commande"]
)
con.close()

# PARTITION BY id_client ORDER BY date_commande : grouper après avoir trié.
par_client = commandes.dropna(subset=["id_client"]).sort_values(["id_client", "date_commande"])
groupes = par_client.groupby("id_client")["montant"]
par_client = par_client.assign(
    num_commande=groupes.cumcount() + 1,   # ROW_NUMBER()
    cumul_client=groupes.cumsum(),         # SUM() OVER
    montant_precedent=groupes.shift(1),    # LAG()
)
print(par_client[["id_client", "id_commande", "montant", "num_commande", "cumul_client", "montant_precedent"]])

# RANK et DENSE_RANK sur la quantité, dans l'ordre décroissant.
commandes["rang"] = commandes["quantite"].rank(method="min", ascending=False).astype(int)
commandes["rang_dense"] = commandes["quantite"].rank(method="dense", ascending=False).astype(int)

# Moyenne mobile sur 3 lignes : ROWS BETWEEN 2 PRECEDING AND CURRENT ROW.
commandes["moyenne_mobile_3"] = commandes["montant"].rolling(window=3, min_periods=1).mean().round(2)
print(commandes[["id_commande", "quantite", "rang", "rang_dense", "montant", "moyenne_mobile_3"]])
PY,
                'explanations' => [
                    ['title' => 'Charger la table', 'explanation' => 'read_sql_query lit toute la table commandes, déjà triée par date grâce à ORDER BY. parse_dates convertit la colonne texte date_commande en vraie date pandas.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Reproduire PARTITION BY et ORDER BY', 'explanation' => 'dropna retire la commande sans client, sort_values trie par client puis par date, et groupby("id_client") forme une fenêtre par client. Sur ces groupes, cumcount numérote à partir de 0 (d’où + 1), cumsum fait le cumul et shift(1) décale d’une ligne, comme LAG. assign ajoute les trois colonnes d’un coup.', 'line_start' => 11, 'line_end' => 19],
                    ['title' => 'Reproduire RANK et DENSE_RANK', 'explanation' => 'rank(method="min") donne aux ex aequo le plus petit rang du groupe et laisse des trous, comme RANK ; method="dense" correspond à DENSE_RANK. ascending=False classe la plus grande quantité en premier. rank renvoie des décimaux, astype(int) les convertit en entiers.', 'line_start' => 21, 'line_end' => 23],
                    ['title' => 'Reproduire la moyenne mobile', 'explanation' => 'rolling(window=3) prend la ligne courante et les deux précédentes ; min_periods=1 autorise le calcul dès la première ligne, comme le fait SQL. mean() calcule la moyenne et round(2) arrondit.', 'line_start' => 25, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'window', 'role' => 'Nombre de lignes de la fenêtre glissante de rolling.', 'effect_if_increased' => 'Une fenêtre plus large lisse davantage la série.', 'starting_value' => '3'],
                    ['name' => 'min_periods', 'role' => 'Nombre minimal de valeurs pour calculer la moyenne.', 'effect_if_increased' => 'Avec min_periods=3, les deux premières lignes valent NaN au lieu d’une moyenne partielle.', 'starting_value' => '1 pour imiter SQL'],
                    ['name' => 'method', 'role' => 'Façon de traiter les ex aequo dans rank : "min", "dense", "first", "average".', 'effect_if_increased' => '"first" donne des rangs tous différents, comme ROW_NUMBER.', 'starting_value' => '"min" pour imiter RANK'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'modeliser-base-donnees',
        'title' => 'Modéliser une base de données : clés, normalisation, schéma en étoile',
        'level' => 'intermediaire',
        'summary' => 'Organiser des données en tables reliées : clés primaires et étrangères, contraintes, normalisation pour éviter les répétitions, puis schéma en étoile pour l’analyse.',
        'principle' => 'Modéliser une base, c’est décider quelles tables créer et comment les relier. Chaque table décrit un seul type d’objet (client, produit, commande) et chaque ligne est identifiée par une clé primaire unique. Une clé étrangère est une colonne qui pointe vers la clé primaire d’une autre table : la base vérifie alors que la référence existe. La normalisation consiste à ne stocker chaque information qu’à un seul endroit : la ville d’un client figure dans clients, pas recopiée dans chaque commande. Ainsi, une modification ne se fait qu’une fois et les incohérences disparaissent. Une commande pouvant contenir plusieurs produits, on crée une table de lignes de commande, dont la clé primaire combine deux colonnes. Pour l’analyse, on construit souvent à côté un schéma en étoile : une table de faits au centre (les ventes, avec les mesures quantité et montant) entourée de tables de dimensions (date, client, produit) qui servent à filtrer et regrouper.',
        'when_to_use' => [
            'Vous créez une base pour une application ou un projet qui sera alimenté pendant longtemps et par plusieurs personnes.',
            'Vos données actuelles sont dans un grand tableau où les mêmes informations se répètent (nom et ville du client sur chaque ligne de vente).',
            'Vous préparez un entrepôt de données (data warehouse) pour des tableaux de bord : le schéma en étoile simplifie les requêtes d’analyse.',
        ],
        'when_to_avoid' => [
            'Il s’agit d’une analyse ponctuelle sur un fichier : un seul tableau bien rangé suffit, une base ne s’impose pas.',
            'Les requêtes d’analyse deviennent trop lentes à cause de trop nombreuses jointures : dénormalisez une partie des données (schéma en étoile, table de synthèse).',
            'Les données n’ont pas de structure fixe (documents de formes très variées) : une base orientée documents peut mieux convenir.',
        ],
        'result_reading' => 'Le script ne renvoie aucun tableau : chaque CREATE TABLE doit afficher un simple message de succès (CREATE TABLE dans psql), et les deux premiers INSERT un message INSERT 0 1. La dernière instruction doit échouer : PostgreSQL signale que l’insertion viole une contrainte de clé étrangère (violates foreign key constraint), car le client 99 n’existe pas. C’est le comportement attendu, la preuve que la contrainte protège la base. Si cette ligne est acceptée, la clé étrangère n’est pas active : en SQLite, il faut exécuter PRAGMA foreign_keys = ON au début de chaque connexion. Dans un client graphique (pgAdmin, DBeaver), vous pouvez ensuite afficher le diagramme : quatre tables reliées en chaîne pour le modèle normalisé, et fait_ventes reliée à dim_date, clients et produits pour l’étoile.',
        'report_sentence' => null,
        'common_errors' => [
            'Stocker plusieurs valeurs dans une même case (« Café, Savon » dans une colonne produits) : impossible ensuite de filtrer ou de compter proprement. Créez une table de lignes.',
            'Recopier des informations descriptives dans plusieurs tables (la ville du client dans commandes) : au premier déménagement, les deux valeurs divergent.',
            'Oublier les clés étrangères pour aller plus vite : des commandes finissent par pointer vers des clients supprimés.',
            'Utiliser comme clé primaire une donnée qui peut changer ou se répéter (nom, adresse e-mail) : préférez un identifiant technique et ajoutez une contrainte UNIQUE sur l’e-mail.',
            'Normaliser à l’extrême un entrepôt destiné à l’analyse : chaque tableau de bord demande alors dix jointures. Le schéma en étoile accepte volontairement un peu de redondance.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-charger', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'SQL'
-- Base vide « boutique_normalisee » (PostgreSQL ; en SQLite, PRAGMA foreign_keys = ON d'abord).
-- Étape 1 : modèle normalisé, une table par objet, aucune information recopiée.
CREATE TABLE clients (
    id_client INTEGER PRIMARY KEY,
    nom       VARCHAR(50)  NOT NULL,
    email     VARCHAR(100) NOT NULL UNIQUE,
    ville     VARCHAR(50)  NOT NULL
);
CREATE TABLE produits (
    id_produit INTEGER PRIMARY KEY,
    nom        VARCHAR(50)   NOT NULL,
    categorie  VARCHAR(30)   NOT NULL,
    prix       NUMERIC(6, 2) NOT NULL CHECK (prix > 0)
);
CREATE TABLE commandes (
    id_commande   INTEGER PRIMARY KEY,
    id_client     INTEGER NOT NULL REFERENCES clients (id_client),
    date_commande DATE    NOT NULL
);
CREATE TABLE lignes_commande (
    id_commande   INTEGER NOT NULL REFERENCES commandes (id_commande) ON DELETE CASCADE,
    id_produit    INTEGER NOT NULL REFERENCES produits (id_produit),
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire NUMERIC(6, 2) NOT NULL,
    PRIMARY KEY (id_commande, id_produit)
);
-- Étape 2 : schéma en étoile pour l'analyse, une table de faits entourée de dimensions.
CREATE TABLE dim_date (
    id_date   DATE PRIMARY KEY,
    annee     INTEGER NOT NULL,
    trimestre INTEGER NOT NULL,
    mois      INTEGER NOT NULL
);
CREATE TABLE fait_ventes (
    id_date    DATE    NOT NULL REFERENCES dim_date (id_date),
    id_client  INTEGER NOT NULL REFERENCES clients (id_client),
    id_produit INTEGER NOT NULL REFERENCES produits (id_produit),
    quantite   INTEGER NOT NULL,
    montant    NUMERIC(8, 2) NOT NULL
);
-- Contrôle : une commande pour un client inexistant (99) doit être refusée.
INSERT INTO clients VALUES (1, 'Alice Martin', 'alice@exemple.fr', 'Lyon');
INSERT INTO commandes VALUES (1, 1, '2025-01-05');
INSERT INTO commandes VALUES (2, 99, '2025-01-06');
SQL,
                'explanations' => [
                    ['title' => 'Partir d’une base vide', 'explanation' => 'Ce script crée une nouvelle version, normalisée, de la boutique : exécutez-le dans une base vide (CREATE DATABASE boutique_normalisee), pas dans celle des autres fiches où les tables existent déjà. SQLite ne vérifie les clés étrangères qu’après PRAGMA foreign_keys = ON.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Tables d’entités et contraintes', 'explanation' => 'clients et produits ont chacune une clé primaire technique (un entier sans signification). UNIQUE interdit deux clients avec le même e-mail, sans en faire la clé. CHECK (prix > 0) refuse un prix nul ou négatif : la base contrôle elle-même la qualité des données. En production, PostgreSQL génère souvent ces identifiants avec GENERATED ALWAYS AS IDENTITY.', 'line_start' => 3, 'line_end' => 14],
                    ['title' => 'Commande et lignes de commande', 'explanation' => 'Une commande appartient à un client (clé étrangère obligatoire, NOT NULL) et peut contenir plusieurs produits. Ces produits sont rangés dans lignes_commande, une ligne par produit commandé. Sa clé primaire est composite (id_commande, id_produit) : un même produit n’apparaît qu’une fois par commande. ON DELETE CASCADE supprime les lignes quand on supprime leur commande. prix_unitaire garde le prix payé ce jour-là, qui peut différer du prix actuel du produit.', 'line_start' => 15, 'line_end' => 26],
                    ['title' => 'Schéma en étoile', 'explanation' => 'fait_ventes est la table de faits : une ligne par vente, avec les mesures (quantite, montant) et des clés vers les dimensions. dim_date précalcule l’année, le trimestre et le mois pour regrouper facilement par période. Ici, clients et produits servent directement de dimensions ; dans un vrai entrepôt, ce seraient des copies (dim_client, dim_produit) alimentées à partir de la base de l’application.', 'line_start' => 27, 'line_end' => 40],
                    ['title' => 'Vérifier que les contraintes fonctionnent', 'explanation' => 'Les deux premiers INSERT sont valides : le client 1 existe avant sa commande. Le troisième référence un client 99 absent : la base doit le refuser avec une erreur de clé étrangère. Tester volontairement une insertion invalide est un bon réflexe après avoir créé un schéma.', 'line_start' => 41, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'PRIMARY KEY', 'role' => 'Colonne (ou combinaison de colonnes) qui identifie chaque ligne ; unique et non vide.', 'effect_if_increased' => 'Une clé composite de plusieurs colonnes impose l’unicité de la combinaison, pas de chaque colonne.', 'starting_value' => 'Un identifiant entier par table'],
                    ['name' => 'REFERENCES (clé étrangère)', 'role' => 'Oblige la valeur à exister dans la clé primaire de la table référencée.', 'effect_if_increased' => 'Ajouter ON DELETE CASCADE propage les suppressions ; sans option, la suppression d’un client qui a des commandes est refusée.', 'starting_value' => 'REFERENCES sans option (refus par défaut)'],
                    ['name' => 'CHECK', 'role' => 'Condition que chaque ligne doit respecter pour être acceptée.', 'effect_if_increased' => 'Des conditions plus strictes protègent mieux les données mais peuvent bloquer des cas réels oubliés.', 'starting_value' => 'Positivité des prix et des quantités'],
                    ['name' => 'UNIQUE', 'role' => 'Interdit deux valeurs identiques dans la colonne.', 'effect_if_increased' => 'Sur plusieurs colonnes, UNIQUE (a, b) porte sur la combinaison.', 'starting_value' => 'Sur l’e-mail du client'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimiser-requete-sql',
        'title' => 'Optimiser une requête SQL : index et plan d’exécution',
        'level' => 'avance',
        'summary' => 'Lire un plan d’exécution avec EXPLAIN, créer l’index qui correspond aux filtres d’une requête et éviter les écritures qui empêchent de l’utiliser.',
        'principle' => 'Quand vous envoyez une requête, la base ne l’exécute pas mot à mot : son optimiseur choisit un plan d’exécution, c’est-à-dire une manière concrète de trouver les lignes. EXPLAIN affiche ce plan sans exécuter la requête ; EXPLAIN ANALYZE l’exécute et ajoute les temps et les nombres de lignes réels. Sans index adapté, la base lit toute la table (Seq Scan, parcours séquentiel). Un index est une structure triée, comparable à l’index d’un livre, qui permet d’aller directement aux lignes cherchées (Index Scan). Un index composite sur (id_client, date_commande) sert aux requêtes qui filtrent sur id_client, ou sur id_client et la date, mais pas sur la date seule. Un index n’est utilisable que si la colonne apparaît telle quelle dans la condition : appliquer une fonction à la colonne (EXTRACT, substr) l’empêche. Enfin, chaque index accélère la lecture mais ralentit les écritures et occupe de la place : on n’indexe que les colonnes réellement filtrées ou jointes.',
        'when_to_use' => [
            'Une requête fréquente devient lente quand la table grossit (plusieurs centaines de milliers de lignes ou plus).',
            'Vous filtrez ou joignez toujours sur les mêmes colonnes (identifiant client, date) dans de nombreuses requêtes.',
            'Vous voulez comprendre pourquoi une requête est lente avant de la réécrire : le plan montre l’étape qui coûte le plus.',
        ],
        'when_to_avoid' => [
            'La table est petite (quelques milliers de lignes) : un parcours complet est déjà très rapide et la base ignorera souvent l’index.',
            'La condition garde une grande partie de la table (la moitié des lignes) : un parcours séquentiel reste plus efficace qu’un index.',
            'La table reçoit énormément d’écritures et peu de lectures : chaque index supplémentaire ralentit les INSERT et les UPDATE.',
        ],
        'result_reading' => 'Un plan PostgreSQL se lit de l’intérieur vers l’extérieur : les lignes les plus indentées sont exécutées en premier. Pour la requête 1, vous devez voir un nœud Seq Scan on commandes_volume (éventuellement Parallel Seq Scan sous un nœud Gather), avec une ligne Rows Removed by Filter proche du million : presque toutes les lignes ont été lues pour rien. Après création de l’index, la même requête doit afficher Index Scan using idx_volume_client_date (ou Bitmap Index Scan), avec une condition Index Cond, une dizaine de lignes renvoyées (actual rows) et un Execution Time nettement plus faible. Pour la requête 3, la condition avec EXTRACT ne permet pas d’utiliser idx_volume_date : le plan reste un parcours de toute la table. La requête 4, écrite comme un intervalle de dates, doit faire apparaître idx_volume_date (Index Only Scan ou Bitmap Index Scan). Les valeurs cost=… sont des estimations sans unité, à comparer entre deux plans, pas des millisecondes. En Python, SQLite affiche SCAN commandes avant l’index, puis SEARCH commandes USING INDEX idx_commandes_client_date (id_client=? AND date_commande>?) ; avec la fonction substr, le plan reste un SCAN (éventuellement sur l’index entier, USING COVERING INDEX), alors que l’intervalle donne un SEARCH.',
        'report_sentence' => null,
        'common_errors' => [
            'Mesurer la vitesse sur une table de quelques lignes : la base choisit un parcours complet, et vous concluez à tort que l’index est inutile.',
            'Placer les colonnes d’un index composite dans le mauvais ordre : un index (date_commande, id_client) aide peu une requête qui filtre surtout sur id_client.',
            'Appliquer une fonction à la colonne filtrée (EXTRACT(YEAR FROM date), LOWER(email)) : l’index ordinaire devient inutilisable. Réécrivez la condition en intervalle ou créez un index sur l’expression.',
            'Oublier ANALYZE après un gros chargement : les statistiques de la table sont fausses et l’optimiseur choisit un mauvais plan.',
            'Lancer EXPLAIN ANALYZE sur un UPDATE ou un DELETE en pensant ne rien modifier : ANALYZE exécute réellement la requête. Encadrez-le par BEGIN et ROLLBACK.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-optimiser', 'etape-charger', 'outil-sql', 'outil-postgresql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- PostgreSQL : table d'exercice d'un million de commandes fictives.
SELECT setseed(0.42);
CREATE TABLE commandes_volume AS
SELECT g AS id_commande,
       1 + (g % 50000) AS id_client,
       DATE '2023-01-01' + (g % 730) AS date_commande,
       ROUND((random() * 100)::numeric, 2) AS montant
FROM generate_series(1, 1000000) AS g;
ALTER TABLE commandes_volume ADD PRIMARY KEY (id_commande);
ANALYZE commandes_volume;

-- 1. Sans index adapté : lecture de toute la table (Seq Scan).
EXPLAIN ANALYZE
SELECT date_commande, montant FROM commandes_volume
WHERE id_client = 1234 AND date_commande >= DATE '2024-01-01';

-- 2. Index composite sur les deux colonnes filtrées, puis même requête.
CREATE INDEX idx_volume_client_date ON commandes_volume (id_client, date_commande);
ANALYZE commandes_volume;
EXPLAIN ANALYZE
SELECT date_commande, montant FROM commandes_volume
WHERE id_client = 1234 AND date_commande >= DATE '2024-01-01';

-- 3. Une fonction appliquée à la colonne empêche d'utiliser l'index sur la date.
CREATE INDEX idx_volume_date ON commandes_volume (date_commande);
EXPLAIN
SELECT COUNT(*) FROM commandes_volume
WHERE EXTRACT(YEAR FROM date_commande) = 2024 AND EXTRACT(MONTH FROM date_commande) = 3;

-- 4. Même filtre écrit comme un intervalle : l'index devient utilisable.
EXPLAIN
SELECT COUNT(*) FROM commandes_volume
WHERE date_commande >= DATE '2024-03-01' AND date_commande < DATE '2024-04-01';
SQL,
                'explanations' => [
                    ['title' => 'Fabriquer une table assez grande', 'explanation' => 'Un index ne montre son intérêt que sur une grande table. generate_series(1, 1000000) produit un million de nombres g ; on en tire 50 000 clients (g % 50000, le reste de la division), des dates réparties sur deux ans et un montant aléatoire. setseed fixe la graine de random() pour obtenir les mêmes montants à chaque fois. CREATE TABLE … AS SELECT crée la table directement à partir du résultat.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Clé primaire et statistiques', 'explanation' => 'ADD PRIMARY KEY crée aussi un index sur id_commande. ANALYZE collecte des statistiques sur la table (nombre de lignes, répartition des valeurs) : l’optimiseur s’en sert pour estimer le coût de chaque plan possible.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'Plan sans index adapté', 'explanation' => 'EXPLAIN ANALYZE exécute la requête et affiche le plan suivi, avec le temps réel. Aucun index ne porte sur id_client : la base doit lire le million de lignes et éliminer celles qui ne correspondent pas.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Créer un index composite', 'explanation' => 'L’index trie les lignes par id_client, puis par date à l’intérieur de chaque client : la base saute directement aux commandes du client 1234 postérieures au 1er janvier 2024. La colonne testée par égalité (id_client) est placée en premier, la colonne testée par intervalle (date) en second. On relance ANALYZE puis la même requête pour comparer les deux plans.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Fonction sur la colonne : index ignoré', 'explanation' => 'idx_volume_date trie les dates, mais la condition porte sur EXTRACT(…), une valeur recalculée pour chaque ligne et absente de l’index. La base ne peut pas s’en servir et revient à un parcours complet. EXPLAIN seul affiche le plan prévu sans exécuter la requête.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Réécrire en intervalle', 'explanation' => 'Le même filtre (mars 2024) écrit avec >= et < compare directement la colonne date_commande : l’index devient utilisable. La borne supérieure stricte (< 1er avril) évite d’oublier le dernier jour du mois.', 'line_start' => 30, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'EXPLAIN / EXPLAIN ANALYZE', 'role' => 'Affiche le plan prévu (EXPLAIN) ou le plan réellement suivi, avec temps et nombres de lignes (EXPLAIN ANALYZE).', 'effect_if_increased' => 'EXPLAIN (ANALYZE, BUFFERS) ajoute les lectures en mémoire et sur disque, utile pour les cas difficiles.', 'starting_value' => 'EXPLAIN ANALYZE sur une requête de lecture'],
                    ['name' => 'Ordre des colonnes de l’index', 'role' => 'Détermine quelles requêtes peuvent profiter d’un index composite.', 'effect_if_increased' => 'Seules les requêtes qui filtrent sur la première colonne (puis éventuellement les suivantes) en profitent pleinement.', 'starting_value' => 'Colonnes d’égalité d’abord, colonne d’intervalle ensuite'],
                    ['name' => 'Taille de la table (generate_series)', 'role' => 'Nombre de lignes de la table d’exercice.', 'effect_if_increased' => 'Plus la table est grande, plus l’écart de temps entre Seq Scan et Index Scan est visible.', 'starting_value' => '1000000'],
                ],
            ],
            [
                'slug' => 'python-sqlite3',
                'language' => 'python',
                'libraries' => ['sqlite3', 'pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'SQLite 3.45'],
                'executed' => false,
                'code' => <<<'PY'
import sqlite3
import pandas as pd

# Base boutique.db créée dans la fiche « Requêtes SQL de base ».
con = sqlite3.connect("boutique.db")


def plan(requete, parametres):
    """Renvoie le plan choisi par SQLite, sans exécuter la requête."""
    resultat = pd.read_sql_query("EXPLAIN QUERY PLAN " + requete, con, params=parametres)
    return resultat["detail"].tolist()


filtre_client = "SELECT date_commande, montant FROM commandes WHERE id_client = ? AND date_commande >= ?"
print("Sans index :", plan(filtre_client, (2, "2025-02-01")))

con.execute("CREATE INDEX IF NOT EXISTS idx_commandes_client_date ON commandes (id_client, date_commande)")
print("Avec index :", plan(filtre_client, (2, "2025-02-01")))

# Fonction sur la colonne contre intervalle de dates.
con.execute("CREATE INDEX IF NOT EXISTS idx_commandes_date ON commandes (date_commande)")
avec_fonction = "SELECT COUNT(*) FROM commandes WHERE substr(date_commande, 1, 7) = ?"
intervalle = "SELECT COUNT(*) FROM commandes WHERE date_commande >= ? AND date_commande < ?"
print("Fonction :", plan(avec_fonction, ("2025-02",)))
print("Intervalle :", plan(intervalle, ("2025-02-01", "2025-03-01")))

# Nettoyage : on retire les index pour rendre la base dans son état initial.
con.execute("DROP INDEX IF EXISTS idx_commandes_client_date")
con.execute("DROP INDEX IF EXISTS idx_commandes_date")
con.commit()
con.close()
PY,
                'explanations' => [
                    ['title' => 'Ouvrir la base', 'explanation' => 'On travaille sur la petite base de la boutique. SQLite n’a pas de statistiques tant qu’on n’a pas lancé ANALYZE : il utilise un index dès qu’il en trouve un adapté, ce qui rend la démonstration visible même sur 11 lignes.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Une fonction qui affiche le plan', 'explanation' => 'EXPLAIN QUERY PLAN placé devant une requête demande à SQLite le plan prévu, sans exécuter la requête. Le résultat est un petit tableau ; sa colonne detail contient la description lisible de chaque étape (SCAN ou SEARCH). tolist() la convertit en liste Python pour un affichage compact.', 'line_start' => 8, 'line_end' => 11],
                    ['title' => 'Comparer sans et avec index', 'explanation' => 'Sans index sur id_client, le plan est un SCAN : toute la table est lue. Après CREATE INDEX sur (id_client, date_commande), le plan devient un SEARCH qui utilise l’index sur les deux conditions. IF NOT EXISTS évite une erreur si le script est relancé.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Fonction contre intervalle', 'explanation' => 'Avec substr(date_commande, 1, 7), SQLite doit calculer la fonction pour chaque ligne : pas de SEARCH possible, au mieux un parcours complet de l’index. Le même filtre écrit comme un intervalle de dates permet une recherche directe dans idx_commandes_date.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Nettoyer', 'explanation' => 'Les index créés pour l’exercice sont supprimés, et commit enregistre ces changements, afin que la base reste identique pour les autres fiches. close ferme la connexion.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'EXPLAIN QUERY PLAN', 'role' => 'Préfixe SQLite qui renvoie le plan d’exécution au lieu du résultat.', 'effect_if_increased' => 'EXPLAIN seul (sans QUERY PLAN) affiche le programme bas niveau de SQLite, beaucoup moins lisible.', 'starting_value' => 'Toujours QUERY PLAN pour lire un plan'],
                    ['name' => 'Colonnes de CREATE INDEX', 'role' => 'Colonnes indexées, dans l’ordre.', 'effect_if_increased' => 'Un index sur la seule date ne servirait pas au filtre sur id_client ; l’ordre (id_client, date_commande) sert les deux conditions.', 'starting_value' => '(id_client, date_commande)'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['sql-select-where-order-by', 'charger-csv', 'precedente'],
    ['sql-select-where-order-by', 'sql-group-by-having', 'suivante'],
    ['sql-select-where-order-by', 'manipuler-tableau', 'alternative'],
    ['sql-group-by-having', 'sql-select-where-order-by', 'precedente'],
    ['sql-group-by-having', 'sql-jointures', 'suivante'],
    ['sql-group-by-having', 'agreger-grouper', 'alternative'],
    ['sql-jointures', 'sql-group-by-having', 'precedente'],
    ['sql-jointures', 'sql-sous-requetes-cte', 'suivante'],
    ['sql-jointures', 'joindre-tables', 'alternative'],
    ['sql-sous-requetes-cte', 'sql-jointures', 'precedente'],
    ['sql-sous-requetes-cte', 'sql-fonctions-fenetrage', 'suivante'],
    ['sql-fonctions-fenetrage', 'sql-sous-requetes-cte', 'precedente'],
    ['sql-fonctions-fenetrage', 'modeliser-base-donnees', 'suivante'],
    ['sql-fonctions-fenetrage', 'agreger-grouper', 'alternative'],
    ['modeliser-base-donnees', 'sql-fonctions-fenetrage', 'precedente'],
    ['modeliser-base-donnees', 'optimiser-requete-sql', 'suivante'],
    ['modeliser-base-donnees', 'sql-jointures', 'alternative'],
    ['optimiser-requete-sql', 'modeliser-base-donnees', 'precedente'],
    ['optimiser-requete-sql', 'sql-select-where-order-by', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
