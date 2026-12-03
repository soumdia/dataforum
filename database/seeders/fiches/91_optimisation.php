<?php

// Lot 91 : optimisation (formulation, programmation linéaire et en nombres entiers,
// optimisation sans contrainte, sous contraintes, convexe, descente de gradient,
// métaheuristiques, problèmes classiques), neuf fiches.
// Code non exécuté : PuLP, OR-Tools, CVXPY, DEAP, lpSolve, CVXR et GA ne sont pas installés
// sur la machine de vérification. Les outils nouveaux sont déclarés dans le lot 90.
// Exemple commun des premières fiches : un atelier fabrique x tables et y chaises.

$partie = 'Partie 21 : Optimisation';

$fiches = [
    [
        'slug' => 'optimisation-formuler-probleme',
        'title' => 'Formuler un problème d’optimisation : variables, objectif, contraintes',
        'level' => 'debutant',
        'summary' => 'Traduire une question concrète (combien de tables et de chaises fabriquer) en variables de décision, fonction objectif et contraintes, puis vérifier des solutions à la main.',
        'principle' => 'Optimiser, c’est chercher la meilleure décision parmi toutes celles qui sont possibles. Avant tout calcul, il faut formuler le problème en trois éléments. Les variables de décision sont les quantités que l’on choisit (ici x tables et y chaises par semaine). La fonction objectif est le nombre que l’on veut rendre le plus grand possible (un bénéfice) ou le plus petit possible (un coût, une erreur). Les contraintes sont les limites à respecter (heures de travail disponibles, quantités positives). Une solution qui respecte toutes les contraintes est dite admissible ; la solution optimale est la meilleure des solutions admissibles. Une contrainte saturée est utilisée à 100 % à l’optimum : c’est elle qui empêche de faire mieux. Sur un problème minuscule, on peut essayer toutes les combinaisons ; dès que le problème grandit, il faut un solveur, mais la formulation reste la même.',
        'when_to_use' => [
            'Vous devez prendre une décision chiffrée sous des limites : production, planning, budget, répartition de ressources.',
            'Vous voulez comprendre ce que minimise un modèle de machine learning (une perte) et sous quelles contraintes.',
            'Avant d’utiliser un solveur : une formulation écrite noir sur blanc évite la plupart des erreurs.',
        ],
        'when_to_avoid' => [
            'Pour résoudre un vrai problème de taille réaliste par essais exhaustifs : le nombre de combinaisons explose, utilisez un solveur (fiches suivantes).',
            'Quand l’objectif n’est pas mesurable ou que plusieurs objectifs s’opposent sans arbitrage : il faut d’abord décider de leurs poids ou fixer l’un en contrainte.',
            'Quand les données (bénéfices, temps) sont très incertaines : l’optimum calculé peut être fragile, testez plusieurs scénarios.',
        ],
        'result_reading' => 'Le programme affiche d’abord quatre plans testés à la main. Le calcul donne : (50, 0) admissible avec un bénéfice de 1500, (0, 80) admissible avec 1600, (30, 50) non admissible car il demande 110 heures de menuiserie sur 100 (son bénéfice de 1900 n’a donc aucune valeur), et (20, 60) admissible avec 1800. La recherche exhaustive sur la grille doit retrouver le plan (20, 60) avec 1800 euros. Les deux dernières lignes montrent que les deux contraintes sont saturées : 100 heures sur 100 et 80 sur 80. En R, le tableau des plans ajoute les colonnes admissible et benefice, et la ligne meilleur affiche x = 20 et y = 60. Si la recherche renvoie un plan qui viole une contrainte, vérifiez le sens des inégalités dans la fonction admissible.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier les contraintes de positivité : le calcul peut proposer de fabriquer un nombre négatif de chaises.',
            'Retenir la solution au meilleur objectif sans vérifier qu’elle est admissible, comme le plan (30, 50).',
            'Confondre maximiser et minimiser, ou se tromper de sens dans une inégalité : le solveur trouve alors l’optimum d’un autre problème.',
            'Mélanger les unités (heures et minutes, euros et milliers d’euros) dans une même contrainte.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'objectif-optimiser', 'etape-preparer', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-base',
                'language' => 'python',
                'libraries' => ['Python (bibliothèque standard)'],
                'target_versions' => ['Python 3.12'],
                'executed' => false,
                'code' => <<<'PY'
# Atelier : x tables et y chaises fabriquées par semaine.
# 1. Fonction objectif : bénéfice à maximiser (30 euros par table, 20 euros par chaise).
def benefice(x, y):
    return 30 * x + 20 * y


# 2. Contraintes : heures de menuiserie, heures de finition, quantités positives.
def admissible(x, y):
    menuiserie = 2 * x + 1 * y <= 100   # 100 heures de menuiserie disponibles
    finition = 1 * x + 1 * y <= 80      # 80 heures de finition disponibles
    return menuiserie and finition and x >= 0 and y >= 0


# 3. Vérifier quelques plans de production proposés à la main.
for x, y in [(50, 0), (0, 80), (30, 50), (20, 60)]:
    print(f"x={x:>2}, y={y:>2} : admissible={admissible(x, y)}, bénéfice={benefice(x, y)}")

# 4. Recherche exhaustive sur une grille entière (possible car le problème est minuscule).
meilleur = max(
    ((x, y) for x in range(101) for y in range(101) if admissible(x, y)),
    key=lambda p: benefice(*p),
)
print("Meilleur plan sur la grille :", meilleur, "bénéfice", benefice(*meilleur))

# 5. Contraintes saturées (utilisées à 100 %) au meilleur point.
x, y = meilleur
print("Heures de menuiserie utilisées :", 2 * x + y, "/ 100")
print("Heures de finition utilisées :", x + y, "/ 80")
PY,
                'explanations' => [
                    ['title' => 'La fonction objectif', 'explanation' => 'Les variables de décision sont x (tables) et y (chaises). Une table rapporte 30 euros, une chaise 20 : la fonction benefice traduit cette phrase en formule. C’est le nombre que l’on veut rendre maximal.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Les contraintes', 'explanation' => 'Une table demande 2 heures de menuiserie et 1 heure de finition, une chaise 1 heure de chaque. Chaque contrainte est une comparaison qui vaut True ou False. Un plan est admissible si toutes sont vraies, y compris la positivité des quantités.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Tester des plans à la main', 'explanation' => 'La boucle parcourt quatre plans proposés et affiche, pour chacun, s’il respecte les contraintes et le bénéfice qu’il rapporterait. Le format :>2 aligne les nombres sur deux caractères.', 'line_start' => 14, 'line_end' => 16],
                    ['title' => 'Recherche exhaustive', 'explanation' => 'L’expression entre parenthèses génère tous les couples entiers de 0 à 100 qui sont admissibles ; max garde celui dont le bénéfice est le plus grand (key indique le critère, *p décompose le couple en deux arguments). Cela fait 10 201 essais : impossible pour un vrai problème, mais parfait pour comprendre.', 'line_start' => 18, 'line_end' => 23],
                    ['title' => 'Repérer les contraintes saturées', 'explanation' => 'On recalcule les heures utilisées au meilleur plan. Une contrainte utilisée à 100 % est saturée : c’est elle qui bloque. Disposer d’une heure de plus de cette ressource augmenterait le bénéfice, idée développée dans la fiche sur la dualité.', 'line_start' => 25, 'line_end' => 28],
                ],
                'parameters' => [
                    ['name' => 'Coefficients de l’objectif (30, 20)', 'role' => 'Bénéfice unitaire de chaque produit.', 'effect_if_increased' => 'Si la chaise rapportait plus de 30 euros, l’optimum basculerait vers le plan (0, 80).', 'starting_value' => '30 et 20'],
                    ['name' => 'Seconds membres (100, 80)', 'role' => 'Quantité disponible de chaque ressource.', 'effect_if_increased' => 'Plus d’heures disponibles agrandit la région admissible et augmente le bénéfice maximal.', 'starting_value' => '100 et 80 heures'],
                    ['name' => 'range(101)', 'role' => 'Étendue de la grille de recherche.', 'effect_if_increased' => 'Une grille plus grande est plus sûre mais le temps de calcul croît comme le carré de sa taille.', 'starting_value' => '0 à 100'],
                ],
            ],
            [
                'slug' => 'r-base',
                'language' => 'r',
                'libraries' => ['base'],
                'target_versions' => ['R 4.4'],
                'executed' => false,
                'code' => <<<'RCODE'
# Atelier : x tables et y chaises fabriquées par semaine.
# 1. Fonction objectif : bénéfice à maximiser (30 euros par table, 20 euros par chaise).
benefice <- function(x, y) 30 * x + 20 * y

# 2. Contraintes : heures de menuiserie, heures de finition, quantités positives.
admissible <- function(x, y) {
  menuiserie <- 2 * x + 1 * y <= 100   # 100 heures disponibles
  finition <- 1 * x + 1 * y <= 80      # 80 heures disponibles
  menuiserie & finition & x >= 0 & y >= 0
}

# 3. Vérifier quelques plans proposés à la main.
plans <- data.frame(x = c(50, 0, 30, 20), y = c(0, 80, 50, 60))
plans$admissible <- admissible(plans$x, plans$y)
plans$benefice <- benefice(plans$x, plans$y)
print(plans)

# 4. Recherche exhaustive sur une grille entière (possible car le problème est minuscule).
grille <- expand.grid(x = 0:100, y = 0:100)
grille <- grille[admissible(grille$x, grille$y), ]
meilleur <- grille[which.max(benefice(grille$x, grille$y)), ]
print(meilleur)

# 5. Contraintes saturées au meilleur point.
cat("Menuiserie :", 2 * meilleur$x + meilleur$y, "/ 100\n")
cat("Finition :", meilleur$x + meilleur$y, "/ 80\n")
RCODE,
                'explanations' => [
                    ['title' => 'La fonction objectif', 'explanation' => 'benefice traduit en formule le gain de 30 euros par table et 20 euros par chaise. Les opérations de R étant vectorisées, la fonction accepte aussi des vecteurs de plans.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Les contraintes', 'explanation' => 'Chaque comparaison renvoie TRUE ou FALSE. L’opérateur & (et non &&) combine des vecteurs élément par élément, ce qui permet de tester des milliers de plans d’un coup.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'Tester des plans à la main', 'explanation' => 'Les plans candidats sont rangés dans un data.frame ; on ajoute deux colonnes calculées, admissible et benefice, puis on affiche le tableau.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Recherche exhaustive', 'explanation' => 'expand.grid crée toutes les combinaisons de x et y entre 0 et 100. On garde les lignes admissibles, puis which.max donne le numéro de la ligne au bénéfice maximal.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Contraintes saturées', 'explanation' => 'Les heures utilisées au meilleur plan sont comparées aux heures disponibles. Une ressource utilisée entièrement est le facteur limitant.', 'line_start' => 24, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'Coefficients de l’objectif', 'role' => 'Bénéfice unitaire de chaque produit.', 'effect_if_increased' => 'Changer leur rapport peut déplacer l’optimum vers un autre sommet de la région admissible.', 'starting_value' => '30 et 20'],
                    ['name' => 'expand.grid(x = 0:100, y = 0:100)', 'role' => 'Ensemble des plans essayés.', 'effect_if_increased' => 'Une grille plus fine ou plus large coûte plus de mémoire.', 'starting_value' => '0:100'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'programmation-lineaire',
        'title' => 'Programmation linéaire : résolution graphique, simplexe et dualité',
        'level' => 'intermediaire',
        'summary' => 'Résoudre le problème de l’atelier avec un solveur de programmation linéaire (SciPy linprog, PuLP, lpSolve), lire les prix fictifs et vérifier la dualité.',
        'principle' => 'Un programme linéaire a un objectif et des contraintes qui sont tous des sommes de variables multipliées par des constantes. La région admissible est alors un polygone (un polyèdre en dimension plus grande), et l’optimum se trouve toujours sur un de ses sommets. En dimension 2, on peut le voir graphiquement : on trace les droites des contraintes, puis on fait glisser la droite de l’objectif jusqu’au dernier sommet touché. L’algorithme du simplexe généralise cette idée : il passe d’un sommet à un sommet voisin meilleur, jusqu’à ce qu’aucun voisin n’améliore l’objectif. Les solveurs modernes (HiGHS, CBC, lp_solve) combinent simplexe et méthodes de points intérieurs. À chaque programme linéaire correspond un problème dual, dont les variables sont les prix fictifs (shadow prices) des contraintes : le gain obtenu avec une unité de ressource en plus. À l’optimum, les deux problèmes ont la même valeur : c’est la dualité forte.',
        'when_to_use' => [
            'Planifier une production, un mélange (aliments, carburants), une répartition de budget, quand gains et consommations sont proportionnels aux quantités.',
            'Savoir quelle ressource limite le résultat et combien vaudrait une unité supplémentaire (prix fictifs).',
            'Résoudre des problèmes de grande taille (des milliers de variables) en quelques secondes avec un solveur.',
        ],
        'when_to_avoid' => [
            'Quand les variables doivent être entières (nombre de camions, décision oui ou non) : utilisez la programmation en nombres entiers.',
            'Quand l’objectif ou les contraintes ne sont pas linéaires (rendements décroissants, produits de variables) : passez à l’optimisation non linéaire ou convexe.',
            'Quand les coefficients sont très incertains : complétez par une analyse de sensibilité ou une optimisation robuste.',
        ],
        'result_reading' => 'Tous les programmes doivent trouver le même optimum : 20 tables et 60 chaises, pour un bénéfice de 1800 euros. Avec SciPy, status vaut 0 et le message annonce une solution optimale ; les prix fictifs valent 10 et 10 (une heure de menuiserie ou de finition en plus rapporterait 10 euros) et les marges sont nulles, car les deux contraintes sont saturées. Le problème dual (u, v) donne (10, 10) et la valeur 1800, égale à celle du primal : c’est la dualité forte. PuLP affiche le statut Optimal, les mêmes prix fictifs (attribut pi) et, après l’ajout d’une heure de menuiserie, un bénéfice de 1810, ce qui confirme le prix fictif. lpSolve affiche status 0, la solution 20 et 60, la valeur 1800 et les prix fictifs 10 et 10. Le tableau des sommets donne 0, 1500, 1800 et 1600 : le maximum est bien atteint au sommet (20, 60).',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier que linprog minimise toujours : pour maximiser, il faut changer le signe de l’objectif, puis celui de la valeur trouvée.',
            'Oublier les bornes des variables : linprog suppose x ≥ 0 par défaut, mais d’autres outils non, et l’inverse peut aussi surprendre.',
            'Ignorer le statut du solveur : un problème infaisable (contraintes contradictoires) ou non borné ne renvoie pas une solution utilisable.',
            'Interpréter un prix fictif loin de la solution : il n’est valable que pour de petites variations de la ressource, tant que les mêmes contraintes restent saturées.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-scipy', 'outil-pulp', 'outil-lpsolve'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['scipy', 'numpy'],
                'target_versions' => ['Python 3.12', 'SciPy 1.14', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from scipy.optimize import linprog

# Maximiser 30x + 20y revient à minimiser -30x - 20y (linprog minimise toujours).
c = np.array([-30, -20])
A_ub = np.array([[2, 1],    # menuiserie : 2x + y <= 100
                 [1, 1]])   # finition   :  x + y <= 80
b_ub = np.array([100, 80])

res = linprog(c, A_ub=A_ub, b_ub=b_ub, bounds=[(0, None), (0, None)], method="highs")
print(res.status, res.message)
print("Plan optimal : x =", res.x.round(2), "; bénéfice =", round(-res.fun, 2))

# Dualité : prix fictifs des contraintes, renvoyés par le solveur HiGHS.
# marginals est la dérivée de l'objectif minimisé : on change le signe pour le bénéfice.
print("Prix fictifs :", (-res.ineqlin.marginals).round(2))
print("Marges (heures non utilisées) :", res.slack.round(2))

# Problème dual : minimiser 100u + 80v sous 2u + v >= 30, u + v >= 20, u, v >= 0.
dual = linprog([100, 80], A_ub=-A_ub.T, b_ub=-np.array([30, 20]), bounds=[(0, None)] * 2, method="highs")
print("Dual : u, v =", dual.x.round(2), "; valeur =", round(dual.fun, 2))

# Résolution graphique : sommets de la région admissible et bénéfice en chacun.
for sommet in [(0, 0), (50, 0), (20, 60), (0, 80)]:
    print(sommet, 30 * sommet[0] + 20 * sommet[1])
PY,
                'explanations' => [
                    ['title' => 'Écrire le problème sous forme matricielle', 'explanation' => 'linprog attend un vecteur de coûts c à minimiser, une matrice A_ub et un vecteur b_ub tels que A_ub @ x <= b_ub. Chaque ligne de A_ub est une contrainte, chaque colonne une variable. Pour maximiser le bénéfice, on minimise son opposé.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Résoudre', 'explanation' => 'bounds donne les bornes de chaque variable : (0, None) signifie positive et sans maximum. method="highs" utilise le solveur HiGHS, qui choisit entre simplexe et points intérieurs. res.status vaut 0 en cas de succès ; res.x contient la solution et res.fun la valeur minimisée, dont on reprend l’opposé.', 'line_start' => 10, 'line_end' => 12],
                    ['title' => 'Lire les prix fictifs', 'explanation' => 'res.ineqlin.marginals donne, pour chaque contrainte, la variation de l’objectif minimisé quand on augmente son second membre d’une unité. Le signe est inversé pour retrouver le gain sur le bénéfice. res.slack donne la marge de chaque contrainte : 0 pour une contrainte saturée.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Résoudre le dual', 'explanation' => 'Le dual échange les rôles : une variable par contrainte du primal (u pour la menuiserie, v pour la finition), les seconds membres deviennent les coûts, la matrice est transposée et les inégalités changent de sens. Comme linprog n’accepte que des contraintes ≤, on multiplie par -1. Sa valeur optimale doit égaler celle du primal.', 'line_start' => 19, 'line_end' => 21],
                    ['title' => 'La vue graphique', 'explanation' => 'Les quatre sommets du polygone admissible sont les intersections des droites de contraintes et des axes. Calculer le bénéfice en chacun suffit à trouver l’optimum, car un programme linéaire atteint toujours son optimum sur un sommet.', 'line_start' => 23, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Algorithme utilisé par linprog.', 'effect_if_increased' => '"highs-ds" force le simplexe dual, "highs-ipm" les points intérieurs ; "highs" choisit seul.', 'starting_value' => '"highs"'],
                    ['name' => 'bounds', 'role' => 'Bornes inférieure et supérieure de chaque variable.', 'effect_if_increased' => 'Une borne supérieure (par exemple 40 tables au plus) ajoute une contrainte et peut changer l’optimum.', 'starting_value' => '(0, None)'],
                    ['name' => 'b_ub', 'role' => 'Ressources disponibles (seconds membres).', 'effect_if_increased' => 'Une heure de plus d’une ressource saturée augmente le bénéfice de son prix fictif.', 'starting_value' => '[100, 80]'],
                ],
            ],
            [
                'slug' => 'python-pulp',
                'language' => 'python',
                'libraries' => ['pulp'],
                'target_versions' => ['Python 3.12', 'PuLP 2.9'],
                'executed' => false,
                'code' => <<<'PY'
import pulp

modele = pulp.LpProblem("atelier", pulp.LpMaximize)
x = pulp.LpVariable("tables", lowBound=0)
y = pulp.LpVariable("chaises", lowBound=0)

modele += 30 * x + 20 * y, "benefice"            # la première expression ajoutée est l'objectif
modele += 2 * x + y <= 100, "menuiserie"
modele += x + y <= 80, "finition"

statut = modele.solve(pulp.PULP_CBC_CMD(msg=False))
print("Statut :", pulp.LpStatus[statut])
print("Tables :", x.value(), "; chaises :", y.value())
print("Bénéfice :", pulp.value(modele.objective))

# Dualité : prix fictif (pi) et marge (slack) de chaque contrainte.
for nom, contrainte in modele.constraints.items():
    print(f"{nom} : prix fictif = {contrainte.pi}, marge = {contrainte.slack}")

# Analyse de sensibilité : une heure de menuiserie en plus.
modele.constraints["menuiserie"].changeRHS(101)
modele.solve(pulp.PULP_CBC_CMD(msg=False))
print("Bénéfice avec 101 heures :", pulp.value(modele.objective))
PY,
                'explanations' => [
                    ['title' => 'Créer le modèle et les variables', 'explanation' => 'PuLP décrit le problème avec des objets Python lisibles. LpProblem crée un problème de maximisation ; LpVariable crée une variable continue, ici positive grâce à lowBound=0.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Ajouter objectif et contraintes', 'explanation' => 'L’opérateur += ajoute au modèle une expression (l’objectif, la première fois) ou une inégalité (une contrainte). Le texte après la virgule nomme l’élément, ce qui permet de le retrouver ensuite.', 'line_start' => 7, 'line_end' => 9],
                    ['title' => 'Résoudre et lire la solution', 'explanation' => 'solve appelle le solveur CBC fourni avec PuLP ; msg=False masque son journal. LpStatus traduit le code de statut en texte (Optimal, Infeasible, Unbounded). value() lit la valeur d’une variable ou de l’objectif.', 'line_start' => 11, 'line_end' => 14],
                    ['title' => 'Prix fictifs et marges', 'explanation' => 'Après la résolution d’un programme linéaire continu, chaque contrainte porte son prix fictif (pi, la variable duale) et sa marge (slack, ressource non utilisée). Ces valeurs ne sont pas définies pour un problème en nombres entiers.', 'line_start' => 16, 'line_end' => 18],
                    ['title' => 'Vérifier par une nouvelle résolution', 'explanation' => 'changeRHS remplace le second membre de la contrainte nommée menuiserie. On résout à nouveau : le bénéfice doit augmenter exactement du prix fictif, ce qui vérifie concrètement la notion de dualité.', 'line_start' => 20, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'LpMaximize', 'role' => 'Sens de l’optimisation.', 'effect_if_increased' => 'LpMinimize chercherait le plus petit objectif (ici 0, ne rien produire).', 'starting_value' => 'LpMaximize pour un bénéfice'],
                    ['name' => 'lowBound', 'role' => 'Borne inférieure de la variable.', 'effect_if_increased' => 'Une borne inférieure de 10 imposerait de fabriquer au moins 10 unités.', 'starting_value' => '0'],
                    ['name' => 'changeRHS', 'role' => 'Change le second membre d’une contrainte existante.', 'effect_if_increased' => 'Une forte hausse finit par désaturer la contrainte : le gain par heure tombe alors à 0.', 'starting_value' => '101'],
                ],
            ],
            [
                'slug' => 'r-lpsolve',
                'language' => 'r',
                'libraries' => ['lpSolve'],
                'target_versions' => ['R 4.4', 'lpSolve 5.6'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lpSolve))

objectif <- c(30, 20)                       # bénéfice par table et par chaise
contraintes <- matrix(c(2, 1,               # menuiserie
                        1, 1),              # finition
                      nrow = 2, byrow = TRUE)
sens <- c("<=", "<=")
seconds_membres <- c(100, 80)

sol <- lp("max", objectif, contraintes, sens, seconds_membres, compute.sens = TRUE)
print(sol$status)                           # 0 = solution optimale trouvée
print(sol$solution)                         # x (tables), y (chaises)
print(sol$objval)                           # bénéfice maximal

# Dualité : prix fictifs des contraintes (les valeurs suivantes concernent les variables).
print(sol$duals[1:2])

# Problème dual : minimiser 100u + 80v sous t(A) u >= c.
dual <- lp("min", seconds_membres, t(contraintes), c(">=", ">="), objectif)
print(dual$solution)
print(dual$objval)

# Résolution graphique : sommets de la région admissible.
sommets <- data.frame(x = c(0, 50, 20, 0), y = c(0, 0, 60, 80))
sommets$benefice <- 30 * sommets$x + 20 * sommets$y
print(sommets)
RCODE,
                'explanations' => [
                    ['title' => 'Décrire le problème', 'explanation' => 'lpSolve attend quatre éléments : le vecteur des coefficients de l’objectif, la matrice des contraintes (une ligne par contrainte, remplie ligne par ligne grâce à byrow = TRUE), le sens de chaque contrainte et les seconds membres.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Résoudre', 'explanation' => 'lp("max", ...) maximise. compute.sens = TRUE demande l’analyse de sensibilité, qui contient les prix fictifs. status vaut 0 en cas de succès et 2 si le problème est infaisable.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Lire les prix fictifs', 'explanation' => 'sol$duals contient d’abord une valeur par contrainte (les prix fictifs), puis une valeur par variable (les coûts réduits). On garde les deux premières.', 'line_start' => 15, 'line_end' => 16],
                    ['title' => 'Le problème dual', 'explanation' => 'Le dual se construit en transposant la matrice, en échangeant objectif et seconds membres et en inversant le sens des inégalités. Ses variables sont les prix des ressources ; sa valeur optimale égale celle du primal.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Les sommets', 'explanation' => 'Le tableau reprend les quatre sommets de la région admissible et leur bénéfice, pour vérifier graphiquement le résultat du solveur.', 'line_start' => 23, 'line_end' => 26],
                ],
                'parameters' => [
                    ['name' => 'compute.sens', 'role' => 'Active le calcul des prix fictifs et des plages de sensibilité.', 'effect_if_increased' => 'Avec FALSE (défaut), sol$duals n’est pas rempli.', 'starting_value' => 'TRUE'],
                    ['name' => 'const.dir', 'role' => 'Sens de chaque contrainte : "<=", ">=" ou "=".', 'effect_if_increased' => 'Changer un sens change la région admissible.', 'starting_value' => 'c("<=", "<=")'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'programmation-nombres-entiers',
        'title' => 'Programmation en nombres entiers : variables entières, binaires, séparation et évaluation',
        'level' => 'avance',
        'summary' => 'Imposer des quantités entières et des décisions oui ou non, comparer avec la relaxation continue et comprendre pourquoi arrondir ne suffit pas.',
        'principle' => 'Beaucoup de décisions ne peuvent pas être fractionnaires : on ne fabrique pas 1,5 meuble, on ouvre ou non une usine. La programmation linéaire en nombres entiers (PLNE) ajoute la contrainte que certaines variables soient entières, ou binaires (0 ou 1) pour une décision oui ou non. Une variable binaire permet aussi d’exprimer un coût fixe ou une option : louer une machine coûte 2 mais apporte 6 heures de capacité. La relaxation continue est le même problème sans la contrainte d’intégrité : son optimum est toujours au moins aussi bon que celui du problème entier, ce qui en fait une borne. Arrondir la solution relaxée donne souvent une solution non admissible ou sous-optimale. Les solveurs utilisent la séparation et évaluation (branch and bound) : ils résolvent la relaxation, choisissent une variable fractionnaire (par exemple x = 1,5), créent deux sous-problèmes (x ≤ 1 et x ≥ 2), et abandonnent toute branche dont la borne est moins bonne que la meilleure solution entière déjà trouvée.',
        'when_to_use' => [
            'Les décisions portent sur des unités indivisibles (camions, personnes, machines) ou sur des choix oui ou non.',
            'Le problème comporte des coûts fixes, des seuils minimums de production ou des conditions logiques (si A alors B).',
            'Vous devez planifier, affecter ou ordonnancer et les solutions fractionnaires n’ont pas de sens.',
        ],
        'when_to_avoid' => [
            'Quand les quantités sont grandes (des milliers d’unités) : la relaxation continue arrondie est souvent suffisante et bien plus rapide.',
            'Pour des problèmes énormes avec beaucoup de variables binaires : le temps de calcul peut exploser, il faut une limite de temps, une métaheuristique ou une reformulation.',
            'Quand l’objectif est non linéaire : il faut d’autres outils (programmation non linéaire en nombres entiers, métaheuristiques).',
        ],
        'result_reading' => 'Le problème de base est : maximiser 5x + 4y sous 6x + 4y ≤ 24 et x + 2y ≤ 6. La relaxation continue doit donner x = 3, y = 1,5 et un bénéfice de 21. Le problème en nombres entiers donne x = 4, y = 0 et un bénéfice de 20 : il est moins bon que la relaxation, ce qui est normal. L’arrondi naïf de la relaxation, (3, 1), ne rapporte que 19 : arrondir ne donne pas l’optimum entier. Avec l’option binaire, le solveur choisit de louer la machine (option = 1) et produit x = 5, y = 0, pour un bénéfice net de 23 (25 moins le coût fixe de 2). En R, le tableau compare les deux solutions (la troisième colonne est l’option, bloquée à 0) et l’écart d’intégrité vaut 1. Si le statut n’est pas Optimal, vérifiez qu’il existe au moins une solution entière admissible.',
        'report_sentence' => null,
        'common_errors' => [
            'Arrondir la solution de la relaxation continue et la croire optimale : elle peut être sous-optimale, voire violer une contrainte.',
            'Choisir une constante « grand M » énorme pour relier une variable binaire à une variable continue : le solveur devient lent et numériquement instable. Prenez la plus petite valeur valide.',
            'Oublier de déclarer la variable comme binaire : elle peut prendre 0,5 et l’option est « à moitié » louée.',
            'Lancer un gros problème sans limite de temps : le solveur peut tourner des heures. Fixez une limite et lisez l’écart (gap) entre la meilleure solution et la borne.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-pulp', 'outil-lpsolve'],
        'variants' => [
            [
                'slug' => 'python-pulp',
                'language' => 'python',
                'libraries' => ['pulp'],
                'target_versions' => ['Python 3.12', 'PuLP 2.9'],
                'executed' => false,
                'code' => <<<'PY'
import pulp


def resoudre(entier, avec_option):
    cat = "Integer" if entier else "Continuous"
    m = pulp.LpProblem("production", pulp.LpMaximize)
    x = pulp.LpVariable("x", lowBound=0, cat=cat)
    y = pulp.LpVariable("y", lowBound=0, cat=cat)
    option = pulp.LpVariable("option", cat="Binary")    # 1 = on loue une machine en plus
    m += 5 * x + 4 * y - 2 * option                     # bénéfice net (coût fixe de 2)
    m += 6 * x + 4 * y <= 24 + 6 * option, "machine"    # 6 heures de plus si option = 1
    m += x + 2 * y <= 6, "main_oeuvre"
    if not avec_option:
        m += option == 0, "sans_option"
    m.solve(pulp.PULP_CBC_CMD(msg=False))
    return pulp.LpStatus[m.status], x.value(), y.value(), option.value(), pulp.value(m.objective)


# 1. Relaxation continue : les variables peuvent prendre des valeurs fractionnaires.
print("Relaxation :", resoudre(entier=False, avec_option=False))
# 2. Problème en nombres entiers : arrondir la relaxation ne suffit pas.
print("Entier :", resoudre(entier=True, avec_option=False))
print("Arrondi de la relaxation (3, 1) : bénéfice", 5 * 3 + 4 * 1)
# 3. Variable binaire : décision oui ou non de louer une machine.
print("Avec option :", resoudre(entier=True, avec_option=True))
PY,
                'explanations' => [
                    ['title' => 'Des variables entières ou continues', 'explanation' => 'La fonction resoudre construit le même modèle de deux façons : avec cat="Integer", x et y ne peuvent prendre que des valeurs entières ; avec "Continuous", c’est la relaxation. option est une variable binaire (cat="Binary"), qui vaut 0 ou 1.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Objectif et contraintes', 'explanation' => 'Le bénéfice net retire 2 si l’option est prise. La contrainte machine voit sa capacité passer de 24 à 30 heures quand option = 1 : c’est la façon linéaire d’écrire « si on loue, on a plus d’heures ». Sans option, une contrainte supplémentaire force option à 0.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Résoudre', 'explanation' => 'CBC applique la séparation et évaluation dès qu’une variable entière ou binaire est présente. La fonction renvoie le statut, les valeurs des variables et l’objectif.', 'line_start' => 15, 'line_end' => 16],
                    ['title' => 'Relaxation, entier et arrondi', 'explanation' => 'On compare la relaxation (borne supérieure), le vrai optimum entier et le bénéfice obtenu en arrondissant à la baisse la solution relaxée. L’écart entre les deux premiers est l’écart d’intégrité.', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Décision binaire', 'explanation' => 'Le dernier appel laisse le solveur décider de louer ou non la machine : il compare implicitement les deux branches option = 0 et option = 1.', 'line_start' => 24, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'cat', 'role' => 'Type de variable : Continuous, Integer ou Binary.', 'effect_if_increased' => 'Passer de Continuous à Integer peut multiplier le temps de calcul sur un gros problème.', 'starting_value' => '"Integer" pour des quantités indivisibles'],
                    ['name' => 'Coût fixe de l’option', 'role' => 'Montant retiré du bénéfice si option = 1.', 'effect_if_increased' => 'Au-delà de 5, louer la machine ne vaut plus la peine et option repasse à 0.', 'starting_value' => '2'],
                    ['name' => 'timeLimit', 'role' => 'Limite de temps du solveur (non utilisée ici), à passer à PULP_CBC_CMD.', 'effect_if_increased' => 'Plus de temps rapproche la solution trouvée de l’optimum prouvé.', 'starting_value' => '60 secondes pour un gros problème'],
                ],
            ],
            [
                'slug' => 'r-lpsolve',
                'language' => 'r',
                'libraries' => ['lpSolve'],
                'target_versions' => ['R 4.4', 'lpSolve 5.6'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lpSolve))

# Variables : x, y (quantités) et option (binaire : louer une machine, coût fixe 2).
objectif <- c(5, 4, -2)
A <- matrix(c(6, 4, -6,    # machine : 6x + 4y - 6 option <= 24
              1, 2,  0,    # main-d'oeuvre : x + 2y <= 6
              0, 0,  1),   # option <= borne
            nrow = 3, byrow = TRUE)
sens <- c("<=", "<=", "<=")
b <- c(24, 6, 0)           # option bloquée à 0 dans un premier temps

# 1. Relaxation continue, puis problème en nombres entiers.
relax <- lp("max", objectif, A, sens, b)
entier <- lp("max", objectif, A, sens, b, int.vec = 1:2)
print(rbind(relaxation = c(relax$solution, relax$objval),
            entier = c(entier$solution, entier$objval)))

# 2. On autorise l'option : variable binaire (0 ou 1).
b[3] <- 1
avec_option <- lp("max", objectif, A, sens, b, int.vec = 1:2, binary.vec = 3)
print(c(avec_option$solution, benefice = avec_option$objval))

# 3. Écart d'intégrité : ce que coûte l'obligation de produire des quantités entières.
cat("Écart relaxation - entier :", relax$objval - entier$objval, "\n")
RCODE,
                'explanations' => [
                    ['title' => 'Écrire le modèle', 'explanation' => 'Les trois variables sont x, y et option. La capacité supplémentaire de la machine est passée à gauche de l’inégalité (-6 option), car lpSolve attend des seconds membres constants. La troisième ligne borne option, d’abord à 0.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Relaxation et problème entier', 'explanation' => 'Sans argument supplémentaire, lp résout la relaxation continue. int.vec = 1:2 impose que les variables 1 et 2 (x et y) soient entières ; lpSolve applique alors la séparation et évaluation. rbind empile les deux résultats pour les comparer.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Variable binaire', 'explanation' => 'On relâche la borne de l’option à 1, puis binary.vec = 3 déclare la troisième variable binaire. Le solveur décide s’il vaut la peine de payer le coût fixe.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Écart d’intégrité', 'explanation' => 'La différence entre la valeur de la relaxation et celle du problème entier mesure la perte due à l’intégrité. Plus elle est petite, plus la relaxation est une bonne approximation.', 'line_start' => 23, 'line_end' => 24],
                ],
                'parameters' => [
                    ['name' => 'int.vec', 'role' => 'Indices des variables entières.', 'effect_if_increased' => 'Plus de variables entières rend la résolution plus longue.', 'starting_value' => '1:2'],
                    ['name' => 'binary.vec', 'role' => 'Indices des variables binaires.', 'effect_if_increased' => 'Chaque variable binaire peut doubler le nombre de branches à explorer dans le pire cas.', 'starting_value' => '3'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimisation-sans-contrainte',
        'title' => 'Optimisation sans contrainte : gradient, Newton et quasi-Newton (BFGS)',
        'level' => 'intermediaire',
        'summary' => 'Minimiser une fonction difficile (Rosenbrock) avec une descente de gradient, la méthode de Newton, BFGS et Nelder-Mead, et comparer leur nombre d’évaluations.',
        'principle' => 'Sans contrainte, chercher le minimum d’une fonction dérivable revient à chercher un point où son gradient (le vecteur des dérivées partielles) est nul. La descente de gradient avance pas à pas dans la direction opposée au gradient, avec un pas fixe : simple, mais lente dans une vallée étroite. La méthode de Newton utilise aussi la hessienne (la matrice des dérivées secondes), qui décrit la courbure : elle saute directement au minimum de l’approximation quadratique locale et converge en très peu d’itérations près de la solution, mais chaque itération coûte cher. Les méthodes quasi-Newton comme BFGS (Broyden, Fletcher, Goldfarb, Shanno) construisent une approximation de la hessienne à partir des gradients successifs : c’est le meilleur compromis dans la plupart des cas, et la méthode par défaut de nombreux logiciels. Nelder-Mead, enfin, n’utilise aucune dérivée et déplace un triangle de points : utile quand le gradient est inconnu, mais lent en grande dimension. La fonction de Rosenbrock, dont le minimum est au fond d’une vallée courbe, est le test classique de ces méthodes.',
        'when_to_use' => [
            'Estimer les paramètres d’un modèle en minimisant une perte ou en maximisant une vraisemblance sans formule exacte.',
            'Ajuster une fonction non linéaire à des données (courbe de croissance, modèle pharmacocinétique).',
            'Choisir une méthode adaptée quand l’optimiseur par défaut converge mal ou trop lentement.',
        ],
        'when_to_avoid' => [
            'Quand les paramètres doivent respecter des limites (positivité, somme égale à 1) : utilisez des bornes (L-BFGS-B) ou une méthode sous contraintes.',
            'Quand la fonction a de nombreux minimums locaux : ces méthodes locales s’arrêtent au plus proche ; essayez plusieurs départs ou une métaheuristique.',
            'Pour des millions de paramètres et de données (réseaux de neurones) : la hessienne est trop grosse, on utilise des variantes stochastiques de la descente de gradient.',
        ],
        'result_reading' => 'La descente de gradient à pas fixe s’approche du minimum (1, 1) sans l’atteindre en 5000 itérations : elle progresse très lentement le long de la vallée, et f reste nettement au-dessus de 0. Newton-CG et BFGS doivent trouver x proche de (1, 1) et une valeur de f de l’ordre de 1e-10 ou moins, en quelques dizaines d’itérations. Nelder-Mead trouve aussi le minimum, avec un nombre d’évaluations de la fonction nettement plus élevé, car il n’utilise pas le gradient. La norme du gradient au point BFGS doit être très petite (moins de 1e-5) : c’est le signe d’un point stationnaire. En R, le tableau compare BFGS, Nelder-Mead et nlm ; le code de convergence 0 signifie succès, et les deux valeurs propres positives de la hessienne confirment qu’il s’agit d’un minimum. Un code de convergence 1 signifie que le nombre maximal d’itérations a été atteint.',
        'report_sentence' => null,
        'common_errors' => [
            'Fournir un gradient faux : BFGS s’arrête loin du minimum ou en annonçant un échec. Comparez votre gradient à une approximation numérique (scipy.optimize.check_grad).',
            'Ignorer le message de convergence (success, convergence) et utiliser un résultat inachevé.',
            'Partir d’un seul point initial pour une fonction à plusieurs minimums : le résultat dépend du départ.',
            'Utiliser des variables d’échelles très différentes : la descente zigzague. Standardisez ou reparamétrez.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'domaine-mathematiques', 'objectif-optimiser', 'etape-entrainer', 'outil-scipy', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['scipy', 'numpy'],
                'target_versions' => ['Python 3.12', 'SciPy 1.14', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from scipy.optimize import minimize, rosen, rosen_der, rosen_hess

# Fonction de Rosenbrock : minimum global 0 en (1, 1), au fond d'une vallée courbe.
x0 = np.array([-1.2, 1.0])

# 1. Descente de gradient à pas fixe, écrite à la main.
x = x0.copy()
for _ in range(5000):
    x = x - 0.001 * rosen_der(x)
print("Gradient (5000 itérations) :", x.round(4), "f =", round(rosen(x), 6))

# 2. Newton : utilise aussi la dérivée seconde (hessienne).
res_newton = minimize(rosen, x0, jac=rosen_der, hess=rosen_hess, method="Newton-CG")
# 3. Quasi-Newton BFGS : approxime la hessienne à partir des gradients successifs.
res_bfgs = minimize(rosen, x0, jac=rosen_der, method="BFGS")
# 4. Nelder-Mead : sans aucune dérivée.
res_nm = minimize(rosen, x0, method="Nelder-Mead")

for nom, r in [("Newton-CG", res_newton), ("BFGS", res_bfgs), ("Nelder-Mead", res_nm)]:
    print(f"{nom:12s} x = {r.x.round(4)}  f = {r.fun:.2e}  itérations = {r.nit}  évaluations = {r.nfev}")

# Le gradient doit être (presque) nul au minimum trouvé.
print("Norme du gradient (BFGS) :", np.linalg.norm(rosen_der(res_bfgs.x)))
PY,
                'explanations' => [
                    ['title' => 'La fonction test', 'explanation' => 'SciPy fournit la fonction de Rosenbrock (rosen), son gradient (rosen_der) et sa hessienne (rosen_hess). Le point de départ (-1,2 ; 1) est le départ classique, de l’autre côté de la vallée.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Descente de gradient à la main', 'explanation' => 'À chaque itération, on retire au point le gradient multiplié par le pas (0,001). Un pas plus grand ferait diverger l’algorithme sur cette fonction très pentue ; un pas plus petit le ralentirait encore.', 'line_start' => 7, 'line_end' => 11],
                    ['title' => 'Trois méthodes de minimize', 'explanation' => 'minimize prend la fonction, le départ et la méthode. jac fournit le gradient exact (sinon SciPy l’estime par différences finies, plus lentement), hess la hessienne pour Newton-CG. Nelder-Mead n’a besoin que de la fonction.', 'line_start' => 13, 'line_end' => 18],
                    ['title' => 'Comparer', 'explanation' => 'Chaque résultat contient x (le point trouvé), fun (la valeur), nit (le nombre d’itérations) et nfev (le nombre d’évaluations de la fonction), qui mesure le coût réel.', 'line_start' => 20, 'line_end' => 21],
                    ['title' => 'Vérifier la condition d’optimalité', 'explanation' => 'Au minimum d’une fonction dérivable, le gradient est nul. Sa norme au point trouvé indique la qualité de la convergence.', 'line_start' => 23, 'line_end' => 24],
                ],
                'parameters' => [
                    ['name' => 'Pas de la descente (0.001)', 'role' => 'Longueur de chaque déplacement dans la direction opposée au gradient.', 'effect_if_increased' => 'Au-delà d’environ 0,0015, l’algorithme diverge sur Rosenbrock.', 'starting_value' => '0.001'],
                    ['name' => 'method', 'role' => 'Algorithme de minimize.', 'effect_if_increased' => '"L-BFGS-B" ajoute des bornes et économise la mémoire en grande dimension.', 'starting_value' => '"BFGS"'],
                    ['name' => 'tol', 'role' => 'Tolérance d’arrêt (non précisée ici).', 'effect_if_increased' => 'Une tolérance plus petite donne une solution plus précise au prix de plus d’itérations.', 'starting_value' => 'Valeur par défaut de chaque méthode'],
                ],
            ],
            [
                'slug' => 'r-optim',
                'language' => 'r',
                'libraries' => ['stats'],
                'target_versions' => ['R 4.4'],
                'executed' => false,
                'code' => <<<'RCODE'
# Fonction de Rosenbrock : minimum global 0 en (1, 1), au fond d'une vallée courbe.
f <- function(p) 100 * (p[2] - p[1]^2)^2 + (1 - p[1])^2
gradient <- function(p) c(-400 * p[1] * (p[2] - p[1]^2) - 2 * (1 - p[1]),
                          200 * (p[2] - p[1]^2))
x0 <- c(-1.2, 1)

# 1. Descente de gradient à pas fixe.
x <- x0
for (i in 1:5000) x <- x - 0.001 * gradient(x)
cat("Gradient :", round(x, 4), " f =", signif(f(x), 3), "\n")

# 2. Quasi-Newton BFGS et Nelder-Mead (méthode par défaut, sans dérivée).
bfgs <- optim(x0, f, gradient, method = "BFGS")
nm <- optim(x0, f)
# 3. Méthode de type Newton : nlm.
newton <- nlm(f, x0)

print(rbind(BFGS = c(bfgs$par, f = bfgs$value, evals = bfgs$counts[1]),
            NelderMead = c(nm$par, f = nm$value, evals = nm$counts[1]),
            Newton = c(newton$estimate, f = newton$minimum, evals = newton$iterations)))
cat("Code de convergence BFGS :", bfgs$convergence, "(0 = convergence)\n")

# Hessienne au minimum : valeurs propres positives, donc c'est bien un minimum.
h <- optimHess(bfgs$par, f, gradient)
print(eigen(h)$values)
RCODE,
                'explanations' => [
                    ['title' => 'Fonction et gradient', 'explanation' => 'La fonction de Rosenbrock et son gradient sont écrits à la main : les deux composantes du gradient sont les dérivées partielles par rapport à p[1] et p[2].', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Descente de gradient', 'explanation' => 'La boucle applique 5000 fois la mise à jour x ← x - pas × gradient. signif garde 3 chiffres significatifs pour afficher une petite valeur lisiblement.', 'line_start' => 7, 'line_end' => 10],
                    ['title' => 'optim et nlm', 'explanation' => 'optim reçoit le départ, la fonction et, pour BFGS, le gradient. Sans method, optim utilise Nelder-Mead. nlm est une méthode de type Newton qui estime elle-même les dérivées.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Comparer et vérifier la convergence', 'explanation' => 'Le tableau rassemble le point trouvé, la valeur et le nombre d’évaluations (counts[1] pour optim, iterations pour nlm). convergence vaut 0 en cas de succès.', 'line_start' => 18, 'line_end' => 21],
                    ['title' => 'Nature du point trouvé', 'explanation' => 'optimHess calcule la hessienne au point trouvé. Si toutes ses valeurs propres sont positives, la fonction est localement convexe : c’est un minimum, pas un point selle.', 'line_start' => 23, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'method', 'role' => 'Algorithme d’optim : "Nelder-Mead", "BFGS", "CG", "L-BFGS-B", "SANN".', 'effect_if_increased' => '"L-BFGS-B" accepte des bornes lower et upper.', 'starting_value' => '"BFGS" si le gradient est connu'],
                    ['name' => 'control = list(maxit = ...)', 'role' => 'Nombre maximal d’itérations (non modifié ici).', 'effect_if_increased' => 'Plus d’itérations évite un arrêt prématuré (convergence = 1).', 'starting_value' => '100 pour BFGS, 500 pour Nelder-Mead'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimisation-sous-contraintes-kkt',
        'title' => 'Optimisation sous contraintes : multiplicateurs de Lagrange et conditions KKT',
        'level' => 'avance',
        'summary' => 'Minimiser une fonction sous des contraintes d’inégalité, puis vérifier au point trouvé les conditions de Karush-Kuhn-Tucker : stationnarité, admissibilité, complémentarité.',
        'principle' => 'Quand le minimum sans contrainte est interdit, la solution se trouve en général sur le bord de la région admissible. Au point optimal, le gradient de la fonction est alors équilibré par les gradients des contraintes actives : ∇f + Σ λᵢ ∇gᵢ = 0, où les λᵢ sont les multiplicateurs de Lagrange. Pour des contraintes d’inégalité gᵢ(x) ≤ 0, les conditions de Karush-Kuhn-Tucker (KKT) précisent le tableau : le point est admissible, chaque multiplicateur est positif ou nul, et la complémentarité impose λᵢ gᵢ(x) = 0 (une contrainte non saturée a un multiplicateur nul, une contrainte saturée peut avoir un multiplicateur positif). Comme le prix fictif en programmation linéaire, λᵢ mesure de combien l’objectif s’améliorerait si l’on relâchait un peu la contrainte. Pour un problème convexe, les conditions KKT suffisent à garantir l’optimum global. L’exemple minimise la distance au point (2, 1) en restant dans la région x + y ≤ 2 et x - y ≤ 3 : la solution est la projection (1,5 ; 0,5).',
        'when_to_use' => [
            'Ajuster des paramètres qui doivent respecter des limites physiques ou économiques (budget, capacité, proportions).',
            'Comprendre la théorie derrière les SVM, la régression régularisée sous forme contrainte ou l’allocation de portefeuille.',
            'Vérifier qu’une solution numérique est vraiment optimale et interpréter l’effet de chaque contrainte.',
        ],
        'when_to_avoid' => [
            'Quand objectif et contraintes sont linéaires : la programmation linéaire est plus rapide et plus fiable.',
            'Quand le problème n’est pas convexe : les conditions KKT sont seulement nécessaires, le point trouvé peut n’être qu’un optimum local.',
            'Quand les seules contraintes sont des bornes simples : L-BFGS-B ou une reparamétrisation (exponentielle pour un paramètre positif) suffisent.',
        ],
        'result_reading' => 'SLSQP doit annoncer un succès (True) et trouver le point (1,5 ; 0,5) avec une valeur de 0,5. Les contraintes, écrites sous la forme g ≤ 0, valent environ 0 pour la première (saturée, donc active) et -2 pour la seconde (non saturée). Le multiplicateur de Lagrange de la première vaut 1, celui de la seconde 0 : c’est la complémentarité. La stationnarité et la complémentarité affichent des vecteurs proches de 0, aux erreurs d’arrondi près. Le calcul à la main confirme : au point (1,5 ; 0,5), le gradient de f vaut (-1, -1), et celui de la contrainte active (1, 1), d’où λ = 1. En R, constrOptim utilise une barrière logarithmique : il s’arrête un tout petit peu à l’intérieur de la région, si bien que g1 vaut presque 0 sans être exactement nul et que les valeurs sont approchées à 1e-3 près. Un multiplicateur négatif signalerait un point qui n’est pas optimal.',
        'report_sentence' => null,
        'common_errors' => [
            'Se tromper de convention de signe : SciPy attend c(x) ≥ 0 pour une contrainte d’inégalité, la théorie KKT est souvent écrite avec g(x) ≤ 0.',
            'Donner à constrOptim un point de départ sur le bord ou hors de la région admissible : il refuse de démarrer, le départ doit être strictement intérieur.',
            'Conclure à l’optimum global sur un problème non convexe parce que les conditions KKT sont vérifiées.',
            'Considérer une contrainte comme active alors qu’elle vaut -0,001 : fixez une tolérance adaptée à la précision du solveur.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'domaine-mathematiques', 'objectif-optimiser', 'etape-entrainer', 'outil-scipy', 'outil-numpy', 'outil-r-base'],
        'variants' => [
            [
                'slug' => 'python-scipy',
                'language' => 'python',
                'libraries' => ['scipy', 'numpy'],
                'target_versions' => ['Python 3.12', 'SciPy 1.14', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from scipy.optimize import minimize

# Minimiser f(x, y) = (x - 2)^2 + (y - 1)^2 sous x + y <= 2 et x - y <= 3.
def f(v):
    return (v[0] - 2) ** 2 + (v[1] - 1) ** 2

def grad_f(v):
    return np.array([2 * (v[0] - 2), 2 * (v[1] - 1)])

# SciPy attend des contraintes d'inégalité sous la forme c(v) >= 0.
contraintes = [
    {"type": "ineq", "fun": lambda v: 2 - v[0] - v[1], "jac": lambda v: np.array([-1.0, -1.0])},
    {"type": "ineq", "fun": lambda v: 3 - v[0] + v[1], "jac": lambda v: np.array([-1.0, 1.0])},
]
res = minimize(f, x0=np.zeros(2), jac=grad_f, constraints=contraintes, method="SLSQP")
print(res.success, res.x.round(4), round(res.fun, 4))

# Vérification des conditions KKT au point trouvé (contraintes écrites g(v) <= 0).
v = res.x
g = np.array([v[0] + v[1] - 2, v[0] - v[1] - 3])
grad_g = np.array([[1.0, 1.0], [1.0, -1.0]])
actives = np.isclose(g, 0, atol=1e-6)
# Stationnarité : grad f + somme(lambda_i * grad g_i) = 0, sur les contraintes actives.
lam_actifs, *_ = np.linalg.lstsq(grad_g[actives].T, -grad_f(v), rcond=None)
lam = np.zeros(2)
lam[actives] = lam_actifs
print("Contraintes g(v) :", g.round(4), "actives :", actives)
print("Multiplicateurs de Lagrange :", lam.round(4))
print("Stationnarité :", (grad_f(v) + grad_g.T @ lam).round(6))
print("Complémentarité lambda * g :", (lam * g).round(6))
PY,
                'explanations' => [
                    ['title' => 'Objectif et gradient', 'explanation' => 'f mesure le carré de la distance au point (2, 1). Son gradient est fourni explicitement : il sert au solveur et, plus bas, à la vérification des conditions KKT.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Déclarer les contraintes et résoudre', 'explanation' => 'Chaque contrainte est un dictionnaire : type "ineq" signifie fun(v) ≥ 0, d’où l’écriture 2 - x - y. jac donne son gradient. SLSQP (programmation quadratique séquentielle) gère contraintes d’égalité et d’inégalité.', 'line_start' => 11, 'line_end' => 17],
                    ['title' => 'Repérer les contraintes actives', 'explanation' => 'On réécrit les contraintes sous la forme g(v) ≤ 0 de la théorie KKT. Une contrainte est active si g vaut 0, à une tolérance près. grad_g contient le gradient de chaque contrainte (une ligne par contrainte).', 'line_start' => 19, 'line_end' => 23],
                    ['title' => 'Calculer les multiplicateurs', 'explanation' => 'La condition de stationnarité est un système linéaire en λ : on le résout par moindres carrés sur les seules contraintes actives. Les contraintes inactives reçoivent un multiplicateur nul, comme l’impose la complémentarité.', 'line_start' => 24, 'line_end' => 27],
                    ['title' => 'Afficher les quatre conditions', 'explanation' => 'Admissibilité (g ≤ 0), positivité des multiplicateurs, stationnarité (vecteur nul) et complémentarité (produits nuls) : si tout est vérifié et que le problème est convexe, le point est l’optimum global.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'type', 'role' => 'Nature de la contrainte : "ineq" (≥ 0) ou "eq" (= 0).', 'effect_if_increased' => 'Une égalité force la solution à rester sur la courbe de la contrainte.', 'starting_value' => '"ineq"'],
                    ['name' => 'atol', 'role' => 'Tolérance pour décider qu’une contrainte est active.', 'effect_if_increased' => 'Trop grande, elle déclare active une contrainte qui ne l’est pas.', 'starting_value' => '1e-6'],
                    ['name' => 'x0', 'role' => 'Point de départ du solveur.', 'effect_if_increased' => 'Sur un problème convexe, le départ ne change pas la solution, seulement le nombre d’itérations.', 'starting_value' => '(0, 0)'],
                ],
            ],
            [
                'slug' => 'r-constroptim',
                'language' => 'r',
                'libraries' => ['stats'],
                'target_versions' => ['R 4.4'],
                'executed' => false,
                'code' => <<<'RCODE'
# Minimiser f(x, y) = (x - 2)^2 + (y - 1)^2 sous x + y <= 2 et x - y <= 3.
f <- function(v) (v[1] - 2)^2 + (v[2] - 1)^2
grad_f <- function(v) c(2 * (v[1] - 2), 2 * (v[2] - 1))

# constrOptim attend ui %*% v - ci >= 0 : -x - y + 2 >= 0 et -x + y + 3 >= 0.
ui <- rbind(c(-1, -1), c(-1, 1))
ci <- c(-2, -3)
res <- constrOptim(theta = c(0, 0), f = f, grad = grad_f, ui = ui, ci = ci)
print(round(res$par, 4))
print(round(res$value, 4))

# Vérification des conditions KKT (contraintes écrites g(v) <= 0).
v <- res$par
g <- c(v[1] + v[2] - 2, v[1] - v[2] - 3)
grad_g <- rbind(c(1, 1), c(1, -1))
actives <- abs(g) < 1e-3
lam <- numeric(2)
lam[actives] <- qr.solve(t(grad_g[actives, , drop = FALSE]), -grad_f(v))
print(round(g, 4))
print(round(lam, 3))                                   # multiplicateurs de Lagrange
print(round(grad_f(v) + t(grad_g) %*% lam, 3))         # stationnarité : proche de 0
RCODE,
                'explanations' => [
                    ['title' => 'Objectif et gradient', 'explanation' => 'Même problème qu’en Python : le carré de la distance au point (2, 1) et son gradient.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Contraintes et résolution', 'explanation' => 'constrOptim exige des contraintes linéaires écrites ui %*% v - ci ≥ 0 : chaque ligne de ui contient les coefficients d’une contrainte. Il ajoute une barrière logarithmique qui empêche de sortir de la région ; le départ (0, 0) doit donc être strictement à l’intérieur. Avec grad, la minimisation interne utilise BFGS.', 'line_start' => 5, 'line_end' => 10],
                    ['title' => 'Contraintes actives', 'explanation' => 'Les contraintes sont réécrites sous la forme g ≤ 0. Comme la barrière tient la solution légèrement à l’intérieur, la tolérance pour déclarer une contrainte active est plus large qu’en Python.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Multiplicateurs et stationnarité', 'explanation' => 'qr.solve résout le système de stationnarité sur les contraintes actives (drop = FALSE garde une matrice même avec une seule ligne). On affiche les contraintes, les multiplicateurs et le résidu de stationnarité, qui doit être proche de 0.', 'line_start' => 17, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'theta', 'role' => 'Point de départ, strictement admissible.', 'effect_if_increased' => 'Un départ sur le bord provoque l’erreur « initial value is not in the interior of the feasible region ».', 'starting_value' => 'c(0, 0)'],
                    ['name' => 'mu', 'role' => 'Poids de la barrière logarithmique (non modifié ici).', 'effect_if_increased' => 'Une valeur plus petite rapproche la solution du bord, avec plus d’itérations.', 'starting_value' => '1e-4'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimisation-convexe',
        'title' => 'Optimisation convexe : ensembles et fonctions convexes avec CVXPY et CVXR',
        'level' => 'avance',
        'summary' => 'Reconnaître un problème convexe, l’écrire avec CVXPY ou CVXR (règles DCP) et le résoudre sur un exemple de portefeuille de variance minimale.',
        'principle' => 'Un ensemble est convexe si le segment qui relie deux de ses points reste entièrement dedans (un disque, un polygone, pas un croissant). Une fonction est convexe si sa courbe est « en forme de bol » : la corde entre deux points est toujours au-dessus de la courbe. Minimiser une fonction convexe sur un ensemble convexe a une propriété précieuse : tout minimum local est global, et les solveurs savent le trouver de façon fiable, même avec des milliers de variables. Les moindres carrés, le lasso, la régression logistique, les SVM et la variance d’un portefeuille sont des problèmes convexes. CVXPY (Python) et CVXR (R) permettent d’écrire ces problèmes presque comme sur papier. Ils appliquent les règles DCP (Disciplined Convex Programming, programmation convexe disciplinée) : en combinant des fonctions dont la convexité est connue selon des règles sûres, ils prouvent que le problème est convexe avant de l’envoyer au solveur, et refusent sinon. L’exemple cherche les poids de quatre actifs qui minimisent la variance du portefeuille, avec un budget de 1, sans vente à découvert et un rendement minimal.',
        'when_to_use' => [
            'Votre problème combine une perte convexe (carrés, valeur absolue, log-vraisemblance) et des contraintes linéaires ou convexes.',
            'Vous voulez prototyper vite un modèle sur mesure (régression contrainte, allocation, pénalité particulière) sans écrire d’algorithme.',
            'Vous avez besoin d’une garantie d’optimum global et des variables duales des contraintes.',
        ],
        'when_to_avoid' => [
            'Quand le problème n’est pas convexe (variables entières, produit de deux variables, maximisation d’une fonction convexe) : CVXPY le refuse, il faut d’autres méthodes.',
            'Pour une méthode standard déjà disponible (lasso de glmnet ou scikit-learn) : la bibliothèque spécialisée est plus rapide.',
            'Pour des données massives : un solveur générique est plus lent qu’un algorithme dédié comme la descente de gradient stochastique.',
        ],
        'result_reading' => 'La première ligne doit indiquer que le problème est DCP (True) : CVXPY a prouvé sa convexité. Le statut doit être optimal. Les quatre poids sont positifs et leur somme vaut 1 ; l’actif le moins volatil (le quatrième, écart-type simulé de 1 %) reçoit en général le poids le plus fort, mais la contrainte de rendement oblige à garder une part des actifs plus rentables. Comme les rendements sont simulés, les poids exacts dépendent du tirage ; seul l’ordre de grandeur compte. L’écart-type mensuel du portefeuille est plus petit que celui de chaque actif risqué. La variable duale de la contrainte de rendement est positive si cette contrainte est saturée : elle indique de combien la variance augmenterait si l’on exigeait un peu plus de rendement. Enfin, maximiser le risque n’est pas DCP (False). R et Python ne tirent pas les mêmes nombres aléatoires : les poids diffèrent entre les deux langages, pas la logique.',
        'report_sentence' => null,
        'common_errors' => [
            'Écrire une expression convexe d’une façon que DCP ne reconnaît pas, par exemple x.T @ Sigma @ x au lieu de quad_form(x, Sigma) : le problème est refusé alors qu’il est convexe.',
            'Utiliser une matrice de covariance qui n’est pas semi-définie positive (données manquantes traitées paire par paire) : quad_form échoue.',
            'Lire w.value sans vérifier le statut : en cas de problème infaisable, la valeur est None.',
            'Fixer une contrainte de rendement que aucun portefeuille ne peut atteindre : le statut devient infeasible.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'domaine-mathematiques', 'objectif-optimiser', 'etape-entrainer', 'outil-cvxpy', 'outil-numpy', 'outil-cvxr'],
        'variants' => [
            [
                'slug' => 'python-cvxpy',
                'language' => 'python',
                'libraries' => ['cvxpy', 'numpy'],
                'target_versions' => ['Python 3.12', 'CVXPY 1.5', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import cvxpy as cp
import numpy as np

# Rendements mensuels simulés de 4 actifs (60 mois), graine fixe.
rng = np.random.default_rng(42)
rendements = rng.normal(loc=[0.010, 0.008, 0.012, 0.005], scale=[0.05, 0.03, 0.07, 0.01], size=(60, 4))
mu = rendements.mean(axis=0)
sigma = np.cov(rendements, rowvar=False)          # matrice de covariance, semi-définie positive

# Variables : poids de chaque actif dans le portefeuille.
w = cp.Variable(4)
risque = cp.quad_form(w, sigma)                    # variance du portefeuille : fonction convexe
contraintes = [cp.sum(w) == 1, w >= 0, mu @ w >= mu.mean()]
probleme = cp.Problem(cp.Minimize(risque), contraintes)

print("Problème DCP (convexité prouvée) :", probleme.is_dcp())
probleme.solve()
print("Statut :", probleme.status)
print("Poids :", w.value.round(3))
print("Écart-type mensuel :", round(float(np.sqrt(risque.value)), 4))
print("Variable duale du rendement minimal :", round(float(contraintes[2].dual_value), 4))

# Une fonction non convexe à minimiser est refusée : maximiser une variance n'est pas DCP.
mauvais = cp.Problem(cp.Maximize(risque), contraintes)
print("Maximiser le risque est-il DCP ?", mauvais.is_dcp())
PY,
                'explanations' => [
                    ['title' => 'Simuler les données', 'explanation' => 'On tire 60 mois de rendements pour 4 actifs, chacun avec sa moyenne et sa volatilité. mu contient les rendements moyens, sigma la matrice de covariance, qui est toujours semi-définie positive quand elle est estimée sur des données complètes.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Écrire le problème', 'explanation' => 'cp.Variable(4) crée le vecteur des poids. quad_form(w, sigma) est la variance wᵀΣw, que CVXPY sait convexe. Les contraintes s’écrivent comme des inégalités Python : budget total de 1, poids positifs (pas de vente à découvert), rendement au moins égal à la moyenne des actifs, ce qui garantit qu’une solution existe (le portefeuille équipondéré l’atteint).', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Vérifier la convexité et résoudre', 'explanation' => 'is_dcp() applique les règles DCP. solve() choisit un solveur adapté (ici un solveur de programmation quadratique comme OSQP ou Clarabel). Après résolution, w.value contient les poids, risque.value la variance, et chaque contrainte porte sa variable duale dans dual_value.', 'line_start' => 16, 'line_end' => 21],
                    ['title' => 'Un problème refusé', 'explanation' => 'Maximiser une fonction convexe n’est pas un problème convexe : is_dcp() renvoie False et solve() lèverait une erreur DCPError. C’est la garantie offerte par CVXPY : il ne résout que ce qu’il sait résoudre exactement.', 'line_start' => 23, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'Rendement minimal', 'role' => 'Seuil de rendement que le portefeuille doit atteindre.', 'effect_if_increased' => 'Un seuil plus élevé augmente la variance minimale, jusqu’à rendre le problème infaisable.', 'starting_value' => 'mu.mean()'],
                    ['name' => 'w >= 0', 'role' => 'Interdit les poids négatifs (vente à découvert).', 'effect_if_increased' => 'Retirer cette contrainte agrandit la région admissible et peut baisser encore la variance.', 'starting_value' => 'Présente'],
                    ['name' => 'solver', 'role' => 'Solveur passé à solve (non précisé ici).', 'effect_if_increased' => 'cp.CLARABEL ou cp.SCS pour d’autres types de problèmes convexes (coniques).', 'starting_value' => 'Choix automatique'],
                ],
            ],
            [
                'slug' => 'r-cvxr',
                'language' => 'r',
                'libraries' => ['CVXR'],
                'target_versions' => ['R 4.4', 'CVXR 1.0'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(CVXR))

# Rendements mensuels simulés de 4 actifs (60 mois), graine fixe.
set.seed(42)
moyennes <- c(0.010, 0.008, 0.012, 0.005)
ecarts <- c(0.05, 0.03, 0.07, 0.01)
rendements <- sapply(1:4, function(j) rnorm(60, moyennes[j], ecarts[j]))
mu <- colMeans(rendements)
sigma <- cov(rendements)

w <- Variable(4)
risque <- quad_form(w, sigma)                      # variance du portefeuille : convexe
contraintes <- list(sum(w) == 1, w >= 0, t(mu) %*% w >= mean(mu))
probleme <- Problem(Minimize(risque), contraintes)
cat("Problème DCP :", is_dcp(probleme), "\n")

res <- solve(probleme)
cat("Statut :", res$status, "\n")
print(round(res$getValue(w), 3))
cat("Écart-type mensuel :", round(sqrt(res$value), 4), "\n")
cat("Variable duale du rendement minimal :", round(res$getDualValue(contraintes[[3]]), 4), "\n")

cat("Maximiser le risque est-il DCP ?", is_dcp(Problem(Maximize(risque), contraintes)), "\n")
RCODE,
                'explanations' => [
                    ['title' => 'Simuler les données', 'explanation' => 'sapply tire une colonne de 60 rendements par actif. colMeans et cov donnent le vecteur des rendements moyens et la matrice de covariance.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Écrire le problème', 'explanation' => 'Variable(4) crée les poids, quad_form la variance. Les contraintes forment une liste : budget de 1, poids positifs, rendement minimal (t(mu) %*% w est le produit scalaire). is_dcp vérifie la convexité.', 'line_start' => 11, 'line_end' => 15],
                    ['title' => 'Résoudre et lire', 'explanation' => 'solve renvoie une liste : status, value (la variance minimale), et les fonctions getValue et getDualValue pour lire une variable ou la variable duale d’une contrainte.', 'line_start' => 17, 'line_end' => 21],
                    ['title' => 'Un problème refusé', 'explanation' => 'Maximiser une variance n’est pas convexe : is_dcp renvoie FALSE.', 'line_start' => 23, 'line_end' => 23],
                ],
                'parameters' => [
                    ['name' => 'Rendement minimal', 'role' => 'Seuil de rendement à atteindre.', 'effect_if_increased' => 'Un seuil plus haut augmente le risque minimal.', 'starting_value' => 'mean(mu)'],
                    ['name' => 'solver', 'role' => 'Solveur utilisé par solve (non précisé ici).', 'effect_if_increased' => 'solver = "SCS" ou "ECOS" selon les solveurs installés.', 'starting_value' => 'Choix automatique'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'descente-gradient-variantes',
        'title' => 'Descente de gradient et ses variantes : pas fixe, stochastique, mini-lot, momentum, Adam',
        'level' => 'intermediaire',
        'summary' => 'Coder avec NumPy cinq variantes de la descente de gradient sur une régression linéaire simulée et comparer leur précision et leur nombre de mises à jour.',
        'principle' => 'La descente de gradient à pas fixe calcule le gradient de la perte sur toutes les données, puis fait un pas dans la direction opposée. Sur de grands jeux de données, chaque pas coûte cher. La descente de gradient stochastique (SGD, Stochastic Gradient Descent) estime le gradient sur une seule observation tirée au hasard : les pas sont très bon marché mais bruités. Le mini-lot (mini-batch) est le compromis utilisé en pratique : un gradient calculé sur 32 à 256 observations. Le momentum ajoute une mémoire : la direction suivie est une moyenne des gradients récents, ce qui accélère dans les directions constantes et amortit les zigzags. Adam (Adaptive Moment Estimation) combine momentum et pas adaptatif : chaque paramètre reçoit un pas divisé par la racine de la moyenne de ses gradients au carré, avec une correction de biais au début. Une époque (epoch) correspond à un passage complet sur les données. Ces variantes sont les optimiseurs des réseaux de neurones.',
        'when_to_use' => [
            'Entraîner un modèle sur beaucoup de données, où un gradient complet à chaque pas serait trop coûteux.',
            'Comprendre les réglages d’un optimiseur de deep learning (taux d’apprentissage, taille de lot, momentum, Adam).',
            'Mettre à jour un modèle au fil de l’eau, observation par observation (apprentissage en ligne).',
        ],
        'when_to_avoid' => [
            'Pour un petit problème convexe : une solution exacte ou BFGS converge plus vite et plus précisément.',
            'Sans standardiser les variables : le pas qui convient à l’une est mauvais pour l’autre (Adam y est moins sensible).',
            'Quand vous avez besoin d’une solution très précise : le bruit des versions stochastiques empêche de se poser exactement au minimum sans réduire le pas.',
        ],
        'result_reading' => 'Le programme affiche une ligne par méthode : le nom, le pas, les coefficients estimés, l’erreur quadratique moyenne (MSE) sur toutes les données et le nombre de mises à jour. Les vrais coefficients sont (3, 2, -1) et le bruit a un écart-type de 0,5 : la meilleure MSE possible est donc proche de 0,25. Le pas fixe ne fait que 20 mises à jour (une par époque) mais doit déjà s’approcher de la solution. La version stochastique en fait 20 000 et tourne autour du minimum avec un peu de bruit ; le mini-lot (32 observations, 640 mises à jour) obtient une précision comparable pour un coût bien moindre. Momentum et Adam doivent atteindre une MSE proche de 0,25. Comme les données et les tirages sont simulés, les derniers chiffres peuvent varier ; ce qui compte est la comparaison. Une MSE très grande ou nan signale un pas trop grand.',
        'report_sentence' => null,
        'common_errors' => [
            'Garder le même pas en passant du gradient complet au stochastique : les mises à jour, beaucoup plus nombreuses et bruitées, peuvent diverger.',
            'Ne pas mélanger les données à chaque époque : les mini-lots suivent toujours le même ordre, ce qui biaise la descente si les données sont triées.',
            'Oublier la correction de biais d’Adam : les premiers pas sont alors beaucoup trop petits.',
            'Juger la convergence sur la perte d’un seul mini-lot : elle est bruitée, suivez la perte sur l’ensemble ou sur un jeu de validation.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'domaine-machine-learning', 'objectif-optimiser', 'etape-entrainer', 'outil-numpy'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Données simulées : y = 3 + 2 x1 - 1 x2 + bruit (1000 observations).
rng = np.random.default_rng(42)
X = np.c_[np.ones(1000), rng.normal(size=(1000, 2))]
y = X @ np.array([3.0, 2.0, -1.0]) + rng.normal(scale=0.5, size=1000)

def gradient(w, Xb, yb):
    return 2 / len(yb) * Xb.T @ (Xb @ w - yb)          # gradient de l'erreur quadratique moyenne

def entrainer(methode, pas, epoques=20, taille_lot=32, beta=0.9, b2=0.999, eps=1e-8):
    w, v, s, t = np.zeros(3), np.zeros(3), np.zeros(3), 0
    for _ in range(epoques):
        ordre = rng.permutation(1000)                   # nouveau mélange à chaque époque
        lot = {"pas_fixe": 1000, "stochastique": 1}.get(methode, taille_lot)
        for debut in range(0, 1000, lot):
            idx = ordre[debut:debut + lot]
            g = gradient(w, X[idx], y[idx])
            t += 1
            if methode == "momentum":
                v = beta * v + g                        # mémoire des gradients passés
                w = w - pas * v
            elif methode == "adam":
                v = beta * v + (1 - beta) * g           # moyenne des gradients
                s = b2 * s + (1 - b2) * g ** 2          # moyenne des carrés des gradients
                v_hat, s_hat = v / (1 - beta ** t), s / (1 - b2 ** t)
                w = w - pas * v_hat / (np.sqrt(s_hat) + eps)
            else:
                w = w - pas * g
    return w, np.mean((X @ w - y) ** 2), t

for methode, pas in [("pas_fixe", 0.1), ("stochastique", 0.01), ("mini_lot", 0.05),
                     ("momentum", 0.01), ("adam", 0.05)]:
    w, mse, nb = entrainer(methode, pas)
    print(f"{methode:13s} pas={pas:<5} w={w.round(3)}  MSE={mse:.4f}  mises à jour={nb}")
PY,
                'explanations' => [
                    ['title' => 'Simuler les données', 'explanation' => 'La matrice X contient une colonne de 1 (pour la constante) et deux variables normales. y est construit avec des coefficients connus (3, 2, -1) et un bruit d’écart-type 0,5, ce qui permet de juger les estimations.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Le gradient', 'explanation' => 'Pour l’erreur quadratique moyenne, le gradient vaut 2/n Xᵀ(Xw - y). La fonction le calcule sur le lot d’observations qu’on lui donne : toutes, une seule ou un mini-lot.', 'line_start' => 8, 'line_end' => 9],
                    ['title' => 'Boucles sur les époques et les lots', 'explanation' => 'À chaque époque, les indices sont mélangés. La taille du lot dépend de la méthode : 1000 (toutes les données) pour le pas fixe, 1 pour la version stochastique, 32 sinon. Chaque lot donne un gradient et une mise à jour ; t compte les mises à jour.', 'line_start' => 11, 'line_end' => 19],
                    ['title' => 'Les règles de mise à jour', 'explanation' => 'Momentum accumule les gradients dans v (beta = 0,9 garde 90 % de la direction précédente). Adam tient deux moyennes, des gradients (v) et de leurs carrés (s), les corrige du biais dû à leur départ à zéro, puis divise le pas par la racine de s : chaque paramètre a son propre pas. Les autres méthodes appliquent la règle simple w ← w - pas × g. La fonction renvoie les coefficients, la MSE et le nombre de mises à jour.', 'line_start' => 20, 'line_end' => 30],
                    ['title' => 'Comparer les méthodes', 'explanation' => 'Chaque méthode reçoit un pas adapté : plus petit pour les versions bruitées. Le format :<5 aligne les pas à gauche sur 5 caractères.', 'line_start' => 32, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'pas', 'role' => 'Taux d’apprentissage (learning rate) : longueur de chaque pas.', 'effect_if_increased' => 'Trop grand, la perte explose ; trop petit, la convergence est lente.', 'starting_value' => '0.1 en gradient complet, 0.01 en stochastique, 0.001 à 0.05 pour Adam'],
                    ['name' => 'taille_lot', 'role' => 'Nombre d’observations par mini-lot.', 'effect_if_increased' => 'Un lot plus grand donne un gradient moins bruité mais moins de mises à jour par époque.', 'starting_value' => '32'],
                    ['name' => 'beta', 'role' => 'Mémoire du momentum (et premier moment d’Adam).', 'effect_if_increased' => 'Plus proche de 1, la direction change plus lentement.', 'starting_value' => '0.9'],
                    ['name' => 'b2', 'role' => 'Mémoire de la moyenne des carrés des gradients dans Adam.', 'effect_if_increased' => 'Plus proche de 1, le pas adaptatif varie plus lentement.', 'starting_value' => '0.999'],
                    ['name' => 'epoques', 'role' => 'Nombre de passages complets sur les données.', 'effect_if_increased' => 'Plus d’époques rapprochent du minimum, au prix du temps de calcul.', 'starting_value' => '20'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'metaheuristiques',
        'title' => 'Métaheuristiques : recuit simulé, algorithmes génétiques, essaims particulaires',
        'level' => 'avance',
        'summary' => 'Chercher le minimum global d’une fonction à nombreux minimums locaux (Rastrigin) avec un recuit simulé, un essaim particulaire et un algorithme génétique (DEAP, GA).',
        'principle' => 'Quand une fonction a de nombreux minimums locaux, ou n’est pas dérivable, les méthodes de gradient restent coincées dans le premier creux venu. Les métaheuristiques explorent l’espace de façon plus large, en s’inspirant de phénomènes naturels, sans garantie d’optimalité mais avec de bonnes chances d’approcher l’optimum global. Le recuit simulé imite le refroidissement d’un métal : il propose un voisin au hasard et l’accepte s’il est meilleur, mais aussi parfois s’il est moins bon, avec une probabilité exp(-écart / T) qui diminue à mesure que la température T baisse ; il peut ainsi sortir d’un creux au début. Un algorithme génétique fait évoluer une population de solutions : sélection des meilleures (tournoi), croisement de deux parents, mutation aléatoire, génération après génération. L’optimisation par essaim particulaire (PSO, Particle Swarm Optimization) déplace des particules dont la vitesse combine leur inertie, l’attraction vers leur meilleur point personnel et vers le meilleur point de l’essaim. La fonction de Rastrigin, en forme de boîte à œufs, a son minimum global 0 en (0, 0).',
        'when_to_use' => [
            'La fonction à optimiser a beaucoup d’optimums locaux, des discontinuités, ou n’est connue que par simulation (boîte noire).',
            'Le problème est combinatoire et trop grand pour un solveur exact : tournées, emplois du temps, sélection de variables.',
            'Vous cherchez rapidement une bonne solution, sans exiger la preuve qu’elle est optimale.',
        ],
        'when_to_avoid' => [
            'Quand le problème est convexe ou linéaire : un solveur exact est plus rapide et garantit l’optimum.',
            'Quand la fonction est dérivable et lisse avec un seul minimum : BFGS converge en bien moins d’évaluations.',
            'Quand chaque évaluation est très coûteuse (une heure de simulation) : les milliers d’évaluations nécessaires deviennent prohibitifs ; voyez plutôt l’optimisation bayésienne.',
        ],
        'result_reading' => 'Chaque méthode affiche le meilleur point trouvé et sa valeur. Un bon résultat est un point proche de (0, 0) avec une valeur proche de 0. Les minimums locaux de Rastrigin sont proches des points à coordonnées entières, avec des valeurs proches de 1, 2, 4… : une valeur d’environ 0,99 signifie que la méthode s’est arrêtée dans le creux voisin, par exemple vers (1, 0). L’essaim particulaire et l’algorithme génétique, qui explorent avec une population, trouvent en général le minimum global sur cette fonction en deux dimensions ; le recuit simulé y arrive souvent mais pas toujours, selon la graine. Avec DEAP, la ligne journal.select("min")[::10] montre la meilleure valeur toutes les 10 générations : elle doit décroître puis se stabiliser. En R, summary(res_ga) affiche les réglages, la meilleure fitness (l’opposé de la valeur minimisée) et la solution ; le recuit simulé d’optim (SANN) est en général moins précis. Relancez avec une autre graine pour juger de la stabilité.',
        'report_sentence' => null,
        'common_errors' => [
            'Juger une métaheuristique sur une seule exécution : le résultat dépend du hasard, comparez plusieurs graines.',
            'Refroidir trop vite dans le recuit simulé : l’algorithme se fige dans le premier minimum local rencontré.',
            'Utiliser une population trop petite ou un taux de mutation trop faible : la population devient uniforme et cesse d’explorer (convergence prématurée).',
            'Oublier que GA en R maximise la fitness : pour minimiser, il faut donner l’opposé de la fonction.',
            'Ne pas borner l’espace de recherche : les particules ou les mutations s’éloignent vers des valeurs absurdes.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'domaine-algorithmique', 'objectif-optimiser', 'etape-entrainer', 'outil-numpy', 'outil-deap', 'outil-ga'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Fonction de Rastrigin : nombreux minimums locaux, minimum global 0 en (0, 0).
def rastrigin(p):
    return 20 + np.sum(p ** 2 - 10 * np.cos(2 * np.pi * p), axis=-1)

rng = np.random.default_rng(42)

# 1. Recuit simulé : accepte parfois une solution moins bonne, d'autant moins que T baisse.
x = rng.uniform(-5, 5, 2)
fx, T = rastrigin(x), 10.0
meilleur, f_meilleur = x.copy(), fx
for _ in range(5000):
    candidat = np.clip(x + rng.normal(scale=0.5, size=2), -5, 5)
    fc = rastrigin(candidat)
    if fc < fx or rng.random() < np.exp(-(fc - fx) / T):
        x, fx = candidat, fc
        if fx < f_meilleur:
            meilleur, f_meilleur = x.copy(), fx
    T *= 0.999                                          # refroidissement géométrique
print("Recuit simulé :", meilleur.round(3), round(f_meilleur, 4))

# 2. Essaim particulaire : 30 particules attirées par leur record et par celui de l'essaim.
pos = rng.uniform(-5, 5, (30, 2))
vit = np.zeros((30, 2))
rec_pos, rec_val = pos.copy(), rastrigin(pos)
for _ in range(200):
    g = rec_pos[np.argmin(rec_val)]                     # meilleure position de l'essaim
    r1, r2 = rng.random((30, 1)), rng.random((30, 1))
    vit = 0.7 * vit + 1.5 * r1 * (rec_pos - pos) + 1.5 * r2 * (g - pos)
    pos = np.clip(pos + vit, -5, 5)
    val = rastrigin(pos)
    mieux = val < rec_val
    rec_pos[mieux], rec_val[mieux] = pos[mieux], val[mieux]
print("Essaim particulaire :", rec_pos[np.argmin(rec_val)].round(3), round(rec_val.min(), 4))
PY,
                'explanations' => [
                    ['title' => 'La fonction test', 'explanation' => 'rastrigin accepte un point (vecteur de 2 valeurs) ou un tableau de points (une ligne par point) grâce à axis=-1, ce qui permet d’évaluer tout l’essaim d’un coup. Le générateur aléatoire a une graine fixe.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Initialiser le recuit', 'explanation' => 'On part d’un point au hasard dans le carré [-5, 5]², avec une température initiale de 10. On garde à part le meilleur point jamais visité, car le point courant peut se dégrader.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'La boucle du recuit simulé', 'explanation' => 'À chaque tour, un voisin est tiré autour du point courant (bruit normal d’écart-type 0,5, ramené dans le carré par clip). Il est accepté s’il est meilleur, ou avec la probabilité exp(-écart / T) sinon. La température est multipliée par 0,999 à chaque tour : les dégradations sont de moins en moins acceptées.', 'line_start' => 13, 'line_end' => 21],
                    ['title' => 'Initialiser l’essaim', 'explanation' => '30 particules sont placées au hasard, avec une vitesse nulle. Chacune retient sa meilleure position personnelle (rec_pos) et la valeur correspondante (rec_val).', 'line_start' => 23, 'line_end' => 26],
                    ['title' => 'Déplacer l’essaim', 'explanation' => 'La nouvelle vitesse combine l’inertie (0,7 × vitesse actuelle), l’attraction vers le record personnel et l’attraction vers le record de l’essaim, pondérées par des nombres aléatoires r1 et r2. Après le déplacement, les records sont mis à jour pour les particules qui ont trouvé mieux (masque booléen mieux).', 'line_start' => 27, 'line_end' => 35],
                ],
                'parameters' => [
                    ['name' => 'T initiale et 0.999', 'role' => 'Température de départ et vitesse de refroidissement du recuit.', 'effect_if_increased' => 'Une température plus haute ou un refroidissement plus lent explore davantage, au prix de plus d’itérations.', 'starting_value' => '10 et 0.999'],
                    ['name' => 'scale=0.5', 'role' => 'Taille des sauts du recuit.', 'effect_if_increased' => 'Des sauts plus grands permettent de changer de creux mais rendent l’affinage final moins précis.', 'starting_value' => '0.5'],
                    ['name' => 'Inertie 0.7', 'role' => 'Part de la vitesse précédente conservée par chaque particule.', 'effect_if_increased' => 'Plus proche de 1, l’essaim explore plus mais se stabilise moins.', 'starting_value' => '0.7'],
                    ['name' => 'Coefficients 1.5', 'role' => 'Force d’attraction vers le record personnel et vers celui de l’essaim.', 'effect_if_increased' => 'Une attraction sociale forte accélère la convergence mais risque de piéger tout l’essaim dans un minimum local.', 'starting_value' => '1.5 et 1.5'],
                ],
            ],
            [
                'slug' => 'python-deap',
                'language' => 'python',
                'libraries' => ['deap', 'numpy'],
                'target_versions' => ['Python 3.12', 'DEAP 1.4', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import random

import numpy as np
from deap import algorithms, base, creator, tools

def rastrigin(ind):
    p = np.array(ind)
    return (20 + np.sum(p ** 2 - 10 * np.cos(2 * np.pi * p)),)    # DEAP attend un tuple

random.seed(42)
creator.create("FitnessMin", base.Fitness, weights=(-1.0,))       # -1 : on minimise
creator.create("Individu", list, fitness=creator.FitnessMin)

boite = base.Toolbox()
boite.register("gene", random.uniform, -5, 5)
boite.register("individu", tools.initRepeat, creator.Individu, boite.gene, n=2)
boite.register("population", tools.initRepeat, list, boite.individu)
boite.register("evaluate", rastrigin)
boite.register("mate", tools.cxBlend, alpha=0.5)                   # croisement
boite.register("mutate", tools.mutGaussian, mu=0, sigma=0.3, indpb=0.5)
boite.register("select", tools.selTournament, tournsize=3)

population = boite.population(n=100)
temple = tools.HallOfFame(1)                                        # garde le meilleur individu
stats = tools.Statistics(lambda ind: ind.fitness.values[0])
stats.register("min", np.min)
stats.register("moyenne", np.mean)
population, journal = algorithms.eaSimple(population, boite, cxpb=0.7, mutpb=0.2, ngen=50,
                                          stats=stats, halloffame=temple, verbose=False)
print(journal.select("min")[::10])
print("Meilleur individu :", np.round(temple[0], 3), "valeur :", round(temple[0].fitness.values[0], 4))
PY,
                'explanations' => [
                    ['title' => 'La fonction d’évaluation', 'explanation' => 'Un individu DEAP est une liste de gènes, ici deux coordonnées. La fonction d’évaluation renvoie toujours un tuple (d’où la virgule finale), car DEAP gère aussi l’optimisation à plusieurs objectifs.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Créer les types', 'explanation' => 'creator.create fabrique de nouvelles classes : FitnessMin, dont le poids -1 indique une minimisation, et Individu, une liste qui porte une fitness. DEAP utilise le module random, d’où random.seed pour la reproductibilité.', 'line_start' => 10, 'line_end' => 12],
                    ['title' => 'La boîte à outils', 'explanation' => 'La Toolbox enregistre les opérations sous des noms fixes : gene tire une valeur entre -5 et 5, individu en assemble 2, population répète individu. evaluate, mate (croisement par mélange cxBlend), mutate (bruit gaussien sur chaque gène avec probabilité 0,5) et select (tournoi de 3) sont les opérateurs génétiques.', 'line_start' => 14, 'line_end' => 21],
                    ['title' => 'Population et suivi', 'explanation' => 'On crée 100 individus. HallOfFame conserve le meilleur individu rencontré, même s’il disparaît de la population. Statistics calcule à chaque génération le minimum et la moyenne des fitness.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Faire évoluer et lire le résultat', 'explanation' => 'eaSimple répète 50 fois : sélection, croisement avec probabilité 0,7, mutation avec probabilité 0,2, évaluation. Le journal (logbook) garde les statistiques de chaque génération ; on en affiche une sur dix, puis le meilleur individu.', 'line_start' => 28, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'n (taille de population)', 'role' => 'Nombre d’individus par génération.', 'effect_if_increased' => 'Une population plus grande explore mieux mais coûte plus d’évaluations.', 'starting_value' => '100'],
                    ['name' => 'cxpb, mutpb', 'role' => 'Probabilités de croisement et de mutation.', 'effect_if_increased' => 'Plus de mutation maintient la diversité ; trop, et la recherche devient aléatoire.', 'starting_value' => '0.7 et 0.2'],
                    ['name' => 'tournsize', 'role' => 'Nombre d’individus mis en compétition dans chaque tournoi.', 'effect_if_increased' => 'Un tournoi plus grand favorise davantage les meilleurs (pression de sélection plus forte).', 'starting_value' => '3'],
                    ['name' => 'ngen', 'role' => 'Nombre de générations.', 'effect_if_increased' => 'Plus de générations affinent la solution jusqu’à stabilisation.', 'starting_value' => '50'],
                ],
            ],
            [
                'slug' => 'r-ga',
                'language' => 'r',
                'libraries' => ['GA', 'stats'],
                'target_versions' => ['R 4.4', 'GA 3.2'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(GA))

# Fonction de Rastrigin : nombreux minimums locaux, minimum global 0 en (0, 0).
rastrigin <- function(x) 20 + sum(x^2 - 10 * cos(2 * pi * x))

# GA maximise la fitness : on lui donne l'opposé de la fonction à minimiser.
res_ga <- ga(type = "real-valued", fitness = function(x) -rastrigin(x),
             lower = c(-5, -5), upper = c(5, 5),
             popSize = 100, maxiter = 100, run = 30,
             pcrossover = 0.8, pmutation = 0.1, elitism = 5,
             seed = 42, monitor = FALSE)
print(summary(res_ga))
print(round(res_ga@solution, 3))
print(round(-res_ga@fitnessValue, 4))

# Recuit simulé avec optim (méthode SANN), pour comparer.
set.seed(42)
res_sa <- optim(c(3, -3), rastrigin, method = "SANN",
                control = list(maxit = 20000, temp = 10, tmax = 10))
print(round(res_sa$par, 3))
print(round(res_sa$value, 4))
RCODE,
                'explanations' => [
                    ['title' => 'La fonction à minimiser', 'explanation' => 'rastrigin reçoit un vecteur de deux coordonnées et renvoie un nombre. pi est une constante de R.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Lancer l’algorithme génétique', 'explanation' => 'type = "real-valued" indique des gènes réels. La fitness est l’opposé de Rastrigin, car ga maximise. lower et upper bornent la recherche. popSize, maxiter et run (arrêt après 30 générations sans progrès) règlent la durée ; pcrossover, pmutation et elitism (les 5 meilleurs passent tels quels à la génération suivante) règlent l’évolution. seed fixe le hasard, monitor = FALSE coupe l’affichage génération par génération.', 'line_start' => 6, 'line_end' => 11],
                    ['title' => 'Lire le résultat', 'explanation' => 'summary résume les réglages et le meilleur individu. ga renvoie un objet S4 : on lit ses éléments avec @, solution pour le point, fitnessValue pour la meilleure fitness, dont on reprend l’opposé.', 'line_start' => 12, 'line_end' => 14],
                    ['title' => 'Comparer avec le recuit simulé', 'explanation' => 'optim avec method = "SANN" applique un recuit simulé : maxit est le nombre total d’évaluations, temp la température initiale, tmax le nombre d’essais par palier de température. Le départ (3, -3) est volontairement loin de l’optimum.', 'line_start' => 16, 'line_end' => 21],
                ],
                'parameters' => [
                    ['name' => 'popSize', 'role' => 'Taille de la population.', 'effect_if_increased' => 'Plus d’individus explorent mieux, pour plus de calculs.', 'starting_value' => '100'],
                    ['name' => 'pmutation', 'role' => 'Probabilité de mutation de chaque individu.', 'effect_if_increased' => 'Plus de mutation garde de la diversité mais ralentit l’affinage.', 'starting_value' => '0.1'],
                    ['name' => 'elitism', 'role' => 'Nombre de meilleurs individus copiés sans changement.', 'effect_if_increased' => 'Plus d’élitisme accélère la convergence mais réduit la diversité.', 'starting_value' => '5'],
                    ['name' => 'temp (SANN)', 'role' => 'Température initiale du recuit simulé d’optim.', 'effect_if_increased' => 'Une température plus haute accepte plus de dégradations au début.', 'starting_value' => '10'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'problemes-optimisation-classiques',
        'title' => 'Problèmes classiques : sac à dos, affectation, transport, voyageur de commerce',
        'level' => 'avance',
        'summary' => 'Modéliser et résoudre quatre problèmes de référence : sac à dos et affectation (variables binaires), transport (flux continus), voyageur de commerce (OR-Tools).',
        'principle' => 'Beaucoup de problèmes concrets sont des variantes de quelques problèmes classiques, dont il suffit de reconnaître la forme. Le sac à dos choisit des objets (variables binaires) pour maximiser leur valeur sans dépasser une capacité : sélection de projets sous budget, par exemple. L’affectation attribue chaque tâche à exactement un employé et chaque employé à une tâche, au coût total minimal ; sa structure est si particulière que la relaxation continue donne directement une solution entière. Le transport répartit des quantités entre des usines (offres) et des magasins (demandes) au coût minimal ; c’est un programme linéaire. Le voyageur de commerce (TSP, Traveling Salesman Problem) cherche la tournée la plus courte qui passe une fois par chaque ville et revient au départ : le nombre de tournées possibles explose (plus de 2 500 pour 8 villes, des milliards pour 15), et l’on utilise des solveurs spécialisés comme OR-Tools, qui combinent heuristiques de construction et recherche locale.',
        'when_to_use' => [
            'Choisir un sous-ensemble sous contrainte de budget ou de capacité (sac à dos).',
            'Répartir des personnes, des machines ou des créneaux un pour un (affectation), ou des marchandises entre sites (transport).',
            'Organiser des tournées de livraison, de visite ou de collecte (voyageur de commerce et ses variantes avec plusieurs véhicules).',
        ],
        'when_to_avoid' => [
            'Pour un sac à dos ou une affectation de grande taille avec des contraintes très particulières : une formulation sur mesure en programmation en nombres entiers est plus souple que les fonctions prêtes à l’emploi.',
            'Pour un voyageur de commerce de quelques villes : l’énumération ou une simple heuristique suffit, inutile d’installer OR-Tools.',
            'Quand les distances ou les coûts changent en temps réel : une solution optimale figée devient vite obsolète, prévoyez une réoptimisation fréquente.',
        ],
        'result_reading' => 'Sac à dos : la solution attendue prend les objets 2 à 5 (vecteur [0, 1, 1, 1, 1]) pour une valeur de 15 et un poids de 8 kg ; l’objet de 12 kg ne rentre plus. Affectation : employé 0 sur la tâche 1, employé 1 sur la tâche 0, employé 2 sur la tâche 2, pour un coût total de 9 heures. Transport : l’usine 1 envoie 5 unités au magasin 1 et 25 au magasin 2, l’usine 2 envoie 15 unités au magasin 1 et 25 au magasin 3, pour un coût de 500 ; offres et demandes sont exactement épuisées. En R, lp.assign et lp.transport affichent les mêmes solutions sous forme de matrices de 0 et de 1 ou de quantités. Pour le voyageur de commerce, OR-Tools affiche une liste de 9 numéros qui commence et finit par 0 et contient une fois chacune des 7 autres villes, puis la longueur totale ; les villes étant tirées au hasard, cette longueur ne se prévoit pas à la main, mais une tournée sans croisement de segments est bon signe.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier une des deux familles de contraintes de l’affectation (une tâche par employé et un employé par tâche) : plusieurs tâches tombent sur le même employé.',
            'Poser un problème de transport où l’offre totale est inférieure à la demande totale avec des contraintes d’égalité : il devient infaisable.',
            'Résoudre un voyageur de commerce avec une formulation linéaire naïve sans contraintes d’élimination des sous-tours : la solution est faite de petites boucles séparées.',
            'Utiliser des distances non entières avec OR-Tools : le routage attend des entiers, arrondissez ou multipliez par 100 avant d’arrondir.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-optimisation', 'objectif-optimiser', 'etape-entrainer', 'outil-pulp', 'outil-ortools', 'outil-lpsolve'],
        'variants' => [
            [
                'slug' => 'python-pulp',
                'language' => 'python',
                'libraries' => ['pulp'],
                'target_versions' => ['Python 3.12', 'PuLP 2.9'],
                'executed' => false,
                'code' => <<<'PY'
import pulp

solveur = pulp.PULP_CBC_CMD(msg=False)

# 1. Sac à dos : choisir des objets (binaires) sans dépasser 15 kg, valeur maximale.
poids = [12, 2, 1, 1, 4]
valeurs = [4, 2, 1, 2, 10]
sac = pulp.LpProblem("sac_a_dos", pulp.LpMaximize)
pris = [pulp.LpVariable(f"objet_{i}", cat="Binary") for i in range(5)]
sac += pulp.lpSum(v * p for v, p in zip(valeurs, pris))
sac += pulp.lpSum(w * p for w, p in zip(poids, pris)) <= 15
sac.solve(solveur)
print("Sac à dos :", [int(p.value()) for p in pris], pulp.value(sac.objective))

# 2. Affectation : 3 employés, 3 tâches, coût en heures à minimiser.
cout = [[9, 2, 7], [6, 4, 3], [5, 8, 1]]
aff = pulp.LpProblem("affectation", pulp.LpMinimize)
a = pulp.LpVariable.dicts("a", (range(3), range(3)), cat="Binary")
aff += pulp.lpSum(cout[i][j] * a[i][j] for i in range(3) for j in range(3))
for k in range(3):
    aff += pulp.lpSum(a[k][j] for j in range(3)) == 1      # chaque employé : une tâche
    aff += pulp.lpSum(a[i][k] for i in range(3)) == 1      # chaque tâche : un employé
aff.solve(solveur)
print("Affectation :", [(i, j) for i in range(3) for j in range(3) if a[i][j].value() > 0.5], pulp.value(aff.objective))

# 3. Transport : 2 usines (offres 30 et 40), 3 magasins (demandes 20, 25, 25).
offre, demande = [30, 40], [20, 25, 25]
c = [[8, 6, 10], [9, 12, 7]]
tr = pulp.LpProblem("transport", pulp.LpMinimize)
q = pulp.LpVariable.dicts("q", (range(2), range(3)), lowBound=0)
tr += pulp.lpSum(c[i][j] * q[i][j] for i in range(2) for j in range(3))
for i in range(2):
    tr += pulp.lpSum(q[i][j] for j in range(3)) <= offre[i]
for j in range(3):
    tr += pulp.lpSum(q[i][j] for i in range(2)) >= demande[j]
tr.solve(solveur)
print("Transport :", [[q[i][j].value() for j in range(3)] for i in range(2)], pulp.value(tr.objective))
PY,
                'explanations' => [
                    ['title' => 'Un solveur commun', 'explanation' => 'Les trois problèmes sont résolus par CBC, fourni avec PuLP, sans affichage de son journal.', 'line_start' => 1, 'line_end' => 3],
                    ['title' => 'Sac à dos', 'explanation' => 'Une variable binaire par objet vaut 1 s’il est pris. lpSum additionne des expressions : la valeur totale (objectif) et le poids total (contrainte de capacité). int(p.value()) affiche 0 ou 1.', 'line_start' => 5, 'line_end' => 13],
                    ['title' => 'Affectation', 'explanation' => 'LpVariable.dicts crée un tableau de variables binaires a[i][j], qui vaut 1 si l’employé i fait la tâche j. La boucle ajoute deux contraintes par indice k : la ligne k (employé) et la colonne k (tâche) contiennent exactement un 1. On affiche les couples retenus.', 'line_start' => 15, 'line_end' => 24],
                    ['title' => 'Transport', 'explanation' => 'q[i][j] est la quantité continue envoyée de l’usine i au magasin j. Chaque usine ne peut envoyer plus que son offre, chaque magasin doit recevoir au moins sa demande. Le coût total est la somme des quantités multipliées par les coûts unitaires.', 'line_start' => 26, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'Capacité du sac (15)', 'role' => 'Poids maximal autorisé.', 'effect_if_increased' => 'Avec 20 kg, l’objet de 12 kg pourrait remplacer d’autres objets si sa valeur le justifiait.', 'starting_value' => '15'],
                    ['name' => 'cat="Binary"', 'role' => 'Rend une variable binaire (prendre ou non, affecter ou non).', 'effect_if_increased' => 'En continu, le sac à dos accepterait une fraction d’objet.', 'starting_value' => 'Binary'],
                    ['name' => 'offre, demande', 'role' => 'Quantités disponibles et demandées.', 'effect_if_increased' => 'Si la demande totale dépasse l’offre totale, le problème devient infaisable.', 'starting_value' => '[30, 40] et [20, 25, 25]'],
                ],
            ],
            [
                'slug' => 'python-ortools',
                'language' => 'python',
                'libraries' => ['ortools', 'numpy'],
                'target_versions' => ['Python 3.12', 'OR-Tools 9.11', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np
from ortools.constraint_solver import pywrapcp, routing_enums_pb2

# 8 villes placées au hasard (graine fixe), distances euclidiennes arrondies à l'entier.
rng = np.random.default_rng(42)
coords = rng.uniform(0, 100, size=(8, 2))
dist = np.rint(np.linalg.norm(coords[:, None] - coords[None, :], axis=2)).astype(int)

gestionnaire = pywrapcp.RoutingIndexManager(8, 1, 0)   # 8 lieux, 1 véhicule, départ ville 0
routage = pywrapcp.RoutingModel(gestionnaire)

def distance(i, j):
    return int(dist[gestionnaire.IndexToNode(i), gestionnaire.IndexToNode(j)])

indice_cout = routage.RegisterTransitCallback(distance)
routage.SetArcCostEvaluatorOfAllVehicles(indice_cout)

params = pywrapcp.DefaultRoutingSearchParameters()
params.first_solution_strategy = routing_enums_pb2.FirstSolutionStrategy.PATH_CHEAPEST_ARC
params.local_search_metaheuristic = routing_enums_pb2.LocalSearchMetaheuristic.GUIDED_LOCAL_SEARCH
params.time_limit.seconds = 2
solution = routage.SolveWithParameters(params)

# Lire la tournée : on suit les « suivants » à partir du dépôt.
index, tournee = routage.Start(0), []
while not routage.IsEnd(index):
    tournee.append(gestionnaire.IndexToNode(index))
    index = solution.Value(routage.NextVar(index))
tournee.append(0)
print("Tournée :", tournee)
print("Longueur totale :", solution.ObjectiveValue())
PY,
                'explanations' => [
                    ['title' => 'Les villes et les distances', 'explanation' => 'Huit villes sont placées au hasard dans un carré de 100 sur 100. Le calcul vectorisé coords[:, None] - coords[None, :] donne toutes les différences de coordonnées ; la norme donne la matrice 8 × 8 des distances, arrondie en entiers comme l’exige OR-Tools.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le modèle de routage', 'explanation' => 'RoutingIndexManager fait la correspondance entre les numéros de villes et les indices internes du solveur (8 lieux, 1 véhicule, dépôt 0). La fonction distance renvoie le coût d’un trajet entre deux indices ; elle est enregistrée comme fonction de coût de tous les véhicules.', 'line_start' => 9, 'line_end' => 16],
                    ['title' => 'Les paramètres de recherche', 'explanation' => 'PATH_CHEAPEST_ARC construit une première tournée en allant toujours vers la ville la plus proche. GUIDED_LOCAL_SEARCH (recherche locale guidée, une métaheuristique) l’améliore ensuite en modifiant des segments, pendant 2 secondes au plus.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Lire la tournée', 'explanation' => 'On part du début de la route du véhicule 0 et on suit la variable NextVar (la ville suivante) jusqu’à la fin ; on ajoute le retour au dépôt. ObjectiveValue donne la longueur totale.', 'line_start' => 24, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'time_limit.seconds', 'role' => 'Durée maximale de la recherche locale.', 'effect_if_increased' => 'Plus de temps donne des tournées égales ou meilleures sur les grands problèmes.', 'starting_value' => '2 à 30 secondes'],
                    ['name' => 'Nombre de véhicules', 'role' => 'Deuxième argument de RoutingIndexManager.', 'effect_if_increased' => 'Avec plusieurs véhicules, le problème devient une tournée de véhicules (VRP).', 'starting_value' => '1'],
                    ['name' => 'first_solution_strategy', 'role' => 'Heuristique qui construit la première tournée.', 'effect_if_increased' => 'Une autre stratégie (SAVINGS, CHRISTOFIDES) peut donner un meilleur départ.', 'starting_value' => 'PATH_CHEAPEST_ARC'],
                ],
            ],
            [
                'slug' => 'r-lpsolve',
                'language' => 'r',
                'libraries' => ['lpSolve'],
                'target_versions' => ['R 4.4', 'lpSolve 5.6'],
                'executed' => false,
                'code' => <<<'RCODE'
suppressPackageStartupMessages(library(lpSolve))

# 1. Sac à dos : objets binaires, poids total au plus 15 kg, valeur maximale.
poids <- c(12, 2, 1, 1, 4)
valeurs <- c(4, 2, 1, 2, 10)
sac <- lp("max", valeurs, matrix(poids, nrow = 1), "<=", 15, all.bin = TRUE)
print(sac$solution)
print(sac$objval)

# 2. Affectation : 3 employés (lignes), 3 tâches (colonnes), coût en heures.
cout <- matrix(c(9, 2, 7,
                 6, 4, 3,
                 5, 8, 1), nrow = 3, byrow = TRUE)
aff <- lp.assign(cout)
print(aff$solution)
print(aff$objval)

# 3. Transport : 2 usines (offres 30 et 40), 3 magasins (demandes 20, 25, 25).
couts <- matrix(c(8, 6, 10,
                  9, 12, 7), nrow = 2, byrow = TRUE)
tr <- lp.transport(couts, "min",
                   row.signs = rep("<=", 2), row.rhs = c(30, 40),
                   col.signs = rep(">=", 3), col.rhs = c(20, 25, 25))
print(tr$solution)
print(tr$objval)
RCODE,
                'explanations' => [
                    ['title' => 'Données du sac à dos', 'explanation' => 'Deux vecteurs décrivent les objets : poids et valeurs. Les mêmes données qu’en Python permettent de comparer les résultats.', 'line_start' => 1, 'line_end' => 5],
                    ['title' => 'Résoudre le sac à dos', 'explanation' => 'La seule contrainte (le poids) est une matrice d’une ligne. all.bin = TRUE rend toutes les variables binaires. solution donne les objets pris, objval la valeur totale.', 'line_start' => 6, 'line_end' => 8],
                    ['title' => 'Affectation', 'explanation' => 'lp.assign attend la matrice des coûts (employés en lignes, tâches en colonnes) et ajoute lui-même les contraintes « un pour un ». La solution est une matrice de 0 et de 1.', 'line_start' => 10, 'line_end' => 16],
                    ['title' => 'Transport', 'explanation' => 'lp.transport reçoit la matrice des coûts unitaires, puis le sens et le second membre des contraintes de lignes (offres des usines) et de colonnes (demandes des magasins). La solution est la matrice des quantités envoyées.', 'line_start' => 18, 'line_end' => 25],
                ],
                'parameters' => [
                    ['name' => 'all.bin', 'role' => 'Rend toutes les variables binaires.', 'effect_if_increased' => 'Avec int.vec à la place, les objets pourraient être pris plusieurs fois.', 'starting_value' => 'TRUE'],
                    ['name' => 'row.rhs, col.rhs', 'role' => 'Offres des usines et demandes des magasins.', 'effect_if_increased' => 'Une demande totale supérieure à l’offre totale rend le problème infaisable.', 'starting_value' => 'c(30, 40) et c(20, 25, 25)'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['optimisation-formuler-probleme', 'programmation-lineaire', 'suivante'],
    ['optimisation-formuler-probleme', 'optimisation-maximum-vraisemblance', 'alternative'],
    ['programmation-lineaire', 'optimisation-formuler-probleme', 'precedente'],
    ['programmation-lineaire', 'programmation-nombres-entiers', 'suivante'],
    ['programmation-nombres-entiers', 'programmation-lineaire', 'precedente'],
    ['programmation-nombres-entiers', 'problemes-optimisation-classiques', 'suivante'],
    ['programmation-nombres-entiers', 'metaheuristiques', 'alternative'],
    ['optimisation-sans-contrainte', 'descente-gradient', 'precedente'],
    ['optimisation-sans-contrainte', 'optimisation-sous-contraintes-kkt', 'suivante'],
    ['optimisation-sans-contrainte', 'optimisation-maximum-vraisemblance', 'alternative'],
    ['optimisation-sous-contraintes-kkt', 'optimisation-sans-contrainte', 'precedente'],
    ['optimisation-sous-contraintes-kkt', 'optimisation-convexe', 'suivante'],
    ['optimisation-sous-contraintes-kkt', 'programmation-lineaire', 'alternative'],
    ['optimisation-convexe', 'optimisation-sous-contraintes-kkt', 'precedente'],
    ['optimisation-convexe', 'descente-gradient-variantes', 'suivante'],
    ['optimisation-convexe', 'regression-regularisee', 'alternative'],
    ['descente-gradient-variantes', 'descente-gradient', 'precedente'],
    ['descente-gradient-variantes', 'metaheuristiques', 'suivante'],
    ['descente-gradient-variantes', 'optimiseurs-taux-apprentissage', 'alternative'],
    ['metaheuristiques', 'descente-gradient-variantes', 'precedente'],
    ['metaheuristiques', 'problemes-optimisation-classiques', 'suivante'],
    ['metaheuristiques', 'optimisation-sans-contrainte', 'alternative'],
    ['problemes-optimisation-classiques', 'programmation-nombres-entiers', 'precedente'],
    ['problemes-optimisation-classiques', 'metaheuristiques', 'alternative'],
    // Passerelles depuis les fiches existantes.
    ['descente-gradient', 'descente-gradient-variantes', 'suivante'],
    ['optimisation-maximum-vraisemblance', 'optimisation-sans-contrainte', 'alternative'],
];

return [
    // Outils déclarés dans le lot 90 (outil-ortools, outil-cvxpy, outil-cvxr, outil-lpsolve, outil-deap, outil-ga).
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
