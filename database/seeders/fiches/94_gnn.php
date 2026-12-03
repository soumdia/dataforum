<?php

// Lot 94 : données en graphe et réseaux de neurones sur graphes (GNN), neuf fiches.
// Code non exécuté : NetworkX, igraph, gensim, PyTorch et PyTorch Geometric ne sont pas
// installés sur la machine de vérification. Les jeux Cora, PubMed et MUTAG sont téléchargés
// par PyTorch Geometric au premier lancement (dossier donnees/).
// L'outil igraph est déclaré dans 86_methodes_avancees.php.

$partie = 'Partie 24 : Text mining et réseaux de neurones sur graphes';

$fiches = [
    [
        'slug' => 'graphes-noeuds-aretes-adjacence',
        'title' => 'Données en graphe : nœuds, arêtes, attributs, matrice d’adjacence',
        'level' => 'debutant',
        'summary' => 'Représenter des relations sous forme de graphe : nœuds et arêtes avec leurs attributs, matrice d’adjacence, liste d’arêtes, degré, densité et centralité, avec NetworkX et igraph.',
        'principle' => 'Un graphe (ou réseau) décrit des relations : des nœuds (personnes, articles, atomes, pages web) reliés par des arêtes (amitié, citation, liaison chimique, lien hypertexte). Les arêtes peuvent être orientées (A cite B ne veut pas dire que B cite A) ou non, et pondérées (nombre d’échanges, distance). Nœuds et arêtes portent des attributs, comme les colonnes d’un tableau. Deux représentations sont courantes. La matrice d’adjacence A est un tableau carré, une ligne et une colonne par nœud, où A[i, j] vaut 1 (ou le poids) si une arête relie i à j et 0 sinon ; elle est symétrique pour un graphe non orienté, et presque vide pour un grand graphe réel. La liste d’arêtes, une ligne par arête (source, cible, poids), est le format compact utilisé pour stocker un graphe dans un fichier. Quelques indicateurs décrivent un graphe : le degré d’un nœud (son nombre de voisins), la densité (part des arêtes possibles qui existent), la connexité et la centralité d’intermédiarité (à quel point un nœud se trouve sur les plus courts chemins entre les autres). L’exemple utilise le club de karaté de Zachary, un petit réseau social de 34 membres devenu un jeu de données classique.',
        'when_to_use' => [
            'Quand l’information tient dans les relations entre individus : réseaux sociaux, citations, transactions, molécules, réseaux routiers.',
            'Pour préparer des données avant une analyse de réseau (centralité, communautés) ou un réseau de neurones sur graphe.',
            'Pour stocker et échanger un réseau sous forme de liste d’arêtes, lisible par tous les logiciels.',
        ],
        'when_to_avoid' => [
            'Si les relations ne jouent aucun rôle dans votre question : un tableau individus × variables suffit.',
            'Pour un graphe de millions de nœuds, ne construisez pas de matrice d’adjacence dense : utilisez une matrice creuse ou une liste d’arêtes.',
            'Si le réseau décrit des personnes réelles : ce sont des données personnelles, soumises au RGPD, à pseudonymiser.',
        ],
        'result_reading' => 'Pour le petit graphe, la liste des nœuds affiche chaque nœud avec son rôle, la liste des arêtes chaque paire avec son poids. La matrice d’adjacence est un tableau 4 × 4 symétrique, avec des zéros sur la diagonale et le poids des arêtes ailleurs (3 entre A et B) ; les degrés valent 2 pour A et B, 3 pour C et 1 pour D. Pour le club de karaté, vous devez lire 34 nœuds et 78 arêtes, une densité d’environ 0,14 et un graphe connexe. Le tableau des nœuds les plus connectés place en tête le nœud 33 (l’administrateur, 17 voisins) et le nœud 0 (l’instructeur, 16 voisins), qui ont aussi les plus fortes centralités d’intermédiarité ; en R, la numérotation commence à 1, ce sont donc les nœuds 34 et 1. La liste d’arêtes a deux colonnes de nœuds (et un poids en Python). Si la densité dépasse 0,5 sur un grand réseau réel, vérifiez que les arêtes n’ont pas été dupliquées.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre graphe orienté et non orienté : une relation asymétrique (suivre quelqu’un) enregistrée comme non orientée fausse degrés et chemins.',
            'Enregistrer chaque arête deux fois (A-B et B-A) dans un graphe non orienté : les poids et les degrés doublent selon l’outil.',
            'Oublier les nœuds isolés : une liste d’arêtes ne les contient pas, il faut aussi une liste de nœuds.',
            'Mélanger les numérotations : NetworkX et PyTorch Geometric comptent à partir de 0, igraph et R à partir de 1.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'objectif-decrire', 'etape-explorer', 'outil-networkx', 'outil-pandas', 'outil-igraph'],
        'variants' => [
            [
                'slug' => 'python-networkx',
                'language' => 'python',
                'libraries' => ['networkx', 'numpy', 'pandas'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4', 'NumPy 2.1', 'pandas 2.2'],
                'executed' => false,
                'code' => <<<'PY'
import networkx as nx
import numpy as np
import pandas as pd

# 1. Un petit graphe construit à la main : nœuds, arêtes et attributs.
g = nx.Graph()
g.add_nodes_from([("A", {"role": "étudiant"}), ("B", {"role": "étudiant"}),
                  ("C", {"role": "enseignant"}), ("D", {"role": "étudiant"})])
g.add_edges_from([("A", "B", {"poids": 3}), ("A", "C", {"poids": 1}),
                  ("B", "C", {"poids": 2}), ("C", "D", {"poids": 1})])
print(g.nodes(data=True))
print(g.edges(data=True))

# 2. Matrice d'adjacence : A[i, j] = poids de l'arête entre i et j, 0 sinon.
A = nx.to_numpy_array(g, nodelist=["A", "B", "C", "D"], weight="poids")
print(A)
print("Symétrique :", np.allclose(A, A.T), "| degrés :", dict(g.degree()))

# 3. Un graphe réel classique : le club de karaté de Zachary (34 membres).
karate = nx.karate_club_graph()
print(karate.number_of_nodes(), "nœuds,", karate.number_of_edges(), "arêtes")
print("Densité :", round(nx.density(karate), 3), "| connexe :", nx.is_connected(karate))
noeuds = pd.DataFrame({
    "club": nx.get_node_attributes(karate, "club"),
    "degre": dict(karate.degree()),
    "centralite": nx.betweenness_centrality(karate),
})
print(noeuds.sort_values("degre", ascending=False).head().round(3))

# 4. Liste d'arêtes : le format le plus courant pour stocker un graphe dans un fichier.
aretes = nx.to_pandas_edgelist(karate)
print(aretes.head())
aretes.to_csv("karate_aretes.csv", index=False)
PY,
                'explanations' => [
                    ['title' => 'Importer les outils', 'explanation' => 'NetworkX est la bibliothèque Python de référence pour créer et analyser des graphes de taille modeste ; NumPy et pandas servent aux matrices et aux tableaux.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Construire un graphe à la main', 'explanation' => 'nx.Graph crée un graphe non orienté (nx.DiGraph pour un graphe orienté). add_nodes_from ajoute des nœuds avec un dictionnaire d’attributs, add_edges_from des arêtes avec leurs attributs, ici un poids. data=True affiche les attributs.', 'line_start' => 5, 'line_end' => 12],
                    ['title' => 'Matrice d’adjacence', 'explanation' => 'to_numpy_array construit la matrice dans l’ordre des nœuds donné par nodelist ; weight indique l’attribut à placer dans les cases. allclose vérifie la symétrie, et degree donne le nombre de voisins de chaque nœud.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Décrire un graphe réel', 'explanation' => 'karate_club_graph est fourni par NetworkX : 34 membres d’un club, reliés quand ils se fréquentaient en dehors du club ; l’attribut club indique le camp choisi après la scission du club. density, is_connected, degree et betweenness_centrality décrivent le réseau ; le DataFrame réunit ces indicateurs par nœud.', 'line_start' => 19, 'line_end' => 28],
                    ['title' => 'Liste d’arêtes', 'explanation' => 'to_pandas_edgelist donne une ligne par arête avec les colonnes source, target et les attributs (ici weight). C’est ce format que l’on enregistre en CSV, et que l’on relit avec nx.from_pandas_edgelist.', 'line_start' => 30, 'line_end' => 33],
                ],
                'parameters' => [
                    ['name' => 'nx.Graph / nx.DiGraph', 'role' => 'Type de graphe : non orienté ou orienté.', 'effect_if_increased' => 'Un DiGraph distingue degré entrant et sortant, et sa matrice d’adjacence n’est plus symétrique.', 'starting_value' => 'nx.Graph pour des relations symétriques'],
                    ['name' => 'weight', 'role' => 'Attribut d’arête utilisé comme valeur dans la matrice.', 'effect_if_increased' => 'weight=None met 1 pour chaque arête, quel que soit son poids.', 'starting_value' => '"poids"'],
                    ['name' => 'nodelist', 'role' => 'Ordre des lignes et colonnes de la matrice.', 'effect_if_increased' => 'Sans nodelist, l’ordre est celui d’insertion des nœuds.', 'starting_value' => 'Liste explicite'],
                ],
            ],
            [
                'slug' => 'r-igraph',
                'language' => 'r',
                'libraries' => ['igraph'],
                'target_versions' => ['R 4.4', 'igraph 2.1'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(igraph))

# 1. Un petit graphe à partir d'un tableau d'arêtes et d'un tableau de nœuds.
aretes <- data.frame(from = c("A", "A", "B", "C"), to = c("B", "C", "C", "D"), poids = c(3, 1, 2, 1))
noeuds <- data.frame(name = c("A", "B", "C", "D"), role = c("étudiant", "étudiant", "enseignant", "étudiant"))
g <- graph_from_data_frame(aretes, directed = FALSE, vertices = noeuds)
print(g)
print(V(g)$role)
print(E(g)$poids)

# 2. Matrice d'adjacence pondérée, symétrie et degrés.
A <- as_adjacency_matrix(g, attr = "poids", sparse = FALSE)
print(A)
print(isSymmetric(A))
print(degree(g))

# 3. Le club de karaté de Zachary, fourni par igraph.
karate <- make_graph("Zachary")
cat(vcount(karate), "nœuds,", ecount(karate), "arêtes\n")
cat("Densité :", round(edge_density(karate), 3), "| connexe :", is_connected(karate), "\n")
indic <- data.frame(noeud = 1:vcount(karate), degre = degree(karate),
                    centralite = round(betweenness(karate, normalized = TRUE), 3))
print(head(indic[order(-indic$degre), ]))

# 4. Liste d'arêtes, prête à être enregistrée.
liste <- as_data_frame(karate, what = "edges")
print(head(liste))
write.csv(liste, "karate_aretes.csv", row.names = FALSE)
RCODE,
                'explanations' => [
                    ['title' => 'Construire un graphe à partir de tableaux', 'explanation' => 'igraph est disponible en R, en Python et en C ; il est rapide sur de grands graphes. graph_from_data_frame lit un tableau d’arêtes (deux premières colonnes : extrémités, autres colonnes : attributs) et un tableau de nœuds (première colonne : nom). V(g) et E(g) donnent accès aux attributs des nœuds et des arêtes.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Matrice d’adjacence', 'explanation' => 'as_adjacency_matrix avec attr = "poids" place les poids dans la matrice ; sparse = FALSE renvoie une matrice ordinaire, plus lisible sur un petit exemple. isSymmetric confirme que le graphe est non orienté.', 'line_start' => 11, 'line_end' => 15],
                    ['title' => 'Décrire le club de karaté', 'explanation' => 'make_graph("Zachary") fournit le réseau de 34 membres. edge_density donne la densité, is_connected la connexité, betweenness(normalized = TRUE) la centralité d’intermédiarité ramenée entre 0 et 1. On trie les nœuds par degré décroissant.', 'line_start' => 17, 'line_end' => 23],
                    ['title' => 'Liste d’arêtes', 'explanation' => 'as_data_frame(what = "edges") renvoie une ligne par arête (colonnes from et to). On l’enregistre en CSV pour la réutiliser ailleurs.', 'line_start' => 25, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'directed', 'role' => 'Indique si les arêtes ont un sens.', 'effect_if_increased' => 'TRUE distingue A vers B de B vers A ; degree(mode = "in") et "out" deviennent différents.', 'starting_value' => 'FALSE pour des relations symétriques'],
                    ['name' => 'attr', 'role' => 'Attribut d’arête placé dans la matrice d’adjacence.', 'effect_if_increased' => 'Sans attr, chaque arête vaut 1.', 'starting_value' => '"poids"'],
                    ['name' => 'normalized', 'role' => 'Ramène la centralité d’intermédiarité entre 0 et 1.', 'effect_if_increased' => 'FALSE donne le nombre brut de plus courts chemins, qui dépend de la taille du graphe.', 'starting_value' => 'TRUE pour comparer des graphes'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'graphes-plongements-noeuds',
        'title' => 'Plongements de nœuds : DeepWalk et node2vec',
        'level' => 'intermediaire',
        'summary' => 'Représenter chaque nœud d’un graphe par un vecteur appris à partir de marches aléatoires (DeepWalk, node2vec), puis utiliser ces vecteurs dans un modèle classique.',
        'principle' => 'La plupart des modèles d’apprentissage attendent un vecteur de variables par individu ; un nœud de graphe n’en a pas naturellement. Un plongement de nœuds (node embedding) attribue à chaque nœud un vecteur de quelques dizaines de nombres, de façon que deux nœuds proches dans le graphe aient des vecteurs proches. DeepWalk reprend une idée du traitement du langage : il lance depuis chaque nœud des marches aléatoires (on passe à chaque pas à un voisin tiré au hasard), traite chaque marche comme une phrase dont les mots sont des nœuds, puis applique Word2Vec (skip-gram), qui rapproche les mots qui apparaissent dans les mêmes contextes. node2vec ajoute deux paramètres qui orientent la marche : p règle la tendance à revenir en arrière, q la tendance à s’éloigner ; un petit q favorise l’exploration lointaine (proximité de communauté), un grand q les allers-retours locaux (rôle structurel semblable). Les vecteurs obtenus servent ensuite de variables pour une régression logistique, un k-means ou une visualisation. Ces méthodes n’utilisent pas les attributs des nœuds et doivent être réapprises si le graphe change : les réseaux de neurones sur graphes des fiches suivantes corrigent ces deux limites.',
        'when_to_use' => [
            'Pour obtenir des variables numériques décrivant la position de chaque nœud, à donner ensuite à un modèle classique.',
            'Pour visualiser un réseau en deux dimensions ou y chercher des groupes avec un k-means.',
            'Quand les nœuds n’ont pas d’attributs et que seule la structure du graphe est connue.',
        ],
        'when_to_avoid' => [
            'Quand les nœuds ont des attributs riches (texte, mesures) : un GNN les combine avec la structure.',
            'Quand de nouveaux nœuds arrivent sans cesse : il faudrait réapprendre tous les plongements (méthode transductive). GraphSAGE est inductif.',
            'Sur un très petit graphe : quelques indicateurs (degré, centralité) suffisent souvent.',
        ],
        'result_reading' => 'Avec DeepWalk, le programme annonce 680 marches (20 par nœud pour 34 nœuds) et en montre une : une liste de 10 numéros de nœuds sous forme de texte. La matrice des plongements a 34 lignes et 16 colonnes. most_similar renvoie les 5 nœuds dont le vecteur est le plus proche de celui du nœud 0, avec une similarité cosinus entre -1 et 1 : on y trouve surtout des membres du même camp que l’instructeur. L’exactitude de la régression logistique en validation croisée doit être élevée (souvent au-dessus de 0,8) : la seule structure du réseau suffit presque à prédire le camp de chaque membre. Avec node2vec, la perte affichée toutes les 25 époques doit diminuer puis se stabiliser ; l’exactitude sur les nœuds de test porte sur les 4 communautés du jeu KarateClub de PyTorch Geometric, et varie selon le tirage des nœuds. Une exactitude proche du hasard signale des marches trop courtes ou trop peu d’époques.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier de convertir les nœuds en chaînes de caractères pour gensim : Word2Vec attend des mots.',
            'Comparer des plongements issus de deux apprentissages différents : les axes n’ont pas de sens fixe, seules les distances au sein d’un même apprentissage comptent.',
            'Évaluer sur des nœuds dont les liens ont servi à apprendre les plongements en pensant mesurer une généralisation à de nouveaux nœuds.',
            'Lancer node2vec de PyTorch Geometric sans les extensions de marche aléatoire (pyg-lib ou torch-cluster) : une erreur demande de les installer.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-reduction-dimension', 'etape-preparer', 'outil-networkx', 'outil-gensim', 'outil-scikit-learn', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-gensim',
                'language' => 'python',
                'libraries' => ['networkx', 'gensim', 'scikit-learn', 'numpy'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4', 'gensim 4.3', 'scikit-learn 1.6'],
                'executed' => false,
                'code' => <<<'PY'
import random

import networkx as nx
import numpy as np
from gensim.models import Word2Vec
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import cross_val_score

random.seed(42)
g = nx.karate_club_graph()

def marche_aleatoire(graphe, depart, longueur):
    """DeepWalk : à chaque pas, on passe à un voisin tiré au hasard."""
    chemin = [depart]
    for _ in range(longueur - 1):
        chemin.append(random.choice(list(graphe.neighbors(chemin[-1]))))
    return [str(n) for n in chemin]                  # Word2Vec attend des « mots »

# 1. Corpus de marches : 20 marches de longueur 10 depuis chaque nœud.
marches = [marche_aleatoire(g, n, 10) for _ in range(20) for n in g.nodes()]
print(len(marches), "marches, exemple :", marches[0])

# 2. Skip-gram : les nœuds qui apparaissent dans les mêmes marches reçoivent des vecteurs proches.
modele = Word2Vec(marches, vector_size=16, window=5, min_count=1, sg=1, epochs=10, seed=42, workers=1)
Z = np.array([modele.wv[str(n)] for n in g.nodes()])
print(Z.shape)
print(modele.wv.most_similar("0", topn=5))

# 3. Les vecteurs servent de variables : prédire le camp de chaque membre.
y = [g.nodes[n]["club"] for n in g.nodes()]
scores = cross_val_score(LogisticRegression(max_iter=1000), Z, y, cv=5)
print("Exactitude en validation croisée :", round(scores.mean(), 3))
PY,
                'explanations' => [
                    ['title' => 'Importer et charger le graphe', 'explanation' => 'gensim fournit Word2Vec ; scikit-learn la régression logistique et la validation croisée. random.seed fixe le tirage des marches. Le graphe est le club de karaté de NetworkX.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Une marche aléatoire', 'explanation' => 'Partant d’un nœud, on ajoute à chaque pas un voisin du dernier nœud, tiré au hasard. La marche est renvoyée sous forme de liste de chaînes, car Word2Vec traite des mots.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'Le corpus de marches', 'explanation' => 'On lance 20 marches de 10 pas depuis chaque nœud. Chaque marche joue le rôle d’une phrase : deux nœuds souvent proches dans les marches sont proches dans le graphe.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'Apprendre les plongements', 'explanation' => 'Word2Vec en mode skip-gram (sg=1) apprend à prédire, pour chaque nœud, les nœuds présents dans une fenêtre de 5 positions autour de lui. Les poids appris forment un vecteur de 16 nombres par nœud. workers=1 avec seed rend le résultat reproductible. most_similar liste les nœuds aux vecteurs les plus proches.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Utiliser les plongements', 'explanation' => 'L’attribut club donne le camp de chaque membre. Une régression logistique, évaluée en validation croisée à 5 plis, mesure à quel point les plongements séparent les deux camps.', 'line_start' => 29, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'vector_size', 'role' => 'Dimension des plongements.', 'effect_if_increased' => 'Plus grande, elle capte plus de nuances mais demande plus de données.', 'starting_value' => '16 pour un petit graphe, 64 à 128 pour un grand'],
                    ['name' => 'longueur et nombre de marches', 'role' => 'Quantité de « texte » produite pour apprendre.', 'effect_if_increased' => 'Plus de marches et des marches plus longues stabilisent les plongements, au prix du temps de calcul.', 'starting_value' => '10 à 80 pas, 10 à 20 marches par nœud'],
                    ['name' => 'window', 'role' => 'Taille du contexte autour de chaque nœud dans une marche.', 'effect_if_increased' => 'Plus grande, elle rapproche des nœuds plus éloignés dans le graphe.', 'starting_value' => '5'],
                ],
            ],
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch_geometric.datasets import KarateClub
from torch_geometric.nn import Node2Vec

torch.manual_seed(42)
data = KarateClub()[0]                     # 34 nœuds, 4 communautés

modele = Node2Vec(data.edge_index, embedding_dim=16, walk_length=10, context_size=5,
                  walks_per_node=20, num_negative_samples=1, p=1.0, q=0.5, sparse=True)
chargeur = modele.loader(batch_size=32, shuffle=True)
optimiseur = torch.optim.SparseAdam(list(modele.parameters()), lr=0.01)

for epoque in range(1, 101):
    modele.train()
    total = 0.0
    for marches_pos, marches_neg in chargeur:
        optimiseur.zero_grad()
        perte = modele.loss(marches_pos, marches_neg)
        perte.backward()
        optimiseur.step()
        total += perte.item()
    if epoque % 25 == 0:
        print(f"Époque {epoque} : perte {total / len(chargeur):.3f}")

# Qualité des plongements : régression logistique sur la moitié des nœuds.
modele.eval()
Z = modele()                                # matrice 34 x 16
masque = torch.rand(data.num_nodes) < 0.5
acc = modele.test(Z[masque], data.y[masque], Z[~masque], data.y[~masque], max_iter=200)
print("Exactitude sur les nœuds de test :", round(acc, 3))
PY,
                'explanations' => [
                    ['title' => 'Charger le graphe', 'explanation' => 'PyTorch Geometric (PyG) fournit le club de karaté avec 4 communautés comme étiquettes. data.edge_index est la liste d’arêtes au format PyG : un tenseur de 2 lignes (sources, cibles).', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Définir node2vec', 'explanation' => 'Node2Vec génère les marches et contient la table des plongements. walk_length et walks_per_node règlent les marches, context_size la fenêtre, num_negative_samples le nombre de faux contextes tirés au hasard par vrai contexte. p et q orientent la marche : q < 1 pousse à explorer loin. loader produit des lots de marches ; SparseAdam convient aux plongements creux (sparse=True).', 'line_start' => 8, 'line_end' => 11],
                    ['title' => 'Boucle d’apprentissage', 'explanation' => 'Chaque lot contient des marches réelles et des marches négatives ; loss rapproche les plongements des nœuds voisins dans les marches réelles et éloigne ceux des marches négatives. La perte moyenne s’affiche toutes les 25 époques.', 'line_start' => 13, 'line_end' => 23],
                    ['title' => 'Évaluer les plongements', 'explanation' => 'modele() renvoie la matrice des plongements. On tire au hasard la moitié des nœuds pour l’apprentissage ; test entraîne une régression logistique de scikit-learn sur ces nœuds et renvoie l’exactitude sur les autres.', 'line_start' => 25, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'p', 'role' => 'Paramètre de retour : plus il est petit, plus la marche revient sur ses pas.', 'effect_if_increased' => 'Un p élevé évite les retours immédiats.', 'starting_value' => '1.0'],
                    ['name' => 'q', 'role' => 'Paramètre d’exploration : q < 1 favorise les nœuds éloignés, q > 1 les nœuds proches du départ.', 'effect_if_increased' => 'Un q élevé capte des rôles structurels locaux plutôt que des communautés.', 'starting_value' => '0.5 à 2'],
                    ['name' => 'embedding_dim', 'role' => 'Dimension des plongements.', 'effect_if_increased' => 'Plus grande, plus de capacité, plus de risque de surapprentissage sur un petit graphe.', 'starting_value' => '16 à 128'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage.', 'effect_if_increased' => 'Trop élevé, la perte oscille ; trop faible, elle descend lentement.', 'starting_value' => '0.01'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-passage-messages',
        'title' => 'Principe du passage de messages dans un réseau de neurones sur graphe',
        'level' => 'intermediaire',
        'summary' => 'Comprendre le mécanisme commun à tous les GNN : chaque nœud reçoit des messages de ses voisins, les agrège, puis met à jour sa représentation ; deux couches voient les voisins des voisins.',
        'principle' => 'Un réseau de neurones sur graphe (GNN, graph neural network) apprend une représentation de chaque nœud en tenant compte de ses voisins. Presque tous les GNN suivent le même schéma, appelé passage de messages (message passing), répété à chaque couche. Étape 1, le message : chaque arête transporte de l’information du nœud source vers le nœud cible, le plus souvent le vecteur du voisin, éventuellement transformé. Étape 2, l’agrégation : chaque nœud combine les messages reçus par une opération qui ne dépend pas de l’ordre des voisins (somme, moyenne ou maximum), ce qui permet de traiter des nœuds au nombre de voisins variable. Étape 3, la mise à jour : le nœud combine son ancien vecteur et l’agrégat, multiplie par des poids appris et applique une non-linéarité (ReLU). Après une couche, chaque nœud connaît ses voisins directs ; après deux couches, les voisins de ses voisins, et ainsi de suite. Les poids sont partagés par tous les nœuds, comme les filtres d’un réseau convolutif sont partagés par tous les pixels. Les fiches suivantes (GCN, GraphSAGE, GAT) sont trois façons de choisir le message, l’agrégation et la mise à jour.',
        'when_to_use' => [
            'Pour comprendre ce que calcule une couche GNN avant d’utiliser une bibliothèque.',
            'Pour écrire une couche personnalisée (un message qui dépend aussi des attributs des arêtes, par exemple).',
            'Pour expliquer pourquoi le nombre de couches détermine la portée de l’information dans le graphe.',
        ],
        'when_to_avoid' => [
            'Pour un projet réel, ne recodez pas l’agrégation à la main : les couches de PyTorch Geometric ou DGL sont optimisées et testées.',
            'N’empilez pas beaucoup de couches pour « voir plus loin » : au-delà de 2 ou 3, les représentations de tous les nœuds deviennent semblables (lissage excessif, oversmoothing).',
            'Si les relations n’apportent rien à la prédiction, un modèle sans graphe sera aussi bon et plus simple.',
        ],
        'result_reading' => 'Dans la version PyTorch, les messages sont faciles à vérifier à la main. Le nœud 3 n’a qu’un voisin, le nœud 2, de vecteur (1, 1) : sa somme et sa moyenne valent (1, 1). Le nœud 2 a trois voisins (0, 1 et 3) : la somme vaut (1, 3) et la moyenne environ (0,33, 1). Les nouvelles représentations ont la forme (4, 3) : 4 nœuds, 3 dimensions choisies pour la couche ; leurs valeurs dépendent des poids initiaux tirés au hasard, mais certaines sont exactement 0 à cause de ReLU. Après deux tours de messages, la représentation du nœud 3 contient de l’information venue des nœuds 0 et 1, qu’il ne touche pas directement. Dans la version PyTorch Geometric, le résultat a la forme (4, 2) ; avec les boucles ajoutées, chaque nœud tient compte de son propre état dans la moyenne.',
        'report_sentence' => null,
        'common_errors' => [
            'Stocker un graphe non orienté avec une seule direction par arête : les messages ne circulent que dans un sens.',
            'Oublier les boucles sur soi-même (self-loops) ou un terme pour l’état propre : le nœud oublie sa propre information à chaque couche.',
            'Utiliser une agrégation qui dépend de l’ordre des voisins (concaténation) : le résultat change si l’on renumérote les nœuds.',
            'Diviser par le degré sans traiter les nœuds isolés : une division par zéro produit des NaN.',
        ],
        'program_part' => $partie,
        'visualization' => 'neighbors',
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import torch

# Graphe de 4 nœuds : 0-1, 0-2, 1-2, 2-3, chaque arête stockée dans les deux sens.
edge_index = torch.tensor([[0, 1, 0, 2, 1, 2, 2, 3],
                           [1, 0, 2, 0, 2, 1, 3, 2]])
x = torch.tensor([[1.0, 0.0], [0.0, 1.0], [1.0, 1.0], [0.0, 2.0]])   # 2 variables par nœud
source, cible = edge_index

# 1. Message : chaque arête transporte le vecteur du nœud source.
messages = x[source]

# 2. Agrégation : somme puis moyenne des messages reçus par chaque nœud cible.
somme = torch.zeros_like(x).index_add_(0, cible, messages)
degre = torch.zeros(x.size(0)).index_add_(0, cible, torch.ones(cible.size(0)))
moyenne = somme / degre.unsqueeze(1)
print("Somme des voisins :\n", somme)
print("Moyenne des voisins :\n", moyenne)

# 3. Mise à jour : combiner son propre état et l'agrégat, puis une non-linéarité.
torch.manual_seed(42)
W_soi = torch.nn.Linear(2, 3, bias=False)
W_voisins = torch.nn.Linear(2, 3)
h = torch.relu(W_soi(x) + W_voisins(moyenne))
print("Nouvelles représentations :", h.shape)

# 4. Un deuxième tour : l'information arrive des voisins des voisins.
h2 = torch.zeros_like(h).index_add_(0, cible, h[source]) / degre.unsqueeze(1)
print("Après deux tours de messages :\n", h2.detach().round(decimals=2))
PY,
                'explanations' => [
                    ['title' => 'Le graphe au format liste d’arêtes', 'explanation' => 'edge_index a deux lignes : la première donne les nœuds sources, la seconde les nœuds cibles. Un graphe non orienté stocke chaque arête dans les deux sens. x contient 2 variables par nœud. source et cible séparent les deux lignes.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le message', 'explanation' => 'x[source] copie, pour chaque arête, le vecteur du nœud d’où elle part : on obtient 8 messages, un par arête orientée.', 'line_start' => 9, 'line_end' => 10],
                    ['title' => 'L’agrégation', 'explanation' => 'index_add_ ajoute chaque message à la ligne de son nœud cible : c’est la somme des voisins. Le même calcul avec des 1 donne le degré, par lequel on divise pour obtenir la moyenne. Somme et moyenne ne dépendent pas de l’ordre des voisins.', 'line_start' => 12, 'line_end' => 17],
                    ['title' => 'La mise à jour', 'explanation' => 'Deux transformations linéaires apprises, l’une pour l’état propre du nœud, l’autre pour la moyenne de ses voisins, sont additionnées puis passées dans ReLU. Les mêmes poids servent pour tous les nœuds : c’est une couche de GNN complète, proche de GraphSAGE.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Un deuxième tour', 'explanation' => 'On répète l’agrégation sur les nouvelles représentations h. Le nœud 3 reçoit maintenant, à travers le nœud 2, de l’information des nœuds 0 et 1. detach retire le suivi du gradient pour l’affichage.', 'line_start' => 26, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'agrégation', 'role' => 'Opération qui combine les messages : somme, moyenne ou maximum.', 'effect_if_increased' => 'La somme garde l’information du nombre de voisins, la moyenne la neutralise, le maximum retient le signal le plus fort.', 'starting_value' => 'Moyenne'],
                    ['name' => 'dimension de sortie', 'role' => 'Taille des nouvelles représentations (3 ici).', 'effect_if_increased' => 'Plus grande, la couche a plus de capacité.', 'starting_value' => '16 à 64 en pratique'],
                    ['name' => 'nombre de tours', 'role' => 'Nombre de couches, donc de sauts parcourus dans le graphe.', 'effect_if_increased' => 'Au-delà de 2 ou 3, les représentations deviennent trop semblables.', 'starting_value' => '2'],
                ],
            ],
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch_geometric.nn import MessagePassing
from torch_geometric.utils import add_self_loops

class CoucheMoyenne(MessagePassing):
    """Une couche de passage de messages : message, agrégation, mise à jour."""

    def __init__(self, entree, sortie):
        super().__init__(aggr="mean")                 # agrégation : moyenne des messages
        self.lin = torch.nn.Linear(entree, sortie)

    def forward(self, x, edge_index):
        edge_index, _ = add_self_loops(edge_index, num_nodes=x.size(0))   # garder son propre état
        return self.propagate(edge_index, x=self.lin(x))

    def message(self, x_j):
        return x_j                                    # x_j : vecteur du voisin (nœud source)

    def update(self, aggr_out):
        return torch.relu(aggr_out)

torch.manual_seed(42)
edge_index = torch.tensor([[0, 1, 0, 2, 1, 2, 2, 3],
                           [1, 0, 2, 0, 2, 1, 3, 2]])
x = torch.tensor([[1.0, 0.0], [0.0, 1.0], [1.0, 1.0], [0.0, 2.0]])
couche1, couche2 = CoucheMoyenne(2, 4), CoucheMoyenne(4, 2)
h = couche2(couche1(x, edge_index), edge_index)
print(h.shape)
print(h.detach().round(decimals=3))
PY,
                'explanations' => [
                    ['title' => 'Importer la classe de base', 'explanation' => 'MessagePassing est la classe de PyTorch Geometric dont héritent toutes ses couches de GNN. add_self_loops ajoute à chaque nœud une arête vers lui-même.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Déclarer la couche', 'explanation' => 'aggr="mean" choisit la moyenne comme agrégation ("add" et "max" existent aussi). La couche contient une transformation linéaire apprise.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'forward et propagate', 'explanation' => 'forward ajoute les boucles, transforme les vecteurs puis appelle propagate, qui enchaîne message, agrégation et update pour tout le graphe d’un coup.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'message et update', 'explanation' => 'Dans message, le suffixe _j désigne le nœud source de chaque arête (_i désignerait la cible) : PyG sélectionne automatiquement les bonnes lignes. update applique ReLU au résultat de l’agrégation.', 'line_start' => 16, 'line_end' => 20],
                    ['title' => 'Empiler deux couches', 'explanation' => 'Le même petit graphe qu’en PyTorch pur. Deux couches successives (2 vers 4, puis 4 vers 2 dimensions) donnent à chaque nœud une représentation qui tient compte des voisins à deux sauts.', 'line_start' => 22, 'line_end' => 29],
                ],
                'parameters' => [
                    ['name' => 'aggr', 'role' => 'Agrégation des messages.', 'effect_if_increased' => '"add" (somme) distingue mieux les structures, "max" résiste aux voisins nombreux et bruités.', 'starting_value' => '"mean"'],
                    ['name' => 'add_self_loops', 'role' => 'Ajoute l’état propre du nœud aux messages reçus.', 'effect_if_increased' => 'Sans boucles, le nœud ne garde que l’information de ses voisins.', 'starting_value' => 'Avec boucles'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-gcn-pas-a-pas',
        'title' => 'GCN codé pas à pas : réseau convolutif sur graphe',
        'level' => 'avance',
        'summary' => 'Coder un GCN (graph convolutional network) avec la seule bibliothèque PyTorch : normalisation de la matrice d’adjacence, deux couches, apprentissage semi-supervisé sur le club de karaté.',
        'principle' => 'Le GCN, proposé par Kipf et Welling en 2017, est le GNN le plus simple et le plus utilisé. Une couche calcule H’ = σ(Â H W) : H contient les vecteurs des nœuds, W est une matrice de poids apprise, σ une non-linéarité, et Â une version normalisée de la matrice d’adjacence. Cette normalisation, Â = D^(-1/2) (A + I) D^(-1/2), fait deux choses : ajouter l’identité I donne à chaque nœud une boucle vers lui-même, pour qu’il garde son propre état ; diviser par la racine des degrés (D est la matrice diagonale des degrés) fait une moyenne pondérée, qui empêche les nœuds très connectés d’avoir des vecteurs démesurés. Multiplier par Â, c’est donc faire la moyenne des voisins : le GCN est un cas particulier du passage de messages. Le GCN s’utilise souvent en apprentissage semi-supervisé : on connaît l’étiquette de quelques nœuds seulement, et le graphe propage l’information vers les autres. L’exemple reprend le club de karaté : seuls les deux dirigeants (nœuds 0 et 33) sont étiquetés, et le modèle doit retrouver le camp des 32 autres membres. Les nœuds n’ayant pas de variables, chacun reçoit un vecteur indicateur (matrice identité).',
        'when_to_use' => [
            'Pour classer des nœuds quand peu d’étiquettes sont connues mais que le graphe relie nœuds étiquetés et non étiquetés.',
            'Comme modèle de référence avant d’essayer GraphSAGE ou GAT.',
            'Pour comprendre exactement le calcul fait par GCNConv avant de l’utiliser.',
        ],
        'when_to_avoid' => [
            'Sur un grand graphe avec une matrice dense : la mémoire en n × n explose. Utilisez des matrices creuses ou GCNConv de PyTorch Geometric.',
            'Quand des voisins reliés ont souvent des étiquettes différentes (graphe hétérophile) : la moyenne des voisins brouille le signal.',
            'Quand de nouveaux nœuds arrivent après l’apprentissage : avec une identité comme variables, le modèle ne sait pas les traiter.',
        ],
        'result_reading' => 'Le programme affiche la perte finale, calculée sur les deux seuls nœuds étiquetés : elle doit être proche de 0, ce qui veut seulement dire que le modèle a appris ces deux exemples. L’indicateur utile est l’exactitude sur les 32 membres non étiquetés : grâce à la propagation par le graphe, elle est généralement élevée (souvent entre 0,8 et 1), alors que le modèle n’a vu que deux étiquettes. Les membres mal classés sont en général ceux qui ont des liens avec les deux camps. Si l’exactitude est proche de 0,5, vérifiez la normalisation de la matrice et le nombre d’époques ; si elle change beaucoup d’une graine à l’autre, c’est normal sur un si petit graphe.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier d’ajouter l’identité à A : les nœuds perdent leur propre information et les nœuds isolés ont un degré nul (division par zéro).',
            'Normaliser par D^(-1) d’un seul côté sans le savoir : c’est une autre variante (moyenne des voisins), pas le GCN de Kipf et Welling.',
            'Évaluer sur les nœuds qui ont servi à l’apprentissage : l’exactitude est alors parfaite et ne veut rien dire.',
            'Empiler trop de couches GCN : les vecteurs de tous les nœuds convergent et la précision chute (oversmoothing).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-networkx'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch', 'networkx'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'NetworkX 3.4'],
                'executed' => false,
                'code' => <<<'PY'
import networkx as nx
import torch
import torch.nn.functional as F

torch.manual_seed(42)
g = nx.karate_club_graph()
n = g.number_of_nodes()
A = torch.tensor(nx.to_numpy_array(g, weight=None), dtype=torch.float32)
y = torch.tensor([0 if g.nodes[i]["club"] == "Mr. Hi" else 1 for i in range(n)])
X = torch.eye(n)                                  # pas de variables : un indicateur par nœud

# 1. Normalisation : Â = D^(-1/2) (A + I) D^(-1/2).
A_tilde = A + torch.eye(n)
d_inv_racine = A_tilde.sum(dim=1).pow(-0.5)
A_hat = d_inv_racine[:, None] * A_tilde * d_inv_racine[None, :]

# 2. Deux couches GCN : H' = Â H W, codées à la main.
class GCN(torch.nn.Module):
    def __init__(self, entree, cachee, sortie):
        super().__init__()
        self.W1 = torch.nn.Linear(entree, cachee)
        self.W2 = torch.nn.Linear(cachee, sortie)

    def forward(self, X, A_hat):
        H = F.relu(A_hat @ self.W1(X))           # couche 1 : moyenne pondérée des voisins
        H = F.dropout(H, p=0.5, training=self.training)
        return A_hat @ self.W2(H)                # couche 2 : un score par classe

# 3. Apprentissage semi-supervisé : seuls les deux dirigeants (nœuds 0 et 33) sont étiquetés.
modele = GCN(n, 16, 2)
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.01, weight_decay=5e-4)
etiquetes = torch.tensor([0, 33])
for epoque in range(200):
    modele.train()
    optimiseur.zero_grad()
    perte = F.cross_entropy(modele(X, A_hat)[etiquetes], y[etiquetes])
    perte.backward()
    optimiseur.step()

# 4. Évaluation sur les 32 autres membres.
modele.eval()
prediction = modele(X, A_hat).argmax(dim=1)
test = torch.ones(n, dtype=torch.bool).index_fill_(0, etiquetes, False)
print("Perte finale :", round(perte.item(), 4))
print("Exactitude sur les nœuds non étiquetés :", round((prediction[test] == y[test]).float().mean().item(), 3))
PY,
                'explanations' => [
                    ['title' => 'Préparer les données', 'explanation' => 'Le club de karaté vient de NetworkX ; to_numpy_array avec weight=None donne une matrice d’adjacence binaire, convertie en tenseur. y vaut 0 pour le camp de l’instructeur (Mr. Hi) et 1 pour l’autre. Faute de variables, X est la matrice identité : chaque nœud est décrit par son seul indicateur.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Normaliser la matrice d’adjacence', 'explanation' => 'On ajoute l’identité (boucles), on calcule le degré de chaque nœud puis son inverse de racine carrée. Multiplier à gauche et à droite par ces facteurs revient à diviser chaque case (i, j) par la racine de deg(i) × deg(j). Les [:, None] et [None, :] font jouer le broadcasting de PyTorch.', 'line_start' => 12, 'line_end' => 15],
                    ['title' => 'Définir le GCN', 'explanation' => 'Chaque couche applique d’abord W (une couche linéaire), puis multiplie par Â, ce qui fait la moyenne pondérée des voisins. ReLU et dropout s’intercalent entre les deux couches. La sortie donne deux scores par nœud, un par camp.', 'line_start' => 17, 'line_end' => 27],
                    ['title' => 'Apprendre avec deux étiquettes', 'explanation' => 'Le modèle calcule les scores de tous les nœuds (le graphe entier sert), mais la perte d’entropie croisée n’utilise que les deux nœuds étiquetés. weight_decay ajoute une pénalité sur les poids. 200 époques d’Adam suffisent sur ce petit graphe.', 'line_start' => 29, 'line_end' => 38],
                    ['title' => 'Évaluer sur les autres nœuds', 'explanation' => 'eval désactive le dropout. argmax choisit la classe la plus probable. index_fill_ met à False les deux nœuds étiquetés dans le masque de test : l’exactitude porte uniquement sur les 32 membres jamais vus avec leur étiquette.', 'line_start' => 40, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'cachee', 'role' => 'Dimension de la couche cachée.', 'effect_if_increased' => 'Plus grande, le modèle a plus de capacité, utile sur de gros graphes, inutile ici.', 'starting_value' => '16'],
                    ['name' => 'p (dropout)', 'role' => 'Proportion de valeurs annulées pendant l’apprentissage.', 'effect_if_increased' => 'Plus élevé, la régularisation est plus forte.', 'starting_value' => '0.5'],
                    ['name' => 'weight_decay', 'role' => 'Pénalité L2 sur les poids.', 'effect_if_increased' => 'Plus élevé, les poids restent petits, moins de surapprentissage.', 'starting_value' => '5e-4'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage d’Adam.', 'effect_if_increased' => 'Trop élevé, la perte oscille.', 'starting_value' => '0.01'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-graphsage-grands-graphes',
        'title' => 'GraphSAGE et grands graphes : échantillonnage de voisins et mini-lots',
        'level' => 'avance',
        'summary' => 'Entraîner un GNN sur un graphe trop grand pour la mémoire : GraphSAGE apprend une fonction d’agrégation des voisins, appliquée par mini-lots avec un nombre de voisins tiré au hasard.',
        'principle' => 'Le GCN de la fiche précédente traite tout le graphe à chaque époque : impossible quand il compte des millions de nœuds. GraphSAGE (SAmple and aggreGatE, Hamilton et al., 2017) change deux choses. D’abord, il apprend une fonction d’agrégation plutôt qu’un vecteur par nœud : la couche combine le vecteur du nœud et la moyenne (ou le maximum) de ses voisins avec deux matrices de poids distinctes ; le modèle est inductif, il s’applique à des nœuds ou à des graphes jamais vus, tant qu’ils ont les mêmes variables. Ensuite, il échantillonne les voisins : pour chaque nœud d’un mini-lot, on tire au plus 10 voisins à un saut, puis 5 voisins de chacun à deux sauts. Le calcul ne porte alors que sur un petit sous-graphe autour des nœuds du lot, de taille bornée quel que soit le degré réel des nœuds. Dans PyTorch Geometric, NeighborLoader construit ces sous-graphes ; seuls les premiers nœuds de chaque lot (les nœuds cibles) comptent dans la perte. L’exemple utilise PubMed, un graphe de 19 717 articles médicaux reliés par leurs citations, classés en 3 catégories ; le même code s’applique tel quel à des graphes bien plus grands.',
        'when_to_use' => [
            'Pour un graphe de centaines de milliers ou de millions de nœuds, qui ne tient pas en mémoire de carte graphique.',
            'Quand de nouveaux nœuds arrivent après l’apprentissage (nouveaux utilisateurs, nouveaux articles) : le modèle inductif les traite sans réapprentissage.',
            'Quand certains nœuds ont des milliers de voisins : l’échantillonnage borne le coût.',
        ],
        'when_to_avoid' => [
            'Sur un petit graphe (quelques milliers de nœuds) : l’apprentissage en un seul lot, plus simple, suffit.',
            'Quand chaque voisin compte (graphe peu dense, voisins tous informatifs) : l’échantillonnage ajoute du bruit inutile.',
            'Sans les extensions d’échantillonnage (pyg-lib ou torch-sparse) installées : NeighborLoader refuse de fonctionner.',
        ],
        'result_reading' => 'La perte moyenne par nœud d’entraînement s’affiche à chacune des 5 époques et doit baisser, rapidement d’abord. L’exactitude sur les nœuds de test (20 % des nœuds, tirés au hasard) doit atteindre un niveau élevé pour PubMed, de l’ordre de 0,85 à 0,9 dans ce découpage où 60 % des nœuds servent à l’apprentissage ; elle est plus haute que dans le découpage standard du jeu, qui n’étiquette que 60 nœuds. Comme les voisins sont tirés au hasard, deux évaluations successives peuvent différer légèrement. Une exactitude proche de 0,4 (la part de la classe majoritaire) signale un problème : les sorties ne sont peut-être pas limitées aux nœuds cibles du lot.',
        'report_sentence' => null,
        'common_errors' => [
            'Calculer la perte sur tous les nœuds du sous-graphe au lieu des seuls nœuds cibles (lot.batch_size premiers) : les voisins échantillonnés sont comptés plusieurs fois et la perte est faussée.',
            'Choisir num_neighbors trop grand ([50, 50]) : le sous-graphe explose et la mémoire sature, ce que l’échantillonnage devait éviter.',
            'Donner plus de couches au modèle que d’éléments dans num_neighbors : chaque couche a besoin d’un niveau d’échantillonnage.',
            'Mélanger nœuds de test et d’apprentissage dans le même découpage sans masque : vérifiez que input_nodes utilise le bon masque.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'domaine-big-data', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6', 'pyg-lib 0.4'],
                'executed' => false,
                'code' => <<<'PY'
import torch
import torch.nn.functional as F
from torch_geometric.datasets import Planetoid
from torch_geometric.loader import NeighborLoader
from torch_geometric.nn import SAGEConv
from torch_geometric.transforms import RandomNodeSplit

torch.manual_seed(42)
decoupage = RandomNodeSplit(split="train_rest", num_val=0.2, num_test=0.2)
data = Planetoid(root="donnees/Planetoid", name="PubMed", transform=decoupage)[0]   # 19 717 nœuds

# 1. Mini-lots : 1024 nœuds cibles, 10 voisins tirés à 1 saut, 5 à 2 sauts.
chargeur = NeighborLoader(data, num_neighbors=[10, 5], batch_size=1024,
                          input_nodes=data.train_mask, shuffle=True)

class SAGE(torch.nn.Module):                  # 2. état propre + moyenne des voisins échantillonnés
    def __init__(self, entree, cachee, sortie):
        super().__init__()
        self.conv1 = SAGEConv(entree, cachee, aggr="mean")
        self.conv2 = SAGEConv(cachee, sortie, aggr="mean")
    def forward(self, x, edge_index):
        x = F.dropout(F.relu(self.conv1(x, edge_index)), p=0.5, training=self.training)
        return self.conv2(x, edge_index)

modele = SAGE(data.num_features, 64, 3)
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.01)
for epoque in range(1, 6):
    modele.train()
    total = 0.0
    for lot in chargeur:
        optimiseur.zero_grad()
        sortie = modele(lot.x, lot.edge_index)[: lot.batch_size]     # seuls les nœuds cibles
        perte = F.cross_entropy(sortie, lot.y[: lot.batch_size])
        perte.backward()
        optimiseur.step()
        total += perte.item() * lot.batch_size
    print(f"Époque {epoque} : perte {total / int(data.train_mask.sum()):.3f}")

# 3. Évaluation, elle aussi par mini-lots.
modele.eval()
bons = 0
with torch.no_grad():
    for lot in NeighborLoader(data, num_neighbors=[10, 5], batch_size=4096, input_nodes=data.test_mask):
        bons += (modele(lot.x, lot.edge_index)[: lot.batch_size].argmax(dim=1) == lot.y[: lot.batch_size]).sum().item()
print("Exactitude test :", round(bons / int(data.test_mask.sum()), 3))
PY,
                'explanations' => [
                    ['title' => 'Charger et découper PubMed', 'explanation' => 'Planetoid télécharge le jeu au premier lancement. RandomNodeSplit tire 20 % de nœuds de validation, 20 % de test et garde le reste pour l’apprentissage (split="train_rest") ; il crée les masques train_mask, val_mask et test_mask.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Construire les mini-lots', 'explanation' => 'NeighborLoader prend 1 024 nœuds d’apprentissage à la fois et, pour chacun, tire au plus 10 voisins, puis 5 voisins de chaque voisin. Chaque lot est un petit graphe dont les batch_size premiers nœuds sont les nœuds cibles.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Le modèle GraphSAGE', 'explanation' => 'SAGEConv applique une matrice de poids au nœud lui-même et une autre à la moyenne de ses voisins, puis les additionne. Deux couches correspondent aux deux niveaux d’échantillonnage.', 'line_start' => 16, 'line_end' => 23],
                    ['title' => 'Apprendre par mini-lots', 'explanation' => 'Pour chaque lot, le modèle calcule les sorties de tout le sous-graphe, mais on ne garde que celles des nœuds cibles pour la perte. La perte est cumulée en tenant compte de la taille des lots, puis divisée par le nombre de nœuds d’apprentissage.', 'line_start' => 25, 'line_end' => 37],
                    ['title' => 'Évaluer par mini-lots', 'explanation' => 'L’évaluation suit le même principe, avec des lots plus gros et les nœuds de test comme cibles. On compte les bonnes prédictions puis on divise par le nombre de nœuds de test.', 'line_start' => 39, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'num_neighbors', 'role' => 'Nombre maximal de voisins tirés à chaque saut, un élément par couche.', 'effect_if_increased' => 'Plus grand, l’agrégation est plus fidèle mais le sous-graphe et le temps de calcul grossissent vite.', 'starting_value' => '[10, 5] à [25, 10]'],
                    ['name' => 'batch_size', 'role' => 'Nombre de nœuds cibles par lot.', 'effect_if_increased' => 'Plus grand, moins de pas par époque mais plus de mémoire.', 'starting_value' => '512 à 1024'],
                    ['name' => 'aggr', 'role' => 'Agrégation des voisins dans SAGEConv.', 'effect_if_increased' => '"max" ou "lstm" sont plus expressifs mais plus coûteux.', 'starting_value' => '"mean"'],
                    ['name' => 'cachee', 'role' => 'Dimension de la couche cachée.', 'effect_if_increased' => 'Plus grande, plus de capacité.', 'starting_value' => '64 à 256'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-gat-attention',
        'title' => 'GAT : un mécanisme d’attention sur les voisins',
        'level' => 'avance',
        'summary' => 'Remplacer la moyenne des voisins par une moyenne pondérée apprise : le GAT (graph attention network) donne à chaque voisin un poids d’attention, avec plusieurs têtes en parallèle.',
        'principle' => 'Le GCN et GraphSAGE donnent à chaque voisin un poids fixé par la structure du graphe (le degré). Le GAT (Veličković et al., 2018) apprend ces poids. Pour chaque arête de j vers i, il calcule un score à partir des vecteurs transformés des deux nœuds, puis applique une fonction softmax sur l’ensemble des voisins de i : les poids d’attention obtenus sont positifs et somment à 1. La nouvelle représentation de i est la somme des vecteurs de ses voisins pondérés par ces poids. Ainsi, un voisin plus utile pour la tâche reçoit plus de poids, ce qui aide quand les voisins sont de qualité inégale. Comme dans les Transformers, on utilise plusieurs têtes d’attention en parallèle : chacune apprend ses propres poids, et leurs résultats sont concaténés (couches cachées) ou moyennés (dernière couche), ce qui stabilise l’apprentissage. Le GAT s’entraîne avec un dropout important, appliqué aussi aux poids d’attention. L’exemple utilise Cora, un graphe de 2 708 articles scientifiques reliés par leurs citations, décrits par la présence de 1 433 mots et classés en 7 domaines.',
        'when_to_use' => [
            'Quand les voisins d’un nœud n’ont pas tous la même importance (citations marginales, liens bruités).',
            'Quand vous voulez inspecter quels voisins ont le plus compté dans une prédiction.',
            'Comme alternative au GCN sur un graphe de taille petite ou moyenne, en comparant les deux en validation.',
        ],
        'when_to_avoid' => [
            'Sur des nœuds de très haut degré en grand nombre : le calcul d’un score par arête et par tête coûte cher en mémoire.',
            'Pour expliquer une décision de façon rigoureuse : les poids d’attention donnent une indication, pas une explication causale.',
            'Si le GCN obtient la même précision : préférez le modèle le plus simple.',
        ],
        'result_reading' => 'Le programme affiche l’exactitude sur les 1 000 nœuds de test du découpage standard de Cora : pour un GAT, la littérature rapporte environ 0,83 ; un résultat entre 0,80 et 0,84 est normal, et il varie d’une graine à l’autre. Le tableau final a deux colonnes : le numéro de chaque voisin du nœud 0 (lui-même compris, grâce à la boucle ajoutée par GATConv) et le poids d’attention qu’il reçoit. Les poids sont compris entre 0 et 1 et leur somme vaut 1 ; s’ils sont tous égaux, l’attention n’a rien appris de plus qu’une moyenne, ce qui arrive souvent sur Cora. Une exactitude d’environ 0,3 signale un modèle qui prédit toujours la classe majoritaire : vérifiez le taux d’apprentissage et le nombre d’époques.',
        'report_sentence' => null,
        'common_errors' => [
            'Passer return_attention_weights=False pour désactiver l’attention renvoyée : PyG renvoie quand même un couple. Laissez la valeur par défaut (None).',
            'Oublier que la première couche concatène les têtes : la couche suivante reçoit cachee × têtes variables.',
            'Interpréter un poids d’attention comme une importance causale : un poids élevé dit que le modèle a regardé ce voisin, pas qu’il était décisif.',
            'Supprimer le dropout : sur un petit jeu comme Cora, le GAT surapprend très vite.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'etape-interpreter', 'outil-pytorch', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
import torch.nn.functional as F
from torch_geometric.datasets import Planetoid
from torch_geometric.nn import GATConv
from torch_geometric.transforms import NormalizeFeatures

torch.manual_seed(42)
data = Planetoid(root="donnees/Planetoid", name="Cora", transform=NormalizeFeatures())[0]

class GAT(torch.nn.Module):
    def __init__(self, entree, cachee, sortie, tetes=8):
        super().__init__()
        self.conv1 = GATConv(entree, cachee, heads=tetes, dropout=0.6)        # têtes concaténées
        self.conv2 = GATConv(cachee * tetes, sortie, heads=1, concat=False, dropout=0.6)

    def forward(self, x, edge_index, attention=None):
        x = F.dropout(x, p=0.6, training=self.training)
        x = F.elu(self.conv1(x, edge_index))
        x = F.dropout(x, p=0.6, training=self.training)
        return self.conv2(x, edge_index, return_attention_weights=attention)

modele = GAT(data.num_features, 8, 7)
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.005, weight_decay=5e-4)
for epoque in range(200):
    modele.train()
    optimiseur.zero_grad()
    sortie = modele(data.x, data.edge_index)
    perte = F.cross_entropy(sortie[data.train_mask], data.y[data.train_mask])
    perte.backward()
    optimiseur.step()

modele.eval()
with torch.no_grad():
    sortie, (aretes, alpha) = modele(data.x, data.edge_index, attention=True)
pred = sortie.argmax(dim=1)
print("Exactitude test :", round((pred[data.test_mask] == data.y[data.test_mask]).float().mean().item(), 3))

# Poids d'attention reçus par le nœud 0 de la part de ses voisins (leur somme vaut 1).
vers_0 = aretes[1] == 0
print(torch.stack([aretes[0][vers_0].float(), alpha[vers_0, 0]], dim=1).round(decimals=3))
PY,
                'explanations' => [
                    ['title' => 'Charger Cora', 'explanation' => 'Planetoid télécharge Cora avec son découpage standard (140 nœuds d’apprentissage, 500 de validation, 1 000 de test). NormalizeFeatures ramène la somme des variables de chaque nœud à 1.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Définir le GAT', 'explanation' => 'La première couche a 8 têtes de 8 dimensions, concaténées : sa sortie a 64 dimensions. La seconde a une seule tête, sans concaténation, et produit 7 scores, un par domaine. Le dropout de 0,6 s’applique aux entrées et aux poids d’attention. ELU est la non-linéarité de l’article original. Avec attention=True, la dernière couche renvoie aussi les arêtes et leurs poids.', 'line_start' => 10, 'line_end' => 20],
                    ['title' => 'Apprendre', 'explanation' => 'Apprentissage sur le graphe entier, la perte n’utilisant que les 140 nœuds d’apprentissage. Le taux d’apprentissage plus faible (0,005) suit les réglages de l’article.', 'line_start' => 22, 'line_end' => 30],
                    ['title' => 'Évaluer', 'explanation' => 'En mode évaluation, on récupère les scores et les poids d’attention de la dernière couche. L’exactitude est calculée sur les nœuds de test.', 'line_start' => 32, 'line_end' => 36],
                    ['title' => 'Lire l’attention', 'explanation' => 'aretes contient les arêtes utilisées (boucles comprises), alpha un poids par arête et par tête. On garde les arêtes qui arrivent au nœud 0 et on affiche le voisin d’origine et son poids.', 'line_start' => 38, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'heads', 'role' => 'Nombre de têtes d’attention en parallèle.', 'effect_if_increased' => 'Plus de têtes stabilise l’apprentissage et augmente le coût.', 'starting_value' => '8 en couche cachée, 1 en sortie'],
                    ['name' => 'dropout', 'role' => 'Proportion de valeurs et de poids d’attention annulés.', 'effect_if_increased' => 'Plus élevé, la régularisation est plus forte.', 'starting_value' => '0.6 sur Cora'],
                    ['name' => 'concat', 'role' => 'Concaténer (True) ou moyenner (False) les têtes.', 'effect_if_increased' => 'Concaténer multiplie la dimension de sortie par le nombre de têtes.', 'starting_value' => 'True en couche cachée, False en sortie'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage.', 'effect_if_increased' => 'Trop élevé, l’apprentissage devient instable.', 'starting_value' => '0.005'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-classification-noeuds-cora',
        'title' => 'Classification de nœuds sur Cora : GCN contre modèle sans graphe',
        'level' => 'avance',
        'summary' => 'Mener une classification de nœuds complète sur Cora avec PyTorch Geometric : découpage standard, choix de l’époque en validation, et comparaison avec un perceptron qui ignore le graphe.',
        'principle' => 'La classification de nœuds consiste à prédire une étiquette pour chaque nœud (le domaine d’un article, l’intérêt d’un utilisateur) à partir de ses variables et de ses liens. Cora en est le jeu d’essai classique : 2 708 articles, 5 429 citations, 1 433 variables binaires (présence de mots) et 7 domaines. Son découpage standard est semi-supervisé : 140 nœuds étiquetés pour apprendre, 500 pour la validation, 1 000 pour le test. Une démarche rigoureuse compare toujours le GNN à un modèle de référence qui n’utilise pas le graphe, ici un perceptron multicouche (MLP) qui ne voit que les mots de chaque article : l’écart entre les deux mesure ce que les liens apportent. Comme pour tout modèle, les hyperparamètres et l’époque retenue se choisissent sur la validation, jamais sur le test, qui ne sert qu’une fois à la fin. Le GCN utilisé ici est la version optimisée (GCNConv) du modèle codé à la main dans la fiche GCN pas à pas.',
        'when_to_use' => [
            'Pour classer des entités reliées : articles par leurs citations, comptes par leurs interactions, produits achetés ensemble.',
            'Pour vérifier qu’un GNN apporte réellement quelque chose par rapport à un modèle sans graphe.',
            'Comme gabarit de projet : chargement, découpage, apprentissage, sélection en validation, test final.',
        ],
        'when_to_avoid' => [
            'Si le MLP fait aussi bien que le GNN : le graphe n’apporte rien, gardez le modèle le plus simple.',
            'Si les liens relient surtout des nœuds de classes différentes : le GCN dégrade alors la performance.',
            'Pour une évaluation définitive, ne vous fiez pas à un seul découpage et une seule graine : répétez et donnez une moyenne et un écart-type.',
        ],
        'result_reading' => 'Le premier affichage résume le graphe : Data(x=[2708, 1433], edge_index=[2, 10556], y=[2708], …), où 10 556 compte chaque citation dans les deux sens, puis la taille des trois ensembles (140, 500, 1 000). Chaque modèle renvoie ensuite deux nombres : la meilleure exactitude en validation et l’exactitude de test à cette même époque. Attendez-vous à un écart net : le MLP plafonne autour de 0,55 à 0,60 en test, le GCN atteint environ 0,80 à 0,82, valeur proche de celle publiée par Kipf et Welling (0,815). Cet écart d’une vingtaine de points mesure l’apport des citations. Si les deux modèles obtiennent le même score, vérifiez que edge_index est bien passé au GCN.',
        'report_sentence' => 'Sur Cora (découpage standard, 140 nœuds étiquetés), le GCN atteint une exactitude de test d’environ 0,81 contre environ 0,58 pour un perceptron multicouche sans graphe : les citations apportent une vingtaine de points de précision.',
        'common_errors' => [
            'Choisir l’époque ou les hyperparamètres sur le test : la précision annoncée devient optimiste.',
            'Oublier modele.eval() avant l’évaluation : le dropout reste actif et les scores varient.',
            'Comparer un GNN à aucun modèle de référence : impossible de savoir si le graphe aide.',
            'Annoncer un résultat obtenu avec une seule graine à la troisième décimale : les écarts entre graines dépassent souvent un point.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'etape-evaluer', 'outil-pytorch', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
import torch.nn.functional as F
from torch_geometric.datasets import Planetoid
from torch_geometric.nn import GCNConv
from torch_geometric.transforms import NormalizeFeatures

torch.manual_seed(42)
jeu = Planetoid(root="donnees/Planetoid", name="Cora", transform=NormalizeFeatures())
data = jeu[0]
print(data)
print("Apprentissage :", int(data.train_mask.sum()), "| validation :", int(data.val_mask.sum()),
      "| test :", int(data.test_mask.sum()))

class Reseau(torch.nn.Module):
    def __init__(self, graphe=True):
        super().__init__()
        self.graphe = graphe
        self.c1 = GCNConv(jeu.num_features, 16) if graphe else torch.nn.Linear(jeu.num_features, 16)
        self.c2 = GCNConv(16, jeu.num_classes) if graphe else torch.nn.Linear(16, jeu.num_classes)

    def forward(self, x, edge_index):
        appel = (lambda couche, h: couche(h, edge_index)) if self.graphe else (lambda couche, h: couche(h))
        x = F.dropout(F.relu(appel(self.c1, x)), p=0.5, training=self.training)
        return appel(self.c2, x)

def entrainer(modele, epoques=200):
    opt = torch.optim.Adam(modele.parameters(), lr=0.01, weight_decay=5e-4)
    meilleure, test_retenu = 0.0, 0.0
    for _ in range(epoques):
        modele.train()
        opt.zero_grad()
        F.cross_entropy(modele(data.x, data.edge_index)[data.train_mask], data.y[data.train_mask]).backward()
        opt.step()
        modele.eval()
        with torch.no_grad():
            pred = modele(data.x, data.edge_index).argmax(dim=1)
        acc = {m: (pred[data[m]] == data.y[data[m]]).float().mean().item() for m in ("val_mask", "test_mask")}
        if acc["val_mask"] > meilleure:              # époque retenue : la meilleure en validation
            meilleure, test_retenu = acc["val_mask"], acc["test_mask"]
    return round(meilleure, 3), round(test_retenu, 3)

print("MLP (sans le graphe) :", entrainer(Reseau(graphe=False)))
print("GCN (avec le graphe) :", entrainer(Reseau(graphe=True)))
PY,
                'explanations' => [
                    ['title' => 'Charger et décrire Cora', 'explanation' => 'Planetoid fournit Cora avec ses trois masques standard. print(data) résume les tenseurs : variables x, arêtes edge_index, étiquettes y et masques. On affiche la taille de chaque ensemble.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Un même réseau, avec ou sans graphe', 'explanation' => 'Avec graphe=True, les deux couches sont des GCNConv qui utilisent edge_index ; avec graphe=False, ce sont des couches linéaires ordinaires et le modèle est un MLP qui ignore les liens. La fonction appel cache cette différence pour que forward soit identique. Même nombre de couches, même dimension cachée : seule l’utilisation du graphe change.', 'line_start' => 14, 'line_end' => 24],
                    ['title' => 'Apprendre et suivre la validation', 'explanation' => 'À chaque époque, un pas d’Adam sur la perte des 140 nœuds d’apprentissage, puis une évaluation sans dropout. data[m] récupère un masque par son nom. On garde l’exactitude de test de l’époque où la validation est la meilleure : le test n’intervient jamais dans le choix.', 'line_start' => 26, 'line_end' => 40],
                    ['title' => 'Comparer', 'explanation' => 'Les deux modèles sont entraînés avec exactement les mêmes réglages ; la différence de leurs exactitudes de test mesure l’apport du graphe.', 'line_start' => 42, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'epoques', 'role' => 'Nombre d’époques d’apprentissage.', 'effect_if_increased' => 'Au-delà de 200, la validation n’augmente plus en général et le surapprentissage guette.', 'starting_value' => '200'],
                    ['name' => 'cachee (16)', 'role' => 'Dimension de la couche cachée.', 'effect_if_increased' => 'Plus grande, plus de capacité, plus de surapprentissage avec 140 étiquettes.', 'starting_value' => '16 (valeur de l’article)'],
                    ['name' => 'weight_decay', 'role' => 'Pénalité L2 sur les poids.', 'effect_if_increased' => 'Plus élevé, le modèle est plus contraint.', 'starting_value' => '5e-4'],
                    ['name' => 'p (dropout)', 'role' => 'Proportion de valeurs annulées pendant l’apprentissage.', 'effect_if_increased' => 'Plus élevé, la régularisation augmente.', 'starting_value' => '0.5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-prediction-liens',
        'title' => 'Prédiction de liens avec un GNN : encodeur, décodeur, échantillons négatifs',
        'level' => 'avance',
        'summary' => 'Prédire les arêtes manquantes ou futures d’un graphe : un GNN encode les nœuds, un produit scalaire note chaque paire, et l’on apprend en opposant vrais liens et paires tirées au hasard.',
        'principle' => 'La prédiction de liens cherche les arêtes absentes du graphe qui devraient exister : un article qui citera un autre, deux produits qui seront achetés ensemble, une interaction entre protéines non encore observée. Le schéma le plus courant est un encodeur-décodeur. L’encodeur, un GNN, calcule un vecteur pour chaque nœud à partir du graphe connu. Le décodeur note une paire de nœuds, ici par le produit scalaire de leurs vecteurs : plus il est grand, plus le lien est probable (une sigmoïde le transforme en probabilité). Pour apprendre, il faut des exemples des deux classes : les vrais liens sont les exemples positifs, et l’on tire au hasard des paires non reliées comme exemples négatifs (negative sampling), en renouvelant ce tirage à chaque époque. Le découpage demande un soin particulier : on retire du graphe une partie des arêtes pour la validation et le test, et ces arêtes ne doivent jamais servir au passage de messages pendant l’apprentissage, sinon le modèle « voit » les réponses. RandomLinkSplit de PyTorch Geometric fait ce découpage. On évalue avec l’aire sous la courbe ROC (AUC), qui mesure la capacité à classer les vrais liens avant les faux.',
        'when_to_use' => [
            'Pour recommander des contacts, des produits ou des contenus à partir d’un graphe d’interactions.',
            'Pour compléter un graphe de connaissances ou un réseau biologique incomplet.',
            'Pour détecter des liens inattendus, très improbables selon le modèle (fraude, erreurs de saisie).',
        ],
        'when_to_avoid' => [
            'Quand l’ordre temporel compte (liens futurs) et que le découpage est aléatoire : l’évaluation sera trop optimiste ; découpez selon le temps.',
            'Quand des heuristiques simples (nombre de voisins communs, indice d’Adamic-Adar) donnent déjà une AUC élevée : comparez-les toujours au GNN.',
            'Avec des paires négatives faciles uniquement (nœuds très éloignés) : le modèle paraît excellent mais échoue sur les cas utiles.',
        ],
        'result_reading' => 'Le programme affiche deux AUC, en validation et en test, comprises entre 0 et 1 : 0,5 correspond au hasard, 1 à un classement parfait des vrais liens avant les faux. Sur Cora, un encodeur GCN avec un décodeur par produit scalaire atteint habituellement une AUC autour de 0,90, parfois un peu plus ; validation et test doivent être proches. Une AUC très proche de 1 doit faire soupçonner une fuite : les arêtes de test ont-elles été retirées du graphe d’apprentissage ? Une AUC proche de 0,5 indique que l’apprentissage n’a pas convergé ou que les étiquettes des paires sont mal alignées avec les scores.',
        'report_sentence' => null,
        'common_errors' => [
            'Garder les arêtes de test dans edge_index pendant l’apprentissage : le passage de messages utilise les réponses, l’AUC est faussement excellente.',
            'Tirer les exemples négatifs une seule fois au début : le modèle apprend à les reconnaître. Retirez-les à chaque époque.',
            'Ne pas traiter le graphe comme non orienté dans le découpage : une arête retirée dans un sens reste présente dans l’autre.',
            'Évaluer avec l’exactitude sur un jeu très déséquilibré (peu de vrais liens parmi toutes les paires possibles) : préférez l’AUC ou la précision moyenne.',
        ],
        'program_part' => $partie,
        'visualization' => 'roc-curve',
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'objectif-prevoir', 'etape-entrainer', 'etape-evaluer', 'outil-pytorch', 'outil-pytorch-geometric', 'outil-scikit-learn'],
        'variants' => [
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric', 'scikit-learn'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6', 'scikit-learn 1.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
import torch.nn.functional as F
from sklearn.metrics import roc_auc_score
from torch_geometric.datasets import Planetoid
from torch_geometric.nn import GCNConv
from torch_geometric.transforms import Compose, NormalizeFeatures, RandomLinkSplit
from torch_geometric.utils import negative_sampling

torch.manual_seed(42)
transformation = Compose([NormalizeFeatures(), RandomLinkSplit(num_val=0.05, num_test=0.1, is_undirected=True,
                                                              add_negative_train_samples=False)])
train, val, test = transformation(Planetoid(root="donnees/Planetoid", name="Cora")[0])

class Encodeur(torch.nn.Module):
    def __init__(self, entree, cachee, sortie):
        super().__init__()
        self.conv1, self.conv2 = GCNConv(entree, cachee), GCNConv(cachee, sortie)

    def forward(self, x, edge_index):
        return self.conv2(F.relu(self.conv1(x, edge_index)), edge_index)

def decoder(z, paires):
    return (z[paires[0]] * z[paires[1]]).sum(dim=-1)      # produit scalaire : score du lien

modele = Encodeur(train.num_features, 128, 64)
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.01)
for epoque in range(100):
    modele.train()
    optimiseur.zero_grad()
    z = modele(train.x, train.edge_index)
    negatifs = negative_sampling(train.edge_index, num_nodes=train.num_nodes,
                                 num_neg_samples=train.edge_label_index.size(1))
    paires = torch.cat([train.edge_label_index, negatifs], dim=1)
    cibles = torch.cat([train.edge_label, torch.zeros(negatifs.size(1))])
    perte = F.binary_cross_entropy_with_logits(decoder(z, paires), cibles)
    perte.backward()
    optimiseur.step()

@torch.no_grad()
def evaluer(donnees):
    modele.eval()
    z = modele(donnees.x, donnees.edge_index)
    return roc_auc_score(donnees.edge_label.numpy(), decoder(z, donnees.edge_label_index).sigmoid().numpy())

print("AUC validation :", round(evaluer(val), 3), "| AUC test :", round(evaluer(test), 3))
PY,
                'explanations' => [
                    ['title' => 'Importer et découper les arêtes', 'explanation' => 'RandomLinkSplit retire 5 % des arêtes pour la validation et 10 % pour le test, en traitant les deux sens d’une arête ensemble (is_undirected=True). Il renvoie trois objets : chacun a un edge_index pour le passage de messages et des paires à prédire (edge_label_index) avec leur étiquette (edge_label). Les négatifs d’apprentissage seront tirés à chaque époque, d’où add_negative_train_samples=False ; ceux de validation et de test sont tirés une fois pour toutes.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Encodeur et décodeur', 'explanation' => 'L’encodeur est un GCN à deux couches qui produit un vecteur de 64 nombres par nœud. Le décodeur multiplie terme à terme les vecteurs des deux nœuds de chaque paire et somme : c’est le produit scalaire, un score sans limite (logit).', 'line_start' => 14, 'line_end' => 23],
                    ['title' => 'Apprendre avec des négatifs renouvelés', 'explanation' => 'À chaque époque, on encode les nœuds avec les seules arêtes d’apprentissage, on tire autant de paires non reliées que de vrais liens, puis on assemble paires et étiquettes (1 pour les vrais liens, 0 pour les négatifs). binary_cross_entropy_with_logits applique la sigmoïde et l’entropie croisée en une seule étape, de façon stable.', 'line_start' => 25, 'line_end' => 37],
                    ['title' => 'Évaluer avec l’AUC', 'explanation' => 'Le décorateur no_grad désactive le calcul des gradients. Pour la validation et le test, les nœuds sont encodés avec le graphe visible à cette étape, les paires sont notées et la sigmoïde donne des probabilités. roc_auc_score compare ces probabilités aux vraies étiquettes.', 'line_start' => 39, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'num_val / num_test', 'role' => 'Part des arêtes retirées pour la validation et le test.', 'effect_if_increased' => 'Plus élevée, l’évaluation est plus fiable mais le graphe d’apprentissage plus pauvre.', 'starting_value' => '0.05 et 0.1'],
                    ['name' => 'num_neg_samples', 'role' => 'Nombre de paires négatives tirées à chaque époque.', 'effect_if_increased' => 'Plus de négatifs rend la tâche plus exigeante et l’apprentissage plus lent.', 'starting_value' => 'Autant que de vrais liens'],
                    ['name' => 'dimension des plongements', 'role' => 'Taille du vecteur produit par l’encodeur (64 ici).', 'effect_if_increased' => 'Plus grande, plus de capacité.', 'starting_value' => '64'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage.', 'effect_if_increased' => 'Trop élevé, la perte oscille.', 'starting_value' => '0.01'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'gnn-classification-graphes',
        'title' => 'Classification de graphes : prédire une propriété de molécules',
        'level' => 'avance',
        'summary' => 'Classer des graphes entiers (ici des molécules de MUTAG, mutagènes ou non) : un GNN calcule des vecteurs de nœuds, une mise en commun (pooling) les résume en un vecteur par graphe.',
        'principle' => 'Dans les fiches précédentes, on prédisait une propriété de chaque nœud d’un seul grand graphe. En classification de graphes, chaque individu est un graphe à part entière : une molécule (atomes et liaisons), un programme informatique, une protéine. Le modèle doit produire une seule prédiction par graphe. On applique d’abord quelques couches de passage de messages, qui donnent un vecteur à chaque nœud en tenant compte de son voisinage ; une fonction de mise en commun (readout ou global pooling) combine ensuite tous les vecteurs de nœuds d’un graphe en un seul vecteur, par somme, moyenne ou maximum ; une couche finale classe ce vecteur. La couche GIN (Graph Isomorphism Network) utilisée ici, avec une agrégation par somme suivie d’un petit perceptron, est conçue pour distinguer au mieux des structures différentes, ce qui convient bien aux molécules. Les graphes étant de tailles variables, PyTorch Geometric les regroupe en mini-lots en les plaçant côte à côte dans un grand graphe sans liens entre eux ; le vecteur batch indique à quel graphe appartient chaque nœud. MUTAG compte 188 molécules dont il faut prédire l’effet mutagène sur une bactérie.',
        'when_to_use' => [
            'Pour prédire une propriété d’objets naturellement structurés en graphe : molécules, protéines, circuits, programmes.',
            'Quand chaque individu a un nombre variable d’éléments et de relations, difficile à mettre en tableau.',
            'Comme point de départ en chimie numérique, avant des modèles spécialisés.',
        ],
        'when_to_avoid' => [
            'Sur un très petit jeu (moins de quelques centaines de graphes) sans validation croisée : l’exactitude varie énormément selon le découpage.',
            'Si des descripteurs chimiques calculés (empreintes moléculaires) avec une forêt aléatoire font aussi bien : c’est une référence à toujours essayer.',
            'Quand la propriété dépend de la géométrie en 3D (distances, angles) : il faut des GNN qui l’intègrent.',
        ],
        'result_reading' => 'Le premier affichage décrit le jeu : MUTAG(188) et un exemple de graphe, Data(edge_index=[2, …], x=[…, 7], edge_attr=[…, 4], y=[1]) : chaque atome est décrit par 7 variables (type d’atome codé en indicatrices), chaque liaison par 4 (type de liaison), et y est l’étiquette de la molécule. Après 100 époques, l’exactitude porte sur les 38 molécules de test : sur MUTAG, les GNN obtiennent habituellement entre 0,8 et 0,9, mais avec 38 graphes une seule erreur fait varier le score de près de 3 points ; seule une validation croisée à 10 plis donne une estimation fiable. Une exactitude d’environ 0,66 correspond à prédire toujours la classe majoritaire : le modèle n’a rien appris.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier la mise en commun et classer les nœuds : la sortie n’a pas une ligne par graphe et la perte plante ou n’a pas de sens.',
            'Utiliser une mise en commun par moyenne quand la taille de la molécule compte : la somme garde cette information.',
            'Ne pas mélanger le jeu avant le découpage : les fichiers sont parfois rangés par classe, et le test ne contient alors qu’une classe.',
            'Conclure à partir d’un seul découpage sur un petit jeu : utilisez une validation croisée stratifiée.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-pytorch-geometric'],
        'variants' => [
            [
                'slug' => 'python-pytorch-geometric',
                'language' => 'python',
                'libraries' => ['torch', 'torch_geometric'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'PyTorch Geometric 2.6'],
                'executed' => false,
                'code' => <<<'PY'
import torch
import torch.nn.functional as F
from torch_geometric.datasets import TUDataset
from torch_geometric.loader import DataLoader
from torch_geometric.nn import GINConv, global_add_pool

torch.manual_seed(42)
jeu = TUDataset(root="donnees/TUDataset", name="MUTAG").shuffle()   # 188 molécules, 2 classes
print(jeu, "| exemple :", jeu[0])
entrainement, test = jeu[:150], jeu[150:]
charge_train = DataLoader(entrainement, batch_size=32, shuffle=True)
charge_test = DataLoader(test, batch_size=64)

def mlp(entree, sortie):
    return torch.nn.Sequential(torch.nn.Linear(entree, sortie), torch.nn.ReLU(), torch.nn.Linear(sortie, sortie))

class GIN(torch.nn.Module):
    def __init__(self, entree, cachee, classes):
        super().__init__()
        self.conv1, self.conv2 = GINConv(mlp(entree, cachee)), GINConv(mlp(cachee, cachee))
        self.sortie = torch.nn.Linear(cachee, classes)

    def forward(self, x, edge_index, batch):
        x = F.relu(self.conv1(x, edge_index))
        x = F.relu(self.conv2(x, edge_index))
        x = global_add_pool(x, batch)                 # un vecteur par molécule
        return self.sortie(F.dropout(x, p=0.5, training=self.training))

modele = GIN(jeu.num_features, 32, jeu.num_classes)
optimiseur = torch.optim.Adam(modele.parameters(), lr=0.01)
for epoque in range(1, 101):
    modele.train()
    for lot in charge_train:
        optimiseur.zero_grad()
        F.cross_entropy(modele(lot.x, lot.edge_index, lot.batch), lot.y).backward()
        optimiseur.step()

modele.eval()
bons = 0
with torch.no_grad():
    for lot in charge_test:
        bons += (modele(lot.x, lot.edge_index, lot.batch).argmax(dim=1) == lot.y).sum().item()
print("Exactitude test :", round(bons / len(test), 3))
PY,
                'explanations' => [
                    ['title' => 'Charger et découper MUTAG', 'explanation' => 'TUDataset télécharge MUTAG, un jeu de la collection de l’université de Dortmund. shuffle mélange les 188 graphes (avec la graine fixée) avant de garder 150 graphes pour l’apprentissage et 38 pour le test. DataLoader assemble les graphes en mini-lots.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Le perceptron interne de GIN', 'explanation' => 'GIN additionne le vecteur du nœud et la somme de ses voisins, puis passe le résultat dans un petit perceptron à deux couches, défini par cette fonction.', 'line_start' => 14, 'line_end' => 15],
                    ['title' => 'Le modèle de classification de graphes', 'explanation' => 'Deux couches GIN calculent les vecteurs des atomes. global_add_pool additionne les vecteurs des nœuds de chaque graphe, en s’appuyant sur le vecteur batch qui indique le graphe de chaque nœud : on obtient une ligne par molécule. La couche de sortie donne deux scores par molécule.', 'line_start' => 17, 'line_end' => 27],
                    ['title' => 'Apprendre', 'explanation' => 'Pour chaque mini-lot de 32 molécules, l’entropie croisée compare les scores aux étiquettes lot.y (une par graphe), puis Adam met à jour les poids. 100 époques suffisent sur ce petit jeu.', 'line_start' => 29, 'line_end' => 36],
                    ['title' => 'Évaluer', 'explanation' => 'En mode évaluation et sans gradients, on compte les molécules de test bien classées, puis on divise par leur nombre.', 'line_start' => 38, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'global_add_pool', 'role' => 'Mise en commun des vecteurs de nœuds en un vecteur par graphe.', 'effect_if_increased' => 'global_mean_pool neutralise la taille du graphe, global_max_pool retient les motifs les plus marqués.', 'starting_value' => 'Somme pour des molécules'],
                    ['name' => 'batch_size', 'role' => 'Nombre de graphes par mini-lot.', 'effect_if_increased' => 'Plus grand, l’apprentissage est plus stable mais avec moins de pas par époque.', 'starting_value' => '32'],
                    ['name' => 'cachee', 'role' => 'Dimension des vecteurs de nœuds.', 'effect_if_increased' => 'Plus grande, plus de capacité, plus de surapprentissage sur 150 graphes.', 'starting_value' => '32 à 64'],
                    ['name' => 'découpage 150 / 38', 'role' => 'Répartition des graphes entre apprentissage et test.', 'effect_if_increased' => 'Un test plus grand donne une estimation plus stable ; une validation croisée à 10 plis est préférable.', 'starting_value' => 'Environ 80 % / 20 %'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['graphes-noeuds-aretes-adjacence', 'vecteurs-matrices', 'precedente'],
    ['graphes-noeuds-aretes-adjacence', 'text-mining-cooccurrences-reseaux', 'precedente'],
    ['graphes-noeuds-aretes-adjacence', 'graphes-plongements-noeuds', 'suivante'],
    ['graphes-plongements-noeuds', 'graphes-noeuds-aretes-adjacence', 'precedente'],
    ['graphes-plongements-noeuds', 'nlp-plongements-mots', 'precedente'],
    ['graphes-plongements-noeuds', 'gnn-passage-messages', 'suivante'],
    ['graphes-plongements-noeuds', 'positionnement-multidimensionnel', 'alternative'],
    ['gnn-passage-messages', 'graphes-plongements-noeuds', 'precedente'],
    ['gnn-passage-messages', 'tenseurs-autograd-pytorch', 'precedente'],
    ['gnn-passage-messages', 'gnn-gcn-pas-a-pas', 'suivante'],
    ['gnn-gcn-pas-a-pas', 'gnn-passage-messages', 'precedente'],
    ['gnn-gcn-pas-a-pas', 'boucle-entrainement-pytorch', 'precedente'],
    ['gnn-gcn-pas-a-pas', 'gnn-graphsage-grands-graphes', 'suivante'],
    ['gnn-gcn-pas-a-pas', 'reseaux-convolutifs-cnn', 'alternative'],
    ['gnn-graphsage-grands-graphes', 'gnn-gcn-pas-a-pas', 'precedente'],
    ['gnn-graphsage-grands-graphes', 'gnn-gat-attention', 'suivante'],
    ['gnn-gat-attention', 'gnn-graphsage-grands-graphes', 'precedente'],
    ['gnn-gat-attention', 'nlp-transformers-attention', 'precedente'],
    ['gnn-gat-attention', 'gnn-classification-noeuds-cora', 'suivante'],
    ['gnn-classification-noeuds-cora', 'gnn-gat-attention', 'precedente'],
    ['gnn-classification-noeuds-cora', 'gnn-prediction-liens', 'suivante'],
    ['gnn-classification-noeuds-cora', 'perceptron-multicouche', 'alternative'],
    ['gnn-prediction-liens', 'gnn-classification-noeuds-cora', 'precedente'],
    ['gnn-prediction-liens', 'gnn-classification-graphes', 'suivante'],
    ['gnn-prediction-liens', 'courbe-roc-auc', 'alternative'],
    ['gnn-classification-graphes', 'gnn-prediction-liens', 'precedente'],
    ['gnn-classification-graphes', 'validation-croisee', 'suivante'],
    ['gnn-classification-graphes', 'random-forest', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
