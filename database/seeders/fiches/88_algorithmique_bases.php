<?php

// Lot 88 : algorithmique (bases) : complexité, récursivité, tris, recherche, structures de données, diviser pour régner.
// Code non exécuté : la machine de vérification n'a pas de JDK, et le programme demande chaque algorithme en Python et en Java.
// Les exemples sont petits et fixés : les résultats annoncés dans result_reading découlent de l'algorithme, ils ne sont pas copiés d'une exécution.

$partie = 'Partie 19 : Algorithmique avancée';

$fiches = [
    [
        'slug' => 'complexite-algorithmique',
        'title' => 'Complexité algorithmique : notation grand O, temps et mémoire',
        'level' => 'debutant',
        'summary' => 'Estimer comment le temps de calcul et la mémoire d’un algorithme grandissent avec la taille des données, avec la notation grand O, et comparer deux solutions d’un même problème.',
        'principle' => 'La complexité d’un algorithme décrit la façon dont son coût grandit quand la taille n des données augmente. On compte des opérations élémentaires (une comparaison, une addition, une affectation) plutôt que des secondes, car la durée dépend de la machine alors que le nombre d’opérations n’en dépend pas. La notation grand O garde seulement le terme qui domine quand n devient grand : un algorithme qui fait 3n² + 5n + 2 opérations est en O(n²). Les classes à connaître, de la plus rapide à la plus lente : O(1) (constant), O(log n), O(n) (linéaire), O(n log n), O(n²) (quadratique) et O(2ⁿ) (exponentiel). La complexité en mémoire compte de la même façon la place occupée en plus des données. On raisonne en général sur le pire cas, celui qui demande le plus de travail, car c’est une garantie. Cette fiche compare deux solutions du même problème (une liste contient-elle un doublon ?) : l’une compare toutes les paires en O(n²), l’autre mémorise les valeurs vues en O(n), au prix d’une mémoire en O(n).',
        'when_to_use' => [
            'Choisir entre deux solutions avant de les programmer, ou comprendre pourquoi un script devient lent quand les données grossissent.',
            'Prévoir si un traitement passera à l’échelle : passer de 10 000 à 1 million de lignes multiplie le temps par 100 en O(n), mais par 10 000 en O(n²).',
            'Expliquer un choix technique dans un rapport ou un entretien : la notation grand O est le vocabulaire commun des développeurs.',
        ],
        'when_to_avoid' => [
            'Pour départager deux solutions de même complexité : seule une mesure réelle du temps (timeit en Python, un banc d’essai comme JMH en Java) les distingue.',
            'Sur de très petites données, où les constantes cachées par le grand O comptent plus que l’ordre de grandeur.',
            'Comme seul critère : une solution un peu plus lente mais beaucoup plus lisible est souvent préférable si les données restent petites.',
        ],
        'result_reading' => 'Le programme affiche une ligne par taille n, puis deux résultats de test. Ce que vous devez obtenir, car le calcul est déterminé par l’algorithme : sans doublon, la double boucle fait n(n-1)/2 comparaisons, soit 45 pour n = 10, 4 950 pour n = 100, 499 500 pour n = 1 000 et 49 995 000 pour n = 10 000, alors que la solution avec un ensemble fait exactement n opérations. Quand n est multiplié par 10, la première colonne est multipliée par environ 100 : c’est la signature d’un O(n²). En Python, les deux dernières lignes sont (True, 1), car le doublon 7, 7 est trouvé à la première comparaison, et (True, 4), car le deuxième 1 est la quatrième valeur lue. En Java, chaque ligne affiche aussi des durées en millisecondes : elles varient d’une exécution à l’autre et d’une machine à l’autre, mais l’écart entre les deux méthodes doit se creuser nettement quand n grandit. La dernière ligne Java vaut 4.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre complexité et durée mesurée : une durée dépend de la machine, du langage et de la charge du moment ; la complexité décrit la croissance.',
            'Oublier le coût caché d’une opération de la bibliothèque : x in liste est en O(n) sur une liste Python, mais en O(1) en moyenne sur un ensemble (set).',
            'Garder les constantes ou les petits termes (O(2n + 3)) : on écrit O(n), seul l’ordre de grandeur compte.',
            'Ignorer la mémoire : gagner du temps en stockant des résultats intermédiaires peut devenir impossible si les données ne tiennent plus en mémoire.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-optimiser', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => [],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
# Problème : une liste contient-elle deux fois la même valeur ?

def doublon_quadratique(valeurs):
    """Compare chaque paire : O(n^2) en temps, O(1) en mémoire."""
    comparaisons = 0
    n = len(valeurs)
    for i in range(n):
        for j in range(i + 1, n):
            comparaisons += 1
            if valeurs[i] == valeurs[j]:
                return True, comparaisons
    return False, comparaisons

def doublon_lineaire(valeurs):
    """Mémorise les valeurs déjà vues : O(n) en temps, O(n) en mémoire."""
    vues = set()
    operations = 0
    for v in valeurs:
        operations += 1
        if v in vues:          # test d'appartenance à un ensemble : O(1) en moyenne
            return True, operations
        vues.add(v)
    return False, operations

# Pire cas : aucune valeur répétée, il faut tout examiner.
for n in [10, 100, 1000, 10000]:
    donnees = list(range(n))
    _, c1 = doublon_quadratique(donnees)
    _, c2 = doublon_lineaire(donnees)
    print(f"n = {n:>6} : {c1:>9} comparaisons contre {c2:>6} opérations")

# Meilleur cas : le doublon apparaît tout de suite.
print(doublon_quadratique([7, 7, 1, 2, 3]))
print(doublon_lineaire([3, 1, 4, 1, 5]))
PY,
                'explanations' => [
                    ['title' => 'Solution naïve : comparer toutes les paires', 'explanation' => 'La boucle sur i choisit une valeur, la boucle sur j la compare à toutes les valeurs placées après elle. Pour n valeurs, cela fait (n-1) + (n-2) + … + 1 = n(n-1)/2 comparaisons dans le pire cas, donc O(n²) en temps. Le compteur comparaisons rend ce coût visible. La mémoire supplémentaire est constante, O(1) : seulement quelques variables, quelle que soit la taille de la liste. La fonction s’arrête dès qu’elle trouve un doublon et renvoie un couple (réponse, nombre de comparaisons).', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Solution linéaire : mémoriser les valeurs vues', 'explanation' => 'On parcourt la liste une seule fois et on range chaque valeur dans un ensemble (set). Un ensemble Python est une table de hachage : tester si une valeur y est déjà (v in vues) coûte O(1) en moyenne. Le parcours fait donc n opérations au plus : O(n) en temps. En échange, l’ensemble peut contenir jusqu’à n valeurs : O(n) en mémoire. C’est le compromis classique entre temps et mémoire.', 'line_start' => 14, 'line_end' => 23],
                    ['title' => 'Comparer les deux solutions dans le pire cas', 'explanation' => 'list(range(n)) crée les nombres de 0 à n-1, tous différents : aucune fonction ne peut s’arrêter en avance, c’est le pire cas. Pour chaque taille, on récupère le second élément du couple renvoyé (le premier, la réponse, est ignoré avec _). Le format :>9 aligne les nombres à droite sur 9 caractères pour que les colonnes soient lisibles.', 'line_start' => 25, 'line_end' => 30],
                    ['title' => 'Le meilleur cas', 'explanation' => 'Quand le doublon arrive tôt, les deux fonctions s’arrêtent vite. Ce meilleur cas ne dit rien des performances habituelles : c’est pourquoi on annonce la complexité dans le pire cas.', 'line_start' => 32, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'n (taille des données)', 'role' => 'Nombre de valeurs de la liste testée.', 'effect_if_increased' => 'Multiplier n par 10 multiplie le travail par 10 pour la solution en O(n) et par 100 pour la solution en O(n²).', 'starting_value' => '10, 100, 1000, 10000'],
                    ['name' => 'set()', 'role' => 'Ensemble Python, table de hachage qui permet un test d’appartenance rapide.', 'effect_if_increased' => 'Remplacer l’ensemble par une liste ramènerait le test à O(n) et l’algorithme entier à O(n²).', 'starting_value' => 'set() vide au départ'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.HashSet;
import java.util.Set;

public class Complexite {

    // Compare chaque paire : O(n^2) en temps, O(1) en mémoire.
    static long doublonQuadratique(int[] valeurs) {
        long comparaisons = 0;
        for (int i = 0; i < valeurs.length; i++) {
            for (int j = i + 1; j < valeurs.length; j++) {
                comparaisons++;
                if (valeurs[i] == valeurs[j]) return comparaisons;
            }
        }
        return comparaisons;
    }

    // Mémorise les valeurs déjà vues : O(n) en temps, O(n) en mémoire.
    static long doublonLineaire(int[] valeurs) {
        Set<Integer> vues = new HashSet<>();
        long operations = 0;
        for (int v : valeurs) {
            operations++;
            if (!vues.add(v)) return operations; // add renvoie false si v était déjà là
        }
        return operations;
    }

    public static void main(String[] args) {
        for (int n : new int[] {10, 100, 1000, 10000}) {
            int[] donnees = new int[n];
            for (int i = 0; i < n; i++) donnees[i] = i; // aucun doublon : pire cas
            long debut = System.nanoTime();
            long c1 = doublonQuadratique(donnees);
            long milieu = System.nanoTime();
            long c2 = doublonLineaire(donnees);
            long fin = System.nanoTime();
            System.out.printf("n = %6d : %9d comparaisons (%.2f ms) contre %6d opérations (%.2f ms)%n",
                    n, c1, (milieu - debut) / 1e6, c2, (fin - milieu) / 1e6);
        }
        System.out.println(doublonLineaire(new int[] {3, 1, 4, 1, 5})); // doublon vu au 4e élément
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Importer l’ensemble et déclarer la classe', 'explanation' => 'HashSet est l’implémentation d’ensemble de Java fondée sur une table de hachage ; Set est son interface. En Java, tout le code vit dans une classe, ici Complexite : le fichier doit s’appeler Complexite.java.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Solution naïve en O(n²)', 'explanation' => 'Deux boucles imbriquées comparent chaque paire (i, j) avec j > i, soit n(n-1)/2 comparaisons dans le pire cas. Le compteur est de type long, car il dépasse vite la limite d’un int (environ 2,1 milliards) quand n grandit. La méthode s’arrête dès qu’un doublon est trouvé.', 'line_start' => 6, 'line_end' => 16],
                    ['title' => 'Solution linéaire avec un HashSet', 'explanation' => 'add ajoute la valeur à l’ensemble et renvoie false si elle y était déjà : un seul appel sert à la fois de test et d’insertion. Chaque appel coûte O(1) en moyenne, d’où O(n) en temps pour le parcours, et O(n) en mémoire pour l’ensemble. Les int sont convertis automatiquement en Integer (autoboxing), car les collections Java ne stockent que des objets.', 'line_start' => 18, 'line_end' => 27],
                    ['title' => 'Mesurer le pire cas et la durée', 'explanation' => 'Pour chaque taille, on remplit un tableau de valeurs toutes différentes (pire cas). System.nanoTime lit une horloge précise ; la différence entre deux lectures, divisée par 1e6, donne une durée en millisecondes. printf formate la ligne : %6d réserve 6 caractères pour un entier, %.2f affiche 2 décimales, %n passe à la ligne.', 'line_start' => 29, 'line_end' => 40],
                    ['title' => 'Un cas avec doublon', 'explanation' => 'Le tableau 3, 1, 4, 1, 5 contient deux fois la valeur 1 : la méthode linéaire s’arrête au quatrième élément et renvoie 4.', 'line_start' => 41, 'line_end' => 43],
                ],
                'parameters' => [
                    ['name' => 'n (taille des données)', 'role' => 'Longueur du tableau testé.', 'effect_if_increased' => 'Le nombre de comparaisons croît comme n², le nombre d’opérations de la version HashSet comme n.', 'starting_value' => '10, 100, 1000, 10000'],
                    ['name' => 'long', 'role' => 'Type entier sur 64 bits utilisé pour les compteurs.', 'effect_if_increased' => 'Avec un int, le compteur déborderait (valeur négative absurde) au-delà de 2 147 483 647.', 'starting_value' => 'long pour tout compteur qui peut devenir grand'],
                    ['name' => 'System.nanoTime', 'role' => 'Horloge haute précision pour mesurer une durée.', 'effect_if_increased' => 'Une seule mesure est bruitée : répétez-la ou utilisez JMH pour une comparaison sérieuse.', 'starting_value' => 'Deux lectures, avant et après le calcul'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'recursivite',
        'title' => 'Récursivité : cas de base, pile d’appels et mémoïsation',
        'level' => 'debutant',
        'summary' => 'Écrire une fonction qui s’appelle elle-même : définir un cas de base, comprendre la pile d’appels et ses limites, et accélérer un calcul répétitif par mémoïsation.',
        'principle' => 'Une fonction récursive résout un problème en s’appelant elle-même sur une version plus petite du même problème. Elle comporte toujours deux parties : un cas de base, résolu directement, qui arrête les appels, et un cas récursif, qui ramène le problème à un ou plusieurs problèmes plus petits. Par exemple, n! = n × (n-1)!, avec 1! = 1 comme cas de base. Chaque appel en attente est rangé dans la pile d’appels (call stack), une zone de mémoire de taille limitée : une récursion trop profonde provoque une erreur (RecursionError en Python, StackOverflowError en Java). Certaines récursions recalculent sans cesse les mêmes valeurs : le calcul naïf de la suite de Fibonacci fait un nombre d’appels qui croît de façon exponentielle. La mémoïsation (memoization) consiste à garder en mémoire chaque résultat déjà calculé pour le relire au lieu de le recalculer, ce qui ramène ici le coût à O(n).',
        'when_to_use' => [
            'Le problème se décrit naturellement par lui-même : parcourir une arborescence de dossiers, un arbre, un graphe, ou découper un tableau en deux (tri fusion).',
            'Écrire un algorithme de type diviser pour régner ou retour sur trace, qui sont récursifs par nature.',
            'Accélérer un calcul récursif qui retombe souvent sur les mêmes sous-problèmes, grâce à la mémoïsation.',
        ],
        'when_to_avoid' => [
            'La profondeur peut dépasser quelques milliers d’appels (parcours d’une longue liste) : une boucle est plus sûre, car ni Python ni Java n’optimisent la récursion terminale.',
            'Une simple boucle exprime le calcul aussi clairement (somme, factorielle) : la version itérative est plus rapide et n’utilise pas la pile.',
            'Les arguments ne sont pas hachables (listes, dictionnaires) : lru_cache ne peut pas les mémoriser, il faut les convertir en tuples ou gérer le cache vous-même.',
        ],
        'result_reading' => 'Ce que vous devez obtenir, car ces valeurs sont fixées par les définitions : 5! = 120 ; fib(25) = 75025 dans les deux versions. Le nombre d’appels de la version naïve vaut 242 785 : pour fib(n), il est égal à 2 × fib(n+1) - 1, il croît donc comme la suite elle-même, de façon exponentielle. En Python, cache_info doit indiquer 26 calculs réels (misses, une fois chaque valeur de 0 à 25) et 23 relectures (hits) : la mémoïsation ramène le travail à O(n). La limite de pile affichée vaut 1000 par défaut, et factorielle(5000) déclenche donc le message d’erreur prévu. En Java, la version mémoïsée garde 24 valeurs (de fib(2) à fib(25)), fib(90) vaut 2880067194370816120 et reste instantané, alors que la version naïve mettrait des années. L’appel factorielle(1000000) épuise la pile et affiche le message prévu ; le résultat lui-même n’aurait de toute façon aucun sens, car il dépasse la capacité d’un long dès 21!.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le cas de base, ou écrire un cas récursif qui ne s’en rapproche pas (n + 1 au lieu de n - 1) : la fonction s’appelle sans fin jusqu’à l’erreur de pile.',
            'Augmenter sys.setrecursionlimit pour contourner l’erreur : Python peut alors planter brutalement. Réécrivez plutôt la fonction avec une boucle.',
            'Mémoïser une fonction dont le résultat dépend d’autre chose que ses arguments (variable globale, hasard) : le cache renvoie des valeurs périmées.',
            'Utiliser un int en Java pour une factorielle : il déborde dès 13! et donne un résultat faux sans message d’erreur. Prenez long, ou BigInteger pour de grands nombres.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-optimiser', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['functools', 'sys'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
import sys
from functools import lru_cache

def factorielle(n):
    if n <= 1:                       # cas de base : on s'arrête sans rappeler la fonction
        return 1
    return n * factorielle(n - 1)    # appel récursif sur un problème plus petit

appels = 0

def fib_naif(n):
    global appels
    appels += 1
    if n < 2:
        return n
    return fib_naif(n - 1) + fib_naif(n - 2)   # recalcule plusieurs fois les mêmes valeurs

@lru_cache(maxsize=None)             # mémoïsation : chaque résultat est gardé en mémoire
def fib_memo(n):
    if n < 2:
        return n
    return fib_memo(n - 1) + fib_memo(n - 2)

print("5! =", factorielle(5))
print("fib(25) naïf :", fib_naif(25), "en", appels, "appels")
print("fib(25) mémoïsé :", fib_memo(25), fib_memo.cache_info())
print("Profondeur maximale de la pile :", sys.getrecursionlimit())
try:
    factorielle(5000)
except RecursionError:
    print("factorielle(5000) dépasse la pile d'appels : préférez une boucle")
PY,
                'explanations' => [
                    ['title' => 'Une fonction récursive simple : la factorielle', 'explanation' => 'Le cas de base n <= 1 renvoie 1 sans nouvel appel. Sinon, la fonction renvoie n multiplié par factorielle(n - 1) : chaque appel attend le résultat du suivant, et ces appels en attente s’empilent dans la pile d’appels. factorielle(5) empile 5 appels, puis les multiplications se font en remontant. Coût : O(n) en temps et O(n) en mémoire pour la pile.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Fibonacci naïf et compteur d’appels', 'explanation' => 'fib(n) = fib(n-1) + fib(n-2), avec fib(0) = 0 et fib(1) = 1. Chaque appel en lance deux autres, et les mêmes valeurs sont recalculées un très grand nombre de fois (fib(2) est recalculé des dizaines de milliers de fois pour fib(25)). La variable globale appels compte les appels ; global est nécessaire pour la modifier depuis la fonction. Coût : environ O(1,6ⁿ) en temps, exponentiel.', 'line_start' => 9, 'line_end' => 16],
                    ['title' => 'La mémoïsation avec lru_cache', 'explanation' => 'Le décorateur @lru_cache, placé au-dessus de la fonction, enregistre chaque résultat dans un dictionnaire dont la clé est l’argument. Au deuxième appel avec le même n, le résultat est relu au lieu d’être recalculé. maxsize=None ne limite pas la taille du cache. Le code de la fonction ne change pas, mais son coût passe à O(n) en temps et O(n) en mémoire.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Comparer les deux versions', 'explanation' => 'L’ordre des arguments de print compte : fib_naif(25) est évalué avant que appels soit lu, le compteur est donc à jour. cache_info renvoie le nombre de relectures (hits) et de calculs réels (misses). sys.getrecursionlimit donne la profondeur maximale autorisée pour la pile.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Atteindre la limite de la pile', 'explanation' => 'factorielle(5000) demanderait 5000 appels empilés, plus que la limite : Python lève une RecursionError, que l’on intercepte avec try et except pour afficher un message clair. Une boucle for qui multiplie de 2 à n n’a pas cette limite.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'maxsize (lru_cache)', 'role' => 'Nombre maximal de résultats gardés en mémoire.', 'effect_if_increased' => 'None garde tout ; une valeur finie (128 par défaut) efface les résultats les moins récemment utilisés et économise la mémoire.', 'starting_value' => 'None pour une récursion de taille raisonnable'],
                    ['name' => 'n', 'role' => 'Taille du problème passée à la fonction récursive.', 'effect_if_increased' => 'La version naïve de Fibonacci devient inutilisable vers n = 40 ; la version mémoïsée reste immédiate mais bute sur la limite de pile vers n = 1000.', 'starting_value' => '25 pour comparer les deux versions'],
                    ['name' => 'sys.getrecursionlimit()', 'role' => 'Profondeur maximale de la pile d’appels en Python.', 'effect_if_increased' => 'Augmenter cette limite avec sys.setrecursionlimit est risqué : la pile réelle du système peut déborder.', 'starting_value' => '1000 (valeur par défaut)'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.HashMap;
import java.util.Map;

public class Recursivite {

    static long factorielle(int n) {
        if (n <= 1) return 1;              // cas de base
        return n * factorielle(n - 1);     // appel récursif sur un problème plus petit
    }

    static long appels = 0;

    static long fibNaif(int n) {
        appels++;
        if (n < 2) return n;
        return fibNaif(n - 1) + fibNaif(n - 2);
    }

    static Map<Integer, Long> memo = new HashMap<>();

    static long fibMemo(int n) {
        if (n < 2) return n;
        Long connu = memo.get(n);
        if (connu != null) return connu;   // déjà calculé : on le relit
        long resultat = fibMemo(n - 1) + fibMemo(n - 2);
        memo.put(n, resultat);             // on le garde pour la prochaine fois
        return resultat;
    }

    public static void main(String[] args) {
        System.out.println("5! = " + factorielle(5));
        System.out.println("fib(25) naïf : " + fibNaif(25) + " en " + appels + " appels");
        System.out.println("fib(25) mémoïsé : " + fibMemo(25) + " (" + memo.size() + " valeurs gardées)");
        System.out.println("fib(90) mémoïsé : " + fibMemo(90));
        try {
            factorielle(1_000_000);
        } catch (StackOverflowError e) {
            System.out.println("factorielle(1000000) dépasse la pile d'appels : préférez une boucle");
        }
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'La factorielle récursive', 'explanation' => 'Le cas de base n <= 1 arrête la récursion. Le cas récursif multiplie n par factorielle(n - 1). Le résultat est un long (64 bits), qui suffit jusqu’à 20! ; au-delà, il faudrait BigInteger. Coût : O(n) en temps et en mémoire de pile.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Fibonacci naïf avec un compteur', 'explanation' => 'Le champ static appels est partagé par tous les appels de la méthode ; chaque appel l’incrémente. Les deux appels récursifs recalculent indéfiniment les mêmes valeurs : le nombre d’appels croît de façon exponentielle avec n.', 'line_start' => 11, 'line_end' => 17],
                    ['title' => 'Mémoïsation avec une HashMap', 'explanation' => 'La table memo associe à chaque n déjà traité son résultat. get renvoie null si n n’est pas encore connu (d’où le type objet Long, qui peut valoir null, et non long). Sinon on calcule, on range le résultat avec put, puis on le renvoie. Chaque valeur de 2 à n n’est calculée qu’une fois : O(n) en temps et en mémoire.', 'line_start' => 19, 'line_end' => 28],
                    ['title' => 'Comparer les versions', 'explanation' => 'Java évalue une concaténation de gauche à droite : fibNaif(25) est calculé avant la lecture de appels, qui est donc à jour. memo.size() indique combien de valeurs ont été gardées. fib(90) montre que la version mémoïsée traite sans peine un n pour lequel la version naïve ne finirait jamais.', 'line_start' => 30, 'line_end' => 34],
                    ['title' => 'Dépasser la pile d’appels', 'explanation' => 'Un million d’appels imbriqués dépasse la taille de pile par défaut de la machine virtuelle Java : une StackOverflowError est levée et interceptée par catch. On peut agrandir la pile avec l’option -Xss, mais la vraie solution est une boucle.', 'line_start' => 35, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'HashMap memo', 'role' => 'Cache des résultats déjà calculés.', 'effect_if_increased' => 'Pour des clés de 0 à n, un simple tableau long[n + 1] serait plus rapide et plus économe qu’une HashMap.', 'starting_value' => 'new HashMap<>() vide'],
                    ['name' => '-Xss (option de la JVM)', 'role' => 'Taille de la pile de chaque thread.', 'effect_if_increased' => 'Une pile plus grande autorise une récursion plus profonde, au prix de mémoire réservée.', 'starting_value' => 'Valeur par défaut (souvent 1 Mo)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'algorithmes-tri',
        'title' => 'Algorithmes de tri : insertion, fusion, rapide, par tas',
        'level' => 'debutant',
        'summary' => 'Programmer quatre tris classiques (insertion, fusion, rapide, par tas), connaître leur complexité et comprendre ce qu’est un tri stable.',
        'principle' => 'Trier consiste à ranger des éléments dans l’ordre croissant d’une clé. Le tri par insertion prend les éléments un par un et insère chacun à sa place parmi ceux déjà triés, comme on range des cartes dans sa main : O(n²) dans le pire cas, mais très rapide sur de petites listes presque triées. Le tri fusion coupe la liste en deux, trie chaque moitié, puis fusionne les deux moitiés triées : O(n log n) dans tous les cas, avec O(n) de mémoire supplémentaire. Le tri rapide (quicksort) choisit un pivot, place les plus petits à gauche et les plus grands à droite, puis recommence de chaque côté : O(n log n) en moyenne, O(n²) si le pivot est toujours mal choisi. Le tri par tas range les éléments dans un tas (heap) puis extrait le minimum n fois : O(n log n) garanti. Un tri est stable s’il conserve l’ordre initial des éléments de même clé : c’est important quand on trie successivement selon plusieurs critères. Les tris intégrés (sorted en Python, Arrays.sort sur des objets en Java) sont des Timsort, stables et en O(n log n).',
        'when_to_use' => [
            'Comprendre le fonctionnement et le coût des tris intégrés, pour choisir la bonne approche et lire la documentation.',
            'Trier selon plusieurs critères successifs en s’appuyant sur la stabilité (trier par prénom, puis par note).',
            'Résoudre un problème qui s’appuie sur une étape de tri ou de fusion : médiane, recherche dichotomique, fusion de fichiers triés.',
        ],
        'when_to_avoid' => [
            'Dans un vrai programme, ne réécrivez pas un tri : sorted, list.sort ou Arrays.sort sont bien plus rapides et testés.',
            'Le tri par insertion sur de grandes listes en désordre : son coût en O(n²) devient vite prohibitif.',
            'Le tri rapide quand vous avez besoin de stabilité ou d’une garantie de temps dans le pire cas : préférez le tri fusion.',
        ],
        'result_reading' => 'Ce que vous devez obtenir : les quatre tris affichent la même liste, [3, 9, 10, 27, 27, 38, 43, 82] ; les deux 27 sont bien conservés. Si l’un des tris donne un autre résultat, il contient une erreur d’indice. La dernière ligne montre la stabilité : triés par note, les élèves doivent apparaître dans l’ordre Marc, Paul (12), puis Léa, Nora (14). Marc reste avant Paul et Léa avant Nora, comme dans la liste de départ. En Java, les quatre premières lignes affichent le même tableau trié, et la dernière liste les élèves sous la forme Eleve[nom=Marc, note=12], dans le même ordre stable.',
        'report_sentence' => null,
        'common_errors' => [
            'Croire que tous les tris sont stables : le tri rapide et le tri par tas ne le sont pas en général, et Arrays.sort sur des types primitifs (int[]) non plus.',
            'Choisir toujours le premier ou le dernier élément comme pivot du tri rapide : sur une liste déjà triée, le coût devient O(n²). Un pivot au milieu ou au hasard limite ce risque.',
            'Écrire < au lieu de <= dans la fusion : le tri fusion perd sa stabilité.',
            'Modifier la liste reçue sans le savoir : en Python, list.sort trie sur place et renvoie None, alors que sorted renvoie une nouvelle liste.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-manipuler', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['heapq'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
import heapq

def tri_insertion(t):
    t = list(t)                              # copie : on ne modifie pas la liste reçue
    for i in range(1, len(t)):
        cle, j = t[i], i - 1
        while j >= 0 and t[j] > cle:         # décale vers la droite les plus grands
            t[j + 1] = t[j]
            j -= 1
        t[j + 1] = cle
    return t

def tri_fusion(t):
    if len(t) <= 1:
        return list(t)
    milieu = len(t) // 2
    g, d = tri_fusion(t[:milieu]), tri_fusion(t[milieu:])
    res, i, j = [], 0, 0
    while i < len(g) and j < len(d):
        if g[i] <= d[j]:                     # <= garde l'ordre des égaux : tri stable
            res.append(g[i])
            i += 1
        else:
            res.append(d[j])
            j += 1
    return res + g[i:] + d[j:]

def tri_rapide(t):
    if len(t) <= 1:
        return list(t)
    pivot = t[len(t) // 2]
    return (tri_rapide([x for x in t if x < pivot]) + [x for x in t if x == pivot]
            + tri_rapide([x for x in t if x > pivot]))

def tri_tas(t):
    tas = list(t)
    heapq.heapify(tas)                       # construit un tas min en O(n)
    return [heapq.heappop(tas) for _ in range(len(tas))]

donnees = [38, 27, 43, 3, 9, 82, 10, 27]
for tri in (tri_insertion, tri_fusion, tri_rapide, tri_tas):
    print(f"{tri.__name__:<14}", tri(donnees))
notes = [("Léa", 14), ("Marc", 12), ("Nora", 14), ("Paul", 12)]
print(sorted(notes, key=lambda e: e[1]))     # sorted est stable : Marc reste avant Paul
PY,
                'explanations' => [
                    ['title' => 'Tri par insertion', 'explanation' => 'On travaille sur une copie pour ne pas modifier la liste de l’appelant. Pour chaque position i, la valeur cle est retirée, puis les éléments plus grands situés à sa gauche sont décalés d’une case vers la droite ; cle est enfin posée dans le trou. Pire cas (liste triée à l’envers) : O(n²) en temps ; O(1) en mémoire supplémentaire. Tri stable, car on ne dépasse pas un élément égal (condition t[j] > cle).', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Tri fusion', 'explanation' => 'Le cas de base est une liste de 0 ou 1 élément, déjà triée. Sinon, on trie récursivement chaque moitié, puis on fusionne : à chaque tour, on prend le plus petit des deux éléments en tête des moitiés. Quand une moitié est épuisée, on ajoute le reste de l’autre. Il y a log₂ n niveaux de découpage et chaque niveau coûte O(n) : O(n log n) en temps, O(n) en mémoire. Le <= rend le tri stable.', 'line_start' => 13, 'line_end' => 26],
                    ['title' => 'Tri rapide', 'explanation' => 'On choisit le pivot au milieu de la liste, puis on construit trois listes : les éléments plus petits, égaux et plus grands que lui. On trie récursivement la première et la troisième, et on concatène. En moyenne, le pivot coupe la liste en deux parts proches : O(n log n). Cette version lisible crée de nouvelles listes (O(n) de mémoire) ; les versions sur place échangent les éléments dans le tableau, comme dans la variante Java.', 'line_start' => 28, 'line_end' => 33],
                    ['title' => 'Tri par tas', 'explanation' => 'heapq.heapify réorganise la liste en tas min, en O(n) : le plus petit élément est en tête. heappop retire ce minimum et réorganise le tas en O(log n). En extrayant n fois le minimum, on obtient les éléments dans l’ordre croissant : O(n log n) au total.', 'line_start' => 35, 'line_end' => 38],
                    ['title' => 'Tester les quatre tris et la stabilité', 'explanation' => 'La boucle parcourt les quatre fonctions comme des valeurs ordinaires ; __name__ donne le nom de chacune pour l’affichage. Ensuite, sorted trie les couples (prénom, note) selon la note seulement (key=lambda e: e[1]). Comme sorted est stable, les élèves de même note gardent leur ordre d’origine.', 'line_start' => 40, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'pivot', 'role' => 'Élément de référence du tri rapide, qui sépare plus petits et plus grands.', 'effect_if_increased' => 'Un pivot proche de la médiane coupe en deux parts égales (cas idéal) ; un pivot extrême donne des parts déséquilibrées et un coût en O(n²).', 'starting_value' => 'L’élément du milieu, ou un élément tiré au hasard'],
                    ['name' => 'key (sorted)', 'role' => 'Fonction qui extrait la clé de tri de chaque élément.', 'effect_if_increased' => 'Une clé composée (e[1], e[0]) trie par note puis par prénom en un seul appel.', 'starting_value' => 'lambda e: e[1]'],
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

public class Tris {
    static void echanger(int[] t, int i, int j) { int x = t[i]; t[i] = t[j]; t[j] = x; }

    static void insertion(int[] t) {
        for (int i = 1; i < t.length; i++) {
            int cle = t[i], j = i - 1;
            for (; j >= 0 && t[j] > cle; j--) t[j + 1] = t[j];   // décale les plus grands
            t[j + 1] = cle;
        }
    }
    static void fusion(int[] t, int debut, int fin) {   // trie t[debut] à t[fin - 1]
        if (fin - debut <= 1) return;
        int milieu = (debut + fin) / 2;
        fusion(t, debut, milieu); fusion(t, milieu, fin);
        int[] g = Arrays.copyOfRange(t, debut, milieu);  // copie de la moitié gauche
        int i = 0, j = milieu;
        for (int k = debut; k < fin; k++)                 // <= : tri stable
            t[k] = (j >= fin || (i < g.length && g[i] <= t[j])) ? g[i++] : t[j++];
    }
    static void rapide(int[] t, int debut, int fin) {   // trie t[debut] à t[fin]
        if (debut >= fin) return;
        int p = debut;                                  // t[fin] sert de pivot
        for (int i = debut; i < fin; i++) if (t[i] < t[fin]) echanger(t, i, p++);
        echanger(t, p, fin);                            // le pivot rejoint sa place définitive
        rapide(t, debut, p - 1); rapide(t, p + 1, fin);
    }
    static int[] tas(int[] t) {                         // PriorityQueue est un tas binaire
        PriorityQueue<Integer> file = new PriorityQueue<>(Arrays.stream(t).boxed().toList());
        return Arrays.stream(t).map(v -> file.poll()).toArray();
    }
    record Eleve(String nom, int note) {}
    public static void main(String[] args) {
        int[] donnees = {38, 27, 43, 3, 9, 82, 10, 27};
        int[] a = donnees.clone(), b = donnees.clone(), c = donnees.clone();
        insertion(a);
        fusion(b, 0, b.length);
        rapide(c, 0, c.length - 1);
        for (int[] r : new int[][] {a, b, c, tas(donnees)}) System.out.println(Arrays.toString(r));
        Eleve[] eleves = {new Eleve("Léa", 14), new Eleve("Marc", 12), new Eleve("Nora", 14), new Eleve("Paul", 12)};
        Arrays.sort(eleves, (e1, e2) -> Integer.compare(e1.note(), e2.note())); // stable pour des objets
        System.out.println(Arrays.toString(eleves));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Échange et tri par insertion', 'explanation' => 'echanger permute deux cases d’un tableau, opération de base des tris sur place. Le tri par insertion trie le tableau directement (sur place) : pour chaque i, la boucle for décale vers la droite les éléments plus grands que cle, puis cle est rangée dans la case libérée. O(n²) en temps dans le pire cas, O(1) en mémoire.', 'line_start' => 1, 'line_end' => 12],
                    ['title' => 'Tri fusion', 'explanation' => 'La méthode trie la portion de debut (inclus) à fin (exclu). Après avoir trié les deux moitiés, elle copie la moitié gauche dans g, puis remplit t de gauche à droite avec le plus petit des deux candidats : g[i] ou t[j]. On prend g[i] si la moitié droite est épuisée (j >= fin) ou si g[i] <= t[j] ; le <= assure la stabilité. O(n log n) en temps, O(n) en mémoire pour les copies.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Tri rapide sur place', 'explanation' => 'Le dernier élément t[fin] sert de pivot (schéma de Lomuto). La boucle envoie au début de la portion tous les éléments plus petits que le pivot ; p indique la frontière. Un dernier échange place le pivot à la position p, sa place définitive. On recommence à gauche et à droite du pivot. O(n log n) en moyenne, O(n²) si le tableau est déjà trié, car le pivot est alors toujours le maximum.', 'line_start' => 22, 'line_end' => 28],
                    ['title' => 'Tri par tas et enregistrement Eleve', 'explanation' => 'PriorityQueue est un tas binaire min. Le construire à partir d’une collection coûte O(n) ; chaque poll retire le minimum en O(log n). Le flux (stream) appelle poll une fois par case, ce qui produit les valeurs dans l’ordre croissant. record Eleve déclare en une ligne une petite classe immuable avec ses deux champs, ses accesseurs nom() et note() et un toString lisible (Java 16 et plus).', 'line_start' => 29, 'line_end' => 33],
                    ['title' => 'Tester les tris et la stabilité', 'explanation' => 'clone crée trois copies du tableau, une par tri sur place. La boucle affiche les quatre résultats avec Arrays.toString. Arrays.sort sur un tableau d’objets utilise un tri fusion adapté (Timsort), stable : les élèves de même note restent dans l’ordre d’origine. Attention, Arrays.sort sur un int[] utilise un tri rapide, non stable, ce qui n’a pas d’importance pour des nombres seuls.', 'line_start' => 34, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'debut, fin', 'role' => 'Bornes de la portion du tableau triée par un appel récursif.', 'effect_if_increased' => 'Attention à la convention : fin est exclue dans fusion et incluse dans rapide ; une erreur d’un cran fait sortir du tableau.', 'starting_value' => 'fusion(t, 0, t.length) et rapide(t, 0, t.length - 1)'],
                    ['name' => 'Comparator (lambda)', 'role' => 'Règle de comparaison passée à Arrays.sort.', 'effect_if_increased' => 'Comparator.comparingInt(Eleve::note).thenComparing(Eleve::nom) départage les égalités par le nom.', 'starting_value' => '(e1, e2) -> Integer.compare(e1.note(), e2.note())'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'recherche-sequentielle-dichotomique',
        'title' => 'Recherche séquentielle et recherche dichotomique',
        'level' => 'debutant',
        'summary' => 'Retrouver une valeur dans un tableau : parcours case par case en O(n), ou recherche dichotomique en O(log n) quand le tableau est trié.',
        'principle' => 'La recherche séquentielle examine les cases une à une jusqu’à trouver la valeur : elle marche sur n’importe quel tableau, mais coûte O(n) dans le pire cas. La recherche dichotomique (binary search) exige un tableau trié : on regarde la case du milieu, et selon qu’elle est plus petite ou plus grande que la valeur cherchée, on élimine la moitié gauche ou la moitié droite, puis on recommence sur la moitié restante. Chaque étape divise par deux la zone de recherche : il faut au plus environ log₂ n étapes, soit 20 pour un million de valeurs et 30 pour un milliard. Trier coûte O(n log n) : la dichotomie est rentable quand on fait beaucoup de recherches sur le même tableau. Les deux méthodes n’utilisent qu’une mémoire constante, O(1).',
        'when_to_use' => [
            'Chercher de nombreuses valeurs dans un grand tableau trié : identifiants, dates, seuils.',
            'Trouver la position où insérer une valeur pour garder un tableau trié (bisect en Python, Arrays.binarySearch en Java).',
            'Rechercher un seuil sur une fonction croissante, par exemple la plus petite taille d’échantillon qui atteint une puissance voulue.',
        ],
        'when_to_avoid' => [
            'Le tableau n’est pas trié et vous ne cherchez qu’une ou deux valeurs : un tri coûterait plus cher qu’une recherche séquentielle.',
            'Les données changent souvent (insertions, suppressions) : garder un tableau trié coûte O(n) par insertion ; un dictionnaire ou un arbre équilibré convient mieux.',
            'Vous cherchez par égalité seulement : un ensemble ou un dictionnaire (table de hachage) répond en O(1) en moyenne.',
        ],
        'result_reading' => 'Ce que vous devez obtenir, en suivant l’algorithme à la main : la recherche séquentielle trouve 23 à l’indice 5 (les indices commencent à 0). La recherche dichotomique renvoie (5, 3) : elle regarde successivement 16 (indice 4), 56 (indice 7) puis 23, soit 3 étapes. Pour 40, absent, elle renvoie (-1, 4) après 4 étapes, et bisect_left indique 7, la position où insérer 40 entre 38 et 56. Sur le million de nombres pairs, 1 234 566 se trouve à l’indice 617 283 ; le nombre d’étapes ne doit pas dépasser 20, puisque 2²⁰ dépasse un million. En Java, les mêmes indices s’affichent (5, 5, -1, puis 617283 et -1), et Arrays.binarySearch(valeurs, 40) renvoie -8, c’est-à-dire -(7) - 1 : la valeur manque et sa place serait l’indice 7.',
        'report_sentence' => null,
        'common_errors' => [
            'Appliquer la recherche dichotomique à un tableau non trié : le résultat est faux, sans aucun message d’erreur.',
            'Écrire while gauche < droite au lieu de <= : le dernier candidat n’est jamais examiné et certaines valeurs présentes sont déclarées absentes.',
            'Oublier le + 1 ou le - 1 en déplaçant les bornes : la boucle peut tourner sans fin sur deux cases.',
            'Calculer le milieu par (gauche + droite) / 2 en Java sur de très grands tableaux : la somme peut dépasser la capacité d’un int. Écrivez gauche + (droite - gauche) / 2.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-manipuler', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['bisect'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
import bisect

def recherche_sequentielle(t, cible):
    for i, v in enumerate(t):            # examine les cases une à une : O(n)
        if v == cible:
            return i
    return -1                            # convention : -1 signifie « absent »

def recherche_dichotomique(t, cible):
    """t doit être trié par ordre croissant. O(log n) en temps, O(1) en mémoire."""
    gauche, droite = 0, len(t) - 1
    etapes = 0
    while gauche <= droite:
        etapes += 1
        milieu = (gauche + droite) // 2
        if t[milieu] == cible:
            return milieu, etapes
        if t[milieu] < cible:
            gauche = milieu + 1          # la cible ne peut être qu'à droite
        else:
            droite = milieu - 1          # la cible ne peut être qu'à gauche
    return -1, etapes

valeurs = [2, 5, 8, 12, 16, 23, 38, 56, 72, 91]
print(recherche_sequentielle(valeurs, 23))
print(recherche_dichotomique(valeurs, 23))
print(recherche_dichotomique(valeurs, 40))
print(bisect.bisect_left(valeurs, 40))   # position où insérer 40 sans casser le tri

grand = list(range(0, 2_000_000, 2))     # un million de nombres pairs, déjà triés
print(recherche_dichotomique(grand, 1_234_566))
print(recherche_dichotomique(grand, 7))  # nombre impair : absent
PY,
                'explanations' => [
                    ['title' => 'Recherche séquentielle', 'explanation' => 'enumerate fournit à la fois l’indice i et la valeur v de chaque case. Dès que la valeur est trouvée, la fonction renvoie son indice ; si la boucle se termine sans succès, elle renvoie -1, valeur conventionnelle pour « absent ». Pire cas : n comparaisons, O(n).', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Recherche dichotomique', 'explanation' => 'gauche et droite délimitent la zone où la cible peut encore se trouver. À chaque tour, on regarde la case du milieu (// est la division entière). Si elle est trop petite, la cible ne peut être qu’à droite : gauche passe à milieu + 1. Si elle est trop grande, droite passe à milieu - 1. La boucle s’arrête quand la zone est vide (gauche > droite). Le compteur etapes montre le nombre de tours, au plus environ log₂ n.', 'line_start' => 9, 'line_end' => 22],
                    ['title' => 'Un petit exemple vérifiable à la main', 'explanation' => 'La liste valeurs est triée, condition indispensable. On cherche une valeur présente (23) puis une valeur absente (40). bisect.bisect_left, de la bibliothèque standard, fait la même recherche dichotomique et renvoie la position où insérer la valeur pour garder la liste triée.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'Un grand tableau', 'explanation' => 'range(0, 2_000_000, 2) produit un million de nombres pairs, déjà triés (le tiret bas dans 2_000_000 sert seulement à lire le nombre). La recherche dichotomique y trouve une valeur en une vingtaine d’étapes, là où la recherche séquentielle pourrait en demander un million. La valeur impaire 7 est absente.', 'line_start' => 30, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'gauche, droite', 'role' => 'Bornes incluses de la zone de recherche.', 'effect_if_increased' => 'La zone est divisée par deux à chaque tour ; si les bornes ne bougent pas (oubli du ± 1), la boucle ne se termine pas.', 'starting_value' => '0 et len(t) - 1'],
                    ['name' => 'bisect_left / bisect_right', 'role' => 'Position d’insertion avant (left) ou après (right) les valeurs égales.', 'effect_if_increased' => 'bisect_right place la nouvelle valeur après les doublons existants.', 'starting_value' => 'bisect_left'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.util.Arrays;

public class Recherche {

    static int sequentielle(int[] t, int cible) {
        for (int i = 0; i < t.length; i++) {
            if (t[i] == cible) return i;          // O(n) dans le pire cas
        }
        return -1;
    }

    // t doit être trié par ordre croissant. O(log n) en temps, O(1) en mémoire.
    static int dichotomique(int[] t, int cible) {
        int gauche = 0, droite = t.length - 1;
        while (gauche <= droite) {
            int milieu = gauche + (droite - gauche) / 2;   // évite le dépassement d'entier
            if (t[milieu] == cible) return milieu;
            if (t[milieu] < cible) gauche = milieu + 1;    // la cible est à droite
            else droite = milieu - 1;                      // la cible est à gauche
        }
        return -1;
    }

    public static void main(String[] args) {
        int[] valeurs = {2, 5, 8, 12, 16, 23, 38, 56, 72, 91};
        System.out.println(sequentielle(valeurs, 23));
        System.out.println(dichotomique(valeurs, 23));
        System.out.println(dichotomique(valeurs, 40));
        // Arrays.binarySearch renvoie -(point d'insertion) - 1 si la valeur est absente.
        System.out.println(Arrays.binarySearch(valeurs, 40));

        int[] grand = new int[1_000_000];
        for (int i = 0; i < grand.length; i++) grand[i] = 2 * i;   // nombres pairs triés
        System.out.println(dichotomique(grand, 1_234_566));
        System.out.println(dichotomique(grand, 7));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Recherche séquentielle', 'explanation' => 'Une boucle for parcourt les indices de 0 à t.length - 1 et renvoie le premier indice dont la case vaut la cible. Si la boucle se termine, la valeur est absente : on renvoie -1. O(n) en temps, O(1) en mémoire.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Recherche dichotomique', 'explanation' => 'Même principe qu’en Python. Le milieu est calculé par gauche + (droite - gauche) / 2 : le résultat est le même que (gauche + droite) / 2, mais la somme ne risque pas de dépasser la capacité d’un int sur un très grand tableau. La division entre int est entière en Java.', 'line_start' => 12, 'line_end' => 22],
                    ['title' => 'Petit exemple et méthode de la bibliothèque', 'explanation' => 'On cherche 23 (présent) et 40 (absent) dans un tableau trié. Arrays.binarySearch fait une recherche dichotomique ; quand la valeur manque, elle renvoie un nombre négatif qui encode la position d’insertion : -(position) - 1.', 'line_start' => 24, 'line_end' => 30],
                    ['title' => 'Un grand tableau trié', 'explanation' => 'On remplit un tableau d’un million de nombres pairs dans l’ordre croissant. La recherche de 1 234 566 aboutit en une vingtaine de tours, et celle de 7 (impair) conclut à l’absence aussi vite.', 'line_start' => 32, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'milieu', 'role' => 'Case examinée à chaque tour.', 'effect_if_increased' => 'Le calcul gauche + (droite - gauche) / 2 évite le dépassement d’entier.', 'starting_value' => 'gauche + (droite - gauche) / 2'],
                    ['name' => 'Arrays.binarySearch', 'role' => 'Recherche dichotomique fournie par Java pour les tableaux triés.', 'effect_if_increased' => 'Une variante prend des bornes (fromIndex, toIndex) pour chercher dans une portion du tableau.', 'starting_value' => 'Arrays.binarySearch(tableau, valeur)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'structures-donnees',
        'title' => 'Structures de données : piles, files, listes chaînées, tables de hachage, tas, arbres',
        'level' => 'intermediaire',
        'summary' => 'Connaître les structures de données classiques, ce qu’elles permettent et le coût de leurs opérations : pile, file, liste chaînée, table de hachage, tas, arbre binaire de recherche.',
        'principle' => 'Une structure de données est une façon d’organiser des valeurs en mémoire pour rendre certaines opérations rapides. Une pile (stack) suit la règle « dernier entré, premier sorti » (LIFO), comme une pile d’assiettes ; une file (queue) suit « premier entré, premier sorti » (FIFO), comme une file d’attente : ajout et retrait y coûtent O(1). Une liste chaînée relie des maillons qui pointent chacun vers le suivant : insérer en tête coûte O(1), mais atteindre le k-ième élément coûte O(k). Une table de hachage (dictionnaire Python, HashMap Java) calcule à partir de la clé l’emplacement de la valeur : recherche, insertion et suppression en O(1) en moyenne. Un tas (heap) donne toujours accès au plus petit élément en O(1), et insère ou retire en O(log n) : c’est la base des files de priorité. Un arbre binaire de recherche (ABR) range chaque clé de façon que les plus petites soient à gauche et les plus grandes à droite : recherche en O(log n) s’il est équilibré, mais O(n) s’il dégénère en une longue branche. Choisir la bonne structure change souvent plus la vitesse d’un programme que n’importe quelle optimisation de détail.',
        'when_to_use' => [
            'Pile : annuler des actions, vérifier des parenthèses, parcours en profondeur d’un graphe. File : traiter des tâches dans l’ordre d’arrivée, parcours en largeur.',
            'Table de hachage : compter des occurrences, retrouver une fiche par identifiant, éliminer des doublons.',
            'Tas : obtenir les k plus grands éléments ou toujours traiter la tâche la plus urgente (Dijkstra, ordonnancement). ABR équilibré : garder des clés triées tout en insérant souvent.',
        ],
        'when_to_avoid' => [
            'Une liste Python utilisée comme file (pop(0)) : chaque retrait décale tous les éléments, O(n). Utilisez collections.deque.',
            'Une liste chaînée pour accéder souvent à un élément par sa position : un tableau (list Python, ArrayList Java) le fait en O(1).',
            'Un ABR maison sur des données déjà triées : il dégénère en liste. Utilisez une structure équilibrée (TreeMap en Java) ou un tri suivi d’une recherche dichotomique.',
        ],
        'result_reading' => 'Ce que vous devez obtenir, car chaque structure a un comportement fixé : la pile rend 3 puis 2 (les derniers entrés), la file rend 1 puis 2 (les premiers entrés). La liste chaînée affiche 0, 1, 2, 3 en Python (0 a été inséré en tête) et 0 1 2 en Java. La table de hachage affiche 25 (l’âge de Bruno), puis True et False en Python, false en Java pour Denis, absent. Le tas rend 1 puis 2, les deux plus petites valeurs, quel que soit l’ordre d’insertion. Le parcours infixe de l’arbre affiche les clés triées, [20, 30, 40, 50, 60, 70], et la racine est 50, la première clé insérée. Si le parcours de l’arbre n’est pas trié, la règle gauche plus petite, droite plus grande a été inversée à l’insertion.',
        'report_sentence' => null,
        'common_errors' => [
            'Modifier une clé de dictionnaire ou utiliser un objet modifiable (liste) comme clé : son code de hachage change et la valeur devient introuvable ; Python refuse d’ailleurs les listes comme clés.',
            'Croire que heapq donne une liste triée : seul tas[0] est garanti être le minimum, le reste n’est que partiellement ordonné.',
            'Utiliser la classe Stack de Java : elle est ancienne et synchronisée. ArrayDeque est recommandé pour les piles comme pour les files.',
            'En Java, redéfinir equals sans hashCode dans une classe utilisée comme clé de HashMap : deux objets égaux peuvent alors être rangés à deux endroits différents.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-manipuler', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => ['collections', 'heapq'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
from collections import deque
import heapq

pile = []                            # pile (LIFO) : dernier entré, premier sorti
pile.extend([1, 2, 3])               # trois empilements, chacun en O(1)
print("pile :", pile.pop(), pile.pop())
file = deque([1, 2, 3])              # file (FIFO) : premier entré, premier sorti
file.append(4)
print("file :", file.popleft(), file.popleft())

class Maillon:                       # liste chaînée : chaque maillon pointe vers le suivant
    def __init__(self, valeur, suivant=None):
        self.valeur, self.suivant = valeur, suivant

tete = Maillon(1, Maillon(2, Maillon(3)))
tete = Maillon(0, tete)              # insertion en tête : O(1), rien à décaler
maillon, vus = tete, []
while maillon is not None:           # parcours : O(n)
    vus.append(maillon.valeur)
    maillon = maillon.suivant
print("liste chaînée :", vus)
ages = {"Alice": 31, "Bruno": 25}    # table de hachage : accès en O(1) en moyenne
ages["Chloé"] = 28
print("table :", ages["Bruno"], "Chloé" in ages, "Denis" in ages)
tas = [7, 2, 9, 4]
heapq.heapify(tas)                   # tas min : le plus petit élément est en tas[0]
heapq.heappush(tas, 1)               # insertion : O(log n)
print("tas :", heapq.heappop(tas), heapq.heappop(tas))

def inserer(noeud, cle):             # arbre binaire de recherche : [cle, gauche, droite]
    if noeud is None:
        return [cle, None, None]
    if cle < noeud[0]:
        noeud[1] = inserer(noeud[1], cle)
    else:
        noeud[2] = inserer(noeud[2], cle)
    return noeud

def infixe(noeud):                   # gauche, racine, droite : les clés sortent triées
    return [] if noeud is None else infixe(noeud[1]) + [noeud[0]] + infixe(noeud[2])

racine = None
for cle in [50, 30, 70, 20, 40, 60]:
    racine = inserer(racine, cle)
print("ABR trié :", infixe(racine), "racine :", racine[0])
PY,
                'explanations' => [
                    ['title' => 'Pile et file', 'explanation' => 'Une liste Python sert de pile : append (ici extend pour plusieurs valeurs) empile à la fin, pop retire le dernier élément, tous deux en O(1). Pour une file, deque (double-ended queue, file à deux bouts) ajoute à droite avec append et retire à gauche avec popleft, tous deux en O(1).', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Liste chaînée', 'explanation' => 'Chaque Maillon garde une valeur et une référence vers le maillon suivant (None pour le dernier). Ajouter 0 en tête revient à créer un maillon qui pointe vers l’ancienne tête : O(1), sans rien décaler. Pour lire les valeurs, on suit les liens un par un jusqu’à None : O(n).', 'line_start' => 11, 'line_end' => 21],
                    ['title' => 'Table de hachage', 'explanation' => 'Le dictionnaire calcule un code de hachage (hash) de la clé pour trouver directement la case où est rangée la valeur : lecture, ajout et test d’appartenance (in) en O(1) en moyenne, O(n) en mémoire pour n clés.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Tas', 'explanation' => 'heapify transforme la liste en tas min en O(n). heappush ajoute un élément et heappop retire le plus petit, chacun en O(log n), car seule une branche du tas est réorganisée. Les deux heappop renvoient donc 1 puis 2.', 'line_start' => 25, 'line_end' => 28],
                    ['title' => 'Arbre binaire de recherche', 'explanation' => 'Chaque nœud est une liste [clé, sous-arbre gauche, sous-arbre droit]. inserer descend à gauche si la clé est plus petite, à droite sinon, jusqu’à une place vide (None). Le parcours infixe visite le sous-arbre gauche, puis le nœud, puis le sous-arbre droit : les clés sortent dans l’ordre croissant. Insertion et recherche coûtent O(h), où h est la hauteur de l’arbre : O(log n) si l’arbre est équilibré.', 'line_start' => 30, 'line_end' => 40],
                    ['title' => 'Construire et parcourir l’arbre', 'explanation' => 'On insère six clés une à une à partir d’un arbre vide (None). 50 devient la racine, 30 et 70 ses enfants, et ainsi de suite. Avec cet ordre d’insertion, l’arbre a une hauteur de 3 ; insérées dans l’ordre croissant, les mêmes clés formeraient une seule branche de hauteur 6.', 'line_start' => 42, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'deque', 'role' => 'File à deux bouts, efficace aux deux extrémités.', 'effect_if_increased' => 'deque(maxlen=k) garde seulement les k derniers éléments, pratique pour une fenêtre glissante.', 'starting_value' => 'deque() vide ou deque(liste)'],
                    ['name' => 'Ordre d’insertion dans l’ABR', 'role' => 'Détermine la forme, donc la hauteur, de l’arbre.', 'effect_if_increased' => 'Des clés insérées déjà triées donnent un arbre en forme de liste et des opérations en O(n).', 'starting_value' => 'Clés dans un ordre mélangé'],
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

public class Structures {
    record Maillon(int valeur, Maillon suivant) {}       // liste chaînée
    static class Noeud {                                 // arbre binaire de recherche
        int cle;
        Noeud gauche, droite;
        Noeud(int cle) { this.cle = cle; }
    }
    static Noeud inserer(Noeud n, int cle) {
        if (n == null) return new Noeud(cle);
        if (cle < n.cle) n.gauche = inserer(n.gauche, cle);
        else n.droite = inserer(n.droite, cle);
        return n;
    }
    static void infixe(Noeud n, List<Integer> sortie) {   // gauche, racine, droite
        if (n == null) return;
        infixe(n.gauche, sortie);
        sortie.add(n.cle);
        infixe(n.droite, sortie);
    }

    public static void main(String[] args) {
        Deque<Integer> pile = new ArrayDeque<>();        // LIFO
        pile.push(1); pile.push(2); pile.push(3);
        System.out.println("pile : " + pile.pop() + " " + pile.pop());
        Deque<Integer> file = new ArrayDeque<>();        // FIFO
        file.offer(1); file.offer(2); file.offer(3);
        System.out.println("file : " + file.poll() + " " + file.poll());
        Maillon tete = new Maillon(0, new Maillon(1, new Maillon(2, null)));
        for (Maillon m = tete; m != null; m = m.suivant()) System.out.print(m.valeur() + " ");
        System.out.println("(liste chaînée)");
        Map<String, Integer> ages = new HashMap<>();     // table de hachage
        ages.put("Alice", 31); ages.put("Bruno", 25);
        System.out.println("table : " + ages.get("Bruno") + " " + ages.containsKey("Denis"));
        PriorityQueue<Integer> tas = new PriorityQueue<>(List.of(7, 2, 9, 4));   // tas min
        tas.add(1);
        System.out.println("tas : " + tas.poll() + " " + tas.poll());
        Noeud racine = null;
        for (int cle : new int[] {50, 30, 70, 20, 40, 60}) racine = inserer(racine, cle);
        List<Integer> triees = new ArrayList<>();
        infixe(racine, triees);
        System.out.println("ABR trié : " + triees);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Déclarer les maillons et les nœuds', 'explanation' => 'import java.util.* importe d’un coup les collections utilisées (ArrayDeque, HashMap, PriorityQueue, List…). Le record Maillon décrit un maillon de liste chaînée : une valeur et une référence vers le suivant. La classe Noeud décrit un nœud d’arbre : une clé et deux références, gauche et droite, nulles au départ.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Insérer dans l’arbre et le parcourir', 'explanation' => 'inserer descend récursivement à gauche ou à droite selon la clé et crée un nœud à la première place vide ; elle renvoie la racine du sous-arbre pour rattacher le nouveau nœud. infixe ajoute les clés dans la liste sortie dans l’ordre gauche, nœud, droite : elles sortent triées. Coût O(h) par insertion, h étant la hauteur.', 'line_start' => 10, 'line_end' => 21],
                    ['title' => 'Pile et file avec ArrayDeque', 'explanation' => 'ArrayDeque sert aux deux usages. Comme pile, push ajoute en tête et pop retire en tête (LIFO). Comme file, offer ajoute en queue et poll retire en tête (FIFO). Toutes ces opérations coûtent O(1).', 'line_start' => 23, 'line_end' => 29],
                    ['title' => 'Liste chaînée', 'explanation' => 'Les maillons sont créés de l’intérieur vers l’extérieur : 2 est le dernier, 0 la tête. La boucle for suit les références suivant() jusqu’à null. Java fournit aussi LinkedList, une liste doublement chaînée prête à l’emploi.', 'line_start' => 30, 'line_end' => 32],
                    ['title' => 'Table de hachage et tas', 'explanation' => 'HashMap associe des clés à des valeurs ; get et containsKey répondent en O(1) en moyenne. PriorityQueue est un tas min : construite à partir d’une liste, elle rend toujours le plus petit élément avec poll, en O(log n).', 'line_start' => 33, 'line_end' => 38],
                    ['title' => 'Construire l’arbre et afficher les clés triées', 'explanation' => 'On part d’une racine nulle et on insère six clés ; inserer renvoie la nouvelle racine (utile seulement la première fois). Le parcours infixe remplit la liste triees, affichée entre crochets. Pour un usage réel, TreeMap fournit un arbre équilibré (rouge-noir) qui garantit O(log n).', 'line_start' => 39, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'ArrayDeque', 'role' => 'Tableau circulaire utilisable comme pile ou comme file.', 'effect_if_increased' => 'Sa capacité s’agrandit automatiquement ; il refuse les valeurs null.', 'starting_value' => 'new ArrayDeque<>()'],
                    ['name' => 'PriorityQueue (comparateur)', 'role' => 'Ordre utilisé par le tas.', 'effect_if_increased' => 'new PriorityQueue<>(Comparator.reverseOrder()) donne un tas max, qui rend d’abord le plus grand.', 'starting_value' => 'Ordre naturel (tas min)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'diviser-pour-regner',
        'title' => 'Diviser pour régner : principe, exemples et théorème maître',
        'level' => 'intermediaire',
        'summary' => 'Découper un problème en sous-problèmes plus petits, les résoudre récursivement puis combiner les résultats, et calculer le coût obtenu avec le théorème maître.',
        'principle' => 'La méthode diviser pour régner (divide and conquer) se déroule en trois temps : diviser le problème en sous-problèmes du même type, plus petits ; régner, c’est-à-dire résoudre chaque sous-problème récursivement ; combiner leurs solutions en une solution du problème complet. Le tri fusion, la recherche dichotomique et l’exponentiation rapide en sont des exemples. Le coût s’écrit sous la forme d’une récurrence T(n) = a T(n/b) + f(n) : a sous-problèmes de taille n/b, plus un travail f(n) pour diviser et combiner. Le théorème maître donne la solution en comparant f(n) à n^(log_b a). Si f(n) est plus petit, le coût est O(n^(log_b a)) ; s’ils sont du même ordre, O(n^(log_b a) log n) ; si f(n) est plus grand (sous une condition de régularité), O(f(n)). Exemples : tri fusion, T(n) = 2T(n/2) + O(n), donc O(n log n) ; recherche dichotomique et exponentiation rapide, T(n) = T(n/2) + O(1), donc O(log n). Cette fiche calcule une puissance en O(log n) multiplications et la plus grande somme d’éléments consécutifs d’un tableau en O(n log n).',
        'when_to_use' => [
            'Le problème se coupe naturellement en parties indépendantes de même nature : tri, recherche, calcul sur les deux moitiés d’un tableau.',
            'Vous voulez passer d’une solution en O(n²) à une solution en O(n log n), ou d’une solution en O(n) à O(log n).',
            'Les sous-problèmes peuvent être traités en parallèle (sur plusieurs cœurs ou plusieurs machines), comme dans le modèle MapReduce.',
        ],
        'when_to_avoid' => [
            'Les sous-problèmes se recoupent et sont recalculés de nombreuses fois (Fibonacci) : la programmation dynamique ou la mémoïsation convient mieux.',
            'Une solution directe plus simple existe avec la même complexité ou mieux : la somme maximale de cases consécutives se calcule aussi en O(n) par l’algorithme de Kadane.',
            'Les données sont très petites : le coût des appels récursifs dépasse le gain ; les bibliothèques basculent d’ailleurs vers un tri par insertion sous une certaine taille.',
        ],
        'result_reading' => 'Ce que vous devez obtenir, car ce sont des calculs exacts : 3 puissance 13 vaut 1594323, obtenu en 5 niveaux de récursion seulement (13, 6, 3, 1, 0) au lieu de 12 multiplications successives. En Python, 2 puissance 100 s’affiche en entier, 1267650600228229401496703205376, car les entiers Python n’ont pas de limite de taille ; en Java, on s’arrête à 2 puissance 62, soit 4611686018427387904, car un long déborde au-delà de 2 puissance 63 - 1. La plus grande somme de cases consécutives de [2, -5, 6, -2, -3, 1, 5, -6] vaut 7 : elle correspond à la portion 6, -2, -3, 1, 5, qui traverse le milieu du tableau. C’est exactement le cas que l’étape « combiner » est chargée de trouver.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le cas de base, ou en choisir un que la division n’atteint jamais (fin - debut == 1 alors que la portion peut devenir vide).',
            'Faire deux appels récursifs identiques au lieu d’un : écrire puissance(a, n // 2) * puissance(a, n // 2) ramène le coût à O(n) au lieu de O(log n).',
            'Appliquer le théorème maître à une récurrence qui n’a pas la forme a T(n/b) + f(n), par exemple T(n) = T(n - 1) + O(1), qui donne O(n).',
            'Négliger le coût de l’étape de combinaison : c’est elle qui fait la différence entre O(n) et O(n log n) dans la récurrence.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-algorithmique', 'objectif-optimiser', 'etape-preparer', 'outil-python', 'outil-java'],
        'variants' => [
            [
                'slug' => 'python-standard',
                'language' => 'python',
                'libraries' => [],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
def puissance(a, n):
    """a**n en O(log n) multiplications : T(n) = T(n/2) + O(1)."""
    if n == 0:
        return 1
    moitie = puissance(a, n // 2)            # un seul sous-problème, deux fois plus petit
    if n % 2 == 0:
        return moitie * moitie
    return moitie * moitie * a

def sous_tableau_max(t, debut, fin):
    """Plus grande somme de cases consécutives entre debut (inclus) et fin (exclu).
    T(n) = 2 T(n/2) + O(n), donc O(n log n) d'après le théorème maître."""
    if fin - debut == 1:                     # cas de base : une seule case
        return t[debut]
    milieu = (debut + fin) // 2
    gauche = sous_tableau_max(t, debut, milieu)   # diviser, puis régner sur chaque moitié
    droite = sous_tableau_max(t, milieu, fin)
    # Combiner : meilleure somme qui traverse le milieu.
    s, meilleur_g = 0, float("-inf")
    for i in range(milieu - 1, debut - 1, -1):
        s += t[i]
        meilleur_g = max(meilleur_g, s)
    s, meilleur_d = 0, float("-inf")
    for j in range(milieu, fin):
        s += t[j]
        meilleur_d = max(meilleur_d, s)
    return max(gauche, droite, meilleur_g + meilleur_d)

print(puissance(3, 13))
print(puissance(2, 100))
variations = [2, -5, 6, -2, -3, 1, 5, -6]
print(sous_tableau_max(variations, 0, len(variations)))
PY,
                'explanations' => [
                    ['title' => 'Exponentiation rapide', 'explanation' => 'Pour calculer a puissance n, on calcule une seule fois a puissance (n // 2), puis on l’élève au carré ; si n est impair, on multiplie encore par a. Le problème est divisé par deux à chaque appel : T(n) = T(n/2) + O(1). Avec a = 1 et b = 2, n^(log_b a) = n⁰ = 1, du même ordre que f(n) = O(1) : le théorème maître donne O(log n).', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Diviser et régner', 'explanation' => 'sous_tableau_max cherche la plus grande somme de cases consécutives entre debut et fin. Le cas de base est une portion d’une seule case. Sinon, on coupe au milieu et on résout récursivement la moitié gauche et la moitié droite. La meilleure portion est soit entièrement à gauche, soit entièrement à droite, soit à cheval sur le milieu.', 'line_start' => 10, 'line_end' => 17],
                    ['title' => 'Combiner', 'explanation' => 'Pour la portion à cheval, on part du milieu vers la gauche en cumulant les valeurs et en gardant le meilleur cumul, puis de même vers la droite. La somme des deux meilleurs cumuls donne la meilleure portion qui traverse le milieu. Cette étape coûte O(n) ; avec deux sous-problèmes de taille n/2, T(n) = 2T(n/2) + O(n), d’où O(n log n). float("-inf") sert de valeur de départ plus petite que toute somme.', 'line_start' => 18, 'line_end' => 27],
                    ['title' => 'Exemples', 'explanation' => 'Les deux premiers affichages calculent des puissances ; le troisième applique l’algorithme à un tableau de variations quotidiennes, par exemple les gains et pertes d’un compte, pour trouver la meilleure période.', 'line_start' => 29, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'a, b, f(n) (théorème maître)', 'role' => 'Nombre de sous-problèmes, facteur de réduction de la taille et coût de la combinaison.', 'effect_if_increased' => 'Plus a est grand par rapport à b, plus les appels récursifs dominent le coût total.', 'starting_value' => 'Tri fusion : a = 2, b = 2, f(n) = O(n)'],
                    ['name' => 'debut, fin', 'role' => 'Bornes de la portion traitée (fin exclue), plutôt que des copies de listes.', 'effect_if_increased' => 'Travailler par indices évite de copier les moitiés et économise O(n log n) de mémoire au total.', 'starting_value' => '0 et len(t)'],
                ],
            ],
            [
                'slug' => 'java-standard',
                'language' => 'java',
                'libraries' => [],
                'target_versions' => ['Java 21'],
                'executed' => false,
                'code' => <<<'JAVA'
public class DiviserPourRegner {

    // a puissance n en O(log n) multiplications : T(n) = T(n/2) + O(1).
    static long puissance(long a, int n) {
        if (n == 0) return 1;
        long moitie = puissance(a, n / 2);        // un seul sous-problème, deux fois plus petit
        return (n % 2 == 0) ? moitie * moitie : moitie * moitie * a;
    }

    // Plus grande somme de cases consécutives entre debut (inclus) et fin (exclu).
    // T(n) = 2 T(n/2) + O(n), donc O(n log n) d'après le théorème maître.
    static int sousTableauMax(int[] t, int debut, int fin) {
        if (fin - debut == 1) return t[debut];    // cas de base : une seule case
        int milieu = (debut + fin) / 2;
        int gauche = sousTableauMax(t, debut, milieu);
        int droite = sousTableauMax(t, milieu, fin);
        // Combiner : meilleure somme qui traverse le milieu.
        int s = 0, meilleurG = Integer.MIN_VALUE;
        for (int i = milieu - 1; i >= debut; i--) {
            s += t[i];
            meilleurG = Math.max(meilleurG, s);
        }
        s = 0;
        int meilleurD = Integer.MIN_VALUE;
        for (int j = milieu; j < fin; j++) {
            s += t[j];
            meilleurD = Math.max(meilleurD, s);
        }
        return Math.max(Math.max(gauche, droite), meilleurG + meilleurD);
    }

    public static void main(String[] args) {
        System.out.println(puissance(3, 13));
        System.out.println(puissance(2, 62));     // reste dans les limites d'un long
        int[] variations = {2, -5, 6, -2, -3, 1, 5, -6};
        System.out.println(sousTableauMax(variations, 0, variations.length));
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Exponentiation rapide', 'explanation' => 'Un seul appel récursif sur n / 2, puis une mise au carré, et une multiplication de plus si n est impair (opérateur ternaire condition ? valeur1 : valeur2). Coût en O(log n) multiplications. La récursion n’a que log₂ n niveaux, la pile reste donc petite.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Diviser et régner', 'explanation' => 'La méthode traite la portion de debut (inclus) à fin (exclu). Une portion d’une case est le cas de base. Sinon, deux appels récursifs donnent la meilleure somme entièrement à gauche et entièrement à droite du milieu.', 'line_start' => 10, 'line_end' => 16],
                    ['title' => 'Combiner', 'explanation' => 'Deux boucles partent du milieu, l’une vers la gauche, l’autre vers la droite, en cumulant les valeurs et en retenant le meilleur cumul de chaque côté. Integer.MIN_VALUE sert de point de départ plus petit que toute somme possible. Le résultat est le maximum des trois candidats. Cette combinaison est en O(n), d’où O(n log n) au total.', 'line_start' => 17, 'line_end' => 30],
                    ['title' => 'Exemples', 'explanation' => 'main affiche 3 puissance 13, 2 puissance 62 (la plus grande puissance de 2 qu’un long peut contenir sans déborder) et la meilleure somme du tableau de variations.', 'line_start' => 32, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'long', 'role' => 'Type du résultat de la puissance.', 'effect_if_increased' => 'Au-delà de 2 puissance 63 - 1, le calcul déborde silencieusement ; BigInteger.pow gère les grands nombres.', 'starting_value' => 'long, ou BigInteger pour de grands exposants'],
                    ['name' => 'Integer.MIN_VALUE', 'role' => 'Valeur initiale des meilleurs cumuls.', 'effect_if_increased' => 'Partir de 0 donnerait un résultat faux si toutes les valeurs étaient négatives.', 'starting_value' => 'Integer.MIN_VALUE'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['complexite-algorithmique', 'bases-python-r', 'precedente'],
    ['complexite-algorithmique', 'recursivite', 'suivante'],
    ['recursivite', 'complexite-algorithmique', 'precedente'],
    ['recursivite', 'algorithmes-tri', 'suivante'],
    ['recursivite', 'fonctions-r-python', 'alternative'],
    ['algorithmes-tri', 'recursivite', 'precedente'],
    ['algorithmes-tri', 'recherche-sequentielle-dichotomique', 'suivante'],
    ['recherche-sequentielle-dichotomique', 'algorithmes-tri', 'precedente'],
    ['recherche-sequentielle-dichotomique', 'structures-donnees', 'suivante'],
    ['structures-donnees', 'recherche-sequentielle-dichotomique', 'precedente'],
    ['structures-donnees', 'diviser-pour-regner', 'suivante'],
    ['structures-donnees', 'bases-python-r', 'alternative'],
    ['diviser-pour-regner', 'structures-donnees', 'precedente'],
    ['diviser-pour-regner', 'graphes-parcours', 'suivante'],
    ['diviser-pour-regner', 'programmation-dynamique', 'alternative'],
];

return [
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'Python (bibliothèque standard)', 'slug' => 'outil-python'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
