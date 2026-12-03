<?php

// Lot 81 : traitement automatique du langage (NLP), dix fiches.
// Code non exécuté : spaCy, NLTK, gensim, PyTorch, Transformers, quanteda, rainette
// et tidytext ne sont pas installés sur la machine de vérification.
// Exemples communs : de courts avis clients en français, créés dans le code.

$partie = 'Partie 12 : Deep learning, vision par ordinateur et NLP';

$fiches = [
    [
        'slug' => 'nlp-nettoyer-texte-francais',
        'title' => 'Nettoyer du texte en français : tokenisation, mots vides, lemmatisation, racinisation',
        'level' => 'debutant',
        'summary' => 'Préparer des textes français avant toute analyse : les découper en mots, retirer les mots vides, puis ramener chaque mot à son lemme ou à sa racine.',
        'principle' => 'Un ordinateur ne comprend pas une phrase : il faut d’abord la transformer en une liste d’unités simples. La tokenisation (découpage en jetons) coupe le texte en mots, signes de ponctuation et nombres. On retire ensuite les mots vides (stop words), ces mots très fréquents comme « le », « de » ou « et » qui apportent peu d’information sur le sujet du texte. Il reste à regrouper les différentes formes d’un même mot : la lemmatisation ramène « arrivées » à « arriver » grâce à un dictionnaire et à la grammaire de la phrase, la racinisation (stemming) coupe simplement la fin du mot avec des règles (« confortables » devient « confort »). Le français, avec ses accords, ses conjugaisons et ses élisions (l’, d’, qu’), rend cette étape plus importante qu’en anglais. Le résultat est un texte réduit à ses mots porteurs de sens, prêt à être compté ou modélisé.',
        'when_to_use' => [
            'Avant de compter des mots, de construire un sac de mots ou un TF-IDF : sans nettoyage, « Produit », « produit » et « produits » deviennent trois colonnes différentes.',
            'Pour analyser des réponses à une question ouverte, des avis clients ou des tickets de support rédigés en français.',
            'Pour réduire la taille du vocabulaire quand vous avez peu de textes : moins de colonnes, des modèles plus stables.',
        ],
        'when_to_avoid' => [
            'Avant un modèle de type BERT ou CamemBERT : ces modèles ont leur propre tokeniseur et ont besoin du texte brut, avec ses mots vides et sa ponctuation.',
            'Quand la forme exacte compte (style d’un auteur, détection de plagiat, analyse de la ponctuation) : la lemmatisation efface ces détails.',
            'Quand la négation est essentielle (analyse de sentiment) et que vous appliquez une liste de mots vides sans la relire : « ne » et « pas » disparaissent et « pas satisfait » devient « satisfait ».',
        ],
        'result_reading' => 'En Python, la première ligne affiche la taille de la liste française de mots vides de spaCy (quelques centaines de mots). Puis, pour chacun des quatre avis, trois listes : les jetons sans ponctuation, les lemmes et les racines. Les lemmes doivent être des mots du dictionnaire au masculin singulier ou à l’infinitif (« arriver », « chaussure », « confortable ») ; les racines sont des débuts de mots parfois peu lisibles (« livraison » devient « livraison » ou « livr » selon le mot, « recommande » devient « recommand »). La dernière ligne affiche une liste de quatre chaînes de lemmes séparés par des espaces. En R, chaque print montre les jetons des premiers documents sous la forme text1, text2 suivie des mots ; la matrice finale indique 4 documents et le nombre de termes distincts. Si un lemme vous paraît faux (un nom pris pour un verbe), c’est en général une erreur d’étiquetage grammatical : le petit modèle sm se trompe plus souvent que les modèles md ou lg.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier de télécharger le modèle français de spaCy (python -m spacy download fr_core_news_sm) : spacy.load échoue avec une erreur « Can’t find model ».',
            'Appliquer un racineur anglais (PorterStemmer) à du français : il coupe les mots au mauvais endroit. Utilisez FrenchStemmer ou language = "french".',
            'Retirer la négation avec les mots vides en analyse de sentiment : gardez « ne », « pas », « jamais » ou relisez la liste avant de l’utiliser.',
            'Confondre lemmatisation et racinisation : la racine n’est pas toujours un vrai mot, elle ne sert qu’à regrouper des formes proches.',
            'Supprimer les accents « pour simplifier » : « côte », « cote » et « côté » deviennent identiques, ce qui fausse les comptages.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-spacy', 'outil-nltk', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-spacy-nltk',
                'language' => 'python',
                'libraries' => ['spacy', 'nltk'],
                'target_versions' => ['Python 3.12', 'spaCy 3.8', 'fr_core_news_sm 3.8', 'NLTK 3.9'],
                'executed' => false,
                'code' => <<<'PY'
import spacy
from nltk.stem.snowball import FrenchStemmer

# Modèle français de spaCy, à installer une fois :
# python -m spacy download fr_core_news_sm
nlp = spacy.load("fr_core_news_sm")
racineur = FrenchStemmer()

avis = [
    "Livraison rapide, produit conforme. Je recommande ce vendeur !",
    "Le colis est arrivé abîmé et le service client ne répond pas.",
    "Très bon rapport qualité-prix, les chaussures sont confortables.",
    "Produit décevant : la batterie ne tient pas 2 heures.",
]
print(len(nlp.Defaults.stop_words), "mots vides dans la liste française de spaCy")

for doc in nlp.pipe(avis):
    # 1. Tokenisation : spaCy découpe le texte en jetons (mots, ponctuation, nombres).
    jetons = [t for t in doc if not t.is_punct and not t.is_space]
    # 2. Mots vides : on retire les mots très fréquents et peu informatifs,
    #    mais on garde la négation, qui change le sens d'un avis.
    utiles = [t for t in jetons if not t.is_stop or t.lower_ in {"ne", "pas"}]
    # 3. Lemmatisation : chaque mot est ramené à sa forme de dictionnaire.
    lemmes = [t.lemma_.lower() for t in utiles]
    # 4. Racinisation : on coupe la fin des mots avec des règles (Snowball).
    racines = [racineur.stem(t.lower_) for t in utiles]
    print("Jetons  :", [t.text for t in jetons])
    print("Lemmes  :", lemmes)
    print("Racines :", racines)
    print()

# Texte nettoyé prêt pour la suite (sac de mots, TF-IDF) : les lemmes mis bout à bout.
textes_propres = [" ".join(t.lemma_.lower() for t in doc if t.is_alpha and not t.is_stop)
                  for doc in nlp.pipe(avis)]
print(textes_propres)
PY,
                'explanations' => [
                    ['title' => 'Charger les outils', 'explanation' => 'spacy.load charge le petit modèle français fr_core_news_sm, qui contient un tokeniseur, un étiqueteur grammatical, un lemmatiseur et une liste de mots vides. Il s’installe une seule fois avec la commande indiquée en commentaire. FrenchStemmer vient de NLTK : c’est l’algorithme de racinisation Snowball adapté au français ; il ne demande aucun téléchargement.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Les textes d’exemple', 'explanation' => 'Quatre avis clients courts, avec de la ponctuation, des majuscules, un nombre et des mots accordés, pour voir l’effet de chaque étape. La ligne 15 affiche la taille de la liste de mots vides fournie par spaCy.', 'line_start' => 9, 'line_end' => 15],
                    ['title' => 'Tokenisation', 'explanation' => 'nlp.pipe traite les textes un par un de façon efficace et renvoie, pour chacun, un objet Doc : une suite de jetons (Token). La liste en compréhension garde les jetons qui ne sont ni de la ponctuation (is_punct) ni des espaces (is_space).', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Retirer les mots vides', 'explanation' => 'is_stop vaut True pour les mots de la liste de mots vides, sans tenir compte des majuscules. La condition garde les autres mots, plus « ne » et « pas », car retirer la négation inverserait le sens de « ne répond pas ». lower_ donne le mot en minuscules.', 'line_start' => 20, 'line_end' => 22],
                    ['title' => 'Lemmatiser et raciniser', 'explanation' => 'lemma_ contient le lemme calculé par spaCy à partir du mot et de sa nature grammaticale (nom, verbe, adjectif) : « arrivé » donne « arriver ». racineur.stem applique des règles de suppression de suffixes, sans dictionnaire : le résultat regroupe les formes proches mais n’est pas toujours un vrai mot.', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Comparer les trois versions', 'explanation' => 'Les trois print affichent, pour chaque avis, les jetons, les lemmes et les racines, l’un sous l’autre, pour comparer. Le print vide ajoute une ligne blanche entre deux avis.', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Produire un texte nettoyé', 'explanation' => 'En pratique, on garde une chaîne par document : ici les lemmes des seuls mots alphabétiques (is_alpha élimine aussi les nombres) qui ne sont pas des mots vides, collés avec des espaces. Cette liste peut être donnée directement à CountVectorizer ou TfidfVectorizer (fiche suivante).', 'line_start' => 32, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'fr_core_news_sm', 'role' => 'Modèle français de spaCy : tokeniseur, étiquetage grammatical, lemmes, entités.', 'effect_if_increased' => 'fr_core_news_md puis lg sont plus gros et plus précis, mais plus lents à charger ; fr_dep_news_trf est le plus précis.', 'starting_value' => 'fr_core_news_sm pour apprendre, md en production'],
                    ['name' => 'is_stop', 'role' => 'Indique si un jeton fait partie de la liste de mots vides.', 'effect_if_increased' => 'Ajouter des mots à nlp.Defaults.stop_words retire plus de mots ; en retirer (négations) conserve plus de sens.', 'starting_value' => 'Liste par défaut, négations conservées'],
                    ['name' => 'FrenchStemmer', 'role' => 'Racineur Snowball pour le français.', 'effect_if_increased' => 'Un racineur plus agressif regroupe plus de formes, au risque de fusionner des mots différents.', 'starting_value' => 'FrenchStemmer()'],
                ],
            ],
            [
                'slug' => 'r-quanteda',
                'language' => 'r',
                'libraries' => ['quanteda'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'stopwords 2.3'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(quanteda))

avis <- c(
  "Livraison rapide, produit conforme. Je recommande ce vendeur !",
  "Le colis est arrivé abîmé et le service client ne répond pas.",
  "Très bon rapport qualité-prix, les chaussures sont confortables.",
  "Produit décevant : la batterie ne tient pas 2 heures."
)

# 1. Tokenisation : découper chaque avis en mots, sans ponctuation ni nombres.
jetons <- tokens(avis, remove_punct = TRUE, remove_numbers = TRUE)
jetons <- tokens_tolower(jetons)
print(jetons[1:2])

# 2. Mots vides : liste française du package stopwords, négation conservée.
mots_vides <- setdiff(stopwords("fr"), c("ne", "pas"))
utiles <- tokens_remove(jetons, mots_vides)
print(length(mots_vides))
print(utiles[1:2])

# 3. Racinisation : algorithme de Snowball pour le français.
racines <- tokens_wordstem(utiles, language = "french")
print(racines[1:2])

# 4. Lemmatisation par dictionnaire (quanteda n'a pas de lemmatiseur intégré).
lexique <- data.frame(
  forme = c("arrivé", "abîmé", "répond", "chaussures", "confortables", "tient"),
  lemme = c("arriver", "abîmer", "répondre", "chaussure", "confortable", "tenir")
)
lemmes <- tokens_replace(utiles, pattern = lexique$forme, replacement = lexique$lemme)
print(lemmes[2:3])

# Matrice documents-termes : une ligne par avis, une colonne par lemme.
matrice <- dfm(lemmes)
print(matrice)
RCODE,
                'explanations' => [
                    ['title' => 'Charger quanteda et les textes', 'explanation' => 'quanteda est le package de référence en R pour l’analyse quantitative de textes. Les quatre avis sont rangés dans un vecteur de chaînes : chaque élément devient un document.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Tokenisation', 'explanation' => 'tokens découpe chaque document en mots. remove_punct et remove_numbers retirent la ponctuation et les nombres. tokens_tolower met tout en minuscules pour que « Produit » et « produit » soient le même mot. Le trait d’union de « qualité-prix » est conservé par défaut.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Retirer les mots vides', 'explanation' => 'stopwords("fr") renvoie la liste française du package stopwords (source Snowball). setdiff en retire « ne » et « pas » pour garder la négation. tokens_remove supprime ensuite ces mots de chaque document.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'Raciniser', 'explanation' => 'tokens_wordstem applique l’algorithme de Snowball (via le package SnowballC) en français. Les racines obtenues regroupent les formes proches, sans être forcément de vrais mots.', 'line_start' => 21, 'line_end' => 23],
                    ['title' => 'Lemmatiser avec un dictionnaire', 'explanation' => 'quanteda ne lemmatise pas seul. On fournit une table de correspondance forme vers lemme, et tokens_replace remplace chaque forme par son lemme. Sur un vrai corpus, cette table vient d’un lexique (comme celui d’IRaMuTeQ) ou du package udpipe, qui lemmatise automatiquement avec un modèle français.', 'line_start' => 25, 'line_end' => 31],
                    ['title' => 'Construire la matrice documents-termes', 'explanation' => 'dfm (document-feature matrix) compte les occurrences de chaque lemme dans chaque document. print indique le nombre de documents, de termes et la proportion de cases vides (sparsité).', 'line_start' => 33, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'remove_punct', 'role' => 'Retire la ponctuation lors de la tokenisation.', 'effect_if_increased' => 'À FALSE, les signes de ponctuation deviennent des jetons et apparaissent dans les comptages.', 'starting_value' => 'TRUE'],
                    ['name' => 'stopwords("fr")', 'role' => 'Liste française de mots vides.', 'effect_if_increased' => 'stopwords("fr", source = "stopwords-iso") donne une liste plus longue, qui retire davantage de mots.', 'starting_value' => 'Source Snowball par défaut, négations retirées de la liste'],
                    ['name' => 'language', 'role' => 'Langue de l’algorithme de racinisation.', 'effect_if_increased' => 'Une langue mal choisie coupe les mots au mauvais endroit.', 'starting_value' => '"french"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-representer-texte-tfidf',
        'title' => 'Représenter du texte : sac de mots, TF-IDF, n-grammes',
        'level' => 'debutant',
        'summary' => 'Transformer des textes en tableau de nombres : compter les mots (sac de mots), les pondérer par leur rareté (TF-IDF) et tenir compte des paires de mots (n-grammes).',
        'principle' => 'Les modèles statistiques travaillent sur des nombres, pas sur des mots. Le sac de mots (bag of words) transforme chaque texte en une ligne d’un tableau : une colonne par mot du vocabulaire, et dans chaque case le nombre de fois où le mot apparaît dans le texte. L’ordre des mots est perdu, d’où l’image du sac. Le TF-IDF (term frequency, inverse document frequency) corrige un défaut des comptages : un mot présent dans presque tous les textes (« produit » dans des avis clients) ne permet pas de les distinguer. Il multiplie la fréquence du mot dans le texte par un poids d’autant plus fort que le mot est rare dans l’ensemble des textes. Les n-grammes ajoutent des suites de n mots consécutifs : avec les bigrammes, « pas satisfait » devient une colonne à part, ce qui récupère un peu de l’ordre. Le tableau obtenu est très large et rempli de zéros : on le stocke sous forme de matrice creuse.',
        'when_to_use' => [
            'Comme entrée d’un modèle classique (régression logistique, naive Bayes, SVM) pour classer des textes.',
            'Pour trouver les mots caractéristiques d’un document ou d’un groupe de documents (TF-IDF élevé).',
            'Pour mesurer la ressemblance entre deux textes (similarité cosinus entre leurs vecteurs TF-IDF).',
        ],
        'when_to_avoid' => [
            'Quand le sens dépend fortement de l’ordre et du contexte (ironie, phrases longues) : des plongements ou un modèle de type BERT capturent mieux le sens.',
            'Quand les textes utilisent des synonymes : « livraison » et « expédition » restent deux colonnes sans lien, contrairement aux plongements de mots.',
            'Pour un modèle de thèmes LDA : il attend des comptages bruts, pas des poids TF-IDF.',
        ],
        'result_reading' => 'En Python, la première ligne affiche la taille de la matrice sous la forme (6, nombre de mots) : 6 avis et une colonne par mot distinct. Le tableau suivant montre des comptages entiers (0, 1, parfois 2) pour cinq mots choisis : « produit » vaut 1 dans plusieurs avis, « client » seulement dans les avis 2 et 6. La matrice TF-IDF a plus de colonnes, car les bigrammes s’ajoutent aux mots seuls. La boucle affiche, pour chaque avis, ses trois termes de plus fort poids : ce sont des mots propres à cet avis (« batterie », « chaussures »), rarement des mots partagés comme « produit ». Le dernier print donne le nombre de termes du nouveau texte reconnus dans le vocabulaire ; « satisfait » n’y figure pas et ne compte pas. En R, comptes affiche trois colonnes (id, mot, n), le tableau TF-IDF ajoute tf, idf et tf_idf, et les bigrammes apparaissent triés par fréquence (« produit conforme » et « service client » devraient arriver en tête). dim(matrice) renvoie 6 lignes et le nombre de mots distincts. Une matrice avec presque autant de colonnes que de mots au total signale un nettoyage insuffisant.',
        'report_sentence' => null,
        'common_errors' => [
            'Ajuster le vectoriseur (fit) sur l’ensemble des textes avant de séparer apprentissage et test : l’IDF utilise alors les textes de test, c’est une fuite de données. Ajustez sur l’apprentissage, puis transform sur le test.',
            'Oublier que le token_pattern par défaut de scikit-learn ignore les mots d’une lettre et coupe à l’apostrophe : « l’article » devient « article », mais « j’aime » perd le « j ».',
            'Utiliser stop_words="english" sur du français : la liste ne retire rien d’utile. Fournissez une liste française.',
            'Monter à des trigrammes ou plus sur peu de textes : le nombre de colonnes explose alors que chaque colonne n’apparaît qu’une fois.',
            'Convertir la matrice creuse en tableau dense (toarray) sur un gros corpus : la mémoire sature. Ne le faites que pour afficher un petit exemple.',
        ],
        'program_part' => $partie,
        'visualization' => 'encoding',
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-scikit-learn', 'outil-pandas', 'outil-tidytext', 'outil-dplyr'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn', 'pandas'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.6', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import pandas as pd
from sklearn.feature_extraction.text import CountVectorizer, TfidfVectorizer

avis = [
    "livraison rapide produit conforme je recommande",
    "colis arrivé abîmé service client ne répond pas",
    "très bon rapport qualité prix chaussures confortables",
    "produit décevant batterie ne tient pas",
    "livraison en retard mais produit conforme",
    "service client rapide et efficace je recommande",
]
# Liste courte de mots vides : on garde "ne" et "pas" (la négation compte).
mots_vides = ["je", "et", "en", "mais", "très"]

# 1. Sac de mots : chaque colonne compte les occurrences d'un mot.
compteur = CountVectorizer(stop_words=mots_vides)
X = compteur.fit_transform(avis)
print(X.shape)
sac = pd.DataFrame(X.toarray(), columns=compteur.get_feature_names_out())
print(sac[["livraison", "produit", "conforme", "client", "pas"]])

# 2. TF-IDF avec mots seuls (unigrammes) et paires de mots (bigrammes).
tfidf = TfidfVectorizer(stop_words=mots_vides, ngram_range=(1, 2), min_df=1, sublinear_tf=True)
T = tfidf.fit_transform(avis)
vocabulaire = tfidf.get_feature_names_out()
print(T.shape, "dont", sum(" " in terme for terme in vocabulaire), "bigrammes")

# 3. Les trois termes les plus caractéristiques de chaque avis.
for i, ligne in enumerate(T.toarray()):
    meilleurs = ligne.argsort()[::-1][:3]
    print(i, [vocabulaire[j] for j in meilleurs])

# 4. Un nouveau texte est projeté sur le vocabulaire appris (mots inconnus ignorés).
nouveau = tfidf.transform(["client très satisfait, livraison rapide"])
print(nouveau.nnz, "termes connus sur", len(vocabulaire))
PY,
                'explanations' => [
                    ['title' => 'Importer les vectoriseurs', 'explanation' => 'CountVectorizer construit le sac de mots, TfidfVectorizer la version pondérée. pandas sert seulement à afficher un extrait lisible.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Textes déjà nettoyés et mots vides', 'explanation' => 'Les six avis sont en minuscules et sans ponctuation, comme à la sortie de la fiche précédente. scikit-learn n’a pas de liste française de mots vides : on en donne une courte, sans les négations.', 'line_start' => 4, 'line_end' => 13],
                    ['title' => 'Sac de mots', 'explanation' => 'fit_transform apprend le vocabulaire (fit) puis compte les mots de chaque avis (transform). Le résultat X est une matrice creuse : shape donne (nombre de textes, nombre de mots). toarray la convertit en tableau ordinaire, et get_feature_names_out donne le mot de chaque colonne. On affiche cinq colonnes choisies.', 'line_start' => 15, 'line_end' => 20],
                    ['title' => 'TF-IDF et bigrammes', 'explanation' => 'ngram_range=(1, 2) ajoute aux mots seuls toutes les paires de mots voisins (calculées après retrait des mots vides). sublinear_tf remplace le comptage par 1 + log(comptage), pour qu’un mot répété dix fois ne pèse pas dix fois plus. Chaque ligne est ensuite normalisée (longueur 1). La ligne 26 compte les bigrammes, reconnaissables à l’espace qu’ils contiennent.', 'line_start' => 22, 'line_end' => 26],
                    ['title' => 'Termes caractéristiques', 'explanation' => 'Pour chaque avis, argsort trie les colonnes par poids croissant, [::-1] inverse l’ordre et [:3] garde les trois plus forts. Un TF-IDF élevé signale un terme fréquent dans cet avis et rare ailleurs.', 'line_start' => 28, 'line_end' => 31],
                    ['title' => 'Transformer un nouveau texte', 'explanation' => 'transform (sans fit) applique le vocabulaire et les poids IDF appris. Les mots jamais vus sont ignorés. nnz (number of non zeros) compte les cases non nulles, donc les termes reconnus.', 'line_start' => 33, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'ngram_range', 'role' => 'Longueur minimale et maximale des suites de mots retenues.', 'effect_if_increased' => '(1, 3) ajoute les trigrammes : plus de contexte, mais beaucoup plus de colonnes.', 'starting_value' => '(1, 2)'],
                    ['name' => 'min_df', 'role' => 'Nombre (ou proportion) minimal de documents où un terme doit apparaître pour être gardé.', 'effect_if_increased' => 'Une valeur plus haute retire les termes rares et réduit fortement le vocabulaire.', 'starting_value' => '1 sur un petit exemple, 2 à 5 sur un vrai corpus'],
                    ['name' => 'max_df', 'role' => 'Proportion maximale de documents où un terme peut apparaître (non utilisé ici, 1.0 par défaut).', 'effect_if_increased' => 'Une valeur plus basse (0.8) retire automatiquement les mots présents presque partout.', 'starting_value' => '1.0'],
                    ['name' => 'sublinear_tf', 'role' => 'Remplace le comptage brut par 1 + log(comptage).', 'effect_if_increased' => 'À True, les mots répétés pèsent moins ; utile pour des textes de longueurs variées.', 'starting_value' => 'True'],
                    ['name' => 'stop_words', 'role' => 'Liste de mots à ignorer.', 'effect_if_increased' => 'Une liste plus longue réduit le vocabulaire, au risque de retirer des mots utiles.', 'starting_value' => 'Liste française courte, négations conservées'],
                ],
            ],
            [
                'slug' => 'r-tidytext',
                'language' => 'r',
                'libraries' => ['dplyr', 'tidytext'],
                'target_versions' => ['R 4.4', 'dplyr 1.1', 'tidytext 0.4', 'Matrix 1.7'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(dplyr)
  library(tidytext)
})

avis <- tibble(
  id = 1:6,
  texte = c("livraison rapide produit conforme je recommande",
            "colis arrivé abîmé service client ne répond pas",
            "très bon rapport qualité prix chaussures confortables",
            "produit décevant batterie ne tient pas",
            "livraison en retard mais produit conforme",
            "service client rapide et efficace je recommande")
)
mots_vides <- tibble(mot = c("je", "et", "en", "mais", "très"))

# 1. Un mot par ligne (format « tidy »), puis retrait des mots vides.
mots <- avis |>
  unnest_tokens(mot, texte) |>
  anti_join(mots_vides, by = "mot")

# 2. Sac de mots : nombre d'occurrences de chaque mot dans chaque avis.
comptes <- mots |> count(id, mot)
print(head(comptes, 8))

# 3. TF-IDF : bind_tf_idf ajoute les colonnes tf, idf et tf_idf.
poids <- comptes |> bind_tf_idf(mot, id, n)
print(poids |> group_by(id) |> slice_max(tf_idf, n = 2, with_ties = FALSE) |> ungroup())

# 4. Bigrammes : paires de mots consécutifs.
bigrammes <- avis |>
  unnest_tokens(bigramme, texte, token = "ngrams", n = 2) |>
  count(bigramme, sort = TRUE)
print(head(bigrammes, 5))

# 5. Matrice documents-termes creuse, utilisable par un modèle.
matrice <- cast_sparse(comptes, id, mot, n)
print(dim(matrice))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'tidytext applique au texte la logique des tableaux « tidy » de dplyr : une ligne par observation, ici une ligne par mot.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Les données', 'explanation' => 'Un tibble avec un identifiant et le texte de chaque avis, déjà en minuscules et sans ponctuation. Les mots vides sont aussi rangés dans un tibble, avec une colonne du même nom (mot) pour pouvoir faire la jointure.', 'line_start' => 6, 'line_end' => 15],
                    ['title' => 'Découper en mots', 'explanation' => 'unnest_tokens crée une ligne par mot, dans une colonne mot, en gardant l’identifiant id. Il met aussi le texte en minuscules. anti_join retire les lignes dont le mot figure dans la liste de mots vides.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'Sac de mots', 'explanation' => 'count(id, mot) compte chaque couple (avis, mot) : c’est le sac de mots au format long, avec la colonne n.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'TF-IDF', 'explanation' => 'bind_tf_idf calcule tf (part du mot dans l’avis), idf (log du nombre d’avis divisé par le nombre d’avis contenant le mot) et leur produit tf_idf. slice_max garde, pour chaque avis, les deux mots au TF-IDF le plus élevé.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Bigrammes', 'explanation' => 'token = "ngrams" avec n = 2 découpe en paires de mots voisins. Les mots vides ne sont pas retirés ici, ce qui permet de voir des paires comme « ne répond ». count(sort = TRUE) les range de la plus fréquente à la plus rare.', 'line_start' => 30, 'line_end' => 34],
                    ['title' => 'Matrice creuse', 'explanation' => 'cast_sparse transforme le format long en matrice creuse du package Matrix : une ligne par avis, une colonne par mot. C’est le format attendu par glmnet ou text2vec. dim donne ses dimensions.', 'line_start' => 36, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'token', 'role' => 'Unité de découpage de unnest_tokens.', 'effect_if_increased' => '"ngrams" découpe en suites de n mots ; "sentences" en phrases ; "characters" en caractères.', 'starting_value' => '"words" (par défaut)'],
                    ['name' => 'n', 'role' => 'Longueur des n-grammes.', 'effect_if_increased' => 'n = 3 donne des trigrammes, plus précis mais beaucoup plus rares.', 'starting_value' => '2'],
                    ['name' => 'slice_max(n = 2)', 'role' => 'Nombre de mots caractéristiques gardés par avis.', 'effect_if_increased' => 'Une valeur plus grande montre plus de mots par avis.', 'starting_value' => '2 à 5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-analyse-textuelle-reinert',
        'title' => 'Analyse textuelle à la française : lexicométrie, méthode Reinert, AFC sur textes',
        'level' => 'intermediaire',
        'summary' => 'Explorer un corpus de réponses libres avec les outils de la tradition française : fréquences des formes, classification de Reinert (rainette, IRaMuTeQ) et AFC du tableau lexical.',
        'principle' => 'La lexicométrie (ou textométrie) est une tradition française d’analyse statistique des textes, née dans les années 1970 autour de Jean-Paul Benzécri et de l’analyse des données. Elle commence par des comptages : quelles formes (mots) apparaissent, combien de fois, dans quels textes. La méthode Reinert, proposée par Max Reinert dans le logiciel Alceste et reprise par le logiciel libre IRaMuTeQ, découpe le corpus en segments de texte d’une quarantaine de mots, puis les classe par une classification descendante hiérarchique : on coupe l’ensemble en deux groupes de segments au vocabulaire le plus opposé possible, puis on recoupe le plus gros groupe, et ainsi de suite. Chaque classe obtenue se lit grâce à ses mots les plus surreprésentés, mesurés par un khi-deux. Enfin, une AFC (analyse factorielle des correspondances) sur le tableau qui croise les classes et les mots place sur un même plan les classes et le vocabulaire qui les caractérise. Le package R rainette reproduit cette méthode à partir d’une matrice quanteda.',
        'when_to_use' => [
            'Pour explorer les réponses à une question ouverte d’enquête et faire émerger les grands thèmes sans grille de lecture préalable.',
            'Pour comparer le vocabulaire de groupes (hommes et femmes, régions, années) avec une AFC sur le tableau lexical.',
            'Quand vous voulez une méthode reconnue en sciences humaines et sociales, proche de ce que produisent IRaMuTeQ ou Alceste.',
        ],
        'when_to_avoid' => [
            'Avec quelques dizaines de réponses seulement : la méthode Reinert a besoin de centaines de segments pour donner des classes stables. L’exemple ci-dessous est volontairement minuscule et sert seulement à montrer la syntaxe.',
            'Quand vous voulez prédire une catégorie connue à l’avance : c’est un problème de classification supervisée (fiche suivante).',
            'Quand le sens dépend de tournures fines (ironie, négations) : la méthode compte des mots et ignore leur ordre.',
        ],
        'result_reading' => 'Le premier print affiche les 10 mots les plus fréquents du corpus avec leur nombre d’occurrences : attendez-vous à voir « bus », « tramway », « pistes », « abonnement », « cher », « soir ». La table des classes indique combien de segments tombent dans chaque classe ; une valeur NA désigne des segments que la méthode n’a pas pu classer. rainette_stats renvoie une liste avec, pour chaque classe, ses mots les plus caractéristiques et leur khi-deux : une classe bien formée regroupe un vocabulaire cohérent (par exemple bus, horaires, soir, retard ; ou pistes, cyclables, vélo, dangereux). Les valeurs propres de l’AFC s’affichent dans un tableau à trois colonnes (valeur propre, pourcentage d’inertie, pourcentage cumulé) ; avec k classes, il y a au plus k - 1 axes. Sur un si petit corpus, les classes peuvent varier selon les paramètres : c’est un signe qu’il faut plus de texte, pas un défaut de la méthode. Pour lire l’AFC, reportez-vous à la fiche AFC (plot(afc) ou factoextra).',
        'report_sentence' => 'La classification descendante hiérarchique de Reinert, appliquée aux segments de texte des réponses libres, fait apparaître k classes lexicales, décrites par leurs formes les plus spécifiques (khi-deux), que l’AFC du tableau classes × formes situe les unes par rapport aux autres.',
        'common_errors' => [
            'Lancer la méthode sur trop peu de texte : les classes changent à chaque modification de paramètre et ne veulent rien dire.',
            'Oublier de retirer les mots vides ou les mots outils : les classes se forment alors autour de « le », « de », « est ».',
            'Garder des formes très rares : un mot présent dans un seul segment ne peut pas aider à classer. Utilisez dfm_trim(min_docfreq = 3 ou plus) sur un vrai corpus.',
            'Interpréter une classe à partir d’un seul mot : lisez toute la liste des formes caractéristiques et les segments les plus typiques (rainette_explor).',
            'Confondre khi-deux de spécificité et fréquence : un mot fréquent partout n’est caractéristique d’aucune classe.',
        ],
        'program_part' => $partie,
        'visualization' => 'correspondence',
        'taxonomies' => ['domaine-nlp', 'domaine-analyse-multivariee', 'objectif-traiter-texte', 'etape-explorer', 'outil-rainette', 'outil-quanteda', 'outil-factominer'],
        'variants' => [
            [
                'slug' => 'r-rainette',
                'language' => 'r',
                'libraries' => ['quanteda', 'rainette', 'FactoMineR'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'rainette 0.3.1', 'FactoMineR 2.11'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(rainette)
  library(FactoMineR)
})

# Réponses à une question ouverte : « Que pensez-vous des transports de votre ville ? »
reponses <- c(
  "Le bus passe trop rarement le soir et les horaires ne sont jamais respectés.",
  "Les horaires du bus changent sans prévenir, attendre le soir est pénible.",
  "Le tramway est propre, rapide et les rames sont modernes.",
  "J'aime le tramway : rapide, propre, avec des rames climatisées.",
  "Les pistes cyclables sont dangereuses, les voitures roulent dessus.",
  "Trop peu de pistes cyclables, le vélo reste dangereux en ville.",
  "Le prix de l'abonnement est trop cher pour les étudiants.",
  "Abonnement trop cher, il faudrait un tarif réduit pour les étudiants.",
  "Le bus du soir est souvent en retard, les horaires sont faux.",
  "Le tramway moderne et rapide a changé mes trajets.",
  "Avec le vélo, les pistes cyclables s'arrêtent brusquement, c'est dangereux.",
  "Le tarif de l'abonnement étudiant reste trop cher."
)

# 1. Corpus découpé en segments de texte (unité de base de la méthode Reinert).
corpus_rep <- split_segments(corpus(reponses), segment_size = 40)

# 2. Lexicométrie : formes en minuscules, mots vides retirés, fréquences.
jetons <- tokens(corpus_rep, remove_punct = TRUE, remove_numbers = TRUE) |>
  tokens_tolower() |>
  tokens_remove(stopwords("fr"))
dtm <- dfm(jetons)
print(topfeatures(dtm, 10))
dtm <- dfm_trim(dtm, min_docfreq = 2)
dtm <- dfm_subset(dtm, ntoken(dtm) > 0)

# 3. Classification descendante hiérarchique de Reinert.
res <- rainette(dtm, k = 4, min_split_members = 2)
classe <- cutree(res, k = 4)
print(table(classe, useNA = "ifany"))
print(rainette_stats(classe, dtm, n_terms = 5))

# 4. AFC sur le tableau lexical croisant les mots et les classes.
garder <- !is.na(classe)
tableau <- as.matrix(dfm_group(dtm[garder, ], groups = classe[garder]))
afc <- CA(t(tableau[, colSums(tableau) > 0]), graph = FALSE)
print(round(afc$eig, 3))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'quanteda prépare le texte, rainette applique la méthode Reinert, FactoMineR réalise l’AFC.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Le corpus', 'explanation' => 'Douze réponses courtes à une question ouverte, qui abordent quatre sujets (bus, tramway, vélo, prix). Dans une vraie étude, on aurait plusieurs centaines de réponses, souvent lues depuis un fichier CSV avec read.csv.', 'line_start' => 7, 'line_end' => 21],
                    ['title' => 'Découper en segments', 'explanation' => 'split_segments coupe chaque texte en segments d’environ 40 mots, en respectant si possible la ponctuation. Ici chaque réponse est plus courte et forme un seul segment. Sur des entretiens ou des articles, un texte donne de nombreux segments.', 'line_start' => 23, 'line_end' => 24],
                    ['title' => 'Lexicométrie et matrice segments × formes', 'explanation' => 'Le texte est découpé en mots, mis en minuscules et débarrassé des mots vides. dfm compte chaque forme dans chaque segment et topfeatures affiche les 10 formes les plus fréquentes. dfm_trim retire les formes présentes dans moins de 2 segments, puis dfm_subset retire les segments devenus vides, que la classification ne saurait pas traiter.', 'line_start' => 26, 'line_end' => 33],
                    ['title' => 'Classification de Reinert', 'explanation' => 'rainette coupe d’abord l’ensemble des segments en deux classes au vocabulaire le plus opposé, puis recoupe la plus grande classe, jusqu’à k = 4 classes. cutree attribue à chaque segment son numéro de classe. rainette_stats donne, pour chaque classe, les 5 formes les plus caractéristiques selon le khi-deux. Pour explorer les résultats de façon interactive, lancez rainette_explor(res, dtm, corpus_rep).', 'line_start' => 35, 'line_end' => 39],
                    ['title' => 'AFC du tableau lexical', 'explanation' => 'dfm_group additionne les segments d’une même classe : on obtient un tableau classes × formes. On écarte les segments non classés (NA) et les formes devenues absentes. CA reçoit le tableau transposé (formes en lignes, classes en colonnes) ; afc$eig donne les valeurs propres et le pourcentage d’inertie de chaque axe.', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'segment_size', 'role' => 'Nombre de mots visé par segment de texte.', 'effect_if_increased' => 'Des segments plus longs mélangent plusieurs sujets ; plus courts, ils contiennent trop peu de mots pour être classés.', 'starting_value' => '40 (valeur habituelle d’IRaMuTeQ)'],
                    ['name' => 'min_docfreq', 'role' => 'Nombre minimal de segments où une forme doit apparaître pour être gardée.', 'effect_if_increased' => 'Une valeur plus haute garde moins de formes, plus fréquentes et plus fiables.', 'starting_value' => '2 ici, 3 à 10 sur un vrai corpus'],
                    ['name' => 'k', 'role' => 'Nombre maximal de classes de la classification descendante.', 'effect_if_increased' => 'Plus de classes donne des thèmes plus fins mais plus petits et moins stables.', 'starting_value' => '5 à 10 sur un vrai corpus'],
                    ['name' => 'min_split_members', 'role' => 'Taille minimale d’une classe pour qu’on essaie de la recouper.', 'effect_if_increased' => 'Une valeur plus haute arrête plus tôt le découpage des petites classes.', 'starting_value' => '5 (valeur par défaut) sur un vrai corpus'],
                    ['name' => 'n_terms', 'role' => 'Nombre de formes caractéristiques affichées par classe.', 'effect_if_increased' => 'Plus de formes aide à interpréter la classe, au prix d’une sortie plus longue.', 'starting_value' => '10 à 20'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-classification-textes',
        'title' => 'Classification de textes : spam, sentiment, thèmes',
        'level' => 'intermediaire',
        'summary' => 'Apprendre à ranger automatiquement des textes dans des catégories (positif ou négatif, spam ou non) avec un TF-IDF suivi d’une régression logistique.',
        'principle' => 'La classification de textes est un apprentissage supervisé : on dispose de textes déjà étiquetés (avis positifs ou négatifs, courriels spam ou non, tickets par service) et on veut prédire l’étiquette de nouveaux textes. La recette classique tient en deux étapes. D’abord, chaque texte est transformé en vecteur de nombres par un TF-IDF, souvent avec les bigrammes pour saisir des expressions comme « pas satisfait ». Ensuite, un modèle linéaire, le plus souvent une régression logistique, apprend un poids par mot : les mots à poids positif poussent vers une classe, ceux à poids négatif vers l’autre. Avec des milliers de colonnes et peu de textes, une régularisation (pénalité) est indispensable pour éviter le surapprentissage (overfitting). On évalue enfin le modèle sur des textes mis de côté, avec une matrice de confusion, la précision, le rappel et le F1. Cette recette simple reste une base solide, à comparer à CamemBERT avant de passer à un modèle plus lourd.',
        'when_to_use' => [
            'Trier des avis clients par sentiment, des courriels en spam ou non, des demandes par service concerné.',
            'Comme modèle de référence (baseline), rapide à entraîner et facile à expliquer grâce aux coefficients des mots.',
            'Quand vous avez de quelques centaines à quelques centaines de milliers de textes étiquetés et peu de puissance de calcul.',
        ],
        'when_to_avoid' => [
            'Sans données étiquetées : commencez par des modèles de thèmes ou la méthode Reinert pour explorer.',
            'Quand le sens dépend du contexte et de l’ordre des mots (ironie, longues phrases nuancées) : un modèle de type CamemBERT fait nettement mieux.',
            'Avec une dizaine de textes comme dans l’exemple : le code montre la démarche, mais les métriques calculées sur 4 ou 5 textes de test n’ont aucune valeur.',
        ],
        'result_reading' => 'La matrice de confusion est un tableau 2 × 2 : les lignes sont les vraies classes (negatif puis positif), les colonnes les classes prédites. Les bons classements sont sur la diagonale. Avec 14 textes et test_size=0.3, le test ne contient que 5 textes : chaque erreur fait varier les scores d’environ 20 points. classification_report donne, pour chaque classe, la précision (part des prédictions justes parmi les textes prédits dans cette classe), le rappel (part des textes de la classe retrouvés), le F1 et le support (nombre de textes). La liste des cinq mots aux coefficients les plus élevés doit contenir des mots positifs (« recommande », « rapide », « satisfait ») ; si ce sont des mots sans rapport avec le sentiment, le modèle a appris un artefact des données. La dernière ligne prédit l’étiquette d’un avis inédit ; on attend negatif. En R, conf_mat affiche le même tableau (Truth en colonnes), accuracy une ligne avec l’exactitude, et predict une colonne .pred_class.',
        'report_sentence' => 'Un modèle TF-IDF (unigrammes et bigrammes) suivi d’une régression logistique régularisée atteint un F1 de X sur les textes de test, les mots les plus associés aux avis positifs étant A, B et C.',
        'common_errors' => [
            'Ajuster le TF-IDF sur tous les textes avant de séparer apprentissage et test : utilisez un pipeline (make_pipeline ou workflow) pour que le vocabulaire soit appris sur l’apprentissage seulement.',
            'Juger le modèle à l’exactitude seule quand les classes sont déséquilibrées (2 % de spam) : un modèle qui ne prédit jamais spam a 98 % d’exactitude. Regardez le rappel et le F1 de la classe rare.',
            'Retirer « ne » et « pas » avec une liste de mots vides standard en analyse de sentiment.',
            'Oublier stratify (Python) ou strata (R) : avec peu de textes, le test peut ne contenir qu’une seule classe.',
            'Interpréter les coefficients sans regarder le vocabulaire : un nom de produit ou de vendeur peut devenir le meilleur prédicteur sans rien dire du sentiment.',
        ],
        'program_part' => $partie,
        'visualization' => 'confusion-matrix',
        'taxonomies' => ['domaine-nlp', 'objectif-classification', 'objectif-traiter-texte', 'etape-entrainer', 'etape-evaluer', 'outil-scikit-learn', 'outil-tidymodels'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn',
                'language' => 'python',
                'libraries' => ['scikit-learn'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.6'],
                'executed' => false,
                'code' => <<<'PY'
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import classification_report, confusion_matrix
from sklearn.model_selection import train_test_split
from sklearn.pipeline import make_pipeline

textes = [
    "Livraison rapide, produit conforme, je recommande.",
    "Très bon rapport qualité prix, chaussures confortables.",
    "Service client réactif, problème réglé en deux jours.",
    "Excellent accueil en magasin, vendeurs souriants.",
    "Le tissu est doux et la taille correspond, je suis ravie.",
    "Produit conforme à la description, emballage soigné.",
    "Article reçu rapidement, très satisfait de mon achat.",
    "Le colis est arrivé abîmé, service client injoignable.",
    "Produit décevant, la batterie ne tient pas.",
    "Remboursement refusé sans explication, très mécontent.",
    "Article cassé à la réception, emballage insuffisant.",
    "Commande jamais reçue, je ne recommande pas.",
    "Taille trop petite et retour payant, déçue.",
    "Livraison en retard de deux semaines, aucune excuse.",
]
etiquettes = ["positif"] * 7 + ["negatif"] * 7

# Découpage stratifié : la même proportion de chaque classe dans les deux parties.
X_train, X_test, y_train, y_test = train_test_split(
    textes, etiquettes, test_size=0.3, stratify=etiquettes, random_state=42)

# Pipeline : TF-IDF (mots et bigrammes) puis régression logistique.
modele = make_pipeline(
    TfidfVectorizer(lowercase=True, ngram_range=(1, 2), min_df=1, sublinear_tf=True),
    LogisticRegression(C=10.0, class_weight="balanced", max_iter=1000),
)
modele.fit(X_train, y_train)

predictions = modele.predict(X_test)
print(confusion_matrix(y_test, predictions, labels=["negatif", "positif"]))
print(classification_report(y_test, predictions, zero_division=0))

# Les mots qui pèsent le plus vers « positif » (coefficients les plus grands).
vocabulaire = modele[0].get_feature_names_out()
coefs = modele[-1].coef_[0]
print([vocabulaire[i] for i in coefs.argsort()[::-1][:5]])
print(modele.predict(["Colis abîmé et vendeur injoignable"]))
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'Le vectoriseur TF-IDF, la régression logistique, les métriques, la séparation apprentissage et test, et make_pipeline, qui enchaîne les étapes dans un seul objet.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Les textes étiquetés', 'explanation' => 'Quatorze avis bruts (avec majuscules et ponctuation, le vectoriseur s’en charge) et leur étiquette : 7 positifs puis 7 négatifs. Dans un vrai projet, ces deux colonnes viennent d’un fichier CSV lu avec pandas.', 'line_start' => 7, 'line_end' => 23],
                    ['title' => 'Séparer apprentissage et test', 'explanation' => 'train_test_split garde 30 % des avis pour le test. stratify=etiquettes conserve la proportion de positifs et de négatifs dans chaque partie ; random_state rend le découpage reproductible.', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Construire et entraîner le pipeline', 'explanation' => 'Le pipeline applique d’abord le TF-IDF (mots et bigrammes, en minuscules) puis la régression logistique. fit apprend le vocabulaire et les poids IDF sur les seuls textes d’apprentissage, puis les coefficients du modèle. C est l’inverse de la force de la régularisation ; class_weight="balanced" compense un éventuel déséquilibre des classes.', 'line_start' => 29, 'line_end' => 34],
                    ['title' => 'Évaluer sur le test', 'explanation' => 'predict transforme les textes de test avec le vocabulaire appris puis prédit leur classe. confusion_matrix croise vraies et prédites classes dans l’ordre donné par labels. classification_report calcule précision, rappel et F1 ; zero_division=0 évite un avertissement si une classe n’est jamais prédite.', 'line_start' => 36, 'line_end' => 38],
                    ['title' => 'Lire les coefficients et prédire', 'explanation' => 'modele[0] est le vectoriseur, modele[-1] la régression. Comme les classes sont rangées par ordre alphabétique (negatif, positif), un coefficient positif pousse vers « positif ». On affiche les cinq termes de plus fort coefficient, puis la prédiction pour un avis inédit.', 'line_start' => 40, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'C', 'role' => 'Inverse de la force de régularisation de la régression logistique.', 'effect_if_increased' => 'Un C plus grand régularise moins : le modèle colle davantage aux textes d’apprentissage et risque le surapprentissage.', 'starting_value' => '1.0, à régler par validation croisée'],
                    ['name' => 'ngram_range', 'role' => 'Mots seuls et suites de mots pris en compte.', 'effect_if_increased' => '(1, 2) capte « pas satisfait » ; (1, 3) ajoute beaucoup de colonnes rares.', 'starting_value' => '(1, 2)'],
                    ['name' => 'class_weight', 'role' => 'Poids donné à chaque classe pendant l’apprentissage.', 'effect_if_increased' => '"balanced" donne plus de poids à la classe rare, ce qui augmente son rappel.', 'starting_value' => '"balanced" si les classes sont déséquilibrées'],
                    ['name' => 'test_size', 'role' => 'Part des textes gardés pour l’évaluation.', 'effect_if_increased' => 'Un test plus grand donne une évaluation plus fiable mais laisse moins de textes pour apprendre.', 'starting_value' => '0.2 à 0.3'],
                ],
            ],
            [
                'slug' => 'r-tidymodels',
                'language' => 'r',
                'libraries' => ['tidymodels', 'textrecipes', 'glmnet', 'stopwords'],
                'target_versions' => ['R 4.4', 'tidymodels 1.2', 'textrecipes 1.0', 'glmnet 4.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(tidymodels)
  library(textrecipes)
})

avis <- tibble(
  texte = c(
    "Livraison rapide, produit conforme, je recommande.",
    "Très bon rapport qualité prix, chaussures confortables.",
    "Service client réactif, problème réglé en deux jours.",
    "Excellent accueil en magasin, vendeurs souriants.",
    "Le tissu est doux et la taille correspond, je suis ravie.",
    "Produit conforme à la description, emballage soigné.",
    "Article reçu rapidement, très satisfait de mon achat.",
    "Le colis est arrivé abîmé, service client injoignable.",
    "Produit décevant, la batterie ne tient pas.",
    "Remboursement refusé sans explication, très mécontent.",
    "Article cassé à la réception, emballage insuffisant.",
    "Commande jamais reçue, je ne recommande pas.",
    "Taille trop petite et retour payant, déçue.",
    "Livraison en retard de deux semaines, aucune excuse."
  ),
  sentiment = factor(rep(c("positif", "negatif"), each = 7))
)

set.seed(42)
decoupage <- initial_split(avis, prop = 0.7, strata = sentiment)

# Recette : mots, mots vides français (négation gardée), 100 mots fréquents, TF-IDF.
mots_vides <- setdiff(stopwords::stopwords("fr"), c("ne", "pas", "jamais"))
recette <- recipe(sentiment ~ texte, data = training(decoupage)) |>
  step_tokenize(texte) |>
  step_stopwords(texte, custom_stopword_source = mots_vides) |>
  step_tokenfilter(texte, max_tokens = 100) |>
  step_tfidf(texte)

# Régression logistique pénalisée (glmnet), adaptée aux nombreuses colonnes du TF-IDF.
modele <- logistic_reg(penalty = 0.01, mixture = 0) |> set_engine("glmnet")
ajuste <- workflow() |> add_recipe(recette) |> add_model(modele) |>
  fit(data = training(decoupage))

resultats <- augment(ajuste, new_data = testing(decoupage))
print(conf_mat(resultats, truth = sentiment, estimate = .pred_class))
print(accuracy(resultats, truth = sentiment, estimate = .pred_class))
print(predict(ajuste, tibble(texte = "Colis abîmé et vendeur injoignable")))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'tidymodels regroupe rsample (découpage), recipes (préparation), parsnip (modèles), workflows et yardstick (métriques). textrecipes ajoute les étapes propres au texte.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Les données', 'explanation' => 'Un tibble avec le texte brut de chaque avis et son sentiment, sous forme de facteur (les niveaux sont rangés par ordre alphabétique : negatif, positif). rep(…, each = 7) répète chaque étiquette sept fois.', 'line_start' => 6, 'line_end' => 24],
                    ['title' => 'Séparer apprentissage et test', 'explanation' => 'initial_split garde 70 % des avis pour l’apprentissage ; strata = sentiment conserve la proportion de chaque classe. set.seed rend le découpage reproductible.', 'line_start' => 26, 'line_end' => 27],
                    ['title' => 'La recette de préparation du texte', 'explanation' => 'step_tokenize découpe en mots (en minuscules), step_stopwords retire une liste de mots vides français dont on a ôté les négations, step_tokenfilter garde les 100 mots les plus fréquents, step_tfidf remplace le texte par une colonne TF-IDF par mot. La recette est estimée sur l’apprentissage seulement.', 'line_start' => 29, 'line_end' => 35],
                    ['title' => 'Le modèle et son entraînement', 'explanation' => 'logistic_reg avec le moteur glmnet est une régression logistique pénalisée : mixture = 0 donne une pénalité ridge, penalty sa force. Le workflow associe recette et modèle, et fit les ajuste ensemble.', 'line_start' => 37, 'line_end' => 40],
                    ['title' => 'Évaluer et prédire', 'explanation' => 'augment ajoute aux données de test les colonnes de prédiction (.pred_class et les probabilités). conf_mat construit la matrice de confusion, accuracy l’exactitude. predict applique toute la chaîne à un avis inédit.', 'line_start' => 42, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'max_tokens', 'role' => 'Nombre de mots les plus fréquents gardés comme colonnes.', 'effect_if_increased' => 'Plus de mots donne plus d’information mais plus de colonnes et un risque de surapprentissage.', 'starting_value' => '500 à 5000 sur un vrai corpus'],
                    ['name' => 'penalty', 'role' => 'Force de la régularisation de glmnet.', 'effect_if_increased' => 'Une pénalité plus forte rapproche les coefficients de zéro : modèle plus simple, parfois sous-ajusté.', 'starting_value' => '0.01, à régler avec tune_grid'],
                    ['name' => 'mixture', 'role' => 'Type de pénalité : 0 pour ridge, 1 pour lasso, entre les deux pour elastic net.', 'effect_if_increased' => 'Vers 1, le lasso met à zéro de nombreux mots et sélectionne un petit vocabulaire.', 'starting_value' => '0 (ridge) ou 1 (lasso)'],
                    ['name' => 'prop', 'role' => 'Part des avis gardés pour l’apprentissage.', 'effect_if_increased' => 'Plus d’apprentissage, mais un test plus petit et moins fiable.', 'starting_value' => '0.75 à 0.8'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-modeles-themes',
        'title' => 'Modèles de thèmes : LDA et BERTopic',
        'level' => 'intermediaire',
        'summary' => 'Découvrir automatiquement les grands sujets d’un ensemble de textes avec LDA (allocation de Dirichlet latente) et BERTopic, sans étiquette préalable.',
        'principle' => 'Un modèle de thèmes (topic model) cherche les sujets qui traversent un corpus, sans qu’on lui dise lesquels. LDA (Latent Dirichlet Allocation, allocation de Dirichlet latente) suppose que chaque document est un mélange de quelques thèmes, et que chaque thème est une liste de mots avec des probabilités. À partir des seuls comptages de mots, l’algorithme estime ces deux répartitions : pour chaque thème, ses mots les plus probables ; pour chaque document, sa part de chaque thème. C’est vous qui choisissez le nombre de thèmes et qui leur donnez un nom en lisant leurs mots. BERTopic suit une autre logique : il transforme chaque document en vecteur de sens avec un modèle de type BERT, réduit ces vecteurs avec UMAP, les regroupe avec HDBSCAN, puis décrit chaque groupe par ses mots caractéristiques (c-TF-IDF). Il trouve seul le nombre de thèmes et tient compte des synonymes, mais il demande des centaines de documents. En R, topicmodels et stm (qui ajoute l’effet de variables comme la date ou la source) sont les packages de référence.',
        'when_to_use' => [
            'Pour résumer les sujets d’un grand nombre de textes : avis clients, articles de presse, verbatims d’enquête.',
            'Pour suivre l’évolution des thèmes dans le temps ou entre groupes (stm en R, topics_over_time dans BERTopic).',
            'Pour créer des variables (part de chaque thème) utilisables ensuite dans un modèle prédictif.',
        ],
        'when_to_avoid' => [
            'Avec très peu de documents : LDA et surtout BERTopic donnent des thèmes instables. L’exemple, avec 9 textes, ne sert qu’à montrer le code.',
            'Avec des textes très courts (tweets, titres) pour LDA : chaque texte contient trop peu de mots ; préférez BERTopic.',
            'Quand vous connaissez déjà les catégories et avez des exemples étiquetés : la classification supervisée est plus précise.',
        ],
        'result_reading' => 'La sortie LDA affiche trois lignes « Thème 0 », « Thème 1 », « Thème 2 », chacune suivie de ses cinq mots les plus probables. Sur ces données, on espère reconnaître un thème livraison (livraison, colis, transporteur), un thème qualité du produit (batterie, écran, défectueux) et un thème service après-vente (remboursement, service, client). L’ordre des thèmes est arbitraire. La matrice suivante a une ligne par document et trois colonnes dont la somme vaut 1 : une valeur proche de 1 signifie que le document parle surtout de ce thème. Si les thèmes mélangent tout, augmentez le nombre d’itérations, retirez plus de mots vides ou changez le nombre de thèmes. BERTopic affiche un tableau get_topic_info avec une ligne par thème (Topic, Count, Name, Representation) ; le thème -1 regroupe les documents non classés (bruit). Sur 9 documents, ce tableau peut ne contenir qu’un ou deux thèmes. En R, terms affiche une matrice de 5 lignes et 3 colonnes (Topic 1 à 3), posterior une matrice documents × thèmes et topics le thème principal de chaque document.',
        'report_sentence' => 'Un modèle LDA à k thèmes, estimé sur n documents, fait apparaître des thèmes interprétables (par exemple livraison, qualité du produit, service après-vente), le thème dominant de chaque document étant celui de plus forte probabilité.',
        'common_errors' => [
            'Donner un TF-IDF à LDA : le modèle est conçu pour des comptages entiers (CountVectorizer, dfm).',
            'Choisir le nombre de thèmes au hasard : comparez plusieurs valeurs avec la cohérence des thèmes et votre lecture des mots.',
            'Oublier de fixer la graine (random_state, seed) : LDA donne des thèmes différents à chaque exécution.',
            'Croire que les thèmes ont un nom : c’est vous qui les nommez en lisant leurs mots, et deux personnes peuvent les nommer autrement.',
            'Lancer BERTopic sur quelques dizaines de documents avec les réglages par défaut : UMAP et HDBSCAN échouent ou mettent presque tout dans le thème -1.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'objectif-segmentation', 'etape-explorer', 'outil-scikit-learn', 'outil-bertopic', 'outil-topicmodels', 'outil-quanteda'],
        'variants' => [
            [
                'slug' => 'python-scikit-learn-bertopic',
                'language' => 'python',
                'libraries' => ['scikit-learn', 'bertopic', 'umap-learn', 'hdbscan'],
                'target_versions' => ['Python 3.12', 'scikit-learn 1.6', 'BERTopic 0.16', 'umap-learn 0.5', 'hdbscan 0.8'],
                'executed' => false,
                'code' => <<<'PY'
from bertopic import BERTopic
from hdbscan import HDBSCAN
from sklearn.decomposition import LatentDirichletAllocation
from sklearn.feature_extraction.text import CountVectorizer
from umap import UMAP

documents = [
    "livraison rapide colis reçu en deux jours livraison soignée",
    "colis livré en retard livraison lente transporteur injoignable",
    "transporteur rapide colis bien emballé livraison ponctuelle",
    "batterie faible écran rayé produit défectueux",
    "écran cassé batterie qui chauffe produit défectueux",
    "produit conforme écran lumineux batterie solide",
    "remboursement refusé service client injoignable",
    "service client aimable remboursement rapide",
    "remboursement en attente service client lent",
]
mots_vides = ["en", "qui", "bien"]

# 1. LDA travaille sur des comptages bruts (sac de mots), pas sur du TF-IDF.
compteur = CountVectorizer(stop_words=mots_vides)
X = compteur.fit_transform(documents)
lda = LatentDirichletAllocation(n_components=3, learning_method="batch",
                                max_iter=50, random_state=42)
themes_docs = lda.fit_transform(X)

# 2. Les 5 mots les plus probables de chaque thème.
vocabulaire = compteur.get_feature_names_out()
for k, poids in enumerate(lda.components_):
    print("Thème", k, ":", [vocabulaire[i] for i in poids.argsort()[::-1][:5]])

# 3. Répartition de chaque document entre les thèmes (chaque ligne somme à 1).
print(themes_docs.round(2))

# 4. BERTopic : plongements de phrases, UMAP, HDBSCAN (prévu pour des centaines de textes).
sujets = BERTopic(
    language="multilingual",
    umap_model=UMAP(n_neighbors=3, n_components=2, metric="cosine", random_state=42),
    hdbscan_model=HDBSCAN(min_cluster_size=2),
    vectorizer_model=CountVectorizer(stop_words=mots_vides),
)
themes, probabilites = sujets.fit_transform(documents)
print(sujets.get_topic_info())
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'LatentDirichletAllocation et CountVectorizer viennent de scikit-learn. BERTopic s’installe avec pip install bertopic, qui installe aussi umap-learn et hdbscan, utilisés ici pour adapter les réglages à un petit corpus.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Le corpus', 'explanation' => 'Neuf avis déjà nettoyés, écrits pour contenir trois sujets : la livraison, la qualité du produit et le service après-vente. Une courte liste de mots vides complète le nettoyage.', 'line_start' => 7, 'line_end' => 18],
                    ['title' => 'Estimer le modèle LDA', 'explanation' => 'CountVectorizer produit la matrice des comptages. LatentDirichletAllocation estime 3 thèmes ; learning_method="batch" utilise tout le corpus à chaque itération (adapté aux petits corpus) et random_state fixe le hasard. fit_transform renvoie la part de chaque thème dans chaque document.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Lire les thèmes', 'explanation' => 'lda.components_ contient, pour chaque thème, un poids par mot. argsort()[::-1][:5] donne les cinq mots de plus fort poids, que l’on affiche pour nommer le thème.', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Thèmes de chaque document', 'explanation' => 'Chaque ligne de themes_docs donne la répartition d’un document entre les trois thèmes. round(2) arrondit pour la lecture.', 'line_start' => 32, 'line_end' => 33],
                    ['title' => 'BERTopic', 'explanation' => 'language="multilingual" choisit un modèle de plongements de phrases qui comprend le français. Les réglages par défaut d’UMAP (15 voisins) et de HDBSCAN (10 documents par thème au minimum) sont trop grands pour 9 documents : on les réduit. vectorizer_model sert à décrire chaque thème par ses mots. fit_transform renvoie le thème de chaque document et get_topic_info le tableau récapitulatif. Sur un vrai corpus, gardez les réglages par défaut.', 'line_start' => 35, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'n_components', 'role' => 'Nombre de thèmes de LDA.', 'effect_if_increased' => 'Plus de thèmes donne des sujets plus fins, mais certains deviennent redondants ou difficiles à nommer.', 'starting_value' => '5 à 20 sur un vrai corpus, à comparer'],
                    ['name' => 'max_iter', 'role' => 'Nombre de passages de l’algorithme sur le corpus.', 'effect_if_increased' => 'Plus d’itérations stabilise les thèmes, au prix du temps de calcul.', 'starting_value' => '20 à 50'],
                    ['name' => 'min_cluster_size', 'role' => 'Nombre minimal de documents pour former un thème dans BERTopic (HDBSCAN).', 'effect_if_increased' => 'Une valeur plus grande donne moins de thèmes, plus gros, et plus de documents classés en bruit (-1).', 'starting_value' => '10 (par défaut) sur un vrai corpus'],
                    ['name' => 'n_neighbors', 'role' => 'Nombre de voisins utilisés par UMAP pour réduire les plongements.', 'effect_if_increased' => 'Une valeur plus grande privilégie la structure globale et donne des thèmes plus larges.', 'starting_value' => '15 (par défaut)'],
                ],
            ],
            [
                'slug' => 'r-topicmodels',
                'language' => 'r',
                'libraries' => ['quanteda', 'topicmodels'],
                'target_versions' => ['R 4.4', 'quanteda 4.1', 'topicmodels 0.2-17'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages({
  library(quanteda)
  library(topicmodels)
})

documents <- c(
  "livraison rapide colis reçu en deux jours livraison soignée",
  "colis livré en retard livraison lente transporteur injoignable",
  "transporteur rapide colis bien emballé livraison ponctuelle",
  "batterie faible écran rayé produit défectueux",
  "écran cassé batterie qui chauffe produit défectueux",
  "produit conforme écran lumineux batterie solide",
  "remboursement refusé service client injoignable",
  "service client aimable remboursement rapide",
  "remboursement en attente service client lent"
)

# 1. Matrice documents-termes (comptages), mots vides retirés.
dtm <- tokens(documents, remove_punct = TRUE) |>
  tokens_remove(c("en", "qui", "bien")) |>
  dfm()

# 2. LDA à 3 thèmes, échantillonnage de Gibbs, graine fixée.
lda <- LDA(convert(dtm, to = "topicmodels"), k = 3, method = "Gibbs",
           control = list(seed = 42, iter = 1000, burnin = 200))

# 3. Les 5 mots les plus probables de chaque thème.
print(terms(lda, 5))

# 4. Répartition de chaque document entre les thèmes, et thème principal.
print(round(posterior(lda)$topics, 2))
print(topics(lda))
RCODE,
                'explanations' => [
                    ['title' => 'Charger les packages', 'explanation' => 'quanteda construit la matrice documents-termes, topicmodels estime le modèle LDA.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Le corpus', 'explanation' => 'Les mêmes neuf avis qu’en Python, centrés sur trois sujets.', 'line_start' => 6, 'line_end' => 16],
                    ['title' => 'Matrice des comptages', 'explanation' => 'tokens découpe en mots, tokens_remove retire quelques mots vides, dfm compte chaque mot dans chaque document. LDA attend des comptages entiers, jamais un TF-IDF.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Estimer LDA', 'explanation' => 'convert transforme la dfm au format attendu par topicmodels. method = "Gibbs" utilise l’échantillonnage de Gibbs ; burnin écarte les 200 premières itérations, le temps que l’algorithme se stabilise, et seed rend le résultat reproductible.', 'line_start' => 23, 'line_end' => 25],
                    ['title' => 'Lire les thèmes', 'explanation' => 'terms(lda, 5) renvoie une matrice avec, pour chaque thème (en colonne), ses cinq mots les plus probables.', 'line_start' => 27, 'line_end' => 28],
                    ['title' => 'Thèmes des documents', 'explanation' => 'posterior(lda)$topics donne la part de chaque thème dans chaque document (chaque ligne somme à 1). topics(lda) donne le numéro du thème principal de chaque document.', 'line_start' => 30, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'k', 'role' => 'Nombre de thèmes.', 'effect_if_increased' => 'Plus de thèmes donne des sujets plus fins mais moins lisibles.', 'starting_value' => '5 à 20, à comparer (package ldatuning)'],
                    ['name' => 'iter', 'role' => 'Nombre d’itérations de l’échantillonnage de Gibbs.', 'effect_if_increased' => 'Plus d’itérations stabilise l’estimation, au prix du temps de calcul.', 'starting_value' => '1000 à 2000'],
                    ['name' => 'burnin', 'role' => 'Itérations initiales ignorées.', 'effect_if_increased' => 'Une valeur plus grande écarte mieux la phase d’instabilité du début.', 'starting_value' => '10 à 20 % de iter'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-plongements-mots',
        'title' => 'Plongements de mots : Word2Vec, GloVe, FastText',
        'level' => 'intermediaire',
        'summary' => 'Représenter chaque mot par un vecteur de nombres qui capture son sens, de sorte que des mots employés dans les mêmes contextes aient des vecteurs proches.',
        'principle' => 'Dans un sac de mots, « livraison » et « expédition » sont deux colonnes sans aucun lien. Un plongement de mots (word embedding) représente au contraire chaque mot par un vecteur dense de quelques dizaines à quelques centaines de nombres. L’idée de départ est simple : un mot se définit par les mots qui l’entourent. Word2Vec apprend ces vecteurs avec un petit réseau de neurones qui prédit les mots voisins d’un mot (variante skip-gram) ou un mot à partir de ses voisins (variante CBOW). Deux mots employés dans les mêmes contextes finissent avec des vecteurs proches, au sens de la similarité cosinus. GloVe obtient un résultat comparable à partir du tableau des cooccurrences de tout le corpus. FastText découpe en plus chaque mot en morceaux de quelques lettres (n-grammes de caractères), ce qui lui permet de construire un vecteur pour un mot jamais vu, comme une faute de frappe ou un pluriel : un atout pour le français et ses nombreuses formes. Sur un petit corpus, on utilise plutôt des vecteurs préentraînés sur Wikipédia et le Web.',
        'when_to_use' => [
            'Pour mesurer la proximité de sens entre mots et trouver des synonymes ou des termes voisins dans un domaine.',
            'Comme couche d’entrée d’un réseau de neurones (RNN, LSTM) qui traite du texte.',
            'Pour représenter un document court par la moyenne des vecteurs de ses mots, puis le classer ou le regrouper.',
        ],
        'when_to_avoid' => [
            'Quand un mot change de sens selon le contexte (« avocat » le fruit ou le métier) : Word2Vec donne un seul vecteur par mot, les modèles de type BERT donnent un vecteur par occurrence.',
            'Pour entraîner vos propres vecteurs sur quelques centaines de phrases : le résultat est très bruité, prenez des vecteurs préentraînés.',
            'Quand l’interprétabilité est prioritaire : une dimension d’un plongement n’a pas de sens lisible, contrairement à une colonne de TF-IDF.',
        ],
        'result_reading' => 'La première ligne affiche les cinq premières coordonnées du vecteur de « livraison » : des nombres décimaux petits, positifs ou négatifs, qui n’ont pas de sens pris un par un. most_similar renvoie une liste de trois couples (mot, similarité cosinus), triés par similarité décroissante ; la similarité va de -1 à 1. Dans ce corpus construit pour l’exemple, « expédition » devrait arriver en tête pour « livraison », car les deux mots ont exactement les mêmes voisins. La similarité entre « rapide » et « lente » est souvent élevée : des antonymes apparaissent dans les mêmes contextes, et un plongement ne sait pas qu’ils s’opposent. Pour FastText, le premier print affiche False (« livraisons » n’a jamais été vu), et le second renvoie quand même des voisins, construits à partir des morceaux du mot. La dernière partie ne s’exécute que si le fichier de vecteurs préentraînés est présent ; on attend alors « reine » parmi les premières réponses à roi - homme + femme. Sur un corpus réel, des voisins sans rapport signalent trop peu de données ou trop peu d’époques.',
        'report_sentence' => null,
        'common_errors' => [
            'Entraîner Word2Vec sur un petit corpus et prendre les voisins pour des vérités : les similarités sont instables d’une exécution à l’autre.',
            'Oublier de nettoyer le texte (minuscules, ponctuation) avant l’entraînement : « Livraison » et « livraison » auraient deux vecteurs.',
            'Croire que deux mots proches sont synonymes : ils sont seulement employés dans des contextes semblables, comme les antonymes.',
            'Demander le vecteur d’un mot absent du vocabulaire Word2Vec : KeyError. Vérifiez avec « mot in modele.wv » ou utilisez FastText.',
            'Charger un fichier de vecteurs préentraînés complet sans limit : plusieurs gigaoctets en mémoire. limit garde les mots les plus fréquents.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-gensim'],
        'variants' => [
            [
                'slug' => 'python-gensim',
                'language' => 'python',
                'libraries' => ['gensim'],
                'target_versions' => ['Python 3.12', 'gensim 4.3'],
                'executed' => false,
                'code' => <<<'PY'
from pathlib import Path

from gensim.models import FastText, KeyedVectors, Word2Vec

# Corpus jouet : des phrases déjà nettoyées et découpées en mots.
phrases = [
    ["livraison", "rapide", "colis", "reçu"],
    ["livraison", "lente", "colis", "abîmé"],
    ["expédition", "rapide", "colis", "reçu"],
    ["expédition", "lente", "colis", "perdu"],
    ["service", "client", "aimable", "réponse", "rapide"],
    ["service", "client", "injoignable", "réponse", "lente"],
    ["remboursement", "rapide", "service", "client"],
    ["remboursement", "refusé", "service", "client"],
] * 50  # répété pour que l'apprentissage voie assez d'exemples

# 1. Word2Vec (skip-gram) : un vecteur de 50 nombres par mot.
w2v = Word2Vec(phrases, vector_size=50, window=3, min_count=1, sg=1,
               epochs=20, seed=42, workers=1)
print(w2v.wv["livraison"][:5])
print(w2v.wv.most_similar("livraison", topn=3))
print(w2v.wv.similarity("rapide", "lente"))

# 2. FastText : vecteurs construits à partir de morceaux de mots (n-grammes de caractères).
ft = FastText(phrases, vector_size=50, window=3, min_count=1, min_n=3, max_n=5,
              epochs=20, seed=42, workers=1)
print("livraisons" in ft.wv.key_to_index)  # mot absent du vocabulaire
print(ft.wv.most_similar("livraisons", topn=3))  # possible malgré tout

# 3. Vecteurs préentraînés en français (fichier cc.fr.300.vec à télécharger
#    sur fasttext.cc, plusieurs gigaoctets une fois décompressé).
fichier = Path("cc.fr.300.vec")
if fichier.exists():
    vecteurs = KeyedVectors.load_word2vec_format(str(fichier), limit=100_000)
    print(vecteurs.most_similar(positive=["roi", "femme"], negative=["homme"], topn=3))
PY,
                'explanations' => [
                    ['title' => 'Importer gensim', 'explanation' => 'gensim fournit Word2Vec, FastText et KeyedVectors (des vecteurs déjà calculés, sans le modèle qui les a produits). Path sert à vérifier qu’un fichier existe.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Le corpus', 'explanation' => 'gensim attend une liste de phrases, chacune étant une liste de mots déjà nettoyés. « livraison » et « expédition » ont volontairement les mêmes voisins. La multiplication par 50 répète le corpus pour que le réseau ait assez d’exemples ; sur de vraies données, il faut des milliers de phrases différentes.', 'line_start' => 5, 'line_end' => 15],
                    ['title' => 'Entraîner Word2Vec', 'explanation' => 'vector_size fixe la taille des vecteurs, window le nombre de voisins regardés de chaque côté, min_count le nombre minimal d’apparitions d’un mot, sg=1 choisit skip-gram (sg=0 pour CBOW), epochs le nombre de passages sur le corpus. seed et workers=1 rendent l’entraînement reproductible.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Interroger les vecteurs', 'explanation' => 'w2v.wv contient les vecteurs. On affiche les cinq premières coordonnées d’un mot, ses trois voisins les plus proches (most_similar) et la similarité cosinus entre deux mots (similarity).', 'line_start' => 20, 'line_end' => 22],
                    ['title' => 'FastText et les mots inconnus', 'explanation' => 'FastText apprend aussi un vecteur pour chaque morceau de 3 à 5 caractères (min_n, max_n). « livraisons » n’est pas dans le vocabulaire, mais ses morceaux (« liv », « vrai », « sons »…) le sont : FastText additionne leurs vecteurs et peut proposer des voisins.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Vecteurs préentraînés', 'explanation' => 'Facebook a publié des vecteurs FastText pour le français, appris sur Wikipédia et Common Crawl. load_word2vec_format lit ce format texte ; limit ne garde que les 100 000 mots les plus fréquents pour économiser la mémoire. Des vecteurs GloVe se chargent de la même façon (ajoutez no_header=True pour un fichier GloVe brut). Le test analogique roi - homme + femme vérifie que les vecteurs capturent des relations de sens.', 'line_start' => 30, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'vector_size', 'role' => 'Nombre de dimensions de chaque vecteur de mot.', 'effect_if_increased' => 'Des vecteurs plus grands captent plus de nuances mais demandent plus de données.', 'starting_value' => '100 à 300 sur un vrai corpus'],
                    ['name' => 'window', 'role' => 'Nombre de mots de contexte pris de chaque côté.', 'effect_if_increased' => 'Une fenêtre large capte des proximités de thème ; une fenêtre étroite des proximités de fonction grammaticale.', 'starting_value' => '5'],
                    ['name' => 'min_count', 'role' => 'Nombre minimal d’apparitions pour qu’un mot ait un vecteur.', 'effect_if_increased' => 'Une valeur plus haute ignore les mots rares, dont les vecteurs seraient peu fiables.', 'starting_value' => '5 sur un vrai corpus'],
                    ['name' => 'sg', 'role' => 'Algorithme : 1 pour skip-gram, 0 pour CBOW.', 'effect_if_increased' => 'Skip-gram est meilleur pour les mots rares ; CBOW est plus rapide.', 'starting_value' => '1'],
                    ['name' => 'min_n, max_n', 'role' => 'Longueur des morceaux de mots utilisés par FastText.', 'effect_if_increased' => 'Des morceaux plus longs sont plus spécifiques mais moins partagés entre mots.', 'starting_value' => '3 et 6 (valeurs par défaut)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-rnn-lstm-gru',
        'title' => 'RNN, LSTM, GRU : modéliser des séquences',
        'level' => 'avance',
        'summary' => 'Comprendre les réseaux récurrents, qui lisent un texte mot après mot en gardant une mémoire, et entraîner un petit classifieur LSTM ou GRU avec PyTorch.',
        'principle' => 'Un réseau de neurones récurrent (RNN, recurrent neural network) lit une séquence élément par élément, ici mot après mot. À chaque pas, il combine le mot courant avec un état caché, une sorte de mémoire résumant ce qu’il a déjà lu, et produit un nouvel état. Après le dernier mot, cet état résume toute la phrase et sert à la classer. Le RNN simple oublie vite : lors de l’apprentissage, le gradient diminue à chaque pas en remontant la séquence (problème du gradient qui s’évanouit). Le LSTM (long short-term memory) ajoute une cellule mémoire et trois portes (oubli, entrée, sortie) qui décident quoi garder, quoi ajouter et quoi transmettre. Le GRU (gated recurrent unit) simplifie le LSTM avec deux portes, pour des résultats souvent proches et un calcul plus rapide. Avant les Transformers, ces réseaux étaient la référence pour le texte, la parole et les séries temporelles ; ils restent utiles sur de petites données ou des appareils peu puissants.',
        'when_to_use' => [
            'Pour des séquences où l’ordre compte : phrases, signaux, séries temporelles, suites d’événements d’un client.',
            'Quand vous avez peu de puissance de calcul et que les Transformers sont trop lourds.',
            'Pour comprendre les notions d’état caché et de mémoire avant d’aborder l’attention et les Transformers.',
        ],
        'when_to_avoid' => [
            'Pour classer des textes en français avec assez de données : un CamemBERT affiné fait presque toujours mieux.',
            'Pour des séquences très longues (documents de plusieurs pages) : même un LSTM finit par oublier le début.',
            'Avec une dizaine d’exemples comme ici : le réseau apprend les phrases par cœur. L’exemple montre la mécanique, pas des performances.',
        ],
        'result_reading' => 'La première ligne affiche la perte finale après 100 époques. La perte (entropie croisée binaire) part d’environ 0,69, la valeur d’un modèle qui répond 50 % au hasard, et doit descendre nettement, vers quelques centièmes sur ces six phrases que le réseau finit par connaître par cœur. Si elle reste vers 0,69, le réseau n’apprend pas : vérifiez le taux d’apprentissage et les étiquettes. La dernière ligne affiche un tenseur contenant une probabilité entre 0 et 1, celle que l’avis soit positif ; pour « vendeur injoignable et colis cassé », on attend une valeur faible, sous 0,5. Le mot « cassé » est absent du vocabulaire et devient le jeton <inconnu> : le réseau s’appuie sur « vendeur », « injoignable » et « colis ». Remplacez cellule="lstm" par cellule="gru" pour comparer ; sur un vrai jeu de données, comparez les deux sur un jeu de validation, pas sur l’apprentissage.',
        'report_sentence' => null,
        'common_errors' => [
            'Prendre l’état caché après les jetons de remplissage (padding) : sans pack_padded_sequence, une phrase courte est « lue » jusqu’au bout des zéros ajoutés.',
            'Oublier optimiseur.zero_grad() : les gradients s’additionnent d’un pas à l’autre et l’apprentissage diverge.',
            'Appliquer une sigmoïde dans le modèle puis utiliser BCEWithLogitsLoss, qui en applique déjà une : la perte est faussée.',
            'Évaluer sans modele.eval() et torch.no_grad() : le dropout reste actif et les gradients sont calculés inutilement.',
            'Construire le vocabulaire sur toutes les données, test compris : c’est une fuite de données. Construisez-le sur l’apprentissage et prévoyez un jeton <inconnu>.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch import nn
from torch.nn.utils.rnn import pack_padded_sequence, pad_sequence

torch.manual_seed(42)
phrases = [
    ("livraison rapide et produit parfait", 1), ("je recommande ce vendeur", 1),
    ("service client très réactif", 1), ("colis abîmé et vendeur injoignable", 0),
    ("produit défectueux je ne recommande pas", 0), ("livraison très lente", 0),
]
mots = sorted({m for texte, _ in phrases for m in texte.split()})
vocab = {"<pad>": 0, "<inconnu>": 1, **{m: i + 2 for i, m in enumerate(mots)}}

def encoder(textes):
    seqs = [torch.tensor([vocab.get(m, 1) for m in t.split()]) for t in textes]
    longueurs = torch.tensor([len(s) for s in seqs])
    return pad_sequence(seqs, batch_first=True, padding_value=0), longueurs

class ClassifieurRNN(nn.Module):
    def __init__(self, taille_vocab, dim_emb=16, dim_cachee=32, cellule="lstm"):
        super().__init__()
        self.emb = nn.Embedding(taille_vocab, dim_emb, padding_idx=0)
        recurrent = nn.LSTM if cellule == "lstm" else nn.GRU
        self.rnn = recurrent(dim_emb, dim_cachee, batch_first=True)
        self.sortie = nn.Linear(dim_cachee, 1)

    def forward(self, x, longueurs):
        paquet = pack_padded_sequence(self.emb(x), longueurs, batch_first=True, enforce_sorted=False)
        _, etat = self.rnn(paquet)
        h = etat[0] if isinstance(etat, tuple) else etat  # le LSTM renvoie (h, c)
        return self.sortie(h[-1]).squeeze(1)

X, longueurs = encoder([texte for texte, _ in phrases])
y = torch.tensor([float(c) for _, c in phrases])
modele = ClassifieurRNN(len(vocab), cellule="lstm")  # cellule="gru" pour un GRU
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.01)
for epoque in range(100):
    optimiseur.zero_grad()
    perte = nn.functional.binary_cross_entropy_with_logits(modele(X, longueurs), y)
    perte.backward()
    optimiseur.step()
print("Perte finale :", round(perte.item(), 4))
modele.eval()
with torch.no_grad():
    print(torch.sigmoid(modele(*encoder(["vendeur injoignable et colis cassé"]))))
PY,
                'explanations' => [
                    ['title' => 'Importer PyTorch', 'explanation' => 'nn contient les couches (Embedding, LSTM, GRU, Linear). pad_sequence complète les phrases courtes avec des zéros pour former un tableau rectangulaire ; pack_padded_sequence indique ensuite au réseau la vraie longueur de chaque phrase.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Données et vocabulaire', 'explanation' => 'Six phrases étiquetées 1 (positif) ou 0 (négatif). Le vocabulaire associe un numéro à chaque mot, en réservant 0 au remplissage (<pad>) et 1 aux mots inconnus (<inconnu>). torch.manual_seed fixe l’initialisation aléatoire des poids.', 'line_start' => 5, 'line_end' => 12],
                    ['title' => 'Encoder les phrases', 'explanation' => 'encoder remplace chaque mot par son numéro (1 s’il est inconnu), note la longueur de chaque phrase, puis complète avec des 0 pour que toutes aient la même longueur. On obtient un tenseur de forme (nombre de phrases, longueur maximale).', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Définir le réseau', 'explanation' => 'nn.Embedding transforme chaque numéro de mot en vecteur de 16 nombres appris pendant l’entraînement (padding_idx=0 laisse le vecteur de remplissage à zéro). La couche récurrente, LSTM ou GRU selon l’argument cellule, lit ces vecteurs dans l’ordre et tient un état caché de 32 nombres. nn.Linear transforme l’état final en un score.', 'line_start' => 19, 'line_end' => 25],
                    ['title' => 'Le passage avant', 'explanation' => 'pack_padded_sequence empêche le réseau de lire les zéros de remplissage. Le LSTM renvoie un couple (h, c) : état caché et cellule mémoire ; le GRU renvoie seulement h. h[-1] est l’état caché de la dernière couche après le dernier vrai mot. squeeze(1) donne un score par phrase.', 'line_start' => 27, 'line_end' => 31],
                    ['title' => 'Entraîner', 'explanation' => 'Adam ajuste les poids avec un taux d’apprentissage de 0,01. À chaque époque : remise à zéro des gradients, calcul de la perte d’entropie croisée binaire (qui applique elle-même la sigmoïde aux scores), rétropropagation (backward), puis mise à jour des poids (step). On affiche la perte finale.', 'line_start' => 33, 'line_end' => 42],
                    ['title' => 'Prédire', 'explanation' => 'eval passe le modèle en mode évaluation et no_grad désactive le calcul des gradients. encoder renvoie le tenseur et les longueurs, que l’étoile transmet comme deux arguments. La sigmoïde transforme le score en probabilité d’être positif.', 'line_start' => 43, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'dim_emb', 'role' => 'Taille des vecteurs de mots appris par la couche Embedding.', 'effect_if_increased' => 'Des vecteurs plus grands captent plus de nuances mais demandent plus de données.', 'starting_value' => '50 à 300 sur un vrai corpus (ou vecteurs préentraînés)'],
                    ['name' => 'dim_cachee', 'role' => 'Taille de l’état caché, la mémoire du réseau.', 'effect_if_increased' => 'Plus de mémoire permet de modéliser des phrases plus complexes, avec plus de risque de surapprentissage.', 'starting_value' => '64 à 256'],
                    ['name' => 'cellule', 'role' => 'Type de couche récurrente : "lstm" ou "gru".', 'effect_if_increased' => 'Le GRU a moins de paramètres et s’entraîne plus vite ; le LSTM retient parfois mieux les dépendances longues.', 'starting_value' => '"lstm"'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage de l’optimiseur Adam.', 'effect_if_increased' => 'Trop grand, la perte oscille ou diverge ; trop petit, l’apprentissage est très lent.', 'starting_value' => '0.001 à 0.01'],
                    ['name' => 'range(100)', 'role' => 'Nombre d’époques (passages sur les données).', 'effect_if_increased' => 'Plus d’époques réduit la perte d’apprentissage, jusqu’au surapprentissage ; surveillez une perte de validation.', 'starting_value' => '10 à 50 avec un jeu de validation'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-transformers-attention',
        'title' => 'Transformers et attention : architecture, auto-attention, encodeur et décodeur',
        'level' => 'avance',
        'summary' => 'Comprendre le mécanisme d’attention en le codant pas à pas, puis reconnaître les briques d’un Transformer (encodeur, décodeur, masque causal) dans PyTorch.',
        'principle' => 'Un Transformer lit tous les mots d’une phrase en même temps, au lieu de les lire un par un comme un RNN. Pour que chaque mot tienne compte des autres, il utilise l’auto-attention (self-attention). Chaque mot produit trois vecteurs : une requête (query, ce que le mot cherche), une clé (key, ce qu’il offre) et une valeur (value, l’information qu’il transmet). Le score entre deux mots est le produit scalaire de la requête de l’un et de la clé de l’autre, divisé par la racine de la dimension pour éviter des valeurs trop grandes. Une fonction softmax transforme ces scores en poids positifs qui somment à 1, et le nouveau vecteur de chaque mot est la moyenne de toutes les valeurs, pondérée par ces poids. Plusieurs têtes d’attention (multi-head) font ce calcul en parallèle pour capter différents types de liens. Comme l’attention ignore l’ordre, on ajoute à chaque mot un encodage de position. L’encodeur (utilisé par BERT) voit toute la phrase ; le décodeur (utilisé par GPT) applique un masque causal pour qu’un mot ne voie que les mots précédents, ce qui permet de générer du texte mot après mot.',
        'when_to_use' => [
            'Pour comprendre ce qui se passe dans BERT, CamemBERT, GPT ou tout grand modèle de langage avant de les utiliser.',
            'Pour construire un petit Transformer sur mesure (séquences de capteurs, de produits achetés, de codes médicaux).',
            'Pour analyser les poids d’attention d’un modèle et voir quels mots il relie entre eux.',
        ],
        'when_to_avoid' => [
            'Pour entraîner un modèle de langue complet à partir de zéro : cela demande des milliards de mots et beaucoup de GPU. Partez d’un modèle préentraîné (fiche suivante).',
            'Pour de très longues séquences sans précaution : le coût de l’attention croît avec le carré de la longueur.',
            'Pour expliquer à coup sûr une décision : les poids d’attention donnent une indication, pas une explication complète.',
        ],
        'result_reading' => 'Le premier print affiche torch.Size([6, 8]) : un nouveau vecteur de 8 nombres pour chacun des 6 mots. Le second affiche une liste de 6 couples (mot, poids) : les poids d’attention du mot « chat » envers chaque mot de la phrase. Ils sont positifs et leur somme vaut 1. Comme les plongements et les matrices W sont aléatoires, ces poids n’ont pas de sens linguistique ici : dans un modèle entraîné, « dort » prêterait sans doute beaucoup d’attention à « chat ». La matrice suivante (6 × 6) montre l’attention masquée du décodeur : tout ce qui est au-dessus de la diagonale vaut 0, la première ligne vaut 1 sur le premier mot, puisque le premier mot ne voit que lui-même. Les formes suivantes doivent être (1, 6, 8) pour la sortie multi-têtes et (1, 6, 6) pour ses poids (moyennés sur les têtes), (1, 6, 8) pour l’encodeur et (1, 4, 8) pour le décodeur, qui produit une sortie par mot de la séquence cible. Une erreur de forme signale presque toujours un oubli de batch_first=True.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier la division par la racine de la dimension : les scores deviennent très grands, la softmax donne presque tout le poids à un seul mot et l’apprentissage se bloque.',
            'Appliquer la softmax sur le mauvais axe : chaque ligne (un mot qui regarde les autres) doit sommer à 1, d’où dim=-1.',
            'Oublier l’encodage de position : le Transformer traite alors « le chien mord l’homme » et « l’homme mord le chien » de la même façon.',
            'Confondre les deux conventions de masque : masked_fill met -inf là où le masque vaut True, tandis que generate_square_subsequent_mask renvoie directement une matrice avec -inf au-dessus de la diagonale.',
            'Mélanger les formes (séquence, lot, dimension) et (lot, séquence, dimension) : précisez batch_first=True sur toutes les couches.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'domaine-deep-learning', 'objectif-traiter-texte', 'etape-entrainer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import math

import torch
from torch import nn

torch.manual_seed(42)
mots = ["le", "chat", "dort", "sur", "le", "canapé"]
n, d = len(mots), 8

# 1. Plongements des mots (aléatoires ici) et encodage de position sinusoïdal.
X = torch.randn(n, d)
position = torch.arange(n).unsqueeze(1)
frequences = torch.exp(torch.arange(0, d, 2) * (-math.log(10000.0) / d))
X[:, 0::2] += torch.sin(position * frequences)
X[:, 1::2] += torch.cos(position * frequences)

# 2. Auto-attention pas à pas : requêtes, clés, valeurs.
W_q, W_k, W_v = (nn.Linear(d, d, bias=False) for _ in range(3))
Q, K, V = W_q(X), W_k(X), W_v(X)
scores = Q @ K.T / math.sqrt(d)       # similarité de chaque mot avec chaque autre
poids = torch.softmax(scores, dim=-1)  # chaque ligne somme à 1
sortie = poids @ V                     # moyenne pondérée des valeurs
print(sortie.shape)
print(list(zip(mots, poids[1].detach().round(decimals=2).tolist())))

# 3. Masque causal du décodeur : un mot ne voit pas les mots suivants.
masque = torch.triu(torch.ones(n, n, dtype=torch.bool), diagonal=1)
poids_dec = torch.softmax(scores.masked_fill(masque, float("-inf")), dim=-1)
print(poids_dec.detach().round(decimals=2))

# 4. Les mêmes calculs avec les briques de PyTorch (plusieurs têtes, couches empilées).
lot = X.unsqueeze(0)  # forme (1 phrase, 6 mots, 8 dimensions)
mha = nn.MultiheadAttention(embed_dim=d, num_heads=2, batch_first=True)
sortie_mha, poids_mha = mha(lot, lot, lot)
print(sortie_mha.shape, poids_mha.shape)
couche_enc = nn.TransformerEncoderLayer(d_model=d, nhead=2, dim_feedforward=32, batch_first=True)
encodeur = nn.TransformerEncoder(couche_enc, num_layers=2)
memoire = encodeur(lot)
print(memoire.shape)
couche_dec = nn.TransformerDecoderLayer(d_model=d, nhead=2, dim_feedforward=32, batch_first=True)
decodeur = nn.TransformerDecoder(couche_dec, num_layers=2)
cible = torch.randn(1, 4, d)  # 4 mots déjà générés
masque_cible = nn.Transformer.generate_square_subsequent_mask(4)
print(decodeur(cible, memoire, tgt_mask=masque_cible).shape)
PY,
                'explanations' => [
                    ['title' => 'Une phrase de six mots', 'explanation' => 'On travaille sur la phrase « le chat dort sur le canapé ». n est le nombre de mots, d la dimension des vecteurs (768 dans BERT, 8 ici pour que tout reste lisible). La graine rend les tirages aléatoires reproductibles.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Plongements et positions', 'explanation' => 'Chaque mot reçoit un vecteur aléatoire, qui serait appris dans un vrai modèle. On lui ajoute un encodage de position : des sinus sur les colonnes paires et des cosinus sur les colonnes impaires, à des fréquences différentes, pour que chaque position ait une signature unique. Sans cela, l’attention ne saurait pas dans quel ordre sont les mots.', 'line_start' => 10, 'line_end' => 15],
                    ['title' => 'Auto-attention pas à pas', 'explanation' => 'Trois couches linéaires produisent les requêtes Q, les clés K et les valeurs V. Q @ K.T calcule le produit scalaire de chaque requête avec chaque clé : une matrice 6 × 6 de scores, divisée par la racine de d. La softmax ligne par ligne transforme les scores en poids, puis poids @ V fait la moyenne pondérée des valeurs. On affiche la forme du résultat et les poids du mot « chat » (ligne 1, la numérotation commençant à 0). detach sépare le tenseur du calcul des gradients avant l’arrondi.', 'line_start' => 17, 'line_end' => 24],
                    ['title' => 'Masque causal', 'explanation' => 'torch.triu avec diagonal=1 crée une matrice qui vaut True strictement au-dessus de la diagonale, c’est-à-dire pour les mots situés après le mot courant. masked_fill remplace ces scores par moins l’infini, que la softmax transforme en poids nuls. C’est ce qui permet à un décodeur comme GPT de prédire le mot suivant sans tricher.', 'line_start' => 26, 'line_end' => 29],
                    ['title' => 'Attention multi-têtes', 'explanation' => 'unsqueeze(0) ajoute la dimension du lot (batch). nn.MultiheadAttention fait le calcul précédent avec 2 têtes de dimension 4, puis recolle leurs résultats. On lui passe trois fois la même séquence, d’où le nom d’auto-attention. Il renvoie la sortie et les poids moyens des têtes.', 'line_start' => 31, 'line_end' => 35],
                    ['title' => 'Encodeur', 'explanation' => 'Une couche d’encodeur enchaîne une attention multi-têtes et un petit réseau à deux couches (dim_feedforward neurones), avec connexions résiduelles et normalisation. nn.TransformerEncoder en empile deux. La sortie, de même forme que l’entrée, sert de mémoire au décodeur.', 'line_start' => 36, 'line_end' => 39],
                    ['title' => 'Décodeur', 'explanation' => 'Une couche de décodeur ajoute une attention croisée : les mots de la séquence cible regardent la mémoire de l’encodeur. generate_square_subsequent_mask crée le masque causal sous forme de -inf au-dessus de la diagonale. Le décodeur renvoie un vecteur par mot de la séquence cible, qu’une couche linéaire transformerait en probabilités sur le vocabulaire.', 'line_start' => 40, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'd (d_model, embed_dim)', 'role' => 'Dimension des vecteurs qui circulent dans le Transformer.', 'effect_if_increased' => 'Une dimension plus grande augmente la capacité du modèle et son coût de calcul.', 'starting_value' => '512 (Transformer d’origine), 768 (BERT base)'],
                    ['name' => 'num_heads, nhead', 'role' => 'Nombre de têtes d’attention ; d doit être divisible par ce nombre.', 'effect_if_increased' => 'Plus de têtes capte plus de types de relations, chaque tête ayant une dimension plus petite.', 'starting_value' => '8 ou 12'],
                    ['name' => 'dim_feedforward', 'role' => 'Nombre de neurones du réseau intermédiaire de chaque couche.', 'effect_if_increased' => 'Plus de neurones augmente la capacité et la mémoire utilisée.', 'starting_value' => '4 fois d'],
                    ['name' => 'num_layers', 'role' => 'Nombre de couches empilées.', 'effect_if_increased' => 'Plus de couches permet des représentations plus abstraites, avec un entraînement plus long et plus délicat.', 'starting_value' => '6 (Transformer d’origine), 12 (BERT base)'],
                    ['name' => 'batch_first', 'role' => 'Ordre des dimensions des tenseurs : (lot, séquence, dimension) si True.', 'effect_if_increased' => 'À False (défaut historique), PyTorch attend (séquence, lot, dimension).', 'starting_value' => 'True'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-bert-camembert',
        'title' => 'BERT et ses variantes françaises : affiner CamemBERT et FlauBERT',
        'level' => 'avance',
        'summary' => 'Adapter un modèle de langue préentraîné sur du français (CamemBERT, FlauBERT) à votre tâche de classification, avec la librairie Transformers de Hugging Face.',
        'principle' => 'BERT (Bidirectional Encoder Representations from Transformers) est un encodeur de Transformer préentraîné sur d’énormes quantités de texte à une tâche simple : deviner des mots masqués dans une phrase. Il en tire une connaissance générale de la langue. CamemBERT (Inria, entraîné sur 138 Go de texte français) et FlauBERT (CNRS et universités grenobloises) sont ses équivalents français. Pour les utiliser sur votre problème, on fait un affinage (fine-tuning) : on ajoute au-dessus du modèle une petite tête de classification, initialisée au hasard, puis on réentraîne l’ensemble quelques époques sur vos textes étiquetés, avec un petit taux d’apprentissage pour ne pas effacer ce que le modèle sait déjà. Le texte brut est découpé par le tokeniseur propre au modèle, en sous-mots (« inconfortable » peut devenir « in », « confort », « able »). Avec quelques centaines d’exemples, un modèle affiné dépasse souvent nettement un TF-IDF suivi d’une régression logistique.',
        'when_to_use' => [
            'Pour classer des textes français (sentiment, thème, intention, détection de spam) quand la précision compte.',
            'Quand le sens dépend du contexte, des négations ou de l’ordre des mots, mal captés par un sac de mots.',
            'Quand vous disposez d’au moins quelques centaines d’exemples étiquetés et d’un GPU (ou de patience sur CPU).',
        ],
        'when_to_avoid' => [
            'Sans GPU et avec un gros volume à traiter en temps réel : le modèle base compte 110 millions de paramètres. Une version distillée ou un TF-IDF peut suffire.',
            'Avec une dizaine d’exemples comme ici : le code montre la démarche, mais les scores obtenus ne veulent rien dire.',
            'Quand il faut expliquer simplement chaque décision : les coefficients d’une régression logistique sont plus faciles à présenter.',
        ],
        'result_reading' => 'Au chargement, Transformers affiche un avertissement indiquant que certains poids (classifier.dense, classifier.out_proj) sont nouvellement initialisés : c’est normal, c’est la tête de classification que vous allez entraîner. Pendant trainer.train(), une barre de progression défile, puis un tableau affiche à chaque époque la perte d’entraînement, la perte de validation et l’exactitude (accuracy). trainer.evaluate() renvoie un dictionnaire avec eval_loss, eval_accuracy et des informations de durée. Sur 10 textes, dont 3 en test, l’exactitude ne peut valoir que 0, 0,33, 0,67 ou 1, et elle varie beaucoup d’une exécution à l’autre : ne l’interprétez pas. La dernière ligne affiche une liste contenant un dictionnaire de la forme label et score : on attend le label negatif pour cet avis, avec un score (la probabilité) d’autant plus proche de 1 que le modèle est sûr de lui. Si toutes les prédictions donnent la même classe, le taux d’apprentissage est trop fort ou les données trop peu nombreuses.',
        'report_sentence' => 'Le modèle CamemBERT base, affiné pendant 3 époques sur n avis étiquetés (taux d’apprentissage 2e-5), atteint une exactitude de X et un F1 de Y sur le jeu de test, contre Z pour le modèle TF-IDF et régression logistique.',
        'common_errors' => [
            'Nettoyer le texte (minuscules, mots vides, lemmes) avant CamemBERT : le modèle a été entraîné sur du texte brut et perd de l’information.',
            'Utiliser un taux d’apprentissage de 1e-3 comme pour un petit réseau : le modèle oublie ce qu’il savait. Restez entre 1e-5 et 5e-5.',
            'Mélanger le tokeniseur d’un modèle avec un autre modèle (tokeniseur de BERT anglais et poids CamemBERT) : les numéros de sous-mots ne correspondent pas.',
            'Évaluer sur les textes d’entraînement : un modèle de cette taille les apprend par cœur en quelques époques.',
            'Oublier que FlauBERT demande le package sacremoses pour son tokeniseur : installez-le avant de changer nom_modele.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-hugging-face', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-transformers',
                'language' => 'python',
                'libraries' => ['transformers', 'datasets', 'torch', 'numpy'],
                'target_versions' => ['Python 3.12', 'Transformers 4.46', 'datasets 3.1', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from datasets import Dataset
from transformers import (AutoModelForSequenceClassification, AutoTokenizer, Trainer,
                          TrainingArguments, pipeline)

nom_modele = "almanach/camembert-base"  # ou "flaubert/flaubert_base_cased"
textes = [
    "Livraison rapide, produit conforme, je recommande.",
    "Très bon rapport qualité prix, chaussures confortables.",
    "Service client réactif, problème réglé en deux jours.",
    "Article reçu rapidement, très satisfait de mon achat.",
    "Le tissu est doux et la taille correspond, je suis ravie.",
    "Le colis est arrivé abîmé, service client injoignable.",
    "Produit décevant, la batterie ne tient pas.",
    "Remboursement refusé sans explication, très mécontent.",
    "Commande jamais reçue, je ne recommande pas.",
    "Livraison en retard de deux semaines, aucune excuse.",
]
donnees = Dataset.from_dict({"text": textes, "label": [1] * 5 + [0] * 5})
donnees = donnees.train_test_split(test_size=0.3, seed=42)

# 1. Tokeniseur du modèle : découpe en sous-mots, texte brut en entrée.
tokenizer = AutoTokenizer.from_pretrained(nom_modele)
donnees = donnees.map(lambda lot: tokenizer(lot["text"], truncation=True, max_length=64), batched=True)

# 2. Modèle préentraîné et nouvelle tête de classification à 2 sorties.
modele = AutoModelForSequenceClassification.from_pretrained(
    nom_modele, num_labels=2, id2label={0: "negatif", 1: "positif"},
    label2id={"negatif": 0, "positif": 1})

def exactitude(prediction):
    logits, vraies = prediction
    return {"accuracy": float((np.argmax(logits, axis=-1) == vraies).mean())}

# 3. Affinage : quelques époques, petit taux d'apprentissage.
args = TrainingArguments(output_dir="camembert-avis", num_train_epochs=3, learning_rate=2e-5,
                         per_device_train_batch_size=8, weight_decay=0.01,
                         eval_strategy="epoch", seed=42, report_to="none")
trainer = Trainer(model=modele, args=args, train_dataset=donnees["train"], eval_dataset=donnees["test"],
                  processing_class=tokenizer, compute_metrics=exactitude)
trainer.train()
print(trainer.evaluate())

# 4. Utiliser le modèle affiné sur un nouvel avis.
classifieur = pipeline("text-classification", model=modele, tokenizer=tokenizer)
print(classifieur("Le colis est arrivé en retard et le carton était déchiré."))
PY,
                'explanations' => [
                    ['title' => 'Importer et choisir le modèle', 'explanation' => 'datasets fournit le format de données de Hugging Face. Les classes Auto choisissent automatiquement la bonne architecture d’après le nom du modèle. almanach/camembert-base est le dépôt officiel de CamemBERT sur le Hub ; pour essayer FlauBERT, il suffit de changer ce nom. Le modèle (environ 450 Mo) est téléchargé au premier lancement.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Préparer les données', 'explanation' => 'Dix avis bruts, avec leurs majuscules et leur ponctuation, étiquetés 1 (positif) ou 0 (négatif). Dataset.from_dict crée le jeu de données ; les colonnes doivent s’appeler text et label pour être reconnues. train_test_split en garde 30 % pour l’évaluation.', 'line_start' => 7, 'line_end' => 20],
                    ['title' => 'Tokeniser', 'explanation' => 'Le tokeniseur de CamemBERT (SentencePiece) découpe chaque texte en sous-mots et les remplace par leurs numéros (input_ids), avec un masque d’attention. truncation et max_length coupent les textes trop longs. map applique la fonction à tout le jeu, par lots (batched=True).', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Charger le modèle et définir la métrique', 'explanation' => 'AutoModelForSequenceClassification charge CamemBERT et ajoute une tête de classification à 2 sorties, initialisée au hasard. id2label et label2id donnent des noms lisibles aux classes. La fonction exactitude reçoit les scores (logits) et les vraies étiquettes, prend la classe de score maximal et calcule la part de bonnes réponses.', 'line_start' => 26, 'line_end' => 33],
                    ['title' => 'Affiner avec Trainer', 'explanation' => 'TrainingArguments regroupe les réglages : 3 époques, taux d’apprentissage 2e-5, lots de 8 textes, légère pénalisation des poids (weight_decay), évaluation à la fin de chaque époque, aucun envoi vers un outil de suivi (report_to="none"). Trainer gère la boucle d’entraînement, le passage sur GPU s’il existe et le remplissage des textes à la même longueur grâce au tokeniseur. evaluate calcule la perte et l’exactitude sur le jeu de test.', 'line_start' => 35, 'line_end' => 42],
                    ['title' => 'Prédire sur un nouvel avis', 'explanation' => 'pipeline assemble tokeniseur et modèle affiné : il suffit de lui donner du texte brut. Il renvoie l’étiquette prédite et sa probabilité. Pour réutiliser le modèle plus tard, enregistrez-le avec trainer.save_model("dossier").', 'line_start' => 44, 'line_end' => 46],
                ],
                'parameters' => [
                    ['name' => 'learning_rate', 'role' => 'Taux d’apprentissage de l’affinage.', 'effect_if_increased' => 'Trop grand, le modèle oublie ses connaissances et prédit une seule classe ; trop petit, il apprend à peine.', 'starting_value' => '2e-5 (entre 1e-5 et 5e-5)'],
                    ['name' => 'num_train_epochs', 'role' => 'Nombre de passages sur les données d’entraînement.', 'effect_if_increased' => 'Au-delà de 3 ou 4 époques, le risque de surapprentissage augmente nettement.', 'starting_value' => '2 à 4'],
                    ['name' => 'per_device_train_batch_size', 'role' => 'Nombre de textes traités ensemble.', 'effect_if_increased' => 'Des lots plus grands accélèrent l’entraînement mais demandent plus de mémoire GPU.', 'starting_value' => '16 ou 32 si la mémoire le permet'],
                    ['name' => 'max_length', 'role' => 'Nombre maximal de sous-mots par texte (512 au plus pour CamemBERT).', 'effect_if_increased' => 'Une valeur plus grande garde plus de texte mais ralentit fortement le calcul.', 'starting_value' => '128 pour des avis, 512 pour des documents longs'],
                    ['name' => 'nom_modele', 'role' => 'Modèle préentraîné de départ.', 'effect_if_increased' => 'camembert-large ou flaubert_large_cased sont plus précis mais trois fois plus lourds ; une version distillée est plus rapide.', 'starting_value' => '"almanach/camembert-base"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'nlp-entites-nommees',
        'title' => 'Reconnaissance d’entités nommées : personnes, lieux, organisations',
        'level' => 'intermediaire',
        'summary' => 'Repérer automatiquement dans un texte français les noms de personnes, de lieux et d’organisations, avec spaCy puis avec un modèle CamemBERT spécialisé.',
        'principle' => 'La reconnaissance d’entités nommées (NER, named entity recognition) consiste à repérer dans un texte les segments qui désignent des objets précis du monde et à leur donner une catégorie. Les modèles français utilisent en général quatre catégories : PER (personne), LOC (lieu), ORG (organisation) et MISC (divers : événements, œuvres, nationalités). Le modèle lit chaque mot avec son contexte et décide s’il commence une entité, la continue ou n’en fait pas partie ; c’est pourquoi « Crédit Agricole » est reconnu comme une seule organisation de deux mots. spaCy fournit des modèles statistiques rapides, prêts à l’emploi. Les modèles fondés sur CamemBERT, disponibles sur le Hub de Hugging Face, sont plus précis, surtout sur des noms rares, mais plus lents. Dans les deux cas, le modèle peut se tromper sur les noms ambigus (« Orange » la ville ou l’entreprise) et sur des textes très différents de ceux qui ont servi à l’entraîner.',
        'when_to_use' => [
            'Pour extraire les personnes, lieux et entreprises cités dans des articles, des comptes rendus ou des réclamations.',
            'Pour anonymiser des documents en repérant les noms de personnes avant de les masquer.',
            'Pour créer des variables à partir de texte : villes mentionnées dans des avis, marques citées dans des commentaires.',
        ],
        'when_to_avoid' => [
            'Pour des entités propres à votre métier (numéros de contrat, noms de médicaments) : les modèles généraux ne les connaissent pas ; il faut annoter des exemples et entraîner un modèle, ou utiliser des règles (EntityRuler de spaCy).',
            'Pour une anonymisation à valeur légale sans relecture humaine : aucun modèle ne repère 100 % des noms.',
            'Sur des textes très bruités (fautes, abréviations, tout en minuscules) : les majuscules aident beaucoup les modèles, leur absence fait chuter la qualité.',
        ],
        'result_reading' => 'La partie spaCy affiche une ligne par entité trouvée : le texte de l’entité, son étiquette (PER, LOC, ORG ou MISC) et sa position en caractères dans la phrase. On attend par exemple Emmanuel Macron en PER, Renault et la SNCF en ORG, Lyon, Marseille, Paris et Toulouse en LOC. Le Counter final résume le nombre d’entités par catégorie. Le fichier entites.html, ouvert dans un navigateur, montre les phrases avec les entités surlignées en couleur et leur étiquette. La partie Transformers affiche pour chaque entité le mot, le groupe (entity_group) et un score entre 0 et 1 : un score proche de 1 indique une forte confiance, un score sous 0,7 mérite une vérification. Comparez les deux listes : des différences sur les entités longues (« Institut du radium ») ou ambiguës sont normales. Les sous-mots de CamemBERT sont regroupés grâce à aggregation_strategy ; si vous voyez des morceaux de mots isolés, ce réglage a été oublié.',
        'report_sentence' => null,
        'common_errors' => [
            'Mettre le texte en minuscules avant la reconnaissance d’entités : les majuscules sont un indice majeur pour le modèle.',
            'Oublier aggregation_strategy avec le pipeline Transformers : chaque sous-mot sort comme une entité séparée, avec des étiquettes B- et I-.',
            'Confondre les jeux d’étiquettes : les modèles anglais de spaCy utilisent PERSON, GPE, ORG, DATE, alors que les modèles français utilisent PER, LOC, ORG, MISC.',
            'Évaluer le modèle sur quelques phrases choisies : mesurez précision et rappel sur un échantillon annoté à la main, représentatif de vos textes.',
            'Traiter les textes un par un dans une boucle avec nlp(texte) sur un gros corpus : nlp.pipe est bien plus rapide.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-nlp', 'objectif-traiter-texte', 'etape-preparer', 'outil-spacy', 'outil-hugging-face'],
        'variants' => [
            [
                'slug' => 'python-spacy-transformers',
                'language' => 'python',
                'libraries' => ['spacy', 'transformers'],
                'target_versions' => ['Python 3.12', 'spaCy 3.8', 'fr_core_news_md 3.8', 'Transformers 4.46', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
from collections import Counter
from pathlib import Path

import spacy
from spacy import displacy
from transformers import pipeline

textes = [
    "Emmanuel Macron a rencontré les dirigeants de Renault à Boulogne-Billancourt.",
    "La SNCF annonce des travaux entre Lyon et Marseille pendant l'été.",
    "Marie Curie a travaillé à l'Institut du radium, à Paris.",
    "Le Crédit Agricole ouvre une agence à Toulouse, a indiqué Sophie Martin.",
]

# 1. spaCy : modèle français (python -m spacy download fr_core_news_md).
nlp = spacy.load("fr_core_news_md")
docs = list(nlp.pipe(textes))
comptes = Counter()
for doc in docs:
    for ent in doc.ents:
        print(f"{ent.text:<30} {ent.label_:<5} caractères {ent.start_char}-{ent.end_char}")
        comptes[ent.label_] += 1
print(comptes)

# Page HTML avec les entités surlignées, à ouvrir dans un navigateur.
html = displacy.render(docs, style="ent", page=True)
Path("entites.html").write_text(html, encoding="utf-8")

# 2. Transformers : modèle CamemBERT affiné pour les entités nommées.
ner = pipeline("token-classification", model="Jean-Baptiste/camembert-ner",
               aggregation_strategy="simple")
for texte in textes:
    for entite in ner(texte):
        print(f"{entite['word']:<30} {entite['entity_group']:<5} {entite['score']:.3f}")
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'Counter compte les entités par catégorie, Path écrit le fichier HTML. displacy est le module de visualisation de spaCy, pipeline la fonction de Transformers qui assemble un modèle prêt à l’emploi.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Les textes', 'explanation' => 'Quatre phrases de style journalistique qui contiennent des personnes, des lieux et des organisations, dont certains en plusieurs mots (Crédit Agricole, Boulogne-Billancourt).', 'line_start' => 8, 'line_end' => 13],
                    ['title' => 'Entités avec spaCy', 'explanation' => 'Le modèle moyen fr_core_news_md, plus précis que le petit, se télécharge une fois. nlp.pipe traite tous les textes. doc.ents contient les entités trouvées ; chacune a un texte, une étiquette (label_) et des positions de début et de fin en caractères. Le f-string aligne les colonnes (<30 réserve 30 caractères). Counter cumule le nombre d’entités par étiquette.', 'line_start' => 15, 'line_end' => 23],
                    ['title' => 'Visualiser', 'explanation' => 'displacy.render avec style="ent" produit une page HTML (page=True) où chaque entité est surlignée avec sa catégorie. write_text l’enregistre en UTF-8 pour conserver les accents.', 'line_start' => 25, 'line_end' => 27],
                    ['title' => 'Entités avec un modèle CamemBERT', 'explanation' => 'pipeline("token-classification") charge le modèle camembert-ner, un CamemBERT affiné sur un corpus français annoté (téléchargé au premier lancement). aggregation_strategy="simple" regroupe les sous-mots et les mots d’une même entité. Chaque résultat est un dictionnaire avec le texte (word), la catégorie (entity_group), le score de confiance et les positions.', 'line_start' => 29, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'fr_core_news_md', 'role' => 'Modèle spaCy français utilisé pour la reconnaissance d’entités.', 'effect_if_increased' => 'fr_core_news_lg est un peu plus précis ; fr_core_news_sm est plus léger mais rate davantage d’entités.', 'starting_value' => 'fr_core_news_md'],
                    ['name' => 'style', 'role' => 'Type de visualisation de displacy.', 'effect_if_increased' => '"dep" affiche l’arbre de dépendances grammaticales au lieu des entités.', 'starting_value' => '"ent"'],
                    ['name' => 'aggregation_strategy', 'role' => 'Façon de regrouper les sous-mots en entités complètes.', 'effect_if_increased' => '"first", "average" ou "max" changent la façon de choisir l’étiquette d’un mot coupé en morceaux ; "none" renvoie chaque sous-mot séparément.', 'starting_value' => '"simple"'],
                    ['name' => 'model', 'role' => 'Modèle du Hub de Hugging Face utilisé par le pipeline.', 'effect_if_increased' => 'Un modèle plus gros ou spécialisé (médical, juridique) peut mieux reconnaître les entités de votre domaine.', 'starting_value' => '"Jean-Baptiste/camembert-ner"'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['nlp-nettoyer-texte-francais', 'dates-chaines-caracteres', 'precedente'],
    ['nlp-nettoyer-texte-francais', 'nlp-representer-texte-tfidf', 'suivante'],
    ['nlp-representer-texte-tfidf', 'nlp-nettoyer-texte-francais', 'precedente'],
    ['nlp-representer-texte-tfidf', 'nlp-analyse-textuelle-reinert', 'suivante'],
    ['nlp-representer-texte-tfidf', 'distances-similarites', 'alternative'],
    ['nlp-analyse-textuelle-reinert', 'nlp-representer-texte-tfidf', 'precedente'],
    ['nlp-analyse-textuelle-reinert', 'afc', 'precedente'],
    ['nlp-analyse-textuelle-reinert', 'nlp-classification-textes', 'suivante'],
    ['nlp-analyse-textuelle-reinert', 'nlp-modeles-themes', 'alternative'],
    ['nlp-classification-textes', 'nlp-analyse-textuelle-reinert', 'precedente'],
    ['nlp-classification-textes', 'regression-logistique', 'precedente'],
    ['nlp-classification-textes', 'nlp-modeles-themes', 'suivante'],
    ['nlp-classification-textes', 'matrice-confusion-metriques', 'suivante'],
    ['nlp-classification-textes', 'nlp-bert-camembert', 'alternative'],
    ['nlp-modeles-themes', 'nlp-classification-textes', 'precedente'],
    ['nlp-modeles-themes', 'nlp-plongements-mots', 'suivante'],
    ['nlp-modeles-themes', 'k-means', 'alternative'],
    ['nlp-modeles-themes', 'nlp-analyse-textuelle-reinert', 'alternative'],
    ['nlp-plongements-mots', 'nlp-modeles-themes', 'precedente'],
    ['nlp-plongements-mots', 'distances-similarites', 'precedente'],
    ['nlp-plongements-mots', 'nlp-rnn-lstm-gru', 'suivante'],
    ['nlp-plongements-mots', 'nlp-representer-texte-tfidf', 'alternative'],
    ['nlp-rnn-lstm-gru', 'nlp-plongements-mots', 'precedente'],
    ['nlp-rnn-lstm-gru', 'nlp-transformers-attention', 'suivante'],
    ['nlp-transformers-attention', 'nlp-rnn-lstm-gru', 'precedente'],
    ['nlp-transformers-attention', 'nlp-bert-camembert', 'suivante'],
    ['nlp-bert-camembert', 'nlp-transformers-attention', 'precedente'],
    ['nlp-bert-camembert', 'nlp-entites-nommees', 'suivante'],
    ['nlp-bert-camembert', 'nlp-classification-textes', 'alternative'],
    ['nlp-entites-nommees', 'nlp-bert-camembert', 'precedente'],
    ['nlp-entites-nommees', 'nlp-nettoyer-texte-francais', 'alternative'],
];

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'NLTK', 'slug' => 'outil-nltk'],
        ['type' => 'outil', 'name' => 'gensim', 'slug' => 'outil-gensim'],
        ['type' => 'outil', 'name' => 'tidytext (R)', 'slug' => 'outil-tidytext'],
        ['type' => 'outil', 'name' => 'rainette (R)', 'slug' => 'outil-rainette'],
        ['type' => 'outil', 'name' => 'topicmodels (R)', 'slug' => 'outil-topicmodels'],
        ['type' => 'outil', 'name' => 'BERTopic', 'slug' => 'outil-bertopic'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
