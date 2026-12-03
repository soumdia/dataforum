<?php

// Lot 25 : bases mathématiques et probabilités (algèbre linéaire, distances, lois, optimisation) et choix d'un test.

return [
    'taxonomies' => [],
    'fiches' => [
        [
            'slug' => 'vecteurs-matrices',
            'title' => 'Vecteurs, matrices et produit matriciel',
            'level' => 'debutant',
            'summary' => 'Manipuler vecteurs et matrices (somme, produit, transposée, inverse, rang) et comprendre pourquoi la régression s’écrit avec X’X.',
            'principle' => 'Un vecteur est une liste ordonnée de nombres, par exemple les quatre mesures d’une fleur. Une matrice est un tableau de nombres à n lignes et p colonnes : un jeu de données numérique en est une, avec une ligne par individu et une colonne par variable. Le produit scalaire de deux vecteurs additionne les produits terme à terme ; le produit matriciel A B combine chaque ligne de A avec chaque colonne de B, ce qui exige que A ait autant de colonnes que B a de lignes. La transposée échange lignes et colonnes ; l’inverse d’une matrice carrée A est la matrice qui, multipliée par A, donne l’identité, et elle n’existe que si A est de plein rang (aucune colonne n’est une combinaison des autres). Résoudre un système d’équations linéaires revient à trouver x tel que A x = b. La régression linéaire utilise exactement ces outils : ses coefficients sont la solution du système (X’X) bêta = X’y.',
            'when_to_use' => [
                'Vous voulez comprendre ce que calculent réellement une régression, une ACP ou un réseau de neurones, qui reposent tous sur des produits de matrices.',
                'Vous devez écrire un calcul vectorisé (sans boucle) sur un tableau de données, plus rapide et plus lisible.',
                'Vous cherchez pourquoi un modèle signale une matrice « singulière » ou des coefficients impossibles à estimer.',
            ],
            'when_to_avoid' => [
                'Pour des données qualitatives non encodées : une matrice ne contient que des nombres, encodez d’abord les catégories.',
                'Pour résoudre un système en pratique, évitez de calculer l’inverse explicitement : solve est plus précis et plus rapide.',
                'Pour ajuster une régression au quotidien, utilisez lm ou statsmodels, qui gèrent les données manquantes et les diagnostics.',
            ],
            'result_reading' => 'La somme u + v vaut (5, 2, 2) et le produit scalaire u.v = 1 × 4 + 2 × 0 + 3 × (−1) = 1. La norme de u, racine de 1 + 4 + 9 = 14, vaut 3,742. Le produit A B donne bien une matrice 2 × 3 et la transposée de B une matrice 3 × 2. L’inverse de A contient 0,6, −0,2 et 0,4 : le déterminant de A vaut 2 × 3 − 1 × 1 = 5, et l’on peut vérifier que A multipliée par cette matrice donne l’identité. Le rang de B vaut 2 : ses deux lignes ne sont pas proportionnelles. La solution du système est x = 1 et y = 3 (2 × 1 + 3 = 5 et 1 + 3 × 3 = 10). Enfin, X’X contient le nombre d’observations (5), la somme des x (15) et la somme des x² (55) ; la résolution donne une constante de 0,05 et une pente de 1,99, ce que lm ou LinearRegression renverraient aussi. Python et R affichent les mêmes nombres, seule la présentation diffère.',
            'report_sentence' => null,
            'common_errors' => [
                'Confondre le produit terme à terme (u * v en Python et en R) avec le produit matriciel (@ en Python, %*% en R).',
                'Multiplier des matrices de dimensions incompatibles : une matrice n × p ne se multiplie à droite que par une matrice à p lignes.',
                'Calculer l’inverse avec np.linalg.inv ou solve(A) puis multiplier, au lieu de résoudre directement le système avec solve(A, b).',
                'Oublier la colonne de 1 dans X : la régression est alors forcée à passer par l’origine.',
                'Ignorer un rang incomplet : si une variable est la somme de deux autres, X’X n’est pas inversible et les coefficients ne sont pas uniques.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => null,
            'taxonomies' => ['domaine-mathematiques', 'etape-explorer', 'outil-numpy', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6'],
                    'sample_output' => <<<'OUTPUT'
u + v = [5. 2. 2.]
Produit scalaire u.v = 1.0
Norme de u = 3.742
Produit A B (2 x 3) :
[[ 2.  1.  3.]
 [ 1.  3. -1.]]
Transposée de B (3 x 2) :
[[ 1.  0.]
 [ 0.  1.]
 [ 2. -1.]]
Inverse de A :
[[ 0.6 -0.2]
 [-0.2  0.4]]
Rang de B = 2
Solution du système (x, y) : [1. 3.]
X'X :
[[ 5. 15.]
 [15. 55.]]
Coefficients (constante, pente) : [0.05 1.99]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np

# Deux vecteurs de 3 coordonnées.
u = np.array([1.0, 2.0, 3.0])
v = np.array([4.0, 0.0, -1.0])
print("u + v =", u + v)
print("Produit scalaire u.v =", u @ v)
print("Norme de u =", round(np.linalg.norm(u), 3))

# Une matrice carrée A (2 x 2) et une matrice B (2 x 3).
A = np.array([[2.0, 1.0], [1.0, 3.0]])
B = np.array([[1.0, 0.0, 2.0], [0.0, 1.0, -1.0]])
print("Produit A B (2 x 3) :")
print(A @ B)
print("Transposée de B (3 x 2) :")
print(B.T)
print("Inverse de A :")
print(np.round(np.linalg.inv(A), 3))
print("Rang de B =", np.linalg.matrix_rank(B))

# Système : 2x + y = 5 et x + 3y = 10, écrit A @ [x, y] = b.
b = np.array([5.0, 10.0])
print("Solution du système (x, y) :", np.linalg.solve(A, b))

# Régression : les coefficients résolvent (X'X) beta = X'y.
x = np.array([1.0, 2.0, 3.0, 4.0, 5.0])
y = np.array([2.1, 3.9, 6.2, 7.8, 10.1])
X = np.column_stack([np.ones(len(x)), x])  # Colonne de 1 pour la constante.
print("X'X :")
print(X.T @ X)
beta = np.linalg.solve(X.T @ X, X.T @ y)
print("Coefficients (constante, pente) :", np.round(beta, 3))
PY,
                    'explanations' => [
                        ['title' => 'Créer et combiner des vecteurs', 'explanation' => 'np.array crée un vecteur. Le signe + additionne terme à terme, l’opérateur @ calcule le produit scalaire (somme des produits terme à terme) et np.linalg.norm la longueur du vecteur.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Produit, transposée, inverse et rang', 'explanation' => 'A @ B est le produit matriciel (2 × 2 fois 2 × 3 donne 2 × 3). B.T est la transposée, np.linalg.inv l’inverse d’une matrice carrée et np.linalg.matrix_rank le nombre de lignes (ou colonnes) indépendantes.', 'line_start' => 10, 'line_end' => 19],
                        ['title' => 'Résoudre un système', 'explanation' => 'Le système de deux équations s’écrit A x = b ; np.linalg.solve trouve x sans calculer l’inverse, ce qui est plus précis.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Le lien avec la régression', 'explanation' => 'X contient une colonne de 1 (pour la constante) et la colonne x. Les moindres carrés reviennent à résoudre (X’X) bêta = X’y : c’est ce que font en interne lm et LinearRegression.', 'line_start' => 25, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => '@', 'role' => 'Opérateur du produit matriciel (ou scalaire entre deux vecteurs).', 'effect_if_increased' => 'Exige des dimensions compatibles ; le simple * ferait un produit terme à terme.', 'starting_value' => 'A @ B'],
                        ['name' => 'np.linalg.solve(A, b)', 'role' => 'Résout le système A x = b pour une matrice carrée de plein rang.', 'effect_if_increased' => 'Échoue avec une erreur « Singular matrix » si A n’est pas inversible.', 'starting_value' => 'A carrée, b de même longueur'],
                        ['name' => 'np.column_stack', 'role' => 'Assemble des vecteurs en colonnes pour former une matrice.', 'effect_if_increased' => 'Chaque vecteur ajouté devient une colonne de plus (une variable de plus dans X).', 'starting_value' => '[np.ones(n), x]'],
                        ['name' => 'np.round(…, 3)', 'role' => 'Arrondit l’affichage à 3 décimales.', 'effect_if_increased' => 'Plus de décimales affichées, sans changer le calcul.', 'starting_value' => '3'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['base (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
u + v = 5 2 2
Produit scalaire u.v = 1
Norme de u = 3.742
Produit A B (2 x 3) :
     [,1] [,2] [,3]
[1,]    2    1    3
[2,]    1    3   -1
Transposée de B (3 x 2) :
     [,1] [,2]
[1,]    1    0
[2,]    0    1
[3,]    2   -1
Inverse de A :
     [,1] [,2]
[1,]  0.6 -0.2
[2,] -0.2  0.4
Rang de B = 2
Solution du système (x, y) : 1 3
X'X :
      x
   5 15
x 15 55
Coefficients (constante, pente) : 0.05 1.99
OUTPUT,
                    'code' => <<<'R'
# Deux vecteurs de 3 coordonnées.
u <- c(1, 2, 3)
v <- c(4, 0, -1)
cat("u + v =", u + v, "\n")
cat("Produit scalaire u.v =", sum(u * v), "\n")
cat("Norme de u =", round(sqrt(sum(u^2)), 3), "\n")

# Une matrice carrée A (2 x 2) et une matrice B (2 x 3).
A <- matrix(c(2, 1,
              1, 3), nrow = 2, byrow = TRUE)
B <- matrix(c(1, 0, 2,
              0, 1, -1), nrow = 2, byrow = TRUE)
cat("Produit A B (2 x 3) :\n")
print(A %*% B)
cat("Transposée de B (3 x 2) :\n")
print(t(B))
cat("Inverse de A :\n")
print(round(solve(A), 3))
cat("Rang de B =", qr(B)$rank, "\n")

# Système : 2x + y = 5 et x + 3y = 10, écrit A %*% c(x, y) = b.
b <- c(5, 10)
cat("Solution du système (x, y) :", solve(A, b), "\n")

# Régression : les coefficients résolvent (X'X) beta = X'y.
x <- c(1, 2, 3, 4, 5)
y <- c(2.1, 3.9, 6.2, 7.8, 10.1)
X <- cbind(1, x)  # Colonne de 1 pour la constante.
cat("X'X :\n")
print(t(X) %*% X)
beta <- solve(t(X) %*% X, t(X) %*% y)
cat("Coefficients (constante, pente) :", round(beta, 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Créer et combiner des vecteurs', 'explanation' => 'c() crée un vecteur. u * v multiplie terme à terme, donc sum(u * v) donne le produit scalaire ; la norme est la racine de la somme des carrés.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Produit, transposée, inverse et rang', 'explanation' => 'matrix(…, byrow = TRUE) remplit la matrice ligne par ligne. %*% est le produit matriciel, t() la transposée, solve(A) l’inverse et qr(B)$rank le rang.', 'line_start' => 8, 'line_end' => 19],
                        ['title' => 'Résoudre un système', 'explanation' => 'Avec deux arguments, solve(A, b) résout directement A x = b, sans passer par l’inverse.', 'line_start' => 21, 'line_end' => 23],
                        ['title' => 'Le lien avec la régression', 'explanation' => 'cbind(1, x) construit la matrice X avec une colonne de 1. Les coefficients des moindres carrés résolvent (X’X) bêta = X’y ; lm(y ~ x) donnerait les mêmes valeurs. R garde le nom de colonne x, d’où l’en-tête de X’X.', 'line_start' => 25, 'line_end' => 32],
                    ],
                    'parameters' => [
                        ['name' => '%*%', 'role' => 'Opérateur du produit matriciel.', 'effect_if_increased' => 'Exige des dimensions compatibles ; le simple * ferait un produit terme à terme.', 'starting_value' => 'A %*% B'],
                        ['name' => 'byrow', 'role' => 'Ordre de remplissage de matrix() : TRUE remplit ligne par ligne.', 'effect_if_increased' => 'FALSE (défaut) remplit colonne par colonne et donne la transposée de ce que l’on lit dans le code.', 'starting_value' => 'TRUE'],
                        ['name' => 'solve(A, b)', 'role' => 'Résout A x = b ; avec un seul argument, renvoie l’inverse de A.', 'effect_if_increased' => 'Échoue avec « system is exactly singular » si A n’est pas inversible.', 'starting_value' => 'A carrée, b de même longueur'],
                        ['name' => 'qr(B)$rank', 'role' => 'Rang de la matrice, calculé par décomposition QR.', 'effect_if_increased' => 'Un rang inférieur au nombre de colonnes signale des colonnes redondantes.', 'starting_value' => 'Aucun réglage'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'valeurs-vecteurs-propres',
            'title' => 'Valeurs et vecteurs propres',
            'level' => 'intermediaire',
            'summary' => 'Diagonaliser une matrice de corrélation pour trouver ses directions principales et la part d’inertie de chacune, base de l’ACP.',
            'principle' => 'Un vecteur propre d’une matrice carrée R est une direction que R ne fait pas tourner : R v = λ v, où le nombre λ est la valeur propre associée. Une matrice de corrélation est symétrique : elle possède autant de valeurs propres réelles et positives que de variables, et ses vecteurs propres sont orthogonaux entre eux et de longueur 1 (orthonormés). Diagonaliser R, c’est l’écrire dans la base de ses vecteurs propres, où elle devient un simple tableau diagonal de valeurs propres. La somme des valeurs propres est égale à la trace de R, c’est-à-dire au nombre de variables quand on travaille sur des corrélations. En ACP, chaque vecteur propre définit un axe principal et sa valeur propre mesure l’inertie (la variance) portée par cet axe : diviser une valeur propre par leur somme donne la part d’inertie de l’axe.',
            'when_to_use' => [
                'Vous voulez comprendre d’où viennent les axes, les valeurs propres et les pourcentages d’inertie affichés par une ACP.',
                'Vous cherchez combien de dimensions résument l’essentiel de la variabilité d’un tableau de variables corrélées.',
                'Vous étudiez la stabilité d’un système ou la redondance de variables (une valeur propre proche de 0 signale une quasi-colinéarité).',
            ],
            'when_to_avoid' => [
                'Sur des variables qualitatives : la matrice de corrélation n’a pas de sens, utilisez l’ACM ou l’AFC.',
                'Sur une matrice de covariance de variables d’unités très différentes : la variable la plus dispersée domine, travaillez sur les corrélations.',
                'Pour une matrice non symétrique ou rectangulaire : utilisez plutôt la décomposition en valeurs singulières (SVD).',
            ],
            'result_reading' => 'Les quatre valeurs propres de la matrice de corrélation des iris sont 2,918, 0,914, 0,147 et 0,021 ; leur somme vaut 4, le nombre de variables. Le premier axe porte 73 % de l’inertie et les deux premiers 95,8 % : un plan suffit à résumer presque toute l’information des quatre mesures. Le premier vecteur propre a des coordonnées positives et proches (0,521, 0,580, 0,565) pour la longueur des sépales et les deux mesures des pétales, et négative (−0,269) pour la largeur des sépales : il oppose les grandes fleurs aux petites. Le deuxième vecteur est dominé par la largeur des sépales (0,923). Les deux vérifications affichent True (TRUE en R) : R v1 = λ1 v1 et les vecteurs sont orthonormés. Python et R donnent les mêmes valeurs, après avoir fixé le signe des vecteurs.',
            'report_sentence' => null,
            'common_errors' => [
                'Oublier que le signe d’un vecteur propre est arbitraire : deux logiciels peuvent renvoyer v et −v, ce qui retourne l’axe sans changer l’interprétation.',
                'Utiliser np.linalg.eigh sans retrier : elle renvoie les valeurs propres par ordre croissant, alors que eigen de R les trie par ordre décroissant.',
                'Diagonaliser la matrice de covariance de variables d’unités différentes, puis interpréter des axes dominés par la variable de plus grande variance.',
                'Interpréter la part d’inertie d’un axe comme la part de variance d’une variable précise : elle concerne l’ensemble des variables.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => 'pca',
            'taxonomies' => ['domaine-mathematiques', 'objectif-reduction-dimension', 'etape-explorer', 'outil-numpy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Valeurs propres : [2.918 0.914 0.147 0.021]
Somme des valeurs propres : 4.0
Part d'inertie (%) : [73.  22.9  3.7  0.5]
Part cumulée (%) : [ 73.   95.8  99.5 100. ]
Deux premiers vecteurs propres :
                    v1     v2
longueur_sepale  0.521  0.377
largeur_sepale  -0.269  0.923
longueur_petale  0.580  0.024
largeur_petale   0.565  0.067
R v1 = lambda1 v1 : True
Vecteurs orthonormés : True
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece")  # Les 4 mesures numériques.
Rcor = X.corr().to_numpy()       # Matrice de corrélation 4 x 4.

# eigh est adaptée aux matrices symétriques ; elle trie par ordre croissant.
valeurs, vecteurs = np.linalg.eigh(Rcor)
ordre = np.argsort(valeurs)[::-1]  # Ordre décroissant.
valeurs, vecteurs = valeurs[ordre], vecteurs[:, ordre]
vecteurs = vecteurs * np.sign(vecteurs[0, :])  # Signe : 1re coordonnée positive.

print("Valeurs propres :", np.round(valeurs, 3))
print("Somme des valeurs propres :", round(valeurs.sum(), 3))
part = valeurs / valeurs.sum() * 100
print("Part d'inertie (%) :", np.round(part, 1))
print("Part cumulée (%) :", np.round(np.cumsum(part), 1))
print("Deux premiers vecteurs propres :")
print(pd.DataFrame(vecteurs[:, :2], index=X.columns, columns=["v1", "v2"]).round(3))

# Vérifications : R v1 = lambda1 v1, et vecteurs orthonormés.
v1 = vecteurs[:, 0]
print("R v1 = lambda1 v1 :", np.allclose(Rcor @ v1, valeurs[0] * v1))
print("Vecteurs orthonormés :", np.allclose(vecteurs.T @ vecteurs, np.eye(4)))
PY,
                    'explanations' => [
                        ['title' => 'Construire la matrice de corrélation', 'explanation' => 'On retire la colonne espece pour garder les quatre mesures, puis corr calcule la matrice des corrélations 4 × 4, symétrique avec des 1 sur la diagonale.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Diagonaliser', 'explanation' => 'np.linalg.eigh renvoie les valeurs propres et, en colonnes, les vecteurs propres d’une matrice symétrique. On les remet dans l’ordre décroissant avec argsort, puis on fixe le signe de chaque vecteur pour obtenir le même résultat qu’en R.', 'line_start' => 8, 'line_end' => 12],
                        ['title' => 'Calculer les parts d’inertie', 'explanation' => 'Chaque valeur propre divisée par leur somme donne la part d’inertie de l’axe, exactement comme dans le tableau des valeurs propres d’une ACP ; cumsum donne la part cumulée.', 'line_start' => 14, 'line_end' => 20],
                        ['title' => 'Vérifier les propriétés', 'explanation' => 'np.allclose compare deux tableaux en tolérant les erreurs d’arrondi : on vérifie R v1 = λ1 v1 et que la matrice des vecteurs, multipliée par sa transposée, donne l’identité.', 'line_start' => 22, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'np.linalg.eigh', 'role' => 'Diagonalisation d’une matrice symétrique : valeurs propres réelles, vecteurs orthonormés.', 'effect_if_increased' => 'np.linalg.eig accepte toute matrice carrée mais peut renvoyer des nombres complexes et des vecteurs non orthogonaux.', 'starting_value' => 'eigh pour une corrélation ou une covariance'],
                        ['name' => 'np.argsort(…)[::-1]', 'role' => 'Indices qui trient les valeurs propres par ordre décroissant.', 'effect_if_increased' => 'Sans ce tri, le premier axe serait celui de plus petite inertie.', 'starting_value' => 'Toujours trier'],
                        ['name' => 'np.sign(vecteurs[0, :])', 'role' => 'Convention de signe : la première coordonnée de chaque vecteur devient positive.', 'effect_if_increased' => 'Sans effet sur les parts d’inertie ; rend seulement les vecteurs comparables d’un logiciel à l’autre.', 'starting_value' => 'Facultatif'],
                        ['name' => 'np.allclose', 'role' => 'Teste l’égalité de deux tableaux à une petite tolérance près.', 'effect_if_increased' => 'Les paramètres rtol et atol règlent la tolérance acceptée.', 'starting_value' => 'Valeurs par défaut'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['base (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Valeurs propres : 2.918 0.914 0.147 0.021
Somme des valeurs propres : 4
Part d'inertie (%) : 73 22.9 3.7 0.5
Part cumulée (%) : 73 95.8 99.5 100
Deux premiers vecteurs propres :
                    v1    v2
longueur_sepale  0.521 0.377
largeur_sepale  -0.269 0.923
longueur_petale  0.580 0.024
largeur_petale   0.565 0.067
R v1 = lambda1 v1 : TRUE
Vecteurs orthonormés : TRUE
OUTPUT,
                    'code' => <<<'R'
iris_csv <- read.csv("iris.csv")
X <- iris_csv[, 1:4]  # Les 4 mesures numériques.
Rcor <- cor(X)        # Matrice de corrélation 4 x 4.

# eigen trie déjà les valeurs propres par ordre décroissant.
decomposition <- eigen(Rcor, symmetric = TRUE)
valeurs <- decomposition$values
vecteurs <- decomposition$vectors
vecteurs <- sweep(vecteurs, 2, sign(vecteurs[1, ]), "*")  # Signe : 1re coordonnée positive.

cat("Valeurs propres :", round(valeurs, 3), "\n")
cat("Somme des valeurs propres :", round(sum(valeurs), 3), "\n")
part <- valeurs / sum(valeurs) * 100
cat("Part d'inertie (%) :", round(part, 1), "\n")
cat("Part cumulée (%) :", round(cumsum(part), 1), "\n")
cat("Deux premiers vecteurs propres :\n")
print(round(data.frame(v1 = vecteurs[, 1], v2 = vecteurs[, 2], row.names = colnames(X)), 3))

# Vérifications : R v1 = lambda1 v1, et vecteurs orthonormés.
v1 <- vecteurs[, 1]
cat("R v1 = lambda1 v1 :", isTRUE(all.equal(as.vector(Rcor %*% v1), valeurs[1] * v1)), "\n")
cat("Vecteurs orthonormés :", isTRUE(all.equal(t(vecteurs) %*% vecteurs, diag(4))), "\n")
R,
                    'explanations' => [
                        ['title' => 'Construire la matrice de corrélation', 'explanation' => 'Les quatre premières colonnes du CSV sont les mesures ; cor calcule leur matrice de corrélation 4 × 4.', 'line_start' => 1, 'line_end' => 3],
                        ['title' => 'Diagonaliser', 'explanation' => 'eigen renvoie values (valeurs propres, déjà triées par ordre décroissant) et vectors (vecteurs propres en colonnes). sweep multiplie chaque colonne par le signe de sa première coordonnée, pour une présentation identique à Python.', 'line_start' => 5, 'line_end' => 9],
                        ['title' => 'Calculer les parts d’inertie', 'explanation' => 'Chaque valeur propre divisée par leur somme (égale à 4) donne la part d’inertie de l’axe ; cumsum donne la part cumulée.', 'line_start' => 11, 'line_end' => 17],
                        ['title' => 'Vérifier les propriétés', 'explanation' => 'all.equal compare deux objets à une tolérance près et isTRUE convertit le résultat en TRUE ou FALSE : on vérifie R v1 = λ1 v1 et l’orthonormalité des vecteurs.', 'line_start' => 19, 'line_end' => 22],
                    ],
                    'parameters' => [
                        ['name' => 'symmetric', 'role' => 'Indique à eigen que la matrice est symétrique, ce qui garantit des valeurs réelles et des vecteurs orthonormés.', 'effect_if_increased' => 'FALSE utilise un algorithme général, plus lent, qui peut renvoyer des nombres complexes.', 'starting_value' => 'TRUE pour une corrélation'],
                        ['name' => 'sweep(…, 2, …, "*")', 'role' => 'Applique une opération colonne par colonne (MARGIN = 2) avec un vecteur de valeurs.', 'effect_if_increased' => 'MARGIN = 1 opérerait ligne par ligne.', 'starting_value' => '2'],
                        ['name' => 'all.equal', 'role' => 'Compare deux objets numériques avec une tolérance d’environ 1,5e-8.', 'effect_if_increased' => 'L’argument tolerance règle l’écart accepté.', 'starting_value' => 'Valeur par défaut'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'svd-decomposition',
            'title' => 'Décomposition en valeurs singulières (SVD)',
            'level' => 'intermediaire',
            'summary' => 'Décomposer un tableau de données en trois matrices, l’approcher par une matrice de rang k et mesurer l’information conservée.',
            'principle' => 'La SVD (singular value decomposition, décomposition en valeurs singulières) écrit n’importe quelle matrice Z de taille n × p comme le produit U D V’, où U (n × p) et V (p × p) ont des colonnes orthonormées et D est diagonale. Les nombres de D, les valeurs singulières, sont positifs et rangés par ordre décroissant : chacun mesure l’importance d’une direction du tableau. En ne gardant que les k premières valeurs singulières et les colonnes correspondantes de U et V, on obtient la meilleure approximation de Z par une matrice de rang k (au sens des moindres carrés). La part d’information conservée est la somme des k premières valeurs singulières au carré divisée par la somme de toutes. Sur un tableau centré et réduit, les valeurs singulières au carré divisées par n − 1 sont exactement les valeurs propres de la matrice de corrélation : l’ACP se calcule donc par une SVD, et c’est ainsi que la plupart des logiciels la programment.',
            'when_to_use' => [
                'Vous voulez comprimer un tableau numérique en gardant l’essentiel de son information (réduction de dimension, débruitage).',
                'Vous voulez comprendre comment les logiciels calculent l’ACP, l’analyse des correspondances ou la régression par moindres carrés de façon stable.',
                'Vous travaillez sur des matrices rectangulaires (utilisateurs × produits, documents × mots) pour lesquelles les valeurs propres ne s’appliquent pas.',
            ],
            'when_to_avoid' => [
                'Sur des variables d’unités différentes non réduites : la SVD sera dominée par la variable de plus grande variance.',
                'Sur des tableaux contenant des valeurs manquantes : la SVD classique ne les accepte pas, il faut les imputer ou utiliser une variante adaptée.',
                'Sur de très grandes matrices creuses : préférez une SVD tronquée (scipy.sparse.linalg.svds, TruncatedSVD) qui ne calcule que les k premières valeurs.',
            ],
            'result_reading' => 'Le tableau des 150 fleurs, centré et réduit, se décompose en U (150 × 4), quatre valeurs singulières et V (4 × 4). Les valeurs singulières valent 20,853, 11,67, 4,676 et 1,757, et le produit des trois matrices redonne exactement Z (True, TRUE en R). Leurs carrés divisés par n − 1 = 149 donnent 2,918, 0,914, 0,147 et 0,021 : ce sont les valeurs propres de la matrice de corrélation, celles d’une ACP normée. Avec k = 1, l’approximation conserve 73 % de l’information et laisse une erreur relative de 52 % ; avec k = 2, 95,8 % sont conservés et l’erreur tombe à 20,5 % ; avec k = 4, la reconstruction est parfaite. Pour la première fleur, l’approximation de rang 2 (−0,996, 1,05, −1,298, −1,243) est très proche des valeurs réelles (−0,898, 1,016, −1,336, −1,311). Python et R donnent les mêmes nombres.',
            'report_sentence' => null,
            'common_errors' => [
                'Confondre information conservée et erreur relative : l’erreur relative est la racine de la part perdue (racine de 4,2 % = 20,5 %), pas son complément.',
                'Oublier de centrer (et souvent de réduire) les données avant la SVD lorsqu’on veut retrouver une ACP.',
                'Comparer les signes des colonnes de U ou V entre logiciels : ils sont arbitraires, comme pour les vecteurs propres.',
                'Garder full_matrices=True en Python sur un grand tableau : U devient n × n et peut saturer la mémoire.',
                'Croire que l’approximation de rang k ne garde que k variables : elle garde k combinaisons de toutes les variables.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => 'pca',
            'taxonomies' => ['domaine-mathematiques', 'objectif-reduction-dimension', 'etape-explorer', 'outil-numpy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3'],
                    'sample_output' => <<<'OUTPUT'
Dimensions de U, s, Vt : (150, 4) (4,) (4, 4)
Valeurs singulières : [20.853 11.67   4.676  1.757]
Reconstruction exacte : True
s^2 / (n - 1) : [2.918 0.914 0.147 0.021]
k = 1 : information conservée = 73.0 % ; erreur relative = 52.0 %
k = 2 : information conservée = 95.8 % ; erreur relative = 20.5 %
k = 3 : information conservée = 99.5 % ; erreur relative = 7.2 %
k = 4 : information conservée = 100.0 % ; erreur relative = 0.0 %
Fleur 1, réelle  : [-0.898  1.016 -1.336 -1.311]
Fleur 1, rang 2  : [-0.996  1.05  -1.298 -1.243]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece").to_numpy()
Z = (X - X.mean(axis=0)) / X.std(axis=0, ddof=1)  # Centrer et réduire.

# Z = U diag(s) Vt ; full_matrices=False garde la version compacte.
U, s, Vt = np.linalg.svd(Z, full_matrices=False)
print("Dimensions de U, s, Vt :", U.shape, s.shape, Vt.shape)
print("Valeurs singulières :", np.round(s, 3))
print("Reconstruction exacte :", np.allclose(U @ np.diag(s) @ Vt, Z))
print("s^2 / (n - 1) :", np.round(s**2 / (len(Z) - 1), 3))

# Approximation de rang k : on ne garde que les k plus grandes valeurs singulières.
for k in range(1, 5):
    Zk = U[:, :k] @ np.diag(s[:k]) @ Vt[:k, :]
    conservee = (s[:k] ** 2).sum() / (s**2).sum() * 100
    erreur = np.linalg.norm(Z - Zk) / np.linalg.norm(Z) * 100
    print(f"k = {k} : information conservée = {conservee:.1f} % ; erreur relative = {erreur:.1f} %")

# Première fleur : valeurs réelles et approximation de rang 2.
Z2 = U[:, :2] @ np.diag(s[:2]) @ Vt[:2, :]
print("Fleur 1, réelle  :", np.round(Z[0], 3))
print("Fleur 1, rang 2  :", np.round(Z2[0], 3))
PY,
                    'explanations' => [
                        ['title' => 'Préparer le tableau', 'explanation' => 'On garde les quatre mesures, puis on centre (soustraire la moyenne) et on réduit (diviser par l’écart-type, avec ddof=1 comme scale en R) chaque colonne.', 'line_start' => 1, 'line_end' => 6],
                        ['title' => 'Calculer la SVD', 'explanation' => 'np.linalg.svd renvoie U, le vecteur s des valeurs singulières et Vt (la transposée de V). On vérifie que U diag(s) Vt redonne Z, et que s² / (n − 1) correspond aux valeurs propres de l’ACP.', 'line_start' => 8, 'line_end' => 13],
                        ['title' => 'Approximer avec k dimensions', 'explanation' => 'Pour k de 1 à 4, on reconstruit Z avec les k premières composantes. La part d’information conservée est le rapport des valeurs singulières au carré ; l’erreur relative compare la norme de Z − Zk à celle de Z.', 'line_start' => 15, 'line_end' => 20],
                        ['title' => 'Comparer une ligne', 'explanation' => 'La première fleur est reconstruite avec deux dimensions seulement : les quatre valeurs approchées restent proches des vraies.', 'line_start' => 22, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'full_matrices', 'role' => 'False renvoie la SVD compacte : U de taille n × p au lieu de n × n.', 'effect_if_increased' => 'True calcule une matrice U carrée 150 × 150, inutile ici et coûteuse sur de grands tableaux.', 'starting_value' => 'False'],
                        ['name' => 'k', 'role' => 'Nombre de dimensions conservées dans l’approximation.', 'effect_if_increased' => 'Plus d’information conservée et une erreur plus faible, mais une compression moindre.', 'starting_value' => '2 ou le k qui conserve 80 à 90 % de l’information'],
                        ['name' => 'ddof', 'role' => 'Diviseur de l’écart-type : n − ddof.', 'effect_if_increased' => 'ddof=0 change légèrement l’échelle de Z et donc les valeurs singulières, sans changer les parts d’information.', 'starting_value' => '1'],
                        ['name' => 'np.linalg.norm', 'role' => 'Norme de Frobenius d’une matrice : racine de la somme de ses éléments au carré.', 'effect_if_increased' => 'Sert à mesurer la taille de l’erreur de reconstruction.', 'starting_value' => 'Norme par défaut'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['base (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Dimensions de U, s, V : 150 4 | 4 | 4 4
Valeurs singulières : 20.853 11.67 4.676 1.757
Reconstruction exacte : TRUE
s^2 / (n - 1) : 2.918 0.914 0.147 0.021
k = 1 : information conservée = 73.0 % ; erreur relative = 52.0 %
k = 2 : information conservée = 95.8 % ; erreur relative = 20.5 %
k = 3 : information conservée = 99.5 % ; erreur relative = 7.2 %
k = 4 : information conservée = 100.0 % ; erreur relative = 0.0 %
Fleur 1, réelle  : -0.898 1.016 -1.336 -1.311
Fleur 1, rang 2  : -0.996 1.05 -1.298 -1.243
OUTPUT,
                    'code' => <<<'R'
iris_csv <- read.csv("iris.csv")
Z <- scale(as.matrix(iris_csv[, 1:4]))  # Centrer et réduire.

# Z = U diag(d) t(V) ; svd renvoie la version compacte.
decomposition <- svd(Z)
U <- decomposition$u
s <- decomposition$d
V <- decomposition$v
cat("Dimensions de U, s, V :", dim(U), "|", length(s), "|", dim(V), "\n")
cat("Valeurs singulières :", round(s, 3), "\n")
cat("Reconstruction exacte :", isTRUE(all.equal(U %*% diag(s) %*% t(V), Z, check.attributes = FALSE)), "\n")
cat("s^2 / (n - 1) :", round(s^2 / (nrow(Z) - 1), 3), "\n")

# Approximation de rang k : on ne garde que les k plus grandes valeurs singulières.
for (k in 1:4) {
  Zk <- U[, 1:k, drop = FALSE] %*% diag(s[1:k], k) %*% t(V[, 1:k, drop = FALSE])
  conservee <- sum(s[1:k]^2) / sum(s^2) * 100
  erreur <- norm(Z - Zk, "F") / norm(Z, "F") * 100
  cat(sprintf("k = %d : information conservée = %.1f %% ; erreur relative = %.1f %%\n",
              k, conservee, erreur))
}

# Première fleur : valeurs réelles et approximation de rang 2.
Z2 <- U[, 1:2] %*% diag(s[1:2]) %*% t(V[, 1:2])
cat("Fleur 1, réelle  :", round(Z[1, ], 3), "\n")
cat("Fleur 1, rang 2  :", round(Z2[1, ], 3), "\n")
R,
                    'explanations' => [
                        ['title' => 'Préparer le tableau', 'explanation' => 'scale centre et réduit chaque colonne de la matrice des quatre mesures.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Calculer la SVD', 'explanation' => 'svd renvoie u, d (les valeurs singulières) et v. On vérifie que U diag(d) t(V) redonne Z (check.attributes = FALSE ignore les noms de colonnes) et que d² / (n − 1) donne les valeurs propres de l’ACP.', 'line_start' => 4, 'line_end' => 12],
                        ['title' => 'Approximer avec k dimensions', 'explanation' => 'drop = FALSE garde une matrice même quand k = 1, et diag(s[1:k], k) force une matrice k × k. norm(…, "F") calcule la norme de Frobenius pour mesurer l’erreur relative.', 'line_start' => 14, 'line_end' => 21],
                        ['title' => 'Comparer une ligne', 'explanation' => 'La première fleur reconstruite avec deux dimensions reste proche de ses vraies valeurs centrées et réduites.', 'line_start' => 23, 'line_end' => 26],
                    ],
                    'parameters' => [
                        ['name' => 'k', 'role' => 'Nombre de dimensions conservées dans l’approximation.', 'effect_if_increased' => 'Plus d’information conservée et une erreur plus faible, mais une compression moindre.', 'starting_value' => '2 ou le k qui conserve 80 à 90 % de l’information'],
                        ['name' => 'drop = FALSE', 'role' => 'Empêche R de transformer une matrice à une colonne en simple vecteur.', 'effect_if_increased' => 'Sans lui, le produit matriciel échoue ou change de sens quand k = 1.', 'starting_value' => 'FALSE'],
                        ['name' => 'norm(…, "F")', 'role' => 'Norme de Frobenius : racine de la somme des éléments au carré.', 'effect_if_increased' => '"2" donnerait la plus grande valeur singulière, une autre mesure de taille.', 'starting_value' => '"F"'],
                        ['name' => 'nu, nv (svd)', 'role' => 'Nombre de colonnes de U et de V à calculer.', 'effect_if_increased' => 'Les réduire accélère le calcul sur de grands tableaux quand seules les premières composantes servent.', 'starting_value' => 'Défaut : min(n, p)'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'distances-similarites',
            'title' => 'Distances et similarités',
            'level' => 'debutant',
            'summary' => 'Mesurer l’écart entre deux individus (euclidienne, Manhattan, Mahalanobis, cosinus, Jaccard) et comprendre pourquoi l’échelle des variables compte.',
            'principle' => 'Beaucoup de méthodes (k plus proches voisins, k-means, classification hiérarchique, détection d’anomalies) reposent sur une distance entre individus. La distance euclidienne est la longueur à vol d’oiseau : racine de la somme des écarts au carré. La distance de Manhattan additionne les écarts absolus, comme un trajet dans un quadrillage de rues ; elle est moins sensible à un grand écart isolé. La distance de Mahalanobis tient compte des variances et des corrélations des variables : un écart dans une direction où les données varient peu compte davantage. La similarité cosinus mesure l’angle entre deux vecteurs, sans tenir compte de leur longueur : elle est utile pour des profils (textes, paniers). Pour des données binaires (présent ou absent), l’indice de Jaccard rapporte le nombre de caractéristiques communes au nombre de caractéristiques présentes chez l’un ou l’autre. Enfin, une distance mélange des variables d’unités différentes : sans mise à l’échelle, la variable aux plus grands nombres décide seule.',
            'when_to_use' => [
                'Avant un k-means, un k plus proches voisins ou une CAH, pour choisir une distance adaptée au type des variables.',
                'Pour repérer les individus les plus proches d’un individu donné (recommandation, recherche de doublons).',
                'Pour détecter des observations atypiques, avec la distance de Mahalanobis au centre du nuage.',
            ],
            'when_to_avoid' => [
                'Sur des variables d’unités différentes sans mise à l’échelle préalable : la distance euclidienne n’a alors pas de sens.',
                'La distance de Mahalanobis avec plus de variables que d’individus, ou des variables colinéaires : la covariance n’est pas inversible.',
                'L’indice de Jaccard sur des variables quantitatives, ou la distance euclidienne sur des catégories codées 1, 2, 3 : choisissez une distance adaptée au type (Gower pour les données mixtes).',
            ],
            'result_reading' => 'Entre la fleur 1 (setosa) et la fleur 51 (versicolor), la distance euclidienne vaut 4,004 et la distance de Manhattan 6,7 : la seconde est toujours au moins aussi grande, car elle additionne les écarts sans les combiner. La distance cosinus est faible (0,0716) : les deux fleurs ont des profils de proportions assez proches, même si leurs tailles diffèrent. La distance de Mahalanobis (2,474) exprime l’écart en tenant compte des variances et corrélations des quatre mesures. Les deux clients ont 2 produits en commun sur 4 produits achetés par l’un ou l’autre : la similarité de Jaccard vaut 0,5, la distance aussi. Sur les données brutes, A semble bien plus proche de B (501,2) que de C (3 000) : seul le revenu, exprimé en euros, compte. Après division par les écarts-types (12 ans, 8 000 euros), A est proche de C (0,56) et loin de B (2,92), qui a 35 ans de plus : la conclusion s’inverse. Python et R donnent les mêmes valeurs.',
            'report_sentence' => null,
            'common_errors' => [
                'Calculer une distance euclidienne sur des variables non mises à l’échelle (âge en années et revenu en euros) : la variable aux plus grands nombres domine.',
                'Oublier que mahalanobis() en R renvoie la distance au carré : prenez la racine pour la comparer à SciPy.',
                'Confondre similarité et distance : la distance cosinus de SciPy vaut 1 − similarité, et la distance de Jaccard vaut 1 − indice.',
                'Utiliser la distance de Mahalanobis avec une covariance estimée sur un échantillon contenant les valeurs aberrantes que l’on cherche à détecter.',
                'Appliquer Jaccard à des données où l’absence commune est informative (deux patients sans symptôme) : l’indice ignore les doubles zéros.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => 'neighbors',
            'taxonomies' => ['domaine-mathematiques', 'etape-explorer', 'outil-scipy', 'outil-numpy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
Euclidienne : 4.004
Manhattan   : 6.7
Cosinus (1 - similarité) : 0.0716
Mahalanobis : 2.474
Jaccard : distance = 0.5
Distances brutes (A, B, C) :
[[   0.   501.2 3000. ]
 [ 501.2    0.  2500.2]
 [3000.  2500.2    0. ]]
Distances après mise à l'échelle :
[[0.   2.92 0.56]
 [2.92 0.   2.52]
 [0.56 2.52 0.  ]]
OUTPUT,
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
from scipy.spatial import distance

iris = pd.read_csv("iris.csv")
X = iris.drop(columns="espece").to_numpy()
a, b = X[0], X[50]  # Fleur 1 (setosa) et fleur 51 (versicolor).
print("Euclidienne :", round(distance.euclidean(a, b), 3))
print("Manhattan   :", round(distance.cityblock(a, b), 3))
print("Cosinus (1 - similarité) :", round(distance.cosine(a, b), 4))
VI = np.linalg.inv(np.cov(X, rowvar=False))  # Inverse de la covariance.
print("Mahalanobis :", round(distance.mahalanobis(a, b, VI), 3))

# Jaccard : produits achetés (1) ou non (0) par deux clients.
client1 = np.array([1, 1, 0, 1, 0, 0], dtype=bool)
client2 = np.array([1, 0, 0, 1, 1, 0], dtype=bool)
print("Jaccard : distance =", round(distance.jaccard(client1, client2), 3))

# Mise à l'échelle : âge (années) et revenu annuel (euros) de trois clients.
clients = np.array([[25, 30000], [60, 30500], [30, 33000]], dtype=float)
print("Distances brutes (A, B, C) :")
print(np.round(distance.squareform(distance.pdist(clients)), 1))
echelle = np.array([12, 8000])  # Écarts-types de l'âge et du revenu dans la clientèle.
print("Distances après mise à l'échelle :")
print(np.round(distance.squareform(distance.pdist(clients / echelle)), 2))
PY,
                    'explanations' => [
                        ['title' => 'Distances entre deux fleurs', 'explanation' => 'Le module scipy.spatial.distance fournit une fonction par distance : euclidean, cityblock (Manhattan) et cosine (qui renvoie 1 − similarité cosinus).', 'line_start' => 1, 'line_end' => 10],
                        ['title' => 'Distance de Mahalanobis', 'explanation' => 'mahalanobis attend l’inverse de la matrice de covariance des variables, calculée ici sur les 150 fleurs avec np.cov (rowvar=False : les variables sont en colonnes).', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Indice de Jaccard', 'explanation' => 'Pour des données binaires, jaccard renvoie 1 − (caractéristiques communes / caractéristiques présentes chez au moins l’un des deux).', 'line_start' => 14, 'line_end' => 17],
                        ['title' => 'Effet de la mise à l’échelle', 'explanation' => 'pdist calcule toutes les distances deux à deux et squareform les range dans une matrice carrée. On compare les distances brutes à celles obtenues après division de chaque variable par son écart-type dans la clientèle.', 'line_start' => 19, 'line_end' => 25],
                    ],
                    'parameters' => [
                        ['name' => 'VI', 'role' => 'Inverse de la matrice de covariance utilisée par la distance de Mahalanobis.', 'effect_if_increased' => 'Une covariance estimée sur un sous-groupe (par exemple une seule espèce) change complètement les distances.', 'starting_value' => 'np.linalg.inv(np.cov(X, rowvar=False))'],
                        ['name' => 'metric (pdist)', 'role' => 'Distance utilisée par pdist : "euclidean" par défaut, ou "cityblock", "cosine", "jaccard", "mahalanobis".', 'effect_if_increased' => 'Changer de métrique change le classement des voisins.', 'starting_value' => '"euclidean"'],
                        ['name' => 'echelle', 'role' => 'Valeurs par lesquelles on divise chaque variable avant de calculer les distances.', 'effect_if_increased' => 'Diviser une variable par un nombre plus grand réduit son poids dans la distance.', 'starting_value' => 'Écarts-types des variables (standardisation)'],
                        ['name' => 'dtype=bool', 'role' => 'Indique que les vecteurs sont binaires, ce qu’attend jaccard.', 'effect_if_increased' => 'Avec des nombres quelconques, jaccard compte les positions non nulles qui diffèrent.', 'starting_value' => 'bool'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Euclidienne : 4.004
Manhattan   : 6.7
Cosinus (1 - similarité) : 0.0716
Mahalanobis : 2.474
Jaccard : distance = 0.5
Distances brutes (A, B, C) :
       A      B
B  501.2
C 3000.0 2500.2
Distances après mise à l'échelle :
     A    B
B 2.92
C 0.56 2.52
OUTPUT,
                    'code' => <<<'R'
iris_csv <- read.csv("iris.csv")
X <- as.matrix(iris_csv[, 1:4])
a <- X[1, ]   # Fleur 1 (setosa).
b <- X[51, ]  # Fleur 51 (versicolor).
cat("Euclidienne :", round(as.numeric(dist(rbind(a, b), method = "euclidean")), 3), "\n")
cat("Manhattan   :", round(as.numeric(dist(rbind(a, b), method = "manhattan")), 3), "\n")
cosinus <- sum(a * b) / (sqrt(sum(a^2)) * sqrt(sum(b^2)))
cat("Cosinus (1 - similarité) :", round(1 - cosinus, 4), "\n")
# mahalanobis() renvoie la distance AU CARRÉ : on prend la racine.
cat("Mahalanobis :", round(sqrt(mahalanobis(a, b, cov(X))), 3), "\n")

# Jaccard : produits achetés (1) ou non (0) par deux clients.
client1 <- c(1, 1, 0, 1, 0, 0)
client2 <- c(1, 0, 0, 1, 1, 0)
cat("Jaccard : distance =", round(as.numeric(dist(rbind(client1, client2), method = "binary")), 3), "\n")

# Mise à l'échelle : âge (années) et revenu annuel (euros) de trois clients.
clients <- matrix(c(25, 30000, 60, 30500, 30, 33000), ncol = 2, byrow = TRUE,
                  dimnames = list(c("A", "B", "C"), c("age", "revenu")))
cat("Distances brutes (A, B, C) :\n")
print(round(dist(clients), 1))
echelle <- c(12, 8000)  # Écarts-types de l'âge et du revenu dans la clientèle.
cat("Distances après mise à l'échelle :\n")
print(round(dist(sweep(clients, 2, echelle, "/")), 2))
R,
                    'explanations' => [
                        ['title' => 'Distances entre deux fleurs', 'explanation' => 'dist calcule les distances entre les lignes d’une matrice ; rbind(a, b) empile les deux fleurs. La similarité cosinus, absente de dist, se calcule à la main : produit scalaire divisé par le produit des normes.', 'line_start' => 1, 'line_end' => 8],
                        ['title' => 'Distance de Mahalanobis', 'explanation' => 'mahalanobis(x, centre, covariance) renvoie le carré de la distance ; sqrt la ramène à la même échelle que SciPy.', 'line_start' => 9, 'line_end' => 10],
                        ['title' => 'Indice de Jaccard', 'explanation' => 'method = "binary" de dist calcule exactement la distance de Jaccard : proportion de désaccords parmi les positions où au moins un des deux vaut 1.', 'line_start' => 12, 'line_end' => 15],
                        ['title' => 'Effet de la mise à l’échelle', 'explanation' => 'dist affiche le triangle inférieur des distances deux à deux. sweep divise chaque colonne par son écart-type avant de recalculer les distances.', 'line_start' => 17, 'line_end' => 24],
                    ],
                    'parameters' => [
                        ['name' => 'method (dist)', 'role' => 'Distance utilisée : "euclidean" (défaut), "manhattan", "maximum", "binary", "minkowski", "canberra".', 'effect_if_increased' => 'Changer de méthode change le classement des voisins.', 'starting_value' => '"euclidean"'],
                        ['name' => 'cov (mahalanobis)', 'role' => 'Matrice de covariance de référence pour la distance de Mahalanobis.', 'effect_if_increased' => 'Une covariance estimée sur un sous-groupe change complètement les distances.', 'starting_value' => 'cov(X)'],
                        ['name' => 'echelle', 'role' => 'Valeurs par lesquelles on divise chaque variable avant de calculer les distances.', 'effect_if_increased' => 'Diviser une variable par un nombre plus grand réduit son poids dans la distance.', 'starting_value' => 'Écarts-types des variables, ou scale()'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'lois-probabilite',
            'title' => 'Lois de probabilité : normale, binomiale, Poisson et les autres',
            'level' => 'debutant',
            'summary' => 'Calculer des probabilités, des quantiles et simuler des tirages avec les lois les plus utilisées en statistique.',
            'principle' => 'Une loi de probabilité décrit les valeurs que peut prendre une variable aléatoire et leurs chances d’apparaître. Une loi discrète (binomiale, Poisson) donne la probabilité de chaque valeur entière ; une loi continue (normale, exponentielle) a une densité, et la probabilité d’un intervalle est l’aire sous la courbe. La fonction de répartition donne P(X ≤ x), la probabilité d’être en dessous d’une valeur ; le quantile fait l’inverse et renvoie la valeur sous laquelle se trouve une proportion donnée. La loi normale décrit des mesures symétriques autour d’une moyenne (tailles, erreurs de mesure) ; la binomiale compte les succès parmi n essais indépendants de même probabilité p ; la loi de Poisson compte des événements rares sur une période (appels, pannes), avec une moyenne égale à sa variance. Les lois de Student, du khi-deux et de Fisher servent surtout de référence pour les tests. Enfin, simuler des tirages avec une graine fixe permet de vérifier un calcul ou d’explorer une situation sans formule.',
            'when_to_use' => [
                'Calculer la probabilité d’un événement sous une hypothèse de loi (dépasser un seuil, observer au moins k événements).',
                'Trouver les valeurs critiques d’un test ou les bornes d’un intervalle de confiance (quantiles de la normale ou de Student).',
                'Simuler des données réalistes pour tester une méthode, ou choisir un modèle adapté au type de variable (GLM de Poisson pour des comptages).',
            ],
            'when_to_avoid' => [
                'Supposer une loi normale pour des comptages faibles, des durées ou des montants très asymétriques sans vérifier la forme de la distribution.',
                'Utiliser la loi de Poisson quand la variance des comptages dépasse nettement leur moyenne (surdispersion) : préférez la binomiale négative.',
                'Utiliser la binomiale quand les essais ne sont pas indépendants ou que la probabilité de succès change d’un essai à l’autre.',
            ],
            'result_reading' => 'Pour des tailles de moyenne 170 cm et d’écart-type 10 cm, 84,13 % des adultes mesurent moins de 180 cm et 68,27 % sont entre 160 et 180 cm (la règle « moyenne plus ou moins un écart-type »). Le quantile à 97,5 % vaut 189,6 cm : seuls 2,5 % des adultes dépassent cette taille. Sur 20 lancers, obtenir exactement 10 piles n’a que 17,62 % de chances, et 5 piles ou moins 2,07 %. Avec 3 appels par heure en moyenne, une heure sans appel arrive avec une probabilité de 4,98 % et 6 appels ou plus avec 8,39 %. Les quantiles 2,228 (Student, 10 ddl) et 7,815 (khi-deux, 3 ddl) sont les seuils de tests au risque de 5 %. La simulation de 10 000 heures donne une moyenne et une variance proches de 3 : 3,01 et 3,046 en Python, 2,989 et 3,058 en R (les générateurs aléatoires des deux langages diffèrent). Le graphique oppose la courbe de densité de la normale aux barres des deux lois discrètes ; les points simulés tombent sur les barres théoriques de la loi de Poisson.',
            'report_sentence' => null,
            'common_errors' => [
                'Lire la densité d’une loi continue comme une probabilité : pour une loi continue, P(X = x) vaut 0, seule l’aire d’un intervalle a un sens.',
                'Confondre P(X ≤ k) et P(X < k) pour une loi discrète : P(X ≥ 6) se calcule avec sf(5) en Python ou ppois(5, lower.tail = FALSE) en R.',
                'Confondre les paramétrages : scale est l’écart-type en Python (norm) et la moyenne pour expon, alors que R utilise sd et rate = 1 / moyenne.',
                'Simuler sans fixer de graine, puis ne plus pouvoir reproduire un résultat.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => null,
            'taxonomies' => ['domaine-mathematiques', 'objectif-decrire', 'etape-explorer', 'outil-scipy', 'outil-numpy', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
Normale : P(X <= 180) = 0.8413
Normale : P(160 < X < 180) = 0.6827
Normale : quantile à 97,5 % = 189.6
Binomiale : P(X = 10) = 0.1762
Binomiale : P(X <= 5) = 0.0207
Poisson : P(X = 0) = 0.0498
Poisson : P(X >= 6) = 0.0839
Exponentielle (moyenne 2) : P(X > 5) = 0.0821
Student (10 ddl) : quantile à 97,5 % = 2.228
Khi-deux (3 ddl) : quantile à 95 % = 7.815
Simulation Poisson : moyenne = 3.01 ; variance = 3.046
OUTPUT,
                    'figure' => 'lois-probabilite-py.png',
                    'figure_alt' => 'Trois panneaux : la courbe en cloche de la loi normale de moyenne 170 et d’écart-type 10, les barres de la loi binomiale à 20 essais centrées sur 10, et les barres de la loi de Poisson de moyenne 3 avec les fréquences simulées en points, qui tombent sur les barres.',
                    'code' => <<<'PY'
import numpy as np
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from scipy import stats

# Loi normale : taille d'adultes, moyenne 170 cm, écart-type 10 cm.
print("Normale : P(X <= 180) =", round(stats.norm.cdf(180, loc=170, scale=10), 4))
print("Normale : P(160 < X < 180) =", round(stats.norm.cdf(180, 170, 10) - stats.norm.cdf(160, 170, 10), 4))
print("Normale : quantile à 97,5 % =", round(stats.norm.ppf(0.975, loc=170, scale=10), 2))
# Loi binomiale : nombre de piles sur 20 lancers d'une pièce équilibrée.
print("Binomiale : P(X = 10) =", round(stats.binom.pmf(10, n=20, p=0.5), 4))
print("Binomiale : P(X <= 5) =", round(stats.binom.cdf(5, n=20, p=0.5), 4))
# Loi de Poisson : 3 appels par heure en moyenne.
print("Poisson : P(X = 0) =", round(stats.poisson.pmf(0, mu=3), 4))
print("Poisson : P(X >= 6) =", round(stats.poisson.sf(5, mu=3), 4))
# Autres lois utiles.
print("Exponentielle (moyenne 2) : P(X > 5) =", round(stats.expon.sf(5, scale=2), 4))
print("Student (10 ddl) : quantile à 97,5 % =", round(stats.t.ppf(0.975, df=10), 3))
print("Khi-deux (3 ddl) : quantile à 95 % =", round(stats.chi2.ppf(0.95, df=3), 3))

# Simulation : 10 000 heures d'appels.
rng = np.random.default_rng(42)
tirages = rng.poisson(lam=3, size=10000)
print("Simulation Poisson : moyenne =", round(tirages.mean(), 3), "; variance =", round(tirages.var(ddof=1), 3))

fig, axes = plt.subplots(1, 3, figsize=(12, 3.8))
x = np.linspace(130, 210, 300)
axes[0].plot(x, stats.norm.pdf(x, 170, 10), color="#0891b2", linewidth=2)
axes[0].set_title("Normale (170 ; 10) : une densité")
axes[0].set_xlabel("Taille (cm)")
k = np.arange(0, 21)
axes[1].bar(k, stats.binom.pmf(k, 20, 0.5), color="#047857")
axes[1].set_title("Binomiale (20 ; 0,5) : des barres")
axes[1].set_xlabel("Nombre de piles")
k = np.arange(0, 13)
axes[2].bar(k, stats.poisson.pmf(k, 3), color="#c2410c", alpha=0.8, label="Théorie")
axes[2].plot(k, np.bincount(tirages, minlength=13)[:13] / len(tirages), "o", color="#6366f1", label="Simulation")
axes[2].set_title("Poisson (3) : théorie et simulation")
axes[2].set_xlabel("Appels par heure")
axes[2].legend()
axes[0].set_ylabel("Densité ou probabilité")
fig.suptitle("Une loi continue se lit en surface, une loi discrète en hauteur de barre", y=1.03)
plt.savefig("lois-probabilite-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Importer les outils', 'explanation' => 'scipy.stats contient un objet par loi (norm, binom, poisson, expon, t, chi2) ; matplotlib est réglé en mode Agg pour écrire l’image dans un fichier.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Probabilités et quantiles', 'explanation' => 'Chaque loi offre les mêmes méthodes : pdf (densité, loi continue) ou pmf (probabilité d’une valeur, loi discrète), cdf (P(X ≤ x)), sf (P(X > x), soit 1 − cdf) et ppf (quantile, l’inverse de cdf).', 'line_start' => 7, 'line_end' => 20],
                        ['title' => 'Simuler des tirages', 'explanation' => 'default_rng(42) crée un générateur reproductible ; rng.poisson tire 10 000 comptages, dont la moyenne et la variance doivent être proches de 3.', 'line_start' => 22, 'line_end' => 25],
                        ['title' => 'Tracer les trois lois', 'explanation' => 'La loi normale est tracée en courbe (densité continue), les lois binomiale et de Poisson en barres. np.bincount compte les tirages simulés de chaque valeur, affichés en points sur les barres théoriques.', 'line_start' => 27, 'line_end' => 44],
                    ],
                    'parameters' => [
                        ['name' => 'loc, scale (norm)', 'role' => 'Moyenne et écart-type de la loi normale.', 'effect_if_increased' => 'Un loc plus grand décale la courbe ; un scale plus grand l’étale et l’aplatit.', 'starting_value' => 'loc=0, scale=1 (loi normale centrée réduite)'],
                        ['name' => 'n, p (binom)', 'role' => 'Nombre d’essais et probabilité de succès à chaque essai.', 'effect_if_increased' => 'Un n plus grand rend la loi plus symétrique et proche de la normale.', 'starting_value' => 'Selon le problème'],
                        ['name' => 'mu (poisson) et lam (rng.poisson)', 'role' => 'Nombre moyen d’événements par période, égal aussi à la variance.', 'effect_if_increased' => 'La loi se décale vers la droite et devient plus symétrique.', 'starting_value' => 'La moyenne observée des comptages'],
                        ['name' => 'scale (expon)', 'role' => 'Moyenne de la loi exponentielle (durée moyenne entre deux événements).', 'effect_if_increased' => 'Des durées plus longues : P(X > 5) augmente.', 'starting_value' => '1'],
                        ['name' => 'df (t, chi2)', 'role' => 'Degrés de liberté des lois de Student et du khi-deux.', 'effect_if_increased' => 'Pour Student, le quantile se rapproche de celui de la normale (1,96).', 'starting_value' => 'Fixé par le test'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats et graphics (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Normale : P(X <= 180) = 0.8413
Normale : P(160 < X < 180) = 0.6827
Normale : quantile à 97,5 % = 189.6
Binomiale : P(X = 10) = 0.1762
Binomiale : P(X <= 5) = 0.0207
Poisson : P(X = 0) = 0.0498
Poisson : P(X >= 6) = 0.0839
Exponentielle (moyenne 2) : P(X > 5) = 0.0821
Student (10 ddl) : quantile à 97,5 % = 2.228
Khi-deux (3 ddl) : quantile à 95 % = 7.815
Simulation Poisson : moyenne = 2.989 ; variance = 3.058
OUTPUT,
                    'figure' => 'lois-probabilite-r.png',
                    'figure_alt' => 'Trois panneaux : la courbe en cloche de la loi normale de moyenne 170 et d’écart-type 10, les barres de la loi binomiale à 20 essais centrées sur 10, et les barres de la loi de Poisson de moyenne 3 avec les fréquences simulées en points, qui tombent sur les barres.',
                    'code' => <<<'R'
# Loi normale : taille d'adultes, moyenne 170 cm, écart-type 10 cm.
cat("Normale : P(X <= 180) =", round(pnorm(180, mean = 170, sd = 10), 4), "\n")
cat("Normale : P(160 < X < 180) =", round(pnorm(180, 170, 10) - pnorm(160, 170, 10), 4), "\n")
cat("Normale : quantile à 97,5 % =", round(qnorm(0.975, mean = 170, sd = 10), 2), "\n")
# Loi binomiale : nombre de piles sur 20 lancers d'une pièce équilibrée.
cat("Binomiale : P(X = 10) =", round(dbinom(10, size = 20, prob = 0.5), 4), "\n")
cat("Binomiale : P(X <= 5) =", round(pbinom(5, size = 20, prob = 0.5), 4), "\n")
# Loi de Poisson : 3 appels par heure en moyenne.
cat("Poisson : P(X = 0) =", round(dpois(0, lambda = 3), 4), "\n")
cat("Poisson : P(X >= 6) =", round(ppois(5, lambda = 3, lower.tail = FALSE), 4), "\n")
# Autres lois utiles.
cat("Exponentielle (moyenne 2) : P(X > 5) =", round(pexp(5, rate = 1 / 2, lower.tail = FALSE), 4), "\n")
cat("Student (10 ddl) : quantile à 97,5 % =", round(qt(0.975, df = 10), 3), "\n")
cat("Khi-deux (3 ddl) : quantile à 95 % =", round(qchisq(0.95, df = 3), 3), "\n")

# Simulation : 10 000 heures d'appels.
set.seed(42)
tirages <- rpois(10000, lambda = 3)
cat("Simulation Poisson : moyenne =", round(mean(tirages), 3), "; variance =", round(var(tirages), 3), "\n")

png("lois-probabilite-r.png", width = 1200, height = 420, res = 110)
par(mfrow = c(1, 3), oma = c(0, 0, 2, 0))
curve(dnorm(x, 170, 10), from = 130, to = 210, col = "#0891b2", lwd = 2,
      main = "Normale (170 ; 10) : une densité", xlab = "Taille (cm)", ylab = "Densité ou probabilité")
barplot(dbinom(0:20, 20, 0.5), names.arg = 0:20, col = "#047857", border = NA,
        main = "Binomiale (20 ; 0,5) : des barres", xlab = "Nombre de piles")
positions <- barplot(dpois(0:12, 3), names.arg = 0:12, col = "#c2410c", border = NA, ylim = c(0, 0.25),
                     main = "Poisson (3) : théorie et simulation", xlab = "Appels par heure")
points(positions, tabulate(tirages + 1, nbins = 13) / length(tirages), pch = 19, col = "#6366f1")
legend("topright", legend = c("Théorie", "Simulation"), fill = c("#c2410c", NA),
       border = NA, pch = c(NA, 19), col = c(NA, "#6366f1"), bty = "n")
mtext("Une loi continue se lit en surface, une loi discrète en hauteur de barre", outer = TRUE, cex = 1.1)
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Probabilités et quantiles', 'explanation' => 'R nomme les fonctions par un préfixe suivi du nom de la loi : d (densité ou probabilité d’une valeur), p (P(X ≤ x)), q (quantile) et r (tirage). lower.tail = FALSE donne P(X > x).', 'line_start' => 1, 'line_end' => 14],
                        ['title' => 'Simuler des tirages', 'explanation' => 'set.seed(42) rend la simulation reproductible ; rpois tire 10 000 comptages. Le générateur de R diffère de celui de NumPy, d’où des chiffres légèrement différents.', 'line_start' => 16, 'line_end' => 19],
                        ['title' => 'Tracer les trois lois', 'explanation' => 'png ouvre le fichier image et par(mfrow = c(1, 3)) le découpe en trois panneaux. curve trace la densité normale, barplot les probabilités des deux lois discrètes ; tabulate compte les tirages simulés, ajoutés en points.', 'line_start' => 21, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'mean, sd (norm)', 'role' => 'Moyenne et écart-type de la loi normale.', 'effect_if_increased' => 'Une moyenne plus grande décale la courbe ; un sd plus grand l’étale et l’aplatit.', 'starting_value' => 'mean = 0, sd = 1'],
                        ['name' => 'size, prob (binom)', 'role' => 'Nombre d’essais et probabilité de succès à chaque essai.', 'effect_if_increased' => 'Un size plus grand rend la loi plus symétrique et proche de la normale.', 'starting_value' => 'Selon le problème'],
                        ['name' => 'lambda (pois)', 'role' => 'Nombre moyen d’événements par période, égal aussi à la variance.', 'effect_if_increased' => 'La loi se décale vers la droite et devient plus symétrique.', 'starting_value' => 'La moyenne observée des comptages'],
                        ['name' => 'rate (exp)', 'role' => 'Taux de la loi exponentielle, égal à 1 / moyenne.', 'effect_if_increased' => 'Un taux plus grand donne des durées plus courtes.', 'starting_value' => '1'],
                        ['name' => 'lower.tail', 'role' => 'TRUE renvoie P(X ≤ x), FALSE renvoie P(X > x).', 'effect_if_increased' => 'FALSE est plus précis que 1 − p(…) pour de très petites probabilités.', 'starting_value' => 'TRUE'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'loi-grands-nombres-tcl',
            'title' => 'Loi des grands nombres et théorème central limite',
            'level' => 'debutant',
            'summary' => 'Voir par simulation pourquoi une moyenne se stabilise quand l’échantillon grandit et pourquoi sa distribution devient normale.',
            'principle' => 'La loi des grands nombres dit que la moyenne d’un échantillon se rapproche de la vraie moyenne (l’espérance) quand le nombre d’observations augmente : c’est ce qui justifie d’estimer une moyenne à partir de données. Le théorème central limite (TCL) va plus loin : si l’on répète l’expérience un grand nombre de fois, les moyennes obtenues suivent approximativement une loi normale, quelle que soit la forme de la distribution de départ, pourvu que sa variance soit finie. L’écart-type de cette moyenne, appelé erreur standard, vaut l’écart-type des données divisé par la racine de n : pour diviser l’incertitude par deux, il faut quatre fois plus d’observations. Ce résultat explique pourquoi les tests t et les intervalles de confiance fonctionnent sur des données non normales dès que l’échantillon est assez grand. La vitesse de convergence dépend de l’asymétrie des données : une trentaine d’observations suffit souvent, davantage si la distribution est très asymétrique.',
            'when_to_use' => [
                'Pour justifier l’usage d’un test t ou d’un intervalle de confiance sur une variable non normale mais avec un échantillon de taille suffisante.',
                'Pour comprendre l’erreur standard et le lien entre taille d’échantillon et précision d’une estimation.',
                'Pour vérifier par simulation qu’une méthode se comporte bien dans une situation donnée.',
            ],
            'when_to_avoid' => [
                'Sur de petits échantillons issus d’une distribution très asymétrique ou à queues lourdes : la normalité de la moyenne n’est pas encore atteinte.',
                'Pour des lois sans variance finie (comme la loi de Cauchy) : le TCL ne s’applique pas et la moyenne ne se stabilise pas.',
                'Pour des observations dépendantes (séries temporelles, grappes) : l’erreur standard en σ / √n sous-estime l’incertitude.',
            ],
            'result_reading' => 'Les tirages suivent une loi exponentielle d’espérance 1, très asymétrique (asymétrie théorique 2). La loi des grands nombres se voit dans les premières lignes : avec 10 tirages, la moyenne vaut 1,460 en Python (0,575 en R), loin de 1 ; avec 10 000 tirages, elle vaut 0,989 (1,007 en R). Pour le TCL, la moyenne des 5 000 moyennes reste proche de 1 pour toutes les tailles. Leur écart-type suit la théorie 1 / √n : environ 1 pour n = 1, 0,453 (0,455 en R) pour 0,447 attendu avec n = 5, et 0,182 (0,178) pour 0,183 avec n = 30. L’asymétrie passe d’environ 2 à 0,9 puis à 0,3 : la distribution se rapproche de la symétrie. Sur le graphique, l’histogramme pour n = 1 est très asymétrique, celui pour n = 5 encore décalé, et celui pour n = 30 épouse presque la courbe normale. Les chiffres exacts diffèrent entre Python et R, car leurs générateurs aléatoires ne produisent pas les mêmes tirages, mais l’ordre de grandeur est identique.',
            'report_sentence' => null,
            'common_errors' => [
                'Croire que le TCL rend les données elles-mêmes normales : c’est la distribution de la moyenne qui devient normale, pas celle des observations.',
                'Appliquer la règle « n ≥ 30 » sans regarder l’asymétrie : avec n = 30, l’asymétrie des moyennes vaut encore 0,3 ici.',
                'Confondre l’écart-type des données (dispersion des individus) et l’erreur standard (précision de la moyenne).',
                'Penser que la loi des grands nombres « compense » les écarts passés (erreur du joueur) : elle dilue les écarts, elle ne les corrige pas.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => null,
            'taxonomies' => ['domaine-mathematiques', 'domaine-statistique', 'etape-interpreter', 'outil-numpy', 'outil-scipy', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'scipy', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'SciPy 1.17.1', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
LGN : moyenne des 10 premiers tirages = 1.460
LGN : moyenne des 100 premiers tirages = 0.899
LGN : moyenne des 1000 premiers tirages = 1.014
LGN : moyenne des 10000 premiers tirages = 0.989
TCL n =  1 : moyenne = 1.017 ; écart-type = 1.019 (théorie 1.000) ; asymétrie = 2.08
TCL n =  5 : moyenne = 1.004 ; écart-type = 0.453 (théorie 0.447) ; asymétrie = 0.93
TCL n = 30 : moyenne = 0.998 ; écart-type = 0.182 (théorie 0.183) ; asymétrie = 0.30
OUTPUT,
                    'figure' => 'loi-grands-nombres-tcl-py.png',
                    'figure_alt' => 'Trois histogrammes des moyennes d’échantillons de taille 1, 5 et 30 tirés d’une loi exponentielle, avec la courbe normale théorique en orange : très asymétrique pour n = 1, encore décalé pour n = 5, presque superposé à la courbe pour n = 30.',
                    'code' => <<<'PY'
import numpy as np
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from scipy import stats

rng = np.random.default_rng(42)

# Loi des grands nombres : loi exponentielle d'espérance 1, très asymétrique.
tirages = rng.exponential(scale=1.0, size=10000)
for n in [10, 100, 1000, 10000]:
    print(f"LGN : moyenne des {n} premiers tirages = {tirages[:n].mean():.3f}")

# Théorème central limite : 5 000 échantillons de taille n, une moyenne par échantillon.
fig, axes = plt.subplots(1, 3, figsize=(12, 3.8))
for ax, n in zip(axes, [1, 5, 30]):
    moyennes = rng.exponential(scale=1.0, size=(5000, n)).mean(axis=1)
    print(f"TCL n = {n:>2} : moyenne = {moyennes.mean():.3f} ; écart-type = {moyennes.std(ddof=1):.3f}"
          f" (théorie {1 / np.sqrt(n):.3f}) ; asymétrie = {stats.skew(moyennes):.2f}")
    ax.hist(moyennes, bins=40, density=True, color="#0891b2", alpha=0.7)
    grille = np.linspace(moyennes.min(), moyennes.max(), 200)
    ax.plot(grille, stats.norm.pdf(grille, 1, 1 / np.sqrt(n)), color="#c2410c", linewidth=2)
    ax.set_title(f"Moyennes d'échantillons de taille {n}")
    ax.set_xlabel("Moyenne de l'échantillon")
axes[0].set_ylabel("Densité")
fig.suptitle("Avec n = 30, les moyennes suivent déjà presque la loi normale (courbe orange)", y=1.03)
plt.savefig("loi-grands-nombres-tcl-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Préparer le générateur', 'explanation' => 'On importe NumPy, SciPy et matplotlib (en mode Agg pour écrire un fichier), puis on crée un générateur aléatoire de graine 42.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Loi des grands nombres', 'explanation' => 'On tire 10 000 valeurs d’une loi exponentielle d’espérance 1, puis on calcule la moyenne des 10, 100, 1 000 et 10 000 premières : elle se rapproche de 1.', 'line_start' => 9, 'line_end' => 12],
                        ['title' => 'Théorème central limite', 'explanation' => 'Pour chaque taille n, on tire une matrice de 5 000 lignes et n colonnes : chaque ligne est un échantillon, mean(axis=1) donne sa moyenne. On compare l’écart-type des moyennes à la théorie 1 / √n et on mesure l’asymétrie avec stats.skew.', 'line_start' => 14, 'line_end' => 19],
                        ['title' => 'Tracer les histogrammes', 'explanation' => 'hist(density=True) met l’histogramme à l’échelle d’une densité, ce qui permet de superposer la courbe normale de moyenne 1 et d’écart-type 1 / √n prévue par le TCL.', 'line_start' => 20, 'line_end' => 27],
                    ],
                    'parameters' => [
                        ['name' => 'scale (exponential)', 'role' => 'Espérance de la loi exponentielle simulée (ici aussi son écart-type).', 'effect_if_increased' => 'Toutes les moyennes et écarts-types sont multipliés d’autant, sans changer la forme.', 'starting_value' => '1.0'],
                        ['name' => 'size=(5000, n)', 'role' => 'Nombre d’échantillons simulés (5 000) et taille de chaque échantillon (n).', 'effect_if_increased' => 'Plus d’échantillons donnent un histogramme plus lisse ; un n plus grand rapproche la distribution de la normale.', 'starting_value' => '5000 échantillons, n = 1, 5, 30'],
                        ['name' => 'bins', 'role' => 'Nombre de classes de l’histogramme.', 'effect_if_increased' => 'Plus de classes montrent plus de détails mais un histogramme plus irrégulier.', 'starting_value' => '40'],
                        ['name' => 'default_rng(42)', 'role' => 'Graine du générateur aléatoire, pour des résultats reproductibles.', 'effect_if_increased' => 'Une autre graine donne d’autres chiffres, avec les mêmes conclusions.', 'starting_value' => '42'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['stats et graphics (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
LGN : moyenne des 10 premiers tirages = 0.575
LGN : moyenne des 100 premiers tirages = 1.124
LGN : moyenne des 1000 premiers tirages = 1.078
LGN : moyenne des 10000 premiers tirages = 1.007
TCL n =  1 : moyenne = 1.004 ; écart-type = 1.003 (théorie 1.000) ; asymétrie = 1.99
TCL n =  5 : moyenne = 0.992 ; écart-type = 0.455 (théorie 0.447) ; asymétrie = 0.91
TCL n = 30 : moyenne = 1.000 ; écart-type = 0.178 (théorie 0.183) ; asymétrie = 0.29
OUTPUT,
                    'figure' => 'loi-grands-nombres-tcl-r.png',
                    'figure_alt' => 'Trois histogrammes des moyennes d’échantillons de taille 1, 5 et 30 tirés d’une loi exponentielle, avec la courbe normale théorique en orange : très asymétrique pour n = 1, encore décalé pour n = 5, presque superposé à la courbe pour n = 30.',
                    'code' => <<<'R'
set.seed(42)
asymetrie <- function(x) mean((x - mean(x))^3) / mean((x - mean(x))^2)^1.5

# Loi des grands nombres : loi exponentielle d'espérance 1, très asymétrique.
tirages <- rexp(10000, rate = 1)
for (n in c(10, 100, 1000, 10000)) {
  cat(sprintf("LGN : moyenne des %d premiers tirages = %.3f\n", n, mean(tirages[1:n])))
}

# Théorème central limite : 5 000 échantillons de taille n, une moyenne par échantillon.
png("loi-grands-nombres-tcl-r.png", width = 1200, height = 420, res = 110)
par(mfrow = c(1, 3), oma = c(0, 0, 2, 0))
for (n in c(1, 5, 30)) {
  moyennes <- rowMeans(matrix(rexp(5000 * n, rate = 1), nrow = 5000))
  cat(sprintf("TCL n = %2d : moyenne = %.3f ; écart-type = %.3f (théorie %.3f) ; asymétrie = %.2f\n",
              n, mean(moyennes), sd(moyennes), 1 / sqrt(n), asymetrie(moyennes)))
  hist(moyennes, breaks = 40, freq = FALSE, col = "#0891b2", border = "white",
       main = paste("Moyennes d'échantillons de taille", n),
       xlab = "Moyenne de l'échantillon", ylab = "Densité")
  curve(dnorm(x, 1, 1 / sqrt(n)), add = TRUE, col = "#c2410c", lwd = 2)
}
mtext("Avec n = 30, les moyennes suivent déjà presque la loi normale (courbe orange)", outer = TRUE, cex = 1.1)
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Préparer la simulation', 'explanation' => 'set.seed(42) rend les tirages reproductibles. La petite fonction asymetrie calcule le coefficient d’asymétrie avec la même formule que scipy.stats.skew.', 'line_start' => 1, 'line_end' => 2],
                        ['title' => 'Loi des grands nombres', 'explanation' => 'rexp tire 10 000 valeurs d’une loi exponentielle de taux 1 (donc d’espérance 1) ; la moyenne des n premières se rapproche de 1 quand n grandit.', 'line_start' => 4, 'line_end' => 8],
                        ['title' => 'Théorème central limite', 'explanation' => 'Pour chaque n, on range 5 000 × n tirages dans une matrice de 5 000 lignes ; rowMeans donne la moyenne de chaque échantillon. On compare leur écart-type à 1 / √n.', 'line_start' => 10, 'line_end' => 16],
                        ['title' => 'Tracer les histogrammes', 'explanation' => 'hist(freq = FALSE) affiche une densité, sur laquelle curve(add = TRUE) superpose la loi normale prévue par le TCL. mtext écrit le titre général dans la marge extérieure.', 'line_start' => 17, 'line_end' => 23],
                    ],
                    'parameters' => [
                        ['name' => 'rate (rexp)', 'role' => 'Taux de la loi exponentielle, égal à 1 / espérance.', 'effect_if_increased' => 'Un taux plus grand donne des valeurs plus petites ; la forme asymétrique reste la même.', 'starting_value' => '1'],
                        ['name' => 'nrow = 5000', 'role' => 'Nombre d’échantillons simulés ; chaque ligne de la matrice en est un.', 'effect_if_increased' => 'Plus d’échantillons donnent un histogramme plus lisse.', 'starting_value' => '5000'],
                        ['name' => 'breaks', 'role' => 'Nombre indicatif de classes de l’histogramme.', 'effect_if_increased' => 'Plus de classes montrent plus de détails mais un histogramme plus irrégulier.', 'starting_value' => '40'],
                        ['name' => 'set.seed', 'role' => 'Graine du générateur aléatoire, pour des résultats reproductibles.', 'effect_if_increased' => 'Une autre graine donne d’autres chiffres, avec les mêmes conclusions.', 'starting_value' => '42'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'descente-gradient',
            'title' => 'Dérivées, gradient et descente de gradient',
            'level' => 'intermediaire',
            'summary' => 'Coder une descente de gradient pour une régression linéaire, observer l’effet du pas d’apprentissage et comparer à la solution exacte.',
            'principle' => 'La dérivée d’une fonction indique sa pente : si elle est positive, la fonction monte quand on augmente la variable. Pour une fonction de plusieurs paramètres, le gradient rassemble les dérivées partielles (une par paramètre) et pointe dans la direction où la fonction augmente le plus vite. Entraîner un modèle revient à chercher les paramètres qui minimisent une perte, par exemple l’erreur quadratique moyenne d’une régression. La descente de gradient part d’un point quelconque et fait de petits pas dans la direction opposée au gradient : paramètre = paramètre − pas × gradient. Le pas d’apprentissage (learning rate) règle la taille de ces pas : trop petit, l’algorithme avance très lentement ; trop grand, il saute par-dessus le minimum et diverge. Pour la régression linéaire, une solution exacte existe (les moindres carrés), ce qui permet de vérifier l’algorithme ; mais la même méthode sert à entraîner les réseaux de neurones, la régression logistique et le gradient boosting, pour lesquels aucune formule directe n’existe.',
            'when_to_use' => [
                'Pour comprendre ce qui se passe pendant l’entraînement d’un réseau de neurones ou d’une régression logistique, et ce que règle le learning rate.',
                'Pour minimiser une perte sans formule exacte, ou sur des données trop grandes pour inverser une matrice (descente de gradient stochastique par lots).',
                'Pour diagnostiquer un entraînement qui stagne ou dont la perte explose.',
            ],
            'when_to_avoid' => [
                'Pour une simple régression linéaire en pratique : la solution exacte (lm, LinearRegression) est immédiate et précise.',
                'Avec des variables d’échelles très différentes sans les standardiser : la descente zigzague et converge très lentement.',
                'Sur une perte non convexe sans précaution : l’algorithme peut s’arrêter dans un minimum local qui dépend du point de départ.',
            ],
            'result_reading' => 'On cherche la droite longueur_petale = b0 + b1 × largeur_petale sur les 150 iris. La solution exacte des moindres carrés donne b0 = 1,084, b1 = 2,230 et une perte minimale (erreur quadratique moyenne) de 0,2256. Avec un pas de 0,1, la descente retrouve exactement ces valeurs en 500 itérations ; le graphique montre que l’écart au minimum devient négligeable, sous 1e-10, vers la 230e itération. Avec un pas de 0,01, l’algorithme avance dix fois plus lentement : après 500 itérations, b0 = 1,119 et b1 = 2,207, avec une perte de 0,2260, encore légèrement au-dessus du minimum. Avec un pas de 0,4, chaque mise à jour dépasse le minimum de plus en plus loin : la perte atteint 3,1e+97, l’algorithme diverge. Python et R donnent exactement les mêmes nombres, car aucun tirage aléatoire n’intervient.',
            'report_sentence' => null,
            'common_errors' => [
                'Choisir un pas d’apprentissage trop grand : la perte augmente ou devient infinie (nan) au lieu de diminuer.',
                'Arrêter l’algorithme après un nombre fixe d’itérations sans vérifier que la perte ne diminue plus.',
                'Oublier de standardiser les variables explicatives : le pas qui convient à l’une est trop grand ou trop petit pour l’autre.',
                'Se tromper de signe dans la mise à jour (ajouter le gradient au lieu de le soustraire) : l’algorithme monte au lieu de descendre.',
                'Mettre à jour b0 puis utiliser le nouveau b0 pour calculer le gradient de b1 : les deux gradients doivent être calculés avec les mêmes résidus.',
            ],
            'program_part' => 'Partie 1 : Bases mathématiques et outils de travail',
            'visualization' => null,
            'taxonomies' => ['domaine-mathematiques', 'objectif-regression', 'etape-interpreter', 'outil-numpy', 'outil-pandas', 'outil-matplotlib', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-numpy',
                    'language' => 'python',
                    'libraries' => ['numpy', 'pandas', 'matplotlib'],
                    'target_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                    'tested_versions' => ['Python 3.13.5', 'NumPy 2.4.6', 'pandas 3.0.3', 'matplotlib 3.11.2'],
                    'sample_output' => <<<'OUTPUT'
Solution exacte : b0 = 1.084 ; b1 = 2.230 ; perte = 0.2256
pas = 0.01 : b0 = 1.119 ; b1 = 2.207 ; perte = 0.2260
pas = 0.1 : b0 = 1.084 ; b1 = 2.230 ; perte = 0.2256
pas = 0.4 : la perte explose (3.1e+97), divergence
OUTPUT,
                    'figure' => 'descente-gradient-py.png',
                    'figure_alt' => 'Courbes de l’écart entre la perte et la perte minimale au fil des 500 itérations, en échelle logarithmique : avec un pas de 0,1 (bleu) l’écart chute jusqu’à 1e-10 vers la 230e itération, avec un pas de 0,01 (orange) il décroît lentement et reste autour de 1e-3.',
                    'code' => <<<'PY'
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

iris = pd.read_csv("iris.csv")
x = iris["largeur_petale"].to_numpy()
y = iris["longueur_petale"].to_numpy()

def perte(b0, b1):
    return np.mean((y - b0 - b1 * x) ** 2)  # Erreur quadratique moyenne.

def descente(pas, n_iter=500):
    b0, b1 = 0.0, 0.0  # Point de départ.
    historique = []
    for _ in range(n_iter):
        residus = y - b0 - b1 * x
        grad_b0 = -2 * np.mean(residus)      # Dérivée de la perte par rapport à b0.
        grad_b1 = -2 * np.mean(residus * x)  # Dérivée de la perte par rapport à b1.
        b0, b1 = b0 - pas * grad_b0, b1 - pas * grad_b1  # Un pas dans le sens de la pente.
        historique.append(perte(b0, b1))
    return b0, b1, historique

# Solution exacte des moindres carrés, pour comparer.
X = np.column_stack([np.ones(len(x)), x])
exacte = np.linalg.solve(X.T @ X, X.T @ y)
perte_min = perte(*exacte)
print(f"Solution exacte : b0 = {exacte[0]:.3f} ; b1 = {exacte[1]:.3f} ; perte = {perte_min:.4f}")

fig, ax = plt.subplots(figsize=(7, 4.5))
for pas, couleur in [(0.01, "#c2410c"), (0.1, "#0891b2"), (0.4, "#64748b")]:
    b0, b1, historique = descente(pas)
    if historique[-1] > 1e6:
        print(f"pas = {pas} : la perte explose ({historique[-1]:.1e}), divergence")
        continue
    print(f"pas = {pas} : b0 = {b0:.3f} ; b1 = {b1:.3f} ; perte = {historique[-1]:.4f}")
    ecart = np.maximum(np.array(historique) - perte_min, 1e-10)  # Écart au minimum.
    ax.plot(ecart, color=couleur, linewidth=2, label=f"pas = {pas}")
ax.set_yscale("log")
ax.set_xlabel("Itération")
ax.set_ylabel("Perte moins perte minimale (log)")
ax.set_title("Avec un pas de 0,1, l'écart au minimum s'annule ; avec 0,01, il reste")
ax.legend()
plt.savefig("descente-gradient-py.png", dpi=110, bbox_inches="tight")
PY,
                    'explanations' => [
                        ['title' => 'Charger les données', 'explanation' => 'On veut prédire la longueur des pétales (y) à partir de leur largeur (x), pour les 150 iris.', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Définir la perte', 'explanation' => 'La perte est l’erreur quadratique moyenne de la droite b0 + b1 × x : c’est la quantité que l’on cherche à rendre la plus petite possible.', 'line_start' => 11, 'line_end' => 12],
                        ['title' => 'Coder la descente de gradient', 'explanation' => 'À chaque itération, on calcule les résidus, puis les deux dérivées partielles de la perte : −2 × moyenne(résidus) pour b0 et −2 × moyenne(résidus × x) pour b1. On retire à chaque paramètre pas × dérivée, en mettant à jour les deux en même temps, et on garde la perte en mémoire.', 'line_start' => 14, 'line_end' => 23],
                        ['title' => 'Calculer la solution exacte', 'explanation' => 'Les moindres carrés résolvent (X’X) b = X’y : on obtient la cible que la descente doit retrouver et la perte minimale.', 'line_start' => 25, 'line_end' => 29],
                        ['title' => 'Comparer trois pas et tracer', 'explanation' => 'On lance la descente avec trois pas. Si la perte finale dépasse un million, on signale la divergence ; sinon, on affiche les coefficients et on trace l’écart entre la perte et son minimum en échelle logarithmique (borné à 1e-10 pour éviter log(0)).', 'line_start' => 31, 'line_end' => 45],
                    ],
                    'parameters' => [
                        ['name' => 'pas', 'role' => 'Pas d’apprentissage (learning rate) : taille de chaque déplacement des paramètres.', 'effect_if_increased' => 'Convergence plus rapide jusqu’à un seuil (ici environ 0,35), au-delà duquel l’algorithme diverge.', 'starting_value' => '0.01 à 0.1, à ajuster en regardant la perte'],
                        ['name' => 'n_iter', 'role' => 'Nombre d’itérations de la descente.', 'effect_if_increased' => 'Rapproche du minimum quand le pas est petit, sans rien changer si l’algorithme a déjà convergé ou diverge.', 'starting_value' => '500'],
                        ['name' => 'b0, b1 = 0.0, 0.0', 'role' => 'Point de départ des paramètres.', 'effect_if_increased' => 'Pour une perte convexe comme ici, le point de départ change seulement le temps de convergence.', 'starting_value' => '0'],
                        ['name' => '1e6', 'role' => 'Seuil au-delà duquel on considère que la perte a explosé.', 'effect_if_increased' => 'Un seuil plus haut détecte la divergence plus tard.', 'starting_value' => 'Bien au-dessus de la perte initiale'],
                    ],
                ],
                [
                    'slug' => 'r-base',
                    'language' => 'r',
                    'libraries' => ['base et graphics (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
Solution exacte : b0 = 1.084 ; b1 = 2.230 ; perte = 0.2256
pas = 0.01 : b0 = 1.119 ; b1 = 2.207 ; perte = 0.2260
pas = 0.1 : b0 = 1.084 ; b1 = 2.230 ; perte = 0.2256
pas = 0.4 : la perte explose (3.1e+97), divergence
OUTPUT,
                    'figure' => 'descente-gradient-r.png',
                    'figure_alt' => 'Courbes de l’écart entre la perte et la perte minimale au fil des 500 itérations, en échelle logarithmique : avec un pas de 0,1 (bleu) l’écart chute jusqu’à 1e-10 vers la 230e itération, avec un pas de 0,01 (orange) il décroît lentement et reste autour de 1e-3.',
                    'code' => <<<'R'
iris_csv <- read.csv("iris.csv")
x <- iris_csv$largeur_petale
y <- iris_csv$longueur_petale

perte <- function(b0, b1) mean((y - b0 - b1 * x)^2)  # Erreur quadratique moyenne.

descente <- function(pas, n_iter = 500) {
  b0 <- 0; b1 <- 0  # Point de départ.
  historique <- numeric(n_iter)
  for (i in 1:n_iter) {
    residus <- y - b0 - b1 * x
    grad_b0 <- -2 * mean(residus)      # Dérivée de la perte par rapport à b0.
    grad_b1 <- -2 * mean(residus * x)  # Dérivée de la perte par rapport à b1.
    b0 <- b0 - pas * grad_b0           # Un pas dans le sens de la pente.
    b1 <- b1 - pas * grad_b1
    historique[i] <- perte(b0, b1)
  }
  list(b0 = b0, b1 = b1, historique = historique)
}

# Solution exacte des moindres carrés, pour comparer.
X <- cbind(1, x)
exacte <- solve(t(X) %*% X, t(X) %*% y)
perte_min <- perte(exacte[1], exacte[2])
cat(sprintf("Solution exacte : b0 = %.3f ; b1 = %.3f ; perte = %.4f\n", exacte[1], exacte[2], perte_min))

png("descente-gradient-r.png", width = 770, height = 495, res = 110)
plot(NULL, xlim = c(1, 500), ylim = c(1e-10, 100), log = "y", xlab = "Itération",
     ylab = "Perte moins perte minimale (log)", cex.main = 0.95,
     main = "Avec un pas de 0,1, l'écart au minimum s'annule ; avec 0,01, il reste")
pas_testes <- c(0.01, 0.1, 0.4)
couleurs <- c("#c2410c", "#0891b2", "#64748b")
for (j in 1:3) {
  res <- descente(pas_testes[j])
  derniere <- res$historique[500]
  if (derniere > 1e6) {
    cat(sprintf("pas = %s : la perte explose (%.1e), divergence\n", pas_testes[j], derniere))
    next
  }
  cat(sprintf("pas = %s : b0 = %.3f ; b1 = %.3f ; perte = %.4f\n", pas_testes[j], res$b0, res$b1, derniere))
  lines(pmax(res$historique - perte_min, 1e-10), col = couleurs[j], lwd = 2)  # Écart au minimum.
}
legend("topright", legend = c("pas = 0.01", "pas = 0.1"), col = couleurs[1:2], lwd = 2, bty = "n")
invisible(dev.off())
R,
                    'explanations' => [
                        ['title' => 'Charger les données et définir la perte', 'explanation' => 'x est la largeur des pétales, y leur longueur. La perte est l’erreur quadratique moyenne de la droite b0 + b1 × x.', 'line_start' => 1, 'line_end' => 5],
                        ['title' => 'Coder la descente de gradient', 'explanation' => 'À chaque itération, on calcule les résidus, puis les deux dérivées partielles de la perte. Les deux gradients sont calculés avant toute mise à jour ; chaque paramètre recule ensuite de pas × dérivée. La fonction renvoie les coefficients finaux et l’historique de la perte.', 'line_start' => 7, 'line_end' => 19],
                        ['title' => 'Calculer la solution exacte', 'explanation' => 'solve(t(X) %*% X, t(X) %*% y) donne les coefficients des moindres carrés, que lm(y ~ x) donnerait aussi, et la perte minimale.', 'line_start' => 21, 'line_end' => 25],
                        ['title' => 'Comparer trois pas et tracer', 'explanation' => 'plot(NULL, log = "y") prépare un graphique vide en échelle logarithmique. Pour chaque pas, on signale la divergence ou on affiche les coefficients, puis lines trace l’écart au minimum (borné à 1e-10 par pmax).', 'line_start' => 27, 'line_end' => 44],
                    ],
                    'parameters' => [
                        ['name' => 'pas', 'role' => 'Pas d’apprentissage (learning rate) : taille de chaque déplacement des paramètres.', 'effect_if_increased' => 'Convergence plus rapide jusqu’à un seuil (ici environ 0,35), au-delà duquel l’algorithme diverge.', 'starting_value' => '0.01 à 0.1, à ajuster en regardant la perte'],
                        ['name' => 'n_iter', 'role' => 'Nombre d’itérations de la descente.', 'effect_if_increased' => 'Rapproche du minimum quand le pas est petit, sans rien changer si l’algorithme a déjà convergé ou diverge.', 'starting_value' => '500'],
                        ['name' => 'b0 <- 0; b1 <- 0', 'role' => 'Point de départ des paramètres.', 'effect_if_increased' => 'Pour une perte convexe comme ici, le point de départ change seulement le temps de convergence.', 'starting_value' => '0'],
                        ['name' => 'log = "y"', 'role' => 'Échelle logarithmique sur l’axe vertical du graphique.', 'effect_if_increased' => 'Sans elle, les écarts minuscules seraient tous écrasés contre zéro.', 'starting_value' => '"y"'],
                    ],
                ],
            ],
        ],
        [
            'slug' => 'quel-test-choisir',
            'title' => 'Quel test statistique choisir ?',
            'level' => 'debutant',
            'summary' => 'Un arbre de décision pour choisir le bon test selon le type des variables, le nombre de groupes, l’appariement et les hypothèses.',
            'principle' => 'Le choix d’un test se fait en répondant à quelques questions dans l’ordre. Première question : quel est le type des variables ? Deux variables qualitatives se comparent avec un test du khi-deux d’indépendance (ou le test exact de Fisher si les effectifs attendus sont faibles) ; deux variables quantitatives se relient avec une corrélation (Pearson si la relation est linéaire et les données à peu près normales, Spearman sinon). Si l’on compare une variable quantitative entre des groupes, la deuxième question porte sur le nombre de groupes : deux, ou trois et plus. La troisième porte sur l’appariement : les mêmes individus sont-ils mesurés plusieurs fois (avant et après) ? Enfin, on vérifie les hypothèses : la normalité dans chaque groupe (Shapiro-Wilk, QQ-plot) et l’égalité des variances (Bartlett, Levene). Si elles tiennent, on utilise un test paramétrique (test t, ANOVA) ; sinon, son équivalent non paramétrique fondé sur les rangs (Mann-Whitney, Wilcoxon, Kruskal-Wallis, Friedman) ou la version de Welch quand seules les variances diffèrent.',
            'when_to_use' => [
                'Vous avez une question (« les groupes diffèrent-ils ? », « les variables sont-elles liées ? ») et ne savez pas quel test lancer.',
                'Vous devez justifier dans un rapport le choix d’un test paramétrique ou non paramétrique.',
                'Vous relisez une analyse et voulez vérifier que le test utilisé correspond au plan d’expérience (groupes indépendants ou appariés).',
            ],
            'when_to_avoid' => [
                'Plusieurs facteurs ou des variables de contrôle sont en jeu : passez à un modèle (régression, ANOVA à plusieurs facteurs, modèle mixte).',
                'Les observations ne sont pas indépendantes (mesures répétées nombreuses, grappes, séries temporelles) : un simple test ne suffit pas.',
                'Vous voulez choisir le test après avoir vu lequel donne p < 0,05 : le choix doit être fait avant, à partir du plan et des hypothèses.',
            ],
            'result_reading' => 'La fonction renvoie le test conseillé pour cinq situations : test t de Welch pour deux groupes normaux de variances inégales, Wilcoxon signé pour des mesures avant et après non normales, ANOVA à un facteur pour trois groupes normaux, Kruskal-Wallis pour trois groupes non normaux, et khi-deux pour deux variables qualitatives. Dans le cas réel, on compare la longueur des pétales des versicolor et des virginica, deux groupes indépendants de 50 fleurs. Les p-values de Shapiro-Wilk (0,158 et 0,11) sont supérieures à 0,05 : la normalité n’est pas rejetée dans chaque groupe. La p-value de Bartlett (0,264) ne rejette pas l’égalité des variances. La fonction conseille donc un test t de Student. Les moyennes valent 4,26 cm et 5,552 cm ; t = −12,604 avec 98 degrés de liberté et p = 3,18e-22 : la différence est très nettement significative. Python et R donnent les mêmes valeurs.',
            'report_sentence' => 'La longueur moyenne des pétales est plus faible chez les iris versicolor (M = 4,26 cm ; n = 50) que chez les virginica (M = 5,55 cm ; n = 50) (test t de Student : t(98) = −12,60 ; p < 0,001). La normalité de chaque groupe (Shapiro-Wilk : p = 0,158 et p = 0,110) et l’égalité des variances (Bartlett : p = 0,264) n’ont pas été rejetées.',
            'common_errors' => [
                'Choisir le test d’après la p-value obtenue, en essayant plusieurs tests jusqu’à trouver un résultat significatif.',
                'Traiter des mesures appariées (avant et après sur les mêmes sujets) comme deux groupes indépendants, ou l’inverse.',
                'Enchaîner plusieurs tests t au lieu d’une ANOVA quand il y a trois groupes ou plus : le risque de faux positif augmente.',
                'Prendre une absence de rejet de la normalité ou de l’égalité des variances pour une preuve : avec de petits groupes, ces pré-tests manquent de puissance, et Welch reste un choix prudent.',
                'Oublier de rapporter la taille de l’effet : un test dit si une différence existe, pas si elle est importante.',
            ],
            'program_part' => 'Partie 5 : Statistique descriptive, inférentielle et tests',
            'visualization' => 'hypothesis-test',
            'taxonomies' => ['domaine-statistique', 'objectif-comparer-groupes', 'etape-interpreter', 'outil-scipy', 'outil-pandas', 'outil-r-base'],
            'variants' => [
                [
                    'slug' => 'python-scipy',
                    'language' => 'python',
                    'libraries' => ['pandas', 'scipy'],
                    'target_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'tested_versions' => ['Python 3.13.5', 'pandas 3.0.3', 'SciPy 1.17.1'],
                    'sample_output' => <<<'OUTPUT'
2 groupes, normal, variances inégales : test t de Welch
Avant / après, non normal             : test de Wilcoxon signé
3 groupes, normal                     : ANOVA à un facteur
3 groupes, non normal                 : test de Kruskal-Wallis
Deux variables qualitatives           : khi-deux d'indépendance (Fisher exact si effectifs attendus < 5)
Shapiro p-values : [0.158, 0.11] ; Bartlett p-value : 0.264
Test choisi : test t de Student
Moyennes : 4.26 et 5.552 ; t = -12.604 ; ddl = 98.0 ; p-value = 3.18e-22
OUTPUT,
                    'code' => <<<'PY'
import pandas as pd
from scipy import stats

def choisir_test(reponse="quantitative", groupes=2, apparie=False, normal=True, variances_egales=True):
    # Renvoie le test conseillé selon le type des variables et les hypothèses.
    if reponse == "qualitative":
        return "khi-deux d'indépendance (Fisher exact si effectifs attendus < 5)"
    if reponse == "deux quantitatives":
        return "corrélation de Pearson" if normal else "corrélation de Spearman"
    if apparie:
        if groupes == 2:
            return "test t apparié" if normal else "test de Wilcoxon signé"
        return "ANOVA à mesures répétées" if normal else "test de Friedman"
    if not normal:
        return "test de Mann-Whitney" if groupes == 2 else "test de Kruskal-Wallis"
    if groupes == 2:
        return "test t de Student" if variances_egales else "test t de Welch"
    return "ANOVA à un facteur" if variances_egales else "ANOVA de Welch"

print("2 groupes, normal, variances inégales :", choisir_test(variances_egales=False))
print("Avant / après, non normal             :", choisir_test(apparie=True, normal=False))
print("3 groupes, normal                     :", choisir_test(groupes=3))
print("3 groupes, non normal                 :", choisir_test(groupes=3, normal=False))
print("Deux variables qualitatives           :", choisir_test("qualitative"))

iris = pd.read_csv("iris.csv")  # Cas réel : pétales de versicolor contre virginica.
g1 = iris.loc[iris["espece"] == "versicolor", "longueur_petale"]
g2 = iris.loc[iris["espece"] == "virginica", "longueur_petale"]
p_norm = [stats.shapiro(g).pvalue for g in (g1, g2)]  # H0 : normalité dans chaque groupe.
p_var = stats.bartlett(g1, g2).pvalue                 # H0 : variances égales.
print("Shapiro p-values :", [round(float(p), 3) for p in p_norm], "; Bartlett p-value :", round(p_var, 3))
test = choisir_test(groupes=2, normal=min(p_norm) > 0.05, variances_egales=p_var > 0.05)
print("Test choisi :", test)
resultat = stats.ttest_ind(g1, g2, equal_var=(test == "test t de Student"))
print("Moyennes :", round(g1.mean(), 3), "et", round(g2.mean(), 3), "; t =", round(resultat.statistic, 3),
      "; ddl =", round(resultat.df, 2), "; p-value =", f"{resultat.pvalue:.2e}")
PY,
                    'explanations' => [
                        ['title' => 'Type des variables', 'explanation' => 'La fonction choisir_test suit l’arbre de décision. Elle commence par le type des variables : deux qualitatives mènent au khi-deux, deux quantitatives à une corrélation (Pearson ou Spearman selon la normalité).', 'line_start' => 1, 'line_end' => 9],
                        ['title' => 'Appariement, normalité, variances', 'explanation' => 'Pour une variable quantitative comparée entre groupes, on traite d’abord le cas apparié, puis le cas non normal (tests sur les rangs), et enfin le cas normal, où l’égalité des variances départage Student et Welch (ou ANOVA classique et ANOVA de Welch).', 'line_start' => 10, 'line_end' => 18],
                        ['title' => 'Tester la fonction', 'explanation' => 'On interroge la fonction sur cinq situations types. Les arguments non précisés gardent leur valeur par défaut : variable quantitative, deux groupes, non apparié, normal, variances égales.', 'line_start' => 20, 'line_end' => 24],
                        ['title' => 'Vérifier les hypothèses sur un cas réel', 'explanation' => 'On extrait la longueur des pétales des deux espèces. stats.shapiro teste la normalité de chaque groupe et stats.bartlett l’égalité des variances (adapté ici puisque la normalité est vérifiée d’abord).', 'line_start' => 26, 'line_end' => 31],
                        ['title' => 'Lancer le test choisi', 'explanation' => 'Les p-values sont converties en réponses oui ou non au seuil de 5 % et transmises à choisir_test. ttest_ind applique ensuite Student (equal_var=True) ou Welch (equal_var=False) selon la recommandation.', 'line_start' => 32, 'line_end' => 36],
                    ],
                    'parameters' => [
                        ['name' => 'reponse', 'role' => 'Type de la situation : "quantitative" (une variable comparée entre groupes), "qualitative" ou "deux quantitatives".', 'effect_if_increased' => 'Change la branche de l’arbre : khi-deux ou corrélation au lieu d’un test de comparaison.', 'starting_value' => '"quantitative"'],
                        ['name' => 'groupes', 'role' => 'Nombre de groupes comparés.', 'effect_if_increased' => 'À partir de 3, on passe d’un test t ou de Mann-Whitney à une ANOVA ou à Kruskal-Wallis.', 'starting_value' => '2'],
                        ['name' => 'apparie', 'role' => 'True si les mêmes individus sont mesurés dans chaque condition.', 'effect_if_increased' => 'Mène aux tests appariés (t apparié, Wilcoxon signé, Friedman).', 'starting_value' => 'False'],
                        ['name' => 'normal, variances_egales', 'role' => 'Résultats des vérifications d’hypothèses (Shapiro-Wilk, Bartlett ou Levene) au seuil choisi.', 'effect_if_increased' => 'normal=False mène aux tests non paramétriques ; variances_egales=False à Welch.', 'starting_value' => 'p-value > 0.05'],
                        ['name' => 'equal_var', 'role' => 'True pour Student, False pour Welch dans ttest_ind.', 'effect_if_increased' => 'Welch reste valable si les variances diffèrent, au prix de quelques degrés de liberté.', 'starting_value' => 'Selon choisir_test'],
                    ],
                ],
                [
                    'slug' => 'r-stats',
                    'language' => 'r',
                    'libraries' => ['stats (inclus avec R)'],
                    'target_versions' => ['R 4.5.2'],
                    'tested_versions' => ['R 4.5.2'],
                    'sample_output' => <<<'OUTPUT'
2 groupes, normal, variances inégales : test t de Welch
Avant / après, non normal             : test de Wilcoxon signé
3 groupes, normal                     : ANOVA à un facteur
3 groupes, non normal                 : test de Kruskal-Wallis
Deux variables qualitatives           : khi-deux d'indépendance (Fisher exact si effectifs attendus < 5)
Shapiro p-values : 0.158 0.11 ; Bartlett p-value : 0.264
Test choisi : test t de Student
Moyennes : 4.26 et 5.552 ; t = -12.604 ; ddl = 98 ; p-value = 3.18e-22
OUTPUT,
                    'code' => <<<'R'
choisir_test <- function(reponse = "quantitative", groupes = 2, apparie = FALSE,
                         normal = TRUE, variances_egales = TRUE) {
  # Renvoie le test conseillé selon le type des variables et les hypothèses.
  if (reponse == "qualitative") return("khi-deux d'indépendance (Fisher exact si effectifs attendus < 5)")
  if (reponse == "deux quantitatives") {
    return(if (normal) "corrélation de Pearson" else "corrélation de Spearman")
  }
  if (apparie) {
    if (groupes == 2) return(if (normal) "test t apparié" else "test de Wilcoxon signé")
    return(if (normal) "ANOVA à mesures répétées" else "test de Friedman")
  }
  if (!normal) return(if (groupes == 2) "test de Mann-Whitney" else "test de Kruskal-Wallis")
  if (groupes == 2) return(if (variances_egales) "test t de Student" else "test t de Welch")
  if (variances_egales) "ANOVA à un facteur" else "ANOVA de Welch"
}

cat("2 groupes, normal, variances inégales :", choisir_test(variances_egales = FALSE), "\n")
cat("Avant / après, non normal             :", choisir_test(apparie = TRUE, normal = FALSE), "\n")
cat("3 groupes, normal                     :", choisir_test(groupes = 3), "\n")
cat("3 groupes, non normal                 :", choisir_test(groupes = 3, normal = FALSE), "\n")
cat("Deux variables qualitatives           :", choisir_test("qualitative"), "\n")

iris_csv <- read.csv("iris.csv")  # Cas réel : pétales de versicolor contre virginica.
g1 <- iris_csv$longueur_petale[iris_csv$espece == "versicolor"]
g2 <- iris_csv$longueur_petale[iris_csv$espece == "virginica"]
p_norm <- c(shapiro.test(g1)$p.value, shapiro.test(g2)$p.value)  # H0 : normalité dans chaque groupe.
p_var <- bartlett.test(list(g1, g2))$p.value                     # H0 : variances égales.
cat("Shapiro p-values :", round(p_norm, 3), "; Bartlett p-value :", round(p_var, 3), "\n")
test <- choisir_test(groupes = 2, normal = min(p_norm) > 0.05, variances_egales = p_var > 0.05)
cat("Test choisi :", test, "\n")
resultat <- t.test(g1, g2, var.equal = (test == "test t de Student"))
cat("Moyennes :", round(mean(g1), 3), "et", round(mean(g2), 3), "; t =", round(resultat$statistic, 3),
    "; ddl =", round(resultat$parameter, 2), "; p-value =", formatC(resultat$p.value, format = "e", digits = 2), "\n")
R,
                    'explanations' => [
                        ['title' => 'Type des variables', 'explanation' => 'La fonction choisir_test suit l’arbre de décision. Elle commence par le type des variables : deux qualitatives mènent au khi-deux, deux quantitatives à une corrélation.', 'line_start' => 1, 'line_end' => 7],
                        ['title' => 'Appariement, normalité, variances', 'explanation' => 'On traite d’abord le cas apparié, puis le cas non normal (tests sur les rangs), et enfin le cas normal, où l’égalité des variances départage Student et Welch. La dernière expression évaluée est la valeur renvoyée par la fonction.', 'line_start' => 8, 'line_end' => 15],
                        ['title' => 'Tester la fonction', 'explanation' => 'On interroge la fonction sur cinq situations types ; les arguments non précisés gardent leur valeur par défaut.', 'line_start' => 17, 'line_end' => 21],
                        ['title' => 'Vérifier les hypothèses sur un cas réel', 'explanation' => 'shapiro.test vérifie la normalité de chaque groupe et bartlett.test, qui accepte une liste de groupes, l’égalité des variances.', 'line_start' => 23, 'line_end' => 28],
                        ['title' => 'Lancer le test choisi', 'explanation' => 'Les p-values sont transformées en TRUE ou FALSE au seuil de 5 % pour choisir le test ; t.test applique Student (var.equal = TRUE) ou Welch (var.equal = FALSE).', 'line_start' => 29, 'line_end' => 33],
                    ],
                    'parameters' => [
                        ['name' => 'reponse', 'role' => 'Type de la situation : "quantitative", "qualitative" ou "deux quantitatives".', 'effect_if_increased' => 'Change la branche de l’arbre : khi-deux ou corrélation au lieu d’un test de comparaison.', 'starting_value' => '"quantitative"'],
                        ['name' => 'groupes', 'role' => 'Nombre de groupes comparés.', 'effect_if_increased' => 'À partir de 3, on passe d’un test t ou de Mann-Whitney à une ANOVA ou à Kruskal-Wallis.', 'starting_value' => '2'],
                        ['name' => 'apparie', 'role' => 'TRUE si les mêmes individus sont mesurés dans chaque condition.', 'effect_if_increased' => 'Mène aux tests appariés (t apparié, Wilcoxon signé, Friedman).', 'starting_value' => 'FALSE'],
                        ['name' => 'normal, variances_egales', 'role' => 'Résultats des vérifications d’hypothèses au seuil choisi.', 'effect_if_increased' => 'normal = FALSE mène aux tests non paramétriques ; variances_egales = FALSE à Welch.', 'starting_value' => 'p-value > 0.05'],
                        ['name' => 'var.equal', 'role' => 'TRUE pour Student, FALSE (défaut) pour Welch dans t.test.', 'effect_if_increased' => 'Welch reste valable si les variances diffèrent.', 'starting_value' => 'Selon choisir_test'],
                    ],
                ],
            ],
        ],
    ],
    'links' => [
        ['vecteurs-matrices', 'valeurs-vecteurs-propres', 'suivante'],
        ['vecteurs-matrices', 'regression-lineaire-simple', 'suivante'],
        ['valeurs-vecteurs-propres', 'vecteurs-matrices', 'precedente'],
        ['valeurs-vecteurs-propres', 'svd-decomposition', 'suivante'],
        ['valeurs-vecteurs-propres', 'acp', 'suivante'],
        ['svd-decomposition', 'valeurs-vecteurs-propres', 'precedente'],
        ['svd-decomposition', 'acp', 'suivante'],
        ['distances-similarites', 'mise-a-echelle', 'precedente'],
        ['distances-similarites', 'k-means', 'suivante'],
        ['distances-similarites', 'knn', 'suivante'],
        ['distances-similarites', 'cah', 'suivante'],
        ['lois-probabilite', 'forme-distribution', 'precedente'],
        ['lois-probabilite', 'loi-grands-nombres-tcl', 'suivante'],
        ['lois-probabilite', 'glm-poisson', 'suivante'],
        ['loi-grands-nombres-tcl', 'lois-probabilite', 'precedente'],
        ['loi-grands-nombres-tcl', 'intervalles-confiance-bootstrap', 'suivante'],
        ['loi-grands-nombres-tcl', 'logique-test-statistique', 'suivante'],
        ['descente-gradient', 'vecteurs-matrices', 'precedente'],
        ['descente-gradient', 'regression-lineaire-simple', 'suivante'],
        ['descente-gradient', 'perceptron-multicouche', 'suivante'],
        ['quel-test-choisir', 'logique-test-statistique', 'precedente'],
        ['quel-test-choisir', 'tests-normalite', 'suivante'],
        ['quel-test-choisir', 'egalite-variances', 'suivante'],
        ['quel-test-choisir', 'comparer-deux-moyennes', 'suivante'],
        ['quel-test-choisir', 'anova', 'suivante'],
        ['quel-test-choisir', 'tests-non-parametriques', 'suivante'],
        ['quel-test-choisir', 'khi-deux-independance', 'suivante'],
        ['quel-test-choisir', 'correlation', 'suivante'],
    ],
];
