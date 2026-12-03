<?php

// Lot 84 : outils du big data et du data engineering (formats de fichiers, DuckDB, Dask, NoSQL,
// streaming, pipelines ETL/ELT, entrepôts et lacs de données, cloud), huit fiches.
// Code non exécuté : la machine de vérification n'a ni pyarrow, ni duckdb, ni serveurs (Kafka, MongoDB…),
// ni compte cloud. Les outils propres à ce lot sont déclarés dans 83_big_data_spark.php.
// Fil rouge : les trajets des taxis jaunes de New York (fichiers Parquet mensuels, à télécharger)
// et logements_californie.csv pour les exemples simples.

$partie = 'Partie 14 : Big data et data engineering';

$fiches = [
    [
        'slug' => 'formats-fichiers-big-data',
        'title' => 'Formats de fichiers : CSV, Parquet, ORC, Avro, Delta Lake, Iceberg',
        'level' => 'intermediaire',
        'summary' => 'Choisir un format de stockage adapté aux gros volumes : CSV en lignes, Parquet et ORC en colonnes, Avro pour les échanges, Delta Lake et Iceberg pour des tables transactionnelles.',
        'principle' => 'Un CSV range les données ligne par ligne, en texte : il est lisible par tous, mais lourd, sans types, et il faut tout relire même pour une seule colonne. Les formats en colonnes, Parquet et ORC, rangent ensemble les valeurs d’une même colonne, les compressent et stockent des statistiques (minimum, maximum) par bloc de lignes : un outil peut alors lire seulement les colonnes utiles et sauter les blocs qui ne respectent pas un filtre. Parquet est devenu le standard des outils data (pandas, Spark, DuckDB, Polars, arrow) ; ORC est surtout utilisé avec Hive. Avro est un format en lignes, binaire et typé, adapté aux messages et aux échanges entre systèmes, par exemple avec Kafka. Delta Lake et Apache Iceberg ne sont pas de simples formats : ce sont des tables composées de fichiers Parquet et d’un journal de transactions, qui ajoutent les mises à jour, la suppression de lignes, l’historique des versions et l’évolution du schéma. Apache Arrow, enfin, est un format en colonnes en mémoire qui permet à ces outils d’échanger des données sans conversion.',
        'when_to_use' => [
            'Vous stockez des données qui seront relues souvent par des outils d’analyse : convertissez les CSV en Parquet une fois pour toutes.',
            'Vos fichiers sont lourds et lents à lire, ou leurs types (dates, codes à zéros initiaux) se perdent à chaque lecture.',
            'Vous construisez un lac de données et devez choisir entre fichiers Parquet simples et tables Delta Lake ou Iceberg.',
        ],
        'when_to_avoid' => [
            'Le fichier doit être ouvert par des personnes dans un tableur : gardez un CSV ou un fichier Excel pour cet usage.',
            'Vous écrivez une ligne à la fois en continu : Parquet est fait pour écrire de gros blocs, préférez une base de données ou Avro pour des messages.',
            'Les données font quelques mégaoctets et ne sont lues qu’une fois : le gain d’un format en colonnes est alors négligeable.',
        ],
        'result_reading' => 'Le schéma Arrow liste les 9 colonnes de logements_californie.csv avec leur type (double ou int64). La comparaison des tailles doit montrer un fichier Parquet nettement plus petit que le CSV, souvent plusieurs fois plus petit ; le fichier Feather (R) se situe en général entre les deux. Les métadonnées indiquent le nombre de groupes de lignes (1 pour un fichier de cette taille) et de colonnes (9), puis les statistiques de la première colonne : minimum, maximum, nombre de valeurs nulles. La lecture de deux colonnes renvoie 20640 lignes et 2 colonnes, en Arrow comme en pandas. Le dossier partitionné contient deux sous-dossiers tranche_age=ancien et tranche_age=recent ; la dernière ligne donne le nombre de logements de plus de 30 ans, moins de 20640. En R, le résumé final affiche ce nombre et la valeur moyenne de ces logements.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire qu’un fichier Parquet se modifie comme une table : il est immuable. Pour mettre à jour des lignes, on réécrit le fichier ou on utilise Delta Lake ou Iceberg.',
            'Écrire des milliers de petits fichiers Parquet : chacun a ses métadonnées, la lecture devient lente. Visez des fichiers de 100 Mo à 1 Go.',
            'Partitionner sur une colonne à très nombreuses valeurs (identifiant client) : un dossier par valeur, autant de minuscules fichiers.',
            'Mélanger des fichiers aux schémas différents dans un même dossier (une colonne en entier dans un fichier, en texte dans un autre) : la lecture échoue ou force des conversions.',
            'Utiliser pyarrow.orc sous Windows : ce module n’y est pas disponible ; ORC s’écrit plutôt avec Spark ou Hive.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-stocker-requeter', 'etape-charger', 'outil-arrow', 'outil-pandas', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-pyarrow',
                'language' => 'python',
                'libraries' => ['pyarrow', 'pandas'],
                'target_versions' => ['Python 3.12', 'pyarrow 18', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import os

import pandas as pd
import pyarrow.compute as pc
import pyarrow.csv as pv
import pyarrow.dataset as ds
import pyarrow.parquet as pq

# 1. Lire le CSV dans une table Arrow : format en colonnes, types déduits.
table = pv.read_csv("logements_californie.csv")
print(table.schema)

# 2. Écrire en Parquet compressé et comparer les tailles sur disque.
pq.write_table(table, "logements.parquet", compression="zstd")
for nom in ["logements_californie.csv", "logements.parquet"]:
    print(nom, ":", round(os.path.getsize(nom) / 1e6, 2), "Mo")

# 3. Les métadonnées : groupes de lignes et statistiques min/max par colonne.
meta = pq.read_metadata("logements.parquet")
print("Groupes de lignes :", meta.num_row_groups, "| colonnes :", meta.num_columns)
print(meta.row_group(0).column(0).statistics)

# 4. Ne lire que deux colonnes (pandas fait de même avec columns=).
extrait = pq.read_table("logements.parquet", columns=["revenu_median", "valeur_mediane"])
df = pd.read_parquet("logements.parquet", columns=["revenu_median", "valeur_mediane"])
print(extrait.num_rows, extrait.num_columns, df.shape)

# 5. Écrire un jeu partitionné (un dossier par valeur), puis le relire avec un filtre.
tranche = pc.if_else(pc.greater(table["age_median_logement"], 30), "ancien", "recent")
table = table.append_column("tranche_age", tranche)
ds.write_dataset(table, "logements_partitionnes", format="parquet",
                 partitioning=["tranche_age"], partitioning_flavor="hive",
                 existing_data_behavior="overwrite_or_ignore")
jeu = ds.dataset("logements_partitionnes", format="parquet", partitioning="hive")
anciens = jeu.to_table(filter=ds.field("tranche_age") == "ancien", columns=["valeur_mediane"])
print("Logements anciens :", anciens.num_rows)
PY,
                'explanations' => [
                    ['title' => 'Importer les modules d’Arrow', 'explanation' => 'pyarrow est découpé en modules : csv pour lire les CSV, parquet pour le format Parquet, dataset pour les dossiers de fichiers, compute pour les calculs sur colonnes. pandas s’appuie lui-même sur pyarrow pour lire le Parquet.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Lire le CSV en table Arrow', 'explanation' => 'pv.read_csv lit le fichier en parallèle et produit une table Arrow, rangée par colonnes en mémoire. Le schéma affiché donne le nom et le type de chaque colonne, déduits du contenu.', 'line_start' => 9, 'line_end' => 11],
                    ['title' => 'Convertir en Parquet', 'explanation' => 'write_table écrit la table au format Parquet. compression="zstd" donne de très bons taux de compression ; snappy (valeur par défaut) est un peu moins compact mais plus rapide. La boucle compare la taille des deux fichiers sur disque.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Lire les métadonnées', 'explanation' => 'Un fichier Parquet se termine par un pied de page qui décrit le schéma, les groupes de lignes (row groups) et des statistiques par colonne. read_metadata lit seulement ce pied de page, instantanément. Ce sont ces statistiques qui permettent de sauter des blocs entiers lors d’un filtre.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Lire une partie des colonnes', 'explanation' => 'Avec un format en colonnes, lire deux colonnes sur neuf revient à lire à peu près deux neuvièmes du fichier. pq.read_table renvoie une table Arrow ; pd.read_parquet fait la même chose et renvoie un DataFrame pandas.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Partitionner et filtrer à la lecture', 'explanation' => 'pc.if_else crée une colonne tranche_age. write_dataset écrit un sous-dossier par valeur ; partitioning_flavor="hive" donne des noms de la forme tranche_age=ancien, compris par Spark, DuckDB et Hive. À la relecture, le filtre sur tranche_age n’ouvre que le dossier correspondant.', 'line_start' => 28, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'compression', 'role' => 'Algorithme de compression des pages Parquet : snappy, zstd, gzip, none.', 'effect_if_increased' => 'zstd ou gzip : fichiers plus petits, écriture plus lente ; snappy : compromis rapide.', 'starting_value' => '"snappy" par défaut, "zstd" pour l’archivage'],
                    ['name' => 'columns', 'role' => 'Colonnes à lire.', 'effect_if_increased' => 'Chaque colonne ajoutée est lue sur disque et chargée en mémoire.', 'starting_value' => 'Les colonnes utiles'],
                    ['name' => 'partitioning_flavor', 'role' => 'Forme des noms de dossiers de partition.', 'effect_if_increased' => 'Sans "hive", les dossiers portent seulement la valeur (ancien/), moins explicite pour les autres outils.', 'starting_value' => '"hive"'],
                    ['name' => 'existing_data_behavior', 'role' => 'Que faire si le dossier contient déjà des fichiers.', 'effect_if_increased' => '"delete_matching" efface d’abord les partitions réécrites ; "error" refuse d’écrire.', 'starting_value' => '"overwrite_or_ignore"'],
                ],
            ],
            [
                'slug' => 'r-arrow',
                'language' => 'r',
                'libraries' => ['arrow', 'dplyr'],
                'target_versions' => ['R 4.4', 'arrow 18.1', 'dplyr 1.1.4'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(arrow)
  library(dplyr)
})

# 1. Lire le CSV avec arrow (readr::read_csv ferait de même, plus lentement).
logements <- read_csv_arrow("logements_californie.csv")
print(dim(logements))

# 2. Écrire en Parquet (compressé) et en Feather (Arrow IPC), comparer les tailles.
write_parquet(logements, "logements.parquet", compression = "zstd")
write_feather(logements, "logements.feather")
for (nom in c("logements_californie.csv", "logements.parquet", "logements.feather")) {
  cat(nom, ":", round(file.size(nom) / 1e6, 2), "Mo\n")
}

# 3. Le schéma est stocké dans le fichier : pas de types à deviner à la relecture.
print(open_dataset("logements.parquet")$schema)

# 4. Ne lire que deux colonnes.
extrait <- read_parquet("logements.parquet", col_select = c(revenu_median, valeur_mediane))
print(dim(extrait))

# 5. Jeu partitionné : un sous-dossier tranche_age=ancien, un autre tranche_age=recent.
logements |>
  mutate(tranche_age = if_else(age_median_logement > 30, "ancien", "recent")) |>
  write_dataset("logements_partitionnes", format = "parquet", partitioning = "tranche_age")

# 6. Relire en filtrant : seul le dossier tranche_age=ancien est ouvert.
open_dataset("logements_partitionnes") |>
  filter(tranche_age == "ancien") |>
  summarise(nb = n(), valeur_moyenne = mean(valeur_mediane)) |>
  collect() |>
  print()
RCODE,
                'explanations' => [
                    ['title' => 'Lire le CSV', 'explanation' => 'read_csv_arrow lit le fichier avec le moteur d’Arrow, en parallèle, et renvoie un tibble. dim affiche le nombre de lignes et de colonnes.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Écrire en Parquet et en Feather', 'explanation' => 'write_parquet produit un fichier compressé en colonnes, lisible par tous les outils data. write_feather écrit le format Arrow sur disque (IPC) : très rapide à relire depuis R ou Python, mais moins compact. La boucle affiche la taille des trois fichiers.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Consulter le schéma', 'explanation' => 'open_dataset ouvre le fichier sans le lire ; $schema affiche les colonnes et leurs types, enregistrés dans le fichier. Contrairement au CSV, aucune déduction de type n’est nécessaire à la relecture.', 'line_start' => 17, 'line_end' => 18],
                    ['title' => 'Lire deux colonnes', 'explanation' => 'col_select, avec la syntaxe de dplyr::select, limite la lecture aux colonnes utiles : seules leurs données sont lues sur le disque.', 'line_start' => 20, 'line_end' => 22],
                    ['title' => 'Écrire un jeu partitionné', 'explanation' => 'mutate crée la colonne de partition, write_dataset écrit un sous-dossier par valeur, au format tranche_age=valeur (style Hive, par défaut dans arrow).', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Relire avec un filtre', 'explanation' => 'open_dataset sur le dossier reconnaît la partition. Les verbes dplyr sont traduits par arrow : le filtre sur tranche_age élimine directement le dossier recent, puis le résumé est calculé à collect().', 'line_start' => 29, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'compression', 'role' => 'Codec de compression du Parquet.', 'effect_if_increased' => '"zstd" compresse mieux que "snappy", au prix d’une écriture un peu plus lente.', 'starting_value' => '"snappy" par défaut'],
                    ['name' => 'partitioning', 'role' => 'Colonnes qui donnent les sous-dossiers.', 'effect_if_increased' => 'Plusieurs colonnes créent des dossiers imbriqués, et beaucoup plus de fichiers.', 'starting_value' => 'Une colonne à peu de valeurs'],
                    ['name' => 'col_select', 'role' => 'Colonnes lues dans le fichier.', 'effect_if_increased' => 'Sans col_select, tout le fichier est chargé.', 'starting_value' => 'Les colonnes nécessaires'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'duckdb-gros-fichiers',
        'title' => 'DuckDB : analyser de gros fichiers en SQL sur un ordinateur portable',
        'level' => 'debutant',
        'summary' => 'Interroger en SQL des fichiers Parquet et CSV de plusieurs gigaoctets avec DuckDB, depuis Python ou R, sans serveur et sans tout charger en mémoire.',
        'principle' => 'DuckDB est une base de données analytique qui s’installe comme une simple librairie (pip install duckdb, install.packages("duckdb")) et tourne dans votre programme, sans serveur. Elle sait lire directement des fichiers Parquet, CSV ou JSON, y compris plusieurs fichiers à la fois avec un joker (*). Son moteur travaille par colonnes et en parallèle sur tous les cœurs, et ne lit que les colonnes et les blocs nécessaires : il traite couramment des dizaines de millions de lignes sur un portable, et peut déborder sur le disque si la mémoire ne suffit pas. On écrit des requêtes SQL classiques (SELECT, WHERE, GROUP BY, JOIN) et on récupère le résultat sous forme de DataFrame pandas ou de data.frame R. DuckDB peut aussi interroger un DataFrame pandas ou un data.frame R déjà en mémoire, par son nom. C’est souvent la meilleure étape entre pandas ou dplyr, qui saturent, et Spark, qui demande un cluster.',
        'when_to_use' => [
            'Vos fichiers sont trop gros pour pandas ou dplyr mais tiennent sur le disque de votre ordinateur (jusqu’à quelques centaines de gigaoctets).',
            'Vous connaissez SQL et voulez agréger ou joindre plusieurs fichiers sans les charger.',
            'Vous voulez une base locale légère, stockée dans un seul fichier, pour un projet d’analyse.',
        ],
        'when_to_avoid' => [
            'Plusieurs programmes doivent écrire en même temps dans la base : DuckDB n’accepte qu’un seul écrivain, utilisez PostgreSQL.',
            'Les données dépassent ce qu’un disque et une machine peuvent traiter, ou arrivent en flux continu : passez à Spark ou à un entrepôt cloud.',
            'Vous faites surtout des lectures et écritures ligne par ligne (application web, transactions) : une base transactionnelle est plus adaptée.',
        ],
        'result_reading' => 'DESCRIBE renvoie une ligne par colonne des fichiers, avec son type (TIMESTAMP, BIGINT, DOUBLE…). Le tableau par mois doit compter 12 lignes, de 1 à 12, avec quelques millions de trajets par mois, un montant moyen de l’ordre de quelques dizaines de dollars et une part de pourboire autour de 0,1. Si un mois manque, un fichier n’a pas été téléchargé. Le classement des zones affiche 10 lignes ; les zones de Manhattan et les aéroports (JFK, LaGuardia) doivent dominer. La requête sur les logements renvoie une ligne : le nombre de quartiers dont le revenu médian dépasse 8 et leur valeur moyenne, plus élevée que la moyenne générale. En R, show_query affiche la requête SQL produite par dplyr, puis le comptage par type de paiement, trié par effectif décroissant. Le fichier resume_mois.parquet apparaît dans le dossier courant.',
        'report_sentence' => null,
        'common_errors' => [
            'Charger d’abord les fichiers avec pandas puis les donner à DuckDB : vous perdez l’intérêt de la lecture sélective. Laissez DuckDB lire les fichiers.',
            'Ouvrir le même fichier de base .duckdb depuis deux programmes qui écrivent : le second reçoit une erreur de verrou.',
            'Oublier les apostrophes autour du chemin de fichier dans read_parquet : les guillemets doubles désignent un nom de colonne en SQL.',
            'Récupérer en DataFrame un résultat de plusieurs millions de lignes : agrégez dans DuckDB et ne rapatriez que le résumé.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-explorer', 'outil-duckdb', 'outil-sql', 'outil-pandas', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-duckdb',
                'language' => 'python',
                'libraries' => ['duckdb', 'pandas'],
                'target_versions' => ['Python 3.12', 'DuckDB 1.2', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import duckdb
import pandas as pd

# Douze fichiers Parquet de trajets téléchargés dans le dossier taxis/ (environ 40 millions de lignes).
con = duckdb.connect()  # base en mémoire ; duckdb.connect("taxis.duckdb") pour une base sur disque

# 1. Décrire les colonnes sans charger les données ; le joker * réunit les 12 mois.
print(con.sql("DESCRIBE SELECT * FROM read_parquet('taxis/yellow_tripdata_2024-*.parquet')"))

# 2. Agréger par mois (pandas : groupby("mois").agg(...), mais sans tout charger).
par_mois = con.sql("""
    SELECT month(tpep_pickup_datetime)                   AS mois,
           COUNT(*)                                      AS nb_trajets,
           ROUND(AVG(total_amount), 2)                   AS montant_moyen,
           ROUND(SUM(tip_amount) / SUM(total_amount), 3) AS part_pourboire
    FROM read_parquet('taxis/yellow_tripdata_2024-*.parquet')
    WHERE total_amount > 0 AND year(tpep_pickup_datetime) = 2024
    GROUP BY mois
    ORDER BY mois
""").df()
print(par_mois)

# 3. Joindre un Parquet et un CSV dans la même requête (pandas : merge).
top_zones = con.sql("""
    SELECT z.Borough, z.Zone, COUNT(*) AS nb_trajets
    FROM read_parquet('taxis/yellow_tripdata_2024-*.parquet') AS t
    JOIN read_csv('taxi_zone_lookup.csv') AS z ON t.PULocationID = z.LocationID
    GROUP BY ALL
    ORDER BY nb_trajets DESC
    LIMIT 10
""").df()
print(top_zones)

# 4. Interroger un DataFrame pandas déjà en mémoire, en l'appelant par son nom.
logements = pd.read_csv("logements_californie.csv")
print(con.sql("SELECT COUNT(*) AS nb, ROUND(AVG(valeur_mediane), 3) AS valeur_moy FROM logements WHERE revenu_median > 8"))

# 5. Exporter un résultat en Parquet, sans repasser par pandas.
con.sql("COPY (SELECT * FROM par_mois) TO 'resume_mois.parquet' (FORMAT parquet)")
con.close()
PY,
                'explanations' => [
                    ['title' => 'Ouvrir une connexion', 'explanation' => 'duckdb.connect() sans argument crée une base en mémoire, qui disparaît à la fermeture : idéal pour interroger des fichiers. Avec un nom de fichier, les tables créées sont conservées sur disque.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Décrire les fichiers', 'explanation' => 'DESCRIBE devant une requête affiche les colonnes et leurs types sans lire les données. Le motif yellow_tripdata_2024-*.parquet désigne les 12 fichiers mensuels, traités comme une seule table.', 'line_start' => 7, 'line_end' => 8],
                    ['title' => 'Agréger par mois', 'explanation' => 'month() et year() extraient le mois et l’année. Le filtre sur l’année écarte les quelques trajets mal datés présents dans les fichiers. DuckDB ne lit que les quatre colonnes utilisées. .df() convertit le petit résultat en DataFrame pandas.', 'line_start' => 10, 'line_end' => 21],
                    ['title' => 'Joindre fichiers Parquet et CSV', 'explanation' => 'read_csv lit la table des zones en devinant séparateur et types. GROUP BY ALL, propre à DuckDB, regroupe par toutes les colonnes qui ne sont pas des agrégats. LIMIT 10 garde le top 10 après le tri.', 'line_start' => 23, 'line_end' => 32],
                    ['title' => 'Interroger un DataFrame pandas', 'explanation' => 'DuckDB trouve la variable Python logements et la lit comme une table, sans copie. Le résultat s’affiche directement sous forme de tableau DuckDB.', 'line_start' => 34, 'line_end' => 36],
                    ['title' => 'Exporter et fermer', 'explanation' => 'COPY … TO écrit le résultat d’une requête dans un fichier ; ici la requête lit le DataFrame par_mois. Le format Parquet garde les types. close ferme la connexion.', 'line_start' => 38, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'duckdb.connect(chemin)', 'role' => 'Base en mémoire (sans argument) ou fichier de base sur disque.', 'effect_if_increased' => 'Une base sur disque garde les tables entre deux sessions.', 'starting_value' => 'Sans argument pour interroger des fichiers'],
                    ['name' => 'read_parquet(motif)', 'role' => 'Lit un ou plusieurs fichiers Parquet, avec jokers.', 'effect_if_increased' => 'Un motif plus large (taxis/*.parquet) inclut d’autres années sans changer la requête.', 'starting_value' => 'Un motif précis'],
                    ['name' => 'SET threads / memory_limit', 'role' => 'Réglages facultatifs (con.sql("SET memory_limit = ’4GB’")) du nombre de cœurs et de la mémoire.', 'effect_if_increased' => 'Une limite de mémoire plus basse oblige DuckDB à utiliser le disque, plus lentement, mais sans planter.', 'starting_value' => 'Valeurs par défaut (tous les cœurs, 80 % de la mémoire)'],
                ],
            ],
            [
                'slug' => 'r-duckdb',
                'language' => 'r',
                'libraries' => ['DBI', 'duckdb', 'dplyr', 'dbplyr'],
                'target_versions' => ['R 4.4', 'duckdb 1.2', 'dplyr 1.1.4', 'dbplyr 2.5'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(DBI)
  library(duckdb)
  library(dplyr)
})
con <- dbConnect(duckdb())  # base en mémoire ; duckdb(dbdir = "taxis.duckdb") pour un fichier

# 1. SQL sur les 12 fichiers Parquet : le résultat arrive dans un data.frame.
par_mois <- dbGetQuery(con, "
  SELECT month(tpep_pickup_datetime) AS mois,
         COUNT(*)                    AS nb_trajets,
         ROUND(AVG(total_amount), 2) AS montant_moyen
  FROM read_parquet('taxis/yellow_tripdata_2024-*.parquet')
  WHERE total_amount > 0 AND year(tpep_pickup_datetime) = 2024
  GROUP BY mois
  ORDER BY mois")
print(par_mois)

# 2. Les mêmes fichiers avec dplyr : les verbes sont traduits en SQL DuckDB (dbplyr).
trajets <- tbl(con, sql("SELECT * FROM read_parquet('taxis/yellow_tripdata_2024-*.parquet')"))
requete <- trajets |>
  filter(total_amount > 0) |>
  count(payment_type, sort = TRUE)
show_query(requete)
print(collect(requete))

# 3. Enregistrer un data.frame R comme table virtuelle, puis l'interroger en SQL.
duckdb_register(con, "logements", read.csv("logements_californie.csv"))
print(dbGetQuery(con, "SELECT COUNT(*) AS nb, ROUND(AVG(valeur_mediane), 3) AS valeur_moy
                       FROM logements WHERE revenu_median > 8"))
dbDisconnect(con, shutdown = TRUE)
RCODE,
                'explanations' => [
                    ['title' => 'Ouvrir DuckDB depuis R', 'explanation' => 'DuckDB s’utilise via DBI, l’interface standard de R pour les bases de données. dbConnect(duckdb()) crée une base en mémoire ; dbdir donnerait un fichier persistant.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une requête SQL sur les fichiers', 'explanation' => 'dbGetQuery envoie la requête et renvoie un data.frame. La requête est identique à celle de Python : le SQL de DuckDB est le même quel que soit le langage hôte.', 'line_start' => 8, 'line_end' => 17],
                    ['title' => 'Le même travail en dplyr', 'explanation' => 'tbl crée une table paresseuse à partir d’une requête SQL. Les verbes dplyr sont traduits en SQL par dbplyr et exécutés par DuckDB : show_query montre la traduction, collect rapatrie le résultat. C’est la façon de garder la syntaxe dplyr sur des fichiers trop gros pour la mémoire.', 'line_start' => 19, 'line_end' => 25],
                    ['title' => 'Interroger un data.frame R et fermer', 'explanation' => 'duckdb_register expose un data.frame R comme une table DuckDB, sans copie. dbDisconnect ferme la base ; shutdown = TRUE arrête aussi le moteur.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'dbdir', 'role' => 'Fichier de la base DuckDB.', 'effect_if_increased' => 'Avec un fichier, les tables créées (CREATE TABLE) restent disponibles à la session suivante.', 'starting_value' => 'Base en mémoire'],
                    ['name' => 'sort = TRUE', 'role' => 'Trie le comptage par effectif décroissant.', 'effect_if_increased' => 'Sans sort, l’ordre des lignes n’est pas garanti en SQL.', 'starting_value' => 'TRUE'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'dask-paralleliser',
        'title' => 'Dask : paralléliser pandas et NumPy',
        'level' => 'intermediaire',
        'summary' => 'Traiter avec Dask des tableaux plus grands que la mémoire en gardant la syntaxe de pandas et NumPy : partitions, calcul paresseux, compute() et tableau de bord.',
        'principle' => 'Dask est une librairie Python qui découpe un gros calcul en petites tâches exécutées en parallèle, sur les cœurs d’un ordinateur ou sur plusieurs machines. Un Dask DataFrame est une collection de DataFrames pandas, appelés partitions (par exemple un par fichier ou par bloc de lignes) ; un Dask Array est un tableau NumPy découpé en blocs (chunks). Les méthodes sont presque les mêmes que dans pandas et NumPy : filtrer, groupby, mean, read_parquet. Comme Spark, Dask est paresseux : chaque opération ajoute des tâches à un graphe, et rien n’est calculé avant l’appel à compute(), qui renvoie un objet pandas ou NumPy ordinaire. Le planificateur distribué (Client) exécute ce graphe en gardant peu de partitions en mémoire à la fois, et propose un tableau de bord web pour suivre les tâches. Dask reste dans l’écosystème Python : il convient bien à une équipe qui connaît pandas et veut passer à l’échelle sans changer d’outil.',
        'when_to_use' => [
            'Votre code pandas fonctionne sur un échantillon mais pas sur le fichier complet, faute de mémoire.',
            'Vous voulez utiliser tous les cœurs de votre machine pour un calcul pandas ou NumPy.',
            'Vous traitez un ensemble de nombreux fichiers de même structure (un par jour, un par mois).',
        ],
        'when_to_avoid' => [
            'Les données tiennent en mémoire : pandas est plus rapide, sans coût d’organisation des tâches.',
            'Votre calcul demande beaucoup de tris globaux, de jointures entre deux grosses tables ou un index réordonné : Dask y est lent, DuckDB ou Spark sont plus adaptés.',
            'Vous voulez surtout du SQL sur des fichiers : DuckDB est plus simple et souvent plus rapide sur une seule machine.',
        ],
        'result_reading' => 'La première ligne donne l’adresse du tableau de bord (souvent http://127.0.0.1:8787/status) : ouvrez-la pour voir les tâches s’exécuter en barres colorées pendant compute(). Le nombre de partitions vaut au moins 12, un par fichier (plus si les fichiers ont plusieurs groupes de lignes). print(type(resume)) affiche un type Dask DataFrame, preuve que rien n’est encore calculé. Après compute(), vous obtenez un DataFrame pandas avec un index à deux niveaux (mois, type de paiement) et deux colonnes, count et mean ; head(10) en montre les dix premières lignes. La ligne suivante donne le nombre total de trajets et la distance maximale, qui peut être aberrante (des trajets de plusieurs milliers de miles existent dans ces fichiers). Les 5 moyennes du tableau aléatoire doivent être toutes proches de 0,5, puisque les valeurs suivent une loi uniforme entre 0 et 1.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier compute() et s’étonner d’afficher un objet sans valeurs : tant que compute() n’est pas appelé, il n’y a qu’un plan.',
            'Appeler compute() plusieurs fois de suite sur des résultats qui partagent les mêmes données : chaque appel relit les fichiers. Regroupez-les dans un seul dask.compute(a, b).',
            'Créer des partitions trop petites (des milliers de tâches minuscules) ou trop grosses (plus grandes que la mémoire d’un worker) : visez environ 100 Mo par partition.',
            'Lancer le Client sans le bloc if __name__ == "__main__" dans un script : sous Windows et macOS, les processus workers relancent le script et provoquent une erreur.',
            'Utiliser apply avec une fonction Python ligne par ligne : c’est lent en pandas, et à peine moins lent en Dask. Préférez les opérations vectorisées.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'etape-preparer', 'outil-dask', 'outil-pandas', 'outil-numpy'],
        'variants' => [
            [
                'slug' => 'python-dask',
                'language' => 'python',
                'libraries' => ['dask', 'distributed'],
                'target_versions' => ['Python 3.12', 'Dask 2024.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import dask
import dask.array as da
import dask.dataframe as dd
from dask.distributed import Client, LocalCluster

if __name__ == "__main__":
    # Un « cluster » local : 4 processus de calcul (workers), 2 threads chacun.
    cluster = LocalCluster(n_workers=4, threads_per_worker=2, memory_limit="2GB")
    client = Client(cluster)
    print("Tableau de bord :", client.dashboard_link)

    # Dask DataFrame : mêmes méthodes que pandas, données découpées en partitions.
    colonnes = ["tpep_pickup_datetime", "payment_type", "trip_distance", "total_amount"]
    trajets = dd.read_parquet("taxis/yellow_tripdata_2024-*.parquet", columns=colonnes)
    print("Partitions :", trajets.npartitions)
    trajets = trajets[trajets["trip_distance"] > 0]
    trajets["mois"] = trajets["tpep_pickup_datetime"].dt.month

    # Rien n'est calculé : resume est un plan de calcul, pas un tableau.
    resume = trajets.groupby(["mois", "payment_type"])["total_amount"].agg(["count", "mean"])
    print(type(resume))
    resultat = resume.compute()  # lance le calcul en parallèle, renvoie un DataFrame pandas
    print(resultat.round(2).head(10))

    # Calculer plusieurs résultats en une seule lecture des fichiers.
    nb_trajets, distance_max = dask.compute(trajets.shape[0], trajets["trip_distance"].max())
    print(nb_trajets, distance_max)

    # Dask Array : un tableau NumPy découpé en blocs (chunks) de 10 000 lignes.
    generateur = da.random.default_rng(42)
    x = generateur.random((1_000_000, 100), chunks=(10_000, 100))
    moyennes = x.mean(axis=0)  # même syntaxe que NumPy, toujours paresseux
    print(moyennes[:5].compute().round(3))

    client.close()
    cluster.close()
PY,
                'explanations' => [
                    ['title' => 'Démarrer un cluster local', 'explanation' => 'LocalCluster lance des processus workers sur votre machine ; Client s’y connecte et devient le planificateur utilisé par tous les compute(). Sur un vrai cluster, on remplacerait LocalCluster par l’adresse du planificateur. Le bloc if __name__ == "__main__" est indispensable dans un script, car les workers sont lancés comme de nouveaux processus Python.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Lire et transformer comme en pandas', 'explanation' => 'dd.read_parquet accepte un motif de fichiers et ne lit que les colonnes demandées. npartitions donne le nombre de morceaux. Le filtre et la nouvelle colonne s’écrivent exactement comme en pandas, mais ne sont pas encore exécutés.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'Agréger puis calculer', 'explanation' => 'Le groupby est construit comme en pandas : chaque partition calcule des agrégats partiels, puis Dask les combine. type(resume) montre un objet Dask. compute() exécute le graphe sur les workers et renvoie un DataFrame pandas ordinaire, sur lequel round et head fonctionnent normalement.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Plusieurs résultats en une passe', 'explanation' => 'dask.compute reçoit plusieurs calculs paresseux et les exécute ensemble : les fichiers ne sont lus qu’une fois. Appeler compute() séparément sur chacun relirait tout deux fois. trajets.shape[0] est le nombre de lignes, lui aussi paresseux.', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Un tableau NumPy découpé en blocs', 'explanation' => 'da.random.default_rng(42) fournit un générateur reproductible. Le tableau d’un million de lignes et 100 colonnes est découpé en 100 blocs de 10 000 lignes ; mean(axis=0) calcule la moyenne de chaque colonne bloc par bloc. On ne calcule et n’affiche que les 5 premières.', 'line_start' => 29, 'line_end' => 33],
                    ['title' => 'Fermer proprement', 'explanation' => 'close arrête le client puis les workers et libère la mémoire.', 'line_start' => 35, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'n_workers / threads_per_worker', 'role' => 'Nombre de processus de calcul et de threads par processus.', 'effect_if_increased' => 'Plus de workers : plus de parallélisme, mais chacun a moins de mémoire. pandas libère mal le GIL, d’où l’intérêt de plusieurs processus.', 'starting_value' => 'Nombre de cœurs réparti en 2 à 4 threads par worker'],
                    ['name' => 'memory_limit', 'role' => 'Mémoire maximale par worker.', 'effect_if_increased' => 'Au-delà, Dask écrit sur le disque puis redémarre le worker ; une limite plus haute évite ces écritures si la machine le permet.', 'starting_value' => 'Mémoire totale divisée par le nombre de workers'],
                    ['name' => 'chunks', 'role' => 'Taille des blocs d’un Dask Array.', 'effect_if_increased' => 'Des blocs plus grands réduisent le nombre de tâches mais augmentent la mémoire par tâche.', 'starting_value' => 'Blocs de 10 à 100 Mo'],
                    ['name' => 'columns', 'role' => 'Colonnes lues dans les fichiers Parquet.', 'effect_if_increased' => 'Chaque colonne ajoutée est lue dans chaque partition.', 'starting_value' => 'Les colonnes utiles'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'bases-nosql',
        'title' => 'Bases NoSQL : MongoDB, Cassandra, Redis, quand les utiliser',
        'level' => 'intermediaire',
        'summary' => 'Découvrir trois familles de bases NoSQL depuis Python : documents JSON (MongoDB), colonnes larges distribuées (Cassandra), clé-valeur en mémoire (Redis), et savoir quand les préférer à SQL.',
        'principle' => 'NoSQL (« not only SQL ») désigne des bases qui n’organisent pas les données en tables reliées par des clés, comme PostgreSQL. Chaque famille répond à un besoin précis. MongoDB stocke des documents JSON : deux documents d’une même collection peuvent avoir des champs différents, et un document peut contenir des listes ou des sous-documents ; on l’interroge avec des filtres et des pipelines d’agrégation proches d’un groupby. Cassandra répartit d’énormes volumes d’écritures sur de nombreuses machines, sans point unique de panne ; en contrepartie, chaque table est conçue pour une requête précise, définie par sa clé de partition, et les jointures n’existent pas. Redis garde des structures simples (chaînes, compteurs, dictionnaires, classements) en mémoire, avec des temps de réponse de l’ordre de la milliseconde : il sert de cache, de file d’attente ou de compteur en temps réel. Ces bases sacrifient une partie des garanties ou de la souplesse de requête de SQL pour gagner en flexibilité, en volume ou en vitesse. Pour l’analyse, on finit souvent par exporter leurs données vers pandas, un lac de données ou un entrepôt.',
        'when_to_use' => [
            'Les données ont une structure variable ou imbriquée (fiches produits, événements d’application, réponses d’API) : MongoDB.',
            'Vous devez écrire des millions d’événements par seconde et les relire par une clé connue (capteurs, historiques par utilisateur) : Cassandra.',
            'Vous avez besoin d’un cache, d’un compteur ou d’un classement en temps réel : Redis.',
        ],
        'when_to_avoid' => [
            'Vos données sont bien structurées et vous faites des jointures et des analyses variées : une base SQL reste plus simple et plus sûre.',
            'Vous avez besoin de transactions sur plusieurs tables (virements, stocks) : préférez une base relationnelle.',
            'Vous voulez faire de l’analyse exploratoire : ces bases ne sont pas faites pour des requêtes imprévues sur tout le volume ; exportez vers DuckDB, Spark ou un entrepôt.',
        ],
        'result_reading' => 'Avec MongoDB, la boucle find affiche deux dictionnaires, les deux trajets de plus de 10 miles, avec seulement zone_depart et montant (le champ _id est masqué). L’agrégation renvoie un DataFrame de 2 lignes : JFK Airport avec nb = 2 et un montant moyen de 72,75, puis Upper East Side South avec nb = 1 ; ces valeurs découlent directement des quatre documents insérés. Si vous relancez le script, les documents sont insérés une seconde fois et les comptes doublent. Avec Redis, la première exécution affiche « Calculé puis mis en cache », les suivantes « Lu dans le cache » tant que l’heure n’est pas écoulée ; ttl donne le nombre de secondes restantes. hgetall renvoie un dictionnaire de textes (les nombres reviennent en chaînes). Le classement renvoie au plus trois couples (zone, score), JFK Airport en tête. Avec Cassandra, la lecture affiche les trois trajets du 15 janvier, du plus récent au plus ancien, conformément à l’ordre défini dans la table.',
        'report_sentence' => null,
        'common_errors' => [
            'Choisir MongoDB « parce qu’on n’a pas besoin de schéma » : le schéma existe quand même dans le code, sans contrôle. Documentez-le ou utilisez une validation de schéma.',
            'Concevoir une table Cassandra comme une table SQL puis vouloir filtrer sur une colonne hors de la clé : la requête est refusée (ou demande ALLOW FILTERING, qui parcourt tout).',
            'Utiliser Redis comme base principale sans persistance configurée : un redémarrage peut effacer les données.',
            'Écrire un mot de passe ou une adresse de production dans le code : utilisez des variables d’environnement ou un gestionnaire de secrets.',
            'Oublier d’indexer les champs filtrés dans MongoDB : chaque requête parcourt toute la collection.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-charger', 'outil-mongodb', 'outil-redis', 'outil-cassandra', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-pymongo',
                'language' => 'python',
                'libraries' => ['pymongo', 'pandas'],
                'target_versions' => ['Python 3.12', 'MongoDB 7.0', 'pymongo 4.10', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd
from pymongo import ASCENDING, MongoClient

# Serveur MongoDB local de test, sans authentification (en production : adresse lue dans l'environnement).
client = MongoClient("mongodb://localhost:27017")
trajets = client["taxis"]["trajets"]

# Documents JSON : chaque trajet peut avoir des champs différents.
trajets.insert_many([
    {"zone_depart": "JFK Airport", "distance": 17.2, "montant": 70.5, "paiement": "carte",
     "options": ["bagages", "siege_enfant"]},
    {"zone_depart": "Midtown Center", "distance": 1.4, "montant": 12.3, "paiement": "especes"},
    {"zone_depart": "JFK Airport", "distance": 18.9, "montant": 75.0, "paiement": "carte"},
    {"zone_depart": "Upper East Side South", "distance": 2.1, "montant": 15.8, "paiement": "carte",
     "note_client": 5},
])
trajets.create_index([("zone_depart", ASCENDING)])

# find (pandas : df.loc[df["distance"] > 10, ["zone_depart", "montant"]]).
for doc in trajets.find({"distance": {"$gt": 10}}, {"_id": 0, "zone_depart": 1, "montant": 1}):
    print(doc)

# aggregate (pandas : df[df["paiement"] == "carte"].groupby("zone_depart").agg(...)).
etapes = [
    {"$match": {"paiement": "carte"}},
    {"$group": {"_id": "$zone_depart", "nb": {"$sum": 1}, "montant_moyen": {"$avg": "$montant"}}},
    {"$sort": {"nb": -1}},
]
print(pd.DataFrame(list(trajets.aggregate(etapes))))
client.close()
PY,
                'explanations' => [
                    ['title' => 'Se connecter à une collection', 'explanation' => 'MongoClient ouvre la connexion. Une base (taxis) contient des collections (trajets), l’équivalent des tables. Base et collection sont créées automatiquement à la première écriture.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Insérer des documents et créer un index', 'explanation' => 'insert_many ajoute une liste de dictionnaires Python, enregistrés comme documents JSON. Le premier contient une liste (options), le dernier un champ absent des autres (note_client) : MongoDB l’accepte sans modifier de schéma. create_index accélère les recherches sur zone_depart.', 'line_start' => 8, 'line_end' => 17],
                    ['title' => 'Filtrer avec find', 'explanation' => 'Le premier argument est le filtre : {"$gt": 10} signifie « supérieur à 10 ». Le second est la projection : 1 garde un champ, 0 l’exclut. find renvoie un curseur que l’on parcourt avec une boucle.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Agréger avec un pipeline', 'explanation' => 'aggregate applique des étapes dans l’ordre : $match filtre (WHERE), $group regroupe par la valeur de _id et calcule des agrégats ($sum, $avg), $sort trie. Le résultat est converti en DataFrame pandas pour la suite de l’analyse.', 'line_start' => 23, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'Projection', 'role' => 'Champs renvoyés par find.', 'effect_if_increased' => 'Sans projection, tous les champs sont renvoyés, y compris _id.', 'starting_value' => '{"_id": 0, "champ": 1}'],
                    ['name' => '$group', 'role' => 'Clé de regroupement (_id) et agrégats à calculer.', 'effect_if_increased' => 'Une clé composée ({"zone": "$zone_depart", "paiement": "$paiement"}) regroupe sur plusieurs champs.', 'starting_value' => '{"_id": "$champ", "nb": {"$sum": 1}}'],
                    ['name' => 'create_index', 'role' => 'Index sur un ou plusieurs champs.', 'effect_if_increased' => 'Chaque index accélère les lectures mais ralentit un peu les écritures.', 'starting_value' => 'Les champs utilisés dans les filtres fréquents'],
                ],
            ],
            [
                'slug' => 'python-redis',
                'language' => 'python',
                'libraries' => ['redis'],
                'target_versions' => ['Python 3.12', 'Redis 7.4', 'redis-py 5.2'],
                'executed' => false,
                'code' => <<<'PY'
import json

import redis

# Serveur Redis local de test ; decode_responses=True renvoie des textes au lieu d'octets.
r = redis.Redis(host="localhost", port=6379, db=0, decode_responses=True)


def calculer_resume():
    # En pratique, une requête lourde (Spark, DuckDB). Ici, un petit calcul d'exemple.
    trajets = [("Manhattan", 12.5), ("Queens", 48.0), ("Manhattan", 9.0)]
    resume = {}
    for quartier, montant in trajets:
        resume[quartier] = resume.get(quartier, 0) + montant
    return resume


# 1. Cache avec expiration : on ne recalcule que si la clé a disparu.
cle = "resume:quartiers:2024-01"
en_cache = r.get(cle)
if en_cache is None:
    resume = calculer_resume()
    r.set(cle, json.dumps(resume), ex=3600)
    print("Calculé puis mis en cache")
else:
    resume = json.loads(en_cache)
    print("Lu dans le cache")
print(resume, "| expire dans", r.ttl(cle), "secondes")

# 2. Hash : un petit dictionnaire par clé, modifiable champ par champ.
r.hset("chauffeur:42", mapping={"zone": "Queens", "courses": 0})
r.hincrby("chauffeur:42", "courses", 1)
print(r.hgetall("chauffeur:42"))

# 3. Ensemble trié : un classement tenu à jour en temps réel.
for zone in ["JFK Airport", "Midtown Center", "JFK Airport", "Upper East Side South", "JFK Airport"]:
    r.zincrby("classement:zones", 1, zone)
print(r.zrevrange("classement:zones", 0, 2, withscores=True))
PY,
                'explanations' => [
                    ['title' => 'Se connecter', 'explanation' => 'redis.Redis ouvre une connexion vers le serveur. Redis ne connaît que des octets ; decode_responses=True les convertit en chaînes Python.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une fonction coûteuse à éviter', 'explanation' => 'calculer_resume simule un calcul long (dans la réalité, une requête sur un entrepôt). Le résultat est un dictionnaire de totaux par quartier.', 'line_start' => 9, 'line_end' => 15],
                    ['title' => 'Le motif du cache', 'explanation' => 'On cherche d’abord la clé avec get. Si elle est absente (None), on calcule, on enregistre le résultat en JSON avec set et une durée de vie ex=3600 secondes, puis on l’utilise. Sinon, on relit la valeur. ttl renvoie le temps restant avant expiration.', 'line_start' => 18, 'line_end' => 28],
                    ['title' => 'Un dictionnaire modifiable', 'explanation' => 'Un hash range plusieurs champs sous une même clé. hincrby incrémente un champ de façon atomique : deux programmes qui incrémentent en même temps ne perdent aucune mise à jour.', 'line_start' => 30, 'line_end' => 33],
                    ['title' => 'Un classement en temps réel', 'explanation' => 'Un ensemble trié associe un score à chaque membre et le garde trié. zincrby ajoute 1 au score d’une zone ; zrevrange renvoie les 3 premiers, du plus grand score au plus petit, avec leurs scores.', 'line_start' => 35, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'ex', 'role' => 'Durée de vie de la clé, en secondes.', 'effect_if_increased' => 'Plus long : moins de recalculs, mais des données potentiellement moins fraîches.', 'starting_value' => '3600 pour un résumé recalculé chaque heure'],
                    ['name' => 'decode_responses', 'role' => 'Convertit les octets reçus en chaînes de caractères.', 'effect_if_increased' => 'Sans cette option, il faut décoder chaque valeur (b"..." en Python).', 'starting_value' => 'True'],
                    ['name' => 'zrevrange(début, fin)', 'role' => 'Rangs à renvoyer dans le classement, bornes incluses.', 'effect_if_increased' => '0, 9 renvoie le top 10.', 'starting_value' => '0, 2 pour un podium'],
                ],
            ],
            [
                'slug' => 'python-cassandra',
                'language' => 'python',
                'libraries' => ['cassandra-driver'],
                'target_versions' => ['Python 3.12', 'Cassandra 5.0', 'cassandra-driver 3.29'],
                'executed' => false,
                'code' => <<<'PY'
from datetime import date, datetime

from cassandra.cluster import Cluster

# Nœud Cassandra local de test (en production : plusieurs nœuds et une authentification).
cluster = Cluster(["127.0.0.1"], port=9042)
session = cluster.connect()
session.execute("""
    CREATE KEYSPACE IF NOT EXISTS taxis
    WITH replication = {'class': 'SimpleStrategy', 'replication_factor': 1}
""")
session.set_keyspace("taxis")

# La table est pensée pour UNE requête : les trajets d'une zone pour un jour donné.
session.execute("""
    CREATE TABLE IF NOT EXISTS trajets_par_zone (
        zone_depart text,
        jour date,
        heure_depart timestamp,
        id_trajet uuid,
        montant double,
        PRIMARY KEY ((zone_depart, jour), heure_depart, id_trajet)
    ) WITH CLUSTERING ORDER BY (heure_depart DESC, id_trajet ASC)
""")

# Écritures rapides avec une requête préparée.
insertion = session.prepare(
    "INSERT INTO trajets_par_zone (zone_depart, jour, heure_depart, id_trajet, montant) "
    "VALUES (?, ?, ?, uuid(), ?)"
)
for heure, montant in [(8, 23.5), (9, 41.0), (18, 17.2)]:
    depart = datetime(2024, 1, 15, heure, 30)
    session.execute(insertion, ("JFK Airport", depart.date(), depart, montant))

# Lecture par la clé de partition complète : rapide, quel que soit le volume.
lignes = session.execute(
    "SELECT heure_depart, montant FROM trajets_par_zone WHERE zone_depart = %s AND jour = %s",
    ("JFK Airport", date(2024, 1, 15)),
)
for ligne in lignes:
    print(ligne.heure_depart, ligne.montant)
cluster.shutdown()
PY,
                'explanations' => [
                    ['title' => 'Se connecter et créer un keyspace', 'explanation' => 'Cluster désigne un ou plusieurs nœuds de contact ; connect ouvre une session. Un keyspace est l’équivalent d’une base ; il fixe la stratégie de réplication. replication_factor = 1 convient à un seul nœud de test ; en production, on utilise 3 et NetworkTopologyStrategy.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Concevoir la table à partir de la requête', 'explanation' => 'La clé primaire a deux parties. (zone_depart, jour) est la clé de partition : elle décide sur quel nœud sont rangées les lignes, et toutes les lignes d’une même zone et d’un même jour sont stockées ensemble. heure_depart et id_trajet sont les colonnes de tri dans la partition, ici de la plus récente à la plus ancienne. C’est l’inverse de la démarche SQL : on part de la question, pas des entités.', 'line_start' => 14, 'line_end' => 24],
                    ['title' => 'Écrire avec une requête préparée', 'explanation' => 'prepare envoie la requête une fois au serveur, qui l’analyse ; chaque execute ne transmet ensuite que les valeurs. uuid() génère un identifiant unique côté serveur. Les écritures sont le point fort de Cassandra.', 'line_start' => 26, 'line_end' => 33],
                    ['title' => 'Lire par la clé de partition', 'explanation' => 'La requête fournit la zone et le jour, donc la clé de partition complète : Cassandra sait exactement quel nœud interroger. Un filtre sur montant seul serait refusé. Les lignes arrivent dans l’ordre de tri défini dans la table. shutdown ferme les connexions.', 'line_start' => 35, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'replication_factor', 'role' => 'Nombre de copies de chaque donnée dans le cluster.', 'effect_if_increased' => 'Plus de copies : meilleure tolérance aux pannes, plus d’espace disque et d’écritures.', 'starting_value' => '3 en production, 1 en test'],
                    ['name' => 'Clé de partition', 'role' => 'Colonnes qui décident du nœud de stockage et regroupent les lignes lues ensemble.', 'effect_if_increased' => 'Une clé trop grossière (la zone seule) crée des partitions énormes ; trop fine, elle oblige à lire beaucoup de partitions.', 'starting_value' => 'Une entité plus une période (zone et jour)'],
                    ['name' => 'CLUSTERING ORDER BY', 'role' => 'Ordre de tri des lignes dans une partition.', 'effect_if_increased' => 'DESC renvoie les plus récentes d’abord, utile pour « les 10 derniers trajets ».', 'starting_value' => 'heure_depart DESC'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'streaming-kafka-spark',
        'title' => 'Streaming : Kafka et Spark Structured Streaming',
        'level' => 'avance',
        'summary' => 'Traiter des données qui arrivent en continu : publier des événements dans Kafka, puis les agréger par fenêtres de temps avec Spark Structured Streaming.',
        'principle' => 'Le traitement en flux (streaming) calcule des résultats au fur et à mesure que les données arrivent, au lieu d’attendre un fichier complet (traitement par lots, batch). Apache Kafka est le système de transport le plus répandu : des producteurs publient des messages dans un sujet (topic), Kafka les conserve dans un journal découpé en partitions, et des consommateurs les lisent à leur rythme, chacun avec sa position (offset). Spark Structured Streaming lit ce flux comme une table qui grandit sans fin, et l’on écrit les traitements avec la même API que pour un DataFrame classique. Pour agréger, on découpe le temps en fenêtres (par exemple 5 minutes) selon l’heure de l’événement, pas l’heure d’arrivée. Comme des messages peuvent arriver en retard, le watermark (filigrane) indique combien de temps attendre avant de considérer une fenêtre comme terminée. Le checkpoint enregistre les positions lues et l’état des calculs, pour reprendre sans perte ni doublon après un arrêt. Ici, un producteur rejoue des trajets de taxis historiques comme s’ils arrivaient en direct.',
        'when_to_use' => [
            'Les décisions doivent être prises en quelques secondes ou minutes : détection de fraude, alertes, tableaux de bord en direct.',
            'Les données arrivent en continu (capteurs, clics, transactions) et le volume rend les recalculs complets trop coûteux.',
            'Plusieurs applications doivent recevoir les mêmes événements : Kafka les distribue à chacune indépendamment.',
        ],
        'when_to_avoid' => [
            'Un rapport quotidien suffit : un traitement par lots planifié est bien plus simple à développer et à surveiller.',
            'Le volume est faible : une base de données et une requête régulière remplacent avantageusement Kafka et Spark.',
            'L’équipe ne peut pas exploiter un cluster Kafka : préférez un service managé (Amazon Kinesis, Google Pub/Sub, Confluent Cloud) ou un traitement par lots.',
        ],
        'result_reading' => 'Le producteur n’affiche rien tant que tout va bien, puis « Envoi terminé » après environ 100 secondes (10 000 messages à environ 100 par seconde). Un message « Échec de l’envoi » signale un serveur Kafka injoignable ou un sujet inexistant. Côté Spark, la console affiche toutes les 10 secondes un bloc « Batch: 0 », « Batch: 1 »… Chaque bloc contient les lignes mises à jour : une colonne window avec le début et la fin de la fenêtre de 5 minutes (le 1er janvier 2024, puisque les trajets sont rejoués), la zone, le nombre de trajets et le montant moyen. Une même fenêtre peut réapparaître dans plusieurs lots avec un compte qui augmente : c’est le mode update. Si les blocs restent vides, vérifiez que le producteur tourne et que startingOffsets vaut earliest. Arrêtez puis relancez le consommateur : grâce au checkpoint, il reprend là où il s’était arrêté.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le package spark-sql-kafka au lancement : Spark répond qu’il ne trouve pas la source « kafka ».',
            'Agréger sans watermark : Spark garde l’état de toutes les fenêtres indéfiniment, et la mémoire finit par saturer.',
            'Supprimer ou partager le dossier de checkpoint entre deux requêtes : la reprise devient impossible ou mélange les positions.',
            'Utiliser l’heure de traitement au lieu de l’heure de l’événement : les résultats changent selon les retards du réseau.',
            'Envoyer des messages sans clé alors que l’ordre compte : Kafka ne garantit l’ordre qu’à l’intérieur d’une partition, choisie d’après la clé.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-industrialiser', 'etape-deployer', 'outil-kafka', 'outil-pyspark', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-kafka',
                'language' => 'python',
                'libraries' => ['confluent-kafka', 'pandas'],
                'target_versions' => ['Python 3.12', 'Kafka 3.8', 'confluent-kafka 2.6', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import json
import time

import pandas as pd
from confluent_kafka import Producer

# Sujet créé au préalable :
# kafka-topics.sh --create --topic trajets --partitions 3 --bootstrap-server localhost:9092
producteur = Producer({"bootstrap.servers": "localhost:9092", "client.id": "rejoueur-taxis"})


def rapport(erreur, message):
    # Appelée pour chaque message, une fois que Kafka a confirmé (ou refusé) l'écriture.
    if erreur is not None:
        print("Échec de l'envoi :", erreur)


# On rejoue 10 000 trajets historiques, dans l'ordre chronologique, comme s'ils arrivaient en direct.
colonnes = ["tpep_pickup_datetime", "PULocationID", "trip_distance", "total_amount"]
trajets = pd.read_parquet("yellow_tripdata_2024-01.parquet", columns=colonnes)
trajets = trajets[trajets["tpep_pickup_datetime"] >= "2024-01-01"]
trajets = trajets.sort_values("tpep_pickup_datetime").head(10_000)

for ligne in trajets.itertuples(index=False):
    evenement = {
        "heure_depart": ligne.tpep_pickup_datetime.isoformat(),
        "zone_depart": int(ligne.PULocationID),
        "distance": float(ligne.trip_distance),
        "montant": float(ligne.total_amount),
    }
    cle = str(evenement["zone_depart"])  # même zone, même partition : l'ordre est conservé
    producteur.produce("trajets", key=cle, value=json.dumps(evenement), callback=rapport)
    producteur.poll(0)  # traite les confirmations déjà reçues
    time.sleep(0.01)    # environ 100 événements par seconde

producteur.flush()  # attend que tous les messages soient confirmés
print("Envoi terminé")
PY,
                'explanations' => [
                    ['title' => 'Créer un producteur Kafka', 'explanation' => 'Le sujet trajets est créé une fois avec l’outil kafka-topics, ici avec 3 partitions. Producer reçoit un dictionnaire de configuration : bootstrap.servers est l’adresse d’au moins un serveur Kafka (broker), client.id un nom qui apparaît dans les journaux.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Une fonction de confirmation', 'explanation' => 'L’envoi est asynchrone : produce place le message dans une file et rend la main tout de suite. Kafka appelle ensuite rapport avec une erreur éventuelle. Sans ce rappel, un échec passerait inaperçu.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Préparer les événements à rejouer', 'explanation' => 'On lit quatre colonnes du fichier de janvier, on écarte les quelques trajets mal datés, puis on trie par heure de départ et on garde les 10 000 premiers. Le flux simulé respecte ainsi l’ordre chronologique.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Publier chaque trajet', 'explanation' => 'Chaque ligne devient un dictionnaire, converti en JSON. Les conversions int et float transforment les types NumPy en types Python, que json sait écrire. La clé (la zone) détermine la partition : tous les trajets d’une zone vont dans la même partition, dans l’ordre. poll(0) traite les confirmations reçues ; sleep règle le débit.', 'line_start' => 24, 'line_end' => 34],
                    ['title' => 'Vider la file avant de quitter', 'explanation' => 'flush bloque jusqu’à ce que tous les messages en attente aient été confirmés. Sans lui, les derniers messages pourraient être perdus à la fin du programme.', 'line_start' => 36, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'bootstrap.servers', 'role' => 'Adresse(s) des brokers Kafka pour démarrer la connexion.', 'effect_if_increased' => 'Donner plusieurs adresses évite d’échouer si l’une est indisponible.', 'starting_value' => '"localhost:9092" en test'],
                    ['name' => 'key', 'role' => 'Clé du message, qui choisit la partition.', 'effect_if_increased' => 'Sans clé, les messages sont répartis entre partitions et leur ordre global n’est plus garanti.', 'starting_value' => 'L’identifiant de l’entité suivie'],
                    ['name' => '--partitions', 'role' => 'Nombre de partitions du sujet.', 'effect_if_increased' => 'Plus de partitions : plus de consommateurs en parallèle, mais plus de fichiers et de connexions.', 'starting_value' => '3 à 6 pour commencer'],
                    ['name' => 'time.sleep', 'role' => 'Pause entre deux messages, pour simuler un débit.', 'effect_if_increased' => 'Une pause plus longue ralentit le flux simulé.', 'starting_value' => '0.01 (environ 100 messages par seconde)'],
                ],
            ],
            [
                'slug' => 'python-pyspark',
                'language' => 'python',
                'libraries' => ['pyspark'],
                'target_versions' => ['Python 3.12', 'Spark 3.5', 'Kafka 3.8'],
                'executed' => false,
                'code' => <<<'PY'
from pyspark.sql import SparkSession
from pyspark.sql import functions as F

# Lancement : spark-submit --packages org.apache.spark:spark-sql-kafka-0-10_2.12:3.5.1 consommateur.py
spark = SparkSession.builder.appName("trajets-en-continu").getOrCreate()
schema = "heure_depart STRING, zone_depart INT, distance DOUBLE, montant DOUBLE"

# 1. Source : le sujet Kafka, lu comme une table qui grandit sans fin.
flux = (
    spark.readStream.format("kafka")
    .option("kafka.bootstrap.servers", "localhost:9092")
    .option("subscribe", "trajets")
    .option("startingOffsets", "earliest")
    .load()
)

# 2. Décoder le JSON du champ value (des octets) en colonnes typées.
trajets = (
    flux.select(F.from_json(F.col("value").cast("string"), schema).alias("t"))
    .select("t.*")
    .withColumn("heure_depart", F.to_timestamp("heure_depart"))
)

# 3. Agréger par fenêtre de 5 minutes et par zone ; tolérer 10 minutes de retard.
par_fenetre = (
    trajets.withWatermark("heure_depart", "10 minutes")
    .groupBy(F.window("heure_depart", "5 minutes"), "zone_depart")
    .agg(F.count("*").alias("nb_trajets"), F.round(F.avg("montant"), 2).alias("montant_moyen"))
)

# 4. Puits (sink) : afficher les fenêtres mises à jour toutes les 10 secondes.
requete = (
    par_fenetre.writeStream
    .outputMode("update")
    .format("console")
    .option("truncate", "false")
    .option("checkpointLocation", "checkpoints/trajets")
    .trigger(processingTime="10 seconds")
    .start()
)
requete.awaitTermination()
PY,
                'explanations' => [
                    ['title' => 'Préparer la session et le schéma', 'explanation' => 'Le connecteur Kafka de Spark est un package séparé, ajouté au lancement avec --packages (sa version doit correspondre à celle de Spark). Le schéma des messages JSON est décrit en une chaîne de type DDL, plus courte qu’un StructType.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Lire le sujet Kafka', 'explanation' => 'readStream remplace read : le résultat est un DataFrame de flux. subscribe désigne le sujet ; startingOffsets="earliest" lit depuis le début lors du premier démarrage. Chaque ligne contient la clé, la valeur (en octets), le sujet, la partition, l’offset et l’horodatage Kafka.', 'line_start' => 8, 'line_end' => 15],
                    ['title' => 'Décoder les messages', 'explanation' => 'value est converti en texte, puis from_json le découpe selon le schéma dans une colonne structurée t ; select("t.*") en fait des colonnes ordinaires. to_timestamp transforme le texte ISO en horodatage, indispensable pour les fenêtres.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Agréger par fenêtres de temps', 'explanation' => 'F.window range chaque trajet dans une fenêtre de 5 minutes selon son heure de départ. Le groupBy fonctionne ensuite comme sur un DataFrame classique. withWatermark autorise 10 minutes de retard : au-delà, une fenêtre est close, son état est libéré et les retardataires sont ignorés.', 'line_start' => 24, 'line_end' => 29],
                    ['title' => 'Démarrer la requête continue', 'explanation' => 'writeStream décrit la sortie. outputMode("update") n’écrit que les lignes modifiées depuis le dernier lot. format("console") affiche dans le terminal, utile pour apprendre ; en production, on écrit dans une table Delta, un autre sujet Kafka ou une base. checkpointLocation enregistre offsets et état. trigger déclenche un micro-lot toutes les 10 secondes ; start lance la requête, awaitTermination bloque le programme tant qu’elle tourne.', 'line_start' => 31, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'startingOffsets', 'role' => 'Où commencer la lecture au tout premier démarrage : earliest ou latest.', 'effect_if_increased' => '"latest" ignore l’historique et ne lit que les nouveaux messages. Après un redémarrage, c’est le checkpoint qui décide.', 'starting_value' => '"earliest" pour apprendre'],
                    ['name' => 'withWatermark', 'role' => 'Retard maximal accepté pour un événement.', 'effect_if_increased' => 'Plus long : moins de données perdues, mais plus d’état en mémoire et des résultats définitifs plus tardifs.', 'starting_value' => 'Quelques minutes'],
                    ['name' => 'window', 'role' => 'Durée des fenêtres d’agrégation.', 'effect_if_increased' => 'Des fenêtres plus longues lissent les variations mais réagissent moins vite.', 'starting_value' => '"5 minutes"'],
                    ['name' => 'outputMode', 'role' => 'Lignes écrites à chaque lot : append, update ou complete.', 'effect_if_increased' => '"complete" réécrit tout le tableau à chaque lot ; "append" n’écrit une fenêtre qu’une fois close par le watermark.', 'starting_value' => '"update"'],
                    ['name' => 'trigger(processingTime)', 'role' => 'Fréquence des micro-lots.', 'effect_if_increased' => 'Un intervalle plus long regroupe plus de messages par lot, avec une latence plus grande.', 'starting_value' => '"10 seconds"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'pipelines-etl-elt',
        'title' => 'Pipelines ETL et ELT : orchestrer avec Airflow, transformer avec dbt',
        'level' => 'avance',
        'summary' => 'Automatiser un flux de données mensuel : Airflow planifie l’extraction et le chargement, dbt transforme les données brutes en une table propre, testée et incrémentale.',
        'principle' => 'Un pipeline de données enchaîne trois opérations : extraire (Extract) les données d’une source, les transformer (Transform) et les charger (Load) dans un système d’analyse. En ETL, on transforme avant de charger ; en ELT, approche moderne permise par les entrepôts puissants, on charge d’abord les données brutes puis on les transforme en SQL dans l’entrepôt. Apache Airflow est un orchestrateur : il décrit le pipeline comme un DAG (graphe orienté acyclique) de tâches, le lance selon un calendrier, gère les dépendances, les nouvelles tentatives en cas d’échec et l’historique des exécutions. dbt (data build tool) s’occupe du T de l’ELT : chaque modèle est un fichier SELECT, dbt le matérialise en table ou en vue, gère les dépendances entre modèles (ref), les tests de qualité et la documentation. Ici, Airflow télécharge chaque mois le fichier des taxis, le charge dans une base DuckDB, puis lance dbt qui calcule une table de résumé quotidien, alimentée de façon incrémentale.',
        'when_to_use' => [
            'Un traitement doit tourner régulièrement (tous les jours, tous les mois) sans intervention manuelle.',
            'Plusieurs étapes dépendent les unes des autres et vous voulez savoir laquelle a échoué, et la relancer seule.',
            'Plusieurs personnes écrivent des transformations SQL et vous voulez les versionner, les tester et les documenter (dbt).',
        ],
        'when_to_avoid' => [
            'Un script lancé à la main une fois par trimestre : un simple script, voire une tâche planifiée (cron), suffit.',
            'Les données doivent être traitées en continu, à la seconde : il faut du streaming, pas un DAG planifié.',
            'Les transformations demandent beaucoup de Python (modèles, appels d’API) : dbt est centré sur le SQL, gardez-les dans des tâches Airflow.',
        ],
        'result_reading' => 'Dans l’interface web d’Airflow, le DAG taxis_mensuel apparaît avec trois tâches reliées : extraire, charger, transformer_dbt. Chaque exécution est une colonne de carrés colorés : vert pour réussi, rouge pour échoué, orange pour une nouvelle tentative en attente. Le journal de charger se termine par la valeur renvoyée, le nombre de lignes chargées (quelques millions pour un mois). Le journal de dbt build affiche une ligne par modèle et par test, avec OK, ERROR ou WARN, puis un bilan « Completed successfully » et le décompte PASS, WARN, ERROR. La table resume_quotidien contient une ligne par jour et par zone de départ ; après plusieurs mois, elle cumule tous les mois, sans doublon. Si la tâche extraire échoue avec une erreur 403 ou 404, le fichier du mois n’est pas encore publié : la ville publie les données avec environ deux mois de décalage.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser la date du jour (datetime.now()) dans une tâche au lieu de l’intervalle de données de l’exécution : une relance ou un rattrapage traite alors le mauvais mois.',
            'Écrire des tâches non idempotentes : relancer une tâche doit donner le même résultat, sans doublons (d’où CREATE OR REPLACE et la stratégie delete+insert).',
            'Faire passer de gros volumes entre tâches Airflow par la valeur de retour (XCom) : on transmet un chemin de fichier ou un nom de table, jamais les données.',
            'Placer du code lourd au niveau du module du DAG : Airflow relit régulièrement ce fichier, tout calcul hors des tâches ralentit le planificateur.',
            'Ne déclarer aucun test dbt (not_null, unique, relationships) : une erreur dans les données brutes se propage alors silencieusement.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-airflow', 'outil-dbt', 'outil-duckdb', 'outil-sql'],
        'variants' => [
            [
                'slug' => 'python-airflow',
                'language' => 'python',
                'libraries' => ['apache-airflow', 'duckdb'],
                'target_versions' => ['Python 3.12', 'Airflow 2.10', 'DuckDB 1.2'],
                'executed' => false,
                'code' => <<<'PY'
from datetime import datetime, timedelta
from pathlib import Path
from urllib.request import urlretrieve

import duckdb
from airflow.decorators import dag, task
from airflow.operators.bash import BashOperator

URL = "https://d37ci6vzurychx.cloudfront.net/trip-data/yellow_tripdata_{mois}.parquet"
DOSSIER = Path("/donnees/brut")

@dag(
    dag_id="taxis_mensuel",
    schedule="@monthly",
    start_date=datetime(2024, 1, 1),
    catchup=False,
    default_args={"retries": 2, "retry_delay": timedelta(minutes=5)},
)
def taxis_mensuel():
    @task
    def extraire(**contexte):
        mois = contexte["data_interval_start"].strftime("%Y-%m")  # mois couvert par l'exécution
        DOSSIER.mkdir(parents=True, exist_ok=True)
        chemin = DOSSIER / f"yellow_tripdata_{mois}.parquet"
        urlretrieve(URL.format(mois=mois), chemin)
        return str(chemin)

    @task
    def charger(chemin: str) -> int:
        con = duckdb.connect("/donnees/entrepot.duckdb")
        con.sql("CREATE SCHEMA IF NOT EXISTS brut")
        con.sql(f"CREATE OR REPLACE TABLE brut.trajets AS SELECT * FROM read_parquet('{chemin}')")
        nb = con.sql("SELECT COUNT(*) FROM brut.trajets").fetchone()[0]
        con.close()
        if nb == 0:
            raise ValueError("Fichier vide : chargement annulé")
        return nb

    transformer = BashOperator(
        task_id="transformer_dbt",
        bash_command="cd /projets/taxis_dbt && dbt build --select resume_quotidien --vars \"mois: {{ ds[:7] }}\"",
    )
    charger(extraire()) >> transformer

taxis_mensuel()
PY,
                'explanations' => [
                    ['title' => 'Imports et constantes', 'explanation' => 'Le fichier est déposé dans le dossier dags/ d’Airflow, qui le relit régulièrement. Il ne doit contenir aucun calcul hors des tâches. URL contient un emplacement {mois} rempli à chaque exécution.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Déclarer le DAG', 'explanation' => 'Le décorateur @dag transforme la fonction en DAG. schedule="@monthly" lance une exécution par mois ; start_date fixe le premier intervalle ; catchup=False évite de rattraper d’un coup tous les mois passés au premier démarrage. default_args s’applique à toutes les tâches : 2 nouvelles tentatives espacées de 5 minutes.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'Tâche d’extraction', 'explanation' => '@task fait de la fonction une tâche. Airflow lui transmet le contexte de l’exécution : data_interval_start est le début du mois traité (l’exécution du 1er février traite janvier). La tâche télécharge le fichier et renvoie son chemin, transmis à la tâche suivante par XCom.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'Tâche de chargement (le L de ELT)', 'explanation' => 'Les données brutes sont chargées telles quelles dans le schéma brut d’une base DuckDB. CREATE OR REPLACE rend la tâche idempotente : la relancer remplace la table au lieu d’ajouter des doublons. Une exception fait échouer la tâche, qu’Airflow marquera en rouge. La connexion est fermée avant dbt, car DuckDB n’accepte qu’un écrivain à la fois.', 'line_start' => 28, 'line_end' => 37],
                    ['title' => 'Tâche de transformation et dépendances', 'explanation' => 'BashOperator lance dbt build, qui exécute le modèle et ses tests. bash_command est un modèle Jinja : {{ ds[:7] }} donne le mois de l’exécution (AAAA-MM), transmis à dbt par --vars. La dernière ligne de la fonction fixe l’ordre : extraire, puis charger, puis transformer. L’appel final taxis_mensuel() enregistre le DAG.', 'line_start' => 39, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'schedule', 'role' => 'Fréquence des exécutions : @daily, @monthly, expression cron.', 'effect_if_increased' => 'Une fréquence plus élevée donne des données plus fraîches, avec plus d’exécutions à surveiller.', 'starting_value' => 'La fréquence de publication de la source'],
                    ['name' => 'catchup', 'role' => 'Rattrape ou non les intervalles passés depuis start_date.', 'effect_if_increased' => 'True lance une exécution par mois manquant : utile pour remplir l’historique, risqué si chaque exécution est lourde.', 'starting_value' => 'False'],
                    ['name' => 'retries / retry_delay', 'role' => 'Nouvelles tentatives automatiques après un échec.', 'effect_if_increased' => 'Plus de tentatives absorbent les pannes passagères (réseau) mais retardent l’alerte.', 'starting_value' => '2 tentatives, 5 minutes'],
                    ['name' => '--vars', 'role' => 'Variables transmises au projet dbt.', 'effect_if_increased' => 'Sans cette variable, le modèle ne sait pas quel mois traiter et échoue.', 'starting_value' => '"mois: AAAA-MM"'],
                ],
            ],
            [
                'slug' => 'sql-dbt',
                'language' => 'sql',
                'libraries' => ['dbt-core', 'dbt-duckdb'],
                'target_versions' => ['dbt-core 1.8', 'dbt-duckdb 1.8', 'DuckDB 1.2'],
                'executed' => false,
                'code' => <<<'SQL'
-- models/resume_quotidien.sql (dbt-core 1.8, adaptateur dbt-duckdb).
-- Source brut.trajets déclarée dans models/sources.yml ; zones chargées par « dbt seed ».
-- Lancement : dbt build --select resume_quotidien --vars "mois: 2024-01"
{{ config(
    materialized='incremental',
    incremental_strategy='delete+insert',
    unique_key=['jour', 'zone_depart']
) }}

WITH trajets_valides AS (
    SELECT
        CAST(tpep_pickup_datetime AS DATE) AS jour,
        PULocationID                       AS zone_depart,
        trip_distance,
        total_amount,
        tip_amount
    FROM {{ source('brut', 'trajets') }}
    WHERE total_amount > 0
      AND trip_distance > 0
      -- Le fichier d'un mois contient quelques dates d'autres mois : on ne garde que le mois traité.
      AND strftime(tpep_pickup_datetime, '%Y-%m') = '{{ var("mois") }}'
)

SELECT
    t.jour,
    t.zone_depart,
    z.Borough                                         AS quartier,
    COUNT(*)                                          AS nb_trajets,
    ROUND(AVG(t.trip_distance), 2)                    AS distance_moyenne,
    ROUND(SUM(t.total_amount), 2)                     AS chiffre_affaires,
    ROUND(SUM(t.tip_amount) / SUM(t.total_amount), 3) AS part_pourboire
FROM trajets_valides AS t
LEFT JOIN {{ ref('zones') }} AS z
    ON t.zone_depart = z.LocationID
GROUP BY t.jour, t.zone_depart, z.Borough
SQL,
                'explanations' => [
                    ['title' => 'Un modèle dbt est un fichier SELECT', 'explanation' => 'Chaque fichier .sql du dossier models/ est un modèle : dbt l’exécute et crée une table ou une vue du même nom (resume_quotidien). La source brute est déclarée dans un fichier YAML ; la table des zones vient d’un fichier CSV placé dans seeds/ et chargé par dbt seed.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Configurer une matérialisation incrémentale', 'explanation' => 'config est une instruction Jinja lue par dbt. materialized=’incremental’ crée la table la première fois, puis ne fait qu’y ajouter les nouvelles lignes. Avec la stratégie delete+insert et la clé (jour, zone_depart), dbt supprime d’abord les lignes qui ont la même clé : relancer le même mois ne crée pas de doublons.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Nettoyer les trajets bruts', 'explanation' => 'La CTE renomme et filtre les colonnes. {{ source(’brut’, ’trajets’) }} est remplacé par le vrai nom de la table et inscrit la dépendance dans le graphe de dbt. {{ var("mois") }} reçoit la valeur passée par --vars, ce qui limite le calcul au mois chargé.', 'line_start' => 10, 'line_end' => 22],
                    ['title' => 'Calculer le résumé quotidien', 'explanation' => 'Une ligne par jour et par zone de départ, avec quelques indicateurs. C’est un GROUP BY classique, l’équivalent d’un groupby(["jour", "zone_depart"]).agg(...) en pandas, mais exécuté dans la base.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'Joindre un autre modèle avec ref', 'explanation' => '{{ ref(’zones’) }} désigne la table des zones et indique à dbt de la construire avant ce modèle. Le LEFT JOIN garde les trajets dont la zone est inconnue. Les tests (par exemple not_null sur jour, relationships vers zones) se déclarent dans un fichier YAML à côté du modèle et sont lancés par dbt build.', 'line_start' => 32, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'materialized', 'role' => 'Forme du résultat : view, table, incremental, ephemeral.', 'effect_if_increased' => '"table" recalcule tout à chaque exécution (simple mais coûteux) ; "view" ne stocke rien.', 'starting_value' => '"view" en développement, "incremental" pour les grosses tables'],
                    ['name' => 'incremental_strategy', 'role' => 'Façon d’intégrer les nouvelles lignes : append, delete+insert, merge.', 'effect_if_increased' => '"append" est plus rapide mais crée des doublons si un mois est relancé.', 'starting_value' => '"delete+insert" avec une clé'],
                    ['name' => 'unique_key', 'role' => 'Colonnes qui identifient une ligne du résultat.', 'effect_if_increased' => 'Une clé incomplète supprime à tort des lignes d’autres groupes.', 'starting_value' => 'Les colonnes du GROUP BY'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'entrepots-lacs-donnees',
        'title' => 'Entrepôts et lacs de données : data warehouse, data lake, lakehouse',
        'level' => 'intermediaire',
        'summary' => 'Distinguer entrepôt, lac et lakehouse, et les manipuler en SQL : tables externes et partitionnées dans BigQuery, chargement dans Snowflake, tables Delta dans Databricks.',
        'principle' => 'Un entrepôt de données (data warehouse) est une base analytique qui stocke des tables propres et structurées, optimisées pour les requêtes SQL de reporting : BigQuery (Google), Snowflake, Amazon Redshift. Un lac de données (data lake) est un espace de stockage objet bon marché (S3, Google Cloud Storage, Azure Data Lake) où l’on dépose des fichiers de toute nature, souvent en Parquet, sans structure imposée ; il est souple, mais devient vite désordonné sans catalogue ni règles. Le lakehouse combine les deux : les données restent dans le lac sous forme de fichiers ouverts, mais un format de table (Delta Lake, Apache Iceberg) ajoute transactions, mises à jour, historique et performances proches d’un entrepôt ; Databricks en est l’exemple type. Les entrepôts cloud séparent le stockage du calcul : vous payez selon le volume stocké et selon les données lues ou le temps de calcul. Bien partitionner et ne lire que les colonnes utiles réduit donc directement la facture. Le SQL reste le langage commun des trois plateformes, avec des dialectes un peu différents.',
        'when_to_use' => [
            'Plusieurs équipes doivent interroger les mêmes données de référence, avec des droits d’accès et un catalogue.',
            'Les volumes dépassent ce qu’une base classique ou un ordinateur peuvent traiter, et vous voulez payer à l’usage sans gérer de serveurs.',
            'Vous devez choisir une architecture : entrepôt pour des tables bien définies, lac pour des données brutes variées, lakehouse pour faire les deux sur les mêmes fichiers.',
        ],
        'when_to_avoid' => [
            'Les données tiennent dans une base PostgreSQL ou un fichier DuckDB : un entrepôt cloud ajoute coûts et complexité.',
            'Vous avez besoin de transactions rapides ligne par ligne pour une application : c’est le rôle d’une base transactionnelle.',
            'Les données sont soumises à des contraintes de localisation ou de confidentialité non compatibles avec le fournisseur cloud : vérifiez d’abord la région et le cadre juridique.',
        ],
        'result_reading' => 'Dans BigQuery, chaque instruction CREATE affiche un message de réussite ; avant de lancer la dernière requête, la console indique une estimation du volume lu (« Cette requête traitera … ») : il doit être bien plus faible qu’une lecture de toute la table, grâce à la partition par jour. Le résultat compte 31 lignes, une par jour de mars 2024. Dans Snowflake, COPY INTO renvoie une ligne par fichier chargé avec son statut (LOADED) et son nombre de lignes ; la requête par mois renvoie au plus 12 lignes, et la requête Time Travel le nombre de lignes de la table une heure plus tôt (elle échoue si la table n’existait pas encore). Dans Databricks, MERGE renvoie le nombre de lignes insérées, mises à jour et supprimées ; DESCRIBE HISTORY liste les versions (0 pour la création, 1 pour le MERGE) ; la requête sur la version 0 renvoie 0, puisque la table était vide à sa création. La requête finale donne une ligne par quartier, Manhattan en tête.',
        'report_sentence' => null,
        'common_errors' => [
            'Lancer SELECT * sur une grande table d’un entrepôt facturé au volume lu : sélectionnez les colonnes utiles et filtrez sur la colonne de partition.',
            'Filtrer avec une fonction appliquée à la colonne de partition sous une forme que le moteur ne reconnaît pas : toutes les partitions sont lues. Vérifiez l’estimation avant de lancer.',
            'Transformer le lac en « marécage » : des fichiers sans catalogue, sans propriétaire ni description, que personne n’ose supprimer ni utiliser.',
            'Laisser un entrepôt de calcul Snowflake allumé : sans AUTO_SUSPEND, il est facturé même sans requête.',
            'Écrire des identifiants ou des clés d’accès dans les scripts SQL : utilisez les intégrations de stockage et les rôles de la plateforme.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-charger', 'outil-sql', 'outil-bigquery', 'outil-snowflake', 'outil-databricks'],
        'variants' => [
            [
                'slug' => 'sql-bigquery',
                'language' => 'sql',
                'libraries' => ['BigQuery'],
                'target_versions' => ['BigQuery (SQL standard Google)'],
                'executed' => false,
                'code' => <<<'SQL'
-- BigQuery. Projet et bucket fictifs : remplacez mon-projet et mon-bucket par les vôtres.
CREATE SCHEMA IF NOT EXISTS `mon-projet.taxis` OPTIONS (location = 'EU');

-- 1. Table externe : les fichiers restent dans le lac (Cloud Storage), BigQuery les lit à la demande.
CREATE OR REPLACE EXTERNAL TABLE `mon-projet.taxis.trajets_lac`
OPTIONS (
    format = 'PARQUET',
    uris = ['gs://mon-bucket/taxis/yellow_tripdata_2024-*.parquet']
);

-- 2. Table native de l'entrepôt, partitionnée par jour et regroupée (clustering) par zone.
CREATE OR REPLACE TABLE `mon-projet.taxis.trajets`
PARTITION BY DATE(tpep_pickup_datetime)
CLUSTER BY PULocationID
AS
SELECT tpep_pickup_datetime, PULocationID, trip_distance, total_amount, tip_amount, payment_type
FROM `mon-projet.taxis.trajets_lac`
WHERE total_amount > 0;

-- 3. Le filtre sur la date ne lit que les partitions de mars : moins d'octets lus, donc facturés.
SELECT DATE(tpep_pickup_datetime)  AS jour,
       COUNT(*)                    AS nb_trajets,
       ROUND(AVG(total_amount), 2) AS montant_moyen
FROM `mon-projet.taxis.trajets`
WHERE DATE(tpep_pickup_datetime) BETWEEN '2024-03-01' AND '2024-03-31'
GROUP BY jour
ORDER BY jour;
SQL,
                'explanations' => [
                    ['title' => 'Créer un jeu de données', 'explanation' => 'Dans BigQuery, un schéma s’appelle un jeu de données (dataset) ; les noms complets s’écrivent projet.jeu.table entre accents graves. location fixe la région de stockage, à choisir selon vos contraintes.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Interroger le lac sans copier', 'explanation' => 'Une table externe décrit des fichiers Parquet stockés dans Cloud Storage ; le joker * en réunit plusieurs. Aucune donnée n’est copiée : chaque requête relit les fichiers, ce qui est pratique pour explorer mais moins rapide qu’une table native.', 'line_start' => 4, 'line_end' => 9],
                    ['title' => 'Charger dans une table native optimisée', 'explanation' => 'CREATE TABLE … AS SELECT copie les colonnes utiles dans le stockage de l’entrepôt. PARTITION BY range les lignes par jour ; CLUSTER BY trie les données par zone à l’intérieur de chaque partition. Les requêtes filtrées sur la date ou la zone liront beaucoup moins de données.', 'line_start' => 11, 'line_end' => 18],
                    ['title' => 'Requêter en profitant des partitions', 'explanation' => 'Le filtre sur DATE(tpep_pickup_datetime) correspond exactement à l’expression de partition : BigQuery ne lit que les 31 partitions de mars (partition pruning). Comme la facturation dépend des octets lus, ce filtre réduit directement le coût.', 'line_start' => 20, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'PARTITION BY', 'role' => 'Découpe la table par jour (ou par mois, par entier).', 'effect_if_increased' => 'Un découpage plus fin accélère les filtres précis mais BigQuery limite le nombre de partitions par table.', 'starting_value' => 'Par jour sur la date principale'],
                    ['name' => 'CLUSTER BY', 'role' => 'Colonnes de tri dans chaque partition (4 au plus).', 'effect_if_increased' => 'Utile pour les colonnes souvent filtrées ; sans effet sur une petite table.', 'starting_value' => 'La colonne la plus filtrée après la date'],
                    ['name' => 'uris', 'role' => 'Fichiers lus par la table externe.', 'effect_if_increased' => 'Un motif plus large inclut d’autres fichiers sans recréer la table.', 'starting_value' => 'Un motif par dossier de données'],
                ],
            ],
            [
                'slug' => 'sql-snowflake',
                'language' => 'sql',
                'libraries' => ['Snowflake'],
                'target_versions' => ['Snowflake'],
                'executed' => false,
                'code' => <<<'SQL'
-- Snowflake. La connexion (compte, utilisateur, authentification) se règle dans le client, jamais ici.
CREATE WAREHOUSE IF NOT EXISTS calcul_xs
    WAREHOUSE_SIZE = 'XSMALL' AUTO_SUSPEND = 60 AUTO_RESUME = TRUE;
USE WAREHOUSE calcul_xs;
CREATE DATABASE IF NOT EXISTS taxis;
USE SCHEMA taxis.public;

-- 1. Une zone de dépôt (stage) qui pointe vers le lac S3, via une intégration créée par l'administrateur.
CREATE OR REPLACE FILE FORMAT format_parquet TYPE = PARQUET USE_LOGICAL_TYPE = TRUE;
CREATE OR REPLACE STAGE depot_taxis
    URL = 's3://mon-bucket/taxis/'
    STORAGE_INTEGRATION = integration_s3
    FILE_FORMAT = format_parquet;

-- 2. Charger les fichiers dans une table de l'entrepôt ($1 désigne chaque enregistrement Parquet).
CREATE OR REPLACE TABLE trajets (
    heure_depart TIMESTAMP_NTZ, zone_depart INTEGER, distance FLOAT, montant NUMBER(10, 2)
);
COPY INTO trajets
FROM (SELECT $1:tpep_pickup_datetime::TIMESTAMP_NTZ, $1:PULocationID::INTEGER,
             $1:trip_distance::FLOAT, $1:total_amount::NUMBER(10, 2)
      FROM @depot_taxis)
PATTERN = '.*yellow_tripdata_2024-.*[.]parquet';

-- 3. Requête analytique, puis Time Travel : la table telle qu'elle était il y a une heure.
SELECT DATE_TRUNC('month', heure_depart) AS mois, COUNT(*) AS nb_trajets, ROUND(AVG(montant), 2) AS montant_moyen
FROM trajets
WHERE montant > 0
GROUP BY mois
ORDER BY mois;
SELECT COUNT(*) FROM trajets AT (OFFSET => -3600);
SQL,
                'explanations' => [
                    ['title' => 'Créer la puissance de calcul et la base', 'explanation' => 'Dans Snowflake, le calcul (warehouse, « entrepôt virtuel ») est séparé du stockage. XSMALL est la plus petite taille ; AUTO_SUSPEND = 60 l’éteint après 60 secondes sans requête, AUTO_RESUME le rallume à la demande. On paie le temps pendant lequel il est allumé.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Relier Snowflake au lac', 'explanation' => 'Un FILE FORMAT décrit comment lire les fichiers ; USE_LOGICAL_TYPE fait lire correctement les horodatages Parquet. Un STAGE désigne un emplacement de stockage externe. L’accès passe par une STORAGE_INTEGRATION créée par un administrateur : aucune clé n’apparaît dans le script.', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Charger avec COPY INTO', 'explanation' => 'La table cible a des noms de colonnes français. COPY INTO lit les fichiers du stage qui correspondent à PATTERN ; dans la sous-requête, $1 représente chaque enregistrement Parquet, $1:colonne en extrait un champ et ::TYPE le convertit. Snowflake mémorise les fichiers déjà chargés et ne les recharge pas si la commande est relancée.', 'line_start' => 15, 'line_end' => 23],
                    ['title' => 'Interroger et remonter le temps', 'explanation' => 'La requête par mois est du SQL classique. AT (OFFSET => -3600) interroge la table telle qu’elle était 3600 secondes plus tôt : c’est le Time Travel, utile pour annuler une erreur de chargement ou comparer deux états.', 'line_start' => 25, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'WAREHOUSE_SIZE', 'role' => 'Puissance de calcul : XSMALL, SMALL, MEDIUM…', 'effect_if_increased' => 'Chaque taille au-dessus double la puissance et le coût horaire ; une requête lourde finit plus vite.', 'starting_value' => '"XSMALL" pour apprendre'],
                    ['name' => 'AUTO_SUSPEND', 'role' => 'Secondes d’inactivité avant mise en veille du calcul.', 'effect_if_increased' => 'Plus long : moins de redémarrages, mais du temps facturé à vide.', 'starting_value' => '60'],
                    ['name' => 'PATTERN', 'role' => 'Expression régulière des fichiers à charger.', 'effect_if_increased' => 'Un motif plus large charge d’autres années.', 'starting_value' => 'Un motif par lot de fichiers'],
                    ['name' => 'OFFSET', 'role' => 'Décalage en secondes pour le Time Travel.', 'effect_if_increased' => 'Au-delà de la durée de rétention (1 jour par défaut), la version n’est plus disponible.', 'starting_value' => '-3600'],
                ],
            ],
            [
                'slug' => 'sql-databricks',
                'language' => 'sql',
                'libraries' => ['Databricks SQL', 'Delta Lake'],
                'target_versions' => ['Databricks Runtime 15.4', 'Delta Lake 3'],
                'executed' => false,
                'code' => <<<'SQL'
-- Databricks SQL (tables Delta Lake, catalogue Unity Catalog : catalogue.schema.table).
CREATE SCHEMA IF NOT EXISTS principal.taxis;

-- 1. Une table Delta créée à partir des fichiers bruts du lac (un volume Unity Catalog).
CREATE OR REPLACE TABLE principal.taxis.trajets
CLUSTER BY (PULocationID)
AS SELECT tpep_pickup_datetime, PULocationID, trip_distance, total_amount
FROM read_files('/Volumes/principal/taxis/brut/', format => 'parquet');

-- 2. MERGE : mettre à jour la table des zones à partir d'un nouveau fichier (upsert).
CREATE TABLE IF NOT EXISTS principal.taxis.zones (LocationID INT, Borough STRING, Zone STRING);
MERGE INTO principal.taxis.zones AS cible
USING (
    SELECT CAST(LocationID AS INT) AS LocationID, Borough, Zone
    FROM read_files('/Volumes/principal/taxis/referentiel/taxi_zone_lookup.csv',
                    format => 'csv', header => true)
) AS source
ON cible.LocationID = source.LocationID
WHEN MATCHED THEN UPDATE SET *
WHEN NOT MATCHED THEN INSERT *;

-- 3. Historique des versions et Time Travel : relire la version 0 de la table.
DESCRIBE HISTORY principal.taxis.zones;
SELECT COUNT(*) AS nb_zones FROM principal.taxis.zones VERSION AS OF 0;

-- 4. Requête analytique sur le lakehouse, puis compactage des petits fichiers.
SELECT z.Borough, COUNT(*) AS nb_trajets, ROUND(AVG(t.total_amount), 2) AS montant_moyen
FROM principal.taxis.trajets AS t
JOIN principal.taxis.zones AS z ON t.PULocationID = z.LocationID
GROUP BY z.Borough
ORDER BY nb_trajets DESC;
OPTIMIZE principal.taxis.trajets;
SQL,
                'explanations' => [
                    ['title' => 'Un schéma dans le catalogue', 'explanation' => 'Unity Catalog organise les données en trois niveaux : catalogue, schéma, table. Les droits d’accès se gèrent à chacun de ces niveaux.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Créer une table Delta depuis le lac', 'explanation' => 'read_files lit tous les fichiers Parquet d’un dossier. Le résultat est enregistré comme table Delta : des fichiers Parquet plus un journal de transactions (_delta_log). CLUSTER BY (liquid clustering) range les données par zone pour accélérer les filtres et les jointures sur cette colonne.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Mettre à jour avec MERGE', 'explanation' => 'MERGE compare la table cible à une source ligne à ligne sur la clé LocationID : les zones existantes sont mises à jour, les nouvelles insérées. C’est impossible avec de simples fichiers Parquet, et c’est l’un des apports d’un format de table comme Delta Lake ou Iceberg.', 'line_start' => 10, 'line_end' => 20],
                    ['title' => 'Consulter l’historique', 'explanation' => 'Chaque écriture crée une nouvelle version. DESCRIBE HISTORY les liste avec l’opération, la date et l’auteur. VERSION AS OF relit une version passée : la version 0 est la table vide créée par CREATE TABLE.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Requêter et entretenir', 'explanation' => 'La jointure s’écrit comme dans n’importe quel SQL. OPTIMIZE regroupe les petits fichiers en fichiers plus gros et applique le clustering, ce qui accélère les lectures suivantes.', 'line_start' => 26, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'CLUSTER BY', 'role' => 'Colonnes de regroupement physique des données (liquid clustering).', 'effect_if_increased' => 'Plus de colonnes : chacune profite moins du regroupement.', 'starting_value' => 'Une ou deux colonnes souvent filtrées'],
                    ['name' => 'VERSION AS OF', 'role' => 'Numéro de version à relire.', 'effect_if_increased' => 'Les versions anciennes disparaissent après un VACUUM (7 jours de rétention par défaut).', 'starting_value' => '0 pour l’état initial'],
                    ['name' => 'UPDATE SET * / INSERT *', 'role' => 'Copie toutes les colonnes de la source, qui doivent avoir les mêmes noms que la cible.', 'effect_if_increased' => 'Listez les colonnes explicitement si les schémas diffèrent.', 'starting_value' => '* quand les schémas sont identiques'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'cloud-data',
        'title' => 'Le cloud pour la data : stockage objet, calcul, services managés',
        'level' => 'intermediaire',
        'summary' => 'Utiliser le stockage objet d’AWS, Google Cloud et Azure en ligne de commande et avec boto3, sans jamais écrire de clé dans le code, et situer les services managés.',
        'principle' => 'Les trois grands fournisseurs de cloud (AWS, Google Cloud, Microsoft Azure) proposent les mêmes briques sous des noms différents. Le stockage objet (Amazon S3, Google Cloud Storage, Azure Blob Storage) range des fichiers, appelés objets, dans des conteneurs (buckets) ; il n’y a pas de vrais dossiers, seulement des clés qui ressemblent à des chemins (brut/taxis/annee=2024/fichier.parquet). C’est la base des lacs de données : bon marché, quasi illimité, lisible par Spark, DuckDB, pandas. Le calcul se loue à la demande : machines virtuelles (EC2, Compute Engine, Azure VM), clusters Spark managés (EMR, Dataproc, Azure Databricks), fonctions sans serveur (Lambda, Cloud Functions). Les services managés prennent en charge l’exploitation : entrepôts (Redshift, BigQuery, Synapse), requêtes SQL directement sur le lac (Athena, BigQuery), orchestration (MWAA, Cloud Composer). On les pilote par une console web, par une interface en ligne de commande (CLI) ou par une librairie comme boto3 pour AWS en Python. Règle absolue : aucune clé d’accès dans le code ; les outils lisent les identifiants dans un profil local, une variable d’environnement ou le rôle attribué à la machine.',
        'when_to_use' => [
            'Vos données ou vos traitements dépassent la capacité de votre ordinateur, ou doivent être accessibles à toute une équipe.',
            'Vous automatisez le dépôt et la lecture de fichiers dans un lac de données depuis un script ou un pipeline.',
            'Vous voulez un service sans serveur à administrer (entrepôt, Spark managé) et payer à l’usage.',
        ],
        'when_to_avoid' => [
            'Les données sont personnelles ou sensibles et la région, le contrat ou le cadre juridique du fournisseur n’ont pas été validés.',
            'Le volume est petit et le traitement ponctuel : votre ordinateur et DuckDB suffisent, sans facture ni configuration.',
            'Vous ne maîtrisez pas encore les droits d’accès : un bucket mal configuré peut exposer des données publiquement. Faites-vous accompagner.',
        ],
        'result_reading' => 'En ligne de commande, aws s3 mb affiche « make_bucket: » suivi du nom, aws s3 cp une ligne « upload: » par fichier. aws s3 ls --summarize termine par le nombre total d’objets et leur taille totale. aws s3 presign renvoie une longue URL contenant des paramètres X-Amz-… : quiconque la possède peut télécharger l’objet jusqu’à son expiration. gcloud storage ls --long et az storage blob list --output table affichent une ligne par objet avec taille et date. En Python, la boucle affiche une ligne par objet du préfixe, avec sa clé et sa taille en mégaoctets ; groupby affiche les 5 zones au plus fort chiffre d’affaires ; le lien temporaire est tronqué à 80 caractères ; la dernière ligne doit afficher « Code d’erreur : 404 », car l’objet demandé n’existe pas. Une erreur AccessDenied ou 403 signale un problème de droits, pas de code ; une erreur NoCredentialsError, un profil non configuré.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire une clé d’accès dans un script ou un notebook, puis le partager ou le pousser sur Git : la clé doit être révoquée immédiatement. Utilisez un profil, l’authentification unique (SSO) ou un rôle.',
            'Rendre un bucket public pour partager un fichier : utilisez un lien présigné à durée limitée.',
            'Oublier que le transfert de données sortant du cloud et les requêtes sont facturés : traitez les données dans la même région que leur stockage.',
            'Créer des ressources (clusters, machines) et oublier de les arrêter : configurez des alertes de budget et l’arrêt automatique.',
            'Supposer que lister un préfixe renvoie tout : l’API renvoie au plus 1000 objets par appel, d’où le paginateur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-stocker-requeter', 'objectif-industrialiser', 'etape-charger', 'outil-cloud-cli', 'outil-boto3', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'bash-cloud-cli',
                'language' => 'bash',
                'libraries' => ['AWS CLI', 'Google Cloud CLI', 'Azure CLI'],
                'target_versions' => ['AWS CLI 2', 'Google Cloud CLI 500', 'Azure CLI 2.67'],
                'executed' => false,
                'code' => <<<'BASH'
#!/usr/bin/env bash
# Aucune clé dans ce script : connectez-vous une fois avec « aws configure sso »,
# « gcloud auth login » ou « az login » ; chaque CLI lit ensuite son profil local.
set -eu
BUCKET="mon-bucket-donnees-exemple"   # nom fictif, à remplacer (unique au monde)
COMPTE_AZURE="moncomptestockage"       # compte de stockage Azure fictif
FICHIER="yellow_tripdata_2024-01.parquet"

# 1. AWS S3 : créer un bucket, envoyer un fichier, lister, synchroniser un dossier.
aws s3 mb "s3://${BUCKET}" --region eu-west-3
aws s3 cp "${FICHIER}" "s3://${BUCKET}/brut/taxis/annee=2024/${FICHIER}"
aws s3 ls "s3://${BUCKET}/brut/taxis/" --recursive --human-readable --summarize
aws s3 sync ./resultats "s3://${BUCKET}/resultats/" --exclude "*.tmp"

# 2. Partager un objet sans rendre le bucket public : un lien valable une heure.
aws s3 presign "s3://${BUCKET}/brut/taxis/annee=2024/${FICHIER}" --expires-in 3600

# 3. Google Cloud Storage : les mêmes opérations avec gcloud storage.
gcloud storage buckets create "gs://${BUCKET}" --location=europe-west9
gcloud storage cp "${FICHIER}" "gs://${BUCKET}/brut/taxis/annee=2024/"
gcloud storage ls --long "gs://${BUCKET}/brut/taxis/**"

# 4. Azure Blob Storage : conteneur, envoi et liste, avec votre identité Microsoft Entra.
az storage container create --name brut --account-name "${COMPTE_AZURE}" --auth-mode login
az storage blob upload --account-name "${COMPTE_AZURE}" --container-name brut \
    --name "taxis/annee=2024/${FICHIER}" --file "${FICHIER}" --auth-mode login
az storage blob list --account-name "${COMPTE_AZURE}" --container-name brut \
    --prefix taxis/ --auth-mode login --output table
BASH,
                'explanations' => [
                    ['title' => 'Préparer sans secret', 'explanation' => 'L’authentification se fait une fois, en dehors du script, avec la commande de connexion de chaque fournisseur. Le script ne contient que des noms fictifs. set -eu arrête tout à la première erreur. Un nom de bucket doit être unique parmi tous les clients du fournisseur.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Opérations de base sur S3', 'explanation' => 'mb (make bucket) crée le conteneur dans une région (eu-west-3 est Paris). cp envoie un fichier ; la clé brut/taxis/annee=2024/… imite des dossiers et suit la convention de partitions comprise par Spark et Athena. ls --recursive --summarize liste tout le préfixe avec un total. sync n’envoie que les fichiers nouveaux ou modifiés.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Partager avec un lien présigné', 'explanation' => 'presign produit une URL signée avec vos droits, valable 3600 secondes. C’est la bonne façon de transmettre un fichier à quelqu’un sans compte AWS et sans ouvrir le bucket au public.', 'line_start' => 15, 'line_end' => 16],
                    ['title' => 'Les mêmes gestes sur Google Cloud', 'explanation' => 'gcloud storage reprend les mêmes verbes : créer un bucket dans une région (europe-west9 est Paris), copier, lister. Le motif ** liste récursivement.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Les mêmes gestes sur Azure', 'explanation' => 'Sur Azure, les fichiers sont rangés dans un compte de stockage, puis dans des conteneurs. --auth-mode login utilise votre identité connectée au lieu d’une clé de compte. La barre oblique inverse en fin de ligne continue la commande sur la ligne suivante.', 'line_start' => 23, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => '--region / --location', 'role' => 'Région physique du stockage.', 'effect_if_increased' => 'Une région éloignée des traitements ajoute latence et frais de transfert ; la région a aussi des conséquences juridiques.', 'starting_value' => 'La région où tournent vos calculs'],
                    ['name' => '--expires-in', 'role' => 'Durée de validité du lien présigné, en secondes.', 'effect_if_increased' => 'Plus long : plus pratique, mais le lien circule plus longtemps.', 'starting_value' => '3600'],
                    ['name' => '--exclude', 'role' => 'Fichiers ignorés par sync.', 'effect_if_increased' => 'Plusieurs --exclude et --include affinent la sélection.', 'starting_value' => '"*.tmp"'],
                    ['name' => '--auth-mode login', 'role' => 'Authentification Azure par l’identité de l’utilisateur.', 'effect_if_increased' => 'Sans ce paramètre, la CLI cherche une clé de compte, à éviter.', 'starting_value' => 'login'],
                ],
            ],
            [
                'slug' => 'python-boto3',
                'language' => 'python',
                'libraries' => ['boto3', 'pandas', 's3fs'],
                'target_versions' => ['Python 3.12', 'boto3 1.35', 'pandas 2.2', 's3fs 2024.12'],
                'executed' => false,
                'code' => <<<'PY'
import boto3
import pandas as pd
from botocore.exceptions import ClientError

# Aucune clé dans le code : boto3 lit le profil local (~/.aws) ou le rôle de la machine.
session = boto3.Session(profile_name="data-dev", region_name="eu-west-3")
s3 = session.client("s3")
BUCKET = "mon-bucket-donnees-exemple"  # nom fictif
CLE = "brut/taxis/annee=2024/yellow_tripdata_2024-01.parquet"

# 1. Envoyer un fichier : la « clé » imite un chemin de dossiers.
s3.upload_file("yellow_tripdata_2024-01.parquet", BUCKET, CLE)

# 2. Lister les objets d'un préfixe ; le paginateur gère les listes de plus de 1000 objets.
paginateur = s3.get_paginator("list_objects_v2")
for page in paginateur.paginate(Bucket=BUCKET, Prefix="brut/taxis/"):
    for objet in page.get("Contents", []):
        print(objet["Key"], round(objet["Size"] / 1e6, 1), "Mo")

# 3. Lire l'objet directement avec pandas (paquet s3fs requis), sans copie locale.
trajets = pd.read_parquet(
    f"s3://{BUCKET}/{CLE}",
    columns=["PULocationID", "total_amount"],
    storage_options={"profile": "data-dev"},
)
print(trajets.groupby("PULocationID")["total_amount"].sum().nlargest(5).round(2))

# 4. Lien temporaire de téléchargement (une heure).
url = s3.generate_presigned_url("get_object", Params={"Bucket": BUCKET, "Key": CLE}, ExpiresIn=3600)
print(url[:80], "...")

# 5. Les erreurs du service arrivent sous forme de ClientError, avec un code lisible.
try:
    s3.head_object(Bucket=BUCKET, Key="brut/taxis/inexistant.parquet")
except ClientError as erreur:
    print("Code d'erreur :", erreur.response["Error"]["Code"])
PY,
                'explanations' => [
                    ['title' => 'Ouvrir une session sans clé', 'explanation' => 'boto3.Session lit les identifiants du profil data-dev, configuré une fois avec aws configure sso. Sur une machine du cloud, on omet profile_name : boto3 utilise le rôle attribué à la machine. client("s3") crée le client du service S3.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Envoyer un fichier', 'explanation' => 'upload_file envoie un fichier local vers le bucket, sous la clé donnée. Pour les gros fichiers, boto3 découpe automatiquement l’envoi en plusieurs parties envoyées en parallèle.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Lister avec un paginateur', 'explanation' => 'list_objects_v2 renvoie au plus 1000 objets par appel. Le paginateur enchaîne les appels et donne une page à la fois ; Contents est absent si le préfixe est vide, d’où get avec une liste vide par défaut.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Lire avec pandas', 'explanation' => 'Grâce au paquet s3fs, pandas comprend les chemins s3:// et ne lit que les colonnes demandées. storage_options transmet le profil à utiliser. Le reste est du pandas habituel : groupby, somme, puis les 5 plus grandes valeurs.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'Créer un lien temporaire', 'explanation' => 'generate_presigned_url signe une URL de téléchargement avec vos droits, valable une heure. On n’en affiche que le début, car elle donne accès au fichier.', 'line_start' => 28, 'line_end' => 30],
                    ['title' => 'Gérer les erreurs', 'explanation' => 'head_object demande les informations d’un objet sans le télécharger. S’il n’existe pas, boto3 lève ClientError ; erreur.response["Error"]["Code"] donne le code (404, AccessDenied…), qui permet de réagir de façon adaptée.', 'line_start' => 32, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'profile_name', 'role' => 'Profil d’identifiants local à utiliser.', 'effect_if_increased' => 'Changer de profil change de compte ou de rôle, par exemple entre développement et production.', 'starting_value' => 'Un profil dédié au projet'],
                    ['name' => 'Prefix', 'role' => 'Début des clés à lister.', 'effect_if_increased' => 'Un préfixe plus court liste plus d’objets, et coûte plus de requêtes.', 'starting_value' => 'Le « dossier » du jeu de données'],
                    ['name' => 'ExpiresIn', 'role' => 'Validité du lien présigné, en secondes.', 'effect_if_increased' => 'Plus long : lien utilisable plus longtemps par quiconque le possède.', 'starting_value' => '3600'],
                    ['name' => 'storage_options', 'role' => 'Options transmises à s3fs (profil, région…).', 'effect_if_increased' => 'Sans profil, s3fs utilise le profil par défaut ou les variables d’environnement.', 'starting_value' => '{"profile": "data-dev"}'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['formats-fichiers-big-data', 'optimiser-job-spark', 'precedente'],
    ['formats-fichiers-big-data', 'duckdb-gros-fichiers', 'suivante'],
    ['formats-fichiers-big-data', 'lire-ecrire-formats', 'alternative'],
    ['duckdb-gros-fichiers', 'formats-fichiers-big-data', 'precedente'],
    ['duckdb-gros-fichiers', 'dask-paralleliser', 'suivante'],
    ['duckdb-gros-fichiers', 'polars-dataframes', 'alternative'],
    ['duckdb-gros-fichiers', 'quand-passer-big-data', 'alternative'],
    ['dask-paralleliser', 'duckdb-gros-fichiers', 'precedente'],
    ['dask-paralleliser', 'bases-nosql', 'suivante'],
    ['dask-paralleliser', 'pyspark-dataframes', 'alternative'],
    ['dask-paralleliser', 'manipuler-tableau', 'alternative'],
    ['bases-nosql', 'dask-paralleliser', 'precedente'],
    ['bases-nosql', 'streaming-kafka-spark', 'suivante'],
    ['bases-nosql', 'agreger-grouper', 'alternative'],
    ['streaming-kafka-spark', 'bases-nosql', 'precedente'],
    ['streaming-kafka-spark', 'pipelines-etl-elt', 'suivante'],
    ['streaming-kafka-spark', 'spark-architecture', 'alternative'],
    ['pipelines-etl-elt', 'streaming-kafka-spark', 'precedente'],
    ['pipelines-etl-elt', 'entrepots-lacs-donnees', 'suivante'],
    ['pipelines-etl-elt', 'charger-csv', 'alternative'],
    ['entrepots-lacs-donnees', 'pipelines-etl-elt', 'precedente'],
    ['entrepots-lacs-donnees', 'cloud-data', 'suivante'],
    ['entrepots-lacs-donnees', 'spark-sql', 'alternative'],
    ['entrepots-lacs-donnees', 'joindre-tables', 'alternative'],
    ['cloud-data', 'entrepots-lacs-donnees', 'precedente'],
    ['cloud-data', 'formats-fichiers-big-data', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
