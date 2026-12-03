<?php

// Lot 72 : bases de données avancées (modélisation, normalisation, transactions, index, plans,
// vues, PL/pgSQL, droits, bases distribuées, NoSQL, entrepôts), onze fiches.
// Code non exécuté : la machine de vérification n'a ni PostgreSQL, ni MongoDB, ni Redis.
// Les fiches reprennent la boutique du lot 71 (clients, produits, commandes) et ses tables
// d'exercice (commandes_volume).

$partie = 'Partie 22 : Bases de données avancées';

$fiches = [
    [
        'slug' => 'modelisation-conceptuelle-merise',
        'title' => 'Modélisation conceptuelle : entité-association, MCD, MLD et UML',
        'level' => 'debutant',
        'summary' => 'Passer d’un besoin écrit en phrases à une base de données : entités, associations et cardinalités (MCD), règles de passage aux tables (MLD), puis CREATE TABLE.',
        'principle' => 'Avant d’écrire la moindre table, on décrit ce que la base doit représenter. Le modèle entité-association, appelé MCD (modèle conceptuel des données) dans la méthode française Merise, recense les entités (CLIENT, COMMANDE, PRODUIT, CATEGORIE), leurs propriétés et les associations qui les relient (un client PASSE une commande). Chaque patte d’association porte une cardinalité minimum et maximum : un client passe 0 à n commandes (0,n), une commande est passée par un et un seul client (1,1). Le MLD (modèle logique des données) traduit ce schéma en tables avec des règles fixes : chaque entité devient une table, une association dont un côté vaut (1,1) devient une clé étrangère de ce côté, et une association plusieurs à plusieurs (n des deux côtés) devient une table à part dont la clé réunit les deux identifiants. Le diagramme de classes UML (Unified Modeling Language) dit la même chose avec d’autres notations : des classes à la place des entités et des multiplicités (0..*, 1) écrites à l’autre bout du lien. La dernière étape, le modèle physique, est le script SQL.',
        'when_to_use' => [
            'Vous démarrez une base pour un projet et devez vous mettre d’accord avec les futurs utilisateurs sur ce qu’elle contiendra.',
            'Vous héritez d’une base existante et voulez dessiner son schéma pour la comprendre avant de l’interroger.',
            'Vous devez justifier vos choix de tables dans un rapport ou un dossier (examen, cahier des charges).',
        ],
        'when_to_avoid' => [
            'Vous analysez un seul fichier pour une étude ponctuelle : un tableau bien rangé suffit, sans modèle formel.',
            'Les données n’ont pas de structure stable (documents très variés, journaux d’événements) : une base orientée documents se modélise autrement, autour des requêtes.',
            'Vous concevez un entrepôt pour l’analyse : on part alors des indicateurs et des axes d’analyse (schéma en étoile), pas seulement des entités du métier.',
        ],
        'result_reading' => 'Le script ne renvoie aucun tableau : psql affiche CREATE SCHEMA, SET, puis CREATE TABLE cinq fois. Pour contrôler, la commande \dt modele.* doit lister cinq tables, et \d modele.lignes_commande doit montrer une clé primaire sur deux colonnes et deux contraintes de clé étrangère. Si vous obtenez l’erreur relation « categories » does not exist, c’est que les tables ont été créées dans le désordre : une table référencée doit exister avant la table qui la référence. Comparez enfin le diagramme affiché par un outil graphique (pgAdmin, DBeaver) au MCD écrit en commentaire : chaque association (1,n) doit correspondre à une flèche de clé étrangère, et l’association CONTENIR à la table lignes_commande.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre les notations : en Merise, la cardinalité se lit depuis l’entité à côté de laquelle elle est écrite ; en UML, la multiplicité est écrite à l’autre bout du lien. Le même schéma paraît alors inversé.',
            'Placer la clé étrangère du mauvais côté : elle va dans la table du côté (1,1), donc id_client dans commandes et non une liste de commandes dans clients.',
            'Oublier qu’une association plusieurs à plusieurs demande sa propre table : sans lignes_commande, une commande ne peut contenir qu’un produit.',
            'Ranger une propriété dans la mauvaise entité : la quantité dépend à la fois de la commande et du produit, elle appartient donc à l’association CONTENIR.',
            'Croire que le SQL garantit tout le MCD : la cardinalité (1,n) « une commande contient au moins un produit » n’est pas vérifiée par une clé étrangère ; il faut un contrôle applicatif ou un déclencheur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-preparer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Besoin : « Un client passe des commandes. Une commande contient un ou plusieurs
-- produits, chacun en une certaine quantité. Chaque produit appartient à une catégorie. »
-- MCD (Merise), cardinalités notées à côté de l'entité qu'elles décrivent :
--   CLIENT (0,n) --- PASSER --- (1,1) COMMANDE
--   COMMANDE (1,n) --- CONTENIR [quantite, prix_unitaire] --- (0,n) PRODUIT
--   PRODUIT (1,1) --- APPARTENIR --- (0,n) CATEGORIE
-- MLD (PK : clé primaire, # : clé étrangère) :
--   categories (PK id_categorie, libelle)
--   clients (PK id_client, nom, ville)
--   produits (PK id_produit, nom, prix, #id_categorie)
--   commandes (PK id_commande, date_commande, #id_client)
--   lignes_commande (PK #id_commande, PK #id_produit, quantite, prix_unitaire)
-- Modèle physique : PostgreSQL, dans un schéma à part de la boutique des fiches SQL.
CREATE SCHEMA modele;
SET search_path TO modele;
CREATE TABLE categories (
    id_categorie INTEGER PRIMARY KEY,
    libelle      VARCHAR(30) NOT NULL UNIQUE
);
CREATE TABLE clients (
    id_client INTEGER PRIMARY KEY,
    nom       VARCHAR(50) NOT NULL,
    ville     VARCHAR(50) NOT NULL
);
-- APPARTENIR : (1,1) côté produit, donc clé étrangère obligatoire dans produits.
CREATE TABLE produits (
    id_produit   INTEGER PRIMARY KEY,
    nom          VARCHAR(50) NOT NULL,
    prix         NUMERIC(6, 2) NOT NULL,
    id_categorie INTEGER NOT NULL REFERENCES categories (id_categorie)
);
-- PASSER : (1,1) côté commande, donc clé étrangère obligatoire dans commandes.
CREATE TABLE commandes (
    id_commande   INTEGER PRIMARY KEY,
    date_commande DATE NOT NULL,
    id_client     INTEGER NOT NULL REFERENCES clients (id_client)
);
-- CONTENIR : n des deux côtés (1,n et 0,n), donc une table d'association.
CREATE TABLE lignes_commande (
    id_commande   INTEGER REFERENCES commandes (id_commande),
    id_produit    INTEGER REFERENCES produits (id_produit),
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire NUMERIC(6, 2) NOT NULL,
    PRIMARY KEY (id_commande, id_produit)
);
SQL,
                'explanations' => [
                    ['title' => 'Partir du besoin en phrases', 'explanation' => 'Le modèle commence par trois phrases écrites avec le futur utilisateur. Les noms communs (client, commande, produit, catégorie) donnent les entités, les verbes (passer, contenir, appartenir) donnent les associations.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Le MCD : associations et cardinalités', 'explanation' => 'Chaque ligne décrit une association et ses deux cardinalités. CLIENT (0,n) se lit « un client passe au minimum 0 et au maximum n commandes » ; COMMANDE (1,1) se lit « une commande est passée par exactement un client ». CONTENIR porte deux propriétés, quantite et prix_unitaire, car elles dépendent du couple commande et produit.', 'line_start' => 3, 'line_end' => 6],
                    ['title' => 'Le MLD : appliquer les règles de passage', 'explanation' => 'Chaque entité devient une table dont l’identifiant est la clé primaire. Les associations avec un côté (1,1) disparaissent et laissent une clé étrangère (#) dans la table de ce côté. CONTENIR, plusieurs à plusieurs, devient la table lignes_commande avec une clé primaire composée des deux identifiants.', 'line_start' => 7, 'line_end' => 12],
                    ['title' => 'Un schéma séparé', 'explanation' => 'CREATE SCHEMA crée un espace de noms, comme un dossier, pour ne pas entrer en conflit avec les tables clients, produits et commandes de la boutique. SET search_path indique que les tables créées ensuite vont dans ce schéma.', 'line_start' => 13, 'line_end' => 15],
                    ['title' => 'Les entités sans dépendance', 'explanation' => 'categories et clients ne font référence à aucune autre table : on les crée en premier. UNIQUE sur libelle empêche de créer deux fois la même catégorie, sans en faire la clé primaire.', 'line_start' => 16, 'line_end' => 24],
                    ['title' => 'Les associations (1,1) : des clés étrangères', 'explanation' => 'APPARTENIR et PASSER deviennent les colonnes id_categorie et id_client. NOT NULL traduit le minimum 1 de la cardinalité (1,1) : un produit sans catégorie ou une commande sans client est refusé. REFERENCES vérifie que la catégorie ou le client existe.', 'line_start' => 25, 'line_end' => 37],
                    ['title' => 'L’association plusieurs à plusieurs', 'explanation' => 'lignes_commande contient une ligne par produit commandé. Sa clé primaire (id_commande, id_produit) interdit de répéter un produit dans la même commande ; ses deux colonnes sont aussi des clés étrangères. Les propriétés de l’association deviennent des colonnes ordinaires, avec un CHECK sur la quantité.', 'line_start' => 38, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'Cardinalité minimum (0 ou 1)', 'role' => 'Dit si la participation à l’association est facultative (0) ou obligatoire (1).', 'effect_if_increased' => 'Passer de 0 à 1 du côté (1,1) se traduit par NOT NULL sur la clé étrangère.', 'starting_value' => '1 pour une commande et son client'],
                    ['name' => 'Cardinalité maximum (1 ou n)', 'role' => 'Décide de la traduction : clé étrangère si un côté vaut 1, table d’association si les deux valent n.', 'effect_if_increased' => 'Passer un côté de 1 à n transforme une simple colonne en table supplémentaire.', 'starting_value' => 'n pour un client et ses commandes'],
                    ['name' => 'search_path', 'role' => 'Liste des schémas dans lesquels PostgreSQL cherche et crée les tables.', 'effect_if_increased' => 'Avec plusieurs schémas (modele, public), le premier de la liste reçoit les nouvelles tables.', 'starting_value' => 'modele'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'normalisation-formes-normales',
        'title' => 'Normalisation : dépendances fonctionnelles, formes normales 1 à 3 et Boyce-Codd',
        'level' => 'intermediaire',
        'summary' => 'Repérer les dépendances fonctionnelles d’une table mal conçue, vérifier les formes normales (1FN, 2FN, 3FN, FNBC) et la décomposer sans perte d’information.',
        'principle' => 'Une dépendance fonctionnelle A vers B signifie qu’une valeur de A ne correspond jamais qu’à une seule valeur de B : un identifiant client donne toujours la même ville. Les formes normales sont des paliers qui chassent les répétitions. Première forme normale (1FN) : chaque case contient une seule valeur, pas de liste « Café, Savon ». Deuxième (2FN) : en plus, aucune colonne ne dépend d’une partie seulement de la clé ; si la clé est (id_commande, id_produit), la date de commande, qui ne dépend que d’id_commande, doit partir dans une autre table. Troisième (3FN) : en plus, aucune colonne ne dépend d’une autre colonne non clé ; la ville dépend du client, pas de la commande. Forme normale de Boyce-Codd (FNBC) : tout déterminant est une clé candidate ; elle ne diffère de la 3FN que dans des cas rares, par exemple une table (étudiant, matière, enseignant) où chaque enseignant n’enseigne qu’une matière. Normaliser, c’est découper la table en plusieurs tables, une par déterminant, de sorte qu’une jointure redonne exactement les données de départ (décomposition sans perte).',
        'when_to_use' => [
            'Vous recevez un export de tableur où les mêmes informations (nom, ville, libellé produit) se répètent sur de nombreuses lignes.',
            'Une mise à jour oblige à modifier plusieurs lignes, et vous trouvez des incohérences (le même client avec deux villes).',
            'Vous concevez une base transactionnelle (application, saisie) qui sera modifiée souvent et par plusieurs personnes.',
        ],
        'when_to_avoid' => [
            'Vous préparez une table d’analyse ou un entrepôt : une dénormalisation volontaire (schéma en étoile) évite des jointures coûteuses.',
            'La table est un historique figé, jamais modifié (journal, archive) : les anomalies de mise à jour ne peuvent pas se produire.',
            'Vous déduisez les dépendances de quelques lignes seulement : les données montrent qu’une dépendance est fausse, jamais qu’elle est vraie en général. Validez-la avec le métier.',
        ],
        'result_reading' => 'La requête de contrôle des dépendances ne doit renvoyer aucune ligne : chaque client n’a qu’une ville. Si elle renvoie un client, la dépendance id_client vers ville_client est fausse dans les données (faute de saisie ou déménagement), et il faut corriger avant de décomposer, sinon l’ajout de la clé primaire sur n_clients échouera (could not create unique index). Les quatre CREATE TABLE … AS affichent un nombre de lignes : n_clients doit en avoir moins que la table d’origine, puisque les doublons disparaissent, et n_lignes autant que ventes_brutes. La dernière requête, avec EXCEPT, doit renvoyer un résultat vide : aucune ligne d’origine n’a été perdue. En Python, vous devez lire True pour les quatre premières dépendances et False pour id_produit vers quantite (le Savon est commandé en quantités différentes), puis les tailles des quatre tables et True pour le contrôle de reconstruction.',
        'report_sentence' => null,
        'common_errors' => [
            'Normaliser à partir des données seules : quatre lignes peuvent respecter une dépendance par hasard. Une dépendance fonctionnelle est une règle du métier, à confirmer avec ceux qui produisent les données.',
            'Oublier le prix au moment de la vente : le prix unitaire d’une ligne de commande n’est pas une redondance du prix catalogue, il peut avoir changé depuis.',
            'Décomposer sans garder la colonne de liaison : si n_commandes ne contient pas id_client, plus aucune jointure ne relie une commande à sa ville.',
            'Pousser la normalisation jusqu’à séparer chaque colonne : au-delà de la 3FN ou de la FNBC, les jointures se multiplient sans gain de cohérence.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-preparer', 'outil-sql', 'outil-postgresql', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Export de tableur reçu tel quel : une ligne par produit commandé.
CREATE TABLE ventes_brutes (
    id_commande INTEGER, date_commande DATE, id_client INTEGER, ville_client VARCHAR(50),
    id_produit INTEGER, nom_produit VARCHAR(50), quantite INTEGER, prix_unitaire NUMERIC(6, 2)
);
INSERT INTO ventes_brutes VALUES
    (1, '2025-01-05', 1, 'Lyon', 1, 'Café moulu', 2, 4.50),
    (1, '2025-01-05', 1, 'Lyon', 3, 'Savon', 1, 3.20),
    (2, '2025-01-12', 2, 'Paris', 3, 'Savon', 5, 3.20),
    (3, '2025-01-20', 1, 'Lyon', 4, 'Jus de pomme', 6, 2.80);
-- Dépendances fonctionnelles (A -> B : une valeur de A ne correspond qu'à une valeur de B) :
--   id_commande -> date_commande, id_client     (partielle : une partie de la clé suffit)
--   id_client -> ville_client                    (transitive : ne passe pas par la clé)
--   id_produit -> nom_produit                    (partielle)
--   (id_commande, id_produit) -> quantite, prix_unitaire
-- Clé candidate : (id_commande, id_produit). La table est en 1FN, mais ni en 2FN ni en 3FN.

-- Contrôler une dépendance sur les données : aucune ligne ne doit sortir.
SELECT id_client, COUNT(DISTINCT ville_client) AS nb_villes
FROM ventes_brutes
GROUP BY id_client
HAVING COUNT(DISTINCT ville_client) > 1;

-- Décomposition en 3FN : une table par déterminant, qui en devient la clé primaire.
CREATE TABLE n_clients AS SELECT DISTINCT id_client, ville_client FROM ventes_brutes;
CREATE TABLE n_produits AS SELECT DISTINCT id_produit, nom_produit FROM ventes_brutes;
CREATE TABLE n_commandes AS SELECT DISTINCT id_commande, date_commande, id_client FROM ventes_brutes;
CREATE TABLE n_lignes AS SELECT id_commande, id_produit, quantite, prix_unitaire FROM ventes_brutes;
ALTER TABLE n_clients ADD PRIMARY KEY (id_client);
ALTER TABLE n_produits ADD PRIMARY KEY (id_produit);
ALTER TABLE n_commandes ADD PRIMARY KEY (id_commande);
ALTER TABLE n_lignes ADD PRIMARY KEY (id_commande, id_produit);

-- Décomposition sans perte : la jointure redonne exactement la table d'origine.
SELECT * FROM ventes_brutes
EXCEPT
SELECT l.id_commande, c.date_commande, c.id_client, cl.ville_client,
       l.id_produit, p.nom_produit, l.quantite, l.prix_unitaire
FROM n_lignes AS l
JOIN n_commandes AS c ON c.id_commande = l.id_commande
JOIN n_clients AS cl ON cl.id_client = c.id_client
JOIN n_produits AS p ON p.id_produit = l.id_produit;
SQL,
                'explanations' => [
                    ['title' => 'La table mal conçue', 'explanation' => 'ventes_brutes ressemble à un export de tableur : la ville d’Alice est répétée sur trois lignes, le nom du Savon sur deux. Si Alice déménage, il faudra modifier trois lignes ; en oublier une crée une incohérence (anomalie de mise à jour). Chaque case contient une seule valeur : la table respecte la 1FN.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Écrire les dépendances fonctionnelles', 'explanation' => 'Le commentaire liste les dépendances connues du métier. La clé est (id_commande, id_produit) car c’est le seul groupe de colonnes qui détermine toutes les autres. Les dépendances partielles (une partie de la clé suffit) empêchent la 2FN ; la dépendance transitive id_client vers ville_client empêche la 3FN.', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Vérifier une dépendance dans les données', 'explanation' => 'GROUP BY id_client puis COUNT(DISTINCT ville_client) compte les villes différentes de chaque client. HAVING … > 1 ne garde que les clients qui violent la dépendance. Un résultat vide ne prouve pas la règle, mais un résultat non vide la contredit.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Décomposer', 'explanation' => 'Chaque déterminant donne une table : n_clients (id_client), n_produits (id_produit), n_commandes (id_commande) et n_lignes (le couple). DISTINCT supprime les répétitions. Ajouter ensuite la clé primaire sert de contrôle : si un client avait deux villes, l’ALTER TABLE échouerait sur un doublon. Dans une vraie base, on ajouterait aussi les clés étrangères.', 'line_start' => 24, 'line_end' => 32],
                    ['title' => 'Prouver que rien n’est perdu', 'explanation' => 'On recolle les quatre tables par jointure et on retire ce résultat de la table d’origine avec EXCEPT. S’il ne reste rien, chaque ligne d’origine est retrouvée : la décomposition est sans perte. Pour un contrôle complet, faites aussi le EXCEPT dans l’autre sens, afin de vérifier qu’aucune ligne n’a été ajoutée.', 'line_start' => 34, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'Clé candidate', 'role' => 'Plus petit ensemble de colonnes qui détermine toutes les autres ; la 2FN et la 3FN se jugent par rapport à elle.', 'effect_if_increased' => 'Une clé de plusieurs colonnes ouvre la porte aux dépendances partielles, donc aux problèmes de 2FN.', 'starting_value' => '(id_commande, id_produit)'],
                    ['name' => 'HAVING COUNT(DISTINCT …) > 1', 'role' => 'Repère les valeurs du déterminant associées à plusieurs valeurs de la colonne dépendante.', 'effect_if_increased' => 'Mettre plusieurs colonnes dans GROUP BY teste un déterminant composé.', 'starting_value' => 'Une dépendance à la fois'],
                    ['name' => 'EXCEPT', 'role' => 'Renvoie les lignes de la première requête absentes de la seconde.', 'effect_if_increased' => 'EXCEPT ALL tient compte des doublons, utile si la table d’origine en contient.', 'starting_value' => 'EXCEPT dans les deux sens'],
                ],
            ],
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd

# Même export que dans la variante SQL : une ligne par produit commandé.
ventes = pd.DataFrame({
    "id_commande": [1, 1, 2, 3],
    "date_commande": ["2025-01-05", "2025-01-05", "2025-01-12", "2025-01-20"],
    "id_client": [1, 1, 2, 1],
    "ville_client": ["Lyon", "Lyon", "Paris", "Lyon"],
    "id_produit": [1, 3, 3, 4],
    "nom_produit": ["Café moulu", "Savon", "Savon", "Jus de pomme"],
    "quantite": [2, 1, 5, 6],
    "prix_unitaire": [4.50, 3.20, 3.20, 2.80],
})


def dependance_respectee(df, gauche, droite):
    """Vrai si chaque valeur des colonnes de gauche ne donne qu'une valeur à droite."""
    return bool((df.groupby(gauche)[droite].nunique() <= 1).all().all())


dependances = [
    (["id_commande"], ["date_commande", "id_client"]),
    (["id_client"], ["ville_client"]),
    (["id_produit"], ["nom_produit"]),
    (["id_commande", "id_produit"], ["quantite", "prix_unitaire"]),
    (["id_produit"], ["quantite"]),
]
for gauche, droite in dependances:
    print(gauche, "->", droite, ":", dependance_respectee(ventes, gauche, droite))

# Décomposition : une table par déterminant, sans doublons.
clients = ventes[["id_client", "ville_client"]].drop_duplicates()
produits = ventes[["id_produit", "nom_produit"]].drop_duplicates()
commandes = ventes[["id_commande", "date_commande", "id_client"]].drop_duplicates()
lignes = ventes[["id_commande", "id_produit", "quantite", "prix_unitaire"]]
print(len(clients), len(produits), len(commandes), len(lignes))

# Sans perte : les jointures redonnent la table d'origine.
cle = ["id_commande", "id_produit"]
reconstruite = lignes.merge(commandes, on="id_commande").merge(clients, on="id_client")
reconstruite = reconstruite.merge(produits, on="id_produit")[ventes.columns]
print(reconstruite.sort_values(cle).reset_index(drop=True).equals(ventes.sort_values(cle).reset_index(drop=True)))
PY,
                'explanations' => [
                    ['title' => 'Recréer la table d’export', 'explanation' => 'Le DataFrame contient les mêmes quatre lignes que la table SQL ventes_brutes, avec les répétitions de ville et de nom de produit. Dans un vrai projet, vous le liriez avec pd.read_csv.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Tester une dépendance fonctionnelle', 'explanation' => 'groupby(gauche) forme un groupe par valeur du déterminant ; nunique() compte les valeurs distinctes de chaque colonne de droite dans chaque groupe. La dépendance est respectée si ce nombre vaut au plus 1 partout. Le premier all() parcourt les lignes, le second les colonnes ; bool convertit le résultat en booléen Python.', 'line_start' => 16, 'line_end' => 18],
                    ['title' => 'Passer en revue les dépendances', 'explanation' => 'La liste reprend les dépendances du commentaire SQL, plus une dépendance fausse (id_produit vers quantite) pour montrer un résultat négatif : le Savon est commandé une fois en quantité 1, une fois en quantité 5.', 'line_start' => 21, 'line_end' => 29],
                    ['title' => 'Décomposer', 'explanation' => 'On sélectionne les colonnes de chaque future table, puis drop_duplicates supprime les répétitions, comme SELECT DISTINCT. La table des lignes garde toutes ses lignes, car sa clé (id_commande, id_produit) est déjà unique. print affiche le nombre de lignes de chaque table.', 'line_start' => 31, 'line_end' => 36],
                    ['title' => 'Vérifier la reconstruction', 'explanation' => 'Trois merge successifs recollent les tables, puis [ventes.columns] remet les colonnes dans l’ordre d’origine. Comme une jointure peut changer l’ordre des lignes, on trie les deux tableaux sur la clé et on renumérote l’index avant de les comparer avec equals, qui renvoie True si tout est identique.', 'line_start' => 38, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'gauche / droite', 'role' => 'Listes de colonnes : le déterminant supposé et les colonnes qu’il est censé déterminer.', 'effect_if_increased' => 'Ajouter des colonnes à gauche rend la dépendance plus facile à respecter, mais moins utile.', 'starting_value' => '["id_client"] et ["ville_client"]'],
                    ['name' => 'drop_duplicates', 'role' => 'Supprime les lignes identiques, comme SELECT DISTINCT.', 'effect_if_increased' => 'Avec subset=[…], seules les colonnes citées servent à repérer les doublons.', 'starting_value' => 'Sans argument'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'transactions-acid-isolation',
        'title' => 'Transactions : propriétés ACID, niveaux d’isolation, verrous et interblocages',
        'level' => 'intermediaire',
        'summary' => 'Regrouper plusieurs modifications en une transaction (BEGIN, COMMIT, ROLLBACK), choisir un niveau d’isolation, poser un verrou et comprendre un interblocage entre deux sessions.',
        'principle' => 'Une transaction est un groupe d’instructions que la base traite comme un tout. Elle respecte quatre propriétés, résumées par ACID. Atomicité : tout est enregistré ou rien ne l’est ; une vente qui crée une commande mais ne baisse pas le stock est impossible. Cohérence : la transaction fait passer la base d’un état valide à un autre, en respectant les contraintes (stock jamais négatif). Isolation : deux transactions simultanées ne voient pas leurs modifications en cours ; le niveau d’isolation règle cette séparation (Read Committed par défaut dans PostgreSQL, puis Repeatable Read et Serializable, de plus en plus stricts). Durabilité : une fois COMMIT terminé, les données survivent à une panne. Pour modifier une ligne, PostgreSQL pose un verrou dessus jusqu’à la fin de la transaction ; une autre transaction qui veut la même ligne attend. Si deux transactions s’attendent mutuellement, c’est un interblocage (deadlock) : la base le détecte et annule l’une des deux.',
        'when_to_use' => [
            'Plusieurs modifications doivent réussir ensemble : enregistrer une commande et décrémenter le stock, débiter un compte et en créditer un autre.',
            'Plusieurs utilisateurs ou programmes modifient les mêmes lignes en même temps (ventes simultanées d’un même produit).',
            'Vous chargez un lot de données et voulez pouvoir tout annuler si une ligne pose problème.',
        ],
        'when_to_avoid' => [
            'Une longue requête de lecture pour une analyse : une transaction ouverte pendant des heures bloque le nettoyage (VACUUM) et peut retenir des verrous. Lisez, puis fermez.',
            'Un niveau Serializable « par précaution » sur toute l’application : il provoque des échecs de sérialisation qu’il faut rattraper par des nouveaux essais.',
            'Des millions de lignes modifiées en une seule transaction : les verrous et le journal grossissent ; découpez en lots validés au fur et à mesure.',
        ],
        'result_reading' => 'Le bloc 1 affiche BEGIN, INSERT 0 1, UPDATE 1 puis COMMIT : les deux modifications sont enregistrées. Dans le bloc 2, l’UPDATE doit échouer avec une erreur new row for relation « stocks » violates check constraint, car le stock du Shampoing est à 0 ; psql signale ensuite que la transaction est interrompue, et ROLLBACK annule aussi l’INSERT de la commande 13. Vérifiez-le avec SELECT * FROM commandes WHERE id_commande = 13 : aucune ligne. Après le bloc 3, le stock du produit 1 a augmenté de 50 et celui du produit 3 n’a pas changé. Dans le bloc 4, le SELECT … FOR UPDATE renvoie une ligne et la verrouille jusqu’au COMMIT. Pour l’interblocage, l’une des deux fenêtres doit afficher ERROR: deadlock detected au bout d’environ une seconde, avec le détail des deux processus. En Python, vous devez lire « Vente enregistrée à l’essai 1 » si personne d’autre ne modifie le stock, ou un ou plusieurs messages « Conflit » avant la réussite en cas d’accès concurrents.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier COMMIT : les modifications restent invisibles pour les autres sessions, puis disparaissent à la déconnexion.',
            'Continuer à envoyer des requêtes après une erreur dans une transaction : PostgreSQL les refuse toutes (current transaction is aborted) jusqu’au ROLLBACK.',
            'Lire une valeur puis la réécrire sans verrou (lire le stock, calculer, écrire) : deux sessions peuvent lire la même valeur et l’une des ventes est perdue. Utilisez SELECT … FOR UPDATE ou un UPDATE qui calcule lui-même (quantite = quantite - 3).',
            'Modifier les mêmes lignes dans un ordre différent selon les programmes : c’est la cause classique des interblocages. Triez les lignes à modifier par identifiant.',
            'Ne pas prévoir de nouvel essai en Repeatable Read ou Serializable : un échec de sérialisation est normal à ces niveaux, le programme doit relancer la transaction.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-charger', 'outil-sql', 'outil-postgresql', 'outil-psycopg'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Table des stocks de la boutique (produits créés dans « Requêtes SQL de base »).
CREATE TABLE stocks (
    id_produit INTEGER PRIMARY KEY REFERENCES produits (id_produit),
    quantite   INTEGER NOT NULL CHECK (quantite >= 0)
);
INSERT INTO stocks VALUES (1, 40), (2, 25), (3, 60), (4, 100), (5, 0);

-- 1. Atomicité : une vente = une commande ET une baisse de stock, ou rien.
BEGIN;
INSERT INTO commandes VALUES (12, 5, 2, '2025-04-15', 3, 18.00);
UPDATE stocks SET quantite = quantite - 3 WHERE id_produit = 2;
COMMIT;

-- 2. Échec au milieu : le CHECK refuse un stock négatif, ROLLBACK annule aussi l'INSERT.
BEGIN;
INSERT INTO commandes VALUES (13, 5, 5, '2025-04-16', 2, 11.80);
UPDATE stocks SET quantite = quantite - 2 WHERE id_produit = 5;  -- erreur : stock à 0
ROLLBACK;

-- 3. Point de sauvegarde : annuler une partie seulement de la transaction.
BEGIN;
UPDATE stocks SET quantite = quantite + 50 WHERE id_produit = 1;
SAVEPOINT avant_correction;
UPDATE stocks SET quantite = 0 WHERE id_produit = 3;
ROLLBACK TO SAVEPOINT avant_correction;
COMMIT;  -- seul le +50 sur le produit 1 est enregistré

-- 4. Niveau d'isolation choisi et verrou explicite sur la ligne lue.
BEGIN ISOLATION LEVEL REPEATABLE READ;
SELECT quantite FROM stocks WHERE id_produit = 4 FOR UPDATE;
UPDATE stocks SET quantite = quantite - 10 WHERE id_produit = 4;
COMMIT;

-- 5. Interblocage (deadlock), à reproduire dans deux fenêtres psql ouvertes côte à côte :
--   Session A : BEGIN; UPDATE stocks SET quantite = quantite - 1 WHERE id_produit = 1;
--   Session B : BEGIN; UPDATE stocks SET quantite = quantite - 1 WHERE id_produit = 2;
--   Session A : UPDATE stocks SET quantite = quantite - 1 WHERE id_produit = 2;  -- attend B
--   Session B : UPDATE stocks SET quantite = quantite - 1 WHERE id_produit = 1;  -- attend A
--   Après deadlock_timeout (1 s par défaut), PostgreSQL annule l'une des deux transactions
--   (ERROR: deadlock detected) ; l'autre obtient son verrou et peut faire COMMIT.
-- Parade : toujours modifier les lignes dans le même ordre (id_produit croissant).
SQL,
                'explanations' => [
                    ['title' => 'Une table de stocks protégée', 'explanation' => 'La table stocks complète la boutique : une ligne par produit, avec une quantité en stock. CHECK (quantite >= 0) est la règle de cohérence que les transactions devront respecter. Le Shampoing (produit 5) démarre à 0.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Une transaction réussie', 'explanation' => 'BEGIN ouvre la transaction. L’INSERT et l’UPDATE ne sont visibles que de cette session tant que COMMIT n’a pas eu lieu ; COMMIT les rend définitifs et visibles de tous en une seule fois (atomicité, durabilité).', 'line_start' => 8, 'line_end' => 12],
                    ['title' => 'Une transaction annulée', 'explanation' => 'L’UPDATE ferait passer le stock du Shampoing à -2 : le CHECK le refuse et la transaction passe en état d’erreur. ROLLBACK annule tout ce qui a été fait depuis BEGIN, y compris l’INSERT pourtant réussi : la commande 13 n’existe pas.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Annuler une partie avec SAVEPOINT', 'explanation' => 'SAVEPOINT pose un repère dans la transaction. ROLLBACK TO SAVEPOINT revient à ce repère sans tout annuler : la mise à zéro du produit 3 est effacée, mais l’ajout de 50 unités au produit 1 est conservé et validé par COMMIT.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'Isolation et verrou de ligne', 'explanation' => 'BEGIN ISOLATION LEVEL REPEATABLE READ fixe le niveau pour cette transaction : toutes ses lectures voient la base telle qu’elle était à sa première requête. FOR UPDATE verrouille la ligne lue : une autre session qui voudrait la modifier attend la fin de cette transaction, ce qui évite qu’une vente soit perdue entre la lecture et l’écriture.', 'line_start' => 28, 'line_end' => 32],
                    ['title' => 'Provoquer et éviter un interblocage', 'explanation' => 'Les commentaires décrivent deux sessions. A verrouille le produit 1, B le produit 2, puis chacune réclame la ligne que l’autre détient : aucune ne peut avancer. PostgreSQL vérifie les attentes après deadlock_timeout, détecte le cycle et annule une transaction. Si les deux programmes modifient toujours le produit 1 avant le produit 2, le cycle ne peut pas se former.', 'line_start' => 34, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'ISOLATION LEVEL', 'role' => 'Degré de séparation entre transactions simultanées : READ COMMITTED, REPEATABLE READ ou SERIALIZABLE.', 'effect_if_increased' => 'Un niveau plus strict supprime davantage d’anomalies (lectures non répétables, écritures fantômes) mais provoque plus d’échecs à relancer.', 'starting_value' => 'READ COMMITTED (défaut PostgreSQL)'],
                    ['name' => 'FOR UPDATE', 'role' => 'Verrouille les lignes lues jusqu’à la fin de la transaction.', 'effect_if_increased' => 'FOR UPDATE NOWAIT échoue tout de suite au lieu d’attendre ; SKIP LOCKED saute les lignes déjà verrouillées.', 'starting_value' => 'FOR UPDATE sur la ligne à modifier'],
                    ['name' => 'deadlock_timeout', 'role' => 'Durée d’attente avant que PostgreSQL cherche un interblocage.', 'effect_if_increased' => 'Une valeur plus grande retarde la détection ; une valeur trop petite fait des vérifications inutiles.', 'starting_value' => '1s'],
                ],
            ],
            [
                'slug' => 'python-psycopg',
                'language' => 'python',
                'libraries' => ['psycopg'],
                'target_versions' => ['Python 3.12', 'psycopg 3.2', 'PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'PY'
import time

import psycopg
from psycopg import errors

# Connexion à la base de la boutique (adaptez le nom d'utilisateur et l'hôte).
PARAMETRES = "dbname=boutique user=postgres host=localhost"


def vendre(conn, id_commande, id_client, id_produit, quantite, prix):
    """Enregistre une vente : commande et baisse de stock dans une seule transaction."""
    with conn.transaction():
        conn.execute(
            "INSERT INTO commandes VALUES (%s, %s, %s, CURRENT_DATE, %s, %s)",
            (id_commande, id_client, id_produit, quantite, quantite * prix),
        )
        conn.execute(
            "UPDATE stocks SET quantite = quantite - %s WHERE id_produit = %s",
            (quantite, id_produit),
        )


with psycopg.connect(PARAMETRES, autocommit=True) as conn:
    conn.isolation_level = psycopg.IsolationLevel.SERIALIZABLE
    for essai in range(1, 4):
        try:
            vendre(conn, 14, 3, 4, 2, 2.80)
            print("Vente enregistrée à l'essai", essai)
            break
        except (errors.SerializationFailure, errors.DeadlockDetected) as erreur:
            print("Conflit, nouvel essai :", type(erreur).__name__)
            time.sleep(0.2 * essai)
        except errors.CheckViolation:
            print("Stock insuffisant : vente annulée")
            break
PY,
                'explanations' => [
                    ['title' => 'Importer psycopg', 'explanation' => 'psycopg (version 3) est le pilote PostgreSQL de Python. Le module errors contient une classe d’exception par code d’erreur PostgreSQL, ce qui permet de réagir différemment à un conflit et à une contrainte violée. PARAMETRES décrit la connexion.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Une vente dans un bloc transaction', 'explanation' => 'with conn.transaction() ouvre une transaction ; à la sortie normale du bloc, elle est validée (COMMIT) ; si une exception survient à l’intérieur, elle est annulée (ROLLBACK) puis l’exception remonte. Les %s sont des paramètres : les valeurs sont transmises à part, jamais collées dans le texte SQL.', 'line_start' => 10, 'line_end' => 20],
                    ['title' => 'Connexion et niveau d’isolation', 'explanation' => 'autocommit=True laisse les blocs transaction() décider seuls du début et de la fin des transactions. isolation_level fixe le niveau Serializable pour les transactions suivantes : PostgreSQL garantit alors le même résultat que si les ventes avaient eu lieu l’une après l’autre, quitte à en faire échouer certaines.', 'line_start' => 23, 'line_end' => 24],
                    ['title' => 'Relancer en cas de conflit', 'explanation' => 'La boucle tente la vente jusqu’à trois fois. Un échec de sérialisation ou un interblocage n’est pas une erreur du programme : on attend un peu, de plus en plus longtemps (0,2 puis 0,4 seconde), et on recommence la transaction entière. break sort de la boucle après une réussite.', 'line_start' => 25, 'line_end' => 32],
                    ['title' => 'Ne pas relancer une erreur définitive', 'explanation' => 'Une violation du CHECK (stock négatif) se reproduirait à chaque essai : on l’affiche et on arrête. Le ROLLBACK a déjà été fait par le bloc transaction(), la base reste cohérente.', 'line_start' => 33, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'autocommit', 'role' => 'Si True, chaque instruction hors bloc transaction() est validée immédiatement.', 'effect_if_increased' => 'Avec False (défaut), psycopg ouvre une transaction implicite qu’il faut terminer par conn.commit().', 'starting_value' => 'True avec des blocs transaction()'],
                    ['name' => 'isolation_level', 'role' => 'Niveau d’isolation des prochaines transactions de la connexion.', 'effect_if_increased' => 'SERIALIZABLE protège le plus mais demande des nouveaux essais ; READ_COMMITTED en demande rarement.', 'starting_value' => 'psycopg.IsolationLevel.SERIALIZABLE'],
                    ['name' => 'Nombre d’essais', 'role' => 'Nombre maximal de tentatives pour une transaction en conflit.', 'effect_if_increased' => 'Plus d’essais absorbent davantage de conflits mais retardent l’échec signalé à l’utilisateur.', 'starting_value' => '3'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'index-btree-hachage-composites',
        'title' => 'Index en détail : B-tree, hachage, index composites et leur coût',
        'level' => 'intermediaire',
        'summary' => 'Choisir le bon type d’index (B-tree, hachage), ordonner les colonnes d’un index composite, utiliser index partiels et couvrants, et repérer les index qui ralentissent la base.',
        'principle' => 'Un index est une structure à part, rangée de façon à retrouver vite des lignes sans lire toute la table. Le B-tree (arbre équilibré), type par défaut de PostgreSQL, garde les valeurs triées : il sert pour l’égalité, les intervalles (<, BETWEEN), le tri (ORDER BY) et MIN ou MAX. L’index de hachage range les valeurs selon une fonction de hachage : il ne sert qu’à l’égalité et n’est presque jamais plus utile qu’un B-tree. Un index composite trie sur plusieurs colonnes dans l’ordre déclaré, comme un annuaire trié par nom puis prénom : il aide une requête qui filtre sur la première colonne, pas sur la deuxième seule. Il existe aussi des index partiels (une partie des lignes seulement), sur expression (LOWER(email)) et couvrants (INCLUDE), qui permettent de répondre sans lire la table. Un index a un prix : il occupe de la place, et chaque INSERT, UPDATE ou DELETE doit aussi le mettre à jour. Trop d’index ralentissent donc les écritures.',
        'when_to_use' => [
            'Une colonne sert souvent de filtre ou de clé de jointure sur une grande table (id_client, date_commande).',
            'Une requête trie ou cherche un minimum ou un maximum sur une grande table : un B-tree évite le tri.',
            'Seule une petite partie des lignes est interrogée (commandes non livrées, gros montants) : un index partiel reste petit.',
        ],
        'when_to_avoid' => [
            'La table est petite ou la condition garde une grande partie des lignes : un parcours complet est plus rapide.',
            'La colonne a très peu de valeurs différentes (un booléen, quatre villes) : un B-tree classique aide rarement.',
            'La table reçoit surtout des écritures massives (journal d’événements) : chaque index supplémentaire ralentit l’insertion.',
        ],
        'result_reading' => 'Chaque EXPLAIN affiche un plan sans exécuter la requête. Pour le B-tree sur montant, vous devez voir un Index Scan using idx_vol_montant (ou un Bitmap Index Scan) et pas de nœud Sort, puisque l’index rend les lignes déjà triées. Avec l’index de hachage, l’égalité id_client = 1234 doit afficher un Bitmap Index Scan on idx_vol_client_hash, alors que la condition id_client < 10 reste un Seq Scan. Pour l’index composite, la requête sur id_client et la date utilise idx_vol_client_date avec les deux conditions dans Index Cond ; la requête sur la date seule reste en général un Seq Scan. La requête de la section 4 peut afficher un Index Only Scan using idx_vol_client_incl si le VACUUM a été fait. psql affiche le temps de l’INSERT (Time: … ms) : relancez-le après avoir supprimé des index pour comparer. La dernière requête liste un index par ligne, avec son nombre d’utilisations et sa taille (en Mo) : un index à 0 utilisation après une longue période d’activité normale est un candidat à la suppression.',
        'report_sentence' => null,
        'common_errors' => [
            'Créer un index par colonne « au cas où » : la base en utilise peu, mais toutes ralentissent les écritures et occupent de la place.',
            'Placer en premier, dans un index composite, une colonne filtrée par intervalle : mettez d’abord les colonnes testées par égalité.',
            'Choisir un index de hachage pour gagner du temps : il ne sert ni aux intervalles ni au tri et apporte rarement un gain mesurable sur un B-tree.',
            'Créer deux index qui commencent par les mêmes colonnes : (id_client) est inutile si (id_client, date_commande) existe déjà.',
            'Croire qu’un index composite ne sert jamais sans sa première colonne : depuis PostgreSQL 18, le saut d’index (skip scan) peut l’utiliser quand la première colonne a peu de valeurs distinctes. Vérifiez toujours avec EXPLAIN.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-optimiser', 'etape-charger', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Table commandes_volume (1 million de lignes) de la fiche « Optimiser une requête SQL » :
-- commandes_volume(id_commande, id_client, date_commande, montant).
DROP INDEX IF EXISTS idx_volume_date, idx_volume_client_date;  -- repartir de la clé primaire seule

-- 1. B-tree, le type par défaut : égalité, intervalle, tri, MIN et MAX.
CREATE INDEX idx_vol_montant ON commandes_volume (montant);
EXPLAIN SELECT * FROM commandes_volume WHERE montant > 99.5 ORDER BY montant;

-- 2. Hachage : égalité seulement ; inutilisable pour un intervalle ou un tri.
CREATE INDEX idx_vol_client_hash ON commandes_volume USING hash (id_client);
EXPLAIN SELECT * FROM commandes_volume WHERE id_client = 1234;
EXPLAIN SELECT * FROM commandes_volume WHERE id_client < 10;

-- 3. Composite : utile si la requête filtre sur la première colonne.
CREATE INDEX idx_vol_client_date ON commandes_volume (id_client, date_commande);
EXPLAIN SELECT * FROM commandes_volume
WHERE id_client = 1234 AND date_commande >= DATE '2024-06-01';
EXPLAIN SELECT * FROM commandes_volume WHERE date_commande = DATE '2024-06-01';

-- 4. Index partiel, index sur expression et index couvrant (INCLUDE).
CREATE INDEX idx_vol_gros ON commandes_volume (date_commande) WHERE montant > 90;
CREATE INDEX idx_vol_mois ON commandes_volume ((date_trunc('month', date_commande::timestamp)));
CREATE INDEX idx_vol_client_incl ON commandes_volume (id_client) INCLUDE (montant);
VACUUM ANALYZE commandes_volume;
EXPLAIN SELECT id_client, montant FROM commandes_volume WHERE id_client = 1234;

-- 5. Le revers : chaque insertion met à jour tous les index (\timing est une commande psql).
\timing on
INSERT INTO commandes_volume
SELECT g, 1 + g % 50000, DATE '2024-12-31', 10 FROM generate_series(1000001, 1100000) AS g;
\timing off

-- Utilisations et taille de chaque index de la table.
SELECT indexrelname AS index_nom, idx_scan AS utilisations,
       pg_size_pretty(pg_relation_size(indexrelid)) AS taille
FROM pg_stat_user_indexes
WHERE relname = 'commandes_volume'
ORDER BY idx_scan;
DROP INDEX idx_vol_client_hash;  -- redondant : idx_vol_client_date sert déjà l'égalité sur id_client
SQL,
                'explanations' => [
                    ['title' => 'Repartir d’une table propre', 'explanation' => 'On réutilise la table d’un million de commandes créée dans la fiche sur l’optimisation. Les index créés dans cette fiche sont supprimés (IF EXISTS évite une erreur s’ils n’existent pas), pour que chaque plan ne dépende que des index créés ici.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Index B-tree', 'explanation' => 'CREATE INDEX sans précision crée un B-tree. Les valeurs y sont triées : la base descend dans l’arbre jusqu’à 99.5, puis lit les feuilles dans l’ordre. Les lignes sortent déjà triées, d’où l’absence de nœud Sort dans le plan.', 'line_start' => 5, 'line_end' => 7],
                    ['title' => 'Index de hachage', 'explanation' => 'USING hash crée un index de hachage : chaque valeur est transformée en un nombre qui indique directement son emplacement. C’est efficace pour l’égalité, mais les valeurs ne sont pas rangées dans l’ordre : id_client < 10 ne peut pas s’en servir et retombe sur un parcours complet.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'Index composite et ordre des colonnes', 'explanation' => 'L’index trie par id_client, puis par date à l’intérieur de chaque client. La première requête fixe le client et un intervalle de dates : la base va droit au bon endroit. La seconde ne précise que la date, la deuxième colonne : les dates d’un même jour sont dispersées entre les 50 000 clients et l’index n’aide pas.', 'line_start' => 14, 'line_end' => 18],
                    ['title' => 'Index partiel, sur expression, couvrant', 'explanation' => 'L’index partiel ne contient que les commandes de plus de 90 euros : il est petit et ne sert qu’aux requêtes qui reprennent cette condition. L’index sur expression stocke le mois calculé : une requête qui filtre sur exactement la même expression peut l’utiliser (la conversion en timestamp rend l’expression immuable, condition exigée par PostgreSQL). INCLUDE ajoute montant dans l’index sans le trier : la dernière requête peut être servie par l’index seul (Index Only Scan). VACUUM ANALYZE met à jour la carte de visibilité et les statistiques nécessaires.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Mesurer le coût en écriture', 'explanation' => '\timing on demande à psql d’afficher la durée de chaque instruction. L’insertion de 100 000 lignes doit mettre à jour la clé primaire et les cinq index créés : comparez ce temps avec celui obtenu après suppression des index superflus.', 'line_start' => 27, 'line_end' => 31],
                    ['title' => 'Repérer les index inutiles', 'explanation' => 'La vue système pg_stat_user_indexes compte les utilisations de chaque index (idx_scan) depuis la dernière remise à zéro des statistiques ; pg_relation_size donne sa taille, rendue lisible par pg_size_pretty. Un index peu utilisé et volumineux, ou redondant avec un autre, est supprimé avec DROP INDEX.', 'line_start' => 33, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'USING (méthode d’index)', 'role' => 'Type d’index : btree (défaut), hash, gin, gist, brin.', 'effect_if_increased' => 'gin sert aux tableaux et au texte intégral, brin aux très grandes tables triées naturellement par date.', 'starting_value' => 'btree'],
                    ['name' => 'Ordre des colonnes', 'role' => 'Détermine les requêtes qu’un index composite peut servir.', 'effect_if_increased' => 'Chaque colonne ajoutée rend l’index plus spécifique et plus gros.', 'starting_value' => 'Colonnes d’égalité, puis colonne d’intervalle'],
                    ['name' => 'WHERE (index partiel)', 'role' => 'Condition qui limite les lignes indexées.', 'effect_if_increased' => 'Une condition plus stricte donne un index plus petit, utilisable par moins de requêtes.', 'starting_value' => 'La condition présente dans les requêtes fréquentes'],
                    ['name' => 'INCLUDE', 'role' => 'Colonnes stockées dans l’index sans servir au tri, pour éviter de lire la table.', 'effect_if_increased' => 'Plus de colonnes incluses grossissent l’index.', 'starting_value' => 'Une ou deux colonnes lues par la requête'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'plan-execution-explain-analyze',
        'title' => 'Lire un plan d’exécution avec EXPLAIN ANALYZE et optimiser une requête lente',
        'level' => 'avance',
        'summary' => 'Lire un plan PostgreSQL nœud par nœud (parcours, jointures, tris), comparer lignes estimées et réelles, puis corriger une requête lente et mesurer le gain.',
        'principle' => 'Un plan d’exécution est un arbre d’opérations. Les feuilles lisent les tables (Seq Scan pour un parcours complet, Index Scan ou Bitmap Heap Scan avec un index), les nœuds intermédiaires assemblent (Nested Loop, Hash Join, Merge Join), regroupent (HashAggregate, GroupAggregate) ou trient (Sort), et la racine renvoie le résultat. On lit donc de l’intérieur vers l’extérieur. EXPLAIN ANALYZE exécute vraiment la requête et affiche pour chaque nœud deux séries de chiffres : l’estimation de l’optimiseur (cost, rows) et la réalité (actual time, rows, loops). Un grand écart entre lignes estimées et réelles signale des statistiques fausses et explique souvent un mauvais choix de plan. L’option BUFFERS ajoute les pages lues en mémoire (shared hit) ou sur le disque (read). Optimiser consiste à trouver le nœud qui consomme le plus de temps, à comprendre pourquoi (table lue en entier, tri sur disque, estimation fausse), à corriger une seule chose à la fois, puis à relancer pour comparer.',
        'when_to_use' => [
            'Une requête de tableau de bord ou d’application est devenue lente et vous voulez savoir quelle étape coûte.',
            'Vous avez créé un index et voulez vérifier que la base s’en sert vraiment.',
            'Deux écritures d’une même requête donnent le même résultat et vous voulez savoir laquelle est la plus efficace.',
        ],
        'when_to_avoid' => [
            'Sur un UPDATE ou un DELETE en production sans protection : EXPLAIN ANALYZE l’exécute. Encadrez-le par BEGIN et ROLLBACK.',
            'Sur une table de test minuscule : le plan choisi n’a rien à voir avec celui de la vraie table.',
            'Pour une requête lancée une fois par mois en quelques secondes : le temps passé à l’optimiser ne sera jamais rentabilisé.',
        ],
        'result_reading' => 'Le premier EXPLAIN (ANALYZE, BUFFERS) affiche un arbre indenté. En bas, vous devez trouver un Seq Scan on commandes_volume (souvent Parallel Seq Scan sous un nœud Gather) avec une ligne Rows Removed by Filter très grande : presque tout le million de lignes est lu pour n’en garder qu’environ 1 %. Plus haut, un Hash Join relie ces lignes à clients_volume, puis un HashAggregate et un Sort. En dernière ligne, Execution Time donne la durée totale en millisecondes. Après la création de l’index sur la date, le second plan doit remplacer le parcours complet par un Bitmap Index Scan on idx_volume_date suivi d’un Bitmap Heap Scan, avec beaucoup moins de pages dans Buffers et un Execution Time plus faible. Comparez aussi rows (estimé) et actual rows sur chaque nœud : un rapport de 10 ou plus indique des statistiques à rafraîchir avec ANALYZE. Si la ligne Sort Method indique external merge Disk, le tri a débordé de la mémoire et l’augmentation de work_mem doit le faire passer en quicksort Memory. En Python, chaque ligne affichée correspond à un nœud, indenté selon sa profondeur, avec la mention « estimation fausse » quand l’écart dépasse 10.',
        'report_sentence' => null,
        'common_errors' => [
            'Lire le plan de haut en bas comme un texte : la première ligne est la dernière opération exécutée, et ses chiffres incluent ceux de tous ses enfants.',
            'Comparer actual time d’un nœud répété sans tenir compte de loops : le temps affiché est par passage ; multipliez par loops pour le coût total.',
            'Prendre cost pour des millisecondes : c’est une unité arbitraire de l’optimiseur, utile seulement pour comparer deux plans de la même base.',
            'Mesurer une seule fois : la deuxième exécution profite du cache (shared hit) et paraît toujours plus rapide. Lancez chaque version plusieurs fois.',
            'Augmenter work_mem pour tout le serveur : cette mémoire peut être allouée par chaque tri de chaque connexion. Changez-la par session ou par requête.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-optimiser', 'etape-evaluer', 'outil-sql', 'outil-postgresql', 'outil-psycopg'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Tables d'exercice : commandes_volume (fiche « Optimiser une requête SQL ») et 50 000 clients.
CREATE TABLE clients_volume AS
SELECT g AS id_client, 'Client ' || g AS nom,
       (ARRAY['Lyon', 'Paris', 'Marseille', 'Lille'])[1 + g % 4] AS ville
FROM generate_series(1, 50000) AS g;
ALTER TABLE clients_volume ADD PRIMARY KEY (id_client);
ANALYZE clients_volume;

-- Requête à optimiser : chiffre d'affaires des clients lyonnais sur une semaine.
EXPLAIN (ANALYZE, BUFFERS)
SELECT cl.id_client, cl.nom, SUM(co.montant) AS total
FROM clients_volume AS cl
JOIN commandes_volume AS co ON co.id_client = cl.id_client
WHERE cl.ville = 'Lyon'
  AND co.date_commande >= DATE '2024-03-01' AND co.date_commande < DATE '2024-03-08'
GROUP BY cl.id_client, cl.nom
ORDER BY total DESC;
-- Dans le plan, repérez de l'intérieur vers l'extérieur :
--   Seq Scan on commandes_volume et Rows Removed by Filter : toute la table est lue ;
--   Hash Join : une table est chargée en mémoire (nœud Hash), l'autre la consulte ;
--   rows= (estimé) face à actual rows= (réel) : un écart de 10 fois ou plus égare l'optimiseur ;
--   Sort Method: external merge Disk : le tri a débordé sur le disque (work_mem trop petit) ;
--   Buffers: shared hit (pages trouvées en mémoire) et read (pages lues sur le disque).

-- Correction 1 : un index sur le filtre le plus sélectif (une semaine sur deux ans).
CREATE INDEX IF NOT EXISTS idx_volume_date ON commandes_volume (date_commande);
ANALYZE commandes_volume;

-- Correction 2, seulement si le tri déborde : plus de mémoire pour cette session.
SET work_mem = '64MB';

-- On relance la même requête et on compare les deux plans nœud par nœud.
EXPLAIN (ANALYZE, BUFFERS)
SELECT cl.id_client, cl.nom, SUM(co.montant) AS total
FROM clients_volume AS cl
JOIN commandes_volume AS co ON co.id_client = cl.id_client
WHERE cl.ville = 'Lyon'
  AND co.date_commande >= DATE '2024-03-01' AND co.date_commande < DATE '2024-03-08'
GROUP BY cl.id_client, cl.nom
ORDER BY total DESC;
RESET work_mem;
SQL,
                'explanations' => [
                    ['title' => 'Une table de clients pour la jointure', 'explanation' => 'generate_series crée 50 000 clients numérotés comme ceux de commandes_volume. L’expression ARRAY[…][1 + g % 4] attribue les quatre villes à tour de rôle : un quart des clients est lyonnais. La clé primaire et ANALYZE donnent à l’optimiseur un index et des statistiques.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le plan de la requête lente', 'explanation' => 'La requête joint les deux tables, filtre la ville et une semaine de commandes, puis regroupe et trie. EXPLAIN (ANALYZE, BUFFERS) l’exécute réellement et affiche, pour chaque nœud, les estimations, les temps réels et les pages lues. Sans index sur la date, la base doit parcourir tout le million de commandes.', 'line_start' => 9, 'line_end' => 17],
                    ['title' => 'Ce qu’il faut regarder', 'explanation' => 'Les commentaires résument la grille de lecture : le type de parcours de chaque table, le type de jointure, l’écart entre estimation et réalité, la méthode de tri et la provenance des pages. Le nœud qui concentre la plus grande part de l’Execution Time est celui à corriger en priorité.', 'line_start' => 18, 'line_end' => 23],
                    ['title' => 'Corriger une chose à la fois', 'explanation' => 'La condition sur la date ne garde qu’environ 1 % des commandes : c’est elle qu’il faut servir par un index. IF NOT EXISTS évite une erreur si l’index existe déjà. ANALYZE rafraîchit les statistiques. work_mem fixe la mémoire de chaque tri ou hachage ; SET ne la change que pour la session en cours, ce qui limite le risque.', 'line_start' => 25, 'line_end' => 30],
                    ['title' => 'Relancer et comparer', 'explanation' => 'La même requête, relancée à l’identique, produit un nouveau plan à comparer au premier : type de parcours, pages lues, temps total. RESET work_mem rend à la session sa valeur par défaut.', 'line_start' => 32, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'EXPLAIN (ANALYZE, BUFFERS)', 'role' => 'Exécute la requête et affiche le plan réel, avec les pages lues.', 'effect_if_increased' => 'Ajouter VERBOSE affiche les colonnes produites par chaque nœud ; FORMAT JSON donne un plan lisible par un programme.', 'starting_value' => 'ANALYZE et BUFFERS'],
                    ['name' => 'work_mem', 'role' => 'Mémoire allouée à chaque opération de tri ou de hachage.', 'effect_if_increased' => 'Une valeur plus grande évite les débordements sur disque, mais elle peut être multipliée par le nombre de tris et de connexions simultanés.', 'starting_value' => '4MB par défaut, 64MB pour une session d’analyse'],
                    ['name' => 'ANALYZE (instruction)', 'role' => 'Recalcule les statistiques d’une table (nombre de lignes, valeurs fréquentes, histogrammes).', 'effect_if_increased' => 'Augmenter default_statistics_target affine les histogrammes, au prix d’un ANALYZE plus long.', 'starting_value' => 'Après chaque gros chargement'],
                ],
            ],
            [
                'slug' => 'python-psycopg',
                'language' => 'python',
                'libraries' => ['psycopg'],
                'target_versions' => ['Python 3.12', 'psycopg 3.2', 'PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'PY'
import psycopg

REQUETE = """
SELECT cl.id_client, cl.nom, SUM(co.montant) AS total
FROM clients_volume AS cl
JOIN commandes_volume AS co ON co.id_client = cl.id_client
WHERE cl.ville = 'Lyon'
  AND co.date_commande >= DATE '2024-03-01' AND co.date_commande < DATE '2024-03-08'
GROUP BY cl.id_client, cl.nom
ORDER BY total DESC
"""


def parcourir(noeud, profondeur=0):
    """Affiche un nœud du plan puis ses enfants, avec lignes estimées et réelles."""
    estimees = noeud["Plan Rows"]
    reelles = noeud["Actual Rows"]
    ecart = max(estimees, reelles) / max(min(estimees, reelles), 1)
    alerte = "  <-- estimation fausse" if ecart >= 10 else ""
    print(
        "  " * profondeur
        + f"{noeud['Node Type']} : estimées={estimees}, réelles={reelles}, "
        + f"temps={noeud['Actual Total Time']:.1f} ms, passages={noeud['Actual Loops']}{alerte}"
    )
    for enfant in noeud.get("Plans", []):
        parcourir(enfant, profondeur + 1)


with psycopg.connect("dbname=boutique user=postgres host=localhost") as conn:
    ligne = conn.execute("EXPLAIN (ANALYZE, FORMAT JSON) " + REQUETE).fetchone()
    plan = ligne[0][0]  # le plan JSON est une liste d'un seul élément
    print("Planification :", plan["Planning Time"], "ms")
    print("Exécution :", plan["Execution Time"], "ms")
    parcourir(plan["Plan"])
PY,
                'explanations' => [
                    ['title' => 'La requête à analyser', 'explanation' => 'La requête est la même que dans la variante SQL. Les valeurs sont écrites en dur, car elles ne viennent pas d’un utilisateur ; pour une valeur saisie, il faudrait un paramètre.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Lire un nœud et signaler les estimations fausses', 'explanation' => 'En JSON, chaque nœud est un dictionnaire : Plan Rows donne l’estimation de l’optimiseur, Actual Rows le nombre réel de lignes par passage. ecart divise la plus grande des deux valeurs par la plus petite (au moins 1, pour éviter une division par zéro). Un rapport de 10 ou plus est un signal classique : l’optimiseur s’est trompé sur ce nœud, et ses choix au-dessus peuvent en souffrir.', 'line_start' => 14, 'line_end' => 19],
                    ['title' => 'Afficher le nœud et descendre dans l’arbre', 'explanation' => 'print affiche le type du nœud (Node Type), les lignes estimées et réelles, le temps en millisecondes (Actual Total Time) et le nombre de passages (Actual Loops), avec un décalage proportionnel à la profondeur. Les enfants du nœud sont dans la liste Plans : la fonction s’appelle elle-même sur chacun (récursivité) en augmentant la profondeur. get(…, []) renvoie une liste vide pour les feuilles.', 'line_start' => 20, 'line_end' => 26],
                    ['title' => 'Exécuter EXPLAIN et lire le JSON', 'explanation' => 'FORMAT JSON fait renvoyer le plan sous forme d’une seule valeur JSON, que psycopg convertit automatiquement en listes et dictionnaires Python. ligne[0] est cette valeur, [0] son unique élément. Planning Time et Execution Time sont au premier niveau, l’arbre est sous la clé Plan.', 'line_start' => 29, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'FORMAT JSON', 'role' => 'Fait renvoyer le plan dans un format structuré, facile à analyser par programme.', 'effect_if_increased' => 'FORMAT YAML ou XML existent aussi ; TEXT (défaut) est fait pour être lu à l’écran.', 'starting_value' => 'JSON'],
                    ['name' => 'Seuil d’écart (10)', 'role' => 'Rapport entre lignes estimées et réelles au-delà duquel un nœud est signalé.', 'effect_if_increased' => 'Un seuil plus grand ne signale que les erreurs graves ; plus petit, beaucoup de nœuds sont signalés.', 'starting_value' => '10'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'vues-vues-materialisees',
        'title' => 'Vues et vues matérialisées en SQL',
        'level' => 'intermediaire',
        'summary' => 'Enregistrer une requête sous un nom avec CREATE VIEW, restreindre l’accès aux données, et stocker un résultat coûteux dans une vue matérialisée à rafraîchir.',
        'principle' => 'Une vue est une requête enregistrée sous un nom, que l’on interroge ensuite comme une table. Elle ne stocke aucune donnée : à chaque lecture, PostgreSQL réexécute la requête sur les tables d’origine, le résultat est donc toujours à jour. Une vue simplifie les requêtes répétées (la jointure entre commandes, clients et produits n’est écrite qu’une fois) et sert à limiter l’accès : on donne à un utilisateur le droit de lire la vue, pas les tables. Une vue simple sur une seule table peut même être modifiée ; WITH CHECK OPTION interdit alors une modification qui ferait sortir la ligne de la vue. Une vue matérialisée, au contraire, stocke son résultat sur le disque, comme une table. Sa lecture est rapide, mais elle n’est pas mise à jour automatiquement : il faut lancer REFRESH MATERIALIZED VIEW, par exemple chaque nuit. C’est le bon outil pour un agrégat coûteux consulté souvent.',
        'when_to_use' => [
            'La même jointure ou le même filtre revient dans de nombreuses requêtes ou dans un outil de tableau de bord.',
            'Vous voulez montrer à certains utilisateurs une partie des lignes ou des colonnes seulement.',
            'Un agrégat lourd est lu des dizaines de fois par jour alors que les données ne changent qu’une fois par jour : une vue matérialisée.',
        ],
        'when_to_avoid' => [
            'Vous empilez des vues qui appellent d’autres vues : les plans deviennent illisibles et les performances difficiles à prévoir.',
            'Les utilisateurs ont besoin de données à jour à la seconde : une vue matérialisée rafraîchie la nuit leur montrerait des chiffres anciens.',
            'Le résultat n’est utilisé qu’une fois : une CTE dans la requête suffit, sans objet permanent à maintenir.',
        ],
        'result_reading' => 'CREATE VIEW et CREATE MATERIALIZED VIEW n’affichent qu’une confirmation (la seconde indique aussi le nombre de lignes stockées, SELECT n). La requête par catégorie sur la vue renvoie une ligne par catégorie commandée, comme une requête écrite directement sur les tables. Le premier UPDATE sur v_clients_lyon affiche UPDATE 1 ; le second doit échouer avec new row violates check option for view « v_clients_lyon », car Alice ne serait plus lyonnaise. Après l’INSERT de la commande 20 (un Shampoing en avril), le premier SELECT sur mv_ca_mensuel ne la montre pas : la ligne Hygiène d’avril compte toujours une seule commande. Après REFRESH, la même ligne doit compter une commande de plus et un chiffre d’affaires augmenté de 5.90. Si REFRESH … CONCURRENTLY échoue, vérifiez que l’index unique sur la vue matérialisée existe bien.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire qu’une vue accélère une requête : elle est réécrite dans la requête qui l’appelle, le coût est le même que sans vue.',
            'Oublier de rafraîchir une vue matérialisée : les tableaux de bord affichent des chiffres figés sans aucun message d’alerte.',
            'Lancer REFRESH sans CONCURRENTLY sur une vue très lue : pendant le calcul, toutes les lectures de la vue sont bloquées.',
            'Utiliser SELECT * dans une vue : les colonnes sont figées à la création, une colonne ajoutée ensuite à la table n’apparaît pas dans la vue.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-manipuler', 'etape-preparer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Boutique de la fiche « Requêtes SQL de base » : clients, produits, commandes.

-- 1. Vue : une requête enregistrée sous un nom, recalculée à chaque lecture.
CREATE VIEW v_ventes_detaillees AS
SELECT co.id_commande, co.date_commande, cl.nom AS client, cl.ville,
       p.nom AS produit, p.categorie, co.quantite, co.montant
FROM commandes AS co
LEFT JOIN clients AS cl ON cl.id_client = co.id_client
JOIN produits AS p ON p.id_produit = co.id_produit;

SELECT categorie, SUM(montant) AS chiffre_affaires
FROM v_ventes_detaillees
GROUP BY categorie
ORDER BY chiffre_affaires DESC;

-- 2. Vue qui restreint l'accès (lignes et colonnes), modifiable sous contrôle.
CREATE VIEW v_clients_lyon AS
SELECT id_client, nom, ville FROM clients WHERE ville = 'Lyon'
WITH CHECK OPTION;
UPDATE v_clients_lyon SET nom = 'Chloé Durand-Roux' WHERE id_client = 3;  -- accepté
UPDATE v_clients_lyon SET ville = 'Paris' WHERE id_client = 1;  -- refusé par CHECK OPTION

-- 3. Vue matérialisée : résultat stocké, lecture rapide, mais il vieillit.
CREATE MATERIALIZED VIEW mv_ca_mensuel AS
SELECT date_trunc('month', date_commande)::date AS mois, categorie,
       COUNT(*) AS nb_commandes, SUM(montant) AS chiffre_affaires
FROM v_ventes_detaillees
GROUP BY 1, 2;
CREATE UNIQUE INDEX ON mv_ca_mensuel (mois, categorie);  -- exigé par CONCURRENTLY

INSERT INTO commandes VALUES (20, 2, 5, '2025-04-20', 1, 5.90);
SELECT * FROM mv_ca_mensuel WHERE mois = '2025-04-01';  -- la commande 20 n'y est pas
REFRESH MATERIALIZED VIEW CONCURRENTLY mv_ca_mensuel;
SELECT * FROM mv_ca_mensuel WHERE mois = '2025-04-01';  -- elle y est maintenant
SQL,
                'explanations' => [
                    ['title' => 'Créer une vue de jointure', 'explanation' => 'CREATE VIEW … AS enregistre la requête, pas son résultat. Le LEFT JOIN vers clients garde la commande 11 passée sans compte ; les alias (client, produit) évitent d’avoir deux colonnes nom. La vue v_ventes_detaillees s’utilise ensuite comme une table.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Interroger la vue', 'explanation' => 'La requête par catégorie n’a plus besoin d’écrire les jointures : PostgreSQL remplace le nom de la vue par sa définition, puis optimise l’ensemble comme une seule requête.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'Restreindre et contrôler', 'explanation' => 'v_clients_lyon ne montre que trois colonnes et les clients lyonnais : on peut donner le droit de la lire sans donner accès à toute la table. Comme elle porte sur une seule table sans agrégat, elle est modifiable. WITH CHECK OPTION refuse toute modification qui ferait sortir la ligne de la vue : changer la ville d’Alice en Paris est interdit, changer un nom est accepté.', 'line_start' => 16, 'line_end' => 21],
                    ['title' => 'Créer une vue matérialisée', 'explanation' => 'CREATE MATERIALIZED VIEW exécute la requête une fois et stocke son résultat : le chiffre d’affaires par mois et par catégorie. date_trunc ramène chaque date au premier jour du mois ; ::date convertit le résultat en date. GROUP BY 1, 2 regroupe sur les deux premières colonnes. L’index unique est obligatoire pour le rafraîchissement concurrent.', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Constater le décalage, puis rafraîchir', 'explanation' => 'La nouvelle commande est bien dans la table, mais la vue matérialisée ne la voit pas : elle montre l’état au moment de sa création. REFRESH MATERIALIZED VIEW recalcule le résultat ; CONCURRENTLY permet aux autres sessions de continuer à lire l’ancienne version pendant le calcul.', 'line_start' => 31, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'WITH CHECK OPTION', 'role' => 'Refuse les INSERT et UPDATE à travers la vue qui produiraient une ligne invisible dans la vue.', 'effect_if_increased' => 'Sans cette option, une ligne peut « disparaître » de la vue après une modification faite à travers elle.', 'starting_value' => 'Activée sur les vues modifiables'],
                    ['name' => 'CONCURRENTLY', 'role' => 'Rafraîchit la vue matérialisée sans bloquer les lectures.', 'effect_if_increased' => 'Plus lent qu’un rafraîchissement simple et exige un index unique, mais les lecteurs ne sont jamais bloqués.', 'starting_value' => 'Pour toute vue lue pendant les heures d’activité'],
                    ['name' => 'Fréquence de REFRESH', 'role' => 'Rythme auquel le résultat stocké est recalculé (tâche planifiée, cron ou pg_cron).', 'effect_if_increased' => 'Rafraîchir plus souvent donne des chiffres plus frais mais charge davantage la base.', 'starting_value' => 'Une fois par nuit pour un tableau de bord'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'procedures-stockees-declencheurs',
        'title' => 'Procédures stockées et déclencheurs en PL/pgSQL',
        'level' => 'avance',
        'summary' => 'Écrire du code qui s’exécute dans PostgreSQL : une fonction PL/pgSQL appelée dans un SELECT, un déclencheur (trigger) qui réagit à chaque insertion, une procédure lancée avec CALL.',
        'principle' => 'PL/pgSQL est le langage procédural de PostgreSQL : il ajoute au SQL des variables, des conditions (IF), des boucles et la gestion d’erreurs. Une fonction reçoit des paramètres, renvoie une valeur et s’utilise dans une requête, comme SUM ou ROUND. Une procédure ne renvoie rien : on l’appelle avec CALL pour réaliser une action complète, et elle peut valider (COMMIT) elle-même son travail en plusieurs étapes. Un déclencheur (trigger) associe une fonction à un événement sur une table (INSERT, UPDATE, DELETE), avant ou après chaque ligne : la base l’exécute automatiquement, quelle que soit l’application qui a écrit. Dans une fonction de déclencheur, NEW désigne la ligne en cours d’insertion ; la modifier avant l’insertion (BEFORE) change ce qui sera enregistré. Ces outils garantissent des règles au plus près des données, mais cachent aussi de la logique : une insertion qui déclenche trois mises à jour surprend celui qui ne connaît pas le déclencheur.',
        'when_to_use' => [
            'Une règle doit être respectée quelle que soit l’application qui écrit : calcul d’un montant, journal des modifications (audit), mise à jour d’un stock.',
            'Un traitement manipule beaucoup de lignes : le faire dans la base évite des allers-retours de données sur le réseau.',
            'Une opération de maintenance régulière (réapprovisionnement, purge, archivage) doit être lancée d’une seule commande.',
        ],
        'when_to_avoid' => [
            'La logique change souvent ou doit être testée finement : elle est plus simple à versionner et à tester dans le code de l’application.',
            'Des déclencheurs en cascade (un déclencheur qui modifie une table qui a elle-même un déclencheur) : le comportement devient difficile à suivre et à déboguer.',
            'Un calcul analytique (modèle, statistique avancée) : Python ou R sont mieux outillés que PL/pgSQL.',
        ],
        'result_reading' => 'Chaque CREATE FUNCTION, CREATE TRIGGER et CREATE PROCEDURE affiche une simple confirmation. Le SELECT qui utilise total_client renvoie une ligne par client, triée du plus gros total au plus petit ; un client sans commande (Emma Leroy dans les données d’origine, si vous n’avez pas exécuté la fiche sur les transactions) doit apparaître avec 0, grâce à COALESCE, et non avec une case vide. L’INSERT de la commande 21 affiche INSERT 0 1 : relisez-la avec SELECT montant FROM commandes WHERE id_commande = 21, vous devez lire 13.50 (3 fois 4.50) et non le 0 fourni, et le stock du produit 1 doit avoir baissé de 3. Si le stock devient négatif, l’insertion échoue avec l’erreur du CHECK de stocks, et la commande n’est pas enregistrée. CALL reapprovisionner(10, 50) affiche une ligne NOTICE avec le nombre de produits réapprovisionnés (ceux dont le stock était sous 10, dont le Shampoing), puis CALL.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier RETURN NEW dans un déclencheur BEFORE : si la fonction renvoie NULL, la ligne n’est pas insérée, sans aucune erreur.',
            'Écrire un déclencheur AFTER qui modifie NEW : à ce moment la ligne est déjà enregistrée, la modification est ignorée. Utilisez BEFORE pour changer la ligne.',
            'Appeler une procédure qui fait COMMIT depuis une transaction ouverte (BEGIN … CALL) : PostgreSQL refuse avec invalid transaction termination.',
            'Coller des valeurs dans du SQL dynamique (EXECUTE ’… ’ || variable) : c’est une injection SQL possible. Utilisez EXECUTE … USING ou format() avec %I et %L.',
            'Déclarer STABLE ou IMMUTABLE une fonction qui modifie des données : l’optimiseur peut alors l’appeler moins de fois que prévu.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-industrialiser', 'etape-deployer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL', 'PL/pgSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Boutique (fiche « Requêtes SQL de base ») et table stocks (fiche sur les transactions).
-- 1. Fonction : renvoie une valeur, utilisable dans un SELECT.
CREATE OR REPLACE FUNCTION total_client(p_id_client INTEGER) RETURNS NUMERIC
LANGUAGE plpgsql STABLE AS $$
BEGIN
    RETURN (SELECT COALESCE(SUM(montant), 0) FROM commandes WHERE id_client = p_id_client);
END;
$$;
SELECT nom, total_client(id_client) AS total FROM clients ORDER BY total DESC;

-- 2. Déclencheur : avant chaque insertion, calculer le montant et sortir le produit du stock.
CREATE OR REPLACE FUNCTION avant_insertion_commande() RETURNS TRIGGER
LANGUAGE plpgsql AS $$
DECLARE
    v_prix NUMERIC;
BEGIN
    SELECT prix INTO STRICT v_prix FROM produits WHERE id_produit = NEW.id_produit;
    NEW.montant := v_prix * NEW.quantite;
    UPDATE stocks SET quantite = quantite - NEW.quantite WHERE id_produit = NEW.id_produit;
    IF NOT FOUND THEN
        RAISE EXCEPTION 'Produit % absent de la table stocks', NEW.id_produit;
    END IF;
    RETURN NEW;
END;
$$;
CREATE TRIGGER trg_commande_avant_insertion
BEFORE INSERT ON commandes
FOR EACH ROW EXECUTE FUNCTION avant_insertion_commande();
-- Le montant fourni (0) est remplacé par 3 x 4.50 ; le stock du produit 1 baisse de 3.
INSERT INTO commandes VALUES (21, 1, 1, '2025-04-22', 3, 0);

-- 3. Procédure : une action complète, lancée avec CALL, qui valide elle-même son travail.
CREATE OR REPLACE PROCEDURE reapprovisionner(p_seuil INTEGER, p_ajout INTEGER)
LANGUAGE plpgsql AS $$
DECLARE
    v_nb INTEGER;
BEGIN
    UPDATE stocks SET quantite = quantite + p_ajout WHERE quantite < p_seuil;
    GET DIAGNOSTICS v_nb = ROW_COUNT;
    RAISE NOTICE '% produit(s) réapprovisionné(s)', v_nb;
    COMMIT;
END;
$$;
CALL reapprovisionner(10, 50);
SQL,
                'explanations' => [
                    ['title' => 'Une fonction PL/pgSQL', 'explanation' => 'CREATE OR REPLACE FUNCTION crée la fonction ou remplace une version précédente. RETURNS NUMERIC annonce le type renvoyé. Le corps est écrit entre deux $$, ce qui évite d’avoir à doubler les apostrophes à l’intérieur. STABLE indique que la fonction ne modifie rien et renvoie le même résultat pendant une requête. COALESCE renvoie 0 pour un client sans commande.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Utiliser la fonction', 'explanation' => 'total_client s’appelle dans le SELECT comme une fonction intégrée, une fois par client. Sur une grande table, une jointure avec GROUP BY serait plus rapide ; la fonction a l’avantage d’écrire la règle de calcul une seule fois.', 'line_start' => 9, 'line_end' => 9],
                    ['title' => 'La fonction de déclencheur', 'explanation' => 'Une fonction de déclencheur renvoie le type TRIGGER et n’a pas de paramètre. DECLARE déclare la variable v_prix. SELECT … INTO STRICT range le prix dans la variable et lève une erreur si le produit n’existe pas. NEW.montant := … remplace le montant de la ligne en cours d’insertion. Après l’UPDATE, FOUND vaut faux si aucune ligne de stocks n’a été modifiée : RAISE EXCEPTION annule alors l’insertion avec un message clair. RETURN NEW renvoie la ligne modifiée, qui sera enregistrée.', 'line_start' => 11, 'line_end' => 25],
                    ['title' => 'Attacher le déclencheur et le tester', 'explanation' => 'CREATE TRIGGER relie la fonction à la table : BEFORE INSERT pour pouvoir modifier la ligne, FOR EACH ROW pour l’exécuter une fois par ligne insérée. L’INSERT de test fournit volontairement un montant de 0 : c’est le déclencheur qui calcule la bonne valeur. Si le stock passe sous zéro, le CHECK de stocks fait échouer toute l’insertion.', 'line_start' => 26, 'line_end' => 30],
                    ['title' => 'Une procédure avec COMMIT', 'explanation' => 'Une procédure se crée avec CREATE PROCEDURE et s’appelle avec CALL. Elle augmente le stock des produits sous le seuil. GET DIAGNOSTICS récupère le nombre de lignes modifiées par la dernière instruction ; RAISE NOTICE l’affiche sans interrompre le traitement (% est remplacé par la valeur). Contrairement à une fonction, une procédure peut faire COMMIT, à condition d’être appelée hors d’un bloc BEGIN.', 'line_start' => 32, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'BEFORE / AFTER', 'role' => 'Moment d’exécution du déclencheur par rapport à l’écriture de la ligne.', 'effect_if_increased' => 'BEFORE peut modifier ou annuler la ligne ; AFTER voit la ligne enregistrée et convient aux journaux d’audit.', 'starting_value' => 'BEFORE pour calculer une colonne'],
                    ['name' => 'FOR EACH ROW / FOR EACH STATEMENT', 'role' => 'Exécuter le déclencheur pour chaque ligne ou une seule fois par instruction.', 'effect_if_increased' => 'FOR EACH ROW sur un INSERT de 100 000 lignes appelle la fonction 100 000 fois.', 'starting_value' => 'FOR EACH ROW'],
                    ['name' => 'STABLE / IMMUTABLE / VOLATILE', 'role' => 'Promesse faite à l’optimiseur sur le comportement de la fonction.', 'effect_if_increased' => 'IMMUTABLE (même résultat pour toujours) autorise l’usage dans un index ; VOLATILE (défaut) interdit toute optimisation.', 'starting_value' => 'STABLE pour une fonction qui lit des tables'],
                    ['name' => 'p_seuil, p_ajout', 'role' => 'Paramètres de la procédure : stock minimum et quantité ajoutée.', 'effect_if_increased' => 'Un seuil plus haut réapprovisionne plus de produits.', 'starting_value' => '10 et 50'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'droits-securite-injection-sql',
        'title' => 'Droits et sécurité : utilisateurs, rôles, GRANT et injection SQL',
        'level' => 'intermediaire',
        'summary' => 'Créer des rôles et des utilisateurs, donner le minimum de droits avec GRANT et REVOKE, puis comprendre et éviter l’injection SQL grâce aux requêtes paramétrées.',
        'principle' => 'Dans PostgreSQL, utilisateurs et groupes sont tous des rôles ; un rôle avec LOGIN peut se connecter. Les droits (SELECT, INSERT, UPDATE, DELETE, CONNECT, USAGE…) s’accordent avec GRANT et se retirent avec REVOKE, sur une base, un schéma, une table, voire certaines colonnes. La bonne pratique est le principe du moindre privilège : on donne les droits à un rôle de groupe (lecture_boutique), puis on rend les utilisateurs membres de ce groupe ; chacun n’a que ce dont il a besoin, et une application web ne se connecte jamais en superutilisateur. L’injection SQL est l’attaque la plus connue contre les bases : si un programme colle un texte saisi par un visiteur dans une requête, ce texte peut modifier la requête elle-même (ajouter OR ’1’=’1’ pour tout afficher, voire supprimer des données). La parade est la requête paramétrée : la requête et les valeurs sont envoyées séparément, et la base ne traite jamais une valeur comme du code. Les droits limités réduisent les dégâts si une faille subsiste.',
        'when_to_use' => [
            'Plusieurs personnes ou applications accèdent à la même base avec des besoins différents (lecture pour les analystes, écriture pour l’application).',
            'Des données personnelles (noms, adresses) doivent rester invisibles pour une partie des utilisateurs.',
            'Un programme construit des requêtes à partir de saisies d’utilisateurs (formulaire de recherche, API).',
        ],
        'when_to_avoid' => [
            'Ne comptez pas sur les droits SQL seuls pour masquer des données dans un export déjà sorti de la base : une fois le fichier copié, la base ne le protège plus.',
            'N’échappez pas les apostrophes à la main pour vous protéger de l’injection : c’est fragile, utilisez les paramètres du pilote.',
            'Ne donnez pas un rôle par personne avec des droits sur chaque table : la gestion devient ingérable, passez par des rôles de groupe.',
        ],
        'result_reading' => 'Les instructions CREATE ROLE, GRANT, REVOKE et ALTER DEFAULT PRIVILEGES n’affichent qu’une confirmation. Après SET ROLE analyste, la requête qui compte les clients par ville doit fonctionner, alors que SELECT nom FROM clients doit échouer avec permission denied for table clients (le droit ne porte que sur certaines colonnes), et le DELETE avec permission denied for table commandes. La dernière requête liste une ligne par couple rôle et droit sur la table commandes : lecture_boutique avec SELECT, appli_web avec INSERT, et le propriétaire avec tous les droits. En Python, la première ligne affichée montre la requête fabriquée, où l’on voit la condition OR ’1’=’1’ ajoutée par la saisie ; la version vulnérable renvoie alors tous les clients de la table, et la version paramétrée aucun, puisqu’aucune ville ne porte ce nom étrange. La dernière ligne affiche une liste de couples (ville, nombre de clients).',
        'report_sentence' => null,
        'common_errors' => [
            'Connecter l’application avec le compte postgres : la moindre faille donne alors tous les droits, y compris celui de supprimer la base.',
            'Construire une requête avec un f-string, + ou format() à partir d’une saisie : c’est la porte ouverte à l’injection. Passez les valeurs en paramètres (%s, ?).',
            'Vouloir passer un nom de table ou de colonne en paramètre : c’est impossible, les paramètres ne remplacent que des valeurs. Contrôlez le nom avec une liste blanche et sql.Identifier.',
            'Oublier ALTER DEFAULT PRIVILEGES : les tables créées après le GRANT ne sont pas lisibles par le rôle de lecture.',
            'Écrire un mot de passe en clair dans le code publié sur Git : utilisez une variable d’environnement ou le fichier .pgpass.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'domaine-ethique', 'objectif-stocker-requeter', 'etape-deployer', 'outil-sql', 'outil-postgresql', 'outil-psycopg'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- À exécuter en superutilisateur (postgres) sur la base boutique.
-- 1. Un rôle de groupe porte les droits ; NOLOGIN : on ne se connecte pas avec lui.
CREATE ROLE lecture_boutique NOLOGIN;
GRANT CONNECT ON DATABASE boutique TO lecture_boutique;
GRANT USAGE ON SCHEMA public TO lecture_boutique;
GRANT SELECT ON produits, commandes TO lecture_boutique;
GRANT SELECT (id_client, ville, date_inscription) ON clients TO lecture_boutique;  -- sans le nom

-- 2. Des utilisateurs (LOGIN) qui héritent des droits du groupe.
CREATE ROLE analyste LOGIN PASSWORD 'a-changer-1';
GRANT lecture_boutique TO analyste;
CREATE ROLE appli_web LOGIN PASSWORD 'a-changer-2';
GRANT lecture_boutique TO appli_web;
GRANT INSERT ON commandes TO appli_web;

-- 3. Retirer les droits trop larges et prévoir les tables futures.
REVOKE ALL ON DATABASE boutique FROM PUBLIC;
REVOKE CREATE ON SCHEMA public FROM PUBLIC;  -- déjà le cas depuis PostgreSQL 15
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT SELECT ON TABLES TO lecture_boutique;

-- 4. Vérifier en prenant l'identité de l'analyste.
SET ROLE analyste;
SELECT ville, COUNT(*) AS nb_clients FROM clients GROUP BY ville;  -- autorisé
SELECT nom FROM clients;                                          -- refusé
DELETE FROM commandes WHERE id_commande = 1;                       -- refusé
RESET ROLE;

-- 5. Qui a quels droits sur la table commandes ?
SELECT grantee, privilege_type
FROM information_schema.role_table_grants
WHERE table_name = 'commandes'
ORDER BY grantee, privilege_type;
SQL,
                'explanations' => [
                    ['title' => 'Un rôle de groupe', 'explanation' => 'lecture_boutique ne peut pas se connecter (NOLOGIN) : il sert de paquet de droits. Pour lire une table, il faut trois niveaux de droits : CONNECT sur la base, USAGE sur le schéma, SELECT sur la table. Le GRANT sur des colonnes de clients cache le nom des clients, une donnée personnelle.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Des utilisateurs membres du groupe', 'explanation' => 'Un rôle avec LOGIN et un mot de passe est un utilisateur. GRANT lecture_boutique TO analyste le rend membre du groupe : il hérite de ses droits. L’application web reçoit en plus le droit d’insérer des commandes, et rien d’autre : ni UPDATE, ni DELETE.', 'line_start' => 9, 'line_end' => 14],
                    ['title' => 'Fermer les accès par défaut', 'explanation' => 'PUBLIC désigne tous les rôles. Le premier REVOKE empêche un rôle quelconque de se connecter à la base ; le second l’empêche de créer des tables dans le schéma public. ALTER DEFAULT PRIVILEGES donne automatiquement le droit de lecture sur les futures tables créées par le rôle qui exécute cette commande.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Tester les droits', 'explanation' => 'SET ROLE permet au superutilisateur d’agir avec les droits d’analyste, sans se reconnecter. Le comptage par ville n’utilise que des colonnes autorisées. La lecture du nom et la suppression doivent échouer. RESET ROLE revient au rôle d’origine.', 'line_start' => 21, 'line_end' => 26],
                    ['title' => 'Auditer les droits', 'explanation' => 'La vue information_schema.role_table_grants liste les droits accordés sur chaque table. La consulter régulièrement permet de repérer un droit oublié ou trop large.', 'line_start' => 28, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'LOGIN / NOLOGIN', 'role' => 'Autorise ou non le rôle à ouvrir une connexion.', 'effect_if_increased' => 'Un rôle de groupe en NOLOGIN ne peut pas être utilisé directement, ce qui limite les risques.', 'starting_value' => 'NOLOGIN pour les groupes, LOGIN pour les personnes et applications'],
                    ['name' => 'Privilège (SELECT, INSERT…)', 'role' => 'Action autorisée par le GRANT.', 'effect_if_increased' => 'ALL PRIVILEGES donne tout : à réserver au propriétaire.', 'starting_value' => 'SELECT seul pour l’analyse'],
                    ['name' => 'Liste de colonnes du GRANT', 'role' => 'Limite le droit à certaines colonnes de la table.', 'effect_if_increased' => 'Moins de colonnes protège mieux, mais SELECT * devient interdit à ce rôle.', 'starting_value' => 'Toutes sauf les données personnelles'],
                ],
            ],
            [
                'slug' => 'python-psycopg',
                'language' => 'python',
                'libraries' => ['psycopg'],
                'target_versions' => ['Python 3.12', 'psycopg 3.2', 'PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'PY'
import os

import psycopg
from psycopg import sql

# Rôle aux droits limités ; mot de passe lu dans une variable d'environnement.
conn = psycopg.connect(
    dbname="boutique", user="appli_web", host="localhost",
    password=os.environ["MDP_APPLI_WEB"],
)

# Texte tapé dans un formulaire de recherche par un visiteur malveillant.
saisie = "Lyon' OR '1'='1"

# 1. VULNÉRABLE : la saisie est collée dans le texte de la requête.
requete_dangereuse = f"SELECT id_client, ville FROM clients WHERE ville = '{saisie}'"
print(requete_dangereuse)
lignes = conn.execute(requete_dangereuse).fetchall()
print("Version vulnérable :", len(lignes), "ligne(s)")

# 2. CORRECT : requête paramétrée, la valeur voyage à part et n'est jamais du code.
lignes = conn.execute("SELECT id_client, ville FROM clients WHERE ville = %s", (saisie,)).fetchall()
print("Version paramétrée :", len(lignes), "ligne(s)")

# 3. Un nom de colonne ne peut pas être un paramètre : liste blanche et sql.Identifier.
colonnes_autorisees = {"ville", "date_inscription"}
colonne = "ville"
if colonne not in colonnes_autorisees:
    raise ValueError("Colonne non autorisée : " + colonne)
requete = sql.SQL("SELECT {col}, COUNT(*) FROM clients GROUP BY {col}").format(
    col=sql.Identifier(colonne)
)
print(conn.execute(requete).fetchall())
conn.close()
PY,
                'explanations' => [
                    ['title' => 'Se connecter avec le bon rôle', 'explanation' => 'Le programme utilise le rôle appli_web créé dans la variante SQL, qui ne peut que lire et insérer des commandes. Le mot de passe n’est pas écrit dans le code : os.environ le lit dans une variable d’environnement définie sur le serveur.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'La saisie piégée', 'explanation' => 'L’apostrophe après Lyon ferme la chaîne de caractères dans la requête, et la suite ajoute la condition OR ’1’=’1’, toujours vraie. Le visiteur n’a eu besoin d’aucun accès à la base, seulement d’un champ de formulaire.', 'line_start' => 12, 'line_end' => 13],
                    ['title' => 'La requête vulnérable', 'explanation' => 'Le f-string colle la saisie dans le texte SQL. print montre la requête obtenue : WHERE ville = ’Lyon’ OR ’1’=’1’. La condition est vraie pour chaque ligne, et la requête renvoie toute la table au lieu des seuls Lyonnais. Avec un rôle plus puissant, d’autres saisies pourraient modifier ou supprimer des données.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'La requête paramétrée', 'explanation' => 'Le %s marque l’emplacement d’une valeur ; la saisie est passée à part, dans un tuple. PostgreSQL la traite comme une simple chaîne à comparer : il cherche une ville qui s’appelle exactement « Lyon’ OR ’1’=’1 » et n’en trouve aucune. Attention : ce %s n’est pas l’opérateur % de Python, n’écrivez jamais requete % valeurs.', 'line_start' => 21, 'line_end' => 23],
                    ['title' => 'Noms de colonnes dynamiques', 'explanation' => 'Les paramètres ne remplacent que des valeurs, pas des noms de tables ou de colonnes. On vérifie d’abord le nom choisi contre une liste blanche, puis sql.Identifier l’entoure de guillemets doubles et l’échappe correctement. sql.SQL(…).format assemble la requête sans concaténation de texte.', 'line_start' => 25, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => '%s (paramètre psycopg)', 'role' => 'Emplacement d’une valeur transmise séparément de la requête.', 'effect_if_increased' => 'Plusieurs %s se remplissent dans l’ordre du tuple ; %(nom)s utilise un dictionnaire.', 'starting_value' => 'Un %s par valeur saisie'],
                    ['name' => 'colonnes_autorisees', 'role' => 'Liste blanche des noms de colonnes acceptés.', 'effect_if_increased' => 'Chaque nom ajouté élargit ce que l’utilisateur peut demander ; ne mettez que les colonnes prévues.', 'starting_value' => '{"ville", "date_inscription"}'],
                    ['name' => 'user', 'role' => 'Rôle PostgreSQL utilisé par l’application.', 'effect_if_increased' => 'Un rôle plus puissant augmente les dégâts possibles en cas de faille.', 'starting_value' => 'Un rôle dédié à l’application, aux droits minimaux'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'bases-distribuees-partitionnement',
        'title' => 'Bases distribuées : partitionnement, réplication et théorème CAP',
        'level' => 'avance',
        'summary' => 'Découper une grande table en partitions avec PostgreSQL, comprendre la réplication et le sharding, et le compromis du théorème CAP entre cohérence et disponibilité.',
        'principle' => 'Quand une table devient très grande, on la découpe. Le partitionnement découpe une table en tables plus petites (partitions) sur le même serveur, selon une règle : par intervalle de dates (RANGE), par liste de valeurs (LIST) ou par hachage d’un identifiant (HASH). Les requêtes qui filtrent sur la colonne de partitionnement ne lisent que les partitions utiles (élagage, partition pruning), et l’on supprime une année entière en détachant sa partition. Le sharding pousse l’idée plus loin : les partitions sont réparties sur plusieurs serveurs (avec Citus pour PostgreSQL, ou nativement dans MongoDB et Cassandra). La réplication, elle, copie toute la base sur d’autres serveurs : un serveur principal reçoit les écritures et les transmet à des secondaires, qui servent les lectures et prennent le relais en cas de panne. Le théorème CAP rappelle qu’en cas de coupure réseau entre serveurs (P, tolérance au partitionnement du réseau), un système distribué doit choisir entre cohérence (C, tout le monde lit la dernière valeur) et disponibilité (A, chaque requête reçoit une réponse).',
        'when_to_use' => [
            'Une table d’événements ou de commandes grossit de plusieurs millions de lignes par mois et les requêtes portent surtout sur la période récente.',
            'Vous devez supprimer régulièrement les données anciennes (conservation limitée) sans lancer de gros DELETE.',
            'Le service doit rester disponible en cas de panne d’un serveur, ou les lectures doivent être réparties sur plusieurs machines (réplication).',
        ],
        'when_to_avoid' => [
            'La table fait quelques millions de lignes seulement : de bons index suffisent, le partitionnement ajoute de la complexité sans gain.',
            'Les requêtes ne filtrent presque jamais sur la colonne de partitionnement : chaque requête lit alors toutes les partitions.',
            'Vous pensez qu’une base distribuée résoudra un problème de requêtes mal écrites : commencez par lire les plans d’exécution.',
        ],
        'result_reading' => 'Les CREATE TABLE … PARTITION OF n’affichent qu’une confirmation, et l’INSERT indique le nombre de lignes copiées (INSERT 0 suivi du nombre de lignes de commandes_volume). Dans le plan de la requête sur mars 2024, vous devez voir commandes_2024 seulement, et ni commandes_2023 ni commandes_defaut : c’est l’élagage. Si les trois partitions apparaissent, la condition ne porte pas directement sur date_commande. La requête de comptage renvoie une ligne par partition, avec à peu près la moitié des lignes dans 2023 et l’autre moitié dans 2024, puisque les dates de la table d’exercice couvrent deux ans ; la partition par défaut ne doit apparaître que si des dates sortent de ces deux années. Après DETACH, commandes_2023 existe toujours comme table ordinaire, mais une requête sur commandes_part ne la voit plus. La requête sur pg_stat_replication renvoie une ligne par serveur secondaire connecté, avec son état (streaming) et son retard (replay_lag) ; sur un serveur sans réplication, elle ne renvoie aucune ligne.',
        'report_sentence' => null,
        'common_errors' => [
            'Choisir une clé primaire sans la colonne de partitionnement : PostgreSQL refuse, car l’unicité ne peut être vérifiée que dans chaque partition.',
            'Oublier de créer la partition de l’année suivante : sans partition par défaut, les insertions du 1er janvier échouent. Automatisez la création (pg_partman ou tâche planifiée).',
            'Créer des milliers de partitions minuscules : la planification de chaque requête ralentit. Visez des partitions de plusieurs millions de lignes.',
            'Lire sur un serveur secondaire juste après une écriture sur le principal : la réplication asynchrone a un petit retard, la valeur lue peut être ancienne.',
            'Résumer CAP à « choisir deux propriétés sur trois » : la coupure réseau n’est pas un choix, elle arrive ; le vrai choix se fait entre C et A pendant la coupure.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'domaine-big-data', 'objectif-stocker-requeter', 'etape-deployer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- Partitionnement déclaratif : une table parente découpée en partitions par année.
CREATE TABLE commandes_part (
    id_commande   BIGINT NOT NULL,
    id_client     INTEGER,
    date_commande DATE NOT NULL,
    montant       NUMERIC(8, 2) NOT NULL,
    PRIMARY KEY (id_commande, date_commande)  -- doit contenir la colonne de partitionnement
) PARTITION BY RANGE (date_commande);

CREATE TABLE commandes_2023 PARTITION OF commandes_part
    FOR VALUES FROM ('2023-01-01') TO ('2024-01-01');
CREATE TABLE commandes_2024 PARTITION OF commandes_part
    FOR VALUES FROM ('2024-01-01') TO ('2025-01-01');
CREATE TABLE commandes_defaut PARTITION OF commandes_part DEFAULT;
CREATE INDEX ON commandes_part (id_client);  -- créé automatiquement sur chaque partition

-- Chargement depuis la table d'exercice de la fiche « Optimiser une requête SQL ».
INSERT INTO commandes_part
SELECT id_commande, id_client, date_commande, montant FROM commandes_volume;
ANALYZE commandes_part;

-- Élagage des partitions : seule commandes_2024 doit apparaître dans le plan.
EXPLAIN SELECT SUM(montant) FROM commandes_part
WHERE date_commande >= DATE '2024-03-01' AND date_commande < DATE '2024-04-01';

-- Nombre de lignes rangées dans chaque partition.
SELECT tableoid::regclass AS partition, COUNT(*) AS nb_lignes
FROM commandes_part GROUP BY 1 ORDER BY 1;

-- Archiver une année : détacher la partition est immédiat, contrairement à un DELETE.
ALTER TABLE commandes_part DETACH PARTITION commandes_2023;

-- Partitionnement par hachage : répartir les clients en 4 parts de taille voisine.
CREATE TABLE clients_hash (id_client INTEGER PRIMARY KEY, ville TEXT) PARTITION BY HASH (id_client);
CREATE TABLE clients_h0 PARTITION OF clients_hash FOR VALUES WITH (MODULUS 4, REMAINDER 0);
CREATE TABLE clients_h1 PARTITION OF clients_hash FOR VALUES WITH (MODULUS 4, REMAINDER 1);
CREATE TABLE clients_h2 PARTITION OF clients_hash FOR VALUES WITH (MODULUS 4, REMAINDER 2);
CREATE TABLE clients_h3 PARTITION OF clients_hash FOR VALUES WITH (MODULUS 4, REMAINDER 3);

-- Réplication, sur le serveur principal : les serveurs secondaires connectés et leur retard.
SELECT client_addr, state, sync_state, replay_lag FROM pg_stat_replication;
SQL,
                'explanations' => [
                    ['title' => 'La table parente', 'explanation' => 'PARTITION BY RANGE (date_commande) déclare une table parente qui ne stocke rien elle-même : chaque ligne sera rangée dans la partition dont l’intervalle contient sa date. La clé primaire doit inclure date_commande, car chaque partition ne vérifie l’unicité que chez elle.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Les partitions', 'explanation' => 'Chaque partition est une vraie table, avec un intervalle FROM … TO dont la borne de fin est exclue : le 1er janvier 2024 va dans commandes_2024. La partition DEFAULT reçoit les dates hors de tous les intervalles, ce qui évite un échec d’insertion. Un index créé sur la table parente est créé sur chaque partition.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Charger les données', 'explanation' => 'L’INSERT vise la table parente : PostgreSQL envoie chaque ligne vers la bonne partition, sans que le programme ait à s’en soucier. ANALYZE collecte les statistiques de chaque partition.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Vérifier l’élagage et la répartition', 'explanation' => 'EXPLAIN montre quelles partitions seront lues : avec une condition sur date_commande, l’optimiseur écarte celles dont l’intervalle ne peut pas contenir de ligne. tableoid est une colonne cachée qui indique la table physique de chaque ligne ; ::regclass l’affiche sous forme de nom.', 'line_start' => 22, 'line_end' => 28],
                    ['title' => 'Archiver une partition', 'explanation' => 'DETACH PARTITION retire la partition de la table parente sans toucher à ses données : elle devient une table indépendante, que l’on peut sauvegarder puis supprimer. Un DELETE de la même année réécrirait des centaines de milliers de lignes et laisserait de l’espace à nettoyer.', 'line_start' => 30, 'line_end' => 31],
                    ['title' => 'Partitionner par hachage', 'explanation' => 'PARTITION BY HASH répartit les lignes selon le reste de la division du hachage de id_client par MODULUS. Quatre partitions avec les restes 0 à 3 couvrent tous les cas et reçoivent à peu près le même nombre de clients. C’est le principe du sharding, où chaque partie irait sur un serveur différent.', 'line_start' => 33, 'line_end' => 38],
                    ['title' => 'Surveiller la réplication', 'explanation' => 'Sur le serveur principal, la vue pg_stat_replication liste les serveurs secondaires connectés : adresse, état, mode synchrone ou asynchrone, et retard d’application des modifications. La réplication elle-même se configure dans les fichiers du serveur (postgresql.conf, pg_hba.conf) et avec l’outil pg_basebackup, pas en SQL.', 'line_start' => 40, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'PARTITION BY RANGE / LIST / HASH', 'role' => 'Règle de répartition des lignes entre partitions.', 'effect_if_increased' => 'RANGE convient aux dates, LIST aux catégories (pays, région), HASH à une répartition équilibrée sans ordre.', 'starting_value' => 'RANGE sur la date'],
                    ['name' => 'Taille des intervalles', 'role' => 'Durée couverte par chaque partition (année, mois, semaine).', 'effect_if_increased' => 'Des intervalles plus longs donnent moins de partitions, plus grosses ; plus courts, l’élagage est plus fin mais la planification plus lente.', 'starting_value' => 'Un mois ou une année selon le volume'],
                    ['name' => 'MODULUS', 'role' => 'Nombre de parts pour un partitionnement par hachage.', 'effect_if_increased' => 'Plus de parts répartissent la charge sur plus de tables ou de serveurs, mais changer ce nombre plus tard oblige à redistribuer les données.', 'starting_value' => '4'],
                    ['name' => 'sync_state (réplication)', 'role' => 'Mode de réplication : async (le principal n’attend pas le secondaire) ou sync (il attend sa confirmation).', 'effect_if_increased' => 'Le mode synchrone garantit qu’aucune transaction validée n’est perdue, mais ralentit chaque COMMIT.', 'starting_value' => 'async'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nosql-documents-cle-valeur',
        'title' => 'NoSQL en pratique : documents (MongoDB), clé-valeur (Redis), colonnes et graphes',
        'level' => 'intermediaire',
        'summary' => 'Découvrir les quatre familles NoSQL et pratiquer les deux plus courantes : documents JSON avec MongoDB (pymongo, mongolite) et clé-valeur en mémoire avec Redis.',
        'principle' => 'NoSQL (« not only SQL ») désigne les bases qui ne rangent pas les données en tables reliées. On en distingue quatre familles. Les bases orientées documents (MongoDB) stockent des documents JSON : une commande contient directement son client et la liste de ses produits, sans jointure, et deux documents n’ont pas forcément les mêmes champs. Les bases clé-valeur (Redis) associent une valeur à une clé, comme un dictionnaire géant gardé en mémoire : très rapides, elles servent au cache, aux sessions, aux compteurs et aux classements. Les bases orientées colonnes larges (Cassandra, HBase) répartissent d’énormes volumes d’écritures sur de nombreux serveurs, avec des tables pensées pour une requête donnée. Les bases orientées graphes (Neo4j) stockent des nœuds et des relations, et s’interrogent avec un langage de motifs comme Cypher, par exemple MATCH (c:Client)-[:A_ACHETE]->(p:Produit) RETURN p, pour les recommandations ou les réseaux. La règle de modélisation change : en NoSQL, on organise les données selon les requêtes à servir, pas selon les entités.',
        'when_to_use' => [
            'Les données ont une forme variable ou imbriquée (fiches produits aux attributs différents, journaux JSON d’une API) : base documents.',
            'Il faut répondre en une milliseconde à des lectures très fréquentes (cache, session, compteur de visites, classement) : Redis.',
            'Les questions portent sur des chemins entre éléments (amis d’amis, produits achetés ensemble) : base graphe.',
        ],
        'when_to_avoid' => [
            'Les données sont naturellement tabulaires et reliées, avec de nombreuses jointures et des transactions entre tables : une base relationnelle reste plus simple et plus sûre.',
            'Vous voulez Redis comme stockage principal sans configurer la persistance : par défaut, une partie des données peut être perdue en cas d’arrêt brutal.',
            'Vous choisissez NoSQL « pour l’échelle » alors que la base tient sur un seul serveur : PostgreSQL gère aussi du JSON (type jsonb).',
        ],
        'result_reading' => 'Avec pymongo, la recherche des commandes lyonnaises affiche deux dictionnaires (commandes 1 et 3) réduits à _id et date. Le pipeline d’agrégation affiche une ligne par catégorie, triée du plus gros chiffre d’affaires au plus petit, sous la forme {’_id’: ’Hygiène’, ’quantite’: …, ’ca’: …} ; la catégorie Hygiène doit cumuler les deux lignes de Savon. Les montants peuvent montrer de petites décimales parasites (par exemple 18.000000000000004), car les prix sont des nombres flottants. Avec Redis, la première ligne affiche la valeur de la session et un temps restant juste sous 1800 secondes, la deuxième la valeur 6 pour le compteur (1 puis 5 de plus), la troisième le panier avec 3 savons, et la dernière une liste de trois couples (produit, score) où le Savon arrive en tête avec 9. Toutes les valeurs reviennent sous forme de texte, y compris les nombres du panier. En R, find renvoie un data.frame de quatre commandes lyonnaises triées par montant décroissant, aggregate un data.frame d’une ligne par catégorie, et count un seul nombre. Si la connexion échoue (connection refused, ServerSelectionTimeoutError), le serveur MongoDB ou Redis n’est pas démarré.',
        'report_sentence' => null,
        'common_errors' => [
            'Recopier le modèle relationnel dans MongoDB (une collection par table, puis des jointures avec $lookup partout) : on perd l’intérêt des documents. Imbriquez ce qui est lu ensemble.',
            'Imbriquer sans limite : un document qui grossit à chaque événement (toutes les commandes d’un client depuis dix ans) finit par dépasser la taille maximale de 16 Mo.',
            'Oublier les index dans MongoDB : sans index, chaque find parcourt toute la collection, comme un Seq Scan.',
            'Utiliser la commande KEYS * sur un Redis en production : elle parcourt toutes les clés et bloque le serveur. Utilisez SCAN.',
            'Ne pas donner de durée de vie (ex, expire) aux clés de cache et de session : la mémoire de Redis se remplit jusqu’à l’éviction ou à l’erreur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'domaine-big-data', 'objectif-stocker-requeter', 'etape-charger', 'outil-mongodb', 'outil-redis'],
        'variants' => [
            [
                'slug' => 'python-pymongo',
                'language' => 'python',
                'libraries' => ['pymongo'],
                'target_versions' => ['Python 3.12', 'pymongo 4.10', 'MongoDB 7.0'],
                'executed' => false,
                'code' => <<<'PY'
from pymongo import ASCENDING, MongoClient

client = MongoClient("mongodb://localhost:27017")
commandes = client["boutique"]["commandes"]
commandes.drop()  # repartir d'une collection vide à chaque exécution

# Un document regroupe ce que SQL répartit en trois tables : client et lignes imbriqués.
commandes.insert_many([
    {"_id": 1, "date": "2025-01-05", "client": {"nom": "Alice Martin", "ville": "Lyon"},
     "lignes": [{"produit": "Café moulu", "categorie": "Épicerie", "quantite": 2, "prix": 4.50},
                {"produit": "Savon", "categorie": "Hygiène", "quantite": 1, "prix": 3.20}]},
    {"_id": 2, "date": "2025-01-12", "client": {"nom": "Bruno Petit", "ville": "Paris"},
     "lignes": [{"produit": "Savon", "categorie": "Hygiène", "quantite": 5, "prix": 3.20}]},
    {"_id": 3, "date": "2025-01-20", "client": {"nom": "Alice Martin", "ville": "Lyon"},
     "lignes": [{"produit": "Jus de pomme", "categorie": "Boissons", "quantite": 6, "prix": 2.80}],
     "code_promo": "HIVER25"},  # champ présent dans ce seul document : pas de schéma imposé
])

# Équivalent de WHERE ville = 'Lyon' : la notation pointée descend dans le document.
for doc in commandes.find({"client.ville": "Lyon"}, {"_id": 1, "date": 1}):
    print(doc)

# Équivalent de GROUP BY : pipeline d'agrégation (déplier les lignes, puis regrouper).
pipeline = [
    {"$unwind": "$lignes"},
    {"$group": {"_id": "$lignes.categorie",
                "quantite": {"$sum": "$lignes.quantite"},
                "ca": {"$sum": {"$multiply": ["$lignes.quantite", "$lignes.prix"]}}}},
    {"$sort": {"ca": -1}},
]
for groupe in commandes.aggregate(pipeline):
    print(groupe)

commandes.create_index([("client.ville", ASCENDING)])
client.close()
PY,
                'explanations' => [
                    ['title' => 'Se connecter à MongoDB', 'explanation' => 'MongoClient ouvre la connexion au serveur local. Une base (boutique) et une collection (commandes) sont créées automatiquement à la première écriture : pas de CREATE TABLE. drop vide la collection pour que le script donne le même résultat à chaque lancement.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Insérer des documents imbriqués', 'explanation' => 'Chaque commande est un dictionnaire Python, enregistré comme document. Le client est un sous-document, les lignes une liste de sous-documents : une seule lecture suffit pour afficher la commande entière. Le troisième document a un champ code_promo absent des autres, ce que MongoDB accepte. Le nom du client est répété : c’est le prix de l’absence de jointure.', 'line_start' => 7, 'line_end' => 17],
                    ['title' => 'Chercher des documents', 'explanation' => 'Le premier argument de find est le filtre, écrit lui aussi comme un dictionnaire ; « client.ville » désigne le champ ville du sous-document client. Le second argument est la projection : 1 garde un champ. find renvoie un curseur que l’on parcourt avec une boucle.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Agréger avec un pipeline', 'explanation' => 'Un pipeline est une liste d’étapes appliquées à la suite. $unwind crée un document par élément de la liste lignes. $group regroupe par catégorie (_id) et additionne quantités et chiffres d’affaires ; $multiply calcule quantité fois prix. $sort trie par chiffre d’affaires décroissant (-1). Les noms précédés de $ désignent des champs ou des opérateurs.', 'line_start' => 23, 'line_end' => 32],
                    ['title' => 'Indexer et fermer', 'explanation' => 'create_index crée un index B-tree sur un champ, même imbriqué, comme CREATE INDEX en SQL ; il accélère les recherches par ville. close ferme proprement la connexion.', 'line_start' => 34, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'Filtre de find', 'role' => 'Dictionnaire de conditions, équivalent de WHERE.', 'effect_if_increased' => 'Des opérateurs comme {"$gt": 10} ou {"$in": […]} expriment les comparaisons et les listes.', 'starting_value' => '{"client.ville": "Lyon"}'],
                    ['name' => 'Projection', 'role' => 'Champs à renvoyer (1) ou à exclure (0).', 'effect_if_increased' => 'Moins de champs réduit le volume transféré.', 'starting_value' => '{"_id": 1, "date": 1}'],
                    ['name' => 'Étapes du pipeline', 'role' => 'Suite d’opérations ($match, $unwind, $group, $sort…) appliquées aux documents.', 'effect_if_increased' => 'Placer $match en premier réduit le nombre de documents traités par les étapes suivantes.', 'starting_value' => '$unwind puis $group puis $sort'],
                ],
            ],
            [
                'slug' => 'python-redis',
                'language' => 'python',
                'libraries' => ['redis'],
                'target_versions' => ['Python 3.12', 'redis-py 5.2', 'Redis 7.4'],
                'executed' => false,
                'code' => <<<'PY'
import redis

# decode_responses=True : Redis renvoie des chaînes Python au lieu d'octets.
r = redis.Redis(host="localhost", port=6379, db=0, decode_responses=True)

# Chaîne avec durée de vie : une session web qui expire après 30 minutes.
r.set("session:7f3a", "id_client=1", ex=1800)
print(r.get("session:7f3a"), r.ttl("session:7f3a"))

# Compteur atomique : plusieurs serveurs web peuvent incrémenter sans conflit.
r.incr("visites:produit:1")
r.incrby("visites:produit:1", 5)
print(r.get("visites:produit:1"))

# Hachage : le panier d'un client, un champ par produit.
r.hset("panier:1", mapping={"Café moulu": 2, "Savon": 1})
r.hincrby("panier:1", "Savon", 2)
print(r.hgetall("panier:1"))

# Ensemble trié : classement des meilleures ventes, tenu à jour à chaque vente.
ventes = [("Jus de pomme", 6), ("Savon", 5), ("Café moulu", 2), ("Savon", 4)]
for produit, quantite in ventes:
    r.zincrby("ventes:quantites", quantite, produit)
print(r.zrange("ventes:quantites", 0, 2, desc=True, withscores=True))

# Nettoyage des clés de démonstration.
r.delete("session:7f3a", "visites:produit:1", "panier:1", "ventes:quantites")
PY,
                'explanations' => [
                    ['title' => 'Se connecter à Redis', 'explanation' => 'redis.Redis ouvre une connexion au serveur local (port 6379 par défaut). db=0 choisit la première des bases numérotées. Sans decode_responses=True, chaque valeur reviendrait sous forme d’octets (b’…’).', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Une clé avec expiration', 'explanation' => 'set associe une valeur texte à une clé ; ex=1800 la fait disparaître après 1 800 secondes. ttl renvoie le nombre de secondes restantes. Les deux-points dans le nom de clé sont une convention pour ranger les clés par famille (session, panier…).', 'line_start' => 6, 'line_end' => 8],
                    ['title' => 'Un compteur', 'explanation' => 'incr ajoute 1 et incrby ajoute un nombre choisi. Ces opérations sont atomiques : deux programmes qui incrémentent en même temps ne perdent jamais de visite, sans verrou ni transaction.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Un hachage', 'explanation' => 'Un hachage Redis est une petite table de champs et de valeurs rangée sous une seule clé. hset avec mapping écrit plusieurs champs d’un coup, hincrby augmente un champ, hgetall renvoie tout le hachage sous forme de dictionnaire.', 'line_start' => 15, 'line_end' => 18],
                    ['title' => 'Un classement', 'explanation' => 'Un ensemble trié associe un score à chaque membre et reste trié en permanence. zincrby ajoute la quantité vendue au score du produit (le Savon reçoit 5 puis 4). zrange avec desc=True renvoie les trois premiers, du plus grand score au plus petit, et withscores=True ajoute les scores.', 'line_start' => 20, 'line_end' => 24],
                    ['title' => 'Nettoyer', 'explanation' => 'delete supprime les clés créées, pour que le compteur et le classement repartent de zéro au prochain lancement.', 'line_start' => 26, 'line_end' => 27],
                ],
                'parameters' => [
                    ['name' => 'ex', 'role' => 'Durée de vie de la clé, en secondes.', 'effect_if_increased' => 'Une durée plus longue garde la session plus longtemps et occupe la mémoire plus longtemps.', 'starting_value' => '1800 pour une session'],
                    ['name' => 'decode_responses', 'role' => 'Convertit automatiquement les réponses en chaînes de caractères.', 'effect_if_increased' => 'Avec False, il faut décoder chaque valeur avec .decode().', 'starting_value' => 'True'],
                    ['name' => 'desc et withscores (zrange)', 'role' => 'Ordre décroissant et ajout des scores au résultat.', 'effect_if_increased' => 'Une borne de fin plus grande (0, 9) renvoie un classement plus long.', 'starting_value' => 'desc=True, withscores=True'],
                ],
            ],
            [
                'slug' => 'r-mongolite',
                'language' => 'r',
                'libraries' => ['mongolite'],
                'target_versions' => ['R 4.4', 'mongolite 2.8', 'MongoDB 7.0'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(mongolite))

# Connexion à la collection commandes_plates de la base boutique (serveur local).
m <- mongo(collection = "commandes_plates", db = "boutique", url = "mongodb://localhost:27017")
m$drop()

# Un data.frame est inséré ligne par ligne : chaque ligne devient un document.
commandes <- data.frame(
  id_commande = 1:6,
  ville = c("Lyon", "Paris", "Lyon", "Lyon", "Paris", "Marseille"),
  categorie = c("Épicerie", "Hygiène", "Boissons", "Épicerie", "Épicerie", "Boissons"),
  montant = c(9.00, 16.00, 16.80, 6.00, 13.50, 28.00)
)
m$insert(commandes)

# Un document peut aussi être inséré en JSON, avec un champ que les autres n'ont pas.
m$insert('{"id_commande": 7, "ville": "Lyon", "categorie": "Épicerie", "montant": 12.0, "tags": ["fidèle"]}')

# Filtre, projection et tri écrits en JSON ; le résultat est un data.frame.
lyon <- m$find(query = '{"ville": "Lyon"}',
               fields = '{"_id": 0, "id_commande": 1, "montant": 1}',
               sort = '{"montant": -1}')
print(lyon)

# Agrégation : chiffre d'affaires et nombre de commandes par catégorie.
ca <- m$aggregate('[
  {"$group": {"_id": "$categorie", "ca": {"$sum": "$montant"}, "n": {"$sum": 1}}},
  {"$sort": {"ca": -1}}
]')
print(ca)
print(m$count('{"montant": {"$gt": 10}}'))
m$disconnect()
RCODE,
                'explanations' => [
                    ['title' => 'Se connecter avec mongolite', 'explanation' => 'mongo() renvoie un objet lié à une collection ; ses méthodes s’appellent avec $ (m$insert, m$find). drop vide la collection avant l’exemple, pour obtenir le même résultat à chaque exécution.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Insérer un data.frame', 'explanation' => 'Les six commandes reprennent celles de la boutique, avec la ville et la catégorie recopiées dans chaque ligne (pas de jointure en MongoDB). m$insert transforme chaque ligne du data.frame en un document dont les champs sont les colonnes.', 'line_start' => 7, 'line_end' => 14],
                    ['title' => 'Insérer un document JSON', 'explanation' => 'm$insert accepte aussi une chaîne JSON. Ce document a un champ tags, une liste, que les autres n’ont pas : la collection n’impose aucun schéma. Dans R, la chaîne est entourée d’apostrophes pour pouvoir contenir des guillemets.', 'line_start' => 16, 'line_end' => 17],
                    ['title' => 'Chercher', 'explanation' => 'query est le filtre, fields la projection (0 pour exclure _id, 1 pour garder un champ), sort le tri (-1 pour décroissant). mongolite convertit les documents trouvés en data.frame, prêt pour dplyr ou ggplot2.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Agréger et compter', 'explanation' => 'aggregate prend le pipeline en JSON : $group regroupe par catégorie, additionne les montants et compte les commandes ({"$sum": 1}), $sort trie. count compte les documents qui vérifient un filtre, ici les montants supérieurs à 10 ($gt). disconnect ferme la connexion.', 'line_start' => 25, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'query', 'role' => 'Filtre en JSON, équivalent de WHERE.', 'effect_if_increased' => 'Plusieurs champs dans le même objet se combinent comme AND.', 'starting_value' => '{"ville": "Lyon"}'],
                    ['name' => 'fields', 'role' => 'Projection en JSON : champs gardés ou exclus.', 'effect_if_increased' => 'Sans fields, toutes les colonnes et l’identifiant _id sont renvoyés.', 'starting_value' => '{"_id": 0, …}'],
                    ['name' => 'sort', 'role' => 'Ordre de tri en JSON (1 croissant, -1 décroissant).', 'effect_if_increased' => 'Plusieurs champs départagent les égalités.', 'starting_value' => '{"montant": -1}'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'entrepot-donnees-olap',
        'title' => 'Entrepôts de données et OLAP : schéma en étoile, cubes et ETL',
        'level' => 'intermediaire',
        'summary' => 'Alimenter un petit entrepôt en schéma en étoile (ETL), puis l’analyser comme un cube OLAP avec GROUP BY ROLLUP, CUBE et GROUPING SETS.',
        'principle' => 'Une base d’application (OLTP, traitement transactionnel) est conçue pour enregistrer vite de petites opérations ; un entrepôt de données (data warehouse) est conçu pour l’analyse (OLAP, traitement analytique en ligne). On l’alimente par un processus ETL : extraire les données des sources, les transformer (nettoyer, harmoniser, gérer les valeurs manquantes), puis les charger. Le modèle habituel est le schéma en étoile : une table de faits au centre, qui contient les mesures additives (quantité, montant) et des clés vers des tables de dimensions (date, produit, client) qui portent les attributs d’analyse (année, mois, catégorie, ville). Le schéma en flocon normalise ces dimensions (la catégorie dans sa propre table, reliée au produit), au prix de jointures supplémentaires. Un cube OLAP désigne l’ensemble des agrégats possibles selon les dimensions ; on y navigue en remontant (du mois à l’année) ou en descendant. En SQL, ROLLUP calcule les sous-totaux hiérarchiques (mois, trimestre, année, total), CUBE toutes les combinaisons de dimensions, et GROUPING SETS exactement les regroupements demandés.',
        'when_to_use' => [
            'Plusieurs sources (application de vente, fichiers, CRM) doivent être réunies pour des tableaux de bord cohérents.',
            'Les analystes posent sans cesse les mêmes questions par période, produit et zone : le schéma en étoile rend ces requêtes simples.',
            'Vous avez besoin de sous-totaux et d’un total général dans un même tableau, comme un tableau croisé avec marges.',
        ],
        'when_to_avoid' => [
            'Une seule source et quelques requêtes ponctuelles : des vues sur la base d’origine suffisent.',
            'Les données doivent être à jour à la seconde : un entrepôt chargé chaque nuit a toujours un temps de retard.',
            'Vous analysez directement la base de production avec de lourdes requêtes de cube : vous ralentissez l’application. Copiez d’abord les données.',
        ],
        'result_reading' => 'Les CREATE TABLE … AS affichent le nombre de lignes chargées : 365 pour dim_date, autant de lignes que de produits pour dim_produit, une de plus que de clients pour dim_client (le membre inconnu), et autant que de commandes pour fait_ventes. La requête ROLLUP renvoie des lignes de détail (une par mois) suivies de lignes de sous-total où mois est vide (total du trimestre), puis trimestre et mois vides (total de l’année), et enfin une dernière ligne entièrement vide sauf ca : le total général. La requête CUBE renvoie les combinaisons catégorie et ville (niveau 0), puis les totaux par catégorie (niveau 1), par ville (niveau 2) et le total général (niveau 3) : GROUPING vaut 1 pour chaque colonne « agrégée », lu comme un nombre binaire. La ville Inconnue doit apparaître pour la commande passée sans compte. La requête GROUPING SETS renvoie à la fois les quantités par catégorie, par mois et la quantité totale ; le total général doit être identique dans les trois requêtes, ce qui est un bon contrôle.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre une case vide de sous-total avec une valeur manquante réelle : utilisez GROUPING() pour savoir si le NULL vient du regroupement.',
            'Additionner une mesure non additive (un prix unitaire, un taux, un solde de stock) dans un cube : les sous-totaux n’ont pas de sens. Stockez plutôt les montants et les quantités.',
            'Laisser des clés de dimension vides dans la table de faits : les lignes disparaissent des jointures. Créez un membre « inconnu » dans la dimension.',
            'Oublier la granularité : décidez ce que représente une ligne de faits (une ligne de commande, une commande, une journée) avant de charger quoi que ce soit.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-bases-donnees', 'objectif-stocker-requeter', 'objectif-decrire', 'etape-preparer', 'outil-sql', 'outil-postgresql'],
        'variants' => [
            [
                'slug' => 'sql-postgresql',
                'language' => 'sql',
                'libraries' => ['PostgreSQL'],
                'target_versions' => ['PostgreSQL 16'],
                'executed' => false,
                'code' => <<<'SQL'
-- ETL vers un schéma en étoile, dans un schéma « entrepot » séparé de la boutique.
CREATE SCHEMA entrepot;
-- Dimensions : les attributs d'analyse (en flocon, categorie aurait sa propre table).
CREATE TABLE entrepot.dim_date AS
SELECT d::date AS id_date, EXTRACT(YEAR FROM d)::int AS annee,
       EXTRACT(QUARTER FROM d)::int AS trimestre, EXTRACT(MONTH FROM d)::int AS mois
FROM generate_series(DATE '2025-01-01', DATE '2025-12-31', INTERVAL '1 day') AS d;
CREATE TABLE entrepot.dim_produit AS SELECT id_produit, nom, categorie FROM produits;
CREATE TABLE entrepot.dim_client AS SELECT id_client, nom, ville FROM clients
UNION ALL SELECT 0, 'Client inconnu', 'Inconnue';  -- membre qui remplace les NULL
-- Faits : une ligne par commande, des clés vers les dimensions et des mesures additives.
CREATE TABLE entrepot.fait_ventes AS
SELECT date_commande AS id_date, COALESCE(id_client, 0) AS id_client, id_produit,
       quantite, montant
FROM commandes;

-- ROLLUP : détail par mois, sous-totaux par trimestre et par année, total général.
SELECT d.annee, d.trimestre, d.mois, SUM(f.montant) AS ca
FROM entrepot.fait_ventes AS f
JOIN entrepot.dim_date AS d ON d.id_date = f.id_date
GROUP BY ROLLUP (d.annee, d.trimestre, d.mois)
ORDER BY d.annee, d.trimestre, d.mois;

-- CUBE : toutes les combinaisons catégorie et ville ; GROUPING() repère les sous-totaux.
SELECT p.categorie, c.ville, SUM(f.montant) AS ca,
       GROUPING(p.categorie, c.ville) AS niveau
FROM entrepot.fait_ventes AS f
JOIN entrepot.dim_produit AS p ON p.id_produit = f.id_produit
JOIN entrepot.dim_client AS c ON c.id_client = f.id_client
GROUP BY CUBE (p.categorie, c.ville)
ORDER BY niveau, p.categorie, c.ville;

-- GROUPING SETS : seulement les regroupements demandés (par catégorie, par mois, total).
SELECT p.categorie, d.mois, SUM(f.quantite) AS quantite
FROM entrepot.fait_ventes AS f
JOIN entrepot.dim_produit AS p ON p.id_produit = f.id_produit
JOIN entrepot.dim_date AS d ON d.id_date = f.id_date
GROUP BY GROUPING SETS ((p.categorie), (d.mois), ())
ORDER BY p.categorie, d.mois;
SQL,
                'explanations' => [
                    ['title' => 'Extraire et transformer les dimensions', 'explanation' => 'Le schéma entrepot sépare l’entrepôt des tables de la boutique, qui jouent le rôle de source. dim_date est générée pour toute l’année 2025 avec generate_series ; EXTRACT précalcule l’année, le trimestre et le mois pour éviter de les recalculer dans chaque requête. dim_produit et dim_client copient les attributs utiles. UNION ALL ajoute un client 0 « inconnu », pour la commande passée sans compte.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Charger la table de faits', 'explanation' => 'Chaque ligne de fait_ventes est une commande (c’est la granularité choisie), avec trois clés de dimension et deux mesures additives. COALESCE(id_client, 0) rattache la commande sans client au membre inconnu : elle ne sera perdue par aucune jointure. Dans un vrai entrepôt, ce chargement serait relancé chaque nuit pour les nouvelles commandes seulement.', 'line_start' => 11, 'line_end' => 15],
                    ['title' => 'ROLLUP : sous-totaux hiérarchiques', 'explanation' => 'ROLLUP (annee, trimestre, mois) calcule les regroupements (annee, trimestre, mois), (annee, trimestre), (annee) et le total général (). On remonte ainsi la hiérarchie du calendrier dans un seul tableau. Les colonnes non regroupées valent NULL dans les lignes de sous-total ; ORDER BY place ces NULL après les lignes de détail.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'CUBE : toutes les combinaisons', 'explanation' => 'CUBE (categorie, ville) calcule les quatre regroupements possibles : par catégorie et ville, par catégorie seule, par ville seule, et le total. GROUPING(p.categorie, c.ville) renvoie un nombre dont chaque chiffre binaire vaut 1 si la colonne correspondante a été agrégée : 0 pour le détail, 1 pour le total par catégorie, 2 pour le total par ville, 3 pour le total général. Trier sur ce niveau range le tableau du détail vers le total.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'GROUPING SETS : choisir les regroupements', 'explanation' => 'GROUPING SETS liste exactement les regroupements voulus : par catégorie, par mois, et () pour le total général. C’est l’équivalent de trois requêtes GROUP BY réunies par UNION ALL, mais en une seule lecture des données. ROLLUP et CUBE ne sont que des raccourcis pour des GROUPING SETS fréquents.', 'line_start' => 33, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'ROLLUP (a, b, c)', 'role' => 'Sous-totaux en retirant les colonnes de droite à gauche, plus le total général.', 'effect_if_increased' => 'Chaque colonne ajoutée crée un niveau de sous-total de plus (n + 1 regroupements).', 'starting_value' => 'Une hiérarchie : année, trimestre, mois'],
                    ['name' => 'CUBE (a, b)', 'role' => 'Toutes les combinaisons de colonnes, de 0 à n colonnes.', 'effect_if_increased' => 'Le nombre de regroupements double à chaque colonne (2 puissance n) : restez sous trois ou quatre dimensions.', 'starting_value' => 'Deux dimensions croisées'],
                    ['name' => 'GROUPING(…)', 'role' => 'Indique si une colonne est agrégée dans la ligne courante (1) ou non (0).', 'effect_if_increased' => 'Avec plusieurs colonnes, les indicateurs sont combinés en un nombre binaire.', 'starting_value' => 'Toutes les colonnes de CUBE'],
                    ['name' => 'Granularité de la table de faits', 'role' => 'Ce que représente une ligne de faits.', 'effect_if_increased' => 'Une granularité plus fine (ligne de commande) permet plus d’analyses mais grossit la table.', 'starting_value' => 'Une ligne par commande ou par ligne de commande'],
                ],
            ],
        ],
    ],
];

$liens = [
    // Parcours de la partie 22, dans l'ordre.
    ['modelisation-conceptuelle-merise', 'sql-select-where-order-by', 'precedente'],
    ['modelisation-conceptuelle-merise', 'normalisation-formes-normales', 'suivante'],
    ['modelisation-conceptuelle-merise', 'modeliser-base-donnees', 'alternative'],
    ['normalisation-formes-normales', 'modelisation-conceptuelle-merise', 'precedente'],
    ['normalisation-formes-normales', 'transactions-acid-isolation', 'suivante'],
    ['normalisation-formes-normales', 'modeliser-base-donnees', 'alternative'],
    ['transactions-acid-isolation', 'normalisation-formes-normales', 'precedente'],
    ['transactions-acid-isolation', 'index-btree-hachage-composites', 'suivante'],
    ['transactions-acid-isolation', 'procedures-stockees-declencheurs', 'alternative'],
    ['index-btree-hachage-composites', 'transactions-acid-isolation', 'precedente'],
    ['index-btree-hachage-composites', 'plan-execution-explain-analyze', 'suivante'],
    ['index-btree-hachage-composites', 'optimiser-requete-sql', 'alternative'],
    ['plan-execution-explain-analyze', 'index-btree-hachage-composites', 'precedente'],
    ['plan-execution-explain-analyze', 'vues-vues-materialisees', 'suivante'],
    ['plan-execution-explain-analyze', 'optimiser-requete-sql', 'alternative'],
    ['vues-vues-materialisees', 'plan-execution-explain-analyze', 'precedente'],
    ['vues-vues-materialisees', 'procedures-stockees-declencheurs', 'suivante'],
    ['vues-vues-materialisees', 'sql-sous-requetes-cte', 'alternative'],
    ['procedures-stockees-declencheurs', 'vues-vues-materialisees', 'precedente'],
    ['procedures-stockees-declencheurs', 'droits-securite-injection-sql', 'suivante'],
    ['procedures-stockees-declencheurs', 'transactions-acid-isolation', 'alternative'],
    ['droits-securite-injection-sql', 'procedures-stockees-declencheurs', 'precedente'],
    ['droits-securite-injection-sql', 'bases-distribuees-partitionnement', 'suivante'],
    ['droits-securite-injection-sql', 'sql-select-where-order-by', 'alternative'],
    ['bases-distribuees-partitionnement', 'droits-securite-injection-sql', 'precedente'],
    ['bases-distribuees-partitionnement', 'nosql-documents-cle-valeur', 'suivante'],
    ['bases-distribuees-partitionnement', 'index-btree-hachage-composites', 'alternative'],
    ['nosql-documents-cle-valeur', 'bases-distribuees-partitionnement', 'precedente'],
    ['nosql-documents-cle-valeur', 'entrepot-donnees-olap', 'suivante'],
    ['nosql-documents-cle-valeur', 'modelisation-conceptuelle-merise', 'alternative'],
    ['entrepot-donnees-olap', 'nosql-documents-cle-valeur', 'precedente'],
    ['entrepot-donnees-olap', 'modeliser-base-donnees', 'alternative'],
    ['entrepot-donnees-olap', 'sql-group-by-having', 'alternative'],
    // Passerelles depuis les fiches SQL du lot 71.
    ['optimiser-requete-sql', 'index-btree-hachage-composites', 'suivante'],
    ['modeliser-base-donnees', 'normalisation-formes-normales', 'suivante'],
];

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'psycopg', 'slug' => 'outil-psycopg'],
        ['type' => 'outil', 'name' => 'MongoDB (pymongo, mongolite)', 'slug' => 'outil-mongodb'],
        ['type' => 'outil', 'name' => 'Redis', 'slug' => 'outil-redis'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
