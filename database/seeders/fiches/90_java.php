<?php

// Lot 90 : programmation Java (bases, objet, collections, fichiers, streams, JDBC, Maven)
// puis MapReduce (WordCount, Combiner, Partitioner, jointure, Hadoop Streaming et mrjob), dix fiches.
// Code non exécuté : la machine de vérification n'a ni JDK, ni Maven, ni Hadoop.
// Ce lot déclare aussi les outils utilisés par le lot 91 (optimisation).

$partie = 'Partie 20 : Programmation Java';

$fiches = [
    [
        'slug' => 'java-bases-syntaxe',
        'title' => 'Bases de Java : types, variables, conditions, boucles, tableaux et méthodes',
        'level' => 'debutant',
        'summary' => 'Écrire un premier programme Java complet : déclarer des variables typées, parcourir un tableau avec for et while, tester avec if et regrouper un calcul dans une méthode.',
        'principle' => 'Java est un langage compilé et typé : chaque variable a un type déclaré (int pour un entier, double pour un nombre à virgule, boolean pour vrai ou faux, String pour un texte), et le compilateur javac refuse le programme si les types ne concordent pas. Tout le code vit dans une classe, et l’exécution commence par la méthode main. javac traduit le fichier .java en bytecode (fichier .class), que la machine virtuelle Java (JVM, Java Virtual Machine) exécute sur n’importe quel système. Un tableau a une taille fixée à sa création et ses cases sont numérotées à partir de 0. Les conditions (if, else) et les boucles (for, while) s’écrivent avec des accolades, et chaque instruction se termine par un point-virgule. Une méthode regroupe un calcul réutilisable : elle reçoit des paramètres typés et renvoie une valeur d’un type annoncé.',
        'when_to_use' => [
            'Vous débutez en Java pour lire ou écrire des programmes Hadoop, Spark (API Java) ou des outils de traitement de données en entreprise.',
            'Vous connaissez Python ou R et voulez repérer les différences de syntaxe : types déclarés, accolades, points-virgules, compilation.',
            'Vous voulez un programme rapide et robuste, vérifié à la compilation, pour un traitement répété sur de gros volumes.',
        ],
        'when_to_avoid' => [
            'Pour une exploration rapide de données ou un graphique : Python ou R vont beaucoup plus vite à écrire.',
            'Pour un calcul statistique ou un modèle : les bibliothèques de Python et R sont bien plus complètes que celles de Java.',
            'Si vous avez besoin d’une liste dont la taille change : un tableau Java a une taille fixe, utilisez plutôt ArrayList (fiche sur les collections).',
        ],
        'result_reading' => 'Le programme affiche quatre lignes. D’abord « Mesure 1 sous le seuil : 4.9 », car seule la deuxième valeur du tableau (indice 1) est inférieure ou égale à 5. Puis le nom de la variable, la moyenne et le nombre de mesures au-dessus du seuil. Le calcul à la main donne une moyenne de 5,84 (29,2 divisé par 5) et 4 mesures au-dessus de 5. Avec printf, le séparateur décimal suit la langue du système : sur un poste en français, vous lirez 5,84 et non 5.84. La dernière ligne donne le nombre de divisions par 2 nécessaires pour passer sous 1 (5,84 puis 2,92, 1,46 et 0,73, donc 3). Si javac affiche une erreur, lisez le numéro de ligne indiqué : le plus souvent, il manque un point-virgule ou une accolade, ou le nom du fichier ne correspond pas au nom de la classe publique.',
        'report_sentence' => null,
        'common_errors' => [
            'Donner au fichier un autre nom que la classe publique (bases.java pour la classe BasesJava) : javac refuse de compiler.',
            'Lire la case mesures[5] d’un tableau de 5 éléments : les indices vont de 0 à 4, Java lève une ArrayIndexOutOfBoundsException à l’exécution.',
            'Diviser deux int en attendant un résultat décimal : 7 / 2 vaut 3 en Java. Écrivez 7.0 / 2 ou convertissez avec (double).',
            'Comparer deux String avec == au lieu de equals : == compare les références en mémoire, pas le texte.',
            'Oublier les accolades d’un if de plusieurs lignes : seule la première instruction dépend alors de la condition.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-java'],
        'variants' => [
            [
                'slug' => 'java-jdk',
                'language' => 'java',
                'libraries' => ['JDK (bibliothèque standard)'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier BasesJava.java : le nom du fichier doit être celui de la classe publique.
public class BasesJava {

    // Méthode statique : reçoit un tableau de nombres, renvoie leur moyenne.
    static double moyenne(double[] valeurs) {
        double somme = 0.0;
        for (double v : valeurs) {
            somme += v;
        }
        return somme / valeurs.length;
    }

    public static void main(String[] args) {
        // Types primitifs (int, double, boolean) et chaîne de caractères (String).
        int nbMesures = 5;
        double seuil = 5.0;
        boolean afficherDetail = true;
        String nomVariable = "longueur_sepale";
        double[] mesures = {5.1, 4.9, 6.3, 5.8, 7.1};

        // Boucle for avec un indice, et conditions if / else if.
        int nbGrandes = 0;
        for (int i = 0; i < nbMesures; i++) {
            if (mesures[i] > seuil) {
                nbGrandes++;
            } else if (afficherDetail) {
                System.out.println("Mesure " + i + " sous le seuil : " + mesures[i]);
            }
        }

        double m = moyenne(mesures);
        System.out.println("Variable : " + nomVariable);
        System.out.printf("Moyenne : %.2f%n", m);
        System.out.println("Mesures au-dessus de " + seuil + " : " + nbGrandes);

        // Boucle while : combien de divisions par 2 pour passer sous 1 ?
        int etapes = 0;
        double valeur = m;
        while (valeur > 1.0) {
            valeur = valeur / 2;
            etapes++;
        }
        System.out.println("Divisions par 2 avant de passer sous 1 : " + etapes);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Déclarer la classe', 'explanation' => 'En Java, tout le code se trouve dans une classe. public class BasesJava rend la classe visible partout ; le fichier doit alors s’appeler exactement BasesJava.java (majuscules comprises). Les lignes qui commencent par // sont des commentaires, ignorés par le compilateur.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Écrire une méthode', 'explanation' => 'static double moyenne(double[] valeurs) annonce une méthode qui reçoit un tableau de double et renvoie un double. static signifie qu’on l’appelle sans créer d’objet. La boucle for (double v : valeurs) parcourt chaque case du tableau ; += ajoute v à somme. valeurs.length donne la taille du tableau, et return renvoie le résultat.', 'line_start' => 4, 'line_end' => 11],
                    ['title' => 'Le point d’entrée et les variables', 'explanation' => 'main est la méthode lancée au démarrage ; sa signature public static void main(String[] args) est imposée, args contient les arguments de la ligne de commande. Chaque variable est déclarée avec son type. Le tableau mesures est créé et rempli en une fois avec des accolades ; sa taille, 5, ne pourra plus changer.', 'line_start' => 13, 'line_end' => 19],
                    ['title' => 'Boucle for et conditions', 'explanation' => 'for (int i = 0; i < nbMesures; i++) répète le bloc pour i = 0, 1, 2, 3, 4 : initialisation, condition de poursuite, incrément. mesures[i] lit la case numéro i. if teste une condition ; else if n’est examiné que si la première est fausse. nbGrandes++ ajoute 1 au compteur. Dans un vrai programme, on écrirait i < mesures.length plutôt qu’une constante.', 'line_start' => 21, 'line_end' => 29],
                    ['title' => 'Appeler la méthode et afficher', 'explanation' => 'moyenne(mesures) appelle la méthode écrite plus haut. System.out.println affiche une ligne ; l’opérateur + colle les textes et convertit les nombres en texte. printf affiche selon un format : %.2f écrit un nombre à 2 décimales, %n passe à la ligne.', 'line_start' => 31, 'line_end' => 34],
                    ['title' => 'Boucle while', 'explanation' => 'while répète le bloc tant que la condition est vraie ; on l’utilise quand le nombre de tours n’est pas connu d’avance. La variable valeur doit évoluer dans la boucle, sinon elle ne s’arrête jamais. Les deux dernières accolades ferment main puis la classe.', 'line_start' => 36, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'seuil', 'role' => 'Valeur de comparaison utilisée dans le if.', 'effect_if_increased' => 'Un seuil plus haut fait baisser nbGrandes et afficher plus de lignes « sous le seuil ».', 'starting_value' => '5.0'],
                    ['name' => 'afficherDetail', 'role' => 'Booléen qui active l’affichage des mesures sous le seuil.', 'effect_if_increased' => 'Avec false, la branche else if n’affiche plus rien.', 'starting_value' => 'true'],
                    ['name' => '%.2f', 'role' => 'Format d’affichage de printf : nombre décimal avec 2 chiffres après la virgule.', 'effect_if_increased' => '%.4f affiche 4 décimales ; le calcul, lui, ne change pas.', 'starting_value' => '%.2f'],
                ],
            ],
            [
                'slug' => 'bash-jdk',
                'language' => 'bash',
                'libraries' => ['javac', 'java', 'jshell'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'BASH'
# Vérifier que le JDK (kit de développement Java) est installé.
java -version
javac -version

# Compiler : javac lit BasesJava.java et produit BasesJava.class (bytecode).
javac BasesJava.java
ls BasesJava*

# Exécuter : on donne le nom de la classe, sans l'extension .class.
java BasesJava

# Depuis Java 11, un programme d'un seul fichier se lance sans javac.
java BasesJava.java

# jshell : console interactive pour essayer une instruction à la fois.
jshell
# jshell> double[] t = {5.1, 4.9, 6.3};
# jshell> t.length
# jshell> /exit
BASH,
                'explanations' => [
                    ['title' => 'Vérifier l’installation', 'explanation' => 'java -version affiche la version de la machine virtuelle, javac -version celle du compilateur. Les deux doivent indiquer la même version (21 ici). Si javac est introuvable, vous n’avez installé qu’un JRE (environnement d’exécution) : installez un JDK complet, par exemple OpenJDK (Eclipse Temurin).', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Compiler', 'explanation' => 'javac vérifie les types et la syntaxe, puis écrit BasesJava.class dans le même dossier. ls permet de vérifier que le fichier .class a bien été créé. En cas d’erreur, rien n’est produit et le message indique le fichier et la ligne en cause.', 'line_start' => 5, 'line_end' => 7],
                    ['title' => 'Exécuter', 'explanation' => 'java BasesJava démarre la JVM et appelle la méthode main de la classe BasesJava. On donne un nom de classe, pas un nom de fichier. La forme java BasesJava.java compile en mémoire puis exécute : pratique pour un petit programme, mais aucun .class n’est écrit.', 'line_start' => 9, 'line_end' => 13],
                    ['title' => 'Essayer avec jshell', 'explanation' => 'jshell est une console où chaque instruction est exécutée tout de suite, sans classe ni main. C’est l’équivalent de la console Python ou R pour tester une syntaxe. Les lignes en commentaire montrent ce que vous tapez après l’invite jshell> ; /exit quitte la console.', 'line_start' => 15, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => 'javac', 'role' => 'Compilateur : transforme le code source .java en bytecode .class.', 'effect_if_increased' => 'Avec -d dossier, les .class sont écrits dans ce dossier ; avec -cp, javac trouve les bibliothèques externes.', 'starting_value' => 'javac Fichier.java'],
                    ['name' => 'java', 'role' => 'Lance la JVM sur une classe qui contient main.', 'effect_if_increased' => 'Avec -cp, la JVM cherche les classes dans d’autres dossiers ou JAR ; avec -jar, elle lance une application empaquetée.', 'starting_value' => 'java NomDeLaClasse'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-programmation-objet',
        'title' => 'Programmation orientée objet en Java : classes, héritage, interfaces',
        'level' => 'debutant',
        'summary' => 'Définir des classes avec constructeurs et attributs privés, en dériver des classes filles, partager un contrat avec une interface et profiter du polymorphisme.',
        'principle' => 'Une classe est un modèle qui décrit des objets : leurs attributs (les données) et leurs méthodes (les actions). Un constructeur est la méthode spéciale appelée par new pour créer un objet et remplir ses attributs. L’encapsulation consiste à rendre les attributs privés (private) et à n’y accéder que par des méthodes, ce qui protège l’objet contre des valeurs incohérentes. L’héritage (extends) permet à une classe fille de reprendre ce que fait une classe mère et de le préciser. Une interface est un contrat : elle liste des méthodes que toute classe qui l’implémente (implements) doit fournir. Le polymorphisme, enfin, permet de manipuler des objets de classes différentes à travers un type commun : chaque objet exécute sa propre version de la méthode appelée.',
        'when_to_use' => [
            'Vous modélisez des éléments qui partagent un comportement commun avec des variantes (formes, modèles, sources de données).',
            'Vous écrivez un programme Hadoop ou Spark en Java : Mapper, Reducer et leurs méthodes s’utilisent par héritage.',
            'Vous voulez protéger les données d’un objet et contrôler les valeurs acceptées (un rayon négatif refusé dès la création).',
        ],
        'when_to_avoid' => [
            'Pour un simple calcul ponctuel : une méthode statique suffit, créer une hiérarchie de classes alourdirait le code.',
            'Pour réutiliser du code entre classes sans lien logique « est un » : préférez la composition (un objet en contient un autre) à l’héritage.',
            'Pour une petite structure de données sans comportement : un record Java (fiche sur les streams) est plus court qu’une classe complète.',
        ],
        'result_reading' => 'Le programme affiche quatre lignes, une par appel de decrire : trois pour le tableau (un rectangle de 3 sur 2, un cercle de rayon 1, un rectangle de 2,5 sur 4) puis une pour le cercle de rayon 2. Chaque ligne a la forme « Rectangle d’aire 6,00 » : les aires attendues sont 6, π (environ 3,14), 10 et 4π (environ 12,57). Le séparateur décimal dépend de la langue du système (virgule sur un poste en français). Le point à retenir est que la même instruction f.decrire() produit un calcul différent selon la classe réelle de l’objet. Si vous créez new Cercle(-1), le programme s’arrête avec une IllegalArgumentException : c’est voulu, le constructeur refuse un rayon négatif.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier d’appeler super(...) dans le constructeur de la classe fille alors que la classe mère n’a pas de constructeur sans argument : erreur de compilation.',
            'Rendre tous les attributs public : n’importe quel code peut alors les modifier et l’objet peut devenir incohérent.',
            'Oublier @Override : si le nom ou les paramètres de la méthode ne correspondent pas exactement, vous créez une nouvelle méthode au lieu de remplacer l’ancienne, sans aucun message.',
            'Essayer d’instancier une classe abstraite (new Forme(...)) : c’est interdit, seules ses classes filles concrètes peuvent être créées.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-java'],
        'variants' => [
            [
                'slug' => 'java-jdk',
                'language' => 'java',
                'libraries' => ['JDK (bibliothèque standard)'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier Formes.java : une interface, une classe abstraite, deux classes filles.
interface Descriptible { String decrire(); }

abstract class Forme implements Descriptible {
    private final String nom;                         // attribut privé (encapsulation)
    protected Forme(String nom) { this.nom = nom; }   // constructeur
    public String getNom() { return nom; }            // accesseur (getter)
    public abstract double aire();                    // chaque forme calcule son aire
    @Override
    public String decrire() { return String.format("%s d'aire %.2f", getNom(), aire()); }
}

class Rectangle extends Forme {
    private final double largeur, hauteur;
    Rectangle(double largeur, double hauteur) {
        super("Rectangle");                           // appelle le constructeur de Forme
        this.largeur = largeur;
        this.hauteur = hauteur;
    }
    @Override
    public double aire() { return largeur * hauteur; }
}

class Cercle extends Forme {
    private final double rayon;
    Cercle(double rayon) {
        super("Cercle");
        if (rayon < 0) throw new IllegalArgumentException("Rayon négatif : " + rayon);
        this.rayon = rayon;
    }
    @Override
    public double aire() { return Math.PI * rayon * rayon; }
}

public class Formes {
    public static void main(String[] args) {
        Forme[] formes = {new Rectangle(3, 2), new Cercle(1), new Rectangle(2.5, 4)};
        for (Forme f : formes) {
            System.out.println(f.decrire());          // polymorphisme : aire() de la vraie classe
        }
        Descriptible d = new Cercle(2);               // variable du type de l'interface
        System.out.println(d.decrire());
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Une interface', 'explanation' => 'L’interface Descriptible déclare une seule méthode, decrire, sans l’écrire. Toute classe qui déclare implements Descriptible s’engage à la fournir. Un même fichier peut contenir plusieurs classes, mais une seule peut être public : celle qui donne son nom au fichier (Formes).', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'La classe mère abstraite', 'explanation' => 'Forme est abstract : elle ne peut pas être instanciée directement, car elle ne sait pas calculer son aire (méthode abstraite aire, sans corps). L’attribut nom est private et final : il est invisible hors de la classe et ne change plus après la construction. getNom permet de le lire. decrire est écrite une seule fois ici et appelle aire(), qui sera fournie par chaque classe fille. @Override signale au compilateur que la méthode remplace celle de l’interface.', 'line_start' => 4, 'line_end' => 11],
                    ['title' => 'Une classe fille : Rectangle', 'explanation' => 'extends Forme indique l’héritage : Rectangle reçoit nom, getNom et decrire. Son constructeur appelle d’abord super("Rectangle"), le constructeur de la classe mère, puis remplit ses propres attributs. this.largeur désigne l’attribut, largeur seul le paramètre. La méthode aire est enfin écrite concrètement.', 'line_start' => 13, 'line_end' => 22],
                    ['title' => 'Une autre classe fille : Cercle', 'explanation' => 'Même principe avec un seul attribut. Le constructeur vérifie la valeur reçue : throw new IllegalArgumentException arrête la création si le rayon est négatif. C’est l’intérêt de l’encapsulation : un objet Cercle ne peut jamais avoir un rayon incohérent. Math.PI est la constante π de la bibliothèque standard.', 'line_start' => 24, 'line_end' => 33],
                    ['title' => 'Le polymorphisme en action', 'explanation' => 'Le tableau est de type Forme[] mais contient des Rectangle et des Cercle. Dans la boucle, f.decrire() appelle la méthode de Forme, qui appelle aire() : Java choisit à l’exécution la version de la classe réelle de l’objet. La variable d, déclarée avec le type de l’interface, ne connaît que decrire, mais cela suffit pour l’utiliser.', 'line_start' => 35, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'private', 'role' => 'Modificateur d’accès : l’attribut n’est visible que dans sa classe.', 'effect_if_increased' => 'protected l’ouvre aux classes filles, public à tout le programme, au prix d’un contrôle moindre.', 'starting_value' => 'private pour tous les attributs'],
                    ['name' => 'abstract', 'role' => 'Rend une classe non instanciable et oblige les classes filles à écrire les méthodes abstraites.', 'effect_if_increased' => 'Sans abstract, Forme devrait fournir une aire par défaut, qui n’aurait pas de sens.', 'starting_value' => 'abstract sur la classe mère générique'],
                    ['name' => 'super(...)', 'role' => 'Appel du constructeur de la classe mère, obligatoirement en première instruction.', 'effect_if_increased' => 'Sans cet appel explicite, Java cherche un constructeur sans argument dans la classe mère.', 'starting_value' => 'super("Rectangle")'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-collections-generiques',
        'title' => 'Collections Java : ArrayList, HashMap, HashSet et génériques',
        'level' => 'intermediaire',
        'summary' => 'Ranger des données dans une liste (ArrayList), un ensemble sans doublon (HashSet) et un dictionnaire (HashMap), les parcourir avec un itérateur et typer le tout avec les génériques.',
        'principle' => 'Les collections sont des conteneurs de taille variable, contrairement aux tableaux. Une List (ArrayList) garde les éléments dans l’ordre d’ajout et accepte les doublons ; on accède à un élément par son indice. Un Set (HashSet) n’accepte chaque valeur qu’une fois et répond très vite à la question « cet élément est-il présent ? ». Une Map (HashMap) associe une clé à une valeur, comme un dictionnaire Python ou une liste nommée R. Les génériques, écrits entre chevrons (List<String>, Map<String, Integer>), indiquent le type des éléments : le compilateur refuse alors d’y mettre autre chose. Un Iterator (itérateur) parcourt une collection élément par élément et permet de supprimer en cours de route sans erreur. Les collections ne contiennent que des objets : pour des nombres, Java utilise les types enveloppes Integer et Double, et convertit automatiquement (autoboxing).',
        'when_to_use' => [
            'Vous ne connaissez pas à l’avance le nombre d’éléments à stocker (lignes lues dans un fichier, mots d’un texte).',
            'Vous devez compter des occurrences ou regrouper des valeurs par clé : une HashMap est la structure naturelle.',
            'Vous devez dédoublonner une liste ou tester très souvent l’appartenance d’un élément : un HashSet le fait en temps quasi constant.',
        ],
        'when_to_avoid' => [
            'Pour de très grands volumes de nombres : une ArrayList<Double> stocke des objets et occupe bien plus de mémoire qu’un tableau double[].',
            'Si vous avez besoin d’un ordre de parcours stable dans une HashMap ou un HashSet : utilisez TreeMap (ordre trié) ou LinkedHashMap (ordre d’insertion).',
            'Pour des traitements de type filtrer, transformer, agréger sur toute la collection : les streams (fiche suivante) sont plus lisibles qu’une suite de boucles.',
        ],
        'result_reading' => 'La première ligne affiche la liste complète entre crochets, [setosa, versicolor, setosa, virginica], suivie de sa taille (4) et de son premier élément (setosa) : la liste garde l’ordre et le doublon. Le HashSet contient 3 espèces distinctes, et contains renvoie true. Les comptes de la HashMap donnent setosa : 2, versicolor : 1 et virginica : 1, mais l’ordre de ces trois lignes n’est pas garanti et peut changer d’une version de Java à l’autre. La dernière ligne montre la liste sans les deux setosa : [versicolor, virginica]. Si vous obtenez une ConcurrentModificationException, c’est que vous avez supprimé un élément avec especes.remove(...) à l’intérieur d’une boucle for-each au lieu de passer par l’itérateur.',
        'report_sentence' => null,
        'common_errors' => [
            'Supprimer des éléments d’une liste pendant une boucle for-each : Java lève une ConcurrentModificationException. Passez par Iterator.remove ou removeIf.',
            'Compter sur l’ordre d’affichage d’une HashMap ou d’un HashSet : il dépend du hachage des clés, pas de l’ordre d’insertion.',
            'Écrire List<int> : les génériques n’acceptent que des objets, il faut List<Integer>.',
            'Comparer deux Integer avec == : au-delà de 127, deux objets égaux peuvent être différents en mémoire. Utilisez equals.',
            'Appeler get sur une clé absente d’une HashMap et utiliser le résultat : get renvoie null, ce qui provoque une NullPointerException. getOrDefault évite ce piège.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-langages', 'objectif-manipuler', 'etape-preparer', 'outil-java'],
        'variants' => [
            [
                'slug' => 'java-jdk',
                'language' => 'java',
                'libraries' => ['java.util'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier ExempleCollections.java : listes, ensembles et dictionnaires génériques.
import java.util.ArrayList;
import java.util.HashMap;
import java.util.HashSet;
import java.util.Iterator;
import java.util.List;
import java.util.Map;
import java.util.Set;

public class ExempleCollections {
    public static void main(String[] args) {
        // ArrayList : liste ordonnée, de taille variable, doublons autorisés.
        List<String> especes = new ArrayList<>();
        especes.add("setosa");
        especes.add("versicolor");
        especes.add("setosa");
        especes.add("virginica");
        System.out.println(especes + ", taille " + especes.size() + ", premier " + especes.get(0));

        // HashSet : ensemble sans doublon, ordre de parcours non garanti.
        Set<String> distinctes = new HashSet<>(especes);
        System.out.println("Espèces distinctes : " + distinctes.size());
        System.out.println("Contient setosa ? " + distinctes.contains("setosa"));

        // HashMap : associe une clé (l'espèce) à une valeur (son nombre d'apparitions).
        Map<String, Integer> comptes = new HashMap<>();
        for (String e : especes) {
            comptes.put(e, comptes.getOrDefault(e, 0) + 1);
        }
        for (Map.Entry<String, Integer> entree : comptes.entrySet()) {
            System.out.println(entree.getKey() + " : " + entree.getValue());
        }

        // Iterator : supprimer des éléments pendant le parcours, sans erreur.
        Iterator<String> it = especes.iterator();
        while (it.hasNext()) {
            if (it.next().equals("setosa")) {
                it.remove();
            }
        }
        System.out.println("Sans setosa : " + especes);
        // especes.add(3.5); ne compilerait pas : List<String> n'accepte que des String.
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Importer les collections', 'explanation' => 'Les collections se trouvent dans le paquet java.util. On importe à la fois les interfaces (List, Set, Map), qui décrivent ce que l’on peut faire, et les classes (ArrayList, HashSet, HashMap), qui sont les implémentations concrètes.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Une liste qui grandit', 'explanation' => 'La variable est déclarée avec l’interface List<String> et créée avec new ArrayList<>() : les chevrons vides (opérateur diamant) reprennent le type String de la déclaration. add ajoute à la fin, size donne le nombre d’éléments, get(0) lit le premier. Afficher une liste avec println donne son contenu entre crochets.', 'line_start' => 10, 'line_end' => 18],
                    ['title' => 'Un ensemble sans doublon', 'explanation' => 'new HashSet<>(especes) copie la liste dans un ensemble : le second setosa disparaît. contains répond très vite, même sur des millions d’éléments, car le HashSet range les valeurs selon leur code de hachage.', 'line_start' => 20, 'line_end' => 23],
                    ['title' => 'Compter avec une HashMap', 'explanation' => 'Pour chaque espèce, getOrDefault(e, 0) lit le compteur actuel, ou 0 si la clé n’existe pas encore, et put enregistre la nouvelle valeur. entrySet renvoie les paires clé, valeur ; Map.Entry donne accès à getKey et getValue. Le Integer est converti automatiquement depuis et vers int.', 'line_start' => 25, 'line_end' => 32],
                    ['title' => 'Parcourir avec un itérateur', 'explanation' => 'iterator() renvoie un curseur placé avant le premier élément. hasNext dit s’il reste des éléments, next avance et renvoie l’élément courant, remove supprime le dernier élément renvoyé. C’est la seule façon sûre de supprimer pendant un parcours. Depuis Java 8, especes.removeIf(s -> s.equals("setosa")) fait la même chose en une ligne.', 'line_start' => 34, 'line_end' => 41],
                    ['title' => 'Ce que garantissent les génériques', 'explanation' => 'La ligne en commentaire montre l’intérêt des génériques : ajouter un nombre dans une List<String> est refusé dès la compilation, au lieu de provoquer une erreur plus tard à l’exécution.', 'line_start' => 42, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'Type générique <String>', 'role' => 'Type des éléments de la collection, vérifié par le compilateur.', 'effect_if_increased' => 'Un type plus général (Object) accepte tout mais oblige à convertir à chaque lecture et retire la vérification.', 'starting_value' => 'Le type précis des éléments'],
                    ['name' => 'getOrDefault(clé, défaut)', 'role' => 'Lit la valeur d’une clé, ou renvoie la valeur par défaut si la clé est absente.', 'effect_if_increased' => 'Changer le défaut change le point de départ du compteur.', 'starting_value' => '0 pour un comptage'],
                    ['name' => 'Implémentation (HashMap, TreeMap, LinkedHashMap)', 'role' => 'Choix de la classe concrète derrière l’interface Map.', 'effect_if_increased' => 'TreeMap trie les clés (un peu plus lent), LinkedHashMap garde l’ordre d’insertion.', 'starting_value' => 'HashMap'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-exceptions-fichiers-csv',
        'title' => 'Exceptions et fichiers en Java : lire et écrire un CSV',
        'level' => 'intermediaire',
        'summary' => 'Lire iris.csv ligne à ligne, gérer les erreurs de lecture et les lignes mal formées avec try/catch, puis écrire un petit CSV de résumé avec try-with-resources.',
        'principle' => 'Une exception est un objet que Java lance (throw) quand une opération échoue : fichier absent, texte qui n’est pas un nombre, case de tableau inexistante. Si personne ne l’attrape, le programme s’arrête et affiche la pile d’appels. Un bloc try contient le code risqué, un bloc catch dit quoi faire si une exception d’un type donné survient. Java distingue les exceptions vérifiées (comme IOException, pour les fichiers), que le compilateur oblige à traiter ou à déclarer avec throws, et les exceptions d’exécution (comme NumberFormatException), qui signalent souvent des données inattendues. Le paquet java.nio.file fournit Files et Path pour lire et écrire des fichiers. La forme try-with-resources, try (ressource) { ... }, ferme automatiquement le fichier à la fin du bloc, même en cas d’erreur. Lire un CSV revient à lire des lignes, les découper sur le séparateur avec split, puis convertir chaque champ dans le bon type.',
        'when_to_use' => [
            'Vous devez lire ou écrire un fichier texte ou CSV dans un programme Java, en contrôlant ce qui se passe si le fichier manque.',
            'Vos données contiennent peut-être des lignes abîmées et vous voulez les compter et les ignorer au lieu d’arrêter tout le traitement.',
            'Vous écrivez un fichier et voulez être sûr qu’il sera fermé (donc complètement écrit) quoi qu’il arrive.',
        ],
        'when_to_avoid' => [
            'Pour un CSV avec des champs entre guillemets qui contiennent des virgules : split(",") se trompe, utilisez une bibliothèque comme Apache Commons CSV ou OpenCSV.',
            'Pour un fichier de plusieurs gigaoctets : readAllLines charge tout en mémoire, préférez Files.lines ou un BufferedReader lu ligne à ligne.',
            'Pour masquer une erreur sans la traiter : un catch vide cache les problèmes. Comptez, journalisez ou relancez l’exception.',
        ],
        'result_reading' => 'Le programme affiche une ligne par espèce, dans l’ordre alphabétique grâce au TreeMap, au format CSV : nom, effectif, moyenne de la longueur des pétales. Sur le fichier iris.csv de Data Forum, vous devez retrouver 50 fleurs par espèce et les moyennes classiques du jeu iris, environ 1.462 pour setosa, 4.260 pour versicolor et 5.552 pour virginica (le point décimal est imposé par Locale.ROOT, pour que le CSV reste lisible par tous les logiciels). La dernière ligne indique 0 ligne ignorée si le fichier est propre. Un fichier resume_iris.csv de quatre lignes (en-tête compris) est créé dans le dossier courant. Si vous lisez « Lecture impossible : iris.csv », le fichier n’est pas dans le dossier d’où vous lancez java.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire un catch (Exception e) {} vide : toutes les erreurs disparaissent en silence et les résultats deviennent faux sans que vous le sachiez.',
            'Oublier de sauter la ligne d’en-tête : Double.parseDouble("longueur_petale") lève une NumberFormatException sur la première ligne.',
            'Ouvrir un fichier en écriture sans le fermer : une partie du contenu peut rester en mémoire tampon et ne jamais être écrite. Utilisez try-with-resources.',
            'Formater des décimales avec la langue du système : sur un poste français, String.format écrit 1,462, ce qui casse un CSV séparé par des virgules. Précisez Locale.ROOT.',
            'Lancer le programme depuis un autre dossier que celui du CSV : un chemin relatif est résolu depuis le dossier courant, pas depuis celui du fichier .java.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'objectif-manipuler', 'etape-charger', 'outil-java'],
        'variants' => [
            [
                'slug' => 'java-jdk',
                'language' => 'java',
                'libraries' => ['java.nio.file', 'java.util'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier LireIris.java : lire iris.csv, calculer une moyenne par espèce, écrire un résumé.
import java.io.BufferedWriter;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.Locale;
import java.util.Map;
import java.util.TreeMap;

public class LireIris {
    public static void main(String[] args) {
        Map<String, double[]> cumul = new TreeMap<>();   // espèce : {somme, effectif}
        int ignorees = 0;
        try {
            var lignes = Files.readAllLines(Path.of("iris.csv"));
            for (String ligne : lignes.subList(1, lignes.size())) {   // saute l'en-tête
                String[] champs = ligne.split(",");
                try {
                    double valeur = Double.parseDouble(champs[2]);   // longueur_petale
                    double[] c = cumul.computeIfAbsent(champs[4], k -> new double[2]);
                    c[0] += valeur;
                    c[1] += 1;
                } catch (NumberFormatException | ArrayIndexOutOfBoundsException e) {
                    ignorees++;                                  // ligne mal formée : comptée puis ignorée
                }
            }
        } catch (IOException e) {
            System.err.println("Lecture impossible : " + e.getMessage());
            return;
        }
        // try-with-resources : le fichier est fermé automatiquement, même en cas d'erreur.
        try (BufferedWriter sortie = Files.newBufferedWriter(Path.of("resume_iris.csv"))) {
            sortie.write("espece,effectif,moyenne_longueur_petale" + System.lineSeparator());
            for (Map.Entry<String, double[]> e : cumul.entrySet()) {
                double[] c = e.getValue();
                String ligne = String.format(Locale.ROOT, "%s,%d,%.3f", e.getKey(), (int) c[1], c[0] / c[1]);
                sortie.write(ligne + System.lineSeparator());
                System.out.println(ligne);
            }
        } catch (IOException e) {
            System.err.println("Écriture impossible : " + e.getMessage());
        }
        System.out.println("Lignes ignorées : " + ignorees);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Importer les outils de fichiers', 'explanation' => 'Files et Path (paquet java.nio.file) servent à désigner et lire des fichiers. IOException est l’exception lancée en cas de problème d’entrée-sortie. TreeMap est une Map dont les clés restent triées, et Locale permet de fixer le format des nombres.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Préparer les accumulateurs', 'explanation' => 'cumul associe à chaque espèce un petit tableau de deux cases : la somme des longueurs et le nombre de fleurs. ignorees comptera les lignes impossibles à lire. Ces variables sont déclarées hors du try pour rester utilisables après.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Lire le fichier', 'explanation' => 'Files.readAllLines lit tout le fichier et renvoie une liste de lignes ; var laisse le compilateur déduire le type (List<String>). Cette méthode peut lancer une IOException, d’où le try. subList(1, size) saute la première ligne, l’en-tête. split(",") découpe chaque ligne en un tableau de champs.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Un try par ligne pour les données abîmées', 'explanation' => 'Le try intérieur protège le traitement d’une seule ligne. Double.parseDouble convertit le texte en nombre et lance une NumberFormatException si le texte n’est pas un nombre ; une ligne trop courte provoque une ArrayIndexOutOfBoundsException. Le catch multiple (avec |) attrape les deux, compte la ligne et passe à la suivante. computeIfAbsent crée le tableau de l’espèce la première fois qu’on la rencontre.', 'line_start' => 18, 'line_end' => 26],
                    ['title' => 'Traiter l’échec de lecture', 'explanation' => 'Si le fichier est absent ou illisible, le catch extérieur affiche le message sur la sortie d’erreur (System.err) et return arrête main proprement, sans écrire de résumé faux.', 'line_start' => 27, 'line_end' => 30],
                    ['title' => 'Écrire le résumé avec try-with-resources', 'explanation' => 'La ressource déclarée entre les parenthèses du try (le BufferedWriter) est fermée automatiquement à la fin du bloc. On écrit l’en-tête puis une ligne par espèce. String.format avec Locale.ROOT impose le point décimal ; %d écrit un entier, %.3f un décimal à 3 chiffres. System.lineSeparator() ajoute le saut de ligne du système.', 'line_start' => 31, 'line_end' => 42],
                    ['title' => 'Afficher le bilan', 'explanation' => 'Le nombre de lignes ignorées est affiché à la fin : c’est un contrôle simple de la qualité des données. Une valeur différente de 0 doit vous pousser à ouvrir le fichier.', 'line_start' => 43, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'Path.of("iris.csv")', 'role' => 'Chemin du fichier à lire, relatif au dossier courant.', 'effect_if_increased' => 'Un chemin absolu fonctionne quel que soit le dossier de lancement, mais rend le programme moins portable.', 'starting_value' => 'iris.csv dans le dossier de lancement'],
                    ['name' => 'split(",")', 'role' => 'Séparateur utilisé pour découper chaque ligne.', 'effect_if_increased' => 'Pour un CSV français séparé par des points-virgules, utilisez split(";").', 'starting_value' => '","'],
                    ['name' => 'Locale.ROOT', 'role' => 'Format neutre des nombres (point décimal) pour String.format.', 'effect_if_increased' => 'Locale.FRANCE écrirait des virgules décimales, à réserver à un affichage pour des lecteurs français.', 'starting_value' => 'Locale.ROOT pour un fichier de données'],
                    ['name' => 'Exceptions attrapées', 'role' => 'Types d’erreurs traités par chaque catch.', 'effect_if_increased' => 'Attraper Exception, plus large, masquerait aussi de vraies erreurs de programmation.', 'starting_value' => 'Les types précis attendus'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-streams-lambdas',
        'title' => 'Streams et lambdas en Java : filtrer, transformer, agréger',
        'level' => 'intermediaire',
        'summary' => 'Charger iris.csv dans une liste de records, puis filtrer, transformer, trier et agréger par espèce avec l’API Stream et des expressions lambda.',
        'principle' => 'Un stream (flux) est une suite d’éléments sur laquelle on enchaîne des opérations, à la manière d’un pipeline dplyr ou d’une chaîne de méthodes pandas. Les opérations intermédiaires (filter pour garder, map pour transformer, sorted pour trier, limit pour couper) renvoient un nouveau stream et ne calculent rien tant qu’une opération terminale (count, toList, average, collect) n’est pas appelée. Une lambda est une petite fonction anonyme écrite en ligne : f -> f.longueurPetale() > 5.0 reçoit une fleur f et renvoie vrai ou faux. Une référence de méthode comme Fleur::espece est un raccourci pour la lambda f -> f.espece(). Collectors.groupingBy regroupe les éléments par clé et applique un résumé dans chaque groupe, comme un GROUP BY en SQL. Un record est une classe de données immuable déclarée en une ligne, idéale pour représenter une ligne de tableau.',
        'when_to_use' => [
            'Vous devez filtrer, transformer et résumer une collection en Java, en quelques lignes lisibles plutôt qu’avec des boucles imbriquées.',
            'Vous voulez des agrégats par groupe (moyenne, comptage, somme) sur des objets en mémoire.',
            'Vous préparez la lecture de code Spark en Java ou Scala, dont la logique (map, filter, reduce) est la même.',
        ],
        'when_to_avoid' => [
            'Pour une boucle avec beaucoup d’effets de bord (écriture dans des variables extérieures) : une boucle for classique est plus claire, et une lambda ne peut pas modifier une variable locale.',
            'Pour un calcul statistique complet sur un tableau de données : pandas ou dplyr restent plus simples et plus riches.',
            'Pour gagner en vitesse sur de petites collections : un stream n’est pas plus rapide qu’une boucle, et parallelStream n’aide que sur de gros volumes.',
        ],
        'result_reading' => 'La sortie compte cinq lignes de résultats. La première donne le nombre de fleurs dont le pétale dépasse 5 cm : ce sont presque toutes des virginica, avec quelques versicolor. La deuxième donne la surface moyenne approchée des pétales (longueur fois largeur), en centimètres carrés, avec la virgule décimale si votre système est en français. Viennent ensuite trois lignes par ordre alphabétique (setosa, versicolor, virginica) avec la longueur moyenne des pétales, qui doit valoir environ 1,462, 4,260 et 5,552, comme dans la fiche sur les fichiers CSV. La dernière ligne affiche une liste de trois valeurs décroissantes, les plus longs pétales du jeu (autour de 6,7 à 6,9 cm). Si le programme s’arrête sur une NumberFormatException, la ligne d’en-tête n’a pas été sautée ou le fichier contient une ligne vide.',
        'report_sentence' => null,
        'common_errors' => [
            'Réutiliser un stream déjà consommé : un stream ne se parcourt qu’une fois, Java lève une IllegalStateException. Recréez-le avec fleurs.stream().',
            'Oublier l’opération terminale : sans count, toList ou collect, aucune opération intermédiaire n’est exécutée.',
            'Modifier une variable locale dans une lambda (compteur++) : interdit, les variables capturées doivent être effectivement finales. Utilisez count ou un collecteur.',
            'Utiliser average() sans traiter le cas vide : average renvoie un OptionalDouble, qu’il faut lire avec orElse ou getAsDouble.',
            'Laisser ouvert le stream renvoyé par Files.lines : il garde le fichier ouvert. Placez-le dans un try-with-resources.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'objectif-manipuler', 'objectif-decrire', 'etape-preparer', 'outil-java'],
        'variants' => [
            [
                'slug' => 'java-jdk',
                'language' => 'java',
                'libraries' => ['java.util.stream'],
                'target_versions' => ['Java 21 (OpenJDK)'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier StreamsIris.java : filtrer, transformer et agréger avec les streams.
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.Comparator;
import java.util.List;
import java.util.Map;
import java.util.TreeMap;
import java.util.stream.Collectors;

public class StreamsIris {
    // Un record : petite classe de données immuable, déclarée en une ligne.
    record Fleur(double longueurPetale, double largeurPetale, String espece) {}

    public static void main(String[] args) throws IOException {
        List<Fleur> fleurs;
        try (var lignes = Files.lines(Path.of("iris.csv"))) {
            fleurs = lignes.skip(1)                                  // saute l'en-tête
                .map(l -> l.split(","))
                .map(c -> new Fleur(Double.parseDouble(c[2]), Double.parseDouble(c[3]), c[4]))
                .toList();
        }

        // filter puis count : combien de fleurs ont un pétale de plus de 5 cm ?
        long grandes = fleurs.stream().filter(f -> f.longueurPetale() > 5.0).count();
        System.out.println("Pétales de plus de 5 cm : " + grandes);

        // mapToDouble puis average : moyenne d'une variable calculée.
        double surfaceMoyenne = fleurs.stream()
            .mapToDouble(f -> f.longueurPetale() * f.largeurPetale())
            .average().orElse(Double.NaN);
        System.out.printf("Surface moyenne (longueur x largeur) : %.2f%n", surfaceMoyenne);

        // groupingBy : une moyenne par espèce, dans un TreeMap trié par nom.
        Map<String, Double> moyennes = fleurs.stream().collect(Collectors.groupingBy(
            Fleur::espece, TreeMap::new, Collectors.averagingDouble(Fleur::longueurPetale)));
        moyennes.forEach((espece, moy) -> System.out.printf("%s : %.3f%n", espece, moy));

        // map, sorted, limit : les trois plus longs pétales.
        List<Double> top3 = fleurs.stream().map(Fleur::longueurPetale)
            .sorted(Comparator.reverseOrder()).limit(3).toList();
        System.out.println("Trois plus longs pétales : " + top3);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Les imports', 'explanation' => 'Collectors (paquet java.util.stream) fournit les résumés utilisés avec collect. Comparator sert à définir un ordre de tri. Les autres imports concernent la lecture du fichier et les collections.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Un record pour une ligne de données', 'explanation' => 'record Fleur(...) crée en une ligne une classe avec trois attributs privés et finaux, un constructeur, des accesseurs longueurPetale(), largeurPetale(), espece(), ainsi que equals et toString. Les records existent depuis Java 16.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Charger le CSV avec un stream', 'explanation' => 'Files.lines renvoie un stream de lignes, lu au fur et à mesure ; le try-with-resources le ferme à la fin. skip(1) saute l’en-tête, le premier map découpe chaque ligne, le second crée une Fleur à partir des colonnes 2, 3 et 4 (longueur et largeur du pétale, espèce). toList() est l’opération terminale qui déclenche la lecture et renvoie une liste non modifiable. throws IOException dans la signature de main laisse remonter une erreur de lecture.', 'line_start' => 15, 'line_end' => 22],
                    ['title' => 'Filtrer et compter', 'explanation' => 'fleurs.stream() crée un nouveau stream à partir de la liste. filter garde les éléments pour lesquels la lambda renvoie true, count les compte et renvoie un long.', 'line_start' => 24, 'line_end' => 26],
                    ['title' => 'Transformer et moyenner', 'explanation' => 'mapToDouble transforme chaque fleur en un nombre (la surface approchée du pétale) et donne un stream de double, qui dispose de average, sum, max. average renvoie un OptionalDouble, vide si le stream est vide : orElse(Double.NaN) fournit une valeur dans ce cas.', 'line_start' => 28, 'line_end' => 32],
                    ['title' => 'Regrouper et résumer', 'explanation' => 'Collectors.groupingBy prend trois arguments : la clé de regroupement (Fleur::espece), la Map à remplir (TreeMap::new, pour un ordre alphabétique) et le résumé calculé dans chaque groupe (averagingDouble de la longueur). forEach parcourt ensuite la Map avec une lambda à deux paramètres, la clé et la valeur.', 'line_start' => 34, 'line_end' => 37],
                    ['title' => 'Trier et garder les premiers', 'explanation' => 'map(Fleur::longueurPetale) ne garde que les longueurs, sorted(Comparator.reverseOrder()) les trie de la plus grande à la plus petite, limit(3) garde les trois premières. L’ordre des opérations compte : limit avant sorted donnerait trois valeurs quelconques.', 'line_start' => 39, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'filter(prédicat)', 'role' => 'Garde les éléments pour lesquels la lambda renvoie true.', 'effect_if_increased' => 'Un seuil plus élevé dans le prédicat garde moins de fleurs.', 'starting_value' => 'f -> f.longueurPetale() > 5.0'],
                    ['name' => 'groupingBy(clé, fabrique, collecteur)', 'role' => 'Regroupe par clé et applique un résumé dans chaque groupe.', 'effect_if_increased' => 'Remplacer averagingDouble par counting() ou summingDouble change le résumé ; sans fabrique, l’ordre des groupes n’est pas garanti.', 'starting_value' => 'Fleur::espece, TreeMap::new, averagingDouble'],
                    ['name' => 'limit(n)', 'role' => 'Nombre maximal d’éléments gardés.', 'effect_if_increased' => 'Une valeur plus grande renvoie plus de valeurs dans le classement.', 'starting_value' => '3'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-jdbc-requetes-preparees',
        'title' => 'Accès aux bases de données en Java avec JDBC : requêtes préparées',
        'level' => 'intermediaire',
        'summary' => 'Se connecter à une base SQL depuis Java avec JDBC, exécuter des requêtes préparées avec paramètres, lire un ResultSet et encadrer une écriture dans une transaction.',
        'principle' => 'JDBC (Java Database Connectivity) est l’interface standard de Java pour parler à une base de données relationnelle. Le code reste le même quelle que soit la base : seul le pilote (driver, un fichier JAR fourni par l’éditeur) et l’adresse de connexion changent, par exemple jdbc:sqlite:boutique.db ou jdbc:postgresql://localhost:5432/boutique. DriverManager ouvre une Connection ; une PreparedStatement contient une requête SQL avec des points d’interrogation, remplacés ensuite par des valeurs avec setString, setDouble ou setInt. Cette séparation entre la requête et les valeurs protège contre l’injection SQL et permet de réutiliser la même requête. executeQuery renvoie un ResultSet, que l’on parcourt ligne par ligne avec next ; executeUpdate renvoie le nombre de lignes modifiées. Par défaut chaque instruction est validée aussitôt (autocommit) ; en le désactivant, on regroupe plusieurs écritures dans une transaction que l’on valide (commit) ou annule (rollback). La fiche reprend la base de la boutique créée dans les fiches SQL.',
        'when_to_use' => [
            'Une application Java doit lire ou écrire dans une base SQL (PostgreSQL, MySQL, SQLite, Oracle).',
            'Une requête doit être exécutée de nombreuses fois avec des valeurs différentes (seuils, identifiants, dates).',
            'Plusieurs écritures doivent réussir ou échouer ensemble, par exemple débiter un stock et enregistrer une commande.',
        ],
        'when_to_avoid' => [
            'Pour une analyse exploratoire : interrogez la base depuis Python ou R (pandas, DBI), plus rapides à manipuler ensuite.',
            'Pour une application qui manipule de nombreuses tables liées : un outil de correspondance objet-relationnel comme JPA (Hibernate) ou jOOQ évite beaucoup de code répétitif.',
            'Pour construire une requête en collant des chaînes saisies par l’utilisateur : c’est la porte ouverte à l’injection SQL, utilisez toujours des paramètres.',
        ],
        'result_reading' => 'Avec les données de la boutique, la première requête (seuil 15) doit lister trois commandes, de la plus chère à la moins chère : n° 6 (28,00), n° 3 (16,80) et n° 2 (16,00). La seconde (seuil 25) n’en garde qu’une, la n° 6. Le séparateur décimal affiché suit la langue du système. La dernière ligne indique « Produits modifiés : 2 » (le Savon et le Shampoing, de catégorie Hygiène) ; comme la transaction est annulée par rollback, les prix restent inchangés dans la base, ce que vous pouvez vérifier en relançant le programme. Si vous lisez « No suitable driver found », le JAR du pilote n’est pas dans le classpath. Si la requête ne renvoie rien, vérifiez que boutique.db est dans le dossier de lancement : SQLite crée sinon une base vide sans prévenir, et la requête échoue avec « no such table ».',
        'report_sentence' => null,
        'common_errors' => [
            'Concaténer une valeur dans la requête ("... WHERE ville = \'" + ville + "\'") : injection SQL possible et requête recompilée à chaque appel. Utilisez ? et setString.',
            'Oublier de fermer Connection, PreparedStatement et ResultSet : les connexions s’épuisent sur un serveur. Le try-with-resources les ferme pour vous.',
            'Numéroter les paramètres à partir de 0 : en JDBC, le premier ? a l’indice 1.',
            'Lire une colonne avant d’appeler rs.next() : le curseur est placé avant la première ligne, il faut d’abord avancer.',
            'Désactiver l’autocommit sans jamais appeler commit : toutes les écritures sont perdues à la fermeture de la connexion.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-bases-donnees', 'objectif-stocker-requeter', 'etape-charger', 'outil-java', 'outil-jdbc', 'outil-sql'],
        'variants' => [
            [
                'slug' => 'java-jdbc',
                'language' => 'java',
                'libraries' => ['java.sql (JDBC)', 'sqlite-jdbc'],
                'target_versions' => ['Java 21 (OpenJDK)', 'sqlite-jdbc 3.46', 'PostgreSQL JDBC 42.7'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier RequetesBoutique.java : interroger la base boutique.db des fiches SQL avec JDBC.
import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;

public class RequetesBoutique {
    public static void main(String[] args) {
        String url = "jdbc:sqlite:boutique.db";   // PostgreSQL : jdbc:postgresql://localhost:5432/boutique
        String sql = "SELECT id_commande, montant FROM commandes WHERE montant >= ? ORDER BY montant DESC";

        // try-with-resources : la connexion et la requête sont fermées automatiquement.
        try (Connection con = DriverManager.getConnection(url);
             PreparedStatement req = con.prepareStatement(sql)) {
            for (double seuil : new double[] {15.0, 25.0}) {
                req.setDouble(1, seuil);             // remplace le premier ? par la valeur
                try (ResultSet rs = req.executeQuery()) {
                    System.out.println("Commandes d'au moins " + seuil + " euros :");
                    while (rs.next()) {              // une itération par ligne du résultat
                        System.out.printf("  n° %d : %.2f%n", rs.getInt("id_commande"), rs.getDouble("montant"));
                    }
                }
            }

            // Écriture dans une transaction, annulée ici pour laisser la base intacte.
            con.setAutoCommit(false);
            try (PreparedStatement maj = con.prepareStatement(
                    "UPDATE produits SET prix = prix * ? WHERE categorie = ?")) {
                maj.setDouble(1, 1.10);
                maj.setString(2, "Hygiène");
                int nb = maj.executeUpdate();        // nombre de lignes modifiées
                System.out.println("Produits modifiés : " + nb);
            }
            con.rollback();                          // con.commit() aurait validé la hausse
        } catch (SQLException e) {
            System.err.println("Erreur SQL : " + e.getMessage());
        }
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Importer l’API JDBC', 'explanation' => 'Les interfaces Connection, PreparedStatement et ResultSet font partie du JDK (paquet java.sql). Le code n’importe aucune classe du pilote : celui-ci est trouvé automatiquement s’il est dans le classpath, par exemple grâce à la dépendance org.xerial:sqlite-jdbc d’un projet Maven (fiche suivante), qui apporte aussi ses propres dépendances.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'L’adresse de la base et la requête', 'explanation' => 'L’URL JDBC commence par jdbc:, suivi du type de base et de son emplacement. Pour PostgreSQL, il suffirait de changer l’URL (et d’ajouter utilisateur et mot de passe à getConnection) : le reste du code est identique. La requête contient un ? à l’endroit où viendra la valeur du seuil.', 'line_start' => 8, 'line_end' => 11],
                    ['title' => 'Ouvrir la connexion', 'explanation' => 'Le try-with-resources déclare deux ressources séparées par un point-virgule : la connexion, puis la requête préparée. Elles seront fermées dans l’ordre inverse à la fin du bloc. prepareStatement envoie la requête à la base, qui la vérifie et prépare son plan d’exécution une seule fois.', 'line_start' => 13, 'line_end' => 15],
                    ['title' => 'Exécuter avec différents paramètres', 'explanation' => 'La boucle réutilise la même requête préparée pour deux seuils. setDouble(1, seuil) remplit le premier ? (la numérotation commence à 1). executeQuery renvoie un ResultSet, lui aussi fermé automatiquement. rs.next() avance d’une ligne et renvoie false quand il n’y en a plus ; getInt et getDouble lisent une colonne par son nom.', 'line_start' => 16, 'line_end' => 24],
                    ['title' => 'Écrire dans une transaction', 'explanation' => 'setAutoCommit(false) ouvre une transaction : les modifications suivantes ne sont pas définitives. La requête UPDATE augmente de 10 % le prix des produits d’hygiène ; executeUpdate renvoie le nombre de lignes touchées. rollback annule tout, ce qui laisse la base intacte pour les autres fiches ; dans un vrai programme, on appellerait commit après avoir vérifié que tout s’est bien passé.', 'line_start' => 26, 'line_end' => 35],
                    ['title' => 'Traiter les erreurs SQL', 'explanation' => 'Toutes les méthodes JDBC peuvent lancer une SQLException (table absente, erreur de syntaxe, connexion refusée). Le catch affiche le message renvoyé par la base sur la sortie d’erreur. Les accolades suivantes ferment main puis la classe.', 'line_start' => 36, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'url', 'role' => 'Adresse JDBC de la base : type de base et emplacement.', 'effect_if_increased' => 'Changer d’URL (et de pilote) suffit à passer de SQLite à PostgreSQL ou MySQL.', 'starting_value' => 'jdbc:sqlite:boutique.db'],
                    ['name' => 'setDouble(indice, valeur)', 'role' => 'Remplit le ? numéro indice avec une valeur décimale.', 'effect_if_increased' => 'Un seuil plus élevé renvoie moins de commandes.', 'starting_value' => '15.0'],
                    ['name' => 'setAutoCommit', 'role' => 'Active ou désactive la validation automatique de chaque instruction.', 'effect_if_increased' => 'Avec false, rien n’est écrit tant que commit n’est pas appelé.', 'starting_value' => 'true par défaut ; false pour une transaction'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'java-projet-maven',
        'title' => 'Projet Maven : dépendances, compilation et création d’un JAR',
        'level' => 'intermediaire',
        'summary' => 'Organiser un programme Java en projet Maven : déclarer une dépendance dans pom.xml, compiler, empaqueter un JAR exécutable et le lancer sur iris.csv.',
        'principle' => 'Dès qu’un programme Java utilise une bibliothèque externe, il faut la télécharger, la mettre dans le classpath et l’emporter avec le programme. Maven automatise ces tâches. Le fichier pom.xml (Project Object Model) décrit le projet : ses coordonnées (groupId, artifactId, version), la version de Java visée et la liste des dépendances. Maven télécharge chaque dépendance depuis le dépôt central (Maven Central), avec ses propres dépendances (dites transitives), et les range dans un cache local (~/.m2). Il impose aussi une structure de dossiers : le code dans src/main/java, les tests dans src/test/java, les résultats dans target. Les commandes suivent un cycle de vie : mvn compile compile, mvn test lance les tests, mvn package crée le JAR (Java ARchive, une archive de classes). Avec le plugin shade, le JAR contient aussi les dépendances et se lance avec java -jar, sur n’importe quelle machine qui a Java. C’est aussi la façon habituelle de construire un JAR pour Hadoop ou Spark.',
        'when_to_use' => [
            'Votre programme dépend d’une bibliothèque externe (pilote JDBC, Apache Commons, client Hadoop) et doit se compiler pareil sur toutes les machines.',
            'Vous devez livrer un JAR exécutable à une équipe ou le soumettre à un cluster Hadoop ou Spark.',
            'Vous travaillez à plusieurs sur un projet Java et voulez des versions de dépendances figées et partagées.',
        ],
        'when_to_avoid' => [
            'Pour un essai d’un seul fichier sans dépendance : java Fichier.java suffit, sans projet.',
            'Si votre équipe utilise déjà Gradle : il remplit le même rôle avec une autre syntaxe, inutile de mélanger les deux.',
            'Sur une machine sans accès à Internet ni dépôt d’entreprise : Maven ne peut pas télécharger les dépendances au premier lancement.',
        ],
        'result_reading' => 'mvn -v affiche les versions de Maven et du JDK utilisé ; vérifiez que c’est bien Java 21. mvn dependency:tree affiche l’arbre des dépendances, ici une seule ligne pour commons-math3. mvn package affiche une suite d’étapes ([INFO] Compiling, Building jar, Including ... in the shaded jar) et se termine par BUILD SUCCESS ; le fichier target/stats-iris-1.0.jar est alors créé. Le programme affiche ensuite cinq lignes sur la longueur des pétales d’iris : effectif 150, moyenne autour de 3,758, écart-type autour de 1,765, médiane 4,35, minimum 1 et maximum 6,9 (valeurs connues du jeu iris). Si vous lisez BUILD FAILURE, la ligne [ERROR] juste au-dessus indique la cause : souvent une version de dépendance introuvable ou une erreur de compilation. « no main manifest attribute » signifie que mainClass n’est pas déclarée dans le plugin shade.',
        'report_sentence' => null,
        'common_errors' => [
            'Placer le fichier .java ailleurs que dans src/main/java/ suivi du chemin du paquet : Maven ne le compile pas et le JAR est vide.',
            'Lancer le JAR simple au lieu du JAR shadé, ou oublier le plugin shade : java -jar échoue avec NoClassDefFoundError car la dépendance n’est pas incluse.',
            'Écrire une version de dépendance qui n’existe pas : BUILD FAILURE avec « Could not resolve dependencies ». Vérifiez la version exacte sur Maven Central.',
            'Oublier maven.compiler.release : Maven compile alors pour une ancienne version de Java et refuse les records ou var.',
            'Ajouter un JAR à la main dans un dossier lib au lieu de le déclarer dans pom.xml : le projet ne se compile plus sur une autre machine.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'objectif-industrialiser', 'etape-deployer', 'outil-java', 'outil-maven'],
        'variants' => [
            [
                'slug' => 'bash-maven',
                'language' => 'bash',
                'libraries' => ['Maven', 'maven-shade-plugin', 'commons-math3'],
                'target_versions' => ['Java 21 (OpenJDK)', 'Maven 3.9', 'maven-shade-plugin 3.6.0', 'commons-math3 3.6.1'],
                'executed' => false,
                'code' => <<<'BASH'
# Structure imposée par Maven (convention plutôt que configuration) :
#   pom.xml  et  src/main/java/fr/dataforum/StatsIris.java
mkdir -p src/main/java/fr/dataforum
cat > pom.xml <<'EOF'
<project xmlns="http://maven.apache.org/POM/4.0.0">
  <modelVersion>4.0.0</modelVersion>
  <groupId>fr.dataforum</groupId>
  <artifactId>stats-iris</artifactId>
  <version>1.0</version>
  <properties>
    <maven.compiler.release>21</maven.compiler.release>
    <project.build.sourceEncoding>UTF-8</project.build.sourceEncoding>
  </properties>
  <dependencies>
    <dependency>
      <groupId>org.apache.commons</groupId>
      <artifactId>commons-math3</artifactId>
      <version>3.6.1</version>
    </dependency>
  </dependencies>
  <build><plugins><plugin>
    <artifactId>maven-shade-plugin</artifactId>
    <version>3.6.0</version>
    <executions><execution>
      <phase>package</phase>
      <goals><goal>shade</goal></goals>
      <configuration><transformers>
        <transformer implementation="org.apache.maven.plugins.shade.resource.ManifestResourceTransformer">
          <mainClass>fr.dataforum.StatsIris</mainClass>
        </transformer>
      </transformers></configuration>
    </execution></executions>
  </plugin></plugins></build>
</project>
EOF

mvn -v                    # versions de Maven et du JDK utilisé
mvn dependency:tree       # dépendances téléchargées (directes et transitives)
mvn package               # compile, lance les tests, crée le JAR dans target/
java -jar target/stats-iris-1.0.jar iris.csv
BASH,
                'explanations' => [
                    ['title' => 'Créer la structure du projet', 'explanation' => 'Maven attend le code source dans src/main/java, suivi des dossiers du paquet (fr/dataforum pour le paquet fr.dataforum). mkdir -p crée toute l’arborescence d’un coup. cat > pom.xml <<\'EOF\' écrit dans pom.xml tout le texte qui suit, jusqu’à la ligne EOF ; vous pouvez aussi créer ce fichier avec un éditeur.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Les coordonnées du projet', 'explanation' => 'groupId identifie l’organisation (souvent un nom de domaine inversé), artifactId le projet, version sa version. Ensemble, ils forment l’identifiant unique du JAR produit, nommé artifactId-version.jar.', 'line_start' => 5, 'line_end' => 9],
                    ['title' => 'Les propriétés', 'explanation' => 'maven.compiler.release fixe la version de Java ciblée par le compilateur (21, pour pouvoir utiliser records et var). sourceEncoding en UTF-8 évite les problèmes d’accents dans les chaînes du code.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Déclarer une dépendance', 'explanation' => 'Chaque dépendance est décrite par ses trois coordonnées, que l’on trouve sur Maven Central. Ici commons-math3, une bibliothèque de statistiques et d’algèbre linéaire d’Apache. Maven la télécharge au premier lancement, avec ses dépendances transitives, et la met dans le classpath de compilation.', 'line_start' => 14, 'line_end' => 20],
                    ['title' => 'Le plugin shade pour un JAR autonome', 'explanation' => 'Par défaut, mvn package crée un JAR qui ne contient que vos classes. Le plugin shade, attaché à la phase package, y ajoute les classes des dépendances. Le transformateur ManifestResourceTransformer écrit dans le manifeste du JAR la classe principale (mainClass), ce qui permet de lancer le JAR avec java -jar sans préciser de classe.', 'line_start' => 21, 'line_end' => 35],
                    ['title' => 'Les commandes Maven', 'explanation' => 'mvn -v vérifie l’installation. mvn dependency:tree affiche toutes les dépendances résolues. mvn package enchaîne les phases du cycle de vie (validation, compilation, tests, empaquetage) et s’arrête à la première erreur. java -jar lance enfin le JAR produit dans target, avec iris.csv comme argument.', 'line_start' => 37, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'maven.compiler.release', 'role' => 'Version de Java visée à la compilation.', 'effect_if_increased' => 'Une version plus récente permet de nouvelles syntaxes mais exige un JDK au moins aussi récent pour exécuter le JAR.', 'starting_value' => '21'],
                    ['name' => '<dependency>', 'role' => 'Bibliothèque externe identifiée par groupId, artifactId et version.', 'effect_if_increased' => 'Chaque dépendance ajoutée grossit le JAR shadé et peut entrer en conflit de version avec une autre.', 'starting_value' => 'Les seules bibliothèques réellement utilisées'],
                    ['name' => '<scope>', 'role' => 'Portée d’une dépendance (non utilisée ici) : compile par défaut, test pour les tests, provided si l’environnement la fournit déjà.', 'effect_if_increased' => 'provided est le bon choix pour les bibliothèques Hadoop ou Spark, déjà présentes sur le cluster.', 'starting_value' => 'compile (valeur par défaut)'],
                    ['name' => 'mainClass', 'role' => 'Classe dont la méthode main est lancée par java -jar.', 'effect_if_increased' => 'Une classe inexistante provoque une ClassNotFoundException au lancement.', 'starting_value' => 'fr.dataforum.StatsIris'],
                ],
            ],
            [
                'slug' => 'java-maven',
                'language' => 'java',
                'libraries' => ['commons-math3'],
                'target_versions' => ['Java 21 (OpenJDK)', 'commons-math3 3.6.1'],
                'executed' => false,
                'code' => <<<'JAVA'
// src/main/java/fr/dataforum/StatsIris.java
package fr.dataforum;

import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.List;
import org.apache.commons.math3.stat.descriptive.DescriptiveStatistics;

public class StatsIris {
    public static void main(String[] args) throws IOException {
        // Chemin du CSV passé en argument : java -jar stats-iris-1.0.jar iris.csv
        Path fichier = Path.of(args.length > 0 ? args[0] : "iris.csv");
        List<String> lignes = Files.readAllLines(fichier);

        // DescriptiveStatistics vient de la dépendance commons-math3 déclarée dans pom.xml.
        DescriptiveStatistics stats = new DescriptiveStatistics();
        for (String ligne : lignes.subList(1, lignes.size())) {
            stats.addValue(Double.parseDouble(ligne.split(",")[2]));   // longueur_petale
        }

        System.out.println("Effectif : " + stats.getN());
        System.out.printf("Moyenne : %.3f%n", stats.getMean());
        System.out.printf("Écart-type : %.3f%n", stats.getStandardDeviation());
        System.out.printf("Médiane : %.3f%n", stats.getPercentile(50));
        System.out.printf("Min : %.3f ; max : %.3f%n", stats.getMin(), stats.getMax());
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Le paquet', 'explanation' => 'package fr.dataforum range la classe dans un paquet, ce qui évite les conflits de noms entre projets. Le chemin du fichier doit refléter ce paquet : src/main/java/fr/dataforum/StatsIris.java. Le nom complet de la classe devient fr.dataforum.StatsIris, celui déclaré dans mainClass.', 'line_start' => 1, 'line_end' => 2],
                    ['title' => 'Les imports', 'explanation' => 'Les quatre premiers imports viennent du JDK. Le dernier vient de commons-math3 : il ne compile que si la dépendance est déclarée dans pom.xml, ce qui montre le rôle de Maven.', 'line_start' => 4, 'line_end' => 8],
                    ['title' => 'Lire l’argument et le fichier', 'explanation' => 'args contient les arguments donnés après le nom du JAR. L’expression conditionnelle (condition ? a : b) prend le premier argument s’il existe, sinon iris.csv. readAllLines lit tout le fichier ; throws IOException laisse une erreur de lecture arrêter le programme avec un message clair.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Accumuler les valeurs', 'explanation' => 'DescriptiveStatistics garde toutes les valeurs ajoutées avec addValue et sait ensuite calculer moyenne, écart-type, quantiles. On saute l’en-tête et on ajoute la troisième colonne (indice 2), la longueur du pétale.', 'line_start' => 16, 'line_end' => 20],
                    ['title' => 'Afficher les statistiques', 'explanation' => 'getN renvoie l’effectif, getMean la moyenne, getStandardDeviation l’écart-type corrigé (dénominateur n - 1, comme sd en R), getPercentile(50) la médiane. printf formate chaque nombre avec 3 décimales.', 'line_start' => 22, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'args[0]', 'role' => 'Chemin du fichier CSV, donné sur la ligne de commande.', 'effect_if_increased' => 'Un autre chemin permet d’analyser un autre fichier sans recompiler.', 'starting_value' => 'iris.csv'],
                    ['name' => 'getPercentile(p)', 'role' => 'Quantile d’ordre p (entre 0 et 100).', 'effect_if_increased' => 'p = 25 et p = 75 donnent les quartiles.', 'starting_value' => '50 (médiane)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'mapreduce-wordcount-java',
        'title' => 'MapReduce en Java : WordCount pas à pas (Mapper, Reducer, Driver)',
        'level' => 'intermediaire',
        'summary' => 'Écrire le programme MapReduce classique qui compte les mots d’un texte : un Mapper qui émet (mot, 1), un Reducer qui additionne, un Driver qui lance le job sur Hadoop.',
        'principle' => 'MapReduce est un modèle de calcul distribué popularisé par Google puis par Hadoop. Les données, stockées en blocs sur plusieurs machines (système de fichiers HDFS), sont traitées là où elles se trouvent. Le calcul se découpe en deux fonctions écrites par vous. La fonction map lit les enregistrements un par un (ici une ligne de texte) et émet des paires clé, valeur (ici le mot et le nombre 1). Hadoop réalise ensuite la phase de shuffle (redistribution) : il trie les paires et regroupe toutes celles qui ont la même clé, même si elles viennent de machines différentes. La fonction reduce reçoit alors une clé et la liste de ses valeurs, et émet un résultat (le mot et la somme). Le Driver est le programme principal : il décrit le job (classes à utiliser, types de sortie, dossiers d’entrée et de sortie) et le soumet au cluster. Hadoop utilise ses propres types sérialisables (Text, IntWritable, LongWritable) au lieu de String et int, pour les échanger efficacement sur le réseau.',
        'when_to_use' => [
            'Vous devez traiter des fichiers trop volumineux pour une seule machine et déjà stockés dans HDFS.',
            'Vous voulez comprendre le modèle map, shuffle, reduce, qui reste la base de Spark et de nombreux traitements distribués.',
            'Vous maintenez des traitements Hadoop existants écrits en Java.',
        ],
        'when_to_avoid' => [
            'Pour des données qui tiennent en mémoire sur votre ordinateur : pandas, R ou une base SQL sont bien plus simples et plus rapides.',
            'Pour un nouveau projet de traitement distribué : Spark est plus rapide (calcul en mémoire) et beaucoup plus concis.',
            'Pour des calculs itératifs (apprentissage automatique) : chaque étape MapReduce relit et réécrit les données sur disque, ce qui devient très lent.',
        ],
        'result_reading' => 'Pendant l’exécution, waitForCompletion(true) affiche la progression (map 0% reduce 0%, puis map 100% reduce 100%) et, à la fin, un bilan de compteurs : nombre d’enregistrements lus par les mappers (Map input records, ici 3 lignes), nombre de paires émises (Map output records, 9 mots) et nombre de groupes reçus par le reducer (Reduce input groups, 5 mots distincts). Le dossier de sortie contient un fichier vide _SUCCESS, signe que le job a réussi, et un fichier part-r-00000. Avec le petit texte d’exemple, ce fichier doit contenir cinq lignes triées par ordre alphabétique, mot puis nombre séparés par une tabulation : chat 2, chien 1, dort 2, le 3, mange 1. Si le job échoue avec « Output directory already exists », supprimez le dossier de sortie : Hadoop refuse de l’écraser. Une ClassNotFoundException sur MotMapper indique en général un oubli de setJarByClass.',
        'report_sentence' => null,
        'common_errors' => [
            'Relancer le job sans supprimer le dossier de sortie : Hadoop refuse d’écraser un résultat existant.',
            'Déclarer des types de sortie (setOutputKeyClass, setOutputValueClass) différents de ceux du Reducer : le job échoue avec une erreur de type au moment de l’écriture.',
            'Garder dans le Reducer une référence aux objets IntWritable reçus : Hadoop réutilise le même objet à chaque tour de boucle. Copiez la valeur avec get().',
            'Écrire les classes Mapper et Reducer comme classes internes non static : Hadoop ne peut pas les instancier.',
            'Compiler avec une version de Java plus récente que celle du cluster : UnsupportedClassVersionError au lancement des tâches.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-big-data', 'objectif-manipuler', 'objectif-traiter-texte', 'etape-preparer', 'outil-java', 'outil-hadoop'],
        'variants' => [
            [
                'slug' => 'java-hadoop',
                'language' => 'java',
                'libraries' => ['hadoop-client'],
                'target_versions' => ['Java 11', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'JAVA'
import java.io.IOException;
import java.util.StringTokenizer;
import org.apache.hadoop.conf.Configuration;
import org.apache.hadoop.fs.Path;
import org.apache.hadoop.io.*;                  // IntWritable, LongWritable, Text
import org.apache.hadoop.mapreduce.*;           // Job, Mapper, Reducer
import org.apache.hadoop.mapreduce.lib.input.FileInputFormat;
import org.apache.hadoop.mapreduce.lib.output.FileOutputFormat;

public class WordCount {
    // Map : chaque ligne (décalage, texte) produit une paire (mot, 1) par mot.
    public static class MotMapper extends Mapper<LongWritable, Text, Text, IntWritable> {
        private static final IntWritable UN = new IntWritable(1);
        private final Text mot = new Text();
        @Override
        protected void map(LongWritable cle, Text ligne, Context ctx) throws IOException, InterruptedException {
            StringTokenizer jetons = new StringTokenizer(ligne.toString().toLowerCase());
            while (jetons.hasMoreTokens()) {
                mot.set(jetons.nextToken());
                ctx.write(mot, UN);
            }
        }
    }
    // Reduce : chaque mot reçoit la liste de ses 1 et écrit leur somme.
    public static class SommeReducer extends Reducer<Text, IntWritable, Text, IntWritable> {
        @Override
        protected void reduce(Text mot, Iterable<IntWritable> uns, Context ctx) throws IOException, InterruptedException {
            int total = 0;
            for (IntWritable v : uns) total += v.get();
            ctx.write(mot, new IntWritable(total));
        }
    }
    // Driver : décrit le job (classes, types, chemins) puis le soumet au cluster.
    public static void main(String[] args) throws Exception {
        Job job = Job.getInstance(new Configuration(), "comptage de mots");
        job.setJarByClass(WordCount.class);
        job.setMapperClass(MotMapper.class);
        job.setReducerClass(SommeReducer.class);
        job.setOutputKeyClass(Text.class);
        job.setOutputValueClass(IntWritable.class);
        FileInputFormat.addInputPath(job, new Path(args[0]));
        FileOutputFormat.setOutputPath(job, new Path(args[1]));
        System.exit(job.waitForCompletion(true) ? 0 : 1);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Les imports Hadoop', 'explanation' => 'Le fichier s’appelle WordCount.java. Les classes viennent de la bibliothèque hadoop-client : Configuration (réglages du cluster), Path (chemin HDFS, à ne pas confondre avec celui de java.nio), les types sérialisables du paquet io (Text pour un texte, IntWritable et LongWritable pour des entiers), et les classes du paquet mapreduce (Job, Mapper, Reducer). L’étoile importe toutes les classes d’un paquet.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Déclarer le Mapper', 'explanation' => 'Mapper<LongWritable, Text, Text, IntWritable> annonce quatre types : clé et valeur en entrée (le décalage de la ligne dans le fichier et la ligne), clé et valeur en sortie (le mot et 1). La classe est public static pour que Hadoop puisse la créer sur chaque machine. Les objets UN et mot sont créés une seule fois et réutilisés, ce qui évite de créer des millions d’objets.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'La méthode map', 'explanation' => 'map est appelée une fois par ligne. La clé (décalage) n’est pas utilisée. StringTokenizer découpe la ligne passée en minuscules sur les espaces ; pour chaque mot, ctx.write émet la paire (mot, 1). Le Context est l’objet par lequel le Mapper communique avec Hadoop.', 'line_start' => 15, 'line_end' => 23],
                    ['title' => 'Le Reducer', 'explanation' => 'Après le shuffle, reduce est appelée une fois par mot distinct, avec un Iterable qui contient tous les 1 émis pour ce mot, quelle que soit la machine d’origine. On les additionne avec get() et on écrit la paire (mot, total). Les types d’entrée du Reducer doivent être ceux de sortie du Mapper.', 'line_start' => 24, 'line_end' => 32],
                    ['title' => 'Le Driver : configurer le job', 'explanation' => 'main crée un Job avec un nom lisible dans l’interface du cluster. setJarByClass indique quel JAR envoyer aux machines. setMapperClass et setReducerClass désignent les classes écrites plus haut ; setOutputKeyClass et setOutputValueClass déclarent les types écrits en sortie.', 'line_start' => 33, 'line_end' => 40],
                    ['title' => 'Chemins et lancement', 'explanation' => 'Le dossier d’entrée (args[0]) et le dossier de sortie (args[1]) sont lus sur la ligne de commande. waitForCompletion(true) soumet le job, attend sa fin en affichant la progression, et renvoie true en cas de succès ; System.exit transmet ce résultat au système (0 pour succès).', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'Types génériques du Mapper', 'role' => 'Types de la clé et de la valeur en entrée puis en sortie.', 'effect_if_increased' => 'Changer le type de sortie (LongWritable pour de très grands comptes) impose de changer aussi le Reducer et setOutputValueClass.', 'starting_value' => 'LongWritable, Text, Text, IntWritable'],
                    ['name' => 'setNumReduceTasks', 'role' => 'Nombre de reducers (non appelé ici : 1 par défaut).', 'effect_if_increased' => 'Plus de reducers répartit le travail et produit autant de fichiers part-r-0000x, chacun trié séparément.', 'starting_value' => '1'],
                    ['name' => 'args[1] (dossier de sortie)', 'role' => 'Dossier HDFS où sont écrits les résultats.', 'effect_if_increased' => 'Il ne doit pas exister avant le lancement.', 'starting_value' => 'Un dossier nouveau à chaque exécution'],
                ],
            ],
            [
                'slug' => 'bash-hadoop',
                'language' => 'bash',
                'libraries' => ['hadoop', 'hdfs'],
                'target_versions' => ['Java 11', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'BASH'
# 1. Compiler contre les bibliothèques Hadoop et créer le JAR.
mkdir -p classes
javac -cp "$(hadoop classpath)" -d classes WordCount.java
jar cf wordcount.jar -C classes .

# 2. Préparer un petit texte d'exemple et le copier dans HDFS.
printf "le chat dort\nle chien dort\nle chat mange\n" > texte.txt
hdfs dfs -mkdir -p /user/$USER/wordcount/entree
hdfs dfs -put -f texte.txt /user/$USER/wordcount/entree/

# 3. Le dossier de sortie ne doit pas exister : on le supprime s'il est là.
hdfs dfs -rm -r -f /user/$USER/wordcount/sortie

# 4. Lancer le job : JAR, classe principale, entrée, sortie.
hadoop jar wordcount.jar WordCount /user/$USER/wordcount/entree /user/$USER/wordcount/sortie

# 5. Lire le résultat : un fichier part-r-00000 par reducer, trié par mot.
hdfs dfs -ls /user/$USER/wordcount/sortie
hdfs dfs -cat /user/$USER/wordcount/sortie/part-r-00000
BASH,
                'explanations' => [
                    ['title' => 'Compiler et empaqueter', 'explanation' => 'hadoop classpath renvoie la liste des JAR de Hadoop installés ; $(...) insère ce résultat dans la commande javac, qui trouve ainsi les classes importées. -d classes range les .class dans un dossier, que jar cf empaquette dans wordcount.jar. Dans un vrai projet, Maven fait la même chose avec la dépendance hadoop-client en portée provided.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Mettre les données dans HDFS', 'explanation' => 'printf crée un texte de trois lignes. hdfs dfs reprend les commandes Unix habituelles pour le système de fichiers distribué : -mkdir -p crée le dossier, -put copie un fichier local vers HDFS (-f écrase s’il existe déjà). $USER est votre nom d’utilisateur.', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Libérer le dossier de sortie', 'explanation' => 'Hadoop refuse d’écrire dans un dossier existant, pour ne jamais écraser un résultat par erreur. -rm -r -f le supprime sans erreur s’il n’existe pas, ce qui permet de relancer le script.', 'line_start' => 11, 'line_end' => 12],
                    ['title' => 'Lancer le job', 'explanation' => 'hadoop jar envoie le JAR au cluster (ou l’exécute en local si Hadoop est installé en mode autonome). Viennent ensuite le nom de la classe qui contient main, puis les arguments reçus dans args : dossier d’entrée et dossier de sortie.', 'line_start' => 14, 'line_end' => 15],
                    ['title' => 'Lire le résultat', 'explanation' => '-ls montre le contenu du dossier de sortie : _SUCCESS et un fichier part-r-00000 par reducer. -cat affiche ce fichier, une ligne par mot, avec le mot et le total séparés par une tabulation.', 'line_start' => 17, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => 'hadoop classpath', 'role' => 'Liste des bibliothèques Hadoop nécessaires à la compilation.', 'effect_if_increased' => 'Sans elle, javac ne trouve pas org.apache.hadoop et refuse de compiler.', 'starting_value' => '"$(hadoop classpath)"'],
                    ['name' => 'hdfs dfs -put -f', 'role' => 'Copie un fichier local vers HDFS, en écrasant la version existante.', 'effect_if_increased' => 'Sans -f, la copie échoue si le fichier existe déjà.', 'starting_value' => '-put -f fichier dossier/'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'mapreduce-avance-java',
        'title' => 'MapReduce avancé : Combiner, Partitioner, jointures et comptages multiples',
        'level' => 'avance',
        'summary' => 'Optimiser et enrichir un job MapReduce : pré-agréger avec un Combiner, répartir les clés avec un Partitioner, calculer plusieurs agrégats en une passe, compter les anomalies et joindre deux fichiers.',
        'principle' => 'Dans un job MapReduce, l’étape la plus coûteuse est souvent le shuffle, qui transfère toutes les paires émises par les mappers vers les reducers. Un Combiner est un mini-reducer exécuté sur chaque machine, à la sortie du map : il additionne déjà les valeurs locales, ce qui réduit fortement le volume transféré. Il n’est valable que pour une opération associative et commutative (somme, minimum, maximum), et Hadoop peut l’appeler zéro, une ou plusieurs fois. Le Partitioner décide vers quel reducer part chaque clé ; par défaut, il utilise le hachage de la clé, mais on peut le remplacer pour contrôler la répartition. Un même mapper peut émettre plusieurs clés par enregistrement (par magasin et par catégorie), ce qui calcule plusieurs agrégats en une seule lecture des données. Les compteurs (counters) servent à mesurer des événements (lignes incomplètes) sans les écrire dans la sortie. Enfin, une jointure côté reduce consiste à émettre, depuis les deux fichiers, la même clé de jointure avec une étiquette indiquant l’origine de la valeur : le reducer reçoit tout ce qui concerne une clé et assemble les deux côtés.',
        'when_to_use' => [
            'Votre job MapReduce transfère beaucoup de paires identiques entre machines : un Combiner divise le trafic réseau.',
            'Vous voulez plusieurs agrégats (par magasin, par catégorie) sans relire plusieurs fois des fichiers volumineux.',
            'Vous devez joindre deux grands fichiers stockés dans HDFS sur une clé commune (client, produit).',
        ],
        'when_to_avoid' => [
            'Pour une moyenne : le Combiner ne peut pas simplement moyenner des moyennes. Il faut émettre des couples (somme, effectif) et diviser seulement dans le reducer.',
            'Pour joindre un grand fichier à une petite table : chargez la petite table en mémoire dans chaque mapper (jointure côté map, via le cache distribué), sans shuffle.',
            'Pour un nouveau développement : Spark écrit une jointure ou un groupBy en une ligne, avec ces optimisations faites automatiquement.',
        ],
        'result_reading' => 'Le premier job produit deux fichiers, grâce au Partitioner et à setNumReduceTasks(2). part-r-00000 contient trois lignes magasin:Lyon, magasin:Marseille et magasin:Toulouse ; part-r-00001 trois lignes categorie:..., où categorie:Épicerie arrive en dernier, car Hadoop trie les clés octet par octet et un É accentué vient après les lettres sans accent. Chaque valeur est un chiffre d’affaires en centimes : divisez par 100 pour lire des euros. La somme des trois magasins doit égaler celle des trois catégories, ce qui est un bon contrôle. Dans le bilan affiché en fin de job, le groupe Qualite contient le compteur champs_vides, qui doit valoir 6 pour ventes_magasins.csv (quantités ou prix manquants), et la ligne Combine output records montre combien de paires ont été transmises après pré-agrégation. Le second job affiche une ligne par client ayant commandé : nom, ville, nombre de commandes, total. Avec les données de la boutique, vous devez lire 4 clients ; Emma Leroy (aucune commande) et la commande 11 (sans client) disparaissent, comme dans une jointure interne SQL.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser comme Combiner un reducer qui calcule une moyenne : le résultat devient faux dès que Hadoop combine des groupes de tailles différentes.',
            'Écrire un Combiner dont les types de sortie diffèrent des types de sortie du Mapper : le Combiner doit produire exactement ce que le Reducer attend en entrée.',
            'Renvoyer dans getPartition un numéro supérieur ou égal au nombre de reducers : le job échoue avec « Illegal partition ». Terminez toujours par % nbReducers.',
            'Additionner des montants en double sur des millions de lignes : de petites erreurs d’arrondi s’accumulent. Travaillez en centimes avec des entiers longs.',
            'Dans une jointure côté reduce, stocker toutes les valeurs d’une clé en mémoire alors qu’une clé très fréquente (un gros client) en reçoit des millions : le reducer manque de mémoire.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-java', 'domaine-big-data', 'objectif-manipuler', 'etape-preparer', 'outil-java', 'outil-hadoop'],
        'variants' => [
            [
                'slug' => 'java-hadoop',
                'language' => 'java',
                'libraries' => ['hadoop-client'],
                'target_versions' => ['Java 11', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'JAVA'
// Fichier VentesAvance.java : chiffre d'affaires par magasin et par catégorie en un seul job.
import java.io.IOException;
import org.apache.hadoop.conf.Configuration;
import org.apache.hadoop.fs.Path;
import org.apache.hadoop.io.*;                        // LongWritable, Text
import org.apache.hadoop.mapreduce.*;                 // Job, Mapper, Partitioner
import org.apache.hadoop.mapreduce.lib.input.FileInputFormat;
import org.apache.hadoop.mapreduce.lib.output.FileOutputFormat;
import org.apache.hadoop.mapreduce.lib.reduce.LongSumReducer;

public class VentesAvance {
    public static class VenteMapper extends Mapper<LongWritable, Text, Text, LongWritable> {
        @Override
        protected void map(LongWritable decalage, Text ligne, Context ctx) throws IOException, InterruptedException {
            if (decalage.get() == 0) return;                 // en-tête, au tout début du fichier
            String[] c = ligne.toString().split(";", -1);    // date;magasin;categorie;quantite;prix_unitaire;chiffre_affaires
            for (String champ : c) if (champ.isEmpty()) ctx.getCounter("Qualite", "champs_vides").increment(1);
            if (c.length < 6 || c[5].isEmpty()) return;      // sans chiffre d'affaires, rien à émettre
            long centimes = Math.round(Double.parseDouble(c[5].replace(',', '.')) * 100);
            ctx.write(new Text("magasin:" + c[1]), new LongWritable(centimes));    // deux clés par ligne :
            ctx.write(new Text("categorie:" + c[2]), new LongWritable(centimes));  // comptages multiples
        }
    }
    // Partitioner : clés « magasin: » vers le reducer 0, clés « categorie: » vers le reducer 1.
    public static class TypePartitioner extends Partitioner<Text, LongWritable> {
        @Override
        public int getPartition(Text cle, LongWritable valeur, int nbReducers) {
            return (cle.toString().startsWith("magasin:") ? 0 : 1) % nbReducers;
        }
    }
    public static void main(String[] args) throws Exception {
        Job job = Job.getInstance(new Configuration(), "ventes par magasin et categorie");
        job.setJarByClass(VentesAvance.class);
        job.setMapperClass(VenteMapper.class);
        job.setCombinerClass(LongSumReducer.class);          // pré-agrégation locale, côté map
        job.setPartitionerClass(TypePartitioner.class);
        job.setNumReduceTasks(2);                            // deux fichiers de sortie
        job.setReducerClass(LongSumReducer.class);           // somme finale
        job.setOutputKeyClass(Text.class);
        job.setOutputValueClass(LongWritable.class);
        FileInputFormat.addInputPath(job, new Path(args[0]));
        FileOutputFormat.setOutputPath(job, new Path(args[1]));
        System.exit(job.waitForCompletion(true) ? 0 : 1);    // le bilan affiche aussi les compteurs
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Les imports', 'explanation' => 'Le programme réutilise LongSumReducer, un reducer fourni par Hadoop qui additionne des LongWritable : inutile de réécrire la somme. Les autres imports sont ceux du WordCount.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Lire une ligne de ventes', 'explanation' => 'Le fichier ventes_magasins.csv de Data Forum est séparé par des points-virgules. La ligne qui commence au décalage 0 est l’en-tête : on l’ignore. split(";", -1) garde les champs vides en fin de ligne (sans -1, Java les supprimerait).', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Compter les anomalies', 'explanation' => 'ctx.getCounter("Qualite", "champs_vides") désigne un compteur personnalisé, rangé dans un groupe Qualite ; increment(1) l’augmente pour chaque champ vide. Hadoop additionne les compteurs de toutes les machines et les affiche à la fin du job. Une ligne sans chiffre d’affaires n’est pas émise.', 'line_start' => 17, 'line_end' => 18],
                    ['title' => 'Deux agrégats en une passe', 'explanation' => 'Le chiffre d’affaires est converti en centimes entiers (virgule décimale remplacée par un point, puis multiplication par 100 et arrondi) pour éviter les erreurs d’arrondi des double. Chaque ligne émet deux paires : une avec la clé magasin:..., une avec la clé categorie:.... Le préfixe distingue les deux familles de clés.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Le Partitioner', 'explanation' => 'getPartition reçoit chaque clé et le nombre de reducers, et renvoie le numéro du reducer destinataire. Ici les clés magasin vont au reducer 0, les clés catégorie au reducer 1 : chaque fichier de sortie contient une seule famille. Le % nbReducers garantit un numéro valide même avec un seul reducer.', 'line_start' => 24, 'line_end' => 30],
                    ['title' => 'Combiner, partitionneur et reducers', 'explanation' => 'setCombinerClass(LongSumReducer.class) additionne les centimes sur chaque machine avant le shuffle : la somme est associative, le résultat final est donc identique, avec beaucoup moins de données transférées. setPartitionerClass branche le Partitioner, setNumReduceTasks(2) demande deux reducers, et LongSumReducer fait aussi la somme finale.', 'line_start' => 31, 'line_end' => 40],
                    ['title' => 'Chemins et lancement', 'explanation' => 'Comme pour WordCount, les dossiers d’entrée et de sortie viennent de la ligne de commande. Avec waitForCompletion(true), le bilan final liste tous les compteurs, y compris le groupe Qualite et les compteurs du Combiner (Combine input records, Combine output records).', 'line_start' => 41, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'setCombinerClass', 'role' => 'Classe exécutée localement sur la sortie de chaque mapper.', 'effect_if_increased' => 'Sans Combiner, le résultat est le même mais toutes les paires traversent le réseau.', 'starting_value' => 'LongSumReducer pour une somme'],
                    ['name' => 'setNumReduceTasks', 'role' => 'Nombre de reducers, donc de fichiers de sortie.', 'effect_if_increased' => 'Avec plus de 2 reducers, ce Partitioner laisserait les reducers suivants sans aucune clé.', 'starting_value' => '2'],
                    ['name' => 'split(";", -1)', 'role' => 'Découpe la ligne en gardant les champs vides.', 'effect_if_increased' => 'Sans le -1, une ligne qui finit par un champ vide aurait moins de 6 éléments.', 'starting_value' => '-1'],
                    ['name' => 'getCounter(groupe, nom)', 'role' => 'Compteur personnalisé additionné sur tout le cluster.', 'effect_if_increased' => 'On peut en créer plusieurs (lignes rejetées, valeurs négatives) pour suivre la qualité des données.', 'starting_value' => 'Qualite, champs_vides'],
                ],
            ],
            [
                'slug' => 'java-hadoop-jointure',
                'language' => 'java',
                'libraries' => ['hadoop-client'],
                'target_versions' => ['Java 11', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'JAVA'
// Jointure.java : clients.csv (id_client,nom,ville) et commandes.csv (id_commande,id_client,montant), sans en-tête.
import java.io.IOException;
import org.apache.hadoop.conf.Configuration;
import org.apache.hadoop.fs.Path;
import org.apache.hadoop.io.*;                        // LongWritable, Text
import org.apache.hadoop.mapreduce.*;                 // Job, Mapper, Reducer
import org.apache.hadoop.mapreduce.lib.input.FileInputFormat;
import org.apache.hadoop.mapreduce.lib.input.FileSplit;
import org.apache.hadoop.mapreduce.lib.output.FileOutputFormat;
public class Jointure {
    public static class EtiquetteMapper extends Mapper<LongWritable, Text, Text, Text> {
        @Override
        protected void map(LongWritable k, Text ligne, Context ctx) throws IOException, InterruptedException {
            String[] c = ligne.toString().split(",");
            String fichier = ((FileSplit) ctx.getInputSplit()).getPath().getName();
            if (fichier.startsWith("clients")) ctx.write(new Text(c[0]), new Text("C|" + c[1] + "|" + c[2]));
            else ctx.write(new Text(c[1]), new Text("M|" + c[2]));
        }
    }
    public static class JointureReducer extends Reducer<Text, Text, Text, Text> {
        @Override
        protected void reduce(Text id, Iterable<Text> valeurs, Context ctx) throws IOException, InterruptedException {
            String client = null;
            double total = 0; int nb = 0;
            for (Text t : valeurs) {                      // la fiche et les commandes d'un même client
                String[] p = t.toString().split("\\|");
                if (p[0].equals("C")) client = p[1] + "\t" + p[2];
                else { total += Double.parseDouble(p[1]); nb++; }
            }
            if (client != null && nb > 0)                 // jointure interne : les deux côtés existent
                ctx.write(new Text(client), new Text(nb + "\t" + Math.round(total * 100) / 100.0));
        }
    }
    public static void main(String[] args) throws Exception {
        Job job = Job.getInstance(new Configuration(), "jointure clients commandes");
        job.setJarByClass(Jointure.class);
        job.setMapperClass(EtiquetteMapper.class);
        job.setReducerClass(JointureReducer.class);
        job.setOutputKeyClass(Text.class);
        job.setOutputValueClass(Text.class);
        FileInputFormat.addInputPath(job, new Path(args[0]));    // dossier qui contient les deux fichiers
        FileOutputFormat.setOutputPath(job, new Path(args[1]));
        System.exit(job.waitForCompletion(true) ? 0 : 1);
    }
}
JAVA,
                'explanations' => [
                    ['title' => 'Les deux fichiers et les imports', 'explanation' => 'Les deux tables de la boutique (fiches SQL) sont exportées en CSV sans en-tête et placées dans un même dossier HDFS. FileSplit permet au mapper de savoir de quel fichier vient la ligne qu’il traite.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Étiqueter les lignes dans le Mapper', 'explanation' => 'Le mapper lit indifféremment les deux fichiers. Il récupère le nom du fichier d’origine, puis émet toujours la clé de jointure id_client : la colonne 0 pour clients.csv, la colonne 1 pour commandes.csv. La valeur commence par une étiquette, C pour une fiche client (nom et ville), M pour un montant de commande, séparée par une barre verticale.', 'line_start' => 10, 'line_end' => 19],
                    ['title' => 'Rassembler les deux côtés dans le Reducer', 'explanation' => 'Le shuffle regroupe tout ce qui concerne un même id_client : au plus une fiche C et zéro, une ou plusieurs lignes M. La boucle lit l’étiquette de chaque valeur (split("\\|") car la barre est un caractère spécial des expressions régulières), garde la fiche client et additionne les montants.', 'line_start' => 20, 'line_end' => 29],
                    ['title' => 'Écrire seulement les correspondances', 'explanation' => 'La paire n’est écrite que si le client existe et a au moins une commande : c’est une jointure interne. Retirer la condition nb > 0 donnerait une jointure à gauche (clients sans commande inclus). Le total est arrondi au centime pour l’affichage.', 'line_start' => 30, 'line_end' => 33],
                    ['title' => 'Le Driver', 'explanation' => 'Un seul dossier d’entrée contient les deux fichiers, lus par le même mapper. Pour des fichiers de formats très différents, MultipleInputs.addInputPath permet d’associer un mapper distinct à chaque chemin.', 'line_start' => 34, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'Étiquette C ou M', 'role' => 'Indique au reducer l’origine de chaque valeur.', 'effect_if_increased' => 'Une troisième table se joint de la même façon avec une troisième étiquette.', 'starting_value' => 'Une lettre par fichier'],
                    ['name' => 'Condition nb > 0', 'role' => 'Choisit le type de jointure.', 'effect_if_increased' => 'Sans elle, les clients sans commande apparaissent avec 0 commande (jointure à gauche).', 'starting_value' => 'client != null && nb > 0 (jointure interne)'],
                ],
            ],
            [
                'slug' => 'bash-hadoop',
                'language' => 'bash',
                'libraries' => ['hadoop', 'hdfs'],
                'target_versions' => ['Java 11', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'BASH'
# Compiler les deux programmes et créer un seul JAR.
mkdir -p classes
javac -cp "$(hadoop classpath)" -d classes VentesAvance.java Jointure.java
jar cf avance.jar -C classes .

# Job 1 : ventes_magasins.csv (jeu de données Data Forum) copié dans HDFS.
hdfs dfs -mkdir -p ventes && hdfs dfs -put -f ventes_magasins.csv ventes/
hdfs dfs -rm -r -f sortie_ventes
hadoop jar avance.jar VentesAvance ventes sortie_ventes
hdfs dfs -cat sortie_ventes/part-r-00000      # clés magasin:...
hdfs dfs -cat sortie_ventes/part-r-00001      # clés categorie:...

# Job 2 : les deux tables de la boutique, sans en-tête, dans un même dossier.
printf "1,Alice Martin,Lyon\n2,Bruno Petit,Paris\n3,Chloé Durand,Lyon\n4,David Moreau,Marseille\n5,Emma Leroy,Paris\n" > clients.csv
printf "1,1,9.00\n2,2,16.00\n3,1,16.80\n4,3,6.00\n5,2,13.50\n6,4,28.00\n7,1,12.00\n8,3,12.80\n9,2,11.20\n10,4,4.50\n11,,6.40\n" > commandes.csv
hdfs dfs -mkdir -p boutique && hdfs dfs -put -f clients.csv commandes.csv boutique/
hdfs dfs -rm -r -f sortie_jointure
hadoop jar avance.jar Jointure boutique sortie_jointure
hdfs dfs -cat sortie_jointure/part-r-*
BASH,
                'explanations' => [
                    ['title' => 'Compiler', 'explanation' => 'Les deux classes sont compilées ensemble contre les bibliothèques Hadoop et rangées dans un seul JAR. On choisit ensuite le programme à lancer par le nom de sa classe.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Premier job', 'explanation' => 'Les chemins sans / initial sont relatifs à votre dossier personnel HDFS (/user/votre_nom). Le job lit le dossier ventes et écrit deux fichiers, un par reducer, que l’on affiche séparément.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Préparer les tables de la jointure', 'explanation' => 'Les deux printf recréent les tables clients et commandes de la boutique, sans ligne d’en-tête. La commande 11 a un id_client vide, comme le NULL de la base SQL. Les deux fichiers sont copiés dans le même dossier boutique.', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Second job', 'explanation' => 'Le dossier de sortie est supprimé s’il existe, le job est lancé, puis part-r-* affiche tous les fichiers de résultat d’un coup, quel que soit le nombre de reducers.', 'line_start' => 17, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => 'Nom de la classe après le JAR', 'role' => 'Programme lancé parmi ceux du JAR.', 'effect_if_increased' => 'Un nom inexistant provoque une ClassNotFoundException.', 'starting_value' => 'VentesAvance ou Jointure'],
                    ['name' => 'part-r-*', 'role' => 'Motif qui désigne tous les fichiers produits par les reducers.', 'effect_if_increased' => 'Avec plusieurs reducers, chaque fichier est trié séparément : l’ensemble n’est pas trié globalement.', 'starting_value' => 'part-r-*'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'mapreduce-python-streaming-mrjob',
        'title' => 'MapReduce sans Java : Hadoop Streaming et mrjob en Python',
        'level' => 'intermediaire',
        'summary' => 'Écrire le même WordCount en Python : un script lu sur l’entrée standard pour Hadoop Streaming, puis une classe mrjob avec Combiner et deux étapes, testables en local.',
        'principle' => 'Hadoop Streaming permet d’écrire le mapper et le reducer dans n’importe quel langage capable de lire l’entrée standard et d’écrire sur la sortie standard. Le contrat est simple : le mapper reçoit des lignes de texte et écrit des lignes clé, tabulation, valeur ; Hadoop trie ces lignes par clé ; le reducer reçoit les lignes triées et doit lui-même repérer le moment où la clé change. Comme tout passe par des tubes Unix, on peut tester la logique sans Hadoop avec cat, sort et deux appels au script. mrjob est une bibliothèque Python qui cache cette mécanique : on écrit une classe avec des méthodes mapper, combiner et reducer qui reçoivent des valeurs déjà groupées, et on peut enchaîner plusieurs étapes. Le même script s’exécute en local pour tester, puis sur un cluster Hadoop (ou Amazon EMR) avec l’option -r. La logique est exactement celle du WordCount Java : émettre (mot, 1), regrouper par mot, additionner.',
        'when_to_use' => [
            'Votre équipe connaît Python mais pas Java, et les données sont dans un cluster Hadoop.',
            'Vous voulez réutiliser une fonction Python existante (nettoyage de texte, expression régulière) dans un traitement distribué.',
            'Vous voulez tester la logique map et reduce sur un petit échantillon en local avant de la lancer sur le cluster.',
        ],
        'when_to_avoid' => [
            'Pour de très gros volumes où chaque seconde compte : Streaming convertit tout en texte et lance un processus Python par tâche, ce qui est plus lent que Java.',
            'Pour un nouveau projet : mrjob n’est plus activement maintenu depuis plusieurs années, et PySpark offre la même logique avec de meilleures performances.',
            'Si Python ou vos bibliothèques ne sont pas installés sur toutes les machines du cluster : les tâches échouent sur les nœuds où il manque.',
        ],
        'result_reading' => 'Le test local avec le tube (cat, map, sort, reduce) doit afficher cinq lignes triées, mot et total séparés par une tabulation : chat 2, chien 1, dort 2, le 3, mange 1, exactement comme le WordCount Java sur le même texte. Le job Hadoop Streaming produit le même contenu dans le dossier de sortie (fichier part-00000). Le script mrjob a deux étapes : il n’affiche que les trois mots les plus fréquents, sous la forme "le" 3, puis "dort" 2 et "chat" 2 (les clés sont écrites en JSON, d’où les guillemets ; à égalité, l’ordre décroissant des mots départage). Si le reducer Streaming affiche plusieurs lignes pour le même mot, les lignes n’étaient pas triées avant lui : en local, vous avez oublié sort.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le sort dans le test local : le reducer reçoit les mots dans le désordre et produit plusieurs totaux partiels pour un même mot.',
            'Oublier d’écrire le dernier mot à la fin du reducer Streaming : la boucle ne l’écrit que lorsqu’un nouveau mot arrive.',
            'Ne pas envoyer le script aux machines du cluster (option -files) : les tâches échouent avec « No such file or directory ».',
            'Écrire des messages de débogage avec print dans le mapper : ils se mélangent aux données. Écrivez-les sur sys.stderr.',
            'Supposer que toutes les valeurs d’une clé arrivent au même appel de méthode en Streaming : c’est vrai dans mrjob, pas dans un reducer Streaming écrit à la main.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-big-data', 'objectif-manipuler', 'objectif-traiter-texte', 'etape-preparer', 'outil-hadoop', 'outil-mrjob'],
        'variants' => [
            [
                'slug' => 'python-hadoop-streaming',
                'language' => 'python',
                'libraries' => ['sys'],
                'target_versions' => ['Python 3.10', 'Hadoop 3.4'],
                'executed' => false,
                'code' => <<<'PY'
#!/usr/bin/env python3
# wc_streaming.py : le même script sert de mapper et de reducer pour Hadoop Streaming.
# Test local, sans Hadoop : cat texte.txt | python3 wc_streaming.py map | sort | python3 wc_streaming.py reduce
import sys


def mapper():
    # Lit des lignes sur l'entrée standard, écrit "mot<TAB>1" pour chaque mot.
    for ligne in sys.stdin:
        for mot in ligne.lower().split():
            print(f"{mot}\t1")


def reducer():
    # Les lignes arrivent triées par mot : on cumule tant que le mot ne change pas.
    mot_courant, total = None, 0
    for ligne in sys.stdin:
        mot, valeur = ligne.rstrip("\n").split("\t", 1)
        if mot != mot_courant:
            if mot_courant is not None:
                print(f"{mot_courant}\t{total}")
            mot_courant, total = mot, 0
        total += int(valeur)
    if mot_courant is not None:
        print(f"{mot_courant}\t{total}")      # ne pas oublier le dernier mot


if __name__ == "__main__":
    if sys.argv[1] == "map":
        mapper()
    else:
        reducer()
PY,
                'explanations' => [
                    ['title' => 'Un seul script pour les deux rôles', 'explanation' => 'La première ligne (shebang) indique l’interpréteur à utiliser si le script est lancé directement. Le commentaire montre comment tester sans Hadoop : le tube Unix enchaîne le map, le tri (qui joue le rôle du shuffle) et le reduce. Seul le module sys est nécessaire.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Le mapper', 'explanation' => 'sys.stdin se parcourt ligne par ligne. Chaque ligne est mise en minuscules et découpée en mots sur les espaces. Pour chaque mot, print écrit le mot, une tabulation (\t) et 1 : c’est le format clé, valeur attendu par Hadoop Streaming.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Préparer le reducer', 'explanation' => 'Contrairement au Reducer Java, le reducer Streaming reçoit des lignes une par une, triées par clé, sans regroupement. Il garde donc en mémoire le mot en cours et son total, initialisés à None et 0.', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Détecter le changement de clé', 'explanation' => 'Chaque ligne est découpée en mot et valeur sur la première tabulation. Quand le mot change, le total du mot précédent est complet : on l’écrit, puis on repart à 0 pour le nouveau mot. Dans tous les cas, on ajoute la valeur lue au total.', 'line_start' => 17, 'line_end' => 23],
                    ['title' => 'Écrire le dernier mot', 'explanation' => 'Le dernier mot n’est suivi d’aucun changement de clé : il faut l’écrire après la boucle. Le test is not None évite d’écrire une ligne vide si l’entrée est vide.', 'line_start' => 24, 'line_end' => 25],
                    ['title' => 'Choisir le rôle', 'explanation' => 'Le premier argument de la ligne de commande (sys.argv[1]) indique le rôle : map lance le mapper, toute autre valeur le reducer. Hadoop Streaming appelle le script avec l’argument voulu.', 'line_start' => 28, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'Séparateur \t', 'role' => 'Sépare la clé de la valeur sur chaque ligne émise.', 'effect_if_increased' => 'Hadoop Streaming considère par défaut tout ce qui précède la première tabulation comme la clé.', 'starting_value' => 'Tabulation'],
                    ['name' => 'sys.argv[1]', 'role' => 'Rôle du script : map ou reduce.', 'effect_if_increased' => 'Sans argument, le script s’arrête avec une IndexError.', 'starting_value' => 'map ou reduce'],
                ],
            ],
            [
                'slug' => 'python-mrjob',
                'language' => 'python',
                'libraries' => ['mrjob'],
                'target_versions' => ['Python 3.10', 'mrjob 0.7.4'],
                'executed' => false,
                'code' => <<<'PY'
# wc_mrjob.py : WordCount avec mrjob, la même logique écrite comme une classe Python.
# En local : python wc_mrjob.py texte.txt
# Sur Hadoop : python wc_mrjob.py -r hadoop hdfs:///user/moi/wordcount/entree
import re

from mrjob.job import MRJob
from mrjob.step import MRStep

MOT = re.compile(r"[\w']+")


class CompteMots(MRJob):
    def mapper(self, _, ligne):
        # La clé d'entrée est ignorée (None) ; la valeur est une ligne de texte.
        for mot in MOT.findall(ligne.lower()):
            yield mot, 1

    def combiner(self, mot, uns):
        # Pré-somme locale, sur chaque machine, avant l'envoi sur le réseau.
        yield mot, sum(uns)

    def reducer_somme(self, mot, comptes):
        # Tous les comptes d'un mot arrivent ensemble : on les additionne.
        yield None, (sum(comptes), mot)

    def reducer_top(self, _, paires):
        # Deuxième étape : une seule clé (None) reçoit tous les mots, on garde les 3 premiers.
        for total, mot in sorted(paires, reverse=True)[:3]:
            yield mot, total

    def steps(self):
        return [
            MRStep(mapper=self.mapper, combiner=self.combiner, reducer=self.reducer_somme),
            MRStep(reducer=self.reducer_top),
        ]


if __name__ == "__main__":
    CompteMots.run()
PY,
                'explanations' => [
                    ['title' => 'Imports et expression régulière', 'explanation' => 'MRJob est la classe de base d’un job, MRStep décrit une étape. L’expression régulière [\w\']+ repère les suites de lettres, chiffres et apostrophes : elle sépare mieux les mots que split, en ignorant la ponctuation. Les commentaires donnent les deux façons de lancer le script.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Le mapper', 'explanation' => 'mapper reçoit une clé (ignorée, d’où le nom _) et une ligne. yield émet une paire (mot, 1) sans terminer la méthode : c’est un générateur, qui peut produire autant de paires que nécessaire.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Le combiner', 'explanation' => 'combiner a la même forme qu’un reducer, mais tourne sur la sortie locale de chaque mapper. uns est un itérateur de 1 pour un mot donné ; sum les additionne. Le résultat final ne change pas, seul le volume transféré diminue.', 'line_start' => 18, 'line_end' => 20],
                    ['title' => 'Première réduction', 'explanation' => 'Contrairement au reducer Streaming, mrjob regroupe déjà les valeurs par clé : comptes contient tous les comptes partiels d’un mot. On émet une clé None et un couple (total, mot), pour que tous les mots se retrouvent dans un seul groupe à l’étape suivante.', 'line_start' => 22, 'line_end' => 24],
                    ['title' => 'Seconde étape : le classement', 'explanation' => 'reducer_top reçoit tous les couples (total, mot). sorted(..., reverse=True) les classe du plus grand total au plus petit (à égalité, par mot décroissant) et [:3] garde les trois premiers. Cette étape concentre tout sur une seule machine : acceptable pour une liste de mots distincts, pas pour des milliards de lignes.', 'line_start' => 26, 'line_end' => 29],
                    ['title' => 'Déclarer les étapes et lancer', 'explanation' => 'steps renvoie la liste des étapes, exécutées l’une après l’autre comme deux jobs MapReduce enchaînés. run() lit les options de la ligne de commande (-r local, -r hadoop, -o pour le dossier de sortie) et lance le job.', 'line_start' => 31, 'line_end' => 39],
                ],
                'parameters' => [
                    ['name' => '-r (runner)', 'role' => 'Où exécuter le job : inline (par défaut), local, hadoop ou emr.', 'effect_if_increased' => '-r hadoop soumet le job au cluster via Hadoop Streaming.', 'starting_value' => 'Sans option pour tester'],
                    ['name' => '[:3]', 'role' => 'Nombre de mots gardés dans le classement.', 'effect_if_increased' => 'Une valeur plus grande affiche plus de mots.', 'starting_value' => '3'],
                    ['name' => 'combiner', 'role' => 'Pré-agrégation locale facultative.', 'effect_if_increased' => 'Le retirer de MRStep donne le même résultat avec plus de trafic réseau.', 'starting_value' => 'Présent pour une somme'],
                ],
            ],
            [
                'slug' => 'bash-hadoop-streaming',
                'language' => 'bash',
                'libraries' => ['hadoop-streaming', 'mrjob'],
                'target_versions' => ['Hadoop 3.4', 'Python 3.10', 'mrjob 0.7.4'],
                'executed' => false,
                'code' => <<<'BASH'
# Tester la logique en local avec un tube Unix : map, tri, reduce.
printf "le chat dort\nle chien dort\nle chat mange\n" > texte.txt
cat texte.txt | python3 wc_streaming.py map | sort | python3 wc_streaming.py reduce

# Lancer le même script sur Hadoop avec Hadoop Streaming.
hdfs dfs -mkdir -p wordcount/entree && hdfs dfs -put -f texte.txt wordcount/entree/
hdfs dfs -rm -r -f wordcount/sortie_streaming
hadoop jar "$HADOOP_HOME"/share/hadoop/tools/lib/hadoop-streaming-*.jar \
    -files wc_streaming.py \
    -mapper "python3 wc_streaming.py map" \
    -combiner "python3 wc_streaming.py reduce" \
    -reducer "python3 wc_streaming.py reduce" \
    -input wordcount/entree \
    -output wordcount/sortie_streaming
hdfs dfs -cat wordcount/sortie_streaming/part-*

# Même logique avec mrjob (installation une fois : pip install mrjob).
python3 wc_mrjob.py texte.txt
python3 wc_mrjob.py -r hadoop hdfs:///user/$USER/wordcount/entree
BASH,
                'explanations' => [
                    ['title' => 'Tester sans cluster', 'explanation' => 'Le tube reproduit le fonctionnement de Hadoop sur une seule machine : la sortie du mapper passe par sort, qui regroupe les mots identiques, puis par le reducer. Si ce test donne le bon résultat, le job distribué donnera le même.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Préparer HDFS', 'explanation' => 'Le texte est copié dans HDFS et l’ancien dossier de sortie est supprimé, comme pour le WordCount Java.', 'line_start' => 5, 'line_end' => 7],
                    ['title' => 'Lancer Hadoop Streaming', 'explanation' => 'Le JAR hadoop-streaming, fourni avec Hadoop, joue le rôle du programme Java : il lance le script pour chaque tâche. -files envoie wc_streaming.py sur toutes les machines. -mapper, -combiner et -reducer donnent les commandes à exécuter ; le reducer sert aussi de combiner car la somme est associative. Les barres obliques inverses en fin de ligne continuent la commande sur la ligne suivante. La commande mapred streaming est un raccourci équivalent dans Hadoop 3.', 'line_start' => 8, 'line_end' => 15],
                    ['title' => 'Lancer mrjob', 'explanation' => 'Sans option, mrjob exécute le job dans le processus Python, ce qui est idéal pour déboguer. Avec -r hadoop, il génère lui-même la commande Hadoop Streaming, envoie le script et ses dépendances, puis affiche le résultat.', 'line_start' => 17, 'line_end' => 19],
                ],
                'parameters' => [
                    ['name' => '-files', 'role' => 'Fichiers copiés dans le dossier de travail de chaque tâche.', 'effect_if_increased' => 'Ajoutez-y tous les modules Python importés par le script.', 'starting_value' => 'wc_streaming.py'],
                    ['name' => '-combiner', 'role' => 'Commande de pré-agrégation locale (facultative).', 'effect_if_increased' => 'Sans elle, le résultat est identique mais le shuffle est plus lourd.', 'starting_value' => 'Le reducer, pour une somme'],
                    ['name' => '-numReduceTasks', 'role' => 'Nombre de reducers (non précisé ici).', 'effect_if_increased' => 'Plus de reducers donne plusieurs fichiers part-0000x ; 0 supprime l’étape reduce.', 'starting_value' => '1'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['java-bases-syntaxe', 'ligne-de-commande', 'precedente'],
    ['java-bases-syntaxe', 'java-programmation-objet', 'suivante'],
    ['java-bases-syntaxe', 'bases-python-r', 'alternative'],
    ['java-programmation-objet', 'java-bases-syntaxe', 'precedente'],
    ['java-programmation-objet', 'java-collections-generiques', 'suivante'],
    ['java-programmation-objet', 'programmation-objet-python', 'alternative'],
    ['java-collections-generiques', 'java-programmation-objet', 'precedente'],
    ['java-collections-generiques', 'java-exceptions-fichiers-csv', 'suivante'],
    ['java-exceptions-fichiers-csv', 'java-collections-generiques', 'precedente'],
    ['java-exceptions-fichiers-csv', 'java-streams-lambdas', 'suivante'],
    ['java-exceptions-fichiers-csv', 'charger-csv', 'alternative'],
    ['java-streams-lambdas', 'java-exceptions-fichiers-csv', 'precedente'],
    ['java-streams-lambdas', 'java-jdbc-requetes-preparees', 'suivante'],
    ['java-streams-lambdas', 'agreger-grouper', 'alternative'],
    ['java-jdbc-requetes-preparees', 'java-streams-lambdas', 'precedente'],
    ['java-jdbc-requetes-preparees', 'java-projet-maven', 'suivante'],
    ['java-jdbc-requetes-preparees', 'sql-select-where-order-by', 'alternative'],
    ['java-projet-maven', 'java-jdbc-requetes-preparees', 'precedente'],
    ['java-projet-maven', 'mapreduce-wordcount-java', 'suivante'],
    ['java-projet-maven', 'environnements-reproductibles', 'alternative'],
    ['mapreduce-wordcount-java', 'java-projet-maven', 'precedente'],
    ['mapreduce-wordcount-java', 'mapreduce-avance-java', 'suivante'],
    ['mapreduce-wordcount-java', 'mapreduce-python-streaming-mrjob', 'alternative'],
    ['mapreduce-avance-java', 'mapreduce-wordcount-java', 'precedente'],
    ['mapreduce-avance-java', 'mapreduce-python-streaming-mrjob', 'suivante'],
    ['mapreduce-avance-java', 'sql-jointures', 'alternative'],
    ['mapreduce-python-streaming-mrjob', 'mapreduce-avance-java', 'precedente'],
    ['mapreduce-python-streaming-mrjob', 'mapreduce-wordcount-java', 'alternative'],
    // Passerelles avec les fiches big data du lot 83.
    ['mapreduce-wordcount-java', 'ecosysteme-hadoop', 'precedente'],
    ['mapreduce-avance-java', 'spark-architecture', 'alternative'],
    ['mapreduce-python-streaming-mrjob', 'pyspark-dataframes', 'suivante'],
    ['ecosysteme-hadoop', 'mapreduce-wordcount-java', 'suivante'],
];

return [
    // Outils nouveaux, utilisés par ce lot et par le lot 91 (optimisation).
    'taxonomies' => [
        ['type' => 'outil', 'name' => 'Maven', 'slug' => 'outil-maven'],
        ['type' => 'outil', 'name' => 'JDBC', 'slug' => 'outil-jdbc'],
        ['type' => 'outil', 'name' => 'mrjob', 'slug' => 'outil-mrjob'],
        ['type' => 'outil', 'name' => 'OR-Tools', 'slug' => 'outil-ortools'],
        ['type' => 'outil', 'name' => 'CVXPY', 'slug' => 'outil-cvxpy'],
        ['type' => 'outil', 'name' => 'CVXR (R)', 'slug' => 'outil-cvxr'],
        ['type' => 'outil', 'name' => 'lpSolve (R)', 'slug' => 'outil-lpsolve'],
        ['type' => 'outil', 'name' => 'nloptr (R)', 'slug' => 'outil-nloptr'],
        ['type' => 'outil', 'name' => 'DEAP', 'slug' => 'outil-deap'],
        ['type' => 'outil', 'name' => 'GA (R)', 'slug' => 'outil-ga'],
    ],
    'fiches' => $fiches,
    'links' => $liens,
];
