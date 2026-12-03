<?php

// Lot 80 : Deep learning et vision par ordinateur, treize fiches.
// Code non exécuté : PyTorch, torchvision, Keras, timm, Ultralytics et Hugging Face ne sont pas
// installés sur la machine de vérification. Le neurone et la rétropropagation sont codés en NumPy.
// Jeux de données : données synthétiques, MNIST et CIFAR-10 (téléchargés par torchvision ou Keras).

$partie = 'Partie 12 : Deep learning, vision par ordinateur et NLP';

$fiches = [
    [
        'slug' => 'neurone-perceptron',
        'title' => 'Le neurone artificiel et le perceptron',
        'level' => 'debutant',
        'summary' => 'Comprendre le neurone artificiel (somme pondérée, biais, activation) et entraîner un perceptron en NumPy sur deux nuages de points séparables.',
        'principle' => 'Un neurone artificiel reçoit plusieurs nombres en entrée (les variables d’un exemple). Il multiplie chacun par un poids, additionne le tout, ajoute un biais, puis applique une fonction d’activation qui décide de la sortie. Le perceptron de Rosenblatt utilise une activation en marche : la sortie vaut 1 si la somme est positive, 0 sinon. Géométriquement, les poids et le biais définissent une droite (un hyperplan en dimension plus grande) qui sépare le plan en deux zones. L’apprentissage consiste à corriger les poids chaque fois qu’un exemple est mal classé, en déplaçant la droite vers lui. Si les deux classes sont séparables par une droite, cette règle finit par ne plus faire d’erreur ; sinon, elle ne s’arrête jamais d’elle-même. Remplacer la marche par une sigmoïde donne une probabilité au lieu d’un 0 ou 1 : c’est exactement la régression logistique, et la brique de base des réseaux de neurones.',
        'when_to_use' => [
            'Comprendre ce que calcule une couche de réseau de neurones avant d’utiliser PyTorch ou Keras.',
            'Illustrer la notion de frontière de décision linéaire sur un petit exemple en deux dimensions.',
            'Disposer d’un classifieur linéaire très simple et rapide comme point de comparaison.',
        ],
        'when_to_avoid' => [
            'Les classes ne sont pas séparables par une droite (problème du OU exclusif) : un seul neurone échoue, il faut une couche cachée.',
            'Vous avez besoin de probabilités bien calibrées : préférez la régression logistique, qui optimise une vraie fonction de perte.',
            'Pour un vrai projet, un perceptron codé à la main n’apporte rien face à scikit-learn (Perceptron, LogisticRegression) ; gardez-le pour apprendre.',
        ],
        'result_reading' => 'Le programme affiche une ligne par époque (un passage complet sur les 100 points) avec le nombre d’erreurs commises pendant ce passage. Ce nombre doit diminuer, puis tomber à 0 en quelques époques, car les deux nuages centrés en (-2, -2) et (2, 2) sont presque toujours séparables : la boucle s’arrête alors grâce au break. Les deux poids doivent être positifs et d’un ordre de grandeur voisin, car la frontière est à peu près la diagonale x1 + x2 = 0 ; le biais doit rester proche de 0. La précision sur les données d’entraînement doit être égale ou très proche de 1.0. Les trois probabilités sigmoïdes concernent des points de la classe 0 : elles doivent être nettement inférieures à 0.5. Si le nombre d’erreurs ne descend jamais à 0 après 10 époques, les nuages se chevauchent : c’est la limite du perceptron, pas un bug.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le biais : la frontière est alors forcée de passer par l’origine, ce qui empêche de séparer beaucoup de jeux de données.',
            'Croire qu’un perceptron peut apprendre n’importe quelle frontière : il ne trace qu’une droite, d’où l’intérêt des réseaux à plusieurs couches.',
            'Présenter les exemples toujours dans le même ordre (par exemple toute la classe 0 puis toute la classe 1) : l’apprentissage oscille davantage. Mélangez à chaque époque.',
            'Confondre la précision sur les données d’entraînement avec la performance réelle : elle doit être mesurée sur des données que le modèle n’a pas vues.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-numpy'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Données synthétiques : 100 points en 2 dimensions, deux nuages séparables.
rng = np.random.default_rng(42)
X0 = rng.normal(loc=[-2, -2], scale=1.0, size=(50, 2))   # classe 0
X1 = rng.normal(loc=[2, 2], scale=1.0, size=(50, 2))     # classe 1
X = np.vstack([X0, X1])                   # forme (100, 2)
y = np.array([0] * 50 + [1] * 50)         # forme (100,)

# Un neurone : somme pondérée des entrées, plus un biais, puis une activation.
def neurone(x, w, b):
    z = x @ w + b                         # forme (n,) : un score par exemple
    return (z > 0).astype(int)            # activation en marche : 1 si z > 0, sinon 0

# Règle d'apprentissage du perceptron (Rosenblatt, 1958).
w = np.zeros(2)                           # forme (2,) : un poids par variable
b = 0.0
taux = 0.1                                # taux d'apprentissage
for epoque in range(10):
    erreurs = 0
    for i in rng.permutation(len(X)):     # exemples dans un ordre aléatoire
        prediction = neurone(X[i], w, b)
        ecart = y[i] - prediction         # 0 si juste, +1 ou -1 si erreur
        w += taux * ecart * X[i]          # on rapproche la frontière du point mal classé
        b += taux * ecart
        erreurs += int(ecart != 0)
    print(f"Époque {epoque + 1} : {erreurs} erreurs")
    if erreurs == 0:                      # toutes les données sont bien classées
        break

precision = (neurone(X, w, b) == y).mean()
print("Poids :", w.round(3), "biais :", round(b, 3))
print("Précision sur les données d'entraînement :", precision)

# Même neurone avec une activation sigmoïde : une probabilité entre 0 et 1.
def sigmoide(z):
    return 1 / (1 + np.exp(-z))
print("Probabilités des 3 premiers points :", sigmoide(X[:3] @ w + b).round(3))
PY,
                'explanations' => [
                    ['title' => 'Créer deux nuages de points', 'explanation' => 'Le générateur rng, initialisé avec la graine 42, rend le tirage reproductible. Chaque nuage contient 50 points tirés selon une loi normale autour de son centre. np.vstack empile les deux tableaux (50, 2) en un tableau X de forme (100, 2) : une ligne par point, une colonne par variable. y contient les étiquettes, 0 pour les 50 premiers points et 1 pour les suivants.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Écrire le neurone', 'explanation' => 'x @ w calcule la somme pondérée : pour un seul point x de forme (2,), on obtient un nombre ; pour un tableau de n points (n, 2), on obtient un vecteur de n scores. On ajoute le biais b. La comparaison z > 0 donne un booléen, converti en entier 0 ou 1 : c’est l’activation en marche du perceptron.', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Initialiser les paramètres', 'explanation' => 'Les poids partent de zéro (un par variable, forme (2,)) et le biais aussi. Le taux d’apprentissage fixe l’amplitude de chaque correction. Pour le perceptron, sa valeur exacte change peu le résultat quand les poids partent de zéro, mais il devient essentiel dans les réseaux plus grands.', 'line_start' => 15, 'line_end' => 18],
                    ['title' => 'Corriger les poids exemple par exemple', 'explanation' => 'Une époque parcourt tous les points dans un ordre tiré au hasard. Pour chaque point, ecart vaut 0 si la prédiction est juste : rien ne change. S’il vaut +1 (un 1 prédit 0) ou -1 (un 0 prédit 1), on ajoute ou on retire taux fois le point aux poids, ce qui déplace la droite de séparation vers ce point. On compte les erreurs de l’époque et on arrête dès qu’il n’y en a plus.', 'line_start' => 19, 'line_end' => 29],
                    ['title' => 'Mesurer le résultat', 'explanation' => 'neurone(X, w, b) prédit les 100 points d’un coup (forme (100,)). La comparaison avec y donne un tableau de booléens dont la moyenne est la proportion de bonnes réponses. On affiche aussi les poids et le biais appris, qui décrivent la frontière w1 x1 + w2 x2 + b = 0.', 'line_start' => 31, 'line_end' => 33],
                    ['title' => 'Passer à une sortie probabiliste', 'explanation' => 'La sigmoïde transforme un score quelconque en nombre entre 0 et 1 : 0.5 sur la frontière, proche de 1 loin du côté positif. X[:3] @ w + b calcule les scores des 3 premiers points (forme (3,)). Un neurone sigmoïde entraîné avec la perte logistique est une régression logistique.', 'line_start' => 35, 'line_end' => 38],
                ],
                'parameters' => [
                    ['name' => 'taux', 'role' => 'Taux d’apprentissage : taille de la correction appliquée aux poids après une erreur.', 'effect_if_increased' => 'Des corrections plus fortes ; avec des poids initiaux à zéro, le perceptron converge en autant d’étapes, mais dans un réseau classique un taux trop grand fait diverger l’apprentissage.', 'starting_value' => '0.1'],
                    ['name' => 'range(10) (époques)', 'role' => 'Nombre maximal de passages complets sur les données.', 'effect_if_increased' => 'Laisse plus de chances de converger ; inutile si les erreurs tombent déjà à 0, et sans fin utile si les classes ne sont pas séparables.', 'starting_value' => '10 à 100'],
                    ['name' => 'scale (dans rng.normal)', 'role' => 'Dispersion de chaque nuage de points.', 'effect_if_increased' => 'Les nuages se chevauchent, les classes ne sont plus séparables et le nombre d’erreurs ne descend plus à 0.', 'starting_value' => '1.0'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'retropropagation-numpy',
        'title' => 'Rétropropagation : coder un petit réseau à la main',
        'level' => 'intermediaire',
        'summary' => 'Coder en NumPy un réseau à une couche cachée : propagation avant, calcul des gradients par rétropropagation, contrôle numérique du gradient et descente de gradient.',
        'principle' => 'Un réseau de neurones enchaîne des couches : chaque couche multiplie ses entrées par une matrice de poids, ajoute un biais et applique une activation non linéaire (ici tanh). La propagation avant (forward) calcule la prédiction puis la perte, qui mesure l’écart avec la vérité. Pour améliorer le réseau, il faut savoir comment la perte varie quand on modifie chaque poids : c’est le gradient. La rétropropagation (backpropagation) calcule tous ces gradients en un seul passage de la sortie vers l’entrée, en appliquant la règle de dérivation des fonctions composées couche après couche. Chaque poids est ensuite déplacé d’un petit pas dans la direction opposée à son gradient : c’est la descente de gradient. PyTorch et Keras automatisent exactement ce calcul ; le coder une fois à la main permet de comprendre ce qu’ils font et de diagnostiquer leurs problèmes.',
        'when_to_use' => [
            'Comprendre ce que font loss.backward() en PyTorch ou model.fit() en Keras.',
            'Vérifier une dérivée écrite à la main (nouvelle couche, nouvelle perte) par un contrôle numérique du gradient.',
            'Montrer qu’une couche cachée permet de résoudre un problème non linéaire comme le OU exclusif.',
        ],
        'when_to_avoid' => [
            'Pour entraîner un vrai réseau : utilisez PyTorch ou Keras, qui calculent les gradients automatiquement, sans erreur et sur GPU.',
            'Pour des données tabulaires classiques de taille modeste : un modèle à base d’arbres (gradient boosting) est souvent plus simple et plus performant.',
            'Quand le réseau a beaucoup de couches : le code à la main devient long et fragile.',
        ],
        'result_reading' => 'La première ligne compare le gradient analytique (calculé par rétropropagation) au gradient numérique (calculé par différence finie) pour un même poids : les deux nombres doivent coïncider sur au moins 5 ou 6 chiffres significatifs. Un écart important signifie une erreur dans les formules de rétropropagation. Viennent ensuite 6 lignes, aux époques 0, 400, 800, 1200, 1600 et 2000. À l’époque 0, la perte doit être proche de 0.69 (ln 2, la perte d’un modèle qui répond 0.5 partout) et la précision proche de 0.5 (le hasard). La perte doit ensuite diminuer régulièrement et la précision monter nettement au-dessus de 0.9. Si la perte augmente ou devient nan, le taux d’apprentissage est trop grand ; si elle stagne vers 0.69, le réseau n’apprend pas (taux trop petit ou erreur de signe dans la mise à jour).',
        'report_sentence' => null,
        'common_errors' => [
            'Se tromper de forme dans un produit matriciel (par exemple X @ dZ1 au lieu de X.T @ dZ1) : le gradient d’une matrice de poids a toujours la même forme que cette matrice.',
            'Oublier de diviser par le nombre d’exemples quand la perte est une moyenne : les gradients sont alors n fois trop grands.',
            'Initialiser tous les poids à zéro dans un réseau à couche cachée : tous les neurones cachés restent identiques et le réseau n’apprend pas plus qu’un seul neurone.',
            'Mettre à jour les poids dans le mauvais sens (+ au lieu de -) : la perte augmente au lieu de diminuer.',
            'Calculer log(0) quand une probabilité atteint exactement 0 ou 1 : ajoutez un petit epsilon, comme 1e-9 ici.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-numpy'],
        'variants' => [
            [
                'slug' => 'python-numpy',
                'language' => 'python',
                'libraries' => ['numpy'],
                'target_versions' => ['Python 3.12', 'NumPy 2.1'],
                'executed' => false,
                'code' => <<<'PY'
import numpy as np

# Données : 200 points, classe 1 si x1 et x2 ont le même signe (problème non linéaire).
rng = np.random.default_rng(42)
X = rng.uniform(-1, 1, size=(200, 2))                        # forme (200, 2)
y = (X[:, 0] * X[:, 1] > 0).astype(float).reshape(-1, 1)     # forme (200, 1)

# Paramètres : 2 entrées, 8 neurones cachés, 1 sortie.
params = {"W1": rng.normal(0, 0.5, (2, 8)), "b1": np.zeros((1, 8)),
          "W2": rng.normal(0, 0.5, (8, 1)), "b2": np.zeros((1, 1))}

def avant_arriere(p):
    # Propagation avant (forward)
    A1 = np.tanh(X @ p["W1"] + p["b1"])                      # (200, 8)
    P = 1 / (1 + np.exp(-(A1 @ p["W2"] + p["b2"])))          # (200, 1) : probabilités
    perte = -np.mean(y * np.log(P + 1e-9) + (1 - y) * np.log(1 - P + 1e-9))
    # Rétropropagation (backward) : de la sortie vers l'entrée
    dZ2 = (P - y) / len(X)                                   # (200, 1)
    dZ1 = (dZ2 @ p["W2"].T) * (1 - A1 ** 2)                  # (200, 8) ; 1 - tanh^2 = dérivée de tanh
    grads = {"W2": A1.T @ dZ2, "b2": dZ2.sum(axis=0, keepdims=True),   # (8, 1) et (1, 1)
             "W1": X.T @ dZ1, "b1": dZ1.sum(axis=0, keepdims=True)}    # (2, 8) et (1, 8)
    return perte, P, grads

# Contrôle du gradient : dérivée analytique contre dérivée numérique pour W2[0, 0].
perte, P, grads = avant_arriere(params)
eps = 1e-5
params["W2"][0, 0] += eps
perte_plus = avant_arriere(params)[0]
params["W2"][0, 0] -= 2 * eps
perte_moins = avant_arriere(params)[0]
params["W2"][0, 0] += eps                                    # on remet le poids à sa valeur
print("Analytique :", round(grads["W2"][0, 0], 6), "numérique :", round((perte_plus - perte_moins) / (2 * eps), 6))

# Descente de gradient sur toutes les données à chaque pas (full batch).
taux = 0.5
for epoque in range(2001):
    perte, P, grads = avant_arriere(params)
    for nom in params:
        params[nom] -= taux * grads[nom]
    if epoque % 400 == 0:
        precision = ((P > 0.5) == y).mean()
        print(f"Époque {epoque} : perte {perte:.4f}, précision {precision:.3f}")
PY,
                'explanations' => [
                    ['title' => 'Un problème qu’un seul neurone ne sait pas résoudre', 'explanation' => 'Les 200 points sont tirés uniformément dans le carré [-1, 1] x [-1, 1]. La classe vaut 1 dans les quarts haut droit et bas gauche : c’est un OU exclusif, qu’aucune droite ne sépare. reshape(-1, 1) donne à y la forme (200, 1), la même que la sortie du réseau, pour que les soustractions se fassent élément par élément.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Les paramètres du réseau', 'explanation' => 'W1 (2, 8) relie les 2 entrées aux 8 neurones cachés, b1 (1, 8) est leur biais ; W2 (8, 1) relie les neurones cachés à la sortie, b2 (1, 1) est le biais de sortie. Les poids sont tirés au hasard (écart-type 0.5) pour que les neurones cachés soient différents dès le départ ; les biais partent de zéro. Le dictionnaire permet de les parcourir tous dans la boucle.', 'line_start' => 8, 'line_end' => 10],
                    ['title' => 'Propagation avant', 'explanation' => 'X @ W1 + b1 donne, pour chaque point, 8 scores (forme (200, 8)) ; tanh les rend non linéaires. A1 @ W2 + b2 donne un score par point (200, 1), transformé en probabilité par la sigmoïde. La perte est l’entropie croisée binaire (log loss) moyenne : elle est faible quand P est proche de y.', 'line_start' => 12, 'line_end' => 16],
                    ['title' => 'Rétropropagation', 'explanation' => 'Pour une sigmoïde suivie de l’entropie croisée, la dérivée de la perte par rapport au score de sortie se simplifie en P - y, divisé par n car la perte est une moyenne. Le gradient de W2 est A1.T @ dZ2 : il a la forme de W2, (8, 1). On renvoie ensuite l’erreur vers la couche cachée avec dZ2 @ W2.T (200, 8), multipliée par la dérivée de tanh, 1 - A1 au carré. Les gradients des biais sont des sommes sur les exemples.', 'line_start' => 17, 'line_end' => 22],
                    ['title' => 'Contrôle numérique du gradient', 'explanation' => 'On décale un seul poids de +eps puis de -eps et on recalcule la perte : (perte_plus - perte_moins) / (2 eps) approche la dérivée. Si elle coïncide avec la valeur trouvée par rétropropagation, les formules sont justes. C’est le test standard quand on écrit des gradients à la main. On remet ensuite le poids à sa valeur d’origine.', 'line_start' => 24, 'line_end' => 32],
                    ['title' => 'Descente de gradient', 'explanation' => 'À chaque époque, on calcule la perte et les gradients sur les 200 points, puis on retire taux fois le gradient à chaque paramètre. Le -= modifie les tableaux du dictionnaire sur place. Toutes les 400 époques, on affiche la perte et la précision, calculée en seuillant les probabilités à 0.5.', 'line_start' => 34, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'taux', 'role' => 'Taux d’apprentissage : longueur du pas de descente de gradient.', 'effect_if_increased' => 'L’apprentissage va plus vite, mais au-delà d’un certain seuil la perte oscille ou explose (nan).', 'starting_value' => '0.1 à 1 pour ce petit réseau'],
                    ['name' => 'Nombre de neurones cachés (8)', 'role' => 'Largeur de la couche cachée, donc capacité du réseau.', 'effect_if_increased' => 'Le réseau peut tracer des frontières plus complexes, au risque de surapprendre sur peu de données.', 'starting_value' => '8 à 32'],
                    ['name' => 'Écart-type initial (0.5)', 'role' => 'Échelle des poids aléatoires de départ.', 'effect_if_increased' => 'Avec des poids trop grands, tanh sature (sorties à -1 ou 1, dérivée presque nulle) et l’apprentissage ralentit ; trop petits, le signal s’éteint.', 'starting_value' => '0.5 ici ; en pratique 1 / racine du nombre d’entrées'],
                    ['name' => 'eps', 'role' => 'Petit décalage utilisé pour la dérivée numérique.', 'effect_if_increased' => 'Trop grand, l’approximation est grossière ; trop petit (1e-12), les erreurs d’arrondi dominent.', 'starting_value' => '1e-5'],
                    ['name' => 'range(2001) (époques)', 'role' => 'Nombre de pas de descente de gradient.', 'effect_if_increased' => 'La perte continue de baisser sur l’entraînement, de plus en plus lentement.', 'starting_value' => '1000 à 5000'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'tenseurs-autograd-pytorch',
        'title' => 'Tenseurs et autograd avec PyTorch',
        'level' => 'intermediaire',
        'summary' => 'Manipuler des tenseurs PyTorch (formes, opérations, passage sur GPU) et laisser autograd calculer les gradients d’une régression linéaire.',
        'principle' => 'Un tenseur est un tableau de nombres à plusieurs dimensions, comme un tableau NumPy, avec deux informations de plus : son type (float32 en général) et l’appareil sur lequel il est stocké (CPU ou GPU). Un lot d’images en couleur est par exemple un tenseur de forme (N, C, H, W) : nombre d’images, canaux, hauteur, largeur. Sur un GPU, les mêmes opérations sont exécutées en parallèle sur des milliers de cœurs, ce qui accélère fortement l’entraînement. Autograd est le moteur de dérivation automatique de PyTorch : quand un tenseur porte requires_grad=True, PyTorch enregistre toutes les opérations faites avec lui dans un graphe de calcul. L’appel backward() parcourt ce graphe à l’envers (c’est la rétropropagation) et range la dérivée de la sortie par rapport à chaque tenseur dans son attribut grad. Vous n’écrivez plus les dérivées à la main.',
        'when_to_use' => [
            'Avant tout projet PyTorch : les tenseurs et leurs formes sont la base de chaque modèle.',
            'Pour optimiser une fonction dérivable quelconque (modèle statistique sur mesure, perte originale) sans calculer les dérivées vous-même.',
            'Pour accélérer des calculs matriciels lourds sur GPU.',
        ],
        'when_to_avoid' => [
            'Pour du calcul numérique simple sur CPU sans gradient : NumPy suffit et s’intègre mieux à pandas et scikit-learn.',
            'Pour une régression linéaire classique : statsmodels ou scikit-learn donnent la solution exacte et les tests associés.',
            'Quand vous n’avez pas de GPU et des données tabulaires de petite taille : le gain de PyTorch est faible.',
        ],
        'result_reading' => 'La première ligne affiche torch.Size([2, 3]) et torch.float32. Les deux suivantes doivent afficher torch.Size([8, 3]) puis torch.Size([8, 3072]) (3 x 32 x 32 = 3072). L’appareil est cuda:0 si un GPU NVIDIA est disponible, cpu sinon. La dérivée de w^3 + 4w en w = 2 vaut 3 x 4 + 4 = 16 : vous devez lire tensor(16.). Pour la régression, les données sont générées avec une pente de 3 et une origine de 1 : les valeurs apprises doivent en être proches (à quelques centièmes près, à cause du bruit). Si elles restent loin, augmentez le nombre d’étapes ; si elles valent nan, le taux de 0.5 est trop grand pour vos données. La dernière ligne affiche un tableau NumPy d’un seul élément.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier de remettre les gradients à zéro : PyTorch les additionne d’un backward() à l’autre, ce qui fausse la mise à jour.',
            'Modifier un tenseur qui demande un gradient en dehors de torch.no_grad() : PyTorch lève une erreur ou enregistre la mise à jour dans le graphe.',
            'Mélanger des tenseurs sur des appareils différents (l’un sur cuda, l’autre sur cpu) : l’opération échoue avec « Expected all tensors to be on the same device ».',
            'Appeler .numpy() sur un tenseur qui est sur GPU ou qui demande un gradient : il faut d’abord .detach().cpu().',
            'Se tromper de forme : view échoue si le nombre total d’éléments ne correspond pas. Affichez .shape à chaque étape.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'etape-entrainer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import torch

# 1. Créer des tenseurs : des tableaux comme en NumPy, avec un type et un appareil.
torch.manual_seed(42)
a = torch.tensor([[1.0, 2.0], [3.0, 4.0]])      # forme (2, 2), type float32
b = torch.ones(2, 3)                             # forme (2, 3)
c = a @ b                                        # produit matriciel : forme (2, 3)
print(c.shape, c.dtype)
x = torch.randn(8, 3, 32, 32)                    # un lot de 8 images en couleur 32x32
print(x.mean(dim=(2, 3)).shape)                  # moyenne par image et par canal : (8, 3)
print(x.view(8, -1).shape)                       # aplatir chaque image : (8, 3072)

# 2. Utiliser le GPU s'il est disponible.
appareil = "cuda" if torch.cuda.is_available() else "cpu"
x = x.to(appareil)
print("Appareil :", x.device)

# 3. Autograd : PyTorch calcule les dérivées automatiquement.
w = torch.tensor(2.0, requires_grad=True)
f = w ** 3 + 4 * w                               # f(w) = w^3 + 4w
f.backward()                                     # calcule df/dw et le range dans w.grad
print("df/dw en w = 2 :", w.grad)                # attendu : 3 * 2^2 + 4 = 16

# 4. Une régression linéaire apprise avec autograd et une descente de gradient.
X = torch.rand(100, 1, device=appareil)          # forme (100, 1)
y = 3 * X + 1 + 0.1 * torch.randn(100, 1, device=appareil)
pente = torch.zeros(1, requires_grad=True, device=appareil)
origine = torch.zeros(1, requires_grad=True, device=appareil)
for etape in range(500):
    perte = ((pente * X + origine - y) ** 2).mean()
    perte.backward()                             # remplit pente.grad et origine.grad
    with torch.no_grad():                        # mise à jour hors du graphe de calcul
        pente -= 0.5 * pente.grad
        origine -= 0.5 * origine.grad
    pente.grad.zero_()                           # sinon les gradients s'additionnent
    origine.grad.zero_()
print("pente :", round(pente.item(), 3), "origine :", round(origine.item(), 3))

# 5. Revenir à NumPy : tenseur détaché du graphe et ramené sur le CPU.
print(pente.detach().cpu().numpy())
PY,
                'explanations' => [
                    ['title' => 'Créer et transformer des tenseurs', 'explanation' => 'torch.tensor crée un tenseur à partir d’une liste ; les nombres à virgule donnent le type float32. torch.ones(2, 3) crée un tenseur de uns. @ est le produit matriciel : (2, 2) fois (2, 3) donne (2, 3). torch.randn(8, 3, 32, 32) imite un lot de 8 images RVB de 32 x 32 pixels, au format (N, C, H, W) de PyTorch. mean(dim=(2, 3)) fait la moyenne sur la hauteur et la largeur, ce qui laisse (8, 3). view(8, -1) aplatit chaque image ; -1 laisse PyTorch calculer la dimension restante, 3072.', 'line_start' => 1, 'line_end' => 11],
                    ['title' => 'Choisir l’appareil', 'explanation' => 'torch.cuda.is_available() renvoie True si un GPU NVIDIA et CUDA sont installés. .to(appareil) renvoie une copie du tenseur sur cet appareil : il faut réaffecter le résultat. Sur un Mac récent, on peut utiliser "mps" à la place de "cuda".', 'line_start' => 13, 'line_end' => 16],
                    ['title' => 'Une première dérivée automatique', 'explanation' => 'requires_grad=True demande à PyTorch de suivre les opérations faites avec w. f est calculé normalement, mais PyTorch mémorise comment. f.backward() calcule df/dw et le stocke dans w.grad. On peut vérifier à la main : la dérivée de w^3 + 4w est 3w^2 + 4, soit 16 en w = 2.', 'line_start' => 18, 'line_end' => 22],
                    ['title' => 'Préparer une régression', 'explanation' => 'On génère 100 valeurs de X entre 0 et 1 (forme (100, 1)) et y = 3X + 1 plus un petit bruit. La pente et l’origine sont deux tenseurs d’un élément, initialisés à 0, qui demandent un gradient : ce sont les paramètres à apprendre. Tous les tenseurs sont créés directement sur l’appareil choisi.', 'line_start' => 24, 'line_end' => 28],
                    ['title' => 'La boucle de descente de gradient', 'explanation' => 'À chaque étape, on calcule l’erreur quadratique moyenne, puis backward() remplit pente.grad et origine.grad. La mise à jour se fait dans torch.no_grad(), sinon PyTorch l’ajouterait au graphe. On remet enfin les gradients à zéro avec zero_(), car backward() les additionne. item() convertit un tenseur d’un élément en nombre Python.', 'line_start' => 29, 'line_end' => 37],
                    ['title' => 'Retour vers NumPy', 'explanation' => 'detach() crée un tenseur qui ne demande plus de gradient, cpu() le ramène en mémoire centrale, numpy() le convertit en tableau NumPy. Cet enchaînement est nécessaire pour passer un résultat à matplotlib ou pandas.', 'line_start' => 39, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'requires_grad', 'role' => 'Indique à autograd qu’il faut calculer la dérivée par rapport à ce tenseur.', 'effect_if_increased' => 'Mis à True sur des tenseurs qui ne sont pas des paramètres, il consomme de la mémoire et du temps pour rien.', 'starting_value' => 'True pour les paramètres, False (défaut) pour les données'],
                    ['name' => 'device (appareil)', 'role' => 'Emplacement du tenseur : "cpu", "cuda" ou "mps".', 'effect_if_increased' => 'Le GPU accélère les gros calculs ; pour de tout petits tenseurs, la copie vers le GPU coûte plus qu’elle ne rapporte.', 'starting_value' => '"cuda" si disponible, sinon "cpu"'],
                    ['name' => 'Taux 0.5', 'role' => 'Pas de la descente de gradient dans la boucle.', 'effect_if_increased' => 'Convergence plus rapide jusqu’à un seuil, puis oscillations et divergence.', 'starting_value' => '0.1 à 0.5 pour ce problème'],
                    ['name' => 'dim', 'role' => 'Dimensions sur lesquelles une réduction (mean, sum) est calculée.', 'effect_if_increased' => 'Réduire sur plus de dimensions donne un résultat plus petit ; sans dim, on obtient un seul nombre.', 'starting_value' => '(2, 3) pour une moyenne par canal'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'boucle-entrainement-pytorch',
        'title' => 'Boucle d’entraînement : Dataset, DataLoader, perte et optimiseur',
        'level' => 'intermediaire',
        'summary' => 'Entraîner un premier réseau sur MNIST : charger les images avec Dataset et DataLoader, définir le modèle, la perte et l’optimiseur, puis écrire la boucle en PyTorch ou utiliser fit en Keras.',
        'principle' => 'Entraîner un réseau de neurones suit toujours le même schéma. Un Dataset sait renvoyer un exemple (une image et son étiquette) à partir de son numéro. Un DataLoader regroupe ces exemples en lots (batches, par exemple 64 images) et les mélange à chaque époque. Pour chaque lot, la boucle répète cinq étapes : remettre les gradients à zéro, calculer les prédictions (propagation avant), calculer la perte, rétropropager pour obtenir les gradients, puis laisser l’optimiseur mettre à jour les poids. Une époque correspond à un passage sur toutes les données d’entraînement. Après chaque époque, on évalue le modèle sur des données qu’il n’a pas vues, en mode évaluation et sans calcul de gradient. En PyTorch, vous écrivez cette boucle vous-même ; en Keras, compile puis fit l’écrivent pour vous.',
        'when_to_use' => [
            'Pour tout entraînement supervisé d’un réseau : classification d’images, de textes, régression sur données tabulaires.',
            'Quand les données ne tiennent pas en mémoire : le DataLoader les charge lot par lot.',
            'Comme squelette réutilisable : seuls le modèle, la perte et le Dataset changent d’un projet à l’autre.',
        ],
        'when_to_avoid' => [
            'Pour un petit tableau de données : un perceptron multicouche de scikit-learn ou un gradient boosting demandent beaucoup moins de code.',
            'Si une bibliothèque de plus haut niveau couvre déjà votre cas (Keras fit, PyTorch Lightning, Trainer de Hugging Face) et que vous n’avez pas besoin de contrôler chaque étape.',
            'Sans jeu de validation ou de test séparé : vous ne pourrez pas savoir si le modèle généralise.',
        ],
        'result_reading' => 'En PyTorch, le programme affiche une ligne par époque, soit 3 lignes. La perte moyenne d’entraînement doit diminuer d’une époque à l’autre ; pour ce petit réseau sur MNIST, elle passe en général sous 0.3 dès la première époque, puis continue de baisser. La précision sur le jeu de test (10 000 images) doit se situer vers 0.95 à 0.98. En Keras, fit affiche une barre de progression par époque avec loss, accuracy, val_loss et val_accuracy ; summary indique environ 100 000 paramètres (784 x 128 + 128 + 128 x 10 + 10 = 101 770). Signes d’un problème : une perte qui ne baisse pas (taux d’apprentissage trop faible ou zero_grad oublié), une perte nan (taux trop fort, données non normalisées), une précision test bloquée vers 0.10 (le modèle prédit toujours la même classe).',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier optimiseur.zero_grad() : les gradients des lots précédents s’accumulent et l’entraînement devient instable.',
            'Oublier modele.eval() et torch.no_grad() pendant l’évaluation : le dropout et la batch normalization se comportent comme à l’entraînement et la mémoire se remplit inutilement.',
            'Ajouter un softmax en sortie avant nn.CrossEntropyLoss : cette perte applique déjà le softmax, il faut lui donner les logits bruts. En Keras, l’équivalent est from_logits=True.',
            'Mettre shuffle=True sur le jeu de test ou oublier shuffle=True sur le jeu d’entraînement.',
            'Laisser le modèle sur le GPU et les données sur le CPU (ou l’inverse) : chaque lot doit être envoyé sur le même appareil que le modèle.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-classification', 'objectif-traiter-images', 'etape-entrainer', 'outil-pytorch', 'outil-keras'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch import nn
from torch.utils.data import DataLoader
from torchvision import datasets, transforms

torch.manual_seed(42)
appareil = "cuda" if torch.cuda.is_available() else "cpu"

# Dataset : MNIST, chiffres manuscrits 28x28 en niveaux de gris, convertis en tenseurs (1, 28, 28).
transformation = transforms.Compose([transforms.ToTensor(), transforms.Normalize((0.1307,), (0.3081,))])
entrainement = datasets.MNIST("donnees", train=True, download=True, transform=transformation)
test = datasets.MNIST("donnees", train=False, download=True, transform=transformation)
# DataLoader : lots de 64 images, mélangés à chaque époque.
charge_train = DataLoader(entrainement, batch_size=64, shuffle=True)
charge_test = DataLoader(test, batch_size=256)

# Modèle : (64, 1, 28, 28) aplati en (64, 784), puis (64, 128), puis (64, 10).
modele = nn.Sequential(nn.Flatten(), nn.Linear(784, 128), nn.ReLU(), nn.Linear(128, 10)).to(appareil)
critere = nn.CrossEntropyLoss()                  # attend des logits et des étiquettes entières
optimiseur = torch.optim.Adam(modele.parameters(), lr=1e-3)

for epoque in range(3):
    modele.train()
    perte_cumulee = 0.0
    for images, etiquettes in charge_train:      # images (64, 1, 28, 28), etiquettes (64,)
        images, etiquettes = images.to(appareil), etiquettes.to(appareil)
        optimiseur.zero_grad()                   # 1. remettre les gradients à zéro
        logits = modele(images)                  # 2. propagation avant : (64, 10)
        perte = critere(logits, etiquettes)      # 3. perte moyenne sur le lot
        perte.backward()                         # 4. rétropropagation
        optimiseur.step()                        # 5. mise à jour des poids
        perte_cumulee += perte.item() * len(images)

    modele.eval()
    correct = 0
    with torch.no_grad():                        # pas de gradient pendant l'évaluation
        for images, etiquettes in charge_test:
            predictions = modele(images.to(appareil)).argmax(dim=1)   # (256,)
            correct += (predictions == etiquettes.to(appareil)).sum().item()
    print(f"Époque {epoque + 1} : perte {perte_cumulee / len(entrainement):.4f}, "
          f"précision test {correct / len(test):.3f}")
PY,
                'explanations' => [
                    ['title' => 'Imports et appareil', 'explanation' => 'nn contient les couches et les pertes, DataLoader le chargement par lots, torchvision les jeux d’images classiques. La graine rend l’initialisation des poids et le mélange reproductibles. Le modèle et les données iront sur le GPU s’il existe.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Dataset et DataLoader', 'explanation' => 'datasets.MNIST télécharge les 60 000 images d’entraînement et les 10 000 de test dans le dossier donnees. ToTensor convertit chaque image en tenseur (1, 28, 28) de valeurs entre 0 et 1 ; Normalize les centre et les réduit avec la moyenne et l’écart-type de MNIST. Le DataLoader d’entraînement renvoie des lots de 64 images mélangés à chaque époque ; celui du test n’a pas besoin d’être mélangé.', 'line_start' => 9, 'line_end' => 15],
                    ['title' => 'Modèle, perte, optimiseur', 'explanation' => 'nn.Sequential enchaîne les couches : Flatten aplatit chaque image en 784 valeurs, Linear(784, 128) est une couche dense, ReLU l’activation, Linear(128, 10) donne un score (logit) par chiffre. CrossEntropyLoss combine softmax et log loss : elle prend les logits et les étiquettes entières 0 à 9. Adam ajuste tous les paramètres du modèle avec un taux de 0.001.', 'line_start' => 17, 'line_end' => 20],
                    ['title' => 'La boucle d’entraînement', 'explanation' => 'modele.train() active le mode entraînement. Pour chaque lot, on envoie les tenseurs sur l’appareil, puis on applique les cinq étapes numérotées dans les commentaires. perte.item() est la perte moyenne du lot ; la multiplier par la taille du lot permet d’obtenir ensuite la perte moyenne exacte sur l’époque, même si le dernier lot est plus petit.', 'line_start' => 22, 'line_end' => 32],
                    ['title' => 'Évaluer après chaque époque', 'explanation' => 'modele.eval() passe en mode évaluation, torch.no_grad() désactive le suivi des gradients. argmax(dim=1) choisit pour chaque image la classe au plus grand logit (forme (256,)). On compte les bonnes réponses, puis on affiche la perte moyenne d’entraînement et la précision sur les 10 000 images de test.', 'line_start' => 34, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'batch_size', 'role' => 'Nombre d’exemples traités avant chaque mise à jour des poids.', 'effect_if_increased' => 'Gradients moins bruités et calcul plus efficace sur GPU, mais plus de mémoire et moins de mises à jour par époque.', 'starting_value' => '32 à 128'],
                    ['name' => 'shuffle', 'role' => 'Mélange les exemples à chaque époque.', 'effect_if_increased' => 'True est indispensable à l’entraînement ; False suffit pour l’évaluation.', 'starting_value' => 'True (entraînement), False (test)'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage de l’optimiseur Adam.', 'effect_if_increased' => 'Apprentissage plus rapide au début, puis perte instable ou nan si la valeur est trop forte.', 'starting_value' => '1e-3'],
                    ['name' => 'range(3) (époques)', 'role' => 'Nombre de passages sur tout le jeu d’entraînement.', 'effect_if_increased' => 'La perte d’entraînement continue de baisser ; la précision test finit par plafonner, voire baisser (surapprentissage).', 'starting_value' => '5 à 20'],
                    ['name' => 'Normalize((0.1307,), (0.3081,))', 'role' => 'Centre et réduit les pixels avec la moyenne et l’écart-type de MNIST.', 'effect_if_increased' => 'Sans normalisation, l’entraînement est plus lent et plus sensible au taux d’apprentissage.', 'starting_value' => 'Statistiques calculées sur le jeu d’entraînement'],
                ],
            ],
            [
                'slug' => 'python-keras',
                'language' => 'python',
                'libraries' => ['keras'],
                'target_versions' => ['Python 3.12', 'Keras 3.6', 'TensorFlow 2.18'],
                'executed' => false,
                'code' => <<<'PY'
import keras
from keras import layers

keras.utils.set_random_seed(42)

# MNIST : tableaux NumPy (60000, 28, 28) et (10000, 28, 28), entiers de 0 à 255.
(x_train, y_train), (x_test, y_test) = keras.datasets.mnist.load_data()
x_train = x_train.astype("float32") / 255.0      # valeurs ramenées entre 0 et 1
x_test = x_test.astype("float32") / 255.0

# Même réseau que la version PyTorch : 784 entrées, 128 neurones cachés, 10 sorties.
modele = keras.Sequential([
    keras.Input(shape=(28, 28)),
    layers.Flatten(),                            # (None, 784) ; None = taille du lot
    layers.Dense(128, activation="relu"),        # (None, 128)
    layers.Dense(10),                            # (None, 10) : logits, sans softmax
])
modele.summary()

# compile réunit l'optimiseur, la perte et les métriques suivies.
modele.compile(
    optimizer=keras.optimizers.Adam(learning_rate=1e-3),
    loss=keras.losses.SparseCategoricalCrossentropy(from_logits=True),
    metrics=["accuracy"],
)

# fit écrit la boucle à votre place : lots, gradients, mises à jour, validation.
historique = modele.fit(x_train, y_train, batch_size=64, epochs=3, validation_split=0.1)
perte_test, precision_test = modele.evaluate(x_test, y_test, verbose=0)
print(f"Précision test : {precision_test:.3f}")
print(historique.history["val_loss"])
PY,
                'explanations' => [
                    ['title' => 'Imports et graine', 'explanation' => 'Keras 3 s’importe directement (import keras) et fonctionne avec TensorFlow, PyTorch ou JAX comme moteur de calcul. set_random_seed fixe en une fois les graines de Python, NumPy et du moteur.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Charger et normaliser MNIST', 'explanation' => 'load_data télécharge MNIST et renvoie des tableaux NumPy : x_train a la forme (60000, 28, 28) et y_train (60000,), avec des étiquettes entières de 0 à 9. Diviser par 255 ramène les pixels entre 0 et 1. Ici, pas de Dataset ni de DataLoader : Keras découpe lui-même les tableaux en lots.', 'line_start' => 6, 'line_end' => 9],
                    ['title' => 'Définir le modèle', 'explanation' => 'keras.Input déclare la forme d’un exemple, sans la taille du lot, notée None dans les formes affichées. Flatten, puis Dense(128, relu), puis Dense(10) reproduisent le réseau PyTorch. summary affiche chaque couche, la forme de sa sortie et son nombre de paramètres.', 'line_start' => 11, 'line_end' => 18],
                    ['title' => 'Compiler', 'explanation' => 'compile associe l’optimiseur Adam, la perte et la métrique. SparseCategoricalCrossentropy accepte des étiquettes entières (sans encodage one-hot) ; from_logits=True indique que la dernière couche n’a pas de softmax, comme pour CrossEntropyLoss en PyTorch.', 'line_start' => 20, 'line_end' => 25],
                    ['title' => 'Entraîner et évaluer', 'explanation' => 'fit exécute la boucle d’entraînement : lots de 64, 3 époques. validation_split=0.1 met de côté les derniers 10 % de x_train pour mesurer val_loss et val_accuracy à chaque époque. evaluate calcule la perte et la précision sur le jeu de test. historique.history garde les valeurs de chaque époque, utiles pour tracer les courbes d’apprentissage.', 'line_start' => 27, 'line_end' => 31],
                ],
                'parameters' => [
                    ['name' => 'batch_size', 'role' => 'Nombre d’exemples par lot.', 'effect_if_increased' => 'Moins de mises à jour par époque, gradients plus stables, plus de mémoire.', 'starting_value' => '32 à 128'],
                    ['name' => 'epochs', 'role' => 'Nombre de passages sur les données d’entraînement.', 'effect_if_increased' => 'Meilleur ajustement jusqu’à un plafond, puis surapprentissage visible sur val_loss.', 'starting_value' => '5 à 20'],
                    ['name' => 'validation_split', 'role' => 'Part des données d’entraînement réservée à la validation (prise à la fin du tableau, sans mélange).', 'effect_if_increased' => 'Mesure de validation plus fiable, mais moins d’exemples pour apprendre.', 'starting_value' => '0.1 à 0.2'],
                    ['name' => 'from_logits', 'role' => 'Indique si la perte reçoit des scores bruts (True) ou des probabilités (False).', 'effect_if_increased' => 'Une valeur incohérente avec la dernière couche fausse la perte sans provoquer d’erreur.', 'starting_value' => 'True si la dernière couche n’a pas d’activation'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'optimiseurs-taux-apprentissage',
        'title' => 'Optimiseurs et taux d’apprentissage : SGD, Adam, AdamW, planification',
        'level' => 'intermediaire',
        'summary' => 'Comparer SGD, SGD avec momentum, Adam et AdamW sur un même réseau, et faire décroître le taux d’apprentissage avec un planificateur (scheduler).',
        'principle' => 'L’optimiseur décide comment les poids sont modifiés à partir des gradients. SGD (descente de gradient stochastique) retire au poids une fraction fixe de son gradient, calculé sur un lot : c’est la version la plus simple. Le momentum ajoute une mémoire des pas précédents, comme une bille qui prend de l’élan, ce qui accélère dans les directions stables et amortit les oscillations. Adam adapte en plus le pas de chaque poids selon l’historique de ses gradients : il converge vite sans réglage fin, ce qui en fait un bon choix par défaut. AdamW est Adam avec un weight decay (rappel des poids vers zéro) appliqué correctement, séparé du gradient ; c’est l’optimiseur standard des transformers. Le taux d’apprentissage (learning rate) reste le réglage le plus important : trop grand, la perte explose ; trop petit, l’apprentissage n’avance pas. Un planificateur (scheduler) le fait varier pendant l’entraînement, en général grand au début puis de plus en plus petit pour affiner.',
        'when_to_use' => [
            'Votre entraînement est lent, instable ou stagne : changer d’optimiseur ou de taux est le premier réglage à essayer.',
            'Vous entraînez plusieurs époques et voulez un dernier tiers d’entraînement plus fin grâce à un taux décroissant.',
            'Vous comparez des modèles : fixez le même optimiseur et la même planification pour que la comparaison soit honnête.',
        ],
        'when_to_avoid' => [
            'Ne changez pas d’optimiseur pour corriger un problème de données (étiquettes fausses, pas de normalisation) : aucun optimiseur ne le compensera.',
            'Ne comparez pas des optimiseurs avec le même taux d’apprentissage : SGD demande en général un taux 10 à 100 fois plus grand qu’Adam.',
            'Évitez une planification complexe sur un très court entraînement : elle n’a pas le temps d’agir et ajoute des réglages.',
        ],
        'result_reading' => 'Le programme affiche 4 lignes, une par optimiseur, avec la perte finale sur les 1000 exemples et le taux final. La perte part d’environ 0.69 (ln 2) pour un modèle qui répond au hasard sur 2 classes. Avec ces réglages, SGD simple doit être nettement en retard (perte encore élevée, par exemple au-dessus de 0.3), alors que SGD avec momentum, Adam et AdamW doivent atteindre des pertes bien plus basses. Adam et AdamW doivent donner des valeurs voisines ; AdamW un peu plus haute à cause du weight decay, qui limite l’ajustement. Le taux final affiché vaut 0.0e+00 pour tous : la décroissance en cosinus arrive à 0 après T_max époques. Les valeurs exactes varient selon la version de PyTorch et le matériel ; seul le classement compte ici. Si une perte vaut nan, le taux de cet optimiseur est trop grand.',
        'report_sentence' => null,
        'common_errors' => [
            'Appeler scheduler.step() à chaque lot alors que T_max est compté en époques (ou l’inverse) : le taux décroît beaucoup trop vite ou trop lentement.',
            'Appeler scheduler.step() avant optimiseur.step() : PyTorch affiche un avertissement et la première valeur du taux est sautée.',
            'Utiliser Adam avec weight_decay en pensant obtenir AdamW : dans Adam, la pénalité passe par le gradient et est atténuée par l’adaptation du pas. Utilisez AdamW.',
            'Garder un taux d’apprentissage trouvé pour un batch_size donné après avoir changé ce batch_size : les deux sont liés.',
            'Conclure sur un seul essai : la comparaison d’optimiseurs dépend de la graine ; répétez avec plusieurs graines avant de trancher.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-optimiser', 'etape-entrainer', 'outil-pytorch'],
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

# Données synthétiques : 1000 exemples, 20 variables, 2 classes.
torch.manual_seed(42)
X = torch.randn(1000, 20)                                        # (1000, 20)
y = (X[:, :5].sum(dim=1) + 0.5 * torch.randn(1000) > 0).long()   # (1000,)

def creer_modele():
    torch.manual_seed(0)                       # mêmes poids de départ pour chaque optimiseur
    return nn.Sequential(nn.Linear(20, 64), nn.ReLU(), nn.Linear(64, 2))

def entrainer(nom, epoques=30):
    modele = creer_modele()
    if nom == "SGD":
        opt = torch.optim.SGD(modele.parameters(), lr=0.01)
    elif nom == "SGD + momentum":
        opt = torch.optim.SGD(modele.parameters(), lr=0.01, momentum=0.9)
    elif nom == "Adam":
        opt = torch.optim.Adam(modele.parameters(), lr=1e-3)
    else:
        opt = torch.optim.AdamW(modele.parameters(), lr=1e-3, weight_decay=0.01)
    # Planification : le taux décroît en cosinus, de sa valeur initiale jusqu'à 0.
    planif = torch.optim.lr_scheduler.CosineAnnealingLR(opt, T_max=epoques)
    critere = nn.CrossEntropyLoss()
    for epoque in range(epoques):
        for debut in range(0, 1000, 50):                       # 20 lots de 50 exemples
            xb, yb = X[debut:debut + 50], y[debut:debut + 50]   # (50, 20) et (50,)
            opt.zero_grad()
            perte = critere(modele(xb), yb)
            perte.backward()
            opt.step()
        planif.step()                                           # une fois par époque
    with torch.no_grad():
        perte_finale = critere(modele(X), y).item()
    return perte_finale, opt.param_groups[0]["lr"]

for nom in ["SGD", "SGD + momentum", "Adam", "AdamW"]:
    perte, dernier_taux = entrainer(nom)
    print(f"{nom:15s} perte finale {perte:.4f}, taux final {dernier_taux:.1e}")
PY,
                'explanations' => [
                    ['title' => 'Des données faciles à contrôler', 'explanation' => 'X contient 1000 exemples de 20 variables normales. La classe vaut 1 quand la somme des 5 premières variables, plus un bruit, est positive : un problème simple, que tous les optimiseurs devraient finir par résoudre. .long() convertit les booléens en entiers 0 et 1, le type attendu par CrossEntropyLoss.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Le même modèle de départ pour tous', 'explanation' => 'creer_modele refixe la graine avant de créer le réseau : les quatre optimiseurs partent exactement des mêmes poids. Sans cela, une partie des différences viendrait de l’initialisation et non de l’optimiseur.', 'line_start' => 9, 'line_end' => 11],
                    ['title' => 'Choisir l’optimiseur', 'explanation' => 'Chaque optimiseur reçoit modele.parameters(), la liste des poids à modifier. SGD utilise un taux de 0.01 ; avec momentum=0.9, chaque pas garde 90 % de la direction du pas précédent. Adam et AdamW utilisent le taux par défaut habituel, 0.001. weight_decay=0.01 dans AdamW retire à chaque pas une petite fraction de chaque poids.', 'line_start' => 13, 'line_end' => 22],
                    ['title' => 'Planifier le taux d’apprentissage', 'explanation' => 'CosineAnnealingLR fait suivre au taux une demi-période de cosinus : il part de la valeur donnée à l’optimiseur et atteint 0 après T_max appels à planif.step(). D’autres planificateurs existent : StepLR (division par 10 toutes les k époques), OneCycleLR (montée puis descente, appelé à chaque lot), ReduceLROnPlateau (baisse quand la perte de validation stagne).', 'line_start' => 23, 'line_end' => 25],
                    ['title' => 'Entraîner par lots', 'explanation' => 'Chaque époque parcourt les 1000 exemples en 20 lots de 50 (formes (50, 20) et (50,)) et applique zero_grad, propagation avant, backward et step. Pour simplifier, les lots ne sont pas mélangés ; dans un vrai projet, utilisez un DataLoader avec shuffle=True. planif.step() est appelé une fois par époque, après les mises à jour. À la fin, on mesure la perte sur toutes les données et on lit le taux courant dans opt.param_groups.', 'line_start' => 26, 'line_end' => 36],
                    ['title' => 'Comparer', 'explanation' => 'La boucle entraîne un modèle neuf avec chaque optimiseur et affiche sa perte finale. Le format :15s aligne les noms sur 15 caractères, :.1e affiche le taux en notation scientifique.', 'line_start' => 38, 'line_end' => 40],
                ],
                'parameters' => [
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage : taille des pas de mise à jour.', 'effect_if_increased' => 'Apprentissage plus rapide jusqu’à un seuil, puis oscillations et perte nan.', 'starting_value' => '0.01 à 0.1 pour SGD, 1e-3 pour Adam et AdamW'],
                    ['name' => 'momentum', 'role' => 'Part de la direction précédente conservée à chaque pas de SGD.', 'effect_if_increased' => 'Plus d’élan : accélère, mais au-delà de 0.95 le modèle peut dépasser le minimum et osciller.', 'starting_value' => '0.9'],
                    ['name' => 'weight_decay', 'role' => 'Force du rappel des poids vers zéro (régularisation).', 'effect_if_increased' => 'Modèle plus simple et moins de surapprentissage ; trop fort, il sous-apprend.', 'starting_value' => '0.01 (jusqu’à 0.05 ou 0.1 pour les transformers)'],
                    ['name' => 'T_max', 'role' => 'Nombre d’appels à scheduler.step() pour descendre du taux initial à eta_min (0 par défaut).', 'effect_if_increased' => 'Décroissance plus lente ; s’il dépasse le nombre réel d’étapes, le taux ne descend jamais jusqu’en bas.', 'starting_value' => 'Le nombre d’époques (ou de lots si step est appelé par lot)'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'regularisation-reseaux-neurones',
        'title' => 'Régulariser un réseau : dropout, batch normalization, weight decay, early stopping',
        'level' => 'intermediaire',
        'summary' => 'Limiter le surapprentissage d’un réseau de neurones avec le dropout, la batch normalization, le weight decay et l’arrêt précoce (early stopping) en PyTorch.',
        'principle' => 'Un réseau de neurones a souvent beaucoup plus de paramètres que d’exemples : il peut apprendre par cœur les données d’entraînement et mal prédire les nouvelles (surapprentissage). Plusieurs techniques le freinent. Le dropout éteint au hasard une partie des neurones à chaque lot pendant l’entraînement, ce qui empêche le réseau de dépendre d’un petit nombre d’entre eux. La batch normalization (normalisation par lot) recentre et réduit les sorties d’une couche à partir des statistiques du lot : l’entraînement est plus stable et tolère un taux d’apprentissage plus grand, avec un léger effet régularisant. Le weight decay pénalise les grands poids et pousse vers un modèle plus simple. L’early stopping (arrêt précoce) surveille la perte de validation et arrête l’entraînement quand elle ne s’améliore plus, en gardant les poids de la meilleure époque. Dropout et batch normalization se comportent différemment en entraînement et en évaluation, d’où l’importance de model.train() et model.eval().',
        'when_to_use' => [
            'La perte d’entraînement continue de baisser alors que la perte de validation remonte : c’est le signe du surapprentissage.',
            'Vous avez peu de données par rapport à la taille du réseau.',
            'L’entraînement est instable (perte qui oscille fortement) : la batch normalization aide souvent.',
        ],
        'when_to_avoid' => [
            'Le modèle sous-apprend (pertes d’entraînement et de validation hautes toutes les deux) : régulariser aggrave le problème, il faut au contraire un modèle plus grand ou plus d’époques.',
            'Évitez la batch normalization avec de très petits lots (2 à 4 exemples) : les statistiques du lot sont trop bruitées ; préférez LayerNorm ou GroupNorm.',
            'N’utilisez pas le jeu de test pour l’early stopping : il deviendrait un jeu de validation et ne mesurerait plus la performance réelle.',
        ],
        'result_reading' => 'Le programme affiche « Arrêt à l’époque … » si l’early stopping se déclenche avant 200 époques, ce qui est attendu ici : avec 200 exemples d’entraînement et 50 variables dont seulement 2 utiles, la perte de validation cesse vite de baisser, en général après quelques dizaines d’époques. La dernière ligne donne la meilleure perte de validation, celle des poids rechargés ; elle doit être nettement inférieure à 0.69 (le hasard sur deux classes). Pour voir l’effet de la régularisation, relancez avec p=0.0 et weight_decay=0 : la perte de validation minimale doit être atteinte plus tôt et remonter plus vite ensuite. Si l’arrêt survient dès les toutes premières époques, la patience est trop courte ou le taux trop grand.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier model.eval() avant la validation : le dropout reste actif et la BatchNorm utilise les statistiques du lot, ce qui rend la mesure bruitée et pessimiste.',
            'Recharger le dernier modèle au lieu du meilleur : sans copie des poids (state_dict) à la meilleure époque, l’early stopping ne sert qu’à gagner du temps.',
            'Copier state_dict() sans deepcopy : on garde une référence vers les tenseurs, qui continuent d’être modifiés par l’entraînement.',
            'Mettre un dropout très fort (p=0.8) partout, y compris dans un petit réseau : le modèle sous-apprend.',
            'Combiner tous les régularisateurs au maximum sans mesurer : ajoutez-les un par un et comparez la perte de validation.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-classification', 'etape-entrainer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
import copy
import torch
from torch import nn

# Petit jeu synthétique (300 exemples, 50 variables) : facile à surapprendre.
torch.manual_seed(42)
X = torch.randn(300, 50)                                         # (300, 50)
y = (X[:, 0] - X[:, 1] + 0.8 * torch.randn(300) > 0).long()      # (300,)
X_train, y_train, X_val, y_val = X[:200], y[:200], X[200:], y[200:]

# Batch normalization après chaque couche linéaire, dropout après l'activation.
modele = nn.Sequential(
    nn.Linear(50, 128), nn.BatchNorm1d(128), nn.ReLU(), nn.Dropout(p=0.5),
    nn.Linear(128, 128), nn.BatchNorm1d(128), nn.ReLU(), nn.Dropout(p=0.5),
    nn.Linear(128, 2),
)
# Weight decay : rappelle les poids vers 0 à chaque pas (AdamW l'applique à part du gradient).
optimiseur = torch.optim.AdamW(modele.parameters(), lr=1e-3, weight_decay=0.05)
critere = nn.CrossEntropyLoss()

meilleure_perte, patience, attente = float("inf"), 10, 0
for epoque in range(200):
    modele.train()                               # dropout actif, BatchNorm sur les stats du lot
    permutation = torch.randperm(200)
    for debut in range(0, 200, 32):              # lots de 32 (le dernier en compte 8)
        idx = permutation[debut:debut + 32]
        optimiseur.zero_grad()
        perte = critere(modele(X_train[idx]), y_train[idx])
        perte.backward()
        optimiseur.step()
    modele.eval()                                # dropout coupé, stats mémorisées de BatchNorm
    with torch.no_grad():
        perte_val = critere(modele(X_val), y_val).item()
    # Early stopping : on garde le meilleur modèle, on s'arrête après 10 époques sans progrès.
    if perte_val < meilleure_perte - 1e-4:
        meilleure_perte, attente = perte_val, 0
        meilleurs_poids = copy.deepcopy(modele.state_dict())
    else:
        attente += 1
        if attente >= patience:
            print(f"Arrêt à l'époque {epoque + 1}")
            break
modele.load_state_dict(meilleurs_poids)
print(f"Meilleure perte de validation : {meilleure_perte:.4f}")
PY,
                'explanations' => [
                    ['title' => 'Un jeu propice au surapprentissage', 'explanation' => 'Seules les deux premières variables comptent pour la classe ; les 48 autres sont du bruit que le réseau peut apprendre par cœur. Les 200 premiers exemples servent à l’entraînement (forme (200, 50)), les 100 derniers à la validation (100, 50). Les données étant tirées au hasard, ce découpage par position est équivalent à un tirage aléatoire.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Insérer BatchNorm et Dropout', 'explanation' => 'BatchNorm1d(128) normalise les 128 sorties de la couche linéaire avec la moyenne et l’écart-type du lot, puis les remet à l’échelle avec deux paramètres appris. Dropout(p=0.5) met à zéro la moitié des valeurs au hasard pendant l’entraînement et multiplie les autres par 2 pour garder la même moyenne. Les formes ne changent pas : (32, 128) en entrée et en sortie de chaque couche.', 'line_start' => 11, 'line_end' => 16],
                    ['title' => 'Le weight decay dans l’optimiseur', 'explanation' => 'AdamW applique à chaque pas une petite réduction proportionnelle de tous les poids (ici 5 % du taux d’apprentissage), indépendamment du gradient. C’est l’équivalent, pour les réseaux, de la pénalité L2 de la régression ridge.', 'line_start' => 17, 'line_end' => 19],
                    ['title' => 'Entraîner une époque', 'explanation' => 'meilleure_perte démarre à l’infini, patience fixe le nombre d’époques sans progrès toléré, attente les compte. Chaque époque mélange les indices avec randperm et parcourt des lots de 32 exemples ; modele.train() active le dropout et la normalisation par lot.', 'line_start' => 21, 'line_end' => 30],
                    ['title' => 'Mesurer sur la validation', 'explanation' => 'modele.eval() coupe le dropout et fait utiliser à la BatchNorm les moyennes et variances mémorisées pendant l’entraînement : la prédiction d’un exemple ne dépend plus des autres exemples du lot. La perte de validation est calculée sans gradient.', 'line_start' => 31, 'line_end' => 33],
                    ['title' => 'Arrêt précoce et retour au meilleur modèle', 'explanation' => 'Si la perte de validation progresse d’au moins 0.0001, on la mémorise, on remet le compteur à zéro et on copie les poids (deepcopy, pour obtenir une vraie copie indépendante). Sinon, on incrémente le compteur et on arrête quand il atteint la patience. load_state_dict recharge enfin les poids de la meilleure époque.', 'line_start' => 34, 'line_end' => 44],
                ],
                'parameters' => [
                    ['name' => 'p (Dropout)', 'role' => 'Proportion de neurones éteints au hasard à chaque lot.', 'effect_if_increased' => 'Régularisation plus forte ; au-delà de 0.5, le réseau risque de sous-apprendre.', 'starting_value' => '0.2 à 0.5'],
                    ['name' => 'weight_decay', 'role' => 'Intensité du rappel des poids vers zéro.', 'effect_if_increased' => 'Poids plus petits et modèle plus lisse ; trop fort, le modèle n’apprend plus.', 'starting_value' => '0.01 à 0.05'],
                    ['name' => 'patience', 'role' => 'Nombre d’époques sans amélioration avant l’arrêt.', 'effect_if_increased' => 'Laisse passer les plateaux temporaires, mais prolonge l’entraînement inutilement si le modèle a fini de progresser.', 'starting_value' => '5 à 20'],
                    ['name' => 'Seuil 1e-4', 'role' => 'Amélioration minimale pour compter comme un progrès (min_delta).', 'effect_if_increased' => 'Les petites améliorations sont ignorées et l’arrêt arrive plus tôt.', 'starting_value' => '1e-4'],
                    ['name' => 'BatchNorm1d(128)', 'role' => 'Normalisation par lot des 128 sorties d’une couche.', 'effect_if_increased' => 'Sans objet ; le nombre doit égaler le nombre de sorties de la couche précédente (BatchNorm2d pour des images).', 'starting_value' => 'Une après chaque couche cachée'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'suivre-entrainement',
        'title' => 'Suivre un entraînement : courbes de perte, TensorBoard, Weights & Biases',
        'level' => 'intermediaire',
        'summary' => 'Enregistrer pendant l’entraînement les pertes d’entraînement et de validation, la norme du gradient et le taux d’apprentissage, puis les visualiser dans TensorBoard ou Weights & Biases.',
        'principle' => 'Un entraînement de réseau dure de quelques minutes à plusieurs jours : il faut pouvoir le suivre et comparer les essais. On enregistre à chaque époque (ou tous les k lots) quelques grandeurs : la perte d’entraînement, la perte de validation, une métrique comme la précision, le taux d’apprentissage et la norme du gradient. Les courbes de perte se lisent ensemble : si les deux baissent, le modèle apprend ; si la validation remonte pendant que l’entraînement baisse, il surapprend ; si les deux restent hautes, il sous-apprend. TensorBoard est un outil local : le code écrit des fichiers de journal dans un dossier, et une page web lit ces fichiers et trace les courbes, en superposant plusieurs essais. Weights & Biases (wandb) fait la même chose dans un service en ligne, avec en plus la sauvegarde des hyperparamètres et le partage en équipe. Une simple liste Python et matplotlib suffisent pour un petit projet.',
        'when_to_use' => [
            'Dès que l’entraînement dure plus de quelques minutes, pour repérer un problème sans attendre la fin.',
            'Pour comparer plusieurs essais (taux d’apprentissage, architectures) sur un même graphique.',
            'Pour garder une trace des hyperparamètres et des résultats de chaque essai (reproductibilité).',
        ],
        'when_to_avoid' => [
            'Pour un modèle qui s’entraîne en quelques secondes : afficher les pertes avec print ou un graphique matplotlib suffit.',
            'Weights & Biases envoie vos données sur un serveur externe : vérifiez que c’est autorisé pour des données confidentielles, ou utilisez TensorBoard en local (ou le mode hors ligne de wandb).',
            'N’enregistrez pas tout à chaque lot (histogrammes, images) : les journaux deviennent énormes et ralentissent l’entraînement.',
        ],
        'result_reading' => 'Le script n’affiche qu’une ligne : la perte d’entraînement et de validation à la première et à la dernière époque. Les deux doivent avoir nettement baissé, la perte finale s’approchant de la variance du bruit (0.3 au carré, soit environ 0.09) ; la perte de validation est en général un peu au-dessus de celle d’entraînement. Le vrai résultat est dans TensorBoard : l’onglet Scalars montre deux courbes « perte » qui descendent rapidement puis se stabilisent, une courbe de norme du gradient qui décroît, et un taux d’apprentissage constant (aucun planificateur ici). L’onglet Histograms montre la distribution des poids de la première couche, qui s’élargit au fil des époques. Signes d’alerte : une courbe de validation qui remonte (surapprentissage), une norme du gradient qui explose (taux trop grand), des courbes plates (rien n’apprend).',
        'report_sentence' => null,
        'common_errors' => [
            'Réutiliser le même dossier de journal pour plusieurs essais : les courbes se mélangent. Donnez un nom de dossier par essai (avec les hyperparamètres ou la date).',
            'Enregistrer perte au lieu de perte.item() : on garde un tenseur relié au graphe de calcul, ce qui fait grossir la mémoire.',
            'Comparer une perte d’entraînement moyennée sur une époque (modèle qui change pendant l’époque, dropout actif) à une perte de validation mesurée en fin d’époque, sans le savoir : un petit écart entre les deux est normal.',
            'Oublier journal.close() (ou flush) : les dernières valeurs ne sont pas écrites sur le disque.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-visualiser', 'etape-evaluer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch', 'tensorboard'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'TensorBoard 2.18'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch import nn
from torch.utils.tensorboard import SummaryWriter

# Régression synthétique : 600 exemples, 10 variables.
torch.manual_seed(42)
X = torch.randn(600, 10)                                        # (600, 10)
y = X @ torch.randn(10, 1) + 0.3 * torch.randn(600, 1)          # (600, 1)
X_train, y_train, X_val, y_val = X[:500], y[:500], X[500:], y[500:]

modele = nn.Sequential(nn.Linear(10, 32), nn.ReLU(), nn.Linear(32, 1))
optimiseur = torch.optim.Adam(modele.parameters(), lr=1e-2)
critere = nn.MSELoss()

# Un dossier par expérience : TensorBoard superpose les essais rangés dans runs/.
journal = SummaryWriter(log_dir="runs/mlp_lr1e-2")
# Variante Weights & Biases (pip install wandb, compte gratuit) :
# import wandb; wandb.init(project="data-forum", config={"lr": 1e-2, "couches": [32]})
historique = []
for epoque in range(100):
    modele.train()
    optimiseur.zero_grad()
    perte = critere(modele(X_train), y_train)
    perte.backward()
    norme = nn.utils.clip_grad_norm_(modele.parameters(), max_norm=float("inf"))  # mesure seulement
    optimiseur.step()
    modele.eval()
    with torch.no_grad():
        perte_val = critere(modele(X_val), y_val).item()
    historique.append((round(perte.item(), 4), round(perte_val, 4)))
    # Deux courbes sur le même graphique, puis la norme du gradient et le taux.
    journal.add_scalars("perte", {"entrainement": perte.item(), "validation": perte_val}, epoque)
    journal.add_scalar("gradient/norme", norme.item(), epoque)
    journal.add_scalar("taux_apprentissage", optimiseur.param_groups[0]["lr"], epoque)
    if epoque % 10 == 0:
        journal.add_histogram("poids/couche1", modele[0].weight, epoque)
    # wandb.log({"perte": perte.item(), "perte_val": perte_val})

journal.close()
print("Époque 1 :", historique[0], "époque 100 :", historique[-1])
# Dans un terminal : tensorboard --logdir runs, puis ouvrir http://localhost:6006
PY,
                'explanations' => [
                    ['title' => 'Données de régression', 'explanation' => 'y est une combinaison linéaire des 10 variables, tirée au hasard, plus un bruit d’écart-type 0.3 : la meilleure erreur quadratique possible est donc d’environ 0.09. Les 500 premiers exemples servent à l’entraînement, les 100 derniers à la validation.', 'line_start' => 1, 'line_end' => 9],
                    ['title' => 'Modèle, optimiseur, perte', 'explanation' => 'Un petit réseau 10, 32, 1 suffit. MSELoss est l’erreur quadratique moyenne, la perte habituelle en régression.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Ouvrir un journal', 'explanation' => 'SummaryWriter crée le dossier runs/mlp_lr1e-2 et y écrira les valeurs. Nommer le dossier d’après les hyperparamètres permet de reconnaître chaque essai dans TensorBoard. Les lignes en commentaire montrent l’équivalent Weights & Biases : wandb.init ouvre un essai en ligne et enregistre la configuration. La liste historique garde aussi les pertes en mémoire, pour un graphique matplotlib.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'Entraîner et mesurer', 'explanation' => 'Pour simplifier, chaque époque fait un seul pas sur tout le jeu d’entraînement. clip_grad_norm_ avec une limite infinie ne coupe rien mais renvoie la norme totale du gradient : c’est une façon simple de la mesurer, après backward et avant step. La perte de validation est calculée en mode évaluation, sans gradient.', 'line_start' => 20, 'line_end' => 30],
                    ['title' => 'Écrire dans le journal', 'explanation' => 'add_scalars place plusieurs courbes sous un même titre (entraînement et validation superposées). add_scalar enregistre une valeur par étape : norme du gradient et taux d’apprentissage, lu dans param_groups. add_histogram enregistre la distribution des poids de la première couche toutes les 10 époques. Le dernier argument, epoque, sert d’axe horizontal.', 'line_start' => 31, 'line_end' => 37],
                    ['title' => 'Fermer et lancer TensorBoard', 'explanation' => 'close écrit les dernières valeurs sur le disque. Le print résume la première et la dernière époque. On lance ensuite TensorBoard dans un terminal et on ouvre l’adresse indiquée dans un navigateur ; dans un notebook Jupyter, %load_ext tensorboard puis %tensorboard --logdir runs affiche le tableau de bord dans la cellule.', 'line_start' => 39, 'line_end' => 41],
                ],
                'parameters' => [
                    ['name' => 'log_dir', 'role' => 'Dossier où sont écrits les journaux d’un essai.', 'effect_if_increased' => 'Sans objet ; un nom différent par essai permet de comparer les courbes.', 'starting_value' => '"runs/<nom_de_l_essai>"'],
                    ['name' => 'Fréquence d’enregistrement (epoque % 10)', 'role' => 'Tous les combien d’époques on enregistre les grandeurs coûteuses (histogrammes, images).', 'effect_if_increased' => 'Journaux plus légers et entraînement plus rapide, mais courbes moins détaillées.', 'starting_value' => 'Scalaires à chaque époque, histogrammes toutes les 10 époques'],
                    ['name' => 'max_norm', 'role' => 'Seuil de découpage (clipping) du gradient ; l’infini sert ici à mesurer sans couper.', 'effect_if_increased' => 'Une valeur finie (par exemple 1.0) limite les pas trop grands et stabilise l’entraînement des réseaux récurrents et des transformers.', 'starting_value' => 'float("inf") pour mesurer, 1.0 pour couper'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage, enregistré pour vérifier la planification.', 'effect_if_increased' => 'Courbes plus rapides au début, puis bruitées ou divergentes.', 'starting_value' => '1e-2 ici, 1e-3 en général'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'images-pretraitement',
        'title' => 'Images et prétraitement : pixels, canaux, redimensionnement, augmentation',
        'level' => 'debutant',
        'summary' => 'Comprendre comment une image est stockée (pixels, canaux), la convertir en tenseur, la redimensionner, la normaliser et l’augmenter avec torchvision.',
        'principle' => 'Pour un ordinateur, une image est un tableau de nombres. Une image en niveaux de gris a un seul canal ; une image en couleur en a trois (rouge, vert, bleu), et chaque pixel de chaque canal est un entier de 0 (sombre) à 255 (intense). PIL et NumPy rangent ces valeurs au format hauteur x largeur x canaux, alors que PyTorch attend canaux x hauteur x largeur, et des réels entre 0 et 1. Avant l’entraînement, on redimensionne les images à une taille fixe, car un réseau reçoit des lots de tenseurs de même forme, puis on normalise chaque canal avec la moyenne et l’écart-type calculés sur les images d’entraînement. L’augmentation de données (data augmentation) applique à chaque lecture une transformation aléatoire qui ne change pas la classe : recadrage, miroir, variation de luminosité. Le modèle voit ainsi des versions toujours un peu différentes, ce qui réduit le surapprentissage. On n’augmente jamais le jeu de test. Albumentations est une bibliothèque alternative, rapide et très complète, souvent utilisée pour la détection et la segmentation, car elle transforme l’image et ses boîtes ou masques ensemble.',
        'when_to_use' => [
            'Avant tout entraînement sur des images : conversion en tenseur, taille fixe et normalisation sont indispensables.',
            'Quand vous avez peu d’images par classe : l’augmentation multiplie la diversité vue par le modèle.',
            'Quand vous réutilisez un modèle pré-entraîné : il faut reproduire exactement son prétraitement (taille, moyenne, écart-type).',
        ],
        'when_to_avoid' => [
            'N’appliquez pas une augmentation qui change le sens de l’image : un miroir horizontal transforme un 6 en chiffre illisible, une rotation de 180 degrés confond 6 et 9, un miroir change le texte d’un panneau.',
            'N’augmentez pas les jeux de validation et de test : leurs images doivent rester fixes pour que la mesure soit comparable.',
            'Ne calculez pas la moyenne et l’écart-type de normalisation sur le jeu de test : ce serait une fuite de données.',
        ],
        'result_reading' => 'La première ligne doit afficher (32, 32), RGB et le nom de la classe de la première image d’entraînement de CIFAR-10. La deuxième affiche torch.Size([3, 32, 32]), torch.uint8 et deux entiers entre 0 et 255 : les pixels extrêmes de l’image. La troisième affiche torch.Size([3, 64, 64]) après redimensionnement. Viennent ensuite les moyennes par canal (de l’ordre de 0.45 à 0.5) et les écarts-types (de l’ordre de 0.25) ; si vous obtenez des valeurs près de 120 et 60, vous avez oublié de diviser par 255. Après transformation, l’image est un tenseur float32 de forme (3, 32, 32) dont la moyenne est proche de 0. La dernière ligne doit en général afficher False : deux lectures du même exemple donnent deux augmentations différentes. Si elle affiche True à chaque fois, l’augmentation n’est pas appliquée.',
        'report_sentence' => null,
        'common_errors' => [
            'Confondre les formats (H, W, C) de NumPy et PIL et (C, H, W) de PyTorch : un permute oublié donne des erreurs de forme ou des images absurdes.',
            'Oublier de passer les pixels de 0-255 à 0-1 avant de normaliser avec des moyennes calculées sur l’échelle 0-1.',
            'Appliquer les augmentations aléatoires au jeu de test, ou utiliser une normalisation différente entre entraînement et test.',
            'Utiliser la normalisation ImageNet (0.485, 0.456, 0.406) avec un modèle entraîné à partir de zéro sur d’autres images, ou l’inverse : oublier cette normalisation avec un modèle pré-entraîné sur ImageNet.',
            'Redimensionner en déformant l’image (étirer un rectangle en carré) alors que les proportions comptent : préférez un redimensionnement du petit côté suivi d’un recadrage central.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'etape-preparer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-torchvision',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torchvision import datasets
from torchvision.transforms import v2

# CIFAR-10 sans transformation : des images PIL 32x32 en couleur et une étiquette entière.
brut = datasets.CIFAR10("donnees", train=True, download=True)
image, etiquette = brut[0]
print(image.size, image.mode, brut.classes[etiquette])          # (largeur, hauteur), "RGB", classe

# Une image numérique : des entiers de 0 à 255, un tableau par canal (rouge, vert, bleu).
tenseur = v2.functional.pil_to_tensor(image)                     # (3, 32, 32), uint8
print(tenseur.shape, tenseur.dtype, tenseur.min().item(), tenseur.max().item())
print(v2.Resize(size=64)(tenseur).shape)                         # redimensionnée : (3, 64, 64)

# Moyenne et écart-type par canal, calculés sur l'entraînement (10 000 images suffisent).
pixels = torch.from_numpy(brut.data[:10000]).float() / 255       # (10000, 32, 32, 3)
moyenne = pixels.mean(dim=(0, 1, 2)).tolist()                     # 3 valeurs
ecart_type = pixels.std(dim=(0, 1, 2)).tolist()                   # 3 valeurs
print([round(m, 3) for m in moyenne], [round(s, 3) for s in ecart_type])

# Entraînement : augmentation aléatoire, puis conversion et normalisation.
transfo_train = v2.Compose([
    v2.RandomResizedCrop(size=32, scale=(0.8, 1.0)),   # recadrage aléatoire, remis en 32x32
    v2.RandomHorizontalFlip(p=0.5),                     # miroir gauche-droite une fois sur deux
    v2.ColorJitter(brightness=0.2, contrast=0.2),       # luminosité et contraste
    v2.ToImage(),                                       # PIL vers tenseur (3, 32, 32)
    v2.ToDtype(torch.float32, scale=True),              # entiers 0-255 vers réels 0-1
    v2.Normalize(mean=moyenne, std=ecart_type),
])
# Test : aucune augmentation, seulement la même conversion et la même normalisation.
transfo_test = v2.Compose([
    v2.ToImage(),
    v2.ToDtype(torch.float32, scale=True),
    v2.Normalize(mean=moyenne, std=ecart_type),
])

entrainement = datasets.CIFAR10("donnees", train=True, transform=transfo_train)
x, y = entrainement[0]
print(x.shape, x.dtype, round(x.mean().item(), 2))                # (3, 32, 32), float32
# Le même index donne une image différente à chaque lecture : l'augmentation est tirée au hasard.
print(torch.equal(entrainement[0][0], entrainement[0][0]))       # False le plus souvent
test = datasets.CIFAR10("donnees", train=False, download=True, transform=transfo_test)
PY,
                'explanations' => [
                    ['title' => 'Charger une image brute', 'explanation' => 'Sans transform, le Dataset CIFAR-10 renvoie une image PIL et un entier de 0 à 9. image.size donne (largeur, hauteur), image.mode vaut RGB pour une image en couleur, et brut.classes traduit l’entier en nom de classe (avion, voiture, oiseau…). Le premier appel télécharge environ 170 Mo dans le dossier donnees.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Des pixels aux tenseurs', 'explanation' => 'pil_to_tensor convertit l’image en tenseur d’entiers non signés sur 8 bits (uint8), au format PyTorch (canaux, hauteur, largeur) : (3, 32, 32). Les valeurs vont de 0 à 255. v2.Resize(size=64) redimensionne le plus petit côté à 64 pixels en conservant les proportions ; l’image carrée devient (3, 64, 64).', 'line_start' => 10, 'line_end' => 13],
                    ['title' => 'Calculer les statistiques de normalisation', 'explanation' => 'brut.data contient toutes les images d’entraînement sous forme de tableau NumPy (50000, 32, 32, 3), au format hauteur, largeur, canaux. On en prend 10 000, converties en réels entre 0 et 1. La moyenne et l’écart-type sur les dimensions 0, 1 et 2 (images, hauteur, largeur) laissent une valeur par canal.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'La chaîne de transformations d’entraînement', 'explanation' => 'Compose applique les transformations dans l’ordre. RandomResizedCrop découpe une zone couvrant 80 à 100 % de l’image et la remet en 32 x 32 ; RandomHorizontalFlip la retourne une fois sur deux ; ColorJitter fait varier luminosité et contraste de 20 % au plus. ToImage convertit en tenseur (3, 32, 32), ToDtype avec scale=True divise par 255, Normalize retire la moyenne et divise par l’écart-type de chaque canal.', 'line_start' => 21, 'line_end' => 29],
                    ['title' => 'La chaîne de test', 'explanation' => 'Pour le test, on garde uniquement la conversion et la normalisation, avec exactement les mêmes moyennes et écarts-types. Aucune opération aléatoire : la même image donne toujours le même tenseur.', 'line_start' => 30, 'line_end' => 35],
                    ['title' => 'Vérifier le résultat', 'explanation' => 'Le Dataset applique la transformation à chaque lecture. x est un tenseur float32 de forme (3, 32, 32), de moyenne proche de 0 après normalisation. Lire deux fois le même exemple donne deux tenseurs différents, preuve que l’augmentation est tirée au hasard. Le jeu de test reçoit transfo_test.', 'line_start' => 37, 'line_end' => 42],
                ],
                'parameters' => [
                    ['name' => 'scale (RandomResizedCrop)', 'role' => 'Part de l’image conservée par le recadrage aléatoire.', 'effect_if_increased' => 'Une borne basse plus petite (0.5) crée des zooms plus forts : plus de diversité, mais l’objet peut sortir du cadre.', 'starting_value' => '(0.8, 1.0) pour de petites images, (0.08, 1.0) par défaut pour ImageNet'],
                    ['name' => 'p (RandomHorizontalFlip)', 'role' => 'Probabilité d’appliquer le miroir.', 'effect_if_increased' => 'Au-delà de 0.5, l’image est presque toujours retournée, ce qui réduit la diversité au lieu de l’augmenter ; mettez 0 si l’orientation a un sens.', 'starting_value' => '0.5'],
                    ['name' => 'brightness, contrast', 'role' => 'Amplitude maximale des variations de luminosité et de contraste.', 'effect_if_increased' => 'Modèle plus robuste aux conditions d’éclairage ; trop fort, les images deviennent méconnaissables.', 'starting_value' => '0.2'],
                    ['name' => 'size (Resize)', 'role' => 'Taille cible du plus petit côté (un entier) ou taille exacte (hauteur, largeur).', 'effect_if_increased' => 'Plus de détails mais calculs plus lourds ; les modèles pré-entraînés attendent souvent 224.', 'starting_value' => 'La taille attendue par le modèle'],
                    ['name' => 'mean, std (Normalize)', 'role' => 'Moyenne et écart-type de chaque canal, retirés puis divisés.', 'effect_if_increased' => 'Sans objet : ces valeurs doivent venir des données d’entraînement, ou du modèle pré-entraîné réutilisé.', 'starting_value' => 'Statistiques du jeu d’entraînement'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'reseaux-convolutifs-cnn',
        'title' => 'Réseaux convolutifs (CNN) : convolution, pooling, LeNet, VGG, ResNet',
        'level' => 'intermediaire',
        'summary' => 'Construire et entraîner un petit réseau convolutif sur CIFAR-10, en suivant la forme des tenseurs à travers les convolutions et le pooling, en PyTorch et en Keras.',
        'principle' => 'Une couche dense relie chaque pixel à chaque neurone : pour une image, c’est énorme et cela ignore la proximité des pixels. Une convolution fait glisser un petit filtre (par exemple 3 x 3) sur toute l’image et calcule en chaque position une somme pondérée des pixels voisins. Le même filtre est réutilisé partout : il détecte le même motif (un bord, une texture) où qu’il se trouve, avec très peu de paramètres. Une couche apprend plusieurs filtres et produit autant de cartes de caractéristiques (canaux). Le pooling (souvent un max sur des carrés 2 x 2) divise la hauteur et la largeur par deux : les couches suivantes voient une zone plus large de l’image et repèrent des formes plus complexes. On termine par une couche dense qui donne un score par classe. LeNet (1998) a posé ce schéma pour les chiffres manuscrits ; VGG (2014) l’a approfondi avec des piles de convolutions 3 x 3 ; ResNet (2015) a ajouté des connexions résiduelles (la sortie d’un bloc est ajoutée à son entrée), qui permettent d’entraîner des réseaux de plus de 100 couches. Les modèles VGG et ResNet sont disponibles dans torchvision.models.',
        'when_to_use' => [
            'Classer des images, ou plus généralement des données en grille où le voisinage compte (spectrogrammes, images médicales, cartes).',
            'Construire un premier modèle de vision rapide à entraîner, même sans GPU puissant, sur des images de petite taille.',
            'Comprendre l’architecture des modèles pré-entraînés (ResNet, EfficientNet) avant de les réutiliser.',
        ],
        'when_to_avoid' => [
            'Vous avez peu d’images (quelques centaines par classe) : partir d’un modèle pré-entraîné (transfer learning) donnera de bien meilleurs résultats qu’un CNN entraîné de zéro.',
            'Les données sont tabulaires (une ligne par individu, colonnes sans ordre spatial) : la convolution n’a pas de sens, préférez un gradient boosting.',
            'Vous visez l’état de l’art sur un grand jeu d’images : les architectures récentes (ConvNeXt, Vision Transformers) pré-entraînées font mieux qu’un petit CNN.',
        ],
        'result_reading' => 'En PyTorch, la première ligne donne le nombre de paramètres : 66 602 pour cette architecture (somme des poids et biais des quatre convolutions, des quatre BatchNorm et de la couche finale), très peu pour un réseau de vision. La deuxième ligne doit afficher torch.Size([2, 10]) : 2 images, 10 scores. Ensuite, une ligne par époque : la perte du dernier lot doit baisser (elle est bruitée, car mesurée sur un seul lot) et la précision test doit monter, typiquement de 0.55 à 0.65 après la première époque vers 0.75 à 0.80 après la cinquième. En Keras, summary montre les formes (None, 16, 16, 32), (None, 8, 8, 64), (None, 64) puis (None, 10), et fit affiche accuracy et val_accuracy à chaque époque, dans des ordres de grandeur comparables. Une précision test bloquée à 0.10 signifie que le modèle répond au hasard : vérifiez le taux d’apprentissage et la normalisation des images.',
        'report_sentence' => null,
        'common_errors' => [
            'Se tromper dans la taille d’entrée de la première couche dense : sans pooling global, il faut recalculer canaux x hauteur x largeur après le dernier pooling. AdaptiveAvgPool2d (ou GlobalAveragePooling2D) évite ce calcul.',
            'Oublier padding=1 (ou padding="same") : chaque convolution 3 x 3 retire un pixel sur chaque bord et les formes ne sont plus celles prévues.',
            'Donner à PyTorch des images au format (N, H, W, C) ou à Keras des images au format (N, C, H, W) : les deux bibliothèques n’ont pas la même convention par défaut.',
            'Ne juger le modèle que sur la précision globale : regardez la matrice de confusion pour savoir quelles classes sont confondues (chat et chien, par exemple).',
            'Empiler beaucoup de couches sans connexions résiduelles ni normalisation : l’entraînement devient difficile (gradients qui s’évanouissent).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-keras'],
        'variants' => [
            [
                'slug' => 'python-pytorch',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch import nn
from torch.utils.data import DataLoader
from torchvision import datasets
from torchvision.transforms import v2

transfo = v2.Compose([v2.ToImage(), v2.ToDtype(torch.float32, scale=True),
                      v2.Normalize([0.49, 0.48, 0.45], [0.25, 0.24, 0.26])])
train = DataLoader(datasets.CIFAR10("donnees", train=True, download=True, transform=transfo), batch_size=128, shuffle=True)
test = DataLoader(datasets.CIFAR10("donnees", train=False, download=True, transform=transfo), batch_size=512)

class PetitCNN(nn.Module):
    def __init__(self, n_classes=10):
        super().__init__()
        self.bloc1 = nn.Sequential(                              # entrée (N, 3, 32, 32)
            nn.Conv2d(3, 32, kernel_size=3, padding=1), nn.BatchNorm2d(32), nn.ReLU(),
            nn.Conv2d(32, 32, kernel_size=3, padding=1), nn.BatchNorm2d(32), nn.ReLU(),
            nn.MaxPool2d(2))                                     # (N, 32, 16, 16)
        self.bloc2 = nn.Sequential(
            nn.Conv2d(32, 64, kernel_size=3, padding=1), nn.BatchNorm2d(64), nn.ReLU(),
            nn.Conv2d(64, 64, kernel_size=3, padding=1), nn.BatchNorm2d(64), nn.ReLU(),
            nn.MaxPool2d(2))                                     # (N, 64, 8, 8)
        self.tete = nn.Sequential(
            nn.AdaptiveAvgPool2d(1), nn.Flatten(),               # (N, 64, 1, 1) puis (N, 64)
            nn.Linear(64, n_classes))                            # (N, 10)
    def forward(self, x):
        return self.tete(self.bloc2(self.bloc1(x)))

torch.manual_seed(42)
appareil = "cuda" if torch.cuda.is_available() else "cpu"
modele = PetitCNN().to(appareil)
print(sum(p.numel() for p in modele.parameters()), "paramètres")
print(modele.eval()(torch.zeros(2, 3, 32, 32, device=appareil)).shape)   # torch.Size([2, 10])
optimiseur, critere = torch.optim.Adam(modele.parameters(), lr=1e-3), nn.CrossEntropyLoss()
for epoque in range(5):
    modele.train()
    for images, etiquettes in train:                             # (128, 3, 32, 32) et (128,)
        optimiseur.zero_grad()
        perte = critere(modele(images.to(appareil)), etiquettes.to(appareil))
        perte.backward()
        optimiseur.step()
    modele.eval()
    with torch.no_grad():
        correct = sum((modele(x.to(appareil)).argmax(1) == y.to(appareil)).sum().item() for x, y in test)
    print(f"Époque {epoque + 1} : perte du dernier lot {perte.item():.3f}, précision test {correct / 10000:.3f}")
PY,
                'explanations' => [
                    ['title' => 'Préparer CIFAR-10', 'explanation' => 'CIFAR-10 contient 50 000 images d’entraînement et 10 000 de test, de 32 x 32 pixels en couleur, réparties en 10 classes. Chaque image devient un tenseur (3, 32, 32) normalisé par canal (moyennes et écarts-types approchés de CIFAR-10). Les DataLoader renvoient des lots de 128 images mélangées pour l’entraînement, de 512 pour le test.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Premier bloc convolutif', 'explanation' => 'Conv2d(3, 32, kernel_size=3, padding=1) apprend 32 filtres de taille 3 x 3 sur les 3 canaux ; padding=1 ajoute un bord de zéros pour garder 32 x 32 pixels. La sortie est (N, 32, 32, 32). BatchNorm2d normalise chaque canal, ReLU met à zéro les valeurs négatives. Deux convolutions à la suite, comme dans VGG, voient une zone de 5 x 5 pixels. MaxPool2d(2) garde le maximum de chaque carré 2 x 2 : (N, 32, 16, 16).', 'line_start' => 12, 'line_end' => 18],
                    ['title' => 'Deuxième bloc', 'explanation' => 'Même schéma avec 64 filtres : on double le nombre de canaux quand on divise la taille par deux, pour que chaque couche garde un volume d’information comparable. Après le pooling, la forme est (N, 64, 8, 8).', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'Tête de classification', 'explanation' => 'AdaptiveAvgPool2d(1) fait la moyenne de chaque carte 8 x 8 : il reste (N, 64, 1, 1), aplati en (N, 64) par Flatten. Linear(64, 10) produit un logit par classe. forward décrit le chemin des données : bloc1, puis bloc2, puis la tête. Un ResNet suit la même logique, en ajoutant l’entrée de chaque bloc à sa sortie.', 'line_start' => 23, 'line_end' => 27],
                    ['title' => 'Créer et vérifier le modèle', 'explanation' => 'numel compte les éléments de chaque tenseur de poids : leur somme est le nombre de paramètres. Passer un faux lot de 2 images nulles en mode évaluation vérifie que les formes s’enchaînent sans erreur, avant de lancer un long entraînement. On crée ensuite l’optimiseur Adam et la perte d’entropie croisée.', 'line_start' => 29, 'line_end' => 34],
                    ['title' => 'Entraîner et évaluer', 'explanation' => 'La boucle est la même que pour un réseau dense : mode entraînement, zero_grad, propagation avant, perte, backward, step. Après chaque époque, la précision est calculée sur les 10 000 images de test sans gradient. Pour comparer, torchvision.models.resnet18(num_classes=10) donne un ResNet prêt à entraîner avec la même boucle.', 'line_start' => 35, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'out_channels (32, 64)', 'role' => 'Nombre de filtres appris par la convolution, donc de canaux en sortie.', 'effect_if_increased' => 'Le réseau détecte plus de motifs, au prix de plus de paramètres et de calcul.', 'starting_value' => '32 puis 64, en doublant à chaque pooling'],
                    ['name' => 'kernel_size', 'role' => 'Taille du filtre qui glisse sur l’image.', 'effect_if_increased' => 'Chaque filtre voit une zone plus large mais coûte plus cher ; deux couches 3 x 3 font mieux qu’une 5 x 5.', 'starting_value' => '3'],
                    ['name' => 'padding', 'role' => 'Nombre de pixels nuls ajoutés autour de l’image avant la convolution.', 'effect_if_increased' => 'padding=1 avec un filtre 3 x 3 conserve la taille ; padding=0 la réduit de 2 pixels.', 'starting_value' => '1 (ou "same" en Keras)'],
                    ['name' => 'MaxPool2d(2)', 'role' => 'Taille de la fenêtre de pooling.', 'effect_if_increased' => 'Une fenêtre plus grande réduit plus vite la taille, mais perd davantage de détails.', 'starting_value' => '2'],
                    ['name' => 'batch_size', 'role' => 'Nombre d’images par lot.', 'effect_if_increased' => 'Plus rapide sur GPU, plus de mémoire ; un très grand lot demande souvent un taux d’apprentissage plus grand.', 'starting_value' => '64 à 256'],
                ],
            ],
            [
                'slug' => 'python-keras',
                'language' => 'python',
                'libraries' => ['keras'],
                'target_versions' => ['Python 3.12', 'Keras 3.6', 'TensorFlow 2.18'],
                'executed' => false,
                'code' => <<<'PY'
import keras
from keras import layers

keras.utils.set_random_seed(42)
(x_train, y_train), (x_test, y_test) = keras.datasets.cifar10.load_data()
x_train = x_train.astype("float32") / 255.0      # (50000, 32, 32, 3) : canaux en dernier
x_test = x_test.astype("float32") / 255.0        # (10000, 32, 32, 3)
# y_train a la forme (50000, 1) : un entier de 0 à 9 par image.

def bloc(x, filtres):
    x = layers.Conv2D(filtres, 3, padding="same")(x)
    x = layers.BatchNormalization()(x)
    x = layers.ReLU()(x)
    x = layers.Conv2D(filtres, 3, padding="same")(x)
    x = layers.BatchNormalization()(x)
    x = layers.ReLU()(x)
    return layers.MaxPooling2D(2)(x)              # divise hauteur et largeur par 2

entrees = keras.Input(shape=(32, 32, 3))
x = bloc(entrees, 32)                             # (None, 16, 16, 32)
x = bloc(x, 64)                                   # (None, 8, 8, 64)
x = layers.GlobalAveragePooling2D()(x)            # (None, 64)
sorties = layers.Dense(10)(x)                     # (None, 10) : logits
modele = keras.Model(entrees, sorties)
modele.summary()

modele.compile(optimizer=keras.optimizers.Adam(learning_rate=1e-3),
               loss=keras.losses.SparseCategoricalCrossentropy(from_logits=True),
               metrics=["accuracy"])
modele.fit(x_train, y_train, batch_size=128, epochs=5, validation_split=0.1)
perte, precision = modele.evaluate(x_test, y_test, verbose=0)
print(f"Précision test : {precision:.3f}")
PY,
                'explanations' => [
                    ['title' => 'Charger CIFAR-10', 'explanation' => 'load_data renvoie des tableaux NumPy. Keras range les images au format (N, hauteur, largeur, canaux), canaux en dernier, contrairement à PyTorch. Les pixels sont ramenés entre 0 et 1. Les étiquettes ont la forme (N, 1), acceptée telle quelle par la perte SparseCategoricalCrossentropy.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Un bloc réutilisable', 'explanation' => 'La fonction bloc enchaîne deux fois convolution 3 x 3, normalisation par lot et ReLU, puis un max pooling 2 x 2. padding="same" garde la hauteur et la largeur à chaque convolution. Écrire un bloc sous forme de fonction évite de répéter le code, comme les « stages » de VGG ou ResNet.', 'line_start' => 10, 'line_end' => 17],
                    ['title' => 'Assembler le modèle (API fonctionnelle)', 'explanation' => 'keras.Input déclare la forme d’une image. Chaque couche s’applique au résultat de la précédente ; les commentaires donnent la forme obtenue, None désignant la taille du lot. GlobalAveragePooling2D fait la moyenne de chaque carte, comme AdaptiveAvgPool2d en PyTorch. keras.Model relie l’entrée à la sortie et summary affiche le détail des couches.', 'line_start' => 19, 'line_end' => 25],
                    ['title' => 'Compiler, entraîner, évaluer', 'explanation' => 'compile fixe l’optimiseur, la perte (sur des logits) et la métrique. fit entraîne 5 époques en gardant 10 % des images d’entraînement pour la validation. evaluate mesure la précision sur les 10 000 images de test.', 'line_start' => 27, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'filtres', 'role' => 'Nombre de filtres de chaque convolution du bloc.', 'effect_if_increased' => 'Plus de capacité, plus de paramètres et un entraînement plus long.', 'starting_value' => '32 puis 64'],
                    ['name' => 'padding="same"', 'role' => 'Ajoute des zéros au bord pour conserver la taille de l’image.', 'effect_if_increased' => 'Avec "valid" (défaut), chaque convolution 3 x 3 retire 2 pixels de hauteur et de largeur.', 'starting_value' => '"same"'],
                    ['name' => 'epochs', 'role' => 'Nombre de passages sur les images d’entraînement.', 'effect_if_increased' => 'La précision progresse puis plafonne ; sans augmentation de données, val_loss finit par remonter.', 'starting_value' => '10 à 30 pour CIFAR-10'],
                    ['name' => 'validation_split', 'role' => 'Part des images d’entraînement gardée pour la validation.', 'effect_if_increased' => 'Mesure plus fiable, moins d’images pour apprendre.', 'starting_value' => '0.1'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'transfer-learning-fine-tuning',
        'title' => 'Transfer learning et fine-tuning d’un modèle pré-entraîné',
        'level' => 'intermediaire',
        'summary' => 'Réutiliser un ResNet pré-entraîné sur ImageNet : remplacer sa tête, l’entraîner seule (extraction de caractéristiques), puis dégeler le dernier bloc (fine-tuning) avec un petit taux d’apprentissage.',
        'principle' => 'Entraîner un réseau de vision de zéro demande des centaines de milliers d’images et beaucoup de calcul. Le transfer learning (apprentissage par transfert) part d’un modèle déjà entraîné sur un très grand jeu, comme ImageNet (1,2 million d’images, 1000 classes). Ses premières couches ont appris des détecteurs génériques (bords, textures, formes) utiles pour presque toutes les images. On remplace seulement la dernière couche, la tête, par une nouvelle couche adaptée à vos classes. Première étape, l’extraction de caractéristiques (feature extraction) : on gèle tout le réseau et on n’entraîne que la tête, ce qui est rapide et sûr même avec peu d’images. Deuxième étape, le fine-tuning (ajustement fin) : on dégèle les derniers blocs et on les entraîne avec un taux d’apprentissage faible, pour adapter les caractéristiques à vos données sans détruire ce qui a été appris. Il faut reproduire exactement le prétraitement du modèle d’origine. torchvision.models et la bibliothèque timm proposent des centaines de modèles pré-entraînés.',
        'when_to_use' => [
            'Vous avez peu d’images étiquetées (quelques centaines à quelques milliers) : c’est presque toujours la meilleure approche.',
            'Vos images ressemblent à des photos du quotidien : les caractéristiques apprises sur ImageNet se transfèrent très bien.',
            'Vous voulez un bon modèle rapidement, avec des ressources de calcul limitées.',
        ],
        'when_to_avoid' => [
            'Vos images sont très différentes des photos (radiographies, images satellites multispectrales, spectrogrammes) : le gain existe souvent mais est plus faible ; cherchez un modèle pré-entraîné sur des données proches.',
            'Vous disposez de millions d’images étiquetées et de beaucoup de calcul : un entraînement complet peut faire mieux.',
            'Vos images sont très petites (28 x 28) : les agrandir à 224 x 224 coûte cher pour un gain parfois limité.',
        ],
        'result_reading' => 'Le programme affiche quatre lignes, deux par phase. Dès la première époque de la phase 1, la précision test doit être bien meilleure que celle d’un petit CNN entraîné de zéro sur les mêmes 5 000 images, typiquement au-dessus de 0.75 et souvent vers 0.80 à 0.85. La phase 2 doit encore l’améliorer de quelques points. Si la précision baisse franchement en phase 2, le taux d’apprentissage du fine-tuning est trop fort et détruit les poids pré-entraînés. Si la précision reste vers 0.10, vérifiez que la nouvelle tête est bien celle passée à l’optimiseur et que le prétraitement est appliqué. Sur CPU, chaque époque prend plusieurs minutes, car les images sont agrandies à 224 x 224.',
        'report_sentence' => null,
        'common_errors' => [
            'Oublier le prétraitement du modèle d’origine (taille 224, normalisation ImageNet) : le modèle reçoit des images qui ne ressemblent pas à celles de son entraînement.',
            'Fine-tuner tout le réseau dès le départ avec un taux d’apprentissage élevé : la tête aléatoire envoie de grands gradients qui abîment les couches pré-entraînées.',
            'Créer l’optimiseur avec des paramètres gelés en pensant les entraîner, ou oublier de créer un nouvel optimiseur après avoir dégelé des couches.',
            'Oublier que les couches BatchNorm gelées continuent de mettre à jour leurs moyennes en mode train : avec de petits lots, passez-les en mode eval ou gardez des lots assez grands.',
            'Utiliser l’ancien argument pretrained=True de torchvision : il est remplacé par weights=…Weights.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'objectif-classification', 'etape-entrainer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-torchvision',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torch import nn
from torch.utils.data import DataLoader, Subset
from torchvision import datasets, models

appareil = "cuda" if torch.cuda.is_available() else "cpu"
# Poids appris sur ImageNet et prétraitement associé (redimensionnement, recadrage 224, normalisation).
poids = models.ResNet18_Weights.IMAGENET1K_V1
pretraitement = poids.transforms()
train = datasets.CIFAR10("donnees", train=True, download=True, transform=pretraitement)
test = datasets.CIFAR10("donnees", train=False, download=True, transform=pretraitement)
charge_train = DataLoader(Subset(train, range(5000)), batch_size=64, shuffle=True)
charge_test = DataLoader(Subset(test, range(2000)), batch_size=128)

modele = models.resnet18(weights=poids)
for p in modele.parameters():
    p.requires_grad = False                           # 1. geler tout le réseau
modele.fc = nn.Linear(modele.fc.in_features, 10)      # 2. nouvelle tête : (N, 512) vers (N, 10)
modele = modele.to(appareil)

def entrainer(optimiseur, epoques):
    critere = nn.CrossEntropyLoss()
    for epoque in range(epoques):
        modele.train()
        for x, y in charge_train:                     # x : (64, 3, 224, 224)
            optimiseur.zero_grad()
            perte = critere(modele(x.to(appareil)), y.to(appareil))
            perte.backward()
            optimiseur.step()
        modele.eval()
        with torch.no_grad():
            correct = sum((modele(x.to(appareil)).argmax(1) == y.to(appareil)).sum().item() for x, y in charge_test)
        print(f"Époque {epoque + 1} : précision test {correct / 2000:.3f}")

# Phase 1 (extraction de caractéristiques) : seule la nouvelle tête apprend.
entrainer(torch.optim.Adam(modele.fc.parameters(), lr=1e-3), epoques=2)

# Phase 2 (fine-tuning) : on dégèle le dernier bloc, avec un taux 10 fois plus petit.
for p in modele.layer4.parameters():
    p.requires_grad = True
entrainer(torch.optim.Adam([
    {"params": modele.layer4.parameters(), "lr": 1e-4},
    {"params": modele.fc.parameters(), "lr": 1e-4},
]), epoques=2)
# Avec timm : timm.create_model("resnet18", pretrained=True, num_classes=10) crée le modèle et sa nouvelle tête.
PY,
                'explanations' => [
                    ['title' => 'Le prétraitement du modèle pré-entraîné', 'explanation' => 'ResNet18_Weights.IMAGENET1K_V1 désigne les poids appris sur ImageNet. poids.transforms() renvoie le prétraitement utilisé pendant cet entraînement : redimensionnement à 256, recadrage central à 224 x 224, conversion en tenseur et normalisation avec les moyennes ImageNet. Chaque image CIFAR-10 (32 x 32) devient ainsi un tenseur (3, 224, 224). Subset limite l’exemple à 5 000 images d’entraînement et 2 000 de test, pour imiter un petit projet.', 'line_start' => 1, 'line_end' => 13],
                    ['title' => 'Charger, geler et remplacer la tête', 'explanation' => 'resnet18(weights=poids) télécharge le modèle pré-entraîné. Mettre requires_grad à False sur tous les paramètres les gèle : ils ne recevront plus de gradient. modele.fc est la dernière couche, Linear(512, 1000) pour les 1000 classes d’ImageNet ; on la remplace par Linear(512, 10). Une couche neuve a requires_grad=True par défaut : seule elle apprendra.', 'line_start' => 15, 'line_end' => 19],
                    ['title' => 'Une fonction d’entraînement réutilisable', 'explanation' => 'entrainer reçoit l’optimiseur, ce qui permet de l’appeler pour les deux phases avec des réglages différents. La boucle est la boucle standard ; chaque lot a la forme (64, 3, 224, 224). Après chaque époque, la précision est mesurée sur les 2 000 images de test.', 'line_start' => 21, 'line_end' => 33],
                    ['title' => 'Phase 1 : extraction de caractéristiques', 'explanation' => 'L’optimiseur ne reçoit que les paramètres de la tête. Le reste du réseau sert d’extracteur fixe : il transforme chaque image en un vecteur de 512 caractéristiques, et la tête apprend à les classer. C’est rapide, car aucun gradient n’est calculé pour les couches gelées.', 'line_start' => 35, 'line_end' => 36],
                    ['title' => 'Phase 2 : fine-tuning', 'explanation' => 'On dégèle layer4, le dernier bloc résiduel, le plus spécialisé. Un nouvel optimiseur reçoit deux groupes de paramètres, ici avec le même petit taux de 1e-4 ; on pourrait donner un taux plus grand à la tête. Les blocs précédents restent gelés. La dernière ligne indique l’équivalent avec timm, qui propose plus de modèles (EfficientNet, ConvNeXt, ViT) avec la même interface.', 'line_start' => 38, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'weights', 'role' => 'Poids pré-entraînés à charger (None pour un réseau aléatoire).', 'effect_if_increased' => 'Des poids plus récents (IMAGENET1K_V2 pour d’autres modèles) donnent en général un meilleur point de départ.', 'starting_value' => 'ResNet18_Weights.IMAGENET1K_V1 ou .DEFAULT'],
                    ['name' => 'lr (phase 1)', 'role' => 'Taux d’apprentissage de la nouvelle tête.', 'effect_if_increased' => 'La tête converge plus vite, puis devient instable.', 'starting_value' => '1e-3'],
                    ['name' => 'lr (phase 2)', 'role' => 'Taux d’apprentissage des couches dégelées.', 'effect_if_increased' => 'Trop grand, il efface les connaissances du modèle pré-entraîné (oubli catastrophique).', 'starting_value' => '1e-5 à 1e-4, soit 10 à 100 fois moins qu’en phase 1'],
                    ['name' => 'Couches dégelées (layer4)', 'role' => 'Partie du réseau réentraînée pendant le fine-tuning.', 'effect_if_increased' => 'Dégeler plus de blocs (layer3, layer2) adapte mieux le modèle si vous avez beaucoup d’images, mais augmente le risque de surapprentissage.', 'starting_value' => 'Le dernier bloc'],
                    ['name' => 'epoques', 'role' => 'Nombre d’époques de chaque phase.', 'effect_if_increased' => 'Meilleur ajustement, jusqu’au surapprentissage sur un petit jeu.', 'starting_value' => '2 à 5 par phase'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'detection-objets',
        'title' => 'Détection d’objets : YOLO, Faster R-CNN, boîtes englobantes et mAP',
        'level' => 'avance',
        'summary' => 'Localiser et classer plusieurs objets dans une image avec YOLO (Ultralytics) ou Faster R-CNN (torchvision), lire les boîtes, calculer l’IoU et évaluer avec la mAP.',
        'principle' => 'La classification donne une étiquette par image ; la détection d’objets trouve chaque objet de l’image et l’entoure d’une boîte englobante (bounding box), avec une classe et un score de confiance. Une boîte se note par ses coins (x1, y1, x2, y2) en pixels, ou par son centre, sa largeur et sa hauteur. Pour comparer une boîte prédite à la vraie boîte, on utilise l’IoU (Intersection over Union) : l’aire commune divisée par l’aire totale couverte, entre 0 et 1. Une détection compte comme correcte si son IoU avec un objet réel dépasse un seuil, souvent 0.5. Les détecteurs à deux étapes comme Faster R-CNN proposent d’abord des régions candidates, puis les classent : ils sont précis mais plus lents. Les détecteurs à une étape comme YOLO prédisent boîtes et classes en un seul passage : ils sont rapides, adaptés à la vidéo en temps réel. Dans les deux cas, une suppression des non-maxima (NMS) élimine les boîtes en double. La métrique de référence est la mAP (mean Average Precision) : l’aire sous la courbe précision-rappel, moyennée sur les classes, à IoU 0.5 (mAP50) ou sur des seuils de 0.5 à 0.95 (mAP50-95).',
        'when_to_use' => [
            'Compter ou localiser des objets dans des images : véhicules, personnes, produits en rayon, défauts sur une pièce.',
            'Préparer une étape suivante qui a besoin de la position des objets (suivi en vidéo, recadrage avant une classification fine).',
            'Partir d’un détecteur pré-entraîné sur COCO (80 classes courantes) et l’ajuster sur vos propres classes avec quelques centaines d’images annotées.',
        ],
        'when_to_avoid' => [
            'Une seule étiquette par image suffit à votre question : une classification est plus simple à annoter et à entraîner.',
            'Vous avez besoin du contour exact des objets, pixel par pixel : utilisez la segmentation.',
            'Vous n’avez pas d’annotations en boîtes : l’annotation (avec Label Studio, CVAT ou Roboflow) est le vrai coût d’un projet de détection, à prévoir avant tout.',
        ],
        'result_reading' => 'Avec Ultralytics, la prédiction affiche d’abord une ligne de résumé (taille de l’image, objets trouvés, temps), puis le programme affiche la forme des boîtes, (K, 4) avec K le nombre d’objets détectés, et une ligne par objet : classe, confiance entre 0.25 et 1, coins de la boîte en pixels. Sur l’image d’exemple du bus, on s’attend à trouver le bus et plusieurs personnes. L’entraînement sur coco8 affiche une barre par époque avec les pertes box_loss, cls_loss et dfl_loss, qui doivent baisser ; coco8 ne contient que 8 images, la mAP obtenue sert seulement à vérifier que tout fonctionne. La dernière ligne doit afficher 0.143, la valeur exacte de l’IoU des deux carrés (2 500 / 17 500). Avec torchvision, les formes (K, 4), (K,) et (K,) s’affichent, puis une ligne par objet ; la matrice d’IoU a K lignes et 1 colonne ; en mode train, le modèle renvoie un dictionnaire de 4 pertes (loss_classifier, loss_box_reg, loss_objectness, loss_rpn_box_reg). Une mAP50 bien plus élevée que la mAP50-95 est normale : les boîtes sont trouvées mais pas parfaitement ajustées.',
        'report_sentence' => null,
        'common_errors' => [
            'Mélanger les formats de boîtes : (x1, y1, x2, y2) en pixels pour torchvision, (x_centre, y_centre, largeur, hauteur) normalisés entre 0 et 1 dans les fichiers d’annotation YOLO.',
            'Fixer un seuil de confiance trop haut lors de l’évaluation : la mAP doit être calculée avec un seuil bas (0.001), sinon la courbe précision-rappel est tronquée.',
            'Comparer des mAP calculées différemment (mAP50 contre mAP50-95, jeux de validation différents).',
            'Retourner ou recadrer les images pour l’augmentation sans transformer les boîtes de la même façon : les annotations ne correspondent plus.',
            'Oublier de numéroter les classes à partir de 0 dans les annotations YOLO, ou à partir de 1 dans torchvision (0 est réservé au fond).',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'etape-entrainer', 'etape-evaluer', 'outil-pytorch'],
        'variants' => [
            [
                'slug' => 'python-ultralytics',
                'language' => 'python',
                'libraries' => ['ultralytics'],
                'target_versions' => ['Python 3.12', 'Ultralytics 8.3', 'PyTorch 2.5'],
                'executed' => false,
                'code' => <<<'PY'
from ultralytics import YOLO

# Modèle YOLO pré-entraîné sur COCO (80 classes), version « nano » : la plus légère.
modele = YOLO("yolo11n.pt")

# 1. Prédire sur une image : une liste de résultats, un par image.
resultats = modele.predict("https://ultralytics.com/images/bus.jpg", conf=0.25, iou=0.7)
boites = resultats[0].boxes
print(boites.xyxy.shape)                    # (nombre de boîtes, 4) : x1, y1, x2, y2 en pixels
for xyxy, confiance, classe in zip(boites.xyxy, boites.conf, boites.cls):
    x1, y1, x2, y2 = xyxy.tolist()
    print(f"{modele.names[int(classe)]:10s} {float(confiance):.2f} "
          f"({x1:.0f}, {y1:.0f}) ({x2:.0f}, {y2:.0f})")
resultats[0].save(filename="bus_detections.jpg")        # image annotée avec les boîtes

# 2. Ajuster le modèle sur un jeu étiqueté (coco8 : 8 images, téléchargé automatiquement).
# Pour vos données : un fichier YAML qui indique les dossiers d'images et les noms des classes,
# et un .txt par image, une ligne par objet : classe x_centre y_centre largeur hauteur (entre 0 et 1).
modele.train(data="coco8.yaml", epochs=10, imgsz=640, batch=8, seed=42)

# 3. Évaluer : précision, rappel et mAP sur le jeu de validation.
metriques = modele.val(data="coco8.yaml")
print("mAP50    :", round(metriques.box.map50, 3))
print("mAP50-95 :", round(metriques.box.map, 3))

# 4. IoU (intersection sur union) entre deux boîtes, calculée à la main.
def iou(a, b):
    x1, y1 = max(a[0], b[0]), max(a[1], b[1])
    x2, y2 = min(a[2], b[2]), min(a[3], b[3])
    inter = max(0, x2 - x1) * max(0, y2 - y1)
    aire_a = (a[2] - a[0]) * (a[3] - a[1])
    aire_b = (b[2] - b[0]) * (b[3] - b[1])
    return inter / (aire_a + aire_b - inter)
print("IoU :", round(iou([0, 0, 100, 100], [50, 50, 150, 150]), 3))   # 2500 / 17500 = 0.143
PY,
                'explanations' => [
                    ['title' => 'Charger un détecteur pré-entraîné', 'explanation' => 'YOLO("yolo11n.pt") télécharge au premier appel les poids du plus petit modèle YOLO11, entraîné sur le jeu COCO (80 classes : personne, voiture, chien…). Les versions s, m, l et x sont plus grandes, plus précises et plus lentes.', 'line_start' => 1, 'line_end' => 4],
                    ['title' => 'Prédire et lire les boîtes', 'explanation' => 'predict accepte un chemin, une URL, une liste d’images ou une vidéo. conf est le score minimal pour garder une boîte, iou le seuil de la suppression des non-maxima. boxes.xyxy est un tenseur (K, 4) de coins en pixels ; boxes.conf (K,) les confiances ; boxes.cls (K,) les numéros de classe, traduits en noms par modele.names. save enregistre l’image avec les boîtes dessinées.', 'line_start' => 6, 'line_end' => 14],
                    ['title' => 'Entraîner sur vos données', 'explanation' => 'train ajuste le modèle pré-entraîné sur le jeu décrit par le fichier YAML. coco8.yaml est un minuscule jeu d’exemple fourni par Ultralytics, téléchargé automatiquement. Pour vos images, le format attendu est rappelé en commentaire : un fichier texte par image, une ligne par objet, coordonnées relatives à la taille de l’image. imgsz est la taille à laquelle les images sont redimensionnées.', 'line_start' => 16, 'line_end' => 19],
                    ['title' => 'Évaluer avec la mAP', 'explanation' => 'val calcule précision, rappel, mAP50 et mAP50-95 sur le jeu de validation, et affiche un tableau par classe. metriques.box.map50 est la mAP à IoU 0.5 ; metriques.box.map la moyenne sur les seuils 0.5, 0.55… 0.95, plus exigeante sur la précision des contours.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Calculer l’IoU à la main', 'explanation' => 'Les coins de l’intersection sont le plus grand des x1 et des y1, et le plus petit des x2 et des y2. Si les boîtes ne se touchent pas, max(0, …) donne une intersection nulle. L’union est la somme des deux aires moins l’intersection, comptée deux fois. Pour deux carrés de 100 décalés de 50, l’intersection vaut 2 500 et l’union 17 500.', 'line_start' => 26, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'conf', 'role' => 'Seuil de confiance en dessous duquel une détection est écartée.', 'effect_if_increased' => 'Moins de fausses détections mais plus d’objets manqués (précision en hausse, rappel en baisse).', 'starting_value' => '0.25 pour l’affichage, 0.001 pour l’évaluation'],
                    ['name' => 'iou (NMS)', 'role' => 'Seuil d’IoU au-dessus duquel deux boîtes de même classe sont considérées comme des doublons.', 'effect_if_increased' => 'Plus de boîtes conservées, donc des doublons possibles ; plus bas, des objets proches peuvent être fusionnés.', 'starting_value' => '0.7'],
                    ['name' => 'imgsz', 'role' => 'Taille des images en entrée du modèle.', 'effect_if_increased' => 'Meilleure détection des petits objets, calcul plus lent et plus de mémoire.', 'starting_value' => '640'],
                    ['name' => 'epochs', 'role' => 'Nombre d’époques d’entraînement.', 'effect_if_increased' => 'Meilleure adaptation à vos données, jusqu’au surapprentissage.', 'starting_value' => '50 à 100 pour un vrai jeu'],
                    ['name' => 'batch', 'role' => 'Nombre d’images par lot.', 'effect_if_increased' => 'Entraînement plus stable, plus de mémoire GPU ; batch=-1 laisse Ultralytics choisir.', 'starting_value' => '8 à 16'],
                ],
            ],
            [
                'slug' => 'python-torchvision',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torchvision.io import read_image, ImageReadMode
from torchvision.models.detection import fasterrcnn_resnet50_fpn_v2, FasterRCNN_ResNet50_FPN_V2_Weights
from torchvision.ops import box_iou
from torchvision.utils import draw_bounding_boxes
from torchvision.transforms.functional import to_pil_image

poids = FasterRCNN_ResNet50_FPN_V2_Weights.DEFAULT
modele = fasterrcnn_resnet50_fpn_v2(weights=poids, box_score_thresh=0.5).eval()
pretraitement = poids.transforms()                   # convertit en réels entre 0 et 1

# Une image (3, H, W) d'entiers 0-255 ; le modèle reçoit une LISTE d'images de tailles libres.
image = read_image("rue.jpg", mode=ImageReadMode.RGB)
with torch.no_grad():
    sortie = modele([pretraitement(image)])[0]       # un dictionnaire par image
print(sortie["boxes"].shape, sortie["labels"].shape, sortie["scores"].shape)   # (K, 4), (K,), (K,)
categories = poids.meta["categories"]
for boite, label, score in zip(sortie["boxes"], sortie["labels"], sortie["scores"]):
    print(f"{categories[int(label)]:12s} {float(score):.2f} {[round(v) for v in boite.tolist()]}")

# Dessiner les boîtes sur l'image et l'enregistrer.
noms = [categories[int(i)] for i in sortie["labels"]]
dessin = draw_bounding_boxes(image, sortie["boxes"], labels=noms, colors="red", width=3)
to_pil_image(dessin).save("rue_detections.png")

# Comparer à une boîte annotée à la main (vérité terrain) avec l'IoU.
verite = torch.tensor([[50.0, 80.0, 210.0, 400.0]])  # x1, y1, x2, y2 en pixels
print(box_iou(sortie["boxes"], verite))              # (K, 1) : une IoU par détection

# Pour un ré-entraînement : en mode train, le modèle reçoit aussi les cibles et renvoie ses pertes.
modele.train()
cibles = [{"boxes": verite, "labels": torch.tensor([1])}]     # 1 = personne dans COCO
pertes = modele([pretraitement(image)], cibles)
print({nom: round(v.item(), 3) for nom, v in pertes.items()})
PY,
                'explanations' => [
                    ['title' => 'Charger Faster R-CNN', 'explanation' => 'fasterrcnn_resnet50_fpn_v2 est un détecteur à deux étapes : un ResNet-50 avec FPN (pyramide de caractéristiques) extrait les caractéristiques, un réseau de propositions suggère des régions, puis une tête les classe et ajuste les boîtes. box_score_thresh=0.5 ne garde que les détections de score supérieur à 0.5. eval() est indispensable pour la prédiction. poids.transforms() convertit l’image en réels entre 0 et 1 ; le modèle redimensionne et normalise lui-même.', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'Prédire et lire la sortie', 'explanation' => 'read_image lit le fichier en tenseur (3, H, W) d’entiers ; ImageReadMode.RGB force 3 canaux. Le modèle prend une liste d’images, qui peuvent avoir des tailles différentes, et renvoie une liste de dictionnaires : boxes (K, 4) au format x1, y1, x2, y2 en pixels de l’image d’origine, labels (K,) et scores (K,), triés par score décroissant. poids.meta["categories"] traduit les numéros en noms COCO.', 'line_start' => 12, 'line_end' => 19],
                    ['title' => 'Dessiner les boîtes', 'explanation' => 'draw_bounding_boxes attend l’image en entiers 0-255 et les boîtes au format x1, y1, x2, y2. Il renvoie un nouveau tenseur image, converti en image PIL par to_pil_image puis enregistré.', 'line_start' => 21, 'line_end' => 24],
                    ['title' => 'Mesurer l’IoU', 'explanation' => 'box_iou calcule l’IoU de chaque boîte de la première liste avec chaque boîte de la seconde : une matrice (K, 1) ici. Une détection est un vrai positif si son IoU avec une boîte réelle de même classe dépasse le seuil choisi. Pour la mAP complète sur un jeu de test, la bibliothèque torchmetrics fournit MeanAveragePrecision.', 'line_start' => 26, 'line_end' => 28],
                    ['title' => 'Le mode entraînement', 'explanation' => 'En mode train, le modèle reçoit en plus une liste de cibles, un dictionnaire par image avec boxes (float, (M, 4)) et labels (int64, (M,)). Il renvoie alors un dictionnaire de pertes au lieu des détections ; leur somme sert à la rétropropagation dans une boucle d’entraînement classique. Pour vos classes, remplacez la tête avec FastRCNNPredictor(in_features, nombre_de_classes + 1), le +1 étant le fond.', 'line_start' => 30, 'line_end' => 34],
                ],
                'parameters' => [
                    ['name' => 'box_score_thresh', 'role' => 'Score minimal pour qu’une détection soit renvoyée.', 'effect_if_increased' => 'Moins de détections, plus sûres ; des objets peu visibles sont manqués.', 'starting_value' => '0.5 pour l’affichage, 0.05 (défaut) pour l’évaluation'],
                    ['name' => 'weights', 'role' => 'Poids pré-entraînés sur COCO.', 'effect_if_increased' => 'Sans poids (None), le détecteur doit apprendre de zéro, ce qui demande énormément d’images.', 'starting_value' => 'FasterRCNN_ResNet50_FPN_V2_Weights.DEFAULT'],
                    ['name' => 'width (draw_bounding_boxes)', 'role' => 'Épaisseur du trait des boîtes dessinées.', 'effect_if_increased' => 'Boîtes plus visibles sur de grandes images.', 'starting_value' => '2 à 4'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'segmentation-images',
        'title' => 'Segmentation d’images : U-Net, segmentation sémantique et d’instance',
        'level' => 'avance',
        'summary' => 'Prédire une classe pour chaque pixel : coder un petit U-Net en PyTorch sur des images synthétiques, mesurer l’IoU, puis utiliser Mask R-CNN (instance) et DeepLabV3 (sémantique).',
        'principle' => 'La segmentation attribue une classe à chaque pixel de l’image : la sortie est une carte de même taille que l’image. En segmentation sémantique, tous les pixels d’une même classe portent la même étiquette (route, ciel, personne), sans distinguer deux personnes voisines. En segmentation d’instance, chaque objet reçoit son propre masque : la personne 1, la personne 2. U-Net, conçu pour l’imagerie médicale, est l’architecture de référence de la segmentation sémantique : une partie descendante (encodeur) réduit l’image par convolutions et pooling pour comprendre ce qu’elle contient, une partie montante (décodeur) l’agrandit à nouveau par convolutions transposées pour retrouver la résolution. Des connexions de saut (skip connections) recopient les cartes de l’encodeur dans le décodeur, ce qui rend les contours précis. La segmentation d’instance combine détection et segmentation : Mask R-CNN détecte chaque objet puis prédit un masque dans sa boîte. On évalue avec l’IoU calculée pixel par pixel, ou avec le coefficient de Dice, très proche.',
        'when_to_use' => [
            'Vous avez besoin de la forme ou de la surface exacte des objets : tumeur sur une IRM, parcelles sur une image satellite, défaut sur une pièce.',
            'Pour la conduite autonome ou la robotique : savoir quels pixels sont de la route, du trottoir ou un obstacle.',
            'Pour compter des objets qui se touchent (cellules, fruits) : la segmentation d’instance les sépare.',
        ],
        'when_to_avoid' => [
            'Une boîte autour de chaque objet suffit à votre question : la détection est plus simple à annoter (une boîte au lieu d’un contour).',
            'Vous n’avez pas de masques annotés : dessiner les contours pixel par pixel est très long. Des outils d’aide comme SAM (Segment Anything) réduisent ce coût.',
            'Les classes sont très déséquilibrées (un petit objet sur un grand fond) et vous évaluez avec la précision par pixel : un modèle qui prédit toujours le fond aura une précision excellente et sera inutile.',
        ],
        'result_reading' => 'Pour le U-Net, le programme affiche la perte toutes les 100 étapes (5 lignes) : elle doit partir d’environ 0.69 et descendre nettement, sous 0.1 en fin d’entraînement si tout va bien. La dernière ligne donne l’IoU moyenne sur 64 nouvelles images : avec des disques bien contrastés, elle doit dépasser 0.8 ; une valeur proche de 0 indique un modèle qui prédit tout en fond, une valeur proche de la proportion de pixels du disque indique l’inverse. Pour la variante torchvision, Mask R-CNN affiche la forme des masques retenus, (K, 1, H, W) avec H et W la taille de l’image, une ligne nom et score par objet au-dessus de 0.7, puis le nombre de pixels de chaque masque. DeepLabV3 affiche la forme de la carte (h, w), plus petite que l’image car son prétraitement la redimensionne, et la liste des classes présentes, qui contient toujours __background__.',
        'report_sentence' => null,
        'common_errors' => [
            'Utiliser la précision par pixel comme seule métrique : sur un objet qui occupe 5 % de l’image, prédire « fond » partout donne 95 %. Utilisez l’IoU ou le Dice.',
            'Redimensionner les masques avec une interpolation bilinéaire : les étiquettes entières deviennent des valeurs intermédiaires sans sens. Utilisez l’interpolation au plus proche voisin pour les masques.',
            'Appliquer une augmentation géométrique (miroir, rotation) à l’image sans l’appliquer au masque : utilisez une bibliothèque qui transforme les deux ensemble (torchvision.transforms.v2 avec tv_tensors.Mask, ou Albumentations).',
            'Confondre les formats de sortie : une sortie sémantique a un canal par classe (argmax sur la dimension 1), un masque d’instance contient des probabilités à seuiller à 0.5.',
            'Oublier la connexion de saut ou concaténer des cartes de tailles différentes : vérifiez les formes à chaque niveau du U-Net.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'objectif-segmentation', 'etape-entrainer', 'etape-evaluer', 'outil-pytorch'],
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

# Données synthétiques : images 64x64 bruitées contenant un disque ; masque = pixels du disque.
def creer_lot(n=16):
    yy, xx = torch.meshgrid(torch.arange(64), torch.arange(64), indexing="ij")     # (64, 64) chacun
    centres, rayons = torch.randint(16, 48, (n, 2, 1, 1)), torch.randint(6, 14, (n, 1, 1))
    masques = ((yy - centres[:, 0]) ** 2 + (xx - centres[:, 1]) ** 2 < rayons ** 2).float()  # (n, 64, 64)
    images = masques + 0.5 * torch.randn(n, 64, 64)
    return images.unsqueeze(1), masques.unsqueeze(1)            # (n, 1, 64, 64) chacun
def double_conv(entree, sortie):
    return nn.Sequential(nn.Conv2d(entree, sortie, 3, padding=1), nn.ReLU(),
                         nn.Conv2d(sortie, sortie, 3, padding=1), nn.ReLU())
class MiniUNet(nn.Module):
    def __init__(self):
        super().__init__()
        self.desc1, self.desc2, self.fond = double_conv(1, 16), double_conv(16, 32), double_conv(32, 64)
        self.up2, self.mont2 = nn.ConvTranspose2d(64, 32, 2, stride=2), double_conv(64, 32)
        self.up1, self.mont1 = nn.ConvTranspose2d(32, 16, 2, stride=2), double_conv(32, 16)
        self.pool, self.sortie = nn.MaxPool2d(2), nn.Conv2d(16, 1, kernel_size=1)
    def forward(self, x):                                       # x : (N, 1, 64, 64)
        d1 = self.desc1(x)                                      # (N, 16, 64, 64)
        d2 = self.desc2(self.pool(d1))                          # (N, 32, 32, 32)
        f = self.fond(self.pool(d2))                            # (N, 64, 16, 16)
        m2 = self.mont2(torch.cat([self.up2(f), d2], dim=1))    # concaténé (N, 64, 32, 32), sortie (N, 32, 32, 32)
        m1 = self.mont1(torch.cat([self.up1(m2), d1], dim=1))   # concaténé (N, 32, 64, 64), sortie (N, 16, 64, 64)
        return self.sortie(m1)                                  # (N, 1, 64, 64) : un logit par pixel

torch.manual_seed(42)
modele, critere = MiniUNet(), nn.BCEWithLogitsLoss()
optimiseur = torch.optim.Adam(modele.parameters(), lr=1e-3)
for etape in range(500):
    images, masques = creer_lot()
    optimiseur.zero_grad()
    perte = critere(modele(images), masques)
    perte.backward()
    optimiseur.step()
    if etape % 100 == 0:
        print(f"Étape {etape} : perte {perte.item():.4f}")
modele.eval()
with torch.no_grad():
    images, masques = creer_lot(64)
    predits = (torch.sigmoid(modele(images)) > 0.5).float()     # masque prédit, 0 ou 1
iou = (predits * masques).sum(dim=(1, 2, 3)) / ((predits + masques) > 0).sum(dim=(1, 2, 3))
print("IoU moyenne sur 64 images :", round(iou.mean().item(), 3))
PY,
                'explanations' => [
                    ['title' => 'Fabriquer des images et leurs masques', 'explanation' => 'meshgrid donne, pour chaque pixel, sa ligne yy et sa colonne xx (deux grilles (64, 64)). Pour chaque image, on tire un centre et un rayon ; un pixel appartient au disque si sa distance au centre est inférieure au rayon. Grâce à la diffusion (broadcasting), la comparaison produit directement n masques (n, 64, 64). L’image est le masque plus un bruit gaussien fort. unsqueeze(1) ajoute la dimension des canaux : (n, 1, 64, 64).', 'line_start' => 1, 'line_end' => 10],
                    ['title' => 'La brique de base', 'explanation' => 'double_conv enchaîne deux convolutions 3 x 3 avec padding=1 (la taille est conservée), chacune suivie d’une ReLU. Seul le nombre de canaux change. C’est le bloc répété à chaque niveau du U-Net.', 'line_start' => 11, 'line_end' => 13],
                    ['title' => 'Déclarer l’encodeur et le décodeur', 'explanation' => 'L’encodeur compte deux niveaux (desc1, desc2) et un fond (fond) ; chaque MaxPool2d(2) divise la taille par deux. Le décodeur utilise des ConvTranspose2d de pas 2, qui doublent la taille, suivies d’un double_conv. La dernière convolution 1 x 1 ramène 16 canaux à 1 : un score par pixel.', 'line_start' => 14, 'line_end' => 20],
                    ['title' => 'Le chemin en U et les connexions de saut', 'explanation' => 'En descendant, la taille passe de 64 à 32 puis 16 pixels de côté, et les canaux de 16 à 32 puis 64. En remontant, up2 ramène le fond à (N, 32, 32, 32), puis torch.cat colle sur la dimension des canaux la carte d2 de même taille : on obtient 64 canaux, ramenés à 32 par mont2. Même chose au niveau supérieur avec d1. Ces concaténations rendent au décodeur les détails fins perdus au pooling.', 'line_start' => 21, 'line_end' => 27],
                    ['title' => 'Entraîner', 'explanation' => 'Chaque étape tire un nouveau lot de 16 images : le modèle ne voit jamais deux fois la même. BCEWithLogitsLoss est l’entropie croisée binaire appliquée à chaque pixel, à partir des logits ; elle compare la carte (16, 1, 64, 64) au masque de même forme. Pour plusieurs classes, on utiliserait C canaux de sortie et CrossEntropyLoss.', 'line_start' => 29, 'line_end' => 39],
                    ['title' => 'Mesurer l’IoU', 'explanation' => 'Sur 64 nouvelles images, la sigmoïde transforme les logits en probabilités, seuillées à 0.5 pour obtenir un masque binaire. Pour chaque image, l’intersection compte les pixels à 1 dans les deux masques, l’union ceux à 1 dans au moins un des deux ; leur rapport est l’IoU, moyennée ensuite sur les 64 images. Le Dice se calcule comme 2 x intersection / (somme des deux masques).', 'line_start' => 40, 'line_end' => 45],
                ],
                'parameters' => [
                    ['name' => 'Nombre de canaux (16, 32, 64)', 'role' => 'Largeur de chaque niveau du U-Net.', 'effect_if_increased' => 'Modèle plus expressif et plus lourd ; le U-Net d’origine va de 64 à 1024 canaux.', 'starting_value' => '16 à 64 pour de petites images'],
                    ['name' => 'Nombre de niveaux (2 ici)', 'role' => 'Nombre de réductions de taille dans l’encodeur.', 'effect_if_increased' => 'Le modèle voit un contexte plus large ; la taille de l’image doit rester divisible par 2 à chaque niveau.', 'starting_value' => '4 pour des images de 256 x 256'],
                    ['name' => 'Seuil 0.5', 'role' => 'Probabilité au-dessus de laquelle un pixel est classé dans l’objet.', 'effect_if_increased' => 'Masques plus petits et plus sûrs ; plus bas, masques plus larges.', 'starting_value' => '0.5'],
                    ['name' => 'range(500) (étapes)', 'role' => 'Nombre de lots vus pendant l’entraînement.', 'effect_if_increased' => 'Contours plus précis, jusqu’à un plafond.', 'starting_value' => '500 à 2000 pour cet exemple'],
                ],
            ],
            [
                'slug' => 'python-torchvision',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from torchvision.io import read_image, ImageReadMode
from torchvision.models.detection import maskrcnn_resnet50_fpn_v2, MaskRCNN_ResNet50_FPN_V2_Weights
from torchvision.models.segmentation import deeplabv3_resnet50, DeepLabV3_ResNet50_Weights
from torchvision.utils import draw_segmentation_masks
from torchvision.transforms.functional import to_pil_image

image = read_image("rue.jpg", mode=ImageReadMode.RGB)            # (3, H, W), entiers 0-255

# Segmentation d'instance (Mask R-CNN) : une boîte et un masque par objet détecté.
poids = MaskRCNN_ResNet50_FPN_V2_Weights.DEFAULT
modele = maskrcnn_resnet50_fpn_v2(weights=poids).eval()
with torch.no_grad():
    sortie = modele([poids.transforms()(image)])[0]
garder = sortie["scores"] > 0.7                                  # seuil de confiance
masques = sortie["masks"][garder]                                # (K, 1, H, W), probabilités 0 à 1
for label, score in zip(sortie["labels"][garder], sortie["scores"][garder]):
    print(poids.meta["categories"][int(label)], round(float(score), 2))
binaires = masques.squeeze(1) > 0.5                              # (K, H, W), booléens
print("Pixels par objet :", binaires.sum(dim=(1, 2)).tolist())
dessin = draw_segmentation_masks(image, binaires, alpha=0.5)
to_pil_image(dessin).save("rue_instances.png")

# Segmentation sémantique (DeepLabV3) : une classe par pixel, sans séparer les objets.
poids_sem = DeepLabV3_ResNet50_Weights.DEFAULT
modele_sem = deeplabv3_resnet50(weights=poids_sem).eval()
with torch.no_grad():
    logits = modele_sem(poids_sem.transforms()(image).unsqueeze(0))["out"]   # (1, 21, h, w)
carte = logits.argmax(dim=1)[0]                                  # (h, w) : un numéro de classe par pixel
print(carte.shape, [poids_sem.meta["categories"][i] for i in carte.unique().tolist()])
PY,
                'explanations' => [
                    ['title' => 'Lire l’image', 'explanation' => 'read_image renvoie un tenseur (3, H, W) d’entiers de 0 à 255 ; ImageReadMode.RGB garantit 3 canaux même pour une image en niveaux de gris ou avec transparence. Les deux modèles réutilisent la même image.', 'line_start' => 1, 'line_end' => 8],
                    ['title' => 'Mask R-CNN : prédire les instances', 'explanation' => 'Mask R-CNN est un Faster R-CNN auquel on a ajouté une tête qui prédit un masque pour chaque boîte. Il reçoit une liste d’images converties en réels par poids.transforms() et renvoie, par image, un dictionnaire avec boxes, labels, scores et masks.', 'line_start' => 10, 'line_end' => 14],
                    ['title' => 'Garder les objets sûrs', 'explanation' => 'garder est un masque booléen (K,) qui sélectionne les détections de score supérieur à 0.7. sortie["masks"] a la forme (K, 1, H, W) : une carte de probabilités par objet, à la taille de l’image d’origine. On affiche le nom et le score de chaque objet retenu.', 'line_start' => 15, 'line_end' => 18],
                    ['title' => 'Masques binaires et superposition', 'explanation' => 'squeeze(1) retire la dimension de canal et le seuil 0.5 donne des masques booléens (K, H, W). La somme sur la hauteur et la largeur donne la surface de chaque objet en pixels. draw_segmentation_masks colorie chaque masque sur l’image, avec une transparence de 50 %.', 'line_start' => 19, 'line_end' => 22],
                    ['title' => 'DeepLabV3 : segmentation sémantique', 'explanation' => 'DeepLabV3 prédit, pour chaque pixel, un score pour chacune des 21 classes (20 classes du jeu Pascal VOC plus le fond). Son prétraitement redimensionne l’image, d’où une taille h x w différente de H x W. unsqueeze(0) crée un lot d’une image ; la sortie est dans la clé "out". argmax sur la dimension des classes donne la carte (h, w), et unique liste les classes présentes. Deux personnes côte à côte portent ici le même numéro.', 'line_start' => 24, 'line_end' => 30],
                ],
                'parameters' => [
                    ['name' => 'Seuil de score (0.7)', 'role' => 'Confiance minimale pour garder une instance.', 'effect_if_increased' => 'Moins d’objets, plus sûrs.', 'starting_value' => '0.5 à 0.7'],
                    ['name' => 'Seuil de masque (0.5)', 'role' => 'Probabilité au-dessus de laquelle un pixel appartient à l’objet.', 'effect_if_increased' => 'Contours plus serrés autour du cœur de l’objet.', 'starting_value' => '0.5'],
                    ['name' => 'alpha', 'role' => 'Opacité des masques dessinés.', 'effect_if_increased' => 'Masques plus opaques, image moins visible dessous.', 'starting_value' => '0.5'],
                ],
            ],
        ],
    ],
    [
        'slug' => 'vision-transformers',
        'title' => 'Vision Transformers (ViT) : l’attention appliquée aux images',
        'level' => 'avance',
        'summary' => 'Découper une image en patchs, la classer avec un Vision Transformer de Hugging Face, lire les cartes d’attention, puis fine-tuner un petit ViT avec timm.',
        'principle' => 'Les transformers, conçus pour le texte, traitent une suite de jetons (des mots) grâce au mécanisme d’attention : chaque jeton calcule à quel point il doit tenir compte de chacun des autres, et combine leurs informations en conséquence. Le Vision Transformer (ViT) applique cette idée aux images en les découpant en petits carrés, les patchs (par exemple 16 x 16 pixels). Une image de 224 x 224 donne 14 x 14 = 196 patchs ; chacun est aplati puis projeté en un vecteur, comme un mot est transformé en vecteur. On ajoute un jeton spécial [CLS], dont l’état final sert à la classification, et un encodage de position, car l’attention seule ne sait pas où se trouve chaque patch. Contrairement à une convolution qui ne voit que des voisins proches, l’attention relie dès la première couche des patchs éloignés de l’image. En contrepartie, un ViT a moins d’a priori sur les images : il a besoin d’un pré-entraînement sur de très grands jeux de données, et on l’utilise presque toujours en fine-tuning. Les cartes d’attention du jeton [CLS] donnent une idée, approximative, des zones qui comptent pour la décision.',
        'when_to_use' => [
            'Vous partez d’un modèle pré-entraîné et visez une très bonne précision en classification d’images.',
            'Le contexte global de l’image compte (relations entre des objets éloignés).',
            'Vous voulez un modèle commun pour images et texte (CLIP et les modèles multimodaux reposent sur des ViT).',
        ],
        'when_to_avoid' => [
            'Entraîner un ViT à partir de zéro sur un petit jeu de données : il fera moins bien qu’un CNN, faute d’a priori sur les images.',
            'Vos ressources sont limitées (appareil mobile, CPU) : un petit CNN comme MobileNet ou EfficientNet est plus léger à résolution égale.',
            'Prendre les cartes d’attention pour une explication fiable de la décision : elles en donnent une indication, pas une preuve.',
        ],
        'result_reading' => 'Avec Hugging Face, la première ligne doit afficher torch.Size([1, 3, 224, 224]), la deuxième torch.Size([1, 196, 768]) : 196 patchs de 16 x 16 x 3 = 768 valeurs. Les logits ont la forme (1, 1000), une valeur par classe ImageNet. Viennent les 3 classes les plus probables avec leur probabilité : pour une photo de chat, on s’attend à des races de chats (tabby, tiger cat, Egyptian cat) en tête. len(attentions) vaut 12 (une par couche de ViT-Base) et chaque tenseur a la forme (1, 12, 197, 197). La dernière ligne indique la ligne et la colonne (de 0 à 13) du patch le plus regardé, qui devrait tomber sur l’animal plutôt que sur le fond. Avec timm, patch_embed renvoie (32, 196, 192), puis une ligne par époque : la précision test doit dépasser nettement celle d’un petit CNN entraîné sur les mêmes 5 000 images. Si attentions vaut None, le modèle a été chargé avec une implémentation d’attention qui ne les renvoie pas.',
        'report_sentence' => null,
        'common_errors' => [
            'Donner au modèle une image de taille différente de celle de son pré-entraînement sans adapter l’encodage de position : utilisez le processeur d’images fourni avec le modèle.',
            'Fine-tuner avec un taux d’apprentissage de CNN (1e-3) : les ViT demandent des taux plus petits (1e-5 à 1e-4), avec AdamW et souvent un échauffement (warmup).',
            'Oublier que le jeton [CLS] occupe la position 0 : la carte d’attention sur les patchs commence à l’indice 1.',
            'Charger un modèle avec une attention optimisée (sdpa) puis demander output_attentions=True : selon la version, les attentions ne sont pas renvoyées. Chargez avec attn_implementation="eager" pour les visualiser.',
        ],
        'program_part' => $partie,
        'visualization' => null,
        'taxonomies' => ['domaine-deep-learning', 'objectif-traiter-images', 'objectif-classification', 'etape-entrainer', 'outil-pytorch', 'outil-hugging-face'],
        'variants' => [
            [
                'slug' => 'python-hugging-face',
                'language' => 'python',
                'libraries' => ['torch', 'transformers', 'Pillow'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'transformers 4.46'],
                'executed' => false,
                'code' => <<<'PY'
import torch
from PIL import Image
from transformers import AutoImageProcessor, ViTForImageClassification

nom = "google/vit-base-patch16-224"                      # ViT-Base : patchs 16x16, images 224x224
processeur = AutoImageProcessor.from_pretrained(nom)
modele = ViTForImageClassification.from_pretrained(nom, attn_implementation="eager").eval()

image = Image.open("chat.jpg").convert("RGB")
entrees = processeur(images=image, return_tensors="pt")
x = entrees["pixel_values"]
print(x.shape)                                           # (1, 3, 224, 224)

# Découper l'image en patchs à la main, pour voir ce que reçoit le transformer.
patchs = x.unfold(2, 16, 16).unfold(3, 16, 16)           # (1, 3, 14, 14, 16, 16)
patchs = patchs.permute(0, 2, 3, 1, 4, 5).reshape(1, 196, 3 * 16 * 16)
print(patchs.shape)                                      # (1, 196, 768) : 196 patchs, comme 196 mots

with torch.no_grad():
    sortie = modele(**entrees, output_attentions=True)
print(sortie.logits.shape)                               # (1, 1000) : classes ImageNet
top = sortie.logits.softmax(dim=-1)[0].topk(3)
for p, i in zip(top.values, top.indices):
    print(modele.config.id2label[int(i)], round(float(p), 3))

# Attention : un tenseur par couche, de forme (1, 12 têtes, 197, 197) ; 197 = 196 patchs + [CLS].
attentions = sortie.attentions
print(len(attentions), attentions[-1].shape)
# Ce que regarde le jeton [CLS] dans la dernière couche, moyenné sur les têtes : une carte 14x14.
carte = attentions[-1][0, :, 0, 1:].mean(dim=0).reshape(14, 14)
ligne, colonne = divmod(carte.argmax().item(), 14)
print("Patch le plus regardé : ligne", ligne, "colonne", colonne)
PY,
                'explanations' => [
                    ['title' => 'Charger le modèle et son processeur', 'explanation' => 'google/vit-base-patch16-224 est un ViT-Base (12 couches, 12 têtes d’attention, vecteurs de dimension 768) pré-entraîné sur ImageNet-21k puis ajusté sur ImageNet (1000 classes). AutoImageProcessor charge le prétraitement exact du modèle. attn_implementation="eager" choisit l’implémentation classique de l’attention, la seule qui renvoie toujours les poids d’attention. eval() désactive le dropout.', 'line_start' => 1, 'line_end' => 7],
                    ['title' => 'Préparer l’image', 'explanation' => 'Le processeur redimensionne l’image en 224 x 224, la normalise et renvoie un dictionnaire de tenseurs PyTorch (return_tensors="pt"). pixel_values a la forme (1, 3, 224, 224) : un lot d’une image.', 'line_start' => 9, 'line_end' => 12],
                    ['title' => 'Voir les patchs', 'explanation' => 'unfold(2, 16, 16) découpe la hauteur en 14 tranches de 16 pixels, puis unfold(3, 16, 16) fait de même pour la largeur : (1, 3, 14, 14, 16, 16). permute place la grille 14 x 14 avant les canaux, et reshape aplatit chaque patch en 768 valeurs : (1, 196, 768). Dans le modèle, une couche linéaire (codée comme une convolution de pas 16) projette chaque patch en un vecteur de dimension 768.', 'line_start' => 14, 'line_end' => 17],
                    ['title' => 'Classer l’image', 'explanation' => '**entrees passe pixel_values au modèle ; output_attentions=True demande en plus les poids d’attention. softmax transforme les 1000 logits en probabilités, topk(3) garde les trois plus grandes avec leurs indices, traduits en noms par config.id2label.', 'line_start' => 19, 'line_end' => 24],
                    ['title' => 'Lire l’attention', 'explanation' => 'sortie.attentions est un tuple de 12 tenseurs, un par couche, de forme (lot, têtes, 197, 197) : la ligne i donne la répartition de l’attention du jeton i sur les 197 jetons (chaque ligne somme à 1). On prend la dernière couche, la ligne 0 (le jeton [CLS]) et les colonnes 1 à 196 (les patchs), moyennées sur les 12 têtes, puis remises en grille 14 x 14. divmod convertit l’indice du maximum en ligne et colonne. Cette carte, agrandie à 224 x 224, se superpose à l’image avec matplotlib.', 'line_start' => 26, 'line_end' => 32],
                ],
                'parameters' => [
                    ['name' => 'Taille de patch (16)', 'role' => 'Côté des carrés découpés dans l’image.', 'effect_if_increased' => 'Moins de patchs, donc un calcul plus rapide (le coût de l’attention croît avec le carré du nombre de patchs), mais moins de détails.', 'starting_value' => '16 (ViT-B/16)'],
                    ['name' => 'output_attentions', 'role' => 'Demande au modèle de renvoyer les poids d’attention de chaque couche.', 'effect_if_increased' => 'Sans objet : à False (défaut), le calcul est plus rapide et consomme moins de mémoire.', 'starting_value' => 'False, True pour l’analyse'],
                    ['name' => 'topk', 'role' => 'Nombre de classes les plus probables affichées.', 'effect_if_increased' => 'Montre davantage d’hypothèses du modèle.', 'starting_value' => '3 à 5'],
                ],
            ],
            [
                'slug' => 'python-timm',
                'language' => 'python',
                'libraries' => ['torch', 'torchvision', 'timm'],
                'target_versions' => ['Python 3.12', 'PyTorch 2.5', 'torchvision 0.20', 'timm 1.0'],
                'executed' => false,
                'code' => <<<'PY'
import timm
import torch
from timm.data import create_transform, resolve_model_data_config
from torch import nn
from torch.utils.data import DataLoader, Subset
from torchvision import datasets

appareil = "cuda" if torch.cuda.is_available() else "cpu"
# ViT « tiny » pré-entraîné sur ImageNet, avec une nouvelle tête à 10 classes.
modele = timm.create_model("vit_tiny_patch16_224.augreg_in21k_ft_in1k", pretrained=True, num_classes=10)
config = resolve_model_data_config(modele)                # taille 224, moyenne, écart-type...
transfo_train = create_transform(**config, is_training=True)
transfo_test = create_transform(**config)
train = Subset(datasets.CIFAR10("donnees", train=True, download=True, transform=transfo_train), range(5000))
test = Subset(datasets.CIFAR10("donnees", train=False, download=True, transform=transfo_test), range(1000))
charge_train = DataLoader(train, batch_size=32, shuffle=True)
charge_test = DataLoader(test, batch_size=64)

x, _ = next(iter(charge_train))                           # (32, 3, 224, 224)
print(modele.patch_embed(x).shape)                        # (32, 196, 192) : 196 patchs de dimension 192

modele = modele.to(appareil)
optimiseur = torch.optim.AdamW(modele.parameters(), lr=5e-5, weight_decay=0.05)
planif = torch.optim.lr_scheduler.CosineAnnealingLR(optimiseur, T_max=3 * len(charge_train))
critere = nn.CrossEntropyLoss(label_smoothing=0.1)
for epoque in range(3):
    modele.train()
    for x, y in charge_train:
        optimiseur.zero_grad()
        perte = critere(modele(x.to(appareil)), y.to(appareil))
        perte.backward()
        optimiseur.step()
        planif.step()                                     # planification par lot
    modele.eval()
    with torch.no_grad():
        correct = sum((modele(x.to(appareil)).argmax(1) == y.to(appareil)).sum().item() for x, y in charge_test)
    print(f"Époque {epoque + 1} : perte {perte.item():.3f}, précision test {correct / 1000:.3f}")
PY,
                'explanations' => [
                    ['title' => 'Imports', 'explanation' => 'timm (PyTorch Image Models) regroupe des centaines d’architectures de vision pré-entraînées, dont de nombreux ViT, avec une interface unique. Ses fonctions de données construisent le prétraitement adapté à chaque modèle.', 'line_start' => 1, 'line_end' => 6],
                    ['title' => 'Créer le modèle et les données', 'explanation' => 'create_model télécharge un ViT-Tiny (vecteurs de dimension 192, 12 couches) et remplace sa tête par une couche à 10 sorties grâce à num_classes=10. resolve_model_data_config lit la taille d’entrée et la normalisation du modèle ; create_transform en déduit les transformations : avec augmentation pour l’entraînement (is_training=True), sans pour le test. On garde 5 000 images CIFAR-10 pour l’entraînement et 1 000 pour le test.', 'line_start' => 8, 'line_end' => 17],
                    ['title' => 'Vérifier le découpage en patchs', 'explanation' => 'Un lot de 32 images a la forme (32, 3, 224, 224). patch_embed est la première couche du ViT : elle découpe chaque image en 196 patchs et projette chacun en un vecteur de dimension 192, d’où (32, 196, 192). Le modèle ajoute ensuite le jeton [CLS] et l’encodage de position.', 'line_start' => 19, 'line_end' => 20],
                    ['title' => 'Réglages typiques du fine-tuning d’un ViT', 'explanation' => 'AdamW avec un petit taux (5e-5) et un weight decay de 0.05 est le choix habituel pour les transformers. Le taux décroît en cosinus sur l’ensemble des lots des 3 époques (T_max = 3 fois le nombre de lots). label_smoothing=0.1 remplace la cible 1 par 0.9 et répartit 0.1 sur les autres classes : le modèle devient moins sûr de lui et généralise mieux.', 'line_start' => 22, 'line_end' => 25],
                    ['title' => 'Entraîner et évaluer', 'explanation' => 'La boucle est la boucle standard ; planif.step() est appelé après chaque lot, puisque T_max est compté en lots. Après chaque époque, la précision est mesurée sur les 1 000 images de test.', 'line_start' => 26, 'line_end' => 37],
                ],
                'parameters' => [
                    ['name' => 'Nom du modèle', 'role' => 'Architecture et poids pré-entraînés choisis dans timm (taille tiny, small, base ; taille de patch ; jeu de pré-entraînement).', 'effect_if_increased' => 'Un modèle plus grand (vit_small, vit_base) est plus précis et beaucoup plus lourd.', 'starting_value' => 'vit_tiny_patch16_224 pour un premier essai'],
                    ['name' => 'lr', 'role' => 'Taux d’apprentissage d’AdamW.', 'effect_if_increased' => 'Au-delà de 1e-4, le fine-tuning devient instable et efface le pré-entraînement.', 'starting_value' => '1e-5 à 1e-4'],
                    ['name' => 'weight_decay', 'role' => 'Rappel des poids vers zéro.', 'effect_if_increased' => 'Plus de régularisation ; trop fort, le modèle sous-apprend.', 'starting_value' => '0.05'],
                    ['name' => 'label_smoothing', 'role' => 'Part de la cible redistribuée aux autres classes.', 'effect_if_increased' => 'Modèle moins confiant, parfois mieux calibré ; au-delà de 0.2, la précision baisse.', 'starting_value' => '0.1'],
                    ['name' => 'batch_size', 'role' => 'Nombre d’images par lot.', 'effect_if_increased' => 'Plus de mémoire GPU ; les ViT sont souvent entraînés avec de grands lots.', 'starting_value' => '32 à 128'],
                ],
            ],
        ],
    ],
];

$liens = [
    ['neurone-perceptron', 'retropropagation-numpy', 'suivante'],
    ['neurone-perceptron', 'perceptron-multicouche', 'alternative'],
    ['retropropagation-numpy', 'neurone-perceptron', 'precedente'],
    ['retropropagation-numpy', 'tenseurs-autograd-pytorch', 'suivante'],
    ['retropropagation-numpy', 'descente-gradient', 'alternative'],
    ['tenseurs-autograd-pytorch', 'retropropagation-numpy', 'precedente'],
    ['tenseurs-autograd-pytorch', 'boucle-entrainement-pytorch', 'suivante'],
    ['boucle-entrainement-pytorch', 'tenseurs-autograd-pytorch', 'precedente'],
    ['boucle-entrainement-pytorch', 'optimiseurs-taux-apprentissage', 'suivante'],
    ['boucle-entrainement-pytorch', 'perceptron-multicouche', 'alternative'],
    ['optimiseurs-taux-apprentissage', 'boucle-entrainement-pytorch', 'precedente'],
    ['optimiseurs-taux-apprentissage', 'regularisation-reseaux-neurones', 'suivante'],
    ['optimiseurs-taux-apprentissage', 'descente-gradient', 'alternative'],
    ['regularisation-reseaux-neurones', 'optimiseurs-taux-apprentissage', 'precedente'],
    ['regularisation-reseaux-neurones', 'suivre-entrainement', 'suivante'],
    ['regularisation-reseaux-neurones', 'diagnostic-surapprentissage', 'alternative'],
    ['suivre-entrainement', 'regularisation-reseaux-neurones', 'precedente'],
    ['suivre-entrainement', 'images-pretraitement', 'suivante'],
    ['suivre-entrainement', 'courbes-apprentissage', 'alternative'],
    ['images-pretraitement', 'suivre-entrainement', 'precedente'],
    ['images-pretraitement', 'reseaux-convolutifs-cnn', 'suivante'],
    ['reseaux-convolutifs-cnn', 'images-pretraitement', 'precedente'],
    ['reseaux-convolutifs-cnn', 'transfer-learning-fine-tuning', 'suivante'],
    ['reseaux-convolutifs-cnn', 'matrice-confusion-metriques', 'alternative'],
    ['transfer-learning-fine-tuning', 'reseaux-convolutifs-cnn', 'precedente'],
    ['transfer-learning-fine-tuning', 'detection-objets', 'suivante'],
    ['detection-objets', 'transfer-learning-fine-tuning', 'precedente'],
    ['detection-objets', 'segmentation-images', 'suivante'],
    ['segmentation-images', 'detection-objets', 'precedente'],
    ['segmentation-images', 'vision-transformers', 'suivante'],
    ['vision-transformers', 'segmentation-images', 'precedente'],
    ['vision-transformers', 'reseaux-convolutifs-cnn', 'alternative'],
];

return [
    'taxonomies' => [],
    'fiches' => $fiches,
    'links' => $liens,
];
