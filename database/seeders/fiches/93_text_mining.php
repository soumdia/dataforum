<?php

// Lot 93 : text mining (corpus, matrice documents-termes, fréquences, cooccurrences,
// sentiment, similarité, AFC et Reinert, extraction d'informations), huit fiches.
// Code non exécuté : quanteda, spaCy, KeyBERT, wordcloud, networkx, igraph, syuzhet,
// rainette et udpipe ne sont pas tous installés sur la machine de vérification.
// Corpus commun : neuf courtes dépêches fictives en français (sport, économie, climat),
// créées dans le code ; la première fiche utilise des extraits d'œuvres du domaine public.
// Les outils nouveaux de ce lot sont déclarés dans 92_web_scraping.php.

$partie = 'Partie 24 : Text mining et réseaux de neurones sur graphes';

$fiches = [
    [
        'slug' => 'text-mining-constituer-corpus',
        'title' => 'Constituer un corpus : importer des textes, métadonnées, encodage',
        'level' => 'debutant',
        'summary' => 'Rassembler des textes en un corpus exploitable : lire un dossier de fichiers, détecter leur encodage, tirer les métadonnées du nom de fichier et ranger le tout dans un tableau.',
        'principle' => 'En text mining (fouille de textes), le corpus est l’ensemble des textes étudiés, accompagnés de leurs métadonnées : auteur, date, source, catégorie. Ces métadonnées sont aussi importantes que les textes, car l’analyse consiste souvent à comparer des groupes (auteurs, années, rubriques). Un corpus se construit en trois temps. On importe les textes, souvent un fichier par document ; il faut alors connaître leur encodage, c’est-à-dire la façon dont les caractères sont écrits en octets : UTF-8 aujourd’hui, mais encore Windows-1252 dans de vieux fichiers, et un mauvais choix abîme tous les accents. On associe ensuite à chaque texte ses métadonnées, ici tirées du nom de fichier construit selon une règle fixe (auteur_titre_année). On range enfin le tout dans un tableau, une ligne par document, que l’on enregistre en UTF-8 pour toute la suite. Les textes utilisés ici sont des extraits d’œuvres du domaine public (La Fontaine, Hugo, Baudelaire, Verlaine) ; pour des textes collectés sur le web, respectez les règles vues dans la partie sur le web scraping (droit d’auteur, données personnelles).',
        'when_to_use' => [
            'Au début de tout projet d’analyse de textes : réponses ouvertes d’une enquête, articles, discours, avis, romans.',
            'Quand les textes arrivent sous forme de nombreux fichiers dont il faut garder la provenance.',
            'Quand des accents apparaissent abîmés (Ã©) ou que la lecture d’un fichier échoue à cause de l’encodage.',
        ],
        'when_to_avoid' => [
            'Si les textes sont déjà dans une colonne d’un fichier CSV propre : lisez-le directement avec read_csv ou read.csv en précisant l’encodage.',
            'Pour des PDF ou des documents scannés : il faut d’abord extraire le texte (pdftotext, reconnaissance de caractères), une étape à part.',
            'Si les textes contiennent des données personnelles (entretiens, courriels) : pseudonymisez-les avant de constituer le corpus.',
        ],
        'result_reading' => 'Le tableau affiché a 4 lignes, une par texte, rangées dans l’ordre alphabétique des fichiers (Baudelaire, Hugo, La Fontaine, Verlaine). La colonne encodage doit indiquer cp1252 (ou windows-1252 en R) pour le texte de Baudelaire, écrit volontairement dans cet encodage, et UTF-8 pour les autres : c’est la preuve que la détection a fonctionné. Les colonnes auteur, titre et année viennent du nom des fichiers. Le nombre de mots est petit (de 6 à 15 environ) : ce sont des extraits. En R, summary(corp) affiche pour chaque texte le nombre de types (mots différents), de jetons et de phrases, suivis des métadonnées ; docvars montre les métadonnées seules. Si des accents apparaissent sous la forme Ã© ou �, l’encodage a été mal deviné : vérifiez le fichier avec un éditeur qui indique son encodage.',
        'report_sentence' => null,
        'common_errors' => [
            'Lire tous les fichiers en supposant un seul encodage : un seul fichier en Windows-1252 suffit à faire planter la lecture ou à abîmer ses accents.',
            'Perdre les métadonnées en ne gardant que le texte : sans auteur ni date, impossible ensuite de comparer des groupes.',
            'Nommer les fichiers sans règle (« texte final v2.txt ») : choisissez un format fixe et sans espace, comme auteur_titre_annee.txt.',
            'Oublier la normalisation Unicode : « é » peut être stocké en un ou deux caractères, et deux mots identiques à l’écran deviennent différents pour l’ordinateur.',
            'Enregistrer le tableau final dans un autre encodage qu’UTF-8 : le problème reviendra à la prochaine lecture.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-charger', 'outil-pandas', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-pandas',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import unicodedata
from pathlib import Path

import pandas as pd

# Extraits d'œuvres du domaine public, écrits ici dans des fichiers pour l'exemple.
dossier = Path("corpus")
dossier.mkdir(exist_ok=True)
textes = {
    "lafontaine_corbeau-renard_1668.txt": ("Maître Corbeau, sur un arbre perché,\nTenait en son bec un fromage.", "utf-8"),
    "hugo_demain-des-l-aube_1856.txt": ("Demain, dès l'aube, à l'heure où blanchit la campagne,\nJe partirai.", "utf-8"),
    "baudelaire_albatros_1857.txt": ("Souvent, pour s'amuser, les hommes d'équipage\nPrennent des albatros, vastes oiseaux des mers.", "cp1252"),
    "verlaine_chanson-automne_1866.txt": ("Les sanglots longs\nDes violons\nDe l'automne\nBlessent mon cœur\nD'une langueur\nMonotone.", "utf-8"),
}
for nom, (texte, encodage) in textes.items():
    (dossier / nom).write_text(texte, encoding=encodage)

def lire(chemin):
    """Essaie UTF-8, puis Windows-1252 (fichiers Windows anciens)."""
    for encodage in ("utf-8", "cp1252"):
        try:
            return chemin.read_text(encoding=encodage), encodage
        except UnicodeDecodeError:
            continue
    raise ValueError(f"Encodage inconnu : {chemin}")

lignes = []
for chemin in sorted(dossier.glob("*.txt")):
    texte, encodage = lire(chemin)
    auteur, titre, annee = chemin.stem.split("_")          # métadonnées tirées du nom
    texte = unicodedata.normalize("NFC", texte).replace("\n", " ")
    lignes.append({"doc_id": chemin.stem, "auteur": auteur, "titre": titre.replace("-", " "),
                   "annee": int(annee), "encodage": encodage, "texte": texte})

corpus = pd.DataFrame(lignes)
corpus["n_caracteres"] = corpus["texte"].str.len()
corpus["n_mots"] = corpus["texte"].str.split().str.len()
print(corpus[["auteur", "titre", "annee", "encodage", "n_mots"]])
corpus.to_csv("corpus.csv", index=False, encoding="utf-8")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'pathlib manipule les chemins de fichiers de façon lisible, unicodedata normalise les caractères accentués, pandas range le corpus.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Créer des fichiers d’exemple', 'explanation' => 'Pour que l’exemple soit complet, on écrit quatre extraits dans un dossier corpus. Chaque nom suit la règle auteur_titre_annee.txt. Le texte de Baudelaire est écrit en cp1252 (Windows-1252) pour simuler un vieux fichier ; dans un vrai projet, les fichiers existent déjà et cette partie disparaît.', 'line_start' => 6, 'line_end' => 16],
                    ['title' => 'Lire en devinant l’encodage', 'explanation' => 'La fonction essaie d’abord UTF-8, l’encodage le plus courant et le plus strict : un fichier Windows-1252 accentué n’est pas un UTF-8 valide et provoque une erreur. On essaie alors cp1252. La fonction renvoie le texte et l’encodage retenu, pour garder une trace.', 'line_start' => 18, 'line_end' => 25],
                    ['title' => 'Associer textes et métadonnées', 'explanation' => 'glob liste les fichiers .txt, sorted fixe leur ordre. stem donne le nom sans extension, que split("_") découpe en auteur, titre et année. NFC impose une seule représentation de chaque caractère accentué ; les retours à la ligne des vers deviennent des espaces.', 'line_start' => 27, 'line_end' => 33],
                    ['title' => 'Ranger, décrire et enregistrer', 'explanation' => 'Une ligne par document. On ajoute deux mesures de longueur (caractères, mots séparés par des espaces), on affiche les métadonnées, puis on enregistre le corpus en UTF-8 pour les étapes suivantes.', 'line_start' => 35, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'encoding', 'role' => 'Encodage utilisé pour lire ou écrire un fichier texte.', 'effect_if_increased' => 'Ajouter "latin-1" en dernier recours lit n’importe quel fichier sans erreur, mais peut produire des caractères faux sans prévenir.', 'starting_value' => '"utf-8", puis "cp1252"'],
                    ['name' => '"NFC"', 'role' => 'Forme de normalisation Unicode.', 'effect_if_increased' => '"NFKC" remplace aussi les ligatures et caractères de compatibilité.', 'starting_value' => '"NFC"'],
                    ['name' => 'split("_")', 'role' => 'Règle de découpage du nom de fichier en métadonnées.', 'effect_if_increased' => 'Un nom qui contient un tiret bas de trop casse le découpage : vérifiez le nombre de morceaux.', 'starting_value' => 'auteur_titre_annee'],
                ],
            ],
            [
                'slug' => 'r-quanteda',
                'language' => 'r',
                'libraries' => ['quanteda'],
                'target_versions' => ['R 4.4', 'quanteda 4.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(quanteda))

# Extraits d'œuvres du domaine public, écrits ici dans des fichiers pour l'exemple.
dir.create("corpus", showWarnings = FALSE)
textes <- c(
  "lafontaine_corbeau-renard_1668" = "Maître Corbeau, sur un arbre perché,\nTenait en son bec un fromage.",
  "hugo_demain-des-l-aube_1856" = "Demain, dès l'aube, à l'heure où blanchit la campagne,\nJe partirai.",
  "baudelaire_albatros_1857" = "Souvent, pour s'amuser, les hommes d'équipage\nPrennent des albatros, vastes oiseaux des mers.",
  "verlaine_chanson-automne_1866" = "Les sanglots longs\nDes violons\nDe l'automne\nBlessent mon cœur\nD'une langueur\nMonotone."
)
for (nom in names(textes)) {
  encodage <- if (grepl("baudelaire", nom)) "windows-1252" else "UTF-8"   # un fichier « Windows »
  writeBin(charToRaw(iconv(textes[[nom]], "UTF-8", encodage)), file.path("corpus", paste0(nom, ".txt")))
}

lire <- function(chemin) {
  brut <- rawToChar(readBin(chemin, "raw", file.size(chemin)))
  if (validUTF8(brut)) {
    Encoding(brut) <- "UTF-8"
    return(c(texte = brut, encodage = "UTF-8"))
  }
  c(texte = iconv(brut, "windows-1252", "UTF-8"), encodage = "windows-1252")
}

fichiers <- sort(list.files("corpus", pattern = "\\.txt$", full.names = TRUE))
noms <- tools::file_path_sans_ext(basename(fichiers))
lus <- t(sapply(fichiers, lire))
meta <- do.call(rbind, strsplit(noms, "_"))
docs <- data.frame(doc_id = noms, auteur = meta[, 1], titre = gsub("-", " ", meta[, 2]),
                   annee = as.integer(meta[, 3]), encodage = lus[, "encodage"],
                   texte = gsub("\n", " ", lus[, "texte"]))

corp <- corpus(docs, text_field = "texte")        # les autres colonnes deviennent des docvars
print(summary(corp))
print(docvars(corp))
print(ntoken(tokens(corp, remove_punct = TRUE)))
saveRDS(corp, "corpus.rds")
RCODE,
                'explanations' => [
                    ['title' => 'Charger quanteda', 'explanation' => 'quanteda est le package R de référence pour l’analyse quantitative de textes : corpus, jetons, matrices documents-termes.', 'line_start' => 1, 'line_end' => 1],
                    ['title' => 'Créer des fichiers d’exemple', 'explanation' => 'Quatre extraits du domaine public sont écrits dans un dossier, avec la règle de nommage auteur_titre_annee. iconv convertit le texte de Baudelaire en Windows-1252 et writeBin écrit les octets tels quels, pour simuler un vieux fichier.', 'line_start' => 3, 'line_end' => 14],
                    ['title' => 'Lire en vérifiant l’encodage', 'explanation' => 'Le fichier est lu en octets bruts. validUTF8 teste si ces octets forment de l’UTF-8 valide : si oui, on le déclare comme tel ; sinon, on le convertit depuis Windows-1252. La fonction renvoie le texte et l’encodage retenu.', 'line_start' => 16, 'line_end' => 23],
                    ['title' => 'Associer textes et métadonnées', 'explanation' => 'file_path_sans_ext retire l’extension ; strsplit découpe chaque nom en trois morceaux, empilés en matrice. Le data.frame réunit identifiant, métadonnées, encodage et texte (retours à la ligne remplacés par des espaces).', 'line_start' => 25, 'line_end' => 31],
                    ['title' => 'Créer et enregistrer le corpus', 'explanation' => 'corpus utilise la colonne texte comme contenu et toutes les autres comme variables de document (docvars). summary donne, par texte, types, jetons et phrases ; ntoken compte les mots sans la ponctuation. saveRDS enregistre l’objet pour les fiches suivantes.', 'line_start' => 33, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'text_field', 'role' => 'Nom de la colonne qui contient le texte.', 'effect_if_increased' => 'Une mauvaise colonne donne un corpus de métadonnées sans texte.', 'starting_value' => '"texte"'],
                    ['name' => 'docid_field', 'role' => 'Colonne d’identifiants des documents (doc_id par défaut, utilisée ici).', 'effect_if_increased' => 'Des identifiants parlants facilitent la lecture de tous les résultats suivants.', 'starting_value' => '"doc_id"'],
                    ['name' => '"windows-1252"', 'role' => 'Encodage de repli pour les fichiers qui ne sont pas en UTF-8.', 'effect_if_increased' => '"latin1" est proche mais ne connaît pas €, œ ni les apostrophes typographiques.', 'starting_value' => '"windows-1252"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-matrice-documents-termes',
        'title' => 'Matrice documents-termes : construction, termes rares et pondérations',
        'level' => 'debutant',
        'summary' => 'Construire la matrice documents-termes d’un corpus, mesurer sa parcimonie, écarter les termes rares ou trop fréquents, puis comparer pondérations binaire, proportion et TF-IDF.',
        'principle' => 'La matrice documents-termes (DTM, document-term matrix) est la structure de base du text mining : une ligne par document, une colonne par terme, et dans chaque case le nombre de fois où le terme apparaît dans le document. Elle est très parcimonieuse (creuse) : la plupart des cases valent zéro, car chaque document n’utilise qu’une petite partie du vocabulaire. La loi de Zipf explique pourquoi : quelques mots sont très fréquents, et une foule de mots n’apparaissent qu’une fois (les hapax). Ces termes rares gonflent la matrice sans aider à comparer les documents ; on les retire avec un seuil de fréquence documentaire (nombre de documents qui contiennent le terme), et l’on retire aussi les termes présents presque partout. Reste à choisir la pondération : les effectifs bruts, la présence ou absence (binaire), la proportion dans le document (qui neutralise la longueur des textes) ou le TF-IDF, qui donne plus de poids aux termes fréquents dans un document mais rares dans le corpus. La fiche NLP sur le sac de mots et le TF-IDF détaille ce dernier ; ici l’accent est mis sur la construction, le filtrage et le choix de la pondération.',
        'when_to_use' => [
            'Avant toute méthode statistique sur des textes : fréquences, AFC, classification, similarité, modèles de thèmes.',
            'Pour réduire un vocabulaire énorme à quelques centaines ou milliers de termes utiles.',
            'Pour choisir une pondération adaptée à la question : comparaison de documents de longueurs différentes, recherche de termes spécifiques.',
        ],
        'when_to_avoid' => [
            'Si l’ordre des mots porte le sens de l’analyse (négations, tournures) : la matrice l’ignore, il faut des n-grammes ou des modèles de séquences.',
            'Pour un modèle de thèmes LDA ou une AFC, ne fournissez pas de TF-IDF : ces méthodes attendent des effectifs.',
            'Ne convertissez pas la matrice creuse en tableau dense sur un grand corpus : la mémoire sature.',
        ],
        'result_reading' => 'La première ligne donne les dimensions de la matrice : 9 dépêches et quelques dizaines de termes, avec une proportion de cases non nulles très faible (de l’ordre de 0,1) ; en R, sparsity donne au contraire la part de zéros, proche de 0,9. Sur un si petit corpus, la grande majorité des termes n’apparaissent que dans une seule dépêche : c’est la loi de Zipf à l’œuvre. Après filtrage (au moins 2 dépêches), il ne reste qu’une dizaine de termes, ceux qui relient plusieurs dépêches : club, match, championnat, inflation, taux, chaleur, vague, sécheresse, restent. Les IDF les plus faibles correspondent aux termes les plus répandus. Le tableau TF-IDF des trois premières dépêches montre des poids entre 0 et 1, nuls pour les termes absents. Si presque aucun terme ne survit au filtrage, le seuil est trop strict pour la taille du corpus.',
        'report_sentence' => null,
        'common_errors' => [
            'Garder tous les hapax : la matrice devient énorme et les méthodes de distance sont dominées par du bruit.',
            'Fixer min_df en proportion sur un petit corpus (0.05 de 9 documents) : le seuil ne retire rien. Raisonnez en nombre de documents.',
            'Comparer des effectifs bruts entre documents de longueurs très différentes : un long texte paraît plus « riche » en tout. Utilisez des proportions ou le TF-IDF.',
            'Construire la matrice sur un texte non nettoyé : « Club », « club » et « clubs » deviennent trois colonnes.',
        ],
        'program_part' => $partie,
        'visualization' => 'encoding',
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-scikit-learn', 'outil-pandas', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.6', 'pandas 2.2', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.feature_extraction.text import CountVectorizer, TfidfTransformer

depeches = [
    "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
    "L'entraîneur salue la défense après la victoire du club en championnat.",
    "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
    "La banque centrale relève ses taux pour freiner l'inflation.",
    "L'inflation ralentit mais les prix de l'énergie restent élevés.",
    "Les entreprises investissent moins face à la hausse des taux.",
    "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
    "La sécheresse menace les récoltes et les nappes restent basses.",
    "Des orages violents sont attendus après la vague de chaleur.",
]
mots_vides = ["le", "la", "les", "de", "des", "du", "un", "une", "et", "en", "au", "ses",
              "pour", "mais", "sont", "après", "grâce", "fin", "face", "moins"]

# 1. Matrice documents-termes brute : une ligne par dépêche, une colonne par terme.
vect = CountVectorizer(stop_words=mots_vides)
dtm = vect.fit_transform(depeches)
n_docs, n_termes = dtm.shape
print("Dimensions :", dtm.shape, "| part de cases non nulles :", round(dtm.nnz / (n_docs * n_termes), 3))

# 2. Termes rares : nombre de dépêches qui contiennent chaque terme.
freq_doc = np.asarray((dtm > 0).sum(axis=0)).ravel()
print("Termes présents dans une seule dépêche :", int((freq_doc == 1).sum()), "sur", n_termes)

# 3. On écarte les termes rares (min_df) et ceux présents presque partout (max_df).
vect_filtre = CountVectorizer(stop_words=mots_vides, min_df=2, max_df=0.8)
dtm_filtre = vect_filtre.fit_transform(depeches)
termes = vect_filtre.get_feature_names_out()
print("Après filtrage :", dtm_filtre.shape, list(termes))

# 4. Trois pondérations de la même matrice.
binaire = pd.DataFrame((dtm_filtre > 0).astype(int).toarray(), columns=termes)
tfidf = TfidfTransformer(smooth_idf=True, norm="l2").fit(dtm_filtre)
poids = pd.DataFrame(tfidf.transform(dtm_filtre).toarray(), columns=termes)
print(binaire.head(3))
print(pd.Series(tfidf.idf_, index=termes).sort_values().round(2))
print(poids.round(2).head(3))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'CountVectorizer construit la matrice d’effectifs, TfidfTransformer applique la pondération TF-IDF à une matrice existante. NumPy et pandas servent aux calculs et à l’affichage.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Le corpus et les mots vides', 'explanation' => 'Neuf dépêches fictives, trois par rubrique (sport, économie, climat), réutilisées dans les fiches suivantes. La liste de mots vides est courte et écrite à la main : scikit-learn ne fournit pas de liste française. Les mots d’une lettre (l’, à) sont déjà ignorés par le découpage par défaut.', 'line_start' => 5, 'line_end' => 17],
                    ['title' => 'Construire la matrice brute', 'explanation' => 'fit_transform apprend le vocabulaire et compte les termes de chaque dépêche. La matrice est creuse (format sparse) : nnz donne le nombre de cases non nulles, que l’on divise par le nombre total de cases.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Mesurer les termes rares', 'explanation' => 'dtm > 0 marque la présence ; la somme par colonne donne la fréquence documentaire de chaque terme. On compte ceux qui n’apparaissent que dans une dépêche.', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Filtrer le vocabulaire', 'explanation' => 'min_df=2 (un entier) garde les termes présents dans au moins 2 dépêches ; max_df=0.8 (une proportion) retire ceux présents dans plus de 80 % des dépêches. On affiche les termes restants.', 'line_start' => 29, 'line_end' => 33],
                    ['title' => 'Comparer les pondérations', 'explanation' => 'La version binaire ne retient que la présence. TfidfTransformer calcule l’IDF de chaque terme (idf_), puis multiplie les effectifs par l’IDF et normalise chaque ligne (norm="l2"). On affiche les trois premières lignes de chaque version et les IDF triés.', 'line_start' => 35, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'min_df', 'role' => 'Seuil minimal de fréquence documentaire : entier (nombre de documents) ou décimal (proportion).', 'effect_if_increased' => 'Plus élevé, le vocabulaire se réduit aux termes partagés.', 'starting_value' => '2 à 5 documents'],
                    ['name' => 'max_df', 'role' => 'Seuil maximal de fréquence documentaire.', 'effect_if_increased' => 'Plus bas (0.5), il retire automatiquement les mots presque toujours présents.', 'starting_value' => '0.8 à 1.0'],
                    ['name' => 'smooth_idf', 'role' => 'Ajoute 1 aux effectifs dans le calcul de l’IDF, comme si un document contenait tous les termes.', 'effect_if_increased' => 'À False, un terme présent partout reçoit un IDF minimal plus faible.', 'starting_value' => 'True'],
                    ['name' => 'norm', 'role' => 'Normalisation de chaque ligne.', 'effect_if_increased' => 'None garde les poids bruts, sensibles à la longueur des documents.', 'starting_value' => '"l2"'],
                ],
            ],
            [
                'slug' => 'r-quanteda',
                'language' => 'r',
                'libraries' => ['quanteda'],
                'target_versions' => ['R 4.4', 'quanteda 4.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(quanteda))

depeches <- c(
  "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
  "L'entraîneur salue la défense après la victoire du club en championnat.",
  "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
  "La banque centrale relève ses taux pour freiner l'inflation.",
  "L'inflation ralentit mais les prix de l'énergie restent élevés.",
  "Les entreprises investissent moins face à la hausse des taux.",
  "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
  "La sécheresse menace les récoltes et les nappes restent basses.",
  "Des orages violents sont attendus après la vague de chaleur."
)

# 1. Matrice documents-termes brute.
dtm <- tokens(depeches, remove_punct = TRUE) |>
  tokens_split(separator = "'") |>
  tokens_remove(c(stopwords("fr"), "après", "grâce", "fin", "face", "moins")) |>
  dfm()
print(dtm)
cat("Part de zéros :", round(sparsity(dtm), 3), "\n")

# 2. Termes rares : nombre de dépêches qui contiennent chaque terme.
freq_doc <- docfreq(dtm)
cat("Termes présents dans une seule dépêche :", sum(freq_doc == 1), "sur", nfeat(dtm), "\n")

# 3. Filtrer les termes rares et ceux présents presque partout.
dtm_filtre <- dfm_trim(dtm, min_docfreq = 2, max_docfreq = 7, docfreq_type = "count")
print(featnames(dtm_filtre))

# 4. Pondérations : binaire, proportion, TF-IDF.
print(as.matrix(dfm_weight(dtm_filtre, scheme = "boolean"))[1:3, ])
print(round(as.matrix(dfm_weight(dtm_filtre, scheme = "prop"))[1:3, ], 2))
print(round(sort(docfreq(dtm_filtre, scheme = "inverse")), 2))
print(round(as.matrix(dfm_tfidf(dtm_filtre))[1:3, ], 2))
RCODE,
                'explanations' => [
                    ['title' => 'Le corpus', 'explanation' => 'Les neuf dépêches de l’exemple, trois par rubrique, dans un vecteur de caractères.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Construire la matrice brute', 'explanation' => 'tokens découpe en mots sans la ponctuation. tokens_split coupe à l’apostrophe, pour séparer l’article élidé (l’inflation donne l et inflation). tokens_remove retire la liste française de mots vides du package stopwords, complétée de quelques mots. dfm met en minuscules et compte. print(dtm) affiche les dimensions et la parcimonie.', 'line_start' => 15, 'line_end' => 21],
                    ['title' => 'Mesurer les termes rares', 'explanation' => 'docfreq donne, pour chaque terme, le nombre de documents qui le contiennent ; nfeat le nombre total de termes.', 'line_start' => 23, 'line_end' => 25],
                    ['title' => 'Filtrer le vocabulaire', 'explanation' => 'dfm_trim garde les termes présents dans au moins 2 et au plus 7 dépêches ; docfreq_type = "count" indique que les seuils sont des nombres de documents. featnames liste les termes restants.', 'line_start' => 27, 'line_end' => 29],
                    ['title' => 'Comparer les pondérations', 'explanation' => 'dfm_weight transforme la matrice : "boolean" pour la présence, "prop" pour la part de chaque terme dans le document. docfreq(scheme = "inverse") donne l’IDF (logarithme en base 10 par défaut). dfm_tfidf combine effectifs et IDF.', 'line_start' => 31, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'min_docfreq / max_docfreq', 'role' => 'Seuils de fréquence documentaire pour garder un terme.', 'effect_if_increased' => 'Un min_docfreq plus élevé réduit fortement le vocabulaire.', 'starting_value' => '2 à 5 documents'],
                    ['name' => 'docfreq_type', 'role' => 'Unité des seuils : "count" (nombre) ou "prop" (proportion).', 'effect_if_increased' => '"prop" est pratique sur un grand corpus, trompeur sur un petit.', 'starting_value' => '"count"'],
                    ['name' => 'scheme', 'role' => 'Pondération appliquée par dfm_weight.', 'effect_if_increased' => '"logcount" atténue les répétitions, "prop" neutralise la longueur des documents.', 'starting_value' => '"count" (effectifs)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-frequences-nuages-mots',
        'title' => 'Fréquences de mots et nuages de mots : construire, lire, connaître leurs limites',
        'level' => 'debutant',
        'summary' => 'Compter les mots d’un corpus, les présenter en diagramme en barres et en nuage de mots, et comprendre pourquoi le nuage reste une illustration plutôt qu’une analyse.',
        'principle' => 'Compter les mots est le premier regard sur un corpus : quels termes reviennent le plus, de quoi parlent les textes. Après retrait des mots vides, le tableau des fréquences donne pour chaque mot son nombre d’occurrences et le nombre de documents qui le contiennent. On le présente de préférence par un diagramme en barres horizontales, trié, qui permet de comparer exactement les valeurs. Le nuage de mots (word cloud) affiche les mots avec une taille proportionnelle à leur fréquence : il est attractif et utile pour une première impression ou une présentation grand public, mais il a des limites sérieuses. La taille d’un mot dépend aussi de sa longueur, l’œil compare mal les surfaces, la position et la couleur ne veulent rien dire, et un comptage global écrase les différences entre groupes : les mots d’une rubrique très bavarde dominent tout. Il ne remplace donc ni un tableau, ni une comparaison par groupe (fréquences par rubrique, mots spécifiques), ni une analyse statistique.',
        'when_to_use' => [
            'Pour un premier aperçu d’un corpus, juste après le nettoyage, afin de repérer les thèmes dominants et les mots vides oubliés.',
            'Pour illustrer une présentation destinée à un public non spécialiste, en complément d’un tableau chiffré.',
            'Pour comparer rapidement le vocabulaire de quelques groupes avec des fréquences calculées par groupe.',
        ],
        'when_to_avoid' => [
            'Comme seul résultat d’une analyse : un nuage ne montre ni effectifs exacts, ni incertitude, ni différences significatives.',
            'Pour comparer des groupes de tailles très différentes avec des effectifs bruts : rapportez à la taille du groupe ou utilisez des mots spécifiques (keyness).',
            'Sur un texte non nettoyé : le nuage sera dominé par « le », « de », « est ».',
        ],
        'result_reading' => 'Le premier affichage donne le nombre total de mots retenus (une soixantaine) et le nombre de mots différents. Les dix mots les plus fréquents apparaissent chacun 2 fois tout au plus sur ce petit corpus : club, match, championnat, inflation, taux, chaleur, vague, sécheresse, restent ; leur ordre entre ex aequo n’a pas de sens. Le diagramme en barres montre ces effectifs de façon exacte ; le nuage de mots, enregistré dans un fichier image, affiche les mêmes mots en plus gros, mais deux mots de même fréquence n’y paraissent pas de même importance si leurs longueurs diffèrent. En R, textstat_frequency renvoie un tableau avec la fréquence, le rang et le nombre de documents (docfreq) ; la version par groupe donne les 3 mots les plus fréquents de chaque rubrique, plus instructive que le nuage global. Si « les » ou « est » arrivent en tête, la liste de mots vides est incomplète.',
        'report_sentence' => null,
        'common_errors' => [
            'Présenter un nuage de mots comme un résultat : remplacez-le ou complétez-le par un diagramme en barres avec les effectifs.',
            'Oublier de fixer la graine aléatoire : la disposition du nuage change à chaque exécution.',
            'Interpréter la couleur ou la position d’un mot : elles sont arbitraires.',
            'Compter les formes sans lemmatisation : « taux » et « taux » sont regroupés, mais « restent » et « reste » ne le sont pas.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'domaine-visualisation', 'objectif-traiter-texte', 'objectif-visualiser', 'etape-explorer', 'outil-wordcloud', 'outil-matplotlib', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-wordcloud',
                'language' => 'python',
                'libraries' => ['wordcloud', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'wordcloud 1.9', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import re
from collections import Counter

import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from wordcloud import WordCloud

depeches = [
    "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
    "L'entraîneur salue la défense après la victoire du club en championnat.",
    "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
    "La banque centrale relève ses taux pour freiner l'inflation.",
    "L'inflation ralentit mais les prix de l'énergie restent élevés.",
    "Les entreprises investissent moins face à la hausse des taux.",
    "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
    "La sécheresse menace les récoltes et les nappes restent basses.",
    "Des orages violents sont attendus après la vague de chaleur.",
]
mots_vides = {"les", "des", "une", "pour", "ses", "mais", "sont", "après", "grâce", "fin", "face", "moins"}

# 1. Découper en mots (minuscules, lettres accentuées comprises) et compter.
mots = [m for texte in depeches for m in re.findall(r"[a-zàâçéèêëîïôûùüÿœæ]+", texte.lower())
        if len(m) > 2 and m not in mots_vides]
frequences = Counter(mots)
print(len(mots), "mots,", len(frequences), "mots différents")
print(frequences.most_common(10))

# 2. Diagramme en barres : la lecture la plus fiable des fréquences.
haut = frequences.most_common(10)[::-1]
fig, ax = plt.subplots(figsize=(7, 4))
ax.barh([m for m, _ in haut], [n for _, n in haut], color="#0891b2")
ax.set_xlabel("Nombre d'occurrences")
ax.set_title("Les 10 mots les plus fréquents des dépêches")
fig.savefig("frequences-mots-py.png", dpi=110, bbox_inches="tight")

# 3. Nuage de mots : la taille suit la fréquence, la position ne veut rien dire.
nuage = WordCloud(width=800, height=400, background_color="white", max_words=50,
                  random_state=42).generate_from_frequencies(frequences)
nuage.to_file("nuage-mots-py.png")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'Counter compte les éléments d’une liste. matplotlib.use("Agg") permet de produire des images sans écran. wordcloud dessine le nuage de mots.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le corpus et les mots vides', 'explanation' => 'Les neuf dépêches de l’exemple. Les mots de deux lettres ou moins (le, la, de, en) seront écartés par une règle de longueur : la liste ne contient que les mots vides plus longs.', 'line_start' => 9, 'line_end' => 20],
                    ['title' => 'Découper et compter', 'explanation' => 'findall extrait les suites de lettres, accents compris ; l’apostrophe sert donc de séparateur (l’inflation donne l et inflation). La liste en compréhension garde les mots de plus de deux lettres absents de la liste de mots vides. most_common(10) renvoie les dix couples (mot, effectif) les plus fréquents.', 'line_start' => 22, 'line_end' => 27],
                    ['title' => 'Diagramme en barres', 'explanation' => 'On inverse l’ordre ([::-1]) pour que le mot le plus fréquent soit en haut du diagramme horizontal. barh trace les barres avec la couleur principale de la charte ; le titre et l’axe sont en français.', 'line_start' => 29, 'line_end' => 35],
                    ['title' => 'Nuage de mots', 'explanation' => 'generate_from_frequencies utilise directement nos effectifs (au lieu de redécouper le texte avec des règles anglaises). random_state fixe la disposition. to_file enregistre l’image.', 'line_start' => 37, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'max_words', 'role' => 'Nombre maximal de mots affichés dans le nuage.', 'effect_if_increased' => 'Plus de mots rend le nuage plus chargé et les petits mots illisibles.', 'starting_value' => '50 à 100'],
                    ['name' => 'random_state', 'role' => 'Graine de la disposition aléatoire.', 'effect_if_increased' => 'Changer la valeur change la disposition, pas les tailles.', 'starting_value' => '42'],
                    ['name' => 'len(m) > 2', 'role' => 'Longueur minimale des mots gardés.', 'effect_if_increased' => 'Plus élevée, elle retire aussi des mots utiles courts (but, sud).', 'starting_value' => '3 lettres'],
                ],
            ],
            [
                'slug' => 'r-quanteda-textplots',
                'language' => 'r',
                'libraries' => ['quanteda', 'quanteda.textstats', 'quanteda.textplots'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'quanteda.textstats 0.97', 'quanteda.textplots 0.95'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(quanteda.textstats)
  library(quanteda.textplots)
})

depeches <- c(
  "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
  "L'entraîneur salue la défense après la victoire du club en championnat.",
  "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
  "La banque centrale relève ses taux pour freiner l'inflation.",
  "L'inflation ralentit mais les prix de l'énergie restent élevés.",
  "Les entreprises investissent moins face à la hausse des taux.",
  "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
  "La sécheresse menace les récoltes et les nappes restent basses.",
  "Des orages violents sont attendus après la vague de chaleur."
)
rubrique <- rep(c("sport", "economie", "climat"), each = 3)
dtm <- corpus(depeches, docvars = data.frame(rubrique)) |>
  tokens(remove_punct = TRUE) |>
  tokens_split(separator = "'") |>
  tokens_remove(c(stopwords("fr"), "après", "grâce", "fin", "face", "moins")) |>
  dfm()

# 1. Tableau des fréquences : occurrences, rang, nombre de documents.
freq <- textstat_frequency(dtm, n = 10)
print(freq)

# 2. Barres horizontales, plus lisibles qu'un nuage.
png("frequences-mots-r.png", width = 770, height = 495, res = 110)
par(mar = c(4, 8, 3, 1))
barplot(rev(freq$frequency), names.arg = rev(freq$feature), horiz = TRUE, las = 1,
        col = "#0891b2", xlab = "Nombre d'occurrences", main = "Les 10 mots les plus fréquents")
invisible(dev.off())

# 3. Nuage de mots, puis fréquences par rubrique (plus instructives).
set.seed(42)
png("nuage-mots-r.png", width = 770, height = 495, res = 110)
textplot_wordcloud(dtm, min_count = 1, max_words = 50, color = "#0891b2")
invisible(dev.off())
print(textstat_frequency(dtm, n = 3, groups = rubrique))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'Depuis la version 3 de quanteda, les statistiques (textstat_*) et les graphiques (textplot_*) sont dans deux packages séparés.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Corpus et matrice', 'explanation' => 'Les neuf dépêches et leur rubrique (variable de document). Le texte est découpé, l’article élidé séparé à l’apostrophe, les mots vides retirés, puis compté dans une matrice documents-termes.', 'line_start' => 7, 'line_end' => 23],
                    ['title' => 'Tableau des fréquences', 'explanation' => 'textstat_frequency renvoie un tableau trié : feature (le mot), frequency (occurrences), rank, docfreq (nombre de documents qui le contiennent).', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Diagramme en barres', 'explanation' => 'png ouvre le fichier image ; par(mar) élargit la marge gauche pour les mots. rev met le mot le plus fréquent en haut. dev.off ferme le fichier, invisible masque son message.', 'line_start' => 29, 'line_end' => 34],
                    ['title' => 'Nuage et fréquences par groupe', 'explanation' => 'set.seed fixe la disposition du nuage. textplot_wordcloud dessine les mots apparus au moins min_count fois. La dernière ligne calcule les 3 mots les plus fréquents de chaque rubrique : c’est la comparaison que le nuage global ne montre pas.', 'line_start' => 36, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'n', 'role' => 'Nombre de mots gardés dans le tableau des fréquences (par groupe si groups est donné).', 'effect_if_increased' => 'Plus élevé, le tableau s’allonge.', 'starting_value' => '10 à 20'],
                    ['name' => 'min_count', 'role' => 'Fréquence minimale pour figurer dans le nuage.', 'effect_if_increased' => 'Plus élevée, le nuage ne garde que les mots fréquents.', 'starting_value' => '1 ici, 5 ou plus sur un vrai corpus'],
                    ['name' => 'groups', 'role' => 'Variable de document qui définit des groupes.', 'effect_if_increased' => 'Avec des groupes, les fréquences sont calculées séparément pour chacun.', 'starting_value' => 'rubrique'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-cooccurrences-reseaux',
        'title' => 'Cooccurrences, collocations et réseaux de mots',
        'level' => 'intermediaire',
        'summary' => 'Repérer les mots qui apparaissent ensemble (cooccurrences), les expressions figées (collocations), puis dessiner le réseau des mots et en trouver les communautés.',
        'principle' => 'Un mot isolé dit peu de chose ; les mots qui l’accompagnent en disent davantage. Deux mots sont en cooccurrence quand ils apparaissent dans une même fenêtre : le même document, la même phrase ou quelques mots d’écart. En comptant ces paires, on obtient une matrice terme-terme, que l’on peut lire comme un réseau : chaque mot est un nœud, et deux mots sont reliés par une arête d’autant plus épaisse qu’ils apparaissent souvent ensemble. Les mots centraux du réseau (de degré élevé) font le lien entre plusieurs thèmes, et un algorithme de détection de communautés (Louvain) regroupe les mots très liés entre eux. Les collocations sont un cas particulier : des mots voisins qui apparaissent ensemble bien plus souvent que le hasard ne le voudrait (« banque centrale », « vague de chaleur »). On les mesure par l’information mutuelle ponctuelle (PMI), le rapport entre la fréquence observée de la paire et la fréquence attendue si les mots étaient indépendants, ou par un test statistique (lambda, z). Les cooccurrences demandent beaucoup de texte : sur un petit corpus, presque toutes les paires n’apparaissent qu’une fois.',
        'when_to_use' => [
            'Pour décrire les associations d’idées dans un corpus : avec quoi le mot « inflation » est-il employé ?',
            'Pour repérer des expressions de plusieurs mots à traiter comme une seule unité (« banque centrale ») avant une autre analyse.',
            'Pour produire une carte du vocabulaire, lisible par un public non spécialiste, avec des groupes de mots.',
        ],
        'when_to_avoid' => [
            'Sur un très petit corpus : les paires vues une seule fois ne sont pas des associations, et la PMI surestime les mots rares.',
            'Pour mesurer la ressemblance de sens entre deux mots qui ne sont jamais employés ensemble (synonymes) : les plongements de mots conviennent mieux.',
            'En dessinant toutes les arêtes d’un grand vocabulaire : le réseau devient une pelote illisible. Filtrez par fréquence et par force du lien.',
        ],
        'result_reading' => 'La liste des cooccurrences donne des paires de mots et leur nombre de dépêches communes. Sur ce corpus minuscule, presque toutes valent 1 ; la paire (chaleur, vague) doit sortir avec 2. Pour les collocations, seules les paires de voisins vues au moins 2 fois sont gardées : attendez-vous à « vague chaleur » (après retrait de « de ») avec une PMI positive et élevée, signe d’une expression. Le réseau compte plusieurs dizaines de mots ; les mots au degré le plus élevé appartiennent aux dépêches les plus longues ou relient deux dépêches (club, match, taux, sécheresse). En R, textstat_collocations travaille avant retrait des mots vides et peut donc faire ressortir « vague de » ou « de chaleur » ; membership(cluster_louvain) attribue à chaque mot un numéro de communauté, et les communautés doivent recouper les trois rubriques. Les images montrent le réseau : des groupes denses reliés par quelques mots communs.',
        'report_sentence' => null,
        'common_errors' => [
            'Choisir une fenêtre trop large (le document entier pour de longs textes) : tous les mots finissent par être liés.',
            'Classer les collocations par PMI sans seuil de fréquence : les paires vues une seule fois entre deux mots rares arrivent en tête.',
            'Retirer les mots vides avant de chercher des collocations françaises : « pomme de terre » perd son « de ». Cherchez les collocations sur le texte complet, puis filtrez.',
            'Interpréter la disposition du dessin : deux mots proches à l’écran ne sont pas forcément liés, seules les arêtes comptent.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'domaine-graphes', 'objectif-traiter-texte', 'etape-explorer', 'outil-networkx', 'outil-matplotlib', 'outil-quanteda', 'outil-igraph'],
        'variants' => [
            [
                'slug' => 'python-networkx',
                'language' => 'python',
                'libraries' => ['networkx', 'matplotlib'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4', 'matplotlib 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import itertools
import math
import re
from collections import Counter

import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import networkx as nx

depeches = [
    "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
    "L'entraîneur salue la défense après la victoire du club en championnat.",
    "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
    "La banque centrale relève ses taux pour freiner l'inflation.",
    "L'inflation ralentit mais les prix de l'énergie restent élevés.",
    "Les entreprises investissent moins face à la hausse des taux.",
    "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
    "La sécheresse menace les récoltes et les nappes restent basses.",
    "Des orages violents sont attendus après la vague de chaleur.",
]
vides = {"les", "des", "une", "pour", "ses", "mais", "sont", "après", "grâce", "fin", "face", "moins"}
docs = [[m for m in re.findall(r"[a-zàâçéèêëîïôûùüÿœæ]+", t.lower()) if len(m) > 2 and m not in vides]
        for t in depeches]

# 1. Cooccurrences : deux mots présents dans la même dépêche (fenêtre = document).
cooc = Counter(p for mots in docs for p in itertools.combinations(sorted(set(mots)), 2))
print(cooc.most_common(5))

# 2. Collocations : mots voisins, classés par information mutuelle ponctuelle (PMI).
uni = Counter(m for mots in docs for m in mots)
bi = Counter(p for mots in docs for p in zip(mots, mots[1:]))
n = sum(uni.values())
pmi = {p: round(math.log2(c * n / (uni[p[0]] * uni[p[1]])), 2) for p, c in bi.items() if c >= 2}
print(sorted(pmi.items(), key=lambda x: -x[1]))

# 3. Réseau de mots : une arête par paire, épaisseur selon le nombre de cooccurrences.
seuil = 1                                   # 1 sur ce petit corpus, 3 à 10 sur un vrai corpus
graphe = nx.Graph()
graphe.add_weighted_edges_from((a, b, c) for (a, b), c in cooc.items() if c >= seuil)
print(graphe.number_of_nodes(), "mots,", graphe.number_of_edges(), "liens")
print(sorted(graphe.degree, key=lambda x: -x[1])[:5])
print([sorted(g) for g in nx.community.louvain_communities(graphe, seed=42)])
nx.draw_networkx(graphe, pos=nx.spring_layout(graphe, seed=42), node_color="#0891b2", font_size=8)
plt.savefig("reseau-mots-py.png", dpi=110, bbox_inches="tight")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'itertools.combinations énumère les paires, math calcule le logarithme, Counter compte. networkx construit et analyse le réseau, matplotlib l’enregistre en image.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Corpus et découpage', 'explanation' => 'Les neuf dépêches sont découpées en listes de mots en minuscules, sans les mots courts ni les mots vides. Chaque élément de docs est la liste des mots d’une dépêche, dans l’ordre du texte.', 'line_start' => 11, 'line_end' => 24],
                    ['title' => 'Compter les cooccurrences', 'explanation' => 'set retire les répétitions dans une dépêche, sorted range les mots pour qu’une paire (a, b) soit toujours écrite dans le même ordre, et combinations énumère toutes les paires. Counter compte dans combien de dépêches chaque paire apparaît.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Mesurer les collocations', 'explanation' => 'zip(mots, mots[1:]) forme les paires de mots voisins. La PMI vaut log2 de (effectif de la paire × nombre total de mots) divisé par le produit des effectifs des deux mots : elle est positive quand la paire est plus fréquente que si les mots étaient indépendants. Le filtre c >= 2 écarte les paires vues une seule fois.', 'line_start' => 30, 'line_end' => 35],
                    ['title' => 'Construire et analyser le réseau', 'explanation' => 'Chaque paire devient une arête pondérée par son effectif, si elle dépasse le seuil. degree donne le nombre de voisins de chaque mot ; louvain_communities regroupe les mots plus liés entre eux qu’avec le reste (seed fixe le résultat). spring_layout place les nœuds par une simulation de ressorts, et l’image est enregistrée.', 'line_start' => 37, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'seuil', 'role' => 'Nombre minimal de cooccurrences pour tracer une arête.', 'effect_if_increased' => 'Plus élevé, le réseau ne garde que les associations solides et devient lisible.', 'starting_value' => '3 à 10 sur un vrai corpus'],
                    ['name' => 'c >= 2 (collocations)', 'role' => 'Fréquence minimale d’une paire de voisins pour calculer sa PMI.', 'effect_if_increased' => 'Plus élevé, les collocations retenues sont plus fiables.', 'starting_value' => '5 sur un vrai corpus'],
                    ['name' => 'fenêtre', 'role' => 'Unité dans laquelle deux mots sont dits cooccurrents (ici le document).', 'effect_if_increased' => 'Une fenêtre plus large (document) relie plus de mots qu’une fenêtre étroite (phrase, 5 mots).', 'starting_value' => 'La phrase ou 5 à 10 mots pour de longs textes'],
                    ['name' => 'seed', 'role' => 'Graine de l’algorithme de Louvain et de la disposition.', 'effect_if_increased' => 'Changer la graine peut modifier légèrement les communautés trouvées.', 'starting_value' => '42'],
                ],
            ],
            [
                'slug' => 'r-quanteda-igraph',
                'language' => 'r',
                'libraries' => ['quanteda', 'quanteda.textstats', 'igraph'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'quanteda.textstats 0.97', 'igraph 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(quanteda.textstats)
  library(igraph)
})

depeches <- c(
  "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
  "L'entraîneur salue la défense après la victoire du club en championnat.",
  "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
  "La banque centrale relève ses taux pour freiner l'inflation.",
  "L'inflation ralentit mais les prix de l'énergie restent élevés.",
  "Les entreprises investissent moins face à la hausse des taux.",
  "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
  "La sécheresse menace les récoltes et les nappes restent basses.",
  "Des orages violents sont attendus après la vague de chaleur."
)
jetons <- tokens(depeches, remove_punct = TRUE) |>
  tokens_split(separator = "'") |>
  tokens_tolower()

# 1. Collocations sur le texte complet (mots vides compris).
colloc <- textstat_collocations(jetons, size = 2, min_count = 2)
print(colloc[order(-colloc$lambda), c("collocation", "count", "lambda", "z")])

# 2. Cooccurrences dans le document, mots vides retirés.
pleins <- tokens_remove(jetons, c(stopwords("fr"), "après", "grâce", "fin", "face", "moins"))
m <- as.matrix(fcm(pleins, context = "document", count = "boolean"))
m[lower.tri(m, diag = TRUE)] <- 0              # chaque paire une seule fois, sans diagonale

# 3. Réseau de mots, centralité et communautés.
graphe <- graph_from_adjacency_matrix(m, mode = "upper", weighted = TRUE)
cat(vcount(graphe), "mots,", ecount(graphe), "liens\n")
print(head(sort(degree(graphe), decreasing = TRUE), 5))
print(membership(cluster_louvain(graphe)))
set.seed(42)
png("reseau-mots-r.png", width = 770, height = 495, res = 110)
plot(graphe, layout = layout_with_fr(graphe), vertex.color = "#0891b2", vertex.size = 6,
     vertex.label.cex = 0.7, edge.width = E(graphe)$weight)
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'quanteda prépare le texte et calcule la matrice de cooccurrence, quanteda.textstats les collocations, igraph le réseau.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Corpus et jetons', 'explanation' => 'Les dépêches sont découpées en mots, coupées à l’apostrophe et mises en minuscules. Les mots vides sont gardés pour l’instant : ils font partie de nombreuses expressions françaises.', 'line_start' => 7, 'line_end' => 20],
                    ['title' => 'Collocations', 'explanation' => 'textstat_collocations cherche les paires de mots consécutifs vues au moins min_count fois. lambda mesure la force de l’association (logarithme du rapport des chances) et z sa significativité : au-delà de 2 environ, l’association dépasse ce que le hasard expliquerait.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Matrice de cooccurrence', 'explanation' => 'Après retrait des mots vides, fcm (feature co-occurrence matrix) compte, pour chaque paire, le nombre de documents où les deux mots sont présents (count = "boolean"). La matrice est convertie en matrice ordinaire ; on annule le triangle inférieur et la diagonale pour garder chaque paire une seule fois.', 'line_start' => 26, 'line_end' => 29],
                    ['title' => 'Réseau, centralité, communautés et dessin', 'explanation' => 'graph_from_adjacency_matrix crée un réseau non orienté à partir du triangle supérieur, pondéré par les effectifs. degree compte les voisins de chaque mot ; cluster_louvain détecte des communautés, et membership donne le numéro de groupe de chaque mot. layout_with_fr place les nœuds, l’épaisseur des arêtes suit leur poids.', 'line_start' => 31, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'min_count', 'role' => 'Nombre minimal d’apparitions d’une collocation.', 'effect_if_increased' => 'Plus élevé, seules les expressions fréquentes restent.', 'starting_value' => '2 ici, 5 à 10 sur un vrai corpus'],
                    ['name' => 'context', 'role' => 'Fenêtre de cooccurrence de fcm : "document" ou "window".', 'effect_if_increased' => 'context = "window" avec window = 5 ne relie que les mots proches, plus précis sur de longs textes.', 'starting_value' => '"document" pour des textes courts'],
                    ['name' => 'size', 'role' => 'Nombre de mots des collocations cherchées.', 'effect_if_increased' => 'size = 3 cherche des expressions de trois mots, plus rares.', 'starting_value' => '2'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-sentiment-lexique',
        'title' => 'Analyse de sentiment par lexique en français',
        'level' => 'intermediaire',
        'summary' => 'Attribuer une polarité (positive, négative, neutre) à des textes en français à l’aide d’un lexique de mots notés, en tenant compte des négations et des intensifs.',
        'principle' => 'L’analyse de sentiment cherche à savoir si un texte exprime une opinion positive ou négative. L’approche par lexique est la plus simple et la plus transparente : on dispose d’une liste de mots associés à une polarité (« délicieux » +1, « désagréable » -1), parfois à des émotions (joie, colère, dégoût) ; le score d’un texte est la somme des valeurs des mots qu’il contient. Deux corrections sont indispensables en français. La négation inverse la polarité : « pas mauvais » n’est pas négatif ; on la repère dans une petite fenêtre de mots avant le mot noté. Les intensifs (« très », « trop ») amplifient la valeur. Des lexiques français existent : FEEL (French Expanded Emotion Lexicon), Polarimots, ou la traduction française du lexique NRC, intégrée au package R syuzhet. Cette approche ne demande aucun apprentissage et s’explique facilement, mais elle rate l’ironie, le vocabulaire propre à un domaine et les tournures complexes ; quand on dispose de textes annotés, un modèle supervisé (fiche NLP sur la classification de textes) fait mieux.',
        'when_to_use' => [
            'Pour une première mesure de la tonalité d’avis, de commentaires ou de réponses ouvertes, sans données annotées.',
            'Quand il faut pouvoir expliquer chaque score mot par mot, par exemple devant un comité ou un client.',
            'Pour suivre l’évolution de la tonalité dans le temps sur un grand nombre de textes du même type.',
        ],
        'when_to_avoid' => [
            'Pour des textes ironiques, très courts ou pleins d’argot : le lexique se trompe souvent de sens.',
            'Dans un domaine au vocabulaire particulier (en finance, « volatilité » ou « baisse » n’ont pas la polarité habituelle) sans adapter le lexique.',
            'Quand des textes annotés existent en nombre suffisant : un classifieur supervisé ou un modèle de type CamemBERT sera plus précis.',
        ],
        'result_reading' => 'En Python, le tableau a une ligne par avis avec le score, la polarité et les mots du lexique trouvés. Avec ce lexique, vous devez obtenir un score positif pour le premier avis (délicieux, et agréable amplifié par « très »), négatif pour le deuxième (froids, désagréable), nul pour le troisième car « pas mauvais » devient positif et « pas excellent » négatif, positif pour le quatrième, négatif pour le cinquième (« trop chère » est amplifié) et positif pour le sixième. Ce dernier montre une limite : « correct sans plus » est une opinion tiède que la méthode lit comme positive. La part d’avis couverts par le lexique doit valoir 1 ici ; sur de vrais textes, une couverture faible signale un lexique inadapté. En R, la colonne nrc vient du lexique NRC traduit, plus large mais plus grossier (il ignore les négations), et le tableau des émotions compte les mots associés à chaque émotion. Comparez les deux colonnes : les désaccords pointent les avis à relire.',
        'report_sentence' => null,
        'common_errors' => [
            'Ignorer la négation : « pas mal du tout » est compté négatif. Ajoutez au moins une fenêtre de négation.',
            'Utiliser un lexique anglais traduit mot à mot sans vérification : certains mots changent de sens ou de polarité.',
            'Comparer des scores bruts entre textes de longueurs différentes : rapportez le score au nombre de mots, ou utilisez seulement le signe.',
            'Présenter le score comme une mesure exacte de l’opinion : validez-le sur un échantillon de textes lus et codés à la main.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-explorer', 'outil-pandas', 'outil-syuzhet'],
        'variants' => [
            [
                'slug' => 'python-lexique',
                'language' => 'python',
                'libraries' => ['pandas'],
                'target_versions' => ['Python 3.12', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import re

import pandas as pd

avis = [
    "Le repas était délicieux et le service très agréable.",
    "Plats froids, serveur désagréable, je ne reviendrai pas.",
    "Ce n'est pas mauvais, mais pas excellent non plus.",
    "Cadre magnifique, desserts savoureux, un vrai régal.",
    "Attente interminable et addition beaucoup trop chère.",
    "Correct sans plus, le dessert était bon.",
]
# Extrait de lexique : un vrai projet utilise une ressource validée (FEEL, Polarimots...).
lexique = {"délicieux": 1, "agréable": 1, "magnifique": 1, "savoureux": 1, "régal": 1, "bon": 1,
           "excellent": 1, "correct": 0.5, "froids": -1, "désagréable": -1, "mauvais": -1,
           "interminable": -1, "chère": -0.5}
negations = {"pas", "jamais", "sans", "ni", "aucun"}
intensifs = {"très": 1.5, "vraiment": 1.5, "trop": 1.5, "beaucoup": 1.3}

def score(texte, fenetre=3):
    mots = re.findall(r"\w+", texte.lower())
    total, trouves = 0.0, []
    for i, mot in enumerate(mots):
        if mot not in lexique:
            continue
        valeur = lexique[mot]
        avant = mots[max(0, i - fenetre):i]
        if negations & set(avant):                 # « pas mauvais » : la polarité s'inverse
            valeur = -valeur
        if avant and avant[-1] in intensifs:       # « très agréable » : elle s'amplifie
            valeur *= intensifs[avant[-1]]
        total += valeur
        trouves.append(mot)
    return round(total, 2), trouves

resultats = pd.DataFrame([(a, *score(a)) for a in avis], columns=["avis", "score", "mots_lexique"])
resultats["polarite"] = pd.cut(resultats["score"], [-10, -0.25, 0.25, 10],
                               labels=["négatif", "neutre", "positif"])
print(resultats[["score", "polarite", "mots_lexique"]])
couverts = (resultats["mots_lexique"].str.len() > 0).mean()
print("Part des avis qui contiennent au moins un mot du lexique :", round(couverts, 2))
PY,
                'explanations' => [
                    ['title' => 'Les avis', 'explanation' => 'Six avis fictifs sur des restaurants, choisis pour montrer les cas délicats : intensif (très agréable), négation (pas mauvais), opinion tiède (correct sans plus).', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Lexique, négations et intensifs', 'explanation' => 'Le dictionnaire associe une valeur à chaque mot noté. C’est un extrait écrit pour l’exemple ; en pratique, on charge un lexique validé (par exemple FEEL avec pd.read_csv) et on l’adapte au domaine. Les négations inversent la valeur, les intensifs la multiplient.', 'line_start' => 13, 'line_end' => 18],
                    ['title' => 'Calculer le score d’un texte', 'explanation' => 'Le texte est mis en minuscules et découpé en mots (\w+ reconnaît les lettres accentuées). Pour chaque mot du lexique, on regarde les trois mots qui le précèdent : une négation inverse le signe, un intensif placé juste avant multiplie la valeur. La fonction renvoie le score arrondi et la liste des mots trouvés, pour pouvoir expliquer le résultat.', 'line_start' => 20, 'line_end' => 34],
                    ['title' => 'Classer et vérifier la couverture', 'explanation' => 'pd.cut transforme le score en trois classes, avec une zone neutre autour de zéro. La couverture est la part des avis où au moins un mot du lexique a été trouvé : un avis sans mot reconnu reçoit 0 par défaut, ce qui n’est pas une vraie neutralité.', 'line_start' => 36, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'fenetre', 'role' => 'Nombre de mots examinés avant un mot noté pour repérer une négation.', 'effect_if_increased' => 'Plus large, elle attrape les négations éloignées mais inverse aussi à tort des mots qui suivent une négation sans rapport.', 'starting_value' => '3'],
                    ['name' => 'seuils de pd.cut', 'role' => 'Limites entre négatif, neutre et positif.', 'effect_if_increased' => 'Une zone neutre plus large classe davantage d’avis comme neutres.', 'starting_value' => '-0.25 et 0.25'],
                    ['name' => 'intensifs', 'role' => 'Coefficients appliqués aux mots placés après un intensif.', 'effect_if_increased' => 'Des coefficients plus forts accentuent les écarts de score.', 'starting_value' => '1.3 à 1.5'],
                ],
            ],
            [
                'slug' => 'r-syuzhet',
                'language' => 'r',
                'libraries' => ['syuzhet'],
                'target_versions' => ['R 4.4', 'syuzhet 1.0.7'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(syuzhet))

avis <- c(
  "Le repas était délicieux et le service très agréable.",
  "Plats froids, serveur désagréable, je ne reviendrai pas.",
  "Ce n'est pas mauvais, mais pas excellent non plus.",
  "Cadre magnifique, desserts savoureux, un vrai régal.",
  "Attente interminable et addition beaucoup trop chère.",
  "Correct sans plus, le dessert était bon."
)

# 1. Score de polarité avec le lexique NRC traduit en français.
score_nrc <- get_sentiment(avis, method = "nrc", language = "french")

# 2. Émotions : nombre de mots associés à chaque émotion de base.
emotions <- get_nrc_sentiment(avis, language = "french")
print(emotions[, c("joy", "anger", "disgust", "trust", "negative", "positive")])

# 3. Lexique personnel et négation simple (fenêtre de 3 mots).
lexique <- c("délicieux" = 1, "agréable" = 1, "magnifique" = 1, "savoureux" = 1, "régal" = 1,
             "bon" = 1, "excellent" = 1, "correct" = 0.5, "froids" = -1, "désagréable" = -1,
             "mauvais" = -1, "interminable" = -1, "chère" = -0.5)
score_perso <- function(texte, fenetre = 3) {
  mots <- strsplit(tolower(texte), "[^[:alpha:]]+")[[1]]
  total <- 0
  for (i in seq_along(mots)) {
    if (!mots[i] %in% names(lexique)) next
    avant <- if (i > 1) mots[max(1, i - fenetre):(i - 1)] else character(0)
    signe <- if (any(avant %in% c("pas", "jamais", "sans", "ni", "aucun"))) -1 else 1
    total <- total + signe * lexique[[mots[i]]]
  }
  total
}

resultats <- data.frame(nrc = round(score_nrc, 2),
                        perso = vapply(avis, score_perso, numeric(1), USE.NAMES = FALSE))
resultats$polarite <- cut(resultats$perso, c(-Inf, -0.25, 0.25, Inf),
                          labels = c("négatif", "neutre", "positif"))
print(resultats)
RCODE,
                'explanations' => [
                    ['title' => 'Charger syuzhet et les avis', 'explanation' => 'syuzhet regroupe plusieurs lexiques de sentiment, dont NRC, disponible dans une vingtaine de langues dont le français. Les six avis sont les mêmes qu’en Python.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Score NRC', 'explanation' => 'get_sentiment avec method = "nrc" et language = "french" soustrait le nombre de mots négatifs du nombre de mots positifs du lexique NRC traduit. Il ne gère pas la négation.', 'line_start' => 12, 'line_end' => 13],
                    ['title' => 'Émotions', 'explanation' => 'get_nrc_sentiment renvoie un tableau d’une ligne par avis et une colonne par émotion (joie, colère, dégoût, confiance…) et par polarité, avec le nombre de mots associés. On en affiche six colonnes.', 'line_start' => 15, 'line_end' => 17],
                    ['title' => 'Lexique personnel avec négation', 'explanation' => 'Le vecteur nommé lexique associe une valeur à chaque mot. La fonction découpe le texte sur tout ce qui n’est pas une lettre ([:alpha:] reconnaît les lettres accentuées), puis, pour chaque mot noté, inverse le signe si une négation figure dans les trois mots précédents.', 'line_start' => 19, 'line_end' => 33],
                    ['title' => 'Comparer et classer', 'explanation' => 'vapply applique la fonction à chaque avis et garantit un résultat numérique. cut range le score personnel en trois classes. Le tableau final met côte à côte le score NRC et le score personnel.', 'line_start' => 35, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Lexique utilisé par get_sentiment.', 'effect_if_increased' => '"syuzhet", "bing" et "afinn" sont en anglais seulement ; pour le français, "nrc" avec language = "french" ou un lexique personnel (method = "custom").', 'starting_value' => '"nrc"'],
                    ['name' => 'language', 'role' => 'Langue du lexique NRC.', 'effect_if_increased' => 'Une mauvaise langue donne des scores presque tous nuls.', 'starting_value' => '"french"'],
                    ['name' => 'fenetre', 'role' => 'Nombre de mots examinés avant un mot noté pour la négation.', 'effect_if_increased' => 'Plus large, plus de négations repérées mais plus d’erreurs.', 'starting_value' => '3'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-similarite-regroupement',
        'title' => 'Similarité entre documents et regroupement de textes',
        'level' => 'intermediaire',
        'summary' => 'Mesurer la ressemblance entre textes par la similarité cosinus de leurs vecteurs TF-IDF, trouver le document le plus proche, puis regrouper les textes par CAH ou k-means.',
        'principle' => 'Une fois chaque texte représenté par un vecteur (une ligne de la matrice TF-IDF), deux textes se ressemblent si leurs vecteurs pointent dans la même direction. La similarité cosinus mesure exactement cela : elle vaut 1 pour deux textes au vocabulaire identique en proportions, 0 pour deux textes sans aucun terme commun. Contrairement à la distance euclidienne, elle ne dépend pas de la longueur des textes, ce qui la rend adaptée au texte. À partir de la matrice des similarités, on peut retrouver pour chaque document son plus proche voisin (détection de doublons, recommandation d’articles), ou regrouper les documents : la classification ascendante hiérarchique (CAH) fusionne pas à pas les textes les plus proches avec la distance 1 - cosinus, et le k-means appliqué à des vecteurs normalisés revient à regrouper selon le cosinus. Chaque groupe se décrit ensuite par les termes de plus fort poids de son centre. Comme toute classification non supervisée, le nombre de groupes est un choix, à justifier par l’interprétation et des indicateurs (fiche sur l’évaluation du clustering).',
        'when_to_use' => [
            'Pour repérer des doublons ou quasi-doublons (communiqués repris, réponses copiées).',
            'Pour proposer des documents proches d’un document donné (articles similaires, jurisprudence voisine).',
            'Pour organiser un corpus sans catégories connues en quelques groupes thématiques.',
        ],
        'when_to_avoid' => [
            'Quand des textes parlent de la même chose avec des mots différents (synonymes, paraphrases) : des plongements de phrases capturent mieux le sens.',
            'Sur des textes très courts (quelques mots) : les vecteurs partagent rarement des termes et la plupart des similarités valent 0.',
            'Pour classer dans des catégories connues à l’avance : une classification supervisée est plus adaptée.',
        ],
        'result_reading' => 'La matrice des similarités est un tableau 9 × 9, symétrique, avec des 1 sur la diagonale. Les valeurs sont faibles (de 0 à environ 0,3) : les dépêches sont courtes et partagent peu de mots. On doit voir des valeurs non nulles surtout à l’intérieur des blocs de rubrique (dépêches 1 à 3, 4 à 6, 7 à 9), par exemple entre 7 et 9 (vague, chaleur) ou entre 4 et 6 (taux). Le dictionnaire des plus proches voisins associe chaque dépêche à une autre ; une dépêche qui ne partage aucun mot avec les autres reçoit un voisin arbitraire, de similarité nulle. Les groupes de la CAH et du k-means sont numérotés arbitrairement : comparez-les à la colonne rubrique, ou lisez l’indice de Rand ajusté (1 pour un accord parfait, autour de 0 pour un accord dû au hasard). Les mots caractéristiques de chaque groupe du k-means permettent de le nommer. Sur un corpus aussi petit, un groupe peut mélanger deux rubriques : c’est un signe du manque de texte, pas forcément d’un défaut de méthode.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser la distance euclidienne sur des effectifs bruts : les textes longs sont loin de tous les autres simplement parce qu’ils sont longs.',
            'Oublier de retirer la diagonale avant de chercher le plus proche voisin : chaque document est son propre voisin.',
            'Interpréter les numéros de groupes comme des catégories : ils sont arbitraires et changent d’une exécution à l’autre.',
            'Lancer le k-means une seule fois : sur des données creuses, le résultat dépend du départ. Utilisez n_init ou nstart supérieur à 1.',
        ],
        'program_part' => $partie,
        'visualization' => 'dendrogram',
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'objectif-segmentation', 'etape-entrainer', 'outil-scikit-learn', 'outil-pandas', 'outil-quanteda', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn', 'pandas', 'numpy'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.6', 'pandas 2.2', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
import pandas as pd
from sklearn.cluster import AgglomerativeClustering, KMeans
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics import adjusted_rand_score
from sklearn.metrics.pairwise import cosine_similarity

depeches = [
    "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
    "L'entraîneur salue la défense après la victoire du club en championnat.",
    "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
    "La banque centrale relève ses taux pour freiner l'inflation.",
    "L'inflation ralentit mais les prix de l'énergie restent élevés.",
    "Les entreprises investissent moins face à la hausse des taux.",
    "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
    "La sécheresse menace les récoltes et les nappes restent basses.",
    "Des orages violents sont attendus après la vague de chaleur.",
]
rubrique = ["sport"] * 3 + ["économie"] * 3 + ["climat"] * 3
mots_vides = ["le", "la", "les", "de", "des", "du", "un", "une", "et", "en", "au", "ses",
              "pour", "mais", "sont", "après", "grâce", "fin", "face", "moins"]

# 1. TF-IDF puis similarité cosinus entre toutes les paires de dépêches.
tfidf = TfidfVectorizer(stop_words=mots_vides)
X = tfidf.fit_transform(depeches)
simil = cosine_similarity(X)
print(pd.DataFrame(simil, index=range(1, 10), columns=range(1, 10)).round(2))

# 2. Pour chaque dépêche, la plus proche (hors elle-même).
np.fill_diagonal(simil, -1)
print({i + 1: int(simil[i].argmax()) + 1 for i in range(len(depeches))})

# 3. CAH sur la distance cosinus et k-means sur les vecteurs normés (longueur 1).
cah = AgglomerativeClustering(n_clusters=3, metric="cosine", linkage="average").fit(X.toarray())
km = KMeans(n_clusters=3, n_init=10, random_state=42).fit(X)
print(pd.DataFrame({"rubrique": rubrique, "cah": cah.labels_, "kmeans": km.labels_}))
print("Indice de Rand ajusté (k-means) :", round(adjusted_rand_score(rubrique, km.labels_), 2))

# 4. Les termes les plus lourds du centre de chaque groupe.
termes = tfidf.get_feature_names_out()
for k, centre in enumerate(km.cluster_centers_):
    print(k, [termes[j] for j in centre.argsort()[::-1][:4]])
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'cosine_similarity calcule toutes les similarités d’un coup ; AgglomerativeClustering réalise la CAH, KMeans le k-means ; adjusted_rand_score compare deux partitions.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Corpus, rubriques et mots vides', 'explanation' => 'Les neuf dépêches, leur rubrique connue (gardée seulement pour juger le regroupement, pas pour le construire) et une liste courte de mots vides.', 'line_start' => 8, 'line_end' => 21],
                    ['title' => 'Similarité cosinus', 'explanation' => 'TfidfVectorizer produit des vecteurs déjà normés (longueur 1) : le cosinus se réduit alors à un produit scalaire. Le résultat est une matrice 9 × 9, affichée avec des numéros de dépêche de 1 à 9.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Plus proche voisin', 'explanation' => 'fill_diagonal remplace les 1 de la diagonale par -1, pour qu’une dépêche ne se choisisse pas elle-même. argmax donne, ligne par ligne, la position de la plus forte similarité.', 'line_start' => 29, 'line_end' => 31],
                    ['title' => 'Deux regroupements', 'explanation' => 'La CAH utilise la distance cosinus avec le lien moyen (average) ; le lien de Ward n’est pas permis avec cette distance. Elle demande un tableau dense, d’où toarray. Le k-means, avec 10 départs différents, travaille sur les vecteurs normés : la distance euclidienne y suit le cosinus. On compare les deux partitions aux rubriques.', 'line_start' => 33, 'line_end' => 37],
                    ['title' => 'Décrire les groupes', 'explanation' => 'Chaque centre du k-means est un vecteur de poids moyens par terme. argsort trié par ordre décroissant donne les quatre termes les plus lourds, qui résument le groupe.', 'line_start' => 39, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'n_clusters', 'role' => 'Nombre de groupes demandés.', 'effect_if_increased' => 'Plus de groupes donne des thèmes plus fins mais plus petits.', 'starting_value' => 'Choisi par interprétation et indicateurs (silhouette)'],
                    ['name' => 'linkage', 'role' => 'Règle de fusion des groupes dans la CAH.', 'effect_if_increased' => '"complete" donne des groupes plus compacts, "single" crée des chaînes.', 'starting_value' => '"average" avec la distance cosinus'],
                    ['name' => 'n_init', 'role' => 'Nombre de départs aléatoires du k-means.', 'effect_if_increased' => 'Plus de départs, résultat plus stable, calcul plus long.', 'starting_value' => '10'],
                ],
            ],
            [
                'slug' => 'r-quanteda-hclust',
                'language' => 'r',
                'libraries' => ['quanteda', 'quanteda.textstats'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'quanteda.textstats 0.97'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(quanteda.textstats)
})

depeches <- c(
  "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
  "L'entraîneur salue la défense après la victoire du club en championnat.",
  "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
  "La banque centrale relève ses taux pour freiner l'inflation.",
  "L'inflation ralentit mais les prix de l'énergie restent élevés.",
  "Les entreprises investissent moins face à la hausse des taux.",
  "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
  "La sécheresse menace les récoltes et les nappes restent basses.",
  "Des orages violents sont attendus après la vague de chaleur."
)
rubrique <- rep(c("sport", "economie", "climat"), each = 3)
dtm <- tokens(depeches, remove_punct = TRUE) |>
  tokens_split(separator = "'") |>
  tokens_remove(c(stopwords("fr"), "après", "grâce", "fin", "face", "moins")) |>
  dfm() |>
  dfm_tfidf()

# 1. Similarité cosinus entre toutes les paires de dépêches.
simil <- as.matrix(textstat_simil(dtm, method = "cosine", margin = "documents"))
print(round(simil, 2))

# 2. CAH sur la distance 1 - cosinus, puis k-means sur les vecteurs normés.
cah <- hclust(as.dist(1 - simil), method = "average")
m <- as.matrix(dtm)
m <- m / sqrt(rowSums(m^2))
set.seed(42)
km <- kmeans(m, centers = 3, nstart = 10)
print(table(rubrique, cah = cutree(cah, k = 3)))
print(table(rubrique, kmeans = km$cluster))

# 3. Termes caractéristiques des groupes et dendrogramme.
for (k in 1:3) print(names(sort(km$centers[k, ], decreasing = TRUE))[1:4])
png("similarite-dendrogramme-r.png", width = 770, height = 495, res = 110)
plot(cah, labels = paste(1:9, rubrique), main = "Regroupement des dépêches (distance cosinus)")
invisible(dev.off())
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'quanteda construit la matrice TF-IDF, quanteda.textstats calcule les similarités. La CAH et le k-means viennent de R de base (stats).', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Corpus et matrice TF-IDF', 'explanation' => 'Les neuf dépêches et leur rubrique (pour juger le résultat). La matrice est construite comme dans les fiches précédentes puis pondérée par dfm_tfidf.', 'line_start' => 6, 'line_end' => 22],
                    ['title' => 'Similarité cosinus', 'explanation' => 'textstat_simil avec margin = "documents" compare les lignes deux à deux. as.matrix donne une matrice 9 × 9 ordinaire.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'CAH et k-means', 'explanation' => 'as.dist(1 - simil) transforme les similarités en distances pour hclust (lien moyen). Pour le k-means, chaque ligne est divisée par sa norme : les vecteurs ont alors une longueur 1 et la distance euclidienne suit le cosinus. nstart = 10 lance dix départs. table croise rubriques et groupes.', 'line_start' => 28, 'line_end' => 35],
                    ['title' => 'Décrire et dessiner', 'explanation' => 'Pour chaque groupe, on trie les coordonnées du centre et on affiche les quatre termes les plus lourds. Le dendrogramme montre l’ordre des fusions ; les étiquettes associent numéro et rubrique.', 'line_start' => 37, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'method (hclust)', 'role' => 'Règle de fusion des groupes.', 'effect_if_increased' => '"ward.D2" suppose une distance euclidienne : réservez-le aux vecteurs normés.', 'starting_value' => '"average"'],
                    ['name' => 'centers', 'role' => 'Nombre de groupes du k-means.', 'effect_if_increased' => 'Plus de groupes, thèmes plus fins.', 'starting_value' => '3 ici'],
                    ['name' => 'nstart', 'role' => 'Nombre de départs aléatoires du k-means.', 'effect_if_increased' => 'Plus de départs, résultat plus stable.', 'starting_value' => '10 à 25'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-afc-reinert',
        'title' => 'Analyse factorielle de textes : AFC sur tableau lexical et classification de Reinert',
        'level' => 'intermediaire',
        'summary' => 'Croiser groupes de textes et vocabulaire dans un tableau lexical, en tirer une AFC qui situe groupes et mots sur les mêmes axes, puis classer les segments par la méthode Reinert.',
        'principle' => 'Le tableau lexical agrégé croise des groupes de textes (auteurs, rubriques, années) et des mots : chaque case compte les occurrences d’un mot dans un groupe. C’est un tableau de contingence, et l’AFC (analyse factorielle des correspondances) est la méthode conçue pour lui. Elle compare les profils lexicaux des groupes à un profil moyen, mesure l’écart global par un khi-deux, puis résume cet écart sur quelques axes : deux groupes proches sur le plan factoriel emploient un vocabulaire semblable, et un mot proche d’un groupe y est surreprésenté. Les contributions indiquent quels mots construisent chaque axe. La classification de Reinert, issue du logiciel Alceste et reprise par IRaMuTeQ et le package R rainette, procède autrement : elle découpe le corpus en segments et les sépare successivement en classes au vocabulaire opposé, sans utiliser les groupes connus ; on vérifie ensuite si les classes obtenues recoupent ces groupes. Les deux approches viennent de l’école française d’analyse des données (Benzécri) ; la fiche NLP consacrée à la lexicométrie détaille la méthode Reinert, cette fiche insiste sur le tableau lexical et la lecture de l’AFC. Les deux méthodes demandent un corpus bien plus grand que l’exemple, qui ne sert qu’à montrer la syntaxe.',
        'when_to_use' => [
            'Pour comparer le vocabulaire de plusieurs auteurs, partis, périodes ou rubriques et visualiser ce qui les distingue.',
            'Pour explorer un corpus de réponses ouvertes ou d’entretiens, en complément d’une lecture qualitative.',
            'Pour faire émerger des mondes lexicaux (Reinert) sans grille de lecture préalable.',
        ],
        'when_to_avoid' => [
            'Avec peu de texte : effectifs attendus trop faibles pour le khi-deux, axes instables, classes de Reinert qui changent au moindre réglage.',
            'Avec une matrice TF-IDF ou des proportions : l’AFC attend des effectifs.',
            'Pour prédire le groupe d’un nouveau texte : c’est une méthode descriptive, utilisez une classification supervisée.',
        ],
        'result_reading' => 'Le tableau lexical a 3 lignes (climat, économie, sport) et une dizaine de colonnes, les mots présents au moins deux fois ; chaque mot n’y apparaît presque que dans une rubrique. Le test du khi-deux donne une statistique et une p-valeur ; sur un tableau aussi petit, les effectifs attendus sont trop faibles pour s’y fier (Python peut l’indiquer par un avertissement), mais l’écart à l’indépendance est évident à la lecture. Avec 3 lignes, l’AFC a au plus 2 axes : le tableau des valeurs propres donne leur part d’inertie, qui totalise 100 %. Les coordonnées des rubriques forment un triangle : chacune s’écarte du centre dans sa propre direction, et les mots se placent près de leur rubrique. Les contributions désignent les mots qui construisent l’axe 1, souvent ceux d’une rubrique opposée aux deux autres. En R, le tableau croisé rubriques × classes de Reinert montre si les classes retrouvent les rubriques (une classe par rubrique dans le cas idéal) ; NA désigne des segments non classés, et rainette_stats liste les mots caractéristiques de chaque classe avec leur khi-deux.',
        'report_sentence' => 'L’AFC du tableau lexical rubriques × formes résume l’écart à l’indépendance (khi-deux) sur deux axes ; les formes les plus contributives de l’axe 1 opposent la rubrique sport aux rubriques économie et climat, ce que confirme la classification de Reinert des segments.',
        'common_errors' => [
            'Garder les mots vides : ils dominent les effectifs et l’AFC oppose les groupes selon leur style plutôt que leur sujet.',
            'Interpréter la proximité entre un mot et un groupe sur le graphique sans vérifier la qualité de représentation (cos2) : un point mal représenté peut paraître proche à tort.',
            'Lire une classe de Reinert à partir d’un seul mot : lisez toute la liste des formes caractéristiques et quelques segments typiques.',
            'Donner une p-valeur de khi-deux calculée sur des effectifs attendus inférieurs à 5 comme une preuve.',
        ],
        'program_part' => $partie,
        'visualization' => 'correspondence',
        'taxonomies' => ['domaine-nlp', 'domaine-analyse-multivariee', 'objectif-traiter-texte', 'objectif-reduction-dimension', 'etape-explorer', 'outil-prince', 'outil-scikit-learn', 'outil-factominer', 'outil-rainette', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-prince',
                'language' => 'python',
                'libraries' => ['prince', 'scikit-learn', 'scipy', 'pandas'],
                'target_versions' => ['Python 3.12', 'prince 0.15', 'scikit-learn 1.6', 'SciPy 1.14', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd
import prince
from scipy.stats import chi2_contingency
from sklearn.feature_extraction.text import CountVectorizer

depeches = [
    "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
    "L'entraîneur salue la défense après la victoire du club en championnat.",
    "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
    "La banque centrale relève ses taux pour freiner l'inflation.",
    "L'inflation ralentit mais les prix de l'énergie restent élevés.",
    "Les entreprises investissent moins face à la hausse des taux.",
    "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
    "La sécheresse menace les récoltes et les nappes restent basses.",
    "Des orages violents sont attendus après la vague de chaleur.",
]
rubrique = ["sport"] * 3 + ["économie"] * 3 + ["climat"] * 3
mots_vides = ["le", "la", "les", "de", "des", "du", "un", "une", "et", "en", "au", "ses",
              "pour", "mais", "sont", "après", "grâce", "fin", "face", "moins"]

# 1. Tableau lexical agrégé : rubriques en lignes, mots en colonnes, effectifs.
vect = CountVectorizer(stop_words=mots_vides)
dtm = pd.DataFrame(vect.fit_transform(depeches).toarray(), columns=vect.get_feature_names_out())
tableau = dtm.groupby(rubrique).sum()
tableau = tableau.loc[:, tableau.sum() >= 2]          # mots présents au moins 2 fois
print(tableau)

# 2. Le lien entre rubriques et vocabulaire dépasse-t-il le hasard ?
khi2, p, ddl, attendus = chi2_contingency(tableau)
print("Khi-deux :", round(khi2, 1), "| ddl :", ddl, "| p :", round(p, 4))

# 3. AFC : rubriques et mots sur les mêmes axes.
afc = prince.CA(n_components=2, random_state=42).fit(tableau)
print(afc.eigenvalues_summary)
print(afc.row_coordinates(tableau).round(2))
print(afc.column_coordinates(tableau).round(2))
print(afc.column_contributions_.round(3).sort_values(0, ascending=False).head(5))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'prince réalise l’AFC en Python, chi2_contingency le test d’indépendance, CountVectorizer la matrice d’effectifs.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Corpus et rubriques', 'explanation' => 'Les neuf dépêches et la rubrique de chacune, qui définit les lignes du tableau lexical.', 'line_start' => 6, 'line_end' => 19],
                    ['title' => 'Construire le tableau lexical', 'explanation' => 'La matrice documents-termes est mise dans un DataFrame, puis groupby additionne les lignes d’une même rubrique : on obtient un tableau rubriques × mots. On garde les mots présents au moins deux fois, car un mot vu une seule fois ne peut rien opposer.', 'line_start' => 21, 'line_end' => 26],
                    ['title' => 'Tester l’indépendance', 'explanation' => 'chi2_contingency compare les effectifs observés à ceux attendus si le vocabulaire ne dépendait pas de la rubrique. Il renvoie la statistique, la p-valeur, les degrés de liberté et le tableau des effectifs attendus, à vérifier (au moins 5 par case idéalement).', 'line_start' => 28, 'line_end' => 30],
                    ['title' => 'Réaliser l’AFC', 'explanation' => 'prince.CA ajuste l’AFC sur le tableau. eigenvalues_summary donne les valeurs propres et la part d’inertie de chaque axe. row_coordinates et column_coordinates placent rubriques et mots sur les axes ; column_contributions_ indique la part de chaque mot dans la construction des axes, triée ici sur l’axe 1.', 'line_start' => 32, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'n_components', 'role' => 'Nombre d’axes calculés.', 'effect_if_increased' => 'Il ne peut dépasser min(lignes, colonnes) - 1 ; ici 2.', 'starting_value' => '2 à 5'],
                    ['name' => 'tableau.sum() >= 2', 'role' => 'Fréquence minimale d’un mot dans le corpus pour entrer dans le tableau.', 'effect_if_increased' => 'Plus élevée, le tableau est plus petit et plus robuste.', 'starting_value' => '5 à 10 sur un vrai corpus'],
                    ['name' => 'random_state', 'role' => 'Graine de la décomposition approchée utilisée par prince.', 'effect_if_increased' => 'Sans effet sur un petit tableau ; garantit la reproductibilité sur un grand.', 'starting_value' => '42'],
                ],
            ],
            [
                'slug' => 'r-factominer-rainette',
                'language' => 'r',
                'libraries' => ['quanteda', 'FactoMineR', 'rainette'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'FactoMineR 2.11', 'rainette 0.3.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(FactoMineR)
  library(rainette)
})

depeches <- c(
  "Le club lyonnais remporte le match grâce à un but en fin de rencontre.",
  "L'entraîneur salue la défense après la victoire du club en championnat.",
  "Blessé au genou, l'attaquant manquera le prochain match du championnat.",
  "La banque centrale relève ses taux pour freiner l'inflation.",
  "L'inflation ralentit mais les prix de l'énergie restent élevés.",
  "Les entreprises investissent moins face à la hausse des taux.",
  "Une vague de chaleur touche le sud, les agriculteurs craignent la sécheresse.",
  "La sécheresse menace les récoltes et les nappes restent basses.",
  "Des orages violents sont attendus après la vague de chaleur."
)
corp <- corpus(depeches, docvars = data.frame(rubrique = rep(c("sport", "economie", "climat"), each = 3)))
dtm <- tokens(corp, remove_punct = TRUE) |>
  tokens_split(separator = "'") |>
  tokens_remove(c(stopwords("fr"), "après", "grâce", "fin", "face", "moins")) |>
  dfm()

# 1. Tableau lexical agrégé (rubriques x mots), mots présents au moins 2 fois.
tableau <- as.matrix(dfm_group(dtm, groups = rubrique))
tableau <- tableau[, colSums(tableau) >= 2]
print(tableau)

# 2. AFC : valeurs propres, contributions et qualité de représentation.
afc <- CA(tableau, graph = FALSE)
print(round(afc$eig, 3))
print(round(sort(afc$col$contrib[, 1], decreasing = TRUE), 1))
print(round(afc$row$coord, 2))
print(round(afc$col$cos2, 2))

# 3. Classification de Reinert des dépêches, comparée aux rubriques.
dtm_seg <- dfm_trim(dtm, min_docfreq = 2)
dtm_seg <- dfm_subset(dtm_seg, ntoken(dtm_seg) > 0)
res <- rainette(dtm_seg, k = 3, min_segment_size = 0, min_split_members = 2)
classe <- cutree(res, k = 3)
print(table(rubrique = docvars(dtm_seg, "rubrique"), classe, useNA = "ifany"))
print(rainette_stats(classe, dtm_seg, n_terms = 3))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'quanteda prépare la matrice, FactoMineR réalise l’AFC, rainette la classification de Reinert.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Corpus et matrice', 'explanation' => 'Les neuf dépêches avec leur rubrique en variable de document. La matrice documents-termes est construite sans ponctuation, articles élidés séparés et mots vides retirés.', 'line_start' => 7, 'line_end' => 22],
                    ['title' => 'Tableau lexical', 'explanation' => 'dfm_group additionne les dépêches d’une même rubrique ; as.matrix donne un tableau de contingence rubriques × mots, dont on garde les mots vus au moins deux fois.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'AFC', 'explanation' => 'CA calcule l’AFC sans tracer de graphique. eig donne valeurs propres et pourcentages d’inertie ; col$contrib les contributions des mots (en %) à chaque axe, triées pour l’axe 1 ; row$coord les coordonnées des rubriques ; col$cos2 la qualité de représentation des mots sur chaque axe. plot(afc) dessine le plan factoriel.', 'line_start' => 29, 'line_end' => 34],
                    ['title' => 'Classification de Reinert', 'explanation' => 'Chaque dépêche sert ici de segment (ce sont des textes courts). On retire les mots présents dans une seule dépêche puis les segments devenus vides. rainette sépare les segments en classes au vocabulaire opposé ; cutree en garde 3. Le tableau croisé compare ces classes aux rubriques, et rainette_stats donne les mots caractéristiques de chaque classe.', 'line_start' => 36, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'k', 'role' => 'Nombre maximal de classes de Reinert.', 'effect_if_increased' => 'Plus de classes, plus fines et moins stables.', 'starting_value' => '5 à 10 sur un vrai corpus'],
                    ['name' => 'min_split_members', 'role' => 'Taille minimale d’une classe pour qu’on essaie de la recouper.', 'effect_if_increased' => 'Plus élevée, le découpage s’arrête plus tôt.', 'starting_value' => '5 (par défaut) sur un vrai corpus'],
                    ['name' => 'min_segment_size', 'role' => 'Nombre minimal de formes par unité de classification (0 : chaque segment seul).', 'effect_if_increased' => 'Plus élevé, les segments courts sont regroupés avant classification.', 'starting_value' => '0 à 10'],
                    ['name' => 'min_docfreq', 'role' => 'Nombre minimal de segments contenant une forme pour la garder.', 'effect_if_increased' => 'Plus élevé, moins de formes, plus fiables.', 'starting_value' => '3 à 10 sur un vrai corpus'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'text-mining-extraction-informations',
        'title' => 'Extraction d’informations : mots-clés, expressions régulières, entités',
        'level' => 'intermediaire',
        'summary' => 'Tirer d’un texte des informations structurées : dates, montants et pourcentages par expressions régulières, entités nommées et groupes nominaux par analyse linguistique, mots-clés par KeyBERT ou RAKE.',
        'principle' => 'L’extraction d’informations transforme du texte libre en données structurées. Trois familles d’outils se complètent. Les expressions régulières (regex) décrivent la forme d’une information : une date « 12 mars 2024 », un montant « 45,5 millions d’euros », un pourcentage, une adresse web ; elles sont exactes et rapides quand la forme est régulière, mais fragiles face aux variantes. L’analyse linguistique, avec un modèle comme ceux de spaCy ou d’udpipe, découpe le texte, donne la catégorie grammaticale de chaque mot et, pour spaCy, repère les entités nommées (lieux, organisations, personnes) ; les groupes nominaux (« plan de rénovation des lycées ») sont de bons candidats mots-clés. Enfin, l’extraction de mots-clés résume un document en quelques expressions : RAKE (Rapid Automatic Keyword Extraction) s’appuie sur les cooccurrences de mots dans les phrases, KeyBERT choisit les expressions dont le plongement est le plus proche de celui du document entier. Si les textes contiennent des noms de personnes, l’extraction produit des données personnelles : le RGPD s’applique, pseudonymisez dès que possible. La fiche NLP sur les entités nommées détaille l’annotation et l’entraînement de modèles de reconnaissance d’entités.',
        'when_to_use' => [
            'Pour remplir automatiquement des colonnes (date, montant, lieu) à partir de comptes rendus, de dépêches ou de rapports.',
            'Pour indexer des documents par quelques mots-clés et faciliter la recherche.',
            'Pour repérer les organisations et lieux cités dans un corpus et les compter.',
        ],
        'when_to_avoid' => [
            'Quand l’information est déjà disponible dans une source structurée (base de données, API) : ne la reconstruisez pas à partir du texte.',
            'Pour des informations exprimées de façon très variable (« la semaine prochaine », « dans deux ans ») : les regex échouent, il faut un outil spécialisé de normalisation temporelle.',
            'Sur des textes dont vous n’avez pas le droit d’extraire des données personnelles.',
        ],
        'result_reading' => 'La partie regex affiche une liste par motif : une date complète (12 mars 2024) mais pas « septembre 2024 », qui n’a pas de jour, ce qui montre la rigidité d’un motif ; un montant (45,5 millions d’euros) ; un pourcentage (7,3 %) et l’adresse web sans le point final. Les entités nommées de spaCy sont des couples (texte, étiquette) : LOC pour Auvergne-Rhône-Alpes, Lyon, Grenoble, ORG pour l’Insee ; le modèle peut se tromper (par exemple étiqueter MISC ou oublier une entité), d’où l’intérêt de contrôler un échantillon. Les groupes nominaux et les mots-clés de KeyBERT sont des listes d’expressions avec, pour KeyBERT, un score de similarité entre 0 et 1 ; attendez-vous à des expressions comme « rénovation lycées » ou « plan région ». En R, udpipe affiche un tableau token, lemma, upos ; les noms propres (PROPN) approchent les entités, RAKE renvoie des mots-clés avec leur score, et keywords_phrases des groupes nominaux de plusieurs mots.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire une regex trop large (\d+ pour une date) : elle ramasse tous les nombres. Testez chaque motif sur des exemples positifs et négatifs.',
            'Oublier les variantes typographiques françaises : apostrophe droite ou courbe, espace insécable avant %, virgule décimale.',
            'Utiliser un modèle linguistique anglais sur du français : catégories grammaticales et entités sont fausses.',
            'Prendre les entités extraites pour argent comptant : mesurez la précision sur un échantillon annoté à la main.',
            'Oublier de télécharger le modèle (python -m spacy download fr_core_news_md, udpipe_download_model) : le chargement échoue.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-spacy', 'outil-keybert', 'outil-udpipe', 'outil-stringr'],
        'variants' => [
            [
                'slug' => 'python-spacy-keybert',
                'language' => 'python',
                'libraries' => ['spacy', 'keybert'],
                'target_versions' => ['Python 3.12', 'spaCy 3.8', 'fr_core_news_md 3.8', 'KeyBERT 0.8', 'sentence-transformers 3.3'],
                'executed' => false,
                'code' => <<<'PY'
import re

import spacy
from keybert import KeyBERT

texte = (
    "Le 12 mars 2024, la région Auvergne-Rhône-Alpes a annoncé un plan de 45,5 millions d'euros "
    "pour la rénovation des lycées de Lyon et de Grenoble. Selon l'Insee, le chômage atteint 7,3 % "
    "dans la région. Les travaux débuteront en septembre 2024 dans 38 établissements. "
    "Le dossier complet est consultable sur https://www.exemple.fr/plan-lycees."
)

# 1. Expressions régulières : motifs dont la forme est connue à l'avance.
mois = "janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre"
motifs = {
    "date": rf"\b\d{{1,2}}(?:er)? (?:{mois}) \d{{4}}\b",
    "montant": r"\b\d+(?:,\d+)? (?:millions? |milliards? )?d['’]euros\b",
    "pourcentage": r"\b\d+(?:,\d+)?\s?%",
    "url": r"https?://\S+[^\s.,;]",
}
for nom, motif in motifs.items():
    print(nom, ":", re.findall(motif, texte))

# 2. Entités nommées et groupes nominaux avec spaCy (modèle français).
nlp = spacy.load("fr_core_news_md")
doc = nlp(texte)
print([(ent.text, ent.label_) for ent in doc.ents])
print([groupe.text for groupe in doc.noun_chunks][:8])

# 3. Mots-clés par similarité sémantique (KeyBERT et modèle multilingue).
kw = KeyBERT(model="paraphrase-multilingual-MiniLM-L12-v2")
cles = kw.extract_keywords(texte, keyphrase_ngram_range=(1, 2), stop_words=list(nlp.Defaults.stop_words),
                           top_n=5, use_mmr=True, diversity=0.5)
print(cles)
PY,
                'explanations' => [
                    ['title' => 'Importer et définir le texte', 'explanation' => 're gère les expressions régulières, spaCy l’analyse linguistique, KeyBERT les mots-clés. Le texte est une dépêche fictive ; les chaînes juxtaposées entre parenthèses sont collées par Python en une seule.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Écrire les motifs', 'explanation' => 'La date : un ou deux chiffres, « er » facultatif, un nom de mois, quatre chiffres ; dans une f-string brute (rf), les accolades des quantificateurs sont doublées. Le montant accepte une virgule décimale, « million(s) » ou « milliard(s) » facultatifs et les deux apostrophes. \s? accepte l’espace, insécable compris, avant %. L’adresse se termine par un caractère qui n’est pas une ponctuation, pour exclure le point final.', 'line_start' => 13, 'line_end' => 20],
                    ['title' => 'Appliquer les motifs', 'explanation' => 'findall renvoie la liste de toutes les correspondances de chaque motif dans le texte.', 'line_start' => 21, 'line_end' => 22],
                    ['title' => 'Entités et groupes nominaux', 'explanation' => 'spacy.load charge le modèle français moyen (à installer une fois avec python -m spacy download fr_core_news_md). doc.ents contient les entités avec leur étiquette (LOC, ORG, PER, MISC) ; noun_chunks les groupes nominaux, construits à partir de l’analyse syntaxique.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Mots-clés avec KeyBERT', 'explanation' => 'KeyBERT calcule le plongement du texte et celui de chaque expression candidate d’un ou deux mots, puis garde les plus proches. Le modèle multilingue convient au français ; les mots vides de spaCy sont exclus des candidats. use_mmr avec diversity évite cinq variantes de la même expression.', 'line_start' => 30, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'keyphrase_ngram_range', 'role' => 'Longueur des expressions candidates, en mots.', 'effect_if_increased' => '(1, 3) propose des expressions plus longues, plus précises mais plus redondantes.', 'starting_value' => '(1, 2)'],
                    ['name' => 'diversity', 'role' => 'Poids de la diversité dans la sélection MMR (entre 0 et 1).', 'effect_if_increased' => 'Plus élevé, les mots-clés couvrent des aspects plus variés du texte.', 'starting_value' => '0.5'],
                    ['name' => 'top_n', 'role' => 'Nombre de mots-clés renvoyés.', 'effect_if_increased' => 'Plus élevé, les derniers mots-clés sont moins pertinents.', 'starting_value' => '5'],
                    ['name' => 'fr_core_news_md', 'role' => 'Modèle spaCy français (sm, md, lg ou trf).', 'effect_if_increased' => 'Un modèle plus gros (lg, trf) est plus précis mais plus lent et plus lourd.', 'starting_value' => 'md'],
                ],
            ],
            [
                'slug' => 'r-udpipe',
                'language' => 'r',
                'libraries' => ['udpipe', 'stringr'],
                'target_versions' => ['R 4.4', 'udpipe 0.8.11', 'stringr 1.5'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(udpipe)
  library(stringr)
})

texte <- paste(
  "Le 12 mars 2024, la région Auvergne-Rhône-Alpes a annoncé un plan de 45,5 millions d'euros",
  "pour la rénovation des lycées de Lyon et de Grenoble. Selon l'Insee, le chômage atteint 7,3 %",
  "dans la région. Les travaux débuteront en septembre 2024 dans 38 établissements.",
  "Le dossier complet est consultable sur https://www.exemple.fr/plan-lycees."
)

# 1. Expressions régulières (moteur ICU de stringr).
mois <- "janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre"
motifs <- c(
  date = paste0("\\b\\d{1,2}(?:er)? (?:", mois, ") \\d{4}\\b"),
  montant = "\\b\\d+(?:,\\d+)? (?:millions? |milliards? )?d['’]euros\\b",
  pourcentage = "\\b\\d+(?:,\\d+)?\\s?%",
  url = "https?://\\S+[^\\s.,;]"
)
print(lapply(motifs, function(m) str_extract_all(texte, m)[[1]]))

# 2. Annotation morphosyntaxique avec un modèle français (téléchargé une fois).
modele <- udpipe_download_model(language = "french-gsd", model_dir = tempdir())
annot <- as.data.frame(udpipe_annotate(udpipe_load_model(modele$file_model), x = texte))
print(head(annot[, c("token", "lemma", "upos")], 10))
print(unique(annot$token[annot$upos == "PROPN"]))      # noms propres : entités approchées

# 3. Mots-clés : RAKE sur noms et adjectifs, puis groupes nominaux.
rake <- keywords_rake(annot, term = "lemma", group = "sentence_id",
                      relevant = annot$upos %in% c("NOUN", "ADJ"), n_min = 1)
print(head(rake[order(-rake$rake), ], 5))
annot$etiquette <- as_phrasemachine(annot$upos, type = "upos")
groupes <- keywords_phrases(annot$etiquette, term = annot$token, pattern = "(A|N)*N(P+D*(A|N)*N)*",
                            is_regex = TRUE, detailed = FALSE)
print(head(groupes[groupes$ngram > 1, ], 5))
RCODE,
                'explanations' => [
                    ['title' => 'Charger et définir le texte', 'explanation' => 'udpipe annote le texte (découpage, lemmes, catégories grammaticales) avec des modèles Universal Dependencies ; stringr applique les expressions régulières. paste colle les morceaux du texte avec une espace.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Expressions régulières', 'explanation' => 'Les mêmes motifs qu’en Python ; en R, chaque barre oblique inverse est doublée dans la chaîne. str_extract_all renvoie toutes les correspondances, et lapply applique chaque motif.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Annoter avec udpipe', 'explanation' => 'udpipe_download_model télécharge le modèle français GSD (une seule fois, à conserver dans un dossier durable en pratique). udpipe_annotate produit une ligne par mot avec son lemme (forme de dictionnaire) et sa catégorie universelle (upos : NOUN, VERB, PROPN…). udpipe n’a pas de reconnaissance d’entités : les noms propres en donnent une approximation.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Mots-clés RAKE et groupes nominaux', 'explanation' => 'keywords_rake score les suites de noms et d’adjectifs d’une même phrase selon les cooccurrences de leurs mots ; n_min = 1 accepte les expressions vues une fois. as_phrasemachine convertit les catégories en lettres (N, A, P, D…), et keywords_phrases cherche le motif d’un groupe nominal ; on garde ceux de plus d’un mot.', 'line_start' => 29, 'line_end' => 36],
                ],
                'parameters' => [
                    ['name' => 'language', 'role' => 'Modèle udpipe à télécharger.', 'effect_if_increased' => '"french-sequoia" ou "french-partut" sont d’autres modèles français, entraînés sur d’autres textes.', 'starting_value' => '"french-gsd"'],
                    ['name' => 'relevant', 'role' => 'Mots pris en compte par RAKE.', 'effect_if_increased' => 'Ajouter les verbes élargit les candidats mais donne des mots-clés moins nominaux.', 'starting_value' => 'NOUN et ADJ'],
                    ['name' => 'n_min', 'role' => 'Nombre minimal d’occurrences d’un mot-clé RAKE.', 'effect_if_increased' => 'Plus élevé, seuls les mots-clés répétés restent, utile sur un long corpus.', 'starting_value' => '1 sur un texte court, 2 ou plus sur un corpus'],
                    ['name' => 'pattern', 'role' => 'Motif de catégories qui définit un groupe nominal.', 'effect_if_increased' => 'Un motif plus permissif produit plus de groupes, parfois mal formés.', 'starting_value' => '"(A|N)*N(P+D*(A|N)*N)*"'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['text-mining-constituer-corpus', 'scraping-nettoyer-donnees', 'precedente'],
    ['text-mining-constituer-corpus', 'lire-ecrire-formats', 'precedente'],
    ['text-mining-constituer-corpus', 'text-mining-matrice-documents-termes', 'suivante'],
    ['text-mining-constituer-corpus', 'nlp-nettoyer-texte-francais', 'suivante'],
    ['text-mining-matrice-documents-termes', 'text-mining-constituer-corpus', 'precedente'],
    ['text-mining-matrice-documents-termes', 'nlp-nettoyer-texte-francais', 'precedente'],
    ['text-mining-matrice-documents-termes', 'text-mining-frequences-nuages-mots', 'suivante'],
    ['text-mining-matrice-documents-termes', 'nlp-representer-texte-tfidf', 'alternative'],
    ['text-mining-frequences-nuages-mots', 'text-mining-matrice-documents-termes', 'precedente'],
    ['text-mining-frequences-nuages-mots', 'text-mining-cooccurrences-reseaux', 'suivante'],
    ['text-mining-frequences-nuages-mots', 'diagramme-barres', 'alternative'],
    ['text-mining-cooccurrences-reseaux', 'text-mining-frequences-nuages-mots', 'precedente'],
    ['text-mining-cooccurrences-reseaux', 'text-mining-sentiment-lexique', 'suivante'],
    ['text-mining-cooccurrences-reseaux', 'graphes-noeuds-aretes-adjacence', 'suivante'],
    ['text-mining-cooccurrences-reseaux', 'nlp-plongements-mots', 'alternative'],
    ['text-mining-sentiment-lexique', 'text-mining-cooccurrences-reseaux', 'precedente'],
    ['text-mining-sentiment-lexique', 'text-mining-similarite-regroupement', 'suivante'],
    ['text-mining-sentiment-lexique', 'nlp-classification-textes', 'alternative'],
    ['text-mining-similarite-regroupement', 'text-mining-sentiment-lexique', 'precedente'],
    ['text-mining-similarite-regroupement', 'distances-similarites', 'precedente'],
    ['text-mining-similarite-regroupement', 'text-mining-afc-reinert', 'suivante'],
    ['text-mining-similarite-regroupement', 'k-means', 'alternative'],
    ['text-mining-similarite-regroupement', 'cah', 'alternative'],
    ['text-mining-similarite-regroupement', 'nlp-modeles-themes', 'alternative'],
    ['text-mining-afc-reinert', 'text-mining-similarite-regroupement', 'precedente'],
    ['text-mining-afc-reinert', 'afc', 'precedente'],
    ['text-mining-afc-reinert', 'text-mining-extraction-informations', 'suivante'],
    ['text-mining-afc-reinert', 'nlp-analyse-textuelle-reinert', 'alternative'],
    ['text-mining-extraction-informations', 'text-mining-afc-reinert', 'precedente'],
    ['text-mining-extraction-informations', 'dates-chaines-caracteres', 'precedente'],
    ['text-mining-extraction-informations', 'nlp-entites-nommees', 'suivante'],
    ['text-mining-extraction-informations', 'nlp-bert-camembert', 'alternative'],
    ['text-mining-extraction-informations', 'anonymisation-pseudonymisation', 'suivante'],
    ['text-mining-constituer-corpus', 'rgpd-data-scientist', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
