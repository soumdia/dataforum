<?php

// Lot 87 : éthique, droit et qualité des données, neuf fiches courtes.
// Code non exécuté : fairlearn, validate, renv et digest ne sont pas installés sur la machine de vérification,
// et plusieurs codes écrivent des fichiers ou appellent un modèle local.
// Les outils nouveaux (outil-fairlearn, outil-validate, outil-renv, outil-digest) sont déclarés dans le lot 86.
// Toutes les personnes citées dans les exemples sont fictives.

$partie = 'Partie 18 : Éthique, droit et qualité des données';

$fiches = [
    [
        'slug' => 'rgpd-data-scientist',
        'title' => 'RGPD pour le data scientist : repérer et minimiser les données personnelles',
        'level' => 'debutant',
        'summary' => 'Les principes du RGPD utiles au quotidien (finalité, base légale, minimisation, durée de conservation) et un code qui repère les colonnes personnelles puis réduit un jeu de données.',
        'principle' => 'Le RGPD (règlement général sur la protection des données, en vigueur depuis 2018 dans l’Union européenne) s’applique dès qu’une donnée permet d’identifier une personne, directement (nom, e-mail, téléphone) ou indirectement (date de naissance et code postal combinés). Pour le data scientist, quelques principes changent la façon de travailler. La finalité : on collecte et on traite des données pour un but précis, défini à l’avance, et pas « au cas où ». La base légale : chaque traitement repose sur une justification (consentement, contrat, obligation légale, intérêt légitime…). La minimisation : on ne garde que les colonnes et le niveau de détail nécessaires à ce but. La durée de conservation est limitée, et les personnes ont des droits (accès, rectification, effacement, opposition). Certaines données sont sensibles (santé, opinions, origine) et très encadrées. Concrètement, avant toute analyse, on fait l’inventaire des colonnes personnelles, on retire celles qui ne servent pas, on généralise les autres, et l’on documente le traitement dans le registre de l’organisme, avec l’aide du délégué à la protection des données (DPO).',
        'when_to_use' => [
            'Au début de tout projet qui manipule des données clients, patients, salariés ou usagers.',
            'Avant de partager un extrait de données avec un collègue, un prestataire ou un outil en ligne.',
            'Quand une nouvelle finalité apparaît pour des données déjà collectées : il faut vérifier qu’elle est compatible.',
        ],
        'when_to_avoid' => [
            'Ne vous fiez pas au seul repérage automatique : une colonne au nom anodin (commentaire libre) peut contenir des noms ou des numéros.',
            'Ne considérez pas un jeu minimisé ou pseudonymisé comme anonyme : il reste soumis au RGPD (voir la fiche sur l’anonymisation).',
            'Cette fiche ne remplace pas l’avis du DPO ou d’un juriste pour un traitement à risque (données de santé, profilage, surveillance).',
        ],
        'result_reading' => 'La première partie affiche une ligne par colonne jugée personnelle, avec la raison : un nom de colonne évocateur (nom, email, telephone, date_naissance) ou un contenu qui ressemble à 80 % au moins à un e-mail, un téléphone français ou une date. Vous devez retrouver nom, email, telephone et date_naissance ; code_postal n’est pas détecté, alors qu’il devient identifiant combiné à l’âge : c’est la limite d’un repérage automatique, à compléter à la main. Le jeu minimisé ne contient plus que trois colonnes (tranche d’âge, département, panier moyen) et seulement les clients ayant consenti : la ligne de Chloé Durand disparaît. Le registre affiché résume la finalité, la base légale, les colonnes retirées et la durée de conservation : c’est l’information à transmettre au DPO.',
        'report_sentence' => null,
        'common_errors' => [
            'Garder toutes les colonnes « au cas où » : c’est contraire au principe de minimisation et augmente le risque en cas de fuite.',
            'Croire qu’un jeu sans nom ni e-mail est anonyme : des combinaisons d’âge, de code postal et de sexe suffisent souvent à réidentifier une personne.',
            'Copier des données de production sur un poste personnel ou dans un service en ligne sans cadre contractuel.',
            'Réutiliser des données pour une autre finalité sans vérifier la base légale ni informer les personnes.',
            'Oublier de supprimer les copies intermédiaires (exports CSV, notebooks) à la fin de la durée de conservation.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'objectif-manipuler', 'etape-preparer', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd

# Jeu fictif : aucune de ces personnes n'existe.
clients = pd.DataFrame({
    "nom": ["Alice Martin", "Bruno Petit", "Chloé Durand", "David Moreau"],
    "email": ["alice.martin@exemple.fr", "b.petit@exemple.fr", "chloe@exemple.fr", "dmoreau@exemple.fr"],
    "telephone": ["06 12 34 56 78", "07 98 76 54 32", "06 11 22 33 44", "01 23 45 67 89"],
    "date_naissance": ["1985-04-12", "1992-11-03", "1978-06-25", "2001-01-30"],
    "code_postal": ["69003", "75011", "69007", "13008"],
    "panier_moyen": [42.5, 18.0, 63.2, 27.9],
    "consentement_analyse": [True, True, False, True],
})

# 1. Repérer les colonnes personnelles : par leur nom, puis par leur contenu.
mots_cles = ["nom", "prenom", "email", "mail", "tel", "adresse", "naissance", "iban", "nir"]
motifs = {
    "email": r"^[\w.+-]+@[\w-]+\.[\w.]+$",
    "telephone": r"^0[1-9](\s?\d{2}){4}$",
    "date": r"^\d{4}-\d{2}-\d{2}$",
}
for colonne in clients.columns:
    valeurs = clients[colonne].astype(str)
    par_nom = any(m in colonne.lower() for m in mots_cles)
    par_contenu = [k for k, motif in motifs.items() if valeurs.str.match(motif).mean() > 0.8]
    if par_nom or par_contenu:
        print(f"{colonne:16} personnelle probable (nom : {par_nom}, contenu : {par_contenu})")

# 2. Minimiser : garder seulement ce qui sert la finalité (segmenter les paniers).
annee_reference = 2025
minimal = clients[clients["consentement_analyse"]].copy()
age = annee_reference - pd.to_datetime(minimal["date_naissance"]).dt.year
minimal["tranche_age"] = pd.cut(age, bins=[0, 29, 44, 59, 120], labels=["moins de 30", "30-44", "45-59", "60 et plus"])
minimal["departement"] = minimal["code_postal"].str[:2]
minimal = minimal[["tranche_age", "departement", "panier_moyen"]]
print(minimal)

# 3. Documenter le traitement pour le registre (à transmettre au DPO).
registre = {"finalite": "segmentation des paniers", "base_legale": "consentement",
            "colonnes_retirees": ["nom", "email", "telephone", "date_naissance", "code_postal"],
            "duree_conservation": "13 mois"}
print(registre)
PY,
                'explanations' => [
                    ['title' => 'Un jeu fictif', 'explanation' => 'Le tableau mélange des identifiants directs (nom, e-mail, téléphone), des données indirectement identifiantes (date de naissance, code postal), une donnée utile à l’analyse (panier moyen) et le consentement recueilli.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Repérer par le nom et par le contenu', 'explanation' => 'Une colonne est signalée si son nom contient un mot-clé, ou si plus de 80 % de ses valeurs correspondent à un motif d’e-mail, de téléphone français ou de date (expressions régulières). astype(str) permet d’appliquer les motifs à toute colonne ; str.match teste le début de chaque valeur, et le $ final impose la correspondance complète.', 'line_start' => 14, 'line_end' => 26],
                    ['title' => 'Minimiser le jeu', 'explanation' => 'On ne garde que les clients qui ont consenti. La date de naissance devient une tranche d’âge (pd.cut), calculée avec une année de référence fixe pour que le résultat ne change pas d’une année à l’autre ; le code postal devient un département. Seules trois colonnes sont conservées.', 'line_start' => 28, 'line_end' => 35],
                    ['title' => 'Documenter', 'explanation' => 'Le dictionnaire résume ce que le registre des traitements doit contenir : finalité, base légale, données concernées et durée de conservation. En pratique, il est complété avec le DPO.', 'line_start' => 37, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'mots_cles', 'role' => 'Fragments de noms de colonnes qui signalent une donnée personnelle.', 'effect_if_increased' => 'Plus de mots-clés repère plus de colonnes, avec des fausses alertes (tel dans hotel).', 'starting_value' => 'La liste de l’exemple, adaptée à vos conventions de nommage'],
                    ['name' => 'Seuil 0.8', 'role' => 'Part minimale des valeurs qui doivent correspondre à un motif.', 'effect_if_increased' => 'Un seuil plus haut réduit les fausses alertes mais rate les colonnes mal remplies.', 'starting_value' => '0.8'],
                    ['name' => 'bins (tranches d’âge)', 'role' => 'Bornes des tranches d’âge.', 'effect_if_increased' => 'Des tranches plus larges protègent mieux et rendent l’analyse moins fine.', 'starting_value' => 'Tranches de 15 ans'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'anonymisation-pseudonymisation',
        'title' => 'Anonymisation et pseudonymisation : hachage salé, généralisation et k-anonymat',
        'level' => 'intermediaire',
        'summary' => 'Remplacer les identifiants par des pseudonymes avec une clé secrète, généraliser les quasi-identifiants et vérifier le k-anonymat avant de diffuser un jeu de données.',
        'principle' => 'La pseudonymisation remplace un identifiant (numéro de patient) par un code, de façon à ce que l’on ne puisse plus retrouver la personne sans une information complémentaire gardée à part. Un simple hachage (SHA-256 du numéro) ne suffit pas : il suffit de hacher tous les numéros possibles pour retrouver la correspondance. On utilise donc un hachage avec une clé secrète (HMAC), aussi appelé hachage salé, et la clé est stockée hors du jeu de données. Des données pseudonymisées restent des données personnelles au sens du RGPD. L’anonymisation, elle, doit rendre la réidentification impossible en pratique, y compris par recoupement : les quasi-identifiants (âge, code postal, sexe), anodins séparément, permettent ensemble de retrouver beaucoup de personnes. On les généralise (tranches d’âge, département) et l’on vérifie le k-anonymat : chaque combinaison de quasi-identifiants doit concerner au moins k personnes. Les lignes des classes trop petites sont supprimées. Il faut enfin vérifier la l-diversité : si toutes les personnes d’une classe ont le même diagnostic, le connaître ne demande pas de réidentifier quelqu’un.',
        'when_to_use' => [
            'Vous devez transmettre des données à une équipe, un prestataire ou des chercheurs qui n’ont pas besoin de l’identité des personnes.',
            'Vous voulez pouvoir relier plusieurs extraits d’une même personne (pseudonyme stable) sans manipuler son identifiant réel.',
            'Vous préparez une diffusion large (open data, publication) et devez démontrer un risque de réidentification faible.',
        ],
        'when_to_avoid' => [
            'Les données sont très riches (trajectoires GPS, historiques d’achats détaillés) : le k-anonymat sur quelques colonnes ne protège pas, préférez l’agrégation, la confidentialité différentielle ou des données synthétiques.',
            'L’étude a besoin du détail que la généralisation détruit (âge exact, commune) : discutez d’un accès sécurisé plutôt que d’une diffusion.',
            'La clé de pseudonymisation est stockée avec les données ou partagée avec les destinataires : la pseudonymisation n’apporte alors aucune protection.',
        ],
        'result_reading' => 'Le k avant généralisation, calculé sur l’âge exact, le code postal et le sexe, doit valoir 1 ou 2 : de nombreuses personnes sont seules dans leur combinaison, donc réidentifiables par quelqu’un qui connaît ces trois informations. Après généralisation (4 tranches d’âge, 3 départements, 2 sexes, soit 24 classes pour 1000 personnes), le k doit monter nettement, à plusieurs dizaines sur ces données simulées uniformes ; sur des données réelles, des classes rares subsistent. Le nombre de lignes supprimées pour atteindre k = 5 doit alors être nul ou très faible. Le nombre de classes avec un seul diagnostic doit être 0 : une valeur positive signale une fuite d’information sensible malgré le k-anonymat. Les pseudonymes sont des chaînes de 16 caractères hexadécimaux, identiques d’une exécution à l’autre tant que la clé ne change pas.',
        'report_sentence' => null,
        'common_errors' => [
            'Hacher un identifiant sans clé secrète : la correspondance se reconstruit en hachant tous les identifiants possibles.',
            'Appeler « anonymisées » des données seulement pseudonymisées.',
            'Vérifier le k-anonymat sur une partie seulement des quasi-identifiants disponibles pour un attaquant.',
            'Oublier les attributs sensibles homogènes dans une classe (l-diversité) ou les valeurs extrêmes qui identifient à elles seules (le seul centenaire du département).',
            'Laisser la clé par défaut du code ou l’écrire dans un notebook partagé : lisez-la depuis une variable d’environnement ou un coffre-fort de secrets.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'objectif-manipuler', 'etape-preparer', 'outil-pandas', 'outil-numpy', 'outil-digest', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas', 'numpy', 'hmac', 'hashlib'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import hashlib
import hmac
import os
import numpy as np
import pandas as pd

# Jeu fictif de 1000 patients (identifiants inventés).
rng = np.random.default_rng(42)
n = 1000
patients = pd.DataFrame({
    "id_patient": [f"P{i:05d}" for i in range(n)],
    "age": rng.integers(18, 90, n),
    "code_postal": rng.choice(["69001", "69003", "69007", "75011", "75015", "13008"], n),
    "sexe": rng.choice(["F", "H"], n),
    "diagnostic": rng.choice(["asthme", "diabète", "hypertension"], n),
})

# 1. Pseudonymisation : HMAC-SHA256 avec une clé secrète conservée hors du jeu de données.
cle = os.environ.get("CLE_PSEUDO", "a-remplacer-par-une-cle-longue-et-secrete").encode()
def pseudonyme(identifiant):
    return hmac.new(cle, identifiant.encode(), hashlib.sha256).hexdigest()[:16]
patients["pseudo"] = patients["id_patient"].map(pseudonyme)

# 2. Généralisation des quasi-identifiants : tranches d'âge, département.
publie = pd.DataFrame({
    "pseudo": patients["pseudo"],
    "tranche_age": pd.cut(patients["age"], bins=[17, 34, 49, 64, 90], labels=["18-34", "35-49", "50-64", "65-90"]),
    "departement": patients["code_postal"].str[:2],
    "sexe": patients["sexe"],
    "diagnostic": patients["diagnostic"],
})

# 3. Vérifier le k-anonymat : taille de la plus petite classe de quasi-identifiants.
quasi = ["tranche_age", "departement", "sexe"]
tailles = publie.groupby(quasi, observed=True)["pseudo"].transform("size")
print("k avant généralisation :", patients.groupby(["age", "code_postal", "sexe"]).size().min())
print("k après généralisation :", tailles.min())

# 4. Supprimer les classes trop petites, puis vérifier la l-diversité.
k = 5
publie_k = publie[tailles >= k].drop(columns="pseudo")
print("Lignes supprimées :", int((tailles < k).sum()))
diversite = publie_k.groupby(quasi, observed=True)["diagnostic"].nunique()
print("Classes avec un seul diagnostic (l = 1) :", int((diversite == 1).sum()))
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'hmac et hashlib font partie de la bibliothèque standard de Python : rien à installer pour un hachage avec clé. os sert à lire la clé dans une variable d’environnement.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Simuler des patients', 'explanation' => 'Chaque patient a un identifiant, trois quasi-identifiants (âge, code postal, sexe) et un attribut sensible, le diagnostic.', 'line_start' => 7, 'line_end' => 16],
                    ['title' => 'Pseudonymiser avec une clé', 'explanation' => 'hmac.new combine la clé secrète et l’identifiant avant le hachage SHA-256 : sans la clé, impossible de recalculer la correspondance. On garde 16 caractères hexadécimaux, assez pour éviter les collisions sur ce volume. La valeur par défaut de la clé n’est là que pour l’exemple : définissez CLE_PSEUDO dans votre environnement.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Généraliser', 'explanation' => 'pd.cut regroupe les âges en quatre tranches, et les deux premiers chiffres du code postal donnent le département. L’identifiant réel n’est pas recopié dans le tableau publié.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'Mesurer le k-anonymat', 'explanation' => 'transform("size") donne, pour chaque ligne, l’effectif de sa classe de quasi-identifiants ; le minimum est le k du jeu. observed=True ignore les combinaisons de catégories vides. Le k avant généralisation est calculé sur les valeurs exactes.', 'line_start' => 33, 'line_end' => 37],
                    ['title' => 'Supprimer et vérifier la diversité', 'explanation' => 'Les lignes des classes de moins de 5 personnes sont retirées, ainsi que le pseudonyme, inutile dans une diffusion anonyme. nunique compte les diagnostics distincts par classe : une classe avec un seul diagnostic le révèle à quiconque y situe une personne.', 'line_start' => 39, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'k', 'role' => 'Taille minimale de chaque classe de quasi-identifiants.', 'effect_if_increased' => 'Un k plus grand protège mieux et supprime ou généralise davantage.', 'starting_value' => '5 à 10, davantage pour une diffusion publique'],
                    ['name' => 'Clé HMAC', 'role' => 'Secret qui rend les pseudonymes impossibles à recalculer sans lui.', 'effect_if_increased' => 'Une clé longue et aléatoire (secrets.token_hex(32)) est plus sûre ; la changer change tous les pseudonymes.', 'starting_value' => '32 octets aléatoires, stockés dans un coffre-fort de secrets'],
                    ['name' => 'Niveau de généralisation', 'role' => 'Largeur des tranches et précision géographique.', 'effect_if_increased' => 'Une généralisation plus forte augmente k et réduit l’intérêt analytique.', 'starting_value' => 'Tranches de 15 ans, département'],
                ],
            ],
            [
                'slug' => 'r-digest',
                'language' => 'r',
                'libraries' => ['digest'],
                'target_versions' => ['R 4.4', 'digest 0.6'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(digest))
set.seed(42)

# Jeu fictif de 1000 patients (identifiants inventés).
n <- 1000
patients <- data.frame(
  id_patient = sprintf("P%05d", 0:(n - 1)),
  age = sample(18:89, n, replace = TRUE),
  code_postal = sample(c("69001", "69003", "69007", "75011", "75015", "13008"), n, replace = TRUE),
  sexe = sample(c("F", "H"), n, replace = TRUE),
  diagnostic = sample(c("asthme", "diabète", "hypertension"), n, replace = TRUE)
)

# 1. Pseudonymisation par HMAC-SHA256, clé lue dans une variable d'environnement.
cle <- Sys.getenv("CLE_PSEUDO", "a-remplacer-par-une-cle-longue-et-secrete")
patients$pseudo <- vapply(patients$id_patient,
                          function(x) substr(hmac(cle, x, "sha256"), 1, 16), character(1))

# 2. Généralisation des quasi-identifiants.
patients$tranche_age <- cut(patients$age, breaks = c(17, 34, 49, 64, 90),
                            labels = c("18-34", "35-49", "50-64", "65-90"))
patients$departement <- substr(patients$code_postal, 1, 2)

# 3. k-anonymat avant et après généralisation.
quasi <- c("tranche_age", "departement", "sexe")
classe <- interaction(patients[quasi], drop = TRUE)
taille <- ave(seq_len(n), classe, FUN = length)
cat("k avant :", min(table(interaction(patients[c("age", "code_postal", "sexe")], drop = TRUE))), "\n")
cat("k après :", min(taille), "\n")

# 4. Suppression des petites classes et l-diversité.
publie <- patients[taille >= 5, c(quasi, "diagnostic")]
cat("Lignes supprimées :", sum(taille < 5), "\n")
diversite <- tapply(publie$diagnostic, interaction(publie[quasi], drop = TRUE),
                    function(d) length(unique(d)))
cat("Classes avec un seul diagnostic :", sum(diversite == 1), "\n")
RCODE,
                'explanations' => [
                    ['title' => 'Charger digest', 'explanation' => 'digest calcule des empreintes et des HMAC en R. La graine rend la simulation reproductible.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Simuler des patients', 'explanation' => 'Même structure qu’en Python : un identifiant, trois quasi-identifiants et un diagnostic.', 'line_start' => 4, 'line_end' => 12],
                    ['title' => 'Pseudonymiser', 'explanation' => 'hmac(cle, x, "sha256") renvoie l’empreinte hexadécimale de l’identifiant combiné à la clé ; vapply l’applique à chaque identifiant et garantit un résultat texte. Sys.getenv lit la clé dans l’environnement, avec une valeur d’exemple à remplacer.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Généraliser', 'explanation' => 'cut crée les tranches d’âge et substr garde les deux premiers chiffres du code postal.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Mesurer le k-anonymat', 'explanation' => 'interaction crée un facteur qui combine les quasi-identifiants ; drop = TRUE retire les combinaisons absentes. ave calcule l’effectif de la classe de chaque ligne. table donne les effectifs des combinaisons exactes avant généralisation.', 'line_start' => 24, 'line_end' => 29],
                    ['title' => 'Supprimer et vérifier la diversité', 'explanation' => 'On garde les classes d’au moins 5 personnes, sans identifiant ni pseudonyme. tapply compte les diagnostics distincts par classe.', 'line_start' => 31, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'algo ("sha256")', 'role' => 'Fonction de hachage utilisée par hmac.', 'effect_if_increased' => '"sha512" produit des empreintes plus longues, sans gain pratique ici ; évitez "md5" et "sha1".', 'starting_value' => '"sha256"'],
                    ['name' => 'Seuil 5', 'role' => 'Taille minimale des classes conservées (k).', 'effect_if_increased' => 'Un seuil plus haut protège mieux et supprime plus de lignes.', 'starting_value' => '5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'confidentialite-differentielle',
        'title' => 'Confidentialité différentielle : le mécanisme de Laplace',
        'level' => 'avance',
        'summary' => 'Publier une moyenne en garantissant qu’elle révèle très peu sur chaque individu : borner les valeurs, calculer la sensibilité et ajouter un bruit de Laplace réglé par epsilon.',
        'principle' => 'Même un résultat agrégé peut révéler une donnée individuelle : si l’on publie le salaire moyen de 500 personnes, puis celui des 499 mêmes sans la dernière, on retrouve exactement son salaire. La confidentialité différentielle donne une garantie mathématique contre ce type d’attaque : le résultat publié doit avoir presque la même loi de probabilité, que n’importe quelle personne soit présente ou non dans les données. Le paramètre epsilon mesure ce « presque » : plus il est petit, plus la protection est forte. Le mécanisme de Laplace ajoute au vrai résultat un bruit tiré dans une loi de Laplace d’échelle sensibilité divisée par epsilon. La sensibilité est l’effet maximal qu’une seule personne peut avoir sur le résultat ; pour qu’elle soit finie, on borne les valeurs (un salaire est ramené entre 1000 et 6000 euros), et la sensibilité d’une moyenne de n valeurs bornées vaut alors (borne supérieure moins borne inférieure) divisée par n. Chaque nouvelle requête sur les mêmes données consomme une part du budget total epsilon : les garanties s’additionnent.',
        'when_to_use' => [
            'Vous publiez des statistiques agrégées sur des données sensibles (salaires, santé, recensement) à un public large.',
            'Des utilisateurs peuvent poser de nombreuses requêtes sur une même base et les croiser.',
            'Vous voulez une garantie de confidentialité démontrable, indépendante des connaissances de l’attaquant.',
        ],
        'when_to_avoid' => [
            'Les effectifs sont petits : le bruit nécessaire devient plus grand que le signal et les résultats sont inutilisables.',
            'Vous avez besoin des données individuelles exactes (contrôle, facturation) : la confidentialité différentielle protège des diffusions, pas des traitements opérationnels.',
            'Vous ne pouvez pas fixer à l’avance les bornes des variables sans regarder les données : les bornes choisies d’après les données consomment elles-mêmes du budget.',
        ],
        'result_reading' => 'La moyenne exacte (après bornage) sert de référence. Pour chaque epsilon, la ligne affiche une réponse bruitée typique et l’écart moyen à la vraie valeur sur 1000 tirages. Avec 500 personnes et des bornes de 1000 et 6000 euros, la sensibilité vaut 10 euros : l’écart moyen est donc d’environ 10 / epsilon euros, soit de l’ordre de 1000 euros pour epsilon = 0,01 (résultat inutilisable), 100 euros pour 0,1, 10 euros pour 1 et 1 euro pour 10 (protection faible). C’est le compromis central entre confidentialité et utilité. Le budget affiché rappelle que trois requêtes à 0,5, 0,25 et 0,25 consomment un budget total de 1. Enfin, l’attaque par différence retrouve exactement le salaire de la dernière personne à partir de deux moyennes non bruitées : c’est la raison d’être du mécanisme.',
        'report_sentence' => 'Le salaire moyen publié, [2 600] euros, est protégé par confidentialité différentielle (mécanisme de Laplace, epsilon = [1], salaires bornés entre 1000 et 6000 euros, sensibilité de [10] euros) ; l’erreur introduite par le bruit est de l’ordre de [10] euros.',
        'common_errors' => [
            'Oublier de borner les valeurs : la sensibilité d’une moyenne non bornée est infinie et aucune quantité de bruit ne suffit.',
            'Répondre plusieurs fois à la même requête avec un nouveau bruit : la moyenne des réponses élimine le bruit. Mémorisez la réponse ou décomptez le budget.',
            'Choisir epsilon très grand (10 ou plus) et annoncer une protection forte.',
            'Écrire soi-même le générateur de bruit en production : les implémentations naïves en virgule flottante ont des failles connues ; utilisez une bibliothèque vérifiée (OpenDP, diffprivlib).',
        ],
        'program_part' => $partie,
        'visualization' => 'distribution',
        'taxonomies' => ['domaine-ethique', 'domaine-statistique', 'objectif-decrire', 'etape-preparer', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Salaires fictifs de 500 salariés (euros par mois).
rng = np.random.default_rng(42)
salaires = rng.lognormal(mean=7.8, sigma=0.35, size=500)

def moyenne_privee(x, borne_inf, borne_sup, epsilon, rng):
    """Moyenne epsilon-différentiellement privée par le mécanisme de Laplace."""
    x = np.clip(x, borne_inf, borne_sup)            # borner l'influence de chaque personne
    sensibilite = (borne_sup - borne_inf) / len(x)  # effet maximal d'une personne sur la moyenne
    return x.mean() + rng.laplace(0, sensibilite / epsilon)

vraie = np.clip(salaires, 1000, 6000).mean()
print("Moyenne exacte (bornée) :", round(vraie, 1))

# 1. Plus epsilon est petit, plus la protection est forte et le bruit grand.
for epsilon in [0.01, 0.1, 1.0, 10.0]:
    tirages = np.array([moyenne_privee(salaires, 1000, 6000, epsilon, rng) for _ in range(1000)])
    print(f"epsilon = {epsilon:5} : réponse type {tirages[0]:8.1f}, "
          f"écart moyen à la vraie valeur {np.mean(np.abs(tirages - vraie)):7.1f}")

# 2. Budget de confidentialité : chaque requête consomme une part d'epsilon.
budget_total = 1.0
requetes = {"moyenne globale": 0.5, "moyenne des cadres": 0.25, "moyenne des employés": 0.25}
print("Budget consommé :", sum(requetes.values()), "sur", budget_total)

# 3. Pourquoi le bruit est nécessaire : attaque par différence sans protection.
sans_dernier = salaires[:-1]
deduit = salaires.mean() * len(salaires) - sans_dernier.mean() * len(sans_dernier)
print("Salaire retrouvé :", round(deduit, 1), "; salaire réel :", round(salaires[-1], 1))
PY,
                'explanations' => [
                    ['title' => 'Simuler des salaires', 'explanation' => 'Une loi log-normale donne des salaires positifs et asymétriques, avec quelques valeurs élevées, comme dans la réalité.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Le mécanisme de Laplace', 'explanation' => 'np.clip ramène chaque salaire dans l’intervalle fixé. La sensibilité est l’écart maximal que le changement d’une personne peut provoquer sur la moyenne. rng.laplace tire un bruit centré dont l’échelle est la sensibilité divisée par epsilon.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'La valeur de référence', 'explanation' => 'La moyenne exacte des salaires bornés est ce que le mécanisme cherche à approcher ; elle n’est jamais publiée.', 'line_start' => 13, 'line_end' => 14],
                    ['title' => 'Comparer plusieurs epsilon', 'explanation' => 'Pour chaque epsilon, on simule 1000 publications pour mesurer l’erreur moyenne. Dans la réalité, on ne publie qu’une seule réponse par requête.', 'line_start' => 16, 'line_end' => 20],
                    ['title' => 'Tenir le budget', 'explanation' => 'Par la propriété de composition, publier trois résultats aux epsilon 0,5, 0,25 et 0,25 revient à une garantie globale d’epsilon 1. On fixe le budget total avant de répondre aux requêtes.', 'line_start' => 22, 'line_end' => 25],
                    ['title' => 'L’attaque par différence', 'explanation' => 'Somme de 500 salaires moins somme des 499 premiers : on retrouve exactement le dernier salaire. Avec du bruit de Laplace sur chaque moyenne, cette différence serait noyée dans le bruit.', 'line_start' => 27, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'epsilon', 'role' => 'Niveau de confidentialité : perte de vie privée tolérée.', 'effect_if_increased' => 'Un epsilon plus grand réduit le bruit et affaiblit la protection.', 'starting_value' => '0.1 à 1'],
                    ['name' => 'borne_inf / borne_sup', 'role' => 'Intervalle dans lequel chaque valeur est ramenée.', 'effect_if_increased' => 'Des bornes plus larges augmentent la sensibilité donc le bruit ; trop étroites, elles biaisent la moyenne.', 'starting_value' => 'Bornes métier fixées à l’avance (1000 et 6000)'],
                    ['name' => 'Taille n', 'role' => 'Nombre de personnes dans la moyenne.', 'effect_if_increased' => 'Plus de personnes divise la sensibilité, donc le bruit.', 'starting_value' => 'Au moins quelques centaines'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['stats'],
                'target_versions' => ['R 4.4'],
                'executed' => false,
                'code' => <<<'RCODE'
set.seed(42)
salaires <- rlnorm(500, meanlog = 7.8, sdlog = 0.35)

# Tirage dans une loi de Laplace par la méthode de l'inverse.
rlaplace <- function(n, echelle) {
  u <- runif(n, -0.5, 0.5)
  -echelle * sign(u) * log(1 - 2 * abs(u))
}
moyenne_privee <- function(x, borne_inf, borne_sup, epsilon) {
  x <- pmin(pmax(x, borne_inf), borne_sup)
  sensibilite <- (borne_sup - borne_inf) / length(x)
  mean(x) + rlaplace(1, sensibilite / epsilon)
}

vraie <- mean(pmin(pmax(salaires, 1000), 6000))
cat("Moyenne exacte (bornée) :", round(vraie, 1), "\n")
for (epsilon in c(0.01, 0.1, 1, 10)) {
  tirages <- replicate(1000, moyenne_privee(salaires, 1000, 6000, epsilon))
  cat(sprintf("epsilon = %5.2f : écart moyen à la vraie valeur %7.1f\n",
              epsilon, mean(abs(tirages - vraie))))
}
RCODE,
                'explanations' => [
                    ['title' => 'Simuler des salaires', 'explanation' => 'rlnorm tire 500 salaires log-normaux, comme en Python.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Générer un bruit de Laplace', 'explanation' => 'R de base n’a pas de loi de Laplace : on la tire par inversion de sa fonction de répartition, à partir d’une variable uniforme centrée sur 0.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Le mécanisme de Laplace', 'explanation' => 'pmin et pmax bornent les valeurs, la sensibilité de la moyenne vaut l’amplitude des bornes divisée par n, et le bruit a pour échelle sensibilité sur epsilon.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Comparer plusieurs epsilon', 'explanation' => 'replicate simule 1000 publications pour chaque epsilon et l’on affiche l’écart absolu moyen à la vraie moyenne.', 'line_start' => 15, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'epsilon', 'role' => 'Niveau de confidentialité.', 'effect_if_increased' => 'Moins de bruit, moins de protection.', 'starting_value' => '0.1 à 1'],
                    ['name' => 'Bornes', 'role' => 'Intervalle imposé aux valeurs avant le calcul.', 'effect_if_increased' => 'Des bornes plus larges augmentent le bruit.', 'starting_value' => '1000 et 6000'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'biais-equite-modeles',
        'title' => 'Biais et équité des modèles : mesurer par groupe avec Fairlearn',
        'level' => 'intermediaire',
        'summary' => 'Vérifier si un modèle traite différemment des groupes de personnes : métriques par groupe, parité démographique, égalité des chances, et un exemple d’atténuation avec Fairlearn.',
        'principle' => 'Un modèle peut être exact en moyenne et pourtant défavoriser un groupe : accepter moins souvent les dossiers de crédit des femmes, détecter moins bien une maladie chez les patients âgés. Le biais vient souvent des données : historique de décisions inégales, groupe sous-représenté, ou variable « neutre » très liée au groupe (revenu, code postal), qui sert de variable proxy. Retirer la variable sensible du modèle ne suffit donc pas. On mesure d’abord les performances séparément pour chaque groupe : exactitude, taux de sélection (part de décisions favorables), taux de vrais positifs et de faux positifs. Deux critères synthétiques sont courants. La parité démographique demande le même taux de sélection dans tous les groupes. L’égalité des chances (equalized odds) demande les mêmes taux de vrais et de faux positifs, donc la même qualité de décision à situation réelle égale. Ces critères sont en général incompatibles entre eux : choisir lequel suivre est une décision éthique et juridique, à documenter. Fairlearn calcule ces métriques et propose des méthodes d’atténuation, comme des seuils de décision différents par groupe.',
        'when_to_use' => [
            'Le modèle prend ou prépare des décisions sur des personnes : crédit, recrutement, assurance, santé, orientation.',
            'Les données d’entraînement reflètent des décisions passées qui ont pu être inégales.',
            'Vous devez documenter le comportement du modèle pour un audit ou au titre du règlement européen sur l’IA.',
        ],
        'when_to_avoid' => [
            'Vous ne disposez pas de la variable de groupe et ne pouvez pas l’obtenir légalement : l’audit doit alors passer par d’autres moyens (enquête, échantillon annoté).',
            'Les groupes sont très petits : les différences de métriques sont dominées par le hasard, calculez des intervalles de confiance.',
            'Vous cherchez une correction purement technique à un problème de collecte ou de processus : l’atténuation ne remplace pas une discussion avec les métiers et les personnes concernées.',
        ],
        'result_reading' => 'Le premier tableau donne une ligne par groupe et une colonne par métrique. Dans ces données simulées, le groupe B a des revenus plus faibles : son taux d’acceptation doit être nettement inférieur à celui du groupe A, bien que le groupe ne soit pas une variable du modèle ; le revenu joue le rôle de proxy. Comparez aussi les taux de vrais positifs : si un bon payeur du groupe B a moins de chances d’être accepté qu’un bon payeur du groupe A, l’égalité des chances n’est pas respectée. La ligne difference donne, pour chaque métrique, l’écart maximal entre groupes. Les deux indicateurs synthétiques valent 0 en cas d’égalité parfaite ; au-delà de 0,1 environ, l’écart mérite une analyse. Après ThresholdOptimizer, les taux d’acceptation des deux groupes doivent être proches, avec en contrepartie une exactitude un peu différente dans chaque groupe : c’est le compromis à présenter aux décideurs.',
        'report_sentence' => 'Sur l’échantillon de test, le taux d’acceptation est de [0,62] pour le groupe A et de [0,41] pour le groupe B (différence de parité démographique [0,21]) ; à situation réelle égale, le taux de vrais positifs diffère de [0,15] entre groupes (equalized odds).',
        'common_errors' => [
            'Croire qu’un modèle est équitable parce qu’il n’utilise pas la variable sensible : les variables proxy transmettent le biais.',
            'Ne regarder que l’exactitude globale : un groupe minoritaire peut être mal traité sans que la moyenne bouge.',
            'Choisir un critère d’équité sans le justifier ni consulter les personnes concernées : parité démographique et égalité des chances ne disent pas la même chose.',
            'Appliquer une correction par groupe sans vérifier qu’elle est légale dans votre contexte : traiter différemment selon une caractéristique protégée peut être interdit.',
        ],
        'program_part' => $partie,
        'visualization' => 'confusion-matrix',
        'taxonomies' => ['domaine-ethique', 'domaine-evaluation', 'objectif-classification', 'etape-evaluer', 'outil-fairlearn', 'outil-scikit-learn'],
        'variants' => [
            [
                'slug' => 'python-fairlearn',
                'language' => 'python',
                'libraries' => ['fairlearn', 'scikit-learn', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'Fairlearn 0.12', 'scikit-learn 1.5', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score
from fairlearn.metrics import (MetricFrame, selection_rate, true_positive_rate,
                               false_positive_rate, demographic_parity_difference,
                               equalized_odds_difference)
from fairlearn.postprocessing import ThresholdOptimizer

# Crédit simulé : le groupe B a des revenus historiquement plus bas.
rng = np.random.default_rng(42)
n = 4000
groupe = rng.choice(["A", "B"], n, p=[0.7, 0.3])
revenu = rng.normal(np.where(groupe == "A", 3.0, 2.5), 0.8)
dette = rng.normal(1.0, 0.5, n)
rembourse = (revenu - dette + rng.normal(0, 0.7, n) > 1.4).astype(int)
X = pd.DataFrame({"revenu": revenu, "dette": dette})   # le groupe n'entre pas dans le modèle
X_tr, X_te, y_tr, y_te, g_tr, g_te = train_test_split(
    X, rembourse, groupe, test_size=0.3, random_state=42, stratify=groupe)

# 1. Modèle, puis métriques calculées séparément pour chaque groupe.
modele = LogisticRegression().fit(X_tr, y_tr)
pred = modele.predict(X_te)
metriques = {"exactitude": accuracy_score, "taux_acceptation": selection_rate,
             "taux_vrais_positifs": true_positive_rate, "taux_faux_positifs": false_positive_rate}
cadre = MetricFrame(metrics=metriques, y_true=y_te, y_pred=pred, sensitive_features=g_te)
print(cadre.by_group.round(3))
print(cadre.difference().round(3))

# 2. Indicateurs synthétiques (0 = égalité parfaite).
print("Parité démographique :", round(demographic_parity_difference(y_te, pred, sensitive_features=g_te), 3))
print("Égalité des chances :", round(equalized_odds_difference(y_te, pred, sensitive_features=g_te), 3))

# 3. Atténuation : seuils différents par groupe pour égaliser les taux d'acceptation.
optimiseur = ThresholdOptimizer(estimator=modele, constraints="demographic_parity",
                                predict_method="predict_proba", prefit=True)
optimiseur.fit(X_tr, y_tr, sensitive_features=g_tr)
pred_eq = optimiseur.predict(X_te, sensitive_features=g_te, random_state=42)
apres = MetricFrame(metrics=metriques, y_true=y_te, y_pred=pred_eq, sensitive_features=g_te)
print(apres.by_group.round(3))
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'Fairlearn fournit MetricFrame, qui applique n’importe quelle métrique de scikit-learn groupe par groupe, des métriques d’équité toutes faites et des méthodes d’atténuation.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Simuler un biais par proxy', 'explanation' => 'Le remboursement dépend du revenu et de la dette, pas du groupe. Mais le groupe B a des revenus plus bas en moyenne : le revenu porte une partie de l’information sur le groupe. Le groupe est gardé à part (g_tr, g_te) pour l’audit, et train_test_split découpe les quatre tableaux de la même façon.', 'line_start' => 11, 'line_end' => 20],
                    ['title' => 'Mesurer par groupe', 'explanation' => 'Une prédiction 1 signifie « crédit accordé ». selection_rate est la part de prédictions positives, true_positive_rate la part de bons payeurs acceptés, false_positive_rate la part de mauvais payeurs acceptés. by_group présente une ligne par groupe ; difference l’écart maximal entre groupes pour chaque métrique.', 'line_start' => 22, 'line_end' => 29],
                    ['title' => 'Résumer en deux indicateurs', 'explanation' => 'demographic_parity_difference est l’écart des taux d’acceptation ; equalized_odds_difference est le plus grand des écarts de taux de vrais positifs et de faux positifs.', 'line_start' => 31, 'line_end' => 33],
                    ['title' => 'Atténuer par des seuils', 'explanation' => 'ThresholdOptimizer reprend le modèle déjà entraîné (prefit=True) et choisit, pour chaque groupe, un seuil sur la probabilité prédite qui respecte la contrainte demandée. La prédiction a besoin du groupe et comporte une part de hasard, d’où random_state.', 'line_start' => 35, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'sensitive_features', 'role' => 'Variable de groupe utilisée pour l’audit.', 'effect_if_increased' => 'Plusieurs colonnes (sexe et âge) donnent des groupes croisés, plus petits et plus instables.', 'starting_value' => 'La ou les caractéristiques protégées pertinentes'],
                    ['name' => 'constraints', 'role' => 'Critère d’équité imposé par ThresholdOptimizer.', 'effect_if_increased' => '"equalized_odds" égalise les taux d’erreur plutôt que les taux d’acceptation.', 'starting_value' => '"demographic_parity" ou "equalized_odds", selon le choix documenté'],
                    ['name' => 'Seuil d’alerte', 'role' => 'Écart toléré sur les indicateurs synthétiques.', 'effect_if_increased' => 'Un seuil plus tolérant signale moins de problèmes.', 'starting_value' => '0.1, ou la règle des quatre cinquièmes pour les taux d’acceptation'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'reglement-europeen-ia',
        'title' => 'Règlement européen sur l’IA (AI Act) : niveaux de risque et obligations',
        'level' => 'intermediaire',
        'summary' => 'Situer un projet dans les quatre niveaux de risque du règlement européen sur l’IA et produire une grille de vérification des obligations, sous forme de dictionnaire et de rapport.',
        'principle' => 'Le règlement (UE) 2024/1689, appelé AI Act, encadre les systèmes d’intelligence artificielle mis sur le marché ou utilisés dans l’Union européenne. Il classe les usages selon leur risque. Le risque inacceptable regroupe les pratiques interdites : notation sociale des personnes, manipulation subliminale, exploitation des vulnérabilités, reconnaissance des émotions au travail ou à l’école, identification biométrique à distance en temps réel dans l’espace public par les forces de l’ordre (sauf exceptions). Le haut risque concerne surtout les usages listés en annexe : recrutement et gestion des salariés, éducation, accès au crédit et à certaines assurances, services publics essentiels, infrastructures critiques, maintien de l’ordre, migration, justice. Ces systèmes doivent respecter des exigences précises : gestion des risques, qualité des données, documentation technique, journalisation, information des utilisateurs, contrôle humain, robustesse, évaluation de conformité. Le risque limité impose surtout de la transparence : dire aux personnes qu’elles parlent à une IA, signaler les contenus générés. Le reste relève du risque minimal. Des obligations spécifiques visent aussi les modèles d’IA à usage général. L’application est échelonnée entre 2025 et 2027 et son calendrier a fait l’objet de propositions d’ajustement : vérifiez toujours les dates en vigueur sur les sources officielles.',
        'when_to_use' => [
            'Au lancement d’un projet d’IA, pour savoir quelles obligations s’appliqueront avant d’engager le développement.',
            'Pour préparer un échange avec le service juridique ou le DPO avec une description structurée du projet.',
            'Pour tenir un inventaire des systèmes d’IA d’une organisation et suivre leur mise en conformité.',
        ],
        'when_to_avoid' => [
            'Ne prenez pas le résultat de la grille pour un avis juridique : la qualification d’un système dépend de détails (rôle de fournisseur ou de déployeur, exceptions, actes délégués).',
            'Ne l’utilisez pas seule pour un système déjà en production à haut risque : une évaluation de conformité complète est nécessaire.',
            'Le règlement ne couvre pas tout : RGPD, droit de la consommation et règles sectorielles s’appliquent en parallèle.',
        ],
        'result_reading' => 'Le rapport commence par la date et le nom du projet, puis le niveau de risque retenu. Pour le tri automatique de candidatures, l’usage « recrutement » fait partie des domaines à haut risque : la grille affiche donc la liste des obligations correspondantes, chacune précédée d’une case à cocher, puis une ligne supplémentaire pour la transparence, car le système interagit avec le public. Si vous passez « recrutement » à « recommandation de films », le niveau descend à « transparence » ; si vous mettez notation_sociale à True, il passe à « inacceptable », quel que soit le reste. Lisez cette sortie comme une liste de questions à instruire, pas comme une conclusion.',
        'report_sentence' => null,
        'common_errors' => [
            'Penser que le règlement ne concerne que les grandes entreprises technologiques : un déployeur (une PME qui utilise un outil de tri de CV) a aussi des obligations.',
            'Classer un système d’après la technique (réseau de neurones, régression) plutôt que d’après son usage : c’est l’usage qui détermine le risque.',
            'Oublier les obligations de transparence pour un simple agent conversationnel ou un générateur d’images.',
            'Se fier à un calendrier lu une fois : les dates d’application et les lignes directrices évoluent.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'objectif-industrialiser', 'etape-deployer'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['datetime'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
from datetime import date

# Description du projet, remplie par l'équipe (exemple fictif).
projet = {
    "nom": "Tri automatique des candidatures",
    "usages": ["recrutement"],
    "interagit_avec_public": True,
    "genere_contenu": False,
    "biometrie_temps_reel_espace_public": False,
    "notation_sociale": False,
}

# Grille simplifiée inspirée du règlement (UE) 2024/1689 ; elle ne remplace pas un avis juridique.
INTERDIT = {"notation_sociale", "biometrie_temps_reel_espace_public", "manipulation_subliminale",
            "reconnaissance_emotions_travail_ecole"}
HAUT_RISQUE = {"recrutement", "education", "credit", "assurance_vie_sante", "infrastructure_critique",
               "maintien_ordre", "migration", "justice", "services_publics_essentiels"}
OBLIGATIONS = {
    "inacceptable": ["Pratique interdite : abandonner ou revoir profondément le projet"],
    "haut": ["Système de gestion des risques", "Qualité et gouvernance des données",
             "Documentation technique et journalisation", "Information des utilisateurs",
             "Contrôle humain", "Exactitude, robustesse, cybersécurité",
             "Évaluation de conformité et enregistrement dans la base de l'UE"],
    "transparence": ["Informer les personnes qu'elles interagissent avec une IA",
                     "Marquer les contenus générés (texte, image, son, vidéo)"],
    "minimal": ["Pas d'obligation spécifique ; codes de conduite volontaires"],
}

def classer(projet):
    if any(projet.get(cle, False) for cle in INTERDIT):
        return "inacceptable"
    if HAUT_RISQUE & set(projet["usages"]):
        return "haut"
    if projet["interagit_avec_public"] or projet["genere_contenu"]:
        return "transparence"
    return "minimal"

niveau = classer(projet)
print(f"Rapport du {date.today():%d/%m/%Y} : {projet['nom']}")
print("Niveau de risque :", niveau)
for obligation in OBLIGATIONS[niveau]:
    print("  [ ]", obligation)
if niveau == "haut" and (projet["interagit_avec_public"] or projet["genere_contenu"]):
    print("  [ ] Obligations de transparence (en plus)")
PY,
                'explanations' => [
                    ['title' => 'Décrire le projet', 'explanation' => 'Le dictionnaire rassemble les faits qui déterminent le niveau de risque : les usages, l’interaction avec le public, la génération de contenus et les pratiques sensibles. Il sert aussi de trace écrite de la qualification.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Encoder la grille', 'explanation' => 'Deux ensembles listent les pratiques interdites et les domaines à haut risque, en version simplifiée. OBLIGATIONS associe à chaque niveau la liste des points à vérifier. Les noms en majuscules signalent des constantes, à mettre à jour quand les textes évoluent.', 'line_start' => 13, 'line_end' => 27],
                    ['title' => 'Classer', 'explanation' => 'La fonction teste les niveaux du plus grave au moins grave et s’arrête au premier qui s’applique. L’opérateur & calcule l’intersection entre les domaines à haut risque et les usages du projet : un ensemble non vide vaut vrai.', 'line_start' => 29, 'line_end' => 36],
                    ['title' => 'Produire le rapport', 'explanation' => 'Le rapport date la vérification, rappelle le niveau et affiche chaque obligation avec une case à cocher. Un système à haut risque qui interagit avec le public cumule les obligations de transparence.', 'line_start' => 38, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'usages', 'role' => 'Domaines d’utilisation du système, comparés à la liste des domaines à haut risque.', 'effect_if_increased' => 'Ajouter un usage sensible peut faire passer le projet au haut risque.', 'starting_value' => 'Les usages réels et prévisibles du système'],
                    ['name' => 'HAUT_RISQUE', 'role' => 'Liste simplifiée des domaines de l’annexe III du règlement.', 'effect_if_increased' => 'Une liste plus détaillée (sous-cas, exceptions) rapproche la grille du texte.', 'starting_value' => 'La liste de l’exemple, relue avec le service juridique'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'qualite-donnees',
        'title' => 'Qualité des données : complétude, exactitude, fraîcheur et règles de contrôle',
        'level' => 'debutant',
        'summary' => 'Mesurer la qualité d’un jeu de données avec des règles écrites une fois et rejouées à chaque livraison : complétude, validité, cohérence, unicité et fraîcheur.',
        'principle' => 'Une analyse n’est jamais meilleure que les données qui l’alimentent. La qualité se décrit selon plusieurs dimensions. La complétude : les valeurs attendues sont-elles renseignées ? La validité : les valeurs respectent-elles leur format et leur domaine (une quantité positive, une date réelle) ? L’exactitude et la cohérence : les valeurs sont-elles justes et compatibles entre elles (chiffre d’affaires égal à quantité fois prix) ? L’unicité : chaque fait est-il enregistré une seule fois ? La fraîcheur : les données sont-elles assez récentes pour l’usage prévu ? Plutôt que de vérifier à l’œil, on écrit ces exigences sous forme de règles explicites, chacune renvoyant vrai ou faux pour chaque ligne. On obtient un rapport chiffré, comparable d’une livraison à l’autre, et la liste des lignes à examiner. Ces règles se partagent avec les producteurs des données et peuvent bloquer un traitement automatique quand un seuil n’est pas atteint. L’exemple utilise ventes_magasins.csv, qui contient volontairement quelques valeurs manquantes.',
        'when_to_use' => [
            'À chaque réception de données, avant toute analyse ou tout réentraînement de modèle.',
            'Quand plusieurs équipes produisent et consomment les mêmes données et doivent s’accorder sur ce qui est acceptable.',
            'Pour suivre dans le temps la qualité d’une source et repérer une dégradation.',
        ],
        'when_to_avoid' => [
            'Ne corrigez pas automatiquement les lignes non conformes sans comprendre la cause : une règle violée signale parfois une erreur dans la règle elle-même.',
            'Des règles uniquement techniques ne disent pas si les données sont justes : l’exactitude demande souvent une comparaison avec une source de référence.',
            'Pour une exploration ponctuelle d’un petit fichier, un premier contact (fiche premier-contact-dataset) suffit avant d’écrire des règles.',
        ],
        'result_reading' => 'Le premier affichage donne la part de valeurs renseignées par colonne : la plupart valent 1, et les colonnes qui contiennent les 6 valeurs manquantes du fichier ont un taux un peu inférieur. Le rapport des règles indique, pour chacune, le nombre de lignes conformes et le taux de conformité. Attention : une valeur manquante rend la règle fausse (une comparaison avec NaN est fausse en pandas), donc une ligne incomplète apparaît aussi comme non conforme aux règles qui utilisent cette colonne. La règle de cohérence du chiffre d’affaires doit être respectée partout où les trois valeurs existent. Le nombre de doublons exacts doit être 0. La fraîcheur compare la dernière vente, qui date de mai 2025, à la date de contrôle choisie : le retard en jours se lit directement. En R, summary(controle) donne une ligne par règle avec les colonnes items, passes, fails, nNA et error : une règle en erreur signale une faute dans son écriture, les nNA comptent les lignes où la règle n’a pas pu être évaluée.',
        'report_sentence' => null,
        'common_errors' => [
            'Contrôler la qualité une seule fois au début du projet, alors que chaque nouvelle livraison peut être différente.',
            'Ne compter que les valeurs manquantes et oublier les valeurs présentes mais fausses (quantités négatives, dates impossibles).',
            'Supprimer silencieusement les lignes non conformes : le biais introduit n’est alors ni mesuré ni documenté.',
            'Écrire les règles dans un notebook personnel au lieu d’un fichier partagé et versionné avec le projet.',
        ],
        'program_part' => $partie,
        'visualization' => 'missing-values',
        'taxonomies' => ['domaine-ethique', 'domaine-preparation', 'objectif-detecter-anomalies', 'etape-explorer', 'etape-preparer', 'outil-pandas', 'outil-validate'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd

ventes = pd.read_csv("ventes_magasins.csv", sep=";", decimal=",", encoding="utf-8")
ventes["date"] = pd.to_datetime(ventes["date"], format="%d/%m/%Y", errors="coerce")

# 1. Complétude : part de valeurs renseignées par colonne.
print((1 - ventes.isna().mean()).round(3))

# 2. Règles de validité et de cohérence, une entrée par règle.
ecart = (ventes["chiffre_affaires"] - ventes["quantite"] * ventes["prix_unitaire"]).abs()
regles = {
    "quantite positive": ventes["quantite"] > 0,
    "prix positif": ventes["prix_unitaire"] > 0,
    "date valide": ventes["date"].notna(),
    "CA = quantite x prix (1 centime près)": ecart <= 0.01,
    "magasin renseigne": ventes["magasin"].notna(),
}
rapport = pd.DataFrame({
    "conformes": {nom: int(r.sum()) for nom, r in regles.items()},
    "taux": {nom: round(r.mean(), 3) for nom, r in regles.items()},
})
print(rapport)

# 3. Unicité : lignes entièrement en double.
print("Doublons exacts :", int(ventes.duplicated().sum()))

# 4. Fraîcheur : âge de la donnée la plus récente à la date du contrôle.
date_controle = pd.Timestamp("2025-06-30")
derniere = ventes["date"].max()
print("Dernière vente :", derniere.date(), "; retard :", (date_controle - derniere).days, "jours")

# 5. Lignes qui violent au moins une règle, à examiner avant l'analyse.
anomalie = ~pd.concat(regles, axis=1).all(axis=1)
print(ventes[anomalie])
PY,
                'explanations' => [
                    ['title' => 'Charger le fichier', 'explanation' => 'Le fichier utilise le point-virgule comme séparateur et la virgule comme décimale. errors="coerce" transforme une date illisible en valeur manquante (NaT) au lieu d’arrêter le programme, ce qui permet de la compter.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Mesurer la complétude', 'explanation' => 'isna().mean() donne la part de valeurs manquantes par colonne ; 1 moins cette part est le taux de complétude.', 'line_start' => 6, 'line_end' => 7],
                    ['title' => 'Écrire les règles', 'explanation' => 'Chaque règle est une série de booléens, une valeur par ligne. La règle de cohérence tolère un centime d’écart, à cause des arrondis. Le rapport compte les lignes conformes et calcule le taux de conformité de chaque règle.', 'line_start' => 9, 'line_end' => 22],
                    ['title' => 'Vérifier l’unicité', 'explanation' => 'duplicated marque les lignes identiques à une ligne précédente. Pour une unicité sur une clé (date, magasin, catégorie), passez subset=[...].', 'line_start' => 24, 'line_end' => 25],
                    ['title' => 'Mesurer la fraîcheur', 'explanation' => 'On compare la date la plus récente à une date de contrôle fixée ; dans un traitement régulier, on utilise la date du jour (pd.Timestamp.today()).', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Lister les anomalies', 'explanation' => 'pd.concat assemble les règles en colonnes, all(axis=1) vaut vrai si la ligne respecte toutes les règles, et ~ inverse le résultat pour garder les lignes à examiner.', 'line_start' => 32, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'Tolérance 0.01', 'role' => 'Écart accepté entre chiffre d’affaires et quantité fois prix.', 'effect_if_increased' => 'Une tolérance plus large masque de vraies erreurs de saisie.', 'starting_value' => '0.01 (un centime)'],
                    ['name' => 'date_controle', 'role' => 'Date à laquelle la fraîcheur est évaluée.', 'effect_if_increased' => 'Plus elle est tardive, plus le retard mesuré augmente.', 'starting_value' => 'La date du jour en production'],
                    ['name' => 'errors="coerce"', 'role' => 'Comportement face à une date illisible.', 'effect_if_increased' => '"raise" arrête le programme à la première erreur, utile pour un contrôle bloquant.', 'starting_value' => '"coerce" pour mesurer'],
                ],
            ],
            [
                'slug' => 'r-validate',
                'language' => 'r',
                'libraries' => ['validate'],
                'target_versions' => ['R 4.4', 'validate 1.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(validate))

ventes <- read.csv2("ventes_magasins.csv", fileEncoding = "UTF-8")
ventes$date <- as.Date(ventes$date, format = "%d/%m/%Y")

# Règles déclarées une fois, rejouées à chaque nouvelle livraison.
regles <- validator(
  quantite_positive = quantite > 0,
  prix_positif = prix_unitaire > 0,
  date_valide = !is.na(date),
  ca_coherent = abs(chiffre_affaires - quantite * prix_unitaire) <= 0.01,
  magasin_renseigne = !is.na(magasin),
  completude_ca = mean(!is.na(chiffre_affaires)) >= 0.95,
  fraicheur = max(date, na.rm = TRUE) >= as.Date("2025-06-01")
)

# Confronter les données aux règles et résumer.
controle <- confront(ventes, regles)
print(summary(controle))

# Lignes qui violent au moins une règle ligne à ligne (les 5 premières règles).
print(violating(ventes, regles[1:5]))
cat("Doublons exacts :", sum(duplicated(ventes)), "\n")
RCODE,
                'explanations' => [
                    ['title' => 'Charger les données', 'explanation' => 'read.csv2 lit directement le format français : point-virgule et virgule décimale. as.Date convertit les dates au format jour/mois/année.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Déclarer les règles', 'explanation' => 'validator reçoit des règles nommées écrites comme des expressions R. Les cinq premières sont évaluées ligne par ligne ; completude_ca et fraicheur portent sur tout le tableau et ne donnent qu’un résultat. Les règles peuvent aussi être rangées dans un fichier YAML partagé.', 'line_start' => 6, 'line_end' => 15],
                    ['title' => 'Confronter et résumer', 'explanation' => 'confront évalue chaque règle sur les données. summary renvoie une ligne par règle avec le nombre de cas évalués, réussis, échoués, non évaluables (NA) et les éventuelles erreurs d’écriture.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Extraire les lignes en anomalie', 'explanation' => 'violating renvoie les lignes qui enfreignent au moins une des règles données ; on se limite aux règles ligne à ligne. duplicated compte les lignes en double.', 'line_start' => 21, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'Seuil de complétude 0.95', 'role' => 'Part minimale de chiffres d’affaires renseignés.', 'effect_if_increased' => 'Un seuil plus exigeant fait échouer la règle plus souvent.', 'starting_value' => '0.95'],
                    ['name' => 'Date de fraîcheur', 'role' => 'Date avant laquelle la dernière vente est jugée trop ancienne.', 'effect_if_increased' => 'Une date plus récente rend la règle plus stricte.', 'starting_value' => 'Date du contrôle moins le délai de livraison prévu'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'documenter-modele-model-card',
        'title' => 'Documenter un modèle : model cards et datasheets',
        'level' => 'intermediaire',
        'summary' => 'Rédiger la fiche d’identité d’un modèle (usage prévu, données, métriques, limites, considérations éthiques) et la générer automatiquement en Markdown à partir du code d’entraînement.',
        'principle' => 'Un modèle livré sans documentation finit tôt ou tard utilisé hors de son domaine de validité. La model card (fiche de modèle), proposée par Mitchell et ses coauteurs en 2019, est un court document standardisé qui accompagne chaque modèle. Elle décrit : les détails du modèle (type, version, date, auteurs), l’usage prévu et les usages exclus, les données d’entraînement et d’évaluation, les métriques, idéalement par sous-groupe, les limites connues et les considérations éthiques. La datasheet (fiche de jeu de données, Gebru et coauteurs) fait de même pour un jeu de données : motivation, composition, processus de collecte, prétraitements, usages recommandés, distribution et maintenance. Générer la model card depuis le script d’entraînement garantit que les chiffres affichés sont ceux du modèle livré, et non des valeurs recopiées à la main. Cette documentation sert aussi les obligations de documentation technique du règlement européen sur l’IA pour les systèmes à haut risque.',
        'when_to_use' => [
            'À chaque mise à disposition d’un modèle à une autre équipe, à des clients ou sur un dépôt public (Hugging Face, registre MLflow).',
            'Quand le modèle prend part à des décisions sur des personnes et doit pouvoir être audité.',
            'Pour garder la mémoire d’un projet : pourquoi ce modèle, sur quelles données, avec quelles limites.',
        ],
        'when_to_avoid' => [
            'Pour un essai jetable qui ne sera jamais réutilisé, une note dans le journal d’expériences suffit.',
            'Ne vous contentez pas d’un modèle de document rempli de généralités : une fiche utile contient des chiffres, des exemples d’échec et des usages exclus précis.',
            'Ne remplacez pas le suivi en production par la fiche : elle décrit le modèle au moment de sa livraison, pas son comportement ultérieur.',
        ],
        'result_reading' => 'Le programme écrit model_card.md et affiche son contenu : un titre de niveau 1 puis une section de niveau 2 pour chaque rubrique. La section Détails du modèle contient la version de scikit-learn réellement utilisée et la date du jour ; la section Données indique 569 cas et 30 mesures ; la section Métriques donne l’exactitude, le rappel et la précision calculés sur l’échantillon de test : sur ce jeu, attendez-vous à des valeurs élevées, au-dessus de 0,9, ce qui ne dit rien de la performance sur une autre population. Relisez surtout les sections Usage prévu, Usages exclus et Limites : ce sont celles que les utilisateurs liront, et elles ne peuvent pas être calculées par le code.',
        'report_sentence' => null,
        'common_errors' => [
            'Recopier les métriques à la main : elles divergent vite du modèle réellement livré.',
            'Ne donner que des métriques globales, sans résultats par sous-groupe ni intervalle d’incertitude.',
            'Oublier les usages exclus : c’est la section qui évite le plus de mauvais usages.',
            'Ne pas mettre à jour la fiche à chaque nouvelle version du modèle.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'domaine-mlops', 'objectif-industrialiser', 'etape-deployer', 'outil-scikit-learn', 'outil-pandas'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn', 'pandas'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.5', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
from datetime import date
import pandas as pd
import sklearn
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, precision_score, recall_score
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

donnees = pd.read_csv("cancer_sein.csv")
X = donnees.drop(columns="diagnostic")
y = (donnees["diagnostic"] == "maligne").astype(int)
X_tr, X_te, y_tr, y_te = train_test_split(X, y, test_size=0.25, random_state=42, stratify=y)
modele = make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000)).fit(X_tr, y_tr)
pred = modele.predict(X_te)

# Contenu de la fiche du modèle (model card), calculé ou rédigé.
carte = {
    "Détails du modèle": f"Régression logistique standardisée, scikit-learn {sklearn.__version__}, version 1.0 du {date.today():%d/%m/%Y}.",
    "Usage prévu": "Support pédagogique d'aide au tri de dossiers ; la décision reste prise par un médecin.",
    "Usages exclus": "Diagnostic automatique sans contrôle humain ; populations absentes des données.",
    "Données": f"cancer_sein.csv (Wisconsin), {len(donnees)} cas, {X.shape[1]} mesures ; test : {len(X_te)} cas.",
    "Métriques": (f"exactitude {accuracy_score(y_te, pred):.3f}, rappel (sensibilité) "
                  f"{recall_score(y_te, pred):.3f}, précision {precision_score(y_te, pred):.3f}."),
    "Limites": "Jeu ancien, petit et d'une seule origine ; ni âge ni origine des patientes : pas d'analyse par sous-groupe.",
    "Considérations éthiques": "Un faux négatif retarde un traitement : le seuil de décision doit privilégier le rappel.",
}

# Écriture de la fiche en Markdown.
lignes = ["# Fiche du modèle : détection de tumeurs malignes", ""]
for titre, contenu in carte.items():
    lignes += [f"## {titre}", "", contenu, ""]
with open("model_card.md", "w", encoding="utf-8") as f:
    f.write("\n".join(lignes))
print("\n".join(lignes))
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'On importe sklearn lui-même pour lire sa version, et date pour dater la fiche.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Entraîner le modèle documenté', 'explanation' => 'Le modèle est une régression logistique précédée d’une standardisation, entraînée sur 75 % des cas. La classe positive est « maligne ».', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Rassembler le contenu', 'explanation' => 'Le dictionnaire suit les rubriques d’une model card. Les éléments chiffrés (version, taille des données, métriques) sont calculés par le code ; les autres sont rédigés par l’équipe et relus à chaque version.', 'line_start' => 17, 'line_end' => 27],
                    ['title' => 'Écrire le fichier Markdown', 'explanation' => 'Chaque rubrique devient un titre de niveau 2 suivi de son texte. Le fichier est écrit en UTF-8 pour conserver les accents, puis affiché. Il peut être versionné avec le code ou déposé à côté du modèle dans un registre.', 'line_start' => 29, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'Rubriques de carte', 'role' => 'Sections de la fiche.', 'effect_if_increased' => 'Ajouter « Résultats par sous-groupe » et « Contact » rend la fiche plus complète.', 'starting_value' => 'Les sept rubriques de l’exemple'],
                    ['name' => 'Métriques', 'role' => 'Indicateurs de performance reportés.', 'effect_if_increased' => 'Ajouter des intervalles de confiance (bootstrap) rend les chiffres plus honnêtes.', 'starting_value' => 'Les métriques choisies pour le problème, ici le rappel en priorité'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'reproductibilite-graines-versions',
        'title' => 'Reproductibilité : graines, versions et environnements',
        'level' => 'debutant',
        'summary' => 'Obtenir les mêmes résultats en relançant une analyse, sur votre machine ou une autre : fixer les graines, noter les versions, figer l’environnement et vérifier les données.',
        'principle' => 'Un résultat que personne ne peut retrouver, pas même son auteur six mois plus tard, n’inspire pas confiance. Quatre sources de variation sont à maîtriser. Le hasard : découpage entraînement-test, initialisation d’un modèle, tirages de bootstrap ; on fixe une graine (seed) pour chaque générateur utilisé. Les versions : une mise à jour de librairie peut changer un paramètre par défaut et donc un résultat ; on enregistre les versions exactes. L’environnement : on isole les librairies de chaque projet (environnement virtuel Python, renv en R) et l’on fige leur liste dans un fichier (requirements.txt, renv.lock) que d’autres peuvent réinstaller. Les données : un fichier modifié sans prévenir change tout ; une empreinte (hash) du fichier permet de vérifier qu’on travaille sur la même version. Même avec tout cela, certains calculs restent légèrement variables (calcul parallèle, cartes graphiques), et une petite différence dans la dernière décimale n’est pas une erreur.',
        'when_to_use' => [
            'Dans tout projet dont les résultats seront communiqués, relus ou repris par quelqu’un d’autre.',
            'Avant de comparer deux modèles : sans graine fixée, la différence peut venir du hasard du découpage.',
            'Avant de livrer un rapport ou de mettre un modèle en production.',
        ],
        'when_to_avoid' => [
            'Ne choisissez pas la graine qui donne le meilleur résultat : c’est une forme de surapprentissage ; évaluez plutôt la variabilité sur plusieurs graines.',
            'Ne figez pas pour toujours de vieilles versions sans les mettre à jour : planifiez des mises à jour contrôlées, avec des tests.',
            'Pour un essai rapide jetable, un environnement complet est superflu ; une graine suffit.',
        ],
        'result_reading' => 'Le premier tirage affiché doit être identique à chaque exécution : c’est la preuve que la graine est bien prise en compte. Le fichier environnement.json contient la version de Python, le système, les versions de numpy, pandas et scikit-learn, la graine et l’empreinte SHA-256 de iris.csv : une suite de 64 caractères hexadécimaux qui change dès qu’un seul octet du fichier change. En R, la valeur imprimée par rnorm doit elle aussi être identique d’une exécution à l’autre, session_info.txt contient la sortie complète de sessionInfo, et renv::status() indique si les packages installés correspondent au fichier renv.lock (ou que le projet n’utilise pas encore renv).',
        'report_sentence' => null,
        'common_errors' => [
            'Fixer la graine de NumPy mais oublier celle de random, de scikit-learn (random_state) ou du framework de deep learning.',
            'Installer les librairies dans l’environnement global et ne plus savoir quelles versions ont produit les résultats.',
            'Partager un notebook exécuté dans le désordre : relancez-le entièrement du début avant de le diffuser.',
            'Lire un fichier de données qui a changé depuis l’analyse sans s’en apercevoir : enregistrez son empreinte.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'domaine-mlops', 'objectif-industrialiser', 'etape-preparer', 'outil-numpy', 'outil-scikit-learn', 'outil-renv', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['numpy', 'scikit-learn', 'hashlib', 'json'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1', 'scikit-learn 1.5'],
                'executed' => false,
                'code' => <<<'PY'
import hashlib
import json
import platform
import random
import sys
from importlib.metadata import version
import numpy as np
from sklearn.model_selection import train_test_split

# 1. Fixer toutes les sources de hasard au même endroit.
GRAINE = 42
random.seed(GRAINE)
rng = np.random.default_rng(GRAINE)
X = rng.normal(size=(100, 3))
X_tr, X_te = train_test_split(X, test_size=0.2, random_state=GRAINE)
print("Premier tirage :", np.round(X[0], 3))

# 2. Empreinte du fichier de données : détecte toute modification silencieuse.
with open("iris.csv", "rb") as f:
    empreinte = hashlib.sha256(f.read()).hexdigest()

# 3. Noter l'environnement d'exécution dans un fichier joint aux résultats.
environnement = {
    "python": sys.version.split()[0],
    "systeme": platform.platform(),
    "paquets": {p: version(p) for p in ["numpy", "pandas", "scikit-learn"]},
    "graine": GRAINE,
    "donnees": {"fichier": "iris.csv", "sha256": empreinte},
}
with open("environnement.json", "w", encoding="utf-8") as f:
    json.dump(environnement, f, indent=2, ensure_ascii=False)
print(json.dumps(environnement, indent=2, ensure_ascii=False))

# 4. Figer les versions exactes, à lancer dans un terminal :
#    python -m pip freeze > requirements.txt
#    puis sur une autre machine : python -m venv .venv, activer, python -m pip install -r requirements.txt
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 'Tout vient de la bibliothèque standard, sauf NumPy et scikit-learn. importlib.metadata.version lit la version installée d’un paquet.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Fixer les graines', 'explanation' => 'La graine est définie une seule fois, en constante, puis transmise à chaque source de hasard : le module random, le générateur NumPy et le random_state de scikit-learn. Le premier tirage affiché permet de vérifier la reproductibilité.', 'line_start' => 10, 'line_end' => 16],
                    ['title' => 'Calculer l’empreinte des données', 'explanation' => 'Le fichier est lu en binaire (« rb ») et haché en SHA-256. Deux fichiers ayant la même empreinte sont identiques.', 'line_start' => 18, 'line_end' => 20],
                    ['title' => 'Enregistrer l’environnement', 'explanation' => 'Le dictionnaire réunit version de Python, système, versions des paquets, graine et empreinte. json.dump l’écrit dans un fichier lisible ; ensure_ascii=False garde les accents.', 'line_start' => 22, 'line_end' => 32],
                    ['title' => 'Figer et recréer l’environnement', 'explanation' => 'pip freeze écrit la liste exacte des paquets installés et de leurs versions. Sur une autre machine, on crée un environnement virtuel vierge et l’on y installe cette liste. uv ou conda offrent des fichiers de verrouillage équivalents.', 'line_start' => 34, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'GRAINE', 'role' => 'Valeur de départ commune à tous les générateurs aléatoires.', 'effect_if_increased' => 'La valeur elle-même n’a aucune importance ; seule compte sa constance.', 'starting_value' => '42'],
                    ['name' => 'Liste des paquets', 'role' => 'Paquets dont la version est enregistrée.', 'effect_if_increased' => 'Ajouter tous les paquets importés rend la trace plus complète.', 'starting_value' => 'Les paquets importés par le projet'],
                ],
            ],
            [
                'slug' => 'r-renv',
                'language' => 'r',
                'libraries' => ['renv', 'tools'],
                'target_versions' => ['R 4.4', 'renv 1.0'],
                'executed' => false,
                'code' => <<<'RCODE'
# 1. Fixer le hasard, y compris l'algorithme de tirage.
RNGkind("Mersenne-Twister", "Inversion", "Rejection")
set.seed(42)
x <- rnorm(3)
print(round(x, 3))

# 2. Empreinte du fichier de données.
empreinte <- unname(tools::md5sum("iris.csv"))
cat("Empreinte MD5 de iris.csv :", empreinte, "\n")

# 3. Noter l'environnement : version de R, système, packages chargés.
info <- sessionInfo()
print(info$R.version$version.string)
writeLines(capture.output(info), "session_info.txt")
cat("Version de ggplot2 :", as.character(packageVersion("ggplot2")), "\n")

# 4. Figer les versions des packages du projet avec renv (une fois par projet) :
# renv::init()       crée une bibliothèque propre au projet et le fichier renv.lock
# renv::snapshot()   enregistre les versions après chaque installation
# renv::restore()    réinstalle exactement ces versions sur une autre machine
if (requireNamespace("renv", quietly = TRUE)) {
  renv::status()
}
RCODE,
                'explanations' => [
                    ['title' => 'Fixer le hasard', 'explanation' => 'RNGkind précise l’algorithme du générateur et la méthode d’échantillonnage : la valeur par défaut de sample a changé en R 3.6, ce qui rendait d’anciens résultats impossibles à retrouver. set.seed fixe ensuite la graine.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Empreinte des données', 'explanation' => 'tools::md5sum calcule l’empreinte MD5 du fichier, suffisante pour détecter une modification involontaire. unname retire le nom du fichier du résultat.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Noter l’environnement', 'explanation' => 'sessionInfo décrit la version de R, le système, les paramètres régionaux et les packages chargés avec leur version. capture.output transforme cet affichage en texte, que writeLines enregistre. packageVersion donne la version d’un package précis.', 'line_start' => 11, 'line_end' => 15],
                    ['title' => 'Figer avec renv', 'explanation' => 'Les commentaires rappellent le cycle de renv : init une fois, snapshot après chaque installation, restore sur une autre machine. requireNamespace vérifie que renv est installé avant d’appeler status, qui compare les packages installés au fichier renv.lock.', 'line_start' => 17, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'RNGkind', 'role' => 'Algorithmes du générateur aléatoire.', 'effect_if_increased' => 'sample.kind = "Rounding" reproduit les tirages des versions de R antérieures à 3.6.', 'starting_value' => '"Mersenne-Twister", "Inversion", "Rejection"'],
                    ['name' => 'renv.lock', 'role' => 'Fichier qui liste les versions exactes des packages du projet.', 'effect_if_increased' => 'Le versionner avec le code permet à chacun de recréer le même environnement.', 'starting_value' => 'Créé par renv::init(), mis à jour par renv::snapshot()'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'ia-sans-exposer-donnees',
        'title' => 'Utiliser l’IA générative sans exposer les données',
        'level' => 'debutant',
        'summary' => 'Profiter d’un modèle de langage sans lui confier de données personnelles ou confidentielles : filtrer avant l’envoi, envoyer un schéma ou des données synthétiques, préférer un modèle local.',
        'principle' => 'Coller un extrait de base clients dans un assistant d’IA en ligne revient à transmettre ces données à un tiers : elles peuvent être conservées, consultées par le fournisseur ou utilisées pour entraîner de futurs modèles selon les conditions d’utilisation. Pour des données personnelles, c’est un transfert soumis au RGPD ; pour des données confidentielles, c’est une fuite potentielle. Trois habitudes réduisent fortement le risque. Filtrer avant l’envoi : remplacer automatiquement les e-mails, téléphones, IBAN, numéros de client et noms connus par des étiquettes ([EMAIL], [NOM]). Envoyer la structure plutôt que le contenu : pour obtenir du code, le modèle n’a besoin que des noms et types de colonnes et de quelques lignes synthétiques, pas des vraies données. Utiliser un modèle local (par exemple avec Ollama) ou un service validé par l’organisation, avec un contrat adapté, pour les traitements sur données réelles. Le filtrage par expressions régulières n’est jamais parfait : il complète une règle simple, ne rien envoyer que l’on ne publierait pas.',
        'when_to_use' => [
            'Vous voulez faire résumer, classer ou reformuler des textes qui contiennent des informations sur des personnes.',
            'Vous demandez à un assistant d’écrire du code pour un jeu de données confidentiel.',
            'Votre organisation n’a pas validé d’outil d’IA en ligne pour les données de travail.',
        ],
        'when_to_avoid' => [
            'Les textes sont des données sensibles (santé, justice) : même filtrés, ils peuvent permettre une réidentification ; traitez-les uniquement en local ou dans un environnement agréé.',
            'Le filtrage est utilisé comme seule garantie : des noms inconnus, des fautes de frappe ou des formats inattendus passent à travers.',
            'La tâche n’a pas besoin d’IA générative : une règle, une requête SQL ou un modèle classique entraîné en interne n’expose rien.',
        ],
        'result_reading' => 'Le texte filtré affiché doit contenir des étiquettes à la place des informations personnelles : « je suis [NOM], client n° [NUMERO_CLIENT]. Mon IBAN [IBAN] … au [TELEPHONE] ou à [EMAIL] ». Si une donnée apparaît encore en clair, le motif correspondant est à corriger avant tout envoi. La dernière ligne affiche la réponse du modèle local : un résumé en une phrase et une proposition de code pandas, dont le contenu varie d’une exécution à l’autre. Si une erreur de connexion apparaît, le serveur Ollama n’est pas lancé ou le modèle n’a pas été téléchargé (ollama pull mistral). Aucune donnée ne quitte la machine : l’adresse localhost désigne votre propre ordinateur.',
        'report_sentence' => null,
        'common_errors' => [
            'Coller un export complet de base dans un assistant en ligne pour « gagner du temps ».',
            'Croire qu’un fournisseur n’utilise pas les données parce que l’option n’est pas visible : lisez les conditions et les réglages de conservation.',
            'Filtrer les e-mails mais oublier les identifiants internes, les noms dans le texte libre ou les pièces jointes.',
            'Envoyer de « fausses » données obtenues en mélangeant légèrement les vraies : des lignes réelles restent reconnaissables ; utilisez de vraies données synthétiques.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-ethique', 'domaine-ia-generative', 'objectif-traiter-texte', 'etape-preparer', 'outil-pandas', 'outil-ollama'],
        'variants' => [
            [
                'slug' => 'python-ollama',
                'language' => 'python',
                'libraries' => ['re', 'urllib', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'pandas 2.2', 'Ollama 0.5'],
                'executed' => false,
                'code' => <<<'PY'
import json
import re
import urllib.request
import numpy as np
import pandas as pd

# Message d'un client fictif que l'on voudrait faire résumer par un modèle de langage.
texte = ("Bonjour, je suis Alice Martin, client n° 48213. Mon IBAN FR76 3000 6000 0112 3456 7890 189 "
         "a été débité deux fois. Rappelez-moi au 06 12 34 56 78 ou à alice.martin@exemple.fr.")

# 1. Filtrer avant l'envoi : remplacer les données personnelles par des étiquettes.
motifs = {
    "[EMAIL]": r"[\w.+-]+@[\w-]+\.[\w.]*\w",
    "[IBAN]": r"\bFR\d{2}(?:\s?\d{4}){5}\s?\d{3}\b",
    "[TELEPHONE]": r"\b0[1-9](?:[\s.]?\d{2}){4}\b",
    "[NUMERO_CLIENT]": r"(?<=n° )\d+",
}
for etiquette, motif in motifs.items():
    texte = re.sub(motif, etiquette, texte)
for nom in ["Alice Martin"]:          # noms connus, issus de la base clients
    texte = texte.replace(nom, "[NOM]")
print(texte)

# 2. Pour obtenir du code : envoyer le schéma et des lignes synthétiques, pas les vraies.
rng = np.random.default_rng(42)
synthetique = pd.DataFrame({
    "age": rng.integers(18, 80, 5),
    "ville": rng.choice(["Lyon", "Paris", "Lille"], 5),
    "panier": rng.normal(40, 15, 5).round(2),
})
schema = {colonne: str(type_) for colonne, type_ in synthetique.dtypes.items()}

# 3. Interroger un modèle local (Ollama) : les données ne quittent pas la machine.
consigne = (f"Résume ce message en une phrase : {texte}\n"
            f"Puis écris du code pandas qui calcule le panier moyen par ville pour un tableau "
            f"de schéma {schema}, par exemple :\n{synthetique.to_csv(index=False)}")
requete = urllib.request.Request(
    "http://localhost:11434/api/generate",
    data=json.dumps({"model": "mistral", "prompt": consigne, "stream": False}).encode("utf-8"),
    headers={"Content-Type": "application/json"},
)
with urllib.request.urlopen(requete, timeout=120) as reponse:
    print(json.loads(reponse.read())["response"])
PY,
                'explanations' => [
                    ['title' => 'Importer', 'explanation' => 're applique les expressions régulières, urllib.request envoie la requête HTTP au serveur local sans librairie supplémentaire, json code et décode les messages.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Un texte à protéger', 'explanation' => 'Le message fictif contient un nom, un numéro de client, un IBAN, un téléphone et un e-mail : exactement ce qu’il ne faut pas envoyer tel quel.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Filtrer avant l’envoi', 'explanation' => 'Chaque motif repère un type de donnée et re.sub le remplace par une étiquette. L’ordre compte : l’e-mail est traité en premier pour que ses chiffres ne soient pas pris pour autre chose. (?<=n° ) est une assertion arrière : le nombre n’est remplacé que s’il suit « n° ». Les noms ne se devinent pas par motif ; on remplace ceux qui sont connus dans la base.', 'line_start' => 11, 'line_end' => 22],
                    ['title' => 'Préparer un exemple synthétique', 'explanation' => 'Pour faire écrire du code, le modèle a besoin des noms et types de colonnes et de quelques lignes plausibles, tirées au hasard ici. Aucune vraie ligne n’est transmise.', 'line_start' => 24, 'line_end' => 31],
                    ['title' => 'Interroger le modèle local', 'explanation' => 'Ollama expose une API sur le port 11434 de la machine. La requête POST contient le nom du modèle, la consigne et stream à False pour recevoir la réponse en une fois. timeout évite d’attendre indéfiniment ; le champ response contient le texte généré.', 'line_start' => 33, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'motifs', 'role' => 'Expressions régulières des données à masquer.', 'effect_if_increased' => 'Plus de motifs (NIR, adresses, plaques) masquent plus, avec un risque de masquer des informations utiles.', 'starting_value' => 'E-mail, téléphone, IBAN, identifiants internes'],
                    ['name' => 'model', 'role' => 'Modèle local interrogé par Ollama.', 'effect_if_increased' => 'Un modèle plus grand répond mieux mais demande plus de mémoire.', 'starting_value' => '"mistral" ou un autre modèle de 7 à 8 milliards de paramètres'],
                    ['name' => 'timeout', 'role' => 'Durée maximale d’attente de la réponse, en secondes.', 'effect_if_increased' => 'Une valeur plus grande laisse le temps à un modèle lent sur processeur.', 'starting_value' => '120'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['rgpd-data-scientist', 'premier-contact-dataset', 'precedente'],
    ['rgpd-data-scientist', 'anonymisation-pseudonymisation', 'suivante'],
    ['rgpd-data-scientist', 'reglement-europeen-ia', 'alternative'],
    ['anonymisation-pseudonymisation', 'rgpd-data-scientist', 'precedente'],
    ['anonymisation-pseudonymisation', 'confidentialite-differentielle', 'suivante'],
    ['anonymisation-pseudonymisation', 'donnees-synthetiques', 'alternative'],
    ['confidentialite-differentielle', 'anonymisation-pseudonymisation', 'precedente'],
    ['confidentialite-differentielle', 'lois-probabilite', 'precedente'],
    ['confidentialite-differentielle', 'donnees-synthetiques', 'alternative'],
    ['biais-equite-modeles', 'matrice-confusion-metriques', 'precedente'],
    ['biais-equite-modeles', 'regression-logistique', 'precedente'],
    ['biais-equite-modeles', 'documenter-modele-model-card', 'suivante'],
    ['biais-equite-modeles', 'calibration-probabilites', 'alternative'],
    ['reglement-europeen-ia', 'rgpd-data-scientist', 'precedente'],
    ['reglement-europeen-ia', 'biais-equite-modeles', 'suivante'],
    ['reglement-europeen-ia', 'documenter-modele-model-card', 'suivante'],
    ['qualite-donnees', 'premier-contact-dataset', 'precedente'],
    ['qualite-donnees', 'valeurs-manquantes-diagnostic', 'alternative'],
    ['qualite-donnees', 'doublons-incoherences', 'alternative'],
    ['qualite-donnees', 'tests-data-science', 'suivante'],
    ['documenter-modele-model-card', 'biais-equite-modeles', 'precedente'],
    ['documenter-modele-model-card', 'exporter-donnees-modeles', 'precedente'],
    ['documenter-modele-model-card', 'suivi-experiences-mlflow', 'alternative'],
    ['reproductibilite-graines-versions', 'environnement-travail-python-r', 'precedente'],
    ['reproductibilite-graines-versions', 'environnements-reproductibles', 'suivante'],
    ['reproductibilite-graines-versions', 'notebooks-rapports-reproductibles', 'alternative'],
    ['reproductibilite-graines-versions', 'git-github-donnees', 'alternative'],
    ['ia-sans-exposer-donnees', 'rgpd-data-scientist', 'precedente'],
    ['ia-sans-exposer-donnees', 'llm-local-ollama', 'suivante'],
    ['ia-sans-exposer-donnees', 'donnees-synthetiques', 'alternative'],
    ['ia-sans-exposer-donnees', 'prompt-engineering', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
