<?php

// Lot 89 : algorithmique (graphes et optimisation) : parcours, plus courts chemins, arbres couvrants et flots,
// algorithmes gloutons, programmation dynamique, retour sur trace.
// Code non exécuté : la machine de vérification n'a ni JDK récent ni NetworkX.
// Les exemples sont petits et fixés : les résultats annoncés dans result_reading découlent de l'algorithme, ils ne sont pas copiés d'une exécution.

$partie = 'Partie 19 : Algorithmique avancée';

$fiches = [
    [
        'slug' => 'graphes-parcours',
        'title' => 'Graphes : représentations, parcours en largeur et en profondeur',
        'level' => 'intermediaire',
        'summary' => 'Représenter un graphe par une liste d’adjacence ou une matrice, puis le parcourir en largeur (BFS) et en profondeur (DFS), à la main et avec NetworkX.',
        'principle' => 'Un graphe est un ensemble de sommets (des villes, des personnes, des pages web) reliés par des arêtes (routes, amitiés, liens). Il est orienté si les liens ont un sens, pondéré si chaque lien porte une valeur. On le représente le plus souvent par une liste d’adjacence, qui associe à chaque sommet la liste de ses voisins (mémoire en O(n + m) pour n sommets et m arêtes), ou par une matrice d’adjacence n × n, qui contient 1 quand deux sommets sont reliés (mémoire en O(n²), mais test d’une arête en O(1)). Le parcours en largeur (BFS, breadth-first search) part d’un sommet et visite ses voisins, puis les voisins de ses voisins, couche par couche, grâce à une file : il donne le nombre minimal d’arêtes pour atteindre chaque sommet. Le parcours en profondeur (DFS, depth-first search) avance le plus loin possible dans une direction avant de revenir en arrière, grâce à la récursion ou à une pile : il sert à détecter des cycles, trouver des composantes ou ordonner des tâches. Les deux parcours visitent chaque sommet et chaque arête une fois : O(n + m) en temps. La bibliothèque NetworkX fournit ces parcours et des centaines d’autres algorithmes de graphes.',
        'when_to_use' => [
            'Vos données décrivent des relations : réseau social, réseau routier, dépendances entre tâches, liens entre pages ou entre produits achetés ensemble.',
            'Calculer le nombre minimal d’étapes entre deux éléments (degrés de séparation, nombre de correspondances) avec un parcours en largeur.',
            'Vérifier si tout est relié (connexité), repérer des groupes isolés ou un cycle de dépendances avec un parcours en profondeur.',
        ],
        'when_to_avoid' => [
            'Les liens ont des longueurs ou des coûts différents : le parcours en largeur ne donne plus le plus court chemin, il faut Dijkstra (fiche suivante).',
            'Une matrice d’adjacence pour un grand graphe peu dense : un million de sommets donnerait 10¹² cases, presque toutes nulles. Préférez une liste d’adjacence.',
            'Un DFS récursif sur un graphe très profond (longue chaîne de sommets) : la limite de pile peut être atteinte ; utilisez une pile explicite.',
        ],
        'result_reading' => 'Ce que vous devez obtenir sur ce petit graphe de 6 sommets et 7 arêtes : la matrice d’adjacence est symétrique (graphe non orienté), avec trois 1 sur la ligne de C, qui a trois voisins (A, D, E). Le parcours en largeur depuis A donne les distances A : 0, B : 1, C : 1, D : 2, E : 2, F : 3 : il faut 3 arêtes pour aller de A à F. Le parcours en profondeur visite A, B, D, C, E, F : depuis A, il s’enfonce par B puis D avant de revenir vers C. Ces ordres dépendent de l’ordre des voisins dans les listes ; avec les mêmes arêtes dans le même ordre, NetworkX doit retrouver les mêmes résultats (ordre en largeur A, B, C, D, E, F), indiquer que le graphe est connexe (True) et que C est de degré 3. En Java, la table des voisins s’affiche sous la forme {A=[B, C], B=[A, D], …}, suivie des mêmes distances et du même ordre en profondeur.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier de marquer les sommets déjà visités : sur un graphe qui contient un cycle, le parcours tourne sans fin.',
            'Marquer un sommet au moment où on le sort de la file plutôt qu’au moment où on l’y met : il peut être ajouté plusieurs fois et les distances deviennent fausses.',
            'Oublier le sens retour dans un graphe non orienté : si l’arête A-B n’est ajoutée qu’à la liste de A, B ne voit pas A.',
            'Utiliser une liste Python comme file avec pop(0) : chaque retrait coûte O(n). Prenez collections.deque (ArrayDeque en Java).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-algorithmique', 'objectif-manipuler', 'etape-preparer', 'outil-python', 'outil-networkx', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-networkx',
                'language' => 'python',
                'libraries' => ['collections', 'networkx'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4'],
                'executed' => false,
                'code' => <<<'PY'
from collections import deque
import networkx as nx

aretes = [("A", "B"), ("A", "C"), ("B", "D"), ("C", "D"), ("C", "E"), ("D", "F"), ("E", "F")]
voisins = {}                                   # liste d'adjacence : sommet -> voisins
for u, v in aretes:                            # graphe non orienté : on ajoute les deux sens
    voisins.setdefault(u, []).append(v)
    voisins.setdefault(v, []).append(u)
sommets = sorted(voisins)
matrice = [[1 if v in voisins[u] else 0 for v in sommets] for u in sommets]
print("matrice d'adjacence :", matrice)

def largeur(depart):                           # BFS : couche par couche, avec une file
    distance, file = {depart: 0}, deque([depart])
    while file:
        u = file.popleft()
        for v in voisins[u]:
            if v not in distance:              # chaque sommet n'est découvert qu'une fois
                distance[v] = distance[u] + 1
                file.append(v)
    return distance

def profondeur(u, vus=None):                   # DFS : aussi loin que possible, puis on remonte
    vus = {} if vus is None else vus           # dictionnaire : garde l'ordre, test en O(1)
    vus[u] = True
    for v in voisins[u]:
        if v not in vus:
            profondeur(v, vus)
    return list(vus)

print("largeur :", largeur("A"))
print("profondeur :", profondeur("A"))

G = nx.Graph(aretes)                           # même graphe avec NetworkX
print("NetworkX largeur :", list(nx.bfs_tree(G, "A")))
print("NetworkX distances :", nx.single_source_shortest_path_length(G, "A"))
print("NetworkX profondeur :", list(nx.dfs_preorder_nodes(G, "A")))
print("connexe :", nx.is_connected(G), "| degré de C :", G.degree("C"))
PY,
                'explanations' => [
                    ['title' => 'Représenter le graphe', 'explanation' => 'Les arêtes sont données comme des couples de sommets. On construit la liste d’adjacence dans un dictionnaire : setdefault crée la liste d’un sommet à sa première apparition. Le graphe étant non orienté, chaque arête est ajoutée dans les deux sens. La matrice d’adjacence est construite ensuite à partir de la liste : une ligne et une colonne par sommet, 1 si les deux sommets sont voisins.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Parcours en largeur', 'explanation' => 'Le dictionnaire distance sert à la fois à mémoriser les sommets découverts et leur distance au départ. La file (deque) contient les sommets à traiter, dans l’ordre de découverte. On retire le premier sommet, puis on ajoute à la fin de la file chacun de ses voisins encore inconnus, avec une distance augmentée de 1. Chaque sommet entre une seule fois dans la file : O(n + m) en temps, O(n) en mémoire.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Parcours en profondeur', 'explanation' => 'La fonction marque le sommet u comme vu, puis s’appelle récursivement sur chacun de ses voisins non encore vus : elle s’enfonce avant de revenir. Le dictionnaire vus garde l’ordre d’insertion (donc l’ordre de visite) et teste l’appartenance en O(1). La valeur par défaut None évite le piège d’un dictionnaire partagé entre deux appels. O(n + m) en temps.', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Lancer les deux parcours', 'explanation' => 'Les deux parcours partent du sommet A et affichent respectivement les distances et l’ordre de visite.', 'line_start' => 31, 'line_end' => 32],
                    ['title' => 'Les mêmes calculs avec NetworkX', 'explanation' => 'nx.Graph construit le graphe directement à partir de la liste d’arêtes. bfs_tree renvoie l’arbre du parcours en largeur, dont on liste les sommets ; single_source_shortest_path_length donne les distances en nombre d’arêtes ; dfs_preorder_nodes donne l’ordre du parcours en profondeur. is_connected vérifie que tous les sommets sont reliés et degree compte les voisins d’un sommet.', 'line_start' => 34, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'depart', 'role' => 'Sommet d’où partent les parcours.', 'effect_if_increased' => 'Changer de départ change les distances et l’ordre de visite, mais pas l’ensemble des sommets atteints dans un graphe connexe.', 'starting_value' => '"A"'],
                    ['name' => 'nx.Graph / nx.DiGraph', 'role' => 'Type de graphe NetworkX : non orienté ou orienté.', 'effect_if_increased' => 'Avec DiGraph, une arête A vers B ne permet plus d’aller de B à A, et les parcours peuvent atteindre moins de sommets.', 'starting_value' => 'nx.Graph pour des liens symétriques'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.*;

public class Parcours {
    static Map<String, List<String>> voisins = new LinkedHashMap<>();   // liste d'adjacence

    static void ajouterArete(String u, String v) {      // non orienté : les deux sens
        voisins.computeIfAbsent(u, k -> new ArrayList<>()).add(v);
        voisins.computeIfAbsent(v, k -> new ArrayList<>()).add(u);
    }

    static Map<String, Integer> largeur(String depart) {   // BFS avec une file
        Map<String, Integer> distance = new LinkedHashMap<>();
        Deque<String> file = new ArrayDeque<>();
        distance.put(depart, 0);
        file.offer(depart);
        while (!file.isEmpty()) {
            String u = file.poll();
            for (String v : voisins.get(u)) {
                if (!distance.containsKey(v)) {            // découvert pour la première fois
                    distance.put(v, distance.get(u) + 1);
                    file.offer(v);
                }
            }
        }
        return distance;
    }

    static void profondeur(String u, Set<String> vus) {  // DFS récursif
        vus.add(u);
        for (String v : voisins.get(u)) {
            if (!vus.contains(v)) profondeur(v, vus);
        }
    }

    public static void main(String[] args) {
        String[][] aretes = {{"A", "B"}, {"A", "C"}, {"B", "D"}, {"C", "D"}, {"C", "E"}, {"D", "F"}, {"E", "F"}};
        for (String[] a : aretes) ajouterArete(a[0], a[1]);
        System.out.println("voisins : " + voisins);
        System.out.println("largeur : " + largeur("A"));
        Set<String> vus = new LinkedHashSet<>();           // garde l'ordre de visite
        profondeur("A", vus);
        System.out.println("profondeur : " + vus);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Liste d’adjacence', 'explanation' => 'La Map associe à chaque sommet la liste de ses voisins. LinkedHashMap garde l’ordre d’insertion, ce qui rend l’affichage et l’ordre des parcours prévisibles. computeIfAbsent crée la liste vide d’un sommet la première fois qu’on le rencontre ; chaque arête est ajoutée dans les deux sens, car le graphe est non orienté.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Parcours en largeur', 'explanation' => 'distance mémorise les sommets découverts et leur distance au départ ; la file ArrayDeque contient les sommets à traiter. poll retire le plus ancien, offer ajoute à la fin. Un voisin est ajouté seulement s’il n’a pas encore de distance, ce qui garantit qu’il entre une seule fois dans la file. O(n + m) en temps, O(n) en mémoire.', 'line_start' => 11, 'line_end' => 26],
                    ['title' => 'Parcours en profondeur', 'explanation' => 'La méthode récursive ajoute u à l’ensemble vus, puis se rappelle sur chaque voisin pas encore visité. L’ensemble est passé en argument et partagé par tous les appels. O(n + m) en temps ; la pile d’appels peut atteindre n niveaux.', 'line_start' => 28, 'line_end' => 33],
                    ['title' => 'Construire le graphe et lancer les parcours', 'explanation' => 'Le tableau aretes contient les 7 arêtes, ajoutées une à une. On affiche la liste d’adjacence, les distances du parcours en largeur, puis l’ordre de visite en profondeur, conservé par un LinkedHashSet.', 'line_start' => 35, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'LinkedHashMap / LinkedHashSet', 'role' => 'Collections qui conservent l’ordre d’insertion.', 'effect_if_increased' => 'Avec HashMap ou HashSet, le résultat serait le même mais l’ordre d’affichage imprévisible.', 'starting_value' => 'LinkedHashMap pour un affichage lisible'],
                    ['name' => 'depart', 'role' => 'Sommet de départ des parcours.', 'effect_if_increased' => 'Un autre départ donne d’autres distances et un autre ordre de visite.', 'starting_value' => '"A"'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'plus-courts-chemins',
        'title' => 'Plus courts chemins : Dijkstra, Bellman-Ford, Floyd-Warshall, A*',
        'level' => 'intermediaire',
        'summary' => 'Trouver le chemin le moins coûteux d’un graphe pondéré : Dijkstra (poids positifs), Bellman-Ford (poids négatifs), Floyd-Warshall (toutes les paires) et A* (guidé par une estimation).',
        'principle' => 'Dans un graphe pondéré, chaque arc porte un coût (une durée, une distance, un prix) et l’on cherche le chemin dont la somme des coûts est minimale. Tous ces algorithmes reposent sur le relâchement : si passer par u pour aller à v coûte moins que la meilleure distance connue pour v, on met à jour cette distance. Dijkstra traite les sommets du plus proche au plus éloigné grâce à un tas : O((n + m) log n), mais il exige des poids positifs ou nuls. Bellman-Ford relâche tous les arcs n - 1 fois : O(n × m), plus lent, mais il accepte les poids négatifs et détecte les cycles de poids négatif. Floyd-Warshall calcule les distances entre toutes les paires de sommets en autorisant tour à tour chaque sommet comme étape intermédiaire : O(n³), adapté aux petits graphes denses. A* (A étoile) est un Dijkstra guidé par une estimation h de la distance restante jusqu’à la cible : si h ne surestime jamais la vraie distance (heuristique admissible), A* trouve le même chemin optimal en explorant moins de sommets.',
        'when_to_use' => [
            'Calcul d’itinéraires : temps de trajet, distance routière, nombre de correspondances pondéré par la durée.',
            'Réseaux : coût de routage, latence entre serveurs, propagation dans un réseau logistique.',
            'Matrice de distances entre tous les points d’un petit réseau (Floyd-Warshall), par exemple comme entrée d’un clustering ou d’un positionnement multidimensionnel.',
        ],
        'when_to_avoid' => [
            'Des poids négatifs avec Dijkstra : le résultat peut être faux sans message d’erreur. Utilisez Bellman-Ford.',
            'Floyd-Warshall sur un grand graphe : avec 10 000 sommets, n³ représente 10¹² opérations et la matrice 10⁸ cases.',
            'Un graphe où tous les arcs ont le même poids : un simple parcours en largeur suffit et coûte moins cher.',
        ],
        'result_reading' => 'Ce que vous devez obtenir sur ce graphe orienté de 6 sommets : le plus court chemin de A à F coûte 20 (A, C, E, D, F : 2 + 3 + 4 + 11), et non 25 par le chemin plus direct A, B, D, F (4 + 10 + 11). Dijkstra et A* doivent donner la même valeur, 20 : l’heuristique choisie ne surestime jamais la distance restante, donc A* reste exact. Bellman-Ford donne les distances depuis A vers tous les sommets : A : 0, B : 4, C : 2, D : 9, E : 5, F : 20. Floyd-Warshall donne 21 de B à F (B, D, F), qui bat B, C, E, D, F (23). En Java, Dijkstra affiche le tableau [0, 4, 2, 9, 5, 20], dans l’ordre A à F, puis 21 pour Floyd-Warshall. Une valeur égale à l’infini (inf en Python, 1073741823 en Java) signale un sommet inaccessible.',
        'report_sentence' => null,
        'common_errors' => [
            'Appliquer Dijkstra à un graphe qui contient des poids négatifs : un sommet déjà traité ne serait jamais corrigé.',
            'Ne pas ignorer les entrées périmées du tas : un sommet est traité plusieurs fois, ce qui ralentit l’algorithme (sans fausser le résultat).',
            'Utiliser Integer.MAX_VALUE comme infini en Java puis lui ajouter un poids : la somme déborde et devient négative. Prenez Integer.MAX_VALUE / 2.',
            'Choisir pour A* une heuristique qui surestime la distance restante : le chemin trouvé n’est plus forcément le plus court.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-algorithmique', 'objectif-optimiser', 'etape-entrainer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['heapq'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
import heapq
arcs = [("A", "B", 4), ("A", "C", 2), ("B", "C", 5), ("B", "D", 10),
        ("C", "E", 3), ("E", "D", 4), ("D", "F", 11)]    # arcs orientés (départ, arrivée, minutes)
sommets, INF = "ABCDEF", float("inf")
voisins = {s: [(v, p) for u, v, p in arcs if u == s] for s in sommets}

def a_etoile(source, cible, h):        # A* ; avec h nul partout, c'est Dijkstra
    dist = {s: INF for s in sommets}
    dist[source], tas = 0, [(h[source], source)]
    while tas:
        f, u = heapq.heappop(tas)
        if u == cible:
            return dist[u]
        if f > dist[u] + h[u]:         # entrée périmée : u a déjà été atteint plus court
            continue
        for v, p in voisins[u]:
            if dist[u] + p < dist[v]:  # relâchement : on a trouvé mieux pour v
                dist[v] = dist[u] + p
                heapq.heappush(tas, (dist[v] + h[v], v))
    return INF

def bellman_ford(source):              # accepte des poids négatifs
    dist = {s: INF for s in sommets}
    dist[source] = 0
    for _ in range(len(sommets) - 1):  # n - 1 tours sur tous les arcs
        for u, v, p in arcs:
            dist[v] = min(dist[v], dist[u] + p)
    if any(dist[u] + p < dist[v] for u, v, p in arcs):
        raise ValueError("cycle de poids négatif")
    return dist

def floyd_warshall():                  # toutes les paires de sommets
    d = {(i, j): 0 if i == j else INF for i in sommets for j in sommets}
    for u, v, p in arcs:
        d[u, v] = p
    for k in sommets:                  # on autorise k comme étape intermédiaire
        for i in sommets:
            for j in sommets:
                d[i, j] = min(d[i, j], d[i, k] + d[k, j])
    return d

h = {"A": 14, "B": 14, "C": 12, "D": 10, "E": 12, "F": 0}   # estimations optimistes vers F
print("Dijkstra :", a_etoile("A", "F", dict.fromkeys(sommets, 0)), "| A* :", a_etoile("A", "F", h))
print("Bellman-Ford :", bellman_ford("A"))
print("Floyd-Warshall B vers F :", floyd_warshall()["B", "F"])
PY,
                'explanations' => [
                    ['title' => 'Le graphe', 'explanation' => 'Chaque arc est un triplet (départ, arrivée, durée). Les sommets sont les lettres de la chaîne "ABCDEF". La liste d’adjacence voisins associe à chaque sommet les couples (voisin, poids) de ses arcs sortants. INF représente l’infini, la distance d’un sommet pas encore atteint.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Dijkstra et A*', 'explanation' => 'Le tas contient des couples (priorité, sommet) ; heappop renvoie toujours la plus petite priorité. Pour Dijkstra, la priorité est la distance depuis la source ; pour A*, on y ajoute h, l’estimation de la distance restante, ce qui fait passer en premier les sommets prometteurs. Une entrée dont la priorité ne correspond plus à la distance connue est périmée et ignorée. Quand on sort la cible du tas, sa distance est définitive. Coût : O((n + m) log n).', 'line_start' => 7, 'line_end' => 20],
                    ['title' => 'Bellman-Ford', 'explanation' => 'On relâche tous les arcs, n - 1 fois : un plus court chemin compte au plus n - 1 arcs, il est donc trouvé à la fin. Si un arc peut encore être relâché après ces tours, c’est qu’il existe un cycle de poids négatif, et la notion de plus court chemin n’a plus de sens : on lève une erreur. O(n × m) en temps.', 'line_start' => 22, 'line_end' => 30],
                    ['title' => 'Floyd-Warshall', 'explanation' => 'd[i, j] démarre à 0 sur la diagonale, au poids de l’arc s’il existe, à l’infini sinon. Pour chaque sommet k, on vérifie pour toutes les paires (i, j) si passer par k raccourcit le trajet. L’ordre des boucles est essentiel : k doit être la boucle extérieure. O(n³) en temps, O(n²) en mémoire.', 'line_start' => 32, 'line_end' => 40],
                    ['title' => 'Lancer les calculs', 'explanation' => 'h donne, pour chaque sommet, une estimation optimiste (jamais supérieure à la vraie distance) du trajet restant vers F. dict.fromkeys(sommets, 0) crée une heuristique nulle, ce qui transforme A* en Dijkstra. Bellman-Ford affiche les distances depuis A vers tous les sommets ; Floyd-Warshall renvoie toutes les paires, dont on lit B vers F.', 'line_start' => 42, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'h (heuristique de A*)', 'role' => 'Estimation de la distance restante de chaque sommet à la cible.', 'effect_if_increased' => 'Plus h est proche de la vraie distance, moins A* explore de sommets ; s’il la dépasse, le résultat peut être faux.', 'starting_value' => 'Distance à vol d’oiseau pour un trajet routier, 0 à défaut'],
                    ['name' => 'Poids des arcs', 'role' => 'Coût de chaque lien (durée, distance, prix).', 'effect_if_increased' => 'Un poids négatif interdit Dijkstra et A* ; seul Bellman-Ford (ou Floyd-Warshall sans cycle négatif) reste valable.', 'starting_value' => 'Durées positives en minutes'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.*;

public class PlusCourtsChemins {
    static final int INF = Integer.MAX_VALUE / 2;        // « infini » qui ne déborde pas si on l'additionne
    static final int N = 6;                               // sommets 0 à 5, pour A à F
    static final int[][] ARCS = {{0, 1, 4}, {0, 2, 2}, {1, 2, 5}, {1, 3, 10}, {2, 4, 3}, {4, 3, 4}, {3, 5, 11}};

    static int[] dijkstra(int source) {
        List<List<int[]>> voisins = new ArrayList<>();
        for (int i = 0; i < N; i++) voisins.add(new ArrayList<>());
        for (int[] a : ARCS) voisins.get(a[0]).add(new int[] {a[1], a[2]});
        int[] dist = new int[N];
        Arrays.fill(dist, INF);
        dist[source] = 0;
        PriorityQueue<int[]> tas = new PriorityQueue<>(Comparator.comparingInt(e -> e[0]));
        tas.add(new int[] {0, source});                   // couples (distance, sommet)
        while (!tas.isEmpty()) {
            int[] e = tas.poll();
            int u = e[1];
            if (e[0] > dist[u]) continue;                 // entrée périmée
            for (int[] vp : voisins.get(u)) {
                if (dist[u] + vp[1] < dist[vp[0]]) {      // relâchement
                    dist[vp[0]] = dist[u] + vp[1];
                    tas.add(new int[] {dist[vp[0]], vp[0]});
                }
            }
        }
        return dist;
    }

    static int[][] floydWarshall() {
        int[][] d = new int[N][N];
        for (int i = 0; i < N; i++) { Arrays.fill(d[i], INF); d[i][i] = 0; }
        for (int[] a : ARCS) d[a[0]][a[1]] = a[2];
        for (int k = 0; k < N; k++)
            for (int i = 0; i < N; i++)
                for (int j = 0; j < N; j++) d[i][j] = Math.min(d[i][j], d[i][k] + d[k][j]);
        return d;
    }

    public static void main(String[] args) {
        System.out.println("Dijkstra depuis A : " + Arrays.toString(dijkstra(0)));
        System.out.println("Floyd-Warshall B vers F : " + floydWarshall()[1][5]);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Constantes du graphe', 'explanation' => 'Les sommets A à F sont numérotés de 0 à 5, ce qui permet d’utiliser des tableaux. ARCS contient les triplets (départ, arrivée, poids). INF vaut la moitié du plus grand int : on peut lui ajouter un poids sans dépassement de capacité.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Préparer Dijkstra', 'explanation' => 'On construit la liste d’adjacence (une liste de couples {voisin, poids} par sommet), puis le tableau des distances, rempli d’INF sauf la source à 0. La PriorityQueue ordonne les couples {distance, sommet} par distance croissante grâce à Comparator.comparingInt.', 'line_start' => 8, 'line_end' => 16],
                    ['title' => 'Boucle principale de Dijkstra', 'explanation' => 'On retire le sommet le plus proche. Si sa distance dans le tas est plus grande que la distance connue, l’entrée est périmée et on passe. Sinon, on relâche chacun de ses arcs : si le passage par u améliore la distance du voisin, on la met à jour et on ajoute le voisin au tas. O((n + m) log n) en temps.', 'line_start' => 17, 'line_end' => 29],
                    ['title' => 'Floyd-Warshall', 'explanation' => 'La matrice d est initialisée à INF, avec 0 sur la diagonale et le poids de chaque arc. Les trois boucles imbriquées essaient chaque sommet k comme étape intermédiaire pour chaque paire (i, j). O(n³). Bellman-Ford, qui relâche tous les arcs n - 1 fois, se traduit de la même façon (voir la variante Python).', 'line_start' => 31, 'line_end' => 39],
                    ['title' => 'Programme principal', 'explanation' => 'On affiche les distances depuis A (sommet 0) vers tous les sommets, puis la distance de B (1) à F (5) lue dans la matrice de Floyd-Warshall.', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'INF', 'role' => 'Valeur qui représente une distance infinie.', 'effect_if_increased' => 'Integer.MAX_VALUE déborderait dès la première addition ; MAX_VALUE / 2 laisse une marge suffisante.', 'starting_value' => 'Integer.MAX_VALUE / 2'],
                    ['name' => 'source', 'role' => 'Sommet de départ de Dijkstra.', 'effect_if_increased' => 'Une autre source donne un autre tableau de distances ; Floyd-Warshall, lui, les donne toutes d’un coup.', 'starting_value' => '0 (sommet A)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'arbres-couvrants-flots',
        'title' => 'Arbres couvrants et flots : Kruskal, Prim, flot maximal',
        'level' => 'avance',
        'summary' => 'Relier tous les sommets d’un graphe au moindre coût avec Kruskal ou Prim, et calculer le débit maximal d’un réseau avec l’algorithme d’Edmonds-Karp.',
        'principle' => 'Un arbre couvrant de poids minimal relie tous les sommets d’un graphe non orienté pondéré, sans cycle, avec un coût total le plus faible possible : c’est le réseau le moins cher qui connecte toutes les villes. L’algorithme de Kruskal trie les arêtes par coût croissant et garde chacune si elle ne crée pas de cycle ; une structure union-find (unir et trouver) indique en temps quasi constant si deux sommets sont déjà reliés. Coût : O(m log m), dominé par le tri. L’algorithme de Prim fait grandir un seul arbre à partir d’un sommet, en ajoutant toujours la liaison la moins chère qui le relie à un nouveau sommet, grâce à un tas : O(m log n). Le problème du flot maximal est différent : dans un réseau orienté où chaque arc a une capacité (des tuyaux, des routes), on cherche le plus grand débit qui peut aller d’une source s à un puits t. La méthode de Ford-Fulkerson cherche un chemin de s à t qui a encore de la capacité libre (chemin augmentant), y fait passer le plus possible, et recommence ; quand ces chemins sont trouvés par un parcours en largeur, c’est l’algorithme d’Edmonds-Karp, en O(n m²). Le théorème flot maximal et coupe minimale dit que ce débit maximal est égal à la capacité de la plus petite coupure qui sépare s de t.',
        'when_to_use' => [
            'Concevoir un réseau au moindre coût : câblage, canalisations, routes entre des sites.',
            'Regrouper des points : supprimer les k - 1 arêtes les plus longues d’un arbre couvrant minimal donne k groupes (proche de la classification ascendante hiérarchique à lien simple).',
            'Mesurer la capacité d’un réseau logistique ou informatique, trouver son goulot d’étranglement, ou résoudre un problème d’affectation (chaque employé à une tâche) ramené à un flot.',
        ],
        'when_to_avoid' => [
            'Le graphe est orienté et vous cherchez un arbre couvrant : Kruskal et Prim ne s’appliquent pas, il faut l’algorithme d’Edmonds (arborescence minimale).',
            'Vous voulez le plus court chemin entre deux sommets : l’arbre couvrant minimal ne le garantit pas ; utilisez Dijkstra.',
            'Le problème a des coûts par unité de flot en plus des capacités : il s’agit d’un flot de coût minimal, à traiter avec un solveur dédié (NetworkX min_cost_flow, PuLP).',
        ],
        'result_reading' => 'Ce que vous devez obtenir sur ce graphe de 5 villes et 7 liaisons : Kruskal garde A-B (1), B-C (2), B-D (4) et C-E (6), et rejette A-C, C-D et D-E, qui fermeraient un cycle. Le coût total vaut 13. Prim, dans NetworkX comme en Java, doit retrouver le même coût total de 13 (affiché 13.0 par NetworkX, qui calcule en nombres décimaux) ; quand plusieurs arbres ont le même coût, Kruskal et Prim peuvent choisir des arêtes différentes, mais ce n’est pas le cas ici. Le flot maximal de s à t vaut 17 : les deux arcs qui arrivent en t (7 et 10) sont saturés. Le seul flot qui atteint 17 fait passer 2 de a vers b et 7 de a vers t, c’est ce qu’affiche le dictionnaire du flot sortant de a (2 vers b, 7 vers t). La coupe minimale a une capacité de 17, égale au flot maximal, comme l’annonce le théorème. La ligne Java affiche « Prim, coût total : 13 | flot maximal : 17 ».',
        'report_sentence' => null,
        'common_errors' => [
            'Appliquer Kruskal ou Prim à un graphe non connexe en attendant un arbre : on obtient une forêt (un arbre par composante).',
            'Oublier les arcs retour dans le graphe résiduel du flot : l’algorithme ne peut plus corriger un mauvais choix et renvoie un flot trop petit.',
            'Coder union-find sans compression de chemin ni union équilibrée : les arbres deviennent de longues chaînes et chaque recherche coûte O(n).',
            'Confondre arbre couvrant minimal et plus courts chemins : dans l’arbre, le chemin entre deux sommets n’est pas forcément le plus court du graphe.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-graphes', 'domaine-algorithmique', 'domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-python', 'outil-networkx', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-networkx',
                'language' => 'python',
                'libraries' => ['networkx'],
                'target_versions' => ['Python 3.12', 'NetworkX 3.4'],
                'executed' => false,
                'code' => <<<'PY'
import networkx as nx

villes = ["A", "B", "C", "D", "E"]
liaisons = [(1, "A", "B"), (3, "A", "C"), (2, "B", "C"), (4, "B", "D"),
            (5, "C", "D"), (6, "C", "E"), (7, "D", "E")]   # (coût, ville, ville)

def kruskal(sommets, aretes):
    parent = {s: s for s in sommets}       # union-find : chaque sommet forme d'abord son groupe
    def racine(s):                         # représentant du groupe de s
        while parent[s] != s:
            parent[s] = parent[parent[s]]  # compression de chemin : raccourcit les liens
            s = parent[s]
        return s
    arbre = []
    for cout, u, v in sorted(aretes):      # de la liaison la moins chère à la plus chère
        ru, rv = racine(u), racine(v)
        if ru != rv:                       # u et v pas encore reliés : pas de cycle
            parent[ru] = rv                # on fusionne les deux groupes
            arbre.append((u, v, cout))
    return arbre

arbre = kruskal(villes, liaisons)
print("Kruskal :", arbre, "| coût total :", sum(c for _, _, c in arbre))

G = nx.Graph()
G.add_weighted_edges_from((u, v, c) for c, u, v in liaisons)
T = nx.minimum_spanning_tree(G, algorithm="prim")
print("Prim (NetworkX) :", sorted(T.edges()), "| coût total :", T.size(weight="weight"))

reseau = nx.DiGraph()                      # tuyaux orientés, capacité en litres par seconde
reseau.add_edge("s", "a", capacity=10)
reseau.add_edge("s", "b", capacity=8)
reseau.add_edge("a", "b", capacity=2)
reseau.add_edge("a", "t", capacity=7)
reseau.add_edge("b", "t", capacity=10)
valeur, flot = nx.maximum_flow(reseau, "s", "t")
print("Flot maximal :", valeur, "| flot sortant de a :", flot["a"])
print("Capacité de la coupe minimale :", nx.minimum_cut_value(reseau, "s", "t"))
PY,
                'explanations' => [
                    ['title' => 'Les données', 'explanation' => 'Cinq villes et sept liaisons possibles, chacune décrite par un triplet (coût, ville, ville). Mettre le coût en premier permet de trier directement les liaisons par coût avec sorted.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Kruskal avec union-find', 'explanation' => 'parent range chaque sommet dans un groupe ; racine remonte les liens jusqu’au représentant du groupe, en raccourcissant le chemin au passage (compression). On parcourt les liaisons de la moins chère à la plus chère : si les deux extrémités ont des représentants différents, elles ne sont pas encore reliées, on garde la liaison et on fusionne les deux groupes. Sinon, la liaison créerait un cycle et on l’ignore. O(m log m) pour le tri.', 'line_start' => 7, 'line_end' => 20],
                    ['title' => 'Résultat de Kruskal', 'explanation' => 'On affiche les liaisons retenues et la somme de leurs coûts. Un arbre couvrant de n sommets a toujours n - 1 arêtes, ici 4.', 'line_start' => 22, 'line_end' => 23],
                    ['title' => 'Prim avec NetworkX', 'explanation' => 'add_weighted_edges_from ajoute les arêtes avec un attribut weight. minimum_spanning_tree renvoie l’arbre couvrant minimal ; algorithm="prim" choisit Prim (Kruskal est la valeur par défaut). size(weight="weight") additionne les poids des arêtes de l’arbre.', 'line_start' => 25, 'line_end' => 28],
                    ['title' => 'Flot maximal et coupe minimale', 'explanation' => 'Le réseau est un graphe orienté (DiGraph) dont chaque arc porte un attribut capacity. maximum_flow renvoie la valeur du flot maximal et, pour chaque sommet, le flot envoyé vers chacun de ses voisins. minimum_cut_value renvoie la capacité de la coupe minimale, qui doit être égale au flot maximal.', 'line_start' => 30, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'algorithm (minimum_spanning_tree)', 'role' => 'Algorithme utilisé : "kruskal", "prim" ou "boruvka".', 'effect_if_increased' => 'Le coût total est le même ; seules la vitesse et, en cas d’égalité de coûts, les arêtes choisies peuvent changer.', 'starting_value' => '"kruskal" (valeur par défaut)'],
                    ['name' => 'capacity', 'role' => 'Débit maximal que peut porter un arc.', 'effect_if_increased' => 'Augmenter la capacité d’un arc de la coupe minimale augmente le flot maximal ; augmenter un autre arc ne change rien.', 'starting_value' => 'Capacités réelles du réseau'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.*;
public class ArbresEtFlots {
    static int prim(int[][] cout) {                    // Prim ; cout[i][j] = 0 : pas de liaison
        int n = cout.length, total = 0;
        boolean[] dansArbre = new boolean[n];
        PriorityQueue<int[]> tas = new PriorityQueue<>(Comparator.comparingInt(e -> e[0]));
        tas.add(new int[] {0, 0});                     // (coût pour rejoindre l'arbre, sommet)
        while (!tas.isEmpty()) {
            int[] e = tas.poll();
            if (dansArbre[e[1]]) continue;             // déjà relié par une liaison moins chère
            dansArbre[e[1]] = true;                    // on ajoute le sommet à l'arbre
            total += e[0];
            for (int v = 0; v < n; v++)
                if (cout[e[1]][v] > 0 && !dansArbre[v]) tas.add(new int[] {cout[e[1]][v], v});
        }
        return total;
    }
    static int flotMaximal(int[][] residuel, int s, int t) {   // Edmonds-Karp (modifie la matrice)
        int n = residuel.length, flot = 0;
        while (true) {
            int[] parent = new int[n];                 // parcours en largeur depuis s
            Arrays.fill(parent, -1);                   // -1 : sommet pas encore atteint
            parent[s] = s;
            Deque<Integer> file = new ArrayDeque<>(List.of(s));
            while (!file.isEmpty() && parent[t] == -1) {
                int u = file.poll();
                for (int v = 0; v < n; v++)
                    if (parent[v] == -1 && residuel[u][v] > 0) { parent[v] = u; file.offer(v); }
            }
            if (parent[t] == -1) return flot;          // plus de chemin augmentant : terminé
            int goulot = Integer.MAX_VALUE;
            for (int v = t; v != s; v = parent[v]) goulot = Math.min(goulot, residuel[parent[v]][v]);
            for (int v = t; v != s; v = parent[v]) {
                residuel[parent[v]][v] -= goulot;      // capacité consommée
                residuel[v][parent[v]] += goulot;      // arc retour : permet d'annuler ce choix
            }
            flot += goulot;
        }
    }
    public static void main(String[] args) {
        int[][] cout = {{0, 1, 3, 0, 0}, {1, 0, 2, 4, 0}, {3, 2, 0, 5, 6}, {0, 4, 5, 0, 7}, {0, 0, 6, 7, 0}};
        int[][] capacite = {{0, 10, 8, 0}, {0, 0, 2, 7}, {0, 0, 0, 10}, {0, 0, 0, 0}};   // s, a, b, t
        System.out.println("Prim, coût total : " + prim(cout) + " | flot maximal : " + flotMaximal(capacite, 0, 3));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Prim avec une file de priorité', 'explanation' => 'Le graphe est une matrice de coûts, 0 signifiant « pas de liaison ». Le tas contient des couples {coût pour rejoindre l’arbre, sommet}. On sort toujours le moins cher ; s’il est déjà dans l’arbre, on l’ignore ; sinon on l’y ajoute, on compte son coût et on place dans le tas toutes ses liaisons vers les sommets hors de l’arbre. O(m log n) en temps. Kruskal, qui trie les arêtes et utilise union-find, est détaillé dans la variante Python.', 'line_start' => 1, 'line_end' => 17],
                    ['title' => 'Chercher un chemin augmentant', 'explanation' => 'La matrice residuel contient les capacités encore disponibles ; elle est modifiée sur place. Un parcours en largeur depuis s ne suit que les arcs de capacité restante positive et note pour chaque sommet atteint son prédécesseur dans parent (-1 tant qu’il n’est pas atteint). S’il n’atteint pas t, aucun chemin augmentant n’existe : le flot courant est maximal.', 'line_start' => 18, 'line_end' => 30],
                    ['title' => 'Augmenter le flot', 'explanation' => 'En remontant parent de t jusqu’à s, on trouve le goulot, la plus petite capacité restante du chemin. On fait passer ce débit : la capacité de chaque arc du chemin diminue d’autant, et celle de l’arc retour augmente, ce qui permettra plus tard d’annuler une partie de ce choix. Edmonds-Karp coûte O(n m²).', 'line_start' => 31, 'line_end' => 39],
                    ['title' => 'Programme principal', 'explanation' => 'cout est la matrice symétrique des 5 villes (A à E) ; capacite décrit le réseau orienté s, a, b, t. On affiche le coût de l’arbre couvrant minimal et le flot maximal de s (0) vers t (3).', 'line_start' => 40, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 's, t', 'role' => 'Source et puits du réseau.', 'effect_if_increased' => 'Changer de source ou de puits change la valeur du flot maximal et la coupe qui limite le débit.', 'starting_value' => '0 et 3'],
                    ['name' => 'Matrice ou listes', 'role' => 'Représentation du graphe.', 'effect_if_increased' => 'Une matrice est simple mais coûte O(n²) en mémoire ; pour un grand graphe peu dense, des listes d’adjacence sont préférables.', 'starting_value' => 'Matrice pour un petit exemple'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'algorithmes-gloutons',
        'title' => 'Algorithmes gloutons : rendu de monnaie, ordonnancement, limites',
        'level' => 'intermediaire',
        'summary' => 'Construire une solution pas à pas en faisant à chaque étape le meilleur choix immédiat, savoir quand cette stratégie est optimale et reconnaître les cas où elle échoue.',
        'principle' => 'Un algorithme glouton (greedy) construit sa solution étape par étape, en faisant à chaque fois le choix qui semble le meilleur sur le moment, sans jamais revenir en arrière. Il est simple et rapide, souvent en O(n log n) à cause d’un tri initial. Mais il n’est exact que si le problème a une structure particulière : un choix localement optimal doit toujours pouvoir faire partie d’une solution globalement optimale. Pour rendre la monnaie avec les pièces en euros, prendre toujours la plus grosse pièce possible donne le nombre minimal de pièces ; avec un système de pièces 4, 3, 1, la même stratégie rend 6 en trois pièces (4 + 1 + 1) alors que deux suffisent (3 + 3). Pour choisir le plus grand nombre de réunions sans chevauchement dans une salle, prendre toujours la réunion qui se termine le plus tôt est prouvé optimal, alors que prendre la plus courte ou celle qui commence le plus tôt ne l’est pas. Kruskal, Prim et Dijkstra sont aussi des algorithmes gloutons dont on a démontré l’exactitude.',
        'when_to_use' => [
            'Le problème a une propriété démontrée de choix glouton : rendu de monnaie dans un système canonique (euro, dollar), sélection d’activités, arbre couvrant minimal, codage de Huffman.',
            'Vous avez besoin d’une solution rapide et raisonnable sur un problème difficile (tournées, affectations) : le glouton fournit une bonne solution de départ, à améliorer ensuite.',
            'Les données sont volumineuses et une solution exacte serait trop lente.',
        ],
        'when_to_avoid' => [
            'Vous avez besoin d’une solution optimale garantie et rien ne prouve que le glouton l’est : testez-le contre une solution exacte (programmation dynamique) sur de petits cas.',
            'Le sac à dos avec objets indivisibles : prendre les objets par meilleur rapport valeur sur poids peut être loin de l’optimum.',
            'Les choix interagissent fortement entre eux (un choix bloque plusieurs options futures) : la programmation dynamique ou le retour sur trace conviennent mieux.',
        ],
        'result_reading' => 'Ce que vous devez obtenir : pour 289 centimes en euros, le glouton rend [200, 50, 20, 10, 5, 2, 2], soit 7 pièces, ce qui est optimal pour ce système. Pour 6 avec les pièces 4, 3, 1, il rend [4, 1, 1], trois pièces, alors que le calcul exact par programmation dynamique indique 2 pièces au minimum (3 + 3) : c’est un cas où le glouton échoue. Pour les onze créneaux, la sélection par heure de fin retient 4 réunions : (1, 4), (5, 7), (8, 11) et (12, 16) ; aucune autre combinaison ne peut en placer 5. Java affiche les mêmes listes, entre crochets.',
        'report_sentence' => null,
        'common_errors' => [
            'Supposer qu’un glouton est optimal parce qu’il marche sur quelques exemples : sans preuve, comparez-le à une solution exacte sur de petits cas.',
            'Trier selon le mauvais critère : pour l’ordonnancement, trier par heure de début ou par durée donne de mauvais résultats ; c’est l’heure de fin qui compte.',
            'Oublier que le rendu glouton suppose les pièces triées de la plus grande à la plus petite.',
            'Utiliser des montants décimaux (2.89 euros) : les erreurs d’arrondi des nombres à virgule faussent les soustractions. Travaillez en centimes entiers.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => [],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
def rendu_glouton(montant, pieces):
    """Prend toujours la plus grosse pièce possible. pieces : valeurs triées décroissantes."""
    rendu = []
    for p in pieces:
        while montant >= p:
            montant -= p
            rendu.append(p)
    return rendu

def rendu_optimal(montant, pieces):
    """Programmation dynamique : nombre minimal de pièces, pour vérifier le glouton."""
    minimum = [0] + [float("inf")] * montant
    for m in range(1, montant + 1):
        for p in pieces:
            if p <= m:
                minimum[m] = min(minimum[m], minimum[m - p] + 1)
    return minimum[montant]

def planning(creneaux):
    """Choisit le plus de réunions compatibles : toujours celle qui finit le plus tôt."""
    choisis, fin_derniere = [], float("-inf")
    for debut, fin in sorted(creneaux, key=lambda c: c[1]):
        if debut >= fin_derniere:          # compatible avec la dernière réunion gardée
            choisis.append((debut, fin))
            fin_derniere = fin
    return choisis

euros = [200, 100, 50, 20, 10, 5, 2, 1]    # pièces et billets en centimes
print("289 centimes :", rendu_glouton(289, euros))
print("Système 4, 3, 1 pour 6 : glouton", rendu_glouton(6, [4, 3, 1]),
      "contre", rendu_optimal(6, [4, 3, 1]), "pièces au minimum")

creneaux = [(1, 4), (3, 5), (0, 6), (5, 7), (3, 9), (5, 9), (6, 10), (8, 11), (8, 12), (2, 14), (12, 16)]
print("Réunions retenues :", planning(creneaux))
PY,
                'explanations' => [
                    ['title' => 'Rendu de monnaie glouton', 'explanation' => 'Pour chaque pièce, de la plus grande à la plus petite, on la prend tant qu’elle ne dépasse pas le montant restant. Aucun choix n’est remis en cause. Le coût dépend du nombre de pièces rendues et du nombre de valeurs différentes : très rapide.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Rendu optimal pour comparer', 'explanation' => 'minimum[m] est le plus petit nombre de pièces pour rendre m. On le calcule pour m = 1, 2, … jusqu’au montant : pour chaque pièce p utilisable, rendre m peut se faire avec une pièce p plus la meilleure façon de rendre m - p. C’est de la programmation dynamique, en O(montant × nombre de pièces). Elle sert ici de référence pour juger le glouton.', 'line_start' => 10, 'line_end' => 17],
                    ['title' => 'Ordonnancement de réunions', 'explanation' => 'On trie les créneaux (début, fin) par heure de fin, puis on garde chaque créneau qui commence après la fin du dernier gardé. Finir le plus tôt possible laisse le plus de temps libre pour la suite, ce qui rend ce choix optimal. O(n log n) à cause du tri.', 'line_start' => 19, 'line_end' => 26],
                    ['title' => 'Rendu de monnaie : un succès et un échec', 'explanation' => 'Les montants sont en centimes entiers pour éviter les erreurs d’arrondi. Avec les euros, le glouton est optimal ; avec le système 4, 3, 1, on compare sa réponse au minimum exact.', 'line_start' => 28, 'line_end' => 31],
                    ['title' => 'Planifier les réunions', 'explanation' => 'Onze demandes de créneaux, en heures, pour une seule salle. La fonction renvoie les réunions retenues, dans l’ordre chronologique.', 'line_start' => 33, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'pieces', 'role' => 'Valeurs des pièces disponibles, triées par ordre décroissant.', 'effect_if_increased' => 'Avec un système non canonique (4, 3, 1), le glouton peut rendre plus de pièces que nécessaire.', 'starting_value' => '[200, 100, 50, 20, 10, 5, 2, 1] en centimes'],
                    ['name' => 'Critère de tri (key)', 'role' => 'Ordre dans lequel le glouton examine les créneaux.', 'effect_if_increased' => 'Trier par durée ou par heure de début rend l’algorithme sous-optimal.', 'starting_value' => 'lambda c: c[1] (heure de fin)'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.*;

public class Gloutons {
    // Prend toujours la plus grosse pièce possible (pieces triées par ordre décroissant).
    static List<Integer> renduGlouton(int montant, int[] pieces) {
        List<Integer> rendu = new ArrayList<>();
        for (int p : pieces) {
            while (montant >= p) { montant -= p; rendu.add(p); }   // tant que la pièce p rentre
        }
        return rendu;
    }
    // Programmation dynamique : nombre minimal de pièces, pour vérifier le glouton.
    static int renduOptimal(int montant, int[] pieces) {
        int[] minimum = new int[montant + 1];
        Arrays.fill(minimum, Integer.MAX_VALUE);
        minimum[0] = 0;
        for (int m = 1; m <= montant; m++)
            for (int p : pieces)
                if (p <= m && minimum[m - p] != Integer.MAX_VALUE)
                    minimum[m] = Math.min(minimum[m], minimum[m - p] + 1);
        return minimum[montant];
    }
    // Choisit le plus de réunions compatibles : toujours celle qui finit le plus tôt.
    static List<String> planning(int[][] creneaux) {
        int[][] tries = creneaux.clone();
        Arrays.sort(tries, Comparator.comparingInt(c -> c[1]));   // tri par heure de fin
        List<String> choisis = new ArrayList<>();
        int finDerniere = Integer.MIN_VALUE;
        for (int[] c : tries) {
            if (c[0] >= finDerniere) {                // compatible avec la dernière gardée
                choisis.add("(" + c[0] + ", " + c[1] + ")");
                finDerniere = c[1];
            }
        }
        return choisis;
    }

    public static void main(String[] args) {
        System.out.println("289 centimes : " + renduGlouton(289, new int[] {200, 100, 50, 20, 10, 5, 2, 1}));
        int[] systeme = {4, 3, 1};
        System.out.println("Pour 6 : glouton " + renduGlouton(6, systeme) + " contre " + renduOptimal(6, systeme) + " pièces au minimum");
        int[][] creneaux = {{1, 4}, {3, 5}, {0, 6}, {5, 7}, {3, 9}, {5, 9}, {6, 10}, {8, 11}, {8, 12}, {2, 14}, {12, 16}};
        System.out.println("Réunions retenues : " + planning(creneaux));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Rendu de monnaie glouton', 'explanation' => 'Pour chaque pièce du tableau, rangé de la plus grande à la plus petite, la boucle while la retire du montant tant qu’elle rentre et l’ajoute à la liste rendue.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Rendu optimal par programmation dynamique', 'explanation' => 'minimum[m] contient le plus petit nombre de pièces pour rendre m, Integer.MAX_VALUE signifiant « impossible ». On teste chaque pièce p : rendre m - p puis ajouter p. Le test minimum[m - p] != Integer.MAX_VALUE évite d’ajouter 1 à MAX_VALUE, ce qui déborderait.', 'line_start' => 12, 'line_end' => 22],
                    ['title' => 'Ordonnancement par heure de fin', 'explanation' => 'clone copie le tableau des créneaux pour ne pas modifier l’original ; Arrays.sort le trie par heure de fin (c[1]). On garde un créneau s’il commence après la fin du dernier retenu, puis on met à jour finDerniere. O(n log n).', 'line_start' => 23, 'line_end' => 36],
                    ['title' => 'Programme principal', 'explanation' => 'On rend 289 centimes en euros, on compare glouton et optimum pour 6 avec le système 4, 3, 1, puis on planifie les onze créneaux.', 'line_start' => 38, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'pieces', 'role' => 'Système de pièces, trié par ordre décroissant.', 'effect_if_increased' => 'Un système non canonique fait échouer le glouton.', 'starting_value' => '{200, 100, 50, 20, 10, 5, 2, 1}'],
                    ['name' => 'Comparator.comparingInt(c -> c[1])', 'role' => 'Critère de tri des créneaux.', 'effect_if_increased' => 'c -> c[0] (heure de début) donnerait une planification moins remplie.', 'starting_value' => 'Heure de fin'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'programmation-dynamique',
        'title' => 'Programmation dynamique : sac à dos, plus longue sous-séquence commune, distance d’édition',
        'level' => 'avance',
        'summary' => 'Résoudre un problème en combinant les solutions de sous-problèmes qui se recoupent, rangées dans un tableau : sac à dos, plus longue sous-séquence commune, distance d’édition.',
        'principle' => 'La programmation dynamique s’applique quand un problème se décompose en sous-problèmes qui se recoupent (les mêmes sont rencontrés plusieurs fois) et quand la solution optimale se construit à partir des solutions optimales des sous-problèmes. Au lieu de les recalculer, on les résout une fois et on range leurs résultats dans un tableau, en allant des plus petits aux plus grands. La méthode tient en trois questions : que représente une case du tableau, quelle formule relie une case aux précédentes (la récurrence), et quels sont les cas de départ. Pour le sac à dos 0/1, meilleur[c] est la plus grande valeur que l’on peut emporter avec une capacité c. Pour la plus longue sous-séquence commune (PLSC, LCS en anglais) de deux textes, L[i][j] est sa longueur pour les i premiers caractères de l’un et les j premiers de l’autre. Pour la distance d’édition (distance de Levenshtein), D[i][j] est le nombre minimal d’insertions, de suppressions et de substitutions pour passer d’un début de mot à l’autre. Ces deux derniers algorithmes coûtent O(n × m) en temps et en mémoire pour des textes de longueurs n et m.',
        'when_to_use' => [
            'Un problème d’optimisation où l’on peut définir la réponse à partir de réponses à des versions plus petites : budget à répartir, découpage, ordonnancement avec contraintes.',
            'Comparer des séquences : textes (correction orthographique, détection de doublons approchés), séquences d’ADN, comparaison de fichiers (diff).',
            'Remplacer une récursion qui recalcule les mêmes valeurs (mémoïsation ou tableau rempli de bas en haut).',
        ],
        'when_to_avoid' => [
            'Les sous-problèmes ne se recoupent pas : diviser pour régner suffit et coûte moins de mémoire.',
            'Le tableau devient gigantesque : sac à dos avec une capacité de plusieurs milliards, distance d’édition entre deux textes de plusieurs millions de caractères.',
            'Un algorithme glouton prouvé optimal existe pour le problème : il est plus simple et plus rapide.',
        ],
        'result_reading' => 'Ce que vous devez obtenir : pour le sac de 7 kg, la meilleure valeur est 9, en prenant les objets de 3 kg (4 euros) et de 4 kg (5 euros) ; l’objet le plus rentable au kilo (5 kg pour 7 euros) ne laisse que 2 kg, soit au mieux 8 euros avec l’objet de 1 kg. La plus longue sous-séquence commune à ABCBDAB et BDCABA a une longueur de 4 ; la remontée du tableau en Python donne BCBA (d’autres sous-séquences de longueur 4 existent, comme BDAB, la règle de départage décide laquelle est rendue). La distance d’édition vaut 4 entre chien et niche, et 3 entre algorithme et logarithme. Java affiche les mêmes valeurs : 9, 4, puis 4 et 3.',
        'report_sentence' => null,
        'common_errors' => [
            'Parcourir les capacités dans l’ordre croissant dans le sac à dos 0/1 à une dimension : un même objet peut alors être pris plusieurs fois (c’est le sac à dos non borné).',
            'Se tromper d’un cran entre les indices du tableau (de 0 à n) et ceux des chaînes (de 0 à n - 1) : d’où les a[i - 1] et b[j - 1].',
            'Oublier d’initialiser la première ligne et la première colonne de la distance d’édition (i suppressions, j insertions).',
            'Construire en Python une matrice avec [[0] * m] * n : toutes les lignes sont alors le même objet, et modifier l’une modifie les autres.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => [],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
def sac_a_dos(objets, capacite):
    """Sac à dos 0/1 : meilleur[c] = valeur maximale avec une capacité c."""
    meilleur = [0] * (capacite + 1)
    for poids, valeur in objets:
        for c in range(capacite, poids - 1, -1):   # à rebours : chaque objet pris une fois au plus
            meilleur[c] = max(meilleur[c], meilleur[c - poids] + valeur)
    return meilleur[capacite]

def plus_longue_sous_sequence(a, b):
    """L[i][j] = longueur de la plus longue sous-séquence commune à a[:i] et b[:j]."""
    L = [[0] * (len(b) + 1) for _ in range(len(a) + 1)]
    for i in range(1, len(a) + 1):
        for j in range(1, len(b) + 1):
            if a[i - 1] == b[j - 1]:
                L[i][j] = L[i - 1][j - 1] + 1
            else:
                L[i][j] = max(L[i - 1][j], L[i][j - 1])
    commune, i, j = "", len(a), len(b)          # on remonte le tableau pour retrouver les lettres
    while i > 0 and j > 0:
        if a[i - 1] == b[j - 1]:
            commune, i, j = a[i - 1] + commune, i - 1, j - 1
        elif L[i - 1][j] >= L[i][j - 1]:
            i -= 1
        else:
            j -= 1
    return L[len(a)][len(b)], commune

def distance_edition(a, b):
    """D[i][j] = nombre minimal d'insertions, suppressions et substitutions."""
    D = [[i + j if i * j == 0 else 0 for j in range(len(b) + 1)] for i in range(len(a) + 1)]
    for i in range(1, len(a) + 1):
        for j in range(1, len(b) + 1):
            cout = 0 if a[i - 1] == b[j - 1] else 1
            D[i][j] = min(D[i - 1][j] + 1,          # suppression
                          D[i][j - 1] + 1,          # insertion
                          D[i - 1][j - 1] + cout)   # substitution (ou rien si lettres égales)
    return D[len(a)][len(b)]

objets = [(1, 1), (3, 4), (4, 5), (5, 7)]          # (poids en kg, valeur en euros)
print("Sac à dos, capacité 7 kg :", sac_a_dos(objets, 7))
print("Sous-séquence commune :", plus_longue_sous_sequence("ABCBDAB", "BDCABA"))
print("Distance d'édition :", distance_edition("chien", "niche"), distance_edition("algorithme", "logarithme"))
PY,
                'explanations' => [
                    ['title' => 'Sac à dos 0/1', 'explanation' => 'meilleur[c] démarre à 0 pour toutes les capacités. Pour chaque objet, on met à jour les capacités de la plus grande à la plus petite : soit on ne prend pas l’objet (meilleur[c] inchangé), soit on le prend et on ajoute sa valeur à la meilleure valeur pour la capacité restante. Le parcours à rebours garantit que chaque objet n’est compté qu’une fois. O(n × capacité) en temps, O(capacité) en mémoire.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Plus longue sous-séquence commune : le tableau', 'explanation' => 'L a une ligne et une colonne de plus que les chaînes, remplies de 0 (une chaîne vide n’a rien en commun). Si les caractères a[i - 1] et b[j - 1] sont égaux, ils prolongent la meilleure sous-séquence des préfixes plus courts : L[i - 1][j - 1] + 1. Sinon, on garde la meilleure des deux options obtenues en retirant un caractère d’un côté. O(n × m).', 'line_start' => 9, 'line_end' => 17],
                    ['title' => 'Retrouver la sous-séquence', 'explanation' => 'On part de la dernière case et on remonte : quand les caractères sont égaux, ce caractère fait partie de la sous-séquence et on recule en diagonale ; sinon on recule vers la case voisine qui porte la plus grande valeur. La fonction renvoie la longueur et le texte trouvé.', 'line_start' => 18, 'line_end' => 26],
                    ['title' => 'Distance d’édition', 'explanation' => 'La première ligne et la première colonne valent i + j : passer d’un mot vide à un mot de j lettres demande j insertions. Chaque autre case prend le minimum de trois options : supprimer une lettre, en insérer une, ou substituer (coût 0 si les lettres sont déjà égales). O(n × m) en temps et en mémoire.', 'line_start' => 28, 'line_end' => 37],
                    ['title' => 'Exemples', 'explanation' => 'Quatre objets (poids en kg, valeur en euros) et un sac de 7 kg ; deux chaînes classiques pour la sous-séquence commune ; deux paires de mots pour la distance d’édition.', 'line_start' => 39, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'capacite', 'role' => 'Poids maximal du sac.', 'effect_if_increased' => 'Le tableau et le temps de calcul grandissent proportionnellement à la capacité.', 'starting_value' => '7'],
                    ['name' => 'Coûts des opérations d’édition', 'role' => 'Prix d’une insertion, d’une suppression et d’une substitution (tous 1 ici).', 'effect_if_increased' => 'Une substitution plus chère (2) favorise les insertions et suppressions ; on peut pondérer selon les fautes de frappe courantes.', 'starting_value' => '1 pour chaque opération (Levenshtein)'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => [],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
public class ProgrammationDynamique {

    // Sac à dos 0/1 : meilleur[c] = valeur maximale avec une capacité c.
    static int sacADos(int[] poids, int[] valeurs, int capacite) {
        int[] meilleur = new int[capacite + 1];
        for (int k = 0; k < poids.length; k++)
            for (int c = capacite; c >= poids[k]; c--)      // à rebours : objet pris une fois au plus
                meilleur[c] = Math.max(meilleur[c], meilleur[c - poids[k]] + valeurs[k]);
        return meilleur[capacite];
    }

    // L[i][j] = longueur de la plus longue sous-séquence commune aux i premiers et j premiers caractères.
    static int sousSequence(String a, String b) {
        int[][] L = new int[a.length() + 1][b.length() + 1];
        for (int i = 1; i <= a.length(); i++)
            for (int j = 1; j <= b.length(); j++)
                L[i][j] = (a.charAt(i - 1) == b.charAt(j - 1))
                        ? L[i - 1][j - 1] + 1
                        : Math.max(L[i - 1][j], L[i][j - 1]);
        return L[a.length()][b.length()];
    }

    // D[i][j] = nombre minimal d'opérations pour passer des i premiers caractères de a aux j premiers de b.
    static int distanceEdition(String a, String b) {
        int[][] D = new int[a.length() + 1][b.length() + 1];
        for (int i = 0; i <= a.length(); i++) D[i][0] = i;   // i suppressions
        for (int j = 0; j <= b.length(); j++) D[0][j] = j;   // j insertions
        for (int i = 1; i <= a.length(); i++)
            for (int j = 1; j <= b.length(); j++) {
                int cout = (a.charAt(i - 1) == b.charAt(j - 1)) ? 0 : 1;
                D[i][j] = Math.min(Math.min(D[i - 1][j] + 1, D[i][j - 1] + 1), D[i - 1][j - 1] + cout);
            }
        return D[a.length()][b.length()];
    }

    public static void main(String[] args) {
        System.out.println("Sac à dos, capacité 7 kg : " + sacADos(new int[] {1, 3, 4, 5}, new int[] {1, 4, 5, 7}, 7));
        System.out.println("Sous-séquence commune : " + sousSequence("ABCBDAB", "BDCABA"));
        System.out.println("Distance d'édition : " + distanceEdition("chien", "niche")
                + " " + distanceEdition("algorithme", "logarithme"));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Sac à dos 0/1', 'explanation' => 'Les poids et les valeurs sont dans deux tableaux de même longueur. Pour chaque objet k, la boucle sur c descend de la capacité au poids de l’objet, afin qu’il ne soit utilisé qu’une fois. Un tableau int est initialisé à 0 automatiquement en Java.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Plus longue sous-séquence commune', 'explanation' => 'Le tableau L, de taille (n + 1) × (m + 1), est rempli ligne par ligne. L’opérateur ternaire choisit entre la diagonale plus 1 (caractères égaux) et le maximum des cases du haut et de gauche. La dernière case contient la longueur cherchée. O(n × m).', 'line_start' => 12, 'line_end' => 21],
                    ['title' => 'Distance d’édition', 'explanation' => 'La première colonne vaut i (i suppressions), la première ligne j (j insertions). Chaque case prend le minimum de la suppression, de l’insertion et de la substitution ; Math.min ne prenant que deux arguments, on l’imbrique. O(n × m) en temps et en mémoire.', 'line_start' => 23, 'line_end' => 34],
                    ['title' => 'Programme principal', 'explanation' => 'Mêmes exemples que dans la variante Python : sac de 7 kg avec quatre objets, sous-séquence commune de ABCBDAB et BDCABA, distances d’édition chien et niche puis algorithme et logarithme.', 'line_start' => 36, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'capacite', 'role' => 'Poids maximal du sac.', 'effect_if_increased' => 'Mémoire et temps croissent avec la capacité ; au-delà de quelques millions, cette approche devient lourde.', 'starting_value' => '7'],
                    ['name' => 'Taille du tableau (n + 1) × (m + 1)', 'role' => 'Mémoire utilisée par la sous-séquence et la distance d’édition.', 'effect_if_increased' => 'Pour de longs textes, ne garder que deux lignes du tableau ramène la mémoire à O(m) si l’on ne veut que la valeur.', 'starting_value' => 'Tableau complet pour de courts textes'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'retour-sur-trace',
        'title' => 'Retour sur trace (backtracking) : N reines, sudoku, combinaisons',
        'level' => 'avance',
        'summary' => 'Explorer toutes les solutions possibles en construisant une solution pas à pas et en revenant en arrière dès qu’un choix mène à une impasse : N reines, sudoku, combinaisons.',
        'principle' => 'Le retour sur trace (backtracking) explore méthodiquement l’arbre de toutes les solutions possibles. La solution est construite pas à pas : à chaque étape, on fait un choix (placer une reine, écrire un chiffre, prendre un nombre), on explore récursivement la suite, puis on annule ce choix pour essayer le suivant. Dès qu’une solution partielle viole une contrainte, on abandonne toute la branche : c’est l’élagage (pruning), qui rend la méthode bien plus rapide qu’une énumération brute. Le problème des N reines consiste à placer N reines sur un échiquier N × N sans que deux d’entre elles se menacent (même ligne, même colonne ou même diagonale) ; il y a 92 solutions pour N = 8. Le sudoku se résout en remplissant les cases vides une à une avec les chiffres autorisés. La recherche des combinaisons d’une liste dont la somme vaut une cible suit le même schéma. Dans le pire cas, le coût reste exponentiel ; l’efficacité dépend entièrement de la qualité de l’élagage.',
        'when_to_use' => [
            'Problèmes de contraintes : emplois du temps, placement, sudoku, coloration de graphe, mots croisés.',
            'Énumérer toutes les solutions d’un problème combinatoire de taille modeste : sous-ensembles, permutations, combinaisons qui respectent une condition.',
            'Trouver une solution exacte quand aucun algorithme plus rapide (glouton, programmation dynamique) ne s’applique.',
        ],
        'when_to_avoid' => [
            'La taille du problème rend l’exploration impossible même avec élagage : préférez une heuristique ou un solveur de contraintes ou d’optimisation (OR-Tools, PuLP).',
            'Les sous-problèmes se recoupent et seule la valeur optimale compte : la programmation dynamique évite de les recalculer.',
            'Une formule ou un algorithme direct existe : compter les combinaisons se fait avec un coefficient binomial, sans les énumérer.',
        ],
        'result_reading' => 'Ce que vous devez obtenir : pour 4 reines, exactement deux solutions, [1, 3, 0, 2] et [2, 0, 3, 1] (la case i de la liste donne la colonne de la reine de la ligne i) ; pour 8 reines, 92 solutions. Le sudoku 4 × 4 proposé a une seule solution : True, puis la grille [[1, 3, 2, 4], [4, 2, 3, 1], [2, 4, 1, 3], [3, 1, 4, 2]], où chaque ligne, chaque colonne et chaque bloc 2 × 2 contient une fois 1, 2, 3 et 4. Les sommes égales à 10 avec 2, 3, 5, 7 et 8, chaque nombre pris au plus une fois, sont (2, 3, 5), (2, 8) et (3, 7), dans cet ordre. Java affiche 92 solutions, true et la même grille, puis [2, 3, 5], [2, 8] et [3, 7]. Si une grille de sudoku n’a pas de solution, la fonction renvoie False et la grille reste inchangée.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier d’annuler le choix après l’exploration (pop, remise à 0, remise à false) : les branches suivantes partent d’un état faux.',
            'Ajouter à la liste des solutions la liste de travail elle-même au lieu d’une copie : toutes les solutions enregistrées finissent identiques (d’où list(colonnes) en Python).',
            'Tester les contraintes seulement quand la solution est complète : sans élagage précoce, le temps explose.',
            'Élaguer avec un test qui suppose des nombres positifs (nombres[k] <= cible) alors que la liste contient des négatifs : des solutions sont perdues.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => [],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
def n_reines(n):
    solutions, colonnes = [], []           # colonnes[i] = colonne de la reine de la ligne i
    def placer(ligne):
        if ligne == n:                     # toutes les reines sont posées : une solution
            solutions.append(list(colonnes))
            return
        for c in range(n):
            if all(c != cj and abs(c - cj) != ligne - j for j, cj in enumerate(colonnes)):
                colonnes.append(c)         # 1. choisir
                placer(ligne + 1)          # 2. explorer la suite
                colonnes.pop()             # 3. revenir sur ses pas (retour sur trace)
    placer(0)
    return solutions

def sudoku(g):                             # grille 4 x 4, blocs 2 x 2, 0 = case vide
    for i in range(4):
        for j in range(4):
            if g[i][j] == 0:
                bloc = [g[2 * (i // 2) + a][2 * (j // 2) + b] for a in range(2) for b in range(2)]
                for v in range(1, 5):
                    if v not in g[i] and v not in [ligne[j] for ligne in g] and v not in bloc:
                        g[i][j] = v
                        if sudoku(g):
                            return True
                        g[i][j] = 0        # impasse plus loin : on efface et on essaie la suite
                return False               # aucune valeur ne convient ici
    return True                            # plus de case vide : grille résolue

def combinaisons(nombres, cible, debut=0, choix=()):
    if cible == 0:
        print("  ", choix)
        return
    for k in range(debut, len(nombres)):
        if nombres[k] <= cible:            # élagage : inutile de continuer si on dépasse
            combinaisons(nombres, cible - nombres[k], k + 1, choix + (nombres[k],))

print("4 reines :", n_reines(4))
print("8 reines :", len(n_reines(8)), "solutions")
grille = [[1, 0, 0, 0], [0, 0, 3, 0], [0, 4, 0, 0], [0, 0, 0, 2]]
print("Sudoku résolu :", sudoku(grille), grille)
print("Sommes égales à 10 :")
combinaisons([2, 3, 5, 7, 8], 10)
PY,
                'explanations' => [
                    ['title' => 'N reines', 'explanation' => 'colonnes contient la colonne de la reine déjà placée sur chaque ligne. placer essaie toutes les colonnes de la ligne courante ; une colonne est acceptée si aucune reine précédente n’est sur la même colonne ni sur la même diagonale (écart de colonnes égal à l’écart de lignes). On choisit, on explore la ligne suivante, puis on retire la reine : c’est le retour sur trace. Quand toutes les lignes sont remplies, on enregistre une copie de la solution.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Sudoku 4 × 4', 'explanation' => 'La fonction cherche la première case vide. Elle y essaie les chiffres 1 à 4 absents de la ligne, de la colonne et du bloc 2 × 2 de la case, puis se rappelle sur la grille complétée. Si l’appel réussit, on remonte True ; sinon on efface la case et on essaie le chiffre suivant. Si aucun chiffre ne convient, on renvoie False pour que l’appel précédent change son choix. S’il n’y a plus de case vide, la grille est résolue.', 'line_start' => 15, 'line_end' => 27],
                    ['title' => 'Combinaisons de somme donnée', 'explanation' => 'choix est un tuple des nombres déjà pris ; debut empêche de reprendre un nombre déjà examiné, ce qui évite les doublons comme (3, 2, 5). Quand la cible tombe à 0, on affiche la combinaison. L’élagage écarte les nombres plus grands que ce qui reste à atteindre. Comme un tuple n’est pas modifié, il n’y a rien à annuler après l’appel.', 'line_start' => 29, 'line_end' => 35],
                    ['title' => 'Exemples', 'explanation' => 'On affiche les solutions à 4 reines, le nombre de solutions à 8 reines, la grille de sudoku résolue (modifiée sur place) et les combinaisons de somme 10.', 'line_start' => 37, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'n', 'role' => 'Taille de l’échiquier et nombre de reines.', 'effect_if_increased' => 'Le nombre de solutions et le temps de calcul explosent : 92 solutions pour 8, plus de 14 millions pour 16.', 'starting_value' => '4 pour suivre à la main, 8 pour le problème classique'],
                    ['name' => 'Élagage', 'role' => 'Test qui abandonne une branche dès qu’elle ne peut plus mener à une solution.', 'effect_if_increased' => 'Un élagage plus fin (contraintes vérifiées tôt, cases les plus contraintes d’abord) réduit fortement l’exploration.', 'starting_value' => 'Vérifier les contraintes à chaque choix'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.*;

public class RetourSurTrace {
    static int n = 8, solutions = 0;                       // N reines sur un échiquier 8 x 8
    static boolean[] colonne = new boolean[n], diag1 = new boolean[2 * n - 1], diag2 = new boolean[2 * n - 1];
    static void placer(int ligne) {                        // N reines
        if (ligne == n) { solutions++; return; }
        for (int c = 0; c < n; c++) {
            if (colonne[c] || diag1[ligne + c] || diag2[ligne - c + n - 1]) continue;
            colonne[c] = diag1[ligne + c] = diag2[ligne - c + n - 1] = true;    // choisir
            placer(ligne + 1);                                                  // explorer
            colonne[c] = diag1[ligne + c] = diag2[ligne - c + n - 1] = false;   // revenir
        }
    }
    static boolean sudoku(int[][] g, int k) {              // case k = 0 à 15, grille 4 x 4
        if (k == 16) return true;
        int i = k / 4, j = k % 4;
        if (g[i][j] != 0) return sudoku(g, k + 1);
        suivante:
        for (int v = 1; v <= 4; v++) {
            for (int x = 0; x < 4; x++)                    // ligne, colonne et bloc 2 x 2
                if (g[i][x] == v || g[x][j] == v || g[2 * (i / 2) + x / 2][2 * (j / 2) + x % 2] == v) continue suivante;
            g[i][j] = v;
            if (sudoku(g, k + 1)) return true;
            g[i][j] = 0;                                   // impasse : on efface
        }
        return false;
    }
    static void combinaisons(int[] nombres, int cible, int debut, List<Integer> choix) {
        if (cible == 0) { System.out.println("  " + choix); return; }
        for (int k = debut; k < nombres.length; k++) {
            if (nombres[k] > cible) continue;              // élagage
            choix.add(nombres[k]);
            combinaisons(nombres, cible - nombres[k], k + 1, choix);
            choix.remove(choix.size() - 1);                // retour sur trace
        }
    }
    public static void main(String[] args) {
        placer(0);
        System.out.println("8 reines : " + solutions + " solutions");
        int[][] grille = {{1, 0, 0, 0}, {0, 0, 3, 0}, {0, 4, 0, 0}, {0, 0, 0, 2}};
        System.out.println("Sudoku résolu : " + sudoku(grille, 0) + " " + Arrays.deepToString(grille));
        combinaisons(new int[] {2, 3, 5, 7, 8}, 10, 0, new ArrayList<>());
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'N reines avec tableaux de menaces', 'explanation' => 'Trois tableaux de booléens disent si une colonne, une diagonale montante (ligne + c) ou une diagonale descendante (ligne - c + n - 1) est déjà occupée : le test d’une case coûte O(1). On choisit une case libre en marquant les trois tableaux, on explore la ligne suivante, puis on démarque. Chaque fois que la ligne n est atteinte, on compte une solution.', 'line_start' => 1, 'line_end' => 14],
                    ['title' => 'Sudoku 4 × 4', 'explanation' => 'Les 16 cases sont numérotées par k ; i et j sont la ligne et la colonne. Une case déjà remplie est sautée. Pour chaque chiffre v, la boucle sur x vérifie la ligne, la colonne et le bloc 2 × 2 ; continue suivante passe directement au chiffre suivant (étiquette sur la boucle extérieure). Si l’exploration échoue, la case est remise à 0.', 'line_start' => 15, 'line_end' => 28],
                    ['title' => 'Combinaisons de somme donnée', 'explanation' => 'La liste choix est partagée par tous les appels : on ajoute un nombre, on explore, puis on le retire avec remove(choix.size() - 1), qui supprime par position. Les nombres plus grands que la cible restante sont écartés (élagage).', 'line_start' => 29, 'line_end' => 37],
                    ['title' => 'Programme principal', 'explanation' => 'On compte les solutions à 8 reines (n est fixé à 8 dans les champs de la classe), on résout la grille de sudoku et on l’affiche avec Arrays.deepToString, puis on liste les combinaisons de somme 10.', 'line_start' => 38, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'n', 'role' => 'Taille de l’échiquier.', 'effect_if_increased' => 'Le temps croît très vite ; au-delà de 15 environ, le comptage exhaustif devient long.', 'starting_value' => '8'],
                    ['name' => 'Ordre des choix', 'role' => 'Ordre dans lequel les valeurs sont essayées.', 'effect_if_increased' => 'Essayer d’abord les valeurs ou les cases les plus contraintes trouve plus vite une solution.', 'starting_value' => 'Ordre croissant'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['graphes-parcours', 'diviser-pour-regner', 'precedente'],
    ['graphes-parcours', 'plus-courts-chemins', 'suivante'],
    ['graphes-parcours', 'structures-donnees', 'alternative'],
    ['plus-courts-chemins', 'graphes-parcours', 'precedente'],
    ['plus-courts-chemins', 'arbres-couvrants-flots', 'suivante'],
    ['plus-courts-chemins', 'distances-similarites', 'alternative'],
    ['arbres-couvrants-flots', 'plus-courts-chemins', 'precedente'],
    ['arbres-couvrants-flots', 'algorithmes-gloutons', 'suivante'],
    ['algorithmes-gloutons', 'arbres-couvrants-flots', 'precedente'],
    ['algorithmes-gloutons', 'programmation-dynamique', 'suivante'],
    ['programmation-dynamique', 'algorithmes-gloutons', 'precedente'],
    ['programmation-dynamique', 'retour-sur-trace', 'suivante'],
    ['programmation-dynamique', 'recursivite', 'alternative'],
    ['programmation-dynamique', 'distances-similarites', 'alternative'],
    ['retour-sur-trace', 'programmation-dynamique', 'precedente'],
    ['retour-sur-trace', 'recursivite', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
