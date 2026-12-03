<?php

// Lot 83 : big data et Spark (quand passer au big data, Hadoop, architecture Spark, DataFrames PySpark,
// Spark SQL, sparklyr, MLlib, optimisation), huit fiches.
// Code non exécuté : la machine de vérification n'a ni Spark, ni Hadoop, ni Java.
// Fil rouge : les trajets des taxis jaunes de New York (fichiers Parquet mensuels publiés par la ville)
// et la table des zones taxi_zone_lookup.csv, à télécharger au préalable :
// https://d37ci6vzurychx.cloudfront.net/trip-data/yellow_tripdata_2024-01.parquet
// https://d37ci6vzurychx.cloudfront.net/misc/taxi_zone_lookup.csv

$partie = 'Partie 14 : Big data et data engineering';

// Outils propres aux lots 83 et 84, déclarés ici une seule fois.
$outils = [
    'outil-sparklyr' => 'sparklyr (R)',
    'outil-spark-mllib' => 'Spark MLlib',
    'outil-hive' => 'Hive',
    'outil-arrow' => 'Apache Arrow',
    'outil-dask' => 'Dask',
    'outil-mongodb' => 'MongoDB',
    'outil-redis' => 'Redis',
    'outil-cassandra' => 'Cassandra',
    'outil-kafka' => 'Kafka',
    'outil-airflow' => 'Airflow',
    'outil-dbt' => 'dbt',
    'outil-bigquery' => 'BigQuery',
    'outil-snowflake' => 'Snowflake',
    'outil-databricks' => 'Databricks',
    'outil-boto3' => 'boto3 (AWS)',
    'outil-cloud-cli' => 'CLI cloud (aws, gcloud, az)',
];

$taxonomies = [];
foreach ($outils as $slug => $nom) {
    $taxonomies[] = ['type' => 'outil', 'name' => $nom, 'slug' => $slug];
}

$fiches = [
    [
        'slug' => 'quand-passer-big-data',
        'title' => 'Quand passer au big data : volume, vélocité, variété',
        'level' => 'debutant',
        'summary' => 'Reconnaître un vrai problème de big data (volume, vélocité, variété) et essayer d’abord les solutions simples sur un seul ordinateur : Polars, DuckDB, arrow.',
        'principle' => 'On parle de big data quand les données dépassent ce qu’un outil classique sait traiter sur une seule machine. On le résume souvent par trois V : le volume (des centaines de gigaoctets ou plus), la vélocité (des données qui arrivent en continu et doivent être traitées vite) et la variété (tableaux, textes, journaux, images mélangés). pandas et dplyr chargent tout le tableau en mémoire vive, et prennent souvent 2 à 10 fois la taille du fichier : un fichier de 5 Go peut donc saturer un portable de 16 Go. Avant de monter un cluster Spark, il existe des outils intermédiaires très efficaces sur un seul ordinateur : Polars et arrow lisent uniquement les colonnes utiles et calculent en parallèle sur tous les cœurs, DuckDB exécute du SQL directement sur des fichiers Parquet sans les charger. Ce n’est qu’au-delà de ce qu’une machine peut lire en un temps raisonnable (plusieurs téraoctets, flux continus, traitements partagés par une équipe) qu’un système distribué comme Spark devient utile. Cette fiche compare les trois approches sur le même calcul, avec le fichier des trajets de taxis de New York de janvier 2024.',
        'when_to_use' => [
            'Votre script pandas ou dplyr s’arrête faute de mémoire, ou met plusieurs minutes à lire un fichier.',
            'Vous devez décider entre rester sur votre ordinateur et demander un cluster ou un service cloud.',
            'Vous recevez des fichiers Parquet ou CSV de plusieurs gigaoctets et ne savez pas par quel outil commencer.',
        ],
        'when_to_avoid' => [
            'Vos données tiennent largement en mémoire (quelques centaines de mégaoctets) : pandas ou dplyr restent les plus simples.',
            'Les données sont déjà dans une base SQL bien indexée : faites le calcul dans la base plutôt que d’exporter des fichiers.',
            'Le problème est un calcul lent (boucle Python, modèle coûteux) et non un volume de données : il faut alors optimiser le code, pas changer d’outil.',
        ],
        'result_reading' => 'Le script affiche d’abord la taille du fichier sur disque, puis la mémoire occupée par pandas pour trois colonnes seulement : comparez ces deux nombres, la mémoire dépasse souvent nettement la taille du fichier compressé. Viennent ensuite trois tableaux qui doivent être identiques à l’arrondi près : une ligne par type de paiement (1 carte, 2 espèces, 3 sans frais, 4 litige…), avec le nombre de trajets et le montant moyen. Les trajets par carte doivent être de loin les plus nombreux. Si les trois résultats diffèrent, vérifiez que le même filtre (trip_distance > 0) est appliqué partout. En R, object.size donne la mémoire du tibble, et les tableaux arrow et DuckDB doivent concorder avec celui de dplyr.',
        'report_sentence' => null,
        'common_errors' => [
            'Passer à Spark pour quelques gigaoctets : le temps de démarrage et la complexité du cluster dépassent alors largement le gain.',
            'Lire toutes les colonnes d’un gros fichier alors que trois suffisent : précisez columns (pandas), col_select (arrow) ou laissez Polars et DuckDB ne lire que le nécessaire.',
            'Juger la taille du problème sur la taille du fichier Parquet : il est compressé, la même table occupe bien plus de place en mémoire.',
            'Oublier l’appel final collect() en Polars paresseux ou en arrow : vous obtenez un plan de calcul, pas un tableau.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'etape-charger', 'outil-polars', 'outil-duckdb', 'outil-pandas', 'outil-arrow', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-polars-duckdb',
                'language' => 'python',
                'libraries' => ['pandas', 'polars', 'duckdb'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'Polars 1.20', 'DuckDB 1.2'],
                'executed' => false,
                'code' => <<<'PY'
import os

import duckdb
import pandas as pd
import polars as pl

# Fichier téléchargé au préalable (environ 50 Mo, près de 3 millions de trajets) :
# https://d37ci6vzurychx.cloudfront.net/trip-data/yellow_tripdata_2024-01.parquet
fichier = "yellow_tripdata_2024-01.parquet"
print("Taille sur disque (Mo) :", round(os.path.getsize(fichier) / 1e6, 1))

# 1. pandas : les colonnes demandées sont chargées en mémoire avant tout calcul.
trajets = pd.read_parquet(fichier, columns=["payment_type", "trip_distance", "total_amount"])
print("Mémoire occupée par pandas (Mo) :", round(trajets.memory_usage(deep=True).sum() / 1e6, 1))
resume_pd = (
    trajets[trajets["trip_distance"] > 0]
    .groupby("payment_type")
    .agg(nb=("total_amount", "size"), montant_moyen=("total_amount", "mean"))
)
print(resume_pd.round(2))

# 2. Polars en mode paresseux : scan_parquet ne lit rien, collect() lance le calcul.
resume_pl = (
    pl.scan_parquet(fichier)
    .filter(pl.col("trip_distance") > 0)
    .group_by("payment_type")
    .agg(pl.len().alias("nb"), pl.col("total_amount").mean().round(2).alias("montant_moyen"))
    .sort("payment_type")
    .collect()
)
print(resume_pl)

# 3. DuckDB : une requête SQL directement sur le fichier Parquet.
resume_db = duckdb.sql(f"""
    SELECT payment_type, COUNT(*) AS nb, ROUND(AVG(total_amount), 2) AS montant_moyen
    FROM read_parquet('{fichier}')
    WHERE trip_distance > 0
    GROUP BY payment_type
    ORDER BY payment_type
""").df()
print(resume_db)
PY,
                'explanations' => [
                    ['title' => 'Importer les trois outils', 'explanation' => 'os sert à lire la taille du fichier. pandas est la référence habituelle ; Polars et DuckDB sont les deux alternatives « mono-machine » comparées ici. Les trois s’installent avec pip et ne demandent aucun serveur.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Mesurer la taille du fichier', 'explanation' => 'Le fichier Parquet de janvier 2024 est téléchargé une fois depuis le site de la ville de New York. os.path.getsize renvoie sa taille en octets, divisée ici par un million pour l’avoir en mégaoctets. C’est la taille compressée, pas la place qu’il prendra en mémoire.', 'line_start' => 7, 'line_end' => 10],
                    ['title' => 'Le calcul en pandas', 'explanation' => 'read_parquet charge trois colonnes en mémoire ; memory_usage(deep=True) mesure la place réellement occupée. Le filtre garde les trajets de distance positive, puis groupby et agg comptent les trajets et calculent le montant moyen par type de paiement. Tout se passe en mémoire, sur un seul cœur pour l’essentiel.', 'line_start' => 12, 'line_end' => 20],
                    ['title' => 'Le même calcul en Polars paresseux', 'explanation' => 'scan_parquet crée une requête sans lire le fichier. Les méthodes filter, group_by, agg et sort ressemblent à celles de pandas. Au moment de collect(), Polars optimise le plan (il ne lit que les trois colonnes utiles et applique le filtre pendant la lecture) et calcule sur tous les cœurs. pl.len() compte les lignes de chaque groupe.', 'line_start' => 22, 'line_end' => 31],
                    ['title' => 'Le même calcul en SQL avec DuckDB', 'explanation' => 'duckdb.sql exécute une requête SQL ; read_parquet désigne le fichier comme une table. DuckDB lit seulement les colonnes et les blocs nécessaires, en parallèle. .df() convertit le résultat en DataFrame pandas, pratique pour la suite de l’analyse.', 'line_start' => 33, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'columns', 'role' => 'Liste des colonnes lues par pd.read_parquet.', 'effect_if_increased' => 'Chaque colonne ajoutée augmente la mémoire et le temps de lecture ; sans columns, tout le fichier est chargé.', 'starting_value' => 'Les seules colonnes utiles au calcul'],
                    ['name' => 'memory_usage(deep=True)', 'role' => 'Mesure la mémoire occupée par chaque colonne, y compris le contenu des textes.', 'effect_if_increased' => 'Sans deep=True, la mémoire des colonnes de texte est sous-estimée.', 'starting_value' => 'deep=True'],
                    ['name' => 'scan_parquet / collect', 'role' => 'Mode paresseux de Polars : la requête est construite puis exécutée en une fois.', 'effect_if_increased' => 'pl.read_parquet (mode immédiat) charge tout le fichier, comme pandas ; le mode paresseux permet à Polars d’optimiser.', 'starting_value' => 'scan_parquet dès que le fichier est gros'],
                    ['name' => 'read_parquet (DuckDB)', 'role' => 'Fonction de table DuckDB qui lit un ou plusieurs fichiers Parquet.', 'effect_if_increased' => 'Un motif comme taxis/*.parquet lit plusieurs fichiers d’un coup, sans changer la requête.', 'starting_value' => 'Le chemin du fichier entre apostrophes'],
                ],
            ],
            [
                'slug' => 'r-arrow-duckdb',
                'language' => 'r',
                'libraries' => ['arrow', 'dplyr', 'DBI', 'duckdb'],
                'target_versions' => ['R 4.4', 'arrow 18.1', 'dplyr 1.1.4', 'duckdb 1.2'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(arrow)
  library(dplyr)
  library(DBI)
  library(duckdb)
})

fichier <- "yellow_tripdata_2024-01.parquet"
cat("Taille sur disque (Mo) :", round(file.size(fichier) / 1e6, 1), "\n")

# 1. dplyr classique : read_parquet charge les colonnes demandées dans un tibble en mémoire.
trajets <- read_parquet(fichier, col_select = c(payment_type, trip_distance, total_amount))
print(format(object.size(trajets), units = "MB"))
trajets |>
  filter(trip_distance > 0) |>
  group_by(payment_type) |>
  summarise(nb = n(), montant_moyen = mean(total_amount)) |>
  print()

# 2. arrow paresseux : open_dataset ne lit rien, collect() lance le calcul.
open_dataset(fichier) |>
  filter(trip_distance > 0) |>
  group_by(payment_type) |>
  summarise(nb = n(), montant_moyen = mean(total_amount)) |>
  arrange(payment_type) |>
  collect() |>
  print()

# 3. DuckDB depuis R : la même requête en SQL, directement sur le fichier.
con <- dbConnect(duckdb())
requete <- "SELECT payment_type, COUNT(*) AS nb, ROUND(AVG(total_amount), 2) AS montant_moyen
            FROM read_parquet('yellow_tripdata_2024-01.parquet')
            WHERE trip_distance > 0 GROUP BY payment_type ORDER BY payment_type"
print(dbGetQuery(con, requete))
dbDisconnect(con, shutdown = TRUE)
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages et mesurer le fichier', 'explanation' => 'arrow lit le format Parquet, dplyr fournit les verbes habituels, DBI et duckdb permettent d’envoyer du SQL à DuckDB. file.size donne la taille du fichier en octets, convertie en mégaoctets.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Le calcul en dplyr classique', 'explanation' => 'read_parquet avec col_select charge trois colonnes dans un tibble. object.size indique la mémoire occupée. La chaîne filter, group_by, summarise est le calcul de référence : nombre de trajets et montant moyen par type de paiement.', 'line_start' => 11, 'line_end' => 18],
                    ['title' => 'Le même code dplyr, exécuté par arrow', 'explanation' => 'open_dataset ouvre le fichier sans le lire. Les mêmes verbes dplyr sont traduits en un plan de calcul arrow, exécuté en parallèle au moment de collect(). Seules les colonnes utiles sont lues. C’est souvent la solution la plus simple pour un utilisateur de dplyr face à un gros fichier.', 'line_start' => 20, 'line_end' => 27],
                    ['title' => 'Le même calcul en SQL avec DuckDB', 'explanation' => 'dbConnect(duckdb()) ouvre une base DuckDB en mémoire. La requête lit le fichier Parquet comme une table ; dbGetQuery renvoie un data.frame. dbDisconnect avec shutdown = TRUE ferme proprement la base.', 'line_start' => 29, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'col_select', 'role' => 'Colonnes lues par read_parquet, avec la syntaxe de dplyr::select.', 'effect_if_increased' => 'Plus de colonnes, plus de mémoire ; sans col_select, tout le fichier est chargé.', 'starting_value' => 'c(colonne1, colonne2)'],
                    ['name' => 'open_dataset', 'role' => 'Ouvre un fichier ou un dossier de fichiers sans les charger.', 'effect_if_increased' => 'Pointé sur un dossier, il traite tous les fichiers comme une seule table.', 'starting_value' => 'Le chemin du fichier ou du dossier'],
                    ['name' => 'units = "MB"', 'role' => 'Unité d’affichage de object.size.', 'effect_if_increased' => '« GB » pour de très gros objets.', 'starting_value' => '"MB"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'ecosysteme-hadoop',
        'title' => 'L’écosystème Hadoop : HDFS, MapReduce, YARN, Hive',
        'level' => 'intermediaire',
        'summary' => 'Comprendre les briques historiques du big data : stocker des fichiers sur plusieurs machines avec HDFS, les traiter avec MapReduce sous YARN et les interroger en SQL avec Hive.',
        'principle' => 'Hadoop est le premier grand système libre de big data. Il repose sur une idée simple : plutôt que d’envoyer les données vers un gros serveur, on les répartit sur de nombreuses machines ordinaires et on envoie le calcul là où se trouvent les données. HDFS (Hadoop Distributed File System, système de fichiers distribué) découpe chaque fichier en blocs de 128 Mo et copie chaque bloc sur trois machines, pour survivre à une panne. MapReduce est le modèle de calcul : une phase map traite chaque bloc en parallèle, une phase reduce regroupe les résultats intermédiaires par clé, comme un GROUP BY. YARN (Yet Another Resource Negotiator) attribue la mémoire et les processeurs du cluster aux différents traitements. Hive ajoute par-dessus un langage proche de SQL, HiveQL, qui décrit des fichiers HDFS comme des tables et traduit les requêtes en traitements distribués. Aujourd’hui, Spark a largement remplacé MapReduce pour le calcul, mais HDFS, YARN et le catalogue de tables de Hive (le metastore) restent très présents en entreprise.',
        'when_to_use' => [
            'Vous travaillez sur un cluster Hadoop existant (fréquent dans les banques, les télécoms, les administrations) et devez y déposer ou retrouver des fichiers.',
            'Vous voulez interroger en SQL des fichiers déjà stockés dans HDFS, sans les recopier dans une base.',
            'Vous voulez comprendre les notions que Spark et les lacs de données ont reprises : blocs, réplication, partitions, localité des données.',
        ],
        'when_to_avoid' => [
            'Vous partez de zéro : un stockage objet cloud (S3, GCS) avec Spark ou un entrepôt de données managé est plus simple à exploiter qu’un cluster Hadoop.',
            'Vos données tiennent sur un ordinateur : DuckDB ou Polars répondent en quelques secondes, sans cluster.',
            'Vous avez besoin de réponses interactives en moins d’une seconde : Hive sur MapReduce est lent au démarrage de chaque requête.',
        ],
        'result_reading' => 'Les commandes hdfs dfs -ls affichent une ligne par fichier, avec les droits, le facteur de réplication (souvent 3), le propriétaire, la taille et la date, comme ls sous Linux. -du -s -h donne la place occupée par le dossier ; selon la version, une deuxième colonne indique la place réelle en tenant compte des copies, environ trois fois plus grande. hdfs fsck liste les blocs de chaque fichier et les machines (DataNodes) qui les hébergent, et doit finir par « HEALTHY » ; « CORRUPT » ou des blocs manquants signalent un problème de cluster. Le job wordcount affiche sa progression (map 100 %, reduce 100 %) puis des compteurs ; le fichier part-r-00000 contient un mot et son nombre d’apparitions par ligne. Côté Hive, SHOW PARTITIONS doit lister annee=2024/mois=1 ; la requête finale renvoie une ligne par quartier (Manhattan en tête, de loin), avec le nombre de trajets et le montant moyen. Si la table renvoie zéro ligne, la partition n’a probablement pas été déclarée : relancez MSCK REPAIR TABLE.',
        'report_sentence' => null,
        'common_errors' => [
            'Copier des milliers de petits fichiers dans HDFS : chaque fichier occupe de la mémoire sur le NameNode, et les traitements lancent une tâche par fichier. Regroupez-les en fichiers de plusieurs centaines de mégaoctets.',
            'Supprimer une table EXTERNAL en pensant effacer les données : DROP TABLE n’efface que la description, les fichiers restent dans HDFS. Avec une table gérée (sans EXTERNAL), c’est l’inverse.',
            'Ajouter des dossiers de partition à la main sans les déclarer : Hive ne les voit pas tant que MSCK REPAIR TABLE ou ALTER TABLE ADD PARTITION n’a pas été lancé.',
            'Relancer un job MapReduce vers un dossier de sortie existant : Hadoop refuse, il faut d’abord le supprimer (hdfs dfs -rm -r).',
            'Lire avec Hive 3 des horodatages Parquet écrits en INT64 (cas des fichiers de taxis récents) : utilisez Hive 4 ou déclarez la colonne en BIGINT.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-stocker-requeter', 'etape-charger', 'outil-hadoop', 'outil-hive', 'outil-sql'],
        'variants' => [
            [
                'slug' => 'bash-hadoop',
                'language' => 'bash',
                'libraries' => ['Hadoop'],
                'target_versions' => ['Hadoop 3.3', 'Bash 5'],
                'executed' => false,
                'code' => <<<'BASH'
#!/usr/bin/env bash
# Commandes HDFS et YARN sur un cluster Hadoop 3 (ou un conteneur de démonstration).
# Fichiers locaux téléchargés au préalable : trajets de taxis de janvier 2024 et table des zones.
set -eu
DOSSIER=/donnees/taxis/annee=2024/mois=01

# 1. Créer des dossiers dans HDFS et y copier les fichiers locaux.
hdfs dfs -mkdir -p "$DOSSIER" /donnees/zones
hdfs dfs -put -f yellow_tripdata_2024-01.parquet "$DOSSIER"/
hdfs dfs -put -f taxi_zone_lookup.csv /donnees/zones/

# 2. Explorer : contenu, place occupée, réplication et taille de bloc.
hdfs dfs -ls -h "$DOSSIER"
hdfs dfs -du -s -h /donnees/taxis
hdfs dfs -stat "%r répliques, blocs de %o octets" "$DOSSIER"/yellow_tripdata_2024-01.parquet
hdfs fsck "$DOSSIER" -files -blocks -locations

# 3. Lire un fichier texte stocké dans HDFS, comme avec cat.
hdfs dfs -cat /donnees/zones/taxi_zone_lookup.csv | head -n 5

# 4. Changer le facteur de réplication d'un fichier (3 par défaut).
hdfs dfs -setrep -w 2 "$DOSSIER"/yellow_tripdata_2024-01.parquet

# 5. YARN : nœuds disponibles et applications en cours.
yarn node -list
yarn application -list

# 6. Lancer le job MapReduce d'exemple fourni avec Hadoop (comptage de mots).
hdfs dfs -rm -r -f /resultats/comptage_mots
hadoop jar "$HADOOP_HOME"/share/hadoop/mapreduce/hadoop-mapreduce-examples-*.jar \
    wordcount /donnees/zones/taxi_zone_lookup.csv /resultats/comptage_mots
hdfs dfs -cat /resultats/comptage_mots/part-r-00000 | head -n 10

# 7. Rapatrier le résultat sur le disque local.
hdfs dfs -get /resultats/comptage_mots ./comptage_mots
BASH,
                'explanations' => [
                    ['title' => 'Préparer le script', 'explanation' => 'set -eu arrête le script à la première commande en échec ou variable non définie. DOSSIER suit la convention annee=…/mois=… : ces noms de sous-dossiers serviront de partitions à Hive.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Déposer des fichiers dans HDFS', 'explanation' => 'hdfs dfs reprend les commandes Unix habituelles, préfixées d’un tiret : -mkdir -p crée les dossiers et leurs parents, -put copie un fichier du disque local vers HDFS (-f écrase un fichier existant). HDFS découpe alors le fichier en blocs et les réplique sur plusieurs machines.', 'line_start' => 7, 'line_end' => 10],
                    ['title' => 'Explorer le stockage distribué', 'explanation' => '-ls -h liste les fichiers avec des tailles lisibles, -du -s -h totalise la place d’un dossier. -stat affiche des informations choisies : %r le facteur de réplication, %o la taille de bloc. hdfs fsck vérifie la santé des fichiers et indique sur quelles machines se trouve chaque bloc.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Lire et régler un fichier', 'explanation' => '-cat envoie le contenu vers la sortie standard ; head n’en garde que 5 lignes. -setrep change le nombre de copies d’un fichier ; -w attend que la réplication soit terminée. Moins de copies économise de la place mais réduit la tolérance aux pannes.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Interroger YARN', 'explanation' => 'yarn node -list montre les machines de calcul disponibles, yarn application -list les traitements en cours (jobs MapReduce, Spark ou Hive). C’est la première vérification quand un traitement semble bloqué en attente de ressources.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Lancer un job MapReduce et récupérer le résultat', 'explanation' => 'Le dossier de sortie est supprimé d’abord, car Hadoop refuse d’écrire dans un dossier existant. hadoop jar lance l’exemple wordcount : la phase map découpe chaque ligne en mots, la phase reduce additionne les occurrences de chaque mot. Le résultat est écrit en fichiers part-r-…, un par tâche reduce ; -get le copie sur le disque local.', 'line_start' => 28, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => '-put -f', 'role' => 'Copie un fichier local vers HDFS en écrasant la version existante.', 'effect_if_increased' => 'Sans -f, la commande échoue si le fichier existe déjà, ce qui protège d’un écrasement involontaire.', 'starting_value' => '-put sans -f pour un premier dépôt'],
                    ['name' => '-setrep -w', 'role' => 'Nombre de copies de chaque bloc du fichier.', 'effect_if_increased' => 'Plus de copies : meilleure tolérance aux pannes et plus de machines pouvant lire le bloc, mais plus de place disque.', 'starting_value' => '3 (valeur par défaut de dfs.replication)'],
                    ['name' => '-h', 'role' => 'Affiche les tailles en Ko, Mo, Go.', 'effect_if_increased' => 'Sans -h, les tailles sont en octets.', 'starting_value' => '-h'],
                    ['name' => 'wordcount entrée sortie', 'role' => 'Dossier ou fichier lu, puis dossier de résultat du job MapReduce.', 'effect_if_increased' => 'Une entrée plus volumineuse lance plus de tâches map, une par bloc.', 'starting_value' => 'Un dossier de sortie qui n’existe pas encore'],
                ],
            ],
            [
                'slug' => 'sql-hive',
                'language' => 'sql',
                'libraries' => ['Hive'],
                'target_versions' => ['Hive 4.0', 'Hadoop 3.3'],
                'executed' => false,
                'code' => <<<'SQL'
-- HiveQL (Hive 4), lancé dans beeline. Les fichiers sont déjà dans HDFS (voir la variante Bash).
CREATE DATABASE IF NOT EXISTS taxis;
USE taxis;

-- 1. Table externe : Hive décrit des fichiers existants sans les déplacer.
CREATE EXTERNAL TABLE IF NOT EXISTS trajets (
    tpep_pickup_datetime TIMESTAMP,
    PULocationID         INT,
    trip_distance        DOUBLE,
    payment_type         BIGINT,
    total_amount         DOUBLE
)
PARTITIONED BY (annee INT, mois INT)
STORED AS PARQUET
LOCATION '/donnees/taxis';

-- 2. Déclarer comme partitions les sous-dossiers annee=2024/mois=01 déjà présents.
MSCK REPAIR TABLE trajets;
SHOW PARTITIONS trajets;

-- 3. Table des zones au format CSV (OpenCSVSerde gère les guillemets, colonnes lues en STRING).
CREATE EXTERNAL TABLE IF NOT EXISTS zones (
    id_zone STRING, quartier STRING, nom_zone STRING, type_zone STRING
)
ROW FORMAT SERDE 'org.apache.hadoop.hive.serde2.OpenCSVSerde'
STORED AS TEXTFILE
LOCATION '/donnees/zones'
TBLPROPERTIES ('skip.header.line.count' = '1');

-- 4. Requête : Hive la traduit en traitements distribués (Tez ou MapReduce) exécutés par YARN.
SELECT z.quartier,
       COUNT(*)                      AS nb_trajets,
       ROUND(AVG(t.total_amount), 2) AS montant_moyen
FROM trajets t
JOIN zones z ON t.PULocationID = CAST(z.id_zone AS INT)
WHERE t.annee = 2024 AND t.mois = 1 AND t.trip_distance > 0
GROUP BY z.quartier
ORDER BY nb_trajets DESC;
SQL,
                'explanations' => [
                    ['title' => 'Créer une base Hive', 'explanation' => 'Une base Hive est un espace de noms qui regroupe des tables. Leur description (colonnes, emplacement, format) est rangée dans le metastore, le catalogue que Spark et d’autres outils savent aussi lire.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Décrire les fichiers Parquet comme une table', 'explanation' => 'EXTERNAL signifie que Hive ne possède pas les fichiers : il se contente de les décrire. Pour un fichier Parquet, Hive associe les colonnes par leur nom, on peut donc n’en déclarer qu’une partie. PARTITIONED BY indique que les dossiers annee=…/mois=… portent des colonnes supplémentaires ; STORED AS et LOCATION donnent le format et l’emplacement dans HDFS.', 'line_start' => 5, 'line_end' => 15],
                    ['title' => 'Enregistrer les partitions', 'explanation' => 'MSCK REPAIR TABLE parcourt le dossier de la table et ajoute au catalogue les partitions trouvées. SHOW PARTITIONS les liste. Grâce aux partitions, une requête filtrée sur annee et mois ne lit que les dossiers concernés.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Décrire un fichier CSV', 'explanation' => 'Pour un CSV, les colonnes sont associées par position : on peut donc leur donner des noms français. OpenCSVSerde sait lire les valeurs entre guillemets du fichier des zones, mais lit toutes les colonnes comme du texte. skip.header.line.count ignore la ligne d’en-tête.', 'line_start' => 21, 'line_end' => 28],
                    ['title' => 'Interroger en HiveQL', 'explanation' => 'La requête ressemble à du SQL standard : jointure, filtre, regroupement et tri. CAST convertit l’identifiant de zone en entier pour la jointure. Le filtre sur annee et mois n’ouvre que la partition de janvier 2024. Hive transforme cette requête en un ou plusieurs traitements distribués, ce qui explique quelques secondes de démarrage même pour un petit résultat.', 'line_start' => 30, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'EXTERNAL', 'role' => 'La table décrit des fichiers sans en être propriétaire.', 'effect_if_increased' => 'Sans EXTERNAL (table gérée), DROP TABLE supprime aussi les fichiers.', 'starting_value' => 'EXTERNAL pour des données partagées'],
                    ['name' => 'PARTITIONED BY', 'role' => 'Colonnes tirées des noms de sous-dossiers.', 'effect_if_increased' => 'Trop de niveaux ou de valeurs (par exemple une partition par jour et par zone) crée une multitude de petits fichiers.', 'starting_value' => 'Une ou deux colonnes de date'],
                    ['name' => 'skip.header.line.count', 'role' => 'Nombre de lignes ignorées en tête de chaque fichier texte.', 'effect_if_increased' => 'Sans cette option, l’en-tête apparaît comme une ligne de données.', 'starting_value' => '1'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'spark-architecture',
        'title' => 'Spark : driver, executors, partitions et évaluation paresseuse',
        'level' => 'intermediaire',
        'summary' => 'Comprendre comment Spark répartit un calcul : un driver qui planifie, des executors qui travaillent, des données en partitions, et des transformations calculées seulement à l’action.',
        'principle' => 'Apache Spark est un moteur de calcul distribué : il exécute un même traitement sur de nombreuses machines, en mémoire. Votre programme s’appelle le driver : il crée une SparkSession, décrit les traitements et les découpe en tâches. Les executors sont des processus lancés sur les machines du cluster ; chacun exécute des tâches sur une partie des données. Les données sont découpées en partitions, et une tâche traite une partition : plus il y a de partitions et de cœurs, plus le travail est parallèle. Spark distingue les transformations (filter, select, groupBy), qui se contentent d’allonger un plan de calcul, et les actions (count, show, écriture), qui déclenchent réellement le calcul : c’est l’évaluation paresseuse. Elle permet à Spark d’optimiser tout le plan avant de lire les données. pandas, lui, calcule chaque ligne de code immédiatement, sur une seule machine. Quand un calcul demande de regrouper des lignes venant de partitions différentes (groupBy, join), Spark doit les redistribuer entre executors : c’est le shuffle, l’opération la plus coûteuse.',
        'when_to_use' => [
            'Vous débutez avec Spark et voulez comprendre pourquoi un code « ne fait rien » avant un show() ou un count().',
            'Vous devez régler un job : nombre de partitions, mémoire, nombre de cœurs.',
            'Vous voulez lire un plan d’exécution (explain) ou la Spark UI pour comprendre où passe le temps.',
        ],
        'when_to_avoid' => [
            'Vous avez seulement besoin d’un résultat sur un fichier de taille modeste : DuckDB ou Polars évitent toute cette mécanique.',
            'Vous cherchez la syntaxe des opérations courantes (filtrer, agréger, joindre) : voyez la fiche sur les DataFrames PySpark.',
            'Votre traitement est une boucle Python ligne par ligne : il ne profitera pas de Spark sans être réécrit en opérations sur des colonnes.',
        ],
        'result_reading' => 'Les premières lignes affichent la version de Spark, le parallélisme par défaut (ici 4, le nombre de cœurs demandés avec local[4]) et l’adresse de la Spark UI, en général http://localhost:4040. printSchema liste les colonnes et leur type (long, double, timestamp_ntz…). Le nombre de partitions après lecture est petit pour un fichier de cette taille, de l’ordre du nombre de cœurs. explain() affiche un plan physique qu’on lit de bas en haut : FileScan parquet (avec PushedFilters qui montre le filtre appliqué pendant la lecture), puis HashAggregate, Exchange hashpartitioning (le shuffle) et un second HashAggregate. Ensuite seulement viennent le nombre de trajets de plus de 10 miles et un petit tableau par type de paiement. Après repartition(16, …), le nombre de partitions doit valoir 16. Si les actions sont très lentes, ouvrez la Spark UI pendant l’exécution : l’onglet Jobs montre les étapes et le nombre de tâches.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire qu’une transformation a été exécutée parce qu’elle ne renvoie pas d’erreur : les erreurs de données n’apparaissent qu’à l’action suivante.',
            'Appeler collect() ou toPandas() sur un gros DataFrame : toutes les données remontent vers le driver, qui manque alors de mémoire.',
            'Garder la valeur par défaut de spark.sql.shuffle.partitions (200) pour un petit volume : 200 tâches minuscules après chaque shuffle, ou trop peu de partitions pour un très gros volume.',
            'Enchaîner plusieurs actions sur le même DataFrame sans cache : Spark recalcule tout le plan à chaque action.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'etape-charger', 'outil-pyspark'],
        'variants' => [
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5', 'Java 17'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F

# Le driver : ce programme Python. Il crée la session et planifie tout le travail.
spark = (
    SparkSession.builder
    .appName("architecture-spark")
    .master("local[4]")  # en local, 4 cœurs jouent le rôle des executors
    .config("spark.sql.shuffle.partitions", "8")
    .getOrCreate()
)
print("Version de Spark :", spark.version)
print("Parallélisme par défaut :", spark.sparkContext.defaultParallelism)
print("Spark UI :", spark.sparkContext.uiWebUrl)

# Lecture : Spark ne lit ici que le schéma, stocké à la fin du fichier Parquet.
trajets = spark.read.parquet("yellow_tripdata_2024-01.parquet")
trajets.printSchema()
print("Partitions après lecture :", trajets.rdd.getNumPartitions())

# Transformations : rien n'est calculé, Spark ajoute des étapes à un plan.
longs = trajets.filter(F.col("trip_distance") > 10)
par_paiement = longs.groupBy("payment_type").agg(F.avg("total_amount").alias("montant_moyen"))
par_paiement.explain()  # affiche le plan physique, toujours sans calcul

# Actions : le driver découpe le plan en étapes (stages) et en tâches, une par partition.
print("Trajets de plus de 10 miles :", longs.count())
par_paiement.orderBy("payment_type").show()

# Repartitionner redistribue les lignes (shuffle) et change le nombre de tâches.
reparti = trajets.repartition(16, "PULocationID")
print("Partitions après repartition :", reparti.rdd.getNumPartitions())

spark.stop()
PY,
                'explanations' => [
                    ['title' => 'Créer la session : le driver', 'explanation' => 'SparkSession est le point d’entrée de Spark. master("local[4]") lance Spark sur votre ordinateur avec 4 threads de calcul ; sur un cluster, on écrirait yarn ou l’adresse du gestionnaire, et les executors seraient sur d’autres machines. spark.sql.shuffle.partitions fixe le nombre de partitions après un shuffle : 8 suffit pour un essai local. getOrCreate réutilise une session existante.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Afficher la configuration', 'explanation' => 'spark.version donne la version, defaultParallelism le nombre de tâches que Spark peut exécuter en même temps, uiWebUrl l’adresse de la Spark UI, l’interface web qui montre les jobs en cours. Elle n’existe que tant que la session est ouverte.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Lire sans calculer', 'explanation' => 'spark.read.parquet ne charge pas les données : il lit le schéma enregistré dans le fichier, ce qui suffit à printSchema. rdd.getNumPartitions indique en combien de morceaux Spark a prévu de découper la lecture, donc combien de tâches liront le fichier.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Transformations et plan', 'explanation' => 'filter et groupBy().agg() sont des transformations : elles renvoient instantanément un nouveau DataFrame, qui n’est qu’une description du calcul. explain() affiche le plan physique choisi par l’optimiseur Catalyst. En pandas, la même ligne filtrerait immédiatement les données en mémoire.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Actions : le calcul a lieu', 'explanation' => 'count et show sont des actions. À chacune, le driver transforme le plan en un job, découpé en étapes séparées par les shuffles, puis en tâches envoyées aux executors. Ici, longs est calculé deux fois (une fois par action) : c’est ce que le cache évite, voir la fiche sur l’optimisation.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Changer le partitionnement', 'explanation' => 'repartition(16, "PULocationID") redistribue les lignes en 16 partitions, en plaçant toutes les lignes d’une même zone dans la même partition. C’est un shuffle complet, donc coûteux : on l’utilise pour équilibrer le travail ou préparer une écriture. spark.stop() libère les ressources.', 'line_start' => 30, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'master', 'role' => 'Où s’exécute Spark : local[n] (n cœurs de la machine), local[*] (tous), yarn, k8s://…', 'effect_if_increased' => 'Plus de cœurs en local accélère les calculs parallèles, jusqu’au nombre de cœurs physiques.', 'starting_value' => 'local[*] pour apprendre'],
                    ['name' => 'spark.sql.shuffle.partitions', 'role' => 'Nombre de partitions créées après un shuffle (groupBy, join).', 'effect_if_increased' => 'Plus de partitions : des tâches plus petites et plus nombreuses ; trop, et le coût de gestion domine.', 'starting_value' => '200 par défaut ; 2 à 4 fois le nombre de cœurs pour un petit volume'],
                    ['name' => 'repartition(n, colonne)', 'role' => 'Redistribue les données en n partitions selon une colonne.', 'effect_if_increased' => 'Plus de partitions, plus de parallélisme mais un shuffle plus coûteux. coalesce(n) réduit le nombre de partitions sans shuffle complet.', 'starting_value' => 'Environ 128 Mo de données par partition'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'pyspark-dataframes',
        'title' => 'DataFrames PySpark : lire, filtrer, agréger, joindre',
        'level' => 'intermediaire',
        'summary' => 'Les opérations courantes sur un DataFrame PySpark (select, filter, withColumn, join, groupBy) mises en regard de leur équivalent pandas, sur les trajets de taxis de New York.',
        'principle' => 'Un DataFrame Spark ressemble à un DataFrame pandas : un tableau avec des colonnes nommées et typées. La différence est qu’il est réparti en partitions sur plusieurs machines et que les opérations sont paresseuses. La syntaxe est proche mais pas identique : select remplace df[colonnes], filter remplace df[masque], withColumn remplace l’affectation d’une nouvelle colonne, join remplace merge, groupBy().agg() remplace groupby().agg(). Les calculs sur les colonnes passent par le module pyspark.sql.functions (importé sous le nom F) : F.col, F.avg, F.hour… Il n’y a pas d’index de lignes : l’ordre des lignes n’est pas garanti sans orderBy. Un DataFrame Spark est immuable : chaque opération renvoie un nouveau DataFrame, qu’il faut réaffecter. On termine souvent en ramenant un petit résultat agrégé dans pandas avec toPandas(), et en écrivant le gros tableau en Parquet.',
        'when_to_use' => [
            'Vos données sont trop grosses pour pandas et vous disposez de Spark (cluster, Databricks, service cloud).',
            'Vous voulez traduire un traitement pandas existant pour qu’il passe à l’échelle.',
            'Vous préparez des données en plusieurs étapes avant de les écrire dans un lac de données en Parquet.',
        ],
        'when_to_avoid' => [
            'Le tableau tient en mémoire : pandas est plus simple, plus riche et plus rapide sur un petit volume.',
            'Vous avez besoin d’opérations qui dépendent de l’ordre des lignes ou d’un index (iloc, shift sans clé de tri) : elles sont difficiles à exprimer en Spark.',
            'L’équipe ne connaît que SQL : Spark SQL donne le même résultat avec une syntaxe familière.',
        ],
        'result_reading' => 'par_quartier.show() affiche au plus 20 lignes encadrées : une par quartier (Manhattan, Queens, Brooklyn, Bronx, Staten Island, EWR, Unknown) et éventuellement une ligne null pour les zones absentes de la table de référence. Manhattan doit dominer très largement le nombre de trajets ; les aéroports, rattachés à Queens et EWR, ont des montants moyens nettement plus élevés. La part de pourboire est comprise entre 0 et 1 (souvent autour de 0,1 en moyenne, les paiements en espèces ayant un pourboire enregistré à 0). print(resume.head()) montre le même tableau au format pandas. La version pandas doit donner les mêmes chiffres, à une différence près : groupby ignore par défaut le groupe des valeurs manquantes. L’écriture crée un dossier trajets_par_quartier avec un sous-dossier Borough=… par quartier.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire trajets.filter(...) sans réaffecter le résultat : le DataFrame d’origine n’est pas modifié.',
            'Combiner des conditions avec and / or au lieu de & et |, ou oublier les parenthèses autour de chaque condition.',
            'Utiliser une fonction Python (UDF) pour un calcul que F propose déjà : les UDF sont bien plus lentes, car les données doivent passer de la JVM à Python.',
            'Joindre deux tables qui ont une colonne du même nom sans la renommer : la colonne devient ambiguë dans les étapes suivantes.',
            'Appeler toPandas() sur le tableau détaillé de plusieurs millions de lignes au lieu du résultat agrégé.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'etape-preparer', 'outil-pyspark', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F

spark = SparkSession.builder.appName("dataframes-taxis").getOrCreate()

# Lire (pandas : pd.read_parquet, pd.read_csv).
trajets = spark.read.parquet("yellow_tripdata_2024-01.parquet")
zones = spark.read.csv("taxi_zone_lookup.csv", header=True, inferSchema=True)

# Sélectionner, filtrer, créer des colonnes (pandas : df[cols], df[masque], df.assign).
trajets = (
    trajets
    .select("PULocationID", "tpep_pickup_datetime", "trip_distance", "tip_amount", "total_amount")
    .filter((F.col("trip_distance") > 0) & (F.col("total_amount") > 0))
    .withColumn("heure", F.hour("tpep_pickup_datetime"))
    .withColumn("part_pourboire", F.col("tip_amount") / F.col("total_amount"))
)

# Joindre (pandas : trajets.merge(zones, left_on="PULocationID", right_on="LocationID", how="left")).
avec_zones = trajets.join(zones, trajets["PULocationID"] == zones["LocationID"], how="left")

# Agréger (pandas : groupby("Borough").agg(...) puis sort_values).
par_quartier = (
    avec_zones.groupBy("Borough")
    .agg(
        F.count("*").alias("nb_trajets"),
        F.round(F.avg("total_amount"), 2).alias("montant_moyen"),
        F.round(F.avg("part_pourboire"), 3).alias("part_pourboire_moy"),
    )
    .orderBy(F.desc("nb_trajets"))
)
par_quartier.show()

# Rapatrier le petit résultat dans pandas ; écrire le gros tableau en Parquet.
resume = par_quartier.toPandas()
print(resume.head())
avec_zones.write.mode("overwrite").partitionBy("Borough").parquet("trajets_par_quartier")

spark.stop()
PY,
                'explanations' => [
                    ['title' => 'Ouvrir la session et lire deux fichiers', 'explanation' => 'spark.read.parquet lit le schéma stocké dans le fichier. Pour un CSV, header=True prend la première ligne comme noms de colonnes et inferSchema=True devine les types en parcourant les données (sinon tout est lu en texte).', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Sélectionner, filtrer, créer des colonnes', 'explanation' => 'select garde cinq colonnes. filter garde les trajets valides ; chaque condition est entre parenthèses et combinée avec &. withColumn ajoute une colonne calculée : l’heure de prise en charge avec F.hour, et la part du pourboire dans le montant. Les parenthèses extérieures permettent d’écrire la chaîne sur plusieurs lignes.', 'line_start' => 10, 'line_end' => 17],
                    ['title' => 'Joindre avec la table des zones', 'explanation' => 'join prend l’autre DataFrame, la condition d’égalité des clés et le type de jointure. how="left" garde tous les trajets, même ceux dont la zone est inconnue. La table des zones est petite : Spark la diffusera souvent automatiquement à chaque executor (broadcast join).', 'line_start' => 19, 'line_end' => 20],
                    ['title' => 'Agréger par quartier', 'explanation' => 'groupBy suivi de agg calcule plusieurs indicateurs par groupe ; alias nomme chaque colonne de résultat, comme les arguments nommés de agg en pandas. orderBy(F.desc(...)) trie par nombre décroissant. show() est l’action qui lance le calcul et affiche les 20 premières lignes.', 'line_start' => 22, 'line_end' => 32],
                    ['title' => 'Revenir à pandas et écrire', 'explanation' => 'toPandas() ramène le résultat sur le driver sous forme de DataFrame pandas : sans risque ici, il n’a que quelques lignes. Le tableau détaillé, lui, est écrit en Parquet, en un sous-dossier par quartier (partitionBy) ; mode("overwrite") remplace un éventuel résultat précédent.', 'line_start' => 34, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'inferSchema', 'role' => 'Devine le type des colonnes d’un CSV.', 'effect_if_increased' => 'Pratique mais coûte une lecture supplémentaire du fichier ; pour un gros CSV, fournissez un schéma explicite.', 'starting_value' => 'True pour un petit fichier de référence'],
                    ['name' => 'how', 'role' => 'Type de jointure : inner, left, right, full, left_anti…', 'effect_if_increased' => 'inner élimine les trajets sans zone ; left les garde avec des valeurs nulles.', 'starting_value' => '"left" pour enrichir une table principale'],
                    ['name' => 'mode', 'role' => 'Comportement si le dossier de sortie existe : error, overwrite, append, ignore.', 'effect_if_increased' => 'append ajoute des fichiers et peut créer des doublons si le job est relancé.', 'starting_value' => '"overwrite" pour un résultat recalculé en entier'],
                    ['name' => 'partitionBy', 'role' => 'Colonnes qui donnent les sous-dossiers de l’écriture.', 'effect_if_increased' => 'Une colonne avec beaucoup de valeurs crée beaucoup de dossiers et de petits fichiers.', 'starting_value' => 'Une colonne à peu de valeurs (date, quartier)'],
                ],
            ],
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'pyarrow 18'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd

# Même traitement en pandas : tout se passe en mémoire, sur une seule machine.
trajets = pd.read_parquet(
    "yellow_tripdata_2024-01.parquet",
    columns=["PULocationID", "tpep_pickup_datetime", "trip_distance", "tip_amount", "total_amount"],
)
zones = pd.read_csv("taxi_zone_lookup.csv")

# Filtrer et créer des colonnes (Spark : filter, withColumn).
trajets = trajets[(trajets["trip_distance"] > 0) & (trajets["total_amount"] > 0)]
trajets = trajets.assign(
    heure=trajets["tpep_pickup_datetime"].dt.hour,
    part_pourboire=trajets["tip_amount"] / trajets["total_amount"],
)

# Joindre (Spark : join(..., how="left")).
avec_zones = trajets.merge(zones, left_on="PULocationID", right_on="LocationID", how="left")

# Agréger (Spark : groupBy().agg().orderBy()).
par_quartier = (
    avec_zones.groupby("Borough")
    .agg(
        nb_trajets=("total_amount", "size"),
        montant_moyen=("total_amount", "mean"),
        part_pourboire_moy=("part_pourboire", "mean"),
    )
    .sort_values("nb_trajets", ascending=False)
)
print(par_quartier.round(3))

# Écrire (Spark : write.partitionBy().parquet()).
avec_zones.to_parquet("trajets_par_quartier", partition_cols=["Borough"])
PY,
                'explanations' => [
                    ['title' => 'Lire les fichiers', 'explanation' => 'read_parquet charge immédiatement les colonnes demandées en mémoire, contrairement à Spark qui attend une action. read_csv devine les types tout seul.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Filtrer et ajouter des colonnes', 'explanation' => 'Le masque booléen joue le rôle de filter ; assign celui de withColumn. .dt.hour extrait l’heure d’une colonne de dates, comme F.hour en Spark.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Joindre', 'explanation' => 'merge avec left_on et right_on correspond à la condition de jointure de Spark. Les deux colonnes de clé sont conservées dans le résultat, comme en Spark.', 'line_start' => 17, 'line_end' => 18],
                    ['title' => 'Agréger et trier', 'explanation' => 'Les agrégations nommées de pandas (nom=(colonne, fonction)) correspondent aux alias de Spark. Attention : groupby écarte par défaut les lignes où Borough est manquant, alors que Spark garde un groupe null. Ajoutez dropna=False pour retrouver le même résultat.', 'line_start' => 20, 'line_end' => 30],
                    ['title' => 'Écrire en Parquet partitionné', 'explanation' => 'partition_cols produit la même organisation en sous-dossiers que partitionBy en Spark. Les deux outils peuvent ensuite relire le dossier de l’autre.', 'line_start' => 32, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'columns', 'role' => 'Colonnes lues dans le fichier Parquet.', 'effect_if_increased' => 'Chaque colonne ajoutée occupe de la mémoire pour toutes les lignes.', 'starting_value' => 'Les colonnes utiles seulement'],
                    ['name' => 'how', 'role' => 'Type de jointure de merge.', 'effect_if_increased' => '"inner" retire les trajets sans zone connue.', 'starting_value' => '"left"'],
                    ['name' => 'partition_cols', 'role' => 'Colonnes qui donnent les sous-dossiers du Parquet écrit.', 'effect_if_increased' => 'Même risque de petits fichiers qu’avec Spark.', 'starting_value' => '["Borough"]'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'spark-sql',
        'title' => 'Spark SQL : requêter des données distribuées en SQL',
        'level' => 'intermediaire',
        'summary' => 'Interroger des fichiers Parquet et CSV en SQL avec Spark : vues temporaires, jointures, fonctions de fenêtrage, paramètres, et passage libre entre SQL et API DataFrame.',
        'principle' => 'Spark SQL est le module de Spark qui exécute des requêtes SQL sur des données distribuées. On déclare d’abord une vue (TEMPORARY VIEW) qui donne un nom de table à un fichier ou à un DataFrame, puis on écrit des requêtes SELECT classiques : WHERE, GROUP BY, JOIN, sous-requêtes, CTE (WITH), fonctions de fenêtrage (OVER). Le SQL et l’API DataFrame passent par le même optimiseur, Catalyst : une requête SQL et le code DataFrame équivalent produisent le même plan et ont les mêmes performances. On peut donc choisir l’écriture la plus lisible pour chaque étape, et passer de l’une à l’autre : spark.sql renvoie un DataFrame, createOrReplaceTempView rend un DataFrame interrogeable en SQL. Le dialecte est proche du SQL standard (c’est celui d’Apache Hive, étendu), avec quelques spécificités comme la lecture directe d’un fichier par parquet.`chemin`. Comparé à pandas, le SQL décrit le résultat voulu, pas les étapes : c’est Spark qui décide de l’ordre d’exécution.',
        'when_to_use' => [
            'Vous connaissez SQL et voulez interroger de gros volumes sans apprendre toute l’API PySpark.',
            'Vous travaillez dans un notebook Databricks ou un outil qui exécute du SQL sur un lac de données.',
            'Vous avez des requêtes complexes (CTE, fenêtres, sous-requêtes) plus lisibles en SQL qu’en chaîne de méthodes.',
        ],
        'when_to_avoid' => [
            'Vous construisez un traitement dynamique (colonnes choisies par programme, boucles) : l’API DataFrame évite d’assembler des chaînes SQL.',
            'Les données sont dans une base relationnelle de taille modeste : interrogez directement la base.',
            'Vous avez besoin d’une réponse interactive en moins d’une seconde sur de petites tables : un moteur comme DuckDB ou une base classique répond plus vite que Spark.',
        ],
        'result_reading' => 'DESCRIBE trajets liste les colonnes et leurs types. La requête 1 renvoie 24 lignes, une par heure de 0 à 23 : le nombre de trajets doit être faible vers 4 ou 5 h du matin et maximal en fin d’après-midi, et la distance moyenne plus élevée la nuit et tôt le matin (trajets vers les aéroports). La requête 2 renvoie au plus 3 lignes par quartier, avec le rang 1, 2, 3 ; deux zones à égalité reçoivent le même rang avec RANK. La requête 3 renvoie une seule ligne, le nombre total de lignes du fichier (près de 3 millions). EXPLAIN FORMATTED affiche le plan sans exécuter la requête. En Python, les deux tableaux par quartier (SQL et API) doivent être identiques, et les deux explain() doivent montrer le même plan. La dernière requête ne garde que les quartiers dont le montant moyen dépasse 25.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier qu’une vue temporaire disparaît à la fin de la session : pour une table durable, utilisez saveAsTable ou CREATE TABLE avec un catalogue (Hive metastore, Unity Catalog).',
            'Construire une requête avec une f-string contenant des valeurs saisies : préférez les paramètres nommés (args) pour éviter les injections et les erreurs de guillemets.',
            'Utiliser des guillemets doubles pour une valeur texte : en Spark SQL, les valeurs se mettent entre apostrophes et les noms de colonnes spéciaux entre accents graves.',
            'Penser que le SQL est plus lent ou plus rapide que l’API DataFrame : c’est le même moteur, comparez les plans avec EXPLAIN.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-stocker-requeter', 'etape-explorer', 'outil-pyspark', 'outil-sql'],
        'variants' => [
            [
                'slug' => 'sql-spark',
                'language' => 'sql',
                'libraries' => ['Spark SQL'],
                'target_versions' => ['Spark 3.5'],
                'executed' => false,
                'code' => <<<'SQL'
-- À lancer dans l'outil spark-sql ou dans une cellule SQL d'un notebook Spark.
CREATE OR REPLACE TEMPORARY VIEW trajets
USING parquet
OPTIONS (path 'yellow_tripdata_2024-01.parquet');

CREATE OR REPLACE TEMPORARY VIEW zones
USING csv
OPTIONS (path 'taxi_zone_lookup.csv', header 'true', inferSchema 'true');

DESCRIBE trajets;

-- 1. Nombre de trajets et distance moyenne par heure de prise en charge.
SELECT hour(tpep_pickup_datetime)   AS heure,
       COUNT(*)                     AS nb_trajets,
       ROUND(AVG(trip_distance), 2) AS distance_moyenne
FROM trajets
WHERE trip_distance > 0
GROUP BY hour(tpep_pickup_datetime)
ORDER BY heure;

-- 2. Jointure, CTE et fenêtre : les 3 zones de départ les plus actives de chaque quartier.
WITH par_zone AS (
    SELECT z.Borough, z.Zone, COUNT(*) AS nb_trajets
    FROM trajets t
    JOIN zones z ON t.PULocationID = z.LocationID
    GROUP BY z.Borough, z.Zone
)
SELECT Borough, Zone, nb_trajets, rang
FROM (
    SELECT *, RANK() OVER (PARTITION BY Borough ORDER BY nb_trajets DESC) AS rang
    FROM par_zone
) classees
WHERE rang <= 3
ORDER BY Borough, rang;

-- 3. Interroger un fichier directement, sans créer de vue.
SELECT COUNT(*) AS nb_lignes FROM parquet.`yellow_tripdata_2024-01.parquet`;

-- 4. Afficher le plan d'exécution au lieu du résultat.
EXPLAIN FORMATTED
SELECT payment_type, SUM(total_amount) AS total FROM trajets GROUP BY payment_type;
SQL,
                'explanations' => [
                    ['title' => 'Déclarer des vues sur les fichiers', 'explanation' => 'CREATE TEMPORARY VIEW … USING donne un nom de table à un fichier, en précisant son format et ses options. Rien n’est lu à ce stade, sauf le schéma. DESCRIBE affiche les colonnes et leurs types, ce qui permet de vérifier la lecture.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Agréger par heure', 'explanation' => 'hour() extrait l’heure d’un horodatage. GROUP BY répète l’expression (on peut aussi écrire GROUP BY 1, la première colonne). Chaque executor calcule des agrégats partiels sur ses partitions, puis Spark les combine après un shuffle.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'CTE, jointure et fonction de fenêtrage', 'explanation' => 'La CTE par_zone compte les trajets par zone après jointure avec la table des zones. RANK() OVER (PARTITION BY Borough ORDER BY nb_trajets DESC) numérote les zones dans chaque quartier, de la plus active à la moins active. Le filtre rang <= 3 doit se faire dans une requête englobante, car une fenêtre ne peut pas être filtrée dans le WHERE de la même requête. C’est l’équivalent de groupby puis rank en pandas.', 'line_start' => 21, 'line_end' => 34],
                    ['title' => 'Lire un fichier sans vue', 'explanation' => 'La syntaxe format.`chemin` interroge directement un fichier ou un dossier. Pratique pour un coup d’œil rapide ; pour une requête répétée, une vue est plus lisible.', 'line_start' => 36, 'line_end' => 37],
                    ['title' => 'Lire le plan', 'explanation' => 'EXPLAIN FORMATTED affiche le plan physique en sections numérotées : lecture du fichier (colonnes lues, filtres poussés), agrégation partielle, échange (shuffle) puis agrégation finale. La requête n’est pas exécutée.', 'line_start' => 39, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'OPTIONS (header, inferSchema)', 'role' => 'Options de lecture du CSV, les mêmes que spark.read.csv.', 'effect_if_increased' => 'Sans header, la ligne d’en-tête devient une ligne de données et les colonnes s’appellent _c0, _c1…', 'starting_value' => 'header ’true’'],
                    ['name' => 'PARTITION BY (fenêtre)', 'role' => 'Groupes dans lesquels la fonction de fenêtrage calcule le rang.', 'effect_if_increased' => 'Sans PARTITION BY, le rang est calculé sur toute la table, ce qui oblige Spark à tout rassembler dans une seule partition.', 'starting_value' => 'La colonne de groupe (ici Borough)'],
                    ['name' => 'RANK / ROW_NUMBER', 'role' => 'Numérotation dans chaque groupe.', 'effect_if_increased' => 'RANK donne le même rang aux ex æquo ; ROW_NUMBER garantit exactement 3 lignes par groupe.', 'starting_value' => 'RANK'],
                ],
            ],
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F

spark = SparkSession.builder.appName("spark-sql-taxis").getOrCreate()

# Enregistrer des DataFrames comme vues SQL (durée de vie : la session).
spark.read.parquet("yellow_tripdata_2024-01.parquet").createOrReplaceTempView("trajets")
spark.read.csv("taxi_zone_lookup.csv", header=True, inferSchema=True).createOrReplaceTempView("zones")

# Une requête SQL renvoie un DataFrame Spark ; :seuil est un paramètre nommé.
par_quartier_sql = spark.sql(
    """
    SELECT z.Borough, COUNT(*) AS nb_trajets, ROUND(AVG(t.total_amount), 2) AS montant_moyen
    FROM trajets t JOIN zones z ON t.PULocationID = z.LocationID
    WHERE t.trip_distance > :seuil
    GROUP BY z.Borough
    ORDER BY nb_trajets DESC
    """,
    args={"seuil": 0},
)
par_quartier_sql.show()

# La même chose avec l'API DataFrame (pandas : merge, groupby, agg, sort_values).
t, z = spark.table("trajets"), spark.table("zones")
par_quartier_api = (
    t.filter(t.trip_distance > 0)
    .join(z, t.PULocationID == z.LocationID)
    .groupBy("Borough")
    .agg(F.count("*").alias("nb_trajets"), F.round(F.avg("total_amount"), 2).alias("montant_moyen"))
    .orderBy(F.desc("nb_trajets"))
)

# Les deux écritures donnent le même plan, optimisé par Catalyst.
par_quartier_sql.explain()
par_quartier_api.explain()

# Mélanger les deux : un résultat de l'API devient une vue interrogeable en SQL.
par_quartier_api.createOrReplaceTempView("resume_quartiers")
spark.sql("SELECT * FROM resume_quartiers WHERE montant_moyen > 25").show()
spark.stop()
PY,
                'explanations' => [
                    ['title' => 'Créer des vues depuis Python', 'explanation' => 'createOrReplaceTempView donne un nom SQL à un DataFrame. La vue n’est pas une copie : c’est le plan de lecture du fichier, réutilisé par chaque requête.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Exécuter une requête paramétrée', 'explanation' => 'spark.sql renvoie un DataFrame, paresseux comme les autres : show() déclenche le calcul. args remplace :seuil par la valeur fournie, de façon sûre (Spark 3.4 et plus). Les triples guillemets permettent d’écrire la requête sur plusieurs lignes.', 'line_start' => 10, 'line_end' => 21],
                    ['title' => 'Le même calcul avec l’API DataFrame', 'explanation' => 'spark.table récupère une vue sous forme de DataFrame. filter, join, groupBy, agg et orderBy reproduisent la requête SQL étape par étape, comme on l’écrirait en pandas avec un masque, merge, groupby, agg et sort_values.', 'line_start' => 23, 'line_end' => 31],
                    ['title' => 'Comparer les plans', 'explanation' => 'explain() affiche le plan physique de chaque version. Ils doivent être identiques : SQL et API sont deux façons d’écrire la même chose, que Catalyst traduit en un seul plan optimisé.', 'line_start' => 33, 'line_end' => 35],
                    ['title' => 'Passer d’une écriture à l’autre', 'explanation' => 'Un DataFrame obtenu par l’API devient une vue, que l’on filtre ensuite en SQL. Dans un vrai projet, on garde l’écriture la plus claire pour chaque étape.', 'line_start' => 37, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'args', 'role' => 'Dictionnaire des paramètres nommés (:nom) de la requête.', 'effect_if_increased' => 'Changer la valeur change le filtre sans réécrire la requête.', 'starting_value' => '{"seuil": 0}'],
                    ['name' => 'createOrReplaceTempView', 'role' => 'Nom SQL donné au DataFrame pour la session courante.', 'effect_if_increased' => 'createOrReplaceGlobalTempView rend la vue visible par toutes les sessions de l’application (préfixe global_temp).', 'starting_value' => 'Un nom court et explicite'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'sparklyr-spark-r',
        'title' => 'Spark depuis R avec sparklyr',
        'level' => 'intermediaire',
        'summary' => 'Piloter Spark depuis R avec sparklyr : les verbes dplyr habituels sont traduits en Spark SQL et exécutés sur le cluster, puis collect() rapatrie le résultat.',
        'principle' => 'sparklyr est un package R qui se connecte à Spark et permet de manipuler des tables Spark avec dplyr. Le principe est le même que dbplyr pour les bases de données : vous écrivez filter, mutate, group_by, summarise ou left_join, sparklyr traduit ce code en SQL et l’envoie à Spark. Les données restent dans Spark ; R ne garde qu’une référence (un objet tbl_spark) et ne reçoit que ce que vous demandez avec collect(). Le code est donc presque identique à du dplyr local, avec deux différences : seules les fonctions que Spark sait traduire sont utilisables (les fonctions R arbitraires ne passent pas), et les fonctions SQL de Spark qui n’existent pas en R, comme hour(), sont transmises telles quelles. sparklyr donne aussi accès au SQL direct par DBI, à l’écriture en Parquet et à MLlib (fonctions ml_…).',
        'when_to_use' => [
            'Vous êtes à l’aise avec dplyr et devez traiter des données trop grosses pour la mémoire de R.',
            'Votre entreprise dispose d’un cluster Spark ou de Databricks et votre équipe travaille en R.',
            'Vous voulez préparer un gros volume dans Spark puis analyser un résultat agrégé avec les outils R habituels (ggplot2, modèles).',
        ],
        'when_to_avoid' => [
            'Les données tiennent en mémoire : dplyr local (ou arrow, duckdb) est plus simple et démarre instantanément.',
            'Votre calcul repose sur des fonctions R spécifiques (packages de modélisation, fonctions personnalisées) appliquées ligne à ligne : elles ne se traduisent pas en SQL.',
            'Vous n’avez pas de Java installé et ne pouvez pas en installer : Spark ne fonctionne pas sans machine virtuelle Java.',
        ],
        'result_reading' => 'show_query(resume) affiche la requête SQL générée : un SELECT avec LEFT JOIN, GROUP BY et ORDER BY, souvent avec des sous-requêtes et des noms de colonnes entre accents graves. print(resume) indique en tête la source (table<…> [?? x 4]), car Spark ne connaît pas le nombre de lignes sans calculer, puis les premières lignes : une par quartier, Manhattan en tête. collect() renvoie un tibble ordinaire, identique au résultat de la version dplyr locale. Le comptage par heure doit afficher 24 lignes. La requête DBI renvoie un data.frame d’une ligne et d’une colonne nb. Si vous obtenez une erreur « Java not found » ou une version de Java refusée, installez Java 17 et vérifiez la variable JAVA_HOME.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser une fonction R que Spark ne connaît pas (par exemple une fonction d’un autre package) dans mutate : la requête échoue à l’exécution avec une erreur SQL.',
            'Appeler collect() sur la table détaillée au lieu du résultat agrégé : tout le volume remonte dans R.',
            'Oublier na.rm = TRUE dans mean : le SQL ignore toujours les valeurs manquantes, dbplyr affiche alors un avertissement pour le rappeler.',
            'Confondre les versions : la version de Spark demandée dans spark_connect doit être installée (spark_install) et compatible avec Java.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'etape-preparer', 'outil-sparklyr', 'outil-dplyr', 'outil-arrow'],
        'variants' => [
            [
                'slug' => 'r-sparklyr',
                'language' => 'r',
                'libraries' => ['sparklyr', 'dplyr', 'DBI'],
                'target_versions' => ['R 4.4', 'sparklyr 1.8', 'Spark 3.5', 'Java 17'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(sparklyr)
  library(dplyr)
  library(DBI)
})

# Une seule fois : spark_install(version = "3.5") télécharge Spark (Java 17 requis).
sc <- spark_connect(master = "local", version = "3.5")

# Lire : les données restent dans Spark, R ne garde qu'une référence.
trajets <- spark_read_parquet(sc, name = "trajets", path = "yellow_tripdata_2024-01.parquet")
zones <- spark_read_csv(sc, name = "zones", path = "taxi_zone_lookup.csv",
                        header = TRUE, infer_schema = TRUE)

# Les verbes dplyr habituels, traduits en Spark SQL.
resume <- trajets |>
  filter(trip_distance > 0, total_amount > 0) |>
  mutate(part_pourboire = tip_amount / total_amount) |>
  left_join(zones, by = c("PULocationID" = "LocationID")) |>
  group_by(Borough) |>
  summarise(nb_trajets = n(),
            montant_moyen = mean(total_amount, na.rm = TRUE),
            part_pourboire_moy = mean(part_pourboire, na.rm = TRUE)) |>
  arrange(desc(nb_trajets))

show_query(resume)                # la requête SQL envoyée à Spark
print(resume)                     # calcule et affiche les premières lignes
resume_local <- collect(resume)   # rapatrie le résultat dans un tibble R

# Une fonction Spark SQL utilisée telle quelle : hour() n'existe pas dans dplyr.
trajets |> mutate(heure = hour(tpep_pickup_datetime)) |> count(heure) |> arrange(heure) |> print(n = 24)

# SQL direct avec DBI, puis écriture du résultat en Parquet.
print(dbGetQuery(sc, "SELECT COUNT(*) AS nb FROM trajets WHERE total_amount > 100"))
spark_write_parquet(resume, path = "resume_quartiers", mode = "overwrite")
spark_disconnect(sc)
RCODE,
                'explanations' => [
                    ['title' => 'Se connecter à Spark', 'explanation' => 'spark_connect démarre Spark (ici en local) et renvoie une connexion sc, utilisée par toutes les autres fonctions. Sur un cluster, master vaut "yarn" ou l’adresse du cluster ; avec Databricks, on utilise method = "databricks_connect". spark_install n’est à lancer qu’une fois.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Lire les fichiers dans Spark', 'explanation' => 'spark_read_parquet et spark_read_csv chargent les fichiers dans Spark et les enregistrent sous un nom de table (name). Les objets R trajets et zones ne contiennent pas les données, seulement un lien vers ces tables.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Écrire du dplyr exécuté par Spark', 'explanation' => 'Cette chaîne est exactement celle qu’on écrirait en dplyr local. Rien n’est calculé à ce stade : resume est une requête en attente. left_join avec by = c("PULocationID" = "LocationID") associe deux colonnes de noms différents.', 'line_start' => 15, 'line_end' => 24],
                    ['title' => 'Voir, calculer, rapatrier', 'explanation' => 'show_query montre le SQL généré, utile pour comprendre une erreur. print lance le calcul et n’affiche que les premières lignes. collect exécute la requête et ramène le résultat entier dans R, sous forme de tibble.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Utiliser une fonction propre à Spark', 'explanation' => 'hour() n’est pas une fonction R chargée ici : sparklyr la transmet telle quelle à Spark SQL, qui la connaît. C’est une différence importante avec dplyr local, où il faudrait lubridate::hour.', 'line_start' => 30, 'line_end' => 31],
                    ['title' => 'SQL direct, écriture et déconnexion', 'explanation' => 'La connexion sc est aussi une connexion DBI : dbGetQuery envoie une requête SQL écrite à la main. spark_write_parquet écrit le résultat sans le faire passer par R. spark_disconnect arrête Spark et libère la mémoire.', 'line_start' => 33, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'master', 'role' => 'Où s’exécute Spark : "local", "yarn", adresse d’un cluster.', 'effect_if_increased' => '"local[4]" limite à 4 cœurs ; "local" utilise tous les cœurs disponibles dans sparklyr.', 'starting_value' => '"local" pour apprendre'],
                    ['name' => 'name', 'role' => 'Nom de la table créée dans Spark, utilisable en SQL.', 'effect_if_increased' => 'Un nom déjà pris remplace la table précédente.', 'starting_value' => 'Le nom de l’objet R'],
                    ['name' => 'memory (spark_read_*)', 'role' => 'Met la table en cache dans Spark au moment de la lecture (TRUE par défaut).', 'effect_if_increased' => 'memory = FALSE évite de charger en mémoire une table lue une seule fois.', 'starting_value' => 'TRUE si la table est réutilisée'],
                    ['name' => 'mode', 'role' => 'Comportement si le dossier de sortie existe.', 'effect_if_increased' => '"append" ajoute des fichiers au lieu de remplacer.', 'starting_value' => '"overwrite"'],
                ],
            ],
            [
                'slug' => 'r-dplyr',
                'language' => 'r',
                'libraries' => ['arrow', 'dplyr', 'lubridate'],
                'target_versions' => ['R 4.4', 'dplyr 1.1.4', 'arrow 18.1', 'lubridate 1.9.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(arrow)
  library(dplyr)
  library(lubridate)
})

# Même traitement en dplyr local : tout est chargé dans la mémoire de R.
trajets <- read_parquet("yellow_tripdata_2024-01.parquet")
zones <- read.csv("taxi_zone_lookup.csv")

resume <- trajets |>
  filter(trip_distance > 0, total_amount > 0) |>
  mutate(part_pourboire = tip_amount / total_amount) |>
  left_join(zones, by = c("PULocationID" = "LocationID")) |>
  group_by(Borough) |>
  summarise(nb_trajets = n(),
            montant_moyen = mean(total_amount, na.rm = TRUE),
            part_pourboire_moy = mean(part_pourboire, na.rm = TRUE)) |>
  arrange(desc(nb_trajets))
print(resume)

# hour() vient ici de lubridate ; dans sparklyr, c'est la fonction Spark SQL du même nom.
trajets |> mutate(heure = hour(tpep_pickup_datetime)) |> count(heure) |> print(n = 24)

# Écriture en Parquet (arrow) : l'équivalent local de spark_write_parquet.
write_parquet(resume, "resume_quartiers.parquet")
RCODE,
                'explanations' => [
                    ['title' => 'Charger les données en mémoire', 'explanation' => 'read_parquet (arrow) charge tout le fichier dans un tibble, read.csv la table des zones. Toutes les lignes occupent la mémoire de R, ce qui fixe la limite de cette approche.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'La même chaîne dplyr', 'explanation' => 'Le code est identique à la version sparklyr, ligne pour ligne. Ici, chaque verbe s’exécute immédiatement en mémoire ; avec sparklyr, il est traduit en SQL et exécuté par Spark. C’est l’intérêt de sparklyr : passer à l’échelle sans réapprendre une syntaxe.', 'line_start' => 11, 'line_end' => 20],
                    ['title' => 'Extraire l’heure', 'explanation' => 'En local, hour() vient de lubridate. Le code ressemble à la version Spark, mais la fonction appelée n’est pas la même : c’est un bon exemple des petites différences à surveiller en passant de l’un à l’autre.', 'line_start' => 22, 'line_end' => 23],
                    ['title' => 'Écrire le résultat', 'explanation' => 'write_parquet écrit un seul fichier Parquet, là où Spark écrit un dossier contenant un fichier par partition.', 'line_start' => 25, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'by', 'role' => 'Correspondance des clés de jointure.', 'effect_if_increased' => 'Plusieurs paires de colonnes joignent sur une clé composée.', 'starting_value' => 'c("PULocationID" = "LocationID")'],
                    ['name' => 'na.rm', 'role' => 'Ignore les valeurs manquantes dans mean.', 'effect_if_increased' => 'Sans na.rm = TRUE, une seule valeur manquante rend la moyenne NA en R local.', 'starting_value' => 'TRUE'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'spark-mllib-pipelines',
        'title' => 'Machine learning distribué avec Spark MLlib : pipelines',
        'level' => 'avance',
        'summary' => 'Entraîner un modèle sur des millions de lignes avec Spark MLlib : préparer les variables (StringIndexer, OneHotEncoder, VectorAssembler), chaîner en Pipeline, évaluer et sauvegarder.',
        'principle' => 'Spark MLlib est la bibliothèque de machine learning de Spark. Elle entraîne des modèles (régression, arbres, forêts aléatoires, gradient boosting, k-means…) sur des données réparties entre plusieurs machines, sans les rassembler. Son organisation ressemble à celle de scikit-learn : des Transformers transforment un DataFrame (comme transform), des Estimators apprennent à partir des données (comme fit) et un Pipeline enchaîne les étapes. Une différence importante : MLlib attend toutes les variables explicatives dans une seule colonne de type vecteur, construite par VectorAssembler. Les variables qualitatives sont d’abord numérotées par StringIndexer, puis encodées en indicatrices par OneHotEncoder. Le Pipeline entraîné (PipelineModel) contient toutes les étapes apprises : on l’applique tel quel aux nouvelles données, ce qui évite les fuites et les oublis de préparation. Ici, on prédit si un client payant par carte laisse un pourboire.',
        'when_to_use' => [
            'Les données d’entraînement ne tiennent pas sur une machine, ou sont déjà dans Spark.',
            'Vous voulez préparer les données et entraîner le modèle dans le même environnement distribué, sans exporter.',
            'Vous devez appliquer un modèle à des centaines de millions de lignes (scoring en lot).',
        ],
        'when_to_avoid' => [
            'Un échantillon de quelques centaines de milliers de lignes suffit : scikit-learn, XGBoost ou LightGBM offrent plus de modèles et de réglages.',
            'Vous avez besoin de deep learning : MLlib n’en propose pas, utilisez PyTorch (éventuellement distribué).',
            'Vous voulez prédire une ligne à la fois avec une latence très faible : un modèle Spark est fait pour le traitement en lot, pas pour une API temps réel.',
        ],
        'result_reading' => 'show(5, truncate=False) affiche cinq lignes de test : la vraie valeur (pourboire 0.0 ou 1.0), le vecteur probability à deux composantes (probabilité de 0, puis de 1, qui somment à 1) et la prédiction (la classe dont la probabilité dépasse 0,5). L’AUC s’affiche ensuite, entre 0,5 (pas mieux que le hasard) et 1 (séparation parfaite). La grande majorité des paiements par carte comportant un pourboire, la classe 1 domine : regardez l’AUC plutôt que l’exactitude, qui serait élevée même pour un modèle qui prédit toujours 1. Une AUC très proche de 1 doit vous faire chercher une fuite (une variable qui contient la réponse, comme total_amount qui inclut le pourboire : c’est pour cela qu’on utilise fare_amount). Le dossier modele_pourboire contient un sous-dossier par étape du pipeline.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier VectorAssembler : les modèles MLlib refusent plusieurs colonnes séparées et attendent une colonne de type vecteur.',
            'Ajuster StringIndexer sur toutes les données avant le découpage : la préparation doit être apprise dans le Pipeline, sur l’entraînement seulement.',
            'Laisser handleInvalid à sa valeur par défaut (error) : une modalité absente de l’entraînement fait échouer la prédiction sur le test.',
            'Utiliser une variable qui contient la cible (total_amount inclut le pourboire) : c’est une fuite de données, l’AUC devient artificiellement parfaite.',
            'Appeler toPandas() sur toutes les prédictions pour calculer les métriques : utilisez les évaluateurs de MLlib, qui calculent de façon distribuée.',
        ],
        'program_part' => $partie,
        'visualization' => 'pipeline',
        'taxonomies' => ['domaine-big-data', 'domaine-machine-learning', 'objectif-classification', 'etape-entrainer', 'outil-pyspark', 'outil-spark-mllib'],
        'variants' => [
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F
from pyspark.ml import Pipeline
from pyspark.ml.feature import StringIndexer, OneHotEncoder, VectorAssembler
from pyspark.ml.classification import LogisticRegression
from pyspark.ml.evaluation import BinaryClassificationEvaluator

spark = SparkSession.builder.appName("mllib-pourboires").getOrCreate()

# Cible : le client laisse-t-il un pourboire ? (paiements par carte, payment_type = 1)
donnees = (
    spark.read.parquet("yellow_tripdata_2024-01.parquet")
    .filter((F.col("payment_type") == 1) & (F.col("trip_distance") > 0) & (F.col("fare_amount") > 0))
    .withColumn("pourboire", (F.col("tip_amount") > 0).cast("double"))
    .withColumn("heure", F.hour("tpep_pickup_datetime"))
    .withColumn("zone_depart", F.col("PULocationID").cast("string"))
    .select("pourboire", "trip_distance", "fare_amount", "passenger_count", "heure", "zone_depart")
    .dropna()
)
entrainement, test = donnees.randomSplit([0.8, 0.2], seed=42)

# Étapes du pipeline (scikit-learn : OneHotEncoder, ColumnTransformer, LogisticRegression).
indexeur = StringIndexer(inputCol="zone_depart", outputCol="zone_index", handleInvalid="keep")
encodeur = OneHotEncoder(inputCols=["zone_index"], outputCols=["zone_vecteur"])
assembleur = VectorAssembler(
    inputCols=["trip_distance", "fare_amount", "passenger_count", "heure", "zone_vecteur"],
    outputCol="variables",
)
regression = LogisticRegression(featuresCol="variables", labelCol="pourboire", maxIter=50, regParam=0.01)
pipeline = Pipeline(stages=[indexeur, encodeur, assembleur, regression])

# Entraîner sur le cluster, puis prédire sur l'échantillon de test.
modele = pipeline.fit(entrainement)
predictions = modele.transform(test)
predictions.select("pourboire", "probability", "prediction").show(5, truncate=False)

# Évaluer : aire sous la courbe ROC, calculée de façon distribuée.
evaluateur = BinaryClassificationEvaluator(labelCol="pourboire", metricName="areaUnderROC")
print("AUC sur le test :", round(evaluateur.evaluate(predictions), 3))

# Sauvegarder le pipeline entraîné (préparation et modèle) pour le réutiliser.
modele.write().overwrite().save("modele_pourboire")
spark.stop()
PY,
                'explanations' => [
                    ['title' => 'Importer MLlib', 'explanation' => 'Le module pyspark.ml contient l’API moderne de MLlib, fondée sur les DataFrames : pipelines, préparation (feature), modèles (classification, regression, clustering) et évaluateurs.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Construire la table d’apprentissage', 'explanation' => 'On garde les paiements par carte, seuls à enregistrer le pourboire. La cible pourboire vaut 1.0 si tip_amount est positif ; MLlib attend une cible numérique de type double. La zone de départ est convertie en texte pour être traitée comme une variable qualitative. fare_amount (prix de la course hors pourboire) est utilisé à la place de total_amount, qui contient la réponse. randomSplit découpe en 80 % / 20 %, avec une graine pour la reproductibilité.', 'line_start' => 10, 'line_end' => 20],
                    ['title' => 'Définir les étapes', 'explanation' => 'StringIndexer remplace chaque zone par un numéro (la plus fréquente reçoit 0) ; handleInvalid="keep" réserve un numéro pour les zones inconnues. OneHotEncoder transforme ce numéro en vecteur creux d’indicatrices. VectorAssembler réunit toutes les variables dans la colonne variables. LogisticRegression est l’estimateur final. Pipeline les enchaîne dans l’ordre, comme sklearn.pipeline.Pipeline.', 'line_start' => 22, 'line_end' => 30],
                    ['title' => 'Entraîner et prédire', 'explanation' => 'fit apprend chaque étape sur l’entraînement (le dictionnaire des zones, puis les coefficients) et renvoie un PipelineModel. transform applique toutes les étapes au test et ajoute les colonnes rawPrediction, probability et prediction.', 'line_start' => 32, 'line_end' => 35],
                    ['title' => 'Évaluer', 'explanation' => 'BinaryClassificationEvaluator calcule l’AUC à partir de la colonne rawPrediction, sans rapatrier les données. metricName="areaUnderPR" donnerait l’aire sous la courbe précision-rappel, plus informative si la classe positive est rare.', 'line_start' => 37, 'line_end' => 39],
                    ['title' => 'Sauvegarder', 'explanation' => 'write().overwrite().save enregistre le pipeline complet dans un dossier. PipelineModel.load("modele_pourboire") le recharge pour noter de nouvelles données dans un autre job.', 'line_start' => 41, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'handleInvalid', 'role' => 'Que faire d’une modalité inconnue : error, skip (supprimer la ligne) ou keep (catégorie à part).', 'effect_if_increased' => 'skip fait disparaître silencieusement des lignes à la prédiction.', 'starting_value' => '"keep"'],
                    ['name' => 'regParam', 'role' => 'Force de la régularisation de la régression logistique.', 'effect_if_increased' => 'Plus grand : coefficients plus petits, modèle plus simple, risque de sous-apprentissage.', 'starting_value' => '0.01'],
                    ['name' => 'maxIter', 'role' => 'Nombre maximal d’itérations de l’optimisation.', 'effect_if_increased' => 'Plus d’itérations : meilleure convergence, temps de calcul plus long (chaque itération parcourt les données).', 'starting_value' => '50 à 100'],
                    ['name' => 'randomSplit([0.8, 0.2], seed=42)', 'role' => 'Proportions et graine du découpage entraînement/test.', 'effect_if_increased' => 'Avec un très gros volume, un test de 10 % suffit largement.', 'starting_value' => '[0.8, 0.2]'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimiser-job-spark',
        'title' => 'Optimiser un job Spark : partitions, cache, broadcast join, Spark UI',
        'level' => 'avance',
        'summary' => 'Accélérer un traitement Spark : lire moins, diffuser les petites tables (broadcast join), mettre en cache les résultats réutilisés, équilibrer les partitions et lire la Spark UI.',
        'principle' => 'Un job Spark lent est presque toujours lent pour l’une de ces raisons : il lit plus de données que nécessaire, il fait des shuffles coûteux, il recalcule plusieurs fois la même chose, ou ses partitions sont déséquilibrées. Lire moins signifie sélectionner les colonnes et filtrer le plus tôt possible : avec Parquet, Spark ne lit alors que les colonnes et les blocs utiles. Pour joindre une grande table à une petite, le broadcast join copie la petite table sur chaque executor, ce qui évite de redistribuer la grande. Le cache garde en mémoire un DataFrame utilisé par plusieurs actions. Le nombre de partitions doit être adapté au volume (de l’ordre de 100 à 200 Mo par partition) et les partitions doivent être de tailles voisines : une partition énorme (skew, déséquilibre) fait attendre toutes les autres. Depuis Spark 3, l’exécution adaptative (AQE) corrige une partie de ces problèmes en cours de route. La Spark UI, à l’adresse affichée au démarrage (souvent le port 4040), montre la durée de chaque étape, le volume lu et échangé et la répartition des tâches : c’est l’outil de diagnostic principal.',
        'when_to_use' => [
            'Un job fonctionne mais prend trop de temps ou coûte trop cher en ressources de cluster.',
            'Un executor manque de mémoire (OutOfMemoryError) ou une étape reste bloquée sur quelques tâches.',
            'Vous mettez un traitement en production et voulez le rendre stable quand le volume augmente.',
        ],
        'when_to_avoid' => [
            'Le job est déjà rapide : optimiser ajoute de la complexité sans bénéfice.',
            'Vous n’avez pas encore mesuré : sans regarder la Spark UI, vous risquez d’optimiser une étape qui n’est pas en cause.',
            'Le problème vient de la logique (une jointure qui multiplie les lignes, un filtre oublié) : corrigez d’abord le résultat, puis la vitesse.',
        ],
        'result_reading' => 'La première ligne donne l’adresse de la Spark UI, à ouvrir dans un navigateur pendant que le script tourne. explain() doit contenir BroadcastHashJoin (et non SortMergeJoin) : c’est la preuve que la petite table est diffusée. Le premier count affiche le nombre total de trajets de l’année ; dans l’onglet Storage de la Spark UI, le DataFrame apparaît alors en cache avec sa taille en mémoire, et les deux show suivants doivent être nettement plus rapides que le count. Le tableau des partitions montre, pour les 5 plus grosses, leur nombre de lignes : des valeurs du même ordre indiquent un bon équilibre ; une partition beaucoup plus grosse que les autres signale un déséquilibre. Dans l’onglet Stages, comparez la durée médiane et maximale des tâches : un maximum très supérieur à la médiane est le même signal. L’écriture doit produire un sous-dossier mois=1 à mois=12, chacun avec peu de fichiers.',
        'report_sentence' => null,
        'common_errors' => [
            'Mettre en cache tout ce qui passe : le cache occupe la mémoire des executors et n’aide que pour un DataFrame réutilisé par plusieurs actions. Pensez à unpersist().',
            'Diffuser une table trop grosse : broadcast envoie toute la table à chaque executor ; au-delà de quelques centaines de mégaoctets, le driver ou les executors saturent.',
            'Appeler repartition(1) ou coalesce(1) pour obtenir un seul fichier sur un gros volume : tout le travail se retrouve sur une seule tâche.',
            'Lire des fichiers mensuels aux schémas différents (type ou casse d’une colonne qui change) sans le vérifier : la lecture échoue ou des colonnes deviennent nulles ; comparez les schémas ou utilisez mergeSchema.',
            'Écrire des milliers de petits fichiers (partitionBy sur une colonne très variée, trop de partitions) : les lectures suivantes deviennent lentes.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-optimiser', 'objectif-industrialiser', 'etape-deployer', 'outil-pyspark'],
        'variants' => [
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F

spark = (
    SparkSession.builder.appName("optimisation-taxis")
    .config("spark.sql.shuffle.partitions", "64")
    .config("spark.sql.adaptive.enabled", "true")
    .getOrCreate()
)
print("Spark UI (à ouvrir pendant l'exécution) :", spark.sparkContext.uiWebUrl)

# 1. Lire moins : colonnes et lignes utiles le plus tôt possible (12 mois dans le dossier taxis/).
trajets = (
    spark.read.parquet("taxis/")
    .select("PULocationID", "tpep_pickup_datetime", "total_amount")
    .filter(F.col("total_amount") > 0)
)
zones = spark.read.csv("taxi_zone_lookup.csv", header=True, inferSchema=True)

# 2. Broadcast join : la petite table des zones est copiée sur chaque executor.
avec_zones = trajets.join(F.broadcast(zones), trajets["PULocationID"] == zones["LocationID"], "left")
avec_zones.explain()  # le plan doit contenir BroadcastHashJoin

# 3. Cache : un résultat réutilisé par plusieurs actions n'est calculé qu'une fois.
avec_zones.cache()
print("Lignes :", avec_zones.count())  # première action : remplit le cache
avec_zones.groupBy("Borough").agg(F.sum("total_amount").alias("chiffre_affaires")).show()
avec_zones.groupBy(F.hour("tpep_pickup_datetime").alias("heure")).count().orderBy("heure").show(24)

# 4. Partitions : combien, et sont-elles équilibrées ?
print("Partitions :", avec_zones.rdd.getNumPartitions())
(avec_zones.groupBy(F.spark_partition_id().alias("partition")).count()
    .orderBy(F.desc("count")).show(5))

# 5. Écrire partitionné par mois, peu de fichiers par dossier plutôt que des centaines de petits.
(avec_zones.withColumn("mois", F.month("tpep_pickup_datetime"))
    .repartition("mois")
    .write.mode("overwrite").partitionBy("mois").parquet("trajets_enrichis"))

avec_zones.unpersist()
spark.stop()
PY,
                'explanations' => [
                    ['title' => 'Configurer la session', 'explanation' => 'spark.sql.shuffle.partitions fixe le nombre de partitions après un shuffle ; 64 convient à quelques gigaoctets. spark.sql.adaptive.enabled active l’exécution adaptative (déjà active par défaut depuis Spark 3.2) : Spark fusionne les partitions trop petites, découpe celles qui sont déséquilibrées et peut choisir un broadcast en cours de route. uiWebUrl donne l’adresse de la Spark UI.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Lire moins', 'explanation' => 'Le dossier taxis/ contient les 12 fichiers mensuels. select et filter juste après la lecture permettent à Spark de ne lire que trois colonnes (projection) et d’appliquer le filtre pendant la lecture (predicate pushdown), grâce aux statistiques stockées dans les fichiers Parquet. En pandas, l’équivalent est l’argument columns de read_parquet.', 'line_start' => 12, 'line_end' => 18],
                    ['title' => 'Diffuser la petite table', 'explanation' => 'F.broadcast indique à Spark que zones (quelques centaines de lignes) peut être copiée entière sur chaque executor. Chacun joint alors ses partitions de trajets localement, sans shuffle de la grande table. explain() permet de vérifier que le plan contient bien BroadcastHashJoin.', 'line_start' => 20, 'line_end' => 22],
                    ['title' => 'Mettre en cache un résultat réutilisé', 'explanation' => 'cache() marque le DataFrame pour être gardé en mémoire (et sur disque si la mémoire manque) ; c’est paresseux, donc la première action (count) le remplit. Les deux agrégations suivantes repartent alors du cache au lieu de relire les 12 fichiers et de refaire la jointure.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Contrôler les partitions', 'explanation' => 'getNumPartitions donne le nombre de partitions. spark_partition_id() renvoie, pour chaque ligne, le numéro de sa partition : en comptant les lignes par partition, on voit si certaines sont beaucoup plus grosses que les autres. Le même diagnostic se lit dans l’onglet Stages de la Spark UI.', 'line_start' => 30, 'line_end' => 33],
                    ['title' => 'Écrire proprement et libérer', 'explanation' => 'repartition("mois") regroupe toutes les lignes d’un mois dans la même partition : partitionBy écrit alors un fichier par dossier mois=…, au lieu d’un fichier par couple (partition, mois). unpersist() libère la mémoire du cache, stop() ferme la session.', 'line_start' => 35, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'spark.sql.shuffle.partitions', 'role' => 'Nombre de partitions après un shuffle.', 'effect_if_increased' => 'Plus de partitions : tâches plus petites, moins de risque de manquer de mémoire, mais plus de coût de gestion et de petits fichiers.', 'starting_value' => 'Volume échangé divisé par 128 à 200 Mo'],
                    ['name' => 'spark.sql.autoBroadcastJoinThreshold', 'role' => 'Taille en dessous de laquelle Spark diffuse automatiquement une table (10 Mo par défaut).', 'effect_if_increased' => 'Un seuil plus haut diffuse des tables plus grosses ; trop haut, risque de saturer la mémoire.', 'starting_value' => '10 Mo, ou F.broadcast explicite'],
                    ['name' => 'cache / persist', 'role' => 'Conserve un DataFrame calculé pour les actions suivantes.', 'effect_if_increased' => 'persist(StorageLevel.DISK_ONLY) économise la mémoire au prix de lectures disque.', 'starting_value' => 'cache() sur un DataFrame utilisé au moins deux fois'],
                    ['name' => 'spark.sql.adaptive.enabled', 'role' => 'Active l’exécution adaptative (AQE).', 'effect_if_increased' => 'Désactivée, Spark garde le plan initial même s’il s’avère mauvais.', 'starting_value' => 'true'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['quand-passer-big-data', 'charger-csv', 'precedente'],
    ['quand-passer-big-data', 'ecosysteme-hadoop', 'suivante'],
    ['quand-passer-big-data', 'polars-dataframes', 'alternative'],
    ['quand-passer-big-data', 'duckdb-gros-fichiers', 'alternative'],
    ['ecosysteme-hadoop', 'quand-passer-big-data', 'precedente'],
    ['ecosysteme-hadoop', 'spark-architecture', 'suivante'],
    ['ecosysteme-hadoop', 'spark-sql', 'alternative'],
    ['spark-architecture', 'ecosysteme-hadoop', 'precedente'],
    ['spark-architecture', 'pyspark-dataframes', 'suivante'],
    ['spark-architecture', 'optimiser-job-spark', 'alternative'],
    ['pyspark-dataframes', 'spark-architecture', 'precedente'],
    ['pyspark-dataframes', 'spark-sql', 'suivante'],
    ['pyspark-dataframes', 'manipuler-tableau', 'alternative'],
    ['pyspark-dataframes', 'agreger-grouper', 'alternative'],
    ['pyspark-dataframes', 'joindre-tables', 'alternative'],
    ['spark-sql', 'pyspark-dataframes', 'precedente'],
    ['spark-sql', 'sparklyr-spark-r', 'suivante'],
    ['spark-sql', 'sql-group-by-having', 'alternative'],
    ['sparklyr-spark-r', 'spark-sql', 'precedente'],
    ['sparklyr-spark-r', 'spark-mllib-pipelines', 'suivante'],
    ['sparklyr-spark-r', 'agreger-grouper', 'alternative'],
    ['spark-mllib-pipelines', 'sparklyr-spark-r', 'precedente'],
    ['spark-mllib-pipelines', 'optimiser-job-spark', 'suivante'],
    ['spark-mllib-pipelines', 'pipelines-preparation', 'alternative'],
    ['optimiser-job-spark', 'spark-mllib-pipelines', 'precedente'],
    ['optimiser-job-spark', 'formats-fichiers-big-data', 'suivante'],
    ['optimiser-job-spark', 'spark-architecture', 'alternative'],
];

return [
    'taxonomies' => $taxonomies,
    'fiches' => $fiches,
    'links' => $liens,
];
